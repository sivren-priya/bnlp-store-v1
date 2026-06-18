<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
	Controller Class to be inherited by controllers
*/
class Controller extends Base {
	
	function Controller()
	{	
		parent::Base();
		
		$this->initialize();
		
	}

	function initialize()
	{
		//LOAD THE LOADER LIBRARY
		$this->load = $this->load_class('Loader' , TRUE , $this);
		
		$this->output = $this->load_class('Output' , true , $this);
		
		$this->uri = $this->load_class('Uri' , true);
		
		//Show the profiler in development environment automatically
		if(ENVIRONMENT == 'development')
		{
			$this->output->enable_profiler();
		}
		
		//Autoload the things
		$this->load->autoloader();
	}
	/*
		Function get the name of the calling method using the __METHOD__ string
		trims the classname part and returns only the method name
	*/
	function get_method_name($method)
	{
		$method = end(explode('::' , $method));
		return $method;
		/*
		if(count($method) == 2)
		{
			return $method[1];
		}
		else if(count($method) == 1)
		{
			return $method[0];
		}
		*/
	}
	
	/**
		Check permission using the ACCESS library
		Sends classname:methodname to the access library and it returns true or false as per result
	*/
	
	function check_permission($method)
	{
		if($this->get_permission($method))
		{
			return true;
		}
		else
		{
			die('Permission Denied. Not authorised to perform this action.');
		}
	}
		
	function get_permission($method)
	{
		//Class name
		$class = get_class($this);
		
		//Method name
		$method_name = $this->get_method_name($method);
		
		//Get permission from access module
		return $this->access->get_permission($class , $method_name);
	}
	
	/**
		
	*/
	function load_class( $class , $instantiate = TRUE , $params = array() )
	{
		//CLASS ALREADY INITIALISED ? RETURN THE PREVIOUS VARIABLE
		if (isset($this->objects[$class]))
		{
			return $this->objects[$class];
		}
	
		//FIRST CHECK FOR CLASS FILE IN APPLICATION FOLDER , THEN IN FRAMEWORK FOLDER
		if (file_exists(APPPATH.'lib/'.$class.'.php'))
		{
			require_once(APPPATH.'lib/'.$class.'.php');
		}
		else if (file_exists(BASEPATH.'lib/'.$class.'.php'))
		{
			require_once(BASEPATH.'lib/'.$class.'.php');
		}
		
		//INSTANTIATION OF THIS CLASS
		if($instantiate == false)
		{
			$this->objects[$class] = true; //SET TO TRUE SO THAT NEXT TIME DOESNT INCLUDE THE SAME FILE
			return $this->objects[$class];
		}
		
		$this->objects[$class] = new $class( $params );
		
		return $this->objects[$class];
	}

	##################
	# LOADER METHODS #
	##################

	/**
		Method to load view
		First checks the app directory
		then checks framework directory
	*/
	function load_view($view , $vars = array() , $return = false)
	{
		global $BM;
		$BM->start("load_view_$view");
		
		extract($vars);
		
		ob_start();
		//GET THE VIEW FROM APPLICATION VIEWS FOLDER
		if(file_exists(APPPATH."views/$view.php"))
		{
			$path = APPPATH."views/$view.php";
		}
		else if(file_exists(BASEPATH."views/$view.php"))
		{
			$path = BASEPATH."views/$view.php";
		}
		else if(file_exists(BASEPATH."lib/form/views/$view.php"))
		{
			$path = BASEPATH."lib/form/views/$view.php";
		}
		
		require($path);
		
		// Return the file data if requested
		if ($return === TRUE)
		{
			$buffer = ob_get_contents();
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
		//if (ob_get_level() > $this->_ci_ob_level + 1)
		//{
			ob_end_flush();
		//}
		/*else
		{
			$_ci_CI->output->append_output(ob_get_contents());
			@ob_end_clean();
		}
		*/
		$BM->stop("load_view_$view");
	}
	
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
	
	function load_model($model)
	{
		if(file_exists(APPPATH."models/$model.php"))
		{
			$path = APPPATH."models/$model.php";
			require $path;
			
			$this->{$model} = new $model;
		}
		else die("Model $model does not exists");
		
	}

}
