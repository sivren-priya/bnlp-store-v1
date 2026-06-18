<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	transaction Module
	
*/
class transaction extends form
{
	function __construct()
	{
		parent::form('transactions');
		
		$view_fields = array( 
							'date' => array('class' => 'auto', 'type'=>'date'), 
							'type' => array('class' => 'auto'), 
							'lf' => array('label'=>'From'), 
							'lt' => array('class' => 'auto', 'label'=>'To'),
							'amount' => array('class' => 'auto', 'type'=>'currency'), 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												't.*',
												'lf' => 'lf.name', 
												'lt' => 'lt.name', 
												'type' => 'tt.name'
												) ,
									
								'from' => "transactions t ",
								'master' => 't', 
								'join' => array(
									'ledgers lf ON lf.id = t.from_id', 
									'ledgers lt ON lt.id = t.to_id', 
									'transaction_types tt ON t.transaction_type_id = tt.id'
									), 
								);
		
		$input_fields = array(
							array(
								array(
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('teacher' => 'transaction_id');
	}
}
//End
