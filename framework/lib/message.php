<?php
/**
	@class message
	
	@brief
	Method to provide flash messaging system , it uses sessions and unique to a user login
	Messages are of 3 types success , info and error
*/
class message
{
	/**
		@brief
		Set a message in a certain section
		
		@details
		There are mainly 3 sections , success , info and error
		Messages can be setup in any of the sections
	*/
	function set_message($section , $message = null , $key = null)
	{
		/*
			Message may be empty in some situations like mysqldump failing
		*/
		if( is_null($message) or $message === false )
		{
			$message = $section;
			$section = 'success';
		}
		
		$m = session_get('messages');
		
		if(!is_array($m))
		{
			$m = array();
		}
		
		if(strlen($key))
		{
			$m[$section][$key] = $message;
		}
		else
		{
			$m[$section][] = $message;
		}
		
		session_set('messages' , $m);
	}
	
	/**
		@brief
		Clear messages of a particular section
	*/
	function clear_section($section)
	{
		$m = session_get('messages');
		$m[$section] = array();
		session_set('messages' , $m);
	}
	
	/**
		@brief
		Clear all sections
	*/
	function clear_all()
	{
		
	}
	
	/**
		@brief
		Fetch the messages of a particular section and empty that section
	*/
	function fetch_clean($section)
	{
		$m = session_get('messages');
		$messages = $m[$section];
		
		//Now clear that section
		$this->clear_section($section);
		return $messages;
	}
	
	/**
		@brief
		Provide session messages in proper html format
	*/
	function get_session_messages()
	{
		$output = '';
		$messages = session_get('messages');
		//print_r($messages);
		
		//SUCCESS messages
		if(count($messages['success']))
		{
			$output .= "<ul class=\"message_success\">";
			foreach($messages['success'] as $m)
			{
				$output .= "<li>$m</li>";
			}
			$output .= "</ul>";
			
			//Clear the messages
			$this->clear_section('success');
		}
		
		//INFO messages
		if(count($messages['info']))
		{
			$output .= "<ul class=\"message_info\">";
			foreach($messages['info'] as $m)
			{
				$output .= "<li>$m</li>";
			}
			$output .= "</ul>";
			
			//Clear the messages
			$this->clear_section('info');
		}
		
		//ERROR messages
		if(count($messages['error']))
		{
			$output .= "<ul class=\"message_error\">";
			foreach($messages['error'] as $m)
			{
				$output .= "<li>$m</li>";
			}
			$output .= "</ul>";
			
			//Clear the messages
			$this->clear_section('error');
		}
		return $output;
	}
}

//End message.php