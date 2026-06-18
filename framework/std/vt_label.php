<?php
/**
	Labels in this application
*/

class vt_label extends form
{
	function __construct()
	{
		parent::form('vt_labels');
		
		$view_fields = array(
							'id'=>array('class' => 'auto') ,
							'name' ,
						);
		$this->set_view_fields($view_fields);
		
		$input_fields = array(
							array(
								array(
									'name' => array(
										'rules' => 'required' ,
									) ,
								)
							)
						);
		
		$this->set_input_fields($input_fields);
	}
}
