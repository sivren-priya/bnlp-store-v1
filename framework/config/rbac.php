<?php

/**
	Controllers that dont require RBAC permissions
*/
$config['no_rbac_controllers'] = array(
	'authentication' , 
	'cronjob' , 
	'jscript' , 
	'page' , 
	'setting_ajax' ,  
	'user_setting' ,
	'api' ,
	'helper', 
);

/**
	Methods that dont require any permission
*/
$config['no_rbac_methods'] = array(
	'input_gate' , 
	'redraw' ,
	'show_secondary_box' ,
	'bulk_action' ,
);

/**
	Grouped RBAC permissions
	
	$k = method that gets permitted
	$v = method that lends permission
*/
$config['group_rbac_methods'] = array(
	
	'*:input_gate' => array('add' , 'edit'),
	
	//If somebody has add permission , he automatically gets copy permission as well
	'*:copy' => array('add'),
	
	'*:redraw' => array('add' , 'edit'),
	
	'*:mini_add_form' => array('add') ,
);
