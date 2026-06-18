<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			* {font-size: 10pt; margin: 0; padding: 0;}

			.header {text-align: center;}
			#footer {font-size: 8pt;text-align: center;}
			h1 {font-size: 20pt;}
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 4px; padding-bottom: 4px; font-size: 15pt; text-align: center;}
			p {margin-bottom: 0;}
			
			.signatures {}
			.half {float: left; width: 50%; }
		</style>
	</head>
	<body>
		<h2>
			<?php echo $borrower_name; ?><br />
			<?php echo $borrower_address; ?>
		</h2>
		<p>
			<?php if(!get_option('hide_consolidated_ps_date')) { ?>Date: <?php echo date("d-m-Y"); ?><br /><?php } ?>
			<?php if($designation && false) echo "$designation, $company<br />"; ?>
			<strong></strong><br />
			<strong><?php echo $borrower_phones; ?></strong>
		</p>
		<p>
			<strong>To:</strong>

			<strong><?php echo $lender_name; ?></strong><br />
			Registration No.: <?php echo $registration_number; ?><br />
			License No.:  <?php echo $license_number; ?><br />
			<?php echo $lender_address; ?><br />
			Phone: <?php echo $service_phone; ?><br />
		</p>
		<p>
			Loan account number: <?php echo $account_number; ?>
		</p>
		<p>
			<strong>Subject: Contract Variations</strong>
		</p>
			I would like to request for the terms to my loan account number <?php echo $account_number; ?> to be varied if I could not fulfill the repayment of the loan as per the terms of the contract.
		</p>
		<p>
			I hereby confirmed and agreed to the varied terms as advised to me and the fee so incurred to vary the contract.
		</p>
		<p class="signatures">
			Yours faithfully,<br /><br /><br /><br /><br />
			<div class="half">
				________________________<br />
				<strong>Customer’s Signature</strong><br />
				Customer’s Name: <?php echo $borrower_name; ?><br />
				Customer’s ID: <?php echo $borrower_uid; ?><br />
			</div>
			<div class="half">
				________________________<br />
				<strong>Surety’s Signature</strong><br />
				Surety’s Name: <?php echo $surety_name; ?><br />
				Surety’s ID: <?php echo $surety_uid; ?><br />
				
				<?php foreach($co_sureties as $key=>$value){?>
					<br>
				________________________<br />
				<strong>Surety’s Signature</strong><br />
					Surety’s Name: <?php echo $value['name']; ?><br />
					Surety’s ID: <?php echo $value['uid']; ?><br />
				
				<?php } ?>
			</div>
		</p>
		<p>
			<strong>Accepted By</strong><br /><br /><br /><br /><br />
			________________________<br />
			<?php echo $lender_name; ?>
		</p>
	</body>
</html>
