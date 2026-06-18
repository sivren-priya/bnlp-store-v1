<?php

/**
	@class Audit_info
	
	@brief
	Static helper functions for managing audit information during a request
*/
class Audit_info
{
	/**
		@brief
		Add audit information
		
		Audit_info::add('del_id' , $del);
	*/
	public static function add($key, $value)
	{
		$audit_info = (array)session_get('audit_info');
		
		$audit_info[$key] = $value;
		
		return session_set('audit_info' , $audit_info);
	}
	
	/**
		@brief
		Remove audit info
		
		Audit_info::remove('del_id' , $del);
	*/
	public static function remove($key)
	{
		$audit_info = (array)session_get('audit_info');
		
		unset($audit_info[$key]);
		
		return session_set('audit_info' , $audit_info);
	}
	
	/**
		@brief
		Get a certain value
	*/
	public static function get($key)
	{
		$audit_info = (array)session_get('audit_info');
		//print_r($audit_info);
		//exit;
		return $audit_info[$key];
	}
}


