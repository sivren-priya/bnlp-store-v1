<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	sms_template Module
	
*/
class sms_template extends form
{
	function __construct()
	{
		parent::form('sms_templates');
		
		define('AJAX', false);
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'name', 
							'text'
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'st.*',
												) ,
									
								'from' => "sms_templates st ",
								'master' => 'st', 
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
									'text' => array('rules' => 'required', 'type'=>'multitext'),
								), 
								'Available Tags' => array(
									'tags' => array(
										'label' => 'Receipt SMS/WhatsApp', 
										'type' => 'custom_html', 
										'width' => '4', 
										'intable' => 'no', 
										'content' => "<label>{company}=>Company Name, {company_address}=>Company Address, {borrower}=>Customer Name, {account_number}=>Account Number, {date}=>Repayment Date,
													{amount}=>Total Amount Paid, 
													{P}=>Principal, 
													{I}=>Interest, 
													{LF}=>Legal Fee, 
													{CVF}=>Contract Variation Fee, 
													{GF}=>Cheque Dishonoured/Unsuccessful GIRO Fee, 
													{TF}=>Termination Fee, 
													{late_fee}=>Late Fee, 
													{LI}=>Late Interest, 
													{AF}=>Administrative Fee, 
													{PF}=>Permit Fee, 
													{os_total}=>Outstanding Total
													{receipt_number}=>Receipt Number
													</label><br>", 
									),									
								),
								
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('application' => 'borrower_id');
	}
}
//End
