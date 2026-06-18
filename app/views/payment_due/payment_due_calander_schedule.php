<?php 
	$principal_sum_count = 0;
	$interest_sum_count = 0;
	$principal_left = 0;
	$interest_left = 0;
?>
<div class="payment_schedule_listing payment_schedule_listing_<?php echo $disbursement_id; ?>">
	<h4>Payment Schedule <!--<span class="refresh_payment_schedule" data-disbursement_id="<?php echo $disbursement_id; ?>">(refresh)</span>--></h4>
	<table class="listing">
		<tr>
			<th>S.No.</th>
			<th style="width: 17%">Date</th>
			<th style="width: 16%">Costs</th>
			<th style="width: 16%">Rates</th>
			<th style="width: 16%">CV</th>
			<th style="width: 16%">LF</th>
			<th style="width: 16%">Amount($)</th>
			<!--<th style="width: 60px;">Status</th>-->
		</tr>
		<?php 
		$sno = 1;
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
			<td>
				<!--<input type="text" name="payment_schedule1_date[]" class="datepicker" data-format="dd-mm-yy"  value="<?php echo showdate($v['date'], get_option('date_display_format' , '%d-%m-%Y')); ?>">-->
				<?php echo showdate($v['date'], get_option('date_display_format' , '%d-%m-%Y')); ?>
			</td>
			<td class="<?php echo $bg_class_principal; ?>">
				<input type="text" name="calculator_principal[]"  class="mm_p" value="<?php echo $v['principal']; ?>">
				 <span class="amountleft"><?php echo "Costs left: ".$principal_left; ?></span></td>
			<td class="<?php echo $bg_class_interest; ?>">
				<input type="text" name="calculator_interest[]"  class="mm_p" value="<?php echo $v['interest']; ?>">
				 <span class="amountleft"><?php echo "Rates left: ".$interest_left; ?></span></td>
			<td>
				<input type="text" name="calculator_contract_variation_fee[]"  class="hasDatepicker" value="<?php echo $v['contract_variation_fee']; ?>">
				<?php //echo $v['contract_variation_fee']; ?></td>
			<td><?php //echo $v['late_fee']; ?>
				<input type="text" name="calculator_late_fee[]"  class="" value="<?php echo $v['late_fee']; ?>">
			</td>
			<td><?php //echo $v['amount']; ?>
				<input type="text" name="calculator_amount[]"  class="emivalue" value="<?php echo $v['amount']; ?>">
			</td>
			<!--<td><?php echo $v['status']; ?></td>-->
		</tr>
		<?php 
		$sno++;
		} ?>
		<tr>
			<td>&nbsp;</td>
			<td>Total</td>
			<td><div id="calc_tot_principal"><?php echo $total_principal; ?></div></td>
			<td><div id="calc_tot_interest"><?php echo $total_interest; ?></div></td>
			<td><div id="calc_tot_cvf"><?php echo $total_contract_variation_fee; ?></div></td>
			<td><div id="calc_tot_late_fee"><?php echo $total_late_fee; ?></div></td>
			<td><div id="calc_tot_amount"><?php echo $total_amount; ?></div></td>
			
		</tr>
	</table>
</div>
