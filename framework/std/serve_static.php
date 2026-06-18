<?php

class serve_static extends Controller
{
	function __construct()
	{
		parent::Controller();
	}
	
	function serve($type)
	{
		$file = G('file');
		
		if(file_exists(BASEPATH.'/static/'.$file))
		{
			$path = BASEPATH.'/static/'.$file;
		}
		else if(file_exists(APPPATH.'/static/'.$file))
		{
			$path = APPPATH.'/static/'.$file;
		}
		else
		{
			header("HTTP/1.0 404 Not Found");
			exit;
		}
		
		if(substr($path , -3 , 3) == '.js')
		{
			//Custom headers
			header("content-type: text/javascript");
		}
		else if (substr($path , -4 , 4) == '.css')
		{
			//Custom headers
			header("content-type: text/css");
		}
		
		else if($type == 'js')
		{
			//Custom headers
			header("content-type: text/javascript");
		}
		else if($type == 'css')
		{
			//Custom headers
			header("content-type: text/css");
		}
		
		ob_start();
		include $path;
		$content = ob_get_clean();
		//echo mime_content_type($path);
		echo $content;
	}
	

}