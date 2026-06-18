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
		<h2> Ageing Report as at <?php echo $closing_date;  ?></h2>

		<br /><br />
		<?php
			// print '<pre>'; print_r($borrowers); exit;
			if(!empty($borrowers)) {
		?>
				<table class="listing" cellpadding="5">
					<tr>
						<th>Customer Name</th>
						<th>Loan Number</th>
						<th>Outstanding amount as <br> <?php echo date('d-m-Y', strtotime($closing_date)); ?></th>
						<th>0-30 Days</th>
						<th>31-60 Days</th>
						<th>61-90 Days</th>
						<th>91-120 Days</th>
						<th>Above 120 Days</th>
					</tr>
					<?php
						foreach($borrowers as $key => $r) {

							$total_interest_due = (($r['interest_due_30days']>0)?$r['interest_due_30days']:0) + (($r['interest_due_60days']>0)?$r['interest_due_60days']:0) + (($r['interest_due_90days']>0)?$r['interest_due_90days']:0) + (($r['interest_due_120days']>0)?$r['interest_due_120days']:0) + (($r['interest_due_above_120days']>0)?$r['interest_due_above_120days']:0);
					?>
						<tr>
							<td><?php echo $r['borrower']. '<br>' . '(Principal Due)'; ?></td>
							<td><?php echo $r['account_number']; ?></td>
							<td><?php echo number_format($r['total_principal_due'], 2); ?></td>
							<td><?php echo number_format($r['principal_due_30days'], 2); ?></td>
							<td><?php echo number_format($r['principal_due_60days'], 2); ?></td>
							<td><?php echo number_format($r['principal_due_90days'], 2); ?></td>
							<td><?php echo number_format($r['principal_due_120days'], 2); ?></td>
							<td><?php echo number_format($r['principal_due_above_120days'], 2); ?></td>
						</tr>

						<tr>
							<td><?php echo $r['borrower']. '<br>' . '(Interest Due)'; ?></td>
							<td><?php echo $r['account_number']; ?></td>
							<td><?php echo number_format($total_interest_due, 2); ?></td>
							<td><?php echo ($r['interest_due_30days']>0)?number_format($r['interest_due_30days'], 2):'0.00'; ?></td>
							<td><?php echo ($r['interest_due_60days']>0)?number_format($r['interest_due_60days'], 2):'0.00'; ?></td>
							<td><?php echo ($r['interest_due_90days']>0)?number_format($r['interest_due_90days'], 2):'0.00'; ?></td>
							<td><?php echo ($r['interest_due_120days']>0)?number_format($r['interest_due_120days'], 2):'0.00'; ?></td>
							<td><?php echo ($r['interest_due_above_120days']>0)?number_format($r['interest_due_above_120days'], 2):'0.00'; ?></td>
						</tr>
						<?php } ?>
				</table>
		<?php
			}
		?>
	</body>
</html>