<?php
/**
	Viraat Form Framework
	Multientry Control Class
*/
include_once('basic_control.php');

class pos_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
		$this->properties['width'] = 'full';
		
		$this->pong();
	}
	
	function pong()
	{
		$mi_fields = $this->properties['multi_fields'];
		
		$mongo = array();
		//Recreate all submitted controls
		foreach($mi_fields as $name => $prop)
		{
			if(is_int($name))
			{
				$name = $prop;
				$prop = array();
			}
			
			$mongo[$name] = $prop;
		}
		
		$this->properties['multi_fields'] = $mongo;
	}
	
	function read()
	{
		return true;
	}
	
	//Method to write multi entry controls
	function write()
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
		
		//If form after a submission then load pre-submitted data
		$count = 0;
		if($p->submitted == 'yes')
		{
			$count = $this->get_submit_count();
			$data_set = $_POST;
		}
		
		//If fresh edit form then load data from database
		else if($p->called_method == 'edit' or $p->called_method == 'detailed_view')
		{
			//$id = $this->parent->edit_key;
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
						$_name = '_'.$field.'_'.$name;
						$data_set[$_name][] = $r[$name];
					}
					
					//Also create a list of ids
					$data_set['id'][] = $r['id'];
					$data_set['_id_'.$field][] = $r['id'];
				}
			}
		}
		
		if(!$this->disabled and !$this->is_frozen())
		{
			$name = $this->properties['selector'];
			$prop = $mi_fields[$name];
			
			$n = '_'.$field.'_'.$name;
			
			//The selector
			$control = input_control::create($n , $prop , $this->parent);
			
			$t = $control->draw();
			
			$output .= "
			<table>
				<tr>
					<td>$t </td>
					<td>
						<input type=\"button\" onclick=\"add_pos_row('$field' , '$n')\" value=\"Insert\" style=\"margin-bottom:5px;\" /> | 
						<span id=\"_counter_$field\">$count Entries</span></td>
				</tr>
			</table>";
		}
				
		$output .= "<table id=\"$field\">";
		$output .= "<tr>";
		//Parse fields and draw
		foreach($mi_fields as $name => $prop)
		{
			$label = $prop['label'];
			$label = strlen($label) ? $label : make_title($name);
			$output .= "<th>$label</th>";
		}
		
		if(!$this->disabled and !$this->is_frozen())
		{
			$output .= "<th style=\"width:8%;\">Remove</th>";
		}
		
		$output .= "</tr>";
		
		//$this->_child_controls = array();
		for($i = 0 ; $i < $count ; $i++)
		{
			//Start new row
			$output .= "<tr class=\"multientry_row\">";
			
			//Parse fields and draw
			foreach($mi_fields as $name => $prop)
			{
				//Special name for child elements
				$_name = '_'.$field.'_'.$name;
				$n = $_name.'[]';
				
				//Load from post if available
				$value = $data_set[$_name][$i];

				//Create a control
				$control = input_control::create($n , $prop , $this->parent);
					
				//Set the value for the control
				$control->set_db_value($value);

				if($this->properties['selector'] == $name)
				{
					//Set the disabled directive if true
					$control->set_property('readonly' , true);
					
					//Draw the control onto the buffer
					$output .= "<td><input type=\"hidden\" name=\"$n\" value=\"$value\" />". $control->draw(). "</td>";
				}
				else
				{
					//Set the disabled directive if true
					$control->set_frozen( $this->is_frozen() );
					
					//Draw the control onto the buffer
					$output .= "<td>". $control->draw(). "</td>";
				}
			}
			
			if(!$this->disabled and !$this->is_frozen())
			{
				if($p->called_method == 'edit')
				{
					/*
						If fresh edit form and then mark all entries as from db
						If not form submission or row belongs to database then mark from db with disabled remove button
					*/
					if( $p->submitted != 'yes' or $data_set["_from_db_{$field}"][$i] == 1)
					{
						$output .= "<td>"
								."<input type=\"checkbox\" name=\"_{$this->name}_deletion[{$data_set['id'][$i]}]\" />"
								."<input type=\"hidden\" value=\"1\" name=\"_from_db_{$field}[]\"  />"
								."<input type=\"hidden\" value=\"{$data_set['_id_'.$field][$i]}\" name=\"_id_{$field}[]\"  />"
								."</td>";
					}
					//Fields not from db should have Remove button ENABLED
					else
					{
						$output .= "<td><input type=\"button\" onclick=\"remove_multi_from_table(this , '$field')\" value=\"Remove\"  /></td>";
					}
				}
				
				//Its an add form
				else
				{
					$output .= "<td><input type=\"button\" onclick=\"remove_multi_from_table(this , '$field')\" value=\"Remove\" /></td>";
				}
			}
			
			$output .= "</tr>";
		}
		$output .= "</table>";
		
		/*
			Create a fully disabled temp control
			its is the template to add more rows
		*/
		$temp = "<div id='_controls_{$this->name}' style='display:none;'><table><tr>";
		
		/*
			The template of each row , hidden as a disabled piece
			Parse fields and draw
		*/
		foreach($mi_fields as $name => $prop)
		{
			//Special name for child elements
			$n = '_'.$field.'_'.$name.'[]';
				
			if($this->properties['selector'] == $name)
			{
				$temp .= "<td><input type=\"hidden\" name=\"$n\" value=\"\" disabled=\"disabled\" /></td>";
			}
			else
			{
				//Create a control
				$control = input_control::create($n , $prop , $this->parent);
	
				//Set the disabled directive
				$control->set_disabled();
				
				//Draw the control onto the buffer
				$temp .= "<td>".$control->draw()."</td>";
			}
		}
		
		$temp .= "<td>"
				."<input type=\"button\" onclick=\"remove_multi_from_table(this , '$field')\" value=\"Remove\" disabled='disabled'  />"
				."<input type=\"hidden\" value=\"0\" name=\"_from_db_{$field}[]\"  />"
				."</td>";
		$temp .= '</tr></table></div>';
		
		//Template finished
		
		$output .= $temp;
		
		return $output;
	}
	
	/**
		Get how many rows were submitted
	*/
	function get_submit_count()
	{
		$field = $this->name;
		//get fields of multientry field
		$mi_fields = $this->properties['multi_fields'];
		
		//Names of all columns
		$m_field_names = array_keys($mi_fields);
		
		$_name = '_'.$field.'_'.$m_field_names[0];
		
		$count = count($_POST[$_name]);
		
		return $count;
	}
	
	/**
		Init input controls for all rows
	*/
	function _init_input_controls()
	{
		$this->_controls = array();
		
		//get fields of multientry field
		$mi_fields = $this->properties['multi_fields'];
		
		$count = $this->get_submit_count();

		for($i = 0; $i < $count ; $i++)
		{
			$test_controls = array();
			//Recreate all submitted controls
			foreach($mi_fields as $name => $prop)
			{
				$test_controls[$name] = input_control::create($name , $prop , $this->parent);
			}
			$this->_controls[$i] = $test_controls;
		}
	}
	
	/**
		Create controls for each element of multientry and gather inputs in them
	*/
	function _gather_input()
	{
		$field = $this->name;
		
		$count = $this->get_submit_count();
		$mi_fields = $this->properties['multi_fields'];
		
		for($i = 0 ; $i < $count ; $i++)
		{
			foreach($mi_fields as $name => $prop)
			{
				$_name = '_'.$field.'_'.$name;
				
				$this->_controls[$i][$name]->set_db_value($_POST[$_name][$i]);
			}
		}
	}
	
	function validate()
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
		
		$count = $this->get_submit_count();
		
		$test_controls = array();
		
		//Recreate all submitted controls
		foreach($mi_fields as $name => $prop)
		{
			//Special name for child elements
			$_name = '_'.$field.'_'.$name;
			
			$test_controls[$_name] = input_control::create($_name , $prop , $this->parent);
		}
		
		if($count)
		{	
			for($i = 0 ; $i < $count ; $i++)
			{
				foreach($mi_fields as $name => $prop)
				{
					//Special name for child elements
					$_name = '_'.$field.'_'.$name;
			
					$ct = $test_controls[$_name];
					
					//Set the value for the control
					$ct->set_db_value($_POST[$_name][$i]);
					
					//Now test it
					if(! $ct->is_valid())
					{
						$this->set_validation_error("For field : $field , ". $ct->get_validation_error());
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
		if($parent_key_value == '')
		{
			die('save_multi_field was given a blank parent key');
		}
		
		$field = $this->name;
		
		$table = $this->properties['multi_table'];
		$parent_field = $this->properties['parent_field'];
		$mi_fields = $this->properties['multi_fields'];
		
		$names = array_keys($mi_fields);
		
		$count = $this->get_submit_count();
		
		if($count == 0)
		{
			return;
		}
		
		$data_set = array();
		
		$this->_init_input_controls();
		$this->_gather_input();
		
		for($i = 0 ; $i < $count ; $i++)
		{
			$row = array();
			
			foreach($names as $name)
			{
				$row[$name] = $this->_controls[$i][$name]->get_db_value();
			}
			
			$row['id'] = $_POST['_id_'.$field][$i];
			$row[$parent_field] = $parent_key_value;
			$data_set[] = $row;
		}

		$headings = array_keys($data_set[0]);
		
		if(!$this->parent->db->insert_multiple($table , $data_set , $headings ) )
		{
			flash_message('error' , "Multi entry failed , database error was : ".$this->parent->db->error_message() );
			goback();
		}
		
		//Delete entries marked for deletion
		$ids = $_POST["_{$field}_deletion"];
		$to_delete = array();
		foreach($ids as $id => $value)
		{
			if($value == 'on')
			{
				$to_delete[] = $id;
			}
		}
		
		if(count($to_delete))
		{
			$to_delete = implode(',' , $to_delete);
			$this->parent->db->query( "DELETE FROM $table WHERE id IN($to_delete)");
		}
	}
	

}

//End of input control class , oh , its a big one
