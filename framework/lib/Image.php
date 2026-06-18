<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Viraat
 *
 * An open source application development framework for PHP 4.3.2 or newer
 *
 * @package		Viraat
 * @author		Omikron Team
 * @copyright	Copyright (c) 2008 - 2009, Omikron Technologies
 * @license		http://www.omikron.in/viraat/license.html
 * @link		http://omikron.in
 * @since		Version 1.0
 * @filesource
 */

// ------------------------------------------------------------------------

/**
 * Viraat Hooks Class
 *
 * Provides a mechanism to extend the base system without hacking.  Most of
 * this class is borrowed from Paul's Extension class in ExpressionEngine.
 *
 * @package		Viraat
 * @subpackage	Libraries
 * @category	Libraries
 * @author		ExpressionEngine Dev Team
 * @link		http://codeigniter.com/user_guide/libraries/encryption.html
 */
class Image 
{
	private $img_path;
	private $new_img;
	private $img_res;
	
	//Constructor - Open the image specified by the path
	function __construct() 
	{
		//Nothing
	}
	
	//Constructor - Open the image specified by the path
	function load($path) 
	{
		$this->img_path = $path;
		//Now open the image using imagecreatefrom	
		$imageTmp = imagecreatefromjpeg ($path);	//try jpg
		if(!$imageTmp)
		{
			$imageTmp = imagecreatefromgif ($path);	//try gif
		}
		if(!$imageTmp)
		{
			$imageTmp = imagecreatefrompng ($path);	//try png
		}
		$this->img_res = $imageTmp;
		$this->new_img = $imageTmp;
	}
	
	/**
		Resize an image to a given width and height
	*/
	function resize($toWidth , $toHeight) 
	{
    	$originalImage = $this->img_path;
    	
    	//Get the original geometry and calculate scales
		list($width, $height) = getimagesize($originalImage);
		$xscale=$width/$toWidth;
		$yscale=$height/$toHeight;
		
		//Recalculate new size with default ratio
		if ($yscale > $xscale) 
		{
			$new_width = round($width * (1/$yscale));
			$new_height = round($height * (1/$yscale));
		}
		else 
		{
			$new_width = round($width * (1/$xscale));
			$new_height = round($height * (1/$xscale));
		}
	
		//Resize the original image
		$imageResized = imagecreatetruecolor($new_width, $new_height);
		/*
		$imageTmp = imagecreatefromjpeg ($originalImage);	//try jpg
		
		if(!$imageTmp)
			$imageTmp = imagecreatefromgif ($originalImage);	//try gif
		
		if(!$imageTmp)
			$imageTmp = imagecreatefrompng ($originalImage);	//try png
		*/	
		imagecopyresampled($imageResized, $this->img_res , 0 , 0 , 0 , 0 , $new_width , $new_height , $width , $height);
		
		//Store the new image resource in a class variable
		$this->new_img = $imageResized;
		
		return true;
	}
	
