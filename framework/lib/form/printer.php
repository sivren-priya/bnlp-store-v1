<?php
/**
	@class printer
	
	@brief
	Provides user interface generation functions for Framework
	* Viraat Form Framework
	Mixin Class printer
	* Provides methods to print generic div sections on page
*/	
class printer
{	
	/**
		@brief
		Method to print cumulation div
	*/
	function print_cumulation_div()
	{
		$class = $this->class_name;
		
		/*$to_cache = ($this->called_method != 'cumulation' and $this->called_method != 'search');
		
		$file_name = $_SESSION['role'].'_'.$class.'_cumulation_div';
		$cache_path = "tmp/cache/$file_name";
		
		if(file_exists($cache_path) and $to_cache)
		{
			return file_get_contents($cache_path);
		}*/
		
		ob_start();
		?>
		<div id="report_table" class="hidden_form" data-title="Report" style="display:none;" >
			
			<form action="<?php echo site_url(array($class , 'cumulation')); ?>" id="cumulation" class="cumulation_section" >
				
				<?php
				
				if($this->get_permission('cumulation') and $this->get_config('enable_cumulation_box') != '0')
				{
					echo $this->get_cumulation_div();
					echo $this->print_search_table();
					
				}
				/*
					Preserve the controller mode.
					Controller mode and modify the way a controller works
			
					controlller/method?cmode=mode_name
				*/
				if(strlen(G('cmode')))
				{
					$cmode = G('cmode');
					echo "<div><input type=\"hidden\" value=\"$cmode\" name=\"cmode\" /></div>";
				}
				?>
			</form>
			
		</div>
		<?php
		
		$o = ob_get_contents();
		ob_end_clean();
		
		$to_cache ? file_put_contents($cache_path , $o) : '';
		
		return $o;
	}
	
	/**
		@brief
		Method to print group by report form
	*/
	function print_group_report_form()
	{
		$params = $_GET;
		
		$class = $this->class_name;
		
		$metrics = $params['metrics'];
		$group_fields = $params['group_fields'];
		
		$l = max(count($metrics) , 1);
		
		$functions = array(
			'' => 'NONE', //None to simply show the value field, no processing/grouping on it.
			'COUNT' => 'COUNT',
			'SUM' => 'SUM' ,
			'AVG' => 'AVERAGE' ,
			'MAX' => 'MAXIMUM' ,
			'MIN' => 'MINIMUM'
		);
		
		//The FIELDS to search on : SEARCH FIELDS
		$search_fields = $this->get_search_fields();
		
		//Now sort the list also
		asort($search_fields);
		
		ob_start();
		?>
		<div id="group_report_form" class="hidden_form" data-title="Group Report" style="display:none;" >
			<form action="<?php echo site_url("$class/group_report"); ?>" class="cumulation_section">
			
			<div>
			
			<h4>Metrics</h4>
			<?php
			$o = "
				<table>
				<tr><td>
				<table class='normal filter_rules' data-row_count='$l'>
				<tr>
					<td>
						<script>
						$(function() {
							
						});
						</script>
					</td>
				</tr>
			";
			
			for($i = 0 ; $i < $l; $i++)
			{
				$field = $metrics[$i]['field'];
				$function = $metrics[$i]['function'];
				
				$o .= "<tr class=\"multientry_row\" data-row_number=\"$i\">";
				
				//Print the search fields list
				$o .= "<td>" . drop_down_a("metrics[$i][field]" , $search_fields , $field) . "</td>";
				
				//Print the operator/criteria list
				$o .= "<td>" . drop_down_a("metrics[$i][function]" , $functions , $function) . "</td>";
				
				//Print the remove button
				$o .= "<td>";
				$o .= "<input type=\"button\" value=\"Remove\" onclick=\"remove_multi(this)\"/>";
				$o .= "</td></tr>";
	
			}
			
			$o .= '
				</table>
				</td></tr>
				<tr><td align="right" style="padding-top:5px;"><input type="button" value="Add Metric" rel="filter_rules" class="save add_multi" /></td></tr>
			</table>
			
			';
				
			echo $o;
				
			?>
			<h4>Group By </h4>
			<?php
			$o = "
				<table>
				<tr><td>
				<table class='normal filter_rules'>
			";
			
			for($i = 0 ; $i < $l; $i++)
			{
				$field = $metrics[$i]['field'];
				$function = $metrics[$i]['function'];
				
				$o .= "<tr class=\"multientry_row\">";
				
				//Print the search fields list
				$o .= "<td>" . drop_down_a("group_fields[$i][field]" , $search_fields , $field) . "</td>";
				
				//Print the operator/criteria list
				$o .= "<td>" . drop_down_a("group_fields[$i][function]" , $this->field_functions , $function , 1) . "</td>";
				
				//Print the remove button
				$o .= "<td>";
				$o .= "<input type=\"button\" value=\"Remove\" onclick=\"remove_multi(this)\"/>";
				$o .= "</td></tr>";
	
			}
			
			$o .= '
				</table>
				</td></tr>
				<tr><td align="right" style="padding-top:5px;"><input type="button" value="Add Group" rel="filter_rules" class="save add_multi" /></td></tr>
			</table>
			</div>	
			';
				
			echo $o;
			
				

			echo $this->print_search_table(false);
			/*
				Preserve the controller mode.
				Controller mode and modify the way a controller works
		
				controlller/method?cmode=mode_name
			*/
			if(strlen(G('cmode')))
			{
				$cmode = G('cmode');
				echo "<input type=\"hidden\" value=\"$cmode\" name=\"cmode\" />";
			}
			?>
			<br /><br />
			<input type="submit" name="submit" value="Submit" />
			</form>
			
		</div>
		<?php
		
		$o = ob_get_contents();
		ob_end_clean();
		
		$to_cache ? file_put_contents($cache_path , $o) : '';
		
		return $o;
	}
	
