<?php

$config['enable_api'] = 1;

$config['2nd_factor_auth_function'] = array('sms' , 'send_sms');

$config['no_auth_controllers'] = array(
	'authentication' , 
	'cronjob' , 
	'jscript' ,
	//'setting_ajax' ,  
	//'user_setting' ,
	'api' ,
	'delta', 
	'data_api', 
	'sms_rcv', 
	'smssync', 
	'oapp', 
	'oapps', 
	'sms_burstsms', 
	'dpapi',
);
