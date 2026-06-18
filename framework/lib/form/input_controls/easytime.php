<?php
/**
	Viraat Form Framework
	Input Control Class
	Represents an Input Control
	
	Draw and Read from an Drop Down control
	Html select tag :)
*/
include_once('basic_control.php');

class easytime_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
	}
	
	/**
		Method to draw the control on the form page
	*/
	function write()
	{
		$p = $this->parent;
		
		$data_set = $this->get_data_set();
		
		$value = strlen($this->value) > 0 ? $this->value : $this->properties['default'];
		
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
		
		$onchange = $this->get_property('onchange');
		$onchange_ = strlen($onchange)>0 ? "onchange=\"dropdown_callback(this)\" data-callback=\"{$this->class_name}/$onchange\"" : '';		
		
		$output .= "<table class=\"drop_down\"><tr><td>";
		$output .= "<select name=\"{$this->name}\" id=\"{$this->name}\" style=\"width:99%;\" {$this->disable_text} $onchange_ >";
		
		//Start generating the select tag
		if (count($data_set)) 
		{
			//First value
			if($this->properties['has_first'])
			{
				$output .= "<option value=\"{$this->properties['first_value']}\">Select</option>";
			}
			//Now database values
			foreach($data_set as $k => $v)
			{
				$selected = ($k == $value) ? 'selected="selected"' : '';
				$output .= "<option value=\"{$k}\" $selected>$v</option>";
			
			}
		}
		$output .= "</select>";
		
		$output .= "</td>\n";
		
		$output .= "</tr></table>";
		
		//Return the final output
		return $output;
	}
	
	function get_data_set()
	{
		$data_set = array();
		
		$mins = array(0,15,30,45);
		
		for($i = 0; $i <= 23 ; $i++ )
		{
			foreach($mins as $min)
			{
				$val = vsprintf("%02d:%02d:00", array($i , $min));
				if($this->get_property('hour_format') == '24')
				{
					$data_set[$val] = date("H:i", strtotime($val));
				}
				else
				{
					$data_set[$val] = date("h:i A", strtotime($val));
				}
			}
		}
		
		return $data_set;
	}
}

//End of input control class , oh , its a big one
