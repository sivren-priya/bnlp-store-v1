<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
		@page {
  size: A4;
  margin: 0;
}
			* {font-size: 10pt; margin: 0; padding: 0;}

			.header {text-align: center;}
			#footer {font-size: 8pt;text-align: center;}
			h1 {font-size: 14pt;}
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 8px; padding-bottom: 8px; font-size: 13pt; text-align: center;}
		
			.box {border-collapse:collapse;}
			.b18 {width: 396px;}
			.b12 {width: 264px;}
			.box th, .box td {border: 1px solid #000; margin: 0; height: 20px; text-align: center; font-weight: bold;}
			.box td {width: 20px;}
			.giro-info td{width: 50%; padding-bottom: 2px; padding-top: 0px;}
			.giro-part2 {margin-bottom: 1px;}
			.giro-info {margin-bottom: 5px;}
			.giro-list {margin-top: 5px; margin-bottom: 15px;}
			.giro-amendments {margin-bottom: 0px; margin-top: 5px; padding-bottom: 20px;}
			.giro-bo-reference-no {margin-bottom: 25px;}
			
			.giro-sign-part {width: 100%; margin-bottom: 0px; padding-bottom: 0px;}
			.giro-sign-part-col1 {width: 43%;}
			.giro-sign-part-col2 {width: 57%;}
			
			p {font-size: 10pt;}
			.giro-billing-org, .giro-reasons-header {margin-top: 5px; margin-bottom: 15px;}
			.giro-approve-auth {margin-top: 5px; margin-bottom: 15px;}
			.giro-reasons-table {margin-top: 5px; margin-bottom: 15px;}

			
		</style>

		
	</head>
	<body>

		

		<table>
			<tr><td align="center"><strong><?php echo get_option("lender_name");?></strong></td></tr>
			<tr>
			<td align="center"><?php echo get_option("address1");?></td>
			</tr>

			<tr>
			<td align="center"><strong>Tel: </strong><?php echo get_option("service_phone");?>
				<strong>Email: </strong><?php echo get_option("email");?>
			</td>
			</tr>

		</table>

		<center style="font-size:15px;font-weight:bold;margin-left:200px;;">INTERBANK GIRO APPLICATION FORM</center>
		<div align="center" style="">
		<strong>PART 1:  FOR APPLICANT'S COMPLETION</strong> 
		(Fill in the spaces indicated with a &#10004; )
		</div>

		<table cellspacing="0" cellpadding="0">

			<tr>
			<td align="left" >Date: </td>
			<td style="width:100px;">&nbsp;</td>
			<td align="left" >Name of Billing Organisation ("BO");</td>
			</tr>
			

			<tr>
			<td align="left" style="border-bottom:1px solid; width:200px;">&#10004;
			<?php //echo $date; ?></td>
			<td style="width:100px;">&nbsp;</td>
			<td align="left" style="border-bottom:1px solid; width:100px;">&#10004; 
			<?php echo $lender; ?></td>
			</tr>

			<tr>
				<td align="left" >To: Name of Bank</td>
				<td style="width:100px;">&nbsp;</td>
				<td align="left">Billing Organisation's Customer's Name:</td>
			</tr>

			

			<tr>
			<td align="left" style="border-bottom:1px solid; width:130px;">&#10004;
			<?php echo $giro_bank; ?></td>
			<td style="width:100px;">&nbsp;</td>
			<td align="left" style="border-bottom:1px solid; width:100px;">
			&#10004; <?php echo $borrower; ?></td>
			</tr>

			<tr>
				<td align="left" valign="bottom">Branch</td>
				<td style="width:100px;">&nbsp;</td>
				<td align="left">Billing Organisation's Customer's <br>NRIC/Passport Number</td>
			</tr>


			<tr>
			<td align="left" style="border-bottom:1px solid; width:130px;">&#10004; 
			<?php echo $giro_branch; ?>
			</td>
			<td style="width:100px;">&nbsp;</td>
			<td align="left" style="border-bottom:1px solid; width:100px;">&#10004;
			<?php echo $b1_uid; ?></td>
			</tr>

			<tr>
				<td align="left" >Payment Limit: <br>
				<p style="font-size:12px;">
					(Maximum amount to be deducted per transaction): 
					<sup><strong style="vertical-align: text-top;">Note</strong></sup>
				</p></td>
				<td style="width:100px;">&nbsp;</td>
				<td align="left" valign="bottom">
					Expiry date of this authorisation: 
					<sup><strong style="vertical-align: text-top;">Note</strong></sup>
				</td>
			</tr>
			
			
			<tr>
			<td align="left" style="border-bottom:1px solid; width:200px;">&#10004;</td>
			<td style="width:100px;">&nbsp;</td>
			<td align="left" style="border-bottom:1px solid; width:100px;">&#10004;</td>
			</tr>
			
			

		</table>

		<ol type="A">
  <li>I/We hereby instruct you to process the BO's instructions to debit my/our account.</li>
  <li>You are entitled to reject the BO's debit instruction if my/our account does not have sufficient funds and charge me/us a fee for this. You may also at your discretion allow the debit even if this results in an overdraft on the account and impose charges accordingly.</li>
  <li>This authorization will remain in force until terminated by your written notice sent to my/our address last known to you or upon receipt of my/our written revocation through the BO.</li>
  <li>It is the BO's responsibility to inform banks upon the expiry of this authorisation and to ensure no deductions are made thereafter.<br>
  <sup>Note:</sup> BO's should print and make clear whether this option is applicable or available to their customers.
  </li>
</ol>
		
		<table class="blank giro-sign-part" >
			<tr>
				<td style="border-bottom:1px solid;" width="48%" >
					Name(s) of Bank Account Holder(s)<br />
					
					&#10004; &nbsp;&nbsp;<?php if($borrower) { echo $borrower; } ?>
					
				</td>
				<td width="4%">&nbsp;</td>
				<td style="border-bottom:1px solid;" width="48%">
					My/Our Contact (Tel/H/P) Number(s)<br />
					&#10004; &nbsp;&nbsp;<?php //if(implode(" / ", $b1_phones)) { echo  implode(" / ", $b1_phones) ; } ?>
					
				</td>
			</tr>
			<tr>
			<!--
				<td style="border-bottom:1px solid;" width="48%" valign="bottom">
					NRIC No./Passport No. of Bank Account Holder(s)<br />
					&#10004; &nbsp;&nbsp;<?php if($b1_uid) { echo  $b1_uid ; } ?>
				</td>
				-->
				<td style="border-bottom:1px solid;" width="48%">
					My/Our Bank Account Number<br />
					&#10004; &nbsp;&nbsp;<?php if($giro_account_number) { echo  $giro_account_number ; } ?><?php //if($b1_bank_account_number) { echo  $b1_bank_account_number ; } ?>
					
				</td>
				
				<td width="4%">&nbsp;</td>
				<td width="48%" valign="bottom">
					My/Our Company Stamp/Signature(s)/Thumbprint(s)<br />
					(For Thumbprints, please go to the bank branch with your identification.)
					
				</td>
			</tr>
			
			<tr>
				<td  width="48%">&nbsp;
					<!--
					My/Our Bank Account Number<br />
					&#10004; &nbsp;&nbsp;<?php //if($giro_account_number) { echo  $giro_account_number ; } ?><?php if($b1_bank_account_number) { echo  $b1_bank_account_number ; } ?>
					-->
				</td>
				<td width="4%">&nbsp;</td>
				<td width="48%">
					
					&#10004;_________________________________________________<br />
					&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; (As in Bank's records)</span>
				</td>
			</tr>
			
		</table>
		<!--
		<p >Amendments made on the form must be countersigned by the bank account holder. Use of correction fluid/tape is not allowed.</p>
		-->
		<center style="font-size:15px;font-weight:bold;margin-left:200px;;">Part 2: FOR BILLING ORGANISATION'S COMPLETION</center>
		<table width="100%" cellspacing="0" cellpadding="0">
		<tr style="padding:0px;">
			<td width="60%">
				<table class="giro-part2 box b18">
					<tr>
						<th colspan="4">Bank</th>
						<th colspan="3">Branch</th>
						<th colspan="11">Billing Organisation's Account Number</th>
					</tr>
					<tr>
						<td><?php echo $lender_giro_bank[0]; ?></td>
						<td><?php echo $lender_giro_bank[1]; ?></td>
						<td><?php echo $lender_giro_bank[2]; ?></td>
						<td><?php echo $lender_giro_bank[3]; ?></td>
					
						<td><?php echo $lender_giro_branch[0]; ?></td>
						<td><?php echo $lender_giro_branch[1]; ?></td>
						<td><?php echo $lender_giro_branch[2]; ?></td>
					
						<td><?php echo $lender_giro_account_number[0]; ?></td>
						<td><?php echo $lender_giro_account_number[1]; ?></td>
						<td><?php echo $lender_giro_account_number[2]; ?></td>
						<td><?php echo $lender_giro_account_number[3]; ?></td>
						<td><?php echo $lender_giro_account_number[4]; ?></td>
						<td><?php echo $lender_giro_account_number[5]; ?></td>
						<td><?php echo $lender_giro_account_number[6]; ?></td>
						<td><?php echo $lender_giro_account_number[7]; ?></td>
						<td><?php echo $lender_giro_account_number[8]; ?></td>
						<td><?php echo $lender_giro_account_number[9]; ?></td>
						<td><?php echo $lender_giro_account_number[10]; ?></td>
					</tr>
				</table>
				<table class="giro-part2 box b18">
					<tr>
						<th colspan="4">Bank</th>
						<th colspan="3">Branch</th>
						<th colspan="11">Billing Organisation's Customer Account Number</th>
					</tr>
					<tr>
						<td><?php echo $giro_bank_code[0]; ?></td>
						<td><?php echo $giro_bank_code[1]; ?></td>
						<td><?php echo $giro_bank_code[2]; ?></td>
						<td><?php echo $giro_bank_code[3]; ?></td>

						<td><?php echo $giro_branch[0]; ?></td>
						<td><?php echo $giro_branch[1]; ?></td>
						<td><?php echo $giro_branch[2]; ?></td>
						
						
						<td><?php echo $giro_account_number[0]; ?></td>
						<td><?php echo $giro_account_number[1]; ?></td>
						<td><?php echo $giro_account_number[2]; ?></td>
						<td><?php echo $giro_account_number[3]; ?></td>
						<td><?php echo $giro_account_number[4]; ?></td>
						<td><?php echo $giro_account_number[5]; ?></td>
						<td><?php echo $giro_account_number[6]; ?></td>
						<td><?php echo $giro_account_number[7]; ?></td>
						<td><?php echo $giro_account_number[8]; ?></td>
						<td><?php echo $giro_account_number[9]; ?></td>
						<td><?php echo $giro_account_number[10]; ?></td>
					</tr>
				</table>
			
			</td>
			<td width="40%" align="right">
				<table class="giro-part2 box b12 giro-bo-reference-no">
					<tr>
						<th colspan="12">Billing Organisation's Customer Reference Number</th>
					</tr>
					<tr>
						<td><?php echo $b1_uid[0]; ?></td>
						<td><?php echo $b1_uid[1]; ?></td>
						<td><?php echo $b1_uid[2]; ?></td>
						<td><?php echo $b1_uid[3]; ?></td>
						<td><?php echo $b1_uid[4]; ?></td>
						<td><?php echo $b1_uid[5]; ?></td>
						<td><?php echo $b1_uid[6]; ?></td>
						<td><?php echo $b1_uid[7]; ?></td>
						<td><?php echo $b1_uid[8]; ?></td>
						<td><?php echo $b1_uid[9]; ?></td>
						<td><?php echo $b1_uid[10]; ?></td>
						<td><?php echo $b1_uid[11]; ?></td>
					</tr>
				</table>
			
			</td>
		</TR>
		</table>
		
		
		<center style="font-size:15px;font-weight:bold;margin-left:200px;margin-top:-10px;">Part 3: FOR BANK'S COMPLETION</center>
		<p class="giro-billing-org">To: <?php echo get_option("lender_name");?></p>
		<p class="giro-reasons-header">This Application is hereby REJECTED(please tick) for the following reason(s):</p>
		<table class="giro-reasons-table">
			<tr>
				<td>
					
					[ ] Signature/Thumbprint<sup>#</sup> differs from Bank records<br />
					[ ] Signature/Thumbprint<sup>#</sup> incomplete/unclear<sup>#</sup><br />
					[ ] Account operated by signature/thumbprint<sup>#</sup><br />
				</td>
				<td>
					[ ] Wrong account number<br />
					[ ] Ammendments not countersigned by customer/BO<br />
					[ ] Others ________________________________<br />
				</td>
			</tr>
		</table>
		<table class="blank giro-approve-auth">
			<tr>
				<td>
				______________________________
				<br />
				Name of approving officer
				</td>
				<td>
				______________________________
				<br />
				Authorised signature
				</td>
				<td>
				______________________________
				<br />
				Date
				</td>
			</tr>
		</table>
		
		<label> * For thumbprints please go to the branch with your identification</label>
		<label align="center"> # Please delete where applicable<label/>
		
	</body>
</html>