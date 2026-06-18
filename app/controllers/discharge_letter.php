<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	discharge_letter Module
	
*/
class discharge_letter extends form
{
	function __construct()
	{
		parent::form('applications');
		
		define('AJAX', false);
		$this->set_config('disable_add' , 1);
		
		$this->set_smart_search_fields($smart_search);
		$this->set_config('disable_edit' , true);
		unset($this->bulk_action['delete']);
		
		$this->context_menu['print_discharge_letter'] = array('label' => 'Print Discharge Letter', 'link' => 'disbursement/print_discharge_letter/{did}');
		
		
		$view_fields = array( 
							//'id' => array('class' => 'auto'), 
							'date' => array('class' => 'auto', 'type'=>'date'), 
							'account_number' => array('class' => 'auto', 'label' => 'ACCOUNT', 'link' => 'application/detailed_view/{id}'), 
							'uid' => array('class' => 'auto', 'label' => "ID No."), 
							'borrower' => array('link' => 'borrower/detailed_view/{borrower_id}'), 
							'remarks' => array('class' => 'auto'), 
							'owner' => array('class' => 'auto', 'distinction' => 'true'), 
							'mlas_submission' => array('class'=>'auto', 'type' => 'boolean', 'label' => 'MLAS'), 
							'dp_ref' => array('class'=>'auto'), 
							//'amount' => array('class' => 'auto', 'type'=>'currency', 'label' => 'A-amount'), 
							'damount' => array('class' => 'auto', 'type' => 'currency', 'label' => 'Loan Amount'),
							'due' => array('class' => 'auto', 'type' => 'currency', 'label' => 'Principal Due'), 
							//'loan_status' => array('class' => 'auto', 'distinction' => 'true', 'label' => 'APP Status'),
							'status' => array('class' => 'auto', 'distinction' => 'true', 'label' => 'Loan Status'),
							
							//'creator' => array('class' => 'auto', 'distinction' => 'true'), 
							//'vt_user_id' => array('class' => 'auto'), 
							);
		$this->set_view_fields($view_fields);

		$view_fields_a = array(
								'remarks_text', 
								'surety', 
								'purpose', 
								'loan_type', 
								'agent', 
								'payment_frequency', 
								);
		$this->set_view_fields_a($view_fields_a);
		
		$this->view_code = array(
								'select' => array(
												'a.*',
												'did' => 'd.id', 
												'borrower' => 'b.name',
												'borrower_id' => 'b.id',
												'uid' => 'b.uid',
												//'additional_borrower' => 'b1.name',  
												'surety' => 's.name', 
												'loan_status' => 'ls.name',
												'loan_type' => 'lt.name',  
												'owner' => "CONCAT(vu.first_name, ' ', vu.last_name)", 
												'account_number' => "d.account_number", 
												'purpose' => "lp.name", 
												'agent' => 'ag.name', 
												'payment_frequency' => 'tf.name', 
												'due' => "d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = a.id AND cheque_dishonour !='1' $due_repayment_clause AND deleted = 0)", 
												'status' => "CASE status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END", 
												'damount' => "d.amount",
												'remarks' => "IF(LENGTH(d.Remarks) > 0, 'Yes', '')", 
												'remarks_text' => 'd.Remarks', 
												) ,
									
								'from' => "applications a ",
								'master' => 'a', 
								'join' => array(
									'borrowers b ON b.id = a.borrower_id', 
									//'borrowers b1 ON b1.id = a.additional_borrower_id', 
									'borrowers s ON s.id = a.new_surety_id', 
									//'sureties s1 ON s1.id = a.additional_surety_id', 
									'loan_statuses ls ON ls.id = a.loan_status_id', 
									'loan_types lt ON lt.id = a.loan_type_id', 
									'loan_purposes lp ON lp.id = a.loan_purpose_id', 
									'vt_users vu ON a.vt_user_id = vu.id',
									'vt_users pu ON vu.parent_id = pu.id',  
									'agents ag ON vu.id = ag.vt_user_id', 
									'disbursements d ON d.application_id = a.id', 
									'time_frequencies tf ON d.payment_frequency_id = tf.id', 
									), 
								'where' => array("a.deleted = 0"), 
								);
		
		$this->secondary_modules = array(
			'disbursement' => 'application_id', 
			'payment_schedule' => 'application_id', 
			'repayment' => 'application_id',
			'follow_up' => 'application_id',  
			);
			
		if(session_get('username') != "superadmin" && session_get('username')) $this->enable_ro('vt_user_id');
	}
	
	function view() 
	{
		$this->called_method = 'view';
		
		#Conditional filter to work only on view pages to display current date's entries only
		$current_date = date("Y-m-d");
		$this->view_code['where'][] = "a.date = '$current_date'";
		
		// Display#print_data_table
		$this->print_data_table('view');
	}
	
	function do_before_delete($id)
	{
		goback();
	}
}
//End
