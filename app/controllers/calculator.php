<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	calculator Module
	
*/
class calculator extends form
{
	function __construct()
	{
		parent::form('');
		
		$input_fields = array(
							array(
								'Input' => array(
									'amount' => array(
										'events' => array(
											'client' => array('onkeyup' => 'calculate_interest'),
										)
									),
									'interest_rate' => array(
										'events' => array(
											'client' => array('onkeyup' => 'calculate_interest'),
										)
									), 
									'interest_frequency' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('interest_frequency', 'time_frequencies', 'ratio', 'name', 'name'), 
										'label'=>'Interest Frequency', 
										'buttons' => array(), 
										'events' => array(
											'client' => array('onchange' => 'calculate_interest'),
										)
									),
									'interest_calculation_method' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('interest_calculation_method', 'interest_calculation_methods', 'code', 'name', 'id'), 
										'label'=>'Interest Calculation Method', 
										'buttons' => array(), 
										'events' => array(
											'client' => array('onchange' => 'calculate_interest'),
										)
									),
									'payment_terms' => array(
										'events' => array(
											'client' => array('onkeyup' => 'calculate_interest'),
										), 
										'label' => 'Installments', 
									), 
									'payment_frequency' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('payment_frequency', 'time_frequencies', 'ratio', 'name', 'name'), 
										'label'=>'Payment Frequency', 
										'buttons' => array(), 
										'events' => array(
											'client' => array('onchange' => 'calculate_interest'),
										)
									),
								), 
								'Output' => array(
									'installment_amount'
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		$this->submit_buttons = "false";
	}
}
//End
