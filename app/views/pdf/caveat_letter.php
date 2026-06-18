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
			
			.align_center {text-align: center;}
			.align_left {text-align: left;}
			.align_right {text-align: right;}
			
			table {width: 100%; margin-bottom: 15px;}
		
		</style>
	</head>
	<body>
		<?php echo $letter_head; ?>
		<p>
			Date: <?php echo $date; ?>
		</p>
		<p>
			To: <strong>SINGAPORE LAND REGISTRY</strong><br />
			(hereinafter called "the Registrar")<br />
			<br />
			<strong><?php echo $lender_name; ?>(License Number: (<?php echo $license_number; ?>))<br /></strong>
			<?php echo $address1; ?>
		</p>
		<p>
			Dear Sirs, 
		</p>
		<p>
			<strong>AUTHORISATION AND CONSENT TO LODGEMENT OF CAVEAT BY THE CAVEATER ON PROPERTY - <?php echo $property_address; ?></strong><br />
			(Hereinafter called "the Property")
		</p>
		<p>
			I/We, the undersigned, as the Registered Proprietor of the above property:-<br /><br />
			1. hereby wholly, unconditionally and irrevocably direct, authorize and consent to the Caveator lodging a Caveat on/against the Property to secure the Caveator’s interest in the Property and/or in the sale proceeds of the Property to fully repay all loans granted or to be granted by the Caveator to me from time to time;<br /><br />
			2. hereby wholly, unconditionally and irrevocably direct, authorize and consent to the Registrar to allow the lodgement of a Caveat by the Caveator on/against the Property;<br /><br />
			3. hereby agree to indemnify you and your successors and assigns and hold you and/or your successors and assigns harmless against all actions, claim demands, cost and expenses which may be brought against or suffered by and/or your successors and assigns as a result of my said authorization, direction and consent.<br /><br />
		</p>
		<p>
			Yours faithfully, 
			<table class=\"blank\">
				<tr>
					<td>
					<br /><br /><br />
					________________________________<br />
					Name: <?php echo $borrower; ?><br />
					NRIC: <?php echo $uid; ?><br />
					</td>
					<td class="">
					<br /><br /><br />
					________________________________<br />
					Name: <?php echo $second_person_name; ?><br />
					NRIC: <?php echo $second_person_uid; ?><br />
					</td>
				</tr>
			</table>
		</p>
		<br /><br />
		<div id="footer">
			(Company Reference No. : <?php echo $registration_number; ?>)<br />
			<?php echo $address1; ?><br />
			Tel: <?php echo $service_phone; ?> Fax: <?php echo $fax; ?>
		</div>
	</body>
</html>
