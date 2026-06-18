<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	loan_status Module
	
*/
class loan_status extends form
{
	function __construct()
	{
		parent::form('loan_statuses');
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'name', 
							
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'ls.*',
												
												) ,
									
								'from' => "loan_statuses ls ",
								'master' => 'ls'
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('teacher' => 'loan_status_id');
	}
}
//End
