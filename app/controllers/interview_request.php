<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	interview_request Module
	
*/
class interview_request extends form
{
	function __construct()
	{
		parent::form('interview_requests');
		
		define('AJAX', false);
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'date' => array('class' => 'auto'), 
							'uid' => array(), 
							//'company'
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'ir.*',
												'date' => "date_format(datetime, '%d-%m-%Y')", 
												) ,
									
								'from' => "interview_requests ir ",
								'master' => 'ir', 
								'join' => array(), 
								'group_by' => "date_format(datetime, '%Y%m%d'), uid", 
								);
	}
}
//End
