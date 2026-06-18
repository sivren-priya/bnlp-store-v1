<?php
/**
	Standard Controller for Database Backup and Restore
*/

class db extends Controller
{
	function __construct()
	{
		parent::Controller();
		
		$path = HOMEPATH.'/backups/';
		
		if(! is_writable( $path ))
		{
			flash_message('info' , "$path is not writable. It is not possible to take backups");
		}
	}
	
	function set_backup_path()
	{
		//$backup_dir = 
	}
	
	function index()
	{
		$this->backup();
	}
	
	/**
		Method to take a backup file of the database
	*/
	function backup()
	{	
		$this->check_permission(__METHOD__);
		
		if ($_POST['submit'] == "Backup Now") 
		{
			$type = $_POST['type'];
			
			if($type == 'full')
			{
				$path = $this->db_backup(HOMEPATH.'/backups', true);
			}
			else if($type == 'optimum')
			{
				$path = $this->db_backup(HOMEPATH.'/backups', false);
			}
			
			if(!$path)
			{
				flash_message('error' , $this->db->get_custom_error());
			}
			else
			{
				//$url = site_url("helper/file_download?path=".urlencode($path)."&upload_name=backup.zip");
				$a = pathinfo($path);
				$file = $a['basename'];
				
				$url = site_url("db/download/".urlencode($file));
				
				//$download_link = "<a href=\"" . BASEURL.'/'.str_replace(HOMEPATH , '' , $path). "\">Download Backup File</a>";
				$download_link = "<a href=\"$url\">Download Backup File</a>";
				flash_message("Backup was created successfully - $download_link");
			}
		}
		
		$this->load->view('db/backup' , $data);
	}
	
	/**
		@brief
		Download a specific backup file
	*/
	function download($name)
	{
		$path = HOMEPATH.'/backups/' . $name;
		$this->load->helper('download');
		
		download_file($path , $name);
	}
	
	/**
		Method to restore database
		Takes a zip file , which should contain the backup.sql
	*/
	function restore()
	{
		$this->check_permission(__METHOD__);
		
		//If user wants to restore
		if ($_POST['submit'] == "Restore Now") 
		{
			//Get Restore file and save it
			$restore = new FileUpload('restore' , array('zip') , 1048576);
			
			//Now start Error checking and in last else enter in the database
			if($restore->is_upload() && !$restore->save_file('tmp/'.$restore->get_name())) 
			{
				flash_message('error' , $restore->get_error() );
			}
			else
			{
				$path = 'tmp/'.$restore->get_name();
				$this->db->restore($path);
				
				unlink($path);
				flash_message('success' , 'Restore Completed successfully');
				
			}
			
		}
		$this->load->view('db/restore');
	}
	
	/**
		@brief
		Worker function to take backup
	*/
	function _backup()
	{
		//$path = $this->db->backup( HOMEPATH.'/backups' );
		$path = $this->db_backup( HOMEPATH.'/backups' );
		
		if(!$path)
		{
			$status = "Backup failed : ".$this->db->error_message().$this->db->get_custom_error();
			
			$this->status = $status;
			
			return false;
		}
		
		else
		{
			$this->backup_path = $path;
			$status = "Database backup successful at $path";
			
			$this->status = $status;
			
			return true;
		}
		
		
		
		//return $status;
	}
	
