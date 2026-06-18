<?php
class setting_ajax extends Controller
{
	function __construct()
	{
		parent::Controller();
		
	}
	
	/**
		Change the option in database
	*/
	function change_option($name , $value)
	{
		//Call the library function
		set_option($name , $value);
	}
	
	function set_session_option($name , $value)
	{
		$_SESSION['options'][$name] = $value;
	}
	
}
