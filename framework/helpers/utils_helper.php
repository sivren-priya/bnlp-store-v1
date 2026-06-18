<?php 
/**
	Utilities
*/

/* Tell whether the current request is an ajax request or not */
function is_ajax() {
	if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
  	return TRUE;
	}
	
	return FALSE;
}

/* print_r with pre */
function pr($data)
{
	 echo '<pre>'; print_r($data); echo '</pre>';
}

function sanitize_html($arr = array()) {
	if(!$arr) return array();
	
	foreach($arr as $key => $val) {
		$arr[$key] = htmlentities($val, ENT_QUOTES, 'UTF-8');
	}
	
	return $arr;
}

/**
	Method to access $_POST variable in a secure manner
	1. Trim it
	2. If Magic Quotes enabled them stripslashes
*/

function P($index , $default = '') 
{
	#Check if need to put default value	
	if( !isset($_POST[$index]) )
	{
		//If directly not found then may be array is there , contacts[1][password] ?
		
		$p = http_build_query($_POST);
		$p = explode('&' , $p);
		$t = array();
		foreach($p as $q)
		{
			list($k , $v) = explode('=' , $q);
			$k = urldecode($k);
			$v = urldecode($v);
			$t[$k] = $v;
		}
		
		if( isset($t[$index]) )
		{
			$a = $t[$index];
		}
		else
		{
			$a = $default;
		}
		
		if(get_magic_quotes_gpc()) 
		{
			$a = stripslashes($a);
		}
		
		return $a;
	}
	
	$a = $_POST[$index];
	
	if( !is_array($a) )
	{
		if( strlen($_POST[$index]) <= 0 )
		{
			return $default;
		}
		
		// trim whitespaces
		$a = trim($a);
		
		// this line will be removed when php 6.0 comes in
		if(get_magic_quotes_gpc()) 
		{
			$a = stripslashes($a);
		}
	}
	
	else
	{
		foreach($a as $key => $val)
		{
			if(is_array($val)) 
			{
				/*
					If again array then we stop for now , no further logic
				*/
				break;
			}
			
			// trim whitespaces
			$a[$key] = trim($val);
			
			// this line will be removed when php 6.0 comes in
			if(get_magic_quotes_gpc()) 
			{
				$a[$key] = stripslashes($val);
			}
		}
	}
	
	// Return the value
	return $a;
}

/*
function PS()
{
   $names = func_get_args();
   $values = array();
   foreach($names as $index)
   {
   		$values[] = P($index); 	
   }
   return $values;
}
*/

function G($index , $default = '') {
	
	#Check if need to put default value	
	if( !isset($_GET[$index]) )
	{
		return $default;
	}
	
	$a = $_GET[$index];
	//$a = htmlspecialchars($a);   no then & will become &amp;
	if(!is_array($a))
	{
		if(strlen($_GET[$index]) <= 0)
		{
			$a = $default;
		}
		if(get_magic_quotes_gpc())
		{
			$a = stripslashes($a);
		}
	}
	return $a;
}

