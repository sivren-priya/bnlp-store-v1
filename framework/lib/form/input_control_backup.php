<?php
/**
	Viraat Form Framework
	Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
*/

require_once 'Validation.php';
require_once 'DML.php';

class input_control
{
	private $name;	//Field name of the control
	private $properties;	//Properties
	private $value;		//Value in user input format
	private $validation_error;	//Validation error of input control
	private $table;
	
	/*
		Initialise an input control with given properties
		Name
		Properties
		
		Sets the label and type to proper defaults if not provided.
	*/
	function input_control($name , $properties , $parent)
	{
		//Name and properties
		$this->name = $name;
		$this->properties = $properties;
		$this->module = $parent->module;
		$this->parent = $parent;
		
		//Check and set label
		$label = $properties['label'];
		$this->properties['label'] = strlen($label) ? $label : ucwords( implode(' ' , explode('_' , $name)) );
		
		/*
			Multilingual code block
		*/
		if( $_SESSION['lang'] == 'malay' )
		{
			$trans = $this->parent->lang->line( strtolower($this->properties['label']));
			if($trans)
			{
				$this->properties['label'] = $trans;
			}
		}
		
		
		//Check and set type
		$type = $properties['type'];
		$this->properties['type'] = strlen($type) ? $type : 'text';
		
		//Check disabled directive
		$this->disabled = ($input_field['disabled'] == 'yes') ? 'disabled="disabled"' : '';
		$this->is_disabled = ($input_field['disabled'] == 'yes') ? 1 : 0;
	}
	
	//Method to draw the control on the screen
	function draw()
	{
		$type = $this->properties['type'];
		
		$f = 'w_'.$type;
		
		return $this->$f();
	}
	
	function get_name()
	{
		return $this->name;
	}
	/**
		Get the value of a control
	*/
	function get_value()
	{
		$this->read();
		return $this->value;
	}
	
	/**
		Get value to be stored in database
	*/
	function get_db_value()
	{
		$this->read();
		$type = $this->properties['type'];
		
		if($type == 'date')
		{
			$value = dbdate($this->value);
			return $value;
		}
		
		if($type == 'time')
		{
			list($value , $pm) = explode(' ' , $value);
			if(strlen($value))
			{
				$value = (count( explode(':' , $value) ) < 3) ? $value.':00' : $value;
				$value = vsprintf("%02d:%02d:%02d", explode(':' , $value));
				$value = date("H:i:s", strtotime($value.' '.$pm));
			}
			return $value;
		}
		
		else
			return $this->value;
	}
	/**
		Take database format value as input and store it as value
	*/
	function set_db_value($rval)
	{
		$name = $this->name;
		$type = $this->properties['type'];
		
		if($type == 'date')
			$this->value = feeddate($rval);
		
		else if($type == 'time')
			$this->value = date("h:i:s A", strtotime($rval));
		
		else
			$this->value = $rval;
	}

	/**
		Return the validation error
	*/
	function get_validation_error()
	{
		return $this->validation_error;
	}
	/**
		Set validation error
	*/
	function set_validation_error($s)
	{
		$this->validation_error = $s;
		return true;
	}
	/**
		Get a particular property of a control
	*/	
	function get_property($name)
	{
		return $this->properties[$name];
	}
	
	function set_property($name , $value)
	{
		$this->properties[$name] = $value;
	}
	
	/**
		Method to read the value of this control from :
		1. Default $_POST
		2. $_GET
	*/
	function read($source = 'POST')
	{
		$type = $this->properties['type'];
		$f = 'r_'.$type;
		
		//Call the reader method if it exists
		if( method_exists($this , $f) )
		{
			$this->$f();
		}
		else
		{
			$this->r_generic();
		}
	}
	
	/**
		This function sets the value of this control.
		e.g. a datetime = 2009-08-05 11:15
	*/
	function set_value($value)
	{
		
	}
	
	/**
		Disable or enable a control
	*/
	function set_disabled($state = true)
	{
		if($state)
		{
			$this->properties['disabled'] = 'yes';
			
			//Check disabled directive
			$this->disabled = 'disabled="disabled"';
			$this->is_disabled = 1 ;
		}
		else
		{
			$this->properties['disabled'] = 'no';
			
			//Check disabled directive
			$this->disabled = '';
			$this->is_disabled = 0 ;
		}
	}
	/*
		A frozen control is displayed as text
	*/
	function set_frozen($state = true)
	{
		if($state)
		{
			$this->properties['frozen'] = true;
		}
		else
		{
			$this->properties['frozen'] = false;
		}
	}
	
