<?php
/**
	@brief
	Dashlets are put on dashboard
	
	@details
	Dashlets are on some dashboard
*/
class dashlet extends form
{
	function __construct()
	{
		parent::form('vt_dashlets');
		
		$this->post_head['change'] = 'Change';
		
		$view_fields = array(
			'id' ,
			'name' ,
			'dashboard' ,
			'class' ,
			'method' ,
			'mode' => array(
				'type' => 'list' ,
				'data_set' => array(
					'sts' => 'Statistics' ,
					'bmk' => 'Bookmark' ,
					'cgp' => 'Cumulation Graph' ,
					'ctl' => 'Cumulation Table' ,
					'udg' => 'User Defined Graph'
				)
			),
			'is_enabled' => array(
				'type' => 'boolean' ,
			)
		);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
			'select' => array(
				'd.*' ,
				'dashboard' => 'dc.name' ,
			) ,
				
			'from' => 'vt_dashlets d  ' ,
			'master' => 'd' ,
			
			'join' => array(
				'vt_dashboards dc ON d.dashboard_id = dc.id' ,
			) ,
		);
		
		$input_fields = array(
			array(
				array(
					'name' => array(
						'rules' => 'required' ,
					) ,
					'dashboard_id' => array(
						'label' => 'Dashboard' ,
						'type' => 'dropdown' ,
						'dropdowndata' => array('' , 'vt_dashboards' , 'id' , 'name')
					)  ,
					'class' ,
					'method' ,
					'mode' ,
					'params' => array('type' => 'multitext')
				)
			)
		);
		
		$this->set_input_fields($input_fields);
	}
	
	function process_view_data()
	{
		foreach($this->rset as &$row) 
		{
			//$row['name'] = anchor($row['url'] , $row['name']);
			if(intval($row['is_enabled']) == 1)
			{
				//put the disable link
				$row['change'] = anchor(site_url('dashlet/disable/'.$row[$this->primary_key]) , 'Disable');
			}
			else
			{
				//put the disable link
				$row['change'] = anchor(site_url('dashlet/enable/'.$row[$this->primary_key]) , 'Enable');
			}
			
		}
		return $this->__call('process_view_data');
	}
	
	/**
		@brief
		Callable from ajax frontend ?
	*/
	function remove($id)
	{
		if(!$this->db->query("DELETE FROM vt_dashlets WHERE id = '$id'"))
		{
			die("Dashlet Delete Failed!");
		}
	}
	
	/**
		@brief
		Enable dashlets
	*/
	function enable($id)
	{
		if(!$this->db->query("UPDATE vt_dashlets SET is_enabled = 1 WHERE id = '$id'"))
		{
			flash_message("Could not enable dashlet");
		}
		else
		{
			flash_message('Dashlet enabled');
		}
		goback();
	}
	
	/**
		@brief
		Disable dashlets
	*/
	function disable($id)
	{
		if(!$this->db->query("UPDATE vt_dashlets SET is_enabled = 0 WHERE id = '$id'"))
		{
			flash_message("Could not disable dashlet");
		}
		else
		{
			flash_message('Dashlet disabled');
		}
		
		goback();
	}
}
