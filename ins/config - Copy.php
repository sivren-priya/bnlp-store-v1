<?php

//error_reporting(~E_WARNING & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);
error_reporting(~E_WARNING & ~E_NOTICE & ~E_STRICT);

if($argv[1] == "cronjob")
{
    define('ENVIRONMENT', 'production');

    
    define('BASEURL', "http://{$_SERVER['HTTP_HOST']}/loan/ins/");
    define('EXTERNAL', "http://{$_SERVER['HTTP_HOST']}/loan/app/");

    //DEFINE DATABASE PARAMETERS
    define('DB_USERNAME' , 'root');
    define('DB_PASSWORD' , 'knapsack-scathe-surcease');
    define('DB_NAME' , 'sivren_db');
    define('CHARSET' , 'UTF-8');
}

//SETTINGS FOR LOCALHOST
if($_SERVER['HTTP_HOST'] == 'localhost' or stristr($_SERVER['HTTP_HOST'] , '192.168') or defined('STDIN') )
{
	/*
	define('ENVIRONMENT', 'testing');
	
	//BASE URL : http://www.example.com/
	define('BASEURL', "http://{$_SERVER['HTTP_HOST']}/sg-loanapp/loan/ins/");
	define('EXTERNAL', "http://{$_SERVER['HTTP_HOST']}/sg-loanapp/loan/app/");
	
	//DEFINE DATABASE PARAMETERS
	define('DB_USERNAME' , 'root');
	define('DB_PASSWORD' , 'root');
	define('DB_NAME' , 'projects_loan_skm');
	define('CHARSET' , 'UTF-8');
	*/
	define('ENVIRONMENT', 'testing');
	
	//BASE URL : http://www.example.com/
	define('BASEURL', "http://localhost:8082/sivren/sg_loanapp/ins/");
	define('EXTERNAL', "http://localhost:8082/sivren/sg_loanapp/app/");
	
	//DEFINE DATABASE PARAMETERS
	define('DB_USERNAME' , 'root');
	define('DB_PASSWORD' , '');
	define('DB_NAME' , 'sivren_sivrendb3');
	define('CHARSET' , 'UTF-8');
	
}
//SETTINGS FOR SERVER
else
{
	//define('ENVIRONMENT', 'testing');
	define('ENVIRONMENT', 'production');
	
	define('BASEURL', "http://{$_SERVER['HTTP_HOST']}/loanapp/loan/ins/");
	define('EXTERNAL', "http://{$_SERVER['HTTP_HOST']}/loanapp/loan/app/");
	
	//DEFINE DATABASE PARAMETERS
	define('DB_USERNAME' , 'root');
	define('DB_PASSWORD' , '');
	define('DB_NAME' , 'sivren_db');
	define('CHARSET' , 'UTF-8');
}

/**
	NAME OF SYSTEM
*/
define('SYSTEM' , 'Chef');
//define('SYSTEM' , 'app');
