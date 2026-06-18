<?php

//$url = "https://203.117.203.139/mlws/mlws.asmx?WSDL";
$url = "https://www.questnet.sg/mlws/mlws.asmx?WSDL";

/*
// Create a stream
$opts = array(
  	'https' => array(
  		'local_cert' => file_get_contents('mlas.pem') ,
     	'passphrase' => 'abcd' ,
  	) ,
  /*	
  	'ssl' => array(
  		'local_cert' => realpath('mlas.pem') ,
     	'passphrase' => 'abcd' ,
  	) ,
);

$context = stream_context_create($opts);

stream_context_set_option($context , 'https' , 'local_cert' ,file_get_contents( 'mlas.pem'));
stream_context_set_option($context , 'https' , 'passphrase' , 'abcd');

//stream_context_set_option($context , 'ssl' , 'local_cert' , 'mlas.pem');
//stream_context_set_option($context , 'ssl' , 'passphrase' , 'abcd');

// Open the file using the HTTP headers set above
$content = file_get_contents( $url , true , $context);
*/



//This works!!! Chalo itna to kaam kiya

$handle = curl_init();

$options = array( 
	CURLOPT_RETURNTRANSFER => true,
	//CURLOPT_HEADER         => true,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_SSL_VERIFYHOST => '0',
	CURLOPT_SSL_VERIFYPEER => '0',
	
	CURLOPT_USERAGENT      => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
	//CURLOPT_VERBOSE        => true,
	CURLOPT_URL            => $url ,
	CURLOPT_SSLCERT => "mlas.pem" ,
	CURLOPT_SSLCERTPASSWD => "abcd" ,
);

curl_setopt_array($handle, $options);

echo curl_exec($handle);

if (curl_errno($handle)) 
{
  echo 'Error: ' . curl_error($handle);
}

curl_close($handle);

echo $content;

