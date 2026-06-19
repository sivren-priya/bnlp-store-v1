<?php
/**
	@class viewer
	
	@brief
	Mixin class viewer for Form Class
	
	@details
	
	@author Prasshhant Pugalia
*/

require_once('DML.php');	//DML Library

class viewer
{
	/**
		@brief
		get the sql criteria for pull view
	*/
	function get_pull_view_criteria()
	{
		$field = G('pull_field');
		$value = G('pull_value');
		
		$f = $this->get_field_from_alias($field);
		
		$a = "$f=$value";
		
		return $a;
	}
	
	/**
		@details
		This function basically does 2 things.
		1. prepary a query
		2. fetch its result set
		
		This function is called by view , search , and quick_search
		Do not call this method from EXPORT since it will not allow a limit of -1
		
		1. print_data_table
		
		@author Prasshhant Pugalia
		@param[in] string $type The function mode - view , search , quick_search or anything else
		@param[in] array $params The parameters passed on which contain things like sort field , order , search fields , its basically the $_POST thing
				
		@return Returns true/false based on work
	*/
	function get_value_set($type = 'view' , $params = array())
	{
		$query = $this->prepare_query($type , $params);
		
		//echo $query."<br /><br />";
		if(! $this->fetch_result_set($query) )
		{
			$this->log_db_error();
			
			/*
				When this is called from the api , flashing message is disabled
			*/
			if($this->get_config('enable_flash') !== false)
			{
				flash_message('error' , 'Error fetching data');
				
				flash_message('error' , "Database query error - ".$this->db->error_message());
				flash_message('error' , "Query was - $query");
			}
			
			//indicate that not ok
			return false;
		}
		
		//OK
		return true;
	}
	
	/**
		@brief
		Process the query generation parameters like limit etc.
		
	*/
	function process_params($params)
	{
		$class = $this->class_name;
		
		//first initialise the valid paging limits
		$paging_limits = $this->get_config('paging_limits');
		
		//Default values :) , just keep working !!
		if(!is_array($paging_limits))
		{
			$paging_limits = array(20 , 50 , 100);
		}
		
		//now check the given limit
		$limit = $params['limit'];
		
		//if a not allowed limit
		if(!in_array($limit , $paging_limits))
		{
			if($this->get_config('no_row_limit') === true)
			{
				//take whatever limit was provided
			}
			
			//limit it to a proper limit
			else
			{	
				$params['limit'] = $this->get_option("display_rows" ,  $paging_limits[0] );
			}
		}
		
		$params['start'] = intval($params['start']) > 0 ? $params['start'] : 0;
		
		return $params;
	}
	