	function get_frozen()
	{
		return $this->properties['frozen'];
	}
	
	function is_valid()
	{
		$type = $this->properties['type'];
		$f = 'v_'.$type;
		
		//Call the reader method if it exists
		if( method_exists($this , $f) )
		{
			return $this->$f();
		}
		else
		{
			return $this->v_generic();
		}
	}
	
	/*
		Validate a control for its content
	*/
	function v_file()
	{
		//Check the mime type of file
		$types = explode( '|' , $this->properties['file_type']);
		
		$f = new FileUpload ( $this->name , $types , $this->properties['max_size'] );
		
		//If a file has been uploaded then start with validation and saving
		if( $f->is_upload() )
		{
		
			if( !$f->is_fine() )
			{
				$this->set_validation_error($f->get_error());
				return false;
			}
			
			else if ( !is_writable(dirname($this->get_file_save_path())) )
			{
				$this->set_validation_error("File path is not writable : ".$this->get_file_save_path());
				return false;
			}
			
			else if ( !$f->save_file( $this->get_file_save_path() ) )
			{
				$this->set_validation_error("File could not be saved : ".$f->get_error());
				return false;
			}
			else
			{
				if(isset($this->properties['callback']))
				{
					$callback = $this->properties['callback'];
					$this->parent->$callback( $this->get_file_save_path() );
				}
				return true;
			}
		}
		return true;
	}
	
	function v_generic()
	{
		//Else continue with normal text based validation
		$v = new validation();
			
		//Get the value
		$value = $this->value;
		$label = $this->properties['label'];
		
		//Now check the value against the rules
		$rules = $this->properties['rules'];
		$rules = explode('|' , $rules);
			
		//Work for each rule
		foreach($rules as $rule)
		{
			if(strlen($rule))
			{	
				//CHECK FOR PARAMETERS WITH THE RULE
				if (preg_match("/(.*?)\[(.*?)\]/", $rule, $match))
				{
					$rule	= $match[1];
					$param	= $match[2];
				}
				
				//Optional validation if o- : means validate only if strlen > 0
				if(substr($rule , 0 , 2) == 'o-')
				{
					$rule = str_replace('o-' , '' , $rule);
					
					if(!$v->$rule($value , $param) and strlen($value) > 0)
					{
						$error = $label.' - '.$v->get_last_error();
						$this->set_validation_error($error);
						
						return false;
					}
				}
				else if(!$v->$rule($value , $param))
				{
					$error = $label.' - '.$v->get_last_error();
					$this->set_validation_error($error);
					
					return false;
				}	
			}
		}
		
		if($this->properties['unique'])
		{
			$table = $this->parent->table;
			$name = $this->name;
			$value = $this->value;
			
			if(! strlen($value))
			{
				$error = "$label must have a unique value and cannot be blank.";
				$this->set_validation_error($error);
					
				return false;
			}
			
			
			$result = $this->parent->db->query("SELECT * FROM $table WHERE $name = '$value'");
			if(mysqli_num_rows($result))
			{
				$error = "$label $value already exists in database. Please enter a unique value";
				$this->set_validation_error($error);
					
				return false;
			}
			
		}
		
		return true;
	}
	
	function r_generic()
	{
		$name = $this->name;
		$default = $this->properties['default'];
		$value = P($name , $default);
		$this->value = $value;
	}
	
	function w_boolean()
	{
		$name = $this->name;
		
		$value = isset($this->value) ? $this->value : $this->properties['default'];
		
		if($this->properties['frozen'])
		{
			$output = ($value === 1) ? 'Yes' : 'No';
		}
		else
		{
			//CHECK YES OR NO
			if($value === 1)
			{
				$yes_checked = 'checked="checked"';
			}
			else
			{
				$no_checked = 'checked="checked"';
			}
			
			$output =  "<input type=\"radio\" name=\"$name\" value=\"1\" $yes_checked {$this->disabled} /> Yes <input type=\"radio\" name=\"$name\" value=\"0\" $no_checked {$this->disabled} /> No";
		}
		
		return $output;
	}
	
