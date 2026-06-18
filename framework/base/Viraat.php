<?php

//File name of index script , i.e. index.php
define('SELF' , pathinfo( INDEX_PAGE , PATHINFO_BASENAME));

//Directory path of index file /var/www/something/ins/
define('FCPATH' , str_replace(SELF , '' , INDEX_PAGE ));

//initially remove all errors
error_reporting(~E_ALL & ~E_STRICT);

/**
	Define the Database host please :D
	Is this the right place for this ??	
*/

if(!defined('DB_HOST'))
{
	define('DB_HOST' , 'localhost');
}

/*
	Set the display of errors
*/
if (ini_get('display_errors') != 1)
{
	ini_set('display_errors', 1);
}

define('EXT' , '.php');

require( BASEPATH . 'base/Base.php');
require( BASEPATH . 'base/Common.php');

load_helper('option');

/*
 *---------------------------------------------------------------
 * APPLICATION ENVIRONMENT
 *---------------------------------------------------------------
 *
 * You can load different configurations depending on your
 * current environment. Setting the environment also influences
 * things like logging and error reporting.
 *
 * This can be set to anything, but default usage is:
 *
 *     development
 *     testing
 *     production
 *
 * NOTE: If you change these, also change the error_reporting() code below
 *
 */

if(!defined('ENVIRONMENT'))
{
	define('ENVIRONMENT' , get_option('environment' , 'production'));
}

/*
 *---------------------------------------------------------------
 * ERROR REPORTING
 *---------------------------------------------------------------
 *
 * Different environments will require different levels of error reporting.
 * By default development will show errors but testing and live will hide them.
 */

//E_DEPRECATED came only 5.3 onwards, on a 5.2 system it will make whole expression of error_reporting evaluate to true
//if((floatval(phpversion()) + 0.1) >= 5.3)

if(!defined(E_DEPRECATED))
{
	define(E_DEPRECATED , 0);
}

switch (ENVIRONMENT)
{
	/*
		1. Report Error Queries as session messages
		2. Enable profiler
	*/
	case 'development':
		//error_reporting(~E_NOTICE & ~E_STRICT );
		error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_STRICT);
		break;
	
	/*
		1. Report Error Queries as session messages
	*/
	case 'testing':
		error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_STRICT & ~E_DEPRECATED);
		break;
	
	/*
		Nothing to report , only show UI messages
		apc potential cache slam warnings in dynamic js pages causing problem
	*/
	case 'production':
		error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);
		break;
	
	/*
		Something wrong with environment
	*/
	default:
		exit('The application environment is not set correctly.');
}

//Load some important helpers :)
load_helper( array('option' , 'string' , 'url') );

/**
	Define the php , CHARSET and ENCODING for the application , this is not the mysql encoding
	Used in functions like htmlentities
	Taken from options table
	default should be UTF-8
*/
if(!defined('CHARSET'))
{
	define('CHARSET' , get_option('php_encoding' , 'UTF-8' ) );
}


/**
	Check ip authentication
	If ip authentication is enabled then load the Ip_authentication class the verify if REMOTE_ADDR is in the list of 'allowed'
	if not , then die with error message
*/
if(get_option('enable_ip_authentication') == 1)
{
	$IPAUTH = load_class('Ip_authentication');
	
	$ip = $_SERVER['REMOTE_ADDR'];
	
	if(!$IPAUTH->is_ip_allowed($ip))
	{
		die("Your ip address $ip is not allowed. Please contact administrator.");
	}
}

/**
	Force ssl if needed
	If SSL is enabled in options table then force ssl , either redirect to https://
*/
if(SSL === true or get_option('force_ssl'))
{
	force_ssl();
}

/*
 * ------------------------------------------------------
 *  Load the "constants" configuration file
 * ------------------------------------------------------
 */
if (defined('ENVIRONMENT') AND file_exists(APPPATH.'config/'.ENVIRONMENT.'/constants'.EXT))
{
	require(APPPATH.'config/'.ENVIRONMENT.'/constants'.EXT);
}
else if(file_exists(APPPATH.'config/constants'.EXT))
{
	require(APPPATH.'config/constants'.EXT);
}

//disable magic quotes if php < 5.3
if ( ! is_php('5.3'))
{
	@set_magic_quotes_runtime(0); // Kill magic quotes
}

//Few additional classes to load
$BM = load_class('Benchmark');
$DB = load_class('Database');

$BM->mark('total_execution_time_start');
$BM->mark('loading_time_base_classes_start');

$BM->start('hooker');
$EXT = load_class('Hooks');

$EXT->_call_hook('pre_system');

$BM->stop('hooker');

//SET LOCALE
if(config_item('locale'))
{
	$BM->start('setlocale');
	setlocale( LC_ALL , non_empty(get_option('locale') , config_item('locale')));
	$BM->stop('setlocale');
}

/*
//Set Error Reporting
if(config_item('error_reporting'))
{
	$BM->start('error_reporting');
	error_reporting(config_item('error_reporting'));
	$BM->stop('error_reporting');
}
*/

