<?php
$date_format = get_option('date_input_format');
$php_date_format = str_replace("%", "", $date_format);
$current_date = date($php_date_format);
$current_year = date("Y");
$format = get_format_hint($date_format);
$jquery_format = str_replace('yy' , 'y' , $format);

$content = <<<EOT
	<div class="page_heading">
		<h1 class="pagetitle">Generate SMS Payment Due Report:<h1>
	</div>
	<form action="" method="post" enctype="multipart/form-data">
		<table class="normal" style="line-height: 200%;">
		<tr>
			<td><strong>SMS Payment Due</strong></td>
			<td>
				Date: <input type="text" name="date_spd" value="$current_date" class="datepicker" data-format="$jquery_format"/>
			</td>
			<td>
				<input type="submit" name="submit" value="SMS Payment Due"/>
			</td>
		</tr>
		</table>
	</form>
EOT;

$data = array('title' => $title , 'content' => $content);

$this->load->view('basic' , $data);
