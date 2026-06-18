<?php
/**
	Method to translate a word, line or phrase according to language dictionary
	
	Work if multilingual enabled in the config item and language is not English
	
	Language is chosen from the User profile > Application Language
	
	@author Prasshhant Pugalia
	@param original String to translate
	@return Translated string
*/
function translate( $original )
{
	static $lang = false;
	static $db = false;
	
	/*
		If multilingual mode is enabled and current language is not english then only translate
	*/
	
	$language = isset($_SESSION['language']) ? $_SESSION['language'] : (config_item('application_language') ? config_item('application_language') : 'en');
	
	if(config_item('multilingual') == 1 and $language != 'en')
	{
		if($lang == false)
		{
			$lang = load_class('Language');
			if( ! $lang->load( 'basic', $language ) )
			{
				flash_message('info', "Language file could not be loaded for $language");
			}
		}
		
		$translation = $lang->line( $original );
	}
	else
	{
		$translation = $original;
	}
	
	//Return the translated line
	return $translation;
}

// Redefining translate as t
// not calling translate inside t because function calls are expensive + this function gets called tons of times

function t( $original )
{
	static $lang = false;
	static $db = false;
	
	/*
		If multilingual mode is enabled and current language is not english then only translate
	*/
	
	$language = isset($_SESSION['language']) ? $_SESSION['language'] : (config_item('application_language') ? config_item('application_language') : 'en');
	
	if(config_item('multilingual') == 1 and $language != 'en')
	{
		if($lang == false)
		{
			$lang = load_class('Language');
			if( ! $lang->load( 'basic', $language ) )
			{
				flash_message('info', "Language file could not be loaded for $language");
			}
		}
		
		$translation = $lang->line( $original );
	}
	else
	{
		$translation = $original;
	}
	
	//Also save this line in database for automatic langauge pack generation :)
	if(config_item('record_label') == 1)
	{
		if($db == false)
		{
			$db = load_class('Database');
		}
		//Insert ignoring if already exists
		$db->query("INSERT IGNORE INTO vt_labels(name) VALUES('$original')");
	}
	
	//Return the translated line
	return $translation;
}

/**
	Get the list of available languages
	inside the APPPATH/languages directory
*/
function get_available_languages()
{
	$db = load_class('Database');
	
	if(!($result = $db->query('SELECT * FROM vt_languages')))
	{
		return false;
	}
	
	$rows = array();
	while($r = mysqli_fetch_assoc($result))
	{
		$rows[$r['code']] = $r['name'];
	}
	
	$path = APPPATH.'language/';
	
	//Get all directories inside this path
	$directories = glob($path.'*', GLOB_ONLYDIR);
	
	$languages = array(
		'en' => 'English' ,
	);
	
	foreach($directories as $d)
	{
		$lang = str_replace($path, '', $d);
		$languages[$lang] = ucfirst( $rows[$lang] );
	}
	
	return $languages;
}
