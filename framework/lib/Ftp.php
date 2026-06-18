<?php
/**
	Class Library to work with FTP
*/
class Ftp
{
	function connect($server, $username, $password)
	{
		if(!$connection = ftp_connect($server))
		{
			die("Failed to connect to FTP.");
		}
		else
		{
			if(!ftp_login($connection, $username, $password))
			{
				die("Failed to loginto the FTP");
			}
			else
			{
				ftp_pasv($connection, true);
				ftp_chdir($connection, '/public_html');
				$this->connection = $connection;
			}
		}
	}
	
	function download($source, $destination)
	{
		if(!ftp_get($this->connection, $destination, $source, FTP_BINARY))
		{
			die("Failed to download specified file");
		}
	}
	
	function upload()
	{
	
	}
	
	function close()
	{
		ftp_close($this->connection);
	}

}
