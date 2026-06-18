<?php
function calculate_due_for_total_cost_imposed($disbursement_id, $date, $mode = '', $show_bad_debit_till_date=0) //till $date
{
	global $late_fee_raised_date;
	$late_fee_raised_date='';
	//print "$disbursement_id, $date";die();
	$db = load_class('database');

	$disbursement_date = $db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
	if(strtotime($disbursement_date) >= strtotime("2015-10-01"))
		$regs = "oct2015";

	$borrower_type_id = $db->get_first("SELECT borrower_type_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id'");

	if($borrower_type_id == 2)
		$logs .= "Customer is Corporate.<br /><br />";

	if($regs != "oct2015")
		$charge_late_interest_on_interest = get_option('charge_late_interest_on_interest');

	if($charge_late_interest_on_interest)
		$logs .= "LI on interest is enabled<br /><br />";
	
	//Check if loan is closed
	if(is_closed($disbursement_id, $date, $show_bad_debit_till_date))
	{
		
		//return array('principal' => 0, 'full_os_principal' => 0, 'interest' => 0, 'interest_growth' => 0, 'late_fee' => 0, 'late_interest' => 0, 'closing_total' => 0, 'logs' => "Loan is closed");
	}
	$closing_date = $db->mres($date);
	//Full os principal 
	//pkd
	$full_os_principal = $db->get_first("SELECT d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments_bdr_view WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND deleted = 0 and date <= '$closing_date'  and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))) FROM disbursements d WHERE id = '$disbursement_id' and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");

	
	//$logs .= "Calculating Dues for $disbursement_id as on $date<br /><br />";
	
	
	#---------------------------------------------------------
	#Late interest and Late fee calculation - added at the end
	#---------------------------------------------------------
	#Late interest and Late fee if there are unpaid payment schedules
	#Get all repayments and Payment schedules. Cancell off the fully paid ones. Remaining payment schedule will be used to calculate late fee and late interest.
	
	$late_rates = get_fee_details($disbursement_id);
	$late_fee_rate = $late_rates['late_fee_rate'];
	$daily_late_interest_rate = $late_rates['daily_late_interest_rate'];
	$daily_interest_rate = $late_rates['daily_interest_rate'];
	$logs .= "Daily Late Interest Rate: $daily_late_interest_rate, Daily Interest Rate: $daily_interest_rate. <span style='opacity: 0.4;'>Repayments without P or I are not shown below.</span><br /><br />";
	if(get_option("enable_interest_growth") && $regs != "oct2015")
	{
		$interest_growth = get_interest_growth($disbursement_id, $date, '0000-00-00');
		$logs .= $interest_growth['logs'];
		$interest_growth = $interest_growth['interest_growth'];
	}
	
	#Repayments done
	//$total_paid = 0;
	//pkd
	$sql = "SELECT * FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND cheque_dishonour != '1' AND amount != acceptance_fee AND deleted = 0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) ORDER BY date ASC";
	//die($sql);
	$query = $db->query($sql) or die($sql);
	$repayments = array();
	if(mysqli_num_rows($query))
	{
		while($r3 = mysqli_fetch_assoc($query))
		{
			if($r3['amount'] > 0)
			{
				$repayments[] = array('date' => $r3['date'], 'principal' => $r3['principal'], 'interest' => $r3['interest'], 'late_fee' => $r3['late_fee'], 'amount' => $r3['principal']+$r3['interest']);
				$principal_paid += $r3['principal'];
				$interest_paid += $r3['interest'];
				$contract_variation_fee_paid += $r3['contract_variation_fee'];
				if($r3['compound_interest'] > 0 AND $r3['compound_interest'] <= $r3['interest'])
				{
					$compound_interest_paid += $r3['compound_interest'];
					$interest_paid -= $r3['compound_interest'];
				}
			}
		}
	}
	
	if($mode == "old")
	{
		#Payment Schedule
		$sql = "SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND (skip = '0') AND deleted = 0 AND date <= '$closing_date' ORDER BY date ASC";
	}
	else
	{
		//in case of a LF based verbal consolidation use the original PS of the loan
		if($db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0 AND late_fee > 0") > 0)
		{
			$installment_count = $db->get_first("SELECT installment_count FROM disbursements WHERE id = '$disbursement_id'");
			$ignore_inactive_ps = " AND 1 ";
		}
		//else use the active PS (- this basically means the original contract PS - this is wrongly commented i think 3/11/2015)
		//get the installment count by checking the number of active installments and the select the TOP # of installments based on that to get the original contract PS.
		else
		{
			$installment_count = $db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");
			$ignore_inactive_ps = " AND skip != '2' ";
		}

		#Payment Schedule
		$sql = "SELECT * FROM (SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 ORDER BY date, id ASC LIMIT $installment_count) as limited_ps WHERE date <= '$closing_date' ORDER BY date ASC";
	}
	$query = $db->query($sql) or die($sql);
	$due = array();
	if(mysqli_num_rows($query))
	{
		while($r = mysqli_fetch_assoc($query))
		{
			if($r['skip'] == "1" && $mode == "old")
			{
				$r['principal'] = $r['interest'] = 0;
			}
			else
			{
				$principal_due += $r['principal'];
				$interest_due += $r['interest'];
				$contract_variation_fee_due += $r['contract_variation_fee'];
				$late_fee_due += $r['late_fee'];
				$late_interest_due += $r['late_interest'];
			}
			$due[] = array(
				'date' => $r['date'], 
				'principal' => $r['principal'], 
				'interest' => $r['interest'],
				'late_fee' => $r['late_fee'], 
				'late_interest' => $r['late_interest'],  
				'status' => $r['skip'], 
				'amount' => $r['principal']+$r['interest'], 
			);
		}
	}
	
	#New logic for calculating LATE FEE and LATE INTEREST
	$late_interest = 0;
	$late_fee = 0;
	$late_fee_charged = $db->get_first("SELECT SUM(late_fee) FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND cheque_dishonour = '0' AND deleted = 0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");
	$late_interest_charged = $db->get_first("SELECT SUM(late_interest) FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND cheque_dishonour = '0' AND deleted = 0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");
	
	$excess_principal_payment = 0; $excess_interest_payment = 0; $compound_interest = 0;
	//first the installments are looped. Under each installments the repayments are looped
	foreach($due as $k => $installment)
	{
		//added 28092015 for oct2015 regs
		if($charge_late_interest_on_interest || $regs == "oct2015")
			$interestable = $installment['principal']+$installment['interest'];
		else
			$interestable = $installment['principal'];
				
		$logs .=  "<br />{$installment['date']}: Due {$installment['principal']}+{$installment['interest']}. ";// INSTALLMENT $k.";
		//delete $logs .= "New Installment<br />";
		$late_fee_raised = false; 
		$installment_late_fee = 0; //the late fee for an installment
		if($installment['status'] == "1" && $mode == "old") //installment was skipped
		{
			$late_fee_raised = true;
			$installment_late_fee = $late_fee_rate;
			$late_fee += $installment_late_fee;
			$logs .= "Installment due on {$installment['date']} skipped.<br />Late fee: $installment_late_fee<br />";
		}
		if($installment['late_fee'] > 0)
		{
			 $late_fee += $installment['late_fee'];
			 $logs .= "{$installment['date']} Installment has a late fee of {$installment['late_fee']}<br />";
		}
		if(count($repayments))
		{
			//$logs .=  count($repayments)." REPAYMENTS FOUND<br />";
			unset($old_rv_date);
			foreach($repayments as $rkey=>$rv)
			{
				//added 28092015 for oct2015 regs
				if($charge_late_interest_on_interest || $regs == "oct2015")
					$interestable = $installment['principal']+$installment['interest'];
				else
					$interestable = $installment['principal'];

				if($rv['principal'] > 0 || $rv['interest'] > 0)
					$logs .=  "<br />{$rv['date']}: Repayment P: {$rv['principal']}, I: {$rv['interest']}, LF: {$rv['late_fee']}. ";// REPAYMENT $rkey. ";
				if(!$freeze_date) $freeze_date = $installment['date'];
				//delete $logs .= "Date frozen on $freeze_date<br />";
				if($rv['amount'] > 0)
				{
					//IF THE P AND I WAS MORE/EQUAL TO THE INSTALLMENT
					//1. calculate lf/li if it was paid late
					//2. deduct PSp from Rp
					//3. deduct PSi from Ri
					//4. deduct PSa from Ra
					//5. if Ra is 0 unset the R
					//6. No clue whats happening with $installment.
					if(($rv['principal'] >= $installment['principal'] && $rv['interest'] >= $installment['interest']) && $installment['amount'] > 0)
					{
						$datediff = diff_date($freeze_date, $rv['date']);
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$lf_matrix = update_lf_matrix($rv['date'], $freeze_date, $late_fee_rate, $lf_matrix);

							if($regs == "oct2015")
							{
								/*
								$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
								*/
								$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
								$logs .=  "<span style='color: #00a;'>CI: ".($installment['principal'])." for $datediff days: $compound_interest. </span>";
							}
							$tlogs = "";
							$temp_cli = 0;
							for($ddi = 1; $ddi <= $datediff; $ddi++)
							{
								/*
								$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
								*/
								$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

								$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
								//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
							}
							$cli += $temp_cli;
							//removed from ARF logs on nathan's request on 25042016. Only LI appears now since that's what's allowed.
							// if($regs == "oct2015")
							// $logs .= "<span style='color: #a00;'>CLI: $temp_cli for $datediff days. </span>";//($tlogs)<br />";
							
							


							$late_interest += round($daily_late_interest_rate/100*($interestable)*$datediff, 2);
							// if($regs != "oct2015")
							$logs .= "<span style='color: #f60;'>LI: \$$interestable paid $datediff days late: <strong>".round($daily_late_interest_rate/100*$interestable*$datediff, 2)."</strong>. </span>";
						}
						if($rv['amount'] > $installment['amount'])
						{
							//$repayments[$rkey+1]['principal'] += $installment['principal'] - $rv['principal'];
						}
						//Deducting paid principal from repayments principal so that it does not come in the calculation in the next iteration
						//delete $logs .= print_r($rv, true)."<br />reducing rv amount from ".$repayments[$rkey]['amount']."<br />";
						if($rv['principal'] > 0) $repayments[$rkey]['principal'] -= $installment['principal'];
						$repayments[$rkey]['interest'] -= $installment['interest'];
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
						//delete $logs .= print_r($repayments[$rkey], true)."<br />reducing rv amount to ".$repayments[$rkey]['amount']."<br />";
						if($repayments[$rkey]['amount'] == 0) unset($repayments[$rkey]);
						
						//TODO - Shouldn't this be deducted from multi-installments if repayment principal is more than isntallment ?
						$installment['amount'] -= $rv['amount'];
						//Not sure what the line above is for when in the if clause the P and I of the R are more than the PS
						$installment['amount'] = 0;
						//delete $logs .= "{$rv['date']}:  Installment Principal => {$installment['principal']} - {$rv['principal']} = ".($installment['principal'] - $rv['principal'])."<br />";
						$installment['principal'] = round($installment['principal'] - $rv['principal'], 2);
						$installment['interest'] = round($installment['interest'] - $rv['interest'], 2);
						//Not sure what the 2 lines above are for when in the if clause the P and I of the R are more than the PS
						$installment['principal'] = 0; $installment['interest'] = 0;

						if($charge_late_interest_on_interest || $regs == "oct2015")
							$interestable = $installment['principal']+$installment['interest'];
						else
							$interestable = $installment['principal'];
						
						//delete $logs .= "Unsetting freeze date<br />";
						unset($freeze_date);
						break;
					}
					//IF THE P or I WAS LESS THAN THE INSTALLMENT
					//1. calculate lf/li if it was paid late
					//2. unset the R because its less than the PS
					else if($rv['principal'] < $installment['principal'] || $rv['interest'] < $installment['interest'])
					{
						$datediff = diff_date($freeze_date, $rv['date']);
						//$logs .= "$freeze_date, {$rv['date']}<br />";
						$late_interest_days = min(diff_date($freeze_date, $rv['date']), diff_date($old_rv_date, $rv['date']));
						//$logs .= "LID: min(diff_date($freeze_date, {$rv['date']}), diff_date($old_rv_date, {$rv['date']})) = $late_interest_days<br />";
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$lf_matrix = update_lf_matrix($rv['date'], $freeze_date, $late_fee_rate, $lf_matrix);

							if($regs == "oct2015")
							{
								/*
								$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
								*/
								$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
								//$logs .=  "2. compound interest ({$installment['principal']}+{$installment['interest']}) * pow(1 + {$daily_interest_rate}/100, ".($datediff).") ---------- $compound_interest<br />";
								$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'])." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
							}

							$tlogs = "";
							$temp_cli = 0;
							for($ddi = 1; $ddi <= $datediff; $ddi++)
							{
								/*
								$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
								*/
								$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

								$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
								//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
							}
							$cli += $temp_cli;
							// if($regs == "oct2015")
							// $logs .= "<span style='color: #a00;'>CLI for $datediff days: $temp_cli. </span>";//($tlogs)<br />";

							$late_interest += round($daily_late_interest_rate/100*($interestable)*$late_interest_days, 2);
							// if($regs != "oct2015")
							$logs .= "<span style='color: #f60;'>LI: $interestable for $datediff days: $daily_late_interest_rate/100*$interestable*".$late_interest_days." = ".round($daily_late_interest_rate/100*$interestable*$late_interest_days, 2).". </span>";
					
						}
						$repayments[$rkey]['principal'] = round($repayments[$rkey]['principal'] - min($repayments[$rkey]['principal'], $installment['principal']), 2);
						$repayments[$rkey]['interest'] = round($repayments[$rkey]['interest'] - min($repayments[$rkey]['interest'], $installment['interest']), 2);
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
						if($repayments[$rkey]['amount'] == 0) unset($repayments[$rkey]);
						
						//$logs .= "reducing ".$installment['amount']." -= ".$rv['amount']."<br />";
						// $installment['principal'] = round($installment['principal'] - $rv['principal'], 2);
						// $installment['interest'] = round($installment['interest'] - $rv['interest'], 2);
						$installment['principal'] = round($installment['principal'] - min($rv['principal'], $installment['principal']), 2);
						$installment['interest'] = round($installment['interest'] - min($rv['interest'], $installment['interest']), 2);
						$installment['amount'] = $installment['principal'] + $installment['interest'];

						if($charge_late_interest_on_interest || $regs == "oct2015")
							$interestable = $installment['principal']+$installment['interest'];
						else
							$interestable = $installment['principal'];
						
						//delete $logs .= "Date frozen on {$rv['date']}<br />";
						if($installment['date'] < $rv['date']) $freeze_date = $rv['date'];
					}
					/*
					//IF ONE OF P or I IS LESS THAN THE INSTALLMENT
					//what if one of the P or I is paid more than the due?
					else if($rv['principal'] >= $installment['principal'] || $rv['interest'] >= $installment['interest'])
					{
						//what to do?
						$datediff = diff_date($freeze_date, $rv['date']);
						//$logs .= "$freeze_date, {$rv['date']}<br />";
						$late_interest_days = min(diff_date($freeze_date, $rv['date']), diff_date($old_rv_date, $rv['date']));
						//$logs .= "LID: min(diff_date($freeze_date, {$rv['date']}), diff_date($old_rv_date, {$rv['date']})) = $late_interest_days<br />";
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$late_interest += round($daily_late_interest_rate/100*$installment['principal']*$late_interest_days, 2);
							$logs .= "{$rv['date']}: - Late payment of a {$installment['principal']}+{$installment['interest']} due on {$installment['date']} not fully paid(\${$installment['amount']} still remaining) on {$rv['date']}:  $daily_late_interest_rate/100*{$installment['principal']}*".$late_interest_days." = ".round($daily_late_interest_rate/100*$installment['principal']*$late_interest_days, 2)."<br />";
					
						}

						$installment['principal'] = round($installment['principal'] - min($rv['principal'], $installment['principal']), 2);
						$installment['interest'] = round($installment['interest'] - min($rv['interest'], $installment['interest']), 2);
						$installment['amount'] = $installment['principal'] + $installment['interest'];

						$repayments[$rkey]['principal'] -= $installment['principal'];
						$repayments[$rkey]['interest'] -= $installment['interest'];
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
					}*/
					if($rv['principal'] > 0) $old_rv_date = $rv['date'];
				}
				//This block of code seems to be useless.
				//Deprecated on 28/12/2012
				else if(false)
				{
					$datediff = diff_date($installment['date'], $closing_date);
					//If it was paid late
					if($datediff > 0)
					{
						$installment_late_fee = $late_fee_rate;
					}
				}
			}
			//end of looping repayments

			//If the last installment due was paid partly, calculate late interest till closing date for the unpaid part
			if($installment['amount'] > 0)
			{
				$datediff = diff_date($freeze_date, $closing_date);
				$late_interest_days = min(diff_date($freeze_date, $closing_date), diff_date($old_rv_date, $closing_date));
				//delete $logs .= "Old rv date: $old_rv_date<br />";
				
				//If it was not paid till closing date
				//LF/LI should not add up if the last installment falls on the closing date itself.
				if($datediff > 0)
				{
					$installment_late_fee = $late_fee_rate;
					$lf_matrix = update_lf_matrix($closing_date, $freeze_date, $late_fee_rate, $lf_matrix);

					if($regs == "oct2015")
					{
						/*
						$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
						*/
						$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
						//$logs .=  "3. compound interest ({$installment['principal']}+{$installment['interest']}) * pow(1 + {$daily_interest_rate}/100, ".($datediff).") ---------- $compound_interest<br />";
						$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'])." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
					}

					$tlogs = "";
					$temp_cli = 0;
					for($ddi = 1; $ddi <= $datediff; $ddi++)
					{
						/*
						$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
						*/
						$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);
						$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
						//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
					}
					$cli += $temp_cli;
					//$logs .= "<br />$closing_date: CLOSING DATE: ";
					
					// if($regs == "oct2015")
					// 	$logs .= "<span style='color: #a00;'>CLI for $datediff days: $temp_cli </span>";//($tlogs)<br />";

					$late_interest += round($daily_late_interest_rate/100*($interestable)*$late_interest_days, 2);
					// if($regs != "oct2015")
						$logs .= "<span style='color: #f60;'>LI: $interestable for $late_interest_days days: $".round($daily_late_interest_rate/100*$interestable*$late_interest_days, 2).". </span>";
				}
			}
			
			//Final calculation of late fee using installment_late_fee and installment_late_fee_charged
			if($installment_late_fee > 0 && !$late_fee_raised)
			{
				$late_fee += $installment_late_fee;
				$logs .= "<span style='color: #0a0'>LF: $installment_late_fee. </span>";
			}
		}
		else
		{
			//$logs .=  "REPAYMENTS ENDED. closing date is $closing_date<br />";
			$datediff = diff_date($installment['date'], $closing_date);
			//If it was paid late
			if($datediff > 0)
			{
				if(!$late_fee_raised)
				{
					$late_fee += $late_fee_rate;
					$logs .= "<span style='color: #0a0'>LF: $late_fee_rate. </span>";
				}
				$lf_matrix = update_lf_matrix($closing_date, $installment['date'], $late_fee_rate, $lf_matrix);

				if($regs == "oct2015")
				{
					/*
					$compound_interest += (($installment['principal']) * pow((1+$daily_interest_rate/100), $datediff)) - ($installment['principal']);
					*/
					$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;

					//$logs .=  "4. compound interest ".($installment['principal']+$installment['interest'])." - ({$installment['principal']}+{$installment['interest']}) * pow(".(1+$daily_interest_rate/100).", ".($datediff).") ---------- $compound_interest<br />";
					$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'] )." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
				}
				$tlogs = "";
				$temp_cli = 0;
				for($ddi = 1; $ddi <= $datediff; $ddi++)
				{
					/*
					$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
					*/
					$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);
					$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
					//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
				}
				$cli += $temp_cli;
				// if($regs == "oct2015")
				// $logs .= "<span style='color: #a00;'>CLI: $temp_cli for $datediff days. </span>";//($tlogs)<br />";


				$late_interest += round($daily_late_interest_rate/100*($interestable)*$datediff, 2);
				// if($regs != "oct2015")
				$logs .= "<span style='color: #f60;'>LI: \$$interestable for $datediff days till $closing_date: <strong>".round($daily_late_interest_rate/100*($interestable)*$datediff, 2)."</strong>. </span>";
			}
		}
		unset($freeze_date);
		//$logs .= "<hr />";
	}
	
	/****
	Principal and Interest calculation
	****/
	$closing_principal = $principal_due - $principal_paid;
	$closing_interest = $interest_due - $interest_paid + $interest_growth;
	if($regs == "oct2015")
	{
		$closing_interest += $compound_interest - $compound_interest_paid;
		//commented on 08022016 because of regulatory changes due to which LI is applicable on P+I instead of P+I+CI
		//$late_interest = $cli;
	}
		
	$closing_contract_variation_fee = max($contract_variation_fee_due - $contract_variation_fee_paid, 0);

	$dis_late_fee=$db->get_first("SELECT late_fee FROM disbursements WHERE id = '$disbursement_id'");
	$frequency=$db->get_first("SELECT time_frequencies.name FROM disbursements join time_frequencies on disbursements.payment_frequency_id=time_frequencies.id WHERE disbursements.id = '$disbursement_id'");

	if($frequency=='monthly'){
		$lf_matrix2=array();
		foreach($lf_matrix as $k=>$lfm){
			$lf_matrix2[date('Y-m-01',strtotime($k))]=$lfm;
		}
		$lf_matrix=$lf_matrix2;
	}
	
	foreach($lf_matrix as $lfm)
	{
		$static_late_fee += min($lfm, $dis_late_fee);
	}
	
	if($regs == "oct2015" && $borrower_type_id != 2)
		$late_fee = $static_late_fee;
	
	$logs .= "<br /><br />";

	if($closing_principal)
		$logs .= "P: $principal_due - (already paid = $principal_paid) = $closing_principal<br />";
	if($closing_interest)
		$logs .= "I: $interest_due(Due) - $interest_paid(Paid) + CI($compound_interest) + (Interest growth = $interest_growth) - (CI paid = $compound_interest_paid) = $closing_interest<br />";
	if($compound_interest - $compound_interest_paid > 0)
		$logs .= "CI: $compound_interest (already paid = $compound_interest_paid) = ".($compound_interest - $compound_interest_paid)."<br />";
	if($late_fee - $late_fee_charged != 0)
		$logs .= "LF: $late_fee - (already paid = $late_fee_charged) = ".($late_fee - $late_fee_charged)."<br />";
	if($late_interest - $late_interest_charged != 0)
		$logs .= "LI: $late_interest - (already paid = $late_interest_charged) = ".($late_interest - $late_interest_charged)."<br />";
	if($closing_contract_variation_fee > 0)
		$logs .= "CVF: $contract_variation_fee_due - (already paid = $contract_variation_fee_paid) = $closing_contract_variation_fee<br />";

	//$logs .= "<style>body {font-size: 14px; line-height: 1.5; font-family: arial;}</style>";
	
	//$late_fee -= $late_fee_charged;
	//$late_fee = round($late_fee, 2) - round($late_fee_charged, 2); //rounding logic added on 18122015
	//$late_interest -= $late_interest_charged;
	//$late_interest = round($late_interest, 2) - round($late_interest_charged, 2); //rounding logic added on 18122015
	
	$closing_total = $closing_principal + $closing_interest + $late_fee + $late_interest + $closing_contract_variation_fee;
	
	$return = array(
		'late_fee' => round($late_fee, 2), 
		'late_interest' => round($late_interest, 2), 
		'principal' => round($closing_principal, 2), 
		'full_os_principal' => round($full_os_principal, 2), 
		'interest' => round($closing_interest, 2), 
		'interest_total' => round($interest_due, 2), 
		'compound_interest' => round($compound_interest - $compound_interest_paid, 2), 
		'compound_interest_total' => round($compound_interest, 2), 
		
		'interest_growth' => round($interest_growth, 2), 
		'late_fee' => round($late_fee, 2), 
		'late_interest' => round($late_interest, 2), 
		'late_interest_total' => round($late_interest, 2), 
		//'late_interest_total' => round($late_interest+$late_interest_charged, 2), changed due to KKB issue for late interest on last row
		'contract_variation_fee' => round($closing_contract_variation_fee, 2), 
		'closing_total' => $closing_total, 
		'logs' => $logs, 
	);

	//$logs .= "<br /><br /><br /><br />final return: ".print_r($return, true);
	
	return $return;
}
function calculate_due_at_end_of_date_bdr($disbursement_id, $date, $mode = '', $show_bad_debit_till_date=0) //till $date
{
	global $late_fee_raised_date;
	$late_fee_raised_date='';
	//print "$disbursement_id, $date";die();
	$db = load_class('database');

	$disbursement_date = $db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
	if(strtotime($disbursement_date) >= strtotime("2015-10-01"))
		$regs = "oct2015";

	$borrower_type_id = $db->get_first("SELECT borrower_type_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id'");

	if($borrower_type_id == 2)
		$logs .= "Customer is Corporate.<br /><br />";

	if($regs != "oct2015")
		$charge_late_interest_on_interest = get_option('charge_late_interest_on_interest');

	if($charge_late_interest_on_interest)
		$logs .= "LI on interest is enabled<br /><br />";
	
	//Check if loan is closed
	if(is_closed($disbursement_id, $date, $show_bad_debit_till_date))
	{
		
		//return array('principal' => 0, 'full_os_principal' => 0, 'interest' => 0, 'interest_growth' => 0, 'late_fee' => 0, 'late_interest' => 0, 'closing_total' => 0, 'logs' => "Loan is closed");
	}
	$closing_date = $db->mres($date);
	//Full os principal 
	//pkd
	$full_os_principal = $db->get_first("SELECT d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments_bdr_view WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND deleted = 0 and date <= '$closing_date'  and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))) FROM disbursements d WHERE id = '$disbursement_id' and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");

	
	//$logs .= "Calculating Dues for $disbursement_id as on $date<br /><br />";
	
	
	#---------------------------------------------------------
	#Late interest and Late fee calculation - added at the end
	#---------------------------------------------------------
	#Late interest and Late fee if there are unpaid payment schedules
	#Get all repayments and Payment schedules. Cancell off the fully paid ones. Remaining payment schedule will be used to calculate late fee and late interest.
	
	$late_rates = get_fee_details($disbursement_id);
	$late_fee_rate = $late_rates['late_fee_rate'];
	$daily_late_interest_rate = $late_rates['daily_late_interest_rate'];
	$daily_interest_rate = $late_rates['daily_interest_rate'];
	$logs .= "Daily Late Interest Rate: $daily_late_interest_rate, Daily Interest Rate: $daily_interest_rate. <span style='opacity: 0.4;'>Repayments without P or I are not shown below.</span><br /><br />";
	if(get_option("enable_interest_growth") && $regs != "oct2015")
	{
		$interest_growth = get_interest_growth($disbursement_id, $date, '0000-00-00');
		$logs .= $interest_growth['logs'];
		$interest_growth = $interest_growth['interest_growth'];
	}
	
	#Repayments done
	//$total_paid = 0;
	//pkd
	$sql = "SELECT * FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND cheque_dishonour != '1' AND amount != acceptance_fee AND deleted = 0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) ORDER BY date ASC";
	//die($sql);
	$query = $db->query($sql) or die($sql);
	$repayments = array();
	if(mysqli_num_rows($query))
	{
		while($r3 = mysqli_fetch_assoc($query))
		{
			if($r3['amount'] > 0)
			{
				$repayments[] = array('date' => $r3['date'], 'principal' => $r3['principal'], 'interest' => $r3['interest'], 'late_fee' => $r3['late_fee'], 'amount' => $r3['principal']+$r3['interest']);
				$principal_paid += $r3['principal'];
				$interest_paid += $r3['interest'];
				$contract_variation_fee_paid += $r3['contract_variation_fee'];
				if($r3['compound_interest'] > 0 AND $r3['compound_interest'] <= $r3['interest'])
				{
					$compound_interest_paid += $r3['compound_interest'];
					$interest_paid -= $r3['compound_interest'];
				}
			}
		}
	}
	
	if($mode == "old")
	{
		#Payment Schedule
		$sql = "SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND (skip = '0') AND deleted = 0 AND date <= '$closing_date' ORDER BY date ASC";
	}
	else
	{
		//in case of a LF based verbal consolidation use the original PS of the loan
		if($db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0 AND late_fee > 0") > 0)
		{
			$installment_count = $db->get_first("SELECT installment_count FROM disbursements WHERE id = '$disbursement_id'");
			$ignore_inactive_ps = " AND 1 ";
		}
		//else use the active PS (- this basically means the original contract PS - this is wrongly commented i think 3/11/2015)
		//get the installment count by checking the number of active installments and the select the TOP # of installments based on that to get the original contract PS.
		else
		{
			$installment_count = $db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");
			$ignore_inactive_ps = " AND skip != '2' ";
		}

		#Payment Schedule
		$sql = "SELECT * FROM (SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 ORDER BY date, id ASC LIMIT $installment_count) as limited_ps WHERE date <= '$closing_date' ORDER BY date ASC";
	}
	$query = $db->query($sql) or die($sql);
	$due = array();
	if(mysqli_num_rows($query))
	{
		while($r = mysqli_fetch_assoc($query))
		{
			if($r['skip'] == "1" && $mode == "old")
			{
				$r['principal'] = $r['interest'] = 0;
			}
			else
			{
				$principal_due += $r['principal'];
				$interest_due += $r['interest'];
				$contract_variation_fee_due += $r['contract_variation_fee'];
				$late_fee_due += $r['late_fee'];
				$late_interest_due += $r['late_interest'];
			}
			$due[] = array(
				'date' => $r['date'], 
				'principal' => $r['principal'], 
				'interest' => $r['interest'],
				'late_fee' => $r['late_fee'], 
				'late_interest' => $r['late_interest'],  
				'status' => $r['skip'], 
				'amount' => $r['principal']+$r['interest'], 
			);
		}
	}
	
	#New logic for calculating LATE FEE and LATE INTEREST
	$late_interest = 0;
	$late_fee = 0;
	$late_fee_charged = $db->get_first("SELECT SUM(late_fee) FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND cheque_dishonour = '0' AND deleted = 0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");
	$late_interest_charged = $db->get_first("SELECT SUM(late_interest) FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND cheque_dishonour = '0' AND deleted = 0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");
	
	$excess_principal_payment = 0; $excess_interest_payment = 0; $compound_interest = 0;
	//first the installments are looped. Under each installments the repayments are looped
	foreach($due as $k => $installment)
	{
		//added 28092015 for oct2015 regs
		if($charge_late_interest_on_interest || $regs == "oct2015")
			$interestable = $installment['principal']+$installment['interest'];
		else
			$interestable = $installment['principal'];
				
		$logs .=  "<br />{$installment['date']}: Due {$installment['principal']}+{$installment['interest']}. ";// INSTALLMENT $k.";
		//delete $logs .= "New Installment<br />";
		$late_fee_raised = false; 
		$installment_late_fee = 0; //the late fee for an installment
		if($installment['status'] == "1" && $mode == "old") //installment was skipped
		{
			$late_fee_raised = true;
			$installment_late_fee = $late_fee_rate;
			$late_fee += $installment_late_fee;
			$logs .= "Installment due on {$installment['date']} skipped.<br />Late fee: $installment_late_fee<br />";
		}
		if($installment['late_fee'] > 0)
		{
			 $late_fee += $installment['late_fee'];
			 $logs .= "{$installment['date']} Installment has a late fee of {$installment['late_fee']}<br />";
		}
		if(count($repayments))
		{
			//$logs .=  count($repayments)." REPAYMENTS FOUND<br />";
			unset($old_rv_date);
			foreach($repayments as $rkey=>$rv)
			{
				//added 28092015 for oct2015 regs
				if($charge_late_interest_on_interest || $regs == "oct2015")
					$interestable = $installment['principal']+$installment['interest'];
				else
					$interestable = $installment['principal'];

				if($rv['principal'] > 0 || $rv['interest'] > 0)
					$logs .=  "<br />{$rv['date']}: Repayment P: {$rv['principal']}, I: {$rv['interest']}, LF: {$rv['late_fee']}. ";// REPAYMENT $rkey. ";
				if(!$freeze_date) $freeze_date = $installment['date'];
				//delete $logs .= "Date frozen on $freeze_date<br />";
				if($rv['amount'] > 0)
				{
					//IF THE P AND I WAS MORE/EQUAL TO THE INSTALLMENT
					//1. calculate lf/li if it was paid late
					//2. deduct PSp from Rp
					//3. deduct PSi from Ri
					//4. deduct PSa from Ra
					//5. if Ra is 0 unset the R
					//6. No clue whats happening with $installment.
					if(($rv['principal'] >= $installment['principal'] && $rv['interest'] >= $installment['interest']) && $installment['amount'] > 0)
					{
						$datediff = diff_date($freeze_date, $rv['date']);
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$lf_matrix = update_lf_matrix($rv['date'], $freeze_date, $late_fee_rate, $lf_matrix);

							if($regs == "oct2015")
							{
								/*
								$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
								*/
								$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
								$logs .=  "<span style='color: #00a;'>CI: ".($installment['principal'])." for $datediff days: $compound_interest. </span>";
							}
							$tlogs = "";
							$temp_cli = 0;
							for($ddi = 1; $ddi <= $datediff; $ddi++)
							{
								/*
								$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
								*/
								$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

								$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
								//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
							}
							$cli += $temp_cli;
							//removed from ARF logs on nathan's request on 25042016. Only LI appears now since that's what's allowed.
							// if($regs == "oct2015")
							// $logs .= "<span style='color: #a00;'>CLI: $temp_cli for $datediff days. </span>";//($tlogs)<br />";
							
							


							$late_interest += round($daily_late_interest_rate/100*($interestable)*$datediff, 2);
							// if($regs != "oct2015")
							$logs .= "<span style='color: #f60;'>LI: \$$interestable paid $datediff days late: <strong>".round($daily_late_interest_rate/100*$interestable*$datediff, 2)."</strong>. </span>";
						}
						if($rv['amount'] > $installment['amount'])
						{
							//$repayments[$rkey+1]['principal'] += $installment['principal'] - $rv['principal'];
						}
						//Deducting paid principal from repayments principal so that it does not come in the calculation in the next iteration
						//delete $logs .= print_r($rv, true)."<br />reducing rv amount from ".$repayments[$rkey]['amount']."<br />";
						if($rv['principal'] > 0) $repayments[$rkey]['principal'] -= $installment['principal'];
						$repayments[$rkey]['interest'] -= $installment['interest'];
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
						//delete $logs .= print_r($repayments[$rkey], true)."<br />reducing rv amount to ".$repayments[$rkey]['amount']."<br />";
						if($repayments[$rkey]['amount'] == 0) unset($repayments[$rkey]);
						
						//TODO - Shouldn't this be deducted from multi-installments if repayment principal is more than isntallment ?
						$installment['amount'] -= $rv['amount'];
						//Not sure what the line above is for when in the if clause the P and I of the R are more than the PS
						$installment['amount'] = 0;
						//delete $logs .= "{$rv['date']}:  Installment Principal => {$installment['principal']} - {$rv['principal']} = ".($installment['principal'] - $rv['principal'])."<br />";
						$installment['principal'] = round($installment['principal'] - $rv['principal'], 2);
						$installment['interest'] = round($installment['interest'] - $rv['interest'], 2);
						//Not sure what the 2 lines above are for when in the if clause the P and I of the R are more than the PS
						$installment['principal'] = 0; $installment['interest'] = 0;

						if($charge_late_interest_on_interest || $regs == "oct2015")
							$interestable = $installment['principal']+$installment['interest'];
						else
							$interestable = $installment['principal'];
						
						//delete $logs .= "Unsetting freeze date<br />";
						unset($freeze_date);
						break;
					}
					//IF THE P or I WAS LESS THAN THE INSTALLMENT
					//1. calculate lf/li if it was paid late
					//2. unset the R because its less than the PS
					else if($rv['principal'] < $installment['principal'] || $rv['interest'] < $installment['interest'])
					{
						$datediff = diff_date($freeze_date, $rv['date']);
						//$logs .= "$freeze_date, {$rv['date']}<br />";
						$late_interest_days = min(diff_date($freeze_date, $rv['date']), diff_date($old_rv_date, $rv['date']));
						//$logs .= "LID: min(diff_date($freeze_date, {$rv['date']}), diff_date($old_rv_date, {$rv['date']})) = $late_interest_days<br />";
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$lf_matrix = update_lf_matrix($rv['date'], $freeze_date, $late_fee_rate, $lf_matrix);

							if($regs == "oct2015")
							{
								/*
								$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
								*/
								$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
								//$logs .=  "2. compound interest ({$installment['principal']}+{$installment['interest']}) * pow(1 + {$daily_interest_rate}/100, ".($datediff).") ---------- $compound_interest<br />";
								$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'])." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
							}

							$tlogs = "";
							$temp_cli = 0;
							for($ddi = 1; $ddi <= $datediff; $ddi++)
							{
								/*
								$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
								*/
								$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);
								$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
								//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
							}
							$cli += $temp_cli;
							// if($regs == "oct2015")
							// $logs .= "<span style='color: #a00;'>CLI for $datediff days: $temp_cli. </span>";//($tlogs)<br />";

							$late_interest += round($daily_late_interest_rate/100*($interestable)*$late_interest_days, 2);
							// if($regs != "oct2015")
							$logs .= "<span style='color: #f60;'>LI: $interestable for $datediff days: $daily_late_interest_rate/100*$interestable*".$late_interest_days." = ".round($daily_late_interest_rate/100*$interestable*$late_interest_days, 2).". </span>";
					
						}
						$repayments[$rkey]['principal'] = round($repayments[$rkey]['principal'] - min($repayments[$rkey]['principal'], $installment['principal']), 2);
						$repayments[$rkey]['interest'] = round($repayments[$rkey]['interest'] - min($repayments[$rkey]['interest'], $installment['interest']), 2);
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
						if($repayments[$rkey]['amount'] == 0) unset($repayments[$rkey]);
						
						//$logs .= "reducing ".$installment['amount']." -= ".$rv['amount']."<br />";
						// $installment['principal'] = round($installment['principal'] - $rv['principal'], 2);
						// $installment['interest'] = round($installment['interest'] - $rv['interest'], 2);
						$installment['principal'] = round($installment['principal'] - min($rv['principal'], $installment['principal']), 2);
						$installment['interest'] = round($installment['interest'] - min($rv['interest'], $installment['interest']), 2);
						$installment['amount'] = $installment['principal'] + $installment['interest'];

						if($charge_late_interest_on_interest || $regs == "oct2015")
							$interestable = $installment['principal']+$installment['interest'];
						else
							$interestable = $installment['principal'];
						
						//delete $logs .= "Date frozen on {$rv['date']}<br />";
						if($installment['date'] < $rv['date']) $freeze_date = $rv['date'];
					}
					/*
					//IF ONE OF P or I IS LESS THAN THE INSTALLMENT
					//what if one of the P or I is paid more than the due?
					else if($rv['principal'] >= $installment['principal'] || $rv['interest'] >= $installment['interest'])
					{
						//what to do?
						$datediff = diff_date($freeze_date, $rv['date']);
						//$logs .= "$freeze_date, {$rv['date']}<br />";
						$late_interest_days = min(diff_date($freeze_date, $rv['date']), diff_date($old_rv_date, $rv['date']));
						//$logs .= "LID: min(diff_date($freeze_date, {$rv['date']}), diff_date($old_rv_date, {$rv['date']})) = $late_interest_days<br />";
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$late_interest += round($daily_late_interest_rate/100*$installment['principal']*$late_interest_days, 2);
							$logs .= "{$rv['date']}: - Late payment of a {$installment['principal']}+{$installment['interest']} due on {$installment['date']} not fully paid(\${$installment['amount']} still remaining) on {$rv['date']}:  $daily_late_interest_rate/100*{$installment['principal']}*".$late_interest_days." = ".round($daily_late_interest_rate/100*$installment['principal']*$late_interest_days, 2)."<br />";
					
						}

						$installment['principal'] = round($installment['principal'] - min($rv['principal'], $installment['principal']), 2);
						$installment['interest'] = round($installment['interest'] - min($rv['interest'], $installment['interest']), 2);
						$installment['amount'] = $installment['principal'] + $installment['interest'];

						$repayments[$rkey]['principal'] -= $installment['principal'];
						$repayments[$rkey]['interest'] -= $installment['interest'];
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
					}*/
					if($rv['principal'] > 0) $old_rv_date = $rv['date'];
				}
				//This block of code seems to be useless.
				//Deprecated on 28/12/2012
				else if(false)
				{
					$datediff = diff_date($installment['date'], $closing_date);
					//If it was paid late
					if($datediff > 0)
					{
						$installment_late_fee = $late_fee_rate;
					}
				}
			}
			//end of looping repayments

			//If the last installment due was paid partly, calculate late interest till closing date for the unpaid part
			if($installment['amount'] > 0)
			{
				$datediff = diff_date($freeze_date, $closing_date);
				$late_interest_days = min(diff_date($freeze_date, $closing_date), diff_date($old_rv_date, $closing_date));
				//delete $logs .= "Old rv date: $old_rv_date<br />";
				
				//If it was not paid till closing date
				//LF/LI should not add up if the last installment falls on the closing date itself.
				if($datediff > 0)
				{
					$installment_late_fee = $late_fee_rate;
					$lf_matrix = update_lf_matrix($closing_date, $freeze_date, $late_fee_rate, $lf_matrix);

					if($regs == "oct2015")
					{
						/*
						$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
						*/
						$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
						//$logs .=  "3. compound interest ({$installment['principal']}+{$installment['interest']}) * pow(1 + {$daily_interest_rate}/100, ".($datediff).") ---------- $compound_interest<br />";
						$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'])." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
					}

					$tlogs = "";
					$temp_cli = 0;
					for($ddi = 1; $ddi <= $datediff; $ddi++)
					{
						/*
						$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
						*/
						$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);
						$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
						//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
					}
					$cli += $temp_cli;
					//$logs .= "<br />$closing_date: CLOSING DATE: ";
					
					// if($regs == "oct2015")
					// 	$logs .= "<span style='color: #a00;'>CLI for $datediff days: $temp_cli </span>";//($tlogs)<br />";

					$late_interest += round($daily_late_interest_rate/100*($interestable)*$late_interest_days, 2);
					// if($regs != "oct2015")
						$logs .= "<span style='color: #f60;'>LI: $interestable for $late_interest_days days: $".round($daily_late_interest_rate/100*$interestable*$late_interest_days, 2).". </span>";
				}
			}
			
			//Final calculation of late fee using installment_late_fee and installment_late_fee_charged
			if($installment_late_fee > 0 && !$late_fee_raised)
			{
				$late_fee += $installment_late_fee;
				$logs .= "<span style='color: #0a0'>LF: $installment_late_fee. </span>";
			}
		}
		else
		{
			//$logs .=  "REPAYMENTS ENDED. closing date is $closing_date<br />";
			$datediff = diff_date($installment['date'], $closing_date);
			//If it was paid late
			if($datediff > 0)
			{
				if(!$late_fee_raised)
				{
					$late_fee += $late_fee_rate;
					$logs .= "<span style='color: #0a0'>LF: $late_fee_rate. </span>";
				}
				$lf_matrix = update_lf_matrix($closing_date, $installment['date'], $late_fee_rate, $lf_matrix);

				if($regs == "oct2015")
				{
					/*
					$compound_interest += (($installment['principal']) * pow((1+$daily_interest_rate/100), $datediff)) - ($installment['principal']);
					*/
					$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
					//$logs .=  "4. compound interest ".($installment['principal']+$installment['interest'])." - ({$installment['principal']}+{$installment['interest']}) * pow(".(1+$daily_interest_rate/100).", ".($datediff).") ---------- $compound_interest<br />";
					$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'] )." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
				}
				$tlogs = "";
				$temp_cli = 0;
				for($ddi = 1; $ddi <= $datediff; $ddi++)
				{
					/*
					$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
					*/
					$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);
					$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
					//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
				}
				$cli += $temp_cli;
				// if($regs == "oct2015")
				// $logs .= "<span style='color: #a00;'>CLI: $temp_cli for $datediff days. </span>";//($tlogs)<br />";


				$late_interest += round($daily_late_interest_rate/100*($interestable)*$datediff, 2);
				// if($regs != "oct2015")
				$logs .= "<span style='color: #f60;'>LI: \$$interestable for $datediff days till $closing_date: <strong>".round($daily_late_interest_rate/100*($interestable)*$datediff, 2)."</strong>. </span>";
			}
		}
		unset($freeze_date);
		//$logs .= "<hr />";
	}
	
	/****
	Principal and Interest calculation
	****/
	$closing_principal = $principal_due - $principal_paid;
	$closing_interest = $interest_due - $interest_paid + $interest_growth;
	if($regs == "oct2015")
	{
		$closing_interest += $compound_interest - $compound_interest_paid;
		//commented on 08022016 because of regulatory changes due to which LI is applicable on P+I instead of P+I+CI
		//$late_interest = $cli;
	}
		
	$closing_contract_variation_fee = max($contract_variation_fee_due - $contract_variation_fee_paid, 0);

	$dis_late_fee=$db->get_first("SELECT late_fee FROM disbursements WHERE id = '$disbursement_id'");
	$frequency=$db->get_first("SELECT time_frequencies.name FROM disbursements join time_frequencies on disbursements.payment_frequency_id=time_frequencies.id WHERE disbursements.id = '$disbursement_id'");

	if($frequency=='monthly'){
		$lf_matrix2=array();
		foreach($lf_matrix as $k=>$lfm){
			$lf_matrix2[date('Y-m-01',strtotime($k))]=$lfm;
		}
		$lf_matrix=$lf_matrix2;
	}

	foreach($lf_matrix as $lfm)
	{
		$static_late_fee += min($lfm, $dis_late_fee);
	}
	if($regs == "oct2015" && $borrower_type_id != 2)
		$late_fee = $static_late_fee;
	
	$logs .= "<br /><br />";

	if($closing_principal)
		$logs .= "P: $principal_due - (already paid = $principal_paid) = $closing_principal<br />";
	if($closing_interest)
		$logs .= "I: $interest_due(Due) - $interest_paid(Paid) + CI($compound_interest) + (Interest growth = $interest_growth) - (CI paid = $compound_interest_paid) = $closing_interest<br />";
	if($compound_interest - $compound_interest_paid > 0)
		$logs .= "CI: $compound_interest (already paid = $compound_interest_paid) = ".($compound_interest - $compound_interest_paid)."<br />";
	if($late_fee - $late_fee_charged != 0)
		$logs .= "LF: $late_fee - (already paid = $late_fee_charged) = ".($late_fee - $late_fee_charged)."<br />";
	if($late_interest - $late_interest_charged != 0)
		$logs .= "LI: $late_interest - (already paid = $late_interest_charged) = ".($late_interest - $late_interest_charged)."<br />";
	if($closing_contract_variation_fee > 0)
		$logs .= "CVF: $contract_variation_fee_due - (already paid = $contract_variation_fee_paid) = $closing_contract_variation_fee<br />";

	//$logs .= "<style>body {font-size: 14px; line-height: 1.5; font-family: arial;}</style>";
	
	//$late_fee -= $late_fee_charged;
	$late_fee = round($late_fee, 2) - round($late_fee_charged, 2); //rounding logic added on 18122015
	//$late_interest -= $late_interest_charged;
	$late_interest = round($late_interest, 2) - round($late_interest_charged, 2); //rounding logic added on 18122015
	
	$closing_total = $closing_principal + $closing_interest + $late_fee + $late_interest + $closing_contract_variation_fee;
	
	$return = array(
		'principal' => round($closing_principal, 2), 
		'full_os_principal' => round($full_os_principal, 2), 
		'interest' => round($closing_interest, 2), 
		'compound_interest' => round($compound_interest - $compound_interest_paid, 2), 
		'interest_growth' => round($interest_growth, 2), 
		'late_fee' => round($late_fee, 2), 
		'late_interest' => round($late_interest, 2), 
		'contract_variation_fee' => round($closing_contract_variation_fee, 2), 
		'closing_total' => $closing_total, 
		'logs' => $logs, 
	);

	//$logs .= "<br /><br /><br /><br />final return: ".print_r($return, true);
	
	return $return;
}

