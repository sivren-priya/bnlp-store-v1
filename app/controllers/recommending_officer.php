<?php

class recommending_officer extends form
{
	function __construct()
	{
		parent::form('recommending_officer');
		define('AJAX', false);
		//$this->set_config('disable_add' , 1);
		//$this->context_menu['mlcb_create'] = array('label' => 'Create MLCB Application', 'link' => 'mlcb_application/add/{uid}');
		$view_fields = array( 
							'officer_name' => array('label' => 'Officer Name','link' => 'recommending_officer/edit?id={id}'),
							//'color' => array('label' => 'Color Code'),
							);
		$this->set_view_fields($view_fields);

		$this->view_code = array(
								'select' => array(
												'r.*',
												) ,
								'from' => "recommending_officer r",
								'order_by' => array('id' => 'DESC'),
								);
		$input_fields = array(
							array(
								array(
									'officer_name' => array('rules' => 'required'), 
									//'color' => array('rules' => 'required'), 
									//'address' => array('rules' => 'required', 'type'=>'multitext'), 
									
								), 
							)
						);
		$this->set_input_fields($input_fields);

		
	}

}
//End
