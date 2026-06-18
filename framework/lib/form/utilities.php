<?php
/**
	@class utilities
	
	@details
	Provides utility functions for Framework
	
	Mixin Class Utilities
	Used by form framework
*/

require_once 'input_control.php';

class utilities
{
	/**
		@brief
		Bookmark a given page
		
		@details
		Action > Bookmark is handled by this method
		
		Method bookmark
		Used to save a link as a bookmark
		Logic : Create a report based on criterias and filters
		
		Dashlet mode - bmk
	*/
	function bookmark()
	{
		$name = P('name');
		$dashboard_id = P('dashboard_id');
		
		$this->load->library('uri');
		
		$info = $this->uri->parse_url($_SERVER['HTTP_REFERER']);
		//echo $_SERVER['HTTP_REFERER'];
		//print_r($info);
		
		//exit;
		
		$class = $info['class'];
		$method = $info['method'];
		$params = $this->db->mres($info['params']);
		
		$to_insert = array(
			'name' => $name , 
			'class' => $class , 
			'method' => $method , 
			'params' => $params , 
			'mode' => 'bmk' , 
			'dashboard_id' => $dashboard_id ,
			'is_enabled' => 1
		);
		
		if( $this->db->insert('vt_dashlets' , $to_insert , true))
		{
			flash_message('Bookmark was saved successfully');
			cleardir('tmp/cache');
		}
		else
		{
			flash_message('error' , "Bookmark creation failed.");
			flash_message('info' , "DB query was : ".$this->db->error_query());
		}
		
		goback();
	}
	
	/**
		@brief
		Create a report
		
		Method Report
		Used to save a link as a Report
		Logic : Create a report based on criterias and filters
		
		Dashlet mode rpt
	*/
	function report()
	{
		$name = P('name');
		$dashboard_id = P('dashboard_id');
		
		$this->load->library('uri');
		
		$info = $this->uri->parse_url($_SERVER['HTTP_REFERER']);
		$class = $info['class'];
		$method = $info['method'];
		$params = $this->db->mres($info['params']);
		
		$to_insert = array('name' => $name , 'class' => $class , 'method' => $method , 'params' => $params , 'mode' => 'rpt' , 'dashboard_id' => $dashboard_id);
		
		if( $this->db->insert('vt_dashlets' , $to_insert , true))
		{
			flash_message('Report was saved successfully');
			cleardir('tmp/cache');
		}
		else
		{
			flash_message('error' , "report creation failed.");
			flash_message('info' , "DB query was : ".$this->db->error_query());
		}
		
		goback();
	}
	
	/**
		Method Report
		Used to save a link as a Report
		Logic : Create a report based on criterias and filters
		
		Dashlet mode rpt
	*/
	function alert()
	{
		$name = P('name');
		$dashboard_id = P('dashboard_id');
		$mode = P('alert_mode');
		
		$this->load->library('uri');
		
		$info = $this->uri->parse_url($_SERVER['HTTP_REFERER']);
		$class = $info['class'];
		$method = $info['method'];
		$params = $info['params'];
		
		parse_str($params , $pms);
		
		//Add the view field and function if any - Come from report table overview
		
		$pms['value_limit'] = P('value_limit');
		$pms['criteria'] = P('criteria');
		
		//CUMULATIVE ALERTS
		if(stristr($pms['submit'] , 'Cumulation'))
		{
			
		}
		//TABLE ALERTS provide their own value field and value functions
		else
		{
			$pms['value_field'] = P('value_field');
			$pms['value_function'] = P('value_function');
		}
		
		if($pms['submit'] == 'Search')
		{
			$method = 'search';
		}
		
		
		$params = http_build_query($pms);
		
		$to_insert = array(
			'name' => $name , 
			'class' => $class , 
			'method' => $method , 
			'params' => $params , 
			'mode' => $mode , 
			'dashboard_id' => $dashboard_id
		);
		
		if( $this->db->insert('vt_dashlets' , $to_insert , true))
		{
			flash_message('Alert was saved successfully');
			cleardir('tmp/cache');
		}
		else
		{
			flash_message('error' , "Alert could not be created.".$this->db->error_message());
			flash_message('info' , "DB query was : ".$this->db->error_query());
		}
		
		goback();
	}
	
