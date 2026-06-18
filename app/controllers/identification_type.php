<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	identification_type Module
	
*/
class identification_type extends form
{
	function __construct()
	{
		parent::form('identification_types');
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'name', 
							
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'it.*',
												
												) ,
									
								'from' => "identification_types it ",
								'master' => 'it'
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('teacher' => 'identification_type_id');
	}
}
//End
