<?php

class data_api extends Controller
{
	function __construct()
	{
		parent::Controller();
	}

	function service()
	{
		if(!get_option("enable_autocount_api"))
			die("API is disabled");

		$uid = $this->db->mres(G('uid'));
		$o = $this->load->controller("interview");
		$o->service($uid);
	}

	function diagnostics()
	{
		$o = $this->load->controller("diagnose");
		$o->api();
	}
	
}
