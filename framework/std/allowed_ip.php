<?php
/**
	@class dashboard
	
	@brief
	Manage Dashboards
*/
class allowed_ip extends form
{
	function __construct()
	{
		parent::form('vt_allowed_ips');
		
		$view_fields = array(
			'id' => array('class' => 'auto'),
			'ip_address' , 
			'comments' ,
		);
		$this->set_view_fields($view_fields);
		
		$input_fields = array(
			array(
				array(
					'ip_address' => array( 
						'rules' => 'required' 
					) ,
					
					'comments' => array( 
						'type' => 'multitext' ,
					) ,
				)
			)
		);
		
		$this->set_input_fields($input_fields);
	}
}
