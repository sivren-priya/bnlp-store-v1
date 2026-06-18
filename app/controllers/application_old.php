<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	application Module
	
*/
class application extends form
{
	function __construct()
	{
		parent::form('applications');
		
		define('AJAX', false);
		$this->set_config('disable_add' , 1);
		
		$this->set_smart_search_fields($smart_search);
		
		$this->context_menu['edit_foreign'] = array('label' => 'Edit in Complex Form 2', 'link' => 'application1/edit/?id={id}');
		$this->context_menu['approve'] = array('label' => 'Approve', 'link' => 'application/approve/{id}');
		$this->context_menu['print_pdf'] = array('label' => 'Print', 'link' => 'application/print_pdf/{id}');
		$this->context_menu['approve_print'] = array('label' => 'Approve and Print', 'link' => 'application/approve_print/{id}');
		
		$available_fields = array(
								'id' => array('class' => 'auto'), 
								'date' => array('class' => 'auto'), 
								'borrower', 
								'surety', 
								'amount' => array('class' => 'auto'),
								'account_number', 
								'purpose', 
								'loan_type', 
								'agent', 
								'loan_status'
								);
		$this->set_available_fields($available_fields);
		
		$view_fields = array( 
							//'id' => array('class' => 'auto'), 
							'date' => array('class' => 'auto', 'type'=>'date'), 
							'account_number' => array('class' => 'auto', 'label' => 'ACCOUNT', 'link' => 'application/detailed_view/{id}'), 
							'borrower_uid' => array('class' => 'auto', 'label' => "ID No."), 
							'borrower' => array('link' => 'borrower/detailed_view/{borrower_id}'), 
							'loan_status' => array('class' => 'auto', 'distinction' => 'true'),
							'amount' => array('class' => 'auto', 'type'=>'currency'), 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'a.*',
												'borrower' => 'b.name',
												'borrower_id' => 'b.id',
												'borrower_uid' => 'b.uid',
												//'additional_borrower' => 'b1.name',  
												'loan_status' => 'ls.name'
												) ,
									
								'from' => "applications a ",
								'master' => 'a', 
								'join' => array(
									'borrowers b ON b.id = a.borrower_id', 
									//'borrowers b1 ON b1.id = a.additional_borrower_id', 
									'borrowers s ON s.id = a.new_surety_id', 
									//'sureties s1 ON s1.id = a.additional_surety_id', 
									'loan_statuses ls ON ls.id = a.loan_status_id', 
									'loan_types lt ON lt.id = a.loan_type_id', 
									), 
								);
		
