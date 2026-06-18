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
		.align_right {text-align: right !important;}
		.bg_ccc {background: #ccc;}

		.space{padding: 5px;}
	</style>
</head>
<body>
	<h1><?php echo $lender_name; ?></h1>
	<h1>From <?php echo $opening_date; ?> to <?php echo $closing_date; ?></h1>
	<?php foreach($entries as $l=>$v) { 
		$debit_total = 0;
		$credit_total = 0;
		$debit_closing = 0;
		$credit_closing = 0;
		$sno = 0;
	?>
	<h1><?php echo $l; ?> ledger</h1>
	<table class="listing" cellpadding="5">
		<thead>
			<tr class='thead'>
				<th width="7.5%" class="bold" style="border-top: 1px solid #000;">S.No</th>
				<th width="7.5%" class="bold" style="border-top: 1px solid #000;">Date</th>
				<th class="bold" style="border-top: 1px solid #000;">Account</th>
				<th width="7.5%" class="bold align_right" style="border-top: 1px solid #000;">Debit ($)</th>
				<th width="7.5%" class="bold align_right" style="border-top: 1px solid #000;">Credit ($)</th>
				<th width="7.5%" class="bold align_right" style="border-top: 1px solid #000;">Balance ($)</th>
			</tr>
		</thead>
		<tr class='thead'>
			<th width="7.5%" class="bold" style="border-top: 1px solid #000;"></th>
			<th width="7.5%" class="bold" style="border-top: 1px solid #000;"></th>
			<th class="bold" style="border-top: 1px solid #000;">Opening Balance</th>
			<th width="7.5%" class="bold align_right" style="border-top: 1px solid #000;"><?php echo $opening_balances[$l]['Debit']; ?></th>
			<th width="7.5%" class="bold align_right" style="border-top: 1px solid #000;"><?php echo $opening_balances[$l]['Credit']; ?></th>
			<th width="7.5%" class="bold" style="border-top: 1px solid #000;"></th>
		</tr>
		<?php foreach($v as $k=>$r) { 
		
		$debit_total += $r['debit'];
		$credit_total += $r['credit'];
		$sno++;
		?>
			<tr nobr="true">
				<th width="7.5%"><?php echo $sno; ?></th>
				<td width="7.5%"><?php echo showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y')); ?></td>
				<td><?php echo $r['account']; ?> - <?php echo $r['description']; ?></td>
				<td width="7.5%" class="align_right"><?php echo $r['debit'] > 0 ? $r['debit'] : ""; ?></td>
				<td width="7.5%" class="align_right"><?php echo $r['credit'] > 0 ? $r['credit'] : ""; ?></td>
				<td width="7.5%" class="align_right"><?php echo $r['balance']; ?></td>
			</tr>
		<?php } 
		$debit_total += $opening_balances[$l]['Debit'];
		$credit_total += $opening_balances[$l]['Credit'];
				
		$closing_balance = round($debit_total - $credit_total, 2);
		if($closing_balance > 0) $debit_closing = abs($closing_balance);
		else $credit_closing = abs($closing_balance);
		?>
		<tr nobr="true">
			<td width="7.5%"></td>
			<td width="7.5%"></td>
			<td><strong>Totals</strong></td>
			<td width="7.5%" class="align_right"><strong><?php echo $debit_total; ?></strong></td>
			<td width="7.5%" class="align_right"><strong><?php echo $credit_total; ?></strong></td>
			<td width="7.5%" class="align_right"></td>
		</tr>
		<tr nobr="true">
			<td width="7.5%"></td>
			<td width="7.5%"></td>
			<td><strong>Closing Balance</strong></td>
			<td width="7.5%" class="align_right"><strong><?php echo $debit_closing; ?></strong></td>
			<td width="7.5%" class="align_right"><strong><?php echo $credit_closing; ?></strong></td>
			<td width="7.5%"></td>
		</tr>
	</table>
	<?php } ?>
</body>
</html>
