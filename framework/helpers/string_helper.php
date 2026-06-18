<?php
/**
	Make a title from a term
	first_name becomes First Name
*/
function make_title($term)
{
	$title = ucwords( implode(' ' , explode( '_' , $term ) ) );
	return $title;
}
/**
	Check if a string is enclosed by a certain enclosing character :)
	Default enclosure is double quote "
*/
function is_enclosed($str , $enc = '"')
{
	if( substr($str , 0 , 1) == $enc and substr($term , -1) == $enc )
	{
		return true;
	}
	return false;
}

/**
 * Unquote a string and optionally return the quote removed.
 *
 * @param string $s A string to unquote
 * @param string $quotes A list of quote pairs to unquote
 * @param string $left_quote Returns the quotes removed
 * @return Unquoted string, or same string if quotes not found
 */
function unquote($s, $quotes = "''\"\"", &$left_quote=null)
{
	if (is_array($s)) 
	{
		$result = array();
		foreach ($s as $k => $ss) {
			$result[$k] = unquote($ss, $quotes, $left_quote);
		}
		return $result;
	}
	
	if (strlen($s) < 2) 
	{
		$left_quote = false;
		return $s;
	}
	
	$q = substr($s, 0, 1);
	$qleft = strpos($quotes, $q);
	
	if ($qleft === false) 
	{
		$left_quote = false;
		return $s;
	}
	
	$qright = $quotes[$qleft + 1];
	
	if (substr($s, -1) === $qright) 
	{
		$left_quote = $quotes[$qleft];
		
		return substr($s, 1, -1);
	}
	
	return $s;
}

/**
	@brief
	Generate Random String
*/
function random_string($len = 8 , $type = '')
{
	//mt_rand() generates a better random value than rand()
	//uniqid() generates a unique identifier(id/number) based on the current time in microseconds
	switch($type)
	{
		case 'numeric' : 
			$pool = '0123456789'; 
			break;
		
		case 'nozero' : 
			$pool = '123456789'; 
			break;
		
		case 'unique' : 
			return md5(uniqid(mt_rand())); 
			break;
		
		default : 
			$pool = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'; 
			break;
	}
	
	$str = '';
	for ($i=0; $i < $len; $i++) 
	{
		$str .= substr($pool, mt_rand(0, strlen($pool) -1), 1);
	}
	return $str;
}

function non_empty()
{
	for ($i = 0;$i < func_num_args();$i++) 
	{
		$a = func_get_arg($i);
		if(strlen($a))
		{
			return $a;
		}
    }
    
    return '';
}

/**
	@brief
	Do htmlentities
*/
function he($v)
{
	return htmlentities( $v , ENT_QUOTES , CHARSET );
}

//End of string helper