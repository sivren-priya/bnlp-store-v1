<?php
/**
	Converts Number to words
	@author Viper7
	@param num Number Integer. Rounds off Decimals
*/
function numtowords_viper($num) {
	$andneeded = FALSE;
	$out = array();
	
	if(($mul = floor($num / 1000)) > 0) {
		$out[] = numtowords($mul) . ' thousand';
		$andneeded = TRUE;
		$num -= $mul * 1000;
	}
	
	if(($mul = floor($num / 100)) > 0) {
		$out[] = numtowords($mul) . ' hundred';
		$andneeded = TRUE;
		$num -= $mul * 100;
	}
	
	$text = '';
	if($num > 19) {
		if($andneeded) { $out[] = 'and'; $andneeded = FALSE; }

		$mul = floor($num / 10) - 2;
		$names = array('twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety');
		$text = $names[$mul];
		$num -= ($mul + 2) * 10;
		if($num == 0) $out[] = $text;
	} elseif($num > 9) {
		if($andneeded) { $out[] = 'and'; $andneeded = FALSE; }

		$names = array('ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen');
		$mul = $num - 10;
		$out[] = $names[$mul];
		$num = 0;
	}
	
	if($num > 0) {
		if($andneeded) { $out[] = 'and'; $andneeded = FALSE; }

		$mul = $num - 1;
		$names = array('one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine');
		if($text) {
			$out[] = $text . '-' . $names[$mul];
		} else {
			$out[] = $names[$mul];
		}
	}
	
	return implode(' ', $out);
}
/**
	Method to convert number to words
	3403 - Three thousand , Four hundred and three
*/
function numtowords($num) 
{
	$out = array();
	#The denominations
	$range = array('' , 'Thousand' , 'Lakh' , 'Crore' , 'Arab' , 'Kharab' , 'Neel' , 'Padam' , 'Shankh');
	
	//Convert a Number into comma separated string as per INDIAN numeric system
	setlocale(LC_MONETARY, 'en_IN'); 
	$num = money_format('%!i', $num); 
	
	//Now split the denominations
	$parts = array_reverse(explode(',' , $num));
	$count = 0;
	
	foreach($parts as $part) 
	{
		$out[] = numtowords_hundred($part)." ".$range[$count];
		$count++;
	}
	
	return implode(', ', array_reverse($out));
}

/**
	Method to convert a number less than 100 to words
*/
function numtowords_hundred($num) 
{
	$out = array();
	$parts = explode('.' , $num);
	
	if(($mul = floor($num / 100)) > 0) 
	{
		$out[] = numtowords($mul) . ' hundred';
		//$out[] = numtowords_unit($mul) . ' hundred';
		$andneeded = TRUE;
		$num -= $mul * 100;
	}
	
	else if(strlen($parts[0]) > 2) 
	{
		$andneeded = TRUE;
	}
	
	$text = '';
	/*
		Check for numbers like 25 35 46 etc
	*/
	if($num > 19) 
	{
		if($andneeded) 
		{ 
			$out[] = 'and'; 
			$andneeded = FALSE; 
		}

		$mul = floor($num / 10);
		$names = array('Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety');
		$out[] = $names[$mul - 2];
		$num -= $mul * 10;
		/*
		if($num > 0) 
		{
			 $out[] = '-'.numtowords_unit($num);
		}*/
	} 
	
	/*
		Check for parts 10 - 19
	*/
	else if($num > 9) 
	{
		if($andneeded) 
		{ 
			$out[] = 'and'; 
			$andneeded = FALSE; 
		}

		$names = array('Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen');
		$mul = $num - 10;
		$out[] = $names[$mul];
	}
	
	/*
		Check for 1 - 9
	*/
	if($num > 0) 
	{
		if($andneeded) 
		{ 
			$out[] = 'and'; 
			$andneeded = FALSE; 
		}

		$out[] = numtowords_unit($num);
	}
	
	return implode(' ', $out);
}

function numtowords_unit($n)
{
	static $names = array('One' , 'Two' , 'Three' , 'Four' , 'Five' , 'Six' , 'Seven' , 'Eight' , 'Nine');
	return $names[$n - 1];
}

/**
	@brief
	Calculate standard deviation of a given set of numbers
*/
function standard_deviation($aValues, $bSample = false)
{
    $fMean = array_sum($aValues) / count($aValues);
    $fVariance = 0.0;
    foreach ($aValues as $i)
    {
        $fVariance += pow($i - $fMean, 2);
    }
    $fVariance /= ( $bSample ? count($aValues) - 1 : count($aValues) );
    return (float) sqrt($fVariance);
}

