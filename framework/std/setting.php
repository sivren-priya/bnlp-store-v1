<?php
class setting extends form
{
	function __construct()
	{
		parent::form('options');
		
		$this->load->helper('os');
		
		$input_fields = array(
							
			'General' => array(
				
				'Localisation' => array(
					 
					'application_title' => array(
						'default' => config_item('application_title') ,
					) ,
					
					'application_language' => array(
						'type' => 'list' ,
						'data_set' => get_available_languages() ,
						'default' => config_item('application_language')
					), 
					
					'application_logo' => array(
						'type' => 'file' ,
						'file_type' => 'jpg|png|gif' ,
						'max_size' => 1024 ,
						'save_location' => 'files/images' ,
						'save_ext' => 'jpg' ,
						//'name_field' => 'md5($application_title.rand().date()).".jpg"' ,
						'get_name' => array($this, 'photo_name') ,
						'width' => 'full'
						) ,
					
					'time_zone' => array(
						'type' => 'list' ,
						'data_set' => $this->get_timezones() ,
						'default' => config_item('time_zone') ,
					) ,
					
					'locale' => array(
						'type' => 'list' ,
						'data_set' => $this->get_locales() ,
						'default' => config_item('locale') ,
						'remarks' => 'Locale settings shall control number formatting'
					) ,
					
					'date_input_format' => array(
						'type' => 'list' ,
						'data_set' => $this->get_date_input_formats() ,
						'default' => config_item('date_input_format') ,
						'remarks' => 'Select the format in which you wish to input dates in forms'
					) ,
									
					'date_display_format' => array(
						'type' => 'list' ,
						'data_set' => $this->get_date_display_formats() ,
						'default' => config_item('date_display_format') ,
					) ,
									
					'theme' => array(
						'type' => 'list' ,
						'data_set' => get_available_themes() ,
						//'default' => config_item('theme') ,
						'default' => 'blue2' ,
					) ,
					
					'enable_view_date_filter' => array(
						'type' => 'boolean' ,
						'default' => 1 ,
						'remarks' => 'This will display a date filter on view tables'
					)
				) ,
				
				'Display' => array(
					
					'smart_date' => array(
						'type' => 'boolean' ,
						'default' => config_item('smart_date') ,
						'remarks' => 'This will hide the year value from dates of current year , making it shorter and easier to read'
					) ,
				) ,
				
				'Communication' => array(
					'default_email_profile' => array(
						'type' => 'dropdown',
						'dropdowndata' => array('' , 'vt_email_profiles' , 'id' , 'name')
					) ,
				) ,
				
				'Scheduler' => array(
					'enable_scheduler' => array(
						'type' => 'boolean',
						'default' => 1 , 
						'remarks' => 'Scheduler should be enabled if you need to do automatic tasks like automatic database backup'
					) ,
					
					'cron_schedule' => array(
						'default' => '* * * * *' ,
						'remarks' => 'Must Be valid cron format.'// Current Cron : '.$current_cron
					) ,
				) ,
				
				//Database related settings
				'Database' => array(
					//Should automatic database backup be enabled. backups are HOMEPATH/backups
					'enable_auto_dbbackup' => array(
						'label' => 'Automatic Database Backup' ,
						'type' => 'boolean' ,
						'default' => 1 ,
					) ,
					
					//Default is at 00:00 everyday
					'dbbackup_schedule' => array(
						'label' => 'Database Backup Schedule' ,
						'default' => '0 0 * * *' ,
						'fill_default' => true ,
						'remarks' => 'Must Be valid cron format'
					) ,
					
					'dbbackup_email' => array(
						'label' => 'Email to send database backup' ,
						'remarks' => 'Email address where the database backups should be emailed. Enter multiple emails separated by comma'
					) ,
				)
				
			) ,
			
			'Advanced' => array(
				
				//IP based authentication and system access
				'IP Authentication' => array(
					'enable_ip_authentication' => array(
						'type' => 'boolean' ,
						'remarks' => 'This will enable ip based authentication. Only "allowed ip" will be allowed to access the system'
					) , 
				) ,
				
				//SSL related settings
				'SSL' => array(
					'force_ssl' => array(
						'type' => 'boolean' ,
						'remarks' => 'Force the application to use https:// instead of http://'
					) , 
				) ,
				
				//Remote api related settings
				'Remote API' => array(
					'enable_api' => array(
						'type' => 'boolean' ,
						'remarks' => 'Enable remote api to enable other applications to access data from this application'
					) , 
				) , 
				
				//Multilingual related settings
				'Enable Multilingual' => array(
					'enable_multilingual' => array(
						'type' => 'boolean' ,
						'remarks' => 'Enable Multiple Languages for use in this system. Translation will work only if language pack is available.'
					) , 
				) ,
				
				//Enable admin role users to switch roles during login sessions
				'Role Switching' => array(
					'enable_role_switching' => array(
						'type' => 'boolean' ,
						'remarks' => 'Enable Role switching option for admin users'
					) , 
				) ,
				
				//Enable admin role users to switch roles during login sessions
				'2nd Factor Authentication' => array(
					'enable_2nd_factor_auth' => array(
						'type' => 'boolean' ,
						'remarks' => 'Enable 2nd factor authentication'
					) , 
				) ,
				
				//Enable admin role users to switch roles during login sessions
				'Audit Log' => array(
					'enable_audit_log' => array(
						'type' => 'boolean' ,
						'remarks' => 'Enable the Audit Log'
					) , 
				)
				
			) ,
			/*
			'API Integrations' => array(
				'Google Calendar' => array(
					'google_calendar_email', 
					'google_calendar_password' => array('type' => 'password', 'hash' => 'none'),
				)
			) , 
			*/
			
		);
						
		//Settings available only to roots
		if(is_root())
		{
		
			$input_fields['Root'] = array(
				
				/*
					Settings related to application functioning
				*/
				'Application' => array(
					'enable_search_all' => array(
						'type' => 'boolean' , 
						'remarks' => 'Enable the Search all field option.' , 
					) ,
					
					'php_encoding' => array(
						'type' => 'list' ,
						'data_set' => $this->get_supported_encodings() ,
					) ,
					
					'environment' => array(
						'type' => 'list' ,
						'data_set' => array(
							'development' => 'development' ,
							'testing' => 'testing' ,
							'production' => 'production' ,
						) ,
					) ,
					
					'enable_root_button' => array(
						'type' => 'boolean' ,
						'default' => 0 ,
						'fill_default' => true
					) ,
					
					'show_sms_log' => array(
						'type' => 'boolean' ,
						'default' => 0 ,
						'fill_default' => true
					) ,
					
				) ,
				
				'Messaging system' => array(
					'enable_messaging' => array(
						'type' => 'boolean' , 
						'remarks' => 'Enable messaging system' , 
					) ,
					
					'message_source' => array(
						'remarks' => 'Url of XML source' ,
					) ,
					
					'message_update_schedule' => array(
						'remarks' => 'Must be valid cron format' ,
					) ,
				) ,
				
				/*
					Settings related to debugging application
				*/
				'Debugging' => array(
					
					//Profiler will display benchmarking data after footer
					'enable_profiler' => array(
						'type' => 'boolean' ,
						'default' => config_item('enable_profiler') ,
					) ,
					
					//Enable or disable cumulation in application as a whole
					'enable_cumulation_box' => array(
						'type' => 'boolean' ,
						'default' => 1
					) ,
					
					//Enable or disable advanced search in application
					'enable_filter_box' => array(
						'type' => 'boolean' ,
						'default' => 1
					) ,
					
					//Enable or disable advanced search in application
					'enable_group_report' => array(
						'type' => 'boolean' ,
						'default' => 1
					) ,
					
					//Enable or disable advanced search in application
					'enable_import' => array(
						'type' => 'boolean' ,
						'default' => 1
					) ,
					
					//Enable or disable advanced search in application
					'enable_export' => array(
						'type' => 'boolean' ,
						'default' => 1
					)
				) ,
				
				/*
					Other system settings
				*/
				'Mysql Backup' => array(
					'path_to_mysqldump' => array(
						'remarks' => 'Path to mysqldump command. This will be used to create database backups. Leave empty if mysqldump is available in terminal path'
					),
				), 
			);
		}						
								
		/*
			Application specific settings file , take them from app/res/settings.php
		*/
		if(file_exists(APPPATH.'/res/settings.php'))
		{
			require_once(APPPATH.'/res/settings.php');
			
			if(class_exists('app_settings'))
			{
				$a = new app_settings();
				$additional = $a->get_params();
				
				if(is_array($additional))
				{
					//simply merge with current array
					$input_fields = array_merge($additional, $input_fields);
				}
			}
		}
						
		$this->set_input_fields($input_fields);
		$this->set_config('disable_add' , 1);
	}
	
