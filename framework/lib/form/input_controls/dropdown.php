<?php
/**
	Viraat Form Framework
	Input Control Class
	Represents an Input Control
	
	Draw and Read from an Drop Down control
	Html select tag :)
*/
//include_once('basic_control.php');

class dropdown_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
		
		//Some processing , set buttons property if not already defined
		$this->set_property('buttons' , array('refresh' , 'add' , 'details') , false);
		
		//lookup or direct import , set nature if not already defined
		$this->set_property('nature' , 'lookup' , false);
		
		$this->properties['lookup_table'] =  $this->properties['dropdowndata'][1];
		
		//Option tag value field
		$this->properties['lookup_key'] =  $this->properties['dropdowndata'][2];
		
		//Default lookup field is name , can be something else in specific cases , like code
		$this->set_property('lookup_field' , 'name' , false);
		
		//$this->set_property('label' , make_title(str_replace('_id' , '' , $name)) , false);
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
		
		$value = $this->get_value(); //strlen($this->value) >0 ? $this->value : $this->properties['default'];
		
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
				$text .= " <input type=\"hidden\" name=\"{$this->name}\" value=\"$value\" />";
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
		
		if($this->properties['nestedsets']){
				/*
				$query = "SELECT node.$value_field, CONCAT(REPEAT('- '), node.name) AS $fields " .
					"FROM $table node " .
					"JOIN $table parent " .
					"ON parent.$value_field = 1 " .
					"AND node.lft >= parent.lft " .
					"AND node.lft <= parent.rgt " .
					"ORDER BY node.lft, node.$sort";
					*/
				
				if($this->properties['alphabetical']) {
					$order_by = "ORDER BY node.$sort";
				}
				else {
					$order_by = "ORDER BY node.lft, node.$sort";
				}
				
				$query = "
					SELECT node.$value_field , CONCAT( REPEAT( '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;', (COUNT(parent.{$text_field[0]}) - 1) ), node.{$text_field[0]}) AS {$text_field[0]} , node.depth, node.lft
					FROM $table AS node
					JOIN $table AS parent ON node.lft BETWEEN parent.lft AND parent.rgt
					GROUP BY node.name
					$order_by
				";
				// echo $query;
		}
		
		/*
		SELECT CONCAT( REPEAT( '____', (COUNT(parent.name) - 1) ), node.name) AS name
FROM product_categories AS node,
product_categories AS parent
WHERE node.lft BETWEEN parent.lft AND parent.rgt
GROUP BY node.name
ORDER BY node.lft
		*/
		
		$result = $p->db->query($query);
		
		$es = $this->get_event_string();
		$validations = $this->get_validation_string();

		$output .= "<table class=\"drop_down control_grid\"><tr><td>";

		$disable_text = ($this->is_disabled()) ? 'disabled="disabled"' : '';

		$output .= "<select name=\"{$this->name}\" id=\"{$this->name}\" class=\"{$this->properties['css_class']} $validations\" style=\"width:100%;\" {$disable_text} $es {$this->properties['properties']} data-class=\"{$this->class_name}\">";
		
		//First value
		//if($this->properties['has_first'])
		//{
		$output .= "<option value=''>Select</option>";
		//}
		
		//Start generating the select tag
		if (mysqli_num_rows($result)) 
		{
			$depth = 0;
			$parent_name = array('');
			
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
				$selected = ($r[$value_field] == $value) ? 'selected="selected"' : '';
				
				//if($this->properties['include_parent_name']) {
				if( $this->properties['nestedsets'] ) {
				
					/*if($r['depth'] != 1) {
						$text = trim($text, '&nbsp;');
						
						if( $r['depth'] != 0 ) $text = ' > ' . $text;
					}
				
					if($depth != $r['depth']) {
						$depth = $r['depth'];
					}
					if( $r['depth'] != 0 ) $parent_name[$depth + 1] = str_repeat('&nbsp;', $depth * 6) . $parent_name[$depth] . ' ' . $text;
					//}*/
					
					//$output .= "<option data-lft=\"{$r['lft']}\" value=\"{$r[$value_field]}\" $selected>$parent_name[$depth] $text</option>";
					$output .= "<option data-lft=\"{$r['lft']}\" value=\"{$r[$value_field]}\" $selected>$text</option>";
				}
				else {
					$output .= "<option value=\"{$r[$value_field]}\" $selected>$text</option>";
				}
			
			}
		}
		$output .= "</select>";
		
		$output .= "</td>\n";
		
		//If control is not disabled then draw the redraw and details button
		if(!$this->is_disabled)
		{
			if(strlen($module) > 0 and in_array('add' , $buttons))
			{
				//The Add Link
				$output .= "<td style=\"width:36px;\"><input type=\"button\" onclick=\"dropdown_add( this , '$module' );\" value=\"Add\" class=\"dropdown_add\"></td>";
			}
			
			if(in_array('refresh' , $buttons))
			{
				//The redraw button
				$output .= "<td style=\"width:20px;\">";
				$output .= "<input type=\"button\" class=\"dropdown_add\" value=\"R\" title=\"Click here to refresh the list\" style=\"font-weight:bold;\">";
				$output .= "</td>";
			}
			
			if( strlen($module) > 0 and in_array('details' , $buttons) )
			{
				//The details button
				$output .= "<td style=\"width:20px;\">";
				$output .= "<input type=\"button\" class=\"dropdown_add\" value=\"D\" title=\"Click here to view details\" style=\"font-weight:bold;\" >";
				$output .= "</td>";
			}
		}
		
		$output .= "</tr></table>";
		
		//Return the final output
		return $output;
	}
	
	/**
		@brief
		Get the details of a particular entry
		
		@details
		To be used via input_gate function from a form
	*/
	function details()
	{
		$key_value = G('key_value');
		 
		$class = $this->properties['module'];
		list( $name , $table , $value_field , $text_field , $sort ) = $this->properties['dropdowndata'];
		
		$o = $this->parent->load->controller($class);
		
		echo $o->_details_table($key_value , $value_field);
	}
	
	/**
		Get value to be stored in database
		Just return the value , dont try to ->read() 
		Since we may have just set the value using set_db_value() and reading will read from page :) , smart boy, this happens in multientry
	*/
	/*
	function get_db_value()
	{
		if($this->properties['is_null'] == true and !strlen($this->value))
		{
			//special format
			return '__NULL__';
		}
		
		return $this->value;
	}
	*/
}

//End of input control class , oh , its a big one