function calculate_due_at_end_of_date($disbursement_id, $date, $mode = '', $show_bad_debit_till_date=0) //till $date
{
	global $late_fee_raised_date;
	$late_fee_raised_date='';
	//print "$disbursement_id, $date";die();
	$db = load_class('database');

	$disbursement_date = $db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
	if(strtotime($disbursement_date) >= strtotime("2015-10-01"))
		$regs = "oct2015";

	$borrower_type_id = $db->get_first("SELECT borrower_type_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id'");

	if($borrower_type_id == 2)
		$logs .= "Customer is Corporate.<br /><br />";

	if($regs != "oct2015")
		$charge_late_interest_on_interest = get_option('charge_late_interest_on_interest');

	if($charge_late_interest_on_interest)
		$logs .= "LI on interest is enabled<br /><br />";
	
	//Check if loan is closed
	
	if(is_closed($disbursement_id, $date, $show_bad_debit_till_date))
	{
		
		return array('principal' => 0, 'full_os_principal' => 0, 'interest' => 0, 'interest_growth' => 0, 'late_fee' => 0, 'late_interest' => 0, 'closing_total' => 0, 'logs' => "Loan is closed", 'loan_closed'=>1);
	}
	$closing_date = $db->mres($date);
	//Full os principal 
	//pkd
	$full_os_principal = $db->get_first("SELECT d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND deleted = 0 and date <= '$closing_date') FROM disbursements d WHERE id = '$disbursement_id' ");

	
	//$logs .= "Calculating Dues for $disbursement_id as on $date<br /><br />";
	
	
	#---------------------------------------------------------
	#Late interest and Late fee calculation - added at the end
	#---------------------------------------------------------
	#Late interest and Late fee if there are unpaid payment schedules
	#Get all repayments and Payment schedules. Cancell off the fully paid ones. Remaining payment schedule will be used to calculate late fee and late interest.
	
	$late_rates = get_fee_details($disbursement_id);
	$late_fee_rate = $late_rates['late_fee_rate'];
	$daily_late_interest_rate = $late_rates['daily_late_interest_rate'];
	$daily_interest_rate = $late_rates['daily_interest_rate'];
	$logs .= "Daily Late Interest Rate: $daily_late_interest_rate, Daily Interest Rate: $daily_interest_rate. <span style='opacity: 0.4;'>Repayments without P or I are not shown below.</span><br /><br />";
	if(get_option("enable_interest_growth") && $regs != "oct2015")
	{
		$interest_growth = get_interest_growth($disbursement_id, $date, '0000-00-00');
		$logs .= $interest_growth['logs'];
		$interest_growth = $interest_growth['interest_growth'];
	}
	
	#Repayments done
	//$total_paid = 0;
	//pkd
	$sql = "SELECT * FROM repayments WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND cheque_dishonour != '1' AND amount != acceptance_fee AND deleted = 0  ORDER BY date ASC";
	//die($sql);
	$query = $db->query($sql) or die($sql);
	$repayments = array();
	if(mysqli_num_rows($query))
	{
		while($r3 = mysqli_fetch_assoc($query))
		{
			if($r3['amount'] > 0)
			{
				$repayments[] = array('date' => $r3['date'], 'principal' => $r3['principal'], 'interest' => $r3['interest'], 'late_fee' => $r3['late_fee'], 'amount' => $r3['principal']+$r3['interest']);
				$principal_paid += $r3['principal'];
				$interest_paid += $r3['interest'];
				$contract_variation_fee_paid += $r3['contract_variation_fee'];
				if($r3['compound_interest'] > 0 AND $r3['compound_interest'] <= $r3['interest'])
				{
					$compound_interest_paid += $r3['compound_interest'];
					$interest_paid -= $r3['compound_interest'];
				}
			}
		}
	}
	
	if($mode == "old")
	{
		#Payment Schedule
		$sql = "SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND (skip = '0') AND deleted = 0 AND date <= '$closing_date' ORDER BY date ASC";
	}
	else
	{
		//in case of a LF based verbal consolidation use the original PS of the loan
		if($db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0 AND late_fee > 0") > 0)
		{
			$installment_count = $db->get_first("SELECT installment_count FROM disbursements WHERE id = '$disbursement_id'");
			$ignore_inactive_ps = " AND 1 ";
		}
		//else use the active PS (- this basically means the original contract PS - this is wrongly commented i think 3/11/2015)
		//get the installment count by checking the number of active installments and the select the TOP # of installments based on that to get the original contract PS.
		else
		{
			$installment_count = $db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");
			$ignore_inactive_ps = " AND skip != '2' ";
		}

		#Payment Schedule
		$sql = "SELECT * FROM (SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 ORDER BY date, id ASC LIMIT $installment_count) as limited_ps WHERE date <= '$closing_date' ORDER BY date ASC";
	}
	$query = $db->query($sql) or die($sql);
	$due = array();
	if(mysqli_num_rows($query))
	{
		while($r = mysqli_fetch_assoc($query))
		{
			if($r['skip'] == "1" && $mode == "old")
			{
				$r['principal'] = $r['interest'] = 0;
			}
			else
			{
				$principal_due += $r['principal'];
				$interest_due += $r['interest'];
				$contract_variation_fee_due += $r['contract_variation_fee'];
				$late_fee_due += $r['late_fee'];
				$late_interest_due += $r['late_interest'];
			}
			$due[] = array(
				'date' => $r['date'], 
				'principal' => $r['principal'], 
				'interest' => $r['interest'],
				'late_fee' => $r['late_fee'], 
				'late_interest' => $r['late_interest'],  
				'status' => $r['skip'], 
				'amount' => $r['principal']+$r['interest'], 
			);
		}
	}
	
	#New logic for calculating LATE FEE and LATE INTEREST
	$late_interest = 0;
	$late_fee = 0;
	$late_fee_charged = $db->get_first("SELECT SUM(late_fee) FROM repayments WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND cheque_dishonour = '0' AND deleted = 0");
	$late_interest_charged = $db->get_first("SELECT SUM(late_interest) FROM repayments WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND cheque_dishonour = '0' AND deleted = 0");
	
	$excess_principal_payment = 0; $excess_interest_payment = 0; $compound_interest = 0;
	//first the installments are looped. Under each installments the repayments are looped
	foreach($due as $k => $installment)
	{
		//added 28092015 for oct2015 regs
		if($charge_late_interest_on_interest || $regs == "oct2015")
			$interestable = $installment['principal']+$installment['interest'];
		else
			$interestable = $installment['principal'];
				
		$logs .=  "<br />{$installment['date']}: Due {$installment['principal']}+{$installment['interest']}. ";// INSTALLMENT $k.";
		//delete $logs .= "New Installment<br />";
		$late_fee_raised = false; 
		$installment_late_fee = 0; //the late fee for an installment
		if($installment['status'] == "1" && $mode == "old") //installment was skipped
		{
			$late_fee_raised = true;
			$installment_late_fee = $late_fee_rate;
			$late_fee += $installment_late_fee;
			$logs .= "Installment due on {$installment['date']} skipped.<br />Late fee: $installment_late_fee<br />";
		}
		if($installment['late_fee'] > 0)
		{
			 $late_fee += $installment['late_fee'];
			 $logs .= "{$installment['date']} Installment has a late fee of {$installment['late_fee']}<br />";
		}
		if(count($repayments))
		{
			//$logs .=  count($repayments)." REPAYMENTS FOUND<br />";
			unset($old_rv_date);
			foreach($repayments as $rkey=>$rv)
			{
				//added 28092015 for oct2015 regs
				if($charge_late_interest_on_interest || $regs == "oct2015")
					$interestable = $installment['principal']+$installment['interest'];
				else
					$interestable = $installment['principal'];

				if($rv['principal'] > 0 || $rv['interest'] > 0)
					$logs .=  "<br />{$rv['date']}: Repayment P: {$rv['principal']}, I: {$rv['interest']}, LF: {$rv['late_fee']}. ";// REPAYMENT $rkey. ";
				if(!$freeze_date) $freeze_date = $installment['date'];
				//delete $logs .= "Date frozen on $freeze_date<br />";
				if($rv['amount'] > 0)
				{
					//IF THE P AND I WAS MORE/EQUAL TO THE INSTALLMENT
					//1. calculate lf/li if it was paid late
					//2. deduct PSp from Rp
					//3. deduct PSi from Ri
					//4. deduct PSa from Ra
					//5. if Ra is 0 unset the R
					//6. No clue whats happening with $installment.
					if(($rv['principal'] >= $installment['principal'] && $rv['interest'] >= $installment['interest']) && $installment['amount'] > 0)
					{
						$datediff = diff_date($freeze_date, $rv['date']);
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$lf_matrix = update_lf_matrix($rv['date'], $freeze_date, $late_fee_rate, $lf_matrix);

							if($regs == "oct2015")
							{
								/*
								$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
								*/
								$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
								$logs .=  "<span style='color: #00a;'>CI: ".($installment['principal'])." for $datediff days: $compound_interest. </span>";
							}
							$tlogs = "";
							$temp_cli = 0;
							for($ddi = 1; $ddi <= $datediff; $ddi++)
							{
								/*
								$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
								*/
								$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

								$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
								//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
							}
							$cli += $temp_cli;
							//removed from ARF logs on nathan's request on 25042016. Only LI appears now since that's what's allowed.
							// if($regs == "oct2015")
							// $logs .= "<span style='color: #a00;'>CLI: $temp_cli for $datediff days. </span>";//($tlogs)<br />";
							
							


							$late_interest += round($daily_late_interest_rate/100*($interestable)*$datediff, 2);
							// if($regs != "oct2015")
							$logs .= "<span style='color: #f60;'>LI: \$$interestable paid $datediff days late: <strong>".round($daily_late_interest_rate/100*$interestable*$datediff, 2)."</strong>. </span>";
						}
						if($rv['amount'] > $installment['amount'])
						{
							//$repayments[$rkey+1]['principal'] += $installment['principal'] - $rv['principal'];
						}
						//Deducting paid principal from repayments principal so that it does not come in the calculation in the next iteration
						//delete $logs .= print_r($rv, true)."<br />reducing rv amount from ".$repayments[$rkey]['amount']."<br />";
						if($rv['principal'] > 0) $repayments[$rkey]['principal'] -= $installment['principal'];
						$repayments[$rkey]['interest'] -= $installment['interest'];
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
						//delete $logs .= print_r($repayments[$rkey], true)."<br />reducing rv amount to ".$repayments[$rkey]['amount']."<br />";
						if($repayments[$rkey]['amount'] == 0) unset($repayments[$rkey]);
						
						//TODO - Shouldn't this be deducted from multi-installments if repayment principal is more than isntallment ?
						$installment['amount'] -= $rv['amount'];
						//Not sure what the line above is for when in the if clause the P and I of the R are more than the PS
						$installment['amount'] = 0;
						//delete $logs .= "{$rv['date']}:  Installment Principal => {$installment['principal']} - {$rv['principal']} = ".($installment['principal'] - $rv['principal'])."<br />";
						$installment['principal'] = round($installment['principal'] - $rv['principal'], 2);
						$installment['interest'] = round($installment['interest'] - $rv['interest'], 2);
						//Not sure what the 2 lines above are for when in the if clause the P and I of the R are more than the PS
						$installment['principal'] = 0; $installment['interest'] = 0;

						if($charge_late_interest_on_interest || $regs == "oct2015")
							$interestable = $installment['principal']+$installment['interest'];
						else
							$interestable = $installment['principal'];
						
						//delete $logs .= "Unsetting freeze date<br />";
						unset($freeze_date);
						break;
					}
					//IF THE P or I WAS LESS THAN THE INSTALLMENT
					//1. calculate lf/li if it was paid late
					//2. unset the R because its less than the PS
					else if($rv['principal'] < $installment['principal'] || $rv['interest'] < $installment['interest'])
					{
						$datediff = diff_date($freeze_date, $rv['date']);
						//$logs .= "$freeze_date, {$rv['date']}<br />";
						$late_interest_days = min(diff_date($freeze_date, $rv['date']), diff_date($old_rv_date, $rv['date']));
						//$logs .= "LID: min(diff_date($freeze_date, {$rv['date']}), diff_date($old_rv_date, {$rv['date']})) = $late_interest_days<br />";
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$lf_matrix = update_lf_matrix($rv['date'], $freeze_date, $late_fee_rate, $lf_matrix);

							if($regs == "oct2015")
							{
								/*
								$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
								*/
								$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
								//$logs .=  "2. compound interest ({$installment['principal']}+{$installment['interest']}) * pow(1 + {$daily_interest_rate}/100, ".($datediff).") ---------- $compound_interest<br />";
								$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'])." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
							}

							$tlogs = "";
							$temp_cli = 0;
							for($ddi = 1; $ddi <= $datediff; $ddi++)
							{
								/*
								$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
								*/
								$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

								$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
								//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
							}
							$cli += $temp_cli;
							// if($regs == "oct2015")
							// $logs .= "<span style='color: #a00;'>CLI for $datediff days: $temp_cli. </span>";//($tlogs)<br />";

							$late_interest += round($daily_late_interest_rate/100*($interestable)*$late_interest_days, 2);
							// if($regs != "oct2015")
							$logs .= "<span style='color: #f60;'>LI: $interestable for $datediff days: $daily_late_interest_rate/100*$interestable*".$late_interest_days." = ".round($daily_late_interest_rate/100*$interestable*$late_interest_days, 2).". </span>";
					
						}
						$repayments[$rkey]['principal'] = round($repayments[$rkey]['principal'] - min($repayments[$rkey]['principal'], $installment['principal']), 2);
						$repayments[$rkey]['interest'] = round($repayments[$rkey]['interest'] - min($repayments[$rkey]['interest'], $installment['interest']), 2);
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
						if($repayments[$rkey]['amount'] == 0) unset($repayments[$rkey]);
						
						//$logs .= "reducing ".$installment['amount']." -= ".$rv['amount']."<br />";
						// $installment['principal'] = round($installment['principal'] - $rv['principal'], 2);
						// $installment['interest'] = round($installment['interest'] - $rv['interest'], 2);
						$installment['principal'] = round($installment['principal'] - min($rv['principal'], $installment['principal']), 2);
						$installment['interest'] = round($installment['interest'] - min($rv['interest'], $installment['interest']), 2);
						$installment['amount'] = $installment['principal'] + $installment['interest'];

						if($charge_late_interest_on_interest || $regs == "oct2015")
							$interestable = $installment['principal']+$installment['interest'];
						else
							$interestable = $installment['principal'];
						
						//delete $logs .= "Date frozen on {$rv['date']}<br />";
						if($installment['date'] < $rv['date']) $freeze_date = $rv['date'];
					}
					/*
					//IF ONE OF P or I IS LESS THAN THE INSTALLMENT
					//what if one of the P or I is paid more than the due?
					else if($rv['principal'] >= $installment['principal'] || $rv['interest'] >= $installment['interest'])
					{
						//what to do?
						$datediff = diff_date($freeze_date, $rv['date']);
						//$logs .= "$freeze_date, {$rv['date']}<br />";
						$late_interest_days = min(diff_date($freeze_date, $rv['date']), diff_date($old_rv_date, $rv['date']));
						//$logs .= "LID: min(diff_date($freeze_date, {$rv['date']}), diff_date($old_rv_date, {$rv['date']})) = $late_interest_days<br />";
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$late_interest += round($daily_late_interest_rate/100*$installment['principal']*$late_interest_days, 2);
							$logs .= "{$rv['date']}: - Late payment of a {$installment['principal']}+{$installment['interest']} due on {$installment['date']} not fully paid(\${$installment['amount']} still remaining) on {$rv['date']}:  $daily_late_interest_rate/100*{$installment['principal']}*".$late_interest_days." = ".round($daily_late_interest_rate/100*$installment['principal']*$late_interest_days, 2)."<br />";
					
						}

						$installment['principal'] = round($installment['principal'] - min($rv['principal'], $installment['principal']), 2);
						$installment['interest'] = round($installment['interest'] - min($rv['interest'], $installment['interest']), 2);
						$installment['amount'] = $installment['principal'] + $installment['interest'];

						$repayments[$rkey]['principal'] -= $installment['principal'];
						$repayments[$rkey]['interest'] -= $installment['interest'];
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
					}*/
					if($rv['principal'] > 0) $old_rv_date = $rv['date'];
				}
				//This block of code seems to be useless.
				//Deprecated on 28/12/2012
				else if(false)
				{
					$datediff = diff_date($installment['date'], $closing_date);
					//If it was paid late
					if($datediff > 0)
					{
						$installment_late_fee = $late_fee_rate;
					}
				}
			}
			//end of looping repayments

			//If the last installment due was paid partly, calculate late interest till closing date for the unpaid part
			if($installment['amount'] > 0)
			{
				$datediff = diff_date($freeze_date, $closing_date);
				$late_interest_days = min(diff_date($freeze_date, $closing_date), diff_date($old_rv_date, $closing_date));
				//delete $logs .= "Old rv date: $old_rv_date<br />";
				
				//If it was not paid till closing date
				//LF/LI should not add up if the last installment falls on the closing date itself.
				if($datediff > 0)
				{
					$installment_late_fee = $late_fee_rate;
					$lf_matrix = update_lf_matrix($closing_date, $freeze_date, $late_fee_rate, $lf_matrix);

					if($regs == "oct2015")
					{
						/*
						$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
						*/
						$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
						//$logs .=  "3. compound interest ({$installment['principal']}+{$installment['interest']}) * pow(1 + {$daily_interest_rate}/100, ".($datediff).") ---------- $compound_interest<br />";
						$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'])." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
					}

					$tlogs = "";
					$temp_cli = 0;
					for($ddi = 1; $ddi <= $datediff; $ddi++)
					{
						/*
						$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
						*/
						$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);
						$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
						//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
					}
					$cli += $temp_cli;
					//$logs .= "<br />$closing_date: CLOSING DATE: ";
					
					// if($regs == "oct2015")
					// 	$logs .= "<span style='color: #a00;'>CLI for $datediff days: $temp_cli </span>";//($tlogs)<br />";

					$late_interest += round($daily_late_interest_rate/100*($interestable)*$late_interest_days, 2);
					// if($regs != "oct2015")
						$logs .= "<span style='color: #f60;'>LI: $interestable for $late_interest_days days: $".round($daily_late_interest_rate/100*$interestable*$late_interest_days, 2).". </span>";
				}
			}
			
			//Final calculation of late fee using installment_late_fee and installment_late_fee_charged
			if($installment_late_fee > 0 && !$late_fee_raised)
			{
				$late_fee += $installment_late_fee;
				$logs .= "<span style='color: #0a0'>LF: $installment_late_fee. </span>";
			}
		}
		else
		{
			//$logs .=  "REPAYMENTS ENDED. closing date is $closing_date<br />";
			$datediff = diff_date($installment['date'], $closing_date);
			//If it was paid late
			if($datediff > 0)
			{
				if(!$late_fee_raised)
				{
					$late_fee += $late_fee_rate;
					$logs .= "<span style='color: #0a0'>LF: $late_fee_rate. </span>";
				}
				$lf_matrix = update_lf_matrix($closing_date, $installment['date'], $late_fee_rate, $lf_matrix);

				if($regs == "oct2015")
				{
					/*
					$compound_interest += (($installment['principal']) * pow((1+$daily_interest_rate/100), $datediff)) - ($installment['principal']);
					*/
					$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
					//$logs .=  "4. compound interest ".($installment['principal']+$installment['interest'])." - ({$installment['principal']}+{$installment['interest']}) * pow(".(1+$daily_interest_rate/100).", ".($datediff).") ---------- $compound_interest<br />";
					$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'] )." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
				}
				$tlogs = "";
				$temp_cli = 0;
				for($ddi = 1; $ddi <= $datediff; $ddi++)
				{
					/*
					$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
					*/
					$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

					$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
					//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
				}
				$cli += $temp_cli;
				// if($regs == "oct2015")
				// $logs .= "<span style='color: #a00;'>CLI: $temp_cli for $datediff days. </span>";//($tlogs)<br />";


				$late_interest += round($daily_late_interest_rate/100*($interestable)*$datediff, 2);
				// if($regs != "oct2015")
				$logs .= "<span style='color: #f60;'>LI: \$$interestable for $datediff days till $closing_date: <strong>".round($daily_late_interest_rate/100*($interestable)*$datediff, 2)."</strong>. </span>";
			}
		}
		unset($freeze_date);
		//$logs .= "<hr />";
	}
	
	/****
	Principal and Interest calculation
	****/
	$closing_principal = $principal_due - $principal_paid;
	$closing_interest = $interest_due - $interest_paid + $interest_growth;
	if($regs == "oct2015")
	{
		$closing_interest += $compound_interest - $compound_interest_paid;
		//commented on 08022016 because of regulatory changes due to which LI is applicable on P+I instead of P+I+CI
		//$late_interest = $cli;
	}
		
	$closing_contract_variation_fee = max($contract_variation_fee_due - $contract_variation_fee_paid, 0);

	$dis_late_fee=$db->get_first("SELECT late_fee FROM disbursements WHERE id = '$disbursement_id'");
	$frequency=$db->get_first("SELECT time_frequencies.name FROM disbursements join time_frequencies on disbursements.payment_frequency_id=time_frequencies.id WHERE disbursements.id = '$disbursement_id'");

	if($frequency=='monthly'){
		$lf_matrix2=array();
		foreach($lf_matrix as $k=>$lfm){
			$lf_matrix2[date('Y-m-01',strtotime($k))]=$lfm;
		}
		$lf_matrix=$lf_matrix2;
	}

	foreach($lf_matrix as $lfm)
	{
		$static_late_fee += min($lfm, $dis_late_fee);
	}
	if($regs == "oct2015" && $borrower_type_id != 2)
		$late_fee = $static_late_fee;
	
	$logs .= "<br /><br />";

	if($closing_principal)
		$logs .= "P: $principal_due - (already paid = $principal_paid) = $closing_principal<br />";
	if($closing_interest)
		$logs .= "I: $interest_due(Due) - $interest_paid(Paid) + CI($compound_interest) + (Interest growth = $interest_growth) - (CI paid = $compound_interest_paid) = $closing_interest<br />";
	if($compound_interest - $compound_interest_paid > 0)
		$logs .= "CI: $compound_interest (already paid = $compound_interest_paid) = ".($compound_interest - $compound_interest_paid)."<br />";
	if($late_fee - $late_fee_charged != 0)
		$logs .= "LF: $late_fee - (already paid = $late_fee_charged) = ".($late_fee - $late_fee_charged)."<br />";
	if($late_interest - $late_interest_charged != 0)
		$logs .= "LI: $late_interest - (already paid = $late_interest_charged) = ".($late_interest - $late_interest_charged)."<br />";
	if($closing_contract_variation_fee > 0)
		$logs .= "CVF: $contract_variation_fee_due - (already paid = $contract_variation_fee_paid) = $closing_contract_variation_fee<br />";

	//$logs .= "<style>body {font-size: 14px; line-height: 1.5; font-family: arial;}</style>";
	
	//$late_fee -= $late_fee_charged;
	$late_fee = round($late_fee, 2) - round($late_fee_charged, 2); //rounding logic added on 18122015
	//$late_interest -= $late_interest_charged;
	$late_interest = round($late_interest, 2) - round($late_interest_charged, 2); //rounding logic added on 18122015
	
	$closing_total = $closing_principal + $closing_interest + $late_fee + $late_interest + $closing_contract_variation_fee;
	
	$return = array(
		'principal' => round($closing_principal, 2), 
		'full_os_principal' => round($full_os_principal, 2), 
		'interest' => round($closing_interest, 2), 
		'compound_interest' => round($compound_interest - $compound_interest_paid, 2), 
		'interest_growth' => round($interest_growth, 2), 
		'late_fee' => round($late_fee, 2), 
		'late_interest' => round($late_interest, 2), 
		'contract_variation_fee' => round($closing_contract_variation_fee, 2), 
		'closing_total' => $closing_total, 
		'logs' => $logs, 
		'loan_closed'=>is_closed($disbursement_id, $date, $show_bad_debit_till_date)
	);

	//$logs .= "<br /><br /><br /><br />final return: ".print_r($return, true);
	
	return $return;
}


