<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
<head>
	<style>
		body {font-size: 12px;}

		table {width: 100%;}
		table td, table th {vertical-align: top;text-align: left;}

		.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
		.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
		.listing th {width: 200px; text-align: left;font-weight: bold;}
		.listing td {}
	
		h1 {text-align: center; font-size: 16pt; }
		h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 10px; padding-bottom: 10px; font-size: 11pt;}
		
		.bold {font-weight: bold;}
		.normal {font-weight: normal;}
		.underline {text-decoration: underline;}
		.align_center {text-align: center;}
		.align_left {text-align: left;}
		.align_right {text-align: right;}
		.bg_999 {background-color: #999;}
		.bg_aaa {background-color: #aaa;}
		.bg_ccc {background-color: #ccc;}
		
		.half {float: left; width: 50%; }
	
		.space{padding: 5px;}
	</style>
</head>
<body>
	<h1><?php echo $lender_name; ?></h1>
	<h1>All Invoices from <?php echo $opening_date_label; ?> to <?php echo $closing_date_label; ?></h1>
	<table class="listing" cellpadding="5">
		<thead>
			<tr class='thead'>
				<th class="bold">Account</th>
				<th class="bold">Customer</th>
				<th class="bold">Identification No.</th>
				<th class="bold">Address</th>
				<th class="bold">Date</th>
				<th class="bold">Amount</th>
				<th class="bold">Remarks</th>
				<th class="bold">Payment Frequency</th>
				<th class="bold">Paid Principal</th>
				<th class="bold">OS Principal</th>
				<th class="bold">OS Interest</th>
				<th class="bold">Profit</th>
				<th class="bold">Interest Colelcted</th>
				<th class="bold">Permit Fee Collected</th>
				<th class="bold">Owner</th>
			</tr>
		</thead>
		<?php foreach($result as $k=>$r) {
			$r['loan_date'] = showdate($r['loan_date'], get_option('date_display_format' , '%d-%m-%Y')); ?>
			<tr>
				<td><?php echo $r['account_number']; ?></td>
				<td><?php echo $r['borrower']; ?></td>
				<td><?php echo $r['uid']; ?></td>
				<td><?php echo $r['address']; ?></td>
				<td><?php echo $r['loan_date']; ?></td>
				<td><?php echo $r['loan_amount']; ?></td>
				<td><?php echo $r['remarks']; ?></td>
				<td><?php echo $r['payment_frequency']; ?></td>
				<td><?php echo $r['paid_principal']; ?></td>
				<td><?php echo $r['os_principal']; ?></td>
				<td><?php echo $r['os_interest']; ?></td>
				<td><?php echo $r['profit']; ?></td>
				<td><?php echo $r['interest_collected']; ?></td>
				<td><?php echo $r['permit_fee_collected']; ?></td>
				<td><?php echo $r['username']; ?></td>
			</tr>
			<?php 
			$total_profit += $r['profit'];
			$total_os_principal += $r['os_principal'];
			$total_paid_principal += $r['paid_principal'];
			$total_os_interest += $r['os_interest'];
			$total_loan_amount += $r['loan_amount'];
			$total_interest_collected += $r['interest_collected'];
			$total_permit_fee_collected += $r['permit_fee_collected'];
		} ?>
			<tr>
				<th></th>
				<th></th>
				<th></th>
				<th></th>
				<th></th>
				<th><?php echo $total_loan_amount; ?></th>
				<th></th>
				<th></th>
				<th><?php echo $total_paid_principal; ?></th>
				<th><?php echo $total_os_principal; ?></th>
				<th><?php echo $total_os_interest; ?></th>
				<th><?php echo $total_profit; ?></th>
				<th><?php echo $total_interest_collected; ?></th>
				<th><?php echo $total_permit_fee_collected; ?></th>
				<th></th>
			</tr>
	</table>
</body>
</html>