	/**
		@brief
		Add item to Dashboard
		
		@details
		Actions > 'Add to dashboard' submission is processed by this function
	*/
	function dashboard()
	{
		$name = P('name');
		
		if(strlen($name) < 1)
		{
			$this->message->set_message('error' , 'Please provide a name for the dashlet');
			goback();
		}
		
		//Mode comes from cumulation elements
		$mode = P('mode');
		$dashboard_id = P('dashboard_id');
		
		$this->load->library('uri');
		
		$info = $this->uri->parse_url($_SERVER['HTTP_REFERER']);
		$class = $info['class'];
		$method = $info['method'];
		$params = $info['params'];
		
		parse_str($params , $pms);
		
		//Add the view field and function if any - Come from report table overview
		$pms['view_field'] = P('view_field');
		$pms['function'] = P('function');
		
		if($pms['submit'] == 'Search')
		{
			$method = 'search';
		}
		
		$params = http_build_query($pms);
		
		//Insert values in database
		$to_insert = array(	
			'dashboard_id' => $dashboard_id , 
			'name' => $name , 
			'mode' => $mode , 
			'class' => $class , 
			'method' => $method , 
			'params' => $params ,
			'is_enabled' => 1
		);
		
		if($this->db->insert('vt_dashlets' , $to_insert))
		{
			flash_message('Dashlet added to dashboard');
		}
		goback();
	}
	
	/**
		@brief
		Get the dashlet name of current page ?
		
		@details
		For example if current page was reached by clicking a dashlet item, then we need to regenrate that name and show on top
	*/
	function get_dashlet_name()
	{
		$this->load->library('uri');
		
		$class = $this->uri->get_class();
		$method = $this->uri->get_method();
		$query_string = $this->uri->get_query_string();
		
		//echo $class." " .$method. " ".$query_string;
		
		
		$dashlet_name = $this->db->get_first("SELECT name FROM vt_dashlets WHERE class = '$class' AND method='$method' AND params = '$query_string'");
		
		return $dashlet_name;
	}
	
	/**	
		@brief
		Generate view fields from the structure of input fields
	*/
	function make_heading_from_input($with_id = 1)
	{
		$input_fields = $this->get_input_fields();
		
		$view_fields = array();
		
		if($with_id == 1)
		{
			$view_fields[] = 'id';
		}
		foreach($input_fields as $input_field)
		{
			$view_fields[] = $input_field['field'];
		}
		
		//Now create view fields with the list of inputs
		$this->set_view_fields($view_fields);
	}
	/**
		@brief
		Just stores in a temporary variable
		
		@details
		it takes a form name to specify , for which form are these being setup ?
		Later init_input_fields will take a form name and initialise that form only #:-S
	*/
	function set_input_fields($input_fields , $form_name = 'default')
	{
		$_input_fields = array();
		
		$new_array = array();
		
		//First process the input fields :D
		foreach($input_fields as $page => $sections)
		{
			//Each section and its fields
			foreach( $sections as $section => $fields )
			{
				//Go throught each field
				foreach($fields as $name => $prop)
				{
					// If no properties specified then handle
					if(is_int($name))
					{
						$name = $prop;
						$prop = array();
					}
					
					// Set the labels too
					$label = $prop['label'];
					$label = strlen($label) ? $label : make_title($name);
					$prop['label'] = translate($label);

					$new_array[$page][$section][$name] = $prop;

					/*
						If there is any input field of type file then make the form multipart
					*/
					if($prop['type'] == 'file')
					{
						$this->enctype = 'multipart/form-data';
					}
					
					/*
						For multientry forms , forms should be reloaded after edit , in ajax mode , to change remove buttons to checkbox of delete
					*/
					if($prop['type'] == 'multientry')
					{
						$this->set_config('reload_edit_form' , 1);
					}
					
					
					//Create input control object if it does not already exists
					if( isset($_input_fields[$name]) )
					{
						die("Duplicate input field : $name , Please fix");
					}
					
					/// Linear list of input fields
					/// properties value must be same referenced - this is important
					
					$_input_fields[$name] =& $new_array[$page][$section][$name];
				}
			}
		}
		

		#This is a repeat loop from _set_input_fields because that function isnt called on view pages but this is.
		#This functon checks for some input name/types to create options on view pages like mass_mail, etc.
		foreach($_input_fields as $name => $prop)
		{
			//Check if its  email. If so then create a Mass Mail button in bulk actions.
			if($name == "email")
			{
				$this->bulk_action['mass_mail'] = "Send Email";
			}
		}
		
		
		//Arrayed
		$this->input_fields[$form_name] = $new_array;
		
		//Linear list
		$this->_input_fields[$form_name] = $_input_fields;
	}
	
