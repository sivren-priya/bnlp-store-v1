<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	random_account Module
	
*/
class random_account extends form
{
	function __construct()
	{
		parent::form('disbursements');
		
		define('AJAX', false);
		$this->set_config('disable_add' , 1);
		
		$view_fields = array( 
							"account_number", 
							"interest_calculation_method", 
							"payment_frequency", 
							"interest_frequency", 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'd.*',
												'account_number' => "d.account_number", 
												'interest_calculation_method' => "icm.name", 
												"payment_frequency" => "tf.name", 
												"interest_frequency" => "tf1.name"
												) ,
									
								'from' => "disbursements d ",
								'master' => 'a', 
								'join' => array(
									'time_frequencies tf ON d.payment_frequency_id = tf.id', 
									'time_frequencies tf1 ON d.interest_frequency_id = tf1.id', 
									'interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id', 
									), 
								"group_by" => array('d.interest_calculation_method_id', 'd.payment_frequency_id', 'd.interest_frequency_id'), 
								);
	}
}
//End
