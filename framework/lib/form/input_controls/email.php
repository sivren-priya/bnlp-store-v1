<?php
/**
	Viraat Form Framework
	
	Email Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
*/

class email_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
	}
	
	function write()
	{
		//Use the character set for sure UTF-8
		$value = htmlentities($this->value , ENT_QUOTES , CHARSET);
		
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
		
		$output .= (isset($this->properties['custom_html_before'])) ? $this->properties['custom_html_before'] : '';
		
		//If FROZEN then just echo the value as PLAIN TEXT , and not SUBMITTABLE
		if( $this->is_frozen() )
		{
			$value = "<a onclick=\"open_email_form('$value');\">$value</a>";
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
			$output .=  "<input type=\"text\" name=\"$name\" value=\"$value\" class=\"$css_class\" style=\"width:100%\" readonly=\"readonly\" $es $props> $remarks";
		}
		
		//Echo a proper control
		else
		{
			$output = "<input type=\"text\" name=\"$name\" value=\"$value\" class=\"$validations $css_class\" style=\"width:100%\" $place_holder $es $props id=\"$id\">";
			$output = $this->print_standard_format($output);
		}
				
		return $output;
	}
}

//End of input control class