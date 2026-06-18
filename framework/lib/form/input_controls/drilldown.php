<?php
/**
	Viraat Form Framework
	Input Control Class
	Represents an Input Control
	
	Draw and Read from an Drilldown Input Control
*/
include_once('basic_control.php');

class drilldown_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
		
		$this->properties['width'] = 'full';
	}
	
	function write($selected_table = '', $selected_value = '', $ajax = 0)
	{
		$p = $this->parent;
		$name = $this->name;
		$module = $this->properties['module'];
		$buttons = $this->properties['buttons'];
		
		//Drop down data
		$select = $this->properties['select'];
		$filters = $this->properties['filters'];
		
		//Select Property details
		list( $table , $value , $text , $sort , $mirror ) = $select;
		$text = (!is_array($text)) ? array($text) : $text;
		
		//Prepare query from Select property details and then from a loop over the filters
		//Query logic is 'select' property is joined to f1, f2, f3..fn and then filtered as required.
		$query_select[] = "$table.$value AS $table"."_value, CONCAT($table.".implode(", ' -- ', $table.", $text).") AS ".$table."_text";
		$query_from[] = $previous_table = $table;
		foreach($filters as $key=>$value)
		{
			list( $f_field , $f_table , $f_value , $f_text , $f_sort ) = $value;
			$f_text = (!is_array($f_text)) ? array($f_text) : $f_text;
			
			$query_select[] = "$f_table.$f_value AS $f_table"."_value, CONCAT($f_table.".implode(", ' -- ', $f_table.", $f_text).") AS ".$f_table."_text";
			$query_from[] = "LEFT JOIN $f_table ON $previous_table.$f_field = $f_table.$f_value";
			
			//Store previous table name for use in next part of the query(next loop iteration)
			$previous_table = $f_table; 
		}
		$topmost_table = $previous_table;
		$query_select = implode(", ", $query_select);
		$query_from = implode(" ", $query_from);
		
		//Using HAVING instead of WHERE to avoid alias problems
		//Preparing filtering criteria - If there is a value already or if filters are sending any value
		if($selected_table && $selected_value) $having = "HAVING {$selected_table}_value =  '$selected_value'";
		if($this->value) $having = "HAVING {$table}_value = {$this->value}";
		
		/*
		Query execution time
		Sample query:
		
		SELECT 
		teachers.id AS teachers_value, 
		CONCAT(teachers.name, ' -- ', teachers.id) AS teachers_text, 
		schools.id AS schools_value, 
		CONCAT(schools.name) AS schools_text, 
		districts.id AS districts_value, 
		CONCAT(districts.name) AS districts_text, 
		states.code AS states_value, 
		CONCAT(states.name, ' -- ', states.id) AS states_text 
		
		FROM 
		teachers 
		LEFT JOIN schools ON teachers.school_id = schools.id 
		LEFT JOIN districts ON schools.district_id = districts.id 
		LEFT JOIN states ON districts.state_code = states.code 
		*/
		$result = $p->db->query("SELECT $query_select FROM $query_from $having");
		//die("SELECT $query_select FROM $query_from $having");
		if(mysqli_num_rows($result) > 0)
		{
			//Writing part starts.
			//Filters reversed for writing fn > ... f3 > f2 > f1 > Select
			$filters = array_reverse($filters);

			// Entire dropdown content
			$drilldown = ""; 
			foreach($filters as $value)
			{
				list( $f_field , $f_table , $f_value , $f_text , $f_sort ) = $value;
				$f_text = (!is_array($f_text)) ? array($f_text) : $f_text;
				
				$drilldown .= ucfirst($f_table).": <select data-table='$f_table' onchange=\"drilldown_load(this)\">";
				$drilldown_options = array();
				while($r=mysqli_fetch_assoc($result))
				{
					//Decoding table_value and table_text fields
					$v = $f_table.'_value';
					$v = $r[$v];
					$t = $f_table.'_text';
					$t = $r[$t];
					$drilldown_options[] = "<option value='$v'>$t</option>";
				}
				//Because of join used in query duplicate filters arise due to 1:n mapping of filter:select. Hence filtered for unique results only.
				$drilldown .= implode("\n", array_unique($drilldown_options));
				$drilldown .= "</select> ";
				
				//Resetting pointer to be able to loop over same result set instead of new query for each filter
				mysqli_data_seek($result,0);
			}
			$drilldown .= ucfirst($table).": <select name='{$name}' data-table='$table' onchange=\"drilldown_load(this)\">";
			$drilldown_options = array();
			while($r=mysqli_fetch_assoc($result))
			{
				$v = $table.'_value';
				$v = $r[$v];
				$t = $table.'_text';
				$t = $r[$t];
				$drilldown_options[] = "<option value='$v'>$t</option>";
			}
		}
		$drilldown .= implode("\n", array_unique($drilldown_options));
		$drilldown .= "</select>";
		if($ajax) die($drilldown); //ajax requests made when some filter is triggered on front end.
		
		$output .= "<table class=\"drill_down\"><tr>";
		$output .= "<td style=\"width:auto;\" data-class=\"{$p->class_name}\" data-control=\"{$name}\">$drilldown</td>\n";
		
		//If control is not disabled then draw the redraw and details button
		if(!$this->is_disabled)
		{
			//The redraw button
			
			if(strlen($module) > 0)
			{
				//The Add Link
				$output .= "<td style=\"width:38px;\"><a href=\"$module/add\" target=\"_blank\" class=\"button greenbutton\">Add</a></td>";
			}
			
			$output .= "<td style=\"width:50px;\">";
			$output .= "<a class=\"button refreshbutton\" onclick=\"$(this).closest('.control_holder').data('redraw')()\" data-control=\"$name\" data-class=\"{$p->class_name}\" style=\"\" >Refresh</a>";
			$output .= "</td>";
		}
		$output .= "</tr></table>";
		
		//Return the final output
		return $output;
	}
	
	//Function triggered by ajax request from front end when a filter is changed.
	function drilldown_load()
	{
		$table = G('table');
		$value = G('value');
		die($this->write($table, $value, 1));
	}
}

//End of input control class , oh , its a big one
