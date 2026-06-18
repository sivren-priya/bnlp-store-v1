<?php
$title = 'Database Restore';
$content = <<<EOT
	
	<form action="" method="post" enctype="multipart/form-data">
		<table class="normal">
		<tr><td>Select a backup file : </td><td><input type="file" name="restore" /></td></tr>
		<tr><td colspan="2"><input type="submit" name="submit" value="Restore Now"/></td></tr>
		</table>
	</form>
EOT;

$data = array('title' => $title , 'content' => $content);

$this->load->view('basict' , $data);

		
		
		
	
