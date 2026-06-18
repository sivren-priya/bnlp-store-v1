<?php

//error_reporting(~E_WARNING & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);
error_reporting(~E_WARNING & ~E_NOTICE & ~E_STRICT);

if($argv[1] == "cronjob")
{
    define('ENVIRONMENT', 'production');

    
    define('BASEURL', "https://{$_SERVER['HTTP_HOST']}/loan/ins/");
    define('EXTERNAL', "https://{$_SERVER['HTTP_HOST']}/loan/app/");

    //DEFINE DATABASE PARAMETERS
    define('DB_USERNAME' , 'root');
    define('DB_PASSWORD' , 'knapsack-scathe-surcease');
    define('DB_NAME' , 'sivren_db');
    define('CHARSET' , 'UTF-8');
}

//SETTINGS FOR LOCALHOST
if($_SERVER['HTTP_HOST'] == 'localhost' or stristr($_SERVER['HTTP_HOST'] , '192.168') or defined('STDIN') )
{
	
	define('ENVIRONMENT', 'testing');
	
	//BASE URL : http://www.example.com/
	define('BASEURL', "http://{$_SERVER['HTTP_HOST']}/bnlp-store/loan/ins/");
	define('EXTERNAL', "http://{$_SERVER['HTTP_HOST']}/bnlp-store/loan/app/");
	
	//DEFINE DATABASE PARAMETERS
	define('DB_USERNAME' , 'root');
	define('DB_PASSWORD' , '');
	define('DB_NAME' , 'chopnow_sgloanapp');
	define('CHARSET' , 'UTF-8');
}
//SETTINGS FOR SERVER
else
{
	//define('ENVIRONMENT', 'testing');
	define('ENVIRONMENT', 'production');
	
	define('BASEURL', "http://{$_SERVER['HTTP_HOST']}/bnlp-store/loan/ins/");
	define('EXTERNAL', "http://{$_SERVER['HTTP_HOST']}/bnlp-store/loan/app/");
	
	//DEFINE DATABASE PARAMETERS
	define('DB_USERNAME' , 'root');
	define('DB_PASSWORD' , 'password');
	define('DB_NAME' , 'bnlp_store_db');
	define('CHARSET' , 'UTF-8');
}

/**
	NAME OF SYSTEM
*/
define('SYSTEM' , 'Chef');
//define('SYSTEM' , 'app');
