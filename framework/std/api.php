<?php

/**
	@brief
	SERVER SIDE : Api controller class to trigger api requests on server
	
	@details
	Remote API for data access and modification
	This controller is called by another system remotely who wants to fetch data of this system
*/
class Api extends Controller
{
	function __construct()
	{
		parent::Controller();
		
		$this->_log_file_path = HOMEPATH.'/tmp/api_logs/';
	}
	
	/**
		@brief
		An API request
		
		@details
		This is the method called directly.
		It must be given its arguments via post. So the client system must be using CURL.
	*/
	function request()
	{
		log_message('info' , 'Api/Request Called');
		
		if($_SERVER['REQUEST_METHOD'] == 'POST')
		{
			//Data coming via POST
			$this->process_request($_POST);
		}
		else
		{
			$this->api_reply('error' , 'Invalid API Call - Not a POST request');
		}
	}
	
	/**
		@brief
		Start processing the request
		
		@details
		Process the request :
		1. Authenticate
		2. Check the params
		3. Load necessary application controller and call method
	*/
	function process_request($ob)
	{
		if(! $this->authenticate($ob['api_key']))
		{
			$this->api_reply('error' , $this->auth_error);
		}
		
		//Load the relevant controller
		$controller = $ob['controller'];
		$method = $ob['method'];
		$params = $ob['params'];
		
		
		/*
			Log the api request to log files
		*/
		
		$this->write_log($ob);
		
		if(!strlen($controller))
		{
			$this->api_reply('error' , 'No Controller Specified');
		}
		
		//Load the controller for further processing
		//$this->api_reply('error' , 'Before');
		$c = $this->load->controller($controller);
		if(!is_object($c))
		{
			$this->api_reply('error' , 'Failed to load $controller controller');
		}
		//die('HELLO');
		//$this->api_reply('error' , 'After');
		
		/**
			Check for the methods
		*/
		//if($method == 'search' or $method == 'raw_sql')
		//die("asd");
		
		//{
			//Process the API request
			if(!$c->process_api_request($ob))
			{
				$this->api_reply('error' , $c->api_error);
			}
		//}
		
		/*
		else
		{
			$this->api_reply('error' , 'Requested Method not supported');
		}*/
	}
	
	/**
		Database query log of files	
	*/
	function write_log($log)
	{
		log_message('info' , 'Writing log');
		$filepath = $this->_log_file_path.'/log-'.date('Y-m-d').EXT;
		
		$message  = '';
		
		//If file does not exist already then create fresh file
		if ( ! file_exists($filepath))
		{
			$message .= "<"."?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed'); ?".">\n\n";
		}

		if ( ! $fp = @fopen($filepath, FOPEN_WRITE_CREATE))
		{
			//die('dang '.$filepath);
			//$this->set_error('FOPEN_WRITE_CREATE not defined');
			return FALSE;
		}

		$message .= '['.date('d/M/Y h:i:s P'). '] - ['.$log['api_key'].'] - ' . $log['controller'] . '/' . $log['method'] . "\n";

		flock($fp, LOCK_EX);
		fwrite($fp, $message);
		flock($fp, LOCK_UN);
		fclose($fp);

		@chmod($filepath, FILE_WRITE_MODE);
		
		return TRUE;
	}
	
	/**
		@brief
		Authenticate remote request by validating the API Key registered on this system
		
		@details
		API key must be present in vt_api_keys table and must be enabled
	*/
	function authenticate($api_key)
	{
		//return true;
		
		//Get rows with matching api keys
		$result = $this->db->query("SELECT * FROM vt_api_keys WHERE api_key = '$api_key'");
		
		if($result)
		{
			if( mysqli_num_rows($result) )
			{	
				$r = mysqli_fetch_array($result);
				$enabled = $r['enabled'];
				
				if(intval($enabled) != 1)
				{
					$this->auth_error = 'API KEY not ACTIVE';
					return false;
				}
			}
			
			else
			{
				$this->auth_error = 'INVALID API KEY ' . "SELECT * FROM vt_api_keys WHERE api_key = '$api_key'" . var_dump($result);
				return false;
			}
		}
		else
		{
			$this->auth_error = "<table><tr><td>".$this->db->error_message()."</td><td>".$this->db->last_query()."</td></tr></table>";
			return false;
		}
		return true;
	}
	
	/**
		@brief
		To send some kind of generic api status reply - success , error and info
	*/
	function api_reply($type , $message)
	{
		//log_message('info' , 'api_reply');
		
		//Prepare XML for rset
		$xml = new DOMDocument('1.0', 'UTF-8');
		
		//Wrapper of all rows is the resultset
		$response = $xml->createElement('response');
		$response = $xml->appendChild($response);
		
		$m = $xml->createElement('status' , $type);
		$response->appendChild($m);
		
		$m = $xml->createElement('message' , $message);
		$response->appendChild($m);
		
		//get the xml output
		$xml_output = $xml->saveXML();
		
		//log_message('info' , $xml_output);
		die($xml_output);
	}
	
	/**
		@brief
		Function to test api functionality
		
		@details
		API works via POST , this particular functions is meant to be called from GET to perform tests :)
	*/
	function test()
	{
		$ob = array(
			'method' => 'custom_api' ,
			'params' => array(
				'query' => "INSERT INTO customers(name) VALUES('Happy Singh')" ,
				'query_type' => 'insert'
			)
		);
		
		$c = $this->load->controller('customer');
		
		$c->process_api_request($ob);
	}
}
