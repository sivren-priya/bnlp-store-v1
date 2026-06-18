<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">
<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"en\" >
	<head>
		<style>
			body{font-size: 9pt; font-family: arial, helvetica, georgia;}

			table {width: 100%;}
			table td, table th {vertical-align: top;text-align: left;}

			.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
			.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000; font-size: 12px;}
			.listing th {text-align: left;font-weight: bold;}
			.listing td {}

			h1 {text-align: center; font-size: 10pt; text-decoration: none;}
			h2 {text-align: center; font-size: 11pt;}
	
			.bold {font-weight: bold;}
			.underline {text-decoration: underline;}
			.align_center {text-align: center;}
			.align_left {text-align: left;}
			.align_right {text-align: right;}
			.bg_ccc {background: #ccc;}

			.space{padding: 5px;}
			
			
			th.total, th.total~td, th.total~th {
				background: #ccc;
				font-weight: bold;
			}
		</style>
	</head>
	<body>
		<h2><?php echo $lender_name; ?></h2>
		<h2>Repayment Breakdown By Agent From <?php echo $opening_date; ?> To <?php echo $closing_date; ?></h2>

		<br /><br />
		<?php foreach($repayments as $agent => $repayments_by_agent) { ?>
			<?php if(!count($repayments_by_agent)) continue; ?>
		<h3><?php echo $agent; ?></h3>
		<table class="listing" cellpadding="7">
			<tr>
				<td>#</td>
				<td>R No.</td>
				<td>Account</td>
				<td>Repayment Date</td>
				<td>Customer</td>				
				<td>Agent</td>
				<td>Receipt Creator</td>
				<td>Receipt Date</td>
				<td>Principal</td>
				<td>Interest</td>
				<td>Administrative Fee</td>
				<td>Late Interest</td>
				<td>Late Fee</td>
				<td>Permit Fee</td>
				<td>Amount</td>
				<td>Payment Type</td>
				<td>Book</td>
				<td>UID</td>
				
			</tr>
			<?php foreach($repayments_by_agent as $key => $r) { ?>
			<tr>
				<td><?php echo $key + 1 ?></td>
				<th><?php echo $r['receipt_number']; ?></th>
				<td><?php echo $r['account_number']; ?></td>
				<td><?php echo showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y')); ?></td>
				<td><?php echo $r['borrower']; ?></td>
				<td><?php echo $r['agent']; ?></td>
				<td><?php echo $r['receipt_creator']; ?></td>
				<td><?php echo showdate($r['receipt_date'], get_option('date_display_format' , '%d-%m-%Y')); ?></td>
				<td><?php echo $r['principal']; ?></td>
				<td><?php echo $r['interest']; ?></td>
				<td><?php echo $r['acceptance_fee']; ?></td>
				<td><?php echo $r['late_interest']; ?></td>
				<td><?php echo $r['late_fee']; ?></td>
				<td><?php echo $r['permit_fee']; ?></td>
				<td><?php echo $r['amount']; ?></td>
				<td><?php echo $r['PaymentType']; ?></td>
				<td><?php echo $r['book']; ?></td>
				<td><?php echo $r['uid']; ?></td>
				
			</tr>
				<?php 
					$principal += $r['principal']; 
					$interest += $r['interest']; 
					$acceptance_fee += $r['acceptance_fee']; 
					$late_interest += $r['late_interest']; 
					$late_fee += $r['late_fee']; 
					$permit_fee += $r['permit_fee']; 
					$amount += $r['amount']; 
				?>
			<?php } ?>
			
			<tr>
				<td colspan="8"></td>
				<th><?php echo $principal; ?></th>
				<th><?php echo $interest; ?></th>
				<th><?php echo $acceptance_fee; ?></th>
				<th><?php echo $late_interest; ?></th>
				<th><?php echo $late_fee; ?></th>
				<th><?php echo $permit_fee; ?></th>
				<th><?php echo $amount; ?></th>
				<td></td>
				<td></td>
				<td></td>
			</tr>
			
			<?php $principal = $interest = $acceptance_fee = $late_interest = $late_fee = $permit_fee = $amount = 0; ?>
		</table>
		<?php } ?>
	</body>
</html>
