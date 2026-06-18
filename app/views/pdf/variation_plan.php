<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			* {font-size: 10pt; margin: 0; padding: 0;}

			.header {text-align: center;}
			#footer {font-size: 8pt;text-align: center;}
			h1 {text-align: center; font-size: 16pt;}
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 4px; padding-bottom: 4px; font-size: 13pt; text-align: center;}
		</style>
	</head>
	<body>
		<?php echo $letter_head; ?>
		<h1 class="subject">Variation Plan</h1>
		<table class="blank">
			<tr>
				<td><span class="bold">Loan A/c Number:</span><?php echo $account_number; ?></td>
				<td><span class="bold">Loan Date:</span><?php echo $loan_date; ?></td>
			</tr>
			<tr>
				<td><span class="bold">Customer Name:</span><?php echo $borrower; ?></td>
				<td><span class="bold">Customer Address:</span><?php echo $address; ?></td>
			</tr>
			<tr>
				<td><span class="bold">Hand Phone:</span><?php echo $hand_phone; ?></td>
				<td><span class="bold">Home Phone:</span><?php echo $home_phone; ?></td>
			</tr>
			<tr>
				<td><span class="bold">Late Fee (per occasion): </span><?php echo $late_fee; ?></td>
		   </tr>
				<td></td>
			</tr>
		</table>
		<p>With regards to Loan Account No: <?php echo $account_number; ?>, it is hereby agreed between the borrower and <?php echo get_option('lender_name'); ?> that the repayment schedule of the loan shall be replaced with the new schedule as below.</p>
		<br />
		<p>All other terms and conditions of the loan agreement shall remain the same.</p>
		<table class="listing payment_schedule">
			<tr>
				<th class="bg_999" width="15%">Payment No.</th>
				<th class="bg_999" width="15%">Date of Payment</th>
				<th class="bg_999" width="10%">Amount</th>
				<th class="bg_999" width="10%">Principal</th>
				<th class="bg_999" width="10%">Interest</th>
				<th class="bg_999" width="10%">Contract Variation Fee</th>
				<th class="bg_999" width="10%">Late Fee</th>
				<th class="bg_999" width="10%">Late Interest</th>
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
					$total_contract_variation_fee += $r['contract_variation_fee'];
					$total_late_interest += $r['late_interest'];
					$total_late_fee += $r['late_fee'];
				}
			?>
				<tr>
					<td class="align_center"><?php echo $n; ?></td>
					<td class="align_center"><?php echo $r['date']; ?></td>
					<td>$<?php echo $r['amount']; ?></td>
					<td>$<?php echo $r['principal']; ?></td>
					<td>$<?php echo $r['interest']; ?></td>
					<td>$<?php echo $r['contract_variation_fee']; ?></td>
					<td>$<?php echo $r['late_fee']; ?></td>
					<td>$<?php echo $r['late_interest']; ?></td>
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
				<td class="bg_ccc">$<?php echo $total_contract_variation_fee; ?></td>
				<td class="bg_ccc">$<?php echo $total_late_fee; ?></td>
				<td class="bg_ccc">$<?php echo $total_late_interest; ?></td>
				<td class="bg_ccc">&nbsp;</td>
			</tr>
		</table>
		<?php if($consolidated && $date) { ?><p>Consolidation Date: <?php echo $date; ?></p><?php } ?>
		<p><strong>WE AGREE TO THE PAYMENT SCHEDULE</strong></p>
		<table class="blank">
			<tr>
				<td colspan="2">
				Issued By
				<br /><br /><br />
				_________________________________________
				<br />
				<?php echo $lender_name; ?><br />
				<?php echo $date; ?>
				</td>
				<td colspan="2" class="align_right">
				Customer's Signature
				<br /><br /><br />
				_________________________________________
				<br />
				<?php echo $borrower; ?>/<?php echo $uid; ?><br />
				<?php echo $date; ?>
				</td>
			</tr>
			<?php if($surety) { ?>
			<tr>
				<td colspan="2">
				
				</td>
				<td colspan="2" class="align_right">
				Surety's Signature
				<br /><br /><br />
				_________________________________________
				<br />
				<?php echo $surety; ?>/<?php echo $surety_uid; ?><br />
				<?php echo $date; ?>
				</td>
			</tr>
			<?php } ?>
			<?php foreach($co_sureties as $key=>$value){?>
			<tr>
				<td colspan="2">
				
				</td>
				<td colspan="2" class="align_right">
				<br /><br />
				_________________________________________
				<br />
				<?php echo $value['name']; ?>/<?php echo $value['uid']; ?><br />
				<?php echo $date; ?>
				</td>
			</tr>
			
			<?php } ?>
		</table>
	</body>
</html>
