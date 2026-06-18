<?php
/**
	@class user
	
	@details
	Standard Controller for User Management - Part of Administration
	Add, Edit, Delete users of the system
	Present in all applications
	
	online column in view field is available only if vt_sessions table exists and session type = database in configuration
	
	@author Prasshhant Pugalia
*/
class user extends form
{
	function __construct()
	{
		parent::form('vt_users');
		$view_fields = array(
			'id'=>array('class'=>'auto'), 
			'username'=>array('class'=>'auto') ,
			'is_enabled' => array('type' => 'boolean') ,
			'name' ,
			'email' ,
			'designation' => array(
				'css_style' => array(
					'class' => 'auto' ,
				) ,
				'class'=>'auto'
			) ,
			'role' => array(
				'css_style' => array('class' => 'auto'), 
				'class'=>'auto'
			) ,
			'parent' => array('class'=>'auto') ,
		);
		
		//vt_sessions exists and session type is database
		if($this->db->table_exists('vt_sessions') and config_item('session_type') == 'database')
		{
			
			//Add the online column since we can see who is online
			$view_fields['online'] = array('type' => 'boolean', 'class'=>'auto');
			
			//Make a view code appropriate
			$this->view_code = array(
				'select' => array(
					'u.*' ,
					'name' => "CONCAT(u.first_name, ' ', u.last_name)" ,
					//Will show csv for multiple rows
					'role' => "(SELECT GROUP_CONCAT(vr.name SEPARATOR ', ') FROM vt_user_roles vur LEFT JOIN vt_roles vr ON vur.role_id=vr.id WHERE vur.user_id=u.id)" ,
					
					'designation' => 'd.name', 
					'parent' => 'pu.first_name' ,
					'online' => '(s.username IS NOT NULL)'
				) ,
					
				'from' => 'vt_users u ',
				'master' => 'u' ,
				'join' => array(
					'vt_designations d ON u.designation_id = d.id' ,
					'vt_users pu ON u.parent_id = pu.id' ,
					'vt_sessions s ON s.username = u.username'
				) ,
			);
		}
		
		//vt_sessions does not exist
		else
		{
			$this->view_code = array(
				'select' => array(
					'u.*' ,
					'name' => "CONCAT(u.first_name, ' ', u.last_name)" ,
					//Will show csv for multiple rows
					'role' => "(SELECT GROUP_CONCAT(vr.name SEPARATOR ', ') FROM vt_user_roles vur LEFT JOIN vt_roles vr ON vur.role_id=vr.id WHERE vur.user_id=u.id)" ,
					
					'designation' => 'd.name', 
					'parent' => 'pu.first_name' ,
				) ,
					
				'from' => 'vt_users u ',
				'master' => 'u' ,
				'join' => array(
					'vt_designations d ON u.designation_id = d.id' ,
					'vt_users pu ON u.parent_id = pu.id' ,
				) ,
			);
		}
		
		$this->set_view_fields($view_fields);
		
		$input_fields = array(
			array(
				'User Information' => array(
					
					'username' => array(
						'rules' => 'required',
					) ,
					
					'password' => array(
						'type' => 'password' ,
						//'rules' => 'required' ,
					),
					
					//'code' ,
					
					'parent_id' => array(
						'label' => 'Parent' ,
						'type' => 'dropdown' ,
						'dropdowndata' => array('', 'vt_users', 'id', array('username', 'first_name'))
					) ,
					
					'is_enabled' => array(
						'label' => 'Enabled' ,
						'type' => 'boolean' ,
						'default' => '1'
					) ,
					
					// 'language' => array(
					// 	'type' => 'list' ,
					// 	'data_set' => get_available_languages() ,
					// ) ,
					
					// 'theme' => array(
					// 	'type' => 'list' ,
					// 	'data_set' => get_available_themes() ,
					// 	'default' => 'blue2' ,
					// )
				) ,
				
				'Access Security' => array(
					
					// 'designation_id' => array(
					// 	'label' => 'Designation' ,
					// 	'type' => 'dropdown' ,
					// 	'dropdowndata' => array('', 'vt_designations', 'id', 'name')
					// ) ,
					
					//roles of this user, like admin + staff, what a zoke
					'roles' => array(
						'label' => 'Roles' ,
						'type' => 'multientry' ,
						'intable' => 'no' ,
											
						'multi_table' => 'vt_user_roles' ,
						'parent_field' => 'user_id' ,
																	
						//Atleast one role required sir
						'rules' => 'required', 
																	
						'multi_fields' => array(
							
							'role_id' => array(
								'label' => 'Role' ,
								'type' => 'dropdown' ,
								'dropdowndata' => array('', 'vt_roles', 'id', 'name')
							) ,
						)
					)
				), 
				
				'Personal Information' => array(
					
					'first_name' => array(
						'rules' => 'required',
					) ,
					'last_name' ,
					
					// 'address' => array(
					// 	'type' => 'multitext'
					// ) ,
					
					'mobile' ,
					// 'phone' ,
					// 'email' ,
					
					// 'birth_date' => array(
					// 	'type' => 'date'
					// ) ,
					
					//'ssn' ,
					
					// 'contact_name' ,
					// 'contact_phone' ,
					// 'contact_relation' ,
				)
			)
		);
		if(get_option("show_branch_selection")){
			$input_fields[0]['Personal Information']['branch_id']=array(
						'label' => 'Branch' ,
						'type' => 'dropdown' ,
						'dropdowndata' => array('', 'branch', 'id', 'branch_name')
					);
			
		}

		//print "<pre>";print_r($input_fields);die();
		
		$this->totp_enabled = false;
		if( get_option('totp_enabled') )
		{
			$site_url = site_url();
			$uid = $_GET['id'];
			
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
				$.post("'.$site_url.'/user/ajx_getkey", { source: "user"}, function(data) { 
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
			
			$input_fields['Google Authenticator']['Google Authenticator Settings'] = array(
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
	}
	/**
		@details
		Things to do after insert
		1. Save the roles multi entry
		
		@author Prasshhant Pugalia
	*/
	function do_after_insert($user_id)
	{
		$this->_input_controls['roles']->save_multi_field($user_id);

		//insert google authentication settings
		if( get_option('totp_enabled') )
		{
			$this->update_totp( $this->get_input('totp_enabled'), $this->get_input('secret_key'), $user_id );
		}
	}
	
	function do_after_update($user_id)
	{
		$this->_input_controls['roles']->save_multi_field($user_id);

		//update google authentication settings
		if( get_option('totp_enabled') )
		{
			$this->update_totp( $this->get_input('totp_enabled'), $this->get_input('secret_key'), $user_id );
		}
	}
	
	/**
		Process data set
		1. MD5 hash the password
	*/
	
	function process_data_set()
	{
		$this->data_set['theme'] = 'blue2';
		$this->data_set['language'] = 'en';

		// If some code has been set
		if( trim($this->data_set['code']) ) 
		{
			$code = $this->db->mres( trim($this->data_set['code']) );
		
			if($this->called_method == 'edit') 
			{
				$id = $this->edit_key;
				$count = $this->db->get_count('vt_users', "WHERE id != $id AND code = $code");
			}
			else 
			{
				$count = $this->db->get_count('vt_users', "WHERE code = $code");
			}
			
			if($count > 0) 
			{
				flash_message('error', 'Duplicate Code Error');
				goback();
			}
		}
	}
	
	/**
		User cannot delete himself
	*/
	function do_before_delete($id)
	{
		if($id == session_get('uid'))
		{
			flash_message('error', 'No my friend, you cannot delete your own userid');
			goback();
		}
	}
	
	/* (2016-08-31)Ryan: Custom validation */
	function validate_input()
	{
		if($this->called_method == "add")
		{
			foreach($this->get_input('roles') as $role)
			{
				if($this->db->get_first("SELECT `name` FROM vt_roles WHERE id='{$role['role_id']}'") == "Agent")
				{
					$link = site_url('agent');
					$this->validation_errors['roles'] = "Please go to <a href='$link'>Agent</a> page to create an agent account.";
				}
			}
		
			/* Filter must check if password submitted has minimum 8 characters 
			   with a number, a capital letter and a symbol. 
			   
			   Array $password = ['value' => '', 'old_value' => ''] 
			 */
			$password = P('password');
			$password_errors = array();
			
			/* check for password length */
			if(strlen($password['value']) < 8)
			{
				$password_errors[] = "Password has to have a minimum of 8 characters.";
			}
			
			/* check if the password has atleast 1 capital letter */
			if(!preg_match('/[A-Z]/', $password['value'])) 
			{
				$password_errors[] = "Password has to have atleast one capital letter.";
			}
			
			/* check if the password has atleast one symbol */
			if(!preg_match('/[^a-zA-Z\d]/', $password['value'])) 
			{
				$password_errors[] = "Password has to have atleast one symbol.";
			}
			
			if(count($password_errors) > 0)
			{
				$this->validation_errors['password'] = implode('<br>', $password_errors);
			}
		}
		
		/* initially check if custom validations passed */
		$custom_validations_passed = (count($this->validation_errors) == 0);
		
		return $this->__call('validate_input') && $custom_validations_passed;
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