	/**
		@details
		Prepare a query using the DML object and return it
		
		This function is called by 
		
		1. get_value_set
		
		You may want to override this function in your class if you want to generate a custom query in a different manner from what this does.
		
		@author Prasshhant Pugalia
		@param[in] string $type The function mode - view , search , quick_search or anything else
		@param[in] array $params The parameters passed on which contain things like sort field , order , search fields , its basically the $_POST thing
		@param[in] integer $count
		
		@return Returns true/false based on work
	*/
	function prepare_query($type , $params = array(), $count = 0)
	{
		if(!is_array($params))
		{
			$params = array();
		}
		
		//Do some default processing over the parameters
		$params = $this->process_params($params);
		//print_r($params);
		$this->prepare_dml($params);
		
		//Type of view action
		if( in_array($type , array('search' , 'quick_search' ,'view_by_id' , 'pull_view' , 'smart_search')) )
		{
			//get_search_criteria or get_quick_search_criteria or view_by_id criteria
			$function = 'get_'.$type.'_criteria';
			$where = $this->$function($params);
			
			//Pass the array of where clauses to the DML Engine
			$this->dml->where($where);
		}
		
		//Apply pulley filters
		if(strlen(G('pull_field')) and strlen(G('pull_value')))
		{
			$this->dml->where( $this->get_pull_view_criteria());
		}
		
		//$this->dml->set_sql_calc(true);
		
		//Prepare final query
		$query =  $this->dml->generate_query($count);
		
		//echo $query;
		return $query;
	}
	/**
		Method to prepare a basic dml object
		order_by in view_code will override the configuration settings
	*/
	function prepare_dml($params)
	{
		$class = $this->class_name;
		
		//first process the sortby field
		if(!is_array($params))
		{
			$params = array();
		}
		
		if(strlen($params['sortby']) or count($params['sortby']))
		{
			$sortby = $params['sortby'];
			$sort_order = $params['sort_order'];


		}
		else if(strlen($this->view_code['order_by']))
		{
			$sortby = $this->view_code['order_by'];
			$sort_order = non_empty($this->view_code['sort_order'] , 'ASC');
		}
		else if( strlen( $this->get_option("default_sort_field") ) )
		{
			$sortby = $this->get_option("default_sort_field");
			$sort_order = $this->get_option("default_sort_order" , 'ASC');
		}
		else
		{
			//Primary key
			$sort_order = 'ASC';
		}
		
		//$sortby = non_empty( $params['sortby'] , get_option("{$class}_default_sort_field") );
		
		//$sortby = $this->get_field_from_alias($sortby);
		
		//First create the DML Object
		$this->dml = $dml = new DML($this->table);
		


		
		//If there is view code available the use it
		if(is_array($this->view_code))
		{
			$dml->init_view_code($this->view_code);
		}
		

		
		$dml->set_order_by($sortby , $sort_order);
		
		//Merge any extra select fields with this dml object
		$dml->select($this->dmlobject['select_fields']);
		
		//Extra Where fields - This can be used to implement filtered view of tables
		$dml->where($this->dmlobject['where']);
		
		
		//Limits
		//$start = intval($params['start']) > 0 ? $params['start'] : 0;
		$start = $params['start'];
		
		//limits are pre processed :)
		//$limit = intval($params['limit']) > 0 ? intval($params['limit']) : get_option("{$class}_display_rows" , 20);
		$limit = $params['limit'];
		
		$dml->set_limit( $start , $limit );
		
		/**
			Apply row ownership filters
			This has to be in dml rightaway since other report kinds like cumulation etc use prepare_dml.
			So it will effect throughout
			
			Do not apply RO filter for ADMIN and ROOT
		*/
		if( $this->get_config('enable_ro') == 1 and !is_admin() and !is_root() )
		{
			$ro_field = $this->_ro_field;
			$ro_field = $this->get_field_from_alias($this->_ro_field);
			
			//Get the allower user ids which this user can see :) the power of RBAC :)
			$allowed_ids = $this->get_allowed_ids();
			
			//Prepare where clause :)
			$allowed_ids = implode("," , $allowed_ids);
			$w = "$ro_field IN ($allowed_ids)";
			$dml->where( $w );
		}
		
		return true;
	}
	
	/**
		Generate the result set as an array from a given SQL query
		* Called by fetch_result_set
	*/
	function fetch_result_set($query)
	{
		$this->bm->start('fetch_result_set');
		
		//Fetch resultset from database
		$result = $this->db->query($query);
		
		if(!$result)
		{
			return false;
		}
		else
		{
			//Get the row count of the result
			//$this->result_count = $this->db->get_first("SELECT FOUND_ROWS()");
			
			// :( cant use sql calc since it is making master table forget its key
			$q = $this->dml->generate_query(true);
			//echo $q;
			
			if($this->get_config('enable_count') !== false)
			{
				$this->result_count = $this->db->get_first($q);
			}
			
			
			//Prepare the resultset with the data fetched
			$rset = array();	
			//if( $this->result_count > 0 ) 
			if(mysqli_num_rows($result))
			{
				while ($r = mysqli_fetch_assoc($result)) 
				{
					#Add the row to the row-set
					$rset[] = $r;
				}
			}
			
			//save a copy as original resultset
			$this->orig_rset = $rset;
			$this->rset = $rset;
			
			$this->bm->stop('fetch_result_set');
			
			return true;
		}
		
		return false;
	}
	