	function w_dropdown()
	{
		//Drop down data
		$dd = $this->properties['dropdowndata'];
		$module = $this->properties['module'];
		$value = strlen($this->value) >0 ? $this->value : $this->properties['default'];
		
		list( $name , $table , $value_field , $text_field ) = $dd;
		
		//Frozen
		if( $this->get_property('frozen') )
		{
			$value = $this->value;
			
			//Query database
			if(is_array($text_field))
			{
				$fields = implode( ',' , $text_field);
				$result = $this->parent->db->query("SELECT $value_field, $fields FROM $table WHERE $value_field = '$value'");
			}
			else
				$result = $this->parent->db->query("SELECT $value_field, $text_field FROM $table WHERE $value_field = '$value'");
			
			//Start generating the select tag
			if (mysqli_num_rows($result)) 
			{
				$r = mysqli_fetch_assoc($result);
				if( is_array($text_field) )
				{
					$texts = array();
					foreach($text_field as $field)
					{
						$texts[] = $r[$field];
					}
					$text = implode(' -- ' , $texts);
				}
				else
					$text = $r[$text_field];
			}
			return $text;
		}
		
		//Not Frozen
		$orderby = ($this->properties['sorted'] == TRUE) ? "ORDER BY $text_field" : '';
		#Query database
		if(is_array($text_field))
		{
			$fields = implode(',' , $text_field);
			$orderby = ($sorted == true) ? "ORDER BY {$text_field[0]}" : '';
			$result = $this->parent->db->query("SELECT $value_field, $fields FROM $table $orderby");
		}
		else
			$result = $this->parent->db->query("SELECT $value_field, $text_field FROM $table $orderby");
		
		$output .= "<table class=\"drop_down\"><tr><td>";
		$output .= "<select name=\"{$this->name}\" id=\"{$this->name}\" style=\"width:99%;\" {$this->disabled} >";
		
		//Start generating the select tag
		if (mysqli_num_rows($result)) 
		{
			//First value
			if($this->properties['hasfirst'])
			{
				$output .= "<option value=\"{$this->properties['first_value']}\">Select</option>";
			}
			//Now database values
			while ($r = mysqli_fetch_assoc($result)) 
			{
				
				if( is_array($text_field) )
				{
					$texts = array();
					foreach($text_field as $field)
					{
						$texts[] = $r[$field];
					}
					$text = implode(' -- ' , $texts);
				}
				else
					$text = $r[$text_field];
								
				if( $r[$value_field] == $value or in_array($r[$value_field] , $value))
					$output .= "<option value=\"{$r[$value_field]}\" selected=\"selected\">$text</option>";
				
				else
					$output .= "<option value=\"{$r[$value_field]}\">$text</option>";
			
			}
		}
		$output .= "</select>";
		
		
		
		$output .= "</td>\n";
		
		//If control is not disabled then draw the redraw and details button
		if(!$this->is_disabled)
		{
			//The redraw button
			$output .= "<td style=\"width:50px;\">";
			$output .= "<input type=\"button\" value=\"Refresh\" onclick=\"redraw('{$this->parent->class_name}' ,'$name')\" />";
			$output .= "</td>";
			
			//The details button
			$output .= "<td style=\"width:50px;\">";
			$output .= "<input type=\"button\" value=\"Details\" onclick=\"info_box('$module' ,'$dd[0]')\" />";
			$output .= "</td>";
		}
		
		$output .= "</tr></table>";
		
		//Return the final output
		return $output;
	}
	
	function w_text()
	{
		$value = htmlentities($this->value , ENT_QUOTES);
		$remark = $this->properties['remark'];
		
		//If frozen then just echo the value as plain text
		if( $this->properties['frozen'] )
		{
			$output = $value;
		}
		//Echo a proper control
		else
		{
			$output =  "<input type=\"text\" name=\"{$this->name}\" id=\"{$this->name}\" value=\"$value\" {$this->disabled} /> $remark";
		}
		
		return $output;
	}
	/**
		Numeric control , to take numers , with decimal or integer
	*/
	function w_numeric()
	{
		$value = htmlentities($this->value , ENT_QUOTES);
		
		$output = '';
		
		$output .= "<input type=\"text\" name=\"{$this->name}\" id=\"{$this->name}\" class=\"numeric\" value=\"$value\" autocomplete=\"off\"  />";
		$output .= "<input type=\"text\" id=\"{$this->name}_hint\" disabled=\"disabled\" style=\"text-align:right;\" alt=\"n0c2p2s\" class=\"numeric_flat\" />";
					
		return $output;
	}
	
