<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	Reports Custom Controller
	
*/
class giveloan extends Controller
{
	function __construct()
	{
		parent::Controller();
	}
	
	function index()
	{				
		load_helper("loan");
		$this->load->view("giveloan2");
	}
}