	/**
		Process the view data rset before displaying
		By default does processing on date type variables 
		Can be overridden in child classes
		* Called by print_data_table
	*/
	function process_view_data()
	{
		$this->bm->start('process_view_data');
		
		$classname = $this->class_name;
		
		$vf_types = array();
		$vf_links = array();
		$vf_props = array();
		
		$row = $this->rset[0];
		
		//Sum Total of numeric and currency columns
		$this->rset_sums = array();
		//Sum Total over full table
		$this->grand_totals = array();
		
		$keys = array();
		
		//Create a cache of view field types
		foreach($row as $k => $v)
		{
			$vf_types[$k] = $this->get_view_field_property($k , 'type');
			$vf_links[$k] = $this->get_view_field_property($k , 'link');
			$vf_props[$k] = $this->all_view_fields[$k];
			
			if( ( strlen($vf_types[$k]) > 0 and $vf_types[$k] != 'text' ) or strlen($vf_links[$k]) > 0)
			{
				$keys[] = $k;
			}
			
			//Calculate grand total if enabled
			if($this->get_option('display_grand_total') == 1)
			{
				if($vf_types[$k] == 'numeric' or $vf_types[$k] == 'currency')
				{
					//Get the grandtotal of this field ...
					
					//Reuse the dml now
					$this->dml->no_limit();
					$this->dml->clear_select();
					$_f = $this->get_field_from_alias($k);
					
					//If it has any aggregate function in it
					if(stristr($_f , 'SUM'))
					{
						$this->dml->select(array("abc" => "$_f"));
						$query = $this->dml->generate_query();
						
						$query = "SELECT SUM(t2.abc) FROM ($query) as t2";
					}
					
					//Normal non aggregate field
					else
					{
						$this->dml->select(array("total" => "SUM($_f)"));
						$query = $this->dml->generate_query();	
					}
					//echo $query.'<br>';
					if($this->class_name=='repayment' && count($this->rset) > 1){
						$query=str_replace('(r.deleted = 0 OR r.deleted = 1)','r.deleted = 0',$query);
					}
					
					//echo $query.'<br>';
					if(!($grand_total = $this->db->get_first($query) ))
					{
						flash_message('error' , 'Error fetching grand total');
						
						//if(ENVIRONMENT == 'development' or ENVIRONMENT == 'testing')
						//{
						//echo the query its important to know such errors
						flash_message('info' , 'Query was : ' . $query);
						//}
					}
										
					$this->grand_totals[$k] = $grand_total;
				}
			}
		}
		
		#User reference of the elements to reflect real changes &
		foreach($this->rset as $c => &$row) 
		{
			if($this->class_name=='repayment'){
				if($row['deleted']=='1'){
					continue;
				}
			}
			$orig_row = $this->orig_rset[$c];
			
			//PROCESS EACH CELL
			foreach($keys as $k) 
			{
				if($this->called_method == 'quick_search')
				{
					//$row[$k] = preg_replace( "@{$this->quick_search_term}@si" ,"<b>$0</b>" , $row[$k] );
				}
				
				switch($vf_types[$k])
				{
					case 'date' :
						$row[$k] = showdate($row[$k] , get_option('date_display_format' , '%d-%b-%Y') , get_option('smart_date' , 0));
						//Monospace format
						$row[$k] = "<span style=\"float:right; font-family:monospace;\">{$row[$k]}</span>";
						break;
					
					case 'numeric' :
					{
						//Sum up for numeric fields
						$this->rset_sums[$k] += $row[$k];
						
						//Format currency according to viewing format
						$decimal_places = intval($vf_props[$k]['decimal_places']);
						$row[$k] = ltrim(money_format("%!.{$decimal_places}n" , $row[$k]));
						
						//Monospace formatting of numbers
						$row[$k] = "<span style=\"float:right; font-family:monospace;\">{$row[$k]}</span>";
						break;
					}
					
					case 'currency' :
					{
						$locale_data = localeconv();
						$currency_symbol = trim($locale_data['currency_symbol']);
						if ($currency_symbol === '' || $currency_symbol === '?') {
							$currency_symbol = 'S$';
						}
						$this->currency_symbol = $currency_symbol;
						
						$currency_class="";
						
						//Sum up for currency fields
						$this->rset_sums[$k] += $row[$k];
						
						$decimal_places = max( (int)$vf_props[$k]['decimal_places'] , 2);
						
						//Check if the value is negative(to make the value RED)
						if($row[$k] < 0) 
						{
							$currency_class = "negative";
						}
						
						//Format currency according to viewing format (%n avoids %i left-padding)
						$row[$k] = ltrim(money_format("%!.{$decimal_places}n" , $row[$k]));
						
						//Monospace formatting of numbers
						$row[$k] = "<span class=\"currency $currency_class\">$currency_symbol{$row[$k]}</span>";
						break;
					}
					
					case 'time' :
					{
						$row[$k] = date("g:i A", strtotime($row[$k]));
						break;
					}
					
					case 'datetime' :
						if(convert_datetime($row[$k]))
						{
							$row[$k] = show_datetime($row[$k]);
							//Monospace format
							$row[$k] = "<span style=\"float:right; font-family:monospace;\">{$row[$k]}</span>";
						}
						else
						{
							$row[$k] = '';
						}
						break;
					
					case 'boolean' :
						$row[$k] = ($row[$k] == 1) ? '<span class="greentext">Yes</span>' : '<span class="redtext">No</span>';
						break;
					
					/*
						List type
						1 => Happy
						2 => Good
						3 => Very Good and so on
					*/
					case 'list' :
						
						$data  = $this->all_view_fields[$k]['data_set'];
						$v = $row[$k];
						$row[$k] = $data[$v];
						break;
					
					case 'timestamp' :
						if($row[$k])
						{
							/*
							Mysql gives timestamp as a Y m d h i s format string , so first do a strtotime
							*/
							$row[$k] = "<span style=\"float:right; font-family:monospace;\">".date("d-M-Y h:i A", strtotime($row[$k]))."</span>";
						}
						else
						{
							$row[$k] = '';
						}
						break;
						
					case 'file' :
					{
						
						$file_type = $this->get_view_field_property($k , 'file_type');
						$ftypes = explode('|' , $file_type);
						$save_location = $this->get_view_field_property($k , 'save_location');
						$mode = $this->get_view_field_property($k , 'mode');
						
						$v = $row[$k];
						
						//smart mode
						if($mode == 'smart')
						{
							$v = unserialize($v);
							$file_name = $v['file_name'];
							$upload_name = $v['upload_name'];
						}
						
						//default mode
						else
						{
							$upload_name = $file_name = $v;
						}
						
						if(strlen($file_name))
						{
							//Directory path to the file
							$path = $save_location.'/'.$file_name;
							
							//If file exists
							if(file_exists( $path ))
							{
								//Download URL
								$url = site_url("helper/file_download?path=".urlencode($path)."&upload_name=".urlencode($upload_name));
								
								//Download link with thumbnail for images
								if( is_image($path) )
								{
									$row[$k] = "<a href='$url' style=\"font-weight:bold;\"><img src='" . site_url('helper/file_preview?path='.urlencode($path) ) . "' width=\"100\" alt=\"\" /></a>";
								}
								
								//Not image then just give a download link
								else
								{
									$row[$k] = "<a href='$url' style=\"font-weight:bold;\">$upload_name</a>";
								}
									
								/*//Code to refresh the image on every load
								$row[$k] .="<script type=\"text/javascript\">
								
								$(function() { 
									if($('_file_{$name}').src)
									{
										$('_file_{$name}').src = $('_file_{$name}').src + '?unique=' + new Date().valueOf();
									}
								});
								
								</script>";*/
							}
							
							//The file is missing
							else
							{
								$row[$k] = "Missing file : $path";
							}
						}
						break;
					}
					
					//Email type displays
					case 'email' :
					{
						$pk = $this->primary_key;
						
						//link to open email form
						$row[$k] = "<a onclick=\"open_email_form('$row[$k]' , '$row[$pk]');\" class=\"simple\">$row[$k]</a><input type=\"hidden\" name=\"_email_ids[$row[$pk]]\" value=\"$row[$k]\" />";
						
						break;
					}
					
					case 'url' :
						$row[$k] = "<a href=\"".prep_url($row[$k])."\">{$row[$k]}</a>";
						break;
				}
				
				/*
					Links
				*/
				if(strlen($vf_links[$k]) > 0)
				{
					$link = $vf_links[$k];
					$link = preg_replace('@\{([^\{\}]*)\}@sie' , "\$orig_row['\${1}']" , $link);
					$link_class = ($vf_types[$k] == 'currency' || $vf_types[$k] == 'numeric') ? 'simple currency-link' : 'simple';
					$row[$k] = "<a href=\"" . site_url($link) . "\" class=\"$link_class\">{$row[$k]}</a>";
				}
			}
			
			/*
				Processing for the post_head elements
			*/
			foreach($this->post_head as $n => $v)
			{
				if(is_array($v))
				{
					$label = strlen($v['label']) > 0 ? $v['label'] : make_title($n);
					
					$link = $v['link'];
					$link = preg_replace('@\{([^\{\}]*)\}@sie' , "\$orig_row['\${1}']" , $link);
					
					$target = '';
					if($v['new_page'] !== false)
					{
						$target = 'target=\"_blank\"';
					}
					$row[$n] = "<a href=\"" . site_url($link) . "\" class=\"button\" $target >$label</a>";
				}
			}
		}
		
		$this->bm->stop('process_view_data');
	}
	
