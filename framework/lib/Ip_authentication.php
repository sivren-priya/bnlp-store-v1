<?php
/**
	@class Ip_authentication
	
	@brief
	Provides functionality for IP authentication
	
	@details
	This will check if a certain ip address is allowed to access the system or not :D
	
*/
class Ip_authentication
{
	//array of allowed ip addresses
	private $allowed_ips;
	
	/**
		@brief
		Load some libraries 
	*/
	function __construct()
	{
		$this->db = load_class('Database');
		
		//Load the allowed ip addresses
		$this->load_allowed_ips();
	}
	
	/**
		@brief
		Load the list of allowed ips
		
		@details
		Currently it directly loads from database. But this is should have better coupling , isnt it ?
	*/
	function load_allowed_ips()
	{
		$ip_addresses = array();
		$rows = $this->db->get_rows("SELECT * FROM vt_allowed_ips");
		
		foreach($rows as $row)
		{
			$ip_addresses[] = $row['ip_address'];
		}
		
		$this->allowed_ips = $ip_addresses;
	}
	
	/**
		@brief
		Check if ip address is allowed to access system or not
	*/
	function is_ip_allowed($ip)
	{
		$parts = explode('.' , $ip);
		$wildcards = array();
		
		//127.0.0.1 may have 127.0.0.* , 127.0.*.* ,  127.*.*.*
		$wildcards[] = $parts[0].'.'.$parts[1].'.'.$parts[2].'.*';
		$wildcards[] = $parts[0].'.'.$parts[1].'.*.*';
		$wildcards[] = $parts[0].'.*.*.*';
		$wildcards[] = '*.*.*.*';
		
		$allowed_ips = $this->allowed_ips;
		
		foreach($allowed_ips as $a_ip)
		{
			//If ip matches exactly
			if($ip == $a_ip)
			{
				return true;
			}
			
			//If ip matches by wildcard
			if(in_array($a_ip , $wildcards))
			{
				return true;
			}
		}
		
		return false;
	}
}
