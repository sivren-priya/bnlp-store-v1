<?php
/**
	@class ajaxfill_control
	
	@brief
	Input Control class of ajaxfill type
	
	@details
	
	@author Prasshhant Pugalia
*/

class ajaxfill_control extends basic_control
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
		if($this->properties['properties']) {
			$props = '';
			foreach($this->properties['properties'] as $key => $val) {
				$props .= "$key=\"$val\"";
			}
		}
		
		$validations = $this->get_validation_string();
		
		$es = $this->get_event_string();
		
		if($this->tooltip_enabled())
		{
			$tooltip = $this->get_tooltip();
		}
		
		$name = $this->name;
		$id = $this->get_id();
		
		$output .= (isset($this->properties['custom_html_before'])) ? $this->properties['custom_html_before'] : '';
		
		//If FROZEN then just echo the value as PLAIN TEXT , and not SUBMITTABLE
		if( $this->is_frozen() )
		{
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
			$output .=  "<table class=\"control_grid\"><tr>";
			
			//Print the prefix text
			if( ($prefix = $this->get_property('prefix')) )
			{
				$output .= "<td style=\"width:18px; padding-left:5px;\" valign=\"center\">$prefix</td>";
			}
			
			$output .= "<td><input style=\"width: 100%\" type=\"text\" class=\"{$css_class}\" name=\"{$this->name}\" value=\"$value\" id=\"{$this->name}\" $place_holder data-table=\"{$this->properties['table']}\" data-cols=\"" . htmlentities(json_encode($this->properties['cols'])) . "\" data-control=\"{$this->name}\" $es $props></td>";
			
			//$output .= "<td><input type=\"text\" name=\"$name\" value=\"$value\" class=\"$validations $css_class\" style=\"width:100%\" $place_holder $es $props id=\"$id\"></td>";
			
			//Print the suffix text
			if( ($suffix = $this->get_property('suffix')) )
			{
				$output .= "<td style=\"width:18px; padding-left:5px;\" valign=\"center\">$suffix</td>";
			}
			
			//Any Help tooltip
			if($tooltip)
			{
				$output .= "<td style=\"width:18px; padding-left:5px;\" valign=\"center\"><div class=\"tooltip_holder\"><span class=\"tooltip_tick\">?</span><span class=\"tooltip_text\">$tooltip</span></div></td>";
			}
			
			$output .= "</tr></table> $remarks";
		}
		
		if( !$this->is_disabled() ){
			if(in_array('check' , $this->properties['buttons']))
			{
				//The redraw button
				$output .= "<a class=\"button refreshbutton\" onclick=\"ajaxFill(this)\" data-control=\"{$this->name}\">Check</a>";
			}
		}
				
		return $output;
	}
}

//End of input control class , oh , its a big one