	/**
		Method to print cumulation div
	*/
	function print_alert_div()
	{
		$class = $this->class_name;
		
		$to_cache = ($this->called_method != 'cumulation' and $this->called_method != 'search');
		
		$file_name = $_SESSION['role'].'_'.$class.'_cumulation_div';
		$cache_path = "tmp/cache/$file_name";
		
		if(file_exists($cache_path) and $to_cache)
		{
			//return file_get_contents($cache_path);
		}
		
		ob_start();
		?>
		<div id="alert_table" class="hidden_form" data-title="Create Alert" style="display:none;">
			<form action="<?php echo site_url(array($class , 'alert')); ?>" id="alert" class="cumulation_section" method="post">
				<?php
				
				if($this->get_permission('cumulation') and $this->get_config('enable_cumulation_box') != '0')
				{
					echo $this->get_alert_div();
					//echo $this->print_search_table();
				}
				/*
					Preserve the controller mode.
					Controller mode and modify the way a controller works
			
					controlller/method?cmode=mode_name
				*/
				if(strlen(G('cmode')))
				{
					$cmode = G('cmode');
					echo "<div><input type=\"hidden\" value=\"$cmode\" name=\"cmode\" /></div>";
				}
				?>
			</form>
		</div>
		<?php
		
		$o = ob_get_contents();
		ob_end_clean();
		
		$to_cache ? file_put_contents($cache_path , $o) : '';
		
		return $o;
	}
	
	function print_filter_div()
	{
		$class = $this->class_name;
		/*
		$to_cache = ($this->called_method != 'search');
		
		$file_name = $_SESSION['role'].'_'.$class.'_filter_div';
		$cache_path = "tmp/cache/$file_name";
		
		if(file_exists($cache_path) and $to_cache)
		{
			return file_get_contents($cache_path);
		}
		*/
		ob_start();
		?>
		<div id="search_table" class="hidden_form" data-title="Search" style="display:none;">
			<form action="<?php echo site_url(array($class , 'search')); ?>" id="filter" class="cumulation_section">
				<?php
				
				if($this->get_permission('search') and  $this->get_config('enable_filter_box') != '0')
				{
					echo $this->print_search_table();
				}
				/*
					Preserve the controller mode.
					Controller mode and modify the way a controller works
			
					controlller/method?cmode=mode_name
				*/
				if(strlen(G('cmode')))
				{
					$cmode = G('cmode');
					echo "<div><input type=\"hidden\" value=\"$cmode\" name=\"cmode\" /></div>";
				}
				?>
			</form>
		</div>
		<?php
		
		$o = ob_get_contents();
		ob_end_clean();
		
		$to_cache ? file_put_contents($cache_path , $o) : '';
		
		return $o;
	}
	
	function print_custom_view_div()
	{
		$class = $this->class_name;
		
		ob_start();
		?>
		<div id="custom_view_table" class="hidden_form" data-title="Custom View" style="display:none;">
			<form action="<?php echo $class; ?>/custom_view" id="custom_view" method="POST" class="cumulation_section">
			<?php 
			if($this->get_permission('custom_view') and $this->get_config('enable_custom_view') != '0' || true)
			{
				echo "<h4>View Name:</h4><input name='name' value='".$this->view_name."'/>";
				echo $this->print_search_table();
				echo $this->print_fields_table();
			}
			?>
			<input type="submit" name="submit" value="Submit" class="button" />
			</form>
		</div>
		<?php
		$o = ob_get_contents();
		ob_end_clean();
		
		return $o;
	}
	
	function get_alert_div()
	{
		$class = $this->class_name;
		
		$value_field = G('value_field');
		$value_function = G('value_function');
		
		$cumulation_fields = array();
		$view_fields = $this->get_view_fields();
		foreach($view_fields as $name => $prop)
		{
			$label = $prop['label'];
			$cumulation_fields[$name] = $label;
		}
						
		//Search Operators
		$operators = array(
			'=' => 'Exactly' ,
			'!=' => 'Not Exactly' ,
			'&gt;' => 'Greater Than' ,
			'&lt;' => 'Less Than' ,
			'BETWEEN' => 'In Range' ,
			'NOT BETWEEN' => 'Not in Range' ,
			'IN' => 'In Set' ,
			'NOT IN' => 'Not In Set' ,
		);
		
		$alert_mode = ($this->called_method == 'cumulation') ? 'cal' : 'tal';
			
		ob_start();
		?>
		<div id="alert_fields" class="cumulation_section">
			<table class="normal">
				<?php
				
				if($this->called_method != 'cumulation')
				{
				?>
				<tr>
				<td>Select Value Field :</td>
				<td><?php echo drop_down_a('value_field' , $cumulation_fields , $value_field); ?></td>
				<td>Function over Value Field</td>
				<td>
				<?php
					$functions = array(
						'' => 'NONE', //None to simply show the value field, no processing/grouping on it.
						'COUNT' => 'COUNT',
						'SUM' => 'SUM' ,
						'AVG' => 'AVERAGE' ,
						'MAX' => 'MAXIMUM' ,
						'MIN' => 'MINIMUM'
					);
					
					echo drop_down_a('value_function' , $functions , $value_function);
				?>
				</td>
				</tr>
				<?php
				}
				?>
				<tr>
				<td>Value Limit :</td>
				<td><input type="text" name="value_limit" value="<?php echo $value_limit; ?>" /></td>
				<td>Criteria</td>
				<td><?php echo drop_down_a('criteria' , $operators , $criteria); ?></td>
				</tr>
				
				<tr><td>Name :</td><td><input type="text" name="name" value="<?php echo $dashlet; ?>" /></td>
				<td>Category :</td><td><?php echo drop_down('dashboard_id' , 'vt_dashboards' , 'id' ,'name' , $dc_id ); ?></td></tr>
				
				<tr>
					<td colspan="4">
						Function YEAR-MONTH , YEAR and MONTH should be applied to date fields only. Function SUM should be
						applied to Numeric fields only.
					</td>
				</tr>
				<tr>
					<td colspan="4" align="right"><input type="submit" name="submit" value="Create Alert" class="button" /></td>
				</tr>
			</table>
			<input type="hidden" name="alert_mode" value="<?php echo $alert_mode; ?>" />
		</div>
		<?php
		$content = ob_get_contents();
		ob_end_clean();
		return $content;
	}
	
