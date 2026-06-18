<?php
//print "<pre>";print_r($r['everything_about_loan']);die();
$graph_max = round(max($r['loan_amount'], $r['paid_principal'], $r['paid_ici'], $r['paid_late_fee']));
?>
<!-- <br />
									<?php echo $r['giro_account_number'] ? "<a href=''>Download GIRO: ".$r['giro_bank']."</a>" : ""; ?> -->
									<div class="row_more row_more_<?php echo $r['disbursement_id']; ?>">
										<?php if($r['image']) echo "<img data-src='".BASEURL."files/borrower_images/{$r['image']}' width='65' height='65' style='float: left;'/>"; ?>
										<?php //if($this->access->get_permission("payment_due", "create_repayment")) { ?>
										<a href="" class="add_repayment green_button" data-disbursement_id="<?php echo $r['disbursement_id']; ?>" data-account_number="<?php echo $r['account_number_raw']; ?>" data-os_principal="<?php echo $r['os_principal']; ?>" <?php if($r['image']) echo "style='display: block; width: 150px; margin-left: 75px;'"; ?>>+ Repayment</a>
										<?php //} ?>
										<?php if($this->access->get_permission("payment_due", "create_followup")) { ?>
										<a href="" class="add_followup green_button" data-disbursement_id="<?php echo $r['disbursement_id']; ?>" data-account_number="<?php echo $r['account_number_raw']; ?>" <?php if($r['image']) echo "style='display: block; width: 150px; margin-left: 75px;'"; ?>>+ Followup</a>
										<?php } ?>
										<!-- Consolidate and SMS buttons removed as per requirements -->
										<?php if($this->access->get_permission("borrower", "edit")) { ?>
										<a href="" class="declare_blacklist green_button" data-borrower_id="<?php echo $r['borrower_id']; ?>" data-borrower_name="<?php echo $r['borrower']; ?>" <?php if($r['image']) echo "style='display: block; width: 150px; margin-left: 75px;'"; ?>>Blacklist</a>
										<?php } ?>
										<!-- VIP button removed as per requirements -->
										<?php if($this->access->get_permission("demand_letter_loan_amount_only", "add")) { ?>
										<a href="" class="demand_letter green_button" data-application_id="<?php echo $r['application_id']; ?>" data-account_info="<?php echo $r['account_number_raw'], ' - ', $r['borrower']; ?>" <?php if($r['image']) echo "style='display: block; width: 150px; margin-left: 75px;'"; ?>>Demand Letter</a>
										<?php } ?>
										<?php if($this->access->get_permission("disbursement", "print_discharge_letter")) { ?>
										<a class="discharge_letter_cmr green_button <?php if($r['loan_status'] == 'Active' || $r['loan_status'] == 'Bad Debt') { echo 'disabled'; } ?>" data-disbursement_id="<?php echo $r['disbursement_id']; ?>" data-account_info="<?php echo $r['account_number_raw'], ' - ', $r['borrower']; ?>" <?php if($r['image']) echo "style='display: block; width: 150px; margin-left: 75px;'"; ?>>Discharge Letter</a>
										<?php } ?>
										<?php //if($this->access->get_permission("borrower_statement", "search")) { ?>
										<a href="<?php echo site_url("borrower_statement/print_account_statement/{$r['disbursement_id']}") ?>" target="_blank" class="borrower_statement green_button">SOA</a>
										<?php //} ?>
										<?php //if($this->access->get_permission("payment_due", "create_repayment")) { ?>
										<a href="" class="edit_cd green_button" data-disbursement_id="<?php echo $r['disbursement_id']; ?>" data-account_number="<?php echo $r['account_number_raw']; ?>">Edit Contacts</a>
										<?php if(get_option('cmr_calculator')) { ?>
										<a href="" class="calculator green_button" data-disbursement_id="<?php echo $r['disbursement_id']; ?>" data-account_number="<?php echo $r['account_number_raw']; ?>" data-os_principal="<?php echo $r['os_principal']; ?>">Calculator</a>
										<?php } ?>

										<?php //} ?>
										<?php  if(get_option('enable_record_of_location_in_cmr')) { ?>
										<a href="" class="add_record_of_location green_button" data-disbursement_id="<?php echo $r['disbursement_id']; ?>" data-application_loc="<?php echo $r['everything_about_loan']['record_of_location']; ?>" data-account_number="<?php echo $r['account_number_raw']; ?>">Record of location</a>
										<?php  } ?>
										
										<h4 class="account_bg" style="background:rgb(68,68,68);"><?php echo $r['account_number']; ?> - <?php echo $r['borrower']; ?></h4>
										<table class="info">
										<?php if(get_option("enable_qiannow_system")){?>
											<tr>
												<th>Referral</th>
												<td>
													<?php 
													$referral=$this->db->get_first("SELECT referral.name FROM disbursements left join referral on disbursements.referral_id=referral.id WHERE disbursements.id = '".$r['disbursement_id']."'");
													echo $referral; 
													
													?>
												</td>
											</tr>
											<tr>
												<th>Source of fund</th>
												<td>
													<?php 
													$sof=$this->db->get_first("SELECT source_of_fund.name FROM disbursements left join source_of_fund on disbursements.source_of_fund_id=source_of_fund.id WHERE disbursements.id = '".$r['disbursement_id']."'");
													echo $sof; 
													
													?>
												</td>
											</tr>
											
										
										<?php } ?>
											<tr>
												<th>Invoice Date</th>
												<td>
													<?php echo $r['loan_date']; ?>
												</td>
											</tr>
											<tr>
												<th>Invoice Amount</th>
												<td>
													<div class="orange" style="width: <?php echo round($r['loan_amount']/$graph_max*100); ?>%;">
														<span>$<?php echo $r['loan_amount']; ?></span>
													</div>
												</td>
											</tr>
											<tr>
												<th>Costs Paid</th>
												<td>
													<div class="green" style="width: <?php echo round($r['paid_principal']/$graph_max*100); ?>%;">
														<span>$<?php echo $r['paid_principal']; ?></span>
													</div>
												</td>
											</tr>
											<tr>
												<th>Rates Paid</th>
												<td>
													<div class="green" style="width: <?php echo round($r['paid_ici']/$graph_max*100); ?>%;">
														<span>$<?php echo $r['paid_ici']; ?></span>
													</div>
												</td>
											</tr>
											<tr>
												<th>Late Fee Paid</th>
												<td>
													<div class="green" style="width: <?php echo round($r['paid_late_fee']/$graph_max*100); ?>%;">
														<span>$<?php echo $r['paid_late_fee']; ?></span>
													</div>
												</td>
											</tr>
											<!-- Total Due hidden as per requirements -->
											<tr style="display: none;">
												<th>Total Due</th>
												<td>
													<?php echo $r['total_due_message']; ?>. 
													<strong><?php echo round($r['paid_principal']/$r['loan_amount']*100, 2); ?>% principal paid.</strong>
												</td>
											</tr>
											<tr>
												<th>Remarks</th>
												<td>
													<div><?php echo $r['remarks']; ?> <a href="" class="edit_remarks" data-disbursement_id="<?php echo $r['disbursement_id']; ?>" data-account_number="<?php echo $r['account_number_raw']; ?>" >(Edit)</a></div>
												</td>
											</tr>
											<?php if(!empty($r['everything_about_loan']['s1_name'])){?>
											<tr style="border:1px solid red">
												<th>Surety 1</th>
												<td>
													<?php echo $r['everything_about_loan']['s1_name']; ?>(<?php echo $r['everything_about_loan']['s1_uid']; ?>)
												</td>
											</tr>
											<?php } ?>
											<?php if(!empty($r['everything_about_loan']['s2_name']) ){?>
											<tr style="border:1px solid red">
												<th>Surety 2</th>
												<td>
													<?php echo $r['everything_about_loan']['s2_name']; ?>(<?php echo $r['everything_about_loan']['s2_uid']; ?>)
												</td>
											</tr>
											<?php } ?>
											<tr>
												<th>Customer UID</th>
												<td>
													<?php echo $r['borrower_uid']; ?>
												</td>
											</tr>
											<?php if(!empty($r['everything_about_loan']['specialisation_code']) ){?>
											<tr>
												<th>Specialization</th>
												<td>
													<?php echo $r['specialisation_hash'][$r['everything_about_loan']['specialisation_code']]; ?>
												</td>
											</tr>
											<?php } ?>
											
											<tr>
												<th>Mail Address</th>
												<td>
													<?php echo $r['address1']; ?>
												</td>
											</tr>
											<tr>
												<th>Business Address</th>
												<td>
													<?php echo $r['address2']; ?>
												</td>
											</tr>
											<tr>
												<th>Current Employer:</th>
												<td>
													<?php echo $r['borrower_company']; ?>
												</td>
											</tr>
											<tr>
												<th>Position:</th>
												<td>
													<?php echo $r['position']; ?>
												</td>
											</tr>
											<tr>
												<th>Position(Others):</th>
												<td>
													<?php echo $r['designation']; ?>
												</td>
											</tr>
											<tr>
												<th>Customer Remarks:</th>
												<td>
													<?php echo $r['borrower_remarks']; ?> <a href="" class="edit_borrower_remarks" data-borrower_id="<?php echo $r['borrower_id']; ?>" data-borrower_name="<?php echo $r['borrower']; ?>" data-disbursement_id="<?php echo $r['disbursement_id']; ?>">(Edit)</a>
												</td>
											</tr>
											<tr>
												<th>Model Names:</th>
												<td>
													<?php 
														$model1 = $r['everything_about_loan']['model_name'];
														$model2 = ($r['everything_about_loan']['model_name2']) ? ' / '.$r['everything_about_loan']['model_name2'] : '';
														$model3 = ($r['everything_about_loan']['model_name3']) ? ' / '.$r['everything_about_loan']['model_name3'] : '';
														$model4 = ($r['everything_about_loan']['model_name4']) ? ' / '.$r['everything_about_loan']['model_name4'] : '';
														$model5 = ($r['everything_about_loan']['model_name5']) ? ' / '.$r['everything_about_loan']['model_name5'] : '';

														echo $model1.$model2.$model3.$model4.$model5;
													?>
												</td>
											</tr>
											<tr>
												<th>Description:</th>
												<td>
													<?php 
														$model_desc1 = $r['everything_about_loan']['model_desc'];
														$model_desc2 = ($r['everything_about_loan']['model_desc2']) ? ' / '.$r['everything_about_loan']['model_desc2'] : '';
														$model_desc3 = ($r['everything_about_loan']['model_desc3']) ? ' / '.$r['everything_about_loan']['model_desc3'] : '';
														$model_desc4 = ($r['everything_about_loan']['model_desc4']) ? ' / '.$r['everything_about_loan']['model_desc4'] : '';
														$model_desc5 = ($r['everything_about_loan']['model_desc5']) ? ' / '.$r['everything_about_loan']['model_desc5'] : '';

														echo $model_desc1.$model_desc2.$model_desc3.$model_desc4.$model_desc5;
													?>
												</td>
											</tr>
											<tr>
												<th>Invoice Details:</th>
												<td>
													Rates: <?php echo $r['interest_rate']; ?>% Monthly
												</td>
											</tr>
											<tr>
												<th>Invoice Status:</th>
												<td>
													<?php echo $r['loan_status']; ?>
												</td>
											</tr>
											<tr>
												<th>Customer Profit:</th>
												<td>
													<?php echo $r['total_borrower_profit']; ?>
												</td>
											</tr>
											<?php if($r['blacklisted']) { ?>
											<tr>
												<th>Blacklisted:</th>
												<td>
													<?php echo $r['blacklist_reason']; ?>
													<?php if($r['blacklist_date'] != "0000-00-00") { ?>
													(<?php echo showdate($r['blacklist_date'], get_option('date_display_format' , '%d-%m-%Y')); ?>)
													<?php } ?>
												</td>
											</tr>
											<?php } ?>
											
											<?php 
												/*
												if($r['surety_uid']) { ?>
											<tr>
												<th>Surety:</th>
												<td>
													<?php echo $r['surety']; ?>(<?php echo $r['surety_uid']; ?>)
												</td>
											</tr>
											<?php } 
											*/
											?>
											
											<?php 
												
											if(!empty($r['everything_about_loan']['s1_uid']) || !empty($r['everything_about_loan']['s2_uid']) || !empty($r['everything_about_loan']['s3_uid']) || !empty($r['everything_about_loan']['s4_uid'])  ) { ?>
											<tr>
												<th valign="top">Surety(ies):</th>
												<td>
													<?php if(!empty($r['everything_about_loan']['s1_uid'])){?>
														<?php echo $r['everything_about_loan']['s1_name']; ?>(<?php echo $r['everything_about_loan']['s1_uid']; ?>)<br>
													<?php } ?>
													<?php if(!empty($r['everything_about_loan']['s2_uid'])){?>
														<?php echo $r['everything_about_loan']['s2_name']; ?>(<?php echo $r['everything_about_loan']['s2_uid']; ?>)<br>
													<?php } ?>
													<?php if(!empty($r['everything_about_loan']['s3_uid'])){?>
														<?php echo $r['everything_about_loan']['s3_name']; ?>(<?php echo $r['everything_about_loan']['s3_uid']; ?>)<br>
													<?php } ?>
													<?php if(!empty($r['everything_about_loan']['s4_uid'])){?>
														<?php echo $r['everything_about_loan']['s4_name']; ?>(<?php echo $r['everything_about_loan']['s4_uid']; ?>)<br>
													<?php } ?>
												</td>
											</tr>
											<?php } 
											
											?>
											
											
											
										</table>
										<?php echo $r['past_repayments']; ?>
										<?php if(get_option("show_dbr_in_cmr") && $r['loan_status']=='Bad Debt' ){?>
											<?php echo $r['past_bdr']; ?>
										<?php } ?>
										
										
										
										<?php echo $r['past_payment_schedule']; ?>
										<?php echo $r['past_followups']; ?>
										<?php echo $r['past_loans']; ?>
									</div>
