<?php

/**
	Method to get the current URL
	
	$url = (!empty($_SERVER['HTTPS'])) ? "https://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'] : "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
*/
function current_url() 
{
	$pageURL = 'http';
 	
 	if($_SERVER["HTTPS"] == "on")
 	{
 		$pageURL .= "s";
 	}
 	
 	$pageURL .= "://";
 	
 	if ($_SERVER["SERVER_PORT"] != "80") 
 	{
  		$pageURL .= $_SERVER["SERVER_NAME"].":".$_SERVER["SERVER_PORT"].$_SERVER["REQUEST_URI"];
 	} 
 	
 	else 
 	{
  		$pageURL .= $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
 	}
 	
 	return $pageURL;
}

//$url = (!empty($_SERVER['HTTPS'])) ? "https://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'] : "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];

/**
	@brief
	Function to redirect to previous page
	
	@details
	Method to go to previous page
	* Uses $_SERVER['HTTP_REFERER']
	
	It should not goback incase the previous page was login page. In that case it should redirect to homepage
*/
function goback() 
{
	//print_r($_SERVER['HTTP_REFERER']);
	//exit;
	
	$uri = load_class('Uri');
	$info = $uri->parse_url($_SERVER['HTTP_REFERER']);
	if($info['class'] != 'authentication')
	{
		redirect($_SERVER['HTTP_REFERER']);
	}
	else
	{
		redirect(config_item('base_url'));
	}
}

/**
	Method to redirect and exit
*/
function redirect($page) 
{
	//IF NO HTTP OR HTTPS IN THE URL THEN USE BASEURL TO FORM FULL URL
	if ( ! preg_match('#^https?://#i', $page))
	{
		header("Location: ".BASEURL."$page");
	}
	//ELSE DIRECTLY REDIRECT
	else
	{
		header("Location: $page");
	}
	
	/*
		This is important to avoide the chicken and egg problem , since mysql session class uses objects
		Please refer :
		
		http://php.net/manual/en/function.session-set-save-handler.php  
		warning in lower portion
	*/
	session_write_close();
	
	//Always exit to stop any further exection
	exit;
}

/**
	Make Url with get patterns
*/
function makeurl() 
{
	#First get the main params array
	$params = func_get_arg(0);
  	#Now check for more values to be put into this array
  	$numargs = func_num_args();
  	for($i = 1; $i < $numargs ; $i++) 
  	{
  		$pair = func_get_arg($i);
  		list($name , $value) = explode('=' , $pair);
  		$params[$name] = $value;
  	}
 	
 	return http_build_query($params, '', '&amp;');
}

/**
	Create a link using a url and anchor text as input
	By default opens all pages in same window
*/
function anchor($url , $anchor_text , $newpage = 0, $attrs = array())
{
	$blank = ($newpage == 1) ? 'target="_blank"' : '';
	
	foreach($attrs as $k=>$v)
	{
		$attr_text .= "$k=\"$v\" ";
	}
	
	$link = "<a href=\"$url\" $blank $attr_text>".htmlentities($anchor_text ,  ENT_QUOTES ,config_item('charset') )."</a>";
	
	return $link;
}

if ( ! function_exists('site_url'))
{

function site_url($uri = '')
{
	$config = load_class('Config');
	
	return $config->site_url($uri);
}

}

/**
 * Base URL
 *
 * Returns the "base_url" item from your config file
 *
 * @access	public
 * @return	string
 */
if ( ! function_exists('base_url'))
{
	function base_url()
	{
		$config = load_class('Config');
		return $config->slash_item('base_url');
	}
}

/**
 * Prep URL
 *
 * Simply adds the http:// part if no scheme is included
 *
 * @access	public
 * @param	string	the URL
 * @return	string
 */
if ( ! function_exists('prep_url'))
{
	function prep_url($str = '')
	{
		if ($str == 'http://' OR $str == '')
		{
			return '';
		}

		$url = parse_url($str);

		if ( ! $url OR ! isset($url['scheme']))
		{
			$str = 'http://'.$str;
		}

		return $str;
	}
}

/**
	@brief
	Force the use of https:// , if url is http:// then redirect
	
	@details
	Relies on $_SERVER["HTTPS"] which is 'on' if https is being used
*/
function force_ssl()
{
	//Force HTTPS for security
	if($_SERVER["HTTPS"] != "on") 
	{
		//First prepare the url
		$url = "https://";
		
		if ($_SERVER["SERVER_PORT"] != "80") 
		{
			$url .= $_SERVER["SERVER_NAME"] . ":" . $_SERVER["SERVER_PORT"] . $_SERVER["REQUEST_URI"];
		} 
		else 
		{
			$url .= $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
 		}
 		
 		//Now check if we can redirect
 		
 		//Cannot redirect incase of post requests
 		if( $_SERVER['REQUEST_METHOD'] == 'POST' or count( $_POST ) > 0 )
 		{
    		die( 'Page should be accessed with HTTPS, but a POST Submission has been sent here. Adjust the form to point to ' . $url );
    	}
 		
 		//Redirect for GET requests , if headers have not yet been send
 		if( !headers_sent() )
 		{
 			header("Status: 301 Moved Permanently");
      		header("Location: $url");
      		exit();
 		}
 		
 		//If headers already send then try to do a javascript redirect
 		else
 		{
      		die( '<script type="javascript">document.location.href="'.$httpsURL.'";</script>' );
    	}
	}
}