<?php
/**
	@class date_control
	
	@brief
	Date Input Control Class
	
	@details
	Viraat Form Framework
	Date Input Control Class
	Represents an Date Input Control
	
	Draw and Read from an Date Input Control
	
	@author Prasshhant Pugalia
*/

class date_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
		
		//Get the input format from global options
		$this->format = get_option('date_input_format' , '%d-%m-%Y');
	}
	
	/**
		Change from face value to db value
		@author Prasshhant Pugalia
	*/
	function get_db_value()
	{
		$value = iso_date($this->value , $this->format);
		return $value;
	}
	
	/**
		Set db value means , value that is coming from db
		@author Prasshhant Pugalia
	*/
	function set_db_value($dbval)
	{
		//Value is in non database format
		$this->value = feeddate($dbval , $this->format);
	}
	
	//Generate a date control for display
	function write()
	{
		$value = htmlentities($this->value , ENT_QUOTES);
		
		$remarks = $this->properties['remarks'];
		
		$format = get_format_hint($this->format);
		
		$jquery_format = str_replace('yy' , 'y' , $format);
		
		//$place_holder = "placeholder=\"$format\""; //placeholders cause issues when the inputs have to be dynamically changed or hidden, the placeholder remains visible unchanged and messes up visually with the dynamically inserted values
		
		$id = $this->get_id();
		
		$es = $this->get_event_string();
		$validations = $this->get_validation_string();
		
		//Date can be range
		if($this->properties['range'] === true)
		{
			$range = 'data-range="yes"';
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
			$output = showdate($this->get_db_value());
		}
		
		//If READONLY then display as TEXT , but must be SUBMITTABLE
		else if( $this->properties['readonly'] )
		{
			$output .= $value." <input type=\"hidden\" name=\"{$this->name}\" value=\"$value\" readonly=\"readonly\"> $remarks";
		}
		
		//Echo a proper control
		else
		{
			$output .= "<input type=\"text\" name=\"{$this->name}\" value=\"$value\" class=\"$validations datepicker\" $range autocomplete=\"off\" data-format=\"$jquery_format\" $place_holder id=\"$id\" $es />";
			
			$output = $this->print_standard_format($output);
		}
		
		return $output;
	}
}

//End of date input control class