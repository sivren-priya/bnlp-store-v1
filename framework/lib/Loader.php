<?php
/**
	Loader Class to load things like library , view , helpers
*/
class Loader
{
	private $_varmap = array(
		'unit_test' => 'unit', 
		'user_agent' => 'agent' , 
		'language' => 'lang' , 
		'database' =>'db'
	);
	
	//Loaded libraries
	private $_libraries = array();
	//Loaded helpers
	private $_helpers = array();
	
	function loader($owner)
	{
		//RECURSION :) SO THAT VIEWS CAN DO $this->load->view too !!
		$this->load = $this;
		
		$this->_ci_ob_level  = ob_get_level();
		
		//Owner - Important , different from Codeigniter
		$this->owner = $owner;
	}
	
	/**
		Method to load view
		First checks the app directory
		then checks framework directory
	*/
	function view($view , $vars = array() , $return = false)
	{
		global $BM;
		$BM->start("load_view_$view");
		
		//GET THE VIEW FROM APPLICATION VIEWS FOLDER
		if(file_exists(APPPATH."views/$view.php"))
		{
			$path = APPPATH."views/$view.php";
		}
		else if(file_exists(BASEPATH."views/$view.php"))
		{
			$path = BASEPATH."views/$view.php";
		}
		else
		{
			die("$view not found");
		}
		
		//Extract and create the data variables
		extract($vars);
		
		//Start output buffering
		ob_start();
		
		//Include the file finally. If not found then throw error
		require($path);
		
		// Return the file data if requested , instead of outputing
		if ($return === TRUE)
		{
			//Get the buffer contents
			$buffer = ob_get_contents();
			
			//Clean and end the buffering session
			@ob_end_clean();
			
			return $buffer;
		}

		/*
		 * Flush the buffer... or buff the flusher?
		 *
		 * In order to permit views to be nested within
		 * other views, we need to flush the content back out whenever
		 * we are beyond the first level of output buffering so that
		 * it can be seen and included properly by the first included
		 * template and any subsequent ones. Oy!
		 *
		 */
		if (ob_get_level() > $this->_ci_ob_level + 1)
		{
			ob_end_flush();
		}
		else
		{
			//echo "Mango";
			$this->owner->output->append_output(ob_get_contents());
			@ob_end_clean();
		}
		//ob_end_clean();
		$BM->stop("load_view_$view");
	}
	
	/**
		Function to load library
		takes classname or class path e.g.
		mimemailer or mime/mimemailer
	*/
	function library($library , $config = array() , $classvar = '')
	{
		global $BM;
	
		//Name of library is the class
		$class = $library;
		
		/*
			Check if library is already loaded or not
		*/
		if( isset($this->_libraries[$class]) )
		{
			return $this->_libraries[$class];
		}
		
		/*
			Check if class is defined or not
		*/
		if(!class_exists($class))
		{
			$paths = array(
				APPPATH.'lib/'.ucfirst($library).'.php' , 
				APPPATH.'lib/'.$library.'.php' ,
				BASEPATH.'lib/'.ucfirst($library).'.php' , 
				BASEPATH.'lib/'.$library.'.php' ,
			);
			
			foreach($paths as $p)
			{
				if(file_exists($p))
				{
					$path = $p;
					break;
				}
			}
			require_once($path);
		}
		
		$subdir = '';
		if (strpos($library, '/') !== FALSE)
		{
			// explode the path so we can separate the filename from the path
			$x = explode('/', $library);	
			
			// Reset the $class variable now that we know the actual filename
			$class = end($x);
			
			// Kill the filename from the array
			unset($x[count($x)-1]);
			
			// Glue the path back together, sans filename
			$subdir = implode($x, '/').'/';
		}
		
		if (class_exists('VT_'.$class)) 
		{
			$class = 'VT_'.$class;
		}
		
		if(strlen($classvar))
		{
			
		}
		else
		{
			//Check varmap for the object variable name
			$classvar = (isset($this->_varmap[$library])) ? $this->_varmap[$library] : $library;
		}
		
		$t = microtime(true);
		$BM->start("load_library_{$t}_$library");
		//Some classes should be loaded from common registry
		if(in_array(strtolower($class) , array ('database' , 'language')))
		{
			$lib_object = load_class($class);
		}
		else
		{
			$lib_object = new $class($config);
		}
		$BM->stop("load_library_{$t}_$library");
		
		//Assign classvar to owner - Important , different from CodeIgniter
		//Provide library object to owner class
		$this->owner->$classvar = $lib_object;
		
		//List of loaded libraries
		$this->_libraries[$class] = $lib_object;
		
		//Attach the library object to this loader as well for use inside views
		$this->$classvar = $lib_object;
		
		return $lib_object;
	}
	
