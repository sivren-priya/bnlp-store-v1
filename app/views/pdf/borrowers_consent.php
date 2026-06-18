
<?php 
		$_waiver_list = get_option('waiver_form_content');
		$_waiver_list = explode(PHP_EOL, $_waiver_list);
		if(count($_waiver_list)) {
			//array_unshift($_waiver_list, "SME Commercial Credit Bureau<br>(SMECB)");
			$_waiver_list_html = "<table style='width:100%'>";
			for($i = 0; $i <= count($_waiver_list); $i = $i + 2) {
				$_waiver_list_html .= "<tr>";
				$_waiver_list_html .= ($_waiver_list[$i]) ? "<td style='width:3.3%;padding-top:5px;'><span class='_disc'></span></td><td style='width:30%'>{$_waiver_list[$i]}</td>" : "<td style='width:3.3%;padding-top:5px;'></td><td style='width:30%'></td>";
				$_waiver_list_html .= ($_waiver_list[$i+1]) ? "<td style='width:3.3%;padding-top:5px;'><span class='_disc'></span></td><td style='width:30%'>{$_waiver_list[$i+1]}</td>" : "<td style='width:3.3%;padding-top:5px;'></td><td style='width:30%'></td>";
				//$_waiver_list_html .= ($_waiver_list[$i+2]) ? "<td style='width:3.3%;padding-top:5px;'><span class='_disc'>●</span></td><td style='width:30%'>{$_waiver_list[$i+2]}</td>" : "<td style='width:3.3%;padding-top:5px;'></td><td style='width:30%'></td>";
				$_waiver_list_html .= "</tr>";
			}
			$_waiver_list_html .= "</table>";
			$_waiver_list = $_waiver_list_html;
		}
		else {
			$_waiver_list = "";
		}
		//$_waiver_list = "";
		$html = "
			<!-- <h1>$lender_name</h1> -->
			<style>
			._disc{font-size:7px;}
			</style>
			<!--<div style=\"text-align: center;padding-top:5px;\">Financial Services</div>-->
			
			<div style=\"text-align: center;\">
				<strong>CONSENT FOR RELEASE OF INFORMATION</strong>
			</div>
			<div>
				<!--I, <strong>$borrower</strong>, (Identity Card/ Passport Number / Fin No.) <strong>$uid</strong>, hereby consent and authorize $lender_name to release all or some of my <strong>Personal details and Loan details / Contract details</strong> to the following company / organization or parties . -->
				<!-- I hereby consent and authorize <b>$lender_name (the &ldquo;Company&rdquo;)</b> to release all or some of my <b>personal/loan/contract</b> details to the following company/organization or parties: -->
				I hereby consent and authorize <b>$lender_name (the &ldquo;Company&rdquo;)</b> to release all or some of my personal/loan/contract details, as a borrower and/or a guarantor to the following company/organization or parties:
			</div>
			<!--<div>
				$list
			</div>-->
			<div>
				$_waiver_list
			</div>
			<div>
				<!--For the purpose of collating such information for credit management, assessment purposes and debts recovery, which information are accessible by subscribers to the above-mentioned parties. I am informed and understand that <strong>$lender_name</strong> is a contributor and subscriber of information with the above-mentioned parties.-->
				<!-- For the purpose of collating such information for credit management, assessment purpose and debt recovery, which information are accessible by subscribers to the above-mentioned parties. I am informed and understand that <b>$lender_name</b> is a contributor and subscriber of information with the above-mentioned parties. -->
				To collect, store, use, combine and disclose such information for the purpose of credit management (including generating credit bureau reports), assessment purpose, debt recovery and creating research reports and analysis, which information are accessible by members and/or subscribers to the above-mentioned parties. I am informed and understand that the company is a contributor and subscriber of information with the above-mentioned parties. 
			</div>
			<div>
				<!--In this connection, my personal and loan information shall include inter alia, my personal particulars including name, identity card , passport number or Fin. No., home address, income, assets, liabilities, loan amount, interest rate, loan disbursement date, tenure of loan, loan servicing history.-->
				<!-- In this connection, my personal/loan/contract details shall include inter alia, my personal particulars including name, identity card/passport/FIN number, home address, income, assets, liabilities, loan amount, interest rate, loan disbursement date, tenure of loan and loan-servicing history. -->
				In this connection, my personal/loan/contract details shall include inter alia, my personal particulars including name, identity card/passport/FIN number, nationality, date of birth, contact details, home address, income, assets, liabilities, loan amount, interest rate, loan disbursement date, tenure of loan and loan-servicing history. 
			</div>
			<div>
				<!--Agree to disclose true copies of my income or financial substantiation documents and/or other documents as may be required by the company, which documents shall thereby become and remain the company's properties;-->
				<!-- I agree to disclose true copies of my income or financial substantiation documents and/or other documents as may be required by the company, which documents shall thereby become and remain the company’s properties; -->
				I agree to disclose true copies of my income or financial substantiation documents and/or other documents as may be required by the company, which documents shall thereby become and remain the company’s properties; 
			</div>
			<div>
				<!--* Authorise the company to conduct credit checks and verify information given in this application with the above companies / organizations or parties without prior reference to me;-->
				<!-- I authorise the company to conduct credit checks and verify information given in this application with the above companies/organizations or parties without prior reference to me; -->
				I authorise the company to conduct credit checks and verify information given in this application with the above companies/organizations or parties without prior reference to me; 
			</div>
			<div>
				<!--* Expressly permit and authorise the company and the company's officers to disclose, reveal and divulge any and all information and particulars relating to and in connection with me, any and all of my accounts with the company (whether held alone or jointly), any transactions or dealings between me and the company, this application and/or any facilities granted to me to the above companies / organizations or parties at any time and from time to time, including, but not limited to any of my guarantor or surety, any person who is jointly or jointly and severally liable or indebted to the company with me and any governmental agencies and authorities in Singapore;-->
				<!-- I expressly permit and authorise the company and the company’s officers to disclose, reveal and divulge any and all information and particulars relating to and in connection with me, any and all of my accounts with the company, any transactions or dealings between me and the company, this application and/or any facilities granted to me to the above companies/organizations or parties at any time and from time to time, including any governmental agencies and authorities in Singapore. -->
				I expressly permit and authorise the company and the company’s officers to disclose, reveal and divulge any and all information and particulars relating to and in connection with me, any and all of my accounts with the company, any transactions or dealings between me and the company, this application and/or any facilities granted to me to the above companies/organizations or parties at any time and from time to time, including any governmental agencies and authorities in Singapore.
			</div>
			<!--<div>
				I, the undersigned, hereby confirm that <strong>I have read and it was clearly explained to me in English/Chinese/Malay/Tamil</strong> and I understood of the above.
				For any further clarifications or changes to the data provided by you and the purpose that will be used for, you may contact our Data Protection Officer at 97531246.
			</div>-->
			<br />
			<!--<div>
				Signature - $date: ".get_signature("b1", "_________________________________________")."
			</div>
			<div>
				Name of Signatory: <strong>$borrower</strong><br>
				Incorporation No./Identity Card/ Passport Number/Fin No.: <strong>$uid</strong>
			</div>-->";
		if($borrower2 && false)
		{
			$html .= "
				<div>
					Signature - $date: ".get_signature("b2", "_________________________________________")."
				</div>
				<div>
					Name of Signatory: <strong>$borrower2</strong><br>
					Incorporation No./Identity Card/ Passport Number/Fin No.: <strong>$borrower2_uid</strong>
				</div>";
		}
			
		$html .= "
			<div>
				<!-- <strong>For any further clarifications or changes for the data provided by you and the purposes that it will be used for, you may contact $data_protection_officer at $service_phone</strong> -->
				     <strong>For any further clarifications or changes for the data provided by you and the purposes that it will be used for, you may contact $data_protection_officer at $service_phone.</strong>
			</div>
		";
		
		//$data['eal'] = everything_about_loan($id);
		//$html .= '<br>' . $this->load->view("pdf/borrowers_sureties_signature", $data, true);
			