	function get_cumulation_div()
	{
		$class = $this->class_name;
		
		//Get the fields
		$c1_field = G('c1_field');
		$c2_field = G('c2_field');
		$value_field = G('value_field');
		
		//Get the field modifiers
		$c1_function = G('c1_function');
		$c2_function = G('c2_function');
		$value_function = G('value_function');
		$value_limit = G('value_limit');
		
		//get the Sort Parameters
		$sort_field = G('sort_field');
		$sort_order = G('sort_order');
		
		//Get the graph type
		$graph_type = G('graph_type');
		
		ob_start();
		?>
		<h4>Reporting Options:</h4>
		<div id="cumulation_fields" class="cumulation_section">
			<table class="normal">
				<tr>
				<td>Select Field 1 : </td>
				<td>
					<?php 
						$cumulation_fields = array();
						$view_fields = $this->get_all_view_fields();
						foreach($view_fields as $name => $prop)
						{
							$label = $prop['label'];
							$cumulation_fields[$name] = $label;
						}
						echo drop_down_a('c1_field' , $cumulation_fields , $c1_field); 
					?>
				</td>
				<td>Function over Field 1</td>
				<td><?php echo drop_down_a('c1_function' , $this->field_functions , $c1_function , 1); ?>
				</td>
				</tr>
				
				<tr>
					<td>Select Field 2 : </td><td><?php echo drop_down_a('c2_field' , $cumulation_fields , $c2_field); ?></td>
					<td>Function over Field 2</td>
					<td><?php echo drop_down_a('c2_function' , $this->field_functions , $c2_function , 1); ?></td>
				</tr>
				
				<tr>
				<td>Select Value Field :</td>
				<td><?php echo drop_down_a('value_field' , $cumulation_fields , $value_field); ?></td>
				<td>Function over Value Field</td>
				<td>
					<?php
					$functions = array(
						'' => 'NONE', //None to simply show the value field, no processing/grouping on it.
						'COUNT' => 'COUNT',
						'SUM' => 'SUM' ,
						'AVG' => 'AVERAGE' ,
						'MAX' => 'MAXIMUM' ,
						'MIN' => 'MINIMUM'
					);
					echo drop_down_a('value_function' , $functions , $value_function);
					?>
				</td>
				</tr>
				
				<tr>
				<td>Value Limit :</td>
				<td><input type="text" name="value_limit" value="<?php echo $value_limit; ?>" /></td>
				<td>Graph Type</td>
				<td><?php echo drop_down_a('graph_type' , $this->graph_types , $graph_type); ?></td>
				</tr>
				
				<tr>
				<td>Sort By :</td>
				<td>
					<?php
					$functions = array(
										'c1_val' => 'Field 1' ,
										'value' => 'Value'
										);
					echo drop_down_a('sort_field' , $functions , $sort_field);
					?>
				</td>
				<td>Sort Order</td>
				<td>
					<?php
					$functions = array(
										'ASC' => 'Ascending' ,
										'DESC' => 'Descending'
										);
					echo drop_down_a('sort_order' , $functions , $sort_order);
					?>
				</td>
				</tr>
				
				<tr>
					<td colspan="4">
						Function YEAR-MONTH , YEAR and MONTH should be applied to date fields only. Function SUM should be
						applied to Numeric fields only.
					</td>
				</tr>
				<tr>
					<td colspan="4" align="right">
						<input type="submit" name="submit" value="1D-Cumulation" class="button" />
						<input type="submit" name="submit" value="2D-Cumulation" class="button" />
					</td>
				
				</tr>
			</table>
			
		</div>
		<?php
		$content = ob_get_contents();
		ob_end_clean();
		return $content;
	}
	
	/**
		@brief
		The Bookmark Dialog to bookmark a page
	*/
	function print_bookmark_form()
	{
		$dashlet = G('dashlet');
		$dc_id = G('dc_id');
		?>
		<div id="bookmark_form" class="hidden_form" data-title="Bookmark this Page" >
			<form action="<?php echo site_url("{$this->class_name}/bookmark");?>" method="post">
			<table class="normal">
				<tr><td>Name :</td><td><input type="text" name="name" value="<?php echo $dashlet; ?>" /></td></tr>
				<tr><td>Category :</td><td><?php echo drop_down('dashboard_id' , 'vt_dashboards' , 'id' ,'name' , $dc_id ); ?></td></tr>
				<tr><td colspan="4"><input type="submit" name="submit" value="Done" /></td></tr>
			</table>
			</form>
		</div>
		<?php
	}
	
	/**
		@brief
		The Bookmark Dialog to bookmark a page
	*/
	function print_report_form()
	{
		$dashlet = G('dashlet');
		$dc_id = G('dc_id');
		?>
		<div id="report_form" class="hidden_form" data-title="Add to Reports" style="display:none;">
			<form action="<?php echo $this->class_name; ?>/report" method="post">
			<table class="normal">
				<tr><td>Name :</td><td><input type="text" name="name" value="<?php echo $dashlet; ?>" /></td></tr>
				<tr><td>Category :</td><td><?php echo drop_down('dashboard_id' , 'vt_dashboards' , 'id' ,'name' , $dc_id ); ?></td></tr>
				<tr><td colspan="4"><input type="submit" name="submit" value="Done" /></td></tr>
			</table>
			</form>
		</div>
		<?php
	}
	
	function print_dashboard_form()
	{
		
		$dashlet = G('dashlet');
		$dc_id = G('dc_id');
		
		?>
		<div id="dashboard_form" class="report_form hidden_form" data-title="Add to Dashboard">
 			<form action="<?php echo site_url("{$this->class_name}/dashboard"); ?>" method="post">
			<table class="normal">
				
				<tr><td>Name :</td><td><input type="text" name="name" value="<?php echo $dashlet; ?>" /></td></tr>
				<tr><td>Dashboard :</td><td><?php echo drop_down('dashboard_id' , 'vt_dashboards' , 'id' ,'name' , $dc_id ); ?></td></tr>
				
				<tr>
					<td>Value :</td>
					<td>	
						<?php echo drop_down_a('function' , array('COUNT' => 'Total Number' , 'SUM' => 'Total Sum' ,'AVG' => 'Average' , 'MAX' => 'Maximum')); ?>
						 of
						 <?php
						 	$view_fields = $this->get_all_view_fields();
						 	echo "<select name=\"view_field\">";
						 	foreach($view_fields as $field => $prop)
						 	{
						 		echo "<option value=\"$field\">{$prop['label']}</option>";
						 	}
						 	echo "</select>";
						 ?>
					</td>
				</tr>
				<tr>
					<td colspan="4">
						<input type="hidden" name="mode" value="sts" />
						<input type="submit" name="submit" value="Done" />
					</td>
				</tr>
			</table>
			
			</form>
		</div>
		<?php
	}
	
