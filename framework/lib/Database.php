<?php
/**
	Database class using mysqli
	@authors Prasshhant Pugalia, Puneet Pugalia
*/
class Database 
{
	//DB Configuration parameters
	private $host = DB_HOST;
	private $username = DB_USERNAME;
	private $password = DB_PASSWORD;
	private $db = DB_NAME;
	private $charset = 'UTF8';
	
	#Connection object to be used in this object
	var $connection;
	
	/**
		Constructor
		
		Automatically connects to the database using the required parameters using _connect()
		@author Prasshhant Pugalia
		@param host Hostname. Generally Localhost
		@param username DB or MySQL username
		@param password DB or MySQL password
		@param db Name of the database
		@param charset Charset of the connection
	*/
	function __construct( $config ) 
	{
		foreach(array('host' , 'port' , 'username' , 'password' , 'db' , 'charset') as $a)
		{
			$this->$a = isset($config[$a]) ? $config[$a] : $this->$a;
		}
		
		//Now connect
		$this->_connect();
		
		//The query log
		/*$this->_log = array();*/
		
		$this->query_log = array();
		
		$this->_log_file_path = HOMEPATH.'/tmp/dblogs/';
		$this->file_logging = true;
	}
	
	/**
		Set the timezone according to the application
	*/
	function set_time_zone()
	{
		if( !mysqli_query($this->connection , "SET `time_zone` = '".date('P')."'") )
		{
			die('Failed to set timezone'."SET `time_zone` = '".date('P e')."'");
		}
	}
	
	/**
		Creates a MySQL connection
		@author Prasshhant Pugalia
		@return MySQL Connection object or error message
	*/
	function _connect()
	{
		//Attempt to connect to database
		$c = mysqli_connect($this->host , $this->username, $this->password);
		
		#Check connection validity
		if (!$c) 
		{
			die ("Could not connect to the database host: <br />". mysqli_connect_error());
		}
		
		$this->connection = $c;
		
		//Set the character set of the connection
		if(!mysqli_set_charset ( $c , $this->charset ))
		{
			die('mysqli_set_charset() failed');
		}
		
		//Set the timezone as per this current application - AMAZING TRICKKK!!!!!!!!!!!!!
		if(!mysqli_query($c , "SET `time_zone` = '".date('P')."'"))
		{
			die('Failed to set timezone'."SET `time_zone` = '".date('P e')."'");
		}
		
		//If connection was successful then select the database
		$db_select = mysqli_select_db( $c , $this->db );
		
		//Check database selection validity
		if (!$db_select) 
		{
			die ("Could not select the database: <br /> ". mysqli_error($c) );
		}
		
		return $c;
	}
	
	function connect()
	{
		return $this->_connect();
	}
	
	/**
		Performs a query
		@author Prasshhant Pugalia
		@param query The SQL string
		@return mysqli object with the result set
	*/
	function query($query) 
	{
		//Log the query
		$log = array('query' => $query);
		
		//Record Start time
		$a = microtime(true);
		
		//Do the query
		$result = mysqli_query(  $this->connection , $query);
		
		//Record end time
		$b = microtime(true) - $a;
		
		//Record time taken
		$log['time'] = $b;
		
		if(!$result)
		{
			$this->_error_query = $query;
			
			//record query status
			$log['status'] = false;
		}
		else
		{
			//record query status
			$log['status'] = true;
		}
		
		//Record the log
		//$this->log_query($log);
		
		$this->last_query = $log;
		
		return $result;
	}
	
	/**
		Logs every DB query. If file based logging is enabled then its logged in a text file.
	*/
	function log_query($query)
	{
		$this->query_log[] = $query;
		
		if(count($this->query_log) > 100)
		{
			array_shift($this->query_log);
		}
		
		if($this->file_logging == true)
		{
			$this->write_log($query);
		}
	}
	
	function set_log_file_path($path)
	{
		$this->_log_file_path = $path;
	}
	
