<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<menu>
	<li1 title="Admin" link="#">
		<ul2>
			<li2 link="#" title="Database" >
				<ul3>
					<li3 link="db/backup" title="Backup Database" />
					<li3 link="db/restore" title="Restore Database" />
				</ul3>
			</li2>
			
			<li2 link="#" title="User &amp; Security" >
				<ul3>
					<!--<li3 link='vt_designation' title='Designations' />-->
					<li3 link='role' title='Manage Roles' />
					<li3 link='user' title="Manage Users" />
					
					<?php
					
					if(get_option('enable_ip_authentication') == 1 || true) //true added because the admin needs to enter his IP first before enabling the IP authentication
					{
						echo "<li3 link='allowed_ip' title='Allowed IP' />";
					}
					?>
					
				</ul3>
			</li2>
			
			<li2 link="dashboard" title="Dashboard">
				<ul3>
					<li3 link='dashboard_perm' title='Dashboard Permissions' />
					<li3 link='dashboard' />
					<li3 link='dashlet'  />
				</ul3>
			</li2>
					
			<li2 link="#" title="Diagnostics" >
				<ul3>
					<li3 link="analytics/clear_cache" title="Clear Cache" />
					<?php
						if(get_option('show_sms_log') == 1)
						{
							echo '<li3 link="vt_sms_log" title="SMS Log" />';
						}
					?>
				</ul3>
			</li2>
			
			<li2 link="#" title="Email Settings" >
				<ul3>
					<li3 link="smtp_server" />
					<li3 link="email_profile" />
				</ul3>
			</li2>
			
			<li2 link="setting" title="Settings" />
			
			<?php
			/*
				If multilingual is enabled then show the translation table editing option
			*/
			if(config_item('multilingual') == 1 or get_option('enable_multilingual') == 1)
			{
				echo "
				<li2 link='#' title='Internationalisation' >
					<ul3>
						<li3 link='vt_translation' title='Translation Table' />
					</ul3>
				</li2>";
			}
			
			/*
				If multilingual is enabled then show the translation table editing option
			*/
			/*
			if(config_item('enable_api') === true or config_item('enable_api') === 1 or get_option('enable_api') == 1)
			{
				echo "<li2 link='api_key' title='Api Keys' />";
			}
			*/
			?>
		</ul2>
	</li1>
</menu>
