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
		<?php
		$export_url_suffix='';
		if($include_black_listed=='include_black_listed'){
			$export_url_suffix.='&include_black_listed=include_black_listed';
		}
		if($include_bad_debt=='include_bad_debt'){
			$export_url_suffix.='&include_bad_debt=include_bad_debt';
		}
		?>
		<table>
			<tr>
				<th style="width: 20%;">&nbsp;</th>
				<th style=""><h1><?php echo $title; ?></h1></th>
				
				<th style="width: 40%;" align="left">
				<form>
				<table width="100%">
					<tr>
						<td style="width: 20%;"><a href="?format=excel<?php print $export_url_suffix;?>">Download Excel</a></td>
						<?php if($show_filter==1){?>
						<td>Include Bad Debt:<input type="checkbox" name="include_bad_debt" value="include_bad_debt" <?php print $include_bad_debt=='include_bad_debt'?'checked':'';?>></td>
						<td>Include Blacklisted:<input type="checkbox" name="include_black_listed" value="include_black_listed" <?php print $include_black_listed=='include_black_listed'?'checked':'';?>></td>
						<td><input type="submit" value="Filter"></td>
						<?php } ?>
					</tr>
				</table>
				</form>
				</th>
			</tr>
		</table>	
		<table class="listing">
			<tr>
				<th style="width: 40px;">S No.</th>
				<th style="width: 70px;">Due Date</th>
				<th style="width: 70px;">Agent</th>
				<th style="width: 70px;">Account No</th>
				<th>Customer</th>
				<th style="width: 70px;">Due Amount</th>
				<th style="width: 70px;">CI</th>
				<?php if($type == 'overdues_without_followup_including_blacklisted' || !empty($data['include_black_listed'])) { ?>
					<th style="width: 70px;">Blacklist Reason</th>
				<?php } ?>
				<th style="width: 70px;">Followup Date</th>
				<th style="width: 70px;">Followup Remarks</th>
				<?php //if($type == 'overdues_without_followup_including_blacklisted') { ?>
					<th style="width: 70px;">Mail Address</th>
					<th style="width: 70px;">Business Address</th>
				<?php //} ?>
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
				<td><?php echo $r['due_compound_interest']; ?></td>
				<?php if($type == 'overdues_without_followup_including_blacklisted' || !empty($data['include_black_listed'])) { ?>
					<td><?php echo $r['blacklist_reason']; ?></td>
				<?php } ?>
				<td><?php echo $r['followup_date']; ?></td>
				<td><?php echo $r['followup_remarks']; ?></td>
				<?php //if($type == 'overdues_without_followup_including_blacklisted') { ?>
					<td><?php echo $r['mailing_address']; ?></td>
					<td><?php echo $r['business_address']; ?></td>
				<?php //} ?>
			</tr>
			<?php } } ?>
		</table>
	</body>
</html>
