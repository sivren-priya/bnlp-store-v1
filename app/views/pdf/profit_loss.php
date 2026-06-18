<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">
<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"en\" >
	<head>
		<style>
			
		</style>
	</head>
	<body>
		<?php echo $letter_head; ?>
		<h2 class="align_center">Profit and Loss Statement from <?php echo $opening_date_label; ?> to <?php echo $closing_date_label; ?></h2>
		<table class="listing" cellpadding="7">
			<thead><tr><td colspan="2"><strong>INCOMES</strong></td></tr></thead>
			<?php foreach($incomes as $v) { ?>
			<tr>
				<td><?php echo $v['ledger']; ?></td>
				<td style="width: 100px; text-align: right;"><?php echo $v['credit_balance']; ?></td>
			</tr>
			<?php } ?>
			<tr>
				<td><strong>Gross Profit</strong></td>
				<td style="width: 100px; text-align: right;"><strong><?php echo $total_incomes; ?></strong></td>
			</tr>
		</table>
		<table class="listing" cellpadding="7">
			<thead><tr><td colspan="2"><strong>EXPENSES</strong></td></tr></thead>
			<?php foreach($expenses as $v) { ?>
			<tr>
				<td><?php echo $v['ledger']; ?></td>
				<td style="width: 100px; text-align: right;"><?php echo $v['debit_balance']; ?></td>
			</tr>
			<?php } ?>
			<tr>
				<td><strong>Total Expenses</strong></td>
				<td style="width: 100px; text-align: right;"><strong><?php echo $total_expenses; ?></strong></td>
			</tr>
		</table>
		<table class="listing" cellpadding="7">
			<tr>
				<td><strong>Net Profit</strong></td>
				<td style="width: 100px; text-align: right;"><strong><?php echo round($total_incomes - $total_expenses,2); ?></strong></td>
			</tr>
		</table>
	</body>
</html>