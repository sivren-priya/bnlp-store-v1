<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	sms_closed_loan Module
	
*/
class sms_closed_loan extends form
{
	function __construct()
	{
		parent::form('disbursements');
		
		define('AJAX', false);
		
		$this->bulk_action['send_sms'] = array(
			'label' => 'Send SMS' ,
			'form' => array(
				'message' => array('type' => 'multitext')
			), 
		);
		
		$view_fields = array( 
							'uid' => array('class' => 'auto'), 
							'borrower' => array('link' => 'borrower/detailed_view/{bid}'), 
							'account_number' => array('link' => 'disbursement/detailed_view/{did}', 'class' => 'auto', 'label' => 'Account'), 
							'last_repayment_date' => array('type' => 'date', 'class' => 'auto', 'label' => 'Loan Closed Date'), 
							'outstanding_loans' => array('class' => 'auto', 'distinction'=>'true', 'type' => 'boolean', 'label' => 'OS Loan'), 
							'last_sms' => array('class' => 'auto'), 
							'sms_subscription' => array('class' => 'auto', 'type' => 'boolean'), 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
			'select' => array(
				'd.*',
				'did' => 'd.id', 
				'borrower' => 'b.name', 
				'sms_subscription' => 'b.sms_subscription', 
				'uid' => 'b.uid', 
				'bid' => 'b.id', 
				'last_installment_date' => "(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1)",
				'last_repayment_date' => "(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1)",  
				'outstanding_loans' => "IF((SELECT COUNT(*) FROM applications ap LEFT JOIN disbursements d ON ap.id = d.application_id WHERE borrower_id = b.id AND d.status IN('0', '2') > 0 OR b.blacklisted = '1'), '1', '0')", 
				'last_sms' => "(SELECT time_send FROM vt_sms_log WHERE category = 'closed_loan' AND reference = b.id ORDER BY time_send DESC LIMIT 1)", 
				) ,
				
			'from' => "disbursements d ",
			'master' => 'd', 
			'join' => array(
					//"repayments r ON r.disbursement_id=d.id", 
					"applications ap ON d.application_id = ap.id", 
					"borrowers b ON ap.borrower_id = b.id", 
				), 
			'where' => "WHERE d.status = '1' AND ap.deleted = 0", 
		);
	}
	
	function send_sms()
	{
		$s = $this->load->controller('sms');
		$message = P('message');
		$ids = $_POST['id'];
		$success = $fail = 0;
		//die(var_dump($ids));
		
		foreach($ids as $id)
		{
			$number = $this->db->get_first("SELECT hand_phone FROM borrowers b LEFT JOIN applications ap ON b.id = ap.borrower_id LEFT JOIN disbursements d ON ap.id = d.application_id WHERE d.id = '$id' AND sms_subscription = '1'");
			if($number)
			{
				if($s->send($number, $message) == "success")
				{
					$success++;
					if(!$this->db->query("INSERT INTO vt_sms_log(number, message, status, category, reference, time_send) VALUES('$number', '$message', 'success', 'closed_loan', $id, NOW())"))
					{
						flash_message("error", "SMS sent but failed to log it.");
					}
				}
				else
				{
					$fail++;
				}
			}
		}
		if($success) flash_message("success", "Message sent to $success borrowers successfully");
		if($fail) flash_message("success", "Message sending to $fail borrowers failed");
		
		goback();
	}
}
//End
