<?php
$email_profiles = array();
$result = $this->db->query("SELECT * FROM vt_email_profiles");
while($r = mysqli_fetch_assoc($result))
{
	$id = $r['id'];
	$name = $r['name'];
	$email_profiles[$id] = $name;
}
	
$email_profile_dd = drop_down_a('email_profile_id' , $email_profiles);

//now echo the email forms
?>
<div id="email_form" class="report_form hidden_form" data-title="Send an Email">
	<form action="<?php echo site_url($this->class_name.'/send_email'); ?>" id="email" method="post">
		<table class="normal">
			<tr>
				<td>From</td>
				<td><?php echo $email_profile_dd; ?></td>
			</tr>

			<tr><td>To</td><td><textarea name="email_to" id="email_to" style="width:100%;"></textarea></td></tr>
			<tr><td>Subject</td><td><input type="text" name="email_subject" style="width:100%;" /></td></tr>
			<tr><td>Message</td><td><textarea name="email_message" id="email_message_editor" class="html-editor" style="width:500px; height:200px;" ></textarea></td></tr>
			<tr><td>Send</td><td><input type="submit" name="submit" value="Send" /></td></tr>
			<tr><td>OR</td><td><a onclick="open_mail_client()">Open Mail Client</a></td></tr>
		</table>
	</form>
</div>

<div id="mass_email_form" class="report_form hidden_form" data-title="Batch Email">
	<form action="<?php echo site_url($this->class_name . '/mass_mail'); ?>" id="mass_email" method="post">
		<table class="normal">
			<tr>
				<td>From</td>
				<td><?php echo $email_profile_dd; ?></td>
			</tr>

			<tr><td>To</td><td id="mass_email_recipients"><textarea name="email_to" id="email_to" style="width:100%;"></textarea></td></tr>
			<tr><td>Subject</td><td><input type="text" name="email_subject" style="width:100%;" /></td></tr>
			<tr><td>Message</td><td><textarea name="email_message" id="mass_email_message_editor" class="html-editor" style="width:500px; height:200px;" ></textarea></td></tr>
			<tr><td>Send</td><td><input type="submit" name="submit" value="Send" /></td></tr>
			<tr><td>OR</td><td><a onclick="open_mail_client()">Open Mail Client</a></td></tr>
		</table>
	</form>
</div>
