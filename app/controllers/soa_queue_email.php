<?php
/**
	Author : Ryan
	Url : http://www.omikron.in/
	
	soa_queue_email Module
	
*/
class soa_queue_email extends form
{
	function __construct()
	{
		parent::form('soa_bulk_mail');
		
		$this->set_config('disable_edit' , 1);
		// $this->set_config('disable_delete' , 1);

		$view_fields = array( 
			'opening_date' => array('class' => 'auto', 'type'=>'date'), 
			'closing_date' => array('class' => 'auto', 'type'=>'date'), 
			'customer' => array('link' => "borrower/detailed_view/{bid}", 'label' => 'Customer'),
			'email' => array('type' => 'email'), 
			'status',
			'created_at',
			'sent_at',
			'log' => array('class' => 'auto'),
		);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
			'select' => array(
				'soa.*',
				'bid' => 'b.id', 
				'customer' => 'b.name', 
				'email' => 'b.email', 
				'status' => 'soa.status', 
				'opening_date' => 'soa.opening_date', 
				'closing_date' => 'soa.closing_date', 
				'status' => "CASE soa.status WHEN '1' THEN 'Sent' WHEN '2' THEN 'Failed' WHEN '0' THEN 'Queued' END", 
				
				'created_at' => 'soa.created_at', 
				'sent_at' => 'soa.sent_at', 
				'log' => 'soa.log', 
			) ,
			'from' => "soa_bulk_mail soa ",
			'master' => 'soa', 
			'join' => array(
				'borrowers b ON b.id = soa.borrower_id', 
			), 
			'order_by' => 'soa.sent_at, soa.status, soa.id', //ORDER BY sent_at,status,id
		);
	}
}
//End
