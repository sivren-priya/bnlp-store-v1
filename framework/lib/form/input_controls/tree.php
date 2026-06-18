<?php
/**
	Viraat Form Framework
	Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
*/
//include_once('basic_control.php');

class tree_control extends basic_control
{
	function tree_control($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
	}
	
	/**
		@brief
		Draw the control
	*/
	function write()
	{
		$value = $this->value;
		$table = $this->properties['table'];
		$map = $this->properties['map'];
		$sort = $this->properties['sort'];
		
		$parts = explode(':' , $map);
		$p1 = $parts[0];
		$p2 = $parts[1];
		
		$sort = (strlen($sort)) ? $sort : $p1;
		
		$show = $this->properties['show'];
		
		$p = array();
		$q = array();
		if(is_array($show))
		{
			foreach($show as $v)
			{	
				$q[] = "a.$v";
				$p[] = "b.$v";
			}
		}
		else
		{
			$q[] = "a.$show";
			$p[] = "b.$show";
		}
		
		$p = 'CONCAT('.implode(", '--' ," , $p).')';
		$q = 'CONCAT('.implode(", '--' ," , $q).')';
		
		//Value holder control
		//$output = "<input type=\"hidden\" name=\"{$this->name}\" value=\"$value\" id=\"{$this->name}\" />";
		
		$result = $this->parent->db->query("SELECT $q as name , a.$p1 , a.$p2 , $p as parent FROM $table as a , $table as b WHERE a.$p2 = b.$p1 ORDER BY parent , a.$sort");
		//echo "SELECT $q as name , a.$p1 , a.$p2 , $p as parent FROM $table as a , $table as b WHERE a.$p2 = b.$p1 ORDER BY a.$p2 , a.$sort";
		$tree = array('Primary' => array());
		$linear = array();
		
		while($r = mysqli_fetch_array($result))
		{
			if($value == $r[$p1])
			{
				$selected_name = $r['name'];
			}
			$name = $r[$p1].'#'.$r['name'];
			$parent = $r['parent_id'].'#'.$r['parent'];
			
			//If parent of this exists then catch it
			if(isset($linear[$parent]))
			{
				$node =& $linear[$parent];
			}
			//Else take primary as parent
			else
			{
				$node =& $tree['Primary'];
			}
			
			$node[$name] = array();
			$linear[$name] =& $node[$name];
		}
		
		$tree = $tree['Primary'];
		
		
		$validations = $this->get_validation_string();
		
		//Proper Control
		if(!$this->is_frozen())
		{
			$name = $this->name;
			
			$output = '';
			
			$output .= "<table class=\"control_grid\"><tr>";
			$output .= "<td><input name=\"$name\" type=\"hidden\" class=\"value_holder $validations\" value=\"$value\" /> ";
			
			$output .= "<input type=\"text\" id=\"{$name}_selected_name\" class=\"label_holder\" onclick=\"$('#{$this->name}_tree').toggle();\" style=\"width:99%; cursor:pointer;\" value=\"$selected_name\" readonly=\"readonly\" />";
			
			// | <a onclick=\"$('#{$this->name}_tree').toggle();\" class=\"no_href\" >Select</a>
			
			//$output .= "<input type=\"hidden\" id=\"$name\" />";
			
			$output .= "<div class=\"tree\" id=\"{$this->name}_tree\">";
			
			$output .= "<h1>Select <span style=\"float:right;\"><a onclick=\"$(this).closest('div.tree').hide()\" class=\"no_href\">Close</a></span></h1>";
			
			$output .= "<div class=\"tree_contents\">";
			$output .= $this->print_tree($tree , $value);
			$output .= "</div>";
			$output .= "</div></td>";
			
			$output .= "<td style=\"width:36px;\"><input class=\"dropdown_add\" type=\"button\" value=\"Add\" onclick=\"redraw(this)\" data-control=\"$name\" data-class=\"{$this->parent->class_name}\" /></td> ";
			$output .= "<td style=\"width:20px;\"><input class=\"dropdown_add\" type=\"button\" value=\"R\" onclick=\"redraw(this)\" data-control=\"$name\" data-class=\"{$this->parent->class_name}\" /></td> ";
			
			$output .= "</tr></table>";
		}
		
		else
		{
			$output = "<span id=\"{$this->name}_selected_name\">$selected_name</span>";
		}
		
		return $output;
	}
	
	/**
		@brief
		Function generate the tree
	*/
	function print_tree($tree , $selected)
	{
		$o =  "<ul>\n";
		foreach($tree as $key => $set)
		{
			$name = explode('#' , $key);
			$id = $name[0];
			$name = $name[1];
			
			$radio = '';
			$halo = '';
			if($id == $selected)
			{
				$radio = 'checked="checked"';
				$halo = 'style="background:#ccc; border:1px solid #000;"';
			}
			
			$o .= "<li>\n"
				//."<input type=\"radio\" name=\"{$this->name}\" value=\"$id\" id=\"{$this->name}_tree_$id\" $radio />"
				."<label for=\"{$this->name}_tree_$id\" id=\"{$this->name}_tree_{$id}_label\" $halo data-value=\"$id\" >$name</label>";
			
			$o .= $this->print_tree($set , $selected);
			$o .= "</li>\n";
		}
		$o .= "</ul>\n";
		return $o;
	}
}

//End of input control class , oh , its a big one
