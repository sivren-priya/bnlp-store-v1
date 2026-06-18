<?php
/**
	Reporting Class
	Handles : Graphs , Cumulation Reports
*/
class reporting
{
	/**
		Function to do 1d Cumulation over 1 field + 1 value field
		Plots a graph of the value field versus the cumulation field
	*/
	function cumulation_1d($print = '0')
	{
		$params = $_GET;
		
		//Get the data first
		$data = $this->_cumulation_1d_data($params);
		
		$graph_type = $params['graph_type'];
		$c1_function = $params['c1_function'];
		
		$c1_field = $params['c1_field'];
		$c1_label = $this->get_view_field_property($c1_field , 'label');
		
		$funky = strlen($c1_function) ? "$c1_function of" : '';
		
		$title = $this->get_dashlet_name() ? $this->get_dashlet_name() : "{$this->module}s vs $funky $c1_label $timeline";
		/*
			Time for fusion chart graph calculation
		*/
		if(strlen($graph_type))
		{
			$gparams = array();
			$gparams['graph_type'] = $graph_type;

			$gparams['title'] = $title;
			$gparams['yaxis_title'] = "{$this->module}s";
			$gparams['xaxis_title'] = $c1_label;
			
			$gdata = $data;
		}
		
		$date_control_html = $this->print_date_control();
		
		$timeline = ($this->from_date and $this->to_date) ? "({$this->from_date} - {$this->to_date})":"";
		
		//Start page generation
		ob_start();
		
		echo $this->message->get_session_messages();
		
		$this->print_tool_divs(); 
		
		?>
		<div class="page_heading">
			<h1 class="pagetitle"><?php echo $title; ?></h1>
			<div class="table_top">
				<?php 
				if(!$print)
				{
					echo $this->print_quick_search_box(); 
					// Printer#print_toolbox
					echo $this->print_toolbox(); 
				}
			?>			
			</div>
		</div>
		<div id="cumulation_content">
		<?php
			if(!$print) 
			{
				echo $date_control_html;
			}
			
			$col_totals = array();
			$net = 0;
			echo "<table class=\"report cumulation\">";
			
			//Print the heading
			$c1_label = $this->get_view_field_property($c1_field , 'label');
			echo "<tr><th>$c1_label</th><th>Value</th><th>%</th></tr>";
			
			$sum = 0;
			foreach($data as $name => $prop)
			{
				$value = $prop['value'];
				$url = $prop['url'];
				$percent = $prop['percent'];
				
				echo "<tr><td class=\"lightblue\"><a href=\"$url\">$name</a></td>";
				
				if(strlen($value) > 0)
				{
					
					echo "<td><a href=\"$url\">".money_format('%!.2i', $value)."</a></td><td>$percent%</td></tr>";
					$sum += $value;
				}
				else
				{
					echo "<td>&nbsp;</td><td>&nbsp;</td></tr>";
				}
				
			}
			$average = $sum / count($data);
			//Print the heading
			echo "<tr class=\"yellow\"><td>Total</td>";
			echo "<td>".money_format('%!.2i', $sum)."</td>";
			echo "<tr><td>Average</td><td>".money_format('%!.2i', $average)."</td></tr>";
			
			echo "</table>";
		
			if(strlen($graph_type))
			{
				//Render the graph of this dataset
				echo "<div id=\"chart\" class=\"chart\" style=\"width:700px;\">";
				$gparams['render_to'] = 'chart';
				echo $this->_generate_chart($gdata , $gparams);
				echo "</div>";
			}
			
			echo "<div style=\"clear:both;\"></div>";
			echo "</div>";
				
		$content = ob_get_contents();
		ob_end_clean();
		
		$data = array('title' => $title , 'content' => $content);
		
		if($print) $this->load->view('print' , $data);
		else $this->load->view('basic' , $data);
	}
	
	function _cumulation_1d_data($params)
	{
		$data = array();
		
		$c1_field = $params['c1_field'];
		$_c1_field = $this->get_field_from_alias($c1_field);
				
		$value_field = $params['value_field'];
		$_value_field = $this->get_field_from_alias($value_field);
				
		$c1_function = $params['c1_function'];
		$value_function = $params['value_function'];
		$value_limit = $params['value_limit'] or 0;
		
		//Sorting Parameters
		$sort_field = $params['sort_field'];
		$sort_order = $params['sort_order'];
		
		$c1_form = $this->get_mysql_form($_c1_field , $c1_function);
		
		$value_form = (strlen($value_function) > 0) ? "$value_function($_value_field)" : $_value_field;
		
		$params['start'] = 0;
		$params['limit'] = ($value_limit > 0) ? $value_limit : -1;
		
		$this->prepare_dml($params);
		
		$dml = $this->dml;
		
		//Set the select fields
		$dml->clear_select();
		$dml->select(array('value' => $value_form ,  'c1_val' => $c1_form));
		
		//We need to set order by fields manually since prepare dml would do get field from alias
		$dml->set_order_by($sort_field , $sort_order);
		
		$dml->set_limit($params['start'] , $params['limit']);
		
		$dml->set_group_by('c1_val');
		
		//Pass the array of where clauses to the DML Engine
		$dml->where( $this->get_search_criteria($params) );
		
		$query = $dml->generate_query();
		
		$results = $this->db->query($query);
		
		if( !$results )
		{
			flash_message('error' , "Error fetching result set");
			flash_message('error' , "Database query error - ".$this->db->error_message());
			flash_message('error' , "Query was - $query");
			
			$this->log_db_error();
			goback();
		}
		
		$data_set = array();
		
		while($r = mysqli_fetch_array($results))
		{
			$c1_val = $r['c1_val'];	//Cumulation field 1
			$value = $r['value'];	//Value
			
			$data_set[$c1_val] = $value;
			$sum += intval($value);
		}
		//Get the Field 1 Names and count
		$c1_names = array_keys($data_set);
		$c1_name_count = count($c1_names);
		
		$average = round($sum / $c1_name_count , 2);
		
		//Calculate percentages
		$percentages = array();
		foreach($data_set as $c1_val =>$value)
		{
			$percentages[$c1_val] = round($value/$sum * 100 , 1);
		}
		
		foreach($data_set as $name => $value)
		{
			//Prepare the link
			list($v , $operator) = $this->reverse_mysql_form($name , $c1_function);
			
			//cant use makeurl since '=' is in the data
			$p = $params;
			
			//Add this new condition as per graph click , the group by parameter
			$p['grps'][] = '0';
			$p['cons'][] = 'AND';
			$p['fields'][] = $c1_field;
			$p['operators'][] = $operator;
			$p['terms'][] = $v;
			
			foreach($p['operators'] as $c => $v)
			{
				/*
					< and > characters need to be url encoded , it will be done by http_build_query later
				*/
				$p['operators'][$c] = $v;
				$p['terms'][$c] = htmlspecialchars( $p['terms'][$c] );
			}
			
			$url = site_url( "{$this->class_name}/search?".http_build_query($p) );
			
			/*
				Name should not contain ' or " like characters
			*/
			$_name = htmlentities($name);
			
			$data[$_name] = array('value' => $value , 'url' => $url , 'percent' => $percentages[$name]);
		}
		
		return $data;
	}
	
