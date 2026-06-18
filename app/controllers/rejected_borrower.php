<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	borrower Module
	
*/
class rejected_borrower extends form
{
	function __construct()
	{
		parent::form('borrowers_rejected');
		
		define('AJAX', false);
		
		$view_fields = array( 
							'uid' => array('class' => 'auto', 'label' => 'ID Number'), 
							'name' => array('class' => 'auto'), 
							'contact' => array('class' => 'auto'), 
							'creator' => array('class' => 'auto'), 
							'created_on' => array('class' => 'auto', 'type'=>'date'), 
							'address',
							'reason', 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'br.*',
												) ,
									
								'from' => "borrowers_rejected br ",
								'master' => 'br', 
								);
		
		$input_fields = array(
							array(
								array(
									'uid' => array('class' => 'auto', 'label' => 'ID Number'), 
									'name' => array('class' => 'auto'), 
									'contact' => array('class' => 'auto'), 
									'address' => array('type' => 'multitext'),
									'reason' => array('type' => 'multitext'),
								), 
							)
						);
		$this->set_input_fields($input_fields);
	}
	
	function process_view_data()
	{
		foreach($this->rset as &$row)
		{
			$sql = "SELECT CONCAT(vu1.first_name, ' ', vu1.last_name) FROM vt_audit_log val LEFT JOIN vt_users vu1 ON val.user_id = vu1.id WHERE val.last_insert_id = '{$row['id']}' AND val.controller = 'rejected_borrower' AND val.method = 'add'";
			$row['creator'] = $this->db->get_first($sql);
			
			$sql = "SELECT val.created_on FROM vt_audit_log val LEFT JOIN vt_users vu1 ON val.user_id = vu1.id WHERE val.last_insert_id = '{$row['id']}' AND val.controller = 'rejected_borrower' AND val.method = 'add' ORDER BY created_on DESC";
			$row['created_on'] = $this->db->get_first($sql);
		}
		
		$this->__call('process_view_data');
	}
}
//End
