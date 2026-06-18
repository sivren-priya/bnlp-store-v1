<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">
<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"en\" >
	<head>
		<style>
			body{font-size: 9pt; font-family: arial, helvetica, georgia;}

			table {width: 100%;}
			table td, table th {vertical-align: top;text-align: left;}

			.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
			.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000; font-size: 12px;}
			.listing th {text-align: left;font-weight: bold;}
			.listing td {}

			h1 {text-align: center; font-size: 10pt; text-decoration: none;}
			h2 {font-size: 11pt;}
	
			.bold {font-weight: bold;}
			.underline {text-decoration: underline;}
			.align_center {text-align: center;}
			.align_left {text-align: left;}
			.align_right {text-align: right;}
			.bg_ccc {background: #ccc;}

			.space{padding: 5px;}
			
			
			th.total, th.total~td, th.total~th {
				background: #ccc;
				font-weight: bold;
			}
		</style>
	</head>
	<body>
		<h1><?php echo $lender_name; ?></h1>
		<h2 class="align_center">Monthly Repayment report for <?php echo "$month/$year"; ?></h2>
		<table class="listing" cellpadding="7">
			<tr><th>Repayments</th><th width="0%"><?php echo $repayments['total']; ?></th></tr>
		</table>
		<br /><br />
		<?php if($repayments['before']) { ?>
		<h2>Repayments for disbursements before 31st March 2012</h2>
		<table class="listing" cellpadding="7">
			<tr>
				<td>Book</td>
				<td>Agent</td>
				<td>Total</td>
				<td>Principal</td>
				<td>Interest</td>
				<td>Administrative Fee</td>
				<td>Late Fee</td>
				<td>Contract Variation Fee</td>
				<td>Cheque Dishonoured Fee</td>
				<td>Termination Fee</td>
				<td>Legal Fee</td>
				<td>Late Interest</td>
				<td>Profit</td>
			</tr>
			<?php 
			foreach($repayments['before'] as $b=>$r) { 
			$rowspan = $book_count['before'][$r['book']]+1;
			unset($book_count['before'][$r['book']]);
			?>
			<tr>
				<?php if($rowspan != 1) { ?><th rowspan="<?php echo $rowspan; ?>"><?php echo $r['book']; ?></th><?php } ?>
				<th class="<?php echo $r['agent']; ?>"><?php echo $r['agent']; ?></th>
				<th width="0%"><?php echo $r['repayments']; ?></th>
				<td><?php echo $r['principal']; ?></td>
				<td><?php echo $r['interest']; ?></td>
				<td><?php echo $r['acceptance_fee']; ?></td>
				<td><?php echo $r['late_fee']; ?></td>
				<td><?php echo $r['contract_variation_fee']; ?></td>
				<td><?php echo $r['cheque_dishonoured_fee']; ?></td>
				<td><?php echo $r['termination_fee']; ?></td>
				<td><?php echo $r['legal_fee']; ?></td>
				<td><?php echo $r['late_interest']; ?></td>
				<td><?php echo $r['repayments'] - $r['principal']; ?></td>
			</tr>
			<?php } ?>
		</table>
		<?php } ?>
		<?php if($repayments['after']) { ?>
		<?php if($repayments['before']) { ?><h2>Repayments for disbursements after 31st March 2012</h2><?php } ?>
		<table class="listing" cellpadding="7">
			<tr>
				<td>Book</td>
				<td>Agent</td>
				<td>Total</td>
				<td>Principal</td>
				<td>Interest</td>
				<td>Administrative Fee</td>
				<td>Late Fee</td>
				<td>Contract Variation Fee</td>
				<td>Cheque Dishonoured Fee</td>
				<td>Termination Fee</td>
				<td>Legal Fee</td>
				<td>Late Interest</td>
				<td>Profit</td>
			</tr>
			<?php 
			foreach($repayments['after'] as $b=>$r) { 
			$rowspan = $book_count['after'][$r['book']]+1;
			unset($book_count['after'][$r['book']]);
			?>
			<tr>
				<?php if($rowspan != 1) { ?><th rowspan="<?php echo $rowspan; ?>"><?php echo $r['book']; ?></th><?php } ?>
				<th class="<?php echo $r['agent']; ?>"><?php echo $r['agent']; ?></th>
				<th width="0%"><?php echo $r['repayments']; ?></th>
				<td><?php echo $r['principal']; ?></td>
				<td><?php echo $r['interest']; ?></td>
				<td><?php echo $r['acceptance_fee']; ?></td>
				<td><?php echo $r['late_fee']; ?></td>
				<td><?php echo $r['contract_variation_fee']; ?></td>
				<td><?php echo $r['cheque_dishonoured_fee']; ?></td>
				<td><?php echo $r['termination_fee']; ?></td>
				<td><?php echo $r['legal_fee']; ?></td>
				<td><?php echo $r['late_interest']; ?></td>
				<td><?php echo $r['repayments'] - $r['principal']; ?></td>
			</tr>
			<?php } ?>
		</table>
		<?php } ?>
	</body>
</html>