	/**
		line, spline, area, areaspline, column, bar, pie and scatter
	*/
	function _generate_chart($data_set , $params)
	{
		$categories = array_keys($data_set);
		$total_categories = count($categories);
		
		$categories = "['".implode("','" , $categories)."']";
		
		
		
		//$data = array_values($data_set);
		//$data = implode(',' , $data);
		/*
		{
							name: 'Data',
							data: [$data]
						} 
		*/
		$data = array();
		
		//Data for multiseries
		if($params['multiseries'] == true)
		{
			foreach($data_set as $name => $set)
			{
				$c2_names = array_keys($set);
			}
			
			foreach($c2_names as $c2_name)
			{
				$d = array();
				foreach($data_set as $name => $set)
				{
					$prop = $set[$c2_name];
					
					$d[] = "{ y: {$prop['value']}, url: '{$prop['url']}' , name : '$name - $c2_name' , percent: '{$prop['percent']}' }";
				}
				$d = implode(',' , $d);
				$data[] = "{ name: '$c2_name' , data: [$d] }";
			}
			
			$legend2 = "
			legend: {
						layout: 'vertical',
						backgroundColor: '#FFFFFF',
						align: 'left',
						verticalAlign: 'top',
						x: 50,
						y: 10,
						floating: true,
						shadow: true
					} ,
			";
			
			//$show_in_legend = 'false';
		}
		//Data for single series
		else
		{
			$d = array();
			foreach($data_set as $name => $prop)
			{
				$d[] = "{ y: {$prop['value']}, url: '{$prop['url']}' , name : '$name' , percent: '{$prop['percent']}' }";
			}
			$d = implode(",\n\n" , $d);
			$data[] = "{ name: '{$params['yaxis_title']}' , data: [$d] }";
			
			//$show_in_legend = 'false';
		}
		
		$data = implode(",\n\n" , $data);
		
		$graph_type = $params['graph_type'];
		if(!in_array($graph_type , array_keys($this->graph_types)) or $graph_type == '')
		{
			$graph_type = 'column' ;
		}
		
		if(stristr($graph_type , 'stacked'))
		{
			list($graph_type , $a) = explode('-' , $graph_type);
			$stacked = 'normal';
		}
		
		if($params['graph_size'] == 'small')
		{
			$legend_floating = 'false';
			$show_in_legend = 'false';
		}
		else
		{
			$legend_floating = 'true';
			$show_in_legend = 'true';
		}
		
		$chart_js = "
		
		<script type=\"text/javascript\"> 
		
			$(document).ready(function() {
				
				var chart
				
				var rotation = 0
				
				if( $('#{$params['render_to']}').width() / $total_categories < 100 )
				{
					 //rotation = 300;
				}
				
				chart = new Highcharts.Chart({

					chart: {
						renderTo: '{$params['render_to']}',
						defaultSeriesType: '$graph_type' ,
						zoomType:'y', 
						
					},
					exporting: {enabled: false } ,
					credits: { enabled: false } ,
					
					title: { text: '{$params['title']}' },
					/* subtitle: { text: '{$params['title']}' }, */
					xAxis: {
						categories: $categories ,
						title: { text: '{$params['xaxis_title']}' } ,
						labels: { rotation: rotation , y:25 }
					},
					yAxis: {
						min: 0,
						title: { text: '{$params['yaxis_title']}' }
					},
					
					legend: {
						layout: 'vertical',
						align: 'right',
						backgroundColor: '#FFFFFF',
						//align: 'left',
						verticalAlign: 'top',
						borderWidth: 0, 
						y: 20,
						floating: $legend_floating ,
						itemStyle: { 
							fontWeight: 'bold' ,
							fontsize: '20px'
						}
					} ,
					
					tooltip: {
						//crosshairs: true ,
						formatter: function() {
							return '' + this.point.name + ' : '+ format_number(this.y) + ' {$params['yaxis_title']}' + ' (' + this.point.percent + '%)';
						}
					},
					plotOptions: {
						
						series: {
							cursor: 'pointer',
							stacking: '$stacked' ,
							point: {
								events: {
									//Drill down behaviour
									click: function() 
									{
										window.open(this.options.url);
									}
								}
							}
						} ,
						
						/*
							Options for pie charts
						*/
						pie: {
							size: '60%', 
							allowPointSelect: true,
							cursor: 'pointer',
							dataLabels: {
								enabled: true,
								//connectorWidth: 0, 
								distance : 20, 
								formatter: function() {
									return ''+ this.point.name + ' : ' + format_number(this.y) + ' (' + this.point.percent + '%)';
								} ,
								distance:15
							} ,
							showInLegend: $show_in_legend ,
							showCheckbox: true
						} ,
						
						/*
							Options for column charts
						*/
						column: {
							allowPointSelect: true ,
							pointPadding: 0.2 ,
							borderWidth: 0 ,
							stacking: '$stacked' ,
							dataLabels: {
								enabled: true ,
								formatter: function() {
									return format_number(this.y);
								}
							} ,
							
							showInLegend: $show_in_legend ,
						} ,
						
						/*
							Options for spline charts
						*/
						spline: {
							allowPointSelect: true,
							dataLabels: {
								enabled: true ,
								formatter: function() {
									return format_number(this.y);
								}
							} ,
							showInLegend: $show_in_legend ,
						}
					},
					
					/*
						Data to be plotted
					*/
				    series: [
						$data
					]
				});

				//#designflicks
				if(typeof window.charts == 'undefined')
					window.charts={}; 
				console.log(chart.options.chart.renderTo);
				window.charts[chart.options.chart.renderTo] = chart;

			});
				
		</script> 
		";
		
		return $chart_js;
	}
	
