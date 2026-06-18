<?php
/**
	Viraat Form Framework
	Date Input Control Class
	Represents an Date Input Control
	
	Draw and Read from an Date Input Control
*/
include_once('basic_control.php');

class datetime_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
		
		//Get the input format from global options
		$this->format = get_option('date_input_format' , '%d-%m-%Y');
	}
	/**
		Change from face value to db value
	*/
	function get_db_value()
	{
		$value = iso_date($this->value , $this->format);
		return $value;
	}
	
	/**
		Set db value means , value that is coming from db
	*/
	function set_db_value($dbval)
	{
		$this->value = feeddate($dbval , $this->format);
	}
	
	//Generate a date control for display
	function write()
	{
		$value = htmlentities($this->value , ENT_QUOTES);
		
		$remarks = $this->properties['remarks'];
		
		$format = get_format_hint($this->format);
		
		$jquery_format = str_replace('yy' , 'y' , $format);
		
		$place_holder = "placeholder=\"$format\"";
		
		$id = $this->get_id();
		
		$es = $this->get_event_string();
		$validations = $this->get_validation_string();
		
		if($this->tooltip_enabled())
		{
			$tooltip = $this->get_tooltip();
		}
		
		//If FROZEN then just echo the value as PLAIN TEXT , and not SUBMITTABLE
		if( $this->is_frozen() )
		{
			$output = showdate($this->get_db_value());
		}
		
		//If DISABLED then echo as control which is disabled and must not be submittable
		else if( $this->is_disabled() )
		{
			//$output .=  "<input type=\"text\" name=\"$name\" value=\"$value\" class=\" super_width $css_class\" style=\"width:100%\" disabled=\"disabled\" $es $props> $remarks";
		}
		
		//If READONLY then display as TEXT , but must be SUBMITTABLE
		else if( $this->properties['readonly'] )
		{
			//$output .= $value." <input type=\"hidden\" name=\"$name\" value=\"$value\" readonly=\"readonly\" $props> $remarks";
		}
		
		//Echo a proper control
		else
		{
			$output .=  "<table class=\"control_grid\"><tr>";
			
			//PREFIX
			if( ($prefix = $this->get_property('prefix')) )
			{
				$output .= "<td style=\"width:18px; padding-left:5px;\" valign=\"center\">$prefix</td>";
			}
			
			//INPUT ELEMENT
			$output .= "<td><input type=\"text\" name=\"{$this->name}\" value=\"$value\" class=\"$validations datepicker\" autocomplete=\"off\" data-format=\"$jquery_format\" $place_holder id=\"$id\" $es /></td>";
			
			//SUFFIX
			if( ($suffix = $this->get_property('suffix')) )
			{
				$output .= "<td style=\"width:18px; padding-left:5px;\" valign=\"center\">$suffix</td>";
			}
			
			//TOOLTIP
			if($tooltip)
			{
				$output .= "<td style=\"width:18px; padding-left:5px;\" valign=\"center\"><div class=\"tooltip_holder\"><span class=\"tooltip_tick\">?</span><span class=\"tooltip_text\">$tooltip</span></div></td>";
			}
			
			//REMARKS
			$output .= "</tr></table> $remarks";
		}
		
		return $output;
	}
}

//End of input control class , oh , its a big one
