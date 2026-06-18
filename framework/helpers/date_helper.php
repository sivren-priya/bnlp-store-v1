<?php

/**
	@details
	Checks the date validity in formats :
	1. dd-mm-yyyy
	2. dd-mm-yy
	3. dd/mm/yyyy
	4. dd/mm/yy
*/
function valid_date($date , $range=0) 
{
	//Replace / and . with -
	$date = str_replace('/', '-', $date);
	$date = str_replace('.', '-', $date);
	
	#Check 
	$datearr = explode('-', $date);
	
	if(count($datearr) != 3)
	{
		return false;
	}
	
	list($d, $m, $y) = $datearr;
	
	#Check validity
	if($range == 1) 
	{
		#Check date format with range and validity
		if(checkdate($m , $d , $y) and strtotime("$y-$m-$d"))	#strtotime to invalidate outrange dates like 01-01-2500
			return true;
	}
	
	else 
	{
		#Check date format and validity and not range
		if(checkdate($m , $d , $y))	#strtotime to invalidate outrange dates like 01-01-2500
			return true;
	}
		
	return false;
}

/**
	Converts date to mysql friendly format
	@author Viper7
	@param date Date string in format - dd-mm-yyyy, dd-mm-yy, dd/mm/yyyy, dd/mm/yy 
	@return date in format yyyy-mm-dd
	@todo This is a duplicate of dbdate(). Check and merge/resolve
*/
function dbdate1($date) 
{
	//Convert dd/mm/yyyy to dd-mm-yyyy
	$date = str_replace('/', '-', $date);

	$datearr = explode('-', $date);
	if(count($datearr) != 3) 
	{
		return '1800-01-01';
	}

	list($d,$m,$y) = $datearr;
	if(checkdate($m, $d, $y)) { 
		if(strlen($y) == 2)
			$date = implode('-', array_reverse($datearr));
		#Return in format yyyy-mm-dd
		return date('Y-m-d', strtotime($date));
	}
	
	return '1800-01-01';
}

/**
	Converts date to mysql friendly format
	@author Prasshhant Pugalia
	@param date Date string in format - dd-mm-yyyy, dd-mm-yy, dd/mm/yyyy, dd/mm/yy 
	@return date in format yyyy-mm-dd
	@todo This is a duplicate of dbdate1(). Check and merge/resolve
*/
function dbdate($date) 
{
	/*
		0 - Today
		1 - Tomorrow
		-1 - Yesterday
		-2 - Day before yesterday and so on....
	*/
	if(is_numeric($date))
	{
		return date('Y-m-d' , time() + 86400 * intval($date));
	}
	
	//If already in valid db format then return as it is
	if(is_valid_db_date($date))
	{
		return $date;
	}

	//Convert dd/mm/yyyy to dd-mm-yyyy
	$date = str_replace('/', '-', $date);
	
	//Explode date and time parts if any
	$date = explode(' ' , $date);
	
	$date = $date[0];
	$datearr = explode('-', $date);
	if(count($datearr) != 3)
	{
		return '';
	}

	list($d , $m , $y) = $datearr;
	
	//Dont check for date validity , mysql will do that :) AMAZING!!!!
	//if(checkdate($m, $d, $y)) 
	//{ 
		if(strlen($y) == 2) 
		{
			$date = implode('-', array_reverse($datearr));
			return date('Y-m-d', strtotime($date));
		}
		else 
		{
			return implode('-', array_reverse(explode('-', $date)));
		}
	//}
	
	return '';
}

/**
	@brief
	Checks if date is valid in format yyyy-mm-dd
*/
function is_valid_db_date($date , $range=0) 
{
	//Check 
	$datearr = explode('-', $date);
	if(count($datearr) != 3) 
	{
		return false;
	}
	
	list($y, $m, $d) = $datearr;
	
	if($y < 1900)
	{
		return false;
	}
	
	#Check validity
	if($range == 1) 
	{
		//Check date format with range and validity
		if(checkdate($m , $d , $y) and strtotime("$y-$m-$d"))
		{	
			//strtotime to invalidate outrange dates like 01-01-2500
			return true;
		}
	}
	
	else 
	{
		#Check date format and validity and not range
		if(checkdate($m , $d , $y))	#strtotime to invalidate outrange dates like 01-01-2500
		{
			return true;
		}
	}
	
	return false;
}

