<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
| -------------------------------------------------------------------------
| Hooks
| -------------------------------------------------------------------------
| This file lets you define "hooks" to extend CI without hacking the core
| files.  Please see the user guide for info:
|
|	http://codeigniter.com/user_guide/general/hooks.html
|
*/
$hook['pre_controller'][] = array(
                                'class'    => 'Rbac',
                                'function' => 'check_permission',
                                'filename' => 'Rbac.php',
                                'filepath' => 'hooks',
                                //'params'   => array('beer', 'wine', 'snacks')
                                );


$hook['pre_controller'][] = array(
                                'class'    => 'Automatic',
                                'function' => 'every_time',
                                'filename' => 'Automatic.php',
                                'filepath' => 'hooks',
                                //'params'   => array('beer', 'wine', 'snacks')
                                );

/* End of file hooks.php */
/* Location: ./system/application/config/hooks.php */

if( get_option('enable_audit_log') == 1)
{
	$hook['pre_controller'][] = array(
		'class' => 'Audit_log' ,
		'function' => 'init' ,
		'filename' => 'Audit_log.php' ,
		'filepath' => 'hooks',
	);
	
	$hook['post_controller'][] = array(
		'class' => 'Audit_log' ,
		'function' => 'save' ,
		'filename' => 'Audit_log.php' ,
		'filepath' => 'hooks',
	);
}
