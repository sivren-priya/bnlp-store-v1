<?php
/**
	@class dashboard_perm
	
	@brief
	Manage Dashboard Sharing Permissions
*/
class dashboard_perm extends form
{
	function __construct()
	{
		parent::form('vt_dashboard_perms');
		
		$view_fields = array(
			'id' ,
			'dashboard' , 
			'receiver_code' ,
		);
		
		$this->set_view_fields($view_fields);
		
		//View code
		$this->view_code = array(
			'select' => array(
				'dbp.*' ,
				'dashboard' => 'dbrd.name' ,
			) ,
			'from' => 'vt_dashboard_perms dbp ' ,
			'master' => 'dbp' ,
			
			'join' => array(
				'vt_dashboards dbrd ON dbp.dashboard_id = dbrd.id' ,
			) ,
		);
		
		/*
			Collection of User ids and Role ids
		*/
		$query = "
		SELECT concat('U:' , id) as code , concat('USER : ' , username) as name FROM vt_users UNION
		SELECT concat('R:' , id) as code , concat('ROLE : ' , name) as name FROM vt_roles
		";
		
		$rows = $this->db->get_rows($query);
		
		$receiver_codes = array();
		foreach($rows as $row)
		{
			$receiver_codes[ $row['code'] ] = $row['name'];
		}
		
		$input_fields = array(
			array(
				array(
					'dashboard_id' => array( 
						'type' => 'dropdown' ,
						'dropdowndata' => array('' , 'vt_dashboards' ,'id' , 'name' , 'name') ,
						'label' => 'Dashboard' ,
					) ,
					
					'receiver_code' => array(
						'label' => 'Receiver' ,
						'type' => 'list' ,
						'data_set' => $receiver_codes ,
					) ,
				)
			)
		);
		
		$this->set_input_fields($input_fields);
	}
}