/**
	This function is supposed to convert a date from database/iso format to display/show format
	
	Example : 2011-10-21 to 21-Oct-2011
	
	On some systems strtotime(0000-00-00) gives false and on some systems it gives -62170005200 depending on maybe processor architecture :) 64bit
	So we have to mark it as invalid date
	
	strtotime("0000-00-00 00:00:00") returns FALSE on a 32 bit system.
	strtotime("0000-00-00 00:00:00") returns -62169955200 on a 64 bit system.
	
	You are not restricted to the same date ranges when running PHP on a 64-bit machine. This is because you are using 64-bit integers instead of 32-bit integers (at least if your OS is smart enough to use 64-bit integers in a 64-bit OS)

	The following code will produce difference output in 32 and 64 bit environments.

	var_dump(strtotime('1000-01-30'));

	32-bit PHP: bool(false)
	64-bit PHP: int(-30607689600)

	This is true for php 5.2.* and 5.3

	Also, note that the anything about the year 10000 is not supported. It appears to use only the last digit in the year field. As such, the year 10000 is interpretted as the year 2000; 10086 as 2006, 13867 as 2007, etc
	
	@author Prasshhant Pugalia
	
	@param[in] string $dbdate Date in format yyyy-mm-dd
	@param[in] string $format Format in which date should be displayed
	@param[in] bool $smart Enable smart formatting. It removes years for dates of current year
	
	@return string Returns the date in the Display/Show format

*/
function showdate($dbdate , $format = '%d-%b-%Y' , $smart = 0) 
{
	static $invalid_dates;
	
	$invalid_dates = array('0000-00-00' , '0000-00-00 00:00:00' , 0);
	
	if(in_array($dbdate , $invalid_dates) or $dbdate == null)
	{
		return '';
	}
	
	//Stamp can be negative too , for dates older than 1970
	$stamp = strtotime($dbdate);
	
	if($stamp !== false)
	{
		/*
			Non zero stamp means either positive or negative
		*/
		if($smart == 1)
		{
			$day_diff = (strtotime(date("Y-m-d")) - $stamp) / (60*60*24);
		
			//If not current year
			$year_diff = date("Y") - date("Y" , $stamp);
			
			if($day_diff == 0)
			{
				return 'Today';
			}
			else if($day_diff == 1)
			{
				return 'Yesterday';
			}
			else if($day_diff == -1)
			{
				return 'Tomorrow';
			}
			else if( intval($year_diff) == 0 )
			{
				/*
					Remove the year part :)
				*/
				$format = str_replace('%Y' , '' , $format);
				$format = trim($format , '-/,');
				
				return strftime( $format , $stamp);	#This is the user viewing format
			}
		}
		
		return strftime($format , $stamp);	#This is the user viewing format
	}
	else
	{
		return $dbdate;
	}
}

function show_datetime($datetime) 
{
	$stamp = convert_datetime($datetime);
	
	if($stamp)
	{
		return strftime("%d-%b-%Y %I:%M %p" , $stamp);
	}
	else
	{
		return '';
	}
}

/**
	@brief 
	Transform a date in dbdate/iso/mysql format to user entry format for entry purposes
	Example : 2011-10-21 to 21-10-2011
	
	@author Prasshhant Pugalia
	
	@param[in] string $dbdate Date in format yyyy-mm-dd
	@param[in] string $format Entry Format of date
	
	@return Returns the date in the Entry Format
*/
function feeddate($dbdate , $format = "%d-%m-%Y") 
{
	static $invalid_dates;
	
	$invalid_dates = array('0000-00-00');
	
	if(in_array($dbdate , $invalid_dates))
	{
		return '';
	}
	
	$stamp = strtotime($dbdate);
	if($stamp)
	{
		return strftime($format , $stamp);	//This is the user typing format
	}
	else
	{
		return '';
	}
}

function convert_datetime($str) 
{
	list($date, $time) = explode(' ', $str);
	list($year, $month, $day) = explode('-', $date);
	list($hour, $minute, $second) = explode(':', $time);
	
	$timestamp = mktime($hour, $minute, $second, $month, $day, $year);
	
	if($year == 0)
	{
		return 0;
	}
	
	return $timestamp;
}

