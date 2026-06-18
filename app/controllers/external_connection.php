<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	api_connection Module
	
*/
class external_connection extends form
{
	function __construct()
	{
		parent::form('api_connections');
		
		define('AJAX', false);
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'name', 
							'secret_key' => array('class' => 'auto')
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'ac.*',
												) ,
									
								'from' => "api_connections ac ",
								'master' => 'ac', 
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
									'url' => array('label' => 'Application URL'), 
									'secret_key', 
								), 
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('application' => 'borrower_id');
	}
}
//End
