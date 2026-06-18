<?php 

class sms
{ 
	function send_sms($user_id , $token) 
	{
		//file_put_contents("abc.txt", $token);
		load_helper("sms");
		$db = load_class("Database");
		//$this->load->helper("sms");
		
		$number = $db->get_first("SELECT mobile FROM vt_users WHERE id = '$user_id'");
		//$message = "Your login access code is $token";
		$message = "Fr: ML System. NOTE: Please use this secure code to access the ML Loan System. Your secure code is $token";
		
		sms($number, $message);
	}
} 
