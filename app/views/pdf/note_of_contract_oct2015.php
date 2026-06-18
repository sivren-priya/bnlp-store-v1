<?php echo $letter_head; ?>
<h1 class='subject'>NOTE OF CONTRACT MONEYLENDERS ACT (CHAPTER 188)</h1>
<div style="line-height: 175%;">
<?php echo nl2br($tnc); ?>
<br /><br /></div>
<pagebreak />
            <table cellpadding="5" class="simple">
			<tr><th class="section_head" colspan="2">1. Money Lender</th></tr>
			<tr><td>Business name:</td><th><?php echo $lender_name; ?></th></tr>
			<tr><td>Business address:</td><th><?php echo get_option('address1'); ?></th></tr>
			<tr><td>Licence number:</td><th><?php echo get_option('license_number'); ?></th></tr>
		</table>
		<table cellpadding="5" class="simple">
			<tr><th class="section_head" colspan="2">2. Particulars of Customer</th></tr>
			<tr><td>Name:</td><th><?php echo $b_sign_name; ?></th></tr>
			<tr><td>Personal ID No./ Incorporation or Registration No.:</td><th><?php echo $b_uid; ?></th></tr>
<?php foreach($ab_name as $ab) { ?>
			<tr><td>Name:</td><th><?php echo $ab['name']; ?></th></tr>
			<tr><td>Personal ID No./ Incorporation or Registration No.:</td><th><?php echo $ab['uid']; ?></th></tr>
<?php } ?>
		</table>
	
		<table cellpadding="5" class="simple">
			<tr><th class="section_head" colspan="2">3. Particulars of Surety(ies)</th></tr>
			<tr><td>Name:</td><th><?php echo $s_name; ?></th></tr>
			<tr><td>Personal ID No./ Incorporation or Registration No.:</td><th><?php echo $s_uid; ?></th></tr>
