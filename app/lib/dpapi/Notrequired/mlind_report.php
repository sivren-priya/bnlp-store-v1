<?php
/**
	MLIND reports 
	1. QMLE
	2. QMLD
	3. BRI 
	4. CBSE
	
	WSDL file being used it mlasws.wsdl
*/
set_time_limit(0);

require_once('SoapClientDebug.php');

/**
	@brief
	The class to access the DP database using soap api
*/
class dp_api
{
	function __construct()
	{
		//Nothing haha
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
			
			if(isset($result['GetMLCBIReportResult']['Report']))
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
	
	/**
		@brief
		Get QMLE Report
		
		Will need MCode, MUserID, ID, Name, PostalCode, UnitNo, LoanAmt
	*/
	function get_qmle_report( $p )
	{
		$params = array(
			'MCode' => $p['MCode'] , 
			'MUserID' => $p['MUserID'] , 
			'ID' => $p['ID'], 
			'Name' => $p['Name'] , 
			'GetQMLEReport' => '' , 
			'SearchPurpose' => 'CA' ,
			'IDType' => 'NRIC' ,
			'Nationality' => 'SGP' ,
			'FileRef' => 'abcd.pdf' ,
			'ProductCode' => 'QMLE' ,
			
			//other mandatory fields
			'PostalCode' => $p['PostalCode'] ,
			'UnitNo' => $p['UnitNo'] ,
			'LoanAmt' => $p['LoanAmt'] , 
			
			'Proceed' => 'N' ,
		);
		
		$result = $this->soap_call('GetMLIndReport' , $params);
		
		if($result)
		{
			$result = json_decode( json_encode($result) , true);
			
			if(isset($result['GetMLIndReportResult']['Report']))
			{
				$pdf_data = $result['GetMLIndReportResult']['Report'];
				
				$decoded = base64_decode($pdf_data);
				
				$this->send_pdf($decoded, "{$p['ID']}_qmle_report.pdf");
			}
			else
			{
				echo "<pre>";
				print_r($result);
				echo "</pre>";
				echo "Request XML WAS : <br> \n\n" . $this->soap_client->__getLastRequest();
				echo "\n\n\n";
				echo "Response XML WAS : <br> \n\n" . $this->soap_client->__getLastResponse();
			}
		}
	}
	
	/**
		@brief
		Get the QMLD report
	*/
	function get_qmld_report($p)
	{
		$params = array(
			'MCode' => $p['MCode'] , 
			'MUserID' => $p['MUserID'] , 
			'ID' => $p['ID'], 
			'Name' => $p['Name'] , 

			'SearchPurpose' => 'CA' ,
			'IDType' => 'NRIC' ,
			'Nationality' => 'SGP' ,
			'FileRef' => 'abcd.pdf' ,
			'ProductCode' => 'QMLD' ,
			
			//other mandatory fields
			'PostalCode' => $p['PostalCode'] ,
			'UnitNo' => $p['UnitNo'] ,
			'LoanAmt' => $p['LoanAmt'] ,
			 
			 'Proceed' => 'N' ,
		);
		
		$result = $this->soap_call('GetMLIndReport' , $params);
		
		if($result)
		{
			$result = json_decode( json_encode($result) , true);
			
			if(isset($result['GetMLIndReportResult']['Report']))
			{
				$pdf_data = $result['GetMLIndReportResult']['Report'];
				$decoded = base64_decode($pdf_data);
				$this->send_pdf($decoded, "{$p['ID']}_qmld_report.pdf");
			}
			else
			{
				echo "<pre>" . print_r($result, true) . "</pre>";
			}
		}
	}
	
	/**
		@brief
		Get the CBSI report
	*/
	function get_cbsi_report($p)
	{
		$params = array(
			'MCode' => $p['MCode'] , 
			'MUserID' => $p['MUserID'] , 
			'ID' => $p['ID'], 
			'Name' => $p['Name'] , 

			'SearchPurpose' => 'CA' ,
			'IDType' => 'NRIC' ,
			'Nationality' => 'SGP' ,
			'FileRef' => 'abcd.pdf' ,
			'ProductCode' => 'CBSI' ,
			
			'ProceedSearch' => 'Y' ,	//mandatory for cbsi
			'CreditLimit' => '1000' ,
			
			'Proceed' => 'N' ,
		);
		
		$result = $this->soap_call('GetMLIndReport' , $params);
		
		if($result)
		{
			$result = json_decode( json_encode($result) , true);
			$result = $result['GetMLIndReportResult'];
			
			if($result['Header']['Errors']['Status'] == 'Y')
			{
				echo "<pre>" . print_r($result, true) . "</pre>";
			}
			else if(isset($result['Report']))
			{
				$pdf_data = $result['Report'];
				$decoded = base64_decode($pdf_data);
				$this->send_pdf($decoded, "{$p['ID']}_cbsi_report.pdf");
			}
			else
			{
				echo "<pre>" . print_r($result, true) . "</pre>";
			}
		}
	}
	
	/**
		@brief
		Get the BRI report
	*/
	function get_bri_report($p)
	{
		$params = array(
			'MCode' => $p['MCode'] , 
			'MUserID' => $p['MUserID'] , 
			'ID' => $p['ID'], 
			'Name' => $p['Name'] , 

			'SearchPurpose' => 'CA' ,
			'IDType' => 'NRIC' ,
			'Nationality' => 'SGP' ,
			'FileRef' => 'abcd.pdf' ,
			'ProductCode' => 'BRI' ,
			
			'ProceedSearch' => 'Y' ,	//mandatory for bri reports
			
			'Proceed' => 'N' ,
		);
		
		$result = $this->soap_call('GetMLIndReport' , $params);
		
		if($result)
		{
			$result = json_decode( json_encode($result) , true);
			$result = $result['GetMLIndReportResult'];
			
			if($result['Header']['Errors']['Status'] == 'Y')
			{
				echo "<pre>" . print_r($result, true) . "</pre>";
			}
			else if(isset($result['Report']))
			{
				$pdf_data = $result['Report'];
				$decoded = base64_decode($pdf_data);
				$this->send_pdf($decoded, "{$p['ID']}_bri_report.pdf");
			}
			else
			{
				echo "<pre>" . print_r($result, true) . "</pre>";
			}
		}
	}
	
	/**
		@brief
		Get the MLI report
	*/
	function get_mli_report($p)
	{
		$params = array(
			'MCode' => $p['MCode'] , 
			'MUserID' => $p['MUserID'] , 
			'ID' => $p['ID'], 
			'Name' => $p['Name'] , 

			'SearchPurpose' => 'CA' ,
			'IDType' => 'NRIC' ,
			'Nationality' => 'SGP' ,
			'FileRef' => 'abcd.pdf' ,
			'ProductCode' => 'MLI' ,
			
			'ProceedSearch' => 'Y' ,	//mandatory mli reports
			
			'Proceed' => 'N' ,
		);
		
		$result = $this->soap_call('GetMLIndReport' , $params);
		
		if($result)
		{
			$result = json_decode( json_encode($result) , true);
			$result = $result['GetMLIndReportResult'];
			
			
			if($result['Header']['Errors']['Status'] == 'Y')
			{
				echo "<pre>" . print_r($result, true) . "</pre>";
			}
			else if(isset($result['Report']))
			{
				$pdf_data = $result['Report'];
				$decoded = base64_decode($pdf_data);
				$this->send_pdf($decoded, "{$p['ID']}_mli_report.pdf");
			}
			else
			{
				echo "<pre>" . print_r($result, true) . "</pre>";
			}
		}
	}
	
	/**
		@brief
		Send pdf data to browser with a given filename
	*/
	function send_pdf($data, $filename)
	{
		header("Content-type:application/pdf");
		
		// It will be called downloaded.pdf
		header("Content-Disposition:attachment;filename=$filename");
				
		die($data);
	}
	
	/**
		@brief
		Make a generic soap call
	*/
	function soap_call($function , $pa)
	{
		$opts = array(
			/*'local_cert' => file_get_contents("./mlas.pem") ,
     		'passphrase' => 'abcd' ,
     		
     		'stream_context' => $context*/
     		'trace' => 1 ,
		);
		
		//$client = new SoapClientDebug( 'https://203.117.203.139/mlasws/mlasws.asmx?WSDL' , $opts);
		
		$this->soap_client = $client = new SoapClientDebug( 'mlasws.wsdl' , $opts);
		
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
			echo "Error : " . $e->getMessage() ;
			
			//echo "<br /><br />".$e->getFile();
			//echo "<br /><br />".$e->getTraceasString();
			echo "<br /><br />Function : $function<br /><br />";
			
			echo "Parameters are : <br /><br />";
			
			print_r($pa);
			
			echo "Xml of request is : ";
			echo $client->__getLastRequest();
			
			echo "Xml of request is : ";
			echo $client->__getLastResponse();
			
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
		
qmle sample url
http://projects.omikrosys.com/dpapi/mlind_report.php?MCode=139/2012&MUserID=HHLMONE1&ID=S1596514B&Name=A%20GURUMUTHURAJA&PostalCode=00&UnitNo=00&LoanAmt=1000&report=qmle

qmld sample url
http://projects.omikrosys.com/dpapi/mlind_report.php?MCode=139/2012&MUserID=HHLMONE1&ID=S1596514B&Name=A%20GURUMUTHURAJA&PostalCode=00&UnitNo=00&LoanAmt=1000&report=qmld

cbsi report
http://projects.omikrosys.com/dpapi/mlind_report.php?MCode=158/2012&MUserID=ICREDIT1&ID=S1596514B&Name=A%20GURUMUTHURAJA&PostalCode=00&UnitNo=00&LoanAmt=1000&report=cbsi

MLI report
http://projects.omikrosys.com/dpapi/mlind_report.php?MCode=139/2012&MUserID=HHLMONE3&ID=S1596514B&Name=A%20GURUMUTHURAJA&PostalCode=00&UnitNo=00&LoanAmt=1000&report=mli

bri report sample url
http://projects.omikrosys.com/dpapi/mlind_report.php?MCode=142/2012&MUserID=EZENTER1&ID=S1596514B&Name=A%20GURUMUTHURAJA&PostalCode=00&UnitNo=00&LoanAmt=1000&report=bri
*/

$report_name = $_GET['report'];
$func = 'get_'.$report_name.'_report';

//$a->get_cbsi_report($_GET);
$a->$func($_GET);
