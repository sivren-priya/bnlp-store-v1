<?php
/**
	Author : Prasshhant Pugalia
	Url : http://www.omikrosys.com/
	
	Rbac - Role Based Access Control
*/
class Rbac
{
	//Constructor
	function __construct()
	{
		
	}
	
	/**
		This is a pre controller hook
		Checks whether class:method is permitted for call by this current user or not
	*/
	function check_permission()
	{
		$a = load_class('Access');
		$m = load_class('message');
		$uri = load_class('Uri');
		
		$class = $uri->get_class();
		$method = $uri->get_method();
		if ($class == 'online_application_advance_cash'){ 
		} else 
		if(! $a->check_permission())
		{
			die("You are not authorised to perform this action($class/$method)");
			$m->set_message('error' , "You are not authorised to perform this action");
			goback();
		}
	}
}
