<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	Patches Custom Controller
	
*/
require_once(APPPATH.'lib/VerifyEmail.class.php');

class test extends Controller
{
	function __construct()
	{
		parent::Controller();
	}

	function index(){
	
		$destination = base_url()."/files/sample.pdf";
		$str='<!DOCTYPE html>
			<html>
			<body>

			<embed src="'.$destination.'">

			</body>
			</html>
			';
	die();	
		load_helper("dpvalidation");
		
		//unique borrower in a month
		$first_day_this_month = date('Y-m-01'); // hard-coded '01' for first day
		$last_day_this_month  = date('Y-m-t');
		$monthly_foreign_loan_count=get_foreign_loan_count_between_date($first_day_this_month, $last_day_this_month);
		print "<br>Unique foriegn borrower this month= ".$monthly_foreign_loan_count;
		
		//unique borrower in a year
		$first_day_this_month = date('Y-01-01'); // hard-coded '01' for first day
		$last_day_this_month  = date('Y-12-31');
		$monthly_foreign_loan_count=get_foreign_loan_count_between_date($first_day_this_month, $last_day_this_month);
		print "<br>Unique foriegn borrower this year= ".$monthly_foreign_loan_count;
		
		//unique active foriegn borrowers in system
		$all_foreign_loan_count=get_total_foreign_loan_count();
		print "<br>Unique active foriegn borrowers in the system= ".$all_foreign_loan_count;
		
		//total outstanding principal for foreign borrowers
		print "<br>total outstanding principal for foreign borrowers= ".get_total_foreign_loan_os();
		
		if(@$_GET['debug']=='1'){
		//total outstanding principal for foreign borrowers
		print "<br>total outstanding principal for foreign borrowers= ".get_total_foreign_loan_os_list();

		}		
	}
	function email($email){
		
		// Initialize library class
		$mail = new VerifyEmail();

		// Set the timeout value on stream
		$mail->setStreamTimeoutWait(20);

		// Set debug output mode
		$mail->Debug= TRUE; 
		$mail->Debugoutput= 'html'; 

		// Set email address for SMTP request
		$mail->setEmailFrom('test@example.com');

		// Email to check
		//$email = 'contact.bablu1990@yahoo.com'; 

		// Check if email is valid and exist
		if($mail->check($email)){ 
			echo 'Email &lt;'.$email.'&gt; is exist!'; 
		}elseif(verifyEmail::validate($email)){ 
			echo 'Email &lt;'.$email.'&gt; is valid, but not exist!'; 
		}else{ 
			echo 'Email &lt;'.$email.'&gt; is not valid and not exist!'; 
		} 
	die();
	}
}