	/**
		Generate a 1D cumulation graph
		Used by dashboard
	*/
	function _cumulation_1d_graph($params)
	{
		$graph_type = $params['graph_type'];
			
		$data = $this->_cumulation_1d_data($params);
		
		$gparams = array();
		$gparams['graph_type'] = $graph_type;
		$gparams['graph_size'] = 'small';
		
		//$funky = strlen($c1_function) ? "$c1_function of" : '';
		
		//$gparams['title'] = "{$this->module}s vs $funky $c1_label";
		//$gparams['yaxis_title'] = "{$this->module}s";
		//$gparams['xaxis_title'] = $c1_label;

		$gdata = $data;
		
		$id = 'chart_'.rand(0 , 100).'_'.rand(0 , 100);
		
		ob_start();
		
		echo "<div id=\"$id\" class=\"chart\">";
		//Render the graph of this dataset
		
		$gparams['render_to'] = "$id";
		echo $this->_generate_chart($gdata , $gparams);	
		
		echo "</div>";
		$content = ob_get_contents();
		ob_end_clean();
		
		return $content;
	}
	
	/**
		Generate a 1D cumulation table
		Used by dashboard
	*/
	function _cumulation_1d_table($params)
	{
		$c1_field = $params['c1_field'];
		$c1_label = $this->get_view_field_property($c1_field , 'label');
		
		$field = $params['fields'][0];
		$field_label = $this->get_view_field_property($field , 'label');
		#Check the type of field - to be later used for formatting purpose if its numeric/currency.
		$field_type = $this->get_view_field_property($field , 'type');
		if(!$field_type) $field_type = $this->get_input_field_property($field , 'type');
		
		$data = $this->_cumulation_1d_data($params);
		
		ob_start();
			
		echo "<table>";
		
		//Print the heading
		$c1_label = $this->get_view_field_property($c1_field , 'label');
		echo "<tr><th>$c1_label</th><th>$field_label</th></tr>";
		
		foreach( $data as $name => $prop )
		{
			$value = $prop['value'];
			#Commas and currency formatting will only work on numeric/currency field types
			if($field_type == "currency" || $field_type == "numeric")
			{
				$value = money_format('%!.0i', $value);
			}
			$url = $prop['url'];
			$percent = $prop['percent'];
			
			echo "<tr><td><a href=\"$url\">$name</a></td>";
			
			if(strlen($value) > 0)
			{
				echo "<td><span style=\"float:right; font-family:monospace;\">" . money_format('%!.2i', $value) . "</span></td></tr>";
			}
			else
			{
				echo "<td></td><td></td></tr>";
			}
			
		}
		//Print the heading
		echo "</table>";
		
		$content = ob_get_contents();
		ob_end_clean();
		
		return $content;
	}
	
	
	
