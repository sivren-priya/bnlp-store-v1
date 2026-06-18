<?php
/**
	@class multiselect
	
	@brief
	multiselect type input control
	
	@details
	This control allows selection of multiple atomic values.
	This has multiple modes 
	1. Multiple checkboxes
	2. multiselect select tag
	3. Left right transfer interface
	
	Viraat Form Framework
	
	Text Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
*/

class multiselect_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
		
		$this->properties['width'] = 'full';
	}
	
	function get_data_set()
	{
		if($data_source == 'database')
		{
		}
		else
		{
			$data_set = $this->properties['data_set'];
		}
		
		return $data_set;
	}
	
	function write()
	{
		//Value will be an array
		$value = $this->value;
		$data_source = $this->properties['data_source'];
		
		//Get the data set
		$data_set = $this->get_data_set();
				
		$mode = $this->properties['mode'];
		
		$remarks = $this->get_remarks();
		
		$css_class = $this->properties['css_class'];
		
		$p = $this->properties['placeholder'];
		if(strlen($p))
		{
			$place_holder = "placeholder=\"$p\"";
		}
		
		// Properties
		if($this->properties['properties']) 
		{
			$props = '';
			foreach($this->properties['properties'] as $key => $val) 
			{
				$props .= "$key=\"$val\"";
			}
		}
		
		$validations = $this->get_validation_string();
		$es = $this->get_event_string();
		
		$name = $this->name;
		$id = $this->get_id();
		
		//If FROZEN then just echo the value as PLAIN TEXT , and not SUBMITTABLE
		if( $this->is_frozen() )
		{
			$output .= $value . $remarks;
		}
		
		//If DISABLED then echo as control which is disabled and must not be submittable
		else if( $this->is_disabled() )
		{
			$output .=  "<input type=\"text\" name=\"$name\" value=\"$value\" class=\"$css_class\" style=\"width:100%\" disabled=\"disabled\" $es $props> $remarks";
		}
		
		//If READONLY then display as TEXT , but must be SUBMITTABLE
		else if( $this->properties['readonly'] )
		{
			$output = "<input type=\"text\" name=\"$name\" value=\"$value\" class=\"$css_class\" style=\"width:100%\" readonly=\"readonly\" $es $props>";
		}
		
		//Echo a proper control
		else
		{
			//$output = "<input type=\"text\" name=\"$name\" value=\"$value\" class=\"$validations $css_class\" style=\"width:100%\" $place_holder $es $props id=\"$id\">";
			$k = '
				<a onclick="$(this).parent().find(\'ul li input[type=checkbox]\').attr(\'checked\' , \'checked\');">All</a> | 
				<a onclick="$(this).parent().find(\'ul li input[type=checkbox]\').removeAttr(\'checked\');">None</a>
			';
			$k .= '<ul>';
			foreach($data_set as $key => $val)
			{
				$checked = '';
				if($value[$key] == 1)
				{
					$checked = 'checked="checked"';	
				}
				$k .= "
				<li style=\"float:left; min-width:150px;\"><input type=\"checkbox\" name=\"{$name}[$key]\" value=\"1\" $checked id=\"{$id}_{$key}\" /> 
				<label style=\"font-weight:normal;\" for=\"{$id}_{$key}\">$val</label> 
				</li>";
			}
			$k .= '</ul>';
			
			$output = $k;
		}
		
		$output = $this->print_standard_format($output);	
		
		return $output;
	}
	
	/**
		@brief
		Serialized string of array
	*/
	function get_db_value()
	{
		$value = $this->value;
		$value = serialize($value);
		
		return $value;
	}
	
	/**
		@brief
		Set the value using a db value
		
		@details
		unserialize the string , thats it!!
	*/
	function set_db_value($value)
	{
		if($value = unserialize($value))
		{
			$this->value = $value;
		}
		else
		{
			$this->value = array();
		}
	}
}

//End of input control class , oh , its a big one
