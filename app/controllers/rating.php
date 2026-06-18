<?php
/**
	Author : Ryan
	Url : http://www.omikron.in/
	
	rating Module
	
*/
class rating extends form
{
	function __construct()
	{
		parent::form('ratings');
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'name', 
							
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'rt.*',
												
												) ,
									
								'from' => "ratings rt ",
								'master' => 'rt'
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
								)
							)
						);
		$this->set_input_fields($input_fields);
		
	}
}
//End
