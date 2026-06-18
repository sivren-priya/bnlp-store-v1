<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Viraat
 *
 * An open source application development framework for PHP 5.1.6 or newer
 *
 * @package		Viraat
 * @author		Omikron development Team
 * @copyright	Copyright (c) 2008 - 2012, Omikron Technologies.
 * @license		http://omikron.in/viraat/license.html
 * @link		http://omikron.in
 * @since		Version 1.0
 * @filesource
 */

// ------------------------------------------------------------------------

/**
 * Logging Class
 *
 * @package		Viraat
 * @subpackage	Libraries
 * @category	Logging
 * @author		ExpressionEngine Dev Team
 * @link		http://omikron.in/
 */

class VT_Log 
{
	protected $_log_path;
	protected $_threshold	= 1;
	protected $_date_fmt	= 'd/M/Y h:i:s P';
	protected $_enabled	= TRUE;
	protected $_levels	= array('ERROR' => '1', 'DEBUG' => '2',  'INFO' => '3', 'ALL' => '4');

	/**
	 * Constructor
	 */
	public function __construct()
	{
		$config =& get_config();

		$log_path = ($config['log_path'] != '') ? $config['log_path'] : APPPATH.'logs/';
		
		/*
			Strip and add slash to log_path
		*/
		
		$this->_log_path = $log_path = rtrim( $log_path , '/' ).'/';
		
		if ( ! is_dir( $log_path ) OR ! is_really_writable( $log_path ))
		{
			$this->_enabled = FALSE;
		}

		if (is_numeric($config['log_threshold']))
		{
			$this->_threshold = $config['log_threshold'];
		}

		if ($config['log_date_format'] != '')
		{
			$this->_date_fmt = $config['log_date_format'];
		}
	}

	// --------------------------------------------------------------------

	/**
	 * Write Log File
	 *
	 * Generally this function will be called using the global log_message() function
	 *
	 * @param	string	the error level
	 * @param	string	the error message
	 * @param	bool	whether the error is a native PHP error
	 * @return	bool
	 */
	public function write_log($level = 'error', $msg, $php_error = FALSE)
	{
		//Logging is not enabled in config
		if ($this->_enabled === FALSE)
		{
			$this->set_error('Logging is disabled');
			return FALSE;
		}
		
		$level = strtoupper($level);
		
		//Logging level is not adequate
		if ( ! isset($this->_levels[$level]) OR ($this->_levels[$level] > $this->_threshold))
		{
			$this->set_error('Level or threshold is incorrect');
			return FALSE;
		}

		$filepath = $this->_log_path.'log-'.date('Y-m-d').EXT;
		$message  = '';

		if ( ! file_exists($filepath))
		{
			$message .= "<"."?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed'); ?".">\n\n";
		}

		if ( ! $fp = @fopen($filepath, FOPEN_WRITE_CREATE))
		{
			$this->set_error('FOPEN_WRITE_CREATE not defined');
			return FALSE;
		}

		$message .= $level.' '.(($level == 'INFO') ? ' -' : '-').' '.date($this->_date_fmt). ' --> '.$msg."\n";

		flock($fp, LOCK_EX);
		fwrite($fp, $message);
		flock($fp, LOCK_UN);
		fclose($fp);

		@chmod($filepath, FILE_WRITE_MODE);
		
		return TRUE;
	}
	
	/**
		Set the error faced while writing the log file
	*/
	function set_error($message)
	{
		$this->error_message = $message;
	}
	
	function get_error()
	{
		return $this->error_message;
	}

}
// END Log Class

/* End of file Log.php */
/* Location: ./system/libraries/Log.php */