function calculate_due_till_date($disbursement_id, $date, $mode = '', $show_bad_debit_till_date=0) //till $date
{
	global $late_fee_raised_date;
	$late_fee_raised_date='';
	//print "$disbursement_id, $date";die();
	$db = load_class('database');

	$disbursement_date = $db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
	if(strtotime($disbursement_date) >= strtotime("2015-10-01"))
		$regs = "oct2015";

	$borrower_type_id = $db->get_first("SELECT borrower_type_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id'");

	if($borrower_type_id == 2)
		$logs .= "Customer is Corporate.<br /><br />";

	if($regs != "oct2015")
		$charge_late_interest_on_interest = get_option('charge_late_interest_on_interest');

	if($charge_late_interest_on_interest)
		$logs .= "LI on interest is enabled<br /><br />";
	
	//Check if loan is closed
	if(is_closed($disbursement_id, $date, $show_bad_debit_till_date))
	{
		return array('principal' => 0, 'full_os_principal' => 0, 'interest' => 0, 'interest_growth' => 0, 'late_fee' => 0, 'late_interest' => 0, 'closing_total' => 0, 'logs' => "Loan is closed");
	}
	$closing_date = $db->mres($date);
	//Full os principal 
	//pkd
	$full_os_principal = $db->get_first("SELECT d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments_bdr_view WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND deleted = 0 and date < '$closing_date'  and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))) FROM disbursements d WHERE id = '$disbursement_id' and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");

	
	//$logs .= "Calculating Dues for $disbursement_id as on $date<br /><br />";
	
	
	#---------------------------------------------------------
	#Late interest and Late fee calculation - added at the end
	#---------------------------------------------------------
	#Late interest and Late fee if there are unpaid payment schedules
	#Get all repayments and Payment schedules. Cancell off the fully paid ones. Remaining payment schedule will be used to calculate late fee and late interest.
	
	$late_rates = get_fee_details($disbursement_id);
	$late_fee_rate = $late_rates['late_fee_rate'];
	$daily_late_interest_rate = $late_rates['daily_late_interest_rate'];
	$daily_interest_rate = $late_rates['daily_interest_rate'];
	$logs .= "Daily Late Interest Rate: $daily_late_interest_rate, Daily Interest Rate: $daily_interest_rate. <span style='opacity: 0.4;'>Repayments without P or I are not shown below.</span><br /><br />";
	if(get_option("enable_interest_growth") && $regs != "oct2015")
	{
		$interest_growth = get_interest_growth($disbursement_id, $date, '0000-00-00');
		$logs .= $interest_growth['logs'];
		$interest_growth = $interest_growth['interest_growth'];
	}
	
	#Repayments done
	//$total_paid = 0;
	//pkd
	$sql = "SELECT * FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' AND date < '$closing_date' AND cheque_dishonour != '1' AND amount != acceptance_fee AND deleted = 0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) ORDER BY date ASC";
	//die($sql);
	$query = $db->query($sql) or die($sql);
	$repayments = array();
	if(mysqli_num_rows($query))
	{
		while($r3 = mysqli_fetch_assoc($query))
		{
			if($r3['amount'] > 0)
			{
				$repayments[] = array('date' => $r3['date'], 'principal' => $r3['principal'], 'interest' => $r3['interest'], 'late_fee' => $r3['late_fee'], 'amount' => $r3['principal']+$r3['interest']);
				$principal_paid += $r3['principal'];
				$interest_paid += $r3['interest'];
				$contract_variation_fee_paid += $r3['contract_variation_fee'];
				if($r3['compound_interest'] > 0 AND $r3['compound_interest'] <= $r3['interest'])
				{
					$compound_interest_paid += $r3['compound_interest'];
					$interest_paid -= $r3['compound_interest'];
				}
			}
		}
	}
	
	if($mode == "old")
	{
		#Payment Schedule
		$sql = "SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND (skip = '0') AND deleted = 0 AND date < '$closing_date' ORDER BY date ASC";
	}
	else
	{
		//in case of a LF based verbal consolidation use the original PS of the loan
		if($db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0 AND late_fee > 0") > 0)
		{
			$installment_count = $db->get_first("SELECT installment_count FROM disbursements WHERE id = '$disbursement_id'");
			$ignore_inactive_ps = " AND 1 ";
		}
		//else use the active PS (- this basically means the original contract PS - this is wrongly commented i think 3/11/2015)
		//get the installment count by checking the number of active installments and the select the TOP # of installments based on that to get the original contract PS.
		else
		{
			$installment_count = $db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");
			$ignore_inactive_ps = " AND skip != '2' ";
		}

		#Payment Schedule
		$sql = "SELECT * FROM (SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 ORDER BY date, id ASC LIMIT $installment_count) as limited_ps WHERE date <= '$closing_date' ORDER BY date ASC";
	}
	$query = $db->query($sql) or die($sql);
	$due = array();
	if(mysqli_num_rows($query))
	{
		while($r = mysqli_fetch_assoc($query))
		{
			if($r['skip'] == "1" && $mode == "old")
			{
				$r['principal'] = $r['interest'] = 0;
			}
			else
			{
				$principal_due += $r['principal'];
				$interest_due += $r['interest'];
				$contract_variation_fee_due += $r['contract_variation_fee'];
				$late_fee_due += $r['late_fee'];
				$late_interest_due += $r['late_interest'];
			}
			$due[] = array(
				'date' => $r['date'], 
				'principal' => $r['principal'], 
				'interest' => $r['interest'],
				'late_fee' => $r['late_fee'], 
				'late_interest' => $r['late_interest'],  
				'status' => $r['skip'], 
				'amount' => $r['principal']+$r['interest'], 
			);
		}
	}
	
	#New logic for calculating LATE FEE and LATE INTEREST
	$late_interest = 0;
	$late_fee = 0;
	$late_fee_charged = $db->get_first("SELECT SUM(late_fee) FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' AND date < '$closing_date' AND cheque_dishonour = '0' AND deleted = 0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");
	$late_interest_charged = $db->get_first("SELECT SUM(late_interest) FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' AND date < '$closing_date' AND cheque_dishonour = '0' AND deleted = 0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");
	
	$excess_principal_payment = 0; $excess_interest_payment = 0; $compound_interest = 0;
	//first the installments are looped. Under each installments the repayments are looped
	foreach($due as $k => $installment)
	{
		//added 28092015 for oct2015 regs
		if($charge_late_interest_on_interest || $regs == "oct2015")
			$interestable = $installment['principal']+$installment['interest'];
		else
			$interestable = $installment['principal'];
				
		$logs .=  "<br />{$installment['date']}: Due {$installment['principal']}+{$installment['interest']}. ";// INSTALLMENT $k.";
		//delete $logs .= "New Installment<br />";
		$late_fee_raised = false; 
		$installment_late_fee = 0; //the late fee for an installment
		if($installment['status'] == "1" && $mode == "old") //installment was skipped
		{
			$late_fee_raised = true;
			$installment_late_fee = $late_fee_rate;
			$late_fee += $installment_late_fee;
			$logs .= "Installment due on {$installment['date']} skipped.<br />Late fee: $installment_late_fee<br />";
		}
		if($installment['late_fee'] > 0)
		{
			 $late_fee += $installment['late_fee'];
			 $logs .= "{$installment['date']} Installment has a late fee of {$installment['late_fee']}<br />";
		}
		if(count($repayments))
		{
			//$logs .=  count($repayments)." REPAYMENTS FOUND<br />";
			unset($old_rv_date);
			foreach($repayments as $rkey=>$rv)
			{
				//added 28092015 for oct2015 regs
				if($charge_late_interest_on_interest || $regs == "oct2015")
					$interestable = $installment['principal']+$installment['interest'];
				else
					$interestable = $installment['principal'];

				if($rv['principal'] > 0 || $rv['interest'] > 0)
					$logs .=  "<br />{$rv['date']}: Repayment P: {$rv['principal']}, I: {$rv['interest']}, LF: {$rv['late_fee']}. ";// REPAYMENT $rkey. ";
				if(!$freeze_date) $freeze_date = $installment['date'];
				//delete $logs .= "Date frozen on $freeze_date<br />";
				if($rv['amount'] > 0)
				{
					//IF THE P AND I WAS MORE/EQUAL TO THE INSTALLMENT
					//1. calculate lf/li if it was paid late
					//2. deduct PSp from Rp
					//3. deduct PSi from Ri
					//4. deduct PSa from Ra
					//5. if Ra is 0 unset the R
					//6. No clue whats happening with $installment.
					if(($rv['principal'] >= $installment['principal'] && $rv['interest'] >= $installment['interest']) && $installment['amount'] > 0)
					{
						$datediff = diff_date($freeze_date, $rv['date']);
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$lf_matrix = update_lf_matrix($rv['date'], $freeze_date, $late_fee_rate, $lf_matrix);

							if($regs == "oct2015")
							{
								/*
								$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
								*/
								$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
								$logs .=  "<span style='color: #00a;'>CI: ".($installment['principal'])." for $datediff days: $compound_interest. </span>";
							}
							$tlogs = "";
							$temp_cli = 0;
							for($ddi = 1; $ddi <= $datediff; $ddi++)
							{
								/*
								$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
								*/
								$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

								$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
								//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
							}
							$cli += $temp_cli;
							//removed from ARF logs on nathan's request on 25042016. Only LI appears now since that's what's allowed.
							// if($regs == "oct2015")
							// $logs .= "<span style='color: #a00;'>CLI: $temp_cli for $datediff days. </span>";//($tlogs)<br />";
							
							


							$late_interest += round($daily_late_interest_rate/100*($interestable)*$datediff, 2);
							// if($regs != "oct2015")
							$logs .= "<span style='color: #f60;'>LI: \$$interestable paid $datediff days late: <strong>".round($daily_late_interest_rate/100*$interestable*$datediff, 2)."</strong>. </span>";
						}
						if($rv['amount'] > $installment['amount'])
						{
							//$repayments[$rkey+1]['principal'] += $installment['principal'] - $rv['principal'];
						}
						//Deducting paid principal from repayments principal so that it does not come in the calculation in the next iteration
						//delete $logs .= print_r($rv, true)."<br />reducing rv amount from ".$repayments[$rkey]['amount']."<br />";
						if($rv['principal'] > 0) $repayments[$rkey]['principal'] -= $installment['principal'];
						$repayments[$rkey]['interest'] -= $installment['interest'];
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
						//delete $logs .= print_r($repayments[$rkey], true)."<br />reducing rv amount to ".$repayments[$rkey]['amount']."<br />";
						if($repayments[$rkey]['amount'] == 0) unset($repayments[$rkey]);
						
						//TODO - Shouldn't this be deducted from multi-installments if repayment principal is more than isntallment ?
						$installment['amount'] -= $rv['amount'];
						//Not sure what the line above is for when in the if clause the P and I of the R are more than the PS
						$installment['amount'] = 0;
						//delete $logs .= "{$rv['date']}:  Installment Principal => {$installment['principal']} - {$rv['principal']} = ".($installment['principal'] - $rv['principal'])."<br />";
						$installment['principal'] = round($installment['principal'] - $rv['principal'], 2);
						$installment['interest'] = round($installment['interest'] - $rv['interest'], 2);
						//Not sure what the 2 lines above are for when in the if clause the P and I of the R are more than the PS
						$installment['principal'] = 0; $installment['interest'] = 0;

						if($charge_late_interest_on_interest || $regs == "oct2015")
							$interestable = $installment['principal']+$installment['interest'];
						else
							$interestable = $installment['principal'];
						
						//delete $logs .= "Unsetting freeze date<br />";
						unset($freeze_date);
						break;
					}
					//IF THE P or I WAS LESS THAN THE INSTALLMENT
					//1. calculate lf/li if it was paid late
					//2. unset the R because its less than the PS
					else if($rv['principal'] < $installment['principal'] || $rv['interest'] < $installment['interest'])
					{
						$datediff = diff_date($freeze_date, $rv['date']);
						//$logs .= "$freeze_date, {$rv['date']}<br />";
						$late_interest_days = min(diff_date($freeze_date, $rv['date']), diff_date($old_rv_date, $rv['date']));
						//$logs .= "LID: min(diff_date($freeze_date, {$rv['date']}), diff_date($old_rv_date, {$rv['date']})) = $late_interest_days<br />";
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$lf_matrix = update_lf_matrix($rv['date'], $freeze_date, $late_fee_rate, $lf_matrix);

							if($regs == "oct2015")
							{
								/*
								$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
								*/
								$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
								//$logs .=  "2. compound interest ({$installment['principal']}+{$installment['interest']}) * pow(1 + {$daily_interest_rate}/100, ".($datediff).") ---------- $compound_interest<br />";
								$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'])." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
							}

							$tlogs = "";
							$temp_cli = 0;
							for($ddi = 1; $ddi <= $datediff; $ddi++)
							{
								/*
								$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
								*/

								$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

								$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
								//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
							}
							$cli += $temp_cli;
							// if($regs == "oct2015")
							// $logs .= "<span style='color: #a00;'>CLI for $datediff days: $temp_cli. </span>";//($tlogs)<br />";

							$late_interest += round($daily_late_interest_rate/100*($interestable)*$late_interest_days, 2);
							// if($regs != "oct2015")
							$logs .= "<span style='color: #f60;'>LI: $interestable for $datediff days: $daily_late_interest_rate/100*$interestable*".$late_interest_days." = ".round($daily_late_interest_rate/100*$interestable*$late_interest_days, 2).". </span>";
					
						}
						$repayments[$rkey]['principal'] = round($repayments[$rkey]['principal'] - min($repayments[$rkey]['principal'], $installment['principal']), 2);
						$repayments[$rkey]['interest'] = round($repayments[$rkey]['interest'] - min($repayments[$rkey]['interest'], $installment['interest']), 2);
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
						if($repayments[$rkey]['amount'] == 0) unset($repayments[$rkey]);
						
						//$logs .= "reducing ".$installment['amount']." -= ".$rv['amount']."<br />";
						// $installment['principal'] = round($installment['principal'] - $rv['principal'], 2);
						// $installment['interest'] = round($installment['interest'] - $rv['interest'], 2);
						$installment['principal'] = round($installment['principal'] - min($rv['principal'], $installment['principal']), 2);
						$installment['interest'] = round($installment['interest'] - min($rv['interest'], $installment['interest']), 2);
						$installment['amount'] = $installment['principal'] + $installment['interest'];

						if($charge_late_interest_on_interest || $regs == "oct2015")
							$interestable = $installment['principal']+$installment['interest'];
						else
							$interestable = $installment['principal'];
						
						//delete $logs .= "Date frozen on {$rv['date']}<br />";
						if($installment['date'] < $rv['date']) $freeze_date = $rv['date'];
					}
					/*
					//IF ONE OF P or I IS LESS THAN THE INSTALLMENT
					//what if one of the P or I is paid more than the due?
					else if($rv['principal'] >= $installment['principal'] || $rv['interest'] >= $installment['interest'])
					{
						//what to do?
						$datediff = diff_date($freeze_date, $rv['date']);
						//$logs .= "$freeze_date, {$rv['date']}<br />";
						$late_interest_days = min(diff_date($freeze_date, $rv['date']), diff_date($old_rv_date, $rv['date']));
						//$logs .= "LID: min(diff_date($freeze_date, {$rv['date']}), diff_date($old_rv_date, {$rv['date']})) = $late_interest_days<br />";
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$late_interest += round($daily_late_interest_rate/100*$installment['principal']*$late_interest_days, 2);
							$logs .= "{$rv['date']}: - Late payment of a {$installment['principal']}+{$installment['interest']} due on {$installment['date']} not fully paid(\${$installment['amount']} still remaining) on {$rv['date']}:  $daily_late_interest_rate/100*{$installment['principal']}*".$late_interest_days." = ".round($daily_late_interest_rate/100*$installment['principal']*$late_interest_days, 2)."<br />";
					
						}

						$installment['principal'] = round($installment['principal'] - min($rv['principal'], $installment['principal']), 2);
						$installment['interest'] = round($installment['interest'] - min($rv['interest'], $installment['interest']), 2);
						$installment['amount'] = $installment['principal'] + $installment['interest'];

						$repayments[$rkey]['principal'] -= $installment['principal'];
						$repayments[$rkey]['interest'] -= $installment['interest'];
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
					}*/
					if($rv['principal'] > 0) $old_rv_date = $rv['date'];
				}
				//This block of code seems to be useless.
				//Deprecated on 28/12/2012
				else if(false)
				{
					$datediff = diff_date($installment['date'], $closing_date);
					//If it was paid late
					if($datediff > 0)
					{
						$installment_late_fee = $late_fee_rate;
					}
				}
			}
			//end of looping repayments

			//If the last installment due was paid partly, calculate late interest till closing date for the unpaid part
			if($installment['amount'] > 0)
			{
				$datediff = diff_date($freeze_date, $closing_date);
				$late_interest_days = min(diff_date($freeze_date, $closing_date), diff_date($old_rv_date, $closing_date));
				//delete $logs .= "Old rv date: $old_rv_date<br />";
				
				//If it was not paid till closing date
				//LF/LI should not add up if the last installment falls on the closing date itself.
				if($datediff > 0)
				{
					$installment_late_fee = $late_fee_rate;
					$lf_matrix = update_lf_matrix($closing_date, $freeze_date, $late_fee_rate, $lf_matrix);

					if($regs == "oct2015")
					{
						/*
						$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
						*/
						$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
						//$logs .=  "3. compound interest ({$installment['principal']}+{$installment['interest']}) * pow(1 + {$daily_interest_rate}/100, ".($datediff).") ---------- $compound_interest<br />";
						$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'])." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
					}

					$tlogs = "";
					$temp_cli = 0;
					for($ddi = 1; $ddi <= $datediff; $ddi++)
					{
						/*
						$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
						*/
						$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

						$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
						//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
					}
					$cli += $temp_cli;
					//$logs .= "<br />$closing_date: CLOSING DATE: ";
					
					// if($regs == "oct2015")
					// 	$logs .= "<span style='color: #a00;'>CLI for $datediff days: $temp_cli </span>";//($tlogs)<br />";

					$late_interest += round($daily_late_interest_rate/100*($interestable)*$late_interest_days, 2);
					// if($regs != "oct2015")
						$logs .= "<span style='color: #f60;'>LI: $interestable for $late_interest_days days: $".round($daily_late_interest_rate/100*$interestable*$late_interest_days, 2).". </span>";
				}
			}
			
			//Final calculation of late fee using installment_late_fee and installment_late_fee_charged
			if($installment_late_fee > 0 && !$late_fee_raised)
			{
				$late_fee += $installment_late_fee;
				$logs .= "<span style='color: #0a0'>LF: $installment_late_fee. </span>";
			}
		}
		else
		{
			//$logs .=  "REPAYMENTS ENDED. closing date is $closing_date<br />";
			$datediff = diff_date($installment['date'], $closing_date);
			//If it was paid late
			if($datediff > 0)
			{
				if(!$late_fee_raised)
				{
					$late_fee += $late_fee_rate;
					$logs .= "<span style='color: #0a0'>LF: $late_fee_rate. </span>";
				}
				$lf_matrix = update_lf_matrix($closing_date, $installment['date'], $late_fee_rate, $lf_matrix);

				if($regs == "oct2015")
				{
					/*
					$compound_interest += (($installment['principal']) * pow((1+$daily_interest_rate/100), $datediff)) - ($installment['principal']);
					*/
					$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
					//$logs .=  "4. compound interest ".($installment['principal']+$installment['interest'])." - ({$installment['principal']}+{$installment['interest']}) * pow(".(1+$daily_interest_rate/100).", ".($datediff).") ---------- $compound_interest<br />";
					$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'] )." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
				}
				$tlogs = "";
				$temp_cli = 0;
				for($ddi = 1; $ddi <= $datediff; $ddi++)
				{
					/*
					$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
					*/

					$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

					$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
					//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
				}
				$cli += $temp_cli;
				// if($regs == "oct2015")
				// $logs .= "<span style='color: #a00;'>CLI: $temp_cli for $datediff days. </span>";//($tlogs)<br />";


				$late_interest += round($daily_late_interest_rate/100*($interestable)*$datediff, 2);
				// if($regs != "oct2015")
				$logs .= "<span style='color: #f60;'>LI: \$$interestable for $datediff days till $closing_date: <strong>".round($daily_late_interest_rate/100*($interestable)*$datediff, 2)."</strong>. </span>";
			}
		}
		unset($freeze_date);
		//$logs .= "<hr />";
	}
	
	/****
	Principal and Interest calculation
	****/
	$closing_principal = $principal_due - $principal_paid;
	$closing_interest = $interest_due - $interest_paid + $interest_growth;
	if($regs == "oct2015")
	{
		$closing_interest += $compound_interest - $compound_interest_paid;
		//commented on 08022016 because of regulatory changes due to which LI is applicable on P+I instead of P+I+CI
		//$late_interest = $cli;
	}
		
	$closing_contract_variation_fee = max($contract_variation_fee_due - $contract_variation_fee_paid, 0);

	$dis_late_fee=$db->get_first("SELECT late_fee FROM disbursements WHERE id = '$disbursement_id'");
	$frequency=$db->get_first("SELECT time_frequencies.name FROM disbursements join time_frequencies on disbursements.payment_frequency_id=time_frequencies.id WHERE disbursements.id = '$disbursement_id'");

	if($frequency=='monthly'){
		$lf_matrix2=array();
		foreach($lf_matrix as $k=>$lfm){
			$lf_matrix2[date('Y-m-01',strtotime($k))]=$lfm;
		}
		$lf_matrix=$lf_matrix2;
	}

	foreach($lf_matrix as $lfm)
	{
		$static_late_fee += min($lfm, $dis_late_fee);
	}
	if($regs == "oct2015" && $borrower_type_id != 2)
		$late_fee = $static_late_fee;
	
	$logs .= "<br /><br />";

	if($closing_principal)
		$logs .= "P: $principal_due - (already paid = $principal_paid) = $closing_principal<br />";
	if($closing_interest)
		$logs .= "I: $interest_due(Due) - $interest_paid(Paid) + CI($compound_interest) + (Interest growth = $interest_growth) - (CI paid = $compound_interest_paid) = $closing_interest<br />";
	if($compound_interest - $compound_interest_paid > 0)
		$logs .= "CI: $compound_interest (already paid = $compound_interest_paid) = ".($compound_interest - $compound_interest_paid)."<br />";
	if($late_fee - $late_fee_charged != 0)
		$logs .= "LF: $late_fee - (already paid = $late_fee_charged) = ".($late_fee - $late_fee_charged)."<br />";
	if($late_interest - $late_interest_charged != 0)
		$logs .= "LI: $late_interest - (already paid = $late_interest_charged) = ".($late_interest - $late_interest_charged)."<br />";
	if($closing_contract_variation_fee > 0)
		$logs .= "CVF: $contract_variation_fee_due - (already paid = $contract_variation_fee_paid) = $closing_contract_variation_fee<br />";

	//$logs .= "<style>body {font-size: 14px; line-height: 1.5; font-family: arial;}</style>";
	
	//$late_fee -= $late_fee_charged;
	$late_fee_total=$late_fee;
	$late_fee = round($late_fee, 2) - round($late_fee_charged, 2); //rounding logic added on 18122015
	//$late_interest -= $late_interest_charged;
	$late_interest = round($late_interest, 2) - round($late_interest_charged, 2); //rounding logic added on 18122015
	
	$closing_total = $closing_principal + $closing_interest + $late_fee + $late_interest + $closing_contract_variation_fee;
	
	$return = array(
		'principal' => round($closing_principal, 2), 
		'full_os_principal' => round($full_os_principal, 2), 
		'interest' => round($closing_interest, 2), 
		'interest_total' => round($interest_due, 2), 
		'compound_interest' => round($compound_interest - $compound_interest_paid, 2), 
		'compound_interest_total' => round($compound_interest, 2), 
		'interest_and_ci_total' => round($interest_due+$compound_interest, 2), 
		'interest_growth' => round($interest_growth, 2), 
		'late_fee' => round($late_fee, 2), 
		'late_fee_total' => round($late_fee_total, 2), 
		'late_interest' => round($late_interest, 2), 
		'late_interest_total' => round($late_interest+$late_interest_charged, 2), 
		'contract_variation_fee' => round($closing_contract_variation_fee, 2), 
		'closing_total' => $closing_total, 
		'logs' => $logs, 
	);

	//$logs .= "<br /><br /><br /><br />final return: ".print_r($return, true);
	
	return $return;
}