	function w_multitext()
	{
		$value = htmlentities($this->value , ENT_QUOTES);
		
		if( $this->properties['frozen'] )
		{
			$value = nl2br($value);
			$output = $value;
		}
		else
			$output = "<textarea name=\"{$this->name}\" style=\"width:99%;\" rows=\"5\" {$this->disabled} >$value</textarea>\n";
		
		return $output;
	}
	
	//Generate a date control for display
	function w_date()
	{
		$value = htmlentities($this->value , ENT_QUOTES);
		
		if( $this->properties['frozen'] )
			$output = $value;
		else
			$output = "<input type=\"text\" name=\"{$this->name}\" value=\"$value\" id=\"{$this->name}\" class=\"datepicker\" autocomplete=\"off\" {$this->disabled} /> (dd-mm-yyyy or dd/mm/yyyy)";
		
		return $output;
	}
	
	function r_time()
	{
		$name = $this->name;
		$default = $this->properties['default'];
		$value = P($name , $default);
		
		$pm = (strlen(P($name.'_pm'))) ? ' '.P($name.'_pm') : '';
		$value = $value.$pm;
		
		$this->value = $value;
	}
	
	function w_time()
	{
		$value = $this->value;
		
		//Visual split of time field into number and AM/PM
		list($value , $pm) = explode(' ' , $value);
		$pm_checked = ($pm == 'PM' or $pm == 'pm') ? 'checked="checked"' : '';
		
		return "<input type=\"text\" name=\"$field\" value=\"$value\" id=\"$field\" $disabled /> (hh:mm:ss) <input type=\"checkbox\" name=\"{$field}_pm\" value=\"pm\" $pm_checked $disabled /> PM";
	}
	
	function w_datetime()
	{
		return true;
	}
	
	function w_checkbox()
	{
		$checked = '';
		
		if(!$this->get_frozen())
		{
			if($this->value === '1')
				$checked = 'checked="checked"';
			
			$output .=  "<input type=\"checkbox\" $checked name=\"{$this->name}\" value=\"1\" {$this->disabled} />\n";
		}
		else
		{
			if($this->value === '1')
				$output = 'Yes';
			else
				$output = '-';
		}
		return $output;
	}
	
	function r_multientry()
	{
		return true;
	}
	
