<?php
/**
	Viraat Form Framework
	Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
*/
include_once('basic_control.php');

class discrete_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
		$this->properties['width'] = 'full';
	}
	
	function write()
	{
		$value = $this->value;
		$module = $this->properties['module'];
		$other_module = $this->properties['other_module'];
		$search_terms = $this->properties['search'];
		$name = $this->name;
		
		$term = P("_search_$name");
		
		//$s_text = "Please enter ".str_replace('|' , ' or ' , $search_terms);
		
		$p = $this->properties['placeholder'];
		if(strlen($p))
		{
			$place_holder = "placeholder=\"$p\"";
		}
		
		//Value holder control
		$output = "<input type=\"hidden\" readonly=\"readonly\" name=\"{$this->name}\" value=\"$value\" id=\"{$this->name}\" />";
		
		if(!$this->is_frozen())
		{
			//Search holder text box
			$output .= "<input style=\"width:50%;\" type=\"text\" name=\"_search_$name\" value=\"$term\" id=\"_search_$name\" onkeypress=\"return discrete_select(event ,'$name' , '$module' , '$search_terms' , '$other_module')\" $place_holder />  $s_text ";
		}
		
		/**
			If there is some value already then get its related contents
		*/
		if($value)
		{
			$content = '<h1 class="input_section_h">Selected entry </h1>'.$this->get_selected_value($module , $value);
		}
		
		$output .= "<div id=\"_selected_{$this->name}\" class=\"external_selected\">$content</div>";
		$output .= "<div id=\"_external_{$this->name}\"></div>";
		
		return $output;
	}
	
	function get_selected_value($module , $value)
	{
		$c = $this->parent->load->controller($module);
			
		$c->prepare_dml();
	
		$f = $c->get_field_from_alias('id');
		$c->dml->where(array("$f = $value"));
	
		//Prepare final query
		$query = $c->dml->generate_query();
		$c->fetch_result_set($query);
		
		if(! $c->result_count)
		{
			$content =  "No Match found";
		}
		else
		{
			$c->print_checkbox = false;
			unset($c->post_head['Edit']);
			$c->set_config('paging_top' , 0);
			$c->set_config('paging_bottom' , 0);
			$content = $c->get_data_grid();
		}
		return $content;
	}
}

//End of input control class , oh , its a big one