	/**
		@brief
		Function to develop the search criteria to be used by database - LIKE THIS LIKE THAT
		
		@details
		Actions > Advanced Search
	*/
	function get_search_criteria($params)
	{
		
		//Quick Search search type - expand params for big search format
		if($params['_search_type'] == 'quick')
		{
			/*
			$this->quick_search_term = $term = $params['term'];
			$this->quick_search_fields = $qs_fields = $params['fields'];
			$this->quick_search_type = $qs_type = $params['quick_search_type'];
			
			$operator = ($qs_type == 'exact') ? '=' : 'LIKE';
			
			foreach($qs_fields as $k)
			{
				$params2['fields'][] = $k;
				$params2['operators'][] = $operator;
				$params2['cons'][] = 'OR';
				$params2['terms'][] = $term;
			}
			
			$params = $params2;*/
			return $this->get_quick_search_criteria($params);
		}
		
		//Quick Search search type - expand params for big search format
		else if($params['_search_type'] == 'smart')
		{
			return $this->get_smart_search_criteria($params);
		}
		
		
		$terms = array();
		
		//Fetch the array of fields , operators , connectors and terms
		$s_fields = $params['fields'];	//FIELD
		$s_operators = $params['operators'];	// = != > < 
		$s_grps = $params['grps'];	//GROUPED OR NOT
		$s_cons = $params['cons'];	//AND OR
		$s_terms = $params['terms'];	//VALUE
		
		//Create a cache of view field types
		$vs = $this->get_all_view_fields();
		
		foreach($vs as $k => $v)
		{
			$vf_types[$k] = $this->get_view_field_property($k , 'type');
		}
		
		//Work upon each search filter to develop criteria
		for($i = 0 ; $i < count($s_fields) ; $i++)
		{
			$w = $s_fields[$i];
			
			$v = $this->get_field_from_alias( $w );
			
			$operator = $s_operators[$i];
			$value = $s_terms[$i];
			
			if($w == '*')
			{
				$params2 = array();
				
				//The FIELDS to search on : SEARCH FIELDS
				$sfs = $this->get_search_fields();
				
				foreach($sfs as $k => $v)
				{
					$params2['fields'][] = $k;
					$params2['operators'][] = $operator;
					//$params['grps'];
					$params2['cons'][] = 'OR';
					$params2['terms'][] = $value;
				}
				
				//print_r($params2);
				
				$terms[] = $this->get_search_criteria($params2);
				
				//next please
				continue;
			}
			
			//Remove first connector if no terms yet
			$con = (count($terms) > 0) ? $con : '';
			
			/*
				IF EMPTY AND NOT AN "EXACTLY EQUAL TO" MATCH THEN SKIP - IF EQUAL TO MATCH THEN DONT SKIP
				
				- If empty string provided and Exactly equality not required then do a free wildcard (which matches anything)
				otherwise do an exact match of '' or empty
			*/
			if( $value == '' )
			{
				if( $operator == '=' or $operator == '!=')
				{
					$not = ($operator == '!=') ? 'not' : '';
					$joiner = ($operator == '!=') ? 'and' : 'or';
					
					$t = "$v $operator '$value' $joiner $v is $not null";
					
					//Dates match with 0 for values like 0000-00-00
					if($vf_types[$w] == 'date')
					{
						$t .= " $joiner $v $operator 0";
					}
					
					$terms[] = $t;
				}
				else
				{	
					//For all other operators with blank term , please omit from search clause :)
					continue;
				}
			}
			else 
			{
				//CHECK FOR OPERATOR BETWEEN - RANGE CHECKING
				if($operator == 'BETWEEN' or $operator == 'NOT BETWEEN')
				{
					list($value1 , $value2) = explode(',' , $value);
						
					$value1 = $this->reverse_view_field( $w , $value1 );
					$value2 = $this->reverse_view_field( $w , $value2 );
					
					$terms[] = "$v $operator '$value1' AND '$value2'";
				}
				//Operators IN and NOT IN
				else if($operator == 'IN' or $operator == 'NOT IN')
				{
					$values = explode(',' , $value);
					
					$n = array();
					foreach($values as $d) 
					{
						$n[] = $this->reverse_view_field( $w , $d );
					}
					$values = $n;
					
					$value = "'" . implode("','" , $values) . "'";
					
					$terms[] = "$v $operator ($value)";
				}
				
				//Other operators
				else
				{
					//Get reversed form first
					$value = $this->reverse_view_field($w , $value);
					
					/*
					................................
					Important concept over here :
					If the value is some string that is not suitable for a boolean field , then reverse_view_field shall return false
					Hence we do not put it in the criteria	
					*/
					
					$value = ( stristr($operator ,'LIKE') ) ? "%$value%" : $value;
					$terms[] = "$v $operator '$value'";
				}
			}
		}
		
		/*
			terms array has the criterias.
			Now we should group them accordingly
		*/
		if(count($terms))
		{
			$criteria = " ( $terms[0]";
			for($i = 1 ; $i < count($terms) ; $i++)
			{
				$grp = $s_grps[$i];
				$con = $s_cons[$i];
				$t = $terms[$i];
				
				if($grp == '1')
				{
					$criteria .= " $con $t ";
				}
				else
				{
					$criteria .= " ) $con ( $t ";
				}
			}
			$criteria .= " ) ";
		}
		
		//echo $criteria;
		
		return $criteria;
	}
	
