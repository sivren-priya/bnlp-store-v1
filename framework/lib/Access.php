<?php
/**
	Author : Prasshhant Pugalia
	Url : http://www.omikron.in/
	
	Access Library - Does Access authentication related things
	
*/
class Access
{
	function __construct()
	{
		//Load database library
		$this->db = load_class('Database');
	}
	
	/**
		@brief
		Check permission of the CURRENT class and method taken from the url
	*/
	function check_permission()
	{
		$uri = load_class('Uri');
		
		//$module = $uri->get_module();
		$class = $uri->get_class();
		$method = $uri->get_method();
				
		return $this->get_permission($class , $method);
	}
	
	/**
		@brief
		Get permission for Class + Method from RBAC grid
	*/
	function get_permission($class , $method = 'index')
	{
		$permissions = session_get('rbac_permissions');
		
		$class = strtolower($class);
		
		/*
			Allow access if the following conditions are true :
			
			1. If class is a globally allowed class requiring no permission
			2. If the role is an admin - Hence admin can access anything thats not in the RBAC Permission grid, 
			its easy way to keep configuration size smaller
		*/
		$config = load_class('Config');
		$config->load('rbac' , TRUE);
		
		$allowed_classes = $config->item('no_rbac_controllers' , 'rbac');
		$allowed_methods = $config->item('no_rbac_methods' , 'rbac');
		
		$group_auth_methods = $config->item('group_rbac_methods' , 'rbac');
		
		$group_auth = false;
		
		$gams = array();
		
		//of specific class
		$gam = $group_auth_methods[$class.':'.$method];
		
		$gams[] = $gam;
		
		//of all classes
		$gam = $group_auth_methods['*:'.$method];
		
		$gams[] = $gam;
		
		foreach($gams as $gam)
		{
			//array of methods , example '*:input_gate' => array('add' , 'edit'),
			if(is_array($gam))
			{
				foreach($gam as $c => $gm)
				{
					//$c is a class and its some other class , and not current class
					if(is_array($gm))
					{
						foreach($gm as $mm)
						{
							if($permissions[$c][$mm] == 1)
							{
								$group_auth = true;
								break 2;
							}
						}
					}
					
					//$gm method from current class itself
					if($permissions[$class][$gm] == 1)
					{
						$group_auth = true;
						break;
					}
				}
			}
		}
		
		
		if ( in_array($class , $allowed_classes) or is_admin() or is_root() or $permissions[$class][$method] == 1 or in_array($method , $allowed_methods) or $group_auth )
		{
			//OK - Permission Granted
			return true;
		}
		else
		{
			//No - Permission not granted
			return false;
		}
	}
	
	/**
		@brief
		Check if current user has permission for a class:method
	*/
	function has_permission($class , $method = 'index')
	{
		return $this->get_permission($class , $method);
	}
	
	/**
		@brief
		Get the RBAC permission for a given link
	*/
	function get_permission_from_link($link)
	{
		if($link == '#')
		{
			return true;
		}
		
		list($class , $method) = explode('/' , $link);
		
		$method = strlen($method) ? $method : 'index';
		
		return $this->get_permission($class , $method);
	}
	
	/**
		@brief
		Get the login error
	*/
	function get_login_error()
	{
		return $this->login_error_message;
	}
	
	/**
		@brief
		Set a login error
	*/
	function set_login_error($message)
	{
		$this->login_error_message = $message;
	}
	
