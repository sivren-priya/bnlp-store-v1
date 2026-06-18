<?php
/**
	Standard Controller for Pages like Home , Help etc
*/
class page extends Controller
{
	function page()
	{
		parent::Controller();
	}
	/**
		Index page(default) opens up the dashboard
	*/
	function index()
	{
		$this->dashboard();
	}
	function analytics()
	{
		$this->dashboard();
	}
	
	//FUNCTION TO LOAD HOMEPAGE
	function home()
	{
		//Generate front dashboard
		ob_start();
		if($category_id == "0")
		{
			$this->print_calendar_dashboard();
		}
		else
		{
			echo "baba";
			$this->print_dashboard($category_id);
		}
		
		$content = ob_get_contents();
		ob_end_clean();
		
		$data = array('title' => 'Dashboard' , 'content' => $content);
		$this->load->view('basic' , $data);
	}
	
	/**
		@brief
		Calls the dashboard printing function to draw a dashboard. By default the first one.
		
		@author Prasshhant Pugalia
		@param category_id ID of the dashboard(category)
		@return Displays the entire dashboard on the browser
	*/
	function dashboard($category_id='1')
	{
		//Generate front dashboard
		ob_start();

		if(!$this->access->get_permission("reports", "disable_dashboard") || is_admin() || is_root())
			$this->print_dashboard($category_id);
		
		$content = ob_get_contents();
		ob_end_clean();
		
		$data = array('title' => 'Dashboard' , 'content' => $content);
		$this->load->view('basic' , $data);
	}
	