	/**
		@brief
		Initialise the input controls
		
		@details
		Takes form name as input and initialises that form only
	*/
	function init_input_fields($form_name = 'default')
	{
		//Prevent multiple initialisation of input control objects
		if($this->ic_init[$form_name] != true)
		{
			$this->_init_input_fields($form_name);
			
			$this->ic_init[$form_name] = true;
		}
	}
	/**
		Generate the array of input fields
	*/
	function _init_input_fields($form_name = 'default')
	{
		$this->bm->start('set_input_fields');
		
		$input_controls = array();
		$_input_controls = array();
		$_input_fields = array();
		
		// $this->input_fields stores the input fields array defined in the Controller
		$input_fields =& $this->input_fields[$form_name];
		
		// Generate the Tab Names
		/*foreach($input_fields as $page => $section)
		{
			if(is_int($page))
			{
				$new_page_title = $this->module . " Information";
				$input_fields[$new_page_title] = $section;
				unset($input_fields[$page]);
			}
		}*/

		// Generate the Input Section Names
		/*foreach($input_fields as $page => $section)
		{
			foreach($section as $section => $fields)
			{
				if(is_int($section))
				{
					$new_section_title = $this->module." Information";
					$input_fields[$page][$new_section_title] = $fields;
					unset( $input_fields[$page][$section] );
				}
			}
		}*/
		
		foreach($input_fields as $page => $sections)
		{
			$input_controls[$page] = array();
			
			//Each section and its fields
			while( list($section , $fields) =  each($sections) )
			{
				//Input controls array
				$input_controls[$page][$section] = array();
				
				//Go throught each
				foreach($fields as $name => $prop)
				{
					// If no properties specified then handle
					if(is_int($name))
					{
						$fields[$prop] = array();
						unset($fields[$name]);
						$name = $prop;
						$prop = array();
					}
					
					// Set the labels too
					$label = $prop['label'];
					$label = strlen($label) ? $label : make_title($name);
					$fields[$name]['label'] = $prop['label'] = translate($label);
					
					// Linear list of input fields
					//$_input_fields[$name] = $prop;
					
					/*
						If there is any input field of type file then make the form multipart
					*/
					if($prop['type'] == 'file')
					{
						$this->enctype = 'multipart/form-data';
					}
					
					/*
						For multientry forms , forms should be reloaded after edit , in ajax mode , to change remove buttons to checkbox of delete
					*/
					if($prop['type'] == 'multientry')
					{
						$this->set_config('reload_edit_form' , 1);
					}
					
					//Check disable functions
					if(in_array($this->called_method , $prop['disable_function']))
					{
						$prop['disabled'] = true;
					}
					
					//Create input control object if it does not already exists
					if( !isset($_input_controls[$name]) )
					{
						// Page wise nested
						$input_controls[$page][$section][$name] = input_control::create($name, $prop, $this);
						
						// Linear list
						$_input_controls[$name] = $input_controls[$page][$section][$name];
					}
					else
					{
						die("Duplicate control name : '$name' , Please fix");
					}
				}

			}

		}
		
		//Save the input fields meta data
		//$this->input_fields = $input_fields;
		
		//Linear list of just fields array
		//$this->_input_fields = $_input_fields;
		
		//Save the input controls
		$this->input_controls = $input_controls;
		
		//Linear list
		$this->_input_controls = $_input_controls;
		
		//Name of the form , this will be put in generated html forms and used later
		$this->form_name = $form_name;
		
		$this->bm->stop('set_input_fields');
	}
	
	/**
		@brief
		Disable all input fields - before INPUT CONTROLs
	*/
	function disable_all_ifs($form_name = 'default')
	{
		$input_fields =& $this->_input_fields[$form_name];
		
		foreach($input_fields as $name => $prop)
		{
			$input_fields[$name]['disabled'] = true;
		}
	}
	
	/**
		@brief
		Enable input fields - before INPUT Controls
	*/
	function enable_ifs($fields, $form_name = 'default')
	{
		$input_fields =& $this->_input_fields[$form_name];
		
		foreach($input_fields as $name => $prop)
		{
			if(in_array($name, $fields))
			{
				unset($input_fields[$name]['disabled']);
			}
		}
	}
	