	/**
		Get the name to save the photo
		The php $_FILES array properties are passed on to this function
		can use it in any way if needed
	*/
	function photo_name()
	{
		$name = md5( rand().microtime(true) ) . '.jpg';
		return $name;
	}
	
	/**
		@brief
		Get the list of supported encodings using the mb_list_encodings function
	*/
	function get_supported_encodings()
	{
		$e = mb_list_encodings();
		
		$list = array();
		
		foreach($e as $c => $val)
		{
			$list[$val] = $val;
		}
		
		return $list;
	}
	
	/**
		@brief
		Get a list of locales available on the current system
	*/
	function get_locales()
	{
		//Load the configuration library first
		$this->load->library('config');
		
		//Now load some configuration files like language codes , country codes
		$this->config->load('iso_639_1');
		
		//country codes
		$this->config->load('iso_3166');
		
		//for terminal command
		$this->load->helper('os');
		
		$language_codes = $this->config->item('language_codes');
		$country_codes = $this->config->item('country_codes');
		
		$locale_data = array();
		
		//Get locales from Linux terminal command locale
		$locales = terminal('locale -a');
		
		if($locales['status'] == 1)
		{
			return $locale_data[] = 'No locales available';
		}
		
		$locales = explode("\n" , $locales['output'] );
		
		foreach($locales as $c => $l)
		{
			if(strlen($l))
			{
				$parts = explode('.' , $l);
				$lc = $parts[0];
				
				list($lcode , $ccode) = explode('_' , $lc);
				
				$lcode = strtolower($lcode);
				
				$language = $language_codes[$lcode];
				$country = $country_codes[$ccode];
				if(strlen($language) and strlen($country))
				{
					$locale_data[$l] = "$language - $country - {$parts[1]}";
				}
			}
		}
		return $locale_data;
		
	}
	
