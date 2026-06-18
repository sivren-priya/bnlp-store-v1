<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			* {font-size: 10pt; margin: 0; padding: 0;}

			.header {text-align: center;}
			#footer {font-size: 8pt;text-align: center;}
			h1 {font-size: 20pt;}
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 4px; padding-bottom: 4px; font-size: 15pt; text-align: center;}
			p {margin-bottom: 0;}
		</style>
	</head>
	<body>
		<?php if($demand_letter_content) { 
			echo $demand_letter_content; 
		} else { ?>
		<div><?php echo $letter_head; ?></div>
		<h2>LETTER OF DEMAND</h2>
		<div style="width: 100%;padding-left:70px; padding-top:20px;">
			<table style="width: 100%;">
				<tr>
					<td style="padding: 0; "><strong><?php echo $borrower_name; ?></strong></td>
					<?php if(!get_option('disable_demand_letter_contact_numbers')) { ?>
					<td style="padding: 0; text-align: right;"><strong><?php echo $borrower_phones; ?></strong></td>
					<?php } ?>
				</tr>
			</table>
			<?php if($designation && false) echo "$designation, $company<br />"; ?>
			<div style="width: 60%; margin-left:5px; "><strong><?php echo $borrower_address; ?></strong></div>
		</div><br />
		<p style="width: 100%;padding-left:43px; margin-top:40px;">
			Your Invoice Account No: <?php echo $account_number; ?><br />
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
			We refer to <br />
			<strong>Invoice Account No.</strong> <?php echo $account_number; ?> <strong>Invoice Amount:</strong> $<?php echo isset($invoice_amount) ? number_format($invoice_amount, 2) : $sale_price; ?> <strong>Invoice Date:</strong> <?php echo $disbursement_date; ?><br /> 
			<strong>Customer: </strong> <?php echo $borrower_name; ?>
			<?php if(!empty($item_purchased_names) || !empty($item_purchased_desc)){ ?><br /><strong>Item(s) Purchased:</strong> <?php if(!empty($item_purchased_names)) echo htmlspecialchars($item_purchased_names); if(!empty($item_purchased_names) && !empty($item_purchased_desc)) echo ' - '; if(!empty($item_purchased_desc)) echo htmlspecialchars($item_purchased_desc); ?><?php } ?>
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
			Please take a note that no further reminders will be issued. If you have any queries please contact <strong><?php echo isset($agent_name) && $agent_name ? $agent_name : $lender_name; ?></strong><?php if(!empty($agent_phone)){ ?> at Tel: <strong><?php echo htmlspecialchars($agent_phone); ?></strong><?php } else { ?> at Tel: <strong><?php echo $debt_collector_mobile_number ? $debt_collector_mobile_number : $service_phone; ?></strong><?php } ?>.
		</p>
		<p>
			Yours faithfully, 
			<br /><br /><br />		
				
			
			For and on behalf of<br />
			<?php echo $lender_name; ?><br />
			(<?php if(!empty($agent_name) || !empty($agent_phone)){ ?>Contact: <?php echo isset($agent_name) && $agent_name ? htmlspecialchars($agent_name) : ''; if(!empty($agent_name) && !empty($agent_phone)) echo ', '; echo 'Tel: '.htmlspecialchars(!empty($agent_phone) ? $agent_phone : ($debt_collector_mobile_number ? $debt_collector_mobile_number : $service_phone)); ?><?php } else { ?>Tel: <?php echo $debt_collector_mobile_number ? $debt_collector_mobile_number:$service_phone; ?><?php } ?>)
		</p>
		<?php if(!get_option('disable_demand_letter_show_further_notice')){ ?>
			<p>TAKE FURTHER NOTICE  If payment is made <?php echo $due_time; ?>, late fee is negotiable.</p><br />
		<?php } ?>
		<div id="footer">
			(Company Reference No. : <?php echo $registration_number; ?>)<br />
			<?php echo $address1; ?><br />
			Tel: <?php echo !empty($agent_phone) ? htmlspecialchars($agent_phone) : ($debt_collector_mobile_number ? $debt_collector_mobile_number : $service_phone); ?>
		</div>
		<?php } ?>
	</body>
</html>