	/**
		@brief
		Print the dashboard form
	*/
	function print_dashboard_form_c()
	{
		?>
		<div id="dashboard_form" class="report_form hidden_form" data-title="Add to Dashboard">
			<form action="<?php echo site_url("{$this->class_name}/dashboard"); ?>" method="post">
			
			<table class="normal">
				<tr><td>Name :</td><td><input type="text" name="name" value="<?php echo $dashlet; ?>" /></td></tr>
				<tr><td>Dashboard :</td><td><?php echo drop_down('dashboard_id' , 'vt_dashboards' , 'id' ,'name' , $dc_id ); ?></td></tr>
				<tr><td>Mode :</td><td><?php echo drop_down_a('mode' , array('ctl' => 'Table' ,'cgp' => 'Graph')); ?></td></tr>
				<tr><td colspan="4"><input type="submit" name="submit" value="Done" /></td></tr>
			</table>
			
			</form>
		</div>
		<?php
	}
	
	/**
		@brief
		Print the export form
	*/
	function print_export_form()
	{
		$params = $_GET;
		
		//The formats to export
		$formats = array(
			'csv' => 'CSV (Excel Compatible)' ,
			'tsv' => 'TSV' ,
			'html' => 'HTML' ,
			'xml' => 'XML',
			//'pdf' => 'PDF' ,
			//'excel' => 'Excel' ,
		);
		
		//Amount of entries to export out
		$entries = array(
			'visible' => 'Visible' ,
			'all' => 'All'
		);
		
		//Compression to use
		$compression = array(
			'none' => 'None' ,
			'zip' => 'Zip' ,
			'bzip' => 'Bzip' ,
			'gz' => 'GZ' ,
		);
		
		?>
		<div id="export_form" class="report_form hidden_form" data-title="Export <?php echo $this->module; ?> Data">
			<form action="<?php echo site_url($this->class_name.'/export/'.$this->called_method.'?'.makeurl($params)); ?>" method="post">
			<table class="normal">
				<tr>
					<td>Format :</td>
					<td><?php echo drop_down_a('format' , $formats); ?></td>
				</tr>
				<tr>
					<td>Entries :</td>
					<td><?php echo drop_down_a('entries' , $entries); ?></td>
				</tr>
				<tr>
					<td>Compression :</td>
					<td><?php echo drop_down_a('compression' , $compression); ?></td>
				</tr>
				<tr><td colspan="4"><input type="submit" name="submit" value="Download" /></td></tr>
			</table>
			</form>
		</div>
		<?php
	}
	
	
	/**
		@brief
		Print the import form
	*/
	function print_import_form()
	{
		$class = $this->class_name;
		$result = $this->db->query("SELECT * FROM vt_import_maps WHERE class = '$class' ");
		$maps = array();
		while( $r = mysqli_fetch_assoc($result))
		{
			$id = $r['id'];
			$name = $r['name'];
			
			$maps[$id] = $name;
		}
		
		?>
		<div id="import_form" class="report_form hidden_form" data-title="Import Data into <?php echo $this->class_name; ?>">
			<form action="<?php echo site_url($this->class_name.'/import'); ?>" method="post" enctype="multipart/form-data">
			
			<table class="normal">
				<tr>
					<td>File :</td>
					<td><input name="import_file" type="file" data-file_type="csv|xls|tsv" /></td>
				</tr>
				<tr>
					<td>Format :</td>
					<td>
						<select name="input_format" onchange="import_format_changed(this);">
							<optgroup label="Delimiter Separated values">
								<option value="auto">Auto Detect</option>
								<option value="csv">CSV (Comma Separated Values)</option>
								<option value="tsv">TSV (TAB Separated Values)</option>
								<option value="psv">PIPE Delimited Values</option>
								<option value="other">Other</option>
							</optgroup>
							<optgroup label="Other Formats">
								<option value="excel">Excel 5/95/97/2000</option>
								<option value="excel2003">Excel 2003</option>
								<option value="excel2007">Excel 2007</option>
							</optgroup>
						</select>
						<br /><br />
						
						<div id="import_specs" style="display:none;">
							<table>
								<tr><td>Field Delimiter :</td><td><input name="delimiter" /></td></tr>
								<tr><td>Field Encloser :</td><td><input name="enclosure" /></td></tr>
							</table>	
						</div>
					
					</td>
				</tr>
				
				<tr>
					<td>Use Save Map :</td>
					<td>
						<?php echo drop_down_a('map_id' , $maps , '' , true , ''); ?>
					</td>
				</tr>
				<tr>
					<td>Omit Mapping :</td>
					<td><input name="omit_map" value="1" type="checkbox" /> </td>
				</tr>
				<tr><td colspan="4"><input type="submit" name="submit" value="Submit" /></td></tr>
			</table>
			</form>
		</div>
		<?php
	}
	
	/**
		Print the tool divs	
	*/
	function print_tool_divs($to_print = 1)
	{
		$this->bm->start('print_tool_divs');
		
		/*
		$class = $this->class_name;
		$file_name = $_SESSION['role'].'_'.$class.'_tool_div';
		$cache_path = "tmp/cache/$file_name";
		
		$apc = load_class('Apc');
		
		$to_return = true;
		
		if( $apc->exists($cache_path) )
		{
			$o = $apc->get($cache_path);
			if($to_print == 0)
			{
				$to_return = $o;
			}
			else
			{
				echo $o;
			}
			
			$this->bm->stop('print_tool_divs');
			return $to_return;
		}
		else if(file_exists($cache_path))
		{
			$o = file_get_contents($cache_path);
			
			if($to_print == 0)
			{
				$to_return =  $o;
			}
			else
			{
				echo $o;
			}
			
			$this->bm->stop('print_tool_divs');
			return $to_return;
		}
		
		*/
		
		$o = '';
		
		ob_start();
		
		echo $this->print_cumulation_div();
		echo $this->print_group_report_form();
		echo $this->print_alert_div();
		echo $this->print_filter_div();
		echo $this->print_custom_view_div();
				
		if($this->get_permission('bookmark'))
		{
			$this->print_bookmark_form(); 
		}
		
		if(true)
		{
			$this->print_report_form(); 
		}
				
		
				
		if($this->get_permission('export'))
		{
			$this->print_export_form(); 
		}
		
		if($this->get_permission('import'))
		{
			$this->print_import_form(); 
		}
		
		if($this->get_permission('dashboard'))
		{
			if($this->called_method == 'cumulation')
			{
				$this->print_dashboard_form_c();
			}
			else
			{
				$this->print_dashboard_form();
			}
		}
		
		if(true)
		{
			$this->load_view('email_form'); 
		}
		
		$o = ob_get_contents();
		ob_end_clean();
				
		/*
		file_put_contents($cache_path , $o);
		
		$apc->set($cache_path , $o);
		*/
		
		if($to_print == 0)
		{
			return $o;
		}
		else
		{
			echo $o;
			return;
		}
		
	}
	
