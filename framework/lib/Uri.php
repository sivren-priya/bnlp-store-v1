<?php
/**
	Class URI for uri parsing etc
	like
	index.php/receipt/view
*/
class Uri
{
	protected $uri_string;
	protected $segments;
	protected $class_name;
	protected $class_dir;
	protected $method_name = 'index';
	
	
	function Uri()
	{
		load_helper('utils');
		$this->parse_uri();
	}
	
	function parse_uri()
	{
		$this->_fetch_uri_string();
		$this->_parse_uri();
	}
	
	function _fetch_uri_string()
	{
		// Is the request coming from the command line?
		if ( is_cli() )
		{
			$this->uri_string = $this->_parse_cli_args();
			return;
		}
		
		// Let's try the REQUEST_URI first, this will work in most situations
		if ($uri = $this->_detect_uri())
		{
			$this->uri_string = $uri;
			return;
		}
		
		/*
			PATH_INFO variable in $_SERVER
			
			Details :
			Availble when 
			1. PHP SAPI is Apache 2.0 Handler (mod_php)  and url is dir/controller/method
			2. CGI and url = dir/index.php/controller/method
			2. FastCGI and url = dir/index.php/controller/method
			
			References : 
			1. http://httpd.apache.org/docs/2.0/mod/core.html#acceptpathinfo
		*/
		
		//Now try PATH_INFO
		if(isset($_SERVER['PATH_INFO']))
		{
			$this->uri_string = trim($_SERVER['PATH_INFO'] , '/');
			return;
		}
		
		/*
			ORIG_PATH_INFO variable in $_SERVER
			
			Details :
			Availble when 
			
			1. PHP SAPI is CGI (php-cgi) 
			and url = dir/controller/method
			
		*/
		if(isset($_SERVER['ORIG_PATH_INFO']))
		{
			$this->uri_string = trim($_SERVER['ORIG_PATH_INFO'] , '/');
			return;
		}
		
		/*
			If PATH_INFO and ORIG_PATH_INFO , both are not found , 
			Example : godaddy , fcgi installation
			then the QUERY_STRING can help
			$_GET also needs to be fixed
			
		*/
		if(isset($_SERVER['QUERY_STRING']))
		{
			$this->uri_string = trim( $_SERVER['QUERY_STRING'] , '/' );
			
			$ru = $_SERVER['QUERY_STRING'];
			parse_str( substr($ru,strpos($ru , '?')+1 ) , $_GET);
			
			return;
		}
	}
	
	private function _parse_uri()
	{
		$this->_explode_segments();
		
		$segments = $this->segments;
		
		$segments = (! strlen($segments[0])) ? array('page') : $segments;
		
		//Check whether route is to a sub directory
		if (is_dir(APPPATH.'controllers/'.$segments[0]))
		{
			echo APPPATH.'controllers/'.$segments[0];
		}
		
		$this->segments = $segments;
		
		//Class Name
		$this->class_name = $segments[0];
		
		//Method name
		$this->method_name = (strlen($segments[1]) > 0) ? $segments[1] : 'index';
		
		//Query string
		$this->query_string = $_SERVER['QUERY_STRING'];
		
		return true;
	}
	
