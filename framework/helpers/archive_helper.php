<?php
/**
	Zip compress a file
	@author Prasshhant Pugalia, Puneet Pugalia
	@param string src Source path - The source file to add in the zip archive - can also be an array for multiple files
	@param string dest Destination path - the zip file that will be created
	@param string filename Filename inside the zip(By default its the BASE NAME) - can also be an array for multiple files
	@return Nothing
*/
function zip_compress($src , $dest , $filename = '')
{
	//Now zip that file
	$zip = new ZipArchive();
	
	if ( $zip->open($dest , ZIPARCHIVE::CREATE) !== TRUE ) 
	{
		//$this->set_custom_error("Failed to create zip archive $filename");
		return false;
	}
	
	//The name of file inside the zip
	
	if(!is_array($src)) $src = array($src);
	if(!is_array($filename)) $filename = array($filename);
	
	foreach($src as $k => $s)
	{
		if($filename[$k] == '')
		{
			$f = pathinfo($s , PATHINFO_BASENAME);
		}
		else
		{
			$f = $filename[$k];
		}
		$zip->addFile($s , $f);
	}
	$zip->close();
}

/**
	Gzip a file
	@author 
	@param src Source path
	@param dest Destination path
	@return Nothing
*/
function gz_compress($src , $dest)
{
	//Now zip that file
	$zp = gzopen( $dest , "w9" );

	// write string to file
	gzwrite($zp, file_get_contents($src));

	// close file
	gzclose($zp);
}

/**
	Bzip2 a file
	@author 
	@param src Source path
	@param dest Destination path
	@return Nothing
*/

function bzip_compress($src , $dest)
{
	// open file for writing
	$bz = bzopen($dest , "w");
	
	// write string to file
	bzwrite($bz, file_get_contents($src) );
	
	// close file
	bzclose($bz);
}
