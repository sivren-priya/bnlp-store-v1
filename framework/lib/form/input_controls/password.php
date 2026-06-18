<?php
/**
	Viraat Form Framework
	
	Text Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
*/
//include_once('basic_control.php');

class password_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
	}
	
	function write()
	{
		//Current password hash ?
		$value = htmlentities($this->value['value'] , ENT_QUOTES , CHARSET);
		$remark = $this->properties['remark'];
		
		$p = $this->properties['placeholder'];
		if(strlen($p))
		{
			$place_holder = "placeholder=\"$p\"";
		}
		
		//Now check the value against the rules
		$rules = $this->properties['rules'];
		$rules = explode('|' , $rules);
		
		if(in_array('required' , $rules))
		{
			$vclass = 'required';
		}
		
		//If frozen then just echo the value as plain text
		if( $this->is_frozen() )
		{
			$output .= $value;
		}
		//If frozen then just echo the value as plain text
		else if( $this->properties['readonly'] )
		{
			$output .= $value." <input type=\"hidden\" name=\"{$this->name}[value]\" {$this->disable_text} $place_holder /> $remark";
		}
		//Echo a proper control
		else
		{
			//Text field for new password
			$output .=  "<input type=\"password\" name=\"{$this->name}[value]\" value=\"$value\" class=\"$vclass super_width\" style=\"width:100%\" {$this->disable_text} $place_holder /> $remark";
			
			//Old original password hash
			$output .= "<input type=\"hidden\" name=\"{$this->name}[old_value]\" value=\"$value\" />";
		}
				
		return $output;
	}
	
	function set_db_value($value)
	{
		$this->value = array('value' => $value);
	}
	
	/**
		If new thing typed then give md5 of new value
		Else give old value
	*/
	
	function get_db_value()
	{
		$hash = $this->properties['hash'];
		
		if(strlen($this->value['value']) > 0 and $this->value['old_value'] != $this->value['value'])
		{
			//Different types of hash
			if($hash == 'md5' or !strlen($hash))
			{
				return md5($this->value['value']);
			}
			if($hash == 'sha1')
			{
				return sha1($this->value['value']);
			}
			
			//Even hashless
			if($hash == 'none')
			{
				return $this->value['value'];
			}
		}
		
		//Old value from other holder
		else if(strlen($this->value['old_value']) > 0)
		{
			return $this->value['old_value'];
		}
		
		return '';
	}
}

//End of input control class , oh , its a big one
