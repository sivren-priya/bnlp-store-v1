<?php
/**
	@brief
	Get a value from the session
	
	@author Prasshhant Pugalia
*/
function session_get($key)
{
	 $k = SYSTEM.'_'.$key;
	 
	 if( isset($_SESSION[$k]) )
	 {
	 	return $_SESSION[$k];
	 }
	 
	 return false;
}

/**
	@brief
	Set a value for a key in the session
	
	@author Prasshhant Pugalia
*/
function session_set($key , $value)
{
	if(is_array($key))
	{
		foreach($key as $kk => $v)
		{
			$k = SYSTEM.'_'.$kk;
			$_SESSION[$k] = $v;
		}
	}
	else
	{
		$k = SYSTEM.'_'.$key;
		$_SESSION[$k] = $value;
	}
}