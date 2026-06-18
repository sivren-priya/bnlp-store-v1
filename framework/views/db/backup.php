<?php

$title = 'Database Backup';
$content = <<<EOT
	<form action="" method="post">
		<table class="normal">
		<tr>
			<td>After clicking this button you shall get a backup file download link</td>
			<td>
				<select name="type">
					<option value="optimum">Optimum</option>
					<option value="full">Full</option>
				</select>
			</td>
			<td><input type="submit" name="submit" value="Backup Now" class="save"/></td>
		</tr>
		</table>
	</form>
EOT;

$data = array('title' => $title , 'content' => $content);

$this->load->view('basict' , $data);