/**
	@brief
	money_format
	
	@details
	This function does not exist on windows , so it has been put here, taken from php doc website
	http://www.php.net/manual/en/function.money-format.php#89060
*/
if(! function_exists('money_format'))
{
	/**
		That it is an implementation of the function money_format for the 
		platforms that do not it bear.  
		
		The function accepts to same string of format accepts for the 
		original function of the PHP.  
		
		(Sorry. my writing in English is very bad)  
		
		The function is tested using PHP 5.1.4 in Windows XP 
		and Apache WebServer. 
	*/ 
	
	function money_format($format, $number) 
	{ 
		$regex  = '/%((?:[\^!\-]|\+|\(|\=.)*)([0-9]+)?'. 
				'(?:#([0-9]+))?(?:\.([0-9]+))?([in%])/'; 
		if (setlocale(LC_MONETARY, 0) == 'C') { 
			setlocale(LC_MONETARY, ''); 
		} 
		$locale = localeconv(); 
		preg_match_all($regex, $format, $matches, PREG_SET_ORDER); 
		foreach ($matches as $fmatch) { 
			$value = floatval($number); 
			$flags = array( 
				'fillchar'  => preg_match('/\=(.)/', $fmatch[1], $match) ? 
							$match[1] : ' ', 
				'nogroup'   => preg_match('/\^/', $fmatch[1]) > 0, 
				'usesignal' => preg_match('/\+|\(/', $fmatch[1], $match) ? 
							$match[0] : '+', 
				'nosimbol'  => preg_match('/\!/', $fmatch[1]) > 0, 
				'isleft'    => preg_match('/\-/', $fmatch[1]) > 0 
			); 
			$width      = trim($fmatch[2]) ? (int)$fmatch[2] : 0; 
			$left       = trim($fmatch[3]) ? (int)$fmatch[3] : 0; 
			$right      = trim($fmatch[4]) ? (int)$fmatch[4] : $locale['int_frac_digits']; 
			$conversion = $fmatch[5]; 
	
			$positive = true; 
			if ($value < 0) { 
				$positive = false; 
				$value  *= -1; 
			} 
			$letter = $positive ? 'p' : 'n'; 
	
			$prefix = $suffix = $cprefix = $csuffix = $signal = ''; 
	
			$signal = $positive ? $locale['positive_sign'] : $locale['negative_sign']; 
			switch (true) { 
				case $locale["{$letter}_sign_posn"] == 1 && $flags['usesignal'] == '+': 
					$prefix = $signal; 
					break; 
				case $locale["{$letter}_sign_posn"] == 2 && $flags['usesignal'] == '+': 
					$suffix = $signal; 
					break; 
				case $locale["{$letter}_sign_posn"] == 3 && $flags['usesignal'] == '+': 
					$cprefix = $signal; 
					break; 
				case $locale["{$letter}_sign_posn"] == 4 && $flags['usesignal'] == '+': 
					$csuffix = $signal; 
					break; 
				case $flags['usesignal'] == '(': 
				case $locale["{$letter}_sign_posn"] == 0: 
					$prefix = '('; 
					$suffix = ')'; 
					break; 
			} 
			if (!$flags['nosimbol']) { 
				$currency = $cprefix . 
							($conversion == 'i' ? $locale['int_curr_symbol'] : $locale['currency_symbol']) . 
							$csuffix; 
			} else { 
				$currency = ''; 
			} 
			$space  = $locale["{$letter}_sep_by_space"] ? ' ' : ''; 
	
			$value = number_format($value, $right, $locale['mon_decimal_point'], 
					$flags['nogroup'] ? '' : $locale['mon_thousands_sep']); 
			$value = @explode($locale['mon_decimal_point'], $value); 
	
			$n = strlen($prefix) + strlen($currency) + strlen($value[0]); 
			if ($left > 0 && $left > $n) { 
				$value[0] = str_repeat($flags['fillchar'], $left - $n) . $value[0]; 
			} 
			$value = implode($locale['mon_decimal_point'], $value); 
			if ($locale["{$letter}_cs_precedes"]) { 
				$value = $prefix . $currency . $space . $value . $suffix; 
			} else { 
				$value = $prefix . $value . $space . $currency . $suffix; 
			} 
			if ($width > 0) { 
				$value = str_pad($value, $width, $flags['fillchar'], $flags['isleft'] ? 
						STR_PAD_RIGHT : STR_PAD_LEFT); 
			} 
	
			$format = str_replace($fmatch[0], $value, $format); 
		} 
		return $format; 
	} 
}

/**
	@brief
	Helper class to contain Math functions
*/
class Math
{
	/**
		@brief
		Format number according to currency
		
		@details
		It will use locale settings. So correct locale must be set
	*/
	public static function currency_format($number)
	{
		$n = money_format('%!i' , $number);
		
		return $n;
	}
	
	/**
		@brief
		Similar to currency_format , but takes decimal_places into account
		
		@details
		It will use locale settings. So correct locale must be set
	*/
	public static function number_format($number , $decimal_places=2)
	{
		$n = money_format("%!.{$decimal_places}i", $number);
		
		return $n;
	}
}