	/**
		@brief
		Worker Method to login a user into the system
		remember - To remember or not
	*/
	function login($username , $password , $remember = 0 , $hash = true , $counter_id)
	{
		//CHECK THE DATABASE
		$username = $this->db->mres($username);
		$password = $this->db->mres($password);
		
		$password = $hash ? md5($password) : $password;
		
		$result = $this->db->query("SELECT * FROM vt_users WHERE username = '$username' AND password = '$password'");
		
		if(mysqli_num_rows($result) == 1)
		{
			$r = mysqli_fetch_array($result);
			
			//Is user enabled to login ?
			if($r['is_enabled'] == 1)
			{
				
				//Data to save in session
				$session_data = array(
					'logged' => true , 
					'username' => $r['username'] ,
					'profile_image' => $r['profile_image'] ,
					'uid' => $r['id'] ,
					'login_time' => time() ,
					'system' => true ,
					'ua_hash' => md5($_SERVER['HTTP_USER_AGENT']) ,
					'language' => non_empty($r['language'] , get_option('application_language') , 'en') ,
					'theme' => non_empty($r['theme'] , get_option('application_theme') , 'omikron'),
					'counter_id' => $counter_id
				);
				
				session_set($session_data);
		
				//REGENERATE SESSION ID , FOR STRONGER SECURITY
				session_regenerate_id();
				
				//Load the RBAC permission grid inside the session
				$this->load_rbac_permissions($r['id']);
			}
			else
			{
				$this->set_login_error("User Not Enabled");
				return false;
			}
			
			//Remember me cookies
			if($remember)
			{
				//100 days ?
				setcookie(SYSTEM.'username' , $username , time()+60*60*24*100, "/");
				setcookie(SYSTEM.'password' , $password , time()+60*60*24*100, "/");
			}
			
			return true;
		}
		/*
		//Try developer login , the root login
		else if($username == 'root')
		{
			$result = $this->db->query("SELECT value FROM options WHERE name = 'root_password' AND value = '$password'");
			
			if(mysqli_num_rows($result))
			{
				$r = mysqli_fetch_array($result);
			
				$session_data = array(
					'logged' => true , 
					'username' => 'root' ,
					'uid' => 0 ,
					'login_time' => time() ,
					'system' => true ,
					'ua_hash' => md5($_SERVER['HTTP_USER_AGENT']) ,
					'language' => get_option('application_language' , 'en') ,
					'theme' => get_option('theme' , 'omikron') ,
					'role' => config_item('root_role') ,
					//'can_switch_role' => true ,
					'is_root' => true ,
				);
				
				session_set($session_data);
							
				//REGENERATE SESSION ID , FOR STRONGER SECURITY
				session_regenerate_id();
				
				if($remember)
				{
					setcookie(SYSTEM.'username' , $username , time()+60*60*24*100, "/");
					setcookie(SYSTEM.'password' , $password , time()+60*60*24*100, "/");
				}
				
				return true;
			}
		}
		*/
		else
		{
			$this->set_login_error("Invalid username or password");
			return false;
		}
	}
	
	/**
		@brief
		Load the RBAC permissions for a specific user_id , to be used only during login , and not role switching
	*/
	function load_rbac_permissions($user_id)
	{
		$result = $this->db->query("SELECT ur.role_id , r.name FROM vt_user_roles ur LEFT JOIN vt_roles r ON ur.role_id = r.id WHERE user_id = '$user_id'");
		
		$role_ids = array();
		$role_names = array();
		while($r = mysqli_fetch_array($result))
		{
			$role_ids[] = $r['role_id'];
			$role_names[] = $r['name'];
		}
		//print_r($role_ids);
		//Array of role names or roles
		//session_set('roles' , $role_names );
		
		$this->set_roles($role_ids);
		
		//String of role labels
		//session_set('role_label' , implode(',' , $role_names) );
		
		//For admin , enable role switching
		if( in_array('admin', $role_names) )
		{
			session_set('can_switch_role' , true );
			
			//original role ids of this user , admin + something else of course
			session_set('original_role_ids' , $role_ids );
		}
	}
	
	/**
		@brief
		Set the role , and permissions of current login to a set of role ids
	*/
	function set_roles($role_ids)
	{
		//Store the role ids in session as an array
		session_set('role_id' , $role_ids);	//deprecation ?
		session_set('role_ids' , $role_ids);
		
		$role_id_str = implode(',' , $role_ids);
		$rows = $this->db->get_rows("SELECT * FROM vt_roles WHERE id IN ($role_id_str)");
		
		$role_names = array();
		$role_codes = array();
		foreach($rows as $row)
		{
			$role_names[] = $row['name'];
			$role_codes[] = $row['code'];
		}
		
		//Set the role names and role codes array , and the role label as well
		session_set('roles' , $role_names );
		session_set('role_codes' , $role_codes );
		session_set('role_label' , implode(',' , $role_names) );
		
		$role_id = implode(',' , $role_ids);
		
		$result = $this->db->query("SELECT p.* , m.name as method , c.name as class FROM vt_permissions as p STRAIGHT_JOIN vt_methods as m ON p.method_id = m.id STRAIGHT_JOIN vt_classes as c ON m.class_id = c.id WHERE role_id IN ($role_id)");
		
		$permissions = array();
		
		while($r = mysqli_fetch_array($result))
		{
			$class = $r['class'];
			$method = $r['method'];
			
			//Add up the permissions so 0 | 1 = 1
			$permissions[$class][$method] = intval($r['permission']) | intval($permissions[$class][$method]);
		}
		
		//Store the permission grid in session
		session_set('rbac_permissions' , $permissions );
		
		return true;
	}
	