	/**
		@brief
		Get the atomic value representation of display values. Like convert "yes" to 1 for boolean
		
		@details
		for boolean make yes to 1
		for date make 01-01-2010 to 2010-01-01
		for list get the index
	*/
	function reverse_view_field($field , $value)
	{
		$type = $this->all_view_fields[$field]['type'];
		
		switch($type)
		{
			case 'date' :
				$value = iso_date( $value , get_option('date_input_format' , '%d-%m-%Y') );
				break;
			
			case 'boolean' :
				
				//Test conditions for a boolean Yes
				if( strcasecmp($value , 'yes') == 0 or strcasecmp($value , 'y') == 0 or $value == 1 )
				{
					$value = 1;
				}
				
				//Test conditions for a boolean no
				else if( strcasecmp($value , 'no') == 0 or strcasecmp($value , 'n') == 0 or $value == 0 )
				{
					$value = 0;
				}
				else
				{
					$value = false;
				}
				break;
			
			/*
				List type
				1 => Happy
				2 => Good
				3 => Very Good and so on
			*/
			case 'list' :
				$data_set  = $this->all_view_fields[$field]['data_set'];
				foreach($data_set as $i => $label)
				{
					if( stristr(strtolower($label) , strtolower($value)) )
					{
						$value = $i;
					}
				}
				//$value = array_search( strtolower($value) , array_map('strtolower' , $data) ); 
				break;
		}
		
		return $value;
	}
	
