<?php
/**
	for 2 factor authentication (TOTP) - Time based one time password.
	google authentication
*/
class Totp_auth
{
	public $accepted = FALSE;
	public $generated_tokens = array();
	
	function authorize( $token, $sec_key ) 
	{
		$gen_tokens = $this->get_tokens( $sec_key );
		
		$this->generated_tokens = $gen_tokens; //for debugging
		
		if( in_array(trim($token), $gen_tokens) ) 
		{
			$this->accepted = TRUE;
		}
	}
	private function get_token_by_counter($key, $counter) 
	{
		$key = pack("A*", $key);
		$cc = array(0, 0, 0, 0, 0, 0, 0, 0);
		for ($i = 7; $i >= 0; $i--) 
		{
			$cc[$i] = pack("C*", $counter);
			$counter = $counter >> 8;
		}
		$binc = implode($cc);
		$binc = str_pad($binc, 8, chr(0), STR_PAD_RIGHT);
		$hex = hash_hmac('sha1', $binc, $key);
		$hmac_result = array();
		foreach (str_split($hex, 2) as $vv) 
		{
			$hmac_result[] = hexdec($vv);
		}

		$offset = $hmac_result[19] & 0xf;

		$v = (
			(($hmac_result[$offset + 0] & 0x7f) << 24 ) |
			(($hmac_result[$offset + 1] & 0xff) << 16 ) |
			(($hmac_result[$offset + 2] & 0xff) << 8 ) |
			($hmac_result[$offset + 3] & 0xff)
		) % pow(10, 6);

		return str_pad($v, 6, "0", STR_PAD_LEFT);
	}

	function get_token($key) 
	{
		$counter = floor(time() / 30);
		return $this->get_token_by_counter( $key, $counter );
	}

	function get_tokens($key) 
	{
		$time = $this->get_time();
		$counter = floor($time / 30);
		$pool = array();
		$pool[] = $this->get_token_by_counter($key, $counter - 9);
		$pool[] = $this->get_token_by_counter($key, $counter - 8);
		$pool[] = $this->get_token_by_counter($key, $counter - 7);
		$pool[] = $this->get_token_by_counter($key, $counter - 6);
		$pool[] = $this->get_token_by_counter($key, $counter - 5);
		$pool[] = $this->get_token_by_counter($key, $counter - 4);
		$pool[] = $this->get_token_by_counter($key, $counter - 3);
		$pool[] = $this->get_token_by_counter($key, $counter - 2);
		$pool[] = $this->get_token_by_counter($key, $counter - 1);
		$pool[] = $this->get_token_by_counter($key, $counter);
		
		return $pool;
	}

	function get_time()
	{
		foreach( $this->get_ntp_servers() as $ntp_server )
		{
			$result = $this->query_time_server($ntp_server,37);
			// echo $ntp_server.' | ';
			if( strlen($result['error_string'])==0 )
			{
				break;
			}
		}
		
		// var_dump( $result );
		if( strlen($result['error_string'])==0 )
		{
			$timevalue = bin2hex($result['time']);
			$timevalue = abs(HexDec('7fffffff') - HexDec($timevalue) - HexDec('7fffffff'));
			$timestamp = $timevalue - 2208988800; # convert to UNIX epoch time stamp
			$time = $timestamp; - date("Z",$timestamp);
			
			$this->success_get_time_server = true;
			$this->time = $time;
			
			return $time;
		}
		$this->success_get_time_server = false;
		$this->time = time();
		return $this->time;
	}
	
	function get_ntp_servers()
	{
		return array(
			'ptbtime2.ptb.de',
			'ptbtime1.ptb.de',
		);
	}
	
	function query_time_server($timeserver, $socket) //params server, (13, 37)
	{
		$fp = fsockopen($timeserver,$socket,$err,$errstr,5);
			# parameters: server, socket, error code, error text, timeout
		if($fp)
		{
			fputs($fp, "\n");
			$timevalue = fread($fp, 49);
			fclose($fp); # close the connection
		}
		else
		{
			$timevalue = " ";
		}

		$ret = array();
		$ret['time'] = $timevalue;
		$ret['error_code'] = $err;     # error code
		$ret['error_string'] = $errstr;  # error text
		return($ret);
	}
}
