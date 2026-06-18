<?php
/**
	Get a sequence id
*/
function get_sequence( $type )
{
	static $db = false;
	
	if($db == false)
	{
		$db = load_class('Database');
	}
		
	list($usec , $sec) = explode(' ' , microtime());
	$str = $sec.$usec;
	$hash = md5($type.$str);
	
	if(! $db->query("INSERT INTO vt_sequences(type , id , hash) VALUES('$type' , NULL , '$hash')") )
	{
		flash_message('error' , 'Sequence Generation failed');
		goback();
	}
	
	return $db->get_last_insert_id();
	//return $db->get_first("SELECT id FROM vt_sequences WHERE hash = '$hash'");
}

/**
	Delete a sequence id
*/

function del_sequence($type , $id)
{
	static $db = false;
	
	if($db == false)
	{
		$db = load_class('Database');
	}
	
	$db->query("DELETE FROM vt_sequences WHERE type = '$type' AND id = '$id'");
}
