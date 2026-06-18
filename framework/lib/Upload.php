<?php

/**
	@class Upload
	
	@brief
	Class Library to get uploaded files
*/

class Upload
{
	private $name;
	private $tmp_name;
	private $error;
	private $size;
	private $type;
	private $fine;
	private $error_msg;
	private $index;
	private $allowed_file_types;
	private $allowed_max_size;
	private $mimes;
	
	/**
		@brief
		Constructor
	*/
	function __construct($props = array())
	{
		$this->load_mimes();
		
		if(count($props) > 0)
		{
			$this->set_config($props);
		}
	}
	
	/**
		@brief
		Set the configuration parameters
	*/
	function set_config($config = array())
	{
		if(count($config) > 0)
		{
			//load a helper
			$ld = load_class('Loader');
			$ld->helper('array');
			
			//index , types and max size
			$this->name = $index = $config['index'];
			
			$types = element('types' , $config , $this->mimes);
			$max_size = element('max_size' , $config , 1000000);
			
			$file = $_FILES[$index];
			
			//First get the file infos
			/*$this->type  = $file['type'];
			$this->error = $file['error'];
			$this->name  = $file['name'];
			$this->tmp_name = $file['tmp_name'];*/
			
			/*
				Arrayed index , used in multiple upload of files
			*/
			if(preg_match('@(.*?)\[(\d+)\]\[(.*?)\]@' , $index, $data))
			{
				/*
					documents[1][file]
				*/
				
				$f = $_FILES[$data[1]];
				$file = array();
				
				//First get the file infos
				$file['type']  = $f['type'][$data[2]][$data[3]];
				$file['error'] = $f['error'][$data[2]][$data[3]];
				$file['name']  = $f['name'][$data[2]][$data[3]];
				$file['tmp_name'] = $f['tmp_name'][$data[2]][$data[3]];
				$file['size'] = $f['size'][$data[2]][$data[3]];
			}
			
			//Single file upload index
			else
			{
				$file = $_FILES[$index];
			}
			
			//First get the file infos
			$this->type  = $file['type'];
			$this->error = $file['error'];
			$this->name  = $file['name'];
			$this->tmp_name = $file['tmp_name'];
			
			$this->_properties = $file;
			
			//Size in kb
			$this->size = round($file['size'] / 1024 , 2);
			
			#Prepare an array of allowed mime types from allowed file extensions
			$allowed_types = array();
			
			foreach($types as $type) 
			{
				$allowed_types = array_merge($allowed_types , $this->mimes[$type]);
			}
			
			$this->allowed_file_types = $allowed_types;
			$this->allowed_max_size = $maxsize;
		}
	}
	
	function get_properties()
	{
		return $this->_properties;
	}
	
	/**
		@brief
		Load the standard mimes information array , it has a map of extension to mime
	*/
	function load_mimes()
	{
		require(BASEPATH.'config/mimes.php');
			
		//MimeTypes
		$this->mimes = $mimes;
	}
	
	/**
		@brief
		Get the last error message
	*/
	function get_error() 
	{
		return $this->error_msg;
	}
	
	/**
		@brief
		Check whether a real upload took place or nothing was uploaded at all
	*/
	function is_upload() 
	{
		if($this->error == UPLOAD_ERR_NO_FILE)
		{
			return false;
		}
		
		return true;
	}
	
	/**
		@brief
		Check whether uploaded file is fine or not
	*/
	function is_fine() 
	{
		if($this->error == UPLOAD_ERR_INI_SIZE) 
		{
			$this->error_msg = "File Exceeded upload_max_filesize";
		}
				
		//Value: 2 - The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the
		else if($this->error == UPLOAD_ERR_FORM_SIZE)
		{
			$this->error_msg = "File exceeded max_file_size";
		}
				
		else if($this->error == UPLOAD_ERR_PARTIAL) 
		{
			$this->error_msg = "File was uploaded partially.";
		}
				
		//Value: 7 - Failed to write file to disk. Introduced in PHP 5.1.0.
		else if($this->error == UPLOAD_ERR_CANT_WRITE )
		{
			$this->error_msg = "Failed to write file to disk.";
		}
		
		else if(is_array($this->allowed_file_types) and !in_array($this->type , $this->allowed_file_types))
		{
			$this->error_msg = "File Type Not Allowed : {$this->type}";
		}
		
		else if($this->size > $this->allowed_max_size and $this->allowed_max_size > 0) 
		{
			$this->error_msg = "File Size : {$this->size} Kb , exceeded maximum size : {$this->allowed_max_size} Kb";
		}
			
		else if(!is_uploaded_file($this->tmp_name)) 
		{
			$this->error_msg = "Possible file upload attack";
		}
		
		else
		{
			return true;
		}
		
		return false;
	}
	
	/**
		@brief
		Function to save the file to a path
	*/
	function save_file($path  , $overwrite = 1) 
	{
		if(!$this->is_fine())
		{
			$this->error_msg = "File Not Fine";
			return false;
		}
		
		//Check whether photo by this name exists or not
		if (file_exists($path) and !$overwrite ) 
		{
			$this->error_msg = "File Already Exists";
			return false;
		}
		
		//Check whether folder is writeable
		else if(!is_writable(dirname($path)))
		{
			$this->error_msg = "Directory ($path) is not writeable : ".realpath($path);
			return false;
		}
		
		//Now save the file all conditions are met :)
		else 
		{
			//Now move photo to new path
			if(!move_uploaded_file($this->tmp_name , $path))
			{
				$this->error_msg = "move_uploaded_file({$this->tmp_name} , $path) failed : ";
				return false;
			}
			
			return true;	
		}
		
		return false;
	}
	
	/**
		@brief
		Function to get the upload name of the file
	*/
	function get_name() 
	{
		return $this->name;
	}
	
	/**
		@brief
		Get the temp name of the file
	*/
	function get_tmp_name()
	{
		return $this->tmp_name;
	}
	
	/**
		@brief
		Get the type of the file
	*/
	function get_type()
	{
		return $this->type;
	}
}