	//Method to write multi entry controls
	function w_multientry()
	{
		$output = '';
		$field = $this->name;
		$p = $this->parent;
		
		//Get table of multientry field
		$table = $this->properties['multi_table'];
		$parent_field = $this->properties['parent_field'];
		$parent_field2 = $this->properties['parent_field2'];
		
		//The multi entry html to be echoed
		$multi_value = '';
		
		//get fields of multientry field
		$mi_fields = $this->properties['multi_fields'];
		
		//Names of all columns
		$m_field_names = array_keys($mi_fields);
		
		//Prepare dataset for entry table
		
		//If form after a submission then load pre-submitted data
		//$p->called_method == 'add' or 
		$count = 0;
		if($p->submitted == 'yes')
		{
			//Count any previously inputted data
			$count = count($_POST[$m_field_names[0]]);
			$data_set = $_POST;
		}
		
		//If fresh edit form then load data from database
		else if($p->called_method == 'edit' or $p->called_method == 'detailed_view')
		{
			$id = $this->parent->edit_key;
			$id = $p->db->get_first("SELECT $parent_field2 FROM {$this->parent->table} WHERE {$this->parent->primary_key} = {$this->parent->edit_key}");
			
			$result = $p->db->query("SELECT SQL_CALC_FOUND_ROWS * FROM $table WHERE $parent_field = '$id' ORDER BY id");
			$count = $p->db->get_first("SELECT FOUND_ROWS()");
			
			if($count)
			{
				$data_set = array();
				while($r = mysqli_fetch_array($result))
				{
					foreach($mi_fields as $name => $prop)
					{
						$data_set[$name][] = $r[$name];
					}
					//Also create a list of ids
					$data_set['id'][] = $r['id'];
				}
			}
		}
		
		if(!$this->disabled and !$this->get_frozen())
		{
			$output .= "<input type=\"button\" onclick=\"add_multi_to_table('$field')\" value=\"Add\" style=\"margin-bottom:5px;\" /> | <span id=\"_counter_$field\">$count Entries</span>";
			//$output .= "<input type=\"checkbox\" onclick=\"enable_multi(this , '$field')\" $disabled_check  /> Disable";
		}
				
		$output .= "<table id=\"$field\">";
		$output .= "<tr>";
		//Parse fields and draw
		foreach($mi_fields as $name => $prop)
		{
			$label = $prop['label'];
			$label = strlen($label) ? $label : ucwords( implode(' ' , explode( '_' , $name )) );
			$output .= "<td>$label</td>";
		}
		
		if(!$this->disabled and !$this->get_frozen())
			$output .= "<td>Remove</td>";
		
		//In edit form there will be a deletion checkbox
		if($p->called_method == 'edit')
			$output .= "<td>Delete</td>";
		
		$output .= "</tr>";
		
		//$this->_child_controls = array();
		for($i = 0 ; $i < $count ; $i++)
		{
			//Start new row
			$output .= "<tr>";
			
			//Parse fields and draw
			foreach($mi_fields as $name => $prop)
			{
				//Load from post if available
				$value = $data_set[ $name ][$i];
				$n = $name."[]";
				
				$output .= "<td>";
				
				//Create a control
				$control = new input_control($n , $prop , $this->parent);
				
				//Set the value for the control
				$control->set_db_value($value);
				
				//Set the disabled directive if true
				$control->set_frozen( $this->get_frozen() );
				
				//Draw the control onto the buffer
				$output .= $control->draw();
				$output .= "</td>";
				
				//$this->_child_controls[] = $control;
			}
			
			if(!$this->disabled and !$this->get_frozen())
			{
				if($p->called_method == 'edit')
				{
					//If fresh edit form and then mark all entries as from db
					if( $p->submitted != 'yes' or $data_set["_from_db_{$field}"][$i] == 1)
					{
						$output .= "<td><input type=\"button\" onclick=\"remove_multi_from_table(this , '$field')\" value=\"Remove\" disabled='disabled'  /></td>";
							
						$output .= "<td>"
								."<input type=\"checkbox\" name=\"_{$this->name}_deletion[{$data_set['id'][$i]}]\" $disable_input  />"
								."<input type=\"hidden\" value=\"1\" name=\"_from_db_{$field}[]\"  />"
								."</td>";
					}
					//Fields not from db should have Remove button ENABLED
					else
						$output .= "<td><input type=\"button\" onclick=\"remove_multi_from_table(this , '$field')\" value=\"Remove\"  /></td>";
				}
				
				//Its an add form
				else
					$output .= "<td><input type=\"button\" onclick=\"remove_multi_from_table(this , '$field')\" value=\"Remove\" /></td>";
			}
			
			$output .= "</tr>";
		}
		$output .= "</table>";
		
		//Create a fully disabled temp control
		$temp = "<div id='_controls_{$this->name}' style='display:none;'><table><tr>";
		//Parse fields and draw
		foreach($mi_fields as $name => $prop)
		{
			$n = $name."[]";
			
			$temp .= "<td>";
			
			//Create a control
			$control = new input_control($n , $prop , $this->parent);

			//Set the disabled directive if true
			$control->set_disabled();
			
			//Draw the control onto the buffer
			$temp .= $control->draw();
			$temp .= "</td>";
		}
		$temp .= "<td>"
				."<input type=\"button\" onclick=\"remove_multi_from_table(this , '$field')\" value=\"Remove\" disabled='disabled'  />"
				."<input type=\"hidden\" value=\"0\" name=\"_from_db_{$field}[]\"  />"
				."</td>";
		$temp .= '</tr></table>';
		
		$output .= $temp;
		
		return $output;
	}
	
