<?php
/**
	SMS logs
*/

class sms_log extends form
{
	function __construct()
	{
		parent::form('vt_sms_log');
		
		$view_fields = array(
			//'id'=>array('class' => 'auto') ,
			'borrower' => array('class' => 'auto', 'link'=>'borrower/detailed_view/{bid}', 'label' => 'Customer'),
			'number' => array('class' => 'auto') ,
			'message' ,
			'status' => array('class' => 'auto', 'distinction' => 'true'),
			'time_scheduled' => array('class' => 'auto'),
			'time_send' => array('class' => 'auto'),
			'category' => array('class' => 'auto', 'distinction' => 'true'),
			//'remarks' => array('class' => 'auto'),
		);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
			'select' => array(
							'sl.*',
							'borrower' => "CASE sl.category WHEN 'payment_due' THEN bd.name WHEN 'receipt' THEN br.name WHEN 'direct' THEN bdir.name WHEN 'closed_loan' THEN bdir.name END",
							'bid' => "CASE sl.category WHEN 'payment_due' THEN bd.id WHEN 'receipt' THEN br.id WHEN 'direct' THEN bdir.id WHEN 'closed_loan' THEN bdir.id END",  
							'status' => "IF(sl.status != '', sl.status, 'pending')", 
							) ,
				
			'from' => "vt_sms_log sl",
			'master' => 'sl', 
			'join' => array(
				'repayments r ON sl.reference = r.id', 
				'disbursements d ON sl.reference = d.id', 
				'applications apr ON r.application_id = apr.id', 
				'applications apd ON d.application_id = apd.id', 
				'borrowers br ON apr.borrower_id = br.id', 
				'borrowers bd ON apd.borrower_id = bd.id', 
				'borrowers bdir ON sl.reference = bdir.id'
			), 
			'where' => array(
				//"r.skip != '1'", 
				//"d.status = '0' "
				), 
		);
	}
	
	function process_view_data()
	{
		foreach($this->rset as &$row)
		{
			$row['message'] = preg_replace("@[\n\r]+@si", "", $row['message']);
		}
		
		$this->__call('process_view_data');
	}
}