	/**
		@brief
		Get a list of timezones available for use in the application
	*/
	function get_timezones()
	{
		$o = array();
		
		$t_zones = timezone_identifiers_list();
		
		foreach($t_zones as $a)
		{
			$t = '';
			
			try
			{
				//this throws exception for US/Pacific-New, happened on vmccoolplace.info
				$zone = new DateTimeZone($a);
				
				$seconds = $zone->getOffset( new DateTime("now" , $zone) );
				$hours = sprintf( "%+02d" , intval($seconds/3600));
				$minutes = sprintf( "%02d" , ($seconds%3600)/60 );
		
				$t = $a ."  [ $hours:$minutes ]" ;
				
				$o[$a] = $t;
			}
			//exceptions must be catched, else a blank page :(
			catch(Exception $e)
			{
				//die("Exception : " . $e->getMessage() . '<br />');
				//what to do in catch ? , nothing just relax
			}
		}
		
		ksort($o);
		
		return $o;
	}
	
	/**
		@brief
		List of formats available for date input , please have only standard ones. This is Date FEED Format
	*/
	function get_date_input_formats()
	{
		$formats = array(
			'%d-%m-%Y' => 'dd-mm-yyyy [ 23-12-2010 , 23/12/2010 , 23.12.2010 ]' ,
			'%d-%m-%y' => 'dd-mm-yy [ 23-12-10 , 23/12/10 , 23.12.10 ]' ,
			'%m-%d-%Y' => 'mm-dd-yyyy [ 12-23-2010 , 12/23/2010 , 12.23.2010 ]' ,
			'%m-%d-%y' => 'mm-dd-yy [ 12-23-10 , 12/23/10 , 12.23.10 ]' ,
			'%Y-%m-%d' => 'yyyy-mm-dd [ 2010-12-23 , 2010/12/23 , 2010.12.23 ]' ,
		);
		
		return $formats;
	}
	
