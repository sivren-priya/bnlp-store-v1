<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	time_frequency Module
	
*/
class time_frequency extends form
{
	function __construct()
	{
		parent::form('time_frequencies');
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'name', 
							
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'tf.*',
												
												) ,
									
								'from' => "time_frequencies tf ",
								'master' => 'tf'
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('teacher' => 'time_frequency_id');
	}
}
//End
