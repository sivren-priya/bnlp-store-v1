<?php

require_once('SoapClientDebug.php');

/**
	SUBMIT ACCOUNT DATA
*/
class dp_api
{
	function __construct()
	{
		//Nothing haha
	}
	
	function submit( $params )
	{
		$function = $params['function'];
		$request_data = $params['request_data'];
		$result = $this->soap_call($function, $request_data);
		die(json_encode($result , true));
	}
	
	function soap_call($function , $pa)
	{
		$opts = array('trace' => 1);
		//$client = new SoapClientDebug( 'mlws.wsdl' , $opts);
		if(!get_option("enable_mlcb_43"))
		{
			// $client = new SoapClientDebug( APPPATH."lib/dpapi/mlcbws-1.wsdl" , $opts);
			// $client = new SoapClientDebug( APPPATH."lib/dpapi/mlcbws-3.9uat.wsdl" , $opts);
			$client = new SoapClientDebug( APPPATH."lib/dpapi/MLCBWS_x.wsdl" , $opts);
			flash_message("info", "using MLCBWS_x.wsdl");
		}
		else
		{
			$client = new SoapClientDebug( APPPATH."lib/dpapi/MLCBWS-new.wsdl" , $opts);
			flash_message("info", "using MLCBWS-new.wsdl");
		}
		$this->client = $client;
		//send soap command
		try 
		{
			//call the function
			$output = $client->$function($pa);
			return $output;
		} 
		

		//Some problem
		catch (Exception $e) 
		{
			echo "4";
			echo "Error123 : " . var_dump($e) . $e->getMessage() ;
			echo "<br /><br />Function : $function<br /><br />";
			echo "Parameters are : <br /><br />";
			echo "Output : $output<br /><br />";
			
			print_r($pa);

			$failure['output'] = $output;
			$failure['error'] = "123-test";
			$failure['function'] = $function;

			return $failure;
		}
		echo "5";
		return false;
	}
}

$a = new dp_api();

//print_r($_POST);

//Data is coming from post
$params = $_POST;

//Submit it to dpapi
$a->submit($_POST);