	/**
		@brief
		Generate the Actions menu based on permissions
		
		@details
		Links are :
		1. Bookmark
		2. Search/Filter
		3. Cumulation/Report
		4. Add to Dashboard
		5. Print
		6. Export
		7. Import
		8. Configure
		9. Create Alert
	*/
	function print_action_menu()
	{
		$o = '';
		
		$c = 0;
		if($this->get_permission('bookmark'))
		{
			$o .= "<li><a onclick=\"$('#bookmark_form').dialog('open');\">" . translate('Bookmark Page') ."</a></li>";
			$c++;
		}
		if($this->get_permission('search') and $this->get_config('enable_filter_box') != '0') 
		{
			$o .= "<li><a onclick=\"$('#search_table').dialog('open');\">" . translate('Advanced Search') . "</a></li>";
			$c++;
		}
		if($this->get_permission('cumulation') and $this->get_config('enable_cumulation_box') != '0')
		{
			$o .= "<li><a onclick=\"$('#report_table').dialog('open');\">" . translate('Reporting') . "</a></li>";
			$c++;
		}
		/*
		if($this->get_permission('cumulation')  and get_option('enable_group_report') == '1')
		{
			$o .= "<li><a onclick=\"$('#group_report_form').dialog('open');\">" . translate('Group Report') . "</a></li>";
			$c++;
		}
		*/
		if($this->get_permission('dashboard'))
		{
			$o .= "<li><a onclick=\"$('#dashboard_form').dialog('open');\">" . translate('Add to Dashboard') . "</a></li>";
			$c++;
		}
		/*
		if($this->get_permission('print'))
		{
			if($this->called_method == "cumulation")
			{
				$o .= "<li><a href=\"{$this->class_name}/{$this->called_method}/1/?" . makeurl($_GET) . "\" target=\"_blank\">" . translate('Print') . "</a></li>";
				$c++;
			}
			else
			{
				$o .= "<li><a href=\"{$this->class_name}/_print/{$this->called_method}?" . makeurl($_GET) . "\" target=\"_blank\">" . translate('Print') . "</a></li>";
				$c++;
			}
		}
		*/
		
		$cmode = $this->get_cmode();
		$bs = array(
			'export' => "<li><a onclick=\"$('#export_form').dialog('open')\">" . translate('Export Data') . "</a></li>" ,
			'import' => "<li><a onclick=\"$('#import_form').dialog('open')\">" . translate('Import Data') . "</a></li>" ,
			'configure' => "<li><a href=\"".site_url("{$this->class_name}/configure?cmode=$cmode")."\">" . translate('Configure') . "</a></li>" ,
			'alert' => "<li><a onclick=\"$('#alert_table').dialog('open');\">" . translate('Create Alert') . "</a></li>" ,
		);
		
		foreach($bs as $func => $link)
		{
			if($this->get_permission( $func ))
			{
				$o .= $link;
				$c++;
			}
		}
		
		//If link count > 0
		if($c)
		{
			$o = "
			
<div class=\"actions_parent\">

	<a class=\"show_actions\">". translate('Actions'). "<b>&#9660;</b></a>

	<ul class=\"actions\">$o
	
		</ul>

</div>
";
		}
		
		return $o;
	}
	
	
	/**
		@brief
		Print the toolbar buttons
		We cannot cache this because add button may have pulley parameters
	*/
	function print_toolbox()
	{		
		$o = '';
		
		ob_start();
		
		//print the action menu
		//$this->load_view('action_menu');
		echo $this->print_action_menu();
		
		//Now print the toolbar buttons
		foreach($this->toolbar_buttons as $name => $prop)
		{
			if(!isset($prop['label']))
			{
				$prop['label'] = make_title($name);
			}
			echo "<a class=\"toolbar_button\" href=\"".site_url($prop['link'])."\">{$prop['label']}</a> ";
		}
			
		//Bulk entry button
		if($this->get_config('bulk_entry') === true)
		{
			echo "<a class=\"bulk_add_button\" href=\"".site_url($this->class_name."/bulk_entry")."\">Bulk Entry</a> ";
		}
		
		if($this->get_config('view_mode_list') === true)
		{
			if( G('view_mode') == 'list' )
			{
				echo "<a class=\"bulk_add_button\" href=\"{$this->class_name}/{$this->called_method}?view_mode=table\">Table View</a> ";
			}
			else
			{
				echo "<a class=\"bulk_add_button\" href=\"{$this->class_name}/{$this->called_method}?view_mode=list\">List View</a> ";
			}
		}
		
		$this->print_button_add();
		
		$this->print_list_views();
		
		$o = ob_get_contents();
		ob_end_clean();
				
		return $o;
	}
	
