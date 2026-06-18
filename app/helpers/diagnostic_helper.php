<?php

function daily_entry_voucher_comparison($opening_date, $closing_date)
{
	$db = load_class('database');

	//disbursement check
	$dcheck = "SELECT d.date, SUM(d.amount) as amount FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.date BETWEEN '$opening_date' AND '$closing_date' AND ap.deleted = 0 GROUP BY d.date ORDER BY d.date ASC";
	$dvcheck = "SELECT date, SUM(amount) as amount FROM vouchers WHERE date BETWEEN '$opening_date' AND '$closing_date' AND pay_type = 'D' AND deleted = 0 GROUP BY date ORDER BY date ASC";
	$result = $db->query($dcheck);
	if(mysqli_num_rows($result) > 0)
	{
		while($r = mysqli_fetch_assoc($result))
		{
			if(!in_array($r['date'], $dates))
				$dates[] = $r['date'];
			$d[$r['date']] = $r['amount'];
		}
	}
	$result1 = $db->query($dvcheck);
	if(mysqli_num_rows($result1) > 0)
	{
		while($r1 = mysqli_fetch_assoc($result1))
		{
			if(!in_array($r1['date'], $dates))
				$dates[] = $r1['date'];
			$dv[$r1['date']] = $r1['amount'];
		}
	}

	$error = "";
	foreach($dates as $v)
	{
		if($d[$v] != $dv[$v])
		{
			$diff = $d[$v] - $dv[$v];
			$error .= "$v: Something is wrong({$d[$v]} vs {$dv[$v]} => $diff) with disbursements<br />";
		}
	}


	//repayment check
	$rcheck = "SELECT date, SUM(amount) as amount FROM repayments WHERE date BETWEEN '$opening_date' AND '$closing_date' AND deleted = 0 GROUP BY date ORDER BY date ASC";
	$rvcheck = "SELECT date, SUM(amount) as amount FROM vouchers WHERE date BETWEEN '$opening_date' AND '$closing_date' AND pay_type = 'R' AND transaction_type = 'R' AND entry_mode != 'M' AND deleted = 0 GROUP BY date ORDER BY date ASC";
	
	$result2 = $db->query($rcheck);
	if(mysqli_num_rows($result2) > 0)
	{
		while($r2 = mysqli_fetch_assoc($result2))
		{
			if(!in_array($r2['date'], $dates2))
				$dates2[] = $r2['date'];
			$r[$r2['date']] = $r2['amount'];
		}
	}
	$result3 = $db->query($rvcheck);
	if(mysqli_num_rows($result3) > 0)
	{
		while($r3 = mysqli_fetch_assoc($result3))
		{
			if(!in_array($r3['date'], $dates))
				$dates2[] = $r3['date'];
			$rv[$r3['date']] = $r3['amount'];
		}
	}

	if(strlen($error))
		$error .= "<br />";
	foreach($dates2 as $v2)
	{
		if($r[$v2] != $rv[$v2])
		{
			$diff = $r[$v2] - $rv[$v2];
			$error .= "$v2: Something is wrong({$r[$v2]} vs {$rv[$v2]} => $diff) with repayments<br />";
		}
	}

	return $error;
}