function calculate_due_after_today_repayment($disbursement_id, $date, $mode = '', $show_bad_debit_till_date=0) //till $date
{
	global $late_fee_raised_date;
	$late_fee_raised_date='';
	//print "$disbursement_id, $date";die();
	$db = load_class('database');

	$disbursement_date = $db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
	if(strtotime($disbursement_date) >= strtotime("2015-10-01"))
		$regs = "oct2015";

	$borrower_type_id = $db->get_first("SELECT borrower_type_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id'");

	if($borrower_type_id == 2)
		$logs .= "Customer is Corporate.<br /><br />";

	if($regs != "oct2015")
		$charge_late_interest_on_interest = get_option('charge_late_interest_on_interest');

	if($charge_late_interest_on_interest)
		$logs .= "LI on interest is enabled<br /><br />";
	
	//Check if loan is closed
	if(is_closed($disbursement_id, $date, $show_bad_debit_till_date))
	{
		//return array('principal' => 0, 'full_os_principal' => 0, 'interest' => 0, 'interest_growth' => 0, 'late_fee' => 0, 'late_interest' => 0, 'closing_total' => 0, 'logs' => "Loan is closed");
	}
	$closing_date = $db->mres($date);
	//Full os principal 
	//pkd
	$full_os_principal = $db->get_first("SELECT d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments_bdr_view WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND deleted = 0 and date < '$closing_date'  and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))) FROM disbursements d WHERE id = '$disbursement_id' and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");

	
	//$logs .= "Calculating Dues for $disbursement_id as on $date<br /><br />";
	
	
	#---------------------------------------------------------
	#Late interest and Late fee calculation - added at the end
	#---------------------------------------------------------
	#Late interest and Late fee if there are unpaid payment schedules
	#Get all repayments and Payment schedules. Cancell off the fully paid ones. Remaining payment schedule will be used to calculate late fee and late interest.
	
	$late_rates = get_fee_details($disbursement_id);
	$late_fee_rate = $late_rates['late_fee_rate'];
	$daily_late_interest_rate = $late_rates['daily_late_interest_rate'];
	$daily_interest_rate = $late_rates['daily_interest_rate'];
	$logs .= "Daily Late Interest Rate: $daily_late_interest_rate, Daily Interest Rate: $daily_interest_rate. <span style='opacity: 0.4;'>Repayments without P or I are not shown below.</span><br /><br />";
	if(get_option("enable_interest_growth") && $regs != "oct2015")
	{
		$interest_growth = get_interest_growth($disbursement_id, $date, '0000-00-00');
		$logs .= $interest_growth['logs'];
		$interest_growth = $interest_growth['interest_growth'];
	}
	
	#Repayments done
	//$total_paid = 0;
	//pkd
	$sql = "SELECT * FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' AND date < '$closing_date' AND cheque_dishonour != '1' AND amount != acceptance_fee AND deleted = 0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) ORDER BY date ASC";
	//die($sql);
	$query = $db->query($sql) or die($sql);
	$repayments = array();
	if(mysqli_num_rows($query))
	{
		while($r3 = mysqli_fetch_assoc($query))
		{
			if($r3['amount'] > 0)
			{
				$repayments[] = array('date' => $r3['date'], 'principal' => $r3['principal'], 'interest' => $r3['interest'], 'late_fee' => $r3['late_fee'], 'amount' => $r3['principal']+$r3['interest']);
				$principal_paid += $r3['principal'];
				$interest_paid += $r3['interest'];
				$contract_variation_fee_paid += $r3['contract_variation_fee'];
				if($r3['compound_interest'] > 0 AND $r3['compound_interest'] <= $r3['interest'])
				{
					$compound_interest_paid += $r3['compound_interest'];
					$interest_paid -= $r3['compound_interest'];
				}
			}
		}
	}
	
	if($mode == "old")
	{
		#Payment Schedule
		$sql = "SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND (skip = '0') AND deleted = 0 AND date < '$closing_date' ORDER BY date ASC";
	}
	else
	{
		//in case of a LF based verbal consolidation use the original PS of the loan
		if($db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0 AND late_fee > 0") > 0)
		{
			$installment_count = $db->get_first("SELECT installment_count FROM disbursements WHERE id = '$disbursement_id'");
			$ignore_inactive_ps = " AND 1 ";
		}
		//else use the active PS (- this basically means the original contract PS - this is wrongly commented i think 3/11/2015)
		//get the installment count by checking the number of active installments and the select the TOP # of installments based on that to get the original contract PS.
		else
		{
			$installment_count = $db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");
			$ignore_inactive_ps = " AND skip != '2' ";
		}

		#Payment Schedule
		$sql = "SELECT * FROM (SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 ORDER BY date, id ASC LIMIT $installment_count) as limited_ps WHERE date <= '$closing_date' ORDER BY date ASC";
	}
	$query = $db->query($sql) or die($sql);
	$due = array();
	if(mysqli_num_rows($query))
	{
		while($r = mysqli_fetch_assoc($query))
		{
			if($r['skip'] == "1" && $mode == "old")
			{
				$r['principal'] = $r['interest'] = 0;
			}
			else
			{
				$principal_due += $r['principal'];
				$interest_due += $r['interest'];
				$contract_variation_fee_due += $r['contract_variation_fee'];
				$late_fee_due += $r['late_fee'];
				$late_interest_due += $r['late_interest'];
			}
			$due[] = array(
				'date' => $r['date'], 
				'principal' => $r['principal'], 
				'interest' => $r['interest'],
				'late_fee' => $r['late_fee'], 
				'late_interest' => $r['late_interest'],  
				'status' => $r['skip'], 
				'amount' => $r['principal']+$r['interest'], 
			);
		}
	}
	
	#New logic for calculating LATE FEE and LATE INTEREST
	$late_interest = 0;
	$late_fee = 0;
	$late_fee_charged = $db->get_first("SELECT SUM(late_fee) FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' AND date < '$closing_date' AND cheque_dishonour = '0' AND deleted = 0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");
	$late_interest_charged = $db->get_first("SELECT SUM(late_interest) FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' AND date < '$closing_date' AND cheque_dishonour = '0' AND deleted = 0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");
	
	$excess_principal_payment = 0; $excess_interest_payment = 0; $compound_interest = 0;
	//first the installments are looped. Under each installments the repayments are looped
	foreach($due as $k => $installment)
	{
		//added 28092015 for oct2015 regs
		if($charge_late_interest_on_interest || $regs == "oct2015")
			$interestable = $installment['principal']+$installment['interest'];
		else
			$interestable = $installment['principal'];
				
		$logs .=  "<br />{$installment['date']}: Due {$installment['principal']}+{$installment['interest']}. ";// INSTALLMENT $k.";
		//delete $logs .= "New Installment<br />";
		$late_fee_raised = false; 
		$installment_late_fee = 0; //the late fee for an installment
		if($installment['status'] == "1" && $mode == "old") //installment was skipped
		{
			$late_fee_raised = true;
			$installment_late_fee = $late_fee_rate;
			$late_fee += $installment_late_fee;
			$logs .= "Installment due on {$installment['date']} skipped.<br />Late fee: $installment_late_fee<br />";
		}
		if($installment['late_fee'] > 0)
		{
			 $late_fee += $installment['late_fee'];
			 $logs .= "{$installment['date']} Installment has a late fee of {$installment['late_fee']}<br />";
		}
		if(count($repayments))
		{
			//$logs .=  count($repayments)." REPAYMENTS FOUND<br />";
			unset($old_rv_date);
			foreach($repayments as $rkey=>$rv)
			{
				//added 28092015 for oct2015 regs
				if($charge_late_interest_on_interest || $regs == "oct2015")
					$interestable = $installment['principal']+$installment['interest'];
				else
					$interestable = $installment['principal'];

				if($rv['principal'] > 0 || $rv['interest'] > 0)
					$logs .=  "<br />{$rv['date']}: Repayment P: {$rv['principal']}, I: {$rv['interest']}, LF: {$rv['late_fee']}. ";// REPAYMENT $rkey. ";
				if(!$freeze_date) $freeze_date = $installment['date'];
				//delete $logs .= "Date frozen on $freeze_date<br />";
				if($rv['amount'] > 0)
				{
					//IF THE P AND I WAS MORE/EQUAL TO THE INSTALLMENT
					//1. calculate lf/li if it was paid late
					//2. deduct PSp from Rp
					//3. deduct PSi from Ri
					//4. deduct PSa from Ra
					//5. if Ra is 0 unset the R
					//6. No clue whats happening with $installment.
					if(($rv['principal'] >= $installment['principal'] && $rv['interest'] >= $installment['interest']) && $installment['amount'] > 0)
					{
						$datediff = diff_date($freeze_date, $rv['date']);
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$lf_matrix = update_lf_matrix($rv['date'], $freeze_date, $late_fee_rate, $lf_matrix);

							if($regs == "oct2015")
							{
								/*
								$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
								*/
								$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
								$logs .=  "<span style='color: #00a;'>CI: ".($installment['principal'])." for $datediff days: $compound_interest. </span>";
							}
							$tlogs = "";
							$temp_cli = 0;
							for($ddi = 1; $ddi <= $datediff; $ddi++)
							{
								/*
								$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
								*/
								$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

								$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
								//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
							}
							$cli += $temp_cli;
							//removed from ARF logs on nathan's request on 25042016. Only LI appears now since that's what's allowed.
							// if($regs == "oct2015")
							// $logs .= "<span style='color: #a00;'>CLI: $temp_cli for $datediff days. </span>";//($tlogs)<br />";
							
							


							$late_interest += round($daily_late_interest_rate/100*($interestable)*$datediff, 2);
							// if($regs != "oct2015")
							$logs .= "<span style='color: #f60;'>LI: \$$interestable paid $datediff days late: <strong>".round($daily_late_interest_rate/100*$interestable*$datediff, 2)."</strong>. </span>";
						}
						if($rv['amount'] > $installment['amount'])
						{
							//$repayments[$rkey+1]['principal'] += $installment['principal'] - $rv['principal'];
						}
						//Deducting paid principal from repayments principal so that it does not come in the calculation in the next iteration
						//delete $logs .= print_r($rv, true)."<br />reducing rv amount from ".$repayments[$rkey]['amount']."<br />";
						if($rv['principal'] > 0) $repayments[$rkey]['principal'] -= $installment['principal'];
						$repayments[$rkey]['interest'] -= $installment['interest'];
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
						//delete $logs .= print_r($repayments[$rkey], true)."<br />reducing rv amount to ".$repayments[$rkey]['amount']."<br />";
						if($repayments[$rkey]['amount'] == 0) unset($repayments[$rkey]);
						
						//TODO - Shouldn't this be deducted from multi-installments if repayment principal is more than isntallment ?
						$installment['amount'] -= $rv['amount'];
						//Not sure what the line above is for when in the if clause the P and I of the R are more than the PS
						$installment['amount'] = 0;
						//delete $logs .= "{$rv['date']}:  Installment Principal => {$installment['principal']} - {$rv['principal']} = ".($installment['principal'] - $rv['principal'])."<br />";
						$installment['principal'] = round($installment['principal'] - $rv['principal'], 2);
						$installment['interest'] = round($installment['interest'] - $rv['interest'], 2);
						//Not sure what the 2 lines above are for when in the if clause the P and I of the R are more than the PS
						$installment['principal'] = 0; $installment['interest'] = 0;

						if($charge_late_interest_on_interest || $regs == "oct2015")
							$interestable = $installment['principal']+$installment['interest'];
						else
							$interestable = $installment['principal'];
						
						//delete $logs .= "Unsetting freeze date<br />";
						unset($freeze_date);
						break;
					}
					//IF THE P or I WAS LESS THAN THE INSTALLMENT
					//1. calculate lf/li if it was paid late
					//2. unset the R because its less than the PS
					else if($rv['principal'] < $installment['principal'] || $rv['interest'] < $installment['interest'])
					{
						$datediff = diff_date($freeze_date, $rv['date']);
						//$logs .= "$freeze_date, {$rv['date']}<br />";
						$late_interest_days = min(diff_date($freeze_date, $rv['date']), diff_date($old_rv_date, $rv['date']));
						//$logs .= "LID: min(diff_date($freeze_date, {$rv['date']}), diff_date($old_rv_date, {$rv['date']})) = $late_interest_days<br />";
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$lf_matrix = update_lf_matrix($rv['date'], $freeze_date, $late_fee_rate, $lf_matrix);

							if($regs == "oct2015")
							{
								/*
								$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
								*/
								$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
								//$logs .=  "2. compound interest ({$installment['principal']}+{$installment['interest']}) * pow(1 + {$daily_interest_rate}/100, ".($datediff).") ---------- $compound_interest<br />";
								$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'])." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
							}

							$tlogs = "";
							$temp_cli = 0;
							for($ddi = 1; $ddi <= $datediff; $ddi++)
							{
								/*
								$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
								*/
								$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

								$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
								//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
							}
							$cli += $temp_cli;
							// if($regs == "oct2015")
							// $logs .= "<span style='color: #a00;'>CLI for $datediff days: $temp_cli. </span>";//($tlogs)<br />";

							$late_interest += round($daily_late_interest_rate/100*($interestable)*$late_interest_days, 2);
							// if($regs != "oct2015")
							$logs .= "<span style='color: #f60;'>LI: $interestable for $datediff days: $daily_late_interest_rate/100*$interestable*".$late_interest_days." = ".round($daily_late_interest_rate/100*$interestable*$late_interest_days, 2).". </span>";
					
						}
						$repayments[$rkey]['principal'] = round($repayments[$rkey]['principal'] - min($repayments[$rkey]['principal'], $installment['principal']), 2);
						$repayments[$rkey]['interest'] = round($repayments[$rkey]['interest'] - min($repayments[$rkey]['interest'], $installment['interest']), 2);
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
						if($repayments[$rkey]['amount'] == 0) unset($repayments[$rkey]);
						
						//$logs .= "reducing ".$installment['amount']." -= ".$rv['amount']."<br />";
						// $installment['principal'] = round($installment['principal'] - $rv['principal'], 2);
						// $installment['interest'] = round($installment['interest'] - $rv['interest'], 2);
						$installment['principal'] = round($installment['principal'] - min($rv['principal'], $installment['principal']), 2);
						$installment['interest'] = round($installment['interest'] - min($rv['interest'], $installment['interest']), 2);
						$installment['amount'] = $installment['principal'] + $installment['interest'];

						if($charge_late_interest_on_interest || $regs == "oct2015")
							$interestable = $installment['principal']+$installment['interest'];
						else
							$interestable = $installment['principal'];
						
						//delete $logs .= "Date frozen on {$rv['date']}<br />";
						if($installment['date'] < $rv['date']) $freeze_date = $rv['date'];
					}
					/*
					//IF ONE OF P or I IS LESS THAN THE INSTALLMENT
					//what if one of the P or I is paid more than the due?
					else if($rv['principal'] >= $installment['principal'] || $rv['interest'] >= $installment['interest'])
					{
						//what to do?
						$datediff = diff_date($freeze_date, $rv['date']);
						//$logs .= "$freeze_date, {$rv['date']}<br />";
						$late_interest_days = min(diff_date($freeze_date, $rv['date']), diff_date($old_rv_date, $rv['date']));
						//$logs .= "LID: min(diff_date($freeze_date, {$rv['date']}), diff_date($old_rv_date, {$rv['date']})) = $late_interest_days<br />";
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$late_interest += round($daily_late_interest_rate/100*$installment['principal']*$late_interest_days, 2);
							$logs .= "{$rv['date']}: - Late payment of a {$installment['principal']}+{$installment['interest']} due on {$installment['date']} not fully paid(\${$installment['amount']} still remaining) on {$rv['date']}:  $daily_late_interest_rate/100*{$installment['principal']}*".$late_interest_days." = ".round($daily_late_interest_rate/100*$installment['principal']*$late_interest_days, 2)."<br />";
					
						}

						$installment['principal'] = round($installment['principal'] - min($rv['principal'], $installment['principal']), 2);
						$installment['interest'] = round($installment['interest'] - min($rv['interest'], $installment['interest']), 2);
						$installment['amount'] = $installment['principal'] + $installment['interest'];

						$repayments[$rkey]['principal'] -= $installment['principal'];
						$repayments[$rkey]['interest'] -= $installment['interest'];
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
					}*/
					if($rv['principal'] > 0) $old_rv_date = $rv['date'];
				}
				//This block of code seems to be useless.
				//Deprecated on 28/12/2012
				else if(false)
				{
					$datediff = diff_date($installment['date'], $closing_date);
					//If it was paid late
					if($datediff > 0)
					{
						$installment_late_fee = $late_fee_rate;
					}
				}
			}
			//end of looping repayments

			//If the last installment due was paid partly, calculate late interest till closing date for the unpaid part
			if($installment['amount'] > 0)
			{
				$datediff = diff_date($freeze_date, $closing_date);
				$late_interest_days = min(diff_date($freeze_date, $closing_date), diff_date($old_rv_date, $closing_date));
				//delete $logs .= "Old rv date: $old_rv_date<br />";
				
				//If it was not paid till closing date
				//LF/LI should not add up if the last installment falls on the closing date itself.
				if($datediff > 0)
				{
					$installment_late_fee = $late_fee_rate;
					$lf_matrix = update_lf_matrix($closing_date, $freeze_date, $late_fee_rate, $lf_matrix);

					if($regs == "oct2015")
					{
						/*
						$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
						*/
						$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
						//$logs .=  "3. compound interest ({$installment['principal']}+{$installment['interest']}) * pow(1 + {$daily_interest_rate}/100, ".($datediff).") ---------- $compound_interest<br />";
						$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'])." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
					}

					$tlogs = "";
					$temp_cli = 0;
					for($ddi = 1; $ddi <= $datediff; $ddi++)
					{
						/*
						$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
						*/

						$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

						$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
						//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
					}
					$cli += $temp_cli;
					//$logs .= "<br />$closing_date: CLOSING DATE: ";
					
					// if($regs == "oct2015")
					// 	$logs .= "<span style='color: #a00;'>CLI for $datediff days: $temp_cli </span>";//($tlogs)<br />";

					$late_interest += round($daily_late_interest_rate/100*($interestable)*$late_interest_days, 2);
					// if($regs != "oct2015")
						$logs .= "<span style='color: #f60;'>LI: $interestable for $late_interest_days days: $".round($daily_late_interest_rate/100*$interestable*$late_interest_days, 2).". </span>";
				}
			}
			
			//Final calculation of late fee using installment_late_fee and installment_late_fee_charged
			if($installment_late_fee > 0 && !$late_fee_raised)
			{
				$late_fee += $installment_late_fee;
				$logs .= "<span style='color: #0a0'>LF: $installment_late_fee. </span>";
			}
		}
		else
		{
			//$logs .=  "REPAYMENTS ENDED. closing date is $closing_date<br />";
			$datediff = diff_date($installment['date'], $closing_date);
			//If it was paid late
			if($datediff > 0)
			{
				if(!$late_fee_raised)
				{
					$late_fee += $late_fee_rate;
					$logs .= "<span style='color: #0a0'>LF: $late_fee_rate. </span>";
				}
				$lf_matrix = update_lf_matrix($closing_date, $installment['date'], $late_fee_rate, $lf_matrix);

				if($regs == "oct2015")
				{
					/*
					$compound_interest += (($installment['principal']) * pow((1+$daily_interest_rate/100), $datediff)) - ($installment['principal']);
					*/
					$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
					//$logs .=  "4. compound interest ".($installment['principal']+$installment['interest'])." - ({$installment['principal']}+{$installment['interest']}) * pow(".(1+$daily_interest_rate/100).", ".($datediff).") ---------- $compound_interest<br />";
					$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'] )." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
				}
				$tlogs = "";
				$temp_cli = 0;
				for($ddi = 1; $ddi <= $datediff; $ddi++)
				{
					/*
					$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
					*/

					$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

					$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
					//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
				}
				$cli += $temp_cli;
				// if($regs == "oct2015")
				// $logs .= "<span style='color: #a00;'>CLI: $temp_cli for $datediff days. </span>";//($tlogs)<br />";


				$late_interest += round($daily_late_interest_rate/100*($interestable)*$datediff, 2);
				// if($regs != "oct2015")
				$logs .= "<span style='color: #f60;'>LI: \$$interestable for $datediff days till $closing_date: <strong>".round($daily_late_interest_rate/100*($interestable)*$datediff, 2)."</strong>. </span>";
			}
		}
		unset($freeze_date);
		//$logs .= "<hr />";
	}
	
	/****
	Principal and Interest calculation
	****/
	$closing_principal = $principal_due - $principal_paid;
	$closing_interest = $interest_due - $interest_paid + $interest_growth;
	if($regs == "oct2015")
	{
		$closing_interest += $compound_interest - $compound_interest_paid;
		//commented on 08022016 because of regulatory changes due to which LI is applicable on P+I instead of P+I+CI
		//$late_interest = $cli;
	}
		
	$closing_contract_variation_fee = max($contract_variation_fee_due - $contract_variation_fee_paid, 0);

	$dis_late_fee=$db->get_first("SELECT late_fee FROM disbursements WHERE id = '$disbursement_id'");
	$frequency=$db->get_first("SELECT time_frequencies.name FROM disbursements join time_frequencies on disbursements.payment_frequency_id=time_frequencies.id WHERE disbursements.id = '$disbursement_id'");

	if($frequency=='monthly'){
		$lf_matrix2=array();
		foreach($lf_matrix as $k=>$lfm){
			$lf_matrix2[date('Y-m-01',strtotime($k))]=$lfm;
		}
		$lf_matrix=$lf_matrix2;
	}

	foreach($lf_matrix as $lfm)
	{
		$static_late_fee += min($lfm, $dis_late_fee);
	}
	if($regs == "oct2015" && $borrower_type_id != 2)
		$late_fee = $static_late_fee;
	
	$logs .= "<br /><br />";

	if($closing_principal)
		$logs .= "P: $principal_due - (already paid = $principal_paid) = $closing_principal<br />";
	if($closing_interest)
		$logs .= "I: $interest_due(Due) - $interest_paid(Paid) + CI($compound_interest) + (Interest growth = $interest_growth) - (CI paid = $compound_interest_paid) = $closing_interest<br />";
	if($compound_interest - $compound_interest_paid > 0)
		$logs .= "CI: $compound_interest (already paid = $compound_interest_paid) = ".($compound_interest - $compound_interest_paid)."<br />";
	if($late_fee - $late_fee_charged != 0)
		$logs .= "LF: $late_fee - (already paid = $late_fee_charged) = ".($late_fee - $late_fee_charged)."<br />";
	if($late_interest - $late_interest_charged != 0)
		$logs .= "LI: $late_interest - (already paid = $late_interest_charged) = ".($late_interest - $late_interest_charged)."<br />";
	if($closing_contract_variation_fee > 0)
		$logs .= "CVF: $contract_variation_fee_due - (already paid = $contract_variation_fee_paid) = $closing_contract_variation_fee<br />";

	//$logs .= "<style>body {font-size: 14px; line-height: 1.5; font-family: arial;}</style>";
	
	//$late_fee -= $late_fee_charged;
	$late_fee = round($late_fee, 2) - round($late_fee_charged, 2); //rounding logic added on 18122015
	//$late_interest -= $late_interest_charged;
	$late_interest = round($late_interest, 2) - round($late_interest_charged, 2); //rounding logic added on 18122015
	
	$closing_total = $closing_principal + $closing_interest + $late_fee + $late_interest + $closing_contract_variation_fee;
	
	$return = array(
		'interest_due' => round($interest_due, 2), 
		'principal' => round($closing_principal, 2), 
		'full_os_principal' => round($full_os_principal, 2), 
		'interest' => round($closing_interest, 2), 
		'compound_interest' => round($compound_interest - $compound_interest_paid, 2), 
		'compound_interest_total' => round($compound_interest, 2), 
		'interest_growth' => round($interest_growth, 2), 
		'late_fee' => round($late_fee, 2), 
		'late_interest' => round($late_interest, 2), 
		'late_interest_total' => round($late_interest+$late_interest_charged, 2), 
		'contract_variation_fee' => round($closing_contract_variation_fee, 2), 
		'closing_total' => $closing_total, 
		'logs' => $logs, 
		'loan_closed'=>is_closed($disbursement_id, $date, $show_bad_debit_till_date)
	);

	//$logs .= "<br /><br /><br /><br />final return: ".print_r($return, true);
	
	return $return;
}

function calculate_due($disbursement_id, $date, $mode = '', $show_bad_debit_till_date=0) //till $date
{
	global $late_fee_raised_date;
	$late_fee_raised_date='';
	$db = load_class('database');

	$disbursement_date = $db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
	if(strtotime($disbursement_date) >= strtotime("2015-10-01"))
		$regs = "oct2015";

	$borrower_type_id = $db->get_first("SELECT borrower_type_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id'");

	if($borrower_type_id == 2)
		$logs .= "Customer is Corporate.<br /><br />";

	if($regs != "oct2015")
		$charge_late_interest_on_interest = get_option('charge_late_interest_on_interest');

	if($charge_late_interest_on_interest)
		$logs .= "LI on interest is enabled<br /><br />";
	
	//Check if loan is closed
	if(is_closed($disbursement_id, $date, $show_bad_debit_till_date))
	{
		return array('principal' => 0, 'full_os_principal' => 0, 'interest' => 0, 'interest_growth' => 0, 'late_fee' => 0, 'late_interest' => 0, 'closing_total' => 0, 'logs' => "Loan is closed");
	}

	//Full os principal 
	$full_os_principal = $db->get_first("SELECT d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND deleted = 0) FROM disbursements d WHERE id = '$disbursement_id'");

	$closing_date = $db->mres($date);
	//$logs .= "Calculating Dues for $disbursement_id as on $date<br /><br />";
	
	
	#---------------------------------------------------------
	#Late interest and Late fee calculation - added at the end
	#---------------------------------------------------------
	#Late interest and Late fee if there are unpaid payment schedules
	#Get all repayments and Payment schedules. Cancell off the fully paid ones. Remaining payment schedule will be used to calculate late fee and late interest.
	
	$late_rates = get_fee_details($disbursement_id);
	$late_fee_rate = $late_rates['late_fee_rate'];
	$daily_late_interest_rate = $late_rates['daily_late_interest_rate'];
	$daily_interest_rate = $late_rates['daily_interest_rate'];
	$logs .= "Daily Late Interest Rate: $daily_late_interest_rate, Daily Interest Rate: $daily_interest_rate. <span style='opacity: 0.4;'>Repayments without P or I are not shown below.</span><br /><br />";
	if(get_option("enable_interest_growth") && $regs != "oct2015")
	{
		$interest_growth = get_interest_growth($disbursement_id, $date, '0000-00-00');
		$logs .= $interest_growth['logs'];
		$interest_growth = $interest_growth['interest_growth'];
	}
	
	#Repayments done
	//$total_paid = 0;
	$sql = "SELECT * FROM repayments WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND cheque_dishonour != '1' AND amount != acceptance_fee AND deleted = 0 ORDER BY date ASC";
	//die($sql);
	$query = $db->query($sql) or die($sql);
	$repayments = array();
	if(mysqli_num_rows($query))
	{
		while($r3 = mysqli_fetch_assoc($query))
		{
			if($r3['amount'] > 0)
			{
				$repayments[] = array('date' => $r3['date'], 'principal' => $r3['principal'], 'interest' => $r3['interest'], 'late_fee' => $r3['late_fee'], 'amount' => $r3['principal']+$r3['interest']);
				$principal_paid += $r3['principal'];
				$interest_paid += $r3['interest'];
				$contract_variation_fee_paid += $r3['contract_variation_fee'];
				if($r3['compound_interest'] > 0 AND $r3['compound_interest'] <= $r3['interest'])
				{
					$compound_interest_paid += $r3['compound_interest'];
					$interest_paid -= $r3['compound_interest'];
				}
			}
		}
	}
	
	if($mode == "old")
	{
		#Payment Schedule
		$sql = "SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND (skip = '0') AND deleted = 0 AND date <= '$closing_date' ORDER BY date ASC";
	}
	else
	{
		//in case of a LF based verbal consolidation use the original PS of the loan
		if($db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0 AND late_fee > 0") > 0)
		{
			if($db->get_first("SELECT count(*) FROM consolidations WHERE disbursement_id = '$disbursement_id'")){
				$installment_count = $db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");
				$ignore_inactive_ps = " AND skip != '2' ";
			
			}else{
				$installment_count = $db->get_first("SELECT installment_count FROM disbursements WHERE id = '$disbursement_id'");
				$ignore_inactive_ps = " AND 1 ";
			}
			
		}
		//else use the active PS (- this basically means the original contract PS - this is wrongly commented i think 3/11/2015)
		//get the installment count by checking the number of active installments and the select the TOP # of installments based on that to get the original contract PS.
		else
		{
			$installment_count = $db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");
			$ignore_inactive_ps = " AND skip != '2' ";
		}

		#Payment Schedule
		$sql = "SELECT * FROM (SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 ORDER BY date, id ASC LIMIT $installment_count) as limited_ps WHERE date <= '$closing_date' ORDER BY date ASC";
	}
	$query = $db->query($sql) or die($sql);
	$due = array();
	if(mysqli_num_rows($query))
	{
		while($r = mysqli_fetch_assoc($query))
		{
			if($r['skip'] == "1" && $mode == "old")
			{
				$r['principal'] = $r['interest'] = 0;
			}
			else
			{
				$principal_due += $r['principal'];
				$interest_due += $r['interest'];
				$contract_variation_fee_due += $r['contract_variation_fee'];
				$late_fee_due += $r['late_fee'];
				$late_interest_due += $r['late_interest'];
			}
			$due[] = array(
				'date' => $r['date'], 
				'principal' => $r['principal'], 
				'interest' => $r['interest'],
				'late_fee' => $r['late_fee'], 
				'late_interest' => $r['late_interest'],  
				'status' => $r['skip'], 
				'amount' => $r['principal']+$r['interest'], 
			);
		}
	}
	
	#New logic for calculating LATE FEE and LATE INTEREST
	$late_interest = 0;
	$late_fee = 0;
	$late_fee_charged = $db->get_first("SELECT SUM(late_fee) FROM repayments WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND cheque_dishonour = '0' AND deleted = 0");
	$late_interest_charged = $db->get_first("SELECT SUM(late_interest) FROM repayments WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND cheque_dishonour = '0' AND deleted = 0");
	
	$excess_principal_payment = 0; $excess_interest_payment = 0; $compound_interest = 0;
	//first the installments are looped. Under each installments the repayments are looped
	foreach($due as $k => $installment)
	{
		//added 28092015 for oct2015 regs
		if($charge_late_interest_on_interest || $regs == "oct2015")
			$interestable = $installment['principal']+$installment['interest'];
		else
			$interestable = $installment['principal'];
				
		$logs .=  "<br />{$installment['date']}: Due {$installment['principal']}+{$installment['interest']}. ";// INSTALLMENT $k.";
		//delete $logs .= "New Installment<br />";
		$late_fee_raised = false; 
		$installment_late_fee = 0; //the late fee for an installment
		if($installment['status'] == "1" && $mode == "old") //installment was skipped
		{
			$late_fee_raised = true;
			$installment_late_fee = $late_fee_rate;
			$late_fee += $installment_late_fee;
			$logs .= "Installment due on {$installment['date']} skipped.<br />Late fee: $installment_late_fee<br />";
		}
		if($installment['late_fee'] > 0)
		{
			 $late_fee += $installment['late_fee'];
			 $logs .= "{$installment['date']} Installment has a late fee of {$installment['late_fee']}<br />";
		}
		if($installment['late_interest'] > 0)
		{
			 $late_interest += $installment['late_interest'];
			 $logs .= "{$installment['date']} Installment has a late interest of {$installment['late_interest']}<br />";
		}
		
		if(count($repayments))
		{
			//$logs .=  count($repayments)." REPAYMENTS FOUND<br />";
			unset($old_rv_date);
			foreach($repayments as $rkey=>$rv)
			{
				//added 28092015 for oct2015 regs
				if($charge_late_interest_on_interest || $regs == "oct2015")
					$interestable = $installment['principal']+$installment['interest'];
				else
					$interestable = $installment['principal'];

				if($rv['principal'] > 0 || $rv['interest'] > 0)
					$logs .=  "<br />{$rv['date']}: Repayment P: {$rv['principal']}, I: {$rv['interest']}, LF: {$rv['late_fee']}. ";// REPAYMENT $rkey. ";
				if(!$freeze_date) $freeze_date = $installment['date'];
				//delete $logs .= "Date frozen on $freeze_date<br />";
				if($rv['amount'] > 0)
				{
					//IF THE P AND I WAS MORE/EQUAL TO THE INSTALLMENT
					//1. calculate lf/li if it was paid late
					//2. deduct PSp from Rp
					//3. deduct PSi from Ri
					//4. deduct PSa from Ra
					//5. if Ra is 0 unset the R
					//6. No clue whats happening with $installment.
					if(($rv['principal'] >= $installment['principal'] && $rv['interest'] >= $installment['interest']) && $installment['amount'] > 0)
					{
						$datediff = diff_date($freeze_date, $rv['date']);
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$lf_matrix = update_lf_matrix($rv['date'], $freeze_date, $late_fee_rate, $lf_matrix);

							if($regs == "oct2015")
							{
								//$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
								//$logs .=  "<span style='color: #00a;'>CI: ".($installment['principal'])." for $datediff days: $compound_interest. </span>";
							}
							$tlogs = "";
							$temp_cli = 0;
							for($ddi = 1; $ddi <= $datediff; $ddi++)
							{
								//$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);
								//$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
								//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
							}
							$cli += $temp_cli;
							//removed from ARF logs on nathan's request on 25042016. Only LI appears now since that's what's allowed.
							// if($regs == "oct2015")
							// $logs .= "<span style='color: #a00;'>CLI: $temp_cli for $datediff days. </span>";//($tlogs)<br />";
							
							


							$late_interest += round($daily_late_interest_rate/100*($interestable)*$datediff, 2);
							// if($regs != "oct2015")
							$logs .= "<span style='color: #f60;'>LI: \$$interestable paid $datediff days late: <strong>".round($daily_late_interest_rate/100*$interestable*$datediff, 2)."</strong>. </span>";
						}
						if($rv['amount'] > $installment['amount'])
						{
							//$repayments[$rkey+1]['principal'] += $installment['principal'] - $rv['principal'];
						}
						//Deducting paid principal from repayments principal so that it does not come in the calculation in the next iteration
						//delete $logs .= print_r($rv, true)."<br />reducing rv amount from ".$repayments[$rkey]['amount']."<br />";
						if($rv['principal'] > 0) $repayments[$rkey]['principal'] -= $installment['principal'];
						$repayments[$rkey]['interest'] -= $installment['interest'];
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
						//delete $logs .= print_r($repayments[$rkey], true)."<br />reducing rv amount to ".$repayments[$rkey]['amount']."<br />";
						if($repayments[$rkey]['amount'] == 0) unset($repayments[$rkey]);
						
						//TODO - Shouldn't this be deducted from multi-installments if repayment principal is more than isntallment ?
						$installment['amount'] -= $rv['amount'];
						//Not sure what the line above is for when in the if clause the P and I of the R are more than the PS
						$installment['amount'] = 0;
						//delete $logs .= "{$rv['date']}:  Installment Principal => {$installment['principal']} - {$rv['principal']} = ".($installment['principal'] - $rv['principal'])."<br />";
						$installment['principal'] = round($installment['principal'] - $rv['principal'], 2);
						$installment['interest'] = round($installment['interest'] - $rv['interest'], 2);
						//Not sure what the 2 lines above are for when in the if clause the P and I of the R are more than the PS
						$installment['principal'] = 0; $installment['interest'] = 0;

						if($charge_late_interest_on_interest || $regs == "oct2015")
							$interestable = $installment['principal']+$installment['interest'];
						else
							$interestable = $installment['principal'];
						
						//delete $logs .= "Unsetting freeze date<br />";
						unset($freeze_date);
						break;
					}
					//IF THE P or I WAS LESS THAN THE INSTALLMENT
					//1. calculate lf/li if it was paid late
					//2. unset the R because its less than the PS
					else if($rv['principal'] < $installment['principal'] || $rv['interest'] < $installment['interest'])
					{
						$datediff = diff_date($freeze_date, $rv['date']);
						//$logs .= "$freeze_date, {$rv['date']}<br />";
						$late_interest_days = min(diff_date($freeze_date, $rv['date']), diff_date($old_rv_date, $rv['date']));
						//$logs .= "LID: min(diff_date($freeze_date, {$rv['date']}), diff_date($old_rv_date, {$rv['date']})) = $late_interest_days<br />";
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$lf_matrix = update_lf_matrix($rv['date'], $freeze_date, $late_fee_rate, $lf_matrix);

							if($regs == "oct2015")
							{

								//$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
								//$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'])." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
							}

							$tlogs = "";
							$temp_cli = 0;
							for($ddi = 1; $ddi <= $datediff; $ddi++)
							{
								/*
								$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
								*/
								$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

								$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
								//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
							}
							$cli += $temp_cli;
							// if($regs == "oct2015")
							// $logs .= "<span style='color: #a00;'>CLI for $datediff days: $temp_cli. </span>";//($tlogs)<br />";

							$late_interest += round($daily_late_interest_rate/100*($interestable)*$late_interest_days, 2);
							// if($regs != "oct2015")
							$logs .= "<span style='color: #f60;'>LI: $interestable for $datediff days: $daily_late_interest_rate/100*$interestable*".$late_interest_days." = ".round($daily_late_interest_rate/100*$interestable*$late_interest_days, 2).". </span>";
					
						}
						$repayments[$rkey]['principal'] = round($repayments[$rkey]['principal'] - min($repayments[$rkey]['principal'], $installment['principal']), 2);
						$repayments[$rkey]['interest'] = round($repayments[$rkey]['interest'] - min($repayments[$rkey]['interest'], $installment['interest']), 2);
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
						if($repayments[$rkey]['amount'] == 0) unset($repayments[$rkey]);
						
						//$logs .= "reducing ".$installment['amount']." -= ".$rv['amount']."<br />";
						// $installment['principal'] = round($installment['principal'] - $rv['principal'], 2);
						// $installment['interest'] = round($installment['interest'] - $rv['interest'], 2);
						$installment['principal'] = round($installment['principal'] - min($rv['principal'], $installment['principal']), 2);
						$installment['interest'] = round($installment['interest'] - min($rv['interest'], $installment['interest']), 2);
						$installment['amount'] = $installment['principal'] + $installment['interest'];

						if($charge_late_interest_on_interest || $regs == "oct2015")
							$interestable = $installment['principal']+$installment['interest'];
						else
							$interestable = $installment['principal'];
						
						//delete $logs .= "Date frozen on {$rv['date']}<br />";
						if($installment['date'] < $rv['date']) $freeze_date = $rv['date'];
					}
					/*
					//IF ONE OF P or I IS LESS THAN THE INSTALLMENT
					//what if one of the P or I is paid more than the due?
					else if($rv['principal'] >= $installment['principal'] || $rv['interest'] >= $installment['interest'])
					{
						//what to do?
						$datediff = diff_date($freeze_date, $rv['date']);
						//$logs .= "$freeze_date, {$rv['date']}<br />";
						$late_interest_days = min(diff_date($freeze_date, $rv['date']), diff_date($old_rv_date, $rv['date']));
						//$logs .= "LID: min(diff_date($freeze_date, {$rv['date']}), diff_date($old_rv_date, {$rv['date']})) = $late_interest_days<br />";
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$late_interest += round($daily_late_interest_rate/100*$installment['principal']*$late_interest_days, 2);
							$logs .= "{$rv['date']}: - Late payment of a {$installment['principal']}+{$installment['interest']} due on {$installment['date']} not fully paid(\${$installment['amount']} still remaining) on {$rv['date']}:  $daily_late_interest_rate/100*{$installment['principal']}*".$late_interest_days." = ".round($daily_late_interest_rate/100*$installment['principal']*$late_interest_days, 2)."<br />";
					
						}

						$installment['principal'] = round($installment['principal'] - min($rv['principal'], $installment['principal']), 2);
						$installment['interest'] = round($installment['interest'] - min($rv['interest'], $installment['interest']), 2);
						$installment['amount'] = $installment['principal'] + $installment['interest'];

						$repayments[$rkey]['principal'] -= $installment['principal'];
						$repayments[$rkey]['interest'] -= $installment['interest'];
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
					}*/
					if($rv['principal'] > 0) $old_rv_date = $rv['date'];
				}
				//This block of code seems to be useless.
				//Deprecated on 28/12/2012
				else if(false)
				{
					$datediff = diff_date($installment['date'], $closing_date);
					//If it was paid late
					if($datediff > 0)
					{
						$installment_late_fee = $late_fee_rate;
					}
				}
			}
			//end of looping repayments

			//If the last installment due was paid partly, calculate late interest till closing date for the unpaid part
			if($installment['amount'] > 0)
			{
				$datediff = diff_date($freeze_date, $closing_date);
				$late_interest_days = min(diff_date($freeze_date, $closing_date), diff_date($old_rv_date, $closing_date));
				//delete $logs .= "Old rv date: $old_rv_date<br />";
				
				//If it was not paid till closing date
				//LF/LI should not add up if the last installment falls on the closing date itself.
				if($datediff > 0)
				{
					$installment_late_fee = $late_fee_rate;
					$lf_matrix = update_lf_matrix($closing_date, $freeze_date, $late_fee_rate, $lf_matrix);

					if($regs == "oct2015")
					{

						//$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
						//$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'])." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
					}

					$tlogs = "";
					$temp_cli = 0;
					for($ddi = 1; $ddi <= $datediff; $ddi++)
					{
						/*
						$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
						*/
						$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

						$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
						//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
					}
					$cli += $temp_cli;
					//$logs .= "<br />$closing_date: CLOSING DATE: ";
					
					// if($regs == "oct2015")
					// 	$logs .= "<span style='color: #a00;'>CLI for $datediff days: $temp_cli </span>";//($tlogs)<br />";

					$late_interest += round($daily_late_interest_rate/100*($interestable)*$late_interest_days, 2);
					// if($regs != "oct2015")
						$logs .= "<span style='color: #f60;'>LI: $interestable for $late_interest_days days: $".round($daily_late_interest_rate/100*$interestable*$late_interest_days, 2).". </span>";
				}
			}
			
			//Final calculation of late fee using installment_late_fee and installment_late_fee_charged
			if($installment_late_fee > 0 && !$late_fee_raised)
			{
				$late_fee += $installment_late_fee;
				$logs .= "<span style='color: #0a0'>LF: $installment_late_fee. </span>";
			}
		}
		else
		{
			//$logs .=  "REPAYMENTS ENDED. closing date is $closing_date<br />";
			$datediff = diff_date($installment['date'], $closing_date);
			//If it was paid late
			if($datediff > 0)
			{
				if(!$late_fee_raised)
				{
					$late_fee += $late_fee_rate;
					$logs .= "<span style='color: #0a0'>LF: $late_fee_rate. </span>";
				}
				$lf_matrix = update_lf_matrix($closing_date, $installment['date'], $late_fee_rate, $lf_matrix);

				if($regs == "oct2015")
				{

					//$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
					//$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'] )." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
				}
				$tlogs = "";
				$temp_cli = 0;
				for($ddi = 1; $ddi <= $datediff; $ddi++)
				{
					/*
					$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
					*/
					$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

					$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
					//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
				}
				$cli += $temp_cli;
				// if($regs == "oct2015")
				// $logs .= "<span style='color: #a00;'>CLI: $temp_cli for $datediff days. </span>";//($tlogs)<br />";


				$late_interest += round($daily_late_interest_rate/100*($interestable)*$datediff, 2);
				// if($regs != "oct2015")
				$logs .= "<span style='color: #f60;'>LI: \$$interestable for $datediff days till $closing_date: <strong>".round($daily_late_interest_rate/100*($interestable)*$datediff, 2)."</strong>. </span>";
			}
		}
		unset($freeze_date);
		//$logs .= "<hr />";
	}
	
	/****
	Principal and Interest calculation
	****/
	$closing_principal = $principal_due - $principal_paid;
	$closing_interest = $interest_due - $interest_paid + $interest_growth;
	if($regs == "oct2015")
	{
		$closing_interest += $compound_interest - $compound_interest_paid;
		//commented on 08022016 because of regulatory changes due to which LI is applicable on P+I instead of P+I+CI
		//$late_interest = $cli;
	}
		
	$closing_contract_variation_fee = max($contract_variation_fee_due - $contract_variation_fee_paid, 0);

	$dis_late_fee=$db->get_first("SELECT late_fee FROM disbursements WHERE id = '$disbursement_id'");

	$frequency=$db->get_first("SELECT time_frequencies.name FROM disbursements join time_frequencies on disbursements.payment_frequency_id=time_frequencies.id WHERE disbursements.id = '$disbursement_id'");

	if($frequency=='monthly'){
		$lf_matrix2=array();
		foreach($lf_matrix as $k=>$lfm){
			$lf_matrix2[date('Y-m-01',strtotime($k))]=$lfm;
		}
		$lf_matrix=$lf_matrix2;
	}
	

	foreach($lf_matrix as $lfm)
	{
		$static_late_fee += min($lfm, $dis_late_fee);
	}
	
	//Prashant kumar dwivedi
	$late_fee_backup=$late_fee;
	$is_loan_consolated=$db->get_first("SELECT count(*) FROM consolidations WHERE disbursement_id = '$disbursement_id'");	
	
	if($regs == "oct2015" && $borrower_type_id != 2)
		$late_fee = $static_late_fee;
	
	$logs .= "<br /><br />";

	//Prashant Kumar Dwivedi 18-06-2019
	if($is_loan_consolated){
		$late_fee = $late_fee_backup;
	}
	
	// to hide late interest charges
	$compound_interest = $late_interest = $interest_growth = 0;

	if($closing_principal)
		$logs .= "P: $principal_due - (already paid = $principal_paid) = $closing_principal<br />";
	if($closing_interest)
		$logs .= "I: $interest_due(Due) - $interest_paid(Paid) + CI($compound_interest) + (Interest growth = $interest_growth) - (CI paid = $compound_interest_paid) = $closing_interest<br />";
	if($compound_interest - $compound_interest_paid > 0)
		$logs .= "CI: $compound_interest (already paid = $compound_interest_paid) = ".($compound_interest - $compound_interest_paid)."<br />";
	if($late_fee - $late_fee_charged != 0)
		$logs .= "LF: $late_fee - (already paid = $late_fee_charged) = ".($late_fee - $late_fee_charged)."<br />";
	if($late_interest - $late_interest_charged != 0)
		$logs .= "LI: $late_interest - (already paid = $late_interest_charged) = ".($late_interest - $late_interest_charged)."<br />";
	if($closing_contract_variation_fee > 0)
		$logs .= "CVF: $contract_variation_fee_due - (already paid = $contract_variation_fee_paid) = $closing_contract_variation_fee<br />";

	//$logs .= "<style>body {font-size: 14px; line-height: 1.5; font-family: arial;}</style>";
	
	//$late_fee -= $late_fee_charged;
	$late_fee = round($late_fee, 2) - round($late_fee_charged, 2); //rounding logic added on 18122015
	//$late_interest -= $late_interest_charged;
	$late_interest = round($late_interest, 2) - round($late_interest_charged, 2); //rounding logic added on 18122015
	
	$closing_total = $closing_principal + $closing_interest + $late_fee + $late_interest + $closing_contract_variation_fee;
	
	$return = array(
		'principal' => round($closing_principal, 2), 
		'full_os_principal' => round($full_os_principal, 2), 
		'interest' => round($closing_interest, 2), 
		'compound_interest' => round($compound_interest - $compound_interest_paid, 2), 
		'interest_growth' => round($interest_growth, 2), 
		'late_fee' => round($late_fee, 2), 
		'late_interest' => round($late_interest, 2), 
		'contract_variation_fee' => round($closing_contract_variation_fee, 2), 
		'closing_total' => $closing_total, 
		'logs' => $logs, 
	);

	$logs .= "<br /><br /><br /><br />final return: ".print_r($return, true);
	
	return $return;
}


