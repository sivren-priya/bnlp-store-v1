<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	DP Custom Controller - to get Customer details from DP Credit
	
*/
class dp extends Controller
{
	function __construct()
	{
		parent::Controller();
	}
	
	function index()
	{
		//$client = new SoapClient("http://localhost/clients/loan/ins/files/mlws.asmx");
		$client = new SoapClient("https://203.117.203.139/mlws/mlws.asmx");
		$params = array('MCode' => 'Moneylendercode1', 'MUserID' => 'cherry', 'ID' => 'S6964861D', 'Name' => '');
		$result = $client->BrowseIndividualName($params);
		var_dump($result);
	}
}
