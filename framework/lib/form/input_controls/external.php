<?php
/**
	@class external_control
	
	@brief
	Input Control class of "external" type
	
	@details
	This input control will take a search term and popup a paginated view table of data from a secondary module.
	The user can then select an entry from the list.
	This is an enterprise control.
	
	@author Prasshhant Pugalia
*/

class external_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
	}
	
	/**
		@details
		The write function has been overridden. so please enjoy!!
				
		@author Prasshhant Pugalia
				
		@return The output html in a variable
	*/
	function write()
	{
		$value = $this->value;
		$module = $this->properties['module'];
		
		$search_terms = $this->properties['search'];
		$where = $this->properties['where'];
		
		$s_text = "Enter ".str_replace('|' , ' or ' , $search_terms). " to search";
		
		$es = $this->get_event_string();
		
		$id = $this->get_id();
		
		$p = $this->properties['placeholder'];
		if(strlen($p))
		{
			$place_holder = "placeholder=\"$p\"";
		}
		else
		{
			$place_holder = "placeholder=\"$s_text\"";
		}
						
		$validations = $this->get_validation_string();
						
		if($value)
		{
			$display_data = 'block';
			$display_search = 'none';
		}
		else
		{
			$display_data = 'none';
			$display_search = 'block';
		}
				
		if($value)
		{
			if(!$this->is_frozen())
			{
				//$content = '<h1>Selected entry </h1>';
			}
			
			$content .= $this->get_selected_value($module , $value);//."<input type='hidden' name='{$this->name}' value='$value' />";
		}
		
		$display_field = $this->properties['display_field'];
		$mode = $this->properties['mode'];
			
		$name = strlen($this->selected_row[$display_field]) ? $this->selected_row[$display_field] : 'Click S to search';
		
		//FROZEN
		if($this->is_frozen())
		{
			$output .= "<div class=\"super_width control_grid external\" data-class=\"{$this->class_name}\" data-control=\"{$this->name}\" >";
			
			//Data box
			$output .= "<div class=\"data_box\"><table><tr>";
			$output .= "<td width=\"50px;\"><input style=\"width:100%;\" class=\"selected_value\" type=\"text\" disabled=\"disabled\" name=\"{$this->name}\" value=\"$value\" $es /></td>";
			
			//Details link
			$output .= "<td style=\"width:60px;\"><div class=\"context_menu context_menu_active\"><span class=\"context_menu_on active\">Details</span><div style=\"width:600px;\" class=\"details_box visible_popup external_content\">$content</div></div></td>";
			
			//Name
			$output .= "<td><span style=\"width:100%; display:block;\" class=\"super_width selected_name\">$name</span></td>";
			
			//Search icon
			$output .= "</div>";
			
			$output .= "</tr></table></div>";
		}
		
		//NORMAL CONTROL
		else if(!$this->is_frozen())
		{
			$output .= "<div class=\"super_width control_grid external\" data-class=\"{$this->class_name}\" data-control=\"{$this->name}\" >";
			
			//Data box
			$output .= "<div class=\"data_box\"><table><tr>";
			$output .= "<td width=\"50px;\"><input style=\"width:100%;\" class=\"selected_value $validations\" id=\"$id\" type=\"text\" readonly=\"readonly\" name=\"{$this->name}\" value=\"$value\" $es /></td>";
			
			//Details link
			$output .= "<td style=\"width:60px;\"><div class=\"context_menu context_menu_active\"><span class=\"context_menu_on active\">Details</span><div style=\"width:600px;\" class=\"details_box visible_popup external_content\">$content</div></div></td>";
			
			//Name
			$output .= "<td><span style=\"width:100%; display:block;\" class=\"super_width selected_name\">$name</span></td>";
			
			//Search icon
			$output .= "<td style=\"width:25px;\"><span class=\"tooltip_tick\">S</span></td></tr></table></div>";
			
			//Search box
			$output .= "<div class=\"search_box\" style=\"display:$display_search;\"><table><tr id=\"{$this->name}_search\">";
			
			$output .= "<td><input style=\"width:100%;\" type=\"search\" results=\"5\" name=\"search_text\" title=\"$s_text\" $place_holder /><input type=\"hidden\" name=\"mode\" value=\"$mode\"</td>";
			
			$output .= "<td style=\"width:60px;\"><span class=\"tooltip_tick\">Cancel</span></td>";
			
			$output .= "</tr></table></div></div>";
		}
		
		//Div to hold entries
		//$output .= "<div id=\"selected_{$this->name}\" class=\"external_selected\">$content</div>";
		//$output .= "<div id=\"list_{$this->name}\" class=\"external_list\"></div>";
		/*$output .= "<div id=\"external_{$this->name}\"></div>";*/
		
		return $output;
	}
	
	function get_selected_value($module , $value)
	{
		$c = $this->parent->load->controller($module);
		
		$content = $c->_details($value);
		$this->selected_row = $c->result_row;
		
		return $content;
	}
	
	/**
		@details
		Method to give list of items to select from
		It directly echoes the html in json format
		
	*/
	function select_box($source_module , $control_name)
	{
		$name = $this->name;
		$p = $this->parent;
		
		//Paging Parameters
		$start = G('start') + 0;
		//GET LIMIT - DEFAULT 20
		$limit = G('limit' , '20') + 0;
		
		$params = $_GET;
		
		//$data = array('start' => $start , 'limit' => $limit , 'params' => $params);
		
		$term = G('term');

		//$this->prepare_dml();
		$module = $this->get_property('module');
		$class = $this->get_property('class');
		$search = $this->get_property('search');
		$where = $this->get_property('where');
		
		$o = $p->load->controller($module);
		$o->prepare_dml();
		
		//Prepare the where clause from where property
		$t = array();
		foreach($where as $a => $value)
		{
			$v = $o->get_field_from_alias($a);
			$t[] = "$v = '$value'";
		}
		$where = implode(' AND ' , $t);
		$o->dml->where($where);
		
		//WHere clause from search property
		$search_fields = explode('|' , $search);
		$where = array();
		foreach($search_fields as $c => $f)
		{
			$v = $o->get_field_from_alias($f);
			$where[] = "$v LIKE '%$term%'";
		}
		$where = implode(' OR ' ,$where);
		$o->dml->where($where);
		
		$o->dml->set_limit($start , $limit);
		
		//Prepare final query
		$query =  $o->dml->generate_query();
		
		$o->fetch_result_set($query);
		
		$o->pre_head['select'] = 'Select';
		//unset($this->post_head['Edit']);
		
		//Process before viewing
		//$this->process_view_data();
		
		//The select button
		foreach($o->rset as &$row)
		{
			$row['select'] = "<input type=\"button\" onclick=\"$('#info_box').data('external_control').data('select')('{$row['id']}')\" value=\"Select\" />";
		}
		
		
		
		$data['start'] = $start;
		$data['limit'] = $limit;
		$data['result_count'] = $result_count = $o->result_count;
		$data['method'] = $method = $o->called_method;
		$data['class_name'] = $class = $o->class_name;
		
		//$o->print_checkbox = false;
		
		$c = array(
			'print_context_menu' => false ,
			'print_info_box' => false ,
			'print_sort_box' => false ,
			'print_checkbox' => false ,
		);
		
		$o->set_config($c);
		
		/*
		<div class="table_top" id="external_module">
			<?php echo $o->module; ?> Entries [ <span style="color:#5C9508;">Found <b><?php echo $result_count; ?></b> matching entries</span> ]
		</div>
		*/
		
		$output .= "Search : <input type=\"text\" name=\"search_text\" value=\"$term\" />";
		
		//The add button
		if(in_array('add' , $this->get_property('buttons')))
		{
			$output .= "  <input type=\"button\" onclick=\"dropdown_add( '{$this->name}' , '$module' );\" value=\"Add\" >";
		}
		
		$output .= "<hr>";
		
		$output .= $o->generate_mini_paging($data , 'top');
		
		$output .= '<table class="report">';
		
		$output .= $o->print_heading();
		$output .= $o->print_rset();
		//$output .= $o->print_footer();
		$output .= '</table>';
		
		$output .= $o->generate_mini_paging($data , 'bottom');
		//echo $output;
		
		$j = array(
			'html' => $output ,
			'result_count' => $result_count ,
			'start' => $start ,
			'limit' => $limit ,
		);
		
		echo json_encode($j);
	}
	
	/**
		@brief
		Give the single row content which is selected from the list box
	*/
	function discrete()
	{
		$value = G('term');
	
		$module = $this->properties['module'];
		$o = $this->parent->load->controller($module);
		
		$output = $o->_details($value);
		$r = $o->result_row;
		
		if(isset($this->properties['display_field']))
		{
			$display_field = $this->properties['display_field'];
			$name = $r[$display_field];
		}
		else if(isset($this->properties['display_text']))
		{
			$display_text = $this->properties['display_text'];
			$name = preg_replace('@\{([^\{\}]*)\}@sie' , "\$r['\${1}']" , $display_text);
		}
		
		$o = array(
			'id' => $value , 
			'selected_val' => $value ,
			'name' => $name , 
			'content' => $output
		);
		
		echo json_encode($o);
	}
	
	/**
		@brief
		Automatically select the first one and fill the first one
	*/
	function select_first()
	{
		$name = $this->name;
		$p = $this->parent;
		
		$params = $_GET;
		
		$term = G('term');

		$module = $this->get_property('module');
		$class = $this->get_property('class');
		$search = $this->get_property('search');
		$where = $this->get_property('where');
		
		$o = $p->load->controller($module);
		$o->prepare_dml();
		
		//Prepare the where clause from where property
		$t = array();
		foreach($where as $a => $value)
		{
			$v = $o->get_field_from_alias($a);
			$t[] = "$v = '$value'";
		}
		$where = implode(' AND ' , $t);
		$o->dml->where($where);
		
		//WHere clause from search property
		$search_fields = explode('|' , $search);
		$where = array();
		foreach($search_fields as $c => $f)
		{
			$v = $o->get_field_from_alias($f);
			$where[] = "$v LIKE '%$term%'";
		}
		$where = implode(' OR ' ,$where);
		$o->dml->where($where);
		
		//Prepare final query
		$query =  $o->dml->generate_query();
		
		$o->fetch_result_set($query);
		
		$value = $o->rset[0][$o->primary_key];
		
		$output = $o->_details($value);
		$r = $o->result_row;
		
		$display_field = $this->properties['display_field'];
			
		$name = $r[$display_field];
		
		$o = array(
			'id' => $value , 
			'selected_val' => $value ,
			'name' => $name , 
			'content' => $output
		);
		
		echo json_encode($o);
	}
}

//End of input control class , oh , its a big one
