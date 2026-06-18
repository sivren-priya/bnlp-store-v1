<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	Patches Custom Controller
	
*/
class patch extends Controller
{
	function __construct()
	{
		parent::Controller();
	}

	function migrated_dupe_borrower_fix()
	{
		//get all dupe uids
		$result = $this->db->query("SELECT id, replace(trim(name), '  ', ' ') as name, trim(uid) as uid, count(id) FROM borrowers group by uid having count(id) > 1");
		if(mysqli_num_rows($result) > 0)
		{
			//loop over all the uids
			while($r = mysqli_fetch_assoc($result))
			{
				$uid = $r['uid'];
				$earliest_borrower_id = $r['id'];
				$earliest_borrower_name = $r['name'];
				//if name is exactly same
				//look for loans belonging to other borrower entries of that UID
				$check_name_also = "AND replace(trim(name), '  ', ' ') = '$earliest_borrower_name'";
				$result2 = $this->db->query("SELECT id, uid, name FROM borrowers WHERE uid = '$uid' AND id != '$earliest_borrower_id'");
				if(mysqli_num_rows($result2) > 0)
				{
					while($r2 = mysqli_fetch_assoc($result2))
					{
						//run patch on those loans
						$this->db->query("UPDATE applications SET borrower_id = '$earliest_borrower_id' WHERE borrower_id = '{$r2['id']}'");
						$this->db->query("UPDATE applications SET new_surety_id = '$earliest_borrower_id' WHERE new_surety_id = '{$r2['id']}'");
						$this->db->query("UPDATE vouchers SET ledger_id = (SELECT ledger_id FROM borrowers WHERE id = '$earliest_borrower_id') WHERE borrower_id = '{$r2['id']}' AND ledger_id = (SELECT ledger_id FROM borrowers WHERE id = '{$r2['id']}')");
						$this->db->query("UPDATE vouchers SET book_ledger_id = (SELECT ledger_id FROM borrowers WHERE id = '$earliest_borrower_id') WHERE borrower_id = '{$r2['id']}' AND book_ledger_id = (SELECT ledger_id FROM borrowers WHERE id = '{$r2['id']}')");
						$this->db->query("UPDATE vouchers SET borrower_id = '$earliest_borrower_id' WHERE borrower_id = '{$r2['id']}'");

						echo "Customer id <br/>{$r2['id']} - {$r2['uid']} - {$r2['name']} mapped to <br />$earliest_borrower_id - $uid - $earliest_borrower_name<br /><br />";
					}
				}
			}
		}
	}
	
