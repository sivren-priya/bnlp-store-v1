<?php
/**
	Author : Ryan
*/
require_once(APPPATH.'lib/twilio-php-master/Twilio/autoload.php');
use Twilio\Rest\Client;

class smschat extends form
{
	function __construct()
	{
		parent::form('conversations');
		
		$this->toolbar_buttons['new_chat'] = array('label' => 'New Conversation' , 'link' => 'smschat/conversation');
		
		define('AJAX', false);
		$this->set_config('disable_add' , 1);
		
		$view_fields = array( 
			'date' => array('class' => 'auto', 'type'=>'date'), 
			'time' => array('class' => 'auto' ), 
			'borrower' => array('class' => 'auto', 'link' => 'borrower/detailed_view/{borrower_id}'), 
			'contact' => array('class' => 'auto', 'label' => 'Contact'), 
			'short_message' => array('class' =>'read_{read_status}', 'label' => 'Message', 'link' => 'smschat/conversation/{url_contact}'), 
		);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
			'select' => array(
				'c.*',
				'short_message' => 'SUBSTRING(c.message,1,35)',
				'date' => "DATE_FORMAT(c.add_date ,'%Y-%m-%d')",
				'time' => "DATE_FORMAT(c.add_date ,'%h:%i:%s')",
				'borrower' => 'b.name',
				'sms_phone' => 'b.sms_phone',
				'bid' => 'b.id',
				'url_contact' => "REPLACE(c.contact, '+', '%2B')",
			),
			'from' => "conversations c",
			'master' => 'c', 
			'join' => array(
				'borrowers b ON c.borrower_id = b.id',
			),
		);
		
