<?php
/**
	Author : Ryan
	use: this class will be called by burstsms to send the response message 
		 response data is captured in index.php/sms_burstsms/reply_callback and is saved into our conversations table.
*/
class sms_burstsms extends Controller
{
	public $is_active = false;
	
	function __construct()
	{
		parent::Controller();
		
		$this->active_sms_api = get_option('active_sms_api');
		
		if($this->active_sms_api == 'burstsms')
			$this->is_active = true;
	}
	
	function reply_callback()
	{
		/* 
		sample reply callback data
		GET
		Array
		(
			[mobile] => 6590050000
			[response] => Yes I got test 14
			[message_id] => 31415210
			[response_id] => 5754190
			[longcode] => 6588222121
			[datetime_entry] => 2015-12-22 11:12:31
			[is_optout] => no
		)
		 */		
		/* 
		$_REQUEST = array(
			'mobile' => '6590050000',
			'response' => 'test 14 message.',
			'message_id' => '31415210',
			'response_id' => '5754190',
			'longcode' => '6588222121',
			'datetime_entry' => '2015-12-22 11:12:31',
			'is_optout' => 'no'
		);
		 */
		
		$callback_data = $_REQUEST;
		
		//do not continue on insert data if 3 fields are not set.
		if(empty($callback_data['response']) || empty($callback_data['mobile']) || empty($callback_data['datetime_entry']))
			return false;
		
		if( !empty($callback_data['response']) && strlen($callback_data['response'])>0 )
		{
			$message = $this->db->mres($callback_data['response']);
		}
		if( !empty($callback_data['mobile']) && strlen($callback_data['mobile'])>0 )
		{
			$from = '+'.$callback_data['mobile'];
		}
		if( !empty($callback_data['datetime_entry']) && strlen($callback_data['datetime_entry'])>0 )
		{
			$delivery_at = $callback_data['datetime_entry'];
		}
		
		$insert_data = array('message' => $message, 'contact' => $from, 'delivery_at' => $delivery_at, 'used_api' => 'burstsms', 'flow' => 'IN');
		if($this->_insert($insert_data));
	}
	
	function index()
	{
		// echo site_url('sms_burstsms/reply_callback');
		if(!$this->is_active) return false;
	}
	
	private function _insert( array $data )
	{
		$f = "`".implode("`,`", array_keys($data))."`";
		$v = "'".implode("','", $data)."'";
		
		$sql = "INSERT INTO `conversations`($f) VALUES($v)";
		// echo "$sql"; die;
		
		if($this->db->query($sql))
		{
			return true;
		}
		else
		{
			return false;
		}
	}
}
//End
