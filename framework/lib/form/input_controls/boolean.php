<?php
/**
	@class boolean_control
	
	@brief
	Input Control class of "boolean" type
	
	@details
	This input control will echo 2 radio boxes , one Yes and another No
	
	@author Prasshhant Pugalia
*/

class boolean_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
	}
	
	/**
		@details
		The write function has been overridden. so please enjoy!!
				
		@author Prasshhant Pugalia
				
		@return The output html in a variable
	*/
	function write()
	{
		$name = $this->name;
		
		$value = isset($this->value) ? $this->value : $this->properties['default'];
		
		//FROZEN display
		if($this->properties['frozen'])
		{
			$output = ($value == 1) ? 'Yes' : 'No';
		}
		
		//DISABLED display
		else if($this->is_disabled())
		{
			$output = ($value == 1) ? 'Yes' : 'No';
		}
		
		//Proper control
		else
		{
			//$output =  "<table class=\"control_grid\"><tr>";
			
			//CHECK YES OR NO
			if($value == 1)
			{
				$yes_checked = 'checked="checked"';
			}
			else
			{
				$no_checked = 'checked="checked"';
			}
			
			$output .= "<input type=\"radio\" name=\"$name\" value=\"1\" $yes_checked /> <span class=\"greentext\">Yes</span> <input type=\"radio\" name=\"$name\" value=\"0\" $no_checked {$this->disabled} /> <span class=\"redtext\">No</span>";
			
			$output = $this->print_standard_format($output);
		}
		
		return $output;
	}

}

//End of input control class