<?php

class Model extends Base{

	/**
		Function to load library
		takes classname or class path e.g.
		mimemailer or mime/mimemailer
	*/
	function load_library($library , $classvar = '')
	{
		global $BM;
	
		//Name of library is the class
		$class = $library;
		
		/*
			Check if class is defined or not
		*/
		if(!class_exists($class))
		{
			if(file_exists(BASEPATH.'lib/'.ucfirst($library).'.php'))
			{
				$path = BASEPATH.'lib/'.ucfirst($library).'.php';
			}
			else if(file_exists(BASEPATH.'lib/'.$library.'.php'))
			{
				$path = BASEPATH.'lib/'.$library.'.php';
			}
			
			require_once($path);
		}
		
		// Attach the library object to this loader as well for use inside views
		$this->$library = new $library;
		
		return true;
	}

}
