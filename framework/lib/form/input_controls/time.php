<?php
/**
	Viraat Form Framework
	Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
*/
//include_once('basic_control.php');

class time_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
	}
	
	function set_db_value($rval)
	{
		$name = $this->name;
		$type = $this->properties['type'];
		
		$this->value = date("h:i:s A", strtotime($rval));
	}
	
	function read()
	{
		$name = $this->name;
		$default = $this->properties['default'];
		$value = P($name , $default);
		
		$pm = P($name.'_pm');
		$value = ( $pm == 'pm' ) ? $value.' PM' : $value;
		
		$this->value = $value;
	}
	
	/**
		Get value to be stored in database
	*/
	function get_db_value()
	{
		$this->read();
		$value = $this->value;
		list($value , $pm) = explode(' ' , $value);
		if(strlen($value))
		{
			$value = (count( explode(':' , $value) ) < 3) ? $value.':00' : $value;
			$value = vsprintf("%02d:%02d:%02d", explode(':' , $value));
			$value = date("H:i:s", strtotime($value.' '.$pm));
		}
		return $value;
	}
	
	function write()
	{
		$value = $this->value;
		$name = $this->name;
		
		//If frozen then just echo the value as plain text
		if( $this->is_frozen() )
		{
			$output = $value;
		}
		else
		{
			//Visual split of time field into number and AM/PM
			list($value , $pm) = explode(' ' , $value);
			$pm_checked = ($pm == 'PM' or $pm == 'pm') ? 'checked="checked"' : '';
		
			$output = "<input type=\"text\" name=\"$name\" value=\"$value\" id=\"$name\" $disabled /> (hh:mm:ss) <input type=\"checkbox\" name=\"{$name}_pm\" value=\"pm\" $pm_checked $disabled /> PM";
		}
		
		return $output;
	}
}

//End of input control class , oh , its a big one