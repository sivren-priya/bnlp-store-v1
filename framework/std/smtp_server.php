<?php
/**
	Manage smtp servers
	SMTP servers are used for Email Profiles
*/
class smtp_server extends form
{
	function __construct()
	{
		parent::form('vt_smtp_servers');
		
		$view_fields = array(
			'id' ,
			'name' ,
			'host' ,
			'port' => array(
				'type' => 'numeric' ,
				'decimal_places' => 0
			) ,
			'encryption' ,
			'require_auth' => array('type' => 'boolean'),
		);
		
		$this->set_view_fields($view_fields);
		
		$input_fields = array(
			array(
				'SMTP Server Details' => array(	
					'name' => array('rules' => 'required') ,
					'host' ,
					'port' ,
					'encryption' => array(
						'type' => 'list' ,
						'data_set' => array('' => 'None' , 'tls' => 'TLS' , 'ssl' => 'SSL')
					) ,
					'require_auth' => array(
						'type' => 'boolean' , 
						'label' => 'Require Authentication'
					) ,
				)
			)
		);
		
		$this->set_input_fields($input_fields);
	}
}