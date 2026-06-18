<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	payment_type Module
	
*/
class payment_type extends form
{
	function __construct()
	{
		parent::form('payment_types');
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'name', 
							
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'pt.*',
												
												) ,
									
								'from' => "payment_types pt ",
								'master' => 'pt'
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('teacher' => 'payment_type_id');
	}
}
//End
