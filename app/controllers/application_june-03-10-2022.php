<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	application Module
	
*/
class application_june extends form
{	
	function __construct()
	{
		parent::form('applications');
		
		load_helper("loan");
		load_helper("voucher");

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
			"corporate_borrower" => array('table' => 'borrowers', 'count' => 1),  
			"surety" => array('table' => 'borrowers', 'count' => 4), 
			"application" => array('table' => 'applications', 'count' => 1), 
			"disbursement" => array('table' => 'disbursements', 'count' => 1), 
			"loan_plan" => array('table' => 'loan_plans', 'count' => 1), 
			// "payment_schedule" => array('table' => array('payment_schedule', 'corporate_borrower'), 'count' => 1), 
			"payment_schedule" => array('table' => 'payment_schedule', 'count' => 1), 
		);

		
		/* Processing Submission */
		if($this->form_submitted() || P('source') == "giveloan")
		{
			if(P('regs') == 'oct2015')
				$custom_validate = $this->custom_validate_oct2015();
			else
				$custom_validate = $this->custom_validate();
			
			
			//(2016-03-29)Ryan: If the borrower of a loan was also the borrower of the previous loan, and the loan amount of the new loan is same as that of the previous loan, stop the disbursement.
			/* if(!$custom_validate && get_option('check_previous_loan_disbursed'))
			{
				if(P('corporate_borrower1_uid'))
				{
					$borrower_uid = P('corporate_borrower1_uid');
					$borrower_type_id = "2";
				}
				else
				{
					$borrower_uid = P('borrower1_uid');
					$borrower_type_id = "1";
				}
				
				$last_loan_application = $this->db->get_row("SELECT b1.uid as b1_uid, b1.borrower_type_id as b1_borrower_type_id, ap.amount 
					FROM applications ap 
					LEFT JOIN borrowers b1 ON ap.borrower_id = b1.id 
					ORDER BY ap.id DESC LIMIT 1;");
					
				if($last_loan_application && $last_loan_application['b1_uid'] == $borrower_uid && $last_loan_application['b1_borrower_type_id'] == $borrower_type_id && $last_loan_application['amount'] == P('disbursement1_amount'))
				{
					flash_message("error", "Duplicated Loan Entry prevented from disbursed due to spam.");
					$custom_validate = true;
				}
			} */

			if(!$custom_validate)
			{
				#Some on the fly auto variables like creator_id and application_amount to be saved in applications table
				$application_owner = session_get('uid');
				if(implode(", ", session_get('roles')) == "Sub Agent" || implode(", ", session_get('roles')) == "Sub Agent 1" || implode(", ", session_get('roles')) == "Sub Agent 2" || implode(", ", session_get('roles')) == "Sub Agent 3" || implode(", ", session_get('roles')) == "Sub Agent 4")
				{
					$application_owner = $this->db->get_first("SELECT parent_id FROM vt_users WHERE id = '$application_owner'");
				}
				$_POST['application1_created_by'] = $_POST['disbursement1_created_by'] = session_get('uid');
				
				$_POST['application1_vt_user_id'] = $_POST['disbursement1_vt_user_id'] = $application_owner;
				$_POST['application1_amount'] = $_POST['disbursement1_amount'];
				$_POST['application1_loan_status_date'] = $_POST['application1_date'];
				$_POST['application1_loan_status_id'] = "1";
				
				$_POST['disbursement1_account_number_prefix'] = get_option('account_number_prefix');
				$_POST['disbursement1_account_number_suffix'] = get_option('account_number_suffix');
				$_POST['application1_LonPro'] = $_POST["LonPro"];
				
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
				$this->db->query("LOCK TABLES applications WRITE, disbursements WRITE, loan_plans WRITE, borrowers WRITE, payment_schedule WRITE, vouchers WRITE, books WRITE, ledgers WRITE, repayments WRITE, borrowers_corporate WRITE, co_borrowers WRITE, co_sureties WRITE, `options` WRITE, o WRITE, agents WRITE, disbursement_contact_details WRITE;");
				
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
									$insert_fields = array('borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'blk', 'level', 'unit', 'street', 'building', 'pincode', 'business_pincode', 'company', 'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 'nok_name', 'nok_contact', 'nok_relation', 'remarks', 'sms_subscription', 'image', 'borrower_remarks', 
										'bank_account_number', 'giro_bank_id', 'giro_branch', 
										'giro_account_number', 'giro_approval_date', 'dda_number', 'property_ownership', 
										'gender', 'country_address_id', 'ethnic_group_id', 'specialisation_code', 'position_code', 'other_specialisation',
										'business_type_id', 'LonCon', 'ProTyp','acra_pos_id','ConCtyCode',
										);
									#Insert values for borrowers
									$update_values = array();
									foreach($insert_fields as $f)
									{
										if($f == "sms_subscription") $v = $insert_values[] = "1";
										else if($f == 'dob' || $f == 'giro_approval_date') $v = $insert_values[] = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y') );
										else if($f == "borrower_type_id") $v = $insert_values[] = "1";
										else if($f == "image") {
											if(empty($_POST[$prefix."image"])){
												$v = $insert_values[] = '';
											}
											else if(strpos($_POST[$prefix."image"], '.jpeg') || strpos($_POST[$prefix."image"], '.jpg') == true){
												$v = $insert_values[] = $_POST[$prefix."image"];
											}
											else{
												$encoded_data = $_POST[$prefix."image"]; 
								    			$binary_data = base64_decode( $encoded_data );
											    // save to server (beware of permissions)
											    $file_name_rename = rand(1, 100000000000);
											    $new_file = "borrower_".$file_name_rename.'.jpg';
											    $pathh = "files/borrower_images/";
											    $result = file_put_contents( $pathh.$new_file, $binary_data );
											    $v = $insert_values[] = $new_file;
											}
											
										
										}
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
									$insert_fields = array('borrower_type_id', 'name', 'address1', 'country_id', 'uid', 'hand_phone', 'work_phone', 'identification_type_id', 'pincode', 'annual_income', 'country_address_id', 'image','blk', 'unit', 'street', 'building','business_type_id', 'LonCon', 'ProTyp','acra_pos_id','ConCtyCode','email');
									#Insert values for borrowers
									$update_values = array();
									foreach($insert_fields as $f)
									{
										if($f == 'name') $v = $insert_values[] = $this->db->mres(P($prefix."company_name"));
										else if($f == 'borrower_type_id') $v = $insert_values[] = "2";
										else if($f == 'address1') $v = $insert_values[] = $this->db->mres(P($prefix."incorporation_address"));
										else if($f=='image'){
											//die($prefix."_image");
											//IT MEANS, IN EDIT MODE, USER DID NOT UPDATE HIS PHOTO
											if (empty($_POST[$prefix."image"])) {
											    $v = $insert_values[] = '';
											}
											else if(strpos($_POST[$prefix."image"], '.jpeg') || strpos($_POST[$prefix."image"], '.jpg') == true){
												$v = $insert_values[] = $_POST[$prefix."image"];
											}
											else{
													$encoded_data = $_POST[$prefix."image"]; 
									    			$binary_data = base64_decode( $encoded_data );
												    // save to server (beware of permissions)
												    $file_name_rename = rand(1, 100000000000);
												    $new_file = "borrower_".$file_name_rename.'.jpg';
												    $pathh = "files/borrower_images/";
												    $result = file_put_contents( $pathh.$new_file, $binary_data );
												    $v = $insert_values[] = $new_file;
													
											}
											
										}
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
									$insert_fields = array('account_number', 'date', 'amount', 'loan_purpose_id', 'loan_type_id', 'LonPro', 'loan_status_id', 'loan_status_date', 'vt_user_id', 'borrower_id', 'new_surety_id', 'surety2_id', 'surety3_id', 'surety4_id', 'created_by',
															'model_desc', 'model_desc2', 'model_desc3', 'model_desc4', 'model_desc5', 'model_name', 'model_name2', 'model_name3', 'model_name4', 'model_name5', 'model_price', 'model_price_custom', 'model_price2', 'model_price2_custom', 'model_price3', 'model_price3_custom',  'model_price4', 'model_price4_custom', 'model_price5', 'model_price5_custom');
									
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
										else if ($f == 'surety2_id') $insert_values[] = $surety2_id;
										else if ($f == 'surety3_id') $insert_values[] = $surety3_id;
										else if ($f == 'surety4_id') $insert_values[] = $surety4_id;
										else if ($f == 'rent_out_date' || $f == 'return_date') $v = $insert_values[] = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y') );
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
									$insert_fields = array('mlcb_application_id', 'application_id', 'amount', 'date', 'book_id', 'book_id1', 'payment_type_id', 'payment_type_id1', 'transaction_number', 'transaction_number1', 'book_amount', 'book_amount1', 'language_code', 'installment_count', 'payment_frequency_id', 'first_payment_date', 'second_payment_date', 'acceptance_fee', 'late_repayment_fee', 'legal_fee', 'renewal_fee', 'contract_variation_fee', 'cheque_dishonour_fee', 'termination_fee', 'late_fee', 'status', 'eir', 'irr', 'bank', 'Remarks', 'account_number_prefix', 'account_number_suffix', 'borrower_annual_income', 'security_details', 'un_search_remarks', 'un_search_datetime', 
										'borrower_bank_account_number', 'giro_bank_id', 'giro_branch', 'giro_account_number', 'promo_code', 'deposit', 'deposit_percent',
										'giro_approval_date', 'dda_number', 'created_at',
										);
									if(get_option("show_branch_selection")){
										$insert_fields[]='branch_id';
									}
									if(get_option("enable_qiannow_system")){
										$insert_fields[]='referral_id';
										$insert_fields[]='source_of_fund_id';
									}
									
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
										//giro fields to come from borrower section
										else if($f == "borrower_bank_account_number" && P('borrower1_uid'))
											$insert_values[] = $this->db->mres(P('borrower1_bank_account_number'));
										else if($f == "giro_bank_id" && P('borrower1_uid'))
											$insert_values[] = $this->db->mres(P('borrower1_giro_bank_id'));
										else if($f == "giro_bank" && P('borrower1_uid'))
											$insert_values[] = $this->db->mres(P('borrower1_giro_bank'));
										else if($f == "giro_branch" && P('borrower1_uid'))
											$insert_values[] = $this->db->mres(P('borrower1_giro_branch'));
										else if($f == "giro_account_number" && P('borrower1_uid'))
											$insert_values[] = $this->db->mres(P('borrower1_giro_account_number'));
										else if($f == "giro_approval_date" && P('borrower1_uid'))
											$insert_values[] = iso_date(P('borrower1_giro_approval_date'), get_option('date_input_format' , '%d-%m-%Y'));
										else if($f == "dda_number" && P('borrower1_uid'))
											$insert_values[] = $this->db->mres(P('borrower1_dda_number'));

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
										else if($f == 'created_at') $insert_values[] = date('Y-m-d h:i:s');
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
									$insert_fields = array('interest_rate', 'late_interest_rate', 'interest_frequency_id', 'interest_calculation_method_id', 'acceptance_fee_percent', 'late_repayment_fee_percent', 'legal_fee_percent', 'renewal_fee_percent', 'contract_variation_fee_percent', 'cheque_dishonour_fee_percent', 'termination_fee_percent', 'late_fee_percent', 'deposit', 'deposit_percent');
									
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
						//4.8
						$business_type_id = $this->db->mres(P('corporate_borrower1_business_type_id'));
						$LonCon = $this->db->mres(P('corporate_borrower1_LonCon'));
						$ProTyp = $this->db->mres(P('corporate_borrower1_ProTyp'));
						$blk = $this->db->mres(P('corporate_borrower1_blk'));
						$unit = $this->db->mres(P('corporate_borrower1_unit'));
						$street = $this->db->mres(P('corporate_borrower1_street'));
						$building = $this->db->mres(P('corporate_borrower1_building'));
						
						$ConCtyCode = $this->db->mres(P('corporate_borrower1_ConCtyCode'));
						$ConNo = $this->db->mres(P('corporate_borrower1_ConNo'));
						
						/* Deprecated on 27062015
						$borrowers_corporate_data = array(
							'borrower_id' => $corporate_borrower1_id, 
							'uid' => $uid, 
							'company_name' => $company_name, 
							'incorporation_date' => $incorporation_date, 
							'incorporation_number' => $incorporation_number, 
							'incorporation_address' => $incorporation_address, 
							'country_id' => $country_id, 
							'designation' => $designation, 
							'identification_type_id' => $identification_type_id, 
							'contact_person' => $contact_person
						);*/
						
						//$sql = "INSERT INTO borrowers_corporate(borrower_id, uid, company_name, incorporation_date, incorporation_number, incorporation_address, country_id, designation, identification_type_id, contact_person) VALUES('$corporate_borrower1_id', '$uid', '$company_name', '$incorporation_date', '$incorporation_number', '$incorporation_address', '$country_id', '$designation', '$identification_type_id', '$contact_person')";
						$sql = "INSERT INTO borrowers_corporate(borrower_id, uid, company_name, incorporation_date, incorporation_number, incorporation_address, country_id, designation, identification_type_id, contact_person, business_type_id, LonCon, ProTyp, blk, unit, street, building, ConCtyCode, ConNo) VALUES('$corporate_borrower1_id', '$uid', '$company_name', '$incorporation_date', '$incorporation_number', '$incorporation_address', '$country_id', '$designation', '$identification_type_id', '$contact_person', '$business_type_id', '$LonCon', '$ProTyp', '$blk', '$unit', '$street', '$building', '$ConCtyCode', '$ConNo') ON duplicate key UPDATE borrower_id = '$corporate_borrower1_id', uid = '$uid', company_name = '$company_name', incorporation_date = '$incorporation_date', incorporation_number = '$incorporation_number', incorporation_address = '$incorporation_address', country_id = '$country_id', designation = '$designation', identification_type_id = '$identification_type_id', contact_person = '$contact_person', LonCon='$LonCon', ProTyp='$ProTyp', blk='$blk', unit='$unit', street='$street', building='$building', ConCtyCode='$ConCtyCode', ConNo='$ConNo'";
						
						//if(!$this->db->insert('borrowers_corporate', $borrowers_corporate_data))
						if(!$this->db->query($sql))
						{
							flash_message("error", "Failed to create corporate borrower - ".$this->db->error_message());
							$db_error = true; $this->db->rollback(); goback();
						}
						//4.8 update borrower table for type =2
						
						$ConCtyCode = $this->db->mres(P('cr_ConCtyCode'));
						$acra_pos_id = $this->db->mres(P('cr_acra_pos_id'));
						$LonCon = $this->db->mres(P('cr_LonCon'));
						$ProTyp = $this->db->mres(P('cr_ProTyp'));
						$blk = $this->db->mres(P('cr_blk'));
						$unit = $this->db->mres(P('cr_unit'));
						$street = $this->db->mres(P('cr_street'));
						$building = $this->db->mres(P('cr_building'));
						
						$gender = $this->db->mres(P('cr_gender'));
						$dob = iso_date($this->db->mres(P('cr_dob')), get_option('date_input_format' , '%d-%m-%Y') );
						$annual_income = $this->db->mres(P('cr_annual_income'));
						$ethnic_group_id = $this->db->mres(P('cr_ethnic_group_id'));
						$specialisation_code = $this->db->mres(P('cr_specialisation_code'));
						$company = $this->db->mres(P('cr_company'));
						$position_code = $this->db->mres(P('cr_position_code'));
						$country_address_id = $this->db->mres(P('cr_country_address_id'));
						$property_ownership = $this->db->mres(P('cr_property_ownership'));
						
						$pincode = $this->db->mres(P('cr_pincode'));
						
						
						$sql="UPDATE borrowers SET company='$company', position_code='$position_code', country_address_id='$country_address_id', property_ownership='$property_ownership', gender='$gender', dob='$dob', annual_income='$annual_income', ethnic_group_id='$ethnic_group_id', specialisation_code='$specialisation_code', ConCtyCode='$ConCtyCode', acra_pos_id='$acra_pos_id', LonCon='$LonCon', ProTyp='$ProTyp', blk='$blk', unit='$unit', street='$street', building='$building' WHERE id='$corporate_borrower1_id'";
						if(!$this->db->query($sql))
						{
							flash_message("error", "Failed to create corporate borrower - ".$this->db->error_message());
							$db_error = true; $this->db->rollback(); goback();
						}
						//4.8 end	
						
					}
					
					#Set ledger id for borrowers/sureties if he is a new entry
					$borrower_id_ledger_check = $corporate_borrower1_id ? $corporate_borrower1_id : $borrower1_id;
					if(!create_ledger_for_borrower($borrower_id_ledger_check))
						{ $db_error = true; $this->db->rollback(); goback(); }
					
					/*
					Deprecated on 28062015
					if(!$this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower_id_ledger_check'"))
					{
						$name = $corporate_borrower1_id ? $this->db->mres(P('corporate_borrower1_company_name')) : $this->db->mres(P('borrower1_name'));
						$ledger_data = array('name' => $name, 'ledger_type_id' => "1", 'borrower_id' => $borrower_id_ledger_check);
						if(!$this->db->insert("ledgers", $ledger_data))
						{
							$db_error = true; $this->db->rollback(); goback();
						}
						$borrower1_ledger_id = $this->db->get_last_insert_id();
						if(!$this->db->update_record("borrowers", array('ledger_id' => $borrower1_ledger_id), "id='$borrower_id_ledger_check'"))
						{
							$db_error = true; $this->db->rollback(); goback();
						}
					}
					*/
					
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
					if($surety3_id)
					{
						if(!create_ledger_for_borrower($surety3_id))
							{ $db_error = true; $this->db->rollback(); goback(); }
					}
					if($surety4_id)
					{
						if(!create_ledger_for_borrower($surety4_id))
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
					$dcd_array = array('borrower1', 'borrower2', 'surety1', 'surety2', 'surety3', 'surety4');
					foreach($dcd_array as $da)
					{
						$dcd_id_check = $da."_id";
						if($$dcd_id_check)
						{
							$code = substr($da, 0, 1).substr($da, -1, 1);
							
							$contact_details = array(
								'disbursement_id' => $disbursement1_id, 'code' => $code, 
								'pincode' => P($da.'_pincode'), 'name' => P($da.'_name'), 'email' => P($da.'_email'), 
								'company' => P($da.'_company'), 'designation' => P($da.'_designation'), 
								'hand_phone' => P($da.'_hand_phone'), 'home_phone' => P($da.'_home_phone'), 
								'work_phone' => P($da.'_work_phone'), 'sms_phone' => P($da.'_sms_phone'), 
								'address1' => P($da.'_address1'), 'address2' => P($da.'_address2'), 
								'position_code' => P($da.'_position_code'),
								
								'ConCtyCode' => P($da.'_ConCtyCode'),
								'acra_pos_id' => P($da.'_acra_pos_id'),
								'LonCon' => P($da.'_LonCon'),
								'ProTyp' => P($da.'_ProTyp'),
								'blk' => P($da.'_blk'),
								'unit' => P($da.'_unit'),
								'street' => P($da.'_street'),
								'building' => P($da.'_building'),
								'country_address_id' => P($da.'_country_address_id'),
								'country_id' => P($da.'_country_id'),
							);
							if(!$this->db->insert("disbursement_contact_details", $contact_details))
								die($this->db->error_message()." - ".$this->db->last_query());
						}
					}
					if($corporate_borrower1_id)
					{
						$contact_details = array(
							'disbursement_id' => $disbursement1_id, 'code' => 'b1', 
							'name' => P('corporate_borrower1_company_name'), 
							'address1' => P('corporate_borrower1_address1'), 
							'hand_phone' => P('corporate_borrower1_hand_phone'), 
							'work_phone' => P('corporate_borrower1_work_phone'), 
							'pincode' => P('corporate_borrower1_pincode'),
							'email' => P('corporate_borrower1_email'), 
							
							'business_type_id' => P('corporate_borrower1_business_type_id'),
							'LonCon' => P('corporate_borrower1_LonCon'),
							'ProTyp' => P('corporate_borrower1_ProTyp'),
							'blk' => P('corporate_borrower1_blk'),
							'unit' => P('corporate_borrower1_unit'),
							'street' => P('corporate_borrower1_street'),
							'building' => P('corporate_borrower1_building'),
							'country_address_id' => P('corporate_borrower1_country_address_id'),
							'country_id' => P('corporate_borrower1_country_id'),
							'ConCtyCode' => P('corporate_borrower1_ConCtyCode'),
							
						);
						if(!$this->db->insert("disbursement_contact_details", $contact_details))
							die($this->db->error_message()." - ".$this->db->last_query());
							$contact_details = array(
								'disbursement_id' => $disbursement1_id, 'code' => 'cr',
								'name' => P('corporate_borrower1_contact_person'), 
								
								'address1' => P('cr_address1'), 
								'hand_phone' => P('corporate_borrower1_hand_phone'), 
								'work_phone' => P('corporate_borrower1_work_phone'), 
								'pincode' => P('cr_pincode'),
								'email' => P('cr_email'), 
								'company' => P('cr_company'), 
								'position_code' => P('cr_position_code'), 
								
								'business_type_id' => P('cr_business_type_id'),
								'LonCon' => P('cr_LonCon'),
								'ProTyp' => P('cr_ProTyp'),
								'blk' => P('cr_blk'),
								'unit' => P('cr_unit'),
								'street' => P('cr_street'),
								'building' => P('cr_building'),
								'country_address_id' => P('cr_country_address_id'),
								'ConCtyCode' => P('cr_ConCtyCode'),
								'acra_pos_id' => P('cr_acra_pos_id'),
								'country_id' => P('cr_country_id'),
								
							);
							if(!$this->db->insert("disbursement_contact_details", $contact_details))
								die($this->db->error_message()." - ".$this->db->last_query());
						
					}
				
					#Voucher entry for the disbursements
					#If disursement is made from 2 books then 2 vouchers are created and the number of the first voucher is used in the disbursements module. 1st book is used similarly in the disbursements table.
					
					$borrower1_id = $corporate_borrower1_id ? $corporate_borrower1_id : $borrower1_id;

					$this->cdv($disbursement1_id);

					#If acceptance fee is mentioned then first create a repayment entry and then create duo-voucher entry.
					/* start AF repayment code */
					if(P('disbursement1_acceptance_fee'))
					{
						$acceptance_fee_repayment_id = create_acceptance_fee_repayment($disbursement1_id);
					}
					/* end AF repayment code */
				
					if(P('loan_plan1_deposit_percent'))
					{
						$acceptance_fee_repayment_id = create_deposit_repayment($disbursement1_id);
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
					/*
					if($surety3_id)
					{
						
						$co_surety_data = array('application_id' => $application1_id, 'surety_id' => $surety3_id);
						if(!$this->db->insert("co_sureties", $co_surety_data))
						{
							flash_message("error", "Failed to set co-sureties for application");
							$db_error = true; $this->db->rollback(); goback();
						}
					}
					if($surety4_id)
					{
						$co_surety_data = array('application_id' => $application1_id, 'surety_id' => $surety4_id);
						if(!$this->db->insert("co_sureties", $co_surety_data))
						{
							flash_message("error", "Failed to set co-sureties for application");
							$db_error = true; $this->db->rollback(); goback();
						}
					}
					*/
					#if mlcb not enabled then do the transaction commit otherwise wait for mlcb submission. 
					if(!get_option("enable_mlcb_integration")){
						#TRANSACTION SHOULD END HERE
						$this->db->commit();
						$this->db->query("UNLOCK TABLES;");
						//Prashant
						//COMMENTED HERE AND ADDED BELOW
					}	
					
					if(get_option('enable_audit_log') == 1)
					{
						Audit_info::add('last_insert_id' , $application1_id);
						Audit_info::add('disbursement_inserts' , $audit_log_ids);
					}
				
					#Final message
					$mlcb_error=false;
					if(!$db_error)
					{
						if(!get_option("enable_mlcb_integration")){
							$this->db->query("SET autocommit=1;");
						}
						
						// $print_all_docs_url = site_url("disbursement/print_all/$disbursement1_id");
						$print_all_docs_url = site_url("disbursement/print_agreement/$disbursement1_id");
						/*CODE BY MANOJ STARTS FOR ONLINEAPPS*/
							if(get_option('online_application_cap')) {
								$nric = P('borrower1_uid');
								$this->onlineapps($nric);
							}	
						/*CODE BY MANOJ STARTS FOR ONLINEAPPS*/

						/*CODE BY SUNDAR STARTS FOR ONLINEAPPS FOR ADVANCE CASH*/
							if(get_option('include_online_application'))  {
								$nric = P('borrower1_uid');
								$this->onlineapps_advance_cash($nric);
							}	
						/*CODE BY SUNDAR ENDS FOR ONLINEAPPS ADVANCE CASH*/

						flash_message("success", "Loan Disbursement entry successful - <a href='$print_all_docs_url' target='_blank'>Print All Docs</a>");
						
						
						if(get_option('enable_auto_dp_submission') == "1" AND get_option("monthly_dp_submission") != "1" AND $_SERVER['HTTP_HOST'] != 'localhost' AND !stristr($_SERVER['HTTP_HOST'] , '192.168'))
						{
							$o = $this->load->controller("application");
							$o->submit_to_dp($application1_id, array(), false);
						}

						if(get_option("enable_mlcb_integration"))
						{
							$o = $this->load->controller("application");

							$mlcb_submission_messages = $o->submit_to_mlcb($application1_id, array(), false, false); //Ryan: 4th param = true; in order not to flash_message

							/*
								ROLL BACK THE WHOLE PROCESS IF MLCB SUBMISSION IS Failed.
								OTHERWISE COMMIT THE CHANGES.
							*/
							if($mlcb_submission_messages['error'])
							{
								$destroy = $this->message->get_session_messages();
								flash_message("error", $mlcb_submission_messages['error']);
								flash_message("error", 'MLCB Submission failed. Application rolled back.');
								//23-02-2018 if mlcb submission error rollback the process:Prashant
								$this->db->rollback(); 
								//goback();									
								$mlcb_error=true;
							}else{
								$this->db->commit();
								$this->db->query("UNLOCK TABLES;");
								$this->db->query("SET autocommit=1;");
							}

							if($mlcb_submission_messages['error'])
							{
								$destroy = $this->message->get_session_messages();
								flash_message("error", $mlcb_submission_messages['error']);
							}
							
							if($acceptance_fee_repayment_id && !$mlcb_error) 
							{
								$ro = $this->load->controller("repayment");
								$ro->is_acceptance_fee_repayment = true;
								$message = $ro->submit_to_mlcb($acceptance_fee_repayment_id, false, false, false);
								// flash_message("info", $message);
								
							}
						}else{
							//rollback code written here 23-02-2018: Prashant
							$this->db->commit();
							$this->db->query("UNLOCK TABLES;");
							
						}

						if(!$mlcb_error){
							if(P('submit_save_back') == "Save+Print")
							{
								redirect("index.php/disbursement/print_all/$disbursement1_id");
							}
							else
							{
								if(P('source') == "giveloan" && P('regs') == 'oct2015')
									redirect("index.php/application_june/giveloan?regs=oct2015");
								else if(P('source') == "giveloan")
									redirect("index.php/application_june/giveloan");
								else
									redirect("index.php/application_june/add");
							}
						}else{
							if(get_option('enable_audit_log') == 1) Audit_info::add('notice' , "failed");
							if(P('source') == "giveloan" && P('regs') == 'oct2015')
							{
								$data['ma_ro_where'] = $this->ma_ro_where();
								die($this->load->view("giveloan3", $data, true));
							}
							else if(P('source') == "giveloan")
							{
								die($this->load->view("giveloan2", $data, true));
							}
							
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
				if(P('source') == "giveloan" && P('regs') == 'oct2015')
				{
					$data['ma_ro_where'] = $this->ma_ro_where();
					die($this->load->view("giveloan3", $data, true));
				}
				else if(P('source') == "giveloan")
				{
					die($this->load->view("giveloan2", $data, true));
				}
			}
		}
		
		$this->print_add_form();
		
		//return $this->_handler_add();
	}
	function onlineapps_advance_cash($nric){
		$result = $this->db->query("SELECT id from online_applications_advance_cash where borrower_id = (SELECT id FROM advance_cash_borrowers where uid='$nric') order by id desc limit 1");
		if(mysqli_num_rows($result) == 1)
				{
					$r = mysqli_fetch_assoc($result);
					$onlineapps_id = $r['id'];
					$sql = "UPDATE online_applications_advance_cash SET status = 2, updated_at = NOW(), status_date=NOW()  WHERE id = '$onlineapps_id'";
					$this->db->query($sql);
					
				}
	}

	function onlineapps($nric){
		$result = $this->db->query("SELECT id FROM onlineapps WHERE third_form_fin = '$nric' OR twelth_form_finno='$nric' order by id desc limit 1");
		if(mysqli_num_rows($result) == 1)
				{
					$r = mysqli_fetch_assoc($result);
					$onlineapps_id = $r['id'];
					$sql = "UPDATE onlineapps SET formstatus = 1 WHERE id = '$onlineapps_id'";
					$this->db->query($sql);
					
				}
	}

	function cdv($disbursement1_id)
	{
		create_disbursement_vouchers($disbursement1_id);
	}
	function reset_disbursement_vouchers($id)
	{
		//delete existing vouchers
		// $sql = "DELETE FROM vouchers WHERE pay_type = 'D' AND reference_number = '$id'";
		$sql = "UPDATE vouchers SET deleted = 1 WHERE pay_type = 'D' AND reference_number = '$id'";
		$this->db->query($sql);
		$affected_rows = $this->db->affected_rows();
		flash_message("info", "");
		
		//create new vouchers
		$this->cdv($id);
		die("$affected_rows voucher entries deleted for this disbursement. And then new voucher entries have been created successfully.");
	}

	function giveloan_oct2015()
	{
		redirect(site_url("application_june/giveloan?regs=oct2015"));
	}
	
	function ma_ro_where()
	{
		$ma_ro_where = '1';
		if(session_get('username') != "root" && !is_admin()) $ma_ro_where = "ma.vt_user_id IN ('".implode("', '", $this->get_allowed_ids())."')";
		return $ma_ro_where;
	}
	
	function giveloan()
	{
		load_helper("loan");
		if(P('source') == "giveloan")
		{
			$this->add();
		}
		if(G('regs') == 'oct2015')
		{
			$data['ma_ro_where'] = $this->ma_ro_where();
			die($this->load->view("giveloan3", $data, true));
		}

		die($this->load->view("giveloan2", $data, true));
		
	}
	
	function edit()
	{	
		
		//echo dirname(__FILE__); die();
		//$pathh = dirname(__FILE__)."../../ins/files/borrower_images/";
		//echo $pathh; die();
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
			"corporate_borrower" => array('table' => 'borrowers', 'count' => 1),  
			"surety" => array('table' => 'borrowers', 'count' => 4), 
			"application" => array('table' => 'applications', 'count' => 1), 
			"disbursement" => array('table' => 'disbursements', 'count' => 1), 
			"loan_plan" => array('table' => 'loan_plans', 'count' => 1), 
			"payment_schedule" => array('table' => 'payment_schedule', 'count' => 1), 
		);

		if($this->form_submitted() || P('submitted') == "submitted")
		{
			/* Processing Submission */
			if(P('regs') == 'oct2015')
				$custom_validate = $this->custom_validate_oct2015();
			else
				$custom_validate = $this->custom_validate();

 			#DB Insert
			if(!$custom_validate)	
			{
				#Some on the fly auto variables like creator_id and application_amount to be saved in applications table
				//$_POST['application1_vt_user_id'] = $_POST['disbursement1_vt_user_id'] = session_get('uid');
				$_POST['application1_amount'] = $_POST['disbursement1_amount'];
				$_POST['application1_loan_status_date'] = $_POST['application1_date'];
				$_POST['application1_loan_status_id'] = "1";
				$_POST['application1_LonPro'] = $_POST["LonPro"];
				if(empty($_POST['application1_LonPro'])){
					if(empty($_POST['corporate_borrower1_incorporation_number'])){
						$_POST['application1_LonPro']='I';
					}else{
						$_POST['application1_LonPro']='C';
					}
				
				}
				
				
				#TRANSACTION SHOULD START HERE
				$this->db->query("SET autocommit=0;");
				//$this->db->query("LOCK TABLES applications WRITE, disbursements WRITE, loan_plans WRITE, borrowers WRITE, payment_schedule WRITE, vouchers WRITE, books WRITE, ledgers WRITE, repayments WRITE, borrowers_corporate WRITE, co_borrowers WRITE, co_sureties WRITE, `options` WRITE, o WRITE, agents WRITE, disbursement_contact_details WRITE;");
				$this->db->query("LOCK TABLES applications WRITE, disbursements as d WRITE, disbursements WRITE, loan_plans WRITE, borrowers WRITE, borrowers as b WRITE, payment_schedule WRITE,payment_schedule as ps WRITE, vouchers WRITE, books WRITE, ledgers WRITE, ledgers as l WRITE, repayments WRITE, borrowers_corporate WRITE, co_borrowers WRITE, co_sureties WRITE, `options` WRITE, agents WRITE, disbursement_contact_details WRITE, specialisations WRITE, positions WRITE, property_ownerships WRITE, countries WRITE, mlcb_applications as maWRITE;");
				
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
				
				$surety2_id = $this->db->get_first("SELECT id FROM co_sureties WHERE application_id = '$application1_id'");
				if(!$surety2_id && P('surety2_uid')) 
				{
					$surety2_id = $this->db->get_first("SELECT id FROM borrowers WHERE uid = '". P('surety2_uid') ."'");
					if($surety2_id) $insert_co_sureties = true;
				}
				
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
									$insert_fields = array('borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'blk', 'level', 'unit', 'street', 'building', 'pincode', 'business_pincode', 'company', 'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 'nok_name', 'nok_contact', 'nok_relation', 'remarks', 'borrower_remarks', 
										'bank_account_number', 'giro_bank_id', 'giro_branch', 
										'giro_account_number', 'giro_approval_date', 'dda_number', 
										'property_ownership', 'gender', 'country_address_id', 'ethnic_group_id', 'specialisation_code', 'position_code', 'other_specialisation','image',
										'business_type_id', 'LonCon', 'ProTyp','acra_pos_id','ConCtyCode'
									);
									
									#Insert values for borrowers
									$update_values = array();
									foreach($insert_fields as $f)
									{
										if($f == 'dob' || $f == 'giro_approval_date')
											$v = $insert_values[] = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y') );
										else if($f == "borrower_type_id") $v = $insert_values[] = "1";
										
										else $v = $insert_values[] = $this->db->mres(P($prefix.$f));

										if($f=='image'){
											//die($prefix."_image");
											//IT MEANS, IN EDIT MODE, USER DID NOT UPDATE HIS PHOTO
											if (empty($_POST[$prefix."image"])) {
											    $v = '';
											}
											else if (strpos($_POST[$prefix."image"], '.jpeg') || strpos($_POST[$prefix."image"], '.jpg') == false) {
											    $encoded_data = $_POST[$prefix."image"]; 
								    			$binary_data = base64_decode( $encoded_data );
											    // save to server (beware of permissions)
											    $file_name_rename = rand(1, 100000000000);
											    $new_file = "borrower_".$file_name_rename.'.jpg';
											    $pathh = "files/borrower_images/";
											    $result = file_put_contents( $pathh.$new_file, $binary_data );
											    $v = $new_file;
											}else{
													$v = $_POST[$prefix."image"];
											}
											
										}

										$update_values[] = $f." = '$v'";
									}
									$insert_fields = implode(", ", $insert_fields);
									$insert_values = "'".implode("', '", $insert_values)."'";
									$update_values = implode(", ", $update_values);
									
									$sql = "INSERT INTO $table($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
									
									$catcher = $prefix."id";
									//$sql = "UPDATE $table SET $update_values WHERE id = '{$$catcher}'";
									//print $sql.'<br><br>';
									//flash_message("info", "$catcher - $sql");
								}
								else if($controller == "corporate_borrower")
								{
									$insert_fields = array('borrower_type_id', 'name', 'address1', 'dob', 'country_id', 'uid', 'hand_phone', 'work_phone', 'identification_type_id', 'pincode', 'annual_income', 'country_address_id', 'image','blk', 'unit', 'street', 'building','business_type_id', 'LonCon', 'ProTyp','acra_pos_id','ConCtyCode','specialisation_code','email');
									#Insert values for borrowers
									$update_values = array();
									foreach($insert_fields as $f)
									{
										
										
										if($f == 'name') $v = $insert_values[] = $this->db->mres(P($prefix."company_name"));
										else if($f == 'borrower_type_id') $v = $insert_values[] = "2";
										else if($f == 'address1') $v = $insert_values[] = $this->db->mres(P($prefix."incorporation_address"));
										else if($f == 'dob') $v = $insert_values[] = iso_date(P('cr_dob'), get_option('date_input_format' , '%d-%m-%Y') );
										else if($f == 'specialisation_code') $v = $insert_values[] = $this->db->mres(P('cr_specialisation_code'));
										else $v = $insert_values[] = $this->db->mres(P($prefix.$f));
										if($f=='image'){
											//die($prefix."_image");
											//IT MEANS, IN EDIT MODE, USER DID NOT UPDATE HIS PHOTO
											if (empty($_POST[$prefix."image"])) {
											    $v = '';
											}
											else if (strpos($_POST[$prefix."image"], '.jpeg') || strpos($_POST[$prefix."image"], '.jpg') == false) {
											    $encoded_data = $_POST[$prefix."image"]; 
								    			$binary_data = base64_decode( $encoded_data );
											    // save to server (beware of permissions)
											    $file_name_rename = rand(1, 100000000000);
											    $new_file = "borrower_".$file_name_rename.'.jpg';
											    $pathh = "files/borrower_images/";
											    $result = file_put_contents( $pathh.$new_file, $binary_data );
											    $v = $new_file;
											}else{
													$v = $_POST[$prefix."image"];
											}
											
										}


										$update_values[] = $f." = '$v'";
									}
									$insert_fields = implode(", ", $insert_fields);
									$insert_values = "'".implode("', '", $insert_values)."'";
									$update_values = implode(", ", $update_values);
									
									$sql = "INSERT INTO $table($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
									print $sql.'<br><br>';
									//flash_message("info", "corporate_borrower - $sql");
								}
								#Storing Application
								else if($controller == "application")
								{
									$insert_fields = array('account_number', 'date', 'amount', 'loan_purpose_id', 'LonPro', 'loan_type_id', 'loan_status_id', 'loan_status_date', 'borrower_id', 'new_surety_id', 'surety2_id', 'surety3_id', 'surety4_id', 
												'model_desc', 'model_desc2', 'model_desc3', 'model_desc4', 'model_desc5', 'model_name', 'model_name2', 'model_name3', 'model_name4', 'model_name5');
									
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
										else if ($f == 'surety2_id') $v = $surety2_id;
										else if ($f == 'surety3_id') $v = $surety3_id;
										else if ($f == 'surety4_id') $v = $surety4_id;
										else if($f == 'rent_out_date' || $f == 'return_date') $v = $insert_values[] = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y') );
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
									$old_disbursed_acceptance_fee = $this->db->get_first("SELECT acceptance_fee FROM disbursements WHERE id = '$disbursement_id'");

									$insert_fields = array('application_id', 'amount', 'date', 'book_id', 'book_id1', 'payment_type_id', 'payment_type_id1', 'transaction_number', 'transaction_number1', 'book_amount', 'book_amount1', 'language_code', 'installment_count', 'payment_frequency_id', 'first_payment_date', 'second_payment_date', 'acceptance_fee', 'late_repayment_fee', 'legal_fee', 'renewal_fee', 'contract_variation_fee', 'cheque_dishonour_fee', 'termination_fee', 'late_fee', 'status', 'eir', 'irr', 'bank', 'Remarks', 'borrower_annual_income', 'security_details', 
										'borrower_bank_account_number', 'giro_bank_id', 'giro_branch', 'giro_account_number', 'promo_code', 'deposit', 'deposit_percent',
										'giro_approval_date', 'dda_number', 
										);
									if(get_option("show_branch_selection")){
										$insert_fields[]='branch_id';
									}
									if(get_option("enable_qiannow_system")){
										$insert_fields[]='referral_id';
										$insert_fields[]='source_of_fund_id';
									}
									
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
										else if($f == "giro_bank_id" && P('borrower1_uid'))
											$v = $this->db->mres(P('borrower1_giro_bank_id'));
										else if($f == "giro_bank" && P('borrower1_uid'))
											$v = $this->db->mres(P('borrower1_giro_bank'));
										else if($f == "giro_branch" && P('borrower1_uid'))
											$v = $this->db->mres(P('borrower1_giro_branch'));
										else if($f == "giro_account_number" && P('borrower1_uid'))
											$v = $this->db->mres(P('borrower1_giro_account_number'));
										else if($f == "giro_approval_date" && P('borrower1_uid'))
											$v = iso_date(P('borrower1_giro_approval_date'), get_option('date_input_format' , '%d-%m-%Y'));
										else if($f == "dda_number" && P('borrower1_uid'))
											$v = $this->db->mres(P('borrower1_dda_number'));

										
										else if($f == 'date' || $f == 'first_payment_date' || $f == 'second_payment_date')
										{
											if($f == "date")
											{
												$v = $disbursement_date = iso_date(P("application1_".$f), get_option('date_input_format' , '%d-%m-%Y'));
											}
											else
											{
												$v = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y'));
											}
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
									$insert_fields = array('interest_rate', 'late_interest_rate', 'interest_frequency_id', 'interest_calculation_method_id', 'acceptance_fee_percent', 'late_repayment_fee_percent', 'legal_fee_percent', 'renewal_fee_percent', 'contract_variation_fee_percent', 'cheque_dishonour_fee_percent', 'termination_fee_percent', 'late_fee_percent', 'deposit', 'deposit_percent');
									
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
					
								//flash_message("info", $sql);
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
						
						//4.8
						$business_type_id = $this->db->mres(P('corporate_borrower1_business_type_id'));
						$LonCon = $this->db->mres(P('corporate_borrower1_LonCon'));
						$ProTyp = $this->db->mres(P('corporate_borrower1_ProTyp'));
						$blk = $this->db->mres(P('corporate_borrower1_blk'));
						$unit = $this->db->mres(P('corporate_borrower1_unit'));
						$street = $this->db->mres(P('corporate_borrower1_street'));
						$building = $this->db->mres(P('corporate_borrower1_building'));
						
						$ConCtyCode = $this->db->mres(P('corporate_borrower1_ConCtyCode'));
						$ConNo = $this->db->mres(P('corporate_borrower1_ConNo'));
						
						
						$sql = "UPDATE borrowers_corporate SET uid = '$uid', company_name = '$company_name', incorporation_date = '$incorporation_date', incorporation_number = '$incorporation_number', incorporation_address = '$incorporation_address', country_id = '$country_id', designation = '$designation', identification_type_id = '$identification_type_id', contact_person = '$contact_person', business_type_id='$business_type_id', LonCon='$LonCon', ProTyp='$ProTyp', blk='$blk', unit='$unit', street='$street', building='$building', ConCtyCode='$ConCtyCode', ConNo='$ConNo' WHERE borrower_id = '$borrower1_id'";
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
					if(!P('surety1_uid'))
					{
						//set S1 to blank for the loan. This is for cases where the loan is edited to remove the surety.
						if(!$this->db->query("UPDATE applications SET new_surety_id = '' WHERE id = '$application1_id'"))
							flash_message("error", "Failed to unset S1 for the loan.");
						if(!$this->db->query("DELETE FROM disbursement_contact_details WHERE code = 's1' AND disbursement_id = '$disbursement1_id'"))
							flash_message("error", "Failed to unset S1 contact details for the loan.");
					}

					if($surety2_id)
					{
						if(!create_ledger_for_borrower($surety2_id))
							{ $db_error = true; $this->db->rollback(); goback(); }
					}
					if(!P('surety2_uid'))
					{
						//set S2 to blank for the loan. This is for cases where the loan is edited to remove the surety.
						if(!$this->db->query("UPDATE applications SET surety2_id = '' WHERE id = '$application1_id'"))
							flash_message("error", "Failed to unset S2 for the loan.");
						if(!$this->db->query("DELETE FROM disbursement_contact_details WHERE code = 's2' AND disbursement_id = '$disbursement1_id'"))
							flash_message("error", "Failed to unset S2 contact details for the loan.");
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
					$dcd_array = array('borrower1', 'borrower2', 'surety1', 'surety2', 'surety3', 'surety4');
					foreach($dcd_array as $da)
					{
						$dcd_id_check = $da."_id";
						if($$dcd_id_check)
						{
							$code = substr($da, 0, 1).substr($da, -1, 1);
							
							$contact_details = array(
								'disbursement_id' => $disbursement1_id, 'code' => $code, 
								'name' => P($da.'_name'),'pincode' => P($da.'_pincode'), 'email' => P($da.'_email'), 
								'company' => P($da.'_company'), 'designation' => P($da.'_designation'), 
								'hand_phone' => P($da.'_hand_phone'), 'home_phone' => P($da.'_home_phone'), 
								'work_phone' => P($da.'_work_phone'), 'sms_phone' => P($da.'_sms_phone'), 
								'address1' => P($da.'_address1'), 'address2' => P($da.'_address2'), 
								'position_code' => P($da.'_position_code'),
								
								'ConCtyCode' => P($da.'_ConCtyCode'),
								'acra_pos_id' => P($da.'_acra_pos_id'),
								'LonCon' => P($da.'_LonCon'),
								'ProTyp' => P($da.'_ProTyp'),
								'blk' => P($da.'_blk'),
								'unit' => P($da.'_unit'),
								'street' => P($da.'_street'),
								'building' => P($da.'_building'),
								'country_address_id' => P($da.'_country_address_id'),
								'country_id' => P($da.'_country_id'),
								
							);
							if(!$this->db->update_record("disbursement_contact_details", $contact_details, "disbursement_id = '$disbursement1_id' AND code = '$code' "))
							die($this->db->error_message()." - ".$this->db->last_query());
						}
					}
					
					if($corporate_borrower1_id)
					{
						$contact_details = array(
							'disbursement_id' => $disbursement1_id, 'code' => 'b1', 
							'name' => P('corporate_borrower1_company_name'), 
							'address1' => P('corporate_borrower1_address1'), 
							'hand_phone' => P('corporate_borrower1_hand_phone'), 
							'work_phone' => P('corporate_borrower1_work_phone'), 
							'pincode' => P('corporate_borrower1_pincode'), 
							
							'business_type_id' => P('corporate_borrower1_business_type_id'),
							'LonCon' => P('corporate_borrower1_LonCon'),
							'ProTyp' => P('corporate_borrower1_ProTyp'),
							'blk' => P('corporate_borrower1_blk'),
							'unit' => P('corporate_borrower1_unit'),
							'street' => P('corporate_borrower1_street'),
							'building' => P('corporate_borrower1_building'),
							'country_address_id' => P('corporate_borrower1_country_address_id'),
							'ConCtyCode' => P('corporate_borrower1_ConCtyCode'),
							'country_id' => P('corporate_borrower1_country_id'),
							
						);
						if(!$this->db->update_record("disbursement_contact_details", $contact_details, "disbursement_id = '$disbursement1_id' AND code = 'b1'"))
							die($this->db->error_message()." - ".$this->db->last_query());
						$contact_details = array(
							'disbursement_id' => $disbursement1_id, 'code' => 'cr', 
							'name' => P('corporate_borrower1_contact_person'), 
							'address1' => P('cr_address1'), 
							'hand_phone' => P('corporate_borrower1_hand_phone'), 
							'work_phone' => P('corporate_borrower1_work_phone'), 
							'pincode' => P('cr_pincode'),
							'email' => P('cr_email'), 
							'company' => P('cr_company'), 
							'position_code' => P('cr_position_code'), 
							
							'business_type_id' => P('cr_business_type_id'),
							'LonCon' => P('cr_LonCon'),
							'ProTyp' => P('cr_ProTyp'),
							'blk' => P('cr_blk'),
							'unit' => P('cr_unit'),
							'street' => P('cr_street'),
							'building' => P('cr_building'),
							'country_address_id' => P('cr_country_address_id'),
							'ConCtyCode' => P('cr_ConCtyCode'),
							'acra_pos_id' => P('cr_acra_pos_id'),
							'country_id' => P('cr_country_id'),
							
						);
						if(!$this->db->update_record("disbursement_contact_details", $contact_details, "disbursement_id = '$disbursement1_id' AND code = 'cr'"))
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

					//(2016-04-19)Ryan: updated the code for mlcb submission of AF repayment
					#If old acceptance fee and new acceptance fee are different then maybe delete old AF repayment AND maybe create new AF Repayment
					/* start AF repayment code */
					$old_disbursed_acceptance_fee = floatval($old_disbursed_acceptance_fee);
					$new_disbursed_acceptance_fee = floatval(P('disbursement1_acceptance_fee'));
					if($old_disbursed_acceptance_fee != $new_disbursed_acceptance_fee)
					{
						//delete old AF repayment only if old acceptance fee > 0
						if($old_disbursed_acceptance_fee)
						{
							$old_repayment_id = $this->db->get_first("SELECT id FROM repayments WHERE disbursement_id='$disbursement_id' AND acceptance_fee = amount AND acceptance_fee = '$old_disbursed_acceptance_fee' AND deleted = 0 LIMIT 1");
							if($old_repayment_id)
							{
								if($this->db->update_record("repayments", array('deleted' => 1), "id = '$old_repayment_id'"))
								{
									$this->db->query("UPDATE vouchers SET deleted = 1 WHERE reference_number = '$old_repayment_id' AND pay_type='R'");
									$acceptance_fee_reverse_repayment_id = $old_repayment_id;
								}
							}
						}
						
						//create new AF repayment only if new acceptance fee > 0
						if($new_disbursed_acceptance_fee)
						{
							$acceptance_fee_repayment_id = create_acceptance_fee_repayment($disbursement1_id);
						}
					}
					/* end AF repayment code */
						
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
						if($insert_co_sureties)
						{
							if(!$this->db->insert('co_sureties', array('surety_id' => $surety2_id, 'application_id' => $application1_id)))
							{
								flash_message("error", "Failed to set co-sureties for application");
								$db_error = true; $this->db->rollback(); goback();
							}
						}
						elseif(!$this->db->update_record("co_sureties", array('surety_id' => $surety2_id), "application_id = '$application1_id'"))
						{
							flash_message("error", "Failed to set co-sureties for application");
							$db_error = true; $this->db->rollback(); goback();
						}
					}
					
					#if mlcb not enabled then do the transaction commit otherwise wait for mlcb submission. 
					if(!get_option("enable_mlcb_integration")){
						#TRANSACTION SHOULD END HERE
						$this->db->commit();
						$this->db->query("UNLOCK TABLES;");

						//$this->db->query("SET autocommit=1;");
					}
					//match ledger name with borrower name in case borrower name was changed during an edit
					$sql = "UPDATE borrowers b LEFT JOIN ledgers l ON b.ledger_id = l.id SET l.name = b.name WHERE b.id = '$borrower_id_ledger_check'";
					if(!$this->db->query($sql))
						flash_message("info", "Failed to update ledger name - ".$this->db->error_message());
				
					$mlcb_error=false;
					#Final message
					if(!$db_error)
					{
						if(!get_option("enable_mlcb_integration")){
							$this->db->query("SET autocommit=1;");
						}
						
						flash_message("success", "Loan Disbursement entry updated successfully");
						
						if(get_option("enable_mlcb_integration"))
						{
							$o = $this->load->controller("application");
							$o->loan_method = 'edit';
							$mlcb_submission_messages = $o->submit_to_mlcb($application1_id, array(), false, false); //Ryan: 4th param = true; in order not to flash_message
							
							/*
								ROLL BACK THE WHOLE PROCESS IF MLCB SUBMISSION IS Failed.
								OTHERWISE COMMIT THE CHANGES.
							*/
							if($mlcb_submission_messages['error'])
							{
							
								$destroy = $this->message->get_session_messages();
								//flash_message("error", $mlcb_submission_messages['error']);
								flash_message("error", 'MLCB Submission failed. Application rolled back.');
								$this->db->rollback(); 
								$mlcb_error=true;
							}else{
								$this->db->commit();
								$this->db->query("UNLOCK TABLES;");
								$this->db->query("SET autocommit=1;");
							}
							
							if($mlcb_submission_messages['error'])
							{
								$destroy = $this->message->get_session_messages();
								flash_message("info", 'Changes rolled back. See the below error message and resubmit the application');
								flash_message("error", $mlcb_submission_messages['error']);
							}

							if($acceptance_fee_reverse_repayment_id && !$mlcb_error) 
							{
								$ro = $this->load->controller("repayment");
								$ro->is_acceptance_fee_repayment = true;
								$message = $ro->submit_to_mlcb($acceptance_fee_reverse_repayment_id, true, false, false);
								unset($ro);
							}
							
							if($acceptance_fee_repayment_id && !$mlcb_error) 
							{
								$ro = $this->load->controller("repayment");
								$ro->is_acceptance_fee_repayment = true;
								$message = $ro->submit_to_mlcb($acceptance_fee_repayment_id, false, false, false);
							}
						}else{
							$this->db->commit();
							$this->db->query("UNLOCK TABLES;");
							$this->db->query("SET autocommit=1;");
						}
						
						if(P('submit_save_back') == "Save+Print")
						{
							redirect("index.php/disbursement/print_all/$disbursement1_id");
						}
						else redirect("index.php/application_june/giveloan?regs=oct2015");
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
		if(P('borrower2_identification_type_id') == "1" || P('borrower2_identification_type_id') == "2")
			$is_national_borrower2 = true;
		if(P('surety1_identification_type_id') == "1" || P('surety1_identification_type_id') == "2")
			$is_national_surety1 = true;
		if(P('surety2_identification_type_id') == "1" || P('surety2_identification_type_id') == "2")
			$is_national_surety2 = true;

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
		
		if(0 == P('application1_model_price') + P('application1_model_price2') + P('application1_model_price3') + P('application1_model_price4') + P('application1_model_price5'))
		{
			flash_message("error", "Sales Details: Model price missing.");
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
		}else{
			/*
			if(get_option('enable_negative_cash_check')){
				$balance = $this->db->get_first("SELECT  b.opening_balance + (SELECT IFNULL(SUM(amount), 0) FROM vouchers v WHERE book_id = b.id AND transaction_type='R' AND entry_mode != 'M' AND date <= '2019-03-29' AND date >= '2017-01-01' AND cheque_dishonour != '1' AND v.deleted = 0) - (SELECT IFNULL(SUM(amount), 0) FROM vouchers v WHERE book_id = b.id AND transaction_type='P' AND entry_mode != 'M'  AND cheque_dishonour != '1' AND v.deleted = 0) as balance FROM books b where b.id='".P('disbursement1_book_id')."'");
				if($balance < P('disbursement1_book_amount')){
					flash_message("error", "DISBURSEMENT: Loan amount(".P('disbursement1_book_amount').") is greater than available book balance(".$balance.").");
					$submission_error = true;
				}
			}
			*/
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
			//flash_message("error", "BORROWER 1: DOB required.");
			//$submission_error = true;
		}
		if(P('borrower1_uid') && P('borrower1_dob'))
		{
			$dob_date = iso_date(P('borrower1_dob'), get_option('date_input_format', '%d-%m-%Y'));
			$format = 'Y-m-d';
			$d = DateTime::createFromFormat($format, $dob_date);
			if(!$d || $d->format($format) != $dob_date)
			{
				flash_message("error", "BORROWER 1: DOB is not valid.");
				$submission_error = true;
			}
		}
		if(P('borrower1_uid') && !P('borrower1_pincode'))
		{
			flash_message("error", "BORROWER 1: Postal Code required.");
			$submission_error = true;
		}
		// if(P('borrower1_address2') && !P('borrower1_business_pincode'))
		// {
			// flash_message("error", "BORROWER 1: Business Postal Code required.");
			// $submission_error = true;
		// }
		if(P('borrower1_pincode') && !is_numeric(P('borrower1_pincode')))
		{
			flash_message("error", "BORROWER 1: Postal Code can only contain numbers.");
			$submission_error = true;
		}
		if(P('borrower1_business_pincode') && !is_numeric(P('borrower1_business_pincode')))
		{
			flash_message("error", "BORROWER 1: Business Postal Code can only contain numbers.");
			$submission_error = true;
		}

		// if(P('borrower2_address2') && !P('borrower2_business_pincode'))
		// {
			// flash_message("error", "BORROWER 2: Business Postal Code required.");
			// $submission_error = true;
		// }
		if(P('borrower2_business_pincode') && !is_numeric(P('borrower2_business_pincode')))
		{
			flash_message("error", "BORROWER 2: Business Postal Code can only contain numbers.");
			$submission_error = true;
		}
		
		// if(P('surety1_address2') && !P('surety1_business_pincode'))
		// {
			// flash_message("error", "SURETY 1: Business Postal Code required.");
			// $submission_error = true;
		// }
		if(P('surety1_business_pincode') && !is_numeric(P('surety1_business_pincode')))
		{
			flash_message("error", "SURETY 1: Business Postal Code can only contain numbers.");
			$submission_error = true;
		}

		// if(P('surety2_address2') && !P('surety2_business_pincode'))
		// {
			// flash_message("error", "SURETY 2: Business Postal Code required.");
			// $submission_error = true;
		// }
		if(P('surety2_business_pincode') && !is_numeric(P('surety2_business_pincode')))
		{
			flash_message("error", "SURETY 2: Business Postal Code can only contain numbers.");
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
			//(2016-03-29)Ryan: make these fields to be mandatory for both Add/Edit GLF and old disbursement form
			if(get_option("enable_mlcb_integration"))
			{
				if(!P('borrower1_gender') || strtolower(P('borrower1_gender')) == "select")
				{
					flash_message("error", "BORROWER 1: Gender required.");
					$submission_error = true;
				}
				if(!P('borrower1_ethnic_group_id'))
				{
					flash_message("error", "BORROWER 1: Ethnic Group required.");
					$submission_error = true;
				}
				if(!P('borrower1_specialisation_code'))
				{
					flash_message("error", "BORROWER 1: Specialisation required.");
					$submission_error = true;
				}
				if(!P('borrower1_position_code'))
				{
					flash_message("error", "BORROWER 1: Position required.");
					$submission_error = true;
				}
				if(!P('borrower1_country_address_id'))
				{
					flash_message("error", "BORROWER 1: Country of Address required.");
					$submission_error = true;
				}
				if(!P('borrower1_property_ownership'))
				{
					flash_message("error", "BORROWER 1: Property Ownership required.");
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
			//flash_message("error", "BORROWER 1: Annual Income cannot be 0.");
			//$submission_error = true;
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
		if(P('borrower1_business_pincode') && strlen(P('borrower1_business_pincode')) != 6 && $is_national)
		{
			flash_message("error", "BORROWER 1: Business Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('borrower2_pincode') && strlen(P('borrower2_pincode')) != 6 && $is_national_borrower2)
		{
			flash_message("error", "BORROWER 2: Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('borrower2_business_pincode') && strlen(P('borrower2_business_pincode')) != 6 && $is_national_borrower2)
		{
			flash_message("error", "BORROWER 2: Business Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('surety1_uid') && strlen(P('surety1_uid')) != 9 && $is_national_surety1)
		{
			flash_message("error", "SURETY 1: Only 9 alphanumeric characters allowed for NRIC of Singapore Citizen/Singaporean PR borrowers.");
			$submission_error = true;
		}
		if(P('surety1_pincode') && strlen(P('surety1_pincode')) != 6 && $is_national_surety1)
		{
			flash_message("error", "SURETY 1: Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('surety1_business_pincode') && strlen(P('surety1_business_pincode')) != 6 && $is_national)
		{
			flash_message("error", "SURETY 1: Business Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('surety2_uid') && strlen(P('surety2_uid')) != 9 && $is_national_surety2)
		{
			flash_message("error", "SURETY 2: Only 9 alphanumeric characters allowed for NRIC of Singapore Citizen/Singaporean PR borrowers.");
			$submission_error = true;
		}
		if(P('surety2_pincode') && strlen(P('surety2_pincode')) != 6 && $is_national)
		{
			flash_message("error", "SURETY 2: Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('surety2_business_pincode') && strlen(P('surety2_business_pincode')) != 6 && $is_national)
		{
			flash_message("error", "SURETY 2: Business Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('borrower2_uid'))
		{
			if(!P('borrower2_name'))
			{
				flash_message("error", "BORROWER: Customer 2 Name required.");
				$submission_error = true;
			}
			//(2016-03-29)Ryan: make these fields to be mandatory for both Add/Edit GLF and old disbursement form
			if(get_option("enable_mlcb_integration"))
			{
				if(!P('borrower2_gender') || strtolower(P('borrower2_gender')) == "select")
				{
					flash_message("error", "BORROWER 1: Gender required.");
					$submission_error = true;
				}
				if(!P('borrower2_ethnic_group_id'))
				{
					flash_message("error", "BORROWER 1: Ethnic Group required.");
					$submission_error = true;
				}
				if(!P('borrower2_specialisation_code'))
				{
					flash_message("error", "BORROWER 1: Specialisation required.");
					$submission_error = true;
				}
				if(!P('borrower2_position_code'))
				{
					flash_message("error", "BORROWER 1: Position required.");
					$submission_error = true;
				}
				if(!P('borrower2_country_address_id'))
				{
					flash_message("error", "BORROWER 1: Country of Address required.");
					$submission_error = true;
				}
				if(!P('borrower2_property_ownership'))
				{
					flash_message("error", "BORROWER 1: Property Ownership required.");
					$submission_error = true;
				}
			}
		}
		if(P('surety1_uid'))
		{
			if(!P('surety1_name'))
			{
				flash_message("error", "SURETY: Surety 1 Name required.");
				$submission_error = true;
			}
			//(2016-03-29)Ryan: make these fields to be mandatory for both Add/Edit GLF and old disbursement form
			if(get_option("enable_mlcb_integration") && P('source') == "giveloan")
			{
				if(!P('surety1_gender') || strtolower(P('surety1_gender')) == "select")
				{
					flash_message("error", "BORROWER 1: Gender required.");
					$submission_error = true;
				}
				if(!P('surety1_ethnic_group_id'))
				{
					flash_message("error", "BORROWER 1: Ethnic Group required.");
					$submission_error = true;
				}
				if(!P('surety1_specialisation_code'))
				{
					flash_message("error", "BORROWER 1: Specialisation required.");
					$submission_error = true;
				}
				if(!P('surety1_position_code'))
				{
					flash_message("error", "BORROWER 1: Position required.");
					$submission_error = true;
				}
				if(!P('surety1_country_address_id'))
				{
					flash_message("error", "BORROWER 1: Country of Address required.");
					$submission_error = true;
				}
				if(!P('surety1_property_ownership'))
				{
					flash_message("error", "BORROWER 1: Property Ownership required.");
					$submission_error = true;
				}
			}
		}
		if(P('surety2_uid'))
		{
			if(!P('surety2_name'))
			{
				flash_message("error", "SURETY: Surety 2 Name required.");
				$submission_error = true;
			}
			//(2016-03-29)Ryan: make these fields to be mandatory for both Add/Edit GLF and old disbursement form
			if(get_option("enable_mlcb_integration") && P('source') == "giveloan")
			{
				if(!P('surety2_gender') || strtolower(P('surety2_gender')) == "select")
				{
					flash_message("error", "BORROWER 1: Gender required.");
					$submission_error = true;
				}
				if(!P('surety2_ethnic_group_id'))
				{
					flash_message("error", "BORROWER 1: Ethnic Group required.");
					$submission_error = true;
				}
				if(!P('surety2_specialisation_code'))
				{
					flash_message("error", "BORROWER 1: Specialisation required.");
					$submission_error = true;
				}
				if(!P('surety2_position_code'))
				{
					flash_message("error", "BORROWER 1: Position required.");
					$submission_error = true;
				}
				if(!P('surety2_country_address_id'))
				{
					flash_message("error", "BORROWER 1: Country of Address required.");
					$submission_error = true;
				}
				if(!P('surety2_property_ownership'))
				{
					flash_message("error", "BORROWER 1: Property Ownership required.");
					$submission_error = true;
				}
			}
		}

		//nationality vs uid vs idtype checks
		if((P('borrower1_identification_type_id') == "1" || P('borrower1_identification_type_id') == "2") && (strtoupper(substr(P('borrower1_uid'), 0, 1)) != "S" ||  strtoupper(substr(P('borrower1_uid'), 0, 1)) != "T"))
		{
			//flash_message("error", "Customer 1: ID No.(Foreign Pattern) doesn't match with ID type(Singapore NRIC/PR).");
			//$submission_error = true;
		}
		if((P('borrower1_identification_type_id') != "1" && P('borrower1_identification_type_id') != "2") && (strtoupper(substr(P('borrower1_uid'), 0, 1)) == "S" || strtoupper(substr(P('borrower1_uid'), 0, 1)) == "T"))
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

		//if they choose loan type - secured - and the borrower’s annual income is below $30,000 - the EIR cannot be more than 13%
		if(P('application1_loan_type_id') == "1" && P('borrower1_uid') && !get_option("disable_borrower_annual_income_checks"))
		{
			if($combined_annual_income < 30000 && $eir > 13)
			{
				flash_message("error", "EIR: Secured loans cannot have an EIR of more than 13% if borrower's annual income is less than 30k.");
				$submission_error = true;
			}
		}
		if(P('application1_loan_type_id') != "1" && P('borrower1_uid') && !get_option("disable_borrower_annual_income_checks"))
		{
			if($this->called_method == "edit")
			{
				$edit_id = $this->db->mres($_GET['id']);
				$exclude_current_loan = " ap.id != $edit_id AND ";
			}
			$os_loan_amount = $this->db->get_first("SELECT SUM(d.amount - (SELECT IFNULL(SUM(r.principal), 0) FROM repayments r where disbursement_id = d.id AND cheque_dishonour !='1' AND r.deleted = 0)) FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ap.deleted = 0 AND $exclude_current_loan b.uid = '" . $this->db->mres(P('borrower1_uid')) . "' AND borrower_type_id = '1'");
			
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
					/*Deprecated on 27062015
					$account_number_prefix = $this->db->get_first("SELECT account_number_prefix FROM disbursements ORDER BY id DESC LIMIT 1");
					if(!$account_number_prefix) $account_number_prefix = $this->db->get_first("SELECT value FROM `options` WHERE name = 'account_number_prefix'");
					$account_number_suffix = $this->db->get_first("SELECT account_number_suffix FROM disbursements ORDER BY id DESC LIMIT 1");
					if(!$account_number_suffix) $account_number_suffix = $this->db->get_first("SELECT value FROM `options` WHERE name = 'account_number_suffix'");
					
					$number = $this->db->get_first("SELECT REPLACE(REPLACE(account_number, IFNULL('$account_number_prefix', 0), ''), IFNULL('$account_number_suffix', 0), '') FROM disbursements ORDER BY id DESC LIMIT 1") + 1;
					$width = get_option("account_number_width") ? get_option("account_number_width") : 0;
					$account_number = get_option("account_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("account_number_suffix");
					*/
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

	function custom_validate_oct2015()
	{
		$submission_error = false;

		$ps_dates = P('payment_schedule1_date');
		$ps_principals = P('payment_schedule1_principal');
		$ps_interests = P('payment_schedule1_interest');
		$total_ps_principal = 0;

		// if(P('borrower1_country_id') == "1" || P('borrower1_country_id') == "2")
		// 	$is_national = true;

		if(!P('disbursement1_mlcb_application_id') AND get_option("enable_mlcb_integration"))
		{
			flash_message("error", "DISBURSEMENT: Please select MLCB Application No.");
			$submission_error = true;
		}
		
		
		//DP validation added on 13-08-2019
		if(get_option("enable_mlcb_integration")){
			$monthly_foreign_loan=15;
			$yearly_foreign_loan=50;
			$max_foreign_loan_count=300;
			$max_foreign_loan_os=150000;
			load_helper("dpvalidation");
			$validation_applicable=0;
			$dp_borrowers=array();
			if(P('LonPro')=='I'){
				
				if(!empty(P('borrower1_identification_type_id'))){
					$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".P('borrower1_identification_type_id')."'");
					if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){	
					$validation_applicable=1;
					$dp_borrowers[]=P('borrower1_uid');
					}
				}
				if(!empty(P('borrower2_identification_type_id'))){
					$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".P('borrower2_identification_type_id')."'");
					if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){	
					$validation_applicable=1;
					$dp_borrowers[]=P('borrower2_uid');
					}
				}
			}else{
				/*
				if(!empty(P('borrower1_identification_type_id'))){
					$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".P('borrower1_identification_type_id')."'");
					if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){	
					$validation_applicable=1;
					$dp_borrowers[]=P('borrower1_uid');
					}
				}
				if(!empty(P('borrower2_identification_type_id'))){
					$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".P('borrower2_identification_type_id')."'");
					if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){	
					$validation_applicable=1;
					$dp_borrowers[]=P('borrower2_uid');
					}
				}
				if(empty(P('borrower1_identification_type_id')) && empty(P('borrower2_identification_type_id'))){
					$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".P('corporate_borrower1_identification_type_id')."'");
					if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){	
					$validation_applicable=1;
					$dp_borrowers[]=P('corporate_borrower1_uid');
					}
					
				}
				*/
			}
			
			$loan_type=$this->db->get_first("SELECT name FROM loan_types WHERE id = '".P('application1_loan_type_id')."'");

			$isDCL=$this->db->get_first("SELECT isDCL FROM mlcb_applications WHERE id = '".P('disbursement1_mlcb_application_id')."'");

			if($loan_type!='Unsecured'){	
				//$validation_applicable=0;
			}
			
			if($validation_applicable==1){	
				
				//total active foreign loan
				if($loan_type=='Unsecured'){
					$loan_date=iso_date(P('application1_date'), get_option('date_input_format' , '%d-%m-%Y'));
					$first_day_this_month = date('Y-m-01',strtotime($loan_date)); // hard-coded '01' for first day
					$last_day_this_month  = date('Y-m-t',strtotime($loan_date));
					
					$monthly_foreign_loan_count=get_foreign_loan_count_between_date($first_day_this_month, $last_day_this_month, $dp_borrowers);

					if ($isDCL == 0) {

						if($monthly_foreign_loan_count > $monthly_foreign_loan){
							flash_message("error", "You have already reached the cap of $monthly_foreign_loan unique foreign borrowers this month");
							$submission_error = true;
						}
					}

					$first_day_this_month = date('Y-01-01',strtotime($loan_date)); // hard-coded '01' for first day
					$last_day_this_month  = date('Y-12-31',strtotime($loan_date));
					
					$monthly_foreign_loan_count=get_foreign_loan_count_between_date($first_day_this_month, $last_day_this_month, $dp_borrowers);

					if ($isDCL == 0) {

						if($monthly_foreign_loan_count > $yearly_foreign_loan){
							flash_message("error", "You have already reached the cap of $yearly_foreign_loan unique foreign borrowers this year");
							$submission_error = true;
						}
					}

					$all_foreign_loan_count=get_total_foreign_loan_count($dp_borrowers);
					//print $all_foreign_loan_count;die();
					if ($isDCL == 0) {
						if($all_foreign_loan_count > $max_foreign_loan_count){
							flash_message("error", "You have already reached the total cap of $max_foreign_loan_count active foreign borrowers");
							$submission_error = true;
							}
				
					//total loan os validation
						if(get_total_foreign_loan_os(P('disbursement1_amount')) >  $max_foreign_loan_os){
							$max_foreign_loan_os=number_format($max_foreign_loan_os,2);
							flash_message("error", "You have already reached the total cap of \$$max_foreign_loan_os outstanding principal for foreigner loans");
							$submission_error = true;
						}	
					}
					
				}
				
			
			}
		}
		
		//NEW VALIDATION FOR MLCB 4.8
		
		if((P('LonPro')=='Select' || P('LonPro')=='' )  AND get_option("enable_mlcb_integration"))
		{
			//flash_message("error", "DISBURSEMENT: Please select Type of Loan Product.");
			//$submission_error = true;
		}
		
		if((P('LonCon')=='Select' || P('LonCon')=='' )  AND get_option("enable_mlcb_integration"))
		{
			//flash_message("error", "DISBURSEMENT: Please select Customer Consent.");
			//$submission_error = true;
		}
		
		//business type 
		
		if(P('LonPro')=='C'  AND P('borrower1_uid') AND (P('borrower1_business_type_id')=='Select' || P('borrower1_business_type_id')=='' ) AND get_option("enable_mlcb_integration"))
		{
			flash_message("error", "BORROWER 1: Please select Business Type.");
			$submission_error = true;
		}
		if(P('LonPro')=='C'  AND P('borrower2_uid') AND (P('borrower2_business_type_id')=='Select' || P('borrower2_business_type_id')=='' ) AND get_option("enable_mlcb_integration"))
		{
			flash_message("error", "BORROWER 2: Please select Business Type.");
			$submission_error = true;
		}
		//Customer Consent
		if( P('borrower1_uid') AND (P('borrower1_LonCon')=='Select' || P('borrower1_LonCon')=='' ) AND get_option("enable_mlcb_integration"))
		{
			//flash_message("error", "BORROWER 1: Please select Customer Consent.");
			//$submission_error = true;
		}
		if( P('borrower1_uid') AND (P('borrower1_LonCon')=='Select' || P('borrower2_LonCon')=='' ) AND get_option("enable_mlcb_integration"))
		{
			//flash_message("error", "BORROWER 2: Please select Customer Consent.");
			//$submission_error = true;
		}
		if( P('surety1_uid') AND (P('surety1_LonCon')=='Select' || P('surety1_LonCon')=='' ) AND get_option("enable_mlcb_integration"))
		{
			//flash_message("error", "SURETY 1: Please select Customer Consent.");
			//$submission_error = true;
		}
		if( P('surety2_uid') AND (P('surety2_LonCon')=='Select' || P('surety2_LonCon')=='' ) AND get_option("enable_mlcb_integration"))
		{
			//flash_message("error", "SURETY 2: Please select Customer Consent.");
			//$submission_error = true;
		}
		if( P('surety3_uid') AND (P('surety3_LonCon')=='Select' || P('surety3_LonCon')=='' ) AND get_option("enable_mlcb_integration"))
		{
			//flash_message("error", "SURETY 3: Please select Customer Consent.");
			//$submission_error = true;
		}
		if( P('surety4_uid') AND (P('surety4_LonCon')=='Select' || P('surety4_LonCon')=='' ) AND get_option("enable_mlcb_integration"))
		{
			//flash_message("error", "SURETY 4: Please select Customer Consent.");
			//$submission_error = true;
		}
		
		if(P('LonPro')=='C' )
		{
			if( P('borrower1_uid')){
				if((P('borrower1_business_type_id')=='Select' || P('borrower1_business_type_id')=='' ) ){
					flash_message("error", "BORROWER 1: Please select Type of Residential / Incorporation Property.");
					$submission_error = true;
				}
				if((P('borrower1_acra_pos_id')=='Select' || P('borrower1_acra_pos_id')=='' ) ){
					flash_message("error", "BORROWER 1: Please select ACRA Position.");
					$submission_error = true;
				}
				if(!P('borrower1_blk')){
					flash_message("error", "BORROWER 1: Please enter Block.");
					$submission_error = true;
				}
				if(!P('borrower1_unit')){
					//flash_message("error", "BORROWER 1: Please enter Unit.");
					//$submission_error = true;
				}
				if(!P('borrower1_street')){
					flash_message("error", "BORROWER 1: Please enter Street.");
					$submission_error = true;
				}
				if(!P('borrower1_building')){
					//flash_message("error", "BORROWER 1: Please enter Building.");
					//$submission_error = true;
				}
				
			}
			
			
		}

			if(P('borrower1_uid'))
			{
				if(get_option("enable_mlcb_integration"))
				{
				//4.8
				
				if(P('borrower1_country_address_id')=='Select' || P('borrower1_country_address_id')=='')
				{
					flash_message("error", "BORROWER 1: Property Ownership required.");
					$submission_error = true;
				}
				
				if(P('borrower1_ProTyp')=='Select' || P('borrower1_ProTyp')=='')
				{
					flash_message("error", "BORROWER 1: Type of Residential / Incorporation Property required.");
					$submission_error = true;
				}
				if(P('borrower1_ConCtyCode')=='Select' || P('borrower1_ConCtyCode')=='')
				{
					flash_message("error", "BORROWER 1: Country Code required.");
					$submission_error = true;
				}
				if(!P('borrower1_hand_phone'))
				{
					flash_message("error", "BORROWER 1: Hand Phone required.");
					$submission_error = true;
				}
				
				if(P('borrower1_country_address_id')==1){
					if(!P('borrower1_blk'))
					{
						flash_message("error", "BORROWER 1: Block required.");
						$submission_error = true;
					}
					if(!P('borrower1_unit')  && P('borrower1_ProTyp') == 'NL')
					{
						flash_message("error", "BORROWER 1: Unit required.");
						$submission_error = true;
					}
					if(!P('borrower1_street'))
					{
						flash_message("error", "BORROWER 1: Street required.");
						$submission_error = true;
					}
					if(!P('borrower1_building'))
					{
						//flash_message("error", "BORROWER 1: Building required.");
						//$submission_error = true;
					}
				
				}else{
					if(!P('borrower1_address1'))
					{
						flash_message("error", "BORROWER 1: Mailing Address required.");
						$submission_error = true;
					}
				
				}
				//4.8 end
			}
		}
			if(P('borrower2_uid'))
			{
				if(get_option("enable_mlcb_integration"))
				{
				//4.8
				
				if(P('borrower2_country_address_id')=='Select' || P('borrower2_country_address_id')=='')
				{
					flash_message("error", "BORROWER 2: Property Ownership required.");
					$submission_error = true;
				}
				
				if(P('borrower2_ProTyp')=='Select' || P('borrower2_ProTyp')=='')
				{
					flash_message("error", "BORROWER 2: Type of Residential / Incorporation Property required.");
					$submission_error = true;
				}
				
				if(P('borrower2_ConCtyCode')=='Select' || P('borrower2_ConCtyCode')=='')
				{
					flash_message("error", "BORROWER 2: Country Code required.");
					$submission_error = true;
				}
				if(!P('borrower2_hand_phone'))
				{
					flash_message("error", "BORROWER 2: Hand Phone required.");
					$submission_error = true;
				}
				if(P('borrower2_country_address_id')==1){
					if(!P('borrower2_blk'))
					{
						flash_message("error", "BORROWER 2: Block required.");
						$submission_error = true;
					}
					if(!P('borrower2_unit')  && P('borrower2_ProTyp') == 'NL')
					{
						flash_message("error", "BORROWER 2: Unit required.");
						$submission_error = true;
					}
					if(!P('borrower2_street'))
					{
						flash_message("error", "BORROWER 2: Street required.");
						$submission_error = true;
					}
					if(!P('borrower2_building'))
					{
						//flash_message("error", "BORROWER 2: Building required.");
						//$submission_error = true;
					}
				
				}else{
					if(!P('borrower2_address2'))
					{
						flash_message("error", "BORROWER 2: Mailing Address required.");
						$submission_error = true;
					}
				
				}
				//4.8 end
			}
		}
		if(P('surety1_uid'))
		{
			if(get_option("enable_mlcb_integration"))
			{
			//4.8
			
			if(P('surety1_country_address_id')=='Select' || P('surety1_country_address_id')=='')
			{
				flash_message("error", "SURETY 1: Property Ownership required.");
				$submission_error = true;
			}
			
			if(P('surety1_ProTyp')=='Select' || P('surety1_ProTyp')=='')
			{
				flash_message("error", "SURETY 1: Type of Residential / Incorporation Property required.");
				$submission_error = true;
			}
				if(P('surety1_ConCtyCode')=='Select' || P('surety1_ConCtyCode')=='')
				{
					flash_message("error", "SURETY 1: Country Code required.");
					$submission_error = true;
				}
				if(!P('surety1_hand_phone'))
				{
					flash_message("error", "SURETY 1: Hand Phone required.");
					$submission_error = true;
				}
			
			if(P('surety1_country_address_id')==1){
				if(!P('surety1_blk'))
				{
					flash_message("error", "SURETY 1: Block required.");
					$submission_error = true;
				}
				if(!P('surety1_unit')  && P('surety1_ProTyp') == 'NL')
				{
					flash_message("error", "SURETY 1: Unit required.");
					$submission_error = true;
				}
				if(!P('surety1_street'))
				{
					flash_message("error", "SURETY 1: Street required.");
					$submission_error = true;
				}
				if(!P('surety1_building'))
				{
					//flash_message("error", "SURETY 1: Building required.");
					//$submission_error = true;
				}
			
			}else{
				if(!P('surety1_address1'))
				{
					flash_message("error", "SURETY 1: Mailing Address required.");
					$submission_error = true;
				}
			
			}
			//4.8 end
		}
	}
		if(P('surety2_uid'))
		{
			if(get_option("enable_mlcb_integration"))
			{
			//4.8
			
			if(P('surety2_country_address_id')=='Select' || P('surety2_country_address_id')=='')
			{
				flash_message("error", "SURETY 2: Property Ownership required.");
				$submission_error = true;
			}
			
			if(P('surety2_ProTyp')=='Select' || P('surety2_ProTyp')=='')
			{
				flash_message("error", "SURETY 2: Type of Residential / Incorporation Property required.");
				$submission_error = true;
			}
				if(P('surety2_ConCtyCode')=='Select' || P('surety2_ConCtyCode')=='')
				{
					flash_message("error", "SURETY 2: Country Code required.");
					$submission_error = true;
				}
				if(!P('surety2_hand_phone'))
				{
					flash_message("error", "SURETY 2: Hand Phone required.");
					$submission_error = true;
				}
			
			if(P('surety2_country_address_id')==1){
				if(!P('surety2_blk'))
				{
					flash_message("error", "SURETY 2: Block required.");
					$submission_error = true;
				}
				if(!P('surety2_unit')  && P('surety2_ProTyp') == 'NL')
				{
					flash_message("error", "SURETY 2: Unit required.");
					$submission_error = true;
				}
				if(!P('surety2_street'))
				{
					flash_message("error", "SURETY 2: Street required.");
					$submission_error = true;
				}
				if(!P('surety2_building'))
				{
					//flash_message("error", "SURETY 2: Building required.");
					//$submission_error = true;
				}
			
			}else{
				if(!P('surety2_address2'))
				{
					flash_message("error", "SURETY 2: Mailing Address required.");
					$submission_error = true;
				}
			
			}
			//4.8 end
		}
	}
		if(P('surety3_uid'))
		{
			if(get_option("enable_mlcb_integration"))
			{
			//4.8
			
			if(P('surety3_country_address_id')=='Select' || P('surety3_country_address_id')=='')
			{
				flash_message("error", "SURETY 3: Property Ownership required.");
				$submission_error = true;
			}
			
			if(P('surety3_ProTyp')=='Select' || P('surety3_ProTyp')=='')
			{
				flash_message("error", "SURETY 3: Type of Residential / Incorporation Property required.");
				$submission_error = true;
			}
				if(P('surety3_ConCtyCode')=='Select' || P('surety3_ConCtyCode')=='')
				{
					flash_message("error", "SURETY 3: Country Code required.");
					$submission_error = true;
				}
				if(!P('surety3_hand_phone'))
				{
					flash_message("error", "SURETY 3: Hand Phone required.");
					$submission_error = true;
				}
			
			if(P('surety3_country_address_id')==1){
				if(!P('surety3_blk'))
				{
					flash_message("error", "SURETY 3: Block required.");
					$submission_error = true;
				}
				if(!P('surety3_unit')  && P('surety3_ProTyp') == 'NL')
				{
					flash_message("error", "SURETY 3: Unit required.");
					$submission_error = true;
				}
				if(!P('surety3_street'))
				{
					flash_message("error", "SURETY 3: Street required.");
					$submission_error = true;
				}
				if(!P('surety3_building'))
				{
					//flash_message("error", "SURETY 3: Building required.");
					//$submission_error = true;
				}
			
			}else{
				if(!P('surety3_address2'))
				{
					flash_message("error", "SURETY 3: Mailing Address required.");
					$submission_error = true;
				}
			
			}
			//4.8 end
		}
	}
		if(P('surety4_uid'))
		{
			if(get_option("enable_mlcb_integration"))
			{
			//4.8
			
			if(P('surety4_country_address_id')=='Select' || P('surety4_country_address_id')=='')
			{
				flash_message("error", "SURETY 4: Property Ownership required.");
				$submission_error = true;
			}
			
			if(P('surety4_ProTyp')=='Select' || P('surety4_ProTyp')=='')
			{
				flash_message("error", "SURETY 4: Type of Residential / Incorporation Property required.");
				$submission_error = true;
			}
				if(P('surety4_ConCtyCode')=='Select' || P('surety4_ConCtyCode')=='')
				{
					flash_message("error", "SURETY 4: Country Code required.");
					$submission_error = true;
				}
				if(!P('surety4_hand_phone'))
				{
					flash_message("error", "SURETY 4: Hand Phone required.");
					$submission_error = true;
				}
			
			if(P('surety4_country_address_id')==1){
				if(!P('surety4_blk'))
				{
					flash_message("error", "SURETY 4: Block required.");
					$submission_error = true;
				}
				if(!P('surety4_unit')  && P('surety4_ProTyp') == 'NL')
				{
					flash_message("error", "SURETY 4: Unit required.");
					$submission_error = true;
				}
				if(!P('surety4_street'))
				{
					flash_message("error", "SURETY 4: Street required.");
					$submission_error = true;
				}
				if(!P('surety4_building'))
				{
					//flash_message("error", "SURETY 4: Building required.");
					//$submission_error = true;
				}
			
			}else{
				if(!P('surety4_address2'))
				{
					flash_message("error", "SURETY 4: Mailing Address required.");
					$submission_error = true;
				}
			
			}
			//4.8 end
		}
	}
	
		if(P('corporate_borrower1_uid'))
		{

			if(get_option("enable_mlcb_integration"))
			{
			//4.8
			if(P('corporate_borrower1_country_address_id')=='Select' || P('corporate_borrower1_country_address_id')=='')
			{
				flash_message("error", "CORP BORR: Property Ownership required.");
				$submission_error = true;
			}
			
			if(P('corporate_borrower1_business_type_id')=='Select' || P('corporate_borrower1_business_type_id')=='')
			{
				flash_message("error", "CORP BORR: Business Type required.");
				$submission_error = true;
			}
			if(P('corporate_borrower1_ProTyp')=='Select' || P('corporate_borrower1_ProTyp')=='')
			{
				flash_message("error", "CORP BORR: Type of Residential / Incorporation Property required.");
				$submission_error = true;
			}
			
			
			if(P('corporate_borrower1_country_address_id')==1){
				if(!P('corporate_borrower1_blk'))
				{
					flash_message("error", "CORP BORR: Block required.");
					$submission_error = true;
				}
				if(!P('corporate_borrower1_unit')  && P('corporate_borrower1_ProTyp') == 'NL')
				{
					flash_message("error", "CORP BORR: Unit required.");
					$submission_error = true;
				}
				if(!P('corporate_borrower1_street'))
				{
					flash_message("error", "CORP BORR: Street required.");
					$submission_error = true;
				}
				if(!P('corporate_borrower1_building'))
				{
					//flash_message("error", "CORP BORR: Building required.");
					//$submission_error = true;
				}
			
			}else{
				if(!P('corporate_borrower1_address1'))
				{
					flash_message("error", "CORP BORR: Mailing Address required.");
					$submission_error = true;
				}
			
			}
			
				if(P('cr_ConCtyCode')=='Select' || P('cr_ConCtyCode')=='')
				{
					flash_message("error", "COMPANY REP: Country Code required.");
					$submission_error = true;
				}
				if(!P('corporate_borrower1_hand_phone'))
				{
					flash_message("error", "COMPANY REP: Hand Phone required.");
					$submission_error = true;
				}
			
			if(P('cr_LonCon')=='Select' || P('cr_LonCon')=='')
			{
				flash_message("error", "COMPANY REP: Customer Consent required.");
				$submission_error = true;
			}
			if(P('cr_gender')=='Select' || P('cr_gender')=='')
			{
				flash_message("error", "COMPANY REP: Gender required.");
				$submission_error = true;
			}
			if(!P('cr_dob'))
			{
				flash_message("error", "COMPANY REP: DOB required.");
				$submission_error = true;
			}
			if(P('cr_ethnic_group_id')=='Select' || P('cr_ethnic_group_id')=='')
			{
				flash_message("error", "COMPANY REP: Ethnic Group required.");
				$submission_error = true;
			}
			if(!P('cr_specialisation_code'))
			{
				flash_message("error", "COMPANY REP: Specialisation required.");
				$submission_error = true;
			}
			if(!P('cr_position_code'))
			{
				flash_message("error", "COMPANY REP: Position required.");
				$submission_error = true;
			}
			if(P('cr_country_address_id')=='Select' || P('cr_country_address_id')=='')
			{
				flash_message("error", "COMPANY REP: Country of Address required.");
				$submission_error = true;
			}
			/*
			if(P('cr_property_ownership')=='Select' || P('cr_property_ownership')=='')
			{
				flash_message("error", "COMPANY REP: Property Ownership required.");
				$submission_error = true;
			}
			*/
			if(P('cr_acra_pos_id')=='Select' || P('cr_acra_pos_id')=='')
			{
				flash_message("error", "COMPANY REP: ACRA Position required.");
				$submission_error = true;
			}
			if(P('cr_ProTyp')=='Select' || P('cr_ProTyp')=='')
			{
				flash_message("error", "COMPANY REP: Type of Residential / Incorporation Property required.");
				$submission_error = true;
			}
			
			if(P('cr_country_address_id')==1){
				if(!P('cr_blk'))
				{
					flash_message("error", "COMPANY REP: Block required.");
					$submission_error = true;
				}
				if(!P('cr_unit')  && P('cr_ProTyp') == 'NL')
				{
					flash_message("error", "COMPANY REP: Unit required.");
					$submission_error = true;
				}
				if(!P('cr_street'))
				{
					flash_message("error", "COMPANY REP: Street required.");
					$submission_error = true;
				}
				if(!P('cr_building'))
				{
					//flash_message("error", "COMPANY REP: Building required.");
					//$submission_error = true;
				}
			
			}else{
				if(!P('cr_address1'))
				{
					flash_message("error", "COMPANY REP: Mailing Address required.");
					$submission_error = true;
				}
			
			}
			if(P('cr_ConCtyCode')=='Select' || P('cr_ConCtyCode')=='')
			{
				flash_message("error", "COMPANY REP: Country Code required.");
				$submission_error = true;
			}
				if(!P('cr_pincode'))
				{
					flash_message("error", "COMPANY REP: Postal Code required.");
					$submission_error = true;
				}
			//4.8 end
		}
	}
	
		//NEW VALIDATION FOR MLCB 4.8 END
		
		if(P('borrower1_identification_type_id') == "1" || P('borrower1_identification_type_id') == "2")
			$is_national = true;
		if(P('borrower2_identification_type_id') == "1" || P('borrower2_identification_type_id') == "2")
			$is_national_borrower2 = true;
		if(P('surety1_identification_type_id') == "1" || P('surety1_identification_type_id') == "2")
			$is_national_surety1 = true;
		if(P('surety2_identification_type_id') == "1" || P('surety2_identification_type_id') == "2")
			$is_national_surety2 = true;

		if(!P('disbursement1_payment_frequency_id'))
		{
			flash_message("error", "DISBURSEMENT: Please select the payment frequency of the loan.");
			$submission_error = true;
		}
		else
		{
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
		}
		
		if($this->called_method == 'add' && (get_option("enable_mlcb_integration") && !get_option("make_mlcb_application_no_optional") && !P('disbursement1_mlcb_application_id')))
		{
			flash_message("error", "MLCB Application number is required.");
			$submission_error = true;
		}
		
		if(get_option("show_branch_selection")){
			if(!P('disbursement1_branch_id'))
			{
				flash_message("error", "Branch name required.");
				$submission_error = true;
			}
		}
		
		if(get_option("enable_qiannow_system")){
			if(!P('disbursement1_referral_id'))
			{
				//flash_message("error", "Referral name required.");
				//$submission_error = true;
			}
			if(!P('disbursement1_source_of_fund_id'))
			{
				//flash_message("error", "Source of found required.");
				//$submission_error = true;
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
		// if(P('loan_plan1_interest_rate') > 0 && P('disbursement1_eir') <= 0)
		// {
		// 	flash_message("error", "APPLICATION: EIR cannot be <= zero if Interest Rate is positive.");
		// 	$submission_error = true;
		// }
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
		if(0 == P('application1_model_price') + P('application1_model_price2') + P('application1_model_price3') + P('application1_model_price4') + P('application1_model_price5'))
		{
			flash_message("error", "Sales Details: Model price missing.");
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
		if(P('disbursement1_payment_frequency_id') && strtotime(P('disbursement1_first_payment_date')) != strtotime($ps_dates[0]))
		{
			flash_message("error", "DISBURSEMENT: First payment date has to be same as the first Payment Schedule date. The first Payment schedule date has been modified to match the 1st pay date");
			$submission_error = true;
		}
		/* if(P('disbursement1_payment_frequency_id') && round(P('disbursement1_amount'), 2) != round($total_ps_principal, 2))
		{
			flash_message("error", "Payment Schedule total($total_ps_principal) doesnt match loan amount(".P('disbursement1_amount')."). Payment schedule has been reset.");
			$submission_error = true;
		} */
		if(!P('disbursement1_book_id'))
		{
			flash_message("error", "DISBURSEMENT: Book 1 required.");
			$submission_error = true;
		}else{
			/*
			if(get_option('enable_negative_cash_check')){
				$balance = $this->db->get_first("SELECT  b.opening_balance + (SELECT IFNULL(SUM(amount), 0) FROM vouchers v WHERE book_id = b.id AND transaction_type='R' AND entry_mode != 'M' AND date <= '2019-03-29' AND date >= '2017-01-01' AND cheque_dishonour != '1' AND v.deleted = 0) - (SELECT IFNULL(SUM(amount), 0) FROM vouchers v WHERE book_id = b.id AND transaction_type='P' AND entry_mode != 'M'  AND cheque_dishonour != '1' AND v.deleted = 0) as balance FROM books b where b.id='".P('disbursement1_book_id')."'");
				if($balance < P('disbursement1_book_amount')){
					flash_message("error", "DISBURSEMENT: Loan amount(".P('disbursement1_book_amount').") is greater than available book balance(".$balance.").");
					$submission_error = true;
				}
			}
			*/
		}
		if(P('disbursement1_book_id1') && !P('disbursement1_book_amount1'))
		{
			flash_message("error", "DISBURSEMENT: Book 2 selected but Amount 2 missing.");
			$submission_error = true;
		}
		if(!P('disbursement1_book_id1') && P('disbursement1_book_amount1'))
		{
			flash_message("error", "DISBURSEMENT: Amount 2 entered (".P('disbursement1_book_amount1').") but Book 2 missing.");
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
		$loan_purpose = $this->db->get_first("SELECT name FROM loan_purposes WHERE id='".P('application1_loan_purpose_id')."' LIMIT 1");
		
		if (get_option('12Lend_default_late_fee')) {
	    	$default_late_fee = get_option('12Lend_default_late_fee');
	    } else {
	    	$default_late_fee = 60;
	    }
	    
		/* if($loan_purpose != 'Business' && P('borrower1_uid') && P('disbursement1_late_fee') > $default_late_fee)
		{
			flash_message("error", "DISBURSEMENT: Late fee cannot be more than ".$default_late_fee. ".");
			$submission_error = true;
		} */

		/* if(diff_date(P('application1_date'), P('disbursement1_first_payment_date')) <= 0)
		{
			flash_message("error", "First Payment Date has to be more than the Application Date.");
			$submission_error = true;
		} */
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
			//flash_message("error", "BORROWER 1: DOB required.");
			//$submission_error = true;
		}
		if(P('borrower1_uid') && P('borrower1_dob'))
		{
			$dob_date = iso_date(P('borrower1_dob'), get_option('date_input_format', '%d-%m-%Y'));
			$format = 'Y-m-d';
			$d = DateTime::createFromFormat($format, $dob_date);
			if(!$d || $d->format($format) != $dob_date)
			{
				flash_message("error", "BORROWER 1: DOB is not valid.");
				$submission_error = true;
			}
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
		// if(P('borrower1_address2') && !P('borrower1_business_pincode'))
		// {
		// 	flash_message("error", "BORROWER 1: Business Postal Code required.");
		// 	$submission_error = true;
		// }
		if(P('borrower1_business_pincode') && !is_numeric(P('borrower1_business_pincode')))
		{
			flash_message("error", "BORROWER 1: Business Postal Code can only contain numbers.");
			$submission_error = true;
		}
		// if(P('borrower2_address2') && !P('borrower2_business_pincode'))
		// {
		// 	flash_message("error", "BORROWER 2: Business Postal Code required.");
		// 	$submission_error = true;
		// }
		if(P('borrower2_business_pincode') && !is_numeric(P('borrower2_business_pincode')))
		{
			flash_message("error", "BORROWER 2: Business Postal Code can only contain numbers.");
			$submission_error = true;
		}
		// if(P('surety1_address2') && !P('surety1_business_pincode'))
		// {
		// 	flash_message("error", "SURETY 1: Business Postal Code required.");
		// 	$submission_error = true;
		// }
		if(P('surety1_business_pincode') && !is_numeric(P('surety1_business_pincode')))
		{
			flash_message("error", "SURETY 1: Business Postal Code can only contain numbers.");
			$submission_error = true;
		}
		// if(P('surety2_uid') && !P('surety2_business_pincode'))
		// if(P('surety2_address2') && !P('surety2_business_pincode'))
		// {
		// 	flash_message("error", "SURETY 2: Business Postal Code required.");
		// 	$submission_error = true;
		// }
		if(P('surety2_business_pincode') && !is_numeric(P('surety2_business_pincode')))
		{
			flash_message("error", "SURETY 2: Business Postal Code can only contain numbers.");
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
			//(2016-03-28)Ryan: make these fields to be mandatory for both Add/Edit GLF and old disbursement form
			if(get_option("enable_mlcb_integration"))
			{
				if(!P('borrower1_gender') || strtolower(P('borrower1_gender')) == "select")
				{
					flash_message("error", "BORROWER 1: Gender required.");
					$submission_error = true;
				}
				if(!P('borrower1_ethnic_group_id'))
				{
					flash_message("error", "BORROWER 1: Ethnic Group required.");
					$submission_error = true;
				}
				if(!P('borrower1_specialisation_code'))
				{
					flash_message("error", "BORROWER 1: Specialisation required.");
					$submission_error = true;
				}
				if(!P('borrower1_position_code'))
				{
					flash_message("error", "BORROWER 1: Position required.");
					$submission_error = true;
				}
				if(!P('borrower1_country_address_id'))
				{
					flash_message("error", "BORROWER 1: Country of Address required.");
					$submission_error = true;
				}
				if(!P('borrower1_property_ownership'))
				{
					flash_message("error", "BORROWER 1: Property Ownership required.");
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
			//flash_message("error", "BORROWER 1: Annual Income cannot be 0.");
			//$submission_error = true;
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
		$loan_purpose = $this->db->get_first("SELECT name FROM loan_purposes WHERE id='".P('application1_loan_purpose_id')."' LIMIT 1");
		if(P('corporate_borrower1_uid') && $loan_purpose != 'Business')
		{
			flash_message("error", "CORPORATE BORROWER: Loan purpose allowed is Business only.");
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
		if(P('borrower1_pincode') && strlen(P('borrower1_pincode')) != 6 && P('borrower1_country_address_id')==1)
		{
			flash_message("error", "BORROWER 1: Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('borrower1_business_pincode') && strlen(P('borrower1_business_pincode')) != 6 && P('borrower1_country_address_id')==1)
		{
			flash_message("error", "BORROWER 1: Business Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('borrower2_pincode') && strlen(P('borrower2_pincode')) != 6 && P('borrower2_country_address_id')==1)
		{
			flash_message("error", "BORROWER 2: Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('borrower2_business_pincode') && strlen(P('borrower2_business_pincode')) != 6 && P('borrower2_country_address_id')==1)
		{
			flash_message("error", "BORROWER 2: Business Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('surety1_uid') && strlen(P('surety1_uid')) != 9 && $is_national_surety1)
		{
			flash_message("error", "SURETY 1: Only 9 alphanumeric characters allowed for NRIC of Singapore Citizen/Singaporean PR borrowers.");
			$submission_error = true;
		}
		if(P('surety1_uid') && !P('surety1_dob'))
		{
			flash_message("error", "SURETY 1:  DOB required.");
			$submission_error = true;
		}
		if(P('surety1_uid') && P('surety1_dob'))
		{
			$dob_date = iso_date(P('surety1_dob'), get_option('date_input_format', '%d-%m-%Y'));
			$format = 'Y-m-d';
			$d = DateTime::createFromFormat($format, $dob_date);
			if(!$d || $d->format($format) != $dob_date)
			{
				flash_message("error", "SURETY 1: DOB is not valid.");
				$submission_error = true;
			}
		}
		if(P('surety1_pincode') && strlen(P('surety1_pincode')) != 6 && P('surety1_country_address_id')==1)
		{
			flash_message("error", "SURETY 1: Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('surety1_business_pincode') && strlen(P('surety1_business_pincode')) != 6 && P('surety1_country_address_id')==1)
		{
			flash_message("error", "SURETY 1: Business Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('surety2_uid') && strlen(P('surety2_uid')) != 9 && $is_national_surety2)
		{
			flash_message("error", "SURETY 2: Only 9 alphanumeric characters allowed for NRIC of Singapore Citizen/Singaporean PR borrowers.");
			$submission_error = true;
		}
		if(P('surety2_uid') && !P('surety2_dob'))
		{
			flash_message("error", "SURETY 2:  DOB required.");
			$submission_error = true;
		}
		if(P('surety2_uid') && P('surety2_dob'))
		{
			$dob_date = iso_date(P('surety2_dob'), get_option('date_input_format', '%d-%m-%Y'));
			$format = 'Y-m-d';
			$d = DateTime::createFromFormat($format, $dob_date);
			if(!$d || $d->format($format) != $dob_date)
			{
				flash_message("error", "SURETY 2: DOB is not valid.");
				$submission_error = true;
			}
		}
		if(P('surety2_pincode') && strlen(P('surety2_pincode')) != 6 &&  P('surety2_country_address_id')==1)
		{
			flash_message("error", "SURETY 2: Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('surety2_business_pincode') && strlen(P('surety2_business_pincode')) != 6 && P('surety2_country_address_id')==1)
		{
			flash_message("error", "SURETY 2: Business Postal Code has to be 6 digits.");
			$submission_error = true;
		}
		if(P('borrower2_uid'))
		{
			if(!P('borrower2_name'))
			{
				flash_message("error", "BORROWER: Customer 2 Name required.");
				$submission_error = true;
			}
			//(2016-03-28)Ryan: make these fields to be mandatory for both Add/Edit GLF and old disbursement form
			if(get_option("enable_mlcb_integration"))
			{
				if(!P('borrower2_gender') || strtolower(P('borrower2_gender')) == "select")
				{
					flash_message("error", "BORROWER 2: Gender required.");
					$submission_error = true;
				}
				if(!P('borrower2_ethnic_group_id'))
				{
					flash_message("error", "BORROWER 2: Ethnic Group required.");
					$submission_error = true;
				}
				if(!P('borrower2_specialisation_code'))
				{
					flash_message("error", "BORROWER 2: Specialisation required.");
					$submission_error = true;
				}
				if(!P('borrower2_position_code'))
				{
					flash_message("error", "BORROWER 2: Position required.");
					$submission_error = true;
				}
				if(!P('borrower2_country_address_id'))
				{
					flash_message("error", "BORROWER 2: Country of Address required.");
					$submission_error = true;
				}
				if(!P('borrower2_property_ownership'))
				{
					flash_message("error", "BORROWER 2: Property Ownership required.");
					$submission_error = true;
				}
			}
		}
		if(P('surety1_uid'))
		{
			if(!P('surety1_name'))
			{
				flash_message("error", "SURETY: Surety 1 Name required.");
				$submission_error = true;
			}
			if(!P('surety1_identification_type_id') AND !P('corporate_borrower1_country_id'))
			{
				flash_message("error", "SURETY: Surety 1 Identification Type required.");
				$submission_error = true;
			}
			if(!P('surety1_country_id') AND !P('corporate_borrower1_country_id'))
			{
				flash_message("error", "SURETY: Surety 1 Citizenship required.");
				$submission_error = true;
			}
			//(2016-03-28)Ryan: make these fields to be mandatory for both Add/Edit GLF and old disbursement form
			if(get_option("enable_mlcb_integration") && P('source') == "giveloan")
			{
				if(!P('surety1_gender') || strtolower(P('surety1_gender')) == "select")
				{
					flash_message("error", "SURETY 1: Gender required.");
					$submission_error = true;
				}
				if(!P('surety1_ethnic_group_id'))
				{
					flash_message("error", "SURETY 1: Ethnic Group required.");
					$submission_error = true;
				}
				if(!P('surety1_specialisation_code'))
				{
					flash_message("error", "SURETY 1: Specialisation required.");
					$submission_error = true;
				}
				if(!P('surety1_position_code'))
				{
					flash_message("error", "SURETY 1: Position required.");
					$submission_error = true;
				}
				if(!P('surety1_country_address_id'))
				{
					flash_message("error", "SURETY 1: Country of Address required.");
					$submission_error = true;
				}
				if(!P('surety1_property_ownership'))
				{
					flash_message("error", "SURETY 1: Property Ownership required.");
					$submission_error = true;
				}
			}
		}
		if(P('surety2_uid'))
		{
			if(!P('surety2_name'))
			{
				flash_message("error", "SURETY: Surety 2 Name required.");
				$submission_error = true;
			}
			if(!P('surety2_identification_type_id') AND !P('corporate_borrower1_country_id'))
			{
				flash_message("error", "SURETY: Surety 2 Identification Type required.");
				$submission_error = true;
			}
			if(!P('surety2_country_id') AND !P('corporate_borrower1_country_id'))
			{
				flash_message("error", "SURETY: Surety 2 Citizenship required.");
				$submission_error = true;
			}
			//(2016-03-28)Ryan: make these fields to be mandatory for both Add/Edit GLF and old disbursement form
			if(get_option("enable_mlcb_integration") && P('source') == "giveloan")
			{
				if(!P('surety2_gender') || strtolower(P('surety2_gender')) == "select")
				{
					flash_message("error", "SURETY 2: Gender required.");
					$submission_error = true;
				}
				if(!P('surety2_ethnic_group_id'))
				{
					flash_message("error", "SURETY 2: Ethnic Group required.");
					$submission_error = true;
				}
				if(!P('surety2_specialisation_code'))
				{
					flash_message("error", "SURETY 2: Specialisation required.");
					$submission_error = true;
				}
				if(!P('surety2_position_code'))
				{
					flash_message("error", "SURETY 2: Position required.");
					$submission_error = true;
				}
				if(!P('surety2_country_address_id'))
				{
					flash_message("error", "SURETY 2: Country of Address required.");
					$submission_error = true;
				}
				if(!P('surety2_property_ownership'))
				{
					flash_message("error", "SURETY 2: Property Ownership required.");
					$submission_error = true;
				}
			}
		}

		//nationality vs uid vs idtype checks
		if((P('borrower1_identification_type_id') == "1" || P('borrower1_identification_type_id') == "2") && (strtoupper(substr(P('borrower1_uid'), 0, 1)) != "S" || strtoupper(substr(P('borrower1_uid'), 0, 1)) != "T"))
		{
			//flash_message("error", "Customer 1: ID No.(Foreign Pattern) doesn't match with ID type(Singapore NRIC/PR).");
			//$submission_error = true;
		}
		if((P('borrower1_identification_type_id') != "1" && P('borrower1_identification_type_id') != "2") && (strtoupper(substr(P('borrower1_uid'), 0, 1)) == "S" || strtoupper(substr(P('borrower1_uid'), 0, 1)) == "T"))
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
		if(get_option("enable_mlcb_integration") && P('borrower1_identification_type_id')=='2' && P('borrower1_country_id')=='1')
		{
			flash_message("error", "Customer 1: For nationality, please choose the country of origin if the borrower is a Singapore PR.");
			$submission_error = true;
		}

		if(!P('loan_plan1_interest_frequency_id'))
		{
			flash_message("error", "Loan Plan: Interest Frequency is missing.");
			$submission_error = true;
		}

		if(get_option('enable_email_required_in_GLF') == 1)
		{
			if(P('borrower1_uid') && !P('borrower1_email')){
				flash_message("error", "BORROWER 1: Please enter email.");
				$submission_error = true;
			}
			if(P('borrower2_uid') && !P('borrower2_email')){
				flash_message("error", "BORROWER 2: Please enter email.");
				$submission_error = true;
			}
			if(P('surety1_uid') && !P('surety1_email')){
				flash_message("error", "SURETY 1: Please enter email.");
				$submission_error = true;
			}
			if(P('surety2_uid') && !P('surety2_email')){
				flash_message("error", "SURETY 2: Please enter email.");
				$submission_error = true;
			}
			if(P('corporate_borrower1_incorporation_number') && !P('corporate_borrower1_email')){
				flash_message("error", "CR: Please enter email.");
				$submission_error = true;
			}
		}
		
		
		#Custom loan amount validations
		$annual_income = P('borrower1_annual_income');
		$combined_annual_income = P('borrower1_annual_income'); // This used to combine co-borrowers income earlier
		$loan_amount = P('disbursement1_amount');
		$interest_rate = P('loan_plan1_interest_rate');
		$late_interest_rate = P('loan_plan1_late_interest_rate');
		$interest_frequency_id = P('loan_plan1_interest_frequency_id');
		$af_percent = P('loan_plan1_acceptance_fee_percent');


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

		if(!get_option("disable_interest_rate_checks"))
		{
			if (get_option('interest_rate_max')) {
				$interest_rate_max = get_option('interest_rate_max');
			} else {
				$interest_rate_max = 47;
			}
			/* if(P('borrower1_uid') && $interest_rate > $interest_rate_max)
			{
				flash_message("error", "Interest rate cannot exceed " .$interest_rate_max. "% per year. You have specified $interest_rate.");
				$submission_error = true;
			} */

			if (get_option('late_interest_rate_max')) {
				$late_interest_rate_max = get_option('late_interest_rate_max');
			} else {
				$late_interest_rate_max = 47;
			}
			/* if(P('borrower1_uid') && $late_interest_rate > $late_interest_rate_max)
			{
				flash_message("error", "Late interest rate cannot exceed ".$late_interest_rate_max."% per year. You have specified $late_interest_rate.");
				$submission_error = true;
			} */

			if (get_option('admin_fee_percent_max')) {
				$af_percent_max = get_option('admin_fee_percent_max');
			} else {
				$af_percent_max = 10;
			}
			/* if($af_percent > $af_percent_max)
			{
				flash_message("error", "Administrative Fee cannot be more than ".$af_percent_max."%. You have specified $af_percent.");
				$submission_error = true;
			} */
		}
		
		/* if(round($af_percent/100*P('disbursement1_amount'), 2) != round(P('disbursement1_acceptance_fee'), 2))
		{
			flash_message("error", "Administrative Fee absolute value(".P('disbursement1_acceptance_fee').") is not matching with the percentage value($af_percent% of ".P('disbursement1_amount').") provided.");
			$submission_error = true;
		} */


		//if they choose loan type - secured - and the borrower’s annual income is below $30,000 - the EIR cannot be more than 13%
		// disabled due to new oct2015 regulations
		// if(P('application1_loan_type_id') == "1" && P('borrower1_uid') && !get_option("disable_borrower_annual_income_checks"))
		// {
		// 	if($combined_annual_income < 30000 && $eir > 13)
		// 	{
		// 		flash_message("error", "EIR: Secured loans cannot have an EIR of more than 13% if borrower's annual income is less than 30k.");
		// 		$submission_error = true;
		// 	}
		// }
		if(P('application1_loan_type_id') != "1" && P('borrower1_uid') && !get_option("disable_borrower_annual_income_checks"))
		{
			if($this->called_method == "edit")
			{
				$edit_id = $this->db->mres($_GET['id']);
				$exclude_current_loan = " ap.id != $edit_id AND ";
			}
			$os_loan_amount = $this->db->get_first("SELECT SUM(d.amount - (SELECT IFNULL(SUM(r.principal), 0) FROM repayments r where disbursement_id = d.id AND cheque_dishonour !='1' AND r.deleted = 0)) FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ap.deleted = 0 AND $exclude_current_loan b.uid = '" . $this->db->mres(P('borrower1_uid')) . "' AND borrower_type_id = '1'");
			
			if($combined_annual_income < 20000 && $loan_amount+$os_loan_amount > 3000 && $is_national)
			{
				flash_message("error", "LOAN AMOUNT: Customer having an annual income of \$$combined_annual_income is eligible for a maximum loan of \$3000(excluding due amount till date - \$$os_loan_amount).");
				$submission_error = true;
			}
			else if($combined_annual_income >= 20000 && $combined_annual_income < 30000 && $loan_amount+$os_loan_amount > $combined_annual_income/12*2 && $is_national)
			{
				flash_message("error", "LOAN AMOUNT: Customer having an annual income of \$$combined_annual_income(between $20k-$30k) is eligible for a maximum loan of twice his monthly income - \$" . round($combined_annual_income/12*2, 2) . "(excluding due amount till date - \$$os_loan_amount).");
				$submission_error = true;
			}
			else if($combined_annual_income >= 30000 && $combined_annual_income < 120000 && $loan_amount+$os_loan_amount > $combined_annual_income/12*4 && $is_national)
			{
				flash_message("error", "LOAN AMOUNT: Customer having an annual income of \$$combined_annual_income(between $30k-$120k) is eligible for a maximum loan of 4 times his monthly income - \$" . round($combined_annual_income/12*4, 2) . "(excluding due amount till date - \$$os_loan_amount).");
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
					/*Deprecated on 27062015
					$account_number_prefix = $this->db->get_first("SELECT account_number_prefix FROM disbursements ORDER BY id DESC LIMIT 1");
					if(!$account_number_prefix) $account_number_prefix = $this->db->get_first("SELECT value FROM `options` WHERE name = 'account_number_prefix'");
					$account_number_suffix = $this->db->get_first("SELECT account_number_suffix FROM disbursements ORDER BY id DESC LIMIT 1");
					if(!$account_number_suffix) $account_number_suffix = $this->db->get_first("SELECT value FROM `options` WHERE name = 'account_number_suffix'");
					
					$number = $this->db->get_first("SELECT REPLACE(REPLACE(account_number, IFNULL('$account_number_prefix', 0), ''), IFNULL('$account_number_suffix', 0), '') FROM disbursements ORDER BY id DESC LIMIT 1") + 1;
					$width = get_option("account_number_width") ? get_option("account_number_width") : 0;
					$account_number = get_option("account_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("account_number_suffix");
					*/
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
			$this->set_input("account_number" , get_next_account_number());
		}
		
		if($this->called_method == "edit")
		{
			$id = $_GET['id'];
			
			/*deprecated on 3rd nov 2016
			$sql = "
			SELECT 
			
			b1.uid as b1_uid, b1.identification_type_id as b1_identification_type_id, b1.name as b1_name, d.borrower_annual_income as b1_annual_income, b1.dob as b1_dob, b1.country_id as b1_country_id, b1.blk as b1_blk, b1.level as b1_level, b1.street as b1_street, b1.unit as b1_unit, b1.building as b1_building, b1.pincode as b1_pincode, b1.business_pincode as b1_business_pincode, b1.address1 as b1_address1, b1.address2 as b1_address2, b1.hand_phone as b1_hand_phone, b1.home_phone as b1_home_phone, b1.work_phone as b1_work_phone, b1.sms_phone as b1_sms_phone, b1.email as b1_email, b1.company as b1_company, b1.designation as b1_designation, b1.borrower_type_id as b1_borrower_type_id, b1.nok_name as b1_nok_name, b1.nok_contact as b1_nok_contact, b1.nok_relation as b1_nok_relation, b1.remarks as b1_remarks, b1.borrower_remarks as b1_borrower_remarks, d.borrower_bank_account_number as b1_bank_account_number, d.giro_bank as b1_giro_bank, d.giro_bank_id as b1_giro_bank_id, d.giro_branch as b1_giro_branch, d.giro_account_number as b1_giro_account_number, d.giro_approval_date as b1_giro_approval_date, d.dda_number as b1_dda_number, 
			b1.property_ownership as b1_property_ownership, b1.gender as b1_gender, b1.country_address_id as b1_country_address_id, b1.ethnic_group_id as b1_ethnic_group_id, b1.specialisation_code as b1_specialisation_code, b1.position_code as b1_position_code, b1.other_specialisation as b1_other_specialisation, 
			
			b2.uid as b2_uid, b2.identification_type_id as b2_identification_type_id, b2.name as b2_name, b2.annual_income as b2_annual_income, b2.dob as b2_dob, b2.country_id as b2_country_id, b2.blk as b2_blk, b2.level as b2_level, b2.street as b2_street, b2.unit as b2_unit, b2.building as b2_building, b2.pincode as b2_pincode, b2.pincode as b2_business_pincode, b2.address1 as b2_address1, b2.address2 as b2_address2, b2.hand_phone as b2_hand_phone, b2.home_phone as b2_home_phone, b2.work_phone as b2_work_phone, b2.sms_phone as b2_sms_phone, b2.email as b2_email, b2.company as b2_company, b2.designation as b2_designation, b2.nok_name as b2_nok_name, b2.nok_contact as b2_nok_contact, b2.nok_relation as b2_nok_relation, b2.remarks as b2_remarks, b2.borrower_remarks as b2_borrower_remarks, 
			b2.property_ownership as b2_property_ownership, b2.gender as b2_gender, b2.country_address_id as b2_country_address_id, b2.ethnic_group_id as b2_ethnic_group_id, b2.specialisation_code as b2_specialisation_code, b2.position_code as b2_position_code, b2.other_specialisation as b2_other_specialisation, 
			
			bc.company_name as bc_company_name, bc.incorporation_date as bc_incorporation_date, bc.incorporation_number as bc_incorporation_number, bc.incorporation_address as bc_incorporation_address, bc.country_id as bc_country_id, bc.contact_person as bc_contact_person, bc.designation as bc_designation, bc.uid as bc_uid, bc.identification_type_id as bc_identification_type_id, 
			
			s1.uid as s1_uid, s1.identification_type_id as s1_identification_type_id, s1.name as s1_name, s1.annual_income as s1_annual_income, s1.dob as s1_dob, s1.country_id as s1_country_id, s1.blk as s1_blk, s1.level as s1_level, s1.street as s1_street, s1.unit as s1_unit, s1.building as s1_building, s1.pincode as s1_pincode, s1.pincode as s1_business_pincode, s1.address1 as s1_address1, s1.address2 as s1_address2, s1.hand_phone as s1_hand_phone, s1.home_phone as s1_home_phone, s1.work_phone as s1_work_phone, s1.sms_phone as s1_sms_phone, s1.email as s1_email, s1.company as s1_company, s1.designation as s1_designation, 
			s1.property_ownership as s1_property_ownership, s1.gender as s1_gender, s1.country_address_id as s1_country_address_id, s1.ethnic_group_id as s1_ethnic_group_id, s1.specialisation_code as s1_specialisation_code, s1.position_code as s1_position_code, s1.other_specialisation as s1_other_specialisation, 
			
			s2.uid as s2_uid, s2.identification_type_id as s2_identification_type_id, s2.name as s2_name, s2.annual_income as s2_annual_income, s2.dob as s2_dob, s2.country_id as s2_country_id, s2.blk as s2_blk, s2.level as s2_level, s2.street as s2_street, s2.unit as s2_unit, s2.building as s2_building, s2.pincode as s2_pincode, s2.pincode as s2_business_pincode, s2.address1 as s2_address1, s2.address2 as s2_address2, s2.hand_phone as s2_hand_phone, s2.home_phone as s2_home_phone, s2.work_phone as s2_work_phone, s2.sms_phone as s2_sms_phone, s2.email as s2_email, s2.company as s2_company, s2.designation as s2_designation, s2.property_ownership as s2_property_ownership, 
			s2.property_ownership as s2_property_ownership, s2.gender as s2_gender, s2.country_address_id as s2_country_address_id, s2.ethnic_group_id as s2_ethnic_group_id, s2.specialisation_code as s2_specialisation_code, s2.position_code as s2_position_code, s2.other_specialisation as s2_other_specialisation, 

			s3.uid as s3_uid, s3.identification_type_id as s3_identification_type_id, s3.name as s3_name, s3.annual_income as s3_annual_income, s3.dob as s3_dob, s3.country_id as s3_country_id, s3.blk as s3_blk, s3.level as s3_level, s3.street as s3_street, s3.unit as s3_unit, s3.building as s3_building, s3.pincode as s3_pincode, s3.pincode as s3_business_pincode, s3.address1 as s3_address1, s3.address2 as s3_address2, s3.hand_phone as s3_hand_phone, s3.home_phone as s3_home_phone, s3.work_phone as s3_work_phone, s3.sms_phone as s3_sms_phone, s3.email as s3_email, s3.company as s3_company, s3.designation as s3_designation, s3.property_ownership as s3_property_ownership, 
			s3.property_ownership as s3_property_ownership, s3.gender as s3_gender, s3.country_address_id as s3_country_address_id, s3.ethnic_group_id as s3_ethnic_group_id, s3.specialisation_code as s3_specialisation_code, s3.position_code as s3_position_code, s3.other_specialisation as s3_other_specialisation, 

			s4.uid as s4_uid, s4.identification_type_id as s4_identification_type_id, s4.name as s4_name, s4.annual_income as s4_annual_income, s4.dob as s4_dob, s4.country_id as s4_country_id, s4.blk as s4_blk, s4.level as s4_level, s4.street as s4_street, s4.unit as s4_unit, s4.building as s4_building, s4.pincode as s4_pincode, s4.pincode as s4_business_pincode, s4.address1 as s4_address1, s4.address2 as s4_address2, s4.hand_phone as s4_hand_phone, s4.home_phone as s4_home_phone, s4.work_phone as s4_work_phone, s4.sms_phone as s4_sms_phone, s4.email as s4_email, s4.company as s4_company, s4.designation as s4_designation, s4.property_ownership as s4_property_ownership, 
			s4.property_ownership as s4_property_ownership, s4.gender as s4_gender, s4.country_address_id as s4_country_address_id, s4.ethnic_group_id as s4_ethnic_group_id, s4.specialisation_code as s4_specialisation_code, s4.position_code as s4_position_code, s4.other_specialisation as s4_other_specialisation, 
			
			d.id as did, d.account_number, d.Remarks, d.un_search_remarks, d.un_search_datetime, d.giro_account_number as giro_account_number, d.security_details, d.mlcb_application_id, 
			ap.date as application_date, ap.loan_purpose_id, ap.loan_type_id, 
			voucher_number, d.application_id, d.amount, d.date as disbursement_date, transaction_number, transaction_number1, interest_rate, interest_frequency_id, payment_frequency_id,  interest_calculation_method_id, installment_count, late_interest_rate, first_payment_date, second_payment_date, payment_type_id, book_id, language_code, book_amount, book_amount1, book_id1, payment_type_id1, voucher_number1, acceptance_fee, late_repayment_fee, legal_fee, renewal_fee, contract_variation_fee, cheque_dishonour_fee, termination_fee, acceptance_fee_percent, renewal_fee_percent, late_fee, late_fee_percent, contract_variation_fee_percent, cheque_dishonour_fee_percent, termination_fee_percent, legal_fee_percent, late_repayment_fee_percent
			
			FROM applications ap 
			LEFT JOIN disbursements d ON ap.id = d.application_id 
			LEFT JOIN borrowers b1 ON ap.borrower_id = b1.id 
			LEFT JOIN borrowers_corporate bc ON b1.id = bc.borrower_id 
			LEFT JOIN co_borrowers cb ON cb.application_id = ap.id 
			LEFT JOIN borrowers b2 ON cb.borrower_id = b2.id 
			LEFT JOIN borrowers s1 ON ap.new_surety_id = s1.id 
			LEFT JOIN co_sureties cs ON cs.application_id = ap.id 
			LEFT JOIN borrowers s2 ON cs.surety_id = s2.id 
			LEFT JOIN borrowers s3 ON ap.surety3_id = s3.id 
			LEFT JOIN borrowers s4 ON ap.surety4_id = s4.id 
			
			WHERE ap.id = $id;
			";
			*/
			// die($sql);
			// $result = $this->db->query($sql) or die($sql);
			// if(mysqli_num_rows($result) == 1)
			// if(true)
			// {
				// $r = mysqli_fetch_assoc($result);
				$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$id'");
				$eal = everything_about_loan($disbursement_id);
				//echo '<pre>'; print_r($eal); echo '</pre>'; die();
				if(get_option("show_branch_selection")){
					$_POST['disbursement1_branch_id'] = $this->db->get_first("SELECT branch_id FROM disbursements WHERE application_id = '$id'");
					
				}
				if(get_option("enable_qiannow_system")){
					$_POST['disbursement1_referral_id'] = $this->db->get_first("SELECT referral_id FROM disbursements WHERE application_id = '$id'");
					$_POST['disbursement1_source_of_fund_id'] = $this->db->get_first("SELECT source_of_fund_id FROM disbursements WHERE application_id = '$id'");
					
				}
				
				$loan_has_principal_repayment = $this->db->get_first("SELECT IF(SUM(principal)>0, 1, 0) FROM repayments where disbursement_id = '$disbursement_id'");

				$dcd = get_disbursement_contact_details($disbursement_id);
				
				//print "<pre>";print_r($dcd);die();
				$application1_account_number = $eal['account_number'];
				$application1_date = showdate($eal['application_date'], get_option('date_input_format' , '%d-%b-%Y'));
				$application1_loan_purpose_id = $eal['loan_purpose_id'];
				$LonPro = $eal['LonPro'];
				$application1_model_desc = $eal['model_desc'];
				$application1_model_desc2 = $eal['model_desc2'];
				$application1_model_desc3 = $eal['model_desc3'];
				$application1_model_desc4 = $eal['model_desc4'];
				$application1_model_desc5 = $eal['model_desc5'];
				$application1_model_name = $eal['model_name'];
				$application1_model_name2 = $eal['model_name2'];
				$application1_model_name3 = $eal['model_name3'];
				$application1_model_name4 = $eal['model_name4'];
				$application1_model_name5 = $eal['model_name5'];
				$application1_model_price = $eal['model_price'];
				$application1_model_price_custom = $eal['model_price_custom'];
				$application1_model_price2 = $eal['model_price2'];
				$application1_model_price2_custom = $eal['model_price2_custom'];
				$application1_model_price3 = $eal['model_price3'];
				$application1_model_price3_custom = $eal['model_price3_custom'];
				$application1_model_price4 = $eal['model_price4'];
				$application1_model_price4_custom = $eal['model_price4_custom'];
				$application1_model_price5 = $eal['model_price5'];
				$application1_model_price5_custom = $eal['model_price5_custom'];
				$application1_referral_name = $eal['referral_name'];
				$application1_referral_fin = $eal['referral_fin'];
				$application1_purchase_option = $eal['purchase_option'];
				$application1_rent_out_date = $eal['rent_out_date'];
				$application1_return_date = $eal['return_date'];
				
				$disbursement1_date = showdate($eal['disbursement_date'], get_option('date_input_format' , '%d-%b-%Y'));
				$disbursement1_date_raw = $eal['disbursement_date'];
				$disbursement1_amount = $eal['amount'];
				$disbursement1_actual_amount = $eal['actual_amount'];
				$disbursement1_transaction_number = $eal['transaction_number'];
				$disbursement1_transaction_number1 = $eal['transaction_number1'];
				$disbursement1_installment_count = $eal['installment_count'];
				$disbursement1_first_payment_date = showdate($eal['first_payment_date'], get_option('date_input_format' , '%d-%b-%Y'));
				$disbursement1_second_payment_date = showdate($eal['second_payment_date'], get_option('date_input_format' , '%d-%b-%Y'));
				$disbursement1_payment_type_id = $eal['payment_type_id'];
				$disbursement1_book_id = $eal['book_id'];
				$disbursement1_book_amount = $eal['book_amount'];
				$disbursement1_book_amount1 = $eal['book_amount1'];
				$disbursement1_book_id1 = $eal['book_id1'];
				$disbursement1_language_code = $eal['language_code'];
				$disbursement1_payment_type_id1 = $eal['payment_type_id1'];
				$disbursement1_acceptance_fee = $eal['acceptance_fee'];
				$disbursement1_late_repayment_fee = $eal['late_repayment_fee'];
				$disbursement1_legal_fee = $eal['legal_fee'];
				$disbursement1_renewal_fee = $eal['renewal_fee'];
				$disbursement1_contract_variation_fee = $eal['contract_variation_fee'];
				$disbursement1_cheque_dishonour_fee = $eal['cheque_dishonour_fee'];
				$disbursement1_termination_fee = $eal['termination_fee'];
				$disbursement1_late_fee = $eal['late_fee'];
				$disbursement1_payment_frequency_id = $eal['payment_frequency_id'];
				$disbursement1_bank = $eal['bank'];
				$disbursement1_Remarks = $eal['remarks'];
				$disbursement1_un_search_remarks = $eal['un_search_remarks'];
				$disbursement1_un_search_datetime = $eal['un_search_datetime'];
				$disbursement1_giro_account_number = $eal['giro_account_number'];
				$disbursement1_security_details = $eal['security_details'];
				$disbursement1_mlcb_application_id = $eal['mlcb_application_id'];
				$disbursement1_promo_code = $eal['promo_code'];
				
				$loan_plan1_interest_rate = $eal['interest_rate'];
				$loan_plan1_interest_frequency_id = $eal['interest_frequency_id'];
				$loan_plan1_interest_calculation_method_id = $eal['interest_calculation_method_id'];
				$loan_plan1_late_interest_rate = $eal['late_interest_rate'];
				$loan_plan1_acceptance_fee_percent = $eal['acceptance_fee_percent'];
				$loan_plan1_renewal_fee_percent = $eal['renewal_fee_percent'];
				$loan_plan1_late_fee_percent = $eal['late_fee_percent'];
				$loan_plan1_contract_variation_fee_percent = $eal['contract_variation_fee_percent'];
				$loan_plan1_cheque_dishonour_fee_percent = $eal['cheque_dishonour_fee_percent'];
				$loan_plan1_termination_fee_percent = $eal['termination_fee_percent'];
				$loan_plan1_legal_fee_percent = $eal['legal_fee_percent'];
				$loan_plan1_deposit = $eal['deposit'];
				$loan_plan1_deposit_percent = $eal['deposit_percent'];
				
				//(2016-03-28)Ryan: default values for mlcb required fields
				$default_ethnic_group_id = $this->db->get_first("Select id FROM ethnic_group WHERE `name` = 'Others' LIMIT 1");
				$default_specialisation_code = $this->db->get_first("Select code FROM specialisations WHERE `name` = 'Others' LIMIT 1");
				$default_position_code = $this->db->get_first("Select code FROM positions WHERE `name` = 'Others' LIMIT 1");
				$default_country_address_id = $this->db->get_first("Select id FROM countries WHERE `country` = 'Singapore' LIMIT 1");
				$default_property_ownership = $this->db->get_first("Select code FROM property_ownerships WHERE `name` = 'Does not own any property' LIMIT 1");
				//4.8
				if($eal['LonPro'] == "C"){
				
				}
				if($eal['b1_borrower_type_id'] != "2")
				{
					
					$borrower1_uid = $eal['b1_uid'];
					$borrower1_identification_type_id = $eal['b1_identification_type_id'];
					$borrower1_name = $eal['b1_name'];
					
					$borrower1_name = $dcd['b1']['name'] ? $dcd['b1']['name'] : $eal['b1_name'];
					
					$borrower1_annual_income = $eal['b1_annual_income'];
					$borrower1_dob = showdate($eal['b1_dob'], get_option('date_input_format' , '%d-%b-%Y'));
					$borrower1_country_id = $eal['b1_country_id'];
					$borrower1_blk = $eal['b1_blk'];
					$borrower1_level = $eal['b1_level'];
					$borrower1_street = $eal['b1_street'];
					$borrower1_unit = $eal['b1_unit'];
					$borrower1_building = $eal['b1_building'];
					$borrower1_pincode = $dcd['b1']['pincode'] ? $dcd['b1']['pincode'] : $eal['b1_pincode'];
					$borrower1_address1 = $dcd['b1']['address1'] ? $dcd['b1']['address1'] : $eal['b1_address1'];
					$borrower1_address2 = $dcd['b1']['address2'] ? $dcd['b1']['address2'] : $eal['b1_address2'];
					$borrower1_business_pincode = $eal['b1_business_pincode'];
					$borrower1_hand_phone = $dcd['b1']['hand_phone'] ? $dcd['b1']['hand_phone'] : $eal['b1_hand_phone'];
					$borrower1_home_phone = $dcd['b1']['home_phone'] ? $dcd['b1']['home_phone'] : $eal['b1_home_phone'];
					$borrower1_work_phone = $dcd['b1']['work_phone'] ? $dcd['b1']['work_phone'] : $eal['b1_work_phone'];
					$borrower1_sms_phone = $dcd['b1']['sms_phone'] ? $dcd['b1']['sms_phone'] : $eal['b1_sms_phone'];
					$borrower1_email = $dcd['b1']['email'] ? $dcd['b1']['email'] : $eal['b1_email'];
					$borrower1_company = $dcd['b1']['company'] ? $dcd['b1']['company'] : $eal['b1_company'];
					$borrower1_designation = $dcd['b1']['designation'] ? $dcd['b1']['designation'] : $eal['b1_designation'];
					$borrower1_image = $eal['image'];
					$borrower1_nok_name = $eal['b1_nok_name'];
					$borrower1_nok_contact = $eal['b1_nok_contact'];
					$borrower1_nok_relation = $eal['b1_nok_relation'];
					$borrower1_remarks = $eal['b1_remarks'];
					$borrower1_borrower_remarks = $eal['b1_borrower_remarks'];

					$borrower1_bank_account_number = $eal['b1_bank_account_number'];
					$borrower1_giro_bank = $eal['b1_giro_bank'];
					$borrower1_giro_bank_id = $eal['b1_giro_bank_id'];
					$borrower1_giro_branch = $eal['b1_giro_branch'];
					$borrower1_giro_account_number = $eal['b1_giro_account_number'];
					$borrower1_giro_approval_date = showdate($eal['b1_giro_approval_date'], get_option('date_input_format' , '%d-%b-%Y'));
					$borrower1_dda_number = $eal['b1_dda_number'];

					$borrower1_gender = (!in_array($eal['b1_gender'], array('Male', 'Female')))? 'Male': $eal['b1_gender'];
					$borrower1_ethnic_group_id = (!$eal['b1_ethnic_group_id'])? $default_ethnic_group_id: $eal['b1_ethnic_group_id'];
					$borrower1_specialisation_code = (!$eal['b1_specialisation_code'])? $default_specialisation_code: $eal['b1_specialisation_code'];
					$borrower1_position_code = $dcd['b1']['position_code'] ? $dcd['b1']['position_code'] : ((!$eal['b1_position_code'])? $default_position_code: $eal['b1_position_code']);
					$borrower1_country_address_id = (!$eal['b1_country_address_id'])? $default_country_address_id: $eal['b1_country_address_id'];
					$borrower1_property_ownership = (!$eal['b1_property_ownership'])? $default_property_ownership: $eal['b1_property_ownership'];
					$borrower1_other_specialisation = $eal['b1_other_specialisation'];
					
					$borrower1_business_type_id = $eal['b1_business_type_id'];
					$borrower1_LonCon = $eal['b1_LonCon'];
					$borrower1_ProTyp = $eal['b1_ProTyp'];
					$borrower1_acra_pos_id = $eal['b1_acra_pos_id'];
					$borrower1_ConCtyCode = $eal['b1_ConCtyCode'];
				}
				else
				{
					
					$corporate_borrower1_company_name = $eal['bc_company_name'];
					//$corporate_borrower1_company_name = $dcd['b1']['name'] ? $dcd['b1']['name'] : $eal['bc_company_name'];
					
					
					$corporate_borrower1_image = $eal['image'];
					$corporate_borrower1_incorporation_date = showdate($eal['bc_incorporation_date'], get_option('date_input_format' , '%d-%b-%Y'));
					$corporate_borrower1_incorporation_number = $eal['bc_incorporation_number'];
					$corporate_borrower1_incorporation_address = $eal['bc_incorporation_address'];
					$corporate_borrower1_country_id = $eal['bc_country_id'];
					$corporate_borrower1_contact_person = $eal['bc_contact_person'];
					$corporate_borrower1_designation = $eal['bc_designation'];
					$corporate_borrower1_uid = $eal['bc_uid'];
					$corporate_borrower1_identification_type_id = $eal['bc_identification_type_id'];

					$corporate_borrower1_pincode = $dcd['b1']['pincode'] ? $dcd['b1']['pincode'] : $eal['b1_pincode'];
					$corporate_borrower1_annual_income = $eal['b1_annual_income'];
					
					$corporate_borrower1_hand_phone = $dcd['b1']['hand_phone'] ? $dcd['b1']['hand_phone'] : $eal['b1_hand_phone'];
					$corporate_borrower1_home_phone = $dcd['b1']['home_phone'] ? $dcd['b1']['home_phone'] : $eal['b1_home_phone'];
					$corporate_borrower1_work_phone = $dcd['b1']['work_phone'] ? $dcd['b1']['work_phone'] : $eal['b1_work_phone'];
					$corporate_borrower1_sms_phone = $dcd['b1']['sms_phone'] ? $dcd['b1']['sms_phone'] : $eal['b1_sms_phone'];
					
					//ALSO MODIFED FOR 4.8
					//print "<pre>";print_r($dcd['b1']);die();
					//$corporate_borrower1_country_address_id = $eal['b1_country_address_id'];
					$corporate_borrower1_country_address_id = $dcd['b1']['country_address_id']?$dcd['b1']['country_address_id']:$eal['b1_country_address_id'];
					
					//for CR 4.8
					$corporate_borrower1_address1=$dcd['b1']['address1'];
					$corporate_borrower1_business_type_id = $dcd['b1']['business_type_id'] ? $dcd['b1']['business_type_id'] : $eal['b1_business_type_id'];
					$corporate_borrower1_LonCon = $dcd['b1']['LonCon'] ? $dcd['b1']['LonCon'] : $eal['LonCon'];
					$corporate_borrower1_ProTyp = $dcd['b1']['ProTyp'] ? $dcd['b1']['ProTyp'] : $eal['ProTyp'];
					$corporate_borrower1_blk =  $dcd['b1']['blk'];
					$corporate_borrower1_level =  $dcd['b1']['level'];
					$corporate_borrower1_street =  $dcd['b1']['street'];
					$corporate_borrower1_unit =  $dcd['b1']['unit'];
					$corporate_borrower1_building =  $dcd['b1']['building'];
					$corporate_borrower1_ConCtyCode = $eal['bc_ConCtyCode'];
					$corporate_borrower1_ConNo = $eal['bc_ConNo'];
					$corporate_borrower1_email = $eal['b1_email'];
					
					$cr_LonCon = $dcd['cr']['LonCon'];
					$cr_gender = (!in_array($eal['b1_gender'], array('Male', 'Female')))? 'Male': $eal['b1_gender'];
					$cr_dob = showdate($eal['b1_dob'], get_option('date_input_format' , '%d-%b-%Y'));
					$cr_annual_income = $eal['b1_annual_income'];
					$cr_ethnic_group_id = (!$eal['b1_ethnic_group_id'])? $default_ethnic_group_id: $eal['b1_ethnic_group_id'];
					$cr_specialisation_code = (!$eal['b1_specialisation_code'])? $default_specialisation_code: $eal['b1_specialisation_code'];
					$cr_company = $dcd['cr']['company'] ? $dcd['cr']['company'] : $eal['b1_company'];
					$cr_position_code = $dcd['cr']['position_code'] ? $dcd['cr']['position_code'] : ((!$eal['b1_position_code'])? $default_position_code: $eal['b1_position_code']);
					//$cr_country_id = $eal['b1_country_id'];
					$cr_country_id = $dcd['cr']['country_id'];
					
					$cr_property_ownership = (!$eal['b1_property_ownership'])? $default_property_ownership: $eal['b1_property_ownership'];
					$cr_ProTyp = $eal['b1_ProTyp'];
					$cr_acra_pos_id = $dcd['cr']['acra_pos_id'];
					$cr_blk = $eal['b1_blk'];
					$cr_level = $eal['b1_level'];
					$cr_street = $eal['b1_street'];
					$cr_unit = $eal['b1_unit'];
					$cr_building = $eal['b1_building'];
					$cr_pincode = $dcd['cr']['pincode'] ? $dcd['cr']['pincode'] : $eal['b1_pincode'];
					$cr_address1 = $dcd['cr']['address1'] ? $dcd['cr']['address1'] : $eal['b1_address1'];
					$cr_country_address_id = $dcd['cr']['country_address_id'] ? $dcd['cr']['country_address_id'] : $eal['b1_country_address_id'];
					$cr_ConCtyCode = $dcd['cr']['ConCtyCode'];
					//$cr_acra_pos_id = $dcd['cr']['acra_pos_id'];
					
					//print_r($cr_address1);die();
					
				}
				//borrower2_ProTyp
				//borrower2_ConCtyCode
				//die($eal['b2_ConCtyCode']);
				$borrower2_uid = $eal['b2_uid'];
				$borrower2_identification_type_id = $eal['b2_identification_type_id'];
				$borrower2_name = $eal['b2_name'];
				$borrower2_name = $dcd['b2']['name'] ? $dcd['b2']['name'] : $eal['b2_name'];
				
				$borrower2_annual_income = $eal['b2_annual_income'];
				$borrower2_dob = showdate($eal['b2_dob'], get_option('date_input_format' , '%d-%b-%Y'));
				$borrower2_country_id = $eal['b2_country_id'];
				$borrower2_blk = $eal['b2_blk'];
				$borrower2_level = $eal['b2_level'];
				$borrower2_street = $eal['b2_street'];
				$borrower2_unit = $eal['b2_unit'];
				$borrower2_building = $eal['b2_building'];
				$borrower2_pincode = $dcd['b2']['pincode'] ? $dcd['b2']['pincode'] : $eal['b2_pincode'];
				$borrower2_address1 = $dcd['b2']['address1'] ? $dcd['b2']['address1'] : $eal['b2_address1'];
				$borrower2_address2 = $dcd['b2']['address2'] ? $dcd['b2']['address2'] : $eal['b2_address2'];
				$borrower2_business_pincode = $eal['b2_business_pincode'];
				$borrower2_hand_phone = $dcd['b2']['hand_phone'] ? $dcd['b2']['hand_phone'] : $eal['b2_hand_phone'];
				$borrower2_home_phone = $dcd['b2']['home_phone'] ? $dcd['b2']['home_phone'] : $eal['b2_home_phone'];
				$borrower2_work_phone = $dcd['b2']['work_phone'] ? $dcd['b2']['work_phone'] : $eal['b2_work_phone'];
				$borrower2_sms_phone = $dcd['b2']['sms_phone'] ? $dcd['b2']['sms_phone'] : $eal['b2_sms_phone'];
				$borrower2_email = $dcd['b2']['email'] ? $dcd['b2']['email'] : $eal['b2_email'];
				$borrower2_company = $dcd['b2']['company'] ? $dcd['b2']['company'] : $eal['b2_company'];
				$borrower2_designation = $dcd['b2']['designation'] ? $dcd['b2']['designation'] : $eal['b2_designation'];
				$borrower2_image = $eal['b2_image'];
				$borrower2_nok_name = $eal['b2_nok_name'];
				$borrower2_nok_contact = $eal['b2_nok_contact'];
				$borrower2_nok_relation = $eal['b2_nok_relation'];
				$borrower2_remarks = $eal['b2_remarks'];
				$borrower2_borrower_remarks = $eal['b2_borrower_remarks'];
				
				$borrower2_gender = (!in_array($eal['b2_gender'], array('Male', 'Female')))? 'Male': $eal['b2_gender'];
				$borrower2_ethnic_group_id = (!$eal['b2_ethnic_group_id'])? $default_ethnic_group_id: $eal['b2_ethnic_group_id'];
				$borrower2_specialisation_code = (!$eal['b2_specialisation_code'])? $default_specialisation_code: $eal['b2_specialisation_code'];
				$borrower2_position_code = $dcd['b2']['position_code'] ? $dcd['b2']['position_code'] : ((!$eal['b2_position_code'])? $default_position_code: $eal['b2_position_code']);
				$borrower2_country_address_id = (!$eal['b2_country_address_id'])? $default_country_address_id: $eal['b2_country_address_id'];
				$borrower2_property_ownership = (!$eal['b2_property_ownership'])? $default_property_ownership: $eal['b2_property_ownership'];
				$borrower2_other_specialisation = $eal['b2_other_specialisation'];

				$borrower2_business_type_id = $eal['b2_business_type_id'];
				$borrower2_LonCon = $eal['b2_LonCon'];
				$borrower2_ProTyp = $eal['b2_ProTyp'];
				$borrower2_acra_pos_id = $eal['b2_acra_pos_id'];
				$borrower2_ConCtyCode = $eal['b2_ConCtyCode'];
				
				$surety1_uid = $eal['s1_uid'];
				$surety1_identification_type_id = $eal['s1_identification_type_id'];
				$surety1_name = $eal['s1_name'];
				$surety1_name = $dcd['s1']['name'] ? $dcd['s1']['name'] : $eal['s1_name'];
				
				$surety1_annual_income = $eal['s1_annual_income'];
				$surety1_dob = showdate($eal['s1_dob'], get_option('date_input_format' , '%d-%b-%Y'));
				$surety1_country_id = $eal['s1_country_id'];
				$surety1_blk = $eal['s1_blk'];
				$surety1_level = $eal['s1_level'];
				$surety1_street = $eal['s1_street'];
				$surety1_unit = $eal['s1_unit'];
				$surety1_building = $eal['s1_building'];
				$surety1_pincode = $dcd['s1']['pincode'] ? $dcd['s1']['pincode'] : $eal['s1_pincode'];
				$surety1_address1 = $dcd['s1']['address1'] ? $dcd['s1']['address1'] : $eal['s1_address1'];
				$surety1_address2 = $dcd['s1']['address2'] ? $dcd['s1']['address2'] : $eal['s1_address2'];
				$surety1_business_pincode = $eal['s1_business_pincode'];
				$surety1_hand_phone = $dcd['s1']['hand_phone'] ? $dcd['s1']['hand_phone'] : $eal['s1_hand_phone'];
				$surety1_home_phone = $dcd['s1']['home_phone'] ? $dcd['s1']['home_phone'] : $eal['s1_home_phone'];
				$surety1_work_phone = $dcd['s1']['work_phone'] ? $dcd['s1']['work_phone'] : $eal['s1_work_phone'];
				$surety1_sms_phone = $dcd['s1']['sms_phone'] ? $dcd['s1']['sms_phone'] : $eal['s1_sms_phone'];
				$surety1_email = $dcd['s1']['email'] ? $dcd['s1']['email'] : $eal['s1_email'];
				$surety1_company = $dcd['s1']['company'] ? $dcd['s1']['company'] : $eal['s1_company'];
				$surety1_designation = $dcd['s1']['designation'] ? $dcd['s1']['designation'] : $eal['s1_designation'];
				$surety1_remarks = $eal['s1_remarks'];
				$surety1_borrower_remarks = $eal['s1_borrower_remarks'];
				$surety1_image = $eal['s1_image'];

				$surety1_gender = (!in_array($eal['s1_gender'], array('Male', 'Female')))? 'Male': $eal['s1_gender'];
				$surety1_ethnic_group_id = (!$eal['s1_ethnic_group_id'])? $default_ethnic_group_id: $eal['s1_ethnic_group_id'];
				$surety1_specialisation_code = (!$eal['s1_specialisation_code'])? $default_specialisation_code: $eal['s1_specialisation_code'];
				$surety1_position_code = $dcd['s1']['position_code'] ? $dcd['s1']['position_code'] : ((!$eal['s1_position_code'])? $default_position_code: $eal['s1_position_code']);
				$surety1_country_address_id = (!$eal['s1_country_address_id'])? $default_country_address_id: $eal['s1_country_address_id'];
				$surety1_property_ownership = (!$eal['s1_property_ownership'])? $default_property_ownership: $eal['s1_property_ownership'];
				$surety1_other_specialisation = $eal['s1_other_specialisation'];
				
				$surety1_business_type_id = $eal['s1_business_type_id'];
				$surety1_LonCon = $eal['s1_LonCon'];
				$surety1_ProTyp = $eal['s1_ProTyp'];
				$surety1_acra_pos_id = $eal['s1_acra_pos_id'];
				$surety1_ConCtyCode = $eal['s1_ConCtyCode'];
				
				$surety2_uid = $eal['s2_uid'];
				$surety2_identification_type_id = $eal['s2_identification_type_id'];
				$surety2_name = $eal['s2_name'];
				$surety2_name = $dcd['s2']['name'] ? $dcd['s2']['name'] : $eal['s2_name'];
				
				$surety2_annual_income = $eal['s2_annual_income'];
				$surety2_dob = showdate($eal['s2_dob'], get_option('date_input_format' , '%d-%b-%Y'));
				$surety2_country_id = $eal['s2_country_id'];
				$surety2_blk = $eal['s2_blk'];
				$surety2_level = $eal['s2_level'];
				$surety2_street = $eal['s2_street'];
				$surety2_unit = $eal['s2_unit'];
				$surety2_building = $eal['s2_building'];
				$surety2_pincode = $dcd['s2']['pincode'] ? $dcd['s2']['pincode'] : $eal['s2_pincode'];
				$surety2_address1 = $dcd['s2']['address1'] ? $dcd['s2']['address1'] : $eal['s2_address1'];
				$surety2_address2 = $dcd['s2']['address2'] ? $dcd['s2']['address2'] : $eal['s2_address2'];
				$surety2_business_pincode = $eal['s2_business_pincode'];
				$surety2_hand_phone = $dcd['s2']['hand_phone'] ? $dcd['s2']['hand_phone'] : $eal['s2_hand_phone'];
				$surety2_home_phone = $dcd['s2']['home_phone'] ? $dcd['s2']['home_phone'] : $eal['s2_home_phone'];
				$surety2_work_phone = $dcd['s2']['work_phone'] ? $dcd['s2']['work_phone'] : $eal['s2_work_phone'];
				$surety2_sms_phone = $dcd['s2']['sms_phone'] ? $dcd['s2']['sms_phone'] : $eal['s2_sms_phone'];
				$surety2_email = $dcd['s2']['email'] ? $dcd['s2']['email'] : $eal['s2_email'];
				$surety2_company = $dcd['s2']['company'] ? $dcd['s2']['company'] : $eal['s2_company'];
				$surety2_designation = $dcd['s2']['designation'] ? $dcd['s2']['designation'] : $eal['s2_designation'];
				$surety2_remarks = $eal['s2_remarks'];
				$surety2_borrower_remarks = $eal['s2_borrower_remarks'];
				$surety2_image = $eal['s2_image'];

				$surety2_gender = (!in_array($eal['s2_gender'], array('Male', 'Female')))? 'Male': $eal['s2_gender'];
				$surety2_ethnic_group_id = (!$eal['s2_ethnic_group_id'])? $default_ethnic_group_id: $eal['s2_ethnic_group_id'];
				$surety2_specialisation_code = (!$eal['s2_specialisation_code'])? $default_specialisation_code: $eal['s2_specialisation_code'];
				$surety2_position_code = $dcd['s2']['position_code'] ? $dcd['s2']['position_code'] : ((!$eal['s2_position_code'])? $default_position_code: $eal['s2_position_code']);
				$surety2_country_address_id = (!$eal['s2_country_address_id'])? $default_country_address_id: $eal['s2_country_address_id'];
				$surety2_property_ownership = (!$eal['s2_property_ownership'])? $default_property_ownership: $eal['s2_property_ownership'];
				$surety2_other_specialisation = $eal['s2_other_specialisation'];

				$surety2_business_type_id = $eal['s2_business_type_id'];
				$surety2_LonCon = $eal['s2_LonCon'];
				$surety2_ProTyp = $eal['s2_ProTyp'];
				$surety2_acra_pos_id = $eal['s2_acra_pos_id'];
				$surety2_ConCtyCode = $eal['s2_ConCtyCode'];

				$surety3_uid = $eal['s3_uid'];
				$surety3_identification_type_id = $eal['s3_identification_type_id'];
				$surety3_name = $eal['s3_name'];
				$surety3_name = $dcd['s3']['name'] ? $dcd['s3']['name'] : $eal['s3_name'];
				
				$surety3_annual_income = $eal['s3_annual_income'];
				$surety3_dob = showdate($eal['s3_dob'], get_option('date_input_format' , '%d-%b-%Y'));
				$surety3_country_id = $eal['s3_country_id'];
				$surety3_blk = $eal['s3_blk'];
				$surety3_level = $eal['s3_level'];
				$surety3_street = $eal['s3_street'];
				$surety3_unit = $eal['s3_unit'];
				$surety3_building = $eal['s3_building'];
				$surety3_pincode = $dcd['s3']['pincode'] ? $dcd['s3']['pincode'] : $eal['s3_pincode'];
				$surety3_address1 = $dcd['s3']['address1'] ? $dcd['s3']['address1'] : $eal['s3_address1'];
				$surety3_address3 = $dcd['s3']['address3'] ? $dcd['s3']['address3'] : $eal['s3_address3'];
				$surety3_business_pincode = $eal['s3_business_pincode'];
				$surety3_hand_phone = $dcd['s3']['hand_phone'] ? $dcd['s3']['hand_phone'] : $eal['s3_hand_phone'];
				$surety3_home_phone = $dcd['s3']['home_phone'] ? $dcd['s3']['home_phone'] : $eal['s3_home_phone'];
				$surety3_work_phone = $dcd['s3']['work_phone'] ? $dcd['s3']['work_phone'] : $eal['s3_work_phone'];
				$surety3_sms_phone = $dcd['s3']['sms_phone'] ? $dcd['s3']['sms_phone'] : $eal['s3_sms_phone'];
				$surety3_email = $dcd['s3']['email'] ? $dcd['s3']['email'] : $eal['s3_email'];
				$surety3_company = $dcd['s3']['company'] ? $dcd['s3']['company'] : $eal['s3_company'];
				$surety3_designation = $dcd['s3']['designation'] ? $dcd['s3']['designation'] : $eal['s3_designation'];
				$surety3_remarks = $eal['s3_remarks'];
				$surety3_borrower_remarks = $eal['s3_borrower_remarks'];
				$surety3_image = $eal['s3_image'];

				$surety3_gender = (!in_array($eal['s3_gender'], array('Male', 'Female')))? 'Male': $eal['s3_gender'];
				$surety3_ethnic_group_id = (!$eal['s3_ethnic_group_id'])? $default_ethnic_group_id: $eal['s3_ethnic_group_id'];
				$surety3_specialisation_code = (!$eal['s3_specialisation_code'])? $default_specialisation_code: $eal['s3_specialisation_code'];
				$surety3_position_code = $dcd['s3']['position_code'] ? $dcd['s3']['position_code'] : ((!$eal['s3_position_code'])? $default_position_code: $eal['s3_position_code']);
				$surety3_country_address_id = (!$eal['s3_country_address_id'])? $default_country_address_id: $eal['s3_country_address_id'];
				$surety3_property_ownership = (!$eal['s3_property_ownership'])? $default_property_ownership: $eal['s3_property_ownership'];
				$surety3_other_specialisation = $eal['s3_other_specialisation'];

				$surety3_business_type_id = $eal['s3_business_type_id'];
				$surety3_LonCon = $eal['s3_LonCon'];
				$surety3_ProTyp = $eal['s3_ProTyp'];
				$surety3_acra_pos_id = $eal['s3_acra_pos_id'];
				$surety3_ConCtyCode = $eal['s3_ConCtyCode'];

				$surety4_uid = $eal['s4_uid'];
				$surety4_identification_type_id = $eal['s4_identification_type_id'];
				$surety4_name = $eal['s4_name'];
				$surety4_name = $dcd['s4']['name'] ? $dcd['s4']['name'] : $eal['s4_name'];
				
				$surety4_annual_income = $eal['s4_annual_income'];
				$surety4_dob = showdate($eal['s4_dob'], get_option('date_input_format' , '%d-%b-%Y'));
				$surety4_country_id = $eal['s4_country_id'];
				$surety4_blk = $eal['s4_blk'];
				$surety4_level = $eal['s4_level'];
				$surety4_street = $eal['s4_street'];
				$surety4_unit = $eal['s4_unit'];
				$surety4_building = $eal['s4_building'];
				$surety4_pincode = $dcd['s4']['pincode'] ? $dcd['s4']['pincode'] : $eal['s4_pincode'];
				$surety4_address1 = $dcd['s4']['address1'] ? $dcd['s4']['address1'] : $eal['s4_address1'];
				$surety4_address4 = $dcd['s4']['address4'] ? $dcd['s4']['address4'] : $eal['s4_address4'];
				$surety4_business_pincode = $eal['s4_business_pincode'];
				$surety4_hand_phone = $dcd['s4']['hand_phone'] ? $dcd['s4']['hand_phone'] : $eal['s4_hand_phone'];
				$surety4_home_phone = $dcd['s4']['home_phone'] ? $dcd['s4']['home_phone'] : $eal['s4_home_phone'];
				$surety4_work_phone = $dcd['s4']['work_phone'] ? $dcd['s4']['work_phone'] : $eal['s4_work_phone'];
				$surety4_sms_phone = $dcd['s4']['sms_phone'] ? $dcd['s4']['sms_phone'] : $eal['s4_sms_phone'];
				$surety4_email = $dcd['s4']['email'] ? $dcd['s4']['email'] : $eal['s4_email'];
				$surety4_company = $dcd['s4']['company'] ? $dcd['s4']['company'] : $eal['s4_company'];
				$surety4_designation = $dcd['s4']['designation'] ? $dcd['s4']['designation'] : $eal['s4_designation'];
				$surety4_remarks = $eal['s4_remarks'];
				$surety4_borrower_remarks = $eal['s4_borrower_remarks'];
				$surety4_image = $eal['s4_image'];

				$surety4_gender = (!in_array($eal['s4_gender'], array('Male', 'Female')))? 'Male': $eal['s4_gender'];
				$surety4_ethnic_group_id = (!$eal['s4_ethnic_group_id'])? $default_ethnic_group_id: $eal['s4_ethnic_group_id'];
				$surety4_specialisation_code = (!$eal['s4_specialisation_code'])? $default_specialisation_code: $eal['s4_specialisation_code'];
				$surety4_position_code = $dcd['s4']['position_code'] ? $dcd['s4']['position_code'] : ((!$eal['s4_position_code'])? $default_position_code: $eal['s4_position_code']);
				$surety4_country_address_id = (!$eal['s4_country_address_id'])? $default_country_address_id: $eal['s4_country_address_id'];
				$surety4_property_ownership = (!$eal['s4_property_ownership'])? $default_property_ownership: $eal['s4_property_ownership'];
				$surety4_other_specialisation = $eal['s4_other_specialisation'];

				$surety4_business_type_id = $eal['s4_business_type_id'];
				$surety4_LonCon = $eal['s4_LonCon'];
				$surety4_ProTyp = $eal['s4_ProTyp'];
				$surety4_acra_pos_id = $eal['s4_acra_pos_id'];
				$surety4_ConCtyCode = $eal['s4_ConCtyCode'];
				// }
			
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

		
		//die($disbursement1_date_raw);
		if(strtotime($disbursement1_date_raw) >= strtotime("2015-10-01"))
		{
			$data = compact(
				'application1_account_number', 'application1_date', 'application1_loan_purpose_id', 'application1_loan_type_id', 'application1_model_desc', 'application1_model_desc2', 'application1_model_desc3', 'application1_model_desc4', 'application1_model_desc5', 'application1_model_name', 'application1_model_name2', 'application1_model_name3', 'application1_model_name4', 'application1_model_name5', 'application1_model_price', 'application1_model_price_custom', 'application1_model_price2', 'application1_model_price2_custom', 'application1_model_price3', 'application1_model_price3_custom', 'application1_model_price4', 'application1_model_price4_custom', 'application1_model_price5', 'application1_model_price5_custom', 'application1_referral_name', 'application1_referral_fin', 'application1_purchase_option', 'application1_rent_out_date', 'application1_return_date',  'loan_has_principal_repayment', 'LonPro',
				'disbursement1_date', 'disbursement1_date_raw', 'disbursement1_amount', 'disbursement1_actual_amount', 'disbursement1_transaction_number', 'disbursement1_transaction_number1', 'disbursement1_installment_count', 'disbursement1_first_payment_date', 'disbursement1_second_payment_date', 'disbursement1_payment_type_id', 'disbursement1_book_id', 'disbursement1_book_amount', 'disbursement1_book_amount1', 'disbursement1_book_id1', 'disbursement1_language_code', 'disbursement1_payment_type_id1', 'disbursement1_acceptance_fee', 'disbursement1_late_repayment_fee', 'disbursement1_legal_fee', 'disbursement1_renewal_fee', 'disbursement1_contract_variation_fee', 'disbursement1_cheque_dishonour_fee', 'disbursement1_termination_fee', 'disbursement1_late_fee', 'disbursement1_payment_frequency_id', 'disbursement1_bank', 'disbursement1_Remarks', 'disbursement1_un_search_remarks', 'disbursement1_un_search_datetime', 'disbursement1_giro_account_number', 'disbursement1_security_details', 'disbursement1_mlcb_application_id', 'disbursement1_promo_code', 'loan_plan1_deposit', 'loan_plan1_deposit_percent',
				'loan_plan1_interest_rate', 'loan_plan1_interest_frequency_id', 'loan_plan1_interest_calculation_method_id', 'loan_plan1_late_interest_rate', 'loan_plan1_acceptance_fee_percent', 'loan_plan1_renewal_fee_percent', 'loan_plan1_late_fee_percent', 'loan_plan1_contract_variation_fee_percent', 'loan_plan1_cheque_dishonour_fee_percent', 'loan_plan1_termination_fee_percent', 'loan_plan1_legal_fee_percent', 
				'borrower1_uid', 'borrower1_identification_type_id', 'borrower1_name', 'borrower1_annual_income', 'borrower1_dob', 'borrower1_country_id', 'borrower1_blk', 'borrower1_level', 'borrower1_street', 'borrower1_unit', 'borrower1_building', 'borrower1_pincode', 'borrower1_business_pincode', 'borrower1_address1', 'borrower1_address2', 'borrower1_hand_phone', 'borrower1_home_phone', 'borrower1_work_phone', 'borrower1_sms_phone', 'borrower1_email', 'borrower1_company', 'borrower1_designation', 'borrower1_nok_name', 'borrower1_nok_contact', 'borrower1_nok_relation', 'borrower1_remarks', 'borrower1_borrower_remarks', 'borrower1_bank_account_number', 'borrower1_giro_bank', 'borrower1_giro_bank_id', 'borrower1_giro_branch', 'borrower1_giro_account_number', 'borrower1_giro_approval_date', 'borrower1_dda_number', 'borrower1_property_ownership', 'borrower1_gender', 'borrower1_country_address_id', 'borrower1_ethnic_group_id', 'borrower1_specialisation_code', 'borrower1_position_code', 'borrower1_other_specialisation', 
				'corporate_borrower1_company_name', 'corporate_borrower1_image', 'corporate_borrower1_incorporation_date', 'corporate_borrower1_incorporation_number', 'corporate_borrower1_incorporation_address', 'corporate_borrower1_country_id', 'corporate_borrower1_country_address_id', 'corporate_borrower1_contact_person', 'corporate_borrower1_designation', 'corporate_borrower1_uid', 'corporate_borrower1_identification_type_id', 'corporate_borrower1_pincode', 'corporate_borrower1_annual_income', 'corporate_borrower1_hand_phone', 'corporate_borrower1_home_phone', 'corporate_borrower1_work_phone', 'corporate_borrower1_sms_phone', 'borrower1_image', 
				'borrower2_uid', 'borrower2_identification_type_id', 'borrower2_name', 'borrower2_annual_income', 'borrower2_dob', 'borrower2_country_id', 'borrower2_blk', 'borrower2_level', 'borrower2_street', 'borrower2_unit', 'borrower2_building', 'borrower2_pincode', 'borrower2_business_pincode', 'borrower2_address1', 'borrower2_address2', 'borrower2_hand_phone', 'borrower2_home_phone', 'borrower2_work_phone', 'borrower2_sms_phone', 'borrower2_email', 'borrower2_company', 'borrower2_designation', 'borrower2_nok_name', 'borrower2_nok_contact', 'borrower2_nok_relation', 'borrower2_remarks', 'borrower2_borrower_remarks', 'borrower2_property_ownership', 'borrower2_gender', 'borrower2_country_address_id', 'borrower2_ethnic_group_id', 'borrower2_specialisation_code', 'borrower2_position_code', 'borrower2_other_specialisation', 'borrower2_image',
				'surety1_uid', 'surety1_identification_type_id', 'surety1_name', 'surety1_annual_income', 'surety1_dob', 'surety1_country_id', 'surety1_blk', 'surety1_level', 'surety1_street', 'surety1_unit', 'surety1_building', 'surety1_pincode', 'surety1_business_pincode', 'surety1_address1', 'surety1_address2', 'surety1_hand_phone', 'surety1_home_phone', 'surety1_work_phone', 'surety1_sms_phone', 'surety1_email', 'surety1_company', 'surety1_designation', 'surety1_property_ownership', 'surety1_gender', 'surety1_country_address_id', 'surety1_ethnic_group_id', 'surety1_specialisation_code', 'surety1_position_code', 'surety1_other_specialisation', 'surety1_remarks', 'surety1_borrower_remarks', 'surety1_image',
				'surety2_uid', 'surety2_identification_type_id', 'surety2_name', 'surety2_annual_income', 'surety2_dob', 'surety2_country_id', 'surety2_blk', 'surety2_level', 'surety2_street', 'surety2_unit', 'surety2_building', 'surety2_pincode', 'surety2_business_pincode', 'surety2_address1', 'surety2_address2', 'surety2_hand_phone', 'surety2_home_phone', 'surety2_work_phone', 'surety2_sms_phone', 'surety2_email', 'surety2_company', 'surety2_designation', 'surety2_property_ownership', 'surety2_gender', 'surety2_country_address_id', 'surety2_ethnic_group_id', 'surety2_specialisation_code', 'surety2_position_code', 'surety2_other_specialisation', 'surety2_remarks', 'surety2_borrower_remarks', 'surety2_image',
				'surety3_uid', 'surety3_identification_type_id', 'surety3_name', 'surety3_annual_income', 'surety3_dob', 'surety3_country_id', 'surety3_blk', 'surety3_level', 'surety3_street', 'surety3_unit', 'surety3_building', 'surety3_pincode', 'surety3_business_pincode', 'surety3_address1', 'surety3_address2', 'surety3_hand_phone', 'surety3_home_phone', 'surety3_work_phone', 'surety3_sms_phone', 'surety3_email', 'surety3_company', 'surety3_designation', 'surety3_property_ownership', 'surety3_gender', 'surety3_country_address_id', 'surety3_ethnic_group_id', 'surety3_specialisation_code', 'surety3_position_code', 'surety3_other_specialisation', 'surety3_remarks', 'surety3_borrower_remarks', 'surety3_image',
				'surety4_uid', 'surety4_identification_type_id', 'surety4_name', 'surety4_annual_income', 'surety4_dob', 'surety4_country_id', 'surety4_blk', 'surety4_level', 'surety4_street', 'surety4_unit', 'surety4_building', 'surety4_pincode', 'surety4_business_pincode', 'surety4_address1', 'surety4_address2', 'surety4_hand_phone', 'surety4_home_phone', 'surety4_work_phone', 'surety4_sms_phone', 'surety4_email', 'surety4_company', 'surety4_designation', 'surety4_property_ownership', 'surety4_gender', 'surety4_country_address_id', 'surety4_ethnic_group_id', 'surety4_specialisation_code', 'surety4_position_code', 'surety4_other_specialisation', 'surety4_remarks', 'surety4_borrower_remarks','surety4_image',
				'borrower1_business_type_id', 'borrower1_LonCon', 'borrower1_ProTyp', 'borrower1_acra_pos_id', 'borrower1_ConCtyCode', 'borrower2_business_type_id', 'borrower2_LonCon', 'borrower2_ProTyp', 'borrower2_acra_pos_id', 'borrower2_ConCtyCode', 'surety1_business_type_id', 'surety1_LonCon', 'surety1_ProTyp', 'surety1_acra_pos_id', 'surety1_ConCtyCode', 'surety2_business_type_id', 'surety2_LonCon', 'surety2_ProTyp', 'surety2_acra_pos_id', 'surety2_ConCtyCode', 'surety3_business_type_id', 'surety3_LonCon', 'surety3_ProTyp', 'surety3_acra_pos_id', 'surety3_ConCtyCode', 'surety4_business_type_id', 'surety4_LonCon', 'surety4_ProTyp', 'surety4_acra_pos_id', 'surety4_ConCtyCode',
				'cr_LonCon','cr_gender','cr_dob','cr_annual_income','cr_ethnic_group_id','cr_specialisation_code','cr_company','cr_position_code','cr_country_id','cr_property_ownership','cr_ProTyp','cr_acra_pos_id','cr_blk','cr_level','cr_street','cr_unit','cr_building','cr_pincode','cr_address1','cr_ConCtyCode','cr_country_address_id',
				'corporate_borrower1_address1','corporate_borrower1_business_type_id','corporate_borrower1_LonCon','corporate_borrower1_ProTyp','corporate_borrower1_blk','corporate_borrower1_level','corporate_borrower1_street','corporate_borrower1_unit','corporate_borrower1_building','corporate_borrower1_ConCtyCode','corporate_borrower1_ConNo','corporate_borrower1_email'
				);
				
			
			if(P('submitted') != "submitted")
			{
				foreach($data as $d=>$d1)
				{
					$_POST[$d] = $d1;
				}
			}
			$data['mode'] = $this->called_method;
			$data['ma_ro_where'] = $this->ma_ro_where();
			//print_r($_POST);
			$this->load->view("giveloan3", $data);
		}
		else
		{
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
								($controller == "application" && ($name == "borrower_id" || $name == "co_borrowers" || $name == "co_sureties" || $name == "new_surety_id" || $name == "agent_id" || $name == "print")) || 
								(($controller == "borrower" || $controller == "surety") && $name == "blacklisted" || $name == "blacklist_reason_id" || $name == "alternate_email" || $name == "image" || $name == "address1b") || 
								($controller == "disbursement" && ($name == "bad_debt" || $name == "print" || $name == "bad_debt_reason" || $name == "acceptance_fee" || $name == "renewal_fee" || $name == "legal_fee" || $name == "borrower_bank_account_number" || $name == "giro_branch" || $name == "giro_bank" || $name == "giro_approval_date" || $name == "dda_number" || $name == "giro_account_number")) || 
								(($controller == "loan_plan") && ($name == "name" || $name == "acceptance_fee_percent" || $name == "renewal_fee_percent" || $name == "amount" || $name == "installments" || $name == "book_id" || $name == "payment_type_id" || $name == "first_payment_date" || $name == "payment_frequency_id" || $name == "legal_fee_percent")) 
								)
								continue;
								
								if((get_option('single_book_disbursements') && $controller == "disbursement") && ($name == "book_id1" || $name == "book_amount1" || $name == "payment_type_id1" || $name == "transaction_number1"))
								continue;
								
								//Determine colspan
								//$name == "book_id"
								$colspan = 2;
								// if(($name == "country_id" && $controller != "corporate_borrower") || $name == "uid" || $name == "account_number" || $name == "loan_plan_id" || $name == "address1" || $name == "address2" || $name == "incorporation_address" || $name == "company_name" || $name == "email_deprecated" || $name == "giro_branch_deprecated" || $name == "borrower_remarks" || $name == "Remarks" || $name == "irr" || $name == "security_details" || ($name == "designation" && $controller == "borrower"))
								if($name == "uid" || $name == "account_number" || $name == "loan_plan_id" || $name == "address1" || $name == "address2" || $name == "incorporation_address" || $name == "company_name" || $name == "email_deprecated" || $name == "giro_branch_deprecated" || $name == "_borrower_remarks" || $name == "Remarks" || $name == "irr" || $name == "security_details" || ($controller == "surety" && $name == "street"))

								{
									$colspan = 5;
								}
								if(($name == "date" || $name == "principal" || $name == "interest") && $controller == "payment_schedule")
								{
									$colspan = 1;
								}
								if($controller == "corporate_borrower") 
								{
									if($name == "annual_income") $colspan = 5;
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
								
								if($new_name == "application1_account_number" && get_option("enable_mlcb_integration") && $this->called_method == "edit") $i->properties['readonly'] = true;
								if($new_name == "disbursement1_amount" && get_option("enable_mlcb_integration") && $this->called_method == "edit" && $loan_has_principal_repayment) $i->properties['readonly'] = true;
								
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
			$data['mode'] = $this->called_method;
			$this->load_view('application/add1', $data);
		}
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
		$sql = "SELECT SUM(principal) as principal_paid, SUM(interest) as interest_paid FROM repayments WHERE application_id = '$application_id' AND cheque_dishonour != 1";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) == 1)
		{
			$r = mysqli_fetch_assoc($result);
			$principal_paid = $r['principal_paid'];
			$interest_paid = $r['interest_paid'];
			
			$result = $this->db->query("SELECT * FROM payment_schedule WHERE application_id = '$application_id' AND skip = '0' AND deleted = 0 ORDER BY date ASC");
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
