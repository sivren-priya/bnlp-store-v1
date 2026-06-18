<?php
/**
	@brief
	
	Now need the other 2 functions to submit enquiries(SubmitEnquiryData) and ban requests(SubmitBanData) from the credit app to DP.
	Documentation in pMLAS1.1.pdf
	
	Wsdl file : MLAsws.wsdl
*/


/**
	@brief
	SoapClient overriden
	
	@details
	Main purpose of doing this is to use the client side certificate.
	SoapClient was not using it directly , and that was a problem
	
*/
class SoapClientDebug extends SoapClient
{
	public function __doRequest($request, $location, $action, $version, $one_way = NULL) 
	{
      	$soap_request  = $request;

		$header = array(
			"Content-type: text/xml;charset=\"utf-8\"",
			/*"Accept: text/xml",*/
			"Cache-Control: no-cache",
			"Pragma: no-cache",
			"SOAPAction: \"$action\"",
			"Content-length: ".strlen($soap_request),
		);
		
		$soap_do = curl_init();
		
		$url = $location;
		
		//ssl certificate is in same directory
		$ssl_cert_path = realpath( dirname(__FILE__)  . "/../mlas.pem" ); 
		
		$options = array( 
			CURLOPT_RETURNTRANSFER => true,
			//CURLOPT_HEADER         => true,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_SSL_VERIFYHOST => false,
			CURLOPT_SSL_VERIFYPEER => false,
			
			CURLOPT_USERAGENT      => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
			//CURLOPT_VERBOSE        => true,
			CURLOPT_URL            => $url ,
			CURLOPT_SSLCERT => $ssl_cert_path ,
			CURLOPT_SSLCERTPASSWD => "abcd" ,
			
			CURLOPT_POSTFIELDS => $soap_request ,
			CURLOPT_HTTPHEADER => $header ,
		);
		
		curl_setopt_array($soap_do , $options);
		
		$output = curl_exec($soap_do);
		
		if( $output === false) 
		{
			throw new Exception("Curl error inside dorequest - " .curl_error($soap_do));
		} 
		else 
		{
			//Operation completed successfully
			//echo "pakka";
			//print_r($output);
			//echo htmlentities($output);
		}
		curl_close($soap_do);
		
      	// Uncomment the following line, if you actually want to do the request
      	// return parent::__doRequest($request, $location, $action, $version);
      	
      	return $output;
	}
}

/**
	@brief
	The class to access the DP database using soap api
*/
class dp_submit
{
	function __construct($wsdl_file)
	{
		$this->wsdl_file = $wsdl_file;
	}
	
