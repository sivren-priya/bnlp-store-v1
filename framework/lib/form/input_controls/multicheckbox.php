<?php
/**
	Viraat Form Framework
	Input Control Class
	Represents an Input Control
	
	Draw and Read from an Drop Down control
	Html select tag :)
*/
include_once('basic_control.php');

class MultiCheckbox_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
		
		//Some processing
		if(! isset($this->properties['buttons']) )
		{
			$this->properties['buttons'] = array('refresh' , 'add' , 'details');
		}
		
		/*
			Special things used while importing data , experimental!!!
		*/
		
		$this->properties['nature'] = 'lookup';
		
		$this->properties['lookup_table'] =  $this->properties['dropdowndata'][1];
		
		//Option tag value field
		$this->properties['lookup_key_field'] =  $this->properties['dropdowndata'][2];
		
		if(! isset($this->properties['lookup_value_field']) )
		{
			$this->properties['lookup_value_field'] = 'name';
		}
	}
	
	/**
		Method to draw the control on the form page
	*/
	function write()
	{
		$p = $this->parent;
		//Drop down data
		$dd = $this->properties['dropdowndata'];
		
		$where = $this->properties['where'];
				
		$module = $this->properties['module'];
		$use_view = $this->properties['use_view'];
		$buttons = $this->properties['buttons'];
		
		if( $this->properties['multi_table'] ) {
			$sql = "SELECT GROUP_CONCAT({$this->name}) FROM {$this->properties['multi_table']} WHERE {$this->properties['parent_field']} = '{$p->edit_key}'";
			$value = $this->value = $this->db->get_first($sql);
		}
		else {
			$value = strlen($this->value) > 0 ? $this->value : $this->properties['default'];
		}
		
		list( $name , $table , $value_field , $text_field , $sort ) = $dd;
		
		if(!is_array($text_field))
		{
			$text_field = array($text_field);
		}
		
		$_where = strlen($where) ? "$where" : '';
		
		if($use_view)
		{
			$c = $p->load->controller($module);
			$c->prepare_dml();
			
			//Remove limits
			$c->dml->no_limit();
			
			//Clear select fields
			$c->dml->clear_select();
				
			//Where clause need to be processed too
			$_where = preg_replace('@\{([^\{\}]*)\}@sie' , "\$c->get_field_from_alias('\${1}')" , $_where);

			$c->dml->where($_where);
		}
		
		$s = array();
		
		//Frozen
		if( $this->is_frozen() or $this->get_property('readonly'))
		{
			//Query database
			if($use_view)
			{
				$s[$value_field] = $c->get_field_from_alias($value_field);
				
				$c->dml->where("{$s[$value_field]}='$value'");
				foreach($text_field as $f)
				{
					$s[$f] = $c->get_field_from_alias($f);
				}
				$c->dml->select($s);
				$query = $c->dml->generate_query();	
			}
			else
			{
				$fields = implode(',' , $text_field);
				$query = "SELECT $value_field, $fields FROM $table WHERE $value_field = '$value'";
			}
			
			$result = $p->db->query($query);
			
			//Start generating the select tag
			if (mysqli_num_rows($result)) 
			{
				$r = mysqli_fetch_assoc($result);
				$texts = array();
				foreach($text_field as $field)
				{
					$texts[] = $r[$field];
				}
				$text = implode(' -- ' , $texts);
			}
			
			if($this->get_property('readonly'))
			{
				$text .= " <input type=\"hidden\" name=\"$name\" value=\"$value\" />";
			}
			
			return $text;
		}
		
		//Not Frozen
		$orderby = (strlen($sort) > 0) ? "ORDER BY $sort" : '';
		
		if($use_view)
		{
			$s[$value_field] = $c->get_field_from_alias($value_field);
			foreach($text_field as $f)
			{
				$s[$f] = $c->get_field_from_alias($f);
			}
			$c->dml->select($s);
			
			if(strlen($sort))
			{
				$c->dml->set_order_by($sort);
			}
			
			$query = $c->dml->generate_query();	

		}
		else
		{
			$fields = implode(',' , $text_field);
			//$fields = "CONCAT(".implode(', ' , $text_field).") AS option_text";
			
			//Additional where 
			$_where = strlen($where) ? "WHERE $where" : '';
			
			$query = "SELECT $value_field, $fields FROM $table $_where $orderby";
		}
		// echo $query;
		$result = $p->db->query($query);
		
		if($this->properties['ajax']) $class = "multi_checkbox ajax";
		else $class = "multi_checkbox";
		$output .= "<table class=\"$class\" {$this->properties['properties']}>";
		
		//Start generating the select tag
		if (mysqli_num_rows($result)) 
		{
			if($value && !is_array($value)){
				$value = explode(',', $value);
			}
			//Now database values
			while ($r = mysqli_fetch_assoc($result)) 
			{
				$texts = array();
				
				foreach($text_field as $field)
				{
					$texts[] = $r[$field];
				}
				
				$text = implode(' -- ' , $texts);
				//$text = $r['option_text'];
				$checked = in_array($r[$value_field], $value) ? 'checked' : '';
				$output .= "<tr><td><input type=\"checkbox\" name=\"{$this->name}[]\" value=\"{$r[$value_field]}\" $checked> $text</td></tr>\n";
			
			}
		}
		
		//If control is not disabled then draw the redraw and details button
		if(!$this->is_disabled)
		{
			if(strlen($module) > 0 and in_array('add' , $buttons))
			{
				//The Add Link
				$output .= "<td style=\"width:38px;\"><a href=\"$module/add\" target=\"_blank\" class=\"button greenbutton\">Add</a></td>";
			}
			
			if(in_array('refresh' , $buttons))
			{
				//The redraw button
				$output .= "<td style=\"width:50px;\">";
				$output .= "<a class=\"button refreshbutton\" onclick=\"redraw(this)\" data-control=\"{$this->name}\" data-class=\"{$p->class_name}\" >Refresh</a>";
				$output .= "</td>";
			}
			
			if( strlen($module) > 0 and in_array('details' , $buttons) )
			{
				//The details button
				$output .= "<td style=\"width:50px;\">";
				$output .= "<a type=\"button\" class=\"button\" onclick=\"info_box('$module' ,'{$this->name}')\" >Details</a>";
				$output .= "</td>";
			}
		}
		
		$output .= "</tr></table>";
		
		//Return the final output
		return $output;
	}
	
	function write_frozen()
	{
	}
	
	/* Save to DB */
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
		//$mi_fields = $this->properties['multi_fields'];

		if( $this->properties['concat_values'] ) {
			$value = implode(',', array_map("trim", $this->value));

			$this->db->update_record($table, array($this->name => $value), "$parent_field = $parent_key_value");
		}
		else {
		
			$sql = "DELETE FROM $table WHERE $parent_field = $parent_key_value";
			$this->db->query($sql);
			
			foreach($this->value as $value) {
				$data_set[] = array($parent_key_value, $value);
			}
			
			$this->db->insert_many($table, $data_set, array($parent_field, $field));
		
		}
		
		return;

		//die();
		/*if( count($this->_controls) == 0 )
		{
			return true;
		}*/
		
		/*$names = array_keys($mi_fields);
		$value = $this->value;
		$data_set = array();
		die();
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
		}*/
		
		//Delete entries marked for deletion
		/*$to_delete = array();
		
		foreach($value as $c => $row)
		{
			$row['_delete_row_'] == 'yes' ? ($to_delete[] = $row['id']) : '';
		}
		
		if(count($to_delete))
		{
			$c = count($to_delete);
			$tod = implode(',' , $to_delete);
			if($this->parent->db->query( "DELETE FROM $table WHERE id IN($tod)"))
			{
				flash_message('info' , "$c rows deleted for $label");
			}
			else
			{
				flash_message('error' , "$c rows could not be deleted");
			}
		}*/
		
	}
}

//End of input control class , oh , its a big one