	/**
		@brief
		Get the permissions of role ids as an array
	*/
	function get_role_permissions($roles_ids)
	{
		
	}
	
	/**
		@brief
		Check if user is logged in
	*/
	function is_logged()
	{
		//is basic login correct
		if($this->verify_basic_login())
		{
			//google authenticator
			$this->first_level_passed = true;
			if( get_option('totp_enabled') )
			{
				//if enabled for current user
				if( $this->is_totp_enabled() )
					if( !session_get('totp_auth')==1 )
						return false;
			}
			session_set('totp_auth' , 1);

			//basic login verified means we are at level 1
			$this->login_level = 1;
			
			//is 2nd factor needed ??
			if(get_option('enable_2nd_factor_auth') == 1)
			{
				// verify 2nd factor
				if( $this->verify_2nd_factor() )
				{
					return true;
				}
				
				return false;
			}
			
			//2nd factor not needed , login OK
			return true;
		}
		
		//basic login is false
		return false;
	}
	
	/**
		@brief
		Get the current login level
		
		@details
		0 - no login done
		1 - means basic login is done
		2 - means 2nd factor also done
	*/
	function get_login_level()
	{
		return $this->login_level;
	}
	
	/**
		@brief
		Verify the basic login
	*/
	function verify_basic_login()
	{
		//If not logged in
		if( ! strlen(session_get('username')) or session_get('logged') != true or session_get('system') != true )
		{
			//Attempt cookie login
			return $this->cookie_login();
		}
		//Logged in
		else
		{
			return true;
		}
	}
	
	/**
		@brief
		Function to verify the 2nd factor
	*/
	function verify_2nd_factor()
	{
		//If 2nd factor has not been validated , then check if lock exists
		if(session_get('2nd_factor') == 1)
		{
			return true;
		}
		
		return false;
	}
	
	/**
		@brief
		Accept submission of 2nd factor token
	*/
	function submit_2nd_factor($token)
	{
		//USER ID - who created the token
		$uid = session_get('uid');
		
		//The 
		$lock = session_get('2nd_factor_lock');
		
		$result = $this->db->query("SELECT * FROM vt_sf_tokens WHERE user_id = '$uid' AND token = '$token' AND `lock` = '$lock'");
		
		if( mysqli_num_rows($result) > 0 )
		{
			//Check database
			session_set('2nd_factor' , 1);
			return true;
		}
		else
		{
			$this->set_login_error('Invalid Secure Code');
		}
		
		return false;
	}
	
	/**
		@brief
		This function generates a 2nd factor lock and token
	*/
	function generate_2nd_factor_token()
	{
		//First generate a lock and token pair
		$lock = md5(microtime(true));
		$token = random_string(6, 'numeric');
		
		$t = array(
			'lock' => $lock , 
			'token' => $token , 
			'user_id' => session_get('uid') ,
		);
		
		session_set('2nd_factor_lock' , $lock);
		
		//Insert into database
		if(!$this->db->insert('vt_sf_tokens' , $t))
		{
			flash_message('error' , 'Token generation failed' . $this->db->error_query());
			goback();
		}
		
		return $token;
	}
	
	/**
		@brief
		Try to login from cookie
	*/
	function cookie_login()
	{
		/* Check if user has been remembered */
		if(isset($_COOKIE[SYSTEM.'username']) and isset($_COOKIE[SYSTEM.'password']))
		{
			$username = $_COOKIE[SYSTEM.'username'];
			$password = $_COOKIE[SYSTEM.'password'];
			
			//Relogin without remember me and without hashing password
			return $this->login($username , $password , 0 , false);
		}
		else
		{
			return false;
		}
	}
	
