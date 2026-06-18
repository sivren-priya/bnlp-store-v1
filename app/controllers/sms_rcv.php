<?php
/**
	Author : Ryan
*/
class sms_rcv extends Controller
{
	function __construct()
	{
		parent::Controller();
	}
	
	function index()
	{
		$contact = trim( $_GET['from'] );
		$message = $_GET['message'];

		if( !empty($contact) && !empty($message) )
		{
			$borrower_id = $this->get_borrower_id_by_contact( $contact );
			$sql = "INSERT INTO conversations (borrower_id, contact, message, flow, conversation_show, used_api) VALUES($borrower_id,'$contact','$message','IN','0','hoiio')";
			// die( $sql );
			if( $this->db->query( $sql ) )
			{
				//do nothing
			} 
			else 
			{
				//do nothing
			}
		}
		
		//debugging
		// if( count($_GET) )
		// {
			// ob_start();
			// var_dump( $_GET );
			// $content = ob_get_contents();
			// ob_end_clean();
			
			// $sql = "INSERT INTO conversations ( message ) VALUES('$content')";
			// $this->db->query( $sql );
		// }
	}
	
	private function print_to_file( $filename, $prntStr, $append=false ) 
	{
		if ($append) 
		{
			file_put_contents($filename, $prntStr, FILE_APPEND | LOCK_EX);
		} else {
			file_put_contents($filename, $prntStr, LOCK_EX);
		}
	}
	
	function get_latest( $limit=10 ) 
	{
		$sql = "SELECT id, message, contact FROM conversations ORDER BY id DESC LIMIT $limit";
		$query = $this->db->query($sql);
		$conversations = array();
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$conversations[] = $r;
			}
		}
		var_dump( $conversations );
		die();
	}
	
	private function get_borrower_id_by_contact( $contact )
	{
		$sql = "SELECT borrower_id from conversations WHERE `contact`='$contact' OR CONCAT('+', `contact`)='$contact' ORDER BY `id` DESC LIMIT 1";
		// die( $sql );
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) > 0)
		{
			$r = mysqli_fetch_assoc($query);
			return $r['borrower_id'];
		}
		return 0;
	}
}
//End