	/**
		Database query log of files	
	*/
	function write_log($log)
	{
		$filepath = $this->_log_file_path.'/log-'.date('Y-m-d').EXT;
		
		$message  = '';

		if ( ! file_exists($filepath))
		{
			$message .= "<"."?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed'); ?".">\n\n";
		}

		if ( ! $fp = @fopen($filepath, FOPEN_WRITE_CREATE))
		{
			//die('dang '.$filepath);
			//$this->set_error('FOPEN_WRITE_CREATE not defined');
			return FALSE;
		}

		$message .= '['.date('d/M/Y h:i:s P'). '] - ['.$log['time'].'] - '.$log['query']."\n";

		flock($fp, LOCK_EX);
		fwrite($fp, $message);
		flock($fp, LOCK_UN);
		fclose($fp);

		@chmod($filepath, FILE_WRITE_MODE);
		
		return TRUE;
	}
	
	//Function to perform a query
	function multi_query($query) 
	{
		//Log the query
		$log = array('query' => $query);
		
		//Record Start time
		$a = microtime(true);
		
		//Do the query
		$result = mysqli_multi_query(  $this->connection , $query);
		
		//Record end time
		$b = microtime(true) - $a;
		
		//Record time taken
		$log['time'] = $b;
		
		//Record the log
		//$this->_log[] = $log;
		$this->last_query = $log;
		
		if(!$result)
		{
			$this->_error_query = $query;
		}
		
		return $result;
	}
	
	/**
		Gives the last query executed
	*/
	function last_query()
	{
		return $this->last_query['query'];
	}
	
	/**
		Gives the time of the execution of the last query
	*/
	function last_query_time()
	{
		return $this->last_query['time'];
	}
	
