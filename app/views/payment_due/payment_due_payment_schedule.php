<?php 
	$principal_sum_count = 0;
	$interest_sum_count = 0;
	$principal_left = 0;
	$interest_left = 0;
?>
<div class="payment_schedule_listing payment_schedule_listing_<?php echo $disbursement_id; ?>">
	
	<h4>Payment Schedule 
		<div style="float:right;margin-right: 7px;">
			<?php if(get_option('cmr_calculator')) { ?>
										<a href="" class="add_repayment " data-disbursement_id="<?php echo $r['disbursement_id']; ?>" data-account_number="<?php echo $r['account_number_raw']; ?>" data-os_principal="<?php echo $r['os_principal']; ?>" <?php if($r['image']) echo "style='display: inline-block; width: 150px; margin-left: 75px;'"; ?>>+ Repayment</a>
										<?php } ?>
		</div>
	</h4>
	<table class="listing">
		<tr>
			<th style="width: 40px;">S.No.</th>
			<th>Date</th>
			<th style="width: 60px;">Costs</th>
			<th style="width: 60px;">Rates</th>
			<th style="width: 50px;">CV</th>
			<th style="width: 50px;">LF</th>
			<th style="width: 50px;">LI</th>
			<th style="width: 60px;">Amount</th>
			<th style="width: 60px;">Status</th>
		</tr>
		<?php 
		$sno = 1;
		//print "<pre>";print_r($past_payment_schedule);
		foreach($past_payment_schedule as $v) { 
			if($v['status'] == "Skipped" || $v['status'] == "Inactive")
			{
				$bg_class_principal = "orangebg";
				$bg_class_interest = "orangebg";
			}
			else
			{
				$total_principal += $v['principal'];
				$total_interest += $v['interest'];
				$total_contract_variation_fee += $v['contract_variation_fee'];
				$total_late_fee += $v['late_fee'];
				$total_late_interest += $v['late_interest'];
				$total_amount += $v['amount'];
				
				$principal_sum_count += $v['principal'];
				$interest_sum_count += $v['interest'];


				if(round($paid_principal, 2) >= round($principal_sum_count, 2))
					$bg_class_principal = "greenbg";
				else if($paid_principal < $principal_sum_count && round($paid_principal - ($principal_sum_count - $v['principal']), 4) > 0.00)
				{
					$bg_class_principal = "lightgreenbg";
					$principal_left = round($v['principal'] - ($paid_principal - ($principal_sum_count - $v['principal'])), 4);
				}
				else
					$bg_class_principal = "";
				

				if(round($paid_interest, 2) >= round($interest_sum_count, 2))
					$bg_class_interest = "greenbg";
				else if($paid_interest < $interest_sum_count && round($paid_interest - ($interest_sum_count - $v['interest']), 4) > 0.00)
				{
					$bg_class_interest = "lightgreenbg";
					$interest_left = round($v['interest'] - ($paid_interest - ($interest_sum_count - $v['interest'])), 4);
				}
				else
					$bg_class_interest = "";
			}
		?>
		<tr>
			<td><?php echo $sno; ?>.</td>
			<td><?php echo showdate($v['date'], get_option('date_display_format' , '%d-%m-%Y')); ?></td>
			<td class="<?php echo $bg_class_principal; ?>"><?php echo $v['principal']; ?> <span class="amountleft"><?php echo "Costs left: ".$principal_left; ?></span></td>
			<td class="<?php echo $bg_class_interest; ?>"><?php echo $v['interest']; ?> <span class="amountleft"><?php echo "Rates left: ".$interest_left; ?></span></td>
			<td><?php echo $v['contract_variation_fee']; ?></td>
			<td><?php echo $v['late_fee']; ?></td>
			<td><?php echo $v['late_interest']; ?></td>
			<td>$<?php echo $v['amount']; ?></td>
			<td><?php echo $v['status']; ?></td>
		</tr>
		<?php 
		$sno++;
		} ?>
		<tr>
			<td>&nbsp;</td>
			<td>Total</td>
			<td><?php echo $total_principal; ?></td>
			<td><?php echo $total_interest; ?></td>
			<td><?php echo $total_contract_variation_fee; ?></td>
			<td><?php echo $total_late_fee; ?></td>
			<td><?php echo $total_late_interest; ?></td>
			<td>$<?php echo $total_amount; ?></td>
			<td>&nbsp;</td>
		</tr>
	</table>
</div>
