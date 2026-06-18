<?php
/**
	Viraat Form Framework
	
	Text Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
*/
//include_once('basic_control.php');

class text_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
	}
	
	function write()
	{
		$value = htmlentities($this->value , ENT_QUOTES , CHARSET);
		$remark = $this->properties['remark'];
		
		$p = $this->properties['placeholder'];
		if(strlen($p))
		{
			$place_holder = "placeholder=\"$p\"";
		}
		
		//Now check the value against the rules
		$rules = $this->properties['rules'];
		$rules = explode('|' , $rules);
		
		if(in_array('required' , $rules))
		{
			$vclass = 'required';
		}
		
		//If frozen then just echo the value as plain text
		if( $this->is_frozen() )
		{
			$output .= $value;
		}
		//If frozen then just echo the value as plain text
		else if( $this->properties['readonly'] )
		{
			$output .= $value." <input type=\"hidden\" name=\"{$this->name}\"  value=\"$value\" {$this->disable_text} $place_holder /> $remark";
		}
		//Echo a proper control
		else
		{
			$output .=  "<input type=\"text\" name=\"{$this->name}\" value=\"$value\" class=\"$vclass super_width\" style=\"width:100%\" {$this->disable_text} $place_holder /> $remark";
		}
				
		return $output;
	}

}

//End of input control class , oh , its a big one
