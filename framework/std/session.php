<?php
/**
	Standard Controller for User Management - Part of Administration
*/
class session extends form
{
	function session()
	{
		parent::form('vt_sessions');
		
		$this->post_head = array(
			'browser' => 'Browser', 
			'os' => 'OS', 
			'duration' => 'Duration', 
			'idle' => 'Idle' ,
		);
		
		$view_fields = array(
			'username' ,
			'ip' ,
			'login_time' => array('type' => 'datetime') ,
			'access' => array('type' => 'datetime' , 'label' => 'Last Access Time') ,
		);
		$this->set_view_fields($view_fields);
				
		$this->set_config('disable_add' , 1);
		$this->set_config('disable_edit' , 1);
	}
	
	function process_view_data()
	{
		foreach($this->rset as &$row)
		{
			//Durations of time difference should be calculated using gmdate
			$row['duration'] = gmdate('H:i:s' , time() - strtotime($row['login_time']));
			$row['idle'] = gmdate('H:i:s' , time() - strtotime($row['access']));
			
			$row['browser'] = user_browser($row['user_agent']);
			$row['os'] = get_os($row['user_agent']);
		}
		return $this->__call('process_view_data');
	}
}