		<div class="bdr_listing bdr_listing_<?php echo $disbursement_id; ?>">
			<h4>BDR</h4>
			<table class="listing">
				<tr>
					<th style="_width: 40px;">#</th>
					<th>Date</th>
					<th>R.No.</th>
					<th>Book</th>
					<th style="_width: 60px;">P</th>
					<th style="width: 150px;">I</th>
					<th style="_width: 60px;">LI</th>
					<th style="_width: 60px;">PF</th>
					<th style="_width: 60px;">Amount</th>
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
					<td>
						&nbsp;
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
					<td>&nbsp;</td>
				</tr>
			</table>
		</div>  
