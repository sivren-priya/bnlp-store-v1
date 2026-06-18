/*
	Echo locale data from php localeconv function
*/
<?php
/*
	Locale data , to be used in varios javascript functions related to date , numeric , currency fields etc
*/
$locale_data = localeconv();

$parts = array(
	'mon_grouping' => $locale_data['mon_grouping'][1] ,
	'decimal_point' => $locale_data['decimal_point'] ,
	'thousands_sep' => $locale_data['thousands_sep'] ,
);

echo "var locale_data = ".json_encode($parts)."; \n";

/*
	Configuration array
*/

$uri = load_class('Uri');

//Get the input format from global options
$c_format = get_option('date_input_format' , '%d-%m-%Y');
$format = get_format_hint($c_format);
$jquery_format = str_replace('yy' , 'y' , $format);

$config = array(
	'base_url' => config_item('base_url') ,
	'index_page' => config_item('index_page') ,
	'controller' => $uri->get_class() ,
	'method' => $uri->get_method() , 
	'locale_data' => localeconv() ,
	'date_input_format' => $jquery_format , 
);

echo "var config = ".json_encode($config)."; \n";

/*
	Mime types , for use by input type file , html5 based mime checking
*/

require(BASEPATH.'/config/mimes.php');

echo "var mime_types = ".json_encode($mimes)."; \n";