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
			<li>Nominal interest rate per month is <?php echo $nominal_interest_rate; ?>.</li>
			<li>Interest will be calculated on a <?php echo $interest_calculation_method; ?> basis.</li>
			<li>The interest on the principal will be credited on the due date, which will be the Customer's salary date, or on a date to be mutually agreed upon between the Licensee and the Customer.</li>
			<li>Nominal interest rate to be charged for late payment of principal or interest is <?php echo $nominal_late_interest_rate; ?>. Late interest will be computed on a daily basis on the outstanding amount.</li>
			<li>
				Permitted fees
				<ol>
					<li>
						A fee will be charged in each of the following instances:-
						<ol>
							<?php if($acceptance_fee > 0) { ?>
							<li>Administrative Fees: $<?php echo $acceptance_fee; ?></li>
							<?php } ?>
							<?php if($cheque_dishonour_fee > 0) { ?>
							<li>Cheque Dishonoured Fee: $<?php echo $cheque_dishonour_fee; ?></li>
							<li>Unsuccessful GIRO Fee: $<?php echo $cheque_dishonour_fee; ?></li>
							<?php } ?>
							<?php if($late_fee > 0) { ?>
							<li>Late Fee: $<?php echo $late_fee; ?> for each <?php echo ($borrower_incorporation_number)? 'installment': 'month'?></li>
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
					<li>In the event of legal proceedings being commenced against the Customer and/or Surety, the Customer and/or Surety shall pay the legal costs incurred for the recovery of the loan, as may be ordered by a court to be paid to the licensee.</li>
				</ol>
			</li>
		</ol>
		<h3>TERM LOAN</h3>
		<ul>
			<li>Payment Frequency - <?php echo $payment_frequency; ?></li>
			<li>Number of Installments - <?php echo $installment_count; ?></li>
			<li>Amount of Installment - $<?php echo $ps_principal+$ps_interest; ?></li>
			<li>Total Amount Due: $<?php echo $total_ps_principal+$total_ps_interest; ?> (Principal: $<?php echo $total_ps_principal; ?>) (Interest: $<?php echo $total_ps_interest; ?>)</li>
			<li>Total Disbursed Amount (after deducting Administrative Fee): $<?php echo $disbursed_amount; ?></li>
		</ul>
		
		<h3>DECLARATION BY BORROWER & SURETY</h3>
		<p>1. The Terms of Loan have been read and explained to me by the Licensee in English/Chinese/Malay/Tamil and I have understood it.</p>
		<!--<p>2. Do you want us to send you the Statement of Accounts every 6 months - <input type='checkbox' /> Yes <input type='checkbox' /> No</p>-->
		<p>Acknowledged by:</p>
		
		<table>
		<tbody>
			<tr>
				<td width="50%">
					<br /><br />__________________________________
					<br />
					Customer: <?php echo $borrower; ?>/<?php echo $borrower_uid; ?> <?php echo $display_date; ?><br />
				</td>
				
				<td width="50%">
					<?php if($surety) { ?>
					<br /><br />__________________________________
					<br />
					Surety: <?php echo $surety; ?>/<?php echo $surety_uid; ?> <?php echo $display_date; ?><br />
					<?php } ?>
				</td>
			</tr>
			<tr>
				<td>
					<?php if($borrower2) { ?>
					
					<br /><br />__________________________________
					<br />
					Customer2: <?php echo $borrower2; ?>/<?php echo $borrower2_uid; ?> <?php echo $display_date; ?><br />
					
					<?php } ?>
				</td>
				
				<td>
					<?php if($surety2) { ?>
					
					<br /><br />__________________________________
					<br />
					Surety2: <?php echo $surety2; ?>/<?php echo $surety2_uid; ?> <?php echo $display_date; ?><br />
					<?php } ?>

					<?php if($surety3) { ?>
					
					<br /><br />__________________________________
					<br />
					Surety3: <?php echo $surety3; ?>/<?php echo $surety3_uid; ?> <?php echo $display_date; ?><br />
					<?php } ?>

					<?php if($surety4) { ?>
					
					<br /><br />__________________________________
					<br />
					Surety4: <?php echo $surety4; ?>/<?php echo $surety4_uid; ?> <?php echo $display_date; ?><br />
					<?php } ?>
				</td>
			</tr>
		</tbody>
		</table>

	</body>
</html>

