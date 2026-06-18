<?php

$c = curl_init();

$params = array('asd' => 'qwe');
$params = "asd";

$header = array(
	"Content-type: text/xml;charset=\"utf-8\"",
	/*"Accept: text/xml",*/
	"Cache-Control: no-cache",
	"Pragma: no-cache",
	"SOAPAction: \"$action\"",
	"Content-length: ".strlen($params),
);

$options = array( 
	CURLOPT_RETURNTRANSFER => true,
	//CURLOPT_HEADER         => true,
	CURLOPT_FOLLOWLOCATION => true,
	CURLOPT_SSL_VERIFYHOST => false,
	CURLOPT_SSL_VERIFYPEER => false,

	CURLOPT_USERAGENT      => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
	//CURLOPT_VERBOSE        => true,
	CURLOPT_URL            => "https://203.117.203.142/MLCBWS/MLCBWS.asmx" ,
	CURLOPT_SSLCERT => "mlas.pem" ,
	CURLOPT_SSLCERTPASSWD => "abcd" ,

	CURLOPT_POSTFIELDS => $params ,
	CURLOPT_HTTPHEADER => $header ,
);

curl_setopt_array($c , $options);

$output = curl_exec($c);

var_dump($output);

//die("<br /><br />end!");