<?php
class user_setting extends form
{
	function __construct()
	{
		parent::form('vt_users');
		
		$input_fields = array(
			'General' => array(
				'Localisation' => array(
					'language' => array(
						'type' => 'list' ,
						'data_set' => get_available_languages() ,
						'default' => 'en' ,
					), 
					'theme' => array(
						'type' => 'list' ,
						'data_set' => get_available_themes() ,
						'default' => 'omikron' ,
					) ,
				) ,
				
				'Personal Information' => array(
					'first_name' => array(
						'rules' => 'required',
					) ,
					'last_name' ,
					'address' => array('type' => 'multitext') ,
					'mobile' ,
					'phone' ,
					'email' ,
					'birth_date' => array('type' => 'date') ,
					//'ssn' ,
					'contact_name' ,
					'contact_phone' ,
					'contact_relation' ,
				) ,
				
				'Change Password' => array(
					'old_password' => array('width' => 'full' , 'intable' => 'no') ,
					'new_password' => array('width' => 'full' , 'intable' => 'no') ,
					'new_passconf' => array('width' => 'full' , 'intable' => 'no', 'label' => 'Repeat New Password') ,
				) ,
			) ,
		);
		
		$this->set_input_fields($input_fields);
		
		$this->set_config('disable_add' , 1);
	
	}
	
	function add()
	{
		$this->edit();
	}
	
	function view()
	{
		$this->edit();
	}
	
	/**
		
	*/
	function load_db_to_controls($key)
	{
		$uid = session_get('uid');
		
		$query = "SELECT * FROM vt_users WHERE id = '$uid'";
		
		$result = $this->db->query($query);
		
		if(!$result)
		{
			flash_error('error' , 'User information could not be fetched');
		}
		
		$r = mysqli_fetch_array($result);
		
		foreach ( $this->get_input_controls() as $f => $i)
		{
			$i->set_db_value( $r[$f] );
		}
			
		return true;
	}
	
	/**
		Function to update data in database - called via the edit form of a module
	*/
	function update_data ( $edit_key )
	{
		$uid = session_get('uid');
		
		//Get the options from form
		$data_set = $this->get_data_set();
		
		if($this->db->update_record('vt_users' , $data_set , "id = '$uid'"))
		{
			flash_message('Settings updated');
		}
		else
		{
			flash_message('error' , 'Settings update failed');
			return false;
		}
		
		/*
			Things to do after saving settings
			1. Reload language
			2. Reload Theme
		*/
		
		session_set('language' , $this->get_input('language'));
		session_set('theme' , $this->get_input('theme') );
		
		
		/*
			Check for change password data
		*/
		
		$old_password = P('old_password');
		$new_password = P('new_password');
		$new_passconf = P('new_passconf');
		
		if(strlen($old_password) or strlen($new_password) or strlen($new_passconf))
		{
			$result = $this->db->query("SELECT * FROM vt_users WHERE password = MD5('$old_password') AND id = '$uid'");
			if(mysqli_num_rows($result))
			{
				if($new_password == $new_passconf)
				{
					$result = $this->db->update_record('vt_users' , array('password' => md5($new_password)) , "id = '$uid'");
					flash_message('Password changed successfully');
				}
				else
				{
					flash_message('error' , 'New Passwords. Password not changed');
				}
			}
			else
			{
				flash_message('error' , 'Incorrect Old Password. Password not changed');
			}
		}
			
		return true;
	}
}
