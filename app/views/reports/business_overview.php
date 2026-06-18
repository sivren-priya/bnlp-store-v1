<?php
function nf($number, $append_dollar=false)
{
	if(!$number) return;

	$value = str_replace(".00", "", number_format($number, 2));
	
	if($value == 0)
	{
		return "";
	}
	else
	{
		if($append_dollar)
			$value = "$".$value;

		return $value;
	} 
}

$book_heads = array(
	'opening_balance' => 'Opening Balance', 
	'principal_repayments' => 'Principal', 
	//'other_repayments' => 'Other', 
	'i_repayments' => 'Interest', 
	'li_repayments' => 'Late Interest', 
	'lf_repayments' => 'Late Fee', 
	'cv_repayments' => 'Contract Variation Fee', 
	'tf_repayments' => 'Termination Fee', 
	'rf_repayments' => 'Renewal Fee', 
	'af_repayments' => 'Administrative Fee', 
	'cdf_repayments' => 'Principal Repayments', 
	'legal_repayments' => 'Legal Fee', 
	'receipts' => 'Receipts', 
	'transfer_in' => 'Transfer In', 
	'total_receipts' => 'Total Receipts', 
	'disbursements' => 'Disbursements', 
	'payments' => 'Payments', 
	'transfer_out' => 'Transfer Out', 
	'total_payments' => 'Total Payments', 
	'closing_balance' => 'Closing Balance', 
);


