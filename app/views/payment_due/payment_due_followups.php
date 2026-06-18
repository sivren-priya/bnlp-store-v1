		<div class="followup_listing followup_listing_<?php echo $disbursement_id; ?>">
			<!--<h4>Last 10 Followups <a href='<?php echo site_url("follow_up/search?term=$account_number&fields%5B%5D=account_number&cmode=&_search_type=quick&limit=1000&start=0"); ?>' target="_blank" style="float: right;" data-disbursement_id="<?php echo $disbursement_id; ?>">View All (<?php echo $total_followups; ?>)</a></h4>-->
			<h4>Last 10 Followups 
				<?php if(get_option('cmr_calculator')) { ?>
				<?php if($this->access->get_permission("payment_due", "create_followup")) { ?>
										<div style="float:right;margin-right: 7px;">
										<a href="" class="add_followup" data-disbursement_id="<?php echo $r['disbursement_id']; ?>" data-account_number="<?php echo $r['account_number_raw']; ?>" <?php if($r['image']) echo "style='display: inline-block; width: 150px;'"; ?>>+ Followup</a>
										</div>
										<?php } ?>
				<?php } ?>						
				<a href='<?php echo site_url("follow_up/search?term=$account_number&fields%5B%5D=account_number&cmode=&_search_type=quick&limit=1000&start=0"); ?>' target="_blank" style="float: right; margin-right: 10px;" data-disbursement_id="<?php echo $disbursement_id; ?>">View All (<?php echo $total_followups; ?>)</a>
				
			</h4>
			<table class="listing">
				<tr>
					<!-- <th style="width: 40px;">S.No.</th> -->
					<th style="width: 75px;">Date</th>
					<th style="width: 75px;">Next Call Date</th>
					<th>Remarks</th>
					<th style="width: 75px;"></th>
				</tr>
				<?php
				$sno = 1;
				foreach($past_followups as $v) { ?>
				<tr>
					<!-- <td><?php echo $sno; ?>.</td> -->
					<td><?php echo showdate($v['date'], get_option('date_display_format' , '%d-%m-%Y')); ?></td>
					<td><?php echo showdate($v['next_call_date'], get_option('date_display_format' , '%d-%m-%Y')); ?></td>
					<td><?php echo $v['remarks']; ?> <span style="opacity: 0.5;"><?php if($v['creator']) echo "[".$v['creator']."]"; ?></span></td>
					<td>
						<?php if($this->access->get_permission("follow_up", "edit")) { ?>
						<a class="edit_followup edit_followup_<?php echo $v['id']; ?>" data-id="<?php echo $v['id']; ?>" data-disbursement_id="<?php echo $disbursement_id; ?>" data-account_number="<?php echo $account_number; ?>">Edit</a> 
						<?php } ?>
						<?php if($this->access->get_permission("follow_up", "delete")) { ?>
						<a class="delete_followup delete_followup_<?php echo $v['id']; ?>" data-id="<?php echo $v['id']; ?>" data-disbursement_id="<?php echo $disbursement_id; ?>">Delete</a>
						<?php } ?> 
					</td>
				</tr>
				<?php 
				$sno++;
				} ?>
			</table>
		</div>  
