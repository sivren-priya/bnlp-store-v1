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
			.giro-info td{width: 50%; padding-bottom: 2px; padding-top: 0px;}
			.giro-part2 {margin-bottom: 15px;}
			.giro-info {margin-bottom: 5px;}
			.giro-list {padding-top:10px;margin-top: 5px; margin-bottom: 15px;}
			.giro-amendments {margin-bottom: 0px; margin-top: 5px; padding-bottom: 20px;}
			.giro-bo-reference-no {margin-bottom: 25px;}
			
			.giro-sign-part {width: 100%; margin-bottom: 0px; padding-bottom: 0px; padding-top:5px;}
			.giro-sign-part-col1 {width: 43%;}
			.giro-sign-part-col2 {width: 57%;}
			
			p {font-size: 10pt;}
			.giro-billing-org, .giro-reasons-header {margin-top: 5px; margin-bottom: 15px;}
			.giro-approve-auth {margin-top: 5px; margin-bottom: 15px;}
			.giro-reasons-table {margin-top: 5px; margin-bottom: 15px;}
		</style>
	</head>
	<body>
		<h1>GIRO APPLICATION FORM</h1>
		<div style="text-align: center;">
			<span>PART 1: FOR APPLICANT'S COMPLETION</span><br>
			<span>(Please fill in all the fields. Incomplete forms may not be processed)</span>
		</div>
		<table class="blank giro-info">
			<tr>
				<td>
					Date:
					<br />
					<strong><?php echo $date; ?></strong>
				</td>
				<td>
					Name of Billing Organization("BO")
					<br />
					<strong><?php echo $lender; ?></strong>
				</td>
			</tr>
			<tr>
				<td style="padding-top:-15px;" >_______________________________</td>
				<td style="padding-top:-15px;" >_______________________________</td>
			</tr>
			<tr>
				<td style="padding-top:15px;" >
					To: My/Our Bank ("Bank")
					<br />
					<strong><?php echo $giro_bank; ?></strong>
				</td>
				<td style="padding-top:15px;" >
					Billing Organisation’s Customer’s Reference No:
					<br />
					<strong><?php echo $b1_uid; ?></strong>
				</td>
			</tr>
			<tr>
				<td style="padding-top:-15px;" >_______________________________</td>
				<td style="padding-top:-15px;" >_______________________________</td>
			</tr>