?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			@import url(http://fonts.googleapis.com/css?family=Open+Sans:300|Montserrat);

			* {box-sizing: border-box; margin: 0; padding: 0;}
			body {font-size: 12px; font-family: montserrat; _padding: 25px; _padding-right: 450px;}
			
			table {width: 100%; margin-bottom: 15px;}
			table td {vertical-align: top;}
			table th {font-weight: normal; text-align: left;}
		
			.listing {_border-top: 1px solid #000; _border-left: 1px solid #000; background-color: #fff; border-collapse:collapse; width: 50%; float: left; _margin: 10px;}
			.listing th, .listing td {_border-bottom: 1px solid #000; _border-right: 1px solid #000; padding: 5px; white-space: nowrap;}
			.listing th {font-weight: normal;}
			.listing td {}
			
			h1 {font-family: 'Open sans'; font-size: 45px; font-weight: 300; line-height: 1; margin-bottom: 20px;}
			h2 {font-family: 'Open sans'; font-size: 25px; font-weight: 300; color: brown;}
			h3 {font-family: 'Montserrat'; color: #666; border-radius: 5px; font-size: 12px; margin-bottom: 10px;}

			h2 a {text-transform: none; font-size: 15px; display: block; margin: 5px 0; color: inherit;}
			
			/*section.fifth {width: 20%; float: left; border: 1px solid #ccc;  border-left: 0 none; margin-bottom: 50px;}
			section.fifth:nth-of-type(5) {border-right: 0 none;}*/
			
			.half {width: 50%; float: left; padding: 20px 0 10px 0;}

			section.half {border: 1px solid #ccc; padding: 15px;}

			.stats_section {float: right; width: 75%; border-left: 1px solid #ccc;}
			.stats {float: left; overflow: hidden; width: 50%; _padding: 50px; border: 0 none !important;}
			/*.stats_section .stats:nth-child(2) {border-top: 0 none; border-bottom: 0 none;}*/
			.stats table {width: 100%;}
			.stats table th, .stats table td {padding: 5px 5px 5px 0;}
			.stats_section h2 {margin-bottom: 10px;}

			.agent_section {border-top: 1px solid #ccc;}
			.agent_section .half {width: 10.5%; float: left; padding: 0 15px; min-height: 1px;}
			.agent_section .all_transactions {width: 21%;}
			.left {border-left: 1px dotted #ccc;}
			.agent_section .clr {clear: none;}
			.agent_section .fifth {width: 100%; float: none; margin: 0; overflow: hidden; border-bottom: 1px solid #ccc;padding: 15px;}
			.agent_section h2 {width: 16%; float: left;}

			.book_section {}
			
			.percent {color: white; color: green; float: right; _padding: 2px; opacity: .7;}
			.fifth p {display: block; line-height: 2;}

			.clr {clear: both;}
			a {color: rgb(0,0,128); text-decoration: none;}

			.os_principal, .profit {opacity: 0.6;}

			.book_section section {width: 100%; float: left; padding: 15px;}

			.book_listing table {width: 100%; margin-top: 10px;}
			.book_listing table tr th, .book_listing table tr td {border-bottom: 1px solid #d6d6d6;}
			.book_listing h2 {font-size: 16px; font-weight: normal;}
			.book_listing th {font-weight: normal; padding: 5px 0;}
			.book_listing td {text-align: right; padding: 5px 0;}

			span.red, span.green, span.blue {float: right;}
			.red, .green, .blue, .black {text-align: right;}
			.red {color: #a00;} .green {color: #0a0;} .blue {color: rgb(0,0,128);}

			.greenbg {background: hsl(120, 70%, 90%);}
			.redbg {background: hsl(0, 70%, 90%);}

			header {padding: 15px; display: inline-block; float: left; width: 25%;}
		</style>
	</head>
	<body>
		<header>
			<h1>Business Overview</h1>
			<h3>From <?php echo $opening_date; ?> to <?php echo $closing_date; ?></h3>
		</header>
		<section class="stats_section">
			<section class="half stats">
				<h2>Loans during the period</h2>
				<table class="listing">
					<tr>
						<th>Agent</th>
						<th style="width: 1px;">Loans</th>
						<th style="width: 1px;">Amount</th>
					</tr>
					<?php foreach($agents as $k=>$v) { ?>
					<tr>
						<td><?php echo $k; ?></td>
						<td><?php echo $v['count']; ?></td>
						<td>$<?php echo $v['amount']; ?></td>
					</tr>
					<?php } ?>
				</table>
			</section>
			<section class="half stats">
				<h2>Total Loans</h2>
				<table class="listing">
					<tr>
						<th>Agent</th>
						<th style="width: 1px;">Active</th>
						<th style="width: 1px;">Blacklisted</th>
						<th style="width: 1px;">Condemned</th>
					</tr>
					<?php foreach($status_breakdown as $k=>$v) { ?>
					<tr>
						<td><?php echo $k; ?></td>
						<td><?php echo $v['active']; ?></td>
						<td><?php echo $v['blacklisted']; ?></td>
						<td><?php echo $v['condemned']; ?></td>
					</tr>
					<?php } ?>
				</table>
			</section>
		</section>
		<!-- <div class="clr"></div> -->
		
		<div class="clr"></div>

		<section class="agent_section">
			<?php foreach($agents as $a => $v) { ?>
			<section class="fifth">
				<h2>
					<?php echo $a; ?> 
					<?php if($agents[$a]['count']) { ?><a href="<?php echo $agents[$a]['url']; ?>"><?php echo $agents[$a]['count']; ?> loans worth $<?php echo $agents[$a]['amount']; ?></a><?php } ?>
				</h2>
				
				<div class="half left all_transactions">
					<h3>All transactions</h3>
					<p>
						<a href="<?php echo $agents[$a]['url']; ?>">Disbursements</a>
						<span class="green"><?php echo nf($agents[$a]['amount'], true); ?></span><br />
						<?php foreach($agents[$a]['pf_segregation'] as $pf=>$pfd) { ?>
						<p style="opacity: 0.5;"><?php echo $pf.": ".$pfd['count']; ?> (<?php echo round($pfd['count']/$agents[$a]['count']*100); ?>%) <span class="green">$<?php echo $pfd['amount']; ?></span></p>
						<?php } ?>
					</p>
					<p>
						<a>Principal Repayments</a>
						<span class="green"><?php echo nf($agents[$a]['principal_repayments'], true); ?></span>
					</p>
					<p>
						<a>Other repayments</a>
						<span class="green"><?php echo nf($agents[$a]['other_repayments'], true); ?></span>
					</p>
					<p>
						<a>Expenses</a>
						<span class="green"><?php echo nf($agents[$a]['expenses'], true); ?></span>
					</p>
					<p>
						<a>Bad Debt Repayments</a>
						<span class="red"><?php echo nf($agents[$a]['bad_debt_repayments'], true); ?></span>
					</p>
				</div>

				<div class="half left">
					<?php if($v['low']['count']) { ?>
					<h3>Low Income</h3>
					<p>
						<a href="<?php echo $v['low']['url']; ?>"><?php echo $v['low']['count']; ?> loans</a>
						<span class="percent"><?php echo round($v['low']['count']/$agents[$a]['count']*100); ?>%</span>
					</p>
					<p>
						<a href="<?php echo $v['low']['url']; ?>">$<?php echo nf($v['low']['amount']); ?></a>
						<span class="percent"><?php echo round($v['low']['amount']/$agents[$a]['amount']*100); ?>%</span>
					</p>
					<p class="profit">
						<a>Profit: $<?php echo nf($v['low']['profit']); ?></a>
						<span class="percent"></span>
					</p>
					<p class="os_principal">
						<a>OS: $<?php echo nf($v['low']['os_principal']); ?></a>
						<span class="percent"></span>
					</p>
					<?php } ?>
				</div>
				<div class="half right">
					<?php if($v['high']['count']) { ?>
					<h3>High Income</h3>
					<p>
						<a href="<?php echo $v['high']['url']; ?>"><?php echo $v['high']['count']; ?> loans</a>
						<span class="percent"><?php echo round($v['high']['count']/$agents[$a]['count']*100); ?>%</span>
					</p>
					<p>
						<a href="<?php echo $v['high']['url']; ?>">$<?php echo nf($v['high']['amount']); ?></a>
						<span class="percent"><?php echo round($v['high']['amount']/$agents[$a]['amount']*100); ?>%</span>
					</p>
					<p class="profit">
						<a>Profit: $<?php echo nf($v['high']['profit']); ?></a>
						<span class="percent"></span>
					</p>
					<p class="os_principal">
						<a>OS: $<?php echo nf($v['high']['os_principal']); ?></a>
						<span class="percent"></span>
					</p>
					<?php } ?>
				</div>

				<div class="clr"></div>
				<div class="half left">
					<?php if($v['new']['count']) { ?>
					<h3>New Loans</h3>
					<p>
						<a href="<?php echo $v['new']['url']; ?>"><?php echo $v['new']['count']; ?> loans</a>
						<span class="percent"><?php echo round($v['new']['count']/$agents[$a]['count']*100); ?>%</span>
					</p>
					<p>
						<a href="<?php echo $v['new']['url']; ?>">$<?php echo nf($v['new']['amount']); ?></a>
						<span class="percent"><?php echo round($v['new']['amount']/$agents[$a]['amount']*100); ?>%</span>
					</p>
					<p class="profit">
						<a>Profit: $<?php echo nf($v['new']['profit']); ?></a>
						<span class="percent"></span>
					</p>
					<p class="os_principal">
						<a>OS: $<?php echo nf($v['new']['os_principal']); ?></a>
						<span class="percent"></span>
					</p>
					<?php } ?>
				</div>
				<div class="half right">
					<?php if($v['re']['count']) { ?>
					<h3>Re-Loans</h3>
					<p>
						<a href="<?php echo $v['re']['url']; ?>"><?php echo $v['re']['count']; ?> loans</a>
						<span class="percent"><?php echo round($v['re']['count']/$agents[$a]['count']*100); ?>%</span>
					</p>
					<p>
						<a href="<?php echo $v['re']['url']; ?>">$<?php echo nf($v['re']['amount']); ?></a>
						<span class="percent"><?php echo round($v['re']['amount']/$agents[$a]['amount']*100); ?>%</span>
					</p>
					<p class="profit">
						<a>Profit: $<?php echo nf($v['re']['profit']); ?></a>
						<span class="percent"></span>
					</p>
					<p class="os_principal">
						<a>OS: $<?php echo nf($v['re']['os_principal']); ?></a>
						<span class="percent"></span>
					</p>
					<?php } ?>
				</div>
				
				<div class="clr"></div>
				<div class="half left">
					<?php if($v['local']['count']) { ?>
					<h3>Local</h3>
					<p>
						<a href="<?php echo $v['local']['url']; ?>"><?php echo $v['local']['count']; ?> loans</a>
						<span class="percent"><?php echo round($v['local']['count']/$agents[$a]['count']*100); ?>%</span>
					</p>
					<p>
						<a href="<?php echo $v['local']['url']; ?>">$<?php echo nf($v['local']['amount']); ?></a>
						<span class="percent"><?php echo round($v['local']['amount']/$agents[$a]['amount']*100); ?>%</span>
					</p>
					<p class="profit">
						<a>Profit: $<?php echo nf($v['local']['profit']); ?></a>
						<span class="percent"></span>
					</p>
					<p class="os_principal">
						<a>OS: $<?php echo nf($v['local']['os_principal']); ?></a>
						<span class="percent"></span>
					</p>
					<?php } ?>
				</div>
				<div class="half right">
					<?php if($v['foreigner']['count']) { ?>
					<h3>Foreigner</h3>
					<p>
						<a href="<?php echo $v['foreigner']['url']; ?>"><?php echo $v['foreigner']['count']; ?> loans</a>
						<span class="percent"><?php echo round($v['foreigner']['count']/$agents[$a]['count']*100); ?>%</span>
					</p>
					<p>
						<a href="<?php echo $v['foreigner']['url']; ?>">$<?php echo nf($v['foreigner']['amount']); ?></a>
						<span class="percent"><?php echo round($v['foreigner']['amount']/$agents[$a]['amount']*100); ?>%</span>
					</p>
					<p class="profit">
						<a>Profit: $<?php echo nf($v['foreigner']['profit']); ?></a>
						<span class="percent"></span>
					</p>
					<p class="os_principal">
						<a>OS: $<?php echo nf($v['foreigner']['os_principal']); ?></a>
						<span class="percent"></span>
					</p>
					<?php } ?>
				</div>
			</section>
			<?php } ?>
		</section>
		<section class="book_section">
			<section class="quarter book_listing">
				<table class="listing">
				<tr>
					<th>&nbsp;</th>
					<?php foreach($books as $b) { ?>
						<td style="text-align: right;"><?php echo $b['name']; ?></td>
					<?php } ?>
						<td style="text-align: right;">Total</td>
				</tr>
				<?php foreach($book_heads as $h => $bh) { 
					$class="";
					if(in_array($h, array('opening_balance', 'closing_balance')))
						$class="blue";
					else if(in_array($h, array('principal_repayments', 'other_repayments', 'i_repayments', 'li_repayments', 'lf_repayments', 'cv_repayments', 'tf_repayments', 'rf_repayments', 'af_repayments', 'cdf_repayments', 'legal_repayments', 'receipts', 'transfer_in')))
						$class="green";
					else if($h == 'total_receipts')
						$class = "greenbg";
					else if($h == 'total_payments')
						$class = "redbg";
					else
						$class="red";

					// if($h == "principal_repayments")
					// 	$category = "<th rowspan='12'>Receipts</th>";
					// else if($h == "disbursements")
					// 	$category = "<th rowspan='3'>Payments</th>";
					// else
					// 	$category = "";
				?>

				<tr>
					<?php echo $category; ?>
					<th><?php echo $bh; ?></th>
					<?php 
						$subtotal = 0; 
						foreach($books as $b) { ?>
						<td class="<?php echo $class; ?>"><?php echo nf($b[$h]); ?></td>
					<?php 
						$subtotal += $b[$h];
					} ?>
						<td style="text-align: right;"><?php echo $subtotal; ?></td>
				</tr>

				<?php } ?>
				</table>
			</section>
	
	</body>
</html>
