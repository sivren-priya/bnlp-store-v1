<?php
$title = 'Help and Assistance';
$content = <<<EOT
	<p>
			For Help and Assistance please contact us using the following details :
			<br /><br />
			Mail :
			<br /><br />
			info@omikron.in
			<br /><br /><br />
			Our website :
			http://www.omikron.in/
	</p>
EOT;

$data = array('title' => $title , 'content' => $content);

$this->load->view('basict' , $data);
