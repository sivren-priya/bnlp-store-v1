<?php
class dashbox extends form
{
	function __construct()
	{
		parent::form('vt_dashboxes');
		
		$view_fields = array(
							'id' ,
							'name' ,
							'category' ,
							'class' ,
							'method' ,
							'mode' ,
						);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'd.*' ,
												'category' => 'dc.name' ,
												) ,
									
								'from' => 'vt_dashboxes d  ' ,
								'master' => 'd' ,
								'join' => array(
												'vt_dashbox_categories dc ON d.category_id = dc.id' ,
												) ,
								);
		
		$input_fields = array(
							array(
								array(
									
									'name' => array(
										'rules' => 'required' ,
										) ,
									
									'category_id' => array(
														'label' => 'Category' ,
														'type' => 'dropdown' ,
														'dropdowndata' => array('category_id' , 'vt_dashbox_categories' , 'id' , 'name')
													)  ,
									
									'class' ,
									'method' ,
									'mode' ,
									'params' => array('type' => 'multitext')
									
									//'url' => array('rules' => 'required')
									
									)
									
								)
							);
		$this->set_input_fields($input_fields);
	}
	
	function process_view_data($rset)
	{
		foreach($rset as &$row) 
		{
			//$row['name'] = anchor($row['url'] , $row['name']);
		}
		return $this->__call('process_view_data');
	}
	
	function remove($id)
	{
		$this->db->query("DELETE FROM vt_dashboxes WHERE id = '$id'");
	}
}