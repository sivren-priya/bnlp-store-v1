<?php

/**
	@class
	Check the cron log entries from table
*/
class cronlog extends form
{
	function __construct()
	{
		parent::form('vt_cronlogs');
		
		$view_fields = array(
			'id' ,
			'message' ,
			'created_on' => array(
				'type' => 'datetime'
			) ,
		);
		
		$this->set_view_fields($view_fields);
	}
}