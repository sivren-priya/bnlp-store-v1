<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			* {font-size: 10pt; margin: 0; padding: 0;}

			.header {text-align: center;}
			#footer {font-size: 8pt;text-align: center;}
			h1 {font-size: 15pt;}
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 8px; padding-bottom: 8px; font-size: 13pt; text-align: center;}
		
			.box {border-collapse:collapse;}
			.b18 {width: 396px;}
			.b12 {width: 264px;}
			.box th, .box td {border: 1px solid #000; margin: 0; height: 20px; text-align: center; font-weight: bold;}
			.box td {width: 20px;}
		</style>
	</head>
	<body>
		<h1>APPLICATION FORM FOR INTERBANK GIRO</h1>
		<h3>Part 1: FOR APPLICANT'S COMPLETION(fill in the spaces indicated with ✓)</h3>
		<table class="blank signature">
			<tr>
				<td>
				Date:
				<br /><br />
				<strong><?php echo $date; ?></strong>
				</td>
				<td>
				Name of Billing Organization(BO)
				<br /><br />
				<strong><?php echo $lender; ?></strong>
				</td>
			</tr>
			<tr>
				<td>
				To: Name of Bank
				<br /><br />
				<!-- ✓________________________________________ -->
				<?php echo $giro_bank; ?>
				</td>
				<td>
				Billing Organization's Customer's Name
				<br /><br />
				<strong><?php echo $borrower; ?></strong>
				</td>
			</tr>
			<tr>
				<td>
				Branch:
				<br /><br />
				<!-- _________________________________________ -->
				<?php echo $giro_branch; ?>
				</td>
				<td>
				Billing Organization's Customer's Reference Number(BO)
				<br /><br />
				<strong><?php echo $b1_uid; ?></strong>
				</td>
			</tr>
			<tr>
				<td>
				Payment Limit:
				<br />
				(Maximum amount to be deducted per transation)
				<br /><br />
				✓________________________________________
				</td>
				<td>
				Expiry date of this authorization
				<br />
				<br /><br />
				✓________________________________________
				</td>
			</tr>
		</table>
		<p>
		(a) I/We hereby instruct you to process the BO's instructions to debit my/our account.
		<br />
		(b) You are entitled to reject the BO's debit instruction if my/our account does not have sufficient funds and charge me/us a fee for this. You may also at your discretion allow the debit even if this results in an overdraft on the account and impose charges accordingly.
		<br />
		(c) This authorization will remain in force until terminated by your written notice sent to my/our address last known to you or upon receipt of my/our written revocation through the BO.
		<br />
		(d) It is the BO's responsibility to inform banks upon the expiry of this authorisation and to ensure no deductions are made thereafter.
		<br />
		Note: BO's should print and make clear whether this option is applicable or available to their customers.
		</p>
		<table class="blank signature">
			<tr>
				<td>
				My/Our Name(s) as in Bank's records:
				<br /><br />
				✓________________________________________
				</td>
				<td>
				My/Our Contact(Tel/Fax) Number(s)
				<br /><br />
				✓________________________________________
				</td>
			</tr>
			<tr>
				<td>
				My/Our Account Number
				<br /><br />
				✓________________________________________
				</td>
				<td>
				My/Our Company Stamp/Signature(s)/Thumbprint(s)*:
				<br /><br />
				✓________________________________________
				</td>
			</tr>
		</table>
		
		
		<h3>Part 2: FOR BILLING ORGANISATION'S COMPLETION</h3>
		<table class="box b18">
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
		<table class="box b18">
			<tr>
				<th colspan="4">Bank</th>
				<th colspan="3">Branch</th>
				<th colspan="11">Account Number to be debited</th>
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
		<table class="box b12">
			<tr>
				<th colspan="12">Billing Organisation's Reference Number</th>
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
		
		
		<h3>Part 3: FOR BANK'S COMPLETION</h3>
		<p>To: Billing Organisation
		<br /><br />
		This Application is hereby REJECTED(please tick) for the following reason(s):
		<br />
		<table>
			<tr>
				<td>
					( ) Signature/Thumbprint<sup>#</sup> differs from Bank records<br />
					( ) Signature/Thumbprint<sup>#</sup> incomplete/unclear<sup>#</sup><br />
					( ) Account operated by signature/thumbprint<sup>#</sup><br />
				</td>
				<td>
					( ) Wrong account number<br />
					( ) Ammendments not countersigned by customer/BO<br />
					( ) Others ________________________________<br />
				</td>
			</tr>
		</table>
		<table class="blank signature">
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
		
		* For thumbprints please go to the branch with your identification<br />
		# Please delete where applicable<br />
	</body>
</html>
