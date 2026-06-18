<?php
/**
	Viraat Form Framework
	Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
*/
//include_once('basic_control.php');

class nested_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
		
		$this->_process_properties();
		
	}
	
	function _process_properties()
	{
		//$this->properties['width'] = 'full';
		
		$this->properties['parent_field_snr'] = strlen( $this->properties['parent_field_snr'] ) ? $this->properties['parent_field_snr'] : 'id';
	}
	
	function write()
	{
		$elements = $this->generate_nest();
		$output = "<div class='nestcontrol' id='{$this->name}_nestcontrol'>";
		$output .= $this->print_nest($elements, true);
		$output .= "</div>";
		
		return $output;
	}
	
	function generate_nest($parent_id = 0)
	{
		$nested_data = $this->properties['nested_data'];
		$result = $this->db->query("SELECT {$nested_data[2]}, {$nested_data[3]}, {$nested_data[4]} FROM {$nested_data[1]} WHERE {$nested_data[4]} = '$parent_id'");
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$elements[$r[$nested_data[2]]][$nested_data[3]] = $r[$nested_data[3]];
				$elements[$r[$nested_data[2]]]['children'] = $this->generate_nest($r[$nested_data[2]]);
			}
		}
		return $elements;
	}
	
	function print_nest($elements)
	{
		$value = $this->value;
		$nested_data = $this->properties['nested_data'];
		if(count($elements))
		{
			$nest = "<ul>";
			if($this->is_frozen() == true)
			{
				$disbaled = "disabled = 'disabled'";
			}
			foreach($elements as $k=>$v)
			{	
				if(in_array($k, $value))
				{
					$checked = "checked='checked'";
				}
				else 
				{
					$checked = "";
				}
				
				if($this->is_frozen() == false || $checked)
				{
					#Operators and Cons added for usage in advanced searches.
					$nest .= "<li>
						<input type=\"checkbox\" name=\"{$nested_data[0]}[]\" value=\"$k\" $checked $disbaled />
						<!--<input name=\"operators[]\" value=\"=\" type=\"hidden\" />
						<input name=\"cons[]\" value=\"OR\" type=\"hidden\" />-->
						<label>{$v['name']}</label>
					";
				}
				$nest .= $this->print_nest($v['children']);
				$nest .= "</li>";
			}
			$nest .= "</ul>";
			return $nest;
		}
	}
	
	/**
		Inserts data of a multi entry field into the corresponding table - submodule behaviour
		USE - INSERT ....UPDATE ON DUPLICATE so that add and edit work both can be done in same function
	*/
	function save_nested_field($parent_key_value)
	{
		if($parent_key_value == '')
		{
			$this->error_message = 'save_nested_field was given a blank parent key';
			return false;
		}
		
		$table = $this->properties['nested_table'];
		$parent_field = $this->properties['parent_field'];
		$nested_data = $this->properties['nested_data'];
		$field = $nested_data[0];
		$label = $this->get_property('label');
		
		$value = $this->value;
		if($value)
		{
			foreach($value as $v)
			{
				$row[$field] = $v;
				$row[$parent_field] = $parent_key_value;
				$data_set[] = $row;
			}
		
			#First delete previous entries then make new entries in 3rd n:n lookup table
			if($this->parent->db->query("DELETE FROM $table WHERE $parent_field = '$parent_key_value'"))
			{
				if( $this->parent->db->insert_multiple($table , $data_set) )
				{
					//flash_message(count($data_set)." entries saved/updated for $label" );
				}
		
				else
				{
					flash_message('error' , "Nested entry failed , database error was : ".$this->parent->db->error_message() );
					return false;
				}
			}
			else
			{
				flash_message("Failes to delete existing nested entries");
			}
		}
	}
	
	/**
		Load values from database
	*/
	function load_from_db()
	{
		$p = $this->parent;
		
		//Get table of multientry field
		$table = $this->properties['nested_table'];
		$parent_field = $this->properties['parent_field'];
		$pf_snr = $this->properties['parent_field_snr'];
		$name = $this->name;
		//$mi_fields = $this->properties['multi_fields'];
		
		$parent_id = $this->parent_id;
		
		$id = $p->db->get_first("SELECT $pf_snr FROM {$p->table} WHERE {$p->primary_key} = $parent_id");

		if(	$result = $p->db->query("SELECT * FROM $table WHERE $parent_field = '$id' ORDER BY id"))
		{
			if( mysqli_num_rows($result) )
			{
				while($r = mysqli_fetch_array($result))
				{
					$checked[] = $r[$name];
				}
			}
			
			$this->value = $checked;
			
			//$this->_init_input_controls();
			
			return true;
		}
		else
		{
			flash_message('error' , 'Database query error in nested');
			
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
}

//End of input control class , oh , its a big one
