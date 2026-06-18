<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	Reports Custom Controller
	
*/
class dpapi extends Controller
{
	function __construct()
	{
		parent::Controller();
	}
	
	function submit()
	{
		// echo file_get_contents(APPPATH."lib/dpapi/MLCBWS.wsdl");
		require_once APPPATH."lib/dpapi/submit.php";
	}
}