<?php

/**
	Method to get the value of an option
	@author Prasshhant Pugalia
	@param name Option name
	@param default Default value is option name's value is not found
	@return Value of the option name from the `options` table in the database
*/
function get_option($name , $default = '')
{
	static $option = false;
	
	if($option == false)
	{
		$option = load_class('Option');
	}
	
	return $option->get($name , $default);
}

/**
	@brief
	Method to set options
*/
function set_option($name , $value = false)
{
	$option = load_class('Option');
	return $option->set($name , $value);
}

/**
	@brief
	Method to get the value of an option from SESSION
*/
function get_session_option($name , $default = '')
{
	$value = $_SESSION['options'][$name];
	
	$value = ($value == '') ? $default : $value;
	return $value;
}

/**
	@brief
	Reload all options
	
	@details
	This can be done for example , when options are changed and saved from within the application
*/
function reload_options()
{
	$o = load_class('Option');
	$o->reload();
}
