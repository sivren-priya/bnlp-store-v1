<?php
/**
	This class provides the following functions
	
	1. Download a file given its path and name
	2. Generate preview for a file given its path
*/
class vt_helper extends Controller
{
	function __construct()
	{
		parent::controller();
	}
	
	/**
		@brief
		Enable download of a particular file by taking its name and path from get parameters
	*/
	function file_download()
	{
		$this->load->helper('download');
		
		$path = G('path');
		$name = G('upload_name');
		download_file($path , $name);
	}
	
	/**
		Generate preview for a file
		This is used in file input control to show images
	*/
	function image_preview()
	{
		$path = G('path');
		$width = G('width');
		
		if(strpos($path , HOMEPATH) === 0)
		{
			//$path = $path;
		}
		else
		{
			$path = HOMEPATH."/".$path;
		}
		
		$path_parts = pathinfo($path);
		$filename = $path_parts['filename'] . '.' . $path_parts['extension'];
		
		if(!file_exists($path)) 
		{
			die("File does not exist $path");
		}
		
		if(!is_readable($path)) 
		{
			die("$path not readable");
		}
		
		//Send headers if possible
		if(	$mime = get_mime($path) )
		{
			header("Content-type: " . $mime);
		}
		
		//Output the contents of the file
		readfile($path);
	}
}
