<?php
$sql_content = "<table class='report'>";
$sql_content .= "<tr><th><strong>Name</strong></th><th width=\"75\">Date</th><th>SQL</th><th>Status</th></tr>";
foreach($sqls as $k=>$v)
{
	$label = ucfirst(str_replace("_", " ", $k));
	if($v['status'] != "1")
	{
		$link = site_url("db_upgrade/apply/$k");
		$action = "<a href=\"$link\">Apply</a>";
	}
	else
	{
		$action = "Applied";
	}
	$sql_content .= "<tr>
		<td><strong>$label</strong></td>
		<td width=\"75\">{$v['date']}</td>
		<td>{$v['sql']}</td>
		<td>$action</td>
	</tr>";
}
$sql_content .= "</table>";
	

	

$content = <<<EOT
	<div class="page_heading">
		<h1 class="pagetitle">DB Upgrades:<h1>
	</div>
	$sql_content
EOT;

$data = array('title' => $title , 'content' => $content);

$this->load->view('basic' , $data);
