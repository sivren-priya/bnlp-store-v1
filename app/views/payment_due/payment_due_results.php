<?php 
					if($opening_date && $closing_date && diff_date($opening_date, $closing_date) > 0)
						$this->load->view("payment_due/payment_due_calendar", array('dues' => $dues, 'opening_date' => $opening_date, 'closing_date' => $closing_date));
					
					$giro_dues = 0;
					$now = date('Y-m-d');
					
					$fdate = new DateTime($closing_date);
					$close_date = $fdate->format('d-m-Y');

					$new_date = new DateTime($now);
					$now_date = $new_date->format('d-m-Y');
					$row_ct = 0;
					//echo "<pre>"; print_r($dues); echo "</pre>"; die();
					foreach($dues as $label=>$data) { 
						
					?>
					<div class="result_block <?php echo strtolower($label);?>">
						<h2 class="result_head">
							<?php echo $label; ?>
							<?php if($totals[$label]['active_loan_count']) { ?> 
							<strong style="background: #0a0; color: white; font-size: 15px;">(<?php echo $totals[$label]['active_loan_count'] ?> active loans)</strong>
							<?php } ?>
						</h2>
						<table class="listing">
							<tr>
								<th style="width: 70px;">Owner</th>
								<th style="min-width: 70px;">Due Date</th>
								<th>Account No</th>
								<th style="min-width: 300px;">Customer</th>
								<?php if(get_option('cmr_hide_loans_if_followup_in_future')){ ?>
								<!--code comment for cmr hide loan-->
								<th style="width: 70px;">Action</th>
								<!--code comment for cmr hide loan-->
								<?php } ?>
								<th style="width: 70px;">Due Amount</th>
								<th style="width: 20px;">&nbsp;</th>
							</tr>
							<?php 
							$bulk_email_array = array();
							$bulk_email_list = "";
							$borrowers_for_sms_giro = $borrowers_for_sms_non_giro = array();
							$total_amnt = 0;
							//echo '<pre>'; print_r($data); echo '</pre>'; die();
							foreach($data as $k=>$r) 
							{ 
								$followup_date =  $r['followup_date'];
								$due_date =  $r['due_date'];
								//die('hide this account='.$r['cmr_hide_rows']);

								
							//check if followup date is not greater than due date
							/*if((get_option('cmr_hide_loans_if_followup_in_future') && 
								($followup_date < $due_date || 
								$opening_date > $now && $closing_date > $now || 
								$opening_date == $now && $closing_date > $now && 
								$followup_date <= $close_date || 
								$due_date == $now_date && $followup_date == $now_date ||
								$followup_date == $now_date))  ) {*/
							  //if(get_option('cmr_hide_loans_if_followup_in_future') && ($r['cmr_hide_rows']=='n')){
							/*
								1. if loan is loaded by entering text in search txtbox
								2. if loan is default loaded or clicking "collect money" link
								3. if loan is loaded when go button is clicked
								
							*/	
							//GLOBAL CODE, THAT WILL BE ACCESSED IN HIDING OR SHOWING LOAN	
								$hide_res = 0;
								$cdate = date('Y-m-d');
								$rann = $r['account_number_raw'];
								$hide_res = $this->db->get_first("SELECT count(account_number) from cmr_hide_rows where cdate='$cdate' and account_number = '$rann'");
							//GLOBAL CODE ENDS HERE	
								$ccase1 = !isset($global_search_ajax) && get_option('cmr_hide_loans_if_followup_in_future');
								$ccase2 = !isset($r['cmr_hide_rows']) && get_option('cmr_hide_loans_if_followup_in_future');
								$ccase3 = 0;
								if(get_option('cmr_hide_loans_if_followup_in_future') && ($r['cmr_hide_rows']=='n')){
									$ccase3=1;
								}
								if($ccase2==true){
									//new code for hiding rows
									if($hide_res>0){
										$ccase2 = false;
									}
									//new code ends here for hiding rows
								}	
							  if($ccase1 && ($ccase2 || $ccase3))
							  {		
								$row_ct++;
								$total_amnt += $r['due_amount_raw'];

								if($r['borrower_uid'] == $previous_borrower_uid)
									$border_class = "nobottomborder";
								else
									$border_class = "";

								$trimmed_email = trim($r['borrower_email']);
								if($trimmed_email != "") $bulk_email_array[] = $trimmed_email;
								$bulk_email_list = implode(", ", $bulk_email_array);
								
								/* (2016-06-24)Ryan: prepare borrowers data for send bulk sms */
								// $r['sms_phone']; $r['hand_phone'];
								if(!$r['blacklisted'] && $r['hand_phone']) 
								{
									if($r['giro_account_number']) $borrowers_for_sms_giro[ $r['borrower_id'] ] = array('sms_number' => $r['hand_phone'], 'sms_borrower_name' => $r['borrower'], 'disbursement_id' => $r['disbursement_id']);
									if(!$r['giro_account_number']) $borrowers_for_sms_non_giro[ $r['borrower_id'] ] = array('sms_number' => $r['hand_phone'], 'sms_borrower_name' => $r['borrower'], 'disbursement_id' => $r['disbursement_id'], 'due_amount_raw' => $r['due_amount_raw'], 'due_date' => $r['due_date'], 'account_number' => $r['account_number_raw']);
								}
								/* send bulk sms */
								
								$highlight_due_date = true; 
								if(get_option('only_highlight_due_date_if_giro_has_active_date')) 
								{
									$date = $opening_date? $opening_date: '';
									if(!$date) 
									{
										$_opening_date = iso_date($_GET['_opening_date'] , get_option('date_input_format' , '%d-%m-%Y'));
										$date = $_opening_date? $_opening_date: date('Y-m-d');
									}
									$highlight_due_date = ($date >= $r['giro_approval_date'])? true: false;
								}
								
							?>
							<tr class="<?php echo $border_class; ?> agent_<?php echo $r['agent_id']; ?> dues disbursement_<?php echo $r['disbursement_id']; ?> status-<?php echo str_replace(" ", "", $r['loan_status']); ?>" 
								data-account_number="<?php echo $r['account_number_raw']; ?>" 
								data-disbursement_id="<?php echo $r['disbursement_id']; ?>" 
								data-os_principal="<?php echo $r['os_principal']; ?>" 
								data-account_number="<?php echo $r['account_number_raw']; ?>" 
								data-work_phone="<?php echo $r['work_phone']; ?>" 
								data-hand_phone="<?php echo $r['hand_phone']; ?>" 
								data-home_phone="<?php echo $r['home_phone']; ?>" 
								data-sms_phone="<?php echo $r['sms_phone']; ?>" 
								data-borrower="<?php echo $r['borrower']; ?>" 
								data-borrower_uid="<?php echo $r['borrower_uid']; ?>" 
								data-surety_uid="<?php echo $r['surety_uid']; ?>" 
								<?php if($r['call_date'] == date("Y-m-d") && get_option('enable_pink_followup_feature_in_cmr')) { ?>style="background-color: rgb(211,211,211); "<?php } ?>>
								<td><?php echo $r['agent']; ?></td>
								<td><?php echo $r['due_date']; ?></td>
								<!-- <td class="account_number"><a href="<?php echo site_url("disbursement/detailed_view/{$r['disbursement_id']}"); ?>"><?php echo $r['account_number_raw']; ?></a></td> -->
								<td class="account_number"><?php echo $r['account_number']; ?></td>
								<td>
									<?php if($r['surety_uid']) { ?>
										<span class='surety_symbol show_remarks' data-title="Surety: <?php echo $r['surety'].'('.$r['surety_uid'].')'; ?>"></span>
									<?php } ?>
									<strong><a href="<?php echo site_url("borrower/detailed_view/{$r['borrower_id']}"); ?>"><?php echo $r['borrower']." ".$r['loss_text']." ".$r['blacklisted_text']." ".$r['vip_text']."</a></strong><br />".$r['contact_number']."<br /><span class='followup_remarks'>".$r['followup_remarks']."</span>"; ?> <?php if($r['followup_remarks_creator']) echo "[".$r['followup_remarks_creator']."]"; ?>
								</td>
								<!--code comment for cmr hide loan-->
								<td>
									<?php $cmr_r = str_replace("/","~",$r['account_number_raw']); ?>
									
									<input type="checkbox" value="<?php echo $cmr_r; ?>" name="cmr_r[]">
								</td>
								<!--code comment for cmr hide loan-->
								<td>
									<?php echo $r['due_amount_raw']; ?>
									<?php echo $r['ps_other_fees'] > 0.00 ? "<br />[{$r['ps_other_fees']}]":""; ?>
								</td>
								<td>
									<span class="show_more" data-disbursement_id="<?php echo $r['disbursement_id']; ?>">&#10145;</span>
									<?php //$this->load->view("payment_due/payment_due_results_more", array('r' => $r)); 
									?>

								</td>
							</tr>
								<?php 
									$previous_borrower_uid = $r['borrower_uid'];
								} //end if - hide loan check 

								if(get_option('cmr_hide_loans_if_followup_in_future') == 0 || isset($global_search_ajax)) 
								{
									$row_ct++;
									$total_amnt += $r['due_amount_raw'];
								?>
								<?php
									if($r['borrower_uid'] == $previous_borrower_uid)
										$border_class = "nobottomborder";
									else
										$border_class = "";

									$trimmed_email = trim($r['borrower_email']);
									if($trimmed_email != "") $bulk_email_array[] = $trimmed_email;
									$bulk_email_list = implode(", ", $bulk_email_array);
									
									$highlight_due_date = true;
								
							?>
							<tr class="<?php echo $border_class; ?> agent_<?php echo $r['agent_id']; ?> dues disbursement_<?php echo $r['disbursement_id']; ?> status-<?php echo str_replace(" ", "", $r['loan_status']); ?>" 
								data-account_number="<?php echo $r['account_number_raw']; ?>" 
								data-disbursement_id="<?php echo $r['disbursement_id']; ?>" 
								data-os_principal="<?php echo $r['os_principal']; ?>" 
								data-account_number="<?php echo $r['account_number_raw']; ?>" 
								data-work_phone="<?php echo $r['work_phone']; ?>" 
								data-hand_phone="<?php echo $r['hand_phone']; ?>" 
								data-home_phone="<?php echo $r['home_phone']; ?>" 
								data-sms_phone="<?php echo $r['sms_phone']; ?>" 
								data-borrower="<?php echo $r['borrower']; ?>" 
								data-borrower_uid="<?php echo $r['borrower_uid']; ?>" 
								data-surety_uid="<?php echo $r['surety_uid']; ?>" 
								<?php if($r['call_date'] == date("Y-m-d") && get_option('enable_pink_followup_feature_in_cmr')) { ?>style="background-color: rgb(211,211,211); "<?php } ?>>
								<td><?php echo $r['agent']; ?></td>
								<td><?php echo $r['due_date']; ?></td>
								<!-- <td class="account_number"><a href="<?php echo site_url("disbursement/detailed_view/{$r['disbursement_id']}"); ?>"><?php echo $r['account_number_raw']; ?></a></td> -->
								<td class="account_number"><?php echo $r['account_number']; ?></td>
								<td>
									<?php if($r['surety_uid']) { ?>
										<span class='surety_symbol show_remarks' data-title="Surety: <?php echo $r['surety'].'('.$r['surety_uid'].')'; ?>"></span>
									<?php } ?>
									<strong><a href="<?php echo site_url("borrower/detailed_view/{$r['borrower_id']}"); ?>"><?php echo $r['borrower']." ".$r['loss_text']." ".$r['blacklisted_text']." ".$r['vip_text']."</a></strong><br />".$r['contact_number']."<br /><span class='followup_remarks'>".$r['followup_remarks']."</span>"; ?> <?php if($r['followup_remarks_creator']) echo "[".$r['followup_remarks_creator']."]"; ?>
								</td>
								<?php if(get_option('cmr_hide_loans_if_followup_in_future')){ ?>
								<!--code comment for cmr hide loan-->
								<td>
									<?php $cmr_r = str_replace("/","~",$r['account_number_raw']); 
										  if($hide_res>0){
										  	?>
										  	<input checked type="checkbox" value="<?php echo $cmr_r; ?>" name="cmr_rs[]">
										  	<?php
										  }else{
										  	?>
										  	<input type="checkbox" value="<?php echo $cmr_r; ?>" name="cmr_rs[]">
										  	<?php
										  }
									?>
									
									
								</td>
								<!--code comment for cmr hide loan-->
								<?php } ?>
								<td>
									<?php echo $r['due_amount_raw']; ?>
									<?php echo $r['ps_other_fees'] > 0.00 ? "<br />[{$r['ps_other_fees']}]":""; ?>
								</td>
								<td>
									<span class="show_more" data-disbursement_id="<?php echo $r['disbursement_id']; ?>">&#10145;</span>
									<?php //$this->load->view("payment_due/payment_due_results_more", array('r' => $r)); ?>
								</td>
							</tr>

						<?php 	
							}

						}?>
							<tr class="dues_total" style="display: none;">
								<td>&nbsp;</td>
								<?php if(get_option('cmr_hide_loans_if_followup_in_future')){ ?>
								<!--code comment for cmr hide loan-->
								<td colspan="3">&nbsp;</td>
								<!--<td colspan="2">&nbsp;</td>-->
								<!--make colspan to 3 for cmr hide show feature-->
								<!--code comment for cmr hide loan-->
								<?php }else{  ?>
								<td colspan="2">&nbsp;</td>
								<?php }?>
								<td><strong>Total</strong></td>
								<td><strong>$<?php 
								echo $total_amnt;
								//echo $totals[$label]['due_amount']; ?></strong></td>
								<td>&nbsp;</td>
							</tr>
						</table>
						<?php //(2016-01-13)Ryan: copied from ms-loanapp ?>
						<!-- Bulk reminder email button removed as per requirement -->
						<?php if(get_option('cmr_hide_loans_if_followup_in_future') && isset($global_search_ajax) && $row_ct>0){ ?>
						<!--code comment for cmr hide loan-->
						<input type="button" onclick="show_me();" class="hide_me green_button" value="Show Row(s)" />
						<!--code comment for cmr hide loan-->
						<?php } ?>
						<?php if(get_option('cmr_hide_loans_if_followup_in_future') && !isset($global_search_ajax) && $row_ct>0){ ?>
						<!--code comment for cmr hide loan-->
						<input type="button" onclick="hide_me();"class="hide_me green_button" value="Hide Row(s)" />
						<!--code comment for cmr hide loan-->
						<?php } ?>
					<!-- IMPORTANT:-->
					<!-- IMPORTANT: in the code below don't leave any space for ajax checks-->
					<!-- IMPORTANT:-->
					</div><?php } ?>					