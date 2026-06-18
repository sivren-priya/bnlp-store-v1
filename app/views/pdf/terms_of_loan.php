<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			* {font-size: 10pt; margin: 0; padding: 0;}

			.header {text-align: center;}
			#footer {font-size: 8pt; text-align: center;}
			h1, .subject {text-align: center; font-size: 15pt; }
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 8px; padding-bottom: 8px; font-size: 13pt; text-align: center;}
			th {vertical-align: top;}
		</style>
	</head>
	<body>
		<table>
			<tr>
				<th>UEN No.</th>
				<td><?php echo $registration_number; ?></td>
				<td rowspan="6" style="text-align: center; font-weight: bold; font-size: 21px; border: 2px solid #000; width: 40%; padding: 10px 0;">
					LOAN ACCOUNT NO.: <?php echo $account_number; ?>
					<br /><br />
					MONEYLENDERS ACT (CHAPTER 188)
					(Section 19)
				</td>
			</tr>
			<tr>
				<th>Business Name</th>
				<td><?php echo $lender_name; ?></td>
			</tr>
			<tr>
				<th>Business Address</th>
				<td><?php echo $address1; ?></td>
			</tr>
			<tr>
				<th>Name of Contact Person</th>
				<td><?php echo $contact_person; ?></td>
			</tr>
			<tr>
				<th>Position</th>
				<td><?php echo $designation; ?></td>
			</tr>
			<tr>
				<th>Contact No</th>
				<td><?php echo $service_phone; ?></td>
			</tr>
		</table>
		<h1 class="subject">LICENSEE TO INFORM BORROWER OF TERMS OF LOAN</h1>
		<h3>INTEREST</h3>
		<ol>
			<li>Nominal Interest rate to be charged on the loan per annum is <?php echo $annual_interest_rate; ?>.</li>
			<li>Interest will be calculated on a <?php echo $interest_calculation_method; ?> basis.</li>
			<li>The interest on the principal will be credited on the due date, which will be the Customer's salary date, or on a date to be mutually agreed upon between the Licensee and the Customer.</li>
			<li>The rate of interest to be charged on late payment of principal and interest is, <?php echo $annual_late_interest_rate; ?>% per annum. Late interest will be computed on a daily basis on the outstanding amount.</li>
			<li>
				Permitted fees
				<ol>
					<li>
						A handling fee will be charged in each of the following instances:-
						<ol>
							<?php if($acceptance_fee > 0) { ?>
							<li>Administrative Fee: $<?php echo $acceptance_fee; ?></li>
							<?php } ?>
							<?php if($cheque_dishonour_fee > 0) { ?>
							<li>Cheque Dishonoured Fee: $<?php echo $cheque_dishonour_fee; ?></li>
							<li>Unsuccessful GIRO Fee: $<?php echo $cheque_dishonour_fee; ?></li>
							<?php } ?>
							<?php if($late_fee > 0) { ?>
							<li>Late Fee: $<?php echo $late_fee; ?> for each <?php echo ($borrower_incorporation_number)? 'installment': 'installment';?></li>
							<?php } ?>
							<?php if($contract_variation_fee > 0) { ?>
							<li>Contract Variation: $<?php echo $contract_variation_fee; ?></li>
							<?php } ?>
							<?php if($termination_fee > 0) { ?>
							<li>Early Redemption Fee: $<?php echo $termination_fee; ?></li>
							<?php } ?>
							<!--<li>Legal Costs: $<?php echo $legal_fee; ?></li>-->
						</ol>
					</li>
					<li>In the event of legal proceedings being commenced against the Customer and/or Surety, the Customer and/or Surety shall pay to the Licensee on demand on a full indemnity basis, all fees, costs and expenses, legal or otherwise, in connection with the recovery of money due thereafter, under the Loan.</li>
				</ol>
			</li>
		</ol>
		<h3>TERM LOAN</h3>
		<ul>
			<li>Payment Frequency - <?php echo $payment_frequency; ?></li>
			<li>Number of Installments - <?php echo $installment_count; ?></li>
			<li>Amount of Installment - $<?php echo $ps_principal+$ps_interest; ?> (Principal: $<?php echo $ps_principal; ?> Interest: $<?php echo $ps_interest; ?>)</li>
			<li>Total Amount Due: $<?php echo $total_ps_principal+$total_ps_interest; ?> (Principal: $<?php echo $total_ps_principal; ?>) (Interest: $<?php echo $total_ps_interest; ?>)</li>
		</ul>
		
		<h3>DECLARATION BY BORROWER & SURETY</h3>
		<p>1. The Terms of Loan have been read and explained to me by the Licensee in English/Chinese/Malay/Tamil and I have understood it.</p>
		<!--<p>2. Do you want us to send you the Statement of Accounts every 6 months - <input type='checkbox' /> Yes <input type='checkbox' /> No</p>-->
		<p>Acknowledged by:</p>
		<?php echo get_signature("b1", "<br /><br />__________________________________"); ?>
		<br />
		Customer's Signature - <?php echo $display_date; ?><br />
		Name/NRIC No of Customer: <?php echo $borrower; ?>/<?php echo $borrower_uid; ?>
		
		<br /><br />
		<?php echo get_signature("s1", "<br /><br />__________________________________"); ?>
		<br />
		Surety's Signature - <?php echo $display_date; ?><br />
		Name/NRIC No. of Surety: 
		<?php if($surety) { echo $surety; ?>/<?php echo $surety_uid; } ?>
	</body>
</html>