print $html;
?>
<br />








<table class="blank signature">
	<tr>
		<th class="underline">Customer(s)</th>
		<th class="underline"><?php if($eal['has_sureties']) { ?>Surety(ies)<?php } ?></th>
	</tr>
	<tr>
		<td>
			<?php if($borrower_uid && $LonCon=='Yes') { ?>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php //echo $b_sign_name; ?><?php echo $borrower; ?><br /><?php echo $borrower_uid; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $date; ?></td>
				</tr>
			</table>
			<?php } ?>
			<?php if($a2_uid && $a2_LonCon=='Yes') { ?>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php echo $a2; ?><br /><?php echo $a2_uid; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $date; ?></td>
				</tr>
			</table>
			<?php } ?>
			
			<?php if($a3_uid && $a3_LonCon=='Yes') { ?>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php echo $a3; ?><br /><?php echo $a3_uid; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $date; ?></td>
				</tr>
			</table>
			<?php } ?>
			
			<?php if($a4_uid && $a4_LonCon=='Yes') { ?>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php echo $a4; ?><br /><?php echo $a4_uid; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $date; ?></td>
				</tr>
			</table>
			<?php } ?>
			
			<?php if($a5_uid && $a5_LonCon=='Yes') { ?>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php echo $a5; ?><br /><?php echo $a5_uid; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $date; ?></td>
				</tr>
			</table>
			<?php } ?>
			
			
		</td>
		<td>
			<?php if($eal['has_sureties']) { ?>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php //echo $s_name; ?><?php echo $eal['surety']; ?><br /><?php echo $eal['s_uid']; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $date; ?></td>
				</tr>
			</table>
			
			<?php if($eal['surety2']) { ?>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php echo $eal['surety2']; ?><br /><?php echo $eal['s2_uid']; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $date; ?></td>
				</tr>
			</table>
			<?php } ?>
			
			<?php foreach($as_name as $as) { ?>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php echo $as['name']; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $date; ?></td>
				</tr>
			</table>
			<?php } ?>
			<?php if($eal['s3_name']) { ?>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php echo $eal['s3_name']; ?><br /><?php echo $eal['s3_uid']; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $date; ?></td>
				</tr>
			</table>
			<?php } ?>
			<?php if($eal['s4_name']) { ?>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php echo $eal['s4_name']; ?><br /><?php echo $eal['s4_uid']; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $date; ?></td>
				</tr>
			</table>
			<?php } ?>
			<?php } ?>
		</td>
	</tr>
