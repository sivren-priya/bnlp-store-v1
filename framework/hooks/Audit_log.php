<?php
/**
	@class Audit_log
	
	@brief
	Audit Log functionality, used as pre controller hook
*/
class Audit_log
{
	/**
		@brief
		Constructor
		
		Load the audit_log helper and Uri + Database classes
	*/
	function __construct()
	{
		//load the audit log helper
		load_helper('audit_log');
		load_helper("message");
		
		$this->uri = load_class('Uri');
		$this->db = load_class('Database');
		$this->audit_patch = load_class('audit_patch');
	}
	
	/**
		@brief
		Initialise audit log for a particular request session
	*/
	function init()
	{
		//Check if there is a previous object
		$audit_base_info = session_get('audit_base_info');
		
		if(is_array($audit_base_info) and count($audit_base_info) > 0)
		{
			//Save previous information
			$this->save();
		}
		
		//Now prepare new object
		$audit_info = array(
			'request' => array(
				'post' => $_POST ,
				'get' => $_GET ,
			)
		);
		session_set('audit_info', $audit_info);
		
		$method = $this->uri->get_method();
		
		$base_info = array(
			'user_type' => 'USR' ,
			'user_id' => session_get('uid') ,
			'url' => current_url() ,
			'request_uri' => $this->uri->get_request_uri() ,
			'controller' => $this->uri->get_class() ,
			'method' => $method ,
			'params' => json_encode($this->uri->get_params()) ,
			'request_method' => $_SERVER['REQUEST_METHOD'] ,
		);
		
		if($method == 'bulk_action')
		{
			$actual_method = $_POST['bulk_action'];
			//$base_info['method'] = 'bulk_action:' . $actual_method;
		}
		
		session_set('audit_base_info', $base_info);
	}
	
	/**
		@brief
		Save the existing audit information to the database 
		and clear from session
	*/
	function save()
	{
		$audit_info = json_encode(session_get('audit_info'));
		
		$to_insert = session_get('audit_base_info');
		$to_insert['audit_info'] = $audit_info;
		
		//add the last insert id column value
		$to_insert['last_insert_id'] = Audit_info::get('last_insert_id');
		
		if($this->db->insert('vt_audit_log' , $to_insert))
		{
			//puneet - 05052016
			if($to_insert["last_insert_id"])
				$this->audit_patch->generate_audit_report($to_insert["controller"], $to_insert["method"], $to_insert["last_insert_id"]);
			
			//clear the objects in session
			session_set('audit_base_info', null);
			session_set('audit_info', null);
		}
		else
		{
			flash_message('error' , 'Failed to save audit info');
			flash_message('error' , $this->db->error_message() );
		}
	}
}