	function v_multientry()
	{
		$output = '';
		$field = $this->name;
		$p = $this->parent;
		
		//Get table of multientry field
		$table = $this->properties['multi_table'];
		$parent_field = $this->properties['parent_field'];
		$parent_field2 = $this->properties['parent_field2'];
		   
		//get fields of multientry field
		$mi_fields = $this->properties['multi_fields'];
		
		$m_field_names = array_keys($mi_fields);
		
		$count = count($_POST[$m_field_names[0]]);
		
		$test_controls = array();
		
		//Recreate all submitted controls
		foreach($mi_fields as $name => $prop)
		{
			$test_controls[$name] = new input_control($name , $prop , $this->parent);
		}
		
		if($count)
		{	
			for($i = 0 ; $i < $count ; $i++)
			{
				foreach($mi_fields as $name => $prop)
				{
					$ct = $test_controls[$name];
					//Set the value for the control
					$ct->set_db_value($_POST[$name][$i]);
					if(! $ct->is_valid())
					{
						$this->set_validation_error("For field : {$this->name} , ". $ct->get_validation_error());
						return false;
					}
				}
			}
		}
		
		return true;
	}
	
	/**
		Inserts data of a multi entry field into the corresponding table - submodule behaviour
		USe - INSERT ....UPDATE ON DUPLICATE so that add and edit work both can be done in same function
	*/
	function save_multi_field($parent_key_value)
	{
		$table = $this->properties['multi_table'];
		$parent_field = $this->properties['parent_field'];
		$mi_fields = $this->properties['multi_fields'];
		
		$names = array_keys($mi_fields);
		
		$count = count($_POST[ $names[0] ]);

		for($i = 0 ; $i <$count ; $i++)
		{
			$fields = implode(' , ' , $names);
			
			$values = array();
			$sets = array();
			foreach($names as $name)
			{
				$values[$name] = $_POST[$name][$i];
				$sets[] = "$name = '{$values[$name]}'";
			}
			$values = implode("','" , $values);
			$sets = implode(',',$sets);
			
			//Insert values in such way that they get updated if already exist
			$query = "INSERT INTO $table($parent_field , $fields) VALUES('$parent_key_value' , '$values') ON DUPLICATE KEY UPDATE $sets";
			
			$this->parent->db->query($query);
		}
		
		//Delete entries marked for deletion
		$ids = $_POST["_{$this->name}_deletion"];
		$to_delete = array();
		foreach($ids as $id => $value)
		{
			if($value == 'on')
				$to_delete[] = $id;
		}
		if(count($to_delete))
		{
			$to_delete = implode(',' , $to_delete);
			$this->parent->db->query( "DELETE FROM $table WHERE id IN($to_delete)");
		}
	}
	
	function w_file()
	{
		$value = htmlentities($this->value , ENT_QUOTES);
		
		//If disabled then just echo the value as plain text
		if($this->is_disabled or $this->get_property('frozen'))
		{
			$ftypes = explode('|' , $this->properties['file_type']);
			$old_path = $this->properties['save_location'].'/'.$value;
			if(strlen($value))
			{
				//Show if its an image file
				if( in_array('jpg' , $ftypes) or in_array('png' , $ftypes) or in_array('gif' , $ftypes) )
				{
					$output .= " |  <a href='$old_path' style=\"font-weight:bold;\">Download existing file</a> <img src='$old_path' style=\"float:right;\" /> <br /> ";
				}
			}
		}
		//Echo a proper control
		else
		{
			$output =  "<input type=\"hidden\" name=\"_current_{$this->name}\" value=\"{$this->value}\" /><input type=\"file\" name=\"{$this->name}\" />";
			
			$f = $this->properties['file_type'];
			$f = 'Only '.str_replace('|' , ' , ' , $f).' files allowed';
			 
			$ftypes = explode('|' , $this->properties['file_type']);
			 
			$output .= $f;
			
			$old_path = $this->properties['save_location'].'/'.$value;
			
			if(strlen($value))
			{
				//Show if its an image file
				if( in_array('jpg' , $ftypes) or in_array('png' , $ftypes) or in_array('gif' , $ftypes) )
				{
					$output .= " |  <a href='$old_path' style=\"font-weight:bold;\">Download existing file</a> <img src='$old_path' style=\"float:right;\" /> <br /> ";
				}
			}
			
		}
		
		return $output;
	}
	
