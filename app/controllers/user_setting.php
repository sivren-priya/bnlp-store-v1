<?php
class user_setting extends form
{
	function __construct()
	{
		parent::form('vt_users');
		
		$input_fields = array(
			'General' => array(
				'Localisation' => array(
					'language' => array(
						'type' => 'list' ,
						'data_set' => get_available_languages() ,
						'default' => 'en' ,
					), 
					'theme' => array(
						'type' => 'list' ,
						'data_set' => get_available_themes() ,
						'default' => 'omikron' ,
					) ,
				) ,
				
				'Personal Information' => array(
					'first_name' => array(
						'rules' => 'required',
					) ,
					'last_name' ,
					'address' => array('type' => 'multitext') ,
					'mobile' ,
					'phone' ,
					'email' ,
					'birth_date' => array('type' => 'date') ,
					//'ssn' ,
					'contact_name' ,
					'contact_phone' ,
					'contact_relation' ,
				),

				'Change Password' => array(
					'old_password' => array('width' => 'full' , 'intable' => 'no') ,
					'new_password' => array('width' => 'full' , 'intable' => 'no') ,
					'new_passconf' => array('width' => 'full' , 'intable' => 'no', 'label' => 'Repeat New Password') ,
				) ,
			) ,
		);

		$this->totp_enabled = false;
		if( get_option('totp_enabled') )
		{
			$site_url = site_url();
			$uid = session_get('uid');
			
			$rs = $this->db->query("SELECT * FROM vt_totp WHERE vt_user_id = '$uid'");
			if(mysqli_num_rows($rs) == 1) 
			{
				$u_totp = mysqli_fetch_array($rs);
				$totp_key = $u_totp['secret_key'];
				$this->totp_enabled = ( $u_totp['enabled']==1 );
			}
			$account = trim( get_option("application_title") );
			$account = str_replace( ' ', '_', $account );
			$qr_code = $this->base32_encode($totp_key);

			$s_content = '
			<input type="text" name="secret_key" id="secret_key" value="'.$totp_key.'" readonly="readonly"><input type="button" value="Generate Key" id="gen_key">
			<script type="text/javascript">
			var keyfields = $( "#GoogleAuthenticatorSettings_input_section .input_section_fields .entry > tbody > tr:nth-child(2)" );
			keyfields.hide();
			if($("input:radio[name=\'totp_enabled\']:checked").val() == "1") keyfields.show();
			$("#gen_key").click(function() {
				$("#secret_key").val("...");
				$("#ga_key").val("");
				$.post("'.$site_url.'/user_setting/ajx_getkey", { source: "user"}, function(data) { 
					$("#secret_key").val("");
					if(data.key) 
						$("#secret_key").val( data.key );
					if(data.ga_key) 
						$("#ga_key").val( data.ga_key );
						$(".qr_content").html( "<img src=\'https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=otpauth://totp/'.$account.'?secret="+ data.ga_key +"&choe=UTF-8\'/>" );
				}, "json").error(function() { 
					$("#secret_key").val("");
				});
			});
			$("input:radio[name=\'totp_enabled\']").bind("change", function(){
				var keyfields = $( "#GoogleAuthenticatorSettings_input_section .input_section_fields .entry > tbody > tr:nth-child(2)" );
				if($(this).val() == 1) keyfields.show();
				else keyfields.hide();
			});
			</script>
			';

			$qr_img = '';
			if( $totp_key ) $qr_img = '<img src="https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=otpauth://totp/'.$account.'?secret='.$qr_code.'&choe=UTF-8" />';
			$ga_content = '
			<input type="text" name="ga_key" id="ga_key" value="'.$qr_code.'" disabled="disabled"><input type="button" value="QR Code" id="qr_code_btn">
			<style>
			input#secret_key, input#ga_key { margin-right: 8px; }
			.modal_form {
				display: none; background: white; border: 1px solid #999; 
				padding: 10px 20px; position: absolute; top: 0px; left: 50%;  
				box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
			}
			.modal_close { float: right; margin: 15px 0; color: #666; font-weight: bold !important; cursor: pointer; }
			.modal_close:hover { color: #000; }
			.qr_content { min-width: 120px; }
			</style>
			<div id="back" style="display:none;clear:both;background:rgba(0,0,0,0.5);position:fixed;top:0;left:0;right:0;bottom:0;"></div>
			<div id="qr_code_view" class="modal_form">
				<span class="modal_close">X</span>
				<h4>QR Code</h4>
				<input type="hidden" id="sms_borrower_id" name="sms_borrower_id" value="" />
				<div class="qr_content">
					'.$qr_img.'
				</div>
			</div>
			<script type="text/javascript">
			$(".modal_close").click(function(){
				$(".modal_form, #back").hide();
			});
			$("#qr_code_btn").click(function(){
				$(".modal_form, #back").show();
			});
			</script>
			';
			
			$input_fields['Google Auth']['Google Authenticator Settings'] = array(
				"totp_enabled" => array(
					'type' => 'boolean', 
					'width' => 'full', 
					'label' => 'Enable Google Authenticator',
					'intable' => 'no'
				),
				"secret_key" => array( 
					'label' => 'Secret', 
					'type' => 'custom_html', 
					'content' => $s_content,
					'intable' => 'no'
				),
				"ga_key" => array( 
					'label' => 'Google Authenticator Secret key', 
					'type' => 'custom_html', 
					'content' => $ga_content,
					'intable' => 'no'
				),
			);
		}
		
		$this->set_input_fields($input_fields);
		
		$this->set_config('disable_add' , 1);
	
	}
	
	function add()
	{
		$this->edit();
	}
	
	function view()
	{
		$this->edit();
	}
	
	/**
		
	*/
	function load_db_to_controls($key)
	{
		$uid = session_get('uid');
		
		$query = "SELECT * FROM vt_users WHERE id = '$uid'";
		
		$result = $this->db->query($query);
		
		if(!$result)
		{
			flash_error('error' , 'User information could not be fetched');
		}
		
		$r = mysqli_fetch_array($result);
		
		foreach ( $this->get_input_controls() as $f => $i)
		{
			$i->set_db_value( $r[$f] );
		}
			
		return true;
	}
	
	/**
		Function to update data in database - called via the edit form of a module
	*/
	function update_data ( $edit_key )
	{
		$uid = session_get('uid');
		
		//Get the options from form
		$data_set = $this->get_data_set();
		
		if($this->db->update_record('vt_users' , $data_set , "id = '$uid'"))
		{
			flash_message('Settings updated');
		}
		else
		{
			flash_message('error' , 'Settings update failed');
			return false;
		}
		
		/*
			Things to do after saving settings
			1. Reload language
			2. Reload Theme
		*/
		
		session_set('language' , $this->get_input('language'));
		session_set('theme' , $this->get_input('theme') );
		
		
		/*
			Check for change password data
		*/
		
		$old_password = P('old_password');
		$new_password = P('new_password');
		$new_passconf = P('new_passconf');
		
		if(strlen($old_password) or strlen($new_password) or strlen($new_passconf))
		{
			$result = $this->db->query("SELECT * FROM vt_users WHERE password = MD5('$old_password') AND id = '$uid'");
			if(mysqli_num_rows($result))
			{
				if($new_password == $new_passconf)
				{
					$result = $this->db->update_record('vt_users' , array('password' => md5($new_password), 'last_password_change_date' => date('Y-m-d')) , "id = '$uid'");
					flash_message('Password changed successfully');
					
					return true;
				}
				else
				{
					flash_message('error' , 'New Passwords. Password not changed');
				}
			}
			else
			{
				flash_message('error' , 'Incorrect Old Password. Password not changed');
			}
			
			return false;
		}
			
		return true;
	}
	
	/* (2016-08-31)Ryan: Custom validation */
	function validate_input()
	{
		$old_password = P('old_password');
		$new_password = P('new_password');
		$new_passconf = P('new_passconf');
		
		/* check first if one of the fields contains a value */
		$any_pass_field_has_value = strlen($old_password) or strlen($new_password) or strlen($new_passconf);
		
		/* check if new password policy is not applied to user password */
		$user_id = session_get('uid');
		$new_password_policy_not_applied = ($this->db->get_first("SELECT last_password_change_date FROM vt_users WHERE id = '$user_id'") == '0000-00-00');
		
		if($any_pass_field_has_value or $new_password_policy_not_applied)
		{
			/* Filter must check if password submitted has minimum 8 characters 
			   with a number, a capital letter and a symbol. 
			 */
			$password_errors = array();
			
			/* check for password length */
			if(strlen($new_password) < 8)
			{
				$password_errors[] = "New Password has to have a minimum of 8 characters.";
			}
			
			/* check if the password has atleast 1 capital letter */
			if(!preg_match('/[A-Z]/', $new_password)) 
			{
				$password_errors[] = "New Password has to have atleast one capital letter.";
			}
			
			/* check if the password has atleast one symbol */
			if(!preg_match('/[^a-zA-Z\d]/', $new_password)) 
			{
				$password_errors[] = "New Password has to have atleast one symbol.";
			}
			
			if(count($password_errors) > 0)
			{
				$this->validation_errors['password'] = implode('<br>', $password_errors);
			}
			
			/* initially check if custom validations passed */
			$custom_validations_passed = (count($this->validation_errors) == 0);
			
			return $this->__call('validate_input') && $custom_validations_passed;
		}
		
		return true;
	}
	
	/* Check if column last_password_change_date has a date greater than 0000-00-00. 
	   If this is true then it means that the user password has been updated and applied the new password policy. 
	 */
	function check_password_changed()
	{
		$user_id = session_get('uid');
		if(strtotime($this->db->get_first("SELECT snooze_date FROM vt_users WHERE id = '$user_id'")) > time())
		{
			die( json_encode(array('changed' => true)) );
		}
		if($this->db->get_first("SELECT last_password_change_date FROM vt_users WHERE id = '$user_id'") > '0000-00-00')
		{
			die( json_encode(array('changed' => true)) );
		}
		
		die( json_encode(array('changed' => false)) );
	}
	function snoooze()
	{
		$days=$_GET['days'];
		$date = date('Y-m-d',strtotime("+$days day"));
		
		$user_id = session_get('uid');
		$this->db->query("UPDATE vt_users SET snooze_date='$date' WHERE id = '$user_id'");
		goback();
	}

	/**
		@details
		Things to do after insert
		1. Save the roles multi entry
		
		@author Prasshhant Pugalia
	*/
	function do_after_insert($user_id)
	{
		$user_id = session_get('uid');
		//$this->_input_controls['roles']->save_multi_field($user_id);

		//insert google authentication settings
		if( get_option('totp_enabled') )
		{
			$this->update_totp( $this->get_input('totp_enabled'), $this->get_input('secret_key'), $user_id );
		}
	}
	
	function do_after_update($user_id)
	{
		$user_id = session_get('uid');

		//update google authentication settings
		if( get_option('totp_enabled') )
		{
			$this->update_totp( $this->get_input('totp_enabled'), $this->get_input('secret_key'), $user_id );
		}
	}

	function process_edit_form()
	{
		if( get_option('totp_enabled') )
		{
			$value = $this->totp_enabled ? '1' : '0';
			$this->set_input('totp_enabled' , $value); 
		}
	}

	function ajx_getkey()
	{
		if( P('source') == 'user' )
		{
			$keys = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890';
			$seckey = '';
			for ($i = 0; $i < 10; $i++) {
				$seckey .= substr(str_shuffle($keys), 0, 1);
			}
			$ga_key = $this->base32_encode($seckey);
			die( json_encode(array('key' => $seckey, 'ga_key' => $ga_key )) );
		}
		die( json_encode(array('key' => '')) );
	}

	function base32_encode( $key )
	{
		$code = '';
		require_once(BASEPATH.'lib/Base32.php');
		$code = Base32::encode( $key );
		return $code;
	}

	function update_totp( $enabled, $secret_key, $uid )
	{
		if( strlen($secret_key) == 0 )
			$disable = true;

		$result = $this->db->query("SELECT id FROM vt_totp WHERE vt_user_id=$uid");
		if(mysqli_num_rows($result) > 0) 
			if( $disable )
				$this->db->query( "UPDATE vt_totp SET `enabled`=0 WHERE `vt_user_id`=$uid" );
			else
				$this->db->query( "UPDATE vt_totp SET `enabled`=$enabled, `secret_key`='$secret_key' WHERE vt_user_id=$uid" );
		else
			if( !$disable )
				$this->db->query( "INSERT INTO vt_totp( `enabled`, `secret_key`, `vt_user_id`) VALUES( $enabled, '$secret_key', $uid)" );
	}

}
