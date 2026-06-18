<?php
/**
	Author : Ryan
	Url : http://www.omikron.in/
	
	soa_queue_email Module
	
*/
class repayment_mail_log extends form
{
	function __construct()
	{
		parent::form('email_log');
		
		$this->set_config('disable_edit' , 1);
		// $this->set_config('disable_delete' , 1);

		$view_fields = array( 
			'date_sent' => array('class' => 'auto', 'type'=>'date'), 
			'borrower' => array('link' => "borrower/detailed_view/{bid}"),
			'email' => array('type' => 'email'), 
			'controller' => array('label' => 'Payment Type'), 
			'status',
			'sent_at',
			'log' => array('class' => 'auto'),
		);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
			'select' => array(
				'soa.*',
				'bid' => 'b.id', 
				'borrower' => 'b.name', 
				'email' => 'b.email', 
				'status' => 'soa.status', 
				'date_sent' => 'soa.date_sent', 
				'status' => "CASE soa.status WHEN '1' THEN 'Sent' WHEN '2' THEN 'Failed' WHEN '0' THEN 'Queued' END", 
				'sent_at' => 'soa.sent_at', 
				'log' => 'soa.log', 
			) ,
			'from' => "email_log soa ",
			'master' => 'soa', 
			'join' => array(
				'borrowers b ON b.id = soa.borrower_id', 
			), 
			'order_by' => 'soa.sent_at, soa.status, soa.id', //ORDER BY sent_at,status,id
		);
	}
}
//End
