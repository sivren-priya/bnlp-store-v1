<!DOCTYPE html>
<html lang="en">
	<head>
	  	<meta charset="utf-8">
		<title></title>
		<link href="<?php echo EXTERNAL; ?>themes/omikron/css/menu.css" rel="stylesheet">
		
		
		<style>
			
			table {
				border-right: 1px solid white;
				border-bottom: 1px solid white;
				margin-bottom: 10px;
				border-collapse:collapse;
			}
			table th {
				background: rgba(0, 0, 0, 0.2);
			}
			table td, table th {
				border-top: 1px solid white;
				border-left: 1px solid white;
				padding: 5px;
				font-size: 10px;
			}
			#session_message {
				padding: 10px 10px 5px 10px;
				border-bottom: 1px solid #999;
			}
			#session_message:empty {
				display: none;
			}
			#session_message li {
				padding: 10px;
				margin-bottom: 5px;
				display: block;
				font-weight: bold;
				list-style-type: none;
			}
			#session_message .message_error li {
				color: #FFF;
				background: #7C1D1D;
			}
			#session_message .message_success li {
				color: #FFF;
				background: #1D7C3B;
			}
			#session_message .message_info li {
				color: #FFF;
				background: #4DCCCC;
			}
			#session_message a{color: #fff; border-bottom: 1px solid white; padding-bottom: 2px; text-decoration: none;}
			
		</style>
	</head>
	<body >
<table width="500">
<tr><td colspan="3"><div id="session_message"><?php echo $this->message->get_session_messages(); ?></div></td></tr>
	<tr>
		<th>Customer</th><th>Subscibed</th><th>Action</th>
		
		<?php if(!empty($name)){?>
			<tr>
				<td><?php print $name;?></td>
				
				<td><?php print $LonCon;?></td>
				<td>
					<?php 
						if($LonCon=='Yes'){
							print "<a href='".BASEURL."index.php/mlcb_application/unsubscribe/$id/a1' onclick=\"return confirm('Are you sure to unsubscribe?')\">Unsubscribe</a>";
						}else{
							print "&nbsp;";
						}
					?>
				</td>
			</tr>	
		<?php } ?>
		<?php if(!empty($a2_name)){?>
			<tr>
				<td><?php print $a2_name;?></td>
				
				<td><?php print $a2_LonCon;?></td>
				<td>
					<?php 
						if($a2_LonCon=='Yes'){
							print "<a href='".BASEURL."index.php/mlcb_application/unsubscribe/$id/a2' onclick=\"return confirm('Are you sure to unsubscribe?')\">Unsubscribe</a>";
						}else{
							print "&nbsp;";
						}
					?>
				</td>
			</tr>	
		<?php } ?>
		<?php if(!empty($a3_name)){?>
			<tr>
				<td><?php print $a3_name;?></td>
				
				<td><?php print $a3_LonCon;?></td>
				<td>
					<?php 
						if($a3_LonCon=='Yes'){
							print "<a href='".BASEURL."index.php/mlcb_application/unsubscribe/$id/a3' onclick=\"return confirm('Are you sure to unsubscribe?')\">Unsubscribe</a>";
						}else{
							print "&nbsp;";
						}
					?>
				</td>
			</tr>	
		<?php } ?>
		<?php if(!empty($a4_name)){?>
			<tr>
				<td><?php print $a4_name;?></td>
				
				<td><?php print $a4_LonCon;?></td>
				<td>
					<?php 
						if($a4_LonCon=='Yes'){
							print "<a href='".BASEURL."index.php/mlcb_application/unsubscribe/$id/a4' onclick=\"return confirm('Are you sure to unsubscribe?')\">Unsubscribe</a>";
						}else{
							print "&nbsp;";
						}
					?>
				</td>
			</tr>	
		<?php } ?>
		<?php if(!empty($a5_name)){?>
			<tr>
				<td><?php print $a5_name;?></td>
				
				<td><?php print $a5_LonCon;?></td>
				<td>
					<?php 
						if($a5_LonCon=='Yes'){
							print "<a href='".BASEURL."index.php/mlcb_application/unsubscribe/$id/a5' onclick=\"return confirm('Are you sure to unsubscribe?')\">Unsubscribe</a>";
						}else{
							print "&nbsp;";
						}
					?>
				</td>
			</tr>	
		<?php } ?>
		<?php if(!empty($cr_name) && $a2_uid != $cr_uid){?>
			<tr>
				<td><?php print $cr_name;?></td>
				
				<td><?php print $cr_LonCon;?></td>
				<td>
					<?php 
						if($cr_LonCon=='Yes'){
							print "<a href='".BASEURL."index.php/mlcb_application/unsubscribe/$id/cr' onclick=\"return confirm('Are you sure to unsubscribe?')\">Unsubscribe</a>";
						}else{
							print "&nbsp;";
						}
					?>
				</td>
			</tr>			
		<?php } ?>
	</tr>
</table>
</body>
</html>
<?php
/*
$title = 'Consent withdrawal';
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
*/