	/**
		Get the array of input fields
	*/
	function get_input_fields($form_name = 'default')
	{
		return $this->input_fields;
	}
	
	/**
		Get the input fields which are inside table , as a linear list :)
		This is used in importing section
	*/
	function get_intable_fields($form_name = 'default')
	{
		$list = array();
		$fields = $this->_input_fields[$form_name];
		
		foreach($fields as $name => $prop)
		{
			if($prop['intable'] != 'no')
			{
				$list[$name] = $prop;
			}
		}


		return $list;
	}
	
	/**
		@brief
		Method to get the input data of a particular field
		Input data is used by insert and update functions
	*/
	function get_input($field)
	{
		if(is_object($this->_input_controls[$field]))
		{
			return $this->_input_controls[$field]->get_db_value();
		}
		else
		{
			/*
				flash an error and log the message
			*/
			flash_message('error' , "Trying to get value of non existant field : $field");
			log_message('error' , "Trying to get value of non existant field : $field");
			return false;
		}
	}
	
	/**
		@brief
		Method to set an input data
		
		@details
		Input data is prefilled and used by insert and update methods
	*/
	function set_input($field , $value)
	{
		if(is_array($field))
		{
			foreach($field as $f => $v)
			{
				if(isset($this->_input_controls[$f]))
				{
					$this->_input_controls[$f]->set_db_value($v);
				}
				
				else
				{
					/*
						flash an error and log the message
					*/
					flash_message('error' , "Trying set_input on non-existant field : $f");
					log_message('error' , "Trying set_input on non-existant field : $f");
				}
			}
		}
		else
		{
			if(isset($this->_input_controls[$field]))
			{
				$this->_input_controls[$field]->set_db_value($value);
				return true;
			}
			else
			{
				/*
					flash an error and log the message
				*/
				flash_message('error' , "Trying set_input on non-existant field : $field");
				log_message('error' , "Trying set_input on non-existant field : $field");
			}
		}
		return false;
	}
	
	/**
		@brief
		Disable specified input fields
		
		@details
		1. Disable an input field
		2. Sets the disabled directive to yes
	*/
	function disable_input_field($fields)
	{
		if(! is_array($fields))
		{
			$fields = array($fields);
		}
		
		foreach($fields as $field)
		{
			$this->_input_controls[$field]->set_disabled(true);
		}
	}
	
	function freeze_input_control($fields)
	{
		if(! is_array($fields))
		{
			$fields = array($fields);
		}
		
		foreach($fields as $field)
		{
			$this->_input_controls[$field]->freeze();
		}
	}
	
	/**
		@brief
		Remove an input field from the array of input fields
	*/
	function remove_input_field($fields)
	{
		$fields = to_array($fields);
		/*
		if(!is_array($fields))
		{
			$fields = array($fields);
		}
		*/
		//print_r($fields);
		//die();
		foreach($this->input_controls as $page => $sections)
		{
			foreach($sections as $section => $field_set)
			{
				//print_r($field_set);
				foreach($field_set as $field => $prop)
				{
					//echo $field;
					if(in_array($field , $fields , true))
					{
						//die($field);
						//unset($this->input_fields[$page][$section][$field]);
						unset($this->input_controls[$page][$section][$field]);
						unset($this->_input_controls[$field]);
					}
				}
			}
		}
	}
	
	/**
		@brief
		Function to remove an input section from the input controls
	*/
	function remove_input_section($title)
	{
		foreach($this->input_controls as $page => $sections)
		{
			foreach($sections as $section => $field_set)
			{
				//echo "<pre>";
				//print_r($this->input_fields);
				//var_dump(0=="unit"); == true , ROFL
				if($section === $title)
				{
					//echo $title;
					
					foreach($field_set as $field => $prop)
					{
						//unset($this->input_fields[$page][$section][$field]);
						unset($this->input_controls[$page][$section][$field]);
						unset($this->_input_controls[$field]);
					}
					//unset($this->input_fields[$page][$section]);
					unset($this->input_controls[$page][$section]);
					
					//we are done
					//break;
					return true;
				}
			}
		}
		
		return false;
	}
	
