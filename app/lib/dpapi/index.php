<?php
/**
	Gets MLCBIReport
	mlws.wsdl
*/
require_once('SoapClientDebug.php');

/**
	@brief
	The class to access the DP database using soap api
*/
class dp_api
{
	function __construct()
	{
		
	}
	
	//Action to be called
	function get_for( $p )
	{
		$params = array(
			'MCode' => $p['MCode'] , 
			'MUserID' => $p['MUserID'] , 
			'ID' => $p['ID'], 
			'Name' => $p['Name'] , 
			'GetMLCBIReport' => '' , 
			'SearchPurpose' => 'CA' ,
			'IDType' => 'NRIC' ,
			'Nationality' => 'SGP' ,
			'FileRef' => 'abcd.pdf'
		);
		
		$result = $this->soap_call('GetMLCBIReport' , $params);
		
		if($result)
		{
			$result = json_decode( json_encode($result) , true);
			
			if( strlen($result['GetMLCBIReportResult']['Report']) )
			{
				$pdf_data = $result['GetMLCBIReportResult']['Report'];
				
				$decoded = base64_decode($pdf_data);
				
				header("Content-type:application/pdf");
				// It will be called downloaded.pdf
				header("Content-Disposition:attachment;filename={$p['ID']}_report.pdf");
				
				echo $decoded;
			}
			else
			{
				echo "<pre>";
				print_r($result);
				echo "</pre>";
			}
		}
	}
	
	function soap_call($function , $pa)
	{
	
		$opts = array(
			/*'local_cert' => file_get_contents("./mlas.pem") ,
     		'passphrase' => 'abcd' ,
     		
     		'stream_context' => $context*/
		);
		
		$client = new SoapClientDebug( 'MLCBWS.wsdl' , $opts);
		
		//$params = array('apiKey' => $api_key);
		//$header = new SoapHeader( $url , 'AuthenticateRequest' , new SoapVar( $params , SOAP_ENC_OBJECT ) , true);
		//$client->__setSoapHeaders($header);
		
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
			echo "Error123 : " . $e->getMessage() ;
			
			//echo "<br /><br />".$e->getFile();
			//echo "<br /><br />".$e->getTraceasString();
			echo "<br /><br />Function : $function<br /><br />";
			
			echo "Parameters are : <br /><br />";
			
			print_r($pa);
		}
		
		return false;
	}
}

$a = new dp_api();

/*
$params = array(
			'MCode' => 'Moneylendercode1', 
			'MUserID' => 'cherry', 
			'ID' => $id, 
			'Name' => $name , 
			'GetMLCBIReport' => '' , 
			'SearchPurpose' => 'CA' ,
			'IDType' => 'NRIC' ,
			'Nationality' => 'SGP' ,
			'FileRef' => 'abcd.pdf'
		);
		
//sample urls :
//http://projects.omikrosys.com/dpapi/index.php?MCode=Moneylendercode1&MUserID=cherry&ID=S1596514B&Name=A%20GURUMUTHURAJA
//http://projects.omikrosys.com/dpapi/index.php?MCode=jenlee&MUserID=jenlee&ID=S1596514B&Name=A%20GURUMUTHURAJA
*/

$a->get_for($_GET);