function mls_data_checker($data, $year, $quarter)
{
	$db = load_class('database');

	$quarter_dates = quarter_date_generator($year, $quarter);
	// variables extracted: 
	// $opening_date, $closing_date, $second_month_opening_date, $third_month_opening_date, $last_month, $quarter_text, $month_labels
	extract($quarter_dates);

	$errors = array();
	//check company details
	$check_settings = array('reference_number', 'lender_name', 'blk', 'level', 'unit', 'postalcode', 'contact_person', 'designation', 'service_phone');
	foreach($check_settings as $ch)
	{
		if(!get_option($ch))
			$errors[] = "$ch is not filled up in the <a href='".site_url("setting")."'>general settings</a>.";
	}
	if(strlen(get_option('reference_number')) != 13)
		$errors[] = "Your reference number needs to be 13 characters in length. Please rename the file in Admin - settings - Reference Number by adding a '0' after the RM before generating the ML Statement. NOTE: CHANGE IT BACK after generating the statement.";


	$loans_without_type = $db->get_rows("SELECT d.date, d.account_number, d.amount FROM applications ap LEFT JOIN disbursements d ON ap.id = d.application_id WHERE ap.loan_type_id = '' AND ap.date between '$opening_date' AND '$closing_date' AND ap.deleted = 0");
	foreach($loans_without_type as $l)
	{
		$errors[] = "Account {$l['account_number']} worth \${$l['amount']} doesn't have a secured or unsecured type.";
	}

	$book_disbalances = $db->get_rows("SELECT b.name, b.opening_balance + (SELECT IFNULL(SUM(amount), 0) FROM vouchers v WHERE book_id = b.id AND transaction_type='R' AND entry_mode != 'M' AND date <= CURDATE() AND date >= (SELECT value FROM options WHERE name = 'opening_date') AND cheque_dishonour != '1' and v.deleted = 0) - (SELECT IFNULL(SUM(amount), 0) FROM vouchers v WHERE book_id = b.id AND transaction_type='P' AND entry_mode != 'M' AND date <= CURDATE() AND date >= (SELECT value FROM options WHERE name = 'opening_date') AND cheque_dishonour != '1' and v.deleted = 0) as balance FROM books b WHERE name IN('Bad Debt Book', 'Goodwill Book') having balance != 0.00");
	foreach($book_disbalances as $bd)
	{
		$errors[] = "{$bd['name']} has a disbalance of \${$bd['balance']}.";
	}	


	$epsilon = 0.00001;

	if(abs($data[7]['B36'] + $data[7]['B37'] - $data[7]['B38']) > $epsilon)
		$errors[] = "Loan Position: B36({$data[7]['B36']}) + B37({$data[7]['B37']}) is not matching with B38({$data[7]['B38']})";
	if(abs($data[7]['C36'] + $data[7]['C37'] - $data[7]['C38']) > $epsilon)
		$errors[] = "Loan Position: C36({$data[7]['C36']}) + C37({$data[7]['C37']}) is not matching with C38({$data[7]['C38']})";
	if(abs($data[7]['D36'] + $data[7]['D37'] - $data[7]['D38']) > $epsilon)
		$errors[] = "Loan Position: D36({$data[7]['D36']}) + D37({$data[7]['D37']}) is not matching with D38({$data[7]['D38']})";
	if(abs($data[7]['E36'] + $data[7]['E37'] - $data[7]['E38']) > $epsilon)
		$errors[] = "Loan Position: E36({$data[7]['E36']}) + E37({$data[7]['E37']}) is not matching with E38({$data[7]['E38']})";


	if(abs($data[6]['B46'] + $data[6]['B47'] - $data[6]['B48']) > $epsilon)
	{
		$errors[] = "{$month_labels[0]} Cash Position: B46({$data[6]['B46']}) + B47({$data[6]['B47']}) is not matching with B48({$data[6]['B48']}). Diff: ".round($data[6]['B46'] + $data[6]['B47'] - $data[6]['B48'], 2);
		$errors[] = daily_entry_voucher_comparison($opening_date, $second_month_opening_date);
	}
	if(abs($data[6]['C46'] + $data[6]['C47'] - $data[6]['C48']) > $epsilon)
	{
		$errors[] = "{$month_labels[1]} Cash Position: C46({$data[6]['C46']}) + C47({$data[6]['C47']}) is not matching with C48({$data[6]['C48']}). Diff: ".round($data[6]['C46'] + $data[6]['C47'] - $data[6]['C48'], 2);
		$errors[] = daily_entry_voucher_comparison($second_month_opening_date, $third_month_opening_date);
	}
	if(abs($data[6]['D46'] + $data[6]['D47'] - $data[6]['D48']) > $epsilon)
	{
		$errors[] = "{$month_labels[2]} Cash Position: D46({$data[6]['D46']}) + D47({$data[6]['D47']}) is not matching with D48({$data[6]['D48']}). Diff: ".round($data[6]['D46'] + $data[6]['D47'] - $data[6]['D48'], 2);
		$errors[] = daily_entry_voucher_comparison($third_month_opening_date, $closing_date);
	}

	if(abs($data[6]['E46'] + $data[6]['E47'] - $data[6]['E48']) > $epsilon)
	{
		$errors[] = "Quarter end Cash Position: E46({$data[6]['E46']}) + E47({$data[6]['E47']}) is not matching with E48({$data[6]['E48']}). Diff: ".round($data[6]['E46'] + $data[6]['E47'] - $data[6]['E48'], 2);
	}


	return $errors;
}


























