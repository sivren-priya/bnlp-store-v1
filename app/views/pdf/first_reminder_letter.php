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
		</style>
	</head>
	<body>
		<?php if($first_reminder_letter_content) { 
			echo $first_reminder_letter_content; 
		} else { ?>
		<div><?php echo $letter_head; ?></div>
		<div style="width: 100%;padding-left:70px; padding-top:45px;">
			<?php 
				$timestamp = strtotime($nice_date);
				$letterDate = date('d/m/Y', $timestamp);
				echo $letterDate;
			?>
		</div>
		<div style="width: 100%;padding-left:70px; padding-top:20px;">
			<table style="width: 100%;">
				<tr>
					<td style="padding: 0; "><strong><?php echo strtoupper($borrower_name); ?></strong></td>
				</tr>
			</table>
			<div style="width: 60%; margin-left:5px;"><strong><?php echo strtoupper($borrower_address); ?></strong></div>
		</div><br />
		<p>
			Dear <?php echo strtoupper($borrower_name); ?>, 
		</p><br>
		<p>
			<strong>FIRST REMINDER FOR OVERDUE PAYMENT</strong>
		</p><br>
		<p>
			This is a first letter to remind you that your payment of SGD<?php echo $total_due; ?>, which is inclusive of interest, late interest and penalty fee for late repayment under loan account no. <?php echo $account_number; ?> is overdue. 
		</p>
		<P>
			Please arrange payment by <?php echo $nice_date; ?>. You can do so either by bank transfer to our DBS Current Account, Account No. 003-9283210 or by cash to our office at:
		</P>
		<div class ="header">
			<h3 style="margin-bottom: 0 none;"><?php echo $lender_name; ?></h3>
			<div>
				<?php echo $address1; ?>
			</div>
			<div>
				Opening hours: Monday – Friday | 8:30am – 8:00pm<br>
				Closed on public holidays
			</div>
		</div>
		<p>
			If you are paying by bank transfer, please notify us at 6481 1788 after you have completed the transaction.
		</p>
		<p>
			Thank you for your attention.
		</p>
		<p>
			Yours sincerely, 
			<br />
			<strong><?php echo $lender_name; ?></strong><br />
		</p>
		<p style="font-size: 10pt">
			<i>This is a computer generated letter. No signature is required.</i>
		</p>
		<p style="font-size: 10pt">
			<strong><i>Please ignore this letter if you have already made payment.</i></strong>
		</p><br>
		<p>
			CC: Adullam Life Counselling
		</p>
		<p>
			CC: SIMONE GWEE QUN YAN
			<div style="width: 60%; margin-left:25px;">
	       		BLK 690 HOUGANG STREET 61 <br>
        		#07-254 <br>
        		Singapore 530690
			</div>
		</p>
		<?php } ?>
	</body>
</html>