<!-- 			<tr>
				<td style="padding-top:15px;" >
					Payment limit (Maximum amount to be deducted <br> per transaction): <sup style="font-size:8pt;">Note</sup>
					<br />_______________________________
				</td>
				<td style="padding-top:15px;" >
					Expiry date of this authorisation:: <sup style="font-size:8pt;">Note</sup>
					<br />_______________________________
				</td>
			</tr> -->
			<br><br>
		</table>
		<p class="giro-list">
		(a) &nbsp;&nbsp; I/We hereby instruct the Bank to process the BO's instructions to debit my/our account.
		<br />
		(b) &nbsp;&nbsp; The Bank is entitled to reject the BO's debit instruction if my/our account does not have sufficient funds and charge me/us a fee for this. The Bank may also at its discretion allow the debit even if this results in an overdraft on the account and impose charges accordingly.
		<br />
		(c) &nbsp;&nbsp; This authorisation will remain in force until
		<br />
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(i) &nbsp;&nbsp; the Bank's written notice sent to my/our address last known to the Bank;<br />
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(ii) &nbsp; upon the Bank's receipt of my/our written revocation; or<br />
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(iii) &nbsp; upon the Bank's receipt of the notice of expiry from the BO.<br />
		<br />
		<?php 
		if(trim(get_option("lender_name")) != 'QIANNOW PTE. LTD.'){ ?>
		Note: <i>BO's should print and make clear whether this option is applicable or available to their customers.</i>
		<?php } ?>
		</p>
		<table class="blank giro-sign-part">
			<tr>
				<td class="giro-sign-part-col1">
					My/Our Name (s):<br />
					<?php if($borrower) { echo '<strong>' . $borrower . '</strong>'; } ?>
				</td>
				<td class="giro-sign-part-col2">
					My/Our Contact (Tel/Fax) Number(s):<br />
					<?php if(implode(" / ", $b1_phones)) { echo '<strong>' . implode(" / ", $b1_phones) . '</strong>'; } ?>
				</td>
			</tr>
			<tr>
				<td style="padding-top:-15px;" >_______________________________</td>
				<td style="padding-top:-15px;" >_______________________________</td>
			</tr>
			<tr>
				<td style="padding-top:15px;">
					My/Our Account Number:<br />
					<?php if($b1_bank_account_number) { echo '<strong>' . $b1_bank_account_number . '</strong>'; } ?>
				</td>
				<td style="padding-top:15px;">
					My/Our Signature(s)/Thumbprint(s)*:
				</td>
			</tr>
			<tr>
				<td style="padding-top:-15px;" >_______________________________</td>
				<td style="padding-top:-5px;" >_______________________________</td>
			</tr>
			<tr>
				<td style="padding-top:-15px;" ></td>
				<td style="padding-top:-3px;" >(As in Financial Institution's records)</td>
			</tr>
		</table>
		<br />

		<div style="text-align:center;">PART 2: FOR BILLING ORGANISATION'S COMPLETION</div>
		<table>
			<tr>
				<td>
					<table class="giro-part2 box b18">
						<tr>
							<th colspan="11">SWIFT BIC</th>
							<th colspan="11">Billing Organisation's <br> Account Number</th>
						</tr>
						<tr>
							<td><?php echo $lender_giro_swift_code[0]; ?></td>
							<td><?php echo $lender_giro_swift_code[1]; ?></td>
							<td><?php echo $lender_giro_swift_code[2]; ?></td>
							<td><?php echo $lender_giro_swift_code[3]; ?></td>
							<td><?php echo $lender_giro_swift_code[4]; ?></td>
							<td><?php echo $lender_giro_swift_code[5]; ?></td>
							<td><?php echo $lender_giro_swift_code[6]; ?></td>
							<td><?php echo $lender_giro_swift_code[7]; ?></td>
							<td><?php echo $lender_giro_swift_code[8]; ?></td>
							<td><?php echo $lender_giro_swift_code[9]; ?></td>
							<td><?php echo $lender_giro_swift_code[10]; ?></td>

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
				</td>
				<td>
					<table class="giro-part2 box b18">
						<tr>
							<th colspan="9">Billing Organisation's <br> Customer Ref No</th>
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
						</tr>
					</table>
				</td>
			</tr>
		</table>
        <?php 
       
	    if(trim(get_option("lender_name")) == 'QIANNOW PTE. LTD.'){  ?>

		<table class="giro-part2 box b18">
			<tr>
				<th colspan="11">SWIFT BIC</th>
				<th colspan="12">Account No. to be debited</th>
			</tr>
			<tr>
				<td><?php echo $giro_swift_code[0]; ?></td>
				<td><?php echo $giro_swift_code[1]; ?></td>
				<td><?php echo $giro_swift_code[2]; ?></td>
				<td><?php echo $giro_swift_code[3]; ?></td>
				<td><?php echo $giro_swift_code[4]; ?></td>
				<td><?php echo $giro_swift_code[5]; ?></td>
				<td><?php echo $giro_swift_code[6]; ?></td>
				<td><?php echo $giro_swift_code[7]; ?></td>
				<td><?php echo $giro_swift_code[8]; ?></td>
				<td><?php echo $giro_swift_code[9]; ?></td>
				<td><?php echo $giro_swift_code[10]; ?></td>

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
				<td><?php echo $giro_account_number[11]; ?></td>
			</tr>
		</table>

	<?php } else { ?>

			<table class="giro-part2 box b18">
			<tr>
				<th colspan="11">SWIFT BIC</th>
				<th colspan="11">Account No. to be debited</th>
			</tr>
			<tr>
				<td><?php echo $giro_swift_code[0]; ?></td>
				<td><?php echo $giro_swift_code[1]; ?></td>
				<td><?php echo $giro_swift_code[2]; ?></td>
				<td><?php echo $giro_swift_code[3]; ?></td>
				<td><?php echo $giro_swift_code[4]; ?></td>
				<td><?php echo $giro_swift_code[5]; ?></td>
				<td><?php echo $giro_swift_code[6]; ?></td>
				<td><?php echo $giro_swift_code[7]; ?></td>
				<td><?php echo $giro_swift_code[8]; ?></td>
				<td><?php echo $giro_swift_code[9]; ?></td>
				<td><?php echo $giro_swift_code[10]; ?></td>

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

    <?php } ?>


		<!--
		<table class="giro-part2 box b12 giro-bo-reference-no">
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
		-->
		
		<div style="text-align:center; padding-top:10px;">PART 3: FOR FINANCIAL INSTITUTION'S COMPLETION</div>
		<p class="giro-billing-org">To: BILLING ORGANISATION</p>
		<p class="giro-reasons-header">This Application is hereby REJECTED (Please tick ✓) for the following reason(s):</p>
		<table class="giro-reasons-table">
			<tr>
				<td>
					( ) Signature/thumbprint<sup>#</sup> differs from Financial Institution's records<br />
					( ) Signature/thumbprint<sup>#</sup> incomplete/unclear<sup>#</sup><br />
					( ) Account operated by signature/thumbprint<sup>#</sup><br />
				</td>
				<td>
					( ) Wrong Account Number<br />
					( ) Amendments not countersigned by customer<br />
					( ) Others<br />
				</td>
			</tr>
		</table>
		<table class="blank giro-approve-auth">
			<tr>
				<td>
				______________________________
				<br />
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Name of Approving Officer
				</td>
				<td>
				______________________________
				<br />
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Authorised Signature
				</td>
				<td>
				___________________________
				<br />
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Date
				</td>
			</tr>
		</table>

		* For thumbprints please go to the branch with your identification<br />
		# Please delete where inapplicable
	</body>
</html>
