<?php
/**
	@class Api_request
	
	@brief
	CLIENT SIDE / CALLER SIDE : Standalone library for API request , not a framework mixin
		
	@details
	Api request class
	to be loaded and used to call another apps remote api
	
	Provide the Url and the API Key of the remote system
	Then provide the controller , the api method and the parameters to call
*/
class Api_request
{
	//URL of the remote API
	private $url;
	
	//KEY to authenticate
	private $key;
	
	/**
		@details
		Things to do inside the constructor :
		1. Load database class
	*/
	function __construct()
	{
		$this->request_params = array();
		$this->db = load_class('Database');
	}
	
	/**
		@brief
		Set the remote system URL and KEY
		
		@details
		The url and key are used to authenticate into the remote system
	*/
	function set_url($url , $key)
	{
		$this->url = $url;
		$this->key = $key;
	}
	
	/**
		@brief
		Perform an api request to a remote system , (same kind of application)
		
		@details
		Uses CURL for a remote post request
	*/
	function request( $ob )
	{
		$request = array();
		
		//Components of a request
		$request['api_key'] = $this->key;
		$request['controller'] = $ob['controller'];
		$request['method'] = $ob['method'];
		$request['params'] = $ob['params'];
		
		//Curl request :)
		if(!($ch = curl_init()))
		{
			$this->set_error('Curl Init failed');
			return false;
		}
		
		$url = $this->url;
		
		if(!strlen($url))
		{
			$this->set_error('Invalid url specified');
			return false;
		}
		
		//remove the right side slash if its there
		$url = trim($url);
		$url = rtrim($url , '/');
		
		//add the controller name and method name
		$url .= '/api/request';
		
		//set the url, number of POST vars, POST data
		$curl_options = array(
			CURLOPT_URL => $url ,
			CURLOPT_POST => true ,
		
			//multidimensional arrays cannot be send directly , hence http_build_query
			CURLOPT_POSTFIELDS => http_build_query($request) ,
			CURLOPT_RETURNTRANSFER => true ,
			CURLOPT_FOLLOWLOCATION => true ,
		);
		
		curl_setopt_array($ch , $curl_options);
		
		$result = curl_exec($ch);
		
		//Call failed
		if($result === false)
		{
			$this->set_error('Curl exec failed. Curl Error : ' . curl_error($ch));
			return false;
		}
		
		//Empty response
		else if( !strlen($result) )
		{
			$this->set_error("Empty response - $url - ".print_r($request, true));
			return false;
		}
		
		curl_close($ch);
		
		/*
			Search function called on server side
			Output is an xml of resultset
			
			Sample outputs :
			
			1. Error 
			<?xml version="1.0" encoding="UTF-8"?>
			<response>
				<status>error</status>
				<message>INVALID API KEY</message>
			</response>
			
			2. success
			With resultset
			<?xml version="1.0" encoding="UTF-8"?>
			<response>
				<status>success</status>
				
				<resultset>
					<row>
						<id>4</id><ucc>A814</ucc>
						<name>ARCHIKA ENTERPRISES PRIVATE LIMITED</name>
						<email>rlneha@yahoo.com</email>
						<phone>919831030972</phone>
						<mobile>919831030972</mobile>
						<dealer>PRAKASH KUMAR KEDIA</dealer>
						<branch>Branch [HO]</branch>
						<introducer>VIKASH KUMAR BAJORIA</introducer>
						<group_code>RDG</group_code>
						<level>Signature</level>
						<date_registration>2011-01-14</date_registration>
						<dealer_code>PKK</dealer_code>
						<branch_code>HO</branch_code><remarks></remarks>
						<y_point_balance>6.23150</y_point_balance>
					</row>
				</resultset>
			
			</response>
		*/
		$result=ltrim(trim($result),'.');
		if($ob['method'] == 'search')
		{
			//Now convert the xml to an array :)
			$xml = simplexml_load_string($result);
			
			//error , something not correct
			if(strval($xml->status) == 'error')
			{
				$error_message = strval($xml->message);
				$this->set_error($error_message);
				
				//nothing to return - error occured
				return false;
			}
			
			//Successful , resultset is available
			if(strval($xml->status) == 'success')
			{
				//convert resultset to an array and then return
				return $this->xml_to_array($xml->resultset);
			}
		}
		
		/*
			Raw sql query - this will generally return status messages
			
		*/
		else if($ob['method'] == 'raw_sql')
		{
			//convert xml to object for simple xml objects
			$simple = simplexml_load_string($result);
			$d = json_decode(json_encode($simple) , 1);
			
			return $d;
		}
		
		return $result;

	}
	
	/**
		@brief
		Processing for resultsets
	*/
	function xml_to_array($xml)
	{
		
		//Now convert the xml to an array :)
		//$xml = simplexml_load_string($result);
		
		//Now process this
		$resultset = array();
		
		$c = 0;
		foreach ($xml->row as $r)
		{
			foreach($r->children() as $value)
			{
				$resultset[$c][$value->getName()] = strval($value);
			}
			$c++;
		}
		//print_r($resultset);
		return $resultset;
	}
	
	/**
		@brief
		Set the error message
	*/
	function set_error($message)
	{
		$this->error_message = $message;
	}
	
	/**
		@brief
		Get the last set error message
	*/
	function get_error()
	{
		return $this->error_message;
	}
}
