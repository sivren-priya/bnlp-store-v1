<?php
/**
	Viraat Form Framework
	@author Prasshhant Pugalia
*/

require_once('DML.php');	//DML Library

/**
	@class display
	
	@brief
	display mixin class for form class.
	
	@details
	Provides various display related functions for form framework
	
	@author Prasshhant Pugalia
*/
class display
{
	/**
		@details
		Method to generate the detailed_view page
		This is called by the detailed_view function of actions.php
		
		@callergraph
		@callgraph
		
	*/
	function _detailed_view($key) 
	{
		$this->edit_key = $key ;
		
		$pk = $this->primary_key;
		
		//Links to previous and next entries
		$next_key = $this->db->get_first("SELECT $pk FROM {$this->table} WHERE $pk > '$key' ORDER BY $pk LIMIT 1");
		$url_next = "{$this->class_name}/detailed_view/$next_key";
		
		$prev_key = $this->db->get_first("SELECT $pk FROM {$this->table} WHERE $pk < '$key' ORDER BY $pk DESC LIMIT 1");
		$url_prev = "{$this->class_name}/detailed_view/$prev_key";
		
		$this->load_db_to_controls($key);
		
		//Set values of the controls using the database values
		foreach ( $this->get_input_controls() as $f => $i)
		{
			// Disable all inputs
			$i->set_frozen();
		}
		
		//Check if a name field exists, that can be displayed
		if(strlen($this->get_config('name_field')))
		{
			$name_field = $this->get_config('name_field');
			$title = $this->module." &raquo; ".translate('Details')." &raquo; " . $this->rset[$name_field];
		}
		//Otherwise show the database id
		else
		{
			$title = $this->module." &raquo; ".translate('Details')." &raquo; {$this->primary_key} : $key";
		}

		$data = array(
			'title' => $title , 
			'url_next' => site_url($url_next) , 
			'url_prev' => site_url($url_prev) , 
			'r' => $this->rset
		);

		$this->load_view('detailed_view' , $data);
	}

	/**
		@details
		Print data table as generated , depending on view , search or quick_search
		
		@author Prasshhant Pugalia
		
		@callergraph
		@callgraph
	*/
	
	function print_data_table($type = 'view')
	{
		$class = $this->class_name;
		
		## PAGINATION CODE STARTS ##
		$params = $_GET;
		
		
		//Filter the parameters for invalid data
		$params = $this->process_params($params);
		
		$start = $params['start'];
		//$limit = intval($params['limit']) > 0 ? $params['limit'] : get_option("{$class}_display_rows" , 20);
		$limit = $params['limit'];
		
		$data = array('start' => $start , 'limit' => $limit , 'params' => $params);
		
		$view_mode = non_empty($params['view_mode'] , 'table');
		
		$rset = $this->get_value_set($type , $params);
		
		$type = " &raquo; " . make_title($type);
		
		$data['result_count'] = $result_count = $this->result_count;
		
		$this->paging_data = $data;

		## PAGINATION CODE ENDS ##
		
		//Title of this particular page :)
		if($_GET['term']) 
		{
			$searchterm = " &raquo; " . $_GET['term']; 
		}
		
		//$report_title = $this->get_option('title');
		
		//!View name -> !dashlet name -> custom name.
		$title = $this->view_name ? $this->view_name : ($this->get_dashlet_name() ? $this->get_dashlet_name() : $this->module . translate($type) . $searchterm);
		/*
		if(strlen($report_title))
		{
			$title .= ' : ' . $report_title;
		}
		*/
		$data = array(
			'title' => $title ,
			//'description' => $this->get_option('description') ,
		);
		
		$data['view_mode'] = $view_mode;
		
		if( strlen($this->custom_bottom_content)>0 ) $data['custom_bottom_content'] = $this->custom_bottom_content;
		
		$this->load_view('view' , $data);
	}
	
	function custom_bottom_view( $html )
	{
		$this->custom_bottom_content = $html;
	}
	
	/**
		@brief
		Generate a mini view
	*/
	function mini_view($params)
	{
		$this->called_method = 'mini_view';
		
		//Paging Parameters
		$start = $params['start'] + 0;
		
		//GET LIMIT - DEFAULT $this->config['row_limit']
		$limit = G('limit' , $this->config['row_limit']) + 0;
		
		$data = array('start' => $start , 'limit' => $limit , 'params' => $params);
		
		$rset = $this->get_value_set('view' , $params);
		
		$data['result_count'] = $result_count = $this->result_count;
		
		$this->paging_data = $data;
		
		//$this->ajax_mode = true;
		
		//Disable few things in mini view
		$c = array(
			'print_bulk_action_menu' => false ,
			'print_limit_menu' => false , 
			'print_wrap_option' => false
		);
		
		$this->set_config($c);
		
		ob_start();

		//foreach($params as $k => $v)
		//{
			//echo "<input type=\"hidden\" name=\"$k\" value=\"$v\" class=\"mini_data\" />";
		//}
	
		echo $this->get_data_grid();
		$content = ob_get_contents();
		
		ob_end_clean();
		
		return $content;
	}
	
