<?php
/**
	Viraat Form Framework
	Multientry Control Class
*/

class multientry_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
		
		$this->_process_properties();
	}
	
	/**
		Input : database format value as input and 
		store it as value
	*/
	function set_db_value($rval)
	{
		$this->value = $rval;
		$this->_init_input_controls('db');
	}
	
	/**
		Process the properties
	*/
	function _process_properties()
	{
		//Default width full
		$this->properties['width'] = 'full';
		
		//Make the input fields array properly indexed
		$this->properties['multi_fields'] = make_indexed( $this->properties['multi_fields'] );
		
		foreach( $this->properties['multi_fields'] as $name => &$prop)
		{
			/*
			//Remove all buttons of dropdown controls
			if($prop['type'] == 'dropdown')
			{
				if(is_array($prop['buttons']))
				{
					$prop['buttons'] = array_diff( $prop['buttons'] , array('add' , 'refresh'));
				}
				else
				{
					$prop['buttons'] = array('details');
				}
			}
			*/
		}
		
		
		//Layout
		$this->properties['layout'] = strlen($this->properties['layout']) ? $this->properties['layout'] : 'table';
		
		//Parent Field Senior - The parent field name in the parent table
		$this->properties['parent_field_snr'] = strlen( $this->properties['parent_field_snr'] ) ? $this->properties['parent_field_snr'] : 'id';
		
		//Create the template control
		$this->_create_template_controls();
	}
	
	/**
		@brief
		Read the input and initialise child controls , and fill values
		This is called when edit method of parent is called , so in save multi we dont have to call read again , but ... 
	*/
	function read()
	{
		//Read the input
		parent::read();
		
		/*
			Now filter out any non-number index like  
			
			[{row_number}] => Array (
           		[is_admin] => 0
        	)
		
		*/
		
		$deletes = array();
		foreach($this->value as $c => $row)
		{
			if(!is_int($c))
			{
				unset($this->value[$c]);
			}
			
			$deletes[$c] = $row['_delete_row_'];
		}
		
		//Record the delete flags
		$this->delete_flags = $deletes;
		
		//Initialise the child input controls with the read values
		$this->_init_input_controls('face');
		
		//Done
		return true;
	}
	
	/**
		Load values from database
	*/
	function load_from_db()
	{
		$p = $this->parent;
		
		//Get table of multientry field
		$table = $this->properties['multi_table'];
		$parent_field = $this->properties['parent_field'];
		$pf_snr = $this->properties['parent_field_snr'];
		$mi_fields = $this->properties['multi_fields'];
		
		$where = $this->properties['where'];
		
		$where = strlen($where) ? 'AND '.$where : '';
		
		$called_method = $p->called_method;
		
		$parent_id = $this->parent_id;
		
		$id = $p->db->get_first("SELECT $pf_snr FROM {$p->table} WHERE {$p->primary_key} = $parent_id");

		if(	$result = $p->db->query("SELECT * FROM $table WHERE $parent_field = '$id' $where ORDER BY id"))
		{
			if( mysqli_num_rows($result) )
			{
				$rows = array();
				$c = 0;
				while($r = mysqli_fetch_array($result))
				{
					$c++;
					foreach($mi_fields as $name => $prop)
					{
						$rows[$c][$name] = $r[$name];
					}
					
					//Also create a list of ids , only for edit type pages , copy and detailed_view dont need id
					$rows[$c]['id'] = ($p->form_type == 'edit') ? $r['id'] : '';
				}
			}
			
			$this->set_db_value($rows);
			
			return true;
		}
		else
		{
			flash_message('error' , 'Database query error in multientry');
			$p->log_db_error();
			return false;
		}
	}
	
	/**
		Set the value for the linking field to parent table
	*/
	function set_parent_id($key)
	{
		$this->parent_id = $key;
	}
	
	//Method to write multi entry controls
	function write()
	{
		$layout = $this->properties['layout'];
		$func = '_draw_'.$layout;
		
		return $this->$func();
	}
	
	/**
		Draw multientry in tabular layout
	*/
	function _draw_table()
	{
		$output = '';
		$field = $this->name;
		$p = $this->parent;
		$module = $this->properties['module'];
		
		$mi_fields = $this->properties['multi_fields'];
		$label = $this->properties['label'];
		
		$rows = $this->value;
		$count = count($rows);
		
		if(!$this->disabled and !$this->is_frozen())
		{
			if($this->properties['add_button'] !== false) 
			{
				$output .= "<input type=\"button\" onclick=\"add_multi_to_table('$field')\" value=\"Add\" style=\"margin-bottom:5px;\">";
			}
			
			$output .= " | <span id=\"_counter_$field\">$count</span> ".translate("$label Entries");
		}
		
		$output .= "<table id=\"$field\" class=\"multi_entry\" style=\"table-layout:fixed;\">";
		$output .= "<tr>";
		//Parse fields and draw
		foreach($mi_fields as $name => $prop)
		{
			$label = $prop['label'];
			$label = strlen($label) ? $label : make_title($name);
			
			$width = non_empty($prop['col_width'] , 'auto');
						
			$output .= "<th style=\"width:$width;\">".translate($label)."</th>";
		}
		
		if(!$this->disabled and !$this->is_frozen())
		{
			$output .= "<th style=\"width:3%;\">X</th>";
		}
		
		$output .= "</tr>";
		
		$this->col_sums = array();
		foreach($rows as $c => $row)
		{
			//Start new row
			$output .= "<tr class=\"multientry_row\">";
			
			//Parse fields and draw
			foreach($mi_fields as $name => $prop)
			{
				//Special name for child elements
				$n = "{$field}[{$c}][{$name}]";
				
				//Load from post if available
				$value = $row[$name];
				
				$control = $this->_controls[$c][$name];
				
				//Set the disabled directive if true
				$control->set_frozen( $this->is_frozen() );
				
				//Draw the control onto the buffer
				$output .= "<td class=\"control_holder\" data-class=\"{$this->parent->class_name}\" data-control=\"$n\">". $control->draw(). "</td>";
				
				if($prop['type'] == 'numeric')
				{
					$this->col_sums[$name] += $value;
				}
			}
			
			if(!$this->disabled and !$this->is_frozen())
			{
				//If has an id then from database
				if( strlen( $row['id'] ) > 0 )
				{
					$del = "{$field}[{$c}][_delete_row_]";
					
					$output .= "<td>"
							."<input type=\"checkbox\" name=\"$del\" value=\"yes\">"
							."<input type=\"hidden\" value=\"{$row['id']}\" name=\"{$field}[{$c}][id]\" ></td>";
				}
				else
				{
					$output .= "<td><input type=\"button\" onclick=\"remove_multi_from_table(this , '$field')\" value=\"X\" class=\"remove\"></td>";
				}
			}
			
			$output .= "</tr>";
		}
		$row_number = $c + 0;
		
		$output .= "<tr class=\"multientry_sum_row\">";
		foreach($mi_fields as $name => $prop)
		{
			$output .= "<td id=\"{$field}_{$name}_sum\">";
			
			//Show total for numeric controls , totals are prefilled for first time when page loads
			if($prop['type'] == 'numeric')
			{
				$output .= "<input type=\"text\" disabled=\"disabled\" data-sum_field=\"{$field}.{$name}\" class=\"mi_column_sum numeric\" value=\"{$this->col_sums[$name]}\" style=\"width:100%;\">";
			}
			else
			{
				$output .= '-';
			}
			$output .= "</td>";
		}
		if(!$this->disabled and !$this->is_frozen())
		{
			$output .= "<td> - </td>";
		}
		$output .= "</tr></table>";
		
		if(!$this->disabled and !$this->is_frozen() && $this->properties['add_button'] !== false)
		{
			$output .= "<input type=\"button\" onclick=\"add_multi_to_table('$field')\" value=\"Add\" style=\"margin-bottom:5px;\">";
		}
		
		//Template
		$output .= $this->_get_template_table($row_number);
		
		return $output;
	}
	
	/**
		Draw the template in table layout
	*/
	function _get_template_table($row_number)
	{
		$mi_fields = $this->properties['multi_fields'];
		$field = $this->name;
		/*
			Create a fully disabled temp control
			its is the template to add more rows
		*/
		$temp = "<div id=\"_controls_$field\" class=\"dummy_controls\" style=\"display:none;\"><input type=\"hidden\" name=\"_row_number_$field\" value=\"$row_number\" disabled=\"disabled\" /><table><tr>";
		
		/*
			The template of each row , hidden as a disabled piece
			Parse fields and draw
		*/
		foreach($mi_fields as $name => $prop)
		{
			//Special name for child elements
			$n = "{$field}[{row_number}][{$name}]";
			
			//Draw the control onto the buffer
			$temp .= "<td class=\"control_holder\" data-class=\"{$this->parent->class_name}\" data-control=\"$n\" >".$this->template_controls[$name]->draw()."</td>";
		}
		
		/*
			Now add a counter field
			Do you know why this has been added ?
			Suppose if a multientry contains only 1 file column , then the incoming array will have nothing and no rows would be found
			Hence 1 counter row should be there :D
		*/
		
		$n = "{$field}[{row_number}][_counter_]";
		$temp .= "
			<td>
				<input type=\"button\" onclick=\"remove_multi_from_table(this , '$field')\" value=\"X\" class=\"remove\" />
				<input type=\"hidden\" name=\"$n\" value=\"{row_number}\" class=\"remove\" />
			</td>
			</tr></table></div>
		";
		
		
		
		return $temp;
	}
	
	function _create_template_controls()
	{
		$mi_fields = $this->properties['multi_fields'];
		$field = $this->name;
		$t = array();
		
		foreach($mi_fields as $name => $prop)
		{
			//Special name for child elements
			$n = "{$field}[{row_number}][{$name}]";
			
			//Create a control
			$control = input_control::create($n , $prop , $this->parent);

			$t[$name] = $control;
		}
		
		$this->template_controls = $t;
	}
	
	/**
		Draw the control in Form Layout , one div after another
	*/
	function _draw_form()
	{
		$output = '';
		$field = $this->name;
		$p = $this->parent;
		
		$mi_fields = $this->properties['multi_fields'];
		$label = $this->properties['label'];
		
		$rows = $this->value;
		$count = count($rows);
		
		if(!$this->disabled and !$this->is_frozen())
		{
			$output .= "<input type=\"button\" onclick=\"multientryform_add('$field')\" value=\"Add\" style=\"margin-bottom:5px;\" /> | <span id=\"_counter_$field\">$count </span>" . translate(" $label Entries");
		}
				
		$output .= "<table id=\"$field\">";
		
		foreach($rows as $c => $row)
		{
			//Start new row
			$output .= "<tr class=\"multientry_row\">\n";
			$output .= "<td>";
			
			$output .= "<div class=\"input_section\">\n";
			
			$output .= "<h1 class=\"input_section_h\">{$this->properties['label']}";
			
			if(!$this->disabled and !$this->is_frozen())
			{
				//If has an id then from database
				if( strlen( $row['id'] ) > 0 )
				{
					$del = "{$field}[{$c}][_delete_row_]";
					
					$output .= "<span style=\"float:right;\">Delete <input type=\"checkbox\" name=\"$del\" value=\"yes\" /> </span>";
					
					$output .= "<input type=\"hidden\" value=\"1\" name=\"_from_db_{$field}[]\"  />"
							."<input type=\"hidden\" value=\"{$row['id']}\" name=\"{$field}[{$c}][id]\"  />";
				}
				else
				{
					$output .= "<span style=\"float:right;\"><input type=\"button\" onclick=\"remove_multi_from_table(this , '$field')\" value=\"Remove\" /></span>";
				}
			}
			
			$output .= "</h1>\n";
			
			$output .= "<div class=\"input_section_fields\">\n";
			$output .= "<table class=\"entry\">\n";
			
			//Parse fields and draw
			
			$in_row = 0;
			foreach($mi_fields as $name => $prop)
			{
				$output .= ($in_row == 0) ? "<tr>" : '';
				
				$colspan = 1;
				if($prop['width'] == 'full')
				{
					$colspan = 3;
					if($in_row == 1)
					{
						$output .= "<td></td><td></td></tr>\n<tr>";
						$in_row = 0;
					}
				}
				
				//Special name for child elements
				$n = "{$field}[{$c}][{$name}]";
				
				//Load from post if available
				$value = $row[$name];
				
				$label = strlen($prop['label']) ? $prop['label'] : make_title($name);
				$output .= "<td><b>$label</b></td>";
				
				//Create a control
				$control = input_control::create($n , $prop , $this->parent);
				
				//Set the value for the control
				$control->set_db_value($value);
				
				//Set the disabled directive if true
				$control->set_frozen( $this->is_frozen() );
				//$colspan = ($prop['width'] == 'full' and $in_row == 0) ? 3 : 1;
				
				$output .= "<td class=\"control_holder\" data-control_type=\"\" colspan=\"$colspan\">".$control->draw()."</td>\n";
				
				$in_row++;
				
				if($in_row == 2 or $prop['width'] == 'full')
				{
					$output .= "</tr>\n";
					$in_row = 0;
				}
			}
			
			$output .= '</table>';
			$output .= "</div>\n";
			$output .= "</div>\n";
			
			$output .= "</td>";
			$output .= "</tr>\n";
		}
		$output .= "</table>\n";
		$row_number = $c + 0;
		
		//Template
		$output .= $this->_get_template_form($row_number);
		
		return $output;
	}
	
	/**
		Draw the template in form layout
	*/
	function _get_template_form($row_number)
	{	
		$mi_fields = $this->properties['multi_fields'];
		$field = $this->name;
		/*
			Create a fully disabled temp control
			its is the template to add more rows
		*/
		$temp = "<div id='_controls_{$this->name}' class=\"dummy_controls\" style='display:none;'>";
		$temp .= "<input type=\"hidden\" name=\"_row_number_$field\" value=\"$row_number\" disabled=\"disabled\" />";
		
		$temp .= "<div class=\"input_section\">";
		$temp .= "<h1 class=\"input_section_h\">{$this->properties['label']} <span style=\"float:right;\"><input type=\"button\" onclick=\"remove_multi_from_table(this , '$field')\" value=\"Remove\" /></span></h1>";
			
		$temp .= "<div class=\"input_section_fields\">";
		$temp .= "<table class=\"entry\">";
		
		/*
			The template of each row , hidden as a disabled piece
			Parse fields and draw
		*/
		$in_row = 0;
		foreach($mi_fields as $name => $prop)
		{
			$temp .= ($in_row == 0) ? "<tr>" : '';
			
			$colspan = 1;
			if($prop['width'] == 'full')
			{
				$colspan = 3;
				if($in_row == 1)
				{
					$temp .= "<td></td><td></td></tr>\n<tr>";
					$in_row = 0;
				}
			}
			
			//Arrayed
			$n = "{$field}[{row_number}][{$name}]";
			
			$label = strlen($prop['label']) ? $prop['label'] : make_title($name);
			$temp .= "<td><b>$label</b></td>";
			
			//$colspan = ($prop['width'] == 'full' and $in_row == 0) ? 3 : 1;
			$temp .= "<td colspan=\"$colspan\">". $this->template_controls[$name]->draw()  . "</td>";
			
			$in_row++;
			if($in_row == 2 or $prop['width'] == 'full')
			{
				$temp .= "</tr>\n";
				$in_row = 0;
			}
		}
		
		$temp .= '</table></div></div>';
		$temp .= '</div>';
		
		return $temp;
	}
	
	/**
		Init input controls for all rows
		This is called only after read()
		This assumes that values have been read from form , not from database
		
		So use set_face_value 
		also called in set_db_input
	*/
	function _init_input_controls($mode = 'db')
	{
		$this->_controls = array();
		$rows = $this->value;
		
		$field = $this->name;
		
		//get fields of multientry field
		$mi_fields = $this->properties['multi_fields'];
		
		$ids = array();
		$deletes = array();
		
		foreach($rows as $i => $row)
		{
			$controls = array();
			//Recreate all submitted controls
			foreach($mi_fields as $name => $prop)
			{
				$n = "{$field}[{$i}][{$name}]";
				
				//Random id please
				//$prop['id'] = -1;
				
				$controls[$name] = input_control::create($n , $prop , $this->parent);
				
				/*	
					Since the input is coming from a form , it will be in array format , so use set_face_value
				*/
				if($mode == 'db')
				{
					$controls[$name]->set_db_value( $row[$name] );
				}
				else if($mode == 'face')
				{
					$controls[$name]->set_face_value( $row[$name] );
				}
				
				
				if($prop['type'] == 'file')
				{
					//Change parent's form enctype
					$this->parent->enctype = 'multipart/form-data';
					
					/*
						If controls are being initialised in read mode then read again , since previously not read
						multientry is read by 1 single array object , but files arent there inside that , 
						files are in $_FILES
					*/
					if($mode == 'face')
					{
						$controls[$name]->read();
					}
				}
				
				
			}
			
			$ids[$i] = $row['id'];
			
			
			$this->_controls[$i] = $controls;
		}
		
		$this->_control_ids = $ids;
		//$this->_control_deletes = $deletes;
	}
	
	/**
		Validate the input
	*/
	function validate()
	{
		$field = $this->name;
		
		$rules = explode('|' , $this->properties['rules'] );
		
		foreach($rules as $rule)
		{
			if($rule == 'required')
			{
				if(count($this->_controls) == 0)
				{
					$this->set_validation_error("Please add $field.");
					return false;
				}
			}
		}
		
		$mi_fields = $this->properties['multi_fields'];
		$names = array_keys($mi_fields);
		
		foreach($this->_controls as $i => $ct_set)
		{
			foreach($names as $name)
			{
				$ct = $ct_set[$name];
				if( !$ct->is_valid() )
				{
					$this->set_validation_error("For field : $field : {$ct->name} , ". $ct->get_validation_error());
					return false;
				}
			}
		}
		
		return true;
	}
	
	/*
		To do a get_value on all child controls
		must add id value to each row , otherwise problem
		also add the delete flag
	*/
	function get_value()
	{
		return $this->_get_value('face');
	}
	
	/*
		To do a get_db_value on all child controls
		must add id value to each row , otherwise problem
	*/
	function get_db_value()
	{
		return $this->_get_value('db');
	}
	
	function _get_value($mode = 'face')
	{
		$values = array();
		
		$field = $this->name;
		$mi_fields = $this->properties['multi_fields'];
		$names = array_keys($mi_fields);
		
		foreach($this->_controls as $i => $ct_set)
		{
			$r = array();
			
			foreach($names as $name)
			{
				$ct = $ct_set[$name];
				$r[$name] = $ct->get_db_value();
			}
			
			/*
				Certain things need to be preserved.
				If get_db_value and then set_db_value is done and then save multi field , then these are needed :)
			*/
			//Add the id my friend
			$r['id'] = $this->_control_ids[$i];
			
			if($mode == 'face')
			{
				//Add delete indicator
				$r['_delete_row_'] = $this->delete_flags[$i];
			}
			
			$values[] = $r;
		}
		
		return $values;
	}
	
	/**
		Inserts data of a multi entry field into the corresponding table - submodule behaviour
		USE - INSERT ....UPDATE ON DUPLICATE so that add and edit work both can be done in same function
	*/
	function save_multi_field($parent_key_value)
	{
		if($parent_key_value == '')
		{
			$this->error_message = 'save_multi_field was given a blank parent key';
			return false;
		}
		
		$field = $this->name;
		
		$table = $this->properties['multi_table'];
		$parent_field = $this->properties['parent_field'];
		$mi_fields = $this->properties['multi_fields'];
		
		if( count($this->_controls) == 0 )
		{
			return true;
		}
		
		$names = array_keys($mi_fields);
		$value = $this->value;
		$data_set = array();
		
		foreach($this->_controls as $i => $ct_set)
		{
			$row = array();
			
			foreach($names as $name)
			{
				if($ct_set[$name]->properties['intable'] != 'no') 
				{
					$row[$name] = $ct_set[$name]->get_db_value();
				}
			}

			$row['id'] = $value[$i]['id'];
			$row[$parent_field] = $parent_key_value;
			$data_set[] = $row;
		}
		
		$label = $this->get_property('label');
		if( $this->parent->db->insert_multiple($table , $data_set) )
		{
			flash_message(count($data_set)." entries saved/updated for $label" );
		}
		
		else
		{
			flash_message('error' , "Multi entry failed , database error was : ".$this->parent->db->error_message() );
			return false;
		}
		
		//Delete entries marked for deletion
		$to_delete = array();
		
		
		//foreach($value as $c => $row)
		foreach($this->delete_flags as $i => $status)
		{
			//$row['_delete_row_'] == 'yes' ? ($to_delete[] = $row['id']) : '';
			$status == 'yes' ? ( $to_delete[] = $value[$i]['id'] ) : '';
		}
		
		if(count($to_delete))
		{
			$c = count($to_delete);
			$tod = implode(',' , $to_delete);
			if($this->parent->db->query( "DELETE FROM $table WHERE id IN($tod)"))
			{
				flash_message('info' , "$c rows deleted for $label DELETE FROM $table WHERE id IN($tod)");
			}
			else
			{
				flash_message('error' , "$c rows could not be deleted");
				$this->parent->log_db_error();
			}
		}
	}
	
	function get_error()
	{
		return $this->error_message;
	}
}

//End of input control class , oh , its a big one