	/**
		@brief
		Generic version of above function
	*/
	function reverse_value($value , $prop)
	{
		$type = $prop['type'];
		
		switch($type)
		{
			case 'date' :
				$value = iso_date( $value , get_option('date_input_format' , '%d-%m-%Y') );
				break;
			
			case 'boolean' :
				
				//Test conditions for a boolean Yes
				if( strcasecmp($value , 'yes') == 0 or strcasecmp($value , 'y') == 0 or $value == 1 )
				{
					$value = 1;
				}
				
				//Test conditions for a boolean no
				else if( strcasecmp($value , 'no') == 0 or strcasecmp($value , 'n') == 0 or $value == 0 )
				{
					$value = 0;
				}
				else
				{
					$value = false;
				}
				break;
			
			/*
				List type
				1 => Happy
				2 => Good
				3 => Very Good and so on
			*/
			case 'list' :
				$data_set  = $prop['data_set'];
				
				foreach($data_set as $i => $label)
				{
					if( stristr(strtolower($label) , strtolower($value)) )
					{
						$value = $i;
					}
				}
				
				//$value = array_search( strtolower($value) , array_map('strtolower' , $data) ); 
				break;
		}
		
		return $value;
	}
	
	/**
		@brief
		Criteria uses OR so negation over some fields is easy by simply not putting them in query
		Quick search is exclusive while search is inclusive
		
		IMportant!
		for a certain field type if the provided term is not valid then do not put the field in the criteria
		otherwise due to OR it might cause selection of all terms, like BOOLEAN = 0
	*/
	
