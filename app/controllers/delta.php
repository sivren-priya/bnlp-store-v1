<?php
class delta extends Controller
{
	function __construct()
	{
		parent::Controller();
	}
	
	function index()
	{
		$o = $this->load->controller('db_upgrade');
		$o->autoapply();

		//delete old backups
	}
	
	/*
	deprecated on 3rd sept 2016 as we use gauth now.
	function disable_sms()
	{
		if(get_option('enable_2nd_factor_auth') == "1")
		{
			set_option('disable_sms_temporarily', "1");
			set_option('enable_2nd_factor_auth', "0");
			
			die("SMS auth disabled");
		}
	}
	
	function enable_sms()
	{
		if(get_option('disable_sms_temporarily') == "1")
		{
			set_option('disable_sms_temporarily', "0");
			set_option('enable_2nd_factor_auth', "1");
			
			die("SMS auth enabled");
		}
	}*/
}
