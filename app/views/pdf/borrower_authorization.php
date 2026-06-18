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
			
		</style>
	</head>
	<body>
		<?php echo $letter_head; ?>
		<h2>AUTHORISATION LETTER</h2>
		<p>Date: <?php echo $nice_date; ?></p>
		<p>
			Director/Human Resource Manager<br />
			<?php echo $company; ?>(Hereinafter called "the employer")<br />
			<?php echo $business_address; ?><br />
		</p> 
		<p>Dear Sir/Mdm,</p>
		<p style="text-align: center;"><strong>AUTHORISATION AND CONSENT TO ALLOW MY EMPLOYER TO DEDUCT PORTION OF MY MONTHLY SALARY IN SETTLEMENT OF MY LOAN WITH <?php echo $lender_name; ?></strong></p>
		<p>I/We, the undersigned, as the borrower or guarantor of <?php echo $lender_name; ?> hereby confirm that I am indebted to <?php echo $lender_name; ?>, in the sum of <strong>S$<?php echo $disbursement_amount; ?></strong> being a credit loan granted to me on <strong><?php echo $disbursement_date; ?></strong>.</p>

		<p>In consideration of the said loan, I/We agree to the followings:</p>

		<p>a) hereby wholly, unconditionally and irrevocably direct, authorise and consent to the deduction of my monthly salary in repayment to <?php echo $lender_name; ?> in settlement of my loan;</p>

		<p>b) hereby wholly, unconditionally and irrevocably direct, authorise and consent to allow <?php echo $lender_name; ?> to claim from my salary due to my default payment to them;</p>

		<p>c) Hereby agree to indemnify you and your successors and assigns and hold you and/or your successors and assigns harmless against all actions, claims, demands, costs and expenses which may be brought against or suffered by you or your successors and assigns as a result of my said authorisation, direction and consent.</p>

		<p>
			Yours faithfully, 
			<br /><br /><br /><br />
			__________________________________
			<br />
			<strong>Customer Name:</strong> <?php echo $borrower_name; ?><br />
			<strong>NRIC:</strong> <?php echo $borrower_uid; ?>
		</p>
	</body>
</html>

