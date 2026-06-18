<?php
/**
	@class message_center
	
	@brief
	Provide functionality related to message center tab on dashboard
*/
class message_center extends Controller
{
	function __construct()
	{
		parent::Controller();
	}
	
	/**
		@brief
		Mark a certain message as read
	*/
	function mark_read($message_id)
	{
		$user_id = session_get('uid');
		
		$toi = array(
			'user_id' => $user_id , 
			'message_id' => $message_id
		);
		
		//Insert with update on duplicate
		if($this->db->insert_multiple('vt_message_read_status' , array($toi)))
		{
			echo "OK DONE";
		}
		else
		{
			echo $this->db->error_message();
			echo $this->db->error_query();
		}
		
		return true;		
	}
}

//Done