<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			* {font-size: 10pt; margin: 0; padding: 0;}

			.header {text-align: center;}
			#footer {font-size: 8pt;text-align: center;}
			h1 {font-size: 20pt;}
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 4px; padding-bottom: 4px; font-size: 13pt; text-align: center;}
		
		</style>
	</head>
	<body>
		<?php echo $letter_head; ?>
		<h2>LETTER OF DEMAND</h2>
		<div style="width: 100%;padding-left:70px; padding-top:20px;">
			<p>
				<strong><?php echo $surety_name; ?></strong><br />
				<strong><?php echo $surety_address; ?></strong><br />
				<strong><?php echo $surety_phones; ?></strong>
			</p>
		</div>
		<p style="width: 100%;padding-left:43px; margin-top:40px;">
			Your Loan Account No: <?php echo $account_number; ?><br />
			Our Ref:<br />
			Date: <?php echo $nice_date; ?><br />
		</p>
		<p>
			Dear Customer, 
		</p>
		<p>
			<strong>RE: Outstanding Payment: S$<?php echo $total_due; ?></strong><br />
			<?php echo $outstanding_breakup; ?>
		</p>
		<p>
			We refer to the Loan Account No. <?php echo $account_number; ?><br />
			Loan Amount: $<?php echo $disbursement_amount; ?><br />
			Loan Date: <?php echo $disbursement_date; ?>
		</p>
		<p>
			Despite repeated demands by us, you have failed, refused and/or neglected to make payment of the said sum of<strong>(S$<?php echo $total_due; ?>)</strong> to us and same remains due and owing.
		</p>
		<p>
			<strong>WE HEREBY DEMAND</strong> that you pay the sum of <strong>(S$<?php echo $total_due; ?>)</strong> to us <?php echo $due_time; ?>
		</p>
		<p>
			<strong>TAKE NOTICE</strong> that unless the aforesaid sum is paid to us <?php echo $demand_time; ?>, we will commence legal proceedings to recover from you the said sum of <strong>(S$<?php echo $total_due; ?>)</strong>. In which event, you will be liable to the costs incurred thereby.
		</p>
		<p>
			Payment must be made by Cash or Payment to Bank Account<?php if(!empty($bank_account)) echo '. Bank Account: '.htmlspecialchars($bank_account); ?>.
		</p>
		<div class ="header">
			<h3 style="margin-bottom: 0 none;"><?php echo $lender_name; ?></h3>
			<div>
				<?php echo $address1; ?>
			</div>
			<?php if(!empty($bank_account)){ ?>
			<div>
				Bank Account: <?php echo htmlspecialchars($bank_account); ?>
			</div>
			<?php } ?>
			<?php if(get_option("lender_name") == 'CASH MART PTE. LTD.'){ ?>
			<div>
				UOB Bank<br>
				Account Number: 364-311187-8
			</div>

			<?php } ?>			
			
		</div>
		<p>
			Please take a note that no further reminders will be issued.
		</p>
		<p>
			If you have any queries please contact <strong><?php echo isset($agent_name) && $agent_name ? $agent_name : $lender_name; ?></strong><?php if(!empty($agent_phone)){ ?> at Tel: <strong><?php echo htmlspecialchars($agent_phone); ?></strong><?php } else { ?> at Tel: <strong><?php echo $service_phone; ?></strong><?php } ?>.
		</p>
		<p>
			Yours faithfully, 
			<?php if(get_option("lender_name") == 'CASH MART PTE. LTD.'){ ?>
				<br />
			<?php }else{ ?>	
			<br /><br /><br />		
			<?php } ?>			
			
			For and on behalf of<br />
			<?php echo $lender_name; ?><br />
			(<?php if(!empty($agent_name) || !empty($agent_phone)){ ?>Contact: <?php echo isset($agent_name) && $agent_name ? htmlspecialchars($agent_name) : ''; if(!empty($agent_name) && !empty($agent_phone)) echo ', '; echo 'Tel: '.htmlspecialchars(!empty($agent_phone) ? $agent_phone : $service_phone); ?><?php } else { ?>Tel: <?php echo $service_phone; ?><?php } ?>)
		</p>
		<p>TAKE FURTHER NOTICE  If payment is made <?php echo $due_time; ?>, late fee is negotiable.</p>
		<div id="footer">
			(Company Reference No. : <?php echo $registration_number; ?>)<br />
			<?php echo $address1; ?><br />
			Tel: <?php echo !empty($agent_phone) ? htmlspecialchars($agent_phone) : $service_phone; ?> Fax: <?php echo $fax; ?>
		</div>

		<!-- page for second surety-->
		<br><br>
		<div>
			<?php echo $letter_head; ?>
			<h2>LETTER OF DEMAND</h2>
			<p>
				<strong><?php echo $surety_name2; ?></strong><br />
				<strong><?php echo $surety_address2; ?></strong><br />
				<strong><?php echo $surety_phones2; ?></strong>
			</p>
			<p>
				Your Loan Account No: <?php echo $account_number; ?><br />
				Our Ref:<br />
				Date: <?php echo $nice_date; ?><br />
			</p>
			<p>
				Dear Customer, 
			</p>
			<p>
				<strong>RE: Outstanding Payment: S$<?php echo $total_due; ?></strong><br />
				<?php echo $outstanding_breakup; ?>
			</p>
			<p>
				We refer to the Loan Account No. <?php echo $account_number; ?><br />
				Loan Amount: $<?php echo $disbursement_amount; ?><br />
				Loan Date: <?php echo $disbursement_date; ?>
			</p>
			<p>
				Despite repeated demands by us, you have failed, refused and/or neglected to make payment of the said sum of<strong>(S$<?php echo $total_due; ?>)</strong> to us and same remains due and owing.
			</p>
			<p>
				<strong>WE HEREBY DEMAND</strong> that you pay the sum of <strong>(S$<?php echo $total_due; ?>)</strong> to us <?php echo $due_time; ?>
			</p>
			<p>
				<strong>TAKE NOTICE</strong> that unless the aforesaid sum is paid to us <?php echo $demand_time; ?>, we will commence legal proceedings to recover from you the said sum of <strong>(S$<?php echo $total_due; ?>)</strong>. In which event, you will be liable to the costs incurred thereby.
			</p>
			<p>
				Payment must be made by Cash or Payment to Bank Account<?php if(!empty($bank_account)) echo '. Bank Account: '.htmlspecialchars($bank_account); ?>.
			</p>
			<div class ="header">
				<h3 style="margin-bottom: 0 none;"><?php echo $lender_name; ?></h3>
				<div>
					<?php echo $address1; ?>
				</div>
				<?php if(!empty($bank_account)){ ?>
				<div>
					Bank Account: <?php echo htmlspecialchars($bank_account); ?>
				</div>
				<?php } ?>
			<?php if(get_option("lender_name") == 'CASH MART PTE. LTD.'){ ?>
			<div>
				UOB Bank<br>
				Account Number: 364-311187-8
			</div>

			<?php } ?>			

			</div>
			<p>
				Please take a note that no further reminders will be issued.
			</p>
			<p>
				If you have any queries please contact <strong><?php echo isset($agent_name) && $agent_name ? $agent_name : $lender_name; ?></strong><?php if(!empty($agent_phone)){ ?> at Tel: <strong><?php echo htmlspecialchars($agent_phone); ?></strong><?php } else { ?> at Tel: <strong><?php echo $service_phone; ?></strong><?php } ?>.
			</p>
			<p>
				Yours faithfully, 
			<?php if(get_option("lender_name") == 'CASH MART PTE. LTD.'){ ?>
				<br />
			<?php }else{ ?>	
			<br /><br /><br />		
			<?php } ?>			
				
				For and on behalf of<br />
				<?php echo $lender_name; ?><br />
				(<?php if(!empty($agent_name) || !empty($agent_phone)){ ?>Contact: <?php echo isset($agent_name) && $agent_name ? htmlspecialchars($agent_name) : ''; if(!empty($agent_name) && !empty($agent_phone)) echo ', '; echo 'Tel: '.htmlspecialchars(!empty($agent_phone) ? $agent_phone : $service_phone); ?><?php } else { ?>Tel: <?php echo $service_phone; ?><?php } ?>)
			</p>
			<p>TAKE FURTHER NOTICE  If payment is made <?php echo $due_time; ?>, late fee is negotiable.</p>
			<div id="footer">
				(Company Reference No. : <?php echo $registration_number; ?>)<br />
				<?php echo $address1; ?><br />
				Tel: <?php echo !empty($agent_phone) ? htmlspecialchars($agent_phone) : $service_phone; ?> Fax: <?php echo $fax; ?>
			</div>
		</div>

		<!-- page for third surety-->
		<br><br>
		<div>
			<?php echo $letter_head; ?>
			<h2>LETTER OF DEMAND</h2>
			<p>
				<strong><?php echo $surety_name3; ?></strong><br />
				<strong><?php echo $surety_address3; ?></strong><br />
				<strong><?php echo $surety_phones3; ?></strong>
			</p>
			<p>
				Your Loan Account No: <?php echo $account_number; ?><br />
				Our Ref:<br />
				Date: <?php echo $nice_date; ?><br />
			</p>
			<p>
				Dear Customer, 
			</p>
			<p>
				<strong>RE: Outstanding Payment: S$<?php echo $total_due; ?></strong><br />
				<?php echo $outstanding_breakup; ?>
			</p>
			<p>
				We refer to the Loan Account No. <?php echo $account_number; ?><br />
				Loan Amount: $<?php echo $disbursement_amount; ?><br />
				Loan Date: <?php echo $disbursement_date; ?>
			</p>
			<p>
				Despite repeated demands by us, you have failed, refused and/or neglected to make payment of the said sum of<strong>(S$<?php echo $total_due; ?>)</strong> to us and same remains due and owing.
			</p>
			<p>
				<strong>WE HEREBY DEMAND</strong> that you pay the sum of <strong>(S$<?php echo $total_due; ?>)</strong> to us <?php echo $due_time; ?>
			</p>
			<p>
				<strong>TAKE NOTICE</strong> that unless the aforesaid sum is paid to us <?php echo $demand_time; ?>, we will commence legal proceedings to recover from you the said sum of <strong>(S$<?php echo $total_due; ?>)</strong>. In which event, you will be liable to the costs incurred thereby.
			</p>
			<p>
				Payment must be made by Cash or Payment to Bank Account<?php if(!empty($bank_account)) echo '. Bank Account: '.htmlspecialchars($bank_account); ?>.
			</p>
			<div class ="header">
				<h3 style="margin-bottom: 0 none;"><?php echo $lender_name; ?></h3>
				<div>
					<?php echo $address1; ?>
				</div>
				<?php if(!empty($bank_account)){ ?>
				<div>
					Bank Account: <?php echo htmlspecialchars($bank_account); ?>
				</div>
				<?php } ?>
			<?php if(get_option("lender_name") == 'CASH MART PTE. LTD.'){ ?>
			<div>
				UOB Bank<br>
				Account Number: 364-311187-8
			</div>

			<?php } ?>			

			</div>
			<p>
				Please take a note that no further reminders will be issued.
			</p>
			<p>
				If you have any queries please contact <strong><?php echo isset($agent_name) && $agent_name ? $agent_name : $lender_name; ?></strong><?php if(!empty($agent_phone)){ ?> at Tel: <strong><?php echo htmlspecialchars($agent_phone); ?></strong><?php } else { ?> at Tel: <strong><?php echo $service_phone; ?></strong><?php } ?>.
			</p>
			<p>
				Yours faithfully, 
				<?php if(get_option("lender_name") == 'CASH MART PTE. LTD.'){ ?>
					<br />
				<?php }else{ ?>	
				<br /><br /><br />		
				<?php } ?>			
				
				For and on behalf of<br />
				<?php echo $lender_name; ?><br />
				(<?php if(!empty($agent_name) || !empty($agent_phone)){ ?>Contact: <?php echo isset($agent_name) && $agent_name ? htmlspecialchars($agent_name) : ''; if(!empty($agent_name) && !empty($agent_phone)) echo ', '; echo 'Tel: '.htmlspecialchars(!empty($agent_phone) ? $agent_phone : $service_phone); ?><?php } else { ?>Tel: <?php echo $service_phone; ?><?php } ?>)
			</p>
			<p>TAKE FURTHER NOTICE  If payment is made <?php echo $due_time; ?>, late fee is negotiable.</p>
			<div id="footer">
				(Company Reference No. : <?php echo $registration_number; ?>)<br />
				<?php echo $address1; ?><br />
				Tel: <?php echo !empty($agent_phone) ? htmlspecialchars($agent_phone) : $service_phone; ?> Fax: <?php echo $fax; ?>
			</div>
		</div>


		<!-- page for fourth surety-->
		<br><br>
		<div>
			<?php echo $letter_head; ?>
			<h2>LETTER OF DEMAND</h2>
			<p>
				<strong><?php echo $surety_name4; ?></strong><br />
				<strong><?php echo $surety_address4; ?></strong><br />
				<strong><?php echo $surety_phones4; ?></strong>
			</p>
			<p>
				Your Loan Account No: <?php echo $account_number; ?><br />
				Our Ref:<br />
				Date: <?php echo $nice_date; ?><br />
			</p>
			<p>
				Dear Customer, 
			</p>
			<p>
				<strong>RE: Outstanding Payment: S$<?php echo $total_due; ?></strong><br />
				<?php echo $outstanding_breakup; ?>
			</p>
			<p>
				We refer to the Loan Account No. <?php echo $account_number; ?><br />
				Loan Amount: $<?php echo $disbursement_amount; ?><br />
				Loan Date: <?php echo $disbursement_date; ?>
			</p>
			<p>
				Despite repeated demands by us, you have failed, refused and/or neglected to make payment of the said sum of<strong>(S$<?php echo $total_due; ?>)</strong> to us and same remains due and owing.
			</p>
			<p>
				<strong>WE HEREBY DEMAND</strong> that you pay the sum of <strong>(S$<?php echo $total_due; ?>)</strong> to us <?php echo $due_time; ?>
			</p>
			<p>
				<strong>TAKE NOTICE</strong> that unless the aforesaid sum is paid to us <?php echo $demand_time; ?>, we will commence legal proceedings to recover from you the said sum of <strong>(S$<?php echo $total_due; ?>)</strong>. In which event, you will be liable to the costs incurred thereby.
			</p>
			<p>
				Payment must be made by Cash or Payment to Bank Account<?php if(!empty($bank_account)) echo '. Bank Account: '.htmlspecialchars($bank_account); ?>.
			</p>
			<div class ="header">
				<h3 style="margin-bottom: 0 none;"><?php echo $lender_name; ?></h3>
				<div>
					<?php echo $address1; ?>
				</div>
				<?php if(!empty($bank_account)){ ?>
				<div>
					Bank Account: <?php echo htmlspecialchars($bank_account); ?>
				</div>
				<?php } ?>
			<?php if(get_option("lender_name") == 'CASH MART PTE. LTD.'){ ?>
			<div>
				UOB Bank<br>
				Account Number: 364-311187-8
			</div>

			<?php } ?>			

			</div>
			<p>
				Please take a note that no further reminders will be issued.
			</p>
			<p>
				If you have any queries please contact <strong><?php echo isset($agent_name) && $agent_name ? $agent_name : $lender_name; ?></strong><?php if(!empty($agent_phone)){ ?> at Tel: <strong><?php echo htmlspecialchars($agent_phone); ?></strong><?php } else { ?> at Tel: <strong><?php echo $service_phone; ?></strong><?php } ?>.
			</p>
			<p>
				Yours faithfully, 
			<?php if(get_option("lender_name") == 'CASH MART PTE. LTD.'){ ?>
				<br />
			<?php }else{ ?>	
			<br /><br /><br />		
			<?php } ?>			
				
				For and on behalf of<br />
				<?php echo $lender_name; ?><br />
				(<?php if(!empty($agent_name) || !empty($agent_phone)){ ?>Contact: <?php echo isset($agent_name) && $agent_name ? htmlspecialchars($agent_name) : ''; if(!empty($agent_name) && !empty($agent_phone)) echo ', '; echo 'Tel: '.htmlspecialchars(!empty($agent_phone) ? $agent_phone : $service_phone); ?><?php } else { ?>Tel: <?php echo $service_phone; ?><?php } ?>)
			</p>
			<p>TAKE FURTHER NOTICE  If payment is made <?php echo $due_time; ?>, late fee is negotiable.</p>
			<div id="footer">
				(Company Reference No. : <?php echo $registration_number; ?>)<br />
				<?php echo $address1; ?><br />
				Tel: <?php echo !empty($agent_phone) ? htmlspecialchars($agent_phone) : $service_phone; ?> Fax: <?php echo $fax; ?>
			</div>
		</div>

		
	</body>
</html>

