<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Viraat Download Helpers
 *
 * @package		Viraat
 * @subpackage	Helpers
 * @category	Helpers
 * @author		ExpressionEngine Dev Team
 * @link		http://omikron.in
 */

// ------------------------------------------------------------------------

/**
 * Force Download
 *
 * Generates headers that force a download to happen
 *
 * @access	public
 * @param	string	filename
 * @param	mixed	the data to be downloaded
 * @return	void
 */	
if ( ! function_exists('force_download'))
{
	function force_download($filename = '', $data = '')
	{
		if ($filename == '' OR $data == '')
		{
			return FALSE;
		}

		// Try to determine if the filename includes a file extension.
		// We need it in order to set the MIME type
		if (FALSE === strpos($filename, '.'))
		{
			return FALSE;
		}
	
		// Grab the file extension
		$x = explode('.', $filename);
		$extension = end($x);

		// Load the mime types , if not available then dont complain
		@include(APPPATH.'config/mimes.php');
	
		// Set a default mime if we can't find it
		if ( ! isset($mimes[$extension]))
		{
			$mime = 'application/octet-stream';
		}
		else
		{
			$mime = (is_array($mimes[$extension])) ? $mimes[$extension][0] : $mimes[$extension];
		}
	
		// Generate the server headers
		if (strstr($_SERVER['HTTP_USER_AGENT'], "MSIE"))
		{
			header('Content-Type: "'.$mime.'"');
			header('Content-Disposition: attachment; filename="'.$filename.'"');
			header('Expires: 0');
			header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
			header("Content-Transfer-Encoding: binary");
			header('Pragma: public');
			header("Content-Length: ".strlen($data));
		}
		else
		{
			header('Content-Type: "'.$mime.'"');
			header('Content-Disposition: attachment; filename="'.$filename.'"');
			header("Content-Transfer-Encoding: binary");
			header('Expires: 0');
			header('Pragma: no-cache');
			header("Content-Length: ".strlen($data));
		}
	
		exit($data);
	}
}

/**
 * download_file
 *
 * Generates headers that force a download to happen
 *
 * @access	public
 * @param	string	filename
 * @param	mixed	the data to be downloaded
 * @return	void
 */	
function download_file($file_path , $file_name = '')
{
	#Check whether its a file
	if(is_file($file_path)) 
	{
		/*
			Do any processing you'd like here:
			1.  Increment a counter
			2.  Do something with the DB
			3.  Check user permissions
			4.  Anything you want!
		*/
	
		// required for IE , switch off zlib output compression
		if(ini_get('zlib.output_compression')) 
		{ 
			ini_set('zlib.output_compression', 'Off');	
		}
		
		$ext = strtolower(substr(strrchr($file_path,'.'),1));
		if(!strlen($ext))
		{
			$ext = strtolower(substr(strrchr($file_name,'.'),1));
		}
		// Load the mime types , if not available then dont complain
		@include(APPPATH.'config/mimes.php');
	
		// Set a default mime if we can't find it
		if ( ! isset($mimes[$ext]))
		{
			$mime = 'application/octet-stream';
		}
		else
		{
			$mime = (is_array($mimes[$ext])) ? $mimes[$ext][0] : $mimes[$ext];
		}
		//$mime = 'application/force-download';
		
		/*#Get the mime type
		switch($extension)
		{
			case 'pdf': $mime = 'application/pdf'; break;
			case 'zip': $mime = 'application/zip'; break;
			case 'jpeg':
			case 'jpg': $mime = 'image/jpg'; break;
			default: $mime = 'application/force-download';
		}*/
		
		$file_name = (strlen($file_name)) ? $file_name : basename($file_path);
		
		#Start sending headers
		header('Pragma: public'); 	// required
		header('Expires: 0');		// no cache
		header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
		header('Last-Modified: '.gmdate ('D, d M Y H:i:s', filemtime ($file_path)).' GMT');
		header('Cache-Control: private',false);
		header('Content-Type: '.$mime);
		header('Content-Disposition: attachment; filename="'.basename($file_name).'"');
		header('Content-Transfer-Encoding: binary');
		header('Content-Length: '.filesize($file_path));	// provide file size
		header('Connection: close');
		
		#Now echo the file
		readfile($file_path);		// push it out
		exit();
	}
}


/* End of file download_helper.php */
/* Location: ./system/helpers/download_helper.php */