	/**
		@brief
		Prints a dashboard. By default the first one.
		
		@author Prasshhant Pugalia
		@param category_id ID of the dashboard(category)
		@return Displays the entire dashboard on the browser
	*/
	function print_dashboard($category_id = '1')
	{
		$category_id = $this->db->mres($category_id);
		
		//Get the dashboard categories - Only those which have some dashlets inside them
		$dashboards = $this->db->get_rows("SELECT * FROM vt_dashboards WHERE id IN (SELECT distinct dashboard_id FROM vt_dashlets WHERE mode != 'bmk')");
		
		//Get the dashlets - of that dashboard, which are enabled and mode is 
		$query = "SELECT d.* , dc.name as category 
		FROM vt_dashlets as d , vt_dashboards as dc 
		WHERE d.dashboard_id = dc.id 
			AND mode != 'bmk' 
			AND dashboard_id = $category_id 
			AND is_enabled = 1
		ORDER BY d.id";
		
		$result = $this->db->query($query);
		/*NEW CODE STARTS HERE BY MANOJ*/
			/*
			$roles = session_get('role_label');
			$role_id = $this->db->get_first("SELECT id from vt_roles where name='$roles'");
			*/
		/*NEW CODE ENDS HERE*/
		if(mysqli_num_rows($result))
		{
			$dashboxes = array();
			$ids = array();
			while($r = mysqli_fetch_array($result))
			{
				$category = $r['category'];
				$name = translate($r['name']);
				$mode = $r['mode'];
				$ids[$name] = $dashbox_id = $r['id'];
				
				$info = array(
					'class' => $r['class'] , 
					'method' => $r['method'] , 
					'params' => $r['params']
				);
				
				$class = $r['class'];
				
				//now check permissions please using mode and class:method
				if(($mode == 'cgp' or $mode == 'ctl') and $this->access->has_permission($class , 'cumulation') === false)
				{
					continue;
				}
				
				//Statistics , Cumulation Tables and Cumulation Graphs
				$dashboxes[$category][$mode][$name] = $this->make_dashbox($name , $info , $mode, $dashbox_id);
				################CODE TO MANAGE PERMISSIONS FROM GRID############
				/*$vt_method_id = 0;
				$m_name = $r['name'];
				$m_id = $this->db->get_first("SELECT id from vt_methods where name='$m_name' and class_id=12");
				if($m_id){

					$vt_method_id = $this->db->get_first("SELECT id from vt_permissions where role_id=$role_id and permission=1 and method_id = $m_id");
				
				}

				if($vt_method_id==0){
					$dashboxes[$category][$mode][$name] = $m_name.': No Permission';
				}else{
					
					$dashboxes[$category][$mode][$name] = $this->make_dashbox($name , $info , $mode, $dashbox_id);
				}*/
				################CODE TO MANAGE PERMISSIONS FROM GRID############
			}
		}
		
		//the whole div containing all tabs
		echo "<div id=\"dashboard_content\" class=\"tabbed_pages\">";
		
		//The tab headings
		echo "<ul id=\"input_page_h\">";
		foreach($dashboards as $value)
		{
			$style = ($category_id == $value['id']) ? "class=\"active\"" : '';
			echo "<li $style><a href=\"". site_url("page/dashboard/{$value['id']}") . "\">" . translate($value['name']) . "</a></li>";
		}
		$style = ($category_id == "0") ? "class=\"active\"" : '';
 		//echo "<li $style><a href=\"?category_id=0\">".translate('Calendar')."</a></li>"; //Hidden till development finishes on calendar
		
		if(get_option('enable_messaging') == 1)
		{
			echo "<li $style><a href=\"". site_url('page/message_center')."\">".translate('Message Center')."</a></li>";
		}
		
		echo "</ul>";
		
		
		//The page sets
		echo "<div id=\"input_box\">";
		$c = 0;
		foreach($dashboxes as $category => $modes)
		{
			//$style = ($c > 0) ?  "style=\"display:none;\"" : '';
			//$style = "style=\"display:none;\"";
			
			//Create a new div for page
			echo "<div class=\"input_page\" $style>";
			echo "<h2>".translate("$category Dashboard")."</h2>";
			ksort($dashboxes[$category]);
			
			echo "<div class=\"main\">";
			
			/*
				cgp - Cumulation Graphs
			*/
			echo "<div class=\"dashboard_section\">";
			//echo "<h1 class=\"input_section_h\">Cumulation Graphs</h1>";
			echo "<div class=\"input_section_fields dashboxes\">";
				
			echo "<ul>";
			foreach($modes['cgp'] as $name => $content)
			{
				$output = $content[0];
				$link = $content[1];
				echo "<li><div class=\"dashcontent\">$content</div></li>";
			}
			echo "</ul>";
		
			echo "</div>";
			echo "</div>";
			
			
			/*
				udg - User Defined Graphs
			*/
			echo "<div class=\"dashboard_section\">";
			//echo "<h1 class=\"input_section_h\">Cumulation Graphs</h1>";
			echo "<div class=\"input_section_fields dashboxes\">";
				
			echo "<ul>";
			foreach($modes['udg'] as $name => $content)
			{
				$output = $content[0];
				$link = $content[1];
				echo "<li><div class=\"dashcontent\">$content</div></li>";
			}
			echo "</ul>";
		
			echo "</div>";
			echo "</div>";
			
			
			/*
				ctl - Cumulation Tables
			*/
			echo "<div class=\"dashboard_section\">";
			//echo "<h1 class=\"input_section_h\">Cumulation Tables</h1>";
			echo "<div class=\"input_section_fields dashboxes\">";
				
			echo "<ul>";
			foreach($modes['ctl'] as $name => $content)
			{
				$output = $content[0];
				$link = $content[1];
				echo "<li><div class=\"dashcontent tableparent\">$content</div></li>";
			}
			echo "</ul>";
		
			echo "</div>";
			echo "</div>";
			
			echo "</div>";
			
			echo "<div class=\"sidebar\">";
			
			/*
				sts - Statistics - COUNT , SUM , AVERAGE , MAXIMUM , MINIMUM
			*/
			echo "<div class=\"countbox dashboard_section\">";
			echo "<h1 class=\"heading\">".translate('Statistics')."</h1>";
			echo "<div class=\"input_section_fields\">";
			echo "<ul>";
			
			$c = 0;
			$i = 100; //For Z-index - IE issue. Decremental Z-Index so that the Actions dont hide behind the LI below
			foreach($modes['sts'] as $name => $content)
			{
				$count = $content[0];
				$link = $content[1];
				//echo "<li class=\"contain\" style=\"z-index: $i\">";
				echo "<li class=\"contain\">";
				echo "<span class=\"fr\">$count</span>";
				echo "<span class=\"fl\"><a href=\"$link\">".translate($name)."</a></span>";
				echo "<span class=\"actions\"><a href=\"#\" class=\"delete dashlet_remove\" data-id=\"{$ids[$name]}\">Delete</a></span>";
				//echo "<div class=\"clr\"></div>";
				echo "</li>";
				$i--;
			}
			echo "</ul>";
			echo "</div>";
			echo "</div>";
			
			
			$all = array();
			if(is_array($modes['tal']))
			{
				$all = $modes['tal'];
			}
			if(is_array($modes['cal']))
			{
				$all = array_merge($all , $modes['cal']);
			}
			
			if(count($all))
			{
				/*-------------------------
					Alerts Tabular and Cumulative
				-------------------------*/
				echo "<div class=\"countbox dashboard_section\">";
				echo "<h1 class=\"heading\">".translate('Alerts')."</h1>";
				echo "<div class=\"input_section_fields\">";
				echo "<ul>";
				
				
				
				$c = 0;
				$i = 100; //For Z-index - IE issue. Decremental Z-Index so that the Actions dont hide behind the LI below
				foreach($all as $name => $content)
				{
					$status = $content['status'];
					$link = $content['link'];
					//Either YES or boolean true
					if($status == 'YES' or $status === true)
					{
						echo "<li class=\"contain\" style=\"z-index: $i\">";
						//echo "<span class=\"fr\">$count</span>";
						echo "<span class=\"fl\"><a href=\"$link\">".translate($name)."</a></span>";
						
						//Delete link
						echo "<span class=\"actions\"><a href=\"#\" class=\"delete dashlet_remove\" data-id=\"{$ids[$name]}\">Delete</a></span>";
						echo "</li>";
						$i--;
					}
				}
				echo "</ul>";
				echo "</div>";
				echo "</div>";
			}
			//Alerts end
			
			echo "</div>"; //Sidebar end
			
			echo "<div style=\"clear:both;\"></div>";
			echo "</div>";
			$c++;
		}
		echo "</div></div>";
	}
	
