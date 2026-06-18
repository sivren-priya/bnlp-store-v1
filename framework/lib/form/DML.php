<?php
/**	
	@class DML
	Viraat Form Framework
	Author : Prasshhant Pugalia
	Url : http://www.omikron.in/
	
	The following code is copyright of the Author
	
	DML Class , to generate SELECT queries :)
	$query = "SELECT $select_str FROM $from_str $join_str $where_str $group_str $having_str ORDER BY $order_str LIMIT $limit_str";
	
	8 Parts of a Generic Select Query - are used to generate the DML Object
	
	1. $select_str
	2. $from_str
	3. $join_str
	4. $where_str
	5. $group_str
	6. $having_str
	7. $order_str
	8. $limit_str
	
	The constructor calls generate_dml_object which generates all 8 components as shown above.
	The application can modify field lists e.g. select list by calling ->select() function
	
	This library will ALSO integrate VPD and DRQ Engines

*/	
class DML
{
	function DML($table)
	{
		//The main table in the view
		$this->table = $table;
		
		//Select Elements
		$this->select = array();
		
		//From Table_name
		$this->from = $table;
		
		$this->tables = array();
		
		//List of Joins to be concatenated
		$this->joins = array();
		
		//List of Where conditions to be concatenated
		$this->where = array();
		
		//The Sort by and Sort Order field
		$this->order_by = '';
		$this->sort_order = '';
		$this->limit = '';
		
		
		//$sys =& get_instance();
		
		//$this->db = $sys->db;
	}
	
	function set_limit($start , $limit)
	{
		$this->start = $start;
		$this->limit = $limit;
	}
	
	function get_limit()
	{
		return array($this->start , $this->limit);
	}
	
	function no_limit()
	{
		$this->set_limit(0 , -1);
	}
	
	/**
		@brief
		Set the order by fields for the dml
		
		@details
		order by is set in a one time mode , calling again will clear previous order by fields
	*/
	function set_order_by($field , $direc = 'ASC')
	{
		/*
			Sorting by multiple fields
		*/
		if(is_array($field))
		{
			$o = array();
			
			foreach($field as $f => $d)
			{
				$_f = $this->get_db_field($f);
				$o[] = ' ' . $_f . ' ' . $d;
			}
			
			$this->order_by = implode(' , ' , $o);
			
			return true;
		}
		
		/*
			Sort over single field
		*/
		if(strlen($field) > 0)
		{
			$field = $this->get_db_field($field);
			$this->order_by = $field . ' ' . $direc;
			//$this->sort_order = $direc;
			
			
			//Any specific keys available ?
			if(isset($this->order_by_keys[$field]))
			{
				$key = $this->order_by_keys[$field];
				$this->from_key = " force key($key) ";
			}
			else
			{
				$this->from_key = " force key(primary) ";
			}
			
			//$this->where['key_trick'] = "$field LIKE '%%'";
			
			return true;
		}
		
		return false;
	}
	
	function get_db_field($a)
	{
		/*
			Field can be some function like rand()
		*/
		if(substr($a , -2) == '()')
		{
			$d = $a;
		}
		else
		{
			$d = $this->is_alias($a) ? $this->get_field_from_alias($a) : $a;
		}
		return $d;
	}
	
	function is_alias($field)
	{
		/*
			If the field has a dot , say s.name
			or it is in the values of select array , say 'full_name' => 'concat(first_name , '' , last_name)'
			then it is not an alias , it is a mysql field directly
		*/
		if(stristr($field , '.') or in_array($field , array_values($this->select)))
		{
			//Not an alias
			return false;
		}
		return true;
	}
	
	function set_from($from)
	{
		$this->from = $from;
	}
	
	/**
		@brief
		Set the group by parameters
		
		@details
		Group by should be set at once , calling again will replace previous fields
	*/
	function set_group_by($group_by)
	{
		//print_r($group_by);
		if(is_array($group_by))
		{
			$this->group_by = implode(' , ' , $group_by);
		}
		
		if(strlen($group_by) > 0)
		{
			$this->group_by = $group_by;
			
			//Remove any key trick as it interferes with cumulations  :)
			unset($this->where['key_trick']);
		}
	}
	
