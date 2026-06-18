<?php
/**
	Viraat Form Framework
	Input Control Class
	Represents an Input Control
	
	Draw and Read from an XmlCombo Control
*/
include_once('basic_control.php');

class xmlcombo_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
		
		//$this->properties['rules'] = 'required';
		$this->properties['width'] = 'full';
	}
	
	function write()
	{
		$value = htmlentities($this->value , ENT_QUOTES);
		
		$remark = $this->properties['remark'];
		$p = $this->properties['placeholder'];
		if(strlen($p))
		{
			$place_holder = "placeholder=\"$p\"";
		}
		
		
		$module = $this->properties['module'];
		$source = isset($this->properties['source']) ? $this->properties['source'] : 'table';
		
		$display = $this->get_display_text();
		//If frozen then just echo the value as plain text
		if( $this->properties['frozen'] )
		{
			$output = $display;
		}
		
		//Echo a proper control
		else
		{
			
			$output .= "<table class=\"multi_td\"><tr><td><input type=\"text\" id=\"_search_{$this->name}\" value=\"$display\" style=\"width:95%;\" $place_holder /><br /> $remark</td>";
			
			//The value holder input tag
			$output .= "<td style=\"width: 10%;\"> | <input type=\"text\" id=\"{$this->name}\" name=\"{$this->name}\" value=\"$value\" readonly=\"readonly\" style=\"width:50%;\" class=\"xmlcombo\" /></td>";
			
			//Add New Link
			$output .= "<td style=\"width: 43px;\"><a href=\"$module/add\" target=\"_blank\" class=\"button greenbutton\">Add</a></td>";
			
			//Refresh Button
			$output .= "<td style=\"width:50px;\"><input type=\"button\" class=\"button\" value=\"Refresh\" onclick=\"make_xmlcombo('{$this->name}')\" /></td></tr></table>";
		}
		
		return $output;
	}
		
	function get_display_text()
	{
		$value = $this->value;
		
		if(! strlen($value))
			return;
		
		$table = $this->properties['table'];
		$value_field = $this->properties['value_field'];
		
		$name_field = $this->properties['name_field'];
		if(!is_array($name_field))
		{
			$name_field = array($name_field);
		}
		
		$select = 'CONCAT(' . implode(",'--'," , $name_field) . ')';
		
		$query = "SELECT $select as name FROM $table WHERE $value_field = '$value'";
		
		$result = $this->parent->db->query($query);
		
		$r = mysqli_fetch_array($result);
		
		return $r['name'];
	}
	
	function xml_data()
	{
		$p = $this->parent;
		
		$module = $this->get_property('module');
		
		//Source attribute
		$source = strlen($this->get_property('source')) ? $this->get_property('source') : 'table';
		
		$table = $this->get_property('table');
		
		$value_field = $this->get_property('value_field');
		
		$name_field = $this->get_property('name_field');
		
		if(!is_array($name_field))
		{
			$name_field = array($name_field);
		}
		
		//Fetch From Table
		if($source == 'table')
		{
			$select = 'CONCAT(' . implode(",'--'," , $name_field) . ')';
			$query = "SELECT $value_field as value , $select as name FROM $table";
		}
		
		//Fetch From module's view
		else if($source = 'module')
		{
			$o = $p->load->controller($module);
			
			foreach($name_field as $c => $n)
			{
				$name_field[$c] = $o->get_field_from_alias($n);
			}
			$select = 'CONCAT(' . implode(",'--'," , $name_field) . ')';
			$value_field = $o->get_field_from_alias($value_field);
			$params['limit'] = -1;
			$o->prepare_dml($params);
			$o->dml->clear_select();
			$o->dml->select('value' , $value_field);
			$o->dml->select('name' , $select);
			
			$query = $o->dml->generate_query();
		}
		else
		{
			die('Unknown Source for data');
		}
		
		$result = $this->db->query($query);
		//$params['limit'] = -1;
		//$this->get_value_set('view' , $params);
		
		$data = "<?xml version=\"1.0\" encoding='UTF-8'?>\n";
		$data .= "<!--Root Element DataSet Starting Here-->\n";
        $data .= "<dataset>\n";
		
		//foreach($this->rset as $row)
		while($r = mysqli_fetch_array($result))
		{
		
			$data .= "\t<row>\n";
			$name = $r['name'];
			$value = $r['value'];
			
			$data .= "\t\t<id>$value</id>\n";
			
			if( htmlspecialchars($name) != $name)
			{
				$data .= "\t\t<value><![CDATA[$name]]></value>\n";
			}
			else
			{
				$data .= "\t\t<value>$name</value>\n";
			}
		
			$data .= "\t</row>\n";
		}
		$data .= "</dataset>\n";
		
		header('content-type: text/xml');
		echo $data;
	}
	
}

//End of input control class , oh , its a big one