	/**
	 * Detects the URI
	 *
	 * This function will detect the URI automatically from REQUEST_URI and SCRIPT_NAME parts of $_SERVER 
	 * and fix the query string if necessary.
	 *
	 * @access	private
	 * @return	string
	 */
	private function _detect_uri()
	{
		if ( ! isset($_SERVER['REQUEST_URI']))
		{
			return '';
		}

		$uri = $_SERVER['REQUEST_URI'];
		
		$this->request_uri = $uri;
		
		if (strpos($uri, $_SERVER['SCRIPT_NAME']) === 0)
		{
			$uri = substr($uri, strlen($_SERVER['SCRIPT_NAME']));
		}
		elseif (strpos($uri, dirname($_SERVER['SCRIPT_NAME'])) === 0)
		{
			$uri = substr($uri, strlen(dirname($_SERVER['SCRIPT_NAME'])));
		}

		// This section ensures that even on servers that require the URI to be in the query string (Nginx) a correct
		// URI is found, and also fixes the QUERY_STRING server var and $_GET array.
		
		/*
			for urls like index.php?/authentication/login?a=10
			e.g. godaddy fcgi needs that kind of syntax :(
		*/
		if (strncmp($uri, '?/', 2) === 0)
		{
			$uri = substr($uri, 2);
		}
		$parts = preg_split('#\?#i', $uri, 2);
		$uri = $parts[0];
		if (isset($parts[1]))
		{
			$_SERVER['QUERY_STRING'] = $parts[1];
			parse_str($_SERVER['QUERY_STRING'], $_GET);
		}
		else
		{
			$_SERVER['QUERY_STRING'] = '';
			$_GET = array();
		}
		
		if ($uri == '/' || empty($uri))
		{
			return '/';
		}
				
		$uri = parse_url($uri, PHP_URL_PATH);

		// Do some final cleaning of the URI and return it
		return str_replace(array('//', '../'), '/', trim($uri, '/'));
	}
	
	
	/**
	 * Explode the URI Segments. The individual segments will
	 * be stored in the $this->segments array.
	 *
	 * @access	private
	 * @return	void
	 */
	function _explode_segments()
	{
		/*
			Regex
		*/
		foreach (explode("/", preg_replace("|/*(.+?)/*$|", "\\1", $this->uri_string)) as $val)
		{
			// Filter segments for security
			$val = trim($this->_filter_uri($val));

			if ($val != '')
			{
				$this->segments[] = urldecode($val);
			}
		}
	}
	
	/**
	 * Filter segments for malicious characters
	 *
	 * @access	private
	 * @param	string
	 * @return	string
	 */
	function _filter_uri($str)
	{
		return $str;
		
		if ($str != '' && $this->config->item('permitted_uri_chars') != '' && $this->config->item('enable_query_strings') == FALSE)
		{
			// preg_quote() in PHP 5.3 escapes -, so the str_replace() and addition of - to preg_quote() is to maintain backwards
			// compatibility as many are unaware of how characters in the permitted_uri_chars will be parsed as a regex pattern
			if ( ! preg_match("|^[".str_replace(array('\\-', '\-'), '-', preg_quote($this->config->item('permitted_uri_chars'), '-'))."]+$|i", $str))
			{
				show_error('The URI you submitted has disallowed characters.', 400);
			}
		}

		// Convert programatic characters to entities
		$bad	= array('$',		'(',		')',		'%28',		'%29');
		$good	= array('&#36;',	'&#40;',	'&#41;',	'&#40;',	'&#41;');

		return str_replace($bad, $good, $str);
	}
	
	/**
	 * Parse cli arguments
	 *
	 * Take each command line argument and assume it is a URI segment.
	 *
	 * @access	private
	 * @return	string
	 */
	private function _parse_cli_args()
	{
		$args = array_slice($_SERVER['argv'], 1);

		return $args ? '/' . implode('/', $args) : '';
	}
	
	// --------------------------------------------------------------------
	/**
		@brief
		Get the controller name of the uri
	*/
	function get_class()
	{
		return $this->class_name;
	}
	
	/**
		@brief
		Get the method name from the uri
	*/
	function get_method()
	{
		return $this->method_name;
	}
	
	/**
		@brief
		Get the parameters from the uri
	*/
	function get_params()
	{
		return array_slice($this->get_segments(), 2);
	}
	
	function get_segments()
	{
		return $this->segments;
	}
	
	function get_query_string()
	{
		return $this->query_string;
	}
	
	/**
		@brief
		Get the Full URI string
	*/
	function get_request_uri()
	{
		return $this->request_uri;
	}
	
	/*
		Parse a given url into :
		1. class
		2. method
		3. parameters
	*/
	function parse_url($url)
	{
		$parts = explode('?' , $url);
		
		$url = $parts[0];
		
		//remove the base url first
		$segments = str_replace(base_url() , '' , $url);
		
		//Now remove the trigger script if any
		$segments = str_replace( config_item('index_page') , '' , $segments);
		
		//Remove any extra slashes
		$segments = trim($segments , '/');
		
		//Get the class , method , params etc
		$segments = explode('/' , $segments);
		
		$class = $segments[0];
		$method = $segments[1];
		
		$params = $parts[1];
		
		return array('class' => $class , 'method' => $method , 'params' => $params);
	}
}
//End of uri class