<?php
/**
	Set memory limit
*/

//ini_set('memory_limit' , '8M');

//START TIME OF THE SCRIPT
$start_time = microtime(true);

//PATH TO THE FRAMEWORK
$framework_folder = "../framework/";

//PATH TO APPLICATION FOLDER 
$application_folder = "../app/";	


/*
	Get some paths to be used across (since htaccess make path different)
*/

//Store the index page , for use later on
define('INDEX_PAGE' , __FILE__ );

//File name of index script , i.e. index.php
define('SELF' , pathinfo(__FILE__, PATHINFO_BASENAME));

//Directory path of index file
define('FCPATH' , str_replace(SELF, '', __FILE__));

//HOMEPATH of application instance , directory of index.php
define('HOMEPATH' , pathinfo(__FILE__, PATHINFO_DIRNAME));


//GET THE CONFIGURATION FILE
require_once(HOMEPATH.'/config.php');


/*
	Its important to have 
	pathinfo(__FILE__ , PATHINFO_DIRNAME)."/../framework/"
	
	so that when running a controller from CLI and other directory , exact paths are available :)
	just having ../framework would create problem
*/


//BASE PATH TO FRAMEWORK DIRECTORY
define('BASEPATH' , realpath( HOMEPATH . '/' . $framework_folder ).'/');

//APPLICATION PATH TO APPLICATION DIRECTORY
define('APPPATH' , realpath( HOMEPATH . '/' . $application_folder ).'/');

/*
|---------------------------------------------------------------
| LOAD THE BOOT STRAPPER
|---------------------------------------------------------------
|
| And away we go...
|
*/
require_once BASEPATH.'base/Viraat.php';
