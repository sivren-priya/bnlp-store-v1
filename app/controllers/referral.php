<?php

class referral extends form
{
	function __construct()
	{
		parent::form('referral');
		define('AJAX', false);
		//$this->set_config('disable_add' , 1);
		//$this->context_menu['mlcb_create'] = array('label' => 'Create MLCB Application', 'link' => 'mlcb_application/add/{uid}');
		$view_fields = array( 
							'name' => array('label' => 'Name','link' => 'referral/edit?id={id}'),
							);
		$this->set_view_fields($view_fields);

		$this->view_code = array(
								'select' => array(
												'r.*',
												) ,
								'from' => "referral r",
								'order_by' => array('id' => 'DESC'),
								);
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'), 
									
								), 
							)
						);
		$this->set_input_fields($input_fields);

		
	}

}
//End
