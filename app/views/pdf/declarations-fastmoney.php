<div style="page-break-inside: avoid;">
<table >
<tr><td>
<?php echo $contract_letter_head; ?>
<div style="border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 10px; padding-bottom: 10px; font-size: 10pt;">
<hr>
<center><h2 class="subject" style="border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 10px; padding-bottom: 10px; font-size: 10pt;">DECLARATIONS</h2></center>
<hr>
</div>
</td></tr>
<tr><td>
	<table cellpadding="5" class="simple" >
		<tr><th colspan="2">Customer(s) Declaration</th></tr>
		<tr>
			<td colspan="2" width="400">
				I/We*, the borrower(s), desire to borrow from the moneylender the sum of <strong>$<?php echo $eal['amount']; ?></strong> (called the "principal") and promise to repay to the moneylender the principal with interest at the nominal interest rate of <strong><?php echo $eal['nominal_interest_rate']; ?>
				<!-- <?php if($eir_interest_rate) { ?> or <?php echo $eir_interest_rate; ?> EIR annually <?php } ?> -->
				</strong> from the date of the loan until the principal and interest are fully repaid. 
				<br /><br />
				I/We*, the borrower(s) acknowledge receiving the principal of <strong>$<?php echo $eal['amount']; ?></strong> , from the moneylender /moneylender's agent *.
				<br /><br />
				<?php if(false) { ?>
				If the borrower or his agent does not understand English:
				<br /><br />
				I/We* acknowledge that the moneylender/moneylender's agent* has explained to me/us* the terms of this Note of Contract, including the "Important Information" and any schedule of repayment attached, and the acknowledgements above, in <strong><?php echo $eal['language']; ?></strong>(a language/dialect) which I/we* understand.
				<br /><br />
				<?php } ?>
			</td>
		</tr>
	</table>
	<table class="blank signature">
		<tr>
			<th colspan="2" class="underline">Customer(s)</th>
			<th colspan="2" class="underline">Money Lender</th>
		</tr>
		<tr>
			<td><?php echo $eal['borrower']; ?><br /><?php echo $eal['b_uid']; ?></td>
			<td>
				<?php echo get_signature("b1", "<br /><hr /><br />"); ?>
				<?php echo $eal['loan_date']; ?>
			</td>
			<td><?php echo $lender_name; ?></td>
			<td>
				<?php echo get_signature("l", "<br /><hr /><br />"); ?>
				<?php echo $eal['loan_date']; ?>
			</td>
		</tr>
		
		<?php if($eal['b2_name']) { ?>
		<tr>
			<td><?php echo $eal['b2_name']; ?><br /><?php echo $eal['b2_uid']; ?></td>
			<td><br /><hr /><br /><?php echo $eal['loan_date']; ?></td>
			<td></td>
			<td><br /><br /></td>
		</tr>
		<?php } ?>

		<?php for($i = 0; $i < count($eal['ab_name']); $i++) { ?>
		<tr><td class="space"></td></tr>
		<tr>
			<td><?php echo $eal['ab_name'][$i]['name']; ?></td>
			<td><br /><hr /><br /><?php echo $eal['loan_date']; ?></td>
			<td></td>
			<td><br /><br /></td>
		</tr>
		<?php } ?>
	</table>


