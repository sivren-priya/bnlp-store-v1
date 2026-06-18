<?php
$title = 'Giro File - Preview Data';

$theads = <<<EOT
	<tr>
		<th>Giro Account Number</th>
		<th>Card Name</th>
		<th>Giro Approval Date</th>
		<th>DDA Number</th>
		<th>Giro Approval Time</th>
		<th>Loan Account Number of Approval DDA</th>
		<th>Loan found in system?</th>
		<th>Remove?</th>
	</tr>
EOT;

$trows = '';
$cnt_found = 0;
$total_cnt_loans_to_remove = 0;
foreach($giro_data as $k => $d) {
	$trclass = ($k % 2 == 1)? ' class="grey"': '';
	if($d['disbursement_id']) $cnt_found++;
	
	$found = ($d['disbursement_id'])? '<span class="greentext">Yes</span>': '<span class="redtext">No</span>';
	if($d['to_remove']) $found = '';
	
	$remove = ($d['to_remove'])? '<span class="greentext">Yes</span>': '<span class="redtext">No</span>';
	
	$to_remove_loans_text = '';
	if($d['to_remove_cnt'] > 1) $to_remove_loans_text = "<em>({$d['to_remove_cnt']} loans)</em>";
	if($d['to_remove_cnt'] == 1) $to_remove_loans_text = "<em>(1 loan)</em>";
	
	$total_cnt_loans_to_remove += $d['to_remove_cnt'];
	
	$trows .= <<<EOT
		<tr$trclass>
			<td>{$d['giro_account_number']}<input type="hidden" name="giros[$k][giro_account_number]" value="{$d['giro_account_number']}"></td>
			<td>{$d['card_name']}<input type="hidden" name="giros[$k][card_name]" value="{$d['card_name']}"></td>
			<td>{$d['giro_approval_date']}<input type="hidden" name="giros[$k][giro_approval_date]" value="{$d['giro_approval_date']}"></td>
			<td>{$d['dda_number']}<input type="hidden" name="giros[$k][dda_number]" value="{$d['dda_number']}"></td>
			<td>{$d['giro_approval_time']}<input type="hidden" name="giros[$k][giro_approval_time]" value="{$d['giro_approval_time']}"></td>
			<td>{$d['account_number']}<input type="hidden" name="giros[$k][account_number]" value="{$d['account_number']}"></td>
			<td>$found<input type="hidden" name="giros[$k][disbursement_id]" value="{$d['disbursement_id']}"></td>
			<td>$remove $to_remove_loans_text
				<input type="hidden" name="giros[$k][to_remove]" value="{$d['to_remove']}">
				<input type="hidden" name="giros[$k][to_remove_ids]" value="{$d['to_remove_ids']}">
			</td>
		</tr>
EOT;
}
$save_button_text = "Save giro details for $cnt_found loan(s) / Remove Giro details of found loan(s)";
$save_button = ($cnt_found || $total_cnt_loans_to_remove)? '<input type="submit" name="submit_save_back" value="'.$save_button_text.'" class="save">': '';

$atts = 'class="center" style="text-align:center;font-weight:bold;line-height:20px"';
$notice = (!$cnt_found)? "<p $atts>You can't save any entries. Only those giro entries found in the system can be saved in loan applications.</p>": '';
$notice .= (!$total_cnt_loans_to_remove)? "<p $atts>You can't remove any loan giro details. Only those loans found in the system which giro details can be removed.</p>": '';

$content = <<<EOT
	<form method="post">
	<table class="report">
		<thead>
			$theads
		</thead>
		<tbody>
			$trows
		</tbody>
	<table><br>
	$save_button
	<div style="clear:both;"></div><br><br>
	</form>
	$notice
EOT;

$data = array('title' => $title , 'content' => $content);

$this->load->view('basict' , $data);
?>