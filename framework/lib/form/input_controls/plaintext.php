<?php

/**
	Viraat Form Framework
	
	Text Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
*/

class plaintext_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
	}
	
	function write()
	{
		$value = $this->value;
		
		if(!$value) 
		{
			$value = $this->properties['value'];
		}
		
		if(!$this->properties['no_html_entities']) 
		{
			$value = htmlentities($value , ENT_QUOTES , CHARSET);
		}
		
		$output .= $value;
				
		return $output;
	}

}

//End of input control class , oh , its a big one