</table>
<?php if(!$show_page) { ?><setpagefooter value="off"></setpagefooter><?php } ?>











<?php 
/*
<h1><?php echo $lender_name?></h1>
<div style=\"text-align: center;padding-top:5px;\">Financial Services</div>
<div style=\"text-align: center;\">
	<strong>BORROWER’S CONSENT FOR RELEASE OF INFORMATION</strong>
</div>
<div>
	I, <strong><?php echo $borrower ?></strong>, (Identity Card/ Passport Number/ Fin No./ Unique Entity Number) <strong><?php echo $borrower_uid ?></strong>, hereby consent and authorize <?php echo $lender_name?> to release all or some of my <strong>Personal details and Loan details / Contract details</strong> to the following company / organization or parties . 
</div>
<div>
	<?php echo $list ?>
</div>
<div>
	For the purpose of collating such information for credit management, assessment purposes and debts recovery, which information are accessible by subscribers to the above-mentioned parties. I am informed and understand that <strong><?php echo $lender_name?></strong> is a contributor and subscriber of information with the above-mentioned parties.
</div>
<div>
	In this connection, my personal and loan information shall include inter alia, my personal particulars including name, identity card , passport number or Fin. No., home address, income, assets, liabilities, loan amount, interest rate, loan disbursement date, tenure of loan, loan servicing history.
</div>
<div>
	Agree to disclose true copies of my income or financial substantiation documents and/or other documents as may be required by the company, which documents shall thereby become and remain the company's properties;
</div>
<div>
	* Authorise the company to conduct credit checks and verify information given in this application with the above companies / organizations or parties without prior reference to me;
</div>
<div>
	* Expressly permit and authorise the company and the company's officers to disclose, reveal and divulge any and all information and particulars relating to and in connection with me, any and all of my accounts with the company (whether held alone or jointly), any transactions or dealings between me and the company, this application and/or any facilities granted to me to the above companies / organizations or parties at any time and from time to time, including, but not limited to any of my guarantor or surety, any person who is jointly or jointly and severally liable or indebted to the company with me and any governmental agencies and authorities in Singapore;
</div>
<div>
	I, the undersigned, hereby confirm that <strong>I have read and it was clearly explained to me in English/Chinese/Malay/Tamil</strong> and I understood of the above.
</div>
<br /><br />
<div>
	Signature - <?php echo $date?>: _________________________________________<br />
	Name of Signatory: <strong><?php echo $borrower?></strong><br />
	Incorporation No./Identity Card/ Passport Number/Fin No.: <strong><?php echo $borrower_uid ?></strong>
</div>
<?php if($a2_uid) { ?>
<div>
	Signature - <?php echo $date?>: _________________________________________<br />
	Name of Signatory: <strong><?php echo $a2?></strong><br />
	Incorporation No./Identity Card/ Passport Number/Fin No.: <strong><?php echo $a2_uid ?></strong>
</div>
<?php } ?>
<?php if($a3_uid) { ?>
<div>
	Signature - <?php echo $date?>: _________________________________________<br />
	Name of Signatory: <strong><?php echo $a3?></strong><br />
	Incorporation No./Identity Card/ Passport Number/Fin No.: <strong><?php echo $a3_uid ?></strong>
</div>
<?php } ?>
<div>
	<strong>For any further clarifications or changes for the data provided by you and the purposes that it will be used for, you may contact <?php echo $data_protection_officer?> at <?php echo $service_phone; ?></strong>
</div>
*/
?>