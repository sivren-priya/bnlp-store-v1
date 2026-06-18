<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	loan_plan Module
	
*/
class loan_plan extends form
{
	function __construct()
	{
		parent::form('loan_plans');
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'name', 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'lp.*',
												
												) ,
									
								'from' => "loan_plans lp ",
								'master' => 'lp'
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
								), 
								'Interest' => array(
									'interest_rate' => array('label' => 'LABOUR N GOLD DIFF(%)'), 
									'interest_frequency_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('interest_frequency_id', 'time_frequencies', 'id', 'name', 'name'), 
										'label'=>'Frequency', 
										'buttons' => array(),
										'default' => '4', 
									),
									//'late_interest_rate' => array('label' => 'Late Interest(%)'), 
									/* 'late_fee_percent' => array(
										'label' => 'Late Fee(%)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_fee'),
										)
									),  */
									'interest_calculation_method_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('interest_calculation_method_id', 'interest_calculation_methods', 'id', 'name', 'name'), 
										'label'=>'Calc. Method', 
										'buttons' => array(),
										'default' => '1', 
									),
									'interest_calculation_method_id' => array(
										'type' => 'list' ,
										'data_set' => $this->db->get_hash("SELECT id, IF(name = 'Compound Interest', 'Reducing Interest', name) FROM interest_calculation_methods"),
										'label'=>'Calc. Method', 
									),
								), 
								/* 'Fees' => array(
									'acceptance_fee_percent' => array(
										'label' => 'Acceptance(%)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_fee'),
										)
									), 
									'legal_fee_percent' => array(
										'label' => 'Legal(%)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_fee'),
										)
									), 
									/*'renewal_fee_percent' => array(
										'label' => 'Renewal(%)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_fee'),
										)
									),*/ 
									/* 'contract_variation_fee_percent' => array(
										'label' => 'Contract Var(%)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_fee'),
										)
									),  */
									/* 'cheque_dishonour_fee_percent' => array(
										'label' => 'Cheque/GIRO(%)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_fee'),
										)
									),  */
									/* 'termination_fee_percent' => array(
										'label' => 'Termination(%)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_fee'),
										)
									),  */
								/*),  */
								'Fees' => array(
									'acceptance_fee' => array(
										'label' => 'Processing($)', 
									), 
									'late_fee' => array(
										'label' => 'Late Fee($)', 
									), 
									'legal_fee' => array(
										'label' => 'Delivery($)', 
									), 
									'contract_variation_fee' => array(
										'label' => 'Contract Var($)', 
									),
								),
								'Disbursement Values' => array(
									'amount', 
									'installments', 
									'payment_frequency_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('payment_frequency_id', 'time_frequencies', 'id', 'name', 'name'), 
										'label'=>'Pay Freq.', 
										'buttons' => array(), 
										'default' => '4', 
									),  
									'first_payment_date' => array(
										'label'=>'First Pay Date', 
										'type' => 'list', 
										'data_set' => array(
											'1-d' => 'After 1 day', 
											'15-d' => 'After 15 days', 
											'1-w' => 'After 1 week', 
											'2-w' => 'After 2 weeks', 
											'1-m' => 'After 1 month', 
										)
									), 
									'book_id' => array(
										'type'=>'dropdown',
										'has_first' => array('0'),  
										'dropdowndata'=>array('book_id', 'books', 'id', 'name', 'name'), 
										'label'=>'Book 1', 
										'module'=>'ledger', 
										'class'=>'ledger', 
										'where'=>"Bank='1'", 
										'buttons' => array(),
									),
									'payment_type_id' => array(
										'type'=>'dropdown', 
										'has_first' => array('0'),  
										'dropdowndata'=>array('payment_type_id', 'payment_types', 'id', 'name', 'name'), 
										'label'=>'Pay Type 1', 
										'buttons' => array(), 
									),
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('teacher' => 'loan_plan_id');
	}
	
	function get_details($id)
	{
		$id = $this->db->mres($id);
		$query = $this->db->query("SELECT * FROM loan_plans WHERE id = '$id'");
		if(mysqli_num_rows($query) == 1)
		{
			die(json_encode(mysqli_fetch_assoc($query)));
		}
	}
}
//End