/**
	@brief 
	Transform a date in user entry format to iso format YYYY-MM-DD
	Example : 21-10-2011 to 2011-10-21
	This function takes the original format specification in the format supported by strftime/strptime
		
	@author Prasshhant Pugalia
	
	@param[in] string $dbdate Date in format yyyy-mm-dd
	@param[in] string $format Format of date in the original form , default format is %d-%m-%Y
	
	@return Returns the date in the Entry Format
*/
function iso_date($date , $format = '%d-%m-%Y')
{
	/*
		0 - Today
		1 - Tomorrow
		-1 - Yesterday
		-2 - Day before yesterday and so on....
	*/
	if(is_numeric($date))
	{
		return date('Y-m-d' , time() + 86400 * intval($date));
	}
	
	//If already in valid db format then return as it is
	if(is_valid_db_date($date))
	{
		return $date;
	}
	
	/*
		Change the separator of both date and format
	*/
	$date = str_replace('/' , '-' , $date);
	$format = str_replace('/' , '-' , $format);
	
	/*
		strptime will fail for dates older than 1970 , hence then we need to do string manipulation
	*/
	$info = strptime($date , $format);
	if(is_array($info))
	{
		$y = intval($info['tm_year']) + 1900;
		
		//Putting "%02m" so converted m to x doesnt work. Dont know why.
		$x = intval($info['tm_mon']) + 1;
		$m = sprintf("%02d", $x);
		
		$d = intval($info['tm_mday']);
		$d = sprintf("%02d", $d);
		
		$iso_date = "$y-$m-$d";
		
		return $iso_date;
	}
	else
	{
		if(in_array($format , array('%d-%m-%Y' ,'%d-%m-%y')))
		{
			$iso_date = implode('-' , array_reverse(explode('-' , $date)) );
		}
		elseif(in_array($format , array('%m-%d-%Y' , '%m-%d-%y')))
		{
			$parts = explode('-' , $date);
			$iso_date = $parts[2].'-'.$parts[0].'-'.$parts[1];
		}
		elseif(in_array($format , array('%Y-%m-%d')))
		{
			$iso_date = $date;
		}
		else
		{
			$iso_date = $date;
		}
		return $iso_date;
	}
	
	return $date;
}

function get_format_hint($format)
{
	$format = str_replace('%d' , 'dd' , $format);
	$format = str_replace('%m' , 'mm' , $format);
	$format = str_replace('%y' , 'yy' , $format);
	$format = str_replace('%Y' , 'yyyy' , $format);
	
	return $format;
}

/**
	Gives the opening and closing date of the Indian Financial Year in which the provided date belongs
	
	@author Prasshhant Pugalia
	@param date Date in format yyyy-mm-dd
	@return Array with opening and closing fiscal dates as the 1st and 2nd elements respectively
*/
function indian_fiscal_range($date)
{
	list($y , $m , $d) = explode('-' , $date);
	
	$m = intval($m);
	
	$y1 = $y2 = intval($y);
	if($m >= 4 and $m <= 12)
	{
		$y2++;
	}
	else
	{
		$y1--;
	}
	
	$date_start = "$y1-04-01";
	$date_stop = "$y2-03-31";
	
	return array($date_start , $date_stop);
}

/**
	Last date of a month of a year
	
	@param[in] $month - Integer. Default = Current Month
	@param[in] $year - Integer. Default = Current Year
	
	@return Last date of the month and year in yyyy-mm-dd format
*/
function last_day($month = '', $year = '') 
{
   if (empty($month)) 
   {
      $month = date('m');
   }
   
   if (empty($year)) 
   {
      $year = date('Y');
   }
   
   $result = strtotime("{$year}-{$month}-01");
   $result = strtotime('-1 second', strtotime('+1 month', $result));
   return date('Y-m-d', $result);
}

/**
	Calculate the difference between 2 dates in days
	@param start date string
	@param end date string
	@return end - start in days
*/
function diff_date($start , $end)
{
	//gregoriantojd(12, 25, 2010) - gregoriantojd(2, 19, 2010);
	
	$diff = (strtotime( $end ) - strtotime( $start )) / ( 60 * 60 * 24); // seconds in a day
	
	return $diff;
}

/**
	@brief
	Get all dates between 2 dates.
	
	@author Prasshhant Pugalia
	
	@param[in] string $start Start date
	@param[in] string $end End date
	@param[in] string $inclusive Boolean. If TRUE the returned array will include the start and end date
	
	@return An array of dates in format yyyy-mm-dd
*/
function dates_between($start , $end , $inclusive = false)
{
	$dates = array();
	
	//Check the parameters
	if(!is_valid_db_date($start) or  !is_valid_db_date($end) )
	{
		die("Invalid parameters for dates_between , start : $start end : $end");
	}
		
	//Move ahead 1 day and get timestamp
	$next = strtotime('+1 day' , strtotime($start));
	
	//Get timestamp of last date
	$last = strtotime($end);
	
	//Now jump 1 day at a time in a loop and collect all dates
	while($next < $last)
	{
		$dates[] = date('Y-m-d' , $next);
		$next = strtotime('+1 day' , $next);
	}
	
	#Include the limiting dates too if specified
	if($inclusive)
	{
		array_unshift($dates , $start);
		$dates[] = $end;
	}
	
	return $dates;
}