	/**
		Function to do 2d cumulation + a multiset graph
		
		Needs 2 fields + 1 value field to generate 2d matrix of cumulation over the 2 fields
	*/
	function cumulation_2d()
	{
		$params = $_GET;
		$graph_type = G('graph_type');
		
		$c1_field = G('c1_field');
		//$_c1_field = $this->get_field_from_alias($c1_field);
		$c1_label = $this->get_view_field_property($c1_field , 'label');
		
		$c2_field = G('c2_field');
		//$_c2_field = $this->get_field_from_alias($c2_field);
		$c2_label = $this->get_view_field_property($c2_field , 'label');
		
		
		$value_field = $params['value_field'];
		//$value_field = $this->get_field_from_alias($value_field);
		$value_field_label = $this->get_view_field_property($value_field , 'label');
		
		$c1_function = $params['c1_function'];
		$c2_function = $params['c2_function'];
		$value_function = $params['value_function'];
		
		$data = $this->_data_cumulation_2d($params);
		//print_r($data);
		
		$title = $this->get_dashlet_name() ? $this->get_dashlet_name() : "{$this->module} &raquo; 2D Cumulation";
		
		//Time for fusion chart graph
		$graph_type = $params['graph_type'];
		
		$gparams = array();
		$gdata = array();
		if(strlen($graph_type))
		{
			$gparams['graph_type'] = $graph_type;
			$gparams['multiseries'] = true;
			$gparams['title'] = $title;
			
			$gparams['yaxis_title'] = "$value_function of $value_field_label in {$this->module}s";
			$gparams['xaxis_title'] = $c1_label;
			
			foreach($data['row_data'] as $c1_name => $prop)
			{
				foreach($prop['dataset'] as $c2_name => $prop2)
				{
					$value = intval($prop2['value']);
					$gdata[$c1_name][$c2_name] = array('value' => $value , 'url' => $prop2['url'] , 'percent' => $prop2['percent']);
				}
			}
		}
		//print_r($gdata);
		$date_control_html = $this->print_date_control();
		
		//$timeline = ($this->from_date and $this->to_date) ? "({$this->from_date} - {$this->to_date})":"";
		
		ob_start();
		//Content starts here
		?>	
		
		<?php 
			echo $this->message->get_session_messages();
		?>
		<?php $this->print_tool_divs(); ?>
		<div class="page_heading">
			<h1 class="pagetitle"><?php echo $title; ?></h1>
			<div class="table_top">
				<?php 
				echo $this->print_quick_search_box(); 
				// Printer#print_toolbox
				echo $this->print_toolbox(); 
			?>			
			</div>
		</div>
		
		<div id="cumulation2d_content">
		<!--<input type="checkbox" id="show_percent" onclick="show_percent()" /> Show Percent-->
		<?php
			echo $date_control_html;
			$col_totals = array();
			$net = 0;
			echo "<table class=\"report cumulation\">";
			
			//Print the heading
			echo "<tr><th></th>";
			
			foreach($data['column_data'] as $name => $prop)
			{
				echo "<th><a href=\"{$prop['url']}\" target=\"_blank\">$name</a></th>";
			}
			echo "<th>Total</th><th>Average</th></tr>";
			
			foreach($data['row_data'] as $c1_val => $prop)
			{
				$total = $prop['total'];
				$average = $prop['average'];
				$url = $prop['url'];
				
				echo "<tr><td class=\"lightblue\"><a href=\"$url\" target=\"_blank\">$c1_val</a></td>";
				foreach($prop['dataset'] as $c2_val => $prop2)
				{
					$value = $prop2['value'];
					$url = $prop2['url'];
					
					echo "<td>";
					if($value > 0)
					{
						echo "<span style=\"font-size:9px; color:#c00; float:left; display:none;\" class=\"percentage\">{$percentages[$c1_val][$c2_val]['c1']}&rarr;</span><span style=\"font-size:9px;  color:#008; float:right; display:none;\" class=\"percentage\">&darr;{$percentages[$c1_val][$c2_val]['c2']}</span><a style=\"float:right;\" href=\"$url\" target=\"_blank\">".money_format('%!.0i', $value)."</a>";
						
					}
					echo "</td>";
				}
				
				//Print the row totals , average.
				echo "<td class=\"lemon\"><span style=\"float:right;\">".money_format('%!.0i', $total)."</span></td><td><span style=\"float:right;\">".money_format('%!.0i', $average)."</span></td></tr>";
			}
			
		//COLUMN TOTALS
		echo "<tr class=\"yellow\"><td>Total</td>";
		$net = 0;
		foreach($data['column_data'] as $column => $prop)
		{
			echo "<td><span style=\"float:right;\">{$prop['total']}</span></td>";
			$net += $prop['total'];
		}
		
		//MEGA TOTAL
		echo "<td class=\"orange\">$net</td><td></td></tr>";
		
		echo "<tr><td>Average</td>";
		foreach($data['column_data'] as $column => $prop)
		{
			echo "<td>{$prop['average']}</td>";
		}
		echo "<td></td><td></td></tr>";
		
		echo "</table>";
		
		//Render the graph of this dataset
		if(strlen($graph_type))
		{
			echo "<div id=\"chart\">";
			$gparams['render_to'] = 'chart';
			echo $this->_generate_chart($gdata , $gparams);
			echo "</div>";
		}
		
		echo "</div>";
	
		$content = ob_get_contents();
		ob_end_clean();
		
		$data = array('title' => $title , 'content' => $content);
		$this->load->view('basic' , $data);
	}
	
