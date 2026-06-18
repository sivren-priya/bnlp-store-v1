<?php echo $contract_letter_head; ?>
<h2 class="subject">DECLARATIONS</h2>
<div style="page-break-inside: avoid;">
	<table cellpadding="5" class="simple">
		<tr><th colspan="2">Customer(s) Declaration</th></tr>
		<tr>
			<td colspan="2" width="400">
				I/We*, the borrower(s), desire to borrow from the moneylender the sum of <strong>$<?php echo $eal['amount']; ?></strong> (called the "principal") and promise to repay to the moneylender the principal with interest at the nominal interest rate of <strong><?php echo $eal['nominal_interest_rate']; ?>
				<!-- <?php if($eir_interest_rate) { ?> or <?php echo $eir_interest_rate; ?> EIR annually <?php } ?> -->
				</strong> from the date of the loan until the principal and interest are fully repaid. 
				<br /><br />
				<?php if(get_option("enable_qiannow_system")){ ?>
					I/We*, the borrower(s), have read and understood the Note of Contract and the Loan Terms available on www.qiannow.com. I/We* consent to be bound by these terms.
					<br /><br />
				<?php } ?>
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
</div>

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

<table cellpadding="5" class="simple">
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
			I/We* acknowledge that I/we* received a copy of this Note of Contract, including the schedule of repayment (if any), after it had been signed by me/us/our agent* and by the moneylender/moneylender's agent*, and before/at the time* the principal was disbursed to me/us/our agent*.
			<br /><br />
			I/We* acknowledge that the moneylender/moneylender's agent* has explained to me/us* the terms of this Note of Contract, including the "Important Information" and any schedule of repayment attached, and the acknowledgements above, in <strong><?php echo $eal['language']; ?></strong> (a language/dialect) which I/we* understand.
			<br /><br />
			I/We* declare that all information provided above is true and accurate.
			<br /><br />
		</td>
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
