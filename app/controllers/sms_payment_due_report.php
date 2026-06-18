<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	SMS payment due Reports Custom Controller
	
*/
class sms_payment_due_report extends Controller
{
	function __construct()
	{
		parent::Controller();
	}
	
	function index()
	{
		if(P('submit') == "SMS Payment Due")
		{
			$date = P('date_spd');
			redirect(site_url("sms_payment_due?date=$date"));
		}
		else
		{
			$this->load->view('reports/sms_payment_due_report');
		}
	}
}
