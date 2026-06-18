<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	dp_upload Module
	
*/
class dp_view extends form
{
	function __construct()
	{
		parent::form('disbursements');
		
		define('AJAX', false);
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'account_number' => array('class' => 'auto'), 
							'date' => array('class' => 'auto', 'type' => 'date'), 
							'borrower', 
							'uid' => array('class' => 'auto'), 
							'identification_type' => array('class' => 'auto'), 
							'nationality' => array('class' => 'auto'), 
							'unformatted_address', 
							'annual_income' => array('class' => 'auto'), 
							'loan_type' => array('class' => 'auto'), 
							'annual_interest_rate' => array('class' => 'auto'), 
							'purpose' => array('class' => 'auto'), 
							'amount' => array('class'=>'auto')
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'd.*',
												'account_number' => 'd.account_number', 
												'date' => 'd.date', 
												'borrower' => 'b.name', 
												'uid' => 'b.uid', 
												'identification_type' => 'it.name', 
												'nationality' => "c.name", 
												'unformatted_address' => 'b.address1', 
												'annual_income', 
												'loan_type' => 'lt.name', 
												'annual_interest_rate' => "interest_rate * tf.ratio", 
												'interest_frequency_id', 
												'month' => "date_format(d.date, '%M')", 
												'year' => "date_format(d.date, '%Y')", 
												'purpose' => "lp.name", 
												) ,
									
								'from' => "disbursements d ",
								'master' => 'd', 
								'join' => array(
									"applications ap ON d.application_id = ap.id",  
									"loan_purposes lp ON ap.loan_purpose_id = lp.id",  
									"borrowers b ON ap.borrower_id=b.id", 
									"identification_types it ON b.identification_type_id = it.id", 
									"countries c ON b.country_id = c.id", 
									"loan_types lt ON ap.loan_type_id=lt.id",  
									"time_frequencies tf ON d.interest_frequency_id = tf.id"
								), 
								'where' => array("ap.deleted = 0"), 
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
								), 
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('application' => 'borrower_id');
	}
}
//End
