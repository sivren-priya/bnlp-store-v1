<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	blacklist_reason Module
	
*/
class blacklist_reason extends form
{
	function __construct()
	{
		parent::form('blacklist_reasons');
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'name', 
							
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'br.*',
												
												) ,
									
								'from' => "blacklist_reasons br ",
								'master' => 'br'
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('teacher' => 'blacklist_reason_id');
	}
}
//End