	function generate_mini_paging($data , $class)
	{
		//$data = $this->paging_data;
		
		$start = $data['start'];
		$limit = $data['limit'];
		$result_count = $data['result_count'];
		$start_last = (int)($result_count / $limit)*$limit;
		
		//$class_name = $this->class_name;
		//$method = $this->called_method;
		
		//$params = $data['params'];
		
		//FIRST PAGE
		if($start > 0)
		{
			$link_first = "<a class=\"first paging_first paging_button\">".translate('First')."</a>";
		}
		else
		{
			 $link_first = '<span class="page_disabled first">'.translate('First').'</span>';
		}
		
		//PREVIOUS PAGE
		if($start > 1)
		{
			$link_previous = "<a class=\"paging_previous paging_button\" >".translate('Previous')."</a>";
		}
		else
		{
			$link_previous = '<span class="page_disabled">'.translate('Previous').'</span>';
		}
		
		//NEXT PAGE
		if($start + $limit < $result_count)
		{
			$link_next = "<a class=\"paging_next paging_button\">".translate('Next')."</a>";
		}
		else
		{
			$link_next = '<span class="page_disabled">'.translate('Next').'</span>';
		}
		
		//LAST PAGE
		if($start < $start_last)
		{
			$link_last = "<a class=\"last paging_last paging_button\">".translate('Last')."</a>";
		}
		else
		{
			$link_last = '<span class="page_disabled last">'.translate('Last').'</span>';
		}
		
		$starting = $start + 1;
		$ending = min($start+$limit , $result_count);
		
		$o = '';
		
		$o .= "<div class=\"paging_$class paging\">";
		
		$o .= '<table><tr><td>';
		
		$o .= "<span class=\"page_info\">".translate('Viewing')." <b>$starting</b> ".translate('to')." <b>$ending</b> ".translate('of')." <b class=\"bright\">[ $result_count ".translate('entries')." ]</b></span> <span class=\"page_buttons\">{$link_first}{$link_previous}{$link_next}{$link_last}</span>";
		
		$form = '';
				
		$o .= '</td></tr></table>';
		
		$o .= "</div>";
		
		return $o;
	}
	
	
	/**
		@details
		Generated pagination toolbar. It contains pagination links , limits links , bulk action links , wrap link
		
		@author Prasshhant Pugalia
		
		@param[in] array $data
		@param[in] string $class Indicates whether pagination is for top or bottom , values can be top or bottom
		
		@todo
		how about giving $class input parameter a better name
		
		@callergraph
		@callgraph
	*/
	function generate_pagination($data , $class)
	{
		
		$start = $data['start'];
		$limit = $data['limit'];
		$result_count = $data['result_count'];
		$start_last = (int)($result_count / $limit)*$limit;
		
		$class_name = $this->class_name;
		$method = $this->called_method;
		
		$params = $data['params'];
		
		//FIRST PAGE
		if($start > 0)
		{
			$link_first = "<a class=\"first\" href=\"".site_url("$class_name/$method?".makeurl($params , 'start=0'))."\">".translate('First')."</a>";
		}
		else
		{
			 $link_first = '<span class="page_disabled first">'.translate('First').'</span>';
		}
		
		//PREVIOUS PAGE
		if($start > 1)
		{
			$link_previous = "<a href=\"".site_url("$class_name/$method?".makeurl($params , 'start='.max($start-$limit , 0) )). "\">".translate('Previous')."</a>";
		}
		else
		{
			$link_previous = '<span class="page_disabled">'.translate('Previous').'</span>';
		}
		
		//NEXT PAGE
		if($start + $limit < $result_count)
		{
			$link_next = "<a href='".site_url("$class_name/$method?".makeurl($params , 'start='.min($start+$limit,$result_count)))."'>".translate('Next')."</a>";
		}
		else
		{
			$link_next = '<span class="page_disabled">'.translate('Next').'</span>';
		}
		
		//LAST PAGE
		if($start < $start_last)
		{
			$link_last = "<a class=\"last\" href='".site_url("$class_name/$method?".makeurl($params , 'start='.$start_last ))."'>".translate('Last')."</a>";
		}
		else
		{
			$link_last = '<span class="page_disabled last">'.translate('Last').'</span>';
		}
		

		$paging_limits = $this->get_config('paging_limits');
		
		//Default values :) , just keep working !!
		if(!is_array($paging_limits))
		{
			$paging_limits = array(20 , 50 , 100);
		}
		
		$limit_list = '';
		
		foreach($paging_limits as $p)
		{
			$limit_list .= "<li><a href=\"".site_url("$class_name/$method?".makeurl($params , "limit=$p"))."\">$p</a></li>"; 
		}
		
		$starting = $start + 1;
		$ending = min($start+$limit , $result_count);
		
		$o = '';
		$o .= "<div class=\"paging_$class paging\">";
		
		if(!count($this->_smart_search_fields))
		{
			#Date control - only for top pagination
			if($class == "top") 
			{
				$date_control_html = $this->print_date_control();
			}
			
			//global option
			//if(get_option('enable_view_date_filter') == 1)
			{
				$o .= $date_control_html;
			}
			
		}
		
		$o .= '<table><tr><td>';
		$o .= "<span class=\"page_info\">".translate('Viewing')." <b>$starting</b> ".translate('to')." <b>$ending</b> ".translate('of')." <b class=\"bright\">[ $result_count ".translate('entries')." ]</b></span> <span class=\"page_buttons\">{$link_first}{$link_previous}{$link_next}{$link_last}</span>";
		
		/*
		$form = '';
				
		$form .= "<form style=\"display:inline;\" action=\"\">";
		$form .= "<div><input type=\"text\" name=\"limit\" style=\"width:50px;\" /></div>";
		foreach($params as $key => $value) 
		{	
			//Limit is the parameter to be modified in this form , so dont have it in input tag
			if($key == 'limit')
			{
				continue;
			}
			if(is_array($value))
			{
				foreach($value as $a => $b)
				{
					$form .= "<input type='hidden' name='{$key}[]' value='$b' />";
				}
			}
			else
			{
				$form .= "<input type='hidden' name='$key' value='$value' />";
			}
		}

		//$form .= "<input type=\"submit\" value=\"Submit\" />";
		$form .= "</form>";
		*/
		$o .= '</td><td>';
		
		
			//'print_wrap_option' => false
		
		if($this->get_config('print_limit_menu') !== false)
		{
			ob_start();
			?>
			<div class="table_actions contain">
				<div class="bulk_action">
					<div class="bulk_handle"><?php echo translate('Show'); ?><b>&#9660;</b></div>
					<div class="drop">
						<ul>
						<?php
							echo "<li>$form</li>";
							echo $limit_list;
						?>
						</ul>
					</div>
				</div>
				<?php
			$content = ob_get_contents();
			ob_end_clean();
			
			$o .= $content;
		}
		
		//Generate the bulk action menu 
		if( $this->get_config('print_bulk_action_menu') !== false)
		{
			ob_start();
			?>
			<div class="bulk_action">
				<div class="bulk_handle"><?php echo translate('Bulk Action'); ?><b>&#9660;</b></div>
				<div class="drop">
					<ul>
					<?php
					foreach($this->bulk_action as $func => $label)
					{
						//Check permission of each bulk function
						if( $this->get_permission($func) )
						{
							//Link to activate the bulk function
							if(is_string($label))
							{
								echo "<li><a onclick=\"bulk_submit(this , 'all');\" data-label=\"$label\" data-method=\"$func\" data-class=\"{$this->class_name}\">$label</a></li>";
							}
							else if(is_array($label))
							{
								if(isset($label['form']))
								{
									echo "<li><a onclick=\"bulk_open_form('{$this->class_name}' , '$func' , '{$label['label']}');\">{$label['label']}</a></li>";
								}
								else
								{
									echo "<li><a onclick=\"bulk_submit(this);\" data-label=\"{$label['label']}\" data-method=\"$func\" data-class=\"{$this->class_name}\" data-confirm=\"{$label['confirm']}\">{$label['label']}</a></li>";
								}
							}
						}
					}
					?>
					</ul>
				</div>
			</div>
			<?php
			$content = ob_get_contents();
			ob_end_clean();
		
			$o .= $content;
		}
		
		if($this->get_config('print_wrap_option') !== false)
		{
			$o .= "<div class=\"checkbutton wrap_table\" onclick=\"wrap()\" ><input type=\"checkbox\" name=\"\" value =\"\"/>".translate('No Wrap')."</div>";
		}
		
		$o .= '</div>';
		$o .= '</td></tr></table>';
		
		$o .= "</div>";
		
		return $o;
	}
	
	/**
		Data Grid = Heading + ResultSet , return as a string
		Called by view:view
		
		@return The html of complete data grid along with pagination
	*/
	function get_data_grid()
	{
		///if No Records Found
		if($this->result_count == 0 and $this->get_config('enable_count') !== false and $type != 'view')
		{
			//flash_message('info' , "No records found");
		}

		
		///Generate the bulk action forms
		$output = $this->generate_bulk_action_forms();

		///Pagination Data
		$data = $this->paging_data;
		
		if(is_ajax_request())
		{
			$output .= $this->generate_mini_paging($data , 'top');
		}
		else
		{
			if($this->config_enabled('pagination'))
			{
				$output .= ($this->config['paging_top'] !== 0) ? $this->generate_pagination($data , 'top') : '';	
			}
			
		}
		
		/*
			BULK ACTION FORM
		*/
		if( $this->get_config('bulk_action') !== 0 and $this->get_config('print_bulk_action_form') !== false)
		{
			$output .= $this->print_bulk_action_form();
		}
		
		$output .= "<div id=\"data_grid\">";
		$output .= "<table class=\"report\" id=\"{$this->class_name}_report\">";
		$output .= $this->print_heading();
		$output .= $this->print_rset();
		
		$output .= ($this->config['table_footer'] !== 0) ? $this->print_footer() : '';
		$output .= '</table>';
		$output .= '</div>';
		
		$output .= $content;
		
		//Bottom pagination
		if($this->config['paging_bottom'] !== 0 and $this->config_enabled('pagination'))
		{
			$output .= $this->generate_pagination($data , 'bottom');
		}
		
		return $output;
	}
	