	function print_date_control()
	{ 
		ob_start();

		$params = $_GET;
		$controller = "{$this->class_name}/";
		$called_method = $this->called_method == "view" ? "search":$this->called_method;
		$form_url = $controller.$called_method;
		
		$view_fields = $this->get_all_view_fields();
		foreach($view_fields as $key=>$value)
		{
			if($value['type'] == "date")
			{ 
				$key_remove = array_keys($params['fields'], $key);
				foreach($key_remove as $k)
				{
					if($params['operators'][$k] == ">=")
					{
						$from_date = $this->from_date = $params['terms'][$k];
					}
					else if($params['operators'][$k] == "<=")
					{
						$to_date = $this->to_date = $params['terms'][$k];
					}
					unset($params['grps'][$k]);
					unset($params['cons'][$k]);
					unset($params['fields'][$k]);
					unset($params['operators'][$k]);
					unset($params['terms'][$k]);
				}
				if(!$date_field) $date_field = $key;
				if($_GET['fields'][0] == $key && $_GET['fields'][1] == $key) { $selected = "selected = 'selected'"; }
				else { $selected = ""; }
				$options .= "<option value=\"$key\" $selected>{$value['label']}</option>";
			}
		}
		if($date_field)
		{
		?>
		<div class="date_control">
			<form action="<?php echo site_url($form_url); ?>" method="GET" id="entry_form">
				<select name="dropdown" class="date_control_dropdown">
					<?php echo $options; ?>
				</select>
				<input name="fields[]" type="hidden" value="<?php echo $date_field; ?>"/>
				From: <input class="datepicker" name="terms[]" type="text" data-format="dd-mm-yy" value="<?php echo $from_date; ?>" autocomplete="off"/>
				<input name="grps[]" type="hidden" value="0"/>
				<input name="cons[]" type="hidden" value="AND"/>
				<input name="operators[]" type="hidden" value=">="/>
				
				<input name="fields[]" type="hidden" value="<?php echo $date_field; ?>"/>
				To: <input class="datepicker" name="terms[]" type="text" data-format="dd-mm-yy" value="<?php echo $to_date; ?>" autocomplete="off"/>
				<input name="grps[]" type="hidden" value="0"/>
				<input name="cons[]" type="hidden" value="AND"/>
				<input name="operators[]" type="hidden" value="<="/>
				<?php 
				if($params)
				{
					foreach($params as $key=>$value) 
					{
						if(is_array($value)) { 
							foreach($value as $k=>$v)
							{ ?>
								<input type="hidden" name="<?php echo $key; ?>[]" value="<?php echo $v; ?>" />
							<?php }
						}
						else
						{
							if($key == "submit")
							{ ?>
								<input type="submit" name="submit" value="<?php echo $value; ?>"/>
							<?php }
							else
							{
							?>
								<input type="hidden" name="<?php echo $key; ?>" value="<?php echo $value; ?>" />
							<?php
							}
						}
					}
				}
				if(!$params['submit'])
				{ ?>
					<input type="submit" name="submit" value="Search"/>
				<?php
				}
				?>
			</form>
		</div>
		<?php 
		}
		$content = ob_get_contents();
		ob_end_clean();
		return $content;
	}
	
	/**
		@brief
		The add button - New Entry form
		
		@details
		Prints the Add button based on permissions
	*/
	function print_button_add()
	{
		if($this->get_permission('add') and $this->get_config('disable_add') != 1 and count($this->input_fields) > 0)
		{
			if(strlen(G('pull_field')) and strlen(G('pull_value')))
			{
				$pull_field = G('pull_field');
				$pull_value = G('pull_value');
				
				$str = "?pull_field=$pull_field&amp;pull_value=$pull_value";
			}
			
			//Put a button for Multiple Entry creation if there is a provision
			if(isset($this->multi_add_field))
			{
				echo "<a class=\"button greenbutton\" href=\"{$this->class_name}/multi_add\">Create Multiple</a> ";
			}
			if($this->module=='Mlcb Application'){
				echo "<a class=\"add_button\" href=\"".site_url("{$this->class_name}/add$str")."?mode=NI\"><span class=\"add_icon\">+</span>" . translate('Add') . " {$this->module}(Company)</a> ";
				echo "<a class=\"add_button\" href=\"".site_url("{$this->class_name}/add$str")."\"><span class=\"add_icon\">+</span>" . translate('Add') . " {$this->module}(Personal)</a> ";
			}else{
				echo "<a class=\"add_button\" href=\"".site_url("{$this->class_name}/add$str")."\"><span class=\"add_icon\">+</span>" . translate('Add') . " {$this->module}</a> ";
			}
			
			
		}
	}
	
	/**
		@brief
		Print duplicate button based on permissions
	*/
	function print_button_duplicate($key)
	{
		if($this->get_permission('add') and $this->get_config('disable_add') != 1)
		{
			if(strlen(G('pull_field')) and strlen(G('pull_value')))
			{
				$pull_field = G('pull_field');
				$pull_value = G('pull_value');
				
				$str = "?pull_field=$pull_field&amp;pull_value=$pull_value";
			}
			
			//Put a button for Multiple Entry creation if there is a provision
			if(isset($this->multi_add_field))
			{
				echo "<a class=\"button greenbutton\" href=\"{$this->class_name}/multi_add\">Create Multiple</a> ";
			}
			
			echo "<a class=\"duplicate_button\" href=\"".site_url("{$this->class_name}/copy/$key$str")."\">".translate('Duplicate')."</a>";
		}
	}
	
	/**
		@brief
		Cumulation button
	*/
	function print_button_cumulation()
	{
		//Cumulation button
		if(
			($this->get_permission('cumulation') or $this->get_permission('search')) 
			and 
			($this->get_config('enable_filter_box') != '0' or $this->get_config('enable_cumulation_box') != '0')
		)
		{
			echo "<a class=\"button\" onclick=\"$('#report_table').dialog('open')\">".translate('Cumulation')."</a> ";
		}
	}
	
	/**
		@brief
		Create Alert Button
	*/
	function print_button_alert()
	{
		echo "<a class=\"button\" onclick=\"$('#alert_table').dialog('open')\">".translate('Create Alert')."</a> ";
	}
	
