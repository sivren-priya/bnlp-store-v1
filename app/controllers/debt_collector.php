<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	Debt Collector Module
	
*/
class debt_collector extends form
{
	function __construct()
	{
		parent::form('debt_collectors');
		
		$view_fields = array( 
							'name', 
							);
		$this->set_view_fields($view_fields);
		
		$this->set_view_fields_a($view_fields_a);
		
		$this->view_code = array(
								'select' => array(
												'dc.*',
												) ,
									
								'from' => "debt_collectors dc",
								'master' => 'dc', 
								'join' => array(), 
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
								), 
								'Login Details' => array(
									'username' => array('intable' => 'no', 'rules' => 'required'), 
									'password' => array('type' => 'password', 'intable' => 'no', 'rules' => 'required'), 
								), 
							)
						);
		$this->set_input_fields($input_fields);
	}
	
	function do_after_insert($id)
	{
		$name = $this->get_input('name');
		$username = $this->get_input('username');
		$password = $this->get_input('password');
		
		$dc_role_id = $this->db->get_first("SELECT id FROM vt_roles WHERE name = 'Debt Collector'");
		if(!$dc_role_id)
		{
			flash_message("error", "Debt Collector Role not found.");
			goback();
		}
		
		#Create VT_USER for the debt collector to be able to login.
		$sql = "INSERT INTO vt_users(username, password, parent_id, is_enabled, theme, first_name) VALUES('$username', '$password', '1', '1', 'blue1', '$name')";
		if($this->db->query($sql))
		{
			#GET vt_user_id FOR the Debt Collector
			$vt_user_id = $this->db->get_last_insert_id();
			if($this->db->query("UPDATE debt_collectors SET vt_user_id = '$vt_user_id' WHERE id = '$id'"))
			{
				#Create vt_user_role for the user
				if($this->db->query("INSERT INTO vt_user_roles(user_id, role_id) VALUES('$vt_user_id', '$dc_role_id')"))
				{
					flash_message("success", "Debt Collector's Username assigned successfully");
				}
			}
			
		}
		else
		{
			flash_message("error", "Failed to assign username to Debt Collector");
		}
	}
	
	function do_after_update($id)
	{
		$name = $this->get_input('name');
		$username = $this->get_input('username');
		$password = $this->get_input('password');
		$vt_user_id = $this->db->get_first("SELECT vu.id FROM vt_users vu LEFT JOIN debt_collectors dc ON dc.vt_user_id = vu.id WHERE dc.id = '$id'");
		
		if($password)
		{
			$pass_update = ", password = '$password'";
		}
		if($this->db->query("UPDATE vt_users SET username = '$username', first_name = '$name' $pass_update WHERE id = '$vt_user_id'"))
		{
			flash_message("success", "Debt Collector Username/Password updated successfully");
		}
		else
		{
			flash_message("error", "Debt Collector Username/Password update failed");
		}
	}
	
	function process_edit_form()
	{
		$id = $_GET['id'];
		$username = $this->db->get_first("SELECT username FROM vt_users vu LEFT JOIN debt_collectors dc ON vu.id = dc.vt_user_id WHERE dc.id = '$id'");
		$this->set_input("username" , $username);
	}
}
//End
