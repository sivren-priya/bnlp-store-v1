<?php
class vt_class extends form
{
	function __construct()
	{
		parent::form('vt_classes');
		
		//Some context menus
		$this->context_menu['create_form_method'] = array(
			'label' => 'Create Form Method' ,
			'link' => 'vt_class/create_form_method?id={id}'
		);
		
		$this->bulk_action['create_form_method'] = 'Create Form Methods';
		
		$view_fields = array(
			'id' => array('class' => 'auto') ,
			'name' ,
			//'is_public' => array('type' => 'boolean') ,
		);
		
		$this->set_view_fields($view_fields);
		
		$input_fields = array(
			array(
				array(
					'name' => array(
						'rules' => 'required' ,
					) ,
					/*
					'is_public' => array(
						'type' => 'boolean'
					) ,
					*/
					'create_form_methods' => array(
						'label' => 'Create Form Methods ?' ,
						'type' => 'boolean' ,
						'intable' => 'no' ,
					) ,
				)
			)
		);
		
		$this->set_input_fields($input_fields);
		
		$this->secondary_modules = array(
			'vt_method' => 'class_id'
		);
	}
	
	/**
		Create Form Methods if marked
	*/
	function do_after_insert($class_id)
	{
		$cfm = $this->get_input('create_form_methods');
		if($cfm == 1)
		{
			$this->_create_form_method($class_id);
			flash_message('Form Methods created');
		}
	}
	
	function create_form_method()
	{
		$ids = G('id' , $_POST['id']);
		
		$this->_create_form_method($ids);
	}
	
	
	function _create_form_method($ids)
	{
		$ids = is_array($ids) ? $ids : array($ids);
		
		$standard = array( 
			'index' , 
			'add' , 
			'edit' , 
			'view' , 
			'delete' , 
			'search' , 
			//'view_by_id' , 
			'export' , 
			'cumulation' , 
			'quick_search' , 
			//'details' , 
			'bookmark' , 
			//'bulk_action' , 
			'dashboard' ,
			'detailed_view' , 
			'frozen_add' ,
			'import' ,
			//'_print' ,
		);
						
		sort($standard);
		
		$result = $this->db->query("SELECT * FROM vt_classes");
		
		$data_set = array();
		foreach($ids as $class_id)
		{
			foreach($standard as $method)
			{
				$row = array();
				$row['class_id'] = $class_id;
				$row['name'] = $method;
				$data_set[] = $row;				
				
				//Insert and ignore duplicate keys
				//$this->db->query("INSERT IGNORE INTO vt_methods(class_id , name) VALUES('$class_id' , '$method')");
			}
		}
		
		//Insert all methods at once
		if( $this->db->insert_multiple('vt_methods' , $data_set) )
		{
			flash_message('Methods creation done');
		}
		else
		{
			flash_message('error' , 'Methods creation failed. '.$this->db->error_message());
		}
		
		//goback();
	}
}