	/**
		@brief
		Remove group by fields
	*/
	function clear_group_by()
	{
		$this->group_by = '';
	}
	
	function where($where)
	{
		//If array them merge
		if(is_array($where))
		{
			$this->where = array_merge($this->where , $where);
		}
		
		//Else add this string to the existing array
		else if(strlen(trim($where)) > 0)
		{
			$this->where[] = $where;
		}
	}
	
	function having($having)
	{
		//If array them merge
		if(is_array($having))
		{
			$this->having = array_merge($this->having , $having);
		}
		
		//Else add this string to the existing array
		else if(strlen(trim($having)) > 0)
		{
			$this->having[] = $having;
		}
	}
	
	function get_where_count()
	{
		return count($this->where);
	}
	
	function join($joins)
	{
		//single join
		if(!is_array($joins) and strlen(trim($joins)))
		{
			$this->joins['left'][] = $joins;
		}
		
		//Array of joins
		else
		{
			foreach($joins as $c => $join)
			{
				//default left join
				if( is_string($join) )
				{
					$this->joins['left'][] = $join;
				}
				
				//subarray of other types of joins
				else if(is_array($join))
				{
					//if($c == 'outer')
					//{
					foreach($join as $j)
					{
						$this->joins[$c][] = $j;
					}
					//}
				}
				
			}
		}
	}
	
	/**
		@brief
		Add fields to select list
	*/
	function select($alias , $field = false)
	{
		if(!is_array($alias))
		{
			$this->select[$alias] = $field;
		}
		else
		{
			foreach($alias as $a => $field)
			{
				if(is_int($a))
				{
					$this->select[] = $field;
				}
				else
				{
					$this->select[$a] = $field;
				}
			}
		}
	}
	
	function clear_select()
	{
		$this->select = array();
	}
	
	function in_select_alias($a)
	{
		if( isset($this->select[$a]) )
		{
			return true;
		}
			
		return false;
	}
	
	function get_field_by_alias($a)
	{
		if( isset($this->select[$a]) )
		{
			return $this->select[$a];
		}
				
		return false;
	}
	
	/**
		Recursive function to generate joins as per heirarchy of table relations
	*/
	/*
	function generate_joins($parent , $parent_alias , $tablefdpr = '')
	{
		//Get Database schema file to get relations to generate table
		require(APPPATH."/config/schema.php");
		
		if(isset($relations[$parent]))
		{
			$rel = $relations[$parent];
			foreach($rel as $field => $map)
			{
				$tmp = explode("|" , $map);
				
				list($child , $c_field) = explode(":" , $tmp[0]);
				
				//Table Alias are Unique!!
				$alias = chr($this->alias);
				$this->alias = $this->alias + 1;
				
				$this->tables[$alias] = $child;
				$this->joins[$alias] = "JOIN $child as $alias ON $parent_alias.$field = $alias.$c_field";
				
				$_tablefdpr = strlen($tablefdpr) > 0 ? $tablefdpr : $tmp[1];
				$this->tablefdpr[$alias] = $_tablefdpr;
				
				$this->generate_joins($child , $alias , $_tablefdpr);

			}
		}
	}
	*/
	
