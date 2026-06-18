<?php
/**
	Viraat Form Framework
	Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
*/
include_once('basic_control.php');

class html_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
		$this->properties['width'] = 'full';
	}
	
	function write()
	{
		$value = htmlentities($this->value , ENT_QUOTES, 'UTF-8');
		
		$style = $this->get_style();
		
		if( $this->properties['frozen'] )
		{
			$value = nl2br($value);
			$output = $value;
		}
		else
		{
			$output = "<textarea name=\"{$this->name}\" $style class=\"html-editor\" {$this->disable_text} >$value</textarea>\n";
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

//End of html_control class
