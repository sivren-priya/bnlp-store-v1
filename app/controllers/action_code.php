<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	action_code Module
	
*/
class action_code extends form
{
	function __construct()
	{
		parent::form('action_codess');
		
		define('AJAX', false);
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'name', 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'ac.*',
												) ,
									
								'from' => "action_codes ac ",
								'master' => 'ac', 
								'join' => array(), 
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
								), 
							)
						);
		$this->set_input_fields($input_fields);
	}
}
//End