	/*
		This method will first upload the file and then return its name for saving in the database
		The only difference between a fileupload and other control is that a fileupload control first does some other task then gives the value for saving
	*/
	function r_file()
	{
		$this->value = $this->get_file_save_name();
	}
	/**
		Get file save path
	*/
	function get_file_save_path()
	{
		$save_location = $this->properties['save_location'];
		$full_path = $save_location.'/'.$this->get_file_save_name();
		
		return $full_path;
	}
	/**
		Get file save name
	*/
	function get_file_save_name()
	{
		$f = new FileUpload ( $this->name , $types , $this->properties['max_size'] );
		
		//If a file has been uploaded then start with validation and saving
		if(! $f->is_upload() )
		{
			return P('_current_'.$this->name , $this->properties['default']);
		}
		
		$name_field = $this->properties['name_field'];
		
		//replace all $.. with values of particular input control
		if(preg_match_all('@\$(\w+)@si' , $name_field , $data))
		{
			foreach($data[1] as $field)
			{
				$value = $this->parent->get_input($field);
				$name_field = str_replace("\$$field" , $value , $name_field );
			}
		}
		
		if(strlen($name_field))
		{
			eval("\$full_name = $name_field;");
		}
		
		return $full_name;
	}
	
	function r_external()
	{
		if($this->properties['multi'])
		{
			$name = $this->name;
			//$default = $this->properties['default'];
			$values = $_POST[$name];
			$this->value = $values;
		}
		else
		{
			$this->r_generic();
		}
	}
	
	function w_external()
	{
		$value = $this->value;
		$module = $this->properties['module'];
		
		$is_multi = ($this->properties['multi']) ? 1 : 0;
		
		$search_terms = $this->properties['search'];
		
		$s_text = "Please enter ".str_replace('|' , ' or ' , $search_terms);
		
		$tmp = G('_search_'.$this->name);
		
		$output = "<h1 class=\"input_section_h\">Search and select a {$this->properties['label']} </h1>";
		
		$output .= "<input type=\"hidden\" name=\"_multi_{$this->name}\" value=\"$is_multi\" id=\"_multi_{$this->name}\" />";
		
		//Search holder text box
		$output .= "$s_text <input type=\"text\" name=\"_search_{$this->name}\" value=\"$tmp\" id=\"_search_{$this->name}\" onkeypress=\"return external_list(event ,'{$this->name}' , '$module')\" />";
				
		if($value and ! $is_multi)
		{
			$content = '<h1 class="input_section_h">Selected entry </h1>'.$this->get_selected_value($module , $value)."<input type='hidden' name='{$this->name}' value='$value'";
		}
		else if($is_multi and is_array($value))
		{
			foreach($value as $v)
			{
				$k = '_selection_'. $this->name . '_' . $v;
				
				$content .= "<div id=\"$k\"><h1 class=\"input_section_h\">Selected entry <input type=\"button\" onclick=\"external_remove($k)\" value=\"Remove\" /></h1>" . $this->get_selected_value($module , $v) . "<input type='hidden' name='{$this->name}[]' value='$v' /></div>";
			}
		}
		
		//Div to hold entries
		$output .= "<div id=\"_selected_{$this->name}\" class=\"external_selected\">$content</div>";
		$output .= "<div id=\"_list_{$this->name}\" class=\"external_list\"></div>";
		$output .= "<div id=\"_external_{$this->name}\"></div>";
		
		return $output;
	}
	
	function w_discrete()
	{
		$value = $this->value;
		$module = $this->properties['module'];
		$other_module = $this->properties['other_module'];
		$search_terms = $this->properties['search'];
		$name = $this->name;
		
		$term = P("_search_$name");
		
		$s_text = "Please enter ".str_replace('|' , ' or ' , $search_terms);
		
		//Value holder control
		$output = "<input type=\"hidden\" readonly=\"readonly\" name=\"{$this->name}\" value=\"$value\" id=\"{$this->name}\" />";
		
		//Search holder text box
		$output .= " $s_text <input type=\"text\" name=\"_search_$name\" value=\"$term\" id=\"_search_$name\" onkeypress=\"return discrete_select(event ,'$name' , '$module' , '$search_terms' , '$other_module')\" />";
		
		/*
			If there is some value already then get its related contents
		*/
		if($value)
		{
			$content = '<h1 class="input_section_h">Selected entry </h1>'.$this->get_selected_value($module , $value);
		}
		
		$output .= "<div id=\"_selected_{$this->name}\" class=\"external_selected\">$content</div>";
		$output .= "<div id=\"_external_{$this->name}\"></div>";
		
		return $output;
	}
	
