<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			body {font-size: 10pt;}
			
			table {width: 100%; margin-bottom: 15px;}
			table td {vertical-align: top;}
			table th {font-weight: bold; text-align: left;}
		
			.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
			.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000; padding: 5px;}
			.listing th {width: 200px;font-weight: bold;}
			.listing td {}
			
			h1 {text-align: center; font-size: 16pt; }
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 10px; padding-bottom: 10px; font-size: 11pt;}
		</style>
	</head>
	<body>
		<h1><?php echo $title; ?></h1>
		<table class="listing">
			<tr>
				<th style="width: 40px;">S No.</th>
				<th style="width: 70px;">Due Date</th>
				<th style="width: 70px;">Agent</th>
				<th style="width: 70px;">Account No</th>
				<th>Customer</th>
				<th style="width: 70px;">Due Amount</th>
			</tr>
			<?php
			$sno = 1;
			foreach($dues as $label=>$data) { ?>
			<?php foreach($data as $k=>$r) { ?>
			<tr>
				<td><?php echo $sno; $sno++; ?></td>
				<td><?php echo $r['due_date']; ?></td>
				<td><?php echo $r['agent']; ?></td>
				<td class="account_number"><?php echo $r['account_number']; ?></td>
				<td><strong><a href="<?php echo site_url("borrower/detailed_view/{$r['borrower_id']}"); ?>"><?php echo $r['borrower']."</a></strong><br />".$r['contact_number']."<br /><span class='followup_remarks'>".$r['followup_remarks']."</span>"; ?></td>
				<td><?php echo $r['due_amount']; ?></td>
			</tr>
			<?php } } ?>
		</table>
	</body>
</html>
