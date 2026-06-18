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
		<h2></h2>
		<!--<p>
			<?php echo $nice_date; ?>
		</p>-->
		<p>
			Director/Human Resource Manager<br />
		</p>
		<div style="width: 100%;padding-left:70px; padding-top:10px;">
			<table style="width: 100%;">
				<tr>
					<td style="padding: 0; "><strong><?php echo $company; ?></strong></td>
				</tr>
			</table>
			<div style="width: 60%; margin-left:5px; "><strong><?php echo $business_address; ?></strong></div>
		</div>
		<p style="padding-top:40px;">
			Dear Sir/Mdm,
		</p>
		<?php if($hr_letter_content) { 
			echo $hr_letter_content; 
		} else { ?>
		<p>
			We would like to kindly bring to your attention that <?php echo $borrower_name; ?> has taken a loan from our company on the <?php echo $disbursement_date; ?>.
		</p>
		<p>
			We have repeatedly tried to contact the individual when the payments were due but there has been no response to our calls nor has the individual made any attempt to renegotiate or settle the loan.
		</p>
		<p>
			As such, we would like to seek your assistance in this matter to help us resolve this situation amicably. Our records as per when the loan was taken indicate that <?php echo $borrower_name; ?> works with your company, hence this request.
		</p>
		<p>
			Could you help to inform the individual of this letter to get in touch with us as soon as possible?
		</p>
		<?php } ?>
		<p>
			Yours faithfully, 
			<br /><br /><br />
			For and on behalf of<br />
			<?php echo $lender_name; ?><br />
			(Tel: <?php echo $service_phone; ?>)
		</p>
		<div id="footer">
			(Company Reference No. : <?php echo $registration_number; ?>)<br />
			<?php echo $address1; ?><br />
			Tel: <?php echo $service_phone; ?> Fax: <?php echo $fax; ?>
		</div>
	</body>
</html>

