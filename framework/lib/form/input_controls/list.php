<?php
/**
	Viraat Form Framework
	Input Control Class
	Represents an Input Control
	
	Draw and Read from an Drop Down control
	Html select tag :)
*/
//include_once('basic_control.php');

class list_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
	}
	
	/**
		@brief
		Method to draw the control on the form page
	*/
	function write()
	{
		$p = $this->parent;
		
		$data_set = $this->properties['data_set'];
		
		$validations = $this->get_validation_string();
		
		$value = $this->get_value();
		
		$name = $this->name;
		
		//Frozen
		if( $this->is_frozen() or $this->get_property('readonly'))
		{
			$value = $this->value;
			
			if (count($data_set))
			{
				$text = $data_set[$value];
			}
			if($this->get_property('readonly'))
			{
				$text .= " <input type=\"hidden\" name=\"$name\" value=\"$value\" />";
			}
			
			return $text;
		}
		
		$es = $this->get_event_string();
		
		$mode = $this->properties['mode'];
		
		//If FROZEN then just echo the value as PLAIN TEXT , and not SUBMITTABLE
		if( $this->is_frozen() )
		{
			$output .= $value . $remarks;
		}
		
		//If DISABLED then echo as control which is disabled and must not be submittable
		else if( $this->is_disabled() )
		{
			$output .=  "<input type=\"text\" name=\"$name\" value=\"$_v\" class=\"$css_class\" style=\"width:100%\" disabled=\"disabled\" $es $props> $remarks";
		}
		
		//If READONLY then display as TEXT , but must be SUBMITTABLE
		else if( $this->properties['readonly'] )
		{
			$output = "<input type=\"text\" name=\"$name\" value=\"$_v\" class=\"$css_class\" style=\"width:100%\" readonly=\"readonly\" $es $props>";
			$output = $this->print_standard_format($output);
		}
		
		//Normal control
		else
		{
			//Normal select tag list
			if($mode == ''  or $mode == 'dropdown')
			{
				$output .= "<select name=\"{$this->name}\" id=\"{$this->name}\" class=\"$validations\" style=\"width:99%;\" {$this->disable_text} $es >";
				
				//Start generating the select tag
				if (count($data_set)) 
				{
					//First value empty
					$output .= "<option value=''>Select</option>";
					
					//Now database values
					foreach($data_set as $k => $v)
					{
						if (trim($v) === '') continue;
						$selected = ($k == $value) ? 'selected="selected"' : '';
						$output .= "<option value=\"{$k}\" $selected>$v</option>";
					}
				}
				$output .= "</select>";
			}
			
			//Checkbox based list
			else if($mode == 'checkbox')
			{
				$value = explode(',' , $value);
				
				//Start generating the select tag
				if (count($data_set)) 
				{
					//Now database values
					foreach($data_set as $k => $v)
					{
						$selected = ( in_array($k , $value) ) ? 'checked="checked"' : '';
						$output .= "<input type=\"checkbox\" name=\"{$name}[]\" value=\"$k\" $selected > $v<br />";
					}
				}
			}
			
			//Ready for table
			$output = $this->print_standard_format($output);
		}
		
		//Return the final output
		return $output;
	}
	
	/**
		@brief
		Get the db storable value
	*/
	function get_db_value()
	{
		$mode = $this->properties['mode'];
		
		if($mode == ''  or $mode == 'dropdown')
		{
			return $this->value;
		}
		else if($mode == 'checkbox')
		{
			return implode(',' , $this->value);
		}
	}
}

//End of input control class , oh , its a big one