	/**
		@brief
		List of formats available for date display. This is Date Show format
		
		@details
		Show dates are formatted using function - ??
	*/
	function get_date_display_formats()
	{
		$formats = array(
			'%d-%b-%Y' => '06-Jan-2011' ,
			'%d/%b/%Y' => '06/Jan/2011' ,
			'%d-%m-%Y' => '31-12-2011' ,
			'%d/%m/%Y' => '31/12/2011' ,
			'%b-%d-%Y' => 'Jan-06-2011' ,
			'%b/%d/%Y' => 'Jan/06/2011' ,
			'%m-%d-%Y' => '12-31-2011' ,
			'%m/%d/%Y' => '12/31/2011' ,
		);
		
		return $formats;
	}
	
	/**
		@brief
		add function opens the edit form , since in settings we only edit things
	*/
	function add()
	{
		$this->edit();
	}
	
	function view()
	{
		$this->edit();
	}
	
	/**
		@brief
		Define how we load values in the controls
	*/
	function load_db_to_controls($key)
	{
		$query = "SELECT * FROM {$this->table}";
		$result = $this->db->query($query);
		
		$options = array();
		while($r = mysqli_fetch_assoc($result))
		{
			$options[$r['name']] = $r['value'];
		}
		
		foreach ( $this->get_input_controls() as $f => $i)
		{
			$i->set_db_value($options[$f]);
		}
			
		return true;
	}
	
	/**
		Function to update data in database - called via the edit form of a module
	*/
	function update_data ( $edit_key )
	{
		//Get the options from form
		$data_set = $this->get_data_set();
		
		//Things to do before saving settings
		
		/* Modified Start by Sarmila B for SGP: Unable to Change Theme  */
		$user_id =  session_get('uid');
		$theme 	 = $data_set['theme'];
		$query   = "UPDATE vt_users SET theme='$theme' WHERE {$this->primary_key} = '$user_id'";
		$this->db->query($query);
		session_set('theme' , $theme);

		/* Modified End by Sarmila B for SGP: Unable to Change Theme  */


		//Setup the cron
		if($data_set['enable_scheduler'] == 1)
		{
			if(! $this->_enable_cronjob( $data_set['cron_schedule'] ) )
			{
				$data_set['enable_scheduler'] = 0;
			}
		}
		else
		{
			//If was enabled earlier then only remove
			if(get_option('enable_scheduler') == '1')
			{
				$cron_schedule = get_option('cron_schedule');
				
				if(! $this->_disable_cronjob($cron_schedule) )
				{
					$data_set['enable_scheduler'] = 1;
				}
			}
		}
		
		//Save them to options table
		set_option($data_set);
		
		//Reload the options
		reload_options();
		
		//Set status message
		flash_message('Options saved');
		
		//Clear file cache , e.g. when language changed then menus need to be regenerated :)
		if(! cleardir('tmp/cache'))
		{
			flash_message('info' , 'tmp/cache could not be cleared');
		}
		
		return true;
	}
	
