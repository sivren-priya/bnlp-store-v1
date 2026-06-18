<?php

$cronjobs = array();

/*
	Job to update messages from messaging center , if enabled
*/
if(get_option('enable_messaging') == '1')
{
	$s = get_option('message_update_schedule');
	
	if(strlen($s))
	{
		$cronjobs['message/update'] = get_option('message_update_schedule');
	}
}

/*
	Job to take database backup , if enabled
*/
if(get_option('enable_auto_dbbackup') == '1' && false)
{
	$s = get_option('dbbackup_schedule');
	
	if(strlen($s))
	{
		$cronjobs['db/auto_backup'] = get_option('dbbackup_schedule');
	}
}

//Add more if you wish to ...
//$cronjobs['class/method'] = '* * * * *';