	/**
		No more views :)
		The power of autogeneration from configuration
		Afterall its all about Information Driven Application Architechture !!!
		
		This function generates the dml object , i.e. the structure which holds elements for the final sql
		1. Tables to Select From
		2. Joins
		3. Sort Column
		4. Sort Order
		5. Start
		6. Limit
		
	*/
	/*
	function generate_dml_object()
	{
		//Get Database schema file to get relations to generate table
		require(APPPATH."/config/schema.php");
		
		$table = $this->table;
		
		$this->tables = array();
		$this->joins = array();
		$this->alias = 97;
		$this->tables['a'] = $this->table;
		$this->alias = 98;
		$this->generate_joins($table , 'a');
		
		
		$this->order_by = G('sortby' , 'a.id');
		$this->sort_order = G('sort_order' , 'ASC');
		$this->start = $_GET['start'] + 0;
		$this->limit = G('limit' , '20') + 0;
				
		$column_set = array();
		
		//Now generate the select elements
		foreach($this->tables as $alias => $table)
		{
			$result = $this->db->query("DESCRIBE $table");
			while($r = mysqli_fetch_assoc($result))
			{
				$field = $r['Field'];
				if($alias > 'a' and $field == 'id')
				{
					continue;
				}
				$column_set[$alias][] = $field;
			}
		}
		$select_fields = array();
		
		foreach($column_set as $t_alias => $columns)
		{
			$table = $this->tables[$t_alias];
			
			foreach($columns as $column)
			{
				//If first table then fields have no alias/or same name as alias
				if($table == $this->tables['a'])
				{
					$select_fields["$t_alias.$column"] = $column;
				}
				else
				{
					$prefix = $this->tablefdpr[$t_alias];
					
					if(strlen($prefix))
					{
						//Default field alias is tablename_columname
						$select_fields["$t_alias.$column"] = $prefix.'_'.$module_names[$table].'_'.$column;
					}
					else
					{
						//Default field alias is tablename_columname
						$select_fields["$t_alias.$column"] = $module_names[$table].'_'.$column;
					}
				}
			}
		}
		//Merge the latest select fields with $this->select
		$this->select = array_merge($this->select , $select_fields);
		
		return true;
	}
	*/
	/**
		
		Prepare SQL components from DML Object
		1. Select
		2. From
		3. Join
		4. Order
		5. Limit
		
		Note : Application can override this method to modify DML object
		e.g. change alias names
		
		plug in
		For selection of aggregate fields like
		1. Subquery (SELECT....) as field
		2. IFNULL((SELECT ...) , 'UNKNOWN') as field
		or function calls like
		3. CONCAT( DATE_FORMAT( c.time,  '%y-%m-%d' ) ,  '-', c.call_no ) AS call_no2
		etc
		simply plug them into the dmlobject['select_fields'] array
		
		What about aggregate queries like f1 + f2
	
	*/
	function prepare_sql_parts()
	{	
		$select_str = array();
		
		$sql_parts = array();
		
		foreach($this->select as $alias => $term)
		{
			//No alias
			if(is_int($alias))
			{
				$select_str[] = $term;
			}
			//Alias present
			else
			{
				$select_str[] = "$term as $alias";
			}
		}
		
		$sql_parts['select_str'] = implode(' , ' ,$select_str);
		
		//LIMIT
		if(strlen($this->start) and $this->limit > -1 )
		{
			$sql_parts['limit_str'] = "LIMIT ". $this->start.' , '.$this->limit;
		}
		
		//ORDER BY		
		if( strlen($this->order_by) )
		{
			$sql_parts['order_str'] = "ORDER BY ".$this->order_by; //.' '.$this->sort_order;
		}
		
		if( is_array($this->joins) )
		{
			$s = '';
			
			//First do the left joins
			foreach($this->joins['inner'] as $j)
			{
				$s .= "INNER JOIN $j \n";
			}
			
			//First do the left joins
			foreach($this->joins['left'] as $j)
			{
				$s .= "LEFT JOIN $j \n";
			}
			
			//next do the RIGHT joins
			
			//join_str is ready
			$sql_parts['join_str'] = $s;
		}
		
		//WHERE
		if(count($this->where))
		{
			$sql_parts['where_str'] = 'WHERE '.implode(' AND ' ,$this->where);
		}
		
		//HAVING
		if(count($this->having))
		{
			$sql_parts['having_str'] = 'HAVING '.implode(' AND ' ,$this->having );
		}
		
		$sql_parts['from_str'] = $this->from;
		
		if(strlen($this->group_by))
		{
			$sql_parts['group_str'] = "GROUP BY ".$this->group_by;
		}
		
		$this->sql_parts = $sql_parts;
	}
	
