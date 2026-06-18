<?php
$title = 'Help and Assistance';
$p = EXTERNAL;
$content = <<<EOT
	<p>
			For Help and Assistance please contact us using the following details below:
			<br /><br />
			Mail: support@sivren.com<br /><br />
			Contact No.: 90052356<br /><br />
			Our website: http://www.sivren.com/<br /><br />
		</p>
EOT;

$data = array('title' => $title , 'content' => $content);

$this->load->view('basic' , $data);