	/**
		@brief
		Print bulk action form box for use on view and detailed view pages
	*/
	function print_bulk_action_form()
	{
		$output = '';
		
		//form action
		$output .= "<form action=\"" . site_url("{$this->class_name}/bulk_action") . "\" method=\"post\" id=\"bulk_{$this->class_name}\" style=\"display:none;\">";
		
		//Input tag to hold the bulk action name
		$output .= "\n<div>\n<input type=\"hidden\" name=\"bulk_action\" value=\"\" />";
		
		//Input tag to hold the bulk action value -- not quite necessary , since fully featured forms are now possible
		$output .= "<input type=\"hidden\" name=\"bulk_value\" value=\"\" />\n</div>";
		
		//form
		$output .= "</form>";
		
		return $output;
	}
	
	/**
		@brief
		Data list
	*/
	function get_data_list()
	{
		$output = $this->generate_bulk_action_forms();

		// Pagination Data
		$data = $this->paging_data;
		
		if(is_ajax_request())
		{
			$output .= $this->generate_mini_paging($data , 'top');
		}
		else
		{
			$output .= ($this->config['paging_top'] !== 0) ? $this->generate_pagination($data , 'top') : '';
		}
		
		if( $this->get_permission('bulk_action') and  $this->get_config('bulk_action') !== 0 and $this->get_config('print_bulk_action_form') !== false)
		{
			$output .= "<form action=\"".site_url("{$this->class_name}/bulk_action")."\" method=\"post\" id=\"bulk_{$this->class_name}\">";
			//Input tag to hold the bulk action name
			$output .= "\n<div>\n<input type=\"hidden\" name=\"bulk_action\" value=\"\" />";
			//Input tag to hold the bulk action value
			$output .= "<input type=\"hidden\" name=\"bulk_value\" value=\"\" />\n</div>";
		}
				
		
		$output .= "<div id=\"data_grid_\">";
		$output .= "<ul class=\"report\" id=\"{$this->class_name}_report\" style=\"overflow: hidden;\">";
		
		$output .= $this->print_rset_list();

		$output .= '</ul>';
		$output .= "</div>";
		
		$output .= $content;
		
		if( $this->get_permission('bulk_action') and  $this->get_config('bulk_action') !== 0 and $this->get_config('print_bulk_action_form') !== false)
		{
			$output .= "</form>";
		}
		
		//Bottom pagination
		if($this->config['paging_bottom'] !== 0)
		{
			$output .= $this->generate_pagination($data , 'bottom');
		}
		
		return $output;
	}
	
	/**
		@brief
		Generate the bulk action forms
		
		@details
		Bulk actions may have forms to take input additional data
		Now the bulk action forms are also available via the context menu !!!!!
		
		@author Prasshhant Pugalia
		
		@return The html of bulk action forms
	*/
	function generate_bulk_action_forms()
	{
		$output = '';
		
		foreach($this->bulk_action as $func => $label)
		{
			//Check permission of each bulk function
			if( $this->get_permission($func) )
			{
				if(is_array($label) and isset($label['form']))
				{
					//Generate a form
					$f = '';
					
					$f .= "<div id=\"bulk_$func\" class=\"bulk_action_form\">";
					$f .= "<table class=\"normal\">";
					foreach($label['form'] as $field => $prop)
					{
						$i = input_control::create($field , $prop , $this);
						$f .= "<tr><td>".$i->get_property('label')." : </td>";
						$f .= "<td class=\"control_holder\">".$i->draw()."</td></tr>";
					}
					$f .= "<tr><td colspan=\"2\"><input type=\"button\" value=\"Submit\" onclick=\"bulk_submit_with_form(this ,'{$this->class_name}', '$func');\" /></td></tr>";
					$f .= "</table>";
					$f .= "</div>";
					
					$output .= $f;
				}
			}
		}
		
		return $output;
	}
	
	/**
		@brief
		Print the heading labels of a display table
		
		@details
		
		Function to print headings
		Needs the name of module and function 
		Prints the heading with names as links to sort in ascending + descending order
		Prints pre head and post head as well
		
		Called by print_data_table
		
		@author Prasshhant Pugalia
		
		@param[in] array $config Has some configuration data , like is the table being printed in edit mode or not
	*/
	function print_heading( $config )
	{
		$sortby = G('sortby');
		$sort_order = G('sort_order');
		
		$params = $_GET;
		$class_name = $this->class_name;
		$called_method = $this->called_method;
		
		$output = "<thead>";
		$output .= "<tr>";
		
		$mode = $config['mode'];
		
		//Print Checkbox
		if($this->get_config('print_checkbox') !== false and $mode != 'edit')
		{
			$output .= "<th class='all_selector'><input type=\"checkbox\" class=\"all_selector\" onclick=\"select_all_ids(this)\" title=\"Click here to select all rows\" /></th>";
		}
		
		//CONTEXT MENU
		if(count($this->context_menu) and $this->get_config('print_context_menu') !== false and $mode != 'edit')
		{
			$output .= "<th class='menu'>".translate('MENU')."</th>";
		}
		
		//Popup information box
		if(count($this->view_fields_a) and $this->get_config('print_info_box') !== false)
		{
			$output .= "<th class='info'>".translate('INFO')."</th>";
		}
		
		//PRE HEADINGS
		foreach($this->pre_head as $v => $h)
		{
			$output .= "<th class='auto'>".translate($h)."</th>";
		}
		$view_fields = $this->get_view_fields();
		
		//MAIN HEADINGS
		foreach($view_fields as $field => $prop) 
		{
			$label = $prop['label'];
			$type = $prop['type'];
			$tooltip = $this->get_option('tooltip_'.$field , $prop['tooltip']);
			
			$sort_class = '';
			//Print Sorted Arrows :
			if($sortby == $field)
			{
				$output .= "<th class=\"sorted\">";
				if($sort_order == 'ASC')
				{
					$sort_class = 'sorted_up';
					$sa .= "<b style=\"font-size:13px;\">&#9650;</b>";
				}
				else if ($sort_order == 'DESC')
				{
					$sort_class = 'sorted_down';
					$sa .= "<b style=\"font-size:13px;\">&#9660;</b>";
				}
			}
			else
			{
				$output .= "<th class=\"{$prop['class']}\">";
				$sa = '';
			}
			
			if($this->ajax_mode == true)
			{
				$output .= "<a onclick=\"update_section(this , 'sortby=$field&amp;sort_order=ASC')\">$label</a>";
			}
			else
			{
			
				$output .= "<div class=\"context_menu heading\" style=\"float:none; display:block;\">";
				
				$label_p = strtoupper($label);
				
				//Change labels a bit for currency types , adding a currency symbol
				if($prop['type'] == 'currency')
				{
					$symbol = $prop['symbol'];
					$label_p .= $symbol ? " ($symbol)":""; 
				}
				
				$output .= "<span class=\"context_menu_on\" style=\"background:transparent; color:#fff; border:none;\" title=\"$tooltip\">{$sa} $label_p {$sa}</span>";
				
				if($this->get_config('print_sort_box') !== false and $mode != 'edit')
				{
				
					$link_asc = "<a href=\"".site_url("$class_name/$called_method?".makeurl($params , "sortby=$field" , "sort_order=ASC"))."\" title=\"Click here to sort by $label in ascending order\">Sort A &rarr; Z </a>";
					
					$link_desc = "<a href=\"".site_url("$class_name/$called_method?".makeurl($params , "sortby=$field" , "sort_order=DESC"))."\" title=\"Click here to sort by $label in descending order\">Sort Z &rarr; A </a>";
					
					$c = "cumulation?c1_field=$field&amp;c1_function=&amp;value_field=id&amp;value_function=COUNT&amp;value_limit=&amp;graph_type=Column2D&amp;sort_field=c1_val&amp;sort_order=ASC&amp;submit=1D-Cumulation";
					
					
					//Search text field , will be initialised in javascript
					$form_s = "<input type=\"text\" name=\"\" data-class=\"{$this->class_name}\" data-field=\"$field\" class=\"column_search\" />";
					
					$output .= "<div>";
					$output .= "<ul><li>$link_asc</li><li>$link_desc</li>";
					//$output .= "<li>$link_cum</li>";
					$output .= "<li><span style=\"font-size:90%; font-color:#ccc; border:none; text-align:left; background:none; font-style:italic;\">Search $label</span>$form_s</li>";
					
					if($prop['distinction'] == 'true')
					{
						$output .= "<li class=\"distinction\">".$this->generate_distinct_links($field)."</li>";
					}
					$output .= "</ul></div>";
				}
				
				$output .= "</div>";
			}
			
			$output .= "</th>\n";
		}
		
		//POST HEADINGS
		foreach($this->post_head as $v => $h)
		{
			if(is_array($h))
			{
				$output .= "<th>{$h['label']}</th>";
			}
			else
			{
				$output .= "<th>$h</th>";
			}
		}
		
		$output .= "</tr>";
		$output .= "</thead>";
		
		return $output;
	}
	