	/**
		@brief
		Custom function to take database backup
	*/
	function db_backup( $dir, $audit_log = false ) 
	{
		$db_username = DB_USERNAME;
		$db_password = DB_PASSWORD;
		$db_name = DB_NAME;
		$db_host = DB_HOST;
		
		//PREPARE THE FILENAME USING DATA TIME 
		$suffix = date('Y-m-d-h-i-s-a');
		$filename = "$dir/backup-$suffix.zip";
		
		//CHECK WHETHER backups FOLDER EXISTS AND IS WRITEABLE
		if(! is_writable($dir))
		{
			$this->set_custom_error('backups directory - '.getcwd()."/$dir is not writable. Please check that backups folder exists and is writable");
			return false;
		}
		
		$dump_path = get_option("path_to_mysqldump");
		
		if($audit_log === false)
		{
			$ignore_audit_log = "--ignore-table=$db_name.vt_audit_log --ignore-table=$db_name.vt_cronlogs";
			//loanapp specific dbs to be ignored
			$ignore_audit_log = "--ignore-table=$db_name.vt_audit_log --ignore-table=$db_name.vt_cronlogs --ignore-table=$db_name.payment_due_report";
			$ignore_audit_log = "--ignore-table=$db_name.vt_audit_log --ignore-table=$db_name.payment_due_report --ignore-table=$db_name.interview_requests --ignore-table=$db_name.audit_report --ignore-table=$db_name.countries --ignore-table=$db_name.db_upgrades --ignore-table=$db_name.diagnostics --ignore-table=$db_name.po_postcodes --ignore-table=$db_name.po_streets --ignore-table=$db_name.vt_cronlogs";

		}
		if($db_host)
		{
			$host_clause = "-h $db_host";
		}
		
		$mysqldump_command = $dump_path."mysqldump $host_clause --user=$db_username --password='$db_password' --opt $ignore_audit_log $db_name > $dir/backup.sql";
		$mysqldump_command2 = $dump_path."mysqldump $host_clause --user=$db_username --password='######' --opt $ignore_audit_log $db_name  > $dir/backup.sql";
		
		//Execute the command to create backup sql file
		$o = terminal($mysqldump_command);
		
		if($o['status'] != 0)
		{
			$this->set_custom_error("Command was : $mysqldump_command2 Terminal output : " . $o['output']);
			return false;
		}
		
		//Check if the sql file was created successfully
		if(!file_exists("$dir/backup.sql"))
		{
			$this->set_custom_error("$dir/backup.sql was not created. Please check. Command was : $mysqldump_command2 Terminal output was : " . $o['output']);
			return false;
		}
		
		//Now zip that file
		$zip = new ZipArchive();
		
		if ($zip->open($filename, ZIPARCHIVE::CREATE) !== TRUE) 
		{
			$this->set_custom_error("Failed to create zip archive $filename");
			return false;
		}
		
		$zip->addFile("$dir/backup.sql" , "backup.sql");
		$zip->close();
		
		#Now delete the .sql file
		if(! unlink("$dir/backup.sql"))
		{
			$this->set_custom_error("$dir/backup.sql temp file was not deleted. Please check");
			return false;
		}
		
		//Return the path to the zip backup file
		return $filename;
	}
	
	/**
		@brief
		Function to take automatic backups from cron and email them if needed as attachments
	*/
	function auto_backup()
	{
		//First take a backup
		$this->_backup();
		
		//$this->backup_path has the backup file , email it if necessary
		
		$emails = get_option('dbbackup_email');
		
		//Now prepare an email please
		
		$sys = SYSTEM;
		$db_name = DB_NAME;
		$subject = "Database backup from system : " . SYSTEM;
		$message = "
			Database : $db_name<br />
			System : $sys<br />
			<br />
			Please check the attachment for the database backup file.
		";
		
		//The database backup as attachment :)
		$attachments = array( 
			array(
				'path' => $this->backup_path ,
				'name' => pathinfo( $this->backup_path , PATHINFO_BASENAME ) ,
			) ,
		);
		
		$recipients = explode(',' , $emails);
		
		//Now send the email using the helper
		$this->load->helper('email');
		
		$options = array(
			'subject' => $subject ,
			'message' => $message ,
			
			'email_from' => $sys ,
			
			'recipient' => $recipients ,
			
			//'smtp_name' => $r['smtp_name'] , 
			'smtp_name' => 'direct' , 
			
			/*
			'smtp_name' => 'gmail' , 
			'smtp_details' => array(
				'require_auth' => '1' , 
				'encryption' => 'tls' ,
				'host' => 'smtp.gmail.com' ,
				'port' => 587 ,
				'username' => '' ,
				'password' => '' ,
			) ,
			*/
			
			'attachments' => $attachments ,
		);
		
		//This calls the email helper
		return Email::send($options);
	}

	function set_custom_error($message)
	{
		$this->_error = $message;
	}
}
