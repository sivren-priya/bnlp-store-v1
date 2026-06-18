<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	pbx_log Module
	
*/
class pbx_log extends form
{
	function __construct()
	{
		parent::form('pbx_logs');
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'time' => array(),
							'copied' => array('type' => 'numeric', 'class' => 'auto'), 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'pl.*',
												
												) ,
									
								'from' => "pbx_logs pl ",
								'master' => 'pl'
								);
	}
}
//End
