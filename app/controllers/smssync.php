<?php

class smssync extends Controller
{
	private $request = array();

	function __construct()
	{
		parent::Controller();
		
		$this->request = ($_SERVER['REQUEST_METHOD'] == 'POST')
			? $_POST
			: $_GET;
	}
	
	function index()
	{
		$task = (isset($this->request['task'])) ? $this->request['task'] : '';
		
		$this->only_smssync_set = ( get_option('smssync_secret') && 
			!get_option('app_id') && !get_option('access_token') && 
			!get_option('frontline_api_url') && !get_option('frontline_api_secret') );

		switch ($task) {
			case 'send':
				$this->_send();
				break;
			
			default:
				$this->_receive();
				break;
		}

		die();
	}
	
	
	private function _receive()
	{
		$secret = get_option('smssync_secret');
		$success = 'false';
		
		// $filename = HOMEPATH. '/files/debug.txt';
		// ob_start();
		// $content = ob_get_contents();
		// ob_end_clean();
		// $this->_print_to_file( $filename, $content );
		
		if( !empty($this->request['message']) && strlen($this->request['message'])>0 )
		{
			$message = $this->request['message'];
		}
		if( !empty($this->request['from']) && strlen($this->request['from'])>0 )
		{
			$from = $this->request['from'];
		}
		
		if ( !empty($from) && !empty($message) && $this->request['secret']==$secret && $this->only_smssync_set )
		{
			$borrower_id = $this->_get_borrower_id_by_contact( $from );
			if( $this->_insert_message( $borrower_id, $from, $message ) )
			{
				$success = 'true';
			}
		}
		
		echo json_encode(array(
				'payload'=>array( 'success'=>$success)
			)
		);
	}
	
	private function _send()
	{
		$messages = array();
		
		$_messages = $this->_get_messages();
		
		// $filename = HOMEPATH. '/files/debug.txt';
		// ob_start();
		// var_dump( $this->request );
		// $content = ob_get_contents();
		// ob_end_clean();
		// $this->_print_to_file( $filename, $content );
		
        //get the secret key
		$secret = get_option('smssync_secret');
		if( !$secret )
		{
			$secret = "";
		}
		
		if( $this->request['secret']==$secret && $this->only_smssync_set )
		{
			foreach( $_messages as $message )
			{
				$messages[] = array(
					'to' => $message['contact'],
					'message' => $message['message']
				);
				
				$id = $message['id'];
				$this->db->update_record('conversations', array( 'send'=>'N'), "id=$id");
			}
		}
			
		echo json_encode(array(
				'payload'=>array( 'task'=>'send', 'secret'=>$secret, 'messages'=>$messages )
			)
		);
	}
	
	private function _print_to_file( $filename, $prntStr, $append=false ) 
	{
		if ($append) 
		{
			file_put_contents($filename, $prntStr, FILE_APPEND | LOCK_EX);
		} else {
			file_put_contents($filename, $prntStr, LOCK_EX);
		}
	}

	private function _insert_message( $borrower_id, $contact, $message )
	{
		$contact = $this->_add_country_code( $contact );
		$sql = "INSERT INTO conversations (borrower_id, contact, message, flow, conversation_show, used_api) VALUES($borrower_id,'$contact','$message','IN','0', 'smssync')";
		return $this->db->query( $sql );
	}
	
	private function _add_country_code( $contact, $default='+65' )
	{
		$no_plus = (substr( $contact, 0, 1) != '+') ? true : false;
		$no_country_code = (substr( $contact, 0, 3) != $default) ? true : false;
		if( $no_plus && $no_country_code ) //check if does not have country code
		{
			return $default . $contact;
		}
		return $contact;
	}
	
	private function _get_borrower_id_by_contact( $contact )
	{
		$sql = "SELECT borrower_id from conversations WHERE `contact`='$contact' OR CONCAT('+', `contact`)='$contact' ORDER BY `id` DESC LIMIT 1";
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) > 0)
		{
			$r = mysqli_fetch_assoc($query);
			return $r['borrower_id'];
		}
		return 0;
	}
	
	private function _get_messages()
	{
		$messages = array();
		$sql = "SELECT * FROM `conversations` WHERE `flow`='OUT' AND `send`='Y' ORDER BY id";
		// $sql = "SELECT * FROM `conversations`";
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$messages[] = $r;
			}
		}
		
		return $messages;
	}
}
?>