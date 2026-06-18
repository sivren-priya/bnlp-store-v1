<?php

class Option
{
	private $options;
	
	function __construct()
	{
		//$this->apc = load_class('Apc');
		
		$this->load_options();
	}
	
	function load_options()
	{
		//apc commented because get_option wasnt working after set_option on the same pageload.
		//apc deprecated 24042015
		//if(! $this->load_from_apc() )
		//{
			$this->load_from_db();
		//}
	}
	
	// function load_from_apc()
	// {
	// 	$options = $this->apc->get('options');
	// 	if($options != false)
	// 	{
	// 		$this->options = $options;
	// 		return true;
	// 	}
	// 	return false;
	// }
	
	// function save_to_apc()
	// {
	// 	$this->apc->set('options' , $this->options);
	// }
	
	function reload()
	{
		// $this->apc->remove('options');
		
		$this->load_options();
	}
	
	function load_from_db()
	{
		//Load Database class from global
		$db = load_class('Database');
		
		$result = $db->query("SELECT * FROM options");
		
		$options = array();
		
		while($r = mysqli_fetch_assoc($result))
		{
			$options[ $r['name'] ] = $r['value'];
		}
			
		$this->options = $options;
		
		// $this->save_to_apc();
	}
	
	/**
		Method to get the value of an option
	*/
	function get($name , $default = '')
	{
		$value = $this->options[$name];
		
		$value = ( !strlen($value) ) ? $default: $value;
		
		return $value;
	}
	
	/**
		@details
		Mehod to set options
		It uses the insert_multiple trick for multiple insertions without any problem!!
		
	*/
	function set($name , $value)
	{
		//Load Database class from global
		$db = load_class('Database');
		$ms = load_class('message');
		
		//If singular values
		if(!is_array($name))
		{
			if($name == '')
			{
				return false;
			}
			else
			{
				$row = array('name' => $name , 'value' => $value);
				$data_set = array($row);
				
				//Insert new or update existing
				//if( !$db->query("INSERT INTO options(name,value) VALUES('$name' , '$value') ON DUPLICATE KEY UPDATE value='$value'"))
				if( !$db->insert_multiple('options' , $data_set) )
				{
					$ms->set_message('error' , 'Options could not be saved: '.$db->error_message().' - '.$db->error_query() , 'dberror');
				}
			}
		}
		
		//name , value pairs in an array
		else
		{
			if(count($name) < 1)
			{
				return false;
			}
			else
			{
				$data_set = array();
				foreach($name as $key => $val)
				{
					$row = array('name' => $key , 'value' => $val);
					$data_set[] = $row;
					//Insert new or update existing

					//if( !$db->query("INSERT INTO options(name,value) VALUES('$key' , '$val') ON DUPLICATE KEY UPDATE value='$val'"))
					
				}
				
				if( !$db->insert_multiple('options' , $data_set) )
				{
					$ms->set_message('error' , 'Options could not be saved : '.$db->error_message().' - '.$db->error_query() , 'dberror');
				}
				else
				{
					/*
						Everything fine
					*/
					//flash_message(print_r($data_set , true));
				}
			}
		}
		$this->reload();
		return true;
	}
}