	function get_quick_search_criteria($params)
	{
		$this->quick_search_term = $term = $params['term'];
		$this->quick_search_fields = $qs_fields = $params['fields'];
		$this->quick_search_type = $qs_type = $params['quick_search_type'];
		
		//$operator = ($qs_type == 'exact') ? '=' : 'LIKE';
		$p = ($qs_type == 'exact') ? '' : '%';
		/*
		foreach($qs_fields as $k)
		{
			$params2['fields'][] = $k;
			$params2['operators'][] = $operator;
			$params2['cons'][] = 'OR';
			$params2['terms'][] = $term;
		}
		*/
		//$criteria = $this->get_search_criteria($params2);
		
		//print_r($criteria);
		//return $criteria;
		
		
		
		//Make sure a term was entered for search
		if(!strlen($term))
		{
			flash_message('error' , 'Please enter a term to search.' . print_r($term, true));
			goback();
		}
		
		//Make sure some fields are selected to search upon
		if(!count($qs_fields))
		{
			flash_message('error' , 'No fields selected for search.');
			goback();
		}
		
		//get all the searchable fields :D
		$vs = $this->get_search_fields();
		$criteria = array();
		
		//Escape the term
		$term = $this->db->mres($term);
		
		foreach($vs as $field => $prop)
		{
			//If field not in search then dont filter over it
			if($prop['insearch'] == 'no')
			{
				continue;
			}
			
			if(in_array($field , $qs_fields) or $qs_fields[0] == '*')
			{
				$v = $this->get_field_from_alias($field);
				
				/*
					................................
					Important concept over here :
					If the value is some string that is not suitable for a boolean field , then reverse_view_field shall return false
					Hence we do not put it in the criteria	
				*/
				
				if($term_ = $this->reverse_view_field( $field , $term ))
				{
					$criteria[] = " $v LIKE '{$p}$term_{$p}' \n";
				}
			}
		}
		
		//If 1 or more filter terms are there then form a criteria
		if(count($criteria))
		{
			$criteria = '('.implode(' OR ' , $criteria).')';
		}
		
		return $criteria;
	}
	
