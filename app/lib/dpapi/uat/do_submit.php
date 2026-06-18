<?php
/**
	Fontend url to trigger to submit ban data and enquiry data
*/

require_once('dp_submit.php');

$dp = new dp_submit('../mlasws.wsdl');

///Parameters
$params = $_GET;

///Get the function to be called
$function = $params['function'];

/**
	Submit Ban Data
	
	Sample Url
	http://projects.omikrosys.com/dpapi/uat/do_submit.php?MLicenseNo=&DteOfBan=&Approved=&Complainer=&CustomerName=&CustomerID=&IDType=&Reason=&OthReason=&Paid=&PaidAmt=&function=SubmitBanData
*/
if($function == 'SubmitBanData')
{
	echo $dp->submit_ban_data($params);
	exit;
}

/**
	Submit Enquiry Data
	
	Sample Url
	
	http://projects.omikrosys.com/dpapi/uat/do_submit.php?MLicenseNo=&InputDate=&CreditorEnquirer=&CustomerName=&CustomerID=&IDType=&CreditLimit=&CreditType=&SearchPurpose=&function=SubmitEnquiryData
*/
if($function == 'SubmitEnquiryData')
{
	echo $dp->submit_enquiry_data($params);
	exit;
}

if($function == 'SubmitLoanData')
{
	echo $dp->submit_loan_data($params);
	exit;
}

echo 'Invalid function';