	function get_selected_value($module , $value)
	{
		$c = $this->parent->load->controller($module);
			
		$c->prepare_dml();
	
		$f = $c->get_field_from_alias('id');
		$c->dml->where(array("$f = $value"));
	
		//Prepare final query
		$query = $c->dml->generate_query($c->view_code);
		$c->fetch_result_set($query);
		
		if(! $c->result_count)
		{
			$content =  "No Match found";
		}
		else
		{
			$c->print_checkbox = false;
			unset($c->post_head['Edit']);
			$content = $c->get_data_grid();
		}
		return $content;
	}
	
	function w_tree()
	{
		$value = $this->value;
		$table = $this->properties['table'];
		$map = $this->properties['map'];
		
		$parts = explode(':' , $map);
		$p1 = $parts[0];
		$p2 = $parts[1];
		
		$show = $this->properties['show'];
		
		$q = array();
		if(is_array($show))
		{
			foreach($show as $v)
			{	
				$q[] = "a.$v";
			}
		}
		else
			$q[] = "a.$show";
		
		$q = 'CONCAT('.implode(", '--' ," , $q).')';
		
		
		$p = array();
		if(is_array($show))
		{
			foreach($show as $v)
			{	
				$p[] = "b.$v";
			}
		}
		else
			$p[] = "b.$show";
		
		$p = 'CONCAT('.implode(", '--' ," , $p).')';
		
		//Value holder control
		//$output = "<input type=\"hidden\" name=\"{$this->name}\" value=\"$value\" id=\"{$this->name}\" />";
		
		$result = $this->parent->db->query("SELECT $q as name , a.$p1 , a.$p2 , $p as parent FROM $table as a , $table as b WHERE a.$p2 = b.$p1");
		
		$tree = array('Primary' => array());
		$linear = array();
		
		while($r = mysqli_fetch_array($result))
		{
			if($value == $r[$p1])
			{
				$selected_name = $r['name'];
			}
			$name = $r[$p1].'#'.$r['name'];
			$parent = $r['parent_id'].'#'.$r['parent'];
			
			if(isset($linear[$parent]))
			{
				$node =& $linear[$parent];
			}
			else
			{
				$node =& $tree['Primary'];
			}
			
			$node[$name] = array();
			
			$linear[$name] =& $node[$name];
			
		}
		
		$tree = $tree['Primary'];
		$output = "<span id=\"{$this->name}_selected_name\">$selected_name</span> | <a onclick=\"$('#{$this->name}_tree').show();\" class=\"no_href\" >Select</a>";
		$output .= "<div class=\"tree\" id=\"{$this->name}_tree\">";
		$output .= $this->print_tree($tree , $value);
		$output .= "<a onclick=\"$(this).parent().hide()\" class=\"no_href\">Close</a>";
		$output .= "</div>";
		
		return $output;
	}
	
	function print_tree($tree , $selected)
	{
		$o =  "<ul>";
		foreach($tree as $key => $set)
		{
			$name = explode('#' , $key);
			$id = $name[0];
			$name = $name[1];
			
			$radio = '';
			$halo = '';
			if($id == $selected)
			{
				$radio = 'checked="checked"';
				$halo = 'style="background:#ccc; border:1px solid #000;"';
			}
			
			$o .= "<li>"
				."<input type=\"radio\" name=\"{$this->name}\" value=\"$id\" id=\"{$this->name}_tree_$id\" $radio />"
				."<label for=\"{$this->name}_tree_$id\" id=\"{$this->name}_tree_{$id}_label\" $halo >$name</label>";
			
			$o .= $this->print_tree($set , $selected);
			$o .= "</li>";
		}
		$o .= "</ul>";
		return $o;
	}
}

//End of input control class , oh , its a big one