	/**
		@brief
		Generate the table of advanced search
	*/
	function print_search_table($search_button = true)
	{
		//Search Operators
		$operators = array(
			'LIKE' => 'Similar' ,
			'NOT LIKE' => 'Not Similar' ,
			'=' => 'Exactly' ,
			'!=' => 'Not Exactly' ,
			'>' => 'Greater Than' ,
			'>=' => 'Greater Than & Equal' ,
			'<' => 'Less Than' ,
			'<=' => 'Less Than & Equal' ,
			'BETWEEN' => 'In Range' ,
			'NOT BETWEEN' => 'Not in Range' ,
			'IN' => 'In Set' ,
			'NOT IN' => 'Not In Set' ,
			'REGEXP' => 'Matching Regex' ,
			'NOT REGEXP' => 'Not Matching Regex'
		);
		
		$cons = array(
			'AND' => 'AND' ,
			'OR' => 'OR'
		);
		
		$grps = array(
			'0' => 'UnGrouped' ,
			'1' => 'Grouped with Previous'
		);
		
		//The FIELDS to search on : SEARCH FIELDS
		$search_fields = $this->get_search_fields();
		
		//make a map of field => label
		foreach($search_fields as $field => $prop)
		{
			$search_fields[$field] = $prop['label'];
		}
		
		//Now sort the list also
		asort($search_fields);
		
		//Add the all fields search option - But with caution , since it will make queries very slow , configurable from root
		if(get_option('enable_search_all') == 1)
		{
			$search_fields = array_merge( array('*' => 'All') , $search_fields);
		}
		
		//if($this->called_method == 'search')
		//{
		$params = $_GET;
		//}
				
		$s_fields = $params['fields'];
		$s_operators = $params['operators'];
		$s_grps = $params['grps'];
		$s_cons = $params['cons'];
		$s_terms = $params['terms'];
		
		$l = count($s_fields) == 0 ? 1 : count($s_fields);
		
		
		$o = "
		<div id=\"search_fields\">
		<h4>Filter Criteria:</h4>
		<table class=''>
			
			<tr><td>
			<table class='normal filter_rules'>";
			
		for($i = 0 ; $i < $l; $i++)
		{
			$field = $s_fields[$i];
			$operator = $s_operators[$i];
			$grp = $s_grps[$i];
			$con = $s_cons[$i];
			$term = $s_terms[$i];
			
			$o .= "<tr class=\"multientry_row\">";
			
			$o .= "<td>" . drop_down_a("grps[]" , $grps , $grp) . "</td>";
						
			$o .= "<td>" . drop_down_a("cons[]" , $cons , $con) . "</td>";
			
			//Print the search fields list
			$o .= "<td>" . drop_down_a("fields[]" , $search_fields , $field) . "</td>";
			
			//Print the operator/criteria list
			$o .= "<td>" . drop_down_a("operators[]" , $operators , $operator) . "</td>";
			
			//Print the filter input field
			$o .= "<td>";
			$o .= "<input type=\"text\" value=\"$term\" name=\"terms[]\" />";
			$o .= "</td>";
			
			//Print the remove button
			$o .= "<td>";
			$o .= "<input type=\"button\" value=\"Remove\" onclick=\"remove_multi(this)\"/>";
			$o .= "</td></tr>";

		}
		
		
		if($search_button == true)
		{
			$s = "<input class=\"save\" type=\"submit\" name=\"submit\" value=\"Search\" />";
		}
		
		$o .= "</table>
		
		</td></tr>
		
		<tr><td align=\"right\" style=\"padding-top:5px;\"><input type=\"button\" value=\"Add Criteria\" rel='filter_rules' class='save add_multi' />$s</td></tr>
		
		</table>
		
		</div>";
		
		return $o;
	}
	
	function print_fields_table()
	{
		$view_fields = $this->view_fields;
		$available_fields = $this->available_fields;
		$available_fields = array_diff_key($available_fields, $view_fields);
		
		$o = "<h4>Fields:</h4><div class='cumulation_section' id='custom_view'>
		
		<table id='select_view_fields'><tr>
		
		<td><select name='' multiple='multiple' class='transfer from'>";
		foreach($available_fields as $key=>$value)
		{
			$o .= "<option value='$key'>{$value['label']}</option>";
		}
		$o .= "</select></td>
		
		<td><a href='' class='remove button'><</a> <a href='' class='insert button'>></a></td>
		<td><select name='' multiple='multiple' class='transfer to'>";
		
		foreach($view_fields as $key=>$value)
		{
			$o .= "<option value='$key'>{$value['label']}</option>";
		}
		
		$o .= "
		</select></td>
		<td><a href='' class='up button'>Up</a> <a href='' class='down button'>Down</a></td>
		</tr>
		</table>
		</div>
		";
		
		return $o;
	}
	
	/**
		@brief
		Print the the quick search form
		
		@details
		This will print the quick search form on pages like view , search , quick_search etc
		
		@author Prasshhant Pugalia
		
		@return The html of quick search form
	*/
	function print_quick_search_box()
	{	
		$params = $_GET;
		
		$class = $this->class_name;
		
		//Get the default fields to select
		$default_qs_fields = unserialize( $this->get_option('default_qs_fields') );
		
		$dqsf = array();
		
		foreach($default_qs_fields as $field => $status)
		{
			if($status == 1)
			{
				$dqsf[] = $field;
			}
		}
		//quick search fields selected by default
		$default_qs_fields = $dqsf;
		
		ob_start();
		
		echo "<form action=\"".site_url("{$this->class_name}/search")."\" style=\"display:inline;\" class=\"quicksearch\">";
		
		//Module name removed from the title because for long module names the title crosses the page width.
		$title = translate('Search'); 
		
		echo "
		<div style=\"position:relative;\">
			<input type=\"text\" name=\"term\" id=\"term\" value=\"{$this->quick_search_term}\" placeholder=\"$title\" autocomplete=\"off\"/>
			<input type=\"submit\" name=\"submit\" value=\"$title\" class=\"quick_search_submit\"/>
		</div>";
		
		//$v = $this->get_all_view_fields();
		//$v = $this->get_search_fields();
		//asort($v);
		
		//The FIELDS to search on : SEARCH FIELDS
		$search_fields = $this->get_search_fields();
		
		//make a map of field => label
		foreach($search_fields as $field => $prop)
		{
			$search_fields[$field] = $prop['label'];
		}
		
		asort($search_fields);
		
		
		//Generate the quick search form
		
		if(get_option('enable_search_all') == 1)
		{
			$all_html = "
			<a onclick=\"$('#qs_fields').find('input[type=checkbox]').removeAttr('checked'); \">None</a>
			<a onclick=\"$('#qs_fields').find('input[type=checkbox]').attr('checked' , 'checked'); \">All</a>
			
			";
		}
		
		echo "<div id=\"quick_search_field\">";
		
		echo "<div class=\"allfields\"><b>".translate('Select the field to search')."</b> <span class=\"cross\">X</span> $all_html </div>";
		
		echo "<div id=\"qs_fields\" style=\"height:200px; overflow:auto;\">";
		
		//If params has fields then those would be checked , if not , then default would be checked :D , what a zoke
		$check_fields = count( $params['fields'] ) > 0 ? $params['fields'] : $default_qs_fields;
		
		//print_r($v);
		
		foreach($search_fields as $f => $label)
		{
			if(is_array( $check_fields))
			{
				$s = ( in_array( $f , $check_fields ) ) ? 'checked="checked"' : '';
			}
			
			echo "<div class=\"box\"><input type=\"checkbox\" name=\"fields[]\" id=\"quick_search_$f\" value=\"$f\" $s class=\"selectterm\" onchange=\"$(this).parent().toggleClass('selected');\" /><label for=\"quick_search_$f\">".translate($label)."</label></div>";
		}
		
		echo "</div>";
		
		$default_qs_type = $this->get_option('default_qs_type' , 'broad');
		
		$qs_type = non_empty($params['quick_search_type'] , $default_qs_type);
		
		//Check the exact checkbox
		$exact_checked = ($qs_type == 'exact') ? 'checked="checked"' : '';
		$broad_checked = ($qs_type == 'broad') ? 'checked="checked"' : '';
		
		echo "<div id=\"qs_options\"><input type=\"radio\" name=\"quick_search_type\" value=\"exact\" $exact_checked /> Exact Match <input type=\"radio\" name=\"quick_search_type\" value=\"broad\" $broad_checked /> Broad Match</div>";
		
		echo "</div>";
		
		//Now preserve the fields of GET one by one
		foreach($params as $k => $v)
		{
			/*
				Dont preserve term - since 2 of them will get submitted else
				Dont preserve start - since every search is supposed to land on first page
				Dont preserve fields - They get submitted again
			*/
			if(!in_array($k , array( 'term' , 'start' , 'fields' , 'quick_search_type' , 'submit' )))
			{
				if(is_array($v))
				{
					foreach($v as $a => $b)
					{
						echo "<input type='hidden' name='{$k}[]' value='$b' />";
					}
				}
				else
				{
					echo "<input type=\"hidden\" name=\"$k\" value=\"$v\" />";
				}
			}
		}
		
		/*
		//Preserve cmode - Controller mode
		if(strlen(G('cmode')))
		{
			$cmode = G('cmode');
			echo "<div><input type=\"hidden\" value=\"$cmode\" name=\"cmode\" /></div>";
		}
		*/
		echo "<input type=\"hidden\" name=\"_search_type\" value=\"quick\" />";
		echo "</form>";
		
		$o = ob_get_contents();
		ob_end_clean();
		
		//file_put_contents($cache_path , $o);
		
		return $o;
	}
	
