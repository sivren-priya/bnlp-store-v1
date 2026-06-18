<?php
class vt_designation extends form
{
	function __construct()
	{
		parent::form('vt_designations');
		
		$view_fields = array(
							'id' ,
							'name' ,
							'parent' ,
						);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'd.*' ,
												'parent' => 'dp.name' ,
												) ,
									
								'from' => 'vt_designations d ' ,
								'master' => 'd' ,
								'join' => array(
												'vt_designations dp ON d.parent_id = dp.id' ,
												) ,
								);
		
		$input_fields = array(
							array(
								array(
									
									'name' => array(
										'rules' => 'required' ,
										) ,
									
									'parent_id' => array(
										'label' => 'Parent Designations' ,
										'type' => 'dropdown' ,
										'dropdowndata' => array('parent_id' , 'vt_designations' , 'id' , 'name')
									)  ,
								)
							)
						);
		$this->set_input_fields($input_fields);
	}
	
	/**
		User cannot delete himself
	*/
	function do_before_delete($id)
	{
		if($id == '1')
		{
			flash_message('error' , 'Designation CEO cannot be deleted');
			goback();
		}
	}
	
	/*
	function create_methods()
	{
		$standard = array( 
							'index' , 
							'add' , 
							'edit' , 
							'view' , 
							'delete' , 
							'search' , 
							'view_by_id' , 
							'export' , 
							//'graph' , 
							'cumulation' , 
							'quick_search' , 
							'details' , 
							'bookmark' , 
							'bulk_action' , 
							'dashboard' ,
							'detailed_view' , 
							'frozen_add' ,
						);
		
		$result = $this->db->query("SELECT * FROM vt_classes");
		
		while($r = mysqli_fetch_array($result))
		{
			$class_id = $r['id'];
			$class = $r['name'];
			
			foreach($standard as $method)
			{
				//Insert and ignore duplicate keys
				$this->db->query("INSERT IGNORE INTO vt_methods(class_id , name) VALUES('$class_id' , '$method')");
			}
		}
		
		$this->message->set_message('success' , "Methods creation done");
		goback();
	}*/
}