function calculate_due_borrowers_statement($disbursement_id, $date, $mode = '', $show_bad_debit_till_date=1) //till $date
{
	global $late_fee_raised_date;
	$late_fee_raised_date='';
	$db = load_class('database');

	$disbursement_date = $db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
	if(strtotime($disbursement_date) >= strtotime("2015-10-01"))
		$regs = "oct2015";

	$borrower_type_id = $db->get_first("SELECT borrower_type_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id'");

	if($borrower_type_id == 2)
		$logs .= "Customer is Corporate.<br /><br />";

	if($regs != "oct2015")
		$charge_late_interest_on_interest = get_option('charge_late_interest_on_interest');

	if($charge_late_interest_on_interest)
		$logs .= "LI on interest is enabled<br /><br />";
	
	//Check if loan is closed
	if(is_closed($disbursement_id, $date, $show_bad_debit_till_date))
	{
		
		return array('principal' => 0, 'full_os_principal' => 0, 'interest' => 0, 'interest_growth' => 0, 'late_fee' => 0, 'late_interest' => 0, 'closing_total' => 0, 'logs' => "Loan is closed");
	}

	//Full os principal 
	//$full_os_principal = $db->get_first("SELECT d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND deleted = 0) FROM disbursements d WHERE id = '$disbursement_id'");

	$full_os_principal = $db->get_first("SELECT d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments_bdr_view WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND deleted = 0 and date <= '$closing_date'  and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))) FROM disbursements d WHERE id = '$disbursement_id' and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");

	$closing_date = $db->mres($date);
	//$logs .= "Calculating Dues for $disbursement_id as on $date<br /><br />";
	
	
	#---------------------------------------------------------
	#Late interest and Late fee calculation - added at the end
	#---------------------------------------------------------
	#Late interest and Late fee if there are unpaid payment schedules
	#Get all repayments and Payment schedules. Cancell off the fully paid ones. Remaining payment schedule will be used to calculate late fee and late interest.
	
	$late_rates = get_fee_details($disbursement_id);
	$late_fee_rate = $late_rates['late_fee_rate'];
	$daily_late_interest_rate = $late_rates['daily_late_interest_rate'];
	$daily_interest_rate = $late_rates['daily_interest_rate'];
	$logs .= "Daily Late Interest Rate: $daily_late_interest_rate, Daily Interest Rate: $daily_interest_rate. <span style='opacity: 0.4;'>Repayments without P or I are not shown below.</span><br /><br />";
	if(get_option("enable_interest_growth") && $regs != "oct2015")
	{
		$interest_growth = get_interest_growth($disbursement_id, $date, '0000-00-00');
		$logs .= $interest_growth['logs'];
		$interest_growth = $interest_growth['interest_growth'];
	}
	
	#Repayments done
	//$total_paid = 0;
	$sql = "select * from (
			SELECT `id`, `disbursement_id`, `application_id`, `account_number`, `date`, `voucher_number`, `payer_type_id`, `other_payer_name`, `other_payer_address`, `other_payer_uid`, `amount`, `PaymentMode`, `PayDetDate`, `transaction_number`, `PayDetBank`, `remarks`, `RegularPay`, `paid_principal`, `paid_interest`, `PrincipalAdj`, `InterestAdj`, `AmountAdj`, `permit_fee`, `acceptance_fee`, `renewal_fee`, `late_fee`, `contract_variation_fee`, `cheque_dishonoured_fee`, `termination_fee`, `legal_fee`, `principal`, `interest`, `compound_interest`, `interest_growth`, `LenderID`, `RegularPrincipal`, `RegularInterest`, `AmountPrincipal`, `late_interest`, `receipt_number`, `outstanding_principal`, `NoofLateDays`, `NoofLatePayment`, `cheque_dishonour`, `payment_type_id`, `book_id`, `CollectionFees`, `deleted`, `mlcb_paystt` FROM repayments WHERE disbursement_id = '$disbursement_id' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) and date <= '$closing_date' AND cheque_dishonour != '1' AND amount != acceptance_fee AND deleted = 0 
			UNION
			SELECT `id`, `disbursement_id`, `application_id`, `account_number`, `date`, `voucher_number`, `payer_type_id`, `other_payer_name`, `other_payer_address`, `other_payer_uid`, `amount`, `PaymentMode`, `PayDetDate`, `transaction_number`, `PayDetBank`, `remarks`, `RegularPay`, `paid_principal`, `paid_interest`, `PrincipalAdj`, `InterestAdj`, `AmountAdj`, `permit_fee`, `acceptance_fee`, `renewal_fee`, `late_fee`, `contract_variation_fee`, `cheque_dishonoured_fee`, `termination_fee`, `legal_fee`, `principal`, `interest`, `compound_interest`, `interest_growth`, `LenderID`, `RegularPrincipal`, `RegularInterest`, `AmountPrincipal`, `late_interest`, `receipt_number`, `outstanding_principal`, `NoofLateDays`, `NoofLatePayment`, `cheque_dishonour`, `payment_type_id`, `book_id`, `CollectionFees`, `deleted`, `mlcb_paystt` FROM repayments_bdr WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND cheque_dishonour != '1' AND amount != acceptance_fee AND deleted = 0 
			) temp1 ORDER BY date ASC";
	//die($sql);
	$query = $db->query($sql) or die($sql);
	$repayments = array();
	if(mysqli_num_rows($query))
	{
		while($r3 = mysqli_fetch_assoc($query))
		{
			if($r3['amount'] > 0)
			{
				$repayments[] = array('date' => $r3['date'], 'principal' => $r3['principal'], 'interest' => $r3['interest'], 'late_fee' => $r3['late_fee'], 'amount' => $r3['principal']+$r3['interest']);
				$principal_paid += $r3['principal'];
				$interest_paid += $r3['interest'];
				$contract_variation_fee_paid += $r3['contract_variation_fee'];
				if($r3['compound_interest'] > 0 AND $r3['compound_interest'] <= $r3['interest'])
				{
					$compound_interest_paid += $r3['compound_interest'];
					$interest_paid -= $r3['compound_interest'];
				}
			}
		}
	}
	
	if($mode == "old")
	{
		#Payment Schedule
		$sql = "SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND (skip = '0') AND deleted = 0 AND date <= '$closing_date' ORDER BY date ASC";
	}
	else
	{
		//in case of a LF based verbal consolidation use the original PS of the loan
		if($db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0 AND late_fee > 0") > 0)
		{
			$installment_count = $db->get_first("SELECT installment_count FROM disbursements WHERE id = '$disbursement_id'");
			$ignore_inactive_ps = " AND 1 ";
		}
		//else use the active PS (- this basically means the original contract PS - this is wrongly commented i think 3/11/2015)
		//get the installment count by checking the number of active installments and the select the TOP # of installments based on that to get the original contract PS.
		else
		{
			$installment_count = $db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");
			$ignore_inactive_ps = " AND skip != '2' ";
		}

		#Payment Schedule
		$sql = "SELECT * FROM (SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 ORDER BY date, id ASC LIMIT $installment_count) as limited_ps WHERE date <= '$closing_date' ORDER BY date ASC";
	}
	$query = $db->query($sql) or die($sql);
	$due = array();
	if(mysqli_num_rows($query))
	{
		while($r = mysqli_fetch_assoc($query))
		{
			if($r['skip'] == "1" && $mode == "old")
			{
				$r['principal'] = $r['interest'] = 0;
			}
			else
			{
				$principal_due += $r['principal'];
				$interest_due += $r['interest'];
				$contract_variation_fee_due += $r['contract_variation_fee'];
				$late_fee_due += $r['late_fee'];
				$late_interest_due += $r['late_interest'];
			}
			$due[] = array(
				'date' => $r['date'], 
				'principal' => $r['principal'], 
				'interest' => $r['interest'],
				'late_fee' => $r['late_fee'], 
				'late_interest' => $r['late_interest'],  
				'status' => $r['skip'], 
				'amount' => $r['principal']+$r['interest'], 
			);
		}
	}
	
	#New logic for calculating LATE FEE and LATE INTEREST
	$late_interest = 0;
	$late_fee = 0;
	$late_fee_charged = $db->get_first("SELECT SUM(late_fee) FROM repayments WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND cheque_dishonour = '0' AND deleted = 0  and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");
	$late_fee_charged_bdr = $db->get_first("SELECT SUM(late_fee) FROM repayments_bdr WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND cheque_dishonour = '0' AND deleted = 0");
	//added by prashant to count late interested charged in bdr
	//10-01-2018
	$late_fee_charged=$late_fee_charged+ $late_fee_charged_bdr;
	
	$late_interest_charged = $db->get_first("SELECT SUM(late_interest) FROM repayments WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND cheque_dishonour = '0' AND deleted = 0");
	
	$late_interest_charged_bdr = $db->get_first("SELECT SUM(late_interest) FROM repayments_bdr WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND cheque_dishonour = '0' AND deleted = 0");
	
	//added by prashant to count late interested charged in bdr
	//10-01-2018
	$late_interest_charged=$late_interest_charged + $late_interest_charged_bdr;
	
	$excess_principal_payment = 0; $excess_interest_payment = 0; $compound_interest = 0;
	//first the installments are looped. Under each installments the repayments are looped
	foreach($due as $k => $installment)
	{
		//added 28092015 for oct2015 regs
		if($charge_late_interest_on_interest || $regs == "oct2015")
			$interestable = $installment['principal']+$installment['interest'];
		else
			$interestable = $installment['principal'];
				
		$logs .=  "<br />{$installment['date']}: Due {$installment['principal']}+{$installment['interest']}. ";// INSTALLMENT $k.";
		//delete $logs .= "New Installment<br />";
		$late_fee_raised = false; 
		$installment_late_fee = 0; //the late fee for an installment
		if($installment['status'] == "1" && $mode == "old") //installment was skipped
		{
			$late_fee_raised = true;
			$installment_late_fee = $late_fee_rate;
			$late_fee += $installment_late_fee;
			$logs .= "Installment due on {$installment['date']} skipped.<br />Late fee: $installment_late_fee<br />";
		}
		if($installment['late_fee'] > 0)
		{
			 $late_fee += $installment['late_fee'];
			 $logs .= "{$installment['date']} Installment has a late fee of {$installment['late_fee']}<br />";
		}
		if(count($repayments))
		{
			//$logs .=  count($repayments)." REPAYMENTS FOUND<br />";
			unset($old_rv_date);
			foreach($repayments as $rkey=>$rv)
			{
				//added 28092015 for oct2015 regs
				if($charge_late_interest_on_interest || $regs == "oct2015")
					$interestable = $installment['principal']+$installment['interest'];
				else
					$interestable = $installment['principal'];

				if($rv['principal'] > 0 || $rv['interest'] > 0)
					$logs .=  "<br />{$rv['date']}: Repayment P: {$rv['principal']}, I: {$rv['interest']}, LF: {$rv['late_fee']}. ";// REPAYMENT $rkey. ";
				if(!$freeze_date) $freeze_date = $installment['date'];
				//delete $logs .= "Date frozen on $freeze_date<br />";
				if($rv['amount'] > 0)
				{
					//IF THE P AND I WAS MORE/EQUAL TO THE INSTALLMENT
					//1. calculate lf/li if it was paid late
					//2. deduct PSp from Rp
					//3. deduct PSi from Ri
					//4. deduct PSa from Ra
					//5. if Ra is 0 unset the R
					//6. No clue whats happening with $installment.
					if(($rv['principal'] >= $installment['principal'] && $rv['interest'] >= $installment['interest']) && $installment['amount'] > 0)
					{
						$datediff = diff_date($freeze_date, $rv['date']);
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$lf_matrix = update_lf_matrix($rv['date'], $freeze_date, $late_fee_rate, $lf_matrix);

							if($regs == "oct2015")
							{
								/*
								$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
								*/
								$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
								$logs .=  "<span style='color: #00a;'>CI: ".($installment['principal'])." for $datediff days: $compound_interest. </span>";
							}
							$tlogs = "";
							$temp_cli = 0;
							for($ddi = 1; $ddi <= $datediff; $ddi++)
							{
								/*
								$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
								*/
								$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

								$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
								//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
							}
							$cli += $temp_cli;
							//removed from ARF logs on nathan's request on 25042016. Only LI appears now since that's what's allowed.
							// if($regs == "oct2015")
							// $logs .= "<span style='color: #a00;'>CLI: $temp_cli for $datediff days. </span>";//($tlogs)<br />";
							
							


							$late_interest += round($daily_late_interest_rate/100*($interestable)*$datediff, 2);
							// if($regs != "oct2015")
							$logs .= "<span style='color: #f60;'>LI: \$$interestable paid $datediff days late: <strong>".round($daily_late_interest_rate/100*$interestable*$datediff, 2)."</strong>. </span>";
						}
						if($rv['amount'] > $installment['amount'])
						{
							//$repayments[$rkey+1]['principal'] += $installment['principal'] - $rv['principal'];
						}
						//Deducting paid principal from repayments principal so that it does not come in the calculation in the next iteration
						//delete $logs .= print_r($rv, true)."<br />reducing rv amount from ".$repayments[$rkey]['amount']."<br />";
						if($rv['principal'] > 0) $repayments[$rkey]['principal'] -= $installment['principal'];
						$repayments[$rkey]['interest'] -= $installment['interest'];
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
						//delete $logs .= print_r($repayments[$rkey], true)."<br />reducing rv amount to ".$repayments[$rkey]['amount']."<br />";
						if($repayments[$rkey]['amount'] == 0) unset($repayments[$rkey]);
						
						//TODO - Shouldn't this be deducted from multi-installments if repayment principal is more than isntallment ?
						$installment['amount'] -= $rv['amount'];
						//Not sure what the line above is for when in the if clause the P and I of the R are more than the PS
						$installment['amount'] = 0;
						//delete $logs .= "{$rv['date']}:  Installment Principal => {$installment['principal']} - {$rv['principal']} = ".($installment['principal'] - $rv['principal'])."<br />";
						$installment['principal'] = round($installment['principal'] - $rv['principal'], 2);
						$installment['interest'] = round($installment['interest'] - $rv['interest'], 2);
						//Not sure what the 2 lines above are for when in the if clause the P and I of the R are more than the PS
						$installment['principal'] = 0; $installment['interest'] = 0;

						if($charge_late_interest_on_interest || $regs == "oct2015")
							$interestable = $installment['principal']+$installment['interest'];
						else
							$interestable = $installment['principal'];
						
						//delete $logs .= "Unsetting freeze date<br />";
						unset($freeze_date);
						break;
					}
					//IF THE P or I WAS LESS THAN THE INSTALLMENT
					//1. calculate lf/li if it was paid late
					//2. unset the R because its less than the PS
					else if($rv['principal'] < $installment['principal'] || $rv['interest'] < $installment['interest'])
					{
						$datediff = diff_date($freeze_date, $rv['date']);
						//$logs .= "$freeze_date, {$rv['date']}<br />";
						$late_interest_days = min(diff_date($freeze_date, $rv['date']), diff_date($old_rv_date, $rv['date']));
						//$logs .= "LID: min(diff_date($freeze_date, {$rv['date']}), diff_date($old_rv_date, {$rv['date']})) = $late_interest_days<br />";
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$lf_matrix = update_lf_matrix($rv['date'], $freeze_date, $late_fee_rate, $lf_matrix);

							if($regs == "oct2015")
							{
								/*
								$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
								*/
								$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
								//$logs .=  "2. compound interest ({$installment['principal']}+{$installment['interest']}) * pow(1 + {$daily_interest_rate}/100, ".($datediff).") ---------- $compound_interest<br />";
								$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'])." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
							}

							$tlogs = "";
							$temp_cli = 0;
							for($ddi = 1; $ddi <= $datediff; $ddi++)
							{
								/*
								$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
								*/
								$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

								$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
								//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
							}
							$cli += $temp_cli;
							// if($regs == "oct2015")
							// $logs .= "<span style='color: #a00;'>CLI for $datediff days: $temp_cli. </span>";//($tlogs)<br />";

							$late_interest += round($daily_late_interest_rate/100*($interestable)*$late_interest_days, 2);
							// if($regs != "oct2015")
							$logs .= "<span style='color: #f60;'>LI: $interestable for $datediff days: $daily_late_interest_rate/100*$interestable*".$late_interest_days." = ".round($daily_late_interest_rate/100*$interestable*$late_interest_days, 2).". </span>";
					
						}
						$repayments[$rkey]['principal'] = round($repayments[$rkey]['principal'] - min($repayments[$rkey]['principal'], $installment['principal']), 2);
						$repayments[$rkey]['interest'] = round($repayments[$rkey]['interest'] - min($repayments[$rkey]['interest'], $installment['interest']), 2);
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
						if($repayments[$rkey]['amount'] == 0) unset($repayments[$rkey]);
						
						//$logs .= "reducing ".$installment['amount']." -= ".$rv['amount']."<br />";
						// $installment['principal'] = round($installment['principal'] - $rv['principal'], 2);
						// $installment['interest'] = round($installment['interest'] - $rv['interest'], 2);
						$installment['principal'] = round($installment['principal'] - min($rv['principal'], $installment['principal']), 2);
						$installment['interest'] = round($installment['interest'] - min($rv['interest'], $installment['interest']), 2);
						$installment['amount'] = $installment['principal'] + $installment['interest'];

						if($charge_late_interest_on_interest || $regs == "oct2015")
							$interestable = $installment['principal']+$installment['interest'];
						else
							$interestable = $installment['principal'];
						
						//delete $logs .= "Date frozen on {$rv['date']}<br />";
						if($installment['date'] < $rv['date']) $freeze_date = $rv['date'];
					}
					/*
					//IF ONE OF P or I IS LESS THAN THE INSTALLMENT
					//what if one of the P or I is paid more than the due?
					else if($rv['principal'] >= $installment['principal'] || $rv['interest'] >= $installment['interest'])
					{
						//what to do?
						$datediff = diff_date($freeze_date, $rv['date']);
						//$logs .= "$freeze_date, {$rv['date']}<br />";
						$late_interest_days = min(diff_date($freeze_date, $rv['date']), diff_date($old_rv_date, $rv['date']));
						//$logs .= "LID: min(diff_date($freeze_date, {$rv['date']}), diff_date($old_rv_date, {$rv['date']})) = $late_interest_days<br />";
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
							$late_interest += round($daily_late_interest_rate/100*$installment['principal']*$late_interest_days, 2);
							$logs .= "{$rv['date']}: - Late payment of a {$installment['principal']}+{$installment['interest']} due on {$installment['date']} not fully paid(\${$installment['amount']} still remaining) on {$rv['date']}:  $daily_late_interest_rate/100*{$installment['principal']}*".$late_interest_days." = ".round($daily_late_interest_rate/100*$installment['principal']*$late_interest_days, 2)."<br />";
					
						}

						$installment['principal'] = round($installment['principal'] - min($rv['principal'], $installment['principal']), 2);
						$installment['interest'] = round($installment['interest'] - min($rv['interest'], $installment['interest']), 2);
						$installment['amount'] = $installment['principal'] + $installment['interest'];

						$repayments[$rkey]['principal'] -= $installment['principal'];
						$repayments[$rkey]['interest'] -= $installment['interest'];
						$repayments[$rkey]['amount'] = $repayments[$rkey]['principal']+$repayments[$rkey]['interest'];
					}*/
					if($rv['principal'] > 0) $old_rv_date = $rv['date'];
				}
				//This block of code seems to be useless.
				//Deprecated on 28/12/2012
				else if(false)
				{
					$datediff = diff_date($installment['date'], $closing_date);
					//If it was paid late
					if($datediff > 0)
					{
						$installment_late_fee = $late_fee_rate;
					}
				}
			}
			//end of looping repayments

			//If the last installment due was paid partly, calculate late interest till closing date for the unpaid part
			if($installment['amount'] > 0)
			{
				$datediff = diff_date($freeze_date, $closing_date);
				$late_interest_days = min(diff_date($freeze_date, $closing_date), diff_date($old_rv_date, $closing_date));
				//delete $logs .= "Old rv date: $old_rv_date<br />";
				
				//If it was not paid till closing date
				//LF/LI should not add up if the last installment falls on the closing date itself.
				if($datediff > 0)
				{
					$installment_late_fee = $late_fee_rate;
					$lf_matrix = update_lf_matrix($closing_date, $freeze_date, $late_fee_rate, $lf_matrix);

					if($regs == "oct2015")
					{
						/*
						$compound_interest += ($installment['principal']) * pow(1 + $daily_interest_rate/100, $datediff) - ($installment['principal']);
						*/
						$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
						//$logs .=  "3. compound interest ({$installment['principal']}+{$installment['interest']}) * pow(1 + {$daily_interest_rate}/100, ".($datediff).") ---------- $compound_interest<br />";
						$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'])." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
					}

					$tlogs = "";
					$temp_cli = 0;
					for($ddi = 1; $ddi <= $datediff; $ddi++)
					{
						/*
						$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
						*/
						$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);

						$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
						//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
					}
					$cli += $temp_cli;
					//$logs .= "<br />$closing_date: CLOSING DATE: ";
					
					// if($regs == "oct2015")
					// 	$logs .= "<span style='color: #a00;'>CLI for $datediff days: $temp_cli </span>";//($tlogs)<br />";

					$late_interest += round($daily_late_interest_rate/100*($interestable)*$late_interest_days, 2);
					// if($regs != "oct2015")
						$logs .= "<span style='color: #f60;'>LI: $interestable for $late_interest_days days: $".round($daily_late_interest_rate/100*$interestable*$late_interest_days, 2).". </span>";
				}
			}
			
			//Final calculation of late fee using installment_late_fee and installment_late_fee_charged
			if($installment_late_fee > 0 && !$late_fee_raised)
			{
				$late_fee += $installment_late_fee;
				$logs .= "<span style='color: #0a0'>LF: $installment_late_fee. </span>";
			}
		}
		else
		{
			//$logs .=  "REPAYMENTS ENDED. closing date is $closing_date<br />";
			$datediff = diff_date($installment['date'], $closing_date);
			//If it was paid late
			if($datediff > 0)
			{
				if(!$late_fee_raised)
				{
					$late_fee += $late_fee_rate;
					$logs .= "<span style='color: #0a0'>LF: $late_fee_rate. </span>";
				}
				$lf_matrix = update_lf_matrix($closing_date, $installment['date'], $late_fee_rate, $lf_matrix);

				if($regs == "oct2015")
				{
					/*
					$compound_interest += (($installment['principal']) * pow((1+$daily_interest_rate/100), $datediff)) - ($installment['principal']);
					*/
					$compound_interest += (($installment['principal'] * $daily_interest_rate)/100) * $datediff;
					//$logs .=  "4. compound interest ".($installment['principal']+$installment['interest'])." - ({$installment['principal']}+{$installment['interest']}) * pow(".(1+$daily_interest_rate/100).", ".($datediff).") ---------- $compound_interest<br />";
					$logs .=  "<span style='color: #00a;'>CI: $".($installment['principal'] )." for $datediff days: " . round((($installment['principal'] * $daily_interest_rate)/100) * $datediff, 2) . ". </span>";
				}
				$tlogs = "";
				$temp_cli = 0;
				for($ddi = 1; $ddi <= $datediff; $ddi++)
				{
					/*
					$compounding_interestable = (($installment['principal']) * pow((1+$daily_interest_rate/100), ($ddi-1)));
					*/
					$compounding_interestable = (($installment['principal'] * $daily_interest_rate)/100) * ($ddi-1);
					
					$temp_cli += round($daily_late_interest_rate/100*$compounding_interestable, 2);
					//$tlogs .= round($daily_late_interest_rate/100*$compounding_interestable, 2).", ";
				}
				$cli += $temp_cli;
				// if($regs == "oct2015")
				// $logs .= "<span style='color: #a00;'>CLI: $temp_cli for $datediff days. </span>";//($tlogs)<br />";


				$late_interest += round($daily_late_interest_rate/100*($interestable)*$datediff, 2);
				// if($regs != "oct2015")
				$logs .= "<span style='color: #f60;'>LI: \$$interestable for $datediff days till $closing_date: <strong>".round($daily_late_interest_rate/100*($interestable)*$datediff, 2)."</strong>. </span>";
			}
		}
		unset($freeze_date);
		//$logs .= "<hr />";
	}
	
	/****
	Principal and Interest calculation
	****/
	$closing_principal = $principal_due - $principal_paid;
	$closing_interest = $interest_due - $interest_paid + $interest_growth;
	if($regs == "oct2015")
	{
		$closing_interest += $compound_interest - $compound_interest_paid;
		//commented on 08022016 because of regulatory changes due to which LI is applicable on P+I instead of P+I+CI
		//$late_interest = $cli;
	}
		
	$closing_contract_variation_fee = max($contract_variation_fee_due - $contract_variation_fee_paid, 0);

	$dis_late_fee=$db->get_first("SELECT late_fee FROM disbursements WHERE id = '$disbursement_id'");
	$frequency=$db->get_first("SELECT time_frequencies.name FROM disbursements join time_frequencies on disbursements.payment_frequency_id=time_frequencies.id WHERE disbursements.id = '$disbursement_id'");

	if($frequency=='monthly'){
		$lf_matrix2=array();
		foreach($lf_matrix as $k=>$lfm){
			$lf_matrix2[date('Y-m-01',strtotime($k))]=$lfm;
		}
		$lf_matrix=$lf_matrix2;
	}

	foreach($lf_matrix as $lfm)
	{
		$static_late_fee += min($lfm, $dis_late_fee);
	}
	if($regs == "oct2015" && $borrower_type_id != 2)
		$late_fee = $static_late_fee;
	
	$logs .= "<br /><br />";

	// to hide all late interest charges
	$late_fee = $compound_interest = $late_interest = $interest_growth = 0;

	if($closing_principal)
		$logs .= "P: $principal_due - (already paid = $principal_paid) = $closing_principal<br />";
	if($closing_interest)
		$logs .= "I: $interest_due(Due) - $interest_paid(Paid) + CI($compound_interest) + (Interest growth = $interest_growth) - (CI paid = $compound_interest_paid) = $closing_interest<br />";
	if($compound_interest - $compound_interest_paid > 0)
		$logs .= "CI: $compound_interest (already paid = $compound_interest_paid) = ".($compound_interest - $compound_interest_paid)."<br />";
	if($late_fee - $late_fee_charged != 0)
		$logs .= "LF: $late_fee - (already paid = $late_fee_charged) = ".($late_fee - $late_fee_charged)."<br />";
	if($late_interest - $late_interest_charged != 0)
		$logs .= "LI: $late_interest - (already paid = $late_interest_charged) = ".($late_interest - $late_interest_charged)."<br />";
	if($closing_contract_variation_fee > 0)
		$logs .= "CVF: $contract_variation_fee_due - (already paid = $contract_variation_fee_paid) = $closing_contract_variation_fee<br />";

	//$logs .= "<style>body {font-size: 14px; line-height: 1.5; font-family: arial;}</style>";
	
	//$late_fee -= $late_fee_charged;
	$late_fee = round($late_fee, 2) - round($late_fee_charged, 2); //rounding logic added on 18122015
	//$late_interest -= $late_interest_charged;
	$late_interest = round($late_interest, 2) - round($late_interest_charged, 2); //rounding logic added on 18122015
	
	$closing_total = $closing_principal + $closing_interest + $late_fee + $late_interest + $closing_contract_variation_fee;
	
	$return = array(
		'principal' => round($closing_principal, 2), 
		'full_os_principal' => round($full_os_principal, 2), 
		'interest' => round($closing_interest, 2), 
		'compound_interest' => round($compound_interest - $compound_interest_paid, 2), 
		'interest_growth' => round($interest_growth, 2), 
		'late_fee' => round($late_fee, 2), 
		'late_interest' => round($late_interest, 2), 
		'contract_variation_fee' => round($closing_contract_variation_fee, 2), 
		'closing_total' => $closing_total, 
		'logs' => $logs, 
	);

	$logs .= "<br /><br /><br /><br />final return: ".print_r($return, true);
	
	return $return;
}
$late_fee_raised_date='';
function update_lf_matrix_2($ldate, $idate, $late_fee_rate, $lf_matrix)
{
	$date1 = $idate;
	$date2 = $ldate;

	$ts1 = strtotime($date1." + 1 day"); //why are we adding 1 day here? probably to make LF work from next date
	$ts2 = strtotime($date2);

	$year1 = date('Y', $ts1);
	$year2 = date('Y', $ts2);

	$month1 = date('m', $ts1);
	$month2 = date('m', $ts2);

	$day1 = date('d', $ts1);
	$day2 = date('d', $ts2);

	//the point here is to make sure that after the first late fee is charged the second charge happens after 1 month(30 days) instead of right at the time the next month starts. So, if D2 is more than D1 numerically, only then include that month for LF calcs
	if($day2 >= $day1 - 1 || true)
	{
		$month2 += 1;
	}

	$mdiff = (($year2 - $year1) * 12) + ($month2 - $month1);


	for($i = 0; $i < $mdiff; $i++)
	{
		$label = date("Y-m", strtotime($ldate." - $i months"));
		if($label == $prev_ym)
		{
			$label = date("Y-m", strtotime($ldate." - $i months - 1 day"));
			if($label == $prev_ym)
			{
				$label = date("Y-m", strtotime($ldate." - $i months - 2 day"));
				if($label == $prev_ym)
				{
					$label = date("Y-m", strtotime($ldate." - $i months - 3 day"));
				}
			}
		}
		$lf_matrix[$label] += $late_fee_rate;

		$prev_ym = $label;
	}
	//var_dump($lf_matrix);
	return $lf_matrix;
}

