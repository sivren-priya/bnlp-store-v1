<?php
/**
	Viraat Form Framework
	
	Text Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
*/

class hidden_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
	}
	
	function write()
	{
		$value = $this->get_value();
		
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
		
		///validation rules
		$validations = $this->get_validation_string();
		
		///events
		$es = $this->get_event_string();
		
		$name = $this->name;
		$id = $this->get_id();
		
		//$output .= (isset($this->properties['custom_html_before'])) ? $this->properties['custom_html_before'] : '';
		
		$_v = he($value);
		
		$style_str = $this->css_style();
		
		//If FROZEN then just echo the value as PLAIN TEXT , and not SUBMITTABLE
		if( $this->is_frozen() )
		{
			$output .= $value . $remarks;
		}
		
		//If DISABLED then echo as control which is disabled and must not be submittable
		else if( $this->is_disabled() )
		{
			$output .=  "<input type=\"hidden\" name=\"$name\" value=\"$_v\" class=\"$css_class\" $style_str disabled=\"disabled\" $es $props> $remarks";
		}
		
		//If READONLY then display as TEXT , but must be SUBMITTABLE
		else if( $this->properties['readonly'] )
		{
			$output = "<input type=\"hidden\" name=\"$name\" value=\"$_v\" class=\"$css_class\" $style_str readonly=\"readonly\" $es $props>";
			//$output = $this->print_standard_format($output);
		}
		
		//Echo a proper control
		else
		{
			$output = "<input type=\"hidden\" name=\"$name\" value=\"$_v\" class=\"$validations $css_class\" $style_str $place_holder $es $props id=\"$id\">";
			//$output = $this->print_standard_format($output);
		}
				
		return $output;
	}
	
	/**
		@brief
		Get the css style attribute for input text
	*/
	function css_style()
	{
		$css_style = array(
			'width' => '100%' ,
		);
		
		if(isset($this->properties['css_style']))
		{
			foreach($this->properties['css_style'] as $s => $v)
			{
				$css_style[$s] = $v;
			}
		}
		
		$style_str = '';
		
		foreach($css_style as $s => $v)
		{
			$style_str .= " $s:$v; ";
		}
		
		$style_str = 'style="' . $style_str . '"';
		
		return $style_str;
	}
}

//End of input control class , oh , its a big one