	/**
		Generate a 1D cumulation graph
		Used by dashboard
	*/
	function _cumulation_2d_graph($params)
	{
		$data = $this->_data_cumulation_2d($params);
		
		$gparams = array();
		//Time for fusion chart graph
		$graph_type = $params['graph_type'];
		
		$gparams = array();
		$gdata = array();
		if(strlen($graph_type))
		{
			$gparams['graph_type'] = $graph_type;
			$gparams['multiseries'] = true;
			
			foreach($data['row_data'] as $c1_name => $prop)
			{
				foreach($prop['dataset'] as $c2_name => $prop2)
				{
					$value = intval($prop2['value']);
					$gdata[$c1_name][$c2_name] = array('value' => $value , 'url' => $prop2['url'] , 'percent' => $prop2['percent']);
				}
			}
		}
		
		$gparams['graph_size'] = 'small';
		
		//$funky = strlen($c1_function) ? "$c1_function of" : '';
		
		//$gparams['title'] = "{$this->module}s vs $funky $c1_label";
		//$gparams['yaxis_title'] = "{$this->module}s";
		//$gparams['xaxis_title'] = $c1_label;

		$id = 'chart_'.rand(0 , 100).'_'.rand(0 , 100);
		
		ob_start();
		
		echo "<div id=\"$id\" class=\"chart\">";
		//Render the graph of this dataset
		
		$gparams['render_to'] = "$id";
		echo $this->_generate_chart($gdata , $gparams);	
		
		echo "</div>";
		$content = ob_get_contents();
		ob_end_clean();
		
		return $content;
	}
	
	
	/**
		Function to do 2d cumulation + a multiset graph
		
		Needs 2 fields + 1 value field to generate 2d matrix of cumulation over the 2 fields
	*/
	function _data_cumulation_2d($params)
	{
		$c1_field = $params['c1_field'];
		$_c1_field = $this->get_field_from_alias($c1_field);
		$c1_label = $this->get_view_field_property($c1_field , 'label');
		
		$c2_field = $params['c2_field'];
		$_c2_field = $this->get_field_from_alias($c2_field);
		$c2_label = $this->get_view_field_property($c2_field , 'label');
		
		$value_field = $params['value_field'];
		$value_field = $this->get_field_from_alias($value_field);
		
		$c1_function = $params['c1_function'];
		$c2_function = $params['c2_function'];
		$value_function = $params['value_function'];
		$value_limit = $params['value_limit' ] or 0;
		
		$c1_form = $this->get_mysql_form($_c1_field , $c1_function);
		$c2_form = $this->get_mysql_form($_c2_field , $c2_function);
		$value_form = (strlen($value_function) > 0) ? "$value_function($value_field)" : $value_field;
		
		$params['start'] = 0;
		$params['limit'] = ($value_limit > 0) ? $value_limit : -1;
		
		//Sorting Parameters
		$sort_field = $params['sort_field'];
		$sort_order = $params['sort_order'];
		
		$this->prepare_dml($params);
		
		$dml = $this->dml;
		
		$dml->clear_select();
		
		$s = array('value' => $value_form , 'c1_val' => $c1_form , 'c2_val' => $c2_form);
		
		$dml->select($s);
		
		$dml->set_order_by($sort_field , $sort_order);
		
		$dml->set_limit($params['start'] , $params['limit']);
		
		$dml->set_group_by('c1_val , c2_val');
		
		$dml->where( $this->get_search_criteria($params) );
		
		$query = $dml->generate_query();
		
		$limit = ($value_limit > 0) ? "LIMIT 0 , $value_limit" : '';
		$results = $this->db->query($query);
		
		if(!$results)
		{
			flash_message('error' , 'Database query error : '.$this->db->error_message());
			flash_message('info' , "Query was : $query");
			goback();
		}
		
		while($r = mysqli_fetch_array($results))
		{	
			$c1_names[$r['c1_val']] = 0;
		}
		$c1_names = array_keys($c1_names);
		$c1_name_count = count($c1_names);
		
		mysqli_data_seek($results , 0);
		
		//Get Labels of field 2
		$c2_names = array();
		//$rd = $this->db->query("SELECT DISTINCT $c2_form as c2_field FROM $table $search_criteria ORDER BY $c2_field");
		while($r = mysqli_fetch_array($results))
		{	
			$c2_names[$r['c2_val']] = 0;
		}
		$c2_names = array_keys($c2_names);
		$c2_name_count = count($c2_names);
		
		mysqli_data_seek($results , 0);
		
		$data_set = array();
		
		$row_sums = array();
		$col_sums = array();
		
		//Assign values and get sums for rows and cols
		while($r = mysqli_fetch_array($results))
		{
			$c1_val = $r['c1_val'];
			$c2_val = $r['c2_val'];
			$value = intval($r['value']);
			
			$data_set[$c1_val][$c2_val] = $value;
			
			$row_sums[$c1_val] += $value;
			$col_sums[$c2_val] += $value;
		}
		
		$percentages = array();
		
		foreach($data_set as $c1_val => $c1_set)
		{
			foreach($c1_set as $c2_val => $value)
			{
				$percentages[$c1_val][$c2_val]['c1'] = round($value/$row_sums[$c1_val] * 100 , 1);
				$percentages[$c1_val][$c2_val]['c2'] = round($value/$col_sums[$c2_val] * 100 , 1);
			}
		}
		
		$data = array();
		
		foreach($c2_names as $col)
		{
			//Make headings link to search
			list($v , $operator) = $this->reverse_mysql_form($col , $c2_function);
			
			$p = $params;
			
			$p['grps'][] = '0';
			$p['cons'][] = 'AND';
			$p['fields'][] = $c2_field;
			$p['operators'][] = $operator;
			$p['terms'][] = $v;
			$p['submit'] = 'Search';
			
			$url = site_url( "{$this->class_name}/search?".http_build_query($p) );
			
			$data['column_data'][$col]['url'] = $url;
			
			//Initialise column total to zero
			$col_totals[$col] = 0;
		}
		
		foreach($c1_names as $c1_val)
		{
			//Make c1 val a link
			list($v , $operator) = $this->reverse_mysql_form($c1_val , $c1_function);
			
			//cant use makeurl since '=' is in the data
			$p = $params;
			
			$p['grps'][] = '0';
			$p['cons'][] = 'AND';
			$p['fields'][] = $c1_field;
			$p['operators'][] = $operator;
			$p['terms'][] = $v;
			$p['submit'] = 'Search';
			
			$url = "{$this->class_name}/search?".http_build_query($p);
			
			$data['row_data'][$c1_val]['url'] = $url;
			
			$total = 0;
			foreach($c2_names as $c2_val)
			{
				$value = $data_set[$c1_val][$c2_val];
				
				$data['row_data'][$c1_val]['dataset'][$c2_val]['value'] = $value;
				
				$total += $value;
				if($value > 0)
				{
					//c1 criteria
					list($v , $operator) = $this->reverse_mysql_form($c1_val , $c1_function);
					
					$p = $params;
					$p['grps'][] = '0';
					$p['cons'][] = 'AND';
					$p['fields'][] = $c1_field;
					$p['operators'][] = $operator;
					$p['terms'][] = $v;								
					
					//c2 criteria
					list($v , $operator) = $this->reverse_mysql_form($c2_val , $c2_function);
					
					$p['grps'][] = '0';
					$p['cons'][] = 'AND';
					$p['fields'][] = $c2_field;
					$p['operators'][] = $operator;
					$p['terms'][] = $v;
					
					$p['submit'] = 'Search';
					$url = site_url( "{$this->class_name}/search?".http_build_query($p) );
					
					//Individual value urls
					$data['row_data'][$c1_val]['dataset'][$c2_val]['url'] = $url;
					
					$col_totals[$c2_val] += $value;
				}
				
				//$data['row_data'][$c1_val]['dataset'][$c2_val]['value'] = $value;
			}
			
			//Loop again , we need to prepare percentages :)
			foreach($c2_names as $c2_val)
			{
				$value = $data['row_data'][$c1_val]['dataset'][$c2_val]['value'];
				$data['row_data'][$c1_val]['dataset'][$c2_val]['percent'] = round ( ($value / $total) * 100 , 2);
			}
			
			$data['row_data'][$c1_val]['total'] = $total;
			
			$net += $total;
			$data['row_data'][$c1_val]['average'] = round($total / $c2_name_count , 2);
		}
			
		foreach($col_totals as $c2_val => $tot)
		{
			$data['column_data'][$c2_val]['total'] = $tot;
			$data['column_data'][$c2_val]['average'] = round($tot / $c1_name_count , 2);
		}
		
		//print_r($data);
		return $data;
	}
	
