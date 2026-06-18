<style>
	body {font-size: 10pt;}
	
	p {padding: 0; margin: 0;}
	
	table {width: 100%; margin-bottom: 15px; page-break-inside: avoid;}
	table td {vertical-align: top;}
	table th {font-weight: bold; text-align: left;}

	.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse; margin-bottom: 0px;}
	.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
	.listing th {width: 200px;font-weight: bold;}
	.listing td {}
	
	.table_parent { border: 1px solid #000; page-break-inside: avoid; }
	.table_parent table {border: 0 none;}
	.table_parent table th, .table_parent table td {border-right: 0 none;}
	.signatures {padding: 10px; padding-top: 0;}

	h1 {text-align: center; font-size: 15pt; }
	h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 10px; padding-bottom: 10px; font-size: 11pt;}
	
	.bold {font-weight: bold;}
	.normal {font-weight: normal;}
	.underline {text-decoration: underline;}
	.align_center {text-align: center;}
	.align_left {text-align: left;}
	.align_right {text-align: right;}
	.bg_999 {background-color: #999;}
	.bg_aaa {background-color: #aaa;}
	.bg_ccc {background-color: #ccc;}
	
	.half {float: left; width: 50%; }

	.space{padding: 5px;}
	hr {height: 1px; padding: 0; margin: 0;}
</style>
<?php echo $letter_head; ?>
<h1 class="subject">LOAN APPLICATION</h1>
<table cellpadding="0">
	<tr>
		<th>Application Date: <?php echo $ap_date; ?></th>
		<th>Account Number: <?php echo $account_number; ?></th>
	</tr>
</table>
<table class="listing" cellpadding="3">
	<tr>
		<th colspan="4" class="bg_ccc">1. Particulars of Customer(s) - Individual & Firm</th>
	</tr>
	<tr>
		<th>Name & Personal Id or Name of Firm & Incorporation No: </th>
		<td colspan="2"><?php echo $b_name; ?></td>
		<td><?php echo $b_uid; ?> <br /> <?php echo $b_identification; ?></td>
	</tr>
	<tr>
		<th>Address & Email Id <br /><span class="normal">[Individual/Firm]</span></th>
		<td colspan="2"><?php echo strtoupper($b_address); ?></td>
		<td><?php echo $b_email; ?></td>
	</tr>
	<tr>
		<th>Director Name /ID <br /><span class="normal">[if Firm]</span></th>
		<td colspan="3"> <?php echo $director_details; ?> </td>
	</tr>
	<tr>
		<th>Nationality/DOB/Age <br /><span class="normal">[Individual/Director]</span></th>
		<td><?php echo $b_nationality; ?></td>
		<td><?php echo $b_dob; ?></td>
		<td><?php echo $b_age; ?></td>
	</tr>
	<tr>
		<th>Loan Required: </th>
		<td colspan="3"><?php echo $ap_amount; ?></td>
	</tr>
	<tr>
		<th>Contact Nos. <br /><span class="normal">[Individual / Firm]</span>: </th>
		<td>HP: <?php echo $b_hand_phone; ?></td>
		<td>Business: <?php echo $b_work_phone; ?></td>
		<td>Home: <?php echo $b_home_phone; ?></td>
	</tr>
</table>

<?php if($b2_name) { ?>
<table class="listing" cellpadding="3">
	<tr>
		<th colspan="4" class="bg_ccc">1a. Particulars of Additional Customer - Individual</th>
	</tr>
	<tr>
		<th>Name & Personal Id or Name of Firm & Incorporation No: </th>
		<td colspan="2"><?php echo $b2_name; ?></td>
		<td><?php echo $b2_uid; ?> <br /> <?php echo $b2_identification; ?></td>
	</tr>
	<tr>
		<th>Address & Email Id <br /><span class="normal">[Individual/Firm]</span></th>
		<td colspan="2"><?php echo strtoupper($b2_address); ?></td>
		<td><?php echo $b2_email; ?></td>
	</tr>
	<tr>
		<th>Director Name /ID <br /><span class="normal">[if Firm]</span></th>
		<td colspan="3"> <?php echo $director_details; ?> </td>
	</tr>
	<tr>
		<th>Nationality/DOB/Age <br /><span class="normal">[Individual/Director]</span></th>
		<td><?php echo $b2_nationality; ?></td>
		<td><?php echo $b2_dob; ?></td>
		<td><?php echo $b2_age; ?></td>
	</tr>
	<tr>
		<th>Loan Required: </th>
		<td colspan="3"><?php echo $ap_amount; ?></td>
	</tr>
	<tr>
		<th>Contact Nos. <br /><span class="normal">[Individual / Firm]</span>: </th>
		<td>HP: <?php echo $b2_hand_phone; ?></td>
		<td>Business: <?php echo $b2_work_phone; ?></td>
		<td>Home: <?php echo $b2_home_phone; ?></td>
	</tr>
</table>
<?php } ?>

<p><?php echo $corporate_borrower_text; ?></p>
<table class="listing" cellpadding="3" nobr="true">
	<tr>
		<th colspan="4" class="bg_ccc">2. Particulars of Surety(ies) - Individual & Firm</th>
	</tr>
	<tr>
		<th>Name & Personal Id or Name of Firm & Incorporation No: </th>
		<td colspan="2"><?php echo $s_name; ?></td>
		<td><?php echo $s_uid; ?> <br /> <?php echo $s_identification; ?></td>
	</tr>
	<tr>
		<th>Address & Email Id <br /><span class="normal">[Individual/Firm]</span></th>
		<td colspan="2"><?php echo strtoupper($s_address); ?></td>
		<td><?php echo $s_email; ?></td>
	</tr>
	<tr>
		<th>Director Name /ID <br /><span class="normal">[if Firm]</span></th>
		<td colspan="3"> - </td>
	</tr>
	<tr>
		<th>Nationality/DOB/Age <br /><span class="normal">[Individual/Director]</span></th>
		<td><?php echo $s_nationality; ?></td>
		<td><?php echo $s_dob; ?></td>
		<td><?php echo $s_age; ?></td>
	</tr>
	<tr>
		<th>Loan Required: </th>
		<td colspan="3"><?php echo $ap_amount; ?></td>
	</tr>
	<tr>
		<th>Contact Nos. <br /><span class="normal">[Individual / Firm]</span>: </th>
		<td>HP: <?php echo $s_hand_phone; ?></td>
		<td>Business: <?php echo $s_work_phone; ?></td>
		<td>Home: <?php echo $s_home_phone; ?></td>
	</tr>
</table>

<?php if($s2_name) { ?>
<table class="listing" cellpadding="3" nobr="true">
	<tr>
		<th colspan="4" class="bg_ccc">2a. Particulars of Additional Surety - Individual</th>
	</tr>
	<tr>
		<th>Name & Personal Id or Name of Firm & Incorporation No: </th>
		<td colspan="2"><?php echo $s2_name; ?></td>
		<td><?php echo $s2_uid; ?> <br /> <?php echo $s2_identification; ?></td>
	</tr>
	<tr>
		<th>Address & Email Id <br /><span class="normal">[Individual/Firm]</span></th>
		<td colspan="2"><?php echo strtoupper($s2_address); ?></td>
		<td><?php echo $s2_email; ?></td>
	</tr>
	<tr>
		<th>Director Name /ID <br /><span class="normal">[if Firm]</span></th>
		<td colspan="3"> - </td>
	</tr>
	<tr>
		<th>Nationality/DOB/Age <br /><span class="normal">[Individual/Director]</span></th>
		<td><?php echo $s2_nationality; ?></td>
		<td><?php echo $s2_dob; ?></td>
		<td><?php echo $s2_age; ?></td>
	</tr>
	<tr>
		<th>Loan Required: </th>
		<td colspan="3"><?php echo $ap_amount; ?></td>
	</tr>
	<tr>
		<th>Contact Nos. <br /><span class="normal">[Individual / Firm]</span>: </th>
		<td>HP: <?php echo $s2_hand_phone; ?></td>
		<td>Business: <?php echo $s2_work_phone; ?></td>
		<td>Home: <?php echo $s2_home_phone; ?></td>
	</tr>
</table>
<?php } ?>

<?php if($s3_name) { ?>
<table class="listing" cellpadding="3" nobr="true">
	<tr>
		<th colspan="4" class="bg_ccc">2b. Particulars of Additional Surety - Individual</th>
	</tr>
	<tr>
		<th>Name & Personal Id or Name of Firm & Incorporation No: </th>
		<td colspan="2"><?php echo $s3_name; ?></td>
		<td><?php echo $s3_uid; ?> <br /> <?php echo $s3_identification; ?></td>
	</tr>
	<tr>
		<th>Address & Email Id <br /><span class="normal">[Individual/Firm]</span></th>
		<td colspan="2"><?php echo strtoupper($s3_address); ?></td>
		<td><?php echo $s3_email; ?></td>
	</tr>
	<tr>
		<th>Director Name /ID <br /><span class="normal">[if Firm]</span></th>
		<td colspan="3"> - </td>
	</tr>
	<tr>
		<th>Nationality/DOB/Age <br /><span class="normal">[Individual/Director]</span></th>
		<td><?php echo $s3_nationality; ?></td>
		<td><?php echo $s3_dob; ?></td>
		<td><?php echo $s3_age; ?></td>
	</tr>
	<tr>
		<th>Loan Required: </th>
		<td colspan="3"><?php echo $ap_amount; ?></td>
	</tr>
	<tr>
		<th>Contact Nos. <br /><span class="normal">[Individual / Firm]</span>: </th>
		<td>HP: <?php echo $s3_hand_phone; ?></td>
		<td>Business: <?php echo $s3_work_phone; ?></td>
		<td>Home: <?php echo $s3_home_phone; ?></td>
	</tr>
</table>
<?php } ?>

<?php if($s4_name) { ?>
<table class="listing" cellpadding="3" nobr="true">
	<tr>
		<th colspan="4" class="bg_ccc">2c. Particulars of Additional Surety - Individual</th>
	</tr>
	<tr>
		<th>Name & Personal Id or Name of Firm & Incorporation No: </th>
		<td colspan="2"><?php echo $s4_name; ?></td>
		<td><?php echo $s4_uid; ?> <br /> <?php echo $s4_identification; ?></td>
	</tr>
	<tr>
		<th>Address & Email Id <br /><span class="normal">[Individual/Firm]</span></th>
		<td colspan="2"><?php echo strtoupper($s4_address); ?></td>
		<td><?php echo $s4_email; ?></td>
	</tr>
	<tr>
		<th>Director Name /ID <br /><span class="normal">[if Firm]</span></th>
		<td colspan="3"> - </td>
	</tr>
	<tr>
		<th>Nationality/DOB/Age <br /><span class="normal">[Individual/Director]</span></th>
		<td><?php echo $s4_nationality; ?></td>
		<td><?php echo $s4_dob; ?></td>
		<td><?php echo $s4_age; ?></td>
	</tr>
	<tr>
		<th>Loan Required: </th>
		<td colspan="3"><?php echo $ap_amount; ?></td>
	</tr>
	<tr>
		<th>Contact Nos. <br /><span class="normal">[Individual / Firm]</span>: </th>
		<td>HP: <?php echo $s4_hand_phone; ?></td>
		<td>Business: <?php echo $s4_work_phone; ?></td>
		<td>Home: <?php echo $s4_home_phone; ?></td>
	</tr>
</table>
<?php } ?>

<?php if($s3_name) { ?>
<pagebreak />
<?php } ?>

<table class="listing" cellpadding="3" style="page-break-after: always;">
	<tr>
		<th class="bg_ccc">3. Other Details</th>
	</tr>
	<tr>
		<td>a) Type of Loan: <strong><?php echo $ap_type; ?></strong> for <strong><?php echo $ap_purpose; ?></strong></td>
	</tr>
	<tr>
		<td>b) Details of Security[if any]: <?php echo $security_details; ?></td>
	</tr>
</table>
<div class="table_parent">
	<table class="listing" cellpadding="3" style="border: 0 none; margin-bottom: 0;">
		<tr>
			<th colspan="2" class="bg_ccc">4. Declaration</th>
		</tr>
		<tr>
			<td colspan="2" style="border-bottom: 0 none;">
				<p>
					I/We*<br /><br />declare that, at the time of this loan application, I/we am/are not bankrupt under the Bankruptcy Act (CAP. 20) and the above information given by me/us* are true to the best of my/our* knowledge.
				</p>
			</td>
		</tr>
	</table>
	<div class="signatures">
		<div class="half">
			<h4>Customer(s)</h4>
			<div class="half">
				<?php echo $b_sign_name; ?><br /><?php echo $b_uid; ?>
			</div>
			<div class="half">
				<?php echo $b_signature; ?>
				<?php echo $ap_date; ?>
			</div>
			<?php foreach($ab_name as $k=>$v) { ?>
				<div class="half">
					<?php echo $v; ?>
				</div>
				<div class="half">
					<br /><hr /><br /><?php echo $ap_date; ?>
				</div>
			<?php } ?>
			</div>
			<div class="half">
				<h4>Surety(ies)</h4>
				<div class="half">
					&nbsp;<?php echo $s_name; ?><br />
					<?php echo $s_uid; ?>
				</div>
				<div class="half">
					<?php echo $s_signature; ?>
					<?php echo $ap_date; ?>
				</div>
			<?php foreach($as_name as $k=>$v) { ?>
				<div class="half">
					<?php echo $v; ?>
				</div>
				<div class="half">
					<br /><hr /><br /><?php echo $ap_date; ?>
				</div>
			<?php } ?>
			<?php if($s3_name) { ?>
				<div class="half">
					<?php echo $s3_name; ?><br /><?php echo $s3_uid; ?>
				</div>
				<div class="half">
					<br /><hr /><br /><?php echo $ap_date; ?>
				</div>
			<?php } ?>
			<?php if($s3_name) { ?>
				<div class="half">
					<?php echo $s4_name; ?><br /><?php echo $s4_uid; ?>
				</div>
				<div class="half">
					<br /><hr /><br /><?php echo $ap_date; ?>
				</div>
			<?php } ?>
			</div>
	</div>
</div>