	/**
		@brief
		Function to print the list of views for a particular class
	*/
	function print_list_views()
	{
		$class_name = $this->class_name;
		$query = $this->db->query("SELECT * FROM vt_views WHERE class = '$class_name'");
		if(mysqli_num_rows($query) > 0)
		{
			echo "<select class='change_view'>";
			$called_method = $called_method ? $called_method : "search";
			echo "<option value='0' data-url='$class_name/$called_method'>".translate('Default')."</option>";
			while($r = mysqli_fetch_assoc($query))
			{
				if($r['id'] == $_GET['view_id']) $selected = "selected='selected'";
				echo "<option value='{$r['id']}' data-url='$class_name/$called_method?view_id={$r['id']}&{$r['params']}' $selected>{$r['name']}</option>";
				$selected = "";
			}
			echo "</select>";
		}
	}
	
	/**
		@brief
		Send emails
		
		@details
		Needs recipient email address , subject , message and email profile id
	*/
	function send_email($params)
	{
		
		$recipients = array_keys($params['recipients']); //explode(',' , $email_to);
		
		$email_profile_id = $params['email_profile_id'];
		$subject = $params['subject'];
		$message = $params['message'];
		
		//send emails and get list of successful recipients (no attachments)
		$success_recipients = $this->_send_email($email_profile_id , $subject , $message , $recipients , array());
		
		$t = count( $success_recipients );
		
		
		flash_message('success' ,"Email sent to $t recipients.");
		
		/*
		if( $send['fail'] ) 
		{
			flash_message("error", "Email to {$send['success']} recipients failed.");
		}
		*/
		
		$data_set = array();
		foreach($success_recipients as $email)
		{
			$log_data = array(
				'recipient_code' => $this->class_name ,
				//table id of the recipient
				'recipient_id' => $params['recipients'][$email] ,
				'recipient_email' => $email ,
				
				'purpose_code' => 'MANUAL' ,
				'subject' => $subject , 
				'message' => $message ,
			);
			
			$data_set[] = $log_data;
		}
		
		if(count($data_set))
		{
			if($this->db->insert_multiple('vt_email_log' , $data_set))
			{
				//fine
			}
			else
			{
				flash_message('error' , 'Could not log emails. ' . $this->db->error_message());
			}
		}
		
		goback();
	}
	
	
	/**
		@brief
		Method to send email - Worker function
		
		@details
		Needs recipient email address , subject , message and email profile id
		and attachments if any
	*/
	function _send_email( $email_profile_id , $subject , $message , $recipient ,  $attachments = array() )
	{
		//fetch the profile details
		$result = $this->db->query("SELECT ep.* , ss.host , ss.port , ss.encryption , ss.require_auth , ss.name as smtp_name FROM vt_email_profiles ep LEFT JOIN vt_smtp_servers ss ON ep.smtp_server_id = ss.id WHERE ep.id = '$email_profile_id'");
		
		if( !$result )
		{
			flash_message('error' , 'Database query error: ' . $this->db->error_message());
			flash_message('info' , 'Query was: ' . $this->db->error_query());
			
			$this->log_db_error();
		}
		
		$r = mysqli_fetch_assoc($result);
		
		$this->load->helper('email');
		
		$options = array(
			'subject' => $subject ,
			'message' => $message ,
			
			'recipient' => $recipient ,
			
			'smtp_name' => $r['smtp_name'] , 
			
			'replyto_name' => $r['replyto_name'] , 
			'replyto_address' => $r['replyto_address'] ,
			
			'smtp_details' => array(
				'require_auth' => $r['require_auth'] , 
				'encryption' => $r['encryption'] ,
				'host' => $r['host'] ,
				'port' => $r['port'] ,
				'username' => $r['username'] ,
				'password' => $r['password'] ,
			) ,
			
			'attachments' => $attachments
		);
		
		//This calls the email helper, returns the success emails
		return Email::send($options);
	}
	
	/**
		@brief
		Mass Mail - works only if your controller has 'email' field in input_fields
	*/
	function mass_mail()
	{
		//the ids, to whom to send email
		$ids = P('ids');
		
		//get the view field which is type email :D
		$email_fields = $this->get_view_field_by_type('email');
		$first_field = $email_fields[0];
		
		$emails = $this->get_column_by_id($first_field , $ids);
		
		foreach($emails as $id => $email)
		{
			if(strlen($email)) 
			{
				$email_to[$email] = $id;
			}
			else 
			{
				$empty_emails++;
			}
		}
		
		
		if($empty_emails > 0) 
		{
			flash_message('info' , "$empty_emails entries you selected dont have email ids.");
		}
		
		
		$p = array();
		
		$p['recipients'] = $email_to;
		$p['email_profile_id'] = P('email_profile_id');
		$p['subject'] = P('email_subject');
		$p['message'] = P('email_message');
		
		$this->send_email($p);
	}
}

//End of printer.php
