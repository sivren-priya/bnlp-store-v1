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
			<strong><?php echo $borrower_name; ?></strong><br />
			<?php if($designation && false) echo "$designation, $company<br />"; ?>
			<div style="width: 60%; margin-left:5px; "><strong><?php echo $borrower_address; ?></strong></div>
		</div>
		<p style="width: 100%;padding-left:43px; margin-top:40px;">
			Your Invoice Account No: <?php echo $account_number; ?><br />
			Date: <?php echo $nice_date; ?><br />
		</p>
		<p>
			Dear Customer, 
		</p>
		<?php
		$invoice_amt = isset($invoice_amount) ? $invoice_amount : (isset($sale_price) ? $sale_price : 0);
		$demanded_amt = isset($total_due) ? $total_due : $invoice_amt;
		?>
		<p>You are indebted to <?php echo $lender_name; ?> for the Invoice of $<?php echo number_format($invoice_amt, 2); ?> taken on <?php echo $disbursement_date; ?> under Invoice Account No. <?php echo $account_number; ?>. We demand that you pay us the outstanding amount of <strong>$<?php echo number_format($demanded_amt, 2); ?></strong>.</p>
		<p>Summary as follows:</p>
		<p>
			We refer to <br />
			<strong>Invoice Account No.</strong> <?php echo $account_number; ?> <strong>Invoice Amount:</strong> $<?php echo number_format($invoice_amt, 2); ?> <strong>Paid Amount:</strong> $<?php echo number_format(isset($paid_amount) ? $paid_amount : 0, 2); ?> <strong>Invoice Date:</strong> <?php echo $disbursement_date; ?><br /> 
			<strong>Customer: </strong> <?php echo $borrower_name; ?>
		</p>
		<?php if(!empty($item_purchased_names) || !empty($item_purchased_desc)){ ?>
		<p>
			<strong>Item(s) Purchased:</strong><br />
			<?php if(!empty($item_purchased_names)) echo htmlspecialchars($item_purchased_names).'<br />'; ?>
			<?php if(!empty($item_purchased_desc)) echo htmlspecialchars($item_purchased_desc); ?>
		</p>
		<?php } ?>
		<p>
			Despite repeated requests and reminders for payment, you have failed, and/or neglected to pay.
		</p>
		<p>
			<strong>TAKE NOTICE</strong> that unless the sum of <strong>$<?php echo number_format($demanded_amt, 2); ?></strong> is paid to us <?php echo $demand_time; ?>, we will commence legal proceedings to recover from you, in which event you will be liable to the costs incurred thereby.
		</p>
		<p>
			Payment must be made by Cash or Payment to Bank Account<?php if(!empty($bank_account)) echo '. Bank Account: '.htmlspecialchars($bank_account); ?>.
		</p>
		<p>
			Our address: <?php echo $address1; ?>
		</p>
		<div class ="header">
			<h3><?php echo $lender_name; ?></h3>
			<div>
				<?php echo $address1; ?>
			</div>
			<?php if(!empty($bank_account)){ ?>
			<div>
				Bank Account: <?php echo htmlspecialchars($bank_account); ?>
			</div>
			<?php } ?>
					
			
		</div>
		<p>
			If you have any queries please contact <strong><?php echo isset($agent_name) && $agent_name ? $agent_name : $lender_name; ?></strong><?php if(!empty($agent_phone)){ ?> at Tel: <strong><?php echo htmlspecialchars($agent_phone); ?></strong><?php } ?>.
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
			<?php if(!empty($agent_phone)){ ?>(Contact: <?php echo isset($agent_name) && $agent_name ? htmlspecialchars($agent_name) : ''; ?>, Tel: <?php echo htmlspecialchars($agent_phone); ?>)<?php }else{ ?>(Tel: <?php echo $service_phone; ?>)<?php } ?>
		</p>
		<?php if(!get_option('disable_demand_letter_show_further_notice')){ ?>
			<p>TAKE FURTHER NOTICE  If payment is made <?php echo $due_time; ?>, late fee is negotiable.</p><br />
		<?php } ?>
		<div id="footer">
			(Company Reference No. : <?php echo $registration_number; ?>)<br />
			<?php echo $address1; ?><br />
			Tel: <?php echo !empty($agent_phone) ? htmlspecialchars($agent_phone) : $service_phone; ?>
		</div>
	</body>
</html>

