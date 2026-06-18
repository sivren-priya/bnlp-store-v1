<?php

require_once('../uat/dp_submit.php');

$dp = new dp_submit('../mlasws.wsdl');

$params = array(
	"MLicenseNo" => 'test',
	"InputDate" => '2014-04-22',
	"CreditorEnquirer" => '',
	"CustomerName" => '',
	"CustomerID" => 'S1234567A',
	"IDType" => 'I',
	"CreditLimit" => '1',
	"CreditType" => 'OTH',
	"SearchPurpose" => 'CA',
);
 
echo "Making the api call <br /> \n";

echo $dp->submit_enquiry_data($params);