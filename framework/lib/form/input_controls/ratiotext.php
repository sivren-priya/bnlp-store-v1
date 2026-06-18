<?php
/**
	Viraat Form Framework
	
	Ratio Text Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
*/
include_once('basic_control.php');

class ratiotext_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
	}
	
	function write()
	{
		$ratio = $this->properties['ratio'];
		$input_labels = $this->properties['input_labels'];
		$round_off = $this->properties['round_off'];

		$value = htmlentities($this->value , ENT_QUOTES);
		$converted_value = $value*$ratio;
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
			$output = $value;
		}
		//If frozen then just echo the value as plain text
		else if( $this->properties['readonly'] )
		{
			$output = $value." <input type=\"hidden\" name=\"{$this->name}\" id=\"{$this->name}\" value=\"$value\" {$this->disable_text} $place_holder /> $remark";
		}
		//Echo a proper control
		else
		{
			foreach($input_labels as $k=>$il)
			{
				if(!$il['ratio'])
				{
					 $ratio = "1";
					 $ratioclass = "setratio";
				}
				else
				{
					$ratio = $il['ratio'];
					$ratioclass = "";
				}
				$inputs[] = "<input type=\"text\" name=\"{$this->name}_$k\" id=\"{$this->name}_$k\" value=\"$value\" class=\"$vclass $ratioclass ratiotext\" style=\"width: auto;\"{$this->disable_text} $place_holder data-ratio=\"$ratio\" data-roundoff=\"{$il['round_off']}\"/> {$k}";
			}
			$inputs = implode(" = </td><td>", $inputs);
			$output = "<table style=\"width: 100%; white-space: nowrap; border: 0 none;\"><tr><td>$inputs</td></tr></table>";
		}
		
		return $output;
	}

}

//End of input control class , oh , its a big one
