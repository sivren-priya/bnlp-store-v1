<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Viraat
 *
 * An database application development framework for PHP 5.0 or newer
 *
 * @package		Viraat
 * @author		Omikrosys Dev Team
 * @copyright	Copyright (c) 2009 - 2010, Omikrosys.
 * @license		http://www.omikrosys.com/viraat/license.html
 * @link		http://www.omikrosys.com
 * @since		Version 1.0
 * @filesource
 */

// ------------------------------------------------------------------------

/**
 * Language Class
 *
 * @package		Viraat
 * @subpackage	Libraries
 * @category	Language
 * @author		Omikrosys Dev Team
 * @link		http://www.omikrosys.com/
 */
class VT_Language 
{
	private $language = array();
	private $is_loaded = array();

	private $translated = array();

	/**
	 * Constructor
	 *
	 * @access	public
	 */
	function __construct()
	{
		log_message('debug', "Language Class Initialized");
		
		//Languages to autoload
		$this->autoloader();
	}

	// --------------------------------------------------------------------

	/**
	 * Load a language file
	 *
	 * @access	public
	 * @param	mixed	the name of the language file to be loaded. Can be an array
	 * @param	string	the language (english, etc.)
	 * @return	mixed
	 */
	function load($langfile = '', $idiom = '', $return = FALSE)
	{
		//Language File Name
		$langfile = $langfile.'_lang.php';
		if (in_array($langfile, $this->is_loaded, TRUE))
		{
			return true;
		}

		// Determine where the language file is and load it
		if (file_exists(APPPATH.'language/'.$idiom.'/'.$langfile))
		{
			include(APPPATH.'language/'.$idiom.'/'.$langfile);
		}
		else
		{
			if (file_exists(BASEPATH.'language/'.$idiom.'/'.$langfile))
			{
				include(BASEPATH.'language/'.$idiom.'/'.$langfile);
			}
			else
			{
				log_message('error' , 'Unable to load the requested language file: language/'.$idiom.'/'.$langfile);
			}
		}

		if ( ! isset($lang))
		{
			log_message('error', 'Language file contains no data: language/'.$idiom.'/'.$langfile);
			return false;
		}

		if ($return == TRUE)
		{
			return $lang;
		}

		$this->is_loaded[] = $langfile;
		$this->language = array_merge($this->language, $lang);
		unset($lang);

		log_message('debug', 'Language file loaded: language/'.$idiom.'/'.$langfile);
		return TRUE;
	}

	// --------------------------------------------------------------------

	/**
	 * Fetch a single line of text from the language array
	 *
	 * @access	public
	 * @param	string	$line 	the language line
	 * @return	string
	 */
	function line($line = '')
	{
		if($line == '')
		{
			return $line;
		}
		
		$this->translated[] = $line;
		
		/*
			First check for direct phrase
		*/
		$test_index = array($line , strtolower($line) , ucfirst($line) , ucwords($line));
		foreach($test_index as $ti)
		{
			if(isset($this->language[$ti]))
			{
				return $this->language[$ti];
			}
		}
		
		/*
			Now check partwise and rejoin :)
		*/
		
		
		return $line;
	}
	
	function autoloader()
	{
		include(APPPATH.'config/autoload.php');
		
		if ( ! isset($autoload))
		{
			return FALSE;
		}
		
		foreach($autoload['language'] as $file)
		{
			//Autoload languages
			$this->load($file);
		}
	}
	
	/**
		Get all words whose translation was requested till now. :)
		This is used in record labels :)
	*/
	function get_translated()
	{
		return $this->translated;
	}
}
// END Language Class

/* End of file Language.php */
/* Location: ./system/libraries/Language.php */