	/**
		@details
		
		Function to print a set of data on the screen
		* Takes rset to be printed as parameter
		* Adds sorted class to sorted column
		* Adds search highlighting by making characters bold
		* Changes newlines to <br />
		
		@author Prasshhant Pugalia
		@return The html of resultset , in short its the table containing the data
	*/
	function print_rset( $mode = 'view' )
	{
		$this->bm->start('print_rset');
		
		$sortby = G('sortby', $this->primary_key);
		
		$view_fields = $this->get_view_fields();
		
		//Process before viewing
		$this->process_view_data();
		
		$count = $this->result_count;
		
		//First print the data rows
		foreach($this->rset as $c => $row)
		{
			$orig_row = $this->orig_rset[$c];
			
			$output .= "<tr id=\"rset_$c\" class=\"rset rset_row\">";
			
			if($this->get_config('print_checkbox') !== false and $mode == 'view')
			{
				//Checkbox should be made using orig_row values since row values might be modified in process view data  , e.g. making a link
				$output .= "<td><input type=\"checkbox\" name=\"id[]\" value=\"{$orig_row[$this->primary_key]}\" class=\"row_selector\" /></td>";
			}
			
			if(count($this->context_menu) and $this->get_config('print_context_menu') !== false and $mode == 'view')
			{
				$k = $this->get_context_menu($c);
				
				//if($this->last_context_menu_count > 0)
				{
					//Now the context menu for each entry
					$output .= "<td>" . $k . "</td>";
				}
			} 
			
			//Popup information box
			if(count($this->view_fields_a) and $this->get_config('print_info_box') !== false)
			{
			
				$output .= "<td>";
				$output .= "<div class=\"context_menu\">";
				$output .= "<span class=\"context_menu_on\" >".translate('Info')."</span>";
				$output .= "<div class=\"additional_information\">";
				$output .= "<h1>".translate('Additional Information')."</h1>";
				$output .= "<table class=\"info\">";
				foreach($this->view_fields_a as $field => $prop)
				{
					$label = $prop['label'];
					$value = $row[$field];
					
					$output .= "<tr><th>$label : </th><td>".nl2br($value)."</td></tr>";
				}
				$output .= "</table>";
				$output .= "</div>";
				$output .= "</div>";
				$output .= "</td>";
			}
			//PRINT THE PRE HEADING VALUES
			foreach($this->pre_head as $v => $h)
			{
					$output .= "<td>{$row[$v]}</td>";
			}
			//PRINT THE MAIN HEADING VALUES
			foreach ( $view_fields as $field => $prop )
			{
				//$label = $view_field['label'];
				$type = $prop['type'];
				
				//SORTED MARK CLASS
				$class = array();
				$class[] = ($sortby == $field) ? 'sorted' : '';
				$class[] = ($prop['class']) ? $prop['class'] : '';
				$class[] = $field;
				$classes = 'class="'.implode(" ", $class).'"';
				//make the matching part bold just before display - dont process row set for this
				$classes = @preg_replace('@\{([^\{\}]*)\}@sie' , "\$row['\${1}']" , $classes);
				
				$value = $row[$field];
				
				/*
				if($this->called_method == 'quick_search')
				{
					$value = preg_replace("@{$this->quick_search_term}@si" ,"<b>$0</b>" , $value);
				}*/
				
				//CHANGE NEW LINES TO <BR> FOR PROPER DISPLAY
				$value = nl2br($value);
				
				//$output .= "<td $classes>$value</td>";
				
				
				if($mode == 'edit' and $this->get_view_field_property($field , 'editable') == true)
				{
					$p = $this->primary_key;
					$pv = $row[$p];
					$name = "row[{$pv}][{$field}]";
					$i = input_control::create($name , $this->_input_fields[$field] , $this);
					$i->set_db_value($orig_row[$field]);
					//$i->read();
					//$input[$field] = $i->get_db_value();
					
					$output .= "<td $classes>".$i->draw()."</td>";
				}
				else
				{
					$output .= "<td $classes>$value</td>";
				}
				
			}
			
			//PRINT POST HEADING VALUES
			foreach($this->post_head as $v => $h)
			{
					$output .= "<td>{$row[$v]}</td>";
			}
			
			//ROW COMPLETE
			$output .= "</tr>\n";
		}
		$this->bm->stop('print_rset');
		
		return $output;
	}
	