		$c_html = '
		<script>
		$(document).ready(function(){ 
			setInterval( function(){ 
				window.location.reload();
			}, 1000*60*5); //refresh page every 5min
		});
		</script>
		<style>
			table.report tr td.read_1 a.simple {
				font-weight: normal;
			}
			table.report tr td.read_0 a.simple {
				font-weight: bold;
			}
		</style>
		';
		$this->custom_bottom_view( $c_html );
	}
	
	function view() 
	{
		$this->called_method = 'view';
		
		$current_date = date("Y-m-d");
		$this->view_code['where'] = array(
			"DATE_FORMAT(c.add_date ,'%Y-%m-%d') = '$current_date'",
			'c.id IN ( SELECT MAX(id) FROM conversations GROUP BY contact )',
		);
		$this->view_code['order_by'] = 'c.id';
		$this->view_code['sort_order'] = 'DESC';
		
		$this->print_data_table('view');		
	}
	
	function conversation( $contact_number )
	{
		if(P('source') == "conversation") //accept form data; add conversation
		{
			$this->send_sms();
			
			$success = ( $this->sent && $this->saved );
			if( $this->used_api=='smssync' ) $success = $this->saved;
			
			if( $success ) 
			{
				$contact_no = urlencode( $this->add_country_code(P('contact_number')) );
				redirect("index.php/smschat/conversation/$contact_no");
			}
		}
		elseif( $contact_number ) //show conversation by contact_number
		{
			$contact_number2 = $this->remove_country_code( $contact_number );
			$sql = "
			select id as c_id, flow, add_date, message,  
			IFNULL((SELECT name from borrowers WHERE sms_phone='$contact_number' OR sms_phone='$contact_number2' LIMIT 1), contact) as name, 
			IFNULL((SELECT id from borrowers WHERE sms_phone='$contact_number' OR sms_phone='$contact_number2' LIMIT 1), 0) as b_id 
			from conversations 
			WHERE contact='$contact_number' 
			order by id desc
			";
			// die( $sql );
			$conversations = array();
			$query = $this->db->query($sql);
			if(mysqli_num_rows($query) > 0)
			{
				while($r = mysqli_fetch_assoc($query))
				{
					$conversations[] = $r;
				}
				$data['title'] = $conversations[0]['name'];
				$borrower_id = $conversations[0]['b_id'];
			}
			else //if did not find any conversation with this contact, then go to new conversation
			{
				redirect("index.php/smschat/conversation");
			}
			$data['contact_number'] = $contact_number;
			$borrower_name = $data['title'];
		} 
		else //get borrowers with sms_phone field not empty
		{
			$borrowers = $this->get_borrowers();
		}
		
		$data['title'] = ($data['title']) ? 'Conversation with '.$data['title'] : 'New Conversation';
		$data['conversations'] = $conversations;
		$data['borrowers'] = $borrowers;
		$data['borrower_id'] = $borrower_id;
		$data['borrower_name'] = $borrower_name;
		
		$this->load->view('smschat/conversation', array( 'data' => $data ));
	}
	
	function get_borrowers()
	{
		$sql = "
		SELECT id, name, sms_phone FROM borrowers WHERE LENGTH(`sms_phone`) > 0
		";
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$borrowers[] = $r;
			}
		}

		return $borrowers;
	}
	
	function ajx_send_action() 
	{
		if( P('source')=='conversation' ) //ajax - send sms and add conversation
		{
			$this->send_sms();
			
			$success = ( $this->sent && $this->saved );
			if( $this->used_api=='smssync' ) $success = $this->saved;
			
			if( $success ) 
			{
				//get the last inserted message
				$last_id         = $this->last_inserted_id;
				$contact_number  = P('contact_number');
				$contact_number2 = $this->remove_country_code( $contact_number );
				$sql = "
				select id as c_id, flow, add_date, message, contact, 
				IFNULL((SELECT name from borrowers WHERE sms_phone='$contact_number' OR sms_phone='$contact_number2' LIMIT 1), contact) as name, 
				IFNULL((SELECT id from borrowers WHERE sms_phone='$contact_number' OR sms_phone='$contact_number2' LIMIT 1), 0) as b_id 
				from conversations 
				WHERE id=$last_id LIMIT 1 
				";
				$query = $this->db->query( $sql );
				if(mysqli_num_rows($query) > 0)
				{
					$r = mysqli_fetch_assoc($query);
					
					//return with status success
					echo json_encode( array( 
						'status'   => 'success', 
						'b_id'     => $r['b_id'], 
						'contact'  => $r['contact'], 
						'message'  => $r['message'], 
						'add_date' => $r['add_date'], 
						'flow'     => $r['flow'], 
						'name'     => $r['name'], 
						'c_id'     => $r['c_id'], 
						'used_api' => $this->used_api,
					) );
					die();
				}
			}
		}
		//return with status failed to send
		echo json_encode( array(
			'status' => 'failed',
			'error_message' => $this->error_message? "{$this->used_api} - ". $this->error_message: '',
			'used_api' => $this->used_api
		) );
		die();
	}
	
	function ajx_latest_msgs_action()
	{
		if( P('max_id') )
		{
			$max_id          = P('max_id');
			$contact_number  = $this->add_country_code( P('contact_number') );
			$contact_number2 = $this->remove_country_code( $contact_number );
			// $sql    = "SELECT c.id as c_id, IFNULL(b.name,contact) as name, contact, borrower_id, message, flow, add_date 
				// FROM conversations c LEFT JOIN borrowers b ON c.borrower_id = b.id WHERE c.id > $max_id AND borrower_id = $b_id 
				// AND contact=$contact_number";
				
			$sql = "
			select id as c_id, flow, add_date, message, contact, 
			IFNULL((SELECT name from borrowers WHERE sms_phone='$contact_number' OR sms_phone='$contact_number2' LIMIT 1), contact) as name, 
			IFNULL((SELECT id from borrowers WHERE sms_phone='$contact_number' OR sms_phone='$contact_number2' LIMIT 1), 0) as b_id 
			from conversations 
			WHERE contact='$contact_number' AND id > $max_id 
			order by id desc
			";
			$query  = $this->db->query($sql);
			// echo $sql;
			$latest_msgs = array();
			if(mysqli_num_rows($query) > 0)
			{
				while($r = mysqli_fetch_assoc($query))
				{
					$latest_msgs[] = $r;
				}
				echo json_encode( array( 'status' => 'success', 'msgs' => $latest_msgs ) );
				die();
			}
		}
		echo json_encode( array( 'status' => 'failed' ) );
		die();
	}
	
	function ajx_update_stats()
	{
		if( P('max_id') && P('contact_number') )
		{
			$max_id = P('max_id');
			$contact_number   = P('contact_number');
			$sql = "UPDATE `conversations` SET `read_status`=1, `conversation_show`=1 WHERE `id`<=$max_id AND `contact`=$contact_number AND `read_status`<>1";
			if( $this->db->query($sql) )
			{
				echo json_encode( array( 'status' => 'updated' ) );
				die();
			}
		}
		echo json_encode( array( 'status' => 'no_update' ) );
		die();
	}
	
	function add_country_code( $contact, $default='+65' )
	{
		$no_plus = (substr( $contact, 0, 1) != '+') ? true : false;
		$no_country_code = (substr( $contact, 0, 3) != $default) ? true : false;
		if( $no_plus && $no_country_code ) //check if does not have country code
		{
			return $default . $contact;
		}
		return $contact;
	}
	
	function remove_country_code( $contact,  $default='+65' )
	{
		$has_country_code = (substr( $contact, 0, 3) == $default) ? true : false ;
		if( $has_country_code ) //check if has country code
		{
			return substr( $contact, 3 );
		}
		return $contact;
	}
	
	function send_sms()
	{
		$this->error_message = '';
		if( $this->source=='code' )
		{
			$number = $this->data_set['contact_number'];
			$message = $this->data_set['message'];
		}
		else
		{
			$number = P('contact_number');
			$message = P('message');
		}
		if( !$number ) return; //if no number then do not send and save.
		
		$this->used_api = get_option('active_sms_api', 'no_api');
		$this->last_inserted_id = 0;
		if($this->used_api == 'hoiio')//if Hoiio is set
		{
			$s = $this->load->controller('sms');
			$status = $s->send($number, $message);
			
			if($status == "success")
			{
				$this->sent = true;
				if( $this->source=='code' ) $this->insert_sms_log();
				if( $this->insert_conversation() )
				{
					$this->saved = true;
					$this->last_inserted_id = $this->db->get_last_insert_id();
				}
			}
			else $this->error_message = print_r($status, true);
		}
		elseif($this->used_api == 'frontlinesms')//if frontline is set
		{
			load_helper("sms");
			$status = sms_frontline($this->remove_country_code($number), $message);
			
			if($status == "success" || $status == "message successfully queued to send to 1 recipient(s)")
			{
				$this->sent = true;
				if( $this->source=='code' ) $this->insert_sms_log();
				if( $this->insert_conversation() )
				{
					$this->saved = true;
					$this->last_inserted_id = $this->db->get_last_insert_id();
				}
			}
			else $this->error_message = print_r($status, true);
		}
		elseif($this->used_api == 'teddy')//if teddy is set
		{
			load_helper("sms");
			$status = sms_teddy($number, $message);
			
			if($status == "success" || $status == "message successfully queued to send to 1 recipient(s)")
			{
				$this->sent = true;
				if( $this->source=='code' ) $this->insert_sms_log();
				if( $this->insert_conversation() )
				{
					$this->saved = true;
					$this->last_inserted_id = $this->db->get_last_insert_id();
				}
			}
			else $this->error_message = print_r($status, true);
		}
		elseif($this->used_api == 'twilio')//if twilio is set
		{
			if(!get_option('twilio_account_sid') || !get_option('twilio_auth_token')) 
			{
				$this->error_message = "Please complete your twilio API settings.";
				return false;
			}
			
			try{
				// Your Account SID and Auth Token from twilio.com/console
				$sid = get_option('twilio_account_sid');
				$token = get_option('twilio_auth_token');
				$client = new Client($sid, $token);

				// Use the client to do fun stuff like send text messages!
				$response=$client->messages->create(
					// the number you'd like to send the message to
					get_option('twilio_country_code').$number,
					array(
						// A Twilio phone number you purchased at twilio.com/console
						'from' => !empty(get_option('twilio_caller_id'))?get_option('twilio_caller_id'):get_option('twilio_phone'),
						// the body of the text message you'd like to send
						'body' => $message
					)
				);
				$status = "success";
			
			}catch(Twilio\Exceptions\RestException $e){
				die($e->getMessage());
				$this->error_message = $e->getMessage();
			}
			

			
			
			if($status == "success" || $status == "message successfully queued to send to 1 recipient(s)")
			{
				$this->sent = true;
				if( $this->source=='code' ) $this->insert_sms_log();
				if( $this->insert_conversation() )
				{
					$this->saved = true;
					$this->last_inserted_id = $this->db->get_last_insert_id();
				}
			}
			else $this->error_message = print_r($status, true);
		}
		elseif($this->used_api == 'burstsms')//if burstsms is set
		{
			$burstsmsclient = $this->load->controller('transmitsmsAPI');
			
			if(!get_option('burstsms_api_key') || !get_option('burstsms_api_secret')) 
			{
				$this->error_message = "Please complete your burstsms API settings.";
				return false;
			}
			
			$burstsmsclient->init( get_option('burstsms_api_key'),get_option('burstsms_api_secret') );
			$caller_id=get_option('burstsms_caller_id');
			$result = $burstsmsclient->sendSms($message, $this->add_country_code($number), $caller_id, '', 0, '', site_url('sms_burstsms/reply_callback'));
			
			if($result->error->code=='SUCCESS')
			{
				$this->sent = true;
				if( $this->source=='code' ) $this->insert_sms_log();
				if( $this->insert_conversation() )
				{
					$this->saved = true;
					$this->last_inserted_id = $this->db->get_last_insert_id();
				}
			}
			else $this->error_message = print_r($status, true);
		}
		elseif($this->used_api == 'replyx')//if burstsms is set
		{
			$replyx = $this->load->controller('replyX');
			
			if(!get_option('replyx_api_key')) 
			{
				$this->error_message = "Please complete your replyx API settings.";
				return false;
			}
			
			//$replyx->init( get_option('replyx_api_key'),get_option('burstsms_api_secret') );
			$sKey=get_option('replyx_api_key');
			$caller_id=get_option('replyx_caller_id');
			$result = $replyx->sendSms($message, $this->add_country_code($number), $caller_id, $sKey);
			
			if($result=='SUCCESS')
			{
				$this->sent = true;
				if( $this->source=='code' ) $this->insert_sms_log();
				if( $this->insert_conversation() )
				{
					$this->saved = true;
					$this->last_inserted_id = $this->db->get_last_insert_id();
				}
			}
			else $this->error_message = print_r($status, true);
		}
		elseif($this->used_api == 'smssync')//if smssync is set
		{
			if( $this->source=='code' ) $this->insert_sms_log(); //only insert into vt_sms_log if coming from code (meaning -- not from conversation form)
			if( $this->insert_conversation() )
			{
				$this->saved = true;
				$this->last_inserted_id = $this->db->get_last_insert_id();
			}
		}
		else $this->error_message = "Please select a sms API, in admin settings, to use in sending sms.";
	}
	
	function insert_sms_log()
	{
		if( $this->source=='code' )
		{
			$contact = $this->data_set['contact_number'];
			$msg     = $this->data_set['message'];
		}
		else
		{
			$contact = P('contact_number');
			$msg     = P('message');
		}
		
		$contact = $this->db->mres($contact);
		$msg     = $this->db->mres($msg);
		$sql = "INSERT INTO vt_sms_log(number, message, status, category, reference, time_send) VALUES('$contact', '$msg', 'success', 'direct', '', NOW())";
		return $this->db->query( $sql );
	}
	
	//new conversation insert
	private function insert_conversation()
	{
		if( $this->source=='code' )
		{
			$contact = $this->data_set['contact_number'];
			$msg     = $this->data_set['message'];
			$b_name  = $this->data_set['borrower_name'];
			$b_id    = $this->data_set['borrower_id'];
		}
		else
		{
			$contact = P('contact_number');
			$msg     = P('message');
			$b_name  = P('name');
			$b_id    = P('borrower_id');
		}
		if( $this->used_api=='smssync' ) $send = 'Y';
		else $send = 'N';
		
		$contact = $this->add_country_code( $contact );
		if( !$b_id )
		{
			if( $this->contact_exists( $contact ) )
			{
				$borrower = $this->get_borrower_by_sms_no( $contact );
				$b_id     = $borrower['id'];
				$b_name   = $borrower['name'];
			}
			else $b_id = 0;
		}
		
		$contact = $this->db->mres($contact);
		$msg     = $this->db->mres($msg);
		$b_name  = $this->db->mres($b_name);
		$sql = "INSERT INTO conversations ( borrower_id, name, contact, message, send, used_api, flow ) VALUES($b_id,'$b_name','$contact','$msg', '$send', '{$this->used_api}', 'OUT')";
		return $this->db->query( $sql );
	}
	
	function contact_exists( $contact ) //if contact_number can be found in borrowers sms_phone column
	{
		if( strlen($contact)==0 ) return false;
		$contact2 = $this->remove_country_code( $contact );
		$result = $this->db->get_first("select id from borrowers where sms_phone=$contact OR sms_phone=$contact2");
		return ($result) ? true : false;
	}
	
	function get_borrower_by_sms_no( $contact )
	{
		$contact2 = $this->remove_country_code( $contact );
		$result  = $this->db->query("SELECT id, name from borrowers where sms_phone=$contact OR sms_phone=$contact2 LIMIT 1");
		if(mysqli_num_rows($result) > 0)
		{
			$r = mysqli_fetch_assoc($result);
			return $r;
		}
		return array( 'id'=>0, 'name'=>'' );
	}
	
	function do_before_delete($id)
	{
		$contact = $this->db->get_first("SELECT contact from conversations WHERE id=$id");
		if($contact)
		{
			if(!$this->db->query("DELETE FROM conversations WHERE contact = '$contact'"))
			{
				flash_message("error", "Failed to delete the counterpart of this conversation");
			}
		}
	}
	
}
//End
// https://cloud.frontlinesms.com/api/1/webconnection/2206
// rypaci

// 123456
