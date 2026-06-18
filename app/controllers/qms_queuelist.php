<?php

class qms_queuelist extends form
{
	function __construct()
	{
		parent::form('qms_queues');
		define('AJAX', false);
		
		$view_fields = array( 
							'created_at' => array('class' => 'auto', 'type'=>'date','label'=>'Date'), 
							'queue_number' => array('label' => 'Queue Number','link' => 'qms_queuelist/edit?id={id}'),
							//'called' => array('label' => 'Called?','link' => 'qms_queuelist/edit?id={id}'),
							);
		$this->set_view_fields($view_fields);

		$this->view_code = array(
								'select' => array(
												'q.*',
												//'called' => "(case q.called  when '0' then 'No' when '1' then 'Yes' else '' end)",
												//'q.counter_name',
												) ,
								'from' => "qms_queues q",
								'order_by' => array('q.id' => 'DESC'),
								);
		$input_fields = array(
							array(
								array(
									'queue_number' => array('rules' => 'required'), 
									//'called' => array('rules' => 'required'), 
									/*'called' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('', 'loan_types', 'id', 'name', 'name'), 
										'label'=>'Called?', 
										'default' => '2', 
										'rules' => 'required', 
										'buttons' => '',
									),*/
									
								), 
							)
						);
		$this->set_input_fields($input_fields);

		
	}
	
}
//End
