<?php
/**
	@brief
	Generic page generation template , takes title as input along with content , and setups accordingly
*/

$content = <<<EOT
<div class="page_heading">
	<h1 class="pagetitle">$title<h1>
	<div style="clear:both;"></div>
</div>
$content
EOT;

$data = array('title' => $title , 'content' => $content);

$this->load->view('basic' , $data);