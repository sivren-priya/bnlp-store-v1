<?php
/**
	@class dashboard
	
	@brief
	Manage Dashboards
*/
class dashboard extends form
{
	function __construct()
	{
		parent::form('vt_dashboards');
		
		$view_fields = array(
			'id' ,
			'name' , 
			'is_public' => array(
				'type' => 'boolean'
			) ,
		);
		$this->set_view_fields($view_fields);
		
		$input_fields = array(
			array(
				array(
					'name' => array( 
						'rules' => 'required' 
					) ,
					
					'is_public' => array(
						'type' => 'boolean'
					) ,
				)
			)
		);
		
		$this->set_input_fields($input_fields);
	}
	
	/**
		Save the owner id as well
	*/
	function process_data_set()
	{
		$this->data_set['owner_id'] = get_userid();
	}
}