//Set Timezone of application
date_default_timezone_set( non_empty(get_option('time_zone') , config_item('time_zone') , '') );

//Set timezone of database too!!
$DB->set_time_zone();

//Remove all globals
//unregister_GLOBALS();

//Start Session
if(config_item('session_type') == 'database')
{
	//Database based session
	load_class('Mysql_session');
}
else
{
	//File based session
	session_start();
}

//Load some classes
$uri = load_class('Uri');
$access = load_class('Access');


//Load controller , form classes but dont instantiate , basically require_once :)
load_class('Controller' , false);
load_class('Model' , false);
load_class('form/Form' , false);
//load_class('form/composite_viewer' , false);


$class = $uri->get_class();
$method = $uri->get_method();
$segments = $uri->get_segments();

$class = (strlen($class) > 0) ? $class : 'page';
$method = (strlen($method) > 0) ? $method : 'index';

/**
	Check RBAC permissions here class > method , is it allowed by current user ?
*/

load_helper( array('url' , 'access' , 'session' , 'utils') );

//CHECK LOGIN STATUS
if(! $access->is_logged())
{
	//also check user_agent signature from session variable
	if(!in_array($class , config_item('no_auth_controllers')))
	{
		//Redirect if browser and NOT console
		if(!defined('STDIN'))
		{
			$url = current_url();
			$url = urlencode($url);
			
			//Redirect only for non ajax requests
			if(!is_ajax_request())
			{
				if( $access->first_level_passed )
				{
					redirect( site_url("authentication/google_authentication?redirect=$url") );
				}
	
				//If login rejected at level 0 , then we first need basic authentication
				if($access->get_login_level() == 0)
				{
					redirect( site_url("authentication/login?redirect=$url") );
				}
				
				//If login rejected at level 1 , then we need 2nd factor
				if($access->get_login_level() == 1)
				{
					redirect( site_url("authentication/second_factor?redirect=$url") );
				}
			}
			else
			{
				/*
					What to do for ajax requests , echo LOGIN , javascript will handle this via ajaxSuccess global handler
				*/
				die("LOGIN");
			}
		}
		
		//Show error message in console
		else
		{
			echo "Login required";
		}
	}
}

$BM->start('call_hook_pre_controller');
$EXT->_call_hook('pre_controller');
$BM->stop('call_hook_pre_controller');

//Require the multi class file if any
//CHECK IF A STANDARD CONTROLLER - I.E. IN std FOLDER
if(file_exists(APPPATH."controllers/multi_class.php"))
{
	$BM->start('require_once_multi_class');
	require_once(APPPATH."controllers/multi_class.php");
	$BM->stop('require_once_multi_class');
	
	if(function_exists('create_class'))
	{
		create_class($class);
	}
}

//If class has not been already defined then get the necessary file
if( !class_exists($class) )
{
	/*
		Its time to load the class file
		1. Then check in app controllers. 
		2. First check in the std folder
	*/
	
	$paths = array(
		APPPATH."controllers/$class.php" ,
		BASEPATH."std/$class.php" ,
		BASEPATH."std/vt_$class.php" ,
	);
	
	foreach($paths as $path)
	{
		if(file_exists($path))
		{
			$class_file = $path;
			
			//if vt version was found ,then we need to change the class name
			$class = pathinfo($path , PATHINFO_FILENAME);
			break;
		}
	}
	
	if($class_file == '')
	{
		die("File for $class class not found.");
	}
	/*
	//LOAD FROM controllers FOLDER
	if(file_exists())
	{
		$class_file = APPPATH."controllers/$class.php";
	}
	//CHECK IF A STANDARD CONTROLLER - I.E. IN std FOLDER
	else if())
	{
		$class_file = BASEPATH."std/$class.php";
	}
	else
	{
		die("$class class not found");
	}
	*/
	
	$BM->start('require_once_class_file');
	require_once($class_file);
	$BM->stop('require_once_class_file');
}

// Set a mark point for benchmarking
//$BM->mark('loading_time_base_classes_end');

// Mark a start point so we can benchmark the controller
//$BM->mark('controller_execution_time_( '.$class.' / '.$method.' )_start');

$BM->start('controller_object_creation');
//Create object of this module
$ob = new $class();

$BM->stop('controller_object_creation');

//Call the method and send parameters too
call_user_func_array(array(&$ob, $method), array_slice($uri->get_segments(), 2));

$BM->mark('controller_execution_time_( '.$class.' / '.$method.' )_end');

//$BM->stop('total_execution');

//Post Controller Hook
$EXT->_call_hook('post_controller');

$ob->output->_display();

//Post system hook
$EXT->_call_hook('post_system');


//Also save this line in database for automatic langauge pack generation :)
if(config_item('record_label') == 1)
{
	if($db == false)
	{
		$db = load_class('Database');
	}
	$lang = load_class('Language');
	
	$words = $lang->get_translated();
	
	$q = "INSERT IGNORE INTO vt_labels(name) VALUES ('".implode("'),('" , $words)."')";
	
	//Insert ignoring if already exists
	$db->query($q);
}


//CLose the database here

session_write_close();
//Finish
