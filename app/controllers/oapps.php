<?php

class oapps extends Controller
{
	function __construct()
	{
		parent::Controller();
	}
	function test()
	{
		echo 'yes working';
	}
	function get_borrower_details($uid)
	{
		if(!get_option('allow_loginless_borrower_search') && session_get('logged') != true)
			die();

		$o = $this->load->controller("borrower");
		$o->get_details($uid, "borrower1");
	}
	function home(){
		$o = $this->load->controller("online_application_cap");
		$o->home();
	}
	function existing(){
		$o = $this->load->controller("online_application_cap");
		$o->existing();
	}

	function edit(){
		$o = $this->load->controller("online_application_cap");
		$o->edit();
	}
	function editclone(){
		$o = $this->load->controller("online_application_cap");
		$o->editclone();
	}
	function queue(){
		$o = $this->load->controller("qms_counter");
		$o->queue();
	}
	function current_queue(){
		$o = $this->load->controller("qms_counter");
		$o->current_queue();
	}

	
}
