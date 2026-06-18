<?php
/**
	Ajax related functions
*/
class ajax
{
	/**
		Send json response to remote_call from ajax.js
	*/
	function send_json($o)
	{
		//Add flash messages
		$o = $this->flash_json($o);
		
		//Send output as json
		echo json_encode($o);
	}
}