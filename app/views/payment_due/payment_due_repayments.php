		<div class="repayment_listing repayment_listing_<?php echo $disbursement_id; ?>">
			<h4>Repayments <!--<span class="refresh_repayments" data-disbursement_id="<?php echo $disbursement_id; ?>">(refresh)</span>--></h4>
			<table class="listing">
				<tr>
					<th style="_width: 40px;">#</th>
					<th>Date</th>
					<th>R.No.</th>
					<th>Book</th>
					<th style="_width: 60px;">C</th>
					<th style="width: 150px;">R</th>
					<th style="_width: 60px;">LI</th>
					<th style="_width: 60px;">PF</th>
					<th style="_width: 60px;">Amount</th>
					<?php if(get_option('enable_rebate')){?>
					<th style="_width: 60px;">Rebate</th>
					<?php } ?>
					<th style="width: 60px;"></th>
				</tr>
				<?php 
				$sno = 1;
				foreach($past_repayments as $v) { 
				$total_principal += $v['principal'];
				$total_interest += $v['interest'];
				$total_late_interest += $v['late_interest'];
				$total_permit_fee += $v['permit_fee'];
				$total_amount += $v['amount'];
				$total_rebate += $v['discount'];
				?>
				<tr>
					<td><?php echo $sno; ?>.</td>
					<td><?php echo showdate($v['date'], get_option('date_display_format' , '%d-%m-%Y')); ?></td>
					<td><?php echo $v['receipt_number']; ?></td>
					<td><?php echo $v['book']; ?></td>
					<td><?php echo $v['principal']; ?></td>
					<td style="white-space: nowrap;">
						<?php echo $v['interest']; ?>
						<?php if($v['compound_interest'] > 0) { ?>
						<br/ >(CI: <?php echo $v['compound_interest']; ?>)
						<?php } ?>
					</td>
					<td><?php echo $v['late_interest']; ?></td>
					<td class="pr_pf">
						<?php echo $v['permit_fee']; ?>
						<?php if($v['pf_comments']) { ?>
						<span><?php echo $v['pf_comments']; ?></span>
						<?php } ?>
					</td>
					<td>$<?php echo $v['amount']; ?></td>
					<?php if(get_option('enable_rebate')){?>
					<td>$<?php echo $v['discount']; ?></td>
					
					<?php } ?>
				
					<td>
						<?php if($this->access->get_permission("repayment", "edit") && month_check_for_date($v['date'])) { ?>
						<a class="edit_repayment edit_repayment_<?php echo $v['id']; ?>" data-id="<?php echo $v['id']; ?>" data-disbursement_id="<?php echo $disbursement_id; ?>" data-account_number="<?php echo $account_number; ?>">Edit</a> 
						<?php } ?>
						<?php if($this->access->get_permission("repayment", "delete") && month_check_for_date($v['date'])) { ?>
						<a class="delete_repayment delete_repayment_<?php echo $v['id']; ?>" data-id="<?php echo $v['id']; ?>" data-disbursement_id="<?php echo $disbursement_id; ?>" >Delete</a>
						<?php } ?>
					</td>
				</tr>
				<?php if($v['remarks']) { ?><tr><td colspan="10" style="border-top-color: transparent; font-style: italic; font-weight: bold; color: #444;"><?php echo $v['remarks']; ?></td></tr><?php } ?>
				<?php 
				$sno++;
				} ?>
				<tr>
					<td>&nbsp;</td>
					<td>Total</td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
					<td><?php echo $total_principal; ?></td>
					<td><?php echo $total_interest; ?></td>
					<td><?php echo $total_late_interest; ?></td>
					<td><?php echo $total_permit_fee; ?></td>
					<td>$<?php echo $total_amount; ?></td>
					<?php if(get_option('enable_rebate')){?>
					<td>$<?php echo $total_rebate; ?></td>
					
					<?php } ?>
					<td>&nbsp;</td>
				</tr>
			</table>
		</div>  