	/**
		@brief
		Get criteria for smart searching
	*/
	function get_smart_search_criteria($params)
	{
		$fields = $this->_smart_search_fields;
		$criteria = array();
		
		foreach($fields as $field => $prop)
		{
			$f = $this->get_field_from_alias($field);
			$t = $params[$field];
			
			//Ranged fields , date , numeric
			if(in_array($prop['type'] , array('date' , 'numeric')))
			{
				$t2 = $this->reverse_value( $t['from'] , $prop );
				$t3 = $this->reverse_value( $t['to'] , $prop );
				
				if(strlen($t2) and strlen($t3))
				{
					//we need single quotes around dates where date between '....' and '....' , otherwise it will not work
					$criteria[ $field ] = "$f BETWEEN '{$t2}' AND '{$t3}'";
				}
			}
			
			//Date range , morphed over a text field
			else if($prop['sub_type'] == 'date_range')
			{
				//its important to check length of $t , since the explode on blank string will create an array
				if(strlen($t))
				{
					$dates = array_map( 'trim' , explode(',' , trim($t)) );
					
					//2 values
					if(count($dates) == 2)
					{
						if(is_numeric($dates[0]))
						{
							$t_from = Date::word_to_date($dates[0]);
						}
						else
						{
							$t_from = $this->reverse_value( $dates[0] , array('type' => 'date') );
						}
						
						if(is_numeric($dates[0]))
						{
							$t_to = Date::word_to_date($dates[1]);
						}
						else
						{
							$t_to = $this->reverse_value( $dates[1] , array('type' => 'date') );
						}
						
						//cast using mysql date functions, so that datetimes can also work
						$criteria[ $field ] = "DATE($f) BETWEEN '{$t_from}' AND '{$t_to}'";
					}
					
					//single value
					else if(count($dates) == 1)
					{
						//range words like last_month , current_month
						if(Date::is_range_word($dates[0]))
						{
							list($t_from , $t_to) = Date::range_to_date($dates[0]);
						}
						
						//specific single date
						else
						{
							//reverse the values
							$t_from = $this->reverse_value( $dates[0] , array('type' => 'date') );
							$t_to = $this->reverse_value( $dates[0] , array('type' => 'date') );
						}
						
						//prepare the final criteria
						//cast using mysql date functions, so that datetimes can also work
						$criteria[ $field ] = "DATE($f) BETWEEN '{$t_from}' AND '{$t_to}'";
					}
				}
			}
			
			else if($prop['sub_type'] == 'custom_criteria')
			{
				$f = $this->get_field_from_alias($field);
				$t = $params[$field];
				
				$criteria_set = $prop['criteria_set'];
				$c = $criteria_set[$t];
				
				if(strlen($c))
				{
					$c = preg_replace('@\{([^\{\}]*)\}@sie' , "\$this->get_field_from_alias('\${1}')" , $c);
					$criteria[ $field ] = $c;
				}
			}
			
			else if($prop['type'] == 'list' or $prop['type'] == 'dropdown')
			{
				/*
					List match must be exact
				*/
				if(strlen($t))
				{
					$t2 = $this->reverse_value( $t , $prop );
					$criteria[ $field ] = "$f = '$t2'";
				}
				else
				{
					$criteria[ $field ] = "$f LIKE '%%'";
				}
			}
			
			//Non ranged fields - PLAIN text match fields :D
			else
			{
				$t2 = $this->reverse_value( $t , $prop );
				
				if($prop['exact_match'] === true)
				{
					//add NULL too for empty matching
					if(strlen($t2) == 0)
					{
						$cc = "($f = '$t2' OR $f IS NULL)";
					}
					else
					{
						$cc = "$f = '$t2'";
					}
				}
				else
				{
					//add NULL too for empty matching
					if(strlen($t2) == 0)
					{
						$cc = "($f LIKE '%$t2%' OR $f IS NULL)";
					}
					else
					{
						$cc = "$f LIKE '%$t2%'";
					}
				}
				
				$criteria[ $field ] = $cc;
			}
		}
		
		/*
			record the active criterias
			maintain a record of field => criteria
		*/
		foreach($criteria as $f => $sql)
		{
			//if some value provided by user, then add to list
			if(strlen($params[$f]))
			{
				$this->ss_record[$f] = $params[$f];
			}
		}
		
		$this->criteria_record = $criteria;
		
		//If 1 or more filter terms are there then form a criteria
		if(count($criteria))
		{
			$criteria = '('.implode(' AND ' , $criteria).')';
		}

		return $criteria;
	}
	
	/**
		Get the search criteria over a certain field
	*/
	function get_field_criteria($field)
	{
		$record = $this->criteria_record;
		
		foreach($record as $f => $sql)
		{
			if($field == $f)
			{
				return $sql;
			}
		}
	}
	
	/**
		@brief
		Given the alias , find the exact field form
		
		@details
		given revenue , find s.revenue
	*/
	function get_field_from_alias($alias)
	{
		if(empty($alias))
		{
			return;
		}
		
		$f = $alias;
		
		//If has a dot
		if(stristr($alias , '.'))
		{
			return $alias;
		}
		
		//See if the direct alias exists or not
		if( isset($this->view_code['select'][$alias]) )
		{
			return $this->view_code['select'][$alias];
		}
		
		//See if attached to some table or not
		foreach($this->view_code['select'] as $a => $field)
		{
			if(preg_match("@\.$alias\b@" , $field , $match) and is_int($a))
			{
				return $field;
			}
		}
		
		//so attach the master
		if( isset($this->view_code['master']) )
		{
			$f = $this->view_code['master'].'.'.$alias;
		}
		
		return $f;
	}
	
	/*
		Get filter criteria for view by id
	*/
	/*
	function get_view_by_id_criteria($params)
	{
		$this->view_id = $id = $params['id'];
		$criteria = "{$this->primary_key} = $id";
		return $criteria;
	}
	*/
}
