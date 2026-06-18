<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	loan_type Module
	
*/
class loan_type extends form
{
	function __construct()
	{
		parent::form('loan_types');
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'name', 
							
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'lt.*',
												
												) ,
									
								'from' => "loan_types lt ",
								'master' => 'lt'
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('teacher' => 'loan_type_id');
	}
}
//End
