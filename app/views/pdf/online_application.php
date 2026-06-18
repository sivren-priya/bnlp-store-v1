<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			body{font-size: 9pt; font-family: arial, helvetica, georgia;}
			#title{margin-bottom:0px;float:left;padding:5px;width:300px;font-weight:bold;}
			#loan_amount, #csource{width:260px;float:right;border-top:1px solid #000;border-left:1px solid #000;border-right:1px solid #000;padding:5px;margin-bottom:0px;}
			#csource{width:100px;border-right:0px;}
			#htitle{margin:0px;padding:0px;}

			table {width: 100%;}
			table td, table th {vertical-align: top;text-align: left;}

			.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;margin:0px;}
			.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000; font-size: 12px;width:12.5%;}
			.listing th {text-align: center;font-weight: bold;background-color:#DDDAD1;color:#fff;}
			.listing th.black{background-color:#000;color:#fff;}
		
			h1 {text-align: center; font-size: 10pt; text-decoration: none;}
			h2 {font-size: 11pt;}
			.abs{vertical-align:bottom;bottom:-1em;}
	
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
			.listing .no_bline{border-bottom:0px none;}
			h1{font-size:20pt;}

			.cdd{
				border:1px solid #000;
				border-collapse: collapse;;
			}
input[type="checkbox"]{
  width: 50px; /*Desired width*/
  height: 50px; /*Desired height*/
}			
.checkbox{
  width: 50px; /*Desired width*/
  height: 50px; /*Desired height*/
}	

	</style>
	</head>
	<body>
		<h1><?php echo get_option("lender_name"); ?></h1>
		<div id="htitle" style="">
			<div style="padding-left:5px;">Date: <?php echo $date?></div>
			<div id="title">LOAN APPLICATION FORM</div>
			<div id="loan_amount">Loan Amount: <?php echo $amount?></div>
			<div id="csource">Source: <?php echo $customer_source?></div>
		</div>


		<table class="listing" cellpadding="7">
			<tr>
				<th colspan="8" class="black">PERSONAL PARTICULARS</th>
			</tr>
			<tr>
				<td colspan="4" rowspan="2" style="width: 200px;">Fullname: <?php echo $borrower?></td>
				<td colspan="4">Gender: <?php echo $b_gender?></td>
			</tr>
			<tr>
				<td colspan="4">Date of Birth: <?php echo $b_dob?></td>
			</tr>
			<tr>
				<td colspan="4">Nationality: <?php echo $b_citizenship?></td>
				<td colspan="4">NRIC/Passport No: <?php echo $b_uid; ?></td>
			</tr>
			<tr>
				<td colspan="4">Email: <?php echo $b_email?></td>
				<td colspan="4">Marital Status: <?php echo $b_marital_status?></td>
			</tr>
			<tr>
				<td colspan="4">Bank Account No: <?php echo $b_bank_account_number?></td>
				<td colspan="2">Position(Others): <?php echo $b_designation?></td>
				<td colspan="2">Mobile No: <?php echo $b_hand_phone?></td>
			</tr>
			<tr>
				
				<td colspan="4">Latest Month Income: <?php echo $monthly_income1; ?></td>
				<td colspan="4">2nd Latest Month Income: <?php echo $monthly_income2; ?></td>
			</tr>
			<tr>
				<td colspan="8">3rd Latest Month Income: <?php echo $monthly_income3; ?></td>

				<!--<td colspan="4">Annual Income: <?php echo $b_annual_income?></td> -->
			</tr>
			
			<tr>
				<th colspan="8">RESIDENCE</th>
			</tr>
			<tr>
				<td colspan="8">Home Address: <?php echo $b_home_address?></td>
			</tr>
			<tr>
				<td colspan="4" rowspan="2">Home Status: <?php echo $b_home_status?></td>
				<td colspan="4">Home Tel No: <?php echo $b_home_phone?></td>
			</tr>
			<tr>
				<td colspan="4">Family Mobile No: <?php echo $b_hand_phone?></td>
			</tr>

			<tr>
				<th colspan="8">OFFICE</th>
			</tr>
			<tr>
				
				<td colspan="8">Head Office:</td>
				
			</tr>
			<tr>
				<td colspan="1">Current Employer:</td>
				<td colspan="4"><?php echo $b_company; ?></td>
				<td colspan="3">Site:</td>
			</tr>
			<tr>
				<td colspan="1">Address:</td>
				<td colspan="4"><?php echo $b_address2; ?></td>
				<td colspan="3">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="1">Tel:</td>
				<td colspan="4"><?php echo $b_work_phone; ?></td>
				<td colspan="3">&nbsp;</td>
			</tr>
		</table>


		<table class="listing" cellpadding="7">
			<tr>
				<th colspan="8" class="black">SURETY DETAILS</th>
			</tr>
			<tr>
				<td colspan="4" rowspan="2">Fullname: <?php echo $surety?></td>
				<td colspan="4">Gender: <?php echo $s_gender?></td>
			</tr>
			<tr>
				<td colspan="4">Date of Birth: <?php echo $s_dob?></td>
			</tr>
			<tr>
				<td colspan="4" style="width:150px;">Nationality: <?php echo $s_citizenship?></td>
				<td colspan="4">NRIC/Passport No: <?php echo $s_uid?></td>
			</tr>
			<tr>
				<td colspan="4">Email: <?php echo $s_email?></td>
				<td colspan="4">Marital Status: <?php echo $s_marital_status?></td>
			</tr>
			<tr>
				<td colspan="4">Bank Account No: <?php echo $s_bank_account_number?></td>
				<td colspan="2">Position: <?php echo $s_designation?></td>
				<td colspan="2">Mobile No: <?php echo $s_hand_phone?></td>
			</tr>
			<!--<tr>
				<td colspan="6">&nbsp;</td>
				<td colspan="2"><!--Annual Income: <?php echo $s_annual_income?> </td>
			</tr> -->
			
			<tr>
				<th colspan="8">RESIDENCE</th>
			</tr>
			<tr>
				<td colspan="8">Home Address: <?php echo $s_home_address?></td>
			</tr>
			<tr>
				<td colspan="4" rowspan="2">Home Status: <?php echo $s_home_status?></td>
				<td colspan="4">Home Tel No: <?php echo $s_home_phone?></td>
			</tr>
			<tr>
				<td colspan="4">Family Mobile No: <?php echo $s_hand_phone?></td>
			</tr>

			<tr>
				<th colspan="8">OFFICE</th>
			</tr>
			<tr>
				<td colspan="8">Head Office:</td>
			</tr>
			<tr>
				<td colspan="1">Current Employer:</td>
				<td colspan="4">&nbsp;</td>
				<td colspan="3">Site:</td>
			</tr>
			<tr>
				<td colspan="1">Address:</td>
				<td colspan="4">&nbsp;</td>
				<td colspan="3">&nbsp;</td>
			</tr>
			<tr>
				<td colspan="1">Tel:</td>
				<td colspan="4">&nbsp;</td>
				<td colspan="3">&nbsp;</td>
			</tr>
		</table>
		<br><br>
		<table class="listing" cellpadding="7">
			<tr>
				<th colspan="8" class="black">OTHER DETAILS</th>
			</tr>
			<tr>
				<td colspan="4">References: </td>
				<td colspan="4"><?php echo $references?></td>
			</tr>
			<tr>
				<td colspan="4">Financial Information: </td>
				<td colspan="4"><?php echo $financial_information?></td>
			</tr>
		</table>

		<br><br>
		<table cellpadding="7">
			<tr>
				<th colspan="8" >DECLARATION</th>
			</tr>
			<tr>
				<td colspan="8">
					I / We hereby declare that the information given here by me / us are true and correct. At the time of this application, I am / We are not an undischarged bankrupt and there has been no statutory demand served to me or any legal proceedings commenced against me / us. 
				</td>
			</tr>

			<tr>
				<td colspan="8">
					I / We hereby authorise / consent <?php echo get_option("lender_name"); ?> to do a search on me / us on the Credit Association of Singapore web portal, access my Moneylenders Credit Bureau records, contact any person listed here to obtain or verify any information that I / we have provided and visit my / our house / workplace for the purpose of collecting money due from the loan. 
				</td>
			</tr>

			<tr>
				<td colspan="8">
					I / We accept that it is my / our  full responsibility to keep <?php echo get_option("lender_name"); ?> updated on any changes to my / our personal particulars on an immediate basis. I / We understand that failure to do so may result in me / us having to immediately return the full loan amount as well as late interest and late fees incurred if any.
				</td>
			</tr>
			<tr> <td colspan="8" class="agreeterms" style="text-align: justify;">

						 I / We hereby declare that the information given here by me / us are true and correct. At the time of this application, I am / We are not an undischarged bankrupt and there has been no statutory demand served to me or any legal proceedings commenced against me / us. <br /><br />

							I / We hereby authorise / consent (<?php echo get_option("lender_name"); ?>)  to disclose all/or some of my personal/loan/contract details for the purpose of performing a search on me / us on the CAS  web portal, access my Moneylenders Credit Bureau records, contact any person listed here to obtain or verify any information that I / we have provided and visit my / our house / workplace for the purpose of collecting money due from the loan. 
							<br /><br />

							 I / We accept that it is my / our full responsibility to keep (<?php echo get_option("lender_name"); ?>) updated on any changes to my / our personal particulars on an immediate basis. I / We understand that failure to do so may result in me / us having to immediately return the full loan amount as well as late interest and late  fees incurred, if any.  <br /><br />

							I / We hereby declare that I / We are of sound mind and I / We do not have any mental incapacity that will inhibit my ability to make repayments to my loan. <br /><br />

							 I / We hereby declare that I / We do not have any existing gambling debts of any kind and I / We do not have any addictions that will incur any monetary distress to me. 
						</td>
			</tr>
		</table>

		<table cellpadding="7" style="border-collapse: collapse;">
			<tr>
				<th colspan="8" >
					CUSTOMER DUE DILIGENCE
				</th>
			</tr>
			<tr>
				<td colspan="7" class="cdd">
					Is there any other individual or company that will benefit  from the loan?
				</td>
				<td colspan="1" class="cdd" style="width:100px;">
					<input type="checkbox" class="checkbox">&nbsp;No / <input type="checkbox" class="checkbox">&nbsp;Yes
				</td>
			</tr>
			<tr>
				<td colspan="7" class="cdd">
					Are you a politcally-exposed person?
				</td>
				<td colspan="1" class="cdd">
					<input type="checkbox" class="checkbox">&nbsp;No / <input type="checkbox" class="checkbox">&nbsp;Yes
				</td>
			</tr>
			<tr>
				<td colspan="7" class="cdd">
					Any Bankruptcy / Pending Writ of Summons / Lawsuits?
				</td>
				<td colspan="1" class="cdd">
					<input type="checkbox" class="checkbox">&nbsp;No / <input type="checkbox" class="checkbox">&nbsp;Yes
				</td>
			</tr>
			<tr>
				<td colspan="7" class="cdd">
					Have you ever been convicted of a crime before? 
				</td>
				<td colspan="1" class="cdd">
					<input type="checkbox" class="checkbox" style="height:100px;width:100px;">&nbsp;No / <input type="checkbox" class="checkbox">&nbsp;Yes
				</td>
			</tr>
			
		</table>


		<table cellpadding="4" style="border-collapse: collapse; margin-top:100px;">
			<tr>
				<th colspan="4">
					Customer(s)
				</th>
				<?php if($surety != '' && $s_uid != ''){?>
				<th colspan="4">
					Surety(ies)
				</th>
				<?php }?>
			</tr>
			<tr>
				<?php if($surety != '' && $s_uid != ''){?>
				<td colspan="2" style="width:100px;"><?php echo $borrower?></td>
				<td colspan="2">_____________________</td>
				<?php }else{?>

				<td colspan="1" style="width:100px;"><?php echo $borrower?></td>
				<td colspan="2">_____________________</td>
				<?php }?>

				<?php if($surety != '' && $s_uid != ''){?>
				<td colspan="2" style="width:100px;"><?php echo $surety?></td>
				<td colspan="2">_____________________</td>
				<?php }?>
			</tr>

			
			<tr>
				<?php if($surety != '' && $s_uid != ''){?>
				<td colspan="2"><?php echo $b_uid; ?></td>
				<td colspan="2"><?php echo $date?></td>
				<?php }else{?>

				<td colspan="1"><?php echo $b_uid; ?></td>
				<td colspan="2"><?php echo $date?></td>
				<?php }?>

				<?php if($surety != '' && $s_uid != ''){?>
				<td colspan="2"><?php echo $s_uid?></td>
				<td colspan="2"><?php echo $date?></td>
				<?php }?>
			</tr>
			
		</table>

		
	</body>
</html>
