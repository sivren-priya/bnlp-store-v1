<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			* {font-size: 10pt; margin: 0; padding: 0;}

			.header {text-align: center;}
			#footer {font-size: 8pt;text-align: center;}
			h1 {font-size: 20pt;}
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 8px; padding-bottom: 8px; font-size: 13pt; text-align: center;}
		
		</style>
	</head>
	<body>
		<?php if($demand_letter_content) { 
			echo $demand_letter_content; 
		} else { ?>
		<div class="header">
			<h1><?php echo $lender_name; ?></h1>
			<div>
				Lic No. <?php echo $license_number; ?><br />
				<?php echo $address1; ?>
			</div>
		</div>
		<p>
			Your Loan Account No: <?php echo $account_number; ?><br />
			Our Ref:<br />
			Date: <?php echo $nice_date; ?><br />
		</p>
		<h2>LETTER OF DEMAND</h2>
		<p>
			<?php echo $borrower_name; ?><br />
			<?php if($designation) echo "$designation, $company<br />"; ?>
			<?php echo $borrower_address; ?>
		</p>
		<p>
			Dear Customer, 
		</p>
		<p>
			<strong>Loan Account No. <?php echo $account_number; ?></strong><br />
			Loan Amount: $<?php echo $disbursement_amount; ?><br />
			Loan Date: <?php echo $disbursement_date; ?>
		</p>
		<p>
			Your loan repayment is due but till today we have not been able to contact you and yet to receive the installments loan repayment from you. Despite umpteen calls, there is no response from you at all.
		</p>
		<?php if($type != "loan amount") { ?>
		<p>
			Till today, there is an outstanding sum of S$<?php echo $total_due; ?>.
		</p>
		<?php } ?>
		<p>
			<strong>Since you have difficulties in the loan repayment, you can have your repayment schedule to be re-scheduled in your favor. This is to prevent us from engaging the debt collection company and lastly taking legal actions against you.</strong>
		</p>
		<p>
			Please do call us at <?php echo !empty($agent_phone) ? htmlspecialchars($agent_phone) : $service_phone; ?> to assist you in solving your problems and allow us to help you to reschedule your loan payment so that you can avoid all the late charges to be imposed.
		</p>
		<p>
			We look forward to hear from you soon.
		</p>
		<p>
			Thankyou.<br />
			Yours faithfully, 
			<br /><br /><br />
			For and on behalf of<br />
			<?php echo $lender_name; ?><br />
			(<?php if(!empty($agent_name) || !empty($agent_phone)){ ?>Contact: <?php echo isset($agent_name) && $agent_name ? htmlspecialchars($agent_name) : ''; if(!empty($agent_name) && !empty($agent_phone)) echo ', '; echo 'Tel: '.htmlspecialchars(!empty($agent_phone) ? $agent_phone : $service_phone); ?><?php } else { ?>Tel: <?php echo $service_phone; ?><?php } ?>)
		</p>
		<div id="footer">
			(Company Reference No. : <?php echo $registration_number; ?>)<br />
			<?php echo $address1; ?><br />
			Tel: <?php echo !empty($agent_phone) ? htmlspecialchars($agent_phone) : $service_phone; ?> Fax: <?php echo $fax; ?>
		</div>
		<?php } ?>
	</body>
</html>
