<?php

/**
	@brief
	Check if current role is a root or not
*/
function is_root()
{
	if(session_get('role') == config_item('root_role') or session_get('is_root') == true)
	{
		return true;
	}
	
	return false;
}

/**
	@brief
	Check if current user is admin or not
*/
function is_admin()
{
	$roles = session_get('roles');
	
	$roles = is_array($roles) ? $roles : array($roles);
	
	if( in_array('admin', $roles) )
	{
		return true;
	}
	
	return false;
}

/**
	@brief
	Check if current user is a particular role or not
*/
function is_role($string)
{
	$roles = session_get('roles');
	
	$roles = is_array($roles) ? $roles : array($roles);
	
	if( in_array($string, $roles) )
	{
		return true;
	}
	
	return false;
}

/**
	@brief
	Get the username of the currently logged user
*/
function get_username()
{
	return session_get('username');
}

function get_userid()
{
	return session_get('uid');
}

/**
	@details
	Unique string for identifying a user by roles, languages, and hosts !!!!!!!!
	1. Role of User
	2. Language of User
	3. http host, localhost or some ip or some domain :)
	This is to be used for identifying menus. Same menu for same roles etc and so on
*/

function get_rbac_id()
{
	$id = session_get('role_label') . session_get('language') . $_SERVER['HTTP_HOST'];
	
	return $id;
}

function logout()
{
	
	$a = load_class('access');
	$a->logout();
}