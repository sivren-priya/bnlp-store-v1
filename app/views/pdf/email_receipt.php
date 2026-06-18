<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			* {font-size: 10pt;}
		
			table {width: 100%;}
			table td {vertical-align: top;}
		
			.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
			.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
			.listing th {width: 200px; text-align: left;font-weight: bold;}
			.listing td {}
		
			h1 {text-align: center; font-size: 16pt; text-decoration: underline;}
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 10px; padding-bottom: 10px; font-size: 11pt;}
			.subject {border-top: 1px solid #000; border-bottom: 1px solid #000; text-decoration: none; text-align: left; padding: 5px;}
		
			.bold {font-weight: bold;}
			.underline {text-decoration: underline;}
			.align_center {text-align: center;}
			.align_left {text-align: left;}
			.align_right {text-align: right;}
			.bg_999 {background-color: #999;}
			.bg_ccc {background-color: #ccc;}
		
			.space{padding: 5px;}
			
			.half {height: 137mm; }
			.first_half {border-bottom: 1px dashed #000; margin-bottom: 4mm;}
		</style>
	</head>
	<body>
		<div class="half first_half">
			<p class="align_center" style="margin: 0; padding: 0; font-weight: bold;">-- Official Copy --</p>
			<hr />
			<table>
				<tr>
					<td><?php echo $letter_head; ?></td>
					<td>
						<table>
							<tr><td><strong>OFFICIAL RECEIPT</strong></td></tr>
							<tr><td><span class="bold">Receipt No.:</span> <?php echo $receipt_number; ?></td></tr>
							<tr><td><span class="bold">Date:</span> <?php echo $date; ?></td></tr>
						</table>
					</td>
				</tr>
			</table>
			<hr />
			<table>
				<tr>
					<td width="150"><span class="bold">Received From:</span></td>
					<td> <?php echo $borrower; ?> for Loan A/c Number <?php echo $account_number; ?></td>
				</tr>
				<tr>
					<td><span class="bold">The Sum of Dollars:</span></td>
					<td>
						$<?php echo $total; ?>
						<?php if(!get_option("hide_receipt_book_name")) { ?>
						(
							Book: <?php echo $book; ?>, 
							Payment Type <?php if($payment_type == "Cheque") { ?>*<?php } ?>: <?php echo $payment_type; ?>
						)
						<?php } ?>
					</td>
				</tr>
				<?php if(!get_option('hide_repayment_breakdown_in_receipt')) { ?>
				<tr>
					<td><span class="bold">Being Payment of:</span></td>
					<td >
						<table><tr><td>
						<table >
							<tr>
								<td><strong>Principal:</strong></td>
								<td>$<?php echo $paid_principal; ?></td>
							</tr>
							<tr>
								<td><strong>Interest:</strong></td>
								<td>$<?php echo $paid_interest; ?></td>
							</tr>
							<?php if($paid_legal_fee > 0) { ?>
							<tr>
								<td><strong>Legal Fee:</strong></td>
								<td>$<?php echo $paid_legal_fee; ?></td>
							</tr>
							<?php }
							if(get_option("merge_permit_fee_on_receipt_print"))
							{
								if($paid_permit_fee > 0) { 
								?>
								<tr>
									<td><strong>Permit Fee:</strong></td>
									<td>$<?php echo $paid_permit_fee; ?></td>
								</tr>
								<?php }
							}
							else
							{
								if($paid_acceptance_fee > 0) { 
								?>
								<tr>
									<td><strong>Administrative Fee:</strong></td>
									<td>$<?php echo $paid_acceptance_fee; ?></td>
								</tr>
								<?php }
								if($paid_contract_variation_fee > 0) { 
								?>
								<tr>
									<td><strong>Contract Variation Fee:</strong></td>
									<td>$<?php echo $paid_contract_variation_fee; ?></td>
								</tr>
								<?php }
								if($paid_cheque_dishonoured_fee > 0) { 
								?>
								<tr>
									<td><strong>Cheque Dishonoured/Unsuccessful GIRO Fee:</strong></td>
									<td>$<?php echo $paid_cheque_dishonoured_fee; ?></td>
								</tr>
								<?php }
								if($paid_termination_fee > 0) { 
								?>
								<tr>
									<td><strong>Termination Fee:</strong></td>
									<td>$<?php echo $paid_termination_fee; ?></td>
								</tr>
								<?php }
								if($paid_late_fee > 0) { 
								?>
								<tr>
									<td><strong>Late Fee:</strong></td>
									<td>$<?php echo $paid_late_fee; ?></td>
								</tr>
								<?php }
							}
							if($paid_late_interest > 0) { 
							?>
							<tr>
								<td><strong>Late Interest:</strong></td>
								<td>$<?php echo $paid_late_interest; ?></td>
							</tr>
							<?php } ?>
							
							
							
						</table>
						</td>
						<?php if(strtotime($date) >= strtotime('2018-11-30') ) { ?>
						<td align="right" style="padding-left:50px;">
						<table >
						<!--
							<tr>
								<td><strong>Outstandings:</strong></td>
								<td><strong>Principal:</strong></td>
								<td>$<?php echo number_format($outstanding_principal, 2); ?></td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td><strong>Interest:</strong></td>
								<td>$<?php echo number_format($outstanding_interest, 2); ?></td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td><strong>Interest Growth:</strong></td>
								<td>$<?php echo number_format($outstanding_interest_growth, 2); ?></td>
							</tr>
							
							<tr>
								<td>&nbsp;</td>
								<td><strong>Late Fee:</strong></td>
								<td>$<?php echo number_format($outstanding_late_fee, 2); ?></td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td><strong>Late Interest:</strong></td>
								<td>$<?php echo number_format($outstanding_late_interest, 2); ?></td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td><strong>Contract Variation:</strong></td>
								<td>$<?php echo number_format($outstanding_contract_variation_fee, 2); ?></td>
							</tr>
							-->
							<?php if($final_settlement_notice) {?>
							<?php }else{ ?>
							<tr>
								<td><strong>Outstanding</strong></td>
								<td><strong> (as of Today):</strong></td>
								<?php if($outstanding_total > 0){?>
									<td>$<?php echo number_format($outstanding_total, 2); ?></td>
								<?php }else{ ?>
									<td>$0.00</td>
								<?php } ?>
								
							</tr>
							<?php } ?>
							
							
							
						</table>
						</td>
						<?php } ?>
						</tr></table>

						</td>
				</tr>
				<?php } //hide_repayment_breakdown_in_receipt ?>
				<?php if($remarks) { ?>
				<tr>
					<td><span class="bold">Remarks:</span></td>
					<td><?php echo $remarks; ?></td>
				</tr>
				<?php } 
				if($payment_type == "Cheque") { 
				?>
				<tr>
					<td colspan="2">*Cheque payment is subject to bank clearance</td>
				</tr>
				<?php } ?>
			</table>
			<?php if($payment_type == "Postal Order" || $payment_type == "Cheque") { ?>
				<p>For payment by cheque or postal order , this validity of Official Receipt is subject to Bank's Clearance.</p>
			<?php } ?>
		
			<?php echo $final_settlement_notice; ?>
			<br />
			<!--<table class="blank">
				<tr>
					<td colspan="2">
					Issued By<br />
					<?php echo $lender_name; ?>
					<br /><br /><br />
					________________________________<br />
					<?php echo $date; ?>
					</td>
					<td colspan="2" class="align_right">
					Customer's Signature<br />
					<?php echo $customer; ?>
					<br /><br /><br />
					________________________________<br />
					<?php echo $date; ?>
					</td>
				</tr>
			</table>-->
		</div>
		
		
		
		
		<?php if(!get_option('do_not_print_receipt_customer_copy')) { ?>
		<!--<br /><br /><br />-->
		
		
		
		<div class="half">
			<p class="align_center" style="margin: 0; padding: 0; font-weight: bold;">-- Customer Copy --</p>
			<hr />
			<table>
				<tr>
					<td><?php echo $letter_head; ?></td>
					<td>
						<table>
							<tr><td><strong>OFFICIAL RECEIPT</strong></td></tr>
							<tr><td><span class="bold">Receipt No.:</span> <?php echo $receipt_number; ?></td></tr>
							<tr><td><span class="bold">Date:</span> <?php echo $date; ?></td></tr>
						</table>
					</td>
				</tr>
			</table>
			<hr />
			<!--<h1 class='subject'>Official Receipt</h1>-->
			<table>
				<tr>
					<td width="150"><span class="bold">Received From:</span></td>
					<td> <?php echo $borrower; ?> for Loan A/c Number <?php echo $account_number; ?></td>
				</tr>
				<tr>
					<td><span class="bold">The Sum of Dollars:</span></td>
					<td>
						$<?php echo $total; ?>
						<?php if(!get_option("hide_receipt_book_name")) { ?>
						(
							Book: <?php echo $book; ?>, 
							Payment Type <?php if($payment_type == "Cheque") { ?>*<?php } ?>: <?php echo $payment_type; ?>
						)
						<?php } ?>
					</td>
				</tr>
				<?php if(!get_option('hide_repayment_breakdown_in_receipt')) { ?>
				<tr>
					<td><span class="bold">Being Payment of:</span></td>
					<td >
						<table><tr><td>
						<table >
							<tr>
								<td><strong>Principal:</strong></td>
								<td>$<?php echo $paid_principal; ?></td>
							</tr>
							<tr>
								<td><strong>Interest:</strong></td>
								<td>$<?php echo $paid_interest; ?></td>
							</tr>
							<?php if($paid_legal_fee > 0) { ?>
							<tr>
								<td><strong>Legal Fee:</strong></td>
								<td>$<?php echo $paid_legal_fee; ?></td>
							</tr>
							<?php }
							if(get_option("merge_permit_fee_on_receipt_print"))
							{
								if($paid_permit_fee > 0) { 
								?>
								<tr>
									<td><strong>Permit Fee:</strong></td>
									<td>$<?php echo $paid_permit_fee; ?></td>
								</tr>
								<?php }
							}
							else
							{
								if($paid_acceptance_fee > 0) { 
								?>
								<tr>
									<td><strong>Administrative Fee:</strong></td>
									<td>$<?php echo $paid_acceptance_fee; ?></td>
								</tr>
								<?php }
								if($paid_contract_variation_fee > 0) { 
								?>
								<tr>
									<td><strong>Contract Variation Fee:</strong></td>
									<td>$<?php echo $paid_contract_variation_fee; ?></td>
								</tr>
								<?php }
								if($paid_cheque_dishonoured_fee > 0) { 
								?>
								<tr>
									<td><strong>Cheque Dishonoured/Unsuccessful GIRO Fee:</strong></td>
									<td>$<?php echo $paid_cheque_dishonoured_fee; ?></td>
								</tr>
								<?php }
								if($paid_termination_fee > 0) { 
								?>
								<tr>
									<td><strong>Termination Fee:</strong></td>
									<td>$<?php echo $paid_termination_fee; ?></td>
								</tr>
								<?php }
								if($paid_late_fee > 0) { 
								?>
								<tr>
									<td><strong>Late Fee:</strong></td>
									<td>$<?php echo $paid_late_fee; ?></td>
								</tr>
								<?php }
							}
							if($paid_late_interest > 0) { 
							?>
							<tr>
								<td><strong>Late Interest:</strong></td>
								<td>$<?php echo $paid_late_interest; ?></td>
							</tr>
							<?php } ?>
							
							
							
						</table>
						</td>
						<?php if(strtotime($date) >= strtotime('2018-11-30') ) { ?>
						<td align="right" style="padding-left:50px;">
						<table >
						<!--
							<tr>
								<td><strong>Outstandings:</strong></td>
								<td><strong>Principal:</strong></td>
								<td>$<?php echo number_format($outstanding_principal, 2); ?></td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td><strong>Interest:</strong></td>
								<td>$<?php echo number_format($outstanding_interest, 2); ?></td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td><strong>Interest Growth:</strong></td>
								<td>$<?php echo number_format($outstanding_interest_growth, 2); ?></td>
							</tr>
							
							<tr>
								<td>&nbsp;</td>
								<td><strong>Late Fee:</strong></td>
								<td>$<?php echo number_format($outstanding_late_fee, 2); ?></td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td><strong>Late Interest:</strong></td>
								<td>$<?php echo number_format($outstanding_late_interest, 2); ?></td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td><strong>Contract Variation:</strong></td>
								<td>$<?php echo number_format($outstanding_contract_variation_fee, 2); ?></td>
							</tr>
							-->
							
							<?php if($final_settlement_notice) {?>
							<?php }else{ ?>
							<tr>
								<td><strong>Outstanding</strong></td>
								<td><strong> (as of Today):</strong></td>
								<?php if($outstanding_total > 0){?>
									<td>$<?php echo number_format($outstanding_total, 2); ?></td>
								<?php }else{ ?>
									<td>$0.00</td>
								<?php } ?>
								
							</tr>
							<?php } ?>
							
							
						</table>
						</td>
						<?php } ?>
						</tr></table>

						</td>
				</tr>
				<?php } //hide_repayment_breakdown_in_receipt ?>
				<?php if($remarks) { ?>
				<tr>
					<td><span class="bold">Remarks:</span></td>
					<td><?php echo $remarks; ?></td>
				</tr>
				<?php } 
				if($payment_type == "Cheque") { 
				?>
				<tr>
					<td colspan="2">*Cheque payment is subject to bank clearance</td>
				</tr>
				<?php } ?>
			</table>
			<?php if($payment_type == "Postal Order" || $payment_type == "Cheque") { ?>
				<p>For payment by cheque or postal order , this validity of Official Receipt is subject to Bank's Clearance.</p>
			<?php } ?>

			<?php echo $final_settlement_notice; ?>
			<br />
			<!--<table class="blank">
				<tr>
					<td colspan="2">
					Issued By<br />
					<?php echo $lender_name; ?>
					<br /><br /><br />
					________________________________<br />
					<?php echo $date; ?>
					</td>
					<td colspan="2" class="align_right">
					Customer's Signature<br />
					<?php echo $customer; ?>
					<br /><br /><br />
					________________________________<br />
					<?php echo $date; ?>
					</td>
				</tr>
			</table>-->
		</div>
		<?php } ?>
	</body>
</html>
