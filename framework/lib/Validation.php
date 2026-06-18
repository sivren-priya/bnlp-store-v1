<?php
/**
	Validation Class
*/
class validation
{
	private $last_error_msg;
	
	function validation()
	{
		log_message('debug' , 'Class Validation loaded');
	}
	
	/**
		Non empty input
	*/
	function required($str)
	{
		$this->last_error_msg = '';
		if ( ! is_array($str))
		{
			$this->last_error_msg = 'Field is required';
			return (trim($str) == '') ? FALSE : TRUE;
		}
		else
		{
			return ( ! empty($str));
		}
	}
	
	/**
		Given string must be a valid date
	*/
	function valid_date($date)
	{
		$format = get_option('date_input_format' , '%d-%m-%Y');
		
		if(!iso_date($date , $format))
		{
			$format = get_format_hint();
			
			$this->last_error_msg = "Invalid value $date . Field must be a valid date in format $format";
			return false;
		}
		
		return true;
	}
	/*
	function valid_date1($date)
	{
		#For valid dd/mm/yyyy
		$date = str_replace('/', '-', $date);
		
		#Check 3 parts
		$datearr = explode('-', $date);
		if(count($datearr) != 3) 
		{
			$this->last_error_msg = 'Field must be a valid date in format dd-mm-yyyy or dd/mm/yyyy and it must be in a valid range';
			return false;
		}
		
		list($d, $m, $y) = $datearr;
		
		if(!($y > 1970 and $y < 2100))
		{
			$this->last_error_msg = 'Field must be a valid date in format dd-mm-yyyy or dd/mm/yyyy and it must be in a valid range';
			return false;
		}
		
		if(checkdate($m , $d , $y) and strtotime("$y-$m-$d"))	#strtotime to invalidate outrange dates like 01-01-2500
			return true;
		
		$this->last_error_msg = 'Field must be a valid date in format dd-mm-yyyy or dd/mm/yyyy and it must be in a valid range';
		return false;
	}
	*/
	function valid_time($time)
	{
		$time = trim( str_ireplace(array('am' , 'pm') , '' , $time) );
		
		if(! preg_match('@^([01]?\d|2[0-3])(:[0-5]?\d)(:[0-5]?\d)?(\spm)?$@' , $time))
		{
			$this->last_error_msg = 'Invalid Time';
			return false;
		}
		return true;
	}
	
	//CHECK FOR NUMERIC E.G. 2.123
	function numeric($str)
	{
		if(!preg_match( '/^[\-+]?[0-9]*\.?[0-9]+$/', $str))
		{
			$this->last_error_msg = 'Field must be a proper number';
			return false;
		}
		return true;
	}
	//CHECK FOR ALPHA NUMERIC -> ALPHABETS + NUMBERS ONLY
	function alpha_numeric($str)
	{
		if( ! preg_match("/^([a-z0-9])+$/i", $str))
		{
			$this->last_error_msg = 'Field must be a alphabets or numbers';
			return false;
		}
		return true;
	}
	//CHECK FOR : ALPHABETS + NUMBERS + UNDERSCORE + DASH
	function alpha_dash($str)
	{
		if( ! preg_match("/^([-a-z0-9_-])+$/i", $str))
		{
			$this->last_error_msg = 'Field can contain only alphabets , numbers and - _';
			return false;
		}
		return true;
	}
	
	/**
		String with given minimum length
	*/
	function min_length($str, $val)
	{
		//CHECK THAT $val is a number
		if (preg_match("/[^0-9]/", $val))
		{
			return FALSE;
		}
	
		return (strlen($str) < $val) ? FALSE : TRUE;
	}
	
	/**
		String with given maximum length
	*/
	function max_length($str, $val)
	{
		//CHECK THAT $val is a number
		if (preg_match("/[^0-9]/", $val))
		{
			return FALSE;
		}
	
		return (strlen($str) > $val) ? FALSE : TRUE;
	}
	
	/**
		String of exact length
	*/
	function exact_length($str, $val)
	{
		if (preg_match("/[^0-9]/", $val))
		{
			return FALSE;
		}
	
		return (strlen($str) != $val) ? FALSE : TRUE;
	}
	
	/**
		CHECK FOR INTEGER 1 OR 100 OR 2135
	*/
	function integer($str)
	{
		if(ctype_digit($str))
		{
			return true;
		}
		$this->last_error_msg = "Field must be an integer";
		return false;
	}
	
	/**
		A INTEGER WITH A MINIMUM VALUE
	*/
	function min_integer($str , $val)
	{	
		//CHECK IF DIGITS
		if(ctype_digit($val))
		{
			//CHECK THAT GREATER THAN REQUIRED VALUE
			if($str >= $val)
			{
				//ITS OK
				return true;
			}
		}
		$this->last_error_msg = "Field must be an integer >= $val";
		return false;
	}
	
	/**
		A INTEGER WITH A MAXIMUM VALUE
	*/
	function max_integer($str , $val)
	{	
		//CHECK IF DIGITS
		if(ctype_digit($val))
		{
			//CHECK THAT GREATER THAN REQUIRED VALUE
			if($str <= $val)
			{
				//ITS OK
				return true;
			}
		}
		$this->last_error_msg = "Field must be an integer <= $val";
		return false;
	}
	
	/**
		a number with minimum value
	*/
	function min($str , $val)
	{	
		//CHECK IF DIGITS
		if(ctype_digit($val))
		{
			//CHECK THAT GREATER THAN REQUIRED VALUE
			if($str >= $val)
			{
				//ITS OK
				return true;
			}
		}
		$this->last_error_msg = "Field must be an number >= $val";
		return false;
	}
	
	/**
		a number with maximum value
	*/
	function max($str , $val)
	{	
		//CHECK IF DIGITS
		if(ctype_digit($val))
		{
			//CHECK THAT GREATER THAN REQUIRED VALUE
			if($str <= $val)
			{
				//ITS OK
				return true;
			}
		}
		$this->last_error_msg = "Field must be an number <= $val";
		return false;
	}
	
	
	/**
		Valid email
	*/
	function valid_email($str)
	{
		if( ! preg_match("/^([a-z0-9\+_\-]+)(\.[a-z0-9\+_\-]+)*@([a-z0-9\-]+\.)+[a-z]{2,6}$/ix", $str))
		{
			$this->last_error_msg = 'Invalid Email Address';
			return FALSE;
		}
		
		return TRUE;
	}
	
	/**
		Date older than a given date
	*/
	function past($date , $value)
	{
		$format = get_option('date_input_format' , '%d-%m-%Y');
		
		if( strtotime(iso_date($date , $format)) < strtotime($value) )
		{
			return true;
		}
		
		$this->last_error_msg = "Date must be less than $value";
		
		return false;
	}
	
	/**
		Date ahead than a certain date
	*/
	function future($date , $value)
	{
		$format = get_option('date_input_format' , '%d-%m-%Y');
		
		if( strtotime(iso_date($date , $format)) > strtotime($value) )
		{
			return true;
		}
		
		$this->last_error_msg = "Date must be greater than $value";
		
		return false;
	}
	
	/**
		GET THE LAST ERROR MESSAGE
	*/
	function get_last_error()
	{
		return $this->last_error_msg;
	}
	
}
//END OF validation.php