	/**
		Prints a Global Calendar on the Home page.
		@author Puneet Pugalia
		@return Displays the entire Calendar on the Home page
		@todo out of use. Needs to be fixed and brought back on the dashboard. Decide whether to use Google Calendar or Custom Calendar Or to integrate both
		@warning function name has been renamed to print_calendar_dashboard2 so that its not called on the home page. Currently OUT OF USE. Logic is very old and dashboard protocols were changed later.
	*/
	function print_calendar_dashboard2()
	{
		/*
			Print the navigation
		*/
		//Get the dashboard categories
		$result = $this->db->query("SELECT * FROM vt_dashboards");
		if(mysqli_num_rows($result))
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$dashpages[] = $r;
			}
		}
		//Print the categories as tab headings
		echo "
		<div id=\"dashboard_content\" class=\"tabbed_pages\">
			<ul id=\"input_page_h\">";
		foreach($dashpages as $value)
		{
			$style = ($category_id == $value['id']) ? "class=\"active\"" : '';
			echo "<li $style><a href=\"?category_id={$value['id']}\">{$value['name']}</a></li>";
		}
		$style = ($category_id == "0") ? "class=\"active\"" : '';
		echo "
			<li $style><a href=\"?category_id=0\">Calendar</a></li>
		</ul>";
		
		$result = $this->db->query("SELECT d.* FROM vt_dashboxes as d WHERE mode != '1' AND category_id = '0'");
		
		if(mysqli_num_rows($result))
		{
			$dashboxes = array();
			$ids = array();
			while($r = mysqli_fetch_array($result))
			{
				$category = $r['category'];
				$name = $r['name'];
				$mode = $r['mode'];
				$ids[$name] = $dashbox_id = $r['id'];
				$info = array('class' => $r['class'] , 'method' => $r['method'] , 'params' => $r['params']);
						
				//Statistics , Cumulation Tables and Cumulation Graphs
				$calendars[] = $this->make_dashbox($name , $info , $mode, $dashbox_id);
				$calendar_data[] = array('name' => $r['name'], 'class'=>$r['class'], 'params' => $r['params']);
			}
		}
		
		//The page sets
		echo "<div id=\"input_box\">";
		
		//Create a new div for page
		echo "<div class=\"input_page\">";
		echo "<h2>Master Calendar</h2>";
		
		echo "<div class=\"main\">";
		$pallete = array("blue", "orange", "green", "red", "brown", "gray");
		echo $this->process_calendar_set($calendars, $calendar_data, $pallete);
		echo "</div>";
		
		echo "<div class=\"sidebar\">";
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
		echo "
		<h4 class=\"calendar_heading\">
			<a class=\"next\" href=\"?category_id=0&month=$next_month&year=$next_year\">&raquo;</a>
			<a class=\"previous\" href=\"?category_id=0&month=$previous_month&year=$previous_year\">&laquo;</a>
			 ".date("F", mktime(1, 1, 1, $current_month, 1, $current_year)).", ".date("Y", mktime(1, 1, 1, $current_month, 1, $current_year))." 
			</h4>";
		echo "<ul id=\"calendar_index\">";
		$pallete_count = count($pallete);
		foreach($calendars as $key=>$value)
		{
			$colorindex = ($key)%$pallete_count;
			$colorclass = $pallete[$colorindex];
			echo "<li><span class=\"$colorclass colorindex\" rel=\"$colorclass\">&nbsp;</span>{$calendar_data[$key]['name']}</li>";
		}
		echo "</ul>";
		echo "</div>"; //Sidebar end
		
		echo "<div style=\"clear:both;\"></div>";
		echo "</div>";
		
		echo "</div></div>";
	}
	
	/**
		This function is called by print_calendar_dashboard2(). It takes multiple dashlets saved as a calendar and plots them over the calendar by creating a table with the dates and the events plotted on each date cell.
		@author Puneet Pugalia
		@param calendars The dashlets saved as calendars
		@param calendar_data the data for each calendar dashlets
		@param pallete the color pallete for display purpose of different calendar dashlets. 
		@todo out of use. Needs to be fixed and brought back on the dashboard. Decide whether to use Google Calendar or Custom Calendar Or to integrate both
		@warning this function is triggered by print_calendar_dashboard2 which is Currently OUT OF USE.
	*/
	function process_calendar_set($calendars, $calendar_data, $pallete = array("blue"))
	{
		$content = "<div>";
		$content .= "<div id=\"calendar\" class=\"contain\">";
	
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
			$current_month = $_GET['month'] ? $_GET['month']:date("n");
			$current_year = $_GET['year'] ? $_GET['year']:date("Y");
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
	
		$content .= "</div>";
		$content .= "</div>";
		return $content;
	}
	
	/**
		@brief
		Generate the contents of a dashlet , given its mode and parameters
		
		@details
		sts - statistics
		tal - table alert
		cal - cumulative alert
		ctl - 1d cumulation table
		cgp - cumulation graph
		udg - user defined graph
	*/
	function make_dashbox($name , $info , $mode , $dashbox_id , $singlechart=false)
	{

	
		$class = $info['class'];
		$method = $info['method'];
		parse_str($info['params'] , $params);

		//Statistics - Count , Average , Sum , Maximum , Minimum
		if($mode == 'sts')
		{
			load_helper("dpvalidation");
			$o = $this->load->controller($class);
			
			$method = strlen($method) ? $method : 'view';
			
			$view_field = strlen($params['view_field']) > 0 ? $params['view_field'] : $o->primary_key;
			if ($view_field == 'total_foreigner_amount') {
				$link = " ";
				$output = array("0","");
				if (!empty(get_total_foreign_loan_os())) {
					$output = array( number_format(get_total_foreign_loan_os(),2), $link);
				}
			} else if ($view_field == 'total_foreigner_number') {
				$link = " ";
				
				$all_foreign_loan_count=get_total_foreign_loan_count();

				$output = array($all_foreign_loan_count , $link);
			} else if ($view_field == 'unique_foreigner_year') {
				$link = " ";
				$first_day_this_year = date('Y-01-01'); // hard-coded '01' for first day
				$last_day_this_year  = date('Y-12-31');
				$year_foreign_loan_count=get_foreign_loan_count_between_date($first_day_this_year, $last_day_this_year);

				$output = array($year_foreign_loan_count , $link);
			} else if ($view_field == 'unique_foreigner_month') {
				$link = " ";
				$first_day_this_month = date('Y-m-01'); // hard-coded '01' for first day
				$last_day_this_month  = date('Y-m-t');
				$monthly_foreign_loan_count=get_foreign_loan_count_between_date($first_day_this_month, $last_day_this_month);

				$output = array($monthly_foreign_loan_count , $link);
			} else {
				$vf = $o->get_field_from_alias($view_field);
				$function = strlen($params['function']) > 0 ? $params['function'] : 'COUNT';
				$termsPK=$params['terms'];
				if(!empty($termsPK)){
					if($termsPK[0]=='-90'){
						$o->view_code['where'][]="((SELECT IFNULL(SUM(principal), 0) FROM payment_schedule WHERE application_id = a.id AND deleted = 0 AND date <=NOW()) > ((SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = a.id AND cheque_dishonour !='1'  AND date <=NOW() and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0 ) - (SELECT IFNULL(SUM(principal), 0) FROM bad_debt_recoveries WHERE application_id = a.id AND deleted = 0  AND date <=NOW())))";
					}
				}
				
				$o->prepare_query($method , $params);
				
				$o->dml->clear_select();
				$o->dml->select(array('stat_val' => "$function($vf)"));
				
				$o->dml->no_limit();
				
				$query = $o->dml->generate_query();
				//echo $query."<br /><br />";
				$output = $this->db->get_first($query);
				
				//For COUNTs no decimal place , For SUM , MAX , MIN , AVERAGE there will be decimal places
				$output = $function == 'COUNT' ? money_format('%!.0i', $output) : money_format('%!i', $output);
				
				$link = site_url($class.'/'.$method.'?'.$info['params']);
				
				$output = array($output , $link);
			}
			
			
		}
		
		//TABLE ALERT
		else if($mode == 'tal')
		{
			$o = $this->load->controller($class);
			$status = $o->get_alert_status($params);
			
			//Link to page
			$link = site_url($class.'/search?'.http_build_query($params));
			$output = array('link' => $link , 'status' => $status);
		}
		
		//CUMULATIVE ALERT
		else if($mode == 'cal')
		{
			$o = $this->load->controller($class);
			$status = $o->get_alert_status_c($params);
			
			//Link to page
			$link = site_url($class.'/cumulation?'.http_build_query($params));
			$output = array('link' => $link , 'status' => $status);
		}
		
		//1D CUMULATION TABLE
		else if($mode == 'ctl')
		{
			
			$o = $this->load->controller($class);
			
			if($params['submit'] == '1D-Cumulation')
			{
				
				$link = site_url($class.'/'.$method.'?'.$info['params']);
				$output = "<span class=\"heading\"><a class=\"dashlet_delete dashlet_remove\" href=\"#\" data-id=\"$dashbox_id\">x</a><a href=\"$link\">$name</a></span>";

				$output .= $o->cumulation_1d_table($params);
				
			}
		}
		
		//CUMULATION GRAPH
		else if($mode == 'cgp')
		{
			$o = $this->load->controller($class);
			
			//if($params['submit'] == '1D-Cumulation')
			{
				
				$link = site_url($class.'/'.$method.'?'.$info['params']); 
				
				//Get the screen_width if available , otherwise default to 1024px
				if($singlechart)
				{
					$params['width'] = 600;
					$params['height'] = 400;
				}
				else
				{
					//$screen_width = get_session_option('screen_width' , 1024);
					//$params['width'] = floor((floor(floor(floor($screen_width*95/100)-12)*75/100)*50/100)-22);
					
					$output = "
					<span class=\"heading\">
						<a class=\"dashlet_delete dashlet_remove\" href=\"\" data-id=\"$dashbox_id\">x</a>
						<!--<a class=\"dashlet_maximise\" href=\"\" data-id=\"$dashbox_id\"></a>-->
						<a href=\"$link\" class=\"headinglink\">$name</a>
					</span>";
				}
				
				if($params['submit'] == '1D-Cumulation')
				{
					$output .= $o->cumulation_1d_graph($params);	
				}
				else
				{
					$output .= $o->cumulation_2d_graph($params);
				}
			}
		}
		
		/*
			User Defined Graph - udg
			In a user defined graph , a controller and one of its method is called along with the given params :D
		*/
		else if($mode == 'udg')
		{
			$o = $this->load->controller($class);

			$link = site_url($class.'/'.$method.'?'.$info['params']); 
			
			//Get the screen_width if available , otherwise default to 1024px
			if($singlechart)
			{
				$params['width'] = 600;
				$params['height'] = 400;
			}
			
			else
			{
				//$screen_width = get_session_option('screen_width' , 1024);
				//$params['width'] = floor((floor(floor(floor($screen_width*95/100)-12)*75/100)*50/100)-22);
				
				$output = "
				<span class=\"heading\">
					<a class=\"dashlet_delete dashlet_remove\" href=\"\" data-id=\"$dashbox_id\">x</a>
					<!--<a class=\"dashlet_maximise\" href=\"\" data-id=\"$dashbox_id\"></a>-->
					<a href=\"$link\" class=\"headinglink\">$name</a>
				</span>";
			}
			
			//Call the custom method ?? , that should do eh.
			$output .= $o->$method($params);	
			
		}
		
		/*
		//Calendar
		if($mode == 5)
		{
			if($params['submit'] == '1D-Cumulation')
			{
				$o = $this->load->controller($class);
				$o->prepare_dml();
			
				$date_field = $params['c1_field'];
				$value_field = $params['value_field'];
				$value_function = $params['value_function'];
				$current_month = $_GET['month'] ? $_GET['month']:date("n");
				$current_year = $_GET['year'] ? $_GET['year']:date("Y");
				
				$count_field = $o->get_field_from_alias($value_field);
				$o->dml->select("count", "$value_function($count_field)");
				$o->dml->where($o->get_search_criteria($params));
				
				//Get the field name from the alias
				$alias = $date_field;
				$field = $o->get_field_from_alias($date_field);
			
				//Select the calendar_date, calendar_day
				$o->dml->select("calendar_date", "DATE_FORMAT($field, '%Y-%m-%e')");
				$o->dml->select("calendar_day", "DATE_FORMAT($field, '%e')");
			
				//Group by the calendar day
				$o->dml->set_group_by("DATE_FORMAT($field, '%Y%m%d')");
			
				//Where clause for current month
				$o->dml->where("DATE_FORMAT($field, '%Y%c') = $current_year$current_month");
				$o->dml->no_limit();
				
				$query = $o->dml->generate_query();
				$calendar = $o->calendar_data($query);
				$output = $calendar;
			}
		}
		
		*/
		return $output;
	}
	
	/**
		FUNCTION TO LOAD HELP PAGE
	*/
	function help()
	{
		$this->load->view('help');
	}
	
	/**
		Function to get a single chart based dashlet created for ajax fetching or other purposes where a single chart is to be displayed/used
		@author Puneet Pugalia
		@todo This function uses dashbox ID which is probable converted to dashlet now. Check this function, repair it. Get the maximise feature on dashlets working and document this properly.
	*/
	function singlechart($dashbox_id)
	{
		$dashbox_id = $this->db->mres($dashbox_id);
		$result = $this->db->query("SELECT d.* FROM vt_dashboxes as d WHERE d.id = $dashbox_id");
		if(mysqli_num_rows($result) == 1)
		{
			$r = mysqli_fetch_array($result);
			$name = $r['name'];
			$mode = $r['mode'];
			
			$info = array('class' => $r['class'] , 'method' => $r['method'] , 'params' => $r['params']);
			echo $this->make_dashbox($name , $info , $mode, $dashbox_id, true);
		}
	}
	
	/**
		Function to generate a form for auto chart generation from text typed by user
		@author Puneet Pugalia
		@return Loads a basic page with a text field form and a canvas to render the chart
		@warning Experimental feature not complete yet.
	*/
	function form()
	{
		$output = '
		<form class="autochart autowrite" action="" method="get">
			<input class="original" name="" value="" autocomplete="off" />
			<input class="suggest" name="string" value="" autocomplete="off" type="text" />
			<input name="submit" value="" type="submit"/>
		</form>';
		$output .= "
		<div class='input_section_fields dashboxes'>
			<ul>
				<li style=\"height: auto; width: auto;\">
					<div class=\"dashcontent tableparent\" style='width: 675px; height: 300px; overflow: hidden;'>
						<span class=\"heading\">Magic Charting</span>
						<div id='target' style=\"height: 275px;\"></div>
					</div>
				</li>
				<li id='debug' style='width: 450px; padding: 10px 0;'></li>
				<li id='chart_code'></li>
			</ul>
		
		</div>
		";
		
		$data = array('content' => $output);
		$this->load->view('basic' , $data);
	}
	
	/**
		Renders dashlets - charts or tables based on text input.
		
		Uses keyword_processing function which contains the algorithm to understand the user inputted text to generate the chart.
		
		@author Puneet Pugalia
		@return JSON Array containing the chart and debug text
		@warning Experimental feature not complete yet.
	*/
	function charts()
	{
		if($_GET['string'])
		{
			//Get all params to make chart
			extract($this->keyword_processing());
			
			$controller = $this->chart_controller;
			$o = $this->load->controller($controller);
						
			//Search terms
			foreach($search_terms as $s=>$st)
			{
				$filters .= "grps[]=0&cons[]=AND&fields[]={$searchfields[$s]}&operators[]=LIKE&terms[]=$st&";
				$debug_filters .= "$st on {$searchfields[$s]}<br />";
			}
			if(!$filters) $filters = "grps[]=0&cons[]=AND&fields[]=ID&operators[]=LIKE&terms[]=&";
			
			//C1 and C2 Params
			$c1 = "c1_field=$c1_field&c1_function=$c1_function&graph_type=$graph_type&";
			if($c2_field)
			{
				$c2 = "c2_field=$c2_field&c2_function=&";
				$submit = "submit=2D-Cumulation&view_field=&function=";
			}
			else
			{
				$c2 = "c2_field=id&c2_function=&";
				$submit = "submit=1D-Cumulation&view_field=&function=";
			}
			
			//Value Params
			$value = "value_field=$value_field&value_function=$value_function&value_limit=$value_limit&";
			$sort = "sort_field=$sort_field&sort_order=$sort_order&";
			
			//$names[] = "$string ($value_function of $value_field on $c1_field)";
			
			//Finally All Params Defined. :):)
			$params = $filters.$c1.$c2.$value.$sort.$submit;
			
			//For debugging
			if(true)
			{
				//echo $controller."<br />";
				$debug = $filters."<br />";
				//echo "$searchterm ON $searchfield";
				$debug .= $c1."<br />";
				$debug .= $c2."<br />";
				$debug .= $value."<br />";
				$debug .= $submit."<br />";
				$debug .= $sort."<br />";
				$debug .= $mode."<br />";
				
				$debug = "
				controller = $controller <br /><br />
				value_field = $value_field <br />
				value_function = $value_function <br /><br />
				c1_field = $c1_field <br />
				c1_function = $c1_function <br /><br />
				mode = $mode<br />
				value_limit = $value_limit <br />
				graph_type = $graph_type <br /><br />
				sort_order = $sort_order <br />
				sort_field = $sort_field <br /><br />
				c2_field = $c2_field <br />
				c2_function = $c2_function <br /><br />
				Filters:<br />
				$debug_filters
				";
			}
				
			$name = $names[$k];
			$dashbox_id = '1';
			$info = array('class' => $controller , 'method' => 'cumulation' , 'params' => $params);
			
			//Statistics , Cumulation Tables and Cumulation Graphs
			parse_str($params, $data);
			$data['render_to'] = 'target';
			
			//$replaces = array("</script>", '<script type="text/javascript">');
			
			//1D chart
			if($mode == "cgp" && !$c2_field)
			{
				$gdata = $o->_cumulation_1d_data($data);
				//echo str_replace($replaces, "", $o->_generate_chart($gdata , $data));
				$chart = $o->_generate_chart($gdata , $data);
			}
			//2D chart
			elseif($mode == "cgp" && $c2_field)
			{
				$data['multiseries'] = true;
				
				$data1 = $o->_data_cumulation_2d($data);
				foreach($data1['row_data'] as $c1_name => $prop)
				{
					foreach($prop['dataset'] as $c2_name => $prop2)
					{
						$value = intval($prop2['value']);
						$gdata[$c1_name][$c2_name] = array('value' => $value , 'url' => $prop2['url']);
					}
				}
				//echo str_replace($replaces, "", $o->_generate_chart($gdata , $data));
				$chart = $o->_generate_chart($gdata , $data);
			}
			//Table
			else if ($mode == "ctl")
			{
				$chart = $o->_cumulation_1d_table($data);
			}
			
			$output = array('chart' => $chart, 'debug' => $debug);
			echo json_encode($output);
		}
	}
	
	/**
		Keyword processing algorithm to detect the kind of chart or table user wants from a string
		
		Uses GET parameter to fetch the string
		
		@return An array with parameters which are used in cumulation function to generate charts and tables.
		@warning Experimental feature not complete yet.
	*/
	function keyword_processing()
	{
		//The keyword sent by the user
		$string = $_GET['string'];
		$keywords = explode(" ", $string);
		
		//Default conventional Reporting Box form params.
		$c1_field = "";
		$c1_function = "";
		$c2_field = "";
		$c2_function = "";
		$value_field = "";
		$value_function = "";
		$value_limit = "";
		$graph_type = "";
		$sort_order = "";
		$sort_field = 'c1_val';
		
		//Get the controller fields - date_fields, value_fields, lookup_fields.
		extract($this->controller_fields($keywords));
		
		//Predefined keywords
		$date_filters = array('YEAR-MONTH-DAY' => array('daily', 'day'), 'YEAR-MONTH' => array('monthly', 'month'), 'YEAR' => array('yearly', 'year'), 'MONTH' => array('monthly', 'month'), 'HOUR' => array('hourly', 'hour'), 'YEAR-MONTH-DAY-HOUR' => array('hourly', 'hour'), 'YEAR-WEEK' => array('weekly', 'week'), 'WEEKDAY' => array('daily', 'daily'), 'YEAR-QUARTER' => array('quarterly', 'quarter'), 'FINANCIAL-QUARTER' => array());
		
		$table_filters = array('top', 'best', 'highest', 'bottom', 'worst', 'lowest');
		
		$chart_filters = array(
			'pie' => array('distribution', 'piechart', 'pie', 'pie chart'), 
			'bar' => array('barchart', 'bar', 'bar chart'), 
			'column' => array('columnchart', 'column', 'column chart'), 
			'spline' => array('spline', 'curve'), 
			'line' => array('line'), 
			'area' => array('area', 'mountain'),
			'areaspline' => array('areaspline'),  
			'column-stacked' => array('stacked'), 
		);
		
		$stopwords = array('by', 'over', 'to', 'from', 'where', 'of');
		
		//What does each keyword mean ? KEYWORD INTELLIGENCE HERE
		foreach($keywords as $k)
		{
			$k = modular($k);
			$caught = false;

			foreach($chart_filters as $c=>$cf)
			{
				if(in_array($k, $cf))
				{
					$mode = 'cgp';
					$graph_type = $c;
					$caught = true;
				}
			}
			
			//for c1/date function
			if(!$c2_field)
			{
				foreach($date_filters as $key => $f)
				{
					if(in_array($k, $f))
					{
						if($c1_field) $c2_field = $c1_field; 
						$c1_field = $date_fields[0];
						$c1_function = $key;
						$graph_type = "spline";
						$caught = true;
						break;
					}
				}
			}
			//for c1field/lookup field
			if(!$c2_field)
			{
				if(in_array($k, $lookup_fields))
				{
					if(!$c1_field) $c1_field = $k;
					else $c2_field = $k;
					
					if(!$graph_type) $graph_type = "pie";
					$caught = true;
				}
			}
			foreach($table_filters as $tf)
			{
				if($tf == $k)
				{
					if(!$mode) $mode = 'ctl'; // If clause removes override power. if pie is specified it will override table and show pie.
					$value_limit = 5;
					$sort_field = "value";
					if($tf == 'top' || $tf == 'best' || $tf == 'highest') $sort_order= "DESC";
					else $sort_order= "ASC";
					$caught = true;
				}
			}
			
			
			if(in_array($k, $value_fields))
			{
				$value_field = $k;
				$value_function = "SUM";
				$caught = true;
			}
			
			//If the keyword is still unidentified - use it as a SEARCH term
			//Every joined table will be checked and fields from the joined table present in the view_code will be searched for this keyword.
			//Example: Top *USD* Clients. USD is currency_type from currencies table joined to sales.
			if(!$caught AND !in_array($k, $stopwords) AND $k != $c1_field AND $k != $c2_field AND strpos($this->chart_controller, $k) === false)
			{
				//echo $k."<br />";
				$search_terms[] = $k;
				foreach($vc['join'] as $j)
				{
					$join = explode(" ", $j);
					$table = $join[0];
					$table_alias = $join[1] != "ON" ? $join[1]:"";
					foreach($vc['select'] as $s=>$c)
					{
						if(strpos($c, $table) === 0 || strpos($c, $table_alias) === 0)
						{
							if(mysqli_num_rows($o->db->query("SELECT $c FROM $table $table_alias WHERE $c LIKE '$k%'")) > 0)
							{
								$searchfields[] = $s;
							}
						}
					}
				}
			}
		}
		if(!$c1_field)
		{
			$c1_field = "name";
			$mode = 'cgp';
			$graph_type = "pie";
			$caught = true;
		}
		if(!$value_field)
		{
			$value_field = in_array("amount", $value_fields) ? "amount":$value_fields[0];
			if(!$value_field) $value_field = 'ID';
			$value_function = ($value_field == 'ID') ? "COUNT":"SUM";
		}
		if(!$mode) $mode = "cgp";
		
		return array(
			'c1_field' => $c1_field, 
			'c1_function' => $c1_function, 
			'c2_field' => $c2_field, 
			'c2_function' => $c2_function, 
			'value_field' => $value_field, 
			'value_function' => $value_function, 
			'value_limit' => $value_limit, 
			'graph_type' => $graph_type, 
			'sort_order' => $sort_order, 
			'sort_field' => $sort_field, 
			'search_terms' => $search_terms, 
			'mode' => $mode
		);
	}
	
	/**
		Called by keyword_processing() 
		
		Checks the keywords provided against fields of controllers in the application to detect the fields the user could be referring to
		
		@param keywords Array of keywords - User inputted string exploded on ' '.
		@warning Experimental feature not complete yet.
	*/
	function controller_fields($keywords)
	{
		//Get the probable controller
		$array = $this->controller_hunt($keywords);
		$controller = $this->chart_controller = $array[0];
		$lookup_fields = $array[1];
		
		//Load the controller
		$o = $this->load->controller($controller);
		$af = $o->available_fields ? $o->available_fields : $o->view_fields;
		$vc = $o->view_code;
		
		//Save lookup/date/currency fields from Available Fields
		foreach($af as $a=>$f)
		{
			$nature = $o->get_view_field_property($a);
			if($nature == "lookup")
			{
				$lookup_fields[] = $a;
			}
			else if($f['type'] == 'date')
			{
				$date_fields[] = $a;
			}
			else if($f['type'] == 'currency')
			{
				$value_fields[] = $a;
			}
		}
		$controller_fields['lookup_fields'] = $lookup_fields;
		$controller_fields['date_fields'] = $date_fields;
		$controller_fields['value_fields'] = $value_fields;
		
		return $controller_fields;
	}
	
	/**
		Which controller is the user wanting to report ? 
		
		@param keywords Array of keywords - User inputted string exploded on ' '.
		@return Array of controller name and lookup fields in the controller
		@warning Experimental feature not complete yet.
	*/
	function controller_hunt($keywords)
	{
		//List of controllers
		require_once(APPPATH.'res/controllers.php');
		//$controllers = array_merge($controllers, $controllers_lookup);
		
		$lookup_fields = array();
		
		//Controller hunt begins
		foreach($keywords as $k)
		{
			//Gets a controller name friendly version of the keyword. 'Saleswise' becomes 'Sale'
			$k = modular($k);
			
			if(!$controller)
			{
				foreach($controllers as $c=>$lc)
				{
					//Creating jumbo array of all lookup fields possible/specified
					//$lookup_fields = array_merge($lookup_fields, $lc);
					$lookup_fields = $lc;
					
					if($c == $k || strpos($c, $k) !== false)
					{
						$controller = $c;
						break;
					}
					if(in_array($k, $lc) && !$fallback_controller)
					{
						$fallback_controller = $c;
						//$c1_field = $k ;
					}
				}
			}
		}
		//So finally here is the controller to hit
		if(!$controller) $controller = $fallback_controller;
		else $fallback_controller = $c1_field = "";
		
		//No controller found ? Show error message.
		if(!$controller) die("<table>Please Select a module. Example - Sales</table>");
		else return array($controller, $lookup_fields);
	}
	
	/**
		@brief
		Get the dashboard tab part , with tabs and select drop menu if there
	*/
	function get_dashboard_tabs()
	{
		$dashboards = $this->db->get_rows("SELECT * FROM vt_dashboards WHERE id IN (SELECT distinct dashboard_id FROM vt_dashlets WHERE mode != 'bmk')");
		
		$o = "<ul id=\"input_page_h\">";
		foreach($dashboards as $value)
		{
			$style = ($category_id == $value['id']) ? "class=\"active\"" : '';
			$o .= "<li $style><a href=\"". site_url("page/dashboard/{$value['id']}") . "\">" . translate($value['name']) . "</a></li>";
		}
		$style = ($category_id == "0") ? "class=\"active\"" : '';
 		//echo "<li $style><a href=\"?category_id=0\">".translate('Calendar')."</a></li>"; //Hidden till development finishes on calendar
		
		//Message Center tab
		if(get_option('enable_messaging') == 1)
		{
			if($this->uri->get_method() == 'message_center')
			{
				$style = "class=\"active\"";
			}
			
			$o .= "<li $style><a href=\"". site_url('page/message_center')."\">".translate('Message Center')."</a></li>";
		}
		
		$o .= "</ul>";
		
		return $o;
	}
	
	/**
		@brief
		Display the message center
	*/
	function message_center()
	{
		$o = '';
		//the whole div containing all tabs
		$o .= "<div id=\"dashboard_content\" class=\"tabbed_pages\">";
		
		$o .= $this->get_dashboard_tabs();
		
		$messages = $this->_get_messages();
		
		$user_id = session_get('uid');
		$rows = $this->db->get_rows("SELECT * FROM vt_message_read_status WHERE user_id = '$user_id'");
		$read_status = array();
		
		foreach($rows as $r)
		{
			$read_status[$r['message_id']] = true;
		}
		
		
		//The page sets
		$o .= "<div id=\"input_box\">";
		$c = 0;
		//foreach($messages as $message)
		{
			//Create a new div for page
			$o .= "<div class=\"input_page\" $style>";
			$o .= "<h2>".translate("Message Center")."</h2>";
			
			$o .= "<div class=\"dashboard_section\">";
			
			$o .= "<div class=\"input_section_fields\">";
				
			$o .= "<ul class=\"message_center\">";
			
			//as soon as the message heading is clicked , mark it as read - do we still need to save the messages locally ?
			
			foreach($messages as $message)
			{
				$class = 'unread';
				
				if($read_status[$message['id']] == true)
				{
					$class = 'read';	
				}
				
				$o .= "<li class=\"$class\"><span class=\"title\"><a>{$message['title']}</a></span><span class=\"time\">" . date('d-M-Y h:i:s A' , $message['timestamp']) . "</span><span class=\"content\">{$message['content']}</span> <input type=\"hidden\" name=\"message_id\" value=\"{$message['id']}\" /></li>";
			}
			
			$o .= "</ul>";
		
			$o .= "</div>";
			$o .= "</div>";
		}
		
		$o .= "</div></div>";
		
		
		//Generate front dashboard
		
		$data = array( 'title' => 'Message Center' , 'content' => $o );
		$this->load->view('basic' , $data);
	}
	
	/**
		@brief
		Get the messages from message center
	*/
	function _get_messages()
	{
		$url = get_option('message_source');
		
		$c = file_get_contents($url);
		
		//Now convert the xml to an array :)
		$xml = simplexml_load_string($c);
		
		if($xml)
		{
			//Now process this
			$ob = array();
			
			$c = 0;
			foreach ($xml->message as $r)
			{
				foreach($r->children() as $value)
				{
					$ob[$c][$value->getName()] = strval($value);
				}
				$c++;
			}
		}
		
		$messages = $ob;
		
		return $messages;
	}
}
