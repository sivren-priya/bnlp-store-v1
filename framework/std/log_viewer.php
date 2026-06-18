<?php

/**
	Log viewer class for viewing
	1. General logs in tmp/logs
	2. Database logs in tmp/dblogs
*/
class log_viewer extends Controller
{
	function __construct()
	{
		parent::Controller();
	}
	
	/**
		View general logs
	*/
	function general($filename)
	{
		$o = '';
		if(strlen($filename))
		{
			$path = HOMEPATH."/tmp/logs/$filename.php";
			
			if(file_exists($path))
			{
				$o .= '<textarea style="width:100%; height:450px;">'. htmlentities( file_get_contents($path) , ENT_QUOTES , CHARSET) . '</textarea>';
				$title = 'Database Log : '.$filename;
			}
			else
			{
				$title = 'File Not Found';
			}
		}
		else
		{
			foreach (glob(HOMEPATH.'/tmp/logs/*.php') as $filename) 
			{
				$o .= "<a href=\"".site_url('log_viewer/general/'.pathinfo($filename , PATHINFO_FILENAME))."\">$filename</a> size " . filesize($filename) . "<br /><br />\n";
			}
			
			$title = 'General Log Files';
		}
		
		$data = array('content' => $o , 'title' => $title);
		$this->load->view('basict' , $data);
	}
	
	/**
		view the database log files
	*/
	function database($filename)
	{
		$o = '';
		if(strlen($filename))
		{
			$path = HOMEPATH."/tmp/dblogs/$filename.php";
			
			if(file_exists($path))
			{
				$o .= "<textarea style=\"width:100%; height:450px;\">";
				$o .= htmlentities( file_get_contents($path) , ENT_QUOTES , CHARSET);
				$o .= "</textarea>";
				
				$title = 'Database Log : '.$filename;
			}
			else
			{
				$title = 'File Not Found';
			}
		}
		else
		{
			foreach (glob(HOMEPATH.'/tmp/dblogs/*.php') as $filename) 
			{
				$o .= "<a href=\"".site_url('log_viewer/database/'.pathinfo($filename , PATHINFO_FILENAME))."\">$filename</a> size " . filesize($filename) . "<br /><br />\n";
			}
			$title = 'Database Log Files';
		}
		
		$data = array('content' => $o , 'title' => $title);
		$this->load->view('basict' , $data);
	}
}