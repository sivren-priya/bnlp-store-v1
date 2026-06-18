<?php
$content = "<h1 class='pagetitle' style='float: none; display: block;'>$title</h1>";
$content .= "<table class='report' style='width: auto; float: left; margin-right: 10px; max-width: 45%;'>";
$content .= "<tr><th colspan='5'>Physical Statement</th></tr>";
$content .= "<tr>
		<th style='width: 75px;'>Date</th>
		<th>Details</th>
		<th>Deposit</th>
		<th>Withdrawal</th>
	</tr>";
$previous_date = "";
$dc = 0;
foreach($bank_entries as $date => $a)
{
	foreach($a as $k=>$v)
	{
		if(!$v)
		{
			$content .= "<tr><td colspan='5'>&nbsp;</td></tr>";
		}
		else
		{
			$content .= "<tr>
				<td>{$v['date']}</td>
				<td>{$v['details']}</td>
				<td>{$v['receipt']}</td>
				<td>{$v['payment']}</td>
			</tr>";
		}
	}
}
$content .= "</table>";

$content .= "<table class='report' style='width: auto; float: left; margin-right: 10px;'>";
$content .= "<tr><th colspan='5'>System Statement</th></tr>";
$content .= "<tr>
		<th style='width: 75px;'>Date</th>
		<th>Ledger</th>
		<th>Receipt</th>
		<th>Payment</th>
	</tr>";
$previous_date = "";
$dc = 0;
foreach($system_entries as $date => $a)
{
	foreach($a as $k=>$v)
	{
		if(!$v)
		{
			$content .= "<tr><td colspan='5'>&nbsp;</td></tr>";
		}
		else
		{
			$content .= "<tr>
				<td>{$v['date']}</td>
				<td>{$v['ledger']}</td>
				<td>{$v['receipt']}</td>
				<td>{$v['payment']}</td>
			</tr>";
		}
		$differences[] = array(
			'receipt' => str_replace(',', '', $bank_entries[$date][$k]['receipt']) - str_replace(',', '', $system_entries[$date][$k]['receipt']), 
			'payment' => str_replace(',', '', $bank_entries[$date][$k]['payment']) - str_replace(',', '', $system_entries[$date][$k]['payment']), 
		);
	}
}
$content .= "</table>";

$content .= "<table class='report' style='width: auto; float: left;'>";
$content .= "<tr><th colspan='5'>Difference</th></tr>";
$content .= "<tr>
		<th>Receipt</th>
		<th>Payment</th>
	</tr>";
foreach($differences as $v)
{
	$total_rdiff += $v['receipt'];
	$total_pdiff += $v['payment'];
	$content .= "<tr>
		<td>{$v['receipt']}</td>
		<td>{$v['payment']}</td>
	</tr>";
}
$content .= "<tr>
		<th>$total_rdiff</th>
		<th>$total_pdiff</th>
	</tr>";
$content .= "</table>";

$data = array('title' => $title , 'content' => $content);

$this->load->view('basic' , $data);
