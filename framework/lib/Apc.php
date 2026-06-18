<?php

class Apc
{
	/**
		Dont store the key in the apc cache directly , other applications might conflict
		Store them with a unique name of this current application instance :)
		
		Hence this method gets us the real key
	*/
	function get_real_key($key)
	{
		$key = SYSTEM.'_'.$key;
		
		return $key;
	}
	
	/**
		Get the value of a particular key in apc store , or FALSE
	*/
	function get($key)
	{
		$key = $this->get_real_key($key);
		
		if( function_exists('apc_exists') )
		{
			if(apc_exists($key) )
			{
				return apc_fetch($key);
			}
		}
		
		return false;
	}
	
	function set($key , $value)
	{
		$key = $this->get_real_key($key);

		if( function_exists('apc_store') )
		{
			apc_store( $key , $value );
		}
	}
	
	/**
		Remove a particular key
	*/
	function remove($key)
	{
		$key = $this->get_real_key($key);
		
		if( function_exists('apc_delete') )
		{
			return apc_delete( $key );
		}
		
		return false;
	}
	
	/**
		Check if a key exists or not
	*/
	function exists($key)
	{
		$key = $this->get_real_key($key);
		
		if( function_exists('apc_exists') )
		{
			if(apc_exists($key) )
			{
				return true;
			}
		}
		
		return false;
	}
	
	/**
		Check if apc methods are available
	*/
	function enabled()
	{
		if( function_exists('apc_exists') )
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	
	/**
		Method to clear the APC cache
	*/
	function clear_cache($mode = 'user')
	{
		if(function_exists('apc_clear_cache'))
		{
			return apc_clear_cache($mode);
		}
		return false;
	}
}
