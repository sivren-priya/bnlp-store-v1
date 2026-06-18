<?php

class action
{
	/**
		Function to show all entries serially
	*/
	function view() 
	{
		$this->called_method = 'view';
		
		// Display#print_data_table
		$this->print_data_table('search');
		

	}
	
	/**	
		Function to do advanced search from a list of filter criterias
	*/
	function search()
	{
		$this->called_method = 'search';
		


		$this->print_data_table('search');
	}
	
	/**
		Do quick search using a search term
	*/
	function quick_search()
	{
		$this->called_method = 'quick_search';
		


		$this->print_data_table('quick_search');
	}
	
	/**
		Do quick search using a search term
	*/
	function smart_search()
	{
		$this->called_method = 'smart_search';
		


		$this->print_data_table('smart_search');
	}
	
	/**
		Method to display an entry by id
	*/
	function view_by_id() {
		$this->called_method = 'view_by_id';
		


		$this->print_data_table('view_by_id');
	}
	
	
	/**
		Method to do cumulation 1D or 2D or Search
	*/
	function cumulation($print = '0')
	{
		$this->check_permission(__METHOD__);
		
		$this->called_method = 'cumulation';
		//1D Cumulation
		if(G('submit') == '1D-Cumulation')
		{
			$this->cumulation_1d($print);
		}
		
		//2D Cumulation
		if(G('submit') == '2D-Cumulation')
		{
			$this->cumulation_2d($print);
		}
	}
	
	function detailed_view($key)
	{
		$this->called_method = 'detailed_view';
		
		$this->init_input_fields();
		
		$this->_detailed_view($key);
	}
	
	/**
		Method to create new entry
	*/
	function add()
	{
		if($this->get_config('disable_add') == 1)
		{
			flash_message('error' , 'Add is disabled');
			goback();
		}
		
		$this->called_method = 'add';
		
		// Utilities#init_input_fields
		$this->init_input_fields();
		
		//Call the add handler
		// Entry#_handler_add
		$this->_handler_add();
	}
	/*
	function ajax_add()
	{// NOT IN USE YET
		$this->called_method = 'add';
		
		$this->init_input_fields();
		$this->ajax_add_form();
	}
	*/
	/**
		Method to create new entry in frozen style :D
		Freeze the value of a particular control to a certain value in the add form
	*/
	function frozen_add($field , $value)
	{
		$this->called_method = 'frozen_add';
		
		$this->init_input_fields();
		
		$this->set_input($field , $value);
		$this->set_input_control_property($field , 'readonly' , true);
		
		// Entry#_handler_add
		return $this->_handler_add();
	}
	
	/**
		@brief
		Method to edit existing entry
	*/
	function edit()
	{
		if($this->get_config('disable_edit') == 1)
		{
			flash_message('error' , 'Edit is disabled');
			goback();
		}
		
		$this->called_method = 'edit';
		
		// Utilities#init_input_fields
		$this->init_input_fields();
		
		//Call the edit handler
		// Entry#_handler_edit
		$this->_handler_edit();
	}
	
	
	/**
		Function to copy an entry
		- Load database values to controls using key
		- Calls the add method , which automatically fills the input data in the form
	*/
	function copy($key) 
	{
		$this->called_method = 'add';
		
		$this->init_input_fields();
		
		if(! $this->load_db_to_controls($key))
		{
			die('Error Loading Values From Database');
		}
		
		//Call the add handler
		return $this->_handler_add();
	}
	
	//Method to redraw a control
	function redraw($form , $field) 
	{
		$this->output->enable_profiler(false);
		
		$this->init_input_fields($form);
		
		/*
			Multientry :)
		*/
		if(stristr($field , '['))
		{
			preg_match('@(.*?)\[.*?\]\[(.*?)\]@' , $field , $data);
			
			$a = $data[1];
			$b = $data[2];
			
			//echo $a , $b;
			//print_r($this->_input_controls[$a]);
			if(isset($this->_input_controls[$a]))
			{
				echo $this->_input_controls[$a]->template_controls[$b]->draw();
			}
			else
			{
				echo "No Such control called $a exists";
			}
			
		}
		
		else if(isset($this->_input_controls[$field]))
		{
			echo $this->_input_controls[$field]->draw();
		}
		
		else
		{
			die("Trying draw non-existant field : $field");
		}
	}
	
	//For internal calling :) , not through browsers i mean
	function cumulation_1d_graph($params)
	{
		$this->called_method = 'cumulation_1d_graph';
		


		return $this->_cumulation_1d_graph($params);
	}
	
	//For internal calling :) , not through browsers i mean
	function cumulation_2d_graph($params)
	{
		$this->called_method = 'cumulation_2d_graph';
		


		return $this->_cumulation_2d_graph($params);
	}
	
	function cumulation_1d_table($params)
	{
		$this->called_method = 'cumulation_1d_table';
		


		return $this->_cumulation_1d_table($params);
	}
	
	/**
		@brief
		Call a method of the input controls - the method must exist for that particular input control
		input fields will take other information from get or post
	*/
	function input_gate($form_name , $field , $method)
	{
		$this->init_input_fields($form_name);
		
		
		
		/*
			Special processing for multi entry controls
		*/
		if(stristr($field , '['))
		{
			preg_match('@(.*?)\[.*?\]\[(.*?)\]@' , $field , $data);
			
			$a = $data[1];
			$b = $data[2];
			
			
			
			
			$this->_input_controls[$a]->template_controls[$b]->$method();
		}
		else
		{
			$this->_input_controls[$field]->$method();
		}
	}
	
	/**
		Method to create new entry
	*/
	/*
	function bulk_entry()
	{
		$this->called_method = 'bulk_entry';
		
		$input_fields =
			array(
				array(
				
				'Turnover' => array(
					'data' => array(
						'label' => 'Turnovers' ,
						'type' => 'multientry' ,
						'intable' => 'no' ,
											
						'multi_fields' => reset(reset($this->input_fields))
						)
					)
				)
			);
		
		
		$this->set_input_fields($input_fields);
		
		$this->init_input_fields();
		
		$this->set_config('insert_multiple' , false);
		
		$this->_handler_bulk_add();
	}*/
}
