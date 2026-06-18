<?php

class SoapClientDebug extends SoapClient
{
	public function __doRequest($request, $location, $action, $version, $one_way = NULL) 
	{
      	$soap_request = $request;

      	if($_GET['logs'])
      	{
      		var_dump($request); die();
      	}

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
		
		$options = array( 
			CURLOPT_RETURNTRANSFER => true,
			//CURLOPT_HEADER         => true,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_SSL_VERIFYHOST => false,
			CURLOPT_SSL_VERIFYPEER => false,
			CURLOPT_SSLVERSION => 6,
			CURLOPT_USERAGENT      => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
			//CURLOPT_VERBOSE        => true,
			CURLOPT_URL            => $url ,
			CURLOPT_SSLCERT => APPPATH."lib/dpapi/mlas.pem" ,
			CURLOPT_SSLCERTPASSWD => "abcd" ,
			
			CURLOPT_POSTFIELDS => $soap_request ,
			CURLOPT_HTTPHEADER => $header ,
		);
		
		curl_setopt_array($soap_do , $options);
		
		$output = curl_exec($soap_do);
		
		if( $output === false) 
		{
			$err = 'Curl error: ' . curl_error($soap_do);
			
			print $err;
		} 
		else 
		{
			//Operation completed successfully
			
			//echo htmlentities($output);
			//print 'Operation completed without any errors';
		}
		curl_close($soap_do);
		
		// Uncomment the following line, if you actually want to do the request
		// return parent::__doRequest($request, $location, $action, $version);
		
		return $output;
	}
}