	function get_context_menu($c)
	{
		$row = $this->rset[$c];
		if($row['deleted']=='1'){
			return '';
		}
		$count = 0;
		
		$this->load->library('uri');
		
		if(strlen(G('pull_field')) and strlen(G('pull_value')) and $this->class_name == $this->uri->get_class())
		{
			$pull_field = G('pull_field');
			$pull_value = G('pull_value');
			
			$str = "pull_field=$pull_field&amp;pull_value=$pull_value";
		}
		
		$can_edit = $this->get_permission('edit');
		
		$row = $this->rset[$c];
		$orig_row = $this->orig_rset[$c];
		$output = '';
		
		/**
			The progressive z-index hack for IE 6/7
		*/
	
		//Edit link of context menu
		if( $can_edit and $this->context_menu['edit'] and $this->get_config('disable_edit') !== true and $this->get_config('disable_edit') !== 1 )
		{
			$label = translate($this->context_menu['edit']);
			$link = "{$this->class_name}/edit?{$this->primary_key}={{$this->primary_key}}&amp;$str";
		
			/*
				What is being done here ??
			*/
			$link = preg_replace('@\{([^\{\}]*)\}@sie' , "\$orig_row['\${1}']" , $link);
			$output .= "<tr><td>".anchor( site_url($link) , $label, 0, array('class'=>'editbutton'))."</td><td>".anchor( site_url($link) , '[+]' , 1)."</td></tr>";
			$count++;
		}

		//Other links
		foreach($this->context_menu as $name => $prop)
		{
			if($name == 'edit') 
			{
				continue;
			}

			$label = translate($prop['label']);
			$link = $prop['link'];
			
			//Replace class name
			$link = str_replace('$class_name' , $this->class_name , $link);
			
			//Replace method name
			$link = str_replace('$key' , $name , $link);
			
			//Replace variable name
			$link = preg_replace('@\{([^\{\}]*)\}@sie' , "\$orig_row['\${1}']" , $link);
			$output .= "<tr><td>".anchor(site_url($link) , $label, 0, array("class" => "cm_$name"))."</td><td>".anchor( site_url($link) , '[+]' , 1, array("class" => "cm_external_$name"))."</td></tr>";
			
			$count++;
		}
		
		//Now add the bulk actions to the context menu too
		
		foreach($this->bulk_action as $func => $label)
		{
			//check if delete is disabled using set_config('disable_delete' , 1);
			if($func == 'delete' and $this->get_config('disable_delete') === 1 or $this->get_config('disable_delete') === true)
			{
				continue;
			}
			
			//Check permission of each bulk function
			if( $this->get_permission($func) )
			{
				//Link to activate the bulk function
				if(is_string($label))
				{
					$output .= "<tr><td><a onclick=\"bulk_submit(this , 'row');\" data-label=\"$label\" data-method=\"$func\" data-class=\"{$this->class_name}\">$label</a></td><td></td></tr>";
				}
				
				else if(is_array($label))
				{
					
					/*
						There is a custom form
					*/
					if(isset($label['form']))
					{
						$output .= "<tr><td><a onclick=\"bulk_open_form(this , '$func' , '{$label['label']}' , 'row');\">{$label['label']}</a></td><td></td></tr>";
					}
					
					/*
						Not a custom form , just some additional attributes
					*/
					else
					{
						$output .= "<tr><td><a onclick=\"bulk_submit(this , 'row');\" data-label=\"{$label['label']}\" data-method=\"$func\" data-class=\"{$this->class_name}\" data-confirm=\"{$label['confirm']}\">{$label['label']}</a></td><td></td></tr>";
					}
				}
				//Now increase the count of links in the context menu
				$count++;	
			}
			
			
		}
		
		//Now add the row context menus
		foreach($this->row_context as $name => $label)
		{
			//If a row context entry exists for this name
			if( isset($row[$name]) )
			{
				$link = $row[$name];
				$output .= "<tr><td>".anchor(site_url($link) , $label)."</td><td>".anchor( site_url($link) , '[+]' , 1)."</td></tr>";
			}
		}
		
		//If there are some links in context menu :) , then only create an element for it , otherwise not :)
		if($count > 0)
		{
			$a = $output;
			
			$output = '';
			//Standards dont mention relative/absolute settings for table elements , hence this hack
			$output .= "<div class=\"context_menu\">";
			$output .= "<span class=\"context_menu_on\" >".translate('Menu')."</span>";
			$output .= "<div>";
			//$count--;
		
			$output .= "<table>";
			
			$output .= $a;
			
			$output .= "</table>";
			$output .= "</div>";
			$output .= "</div>";
		}
		
		else
		{
			$output = '-';
		}
		
		$this->last_context_menu_count = $count;
		
		return $output;
	}
	
	/**
		Function to print a set of data on the screen
		* Takes rset to be printed as parameter
		* Adds sorted class to sorted column
		* Adds search highlighting by making characters bold
		* Changes newlines to <br />
	*/
	function print_rset_list()
	{
		$output = "<br />  Implement print_rset_list in your class <br /><br />";
		return $output;
	}
	
	function print_rset_smart()
	{
		$this->bm->start('print_rset');
		
		$sortby = G('sortby', $this->primary_key);
		
		$view_fields = $this->get_view_fields();
		
		//Process before viewing
		$this->process_view_data();
		
		$count = $this->result_count;
		
		$can_edit = $this->get_permission('edit');
		
		$this->load->library('uri');
		
		if(strlen(G('pull_field')) and strlen(G('pull_value')) and $this->class_name == $this->uri->get_class())
		{
			$pull_field = G('pull_field');
			$pull_value = G('pull_value');
			
			$str = "pull_field=$pull_field&amp;pull_value=$pull_value";
		}
		
		//First print the data rows
		foreach($this->rset as $c => $row)
		{
			$orig_row = $this->orig_rset[$c];
			
			if($this->print_checkbox)
			{
				//Checkbox should be made using orig_row values since row values might be modified in process view data  , e.g. making a link
				$output .= "<tr><td><input type=\"checkbox\" name=\"id[]\" value=\"{$orig_row[$this->primary_key]}\" class=\"row_selector\" /></td>";
			}
			
			
			//Now the context menu for each entry
			$output .= "<td>";
			/**
				The progressive z-index hack for IE 6/7
			*/
			
			//Standards dont mention relative/absolute settings for table elements , hence this hack
			$output .= "<div class=\"context_menu\">";
			$output .= "<span class=\"context_menu_on\" >".translate('Menu')."</span>";
			$output .= "<div>";
			$count--;
			
			$output .= "<table>";
				
			if( $can_edit )
			{
				$label = translate('Edit');
				$link = "{$this->class_name}/edit?{$this->primary_key}={{$this->primary_key}}&amp;$str";
				
				/*
					What is being done here ??
				*/
				$link = preg_replace('@\{([^\{\}]*)\}@sie' , "\$orig_row['\${1}']" , $link);
				$output .= "<tr><td>".anchor($link , $label, 0, array('class'=>'editbutton'))."</td><td>".anchor($link , '[+]' , 1)."</td></tr>";
				
			}
			
			if(is_array($this->context_menu))
			{
				foreach($this->context_menu as $name => $prop)
				{
					$label = $prop['label'];
					$link = $prop['link'];
					
					$link = preg_replace('@\{([^\{\}]*)\}@sie' , "\$orig_row['\${1}']" , $link);
					$output .= anchor($link , $label);
				}
				
			} 
			
			$output .= "</table>";
			$output .= "</div>";
			$output .= "</div>";
			
			$output .= "</td>";
			
			//Popup information box
			if(is_array($this->view_fields_a) and count($this->view_fields_a))
			{
			
				$output .= "<td>";
				$output .= "<div class=\"context_menu\">";
				$output .= "<span class=\"context_menu_on\" >".translate('Info')."</span>";
				$output .= "<div class=\"additional_information\">";
				$output .= "<h1>".translate('Additional Information')."</h1>";
				$output .= "<table class=\"info\">";
				foreach($this->view_fields_a as $field => $prop)
				{
					$label = $prop['label'];
					$value = $row[$field];
					
					$output .= "<tr><th>$label : </th><td>".nl2br($value)."</td></tr>";
				}
				$output .= "</table>";
				$output .= "</div>";
				$output .= "</div>";
				$output .= "</td>";
			}
			//PRINT THE PRE HEADING VALUES
			foreach($this->pre_head as $h => $v)
			{
					$output .= "<td>{$row[$v]}</td>";
			}
			//PRINT THE MAIN HEADING VALUES
			foreach ( $view_fields as $field => $prop )
			{
				//$label = $view_field['label'];
				$type = $prop['type'];
				
				//SORTED MARK CLASS
				$class = array();
				$class[] = ($sortby == $field) ? 'sorted' : '';
				$class[] = ($prop['class']) ? $prop['class'] : '';
				$classes = 'class="'.implode(" ", $class).'"';
				//make the matching part bold just before display - dont process row set for this
				
				$value = $row[$field];
				
				$minor_fields="<div class=\"minor_fields\">";
				foreach($prop['additional_fields'] as $minor_field => $minor_array)
				{
					$minor_classes = "";
					$label = "";
					if(is_array($minor_array))
					{
						$minor_classes = $minor_array['css_class'];
						$text = $row[$minor_field];
						if($minor_array['show_label'] == 'false') $label = "";
						else $label = make_title($minor_field).":";
					}
					else
					{
						$text = $row[$minor_array];
						$label = make_title($minor_array).":";
					}
					$minor_fields .= "<span class=\"$minor_classes\"><strong>$label</strong>$text</span>";
				}
				
				/*
				if($this->called_method == 'quick_search')
				{
					$value = preg_replace("@{$this->quick_search_term}@si" ,"<b>$0</b>" , $value);
				}*/
				
				//CHANGE NEW LINES TO <BR> FOR PROPER DISPLAY
				$value = nl2br($value);
				
				$output .= "<td $classes>$value<br />$minor_fields</td>";
			}
			
			//PRINT POST HEADING VALUES
			foreach($this->post_head as $h => $v)
			{
					$output .= "<td>{$row[$v]}</td>";
			}
			
			//ROW COMPLETE
			$output .= "</tr>\n";
		}
		$this->bm->stop('print_rset');
		
		return $output;
	}
	
