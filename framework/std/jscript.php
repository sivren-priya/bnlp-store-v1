<?php
/**
	Jscript controller.
	1. Load custom javascript files
*/
class jscript extends controller
{
	function __construct()
	{
		parent::controller(); 
		
		//Disable this , since in DEVELOPMENT mode its enabled , and for this controller we dont need profiler pals
		$this->output->enable_profiler(false);
	}
	
	function caching_headers()
	{
		$expire=60*60*24*7;// seconds, minutes, hours, days
		
		header('Pragma: public');
		header('Cache-Control: maxage='.$expire);
		header('Expires: ' . gmdate('D, d M Y H:i:s', time()+$expire) . ' GMT');
		header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
	}
	
	/**
		Load custom js file
	*/
	function load($js)
	{
		/* Custom js file */
		if($js == 'custom' or $js == '')
		{
			//Custom headers
			header("Content-Type: text/javascript; charset=UTF-8");
			
			//$this->caching_headers();
			
			//Load the js file
			$this->load->view('custom_js');
		}
		
		/* Config js file */
		if($js == 'config')
		{
			//Custom headers
			header("Content-Type: text/javascript; charset=UTF-8");
			
			$this->caching_headers();
			
			//Load the js file
			$this->load->view('config_js');
		}
	}
	
	/**
		Load custom css file
	*/
	function load_css()
	{
		//Custom headers
		header("content-type: text/css");
		
		$this->caching_headers();
		
		//Load the css file
		$this->load->view('custom_css');
	}
}