<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			* {font-size: 10pt; margin: 0; padding: 0;}

			.header {text-align: center;}
			#footer {font-size: 8pt;text-align: center;}
			h1 {font-size: 20pt;}
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 5px; padding-bottom: 5px; font-size: 13pt; text-align: center;}
		
		</style>
	</head>
	<body>
		<?php echo $letter_head; ?>
		<h2>CERTIFICATION OF INSTALMENT DISCHARGE</h2>
		<p>
			Date: <?php echo $last_repayment_date; ?>
		</p>
		<p>
			<?php echo $borrower_name; ?> (NRIC: <?php echo $uid; ?>)<br />
			<?php if($designation) { /*echo "$designation, $company<br />";*/ } ?>
			<?php echo $borrower_address; ?>
		</p>
		<p>
			Your Instalment Account No: <strong><?php echo $account_number; ?></strong>
		</p>
		<p>
			Dear Customer, 
		</p>
		<p>This is to certify that the above borrower has fully repaid the instalment disbursed from our company, <?php echo $lender_name; ?> on <?php echo $last_repayment_date; ?>.</p>
		<p>Therefore, this above instalment number is being discharged of your liabilities towards our company, <?php echo $lender_name; ?> from the above date hereof.</p>
		<div class ="header">
			<h3><?php echo $lender_name; ?></h3>
			<div>
				<?php echo $address1; ?>
			</div>
		</div>
		<p>If you have any queries please contact <strong><?php echo $lender_name; ?></strong> at Tel: <strong><?php echo $service_phone; ?></strong>.</p>
		<!--
		<p>
			Yours faithfully, 
			<br /><br /><br /><br />
			_______________________________<br />
			For and on behalf of<br />
			<?php echo $lender_name; ?><br />
			(Tel: <?php echo $service_phone; ?>)
		</p>
		-->
		<p>&nbsp;</p>
		<p>&nbsp;</p>
		<p>&nbsp;</p>
		<p>&nbsp;</p>
		<div id="footer">
			(Company Reference No. : <?php echo $registration_number; ?>)<br />
			<?php echo $address1; ?><br />
			Tel: <?php echo $service_phone; ?> Fax: <?php echo $fax; ?>
		</div>
	</body>
</html>

