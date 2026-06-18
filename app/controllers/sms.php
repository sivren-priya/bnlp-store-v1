<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	Reports Custom Controller
	
*/
class sms extends Controller
{
	function __construct()
	{
		parent::Controller();
	}
	
	function trigger()
	{
		if(!get_option('enable_sms_cronjob'))
		{
			echo __METHOD__ . " not allowed. Setting 'Enable SMS Cronjob' is disabled.";
			return false;
		}
		
		//$current_time = date("Y-m-d H:i:00");
		//$current_time = "2012-04-14 06:30:00";
		
		$sql = "SELECT id, number, message FROM vt_sms_log WHERE time_scheduled <= NOW() AND status=''";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$server_message = $this->send($r['number'], $r['message']);
				if($server_message == "success")
				{
					$this->db->query("UPDATE vt_sms_log SET time_send = NOW(), status = 'success' WHERE id = '{$r['id']}'");
				}
				else
				{
					$this->db->query("UPDATE vt_sms_log SET time_send = NOW(), status = 'failed', server_message = '$server_message' WHERE id = '{$r['id']}'");
				}
			}
		}
	}
	
	function send($number, $message)
	{
		/*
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
			$sMobileNo[0] = "90052356";
			$Params = array('authenticationKey'=>$sKey, 'pTitle'=>$sTitle, 'pOriginalMessage'=>$sMessage, 'pName'=>$sName, 'pX'=>$sX, 'pY'=>$sY, 'pZ'=>$sZ, 'pMobileNo'=>$sMobileNo, 'pIsResendForCampaign'=>False, 'pResendForCampaignObject'=>'', 'pPriority'=>False);
			$result = $client->__call('sms_SendNow', array('authenticationKey'=>$Params, 'pTitle'=>$Params, 'pOriginalMessage'=>$Params, 'pName'=>$Params, 'pX'=>$Params, 'pY'=>$Params, 'pZ'=>$Params, 'pMobileNo'=>$Params, 'pIsResendForCampaign'=>$Params, 'pResendForCampaignObject'=>$Params, 'pPriority'=>$Params));
			
			//echo "Sent Successful";
			return "success";
		}
		catch (Exception $e) 
		{ 
			//echo "<h2>Exception Error!</h2>"; 
			return $e; 
		} 
		*/
		
		load_helper("sms");
		return sms($number, $message);
	}
}
