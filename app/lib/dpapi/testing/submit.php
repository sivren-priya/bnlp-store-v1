<?php
echo "Starting test\n";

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
	
	'function' => 'SubmitEnquiryData' ,
);
 
$url = 'http://46.137.243.57/dpapi/do_submit.php?' . http_build_query($params);
$output = file_get_contents($url) or die($url);
 
print_r($output);

$res = json_decode($output, true);

 switch (json_last_error()) {
        case JSON_ERROR_NONE:
            echo ' - No errors';
        break;
        case JSON_ERROR_DEPTH:
            echo ' - Maximum stack depth exceeded';
        break;
        case JSON_ERROR_STATE_MISMATCH:
            echo ' - Underflow or the modes mismatch';
        break;
        case JSON_ERROR_CTRL_CHAR:
            echo ' - Unexpected control character found';
        break;
        case JSON_ERROR_SYNTAX:
            echo ' - Syntax error, malformed JSON';
        break;
        case JSON_ERROR_UTF8:
            echo ' - Malformed UTF-8 characters, possibly incorrectly encoded';
        break;
        default:
            echo ' - Unknown error';
        break;
    }

var_dump($res);
print_r($res);
die();
