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
					<td style="width: 50%;"><?php echo $ab['name']; ?><br /></td>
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