<?php
/**
	Generate letter head for pdf printing purposes in varioud controllers
*/
function due($application_id, $date)
{
	$db = load_class('database');
	
	$date = iso_date($date, get_option('date_input_format' , '%d-%m-%Y'));
	
	//Disbursement ID for given account number
	$d_id = $db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
	$imethod = $db->get_first("SELECT interest_calculation_method_id FROM disbursements WHERE application_id = '$application_id'");
	
	//Repayments done
	$total_paid = 0;
	$query = $db->query("SELECT *, principal+interest as paid_amount FROM repayments WHERE application_id = '$application_id' AND deleted = 0");
	//die("SELECT *, paid_principal+paid_interest as paid_amount FROM repayments WHERE application_id = '$application_id'");
	if(mysqli_num_rows($query))
	{
		while($r = mysqli_fetch_assoc($query))
		{
			$paid[$r['date']]['principal'] = $r['paid_principal']; 
			$paid[$r['date']]['interest'] = $r['paid_interest'];  
			$total_principal += $r['principal']; 
			$total_interest += $r['interest']; 
		}
	}
	$zz = $db->query("SELECT late_fee, late_interest_rate, interest_frequency_id FROM disbursements WHERE application_id = '$application_id'");
	$z = mysqli_fetch_assoc($zz);
	$late_fee_rate = $z['late_fee'];
	$late_interest_rate = $z['late_interest_rate'];
	$interest_frequency_id = $z['interest_frequency_id'];
	if($interest_frequency_id == 1) $daily_late_interest_rate = $late_interest_rate*365/365;
	if($interest_frequency_id == 2) $daily_late_interest_rate = $late_interest_rate*52.143/365;
	if($interest_frequency_id == 3) $daily_late_interest_rate = $late_interest_rate*26.071/365;
	if($interest_frequency_id == 4) $daily_late_interest_rate = $late_interest_rate*12/365;
	if($interest_frequency_id == 5) $daily_late_interest_rate = $late_interest_rate*1/365;
	if($imethod != "2") //Non-Rest
	{
		#So what happens basically is that first all payment schedules are stored in an array then they are compared to repayments and nullified partially or fully. The remaining payment schedules less than the date queried for are added up to get the pending principal interest. Meanwhile the late fee rate is also added up after multiplying it with the number of delayed payments.
	
		//Payment Schedule
		$query = $db->query("SELECT * FROM payment_schedule WHERE disbursement_id = '$d_id' AND skip = '0' AND deleted = 0 ORDER BY date ASC");
		if(mysqli_num_rows($query))
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$schedule[$r['date']]['principal'] = $r['principal'];
				$schedule[$r['date']]['interest'] = $r['interest'];
			}
		}
	
		//die($total_principal." ".$total_interest);
		$due = $schedule;
		foreach($due as $k=>$s)
		{
			$subtract_principal = $total_principal >= $s['principal'] ? round($s['principal'], 2):round($total_principal, 2);
			$subtract_interest = $total_interest >= $s['interest'] ? round($s['interest'], 2):round($total_interest, 2);
		
			$due[$k]['principal'] = round($due[$k]['principal'] - $subtract_principal, 2);
			$due[$k]['interest'] = round($due[$k]['interest'] - $subtract_interest, 2);
			$total_principal = round($total_principal - $subtract_principal, 2);
			$total_interest = round($total_interest - $subtract_interest, 2);
		}
		$principal = $interest = $late_fee = $late_interest = 0;
		foreach($due as $k=>$s)
		{
			
			$differ = diff_date($k, $date);
			if($differ >= 0)
			{
				$principal += $s['principal'];
				$interest += $s['interest'];
			
				if($s['principal'] && $differ > 0)
				{
					$late_fee += $late_fee_rate;
					$late_interest += $s['principal']*$daily_late_interest_rate/100*$differ;
				}
			}
		}
	}
	else //REST
	{
		#So here we will basically get the total due principal, multiply that with the interest rate and number of months to get the interest. 
		#If months > 1 then late fee is added accordingly. 
		#Principal will be 0 by default. 
		#If there is any outstanding interest from the prior repayments that needs to be added.
		
		$query = $db->query("SELECT amount, interest_rate, first_payment_date FROM disbursements WHERE id = '$d_id'");
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			$interest_rate = $r['interest_rate'];
			$amount = $r['amount'];
			$os_principal = $amount - $total_principal;
			$first_payment_date = $r['first_payment_date'];
		}
		$first_repayment_date = $db->get_first("SELECT date FROM repayments WHERE disbursement_id = '$d_id' AND deleted = 0 ORDER BY date DESC LIMIT 1");
		$opening_date = strtotime($first_payment_date) > strtotime($first_repayment_date) ? $first_payment_date : $first_repayment_date;
		
		if(strtotime($date) >= strtotime($opening_date))
		{
			$months = 0;
			$i = 1;
			$idate = strtotime("$opening_date + $i month");
			while($idate <= strtotime($date))
			{
				$months++;
				$i++;
				$idate = strtotime("$opening_date + $i month");
			}
			if($opening_date == $first_payment_date) { $months = $months + 1; }
			$late_fee_months = $months;
			if(date('j', strtotime($date)) == date('j', strtotime($opening_date)))
			{
				$late_fee_months = $months - 1;
			}
		}
		
		$principal = 0;
		$interest = $interest_rate/100*$os_principal*$months;
		$late_fee = $late_fee_rate * $late_fee_months;
		$late_interest = 0;
	}
	
	$return['principal'] = $principal;
	$return['interest'] = $interest;
	$return['late_fee'] = round($late_fee, 2);
	$return['late_interest'] = round($late_interest, 2);
	
	//die(var_dump($return));
	return $return;
}
