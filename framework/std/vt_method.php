<?php
class vt_method extends form
{
	function __construct()
	{
		parent::form('vt_methods');
		
		$view_fields = array(
							'id' => array('class' => 'auto'),
							'name',
							'class' => array('class' => 'auto'),
						);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'm.*',
												'class' => 'c.name',
												),
									
								'from' => 'vt_methods m ',
								'master' => 'm',
								'join' => array(
												'vt_classes c ON m.class_id = c.id',
												),
								);
		
		$input_fields = array(
							array(
								array(
									
									'name' => array(
										'rules' => 'required',
										),
									
									'class_id' => array(
														'label' => 'Class',
														'type' => 'dropdown',
														'dropdowndata' => array('class_id', 'vt_classes', 'id', 'name')
													) ,
									)
									
								)
							);
		$this->set_input_fields($input_fields);
	}
	/*
	function create_methods()
	{
		$standard = array( 
							'index', 
							'add', 
							'edit', 
							'view', 
							'delete', 
							'search', 
							'view_by_id', 
							'export', 
							//'graph', 
							'cumulation', 
							'quick_search', 
							'details', 
							'bookmark', 
							'bulk_action', 
							'dashboard',
							'detailed_view', 
							'frozen_add',
						);
		
		$result = $this->db->query("SELECT * FROM vt_classes");
		
		while($r = mysqli_fetch_array($result))
		{
			$class_id = $r['id'];
			$class = $r['name'];
			
			foreach($standard as $method)
			{
				//Insert and ignore duplicate keys
				$this->db->query("INSERT IGNORE INTO vt_methods(class_id, name) VALUES('$class_id', '$method')");
			}
		}
		
		$this->message->set_message('success', "Methods creation done");
		goback();
	}*/
}