	/**
		Disable all input fields except the given input fields
	*/
	function disable_input_field_ex($fields)
	{
		if(! is_array($fields))
		{
			$fields = array($fields);
		}
		
		$input_fields = $this->get_input_fields();
		$to_disable = array();
		
		foreach($input_fields as $input_field)
		{	
			if(in_array($input_field['field'] , $fields))
			{
				
			}
			else
			{
				$to_disable[] = $input_field['field'];
			}
		}
		
		$this->disable_input_field($to_disable);
	}
	
	/**
		Disable all input fields except the given input fields
	*/
	function freeze_input_field_ex($fields)
	{
		$fields = is_array($fields) ? $fields : array($fields);
		
		$input_fields = $this->_input_fields;
		$to_disable = array_diff(array_keys($input_fields) , $fields);
		
		$this->freeze_input_field($to_disable);
	}
	
	/**
		Get the array of input fields
	*/
	function get_input_controls()
	{
		return $this->_input_controls;
	}
	
	/**
		Get a particular input field
	*/
	function get_input_control($name)
	{
		return $this->_input_control[$name];
	}
	
	/**
		Get a property of an input field
	*/
	function get_input_field_property($field , $property)
	{
		return $this->_input_fields[$field][$property];
	}
	/**
		Set a property of an input field
	*/
	function get_input_control_property($field , $property)
	{
		return $this->_input_controls[$field]->get_property($property);
	}
	/**
		Set a property of an input field
	*/
	function set_input_control_property($field , $property , $value)
	{
		if(is_array($field))
		{
			foreach($field as $f)
			{
				$this->_input_controls[$f]->set_property($property , $value);
			}
		}
		else
		{
			$this->_input_controls[$field]->set_property($property , $value);
		}
	}
	
	/**
		Get a search input value of a field
	*/
	function get_search_input($field)
	{
		return $this->search_input[$field];
	}
	
	/**
		Set a search input value of a field
	*/
	function set_search_input($field , $value)
	{
		$this->search_input[$field] = $value;
	}
	
	/**
		Get the array of view fields
	*/
	function get_view_fields()
	{
		return $this->view_fields;
	}
	
	/**
		@brief
		Set the array of view fields
	*/
	function set_view_fields($view_fields)
	{
		$table_view_fields = $this->get_table_view_fields();
		$view_fields = $table_view_fields ? $table_view_fields : $view_fields;
		
		//Parse all fields individually and process them as necessary
		$vv = array();
		foreach($view_fields as $name => $prop)
		{
			if(is_int($name))
			{
				$vv[$prop] = array();
				$name = $prop;
				$prop = array();
			}
			
			//If string is given , then its the label directly
			if(is_string($prop))
			{
				$prop = array(
					'label' => $prop ,
				);
			}
			
			//If array given or formed in previous step , fill it with necessary fields
			if(is_array($prop))
			{
				//Set the label
				$label = $prop['label'];
				$prop['label'] = (!strlen($label)) ? make_title( $name ) : $label;
			
				$prop['label'] = translate($prop['label']);
			
				//Set the type
				$type = $prop['type'];
				$prop['type'] = (!strlen($type)) ? 'text' : $type;
			}
			
			$vv[$name] = $prop;
			
			//assign 2 decimal places to currency type view fields by default
			if($vv[$name]['type'] == 'currency')
			{
				$vv[$name]['decimal_places'] = $vv[$name]['decimal_places'] > 0 ? $vv[$name]['decimal_places'] : 2;
			}
		}
		
		/*
			For name field , put an attribute called link and make it link to detailed view page
		*/
		if( isset($vv['name']) and !isset($vv['name']['link']) )
		{
			$vv['name']['link'] = "{$this->class_name}/detailed_view/{{$this->primary_key}}?cmode=" . $this->get_cmode();	
			
		}
		
		if( isset($vv['name']) )
		{
			$this->set_config('name_field' , 'name');
		}
		
		//Set the array to the view fields of this form module
		$this->view_fields = $vv;
		
		$this->all_view_fields = $vv;
		$this->_search_fields = $vv;
	}
	