/*
	Function to get the last flash message

function GetSessionMessage() {
	if(isset($_SESSION['message'])) {
		$message = $_SESSION['message'];
		unset($_SESSION['message']);
		
		return $message;
	}
}
*/
/*
	Function to set a flash session message

function SetSessionMessage($message) 
{
	$_SESSION['message'] = $message;
}
*/
/*
	Function to set a flash session message

function set_alert($message , $section = 'success') 
{
	$_SESSION['message'][$section][] = $message;
}
*/
/*
function get_alert($section = 'success')
{
	
}
*/
/**
	Class Library to get uploaded files
*/
class FileUpload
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
	/*
		Constructor
	*/
	function __construct($index , $types = false , $maxsize = 0)
	{
		if(preg_match('@(.*?)\[(\d+)\]\[(.*?)\]@' , $index, $data))
		{
			/*
				documents[1][file]
			*/
			
			$file = $_FILES[$data[1]];
			
			//First get the file infos
			$this->type  = $file['type'][$data[2]][$data[3]];
			$this->error = $file['error'][$data[2]][$data[3]];
			$this->name  = $file['name'][$data[2]][$data[3]];
			$this->tmp_name = $file['tmp_name'][$data[2]][$data[3]];
		}
		else
		{
			//First get the file infos
			$this->type  = $_FILES[$index]['type'];
			$this->error = $_FILES[$index]['error'];
			$this->name  = $_FILES[$index]['name'];
			$this->tmp_name = $_FILES[$index]['tmp_name'];
			
			$this->_properties = $_FILES[$index];
		}
		
		//Size in kb
		$this->size = round($_FILES[$index]['size'] / 1024 , 2);
		
		#MimeTypes
		$this->mimes = array(
								'gif'  => array('image/gif'),
								'jpg'  => array('image/jpeg' , 'image/pjpeg'),
                                'jpeg' => array('image/jpeg'),
                                'jpe'  => array('image/jpeg'),
                                'bmp'  => array('image/bmp'),
                                'png'  => array('image/png'),
                                'tif'  => array('image/tiff'),
                                'tiff' => array('image/tiff'),
                                'swf'  => array('application/x-shockwave-flash'),
                                'csv'  => array('text/csv')
                             );
		#Prepare an array of allowed mime types from allowed file extensions
		$allowed_types = array();
		
		foreach($types as $type) 
		{
			$allowed_types = array_merge($allowed_types , $this->mimes[$type]);
		}
		
		$this->allowed_file_types = $allowed_types;
		$this->allowed_max_size = $maxsize;
	}
	function get_properties()
	{
		return $this->_properties;
	}
	/*
		Get the error message of the last operation
	*/
	function get_error() {
		return $this->error_msg;
	}
	/*
		Check whether a real upload took place or not
	*/
	function is_upload() 
	{
		if($this->error == UPLOAD_ERR_NO_FILE)
		{
			return false;
		}
		else
		{
			return true;
		}
	}
	/*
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
	/*
		Function to save the file to a path
	*/
	function save_file($path  , $overwrite = 1) 
	{
		if(!$this->is_fine())
		{
			$this->error_msg = "File Not Fine - ".$this->error_msg;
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
			$this->error_msg = "Directory is not writeable : ".dirname($path);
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
	/*
		Function to get the file name
	*/
	function get_name() 
	{
		return $this->name;
	}
}

/**
	Function to emulate register_globals off on servers where it is on
*/
function unregister_GLOBALS()
{
    if (!ini_get('register_globals')) {
        return;
    }

    // Might want to change this perhaps to a nicer error
    if (isset($_REQUEST['GLOBALS']) || isset($_FILES['GLOBALS'])) {
        die('GLOBALS overwrite attempt detected');
    }

    // Variables that shouldn't be unset
    $noUnset = array('GLOBALS',  '_GET',
                     '_POST',    '_COOKIE',
                     '_REQUEST', '_SERVER',
                     '_ENV',     '_FILES');

    $input = array_merge($_GET,    $_POST,
                         $_COOKIE, $_SERVER,
                         $_ENV,    $_FILES,
                         isset($_SESSION) && is_array($_SESSION) ? $_SESSION : array());
    
    foreach ($input as $k => $v) {
        if (!in_array($k, $noUnset) && isset($GLOBALS[$k])) {
            unset($GLOBALS[$k]);
        }
    }
}




/**
	Get the location of an ip
*/
function locate_ip($ip)
{
	$d = file_get_contents("http://www.ipinfodb.com/ip_query.php?ip=$ip&output=xml");
 
	//Use backup server if cannot make a connection
	if (!$d){
		$backup = file_get_contents("http://backup.ipinfodb.com/ip_query.php?ip=$ip&output=xml");
		$answer = new SimpleXMLElement($backup);
		if (!$backup) return false; // Failed to open connection
	}else{
		$answer = new SimpleXMLElement($d);
	}
 
	$country_code = $answer->CountryCode;
	$country_name = $answer->CountryName;
	$region_name = $answer->RegionName;
	$city = $answer->City;
	$zippostalcode = $answer->ZipPostalCode;
	$latitude = $answer->Latitude;
	$longitude = $answer->Longitude;
	$gmtoffset = $answer->Gmtoffset;
	$dstoffset = $answer->Dstoffset;
 
	//Return the data as an array
	return array('ip' => $ip, 'country_code' => $country_code, 'country_name' => $country_name, 'region_name' => $region_name, 'city' => $city, 'zippostalcode' => $zippostalcode, 'latitude' => $latitude, 'longitude' => $longitude, 'gmtoffset' => $gmtoffset, 'dstoffset' => $dstoffset);
}
/**
	Get the browser of a given user agent string
*/
function user_browser($sig) 
{
	#Google Chrome
	if( preg_match('@Chrome\/(\d+?\.\d+?\.\d+?\.\d+?)\s@' , $sig , $matches ) > 0 )
		$browser = "Google Chrome {$matches[1]}";
	#Internet Explorer 6.0
	else if(strstr($sig, "MSIE 6.0"))
		$browser = "Internet Explorer 6.0";
	#Internet Explorer 7.0
	else if(strstr($sig, "MSIE 7.0"))
		$browser = "Internet Explorer 7.0";
	#Internet Explorer 7.0
	else if(strstr($sig, "MSIE 8.0"))
		$browser = "Internet Explorer 8.0";
	#Mozilla Firefox
	else if( preg_match('@Firefox\/(\d+?\.\d+?\.\d+?)@' , $sig , $matches ) > 0)
		$browser = "Mozilla Firefox {$matches[1]}";
	#Epiphany
	else if( preg_match('@Epiphany\/(\d+?\.\d+?)\s@' , $sig , $matches ) > 0)
		$browser = "Epiphany {$matches[1]}";
	#Apple Safari
	else if(strstr($sig, "Safari"))
		$browser = "Apple Safari";
	#Opera
	else if(strstr($sig, "Opera"))
		$browser = "Opera";
	#K-Meleon
	else if( preg_match ( '@(K-Meleon)/(\d+?\.\d+?\.\d+?)@' , $sig , $matches ) > 0 )
		$browser = $matches[1]." ".$matches[2];		
	else
		$browser = $sig;
	#Return the browser string
	return $browser;	
}
/**
	Get the OS of a given user agent string
*/
function get_os($sig) 
{	
	#Windows XP
	if(strstr($sig, "NT 5.1"))
		$os = "Windows XP";
	#Windows 2000
	else if(strstr($sig, "NT 5.0"))
		$os = "Windows 2000";
	#Windows Vista
	else if(strstr($sig, "NT 6.0"))
		$os = "Windows Vista";
	#Linux
	else if(stristr($sig , 'Linux i686'))
		$os = "Linux";
	#Ubuntu
	else if(preg_match('@Ubuntu\/(.*?)\s@' , $sig , $data))
		$os = "Ubuntu {$data[1]}";
	#Windows 98
	else if(stristr($sig , 'Windows 98'))
		$os = "Windows 98";
	#No Match
	else
		$os = $sig;
	return $os;		
}
//End of utils helper

function is_ajax_request()
{
	if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest')
	{
		return true;
	}
	
	if($_POST['http_x_requested_with'] == 'xmlhttprequest')
	{
		return true;
	}
	
	return false;
}

/**
	Check if script is being run from cli
	
	php_sapi_name gives cgi-fcgi
	STDIN is false
	
	on a fcgi server , as tested on vpm.info , hence cannot rely on them
	
	http://php.net/manual/en/function.php-sapi-name.php
	has a mention of this issue in first comment
*/
function is_cli()
{
	//php_sapi_name() == 'cli' and defined('STDIN')
	
	if( empty($_SERVER['REMOTE_ADDR']) and !isset($_SERVER['HTTP_USER_AGENT']) and count($_SERVER['argv']) > 0) 
	{
    	return true;
    } 
	
	return false;
}

function cli_echo($msg)
{
	if(defined('STDIN') ) 
	{
		echo $msg;
	}
	else 
	{
  		//to log files
  	}
}

/**
	@brief
	Generic function to detect mime type of a file
*/
function get_mime($file) 
{
  	//First check finfo extension
  	if (function_exists("finfo_file")) 
  	{
    	$finfo = finfo_open(FILEINFO_MIME_TYPE); // return mime type ala mimetype extension
    	$mime = finfo_file($finfo, $file);
    	finfo_close($finfo);
    	return $mime;
  	}
  	
  	//Check mime_content_type function
  	else if (function_exists("mime_content_type")) 
  	{
    	return mime_content_type($file);
  	}
  	
  	//Try running the file system command
  	else if (!stristr(ini_get("disable_functions"), "shell_exec")) 
  	{
		// http://stackoverflow.com/a/134930/1593459
		$file = escapeshellarg($file);
		$mime = shell_exec("file -bi " . $file);
		return $mime;
  	} 
  	
  	//Nothing worked, just return false
  	else 
  	{
    	return false;
  	}
}