<?php if($eal['surety']) { ?>
<table cellpadding="5" class="simple">
	<tr><th colspan="2">Surety(ies) Declaration</th></tr>
	<tr>
		<td colspan="2">
			I/We*, the surety(ies), acknowledge that the moneylender has agreed to grant to the borrower a loan of <strong>$<?php echo $eal['amount']; ?></strong> (called the "principal") in accordance with the terms and conditions of this Note of Contract.
			<br /><br />
			I/we* jointly and severally agree that, if default is made by the borrower in repayment of the principal or in payment of the interest or permitted fees (including any part of such principal interest or fees), I/we* shall pay to the moneylender such principal, interest and fees, as remains unpaid.
			<br /><br />
			<?php if(false) { ?>
			If the Surety(ies) or his or their agent(s) does not or do not understand English:
			<br /><br />
			I/We* further acknowledge that the moneylender/moneylender's agent* has explained to me/us* the terms and conditions of this Note of Contract, including the "Important Information", in <strong><?php echo $eal['language']; ?></strong>(a language/dialect) which I/we* understand.
			<br /><br />
			<?php } ?>
		</td>
	</tr>
</table>
<table class="blank signature">
	<tr>
		<th colspan="2" class="underline">Surety(ies)</th>
		<th colspan="2" class="underline">Money Lender</th>
	</tr>
	<tr>
		<td><?php echo $eal['surety']; ?><br /><?php echo $eal['s_uid']; ?></td>
		<td><?php echo get_signature("s1", "<br /><hr /><br />").$eal['loan_date']."<br /><br />"; ?></td>
		<td><?php echo $lender_name; ?></td>
		<td><?php echo get_signature("l", "<br /><hr /><br />").$eal['loan_date']."<br /><br />"; ?></td>
	</tr>
	
	<?php if($eal['surety2']) { ?>
	<tr>
		<td><?php echo $eal['surety2']; ?><br /><?php echo $eal['s2_uid']; ?></td>
		<td><br /><hr /><br /><?php echo $eal['loan_date']; ?></td>
		<td></td>
		<td><br /><br /></td>
	</tr>
	<?php } ?>
	
	<?php for($i = 0; $i < count($eal['as_name']); $i++) { ?>
	<tr><td class="space"></td></tr>
	<tr>
		<td><?php echo $eal['as_name'][$i]['name']; ?></td>
		<td><br /><hr /><br /><?php echo $eal['loan_date']; ?></td>
		<td></td>
		<td><br /><br /></td>
	</tr>
	<?php } ?>
	
	<?php if($eal['s3_name']) { ?>
	<tr><td class="space"></td></tr>
	<tr>
		<td><?php echo $eal['s3_name']; ?><br /><?php echo $eal['s3_uid']; ?></td>
		<td><br /><hr /><br /><?php echo $eal['loan_date']; ?></td>
		<td></td>
		<td><br /><br /></td>
	</tr>
	<?php } ?>
	<?php if($eal['s4_name']) { ?>
	<tr><td class="space"></td></tr>
	<tr>
		<td><?php echo $eal['s4_name']; ?><br /><?php echo $eal['s4_uid']; ?></td>
		<td><br /><hr /><br /><?php echo $eal['loan_date']; ?></td>
		<td></td>
		<td><br /><br /></td>
	</tr>
	<?php } ?>
</table>
<?php } ?>

<table cellpadding="5" class="simple" style="font-size: 8pt;">
	<tr><th colspan="2">Customer(s) and Surety(ies) Joint Declaration</th></tr>
	<tr>
		<td colspan="2">
			<?php if(false) { ?>
			We, the borrower(s) and surety(ies), further acknowledge that we received a copy of this Note of Contract, including the schedule of repayment (if any), after it had been signed by us/our agent(s)* and by the moneylender/moneylender's agent*, and before/at the time* the principal was disbursed to the borrower or his agent.<br /><br />
			If the borrower(s) or surety(ies) or his/their agents does not or do not understand English:
			<br /><br />
			I/We* further acknowledge that the moneylender/moneylender's agent* has explained to me/us* this acknowledgement of receipt of the Note of Contract in <strong><?php echo $eal['language']; ?></strong>(a language/dialect) which I/we* understand.
			<br /><br />
			<?php } ?>
			I/We* declare that at the time of this loan application, I/we* am/are* not bankrupt under the Bankruptcy Act (CAP.20) and the above information given by me/us* are true to the best of my/our* knowledge.
			<br /><br />
			I/We* acknowledge that I have understood the provisions of Section 144 , 145 and 146 Bankruptcy Act Chapter 20 and declare that I am in no way in breach of the said provisions.  I understand that in reliance of my declarations herein you will consider my application favourably.
			<br /><br />
			I/We* acknowledge that I/we* received a copy of this Note of Contract, including the schedule of repayment (if any), after it had been signed by me/us/our agent* and by the moneylender/moneylender's agent*, and before/at the time* the principal was disbursed to me/us/our agent*.
			<br /><br />
			I/We* acknowledge that the moneylender/moneylender's agent* has explained to me/us* the terms of this Note of Contract, including the "Important Information" and any schedule of repayment attached, and the acknowledgements above, in <strong><?php echo $eal['language']; ?></strong> (a language/dialect) which I/we* understand.
			<br /><br />
			I/We* declare that all information provided above is true and accurate.
			<br /><br />
		</td>
	</tr>
</table>