	function set_sql_calc($status = false)
	{
		$this->sql_calc = $status;
	}
	
	
	/**
		@brief
		Method to generate the final SQL query
		First calls Prepare sql parts
		
		@details
		having should come after group by
	*/
	function generate_query($count = false)
	{
		/**
			MEGA ENGINES can work HERE
			1. VPD - Virtual Private Database
			2. RBAC_DRQ - Role Based Dynamic Rewriting of Queries
			
			Before generating the sql parts simply call the engines with proper arguments.
			VPD and DRQ engines basically add conditions to the WHERE list.
		*/
		
		$this->prepare_sql_parts();
		
		$select_str = strlen($this->sql_parts['select_str']) ? $this->sql_parts['select_str'] : '*';
		$from_str   = $this->sql_parts['from_str'];
		$from_key = $this->from_key;
		
		$join_str   = $this->sql_parts['join_str'];
		$where_str  = $this->sql_parts['where_str'];
		$having_str  = $this->sql_parts['having_str'];
		
		$group_str  = $this->sql_parts['group_str'];
		
		$order_str  = $this->sql_parts['order_str'];
		$limit_str  = $this->sql_parts['limit_str'];
		
		$sql_calc = $this->sql_calc ? 'SQL_CALC_FOUND_ROWS' : '';
		
		if(strlen($this->comment))
		{
			$comment = '-- ' . $this->comment . "\n";
		}
		
		//counting actually
		if($count)
		{
			if(strlen($group_str))
			{
				//No having str in case of COUNT
				//$query = "SELECT COUNT(DISTINCT {$this->group_by}) \n FROM $from_str $from_key \n $join_str \n $where_str";
				
				//Use the count over trick :D - this trick fails if same column is selected twice in the actual query
				$query = "$comment SELECT COUNT(*) FROM (SELECT $sql_calc $select_str \n FROM $from_str $from_key \n $join_str \n $where_str \n $group_str \n $having_str \n $order_str) as temp";
			}
			else
			{
				//No having str in case of COUNT
				$query = "$comment SELECT COUNT(*) \n FROM $from_str $from_key \n $join_str \n $where_str";
			}
		}
		
		//normal row selection query
		else
		{
			$query = "$comment SELECT $sql_calc $select_str \n FROM $from_str $from_key \n $join_str \n $where_str \n $group_str \n $having_str \n $order_str \n $limit_str";
		}
			
		//echo $query."<br /><br /><br /><br />";
		return $query;
	}
	/**
		This function initialises the view code :
		1. WHERE
		2. SELECT
		3. JOIN
		4. FROM
	*/
	function init_view_code( $view_code )
	{
		//Set the where
		if(isset($view_code['where']))
		{
			$this->where(implode(' AND '  ,$view_code['where']));
		}
		
		//Set the having
		if(isset($view_code['having']))
		{
			//join all parts using AND and pass
			$this->having( implode(' AND '  , $view_code['having']) );
		}
		
		//Set the joins
		$this->join($view_code['join']);
		
		//Prepare the select parts
		$this->select($view_code['select']);
		
		$this->from = $view_code['from'];
		
		//Set the group by parameters
		$this->set_group_by($view_code['group_by']);
		
		/*
			Set the order by things :
			
			'order_by' => array(
				'ucc' => 'ASC'
			) ,
		*/
		$this->set_order_by($view_code['order_by'] , $view_code['sort_order']);
		
		$this->order_by_keys = $view_code['order_by_keys'];
		
		$this->view_code = $view_code;
		
		if(strlen($view_code['comment']))
		{
			$this->comment = $view_code['comment'];
		}
		
		return true;
	}
	
	/**
		Get the db field from an alias of view code structure
	*/
	function get_field_from_alias($alias)
	{
		$f = $alias;
		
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
		
		if(isset($this->select[$alias]))
		{
			return $this->select[$alias];
		}
		
		//so attach the master
		if( isset($this->view_code['master']) )
		{
			$f = $this->view_code['master'].'.'.$alias;
		}
		
		return $f;
	}
}

//End of DML Class