	/**
		Function to submit enquiry data
		Soap Action : SubmitEnquiryData
		
		Return true or false to indicate the status
		
		?MLicenseNo=&InputDate=&CreditorEnquirer=&CustomerName=&CustomerID=&IDType=&CreditLimit=&CreditType=&SearchPurpose=&
	*/
	function submit_enquiry_data( $params )
	{
		//The request fields for SubmitEnquiryData request
		//Fields are taken directly from the wsdl file :)
		$request_fields = array(
			"MLicenseNo" ,
            "InputDate" ,
            "CreditorEnquirer" ,
            "CustomerName" ,
            "CustomerID" ,
            "IDType" ,
            "CreditLimit" ,
            "CreditType" ,
            "SearchPurpose" ,
		);
		
		$request_data = array();
		
		foreach($request_fields as $f)
		{
			if(isset($params[$f]))
			{
				$request_data[$f] = $params[$f];
			}
		}
		
		
		
		$result = $this->soap_call('SubmitEnquiryData' , $request_data);
		
		///Save the last result
		$this->last_result = $result;
		
		$result_json = json_encode( $result );
		
		return $result_json;
		
		/*
		//print_r($result_json);
		$res = $result_json['SubmitEnquiryDataResult'];
		
		if($res['Success'] == 'Y')
		{
			return true;
		}
		else
		{
			//Set the error message
			$this->set_error_message($res['ErrorMessage']);
			return false;
		}*/
	}
	
	
	/**
		Function to submit enquiry data
		Soap Action : SubmitBanData
		
		?MLicenseNo=&DteOfBan=&Approved=&Complainer=&CustomerName=&CustomerID=&IDType=&Reason=&OthReason=&Paid=&PaidAmt=&function=
	*/
	function submit_ban_data( $params )
	{
		//The request fields for SubmitBanData request
		//Fields are taken directly from the wsdl file :)
		$request_fields = array(
			"MLicenseNo" ,
			"DteOfBan" ,
			"Approved" ,
			"ComplainerName" ,
			"CustomerName" ,
			"CustomerID" ,
			"IDType" ,
			"Reason" ,
			"OthReason" ,
			"Paid" ,
			"PaidAmt" ,
		);
		
		$request_data = array();
		
		foreach($request_fields as $f)
		{
			if( isset($params[$f]) )
			{
				$request_data[$f] = $params[$f];
			}
		}
		
		
		
		$result = $this->soap_call('SubmitBanData' , $request_data);
		
		///Save the last result
		$this->last_result = $result;
		
		$result_json = json_encode( $result );
		
		return $result_json;
		/*
		//print_r($result_json);
		$res = $result_json['SubmitBanDataResult'];
		
		if($res['Success'] == 'Y')
		{
			return true;
		}
		else
		{
			//Set the error message
			$this->set_error_message($res['ErrorMessage']);
		}*/
	}
	
	/**
		Function to submit loan data
		Soap Action : SubmitLoanData
		
		Return true or false to indicate the status
		
		?MLicenseNo=&InputDate=&CreditorEnquirer=&CustomerName=&CustomerID=&IDType=&CreditLimit=&CreditType=&SearchPurpose=&
	*/
	function submit_loan_data( $params )
	{
		//The request fields for SubmitEnquiryData request
		//Fields are taken directly from the wsdl file :)
		$request_fields = array(
			"MLicenseNo" ,
            "DteOfLoan" ,
            "CustomerName" ,
            "CustomerID" ,
            "IDType" ,
            "LoanStatusDesc" ,
            "BanByFamily" ,
            "LoanAmt" ,
            "Status" ,
            "Remark" ,
		);
		
		$request_data = array();
		
		foreach($request_fields as $f)
		{
			if(isset($params[$f]))
			{
				$request_data[$f] = $params[$f];
			}
		}
		
		
		
		$result = $this->soap_call('SubmitLoanData' , $request_data);
		
		///Save the last result
		$this->last_result = $result;
		
		$result_json = json_encode( $result );
		
		return $result_json;
		
		/*
		//print_r($result_json);
		$res = $result_json['SubmitEnquiryDataResult'];
		
		if($res['Success'] == 'Y')
		{
			return true;
		}
		else
		{
			//Set the error message
			$this->set_error_message($res['ErrorMessage']);
			return false;
		}*/
	}
	
	
	/**
		Set the error message
	*/
	function set_error_message($msg)
	{
		$this->_error_msg = $msg;
	}
	
	/**
		Get the error message
	*/
	function get_error_message()
	{
		return $this->_error_msg;
	}
	
	/**
		@brief
		Make generic soap call
	*/
	function soap_call($function , $pa)
	{
		$opts = array('trace' => 1);
		
		//Use the uat wsdl
		$client = new SoapClientDebug( $this->wsdl_file , $opts);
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
			$message = array(
				'error_type' => 'soap_fault' ,
				'error_message' => $e->getMessage() ,
				'function' => $function ,
				'parameters' => $pa ,
				//'last_request_xml' => $client->__getLastRequest()
			);
			/*
			echo "Error : " . $e->getMessage() ;
			echo "<br /><br />Function : $function<br /><br />";
			echo "Parameters are : <br /><br />";
			
			print_r($pa);
			
			echo "Last request xml : <br><br>";
			echo $client->__getLastRequest();*/
			
			echo json_encode($message);
			exit;
		}
		
		return false;
	}
}

//End