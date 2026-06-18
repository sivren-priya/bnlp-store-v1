<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	agent Module
	
*/
class agent extends form
{
	function __construct()
	{
		parent::form('agents');
		
		$view_fields = array( 
							//'id' => array('class' => 'auto'), 
							'name', 
							'opening_balance' => array('class'=>'auto', 'type'=>'currency', 'label' => 'OP Balance'), 
							'disbursements' => array('class'=>'auto', 'type'=>'currency', 'label' => 'Disbs'),
							'total_repayments' => array('class'=>'auto', 'type'=>'currency', 'label' => 'Total Repays'),
							'principal_repayments' => array('class'=>'auto', 'type'=>'currency', 'label' => 'Principal Repays'),
							'os_principal' => array('class'=>'auto', 'type'=>'currency'),
							'money_balance' => array('class'=>'auto', 'type'=>'currency'),
							//'principal_due' => array('class'=>'auto', 'type'=>'currency'), 
							//'interest_due' => array('class'=>'auto', 'type'=>'currency'), 
							//'late_fee_due' => array('class'=>'auto', 'type'=>'currency'), 
							//'late_interest_due' => array('class'=>'auto', 'type'=>'currency'), 
							);
		
		$this->set_view_fields($view_fields);
		
		$view_fields_a = array( 
							'os_blacklisted_principal', 
							'os_whitelisted_principal', 
							);
		$this->set_view_fields_a($view_fields_a);
		
		$ignore_books = " AND r.book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))";
		$this->view_code = array(
								'select' => array(
												'a.*',
												'disbursements' => '(SELECT SUM(d.amount) FROM disbursements d LEFT JOIN applications ap ON d.application_id=ap.id WHERE ap.vt_user_id=a.vt_user_id AND ap.deleted = 0)', 
												'total_repayments' => "(SELECT SUM(r.amount) FROM repayments r LEFT JOIN applications ap ON r.application_id=ap.id WHERE ap.vt_user_id=a.vt_user_id AND r.cheque_dishonour != '1' $ignore_books AND r.deleted = 0)",
												'principal_repayments' => "(SELECT SUM(r.principal) FROM repayments r LEFT JOIN applications ap ON r.application_id=ap.id WHERE ap.vt_user_id=a.vt_user_id AND r.cheque_dishonour != '1' $ignore_books AND r.deleted = 0)",  
												'money_balance' => "opening_balance - (SELECT IFNULL(SUM(d.amount), 0) FROM disbursements d LEFT JOIN applications ap ON d.application_id=ap.id WHERE ap.vt_user_id=a.vt_user_id AND ap.deleted = 0) + (SELECT IFNULL(SUM(r.amount), 0) FROM repayments r LEFT JOIN applications ap ON r.application_id=ap.id WHERE ap.vt_user_id=a.vt_user_id  AND r.cheque_dishonour != '1' $ignore_books AND r.deleted = 0)",
												'os_principal' => "(SELECT IFNULL(SUM(d.amount), 0) FROM disbursements d LEFT JOIN applications ap ON d.application_id=ap.id WHERE ap.vt_user_id=a.vt_user_id AND d.status='0' AND ap.deleted = 0) - (SELECT IFNULL(SUM(r.principal), 0) FROM repayments r LEFT JOIN applications ap ON r.application_id=ap.id LEFT JOIN disbursements d ON ap.id = d.application_id WHERE ap.vt_user_id=a.vt_user_id AND d.status='0' AND r.cheque_dishonour != '1' $ignore_books AND r.deleted = 0)",  
												'os_blacklisted_principal' => "(SELECT IFNULL(SUM(d.amount), 0) FROM disbursements d LEFT JOIN applications ap ON d.application_id=ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ap.vt_user_id=a.vt_user_id AND b.blacklisted='1' AND d.status='0' AND ap.deleted = 0) - (SELECT IFNULL(SUM(r.principal), 0) FROM repayments r LEFT JOIN applications ap ON r.application_id=ap.id LEFT JOIN disbursements d ON ap.id = d.application_id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ap.vt_user_id=a.vt_user_id AND d.status='0' AND r.cheque_dishonour != '1' $ignore_books AND b.blacklisted='1' AND r.deleted = 0)", 
												'os_whitelisted_principal' => "(SELECT IFNULL(SUM(d.amount), 0) FROM disbursements d LEFT JOIN applications ap ON d.application_id=ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ap.vt_user_id=a.vt_user_id AND b.blacklisted='0' AND d.status='0' AND ap.deleted = 0) - (SELECT IFNULL(SUM(r.principal), 0) FROM repayments r LEFT JOIN applications ap ON r.application_id=ap.id LEFT JOIN disbursements d ON ap.id = d.application_id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ap.vt_user_id=a.vt_user_id AND d.status='0' AND r.cheque_dishonour != '1' $ignore_books AND b.blacklisted='0' AND r.deleted = 0)"
												) ,
									
								'from' => "agents a ",
								'master' => 'a', 
								'join' => array(
									//'applications ap ON ap.vt_user_id = a.id', 
									//'repayments r ON ap.id = r.application_id', 
									//'disbursements d ON d.account_number = ap.account_number'
								), 
								//'group_by' => 'a.id'
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
									'opening_balance'
								), 
								'Login Details' => array(
									'username' => array('intable' => 'no', 'rules' => 'required'), 
									'password' => array('type' => 'password', 'intable' => 'no', 'rules1' => 'required'), 
								), 
								'Default Books' => array(
									'default_disbursement_book_id' => array(
										'type'=>'dropdown',
										'dropdowndata'=>array('book_id', 'books', 'id', 'name', 'name'), 
										'label'=>'Default Disbursement Book', 
										'where'=>"Bank='1'", 
										'buttons' => array(), 
									), 
									'default_repayment_book_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('book_id', 'books', 'id', 'name', 'name'), 
										'label'=>'Default Repayment Book', 
										'where'=>"Bank='1'", 
										'buttons'=>array(), 
									),
								), 
								'Special Permissions' => array(
									'disable_external_interview' => array(
										'type' => 'boolean', 
									), 
								), 
							)
						);
		$this->set_input_fields($input_fields);
		
		$this->enable_ro("vt_user_id");
		
		//$this->secondary_modules = array('application' => 'agent_id', 'repayment' => 'agent_id');
	}
	
	function do_after_insert($id)
	{
		$name = $this->get_input('name');
		$username = $this->get_input('username');
		$password = $this->get_input('password');
		
		$agent_role_id = $this->db->get_first("SELECT id FROM vt_roles WHERE name = 'Agent'");
		
		if(!$this->db->query("INSERT INTO ledgers(name, ledger_type_id) VALUES('$name', '3')"))
		{
			flash_message("error", "Failed to create ledger for the agent - ".$this->db->last_query()." - ".$this->db->error_message());
		}
		else
		{
			$ledger_id = $this->db->get_last_insert_id();
			if(!$this->db->query("UPDATE agents SET ledger_id = '$ledger_id' WHERE id = '$id'"))
			{
				flash_message("error", "Failed to assign ledger id to the agent");
			}
		}
		
		#Create VT_USER for the agent to be able to login.
		$sql = "INSERT INTO vt_users(username, password, parent_id, is_enabled, theme, first_name) VALUES('$username', '$password', '1', '1', 'blue2', '$name')";
		if($this->db->query($sql))
		{
			#GET vt_user_id FOR the agent
			$vt_user_id = $this->db->get_last_insert_id();
			if($this->db->query("UPDATE agents SET vt_user_id = '$vt_user_id' WHERE id = '$id'"))
			{
				#Create vt_user_role for the user
				if($this->db->query("INSERT INTO vt_user_roles(user_id, role_id) VALUES('$vt_user_id', '$agent_role_id')"))
				{
					flash_message("success", "Agent's Username assigned successfully");
				}
			}
			
		}
		else
		{
			flash_message("error", "Failed to assign username to agent");
		}
	}
	
	function do_after_update($id)
	{
		$name = $this->get_input('name');
		$username = $this->get_input('username');
		$password = $this->get_input('password');
		$vt_user_id = $this->db->get_first("SELECT vu.id FROM vt_users vu LEFT JOIN agents a ON a.vt_user_id = vu.id WHERE a.id = '$id'");
		
		if($password)
		{
			$pass_update = ", password = '$password'";
		}
		if($this->db->query("UPDATE vt_users SET username = '$username', first_name = '$name' $pass_update WHERE id = '$vt_user_id'"))
		{
			flash_message("success", "Agent Username/Password updated successfully");
		}
		else
		{
			flash_message("error", "Agent Username/Password update failed");
		}
	}
	
	function process_edit_form()
	{
		$id = $_GET['id'];
		$username = $this->db->get_first("SELECT username FROM vt_users vu LEFT JOIN agents a ON vu.id = a.vt_user_id WHERE a.id = '$id'");
		$this->set_input("username" , $username);
	}
	
	/* (2016-08-31)Ryan: Custom validation */
	function validate_input()
	{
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
		
		/* initially check if custom validations passed */
		$custom_validations_passed = (count($this->validation_errors) == 0);
		
		return $this->__call('validate_input') && $custom_validations_passed;
	}
	
}
//End
