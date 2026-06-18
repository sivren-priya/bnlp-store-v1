<?php
/**
	@class numeric_control
	
	@details
	Viraat Form Framework
	
	Text Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
	
	@author Prasshhant Pugalia
*/
//include_once('basic_control.php');

class pincode_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
	}
	
	/**
		@author Prasshhant Pugalia
	*/
	function write()
	{
		$value = htmlentities($this->value , ENT_QUOTES);
		$remarks = $this->properties['remarks'];
		
		//$buttons = $this->properties['buttons'];
		
		//Now check the value against the rules
		//$rules = $this->properties['rules'];
		//$rules = explode('|' , $rules);
		
		/*
			Monetary/Currency field yes/no
		*/
		if($this->properties['monetary'] == true)
		{
			$monetary = 'monetary';
		}
		
		$validations = $this->get_validation_string();
		$id = $this->get_id();
		
		$es = $this->get_event_string();
		
		//If FROZEN then just echo the value as PLAIN TEXT , and not SUBMITTABLE
		if( $this->is_frozen() )
		{
			$output = $value;
		}
		
		//If DISABLED then echo as control which is disabled and must not be submittable
		else if( $this->is_disabled() )
		{
			//$output .=  "<input type=\"text\" name=\"$name\" value=\"$value\" class=\"\" style=\"width:100%\" disabled=\"disabled\" $es $props>";
			
			//Hint text , where the input will appear as 45,54,624.24
			$output = "<input type=\"text\" name=\"_hint_{$this->name}\" maxlength=\"6\"  onkeypress=\"return IsNumeric(event);\" class=\"$validations numeric\" value=\"$value\" autocomplete=\"off\" id=\"$id\" disabled=\"disabled\" style=\"width:100%;\" />";
			
			//Actual input which will contain the real value
			$output .= "<input type=\"hidden\" name=\"{$this->name}\"    class=\"$vclass\"  class=\"$vclass value_holder\" value=\"$value\" />";
			
			//Print in standard format :)
			$output = $this->print_standard_format($output);
		}
		
		//If READONLY then display as TEXT , but must be SUBMITTABLE
		else if( $this->properties['readonly'] )
		{
			//Hint text , where the input will appear as 45,54,624.24
			$output = "<input type=\"text\" name=\"_hint_{$this->name}\" maxlength=\"6\"  onkeypress=\"return IsNumeric(event);\"  class=\"$validations numeric\" value=\"$value\" autocomplete=\"off\" id=\"$id\" readonly=\"readonly\" style=\"width:100%;\" />";
			
			//Actual input which will contain the real value
			$output .= "<input type=\"hidden\" name=\"{$this->name}\"  class=\"$vclass\" value=\"$value\" />";
			
			//$output .= $remarks;
			//Print in standard format :)
			$output = $this->print_standard_format($output);
		}
		
		//Echo a proper control
		else
		{
			//Hint text , where the input will appear as 45,54,624.24
			$output = "<input type=\"text\" name=\"_hint_{$this->name}\"  maxlength=\"6\" onkeypress=\"return IsNumeric(event);\"  class=\"$validations numeric\" value=\"$value\" autocomplete=\"off\" id=\"$id\" style=\"width:100%;\" />";
			
			//Actual input which will contain the real value
			$output .= "<input type=\"hidden\" name=\"{$this->name}\"  class=\"$vclass\" value=\"$value\"/>";
			
			//Print in standard format :)
			$output = $this->print_standard_format($output);
		}
		return $output;
	}
	
	/**
		@brief
		Some additional default validations to check if its a number only
		
		@author Prasshhant Pugalia
	*/
	function validate()
	{
		//Get the value
		$value = $this->value;
		$label = $this->properties['label'];
		
		if(!is_numeric($value) and strlen($value) > 0)
		{
			$error = "$label - Should be valid 6 digit numeric value";
			$this->set_validation_error($error);
			
			return false;
		}
		
		//Default validation
		return parent::validate();
	}

}

//End of numeric input control class