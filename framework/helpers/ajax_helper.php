<?php

function ajax_throw_error($message)
{
	//Response status
	$o['status'] = 'ERROR';
	
	//Error Message
	$o['message']['error'][] = $message;
	
	echo json_encode($o);
	exit;
}

function ajax_login()
{
	
}