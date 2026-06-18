<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	application Module
	
*/
class application_2015 extends form
{
	function __construct()
	{
		parent::form('applications');
		
		load_helper("loan");

		define('AJAX', false);
		$this->set_config('disable_add' , 1);
		
		$this->set_smart_search_fields($smart_search);
		
		//$this->context_menu['edit_foreign'] = array('label' => 'Edit in Complex Form 2', 'link' => 'application1/edit/?id={id}');
		$this->context_menu['approve'] = array('label' => 'Approve', 'link' => 'application/approve/{id}');
		$this->context_menu['print_pdf'] = array('label' => 'Print', 'link' => 'application/print_pdf/{id}');
		$this->context_menu['approve_print'] = array('label' => 'Approve and Print', 'link' => 'application/approve_print/{id}');
		//$this->context_menu['submit_to_mlas'] = array('label' => 'Submit to MLAS', 'link' => 'application/submit_to_mlas/{id}');
		
		#Disbursement context menu options
		$this->context_menu['print_all'] = array('label' => 'Print All Docs', 'link' => 'disbursement_june/print_all/{did}');
		$this->context_menu['print_contract_note'] = array('label' => 'Print Contract Note', 'link' => 'disbursement_june/print_pdf/{did}');
		$this->context_menu['print_payment_voucher'] = array('label' => 'Print Payment Voucher', 'link' => 'disbursement_june/print_payment_voucher/{did}');
		$this->context_menu['print_payment_schedule'] = array('label' => 'Print Repayment Schedule', 'link' => 'disbursement_june/print_payment_schedule/{did}');
		if($this->access->get_permission("consolidate", "loan"))
		{
			$this->context_menu['consolidate'] = array('label' => 'Consolidate', 'link' => 'consolidate/loan?application_id={application_id}');
		}
		
		$roles = session_get('role_label');
		if(strpos($roles, "admin") !== false || strpos($roles, "Clerk") !== false || session_get('username') == "root")
		{
			$this->bulk_action['assign_agent'] = array(
				'label' => 'Assign agent' ,
				'form' => array(
					'agent_id' => array(
						'type'=>'dropdown', 
						'dropdowndata'=>array('', 'agents', 'id', 'name', 'name'),
						'buttons' => array(), 
					),
				)
			);
			$this->bulk_action['submit_to_mlas'] = array(
				'label' => 'Submit to MLAS' ,
			);
		}
		
		
		$view_fields = array( 
							'date' => array('class' => 'auto', 'type'=>'date'), 
							'account_number' => array('class' => 'auto', 'label' => 'ACCOUNT', 'link' => 'application_june/detailed_view/{id}'), 
							'uid' => array('class' => 'auto', 'label' => "ID No."), 
							'borrower' => array('link' => 'borrower/detailed_view/{borrower_id}'), 
							'loan_status' => array('class' => 'auto', 'distinction' => 'true'),
							'amount' => array('class' => 'auto', 'type'=>'currency'), 
							'owner' => array('class' => 'auto', 'distinction' => 'true'), 
							'mlas_submission' => array('class'=>'auto', 'type' => 'boolean'), 
							);
		$this->set_view_fields($view_fields);

		$view_fields_a = array(
								'surety', 
								'purpose', 
								'loan_type', 
								'agent', 
								'payment_frequency', 
								);
		$this->set_view_fields_a($view_fields_a);
		
		$this->view_code = array(
								'select' => array(
												'a.*',
												'borrower' => 'b.name',
												'borrower_id' => 'b.id',
												'uid' => 'b.uid',
												'surety' => 's.name', 
												'loan_status' => 'ls.name',
												'loan_type' => 'lt.name',  
												'owner' => "CONCAT(vu.first_name, ' ', vu.last_name)", 
												'account_number' => "d.account_number", 
												'purpose' => "lp.name", 
												'agent' => 'ag.name', 
												'payment_frequency' => 'tf.name', 
												'did' => 'd.id', 
												) ,
									
								'from' => "applications a ",
								'master' => 'a', 
								'join' => array(
									'borrowers b ON b.id = a.borrower_id', 
									'borrowers s ON s.id = a.new_surety_id', 
									'loan_statuses ls ON ls.id = a.loan_status_id', 
									'loan_types lt ON lt.id = a.loan_type_id', 
									'loan_purposes lp ON lp.id = a.loan_purpose_id', 
									'vt_users vu ON a.vt_user_id = vu.id',
									'vt_users pu ON vu.parent_id = pu.id',  
									'agents ag ON vu.id = ag.vt_user_id', 
									'disbursements d ON d.application_id = a.id', 
									'time_frequencies tf ON d.payment_frequency_id = tf.id', 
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
			'disbursement_june' => 'application_id', 
			'payment_schedule' => 'application_id', 
			'repayment' => 'application_id',
			'follow_up' => 'application_id',  
			);
			
		if(session_get('username') != "superadmin" && session_get('username')) $this->enable_ro('vt_user_id');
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
			"corporate_borrower" => array('table' => 'borrowers', 'count' => 2),  
			"surety" => array('table' => 'borrowers', 'count' => 2), 
			"application" => array('table' => 'applications', 'count' => 1), 
			"disbursement" => array('table' => 'disbursements', 'count' => 1), 
			"loan_plan" => array('table' => 'loan_plans', 'count' => 1), 
			"payment_schedule" => array('table' => array('payment_schedule', 'corporate_borrower'), 'count' => 1), 
		);
		
		/* Processing Submission */
		if($this->form_submitted() || P('source') == "giveloan")
		{
			//die(var_dump($_POST));
			#DB Insert
			if(!$this->custom_validate())	
			{
				#Some on the fly auto variables like creator_id and application_amount to be saved in applications table
				$application_owner = session_get('uid');
				if(implode(", ", session_get('roles')) == "Sub Agent" || implode(", ", session_get('roles')) == "Sub Agent 2" || implode(", ", session_get('roles')) == "Sub Agent 3")
				{
					$application_owner = $this->db->get_first("SELECT parent_id FROM vt_users WHERE id = '$application_owner'");
				}
				$_POST['application1_vt_user_id'] = $_POST['disbursement1_vt_user_id'] = $application_owner;
				$_POST['application1_amount'] = $_POST['disbursement1_amount'];
				$_POST['application1_loan_status_date'] = $_POST['application1_date'];
				$_POST['application1_loan_status_id'] = "1";
				
				$_POST['disbursement1_account_number_prefix'] = get_option('account_number_prefix');
				$_POST['disbursement1_account_number_suffix'] = get_option('account_number_suffix');
				
				/*Deprecated on 27062015 since acceptance fee repayments are not created
				if(get_option('auto_receipt_numbering'))
				{
					$number = $this->db->get_first("SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` op WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` op WHERE name = 'receipt_number_suffix'), ''), '') FROM repayments WHERE book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) ORDER BY id DESC LIMIT 1") + 1;
					$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
					$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");
					
					while($this->db->get_first("SELECT id FROM repayments WHERE receipt_number = '$receipt_number'"))
					{
						$number++;
						$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
						$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");
					}
				}
				*/
				
				#TRANSACTION SHOULD START HERE
				$this->db->query("SET autocommit=0;");
				$this->db->query("LOCK TABLES applications WRITE, disbursements WRITE, loan_plans WRITE, borrowers WRITE, payment_schedule WRITE, vouchers WRITE, books WRITE, ledgers WRITE, repayments WRITE, borrowers_corporate WRITE, co_borrowers WRITE, co_sureties WRITE, agents WRITE, disbursement_contact_details WRITE;");
				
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
									$insert_fields = array('borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'blk', 'level', 'unit', 'street', 'building', 'pincode', 'company', 'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 'nok_name', 'nok_contact', 'nok_relation', 'remarks', 'sms_subscription', 'image', 'borrower_remarks', 
										'bank_account_number', 'giro_bank', 'giro_branch'
										);
									#Insert values for borrowers
									$update_values = array();
									foreach($insert_fields as $f)
									{
										if($f == "sms_subscription") $v = $insert_values[] = "1";
										else if($f == 'dob') $v = $insert_values[] = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y') );
										else if($f == "borrower_type_id") $v = $insert_values[] = "1";
										else $v = $insert_values[] = $this->db->mres(P($prefix.$f));
										
										if($f == "sms_subscription" || ($f == "image" && !P($prefix.$f)))
										{
											// do nothing
										}
										else 
										{
											$update_values[] = $f." = '$v'";
										}
									}
									$insert_fields = implode(", ", $insert_fields);
									$insert_values = "'".implode("', '", $insert_values)."'";
									$update_values = implode(", ", $update_values);
									
									$sql = "INSERT INTO $table($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
									//flash_message("info", $sql);
								}
								else if($controller == "corporate_borrower")
								{
									$insert_fields = array('borrower_type_id', 'name', 'address1', 'country_id', 'uid', 'hand_phone', 'work_phone', 'identification_type_id', 'pincode', 'annual_income');
									#Insert values for borrowers
									$update_values = array();
									foreach($insert_fields as $f)
									{
										if($f == 'name') $v = $insert_values[] = $this->db->mres(P($prefix."company_name"));
										else if($f == 'borrower_type_id') $v = $insert_values[] = "2";
										else if($f == 'address1') $v = $insert_values[] = $this->db->mres(P($prefix."incorporation_address"));
										else $v = $insert_values[] = $this->db->mres(P($prefix.$f));
										
										$update_values[] = $f." = '$v'";
									}
									$insert_fields = implode(", ", $insert_fields);
									$insert_values = "'".implode("', '", $insert_values)."'";
									$update_values = implode(", ", $update_values);
									
									$sql = "INSERT INTO $table($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
									//flash_message("info", $sql);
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
										else if ($f == 'borrower_id')
										{
											//die($corporate_borrower1_id);
											$insert_values[] = $corporate_borrower1_id ? $corporate_borrower1_id : $borrower1_id;
										}
										else if ($f == 'new_surety_id') $insert_values[] = $surety1_id;
										else $insert_values[] = $this->db->mres(P($prefix.$f));
									}
					
									$insert_fields = implode(", ", $insert_fields);
									$insert_values = "'".implode("', '", $insert_values)."'";
									
									$sql = "INSERT INTO $table($insert_fields) VALUES($insert_values)";
									//flash_message("info", $sql);
								}
								#Storing Disbursements
								else if($controller == "disbursement")
								{
									$disbursement1_amount = P('disbursement1_amount');
									$insert_fields = array('application_id', 'amount', 'date', 'book_id', 'book_id1', 'payment_type_id', 'payment_type_id1', 'transaction_number', 'book_amount', 'book_amount1', 'language_code', 'installment_count', 'payment_frequency_id', 'first_payment_date', 'second_payment_date', 'acceptance_fee', 'late_repayment_fee', 'legal_fee', 'renewal_fee', 'contract_variation_fee', 'cheque_dishonour_fee', 'termination_fee', 'late_fee', 'status', 'eir', 'irr', 'Remarks', 'account_number_prefix', 'account_number_suffix', 'borrower_annual_income', 'security_details', 'un_search_remarks', 'un_search_datetime', 'borrower_bank_account_number', 'giro_bank', 'giro_branch', 'giro_account_number');
									
									$insert_values = array();
									foreach($insert_fields as $f)
									{
										if($f == "borrower_annual_income")
										{
											if(P('borrower1_uid'))
												$insert_values[] = $this->db->mres(P('borrower1_annual_income'));
											else if(P('corporate_borrower1_uid'))
												$insert_values[] = $this->db->mres(P('corporate_borrower1_annual_income'));
										}
										else if($f == "borrower_bank_account_number" && P('borrower1_uid'))
											$insert_values[] = $this->db->mres(P('borrower1_bank_account_number'));
										else if($f == "giro_bank" && P('borrower1_uid'))
											$insert_values[] = $this->db->mres(P('borrower1_giro_bank'));
										else if($f == "giro_branch" && P('borrower1_uid'))
											$insert_values[] = $this->db->mres(P('borrower1_giro_branch'));
										else if($f == "giro_account_number" && P('borrower1_uid'))
											$insert_values[] = $this->db->mres(P('disbursement1_giro_account_number'));

										else if($f == 'date' || $f == 'first_payment_date' || $f == 'second_payment_date')
										{
											if($f == "date")
											{
												$insert_values[] = $disbursement_date = iso_date(P("application1_".$f), get_option('date_input_format' , '%d-%m-%Y'));
											}
											else
											{
												$insert_values[] = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y'));
											}
										}
										else if($f == 'application_id') $insert_values[] = $application1_id;
										else if($f == 'book_id1') $insert_values[] = $this->db->mres(P('disbursement1_book_id1'));
										else if($f == 'payment_type_id1') $insert_values[] = $this->db->mres(P('disbursement1_payment_type_id1'));
										else if($f == 'book_amount1') $insert_values[] = $this->db->mres(P('disbursement1_book_amount1'));
										else if($f == 'status') $insert_values[] = '0';
										else $insert_values[] = $this->db->mres(P($prefix.$f));
									}
					
									$insert_fields = implode(", ", $insert_fields);
									$insert_values = "'".implode("', '", $insert_values)."'";
									
									$sql = "INSERT INTO $table($insert_fields) VALUES($insert_values)";
									//flash_message("info", $sql);
								}
								#Storing Loan Plan data into disbursements - UPDATE QUERY
								else if($controller == "loan_plan")
								{
									$insert_fields = array('interest_rate', 'late_interest_rate', 'interest_frequency_id', 'interest_calculation_method_id', 'acceptance_fee_percent', 'late_repayment_fee_percent', 'legal_fee_percent', 'renewal_fee_percent', 'contract_variation_fee_percent', 'cheque_dishonour_fee_percent', 'termination_fee_percent', 'late_fee_percent');
									
									$update_values = array();
									foreach($insert_fields as $f)
									{
										$update_values[] = $f." = '".$this->db->mres(P($prefix.$f))."'";
									}
					
									$update_values = implode(", ", $update_values);
									
									$sql = "UPDATE disbursements SET $update_values WHERE id = '$disbursement1_id'";
									//echo $sql."<br />";
								}
								#Storing Payment schedule only if it is NON-REST Loan
								else if($controller == "payment_schedule" AND P('loan_plan1_interest_calculation_method_id') != "2")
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
									if($table != "loan_plans")
									{
										if($table != "borrowers")
										{
											$$last_id_string = $this->db->get_last_insert_id();
										}
										else
										{
											if($controller == "corporate_borrower") $borrower_type_id_check = "2";
											else $borrower_type_id_check = "1";
											$$last_id_string = $this->db->get_first("SELECT id FROM $table WHERE uid = '".$this->db->mres(P($prefix."uid"))."' AND borrower_type_id = '$borrower_type_id_check'");
										}
										$audit_log_ids[$last_id_string] = $$last_id_string;
										//flash_message("info", "$sql => SELECT id FROM $table WHERE uid = '".P($prefix."uid")."'");
										//flash_message("info", "$last_id_string -> ".$$last_id_string." -> ".$this->db->get_last_insert_id());
										//flash_message("success", $controller." entry successful");
									}
								}
								else
								{
									flash_message("error", $controller.": ".$this->db->error_message()." - ".$this->db->last_query());
									$db_error = true; $this->db->rollback(); goback();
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
					if(P('corporate_borrower1_uid'))
					{
						//$insert_fields = array('uid', 'company_name', 'contact_person', 'incorporation_date', 'incorporation_number', 'incorporation_address', 'country_id', 'designation', 'identification_type_id');
						$uid = $this->db->mres(P('corporate_borrower1_uid'));
						$company_name = $this->db->mres(P('corporate_borrower1_company_name'));
						$contact_person = $this->db->mres(P('corporate_borrower1_contact_person'));
						$incorporation_date = iso_date($this->db->mres(P('corporate_borrower1_incorporation_date')), get_option('date_input_format' , '%d-%m-%Y'));
						$incorporation_number = $this->db->mres(P('corporate_borrower1_incorporation_number'));
						$incorporation_address = $this->db->mres(P('corporate_borrower1_incorporation_address'));
						$country_id = $this->db->mres(P('corporate_borrower1_country_id'));
						$designation = $this->db->mres(P('corporate_borrower1_designation'));
						$identification_type_id = $this->db->mres(P('corporate_borrower1_identification_type_id'));
						
						$sql = "INSERT INTO borrowers_corporate(borrower_id, uid, company_name, incorporation_date, incorporation_number, incorporation_address, country_id, designation, identification_type_id, contact_person) VALUES('$corporate_borrower1_id', '$uid', '$company_name', '$incorporation_date', '$incorporation_number', '$incorporation_address', '$country_id', '$designation', '$identification_type_id', '$contact_person') ON duplicate key UPDATE borrower_id = '$corporate_borrower1_id', uid = '$uid', company_name = '$company_name', incorporation_date = '$incorporation_date', incorporation_number = '$incorporation_number', incorporation_address = '$incorporation_address', country_id = '$country_id', designation = '$designation', identification_type_id = '$identification_type_id', contact_person = '$contact_person'";
						
						//if(!$this->db->insert('borrowers_corporate', $borrowers_corporate_data))
						if(!$this->db->query($sql))
						{
							flash_message("error", "Failed to create corporate borrower - ".$this->db->error_message());
							$db_error = true; $this->db->rollback(); goback();
						}
					}
					
					#Set ledger id for borrowers/sureties if he is a new entry
					$borrower_id_ledger_check = $corporate_borrower1_id ? $corporate_borrower1_id : $borrower1_id;
					if(!create_ledger_for_borrower($borrower_id_ledger_check))
						{  $db_error = true; $this->db->rollback(); goback(); }
					
					if($borrower2_id)
					{
						if(!create_ledger_for_borrower($borrower2_id))
							{ $db_error = true; $this->db->rollback(); goback(); }
					}

					if($surety1_id)
					{
						if(!create_ledger_for_borrower($surety1_id))
							{ $db_error = true; $this->db->rollback(); goback(); }
					}

					if($surety2_id)
					{
						if(!create_ledger_for_borrower($surety2_id))
							{ $db_error = true; $this->db->rollback(); goback(); }
					}

					#Setting account number in disbursements
					$account_number = $this->db->get_first("SELECT account_number FROM applications WHERE id = '$application1_id'");
					if(!$this->db->update_record("disbursements", array('account_number' => $account_number), "id = '$disbursement1_id'"))
					{
						flash_message("error", "Failed to set account number for disbursement");
						$db_error = true; $this->db->rollback(); goback();
					}

					//saving disbursement contact details
					$dcd_array = array('borrower1', 'borrower2', 'surety1', 'surety2');
					foreach($dcd_array as $da)
					{
						$dcd_id_check = $da."_id";
						if($$dcd_id_check)
						{
							$contact_details = array();
							$code = substr($da, 0, 1).substr($da, -1, 1);
							$contact_details = array(
								'disbursement_id' => $disbursement1_id, 'code' => $code, 
								'pincode' => P($da.'_pincode'), 'email' => P($da.'_email'), 
								'company' => P($da.'_company'), 'designation' => P($da.'_designation'), 
								'hand_phone' => P($da.'_hand_phone'), 'home_phone' => P($da.'_home_phone'), 
								'work_phone' => P($da.'_work_phone'), 'sms_phone' => P($da.'_sms_phone'), 
								'address1' => P($da.'_address1'), 'address2' => P($da.'_address2'), 
							);
							if(!$this->db->insert("disbursement_contact_details", $contact_details))
								die($this->db->error_message()." - ".$this->db->last_query());
						}
					}
					if($corporate_borrower1_id)
					{
						$contact_details = array();
						$contact_details = array(
							'disbursement_id' => $disbursement1_id, 'code' => 'b1', 
							'address1' => P('corporate_borrower1_address1'), 
							'hand_phone' => P('corporate_borrower1_hand_phone'), 
							'work_phone' => P('corporate_borrower1_work_phone'), 
							'pincode' => P('corporate_borrower1_pincode'), 
						);
						if(!$this->db->insert("disbursement_contact_details", $contact_details))
							die($this->db->error_message()." - ".$this->db->last_query());
					}
				
					#Voucher entry for the disbursements
					#If disursement is made from 2 books then 2 vouchers are created and the number of the first voucher is used in the disbursements module. 1st book is used similarly in the disbursements table.
					
					$borrower1_id = $corporate_borrower1_id ? $corporate_borrower1_id : $borrower1_id;

					$book_id = P('disbursement1_book_id');
					$book_amount = P('disbursement1_book_amount');
					$payment_type_id = P('disbursement1_payment_type_id');
					$transaction_number = P('disbursement1_transaction_number');
					$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1;
					$ledger_id = $this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower1_id'");
					//flash_message("info", "$ledger_id - SELECT ledger_id FROM borrowers WHERE id = '$borrower1_id'");
					$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id='$book_id'");
					
					$voucher_data = array(
						'date' => $disbursement_date, 
						'voucher_number' => $voucher_number, 
						'transaction_type' => 'P', 
						'transaction_number' => $transaction_number,  
						'pay_type' => 'D', 
						'reference_number' => $disbursement1_id, 
						'amount' => $book_amount, 
						'borrower_id' => $borrower1_id, 
						'surety_id' => $surety1_id, 
						'account_number' => $account_number, 
						'payment_type_id' => $payment_type_id, 
						'ledger_id' => $ledger_id, 
						'book_ledger_id' => $book_ledger_id, 
						'book_id' => $book_id, 
					);
					//flash_message("info", print_r($voucher_data, true));
					#First voucher entry
					if($this->db->insert("vouchers", $voucher_data))
					{
						if($this->db->update_record("disbursements", array('voucher_number' => $voucher_number, 'account_number' => $account_number), "id = '$disbursement1_id'"))
						{
							$sql = "UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id'";
							if(!$this->db->query($sql))
							{
								flash_message("error", "Failed to update Max Number of Books after 1st voucher entry - ".$this->db->error_message());
								$db_error = true; $this->db->rollback(); goback();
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
								
								$voucher_data = array(
									'date' => $disbursement_date, 
									'voucher_number' => $voucher_number1, 
									'transaction_type' => 'P', 
									'transaction_number' => $transaction_number1, 
									'pay_type' => 'D', 
									'reference_number' => $disbursement1_id, 
									'amount' => $book_amount1, 
									'borrower_id' => $borrower1_id, 
									'surety_id' => $surety1_id, 
									'account_number' => $account_number, 
									'payment_type_id' => $payment_type_id1, 
									'ledger_id' => $ledger_id, 
									'book_ledger_id' => $book_ledger_id, 
									'book_id' => $book_id1, 
								);
								
								if($this->db->insert("vouchers", $voucher_data))
								{
									if($this->db->update_record("disbursements", array('voucher_number1' => $voucher_number1), "id = '$disbursement1_id'"))
									{
										$sql = "UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id1'";
										if(!$this->db->query($sql))
										{
											flash_message("error", "Failed to update Max Number of Second Book after 1st voucher entry");
											$db_error = true; $this->db->rollback(); goback();
										}
									}
									else
									{
										flash_message("error", "Failed to assign 2nd voucher entry to its disbursement");
										$db_error = true; $this->db->rollback(); goback();
									}
								}
								else
								{
									flash_message("error", "Failed to make 2nd voucher entry $sql");
									$db_error = true; $this->db->rollback(); goback();
								}
							}
						}
						else
						{
							flash_message("error", "Failed to assign 1st voucher entry to its disbursement");
							$db_error = true; $this->db->rollback(); goback();
						}
					}
					else
					{
						flash_message("error", "Failed to make 1st voucher entry - ".$this->db->error_message());
						$db_error = true; $this->db->rollback(); goback();
					}
				
					#Setting Co-Customers in 3rd table
					if($borrower2_id)
					{
						$co_borrower_data = array('application_id' => $application1_id, 'borrower_id' => $borrower2_id, );
						if(!$this->db->insert("co_borrowers", $co_borrower_data))
						{
							flash_message("error", "Failed to set co-borrowers for application - ".$this->db->error_message());
							$db_error = true; $this->db->rollback(); goback();
						}
					}
					#Setting Co-Sureties in 3rd table
					if($surety2_id)
					{
						$co_surety_data = array('application_id' => $application1_id, 'surety_id' => $surety2_id);
						if(!$this->db->insert("co_sureties", $co_surety_data))
						{
							flash_message("error", "Failed to set co-sureties for application");
							$db_error = true; $this->db->rollback(); goback();
						}
					}
					
					#TRANSACTION SHOULD END HERE
					$this->db->commit();
					$this->db->query("UNLOCK TABLES;");
					
					if(get_option('enable_audit_log') == 1) Audit_info::add('disbursement_inserts' , $audit_log_ids);
				
					#Final message
					if(!$db_error)
					{
						$this->db->query("SET autocommit=1;");
						
						$print_all_docs_url = site_url("disbursement/print_all/$disbursement1_id");
						flash_message("success", "Loan Disbursement entry successful - <a href='$print_all_docs_url' target='_blank'>Print All Docs</a>");
						//die(print_r($_SESSION));
						if(get_option('enable_auto_dp_submission') == "1" AND get_option("monthly_dp_submission") != "1" AND $_SERVER['HTTP_HOST'] != 'localhost' AND !stristr($_SERVER['HTTP_HOST'] , '192.168'))
						{
							$o = $this->load->controller("application");
							$o->submit_to_dp($application1_id, array(), false);
						}
						if(P('submit_save_back') == "Save+Print")
						{
							redirect("index.php/disbursement/print_all/$disbursement1_id");
						}
						else
						{
							if(P('source') == "giveloan")
								redirect("index.php/application_june/giveloan");
							else
								redirect("index.php/application_june/add");
						}
					}
					else
					{
						if(get_option('enable_audit_log') == 1) Audit_info::add('notice' , "failed");
					}
				}
			}
			else
			{
				if(get_option('enable_audit_log') == 1) Audit_info::add('notice' , "failed");
				if(P('source') == "giveloan")
				{
					die($this->load->view("giveloan2", $data, true));
				}
			}
		}
		
		$this->print_add_form();
		
		//return $this->_handler_add();
	}
	
	function giveloan()
	{
		load_helper("loan");
		if(P('source') == "giveloan")
		{
			$this->add();
		}
		die($this->load->view("giveloan2", $data, true));
	}
	
	function edit()
	{
		$this->called_method = 'edit';
		
		$this->load->helper("loan");
		quarter_check("applications", G('id')); daily_check("applications", G('id'));
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '". $this->db->mres(G('id')) ."'");
		if(!get_option("allow_consolidated_loan_edits"))
		{
			if(is_consolidated($disbursement_id) && !is_admin())
			{
				flash_message("error", "You cannot edit this loan as it has been consolidated. Only an admin user can do so.");
				goback();
			}
		}
		
		$this->custom_add_controllers = $controllers = array(
			"borrower" => array('table' => 'borrowers', 'count' => 2), 
			"corporate_borrower" => array('table' => 'borrowers', 'count' => 2),  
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
				//$_POST['application1_vt_user_id'] = $_POST['disbursement1_vt_user_id'] = session_get('uid');
				$_POST['application1_amount'] = $_POST['disbursement1_amount'];
				$_POST['application1_loan_status_date'] = $_POST['application1_date'];
				$_POST['application1_loan_status_id'] = "1";
				
				#TRANSACTION SHOULD START HERE
				$this->db->query("SET autocommit=0;");
				$this->db->query("LOCK TABLES applications WRITE, disbursements WRITE, loan_plans WRITE, borrowers WRITE, payment_schedule WRITE, vouchers WRITE, books WRITE, ledgers WRITE, repayments WRITE, borrowers_corporate WRITE, co_borrowers WRITE, co_sureties WRITE, `options` WRITE, agents WRITE, disbursement_contact_details WRITE;");
				
				#Old data and keys to be used to catch the old entries for updates
				$application1_id = $this->db->mres(G('id'));
				$result = $this->db->query("SELECT borrower_id, new_surety_id, disbursements.account_number FROM applications LEFT JOIN disbursements ON applications.id = disbursements.application_id WHERE applications.id = '$application1_id'");
				if(mysqli_num_rows($result) == 1)
				{
					$r = mysqli_fetch_assoc($result);
					
					$borrower1_id = $r['borrower_id'];
					$surety1_id = $r['new_surety_id'];
					$old_account_number = $r['account_number'];
				}
				$disbursement1_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application1_id'");
				$borrower2_id = $this->db->get_first("SELECT borrower_id FROM co_borrowers WHERE application_id = '$application1_id'");
				$surety2_id = $this->db->get_first("SELECT borrower_id FROM co_sureties WHERE application_id = '$application1_id'");
				$result = $this->db->query("SELECT id, book_id, voucher_number FROM vouchers WHERE account_number = '$old_account_number' AND deleted = 0 ORDER BY id ASC LIMIT 1");
				if(mysqli_num_rows($result) == 1)
				{
					$r = mysqli_fetch_assoc($result);
					$old_voucher_id = $r['id'];
					$old_book_id = $r['book_id'];
					$old_voucher_number = $r['voucher_number'];
				}
				$result = $this->db->query("SELECT id, book_id, voucher_number FROM vouchers WHERE account_number = '$old_account_number' AND deleted = 0 ORDER BY id DESC LIMIT 1");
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
									$insert_fields = array('borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'blk', 'level', 'unit', 'street', 'building', 'pincode', 'company', 'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 'nok_name', 'nok_contact', 'nok_relation', 'remarks', 'borrower_remarks', 
										'bank_account_number', 'giro_bank', 'giro_branch'
									);
									
									#Insert values for borrowers
									$update_values = array();
									foreach($insert_fields as $f)
									{
										if($f == 'dob')
											$v = $insert_values[] = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y') );
										else if($f == "borrower_type_id") $v = $insert_values[] = "1";
										else $v = $insert_values[] = $this->db->mres(P($prefix.$f));
										
										$update_values[] = $f." = '$v'";
									}
									$insert_fields = implode(", ", $insert_fields);
									$insert_values = "'".implode("', '", $insert_values)."'";
									$update_values = implode(", ", $update_values);
									
									$sql = "INSERT INTO $table($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
									$catcher = $prefix."id";
									//$sql = "UPDATE $table SET $update_values WHERE id = '{$$catcher}'";
									//flash_message("info", "$catcher - $sql");
								}
								else if($controller == "corporate_borrower")
								{
									$insert_fields = array('borrower_type_id', 'name', 'address1', 'country_id', 'uid', 'hand_phone', 'work_phone', 'identification_type_id', 'pincode', 'annual_income');
									#Insert values for borrowers
									$update_values = array();
									foreach($insert_fields as $f)
									{
										if($f == 'name') $v = $insert_values[] = $this->db->mres(P($prefix."company_name"));
										else if($f == 'borrower_type_id') $v = $insert_values[] = "2";
										else if($f == 'address1') $v = $insert_values[] = $this->db->mres(P($prefix."incorporation_address"));
										else $v = $insert_values[] = $this->db->mres(P($prefix.$f));
										
										$update_values[] = $f." = '$v'";
									}
									$insert_fields = implode(", ", $insert_fields);
									$insert_values = "'".implode("', '", $insert_values)."'";
									$update_values = implode(", ", $update_values);
									
									$sql = "INSERT INTO $table($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
									//flash_message("info", "corporate_borrower - $sql");
								}
								#Storing Application
								else if($controller == "application")
								{
									$insert_fields = array('account_number', 'date', 'amount', 'loan_purpose_id', 'loan_type_id', 'loan_status_id', 'loan_status_date', 'borrower_id', 'new_surety_id');
									
									$update_values = array();
									foreach($insert_fields as $f)
									{
										if($f == 'date' || $f == 'loan_status_date')
										{
											$v = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y') );
										}
										else if ($f == 'borrower_id')
										{
											//die($corporate_borrower1_id);
											$v = $corporate_borrower1_id ? $corporate_borrower1_id : $borrower1_id;
											//flash_message("info", "$corporate_borrower1_id ? $corporate_borrower1_id : $borrower1_id");
										}
										else if ($f == 'new_surety_id') $v = $surety1_id;
										else $v = $this->db->mres(P($prefix.$f));
										
										$update_values[] = $f." = '$v'";
									}
									$update_values = implode(", ", $update_values);
					
									$sql = "UPDATE $table SET $update_values WHERE id = '$application1_id'";
									//flash_message("info", $sql);
								}
								#Storing Disbursements
								else if($controller == "disbursement")
								{
									$insert_fields = array('application_id', 'amount', 'date', 'book_id', 'book_id1', 'payment_type_id', 'payment_type_id1', 'transaction_number', 'book_amount', 'book_amount1', 'language_code', 'installment_count', 'payment_frequency_id', 'first_payment_date', 'second_payment_date', 'acceptance_fee', 'late_repayment_fee', 'legal_fee', 'renewal_fee', 'contract_variation_fee', 'cheque_dishonour_fee', 'termination_fee', 'late_fee', 'status', 'eir', 'irr', 'Remarks', 'borrower_annual_income', 'borrower_bank_account_number', 'giro_bank', 'giro_branch', 'giro_account_number', 'security_details');
									
									$update_values = array();
									foreach($insert_fields as $f)
									{
										if($f == "borrower_annual_income")
										{
											if(P('borrower1_uid'))
												$v = $this->db->mres(P('borrower1_annual_income'));
											else if(P('corporate_borrower1_uid'))
												$v = $this->db->mres(P('corporate_borrower1_annual_income'));
										}
										else if($f == "borrower_bank_account_number" && P('borrower1_uid'))
											$v = $this->db->mres(P('borrower1_bank_account_number'));
										else if($f == "giro_bank" && P('borrower1_uid'))
											$v = $this->db->mres(P('borrower1_giro_bank'));
										else if($f == "giro_branch" && P('borrower1_uid'))
											$v = $this->db->mres(P('borrower1_giro_branch'));
										else if($f == "giro_account_number" && P('borrower1_uid'))
											$v = $this->db->mres(P('disbursement1_giro_account_number'));
										
										else if($f == 'date' || $f == 'first_payment_date' || $f == 'second_payment_date')
										{
											$v = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y'));
											if($f == "date") $disbursement_date = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y'));
										}
										else if($f == 'application_id') $v = $application1_id;
										else if($f == 'book_id1') $v = $this->db->mres(P('disbursement1_book_id1'));
										else if($f == 'payment_type_id1') $v = $this->db->mres(P('disbursement1_payment_type_id1'));
										else if($f == 'book_amount1') $v = $this->db->mres(P('disbursement1_book_amount1'));
										else if($f == 'status') $v = '0';
										else $v = $this->db->mres(P($prefix.$f));
										
										$update_values[] = $f." = '$v'";
									}
									$update_values = implode(", ", $update_values);
					
									$sql = "UPDATE $table SET $update_values WHERE id = '$disbursement1_id'";
									//flash_message("info", $sql);
								}
								#Storing Loan Plan data into disbursements - UPDATE QUERY
								else if($controller == "loan_plan")
								{
									$insert_fields = array('interest_rate', 'late_interest_rate', 'interest_frequency_id', 'interest_calculation_method_id', 'acceptance_fee_percent', 'late_repayment_fee_percent', 'legal_fee_percent', 'renewal_fee_percent', 'contract_variation_fee_percent', 'cheque_dishonour_fee_percent', 'termination_fee_percent', 'late_fee_percent');
									
									$update_values = array();
									foreach($insert_fields as $f)
									{
										$update_values[] = $f." = '".$this->db->mres(P($prefix.$f))."'";
									}
					
									$update_values = implode(", ", $update_values);
									
									$sql = "UPDATE disbursements SET $update_values WHERE id = '$disbursement1_id'";
								}
								#Storing Payment schedule
								else if($controller == "payment_schedule")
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
									// $delete_sql = "DELETE FROM payment_schedule WHERE application_id = '$ps_application_id'";
									$delete_sql = "UPDATE payment_schedule SET deleted = 1 WHERE application_id = '$ps_application_id'";
									if(!$this->db->query($delete_sql))
									{
										flash_message("error", "Failed to remove existing payment schedules");
										$db_error = true; $this->db->rollback(); goback();
									}
									$sql = "INSERT INTO payment_schedule(application_id, disbursement_id, date, principal, interest, amount) VALUES $values";
									//die($sql);
									//flash_message("info", $sql);
								}
					
					
								if($this->db->query($sql))
								{
									if($table == "borrowers")
									{
										//borrower type id
										if($controller == "corporate_borrower")
											$bti = "2";
										else
											$bti = "1";

										$last_id_string = $prefix."id";
										$sql = "SELECT id FROM $table WHERE uid = '".$this->db->mres(P($prefix."uid"))."' AND borrower_type_id = '$bti' ORDER BY id ASC";
										//flash_message("info", "$last_id_string - $sql");
										$$last_id_string = $this->db->get_first($sql);
									}
								}
								else
								{
									flash_message("error", $controller." - ".$this->db->error_message()." - ".$sql);
									$db_error = true; $this->db->rollback(); goback();
								}
							}
						}
					}
				}
				if(!$db_error)
				{
					#Updating corporate borrower details
					if(P('corporate_borrower1_uid'))
					{
						//$insert_fields = array('uid', 'company_name', 'contact_person', 'incorporation_date', 'incorporation_number', 'incorporation_address', 'country_id', 'designation', 'identification_type_id');
						$uid = P('corporate_borrower1_uid');
						$company_name = P('corporate_borrower1_company_name');
						$contact_person = P('corporate_borrower1_contact_person');
						$incorporation_date = iso_date(P('corporate_borrower1_incorporation_date'), get_option('date_input_format' , '%d-%m-%Y'));
						$incorporation_number = P('corporate_borrower1_incorporation_number');
						$incorporation_address = P('corporate_borrower1_incorporation_address');
						$country_id = P('corporate_borrower1_country_id');
						$designation = P('corporate_borrower1_designation');
						$identification_type_id = P('corporate_borrower1_identification_type_id');
						
						$sql = "UPDATE borrowers_corporate SET uid = '$uid', company_name = '$company_name', incorporation_date = '$incorporation_date', incorporation_number = '$incorporation_number', incorporation_address = '$incorporation_address', country_id = '$country_id', designation = '$designation', identification_type_id = '$identification_type_id', contact_person = '$contact_person' WHERE borrower_id = '$borrower1_id'";
						//flash_message("info", $sql);
						//die($sql);
						if(!$this->db->query($sql))
						{
							flash_message("error", "Failed to update corporate borrower - $sql - ".$this->db->error_message());
							$db_error = true; $this->db->rollback(); goback();
						}
					}
					#Set ledger id for borrowers/sureties if he is a new entry
					$borrower_id_ledger_check = $corporate_borrower1_id ? $corporate_borrower1_id : $borrower1_id;
					if(!create_ledger_for_borrower($borrower_id_ledger_check))
						{ $db_error = true; $this->db->rollback(); goback(); }

					if($borrower2_id)
					{
						if(!create_ledger_for_borrower($borrower2_id))
							{ $db_error = true; $this->db->rollback(); goback(); }
					}

					if($surety1_id)
					{
						if(!create_ledger_for_borrower($surety1_id))
							{ $db_error = true; $this->db->rollback(); goback(); }
					}

					if($surety2_id)
					{
						if(!create_ledger_for_borrower($surety2_id))
							{ $db_error = true; $this->db->rollback(); goback(); }
					}
					
					#Setting account number in disbursements
					//$account_number = $this->db->get_first("SELECT account_number FROM applications WHERE id = '$application1_id'");
					$account_number = P('application1_account_number');
					if(!$this->db->query("UPDATE disbursements SET account_number = '$account_number' WHERE id = '$disbursement1_id'"))
					{
						flash_message("error", "Failed to set account number for disbursement");
						$db_error = true; $this->db->rollback(); goback();
					}

					//saving disbursement contact details
					$dcd_array = array('borrower1', 'borrower2', 'surety1', 'surety2');
					foreach($dcd_array as $da)
					{
						$dcd_id_check = $da."_id";
						if($$dcd_id_check)
						{
							$contact_details = array();
							$code = substr($da, 0, 1).substr($da, -1, 1);
							$contact_details = array(
								'disbursement_id' => $disbursement1_id, 'code' => $code, 
								'pincode' => P($da.'_pincode'), 'email' => P($da.'_email'), 
								'company' => P($da.'_company'), 'designation' => P($da.'_designation'), 
								'hand_phone' => P($da.'_hand_phone'), 'home_phone' => P($da.'_home_phone'), 
								'work_phone' => P($da.'_work_phone'), 'sms_phone' => P($da.'_sms_phone'), 
								'address1' => P($da.'_address1'), 'address2' => P($da.'_address2'), 
							);
							if(!$this->db->update_record("disbursement_contact_details", $contact_details, "disbursement_id = '$disbursement1_id' AND code = '$code' "))
							die($this->db->error_message()." - ".$this->db->last_query());
						}
					}
					if($corporate_borrower1_id)
					{
						$contact_details = array();
						$contact_details = array(
							'disbursement_id' => $disbursement1_id, 'code' => 'b1', 
							'address1' => P('corporate_borrower1_address1'), 
							'hand_phone' => P('corporate_borrower1_hand_phone'), 
							'work_phone' => P('corporate_borrower1_work_phone'), 
							'pincode' => P('corporate_borrower1_pincode'), 
						);
						if(!$this->db->update_record("disbursement_contact_details", $contact_details, "disbursement_id = '$disbursement1_id'"))
							die($this->db->error_message()." - ".$this->db->last_query());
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
								$db_error = true; $this->db->rollback(); goback();
							}
							if($book_id != $old_book_id)
							{
								$sql = "UPDATE books SET MaxNo = MaxNo-1 WHERE id = '$old_book_id'";
								if(!$this->db->query($sql))
								{
									flash_message("error", "Failed to decrease Max Number of Old Book after 1st voucher entry - ".$this->db->error_message());
									$db_error = true; $this->db->rollback(); goback();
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
				
								$voucher_data = array(
									'date' => $disbursement_date, 
									'voucher_number' => $voucher_number1, 
									'transaction_type' => 'P', 
									'transaction_number' => $transaction_number1, 
									'pay_type' => 'D', 
									'reference_number' => $disbursement1_id, 
									'amount' => $book_amount1, 
									'borrower_id' => $borrower1_id, 
									'surety_id' => $surety1_id, 
									'account_number' => $account_number, 
									'payment_type_id' => $payment_type_id1, 
									'ledger_id' => $ledger_id, 
									'book_ledger_id' => $book_ledger_id, 
									'book_id' => $book_id1
								);
								if($old_voucher_id1)
								{
									if(!$this->db->update_record("vouchers", $voucher_data, "id = '$old_voucher_id1'"))
									{
										flash_message("error", "Failed to make 2nd voucher entry $sql");
										$db_error = true; $this->db->rollback(); goback();
									}
								}
								else
								{
									if(!$this->db->insert("vouchers", $voucher_data))
									{
										flash_message("error", "Failed to make 2nd voucher entry $sql");
										$db_error = true; $this->db->rollback(); goback();
									}
								}
								if($this->db->update_record("disbursements", array('voucher_number1' => $voucher_number1), "id = '$disbursement1_id'"))
								{
									$sql = "UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id1'";
									if(!$this->db->query($sql))
									{
										flash_message("error", "Failed to update Max Number of Second Book after 1st voucher entry");
										$db_error = true; $this->db->rollback(); goback();
									}
									if($book_id1 != $old_book_id1)
									{
										$sql = "UPDATE books SET MaxNo = MaxNo-1 WHERE id = '$old_book_id1'";
										if(!$this->db->query($sql))
										{
											flash_message("error", "Failed to decrease Max Number of Old Book 2 after 2nd voucher entry - ".$this->db->error_message());
											$db_error = true; $this->db->rollback(); goback();
										}
									}
								}
								else
								{
									flash_message("error", "Failed to assign 2nd voucher entry to its disbursement");
									$db_error = true; $this->db->rollback(); goback();
								}
							}
						}
						else
						{
							flash_message("error", "Failed to assign 1st voucher entry to its disbursement");
							$db_error = true; $this->db->rollback(); goback();
						}
					}
					else
					{
						flash_message("error", "Failed to make 1st voucher entry - ".$this->db->error_message());
						$db_error = true; $this->db->rollback(); goback();
					}
				
				
					#Setting Co-Customers in 3rd table
					if($borrower2_id)
					{
						if(!$this->db->update_record("co_borrowers", array('borrower_id' => $borrower2_id), "application_id = '$application1_id'"))
						{
							flash_message("error", "Failed to set co-borrowers for application - ".$this->db->error_message());
							$db_error = true; $this->db->rollback(); goback();
						}
					}
					#Setting Co-Sureties in 3rd table
					if($surety2_id)
					{
						if(!$this->db->update_record("co_sureties", array('surety_id' => $surety2_id), "application_id = '$application1_id'"))
						{
							flash_message("error", "Failed to set co-sureties for application");
							$db_error = true; $this->db->rollback(); goback();
						}
					}
					
					#TRANSACTION SHOULD END HERE
					$this->db->commit();
					$this->db->query("UNLOCK TABLES;");

					$this->db->query("SET autocommit=1;");

					//match ledger name with borrower name in case borrower name was changed during an edit
					$sql = "UPDATE borrowers b LEFT JOIN ledgers l ON b.ledger_id = l.id SET l.name = b.name WHERE b.id = '$borrower_id_ledger_check'";
					if(!$this->db->query($sql))
						flash_message("info", "Failed to update ledger name - ".$this->db->error_message());
				
				
					#Final message
					if(!$db_error)
					{
						flash_message("success", "Loan Disbursement entry updated successfully");
						if(P('submit_save_back') == "Save+Print")
						{
							redirect("index.php/disbursement/print_all/$disbursement1_id");
						}
						else redirect("index.php/application_june/add");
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

		$ps_dates = P('payment_schedule1_date');
		$ps_principals = P('payment_schedule1_principal');
		$ps_interests = P('payment_schedule1_interest');
		$total_ps_principal = 0;

		// if(P('borrower1_country_id') == "1" || P('borrower1_country_id') == "2")
		// 	$is_national = true;

		if(P('borrower1_identification_type_id') == "1" || P('borrower1_identification_type_id') == "2")
			$is_national = true;

		foreach($ps_dates as $k => $pd)
		{
			$total_ps_principal += $ps_principals[$k];
			if(strtotime(iso_date($pd , get_option('date_input_format' , '%d-%m-%Y'))) < strtotime(iso_date(P('disbursement1_first_payment_date') , get_option('date_input_format' , '%d-%m-%Y'))))
			{
				$k1 = $k+1;
				flash_message("error", "PAYMENT SCHEDULE: Installment #$k1 date($pd) is less than First Payment Date.");
				$submission_error = true;
			}

		}
		
		#Validation Rules
		if(get_option("registration_number") == "" || substr(get_option("registration_number"), 0, 2) == "RM")
		{
			flash_message("error", "Please go to Admin - settings and enter the UEN number before proceeding. Double confirm the UEN number when the contract is printed out. UEN number cannot start with RM or be empty.");
			$submission_error = true;
		}
		if(!P('application1_account_number'))
		{
			flash_message("error", "APPLICATION: Account number required.");
			$submission_error = true;
		}
		if(P('loan_plan1_interest_rate') > 0 && P('disbursement1_eir') <= 0)
		{
			flash_message("error", "APPLICATION: EIR cannot be <= zero if Interest Rate is positive.");
			$submission_error = true;
		}
		if(P('disbursement1_installment_count') <= 0)
		{
			flash_message("error", "APPLICATION: Installment Count cannot be <= 0.");
			$submission_error = true;
		}
		if(!P('application1_date'))
		{
			flash_message("error", "APPLICATION: Date required.");
			$submission_error = true;
		}
		if(!month_check_for_date(iso_date(P('application1_date'), get_option('date_input_format' , '%d-%m-%Y'))))
		{
			$xyz = P('application1_date');
			flash_message("error", "APPLICATION: Cannot use the date you have specified($xyz). The date is locked for any entry.");
			$submission_error = true;
		}
		if(P('disbursement1_amount') != P('disbursement1_book_amount') + P('disbursement1_book_amount1'))
		{
			flash_message("error", "DISBURSEMENT: Disbursement amount not matching with Amount1 + Amount2.");
			$submission_error = true;
		}
		if(P('disbursement1_amount') <= 0)
		{
			flash_message("error", "DISBURSEMENT: Disbursement amount cannot be zero.");
			$submission_error = true;
		}
		if(!P('disbursement1_first_payment_date'))
		{
			flash_message("error", "DISBURSEMENT: First payment date required.");
			$submission_error = true;
		}
		if(strtotime(P('disbursement1_first_payment_date')) != strtotime($ps_dates[0]))
		{
			flash_message("error", "DISBURSEMENT: First payment date has to be same as the first Payment Schedule date. The first Payment schedule date has been modified to match the 1st pay date");
			$submission_error = true;
		}
		if(round(P('disbursement1_amount'), 2) != round($total_ps_principal, 2))
		{
			flash_message("error", "Payment Schedule total($total_ps_principal) doesnt match loan amount(".P('disbursement1_amount')."). Payment schedule has been reset.");
			$submission_error = true;
		}
		if(!P('disbursement1_book_id'))
		{
			flash_message("error", "DISBURSEMENT: Book 1 required.");
			$submission_error = true;
		}
		if(P('disbursement1_book_id1') && !P('disbursement1_book_amount1'))
		{
			flash_message("error", "DISBURSEMENT: Book 2 selected but Amount 2 missing.");
			$submission_error = true;
		}
		if(!P('disbursement1_book_id1') && P('disbursement1_book_amount1'))
		{
			flash_message("error", "DISBURSEMENT: Amount 2 entered but Book 2 missing.");
			$submission_error = true;
		}
		if(!P('disbursement1_payment_type_id'))
		{
			flash_message("error", "DISBURSEMENT: Payment Type 1 is required.");
			$submission_error = true;
		}
		if(!get_option('make_disbursement_late_fee_optional') && !P('disbursement1_late_fee'))
		{
			flash_message("error", "DISBURSEMENT: Late fee cannot be zero.");
			$submission_error = true;
		}
		if(diff_date(P('application1_date'), P('disbursement1_first_payment_date')) <= 0)
		{
			flash_message("error", "First Payment Date has to be more than the Application Date.");
			$submission_error = true;
		}
		if(P('borrower1_uid') && !P('borrower1_identification_type_id'))
		{
			flash_message("error", "BORROWER 1: Identification Type required.");
			$submission_error = true;
		}
		if(P('borrower1_uid') && !P('borrower1_address1'))
		{
			flash_message("error", "BORROWER 1: Mailing Address required.");
			$submission_error = true;
		}
		if(P('borrower1_uid') && !P('borrower1_dob'))
		{
			flash_message("error", "BORROWER 1: DOB required.");
			$submission_error = true;
		}
		if(P('borrower1_uid') && !P('borrower1_pincode'))
		{
			flash_message("error", "BORROWER 1: Postal Code required.");
			$submission_error = true;
		}
		if(P('borrower1_pincode') && !is_numeric(P('borrower1_pincode')))
		{
			flash_message("error", "BORROWER 1: Postal Code can only contain numbers.");
			$submission_error = true;
		}
		if(P('borrower1_uid'))
		{
			$rsql = "SELECT reason FROM borrowers_rejected WHERE uid = '".P('borrower1_uid')."'";
			$check_rejected = $this->db->get_first($rsql);
			if($check_rejected !== false)
			{
				flash_message("error", "Customer is rejected - $check_rejected");
				$submission_error = true;
			}
			
			if(get_option("allow_only_one_active_loan_per_borrower") && $this->called_method == "add")
			{
				$existing_loan_count = $this->db->get_first("SELECT COUNT(*) FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE b.uid = '".P('borrower1_uid')."' AND d.status = '0'");
				if($existing_loan_count > 0)
				{
					flash_message("error", "Customer already has $existing_loan_count active loans");
					$submission_error = true;
				}
			}
		}
		if(strtotime(iso_date(P('borrower1_dob'), get_option('date_input_format' , '%d-%m-%Y'))) >= strtotime("today"))
		{
			flash_message("error", "BORROWER 1: Check DOB. Cannot be equal or more than the current date.");
			$submission_error = true;
		}
		if(P('borrower1_uid') && P('borrower1_annual_income') <= 0.00 && !get_option("enable_0_annual_income_loans"))
		{
			flash_message("error", "BORROWER 1: Annual Income cannot be 0.");
			$submission_error = true;
		}
		if(!P('borrower1_country_id') AND !P('corporate_borrower1_country_id'))
		{
			flash_message("error", "BORROWER 1: Citizenship required for the Primary Customer.");
			$submission_error = true;
		}
		if(!P('borrower1_uid') AND !P('corporate_borrower1_uid'))
		{
			flash_message("error", "BORROWER: Atleast 1 Customer UID required.");
			$submission_error = true;
		}
		if(!P('borrower1_name') AND !P('corporate_borrower1_company_name'))
		{
			flash_message("error", "BORROWER: Atleast 1 Customer Name required.");
			$submission_error = true;
		}
		if(P('corporate_borrower1_uid') && !P('corporate_borrower1_pincode'))
		{
			flash_message("error", "CORPORATE BORROWER: Postal Code required.");
			$submission_error = true;
		}
		// if(P('corporate_borrower1_uid') && !P('corporate_borrower1_annual_income'))
		// {
		// 	flash_message("error", "CORPORATE BORROWER: Annual Income required.");
		// 	$submission_error = true;
		// }
		if(!P('loan_plan1_interest_calculation_method_id'))
		{
			flash_message("error", "Loan Plan: Interest Calculation Method is required.");
			$submission_error = true;
		}
		if(P('borrower1_uid') && strlen(P('borrower1_uid')) != 9 && $is_national)
		{
			flash_message("error", "BORROWER 1: Only 9 alphanumeric characters allowed for NRIC of Singapore Citizen/Singaporean PR borrowers.");
			$submission_error = true;
		}
		if(P('borrower1_pincode') && strlen(P('borrower1_pincode')) != 6 && $is_national)
		{
			flash_message("error", "BORROWER 1: Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('borrower2_pincode') && strlen(P('borrower2_pincode')) != 6 && $is_national)
		{
			flash_message("error", "BORROWER 2: Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('surety1_pincode') && strlen(P('surety1_pincode')) != 6 && $is_national)
		{
			flash_message("error", "SURETY 1: Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('surety2_pincode') && strlen(P('surety2_pincode')) != 6 && $is_national)
		{
			flash_message("error", "SURETY 2: Postal Code has to be 6 digits.");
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

		//nationality vs uid vs idtype checks
		if((P('borrower1_identification_type_id') == "1" || P('borrower1_identification_type_id') == "2") && strtoupper(substr(P('borrower1_uid'), 0, 1)) != "S")
		{
			flash_message("error", "Customer 1: ID No.(Foreign Pattern) doesn't match with ID type(Singapore NRIC/PR).");
			$submission_error = true;
		}
		if((P('borrower1_identification_type_id') != "1" && P('borrower1_identification_type_id') != "2") && strtoupper(substr(P('borrower1_uid'), 0, 1)) == "S")
		{
			flash_message("error", "Customer 1: ID No.(Singapore pattern) doesn't match with ID type.");
			$submission_error = true;
		}

		$country_check = $this->db->get_first("SELECT name FROM countries WHERE id = '".$this->db->mres(P('borrower1_country_id'))."'");
		if(P('borrower1_identification_type_id') == "1" && $country_check != "Singapore Citizen")
		{
			flash_message("error", "Customer 1: ID type Singapore NRIC doesnt match with nationality.");
			$submission_error = true;
		}

		
		#Custom loan amount validations
		$annual_income = P('borrower1_annual_income');
		$combined_annual_income = P('borrower1_annual_income'); // This used to combine co-borrowers income earlier
		$loan_amount = P('disbursement1_amount');
		$interest_rate = P('loan_plan1_interest_rate');
		$late_interest_rate = P('loan_plan1_late_interest_rate');
		$interest_frequency_id = P('loan_plan1_interest_frequency_id');
		$eir = P('disbursement1_eir');
		if($interest_frequency_id == 1)
		{
			$interest_rate = $interest_rate*365;
			$late_interest_rate = $late_interest_rate*365;
		}
		if($interest_frequency_id == 2)
		{
			$interest_rate = $interest_rate*52.14;
			$late_interest_rate = $late_interest_rate*52.14;
		}
		if($interest_frequency_id == 3)
		{
			$interest_rate = $interest_rate*26.07;
			$late_interest_rate = $late_interest_rate*26.07;
		}
		if($interest_frequency_id == 4)
		{
			$interest_rate = $interest_rate*12;
			$late_interest_rate = $late_interest_rate*12;
		}
		if($interest_frequency_id == 5)
		{
			$interest_rate = $interest_rate*1;
			$late_interest_rate = $late_interest_rate*1;
		}

		if(P('application1_loan_type_id') != "1" && P('borrower1_uid') && !get_option("disable_borrower_annual_income_checks"))
		{
			if($this->called_method == "edit")
			{
				$edit_id = $this->db->mres($_GET['id']);
				$exclude_current_loan = " ap.id != $edit_id AND ";
			}
			$os_loan_amount = $this->db->get_first("SELECT SUM(d.amount - (SELECT IFNULL(SUM(r.principal), 0) FROM repayments r where disbursement_id = d.id AND cheque_dishonour !='1' AND deleted = 0)) FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE $exclude_current_loan b.uid = '" . $this->db->mres(P('borrower1_uid')) . "' AND borrower_type_id = '1'");
			
			if(
				$combined_annual_income < 20000 && $loan_amount+$os_loan_amount > 3000 && $is_national 
				|| $combined_annual_income < 20000 && $eir > 20
				|| $combined_annual_income < 20000 && $late_interest_rate > 18
			)
			{
				flash_message("error", "LOAN AMOUNT: Customer having an annual income of \$$combined_annual_income is eligible for a maximum loan of \$3000(excluding due amount till date - \$$os_loan_amount) @  at an EIR of 20% and a late interest rate of 18%. You specified $loan_amount @ $eir% EIR");
				$submission_error = true;
			}
			else if(
				$combined_annual_income >= 20000 && $combined_annual_income < 30000 && $loan_amount+$os_loan_amount > $combined_annual_income/12*2 && $is_national 
				|| $combined_annual_income >= 20000 && $combined_annual_income < 30000 && $eir > 20
				|| $combined_annual_income >= 20000 && $combined_annual_income < 30000 && $late_interest_rate > 18
			)
			{
				flash_message("error", "LOAN AMOUNT: Customer having an annual income of \$$combined_annual_income(between $20k-$30k) is eligible for a maximum loan of twice his monthly income - \$" . round($combined_annual_income/12*2, 2) . "(excluding due amount till date - \$$os_loan_amount) at an EIR of 20% and a late interest rate of 18%");
				$submission_error = true;
			}
			else if($combined_annual_income >= 30000 && $combined_annual_income < 120000 && $loan_amount+$os_loan_amount > $combined_annual_income/12*4 && $is_national)
			{
				flash_message("error", "LOAN AMOUNT: Customer having an annual income of \$$combined_annual_income(between $30k-$120k) is eligible for a maximum loan of 4 times his monthly income - \$" . round($combined_annual_income/12*4, 2) . "(excluding due amount till date - \$$os_loan_amount).");
				$submission_error = true;
			}

			//for borrowers making < 30k I cannot exceed LI
			if($combined_annual_income < 30000 && $late_interest_rate > $interest_rate)
			{
				flash_message("error", "Customer having an annual income of \$$combined_annual_income(below $30k) cannot take a loan having Late Interest more than the Interset.");
				$submission_error = true;
			}
		}
		
		#Checking that the account number is unique
		#If any disbursement exists with the same account number, regenerate the account number
		if($this->db->get_first("SELECT id FROM disbursements WHERE account_number = '".P('application1_account_number')."'"))
		{
			if($this->called_method == "add")
			{
				#Automatic account number generation and incrementing
				if(get_option('auto_account_numbering'))
				{
					$_POST['application1_account_number'] = get_next_account_number();
					flash_message("info", "Account Number automatically incremented to $account_number because the one you entered was already taken");
				}
				else
				{
					flash_message("error", "Account Number already exists");
					$submission_error = true;
				}
			}
		}
		
		if(P('loan_plan1_interest_calculation_method_id') != "2")
		{
			/*if(!$ps_dates[0] && !$ps_principals[0] && !$ps_interests[0])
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
			}*/
		}
		
		#Checking that the PS incase of application > edit matches with the PS in the DB
		if($this->called_method == "edit")
		{
			$application_id = $this->db->mres($_GET['id']);
			$sql = "SELECT COUNT(id) as ps_count, SUM(principal) as ps_principal, SUM(interest) as ps_interest FROM payment_schedule WHERE application_id = '$application_id' AND deleted = 0";
			$result = $this->db->query($sql);
			if(mysqli_num_rows($result) > 0)
			{
				$r = mysqli_fetch_assoc($result);
				if((array_sum($ps_principals) != $r['ps_principal'] || array_sum($ps_interests) != $r['ps_interest'] || count($ps_principals) != $r['ps_count']) && false)
				{
					flash_message("error", "The new payment schedule is differing from the existing installments. If you want to edit the installments use the Payment Schedule module.");
					$submission_error = true;
				}
			}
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
			/* depreacted on 27062015
			$account_number_prefix = $this->db->get_first("SELECT account_number_prefix FROM disbursements ORDER BY id DESC LIMIT 1");
			if(!$account_number_prefix) $account_number_prefix = $this->db->get_first("SELECT value FROM `options` WHERE name = 'account_number_prefix'");
			$account_number_suffix = $this->db->get_first("SELECT account_number_suffix FROM disbursements ORDER BY id DESC LIMIT 1");
			if(!$account_number_suffix) $account_number_suffix = $this->db->get_first("SELECT value FROM `options` WHERE name = 'account_number_suffix'");
			
			$number = $this->db->get_first("SELECT REPLACE(REPLACE(account_number, IFNULL('$account_number_prefix', 0), ''), IFNULL('$account_number_suffix', 0), '') FROM disbursements ORDER BY id DESC LIMIT 1") + 1;
			if($number == 1) $number = get_option('account_number_start');
			$width = get_option("account_number_width") ? get_option("account_number_width") : 0;
			$account_number = get_option("account_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("account_number_suffix");
			*/
			$this->set_input("account_number" , get_next_account_number());
			//echo $this->get_input("account_number");
		}
		
		if($this->called_method == "edit")
		{
			$id = $_GET['id'];
			$sql = "
			SELECT 
			
			b1.uid as b1_uid, b1.identification_type_id as b1_identification_type_id, b1.name as b1_name, d.borrower_annual_income as b1_annual_income, b1.dob as b1_dob, b1.country_id as b1_country_id, b1.blk as b1_blk, b1.level as b1_level, b1.street as b1_street, b1.unit as b1_unit, b1.building as b1_building, b1.pincode as b1_pincode, b1.address1 as b1_address1, b1.address2 as b1_address2, b1.hand_phone as b1_hand_phone, b1.home_phone as b1_home_phone, b1.work_phone as b1_work_phone, b1.sms_phone as b1_sms_phone, b1.email as b1_email, b1.company as b1_company, b1.designation as b1_designation, b1.borrower_type_id as b1_borrower_type_id, b1.nok_name as b1_nok_name, b1.nok_contact as b1_nok_contact, b1.nok_relation as b1_nok_relation, b1.remarks as b1_remarks, b1.borrower_remarks as b1_borrower_remarks, d.borrower_bank_account_number as b1_bank_account_number, d.giro_bank as b1_giro_bank, d.giro_branch as b1_giro_branch, 
			
			b2.uid as b2_uid, b2.identification_type_id as b2_identification_type_id, b2.name as b2_name, b2.annual_income as b2_annual_income, b2.dob as b2_dob, b2.country_id as b2_country_id, b2.blk as b2_blk, b2.level as b2_level, b2.street as b2_street, b2.unit as b2_unit, b2.building as b2_building, b2.pincode as b2_pincode, b2.address1 as b2_address1, b2.address2 as b2_address2, b2.hand_phone as b2_hand_phone, b2.home_phone as b2_home_phone, b2.work_phone as b2_work_phone, b2.sms_phone as b2_sms_phone, b2.email as b2_email, b2.company as b2_company, b2.designation as b2_designation, b2.nok_name as b2_nok_name, b2.nok_contact as b2_nok_contact, b2.nok_relation as b2_nok_relation, b2.remarks as b2_remarks, b2.borrower_remarks as b2_borrower_remarks, 
			
			bc.company_name as bc_company_name, bc.incorporation_date as bc_incorporation_date, bc.incorporation_number as bc_incorporation_number, bc.incorporation_address as bc_incorporation_address, bc.country_id as bc_country_id, bc.contact_person as bc_contact_person, bc.designation as bc_designation, bc.uid as bc_uid, bc.identification_type_id as bc_identification_type_id, 
			
			s1.uid as s1_uid, s1.identification_type_id as s1_identification_type_id, s1.name as s1_name, s1.annual_income as s1_annual_income, s1.dob as s1_dob, s1.country_id as s1_country_id, s1.blk as s1_blk, s1.level as s1_level, s1.street as s1_street, s1.unit as s1_unit, s1.building as s1_building, s1.pincode as s1_pincode, s1.address1 as s1_address1, s1.address2 as s1_address2, s1.hand_phone as s1_hand_phone, s1.home_phone as s1_home_phone, s1.work_phone as s1_work_phone, s1.sms_phone as s1_sms_phone, s1.email as s1_email, s1.company as s1_company, s1.designation as s1_designation, 
			
			s2.uid as s2_uid, s2.identification_type_id as s2_identification_type_id, s2.name as s2_name, s2.annual_income as s2_annual_income, s2.dob as s2_dob, s2.country_id as s2_country_id, s2.blk as s2_blk, s2.level as s2_level, s2.street as s2_street, s2.unit as s2_unit, s2.building as s2_building, s2.pincode as s2_pincode, s2.address1 as s2_address1, s2.address2 as s2_address2, s2.hand_phone as s2_hand_phone, s2.home_phone as s2_home_phone, s2.work_phone as s2_work_phone, s2.sms_phone as s2_sms_phone, s2.email as s2_email, s2.company as s2_company, s2.designation as s2_designation, 
			
			d.id as did, d.account_number, d.Remarks, d.un_search_remarks, d.un_search_datetime, d.giro_account_number as giro_account_number, d.security_details, 
			ap.date as application_date, ap.loan_purpose_id, ap.loan_type_id, 
			voucher_number, d.application_id, d.amount, d.date as disbursement_date, transaction_number, interest_rate, interest_frequency_id, payment_frequency_id,  interest_calculation_method_id, installment_count, late_interest_rate, first_payment_date, second_payment_date, payment_type_id, book_id, language_code, book_amount, book_amount1, book_id1, payment_type_id1, voucher_number1, acceptance_fee, late_repayment_fee, legal_fee, renewal_fee, contract_variation_fee, cheque_dishonour_fee, termination_fee, acceptance_fee_percent, renewal_fee_percent, late_fee, late_fee_percent, contract_variation_fee_percent, cheque_dishonour_fee_percent, termination_fee_percent, legal_fee_percent, late_repayment_fee_percent
			
			FROM applications ap 
			LEFT JOIN disbursements d ON ap.id = d.application_id 
			LEFT JOIN borrowers b1 ON ap.borrower_id = b1.id 
			LEFT JOIN borrowers_corporate bc ON b1.id = bc.borrower_id 
			LEFT JOIN co_borrowers cb ON cb.application_id = ap.id 
			LEFT JOIN borrowers b2 ON cb.borrower_id = b2.id 
			LEFT JOIN borrowers s1 ON ap.new_surety_id = s1.id 
			LEFT JOIN co_sureties cs ON cs.application_id = ap.id 
			LEFT JOIN borrowers s2 ON cs.surety_id = s2.id 
			
			WHERE ap.id = $id;
			";
			//die($sql);
			$result = $this->db->query($sql);
			if(mysqli_num_rows($result) == 1)
			{
				$r = mysqli_fetch_assoc($result);

				$dcd = get_disbursement_contact_details($r['did']);
				
				$application1_account_number = $r['account_number'];
				$application1_date = showdate($r['application_date'], get_option('date_input_format' , '%d-%b-%Y'));
				$application1_loan_purpose_id = $r['loan_purpose_id'];
				$application1_loan_type_id = $r['loan_type_id'];
				
				$disbursement1_date = showdate($r['disbursement_date'], get_option('date_input_format' , '%d-%b-%Y'));
				$disbursement1_amount = $r['amount'];
				$disbursement1_transaction_number = $r['transaction_number'];
				$disbursement1_installment_count = $r['installment_count'];
				$disbursement1_first_payment_date = showdate($r['first_payment_date'], get_option('date_input_format' , '%d-%b-%Y'));
				$disbursement1_second_payment_date = showdate($r['second_payment_date'], get_option('date_input_format' , '%d-%b-%Y'));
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
				$disbursement1_payment_frequency_id = $r['payment_frequency_id'];
				$disbursement1_Remarks = $r['Remarks'];
				$disbursement1_un_search_remarks = $r['un_search_remarks'];
				$disbursement1_un_search_datetime = $r['un_search_datetime'];
				$disbursement1_giro_account_number = $r['giro_account_number'];
				$disbursement1_security_details = $r['security_details'];
				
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
				
				if($r['b1_borrower_type_id'] != "2")
				{
					$borrower1_uid = $r['b1_uid'];
					$borrower1_identification_type_id = $r['b1_identification_type_id'];
					$borrower1_name = $r['b1_name'];
					$borrower1_annual_income = $r['b1_annual_income'];
					$borrower1_dob = showdate($r['b1_dob'], get_option('date_input_format' , '%d-%b-%Y'));
					$borrower1_country_id = $r['b1_country_id'];
					$borrower1_blk = $r['b1_blk'];
					$borrower1_level = $r['b1_level'];
					$borrower1_street = $r['b1_street'];
					$borrower1_unit = $r['b1_unit'];
					$borrower1_building = $r['b1_building'];
					$borrower1_pincode = $dcd['b1']['pincode'] ? $dcd['b1']['pincode'] : $r['b1_pincode'];
					$borrower1_address1 = $dcd['b1']['address1'] ? $dcd['b1']['address1'] : $r['b1_address1'];
					$borrower1_address2 = $dcd['b1']['address2'] ? $dcd['b1']['address2'] : $r['b1_address2'];
					$borrower1_hand_phone = $dcd['b1']['hand_phone'] ? $dcd['b1']['hand_phone'] : $r['b1_hand_phone'];
					$borrower1_home_phone = $dcd['b1']['home_phone'] ? $dcd['b1']['home_phone'] : $r['b1_home_phone'];
					$borrower1_work_phone = $dcd['b1']['work_phone'] ? $dcd['b1']['work_phone'] : $r['b1_work_phone'];
					$borrower1_sms_phone = $dcd['b1']['sms_phone'] ? $dcd['b1']['sms_phone'] : $r['b1_sms_phone'];
					$borrower1_email = $dcd['b1']['email'] ? $dcd['b1']['email'] : $r['b1_email'];
					$borrower1_company = $dcd['b1']['company'] ? $dcd['b1']['company'] : $r['b1_company'];
					$borrower1_designation = $dcd['b1']['designation'] ? $dcd['b1']['designation'] : $r['b1_designation'];
					$borrower1_nok_name = $r['b1_nok_name'];
					$borrower1_nok_contact = $r['b1_nok_contact'];
					$borrower1_nok_relation = $r['b1_nok_relation'];
					$borrower1_remarks = $r['b1_remarks'];
					$borrower1_borrower_remarks = $r['b1_borrower_remarks'];

					$borrower1_bank_account_number = $r['b1_bank_account_number'];
					$borrower1_giro_bank = $r['b1_giro_bank'];
					$borrower1_giro_branch = $r['b1_giro_branch'];
				}
				else
				{
					$corporate_borrower1_company_name = $r['bc_company_name'];
					$corporate_borrower1_incorporation_date = showdate($r['bc_incorporation_date'], get_option('date_input_format' , '%d-%b-%Y'));
					$corporate_borrower1_incorporation_number = $r['bc_incorporation_number'];
					$corporate_borrower1_incorporation_address = $r['bc_incorporation_address'];
					$corporate_borrower1_country_id = $r['bc_country_id'];
					$corporate_borrower1_contact_person = $r['bc_contact_person'];
					$corporate_borrower1_designation = $r['bc_designation'];
					$corporate_borrower1_uid = $r['bc_uid'];
					$corporate_borrower1_identification_type_id = $r['bc_identification_type_id'];

					$corporate_borrower1_pincode = $dcd['b1']['pincode'] ? $dcd['b1']['pincode'] : $r['b1_pincode'];
					$corporate_borrower1_annual_income = $r['b1_annual_income'];
					
					$corporate_borrower1_hand_phone = $dcd['b1']['hand_phone'] ? $dcd['b1']['hand_phone'] : $r['b1_hand_phone'];
					$corporate_borrower1_home_phone = $dcd['b1']['home_phone'] ? $dcd['b1']['home_phone'] : $r['b1_home_phone'];
					$corporate_borrower1_work_phone = $dcd['b1']['work_phone'] ? $dcd['b1']['work_phone'] : $r['b1_work_phone'];
					$corporate_borrower1_sms_phone = $dcd['b1']['sms_phone'] ? $dcd['b1']['sms_phone'] : $r['b1_sms_phone'];
				}
				
				$borrower2_uid = $r['b2_uid'];
				$borrower2_identification_type_id = $r['b2_identification_type_id'];
				$borrower2_name = $r['b2_name'];
				$borrower2_annual_income = $r['b2_annual_income'];
				$borrower2_dob = showdate($r['b2_dob'], get_option('date_input_format' , '%d-%b-%Y'));
				$borrower2_country_id = $r['b2_country_id'];
				$borrower2_blk = $r['b2_blk'];
				$borrower2_level = $r['b2_level'];
				$borrower2_street = $r['b2_street'];
				$borrower2_unit = $r['b2_unit'];
				$borrower2_building = $r['b2_building'];
				$borrower2_pincode = $dcd['b2']['pincode'] ? $dcd['b2']['pincode'] : $r['b2_pincode'];
				$borrower2_address1 = $dcd['b2']['address1'] ? $dcd['b2']['address1'] : $r['b2_address1'];
				$borrower2_address2 = $dcd['b2']['address2'] ? $dcd['b2']['address2'] : $r['b2_address2'];
				$borrower2_hand_phone = $dcd['b2']['hand_phone'] ? $dcd['b2']['hand_phone'] : $r['b2_hand_phone'];
				$borrower2_home_phone = $dcd['b2']['home_phone'] ? $dcd['b2']['home_phone'] : $r['b2_home_phone'];
				$borrower2_work_phone = $dcd['b2']['work_phone'] ? $dcd['b2']['work_phone'] : $r['b2_work_phone'];
				$borrower2_sms_phone = $dcd['b2']['sms_phone'] ? $dcd['b2']['sms_phone'] : $r['b2_sms_phone'];
				$borrower2_email = $dcd['b2']['email'] ? $dcd['b2']['email'] : $r['b2_email'];
				$borrower2_company = $dcd['b2']['company'] ? $dcd['b2']['company'] : $r['b2_company'];
				$borrower2_designation = $dcd['b2']['designation'] ? $dcd['b2']['designation'] : $r['b2_designation'];
				$borrower2_nok_name = $r['b2_nok_name'];
				$borrower2_nok_contact = $r['b2_nok_contact'];
				$borrower2_nok_relation = $r['b2_nok_relation'];
				$borrower2_remarks = $r['b2_remarks'];
				$borrower2_borrower_remarks = $r['b2_borrower_remarks'];
				
				$surety1_uid = $r['s1_uid'];
				$surety1_identification_type_id = $r['s1_identification_type_id'];
				$surety1_name = $r['s1_name'];
				$surety1_annual_income = $r['s1_annual_income'];
				$surety1_dob = showdate($r['s1_dob'], get_option('date_input_format' , '%d-%b-%Y'));
				$surety1_country_id = $r['s1_country_id'];
				$surety1_blk = $r['s1_blk'];
				$surety1_level = $r['s1_level'];
				$surety1_street = $r['s1_street'];
				$surety1_unit = $r['s1_unit'];
				$surety1_building = $r['s1_building'];
				$surety1_pincode = $dcd['s1']['pincode'] ? $dcd['s1']['pincode'] : $r['s1_pincode'];
				$surety1_address1 = $dcd['s1']['address1'] ? $dcd['s1']['address1'] : $r['s1_address1'];
				$surety1_address2 = $dcd['s1']['address2'] ? $dcd['s1']['address2'] : $r['s1_address2'];
				$surety1_hand_phone = $dcd['s1']['hand_phone'] ? $dcd['s1']['hand_phone'] : $r['s1_hand_phone'];
				$surety1_home_phone = $dcd['s1']['home_phone'] ? $dcd['s1']['home_phone'] : $r['s1_home_phone'];
				$surety1_work_phone = $dcd['s1']['work_phone'] ? $dcd['s1']['work_phone'] : $r['s1_work_phone'];
				$surety1_sms_phone = $dcd['s1']['sms_phone'] ? $dcd['s1']['sms_phone'] : $r['s1_sms_phone'];
				$surety1_email = $dcd['s1']['email'] ? $dcd['s1']['email'] : $r['s1_email'];
				$surety1_company = $dcd['s1']['company'] ? $dcd['s1']['company'] : $r['s1_company'];
				$surety1_designation = $dcd['s1']['designation'] ? $dcd['s1']['designation'] : $r['s1_designation'];
				
				$surety2_uid = $r['s2_uid'];
				$surety2_identification_type_id = $r['s2_identification_type_id'];
				$surety2_name = $r['s2_name'];
				$surety2_annual_income = $r['s2_annual_income'];
				$surety2_dob = showdate($r['s2_dob'], get_option('date_input_format' , '%d-%b-%Y'));
				$surety2_country_id = $r['s2_country_id'];
				$surety2_blk = $r['s2_blk'];
				$surety2_level = $r['s2_level'];
				$surety2_street = $r['s2_street'];
				$surety2_unit = $r['s2_unit'];
				$surety2_building = $r['s2_building'];
				$surety2_pincode = $dcd['s2']['pincode'] ? $dcd['s2']['pincode'] : $r['s2_pincode'];
				$surety2_address1 = $dcd['s2']['address1'] ? $dcd['s2']['address1'] : $r['s2_address1'];
				$surety2_address2 = $dcd['s2']['address2'] ? $dcd['s2']['address2'] : $r['s2_address2'];
				$surety2_hand_phone = $dcd['s2']['hand_phone'] ? $dcd['s2']['hand_phone'] : $r['s2_hand_phone'];
				$surety2_home_phone = $dcd['s2']['home_phone'] ? $dcd['s2']['home_phone'] : $r['s2_home_phone'];
				$surety2_work_phone = $dcd['s2']['work_phone'] ? $dcd['s2']['work_phone'] : $r['s2_work_phone'];
				$surety2_sms_phone = $dcd['s2']['sms_phone'] ? $dcd['s2']['sms_phone'] : $r['s2_sms_phone'];
				$surety2_email = $dcd['s2']['email'] ? $dcd['s2']['email'] : $r['s2_email'];
				$surety2_company = $dcd['s2']['company'] ? $dcd['s2']['company'] : $r['s2_company'];
				$surety2_designation = $dcd['s2']['designation'] ? $dcd['s2']['designation'] : $r['s2_designation'];
				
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
				address2
				hand_phone
				home_phone
				work_phone
				sms_phone
				email*/
			}
			
			$sql = "SELECT date, principal, interest FROM payment_schedule WHERE application_id = '$id' AND deleted = 0";
			$result = $this->db->query($sql);
			if(mysqli_num_rows($result))
			{
				while($r = mysqli_fetch_assoc($result))
				{
					$payment_schedule1_date[] = showdate($r['date'], get_option('date_input_format' , '%d-%b-%Y'));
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
				if($controller != "application")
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
						unset($o->input_controls[0]['Other fee/amounts']);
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
							(($controller == "borrower" || $controller == "surety") && $name == "blacklisted" || $name == "blacklist_reason_id" || $name == "alternate_email" || $name == "image" || $name == "address1b") || 
							(($controller == "disbursement") && $name == "bad_debt" || $name == "print" || $name == "bad_debt_reason" || $name == "acceptance_fee" || $name == "renewal_fee" || $name == "legal_fee") || 
							(($controller == "loan_plan") && ($name == "name" || $name == "acceptance_fee_percent" || $name == "renewal_fee_percent" || $name == "amount" || $name == "installments" || $name == "book_id" || $name == "payment_type_id" || $name == "first_payment_date" || $name == "payment_frequency_id" || $name == "legal_fee_percent"))
							)
							continue;
							
							if((get_option('single_book_disbursements') && $controller == "disbursement") && ($name == "book_id1" || $name == "book_amount1" || $name == "payment_type_id1" || $name == "transaction_number1"))
							continue;
							
							//Determine colspan
							//$name == "book_id"
							$colspan = 2;
							if(($name == "country_id" && $controller != "corporate_borrower") || $name == "uid" || $name == "account_number" || $name == "loan_plan_id" || $name == "address1" || $name == "address2" || $name == "incorporation_address" || $name == "company_name" || $name == "email_deprecated" || $name == "giro_branch" || $name == "borrower_remarks" || $name == "Remarks" || $name == "irr" || $name == "security_details" || ($name == "designation" && $controller == "borrower"))
							{
								$colspan = 5;
							}
							if(($name == "date" || $name == "principal" || $name == "interest") && $controller == "payment_schedule")
							{
								$colspan = 1;
							}
							
							if($name == "uid") { $extra = "<input type=\"button\" name=\"uid_search\" class=\"uid_search\" value=\"SEARCH\" />"; }
							else if($name == "giro_branch" && $controller == "borrower") { $extra = "<input type=\"button\" name=\"nok\" class=\"nok\" value=\"NOK\" />"; }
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
		$this->load_view('application/add1', $data);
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
		lt.name as ap_type, 
		bc.contact_person as b_contact_person 
		
		FROM 
		applications ap 
		LEFT JOIN borrowers b ON ap.borrower_id=b.id 
		LEFT JOIN borrowers_corporate bc ON b.id = bc.borrower_id 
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
		//die($sql);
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
			$b_contact_person = $r['b_contact_person'];
			$b_sign_name = $b_contact_person ? $b_contact_person : $b_name;
			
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
			.signatures {padding: 10px; padding-top: 0;}
		
			h1 {text-align: center; font-size: 15pt; }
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
		<table cellpadding=\"0\">
			<tr>
				<th>Application Date: $ap_date</th>
				<th>$ap_status Date: $ap_status_date</th>
				<th>Account Number: $account_number</th>
			</tr>
		</table>
		<table class=\"listing\" cellpadding=\"3\">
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
				<td colspan=\"3\"> $b_contact_person </td>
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
		<table class=\"listing\" cellpadding=\"3\" nobr=\"true\">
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
				<th>Surety's Annual Income / Loan Required: </th>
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
		<table class=\"listing\" cellpadding=\"3\" style=\"page-break-after: always;\">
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
			<table class=\"listing\" cellpadding=\"3\" style=\"border: 0 none; margin-bottom: 0;\">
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
						$b_sign_name<br />$b_uid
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
	
	/*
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
	*/
	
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
	
	function loan_summary()
	{
		$application_id = $this->db->mres($_GET['application_id']);
		$date = $_GET['date'];
		$date = iso_date($date, get_option('date_input_format' , '%d-%m-%Y'));
		
		
		$sql = "
		SELECT 
		b.name as borrower, b1.name as surety, d.amount, d.date, a.name as agent,
		(SELECT date FROM payment_schedule WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as maturity_date, 
		d.amount - (SELECT SUM(principal) FROM repayments WHERE application_id = ap.id AND cheque_dishonour != 1 AND deleted = 0) as os_principal, 
		(SELECT SUM(interest) FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND deleted = 0) - (SELECT SUM(interest) FROM repayments WHERE application_id = ap.id AND cheque_dishonour != 1 AND deleted = 0) as os_interest, 
		(SELECT SUM(amount) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != 1 AND deleted = 0) - d.amount as profit, 
		(SELECT SUM(r1.amount) FROM repayments r1 LEFT JOIN applications ap1 ON r1.application_id = ap1.id WHERE ap1.borrower_id = ap.borrower_id AND cheque_dishonour != 1 AND r1.deleted = 0) - (SELECT SUM(d1.amount) FROM disbursements d1 LEFT JOIN applications ap1 ON d1.application_id = ap1.id WHERE ap1.borrower_id = ap.borrower_id) as total_profit
		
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
			$r['maturity_date'] = showdate($r['maturity_date'], get_option('date_display_format' , '%d-%b-%Y'));
			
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
						<tr>
							<td>Profit on this loan</td>
							<td>{$r['profit']}</td>
						</tr>
						<tr>
							<td>Total Profit from Customer</td>
							<td>{$r['total_profit']}</td>
						</tr>
					</table>
				</div>
				";
		}
		die($string);
	}
	
	function consolidation_summary()
	{
		$application_id = $this->db->mres($_GET['application_id']);
		$date = date('Y-m-d');
		
		$format = get_format_hint(get_option('date_input_format' , '%d-%m-%Y'));
		$jquery_format = str_replace('yy' , 'y' , $format);
		
		#Get os installment summation - different from os amount - part payments is the reason
		$sql = "SELECT SUM(principal) as principal_paid, SUM(interest) as interest_paid FROM repayments WHERE application_id = '$application_id' AND cheque_dishonour != 1 AND deleted = 0";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) == 1)
		{
			$r = mysqli_fetch_assoc($result);
			$principal_paid = $r['principal_paid'];
			$interest_paid = $r['interest_paid'];
			
			$result = $this->db->query("SELECT * FROM payment_schedule WHERE application_id = '$application_id' WHERE skip = '0' AND deleted = 0 ORDER BY date ASC");
			if(mysqli_num_rows($result) > 0)
			{
				while($r = mysqli_fetch_assoc($result))
				{
					if($principal_paid > $r['principal']) $principal_paid = $principal_paid - $r['principal'];
					if($interest_paid > $r['interest']) $interest_paid = $interest_paid - $r['interest'];
				}
			}
			if($principal_paid > 0) $principal_notice = "(\$$principal_paid paid as part principal payment of an installment)";
			if($interest_paid > 0) $interest_notice = "(\$$interest_paid paid as part interest payment of an installment)";
		}
		
		
		$sql = "
		SELECT 
		b.name as borrower, d.amount, d.date, 
		(SELECT date FROM payment_schedule WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as maturity_date, 
		d.amount - (SELECT SUM(principal) FROM repayments WHERE application_id = ap.id AND deleted = 0) as os_principal, 
		(SELECT SUM(interest) FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND deleted = 0) - (SELECT SUM(interest) FROM repayments WHERE application_id = ap.id AND deleted = 0) as os_interest, 
		(SELECT date FROM payment_schedule WHERE date > '$date' and application_id = ap.id AND deleted = 0 ORDER BY date LIMIT 1) as next_ps_date, 
		tf.name as payment_interval
		
		FROM applications ap 
		LEFT JOIN disbursements d ON ap.id = d.application_id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id
		
		WHERE ap.id = '$application_id'
		";
		//die($sql);
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) == 1)
		{
			$r = mysqli_fetch_assoc($result);
			
			$r['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			$r['next_ps_date'] = showdate($r['next_ps_date'], get_option('date_display_format' , '%d-%b-%Y'));
			$r['maturity_date'] = showdate($r['maturity_date'], get_option('date_display_format' , '%d-%b-%Y'));;
			
			$this->load->helper("due");
			$due = due($application_id, $date);
			
			$os_installment_principal = $r['os_principal'] + $principal_paid;
			$os_installment_interest = $r['os_interest'] + $interest_paid;
			
			$string = "
				<div id=\"loan_summary\">
					<h4>Loan Summary</h4><br />
					<table class='normal'>
						<tr>
							<td>Customer</td>
							<td>{$r['borrower']}</td>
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
							<td>Next Payment Schedule Date</td>
							<td id=\"next_ps_date\" data-format=\"$jquery_format\">{$r['next_ps_date']}</td>
						</tr>
						<tr>
							<td>Payment Frequency</td>
							<td id=\"payment_frequency\">{$r['payment_interval']}</td>
						</tr>
						<tr>
							<td>Total OS Principal</td>
							<td>{$r['os_principal']}</td>
						</tr>
						<tr>
							<td>Total OS Interest</td>
							<td>{$r['os_interest']}</td>
						</tr>
						<tr>
							<td>Total OS Late Fee</td>
							<td>{$due['late_fee']}</td>
						</tr>
						<tr>
							<td>Total OS Late Interest</td>
							<td>{$due['late_interest']}</td>
						</tr>
						<tr>
							<td>OS Installment Principal</td>
							<td><span id=\"total_os_principal\">$os_installment_principal</span> $principal_notice</td>
						</tr>
						<tr>
							<td>OS Installment Interest</td>
							<td><span id=\"total_os_interest\">$os_installment_interest</span> $interest_notice</td>
						</tr>
					</table>
				</div>
				";
		}
		die($string);
	}
	
	function do_before_delete($id)
	{
		$this->load->helper("loan");
		quarter_check("applications", $id); daily_check("applications", $id);
		
		$account_number = $this->db->get_first("SELECT d.account_number FROM applications ap LEFT JOIN disbursements d ON ap.id = d.application_id WHERE ap.id = '$id'");
		if($account_number)
		{
			$disbursement_count = $this->db->get_first("SELECT COUNT(id) FROM disbursements WHERE application_id = '$id'");
			$repayment_count = $this->db->get_first("SELECT COUNT(id) FROM repayments WHERE application_id = '$id'");
			//$payment_schedule_count = $this->db->get_first("SELECT COUNT(id) FROM payment_schedule WHERE application_id = '$id'");
			if($disbursement_count || $repayment_count)
			{
				$flash_message = "Account number $account_number has $disbursement_count disbursements, $repayment_count repayments attached to it, hence it cannot be deleted.";
				flash_message("error", $flash_message);
				goback();
			}
			
			// if(!$this->db->query("DELETE FROM vouchers WHERE account_number = '$account_number' AND pay_type != 'O'"))
			if(!$this->db->query("UPDATE vouchers SET deleted = 1 WHERE account_number = '$account_number' AND pay_type != 'O'"))
			{
				flash_message("error", "Failed to delete vouchers for $account_number");
				goback();
			}
		}
	}
	
	function assign_agent($params)
	{
		$ids = $_POST['id'];
		$agent_id = P('agent_id');
		if(!count($ids))
		{
			flash_message("error", "No Entries Selected.");
			goback();
		}
		elseif(!$agent_id)
		{
			flash_message("error", "No Agent Selected.");
			goback();
		}
		else
		{
			$ids = "'" . implode("', '", $ids) . "'";
			$vt_user_id = $this->db->get_first("SELECT vt_user_id FROM agents WHERE id = '$agent_id'");
			if($this->db->query("UPDATE applications SET vt_user_id = '$vt_user_id' WHERE id IN ($ids)"))
			{
				flash_message("Agent Assigned Successfully.");
				goback();
			}
			else
			{
				flash_message("error", "Failed to assign agent.");
				goback();
			}
			
		}
	}
	
	function submit_to_mlas($id)
	{
		$mlas_api_key = $this->db->get_first("SELECT secret_key FROM api_connections WHERE name = 'MLAS'");
		
		$ids = count($_POST['id']) ? $_POST['id'] : array($id);
		//die(var_dump($ids));
		
		$id_clause = "'".implode("', '", $ids)."'";
		//Get loan and borrower details
		$sql = "SELECT b.name as borrower, b.uid, b.identification_type_id, d.amount, d.date, d.account_number
		FROM applications ap 
		LEFT JOIN disbursements d ON ap.id = d.application_id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id
		WHERE ap.id IN ($id_clause)
		";
		//die($sql);
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) >= 1)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$r['api_key'] = $mlas_api_key;
				$params[] = $r;
				
			}
		}
		//die(print_r($params));
		
		$this->api = $this->load->library('form/Api_request');
		$this->api->set_url('http://www.moneylenders.sg/members/credit_app/ins/index.php/' , $mlas_api_key);
		
		$request_object = array(
			'controller' => 'loan' , 
			'method' => 'remote_insert' , 
			'params' => $params, 
		);
		//var_dump($request_object);
		$status = json_decode($this->api->request($request_object), true);
		//die(var_dump($status));
		if($status['true']) flash_message("success", "Account numbers " . implode(", ", $status['true']) . " submitted to MLAS successfully");
		if($status['false']) flash_message("error", "Account numbers " . implode(", ", $status['false']) . " could not be submitted to MLAS successfully");
		foreach($status['true'] as $an)
		{
			if(!$this->db->query("UPDATE applications ap LEFT JOIN disbursements d ON ap.id = d.application_id SET mlas_submission = '1' WHERE d.account_number = '$an'"))
			{
				flash_message("error", "Could not mark $an as submitted");
			}
		}
		goback();
	}
}
//End
