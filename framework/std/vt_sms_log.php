<?php
/**
	Labels in this application
*/

class vt_sms_log extends form
{
	function __construct()
	{
		parent::form('vt_sms_log');
		
		$this->module = 'Sms Log';
		
		$view_fields = array(
			'id'=>array('class' => 'auto') ,
			'number' => array('class' => 'auto') ,
			'message' ,
			'status' => array('class' => 'auto'),
			'server_message' ,
			'time_create' => array('class' => 'auto'), 
			'time_send' => array(
				'class' => 'auto' ,
				'type' => 'timestamp' ,
			),
			'category' => array('class' => 'auto'),
			'remarks' => array('class' => 'auto'),
			'reference' ,
		);
		$this->set_view_fields($view_fields);
	}
}