<table class="simple" style="font-size: 8pt;">
	<tr><th >Bankrupt incurring debt without reasonable ground of expectation of being able to pay it</th></tr>
	<tr>
		<td colspan="2" >
			<b>144.</b>  A bankrupt shall be guilty of an offence if —<br>
			<table width="688" align="right" >
			<tr><td >(a)within 12 months before the making of a bankruptcy application by or against him, or during the initial period, he incurs any debt provable in bankruptcy; or</td></tr>
			<tr><td >(b)having been engaged in carrying on any trade or business, he continues to trade or carry on business by incurring any debt provable in bankruptcy within 12 months before the date of the making of a bankruptcy application by or against him, or during the initial period, he being insolvent on the date of incurring the debt,
			</td></tr>
			</table>
			<span >without any reasonable ground of expectation of being able to pay it. [42/2005]</span>
		</td>
	</tr>

	<tr><th style="font-size: 11px;">Making of false claims, etc.</th></tr>
	<tr>
		<td colspan="2" >
			<table width="685" align="right">
			<tr><td ><p><b>145.</b>—(1)  Any creditor in any bankruptcy, composition or arrangement with creditors shall be guilty of an offence if he makes any claim, proof, declaration or statement of account which is untrue in any material particular unless he satisfies the court that he had no intent to defraud.</p></td></tr>
			
			<tr><td ><p>(2)  A creditor shall be guilty of an offence if he obtains or receives any money, property or security from any person as an inducement for forbearing to oppose, or for consenting to, the discharge of a bankrupt.</p></td></tr>
			
			<tr><td ><p>(3)  A person shall be guilty of an offence if he, knowing that a bankruptcy order has been made against a debtor, removes, conceals, receives or otherwise deals with or disposes of any part of the property of the debtor, with intent to defeat the order.</p></td></tr>
			
			<tr><td ><p>(4)  Fines imposed and levied under this section shall be deemed to be part of the property of the bankrupt and shall vest in the Official Assignee.</p></td></tr>
			</table>
		</td>
	</tr>

	<tr><th style="font-size: 10px;">Penalty</th></tr>
	<tr>
		<td >
<table width="685" align="right" class="simple">

		<tr><td ><b>146.</b>  A person guilty of any offence under this Part shall be liable on conviction to a fine not exceeding $10,000 or to imprisonment for a term not exceeding 3 years or to both.</td></tr>

</table>		</td>
	</tr>
</table>








<table class="blank signature">
	<tr>
		<th class="underline">Customer(s)</th>
		<th class="underline"><?php if($eal['has_sureties']) { ?>Surety(ies)<?php } ?></th>
	</tr>
	<tr>
		<td>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php //echo $b_sign_name; ?><?php echo $eal['borrower']; ?><br /><?php echo $eal['b_uid']; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $eal['loan_date']; ?></td>
				</tr>
			</table>

			<?php if($eal['b2_name']) { ?>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php echo $eal['b2_name']; ?><br /><?php echo $eal['b2_uid']; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $eal['loan_date']; ?></td>
				</tr>
			</table>
			<?php } ?>
			
			<?php foreach($ab_name as $ab) { ?>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php echo $ab['name']; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $eal['loan_date']; ?></td>
				</tr>
			</table>
			<?php } ?>
		</td>
		<td>
			<?php if($eal['has_sureties']) { ?>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php //echo $s_name; ?><?php echo $eal['surety']; ?><br /><?php echo $eal['s_uid']; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $eal['loan_date']; ?></td>
				</tr>
			</table>
			
			<?php if($eal['surety2']) { ?>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php echo $eal['surety2']; ?><br /><?php echo $eal['s2_uid']; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $eal['loan_date']; ?></td>
				</tr>
			</table>
			<?php } ?>
			
			<?php foreach($as_name as $as) { ?>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php echo $as['name']; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $eal['loan_date']; ?></td>
				</tr>
			</table>
			<?php } ?>
			<?php if($eal['s3_name']) { ?>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php echo $eal['s3_name']; ?><br /><?php echo $eal['s3_uid']; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $eal['loan_date']; ?></td>
				</tr>
			</table>
			<?php } ?>
			<?php if($eal['s4_name']) { ?>
			<table style="width: 300px;">
				<tr>
					<td style="width: 50%;"><?php echo $eal['s4_name']; ?><br /><?php echo $eal['s4_uid']; ?></td>
					<td style="width: 50%;"><br /><hr /><br /><?php echo $eal['loan_date']; ?></td>
				</tr>
			</table>
			<?php } ?>
			<?php } ?>
		</td>
	</tr>
</table>
</td></tr>
</table>
</div>