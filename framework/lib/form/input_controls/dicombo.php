<?php
/**
	Viraat Form Framework
	Input Control Class
	Represents an Input Control
	
	Draw and Read from an Dicombo Input Control
*/
include_once('basic_control.php');

class dicombo_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
		
		$this->properties['width'] = 'full';
	}
	
	function write()
	{
		$p = $this->parent;
		
		$name = $this->name;
		
		//Drop down data
		$select = $this->get_property('select');
		$filter = $this->properties['filter'];
		
		$value = strlen($this->value) >0 ? $this->value : $this->properties['default'];
		
		list( $table , $value_field , $text_field , $sort , $mirror ) = $select;
		list( $f_field , $f_table , $f_value , $f_text , $f_sort ) = $filter;
		$f_label = $this->get_property('f_label');
		
		if(strlen($this->value))
		{
			$filter_value = $p->db->get_first("SELECT $f_field FROM $table WHERE $value_field = {$this->value}");
			$where = " WHERE $f_field = '$filter_value'";
		}
		
		$text_field = to_array($text_field);
		$f_text = to_array($f_text);
		
		//Prepare filter dropdown
		
		$fs = implode(',' , $f_text);
		$query = "SELECT $f_value, $fs FROM $f_table";
				
		$result = $p->db->query($query);
				
		$fd = "<select name=\"{$f_field}\" id=\"{$f_field}\" onchange=\"dicombo_load(this)\" data-control=\"$name\" data-class=\"{$p->class_name}\" >";
		
		//Start generating the select tag
		if (mysqli_num_rows($result)) 
		{
			//Now database values
			while ($r = mysqli_fetch_assoc($result)) 
			{
				$texts = array();
				foreach($f_text as $field)
				{
					$texts[] = $r[$field];
				}
				$text = implode(' -- ' , $texts);
				
				$selected = ($r[$value_field] == $filter_value) ? 'selected="selected"' : '';
				$fd .= "<option value=\"{$r[$f_value]}\" $selected>$text</option>";
			}
		}
		$fd .= "</select>";
		
		if(!strlen($this->value))
		{
			mysqli_data_seek($result , 0);
			$r = mysqli_fetch_assoc($result);
			$filter_value = $r[$f_value];
			$where = " WHERE $f_field = '$filter_value'";
			
		}
		
		$s1 .= "<select name=\"{$this->name}\" id=\"{$this->name}\" {$this->disabled} onchange=\"update_mirror('{$this->name}');\">";
		
		$s1 .= $this->get_selector_select($filter_value);
		
		$s1 .= "</select>";
		
		$output .= "<table class=\"drop_down\"><tr>";
		$output .= "<td style=\"width:auto;\">$f_label : $fd : $s1 : <span id=\"{$this->name}_mirror\"></span></td>\n";
		//$output .= "<td style=\"width:50%;\">$s1</td>\n";
		
		//If control is not disabled then draw the redraw and details button
		if(!$this->is_disabled)
		{
			//The redraw button
			$output .= "<td style=\"width:50px;\">";
			$output .= "<input type=\"button\" value=\"Refresh\" onclick=\"redraw(this)\" data-control=\"$name\" data-class=\"{$p->class_name}\" style=\"width:100%;\" />";
			$output .= "</td>";
		}
		
		$output .= "</tr></table>";
		
		//Return the final output
		return $output;
	}
	
	/**
		Get the select tag html of the filter dropdown
	*/
	function get_selector_select($filter_value)
	{
		$p = $this->parent;
		$field = $this->name;
		
		//The main table value , e.g. selected city if any
		$value = strlen($this->value) >0 ? $this->value : $this->properties['default'];
		
		//The main table data ,  e.g. city
		$select = $this->get_property('select');
		
		//The filter table data ,  e.g. state
		$filter = $this->get_property('filter');
		
		$use_view = $this->get_property('use_view');
		$module = $this->properties['module'];
		
		list( $table , $value_field , $text_field , $sort ) = $select;
		list( $f_field , $f_table , $f_value , $f_text , $f_sort ) = $filter;
		
		$mirror = $select['mirror'];
		
		$text_field = to_array($text_field);
		
		if($use_view)
		{
			$c = $p->load->controller($module);
			$c->prepare_dml();
			
			//Remove limits
			$c->dml->no_limit();
			
			//Clear select fields
			$c->dml->clear_select();
		}
		
		if($use_view)
		{
			$s = array();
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
			$where = "WHERE $f_field = '$filter_value'";
			$orderby = (strlen($sort) > 0) ? "ORDER BY $sort" : '';
			
			$fields = implode(',' , $text_field);
			$fields = strlen($mirror) ? $fields.", $mirror" : $fields;
			$query = "SELECT $value_field, $fields FROM $table $where $orderby";
		}
		
		$result = $this->db->query($query);
				
		if(!$result)
		{
			flash_message('error' , "Dicombo : {$this->name} query failed");
			flash_message('error' , "Database error : ".$p->db->error_message());
			flash_message('info' , "Query was : ".$p->db->error_query());
		}
				
		$s1 = '';
		
		//Start generating the select tag
		if (mysqli_num_rows($result)) 
		{
			//Now database values
			while ($r = mysqli_fetch_assoc($result)) 
			{
				$texts = array();
				foreach($text_field as $field)
				{
					$texts[] = $r[$field];
				}
				$text = implode(' -- ' , $texts);
				
				$selected = ($r[$value_field] == $value) ? 'selected="selected"' : '';
				$s1 .= "<option value=\"{$r[$value_field]}\" $selected data-mirror=\"{$r[$mirror]}\">$text</option>";
			}
		}
		
		return $s1;
	}
	
	function dicombo_load()
	{
		$filter_value = G('filter');
		echo $this->get_selector_select($filter_value);
	}
}

//End of input control class , oh , its a big one