	/**
		@brief
		Set the array of search fields
		similar to view fields
	*/
	function set_search_fields($fields)
	{
		//Parse all fields individually and process them as necessary
		$vv = array();
		foreach($fields as $name => $prop)
		{
			if(is_int($name))
			{
				$vv[$prop] = array();
				$name = $prop;
				$prop = array();
			}
			
			//If string is given , then its the label directly
			if(is_string($prop))
			{
				$prop = array(
					'label' => $prop ,
				);
			}
			
			//If array given or formed in previous step , fill it with necessary fields
			if(is_array($prop))
			{
				$prop = $this->process_prop($prop);
			}
			
			$vv[$name] = $prop;
		}
		
		$this->_search_fields = $vv;
	}
	
	/**
		@brief
		Add search fields to existing search fields
	*/
	function add_search_fields($fields)
	{
		//Parse all fields individually and process them as necessary
		$vv = array();
		foreach($fields as $name => $prop)
		{
			if(is_int($name))
			{
				//$vv[$prop] = array();
				$name = $prop;
				$prop = array();
			}
			/*
			//If string is given , then its the label directly
			if(is_string($prop))
			{
				$prop = array(
					'label' => $prop ,
				);
			}
			*/
			//If array given or formed in previous step , fill it with necessary fields
			if(is_array($prop))
			{
				$prop = $this->process_prop($prop, $name);
			}
			
			$this->_search_fields[$name] = $prop;
		}
	}
	
	function process_prop($prop, $name)
	{
		//Set the label
		$label = $prop['label'];
		$prop['label'] = (!strlen($label)) ? make_title( $name ) : $label;
	
		$prop['label'] = translate($prop['label']);
	
		//Set the type
		$type = $prop['type'];
		$prop['type'] = (!strlen($type)) ? 'text' : $type;
		
		return $prop;
	}
	
	/**
		View mode list , fields
	*/
	function set_list_view_fields($view_fields)
	{
		
		//Parse all fields individually and process them as necessary
		$vv = array();
		foreach($view_fields as $name => $prop)
		{
			if(is_int($name))
			{
				$vv[$prop] = array();
				$name = $prop;
				$prop = array();
			}
			
			//Set the label
			$label = $prop['label'];
			$prop['label'] = (!strlen($label)) ? make_title( $name ) : $label;
			
			$prop['label'] = translate($prop['label']);
			
			//Set the type
			$type = $prop['type'];
			$prop['type'] = (!strlen($type)) ? 'text' : $type;
			
			$vv[$name] = $prop;
		}
		/*
			For name field , put an attribute called link and make it link to detailed view page
		*/
		if( isset($vv['name']) and !isset($vv['name']['link']) )
		{
			$vv['name']['link'] = "{$this->class_name}/detailed_view/{{$this->primary_key}}";	
		}
		
		//Set the array to the view fields of this form module
		$this->list_view_fields = $vv;
	}
	
	/**
		Set the array of view fields
	*/
	function set_available_fields($available_fields)
	{
		//Parse all fields individually and process them as necessary
		$vv = array();
		foreach($available_fields as $name => $prop)
		{
			if(is_int($name))
			{
				$vv[$prop] = array();
				$name = $prop;
				$prop = array();
			}
			
			//Set the label
			$label = $prop['label'];
			$prop['label'] = (!strlen($label)) ? make_title( $name ) : $label;
			
			$prop['label'] = translate($prop['label']);
			
			//Set the type
			$type = $prop['type'];
			$prop['type'] = (!strlen($type)) ? 'text' : $type;
			
			$vv[$name] = $prop;
		}
		
		//Set the array to the view fields of this form module
		$this->available_fields = $vv;
		
		//all_view_fields = view_fields + view_fields_a + available_fields
		if(is_array($this->all_view_fields))
		{
			$this->all_view_fields = array_merge($this->all_view_fields , $vv);
		}
		else
		{
			$this->all_view_fields = $vv;
		}
	}
	