		$input_fields = array(
							array(
								array(
									'account_number' => array(
										'label' => 'Account No.', 
										'rules' => 'required', 
									), 
									'date' => array(
										'type' => 'date', 
										'default' => date('d-m-Y'), 
										'rules' => 'required', 
									),
									'borrower_id' => array(
										'has_first' => array('0', 'Select Customer'), 
										'type'=>'dropdown', 
										'dropdowndata'=>array('', 'borrowers', 'id', 'name', 'name'),
										'module'=>'borrower', 
										'class'=>'borrower', 
										'label'=>'Customer', 
									),
									/*'additional_borrower_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('', 'borrowers', 'id', 'name', 'name'), 
										'label'=>'Additional Customer'
									),*/
									'co_borrowers' => array(
											'label' => 'Additional Customers' ,
											'type' => 'multientry' ,
											'intable' => 'no' ,
									
											'multi_table' => 'co_borrowers' ,
											'parent_field' => 'application_id' ,
									
											'multi_fields' => array(
												'borrower_id' => array(
													'type'=>'dropdown', 
													'dropdowndata'=>array('borrower_id', 'borrowers', 'id', 'name', 'name'), 
													'label'=>'Customer'
												),
												
											)
									) ,	
									'new_surety_id' => array(
										'has_first' => array('0', 'Select Surety'), 
										'type'=>'dropdown', 
										'dropdowndata'=>array('', 'borrowers', 'id', 'name', 'name'),
										'module'=>'borrower', 
										'class'=>'borrower', 
										'label'=>'Surety'
									),
									'co_sureties' => array(
											'label' => 'Additional Sureties' ,
											'type' => 'multientry' ,
											'intable' => 'no' ,
									
											'multi_table' => 'co_sureties' ,
											'parent_field' => 'application_id' ,
									
											'multi_fields' => array(
												'surety_id' => array(
													'type'=>'dropdown', 
													'dropdowndata'=>array('surety_id', 'borrowers', 'id', 'name', 'name'), 
													'label'=>'Surety'
												),
												
																)
									) ,
									/*'additional_surety_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('', 'sureties', 'id', 'name', 'name'), 
										'label'=>'Additional Surety'
									),*/
									//'amount' => array('rules' => 'required', ), 
									'loan_purpose_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Purpose', 
										'default' => '7', 
										'rules' => 'required', 
									),
									'loan_type_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('', 'loan_types', 'id', 'name', 'name'), 
										'label'=>'Loan Type', 
										'default' => '2', 
										'rules' => 'required', 
									),
									'agent_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('agent_id', 'agents', 'id', 'name', 'name'), 
										'module'=>'agent', 
										'class'=>'agent', 
										'label'=>'Agent'
									),
									/*
									'loan_status_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('', 'loan_statuses', 'id', 'name', 'name'), 
										'label'=>'Loan Status', 
										'rules' => 'required', 
									),
									'loan_status_date' => array(
										'type' => 'date', 
										'label'=>'Loan Status Date', 
										'default' => date('d-m-Y'), 
										'rules' => 'required', 
									),
									*/ 
								), 
								'Print' => array(
									'print' => array(
										'type' => 'boolean', 
										'intable' => 'no'
									),
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		$this->secondary_modules = array(
			'disbursement' => 'application_id', 
			'payment_schedule' => 'application_id', 
			'repayment' => 'application_id',
			'follow_up' => 'application_id',  
			);
			
		//if($_SESSION['username'] != "superadmin") $this->enable_ro('vt_user_id');
	}
	
	function view() 
	{
		$this->called_method = 'view';
		
		#Conditional filter to work only on view pages to display current date's entries only
		$current_date = date("Y-m-d");
		$this->view_code['where'] = array("a.date = '$current_date'");
		
		// Display#print_data_table
		$this->print_data_table('view');
		
	}
	
	function add()
	{
		$this->called_method = 'add';
		
		$this->custom_add_controllers = $controllers = array(
			"borrower" => array('table' => 'borrowers', 'count' => 2), 
			"surety" => array('table' => 'borrowers', 'count' => 2), 
			"application" => array('table' => 'applications', 'count' => 1), 
			"disbursement" => array('table' => 'disbursements', 'count' => 1), 
			"loan_plan" => array('table' => 'loan_plans', 'count' => 1), 
			"payment_schedule" => array('table' => 'payment_schedule', 'count' => 1), 
		);
		
		/* Processing Submission */
		if($this->form_submitted())
		{
			//die(var_dump($_POST));
			#DB Insert
			if(!$this->custom_validate())	
			{
				#Some on the fly auto variables like creator_id and application_amount to be saved in applications table
				$_POST['application1_vt_user_id'] = $_POST['disbursement1_vt_user_id'] = session_get('uid');
				$_POST['application1_amount'] = $_POST['disbursement1_amount'];
				$_POST['application1_loan_status_date'] = $_POST['application1_date'];
				$_POST['application1_loan_status_id'] = "1";
				
				#Agent share ratio - to be saved in disbursements
				$sql = "SELECT principal_share, interest_share, late_fee_share, late_interest_share FROM agents WHERE vt_user_id = '{$_POST['application1_vt_user_id']}'";
				$result = $this->db->query($sql);
				if(mysqli_num_rows($result) == 1)
				{
					$r = mysqli_fetch_assoc($result);
					$_POST['disbursement1_agent_principal_share'] = $r['principal_share'];
					$_POST['disbursement1_agent_interest_share'] = $r['interest_share'];
					$_POST['disbursement1_agent_late_fee_share'] = $r['late_fee_share'];
					$_POST['disbursement1_agent_late_interest_share'] = $r['late_interest_share'];
				}
				
				#TRANSACTION SHOULD START HERE
				$this->db->query("SET autocommit=0;");
				$this->db->query("LOCK TABLES applications WRITE, disbursements WRITE, loan_plans WRITE, borrowers WRITE, payment_schedule WRITE, vouchers WRITE, books WRITE, ledgers WRITE, repayments WRITE, co_borrowers WRITE, co_sureties WRITE;");
				
				#Insert Customer1/2
				foreach($controllers as $controller=>$cdata)
				{
					if(!$db_error) // So that if there is an error in any controller the next one doesnt save data.
					{
						$count = $cdata['count'];
						for($counter = 1; $counter <= $count; $counter++)
						{
							$table = $cdata['table'];
							$prefix = $controller.$counter."_";
							if(P($prefix."uid") || $table != "borrowers")
							{
								$insert_values = array();
								
								#Storing Borrwers/Sureties
								if($controller == "borrower" || $controller == "surety")
								{
									$insert_fields = array('uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'blk', 'level', 'unit', 'street', 'building', 'pincode', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1');
									#Insert values for borrowers
									$update_values = array();
									foreach($insert_fields as $f)
									{
										if($f == 'dob')
										{
											$v = $insert_values[] = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y') );
										}
										else $v = $insert_values[] = P($prefix.$f);
										
										$update_values[] = $f." = '$v'";
									}
									$insert_fields = implode(", ", $insert_fields);
									$insert_values = "'".implode("', '", $insert_values)."'";
									$update_values = implode(", ", $update_values);
									
									$sql = "INSERT INTO $table($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
								}
								#Storing Application
								else if($controller == "application")
								{
									$insert_fields = array('account_number', 'date', 'amount', 'loan_purpose_id', 'loan_type_id', 'loan_status_id', 'loan_status_date', 'vt_user_id', 'borrower_id', 'new_surety_id');
									
									$insert_values = array();
									foreach($insert_fields as $f)
									{
										if($f == 'date' || $f == 'loan_status_date')
										{
											$insert_values[] = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y') );
										}
										else if ($f == 'borrower_id') $insert_values[] = $borrower1_id;
										else if ($f == 'new_surety_id') $insert_values[] = $surety1_id;
										else $insert_values[] = P($prefix.$f);
									}
					
									$insert_fields = implode(", ", $insert_fields);
									$insert_values = "'".implode("', '", $insert_values)."'";
									
									$sql = "INSERT INTO $table($insert_fields) VALUES($insert_values)";
								}
								#Storing Disbursements
								else if($controller == "disbursement")
								{
									$insert_fields = array('application_id', 'amount', 'date', 'book_id', 'book_id1', 'payment_type_id', 'payment_type_id1', 'transaction_number', 'book_amount', 'book_amount1', 'language_code', 'installment_count', 'payment_frequency_id', 'first_payment_date', 'second_payment_date', 'acceptance_fee', 'late_repayment_fee', 'legal_fee', 'renewal_fee', 'contract_variation_fee', 'cheque_dishonour_fee', 'termination_fee', 'late_fee', 'agent_principal_share', 'agent_interest_share', 'agent_late_fee_share', 'agent_late_interest_share', 'status');
									
									$insert_values = array();
									foreach($insert_fields as $f)
									{
										if($f == 'date' || $f == 'first_payment_date' || $f == 'second_payment_date')
										{
											$insert_values[] = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y'));
											if($f == "date") $disbursement_date = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y'));
										}
										else if($f == 'application_id') $insert_values[] = $application1_id;
										else if($f == 'book_id1') $insert_values[] = P('disbursement1_book_id1');
										else if($f == 'payment_type_id1') $insert_values[] = P('disbursement1_payment_type_id1');
										else if($f == 'book_amount1') $insert_values[] = P('disbursement1_book_amount1');
										else if($f == 'status') $insert_values[] = '0';
										else $insert_values[] = P($prefix.$f);
									}
					
									$insert_fields = implode(", ", $insert_fields);
									$insert_values = "'".implode("', '", $insert_values)."'";
									
									$sql = "INSERT INTO $table($insert_fields) VALUES($insert_values)";
								}
								#Storing Loan Plan data into disbursements - UPDATE QUERY
								else if($controller == "loan_plan")
								{
									$insert_fields = array('interest_rate', 'late_interest_rate', 'interest_frequency_id', 'interest_calculation_method_id', 'acceptance_fee_percent', 'late_repayment_fee_percent', 'legal_fee_percent', 'renewal_fee_percent', 'contract_variation_fee_percent', 'cheque_dishonour_fee_percent', 'termination_fee_percent', 'late_fee_percent');
									
									$update_values = array();
									foreach($insert_fields as $f)
									{
										$update_values[] = $f." = '".P($prefix.$f)."'";
									}
					
									$update_values = implode(", ", $update_values);
									
									$sql = "UPDATE disbursements SET $update_values WHERE id = '$disbursement1_id'";
									//echo $sql."<br />";
								}
								#Storing Payment schedule
								else if($controller == "payment_schedule" AND false)
								{
									$ps_disbursement_id = $disbursement1_id;
									$ps_application_id = $application1_id;
									$ps_dates = P($prefix."date");
									$ps_principals = P($prefix."principal");
									$ps_interests = P($prefix."interest");
									foreach($ps_dates as $k=>$date)
									{
										$principal = $ps_principals[$k];
										$interest = $ps_interests[$k];
										$amount = $principal+$interest;
										$date = iso_date($date, get_option('date_input_format' , '%d-%m-%Y') );
										
										$values[] = "('$ps_application_id', '$ps_disbursement_id', '$date', '$principal', '$interest', '$amount')";
									}
									$values = implode(", ", $values);
									$sql = "INSERT INTO payment_schedule(application_id, disbursement_id, date, principal, interest, amount) VALUES $values";
									//echo $sql."<br />";
								}
					
					
								if($this->db->query($sql))
								{
									#The last inserted ID
									$last_id_string = $prefix."id";
									if($table != "borrowers") $$last_id_string = $this->db->get_last_insert_id();
									else $$last_id_string = $this->db->get_first("SELECT id FROM $table WHERE uid = '".P($prefix."uid")."'");
									//flash_message("info", "$last_id_string -> ".$this->db->get_last_insert_id());
									//flash_message("success", $controller." entry successful");
									
									#Do Gcalendar entries if its Payment Schedule
									if($controller == "payment_schedule")
									{
										#Google Calendar entries
										$gc = load_class("Gcalendar");
			
										#Get borrower and loan details for google calendar entry
										$query = $this->db->query("SELECT name, hand_phone, home_phone, work_phone FROM borrowers b LEFT JOIN applications ap ON ap.borrower_id = b.id WHERE ap.id = '$application1_id'");
										if(mysqli_num_rows($query) == 1)
										{
											$r = mysqli_fetch_assoc($query);
											$borrower = $r['name'];
											$hand_phone = $r['hand_phone'];
											$home_phone = $r['home_phone'];
											$work_phone = $r['work_phone'];
										}
			
										$result = $this->db->query("SELECT * FROM payment_schedule WHERE disbursement_id='$disbursement1_id'");
										if(mysqli_num_rows($result) > 0)
										{
											while($r = mysqli_fetch_assoc($result))
											{
												$date = $r['date'];
												$amount = $principal+$interest;
												$description = "
Account Number: $account_number
Loan Amount: \$$loan_amount
Principal: \$$principal
Interest: \$$interest
Customer: $borrower
Home Phone: $home_phone
Hand Phone: $hand_phone
Work Phone: $work_phone
";
												$edit_url = $gc->create_event("$account_number - Repayment Due - \$$amount", $description, "", $date, "10:00", $date, "11:00", "+05:30");
												if($edit_url)
												{
													if(!$this->db->query("UPDATE payment_schedule SET google_calendar_url='$edit_url' WHERE id = '{$r['id']}'"))
													{
														flash_message("error", "Failed to save the edit URL for the Google Calendar Event");
													}
												}
											}
										}
									}
								}
								else
								{
									flash_message("error", $controller.": ".$this->db->error_message());
									$db_error = true;
									
									#Rollback
									$this->db->rollback();
								}
							}
						}
					}
				}
				if(!$db_error)
				{
					#Settings borrower and surety ID in applications
					/*if(!$this->db->query("UPDATE applications SET  WHERE id = '$application1_id'"))
					{
						flash_message("error", "Failed to set borrower ID for application");
						$db_error = true;
					}*/
					#Set ledger id for borrowers/sureties if he is a new entry
					if(!$this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower1_id'"))
					{
						$name = P('borrower1_name');
						if(!$this->db->query("INSERT INTO ledgers(name, ledger_type_id, borrower_id) VALUES('$name', '1', '$borrower1_id')"))
						{
							$db_error = true;
						
							#Rollback
							$this->db->rollback();
						}
						$borrower1_ledger_id = $this->db->get_last_insert_id();
						if(!$this->db->query("UPDATE borrowers SET ledger_id = '$borrower1_ledger_id' WHERE id = '$borrower1_id'"))
						{
							$db_error = true;
						
							#Rollback
							$this->db->rollback();
						}
					}
					if($borrower2_id)
					{
						if(!$this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower2_id'"))
						{
							$name = P('borrower2_name');
							if(!$this->db->query("INSERT INTO ledgers(name, ledger_type_id, borrower_id) VALUES('$name', '1', '$borrower2_id')"))
							{
								$db_error = true;
						
								#Rollback
								$this->db->rollback();
							}
							$borrower2_ledger_id = $this->db->get_last_insert_id();
							if(!$this->db->query("UPDATE borrowers SET ledger_id = '$borrower2_ledger_id' WHERE id = '$borrower2_id'"))
							{
								$db_error = true;
						
								#Rollback
								$this->db->rollback();
							}
						}
					}
					if($surety1_id)
					{
						if(!$this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$surety1_id'"))
						{
							$name = P('surety1_name');
							if(!$this->db->query("INSERT INTO ledgers(name, ledger_type_id, borrower_id) VALUES('$name', '1', '$surety1_id')"))
							{
								$db_error = true;
						
								#Rollback
								$this->db->rollback();
							}
							$surety1_ledger_id = $this->db->get_last_insert_id();
							if(!$this->db->query("UPDATE borrowers SET ledger_id = '$surety1_ledger_id' WHERE id = '$surety1_id'"))
							{
								$db_error = true;
						
								#Rollback
								$this->db->rollback();
							}
						}
					}
					if($surety2_id)
					{
						if(!$this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$surety2_id'"))
						{
							$name = P('surety2_name');
							if(!$this->db->query("INSERT INTO ledgers(name, ledger_type_id, borrower_id) VALUES('$name', '1', '$surety2_id')"))
							{
								$db_error = true;
						
								#Rollback
								$this->db->rollback();
							}
							$surety2_ledger_id = $this->db->get_last_insert_id();
							if(!$this->db->query("UPDATE borrowers SET ledger_id = '$surety2_ledger_id' WHERE id = '$surety2_id'"))
							{
								$db_error = true;
						
								#Rollback
								$this->db->rollback();
							}
						}
					}
					#Setting account number in disbursements
					$account_number = $this->db->get_first("SELECT account_number FROM applications WHERE id = '$application1_id'");
					if(!$this->db->query("UPDATE disbursements SET account_number = '$account_number' WHERE id = '$disbursement1_id'"))
					{
						flash_message("error", "Failed to set account number for disbursement");
						$db_error = true;
						
						#Rollback
						$this->db->rollback();
					}
				
					#Voucher entry for the disbursements
					#If disursement is made from 2 books then 2 vouchers are created and the number of the first voucher is used in the disbursements module. 1st book is used similarly in the disbursements table.
				
					$book_id = P('disbursement1_book_id');
					$book_amount = P('disbursement1_book_amount');
					$payment_type_id = P('disbursement1_payment_type_id');
					$transaction_number = P('disbursement1_transaction_number');
					$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1;
					$ledger_id = $this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower1_id'");
					//flash_message("info", "$ledger_id - SELECT ledger_id FROM borrowers WHERE id = '$borrower1_id'");
					$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id='$book_id'");
					
					#First voucher entry
					$sql = "INSERT INTO vouchers(date, voucher_number, transaction_type, transaction_number, pay_type, reference_number, amount, borrower_id, surety_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id) VALUES('$disbursement_date', '$voucher_number', 'P', '$transaction_number', 'D', '$disbursement1_id', '$book_amount', '$borrower1_id', '$surety1_id', '$account_number', '$payment_type_id', '$ledger_id', '$book_ledger_id', '$book_id')";
					if($this->db->query($sql))
					{
						$sql = "UPDATE disbursements SET voucher_number = '$voucher_number', account_number = '$account_number' WHERE id = '$disbursement1_id'";
						if($this->db->query($sql))
						{
							$sql = "UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id'";
							if(!$this->db->query($sql))
							{
								flash_message("error", "Failed to update Max Number of Books after 1st voucher entry - ".$this->db->error_message());
								$db_error = true;
						
								#Rollback
								$this->db->rollback();
							}
							#Second voucher entry
							if(P('disbursement1_book_id1'))
							{
								$book_id1 = P('disbursement1_book_id1');
								$book_amount1 = P('disbursement1_book_amount1');
								$payment_type_id1 = P('disbursement1_payment_type_id1');
								$transaction_number1 = P('disbursement1_transaction_number1');
								$voucher_number1 = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id1'")+1;
								//Same as above - $ledger_id = $this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower1_id'");
								$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id='$book_id1'");
				
								$sql = "INSERT INTO vouchers(date, voucher_number, transaction_type, transaction_number, pay_type, reference_number, amount, borrower_id, surety_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id) VALUES('$disbursement_date', '$voucher_number1', 'P', '$transaction_number1',  'D', '$disbursement1_id', '$book_amount1', '$borrower1_id', '$surety1_id', '$account_number', '$payment_type_id1', '$ledger_id', '$book_ledger_id', '$book_id1')";
							
								if($this->db->query($sql))
								{
									$sql = "UPDATE disbursements SET voucher_number1 = '$voucher_number1' WHERE id = '$disbursement1_id'";
									if($this->db->query($sql))
									{
										$sql = "UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id1'";
										if(!$this->db->query($sql))
										{
											flash_message("error", "Failed to update Max Number of Second Book after 1st voucher entry");
											$db_error = true;
					
											#Rollback
											$this->db->rollback();
										}
									}
									else
									{
										flash_message("error", "Failed to assign 2nd voucher entry to its disbursement");
										$db_error = true;
						
										#Rollback
										$this->db->rollback();
									}
								}
								else
								{
									flash_message("error", "Failed to make 2nd voucher entry $sql");
									$db_error = true;
						
									#Rollback
									$this->db->rollback();
								}
							}
						}
						else
						{
							flash_message("error", "Failed to assign 1st voucher entry to its disbursement");
							$db_error = true;
						
							#Rollback
							$this->db->rollback();
						}
					}
					else
					{
						flash_message("error", "Failed to make 1st voucher entry - ".$this->db->error_message());
						$db_error = true;
						
						#Rollback
						$this->db->rollback();
					}
					
					#If acceptance fee is mentioned then first create a repayment entry and then create duo-voucher entry.
					if(P('disbursement1_acceptance_fee'))
					{
						#Data variables
						$acceptance_fee = P('disbursement1_acceptance_fee');
						$acceptance_date = iso_date(P('application1_date'), get_option('date_input_format' , '%d-%m-%Y'));
						//$acceptance_fee_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE name='Acceptance Fee'");
						$permit_fee_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE name='PermitFees'");
						
						#Generate voucher number for auto cash repayment of acceptance fee
						$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE name ='Cash Book'")+1;
						$book_id = $this->db->get_first("SELECT id FROM books WHERE name ='Cash Book'");
						$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id ='$book_id'");
						$borrower1_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE borrower_id = '$borrower1_id'");
						
						#Create repayment
						$sql = "INSERT INTO repayments
						(disbursement_id, application_id, account_number, date, voucher_number, payer_type_id, amount, acceptance_fee, permit_fee, transaction_number, remarks, principal, receipt_number, outstanding_principal, payment_type_id, book_id) VALUES
						('$disbursement1_id', '$application1_id', '$account_number', '$acceptance_date', '$voucher_number', '1', '$acceptance_fee', '$acceptance_fee', '$acceptance_fee', '', 'Acceptance Fee', '', '', '', '1', '$book_id')";
						if(!$this->db->query($sql))
						{
							flash_message("error", $this->db->error_message()." - ".$sql);
							$db_error = true;
							
							#Rollback
							$this->db->rollback();
						}
						else
						{
							$auto_repayment_id = $this->db->get_last_insert_id();
						}
						
						#Create voucher for acceptance fee - borrower pays cash book
						$sql = "
						INSERT INTO vouchers
						(date, voucher_number, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, entry_mode) 
						VALUES('$acceptance_date', '$voucher_number', 'R', 'R', '$auto_repayment_id', '$acceptance_fee', '$borrower1_id', '$account_number', '1', '$borrower1_ledger_id', '$book_ledger_id', '$book_id', '')";
						if(!$this->db->query($sql))
						{
							flash_message("error", "Failed to record Late Interest 1st entry in entries table - $sql");
							$db_error = true;
							
							#Rollback
							$this->db->rollback();
						}
						
						#Create duo reverse entries for permit fee nominal account
						$sql = "
						INSERT INTO vouchers
						(date, voucher_number, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, entry_mode) 
						VALUES('$acceptance_date', '$voucher_number', 'R', 'R', '$auto_repayment_id', '$acceptance_fee', '$borrower1_id', '$account_number', '1', '$permit_fee_ledger_id', '$borrower1_ledger_id', '$book_id', 'M')";
						if(!$this->db->query($sql))
						{
							flash_message("error", "Failed to record Late Interest fee 2nd entry in entries table - $sql");
							$db_error = true;
							
							#Rollback
							$this->db->rollback();
						}
						
						#Create duo reverse entries for permit fee nominal account
						$sql = "
						INSERT INTO vouchers
						(date, voucher_number, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, entry_mode) 
						VALUES('$acceptance_date', '$voucher_number', 'P', 'R', '$auto_repayment_id', '$acceptance_fee', '$borrower1_id', '$account_number', '1', '$borrower1_ledger_id', '$permit_fee_ledger_id', '$book_id', 'M')";
						if(!$this->db->query($sql))
						{
							flash_message("error", "Failed to record Late Interest fee 2nd entry in entries table - $sql");
							$db_error = true;
							
							#Rollback
							$this->db->rollback();
						}
						
						#Increment MaxNo of cash book after acceptance fee entry.
						$sql = "UPDATE books SET MaxNo = MaxNo+1 WHERE name ='Cash Book'";
						if(!$this->db->query($sql))
						{
							flash_message("error", "Failed to update Max Number of Second Book after 1st voucher entry");
							$db_error = true;
	
							#Rollback
							$this->db->rollback();
						}
					}
				
				
					#Setting Co-Customers in 3rd table
					if($borrower2_id)
					{
						if(!$this->db->query("INSERT INTO co_borrowers(application_id, borrower_id) VALUES('$application1_id', '$borrower2_id')"))
						{
							flash_message("error", "Failed to set co-borrowers for application - ".$this->db->error_message());
							$db_error = true;
							
							#Rollback
							$this->db->rollback();
						}
					}
					#Setting Co-Sureties in 3rd table
					if($surety2_id)
					{
						if(!$this->db->query("INSERT INTO co_sureties(application_id, surety_id) VALUES('$application1_id', '$surety2_id')"))
						{
							flash_message("error", "Failed to set co-sureties for application");
							$db_error = true;
							
							#Rollback
							$this->db->rollback();
						}
					}
					
					#TRANSACTION SHOULD END HERE
					$this->db->commit();
					$this->db->query("UNLOCK TABLES;");
				
				
					#Final message
					if(!$db_error)
					{
						flash_message("success", "Loan Disbursement entry successful");
						if(P('submit_save_back') == "Save+Print") redirect("index.php/disbursement/print_all/$disbursement1_id");
						else redirect("index.php/application/add");
					}
				}
			}
		}
		
		$this->print_add_form();
		
		//return $this->_handler_add();
	}
	
	function edit()
	{
		$this->called_method = 'edit';
		
		$this->custom_add_controllers = $controllers = array(
			"borrower" => array('table' => 'borrowers', 'count' => 2), 
			"surety" => array('table' => 'borrowers', 'count' => 2), 
			"application" => array('table' => 'applications', 'count' => 1), 
			"disbursement" => array('table' => 'disbursements', 'count' => 1), 
			"loan_plan" => array('table' => 'loan_plans', 'count' => 1), 
			"payment_schedule" => array('table' => 'payment_schedule', 'count' => 1), 
		);
		
		/* Processing Submission */
		if($this->form_submitted())
		{
 			#DB Insert
			if(!$this->custom_validate())	
			{
				#Some on the fly auto variables like creator_id and application_amount to be saved in applications table
				$_POST['application1_vt_user_id'] = $_POST['disbursement1_vt_user_id'] = session_get('uid');
				$_POST['application1_amount'] = $_POST['disbursement1_amount'];
				$_POST['application1_loan_status_date'] = $_POST['application1_date'];
				$_POST['application1_loan_status_id'] = "1";
				
				#Agent share ratio - to be saved in disbursements
				$sql = "SELECT principal_share, interest_share, late_fee_share, late_interest_share FROM agents WHERE vt_user_id = '{$_POST['application1_vt_user_id']}'";
				$result = $this->db->query($sql);
				if(mysqli_num_rows($result) == 1)
				{
					$r = mysqli_fetch_assoc($result);
					$_POST['disbursement1_agent_principal_share'] = $r['principal_share'];
					$_POST['disbursement1_agent_interest_share'] = $r['interest_share'];
					$_POST['disbursement1_agent_late_fee_share'] = $r['late_fee_share'];
					$_POST['disbursement1_agent_late_interest_share'] = $r['late_interest_share'];
				}
				
				#TRANSACTION SHOULD START HERE
				$this->db->query("SET autocommit=0;");
				$this->db->query("LOCK TABLES applications WRITE, disbursements WRITE, loan_plans WRITE, borrowers WRITE, payment_schedule WRITE, vouchers WRITE, books WRITE, ledgers WRITE, repayments WRITE, co_borrowers WRITE, co_sureties WRITE;");
				
				#Old data and keys to be used to catch the old entries for updates
				$application1_id = G('id');
				$result = $this->db->query("SELECT borrower_id, new_surety_id, account_number FROM applications WHERE id = '$application1_id'");
				if(mysqli_num_rows($result) == 1)
				{
					$r = mysqli_fetch_assoc($result);
					
					$borrower1_id = $r['borrower_id'];
					$surety1_id = $r['surety_id'];
					$old_account_number = $r['account_number'];
				}
				$disbursement1_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application1_id'");
				$borrower2_id = $this->db->get_first("SELECT borrower_id FROM co_borrowers WHERE application_id = '$application1_id'");
				$surety2_id = $this->db->get_first("SELECT borrower_id FROM co_sureties WHERE application_id = '$application1_id'");
				$result = $this->db->get_first("SELECT id, book_id, voucher_number FROM vouchers WHERE account_number = '$old_account_number' deleted = 0 ORDER BY id ASC LIMIT 1");
				if(mysqli_num_rows($result) == 1)
				{
					$r = mysqli_fetch_assoc($result);
					$old_voucher_id = $r['id'];
					$old_book_id = $r['book_id'];
					$old_voucher_number = $r['voucher_number'];
				}
				$result = $this->db->get_first("SELECT id, book_id, voucher_number FROM vouchers WHERE account_number = '$old_account_number' deleted = 0 ORDER BY id DESC LIMIT 1");
				if(mysqli_num_rows($result) == 1)
				{
					$r = mysqli_fetch_assoc($result);
					$old_voucher_id1 = $r['id'];
					$old_book_id1 = $r['book_id'];
					$old_voucher_number1 = $r['voucher_number'];
				}
				
				#Insert Customer1/2
				foreach($controllers as $controller=>$cdata)
				{
					if(!$db_error) // So that if there is an error in any controller the next one doesnt save data.
					{
						$count = $cdata['count'];
						for($counter = 1; $counter <= $count; $counter++)
						{
							$table = $cdata['table'];
							$prefix = $controller.$counter."_";
							if(P($prefix."uid") || $table != "borrowers")
							{
								$insert_values = array();
								
								#Storing Borrwers/Sureties
								if($controller == "borrower" || $controller == "surety")
								{
									$insert_fields = array('uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'blk', 'level', 'unit', 'street', 'building', 'pincode', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1');
									
									#Insert values for borrowers
									$update_values = array();
									foreach($insert_fields as $f)
									{
										if($f == 'dob')
										{
											$v = $insert_values[] = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y') );
										}
										else $v = $insert_values[] = P($prefix.$f);
										
										$update_values[] = $f." = '$v'";
									}
									$insert_fields = implode(", ", $insert_fields);
									$insert_values = "'".implode("', '", $insert_values)."'";
									$update_values = implode(", ", $update_values);
									
									$sql = "INSERT INTO $table($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
								}
								#Storing Application
								else if($controller == "application")
								{
									$insert_fields = array('account_number', 'date', 'amount', 'loan_purpose_id', 'loan_type_id', 'loan_status_id', 'loan_status_date', 'vt_user_id', 'borrower_id', 'new_surety_id');
									
									$update_values = array();
									foreach($insert_fields as $f)
									{
										if($f == 'date' || $f == 'loan_status_date')
										{
											$v = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y') );
										}
										else if ($f == 'borrower_id') $v = $borrower1_id;
										else if ($f == 'new_surety_id') $v = $surety1_id;
										else $v = P($prefix.$f);
										
										$update_values[] = $f." = '$v'";
									}
									$update_values = implode(", ", $update_values);
					
									$sql = "UPDATE $table SET $update_values WHERE id = '$application1_id'";
								}
								#Storing Disbursements
								else if($controller == "disbursement")
								{
									$insert_fields = array('application_id', 'amount', 'date', 'book_id', 'book_id1', 'payment_type_id', 'payment_type_id1', 'transaction_number', 'book_amount', 'book_amount1', 'language_code', 'installment_count', 'payment_frequency_id', 'first_payment_date', 'second_payment_date', 'acceptance_fee', 'late_repayment_fee', 'legal_fee', 'renewal_fee', 'contract_variation_fee', 'cheque_dishonour_fee', 'termination_fee', 'late_fee', 'agent_principal_share', 'agent_interest_share', 'agent_late_fee_share', 'agent_late_interest_share', 'status');
									
									$update_values = array();
									foreach($insert_fields as $f)
									{
										if($f == 'date' || $f == 'first_payment_date' || $f == 'second_payment_date')
										{
											$v = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y'));
											if($f == "date") $disbursement_date = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y'));
										}
										else if($f == 'application_id') $v = $application1_id;
										else if($f == 'book_id1') $v = P('disbursement1_book_id1');
										else if($f == 'payment_type_id1') $v = P('disbursement1_payment_type_id1');
										else if($f == 'book_amount1') $v = P('disbursement1_book_amount1');
										else if($f == 'status') $v = '0';
										else $v = P($prefix.$f);
										
										$update_values[] = $f." = '$v'";
									}
									$update_values = implode(", ", $update_values);
					
									$sql = "UPDATE $table SET $update_values WHERE id = '$disbursement1_id'";
								}
								#Storing Loan Plan data into disbursements - UPDATE QUERY
								else if($controller == "loan_plan")
								{
									$insert_fields = array('interest_rate', 'late_interest_rate', 'interest_frequency_id', 'interest_calculation_method_id', 'acceptance_fee_percent', 'late_repayment_fee_percent', 'legal_fee_percent', 'renewal_fee_percent', 'contract_variation_fee_percent', 'cheque_dishonour_fee_percent', 'termination_fee_percent', 'late_fee_percent');
									
									$update_values = array();
									foreach($insert_fields as $f)
									{
										$update_values[] = $f." = '".P($prefix.$f)."'";
									}
					
									$update_values = implode(", ", $update_values);
									
									$sql = "UPDATE disbursements SET $update_values WHERE id = '$disbursement1_id'";
								}
								#Storing Payment schedule
								else if($controller == "payment_schedule" AND false)
								{
									$ps_disbursement_id = $disbursement1_id;
									$ps_application_id = $application1_id;
									$ps_dates = P($prefix."date");
									$ps_principals = P($prefix."principal");
									$ps_interests = P($prefix."interest");
									foreach($ps_dates as $k=>$date)
									{
										$principal = $ps_principals[$k];
										$interest = $ps_interests[$k];
										$amount = $principal+$interest;
										$date = iso_date($date, get_option('date_input_format' , '%d-%m-%Y') );
										
										$values[] = "('$ps_application_id', '$ps_disbursement_id', '$date', '$principal', '$interest', '$amount')";
									}
									$values = implode(", ", $values);
									$delete_sql = "DELETE FROM payment_schedule WHERE application_id = '$ps_application_id'";
									if(!$this->db->query($delete_sql))
									{
										flash_message("error", "Failed to remove existing payment schedules");
										$db_error = true;
						
										#Rollback
										$this->db->rollback();
									}
									$sql = "INSERT INTO payment_schedule(application_id, disbursement_id, date, principal, interest, amount) VALUES $values";
									//die($sql);
									//flash_message("info", $sql);
								}
					
					
								if($this->db->query($sql))
								{
									#Do Gcalendar entries if its Payment Schedule
									if($controller == "payment_schedule" AND false)
									{
										#Google Calendar entries
										$gc = load_class("Gcalendar");
			
										#Get borrower and loan details for google calendar entry
										$query = $this->db->query("SELECT name, hand_phone, home_phone, work_phone FROM borrowers b LEFT JOIN applications ap ON ap.borrower_id = b.id WHERE ap.id = '$application1_id'");
										if(mysqli_num_rows($query) == 1)
										{
											$r = mysqli_fetch_assoc($query);
											$borrower = $r['name'];
											$hand_phone = $r['hand_phone'];
											$home_phone = $r['home_phone'];
											$work_phone = $r['work_phone'];
										}
			
										$result = $this->db->query("SELECT * FROM payment_schedule WHERE disbursement_id='$disbursement1_id'");
										if(mysqli_num_rows($result) > 0)
										{
											while($r = mysqli_fetch_assoc($result))
											{
												$date = $r['date'];
												$amount = $principal+$interest;
												$description = "
Account Number: $account_number
Loan Amount: \$$loan_amount
Principal: \$$principal
Interest: \$$interest
Customer: $borrower
Home Phone: $home_phone
Hand Phone: $hand_phone
Work Phone: $work_phone
";
												$edit_url = $gc->create_event("$account_number - Repayment Due - \$$amount", $description, "", $date, "10:00", $date, "11:00", "+05:30");
												if($edit_url)
												{
													if(!$this->db->query("UPDATE payment_schedule SET google_calendar_url='$edit_url' WHERE id = '{$r['id']}'"))
													{
														flash_message("error", "Failed to save the edit URL for the Google Calendar Event");
													}
												}
											}
										}
									}
								}
								else
								{
									flash_message("error", $controller." - ".$this->db->error_message()." - ".$sql);
									$db_error = true;
									
									#Rollback
									$this->db->rollback();
								}
							}
						}
					}
				}
				if(!$db_error)
				{
					#Setting account number in disbursements
					$account_number = $this->db->get_first("SELECT account_number FROM applications WHERE id = '$application1_id'");
					if(!$this->db->query("UPDATE disbursements SET account_number = '$account_number' WHERE id = '$disbursement1_id'"))
					{
						flash_message("error", "Failed to set account number for disbursement");
						$db_error = true;
						
						#Rollback
						$this->db->rollback();
					}
				
					#Voucher entry for the disbursements
					#If disursement is made from 2 books then 2 vouchers are created and the number of the first voucher is used in the disbursements module. 1st book is used similarly in the disbursements table.
				
					$book_amount = P('disbursement1_book_amount');
					$payment_type_id = P('disbursement1_payment_type_id');
					$transaction_number = P('disbursement1_transaction_number');
					$book_id = P('disbursement1_book_id');
					$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id='$book_id'");
					if($book_id != $old_book_id) $voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1;
					else $voucher_number = $old_voucher_number;
					$ledger_id = $this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower1_id'");
				
					$sql = "UPDATE vouchers SET date = '$disbursement_date', voucher_number = '$voucher_number', transaction_type = 'P', transaction_number = '$transaction_number', pay_type = 'D', reference_number = '$disbursement1_id', amount = '$book_amount', borrower_id = '$borrower1_id', surety_id = '$surety1_id', account_number = '$account_number', payment_type_id = '$payment_type_id', ledger_id = '$ledger_id', book_ledger_id = '$book_ledger_id', book_id = '$book_id' WHERE id = '$old_voucher_id'";
					if($this->db->query($sql))
					{
						$sql = "UPDATE disbursements SET voucher_number = '$voucher_number', account_number = '$account_number' WHERE id = '$disbursement1_id'";
						if($this->db->query($sql))
						{
							$sql = "UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id'";
							if(!$this->db->query($sql))
							{
								flash_message("error", "Failed to update Max Number of Books after 1st voucher entry - ".$this->db->error_message());
								$db_error = true;
						
								#Rollback
								$this->db->rollback();
							}
							if($book_id != $old_book_id)
							{
								$sql = "UPDATE books SET MaxNo = MaxNo-1 WHERE id = '$old_book_id'";
								if(!$this->db->query($sql))
								{
									flash_message("error", "Failed to decrease Max Number of Old Book after 1st voucher entry - ".$this->db->error_message());
									$db_error = true;
						
									#Rollback
									$this->db->rollback();
								}
							}
							if(P('disbursement1_book_id1'))
							{
								$book_amount1 = P('disbursement1_book_amount1');
								$payment_type_id1 = P('disbursement1_payment_type_id1');
								$transaction_number1 = P('disbursement1_transaction_number1');
								$book_id1 = P('disbursement1_book_id1');
								$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id='$book_id1'");
								if($book_id1 != $old_book_id1) $voucher_number1 = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id1'")+1;
								else $voucher_number1 = $old_voucher_number1;
				
								$sql = "INSERT INTO vouchers(date, voucher_number, transaction_type, transaction_number, pay_type, reference_number, amount, borrower_id, surety_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id) VALUES('$disbursement_date', '$voucher_number1', 'P', '$transaction_number1',  'D', '$disbursement1_id', '$book_amount1', '$borrower1_id', '$surety1_id', '$account_number', '$payment_type_id1', '$ledger_id', '$book_ledger_id', '$book_id1')";
								
								$sql = "UPDATE vouchers SET date = '$disbursement_date', voucher_number = '$voucher_number1', transaction_type = 'P', transaction_number = '$transaction_number1', pay_type = 'D', reference_number = '$disbursement1_id', amount = '$book_amount1', borrower_id = '$borrower1_id', surety_id = '$surety1_id', account_number = '$account_number', payment_type_id = '$payment_type_id1', ledger_id = '$ledger_id', book_ledger_id = '$book_ledger_id', book_id = '$book_id1' WHERE id = '$old_voucher_id1'";
							
								if($this->db->query($sql))
								{
									$sql = "UPDATE disbursements SET voucher_number1 = '$voucher_number1' WHERE id = '$disbursement1_id'";
									if($this->db->query($sql))
									{
										$sql = "UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id1'";
										if(!$this->db->query($sql))
										{
											flash_message("error", "Failed to update Max Number of Second Book after 1st voucher entry");
											$db_error = true;
					
											#Rollback
											$this->db->rollback();
										}
										if($book_id1 != $old_book_id1)
										{
											$sql = "UPDATE books SET MaxNo = MaxNo-1 WHERE id = '$old_book_id1'";
											if(!$this->db->query($sql))
											{
												flash_message("error", "Failed to decrease Max Number of Old Book 2 after 2nd voucher entry - ".$this->db->error_message());
												$db_error = true;
						
												#Rollback
												$this->db->rollback();
											}
										}
									}
									else
									{
										flash_message("error", "Failed to assign 2nd voucher entry to its disbursement");
										$db_error = true;
						
										#Rollback
										$this->db->rollback();
									}
								}
								else
								{
									flash_message("error", "Failed to make 2nd voucher entry $sql");
									$db_error = true;
						
									#Rollback
									$this->db->rollback();
								}
							}
						}
						else
						{
							flash_message("error", "Failed to assign 1st voucher entry to its disbursement");
							$db_error = true;
						
							#Rollback
							$this->db->rollback();
						}
					}
					else
					{
						flash_message("error", "Failed to make 1st voucher entry - ".$this->db->error_message());
						$db_error = true;
						
						#Rollback
						$this->db->rollback();
					}
					
					
					#If acceptance fee is mentioned then modify the repayment entry related to this disbursement and the 3 vouchers related to the repayment of the acceptance fee in cash.
					if(P('disbursement1_acceptance_fee'))
					{
						#Data variables
						$acceptance_fee = P('disbursement1_acceptance_fee');
						$acceptance_date = iso_date(P('application1_date'), get_option('date_input_format' , '%d-%m-%Y'));
						$acceptance_repayment_id = $this->db->get_first("SELECT id FROM repayments WHERE account_number = '$account_number' AND amount = acceptance_fee");
						
						#Create repayment
						$sql = "UPDATE repayments SET date = '$acceptance_date', amount = '$acceptance_fee', acceptance_fee = '$acceptance_fee', permit_fee = '$acceptance_fee' WHERE id='$acceptance_repayment_id'";
						
						if(!$this->db->query($sql))
						{
							flash_message("error", $this->db->error_message()." - ".$sql);
							$db_error = true;
							
							#Rollback
							$this->db->rollback();
						}
						else
						{
							$auto_repayment_id = $this->db->get_last_insert_id();
						}
						
						#Create voucher for acceptance fee - borrower pays cash book
						$sql = "
						UPDATE vouchers SET date = '$acceptance_date', amount = '$acceptance_fee' WHERE account_number = '$account_number' AND reference_number = '$acceptance_repayment_id'";
						if(!$this->db->query($sql))
						{
							flash_message("error", "Failed to update vouchers for acceptance fee. - $sql");
							$db_error = true;
							
							#Rollback
							$this->db->rollback();
						}
					}
				
				
					#Setting Co-Customers in 3rd table
					if($borrower2_id)
					{
						if(!$this->db->query("UPDATE co_borrowers SET borrower_id = '$borrower2_id' WHERE application_id = '$application1_id'"))
						{
							flash_message("error", "Failed to set co-borrowers for application - ".$this->db->error_message());
							$db_error = true;
							
							#Rollback
							$this->db->rollback();
						}
					}
					#Setting Co-Sureties in 3rd table
					if($surety2_id)
					{
						if(!$this->db->query("INSERT INTO co_sureties SET surety_id = '$surety2_id' WHERE application_id = '$application1_id'"))
						{
							flash_message("error", "Failed to set co-sureties for application");
							$db_error = true;
							
							#Rollback
							$this->db->rollback();
						}
					}
					
					#TRANSACTION SHOULD END HERE
					$this->db->commit();
					$this->db->query("UNLOCK TABLES;");
				
				
					#Final message
					if(!$db_error)
					{
						flash_message("success", "Loan Disbursement entry updated successfully");
						if(P('submit_save_back') == "Save+Print") redirect("index.php/disbursement/print_all/$disbursement1_id");
						else redirect("index.php/application/add");
					}
				}
			}
		}
		
		$this->print_add_form();
		
		//return $this->_handler_add();
	}
	
	function custom_validate()
	{
		$submission_error = false;
		
		#Validation Rules
		if(!P('borrower1_uid'))
		{
			flash_message("error", "BORROWER: Customer 1 UID required.");
			$submission_error = true;
		}
		if(!P('borrower1_name'))
		{
			flash_message("error", "BORROWER: Customer 1 Name required.");
			$submission_error = true;
		}
		if(P('borrower2_uid'))
		{
			if(!P('borrower2_name'))
			{
				flash_message("error", "BORROWER: Customer 2 Name required.");
				$submission_error = true;
			}
		}
		if(P('surety1_uid'))
		{
			if(!P('surety1_name'))
			{
				flash_message("error", "SURETY: Surety 1 Name required.");
				$submission_error = true;
			}
		}
		if(P('surety2_uid'))
		{
			if(!P('surety2_name'))
			{
				flash_message("error", "SURETY: Surety 2 Name required.");
				$submission_error = true;
			}
		}
		#Checking that the account number is unique
		if($this->db->get_first("SELECT id FROM applications WHERE account_number = '".P('application1_account_number')."'"))
		{
			if($this->called_method == "add")
			{
				#Automatic account number generation and incrementing
				if(get_option('auto_account_numbering'))
				{
					//$number = $this->db->get_first("SELECT COUNT(id)+1 FROM applications");
					$number = explode("/", $this->db->get_first("SELECT account_number FROM applications ORDER BY id DESC LIMIT 1"));
					$number = $number[0]+1;
					$account_number = get_option("account_number_prefix").str_pad($number, get_option("account_number_width"), 0,  STR_PAD_LEFT).get_option("account_number_suffix");
			
					$_POST['application1_account_number'] = $account_number;
					flash_message("info", "Account Number automatically incremented to $account_number because the one you entered was already taken");
				}
				else
				{
					flash_message("error", "Account Number already exists");
					$submission_error = true;
				}
			}
		}
		$ps_dates = P('payment_schedule1_date');
		$ps_principals = P('payment_schedule1_principal');
		$ps_interests = P('payment_schedule1_interest');
		if(!$ps_dates[0] && !$ps_principals[0] && !$ps_interests[0])
		{
			flash_message("error", "PAYMENT SCHEDULE: Atleast 1 Payment Schedule required.");
			$submission_error = true;
		}
		if(!$ps_dates[0])
		{
			flash_message("error", "PAYMENT SCHEDULE: First Payment Schedule date required.");
			$submission_error = true;
		}
		if(!$ps_principals[0])
		{
			flash_message("error", "PAYMENT SCHEDULE: First Payment Schedule Principal required.");
			$submission_error = true;
		}
		if(!$ps_interests[0] && false) // Disabled this validation because some loans are issues without interest.
		{
			flash_message("error", "PAYMENT SCHEDULE: First Payment Schedule Interest required.");
			$submission_error = true;
		}
		foreach($controllers as $controller=>$cdata)
		{
			$count = $cdata['count'];
			$table = $cdata['table'];
			if($controller == "application" || $controller == "disbursement")
			{
				$o = $this->load->controller($controller);
				$o->init_input_fields();
				foreach($o->input_controls as $page => $sections) 
				{
					foreach($sections as $section => $fields) 
					{
						foreach($fields as $name => $i)
						{
							$input_name = $controller.$count."_".$name;
							$input_label = $i->get_property('label');
							$input_rules = $i->get_property('rules');
							if($input_rules == "required") 
							{
								if(!P($input_name))
								{
									flash_message("error", strtoupper($controller).": $input_label required.");
									$submission_error = true;
								}
							}
						}
					}
				}
			}
		}
		return $submission_error;
	}
	
	function print_add_form()
	{
		$this->init_input_fields();
		
		
		#Automatic account number generation
		if(get_option('auto_account_numbering'))
		{
			//$number = $this->db->get_first("SELECT COUNT(id)+1 FROM applications");
			$number = explode("/", $this->db->get_first("SELECT account_number FROM applications ORDER BY id DESC LIMIT 1"));
			$number = $number[0]+1;
					
			$account_number = get_option("account_number_prefix").str_pad($number, get_option("account_number_width"), 0,  STR_PAD_LEFT).get_option("account_number_suffix");
			
			$this->set_input("account_number" , $account_number);
		}
		
		if($this->called_method == "edit")
		{
			$id = $_GET['id'];
			$sql = "
			SELECT 
			
			b1.uid as b1_uid, b1.identification_type_id as b1_identification_type_id, b1.name as b1_name, b1.annual_income as b1_annual_income, b1.dob as b1_dob, b1.country_id as b1_country_id, b1.blk as b1_blk, b1.level as b1_level, b1.street as b1_street, b1.unit as b1_unit, b1.building as b1_building, b1.pincode as b1_pincode, b1.address1 as b1_address1, b1.hand_phone as b1_hand_phone, b1.home_phone as b1_home_phone, b1.work_phone as b1_work_phone, b1.sms_phone as b1_sms_phone, b1.email as b1_email, 
			
			s1.uid as s1_uid, s1.identification_type_id as s1_identification_type_id, s1.name as s1_name, s1.annual_income as s1_annual_income, s1.dob as s1_dob, s1.country_id as s1_country_id, s1.blk as s1_blk, s1.level as s1_level, s1.street as s1_street, s1.unit as s1_unit, s1.building as s1_building, s1.pincode as s1_pincode, s1.address1 as s1_address1, s1.hand_phone as s1_hand_phone, s1.home_phone as s1_home_phone, s1.work_phone as s1_work_phone, s1.sms_phone as s1_sms_phone, s1.email as s1_email, 
			
			ap.account_number, ap.date as application_date, ap.loan_purpose_id, ap.loan_type_id, 
			voucher_number, application_id, d.amount, d.date as disbursement_date, transaction_number, interest_rate, interest_frequency_id,  interest_calculation_method_id, installment_count, late_interest_rate, first_payment_date, second_payment_date, payment_type_id, book_id, language_code, book_amount, book_amount1, book_id1, payment_type_id1, voucher_number1, acceptance_fee, late_repayment_fee, legal_fee, renewal_fee, contract_variation_fee, cheque_dishonour_fee, termination_fee, acceptance_fee_percent, renewal_fee_percent, late_fee, late_fee_percent, contract_variation_fee_percent, cheque_dishonour_fee_percent, termination_fee_percent, legal_fee_percent, late_repayment_fee_percent
			
			FROM applications ap 
			LEFT JOIN disbursements d ON ap.id = d.application_id 
			LEFT JOIN borrowers b1 ON ap.borrower_id = b1.id 
			LEFT JOIN borrowers s1 ON ap.new_surety_id = s1.id 
			
			WHERE ap.id = $id;
			";
			//die($sql);
			$result = $this->db->query($sql);
			if(mysqli_num_rows($result) == 1)
			{
				$r = mysqli_fetch_assoc($result);
				
				$application1_account_number = $r['account_number'];
				$application1_date = showdate($r['application_date'], get_option('date_display_format' , '%d-%b-%Y'));
				$application1_loan_purpose_id = $r['loan_purpose_id'];
				$application1_loan_type_id = $r['loan_type_id'];
				
				$disbursement1_date = showdate($r['disbursement_date'], get_option('date_display_format' , '%d-%b-%Y'));
				$disbursement1_amount = $r['amount'];
				$disbursement1_transaction_number = $r['transaction_number'];
				$disbursement1_installment_count = $r['installment_count'];
				$disbursement1_first_payment_date = showdate($r['first_payment_date'], get_option('date_display_format' , '%d-%b-%Y'));
				$disbursement1_second_payment_date = showdate($r['second_payment_date'], get_option('date_display_format' , '%d-%b-%Y'));
				$disbursement1_payment_type_id = $r['payment_type_id'];
				$disbursement1_book_id = $r['book_id'];
				$disbursement1_book_amount = $r['book_amount'];
				$disbursement1_book_amount1 = $r['book_amount1'];
				$disbursement1_book_id1 = $r['book_id1'];
				$disbursement1_language_code = $r['language_code'];
				$disbursement1_payment_type_id1 = $r['payment_type_id1'];
				$disbursement1_acceptance_fee = $r['acceptance_fee'];
				$disbursement1_late_repayment_fee = $r['late_repayment_fee'];
				$disbursement1_legal_fee = $r['legal_fee'];
				$disbursement1_renewal_fee = $r['renewal_fee'];
				$disbursement1_contract_variation_fee = $r['contract_variation_fee'];
				$disbursement1_cheque_dishonour_fee = $r['cheque_dishonour_fee'];
				$disbursement1_termination_fee = $r['termination_fee'];
				$disbursement1_late_fee = $r['late_fee'];
				
				$loan_plan1_interest_rate = $r['interest_rate'];
				$loan_plan1_interest_frequency_id = $r['interest_frequency_id'];
				$loan_plan1_interest_calculation_method_id = $r['interest_calculation_method_id'];
				$loan_plan1_late_interest_rate = $r['late_interest_rate'];
				$loan_plan1_acceptance_fee_percent = $r['acceptance_fee_percent'];
				$loan_plan1_renewal_fee_percent = $r['renewal_fee_percent'];
				$loan_plan1_late_fee_percent = $r['late_fee_percent'];
				$loan_plan1_contract_variation_fee_percent = $r['contract_variation_fee_percent'];
				$loan_plan1_cheque_dishonour_fee_percent = $r['cheque_dishonour_fee_percent'];
				$loan_plan1_termination_fee_percent = $r['termination_fee_percent'];
				$loan_plan1_legal_fee_percent = $r['legal_fee_percent'];
				
				$borrower1_uid = $r['b1_uid'];
				$borrower1_identification_type_id = $r['b1_identification_type_id'];
				$borrower1_name = $r['b1_name'];
				$borrower1_annual_income = $r['b1_annual_income'];
				$borrower1_dob = showdate($r['b1_dob'], get_option('date_display_format' , '%d-%b-%Y'));
				$borrower1_country_id = $r['b1_country_id'];
				$borrower1_blk = $r['b1_blk'];
				$borrower1_level = $r['b1_level'];
				$borrower1_street = $r['b1_street'];
				$borrower1_unit = $r['b1_unit'];
				$borrower1_building = $r['b1_building'];
				$borrower1_pincode = $r['b1_pincode'];
				$borrower1_address1 = $r['b1_address1'];
				$borrower1_hand_phone = $r['b1_hand_phone'];
				$borrower1_home_phone = $r['b1_home_phone'];
				$borrower1_work_phone = $r['b1_work_phone'];
				$borrower1_sms_phone = $r['b1_sms_phone'];
				$borrower1_email = $r['b1_email'];
				
				$borrower2_uid = $r['b2_uid'];
				$borrower2_identification_type_id = $r['b2_identification_type_id'];
				$borrower2_name = $r['b2_name'];
				$borrower2_annual_income = $r['b2_annual_income'];
				$borrower2_dob = showdate($r['b2_dob'], get_option('date_display_format' , '%d-%b-%Y'));
				$borrower2_country_id = $r['b2_country_id'];
				$borrower2_blk = $r['b2_blk'];
				$borrower2_level = $r['b2_level'];
				$borrower2_street = $r['b2_street'];
				$borrower2_unit = $r['b2_unit'];
				$borrower2_building = $r['b2_building'];
				$borrower2_pincode = $r['b2_pincode'];
				$borrower2_address1 = $r['b2_address1'];
				$borrower2_hand_phone = $r['b2_hand_phone'];
				$borrower2_home_phone = $r['b2_home_phone'];
				$borrower2_work_phone = $r['b2_work_phone'];
				$borrower2_sms_phone = $r['b2_sms_phone'];
				$borrower2_email = $r['b2_email'];
				
				$surety1_uid = $r['s1_uid'];
				$surety1_identification_type_id = $r['s1_identification_type_id'];
				$surety1_name = $r['s1_name'];
				$surety1_annual_income = $r['s1_annual_income'];
				$surety1_dob = showdate($r['s1_dob'], get_option('date_display_format' , '%d-%b-%Y'));
				$surety1_country_id = $r['s1_country_id'];
				$surety1_blk = $r['s1_blk'];
				$surety1_level = $r['s1_level'];
				$surety1_street = $r['s1_street'];
				$surety1_unit = $r['s1_unit'];
				$surety1_building = $r['s1_building'];
				$surety1_pincode = $r['s1_pincode'];
				$surety1_address1 = $r['s1_address1'];
				$surety1_hand_phone = $r['s1_hand_phone'];
				$surety1_home_phone = $r['s1_home_phone'];
				$surety1_work_phone = $r['s1_work_phone'];
				$surety1_sms_phone = $r['s1_sms_phone'];
				$surety1_email = $r['b1_email'];
				
				$surety2_uid = $r['s2_uid'];
				$surety2_identification_type_id = $r['s2_identification_type_id'];
				$surety2_name = $r['s2_name'];
				$surety2_annual_income = $r['s2_annual_income'];
				$surety2_dob = showdate($r['s2_dob'], get_option('date_display_format' , '%d-%b-%Y'));
				$surety2_country_id = $r['s2_country_id'];
				$surety2_blk = $r['s2_blk'];
				$surety2_level = $r['s2_level'];
				$surety2_street = $r['s2_street'];
				$surety2_unit = $r['s2_unit'];
				$surety2_building = $r['s2_building'];
				$surety2_pincode = $r['s2_pincode'];
				$surety2_address1 = $r['s2_address1'];
				$surety2_hand_phone = $r['s2_hand_phone'];
				$surety2_home_phone = $r['s2_home_phone'];
				$surety2_work_phone = $r['s2_work_phone'];
				$surety2_sms_phone = $r['s2_sms_phone'];
				$surety2_email = $r['s2_email'];
				
				/*
				uid
				identification_type_id
				name
				annual_income
				dob
				country_id
				blk
				level
				street
				unit
				building
				pincode
				address1
				hand_phone
				home_phone
				work_phone
				sms_phone
				email*/
			}
			
			$sql = "SELECT date, principal, interest FROM payment_schedule WHERE application_id = '$id'";
			$result = $this->db->query($sql);
			if(mysqli_num_rows($result))
			{
				while($r = mysqli_fetch_assoc($result))
				{
					$payment_schedule1_date[] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
					$payment_schedule1_principal[] = $r['principal'];
					$payment_schedule1_interest[] = $r['interest'];
				}
			}
		}


		$this->set_config('reload_form' , 1);
		
		$controllers = $this->custom_add_controllers;
		foreach($controllers as $controller=>$cdata)
		{
			$count = $cdata['count'];
			$table = $cdata['table'];
			for($counter = 1; $counter <= $count; $counter++)
			{
				if($controller != $this->class_name)
				{
					$o = $this->load->controller($controller);
					$o->init_input_fields();
					if($controller == "disbursement")
					{
						unset($o->input_controls[0][0]['application_id']);
						unset($o->input_controls[0]['Interest Information']);
						unset($o->input_controls[0]['Fees']['acceptance_fee_percent']);
						unset($o->input_controls[0]['Fees']['late_repayment_fee_percent']);
						unset($o->input_controls[0]['Fees']['legal_fee_percent']);
						unset($o->input_controls[0]['Fees']['renewal_fee_percent']);
						unset($o->input_controls[0]['Fees']['contract_variation_fee_percent']);
						unset($o->input_controls[0]['Fees']['cheque_dishonour_fee_percent']);
						unset($o->input_controls[0]['Fees']['termination_fee_percent']);
						unset($o->input_controls[0]['Fees']['late_fee_percent']);
					}
					if($controller == "payment_schedule")
					{
						unset($o->input_controls[0]['Skip Payment']);
						unset($o->input_controls[0][0]['disbursement_id']);
					}
				}
				else
				{
					$o = $this;
				}
		
				$form = "{$controller}_form_$counter";
				$$form = "";
		
				//Pages first
				foreach($o->input_controls as $page => $sections) 
				{
					$total_colspan = 0;
					$$form .= "<table class='entry' id='{$controller}{$counter}_entry'><tr>";
					if($controller == "payment_schedule")
					{
						#Duplicating Payment Schedule rows
						if($this->form_submitted()) $ps_count = count($_POST['payment_schedule1_date'])-1;
						else if($this->called_method == "edit") $ps_count = count($payment_schedule1_date)-1;
						
						$sample_section = $sections;
						for($i = 1; $i <= $ps_count; $i++)
						{
							$sections = array_merge($sections, $sample_section);
						}
					}
					$ps_section_count = 0;
					foreach($sections as $section => $fields) 
					{
						foreach($fields as $name => $i)
						{
							if(
							($controller == "application" && ($name == "borrower_id" || $name == "co_borrowers" || $name == "co_sureties" || $name == "new_surety_id" || $name == "agent_id")) || 
							(($controller == "borrower" || $controller == "surety") && $name == "blacklisted" || $name == "blacklist_reason_id" || $name == "address2" || $name == "alternate_email") || 
							(($controller == "disbursement") && $name == "bad_debt" || $name == "print" || $name == "bad_debt_reason") || 
							(($controller == "loan_plan") && $name == "name")
							)
							continue;
							
							//Determine colspan
							//$name == "book_id"
							$colspan = 2;
							if($name == "country_id" || $name == "uid" || $name == "account_number" || $name == "loan_plan_id" || $name == "address1")
							{
								$colspan = 5;
							}
							if(($name == "date" || $name == "principal" || $name == "interest") && $controller == "payment_schedule")
							{
								$colspan = 1;
							}
							
							if($name == "uid") { $extra = "<input type=\"button\" name=\"uid_search\" class=\"uid_search\" value=\"SEARCH\" />"; }
							else {$extra = "";}
							
							$total_colspan += $colspan+1;
							
							//Label
							$label = $i->get_property('label');
							$html_name = $name;
							$new_name = $controller.$counter."_".$html_name;
							$i->name = $new_name;
							unset($new_name);
							$i->properties['buttons'] = array();
							
							if($this->form_submitted()) $i->value = $_POST[$i->name];
							else if($this->called_method == "edit") $i->value = ${$i->name};
							
							#If its paymentschedule modify the names to have [] for multi-submit
							if($controller == "payment_schedule")
							{
								//echo "\$_POST[{$i->name}][$ps_section_count] = ".$_POST[$i->name][$ps_section_count]."<br />";
								if($this->form_submitted()) $i->value = $_POST[$i->name][$ps_section_count];
								else if($this->called_method == "edit") $i->value = ${$i->name}[$ps_section_count];
								
								$i->name = $i->name."[]";
							}
							
							$$form .= "<th class=\"colspan$colspan\">$label:</th><td class=\"control_holder colspan$colspan\" colspan=\"$colspan\">";
							$$form .= $i->draw().$extra; 
							$$form .= "</td>";
							
							if($total_colspan == 6)
							{
								#If its paymentschedule append the per installment total field
								if($controller == "payment_schedule")
								{
									$$form .= "<th class=\"colspan$colspan\" style=\"width: 1%; min-width: 1%;\">=</th><td class=\"control_holder emivalue colspan$colspan\" colspan=\"$colspan\" style=\"width: 6%;\"></td>";
								}
								$$form .= "</tr><tr>";
								$total_colspan = 0;
							}
						}
						$ps_section_count++;
					}
				}
				if($total_colspan) $$form .= "</tr>";
				$$form .= "</table>";
				$data[$form] = $$form;
			}
		}
		$data['title'] = "Add a Loan Application";
		$this->load_view('application/add', $data);
	}
	
	/*
	function do_before_insert()
	{
		
	}
	
	function do_after_insert($id)
	{
		$this->_input_controls['co_borrowers']->save_multi_field($id);
		$this->_input_controls['co_sureties']->save_multi_field($id);
		
		if($this->get_input('print'))
		{
			$this->print_pdf($id);
		}
	}
	
	function do_after_update($id)
	{
		$this->_input_controls['co_borrowers']->save_multi_field($id);
		$this->_input_controls['co_sureties']->save_multi_field($id);
		
		if($this->get_input('print'))
		{
			$this->print_pdf($id);
		}
	}
	function process_data_set()
	{
		die("hi");
		die(session_get('uid'));
		$this->data_set['vt_user_id'] = session_get('uid');
	}
	*/
	
	function approve($id, $goback=true)
	{
		if($this->db->query("UPDATE applications SET loan_status_id = '1', loan_status_date = NOW() WHERE id = '$id'"))
		{
			flash_message("Application approved successfully");
			if($goback) goback();
			return true;
		}
		else
		{
			flash_message("error", "Application approval failed");
			return false;
		}
	}
	
	function approve_print($id)
	{
		if($this->approve($id, false))
		{
			$this->print_pdf($id);
		}
	}
	
	function print_pdf($id)
	{
		$html = $this->pdf_content($id);
		$destination = "files/application_forms/{$id}.pdf";
		$this->mpdf($destination, $html);
	}
	
	function pdf_content($id)
	{
		$sql = "SELECT 
		b.name as b_name, b.dob as b_dob, b.uid as b_uid, b.email as b_email, b.address1 as b_address, b_c.name as b_nationality, b.dob as b_dob, b.work_phone as b_work_phone, b.home_phone as b_home_phone, b.hand_phone as b_hand_phone, b.annual_income as b_annual_income, DATE_FORMAT(FROM_DAYS(DATEDIFF(NOW(), b.dob)), '%Y')+0 AS b_age, b.blk as b_blk, b.level as b_level, b.unit as b_unit, b.street as b_street, b.building as b_building, b.pincode as b_pincode, 
		s.name as s_name, s.dob as s_dob, s.uid as s_uid, s.email as s_email, s.address1 as s_address, s_c.name as s_nationality, s.dob as s_dob, s.work_phone as s_work_phone, s.home_phone as s_home_phone, s.hand_phone as s_hand_phone, s.annual_income as s_annual_income, DATE_FORMAT(FROM_DAYS(DATEDIFF(NOW(), s.dob)), '%Y')+0 AS s_age, s.blk as s_blk, s.level as s_level, s.unit as s_unit, s.street as s_street, s.building as s_building, s.pincode as s_pincode, 
		b_it.name as b_identification, s_it.name as s_identification, 
		ap.id as ap_id, ap.account_number as ap_account_number, ap.date as ap_date, ap.amount as ap_amount, ap.loan_status_date as ap_status_date, 
		ls.name as ap_status, 
		lp.name as ap_purpose, 
		lt.name as ap_type 
		
		FROM 
		applications ap 
		LEFT JOIN borrowers b ON ap.borrower_id=b.id
		LEFT JOIN borrowers s ON ap.new_surety_id=s.id 
		LEFT JOIN countries b_c ON b.country_id=b_c.id 
		LEFT JOIN countries s_c ON s.country_id=s_c.id 
		LEFT JOIN loan_purposes lp ON ap.loan_purpose_id=lp.id 
		LEFT JOIN loan_types lt ON ap.loan_type_id=lt.id  
		LEFT JOIN loan_statuses ls ON ap.loan_status_id=ls.id  
		LEFT JOIN identification_types b_it ON b.identification_type_id=b_it.id 
		LEFT JOIN identification_types s_it ON s.identification_type_id=s_it.id 
		
		WHERE ap.id = '$id'
		";
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			
			//Customer Details
			$b_name = $r['b_name'];
			$b_dob = $r['b_dob'];
			$b_uid = $r['b_uid'];
			$b_identification = $r['b_identification'];
			$b_email = $r['b_email'];
			if(($r['b_blk'] || $r['b_level'] || $r['b_unit'] || $r['b_street'] || $r['b_building'] || $r['b_pincode']) && false)
			{
				$b_address = "Blk: {$r['b_blk']}, Level: {$r['b_level']}, Unit: {$r['b_unit']}, Street: {$r['b_street']}, Building: {$r['b_building']}, Postal Code: {$r['b_pincode']}";
			}
			else
			{
				$b_address = $r['b_address'];
			}
			$b_nationality = $r['b_nationality'];
			$b_dob = showdate($r['b_dob'], get_option('date_display_format' , '%d-%b-%Y'));
			$b_work_phone = $r['b_work_phone'];
			$b_home_phone = $r['b_home_phone'];
			$b_hand_phone = $r['b_hand_phone'];
			$b_annual_income = $r['b_annual_income'] ? "$".$r['b_annual_income'] : "";
			$b_age = $r['b_age'];
			
			//Surety Details
			$s_name = $r['s_name'];
			$s_dob = $r['s_dob'];
			$s_uid = $r['s_uid'];
			$s_identification = $r['s_identification'];
			$s_email = $r['s_email'];
			$s_address = $r['s_address'];
			$s_nationality = $r['s_nationality'];
			$s_dob = showdate($r['s_dob'], get_option('date_display_format' , '%d-%b-%Y'));
			$s_work_phone = $r['s_work_phone'];
			$s_home_phone = $r['s_home_phone'];
			$s_hand_phone = $r['s_hand_phone'];
			$s_annual_income = $r['s_annual_income'] ? "$".$r['s_annual_income'] : "";
			$s_age = $r['s_age'];
			
			//Application Details
			$ap_id = $r['ap_id'];
			$account_number = $r['ap_account_number'];
			$ap_date = showdate($r['ap_date'], get_option('date_display_format' , '%d-%b-%Y'));
			$ap_amount = "$".$r['ap_amount'];
			$ap_purpose = $r['ap_purpose'];
			$ap_type = $r['ap_type'];
			$ap_status = $r['ap_status'];
			$ap_status_date = showdate($r['ap_status_date'], get_option('date_display_format' , '%d-%b-%Y'));
			
			//Additional Customers
			$query = $this->db->query("SELECT b.name FROM co_borrowers cb LEFT JOIN borrowers b ON cb.borrower_id=b.id WHERE application_id = '$id'");
			if(mysqli_num_rows($query) > 0)
			{
				while($r = mysqli_fetch_assoc($query))
				{
					$ab_name[] = $r['name'];
				}
			}
			//Additional Sureties
			$query = $this->db->query("SELECT b.name FROM co_sureties cs LEFT JOIN borrowers b ON cs.surety_id=b.id WHERE application_id = '$id'");
			if(mysqli_num_rows($query) > 0)
			{
				while($r = mysqli_fetch_assoc($query))
				{
					$as_name[] = $r['name'];
				}
			}
			$an = count($ab_name) > count($as_name) ? count($ab_name):count($as_name);

		}
		
		$html = "
		<style>
			body {font-size: 10pt;}
			
			p {padding: 0; margin: 0;}
			
			table {width: 100%; margin-bottom: 15px; page-break-inside: avoid;}
			table td {vertical-align: top;}
			table th {font-weight: bold; text-align: left;}
		
			.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
			.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
			.listing th {width: 200px;font-weight: bold;}
			.listing td {}
			
			.table_parent { border: 1px solid #000; page-break-inside: avoid; }
			.table_parent table {border: 0 none;}
			.table_parent table th, .table_parent table td {border-right: 0 none;}
			.signatures {padding: 10px;}
		
			h1 {text-align: center; font-size: 16pt; }
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 10px; padding-bottom: 10px; font-size: 11pt;}
			
			.bold {font-weight: bold;}
			.normal {font-weight: normal;}
			.underline {text-decoration: underline;}
			.align_center {text-align: center;}
			.align_left {text-align: left;}
			.align_right {text-align: right;}
			.bg_999 {background-color: #999;}
			.bg_aaa {background-color: #aaa;}
			.bg_ccc {background-color: #ccc;}
			
			.half {float: left; width: 50%; }
		
			.space{padding: 5px;}
		</style>
		<h1 class=\"align_center\">Loan Application</h1>
		<table cellpadding=\"5\">
			<tr>
				<th>Application Date: $ap_date</th>
				<th>$ap_status Date: $ap_status_date</th>
				<th>Ref: $account_number</th>
			</tr>
		</table>
		<table class=\"listing\" cellpadding=\"5\">
			<tr>
				<th colspan=\"4\" class=\"bg_ccc\">1. Particulars of Customer(s) - Individual & Firm</th>
			</tr>
			<tr>
				<th>Name & Personal Id or Name of Firm & Incorporation No: </th>
				<td colspan=\"2\">$b_name</td>
				<td>$b_uid <br /> $b_identification</td>
			</tr>
			<tr>
				<th>Address & Email Id <br /><span class=\"normal\">[Individual/Firm]</span></th>
				<td colspan=\"2\">$b_address</td>
				<td>$b_email</td>
			</tr>
			<tr>
				<th>Director Name /ID <br /><span class=\"normal\">[if Firm]</span></th>
				<td colspan=\"3\"> - </td>
			</tr>
			<tr>
				<th>Nationality/DOB/Age <br /><span class=\"normal\">[Individual/Director]</span></th>
				<td>$b_nationality</td>
				<td>$b_dob</td>
				<td>$b_age</td>
			</tr>
			<tr>
				<th>Customer's Annual Income / Loan Required: </th>
				<td colspan=\"2\">$b_annual_income</td>
				<td colspan=\"1\">$ap_amount</td>
			</tr>
			<tr>
				<th>Contact Nos. <br /><span class=\"normal\">[Individual / Firm]</span>: </th>
				<td>HP: $b_hand_phone</td>
				<td>Business: $b_work_phone</td>
				<td>Home: $b_home_phone</td>
			</tr>
		</table>
		<table class=\"listing\" cellpadding=\"5\" nobr=\"true\">
			<tr>
				<th colspan=\"4\" class=\"bg_ccc\">2. Particulars of Surety(ies) - Individual & Firm</th>
			</tr>
			<tr>
				<th>Name & Personal Id or Name of Firm & Incorporation No: </th>
				<td colspan=\"2\">$s_name</td>
				<td>$s_uid <br /> $s_identification</td>
			</tr>
			<tr>
				<th>Address & Email Id <br /><span class=\"normal\">[Individual/Firm]</span></th>
				<td colspan=\"2\">$s_address</td>
				<td>$s_email</td>
			</tr>
			<tr>
				<th>Director Name /ID <br /><span class=\"normal\">[if Firm]</span></th>
				<td colspan=\"3\"> - </td>
			</tr>
			<tr>
				<th>Nationality/DOB/Age <br /><span class=\"normal\">[Individual/Director]</span></th>
				<td>$s_nationality</td>
				<td>$s_dob</td>
				<td>$s_age</td>
			</tr>
			<tr>
				<th>Customer's Annual Income / Loan Required: </th>
				<td colspan=\"2\">$s_annual_income</td>
				<td colspan=\"1\">$ap_amount</td>
			</tr>
			<tr>
				<th>Contact Nos. <br /><span class=\"normal\">[Individual / Firm]</span>: </th>
				<td>HP: $s_hand_phone</td>
				<td>Business: $s_work_phone</td>
				<td>Home: $s_home_phone</td>
			</tr>
		</table>
		<table class=\"listing\" cellpadding=\"5\" style=\"page-break-after: always;\">
			<tr>
				<th class=\"bg_ccc\">3. Other Details</th>
			</tr>
			<tr>
				<td>a) Type of Loan: <strong>$ap_type</strong> for <strong>$ap_purpose</strong></td>
			</tr>
			<tr>
				<td>b) Details of Security[if any]:</td>
			</tr>
		</table>
		<div class=\"table_parent\">
			<table class=\"listing\" cellpadding=\"5\" style=\"border: 0 none; margin-bottom: 0;\">
				<tr>
					<th colspan=\"2\" class=\"bg_ccc\">4. Declaration</th>
				</tr>
				<tr>
					<td colspan=\"2\" style=\"border-bottom: 0 none;\">
						<p>
							I/We*<br /><br />declare that, at the time of this loan application, I/we am/are not bankrupt under the Bankruptcy Act (CAP. 20) and the above information given by me/us* are true to the best of my/our* knowledge.
						</p>
					</td>
				</tr>
			</table>
			<div class=\"signatures\">
				<div class=\"half\">
					<h4>Customer(s)</h4>
					<div class=\"half\">
						$b_name<br />$b_uid
					</div>
					<div class=\"half\">
						<br /><br /><hr /><br />
					</div>";
					foreach($ab_name as $k=>$v) {
						$html .= "
						<div class=\"half\">
							$v
						</div>
						<div class=\"half\">
							<br /><hr /><br />
						</div>";
					}
				$html .= "</div>
					<div class=\"half\">
						<h4>Surety(ies)</h4>
						<div class=\"half\">
							&nbsp;$s_name<br />
							$s_uid
						</div>
						<div class=\"half\">
							<br /><br /><hr /><br />
						</div>";
					foreach($as_name as $k=>$v) {
						$html .= "
						<div class=\"half\">
							$v
						</div>
						<div class=\"half\">
							<br /><hr /><br />
						</div>";
					}
					$html .= "</div>";
				$html .= "
			</div>
		</div>
";
		//die($html);
		return $html;
	}
	
	function pdf($destination, $html, $email=0)
	{
		require_once(APPPATH.'lib/tcpdf/mypdf.php');
  
		$pdf = new mypdf($data['headertext']);
		
		// set document information
		$pdf->SetCreator(PDF_CREATOR);
		$pdf->SetAuthor($this->get_config('application_title'));
		$pdf->SetTitle('Application Form');
		$pdf->SetSubject('Application Form');
		$pdf->SetKeywords($this->get_config('application_title').",  Application Form");

		// set default header data
		$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 001', PDF_HEADER_STRING);

		// set header and footer fonts
		$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
		$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

		// set default monospaced font
		$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

		//set margins
		$pdf->SetMargins(5, 5, 5);
		$pdf->SetHeaderMargin(10);
		$pdf->SetFooterMargin(10);

		//set auto page breaks
		$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

		//set image scale factor
		$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

		//set some language-dependent strings
		$pdf->setLanguageArray($l);

		// ---------------------------------------------------------

		// set default font subsetting mode
		$pdf->setFontSubsetting(true);

		// Set font
		// dejavusans is a UTF-8 Unicode font, if you only need to
		// print standard ASCII chars, you can use core fonts like
		// helvetica or times to reduce file size.
		$pdf->SetFont('helvetica', '', 10);

		// Add a page
		// This method has several options, check the source code documentation for more information.
		$pdf->AddPage();

		// Print text using writeHTMLCell()
		$pdf->writeHTMLCell($w=0, $h=0, $x='', $y='', $html, $border=0, $ln=1, $fill=0, $reseth=true, $align='', $autopadding=true);

		// ---------------------------------------------------------

		// Close and output PDF document
		// This method has several options, check the source code documentation for more information.
		if($email)
		{
			$pdf->Output($destination, 'F');
			
			$email_subject = "Contract Note from Loan App";
			$email_message = "Hello,\n\n
			Please find your Contract Note attached.\n\n
			This is a system generated email.";
			$email_profile_id = '';
			email($email_to, $email_subject, $email_message, $email_profile_id, $destination);
		}
		else
		{
			$pdf->Output($destination, 'D');
		}
	}
	
	function mpdf($destination, $html, $email=0)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		include(BASEPATH."/lib/MPDF53/mpdf.php");
	
		$mpdf=new mPDF('c' , 'A4', 
		0,     // font size - default 0
		'',    // default font family
		15,    // margin_left
		15,    // margin right
		5,    // margin top
		5,    // margin bottom
		5,     // margin header
		5      // margin footer
		); 
		
		$mpdf->SetAuthor('Loan Application');
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
		$mpdf->setFooter('{PAGENO}/{nb}');
		$mpdf->shrink_tables_to_fit=1;
		$mpdf->WriteHTML($html);
	
		$mpdf->Output($destination , 'I');
	}
	
	function mlstatement($year, $quarter)
	{
		if($quarter == 1) 
		{
			$opening_date = "$year-01-01";
			$closing_date = "$year-03-31"; 
			$second_month_opening_date = "$year-02-01";
			$third_month_opening_date = "$year-03-01";
		}
		if($quarter == 2) 
		{ 
			$opening_date = "$year-04-01";
			$closing_date = "$year-06-30"; 
			$second_month_opening_date = "$year-05-01";
			$third_month_opening_date = "$year-06-01";
		}
		if($quarter == 3) 
		{
			$opening_date = "$year-07-01";
			$closing_date = "$year-09-30"; 
			$second_month_opening_date = "$year-08-01";
			$third_month_opening_date = "$year-09-01";
		}
		if($quarter == 4) 
		{
			$opening_date = "$year-10-01";
			$closing_date = "$year-12-31"; 
			$second_month_opening_date = "$year-11-01";
			$third_month_opening_date = "$year-12-01";
		}
		
		
		set_time_limit(0);
		ini_set('memory_limit','256M');
		
		$folder = "files/mlstatements/";
		$template = "Moneylender_Statement_Template2.xls";
		//$template = "mlstatement.xls";
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		
		$excel_readers = array('excel' => 'Excel5' , 'excel2003' => 'Excel2003XML' , 'excel2007' => 'Excel2007');
		$reader = PHPExcel_IOFactory::createReader($excel_readers['excel']);
		$reader->setReadDataOnly(true); //Removes all cell fomatting.
		$excel = $reader->load($folder.$template);
		$worksheet = $excel->getActiveSheet();
		$worksheets = $excel->getSheetNames();
		/*
		Output:
		array(9) {
		  [0]=>
		  string(20) "APPENDIX A - ERC - 1"
		  [1]=>
		  string(20) "APPENDIX A - ERC - 2"
		  [2]=>
		  string(20) "APPENDIX A - ERC - 3"
		  [3]=>
		  string(19) "APPENDIX A - RC - 1"
		  [4]=>
		  string(19) "APPENDIX A - RC - 2"
		  [5]=>
		  string(19) "APPENDIX A - RC - 3"
		  [6]=>
		  string(15) "APPENDIX B - CP"
		  [7]=>
		  string(15) "APPENDIX B - LP"
		  [8]=>
		  string(10) "APPENDIX C"
		}
		*/
		
		for($i=0; $i<count($worksheets); $i++)
		{
			$data[$i]['B3'] = get_option('registration_number');
			$data[$i]['B6'] = get_option('lender_name');
			$data[$i]['B7'] = get_option('blk');
			$data[$i]['B8'] = get_option('level');
			$data[$i]['B9'] = get_option('unit');
			$data[$i]['B10'] = get_option('postalcode');
			$data[$i]['B11'] = get_option('contact_person');
			$data[$i]['B12'] = get_option('designation');
			$data[$i]['B13'] = get_option('service_phone');
			$data[$i]['B14'] = date("d/m/Y");
		}
		//Loan data
		$query = $this->db->query("
		SELECT ap.account_number, d.date as date, b.name as borrower, b.uid, it.name as identification_type, c.name as nationality, b.address1 as unformatted_address, annual_income, d.amount, lt.name as loan_type, interest_rate, interest_frequency_id, date_format(d.date, '%M') as month, date_format(d.date, '%Y') as year, lp.name as purpose 
		
		FROM disbursements d 
		LEFT JOIN applications ap ON d.account_number = ap.account_number 
		LEFT JOIN loan_purposes lp ON ap.loan_purpose_id = lp.id 
		LEFT JOIN borrowers b ON ap.borrower_id=b.id 
		LEFT JOIN identification_types it ON b.identification_type_id = it.id 
		LEFT JOIN countries c ON b.country_id = c.id 
		LEFT JOIN loan_types lt ON ap.loan_type_id=lt.id 
		
		WHERE d.date BETWEEN '$opening_date' AND '$closing_date'
		ORDER BY date ASC, d.id ASC
		");
		if(mysqli_num_rows($query) > 0)
		{
			$c = 19;
			$i = 0;
			$sum = 0;
			while($r = mysqli_fetch_assoc($query))
			{
				if($month != $r['month'] && $month)
				{
					$data[$i]['B4'] = $data[$i+3]['B4'] = $month;
					$data[$i]['B15'] = $c-19;
					$data[$i]['B16'] = number_format($sum, 2, '.', '');
					$i++;
					$c = 19;
					$sum = 0;
				}
				//$data[$i]["A".$c] = $c-18;
				$data[$i]["B".$c] = $r['account_number'];
				$data[$i]["C".$c] = showdate($r['date'], '%d/%m/%Y');
				$data[$i]["D".$c] = $r['borrower'];
				$data[$i]["E".$c] = $r['identification_type'];
				$data[$i]["F".$c] = $r['uid'];
				$data[$i]["G".$c] = $r['nationality'];
				$data[$i]["N".$c] = $r['unformatted_address'];
				$data[$i]["O".$c] = number_format($r['annual_income'], 2);
				$data[$i]["P".$c] = $r['purpose'];
				$data[$i]["Q".$c] = $r['other_purpose'];
				$data[$i]["R".$c] = number_format($r['amount'], 2);
				$data[$i]["S".$c] = $r['loan_type'];
				if(!$data[$i]['B5']) $data[$i]['B5'] = $r['year'];
				
				$interest_rate = $r['interest_rate'];
				$interest_frequency_id = $r['interest_frequency_id'];
				if($interest_frequency_id == 1) $interest_rate = $interest_rate*365;
				if($interest_frequency_id == 2) $interest_rate = $interest_rate*52.14;
				if($interest_frequency_id == 3) $interest_rate = $interest_rate*26.07;
				if($interest_frequency_id == 4) $interest_rate = $interest_rate*12;
				if($interest_frequency_id == 5) $interest_rate = $interest_rate*1;
				$data[$i]["T".$c] = number_format($interest_rate, 2);
				
				$c++;
				
				$month = $r['month'];
				$sum += $r['amount'];
			}
			$data[$i]['B4'] = $data[$i+3]['B4'] = $month;
			$data[$i]['B15'] = $c-19;
			$data[$i]['B16'] = number_format($sum, 2, '.', '');
		}
		
		//Repayment data
		$sql = "
		SELECT CONCAT(date_format(r.date, '%c')%3, '_', lt.name) as catcher, SUM(principal) as principal, SUM(interest+late_interest) as interest 
		FROM repayments r 
		LEFT JOIN applications ap ON ap.account_number = r.account_number 
		LEFT JOIN loan_types lt ON ap.loan_type_id = lt.id 
		
		WHERE 
		r.date BETWEEN '$opening_date' AND '$closing_date' AND r.deleted = 0 
		
		group by date_format(r.date, '%M'), lt.name ORDER BY r.date";
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$principal[$r['catcher']] = $r['principal'];
				$interest[$r['catcher']] = $r['interest'];
			}
			$data[6]['B27'] = $data[7]['B32'] = floatval($principal['1_Unsecured']);
			$data[6]['C27'] = $data[7]['C32'] = floatval($principal['2_Unsecured']);
			$data[6]['D27'] = $data[7]['D32'] = floatval($principal['0_Unsecured']);
			$data[6]['B26'] = $data[7]['B31'] = floatval($principal['1_Secured']);
			$data[6]['C26'] = $data[7]['C31'] = floatval($principal['2_Secured']);
			$data[6]['D26'] = $data[7]['D31'] = floatval($principal['0_Secured']);
			$data[6]['B31'] = floatval($interest['1_Unsecured']);
			$data[6]['C31'] = floatval($interest['2_Unsecured']);
			$data[6]['D31'] = floatval($interest['0_Unsecured']);
			$data[6]['B30'] = floatval($interest['1_Secured']);
			$data[6]['C30'] = floatval($interest['2_Secured']);
			$data[6]['D30'] = floatval($interest['0_Secured']);
		}
		
		#Disbursement data
		$sql = "
		SELECT CONCAT(date_format(d.date, '%c')%3, '_', lt.name) as catcher, SUM(d.amount) as amount
		FROM disbursements d 
		LEFT JOIN applications ap ON ap.id = d.application_id
		LEFT JOIN loan_types lt ON ap.loan_type_id = lt.id 
		
		WHERE 
		d.date BETWEEN '$opening_date' AND '$closing_date' 
		
		group by date_format(d.date, '%M'), lt.name ORDER BY d.date";
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$amount[$r['catcher']] = $r['amount'];
			}
			$data[6]['B40'] = $data[7]['B26'] = floatval($amount['1_Unsecured']);
			$data[6]['C40'] = $data[7]['C26'] = floatval($amount['2_Unsecured']);
			$data[6]['D40'] = $data[7]['D26'] = floatval($amount['0_Unsecured']);
			$data[6]['B39'] = $data[7]['B25'] = floatval($amount['1_Secured']);
			$data[6]['C39'] = $data[7]['C25'] = floatval($amount['2_Secured']);
			$data[6]['D39'] = $data[7]['D25'] = floatval($amount['0_Secured']);
		}
		
		#Opening loan balance = loan disbursed till opening_date - principal repayments till date. Basically how much money is disbursed in market as on date.
		$result = $this->db->query("SELECT ap.loan_type_id, SUM(d.amount) as amount FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.date < '$opening_date' GROUP BY ap.loan_type_id");
		while($r = mysqli_fetch_assoc($result))
		{
			if($r['loan_type_id'] == "1") $secured_opening_loan_balance = $r['amount'];
			else $unsecured_opening_loan_balance = $r['amount'];
		}
		$result = $this->db->query("SELECT ap.loan_type_id, SUM(r.principal) as principal FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date < '$opening_date' AND r.deleted = 0 GROUP BY ap.loan_type_id");
		while($r = mysqli_fetch_assoc($result))
		{
			if($r['loan_type_id'] == "1") $secured_opening_repayment_balance = $r['principal'];
			else $unsecured_opening_repayment_balance = $r['principal'];
		}
		$data[7]['B20'] = $data[7]['E20'] = $secured_opening_loan_balance = $secured_opening_loan_balance - $secured_opening_repayment_balance;
		$data[7]['B21'] = $data[7]['E21'] =$unsecured_opening_loan_balance = $unsecured_opening_loan_balance - $unsecured_opening_repayment_balance;
		$data[7]['B22'] = $data[7]['E22'] =$data[7]['B20'] + $data[7]['B21'];
		
		
		//Opening Cash/Bank Balance for the time period
		$starting_bank_balance = $this->db->get_first("SELECT SUM(opening_balance) FROM books WHERE Bank='1' AND name != 'Cash Book'");
		$starting_cash_balance = $this->db->get_first("SELECT SUM(opening_balance) FROM books WHERE name = 'Cash Book'");
		
		#Pre-time txns
		$cash_receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date < '$opening_date' AND b.name = 'Cash Book' v.deleted = 0");
		$bank_receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date < '$opening_date' AND b.name != 'Cash Book' v.deleted = 0");
		$cash_payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date < '$opening_date' AND b.name = 'Cash Book' v.deleted = 0");
		$bank_payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date < '$opening_date' AND b.name != 'Cash Book' v.deleted = 0");
		
		#1st month txns
		$fm_cash_receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date >= '$opening_date' AND date < '$second_month_opening_date' AND b.name = 'Cash Book' v.deleted = 0");
		$fm_bank_receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date >= '$opening_date' AND date < '$second_month_opening_date' AND b.name != 'Cash Book' v.deleted = 0");
		$fm_cash_payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date >= '$opening_date' AND date < '$second_month_opening_date' AND b.name = 'Cash Book' v.deleted = 0");
		$fm_bank_payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date >= '$opening_date' AND date < '$second_month_opening_date' AND b.name != 'Cash Book' v.deleted = 0");
		
		#2st month txns
		$sm_cash_receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date >= '$second_month_opening_date' AND date < '$third_month_opening_date' AND b.name = 'Cash Book' v.deleted = 0");
		$sm_bank_receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date >= '$second_month_opening_date' AND date < '$third_month_opening_date' AND b.name != 'Cash Book' v.deleted = 0");
		$sm_cash_payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date >= '$second_month_opening_date' AND date < '$third_month_opening_date' AND b.name = 'Cash Book' v.deleted = 0");
		$sm_bank_payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date >= '$second_month_opening_date' AND date < '$third_month_opening_date' AND b.name != 'Cash Book' v.deleted = 0");
		
		#3rd month txns
		$tm_cash_receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date >= '$third_month_opening_date' AND date <= '$closing_date' AND b.name = 'Cash Book' v.deleted = 0");
		$tm_bank_receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date >= '$third_month_opening_date' AND date <= '$closing_date' AND b.name != 'Cash Book' v.deleted = 0");
		$tm_cash_payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date >= '$third_month_opening_date' AND date <= '$closing_date' AND b.name = 'Cash Book' v.deleted = 0");
		$tm_bank_payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date >= '$third_month_opening_date' AND date <= '$closing_date' AND b.name != 'Cash Book' v.deleted = 0");
		
		#Opening balances
		$opening_cash_balance = round($starting_cash_balance + $cash_receipts - $cash_payments, 2);
		$opening_bank_balance = round($starting_bank_balance + $bank_receipts - $bank_payments, 2);
		
		$sm_opening_cash_balance = round($opening_cash_balance + $fm_cash_receipts - $fm_cash_payments, 2);
		$sm_opening_bank_balance = round($opening_bank_balance + $fm_bank_receipts - $fm_bank_payments, 2);
		
		$tm_opening_cash_balance = round($sm_opening_cash_balance + $sm_cash_receipts - $sm_cash_payments, 2);
		$tm_opening_bank_balance = round($sm_opening_bank_balance + $sm_bank_receipts - $sm_bank_payments, 2);
		
		$tm_closing_cash_balance = round($tm_opening_cash_balance + $tm_cash_receipts - $tm_cash_payments, 2);
		$tm_closing_bank_balance = round($tm_opening_bank_balance + $tm_bank_receipts - $tm_bank_payments, 2);
		
		//die($opening_cash_balance." -- ".$opening_bank_balance);
		
		//Other receipts and Other Payments information
		$sql = "
		SELECT date_format(date, '%c')%3 as catcher, sum(amount) as other_payments 
		FROM vouchers 
		WHERE transaction_type='P' AND date BETWEEN '$opening_date' AND '$closing_date' AND parent_voucher_id = '0' and account_number = '' AND entry_mode != 'T' AND deleted = 0 
		GROUP BY date_format(date, '%M') 
		ORDER BY date
		";
		//die($sql);
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 3)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$other_payments[$r['catcher']] = $r['other_payments'];
			}
		}
		
		#Non loan related receipts to forumlate other reciepts
		$sql = "
		SELECT date_format(date, '%c')%3 as catcher, sum(amount) as other_receipts
		FROM vouchers 
		WHERE transaction_type='R' AND date BETWEEN '$opening_date' AND '$closing_date' AND pay_type = 'O' AND entry_mode != 'T' AND deleted = 0
		GROUP BY date_format(date, '%M') 
		ORDER BY date
		";
		//die($sql);
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 3)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$other_receipts[$r['catcher']] = $r['other_receipts'];
			}
		}
		
		#Permit fees for adding in other receipts to get accurate cash positions
		$sql = "
		SELECT date_format(date, '%c')%3 as catcher, sum(permit_fee) as other_receipts_permit
		FROM repayments 
		WHERE date BETWEEN '$opening_date' AND '$closing_date' AND deleted = 0 
		GROUP BY date_format(date, '%M') 
		ORDER BY date
		";
		//die($sql);
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 3)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$other_receipts_permit[$r['catcher']] = $r['other_receipts_permit'];
			}
		}
		
		#Capital transactions for Money Lender statement - last sheet
		#Capital added
		$sql = "SELECT date_format(date, '%c')%3 as catcher, SUM(amount) as capital FROM vouchers WHERE ledger_id = (SELECT id FROM ledgers WHERE name = 'Capital') AND transaction_type = 'R' AND date BETWEEN '$opening_date' AND '$closing_date' AND deleted = 0 GROUP BY date_format(date, '%M')";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$capital_added[$r['catcher']] = $r['capital'];
			}
		}
		
		$data[8]['B20'] = number_format($capital_added[1], 2);
		$data[8]['C20'] = number_format($capital_added[2], 2);
		$data[8]['D20'] = number_format($capital_added[0], 2);
		$total_capital_added = $capital_added[1] + $capital_added[2] + $capital_added[0];
		$data[8]['E20'] = number_format($total_capital_added, 2);
		
		#Capital withdrawn
		$sql = "SELECT date_format(date, '%c')%3 as catcher, SUM(amount) as capital FROM vouchers WHERE ledger_id = (SELECT id FROM ledgers WHERE name = 'Capital') AND transaction_type = 'P' AND date BETWEEN '$opening_date' AND '$closing_date' deleted = 0 GROUP BY date_format(date, '%M')";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$capital_withdrawn[$r['catcher']] = $r['capital'];
			}
		}
		$data[8]['B34'] = number_format($capital_withdrawn[1], 2);
		$data[8]['C34'] = number_format($capital_withdrawn[2], 2);
		$data[8]['D34'] = number_format($capital_withdrawn[0], 2);
		$total_capital_withdrawn = $data[8]['B34'] + $data[8]['C34'] + $data[8]['D34'];
		$data[8]['E34'] = number_format($total_capital_withdrawn, 2);
		
		#Bank Charges
		$sql = "SELECT date_format(date, '%c')%3 as catcher, SUM(amount) as bank_charges FROM vouchers WHERE ledger_id = (SELECT id FROM ledgers WHERE name = 'Bank Charges') AND transaction_type = 'P' AND date BETWEEN '$opening_date' AND '$closing_date' deleted = 0 GROUP BY date_format(date, '%M')";
		$result = $this->db->query($sql);
		//die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$bank_charges[$r['catcher']] = $r['bank_charges'];
			}
		}
		$data[8]['B36'] = number_format($bank_charges[1], 2);
		$data[8]['C36'] = number_format($bank_charges[2], 2);
		$data[8]['D36'] = number_format($bank_charges[0], 2);
		$total_bank_charges = $data[8]['B36'] + $data[8]['C36'] + $data[8]['D36'];
		$data[8]['E36'] = number_format($total_bank_charges, 2);
		
		#OTHER RECEIPTS breakdown
		$sql = "SELECT 
		date_format(date, '%c')%3 as catcher, l.name as ledger, sum(amount) as other_receipts 

		FROM vouchers v 
		LEFT JOIN ledgers l ON v.ledger_id = l.id 

		WHERE 
		transaction_type='R' AND 
		date BETWEEN '$opening_date' AND '$closing_date' AND 
		parent_voucher_id = '0' AND 
		account_number = '' AND 
		entry_mode != 'T' AND 
		l.name != 'Capital' AND v.deleted = 0

		GROUP BY date_format(date, '%M'), ledger_id

		ORDER BY date";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			$ledgers = array();
			while($r = mysqli_fetch_assoc($result))
			{
				$ledgers[] = $r['ledger'];
				$other_receipts_breakdown[$r['ledger']][$r['catcher']] = $r['other_receipts'];
			}
			$ledgers[] = "permitfees";
			$other_receipts_breakdown['permitfees'][1] = $other_receipts_permit[1];
			$other_receipts_breakdown['permitfees'][2] = $other_receipts_permit[2];
			$other_receipts_breakdown['permitfees'][0] = $other_receipts_permit[0];
		}
		$ledgers = array_values(array_unique($ledgers));
		$index1_total = $index2_total = $index3_total = $index4_total = 0;
		foreach($ledgers as $k=>$l)
		{
			$index1 = "B" . ($k+21);
			$index2 = "C" . ($k+21);
			$index3 = "D" . ($k+21);
			$index4 = "E" . ($k+21);
			if($other_receipts_breakdown[$l][1] || $other_receipts_breakdown[$l][2] || $other_receipts_breakdown[$l][0])
			{
				$data[8][$index1] = number_format($other_receipts_breakdown[$l][1], 2);
				$data[8][$index2] = number_format($other_receipts_breakdown[$l][2], 2);
				$data[8][$index3] = number_format($other_receipts_breakdown[$l][0], 2);
				$data[8][$index4] = number_format($other_receipts_breakdown[$l][1] + $other_receipts_breakdown[$l][2] + $other_receipts_breakdown[$l][0], 2);
				
				$index1_total += $other_receipts_breakdown[$l][1];
				$index2_total += $other_receipts_breakdown[$l][2];
				$index3_total += $other_receipts_breakdown[$l][0];
				$index4_total += $other_receipts_breakdown[$l][1] + $other_receipts_breakdown[$l][2] + $other_receipts_breakdown[$l][0];
			}
		}
		$data[8]['B31'] = number_format($index1_total+$capital_added[1], 2);
		$data[8]['C31'] = number_format($index2_total+$capital_added[2], 2);
		$data[8]['D31'] = number_format($index3_total+$capital_added[0], 2);
		$data[8]['E31'] = number_format($index4_total+$total_capital_added, 2);
		
		#OTHER PAYMENTS breakdown
		$sql = "SELECT 
		date_format(date, '%c')%3 as catcher, 'dummy_ledger' as ledger, sum(amount) as other_receipts 

		FROM vouchers v 
		LEFT JOIN ledgers l ON v.ledger_id = l.id 

		WHERE 
		transaction_type='P' AND 
		date BETWEEN '$opening_date' AND '$closing_date' AND 
		parent_voucher_id = '0' AND 
		account_number = '' AND 
		entry_mode != 'T' AND 
		l.name != 'Capital' AND
		l.name != 'Bank Charges' AND v.deleted = 0

		GROUP BY date_format(date, '%M')

		ORDER BY date";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			$ledgers = array();
			while($r = mysqli_fetch_assoc($result))
			{
				$ledgers[] = $r['ledger'];
				$other_payments_breakdown[$r['ledger']][$r['catcher']] = $r['other_receipts'];
			}
		}
		$ledgers = array_values(array_unique($ledgers));
		$index1_total = $index2_total = $index3_total = $index4_total = 0;
		foreach($ledgers as $k=>$l)
		{
			$index1 = "B" . ($k+37);
			$index2 = "C" . ($k+37);
			$index3 = "D" . ($k+37);
			$index4 = "E" . ($k+37);
			if($other_payments_breakdown[$l][1] || $other_payments_breakdown[$l][2] || $other_payments_breakdown[$l][0])
			{
				$data[8][$index1] = number_format($other_payments_breakdown[$l][1], 2);
				$data[8][$index2] = number_format($other_payments_breakdown[$l][2], 2);
				$data[8][$index3] = number_format($other_payments_breakdown[$l][0], 2);
				$data[8][$index4] = number_format($other_payments_breakdown[$l][1] + $other_payments_breakdown[$l][2] + $other_payments_breakdown[$l][0], 2);
				
				$index1_total += $other_payments_breakdown[$l][1];
				$index2_total += $other_payments_breakdown[$l][2];
				$index3_total += $other_payments_breakdown[$l][0];
				$index4_total += $other_payments_breakdown[$l][1] + $other_payments_breakdown[$l][2] + $other_payments_breakdown[$l][0];
			}
		}
		$data[8]['B47'] = number_format($index1_total+$capital_withdrawn[1]+$bank_charges[1], 2);
		$data[8]['C47'] = number_format($index2_total+$capital_withdrawn[2]+$bank_charges[2], 2);
		$data[8]['D47'] = number_format($index3_total+$capital_withdrawn[0]+$bank_charges[0], 2);
		$data[8]['E47'] = number_format($index4_total+$total_capital_withdrawn+$total_bank_charges, 2);
		
		
		
		//Same value cells information
		$data[7]['B26'] = number_format($data[0]['B16'], 2, '.', ''); //Month 1 total loan grant(unsecured)
		$data[7]['C26'] = number_format($data[1]['B16'], 2, '.', ''); //Month 2 total loan grant(unsecured)
		$data[7]['D26'] = number_format($data[2]['B16'], 2, '.', ''); //Month 3 total loan grant(unsecured)
		
		$data[6]['B20'] = $data[6]['E20'] = $opening_cash_balance; 
		$data[6]['B21'] = $data[6]['E21'] = $opening_bank_balance; 
		$data[6]['C20'] = $data[6]['B46'] = $sm_opening_cash_balance; 
		$data[6]['C21'] = $data[6]['B47'] = $sm_opening_bank_balance; 
		$data[6]['D20'] = $data[6]['C46'] = $tm_opening_cash_balance; 
		$data[6]['D21'] = $data[6]['C47'] = $tm_opening_bank_balance; 
		$data[6]['E46'] = $data[6]['D46'] = $tm_closing_cash_balance; 
		$data[6]['E47'] = $data[6]['D47'] = $tm_closing_bank_balance; 
		
		$data[6]['B42'] = $other_payments[1]; // Month 1 other payments
		$data[6]['C42'] = $other_payments[2]; // Month 2 other payments
		$data[6]['D42'] = $other_payments[0]; // Month 3 other payments
		
		$data[6]['B33'] = $other_receipts[1] + $other_receipts_permit[1]; // Month 1 other receipts
		$data[6]['C33'] = $other_receipts[2] + $other_receipts_permit[2]; // Month 2 other receipts
		$data[6]['D33'] = $other_receipts[0] + $other_receipts_permit[0]; // Month 3 other receipts
		
		$data[6]['B4'] = $quarter." QUARTER";
		$data[6]['B18'] = $data[0]['B4'];
		$data[6]['C18'] = $data[1]['B4'];
		$data[6]['D18'] = $data[2]['B4'];
		
		#Subtotals
		$data[6]['B28'] = $data[6]['B26'] + $data[6]['B27'];
		$data[6]['C28'] = $data[6]['C26'] + $data[6]['C27'];
		$data[6]['D28'] = $data[6]['D26'] + $data[6]['D27'];
		$data[7]['B33'] = $data[7]['B31'] + $data[7]['B32'];
		$data[7]['C33'] = $data[7]['C31'] + $data[7]['C32'];
		$data[7]['D33'] = $data[7]['D31'] + $data[7]['D32'];
		
		$data[6]['B32'] = $data[6]['B30'] + $data[6]['B31'];
		$data[6]['C32'] = $data[6]['C30'] + $data[6]['C31'];
		$data[6]['D32'] = $data[6]['D30'] + $data[6]['D31'];
		
		$data[6]['B34'] = $data[6]['B28'] + $data[6]['B32'] + $data[6]['B33'];
		$data[6]['C34'] = $data[6]['C28'] + $data[6]['C32'] + $data[6]['C33'];
		$data[6]['D34'] = $data[6]['D28'] + $data[6]['D32'] + $data[6]['D33'];
		
		$data[6]['B22'] = $data[6]['E22'] = $data[6]['B20'] + $data[6]['B21'];
		$data[6]['C22'] = $data[6]['C20'] + $data[6]['C21'];
		$data[6]['D22'] = $data[6]['D20'] + $data[6]['D21'];
		
		$data[6]['B41'] = $data[6]['B39'] + $data[6]['B40'];
		$data[6]['C41'] = $data[6]['C39'] + $data[6]['C40'];
		$data[6]['D41'] = $data[6]['D39'] + $data[6]['D40'];
		$data[7]['B27'] = $data[7]['B25'] + $data[7]['B26'];
		$data[7]['C27'] = $data[7]['C25'] + $data[7]['C26'];
		$data[7]['D27'] = $data[7]['D25'] + $data[7]['D26'];
		
		$data[7]['B28'] = $data[7]['B22'] + $data[7]['B27'];
		$data[7]['C28'] = $data[7]['C22'] + $data[7]['C27'];
		$data[7]['D28'] = $data[7]['D22'] + $data[7]['D27'];
		
		$data[6]['B35'] = $data[6]['B22'] + $data[6]['B34'];
		$data[6]['C35'] = $data[6]['C22'] + $data[6]['C34'];
		$data[6]['D35'] = $data[6]['D22'] + $data[6]['D34'];
		
		$data[6]['B43'] = $data[6]['B41'] + $data[6]['B42'];
		$data[6]['C43'] = $data[6]['C41'] + $data[6]['C42'];
		$data[6]['D43'] = $data[6]['D41'] + $data[6]['D42'];
		
		$data[6]['E26'] = $data[6]['B26'] + $data[6]['C26'] + $data[6]['D26'];
		$data[6]['E27'] = $data[6]['B27'] + $data[6]['C27'] + $data[6]['D27'];
		$data[6]['E28'] = $data[6]['B28'] + $data[6]['C28'] + $data[6]['D28'];
		
		$data[6]['E30'] = $data[6]['B30'] + $data[6]['C30'] + $data[6]['D30'];
		$data[6]['E31'] = $data[6]['B31'] + $data[6]['C31'] + $data[6]['D31'];
		$data[6]['E32'] = $data[6]['B32'] + $data[6]['C32'] + $data[6]['D32'];
		$data[6]['E33'] = $data[6]['B33'] + $data[6]['C33'] + $data[6]['D33'];
		$data[6]['E34'] = $data[6]['B34'] + $data[6]['C34'] + $data[6]['D34'];
		$data[6]['E35'] = $data[6]['B35'] + $data[6]['C35'] + $data[6]['D35'];
		
		$data[6]['E39'] = $data[6]['B39'] + $data[6]['C39'] + $data[6]['D39'];
		$data[6]['E40'] = $data[6]['B40'] + $data[6]['C40'] + $data[6]['D40'];
		$data[6]['E41'] = $data[6]['B41'] + $data[6]['C41'] + $data[6]['D41'];
		$data[6]['E42'] = $data[6]['B42'] + $data[6]['C42'] + $data[6]['D42'];
		$data[6]['E43'] = $data[6]['B43'] + $data[6]['C43'] + $data[6]['D43'];
		
		$data[7]['E20'] = $data[7]['B20'] + $data[7]['C20'] + $data[7]['D20'];
		$data[7]['E21'] = $data[7]['B21'] + $data[7]['C21'] + $data[7]['D21'];
		$data[7]['E22'] = $data[7]['B22'] + $data[7]['C22'] + $data[7]['D22'];
		$data[7]['E25'] = $data[7]['B25'] + $data[7]['C25'] + $data[7]['D25'];
		$data[7]['E26'] = $data[7]['B26'] + $data[7]['C26'] + $data[7]['D26'];
		$data[7]['E27'] = $data[7]['B27'] + $data[7]['C27'] + $data[7]['D27'];
		$data[7]['E28'] = $data[7]['B28'] + $data[7]['C28'] + $data[7]['D28'];
		$data[7]['E31'] = $data[7]['B31'] + $data[7]['C31'] + $data[7]['D31'];
		$data[7]['E32'] = $data[7]['B32'] + $data[7]['C32'] + $data[7]['D32'];
		$data[7]['E33'] = $data[7]['B33'] + $data[7]['C33'] + $data[7]['D33'];
		
		$data[7]['B36'] = $data[7]['C20'] = $data[7]['B20'] + $data[7]['B25'] - $data[7]['B31'];
		$data[7]['B37'] = $data[7]['C21'] = $data[7]['B21'] + $data[7]['B26'] - $data[7]['B32'];
		$data[7]['B38'] = $data[7]['C22'] = $data[7]['B22'] + $data[7]['B27'] - $data[7]['B33'];
		$data[7]['C36'] = $data[7]['D20'] = $data[7]['C20'] + $data[7]['C25'] - $data[7]['C31'];
		$data[7]['C37'] = $data[7]['D21'] = $data[7]['C21'] + $data[7]['C26'] - $data[7]['C32'];
		$data[7]['C38'] = $data[7]['D22'] = $data[7]['C22'] + $data[7]['C27'] - $data[7]['C33'];
		$data[7]['D36'] = $data[7]['E36'] = $data[7]['D20'] + $data[7]['D25'] - $data[7]['D31'];
		$data[7]['D37'] = $data[7]['E37'] = $data[7]['D21'] + $data[7]['D26'] - $data[7]['D32'];
		$data[7]['D38'] = $data[7]['E38'] = $data[7]['D22'] + $data[7]['D27'] - $data[7]['D33'];
		
		#Totals
		$data[6]['B48'] = number_format($data[6]['B22'] + $data[6]['B28'] + $data[6]['B32'] + $data[6]['B33'] - $data[6]['B43'], 2);
		$data[6]['C48'] = number_format($data[6]['C22'] + $data[6]['C28'] + $data[6]['C32'] + $data[6]['C33'] - $data[6]['C43'], 2);
		$data[6]['D48'] = number_format($data[6]['D22'] + $data[6]['D28'] + $data[6]['D32'] + $data[6]['D33'] - $data[6]['D43'], 2);
		$data[6]['E48'] = number_format($data[6]['E22'] + $data[6]['E28'] + $data[6]['E32'] + $data[6]['E33'] - $data[6]['E43'], 2);
		
		//Finally - Replace cell values of all sheets in the excel file.
		foreach($data as $key=>$value)
		{
			$excel->setActiveSheetIndex($key);
			$worksheet = $excel->getActiveSheet();
			foreach($value as $k=>$v)
			{
				$worksheet->setCellValue($k, $v);
			}
		}
		
		//Cell Styling
		for($s = 0; $s < 9; $s++)
		{
			$excel->setActiveSheetIndex($s);
			$worksheet = $excel->getActiveSheet();
			
			if($s <= 5)
			{
				$last_table_row = $data[$s]['B15']+18;
				if($s <= 2)
				{
					$last_table_column = "T";
				}
				else
				{
					$last_table_column = "W";
				}
				
				$worksheet->getStyle("B3:B16")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
				//Black BG
				$worksheet->getStyle('A3:A16')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$worksheet->getStyle('A3:A16')->getFill()->getStartColor()->setARGB('FF000000');
			}
			else if($s == 6)
			{
				$last_table_row = 48;
				$last_table_column = "E";
				
				$worksheet->getStyle("B3:B14")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
				//Black BG
				$worksheet->getStyle('A3:A14')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$worksheet->getStyle('A3:A14')->getFill()->getStartColor()->setARGB('FF000000');
			}
			else if($s == 7)
			{
				$last_table_row = 38;
				$last_table_column = "E";
				
				$worksheet->getStyle("B3:B14")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
				//Black BG
				$worksheet->getStyle('A3:A14')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$worksheet->getStyle('A3:A14')->getFill()->getStartColor()->setARGB('FF000000');
			}
			else if($s == 8)
			{
				$last_table_row = 47;
				$last_table_column = "E";
				
				$worksheet->getStyle("B3:B14")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
				//Black BG
				$worksheet->getStyle('A3:A14')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$worksheet->getStyle('A3:A14')->getFill()->getStartColor()->setARGB('FF000000');
			}
			
			//Defaults
			$worksheet->getDefaultColumnDimension()->setWidth(28);
			$worksheet->getDefaultRowDimension()->setRowHeight(16);
			$worksheet->getDefaultStyle()->getFont()->setSize(12);
			
			//Specifics
			$worksheet->mergeCells("A1:C1");
			$worksheet->mergeCells("A2:C2");
			$worksheet->getStyle("A1")->getFont()->setSize(14)->setBold(true);
			
			$worksheet->getStyle("A18:$last_table_column$last_table_row")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
			
			//Thead
			$worksheet->getStyle("A18:{$last_table_column}18")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
			$worksheet->getStyle("A18:{$last_table_column}18")->getFill()->getStartColor()->setARGB('FF33cccc');
			$worksheet->getStyle('A3:A16')->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_WHITE);
			$worksheet->getRowDimension("18")->setRowHeight(60);
			
			//Alignment for table
			$worksheet->getStyle("A18:$last_table_column$last_table_row")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
			$worksheet->getStyle("A18:{$last_table_column}18")->getFont()->setSize('11')->setBold(true)->getColor()->setARGB("FFFFFFFF");
			
			//Background for table cells
			for($i = 19; $i <= $last_table_row; $i=$i+2)
			{
				$worksheet->getStyle("A$i:$last_table_column$i")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$worksheet->getStyle("A$i:$last_table_column$i")->getFill()->getStartColor()->setARGB('FF99ccff');
			}
			for($i = 20; $i <= $last_table_row; $i=$i+2)
			{
				$worksheet->getStyle("A$i:$last_table_column$i")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$worksheet->getStyle("A$i:$last_table_column$i")->getFill()->getStartColor()->setARGB('FFccffff');
			}
			
			if($s == 6)
			{
				$worksheet->mergeCells("A19:E19")->mergeCells("A23:E23")->mergeCells("A24:E24")->mergeCells("A25:E25")->mergeCells("A29:E29")->mergeCells("A36:E36")->mergeCells("A37:E37")->mergeCells("A38:E38")->mergeCells("A44:E44")->mergeCells("A45:E45");
				
				$worksheet->getStyle("A19:A48")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				
				$worksheet->getStyle("A19")->getFont()->setBold(true);
				$worksheet->getStyle("A19")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A23")->getFont()->setBold(true);
				$worksheet->getStyle("A23")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A24")->getFont()->setBold(true);
				$worksheet->getStyle("A24")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A25")->getFont()->setBold(true);
				$worksheet->getStyle("A25")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A29")->getFont()->setBold(true);
				$worksheet->getStyle("A29")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A36")->getFont()->setBold(true);
				$worksheet->getStyle("A36")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A37")->getFont()->setBold(true);
				$worksheet->getStyle("A37")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A38")->getFont()->setBold(true);
				$worksheet->getStyle("A38")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A44")->getFont()->setBold(true);
				$worksheet->getStyle("A44")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A45")->getFont()->setBold(true);
				$worksheet->getStyle("A45")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A48")->getFont()->setBold(true);
				$worksheet->getStyle("A48")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				
				$worksheet->getStyle("A28")->getFont()->setBold(true);
				$worksheet->getStyle("A32")->getFont()->setBold(true);
				$worksheet->getStyle("A34")->getFont()->setBold(true);
				$worksheet->getStyle("A35")->getFont()->setBold(true);
				$worksheet->getStyle("A41")->getFont()->setBold(true);
				$worksheet->getStyle("A43")->getFont()->setBold(true);
				
				$worksheet->getColumnDimension("C")->setWidth(35);
				$worksheet->getColumnDimension("C")->setWidth(16);
				$worksheet->getColumnDimension("D")->setWidth(16);
				$worksheet->getColumnDimension("E")->setWidth(22);
				
			}
			else if($s == 7)
			{
				$worksheet->getStyle("A19:A38")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				
				$worksheet->mergeCells("A19:E19")->mergeCells("A23:E23")->mergeCells("A24:E24")->mergeCells("A29:E29")->mergeCells("A30:E30")->mergeCells("A34:E34")->mergeCells("A35:E35");
				$worksheet->getStyle("A19")->getFont()->setBold(true);
				$worksheet->getStyle("A19")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A23")->getFont()->setBold(true);
				$worksheet->getStyle("A23")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A24")->getFont()->setBold(true);
				$worksheet->getStyle("A24")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A29")->getFont()->setBold(true);
				$worksheet->getStyle("A29")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A30")->getFont()->setBold(true);
				$worksheet->getStyle("A30")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A34")->getFont()->setBold(true);
				$worksheet->getStyle("A34")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A35")->getFont()->setBold(true);
				$worksheet->getStyle("A35")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A22")->getFont()->setBold(true);
				$worksheet->getStyle("A22")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A27")->getFont()->setBold(true);
				$worksheet->getStyle("A27")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A28")->getFont()->setBold(true);
				$worksheet->getStyle("A28")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A38")->getFont()->setBold(true);
				$worksheet->getStyle("A38")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				
				$worksheet->getColumnDimension("C")->setWidth(35);
				$worksheet->getColumnDimension("C")->setWidth(16);
				$worksheet->getColumnDimension("D")->setWidth(16);
				$worksheet->getColumnDimension("E")->setWidth(22);
			}
			else if($s == 8)
			{
				$worksheet->mergeCells("A19:E19")->mergeCells("A32:E32")->mergeCells("A33:E33");
				$worksheet->getStyle("A19")->getFont()->setBold(true);
				$worksheet->getStyle("A31")->getFont()->setBold(true);
				$worksheet->getStyle("A33")->getFont()->setBold(true);
				$worksheet->getStyle("A47")->getFont()->setBold(true);
				$worksheet->getStyle("A19:A47")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				
				$worksheet->mergeCells("A21:A30");
				$worksheet->mergeCells("A37:A46");
				
				$worksheet->getColumnDimension("C")->setWidth(35);
				$worksheet->getColumnDimension("C")->setWidth(16);
				$worksheet->getColumnDimension("D")->setWidth(16);
				$worksheet->getColumnDimension("E")->setWidth(22);
			}
			
		}
		
		$excel->setActiveSheetIndex(0);
		
		//Write the new ML statement Excel file.
		$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$write_path = "$folder/mlstatement".time().".xls";
		$writer->save($write_path);
		
		$file = $write_path;
		
		if (file_exists($file)) {
			header('Content-Description: File Transfer');
			header('Content-Type: application/octet-stream');
			header('Content-Disposition: attachment; filename='.basename($file));
			header('Content-Transfer-Encoding: binary');
			header('Expires: 0');
			header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
			header('Pragma: public');
			header('Content-Length: ' . filesize($file));
			ob_clean();
			flush();
			readfile($file);
			exit;
		}
		else
		{
			die("The ML Statement: $file doesn't exist");
		}
		
		return $write_path;
	}
	
	function loan_summary()
	{
		$application_id = $_GET['application_id'];
		$date = $_GET['date'];
		$date = iso_date($date, get_option('date_input_format' , '%d-%m-%Y'));
		
		$sql = "
		SELECT b.name as borrower, b1.name as surety, d.amount, d.date, d.last_payment_date as maturity_date, d.amount - (SELECT SUM(principal) FROM repayments WHERE application_id = ap.id AND deleted = 0) as os_principal, a.name as agent
		
		FROM applications ap 
		LEFT JOIN agents a ON a.vt_user_id = ap.vt_user_id 
		LEFT JOIN disbursements d ON ap.id = d.application_id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		LEFT JOIN borrowers b1 ON ap.new_surety_id = b1.id 
		
		WHERE ap.id = '$application_id'
		";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) == 1)
		{
			$r = mysqli_fetch_assoc($result);
			
			$r['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			$r['maturity_date'] = showdate($r['maturity_date'], get_option('date_display_format' , '%d-%b-%Y'));;
			
			$string = "
				<div id=\"loan_summary\">
					<h4>Loan Summary</h4><br />
					<table class='normal'>
						<tr>
							<td>Agent</td>
							<td>{$r['agent']}</td>
						</tr>
						<tr>
							<td>Customer</td>
							<td>{$r['borrower']}</td>
						</tr>
						<tr>
							<td>Surety</td>
							<td>{$r['surety']}</td>
						</tr>
						<tr>
							<td>Loan Amount</td>
							<td>{$r['amount']}</td>
						</tr>
						<tr>
							<td>Loan Date</td>
							<td>{$r['date']}</td>
						</tr>
						<tr>
							<td>Maturity Date</td>
							<td>{$r['maturity_date']}</td>
						</tr>
						<tr>
							<td>OS Principal on Date</td>
							<td id='os_principal'></td>
						</tr>
						<tr>
							<td>OS Interest as on Date</td>
							<td id='os_interest'></td>
						</tr>
						<tr>
							<td>Total OS Principal</td>
							<td id = \"total_os_principal\">{$r['os_principal']}</td>
						</tr>
						<tr>
							<td>Total OS Interest</td>
							<td>{$r['os_interest']}</td>
						</tr>
					</table>
				</div>
				";
		}
		die($string);
	}
	
	function do_before_delete($id)
	{
		$account_number = $this->db->get_first("SELECT account_number FROM applications WHERE id = '$id'");
		if($account_number)
		{
			// if(!$this->db->query("DELETE FROM vouchers WHERE account_number = '$account_number' AND pay_type != 'O'"))
			if(!$this->db->query("UPDATE vouchers SET deleted = 1 WHERE account_number = '$account_number' AND pay_type != 'O'"))
			{
				flash_message("error", "Failed to delete vouchers for $account_number");
			}
		}
	}
	
	function af_patch_123()
	{
		//$this->db->query("DELETE FROM vouchers WHERE id > 45876");
		//$this->db->query("DELETE FROM repayments WHERE id > 14792");
		
		$result = $this->db->query("SELECT d.date, d.account_number, d.application_id, d.id as disbursement_id, d.acceptance_fee, ap.id as application, ap.borrower_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE d.acceptance_fee > 0 AND d.date = '2011-11-14' ORDER BY date DESC");
		while($r = mysqli_fetch_assoc($result))
		{
			$account_number = $r['account_number'];
			if(!$this->db->get_first("SELECT id FROM vouchers WHERE account_number = '$account_number' AND ledger_id = '130' AND deleted = 0"))
			{
				$acceptance_fee = $r['acceptance_fee'];
				$permit_fee_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE name='PermitFees'");
				$borrower1_id = $r['borrower_id'];
				$disbursement1_id = $r['disbursement_id'];
				$application1_id = $r['application_id'];
				$date = '2011-11-14';
				$acceptance_fee = $r['acceptance_fee'];
			
				#Generate voucher number for auto cash repayment of acceptance fee
				$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE name ='Cash Book'")+1;
				$book_id = $this->db->get_first("SELECT id FROM books WHERE name ='Cash Book'");
				$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id ='$book_id'");
				$borrower1_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE borrower_id = '$borrower1_id'");
			
				#Create repayment
				$sql = "INSERT INTO repayments
				(disbursement_id, application_id, account_number, date, voucher_number, payer_type_id, amount, acceptance_fee, permit_fee, transaction_number, remarks, principal, receipt_number, outstanding_principal, payment_type_id, book_id) VALUES
				('$disbursement1_id', '$application1_id', '$account_number', '$date', '$voucher_number', '1', '$acceptance_fee', '$acceptance_fee', '$acceptance_fee', '', 'Acceptance Fee', '', '', '', '1', '$book_id')";
				if(!$this->db->query($sql))
				{
					flash_message("error", $this->db->error_message()." - ".$sql);
					$db_error = true;
				
					#Rollback
					$this->db->rollback();
				}
				else
				{
					$auto_repayment_id = $this->db->get_last_insert_id();
				}
			
				#Create voucher for acceptance fee - borrower pays cash book
				$sql = "
				INSERT INTO vouchers
				(date, voucher_number, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, entry_mode) 
				VALUES('$date', '$voucher_number', 'R', 'R', '$auto_repayment_id', '$acceptance_fee', '$borrower1_id', '$account_number', '1', '$borrower1_ledger_id', '$book_ledger_id', '$book_id', '')";
				echo $sql."<br />";
				if(!$this->db->query($sql))
				{
					flash_message("error", "Failed to record Late Interest 1st entry in entries table - $sql");
					$db_error = true;
				
					#Rollback
					$this->db->rollback();
				}
			
				#Create duo reverse entries for permit fee nominal account
				$sql = "
				INSERT INTO vouchers
				(date, voucher_number, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, entry_mode) 
				VALUES('$date', '$voucher_number', 'R', 'R', '$auto_repayment_id', '$acceptance_fee', '$borrower1_id', '$account_number', '1', '$permit_fee_ledger_id', '$borrower1_ledger_id', '$book_id', 'M')";
				if(!$this->db->query($sql))
				{
					flash_message("error", "Failed to record Late Interest fee 2nd entry in entries table - $sql");
					$db_error = true;
				
					#Rollback
					$this->db->rollback();
				}
			
				#Create duo reverse entries for permit fee nominal account
				$sql = "
				INSERT INTO vouchers
				(date, voucher_number, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, entry_mode) 
				VALUES('$date', '$voucher_number', 'P', 'R', '$auto_repayment_id', '$acceptance_fee', '$borrower1_id', '$account_number', '1', '$borrower1_ledger_id', '$permit_fee_ledger_id', '$book_id', 'M')";
				if(!$this->db->query($sql))
				{
					flash_message("error", "Failed to record Late Interest fee 2nd entry in entries table - $sql");
					$db_error = true;
				
					#Rollback
					$this->db->rollback();
				}
				
				#Increment MaxNo of cash book after acceptance fee entry.
				$sql = "UPDATE books SET MaxNo = MaxNo+1 WHERE name ='Cash Book'";
				if(!$this->db->query($sql))
				{
					flash_message("error", "Failed to update Max Number of Second Book after 1st voucher entry");
					$db_error = true;

					#Rollback
					$this->db->rollback();
				}
			}
		}
	}
	
	function ledger_patch_123()
	{
		$result = $this->db->query("SELECT * FROM borrowers WHERE ledger_id = ''");
		while($r = mysqli_fetch_assoc($result))
		{
			$id = $r['id'];
			$name = $r['name'];
			
			$this->db->query("INSERT INTO ledgers(name, ledger_type_id, borrower_id) VALUES('$name', '1', '$id')");
			$borrower1_ledger_id = $this->db->get_last_insert_id();
			echo $borrower1_ledger_id."<br />";
			$this->db->query("UPDATE borrowers SET ledger_id = '$borrower1_ledger_id' WHERE id = '$id'");
		}
	}
}
//End
