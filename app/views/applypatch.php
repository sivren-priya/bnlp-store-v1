<?php

$content = <<<EOT
	<div class="page_heading">
		<h1 class="pagetitle">Apply Patch:<h1>
	</div>
	<h4>Warning: Take backup before triggering any option.</h4>
	<br />
	<form action="" method="post" enctype="multipart/form-data">
		<table class="normal" style="line-height: 200%;">
			<tr>
				<td>Account No.</td>
				<td><input type="text" name="reset_account_number_ps" /></td>
				<td><input type="submit" name="submit" value="Reset Payment Schedule"/></td>
			</tr>
			<tr>
				<td>Repayment ID</td>
				<td><input type="text" name="reset_repayment_vouchers" /></td>
				<td><input type="submit" name="submit" value="Reset Repayment Vouchers"/></td>
			</tr>
			<tr>
				<td>Disbursement ID</td>
				<td><input type="text" name="reset_disbursement_vouchers" /></td>
				<td><input type="submit" name="submit" value="Reset Disbursement Vouchers"/></td>
			</tr>
		</table>
	</form>
EOT;

$data = array('title' => $title , 'content' => $content);

$this->load->view('basic' , $data);