	/**
		@brief
		Print the footer of a data grid , totals and grand totals
		
		@details
		This function may be over-ridden , for example to change the total and grand total
		based on certain criterias
	*/
	function print_footer()
	{
		$class = $this->class_name;
		
		//If no summations to print in the footer then return
		if(!count($this->rset_sums))
		{
			return;
		}
		
		//Start printing the footer
		$output .= "<tr class=\"summation\">";
		
		//Print Checkbox
		if($this->get_config('print_checkbox') !== false)
		{
			$output .= "<td data-field_name=\"checkbox\"></td>";
		}
		
		//For Menu
		if($this->get_config('print_context_menu') !== false)
		{
			$output .= "<td data-field_name=\"context_menu\"></td>";
		}
		
		if(count($this->view_fields_a) and $this->get_config('print_info_box') !== false)
		{
			$output .= "<td data-field_name=\"info_box\"></td>";
		}
		
		//PRE HEADINGS
		foreach($this->pre_head as $h => $v)
		{
			$output .= "<td data-field_name=\"prehead_$h\"></td>";
		}
		$view_fields = $this->get_view_fields();
		
		//MAIN HEADINGS
		foreach($view_fields as $field => $prop) 
		{
			$label = translate($prop['label']);
			
			$output .= "<td data-field_name=\"$field\">";
			
			if(isset($this->rset_sums[$field]))
			{
				$currency_class="";
				$rset_sum = $this->rset_sums[$field];
				
				if($rset_sum < 0) 
				{
					$currency_class = "negative";
				}
				
				$decimal_places = (int)$this->all_view_fields[$field]['decimal_places'];
				$type = $this->all_view_fields[$field]['type'];
				
				if($type == 'currency')
				{
					$ld = localeconv();
					$currency_symbol = trim($ld['currency_symbol']);
					if ($currency_symbol === '' || $currency_symbol === '?') {
						$currency_symbol = 'S$';
					}
				}
				
				$output .=  "<span class=\"currency $currency_class\">$currency_symbol".ltrim(money_format("%!.{$decimal_places}n" , $rset_sum ))."</span>";
			}
			
			$output .= "</td>\n";
		}
		
		//POST HEADINGS
		foreach($this->post_head as $h => $v)
		{
			$output .= "<td></td>";
		}
		
		$output .= "</tr>";
		
		//Grand Totals please !!
		if( $this->get_option('display_grand_total') )
		{
			//Start printing the footer
			$output .= "<tr class=\"summation\">";
			
			//Print Checkbox
			if($this->get_config('print_checkbox') !== false)
			{
				$output .= "<td></td>";
			}
			
			//For Menu
			if($this->get_config('print_context_menu') !== false)
			{
				$output .= "<td></td>";
			}
			
			if(count($this->view_fields_a) and $this->get_config('print_info_box') !== false)
			{
				$output .= "<td></td>";
			}
			
			//PRE HEADINGS
			foreach($this->pre_head as $h => $v)
			{
				$output .= "<td></td>";
			}
			
			
			$view_fields = $this->get_view_fields();
			
			//MAIN HEADINGS
			foreach($view_fields as $field => $prop) 
			{
				$label = translate($prop['label']);
				
				$output .= "<td>";
				
				if(isset($this->rset_sums[$field]))
				{
					$currency_class="";
										
					//Get the grandtotal of this field ...
					$grand_total = $this->grand_totals[$field];
					
					if($rset_sum < 0) 
					{
						$currency_class = "negative";
					}
					
					$decimal_places = (int)$this->all_view_fields[$field]['decimal_places'];
					$output .=  "<span class=\"currency $currency_class\">".ltrim(money_format("%!.{$decimal_places}n" , $grand_total ))."</span>";
					
					//$output .=  "<span class=\"currency $currency_class\">".money_format('%!i', $grand_total)."</span>";
				}
				
				$output .= "</td>\n";
			}
			
			//POST HEADINGS
			foreach($this->post_head as $h => $v)
			{
				$output .= "<td></td>";
			}
			
			$output .= "</tr>";
		}
		
		
		return $output;
	}
	
	/**
		@brief
		Method to echo the field values of a particular row from a table
		
		@details
		It calls another worker function
	*/
	function details()
	{
		$this->check_permission(__METHOD__);
		
		$id = G('id');
		$key = G('key' , $this->primary_key);
		
		if(is_ajax_request())
		{
			echo $this->_details($id , $key , 'json');
		}
		else
		{
			echo $this->_details($id , $key , 'html');
		}
		
	}
	
	/**
		@brief
		Worker function to fetch details table for an entry in html or json format
	*/
	function _details($value , $key = 'id' , $mode = 'html')
	{
		$this->prepare_dml();
		
		$pf = $this->get_field_from_alias($key);
		$this->dml->where("$pf = '$value'");
		
		$query = $this->dml->generate_query();
		//$result = $this->db->query($query);
		
		$this->fetch_result_set($query);
		
		//$this->process_view_data();
		
		//$r = $this->rset[0];
		
		//$this->result_row = $r;
		
		//no process view data in json , it will add span tag to numeric fields
		if( $mode == 'json' )
		{
			$r = $this->rset[0];
		
			$this->result_row = $r;
		
			return json_encode($r);
		}
		else if($mode == 'html')
		{
			$this->process_view_data();
		
			$r = $this->rset[0];
		
			$this->result_row = $r;
			
			
			$view_fields = $this->get_view_fields();
			
			$o = "<h1>{$this->module}#$value Details</h1>";
			$o .= "<div class=\"details_box super_width\">";
			$o .= "<table class=\"super_width\">";
			
			$c = 0;
			foreach($this->get_view_fields() as $f => $prop)
			{
				$label = $prop['label'];
				
				if($c%2 == 0)
				{
					$o .= "<tr>";
				}
				
				$o .= "<td><b>$label</b></td><td>{$r[$f]}</td>";
				
				$c++;
				if($c%2 == 0)
				{
					$o .= "</tr>";
				}
			}
			
			//Additional td if one fell short for a row
			if($c%2 != 0)
			{
				$o .= "<td></td><td></td></tr>";
			}
			
			$o .= "</table></div>";
			return $o;
		}
	}
	
