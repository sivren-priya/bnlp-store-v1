<?php
class email_profile extends form
{
	function __construct()
	{
		parent::form('vt_email_profiles');
		
		$view_fields = array(
							'id' ,
							'name' ,
							'email_address' ,
							'username' ,
							'smtp_server' ,
						);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'ep.*' ,
												'smtp_server' => 's.name' ,
												) ,
									
								'from' => 'vt_email_profiles ep  ' ,
								'master' => 'ep' ,
								'join' => array(
												'vt_smtp_servers s ON ep.smtp_server_id = s.id' ,
												) ,
								);
		
		$input_fields = array(
							array(
								'Profile Details' => array(
									'name' => array(
										'rules' => 'required' ,
										) ,
									'email_address' ,
									'smtp_server_id' => array(
										'label' => 'Smtp Server' ,
										'type' => 'dropdown' ,
										'dropdowndata' => array('smtp_server_id' , 'vt_smtp_servers' , 'id' , 'name')
									)  ,
									'replyto_name' ,
									'replyto_address' ,
								) ,
								'Authentication' => array(	
									'username' ,
									'password' => array('type' => 'password', 'hash' => 'none'),
								)
									
							)
						);
		$this->set_input_fields($input_fields);
	}
	/**
		Things to validate
		1. If selected smtp server requires authentication then user must enter valid username and password
	*/
	function validate_input()
	{
		$smtp_server_id = $this->get_input('smtp_server_id');
		$username = $this->get_input('username');
		$password = $this->get_input('password');
		
		$require_auth = (int) $this->db->get_first("SELECT require_auth FROM vt_smtp_servers WHERE id = '$smtp_server_id'");
		
		if($require_auth == 1 and ( strlen($username) == 0 or strlen($password) == 0 ) )
		{
			$this->validation_errors['require_auth'] = "The SMTP server you selected requires authentication. Hence enter valid username and password";
			return false;
		}
		
		return $this->__call('validate_input');
	}
}
