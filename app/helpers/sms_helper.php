<?php
/**
	Send SMS
*/

function sms($number, $message)
{
	$app_id = get_option("app_id");
	$access_token = get_option("access_token");
	$url = "https://secure.hoiio.com/open/sms/send?dest=%2B65".urlencode($number)."&msg=".urlencode($message)."&access_token=$access_token&app_id=$app_id";
	
	if(!$app_id || !$access_token)
	{
		$url = "https://secure.hoiio.com/open/sms/send?dest=%2B65".urlencode($number)."&msg=".urlencode($message)."&access_token=khURvm86wH4zadUk&app_id=7i4yEpSCGxU2kpaj&sender_name=".urlencode("LoanSystem");
	}
	
	$result = file_get_contents($url);
	
	$obj = json_decode($result);
	
	if($obj->{'status'} == "success_ok")
	{
		return "success";
	}
	else
	{
		return $obj->{'status'};
	}
}

function sms_teddy($number, $message)
{
	$username = get_option("teddy_username");
	$password = get_option("teddy_password");
	$caller_id = urlencode(get_option("teddy_caller_id"));
	
	if(!empty($username) && !empty($password)){
		$url="https://mx.fortdigital.net/http/send-message?username=$username&password=$password&to=".urlencode($number)."&from=$caller_id&message=".urlencode($message);
		$result = file_get_contents($url);
		
		$pos = strpos($result, 'OK');
		if ($pos === false) {
			return $result;
		} else {
			return "success";
		}
		
	}else{
		return "Teddy: Please add sms gateway user name and password.";
	}
	
}

function sms_frontline($number, $message){
    $number = "+65".$number;

    // $api_url = "https://cloud.frontlinesms.com/api/1/webconnection/0000"; // Set your frontlinesms or frontlinecloud webconnection url here
    // $secret = "rypaci"; // Set the secret here

    $api_url = get_option("frontline_api_url");
    $secret = get_option("frontline_api_secret");

    $request = array( 
		'secret' => $secret, 
		'message' => $message, 
		'recipients' => array(
		        array( 'type' => 'address', 'value' => $number )
		        //can have multiple recipients
			)
		);  

    $req = json_encode($request); //frontline only acceppts json

    $ch = curl_init( $api_url );  
    curl_setopt( $ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json')); 
    curl_setopt( $ch, CURLOPT_POST, true );  
    curl_setopt( $ch, CURLOPT_POSTFIELDS, $req );  
    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );  
    $result = curl_exec($ch); 
    curl_close($ch);

    return $result;
}

function sms_old1($number, $message)
{
	try
	{
		//instantiate the SOAP class and define the web service URL:
		$client = new soapclient('http://replyx.com.sg/ws.asmx?wsdl');

		//List all function
		//var_dump($client->__getFunctions());

		//authenticate to the service:
		$sKey = "28e3f4e5-4c49-458b-8eb8-49765b44feb9";
		$sTitle = "Testing";
		$sMessage = $message;
		$sName = array();
		$sName[0] = "Jacky";
		$sX = array();
		$sX[0] = "";
		$sY = array();
		$sY[0] = "";
		$sZ = array('');
		$sZ[0] = "";
		$sMobileNo = array();
		$sMobileNo[0] = $number;
		//$sMobileNo[0] = "90052356";
		$Params = array('authenticationKey'=>$sKey, 'pTitle'=>$sTitle, 'pOriginalMessage'=>$sMessage, 'pName'=>$sName, 'pX'=>$sX, 'pY'=>$sY, 'pZ'=>$sZ, 'pMobileNo'=>$sMobileNo, 'pIsResendForCampaign'=>False, 'pResendForCampaignObject'=>'', 'pPriority'=>true);
		$result = $client->__call('sms_SendNow', array('authenticationKey'=>$Params, 'pTitle'=>$Params, 'pOriginalMessage'=>$Params, 'pName'=>$Params, 'pX'=>$Params, 'pY'=>$Params, 'pZ'=>$Params, 'pMobileNo'=>$Params, 'pIsResendForCampaign'=>$Params, 'pResendForCampaignObject'=>$Params, 'pPriority'=>$Params));
		
		//echo "Sent Successful";
		return "success";
	}
	catch (Exception $e) 
	{ 
		//echo "<h2>Exception Error!</h2>"; 
		return $e; 
	} 
}

function sms_old($number, $message)
{
	$url = "http://sivren.hopto.org:13003/cgi-bin/sendsms?username=virendra&password=bhati&to=+".urlencode($number)."&text=".urlencode($message);
	$result = file_get_contents($url);
	
	if($result == "0: Accepted for delivery")
	{
		return "success";
	}
}
