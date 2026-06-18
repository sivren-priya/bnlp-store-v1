<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	loan_purpose Module
	
*/
class loan_purpose extends form
{
	function __construct()
	{
		parent::form('loan_purposes');
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'name', 
							'loans' => array('class' => 'auto', 'type' => 'numeric'), 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'lp.*',
												'loans' => "(SELECT COUNT(id) FROM applications WHERE loan_purpose_id=lp.id)", 
												) ,
									
								'from' => "loan_purposes lp ",
								'master' => 'lp'
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('teacher' => 'loan_purpose_id');
	}
}
//End
