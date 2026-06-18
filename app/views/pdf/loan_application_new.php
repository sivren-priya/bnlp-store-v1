<style>
	body {font-size: 9pt;}
	
	p {padding: 0; margin: 0;}
	
	table {width: 100%; margin-bottom: 15px; page-break-inside: avoid;}
	table td {vertical-align: top;}
	table th {font-weight: bold; text-align: left;}

	.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse; margin-bottom: 0px;}
	.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000; _padding: 0; margin: 0;}
	.listing th {width: 200px;font-weight: bold;}
	.listing td {}
	
	.table_parent { border: 1px solid #000; page-break-inside: avoid;}
	.table_parent table {border: 0 none;}
	.table_parent table th, .table_parent table td {border-right: 0 none;}
	.signatures {padding: 10px; padding-top: 0;}

	h1 {text-align: center; font-size: 10pt; }
	h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 10px; padding-bottom: 10px; font-size: 10pt;}
	
	.bold {font-weight: bold;}
	.normal {font-weight: normal;}
	.underline {text-decoration: underline;}
	.align_center {text-align: center;}
	.align_left {text-align: left;}
	.align_right {text-align: right;}
	.bg_999 {background-color: #999;}
	.bg_aaa {background-color: #aaa;}
	.bg_ccc {background-color: #ccc;}
	
	.half {float: left; width: 50%; display:inline-block;}

	.space{padding: 5px;}
	hr {height: 1px; padding: 0; margin: 0;}

	textarea {width:70%; height:50px; float:right;}

	.risk-assessment td { border:1px solid #000; padding: 4px; }
	.risk-assessment { border-collapse:collapse;}
	
	.table_ratio3-1 {width: 100%; margin-bottom:0; padding-bottom:0;}
	.table_ratio3-1 .td2{width: 25%;}
	.td-box {padding-top:0px;}
</style>
<?php echo $contract_letter_head; ?>
<h1 class="subject">LOAN APPLICATION</h1>
<!-- <table cellpadding="0">
	<tr>
		<th>Application Date: <?php echo $ap_date; ?></th>
		<th>Account Number: <?php echo $account_number; ?></th>
	</tr>
</table> -->
<table class="listing" cellpadding="3">
	<tr>
		<th colspan="4" class="bg_ccc">1. Particulars of Customer(s) - Individual & Firm</th>
	</tr>
	<tr>
		<th>Name of Individual/Firm</th>
		<td><?php echo $b_name; ?></td>
		<th>Identification/Incorporation No.</th>
		<td><?php echo $b_uid; ?> <?php echo $b_identification; ?></td>
	</tr>
	<tr>
		<th>Director’s Name (if a Firm)</th>
		<td><?php echo $director_details; ?></td>
		<th>Director’s Identification No. (if a Firm)</th>
		<td><?php echo $bc_uid; ?></td>
	</tr>
	<tr>
		<th>Nationality (Individual/Director)</th>
		<td><?php echo $b_nationality; ?></td>
		<th>Postal Code</th>
		<td><?php echo $b_pincode; ?></td>
	</tr>
	<tr>
		<th>Contact No.</th>
		<td>Contact: <?php echo $b_hand_phone; ?><br>Home: <?php echo $b_home_phone; ?><br>Business: <?php echo $b_work_phone; ?></td>
		<th>Address</th>
		<td><?php echo strtoupper($b_address); ?></td>
	</tr>
	<tr>
		<th style="border-right: 0px;"> &nbsp; </th>
		<td> &nbsp; </td>
		<th>Email</th>
		<td><?php echo $b_email; ?></td>
	</tr>
	<tr>
		<th>Date of Birth/Date of Incorporation</th>
		<td><?php echo $b_dob; ?></td>
		<th>Age</th>
		<td><?php echo ($b_age) ? $b_age : '-'; ?></td>
	</tr>
	<tr>
		<th>Loan Required</th>
		<td colspan="3"><?php echo $ap_amount; ?></td>
	</tr>
	<?php if(get_option("enable_mlcb_integration")){?>
	<?php if($LonPro=='I' && strtotime($d_date) >= strtotime('2018-11-30')){?>
	<tr>
		<th>Month 1 Income</th>
		<td><?php echo $month_1_income; ?></td>
		<th>Month 2 Income</th>
		<td><?php echo $month_2_income; ?></td>
	</tr>
	<tr>
		<th>Month 3 Income</th>
		<td><?php echo $month_3_income; ?></td>
		<th>&nbsp;</th>
		<td>&nbsp;</td>
	</tr>
	<?php } ?>
	<?php } ?>
</table>

<?php if($b2_name) { ?>
<table class="listing" cellpadding="3">
	<tr>
		<th colspan="4" class="bg_ccc">1a. Particulars of Additional Customer - Individual</th>
	</tr>
	<tr>
		<th>Name of Individual/Firm</th>
		<td><?php echo $b2_name; ?></td>
		<th>Identification/Incorporation No.</th>
		<td><?php echo $b2_uid; ?> <?php echo $b2_identification; ?></td>
	</tr>
	<tr>
		<th>Director’s Name (if a Firm)</th>
		<td><?php echo $director_details; ?></td>
		<th>Director’s Identification No. (if a Firm)</th>
		<td><?php echo $bc_uid; ?></td>
	</tr>
	<tr>
		<th>Nationality (Individual/Director)</th>
		<td><?php echo $b2_nationality; ?></td>
		<th>Postal Code</th>
		<td><?php echo $b2_pincode; ?></td>
	</tr>
	<tr>
		<th>Contact No.</th>
		<td>HP: <?php echo $b2_hand_phone; ?><br>Home: <?php echo $b2_home_phone; ?><br>Business: <?php echo $b2_work_phone; ?></td>
		<th>Address</th>
		<td><?php echo strtoupper($b2_address); ?></td>
	</tr>
	<tr>
		<th style="border-right: 0px;"> &nbsp; </th>
		<td> &nbsp; </td>
		<th>Email</th>
		<td><?php echo $b2_email; ?></td>
	</tr>
	<tr>
		<th>Date of Birth</th>
		<td><?php echo $b2_dob; ?></td>
		<th>Age</th>
		<td><?php echo ($b2_age) ? $b2_age : '-'; ?></td>
	</tr>
	<tr>
		<th>Loan Required</th>
		<td colspan="3"><?php echo $ap_amount; ?></td>
	</tr>
</table>
<?php } ?>

<p><?php echo $corporate_borrower_text; ?></p>
<?php if($s_name) { ?>
<table class="listing" cellpadding="3" nobr="true">
	<tr>
		<th colspan="4" class="bg_ccc">2. Particulars of Surety(ies) - Individual & Firm</th>
	</tr>
	<tr>
		<th>Name of Individual/Firm</th>
		<td><?php echo $s_name; ?></td>
		<th>Identification/Incorporation No.</th>
		<td><?php echo $s_uid; ?> <?php echo $s_identification; ?></td>
	</tr>
	<tr>
		<th>Director’s Name (if a Firm)</th>
		<td> &nbsp; </td>
		<th>Director’s Identification No. (if a Firm)</th>
		<td></td>
	</tr>
	<tr>
		<th>Nationality (Individual/Director)</th>
		<td><?php echo $s_nationality; ?></td>
		<th>Postal Code</th>
		<td><?php echo $s_pincode; ?></td>
	</tr>
	<tr>
		<th>Contact No.</th>
		<td>HP: <?php echo $s_hand_phone; ?><br>Home: <?php echo $s_home_phone; ?><br>Business: <?php echo $s_work_phone; ?></td>
		<th>Address</th>
		<td><?php echo strtoupper($s_address); ?></td>
	</tr>
	<tr>
		<th style="border-right: 0px;"> &nbsp; </th>
		<td> &nbsp; </td>
		<th>Email</th>
		<td><?php echo $s_email; ?></td>
	</tr>
	<tr>
		<th>Date of Birth</th>
		<td><?php echo $s_dob; ?></td>
		<th>Age</th>
		<td><?php echo ($s_age) ? $s_age : '-'; ?></td>
	</tr>
	<tr>
		<th>Loan Required</th>
		<td colspan="3"><?php echo $ap_amount; ?></td>
	</tr>
</table>
<?php } ?>

<?php if($s2_name) { ?>
<table class="listing" cellpadding="3" nobr="true">
	<tr>
		<th colspan="4" class="bg_ccc">2a. Particulars of Additional Surety - Individual</th>
	</tr>
	<tr>
		<th>Name of Individual/Firm</th>
		<td><?php echo $s2_name; ?></td>
		<th>Identification/Incorporation No.</th>
		<td><?php echo $s2_uid; ?> <?php echo $s2_identification; ?></td>
	</tr>
	<tr>
		<th>Director’s Name (if a Firm)</th>
		<td> &nbsp; </td>
		<th>Director’s Identification No. (if a Firm)</th>
		<td></td>
	</tr>
	<tr>
		<th>Nationality (Individual/Director)</th>
		<td><?php echo $s2_nationality; ?></td>
		<th>Postal Code</th>
		<td><?php echo $s2_pincode; ?></td>
	</tr>
	<tr>
		<th>Contact No.</th>
		<td>HP: <?php echo $s2_hand_phone; ?><br>Home: <?php echo $s2_home_phone; ?><br>Business: <?php echo $s2_work_phone; ?></td>
		<th>Address</th>
		<td><?php echo strtoupper($s2_address); ?></td>
	</tr>
	<tr>
		<th style="border-right: 0px;"> &nbsp; </th>
		<td> &nbsp; </td>
		<th>Email</th>
		<td><?php echo $s2_email; ?></td>
	</tr>
	<tr>
		<th>Date of Birth</th>
		<td><?php echo $s2_dob; ?></td>
		<th>Age</th>
		<td><?php echo ($s2_age) ? $s2_age : '-'; ?></td>
	</tr>
	<tr>
		<th>Loan Required</th>
		<td colspan="3"><?php echo $ap_amount; ?></td>
	</tr>
</table>
<?php } ?>

<?php if($s3_name) { ?>
<table class="listing" cellpadding="3" nobr="true">
	<tr>
		<th colspan="4" class="bg_ccc">2b. Particulars of Additional Surety - Individual</th>
	</tr>
	<tr>
		<th>Name of Individual/Firm</th>
		<td><?php echo $s3_name; ?></td>
		<th>Identification/Incorporation No.</th>
		<td><?php echo $s3_uid; ?> <?php echo $s3_identification; ?></td>
	</tr>
	<tr>
		<th>Director’s Name (if a Firm)</th>
		<td> &nbsp; </td>
		<th>Director’s Identification No. (if a Firm)</th>
		<td></td>
	</tr>
	<tr>
		<th>Nationality (Individual/Director)</th>
		<td><?php echo $s3_nationality; ?></td>
		<th>Postal Code</th>
		<td><?php echo $s3_pincode; ?></td>
	</tr>
	<tr>
		<th>Contact No.</th>
		<td>HP: <?php echo $s3_hand_phone; ?><br>Home: <?php echo $s3_home_phone; ?><br>Business: <?php echo $s3_work_phone; ?></td>
		<th>Address</th>
		<td><?php echo strtoupper($s3_address); ?></td>
	</tr>
	<tr>
		<th style="border-right: 0px;"> &nbsp; </th>
		<td> &nbsp; </td>
		<th>Email</th>
		<td><?php echo $s3_email; ?></td>
	</tr>
	<tr>
		<th>Date of Birth</th>
		<td><?php echo $s3_dob; ?></td>
		<th>Age</th>
		<td><?php echo ($s3_age) ? $s3_age : '-'; ?></td>
	</tr>
	<tr>
		<th>Loan Required</th>
		<td colspan="3"><?php echo $ap_amount; ?></td>
	</tr>
</table>
<?php } ?>

<?php if($s4_name) { ?>
<table class="listing" cellpadding="3" nobr="true">
	<tr>
		<th colspan="4" class="bg_ccc">2c. Particulars of Additional Surety - Individual</th>
	</tr>
	<tr>
		<th>Name of Individual/Firm</th>
		<td><?php echo $s4_name; ?></td>
		<th>Identification/Incorporation No.</th>
		<td><?php echo $s4_uid; ?> <?php echo $s4_identification; ?></td>
	</tr>
	<tr>
		<th>Director’s Name (if a Firm)</th>
		<td> &nbsp; </td>
		<th>Director’s Identification No. (if a Firm)</th>
		<td></td>
	</tr>
	<tr>
		<th>Nationality (Individual/Director)</th>
		<td><?php echo $s4_nationality; ?></td>
		<th>Postal Code</th>
		<td><?php echo $s4_pincode; ?></td>
	</tr>
	<tr>
		<th>Contact No.</th>
		<td>HP: <?php echo $s4_hand_phone; ?><br>Home: <?php echo $s4_home_phone; ?><br>Business: <?php echo $s4_work_phone; ?></td>
		<th>Address</th>
		<td><?php echo strtoupper($s4_address); ?></td>
	</tr>
	<tr>
		<th style="border-right: 0px;"> &nbsp; </th>
		<td> &nbsp; </td>
		<th>Email</th>
		<td><?php echo $s4_email; ?></td>
	</tr>
	<tr>
		<th>Date of Birth</th>
		<td><?php echo $s4_dob; ?></td>
		<th>Age</th>
		<td><?php echo ($s4_age) ? $s4_age : '-'; ?></td>
	</tr>
	<tr>
		<th>Loan Required</th>
		<td colspan="3"><?php echo $ap_amount; ?></td>
	</tr>
</table>
<?php } ?>

<br>
<?php if(strtotime($d_date) >= strtotime('2018-11-30')){?>
<p><span style="font-weight:bold;">Loan Purpose:</span> <?php print $ap_purpose;?></p><br>
<?php } ?>
<p style="font-weight:bold;">Customer(s) & Surety(ies)</p>
 
<p>1. Is there any other individual or company (Beneficial Owner) that will benefit from the loan?</p> 
<table>
        <tr>
        	<td><input type="checkbox"/> YES (Please Explain)<br/><br/><input type="checkbox"/> NO</td>
        	<td class="td-box"><textarea></textarea></td>
        	<!-- <td><input type="text" class="mgt"/><br/>*If answer is yes - senior <br/>management approval /<br/> signature required above</td> -->
        </tr>
</table>

<p>2. Are you a politically-exposed person?</p>
<table>
        <tr>
        	<td><input type="checkbox"/> YES (Please Explain)<br/><br/><input type="checkbox"/> NO</td>
        	<td class="td-box"><textarea></textarea></td>
        </tr>
</table>

<table class="table_ratio3-1">
	<tr>
		<td class="td1">*If any of the above is answered YES, senior management approval is required</td>
		<td class="td2"><textarea width="300px" cols="5" rows="10"></textarea></td>
	</tr>
</table>
<table style="width:100%" style="border:none;">
<tbody>
<tr><td width="50%">

	<div class="half" style="border:1px solid red;display:block">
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
		</td>
		<td width="50%">
		<div class="half" style="display:block;">
		<?php if($has_sureties) { ?>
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
		<?php if($s4_name) { ?>
			<div class="half">
				<?php echo $s4_name; ?><br /><?php echo $s4_uid; ?>
			</div>
			<div class="half">
				<br /><hr /><br /><?php echo $ap_date; ?>
			</div>
		<?php } ?>
		<?php } ?>
		</div>
</td></tr>
<tr><td colspan="2" >
<?php if(!get_option("disable_cdd_risk_assessment")) { ?>
	        <!-- <h2>OFFICIAL USE</h2> -->
	        <h1 class="subject" style="margin-top:0px">OFFICIAL USE</h1>
				<table class="risk-assessment" width="800">
				<tr>
					<td width="20%" style="text-align: center; vertical-align: middle;"><b>PMFT Risk Assessment</b></td>
					<td width="30%"><b>Low / Medium / High</b></td>
					<td width="50%" rowspan="2" style="height:290px;"><b>Remarks:</b></td>
				</tr>
				<tr>
					<td style="text-align: center; vertical-align: middle;">How does the borrower/surety support<br>his loan repayment/source of fund?</td>
					<td>Salary / Bonus / Additional Jobs / Overtime / Family support / Business Income / Other Sources of Income </td>
				</tr>
                </table>
	       <?php } ?>
		   </td></tr>
		   </tbody>
</table>		   