<?php foreach($as_name as $as) { ?>
			<tr><td>Surety Name:</td><th><?php echo $as['name']; ?></th></tr>
			<tr><td>Surety Personal ID No./ Incorporation or Registration No.:</td><th><?php echo $as['uid']; ?></th></tr>
<?php } ?>
<?php if($s3_name) { ?>
			<tr><td>Surety Name:</td><th><?php echo $s3_name; ?></th></tr>
			<tr><td>Surety Personal ID No./ Incorporation or Registration No.:</td><th><?php echo $s3_uid; ?></th></tr>
<?php } ?>
<?php if($s4_name) { ?>
			<tr><td>Surety Name:</td><th><?php echo $s4_name; ?></th></tr>
			<tr><td>Surety Personal ID No./ Incorporation or Registration No.:</td><th><?php echo $s4_uid; ?></th></tr>
<?php } ?>
		</table>
	
		<table cellpadding="5" class="simple">
			<tr><th class="section_head" colspan="2">4. Particulars of Loan</th></tr>
			<tr><td>Date of loan (dd/mm/yyyy):</td><th><?php echo $date; ?></th></tr>
			<tr><td>Loan Account No.:</td><th><?php echo $account_number; ?></th></tr>
			<tr><td>Mode of loan disbursement:</td><th><?php echo $payment_type; ?></th></tr>
			<tr><td>Loan Amount:</td><th>$<?php echo $amount; ?></th></tr>
			<tr><td>-- <?php echo $payment_type; ?>:</td><th style="font-weight: normal;">$<?php echo $book_amount; ?></th></tr>
			<?php if($payment_type1) { ?>
			<tr><td>-- <?php echo $payment_type1; ?>:</td><th style="font-weight: normal;">$<?php echo $book_amount1; ?></th></tr>
			<?php }	?>
			<tr><td>Type of Loan:</td><th><?php echo $type; ?></th></tr>
			<tr><td>Purpose of Loan:</td><th><?php echo $purpose; ?></th></tr>
			<tr><td>Payment Frequency:</td><th><?php echo $payment_frequency; ?></th></tr>
			<tr><td>Nominal interest rate per month:</td><th><?php echo $nominal_interest_rate; ?></th></tr>
			<!--<?php if($eir_interest_rate) { ?>
			<tr><td>Effective Interest Rate (Annually):</td><th><?php echo $eir_interest_rate; ?></th></tr>
			<?php } ?>-->
			<tr><td>Nominal rate of late interest (per month):</td><th><?php echo $nominal_late_interest_rate; ?></th></tr>
			<tr><td>Details of security(if any):</td><th><?php echo $security_details; ?></th></tr>
		</table>
		
		<div style="page-break-inside: avoid;">
			<table cellpadding="5" class="simple">
				<tr><th class="section_head" colspan="2">5. Customer(s) Declaration</th></tr>
				<tr>
					<td colspan="2" width="400">
						I/We*, the borrower(s), desire to borrow from the moneylender the sum of <strong>$<?php echo $amount; ?></strong> (called "the principal") and promise to repay to the moneylender the principal with interest at the nominal interest rate of <strong><?php echo $nominal_interest_rate; ?>
						<!-- <?php if($eir_interest_rate) { ?> or <?php echo $eir_interest_rate; ?> EIR annually <?php } ?> -->
						</strong> from the date of the loan until the principal and interest are fully repaid. 
						<br /><br />
						I/We*, the borrower(s) acknowledge receiving the principal of <strong>$<?php echo $amount; ?></strong> , from the moneylender /moneylender's agent *.
						<br /><br />
						If the borrower or his agent does not understand English:
						<br /><br />
						I/We* acknowledge that the moneylender/moneylender's agent* has explained to me/us* the terms of this Note of Contract, including the "Important Information" and any schedule of repayment attached, and the acknowledgements above, in <strong><?php echo $language; ?></strong>(a language/dialect) which I/we* understand.
						<br /><br />
					</td>
				</tr>
			</table>
			<table class="blank signature">
				<tr>
					<th colspan="2" class="underline">Customer(s)</th>
					<th colspan="2" class="underline">Money Lender</th>
				</tr>
				<tr>
					<td><?php echo $b_sign_name; ?></td>
					<td>
						<?php echo get_signature("b1", "<br /><hr /><br />"); ?>
						<?php echo $date; ?>
					</td>
					<td><?php echo $lender_name; ?></td>
					<td>
						<?php echo get_signature("l", "<br /><hr /><br />"); ?>
						<?php echo $date; ?>
					</td>
				</tr>
				<?php for($i = 0; $i < count($ab_name); $i++) { ?>
				<tr><td class="space"></td></tr>
				<tr>
					<td><?php echo $ab_name[$i]['name']; ?></td>
					<td><br /><hr /><br /><?php echo $date; ?></td>
					<td></td>
					<td><br /><br /></td>
				</tr>
				<?php } ?>
			</table>
		</div>
			<table cellpadding="5" class="simple">
			<tr><th class="section_head" colspan="2">6. Surety(ies) Declaration</th></tr>
			<tr>
				<td colspan="2">
					I/We*, the surety(ies), acknowledge that the moneylender has agreed to grant to the borrower a loan of <strong>$<?php echo $amount; ?></strong> (called "the principal") in accordance with the terms and conditions of this Note of Contract.
					<br /><br />
					I/we* jointly and severally agree that, if default is made by the borrower in repayment of the principal or in payment of the interest or permitted fees (including any part of such principal interest or fees), I/we* shall pay to the moneylender such principal, interest and fees, as remains unpaid.
					<br /><br />
					If the Surety(ies) or his or their agent(s) does not or do not understand English:
					<br /><br />
					I/We* further acknowledge that the moneylender/moneylender's agent* has explained to me/us* the terms and conditions of this Note of Contract, including the "Important Information", in <strong><?php echo $language; ?></strong>(a language/dialect) which I/we* understand.
					<br /><br />
				</td>
			</tr>
		</table>
		<table class="blank signature">
			<tr>
				<th colspan="2" class="underline">Surety(ies)</th>
				<th colspan="2" class="underline">Money Lender</th>
			</tr>
			<tr>
				<td><?php echo $s_name; ?></td>
				<td><?php echo get_signature("s1", "<br /><hr /><br />").$date; ?></td>
				<td><?php echo $lender_name; ?></td>
				<td><?php echo get_signature("l", "<br /><hr /><br />").$date; ?></td>
			</tr>
			<?php for($i = 0; $i < count($as_name); $i++) { ?>
			<tr><td class="space"></td></tr>
			<tr>
				<td><?php echo $as_name[$i]['name']; ?></td>
				<td><br /><hr /><br /><?php echo $date; ?></td>
				<td></td>
				<td><br /><br /></td>
			</tr>
			<?php } ?>
			
			<?php if($s3_name) { ?>
			<tr><td class="space"></td></tr>
			<tr>
				<td><?php echo $s3_name; ?></td>
				<td><br /><hr /><br /><?php echo $date; ?></td>
				<td></td>
				<td><br /><br /></td>
			</tr>
			<?php } ?>
			<?php if($s3_name) { ?>
			<tr><td class="space"></td></tr>
			<tr>
				<td><?php echo $s4_name; ?></td>
				<td><br /><hr /><br /><?php echo $date; ?></td>
				<td></td>
				<td><br /><br /></td>
			</tr>
			<?php } ?>
		</table>
	
		<table cellpadding="5" class="simple">
			<tr><th class="section_head" colspan="2">7. Customer(s) and Surety(ies) Joint Declaration</th></tr>
			<tr>
				<td colspan="2">
					We, the borrower(s) and surety(ies), further acknowledge that we received a copy of this Note of Contract, including the schedule of repayment (if any), after it had been signed by us/our agent(s)* and by the moneylender/moneylender's agent*, and before/at the time* the principal was disbursed to the borrower or his agent.<br /><br />
					If the borrower(s) or surety(ies) or his/their agents does not or do not understand English:
					<br /><br />
					I/We* further acknowledge that the moneylender/moneylender's agent* has explained to me/us* this acknowledgement of receipt of the Note of Contract in <strong><?php echo $language; ?></strong>(a language/dialect) which I/we* understand.
					<br /><br />
				</td>
			</tr>
		</table>
		<table class="blank signature">
			<tr>
				<th class="underline">Customer(s)</th>
				<th class="underline">Surety(ies)</th>
			</tr>
			<tr>
				<td>
					<table style="width: 300px;">
						<tr>
							<td style="width: 50%;"><?php echo $b_sign_name; ?></td>
							<td style="width: 50%;"><br /><hr /><br /><?php echo $date; ?></td>
						</tr>
					</table>
					<?php foreach($ab_name as $ab) { ?>
					<table style="width: 300px;">
						<tr>
							<td style="width: 50%;"><?php echo $ab['name']; ?></td>
							<td style="width: 50%;"><br /><hr /><br /><?php echo $date; ?></td>
						</tr>
					</table>
					<?php } ?>
				</td>
				<td>
					<table style="width: 300px;">
						<tr>
							<td style="width: 50%;"><?php echo $s_name; ?></td>
							<td style="width: 50%;"><br /><hr /><br /><?php echo $date; ?></td>
						</tr>
					</table>
					<?php foreach($as_name as $as) { ?>
					<table style="width: 300px;">
						<tr>
							<td style="width: 50%;"><?php echo $as['name']; ?></td>
							<td style="width: 50%;"><br /><hr /><br /><?php echo $date; ?></td>
						</tr>
					</table>
					<?php } ?>
					<?php if($s3_name) { ?>
					<table style="width: 300px;">
						<tr>
							<td style="width: 50%;"><?php echo $s3_name; ?></td>
							<td style="width: 50%;"><br /><hr /><br /><?php echo $date; ?></td>
						</tr>
					</table>
					<?php } ?>
					<?php if($s4_name) { ?>
					<table style="width: 300px;">
						<tr>
							<td style="width: 50%;"><?php echo $s4_name; ?></td>
							<td style="width: 50%;"><br /><hr /><br /><?php echo $date; ?></td>
						</tr>
					</table>
					<?php } ?>
				</td>
			</tr>
		</table>
	
		<table cellpadding="5">
			<tr><th class="section_head" colspan="2">8. Fees and Charges</th></tr>
			<?php if($acceptance_fee_percent > 0 && $acceptance_fee > 0) { ?>
			<tr><td>Administrative Fees:</td><th><?php echo $acceptance_fee_percent; ?>% of Loan Amount[$<?php echo $acceptance_fee; ?>]</th></tr>
			<?php } if($late_fee > 0) { ?>
			<tr><td>Late Payment Fee:</td><th>$<?php echo $late_fee; ?> for each <?php echo ($borrower_incorporation_number)? 'installment': 'month';?></th></tr>
			<?php } if($contract_variation_fee > 0) { ?>
			<tr><td>Contract Variation Fee:</td><th>$<?php echo $contract_variation_fee; ?></th></tr>
			<?php } if($termination_fee > 0) { ?>
			<tr><td>Early Redemption Fee:</td><th>$<?php echo $termination_fee; ?></th></tr>
			<?php } if($cheque_dishonour_fee > 0) { ?>
			<tr><td>Returned Cheque:</td><th>$<?php echo $cheque_dishonour_fee; ?></th></tr>
			<?php } ?>

			<tr><td>Statement Request Fee:</td><th>$10.00</th></tr>
			<tr><td>Legal Fee:</td><th>In the event of legal proceedings being commenced against the Customer and/or Surety, the Customer and/or Surety shall pay the legal costs incurred for the recovery of the loan, as may be ordered by a court to be paid to the licensee.</th></tr>

			<?php if($late_interest > 0) { ?>	
			<tr><td>Late Payment Interest:</td><th>For the amount that's being paid "Late" @ the rate of <?php echo $late_interest; ?> for the "Late" period.</th></tr>
			<?php } ?>

			<tr><td>Day the loan becomes payable:</td><th><?php echo $first_payment_date; ?></th></tr>
		</table>
	
		<table cellpadding="5" class="simple">
			<tr><th class="section_head" colspan="2">9. Term Loan</th></tr>
			<tr><td>No. of Installment:</td><th><?php echo $repayment_count; ?></th></tr>
			<tr><td>Installment Amount:</td><th>$<?php echo $repayment_amount; ?></th></tr>
		</table>
		<hr />
		<?php if($acceptance_fee > 0) { ?>
		
		<pagebreak />
		
		<?php echo $letter_head; ?>
		<h1 class="subject">Official Receipt</h1>
		
		<table cellpadding="5">
			<tr>
				<td><span class="bold">No.:</span> <?php echo $receipt_number; ?></td>
				<td><span class="bold">Date:</span> <?php echo $date; ?></td>
			</tr>
			<tr>
				<td><span class="bold">Received From:</span> <?php echo $b_sign_name; ?></td>
				<td><span class="bold">Loan A/c Number:</span> <?php echo $account_number; ?></td>
			</tr>
			<tr>
				<td></td>
				<td><span class="bold">Transaction No.:</span> <?php echo $transaction_number; ?></td>
			</tr>
		</table>
		<table class="listing" cellpadding="5">
			<tr>
				<td colspan="2" class="bg_999">Repayment Details</td>
			</tr>
			<tr>
				<th>Administrative Fees:</th>
				<td>$<?php echo $acceptance_fee; ?></td>
			</tr>
			<tr>
				<th width="80%">Principal:</th>
				<td>$</td>
			</tr>
			<tr>
				<th>Interest:</th>
				<td>$</td>
			</tr>
			<tr>
				<th>Late Fee:</th>
				<td>$</td>
			</tr>
			<tr>
				<th>Late Interest:</th>
				<td>$</td>
			</tr>
			<tr>
				<th>Others:</th>
				<td>$</td>
			</tr>
			<tr>
				<th class="bg_ccc">Total:</th>
				<td class="bg_ccc">$<?php echo $acceptance_fee; ?></td>
			</tr>
		</table>
		<table class="blank">
			<tr>
				<td colspan="2">
				Issued By<br />
				<?php echo $lender_name; ?><br />
				<?php echo get_signature("l", "<br /><br /><br />_________________________________________"); ?>
				<br />
				<?php echo $date; ?>
				</td>
				<td colspan="2" class="align_right">
				</td>

			</tr>
			<tr>
				<td colspan="2">
				<br /><br /><br />
					<br />Customer's Signature<br />
					<?php echo $b_name; ?><br />
					<?php echo get_signature("b1", "<br /><br /><br />_________________________________________"); ?>
					<br />
					<?php echo $date; ?>
				</td>
				<td colspan="2" class="align_right">
				<?php if(count($ab_name)) { ?>
					<br />Customer's Signature<br />
					<?php echo $ab_name[0]['name']; ?><br />
					<?php echo get_signature("b2", "<br /><br /><br />_________________________________________"); ?>
					<br />
					<?php echo $date; ?>
				<?php } ?>
				</td>
			</tr>
		</table>

		<?php }  ?>