/**
	Get all dates between 2 dates.
	@author Prasshhant Pugalia
	@param m_count Start date
	@param format End date
	@return 
*/
function get_last_months($m_count = 12, $format = 'Y-m-d') {

	$months = array();
	$currentMonth = (int)date('m');
	$m_count = $currentMonth - $m_count;

	for($x = $currentMonth; $x > $m_count; $x--) {
    $months[] = date($format, mktime(0, 0, 0, $x, 1));
	}
	
	return $months;
}


/**
 * This work of Lionel SAURON (http://sauron.lionel.free.fr:80) is licensed under the
 * Creative Commons Attribution 2.0 France License.
 *
 * To view a copy of this license, visit http://creativecommons.org/licenses/by/2.0/fr/
 * or send a letter to Creative Commons, 171 Second Street, Suite 300, San Francisco, California, 94105, USA.
 */

/** 
 * Parse a time/date generated with strftime(). 
 * 
 * This function is the same as the original one defined by PHP (Linux/Unix only), 
 *  but now you can use it on Windows too. 
 *  Limitation : Only this format can be parsed %S, %M, %H, %d, %m, %Y 
 *  
 * @author Lionel SAURON 
 * @version 1.0 
 * @public 
 *  
 * @param $sDate(string)    The string to parse (e.g. returned from strftime()). 
 * @param $sFormat(string)  The format used in date  (e.g. the same as used in strftime()). 
 * @return (array)          Returns an array with the <code>$sDate</code> parsed, or <code>false</code> on error. 
 */ 
if(function_exists("strptime") == false) 
{ 
    function strptime($sDate, $sFormat) 
    { 
        $aResult = array 
        ( 
            'tm_sec'   => 0, 
            'tm_min'   => 0, 
            'tm_hour'  => 0, 
            'tm_mday'  => 1, 
            'tm_mon'   => 0, 
            'tm_year'  => 0, 
            'tm_wday'  => 0, 
            'tm_yday'  => 0, 
            'unparsed' => $sDate, 
        ); 
         
        while($sFormat != "") 
        { 
            // ===== Search a %x element, Check the static string before the %x ===== 
            $nIdxFound = strpos($sFormat, '%'); 
            if($nIdxFound === false) 
            { 
                 
                // There is no more format. Check the last static string. 
                $aResult['unparsed'] = ($sFormat == $sDate) ? "" : $sDate; 
                break; 
            } 
             
            $sFormatBefore = substr($sFormat, 0, $nIdxFound); 
            $sDateBefore   = substr($sDate,   0, $nIdxFound); 
             
            if($sFormatBefore != $sDateBefore) break; 
             
            // ===== Read the value of the %x found ===== 
            $sFormat = substr($sFormat, $nIdxFound); 
            $sDate   = substr($sDate,   $nIdxFound); 
             
            $aResult['unparsed'] = $sDate; 
             
            $sFormatCurrent = substr($sFormat, 0, 2); 
            $sFormatAfter   = substr($sFormat, 2); 
             
            $nValue = -1; 
            $sDateAfter = ""; 
             
            switch($sFormatCurrent) 
            { 
                case '%S': // Seconds after the minute (0-59) 
                     
                    sscanf($sDate, "%2d%[^\\n]", $nValue, $sDateAfter); 
                     
                    if(($nValue < 0) || ($nValue > 59)) return false; 
                     
                    $aResult['tm_sec']  = $nValue; 
                    break; 
                 
                // ---------- 
                case '%M': // Minutes after the hour (0-59) 
                    sscanf($sDate, "%2d%[^\\n]", $nValue, $sDateAfter); 
                     
                    if(($nValue < 0) || ($nValue > 59)) return false; 
                 
                    $aResult['tm_min']  = $nValue; 
                    break; 
                 
                // ---------- 
                case '%H': // Hour since midnight (0-23) 
                    sscanf($sDate, "%2d%[^\\n]", $nValue, $sDateAfter); 
                     
                    if(($nValue < 0) || ($nValue > 23)) return false; 
                 
                    $aResult['tm_hour']  = $nValue; 
                    break; 
                 
                // ---------- 
                case '%d': // Day of the month (1-31) 
                    sscanf($sDate, "%2d%[^\\n]", $nValue, $sDateAfter); 
                     
                    if(($nValue < 1) || ($nValue > 31)) return false; 
                 
                    $aResult['tm_mday']  = $nValue; 
                    break; 
                 
                // ---------- 
                case '%m': // Months since January (0-11) 
                    sscanf($sDate, "%2d%[^\\n]", $nValue, $sDateAfter); 
                     
                    if(($nValue < 1) || ($nValue > 12)) return false; 
                 
                    $aResult['tm_mon']  = ($nValue - 1); 
                    break; 
                 
                // ---------- 
                case '%Y': // Years since 1900 
                    sscanf($sDate, "%4d%[^\\n]", $nValue, $sDateAfter); 
                     
                    if($nValue < 1900) return false; 
                 
                    $aResult['tm_year']  = ($nValue - 1900); 
                    break; 
                 
                // ---------- 
                default: 
                    break 2; // Break Switch and while 
                 
            } // END of case format 
             
            // ===== Next please ===== 
            $sFormat = $sFormatAfter; 
            $sDate   = $sDateAfter; 
             
            $aResult['unparsed'] = $sDate; 
             
        } // END of while($sFormat != "") 
         
        // ===== Create the other value of the result array ===== 
        $nParsedDateTimestamp = mktime($aResult['tm_hour'], $aResult['tm_min'], $aResult['tm_sec'], 
                                $aResult['tm_mon'] + 1, $aResult['tm_mday'], $aResult['tm_year'] + 1900); 
         
        // Before PHP 5.1 return -1 when error 
        if(($nParsedDateTimestamp === false) 
        ||($nParsedDateTimestamp === -1)) return false; 
         
        $aResult['tm_wday'] = (int) strftime("%w", $nParsedDateTimestamp); // Days since Sunday (0-6) 
        $aResult['tm_yday'] = (strftime("%j", $nParsedDateTimestamp) - 1); // Days since January 1 (0-365) 

        return $aResult; 
    } // END of function 
     
} // END of if(function_exists("strptime") == false) 