	function _details_table($value , $key = '')
	{
		$this->prepare_dml();
		
		if($key == '')
		{
			$key = $this->primary_key;
		}
		
		$pf = $this->get_field_from_alias( $key );
		$this->dml->where("$pf = '$value'");
		
		$query = $this->dml->generate_query();
		
		$result = $this->db->query($query);
		
		$r = mysqli_fetch_array($result);
		$view_fields = $this->get_view_fields();
		
		$o = "<h1>{$this->module}#$id Details</h1>";
		$o .= "<table class=\"normal\">";
		
		foreach($this->get_view_fields() as $f => $prop)
		{
			$label = $prop['label'];
			
			$o .= "<tr><td>$label</td><td>{$r[$f]}</td></tr>";
		}
		
		$o .= "</table>";
		
		return $o;
	}
	
	
	/**
		Echo a unit table which can be used by say pulley in other modules
	*/
	function unit_table($id)
	{
		$this->prepare_dml();
		$pf = $this->get_field_from_alias($this->primary_key);
		$this->dml->where("$pf='$id'");
		
		$query = $this->dml->generate_query();
		
		$this->fetch_result_set($query);
		$this->process_view_data();
		
		$p = $this->rset[0];

		$v = $this->get_all_view_fields();
		
		$data = array('p' => $p, 'v' => $v, 'id' => $id);
		// Load the View
		$this->load_view('unit_table', $data);
	}
	
	/**
		This method is used to load secondary module tables on edit and details page of an entry of current module
		#:-S , phew
	*/
	function load_secondary_modules($pkv)
	{
		$s = $this->secondary_modules;
		
		/*
			Load other modules according to rules
		*/
		$sc = array();
		$rules = array();
		$so = array();
		foreach($s as $m => $f)
		{
			if(is_string($f))
			{
				$params = array();
				$sc[] = $t =  $this->load->controller($m);
					
				$f2 = $t->get_field_from_alias($f);
				
				$c = "$f2='$pkv'";
				//Push the filter clause in the global where array of the object
				$t->dmlobject['where'][] = $c;
				$params['key'] = $pkv;
				$params['controller'] = $this->class_name;
				$params['section'] = $m;
				$so[$m] = $t->mini_view($params);
			}
			
			if(is_array($f))
			{
				$params = array();
				$sc[] = $t =  $this->load->controller($m);
					
				$f2 = $t->get_field_from_alias($f['join_field']);
				
				$c = "$f2='$pkv'";
				//Push the filter clause in the global where array of the object
				$t->dmlobject['where'][] = $c;
				$params['key'] = $pkv;
				$params['controller'] = $this->class_name;
				$params['section'] = $m;
				$so[$m] = $t->mini_view($params);
			}
		}
		
		ob_start();
		
		echo "<div class=\"secondary_tables\"><ul class=\"tabbed\">";
		foreach($so as $m => $o)
		{
			echo "<li>".ucfirst(translate($m))."</li>";
		}
		echo "</ul><div>";
		foreach($so as $m => $o)
		{
			echo "<div id=\"mini-$m\" class=\"mini_box\">
					<h1>".ucfirst(translate($m))." entries ";
			
			//Print add buttons only when linked
			if($s[$m]['linked'] !== false)
			{
				echo "<a href=\"$m/add?pull_field={$s[$m]}&amp;pull_value=$pkv\" class=\"add_button\"><span class=\"add_icon\">+</span>Create New</a>
						<a href=\"$m/view?pull_field={$s[$m]}&amp;pull_value=$pkv\" class=\"toolbar_button\">Full Page View</a>";
			}
			
			echo "</h1>
					$o
			</div>";
		}
		echo "</div></div>";
		
		$content = ob_get_contents();
		ob_end_clean();
		
		return $content;
	}
	
	function get_secondary_module($m , $pkv)
	{
		$s = $this->secondary_modules;
		
		/*
			Load other modules according to rules
		*/
		$sc = array();
		$rules = array();
		$so = array();
		
		$f = $s[$m];
		
		if(is_string($f))
		{
			$join_field = $f;
		}
		
		if(is_array($f))
		{
			$join_field = $f['join_field'];
		}
		
		$params = array();
			$sc[] = $t =  $this->load->controller($m);
				
			$f2 = $t->get_field_from_alias($join_field);
			
			$c = "$f2='$pkv'";
			//Push the filter clause in the global where array of the object
			$t->dmlobject['where'][] = $c;
			$params['key'] = $pkv;
			$params['controller'] = $this->class_name;
			$params['section'] = $m;
			
			$o = $t->mini_view($params);
		
		ob_start();
		
		echo "<div id=\"mini-$m\" class=\"mini_box mini_view\" data-class=\"{$this->class_name}\" data-section=\"$m\" data-join_field=\"$join_field\" data-key=\"$pkv\">
				<h1>".translate(make_title($m))." entries ";
		
		//Print add buttons only when linked
		if($s[$m]['linked'] !== false AND $t->get_config('disable_add') !== 1)
		{
			/*echo "<a href=\"$m/add?pull_field={$s[$m]}&amp;pull_value=$pkv\" class=\"add_button\"><span class=\"add_icon\">+</span>Create New</a>
					<a href=\"$m/view?pull_field={$s[$m]}&amp;pull_value=$pkv\" class=\"toolbar_button\">Full Page View</a>
					<a class=\"toolbar_button mini_view_refresh\">Refresh</a>
					";*/
			
			echo "<a class=\"add_button\"><span class=\"add_icon\">+</span>Create New</a>";
					//<a href=\"$m/view?pull_field={$s[$m]}&amp;pull_value=$pkv\" class=\"toolbar_button\">Full Page View</a>
					
					//";
		}
		echo "<a class=\"toolbar_button mini_view_refresh\">Refresh</a>";
		
		echo "</h1>
				$o
		</div>";
		
		$content = ob_get_contents();
		ob_end_clean();
		
		echo  $content;
	}
	
	/**
		Get a particular row by primary key value , or multiple rows
		Simple thing man :)
	*/
	function get_by_id($id)
	{
		$this->prepare_dml();
		
		$pf = $this->get_field_from_alias( $this->primary_key );
		
		if(is_array($id))
		{
			$ids = implode(' , ' , $id);
			$this->dml->where("$pf IN ($ids)");
		}
		else
		{
			$this->dml->where("$pf = '$id'");
		}
		
		$query = $this->dml->generate_query();
		//echo $query;
		
		$result = $this->db->query( $query );
		$rows = array();
		
		if(mysqli_num_rows($result))
		{
			if(is_array($id))
			{
				while($r = mysqli_fetch_assoc($result))
				{
					$_id = $r[ $this->primary_key ];
					//use the id value as index
					$rows [ $_id ] = $r;
				}
				
				return $rows;
			}
			else
			{
				$r = mysqli_fetch_assoc($result);
			
				return $r;
			}
		}
		
		return false;
	}
	