	/**
		@brief
		Set Smart Search fields
		
		@details
		Create controls as well and stores them in an array
		
		Pages that have smart search will display a search box on top of view table/report
	*/
	function set_smart_search_fields($fields)
	{
		$vv = array();
		$ssc = array();
		foreach($fields as $name => $prop)
		{
			if(is_int($name))
			{
				$vv[$prop] = array();
				$name = $prop;
				$prop = array();
			}
			
			//Set the label
			$label = $prop['label'];
			$prop['label'] = (!strlen($label)) ? make_title( $name ) : $label;
			
			$prop['label'] = translate($prop['label']);
			
			//Set the type
			$type = $prop['type'];
			$prop['type'] = (!strlen($type)) ? 'text' : $type;
			
			$vv[$name] = $prop;
			
			if($prop['type'] == 'dropdown')
			{
				$prop['buttons'] = array();
			}
			/*
			if($prop['type'] == 'date')
			{
				$prop['type'] = 'text';
				$prop['css_class'] = 'date_range';
			}
			*/
			
			if(in_array($prop['type'] , array('numeric')))
			{
				$v = G($name);
				
				$a = input_control::create($name.'[from]' , $prop , $this);
				$a->set_db_value( $v['from'] );
				
				$b = input_control::create($name.'[to]' , $prop , $this);
				$b->set_db_value( $v['to'] );
				
				$ssc[$name] = array($a , $b);
			}
			else
			{
				
				$ssc[$name] = input_control::create($name, $prop, $this);
				$ssc[$name]->set_db_value(G($name));
			}
		}
		
		$this->_smart_search_fields = $vv;
		$this->_smart_search_controls = $ssc;
	}
	
	/**
		@brief
		Get the view fields of a particular view_id ?
	*/
	function get_table_view_fields()
	{
		$view_id = $this->db->mres($_GET['view_id']);
		#Only if view_id is provided.
		if($view_id)
		{
			$available_fields = $this->available_fields;

			$query = $this->db->query("SELECT * FROM vt_views WHERE id='$view_id'");
			if(mysqli_num_rows($query) == 1)
			{
				$result = mysqli_fetch_assoc($query);
				$this->view_name = $result['name'];
			
				$fields = unserialize($result['fields']);

				foreach($fields as $value)
				{
					$array[$value] = $available_fields[$value];
				}
				return $array;
			}
		}
		else
		{
			return false;
		}
	}
	
	function get_table_view_fields_a()
	{
		return "";
	}
	
	function remove_view_fields($fields)
	{
		foreach($this->view_fields as $name => $prop)
		{
			if(in_array($name , $fields))
			{
				unset($this->view_fields[$name]);
			}
		}
	}
	
	/**
		@brief
		Get a particular property of a particular view field
	*/
	function get_view_field_property($field , $property)
	{
		$v = $this->get_all_view_fields();
		return $v[$field][$property];
	}
	
	/**
		@brief
		Get all view fields that match a certain type
	*/
	function get_view_field_by_type($type)
	{
		$v = $this->get_all_view_fields();
		
		$s = array();
		foreach($v as $f => $prop)
		{
			if($prop['type'] == 'email')
			{
				$s[] = $f;
			}
		}
		
		return $s;
	}
	
	
	/**
		@brief
		Set a particular property to a certain value of a view field
	*/
	function set_view_field_property($field , $property , $value)
	{
		$view_fields = $this->get_view_fields();
		if(isset($view_fields[$field]))
		{
			$view_fields[$field][$property] = $value;
			return true;
		}
		
		return false;
	}
	
	/**
		Get an array of the labels of the view fields
	*/
	function get_view_field_labels()
	{
		$labels = array();
		$view_fields = $this->get_all_view_fields();
		foreach($view_fields as $name => $prop)
		{
			$labels[] = $prop['label'];
		}
		return $labels;
	}
	
	function get_all_view_fields()
	{
		return $this->all_view_fields;
	}
	
	/**
		Get the array of view fields
	*/
	function get_view_fields_a()
	{
		return $this->view_fields_a;
	}
	
	function set_view_fields_a($v)
	{
		//Parse all fields individually and process them as necessary
		$vv = array();
		foreach($v as $name => $prop)
		{
			if(is_int($name))
			{
				$vv[$prop] = array();
				$name = $prop;
				$prop = array();
			}
			
			//Set the label
			$label = $prop['label'];
			$prop['label'] = (!strlen($label)) ? make_title( $name ) : $label;
			
			$prop['label'] = translate($prop['label']);
			
			//Set the type
			$type = $prop['type'];
			$prop['type'] = (!strlen($type)) ? 'text' : $type;
			
			$vv[$name] = $prop;
		}
		//Set the array to the view fields of this form module
		$this->view_fields_a = $vv;
		
		$this->_search_fields = array_merge($this->_search_fields, $vv);
		
		$this->all_view_fields = array_merge($this->all_view_fields , $vv);
	}
	
