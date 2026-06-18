<?php
/**
	Viraat Form Framework
	Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
*/

//require_once BASEPATH.'/lib/Validation.php';
load_class('validation');
require_once 'DML.php';

/*
$files = scandir(dirname(__FILE__).'/input_controls');

foreach($files as $file)
{
	if($file != '.' and $file != '..')
	{
		require_once(dirname(__FILE__)."/input_controls/$file");
	}
}
*/
/*
global $BM;
$BM->start('require_once_input_controls');
foreach (glob(dirname(__FILE__)."/input_controls/*.php") as $filename) 
{ 
    require_once( $filename );
}
$BM->stop('require_once_input_controls');
*/

require_once( dirname(__FILE__) . "/input_controls/basic.php" );

class input_control
{
	//array of classes already included
	private static $included;
	
	static function create($name , $prop , $parent)
	{
		// Set Appropriate Control Type and Load the required File.
		$type = strlen($prop['type']) ? $prop['type'] : 'text';
		$class = $type.'_control';

		// Load the File only if It hasnt been loaded before, i.e., the Class Does Not Exists
		//if(!class_exists($class))
		if(!isset(self::$included[$type]))
		{
			require_once( dirname(__FILE__)."/input_controls/".$type.'.php' );
			$included[$type] = true;
		}

		// Return Control Class Object
		return new $class($name , $prop , $parent);
	}
}