//The LF logic is 1. per installment, 2. any amount for LF, 3. capped at 60 per calendar month
function update_lf_matrix($ldate, $idate, $late_fee_rate, $lf_matrix)
{
	//print "$ldate, $idate<br>";

	global $late_fee_raised_date;
	if($late_fee_raised_date==''){
		$late_fee_raised_date=$idate;
	}
	//print "$ldate, $idate<br>";
	// echo "$ldate $idate<br />";
	// $ldate_numberical = str_replace("-", "", $ldate);
	// $idate_numberical = str_replace("-", "", $idate);
	// $mdiff = ceil(($ldate_numberical - $idate_numberical)/100);
	// echo "LFmatrix test - ($ldate_numberical - $idate_numberical)".($ldate_numberical - $idate_numberical)." = $mdiff months<br /><br />";

	//print "$late_fee_raised_date<br>";
	$date1 = $idate;
	$date2 = $ldate;

	$ts1 = strtotime($date1." + 1 day"); //why are we adding 1 day here? probably to make LF work from next date
	$ts2 = strtotime($date2);

	$year1 = date('Y', $ts1);
	$year2 = date('Y', $ts2);

	$month1 = date('m', $ts1);
	$month2 = date('m', $ts2);

	$day1 = date('d', $ts1);
	$day2 = date('d', $ts2);

	//the point here is to make sure that after the first late fee is charged the second charge happens after 1 month(30 days) instead of right at the time the next month starts. So, if D2 is more than D1 numerically, only then include that month for LF calcs
	if($day2 >= $day1 - 1 || true)
	{
		$month2 += 1;
	}

	$mdiff = (($year2 - $year1) * 12) + ($month2 - $month1);
	
	/*
	//new late fee calculation start
	$mdiff=0;
	$dateStartPk=strtotime($idate);
	$dateEndPk=strtotime($ldate);
	if($dateEndPk > $dateStartPk){
		$mdiff++;
	}
	while(1){
		if(strtotime('+1 month', $dateStartPk) < $dateEndPk){
			$mdiff++;
			$dateStartPk=strtotime('+1 month', $dateStartPk);
		}else{
			break;
		}
	}
	
	//new late fee calculation end
*/
	//$start_dt=$late_fee_raised_date;

	//HACK AFTER QV CREDIT FINDING
	if(date('d',strtotime($idate)) < date('d',strtotime($late_fee_raised_date))){
		$idate=date('Y-m-',strtotime('-1 month', strtotime($idate))).date('d',strtotime($late_fee_raised_date));
	}


	if(strtotime($idate) > strtotime('+1 month', strtotime($late_fee_raised_date))){
		
		$start_dt=date('Y-m-',strtotime($idate)).date('d',strtotime($late_fee_raised_date));

	}else{
		$start_dt=$late_fee_raised_date;
	}
	

	//print "<br>late_fee_raised_date=$late_fee_raised_date start date= $start_dt <br>";
	$label=date("Y-m-d",strtotime($start_dt));
	$lf_matrix[$label] += $late_fee_rate;			
	while(1){
		if(strtotime('+1 month', strtotime($start_dt)) <strtotime($ldate)){
			$start_dt=date('Y-m-d',strtotime('+1 month', strtotime($start_dt)));
			$label=date("Y-m-d",strtotime($start_dt));
			$lf_matrix[$label] += $late_fee_rate;			
		}else{
			break;
		}
	}
	/*
	$d=date('d',strtotime($late_fee_raised_date));
	for($i = 0; $i < $mdiff; $i++)
	{
		$label = date("Y-m-d", strtotime($ldate." - $i months"));
		if($label == $prev_ym)
		{
			$label = date("Y-m-d", strtotime($ldate." - $i months - 1 day"));
			if($label == $prev_ym)
			{
				$label = date("Y-m-d", strtotime($ldate." - $i months - 2 day"));
				if($label == $prev_ym)
				{
					$label = date("Y-m-d", strtotime($ldate." - $i months - 3 day"));
				}
			}
		}

		if(count($lf_matrix)){
			foreach($lf_matrix as $k=>$v){
				$dt=$k;
			}

		}else{
			$dt=$late_fee_raised_date;
		}
		if(strtotime($label) <= strtotime('+1 month', strtotime($dt))){
			$label=$dt;
		}else{
			$label=date('Y-m-d',strtotime('+1 month', strtotime($dt)));
		}

		$lf_matrix[$label] += $late_fee_rate;

		$prev_ym = $label;
	}
	*/
	//var_dump($lf_matrix);
	//print "<pre>"; print_r($lf_matrix);
	return $lf_matrix;
}


function is_closed($disbursement_id, $date, $show_bad_debit_till_date)
{
	$db = load_class('database');

	//return false
	if($show_bad_debit_till_date==1){
		return false;
	}
	//if the loan is open currently
	if($db->get_first("SELECT status FROM disbursements WHERE id = '$disbursement_id'") == "0")
		return false;
	//if there is a repayment after $date
	else if($db->get_first("SELECT DATEDIFF(date, '$date') FROM repayments WHERE disbursement_id = '$disbursement_id' AND deleted = 0 ORDER BY date DESC LIMIT 1") > 0)
		return false;
	//if there is due principal as on that date
	else if($db->get_first("SELECT d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND date <= '$date' AND deleted = 0) FROM disbursements WHERE id = '$disbursement_id'") > 0)
		return false;
	else
		return true;
}

//interest charged after the final PS based on the same logic as late interest
function get_interest_growth($disbursement_id, $date, $opening_date = '0000-00-00')
{
	if(!get_option("enable_interest_growth"))
		return;
	
	$db = load_class('database');

	//if loan was disbursed on or after 1st oct 2015 IG will NOT be calculated.
	$disbursement_date = $db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
	if(strtotime($disbursement_date) >= strtotime("2015-10-01"))
		return;
	
	$last_ps_date = $db->get_first("SELECT date FROM payment_schedule WHERE disbursement_id = $disbursement_id AND deleted = 0 ORDER BY id DESC LIMIT 1");
	$last_repayment_date = $db->get_first("SELECT date FROM repayments WHERE disbursement_id = $disbursement_id ORDER BY id DESC LIMIT 1");

	if(strtotime($last_ps_date) > strtotime($opening_date) && strtotime($last_ps_date) > strtotime($last_repayment_date))
		$start_date = $last_ps_date;
	else if(strtotime($last_repayment_date) > strtotime($opening_date) && strtotime($last_repayment_date) > strtotime($last_ps_date))
		$start_date = $last_repayment_date;
	else
		$start_date = $opening_date;

	$late_rates = get_fee_details($disbursement_id);
	$daily_interest_rate = $late_rates['daily_interest_rate'];

	/*
	//where #1 the last PS date has crossed
	//where #2 loans is still active
	$sql = 
	"SELECT 
	d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND date <= '$date' AND deleted = 0) as due_amount, 
	DATEDIFF('$date', '$start_date') as due_days 
	FROM disbursements d 
	WHERE 
		(SELECT date FROM payment_schedule WHERE disbursement_id = d.id ORDER BY date DESC LIMIT 1) < '$date' AND 
		status = '0' AND 
		d.id = '$disbursement_id';
	";
	
	//die($sql);
	$result = $db->query($sql);
	if(mysqli_num_rows($result) == 1)
	{
		$r = mysqli_fetch_assoc($result);
		$interest_growth = round($daily_interest_rate/100*$r['due_amount']*$r['due_days'], 2);
		$logs = "Interest Growth($start_date to $date): $daily_interest_rate (Daily interest rate)/100 * {$r['due_amount']} due principal * {$r['due_days']} days = $interest_growth<br /><br />";
		
		$return = array('interest_growth' => $interest_growth, 'logs' => $logs);
		return $return;
	}
	*/

	$sql = 
	"SELECT 
	d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND date <= (SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1)) as due_amount_on_last_ps_date, 
	(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as last_ps_date, 
	DATEDIFF('$date', '$start_date') as due_days
	FROM disbursements d 
	WHERE 
		(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) < '$date' AND 
		status = '0' AND 
		d.id = '$disbursement_id';
	";
	
	// die($sql);
	$result = $db->query($sql);
	if(mysqli_num_rows($result) == 1)
	{
		$r = mysqli_fetch_assoc($result);

		$logs = "IG CALCS: Due principal on last PS date ({$r['last_ps_date']}): {$r['due_amount_on_last_ps_date']}<br />";
		$due_p = $r['due_amount_on_last_ps_date'];

		$result1 = $db->query("SELECT * FROM repayments r WHERE disbursement_id = '$disbursement_id' AND date > '{$r['last_ps_date']}' AND date <= '$date'");
		if(mysqli_num_rows($result1) > 0)
		{
			while($r1 = mysqli_fetch_assoc($result1))
			{
				$now = $previous_r_date ? $previous_r_date : $r['last_ps_date'];
				$now = strtotime($now);
				$your_date = strtotime($r1['date']);
				$datediff = abs($now - $your_date);
				$daydiff = floor($datediff/(60*60*24));

				$ig = round($daily_interest_rate/100*$due_p*$daydiff, 2);
				$logs .= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{$r1['date']} Repayment of {$r1['principal']} $daily_interest_rate (Daily interest rate)/100 * $due_p principal * {$daydiff} days = IG: $ig<br />";

				$due_p -= $r1['principal'];
				$interest_growth += $ig;
				$previous_r_date = $r1['date'];
			}
		}
	}
	// else
	// {
		$ig = round($daily_interest_rate/100*$due_p*$r['due_days'], 2);
		if($ig > 0)
			$logs .= "Interest Growth($start_date to $date): $daily_interest_rate (Daily interest rate)/100 * {$due_p} due principal * {$r['due_days']} days = $ig<br /><br />";

		$interest_growth += $ig;
	// }

	$ig_paid = $db->get_first("SELECT SUM(interest_growth) FROM repayments WHERE disbursement_id = '$disbursement_id' AND date <= '$date'");
	$logs .= "IG already paid: $ig_paid.";

	$interest_growth -= $ig_paid;

	$return = array('interest_growth' => $interest_growth, 'logs' => $logs);
	return $return;
}

function get_fee_details($disbursement_id)
{
	$db = load_class('database');
	#Variables for calculation of late interest and late fee
	$sql = "SELECT interest_rate, late_fee, late_interest_rate, interest_frequency_id, contract_variation_fee FROM disbursements WHERE id = '$disbursement_id'";
	$result4 = $db->query($sql) or die($sql);
	if(mysqli_num_rows($result4) == 1)
	{
		$r4 = mysqli_fetch_assoc($result4);
		$late_fee_rate = $r4['late_fee'];
		$interest_rate = $r4['interest_rate'];
		$late_interest_rate = $r4['late_interest_rate'];
		$contract_variation_fee = $r4['contract_variation_fee'];
		$interest_frequency_id = $r4['interest_frequency_id'];

		if($interest_frequency_id == "2")
		{
			$daily_late_interest_rate = $late_interest_rate/7;
			$daily_interest_rate = $interest_rate/7;
			//$logs .= "Daily late interest rate: $daily_late_interest_rate [$late_interest_rate/7]<br /><br />";
		}
		if($interest_frequency_id == "3")
		{
			$daily_late_interest_rate = $late_interest_rate/14;
			$daily_interest_rate = $interest_rate/14;
			//$logs .= "Daily late interest rate: $daily_late_interest_rate [$late_interest_rate/14]<br /><br />";
		}
		if($interest_frequency_id == "4")
		{
			$daily_late_interest_rate = $late_interest_rate*12/365;
			$daily_interest_rate = $interest_rate*12/365;
			//$logs .= "Daily late interest rate: $daily_late_interest_rate [$late_interest_rate/30]<br /><br />";
		}
		if($interest_frequency_id == "5")
		{
			$daily_late_interest_rate = $late_interest_rate/365;
			$daily_interest_rate = $interest_rate/365;
			//$logs .= "Daily late interest rate: $daily_late_interest_rate [$late_interest_rate/365]<br /><br />";
		}
		if($interest_frequency_id == "1")
		{
			$daily_late_interest_rate = $late_interest_rate;
			$daily_interest_rate = $interest_rate;
		}
		$return['late_fee_rate'] = $late_fee_rate;
		$return['contract_variation_fee'] = $contract_variation_fee;
		$return['late_interest_rate'] = $late_interest_rate;
		$return['daily_late_interest_rate'] = $daily_late_interest_rate;
		$return['daily_interest_rate'] = $daily_interest_rate;

		return $return;
	}
}

function set_outstanding_principals($disbursement_id)
{
	$db = load_class('database');
	
	//SQL method
	//$sql = "UPDATE repayments r LEFT JOIN (SELECT r1.id as pk, d.amount - SUM(r2.principal) AS amount FROM disbursements d LEFT JOIN repayments AS r1 ON d.id = r1.disbursement_id LEFT JOIN repayments AS r2 ON r1.disbursement_id = r2.disbursement_id WHERE r2.date <= r1.date GROUP BY r1.id ORDER BY r1.id) AS tx ON r.id = tx.pk SET r.outstanding_principal = tx.amount WHERE tx.amount != r.outstanding_principal AND disbursement_id = '$disbursement_id'";
	//$db->query($sql) or die($sql);
	
	//PHP method
	$loan_amount = $db->get_first("SELECT amount FROM disbursements WHERE id = '$disbursement_id'");
	$rental_amount = $db->get_first("SELECT SUM(amount) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip=0 AND deleted=0");
	$result = $db->query("SELECT id, principal FROM repayments WHERE disbursement_id = '$disbursement_id' AND cheque_dishonour != '1' AND deleted = 0");
	$principal_paid = 0;
	while($r = mysqli_fetch_assoc($result))
	{
		$principal_paid += $r['principal'];
		$os_principal = $loan_amount - $principal_paid;
		$os_rental = $rental_amount - $principal_paid;
		$sql = "UPDATE repayments SET outstanding_principal = '$os_principal' WHERE id = '{$r['id']}'";
		$db->query($sql) or die($sql);
	}
}

function adjust_rs_installments($repayment_id, $disbursement_id = '')
{
	$db = load_class('database');
	if($repayment_id)
	{
		$repayment_id = $db->mres($repayment_id);
		//updating all the PS after the repayment provided and setting their interest to be based on the os principal
		$sql = "
		UPDATE repayments r 
		LEFT JOIN disbursements d ON r.disbursement_id = d.id 
		LEFT JOIN payment_schedule ps ON ps.disbursement_id = d.id 
		LEFT JOIN time_frequencies tf ON d.interest_frequency_id = tf.id 
		LEFT JOIN time_frequencies tf1 ON d.payment_frequency_id = tf1.id 
		SET 
		ps.interest = (SELECT d.amount - (SELECT SUM(principal) FROM repayments r1 WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND date <= r.date AND r1.deleted = 0))*d.interest_rate/100*tf.ratio/tf1.ratio
	
		WHERE r.id = '$repayment_id' AND ps.date > r.date";
		$db->query($sql) or die($sql);
		
		//after the interest has been changed the amount is being updated to prevent breakdown failure.
		$sql = "UPDATE payment_schedule ps SET ps.amount = ps.principal+ps.interest+ps.late_fee+ps.legal_fee+ps.renewal_fee+ps.contract_variation_fee+ps.cheque_dishonour_fee+ps.termination_fee WHERE disbursement_id = (SELECT disbursement_id FROM repayments WHERE id = '$repayment_id')";
		$db->query($sql) or die($sql);
		
		//recursive function retrigger for the repayments after the one specified.
		$result = $db->get_rows("SELECT id FROM repayments WHERE date > (SELECT date FROM repayments WHERE id = '$repayment_id') and disbursement_id = (SELECT disbursement_id FROM repayments WHERE id = '$repayment_id') AND deleted = 0 ORDER BY date ASC LIMIT 1");
		foreach($result as $r)
		{
			adjust_rs_installments($r['id']);
		}
	}
	else if($disbursement_id)
	{
		$disbursement_id = $db->mres($disbursement_id);
		//resetting all the PS interest values
		$sql = "
		UPDATE disbursements d 
		LEFT JOIN payment_schedule ps ON ps.disbursement_id = d.id 
		LEFT JOIN time_frequencies tf ON d.interest_frequency_id = tf.id 
		LEFT JOIN time_frequencies tf1 ON d.payment_frequency_id = tf1.id 
		SET 
		ps.interest = (SELECT d.amount)*d.interest_rate/100*tf.ratio/tf1.ratio, 
		ps.amount = ps.principal+ps.interest+ps.late_fee+ps.legal_fee+ps.renewal_fee+ps.contract_variation_fee+ps.cheque_dishonour_fee+ps.termination_fee
	
		WHERE d.id = '$disbursement_id'";
		$db->query($sql) or die($sql);
	
		$result = $db->get_rows("SELECT id FROM repayments WHERE disbursement_id = '$disbursement_id' AND deleted = 0 ORDER BY date ASC LIMIT 1");
		foreach($result as $r)
		{
			adjust_rs_installments($r['id']);
		}
	}
}

function get_agent_books($append_and = false)
{
	$db = load_class('database');
	
	$agent_clause = "";
	if(session_get('username') != "root" && !is_admin())
	{
		$vt_user_id = session_get('uid');
		$agent_id = $db->get_first("SELECT id FROM agents WHERE vt_user_id = '$vt_user_id'");
		//if(!$agent_id && in_array("Sub Agent", session_get('roles')))
		$roles = session_get('role_label');
		if(!$agent_id && stripos($roles, "Sub Agent") !== false)
		{
			$parent_id = $db->get_first("SELECT parent_id FROM vt_users WHERE id = '$vt_user_id'");
			$agent_id = $db->get_first("SELECT id FROM agents WHERE vt_user_id = '$parent_id'");
		}
		if($agent_id)
		{
			if($db->get_first("SELECT COUNT(id) FROM books WHERE agent_id = '$agent_id'"))
			{
				$agent_clause = "agent_id = '$agent_id'";
			}
			else
			{
				$agent_clause = "agent_id = '0'";
			}
		}
	}
	if($append_and && $agent_clause) $agent_clause = " AND $agent_clause";

	
	if(get_option("lender_name") == 'Aero Credit Pte Ltd'){
		if(implode(", ", session_get('roles')) == "Loan Officer")
			{
			if($append_and){
				$agent_clause.=" AND b.`name`!='DBS Book' ";
			}else{
				if(!empty($agent_clause)){
					$agent_clause.=" AND b.`name`!='DBS Book' ";
				}else{
					$agent_clause.="`name`!='DBS Book' ";
				}
			}
		}
	}
	//echo $agent_clause;
	return $agent_clause;
}
function default_repayment_book()
{
	$db = load_class('database');
	$vt_user_id = session_get('uid');
	$agent_id = $db->get_first("SELECT id FROM agents WHERE vt_user_id = '$vt_user_id'");
	if($agent_id)
	{
		$default_repayment_book_id = $db->get_first("SELECT default_repayment_book_id FROM agents WHERE id = '$agent_id'");
	}
	if(!$default_repayment_book_id)
	{
		$default_repayment_book_id = get_option("default_repayment_book_id");
	}
	return $default_repayment_book_id;
}
function default_disbursement_book()
{
	$db = load_class('database');
	$vt_user_id = session_get('uid');
	$agent_id = $db->get_first("SELECT id FROM agents WHERE vt_user_id = '$vt_user_id'");
	if($agent_id)
	{
		$default_disbursement_book_id = $db->get_first("SELECT default_disbursement_book_id FROM agents WHERE id = '$agent_id'");
	}
	if(!$default_disbursement_book_id)
	{
		$default_disbursement_book_id = get_option("default_disbursement_book_id");
	}
	return $default_disbursement_book_id;
}

//this function works on a quarterly basis.
//Deprecated since companies want a monthly lock.
//Monthly check function below this function
/*
deprecated 29082016
function quarter_check_old($module, $entry_id)
{
	if(session_get('username') == "root" || is_admin())
		return true;
	
	$db = load_class('database');
	
	$entry_id = $db->mres($entry_id);

	// The following sqls concatenate the year and quarter of current date and deduct the same of the entry date in any module to find out the difference in the quarters to enable the lock. 
	// If the difference is more 0 the current quarter is more than the entry's quarter
	// 14 days are deducted from the current date to allow a buffer of 14 days after the quarter for edits.
	if($module == "applications")
	{
		$sql = "
			SELECT 
			CONCAT(DATE_FORMAT(CURDATE() - interval 14 day, '%Y'), QUARTER(CURDATE() - interval 14 day)) - 
			CONCAT(DATE_FORMAT(d.date, '%Y'), QUARTER(d.date))
			FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE ap.id = '$entry_id'
			";
	}
	else if($module == "repayments")
	{
		$sql = "
			SELECT 
			CONCAT(DATE_FORMAT(CURDATE() - interval 14 day, '%Y'), QUARTER(CURDATE() - interval 14 day)) - 
			CONCAT(DATE_FORMAT(r.date, '%Y'), QUARTER(r.date))
			FROM repayments r WHERE r.id = '$entry_id'
		";
		//die($sql);
	}
	else if($module == "vouchers")
	{
		$sql = "
			SELECT 
			CONCAT(DATE_FORMAT(CURDATE() - interval 14 day, '%Y'), QUARTER(CURDATE() - interval 14 day)) - 
			CONCAT(DATE_FORMAT(v.date, '%Y'), QUARTER(v.date))
			FROM vouchers v WHERE v.id = '$entry_id' and v.deleted = 0 
		";
		//die($sql);
	}
	//die($sql);
	$quarter_ago = $db->get_first($sql);
	if($quarter_ago > 0)
	{
		//$account_number = $db->get_first("SELECT d.account_number FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE ap.id = '$entry_id'");
		flash_message("error", "This entry is locked.");
		goback();
	}
}
*/

//the name of this function is quarter check but this works on a monthly basis.
//buffer is 7 days instead of 14 in the quarter checks.
function quarter_check($module, $entry_id)
{
	if(session_get('username') == "root" || is_admin() || is_role("Accountant") || get_option("disable_monthly_lock"))
		return true;
	
	$db = load_class('database');
	
	$entry_id = $db->mres($entry_id);

	$number_of_days=get_option("lock_after_days");
	if(empty($number_of_days)){
		$number_of_days=7;
	}
	// The following sqls concatenate the year and quarter of current date and deduct the same of the entry date in any module to find out the difference in the quarters to enable the lock. 
	// If the difference is more 0 the current quarter is more than the entry's quarter
	// 14 days are deducted from the current date to allow a buffer of 14 days after the quarter for edits.
	if($module == "applications")
	{
		$sql = "
			SELECT 
			DATE_FORMAT(CURDATE() - interval $number_of_days day, '%Y%m') - 
			DATE_FORMAT(d.date, '%Y%m')
			FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE ap.id = '$entry_id'
			";
	}
	else if($module == "repayments")
	{
		$sql = "
			SELECT 
			DATE_FORMAT(CURDATE() - interval $number_of_days day, '%Y%m') - 
			DATE_FORMAT(r.date, '%Y%m')
			FROM repayments r WHERE r.id = '$entry_id'
		";
		//die($sql);
	}
	else if($module == "vouchers")
	{
		$sql = "
			SELECT 
			DATE_FORMAT(CURDATE() - interval $number_of_days day, '%Y%m') - 
			DATE_FORMAT(v.date, '%Y%m')
			FROM vouchers v WHERE v.id = '$entry_id' AND v.deleted = 0
		";
		//die($sql);
	}
	//die($sql);
	$quarter_ago = $db->get_first($sql);
	if($quarter_ago > 0)
	{
		//$account_number = $db->get_first("SELECT d.account_number FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE ap.id = '$entry_id'");
		flash_message("error", "This entry is locked.");
		goback();
	}
}

//A simple daily lock to prevent editing/deleting of loans/repayments/vouchers 
//it takes the module param to fetch the date of the entry from the correct table in the DB
function daily_check($module, $entry_id)
{
	if(session_get('username') == "root" || is_admin() || !get_option("enable_daily_lock"))
		return true;
	
	$db = load_class('database');
	
	$entry_id = $db->mres($entry_id);

	if($module == "applications")
	{
		$sql = "SELECT datediff(CURDATE(), d.date) FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE ap.id = '$entry_id'";
	}
	else if($module == "repayments")
	{
		$sql = "SELECT datediff(CURDATE(), r.date) FROM repayments r WHERE r.id = '$entry_id'";
	}
	else if($module == "vouchers")
	{
		$sql = "SELECT datediff(CURDATE(), v.date) FROM vouchers v WHERE v.id = '$entry_id' AND v.deleted = 0";
	}
	//die($sql);
	$datediff = $db->get_first($sql);
	if($datediff > 0)
	{
		//$account_number = $db->get_first("SELECT d.account_number FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE ap.id = '$entry_id'");
		flash_message("error", "This entry is locked.");
		goback();
	}
}

//this function is to prevent backdated entries. It's used for validating date inputs during ADD entries
// if faily lock is enabled it will not allow even an entry for even a single day ago
// else it will disallow entries for the previous month after 7 days buffer. So probably from 8th of a month, previous month dates wont be allowed to be used.
function month_check_for_date($date)
{
	if(session_get('username') == "root" || is_admin() || get_option("disable_monthly_lock"))
		return true;

	if(get_option("enable_daily_lock"))
	{
		$operational_month = date('Ymd');
		$input_month = date('Ymd', strtotime($date));
	}
	else
	{
		if(is_role("Accountant"))
			return true;

		$number_of_days=get_option("lock_after_days");
		if(empty($number_of_days)){
			$number_of_days=7;
		}
		
		$operational_month = date('Ym', strtotime("- $number_of_days days"));
		$input_month = date('Ym', strtotime($date));
		//die("$operational_month - $input_month");
	}
	
	if($operational_month - $input_month > 0)
		return false;
	else 
		return true;
}

function is_consolidated($disbursement_id)
{
	$db = load_class('database');
	
	if($db->get_first("SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip='2' AND deleted = 0") > 0)
		return true;
	else
		return false;
}

