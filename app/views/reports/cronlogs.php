<?php
	echo "Cron runtime exceeds 5 minutes for the day of " . showdate($date, get_option('date_input_format' , '%d-%m-%Y')) . ".<br> Lender: <strong>" . get_option('lender_name') . "</strong><br>";
?>
<br>

<style>
	.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
	.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
	.listing th {width: 200px; text-align: left;font-weight: bold;}
	.listing td {}
</style>

<table class="listing" style="border-top:1px solid #000;border-left:1px solid #000; background-color:#fff; border-collapse:collapse;">
<tbody>
	<tr>
		<td style="border-bottom:1px solid #000;border-right:1px solid #000;"><strong>Tasks</strong></td><td style="border-bottom:1px solid #000;border-right:1px solid #000;"><strong>Start DateTime</strong></td><td style="border-bottom:1px solid #000;border-right:1px solid #000;"><strong>End DateTime</strong></td><td style="border-bottom:1px solid #000;border-right:1px solid #000;"><strong>Difference</strong></td>
	</tr>
	<?php foreach($tasks as $cronlog) { ?>
	<tr>
		<td style="border-bottom:1px solid #000;border-right:1px solid #000;"><?php echo implode('<br>', $cronlog['task_list']) ?></td>
		<td style="border-bottom:1px solid #000;border-right:1px solid #000;"><?php echo $cronlog['start_datetime'] ?></td>
		<td style="border-bottom:1px solid #000;border-right:1px solid #000;"><?php echo $cronlog['end_datetime'] ?></td>
		<td style="border-bottom:1px solid #000;border-right:1px solid #000;"><?php echo gmdate("H:i:s", $cronlog['diff']) ?></td>
	</tr>
	<?php } // end foreach($tasks as $cronlog) ?>
</tbody>
</table>