	/**
	Resize an image to a given width and height
	New format is checked from the destination path
	*/
	function resize_image($src , $dest , $toWidth , $toHeight , $options = array()) 
	{
		if(!file_exists($src))
		{
			$this->_set_error("$src file does not exist");
			return false;
		}
		
		//OPEN THE IMAGE INTO A RESOURCE
		$img = imagecreatefromjpeg ($src);	//try jpg
		
		if(!$img)
		{
			$img = imagecreatefromgif ($src);	//try gif
		}
		
		if(!$img)
		{
			$img = imagecreatefrompng ($src);	//try png
		}
		
		if(!$img)
		{
			$this->_set_error("Could Not create image resource $src");
			return false;
		}
		
		//ORIGINAL DIMENTIONS
		list( $width , $height ) = getimagesize( $src );
		
		//ORIGINAL SCALE
		$xscale=$width/$toWidth;
		$yscale=$height/$toHeight;
		
		//NEW DIMENSIONS WITH SAME SCALE
		if ($yscale > $xscale) 
		{
			$new_width = round($width * (1/$yscale));
			$new_height = round($height * (1/$yscale));
		}
		else 
		{
			$new_width = round($width * (1/$xscale));
			$new_height = round($height * (1/$xscale));
		}
		
		//NEW IMAGE RESOURCE
		if(!($imageResized = imagecreatetruecolor($new_width, $new_height)))
		{
			$this->_set_error("Could not create new image resource of width : $new_width , height : $new_height");
			return false;
		}
		
		//RESIZE IMAGE
		if(! imagecopyresampled($imageResized, $img , 0 , 0 , 0 , 0 , $new_width , $new_height , $width , $height))
		{
			$this->_set_error("Resampling failed");
			return false;
		}
		
		//STORE IMAGE INTO DESTINATION
		if(! imagejpeg($imageResized , $dest))
		{
			$this->_set_error("Could not save new file");
			return false;
		}
		
		//Free the memory
		imagedestroy($img);
		imagedestroy($imageResized);
		
		return true;
	}
	
	function _set_error($message)
	{
		$this->_error = $message;
	}
	
	function get_error()
	{
		return $this->_error;
	}
	
	//Save image to a new path as a jpg
	function save($path) 
	{	
		#Save New Image
		return imagejpeg($this->new_img , $path);
		//return true;
	}
	
	function createBorder($img,$x,$y){
		
		// Create image base 
		$image           = imagecreatetruecolor($x,$y);
		$backgroundColor = imagecolorallocate($image,255,255,255);
		$borderColor     = imagecolorallocate($image,50,50,50);
		
		imagefill($image,0,0,$backgroundColor);
		imagerectangle($image,0,0,$x-1,$y-1, $borderColor);
	
		$width  = imagesx($img);
		$height = imagesy($img);
		
		imagecopymerge($image,$img,($x-$width)/2,($y-$height)/2,0,0,$width,$height,100);
	
		return $image;
	}
	
	
	function DropShadow($shadowSize=5){
	
		$img = $this->img_res;
		
		// Set the new image size  
		$width  = imagesx($img)+$shadowSize;
		$height = imagesy($img)+$shadowSize;
		
		$image = imagecreatetruecolor(imagesx($img)+$shadowSize, imagesy($img)+$shadowSize);
		
		//The code here has been changed by me 149 179 and 222 shud be 255 - have fun
		for ($i = 0; $i < 10; $i++){
			$colors[$i] = imagecolorallocate($image , 255-($i*25) , 255-($i*25) ,255-($i*25));
		}
		
		// Create a new image
		imagefilledrectangle($image, 0,0, $width, $height, $colors[0]);
		
		// Add the shadow effect
		for ($i = 0; $i < count($colors); $i++) {
			imagefilledrectangle($image, $shadowSize, $shadowSize, $width--, $height--, $colors[$i]);
		}
		
		// Merge with the original image
		imagecopymerge($image, $img, 0,0, 0,0, imagesx($img), imagesy($img), 100);
		
		$this->new_img = $image;
		return true;
	
	}
	
	/**
		Output the image in various formats
	*/
	function output($type = 'jpg') 
	{	
		//output as jpg
		if($type == 'jpg')
		{
			header('Content-type: image/jpeg');
    		imagejpeg($this->new_img);
    		exit;
    	}
    	
    	//output as png
    	if($type == 'png')
		{
			header('Content-type: image/png');
    		imagepng($this->new_img);
    		exit;
    	}
    	
    	//output as gif
    	
    	//output as bmp
	}
	
	function get_base64($type = 'jpg')
	{
		if($type == 'jpg')
		{
			ob_start();
				imagejpeg($this->new_img , null , 100);
			
			$contents = ob_get_clean();
			
			$base64 = base64_encode($contents);
			
			return $base64;
		}
	}
}


// END CI_Hooks class

/* End of file Hooks.php */
/* Location: ./system/libraries/Hooks.php */