function get_next_account_number()
{
	if(get_option('auto_account_numbering'))
	{
		$db = load_class('database');
		$account_number_prefix = $db->get_first("SELECT account_number_prefix FROM disbursements ORDER BY id DESC LIMIT 1");
		if(!$account_number_prefix) $account_number_prefix = $db->get_first("SELECT value FROM `options` WHERE name = 'account_number_prefix'");
		//echo "Prefix: $account_number_prefix<br />";
		$account_number_suffix = $db->get_first("SELECT account_number_suffix FROM disbursements ORDER BY id DESC LIMIT 1");
		if(!$account_number_suffix) $account_number_suffix = $db->get_first("SELECT value FROM `options` WHERE name = 'account_number_suffix'");
		//echo "Suffix: $account_number_suffix<br />";
		
		$number = $db->get_first("SELECT REPLACE(REPLACE(account_number, IFNULL('$account_number_prefix', 0), ''), IFNULL('$account_number_suffix', 0), '') FROM disbursements ORDER BY id DESC LIMIT 1") + 1;
		//echo "Number: $number<br />";
		if($number == 1) $number = get_option('account_number_start');
		$width = get_option("account_number_width") ? get_option("account_number_width") : 0;
		$account_number = get_option("account_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("account_number_suffix");
		
		return $account_number;
	}
}

function deprecate_payment_due($disbursement_id)
{
	$db = load_class('database');
	$disbursement_id = $db->mres($disbursement_id);
	return $db->query("UPDATE payment_due_report SET deprecated = '1' WHERE disbursement_id = '$disbursement_id'");
}

function regenerate_payment_due()
{
	$db = load_class('database');
	$result = $db->query("SELECT account_number_raw FROM payment_due_report WHERE deprecated = '1'");
	if(mysqli_num_rows($result) > 0)
	{
		while($r = mysqli_fetch_assoc($result))
		{
			$account_number = $r['account_number_raw'];
			$date = date("d-m-Y");
			$search_field = "account";
			
			require_once("../app/controllers/payment_due.php");
			$o = new payment_due();
			$o->global_search($account_number, $date, $search_field);
		}
	}
}

function update_payment_due($disbursement_id)
{
	deprecate_payment_due($disbursement_id);
	regenerate_payment_due();
}

function generate_audit_entry($controller, $method, $last_insert_id)
{
	$db = load_class('database');

	$sql = "
	SELECT val.*, CONCAT(controller, '/', method) as cm 
	FROM vt_audit_log val 
	LEFT JOIN audit_report ar ON val.id = ar.audit_log_id 

	WHERE 
		controller = '$controller' AND 
		method = '$method' AND 
		last_insert_id = '$last_insert_id' AND 
		val.audit_info != '{\"request\":{\"post\":[],\"get\":[]}}' AND 
		ar.audit_log_id IS NULL 
	ORDER BY id DESC";
	//die($sql);
	die(var_dump($db->get_rows($sql)));
	$result = $db->get_rows($sql);
	die(count($result));

	foreach($result as $r)
	{
		$audit_data = array();
		$audit_info = json_decode($r['audit_info']);
		$audit_data['audit_log_id'] = $r['id'];
		$audit_data['user_id'] = $r['user_id'];
		$audit_data['created_on'] = $r['created_on'];
		$audit_data['audit_info'] = $r['audit_info'];
		if($r['cm'] == "application_june/add" || $r['cm'] == "application_june/giveloan" || $r['cm'] == "application_june/add")
		{
			$audit_data['action'] = "add";
			$audit_data['application_id'] = $db->mres($audit_info->disbursement_inserts->application1_id);
			$audit_data['disbursement_id'] = $db->mres($audit_info->disbursement_inserts->disbursement1_id);
			$audit_data['label'] = $db->mres($audit_info->request->post->application1_account_number);
			$audit_data['module'] = "disbursement";

			if($audit_data['disbursement_id'])
				$db->insert("audit_report", $audit_data);
		}
		else if($r['cm'] == "repayment/add" || $r['cm'] == "payment_due/create_repayment")
		{
			$audit_data['action'] = "add";
			$audit_data['repayment_id'] = $db->mres($audit_info->last_insert_id);
			$audit_data['module'] = "repayment";

			$audit_data['disbursement_id'] = $db->get_first("SELECT disbursement_id FROM repayments WHERE id = '{$audit_data['repayment_id']}'");
			$audit_data['application_id'] = $db->get_first("SELECT application_id FROM disbursements WHERE id = '{$audit_data['disbursement_id']}'");
			$audit_data['label'] = $db->mres($audit_info->request->post->receipt_number);

			if($audit_data['repayment_id'])
				$db->insert("audit_report", $audit_data);
		}
		else if($r['cm'] == "follow_up/add" || $r['cm'] == "payment_due/create_followup")
		{
			$audit_data['action'] = "add";
			$audit_data['followup_id'] = $db->mres($audit_info->last_insert_id);
			$audit_data['disbursement_id'] = $db->mres($audit_info->request->post->disbursement_id);
			$audit_data['application_id'] = $db->mres($audit_info->request->post->application_id);
			$audit_data['module'] = "followup";
			
			if($audit_data['followup_id'])
				$db->insert("audit_report", $audit_data);
		}
		else if($r['cm'] == "consolidate/loan")
		{
			$audit_data['action'] = "consolidate";
			$audit_data['module'] = "disbursement";

			$audit_data['application_id'] = $db->mres($audit_info->request->get->application_id);
			$audit_data['disbursement_id'] = $db->get_first("SELECT id FROM disbursements d WHERE application_id = '{$audit_data['application_id']}'");
			$audit_data['label'] = $db->get_first("SELECT d.account_number FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE ap.id = '{$audit_data['application_id']}'");

			if($r['request_method'] == "POST")
				$db->insert("audit_report", $audit_data);
		}
	}
}

function get_disbursement_view_link($account_number)
{
	$db = load_class('database');

	$disbursement_id = $db->get_first("SELECT id FROM disbursements WHERE account_number = '$account_number'");

	return site_url("disbursement/detailed_view/$disbursement_id");
}

function get_dh_link($account_number)
{
	$db = load_class('database');

	$disbursement_id = $db->get_first("SELECT id FROM disbursements WHERE account_number = '$account_number'");

	return site_url("audit_report/user_footprint?mode=data_log&disbursement_id=$disbursement_id");
}

function get_borrower_view_link($uid)
{
	$db = load_class('database');

	$borrower_id = $db->get_first("SELECT id FROM borrowers WHERE uid = '$uid'");

	return site_url("borrower/detailed_view/$borrower_id");
}

function get_disbursement_contact_details($disbursement_id)
{
	$db = load_class('database');
	$disbursement_id = $db->mres($disbursement_id);
	$result = $db->query("SELECT * FROM disbursement_contact_details WHERE disbursement_id = '$disbursement_id'");
	if(mysqli_num_rows($result) > 0)
	{
		while($r = mysqli_fetch_assoc($result))
		{
			$return[$r['code']] = $r;
		}
		return $return;
	}
	else
		return false;
}

function create_ledger_for_borrower($borrower_id)
{
	$db = load_class('database');
	if(!$db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower_id'"))
	{
		$name = $db->get_first("SELECT name FROM borrowers WHERE id = '$borrower_id'");
		$ledger_data = array('name' => $name, 'ledger_type_id' => "1", 'borrower_id' => $borrower_id);
		
		if(!$db->insert("ledgers", $ledger_data))
			return false;
		
		$borrower_ledger_id = $db->get_last_insert_id();
		if(!$db->update_record("borrowers", array('ledger_id' =>$borrower_ledger_id), "id = '$borrower_id'"))
			return false;	
	}
	else
	{
		//update ledger and set name = borrower's name - for cases of loan edits + borrowers name change
		$sql = "update ledgers LEFT JOIN borrowers ON ledgers.borrower_id = borrowers.id SET ledgers.name = borrowers.name WHERE borrowers.id = '$borrower_id'";
		//die($sql);
		if(!$db->query($sql))
		{
			flash_message("error", $db->error_message());
			goback();
		}
	}
	return true;
}

function create_acceptance_fee_repayment($disbursement_id)
{
	$db = load_class('database');

	#Data variables
	
	#The book to be used for the acceptance fee is Cash Book automatically.
	#But if its an agent entering the loan and there is a Cash Book assigned to him then that one should be used.
	//$book_id = $db->get_first("SELECT id FROM books WHERE type='cash' AND Bank = '1' AND agent_id = (SELECT id FROM agents WHERE vt_user_id = '{$_POST['application1_vt_user_id']}')");
	//if(!$book_id) $book_id = $db->get_first("SELECT id FROM books WHERE name ='Cash Book' AND Bank = '1'");

	#Receipt number checking - if its occupied - increment it automatically
	if(get_option('auto_receipt_numbering'))
	{
		$number = $db->get_first("SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` o WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` o WHERE name = 'receipt_number_suffix'), ''), '') as rn FROM repayments WHERE book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) having rn != '' ORDER BY id DESC, date DESC, rn DESC LIMIT 1") + 1;
		//die($number);
		$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
		$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");
	}

	
	//logic changed for books after oct2015 regs. Book 1 for disbursement = book for acceptance fee repayment.
	#Create repayment
			$creator=session_get('uid');
			/*
			if(!empty(session_get('uid'))){
				$creator=session_get('uid');
			}else{
				if(!empty($_SESSION['Chef_uid'])){
					$creator=$_SESSION['Chef_uid'];
				}
			}
	*/

	$created_date = date('Y-m-d h:i:s');

	$sql = 
	"INSERT INTO repayments
	(vt_user_id, disbursement_id, application_id, account_number, date, voucher_number, payer_type_id, amount, acceptance_fee, permit_fee, legal_fee, transaction_number, remarks, receipt_number, outstanding_principal, payment_type_id, book_id, created_on) 
	SELECT 
	'$creator', id, application_id, account_number, date, '', '1', acceptance_fee+legal_fee, acceptance_fee, acceptance_fee+legal_fee, legal_fee, '', 'Administrative Fee', CONCAT('AF-', account_number), amount, payment_type_id, book_id, '$created_date'

	FROM disbursements WHERE id = '$disbursement_id'";
	if(!$db->query($sql))
		die($db->error_message()." - ".$sql);
	else
		$auto_repayment_id = $db->get_last_insert_id();
	
	$created = create_repayment_vouchers($auto_repayment_id);
	
	if($created)
		return $auto_repayment_id;
	
	return false;
}

function update_acceptance_fee_repayment($disbursement_id, $new_amount)
{
	$db = load_class('database');

	#current acceptance fee
	$caf = $db->get_first("SELECT acceptance_fee FROM repayments WHERE disbursement_id = '$disbursement_id' AND acceptance_fee > 0 AND deleted = 0 LIMIT 1");
	$repayment_id = $db->get_first("SELECT id FROM repayments WHERE disbursement_id='$disbursement_id' AND acceptance_fee > 0 AND deleted = 0 LIMIT 1");

	if(round($caf, 2) != round($new_amount, 2))
	{
		#update af repayment
		if(!$db->query("UPDATE repayments SET amount = '$new_amount', acceptance_fee = '$new_amount', permit_fee = '$new_amount' WHERE id = '$repayment_id' LIMIT 1"))
			die("Failed to update acceptance fee repayment - ".$db->error_message());

		#update voucher amounts
		if(!$db->query("UPDATE vouchers SET amount = '$new_amount' WHERE reference_number = '$repayment_id' AND pay_type = 'R'"))
			die("Failed to update acceptance fee vouchers - ".$db->error_message());

		flash_message("success", "Acceptance fee repayment updated from $caf to $new_amount.");
	}
}

function create_deposit_repayment($disbursement_id)
{
	$db = load_class('database');

	#Data variables
	
	#The book to be used for the acceptance fee is Cash Book automatically.
	#But if its an agent entering the loan and there is a Cash Book assigned to him then that one should be used.
	//$book_id = $db->get_first("SELECT id FROM books WHERE type='cash' AND Bank = '1' AND agent_id = (SELECT id FROM agents WHERE vt_user_id = '{$_POST['application1_vt_user_id']}')");
	//if(!$book_id) $book_id = $db->get_first("SELECT id FROM books WHERE name ='Cash Book' AND Bank = '1'");

	#Receipt number checking - if its occupied - increment it automatically
	if(get_option('auto_receipt_numbering'))
	{
		$number = $db->get_first("SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` o WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` o WHERE name = 'receipt_number_suffix'), ''), '') as rn FROM repayments WHERE book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) having rn != '' ORDER BY id DESC, date DESC, rn DESC LIMIT 1") + 1;
		//die($number);
		$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
		$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");
	}

	
	//logic changed for books after oct2015 regs. Book 1 for disbursement = book for acceptance fee repayment.
	#Create repayment
			$creator=session_get('uid');
			/*
			if(!empty(session_get('uid'))){
				$creator=session_get('uid');
			}else{
				if(!empty($_SESSION['Chef_uid'])){
					$creator=$_SESSION['Chef_uid'];
				}
			}
	*/

	$created_date = date('Y-m-d h:i:s');

	$acceptance_fee = $db->get_first("SELECT acceptance_fee FROM disbursements WHERE id = '$disbursement_id'");
	$deposit = $db->get_first("SELECT deposit FROM disbursements WHERE id = '$disbursement_id'");

	if($acceptance_fee == 0 ) {
		$sql = 
		"INSERT INTO repayments
		(vt_user_id, disbursement_id, application_id, account_number, date, voucher_number, payer_type_id, amount, acceptance_fee, permit_fee, deposit, principal, transaction_number, remarks, receipt_number, outstanding_principal, payment_type_id, book_id, created_on) 
		SELECT 
		'$creator', id, application_id, account_number, date, '', '1', deposit, acceptance_fee, acceptance_fee, deposit, deposit, '', 'First Down Payment', CONCAT('AF-', account_number), amount, payment_type_id, book_id, '$created_date'

		FROM disbursements WHERE id = '$disbursement_id'";
		if(!$db->query($sql))
			die($db->error_message()." - ".$sql);
		else
			$auto_repayment_id = $db->get_last_insert_id();
	}
	else {
		$repayment_id = $db->get_first("SELECT id FROM repayments WHERE disbursement_id='$disbursement_id' AND acceptance_fee > 0 AND deleted = 0 LIMIT 1");

		$amount = $deposit + $acceptance_fee;
		$db->query("UPDATE repayments SET amount = '$amount', deposit = '$deposit', principal = '$deposit' WHERE id = '$repayment_id'");

		$auto_repayment_id = $repayment_id;

	}

	$created = create_deposit_vouchers($auto_repayment_id);
	if($created)
		return $auto_repayment_id;

	return false;
}

function get_signature($person, $replacement)
{
	/*
	$db = load_class('database');

	$serial_array = explode("_", $code);
	$serial = $serial_array[1] - 1;
	$person = $serial_array[0];

	$sql = "SELECT image FROM contract_signatures WHERE disbursement_id = '$disbursement_id' AND person LIKE '%$person%' ORDER BY serial ASC LIMIT $serial, 1";
	//echo($sql);
	$get = $db->get_first($sql);

	$return = $get ? "<img src='$get' height='50px'/>" : $replacement;
	return $return;
	*/
	
	$sign = array_shift($_SESSION['signatures'][$person]);
	$return = $sign ? "<img src='$sign' height='50px'/>" : $replacement;
	return $return;
}

function get_all_signatures($disbursement_id)
{
	$db = load_class('database');

	$_SESSION['signatures'] = array();

	$sql = "SELECT person, serial, image FROM contract_signatures WHERE disbursement_id = '$disbursement_id' ORDER BY serial ASC";
	$sigs = $db->get_rows($sql);
	foreach($sigs as $s)
	{
		$_SESSION['signatures'][$s['person']][] = $s['image'];
	}

	//print_r($_SESSION['signatures']);
	//die();

	//$return = $get ? "<img src='$get' height='50px'/>" : $replacement;
	//return $return;
}



function get_loans($filter)
{
	$db = load_class('database');

	require_once("../app/controllers/application.php");
	$ac = new application();
	if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";

		
	//$filter = $db->mres($filter);

	$data = array();
	$sql = 
	"SELECT 
	d.date, d.date + interval 14 day as expiry_date, d.account_number, d.amount as amount, eir, tf.ratio, interest_rate, interest_rate*tf.ratio as annual_interest_rate, late_interest_rate, late_interest_rate*tf.ratio as annual_late_interest_rate, icm.name as interest_calculation_method, tf1.name as payment_frequency, cheque_dishonour_fee, late_fee, renewal_fee, contract_variation_fee, 
	legal_fee, termination_fee, 
	tf.name as interest_frequency, 
	b.name as b, b.uid as b_uid, bc.designation as b_designation, b.pincode as b_pincode, b.address1 as b_address, b.company as b_company, b.email as b_email, b.home_phone as b_home_phone, b.work_phone as b_work_phone, b.hand_phone as b_hand_phone, b.dob as b_dob, b.gender as b_gender, b.marital_status as b_marital_status, c.name as b_country, 
	bc.contact_person, bc.incorporation_number as borrower_incorporation_number, bc.uid as contact_person_uid, 
	
	s.name as s, s.uid as s_uid, s.designation as s_designation, s.pincode as s_pincode, s.address1 as surety_address, s.company as s_company, s.email as s_email, s.home_phone as s_home_phone, s.work_phone as s_work_phone, s.hand_phone as s_hand_phone, s.dob as s_dob, s.gender as s_gender, s.marital_status as s_marital_status, c1.name as s_country, 
	
	s2.name as surety2, s2.uid as surety2_uid, s2.designation as s2_designation, s2.address1 as surety2_address, 
	pt.name as disbursement_mode, lp.name as loan_purpose, lt.name as loan_type, 
	(SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0) as installment_count, icm.name as interest_calculation_method, 
	(SELECT principal FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY id LIMIT 1) as ps_principal, 
	(SELECT interest FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY id LIMIT 1) as ps_interest, 
	(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY id LIMIT 1) as ps_first_pay_date, 
	(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as last_ps_date, 
	(SELECT SUM(principal) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0) as total_ps_principal, 
	(SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0) as total_ps_interest 
	FROM disbursements d 
	LEFT JOIN applications ap ON d.application_id = ap.id 
	LEFT JOIN borrowers b ON ap.borrower_id = b.id 
	LEFT JOIN borrowers s ON ap.new_surety_id = s.id 
	LEFT JOIN co_borrowers cb ON ap.id = cb.application_id LEFT JOIN borrowers b2 ON cb.borrower_id = b2.id
	LEFT JOIN co_sureties cs ON ap.id = cs.application_id LEFT JOIN borrowers s2 ON cs.surety_id = s2.id
	LEFT JOIN borrowers_corporate bc ON b.id = bc.borrower_id 
	LEFT JOIN time_frequencies tf ON d.interest_frequency_id = tf.id 
	LEFT JOIN time_frequencies tf1 ON d.payment_frequency_id = tf1.id 
	LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id 
	LEFT JOIN payment_types pt ON d.payment_type_id=pt.id 
	LEFT JOIN loan_purposes lp ON ap.loan_purpose_id=lp.id 
	LEFT JOIN loan_types lt ON ap.loan_type_id=lt.id
	LEFT JOIN countries c ON b.country_id = c.id 
	LEFT JOIN countries c1 ON s.country_id = c1.id 
	WHERE $filter $ro_where AND ap.deleted = 0
	";
	//die($sql);
	$result = $db->query($sql) or die($sql."<br /><br /><br />".$db->error_message());

	if(mysqli_num_rows($result) > 0)
	{
		while($r = mysqli_fetch_assoc($result))
		{
			$r['payment_frequency'] = ucwords($r['payment_frequency']);
			$r['loan_date'] = showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y'));
			$r['b_dob'] = showdate($r['b_dob'], get_option('date_display_format' , '%d-%m-%Y'));
			$r['s_dob'] = showdate($r['s_dob'], get_option('date_display_format' , '%d-%m-%Y'));
			$r['expiry_date'] = showdate($r['expiry_date'], get_option('date_display_format' , '%d-%m-%Y'));
			$r['ps_first_pay_date'] = showdate($r['ps_first_pay_date'], get_option('date_display_format' , '%d-%m-%Y'));
			$r['last_ps_date'] = showdate($r['last_ps_date'], get_option('date_display_format' , '%d-%m-%Y'));
			$r['current_date'] = showdate(date('Y-m-d'), get_option('date_display_format' , '%d-%m-%Y'));
			if($r['borrower_incorporation_number'])
			{
				//$r['contact_person_uid'] = $r['borrower_uid']; //deprecated on 29072015 - dont know why this was even coded.
				$r['borrower_uid'] = $r['borrower_incorporation_number'] ? $r['borrower_incorporation_number'] : $r['borrower_uid'];
			}
			
			$currency_fields = array('late_fee','contract_variation_fee','termination_fee','legal_fee','total_ps_principal','total_ps_interest','ps_interest','ps_principal','loan_amount');
			foreach($currency_fields as $field)
			{
				$r[$field] = money_format('%!i', $r[$field]);
			}
			if(strtotime($r['date']) >= strtotime('2012-06-01'))
			{
				// $r['interest_rate'] = $r['annual_interest_rate']."% per annum(Simple Interest) or " . $r['eir']."% EIR.";
				// $r['interest_rate'] = $r['annual_interest_rate']."% per annum(Simple Interest) or " . $r['eir']."% EIR.";
			}
			else
			{
				$r['interest_rate'] = $r['annual_interest_rate']."% per annum.";
			}
			//print_r($r);
			$data[] = $r;
		}
	}

	return $data;
}

/*
date: 2015-12-04
author: Ryan.
decription: a helper function to replace random codes here and there quering the DB about a specific disbursement
note: this code is copied from SME system. Being revised in order to suit for sg loans.

Date: 3rd nov 2016 
Author: Puneet Pugalia
Description: 
	Bringing in fields from application/print_add_form to expand this function.
	Some SQL fields are repeated for retrospective support where other functions used different aliases from this function

Date: 25th nov 2016
Author: Puneet Pugalia
Description: added fields from right hand side details of CMR.

*/
function everything_about_loan($disbursement_id)
{
	$db = load_class('database');

	$data = array();
	$sql = 
	"SELECT 

	b.name as borrower, b.uid as borrower_uid, 
	b.name as b_name, b.uid as b_uid, b.borrower_type_id, bc.contact_person as b_contact_person, bc.incorporation_number as borrower_incorporation_number, 
	b.image as image,
	
	b.id as borrower_id,

	b.uid as b1_uid, b.identification_type_id as b1_identification_type_id, b.name as b1_name, d.borrower_annual_income as b1_annual_income, b.dob as b1_dob, (SELECT country FROM countries WHERE id=b.country_id) as b1_country, b.country_id as b1_country_id, b.blk as b1_blk, b.level as b1_level, b.street as b1_street, b.unit as b1_unit, b.building as b1_building, b.pincode as b1_pincode, b.business_pincode as b1_business_pincode, b.address1 as b1_address1, b.address2 as b1_address2, b.hand_phone as b1_hand_phone, b.home_phone as b1_home_phone, b.work_phone as b1_work_phone, b.sms_phone as b1_sms_phone, b.email as b1_email, b.company as b1_company, b.designation as b1_designation, b.borrower_type_id as b1_borrower_type_id, b.nok_name as b1_nok_name, b.nok_contact as b1_nok_contact, b.nok_relation as b1_nok_relation, b.remarks as b1_remarks, b.borrower_remarks as b1_borrower_remarks, b.marital_status as b1_marital_status, b.property_ownership as b1_property_ownership, b.gender as b1_gender, b.country_address_id as b1_country_address_id, b.ethnic_group_id as b1_ethnic_group_id, b.specialisation_code as b1_specialisation_code, b.position_code as b1_position_code, d.borrower_bank_account_number as b1_bank_account_number, b.giro_bank as b1_giro_bank, b.giro_bank_id as b1_giro_bank_id, bgb.name as b1_giro_bank_name, b.giro_branch as b1_giro_branch, b.giro_account_number as b1_giro_account_number, b.giro_approval_date as b1_giro_approval_date, b.dda_number as b1_dda_number, b.other_specialisation as b1_other_specialisation, b.ConCtyCode as b1_ConCtyCode,b.ProTyp as b1_ProTyp,b.acra_pos_id as b1_acra_pos_id,
	(SELECT name FROM identification_types WHERE id=b.identification_type_id) as b1_identification_type_name, 
	(SELECT dp_code FROM countries WHERE id=b.country_id) as b1_Nat, (Select dp_code FROM countries WHERE id=b.country_address_id) as b1_AddCty, 
	IF(b.company IS NULL OR b.company = '', '-', b.company) as b1_CurEmp, 
	ROUND(b.annual_income/12, 2) as b1_IncMon, ROUND(b.annual_income/12*6, 2) as b1_IncPas6Mon, 
	IF(b.blk = '', '-', b.blk) as b1_AddBlk, IF(b.street = '', '-', b.street) as b1_AddStr, IF(b.unit = '', '-', b.unit) as b1_AddUnt, IF(b.building = '', '-', b.building) as b1_AddBld, 
	IF(b.pincode = '', '-', b.pincode) as b1_AddPos, IF(b.address1 = '', '-', b.address1) as b1_AddFul, 
	(SELECT name FROM ethnic_group WHERE id=b.ethnic_group_id) as b1_EthGrp, 

	b.uid as uid, b.identification_type_id as identification_type_id, b.name as name, d.borrower_annual_income as annual_income, b.dob as dob, b.country_id as country_id, b.blk as blk, b.level as level, b.street as street, b.unit as unit, b.building as building, b.pincode as pincode, b.business_pincode as business_pincode, b.address1 as address1, b.address2 as address2, b.hand_phone as hand_phone, b.home_phone as home_phone, b.work_phone as work_phone, b.sms_phone as sms_phone, b.email as email, b.company as company, b.designation as designation, b.borrower_type_id as borrower_type_id, b.nok_name as nok_name, b.nok_contact as nok_contact, b.nok_relation as nok_relation, b.borrower_remarks as borrower_remarks, b.marital_status as marital_status, b.property_ownership as property_ownership, b.gender as gender, b.country_address_id as country_address_id, b.ethnic_group_id as ethnic_group_id, b.specialisation_code as specialisation_code, b.position_code as position_code, d.borrower_bank_account_number as bank_account_number, b.giro_bank as giro_bank, b.giro_bank_id as giro_bank_id, bgb.name as giro_bank_name, b.giro_branch as giro_branch, b.giro_account_number as giro_account_number, b.giro_approval_date as giro_approval_date, b.dda_number as dda_number, po.name as position, b.mlcb_last_os_principal, b.mlcb_last_datetime_request, b.mlcb_last_no_of_loans, b.vip as vip,

	bc.company_name as bc_company_name, bc.incorporation_date as bc_incorporation_date, bc.incorporation_number as bc_incorporation_number, bc.incorporation_address as bc_incorporation_address, bc.country_id as bc_country_id, bc.contact_person as bc_contact_person, bc.designation as bc_designation, bc.uid as bc_uid, bc.identification_type_id as bc_identification_type_id, bc.business_type_id as bc_business_type_id, bc.LonCon as bc_LonCon, bc.ProTyp as bc_ProTyp, bc.blk as bc_blk, bc.unit as bc_unit, bc.street as bc_street, bc.building as bc_building, bc.ConCtyCode as bc_ConCtyCode, bc.ConNo as bc_ConNo,

	b2.uid as b2_uid, b2.identification_type_id as b2_identification_type_id, b2.name as b2_name, b2.annual_income as b2_annual_income, b2.dob as b2_dob, b2.country_id as b2_country_id, b2.blk as b2_blk, b2.level as b2_level, b2.street as b2_street, b2.unit as b2_unit, b2.building as b2_building, b2.pincode as b2_pincode, b2.business_pincode as b2_business_pincode, b2.address1 as b2_address1, b2.address2 as b2_address2, b2.hand_phone as b2_hand_phone, b2.home_phone as b2_home_phone, b2.work_phone as b2_work_phone, b2.sms_phone as b2_sms_phone, b2.email as b2_email, b2.company as b2_company, b2.designation as b2_designation, b2.image as b2_image, b2.nok_name as b2_nok_name, b2.nok_contact as b2_nok_contact, b2.nok_relation as b2_nok_relation, b2.remarks as b2_remarks, b2.borrower_remarks as b2_borrower_remarks, 
	b2.property_ownership as b2_property_ownership, b2.gender as b2_gender, b2.country_address_id as b2_country_address_id, b2.ethnic_group_id as b2_ethnic_group_id, b2.specialisation_code as b2_specialisation_code, b2.position_code as b2_position_code, b2.other_specialisation as b2_other_specialisation, b2.ConCtyCode as b2_ConCtyCode,b2.ProTyp as b2_ProTyp,b2.acra_pos_id as b2_acra_pos_id, 
	
	(SELECT name FROM identification_types WHERE id=b2.identification_type_id) as b2_identification_type_name, 
	(SELECT dp_code FROM countries WHERE id=b2.country_id) as b2_Nat, (Select dp_code FROM countries WHERE id=b2.country_address_id) as b2_AddCty, 
	IF(b2.company IS NULL OR b2.company = '', '-', b2.company) as b2_CurEmp, 
	ROUND(b2.annual_income/12, 2) as b2_IncMon, ROUND(b2.annual_income/12*6, 2) as b2_IncPas6Mon, 
	IF(b2.blk = '', '-', b2.blk) as b2_AddBlk, IF(b2.street = '', '-', b2.street) as b2_AddStr, IF(b2.unit = '', '-', b2.unit) as b2_AddUnt, IF(b2.building = '', '-', b2.building) as b2_AddBld, 
	IF(b2.pincode = '', '-', b2.pincode) as b2_AddPos, IF(b2.address1 = '', '-', b2.address1) as b2_AddFul, 
	(SELECT name FROM ethnic_group WHERE id=b2.ethnic_group_id) as b2_EthGrp, 
	

	s.name as surety, s.uid as surety_uid, 
	s.name as s_name, s.uid as s_uid, 
	
	s.uid as s1_uid, s.identification_type_id as s1_identification_type_id, s.name as s1_name, s.annual_income as s1_annual_income, s.dob as s1_dob, s.country_id as s1_country_id, s.blk as s1_blk, s.level as s1_level, s.street as s1_street, s.unit as s1_unit, s.building as s1_building, s.pincode as s1_pincode, s.business_pincode as s1_business_pincode, s.address1 as s1_address1, s.address2 as s1_address2, s.hand_phone as s1_hand_phone, s.home_phone as s1_home_phone, s.work_phone as s1_work_phone, s.sms_phone as s1_sms_phone, s.email as s1_email, s.company as s1_company, s.designation as s1_designation, s.marital_status as s1_marital_status, s.remarks as s1_remarks, s.image as s1_image, s.borrower_remarks as s1_borrower_remarks, s.business_type_id as s1_business_type_id, s.LonCon as s1_LonCon,	s.ProTyp as s1_ProTyp, s.acra_pos_id as s1_acra_pos_id,	s.ConCtyCode as s1_ConCtyCode, s2.business_type_id as s2_business_type_id, s2.LonCon as s2_LonCon,	s2.ProTyp as s2_ProTyp, s2.acra_pos_id as s2_acra_pos_id,	s2.ConCtyCode as s2_ConCtyCode,  s.other_specialisation as s1_other_specialisation, 
	s.property_ownership as s1_property_ownership, s.gender as s1_gender, s.country_address_id as s1_country_address_id, s.ethnic_group_id as s1_ethnic_group_id, s.specialisation_code as s1_specialisation_code, s.position_code as s1_position_code, 
	(SELECT name FROM identification_types WHERE id=s.identification_type_id) as s1_identification_type_name, 
	(SELECT dp_code FROM countries WHERE id=s.country_id) as s1_Nat, (Select dp_code FROM countries WHERE id=s.country_address_id) as s1_AddCty, 
	IF(s.company IS NULL OR s.company = '', '-', s.company) as s1_CurEmp, 
	ROUND(s.annual_income/12, 2) as s1_IncMon, ROUND(s.annual_income/12*6, 2) as s1_IncPas6Mon, 
	IF(s.blk = '', '-', s.blk) as s1_AddBlk, IF(s.street = '', '-', s.street) as s1_AddStr, IF(s.unit = '', '-', s.unit) as s1_AddUnt, IF(s.building = '', '-', s.building) as s1_AddBld, 
	IF(s.pincode = '', '-', s.pincode) as s1_AddPos, IF(s.address1 = '', '-', s.address1) as s1_AddFul, 
	(SELECT name FROM ethnic_group WHERE id=s.ethnic_group_id) as s1_EthGrp, 
	
	s2.name as surety2, s2.uid as surety2_uid, 

	s2.uid as s2_uid, s2.identification_type_id as s2_identification_type_id, s2.name as s2_name, s2.annual_income as s2_annual_income, s2.dob as s2_dob, s2.country_id as s2_country_id, s2.blk as s2_blk, s2.level as s2_level, s2.street as s2_street, s2.unit as s2_unit, s2.building as s2_building, s2.pincode as s2_pincode, s2.business_pincode as s2_business_pincode, s2.address1 as s2_address1, s2.address2 as s2_address2, s2.hand_phone as s2_hand_phone, s2.home_phone as s2_home_phone, s2.work_phone as s2_work_phone, s2.sms_phone as s2_sms_phone, s2.email as s2_email, s2.company as s2_company, s2.designation as s2_designation, s2.marital_status as s2_marital_status, s2.remarks as s2_remarks, s2.image as s2_image, s2.borrower_remarks as s2_borrower_remarks, s2.other_specialisation as s2_other_specialisation, 
	s2.property_ownership as s2_property_ownership, s2.gender as s2_gender, s2.country_address_id as s2_country_address_id, s2.ethnic_group_id as s2_ethnic_group_id, s2.specialisation_code as s2_specialisation_code, s2.position_code as s2_position_code, 
	(SELECT name FROM identification_types WHERE id=s2.identification_type_id) as s2_identification_type_name, 
	(SELECT dp_code FROM countries WHERE id=s2.country_id) as s2_Nat, (Select dp_code FROM countries WHERE id=s2.country_address_id) as s2_AddCty, 
	IF(s2.company IS NULL OR s2.company = '', '-', s2.company) as s2_CurEmp, 
	ROUND(s2.annual_income/12, 2) as s2_IncMon, ROUND(s2.annual_income/12*6, 2) as s2_IncPas6Mon, 
	IF(s2.blk = '', '-', s2.blk) as s2_AddBlk, IF(s2.street = '', '-', s2.street) as s2_AddStr, IF(s2.unit = '', '-', s2.unit) as s2_AddUnt, IF(s2.building = '', '-', s2.building) as s2_AddBld, 
	IF(s2.pincode = '', '-', s2.pincode) as s2_AddPos, IF(s2.address1 = '', '-', s2.address1) as s2_AddFul, 
	(SELECT name FROM ethnic_group WHERE id=s2.ethnic_group_id) as s2_EthGrp, 

	s3.uid as s3_uid, s3.identification_type_id as s3_identification_type_id, s3.name as s3_name, s3.annual_income as s3_annual_income, s3.dob as s3_dob, s3.country_id as s3_country_id, s3.blk as s3_blk, s3.level as s3_level, s3.street as s3_street, s3.unit as s3_unit, s3.building as s3_building, s3.pincode as s3_pincode, s3.business_pincode as s3_business_pincode, s3.address1 as s3_address1, s3.address2 as s3_address2, s3.hand_phone as s3_hand_phone, s3.home_phone as s3_home_phone, s3.work_phone as s3_work_phone, s3.sms_phone as s3_sms_phone, s3.email as s3_email, s3.company as s3_company, s3.designation as s3_designation, s3.marital_status as s3_marital_status, s3.remarks as s3_remarks, s3.image as s3_image, s3.borrower_remarks as s3_borrower_remarks, s3.business_type_id as s3_business_type_id, s3.LonCon as s3_LonCon,	s3.ProTyp as s3_ProTyp, s3.acra_pos_id as s3_acra_pos_id,	s3.ConCtyCode as s3_ConCtyCode, 
	s3.property_ownership as s3_property_ownership, s3.gender as s3_gender, s3.country_address_id as s3_country_address_id, s3.ethnic_group_id as s3_ethnic_group_id, s3.specialisation_code as s3_specialisation_code, s3.position_code as s3_position_code, 
	(SELECT name FROM identification_types WHERE id=s3.identification_type_id) as s3_identification_type_name, 
	(SELECT dp_code FROM countries WHERE id=s3.country_id) as s3_Nat, (Select dp_code FROM countries WHERE id=s3.country_address_id) as s3_AddCty, 
	IF(s3.company IS NULL OR s3.company = '', '-', s3.company) as s3_CurEmp, 
	ROUND(s3.annual_income/12, 2) as s3_IncMon, ROUND(s3.annual_income/12*6, 2) as s3_IncPas6Mon, 
	IF(s3.blk = '', '-', s3.blk) as s3_AddBlk, IF(s3.street = '', '-', s3.street) as s3_AddStr, IF(s3.unit = '', '-', s3.unit) as s3_AddUnt, IF(s3.building = '', '-', s3.building) as s3_AddBld, 
	IF(s3.pincode = '', '-', s3.pincode) as s3_AddPos, IF(s3.address1 = '', '-', s3.address1) as s3_AddFul, 
	(SELECT name FROM ethnic_group WHERE id=s3.ethnic_group_id) as s3_EthGrp, 

	s4.uid as s4_uid, s4.identification_type_id as s4_identification_type_id, s4.name as s4_name, s4.annual_income as s4_annual_income, s4.dob as s4_dob, s4.country_id as s4_country_id, s4.blk as s4_blk, s4.level as s4_level, s4.street as s4_street, s4.unit as s4_unit, s4.building as s4_building, s4.pincode as s4_pincode, s4.business_pincode as s4_business_pincode, s4.address1 as s4_address1, s4.address2 as s4_address2, s4.hand_phone as s4_hand_phone, s4.home_phone as s4_home_phone, s4.work_phone as s4_work_phone, s4.sms_phone as s4_sms_phone, s4.email as s4_email, s4.company as s4_company, s4.designation as s4_designation, s4.marital_status as s4_marital_status, s4.remarks as s4_remarks, s4.image as s4_image, s4.borrower_remarks as s4_borrower_remarks, s4.business_type_id as s4_business_type_id, s4.LonCon as s4_LonCon,	s4.ProTyp as s4_ProTyp, s4.acra_pos_id as s4_acra_pos_id,	s4.ConCtyCode as s4_ConCtyCode, 
	s4.property_ownership as s4_property_ownership, s4.gender as s4_gender, s4.country_address_id as s4_country_address_id, s4.ethnic_group_id as s4_ethnic_group_id, s4.specialisation_code as s4_specialisation_code, s4.position_code as s4_position_code, 
	(SELECT name FROM identification_types WHERE id=s4.identification_type_id) as s4_identification_type_name, 
	(SELECT dp_code FROM countries WHERE id=s4.country_id) as s4_Nat, (Select dp_code FROM countries WHERE id=s4.country_address_id) as s4_AddCty, 
	IF(s4.company IS NULL OR s4.company = '', '-', s4.company) as s4_CurEmp, 
	ROUND(s4.annual_income/12, 2) as s4_IncMon, ROUND(s4.annual_income/12*6, 2) as s4_IncPas6Mon, 
	IF(s4.blk = '', '-', s4.blk) as s4_AddBlk, IF(s4.street = '', '-', s4.street) as s4_AddStr, IF(s4.unit = '', '-', s4.unit) as s4_AddUnt, IF(s4.building = '', '-', s4.building) as s4_AddBld, 
	IF(s4.pincode = '', '-', s4.pincode) as s4_AddPos, IF(s4.address1 = '', '-', s4.address1) as s4_AddFul, 
	(SELECT name FROM ethnic_group WHERE id=s4.ethnic_group_id) as s4_EthGrp,


	d.id as disbursement_id, d.date as date, d.date as disbursement_date, d.account_number, d.amount-d.acceptance_fee as disbursed_amount, d.amount, d.amount as loan_amount, d.eir, 
	d.interest_frequency_id, d.interest_rate, d.late_interest_rate, interest_rate*tf.ratio as annual_interest_rate, late_interest_rate*tf.ratio as annual_late_interest_rate, 
	icm.name as interest_calculation_method, tf1.name as payment_frequency, 
	d.interest_calculation_method_id, 

	d.transaction_number, d.transaction_number1,

	d.acceptance_fee, d.acceptance_fee_percent, d.late_repayment_fee_percent, d.late_repayment_fee, d.cheque_dishonour_fee, d.late_fee, d.renewal_fee, d.contract_variation_fee, d.legal_fee, d.termination_fee, 
	d.legal_fee_percent, d.renewal_fee_percent, d.contract_variation_fee_percent, d.cheque_dishonour_fee_percent, d.termination_fee_percent, d.late_fee_percent, d.promo_code, 
	
	d.book_amount, d.book_amount1, d.book_id, d.book_id1, 
	d.first_payment_date, d.second_payment_date, d.security_details, 
	d.payment_frequency_id, 
	d.language_code, d.bank,
	d.remarks, 
	d.un_search_remarks, d.un_search_datetime, 
	d.giro_bank as d_giro_bank, d.giro_bank_id as d_giro_bank_id, d.giro_branch as d_giro_branch, d.giro_account_number as d_giro_account_number, d.giro_approval_date as d_giro_approval_date, d.dda_number as d_dda_number, 
	d.security_details, 
	d.mlcb_application_id, 

	ap.date as application_date, 
	lp.name as purpose, ap.loan_purpose_id as loan_purpose_id, ap.LonPro as LonPro, 
	ap.model_desc, ap.model_desc2, ap.model_desc3, ap.model_desc4, ap.model_desc5, ap.model_name, ap.model_name2, ap.model_name3, ap.model_name4, ap.model_name5, 
	ap.model_price, ap.model_price_custom, ap.model_price2, ap.model_price2_custom, ap.model_price3, ap.model_price3_custom, ap.model_price4, ap.model_price4_custom,  ap.model_price5, ap.model_price5_custom,  
	lt.name as type, ap.loan_type_id as loan_type_id, ap.record_of_location, 
	pt.name as payment_type, d.payment_type_id as payment_type_id, 
	pt1.name as payment_type1, d.payment_type_id1 as payment_type_id1, 

	icm.name as interest_calculation_method, tf.name as interest_frequency, l.name as language, 
	(SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0) as installment_count, 
	(SELECT principal+interest FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY id ASC LIMIT 1) as first_installment_amount, 
	(SELECT principal FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY id LIMIT 1) as ps_principal, 
	(SELECT interest FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY id LIMIT 1) as ps_interest, 
	(SELECT SUM(principal) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0) as total_ps_principal, 
	(SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0) as total_ps_interest, 

	(SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND deleted = 0) as paid_principal, 
	(SELECT IFNULL(SUM(interest - IF(compound_interest > 0 AND compound_interest <= interest AND d.date >= '2015-10-01', compound_interest, 0)), 0) FROM repayments WHERE disbursement_id = d.id AND deleted = 0) as paid_interest, 
	(SELECT IFNULL(SUM(interest), 0) FROM repayments WHERE disbursement_id = d.id AND deleted = 0) as paid_ici, 
	(SELECT IFNULL(SUM(late_fee), 0) FROM repayments WHERE disbursement_id = d.id AND deleted = 0) as paid_late_fee, 


	(SELECT date FROM payment_schedule WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as maturity_date, 
	d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = ap.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0) - (SELECT IFNULL(SUM(principal), 0) FROM bad_debt_recoveries WHERE application_id = ap.id AND deleted = 0) as os_principal,
	(SELECT SUM(interest) FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND deleted = 0) - (SELECT IFNULL(SUM(interest), 0) FROM repayments WHERE application_id = ap.id AND cheque_dishonour != 1 AND deleted = 0) as os_interest, 
	(SELECT IFNULL(SUM(amount), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != 1 AND deleted = 0) - d.amount as profit, 
	(SELECT IFNULL(SUM(r1.amount), 0) FROM repayments r1 LEFT JOIN applications ap1 ON r1.application_id = ap1.id WHERE ap1.borrower_id = ap.borrower_id AND cheque_dishonour != 1 AND r1.deleted = 0) - (SELECT SUM(d1.amount) FROM disbursements d1 LEFT JOIN applications ap1 ON d1.application_id = ap1.id WHERE ap1.borrower_id = ap.borrower_id AND ap1.deleted = 0) as total_borrower_profit, 

	CASE d.status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END as loan_status

	FROM disbursements d 
	LEFT JOIN applications ap ON d.application_id = ap.id 
	LEFT JOIN vt_languages l ON d.language_code = l.code 
	LEFT JOIN payment_types pt ON d.payment_type_id=pt.id 
	LEFT JOIN payment_types pt1 ON d.payment_type_id1=pt1.id 
	LEFT JOIN borrowers b ON ap.borrower_id = b.id 
	LEFT JOIN co_borrowers cb ON cb.application_id = ap.id 
	LEFT JOIN borrowers b2 ON cb.borrower_id = b2.id 
	LEFT JOIN borrowers s ON ap.new_surety_id = s.id 
	LEFT JOIN co_sureties cs ON ap.id = cs.application_id 
	LEFT JOIN borrowers s2 ON cs.surety_id = s2.id 
	LEFT JOIN borrowers s3 ON ap.surety3_id = s3.id 
	LEFT JOIN borrowers s4 ON ap.surety4_id = s4.id 
	LEFT JOIN borrowers_corporate bc ON b.id = bc.borrower_id 
	LEFT JOIN giro_banks bgb ON b.giro_bank_id = bgb.id 
	LEFT JOIN loan_purposes lp ON lp.id = ap.loan_purpose_id 
	LEFT JOIN loan_types lt ON lt.id = ap.loan_type_id 
	LEFT JOIN time_frequencies tf ON d.interest_frequency_id = tf.id 
	LEFT JOIN time_frequencies tf1 ON d.payment_frequency_id = tf1.id 
	LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id 
	LEFT JOIN positions po ON b.position_code = po.code 

	WHERE d.id = '$disbursement_id' AND ap.deleted = 0 
	";
	// die($sql);
	$result = $db->query($sql) or die($sql);

	if(mysqli_num_rows($result) == 1)
	{
		$r = mysqli_fetch_assoc($result);
		$r['payment_frequency'] = ucwords($r['payment_frequency']);
		$r['loan_date'] = showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y'));
		$r['b1_giro_approval_date'] = showdate($r['b1_giro_approval_date'], get_option('date_display_format' , '%d-%m-%Y'));
		$r['rent_out_date'] = showdate($r['rent_out_date'], get_option('date_display_format' , '%d-%m-%Y'));
		$r['return_date'] = showdate($r['return_date'], get_option('date_display_format' , '%d-%m-%Y'));
		$r['first_payment_date'] = showdate($r['first_payment_date'], get_option('date_display_format' , '%d-%m-%Y'));
		$r['borrower_uid'] = $r['borrower_incorporation_number'] ? $r['borrower_incorporation_number'] : $r['borrower_uid'];

		//nominal interest rate for new regs
		if($r['interest_frequency'] == "monthly")
		{
			$r['nominal_interest_rate'] = $r['interest_rate']."% monthly";
			$r['nominal_late_interest_rate'] = $r['late_interest_rate']."% monthly";
		}
		else if($r['interest_frequency'] == "annually")
		{
			$decimal=2;
			$int_dec=get_option('interest_decimal');
			if(!empty($int_dec)){
				$decimal=get_option('interest_decimal');
			}
			
			
			$r['nominal_interest_rate'] = round($r['interest_rate']/12, $decimal)."% monthly";
			$r['nominal_late_interest_rate'] = round($r['late_interest_rate']/12, $decimal)."% monthly";
		}
		
		$r['has_sureties'] = ($r['s_name'] || $r['s2_name'] || $r['s3_name'] || $r['s4_name'])? true: false;
		
		$data = $r;
		
		$data['b_uid'] = $r['bc_incorporation_number'] ? $r['bc_incorporation_number'] : $r['b_uid'];
		$data['b_uid_original'] = $r['b_uid'];

		//$data['b2_uid'] = $r['bc_incorporation_number'] ? $r['bc_incorporation_number'] : $r['b2_uid'];
		$data['b2_uid_original'] = $r['b_uid'];
		
		$data['payment_type_display'] = ($r['payment_type']=='Cheque' && $r['transaction_number']) ? ($r['payment_type'] . " ({$r['transaction_number']})") : $r['payment_type'];
		
		/* Set SPR */
		foreach(array('b1', 'b2', 's1', 's2', 's3', 's4') as $applicant) $data[$applicant.'_SPR'] = ($r[$applicant.'_identification_type_name'] == 'Singapore PR No') ? 'YES' : 'NO';;
		
		/* Set MLCB Gen */
		foreach(array('b1', 'b2', 's1', 's2', 's3', 's4') as $applicant) $data[$applicant.'_Gen'] = (in_array(strtolower($r[$applicant.'_gender']), array('', 'm', 'male'))) ? 'Male' : 'Female';
		
		/* Set MLCB BthDat */
		foreach(array('b1', 'b2', 's1', 's2', 's3', 's4') as $applicant) $data[$applicant.'_BthDat'] = date('d/M/Y', strtotime($r[$applicant.'_dob']));
		
		/* Set default MLCB EthGrp */
		foreach(array('b1', 'b2', 's1', 's2', 's3', 's4') as $applicant) $data[$applicant.'_EthGrp'] = ($r[$applicant.'_EthGrp']) ? $r[$applicant.'_EthGrp']: 'Others';
		
		/* Set default MLCB Spc */
		$default_Spc = $db->get_first("Select code FROM specialisations WHERE `name` = 'Others' LIMIT 1");
		foreach(array('b1', 'b2', 's1', 's2', 's3', 's4') as $applicant) $data[$applicant.'_Spc'] = ($r[$applicant.'_specialisation_code']) ? $r[$applicant.'_specialisation_code']: $default_Spc;
		
		/* Set default MLCB Pos */
		$default_Pos = $db->get_first("Select code FROM positions WHERE `name` = 'Others' LIMIT 1");
		foreach(array('b1', 'b2', 's1', 's2', 's3', 's4') as $applicant) $data[$applicant.'_Pos'] = ($r[$applicant.'_position_code']) ? $r[$applicant.'_position_code']: $default_Pos;
		
		/* Set default MLCB ProOwn */
		$default_ProOwn = $db->get_first("Select code FROM property_ownerships WHERE `name` = 'Does not own any property' LIMIT 1");
		foreach(array('b1', 'b2', 's1', 's2', 's3', 's4') as $applicant) $data[$applicant.'_ProOwn'] = ($r[$applicant.'_property_ownership']) ? $r[$applicant.'_property_ownership']: $default_ProOwn;
		
		/* Set Obl */
		$Obls = array('b1' => 'M', 'b2' => 'J', 's1' => 'G', 's2' => 'G', 's3' => 'G', 's4' => 'G');
		foreach(array('b1', 'b2', 's1', 's2', 's3', 's4') as $applicant) $data[$applicant.'_Obl'] = ($r[$applicant.'_name']) ? $Obls[$applicant]: '';
		
		/* Set IDTyp */
		load_helper('mlcb_code');
		foreach(array('b1', 'b2', 's1', 's2', 's3', 's4') as $applicant) $data[$applicant.'_IDTyp'] = mlcb_id_type( $r[$applicant.'_identification_type_name'] );
	}
	$dcd = get_disbursement_contact_details($disbursement_id);
	//QV get name from DCD
	$data['borrower'] = $dcd['b1']['name'] ? $dcd['b1']['name'] : $r['borrower'];
	$data['b_name']['b_name'] = $dcd['b1']['name'] ? $dcd['b1']['name'] : $r['b_name'];
	$data['b_sign_name'] = $dcd['b1']['name'] ? $dcd['b1']['name'] : $r['b_name'];
	$data['b2_name'] = $dcd['b2']['name'] ? $dcd['b2']['name'] : $r['b2_name'];
	
	$data['surety'] = $dcd['s1']['name'] ? $dcd['s1']['name'] : $r['surety'];
	$data['s_name'] = $dcd['s1']['name'] ? $dcd['s1']['name'] : $r['s_name'];
	$data['s1_name'] = $dcd['s1']['name'] ? $dcd['s1']['name'] : $r['s_name'];
	
	$data['s2_name'] = $dcd['s2']['name'] ? $dcd['s2']['name'] : $r['s2_name'];
	$data['s3_name'] = $dcd['s3']['name'] ? $dcd['s3']['name'] : $r['s3_name'];
	$data['s4_name'] = $dcd['s4']['name'] ? $dcd['s4']['name'] : $r['s4_name'];	
	return $data;
}

function get_all_repayments($disbursement_id)
{
	$db = load_class('database');

	$disbursement_id = $db->mres($disbursement_id);

	$sql = "SELECT r.id, date, receipt_number, b.name as book, principal, interest, compound_interest, amount, late_interest, legal_fee, acceptance_fee, contract_variation_fee, cheque_dishonoured_fee, termination_fee, renewal_fee, late_fee, legal_fee+acceptance_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+renewal_fee+late_fee as permit_fee, remarks, discount
		FROM repayments r 
		LEFT JOIN books b ON r.book_id = b.id 
		WHERE disbursement_id = '$disbursement_id' AND r.deleted = 0 ORDER BY r.date asc, r.id asc";

	$repayments = $db->get_rows($sql);

	foreach($repayments as $k=>$r)
	{
		$pf_comments = array();
		if($r['legal_fee'] > 0) $pf_comments[] = "legal fee: {$r['legal_fee']}";
		if($r['acceptance_fee'] > 0) $pf_comments[] = "administrative fee: {$r['acceptance_fee']}";
		if($r['cv_fee'] > 0) $pf_comments[] = "cv fee: {$r['cv_fee']}";
		if($r['cheqdishonour_fee'] > 0) $pf_comments[] = "cheqdishonour fee: {$r['cheqdishonour_fee']}";
		if($r['termination_fee'] > 0) $pf_comments[] = "termination fee: {$r['termination_fee']}";
		if($r['renewal_fee'] > 0) $pf_comments[] = "renewal fee: {$r['renewal_fee']}";
		if($r['late_fee'] > 0) $pf_comments[] = "late fee: {$r['late_fee']}";

		$pf_comments = implode("<br />", $pf_comments);
		$repayments[$k]['pf_comments'] = $pf_comments;
	}

	return $repayments;
}

function get_all_bdr($disbursement_id)
{
	$db = load_class('database');

	$disbursement_id = $db->mres($disbursement_id);

	$sql = "SELECT r.id, date, receipt_number, b.name as book, principal, interest, compound_interest, amount, late_interest, legal_fee, acceptance_fee, contract_variation_fee, cheque_dishonoured_fee, termination_fee, renewal_fee, late_fee, legal_fee+acceptance_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+renewal_fee+late_fee as permit_fee, remarks 
		FROM repayments_bdr r 
		LEFT JOIN books b ON r.book_id = b.id 
		WHERE disbursement_id = '$disbursement_id' AND r.deleted = 0 ORDER BY r.date asc, r.id asc";

	$repayments = $db->get_rows($sql);

	foreach($repayments as $k=>$r)
	{
		$pf_comments = array();
		if($r['legal_fee'] > 0) $pf_comments[] = "legal fee: {$r['legal_fee']}";
		if($r['acceptance_fee'] > 0) $pf_comments[] = "administrative fee: {$r['acceptance_fee']}";
		if($r['cv_fee'] > 0) $pf_comments[] = "cv fee: {$r['cv_fee']}";
		if($r['cheqdishonour_fee'] > 0) $pf_comments[] = "cheqdishonour fee: {$r['cheqdishonour_fee']}";
		if($r['termination_fee'] > 0) $pf_comments[] = "termination fee: {$r['termination_fee']}";
		if($r['renewal_fee'] > 0) $pf_comments[] = "renewal fee: {$r['renewal_fee']}";
		if($r['late_fee'] > 0) $pf_comments[] = "late fee: {$r['late_fee']}";

		$pf_comments = implode("<br />", $pf_comments);
		$repayments[$k]['pf_comments'] = $pf_comments;
	}

	return $repayments;
}

function get_all_ps($disbursement_id)
{
	$db = load_class('database');

	$disbursement_id = $db->mres($disbursement_id);

	$sql = "SELECT date, principal, interest, contract_variation_fee, late_fee, late_interest, amount, CASE skip WHEN '1' THEN 'Skipped' WHEN '2' THEN 'Inactive' END as status FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND deleted = 0 ORDER BY date";
	$payment_schedules = $db->get_rows($sql);

	return $payment_schedules;
}

function get_late_days($repayment_id)
{
	$db = load_class('database');
	$disbursement_id = $db->get_first("SELECT disbursement_id FROM repayments WHERE id = '$repayment_id'");
	$repayment_date = $db->get_first("SELECT date FROM repayments WHERE id = '$repayment_id'");
	
	$paid_principal = $db->get_first("SELECT SUM(principal) FROM repayments WHERE disbursement_id = '$disbursement_id' AND date < '$repayment_date' AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND deleted = 0");
	$paid_interest = $db->get_first("SELECT SUM(interest-compound_interest) FROM repayments WHERE disbursement_id = '$disbursement_id' AND date < '$repayment_date' AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND deleted = 0");

	$result = $db->query("SELECT * FROM payment_schedule WHERE skip = '0' AND disbursement_id = '$disbursement_id' AND date <= '$repayment_date' AND deleted = 0");
	if(mysqli_num_rows($result) > 0)
	{
		while($ps = mysqli_fetch_assoc($result))
		{
			$paid_principal -= $ps['principal'];
			$paid_interest -= $ps['interest'];

			if($paid_principal < 0 OR $paid_interest < 0)
			{
				$installment_date = $ps['date'];
				$late_days = (strtotime($repayment_date) - strtotime($installment_date))/86400;
				return $late_days;
			}
		}

	}
}

/*
Logic:
1. Get the paid P and I values
2. Loop over all the installments till date(current date)
3. deduct installment P and I from paid P and I on every iteration
4. As soon as the paid P or I value goes negative/gets exhausted, pick that installment date, deduct it from current date, that's the late days
5. Group late days into 30/60/90/120/>120 based on value

As of 29th oct 2016 this function is used in:
1. Application view - late days field
2. repayment/submit_to_mlcb
3. reports/mlcb_loan_dues - fortnightly submission
*/
function get_mlcb_paystt($disbursement_id, $ason = '')
{
	$db = load_class('database');
	$default_return = "OK";
	if(!$ason)
		$ason = date("Y-m-d");

	$logs .= "<b>PayStt Logs</b><br />";
	$logs .= "As on: ".$ason."<br />";
	
	$paid_principal = $db->get_first("SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = '$disbursement_id' AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND deleted = 0");
	$logs .= "Principal received: $paid_principal<br />";
	$paid_interest = $db->get_first("SELECT IFNULL(SUM(interest-compound_interest), 0) FROM repayments WHERE disbursement_id = '$disbursement_id' AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND deleted = 0");

	$curdate = date("Y-m-d");
	//curdate changed to as on date on 20/07/2017, to test future repayments
	$result = $db->query("SELECT * FROM payment_schedule WHERE skip = '0' AND disbursement_id = '$disbursement_id' AND date < '$ason' AND deleted = 0");

	if(mysqli_num_rows($result) > 0)
	{
		// $logs .= mysqli_num_rows($result)." PS found before $ason<br />";
		while($ps = mysqli_fetch_assoc($result))
		{
			$paid_principal = round($paid_principal - $ps['principal'], 2);
			$paid_interest = round($paid_interest - $ps['interest'], 2);
			
			// echo $paid_principal."<br />";
			
			if($paid_principal < 0 OR $paid_interest < 0)
			{
				$installment_date = $ps['date'];
				$logs .= "Due installment date: $installment_date <br />";
				$late_days = (strtotime($ason) - strtotime($installment_date))/86400;
				$logs .= "Late days: ".$late_days."<br />";
				if($late_days > 0)
				{
					if($late_days <= 30)
					{
						$logs .= "PayStt: 30";
						return array('paystt' => "30", 'logs' => $logs);
					}
					else if($late_days <= 60)
					{
						$logs .= "PayStt: 60";
						return array('paystt' => "60", 'logs' => $logs);
					}
					else if($late_days <= 90)
					{
						$logs .= "PayStt: 90";
						return array('paystt' => "90", 'logs' => $logs);
					}
					else if($late_days <= 120)
					{
						$logs .= "PayStt: 120";
						return array('paystt' => "120", 'logs' => $logs);
					}
					else if($late_days > 120)
					{
						$logs .= "PayStt: >120";
						return array('paystt' => ">120", 'logs' => $logs);
					}
				}
				else
				{
					$logs .= "PayStt: $default_return";
					return array('paystt' => $default_return, 'logs' => $logs);
				}
			}
		}
	}
	// die();
	$logs .= "PayStt: $default_return";
	return array('paystt' => $default_return, 'logs' => $logs);
}

function stats($opening_date, $closing_date)
{
	$db = load_class('database');

	$sql = "SELECT COUNT(id) as count, SUM(amount) as sum FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.date BETWEEN '$opening_date' AND '$closing_date' AND ap.deleted = 0";
	$result = $db->get_first_row($sql);
	$disbursements['amount'] = $result['sum'];
	$disbursements['count'] = $result['count'];

	#secured/unsecured
	$sql = "SELECT lt.name as loan_type, COUNT(d.id) as count, SUM(d.amount) as amount FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN loan_types lt ON ap.loan_type_id = lt.id WHERE d.date BETWEEN '$opening_date' AND '$closing_date' AND ap.deleted = 0 GROUP BY loan_type_id";
	$result = $db->get_rows($sql);
	foreach($result as $r)
	{
		$disbursements[strtolower($r['loan_type'])]['count'] = $r['count'];
		$disbursements[strtolower($r['loan_type'])]['amount'] = $r['amount'];
	}

	#active/closed/bad
	$sql = "SELECT CASE status WHEN '0' THEN 'active' WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' END as status, COUNT(d.id) as count, SUM(d.amount) as amount FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN loan_types lt ON ap.loan_type_id = lt.id WHERE d.date BETWEEN '$opening_date' AND '$closing_date' AND ap.deleted = 0 GROUP BY d.status";
	$result = $db->get_rows($sql);
	foreach($result as $r)
	{
		$disbursements[strtolower($r['status'])]['count'] = $r['count'];
		$disbursements[strtolower($r['status'])]['amount'] = $r['amount'];
	}
	
	$sql = "SELECT SUM(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0 )) FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.date BETWEEN '$opening_date' AND '$closing_date' AND ap.deleted = 0";
	//echo $sql;
	$osp = $db->get_first($sql);

	$sql = "SELECT SUM(ps.interest) as total_interest_payable, SUM(ps.late_interest) as total_late_interest_payable, SUM(ps.late_fee) as total_late_fee_payable, SUM(ps.legal_fee+ps.contract_variation_fee+ps.cheque_dishonour_fee+ps.termination_fee+ps.late_fee) as total_permit_fee_payable FROM payment_schedule ps LEFT JOIN disbursements d ON ps.disbursement_id = d.id WHERE d.date BETWEEN '$opening_date' AND '$closing_date' AND ps.skip = '0' AND ps.deleted = 0";
	$ps_data = $db->get_first_row($sql);
	//print_r($ps_data);

	$sql = "SELECT d.id FROM disbursements d LEFT JOIN applications a ON a.id = d.application_id WHERE d.date BETWEEN '$opening_date' AND '$closing_date' AND a.deleted = 0";
	$result = $db->get_rows($sql);
	foreach($result as $r)
	{
		$due = calculate_due($r['id'], $closing_date);
		//don't add negatives for LI/I
		$arf['principal'] += $due['principal'];
		$arf['full_os_principal'] += $due['full_os_principal'];
		$arf['interest'] += $due['interest'] > 0 ? $due['interest'] : 0;
		$arf['compound_interest'] += $due['compound_interest'];
		$arf['interest_growth'] += $due['interest_growth'];
		$arf['late_fee'] += $due['late_fee'];
		$arf['late_interest'] += $due['late_interest'] > 0 ? $due['late_interest'] : 0;
		$arf['contract_variation_fee'] += $due['contract_variation_fee'];
		$arf['closing_total'] += $due['closing_total'];
		// print_r($due);
		// die();
	}

	$data = compact('disbursements', 'disbursements_secured', 'disbursements_unsecured', 'osp', 'arf');
	$data = array_merge($data, $ps_data);
	// print_r($data);
	// die();
	return $data;
}


function quarter_date_generator($year, $quarter)
{
	if($quarter == 1)
	{
		$opening_date = "$year-01-01";
		$closing_date = "$year-03-31"; 
		$second_month_opening_date = "$year-02-01";
		$third_month_opening_date = "$year-03-01";
		$last_month = "03";
		
		$quarter_text = "1ST";
		$month_labels = array('January', 'February', 'March');
	}
	else if($quarter == 2) 
	{ 
		$opening_date = "$year-04-01";
		$closing_date = "$year-06-30"; 
		$second_month_opening_date = "$year-05-01";
		$third_month_opening_date = "$year-06-01";
		$last_month = "06";
		
		$quarter_text = "2ND";
		$month_labels = array('April', 'May', 'June');
	}
	else if($quarter == 3) 
	{
		$opening_date = "$year-07-01";
		$closing_date = "$year-09-30"; 
		$second_month_opening_date = "$year-08-01";
		$third_month_opening_date = "$year-09-01";
		$last_month = "09";
		
		$quarter_text = "3RD";
		$month_labels = array('July', 'August', 'September');
	}
	else if($quarter == 4) 
	{
		$opening_date = "$year-10-01";
		$closing_date = "$year-12-31"; 
		$second_month_opening_date = "$year-11-01";
		$third_month_opening_date = "$year-12-01";
		$last_month = "12";
		
		$quarter_text = "4TH";
		$month_labels = array('October', 'November', 'December');
	}

	return compact('opening_date', 'closing_date', 'second_month_opening_date', 'third_month_opening_date', 'last_month', 'quarter_text', 'month_labels');
}

function get_todays_applications()
{
	$db = load_class('database');
	return $db->get_array("SELECT id FROM applications WHERE date = CURDATE()");
}

function get_todays_repayments()
{
	$db = load_class('database');
	return $db->get_array("SELECT id FROM repayments WHERE date = CURDATE()");
}

function get_application_mlcb_submission_status($application_id)
{
	$db = load_class('database');
	$db_application_id = $db->mres($application_id);
	return $db->get_first("SELECT dp_ref FROM dp_ref_log WHERE module = 'application' AND action = 'loan_application' AND reference_id = '{$db_application_id}'");
}
function get_repayment_mlcb_submission_status($repayment_id)
{
	$db = load_class('database');
	$db_repayment_id = $db->mres($repayment_id);
	return $db->get_first("SELECT dp_ref FROM dp_ref_log WHERE module = 'repayment' AND action = 'loan_payment' AND reference_id = '{$db_repayment_id}'");
}

function get_account_number_from_application($application_id)
{
	$db = load_class('database');
	$db_application_id = $db->mres($application_id);
	return $db->get_first("SELECT account_number FROM applications WHERE id = '{$db_application_id}'");
}
function get_receipt_number_from_repayment($repayment_id)
{
	$db = load_class('database');
	$db_repayment_id = $db->mres($repayment_id);
	return $db->get_first("SELECT receipt_number FROM repayments WHERE id = '{$db_repayment_id}'");
}
function getCustomersByApplicationId($application_id)
{
	$db = load_class('database');
	$db_repayment_id = $db->mres($repayment_id);
	return $db->get_first("SELECT receipt_number FROM repayments WHERE id = '{$db_repayment_id}'");
}
function isdCodeList(){
return $array = array(
	'44' => 'UK (+44)',
	'1' => 'USA (+1)',
	'213' => 'Algeria (+213)',
	'376' => 'Andorra (+376)',
	'244' => 'Angola (+244)',
	'1264' => 'Anguilla (+1264)',
	'1268' => 'Antigua & Barbuda (+1268)',
	'54' => 'Argentina (+54)',
	'374' => 'Armenia (+374)',
	'297' => 'Aruba (+297)',
	'61' => 'Australia (+61)',
	'43' => 'Austria (+43)',
	'994' => 'Azerbaijan (+994)',
	'1242' => 'Bahamas (+1242)',
	'973' => 'Bahrain (+973)',
	'880' => 'Bangladesh (+880)',
	'1246' => 'Barbados (+1246)',
	'375' => 'Belarus (+375)',
	'32' => 'Belgium (+32)',
	'501' => 'Belize (+501)',
	'229' => 'Benin (+229)',
	'1441' => 'Bermuda (+1441)',
	'975' => 'Bhutan (+975)',
	'591' => 'Bolivia (+591)',
	'387' => 'Bosnia Herzegovina (+387)',
	'267' => 'Botswana (+267)',
	'55' => 'Brazil (+55)',
	'673' => 'Brunei (+673)',
	'359' => 'Bulgaria (+359)',
	'226' => 'Burkina Faso (+226)',
	'257' => 'Burundi (+257)',
	'855' => 'Cambodia (+855)',
	'237' => 'Cameroon (+237)',
	'1' => 'Canada (+1)',
	'238' => 'Cape Verde Islands (+238)',
	'1345' => 'Cayman Islands (+1345)',
	'236' => 'Central African Republic (+236)',
	'56' => 'Chile (+56)',
	'86' => 'China (+86)',
	'57' => 'Colombia (+57)',
	'269' => 'Comoros (+269)',
	'242' => 'Congo (+242)',
	'682' => 'Cook Islands (+682)',
	'506' => 'Costa Rica (+506)',
	'385' => 'Croatia (+385)',
	'53' => 'Cuba (+53)',
	'90392' => 'Cyprus North (+90392)',
	'357' => 'Cyprus South (+357)',
	'42' => 'Czech Republic (+42)',
	'45' => 'Denmark (+45)',
	'253' => 'Djibouti (+253)',
	'1809' => 'Dominica (+1809)',
	'1809' => 'Dominican Republic (+1809)',
	'593' => 'Ecuador (+593)',
	'20' => 'Egypt (+20)',
	'503' => 'El Salvador (+503)',
	'240' => 'Equatorial Guinea (+240)',
	'291' => 'Eritrea (+291)',
	'372' => 'Estonia (+372)',
	'251' => 'Ethiopia (+251)',
	'500' => 'Falkland Islands (+500)',
	'298' => 'Faroe Islands (+298)',
	'679' => 'Fiji (+679)',
	'358' => 'Finland (+358)',
	'33' => 'France (+33)',
	'594' => 'French Guiana (+594)',
	'689' => 'French Polynesia (+689)',
	'241' => 'Gabon (+241)',
	'220' => 'Gambia (+220)',
	'7880' => 'Georgia (+7880)',
	'49' => 'Germany (+49)',
	'233' => 'Ghana (+233)',
	'350' => 'Gibraltar (+350)',
	'30' => 'Greece (+30)',
	'299' => 'Greenland (+299)',
	'1473' => 'Grenada (+1473)',
	'590' => 'Guadeloupe (+590)',
	'671' => 'Guam (+671)',
	'502' => 'Guatemala (+502)',
	'224' => 'Guinea (+224)',
	'245' => 'Guinea - Bissau (+245)',
	'592' => 'Guyana (+592)',
	'509' => 'Haiti (+509)',
	'504' => 'Honduras (+504)',
	'852' => 'Hong Kong (+852)',
	'36' => 'Hungary (+36)',
	'354' => 'Iceland (+354)',
	'91' => 'India (+91)',
	'62' => 'Indonesia (+62)',
	'98' => 'Iran (+98)',
	'964' => 'Iraq (+964)',
	'353' => 'Ireland (+353)',
	'972' => 'Israel (+972)',
	'39' => 'Italy (+39)',
	'1876' => 'Jamaica (+1876)',
	'81' => 'Japan (+81)',
	'962' => 'Jordan (+962)',
	'7' => 'Kazakhstan (+7)',
	'254' => 'Kenya (+254)',
	'686' => 'Kiribati (+686)',
	'850' => 'Korea North (+850)',
	'82' => 'Korea South (+82)',
	'965' => 'Kuwait (+965)',
	'996' => 'Kyrgyzstan (+996)',
	'856' => 'Laos (+856)',
	'371' => 'Latvia (+371)',
	'961' => 'Lebanon (+961)',
	'266' => 'Lesotho (+266)',
	'231' => 'Liberia (+231)',
	'218' => 'Libya (+218)',
	'417' => 'Liechtenstein (+417)',
	'370' => 'Lithuania (+370)',
	'352' => 'Luxembourg (+352)',
	'853' => 'Macao (+853)',
	'389' => 'Macedonia (+389)',
	'261' => 'Madagascar (+261)',
	'265' => 'Malawi (+265)',
	'60' => 'Malaysia (+60)',
	'960' => 'Maldives (+960)',
	'223' => 'Mali (+223)',
	'356' => 'Malta (+356)',
	'692' => 'Marshall Islands (+692)',
	'596' => 'Martinique (+596)',
	'222' => 'Mauritania (+222)',
	'269' => 'Mayotte (+269)',
	'52' => 'Mexico (+52)',
	'691' => 'Micronesia (+691)',
	'373' => 'Moldova (+373)',
	'377' => 'Monaco (+377)',
	'976' => 'Mongolia (+976)',
	'1664' => 'Montserrat (+1664)',
	'212' => 'Morocco (+212)',
	'258' => 'Mozambique (+258)',
	'95' => 'Myanmar (+95)',
	'264' => 'Namibia (+264)',
	'674' => 'Nauru (+674)',
	'977' => 'Nepal (+977)',
	'31' => 'Netherlands (+31)',
	'687' => 'New Caledonia (+687)',
	'64' => 'New Zealand (+64)',
	'505' => 'Nicaragua (+505)',
	'227' => 'Niger (+227)',
	'234' => 'Nigeria (+234)',
	'683' => 'Niue (+683)',
	'672' => 'Norfolk Islands (+672)',
	'670' => 'Northern Marianas (+670)',
	'47' => 'Norway (+47)',
	'968' => 'Oman (+968)',
	'680' => 'Palau (+680)',
	'507' => 'Panama (+507)',
	'675' => 'Papua New Guinea (+675)',
	'595' => 'Paraguay (+595)',
	'51' => 'Peru (+51)',
	'63' => 'Philippines (+63)',
	'48' => 'Poland (+48)',
	'351' => 'Portugal (+351)',
	'1787' => 'Puerto Rico (+1787)',
	'974' => 'Qatar (+974)',
	'262' => 'Reunion (+262)',
	'40' => 'Romania (+40)',
	'7' => 'Russia (+7)',
	'250' => 'Rwanda (+250)',
	'378' => 'San Marino (+378)',
	'239' => 'Sao Tome & Principe (+239)',
	'966' => 'Saudi Arabia (+966)',
	'221' => 'Senegal (+221)',
	'381' => 'Serbia (+381)',
	'248' => 'Seychelles (+248)',
	'232' => 'Sierra Leone (+232)',
	'65' => 'Singapore (+65)',
	'421' => 'Slovak Republic (+421)',
	'386' => 'Slovenia (+386)',
	'677' => 'Solomon Islands (+677)',
	'252' => 'Somalia (+252)',
	'27' => 'South Africa (+27)',
	'34' => 'Spain (+34)',
	'94' => 'Sri Lanka (+94)',
	'290' => 'St. Helena (+290)',
	'1869' => 'St. Kitts (+1869)',
	'1758' => 'St. Lucia (+1758)',
	'249' => 'Sudan (+249)',
	'597' => 'Suriname (+597)',
	'268' => 'Swaziland (+268)',
	'46' => 'Sweden (+46)',
	'41' => 'Switzerland (+41)',
	'963' => 'Syria (+963)',
	'886' => 'Taiwan (+886)',
	'7' => 'Tajikstan (+7)',
	'66' => 'Thailand (+66)',
	'228' => 'Togo (+228)',
	'676' => 'Tonga (+676)',
	'1868' => 'Trinidad & Tobago (+1868)',
	'216' => 'Tunisia (+216)',
	'90' => 'Turkey (+90)',
	'7' => 'Turkmenistan (+7)',
	'993' => 'Turkmenistan (+993)',
	'1649' => 'Turks & Caicos Islands (+1649)',
	'688' => 'Tuvalu (+688)',
	'256' => 'Uganda (+256)',
	'380' => 'Ukraine (+380)',
	'971' => 'United Arab Emirates (+971)',
	'598' => 'Uruguay (+598)',
	'7' => 'Uzbekistan (+7)',
	'678' => 'Vanuatu (+678)',
	'379' => 'Vatican City (+379)',
	'58' => 'Venezuela (+58)',
	'84' => 'Vietnam (+84)',
	'84' => 'Virgin Islands - British (+1284)',
	'84' => 'Virgin Islands - US (+1340)',
	'681' => 'Wallis & Futuna (+681)',
	'969' => 'Yemen (North)(+969)',
	'967' => 'Yemen (South)(+967)',
	'260' => 'Zambia (+260)',
	'263' => 'Zimbabwe (+263)',
);
}
function day_diff($date1, $date2){
	$datetime1 = date_create($date1);
	$datetime2 = date_create($date2);
	$interval = date_diff($datetime1, $datetime2);
	return $interval;
}
function get_active_smtp(){
	$db = load_class('database');
	$default_email_profile=get_option('default_email_profile');
	if(!empty($default_email_profile)){
		$smtp_servers = $db->get_first("SELECT vt_smtp_servers.host FROM vt_email_profiles join vt_smtp_servers on vt_email_profiles.smtp_server_id=vt_smtp_servers.id WHERE vt_email_profiles.id = '$default_email_profile'");
		return $smtp_servers;
	}else{
		return '';
	}

}