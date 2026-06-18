<div id="logout">
	
	<?php 
	
	//The role switching box
	if( session_get('can_switch_role') === true and get_option('enable_role_switching') == 1)
	{
		$rows = $this->db->get_rows("SELECT id , name FROM vt_roles");
		
		$o = "
		<div id=\"role_switch_box\" style=\"float:left; margin:8px 8px 0 0;\">
			<span onclick=\"$('#role_switch_form').toggle();\" style=\"cursor:pointer;\">Switch Role</span>
			
			<div id=\"role_switch_form\">
			<h3>Select Roles to activate</h3>
			
			<form action=\"" . site_url('authentication/switch_role') . "\" method=\"post\">
			<ul>
		";
				
		foreach($rows as $row)
		{
			//mark as checked if its in current allowed roles
			$checked = in_array($row['id'] , session_get('role_ids')) ? 'checked="checked"' : '';
			
			$o .= "<li><input type=\"checkbox\" name=\"roles[{$row['id']}]\" value=\"1\" id=\"role_{$row['id']}\" $checked /> <label for=\"role_{$row['id']}\">{$row['name']}</label> </li>";
		}
				
		$o .= "
			</ul>
			<hr><br />
			<input type=\"submit\" name=\"submit_switch\" value=\"Switch\" />
			|
			<a style=\"color:#000; font-weight:normal;\" href=\"". site_url('authentication/revert_roles') . "\">Revert</a>
			
			</form>
			</div>
		</div>";
		
		echo $o;
	}
	
	//Show profile image if any :D
	if( $_SESSION['profile_image'] )
	{ 
		?>
		<div id="profile_image">
			<img src="profile_images/<?php echo $_SESSION['profile_image']; ?>" width="32"/>
		</div>
		<?php 
	} 
	
	?>
	
	<div id="links">
		<a onclick="$('#session_information').toggle();" class="hilink"><i class="icon-user"></i></a>
	
		<div id="session_information">
			<table>
				<tr><th><?php echo translate('Username:'); ?> </th><td><?php echo session_get('username'); ?></td></tr>
				<tr><th><?php echo translate('Role:'); ?> </th><td><?php echo session_get('role_label'); ?></td></tr>
				<tr><th><?php echo translate('Login Time:'); ?> </th><td><?php echo date('d-M-Y h:i:s A' , session_get('login_time')); ?></td></tr>
				<tr><th><?php echo translate('Current IP:'); ?> </th><td><?php echo $_SERVER['REMOTE_ADDR']; ?></td></tr>
				<tr><th><?php echo translate('Language:'); ?> </th><td><?php echo session_get('language'); ?></td></tr>
				<tr><th><?php echo translate('Locale:'); ?> </th><td><?php echo setlocale(LC_ALL, 0); ?></td></tr>
				<tr><th><?php echo translate('Timezone:'); ?> </th><td><?php echo date_default_timezone_get()." ".date('P'); ?></td></tr>
				<?php 
				//Link to user settings page
				if( session_get('uid') > 0 )
				{
					echo "<tr><th colspan='2'><a class=\"logout\" href=\"" . site_url('user_setting') . "\">" . translate('Settings') . "</a></th></tr>";
				}
				?>
			</table>
		</div>
	</div>

</div>