	/**
		@brief
		Logout the current session
		
		Is it a good idea to clear the whole session ??
		Only unset the relevant variables
	*/
	function logout()
	{
		session_start();
	 	
	 	//reset the global session array
	 	//$_SESSION = array();
	 	
	 	//Data to save in session
		$session_data = array(
			'is_root' => null, 
			'logged' => null , 
			'2nd_factor' => null ,
			'totp_auth' => null ,
			'username' => null ,
			'profile_image' => null ,
			'uid' => null ,
			'login_time' => null ,
			'system' => null ,
			'ua_hash' => null ,
			'language' => null ,
			'theme' => null ,
			
			//Rbac related fields
			'role_id' => null ,
			'role_ids' => null ,
			'roles' => null ,
			'role_codes' => null ,
			'role_label' => null ,
			'rbac_permissions' => null ,
		);
		
		
		session_set($session_data);
	 	
	 	//remove remember me cookies if they exist
	 	if ( isset($_COOKIE[SYSTEM.'username']) ) 
	 	{
	 		setcookie( SYSTEM.'username' , '' , time()-42000 , '/' );
	 		setcookie( SYSTEM.'password' , '' , time()-42000 , '/' );
	 	}
	 	
	 	//destroy session
	 	//session_destroy();
	 	
	 	/*
			Check current controller and method
			if authentication/login then do not redirect
			else redirect
		*/
		$uri = load_class('Uri');
		
		//$module = $uri->get_module();
		$class = $uri->get_class();
		$method = $uri->get_method();
		
		if($class == 'authentication' and $method == 'login')
		{
		
		}
		
		else
		{
	 		//REDIRECT TO LOGIN PAGE
	 		redirect( site_url('authentication/login') );
	 	}
	}
	
	/**
		@brief
		Convert admin into a root
	*/
	function make_root()
	{
		if(is_admin())
		{
			session_set('is_root' , true);
			flash_message('success' , 'You are now ROOT!!');
		}
		
		goback();
	}
	
	/**
		@brief
		Quit the super root
	*/
	function quit_root()
	{
		session_set('is_root' , null);
		goback();
	}

	function check_totp_token( $token )
	{
		$class = 'Totp_auth';
		$paths = array( APPPATH.'lib/'.$class.EXT, BASEPATH.'lib/'.$class.EXT );
		foreach( $paths as $p ) 
			if( file_exists($p) ) 
			{
				$totp_auth_exists = true;
				break;
			}
	
		if( $totp_auth_exists ) 
		{
			$totp_auth = load_class( $class );
			$totp_auth->authorize( $token, $this->get_totp_key() );
			if( !$totp_auth->accepted )
			{
				$this->set_login_error("Login Failed.");
				if( !$totp_auth->success_get_time_server ) flash_message( 'error', 'Failed to get ntp server time' );
				
				// echo "<div style='display:block;'>The time should be synchronized to your phone/mobile device.<br/>";
				// echo date( "d h:i:s", time() ) . "<br/>";
				// echo date( "d h:i:s", $totp_auth->time ) . "<br/>";
				// var_dump( $totp_auth->generated_tokens ); echo "</div>"; //debugging purpose
				
				return false;
			}
		}
		return true;
	}

	function check_totp_token_advance_cash( $token )
	{
		$class = 'Totp_auth';
		$paths = array( APPPATH.'lib/'.$class.EXT, BASEPATH.'lib/'.$class.EXT );
		foreach( $paths as $p ) 
			if( file_exists($p) ) 
			{
				$totp_auth_exists = true;
				break;
			}
	
		if( $totp_auth_exists ) 
		{
			$totp_auth = load_class( $class );
			$totp_auth->authorize( $token, $this->get_totp_key_advance_cash() );
			if( !$totp_auth->accepted )
			{
				$this->set_login_error("Login Failed.");
				if( !$totp_auth->success_get_time_server ) flash_message( 'error', 'Failed to get ntp server time' );
				
				// echo "<div style='display:block;'>The time should be synchronized to your phone/mobile device.<br/>";
				// echo date( "d h:i:s", time() ) . "<br/>";
				// echo date( "d h:i:s", $totp_auth->time ) . "<br/>";
				// var_dump( $totp_auth->generated_tokens ); echo "</div>"; //debugging purpose
				
				return false;
			}
		}
		return true;
	}

	function get_totp_key_advance_cash()
	{
		$uid = session_get('uid');
		return $this->db->get_first("SELECT `secret_key` FROM totp_advance_cash");
	}
	
	function get_totp_key()
	{
		$uid = session_get('uid');
		return $this->db->get_first("SELECT `secret_key` FROM vt_totp WHERE vt_user_id = '$uid'");
	}
	
	function is_totp_enabled()
	{
		$uid = session_get('uid');
		return ( $this->db->get_first("SELECT `enabled` FROM vt_totp WHERE vt_user_id = $uid") == 1 );
	}
}