	/**
		Get all result rows as an array from a query
		@author Prasshhant Pugalia
		@param SQL query
		@return An associative array created from the mysqlu object the query returns
	*/
	function rows_assoc($query)
	{
		$rows = array();
		$result = $this->query($query);
		
		if($result == false)
		{
			return false;
		}
		
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$rows[] = $r;
			}
		}
		
		return $rows;
	}
	
	/**
		Get the last error message
	*/
	function error_message()
	{
		return mysqli_error($this->connection);
	}
	
	/**
		Get the last error number
	*/
	function error_number()
	{
		return mysqli_errno($this->connection);
	}
	
	/**
		Return the last query which had an error
	*/
	function error_query()
	{
		return $this->_error_query;
	}
	
	function get_custom_error()
	{
		return $this->_error;
	}
	
	function set_custom_error($message)
	{
		$this->_error = $message;
	}
	
	/**
		Close the database connection
	*/
	function close() 
	{
		mysqli_close($this->connection);
	}
	
	/**
		Function to backup database to a zip file
		@author Prasshhant Pugalia
		@param dir The directory to place the backup file. "backups" by default
	*/
	function backup( $dir = 'backups' ) 
	{
		//PREPARE THE FILENAME USING DATA TIME 
		$suffix = date('Y-m-d-h-i-s-a');
		$filename = "$dir/backup-$suffix.zip";
		
		//CHECK WHETHER backups FOLDER EXISTS AND IS WRITEABLE
		if(! is_writable($dir))
		{
			$this->set_custom_error('backups directory - '.getcwd()."/$dir is not writable. Please check that backups folder exists and is writable");
			return false;
		}
		
		$mysqldump_command = get_option("path_to_mysqldump")."mysqldump --user={$this->username} --password='{$this->password}' --opt {$this->db} > $dir/backup.sql";
		$mysqldump_command2 = get_option("path_to_mysqldump")."mysqldump --user={$this->username} --password='######' --opt {$this->db} > $dir/backup.sql";
		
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
		Function to restore from a file
		@author Prasshhant Pugalia
		@param path The DB backup file path
	*/
	function restore($path) 
	{
		$f = fopen('tmp/temp.sql' , 'w+');
		if(!$f)
		{
			die('Error while creating restore/temp.sql for restoring.');
		}
		
		$zip = new ZipArchive();
		if ($zip->open($path) === TRUE) 
		{
			#Get the backup content
			$sql =	$zip->getFromName('backup.sql');
			#Close the Zip File
			$zip->close();
			#Prepare the sql file
			fwrite($f , $sql);
			fclose($f);
			
			#Now restore from the .sql file
			$command = "mysql --user={$this->username} --password='{$this->password}' --database={$this->db} < tmp/temp.sql";
			exec($command);
			
			#Delete temporary files
			if(! unlink('tmp/temp.sql') )
			{
				die('Error while deleting restore/temp.sql . Please check');
			}
		} 
		else 
		{
			die('Failed to open zip file');
		}
	}
	
	/**
		Get the last insert id
	*/
	function get_last_insert_id() 
	{
		return $this->get_first("SELECT LAST_INSERT_ID()");
	}
	
	//Function to check whether a value exists in some column of some table
	function indb($table , $field , $value) 
	{
		$results = $this->query("SELECT $field FROM $table WHERE $field = '$value' ");
		if(mysqli_num_rows($results))
		{
			return true;
		}
		else	
		{
			return false;
		}
	}
	
	/**
		Get the number of rows in a table
		@param table Table name
		@param where Where clause
		@return the COUNT of rows
	*/
	function get_count($table, $where = '') 
	{
		return $this->get_first("SELECT count(*) FROM $table $where");
	}
	
	/**
		Function to get first element of a query
		@author Prasshhant Pugalia
		@param query SQL query
		@return The value of the first cell of the result set. FALSE if there is any error
	*/
	function get_first($query) 
	{
		//Execute Query
		$result = $this->query($query);
		
		if($result)
		{
			if(mysqli_num_rows($result))
			{
				$r = mysqli_fetch_array($result);
				return $r[0];
			}
		}
		
		return false;
	}
	
	/**
		Directly get first row of a query as an array
	*/
	function get_first_row($query) 
	{
		//Execute Query
		$result = $this->query($query);
		
		if($result)
		{
			if(mysqli_num_rows($result))
			{
				$r = mysqli_fetch_assoc($result);
				return $r;
			}
		}
		
		return false;
	}
	
	/**
		Mysqli escaping of strings
	*/
	function mres($str)
	{
		return mysqli_real_escape_string($this->connection, $str);
	}
	
	/**
		Get N records from a table/view
	*/
	function get($table , $limit)
	{
		$result = $this->query("SELECT * FROM $table LIMIT 0 , $limit");
		return $result;
	}
	
	/*
	function get_where($table = '', $where = null, $limit = null, $offset = null)
	{
		
		
	}
	*/
	/*
	function from($table)
	{
		$this->set_query_params('table' , $table);
	}
	
	function where($where)
	{
		$where = $this->get_query_params('where');
		
		//$this->set_query_params('where' , 
	}
	*/
	/*
	function get_query_params($param)
	{
		return $this->query_params[$param];
	}
	
	function set_query_params($param , $value)
	{
		$this->query_params[$param] = $value;
	}
	*/
	/**
		@brief
		Select a record by id ? need generalisation
	*/
	function select_by_id($table , $id)
	{
		//escape id
		$id = $this->mres($id);
		
		$results = $this->query("SELECT * FROM `$table` WHERE id = '$id'");
		
		if(mysqli_num_rows($results)) 
		{
			$r = mysqli_fetch_array($results);
			return $r;
		}
		
		return FALSE;
	}
	
	/**
		@brief
		Get distinct values of a field in a table/view as an array
	*/
	function get_distinct($table , $field , $sort = TRUE)
	{
		$results = $this->query("SELECT DISTINCT $field FROM $table ORDER BY $field");
		if(mysqli_num_rows($results)) 
		{
			$vals = array();
			while($r = mysqli_fetch_array($results))
			{
				$vals[] = $r[$field];
			}
		}
		
		return $vals;
	}
	
	/**
		@brief
		Number of rows affected in last query
	*/
	function affected_rows()
	{
		return mysqli_affected_rows($this->connection);
	}
	
	/**
		@brief
		Active Record insert method
		
		@details
		This will insert a record in a table by taking the table name and an associative array as input
	*/
	function insert($table , $data, $overwrite = false)
	{
		//Escape the data for security
		foreach($data as $key => $value)
		{
			$data[$key] = $this->mres($value);
		}
		
		//put BACKTICKS in field names
		$fields = "`" . implode('`,`' , array_keys($data)) . "`" ;
		$values = "'" . implode("','" , array_values($data)) . "'";
		
		if($overwrite === true)
		{
			$ustr = array();
			foreach($data as $key => $value)
			{
				$ustr[] = "$key = VALUES($key)";
			}
			
			$ustr = "ON DUPLICATE KEY UPDATE " . implode(" , " , $ustr);
		}
		
		//Final query
		$query = "INSERT INTO {$table}($fields) VALUES($values) $ustr";
		
		return $this->query($query);
	}
	
	/**
		@brief
		Active Record insert method for entering multiple rows
	*/
	function insert_many($table , $data_set, $headings = null)
	{
		if($headings == null)
		{
			$headings = array_keys( reset($data_set) );
		}
		
		$fields = implode(',' , array_values($headings));
		
		$val_set = array();
		foreach($data_set as $row)
		{
			$vals = array();
			foreach($row as $h)
			{
				$v = $this->mres($h);
				$vals[] = "'$v'";
			}
			$val_set[] = "(".implode(' , ', $vals) . ")";
		}
		
		$values = implode(' , ' , $val_set);
		
		$query = "INSERT INTO {$table}($fields) VALUES $values";
		
		// echo $query;
		
		return $this->query($query);
	}
	
	/**
		Active Record insert method
	*/
	function insert_multiple($table , $data_set , $headings = null)
	{
		if($headings == null)
		{
			$headings = array_keys( reset($data_set) );
		}
		
		$fields = "`".implode('`, `' , array_values($headings))."`";
		
		$val_set = array();
		foreach($data_set as $row)
		{
			$vals = array();
			foreach($headings as $h)
			{
				$v = $this->mres($row[$h]);
				$vals[] = "'$v'";
			}
			$val_set[] = "(".implode(' , ', $vals) . ")";
		}
		
		$values = implode(' , ' , $val_set);
		
		$ustr = array();
		foreach($headings as $h)
		{
			$ustr[] = "$h = VALUES($h)";
		}
		
		$ustr = "ON DUPLICATE KEY UPDATE " . implode(" , " , $ustr);
		
		$query = "INSERT INTO {$table}($fields) VALUES $values $ustr";
		
		//echo $query;
		
		return $this->query($query);
	}
	
	
	function update_record($table , $data , $where)
	{
		$sets = array();
		
		foreach($data as $field => $value)
		{
			$v = $this->mres($value);
			
			$sets[] = "$field = '$v'";
		}
		$sets = implode(' , ' , $sets);
		
		if(is_array($where))
		{
			$ws = array();
			foreach($where as $f => $v)
			{
				if(is_int($f))
				{
					$ws[] = $v;
				}
				else
				{
					$ws[] = "$f = '$v'";
				}
			}
			
			$where = implode(' AND ' , $ws);
		}
		
		$query = "UPDATE $table SET $sets WHERE $where";
		
		return $this->query($query);
	}
	
	/**
		Active Record insert method
	*/
	function replace_record($table , $data)
	{
		foreach($data as $key => &$value)
		{
			$data[$key] = $this->mres($value);
		}
		
		$fields = implode(',' , array_keys($data));
		$values = "'".implode("','" , array_values($data))."'";
		
		$query = "REPLACE INTO {$table}($fields) VALUES($values)";
		
		return $this->query($query);
	}
	
	/**
		Start transaction
	*/
	function start_transaction()
	{
		return $this->query("START TRANSACTION");
		
	}
	
	/**
		Start transaction
	*/
	function rollback()
	{
		return $this->query("ROLLBACK");
		
	}
	
	/**
		Commit
	*/
	function commit()
	{
		return $this->query("COMMIT;");
	}
	
	/**
		Method to check whether a database exists or NOT
		@author Prasshhant Pugalia
		@return True if database exists , False otherwise
	*/
	function database_exists($database)
	{
		$schema_name = $this->get_first("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$database'");
			
		if($schema_name == $database)
		{
			return true;
		}
		
		return false;
	}
	
	/**
		Method to check whether a table exists OR not
		
		@author Prasshhant Pugalia
		@return True if table exists , False otherwise
	*/
	function table_exists($table)
	{
		$result = $this->query("SHOW TABLES LIKE '$table'");
		
		if(mysqli_num_rows($result))
		{
			return true;
		}
    	
    	return false;
	}
	
	/**
		@brief
		Get all rows as an array
		
		@author Prasshhant Pugalia
	*/
	function get_rows($query)
	{
		$result = $this->query($query);
		if(!$result)
		{
			die("$query <br /><br />doesnt work. Sorry!!");
		}
		$rows = array();
		
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_array($result))
			{
				$rows[] = $r;
			}
		}
		else
		{
			return false;
		}
		
		return $rows;
	}
	
	/**
		@brief
		Get the first row
		
		@author Prasshhant Pugalia
	*/
	function get_row($query)
	{
		$result = $this->query($query);
		
		if(!$result)
		{
			die("$query <br /><br />doesnt work. Sorry!!");
		}
		
		if(mysqli_num_rows($result) > 0)
		{
			$r = mysqli_fetch_array($result);
			return $r;
		}
		
		return false;
	}
	
	
	/**
		@brief
		Get an array of a single field
	*/
	function get_array( $query )
	{
		$result = $this->query($query);
		$vals = array();
		
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_array($result))
			{
				$vals[] = $r[0];
			}
		}
		else
		{
			return false;
		}
		
		return $vals;
	}
	
	/**
		@brief

		Get a hash. Query must select 2 columns. First row becomes the key, Second column becomes the value.
	*/
	function get_hash( $query )
	{
		$result = $this->query($query);
		$vals = array();
		
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_array($result))
			{
				$vals[$r[0]] = $r[1];
			}
		}
		else
		{
			return false;
		}
		
		return $vals;
	}

	/**
		@brief

		Get name from lookup tables based on id.
	*/
	function get_name_from_id( $table, $id )
	{
		$id = $this->mres($id);
		return $this->get_first("SELECT name FROM $table WHERE id = '$id'");
	}
	
	function ping()
	{
		return mysqli_ping($this->connection);
	}
	
	/**
		Close the connection in the destructor
	*/
	function __destruct()
	{
		$this->close();
	}

	function get_hash_advance_cash_nationality( $query )
	{
		$vals = array();
		$countrylist = "'Singapore Citizen','Malaysian','Filipino', 'Indian', 'Bangladeshi', 'Myanmar'";
		$result = $this->query($query . " and name in(".$countrylist .")");
		
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_array($result))
			{
				$vals[$r[0]] = $r[1];
			}
		}
		else
		{
			return false;
		}

		$result = $this->query($query . " and name not in(".$countrylist .")");
		
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_array($result))
			{
				$vals[$r[0]] = $r[1];
			}
		}
		else
		{
			return false;
		}
		
		return $vals;
	}
}
//Class Database End

/*
	Class resultset
*/
class resultset {
	#Variable to store resultset
	var $results;
	#Constructor
	function resultset($results) {
		$this->results = $results;
	}
	#Fetch a row
	function fetch() {	
		return mysqli_fetch_array($this->results);
	}
	
	function num_rows() {
		return mysqli_num_rows($this->results);
	}
}
