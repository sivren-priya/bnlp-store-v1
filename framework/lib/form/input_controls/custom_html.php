<?php
/**
	Viraat Form Framework
	
	Text Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
*/
//include_once('basic_control.php');
// (2015------) Added By Ryan
// (2016-02-04) Updated By Ryan
class custom_html_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
	}
	
	function write()
	{
		if(!$this->is_frozen())
		{
			$output = $this->properties['content'];
		}
		else 
		{
			$output = $this->value;
		}
				
		return $output;
	}

}

//End of input control class , oh , its a big one
