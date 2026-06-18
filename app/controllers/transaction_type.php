<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	transaction_type Module
	
*/
class transaction_type extends form
{
	function __construct()
	{
		parent::form('transaction_types');
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'name', 
							
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'tt.*',
												
												) ,
									
								'from' => "transaction_types tt ",
								'master' => 'tt'
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('teacher' => 'transaction_type_id');
	}
}
//End
