<?php
/*
	Standard Controller for Login / Logout
*/
class authentication extends Controller
{
	function authentication()
	{
		parent::Controller();
	}
	
	function index()
	{
		//LOAD THE LOGING PAGE BY DEFAULT
		$this->login();
	}
	
	/**
		@brief
		Login page. Open from frontend
		
		@details
		Takes in the username , password , rememberme fields and tries to log in
		Access class is used to login
	*/
	function login()
	{
		session_start();
		

		//default login processing
		if(P('submit') == 'Login') 
		{
			$username = P('username');
			$password = P('password');
			$remember = P('remember', 0);
			
			$hash = true;
			$counter_id = P('counter', '');
			$_SESSION['branch_session'] = P('branch_session', '');
			
			if($this->access->login($username , $password , $remember , $hash , $counter_id))

			//if($this->access->login($username , $password , $remember))
			{
				// REDIRECT TO page CONTROLLER
				redirect(G('redirect' , site_url('page')));
				
			}
			else
			{
				flash_message('error' , $this->access->get_login_error());
			}
		}
		
		/*
			The username and password have been set in the session from somewhere else and they should be used for login
			example : scintell ,where login to all schools is possible from same homepage
		*/
		else if(isset($_SESSION['persistent_post']))
		{
			$s = $_SESSION['persistent_post'];
			
			$username = $s['username'];
			$password = $s['password'];
			$remember = $s['remember'];
			
			//unset data from the session
			unset($_SESSION['persistent_post']);
			
			//try to login now
			if($this->access->login($username , $password , $remember))
			{
				// REDIRECT TO page CONTROLLER
				redirect(G('redirect' , site_url('page')));
			}
			
			//login failed for some reason
			else
			{
				$data['message'] = 'Invalid Username or Password';
			}
		}
		
		//Load login page by default
		$this->load->view('authentication/login_page' , $data);
	}
	
	/**
		@brief
		Logout a user. Called from frontend
	*/
	function logout()
	{
		$this->access->logout();
	}
	
	/**
		@brief
		AJAX function to check if user is logged in or not. Callable from frontend
		
		@details
		This will be called by a periodic ajax function to check if user is logged in or not
		
		Verify the basic login , otherwise ajax jump will not let the 2nd factor page to stay for long
	*/
	function check_login()
	{
		//$logged = $this->access->is_logged();
		$logged = $this->access->verify_basic_login();
		if($logged === true)
		{
			$o = array('status' => 1);
			
		}
		else
		{
			$o = array('status' => 0);
		}
		
		//output the data
		die( json_encode($o) );
	}
	
	/**
		@brief
		Second factor authentication
		
		@details
		This function does the following things :
		
		1. Send a token
		2. Receive a token for processing
		3. Load token page
	*/
	function second_factor()
	{
		//SEND TOKEN
		if( $_SERVER['REQUEST_METHOD'] == 'POST' and isset($_POST['submit_send_token']) )
		{
			//First generate the token
			$token = $this->access->generate_2nd_factor_token();
			$user_id = session_get('uid');
		
			//now call the function to send the token, this is mentioned in configuration
			$tango = config_item('2nd_factor_auth_function');
			
			$class = $tango[0];
			$method = $tango[1];
			
			if( strlen($class) and strlen($method) )
			{
				$ob = $this->load->library($class);
				$ob->$method($user_id , $token);
			}
			
			flash_message('success' , "Secure Code has been sent. Please click the send button again if you have not received it soon.");
		}
		
		//PROCESS SUBMITTED TOKEN
		else if( $_SERVER['REQUEST_METHOD'] == 'POST' and isset($_POST['submit']) )
		{
			$token = P('token');
			
			if($this->access->submit_2nd_factor($token))
			{
				//	2nd factor accepted
				//	REDIRECT TO page CONTROLLER
				redirect(G('redirect' , site_url('page')));
			}
			
			//2nd factor rejected
			else
			{
				$data['message'] = $this->access->get_login_error();
			}
		}
		
		//Load login page by default
		$this->load->view('authentication/second_factor' , $data);
	}
	
	/**
		@brief
		Switch roles (only for admin and roots)
		
		@details
		This feature enables admin and root users to switch roles without the need to login from another username.
		This also enables easier testing of RBAC features
	*/
	function switch_role()
	{
		if(isset($_POST['submit_switch']))
		{
			$roles = $_POST['roles'];
				
			$role_ids = array_keys($roles);
			
			//Now switch over to these ids
			if($this->access->set_roles($role_ids))
			{
				flash_message('success' , 'Roles swtiched');
			}
			else
			{
				flash_message('error' , 'Some error');
			}
		}
		
		goback();
	}
	
	/**
		@brief
		Revert back to original roles, if some switching was done.
		
		@details
		It gets back the original role ids saved in the session and sets them via the "Access" library
	*/
	function revert_roles()
	{
		$role_ids = session_get('original_role_ids');
		
		//Now switch over to these ids
		if($this->access->set_roles($role_ids))
		{
			flash_message('success' , 'Roles reverted');
		}
		else
		{
			flash_message('error' , 'Some error');
		}
		
		goback();
	}
	
	/**
		@brief
		Give additional root privileges to admin :)
	*/
	function sudo()
	{
		//make this user a root
		$this->access->make_root();
	}
	
	/**
		@brief
		Give additional root privileges to admin :)
	*/
	function ludo()
	{
		$this->access->quit_root();
	}

	function google_authentication_advance_cash() {
		//PROCESS SUBMITTED TOKEN
		if( P('source')=='google_authenticator_form' )
		{
			$token = P('token');
			
			if($this->access->check_totp_token_advance_cash($token))
			{
				session_set('totp_auth' , 1);
				redirect(G('redirect' , site_url('page')));
			}
			else
				$data['message'] = $this->access->get_login_error();
		}
		
		//Load google_authenticator page by default
		$this->load->view('authentication/google_authenticator_advance_cash' , $data);

	}

	function google_authentication()
	{
		if( $this->access->verify_basic_login() )
		{
			//PROCESS SUBMITTED TOKEN
			if( P('source')=='google_authenticator_form' )
			{
				$token = P('token');
				
				if($this->access->check_totp_token($token))
				{
					session_set('totp_auth' , 1);
					redirect(G('redirect' , site_url('page')));
				}
				else
					$data['message'] = $this->access->get_login_error();
			}
			
			//Load google_authenticator page by default
			$this->load->view('authentication/google_authenticator' , $data);
			
		}
		else
		{
			//Load login page by default
			redirect( site_url("authentication/login") );			
		}
	}
}
