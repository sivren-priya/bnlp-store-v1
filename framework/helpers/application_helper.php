<?php

/**
	Get the list of themes available
*/
function get_available_themes()
{
	$path = APPPATH.'/themes';
	//$themes = glob($path , GLOB_ONLYDIR);
	$themes = scandir($path);
	$t = array();
	foreach($themes as $theme)
	{
		if(!in_array($theme  ,  array('.' ,'..')))
		{
			$t[$theme] = $theme;
		}
	}
	return $t;
}