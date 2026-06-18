<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">
<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"en\" >
	<head>
		<style>
			body{font-size: 9pt; font-family: arial, helvetica, georgia;}

			table {width: 100%;}
			table td, table th {vertical-align: top;text-align: left;}

			.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
			.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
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
		</style>
	</head>
	<body>
		<h1><?php echo $lender_name; ?></h1>
		<h2 class="align_center">Monthly Disbursement and Repayment report for <?php echo "$month/$year"; ?></h2>
		<table class="listing" cellpadding="7">
			<tr>
				<th>Disbursements</th>
				<th width="0%"><?php echo $disbursements; ?></th>
			</tr>
		</table>
		<br /><br />
		<table class="listing" cellpadding="7">
			<tr>
				<th>Repayments</th>
				<th width="0%"><?php echo $repayments; ?></th>
			</tr>
			<tr>
				<th>Principal</th>
				<th width="0%"><?php echo $principal; ?></th>
			</tr>
			<tr>
				<th>Interest</th>
				<th width="0%"><?php echo $interest; ?></th>
			</tr>
			<tr>
				<th>Administrative Fee</th>
				<th width="0%"><?php echo $acceptance_fee; ?></th>
			</tr>
			<tr>
				<th>Late Fee</th>
				<th width="0%"><?php echo $late_fee; ?></th>
			</tr>
			<tr>
				<th>Legal Fee</th>
				<th width="0%"><?php echo $legal_fee; ?></th>
			</tr>
			<tr>
				<th>Late Interest</th>
				<th width="0%"><?php echo $late_interest; ?></th>
			</tr>
			<tr>
				<th>Renewal Fee</th>
				<th width="0%"><?php echo $renewal_fee; ?></th>
			</tr>
			<tr>
				<th>Contract Variation Fee</th>
				<th width="0%"><?php echo $contract_variation_fee; ?></th>
			</tr>
			<tr>
				<th>Cheque Dishonoured Fee</th>
				<th width="0%"><?php echo $cheque_dishonoured_fee; ?></th>
			</tr>
			<tr>
				<th>Termination Fee</th>
				<th width="0%"><?php echo $termination_fee; ?></th>
			</tr>
		</table>
		<br /><br />
		<table class="listing" cellpadding="7">
			<?php foreach($books as $b=>$a) { ?>
			<tr>
				<th><?php echo $b; ?></th>
				<th width="0%"><?php echo $a; ?></th>
			</tr>
			<?php } ?>
		</table>
	</body>
</html>