	/**
		@brief
		Get the list of search fields as an array
		
		@details
		Important theorem, please memorise
		Search fields = View Fields + Intable Input fields + Additional Search fields
	*/
	function get_search_fields()
	{
		return $this->_search_fields;
		/*
		$search_fields = array();
		
		//First add all view fields
		$view_fields = $this->get_all_view_fields();
		foreach($view_fields as $name => $prop)
		{
			$search_fields[$name] = $prop['label'];
		}
		
		$this->init_input_fields();
		
		//Now add the intable input fields
		$input_fields = $this->get_intable_fields();
		foreach($input_fields as $name => $prop)
		{
			$search_fields[$name] = $prop['label'];
		}
		
		return $search_fields;*/
	}
	
	/**
		@brief
		Additional Search Fields
	*/
	/*
	function add_search_fields($fields)
	{
		$fields = to_array($fields);
		
		$asf = array();
		
		foreach($fields as $name => $label)
		{
			if(is_int($name))
			{
				$asf[$label] = make_title($label);
			}
			else
			{
				$asf[$field] = $label;
			}
		}
		
		$this->additional_search_fields = $asf;
	}
	*/
	/**
		@brief
		Disable search on the given fields
	*/
	function disable_search_field($fields)
	{
		if(! is_array($fields))
		{
			$fields = array($fields);
		}
		
		foreach($fields as $field) 
		{
			$this->set_view_field_property($field , 'insearch' , 'no');
		}
		
	}
	
	/**
		Disable search on all fields except the given fields
	*/
	function disable_search_field_ex($fields)
	{
		if(! is_array($fields))
		{
			$fields = array($fields);
		}
		
		$view_fields = $this->get_view_fields();
		$to_disable = array();
		
		foreach($view_fields as $view_field)
		{	
			if(in_array($view_field['field'] , $fields)) 
			{
				//Nothing 
			}
			else
			{
				$to_disable[] = $view_field['field'];
			}
		}
		
		$this->disable_search_field($to_disable);
	}
	
	/**
		@brief
		Get the unit table of a particular value of a class. This is used in pull views
	*/
	function get_pulley($pull_field , $pull_value)
	{
		//Initialise the input fields , since we need the classes
		$this->init_input_fields();
		
		if(isset($this->_input_controls[$pull_field]))
		{
			$pull_class = $this->_input_controls[$pull_field]->get_property('class');
		
			if(! strlen($pull_class))
			{
				die('No class for pulley');
			}
		
			$o = $this->load->controller($pull_class);
		
			$o->unit_table($pull_value);
		}
		else
		{
			die("$pull_field not found in input_controls array :)");
		}
	}
	
	/**
		@brief
		Method to set internal configuration parameters
		
		@details
		$value = false , why ? otherwise php will throw warning , missing argument 2 for function set_config :D , enterpriseness
	*/
	function set_config($paramter , $value = false)
	{
		if(is_array($paramter))
		{
			foreach($paramter as $key => $val)
			{
				$this->_config[$key] = $val;
			}
		}
		else
		{
			$this->_config[$paramter] = $value;
		}
	}
	
	/**
		@brief
		Get a particular config parameter
	*/
	function get_config($paramter)
	{
		return $this->_config[$paramter];
	}
	
	/**
		@brief
		Check if a boolean type configuration parameter is enabled or not
	*/
	function config_enabled($name)
	{
		$k = 'enable_' . $name;
		
		if($this->get_config($k) !== false)
		{
			return true;
		}
		
		return false;
	}
	
	/**
		@brief
		Disable a boolean type configuration parameter
	*/
	function config_disable($name)
	{
		$name = 'enable_' . $name;
		$this->set_config($name, false);
	}
	
	/**
		@brief
		Enable bulk edit
	*/
	function enable_bulk_edit()
	{
		$this->bulk_action['bulk_edit'] = 'Bulk Edit';
		
		$this->set_config('bulk_edit' , true);
	}
	
	/**
		@brief
		Get the cmode/profile name of current request
	*/
	function get_cmode()
	{
		return G('cmode' , 'default');
		//return $this->cmode;
	}
	
	function set_cmode()
	{
		
	}
	
	/**
		@brief
		Make the report readonly ??
	*/
	function make_readonly()
	{
		$this->set_config('disable_add' , 1);
		$this->set_config('disable_edit' , 1);
		$this->set_config('disable_delete' , 1);
	}
}

//End utilities.php
