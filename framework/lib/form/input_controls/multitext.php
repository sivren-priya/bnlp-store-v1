<?php
/**
	Viraat Form Framework
	Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
*/
//include_once('basic_control.php');

class multitext_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
		
		$this->properties['width'] = 'full';
	}
	
	function write()
	{
		//Use the character set for sure UTF-8
		$value = he($this->value);
		
		$remarks = $this->properties['remarks'];
		
		$style = $this->get_style();
		$validations = $this->get_validation_string();
		
		//FROZEN mode
		if( $this->properties['frozen'] )
		{
			$value = nl2br($value);
			$output = $value;
		}
		
		//If DISABLED then echo as control which is disabled and must not be submittable
		else if( $this->is_disabled() )
		{
			$output = "<textarea name=\"{$this->name}\" id=\"{$this->name}\" disabled=\"disabled\" $style >$value</textarea>";
			$output = $this->print_standard_format($output);
		}
		
		//If READONLY then display as TEXT , but must be SUBMITTABLE
		else if( $this->properties['readonly'] )
		{
			$output = "<textarea name=\"{$this->name}\" id=\"{$this->name}\"  $style $es class=\"$validations\" readonly=\"readonly\" >$value</textarea>";
			$output = $this->print_standard_format($output);
		}
		
		//NORMAL control
		else
		{
			$es = $this->get_event_string();
			$output = "<textarea name=\"{$this->name}\" id=\"{$this->name}\"  $style $es class=\"$validations\" >$value</textarea>";
			$output = $this->print_standard_format($output);
		}
		
		return $output;
	}
	
	function get_style()
	{
		$style = $this->get_property('style');
		$style['width'] = !isset($style['width']) ? '99%' : $style['width'];
		$style['height'] = !isset($style['height']) ? '100px' : $style['height'];
		
		$str = '';
		foreach($style as $attr => $val)
		{
			$str .= "$attr:$val; ";
		}
		$style = 'style="'.$str.'"';
		
		return $style;
	}
}

//End of input control class , oh , its a big one
