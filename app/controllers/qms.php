<?php

class qms extends form
{
	function __construct()
	{
		parent::form('qms_queues');
		load_helper("loan");
		define('AJAX', false);
		$this->set_config('disable_edit' , 1);
		//$this->set_config('disable_delete' , 1);
		//$date = date("Y-m-d");
		$view_fields = array( 
							'created_at' => array('class' => 'auto','label'=>'Date'), 
							'queue_number' => array('class' => 'auto','label'=>'Queue Number'),
							'counter_number' => array('class' => 'auto','label'=>'Counter Number'),
							'is_missed' => array('label' => 'Missed?'),
							'first_name' => array('label' => 'Bank Staff'),
							//'call_id' => array('label' => 'Call ID'),
							);
		$this->set_view_fields($view_fields);

		$this->view_code = array(
								'select' => array(
												//'oa.*',
												'created_at'=>'c.created_at',
												'queue_number' => "b.queue_number",
												'counter_number'=> "a.counter_name",
												'is_missed' => "(case c.is_missed when '0' then 'No' when '1' then 'Yes' else '' end)",
												'first_name'=>'d.first_name',
												//'call_id' => 'c.id',
												) ,
									
								'from' => "qms_counters as a, qms_queues as b, qms_calls as c,vt_users as d",
								'where' => array("a.id=c.counter_id AND b.id=c.queue_id and c.user_id=d.id"),
								'order_by' => array('c.created_at' => 'DESC','b.queue_number' => 'asc'),
								);
		
	}
	
}
//End
