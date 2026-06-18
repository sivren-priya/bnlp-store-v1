<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			* {font-size: 10pt; margin: 0; padding: 0;}
			body {padding: 20px;}

			.header {text-align: center;}
			#footer {font-size: 8pt;text-align: center;}
			h1 {font-size: 20pt;}
			h2 {padding: 10px;}
			
			th, td {border-right: 1px solid #000; border-bottom: 1px solid #000; padding: 5px;}
			table {border-top: 1px solid #000; border-left: 1px solid #000; border-collapse: collapse;}
		</style>
	</head>
	<body>
		<h2>Payment Schedule for Account Number <?php echo $account_number; ?></h2>
		<table>
			<tr><th>Date</th><th>Account</th><th>Principal</th><th>Interest</th><th>Other Fee</th><th>Amount</th><th>Status</th></tr>
			<?php foreach($payment_schedule as $ps) { ?>
			<tr>
				<tr>
					<td><?php echo $ps['date']; ?></td>
					<td><?php echo $ps['account_number']; ?></td>
					<td><?php echo $ps['principal']; ?></td>
					<td><?php echo $ps['interest']; ?></td>
					<td><?php echo $ps['other_fee']; ?></td>
					<td><?php echo $ps['amount']; ?></td>
					<td><?php echo $ps['status']; ?></td>
				</tr>
			</tr>
			<?php } ?>
		</table>
	</body>
</html>
