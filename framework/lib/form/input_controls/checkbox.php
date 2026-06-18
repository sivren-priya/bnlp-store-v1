<?php
/**
	Viraat Form Framework
	Checkbox Control Class
	Represents an Checkbox Input Control
	
	Draw and Read from an Input Control
*/
//include_once('basic_control.php');

class checkbox_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
	}
	
	function write()
	{
		$checked = '';
		
		$remarks = $this->get_remarks();
		
		if(!$this->is_frozen())
		{
			if($this->value == '1')
			{
				$checked = 'checked="checked"';
			}
			
			$output .=  "<input type=\"checkbox\" $checked name=\"{$this->name}\" value=\"1\" /> <br /> $remarks";
		}
		else
		{
			//IF value is numeric 1 then output should be Yes
			if($this->value == '1')
			{
				$output = 'Yes';
			}
			else
			{
				$output = '-';
			}
		}
		return $output;
	}

}

//End of input control class , oh , its a big one