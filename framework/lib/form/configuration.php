<?php
/**
	@class configuration
	
	@brief
	Provides configuration functionality for every component
	
	@details
	Viraat Form Framework
	Author : Prasshhant Pugalia
	Url : http://www.omikrosys.com/
	
*/

class configuration
{
	/**
		@brief
		Lets open the configure form :D
		
		@details
		It just provides its own set of input fields
		Rest of the form is generated as an entry form. Thats all
	*/
	function configure()
	{
		$this->called_method = 'configure';
		
		//Set the page title
		$this->module = $this->module . ' (Configure)';
		
		$c = $this->class_name;
		
		
		$qs_fields = $this->get_search_fields();
		$q = array();
		
		foreach($qs_fields as $f => $p)
		{
			$q[$f] = $p['label'];
		}
		
		//Create the default configuration form for this module
		$input_fields = array(
			'Settings' => array(
				
				//Options for display of view fields in this sections
				'Display' => array(
					/*
					'title' => array(
						'remarks' => 'Default title for this report. Displayed in the heading' ,
					) ,
					'description' => array(
						'remarks' => 'Description for the report' ,
					) ,
					*/
					'default_sort_field' => array(
						'label' => 'Default Sort Field' ,
						'type' => 'list' ,
						'data_set' => $this->get_vf() ,
					) ,
					
					'default_sort_order' => array(
						'label' => 'Default Sort Order' ,
						'type' => 'list' ,
						'data_set' => array(
							'ASC' => 'Ascending' , 
							'DESC' => 'Descending'
						) ,
					) ,
					
					'display_rows' => array(
						'label' => 'Default Display Rows' ,
						'default' => '20' ,
					) ,
					
					'display_grand_total' => array(
						'label' => 'Display Grand Total' ,
						'type' => 'boolean' ,
					) ,
				) ,
				
				//Options related to quick searching in this component
				'Quick Search' => array(
					
					//Default quick search type , Exact or Broad ?
					'default_qs_type' => array(
						'label' => 'Default Quick Search Type' ,
						'type' => 'list' ,
						
						'data_set' => array(
							'exact' => 'Exact Match' , 
							'broad' => 'Broad Match'
						) ,
						
						'default' => 'broad' ,
					) ,
					
					//Default fields to select in quick search boxes , save as a serialized array in options table
					'default_qs_fields' => array(
						'label' => 'Default Quick Search Fields' ,
						'type' => 'multiselect' ,
						'data_set' => $q , 
					) ,
				) ,
				
				//Options related to quick searching in this component
				'Tooltips' => $this->get_tooltips_section() ,
				
			) ,
		);
		
		//set the input fields in form name - configuration
		$this->set_input_fields($input_fields , 'configuration');
		
		//Initialise the input fields right away
		$this->init_input_fields('configuration');
		
		//To hide the save+new button ? what a zoke
		$this->set_config('disable_add' , 1);
		
		//Call the configuration form handler
		$this->_handler_configuration();
	}
	
	/**
		@brief
		The handler for configuration form loading and submission
		
		@details
		This function loads the configuration page as well as 
		when configure form of a component is submitted , this is called to save the data
	*/
	function _handler_configuration()
	{
		//If no input fields then go back
		if(!count($this->input_fields))
		{
			flash_message('info' , 'Nothing to input');
			goback();
		}
		
		if( $this->form_submitted() ) 
		{
			//Gather the input and assign them default values
			$this->gather_input();
			
			//If valid then go for db insertion
			if( $this->validate_input() ) 
			{
				//Update the data
				$this->update_configuration_data();
				
				//Ajax based submission
				if(is_ajax_request())
				{
					//$o = $this->get_json_object();
					$o = array();
					$o['action'] = 'configure';
					$o['status'] = 'SUCCESS';
					
					//$o['reload_form'] = $this->get_config('reload_form');
					
					//$o = $this->flash_json($o);
					//exit( json_encode($o) );
					//$this->flash('Configuration saved successfully2' , 'success');
					$this->flash_json($o);
				}
				
				else
				{
					//REDIRECT TO ADD PAGE AGAIN FOR MORE ENTRIES
					if(	stristr(P('submit_action') , 'stay'))
					{
						redirect("{$this->class_name}/configure");
					}
					else
					{
						redirect($_SESSION['previouspage']);
					}
				}
			}
		}
		//Else if was an edit page then load some editable data
		else if( $_SERVER['REQUEST_METHOD'] == 'GET' )
		{
			//Save the previous page - i.e. the page from where the user came here
			$_SESSION['previouspage'] = $_SERVER['HTTP_REFERER'];
			
			if(! $this->load_configuration() )
			{
				die('Error Loading Configuration values From Database');
			}
		}
		else
		{
			flash_message('error' , 'Unknown request method');
			goback();
		}
		
		//Now generate the entry form
		$this->_entry_form('Edit');
	}
	
	/**
		@brief
		Function to update data in database - called via the edit form of a module
	*/
	function update_configuration_data()
	{
		$this->get_db_input();
		$data_set = $this->data_set;
		
		//Save them to options table
		$this->set_option($data_set);
		
		//Clear the apc cache after configuration update
		$this->apc->clear_cache();
		
		//Set status message
		//$this->flash('Configuration saved successfully' , 'success');
		flash_message('Configuration saved successfully');
	}
	
	/**
		@brief
		Load the configuration values into the form :)
	*/
	function load_configuration()
	{
		$prefix = $this->option_prefix;
		
		$class_name = $this->class_name;
		
		$result = $this->db->query( "SELECT * FROM options WHERE name LIKE '$prefix%' " );
		
		if($result)
		{
			$options = array();
			
			while($r = mysqli_fetch_assoc($result))
			{
				$k = str_replace( $prefix , '' , $r['name']);
				$options[ $k ] = $r['value'];
			}
			
			
			
			$input_controls = $this->get_input_controls();
			
			foreach ($input_controls as $f => $i)
			{
				$i->set_db_value($options[$f]);
			}
			
			return true;
		}
		
		else
		{
			flash_message('error' , "Database query error in load_configuration : ".$this->db->error_message());
			flash_message('info' , "Query was : ".$this->db->error_query());
			goback();
		}
		
		return false;
	}
	
	/**
		@brief
		Get labels and names of all view fields
	*/
	function get_vf()
	{
		$vfs = $this->get_all_view_fields();
		
		$o = array();
		foreach($vfs as $field => $prop)
		{
			$o[$field] = $prop['label'];
		}
		
		//$o['rand()'] = 'Random Function';
		
		return $o;
	}
	
	/**
		@brief
		Generate the section for tooltips input
	*/
	function get_tooltips_section()
	{
		$a = array();
		
		$vfs = $this->get_all_view_fields();
		
		foreach($vfs as $f => $p)
		{
			$a['tooltip_'.$f] = array('label' => $p['label']);
		}
		
		return $a;
	}
}