	/**
		Function to convert a value form to a mysql function+value form , mostly applicable in date fields
	*/
	function get_mysql_form($v , $func)
	{
		$val_form = $v;
		if( strlen($func) > 0 )
		{
			switch($func)
			{
				//Year wise
				case 'YEAR' :
					$val_form = "DATE_FORMAT( $v,  '%Y' )";
					break;
				
				//Year Month wise
				case 'YEAR-MONTH' :
					$val_form = "DATE_FORMAT( $v,  '%Y-%m' )";
					break;
				
				//Year Month wise
				case 'MONTH' :
					$val_form = "DATE_FORMAT( $v,  '%m' )";
					break;
				
				//Year Month Day wise
				case 'YEAR-MONTH-DAY' :
					$val_form = "DATE_FORMAT( $v,  '%Y-%m-%d' )";
					break;
				
				//Year Month Day Hour wise
				case 'YEAR-MONTH-DAY-HOUR' :
					$val_form = "DATE_FORMAT( $v,  '%Y-%m-%d-%H' )";
					break;
				
				//Year week wise
				case 'YEAR-WEEK' :
					$val_form = "DATE_FORMAT( $v,  '%Y-%U' )";
					break;
				
				//Weekday - Sunday , Monday .....
				case 'WEEKDAY' :
					$val_form = "DATE_FORMAT( $v ,  '%w-%W' )";	
					break;
				
				//Year quarter
				case 'YEAR-QUARTER' :
					$val_form = "CONCAT( YEAR($v) , '-' , QUARTER($v) )";
					break;
				
				//Financial quarter
				case 'FINANCIAL-QUARTER' :
					$val_form = "CONCAT( IF((EXTRACT(MONTH FROM $v) >3) , EXTRACT(YEAR FROM $v) , EXTRACT(YEAR FROM $v)-1 ), '/' , IF((EXTRACT(MONTH FROM $v) >3) , EXTRACT(YEAR FROM $v) +1 , EXTRACT(YEAR FROM $v)) , '-' , IF(EXTRACT(MONTH FROM $v)>3 , CEILING((EXTRACT(MONTH FROM $v)-3)/3) , 4 ))";
					break;
				
				//Strlen >0 or =0
				case 'LENGTH-0-1' :
					$val_form = "IF( LENGTH($v) > 0, 1 , 0 )";
					break;
				
				//wrap the function name around the field
				default :
					$val_form = "$func($v)";
					break;
			}
		}
		return $val_form;
	}
	/**
		This function reverses a field 1 value in cumulation , which can be used in search
		* Gives the search term and operator
	*/
	function reverse_mysql_form($v , $func)
	{
		//Default operator is = MATCH
		$operator = '='; //=
		
		if( strlen($func) > 0 )
		{
			switch($func)
			{
				case 'YEAR' :
					$v = "01-01-$v,31-12-$v";
					$operator = "BETWEEN";
					break;
					
				case 'YEAR-MONTH' :
					
					//Get last day of this month and year
					list($y , $m) = explode('-' ,$v);
					$l = date('d', mktime(0, 0, 0, $m+1, 0, $y));
					
					//Form the range
					$v = "$v-01,$v-$l";
					$operator = "BETWEEN";
					break;
				
				case 'YEAR-MONTH-DAY-HOUR' :
					$val_form = "DATE_FORMAT( $v,  '%Y-%m-%d-%H' )";
					break;
				
				//Incomplete
				case 'YEAR-WEEK' :
					list($y , $w) = explode('-' , $v);
					$d1 = date('d-m-Y', strtotime("$y-W$w-1"));
					$d2 = date('d-m-Y', strtotime("$y-W$w-7"));
					$v = "$d1,$d2";
					$operator = 'BETWEEN';
					break;
				
				case 'WEEKDAY' :
					$val_form = "DATE_FORMAT( $v ,  '%w-%W' )";	
					break;
				
				case 'YEAR-QUARTER' :
					$val_form = "CONCAT( YEAR($v) , '-' , QUARTER($v) )";
					break;
				
				//Financial quarter
				case 'FINANCIAL-QUARTER' :
					list($y , $q) = explode('-' , $v);
					list($y1 , $y2) = explode('/' , $y);
					
					$y = ($q < 4) ? $y1 : $y2;
					
					$m1 = ($q<4) ? (($q*3)+1) : 1;
					$m2 = ($q<4) ? ($q+1)*3 : 3;
					
					$l = date('d', mktime(0, 0, 0, $m2+1 , 0, $y));
					$v = "01-$m1-$y,$l-$m2-$y";
					
					$operator = "BETWEEN";
					break;
				
				case 'LENGTH-0-1' :
					$v = '';
					$operator = ($v == 1) ? '=' : '!=';
					break;
				
				default :
					break;
			}
		}
		return array($v , $operator);
	}
	
	
	function custom_view()
	{
		$class = $this->class_name;
	
		$post = $_POST;
		
		$fields = $this->db->mres(serialize($post['view_fields']));
		$name = $this->db->mres($post['name']);
		unset($post['view_fields']);
		unset($post['submit']);
		unset($post['name']);
		
		$params = http_build_query($post);
		
		if($this->db->query("INSERT INTO vt_views(name, fields, class, params) VALUES('$name', '$fields', '$class', '$params')"))
		{
			$lid = $this->db->get_last_insert_id();
			$url = "$class/search?view_id=$lid&$params";
			redirect($url);
		}
		else
		{
			echo "INSERT INTO vt_views(name, fields, class, params) VALUES('$name', '$fields', '$class', '$params')<br />";
			die($this->db->error_message());
		}
	}
	
	
	/*
		@brief
		Get linear alert status , it is from view tables
	*/
	/*
	function get_alert_status($params)
	{
		$value_field = $params['value_field'];
		$_value_field = $this->get_field_from_alias($value_field);
		
		$value_function = $params['value_function'];
		$value_limit = floatval($params['value_limit']);
		
		$criteria = $params['criteria'];
		
		//Sorting Parameters
		$sort_field = $params['sort_field'];
		$sort_order = $params['sort_order'];
		
		$value_form = "IF($value_function($_value_field) $criteria $value_limit , 'YES' , 'NO')";
		
		//$params['start'] = 0;
		//$params['limit'] = ($value_limit > 0) ? $value_limit : -1;
		
		$this->prepare_dml($params);
		
		$dml = $this->dml;
		
		//Set the select fields
		$dml->clear_select();
		$dml->select(array('value' => $value_form));
		
		//We need to set order by fields manually since prepare dml would do get field from alias
		$dml->set_order_by($sort_field , $sort_order);
		
		$dml->no_limit();
		
		//Pass the array of where clauses to the DML Engine
		$dml->where( $this->get_search_criteria($params) );
		
		$query = $dml->generate_query();
		
		if( !($status = $this->db->get_first($query)) )
		{
			flash_message('error' , 'Alert Status check failed');
		}
		
		return $status;
	}
	*/
	/*
		@brief
		Get cumulative alert status
	*/
	/*
	function get_alert_status_c($params)
	{
		if($params['submit'] == '1D-Cumulation')
		{
			$c1_field = $params['c1_field'];
			$_c1_field = $this->get_field_from_alias($c1_field);
					
			$value_field = $params['value_field'];
			$_value_field = $this->get_field_from_alias($value_field);
					
			$c1_function = $params['c1_function'];
			$value_function = $params['value_function'];
			$value_limit = $params['value_limit'] or 0;
			
			$criteria = $params['criteria'];
			
			//Sorting Parameters
			$sort_field = $params['sort_field'];
			$sort_order = $params['sort_order'];
			
			$c1_form = $this->get_mysql_form($_c1_field , $c1_function);
			
			$value_form = (strlen($value_function) > 0) ? "$value_function($_value_field)" : $_value_field;
			
			$params['start'] = 0;
			$params['limit'] = ($value_limit > 0) ? $value_limit : -1;
			
			$this->prepare_dml($params);
			
			$dml = $this->dml;
			
			//Set the select fields
			$dml->clear_select();
			$dml->select(array('value' => $value_form ,  'c1_val' => $c1_form));
			
			//We need to set order by fields manually since prepare dml would do get field from alias
			$dml->set_order_by($sort_field , $sort_order);
			
			$dml->set_limit($params['start'] , $params['limit']);
			
			$dml->set_group_by('c1_val');
			
			//Pass the array of where clauses to the DML Engine
			$dml->where( $this->get_search_criteria($params) );
			
			$dml->having("value $criteria $value_limit");
			
			$query = $dml->generate_query();
			
			//echo $query;
			if( !( $results = $this->db->query($query) ) )
			{
				flash_message('error' , 'Alert Status check failed for cumulative alert');
				return false;
			}
			else
			{
				if(mysqli_num_rows($results) > 0)
				{
					/*
						Alert is true , please alert
					
					return true;
				}
			}
		}
		
		if($params['submit'] == '2D-Cumulation')
		{
			$c1_field = $params['c1_field'];
			$_c1_field = $this->get_field_from_alias($c1_field);
					
			$value_field = $params['value_field'];
			$_value_field = $this->get_field_from_alias($value_field);
					
			$c1_function = $params['c1_function'];
			$value_function = $params['value_function'];
			$value_limit = $params['value_limit'] or 0;
			
			$criteria = $params['criteria'];
			
			//Sorting Parameters
			$sort_field = $params['sort_field'];
			$sort_order = $params['sort_order'];
			
			$c1_form = $this->get_mysql_form($_c1_field , $c1_function);
			
			$value_form = (strlen($value_function) > 0) ? "$value_function($_value_field)" : $_value_field;
			
			$params['start'] = 0;
			$params['limit'] = ($value_limit > 0) ? $value_limit : -1;
			
			$this->prepare_dml($params);
			
			$dml = $this->dml;
			
			//Set the select fields
			$dml->clear_select();
			$dml->select(array('value' => $value_form ,  'c1_val' => $c1_form));
			
			//We need to set order by fields manually since prepare dml would do get field from alias
			$dml->set_order_by($sort_field , $sort_order);
			
			$dml->set_limit($params['start'] , $params['limit']);
			
			$dml->set_group_by('c1_val');
			
			//Pass the array of where clauses to the DML Engine
			$dml->where( $this->get_search_criteria($params) );
			
			$dml->having("value $criteria $value_limit");
			
			$query = $dml->generate_query();
			
			//echo $query;
			if( !( $results = $this->db->query($query) ) )
			{
				flash_message('error' , 'Alert Status check failed for cumulative alert');
				return false;
			}
			else
			{
				if(mysqli_num_rows($results) > 0)
				{
					/*
						Alert is true , please alert
					
					return true;
				}
			}
		}
	}
	*/
	/*
		Structure of $_GET should be ?
		
		'metrics' = array(
			array(
				field => click_id ,
				function => COUNT ,
			) ,
			
			array(
				field => conv ,
				function => SUM ,
			)
		) ,
		
		'group_fields' => array(
			array(
				field => referring_domain
				function => ''
			) ,
			
			array(
				field => click_date
				function => Year-Month
			)
		) ,
		
		//standard filter format
		filter => array(
			
		) ,
		
		//limits
		start
		limit
	*/
	/*
	function group_report()
	{
		$this->called_method = 'group_report';
		$params = $_GET;
		echo "<pre>";
		print_r($params);
		//Fetch the results , the rows
		$this->fetch_group_report_data($params);
		
		$this->set_config('print_checkbox' , false);
		$this->set_config('print_context_menu' , false);
		$this->set_config('print_bulk_action_menu' , false);
		
		//$this->load->view('basict' , array('title' => 'Group Report' , 'content' => $content));
		$this->load_view('group_view');
	}
	*/
	/*
		@brief
		Prepare query and everything and fetch results
		
		@details
		Sample :
		
		metrics[][field]=click_id&metrics[][function]=COUNT
		
		http://localhost/Clients/reportingtool/ins/index.php/clicks/group_report?metrics[0][field]=click_id&metrics[0][function]=COUNT&group_fields[0][field]=referring_domain&group_fields[1][field]=click_date&group_fields[1][function]=YEAR-MONTH&start=10
	*/
	/*
	function fetch_group_report_data($params)
	{
		//print_r($params);
		$metrics = $params['metrics'];
		$group_fields = $params['group_fields'];
			
		//Fields to be selected , this also acts as view field list
		$the_selects = array();
		$view_fields = array();
		
		//Prepare the metric fields
		$c = 1;
		foreach($metrics as $metric)
		{
			$field = $metric['field'];
			$function = $metric['function'];
			
			$_field = $this->get_field_from_alias($field);
			$_form = $this->get_mysql_form($_field , $function);
			
			$the_selects['metric_'.$c] = $_form;
			//$view_fields['metric_'.$c] = $_form;
			$c++;
		}
		
		$the_group_by = array();
		
		//Prepare the group by fields
		$c = 1;
		foreach($group_fields as $a)
		{
			$field = $a['field'];
			$function = $a['function'];
			
			$_field = $this->get_field_from_alias($field);
			$_form = $this->get_mysql_form($_field , $function);
			
			$the_selects['group_by_' . $c] = $_form;
			$the_group_by[] = $_form;
			//$view_fields[] = $field;
			$c++;
		}
		
		print_r($the_selects);
		
		$this->set_view_fields($the_selects);
		
		//Sorting Parameters
		$sort_field = $params['sort_field'];
		$sort_order = $params['sort_order'];
		
		//$c1_form = $this->get_mysql_form($_c1_field , $c1_function);
		
		//$value_form = (strlen($value_function) > 0) ? "$value_function($_value_field)" : $_value_field;
					
		$p['start'] = $start = (int)$params['start'];
		$p['limit'] = $limit = $params['limit'] > 0 ? $params['limit'] : 20;
		
		//Initialise the DML object
		$this->prepare_dml( $p );
		$dml = $this->dml;
		
		//Set the select fields
		$dml->clear_select();
		//$dml->select(array('value' => $value_form ,  'c1_val' => $c1_form));
		//Select the required things
		$dml->select($the_selects);
		
		//We need to set order by fields manually since prepare dml would do get field from alias
		$dml->set_order_by($sort_field , $sort_order);
		
		//$dml->set_limit($p['start'] , $p['limit']);
		
		$dml->set_group_by($the_group_by);
		
		//Pass the array of where clauses to the DML Engine
		$dml->where( $this->get_search_criteria($params) );
		
		$query = $dml->generate_query();
		
		echo $query;
		
		$rows = $this->db->get_rows($query);
		$this->rset =& $rows;
		
		//How to get the result count
		$this->result_count = 1000;
		
		//The paging necessary data
		$data = array('start' => $start , 'limit' => $limit , 'params' => $params);
		$data['result_count'] = $result_count = $this->result_count;
		$this->paging_data = $data;
	}
	*/
}
//End of reporting.php
