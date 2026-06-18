<?php

class branch extends form
{
	function __construct()
	{
		parent::form('branch');
		define('AJAX', false);
		$this->set_config('disable_add' , 1);
		//$this->context_menu['mlcb_create'] = array('label' => 'Create MLCB Application', 'link' => 'mlcb_application/add/{uid}');
		$view_fields = array( 
							'branch_name' => array('label' => 'Counter Name','link' => 'branch/edit?id={id}'),
							'color' => array('label' => 'Color Code'),
							);
		$this->set_view_fields($view_fields);

		$this->view_code = array(
								'select' => array(
												'b.*',
												) ,
								'from' => "branch b",
								'order_by' => array('id' => 'DESC'),
								);
		$input_fields = array(
							array(
								array(
									'branch_name' => array('rules' => 'required'), 
									'color' => array('rules' => 'required'), 
									'address' => array('rules' => 'required', 'type'=>'multitext'), 
									
								), 
							)
						);
		$this->set_input_fields($input_fields);

		
	}

}
//End