	/**
		@brief
		Get the cron commands to setup
		
		@details
		This cron command will be setup in the cronjob of the system and will be executed every minute. Thats it
		Now the application will decide which cron task to run and when.
		Cron trigger is always * * * * *
	*/
	function _get_cron()
	{
		//Cron log email
		
		$cron_email = get_option('cron_email');
		if(strlen($cron_email) > 0)
		{
			$mail = 'MAIL="'.$cron_email.'"';
		}
		
		$content = "\n$mail\n";
		
		$cron = $this->get_input('cron_schedule');
		$content .= "$cron php ".INDEX_PAGE." cronjob run\n";
		
		return $content;
	}
	
	/**
		@brief
		Enable cron scheduler
	*/
	function _enable_cronjob($cron)
	{
		$content = $this->_get_cron();
		
		//$crontab_txt = HOMEPATH.'/tmp/crontab.txt';
		
		//create temporary file
		$crontab_txt = array_search('uri', @array_flip(stream_get_meta_data($GLOBALS[mt_rand()]=tmpfile()))); 
		
		//Write new cront contents to a file
		if(file_put_contents( $crontab_txt , $content) === false)
		{
			flash_message('error' , "Could not write crontab file to $crontab_txt");
			return false;
		}
		
		else
		{
			$o = terminal("crontab $crontab_txt");
			//unlink($crontab_txt);
			
			//Crontab failed
			if($o['status'] == 1)
			{
				flash_message('error' , "Crontab failed - command : crontab $crontab_txt");
				return false;
			}
			
			//Crontab success
			else
			{
				$o = terminal('crontab -l');
				$current_cron = $o['output'];
				
				if( stristr($current_cron , $content) )
				{
					//Cron setup successfully :)
					return true;
				}
				else
				{
					flash_message('error' , "Cron command successful , but not found in schedule.");
					return false;
				}
			}
		}
		
		return false;
	}
	
	/**
		@brief
		Remove the cronjob things
		
		@details
		1. Remove the trigger file - cronjob.php in HOMEPATH
		2. Remove the crontab list file - contab.txt in HOMEPATH
		
		njoye
	*/
	function _disable_cronjob($cron)
	{
		$content = $this->_get_cron();
		
		$o = terminal("crontab -l");
			
		if($o['status'] == 1)
		{
			flash_message('error' , "while disabling cron crontab -l failed");
			return false;
		}
		else
		{
			$current_cron = $o['output'];
				
			if( stristr($current_cron , $content) )
			{
				$new_cron = str_replace($content , '' , $current_cron);
				
				$crontab_txt = HOMEPATH.'/crontab_temp.txt';
				if(file_put_contents( $crontab_txt , $new_cron ) === false)
				{
					flash_message('error' , 'Could not write crontab file');
					return false;
				}
				else
				{
					$o = terminal("crontab $crontab_txt");
					unlink($crontab_txt);
					
					if($o['status'] == 1)
					{
						flash_message('error' , "Crontab failed");
						return false;
					}
					else
					{
						//Cron restored successfully
						return true;
					}
				}
			}
			else
			{
				flash_message('info' , "No cron to restore. Searched for $content in $current_cron");
				return true;
			}
		}
	}
	
	/**
		Change the option in database
	*/
	function change_option($name , $value)
	{
		//Call the library function
		set_option($name , $value);
	}
	
	function set_session_option($name , $value)
	{
		$_SESSION['options'][$name] = $value;
	}
	
	/*
	function create_lang()
	{
		$result = $this->db->query("SELECT * FROM useful.languages ORDER BY langID ASC");
		
		$str = '';
		
		while($r = mysqli_fetch_assoc($result))
		{
			$code = $r['code'];
			$language = $r['language'];
			
			$str .= "'$code' => '$language' , \n";
		}
		
		file_put_contents('lang_code.php' , $str);
		echo "done";
	}
	
	function create_cc()
	{
		$result = $this->db->query("SELECT * FROM useful.country ORDER BY name ASC");
		
		$str = '';
		
		while($r = mysqli_fetch_assoc($result))
		{
			$iso = $r['iso'];
			$name = $r['name'];
			
			$str .= "'$iso' => \"$name\" , \n";
		}
		
		file_put_contents('lang_code.php' , $str);
		echo "done";
	}*/
}
