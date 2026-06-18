<?php

class remarks extends form
{
	function __construct()
	{
		parent::form('remarks');
		define('AJAX', false);
		//$this->set_config('disable_add' , 1);
		//$this->context_menu['mlcb_create'] = array('label' => 'Create MLCB Application', 'link' => 'mlcb_application/add/{uid}');
		$view_fields = array( 
							'remarks' => array('label' => 'Remarks','link' => 'remarks/edit?id={id}'),
							//'color' => array('label' => 'Color Code'),
							);
		$this->set_view_fields($view_fields);

		$this->view_code = array(
								'select' => array(
												'r.*',
												) ,
								'from' => "remarks r",
								'order_by' => array('id' => 'DESC'),
								);
		$input_fields = array(
							array(
								array(
									'remarks' => array('rules' => 'required','type'=>'multitext'), 
									//'color' => array('rules' => 'required'), 
									//'address' => array('rules' => 'required', 'type'=>'multitext'), 
									
								), 
							)
						);
		$this->set_input_fields($input_fields);

		
	}

}
//End
