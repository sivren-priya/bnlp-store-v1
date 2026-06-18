		<div class="loan_listing loan_listing_<?php echo $disbursement_id; ?>">
			<h4>Other Invoices</h4>
			<table class="listing">
				<tr>
					<th style="width: 40px;">S.No.</th>
					<th style="width: 75px;">Date</th>
					<th>Account</th>
					<th style="width: 60px;">Amount</th>
					<th style="width: 60px;">Due</th>
					<?php if(is_admin() || !get_option("hide_profits")) { ?>
					<th style="width: 60px;">Profit</th>
					<?php } ?>
					<th style="width: 60px;">Status</th>
				</tr>
				<?php 
				$sno = 1;
				foreach($loans as $v) { ?>
				<tr>
					<td><?php echo $sno; ?>.</td>
					<td><?php echo showdate($v['date'], get_option('date_display_format' , '%d-%m-%Y')); ?></td>
					<td><a href="<?php echo site_url("disbursement/detailed_view/{$v['id']}"); ?>"><?php echo $v['account_number']; ?></a></td>
					<td><?php echo $v['amount']; ?></td>
					<td><?php echo $v['os_principal']; ?></td>
					<?php if(is_admin() || !get_option("hide_profits")) { ?>
					<td><?php echo $v['profit']; ?></td>
					<?php } ?>
					<td><?php echo $v['status']; ?></td>
				</tr>
				<?php 
				$sno++;
				} ?>
			</table>
		</div>  
