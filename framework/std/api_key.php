<?php
class api_key extends form
{
	function __construct()
	{
		parent::form('vt_api_keys');
		
		//Some context menus
		$this->context_menu['create_form_method'] = array(
			'label' => 'Enable' ,
			'link' => 'api_key/enable_key/{id}'
		);
		
		$this->bulk_action['create_form_method'] = 'Create Form Methods';
		
		$view_fields = array(
			'id' => array('class' => 'auto') ,
			'api_key' => array('class' => 'auto') ,
			'comments', 
			'enabled' => array('type' => 'boolean', 'class' => 'auto') ,
			'hide_loan_amount' => array(
				'type' => 'boolean'
			)
		);
		
		$this->set_view_fields($view_fields);
		
		$input_fields = array(
			array(
				array(
					'enabled' => array(
						'type' => 'boolean' ,
					) ,
					'comments' ,
					'hide_loan_amount' => array(
						'type' => 'boolean'
					)
				)
			)
		);
		
		$this->set_input_fields($input_fields);
		
		//$this->set_config('disable_edit' , true);
	}
	
	function process_data_set()
	{
		//???
		$this->data_set['api_key'] = md5(time());
	}
	
	function enable_key($id)
	{
		if($this->db->query("UPDATE vt_api_keys SET enabled = 1 WHERE id = '$id'"))
		{
			flash_message('success' , 'Enabled');
		}
		goback();
	}
}
