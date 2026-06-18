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
	<h1>Agent profit loss from <?php echo $opening_date_label; ?> to <?php echo $closing_date_label; ?></h1>
	<table class="listing" cellpadding="5">
		<thead>
			<tr class='thead'>
				<th class="bold">Agent</th>
				<th class="bold">Disbursements</th>
				<th class="bold">Repayments</th>
				<th class="bold">Principal</th>
				<th class="bold">Interest</th>
				<th class="bold">late interest</th>
				<th class="bold">Acceptance fee</th>
				<th class="bold">Late fee</th>
				<th class="bold">Legal fee</th>
				<th class="bold">Contract variation fee</th>
				<th class="bold">Cheque dishonoured fee</th>
				<th class="bold">Termination fee</th>
				<th class="bold">Renewal fee</th>
				<th class="bold">Expenses</th>
				<th class="bold">Profits</th>
			</tr>
		</thead>
		<?php foreach($result as $k=>$r) {
			 ?>
			<tr>
				<td><?php echo $r['agent']; ?></td>
				<td><?php echo $r['disbursements']; ?></td>
				<td><?php echo $r['repayments']; ?></td>
				<td><?php echo $r['principal']; ?></td>
				<td><?php echo $r['interest']; ?></td>
				<td><?php echo $r['late_interest']; ?></td>
				<td><?php echo $r['acceptance_fee']; ?></td>
				<td><?php echo $r['late_fee']; ?></td>
				<td><?php echo $r['legal_fee']; ?></td>
				<td><?php echo $r['contract_variation_fee']; ?></td>
				<td><?php echo $r['cheque_dishonoured_fee']; ?></td>
				<td><?php echo $r['termination_fee']; ?></td>
				<td><?php echo $r['renewal_fee']; ?></td>
				<td><?php echo $r['expenses']; ?></td>
				<td><?php echo $r['profits']; ?></td>
			</tr>
			<?php 
			
		} ?>
			
	</table>
</body>
</html>
