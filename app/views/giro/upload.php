<?php
$title = 'Upload Giro File';
$content = <<<EOT
	
	<form action="" method="post" enctype="multipart/form-data">
		<table class="normal">
		<tr><td>Select a Giro file : </td><td><input type="file" name="giro_file" required /></td></tr>
		<tr><td colspan="2"><input type="submit" name="submit" value="Upload"/></td></tr>
		</table>
	</form>
EOT;

$data = array('title' => $title , 'content' => $content);

$this->load->view('basict' , $data);
?>