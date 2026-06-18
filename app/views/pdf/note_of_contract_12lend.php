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

<h1 >NOTE OF CONTRACT</h1>

<hr> 
<div style="line-height: 175%;">

<h1> IMPORTANT INFORMATION FOR BORROWER AND SURETY OR THEIR AGENTS </h1>
<ol type="1">
	<li>Do NOT sign or accept this Note of Contract if: 
		<ol type="A">
		  <li>Any part of it is not properly filled in;</li>
		  <li>The moneylender (or his agent) has not explained the terms of the Note of Contract to you in a language that you understand.</li>
		</ol>
	</li>
	<li>For a loan granted to an individual, the moneylender cannot charge: 
		<ol type="A">
		  <li>
		  	  An upfront administrative fee of more than 3.5% of the loan principal;
		  </li>
		  <li>
		      Interest of more than 4% per month; 
		  	</li>
		  <li>
		  	  Late interest of more than 3% per month; and
		  </li>
		  <li>Total borrowing cost of more than 80% of the loan principal.</li>
		</ol>
	</li>
	<li>Except for a revolving credit loan, secured loan, or business loan, the repayment of the loan is to be made in equal instalments and at equal intervals of time. The interest to be charged on the loan is to be calculated on a reducing balance basis.
		
	</li>
	<li>The borrower is advised to repay the principal and interest due to the moneylender promptly on such date as 	agreed upon between the borrower and the moneylender to avoid having to incur late interest and late fees.
		
	</li>

	<li>After signing, you should receive a copy of the duly completed Note of Contract and the loan repayment 	schedule (if the loan is a term loan).
	</li>

	<li>You should receive a receipt for every repayment paid (whether in cash or otherwise) to the moneylender. 
	</li>

	<li>
		So long as your loan is subsisting, you should also receive a statement of account showing the various charges imposed, a list of payments made and the outstanding amount of your loan on every half year by 21 July or 21 January.
	</li>
	<li>
		I understand and agree that all receipts may be issued in electronic form or hardcopy by any means.
	</li>
</ol>

<?php 

//$tnc_new = get_option("terms_and_conditions");
	
echo nl2br($tnc); ?>

