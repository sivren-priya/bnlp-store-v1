<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			* {font-size: 10pt; margin: 0; padding: 0;}

			.header {text-align: center;}
			#footer {font-size: 8pt;text-align: center;}
			h1 {text-align: center; font-size: 10pt;}
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 4px; padding-bottom: 4px; font-size: 13pt; text-align: center;}
		</style>
	</head>
	<body>
		<?php echo $contract_letter_head; ?>
		<h1 class="subject">TERMS OF LOAN</h1>
		<table class="blank">
			<?php echo $account_number; ?>
			<tr>
				<td><span class="bold">Date of Loan (dd-mm-yyyy) :</span> <?php echo $loan_date; ?></td>
				<td><span class="bold">Type of Loan :</span> <?php echo $eal['type']; ?></td>
			</tr>
			<tr>
				<td><span class="bold">Purpose of Loan :</span> <?php echo $eal['purpose']; ?></td>
				<td><span class="bold">Payment Frequency :</span> <?php echo $eal['payment_frequency']; ?></td>
			</tr>
			<tr>
				<td><span class="bold">Loan Amount :</span> $<?php echo $eal['amount']; ?></td>
				<td><span class="bold">Admin Fee (<?php echo $eal['acceptance_fee_percent']; ?>%) :</span> $<?php echo $eal['acceptance_fee']; ?></td>
			</tr>
			<tr>
				<td><span class="bold">Disbursed Amount :</span> $<?php echo number_format($eal['amount'] - $eal['acceptance_fee'], 2, '.', ''); ?></td>
				<td><span class="bold">Nominal Interest Rate <?php //echo $eal['nominal_interest_rate_calc']; ?> :</span> <?php echo $eal['nominal_interest_rate']; ?></td>
			</tr>
			<tr>
				<td><span class="bold">Number of Instalments :</span> <?php echo $eal['installment_count']; ?></td>
				<td><span class="bold">Nominal Rate of Late Interest <?php //echo $eal['nominal_late_interest_rate_calc']; ?> :</span> <?php echo $eal['nominal_late_interest_rate']; ?></td>
			</tr>
			<tr>
				<td><span class="bold">Late Payment Fee <?php if($eal['borrower_type_id'] != "2") { ?>(Per Month)<?php } ?> :</span> $<?php echo $eal['late_fee']; ?></td>
				<td><span class="bold">Instalment Amount :</span> $<?php echo $eal['first_installment_amount']; ?></td>
			</tr>
			<tr>				
				<td><span class="bold">Statement Request Fee :</span> $10.00</td>
			</tr>
				
			<?php
			$col = 0;
			
			/* Optional display of fees or info. Only display them if they have values. */
			$optional_fees = array();
			if($eal['payment_type_id1'] === "0") $optional_fees[] = array( 'label' => 'Payment Type :', 'value' =>  $eal['payment_type']. " [". $eal['book_amount'] . "]  " );
			if($eal['payment_type_id1'] !== "0") $optional_fees[] = array( 'label' => 'Payment Type: ', 'value' =>  $eal['payment_type']. " [". $eal['book_amount'] . "]  /  " . $eal['payment_type1']. " [". $eal['book_amount1'] . "] " );
			if($eal['security_details']) $optional_fees[] = array( 'label' => 'Details of Security (if any) :', 'value' => $eal['security_details'] );
			if(floatval($eal['contract_variation_fee'])) $optional_fees[] = array( 'label' => 'Contract Variation Fee :', 'value' => '$' . $eal['contract_variation_fee'] );
			if(floatval($eal['cheque_dishonour_fee'])) $optional_fees[] = array( 'label' => 'Cheque/Giro Fee :', 'value' => '$' . $eal['cheque_dishonour_fee'] );
			if(floatval($eal['termination_fee'])) $optional_fees[] = array( 'label' => 'Termination Fee :', 'value' => '$' . $eal['termination_fee'] );
			
			if(count($optional_fees)) { ?>
				<?php for($i = 0; $i < count($optional_fees); $i++) { ?>
				
					<?php if($col==0) { ?>
			<tr>
					<?php } ?>
					
				<td><?php if($optional_fees[$i]) { ?><span class="bold"><?php echo $optional_fees[$i]['label']; ?></span> <?php echo $optional_fees[$i]['value']; } ?></td>
				
					<?php $col++; if($col==2) { ?>
			</tr>
					<?php $col = 0; ?>
					<?php } ?>
					
				<?php } ?>
			<?php } ?>
			
			<?php if($col!=0) { echo '<td></td></tr>'; $col = 0; } ?>
			
		</table>
		(1) Interest will be calculated on a Reducing Balance basis.<br />
		(2) The interest on the principal will be credited on the due date, which will be the Customer’s salary date, or on a date to be mutually agreed upon between the Licensee and the Customer.<br />
		(3) In the event of legal proceedings being commenced against the Customer and/or Surety, the Customer and/or Surety shall pay the legal costs incurred for the recovery of the loan on an indemnity basis as may be ordered by a court to be paid to the Licensee.<br /><br />
		
		<h1 class="subject">PAYMENT SCHEDULE</h1>
		<table class="listing payment_schedule">
			<tr>
				<th class="bg_999" width="15%">Payment No.</th>
				<th class="bg_999" width="15%">Date of Payment</th>
				<th class="bg_999" width="10%">Amount</th>
				<th class="bg_999" width="10%">Principal</th>
				<th class="bg_999" width="10%">Interest</th>
				<?php if($date_type == "current" && $consolidated) { ?>
				<th class="bg_999" width="10%">Late Fee</th>
				<th class="bg_999" width="10%">Contract Variation Fee</th>
				<?php } ?>
				<th class="bg_999" width="10%">Status</th>
			</tr>
			<?php
			foreach($result as $k=>$r)
			{
				$n = $k+1;
				if($r['skip'] == 0)
				{
					$total_amount += $r['amount'];
					$total_principal += $r['principal'];
					$total_interest += $r['interest'];
					$total_late_fee += $r['late_fee'];
					$total_contract_variation_fee += $r['contract_variation_fee'];
				}
			?>
				<tr>
					<td class="align_center"><?php echo $n; ?></td>
					<td class="align_center"><?php echo $r['date']; ?></td>
					<td>$<?php echo $r['amount']; ?></td>
					<td>$<?php echo $r['principal']; ?></td>
					<td>$<?php echo $r['interest']; ?></td>
					<?php if($date_type == "current" && $consolidated) { ?>
					<td>$<?php echo $r['late_fee']; ?></td>
					<td>$<?php echo $r['contract_variation_fee']; ?></td>
					<?php } ?>
					<td><?php echo $r['status']; ?></td>
				</tr>
			<?php 
			}
			?>
			<tr>
				<td colspan="2" class="bg_ccc">Total</td>
				<td class="bg_ccc">$<?php echo $total_amount; ?></td>
				<td class="bg_ccc">$<?php echo $total_principal; ?></td>
				<td class="bg_ccc">$<?php echo $total_interest; ?></td>
				<?php if($date_type == "current" && $consolidated) { ?>
				<td class="bg_ccc">$<?php echo $total_late_fee; ?></td>
				<td class="bg_ccc">$<?php echo $total_contract_variation_fee; ?></td>
				<?php } ?>
				<td class="bg_ccc">&nbsp;</td>
			</tr>
		</table>
		
		<?php if($consolidated && $date) { ?><p>Consolidation Date: <?php echo $date; ?></p><?php } ?>
		
		<p><strong>WE AGREE TO THE PAYMENT SCHEDULE</strong></p>
		<table class="blank">
			<tr>
				<td colspan="2">
				Issued By
				<br />
				<?php echo get_signature("l", "<br /><br />_________________________________________"); ?>
				<br />
				<?php echo $lender_name; ?><br />
				<?php echo $date; ?>
				</td>
				<td colspan="2" class="align_right">
				</td>
			</tr>
		</table>
		<!--<table class="blank">
			<tr>
				<td colspan="2">
				<br /><br /><br /><br />Customer's Signature<br />
				<?php echo get_signature("b1", "<br /><br />_________________________________________"); ?>
				<br />
				<?php echo $borrower; ?>/<?php echo $uid; ?><br />
				<?php echo $date; ?>
				</td>
				<td colspan="2" class="align_right">
				<?php if(count($borrower2)) { ?>
					<br />Customer's Signature<br />
					<?php echo get_signature("b2", "<br /><br />_________________________________________"); ?>
					<br />
					<?php echo $borrower2; ?>/<?php echo $borrower2_uid; ?><br />
					<?php echo $date; ?>
				<?php } ?>
				</td>
			</tr>
		</table>-->
		
		<table class="blank signature">
			<tr>
				<th class="underline">Customer(s)</th>
				<th class="underline"><?php if($eal['has_sureties']) { ?>Surety(ies)<?php } ?></th>
			</tr>
			<tr>
				<td>
					<table style="width: 300px;margin:0;padding:0;">
						<tr>
							<td style="width: 50%;"><?php //echo $b_sign_name; ?><?php echo $eal['borrower']; ?><br /><?php echo $eal['b_uid']; ?></td>
							<td style="width: 50%;"><br /><hr /><?php echo $eal['loan_date']; ?></td>
						</tr>
					</table>

					<?php if($eal['b2_name']) { ?>
					<table style="width: 300px;margin:0;padding:0;">
						<tr>
							<td style="width: 50%;"><?php echo $eal['b2_name']; ?><br /><?php echo $eal['b2_uid']; ?></td>
							<td style="width: 50%;"><br /><hr /><?php echo $eal['loan_date']; ?></td>
						</tr>
					</table>
					<?php } ?>
					
					<?php foreach($ab_name as $ab) { ?>
					<table style="width: 300px;margin:0;padding:0;">
						<tr>
							<td style="width: 50%;"><?php echo $ab['name']; ?></td>
							<td style="width: 50%;"><br /><hr /><?php echo $eal['loan_date']; ?></td>
						</tr>
					</table>
					<?php } ?>
				</td>
				<td>
					<?php if($eal['has_sureties']) { ?>
					<table style="width: 300px;margin:0;padding:0;">
						<tr>
							<td style="width: 50%;"><?php //echo $s_name; ?><?php echo $eal['surety']; ?><br /><?php echo $eal['s_uid']; ?></td>
							<td style="width: 50%;"><br /><hr /><?php echo $eal['loan_date']; ?></td>
						</tr>
					</table>
					
					<?php if($eal['surety2']) { ?>
					<table style="width: 300px;margin:0;padding:0;">
						<tr>
							<td style="width: 50%;"><?php echo $eal['surety2']; ?><br /><?php echo $eal['s2_uid']; ?></td>
							<td style="width: 50%;"><br /><hr /><?php echo $eal['loan_date']; ?></td>
						</tr>
					</table>
					<?php } ?>
					
					<?php foreach($as_name as $as) { ?>
					<table style="width: 300px;margin:0;padding:0;">
						<tr>
							<td style="width: 50%;"><?php echo $as['name']; ?></td>
							<td style="width: 50%;"><br /><hr /><?php echo $eal['loan_date']; ?></td>
						</tr>
					</table>
					<?php } ?>
					<?php if($eal['s3_name']) { ?>
					<table style="width: 300px;margin:0;padding:0;">
						<tr>
							<td style="width: 50%;"><?php echo $eal['s3_name']; ?><br /><?php echo $eal['s3_uid']; ?></td>
							<td style="width: 50%;"><br /><hr /><?php echo $eal['loan_date']; ?></td>
						</tr>
					</table>
					<?php } ?>
					<?php if($eal['s4_name']) { ?>
					<table style="width: 300px;margin:0;padding:0;">
						<tr>
							<td style="width: 50%;"><?php echo $eal['s4_name']; ?><br /><?php echo $eal['s4_uid']; ?></td>
							<td style="width: 50%;"><br /><hr /><?php echo $eal['loan_date']; ?></td>
						</tr>
					</table>
					<?php } ?>
					<?php } ?>
				</td>
			</tr>
		</table>
	</body>
</html>
