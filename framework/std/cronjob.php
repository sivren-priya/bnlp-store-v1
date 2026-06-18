<?php
/**
	Cronjob Scheduler :)
*/
class cronjob extends controller
{
	private $tasks = array();
	
	function __construct()
	{
		parent::controller();
		
		$jobs = array();
		
		//First get the jobs from base list
		$path = BASEPATH.'/res/cronjobs.php';
		
		if(file_exists($path))
		{
			require($path);
		}
		
		$jobs = $cronjobs;
		
		//Get jobs from applications lists
		$path = APPPATH.'/res/cronjobs.php';
		
		if(file_exists($path))
		{
			require($path);
		}
		
		$jobs = array_merge($jobs , $cronjobs);
		
		//Assign to tasks
		$this->tasks = $jobs;
		
		//Get some helpers
		$this->load->helper( array('os' , 'time') );
	}
	
	/**
		Run all scheduled tasks
		This method is to be called by cron daemon
	*/
	function run()
	{
		$this->_log('Cron starts');
		
		foreach($this->tasks as $method => $time)
		{
			//If time is a valid cron format , then only try to run man
			if(strlen($time))
			{
				if(is_time_cron(time() , $time)) 
				{
					$params = array_slice(explode('/' , $method), 2);
					list($class , $method) = explode('/' , $method);
					
					$o = $this->load->controller($class);
					
					//$this->_log("Starting $class :: $method :: [".implode("/", $params)."]");
					call_user_func_array(array(&$o, $method), $params);
					
					//$r = $o->$method();
					
					$this->_log("Cron finished $class :: $method :: [".implode("/", $params)."]");
				}
			}
		}
		
		$this->_log('Cron stops');
	}
	
	/**
		Method to log cron message
		Cron messages are logged to database
	*/
	function _log($message)
	{
		$toi = array('message' => $message);
		
		$this->db->insert('vt_cronlogs' , $toi);
		
		echo $message."<br />\n";
	}
	
	/**
		@brief
		Test runs all scheduled methods without time checking,
		
		@details
		Used from browser to check that cronjob is fully healthy
	*/
	function test_run()
	{
		echo "Starting test run";
		
		foreach($this->tasks as $method => $time)
		{
			$this->$method();
		}
	}
	
	/**
		@brief
		Run a single controller,method triggered manually
	*/
	function r($c, $method)
	{
		$c = $this->load->controller($c);
		//$c->$m();
		$uri = $this->load->library('Uri');
		
		
		//Call the method and send parameters too
		call_user_func_array(array(&$c, $method), array_slice($uri->get_segments(), 4));
	}
}