	function sbc_create_installments()
	{
		set_time_limit(0);
		ini_set('memory_limit','256M');
		
		//delete from payment_schedule where disbursement_id <= 3452
		$sql = "
				SELECT ap.id as application_id, d.id as disbursement_id, d.date, d.amount, d.first_payment_date, d.account_number, tf.name as payment_frequency, tf.ratio as eir_payment_frequency, icm.name as interest_calculation_method, d.installment_count, tf1.name as interest_frequency, d.interest_rate
				FROM disbursements d 
				LEFT JOIN applications ap ON d.application_id = ap.id 
				LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id 
				LEFT JOIN time_frequencies tf1 ON d.interest_frequency_id = tf1.id 
				LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id
				
				where (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0) = 0 AND d.installment_count > 0 
				order by d.installment_count DESC
				";
//WHERE (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id) = 0
//ORDER BY d.id LIMIT 500
		//WHERE d.id <= 3452
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				echo $r['disbursement_id']." - {$r['interest_calculation_method']} - {$r['installment_count']} installments<br />";
				
				/*deprecated 08062016
				//used for eir/irr
				$flows = array();
				$flows[] = $r['amount']*-1;
				*/

				if($r['payment_frequency'] == "annually")
				{
					$payment_frequency = 1/1; //In years
					$ps_interval = "1 year";
				}
				else if($r['payment_frequency'] == "bi-weekly")
				{
					$payment_frequency = 1/26; //In years
					$ps_interval = "2 week";
				}
				else if($r['payment_frequency'] == "daily")
				{
					$payment_frequency = 1/365; //In years
					$ps_interval = "1 day";
				}
				else if($r['payment_frequency'] == "monthly")
				{
					$payment_frequency = 1/12; //In years
					$ps_interval = "1 month";
				}
				else if($r['payment_frequency'] == "weekly")
				{
					$payment_frequency = 1/52; //In years
					$ps_interval = "1 week";
				}
				else
				{
					echo $ps_interval."<br />";
					continue;
				}
				
				if($r['interest_frequency'] == "annually") $interest_frequency = 1/1; //In years
				if($r['interest_frequency'] == "bi-weekly") $interest_frequency = 1/26; //In years
				if($r['interest_frequency'] == "daily") $interest_frequency = 1/365; //In years
				if($r['interest_frequency'] == "monthly") $interest_frequency = 1/12; //In years
				if($r['interest_frequency'] == "weekly") $interest_frequency = 1/52; //In years

				if($r['interest_calculation_method'] == "Compound Interest")
				{
					//this is actually reducing interest and not compound interest
					$pro_rated_interest_rate = $r['interest_rate']*(1/$interest_frequency)*$payment_frequency;
					// echo "Pro: ".$pro_rated_interest_rate."<br />";
					//needed when pay and int freqs are different. If they are same this wont do anything.
					$interest_rate = $pro_rated_interest_rate;
					$annuity = round((1-1/(pow((1+$interest_rate/100), $r['installment_count']))) / ($interest_rate/100), 4);
					// echo "Annuity: ".$annuity."<br />";
					
					//this below is the installment amount
					$compound_installment = round($r['amount']/$annuity, 2);
					$os_principal = $r['amount'];

					for($i = 0; $i < $r['installment_count']; $i++)
					{
						$compound_interest = round($os_principal*$interest_rate/100, 2);
						$compound_principal = round(($compound_installment - $compound_interest), 2);
						$os_principal -= $compound_principal;
						
						//last installment
						if($i == $r['installment_count']-1)
							$compound_principal = round(($compound_principal + $os_principal), 2);

						$emi = round($compound_principal + $compound_interest, 2);
						
						// $("input[name='payment_schedule1_principal[]']").eq($i).val($compound_principal);
						// $("input[name='payment_schedule1_interest[]']").eq($i).val($compound_interest);

						$sql = "INSERT INTO payment_schedule(date, application_id, disbursement_id, principal, interest, amount) 
						VALUES('{$r['first_payment_date']}' + interval $i * $ps_interval, '{$r['application_id']}', '{$r['disbursement_id']}', '$compound_principal', '$compound_interest', '$emi')";
						
						$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());
					}
				}
				else
				{
					if($r['interest_calculation_method'] == "Rest" || $r['interest_calculation_method'] == "Rest Schedule") $principal = 0;
					else if($r['interest_calculation_method'] == "Simple Interest") $principal = round($r['amount']/$r['installment_count'], 2);
					
					$term_interest = $r['amount']*$r['interest_rate']/100; //Generally Annual Interest. If Principal = 5000, R = 10% monthly then I = Rs.500 monthly
					$total_interest = ($term_interest * $payment_frequency * $r['installment_count'] / $interest_frequency); // 500 * 1(yearly) / (1/12) = 12000
					$emi_interest = round($total_interest / $r['installment_count'], 2);
					
					for($i = 0; $i < $r['installment_count']; $i++)
					{
						if($i == $r['installment_count'] - 1)
						{
							if($r['interest_calculation_method'] == "Rest" || $r['interest_calculation_method'] == "Rest Schedule") $principal = $r['amount'];
							else if($r['interest_calculation_method'] == "Simple Interest") $principal = $r['amount'] - ($r['installment_count']-1)*$principal;
							
							$emi_interest = $total_interest - ($r['installment_count']-1)*$emi_interest;
						}
						
						$emi = round($principal + $emi_interest, 2);

						//deprecated 08062016
						// $flows[] = $emi;
						
						$sql = "INSERT INTO payment_schedule(date, application_id, disbursement_id, principal, interest, amount) 
						VALUES('{$r['first_payment_date']}' + interval $i * $ps_interval, '{$r['application_id']}', '{$r['disbursement_id']}', '$principal', '$emi_interest', '$emi')";
						
						$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());
					}
				}
				
				
				
				/*deprecated 08062016
				//EIR and PIR calculation
				if(strtotime($r['date']) >= strtotime("2012-06-01") && false)
				{
					$array = $this->calculate_eir($flows, $r['eir_payment_frequency']);
					//print_r($array);
					$sql = "UPDATE disbursements SET eir = '{$array['eir_rounded']}', irr = '{$array['irr_rounded']}' WHERE id = '{$r['disbursement_id']}'";
					//echo $sql;
					$this->db->query($sql) or die($sql);
				}
				*/
			}
		}
		else
		{
			die("no entries found - $sql");
		}
		
		//UPDATE disbursements SET interest_calculation_method_id = '3' WHERE interest_calculation_method_id = '2';
	}
	
	function irr($flows, $seed)
	{
		set_time_limit(0);
		ini_set('memory_limit','2048M');
		
		$steps = count($flows);
		$fx = 0;
		$fx1 = 0;
		foreach($flows as $k=>$v)
		{
			$fx += $v*pow((1+$seed), ($steps-$k));
			//echo $v."*".(1+$seed)."^".($steps-$k)." = ".($v*pow((1+$seed), ($steps-$k)))."<br />";
			$fx1 += ($steps-$k)*$v*pow((1+$seed), ($steps-$k-1));
			//echo ($steps-$i)*$flows[$i]."*"."(".(1+$seed).")^(".($steps-$i-1).")"."<br />";
		}
		//echo "FX: " . $fx . " FX1: " . $fx1 . "<br />";
		$distraction = $fx/$fx1;
		//echo "distraction: $distraction<br />";
		$seed1 = $seed - $distraction;
		if($fx/$fx1 > 0.000001 || $fx/$fx1 < 0)
		{
			//echo "again: $seed1 <br />";
			if($seed1 < 0)
				return $this->irr($flows, rand(0, 100)/100);
			else
				return $this->irr($flows, $seed1);
		}
		else
		{
			//echo "Done: $distraction";
			return $seed;
		}
	}

	function calculate_eir($flows, $payment_frequency)
	{
		$irr = $this->irr($flows, 0.1);
		$irr_rounded = round($irr*100, 2);
		
		$eir = pow((1+$irr), $payment_frequency)-1;
		$eir_rounded = round($eir*100, 2);
		
		$return['eir'] = $eir;
		$return['irr'] = $irr;
		$return['eir_rounded'] = $eir_rounded;
		$return['irr_rounded'] = $irr_rounded;
		
		return $return;
	}
	
	function generate_eir($accounts = '', $limit = '', $return = false)
	{
		set_time_limit(0);
		ini_set('memory_limit','2048M');

		if($limit) $limit_clause = "LIMIT $limit";
		if($accounts == 'all')
		{
			$sql = "
					SELECT ap.id as application_id, d.id as disbursement_id, d.date, d.amount, d.first_payment_date, d.account_number, tf.name as payment_frequency, tf.ratio as eir_payment_frequency, icm.name as interest_calculation_method, d.installment_count, tf1.name as interest_frequency, d.interest_rate
					FROM disbursements d 
					LEFT JOIN applications ap ON d.application_id = ap.id 
					LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id 
					LEFT JOIN time_frequencies tf1 ON d.interest_frequency_id = tf1.id 
					LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id
					
					where d.date >= '2012-06-01' and d.date <= '2015-09-30' and d.eir <= 0 AND d.installment_count > 0 AND icm.name IS NOT NULL
					ORDER BY rand()
					";
		}
		else if($accounts == "capped")
		{
			$accounts = $this->db->mres($accounts);
			$sql = "
					 SELECT ap.id as application_id, d.id as disbursement_id, d.date, d.amount, d.first_payment_date, d.account_number, tf.name as payment_frequency, tf.ratio as eir_payment_frequency, icm.name as interest_calculation_method, d.installment_count, tf1.name as interest_frequency, d.interest_rate
					FROM disbursements d 
					LEFT JOIN applications ap ON d.application_id = ap.id 
					LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id 
					LEFT JOIN time_frequencies tf1 ON d.interest_frequency_id = tf1.id 
					LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id
					
					where d.date >= '2012-06-01' AND ((eir%0.0000009 = 0 AND round(eir)%100=0) OR (eir%100 = 0)) AND eir >= 1000
					ORDER BY rand() $limit_clause
			";
		}
		else
		{
			$accounts = $this->db->mres($accounts);
			$sql = "
					SELECT ap.id as application_id, d.id as disbursement_id, d.date, d.amount, d.first_payment_date, d.account_number, tf.name as payment_frequency, tf.ratio as eir_payment_frequency, icm.name as interest_calculation_method, d.installment_count, tf1.name as interest_frequency, d.interest_rate
					FROM disbursements d 
					LEFT JOIN applications ap ON d.application_id = ap.id 
					LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id 
					LEFT JOIN time_frequencies tf1 ON d.interest_frequency_id = tf1.id 
					LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id
					
					where d.date >= '2012-06-01' and d.id='$accounts'
			";
		}
		if($sql)
		{
			$result = $this->db->query($sql) or die($sql);
			if(mysqli_num_rows($result) > 0)
			{
				while($r = mysqli_fetch_assoc($result))
				{
					$flows = array();
					$flows[] = $r['amount']*-1;

					$payment_frequency = 0;
					$interest_frequency = 0;
				
					if($r['interest_calculation_method'] == "Rest" || $r['interest_calculation_method'] == "Rest Schedule") $principal = 0;
					else if($r['interest_calculation_method'] == "Simple Interest") $principal = round($r['amount']/$r['installment_count'], 2);
					
					if($r['payment_frequency'] == "annually")
					{
						$payment_frequency = 1/1; //In years
						$ps_interval = "1 year";
					}
					if($r['payment_frequency'] == "bi-weekly")
					{
						$payment_frequency = 1/26; //In years
						$ps_interval = "2 week";
					}
					if($r['payment_frequency'] == "daily")
					{
						$payment_frequency = 1/365; //In years
						$ps_interval = "1 day";
					}
					if($r['payment_frequency'] == "monthly")
					{
						$payment_frequency = 1/12; //In years
						$ps_interval = "1 month";
					}
					if($r['payment_frequency'] == "weekly")
					{
						$payment_frequency = 1/52; //In years
						$ps_interval = "1 week";
					}
				
					if($r['interest_frequency'] == "annually") $interest_frequency = 1/1; //In years
					if($r['interest_frequency'] == "bi-weekly") $interest_frequency = 1/26; //In years
					if($r['interest_frequency'] == "daily") $interest_frequency = 1/365; //In years
					if($r['interest_frequency'] == "monthly") $interest_frequency = 1/12; //In years
					if($r['interest_frequency'] == "weekly") $interest_frequency = 1/52; //In years
				
					$term_interest = $r['amount']*$r['interest_rate']/100; //Generally Annual Interest. If Principal = 5000, R = 10% monthly then I = Rs.500 monthly
					$total_interest = ($term_interest * $payment_frequency * $r['installment_count'] / $interest_frequency); // 500 * 1(yearly) / (1/12) = 12000
					$emi_interest = round($total_interest / $r['installment_count'], 2);
				
					for($i = 0; $i < $r['installment_count']; $i++)
					{
						if($i == $r['installment_count'] - 1)
						{
							if($r['interest_calculation_method'] == "Rest" || $r['interest_calculation_method'] == "Rest Schedule") $principal = $r['amount'];
							else if($r['interest_calculation_method'] == "Simple Interest") $principal = $r['amount'] - ($r['installment_count']-1)*$principal;
						
							$emi_interest = $total_interest - ($r['installment_count']-1)*$emi_interest;
						}
					
						$emi = round($principal + $emi_interest, 2);
						$flows[] = $emi;
					
					}
			
					if(strtotime($r['date']) >= strtotime("2012-06-01"))
					{
						$array = $this->calculate_eir($flows, $r['eir_payment_frequency']);
						if($return) 
						{
							return $array;
						}
						$sql = "UPDATE disbursements SET eir = '{$array['eir_rounded']}', irr = '{$array['irr_rounded']}' WHERE id = '{$r['disbursement_id']}'";
						$log_edit_url = site_url("application_june/edit?id={$r['application_id']}");
						echo "{$r['disbursement_id']} - ICM: {$r['interest_calculation_method']} - <a href=\"$log_edit_url\">{$r['account_number']}</a> - IRR: {$array['irr_rounded']}({$array['irr']}) EIR: {$array['eir_rounded']}({$array['eir']})<br />";
						$this->db->query($sql) or die($sql);
					}
				}
			}
		}
		else
		{
			die("No accounts found - $sql");
		}
	}

	function generate_eir_from_ps($accounts = '', $limit = '', $return = false)
	{
		set_time_limit(0);
		ini_set('memory_limit','2048M');

		if($limit) $limit_clause = "LIMIT $limit";
		if($accounts == 'all')
		{
			$sql = "
					SELECT ap.id as application_id, d.id as disbursement_id, d.date, d.amount, d.first_payment_date, d.account_number, tf.name as payment_frequency, tf.ratio as eir_payment_frequency, icm.name as interest_calculation_method, d.installment_count, tf1.name as interest_frequency, d.interest_rate
					FROM disbursements d 
					LEFT JOIN applications ap ON d.application_id = ap.id 
					LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id 
					LEFT JOIN time_frequencies tf1 ON d.interest_frequency_id = tf1.id 
					LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id
					
					where d.date >= '2012-06-01' and d.eir <= 0 AND d.installment_count > 0 
					ORDER BY rand()
					";
		}
		else if($accounts == "capped")
		{
			$accounts = $this->db->mres($accounts);
			$sql = "
					 SELECT ap.id as application_id, d.id as disbursement_id, d.date, d.amount, d.first_payment_date, d.account_number, tf.name as payment_frequency, tf.ratio as eir_payment_frequency, icm.name as interest_calculation_method, d.installment_count, tf1.name as interest_frequency, d.interest_rate
					FROM disbursements d 
					LEFT JOIN applications ap ON d.application_id = ap.id 
					LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id 
					LEFT JOIN time_frequencies tf1 ON d.interest_frequency_id = tf1.id 
					LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id
					
					where d.date >= '2012-06-01' AND ((eir%0.0000009 = 0 AND round(eir)%100=0) OR (eir%100 = 0)) AND eir >= 1000
					ORDER BY rand() $limit_clause
			";
		}
		else
		{
			$accounts = $this->db->mres($accounts);
			$sql = "
					SELECT ap.id as application_id, d.id as disbursement_id, d.date, d.amount, d.first_payment_date, d.account_number, tf.name as payment_frequency, tf.ratio as eir_payment_frequency, icm.name as interest_calculation_method, d.installment_count, tf1.name as interest_frequency, d.interest_rate
					FROM disbursements d 
					LEFT JOIN applications ap ON d.application_id = ap.id 
					LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id 
					LEFT JOIN time_frequencies tf1 ON d.interest_frequency_id = tf1.id 
					LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id
					
					where d.date >= '2012-06-01' and d.id='$accounts'
			";
		}
		//die($sql);
		if($sql)
		{
			$result = $this->db->query($sql) or die($sql);
			if(mysqli_num_rows($result) > 0)
			{
				while($r = mysqli_fetch_assoc($result))
				{
					$flows = array();
					$flows[] = $r['amount']*-1;

					$payment_frequency = 0;
					
					if($r['payment_frequency'] == "annually")
					{
						$payment_frequency = 1/1; //In years
						$ps_interval = "1 year";
					}
					if($r['payment_frequency'] == "bi-weekly")
					{
						$payment_frequency = 1/26; //In years
						$ps_interval = "2 week";
					}
					if($r['payment_frequency'] == "daily")
					{
						$payment_frequency = 1/365; //In years
						$ps_interval = "1 day";
					}
					if($r['payment_frequency'] == "monthly")
					{
						$payment_frequency = 1/12; //In years
						$ps_interval = "1 month";
					}
					if($r['payment_frequency'] == "weekly")
					{
						$payment_frequency = 1/52; //In years
						$ps_interval = "1 week";
					}

					$ps_sql = "SELECT principal+interest as emi FROM payment_schedule WHERE disbursement_id = '{$r['disbursement_id']}' AND skip = '0' AND deleted = 0";
					//die($ps_sql);
					$ps_result = $this->db->query($ps_sql);
					if(mysqli_num_rows($ps_result) > 0)
					{
						while($rr = mysqli_fetch_assoc($ps_result))
						{
							$emi = round($rr['emi'], 2);
							$flows[] = $emi;
						}
					}
					//echo $r['date'];
					if(strtotime($r['date']) >= strtotime("2012-06-01"))
					{
						//echo "yo";
						$array = $this->calculate_eir($flows, $r['eir_payment_frequency']);
						if($return) 
						{
							return $array;
						}
						$sql = "UPDATE disbursements SET eir = '{$array['eir_rounded']}', irr = '{$array['irr_rounded']}' WHERE id = '{$r['disbursement_id']}'";
						$log_edit_url = site_url("application_june/edit?id={$r['application_id']}");
						echo "{$r['disbursement_id']} - ICM: {$r['interest_calculation_method']} - <a href=\"$log_edit_url\">{$r['account_number']}</a> - IRR: {$array['irr_rounded']}({$array['irr']}) EIR: {$array['eir_rounded']}({$array['eir']})<br />";
						$this->db->query($sql) or die($sql);
					}
				}
			}
		}
		else
		{
			die("No accounts found - $sql");
		}
	}
	
	function pgm_declare_bad_debts()
	{
		$array = array(
			'2403/2011' => '18-Apr-12', 
			'2786/2011' => '18-Apr-12', 
			'2627/2011' => '18-Apr-12', 
			'2673/2011' => '18-Apr-12', 
			'2943/2011' => '18-Apr-12', 
			'2056/2011' => '18-Apr-12', 
			'1582/2011' => '18-Apr-12', 
			'093/2011' => '18-Apr-12', 
			'2388/2011' => '18-Apr-12', 
			'3122/2011' => '18-Apr-12', 
			'1799/2011' => '18-Apr-12', 
			'2300/2011' => '18-Apr-12', 
			'2949/2011' => '18-Apr-12', 
			'090/2011' => '18-Apr-12', 
			'3070/2011' => '18-Apr-12', 
			'3220/2011' => '18-Apr-12', 
			'675/2011' => '18-Apr-12', 
			'2051/2011' => '18-Apr-12', 
			'2885/2011' => '18-Apr-12', 
			'2906/2011' => '18-Apr-12', 
			'3078/2011' => '18-Apr-12', 
			'2761/2011' => '18-Apr-12', 
			'2988/2011' => '18-Apr-12', 
			'2999/2011' => '18-Apr-12', 
			'3178/2011' => '18-Apr-12', 
			'3113/2011' => '18-Apr-12', 
			'3438/2011' => '18-Apr-12', 
			'2937/2011' => '18-Apr-12', 
			'2134/2011' => '18-Apr-12', 
			'3344/2011' => '18-Apr-12', 
			'2899/2011' => '18-Apr-12', 
			'2180/2011' => '18-Apr-12', 
			'1496/2011' => '18-Apr-12', 
			'1542/2011' => '18-Apr-12', 
			'2062/2011' => '18-Apr-12', 
			'1578/2011' => '18-Apr-12', 
			'2255/2011' => '18-Apr-12', 
			'1758/2011' => '18-Apr-12', 
			'2341/2011' => '18-Apr-12', 
			'2177/2011' => '18-Apr-12', 
			'2407/2011' => '18-Apr-12', 
			'2443/2011' => '18-Apr-12', 
			'2294/2011' => '18-Apr-12', 
			'2545/2011' => '18-Apr-12', 
			'1313/2011' => '18-Apr-12', 
			'2391/2011' => '18-Apr-12', 
			'2408/2011' => '18-Apr-12', 
			'643/2011' => '18-Apr-12', 
			'1263/2011' => '18-Apr-12', 
			'1420/2011' => '18-Apr-12', 
			'2017/2011' => '18-Apr-12', 
			'2432/2011' => '18-Apr-12', 
			'2353/2011' => '18-Apr-12', 
			'2381/2011' => '18-Apr-12', 
			'2083/2011' => '18-Apr-12', 
			'1844/2011' => '18-Apr-12', 
			'2222/2011' => '18-Apr-12', 
			'2826/2011' => '18-Apr-12', 
			'2093/2011' => '18-Apr-12', 
			'2675/2011' => '18-Apr-12', 
			'138/2011' => '18-Apr-12', 
			'957/2011' => '18-Apr-12', 
			'2879/2011' => '18-Apr-12', 
			'935/2011' => '18-Apr-12', 
			'1133/2011' => '18-Apr-12', 
			'1311/2011' => '18-Apr-12', 
			'1472/2011' => '18-Apr-12', 
			'434/2011' => '18-Apr-12', 
			'793/2011' => '18-Apr-12', 
			'1036/2011' => '18-Apr-12', 
			'1320/2011' => '18-Apr-12', 
			'1269/2011' => '18-Apr-12', 
			'1201/2011' => '18-Apr-12', 
			'1665/2011' => '18-Apr-12', 
			'1348/2011' => '18-Apr-12', 
			'316/2011' => '18-Apr-12', 
			'865/2011' => '18-Apr-12', 
			'1676/2011' => '18-Apr-12', 
			'1824/2011' => '18-Apr-12', 
			'1244/2011' => '18-Apr-12', 
			'1870/2011' => '18-Apr-12', 
			'198/2011' => '18-Apr-12', 
			'1921/2011' => '18-Apr-12', 
			'441/2011' => '18-Apr-12', 
			'1522/2011' => '18-Apr-12', 
			'1369/2011' => '18-Apr-12', 
			'1575/2011' => '18-Apr-12', 
			'1734/2011' => '18-Apr-12', 
			'414/2011' => '19-Apr-12', 
			'2570/2011' => '19-Apr-12', 
			'2748/2011' => '19-Apr-12', 
			'1166/2011' => '19-Apr-12', 
			'1235/2011' => '19-Apr-12', 
			'2020/2011' => '19-Apr-12', 
			'2094/2011' => '19-Apr-12', 
			'2550/2011' => '19-Apr-12', 
			'2426/2011' => '19-Apr-12', 
			'2120/2011' => '19-Apr-12', 
			'197/2011' => '19-Apr-12', 
			'1802/2011' => '19-Apr-12', 
			'2841/2011' => '19-Apr-12', 
			'2200/2011' => '19-Apr-12', 
			'2418/2011' => '19-Apr-12', 
			'1096/2011' => '19-Apr-12', 
			'958/2011' => '19-Apr-12', 
			'672/2011' => '19-Apr-12', 
			'1733/2011' => '19-Apr-12', 
			'2044/2011' => '19-Apr-12', 
			'2583/2011' => '19-Apr-12', 
			'1857/2011' => '19-Apr-12', 
			'335/2011' => '19-Apr-12', 
			'1134/2011' => '19-Apr-12', 
			'1279/2011' => '19-Apr-12', 
			'3173/2011' => '19-Apr-12', 
			'1625/2011' => '19-Apr-12', 
			'3006/2011' => '19-Apr-12', 
			'3200/2011' => '19-Apr-12', 
			'2034/2011' => '19-Apr-12', 
			'3069/2011' => '19-Apr-12', 
			'3217/2011' => '19-Apr-12', 
			'1272/2011' => '19-Apr-12', 
			'2928/2011' => '19-Apr-12', 
			'2917/2011' => '19-Apr-12', 
			'1267/2011' => '19-Apr-12', 
			'2911/2011' => '19-Apr-12', 
			'3276/2011' => '19-Apr-12', 
			'1374/2011' => '19-Apr-12', 
			'2794/2011' => '19-Apr-12', 
			'1248/2011' => '19-Apr-12', 
			'946/2011' => '19-Apr-12', 
			'1302/2011' => '19-Apr-12', 
			'2832/2011' => '19-Apr-12', 
			'1790/2011' => '19-Apr-12', 
			'3153/2011' => '19-Apr-12', 
			'1323/2011' => '19-Apr-12', 
			'2819/2011' => '19-Apr-12', 
			'2985/2011' => '19-Apr-12', 
			'2916/2011' => '19-Apr-12', 
			'2655/2011' => '19-Apr-12', 
			'1681/2011' => '19-Apr-12', 
			'2745/2011' => '19-Apr-12', 
			'1730/2011' => '19-Apr-12', 
			'3068/2011' => '19-Apr-12', 
			'2771/2011' => '19-Apr-12', 
			'2919/2011' => '19-Apr-12', 
			'2580/2011' => '19-Apr-12', 
			'1644/2011' => '19-Apr-12', 
			'2380/2011' => '19-Apr-12', 
			'1748/2011' => '19-Apr-12', 
			'3420/2011' => '19-Apr-12', 
			'1586/2011' => '19-Apr-12', 
			'2814/2011' => '19-Apr-12', 
			'3318/2011' => '19-Apr-12', 
			'1806/2011' => '19-Apr-12', 
			'2067/2011' => '19-Apr-12', 
			'3444/2011' => '19-Apr-12', 
			'3337/2011' => '19-Apr-12', 
			'2253/2011' => '19-Apr-12', 
			'3009/2011' => '19-Apr-12', 
			'2854/2011' => '19-Apr-12', 
			'3175/2011' => '19-Apr-12', 
			'3012/2011' => '19-Apr-12', 
			'1787/2011' => '19-Apr-12', 
			'1481/2011' => '19-Apr-12', 
			'2212/2011' => '19-Apr-12', 
			'2909/2011' => '19-Apr-12', 
			'2974/2011' => '19-Apr-12', 
			'2996/2011' => '19-Apr-12', 
			'2533/2011' => '19-Apr-12', 
			'462/2011' => '19-Apr-12', 
			'2194/2011' => '19-Apr-12', 
			'2890/2011' => '19-Apr-12', 
			'3551/2011' => '19-Apr-12', 
			'1745/2011' => '19-Apr-12', 
			'2806/2011' => '19-Apr-12', 
			'3116/2011' => '19-Apr-12', 
			'1295/2011' => '19-Apr-12', 
			'1691/2011' => '19-Apr-12', 
			'595/2011' => '19-Apr-12', 
			'1663/2011' => '19-Apr-12', 
			'1698/2011' => '19-Apr-12', 
			'952/2011' => '19-Apr-12', 
			'1860/2011' => '19-Apr-12', 
			'2264/2011' => '19-Apr-12', 
			'2003/2011' => '19-Apr-12', 
			'2349/2011' => '19-Apr-12', 
			'2337/2011' => '19-Apr-12', 
			'1746/2011' => '19-Apr-12', 
			'1031/2011' => '19-Apr-12', 
			'877/2011' => '19-Apr-12', 
			'1993/2011' => '19-Apr-12', 
			'2159/2011' => '19-Apr-12', 
			'803/2011' => '19-Apr-12', 
			'1397/2011' => '19-Apr-12', 
			'2053/2011' => '19-Apr-12', 
			'382/2011' => '19-Apr-12', 
			'481/2011' => '19-Apr-12', 
			'1731/2011' => '19-Apr-12', 
			'2452/2011' => '19-Apr-12', 
			'1417/2011' => '19-Apr-12', 
			'2313/2011' => '19-Apr-12', 
			'2345/2011' => '19-Apr-12', 
			'1715/2011' => '19-Apr-12', 
			'2369/2011' => '19-Apr-12', 
			'1654/2011' => '19-Apr-12', 
			'1363/2011' => '19-Apr-12', 
			'2421/2011' => '19-Apr-12', 
			'2008/2011' => '19-Apr-12', 
			'2578/2011' => '19-Apr-12', 
			'1411/2011' => '19-Apr-12', 
			'330/2011' => '19-Apr-12', 
			'2040/2011' => '19-Apr-12', 
			'1069/2011' => '19-Apr-12', 
			'178/2011' => '19-Apr-12', 
			'955/2011' => '19-Apr-12', 
			'1593/2011' => '19-Apr-12', 
			'2206/2011' => '19-Apr-12', 
			'2115/2011' => '19-Apr-12', 
			'2763/2011' => '19-Apr-12', 
			'2289/2011' => '19-Apr-12', 
			'1395/2011' => '19-Apr-12', 
			'2455/2011' => '19-Apr-12', 
			'2009/2011' => '19-Apr-12', 
			'2075/2011' => '19-Apr-12', 
			'2330/2011' => '19-Apr-12', 
			'2823/2011' => '19-Apr-12', 
			'976/2011' => '19-Apr-12', 
			'1404/2011' => '19-Apr-12', 
			'2333/2011' => '19-Apr-12', 
			'394/2011' => '19-Apr-12', 
			'1149/2011' => '19-Apr-12', 
			'1425/2011' => '19-Apr-12', 
			'1825/2011' => '19-Apr-12', 
			'533/2011' => '19-Apr-12', 
			'685/2011' => '19-Apr-12', 
			'626/2011' => '19-Apr-12', 
			'1109/2011' => '19-Apr-12', 
			'224/2011' => '19-Apr-12', 
			'918/2011' => '19-Apr-12', 
			'1137/2011' => '19-Apr-12', 
			'1443/2011' => '19-Apr-12', 
			'1312/2011' => '19-Apr-12', 
			'1158/2011' => '19-Apr-12', 
			'1468/2011' => '19-Apr-12', 
			'443/2011' => '19-Apr-12', 
			'304/2011' => '19-Apr-12', 
			'1510/2011' => '19-Apr-12', 
			'1140/2011' => '19-Apr-12', 
			'1287/2011' => '19-Apr-12', 
			'1218/2011' => '19-Apr-12', 
			'1048/2011' => '19-Apr-12', 
			'1649/2011' => '19-Apr-12', 
			'980/2011' => '19-Apr-12', 
			'1493/2011' => '19-Apr-12', 
			'1147/2011' => '19-Apr-12', 
			'1155/2011' => '19-Apr-12', 
			'1700/2011' => '19-Apr-12', 
			'1070/2011' => '19-Apr-12', 
			'1702/2011' => '19-Apr-12', 
			'1552/2011' => '19-Apr-12', 
			'1573/2011' => '19-Apr-12', 
			'678/2011' => '19-Apr-12', 
			'1740/2011' => '19-Apr-12', 
			'1597/2011' => '19-Apr-12', 
			'1613/2011' => '19-Apr-12', 
			'1284/2011' => '19-Apr-12', 
			'1053/2011' => '19-Apr-12', 
			'1788/2011' => '19-Apr-12', 
			'1528/2011' => '19-Apr-12', 
			'988/2011' => '19-Apr-12', 
			'666/2011' => '19-Apr-12', 
			'1668/2011' => '19-Apr-12', 
			'1972/2011' => '19-Apr-12', 
			'1682/2011' => '19-Apr-12', 
			'1464/2011' => '19-Apr-12', 
			'1723/2011' => '19-Apr-12', 
			'1490/2011' => '19-Apr-12', 
			'864/2011' => '19-Apr-12', 
			'2082/2011' => '19-Apr-12', 
			'1195/2011' => '19-Apr-12', 
			'670/2011' => '19-Apr-12', 
			'811/2011' => '19-Apr-12', 
			'512/2011' => '19-Apr-12', 
			'821/2011' => '19-Apr-12', 
			'676/2011' => '19-Apr-12', 
			'806/2011' => '19-Apr-12', 
			'251/2011' => '19-Apr-12', 
			'548/2011' => '19-Apr-12', 
			'428/2011' => '19-Apr-12', 
			'690/2011' => '19-Apr-12', 
			'730/2011' => '19-Apr-12', 
			'737/2011' => '19-Apr-12', 
			'329/2011' => '19-Apr-12', 
			'162/2011' => '19-Apr-12', 
			'749/2011' => '19-Apr-12', 
			'384/2011' => '19-Apr-12', 
			'584/2011' => '19-Apr-12', 
			'883/2011' => '19-Apr-12', 
			'363/2011' => '19-Apr-12', 
			'636/2011' => '19-Apr-12', 
			'654/2011' => '19-Apr-12', 
			'888/2011' => '19-Apr-12', 
			'896/2011' => '19-Apr-12', 
			'652/2011' => '19-Apr-12', 
			'106/2011' => '19-Apr-12', 
			'942/2011' => '19-Apr-12', 
			'862/2011' => '19-Apr-12', 
			'849/2011' => '19-Apr-12', 
			'855/2011' => '19-Apr-12', 
			'876/2011' => '19-Apr-12', 
			'570/2011' => '19-Apr-12', 
			'783/2011' => '19-Apr-12', 
			'792/2011' => '19-Apr-12', 
			'1035/2011' => '19-Apr-12', 
			'808/2011' => '19-Apr-12', 
			'310/2011' => '19-Apr-12', 
			'319/2011' => '19-Apr-12', 
			'930/2011' => '19-Apr-12', 
			'181/2011' => '19-Apr-12', 
			'431/2011' => '19-Apr-12', 
			'846/2011' => '19-Apr-12', 
			'719/2011' => '19-Apr-12', 
			'948/2011' => '19-Apr-12', 
			'997/2011' => '19-Apr-12', 
			'1009/2011' => '19-Apr-12', 
			'878/2011' => '19-Apr-12', 
			'1192/2011' => '19-Apr-12', 
			'491/2011' => '19-Apr-12', 
			'889/2011' => '19-Apr-12', 
			'372/2011' => '19-Apr-12', 
			'639/2011' => '19-Apr-12', 
			'731/2011' => '19-Apr-12', 
			'356/2011' => '19-Apr-12', 
			'886/2011' => '19-Apr-12', 
			'1047/2011' => '19-Apr-12', 
			'1208/2011' => '19-Apr-12', 
			'815/2011' => '19-Apr-12', 
			'923/2011' => '19-Apr-12', 
			'844/2011' => '19-Apr-12', 
			'1266/2011' => '19-Apr-12', 
			'1314/2011' => '19-Apr-12', 
			'1337/2011' => '19-Apr-12', 
			'1013/2011' => '19-Apr-12', 
			'1199/2011' => '19-Apr-12', 
			'246/2011' => '19-Apr-12', 
			'380/2011' => '19-Apr-12', 
			'375/2011' => '19-Apr-12', 
			'597/2011' => '19-Apr-12', 
			'381/2011' => '19-Apr-12', 
			'1255/2011' => '19-Apr-12', 
			'1378/2011' => '19-Apr-12', 
			'1098/2011' => '19-Apr-12', 
			'270/2011' => '19-Apr-12', 
			'292/2011' => '19-Apr-12', 
			'176/2011' => '19-Apr-12', 
			'087/2011' => '19-Apr-12', 
			'199/2011' => '19-Apr-12', 
			'264/2011' => '19-Apr-12', 
			'272/2011' => '19-Apr-12', 
			'081/2011' => '19-Apr-12', 
			'086/2011' => '19-Apr-12', 
			'134/2011' => '19-Apr-12', 
			'148/2011' => '19-Apr-12', 
			'055/2011' => '19-Apr-12', 
			'321/2011' => '19-Apr-12', 
			'390/2011' => '19-Apr-12', 
			'200/2011' => '19-Apr-12', 
			'429/2011' => '19-Apr-12', 
			'113/2011' => '19-Apr-12', 
			'219/2011' => '19-Apr-12', 
			'286/2011' => '19-Apr-12', 
			'291/2011' => '19-Apr-12', 
			'353/2011' => '19-Apr-12', 
			'468/2011' => '19-Apr-12', 
			'473/2011' => '19-Apr-12', 
			'101/2011' => '19-Apr-12', 
			'522/2011' => '19-Apr-12', 
			'013/2011' => '19-Apr-12', 
			'014/2011' => '19-Apr-12', 
			'409/2011' => '19-Apr-12', 
			'464/2011' => '19-Apr-12', 
			'371/2011' => '19-Apr-12', 
			'698/2011' => '19-Apr-12', 
			'418/2011' => '19-Apr-12', 
			'564/2011' => '19-Apr-12', 
			'117/2011' => '19-Apr-12', 
			'611/2011' => '19-Apr-12', 
			'612/2011' => '19-Apr-12', 
			'027/2011' => '19-Apr-12', 
			'026/2011' => '19-Apr-12', 
			'072/2011' => '19-Apr-12', 
			'586/2011' => '19-Apr-12', 
			'034/2011' => '19-Apr-12', 
			'091/2011' => '19-Apr-12', 
			'588/2011' => '19-Apr-12', 
			'045/2011' => '19-Apr-12', 
			'114/2011' => '19-Apr-12', 
			'146/2011' => '19-Apr-12', 
			'196/2011' => '19-Apr-12', 
			'201/2011' => '19-Apr-12', 
			'226/2011' => '19-Apr-12', 
			'359/2011' => '19-Apr-12', 
			'410/2011' => '19-Apr-12', 
			'413/2011' => '19-Apr-12', 
			'425/2011' => '19-Apr-12', 
			'133/2011' => '19-Apr-12', 
			'216/2011' => '19-Apr-12', 
			'362/2011' => '19-Apr-12', 
			'496/2011' => '19-Apr-12', 
			'154/2011' => '19-Apr-12', 
			'158/2011' => '19-Apr-12', 
			'038/2011' => '19-Apr-12', 
			'170/2011' => '19-Apr-12', 
			'327/2011' => '19-Apr-12', 
			'1756/2011' => '19-Apr-12', 
			'075/2011' => '19-Apr-12', 
			'182/2011' => '19-Apr-12', 
			'120/2011' => '19-Apr-12', 
			'207/2011' => '19-Apr-12', 
			'161/2011' => '19-Apr-12', 
			'208/2011' => '19-Apr-12', 
			'209/2011' => '19-Apr-12', 
			'085/2011' => '19-Apr-12', 
			'142/2011' => '19-Apr-12', 
			'328/2011' => '19-Apr-12', 
			'404/2011' => '19-Apr-12', 
			'733/2011' => '19-Apr-12', 
			'260/2011' => '19-Apr-12', 
			'344/2011' => '19-Apr-12', 
			'912/2011' => '19-Apr-12', 
			'255/2011' => '19-Apr-12', 
			'221/2011' => '19-Apr-12', 
			'006/2011' => '19-Apr-12', 
			'007/2011' => '19-Apr-12', 
			'009/2011' => '19-Apr-12', 
			'032/2011' => '19-Apr-12', 
			'017/2011' => '19-Apr-12', 
			'012/2011' => '19-Apr-12', 
			'015/2011' => '19-Apr-12', 
			'010/2011' => '19-Apr-12', 
			'2430/2011' => '26-Jun-12', 
			'383/2011' => '31-Jul-12', 
			'1602/2011' => '19-Nov-12', 
			'1766/2011' => '19-Nov-12', 
			'1525/2011' => '19-Nov-12', 
			'1817/2011' => '19-Nov-12', 
			'1720/2011' => '19-Nov-12', 
			'2701/2011' => '19-Nov-12', 
			'2153/2011' => '19-Nov-12', 
			'1074/2011' => '19-Nov-12', 
			'1388/2011' => '19-Nov-12', 
			'483/2011' => '19-Nov-12', 
			'6379/2012' => '15-Dec-12', 
			'6020/2012' => '15-Dec-12', 
			'6032/2012' => '15-Dec-12', 
			'6046/2012' => '15-Dec-12', 
			'5797/2012' => '15-Dec-12', 
			'6159/2012' => '15-Dec-12', 
			'6291/2012' => '15-Dec-12', 
			'6078/2012' => '15-Dec-12', 
			'5501/2012' => '15-Dec-12', 
			'5831/2012' => '15-Dec-12', 
			'6197/2012' => '15-Dec-12', 
			'5742/2012' => '15-Dec-12', 
			'5978/2012' => '15-Dec-12', 
			'6203/2012' => '15-Dec-12', 
			'6283/2012' => '15-Dec-12', 
			'6364/2012' => '15-Dec-12', 
			'6162/2012' => '15-Dec-12', 
			'6366/2012' => '15-Dec-12', 
			'6381/2012' => '15-Dec-12', 
			'6048/2012' => '15-Dec-12', 
			'5484/2012' => '15-Dec-12', 
			'5577/2012' => '15-Dec-12', 
			'5954/2012' => '15-Dec-12', 
			'5732/2012' => '15-Dec-12', 
			'6107/2012' => '15-Dec-12', 
			'6176/2012' => '15-Dec-12', 
			'5775/2012' => '15-Dec-12', 
			'5776/2012' => '15-Dec-12', 
			'6440/2012' => '15-Dec-12', 
			'5645/2012' => '15-Dec-12', 
			'6245/2012' => '15-Dec-12', 
			'6097/2012' => '15-Dec-12', 
			'6259/2012' => '15-Dec-12', 
			'6285/2012' => '15-Dec-12', 
			'6490/2012' => '15-Dec-12', 
			'6358/2012' => '15-Dec-12', 
			'5963/2012' => '15-Dec-12', 
			'6446/2012' => '15-Dec-12', 
			'6423/2012' => '15-Dec-12', 
			'6286/2012' => '15-Dec-12', 
			'6301/2012' => '15-Dec-12', 
			'6257/2012' => '15-Dec-12', 
			'6306/2012' => '15-Dec-12', 
			'6307/2012' => '15-Dec-12', 
			'6321/2012' => '15-Dec-12', 
			'6514/2012' => '15-Dec-12', 
			'5716/2012' => '15-Dec-12', 
			'5865/2012' => '15-Dec-12', 
			'5901/2012' => '15-Dec-12', 
			'5622/2012' => '15-Dec-12', 
			'5703/2012' => '15-Dec-12', 
			'5897/2012' => '15-Dec-12', 
			'5873/2012' => '15-Dec-12', 
			'5906/2012' => '15-Dec-12', 
			'5854/2012' => '15-Dec-12', 
			'6009/2012' => '15-Dec-12', 
			'5763/2012' => '15-Dec-12', 
			'5769/2012' => '15-Dec-12', 
			'5938/2012' => '15-Dec-12', 
			'6036/2012' => '15-Dec-12', 
			'5710/2012' => '15-Dec-12', 
			'5829/2012' => '15-Dec-12', 
			'5731/2012' => '15-Dec-12', 
			'5972/2012' => '15-Dec-12', 
			'5957/2012' => '15-Dec-12', 
			'5793/2012' => '15-Dec-12', 
			'5994/2012' => '15-Dec-12', 
			'5777/2012' => '15-Dec-12', 
			'5934/2012' => '15-Dec-12', 
			'5882/2012' => '15-Dec-12', 
			'6037/2012' => '15-Dec-12', 
			'5937/2012' => '15-Dec-12', 
			'6038/2012' => '15-Dec-12', 
			'6055/2012' => '15-Dec-12', 
			'5900/2012' => '15-Dec-12', 
			'5902/2012' => '15-Dec-12', 
			'6074/2012' => '15-Dec-12', 
			'5952/2012' => '15-Dec-12', 
			'6091/2012' => '15-Dec-12', 
			'6192/2012' => '15-Dec-12', 
			'6117/2012' => '15-Dec-12', 
			'5947/2012' => '15-Dec-12', 
			'6077/2012' => '15-Dec-12', 
			'6139/2012' => '15-Dec-12', 
			'6140/2012' => '15-Dec-12', 
			'6132/2012' => '15-Dec-12', 
			'5425/2012' => '15-Dec-12', 
			'5556/2012' => '15-Dec-12', 
			'5455/2012' => '15-Dec-12', 
			'5541/2012' => '15-Dec-12', 
			'5660/2012' => '15-Dec-12', 
			'5671/2012' => '15-Dec-12', 
			'5621/2012' => '15-Dec-12', 
			'5648/2012' => '15-Dec-12', 
			'5409/2012' => '15-Dec-12', 
			'5625/2012' => '15-Dec-12', 
			'5723/2012' => '15-Dec-12', 
			'5468/2012' => '15-Dec-12', 
			'5518/2012' => '15-Dec-12', 
			'5785/2012' => '15-Dec-12', 
			'5462/2012' => '15-Dec-12', 
			'5740/2012' => '15-Dec-12', 
			'5735/2012' => '15-Dec-12', 
			'5725/2012' => '15-Dec-12', 
			'5653/2012' => '15-Dec-12', 
			'5555/2012' => '15-Dec-12', 
			'5764/2012' => '15-Dec-12', 
			'5611/2012' => '15-Dec-12', 
			'5711/2012' => '15-Dec-12', 
			'5794/2012' => '15-Dec-12', 
			'5809/2012' => '15-Dec-12', 
			'5642/2012' => '15-Dec-12', 
			'5894/2012' => '15-Dec-12', 
			'5904/2012' => '15-Dec-12', 
			'5915/2012' => '15-Dec-12', 
			'5913/2012' => '15-Dec-12', 
			'5929/2012' => '15-Dec-12', 
			'5446/2012' => '15-Dec-12', 
			'5550/2012' => '15-Dec-12', 
			'5511/2012' => '15-Dec-12', 
			'5467/2012' => '15-Dec-12', 
			'5575/2012' => '15-Dec-12', 
			'5473/2012' => '15-Dec-12', 
			'5474/2012' => '15-Dec-12', 
			'5495/2012' => '15-Dec-12', 
			'2816/2011' => '30-Dec-12', 
			'1777/2011' => '30-Dec-12', 
			'2650/2011' => '30-Dec-12', 
			'4637/2012' => '09-Jan-13', 
			'5366/2012' => '09-Jan-13', 
			'4699/2012' => '09-Jan-13', 
			'4212/2012' => '09-Jan-13', 
			'3612/2011' => '09-Jan-13', 
			'2137/2011' => '09-Jan-13', 
			'2176/2011' => '09-Jan-13', 
			'3541/2011' => '09-Jan-13', 
			'3916/2012' => '09-Jan-13', 
			'5299/2012' => '09-Jan-13', 
			'1467/2011' => '09-Jan-13', 
			'3751/2012' => '09-Jan-13', 
			'4747/2012' => '09-Jan-13', 
			'5363/2012' => '09-Jan-13', 
			'1186/2011' => '09-Jan-13', 
			'842/2011' => '09-Jan-13', 
			'5082/2012' => '09-Jan-13', 
			'971/2011' => '09-Jan-13', 
			'1838/2011' => '09-Jan-13', 
			'5265/2012' => '09-Jan-13', 
			'5310/2012' => '09-Jan-13', 
			'5154/2012' => '09-Jan-13', 
			'5364/2012' => '09-Jan-13', 
			'2958/2011' => '09-Jan-13', 
			'062/2011' => '09-Jan-13', 
			'1004/2011' => '09-Jan-13', 
			'3928/2012' => '09-Jan-13', 
			'1296/2011' => '09-Jan-13', 
			'5208/2012' => '09-Jan-13', 
			'5405/2012' => '09-Jan-13', 
			'5287/2012' => '09-Jan-13', 
			'4282/2012' => '09-Jan-13', 
			'5034/2012' => '09-Jan-13', 
			'2797/2011' => '09-Jan-13', 
			'5335/2012' => '09-Jan-13', 
			'5257/2012' => '09-Jan-13', 
			'4715/2012' => '09-Jan-13', 
			'4712/2012' => '09-Jan-13', 
			'3177/2011' => '09-Jan-13', 
			'887/2011' => '09-Jan-13', 
			'5197/2012' => '09-Jan-13', 
			'5143/2012' => '09-Jan-13', 
			'1933/2011' => '09-Jan-13', 
			'3872/2012' => '09-Jan-13', 
			'5212/2012' => '09-Jan-13', 
			'5378/2012' => '09-Jan-13', 
			'5376/2012' => '09-Jan-13', 
			'1950/2011' => '09-Jan-13', 
			'4118/2012' => '09-Jan-13', 
			'4869/2012' => '09-Jan-13', 
			'5160/2012' => '09-Jan-13', 
			'5194/2012' => '09-Jan-13', 
			'5285/2012' => '09-Jan-13', 
			'5370/2012' => '09-Jan-13', 
			'4294/2012' => '09-Jan-13', 
			'5135/2012' => '09-Jan-13', 
			'5228/2012' => '09-Jan-13', 
			'5297/2012' => '09-Jan-13', 
			'1461/2011' => '09-Jan-13', 
			'931/2011' => '09-Jan-13', 
			'5033/2012' => '09-Jan-13', 
			'5245/2012' => '09-Jan-13', 
			'5408/2012' => '09-Jan-13', 
			'2672/2011' => '09-Jan-13', 
			'2705/2011' => '09-Jan-13', 
			'3729/2012' => '09-Jan-13', 
			'4433/2012' => '09-Jan-13', 
			'5175/2012' => '09-Jan-13', 
			'5184/2012' => '09-Jan-13', 
			'4816/2012' => '09-Jan-13', 
			'4683/2012' => '09-Jan-13', 
			'2272/2011' => '09-Jan-13', 
			'5223/2012' => '09-Jan-13', 
			'2440/2011' => '09-Jan-13', 
			'5333/2012' => '09-Jan-13', 
			'5254/2012' => '09-Jan-13', 
			'5393/2012' => '09-Jan-13', 
			'1002/2011' => '09-Jan-13', 
			'4198/2012' => '09-Jan-13', 
			'3474/2011' => '09-Jan-13', 
			'4722/2012' => '09-Jan-13', 
			'3166/2011' => '09-Jan-13', 
			'4884/2012' => '09-Jan-13', 
			'4166/2012' => '09-Jan-13', 
			'4685/2012' => '09-Jan-13', 
			'4692/2012' => '09-Jan-13', 
			'4986/2012' => '09-Jan-13', 
			'4989/2012' => '09-Jan-13', 
			'3934/2012' => '09-Jan-13', 
			'4475/2012' => '09-Jan-13', 
			'4578/2012' => '09-Jan-13', 
			'4618/2012' => '09-Jan-13', 
			'2509/2011' => '09-Jan-13', 
			'2981/2011' => '09-Jan-13', 
			'4601/2012' => '09-Jan-13', 
			'4763/2012' => '09-Jan-13', 
			'5029/2012' => '09-Jan-13', 
			'5067/2012' => '09-Jan-13', 
			'4801/2012' => '09-Jan-13', 
			'4837/2012' => '09-Jan-13', 
			'4848/2012' => '09-Jan-13', 
			'4955/2012' => '09-Jan-13', 
			'5061/2012' => '09-Jan-13', 
			'2446/2011' => '09-Jan-13', 
			'2526/2011' => '09-Jan-13', 
			'2538/2011' => '09-Jan-13', 
			'2977/2011' => '09-Jan-13', 
			'3839/2012' => '09-Jan-13', 
			'5080/2012' => '09-Jan-13', 
			'2004/2011' => '09-Jan-13', 
			'2186/2011' => '09-Jan-13', 
			'3223/2011' => '09-Jan-13', 
			'4553/2012' => '09-Jan-13', 
			'4914/2012' => '09-Jan-13', 
			'4877/2012' => '09-Jan-13', 
			'1891/2011' => '09-Jan-13', 
			'4375/2012' => '09-Jan-13', 
			'4080/2012' => '09-Jan-13', 
			'4991/2012' => '09-Jan-13', 
			'3352/2011' => '09-Jan-13', 
			'432/2011' => '09-Jan-13', 
			'2518/2011' => '09-Jan-13', 
			'2864/2011' => '09-Jan-13', 
			'3320/2011' => '09-Jan-13', 
			'4892/2012' => '09-Jan-13', 
			'5123/2012' => '09-Jan-13', 
			'324/2011' => '09-Jan-13', 
			'3406/2011' => '09-Jan-13', 
			'3571/2011' => '09-Jan-13', 
			'4178/2012' => '09-Jan-13', 
			'323/2011' => '09-Jan-13', 
			'3491/2011' => '09-Jan-13', 
			'5070/2012' => '09-Jan-13', 
			'5147/2012' => '09-Jan-13', 
			'2171/2011' => '09-Jan-13', 
			'3538/2011' => '09-Jan-13', 
			'5002/2012' => '09-Jan-13', 
			'237/2011' => '09-Jan-13', 
			'4723/2012' => '09-Jan-13', 
			'5183/2012' => '09-Jan-13', 
			'4620/2012' => '09-Jan-13', 
			'5218/2012' => '09-Jan-13', 
			'4846/2012' => '09-Jan-13', 
			'5142/2012' => '09-Jan-13', 
			'5144/2012' => '09-Jan-13', 
			'5150/2012' => '09-Jan-13', 
			'3397/2011' => '09-Jan-13', 
			'3564/2011' => '09-Jan-13', 
			'5158/2012' => '09-Jan-13', 
			'5138/2012' => '09-Jan-13', 
			'5271/2012' => '09-Jan-13', 
			'599/2011' => '09-Jan-13', 
			'1624/2011' => '09-Jan-13', 
			'5165/2012' => '09-Jan-13', 
			'5244/2012' => '09-Jan-13', 
			'1688/2011' => '09-Jan-13', 
			'2257/2011' => '09-Jan-13', 
			'4786/2012' => '09-Jan-13', 
			'378/2011' => '09-Jan-13', 
			'454/2011' => '09-Jan-13', 
			'603/2011' => '09-Jan-13', 
			'3610/2011' => '09-Jan-13', 
			'4615/2012' => '09-Jan-13', 
			'5191/2012' => '09-Jan-13', 
			'1107/2011' => '09-Jan-13', 
			'3907/2012' => '09-Jan-13', 
			'5102/2012' => '09-Jan-13', 
			'5268/2012' => '09-Jan-13', 
			'4684/2012' => '09-Jan-13', 
			'4902/2012' => '09-Jan-13', 
			'4334/2012' => '09-Jan-13', 
			'4397/2012' => '09-Jan-13', 
			'4861/2012' => '09-Jan-13', 
			'1343/2011' => '09-Jan-13', 
			'4327/2012' => '09-Jan-13', 
			'4382/2012' => '09-Jan-13', 
			'4534/2012' => '09-Jan-13', 
			'4725/2012' => '09-Jan-13', 
			'4279/2012' => '09-Jan-13', 
			'4773/2012' => '09-Jan-13', 
			'567/2011' => '09-Jan-13', 
			'3139/2011' => '09-Jan-13', 
			'4217/2012' => '09-Jan-13', 
			'4254/2012' => '09-Jan-13', 
			'4681/2012' => '09-Jan-13', 
			'1770/2011' => '09-Jan-13', 
			'3110/2011' => '09-Jan-13', 
			'3989/2012' => '09-Jan-13', 
			'4834/2012' => '09-Jan-13', 
			'1088/2011' => '09-Jan-13', 
			'3249/2011' => '09-Jan-13', 
			'4967/2012' => '09-Jan-13', 
			'155/2011' => '09-Jan-13', 
			'4614/2012' => '09-Jan-13', 
			'4894/2012' => '09-Jan-13', 
			'1498/2011' => '09-Jan-13', 
			'1713/2011' => '09-Jan-13', 
			'2803/2011' => '09-Jan-13', 
			'3535/2011' => '09-Jan-13', 
			'4840/2012' => '09-Jan-13', 
			'4864/2012' => '09-Jan-13', 
			'164/2011' => '09-Jan-13', 
			'4831/2012' => '09-Jan-13', 
			'4750/2012' => '09-Jan-13', 
			'2874/2011' => '09-Jan-13', 
			'417/2011' => '09-Jan-13', 
			'509/2011' => '09-Jan-13', 
			'1030/2011' => '09-Jan-13', 
			'1836/2011' => '09-Jan-13', 
			'4385/2012' => '09-Jan-13', 
			'4567/2012' => '09-Jan-13', 
			'4769/2012' => '09-Jan-13', 
			'2355/2011' => '09-Jan-13', 
			'4583/2012' => '09-Jan-13', 
			'516/2011' => '09-Jan-13', 
			'3609/2011' => '09-Jan-13', 
			'4524/2012' => '09-Jan-13', 
			'4591/2012' => '09-Jan-13', 
			'5013/2012' => '09-Jan-13', 
			'4247/2012' => '09-Jan-13', 
			'4625/2012' => '09-Jan-13', 
			'4656/2012' => '09-Jan-13', 
			'4387/2012' => '09-Jan-13', 
			'4651/2012' => '09-Jan-13', 
			'4813/2012' => '09-Jan-13', 
			'4919/2012' => '09-Jan-13', 
			'4600/2012' => '09-Jan-13', 
			'4608/2012' => '09-Jan-13', 
			'4640/2012' => '09-Jan-13', 
			'4744/2012' => '09-Jan-13', 
			'4330/2012' => '09-Jan-13', 
			'1968/2011' => '09-Jan-13', 
			'3877/2012' => '09-Jan-13', 
			'4100/2012' => '09-Jan-13', 
			'4116/2012' => '09-Jan-13', 
			'4326/2012' => '09-Jan-13', 
			'4453/2012' => '09-Jan-13', 
			'4546/2012' => '09-Jan-13', 
			'4554/2012' => '09-Jan-13', 
			'2039/2011' => '09-Jan-13', 
			'4082/2012' => '09-Jan-13', 
			'4084/2012' => '09-Jan-13', 
			'4165/2012' => '09-Jan-13', 
			'3711/2011' => '09-Jan-13', 
			'4571/2012' => '09-Jan-13', 
			'4573/2012' => '09-Jan-13', 
			'3260/2011' => '09-Jan-13', 
			'3770/2012' => '09-Jan-13', 
			'3410/2011' => '09-Jan-13', 
			'4597/2012' => '09-Jan-13', 
			'2731/2011' => '09-Jan-13', 
			'4283/2012' => '09-Jan-13', 
			'1148/2011' => '09-Jan-13', 
			'3959/2012' => '09-Jan-13', 
			'4647/2012' => '09-Jan-13', 
			'4648/2012' => '09-Jan-13', 
			'4029/2012' => '09-Jan-13', 
			'4732/2012' => '09-Jan-13', 
			'1652/2011' => '09-Jan-13', 
			'1854/2011' => '09-Jan-13', 
			'4315/2012' => '09-Jan-13', 
			'4464/2012' => '09-Jan-13', 
			'3563/2011' => '09-Jan-13', 
			'4533/2012' => '09-Jan-13', 
			'4617/2012' => '09-Jan-13', 
			'4765/2012' => '09-Jan-13', 
			'655/2011' => '09-Jan-13', 
			'2931/2011' => '09-Jan-13', 
			'4432/2012' => '09-Jan-13', 
			'4738/2012' => '09-Jan-13', 
			'1861/2011' => '09-Jan-13', 
			'3556/2011' => '09-Jan-13', 
			'3905/2012' => '09-Jan-13', 
			'4458/2012' => '09-Jan-13', 
			'4691/2012' => '09-Jan-13', 
			'4461/2012' => '09-Jan-13', 
			'1648/2011' => '09-Jan-13', 
			'2664/2011' => '09-Jan-13', 
			'4488/2012' => '09-Jan-13', 
			'2877/2011' => '09-Jan-13', 
			'4627/2012' => '09-Jan-13', 
			'4903/2012' => '09-Jan-13', 
			'3458/2011' => '09-Jan-13', 
			'4480/2012' => '09-Jan-13', 
			'3703/2011' => '09-Jan-13', 
			'4265/2012' => '09-Jan-13', 
			'4495/2012' => '09-Jan-13', 
			'4972/2012' => '09-Jan-13', 
			'4367/2012' => '09-Jan-13', 
			'2969/2011' => '09-Jan-13', 
			'3598/2011' => '09-Jan-13', 
			'4889/2012' => '09-Jan-13', 
			'3690/2011' => '09-Jan-13', 
			'4090/2012' => '09-Jan-13', 
			'2411/2011' => '09-Jan-13', 
			'3987/2012' => '09-Jan-13', 
			'4364/2012' => '09-Jan-13', 
			'4043/2012' => '09-Jan-13', 
			'4719/2012' => '09-Jan-13', 
			'4809/2012' => '09-Jan-13', 
			'1500/2011' => '09-Jan-13', 
			'368/2011' => '09-Jan-13', 
			'2915/2011' => '09-Jan-13', 
			'3727/2012' => '09-Jan-13', 
			'2229/2011' => '09-Jan-13', 
			'4346/2012' => '09-Jan-13', 
			'4970/2012' => '09-Jan-13', 
			'2719/2011' => '09-Jan-13', 
			'3892/2012' => '09-Jan-13', 
			'4127/2012' => '09-Jan-13', 
			'1459/2011' => '09-Jan-13', 
			'3408/2011' => '09-Jan-13', 
			'4016/2012' => '09-Jan-13', 
			'766/2011' => '09-Jan-13', 
			'1213/2011' => '09-Jan-13', 
			'1626/2011' => '09-Jan-13', 
			'3196/2011' => '09-Jan-13', 
			'3182/2011' => '09-Jan-13', 
			'3764/2012' => '09-Jan-13', 
			'3939/2012' => '09-Jan-13', 
			'3992/2012' => '09-Jan-13', 
			'3203/2011' => '09-Jan-13', 
			'3879/2012' => '09-Jan-13', 
			'3513/2011' => '09-Jan-13', 
			'2774/2011' => '09-Jan-13', 
			'872/2011' => '09-Jan-13', 
			'1202/2011' => '09-Jan-13', 
			'3053/2011' => '09-Jan-13', 
			'3380/2011' => '09-Jan-13', 
			'4209/2012' => '09-Jan-13', 
			'3402/2011' => '09-Jan-13', 
			'3911/2012' => '09-Jan-13', 
			'3502/2011' => '09-Jan-13', 
			'3940/2012' => '09-Jan-13', 
			'3943/2012' => '09-Jan-13', 
			'313/2011' => '09-Jan-13', 
			'4248/2012' => '09-Jan-13', 
			'486/2011' => '09-Jan-13', 
			'1619/2011' => '09-Jan-13', 
			'2339/2011' => '09-Jan-13', 
			'3671/2011' => '09-Jan-13', 
			'088/2011' => '09-Jan-13', 
			'1832/2011' => '09-Jan-13', 
			'3984/2012' => '09-Jan-13', 
			'2512/2011' => '09-Jan-13', 
			'3707/2011' => '09-Jan-13', 
			'4196/2012' => '09-Jan-13', 
			'4337/2012' => '09-Jan-13', 
			'4153/2012' => '09-Jan-13', 
			'4238/2012' => '09-Jan-13', 
			'861/2011' => '09-Jan-13', 
			'619/2011' => '09-Jan-13', 
			'1018/2011' => '09-Jan-13', 
			'1351/2011' => '09-Jan-13', 
			'1985/2011' => '09-Jan-13', 
			'2565/2011' => '09-Jan-13', 
			'2828/2011' => '09-Jan-13', 
			'2987/2011' => '09-Jan-13', 
			'4069/2012' => '09-Jan-13', 
			'3841/2012' => '09-Jan-13', 
			'4025/2012' => '09-Jan-13', 
			'2611/2011' => '09-Jan-13', 
			'2660/2011' => '09-Jan-13', 
			'3537/2011' => '09-Jan-13', 
			'4170/2012' => '09-Jan-13', 
			'071/2011' => '09-Jan-13', 
			'3720/2012' => '09-Jan-13', 
			'4159/2012' => '09-Jan-13', 
			'744/2011' => '09-Jan-13', 
			'1045/2011' => '09-Jan-13', 
			'1084/2011' => '09-Jan-13', 
			'1194/2011' => '09-Jan-13', 
			'3412/2011' => '09-Jan-13', 
			'3635/2011' => '09-Jan-13', 
			'3829/2012' => '09-Jan-13', 
			'3899/2012' => '09-Jan-13', 
			'4332/2012' => '09-Jan-13', 
			'202/2011' => '09-Jan-13', 
			'721/2011' => '09-Jan-13', 
			'3060/2011' => '09-Jan-13', 
			'3455/2011' => '09-Jan-13', 
			'3560/2011' => '09-Jan-13', 
			'3801/2012' => '09-Jan-13', 
			'4197/2012' => '09-Jan-13', 
			'4205/2012' => '09-Jan-13', 
			'1238/2011' => '09-Jan-13', 
			'1253/2011' => '09-Jan-13', 
			'4038/2012' => '09-Jan-13', 
			'4081/2012' => '09-Jan-13', 
			'4251/2012' => '09-Jan-13', 
			'2373/2011' => '09-Jan-13', 
			'2617/2011' => '09-Jan-13', 
			'2429/2011' => '09-Jan-13', 
			'3347/2011' => '09-Jan-13', 
			'3429/2011' => '09-Jan-13', 
			'3486/2011' => '09-Jan-13', 
			'982/2011' => '09-Jan-13', 
			'1743/2011' => '09-Jan-13', 
			'2363/2011' => '09-Jan-13', 
			'2483/2011' => '09-Jan-13', 
			'3154/2011' => '09-Jan-13', 
			'3190/2011' => '09-Jan-13', 
			'3495/2011' => '09-Jan-13', 
			'3920/2012' => '09-Jan-13', 
			'3509/2011' => '09-Jan-13', 
			'3507/2011' => '09-Jan-13', 
			'2553/2011' => '09-Jan-13', 
			'2730/2011' => '09-Jan-13', 
			'2845/2011' => '09-Jan-13', 
			'2889/2011' => '09-Jan-13', 
			'3050/2011' => '09-Jan-13', 
			'3522/2011' => '09-Jan-13', 
			'1971/2011' => '09-Jan-13', 
			'2295/2011' => '09-Jan-13', 
			'3259/2011' => '09-Jan-13', 
			'3288/2011' => '09-Jan-13', 
			'3504/2011' => '09-Jan-13', 
			'035/2011' => '09-Jan-13', 
			'3298/2011' => '09-Jan-13', 
			'2781/2011' => '09-Jan-13', 
			'3442/2011' => '09-Jan-13', 
			'3569/2011' => '09-Jan-13', 
			'3532/2011' => '09-Jan-13', 
			'3606/2011' => '09-Jan-13', 
			'3653/2011' => '09-Jan-13', 
			'2019/2011' => '09-Jan-13', 
			'2905/2011' => '09-Jan-13', 
			'3004/2011' => '09-Jan-13', 
			'3798/2012' => '09-Jan-13', 
			'1189/2011' => '09-Jan-13', 
			'2563/2011' => '09-Jan-13', 
			'3112/2011' => '09-Jan-13', 
			'3282/2011' => '09-Jan-13', 
			'3349/2011' => '09-Jan-13', 
			'3461/2011' => '09-Jan-13', 
			'3582/2011' => '09-Jan-13', 
			'3584/2011' => '09-Jan-13', 
			'305/2011' => '09-Jan-13', 
			'1092/2011' => '09-Jan-13', 
			'1487/2011' => '09-Jan-13', 
			'2302/2011' => '09-Jan-13', 
			'2755/2011' => '09-Jan-13', 
			'2876/2011' => '09-Jan-13', 
			'3101/2011' => '09-Jan-13', 
			'3750/2012' => '09-Jan-13', 
			'3755/2012' => '09-Jan-13', 
			'2152/2011' => '09-Jan-13', 
			'2220/2011' => '09-Jan-13', 
			'2624/2011' => '09-Jan-13', 
			'3191/2011' => '09-Jan-13', 
			'2298/2011' => '09-Jan-13', 
			'2528/2011' => '09-Jan-13', 
			'2941/2011' => '09-Jan-13', 
			'2124/2011' => '09-Jan-13', 
			'2525/2011' => '09-Jan-13', 
			'3391/2011' => '09-Jan-13', 
			'3424/2011' => '09-Jan-13', 
			'3771/2012' => '09-Jan-13', 
			'2863/2011' => '09-Jan-13', 
			'3326/2011' => '09-Jan-13', 
			'3608/2011' => '09-Jan-13', 
			'3737/2012' => '09-Jan-13', 
			'500/2011' => '09-Jan-13', 
			'1340/2011' => '09-Jan-13', 
			'3636/2011' => '09-Jan-13', 
			'3723/2012' => '09-Jan-13', 
			'3796/2012' => '09-Jan-13', 
			'2256/2011' => '09-Jan-13', 
			'3446/2011' => '09-Jan-13', 
			'2030/2011' => '09-Jan-13', 
			'3341/2011' => '09-Jan-13', 
			'3836/2012' => '09-Jan-13', 
			'2993/2011' => '09-Jan-13', 
			'3499/2011' => '09-Jan-13', 
			'3733/2012' => '09-Jan-13', 
			'1085/2011' => '09-Jan-13', 
			'1119/2011' => '09-Jan-13', 
			'2384/2011' => '09-Jan-13', 
			'2868/2011' => '09-Jan-13', 
			'3789/2012' => '09-Jan-13', 
			'3913/2012' => '09-Jan-13', 
			'1364/2011' => '09-Jan-13', 
			'2544/2011' => '09-Jan-13', 
			'3033/2011' => '09-Jan-13', 
			'3445/2011' => '09-Jan-13', 
			'4575/2012' => '09-Jan-13', 
			'3287/2011' => '09-Jan-13', 
			'1728/2011' => '09-Jan-13', 
			'3867/2012' => '09-Jan-13', 
			'2116/2011' => '09-Jan-13', 
			'3063/2011' => '09-Jan-13', 
			'3294/2011' => '09-Jan-13', 
			'3964/2012' => '09-Jan-13', 
			'3965/2012' => '09-Jan-13', 
			'1503/2011' => '09-Jan-13', 
			'1555/2011' => '09-Jan-13', 
			'1716/2011' => '09-Jan-13', 
			'3270/2011' => '09-Jan-13', 
			'3655/2011' => '09-Jan-13', 
			'3936/2012' => '09-Jan-13', 
			'459/2011' => '09-Jan-13', 
			'2023/2011' => '09-Jan-13', 
			'2268/2011' => '09-Jan-13', 
			'3589/2011' => '09-Jan-13', 
			'3668/2011' => '09-Jan-13', 
			'3679/2011' => '09-Jan-13', 
			'3000/2011' => '09-Jan-13', 
			'2641/2011' => '09-Jan-13', 
			'3414/2011' => '09-Jan-13', 
			'3527/2011' => '09-Jan-13', 
			'4039/2012' => '09-Jan-13', 
			'6188/2012' => '28-Jan-13', 
			'6022/2012' => '27-Mar-13', 
			'6339/2012' => '28-Mar-13', 
			'5866/2012' => '28-Mar-13', 
			'6452/2012' => '28-Mar-13', 
			'6548/2012' => '28-Mar-13', 
			'6552/2012' => '28-Mar-13', 
			'5945/2012' => '28-Mar-13', 
			'5855/2012' => '28-Mar-13', 
			'6405/2012' => '28-Mar-13', 
			'6465/2012' => '28-Mar-13', 
			'6210/2012' => '28-Mar-13', 
			'5924/2012' => '28-Mar-13', 
			'5369/2012' => '28-Mar-13', 
			'6498/2012' => '28-Mar-13', 
			'6507/2012' => '28-Mar-13', 
			'6515/2012' => '28-Mar-13', 
			'5835/2012' => '28-Mar-13', 
			'5470/2012' => '28-Mar-13', 
			'6334/2012' => '28-Mar-13', 
			'6444/2012' => '28-Mar-13', 
			'6081/2012' => '28-Mar-13', 
			'6112/2012' => '28-Mar-13', 
			'6202/2012' => '28-Mar-13', 
			'6410/2012' => '28-Mar-13', 
			'6537/2012' => '28-Mar-13', 
			'6547/2012' => '28-Mar-13', 
			'5103/2012' => '28-Mar-13', 
			'6628/2012' => '28-Mar-13', 
			'6633/2012' => '28-Mar-13', 
			'6294/2012' => '28-Mar-13', 
			'6404/2012' => '28-Mar-13', 
			'6569/2012' => '28-Mar-13', 
			'6252/2012' => '28-Mar-13', 
			'6034/2012' => '28-Mar-13', 
			'6606/2012' => '28-Mar-13', 
			'6395/2012' => '28-Mar-13', 
			'5526/2012' => '28-Mar-13', 
			'6420/2012' => '28-Mar-13', 
			'6618/2012' => '28-Mar-13', 
			'6067/2012' => '28-Mar-13', 
			'6355/2012' => '28-Mar-13', 
			'6690/2012' => '28-Mar-13', 
			'6488/2012' => '28-Mar-13', 
			'6455/2012' => '28-Mar-13', 
			'6604/2012' => '28-Mar-13', 
			'6554/2012' => '28-Mar-13', 
			'5644/2012' => '28-Mar-13', 
			'5687/2012' => '28-Mar-13', 
			'6260/2012' => '28-Mar-13', 
			'6347/2012' => '28-Mar-13', 
			'6698/2012' => '28-Mar-13', 
			'3215/2011' => '28-Mar-13', 
			'6764/2012' => '28-Mar-13', 
			'5410/2012' => '28-Mar-13', 
			'6251/2012' => '28-Mar-13', 
			'6953/2012' => '28-Mar-13', 
			'212/2011' => '28-Mar-13', 
			'5413/2012' => '28-Mar-13', 
			'6815/2012' => '28-Mar-13', 
			'6817/2012' => '28-Mar-13', 
			'6461/2012' => '28-Mar-13', 
			'6780/2012' => '28-Mar-13', 
			'6835/2012' => '28-Mar-13', 
			'6517/2012' => '28-Mar-13', 
			'6634/2012' => '28-Mar-13', 
			'6661/2012' => '28-Mar-13', 
			'4876/2012' => '28-Mar-13', 
			'5106/2012' => '28-Mar-13', 
			'6823/2012' => '28-Mar-13', 
			'6802/2012' => '28-Mar-13', 
			'6978/2012' => '30-Mar-13', 
			'7022/2012' => '30-Mar-13', 
			'6769/2012' => '30-Mar-13', 
			'6808/2012' => '30-Mar-13', 
			'6940/2012' => '30-Mar-13', 
			'6717/2012' => '30-Mar-13', 
			'6937/2012' => '30-Mar-13', 
			'2952/2011' => '30-Mar-13', 
			'6516/2012' => '30-Mar-13', 
			'7009/2012' => '30-Mar-13', 
			'6904/2012' => '30-Mar-13', 
			'5295/2012' => '30-Mar-13', 
			'6893/2012' => '30-Mar-13', 
			'6770/2012' => '30-Mar-13', 
			'6958/2012' => '30-Mar-13', 
			'7031/2012' => '30-Mar-13', 
			'5959/2012' => '30-Mar-13', 
			'6787/2012' => '30-Mar-13', 
			'6809/2012' => '30-Mar-13', 
			'6882/2012' => '30-Mar-13', 
			'7018/2012' => '30-Mar-13', 
			'6974/2012' => '30-Mar-13', 
			'6984/2012' => '30-Mar-13', 
			'7019/2012' => '30-Mar-13', 
			'7024/2012' => '30-Mar-13', 
			'5274/2012' => '30-Mar-13', 
			'6712/2012' => '30-Mar-13', 
			'6761/2012' => '30-Mar-13', 
			'6907/2012' => '30-Mar-13', 
			'7091/2012' => '30-Mar-13', 
			'4866/2012' => '30-Mar-13', 
			'6805/2012' => '30-Mar-13', 
			'2459/2011' => '30-Mar-13', 
			'6056/2012' => '30-Mar-13', 
			'6671/2012' => '30-Mar-13', 
			'6680/2012' => '30-Mar-13', 
			'7051/2012' => '30-Mar-13', 
			'5317/2012' => '30-Mar-13', 
			'7107/2012' => '30-Mar-13', 
			'7135/2012' => '30-Mar-13', 
			'3570/2011' => '30-Mar-13', 
			'2307/2011' => '30-Mar-13', 
			'6749/2012' => '30-Mar-13', 
			'7311/2012' => '30-Mar-13', 
			'6296/2012' => '30-Mar-13', 
			'7162/2012' => '30-Mar-13', 
			'7109/2012' => '30-Mar-13', 
			'5221/2012' => '30-Mar-13', 
			'6740/2012' => '30-Mar-13', 
			'7052/2012' => '30-Mar-13', 
			'7138/2012' => '30-Mar-13', 
			'7127/2012' => '30-Mar-13', 
			'7163/2012' => '30-Mar-13', 
			'5918/2012' => '30-Mar-13', 
			'7286/2012' => '30-Mar-13', 
			'3144/2011' => '30-Mar-13', 
			'7290/2012' => '30-Mar-13', 
			'6651/2012' => '30-Mar-13', 
			'7057/2012' => '30-Mar-13', 
			'6772/2012' => '30-Mar-13', 
			'7058/2012' => '30-Mar-13', 
			'7046/2012' => '30-Mar-13', 
			'7108/2012' => '30-Mar-13', 
			'7263/2012' => '30-Mar-13', 
			'3536/2011' => '30-Mar-13', 
			'6963/2012' => '30-Mar-13', 
			'7198/2012' => '30-Mar-13', 
			'5264/2012' => '30-Mar-13', 
			'6952/2012' => '30-Mar-13', 
			'2505/2011' => '30-Mar-13', 
			'7120/2012' => '30-Mar-13', 
			'6905/2012' => '30-Mar-13', 
			'7205/2012' => '30-Mar-13', 
			'7129/2012' => '30-Mar-13', 
			'7206/2012' => '30-Mar-13', 
			'4167/2012' => '30-Mar-13', 
			'5083/2012' => '30-Mar-13', 
			'6482/2012' => '30-Mar-13', 
			'7155/2012' => '30-Mar-13', 
			'7220/2012' => '30-Mar-13', 
			'6825/2012' => '15-May-13'
		);
		
		$d = $this->load->controller("disbursement");
		$goback = false;
		foreach($array as $account => $date)
		{
			$date_array = explode("-", $date);
			$search = array("Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec");
			$replace = array("01", "02", "03", "04", "05", "06", "07", "08", "09", "10", "11", "12");
			$date_array[1] = str_replace($search, $replace, $date_array[1]);
			$date_array[2] = "20".$date_array[2];
			$date = implode("-", array_reverse($date_array));
			echo "$date<br />";
			
			$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE account_number = '$account'");
			echo $disbursement_id."<br /><br />";
			$d->declare_bad_debt($disbursement_id, "Bad Debt", $date, $goback);
		}
		die();
	}
	function mass_bad_debt_declaration(){
		$file = HOMEPATH."/tmp/bad_debt_batch_list.csv";
		
		$row = -1;
		$d = $this->load->controller("disbursement");
		$goback = false;
		if (($handle = fopen($file, "r")) !== FALSE) {
			while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
				$row++;
				if($row < 1) continue;
				$account=trim($data[1]);
				$status = $this->db->get_first("SELECT status FROM disbursements WHERE account_number = '$account'");
				if($status==0){
					$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE account_number = '$account'");
					//echo $disbursement_id."<br /><br />";
					if(!empty($disbursement_id)){
						$d->declare_bad_debt($disbursement_id, "Bad Debt", date("Y-m-d"), $goback);
						print "<br>------------------------------------------------------";
						print "<br><div style='color:green'>$account marked as bad debt</div>";
					}else{
						print "<br>------------------------------------------------------";
						print "<br><div style='color:red'>$account not found!</div>";
					}
					
				}else{
					print "<br>------------------------------------------------------";
					if($status==1){
						print "<br><div style='color:red'>$account is already closed</div>";
					}
					if($status==2){
						print "<br><div style='color:red'>$account is already in bad debt</div>";
					}
					
				
				}

			
			}
			fclose($handle);
		}else{
					print "<br>------------------------------------------------------";
					print "<br><div style='color:red'>Please upload bad_debt_batch_list.csv in ins/tmp directory</div>";
		}			print "<br>------------------------------------------------------";
		die();
	}
	function pgm_bad_debts()
	{
		$result = $this->db->get_rows("SELECT `LOAN NUMBER` as account_number, concat(right(trim(`BAD DEBT DATE`), 4), '-', substring(trim(`BAD DEBT DATE`), 4, 2), '-', left(trim(`BAD DEBT DATE`), 2)) as date FROM _bad_debts_data");
		
		$d = $this->load->controller("disbursement");
		$goback = false;
		foreach($result as $v)
		{
			$date = $v['date'];
			echo "$date<br />";
			$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE account_number = '{$v['account_number']}'");
			echo $disbursement_id." - ".$v['account_number']."<br /><br />";
			$d->declare_bad_debt($disbursement_id, "Bad Debt", $date, $goback);
		}
		die();
	}

	function pgm_bad_debts_reinstate()
	{
		//misc stuff
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT REINSTATE DATE` = REPLACE(`BAD DEBT REINSTATE DATE`, ' Jan ', '/01/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT REINSTATE DATE` = REPLACE(`BAD DEBT REINSTATE DATE`, ' Feb ', '/02/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT REINSTATE DATE` = REPLACE(`BAD DEBT REINSTATE DATE`, ' Mar ', '/03/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT REINSTATE DATE` = REPLACE(`BAD DEBT REINSTATE DATE`, ' Apr ', '/04/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT REINSTATE DATE` = REPLACE(`BAD DEBT REINSTATE DATE`, ' May ', '/05/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT REINSTATE DATE` = REPLACE(`BAD DEBT REINSTATE DATE`, ' Jun ', '/06/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT REINSTATE DATE` = REPLACE(`BAD DEBT REINSTATE DATE`, ' Jul ', '/07/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT REINSTATE DATE` = REPLACE(`BAD DEBT REINSTATE DATE`, ' Aug ', '/08/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT REINSTATE DATE` = REPLACE(`BAD DEBT REINSTATE DATE`, ' Sep ', '/09/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT REINSTATE DATE` = REPLACE(`BAD DEBT REINSTATE DATE`, ' Oct ', '/10/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT REINSTATE DATE` = REPLACE(`BAD DEBT REINSTATE DATE`, ' Nov ', '/11/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT REINSTATE DATE` = REPLACE(`BAD DEBT REINSTATE DATE`, ' Dec ', '/12/')");

		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT DATE` = REPLACE(`BAD DEBT DATE`, ' Jan ', '/01/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT DATE` = REPLACE(`BAD DEBT DATE`, ' Feb ', '/02/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT DATE` = REPLACE(`BAD DEBT DATE`, ' Mar ', '/03/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT DATE` = REPLACE(`BAD DEBT DATE`, ' Apr ', '/04/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT DATE` = REPLACE(`BAD DEBT DATE`, ' May ', '/05/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT DATE` = REPLACE(`BAD DEBT DATE`, ' Jun ', '/06/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT DATE` = REPLACE(`BAD DEBT DATE`, ' Jul ', '/07/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT DATE` = REPLACE(`BAD DEBT DATE`, ' Aug ', '/08/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT DATE` = REPLACE(`BAD DEBT DATE`, ' Sep ', '/09/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT DATE` = REPLACE(`BAD DEBT DATE`, ' Oct ', '/10/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT DATE` = REPLACE(`BAD DEBT DATE`, ' Nov ', '/11/')");
		$this->db->query("UPDATE _bad_debts_reinstate_data SET `BAD DEBT DATE` = REPLACE(`BAD DEBT DATE`, ' Dec ', '/12/')");

		$this->db->query("ALTER TABLE  `_bad_debts_reinstate_data` CHANGE  `LOAN NUMBER`  `LOAN NUMBER` VARCHAR( 128 ) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL , CHANGE  `BAD DEBT REMARKS`  `BAD DEBT REMARKS` VARCHAR( 128 ) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL , CHANGE  `BAD DEBT DATE`  `BAD DEBT DATE` VARCHAR( 128 ) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL , CHANGE  `BAD DEBT REINSTATE DATE`  `BAD DEBT REINSTATE DATE` VARCHAR( 128 ) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL , CHANGE  `LOAN AMOUNT`  `LOAN AMOUNT` VARCHAR( 128 ) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL");

		//Create bad debt recovery ledger
		if($this->db->get_first("SELECT COUNT(id) FROM ledgers WHERE name = 'Bad Debt Recovery'") == 0)
		{
			$this->db->query("INSERT INTO ledgers(name, ledger_type_id) VALUES('Bad Debt Recovery', '3')");
		}
		
		//Create receipts
		$sql = "
		INSERT INTO vouchers(date, transaction_type, pay_type, amount, narration, transaction_number, particulars, payment_type_id, entry_mode, ledger_id, book_ledger_id, book_id) 
		SELECT r.date, 'R', 'O', r.amount, CONCAT('Bad debt recovery for account ', d.account_number), r.transaction_number, '', r.payment_type_id, 'R', (SELECT id FROM ledgers WHERE name='Bad Debt Recovery'), (SELECT id FROM ledgers WHERE book_id = r.book_id), r.book_id
		FROM _bad_debts_reinstate_data bdrd
		LEFT JOIN disbursements d ON d.account_number = bdrd.`Loan Number` 
		LEFT JOIN repayments r ON r.disbursement_id = d.id 
		WHERE 
		r.date > concat(right(trim(`BAD DEBT DATE`), 4), '-', substring(trim(`BAD DEBT DATE`), 4, 2), '-', left(trim(`BAD DEBT DATE`), 2))
		";
		$this->db->query($sql) or die($sql);
		echo $this->db->affected_rows()." receipts created <br />";

		//Delete repayments
		$sql = "
		DELETE r.* 
		FROM _bad_debts_reinstate_data bdrd
		LEFT JOIN disbursements d ON d.account_number = bdrd.`Loan Number` 
		LEFT JOIN repayments r ON r.disbursement_id = d.id 
		WHERE 
		r.date > concat(right(trim(`BAD DEBT DATE`), 4), '-', substring(trim(`BAD DEBT DATE`), 4, 2), '-', left(trim(`BAD DEBT DATE`), 2))
		";
		$this->db->query($sql) or die($sql);
		echo $this->db->affected_rows()." repayments deleted <br />";

		//Mark loans as bad
		$d = $this->load->controller("disbursement");
		$goback = false;
		$result = $this->db->get_rows("SELECT `LOAN NUMBER` as account_number, concat(right(trim(`BAD DEBT DATE`), 4), '-', substring(trim(`BAD DEBT DATE`), 4, 2), '-', left(trim(`BAD DEBT DATE`), 2)) as date FROM _bad_debts_reinstate_data");
		foreach($result as $v)
		{
			$date = $v['date'];
			echo "$date<br />";
			$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE account_number = '{$v['account_number']}'");
			echo $disbursement_id." - ".$v['account_number']."<br /><br />";
			$d->declare_bad_debt($disbursement_id, "Bad Debt", $date, $goback);
		}
		die();
	}


	//made for sumo, never used, pending code. doesn't work. don't use
	//uses cash book and payment type = cash by default
	function bad_debt_recovery()
	{
		//Create bad debt recovery ledger if doesn't exist
		if($this->db->get_first("SELECT COUNT(id) FROM ledgers WHERE name = 'Bad Debt Recovery'") == 0)
		{
			$this->db->query("INSERT INTO ledgers(name, ledger_type_id) VALUES('Bad Debt Recovery', '3')");
		}
		
		//Create receipts
		$sql = "
		INSERT INTO vouchers(date, transaction_type, pay_type, amount, narration, transaction_number, particulars, payment_type_id, entry_mode, ledger_id, book_ledger_id, book_id) 

		SELECT date, 'R', 'O', recovery, CONCAT('Bad debt recovery for account ', account_number), '', '', (SELECT id FROM payment_types WHERE name = 'Cash'), 'R', (SELECT id FROM ledgers WHERE name='Bad Debt Recovery'), (SELECT id FROM ledgers WHERE name = 'Cash Book'), (SELECT id FROM books WHERE name = 'Cash Book')

		FROM _patch_bad_debt_recovery WHERE recovery > 0
		";
		$this->db->query($sql) or die($sql);
		echo $this->db->affected_rows()." receipts created <br />";
	}
	
	function bulk_goodwill_declaration()
	{
		$this->bulk_bad_debt_declaration("2");
	}

	function bulk_bad_debt_declaration($type = '1')
	{
		echo "Starting bad debt declaration: <br /><br />";
		set_time_limit(0);
		ini_set('memory_limit','256M');

		if($type == "1")
		{
			$table = "bulk_bad_debts";
			$type = "Bad Debt";
		}
		else if($type == "2")
		{
			$table = "bulk_goodwills";
			$type = "goodwill";
		}

		$sql = "SELECT DISTINCT t.account_number, t.date FROM `$table` t LEFT JOIN disbursements d ON t.account_number = d.account_number WHERE d.account_number IS NOT NULL";
		echo $sql."<br /><br />";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			$d = $this->load->controller("disbursement");
			$goback = false;
			while($r = mysqli_fetch_assoc($result))
			{
				$date = $r['date'];
				$account_number = $r['account_number'];

				$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE account_number = '$account_number'");
				echo "ID: $disbursement_id, Account: $account_number, Date: $date<br />";
				if($disbursement_id)
					$d->declare_bad_debt($disbursement_id, $type, $date, $goback);
			}
		}
		die();
	}
	
	function check_cron()
	{
		print_r(terminal("ps -e | grep cron"));
	}

	function generate_audit_report($controller = '', $method = '', $last_insert_id = '')
	{
		// $sql = "
		// SELECT val.*, CONCAT(controller, '/', method) as cm 
		// FROM vt_audit_log val 
		// LEFT JOIN audit_report ar ON val.id = ar.audit_log_id 

		// WHERE 
		// 	controller NOT IN('jscript', 'authentication', 'page', 'interview', 'loan_plan', 'db', 'cronjob', 'patch') AND 
		// 	method NOT IN('user_footprint', 'cumulation', 'print_borrower_statement', 'print_account_statement', 'print_form3', 'search', 'index', 'get_details', 'view', 'loan_summary', 'get_repayment_listing', 'global_search_ajax', 'get_followup_listing', 'global_search_ajax', 'calculate_repayment_from_disbursement', 'get_next_receipt_number', 'pdf', 'pl_pdf', 'loans', 'overdues_without_followup', 'ajax_request', 'cache_payment_due', 'calculate_repayment', 'global_search', 'new_ps_date_ajax', 'payment_schedules_ajax') AND 
		// 	val.audit_info != '{\"request\":{\"post\":[],\"get\":[]}}' AND ar.audit_log_id IS NULL ORDER BY id DESC LIMIT 200";

		$limit = "200";
		$order_clause = "ORDER BY id";

		if($controller)
		{
			$special_focus .= " AND controller = '$controller' ";
			$limit = "1000";
			$order_clause = "ORDER BY RAND()";
		}
		if($method)
		{
			$special_focus .= " AND method = '$method' ";
			$limit = "1000";
			$order_clause = "ORDER BY RAND()";
		}
		if($last_insert_id)
		{
			$special_focus .= " AND last_insert_id = '$last_insert_id' ";
			$limit = "1";
			$order_clause = "";
		}

		$sql = "
		SELECT val.*, CONCAT(controller, '/', method) as cm 
		FROM vt_audit_log val 
		LEFT JOIN audit_report ar ON val.id = ar.audit_log_id 

		WHERE 
			controller NOT IN('jscript', 'authentication', 'page', 'interview', 'loan_plan', 'db', 'cronjob', 'patch') AND 
			method NOT IN('user_footprint', 'cumulation', 'print_borrower_statement', 'print_account_statement', 'print_form3', 'search', 'index', 'get_details', 'view', 'loan_summary', 'get_repayment_listing', 'global_search_ajax', 'get_followup_listing', 'global_search_ajax', 'calculate_repayment_from_disbursement', 'get_next_receipt_number', 'pdf', 'pl_pdf', 'loans', 'overdues_without_followup', 'ajax_request', 'cache_payment_due', 'calculate_repayment', 'global_search', 'new_ps_date_ajax', 'payment_schedules_ajax') AND 
			CONCAT(val.request_method, val.params) != 'GET[]' AND 
			CONCAT(val.controller, val.method, val.request_method) != 'application_juneeditGET' AND 
			ar.audit_log_id IS NULL 

			$special_focus $order_clause LIMIT $limit";
		$result = $this->db->get_rows($sql);
		// var_dump($this->db->get_rows($sql));
		// echo $sql."<br />";

		// die();
		echo count($result)." rows fetched<br />";
		$entries = 0;
		
		foreach($result as $r)
		{
			$audit_data = array();
			$audit_info = json_decode($r['audit_info']);
			$audit_data['audit_log_id'] = $r['id'];
			$audit_data['user_id'] = $r['user_id'];
			$audit_data['created_on'] = $r['created_on'];
			$audit_data['audit_info'] = $r['audit_info'];
			// echo $r['cm'];
			if($r['cm'] == "application_june/add" || $r['cm'] == "application_june/giveloan" || $r['cm'] == "application_june/add")
			{
				$audit_data['action'] = "add";
				$audit_data['application_id'] = $this->db->mres($audit_info->disbursement_inserts->application1_id);
				$audit_data['disbursement_id'] = $this->db->mres($audit_info->disbursement_inserts->disbursement1_id);
				$audit_data['label'] = $this->db->mres($audit_info->request->post->application1_account_number);
				$audit_data['module'] = "disbursement";

				if($audit_data['disbursement_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "application/bulk_action" && $audit_info->request->post->bulk_action == "delete")
			{
				$audit_data['action'] = "delete";
				$audit_data['application_id'] = $this->db->mres($audit_info->request->post->id);
				
				$audit_data['disbursement_id'] = $this->db->get_first("SELECT disbursement_id FROM audit_report WHERE application_id = '{$audit_data['application_id']}' AND module='disbursement' AND action='add' ORDER BY created_on ASC LIMIT 1");
				$audit_data['label'] = $this->db->mres("SELECT label FROM audit_report WHERE application_id = '{$audit_data['application_id']}' AND module='disbursement' AND action='add' ORDER BY created_on ASC LIMIT 1");
				
				$audit_data['module'] = "disbursement";

				if($audit_data['disbursement_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "application_june/edit" && $r['request_method'] == "POST")
			{
				$audit_data['action'] = "edit";
				$audit_data['application_id'] = $this->db->mres($audit_info->request->get->id);
				$audit_data['disbursement_id'] = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '{$audit_data['application_id']}'");
				$audit_data['label'] = $this->db->mres($audit_info->request->post->application1_account_number);
				$audit_data['module'] = "disbursement";

				if($audit_data['disbursement_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "disbursement/print_all")
			{
				//var_dump($r);
				$audit_data['action'] = "print";
				$audit_data['disbursement_id'] = str_replace('["', '', str_replace('"]', '', $r['params']));
				$audit_data['application_id'] = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '{$audit_data['disbursement_id']}'");
				$audit_data['label'] = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '{$audit_data['disbursement_id']}'");
				$audit_data['module'] = "disbursement";

				$this->db->insert("audit_report", $audit_data);
				$entries++;
			}
			else if($r['cm'] == "repayment/add" || $r['cm'] == "payment_due/create_repayment")
			{
				$audit_data['action'] = "add";
				$audit_data['repayment_id'] = $this->db->mres($audit_info->last_insert_id);
				$audit_data['module'] = "repayment";

				$audit_data['disbursement_id'] = $this->db->get_first("SELECT disbursement_id FROM repayments WHERE id = '{$audit_data['repayment_id']}'");
				$audit_data['application_id'] = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '{$audit_data['disbursement_id']}'");
				$audit_data['label'] = $this->db->mres($audit_info->request->post->receipt_number);
				if(!$audit_data['label'])
					$audit_data['label'] = $this->db->get_first("SELECT receipt_number FROM repayments WHERE id = '{$audit_data['repayment_id']}'");

				if($audit_data['repayment_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "follow_up/add" || $r['cm'] == "payment_due/create_followup")
			{
				$audit_data['action'] = "add";
				$audit_data['followup_id'] = $this->db->mres($audit_info->last_insert_id);
				$audit_data['disbursement_id'] = $this->db->mres($audit_info->request->post->disbursement_id);
				$audit_data['application_id'] = $this->db->mres($audit_info->request->post->application_id);
				$audit_data['module'] = "followup";
				// print_r($audit_data);
				if($audit_data['followup_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "consolidate/loan")
			{
				$audit_data['action'] = "consolidate";
				$audit_data['module'] = "disbursement";

				$audit_data['application_id'] = $this->db->mres($audit_info->request->get->application_id);
				$audit_data['disbursement_id'] = $this->db->get_first("SELECT id FROM disbursements d WHERE application_id = '{$audit_data['application_id']}'");
				$audit_data['label'] = $this->db->get_first("SELECT d.account_number FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE ap.id = '{$audit_data['application_id']}'");

				if($r['request_method'] == "POST")
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "borrower/edit")
			{
				if($r['request_method'] == "POST")
					$audit_data['action'] = "edit";
				else if($r['request_method'] == "GET")
					$audit_data['action'] = "edit-open";
				
				$audit_data['borrower_id'] = $this->db->mres($audit_info->request->get->id);
				$audit_data['module'] = "borrower";

				if($audit_data['borrower_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "repayment/edit")
			{
				$audit_data['action'] = "edit";
				$audit_data['repayment_id'] = $this->db->mres($audit_info->request->get->id);
				$audit_data['application_id'] = $this->db->mres($audit_info->request->post->application_id);
				$audit_data['disbursement_id'] = $this->db->get_first("SELECT id FROM disbursements d WHERE application_id = '{$audit_data['application_id']}'");
				$audit_data['module'] = "repayment";
				$audit_data['label'] = $this->db->mres($audit_info->request->post->receipt_number);
				
				if($audit_data['repayment_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "payment_due/edit_repayment")
			{
				$audit_data['action'] = "edit";
				$audit_data['repayment_id'] = $this->db->mres($audit_info->request->post->repayment_id);
				$audit_data['disbursement_id'] = $this->db->mres($audit_info->request->post->disbursement_id);
				$audit_data['application_id'] = $this->db->get_first("SELECT application_id FROM disbursements d WHERE disbursement_id = '{$audit_data['disbursement_id']}'");
				$audit_data['module'] = "repayment";
				$audit_data['label'] = $this->db->mres($audit_info->request->post->receipt_number);
				
				if($audit_data['repayment_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "borrower/detailed_view")
			{
				$audit_data['action'] = "detailed-view";
				$audit_data['borrower_id'] = str_replace('["', '', str_replace('"]', '', $r['params']));
				$audit_data['module'] = "borrower";

				if($audit_data['borrower_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
		}
		echo "$entries entries made.<br />";

	}

	function create_accountant()
	{
		//permission grid items to create if they don't exist
		$this->create_permission("trial_balance:index");
		$this->create_permission("diagnose:index");
		$this->create_permission("audit_report:index");
		$this->create_permission("bank_review:index");

		//check for existing accountant role
		if($this->db->get_first("SELECT id FROM vt_roles WHERE name = 'Accountant'"))
			die("accountant already exists");

		$sql = "INSERT INTO vt_roles(name) VALUES('Accountant')";
		$this->db->query($sql);

		$role_id = $this->db->get_first("SELECT id FROM vt_roles WHERE name = 'Accountant'");

		$o = $this->load->controller("role");
		$o->_generate_permission($role_id);

		//permissions to disable
		$sql = "UPDATE vt_permissions vp LEFT JOIN vt_roles vr ON vr.id = vp.role_id LEFT JOIN vt_methods vm ON vp.method_id = vm.id LEFT JOIN vt_classes vc ON vm.class_id = vc.id SET vp.permission = '0' WHERE vr.name = 'Accountant' AND (vm.name IN('delete', 'edit', 'open_loan', 'close_loan', 'print_payment_due', 'loans', 'assign_agent', 'create_followup') OR vc.name IN ('consolidate', 'borrower', 'borrower_statement', 'follow_up', 'demand_letter', 'loan_plan') OR CONCAT (vc.name, '/', vm.name) IN('application/add', 'repayment/print_payment_due_without_contacts') )";
		$this->db->query($sql);

		//permissions to enable
		$sql = "UPDATE vt_permissions vp LEFT JOIN vt_roles vr ON vr.id = vp.role_id LEFT JOIN vt_methods vm ON vp.method_id = vm.id LEFT JOIN vt_classes vc ON vm.class_id = vc.id SET vp.permission = '1' WHERE vr.name = 'Accountant' AND (CONCAT (vc.name, '/', vm.name) IN('trial_balance/index', 'diagnose/index', 'audit_report/index', 'bank_review/index') )";
		$this->db->query($sql);

		//all data sharing rules
		$result = $this->db->query("SELECT id FROM vt_roles");
		while($r = mysqli_fetch_assoc($result))
		{
			$sql = "INSERT INTO vt_sharing_rules(class, receiver_class, receiver_id, provider_class, provider_id, permissions, enabled) VALUES('*', 'R', '$role_id', 'R', '{$r['id']}', 'VED', '1')";
			$this->db->query($sql);
		}

	}

	function create_techsupport_role()
	{
		//check for existing techsupport role
		if(!$this->db->get_first("SELECT id FROM vt_roles WHERE name = 'Techsupport'"))
		{
			$sql = "INSERT INTO vt_roles(name) VALUES('Techsupport')";
			$this->db->query($sql);
		}

		$role_id = $this->db->get_first("SELECT id FROM vt_roles WHERE name = 'Techsupport'");

		$o = $this->load->controller("role");
		$o->_generate_permission($role_id);

		// enable all permissions first
		$sql = "UPDATE vt_permissions vp LEFT JOIN vt_roles vr ON vr.id = vp.role_id LEFT JOIN vt_methods vm ON vp.method_id = vm.id LEFT JOIN vt_classes vc ON vm.class_id = vc.id SET vp.permission = '1' WHERE vr.name = 'Techsupport'";
		$this->db->query($sql);

		//permissions to disable
		$sql = "UPDATE vt_permissions vp LEFT JOIN vt_roles vr ON vr.id = vp.role_id LEFT JOIN vt_methods vm ON vp.method_id = vm.id LEFT JOIN vt_classes vc ON vm.class_id = vc.id SET vp.permission = '0' WHERE vr.name = 'Techsupport' AND (vm.name IN('delete', 'export', 'assign_agent') OR vc.name IN ('consolidate', 'agent_profit_loss', 'payment', 'receipt', 'book_transfer', 'trial_balance') OR CONCAT (vc.name, '/', vm.name) IN('reports/disable_dashboard', 'borrower/index', 'borrower/view') )";
		$this->db->query($sql);

		//all data sharing rules
		$result = $this->db->query("SELECT id FROM vt_roles");
		while($r = mysqli_fetch_assoc($result))
		{
			$sql = "INSERT INTO vt_sharing_rules(class, receiver_class, receiver_id, provider_class, provider_id, permissions, enabled) VALUES('*', 'R', '$role_id', 'R', '{$r['id']}', 'VED', '1')";
			$this->db->query($sql);
		}


		#Create VT_USER for the agent to be able to login.
		$username = "techsupport";
		$md5_password = "74cbd010ea302072f46315ec818195ad";
		$name = "Tech Support";
		$sql = "INSERT INTO vt_users(username, password, parent_id, is_enabled, theme, first_name) VALUES('$username', '$md5_password', '1', '1', 'blue2', '$name')";
		if($this->db->query($sql))
		{
			#GET vt_user_id FOR the agent
			$vt_user_id = $this->db->get_last_insert_id();
			#Create vt_user_role for the user
			$this->db->query("INSERT INTO vt_user_roles(user_id, role_id) VALUES('$vt_user_id', '$role_id')");
			
		}
	}

	function create_permission($string)
	{
		$array = explode(":", $string);
		$class = $array[0];
		$method = $array[1];

		//create the class if it doesnt exist
		if(!$this->db->get_first("SELECT id FROM vt_classes WHERE name = '$class'"))
		{
			$sql = "INSERT INTO vt_classes(name) VALUES('$class')";
			$this->db->query($sql);
		}

		//create the method if it doesnt exist
		$class_id = $this->db->get_first("SELECT id FROM vt_classes WHERE name = '$class'");
		if(!$this->db->get_first("SELECT id FROM vt_methods WHERE name = '$method' AND class_id = '$class_id'"))
		{
			$sql = "INSERT INTO vt_methods(name, class_id) VALUES('$method', '$class_id')";
			if(!$this->db->query($sql)) die($this->db->get_error());
		}

		//create the permission if it doesnt exist
		$method_id = $this->db->get_first("SELECT id FROM vt_methods WHERE name = '$method' AND class_id='$class_id'");
		$all_roles = $this->db->query("SELECT id FROM vt_roles");
		while($r = mysqli_fetch_assoc($all_roles))
		{
			$sql = "INSERT IGNORE INTO vt_permissions(role_id, method_id , permission) VALUES({$r['id']}, $method_id, '0')";
			$this->db->query($sql);
		}
	}

	function bulk_consolidation()
	{
		$loans = $this->db->get_rows("SELECT ABS(loan_amount) as loan_amount, TRIM(account_number) as account_number, consolidation_date, consolidation_fpd, consolidation_pf, consolidation_installment_count FROM _patch_bulk_consolidations");
		//print_r($loans);
		//die();

		foreach($loans as $l)
		{
			//mark existing PS inactive
			$sql = "UPDATE payment_schedule ps LEFT JOIN disbursements d ON ps.disbursement_id = d.id SET ps.skip = '2' WHERE d.account_number = '{$l['account_number']}' AND ps.deleted = 0";
			$this->db->query($sql) or die($sql);
			
			//create new PS
			for($i = 0; $i < $l['consolidation_installment_count']; $i++)
			{
				if($l['consolidation_pf'] == "daily")
					$interval = " + INTERVAL $i day";
				else if($l['consolidation_pf'] == "weekly")
					$interval = " + INTERVAL $i week";
				else if($l['consolidation_pf'] == "bi-weekly")
					$interval = " + INTERVAL $i*2 week";
				else if($l['consolidation_pf'] == "monthly")
					$interval = " + INTERVAL $i month";

				$principal = round($l['loan_amount']/$l['consolidation_installment_count'], 2);
				$last_p_adjust = $principal*$l['consolidation_installment_count'] - $l['loan_amount'];

				if($i == $l['consolidation_installment_count'] - 1)
					$principal -= $last_p_adjust;

				$application_id = $this->db->get_first("SELECT application_id FROM disbursements WHERE account_number = '{$l['account_number']}'");
				$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE account_number = '{$l['account_number']}'");

				$sql = "INSERT INTO payment_schedule(application_id, disbursement_id, date, principal, interest, amount) VALUES('$application_id', '$disbursement_id', '{$l['consolidation_fpd']}' $interval, '$principal', '0', '$principal')";
				$this->db->query($sql) or die($sql);
			}
			echo $l['account_number']." consolidated. <br />";
		}		
	}

	function set_giro_bank()
	{
		load_helper("loan");
		$did = $this->db->mres(G('disbursement_id'));
		$gb = $this->db->mres(G('giro_bank'));

		if($did AND $gb)
		{
			$sql = "UPDATE disbursements SET giro_bank = '$gb' WHERE id = '$did' AND giro_bank = '' LIMIT 1";
			if($this->db->query($sql))
			{
				$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '{$did}'");
				$link = get_disbursement_view_link($account_number);
				die("Giro Bank for <a href='$link'>$account_number</a> set to '$gb'");
			}
		}
	}
	function set_borrower_giro_bank()
	{
		load_helper("loan");
		$bid = $this->db->mres(G('borrower_id'));
		$gb = $this->db->mres(G('giro_bank'));

		if($bid AND $gb)
		{
			$sql = "UPDATE borrowers SET giro_bank = '$gb' WHERE id = '$bid' AND giro_bank = '' LIMIT 1";
			if($this->db->query($sql))
			{
				$uid = $this->db->get_first("SELECT uid FROM borrowers WHERE id = '{$bid}'");
				$link = get_borrower_view_link($uid);
				die("Giro Bank for <a href='$link'>$uid</a> set to '$gb'");
			}
		}
	}
	
	/*
	date: 2016-01-06
	author: Ryan
	use: fix download URL generated in autogeneration of SOA.
	*/
	function fix_last_soa_download_link($run_once='0') 
	{
		if($run_once && get_option('done_fix_last_soa_download_link')) 
		{
			echo "Already did on fixing SOA URL.";
			return false; die();
		}
		
		$options = $this->db->rows_assoc("select name from options where name like 'last_soa%_url'");
		echo '<pre>', print_r($files_append,true), '</pre>';
		foreach($options as $option)
		{
			$file_append = $option['name'];
			if($pos = strpos($file_append,'_url')) $file_append = substr($file_append,0,$pos);
			$file_append = str_replace('last_soa', '', $file_append);
			
			$path = "files/borrower_statements/bulk_statements$file_append.zip";
			set_option("last_soa{$file_append}_url", $path);
			set_option("last_soa{$file_append}_datetime", date("Y-m-d H:i:s"));
			$title = make_title(substr($file_append, 1));
			
			$link = BASEURL . $path;
			echo "<a href=\"$link\">Download Bulk Statements ($title)</a><br>";
		}
		echo "<p>Done.</p>";
		set_option('done_fix_last_soa_download_link', '1');
	}
	
	function mlcb_submit_loan_applications($starting_date = '', $ending_date = '', $echo = '1', $failed = 0)
	{
		/* get all loans starting from jan 25 2016 */
		$starting_date = $starting_date? $starting_date: '2016-01-25';
		$ending_date = $ending_date? $ending_date: date('Y-m-d');
		$sql = "SELECT id, date, 
		(SELECT dp_ref FROM dp_ref_log WHERE module = 'application' AND reference_id = a.id ORDER BY id DESC LIMIT 1) as mlcb_ref_no 
		FROM applications a where date >= '$starting_date' AND date <= '$ending_date'";
		// FROM applications a where date >= '2016-01-25' $date";
		
		if($failed)
			$sql .= " HAVING mlcb_ref_no = 'Failed'";
		
		$sql .= " ORDER BY date,id";
		
		// die($sql);
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$ids[] = $r['id'];
			}
		}
		// echo '<pre>' , print_r($ids,true),'</pre>'; die;
	
		$o = $this->load->controller("application");
		/* for each application id */
		// $cnt = 0;
		foreach($ids as $id)
		{
			if($echo) echo "--------------------<br>";
			$messages = $o->submit_to_mlcb($id, array(), false, false);
			if($echo)
			{
				foreach($messages as $key => $message)
				{
					if($key == 'info') echo "<p style='color:#33C3CF'>$message</p>";
					if($key == 'error') echo "<p style='color:#a00'>$message</p>";
					if($key == 'success') echo "<p style='color:#0a0'>$message</p>";
				}
			}
			flush();
			ob_flush();
			// if(++$cnt >= 2) break;
		}
		$show_starting_date = showdate($starting_date, get_option('date_input_format' , '%d-%m-%Y'));
		$show_ending_date = showdate($ending_date, get_option('date_input_format' , '%d-%m-%Y'));
			
		if($echo) echo "<p style='color:#0a0'>Done submitting all loans from $show_starting_date to $show_ending_date.</p>";
		
	}
	
	//Failed repayment only = patch/mlcb_submit_repayments/2016-06-30/2016-07-30/0/1
	//starting jan 25 upto current date = patch/mlcb_submit_repayments OR patch/mlcb_submit_repayments/2016-01-25/0/0/1
	//starting_date, ending_date, echo?, failed? = patch/mlcb_submit_repayments/2016-06-30/2016-07-04/1/1
	function mlcb_submit_repayments($starting_date = '', $ending_date = '', $echo = '1', $failed = 0)
	{
		/* get all repayments starting from jan 25 2016 */
		$starting_date = $starting_date? $starting_date: '2016-01-25';
		$ending_date = $ending_date? $ending_date: date('Y-m-d');
		$sql = "SELECT r.id, r.date, 
		IF(r.book_id = (SELECT id FROM books WHERE name = 'Bad Debt Book'), 
			'BD', 
			IF(r.book_id = (SELECT id FROM books WHERE name = 'Goodwill Book'), 
				'CO', 
				IF(d.status = '1' AND r.book_id NOT IN (SELECT id FROM books WHERE name IN ('Bad Debt Book','Goodwill Book')) AND r.id = (SELECT id FROM repayments WHERE disbursement_id=d.id AND deleted = 0 order by date DESC, id DESC limit 1),
					'CL'
					,''
				)
			)
		) as PayStt, 
		(SELECT action FROM dp_ref_log WHERE module = 'repayment' AND reference_id = r.id ORDER BY id DESC LIMIT 1) as mlcb_ref_action, 
		(SELECT dp_ref FROM dp_ref_log WHERE module = 'repayment' AND reference_id = r.id ORDER BY id DESC LIMIT 1) as mlcb_ref_no 
		FROM repayments r LEFT JOIN disbursements d on r.disbursement_id = d.id where r.date >= '$starting_date' AND r.date <= '$ending_date' AND r.deleted = 0";
		
		if($failed)
			$sql .= " HAVING mlcb_ref_no = 'Failed'";
		
		$sql .= " ORDER BY r.date,r.id";
		
		// die($sql);
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			// $cnt = 0;
			$o = $this->load->controller("repayment");
			if($echo) echo '<style>.redtext{color:#a00; .greentext{color:#0a0;}</style>';
			while($r = mysqli_fetch_assoc($result))
			{
				if($echo) echo "--------------------<br>";
				if($r['PayStt'] == "BD") 
					$o->is_bad_debt_repayment = true;
				elseif($r['PayStt'] == "CO") 
					$o->is_goodwill_repayment = true;
				elseif($r['PayStt'] == "CL") 
					$o->is_closed_loan = true;
				
				if($echo) echo "<p>$message</p>";
				
				$is_reverse = ($r['mlcb_ref_no'] == "Failed" && $r['mlcb_ref_action'] == "loan_payment_reverse")? true: false;
				// print_r( array($r, $is_reverse, false, false) ); continue;
				$message = $o->submit_to_mlcb($r['id'], $is_reverse, false, false);
				if($echo && $message) echo "<p>$message</p>";
				
				flush();
				ob_flush();
				// if(++$cnt >= 2) break;
				
				/* set back to default value */
				$o->is_bad_debt_repayment = $o->is_goodwill_repayment = $o->is_closed_loan = false;
			}
			
			$show_starting_date = showdate($starting_date, get_option('date_input_format' , '%d-%m-%Y'));
			$show_ending_date = showdate($ending_date, get_option('date_input_format' , '%d-%m-%Y'));
			
			if($echo) echo "<p style='color:#0a0'>Done submitting all repayments from $show_starting_date to $show_ending_date.</p>";
		}
	}
	
	function mlcb_submit_loans_and_repayments_today()
	{
		$now = date('Y-m-d');
		$this->mlcb_submit_repayments($now, $now, 0);
	}
	
	function mlcb_submit_failed_loans_and_repayments_today()
	{
		$now = date('Y-m-d');
		$this->mlcb_submit_loan_applications($now, $now, 0, 1);
		$this->mlcb_submit_repayments($now, $now, 0, 1);
	}
	
	function mlcb_submit_psv_loans()
	{
		set_time_limit(0);
		ini_set('memory_limit','256M');

		/* Get all loans. The same list of loans in the second set of PSV files (in reports.php) */
		$sql = "SELECT ap.id, d.id as did 
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		WHERE 
		(
			(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND date <= '2015-10-01' AND deleted = 0)) > 0 OR 
			(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) > '2015-10-01' OR 
			d.status = '0' OR 
			(d.status = '2' AND (SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '2015-02-12')
		)";
		$result = $this->db->query($sql);
		$loans = array();
		if(mysqli_num_rows($result) > 0)
		{
			$o = $this->load->controller("application");
			echo '<style>p {margin:0;}</style>';
			// $cnt = 0;
			while($r = mysqli_fetch_assoc($result))
			{
				$loans[] = $r;
				/* submit loan to MLCB */
				echo "--------------------Loan Application: {$r['id']}<br>";
				$messages = $o->submit_to_mlcb($r['id'], array(), false, false);
				// $messages = array('error'=>"err test ",'info'=>"info test did={$r['did']}",'success'=>'succ test');
				foreach($messages as $key => $message)
				{
					if($key == 'info') echo "<p style='color:#33C3CF'>$message</p>";
					if($key == 'error') echo "<p style='color:#a00'>$message</p>";
					if($key == 'success') echo "<p style='color:#0a0'>$message</p>";
				}
				flush();
				ob_flush();
				$message = '';
				echo '<br>';
				// if($cnt++ >= 10) break;
			}
			echo "<p style='color:#0a0'>Done submitting all loans.</p><br><br>";
		}
		
		
		// /* Process repayments */
		// echo "<style>.left-margin { margin-left:10px; font-size: 12px; }</style>";
		// foreach($loans as $loan)
		// {
		// 	$this->mlcb_submit_psv_loan_repayments( $loan['did'] );
		// }
		// if(count($loans)) echo "<p style='color:#0a0'>Done submitting all repayments.</p><br><br>";
	}
	
	function mlcb_submit_psv_loan_repayments()
	{
		set_time_limit(0);
		ini_set('memory_limit','256M');

		/* Get all loans. The same list of loans in the second set of PSV files (in reports.php) */
		$sql = "SELECT ap.id, d.id as did 
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		WHERE 
		(
			(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND date <= '2015-10-01' AND deleted = 0)) > 0 OR 
			(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) > '2015-10-01' OR 
			d.status = '0' OR 
			(d.status = '2' AND (SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '2015-02-12')
		)";
		$result2 = $this->db->query($sql);
		if(mysqli_num_rows($result2) > 0)
		{
			while($r2 = mysqli_fetch_assoc($result2))
			{
				$disbursement_id = $r2['did'];
				/* Get all repayments of a single loan and submit to mlcb */
				$sql = "SELECT r.id,
				IF(r.book_id = (SELECT id FROM books WHERE name = 'Bad Debt Book'), 
					'BD', 
					IF(r.book_id = (SELECT id FROM books WHERE name = 'Goodwill Book'), 
						'CO', 
						IF(d.status = '1' AND r.book_id NOT IN (SELECT id FROM books WHERE name IN ('Bad Debt Book','Goodwill Book')) AND r.id = (SELECT id FROM repayments WHERE disbursement_id=d.id AND deleted = 0 order by date DESC, id DESC limit 1),
							'CL'
							,''
						)
					)
				) as PayStt 
				FROM repayments r LEFT JOIN disbursements d on r.disbursement_id = d.id where r.disbursement_id = '$disbursement_id' AND r.deleted = 0"; 
				//die($sql);
				$result = $this->db->query($sql);
				if(mysqli_num_rows($result) > 0)
				{
					$o = $this->load->controller("repayment");
					echo "--------------------Repayments. (Disbursement ID:$disbursement_id)<br>";
					// $cnt = 0;
					while($r = mysqli_fetch_assoc($result))
					{
						if($r['PayStt'] == "BD") 
							$o->is_bad_debt_repayment = true;
						elseif($r['PayStt'] == "CO") 
							$o->is_goodwill_repayment = true;
						elseif($r['PayStt'] == "CL") 
							$o->is_closed_loan = true;
						
						$message = $o->submit_to_mlcb($r['id'], false, false);
						$message .= 'Repayment Info:'.print_r($r, true);
						echo "<p class='left-margin'>$message</p><br>";
						flush();
						ob_flush();
						$message = '';
						
						/* set back to default value */
						$o->is_bad_debt_repayment = $o->is_goodwill_repayment = $o->is_closed_loan = false;
						// if($cnt >= 3) break;
					}
				}
			}
		}
	}
	
	function fix_negative_os_principal_loans()
	{
		set_time_limit(0);
		ini_set('memory_limit','256M');

		$sql = "SELECT ap.id as aid, d.id as did, d.account_number as account_number, d.status as d_status, d.imported_LonAppNo as imported_LonAppNo, 
		d.mlcb_application_id as LonAppNo, ap.vt_user_id as UsrId, 
		d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = ap.id AND cheque_dishonour != 1 AND deleted = 0) as os_principal 
		FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id 
		WHERE d.status = 0 AND ap.deleted = 0 
		HAVING os_principal < 0;";
		$loans = $this->db->rows_assoc($sql); 
		
		$update_cnt = $submit_cnt = 0;
		$ids = array();
		
		echo '<style>.green{color:#56c046}.red{color:#df5640}.info{color:#2384c6}</style>';
		foreach($loans as $loan)
		{
			if( $this->db->update_record('disbursements', array('status' => '1'), "id = '{$loan['did']}'") )
			{
				$loan_id = $loan['did'];
				$update_cnt++;
				echo "<span class='green'>Loan ({$loan['account_number']}) is successfully closed.</span><br>";
				
				// echo 'loan<pre>', print_r($loan, true), '</pre>';
				$response = $this->mlcb_submit_zero_repayment($loan);
				if( $response['error'] === false ) //if submitted successfully
				{
					$submit_cnt++;
					echo "<span class='green'>Zero Repayment sent to MLCB.</span><br>";
				}
				else
				{
					$error_message = $response['message'];
					echo "Error on submit_zero_repayment: <span class='red'>{$error_message}</span><br>";
					if($response['request_data'])
						echo "request data: <span class='red'>{$response['request_data']}</span><br>";
					
					if(strpos($error_message, 'Status:CLOSED') !== false){
						//Loan is already CLOSED.
					}
					else
					{
						//bring back the loan status to it's old status
						if($this->db->update_record('disbursements', array('status' => $loan['d_status']), "id = '{$loan['did']}'"))
						{
							$stats = array('Active', 'Closed', 'Bad Debt');
							$status = $loan['d_status'];
							$loan_id = 0;
							$update_cnt--;
							echo "<span class='info'>Loan ({$loan['account_number']}): status brought back to '{$stats[$status]}'.</span><br>";
						}
					}
					
				}
				if($loan_id) $ids[] = $loan_id;
				
				echo '--------------<br>';
				flush(); ob_flush();
			}
			else
			{
				echo $this->db->error_message() . '<br>';
			}
		}
		
		//log disbursement ids which status are successfully closed.
		if(count($ids))
		{
			$data = array('user' => session_get('username'), 'd_id' => implode(',', $ids));
			set_option('_fixed_nega_os_principal_loans_' . date('YmdHis'), json_encode($data));
		}
		
		if(is_array($loans) && count($loans)) echo '<br>';
		
		echo "<span class='info'>$update_cnt loan(s) successfully closed.</span><br>";
		echo "<span class='info'>$submit_cnt repayment(s) successfully submit to MLCB.</span><br>";
		
		if(!is_array($loans) || count($loans) == 0) echo "<span class='info'>No negative loans found.</span><br>";
		echo 'Done.';
		die;
	}
	
	private function mlcb_submit_zero_repayment( $loan )
	{
		$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
		$url = "http://$mlcb_ip/dpapi/submit.php";

		if(get_option("enable_mlcb_direct_connection"))
			$url = site_url("dpapi/submit");

		$r = $loan; 

		$r['ApiKey'] = get_option('mlcb_api_key');
		$r['ApiSec'] = get_option('mlcb_api_secret');
		$r['MLId'] = get_option("registration_number");
		
		$ref_id = $r['PayRefNo'] = intval( get_option('last_zero_repayment_PayRefNo', 0) + 1 );
		set_option('last_zero_repayment_PayRefNo', $r['PayRefNo']);
		
		$r['PayDat'] = date('d/M/Y');
		
		$r['PayAmt'] = $r['PayIntAmt'] = $r['PayUpfFee'] = $r['PayLatFee'] = $r['PayAdmFee'] = $r['PayOthFee'] = '0.00';
		
		$r['PayStt'] = 'CL';
		
		//if there is no mlcb_application ID then set LonAppNo to account_number
		if(!$r['LonAppNo']) 
		{
			$r['LonAppNo'] = $r['account_number'];
		}
		
		// $r['LonAppNo'] = $r['LonAppNo'] ? $r['LonAppNo'] : $r['LonAgrNo'];
		
		$prefix_start_account_number = get_option("prefix_start_account_number");
		$prefix_start_application_id = $this->db->get_first("SELECT id FROM applications WHERE account_number = '$prefix_start_account_number'");
		$mlcb_application_number_prefix = '';
		
		$application_id = $r['aid'];
		if($application_id > $prefix_start_application_id) 
			$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
		
		$r['LonAppNo'] = $mlcb_application_number_prefix.$r['LonAppNo'];
		$r['LonAppNo'] = $r['imported_LonAppNo'] ? $r['imported_LonAppNo'] : $r['LonAppNo'];
		
		// $r['LonAgrNo'] = get_option("mlcb_application_number_prefix").$r['LonAgrNo'];
		
		$r['PayRefNo'] = $mlcb_application_number_prefix.$r['PayRefNo'];
		
		$request_data = array(
			'MLInf' => array(
				'MLId' => $r['MLId'],
				'UsrId' => $r['UsrId'],
				'ApiKey' => $r['ApiKey'],
				'ApiSec' => $r['ApiSec'],
			), 
			'LonPayInf' => array(
				'LonAppNo' => $r['LonAppNo'],
				'PayRefNo' => $r['PayRefNo'],
				'PayDat' => $r['PayDat'],
				'PayAmt' => $r['PayAmt'],
				'PayIntAmt' => $r['PayIntAmt'],
				'PayUpfFee' => $r['PayUpfFee'],
				'PayLatFee' => $r['PayLatFee'],
				'PayAdmFee' => $r['PayAdmFee'],
				'PayOthFee' => $r['PayOthFee'],
				'PayStt' => $r['PayStt'],
			), 
		);
		// echo 'request_data<pre>', print_r($request_data, true), '</pre>';
		// echo 'r<pre>', print_r($r, true), '</pre>';
		// die;
		
		$params['function'] = "SubmitLoanPayment";
		$params['request_data'] = $request_data;
		
		$params_array = $params;
		$params = http_build_query($params);
		
		$c = curl_init();
		$options = array( 
			CURLOPT_RETURNTRANSFER	=> true,
			CURLOPT_FOLLOWLOCATION	=> true,
			CURLOPT_SSL_VERIFYHOST	=> false,
			CURLOPT_SSL_VERIFYPEER	=> false,
			CURLOPT_USERAGENT		=> 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
			CURLOPT_URL				=> $url ,
			CURLOPT_SSLCERT			=> "mlas.pem",
			CURLOPT_SSLCERTPASSWD	=> "abcd",
			CURLOPT_POSTFIELDS		=> $params,
		);
		curl_setopt_array($c, $options);
		$output = curl_exec($c);
		$oa = json_decode($output);
		
		if($oa->SubLonPayRes->Stt == "Failed")
		{
			$message = $oa->SubLonPayRes->Err;
			
			$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $ref_id, 'action' => 'loan_payment', 'module' => 'patch', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
			return array( 'error' => true, 'message' => $message, 'request_data' => json_encode($params_array) );
		}
		/* (2016-02-25)Ryan: 
		Some unexpected errors go here. 
		Resolves the issue where the system displays success mlcb submission when $oa is null because the $output returns an invalid json string.
		Based on my test, all issues are related to SOAP-ERROR so the code below will filter the string to get only the soap error message part.
		But added also a condition to get the first 497 characters of a long string $output value if $output is not related to soap error.
		*/
		elseif(!$oa)
		{
			if(strpos($output, 'SOAP-ERROR') !== false)
			{ 
				$start = strpos($output, 'SOAP-ERROR'); 
				$length = strpos($output, '"', $start) - $start; 
				$message = substr($output, $start, $length);
			}
			else
			{
				$message = substr($output, 0, 497) . '...';
			}
			
			$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $ref_id, 'action' => 'loan_payment', 'module' => 'patch', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
			return array( 'error' => true, 'message' => $message, 'request_data' => json_encode($params_array) );
		}
		else
		{
			$message = 'Repayment submitted to MLCB succesfully.';
			
			$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => $oa->SubLonPayRes->DPRef, 'reference_id' => $ref_id, 'action' => 'loan_payment', 'module' => 'patch', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
			return array( 'error' => false, 'message' => $message );
		}
		
		return array( 'error' => true, 'message' => $message, 'request_data' => json_encode($params_array) );
	}
	
	function check_cron_runtime($date = '')
	{
		$prev_date = get_option('last_sent_date_cron_runtime');
		
		//set a default date. default = yesterday's date.
		if(!$date) $date = date('Y-m-d', strtotime("-1 days"));
		
		//if previous date is the same as date then stop from here.
		if($date == $prev_date && $prev_date) 
		{
			echo "Cron issue: Sending an email more than once daily is not allowed. Already sent an email at ". showdate($date, get_option('date_input_format' , '%d-%m-%Y')) .".";
			return false;
		}
		
		// $sql = "SELECT * FROM vt_cronlogs WHERE DATE(created_on) = '$date'";
		$date2 = date('Y-m-d', strtotime($date . "+1 days"));
		$sql = "SELECT * FROM vt_cronlogs WHERE created_on >= '$date' AND created_on < '$date2';";

		$cronlogs = $this->db->get_rows($sql); 
		
		$tasks = $long_tasks = array();
		foreach($cronlogs as $r)
		{
			if(strpos($r['message'], "Cron starts") === 0)
			{
				$start_datetime = $r['created_on'];
				$data = array('start_datetime' => $start_datetime);
			}
			
			if(strpos($r['message'], "Cron finished") === 0)
			{
				$data['task_list'][] = str_replace('Cron finished ', '', $r['message']);
			}
			
			if(strpos($r['message'], "Cron stops") === 0)
			{
				$end_datetime = $r['created_on'];
				$data['end_datetime'] = $end_datetime;
				$diff = strtotime($end_datetime) - strtotime($start_datetime);
				$data['diff'] = $diff;
				
				$tasks[$start_datetime] = $data;
				// var_dump($tasks); die;
				
				//if execution time is more than 5mins, send an email
				if($diff > (60*5))
				{
					$long_tasks[$start_datetime] = $data;
				}
			}
		}
		
		
		if(!is_array($long_tasks) || !count($long_tasks))
		{
			echo "Cron issue: Good work. No cron issues were found.";
			return false;
		}
		
		$message = $this->load->view('reports/cronlogs', array( 'tasks' => $long_tasks, 'date' => $date), true);
		// echo $message; die;
		
		//send an email
		$this->__send_email(1, 'Cronlog Issue', $message, array('nathan@sivren.com', 'puneet.pugalia@gmail.com'));
		set_option('last_sent_date_cron_runtime', $date);
	}
	
	function check_last_cron_runtime()
	{
		$prev_date = get_option('last_sent_date_cron_runtime');
		$curr_date = date("Y-m-d");
		
		//process this script one time for a single day
		if($curr_date > $prev_date)
		{
			//get the difference of last cron start and last cron stop.
			$r = $this->db->get_row("SELECT created_on, id FROM vt_cronlogs WHERE message = 'Cron stops' ORDER BY id DESC LIMIT 1;");
			if($r)
			{
				$end_datetime = $r['created_on'];
				$sql = "SELECT created_on, id FROM vt_cronlogs WHERE message = 'Cron starts' AND id < '{$r['id']}' ORDER BY id DESC LIMIT 1;";
				$r2 = $this->db->get_row($sql);
				if($r2)
				{
					$start_datetime = $r2['created_on'];
					$diff = strtotime($end_datetime) - strtotime($start_datetime);
					
					// echo "Start = $start_datetime; End = $end_datetime; Diff = $diff <br>"; 
					
					//if execution time is more than 5mins, send an email
					if($diff > (60*5))
					{
						$message = "Cron runtime exceeds 5 minutes.<br> Lender: <strong>" . get_option('lender_name') . "</strong><br>";
						$message .= "Cron runtime: <strong>$diff secs.</strong>, Start time: <strong>{$r2['created_on']}</strong>, End time: <strong>{$r['created_on']}</strong>.<br><br>";
						
						$sql = "SELECT message FROM vt_cronlogs WHERE id BETWEEN {$r2['id']} AND {$r['id']} AND message like 'Cron finished%'";
						$r3 = $this->db->get_rows($sql); 
						if($r3)
						{
							$message .= 'Task List:<ol>';
							foreach($r3 as $row) 
							{
								$message .= '<li>'. str_replace('Cron finished ', '', $row['message']) .'</li>';
							}
							$message .= '</ol><br>';
						}
						else 
						{
							$message .= 'No tasks found in cronlogs<br>';
						}
						
						$this->__send_email(1, 'Cronlog Issue', $message, array('nathan@sivren.com', 'puneet.pugalia@gmail.com'));
						set_option('last_sent_date_cron_runtime', date('Y-m-d'));
					}
					else
					{
						echo "Excution time = $diff";
					}
				}
				else
				{
					echo "Could not get Cron Start datetime.";
				}
			}
			else
			{
				echo "Could not get Cron End datetime.<br>";
			}
		}
	}

	function switch_borrower($from_borrower_id, $to_borrower_id)
	{
		$this->db->query("UPDATE applications SET borrower_id = '$to_borrower_id' WHERE borrower_id = '$from_borrower_id'");
		$this->db->query("UPDATE applications SET new_surety_id = '$to_borrower_id' WHERE new_surety_id = '$from_borrower_id'");
		$this->db->query("UPDATE vouchers SET ledger_id = (SELECT ledger_id FROM borrowers WHERE id = '$to_borrower_id') WHERE borrower_id = '$from_borrower_id' AND ledger_id = (SELECT ledger_id FROM borrowers WHERE id = '$from_borrower_id')");
		$this->db->query("UPDATE vouchers SET book_ledger_id = (SELECT ledger_id FROM borrowers WHERE id = '$to_borrower_id') WHERE borrower_id = '$from_borrower_id' AND book_ledger_id = (SELECT ledger_id FROM borrowers WHERE id = '$from_borrower_id')");
		$this->db->query("UPDATE vouchers SET borrower_id = '$to_borrower_id' WHERE borrower_id = '$from_borrower_id'");
		
		echo "Customer id $from_borrower_id mapped to $to_borrower_id<br />";
	}
	
	function __send_email($profile_id, $subject, $message, $recipient)
	{
		//fetch the profile details
		$result = $this->db->query("SELECT ep.* , ss.host , ss.port , ss.encryption , ss.require_auth , ss.name as smtp_name FROM vt_email_profiles ep LEFT JOIN vt_smtp_servers ss ON ep.smtp_server_id = ss.id WHERE ep.id = '$profile_id'");
		
		if( !$result )
		{
			echo 'Database query error: ' . $this->db->error_message();
			return false;
		}
		
		$r = mysqli_fetch_assoc($result);
		if(!$r['smtp_name'])
		{
			echo 'Could not get an email profile.';
			return false;
		}
		
		$this->load->helper('email2');
		
		$options = array(
			'subject' => $subject ,
			'message' => $message ,
			
			'recipient' => $recipient ,
			
			'smtp_name' => $r['smtp_name'] , 
			
			'replyto_name' => $r['replyto_name'] , 
			'replyto_address' => $r['replyto_address'] ,
			
			'smtp_details' => array(
				'require_auth' => $r['require_auth'] , 
				'encryption' => $r['encryption'] ,
				'host' => $r['host'] ,
				'port' => $r['port'] ,
				'username' => $r['username'] ,
				'password' => $r['password'] ,
			) ,
		);
		
		return Email2::send($options);
	}

	function soonseng_goodwill_breakdown()
	{
		//mark gwp
		$sql = "UPDATE repayments r LEFT JOIN _rep_payment rp ON r.receipt_number = rp.strReceiptRefNbr 
		SET r.account_number = CONCAT(r.account_number, '-gwp')
		WHERE 
			r.deleted = 0 AND 
			r.amount > 0 AND 
			r.principal > 0 AND 
			amount - (principal+interest+late_fee+late_interest+legal_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+acceptance_fee+renewal_fee) = rp.mOtherPermittedFee AND 
			interest+late_fee+late_interest+legal_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+acceptance_fee+renewal_fee = 0 AND 
			amount - (principal+interest+late_fee+late_interest+legal_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+acceptance_fee+renewal_fee) != 0";
		$this->db->query($sql);

		$sql = "update repayments SET principal = principal + (amount - (principal+interest+late_fee+late_interest+legal_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+acceptance_fee+renewal_fee)) WHERE account_number LIKE '%-gwp%'";
		$this->db->query($sql);

		// $sql = "DELETE v.* FROM vouchers v LEFT JOIN repayments r ON v.reference_number = r.id AND v.transaction_type = 'R' AND v.pay_type = 'R' WHERE r.account_number LIKE '%-gwp%'"

		load_helper("voucher");

		$result = $this->db->query("SELECT id, date, disbursement_id FROM repayments WHERE account_number LIKE '%-gwp%'");
		while($r = mysqli_fetch_assoc($result))
		{
			//delete vouchers
			$this->db->query("DELETE * FROM vouchers WHERE reference_number = {$r['id']} AND v.transaction_type = 'R' AND v.pay_type = 'R'");
			//create voucehrs
			create_repayment_vouchers($r['id']);

			//open loan
			$this->db->query("UPDATE disbursements SET status = '0' WHERE id = '{$r['disbursement_id']}'");
			//declare goodwill
			$d = $this->load->controller("disbursement");
			$d->declare_bad_debt($r['disbursement_id'], "goodwill", $r['date'], false);
		}

		//update repayments set account_number = REPLACE(account_number, '-gwp', '') WHERE account_number LIKE '%-gwp%';

	}

	function temp_audit_report_display()
	{
		load_helper("loan");

		$result = $this->db->query("SELECT * FROM _temp_audit_report");
		echo "<table>";
		echo "<tr>";
		echo "<th>Account Number</th>";
		echo "<th>B1 UID</th>";
		echo "<th>B1 Name</th>";
		echo "<th>Giro_bank_id</th>";
		echo "<th>Giro_bank/batch</th>";
		echo "<th>Bank_account_number</th>";
		echo "<th>Giro_branch</th>";
		echo "<th>Giro_account_number</th>";
		echo "<th>Giro_approval_date</th>";
		echo "<th>Current Giro_bank_id</th>";
		echo "<th>Current Giro_bank/batch</th>";
		echo "<th>Current Bank_account_number</th>";
		echo "<th>Current Giro_branch</th>";
		echo "<th>Current Giro_account_number</th>";
		echo "<th>Current Giro_approval_date</th>";
		echo "</tr>";
		while($r = mysqli_fetch_assoc($result))
		{
			$audit_info = json_decode($r['audit_info']);
			$disbursement_id = $r['disbursement_id'];
			// echo "$disbursement_id<Br />";
			// die($audit_info);
			// $audit_info = ;

			$borrower1_giro_bank_id = $audit_info->request->post->borrower1_giro_bank_id;
			$borrower1_giro_bank = $audit_info->request->post->borrower1_giro_bank;
			$borrower1_bank_account_number = $audit_info->request->post->borrower1_bank_account_number;
			$borrower1_giro_branch = $audit_info->request->post->borrower1_giro_branch;
			$borrower1_giro_account_number = $audit_info->request->post->borrower1_giro_account_number;
			$borrower1_giro_approval_date = $audit_info->request->post->borrower1_giro_approval_date;

			$borrower1_uid = $audit_info->request->post->borrower1_uid;
			$borrower1_name = $audit_info->request->post->borrower1_name;

			//get current data
			$result2 = $this->db->query("SELECT b.giro_bank_id, b.giro_bank, b.bank_account_number, b.giro_branch, b.giro_account_number, b.giro_approval_date FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON b.id = ap.borrower_id WHERE d.id = '$disbursement_id'");
			// echo "SELECT b.giro_bank_id, b.bank_account_number, b.giro_branch, b.giro_account_number, b.giro_approval_date FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON b.id = ap.borrower_id WHERE d.id = '$disbursement_id'";
			// die();
			$r2 = mysqli_fetch_assoc($result2);
			if(
				$r2['giro_bank_id'] != $borrower1_giro_bank_id || 
				$r2['bank_account_number'] != $borrower1_bank_account_number || 
				$r2['giro_branch'] != $borrower1_giro_branch || 
				$r2['giro_account_number'] != $borrower1_giro_account_number 
				// || $r2['giro_approval_date'] != $borrower1_giro_approval_date
			)
			{
				echo "<tr>";
				echo "<td>".$r['label']."</td>";
				echo "<td><a href='".get_borrower_view_link($borrower1_uid)."'>$borrower1_uid</a></td>";
				echo "<td>$borrower1_name</td>";
				echo "<td>$borrower1_giro_bank_id</td>";
				echo "<td>$borrower1_giro_bank</td>";
				echo "<td>$borrower1_bank_account_number</td>";
				echo "<td>$borrower1_giro_branch</td>";
				echo "<td>$borrower1_giro_account_number</td>";
				echo "<td>$borrower1_giro_approval_date</td>";
				echo "<td>{$r2['giro_bank_id']}</td>";
				echo "<td>{$r2['giro_bank']}</td>";
				echo "<td>{$r2['bank_account_number']}</td>";
				echo "<td>{$r2['giro_branch']}</td>";
				echo "<td>{$r2['giro_account_number']}</td>";
				echo "<td>{$r2['giro_approval_date']}</td>";
				echo "</tr>";
			}
			else
			{
				// echo "matched";
			}
		}
		echo "</table>";
	}

	function temp_audit_report_display_2()
	{
		load_helper("loan");

		$result = $this->db->query("SELECT * FROM _temp_audit_report_2");
		echo "<table>";
		echo "<tr>";
		echo "<th>Account Number</th>";
		echo "<th>B1 UID</th>";
		echo "<th>B1 Name</th>";
		
		echo "<th>giro_account_number</th>";
		echo "<th>giro_approval_date</th>";
		echo "<th>giro_bank_id</th>";
		echo "<th>dda_number</th>";
		echo "<th>Giro Bank/Batch</th>";

		echo "<th>Current giro_account_number</th>";
		echo "<th>Current giro_approval_date</th>";
		echo "<th>Current giro_bank_id</th>";
		echo "<th>Current dda_number</th>";
		echo "<th>Current Giro Bank/Batch</th>";

		echo "</tr>";
		while($r = mysqli_fetch_assoc($result))
		{
			$audit_info = json_decode($r['audit_info']);
			$disbursement_id = $r['disbursement_id'];

			$giro_account_number = $audit_info->request->post->giro_account_number;
			$giro_approval_date = $audit_info->request->post->giro_approval_date;
			$giro_bank_id = $audit_info->request->post->giro_bank_id;
			$dda_number = $audit_info->request->post->dda_number;
			$giro_bank = $audit_info->request->post->giro_bank;
			$disbursement_id = $audit_info->request->post->disbursement_id;

			$borrower_uid = $this->db->get_first("SELECT b.uid FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id'");
			$borrower_name = $this->db->get_first("SELECT b.name FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id'");
			$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");

			//get current data
			$result2 = $this->db->query("SELECT b.giro_bank_id, b.giro_bank, b.bank_account_number, b.giro_branch, b.giro_account_number, b.giro_approval_date,b.giro_bank, b.dda_number FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON b.id = ap.borrower_id WHERE d.id = '$disbursement_id'");
			$r2 = mysqli_fetch_assoc($result2);
			if(
				$r2['giro_bank_id'] != $borrower1_giro_bank_id || 
				$r2['bank_account_number'] != $borrower1_bank_account_number || 
				$r2['giro_branch'] != $borrower1_giro_branch || 
				$r2['giro_account_number'] != $borrower1_giro_account_number 
				// || $r2['giro_approval_date'] != $borrower1_giro_approval_date
				|| true
			)
			{
				echo "<tr>";
				echo "<td>$account_number</td>";
				echo "<td>$borrower_uid</td>";
				echo "<td>$borrower_name</td>";
				
				echo "<td>$giro_account_number</td>";
				echo "<td>$giro_approval_date</td>";
				echo "<td>$giro_bank_id</td>";
				echo "<td>$dda_number</td>";
				echo "<td>$giro_bank</td>";

				echo "<td>{$r2['giro_account_number']}</td>";
				echo "<td>{$r2['giro_approval_date']}</td>";
				echo "<td>{$r2['giro_bank_id']}</td>";
				echo "<td>{$r2['dda_number']}</td>";
				echo "<td>{$r2['giro_bank']}</td>";

				echo "</tr>";
			}
			else
			{
				// echo "matched";
			}
		}
		echo "</table>";
	}
	function fix_total_in_bdr(){
		
		$result = $this->db->query("SELECT * FROM `bad_debt_recoveries`");
		while($row = mysqli_fetch_assoc($result))
		{
			$individual_sum=$row['legal_fee'] + $row['acceptance_fee'] + $row['contract_variation_fee'] + $row['cheque_dishonoured_fee'] + $row['termination_fee'] + $row['renewal_fee'] + $row['late_fee'];
			$total=$row['permit_fee'];
			if($total != $individual_sum){
				//print $row['account_number'].': '.$individual_sum.'='.$total.'<br>';
				$this->db->query("update `bad_debt_recoveries` set permit_fee=$individual_sum where id=".$row['id']);
			}
		}
	
		$result = $this->db->query("SELECT * FROM `repayments_bdr`");
		while($row = mysqli_fetch_assoc($result))
		{
			$individual_sum=$row['legal_fee'] + $row['acceptance_fee'] + $row['contract_variation_fee'] + $row['cheque_dishonoured_fee'] + $row['termination_fee'] + $row['renewal_fee'] + $row['late_fee'];
			$total=$row['permit_fee'];
			if($total != $individual_sum){
				//print $row['account_number'].': '.$individual_sum.'='.$total.'<br>';
				$this->db->query("update `repayments_bdr` set permit_fee=$individual_sum where id=".$row['id']);
			}
		}
	
		
		$result = $this->db->query("SELECT * FROM `repayments_bdr`");
		while($row = mysqli_fetch_assoc($result))
		{
			$individual_sum=$row['principal'] + $row['interest'] + $row['late_interest'] + $row['permit_fee'];
			$total=$row['amount'];
			if($total != $individual_sum){
				//print $row['account_number'].': '.$individual_sum.'='.$total.'<br>';
				$this->db->query("update `repayments_bdr` set amount=$individual_sum where id=".$row['id']);
			}
		}
		$result = $this->db->query("SELECT * FROM `bad_debt_recoveries`");
		while($row = mysqli_fetch_assoc($result))
		{
			$individual_sum=$row['principal'] + $row['interest'] + $row['late_interest'] + $row['permit_fee'];
			$total=$row['amount'];
			if($total != $individual_sum){
				//print $row['account_number'].': '.$individual_sum.'='.$total.'<br>';
				$this->db->query("update `bad_debt_recoveries` set amount=$individual_sum where id=".$row['id']);
			}
		}
		
		
		
		die('done');
	}
	function add_repayment_creator(){
		$result = $this->db->query("SELECT * FROM `repayments` where date >='2018-02-01'");
		while($row = mysqli_fetch_assoc($result))
		{
			$sql = "SELECT vu1.id FROM vt_audit_log val LEFT JOIN vt_users vu1 ON val.user_id = vu1.id WHERE val.last_insert_id = '{$row['id']}' AND ((val.controller = 'repayment' AND val.method = 'add') OR (val.controller = 'payment_due' AND val.method = 'create_repayment')) ORDER BY val.id DESC LIMIT 1";
			$creator = $this->db->get_first($sql);
			if(!empty($creator)){
				$this->db->query("update `repayments` set vt_user_id=$creator  where id=".$row['id']);
			}
		}
		die('done');
	}

	function rename_duplicate_uid(){
		$result = $this->db->query("SELECT name, uid, count(id) occurance FROM `borrowers` group by uid having count(id) > 1 order by count(id) desc");
		while($row = mysqli_fetch_assoc($result))
		{
			$result2 = $this->db->query("SELECT id, name, uid  FROM `borrowers` where uid='".$row['uid']."' order by id desc");
			$i=0;
			while($row2 = mysqli_fetch_assoc($result2)){
				
				$i++;
				if($i > 1){
					$new_uid=$row2['uid'].'_'.$i;
					$sql="update `borrowers` set uid='$new_uid' where id=".$row2['id'];
					//print $sql.'<br>';
					$this->db->query($sql);
				}
			}
			
		}
		die('Duplicate uid renamed');
	}

	function ledger_problem_fix(){
		//$this->create_missing_ledger();
		//$this->create_new_borrower_ledger_which_conflict_with_books_ledger();
		$this->change_borrower_duplicate_ledger();
		//$this->voucher_repayment_check_1();
		//$this->voucher_repayment_check_2();
		//$this->voucher_repayment_check_3();
		die('done');
	}
	// start fixing migration related problem
	function create_missing_ledger(){
		//pkd1
		$result = $this->db->query("SELECT * FROM `borrowers`");
		$counter=0;
		while($row = mysqli_fetch_assoc($result))
		{
			
			$borrower_id=$row['id'];
			if(!$this->db->get_first("SELECT id FROM ledgers WHERE borrower_id = '".$row['id'].""))
			{
				$name = $this->db->get_first("SELECT name FROM borrowers WHERE id = '$borrower_id'");
				$ledger_data = array('id' => $row['ledger_id'], 'name' => $name, 'ledger_type_id' => "1", 'borrower_id' => $borrower_id);
				
				if(!$this->db->insert("ledgers", $ledger_data)){
					print "<br>Unable to create ledger for borrower_id".$row['id'];
				}else{
					$counter++;
				}
			}
		}
		die($counter.' ledger created.');
	}
	function create_new_borrower_ledger_which_conflict_with_books_ledger(){
		//pkd2
		$result = $this->db->query("SELECT * FROM `borrowers` where ledger_id IN(SELECT id FROM `ledgers` where borrower_id=0)");
		$counter=0;
		while($row = mysqli_fetch_assoc($result))
		{
			
			$borrower_id=$row['id'];
			if(!$this->db->get_first("SELECT id FROM ledgers WHERE borrower_id = '".$row['id'].""))
			{
				$name = $this->db->get_first("SELECT name FROM borrowers WHERE id = '$borrower_id'");
				$ledger_data = array('name' => $name, 'ledger_type_id' => "1", 'borrower_id' => $borrower_id);
				
				if(!$this->db->insert("ledgers", $ledger_data)){
					print "<br>Unable to create ledger for borrower_id".$row['id'];
				}else{
					$borrower_ledger_id = $this->db->get_last_insert_id();
					if(!$this->db->update_record("borrowers", array('ledger_id' =>$borrower_ledger_id), "id = '$borrower_id'")){
						//return false;	
					}
					
					$counter++;
				}
			}
			
		}
		die($counter.' ledger created.');
	}
	function change_borrower_duplicate_ledger(){
		//pkd3
		$result = $this->db->query("SELECT id, name, ledger_id, count(ledger_id) as tot FROM `borrowers`  group by ledger_id having tot > 1 order by tot desc");
		$counter=0;
		while($row1 = mysqli_fetch_assoc($result))
		{
			$result2 = $this->db->query("SELECT * FROM `borrowers`  where ledger_id='".$row1['ledger_id']."'");
			while($row = mysqli_fetch_assoc($result2))
			{
				$borrower_id=$row['id'];
				
				$count=$this->db->get_first("SELECT count(*) FROM borrowers WHERE ledger_id = '".$row['ledger_id']."'");
				//print $count;die();
				if($count > 1)
				{
					print $row['ledger_id'].$row['name']."creating ...<br>";
					
					$name = $this->db->get_first("SELECT name FROM borrowers WHERE id = '$borrower_id'");
					$ledger_data = array('name' => $name, 'ledger_type_id' => "1", 'borrower_id' => $borrower_id);
					
					if(!$this->db->insert("ledgers", $ledger_data)){
						print "<br>Unable to create ledger for borrower_id".$row['id'];
					}else{
						$borrower_ledger_id = $this->db->get_last_insert_id();
						if(!$this->db->update_record("borrowers", array('ledger_id' =>$borrower_ledger_id), "id = '$borrower_id'")){
							//return false;	
						}
						$counter++;
					}
				}else{
					print $row['ledger_id'].$row['name']."skipped ...<br>";
				}
			}
			
			
		}
		die($counter.' ledger created.');
	}
	// end fixing migration related problem
	
	function generate_new_ledger_for_missing(){
		$result = $this->db->query("SELECT * FROM `borrowers`");
		$counter=0;
		while($row = mysqli_fetch_assoc($result))
		{
			
			$borrower_id=$row['id'];
			if(!$this->db->get_first("SELECT id FROM ledgers WHERE borrower_id = '".$row['ledger_id'].""))
			{
				$name = $this->db->get_first("SELECT name FROM borrowers WHERE id = '$borrower_id'");
				$ledger_data = array('id' => $row['ledger_id'], 'name' => $name, 'ledger_type_id' => "1", 'borrower_id' => $borrower_id);
				
				if(!$this->db->insert("ledgers", $ledger_data)){
					print "<br>Unable to create ledger for borrower_id".$row['id'];
				}else{
					$counter++;
				}
			}
			
		}
		die($counter.' ledger created.');
	}
	

	function create_missing_borrower_ledger(){
		$result = $this->db->query("SELECT * FROM `borrowers` where ledger_id IN(5347,5340,5349,5342,5344,5337,5346,5339,5348,5341,5343,5352,5338) and id not IN(16130,16132,16137,16140,16144,16150,16156,16157,16162,16163,16165,16172,16175) order by ledger_id");
		$counter=0;
		while($row = mysqli_fetch_assoc($result))
		{
			
			$borrower_id=$row['id'];
			if(!$this->db->get_first("SELECT id FROM ledgers WHERE borrower_id = '".$row['ledger_id'].""))
			{
				$name = $this->db->get_first("SELECT name FROM borrowers WHERE id = '$borrower_id'");
				$ledger_data = array('name' => $name, 'ledger_type_id' => "1", 'borrower_id' => $borrower_id);
				
				if(!$this->db->insert("ledgers", $ledger_data)){
					print "<br>Unable to create ledger for borrower_id".$row['id'];
				}else{
					$borrower_ledger_id = $this->db->get_last_insert_id();
					if(!$this->db->update_record("borrowers", array('ledger_id' =>$borrower_ledger_id), "id = '$borrower_id'")){
						//return false;	
					}
					
					$counter++;
				}
			}
			
		}
		die($counter.' ledger created.');
	}
	
	

	function voucher_repayment_check_1(){
		$start_date=G('start_date');
		$end_date=G('end_date');
		if(empty($start_date)){
			$start_date=date('Y-m-d');
		}
		if(empty($end_date)){
			$end_date=date('Y-m-d');
		}
		$error=array();
		$result = $this->db->query("SELECT * FROM `disbursements` join applications on disbursements.application_id=applications.id where disbursements.date >='$start_date' and disbursements.date <='$end_date' and applications.deleted=0 and acceptance_fee!=0");
		$counter=0;
		while($row = mysqli_fetch_assoc($result))
		{
			$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='D' and deleted=0 and reference_number=".$row['id']);
			//print "<br>$admin_fee_count</br>";die();
			if($admin_fee_count==0){
				$disbursement_voucher_missing[]=array('account_number'=>$row['account_number'], date=>$row['date']);
				$error['disbursement_voucher_missing'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
			}else if($admin_fee_count > 1){
				$disbursement_voucher_more_than_one[]=array('account_number'=>$row['account_number'], date=>$row['date']);
				$error['disbursement_voucher_more_than_one'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
			}else{
				$amount=$this->db->get_first("SELECT amount as total FROM `vouchers` where pay_type='D' and deleted=0 and reference_number=".$row['id']);
				if($amount!=$row['amount']){
					$disbursement_voucher_amount_not_matching[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['disbursement_voucher_amount_not_matching'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}
			}
		}
		

		print "<pre>";print_r($error);		
		die('Voucher check finished');
	}
	function voucher_repayment_check_2(){
		$start_date=G('start_date');
		$end_date=G('end_date');
		if(empty($start_date)){
			$start_date=date('Y-m-d');
		}
		if(empty($end_date)){
			$end_date=date('Y-m-d');
		}
		$error=array();
		//admin fee
		$result = $this->db->query("SELECT * FROM `repayments` where date >='$start_date' and date <='$end_date' and voucher_number='0' and deleted=0");
		$counter=0;
		while($row = mysqli_fetch_assoc($result))
		{
			$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and deleted=0 and reference_number=".$row['id']);
			if($admin_fee_count==0){
				$admin_fee_missing[]=array('account_number'=>$row['account_number'], date=>$row['date']);
				$error['admin_fee_missing'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
			}else if($admin_fee_count > 3){
				$admin_fee_more_than_one[]=array('account_number'=>$row['account_number'], date=>$row['date']);
				$error['admin_fee_more_than_one'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
			}else{
				$total=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and deleted=0 and amount!='".$row['amount']."' and reference_number=".$row['id']);
				if($total){
					$admin_fee_amount_not_matching[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['admin_fee_amount_not_matching'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}
			}
		}
		print "<pre>";print_r($error);		
		die('Voucher check finished');
	}
	function voucher_repayment_check_3(){
		$start_date=G('start_date');
		$end_date=G('end_date');
		if(empty($start_date)){
			$start_date=date('Y-m-d');
		}
		if(empty($end_date)){
			$end_date=date('Y-m-d');
		}
		$error=array();
		
		$result = $this->db->query("SELECT * FROM `repayments` where date >='$start_date' and date <='$end_date' and voucher_number!='0'  and deleted=0");
		$counter=0;

		while($row = mysqli_fetch_assoc($result))
		{
			
			//Main repayment voucher
			$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and transaction_type='R' and book_id='".$row['book_id']."' and deleted=0 and amount='".$row['amount']."' and  reference_number=".$row['id']);
			if($admin_fee_count==0){
				$main_repayment_missing=array('account_number'=>$row['account_number'], date=>$row['date']);
			}else if($admin_fee_count > 1){
				$main_repayment_more_than_one=array('account_number'=>$row['account_number'], date=>$row['date']);
			}
			
		}

		print "<pre>";print_r($error);		
		die('Main repayment Voucher check finished');
	}
	function voucher_repayment_check_4(){
		$start_date=G('start_date');
		$end_date=G('end_date');
		if(empty($start_date)){
			$start_date=date('Y-m-d');
		}
		if(empty($end_date)){
			$end_date=date('Y-m-d');
		}
		$error=array();
		print "<br>Start At: ".date('Y-m-d h:i:s').'<br>';
		$result = $this->db->query("SELECT * FROM `repayments` where date >='$start_date' and date <='$end_date' and voucher_number!='0'  and deleted=0");
		$counter=0;

		while($row = mysqli_fetch_assoc($result))
		{
			
			//Permit fee voucher
			$permit_fee=$row['legal_fee']+$row['acceptance_fee']+$row['contract_variation_fee']+$row['cheque_dishonoured_fee']+$row['termination_fee']+$row['renewal_fee']+$row['late_fee'];
			if($permit_fee > 0){
				$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and transaction_type='R' and book_id='0' and deleted=0 and amount='".$permit_fee."' and  reference_number=".$row['id']);
				if($admin_fee_count==0){
					$permit_fee_missing_R[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['permit_fee_missing_R'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}else if($admin_fee_count > 1){
					$permit_fee_more_than_one_R[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['permit_fee_more_than_one_R'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}
			}
			
			
			$permit_fee=$row['legal_fee']+$row['acceptance_fee']+$row['contract_variation_fee']+$row['cheque_dishonoured_fee']+$row['termination_fee']+$row['renewal_fee']+$row['late_fee'];
			if($permit_fee > 0){
				$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and transaction_type='P'  and book_id='0' and deleted=0 and amount='".$permit_fee."' and  reference_number=".$row['id']);
				if($admin_fee_count==0){
					$permit_fee_missing_P[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['permit_fee_missing_P'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}else if($admin_fee_count > 1){
					$permit_fee_more_than_one_P[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['permit_fee_more_than_one_P'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}
			}
			
		}

		print "<pre>";print_r($error);		
		print "<br>End At: ".date('Y-m-d h:i:s').'<br>';
		die('permit fee Voucher check finished');
	}
	function voucher_repayment_check_5(){
		$start_date=G('start_date');
		$end_date=G('end_date');
		if(empty($start_date)){
			$start_date=date('Y-m-d');
		}
		if(empty($end_date)){
			$end_date=date('Y-m-d');
		}
		$error=array();
		print "<br>Start At: ".date('Y-m-d h:i:s').'<br>';
		$result = $this->db->query("SELECT * FROM `repayments` where date >='$start_date' and date <='$end_date' and voucher_number!='0'  and deleted=0");
		$counter=0;

		while($row = mysqli_fetch_assoc($result))
		{
			
			//Interest voucher
			$permit_fee=$row['interest'];
			if($permit_fee > 0){
				
				$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and transaction_type='R'  and book_id='0' and deleted=0 and amount='".$permit_fee."' and  reference_number=".$row['id']);
				if($admin_fee_count==0){
					$interest_missing_R[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['interest_missing_R'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}else if($admin_fee_count > 1){
					$interest_more_than_one_R[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['interest_more_than_one_R'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}
				
				$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and transaction_type='P'  and book_id='0' and deleted=0 and amount='".$permit_fee."' and  reference_number=".$row['id']);
				if($admin_fee_count==0){
					$interest_missing_P=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['interest_missing_P'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}else if($admin_fee_count > 1){
					$interest_more_than_one_P[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['interest_more_than_one_P'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}
			}
		}

		print "<pre>";print_r($error);		
		print "<br>End At: ".date('Y-m-d h:i:s').'<br>';
		die('interest Voucher check finished');
	}
	function voucher_repayment_check_6(){
		$start_date=G('start_date');
		$end_date=G('end_date');
		if(empty($start_date)){
			$start_date=date('Y-m-d');
		}
		if(empty($end_date)){
			$end_date=date('Y-m-d');
		}
		$error=array();
		print "<br>Start At: ".date('Y-m-d h:i:s').'<br>';
		$result = $this->db->query("SELECT * FROM `repayments` where date >='$start_date' and date <='$end_date' and voucher_number!='0'  and deleted=0");
		$counter=0;

		while($row = mysqli_fetch_assoc($result))
		{
			
			//Late Interest Voucher
			
			$permit_fee=$row['late_interest'];
			if($permit_fee > 0){
				$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and transaction_type='R'  and book_id='0' and deleted=0 and amount='".$permit_fee."' and  reference_number=".$row['id']);
				if($admin_fee_count==0){
					$late_interest_missing_R[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['late_interest_missing_R'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}else if($admin_fee_count > 1){
					$late_interest_more_than_one_R[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['late_interest_more_than_one_R'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}
				
				$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and transaction_type='P'  and book_id='0' and deleted=0 and amount='".$permit_fee."' and  reference_number=".$row['id']);
				if($admin_fee_count==0){
					$late_interest_missing_P[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['late_interest_missing_P'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}else if($admin_fee_count > 1){
					$late_interest_more_than_one_P[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['late_interest_more_than_one_P'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}
			}
		}

		print "<pre>";print_r($error);		
		print "<br>End At: ".date('Y-m-d h:i:s').'<br>';
		die('Late Interest check finished');
	}
		
	function voucher_repayment_check_7(){
		$start_date=G('start_date');
		$end_date=G('end_date');
		if(empty($start_date)){
			$start_date=date('Y-m-d');
		}
		if(empty($end_date)){
			$end_date=date('Y-m-d');
		}
		$error=array();
		print "<br>Start At: ".date('Y-m-d h:i:s').'<br>';
		$result = $this->db->query("SELECT * FROM `vouchers` where date >='$start_date' and date <='$end_date' and pay_type='D'  and deleted=0");
		$counter=0;

		while($row = mysqli_fetch_assoc($result))
		{
			$sql="SELECT count(*) as total FROM `disbursements` join applications on disbursements.application_id=applications.id where applications.deleted=0 
	and amount='".$row['amount']."' and disbursements.id='".$row['reference_number']."'";
			$count=$this->db->get_first($sql);
			
			//Voucher to disbursement check
			if($count==0){
				
				$error['voucher_to_disbursements_missing'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
			}else if($admin_fee_count > 1){
				
				$error['voucher_to_disbursements_more_than_one'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
			}
			

		}

		print "<pre>";print_r($error);		
		print "<br>End At: ".date('Y-m-d h:i:s').'<br>';
		die('Voucher to disbursement check finished');
	}
	function voucher_repayment_check_8(){
		$start_date=G('start_date');
		$end_date=G('end_date');
		if(empty($start_date)){
			$start_date=date('Y-m-d');
		}
		if(empty($end_date)){
			$end_date=date('Y-m-d');
		}
		$error=array();
		print "<br>Start At: ".date('Y-m-d h:i:s').'<br>';
		$result = $this->db->query("SELECT * FROM `vouchers` where date >='$start_date' and date <='$end_date' and pay_type='R'  and deleted=0");
		$counter=0;

		while($row = mysqli_fetch_assoc($result))
		{
			$sql="SELECT count(*) as total FROM `repayments`  where deleted=0  and id='".$row['reference_number']."'";
			$count=$this->db->get_first($sql);
			
			//Voucher to disbursement check
			if($count==0){
				
				$error['voucher_to_repayment_missing'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
			}else if($admin_fee_count > 1){
				
				$error['voucher_to_repayment_more_than_one'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
			}
			

		}

		print "<pre>";print_r($error);		
		print "<br>End At: ".date('Y-m-d h:i:s').'<br>';
		die('Voucher to disbursement check finished');
	}

	function rejct_mlcb(){
		$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
		$url = "http://$mlcb_ip/dpapi/submit.php";

		if(get_option("enable_mlcb_direct_connection"))
			$url = site_url("dpapi/submit");
		
		$ApiKey = get_option('mlcb_api_key');
		$ApiSec = get_option('mlcb_api_secret');
		
		$params=array( 'function' => 'SubmitRejectedLoan', 'request_data' =>array( 'MLInf' => array( 'MLId' => '201020264H', 'UsrId' => '1', 'ApiKey' => $ApiKey, 'ApiSec' => $ApiSec ), 'RejLonInf' => array ( 'LonAppNo' => '4066', 'LonRejRsns' => array (array ( 'RejRsn' => 'WITHDRAW' ) ) ), 'RejAppInfs' => array ( 'RejAppInf' => array (array ( 'IDNo' => 'S7216908E', 'IDTyp' => 'NRIC', 'Nat' => 'SGP' ) ) ) ) );
		
		$params = http_build_query($params);
		$output = $this->curl_execution($url, $params);
		$error = ($output === false)? curl_error($c): '';
		curl_close($c);
		$dp_ref = 0;
		if($error) 
		{
			print_r($error);
		}
		else
		{
			$oa = json_decode($output);
			print "<pre>";print_r($oa );
			
		}
		die();
	}	
	function curl_execution($url, $params)
	{
		// flash_message("info", "Pinging $url");
		$c = curl_init();

		$options = array( 
			CURLOPT_RETURNTRANSFER => true,
			//CURLOPT_HEADER         => true,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_SSL_VERIFYHOST => false,
			CURLOPT_SSL_VERIFYPEER => false,

			CURLOPT_USERAGENT      => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
			//CURLOPT_VERBOSE        => true,
			CURLOPT_URL            => $url ,
			CURLOPT_SSLCERT => "mlas.pem" ,
			CURLOPT_SSLCERTPASSWD => "abcd" ,

			CURLOPT_POSTFIELDS => $params,
		);

		curl_setopt_array($c , $options);
		$output = curl_exec($c);
		$oa = json_decode($output);
		//$id = $_POST['repayment_id'];
		print "<pre>";print_r($oa);die();
		// flash_message("info", print_r($output, true));
		// die();
		if($output === false)
		{
			// flash_message("info", $output);
			//flash_message("error", curl_error($c));
			//flash_message("error", curl_errno($c));
		}

		//return $output;
	}
	function apply_12l_rebate_on_old_loan(){
		$this->db->query("UPDATE vouchers SET deleted = '1' WHERE is_12l_rebate = '1'")	;
		$this->db->query("UPDATE disbursements SET rebate_applied_12l = '0' WHERE rebate_applied_12l = '1'")	;
		
		
		$result = $this->db->query("SELECT * FROM `repayments` where discount!=0 group by application_id ORDER BY date DESC");
		$counter=0;
		while($row = mysqli_fetch_assoc($result))
		{
			
			$status = $this->db->get_first("SELECT status FROM disbursements WHERE account_number = '".$row['account_number']."'");
			if($status=='1'){
				$disbursement_id=$row['disbursement_id'];
				$last_repayment_id=$row['id'];
				$r = $this->load->controller("rebate12l");
				$this->db->query("UPDATE disbursements SET rebate_applicable_12l = '1' WHERE id = '$disbursement_id'")	;
				$r->transfer_to_admin_fee($disbursement_id, $last_repayment_id, 0);
			}
			
		}
		die('Done');
	}
	function delete_repayment_whose_voucher_deleted(){
		//$this->db->query("UPDATE vouchers SET deleted = '1' WHERE is_12l_rebate = '1'")	;
		//$this->db->query("UPDATE disbursements SET rebate_applied_12l = '0' WHERE rebate_applied_12l = '1'")	;
		
		
		$result = $this->db->query("select reference_number from `vouchers` where pay_type='R' and deleted=1");
		$counter=0;
		while($row = mysqli_fetch_assoc($result))
		{
			
			$status = $this->db->get_first("SELECT id FROM repayments WHERE deleted=0 and id = '".$row['reference_number']."'");
			if($status){
				$counter++;
				//print $row['reference_number']."<br>";
				//$this->db->query("UPDATE repayments SET deleted = '1' WHERE id = '".$row['reference_number']."'")	;
			}
			
		}
		print $counter;
		die($counter);
	}


	function re_create_repayment_voucher(){

		load_helper("voucher");

		$result = $this->db->query("SELECT id, date, disbursement_id FROM repayments WHERE date <= '2015-03-31'");
		while($r = mysqli_fetch_assoc($result))
		{
			//delete vouchers
			$this->db->query("update vouchers set deleted=1 WHERE  reference_number = {$r['id']} AND pay_type = 'R'");
			//create voucehrs
			create_repayment_vouchers($r['id']);

			
		}
		die('done');
	}
	
}