<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
<head>
	<style>
		body{padding: 0; position: relative;}
		* {font-size: 8pt;}

		table {width: 100%;}
		table td, table th {vertical-align: top;text-align: left;}

		.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
		.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
		.listing th {width: 200px; text-align: left;font-weight: bold;}
		.listing td {}

		h1 {text-align: center; font-size: 10pt; text-decoration: none;}
		h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 10px; padding-bottom: 10px; font-size: 11pt;}
	
		.bold {font-weight: bold;}
		.underline {text-decoration: underline;}
		.align_center {text-align: center;}
		.align_left {text-align: left;}
		.align_right {text-align: right;}
		.bg_ccc {background: #ccc;}

		.space{padding: 5px;}
	</style>
</head>
<body>
	<h1><?php echo $lender_name; ?></h1>
	<h1><?php echo $book_name; ?> From <?php echo $opening_date; ?> to <?php echo $closing_date; ?></h1>
	<table class="listing" cellpadding="5">
		<thead>
			<tr class='thead'>
				<th width="7.5%" class="bold" style="border-top: 1px solid #000;">Date</th>
				<th width="7.5%" class="bold" style="border-top: 1px solid #000;">Receipt No.</th>
				<<!-- th class="bold" style="border-top: 1px solid #000;">Loan Account Number</th> -->
				<th width="27.5%" class="bold" style="border-top: 1px solid #000;">Description of transaction</th>
				<th width="7.5%" class="bold" style="border-top: 1px solid #000;">Mode of payment, e.g. cash, cheque, interbank GIRO</th>
				<th class="bold" style="border-top: 1px solid #000;">Receipt ($)</th>
				<th class="bold" style="border-top: 1px solid #000;">Payment ($)</th>
				<th class="bold" style="border-top: 1px solid #000;">Balance ($)</th>
			</tr>
		</thead>
		<?php 
		foreach($entries as $k=>$r) { ?>
			<tr nobr="true" class="$class">
				<td width="7.5%"><?php echo $r['date']; ?></td>
				<td width="7.5%"><?php echo $r['receipt_number']; ?></td>
				<!-- <td><?php // echo $r['account_number']; ?></td> -->
				<td width="27.5%"><?php echo $r['ledger']; ?></td>
				<td width="7.5%"><?php echo $r['payment_mode']; ?></td>
				<td class="align_right"><?php echo $r['receipt']; ?></td>
				<td class="align_right"><?php echo $r['payment']; ?></td>
				<td class="align_right"><?php echo $r['balance']; ?></td>
			</tr>
		<?php } ?>
	</table>
</body>
</html>