	/**
		@brief
		Get a particular column by ids
	*/
	function get_column_by_id($column , $ids)
	{
		$ids = to_array($ids);
		
		$this->prepare_dml();
		
		$pf = $this->get_field_from_alias( $this->primary_key );
		$column_field = $this->get_field_from_alias( $column );
		
		$this->dml->clear_select();
		$this->dml->select(array('column_val' => $column_field , 'id' => $pf));
		
		$ids = implode(' , ' , $ids);
		$this->dml->where("$pf IN ($ids)");
				
		$query = $this->dml->generate_query();
		//echo $query;
		
		$result = $this->db->query( $query );
		
		$vals = array();
		
		if(mysqli_num_rows($result))
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$_id = $r[ 'id' ];
				
				$vals[$_id] = $r['column_val'];
			}
		}
		
		return $vals;
	}
	
	//Function to generate distinct links
	function generate_distinct_links($field)
	{
		$dml = new DML($this->table);
		
		//If there is view code available the use it
		if(is_array($this->view_code))
		{
			$dml->init_view_code($this->view_code);
		}
		
		$dml->clear_select();
		$f = 'DISTINCT(' . $this->get_field_from_alias($field) . ')' ;
		$dml->select('value', $f);
		$query = $dml->generate_query();
		
		$result = $this->db->query($query);
		
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				if($r['value'])
				{
					//$url = site_url("{$this->class_name}/quick_search?term={$r['value']}&amp;fields[]=$field");
					$url = site_url("{$this->class_name}/search?term={$r['value']}&fields[]=$field&cmode=&_search_type=quick");
					$output .= "<a href=\"$url\">{$r['value']}</a>";
				}
			}
			return $output;
		}
	}
	
	function calendar()
	{
		$current_month = $_GET['month'] ? $_GET['month']:date("n");
		$current_year = $_GET['year'] ? $_GET['year']:date("Y");

		
		$fields = $this->get_all_view_fields();
		foreach($fields as $key => $value)
		{
			$this->prepare_dml();
			//Field to count
			$count_field = $this->get_field_from_alias("id");
			$this->dml->select("count", "COUNT($count_field)");
			
			if($value['type'] == "datetime" || $value['type'] == 'date')
			{
				//Get the field name from the alias
				$alias = $key;
				$field = $this->get_field_from_alias($key);
				$heading = ucfirst($alias);
				
				//Select the calendar_date, calendar_day
				$this->dml->select("calendar_date", "DATE_FORMAT($field, '%Y-%m-%e')");
				$this->dml->select("calendar_day", "DATE_FORMAT($field, '%e')");
				
				//Group by the calendar day
				$this->dml->set_group_by("DATE_FORMAT($field, '%Y%m%d')");
				
				//Where clause for current month
				$this->dml->where("DATE_FORMAT($field, '%Y%c') = $current_year$current_month");
				
				$this->dml->no_limit();
				
				$query = $this->dml->generate_query(); // Generate query
				$calendars[] = $this->calendar_data($query); //generate calendar data
				$calendar_data[] = array('class'=>$this->class_name, 'params' => "c1_field=$alias", 'name'=>$heading);
			}
		}
		$pallete = array("blue", "orange", "green", "red", "brown", "gray");
		$printed_calendar = $this->process_calendar_set($calendars, $calendar_data, $pallete); // Print calendar - query sent. this func calls the calendar_data with the query.
		
		$data['title'] = $this->module." > calendar";
		$data['content'] = $printed_calendar;
		$this->load->view('basict' , $data);
	}
	
	function calendar_data($query)
	{
		$result = $this->db->query($query);
		$calendar = array();
		while($r = mysqli_fetch_assoc($result))
		{
			$calendar[$r['calendar_day']] = $r['count'];
		}
		return $calendar;
	}
	
	function process_calendar_set($calendars, $calendar_data, $pallete = array("blue"))
	{
		$current_month = $_GET['month'] ? $_GET['month']:date("n");
		$current_year = $_GET['year'] ? $_GET['year']:date("Y");
		
		$previous_month = $current_month -1;
		$previous_year = $current_year;
		if($previous_month == 0)
		{
			$previous_month = 12;
			$previous_year = $current_year -1;				
		}
		$next_month = $current_month +1;
		$next_year = $current_year;
		if($next_month == 13)
		{
			$next_month = 1;
			$next_year = $current_year +1;				
		}
		
		$content = "<div id=\"input_box\">";
		$content .= "<div class=\"main\"><div id=\"calendar\" class=\"contain\">";
	
		$content .= "<div class=\"canvas\"><div class=\"calendar_head\">Sunday</div></div>";
		$content .= "<div class=\"canvas\"><div class=\"calendar_head\">Monday</div></div>";
		$content .= "<div class=\"canvas\"><div class=\"calendar_head\">Tuesday</div></div>";
		$content .= "<div class=\"canvas\"><div class=\"calendar_head\">Wednesday</div></div>";
		$content .= "<div class=\"canvas\"><div class=\"calendar_head\">Thursday</div></div>";
		$content .= "<div class=\"canvas\"><div class=\"calendar_head\">Friday</div></div>";
		$content .= "<div class=\"canvas\"><div class=\"calendar_head\">Saturday</div></div>";
		
		//Empty days
		for($i = 0; $i < date("w", mktime(0, 0, 0, $current_month, 1, $current_year)); $i++)
		{
			$content .= "<div class=\"canvas\"><div class=\"calendar_day empty_day\">&nbsp;</div></div>";
		}

		for($i = 1; $i <= cal_days_in_month(CAL_GREGORIAN, date("m"), date("y")); $i++)
		{
			$display_date = ($i < 10) ? "0$i":$i;
			$current_day = ($i < 10) ? "0$i":$i;
			$current_date = "$current_year-$current_month-$current_day";
			if($current_date == date("Y-n-d"))
			{
				$class = "today";
			}
			else
			{
				$class = "";
			}
		
			$content .= "<div class=\"$class canvas\"><div class=\"calendar_day\"><span class=\"display_date\">$display_date</span>";
			$entry = false;
			$pallete_count = count($pallete);
			foreach($calendars as $key => $calendar)
			{
				$colorindex = ($key)%$pallete_count;
				$colorclass = $pallete[$colorindex];
				if($calendar[$i])
				{
					parse_str($calendar_data[$key]['params'], $params);
					$content .= "<a class=\"$colorclass\" href=\"{$calendar_data[$key]['class']}/search?fields[]={$params['c1_field']}&amp;operators[]=%3D&amp;terms[]=$current_date&amp;submit=Search&amp;module-view={$this->class_name}\">{$calendar[$i]}</a>";
					$entry = true;
				}
			}
			if(!$entry)
			{
				$content .= "&nbsp;";
			}
			$content .= "</div></div>";
		}
	
		$content .= "</div></div>";
		$content .= "
		<div class=\"sidebar\">
			<h4 class=\"calendar_heading\">
				<a class=\"previous\" href=\"{$this->class_name}/calendar?month=$previous_month&year=$previous_year\">&laquo;</a>
				 ".date("F", mktime(1, 1, 1, $current_month, 1, $current_year)).", ".date("Y", mktime(1, 1, 1, $current_month, 1, $current_year))." 
				<a class=\"next\" href=\"{$this->class_name}/calendar?month=$next_month&year=$next_year\">&raquo;</a>
			</h4>";
		$content .= "<ul id=\"calendar_index\">";
		$pallete_count = count($pallete);
		foreach($calendars as $key=>$value)
		{
			$colorindex = ($key)%$pallete_count;
			$colorclass = $pallete[$colorindex];
			$content .= "<li><span class=\"$colorclass colorindex\" rel=\"$colorclass\">&nbsp;</span>{$calendar_data[$key]['name']}</li>";
		}
		$content .= "</ul>";
		$content .= "</div>";
		$content .= "</div>";
		return $content;
	}
	
	/**
		@brief
		Show secondary boxes
	*/
	function show_secondary_box($secondary_controller , $primary_id)
	{
		$s = $this->secondary_modules;
		
		$f = $s[$secondary_controller];
		
		$params = array();
		
		$t =  $this->load->controller($secondary_controller);
					
		$f2 = $t->get_field_from_alias($f);
				
		$c = "$f2='$primary_id'";
		
		//echo $c;
		//Push the filter clause in the global where array of the object
		
		$t->dmlobject['where'][] = $c;
		
		$params['key'] = $primary_id;
		$params['controller'] = $this->class_name;
		$params['section'] = $m;
		
		$html = $t->mini_view($params);
		//echo $html;
			
		$j = array(
			'html' => $html ,
			'result_count' => $result_count ,
			'start' => $start ,
			'limit' => $limit ,
		);
		
		echo json_encode($j);
	}
}



//End display.php
