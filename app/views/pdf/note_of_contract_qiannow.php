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
		  <li>An upfront administrative fee of more than 8% of the loan principal;</li>
		  <li>Interest of more than 3% per month;</li>
		  <li>Late interest of more than 4% per month; and</li>
		  <li>Total borrowing cost of more than 100% of the loan principal.</li>
		</ol>
	</li>
	<li>Except for a revolving credit loan, secured loan, or business loan, the repayment of the loan is to be made in equal instalments and at equal intervals of time. The interest to be charged on the loan is to be calculated on a reducing balance basis.
		
	</li>
	<li>You, as the borrower are advised to repay the principal and interest due to the moneylender promptly on such date as 	agreed upon between the borrower and the moneylender to avoid having to incur late interest and late fees.
		
	</li>

	<li>After signing, you should receive a copy of the duly completed Note of Contract and the loan repayment 	schedule (if the loan is a term loan).
	</li>

	<li>You should receive a receipt for every repayment paid (whether in cash or otherwise) to the moneylender. 
	</li>

	<li>
		So long as your loan is subsisting, you should also receive a statement of account showing the various charges imposed, a list of payments made and the outstanding amount of your loan on every half year by 21 July or 21 January.
	</li>
	<li>
		All receipts may be issued by the moneylender in electronic form or hardcopy by any means.
	</li>
</ol>

<?php 

//$tnc_new = get_option("terms_and_conditions");
	
echo nl2br($tnc); ?>

