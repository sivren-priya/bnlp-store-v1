<?php
/**
	Viraat Form Framework
	
	To be inherited by Controller Class
	Adds functionality to get the instance of the controller running currently
	in the current request
*/
class Base {

	private static $instance;

	public function Base()
	{
		self::$instance =& $this;
		
		//$this->_unique_id = uniqid();
	}

	public static function &get_instance()
	{
		return self::$instance;
	}
}

function &get_instance()
{
	return Base::get_instance();
}