	function file($path)
	{
		require_once(APPPATH.'/'.$path);
	}
	
	function helper($helpers = array())
	{
		//IF ARGUMENT NOT ARRAY THEN MAKE IT AN ARRAY
		if ( ! is_array($helpers))
		{
			$helpers = array($helpers);
		}
		
		//NOW FOR EACH HELPER
		foreach ($helpers as $helper)
		{		
			//ADD _helper TO THE FILENAME
			$helper = strtolower(str_replace('_helper', '', $helper).'_helper').'.php';
			
			//IF HELPER ALREADY LOADED THEN CONTINUE
			if (isset($this->_ci_helpers[$helper]))
			{
				continue;
			}
			
			//CHECK APPLICATION FOR THIS HELPER
			if (file_exists(APPPATH.'helpers/'.$helper))
			{ 
				$path = APPPATH.'helpers/'.$helper;
			}
			
			//CHECK FRAMEWORK FOR THIS HELPER
			else if (file_exists(BASEPATH.'helpers/'.$helper))
			{
				$path = BASEPATH.'helpers/'.$helper;
			}
			else
			{
				//UNABLE TO LOAD - ERROR
				die('Unable to load the requested file: helpers/'.$helper);
			}
			
			require_once($path);
		}		
	}
	
	/**
		@brief
		Method to load a controller class
	*/
	function controller( $class )
	{
		//echo $class;
		//print_r(get_declared_classes());
		if( !class_exists($class) )
		{
			/*
				Its time to load the class file
				1. First check in the std folder
				2. Then check in app controllers
			*/
			
			//CHECK IF A STANDARD CONTROLLER - I.E. IN std FOLDER
			if(file_exists(BASEPATH."std/$class.php"))
			{
				$class_file = BASEPATH."std/$class.php";
				require_once $class_file;
			}
			//LOAD FROM controllers FOLDER
			else if(file_exists(APPPATH."controllers/$class.php"))
			{
				$class_file = APPPATH."controllers/$class.php";
				require_once $class_file;
			}
			
			/*
				No file , but create_class function
			*/
			else
			{
				if(function_exists('create_class'))
				{
					create_class($class);
				}
			}			
			
		}
	
		//Create object of this module
		return new $class();
	}
	/**
		Autoloader
	*/
	function autoloader()
	{
		$this->_autoload(BASEPATH.'config/autoload.php');
		$this->_autoload(APPPATH.'config/autoload.php');
	}
	
	/**
		Method to autoload from a file
	*/
	function _autoload($path)
	{	
		include($path);
		
		if ( ! isset($autoload))
		{
			return FALSE;
		}
		
		// Load any custom config file
		if (count($autoload['config']) > 0)
		{			
			$CI =& get_instance();
			foreach ($autoload['config'] as $key => $val)
			{
				$CI->config->load($val);
			}
		}

		// Autoload plugins, helpers and languages
		foreach (array('helper', 'plugin') as $type)
		{			
			if (isset($autoload[$type]) AND count($autoload[$type]) > 0)
			{
				$this->$type($autoload[$type]);
			}		
		}

		// A little tweak to remain backward compatible
		// The $autoload['core'] item was deprecated
		if ( ! isset($autoload['libraries']))
		{
			$autoload['libraries'] = $autoload['core'];
		}
		
		
		// Load libraries
		if (isset($autoload['libraries']) AND count($autoload['libraries']) > 0)
		{
			/*
			// Load the database driver.
			if (in_array('database', $autoload['libraries']))
			{
				$this->database();
				$autoload['libraries'] = array_diff($autoload['libraries'], array('database'));
			}

			// Load scaffolding
			if (in_array('scaffolding', $autoload['libraries']))
			{
				$this->scaffolding();
				$autoload['libraries'] = array_diff($autoload['libraries'], array('scaffolding'));
			}
		*/
			// Load all other libraries
			foreach ($autoload['libraries'] as $item)
			{
				$this->library($item);
			}
		}		
/*
		// Autoload models
		if (isset($autoload['model']))
		{
			$this->model($autoload['model']);
		}
	*/

	}
}
