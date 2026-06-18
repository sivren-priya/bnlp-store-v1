<?php

/**
	Resize an image to a given width and height
	
	New format is checked from the destination path
	
	@Author Prasshhant Pugalia
	@param src Source path
	@param dest Destination path
	@param toWidth Width of the resized image
	@param toHeight Height of the resized image
	@param options Array of options. Currently NON FUNCTIONAL
	@todo Explain auto scaling and aspect ration in comments
	@return 
*/
function resize_image($src, $dest, $toWidth, $toHeight, $options = array()) 
{
	if(!file_exists($src))
	{
		die("$src file does not exist");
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
		die("Could Not create image resource $src");
	}
	
	//ORIGINAL DIMENTIONS
	list( $width, $height ) = getimagesize( $src );
	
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
		die("Could not create new image resource of width : $new_width, height : $new_height");
	}
	
	//RESIZE IMAGE
	if(! imagecopyresampled($imageResized, $img, 0, 0, 0, 0, $new_width, $new_height, $width, $height))
	{
		die('Resampling failed');
	}
	
	//STORE IMAGE INTO DESTINATION as PNG
	if(! imagepng($imageResized, $dest))
	{
		die("Could not save new file");
	}
	
	//Free the memory
	imagedestroy($img);
	imagedestroy($imageResized);
	
	return true;
}

/**
	Check if a path is an image or not
	
	@Author Prasshhant Pugalia
	@param path Image path
	@return Boolean
*/
function is_image($path)
{
	/*//OPEN THE IMAGE INTO A RESOURCE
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
		return false;
	}
	*/
	/*
		mpeg videos are detected as IMAGETYPE_ICO !!
	*/
	$a = getimagesize($path);
	$image_type = $a[2];
	
	if(in_array($image_type, array(IMAGETYPE_GIF, IMAGETYPE_JPEG ,IMAGETYPE_PNG, IMAGETYPE_BMP)))
	{
		return true;
	}
	return false;
}
/*
[IMAGETYPE_GIF] => 1
[IMAGETYPE_JPEG] => 2
[IMAGETYPE_PNG] => 3
[IMAGETYPE_SWF] => 4
[IMAGETYPE_PSD] => 5
[IMAGETYPE_BMP] => 6
[IMAGETYPE_TIFF_II] => 7
[IMAGETYPE_TIFF_MM] => 8
[IMAGETYPE_JPC] => 9
[IMAGETYPE_JP2] => 10
[IMAGETYPE_JPX] => 11
[IMAGETYPE_JB2] => 12
[IMAGETYPE_SWC] => 13
[IMAGETYPE_IFF] => 14
[IMAGETYPE_WBMP] => 15
[IMAGETYPE_JPEG2000] => 9
[IMAGETYPE_XBM] => 16
[IMAGETYPE_ICO] => 17
[IMAGETYPE_UNKNOWN] => 0
[IMAGETYPE_COUNT] => 18

*/
//END OF IMAGE HELPER

/**
	image uri to be used as src in an image
	useful in pdfs
	
	note
	mime_content_type doesnt exist on some systems , found problem in 5.2.19
*/
function image_uri($path , $width , $height , $mime = null)
{
	//if file exists and is an image
	if(file_exists($path) and is_image($path))
	{
		$img = load_class('Image');
		
		$img->load($path);
		
		$img->resize($width , $height);
		
		if($mime == null and function_exists('mime_content_type'))
		{
			$mime = mime_content_type($path);
		}
		
		$base64 = $img->get_base64();
		
		return "data:$mime;base64,$base64";
	}
	
	return '';
}