class Date
{
	/**
		@brief
		Converts a word to a date
		
		@details
		Example -1d = previous date , +5d/5d = 5 days after , 0 = current date , today = currentdate 
	*/
	public static function word_to_date( $word )
	{
		//strtotime expressions
		$quick_formats = array(
			'today' => 'today' ,
			'tomorrow' => 'tomorrow' ,
			'yesterday' => 'yesterday' ,
			'previous_month_start' => 'first day of previous month',
			'previous_month_end' => 'last day of previous month' ,
			'previous_week_monday' => 'monday previous week' ,
			'previous_week_tuesday' => 'tuesday previous week' ,
		);
		
		$keys = array_keys($quick_formats);
		
		if(in_array($word , $keys))
		{
			$term = $quick_formats[$word];
		}
		
		// 1 2 -1 -2 0 , man dont use is_int , things are coming in as string
		else if( is_numeric($word) )
		{
			$term = $word . ' day';
		}
		
		//something else , directly please
		else
		{
			$term = $word;
		}
		
		$date = date('Y-m-d' , strtotime($term));

		return $date;
	}
	
	/**
		@brief
		Check if a word is a range word or not
	*/
	public static function is_range_word($word)
	{
		$range_words = array(
			'last_month' ,
			'previous_month' ,
			'current_month' ,
			'this_month' ,
		);
		
		if(in_array($word , $range_words))
		{
			return true;
		}
		
		return false;
	}
	
	/**
		@brief
		Take a range word as input and give an array of 2 dates of that range.
	*/
	public static function range_to_date($word)
	{
		$range_terms = array(
			
			'last_month' => array(
				'first day of previous month' , 
				'last day of previous month'
			) ,
			
			'previous_month' => array(
				'first day of previous month' , 
				'last day of previous month'
			) ,
			
			'current_month' => array(
				'first day of this month' , 
				'last day of this month'
			) ,
			
			'this_month' => array(
				'first day of this month' , 
				'last day of this month'
			) ,
		);
		
		$range_words = array_keys($range_terms);
		
		//valid date range number
		if(in_array($word , $range_words))
		{
			$dates = array();
			
			foreach($range_terms[$word] as $t)
			{
				$dates[] = date('Y-m-d' , strtotime($t) );
			}
			
			return $dates;
		}
		
		return false;
	}
}

/** End of Date Helper */
