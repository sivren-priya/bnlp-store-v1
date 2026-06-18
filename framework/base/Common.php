<?php
/**
	Viraat Form Framework
*/

/**
* Determines if the current version of PHP is greater then the supplied value
*
* Since there are a few places where we conditionally test for PHP > 5
* we'll set a static variable.
*
* @access	public
* @param	string
* @return	bool
*/
function is_php($version = '5.0.0')
{
	static $_is_php;
	$version = (string)$version;
	
	if ( ! isset($_is_php[$version]))
	{
		$_is_php[$version] = (version_compare(PHP_VERSION, $version) < 0) ? FALSE : TRUE;
	}

	return $_is_php[$version];
}

//FUNCTION TO LOAD A CLASS , IF ALREADY LOADED THEN RETURN THE PREVIOUS VARIABLE
function load_class($library , $instantiate = TRUE , $params = null)
{
	//ARRAY TO HOLD LOADED OBJECTS
	static $objects = array();
	
	global $BM;
	if(is_object($BM) and $instantiate == true)
	{
		$t = microtime(true);
		$BM->start("load_class_{$library}_{$t}");
	}
	
	$map = strtolower($library);
	
	//CLASS ALREADY INITIALISED ? RETURN THE PREVIOUS VARIABLE
	if ( isset($objects[$map]) )
	{
		if(is_object($BM))
		{
			$t = microtime(true);
			$BM->stop("load_class_{$library}_{$t}");
		}
		return $objects[$map];
	}

	$possible_paths = array(
		APPPATH.'lib/'.$library.EXT ,
		APPPATH.'lib/'.ucfirst($library).EXT ,
		
		BASEPATH.'lib/'.$library.EXT ,
		BASEPATH.'lib/'.ucfirst($library).EXT ,
		
		BASEPATH.'lib/VT_'.$library.EXT
	);
	
	foreach($possible_paths as $p)
	{
		if(file_exists($p))
		{
			$path = $p;
			break;
		}
	}
	if(!strlen($path))
	{
		die("Unable to load class $library");
	}
	
	require_once($path);
	
	//INSTANTIATION OF THIS CLASS
	if($instantiate == false)
	{
		//$objects[$class] = true; //SET TO TRUE SO THAT NEXT TIME DOESNT INCLUDE THE SAME FILE
		//return $objects[$class];
		
		return true;
	}
	
	$class = end(explode('/' , $library));
	
	if( !class_exists($class) and class_exists('VT_'.$class) ) 
	{
		$class = 'VT_'.$class;
	}
	
	$objects[$map] = new $class( $params );
	
	if(is_object($BM))
	{
		$t = microtime(true);
		$BM->stop("load_class_{$library}_{$t}");
	}
	
	return $objects[$map];
}

function load_helper( $helpers )
{
	//ARRAY TO HOLD LOADED OBJECTS
	static $loaded = array();
	$helpers = is_array($helpers) ? $helpers : array($helpers);
	
	foreach($helpers as $helper)
	{
		$helper = strtolower($helper);
		
		$possible_paths = array(
			APPPATH.'helpers/'.$helper.'_helper'.EXT ,
			APPPATH.'helpers/'.ucfirst($helper).'_helper'.EXT ,
			
			APPPATH.'helpers/'.$helper.EXT ,
			APPPATH.'helpers/'.ucfirst($helper).EXT ,
			
			
			BASEPATH.'helpers/'.$helper.'_helper'.EXT ,
			BASEPATH.'helpers/'.ucfirst($helper).'_helper'.EXT ,
			
			BASEPATH.'helpers/'.$helper.EXT ,
			BASEPATH.'helpers/'.ucfirst($helper).EXT ,
		);
		
		foreach($possible_paths as $p)
		{
			if(file_exists($p))
			{
				$path = $p;
				break;
			}
		}
		
		if(!strlen($path))
		{
			//die("Unable to load helper $helper. No path found");
			throw new Exception("Unable to load helper $helper. No path found");
		}
		
		require_once($path);
		$loaded[] = strtolower($helper);
	}
	
	return true;
}

/**
	@brief
	Loads the main config.php file
	
	@details
	First load the app/config and then load the base/config
	If some parameter is present in app/config overrides base/config
	
	@author Prasshhant Pugalia
	@return	array
*/
function get_config()
{
	$c = array();
	
	if ( file_exists(APPPATH.'config/config.php') )
	{
		require(APPPATH.'config/config.php');
		//exit('The configuration file '.APPPATH.'config/config.php does not exist.');
	}
	
	if ( isset($config) and  is_array($config))
	{
		$c = $config;
		//exit('Your config file does not appear to be formatted correctly.');
	}
	
	//Remove the current config
	unset($config);
	
	if ( file_exists(BASEPATH.'config/config.php') )
	{
		require(BASEPATH.'config/config.php');
		//exit('The configuration file '.APPPATH.'config/config.php does not exist.');
	}
	
	if ( isset($config) and  is_array($config))
	{
		foreach($config as $key => $value)
		{
			if(! isset($c[$key]))
			{
				$c[$key] = $value;
			}
		}
		//exit('Your config file does not appear to be formatted correctly.');
	}
	
	unset($config);
	
	return $c;
}

/**
* Gets a config item
*
* @access	public
* @return	mixed
*/
function config_item($item)
{
	static $config = false;
	
	if($config == false)
	{
		$config = get_config();
	}
	
	$value = $config[$item];
	
	//$value = get_option($item , $value);

	return $value;
}

/**
* Error Logging Interface
*
* We use this as a simple mechanism to access the logging
* class and send messages to be logged.
*
* @access	public
* @return	void
*/
function log_message($level = 'error', $message, $php_error = FALSE)
{
	static $_log;

	if (config_item('log_threshold') == 0)
	{
		return;
	}

	$_log =& load_class('Log');
	
	return $_log->write_log($level, $message, $php_error);
}

/**
 * Tests for file writability
 *
 * is_writable() returns TRUE on Windows servers when you really can't write to
 * the file, based on the read-only attribute.  is_writable() is also unreliable
 * on Unix servers if safe_mode is on.
 *
 * @access	private
 * @return	void
 */
function is_really_writable($file)
{
	// If we're on a Unix server with safe_mode off we call is_writable
	if (DIRECTORY_SEPARATOR == '/' AND @ini_get("safe_mode") == FALSE)
	{
		return is_writable($file);
	}

	// For windows servers and safe_mode "on" installations we'll actually
	// write a file then read it.  Bah...
	if (is_dir($file))
	{
		$file = rtrim($file, '/').'/'.md5(mt_rand(1,100).mt_rand(1,100));

		if (($fp = @fopen($file, FOPEN_WRITE_CREATE)) === FALSE)
		{
			return FALSE;
		}

		fclose($fp);
		@chmod($file, DIR_WRITE_MODE);
		@unlink($file);
		return TRUE;
	}
	elseif ( ! is_file($file) OR ($fp = @fopen($file, FOPEN_WRITE_CREATE)) === FALSE)
	{
		return FALSE;
	}

	fclose($fp);
	return TRUE;
}

/**
	@brief
	Assert handler
	
	@details
	Abe malum nahi tereko what this is for ?
	
	@author Prasshhant Pugalia
*/
// Create a handler function
function my_assert_handler($file, $line, $code)
{
    echo "<hr>Assertion Failed:
        File '$file'<br />
        Line '$line'<br />
        Code '$code'<br /><hr />";
}

// Set up the callback
assert_options(ASSERT_CALLBACK, 'my_assert_handler');

