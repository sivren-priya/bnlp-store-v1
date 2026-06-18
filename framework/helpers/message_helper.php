<?php
/**
	Flash message helper
	Uses the message library as singleton instance
*/

/**
	Method to set a flash message
*/
function flash_message($section , $message = false , $key = false )
{
	static $msg = false;
	
	if($msg == false)
	{
		$msg = load_class('message');
	}
	
	return $msg->set_message($section , $message  , $key);
}