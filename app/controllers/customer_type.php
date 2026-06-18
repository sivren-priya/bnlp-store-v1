<?php

class customer_type extends form
{
	function __construct()
	{
		parent::form('customer_type');
		define('AJAX', false);
		//$this->set_config('disable_add' , 1);
		//$this->context_menu['mlcb_create'] = array('label' => 'Create MLCB Application', 'link' => 'mlcb_application/add/{uid}');
		$view_fields = array( 
							'customer_type' => array('label' => 'Customer Type','link' => 'customertype/edit?id={id}'),
							//'color' => array('label' => 'Color Code'),
							);
		$this->set_view_fields($view_fields);

		$this->view_code = array(
								'select' => array(
												'r.*',
												) ,
								'from' => "customer_type r",
								'order_by' => array('id' => 'DESC'),
								);
		$input_fields = array(
							array(
								array(
									'customer_type' => array('rules' => 'required','type'=>'text'), 
									//'color' => array('rules' => 'required'), 
									//'address' => array('rules' => 'required', 'type'=>'multitext'), 
									
								), 
							)
						);
		$this->set_input_fields($input_fields);

		
	}

}
//End
