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
		load_helper("loan");
		load_helper("diagnostic");
		$this->set_config('disable_add' , 1);
		
		$this->set_smart_search_fields($smart_search);
		
		//$this->context_menu['edit_foreign'] = array('label' => 'Edit in Complex Form 2', 'link' => 'application1/edit/?id={id}');
		//$this->context_menu['approve'] = array('label' => 'Approve', 'link' => 'application/approve/{id}');
		//$this->context_menu['print_pdf'] = array('label' => 'Print', 'link' => 'application/print_pdf/{id}');
		//$this->context_menu['approve_print'] = array('label' => 'Approve and Print', 'link' => 'application/approve_print/{id}');
		//$this->context_menu['submit_to_mlas'] = array('label' => 'Submit to MLAS', 'link' => 'application/submit_to_mlas/{id}');
		
		#Disbursement context menu options
		if($this->access->get_permission("disbursement", "close_loan") AND get_option("enable_loan_open_close_option"))
		{
			$this->context_menu['close'] = array('label' => 'Close Loan', 'link' => 'disbursement/close_loan/{did}');
		}
		if($this->access->get_permission("disbursement", "open_loan") AND get_option("enable_loan_open_close_option"))
		{
			$this->context_menu['open'] = array('label' => 'Open Loan', 'link' => 'disbursement/open_loan/{did}');
		}
		if($this->access->get_permission("disbursement", "declare_bad_debt"))
		{
			$this->context_menu['declare_bad_debt'] = array('label' => 'Declare Bad Debt', 'link' => 'disbursement/declare_bad_debt/{did}');
			$this->context_menu['create_goodwill_entry'] = array('label' => 'Create Goodwill Entry', 'link' => 'disbursement/declare_bad_debt/{did}/goodwill');
		}
		// $this->context_menu['print_all'] = array('label' => 'Print All Docs', 'link' => 'disbursement/print_all/{did}');
		$this->context_menu['print_all_new'] = array('label' => 'Print All Docs', 'link' => 'pdf?file=disbursement/print_agreement/{did}');
		
		$this->context_menu['print_loan_proposal'] = array('label' => 'Print Loan Proposal', 'link' => 'pdf?file=disbursement/print_loan_proposal/{did}');
		$this->context_menu['print_payment_voucher'] = array('label' => 'Print Payment Voucher', 'link' => 'pdf?file=disbursement/print_payment_voucher/{did}');

		if(get_option("lender_name") == 'QV CREDIT PTE LTD')
		{
			$this->context_menu['qv_print_giro_form'] = array('label' => 'Print Giro Form', 'link' => 'pdf?file=disbursement/qv_print_giro_form/{did}');
		}
		else
		{
			$this->context_menu['print_giro_form'] = array('label' => 'Print Giro Form', 'link' => 'pdf?file=disbursement/print_giro_form/{did}');
		}
		
		// deprecated 10062016 $this->context_menu['sign_all'] = array('label' => 'Sign All Docs', 'link' => 'disbursement/digisign/{did}');
		$this->context_menu['email_contract'] = array('label' => 'Email Contract', 'link' => 'disbursement/email_contract/{did}');
		$this->context_menu['print_payment_schedule'] = array('label' => 'Print Repayment Schedule', 'link' => 'pdf?file=disbursement/print_payment_schedule/{did}');
		$this->context_menu['print_variation_plan'] = array('label' => 'Print Variation Plan', 'link' => 'pdf?file=consolidate/print_variation_plan/{did}');
		
		// if($this->access->get_permission("disbursement", "print_discharge_letter"))
		// {
		// 	$this->context_menu['print_discharge_letter'] = array('label' => 'Print Discharge Letter', 'link' => 'disbursement/print_discharge_letter/{did}');
		// }
		if($this->access->get_permission("consolidate", "loan"))
		{
			$this->context_menu['consolidate'] = array('label' => 'Consolidate', 'link' => 'consolidate/loan?application_id={id}');
		}
		$this->context_menu['data_log'] = array('label' => 'Track data history', 'link' => "audit_report/user_footprint?mode=data_log&disbursement_id={did}");
		
		$roles = session_get('role_label');
		if(strpos($roles, "admin") !== false || session_get('username') == "root" || $this->access->get_permission("application", "assign_agent"))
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
		}
		// $this->context_menu['print_cautionary_letter'] = array('label' => 'Print Cautionary Letter', 'link' => 'application/print_cautionary_letter/{did}');
		$this->context_menu['print_cautionary_letter_new'] = array('label' => 'Print Cautionary Letter New', 'link' => 'pdf?file=application/print_cautionary_letter_new/{did}');
		
		// $this->bulk_action['submit_to_mlas'] = array('label' => 'Submit to MLAS');
		// $this->bulk_action['submit_to_dp'] = array('label' => 'Submit to DP Credit');
		$this->bulk_action['submit_to_mlcb'] = array('label' => 'Submit to MLCB');
		//$this->bulk_action['get_mlcb_report'] = array('label' => 'Get MLCB report');
		
		if(get_option("enable_mlcb_integration"))
		{
			$this->context_menu['get_mandatory_report'] = array('label' => 'Get Mandatory MLCB Report', 'link' => 'application/get_mlcb_report/{id}/BM');
			
			//hide these menus if setting only_allow_download_mandatory_mlcb_reports is enabled
			if(!get_option("only_allow_download_mandatory_mlcb_reports")) {
				$this->context_menu['get_basic_report'] = array('label' => 'Get Basic MLCB Report', 'link' => 'application/get_mlcb_report/{id}/MB');
				$this->context_menu['get_enhanced_report'] = array('label' => 'Get Enhanced MLCB Report', 'link' => 'application/get_mlcb_report/{id}/ME');
			}
			
			$this->context_menu['download_existing_report'] = array('label' => 'Download Existing MLCB Report', 'link' => 'application/download_existing_report/{id}');
		}
		$this->context_menu['upload_documents'] = array('label' => 'Upload documents', 'link' => 'application/upload_documents/{id}');
		
		
		$view_fields = array( 
							//'id' => array('class' => 'auto'), 
							'date' => array('class' => 'auto', 'type'=>'date'), 
							'account_number' => array('class' => 'auto', 'label' => 'ACCOUNT', 'link' => 'disbursement/detailed_view/{did}'),
							
							'uid' => array('class' => 'auto', 'label' => "ID No."), 
							'borrower' => array('link' => 'borrower/detailed_view/{borrower_id}', 'label' => 'Customer'), 
							'remarks' => array('class' => 'auto'), 
							'owner' => array('class' => 'auto', '_distinction' => 'true'), 
							'creator' => array('class' => 'auto', 'distinction' => 'true'), 
							//'mlas_submission' => array('class'=>'auto', 'type' => 'boolean', 'label' => 'MLAS'), 
							'returning_loan' => '', 
							//'dp_ref' => array('class'=>'auto'), 
							//'amount' => array('class' => 'auto', 'type'=>'currency', 'label' => 'A-amount'), 
							'damount' => array('type' => 'currency', 'label' => 'Loan Amount'),
							'due' => array('class' => 'auto', 'type' => 'currency', 'label' => 'Costs Due'), 
							//'loan_status' => array('class' => 'auto', 'distinction' => 'true', 'label' => 'APP Status'),
							'status' => array('class' => 'auto', '_distinction' => 'true', 'label' => 'Status'),
							'last_paid_date' => array('type' => 'date', 'label' => 'LAST PAID', 'class' => 'auto'), 
							//'user_activity' => array('class' => 'auto', 'label' => ' '), 
							//'vt_user_id' => array('class' => 'auto'), 
							'late_days' => array('class' => 'auto'),
							'last_followup_date' => array('type' => 'date', 'label' => 'LAST FOLLOWUP DATE'),
							'next_call_date' => array('type' => 'date', 'label' => 'NEXT CALL DATE', 'class' => 'auto' ),
							);
							if(get_option("show_branch_selection")){
								$view_fields['branch_id']= array('label' => 'Office');
							}
							if(get_option("enable_qiannow_system")){
								$view_fields['acceptance_fee']= array('type' => 'currency', 'label'=>'Admin Fee');
								$view_fields['referral']= array('label' => 'Referral');
								$view_fields['source_of_fund']= array('label' => 'SOF');
							}
						
		if(get_option("enable_mlcb_integration")) $view_fields['mlcb_ref_no'] = array('label' => 'MLCB ref no.', 'class' => 'auto');
		$this->set_view_fields($view_fields);

		$view_fields_a = array(
								'book', 
								'remarks_text', 
								'surety',
								'surety_uid' => array('label' => 'Surety ID'),  
								'purpose', 
								'loan_type', 
								'agent', 
								'payment_frequency', 
								'interest_calculation_method', 
								'unit', 
								'mailing_address', 
								'business_address', 
								'company' => array('label' => 'Current Employer'),  
								'position', 
								'designation' => array('label' => 'Position(Others)'),  
								'borrower_status' => array('label' => 'Customer Status'), 
								'demand_letter_count', 
								'nok_name', 
								'nok_contact', 
								'nok_relation', 
								'hand_phone', 
								'home_phone', 
								'work_phone', 
								'sms_phone', 
								'interest_rate', 
								'installment_count', 
								'loan_maturity_date' => array('type' => 'date'), 
								'annual_income', 
								'first_payment_date' => array('type' => 'date'), 
								'late_fee', 
								'outstanding_loans' => array('type' => 'boolean'), 
								'income_status', 'general_nationality', 
								'pincode' => array('label' => 'Postal Code'), 
								'dob' => array('type'=> 'date'), 
								'total_interest_due' => array('label' => 'Total Rates Due'), 
								'total_interest_paid' => array('label' => 'Total Rates Paid'), 
								'un_search_datetime', 
								'un_search_remarks', 
								'bad_debt_date', 
								'interest_due' => array('label' => 'Rates Due'), 
								'profit', 
								'performing', 
								//'interest_frequency', 
								'giro_bank', 'giro_branch', 'giro_account_number', 
								'borrower_bank_account_number' => array('label' => 'Customer Bank Account Number'), 
								'giro_approval_date' => array('type'=> 'date'), 
								'old_giro_bank', 
								'giro_batch_number' => array('label' => 'Giro Batch No.'), 
								'giro_remarks',
								'batch_number', 
								'identification_type_id',
								'country_id' => array('label' => 'Nationality'), 
								'gender',
								'email',
								'marital_status',
								'address1' => array('label' => 'Residence Address'), 
								'site_company',
								'time',
								);
		if(get_option("enable_mlcb_integration")) $view_fields_a['mlcb_ref_notes'] = array('label' => 'MLCB Notes', 'class' => 'auto');
		$this->set_view_fields_a($view_fields_a);
		
		$this->view_code = array(
								'select' => array(
												'a.*',
												'did' => 'd.id', 
												'un_search_datetime' => 'd.un_search_datetime', 
												'un_search_remarks' => 'd.un_search_remarks', 
												'late_fee' => 'd.late_fee', 
												'first_payment_date' => 'd.first_payment_date', 
												'bad_debt_date' => "(SELECT date FROM repayments WHERE disbursement_id = d.id AND book_id = (SELECT id FROM books WHERE name = 'Bad Debt Book') AND deleted = 0 ORDER BY date DESC LIMIT 1)", 
												
												'borrower' => 'b.name',
												
												'borrower_id' => 'b.id',
												'annual_income' => 'd.borrower_annual_income',
												'income_status' => "IF(d.borrower_annual_income < 30000.00, 'Low Income', 'High Income')",
												'branch_id' => "IF(d.branch_id ='1', 'M', 'B')",	
												
												'acceptance_fee' => "d.acceptance_fee",
												'referral' => "ref.name",	
												'source_of_fund' => "sof.name",		
												
												'dob' => 'b.dob', 
												'hand_phone' => 'b.hand_phone', 
												'home_phone' => 'b.home_phone', 
												'work_phone' => 'b.work_phone', 
												'sms_phone' => 'b.sms_phone', 
												'designation' => 'b.designation', 
												'borrower_type_id' => 'b.borrower_type_id', 
												'nok_name' => 'b.nok_name',
												'nok_contact' => 'b.nok_contact',
												'nok_relation' => 'b.nok_relation',
												'pincode' => 'b.pincode', 
												'batch_number' => 'b.batch_number', 
												'borrower_status' => "CONCAT(IF(b.blacklisted = 1, 'Blacklisted', 'Normal'), (SELECT IF(COUNT(dl.id) > 0, CONCAT(' [condemn - ', COUNT(dl.id), ' times]'), '') FROM demand_letters dl LEFT JOIN applications ap ON ap.id = dl.application_id LEFT JOIN borrowers b1 ON ap.borrower_id = b1.id WHERE b1.id = b.id))", 
												'demand_letter_count' => "(SELECT COUNT(id) FROM demand_letters WHERE application_id = a.id)", 
												'unit' => 'b.unit', 
												'mailing_address' => 'b.address1', 
												'business_address' => 'b.address2', 
												'uid' => 'IFNULL(bc.incorporation_number, b.uid)',
												'company' => 'b.company', 
												//'additional_borrower' => 'b1.name',  
												'surety' => 's.name', 
												'surety_uid' => 's.uid', 
												'loan_status' => 'ls.name',
												'loan_type' => 'lt.name',  
												'vt_user_id' => 'vu.id', 
												'owner' => "CONCAT(vu.first_name, ' ', vu.last_name)", 
												 //'creator' => "(SELECT CONCAT(vu.first_name, ' ', vu.last_name) FROM audit_report ar LEFT JOIN vt_users vu ON ar.user_id = vu.id WHERE ar.application_id = a.id AND ((module = 'disbursement' AND action = 'add')))", 
												 'creator' => "(SELECT CONCAT(vup.first_name, ' ', vup.last_name) FROM vt_users vup where vup.id=a.created_by)", 
												'account_number' => "d.account_number", 
												'purpose' => "lp.name", 
												'agent' => 'ag.name', 
												'payment_frequency' => 'tf.name', 
												//'interest_frequency' => 'tf1.name', 
												'interest_rate' => "CONCAT(d.interest_rate, '% ', tf1.name)",
												'due' => "d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = a.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0 $due_repayment_clause) - (SELECT IFNULL(SUM(principal), 0) FROM bad_debt_recoveries WHERE application_id = a.id AND deleted = 0)",
												'interest_due' => "(SELECT IFNULL(SUM(interest), 0) FROM payment_schedule WHERE application_id = a.id AND deleted = 0) + (SELECT IFNULL(SUM(compound_interest), 0) - IFNULL(SUM(interest), 0) FROM repayments WHERE application_id = a.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0 $due_repayment_clause)",
												'last_paid_date' => "(SELECT date FROM repayments WHERE disbursement_id = d.id AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND cheque_dishonour != '1' AND deleted = 0 ORDER BY date DESC LIMIT 1)",  
												'last_followup_date' => "(SELECT date FROM calls c WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1)",
												'next_call_date' => "(SELECT next_call_date FROM calls c WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1)",
												'performing' => "IF(d.status = '0', IF(DATEDIFF(CURDATE(), (SELECT date FROM repayments WHERE disbursement_id = d.id AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND cheque_dishonour != '1' AND deleted = 0 ORDER BY date DESC LIMIT 1)) <= 90, 'Performing', 'Non-Performing'), 'Non Active')", 
												'performing_7' => "IF(d.status = '0', IF(DATEDIFF(CURDATE(), (SELECT date FROM repayments WHERE disbursement_id = d.id AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND cheque_dishonour != '1' AND deleted = 0 ORDER BY date DESC LIMIT 1)) <= 7, 'Performing', 'Non-Performing'), 'Non Active')", 
												'status' => "CASE status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END", 
												'damount' => "d.amount",
												// Total invoice = sum of payment_schedule amounts (for Monthly Invoice / reporting dashlets)
												'total_invoice' => "(SELECT IFNULL(SUM(ps.amount), 0) FROM payment_schedule ps WHERE ps.application_id = a.id AND ps.deleted = 0)",
												'remarks' => "IF(LENGTH(d.Remarks) > 0, 'Yes', '')", 
												'remarks_text' => 'd.Remarks', 
												'book' => 'b1.name', 
												'interest_calculation_method' => 'icm.name', 
												'installment_count' => 'd.installment_count', 
												'loan_maturity_date' => "(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY date DESC LIMIT 1)", 
												'outstanding_loans' => "IF((SELECT COUNT(*) FROM applications ap LEFT JOIN disbursements d ON ap.id = d.application_id WHERE borrower_id = b.id AND d.status IN('0') > 0), '1', '0')", 
												'returning_loan' => "(SELECT IF(COUNT(d1.id) > 0, 'Reloan', 'New Loan') FROM disbursements d1 LEFT JOIN applications ap ON d1.application_id = ap.id WHERE d1.id != d.id AND (d1.date < d.date OR (d1.date = d.date AND d1.id < d.id)) AND ap.borrower_id = b.id AND ap.deleted = 0)", 
												'general_nationality' => "IF(b.country_id = '1' OR b.country_id = '2', 'local', 'foreigner')", 
												'total_interest_due' => "(SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0)", 
												'total_interest_paid' => "(SELECT SUM(interest) FROM repayments WHERE disbursement_id = d.id AND deleted = 0)", 
												'profit' => "((SELECT SUM(amount) FROM repayments where disbursement_id = d.id AND cheque_dishonour != 1 AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND deleted = 0) - d.amount)", 
												'mlcb_ref_no' => "(SELECT dp_ref FROM dp_ref_log WHERE module = 'application' AND reference_id = a.id AND `action` != 'get_mlcb_report' ORDER BY id DESC LIMIT 1)", 
												'mlcb_ref_notes' => "(SELECT notes FROM dp_ref_log WHERE module = 'application' AND reference_id = a.id AND `action` != 'get_mlcb_report' ORDER BY id DESC LIMIT 1)", 
												'mlcb_ref_id' => "(SELECT id FROM dp_ref_log WHERE module = 'application' AND reference_id = a.id AND `action` != 'get_mlcb_report' ORDER BY id DESC LIMIT 1)", 
												'mid' => 'd.mlcb_application_id',
												'position' => 'pos.name', 
												'position_code' => 'b.position_code', 
												'giro_account_number' => 'd.giro_account_number', 
												'giro_bank' => 'gb.name', 
												'old_giro_bank' => 'd.giro_bank',
												'giro_batch_number' => 'd.giro_bank',
												'giro_remarks' => 'd.giro_remarks',
												'identification_type_id' => "(SELECT name from identification_types where id=b.identification_type_id)",
												'country_id' => "(SELECT country from countries where id=b.country_id)",
												'gender' => 'b.gender',
												'email' => 'b.email',
												'marital_status' => 'b.marital_status',
												'address1' => 'b.address1',
												'site_company' => 'b.site_company',
												'time' => 'd.created_at',
												),
									
								'from' => "applications a ",
								'master' => 'a', 
								'join' => array(
									'borrowers b ON b.id = a.borrower_id', 
									'borrowers_corporate bc ON bc.borrower_id = b.id', 
									//'borrowers bct ON bct.country_id = a.borrower_id', 
									//'borrowers b1 ON b1.id = a.additional_borrower_id', 
									'borrowers s ON s.id = a.new_surety_id', 
									//'sureties s1 ON s1.id = a.additional_surety_id', 
									'loan_statuses ls ON ls.id = a.loan_status_id', 
									'loan_types lt ON lt.id = a.loan_type_id', 
									'loan_purposes lp ON lp.id = a.loan_purpose_id', 
									'vt_users vu ON a.vt_user_id = vu.id',
									'vt_users pu ON vu.parent_id = pu.id',  
									'agents ag ON vu.id = ag.vt_user_id', 
									'disbursements d ON d.application_id = a.id', 
									'time_frequencies tf ON d.payment_frequency_id = tf.id', 
									'time_frequencies tf1 ON d.interest_frequency_id = tf1.id', 
									'books b1 ON d.book_id = b1.id', 
									'interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id', 
									'positions pos ON b.position_code = pos.code', 
									'giro_banks gb ON d.giro_bank_id = gb.id',
									
									'referral ref ON d.referral_id = ref.id',
									'source_of_fund sof ON d.source_of_fund_id = sof.id'
									), 
								// 'order_by' => array('creator' => 'ASC', 'a.id' => 'ASC')
								'where' => array("a.deleted = '0'"),
								//'order_by' => 'a.date', //commented as its causing sorting problem
								);
								
						$termsPK=G('terms');
						if(!empty($termsPK)){
							if($termsPK[0]=='-90'){
								//commented for it causing issue in Last 90 days report
								//$this->view_code['where'][]="((SELECT IFNULL(SUM(principal), 0) FROM payment_schedule WHERE application_id = a.id AND deleted = 0 AND date <=NOW()) > ((SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = a.id AND cheque_dishonour !='1'  AND date <=NOW() and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0 ) - (SELECT IFNULL(SUM(principal), 0) FROM bad_debt_recoveries WHERE application_id = a.id AND deleted = 0  AND date <=NOW())))";
								
							}
						}
		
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
									// 'security_details' => array('type' => 'multitext'), 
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
		
		if(session_get('username') && !is_admin() && !is_root()) $this->enable_ro('vt_user_id');
		
		if(get_option("enable_mlcb_integration"))
		{
			$this->bulk_action['delete'] = null;
			$this->bulk_action['reject_delete_application'] = array(
				'label' => 'Delete' ,
				'form' => array(
					'reason' => array(
						'type' => 'list', 
						'data_set' => array(
							'FCABAN' => 'Fail credit assessment – Bankrupt', 
							'FCAPRH' => 'Fail credit assessment – Poor repayment history',
							'FCAOUT' => 'Fail credit assessment – Too many outstanding loans',
							'FCAINI' => 'Fail credit assessment – Insufficient income to repay loan',
							'FCADNL' => 'Fail credit assessment – Under MLAS blacklist or “Do Not Lend” list',
							'RREXC' => 'Regulatory requirement – Loan requested exceeds borrowing cap',
							'RRNOD' => 'Regulatory requirement – Documents required for loan application not provided',
							'RRMDRS' => 'Regulatory requirement – Customer on Moneylenders Debt Restructuring Scheme',
							'WITHDRAW' => 'Withdrawal of loan application by borrower',
							'UNLAWFUL' => 'Suspicion of money-laundering, terrorism financing or other unlawful activities',
						), 
						'default' => 'WITHDRAW', 
						'rules' => 'required', 
					),
					'message' => array('type' => 'multitext', 'label' => 'Remarks')
				), 
			);
			$c_html = '
			<script>
			function reject_application_validate() {
				$("#bulk_reject_delete_application #session_message").remove();
				if($("#bulk_reject_delete_application #reason").val()=="OTHERS" && $("#bulk_reject_delete_application #message").val()=="") {
					$( "<div id=\"session_message\"><ul class=\"message_error\"><li>Remarks field is required.</li></ul></div>" ).insertBefore( "#bulk_reject_delete_application table.normal" );
					$("#bulk_reject_delete_application #message").focus();
					return false;
				}
				
				/* 
				max length = 500 
				minus (the length of dropdown value) and minus (the length of string " | " as separator when sending it to MLCB)
				500 - select.val.length - 3 = new_max_len
				*/
				var new_max_len = 500 - $("#bulk_reject_delete_application select#reason").val().length - 3;
				if($("#bulk_reject_delete_application #message").val().length>new_max_len) {
					$( "<div id=\"session_message\"><ul class=\"message_error\"><li>Remarks has a maximum length of "+new_max_len+" chars.</li></ul></div>" ).insertBefore( "#bulk_reject_delete_application table.normal" );
					return false;
				}
				
				return true;
			}
			$(document).ready(function(){ 
				$("body").addClass("application");
			
				$("select#reason option[value=\'\']").remove();
				$attr = $("#bulk_reject_delete_application input[type=button]").attr("onclick");
				$("#bulk_reject_delete_application input[type=button]").attr("onclick", "if(!reject_application_validate()) return false;"+$attr);
				$("#bulk_reject_delete_application").live("dialogopen", function( event, ui ){ $(this).dialog({title:"Reject Application"}); });
			});
			</script>
			<style>
			textarea:focus {background: #FFFBCF;}
			</style>
			';
			$this->custom_bottom_view( $c_html );
		}
	}
	
	function reject_delete_application() 
	{
		$_POST['bulk_action'] = 'delete';
		$this->delete();
	}
	
	function delete()
	{
		$this->check_permission(__METHOD__);
		
		#No direct hitting on this page - to prevent accidental deletion via scroll click window popping
		if(!isset($_SERVER['HTTP_REFERER']))
		{
			die('Direct access to delete page not allowed.');
		}
		
		#Multiple entry deletion
		if(P('bulk_action') == 'delete') 
		{
			$ids = $_POST['id'];

			$count = 0;
			
			if( count($ids) )
			{
				
				//Delete one entry at a time
				foreach($ids as $id) 
				{
					//Start a transaction at this point
					$this->db->start_transaction();
					
					$this->do_before_delete($id);
					
					if( ! $this->db->update_record($this->table, array('deleted' => '1'), "id = '$id'") )
					{
						//Update deleted status failed. Something went wrong
						
						//Error number
						$error_number = $this->db->error_number();
						
						$this->db->rollback();
						
						flash_message( 'error' , 'Delete has failed. Error Number : ' . $error_number );
						flash_message('error' , $this->db->error_query());
						
						$this->log_db_error();
						
						goback();
					}
					
					//Now call the do after delete function
					$this->do_after_delete($id);
					
					//Commit all database movements till here
					$this->db->commit();
					
					//Increment the counter
					$count++;
				}
				
				$this->deleted_count = $count;
				
				if($count > 0)
				{				
					flash_message("$count {$this->module} Entries Deleted");
				}
				else
				{
					flash_message('info' , "Nothing was deleted");
				}
			}
			
			else
			{
				flash_message('info' , 'No entry was selected to delete');
			}
			
			//Task done , goback
			goback();
		}
	}
	
	function view() 
	{
		$this->called_method = 'view';
		
		#Conditional filter to work only on view pages to display current date's entries only
		$current_date = date("Y-m-d");
		$this->view_code['where'][] = "a.date = '$current_date'";
		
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
		if($this->form_submitted())
		{
			//die(var_dump($_POST));
			#DB Insert
			if(!$this->custom_validate())
			{
				#Some on the fly auto variables like creator_id and application_amount to be saved in applications table
				$application_owner = session_get('uid');
				if(implode(", ", session_get('roles')) == "Sub Agent" || implode(", ", session_get('roles')) == "Sub Agent 1" || implode(", ", session_get('roles')) == "Sub Agent 2" || implode(", ", session_get('roles')) == "Sub Agent 3" || implode(", ", session_get('roles')) == "Sub Agent 4")
				{
					$application_owner = $this->db->get_first("SELECT parent_id FROM vt_users WHERE id = '$application_owner'");
				}
				$_POST['application1_vt_user_id'] = $_POST['disbursement1_vt_user_id'] = $application_owner;
				$_POST['application1_amount'] = $_POST['disbursement1_amount'];
				$_POST['application1_loan_status_date'] = $_POST['application1_date'];
				$_POST['application1_loan_status_id'] = "1";
				
				$_POST['disbursement1_account_number_prefix'] = get_option('account_number_prefix');
				$_POST['disbursement1_account_number_suffix'] = get_option('account_number_suffix');
				if(empty($_POST['corporate_borrower1_incorporation_number'])){
					$_POST['corporate_borrower1_incorporation_number']='I';
				}else{
					$_POST['corporate_borrower1_incorporation_number']='C';
				}
				
				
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
				
				#TRANSACTION SHOULD START HERE
				$this->db->query("SET autocommit=0;");
				$this->db->query("LOCK TABLES applications WRITE, disbursements WRITE, loan_plans WRITE, borrowers WRITE, payment_schedule WRITE, vouchers WRITE, books WRITE, ledgers WRITE, repayments WRITE, borrowers_corporate WRITE, co_borrowers WRITE, co_sureties WRITE, agents WRITE;");
				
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
									$insert_fields = array('borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'blk', 'level', 'unit', 'street', 'building', 'pincode', 'company', 'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 'nok_name', 'nok_contact', 'nok_relation', 'remarks');
									#Insert values for borrowers
									$update_values = array();
									foreach($insert_fields as $f)
									{
										if($f == "sms_subscription") $v = $insert_values[] = "1";
										else if($f == 'dob') $v = $insert_values[] = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y') );
										else if($f == "borrower_type_id") $v = $insert_values[] = "1";
										else $v = $insert_values[] = $this->db->mres(P($prefix.$f));
										
										$update_values[] = $f." = '$v'";
									}
									$insert_fields = implode(", ", $insert_fields);
									$insert_values = "'".implode("', '", $insert_values)."'";
									$update_values = implode(", ", $update_values);
									
									$sql = "INSERT INTO $table($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
									//flash_message("info", $sql);
								}
								else if($controller == "corporate_borrower")
								{
									$insert_fields = array('borrower_type_id', 'name', 'address1', 'country_id', 'uid', 'hand_phone', 'work_phone');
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
									$insert_fields = array('application_id', 'amount', 'date', 'book_id', 'book_id1', 'payment_type_id', 'payment_type_id1', 'transaction_number', 'book_amount', 'book_amount1', 'language_code', 'installment_count', 'payment_frequency_id', 'first_payment_date', 'second_payment_date', 'acceptance_fee', 'late_repayment_fee', 'legal_fee', 'renewal_fee', 'contract_variation_fee', 'cheque_dishonour_fee', 'termination_fee', 'late_fee', 'status', 'account_number_prefix', 'account_number_suffix', 'borrower_annual_income');
									
									$insert_values = array();
									foreach($insert_fields as $f)
									{
										if($f == "borrower_annual_income") $insert_values[] = $this->db->mres(P('borrower1_annual_income'));
										else if($f == 'date' || $f == 'first_payment_date' || $f == 'second_payment_date')
										{
											$insert_values[] = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y'));
											if($f == "date") $disbursement_date = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y'));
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
									if($table != "borrowers")
									{
										$$last_id_string = $this->db->get_last_insert_id();
									}
									else
									{
										if($controller == "corporate_borrower") $borrower_type_id_check = "2";
										else $borrower_type_id_check = "1";
										$$last_id_string = $this->db->get_first("SELECT id FROM $table WHERE uid = '".$this->db->mres(P($prefix."uid"))."' AND borrower_type_id = '$borrower_type_id_check'");
										//flash_message("info", "SELECT id FROM $table WHERE uid = '".$this->db->mres(P($prefix."uid"))."' AND borrower_type_id = '$borrower_type_id_check'");
									}
									//flash_message("info", "$sql => SELECT id FROM $table WHERE uid = '".P($prefix."uid")."'");
									//flash_message("info", "$last_id_string -> ".$$last_id_string." -> ".$this->db->get_last_insert_id());
									//flash_message("success", $controller." entry successful");
								}
								else
								{
									flash_message("error", $controller.": ".$this->db->error_message()." - ".$this->db->last_query());
									$db_error = true;
									
									#Rollback
									$this->db->rollback();
									goback();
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
						$incorporation_date = $this->db->mres(iso_date(P('corporate_borrower1_incorporation_date'), get_option('date_input_format' , '%d-%m-%Y')));
						$incorporation_number = $this->db->mres(P('corporate_borrower1_incorporation_number'));
						$incorporation_address = $this->db->mres(P('corporate_borrower1_incorporation_address'));
						$country_id = $this->db->mres(P('corporate_borrower1_country_id'));
						$designation = $this->db->mres(P('corporate_borrower1_designation'));
						$identification_type_id = $this->db->mres(P('corporate_borrower1_identification_type_id'));
						
						//$sql = "INSERT INTO borrowers_corporate(borrower_id, uid, company_name, incorporation_date, incorporation_number, incorporation_address, country_id, designation, identification_type_id, contact_person) VALUES('$corporate_borrower1_id', '$uid', '$company_name', '$incorporation_date', '$incorporation_number', '$incorporation_address', '$country_id', '$designation', '$identification_type_id', '$contact_person')";
						$sql = "INSERT INTO borrowers_corporate(borrower_id, uid, company_name, incorporation_date, incorporation_number, incorporation_address, country_id, designation, identification_type_id, contact_person) VALUES('$corporate_borrower1_id', '$uid', '$company_name', '$incorporation_date', '$incorporation_number', '$incorporation_address', '$country_id', '$designation', '$identification_type_id', '$contact_person') ON duplicate key UPDATE borrower_id = '$corporate_borrower1_id', uid = '$uid', company_name = '$company_name', incorporation_date = '$incorporation_date', incorporation_number = '$incorporation_number', incorporation_address = '$incorporation_address', country_id = '$country_id', designation = '$designation', identification_type_id = '$identification_type_id', contact_person = '$contact_person'";
						//die($sql);
						if(!$this->db->query($sql))
						{
							flash_message("error", "Failed to create corporate borrower - $sql - ".$this->db->error_message());
							$db_error = true;
					
							#Rollback
							$this->db->rollback();
							goback();
						}
					}
					#Set ledger id for borrowers/sureties if he is a new entry
					$borrower_id_ledger_check = $corporate_borrower1_id ? $corporate_borrower1_id : $borrower1_id;
					if(!$this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower_id_ledger_check'"))
					{
						$name = $corporate_borrower1_id ? $this->db->mres(P('corporate_borrower1_company_name')) : $this->db->mres(P('borrower1_name'));
						if(!$this->db->query("INSERT INTO ledgers(name, ledger_type_id, borrower_id) VALUES('$name', '1', '$borrower_id_ledger_check')"))
						{
							$db_error = true;
					
							#Rollback
							$this->db->rollback();
							goback();
						}
						$borrower1_ledger_id = $this->db->get_last_insert_id();
						if(!$this->db->query("UPDATE borrowers SET ledger_id = '$borrower1_ledger_id' WHERE id = '$borrower_id_ledger_check'"))
						{
							$db_error = true;
					
							#Rollback
							$this->db->rollback();
							goback();
						}
					}
					if($borrower2_id)
					{
						if(!$this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower2_id'"))
						{
							$name = $this->db->mres(P('borrower2_name'));
							if(!$this->db->query("INSERT INTO ledgers(name, ledger_type_id, borrower_id) VALUES('$name', '1', '$borrower2_id')"))
							{
								$db_error = true;
					
								#Rollback
								$this->db->rollback();
								goback();
							}
							$borrower2_ledger_id = $this->db->get_last_insert_id();
							if(!$this->db->query("UPDATE borrowers SET ledger_id = '$borrower2_ledger_id' WHERE id = '$borrower2_id'"))
							{
								$db_error = true;
					
								#Rollback
								$this->db->rollback();
								goback();
							}
						}
					}
					if($surety1_id)
					{
						if(!$this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$surety1_id'"))
						{
							$name = $this->db->mres(P('surety1_name'));
							if(!$this->db->query("INSERT INTO ledgers(name, ledger_type_id, borrower_id) VALUES('$name', '1', '$surety1_id')"))
							{
								$db_error = true;
					
								#Rollback
								$this->db->rollback();
								goback();
							}
							$surety1_ledger_id = $this->db->get_last_insert_id();
							if(!$this->db->query("UPDATE borrowers SET ledger_id = '$surety1_ledger_id' WHERE id = '$surety1_id'"))
							{
								$db_error = true;
					
								#Rollback
								$this->db->rollback();
								goback();
							}
						}
					}
					if($surety2_id)
					{
						if(!$this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$surety2_id'"))
						{
							$name = $this->db->mres(P('surety2_name'));
							if(!$this->db->query("INSERT INTO ledgers(name, ledger_type_id, borrower_id) VALUES('$name', '1', '$surety2_id')"))
							{
								$db_error = true;
					
								#Rollback
								$this->db->rollback();
								goback();
							}
							$surety2_ledger_id = $this->db->get_last_insert_id();
							if(!$this->db->query("UPDATE borrowers SET ledger_id = '$surety2_ledger_id' WHERE id = '$surety2_id'"))
							{
								$db_error = true;
					
								#Rollback
								$this->db->rollback();
								goback();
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
						goback();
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
								goback();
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
											goback();
										}
									}
									else
									{
										flash_message("error", "Failed to assign 2nd voucher entry to its disbursement");
										$db_error = true;
						
										#Rollback
										$this->db->rollback();
										goback();
									}
								}
								else
								{
									flash_message("error", "Failed to make 2nd voucher entry $sql");
									$db_error = true;
						
									#Rollback
									$this->db->rollback();
									goback();
								}
							}
						}
						else
						{
							flash_message("error", "Failed to assign 1st voucher entry to its disbursement");
							$db_error = true;
						
							#Rollback
							$this->db->rollback();
							goback();
						}
					}
					else
					{
						flash_message("error", "Failed to make 1st voucher entry - ".$this->db->error_message());
						$db_error = true;
						
						#Rollback
						$this->db->rollback();
						goback();
					}
					
					#If acceptance fee is mentioned then first create a repayment entry and then create duo-voucher entry.
					/* add loan - add AF repayment */
					if(P('disbursement1_acceptance_fee'))
					{
						#Data variables
						$acceptance_fee = P('disbursement1_acceptance_fee');
						$acceptance_date = iso_date(P('application1_date'), get_option('date_input_format' , '%d-%m-%Y'));
						//$acceptance_fee_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE name='Acceptance Fee'");
						$permit_fee_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE name='PermitFees'");
						
						#Generate voucher number for auto cash repayment of acceptance fee
						$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE name ='Cash Book'")+1;
						
						#The book to be used for the acceptance fee is Cash Book automatically.
						#But if its an agent entering the loan and there is a Cash Book assigned to him then that one should be used.
						$book_id = $this->db->get_first("SELECT id FROM books WHERE type='cash' AND Bank = '1' AND agent_id = (SELECT id FROM agents WHERE vt_user_id = '{$_POST['application1_vt_user_id']}')");
						if(!$book_id) $book_id = $this->db->get_first("SELECT id FROM books WHERE name ='Cash Book' AND Bank = '1'");
						
						$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id ='$book_id'");
						$borrower1_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE borrower_id = '$borrower1_id'");
						
						#Create repayment
						$sql = "INSERT INTO repayments
						(disbursement_id, application_id, account_number, date, voucher_number, payer_type_id, amount, acceptance_fee, permit_fee, transaction_number, remarks, principal, receipt_number, outstanding_principal, payment_type_id, book_id) VALUES
						('$disbursement1_id', '$application1_id', '$account_number', '$acceptance_date', '$voucher_number', '1', '$acceptance_fee', '$acceptance_fee', '$acceptance_fee', '', 'Acceptance Fee', '', '$receipt_number', '$disbursement1_amount', '1', '$book_id')";
						if(!$this->db->query($sql))
						{
							flash_message("error", $this->db->error_message()." - ".$sql);
							$db_error = true;
							
							#Rollback
							$this->db->rollback();
							goback();
						}
						else
						{
							$auto_repayment_id = $this->db->get_last_insert_id();
							$new_acceptance_fee_repayment = true;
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
							goback();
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
							goback();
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
							goback();
						}
						
						#Increment MaxNo of cash book after acceptance fee entry.
						$sql = "UPDATE books SET MaxNo = MaxNo+1 WHERE name ='Cash Book'";
						if(!$this->db->query($sql))
						{
							flash_message("error", "Failed to update Max Number of Second Book after 1st voucher entry");
							$db_error = true;
	
							#Rollback
							$this->db->rollback();
							goback();
						}
					}
					/* end add loan - add AF repayment */
				
					#Setting Co-Customers in 3rd table
					if($borrower2_id)
					{
						if(!$this->db->query("INSERT INTO co_borrowers(application_id, borrower_id) VALUES('$application1_id', '$borrower2_id')"))
						{
							flash_message("error", "Failed to set co-borrowers for application - ".$this->db->error_message());
							$db_error = true;
							
							#Rollback
							$this->db->rollback();
							goback();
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
							goback();
						}
					}
					
					#TRANSACTION SHOULD END HERE
					$this->db->commit();
					$this->db->query("UNLOCK TABLES;");
				
				
					#Final message
					if(!$db_error)
					{
						$this->db->query("SET autocommit=1;");
						
						//$debug = "start<br /><br />";
						#After successful loan creation do Gcal entries.
						if(get_option('google_calendar_email') AND get_option('google_calendar_password'))
						{
							//$debug .= "1<br /><br />";
							#Google Calendar entries
							$gc = load_class("Gcalendar");

							#Get borrower and loan details for google calendar entry
							$sql = "SELECT d.account_number, name, hand_phone, home_phone, work_phone FROM applications ap LEFT JOIN borrowers b ON ap.borrower_id = b.id LEFT JOIN disbursements d ON ap.id = d.application_id WHERE ap.id = '$application1_id'";
							//$debug .= "$sql<br /><br />";
							$query = $this->db->query($sql);
							if(mysqli_num_rows($query) == 1)
							{
								$r = mysqli_fetch_assoc($query);
								$borrower = $r['name'];
								$hand_phone = $r['hand_phone'];
								$home_phone = $r['home_phone'];
								$work_phone = $r['work_phone'];
								$account_number = $r['account_number'];
								
							}

							$sql = "SELECT * FROM payment_schedule WHERE application_id='$application1_id' AND deleted = 0";
							$result = $this->db->query($sql);
							//$debug .= "$sql<br /><br />";
							if(mysqli_num_rows($result) > 0)
							{
								while($r = mysqli_fetch_assoc($result))
								{
									$date = $r['date'];
									$loan_amount = $principal+$interest;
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
//$debug .= "$description<br /><br />";
									$edit_url = $gc->create_event("$account_number - Repayment Due - \$$amount", $description, "", $date, "10:00", $date, "11:00", "+05:30");
									//$debug .= "$edit_url<br /><br />";
									if($edit_url)
									{
										$sql = "UPDATE payment_schedule SET google_calendar_url='$edit_url' WHERE id = '{$r['id']}'";
										//$debug .= "$sql<br /><br />";
										if(!$this->db->query($sql))
										{
											flash_message("error", "Failed to save the edit URL for the Google Calendar Event");
										}
									}
								}
							}
						}
						//die($debug);
						
						if(get_option("enable_mlcb_integration"))
						{
							$this->submit_to_mlcb($application1_id, array(), false, false); //Ryan: 4th param = true; in order not to flash_message
							
							if($auto_repayment_id && $new_acceptance_fee_repayment) 
							{
								$ro = $this->load->controller("repayment");
								$ro->is_acceptance_fee_repayment = true;
								$message = $ro->submit_to_mlcb($auto_repayment_id, false, false, false);
							}
						}
						
						flash_message("success", "Loan Disbursement entry successful");
						//die(print_r($_SESSION));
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
		
		$edit_id = $_GET['id'];
		$sql = "SELECT date FROM disbursements WHERE application_id = '$edit_id'";
		$disbursement_date = $this->db->get_first($sql);
		if(strtotime($disbursement_date) >= strtotime("2012-06-01"))
		{
			redirect(site_url("application_june/edit?id=$edit_id"));
			exit();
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

				if(empty($_POST['corporate_borrower1_incorporation_number'])){
					$_POST['LonPro']='I';
				}else{
					$_POST['LonPro']='C';
				}
				
				#Agent share ratio - to be saved in disbursements
				/*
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
				*/
				
				#TRANSACTION SHOULD START HERE
				$this->db->query("SET autocommit=0;");
				$this->db->query("LOCK TABLES applications WRITE, disbursements WRITE, loan_plans WRITE, borrowers WRITE, payment_schedule WRITE, vouchers WRITE, books WRITE, ledgers WRITE, repayments WRITE, borrowers_corporate WRITE, co_borrowers WRITE, co_sureties WRITE, `options` WRITE, agents WRITE;");
				
				$application1_id = $this->db->mres(G('id'));
				#Old data and keys to be used to catch the old entries for updates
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
				$result = $this->db->get_first("SELECT id, book_id, voucher_number FROM vouchers WHERE account_number = '$old_account_number' AND deleted = 0 ORDER BY id DESC LIMIT 1");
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
									$insert_fields = array('borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'blk', 'level', 'unit', 'street', 'building', 'pincode', 'company', 'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 'nok_name', 'nok_contact', 'nok_relation', 'remarks',
										'marital_status', 
										'property_ownership', 'gender', 'country_address_id', 'ethnic_group_id', 'specialisation_code', 'position_code',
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
									//flash_message("info", $sql);
								}
								else if($controller == "corporate_borrower")
								{
									$insert_fields = array('borrower_type_id', 'name', 'address1', 'country_id', 'uid', 'hand_phone', 'work_phone', 'country_address_id');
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
									$insert_fields = array('account_number', 'date', 'amount', 'loan_purpose_id', 'loan_type_id', 'loan_status_id', 'loan_status_date', 'borrower_id', 'new_surety_id');
									
									$update_values = array();
									foreach($insert_fields as $f)
									{
										if($f == 'date' || $f == 'loan_status_date')
										{
											$v = iso_date(P($prefix.$f), get_option('date_input_format' , '%d-%m-%Y') );
										}
										else if ($f == 'borrower_id') $v = $borrower1_id;
										else if ($f == 'new_surety_id') $v = $surety1_id;
										else $v = $this->db->mres(P($prefix.$f));
										
										$update_values[] = $f." = '$v'";
									}
									$update_values = implode(", ", $update_values);
					
									$sql = "UPDATE $table SET $update_values WHERE id = '$application1_id'";
								}
								#Storing Disbursements
								else if($controller == "disbursement")
								{
									$insert_fields = array('application_id', 'amount', 'date', 'book_id', 'book_id1', 'payment_type_id', 'payment_type_id1', 'transaction_number', 'book_amount', 'book_amount1', 'language_code', 'installment_count', 'payment_frequency_id', 'first_payment_date', 'second_payment_date', 'acceptance_fee', 'late_repayment_fee', 'legal_fee', 'renewal_fee', 'contract_variation_fee', 'cheque_dishonour_fee', 'termination_fee', 'late_fee', 'status', 'borrower_annual_income');
									
									$update_values = array();
									foreach($insert_fields as $f)
									{
										if($f == "borrower_annual_income") $v = $this->db->mres(P('borrower1_annual_income'));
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
										$db_error = true;
										
										#Rollback
										$this->db->rollback();
										goback();
									}
									$sql = "INSERT INTO payment_schedule(application_id, disbursement_id, date, principal, interest, amount) VALUES $values";
									//die($sql);
									//flash_message("info", $sql);
								}
					
					
								if($this->db->query($sql))
								{
									if($table == "borrowers")
									{
										$last_id_string = $prefix."id";
										$$last_id_string = $this->db->get_first("SELECT id FROM $table WHERE uid = '".$this->db->mres(P($prefix."uid"))."'");
									}
									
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
			
										$result = $this->db->query("SELECT * FROM payment_schedule WHERE disbursement_id='$disbursement1_id' AND deleted = 0");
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
									goback();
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
						//flash_message("notice", $sql);
						//die($sql);
						if(!$this->db->query($sql))
						{
							flash_message("error", "Failed to update corporate borrower - $sql - ".$this->db->error_message());
							$db_error = true;
					
							#Rollback
							$this->db->rollback();
							goback();
						}
					}
					
					#Setting account number in disbursements
					//$account_number = $this->db->get_first("SELECT account_number FROM applications WHERE id = '$application1_id'");
					$account_number = P('application1_account_number');
					if(!$this->db->query("UPDATE disbursements SET account_number = '$account_number' WHERE id = '$disbursement1_id'"))
					{
						flash_message("error", "Failed to set account number for disbursement");
						$db_error = true;
						
						#Rollback
						$this->db->rollback();
						goback();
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
								goback();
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
									goback();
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
				
								//$sql = "INSERT INTO vouchers(date, voucher_number, transaction_type, transaction_number, pay_type, reference_number, amount, borrower_id, surety_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id) VALUES('$disbursement_date', '$voucher_number1', 'P', '$transaction_number1',  'D', '$disbursement1_id', '$book_amount1', '$borrower1_id', '$surety1_id', '$account_number', '$payment_type_id1', '$ledger_id', '$book_ledger_id', '$book_id1')";
								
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
											goback();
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
												goback();
											}
										}
									}
									else
									{
										flash_message("error", "Failed to assign 2nd voucher entry to its disbursement");
										$db_error = true;
										
										#Rollback
										$this->db->rollback();
										goback();
									}
								}
								else
								{
									flash_message("error", "Failed to make 2nd voucher entry $sql");
									$db_error = true;
									
									#Rollback
									$this->db->rollback();
									goback();
								}
							}
						}
						else
						{
							flash_message("error", "Failed to assign 1st voucher entry to its disbursement");
							$db_error = true;
							
							#Rollback
							$this->db->rollback();
							goback();
						}
					}
					else
					{
						flash_message("error", "Failed to make 1st voucher entry - ".$this->db->error_message());
						$db_error = true;
						
						#Rollback
						$this->db->rollback();
						goback();
					}
					
					
					#If acceptance fee is mentioned then modify the repayment entry related to this disbursement and the 3 vouchers related to the repayment of the acceptance fee in cash.
					$old_disbursed_acceptance_fee = $this->db->get_first("SELECT acceptance_fee FROM repayments WHERE disbursement_id = '$disbursement_id' AND amount = acceptance_fee AND deleted = 0 LIMIT 1");
					$old_disbursed_acceptance_fee = floatval($old_disbursed_acceptance_fee);
					$new_disbursed_acceptance_fee = floatval(P('disbursement1_acceptance_fee'));
					//new AF amount vs old AF amount
					if($old_disbursed_acceptance_fee != $new_disbursed_acceptance_fee)
					{
						/* delete old AF repayment */
						if($old_disbursed_acceptance_fee)
						{
							$old_repayment_id = $this->db->get_first("SELECT id FROM repayments WHERE disbursement_id = '$disbursement_id' AND amount = acceptance_fee AND deleted = 0 LIMIT 1");
							if($this->db->update_record("repayments", array('deleted' => 1), "id = '$old_repayment_id'"))
 							{
								$this->db->query("UPDATE vouchers SET deleted = 1 WHERE reference_number = '$old_repayment_id' AND pay_type='R'");
								$acceptance_fee_reverse_repayment_id = $old_repayment_id;
 							}
						}
						/* end delete old AF repayment */
						
						#Update existing repayment
						/* if($acceptance_repayment_id)
						{
							$sql = "UPDATE repayments SET date = '$acceptance_date', amount = '$acceptance_fee', acceptance_fee = '$acceptance_fee', permit_fee = '$acceptance_fee', outstanding_principal = '$disbursement1_amount' WHERE id='$acceptance_repayment_id'";
						
							if(!$this->db->query($sql))
							{
								flash_message("error", $this->db->error_message()." - ".$sql);
								$db_error = true;
								
								#Rollback
								$this->db->rollback();
								goback();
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
								goback();
							}
						}
						else */
						// {
							
						/* create new AF repayment */
						if($new_disbursed_acceptance_fee)
						{
							$acceptance_fee = $new_disbursed_acceptance_fee;
							$acceptance_date = iso_date(P('application1_date'), get_option('date_input_format' , '%d-%m-%Y'));
							//$acceptance_fee_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE name='Acceptance Fee'");
							$permit_fee_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE name='PermitFees'");
						
							#Generate voucher number for auto cash repayment of acceptance fee
							$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE name ='Cash Book'")+1;
							
							#The book to be used for the acceptance fee is Cash Book automatically.
							#But if its an agent entering the loan and there is a Cash Book assigned to him then that one should be used.
							$book_id = $this->db->get_first("SELECT books.id FROM books LEFT JOIN agents ON books.agent_id = agents.id LEFT JOIN applications ON applications.vt_user_id = agents.vt_user_id WHERE type='cash' AND Bank = '1' AND applications.id = '$application1_id'");
							if(!$book_id) $book_id = $this->db->get_first("SELECT id FROM books WHERE name ='Cash Book' AND Bank = '1'");
							
							$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id ='$book_id'");
							$borrower1_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE borrower_id = '$borrower1_id'");
							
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
						
							#Create repayment
							$sql = "INSERT INTO repayments
							(disbursement_id, application_id, account_number, date, voucher_number, payer_type_id, amount, acceptance_fee, permit_fee, transaction_number, remarks, principal, receipt_number, outstanding_principal, payment_type_id, book_id) VALUES
							('$disbursement1_id', '$application1_id', '$account_number', '$acceptance_date', '$voucher_number', '1', '$acceptance_fee', '$acceptance_fee', '$acceptance_fee', '', 'Acceptance Fee', '', '$receipt_number', '$disbursement1_amount', '1', '$book_id')";
							if(!$this->db->query($sql))
							{
								flash_message("error", $this->db->error_message()." - ".$sql);
								$db_error = true;
							
								#Rollback
								$this->db->rollback();
								goback();
							}
							else
							{
								$acceptance_fee_repayment_id = $auto_repayment_id = $this->db->get_last_insert_id();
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
								goback();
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
								goback();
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
								goback();
							}
						
							#Increment MaxNo of cash book after acceptance fee entry.
							$sql = "UPDATE books SET MaxNo = MaxNo+1 WHERE name ='Cash Book'";
							if(!$this->db->query($sql))
							{
								flash_message("error", "Failed to update Max Number of Second Book after 1st voucher entry");
								$db_error = true;
	
								#Rollback
								$this->db->rollback();
								goback();
							}
						// }
						}
						/* end create new AF repayment */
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
							goback();
						}
					}
					#Setting Co-Sureties in 3rd table
					if($surety2_id)
					{
						if(!$this->db->query("UPDATE co_sureties SET surety_id = '$surety2_id' WHERE application_id = '$application1_id'"))
						{
							flash_message("error", "Failed to set co-sureties for application");
							$db_error = true;
							
							#Rollback
							$this->db->rollback();
							goback();
						}
					}
					
					#TRANSACTION SHOULD END HERE
					$this->db->commit();
					$this->db->query("UNLOCK TABLES;");
				
				
					#Final message
					if(!$db_error)
					{
						$this->db->query("SET autocommit=1;");
						
						if(get_option("enable_mlcb_integration"))
						{
							$o = $this->load->controller("application");
							$o->loan_method = 'edit';
							$o->submit_to_mlcb($application1_id, array(), false, false); //Ryan: 4th param = true; in order not to flash_message
							
							if($acceptance_fee_reverse_repayment_id) 
							{
								$ro = $this->load->controller("repayment");
								$ro->is_acceptance_fee_repayment = true;
								$message = $ro->submit_to_mlcb($acceptance_fee_reverse_repayment_id, true, false, false);
								unset($ro);
							}
							
							if($acceptance_fee_repayment_id) 
							{
								$ro = $this->load->controller("repayment");
								$ro->is_acceptance_fee_repayment = true;
								$message = $ro->submit_to_mlcb($acceptance_fee_repayment_id, false, false, false);
							}
						}
						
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
		if(!P('application1_account_number'))
		{
			flash_message("error", "APPLICATION: Account number required.");
			$submission_error = true;
		}
		if(!P('application1_date'))
		{
			flash_message("error", "APPLICATION: Date required.");
			$submission_error = true;
		}
		if(!P('disbursement1_first_payment_date'))
		{
			flash_message("error", "DISBURSEMENT: First payment date required.");
			$submission_error = true;
		}
		if(!P('disbursement1_book_id'))
		{
			flash_message("error", "DISBURSEMENT: Book 1 required.");
			$submission_error = true;
		}
		if(diff_date(P('application1_date'), P('disbursement1_first_payment_date')) < 0)
		{
			flash_message("error", "First Payment Date cannot be lesser than the Application Date.");
			$submission_error = true;
		}
		if(P('borrower1_uid') && P('borrower1_annual_income') <= 0.00)
		{
			flash_message("error", "BORROWER 1: Annual Income cannot be 0.");
			$submission_error = true;
		}
		if(!P('borrower1_country_id') AND !P('corporate_borrower1_country_id'))
		{
			flash_message("error", "BORROWER: Citizenship required for the Primary Customer.");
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
		if(P('borrower1_uid'))
		{
			//(2016-03-29)Ryan: make these fields to be mandatory for both Add/Edit GLF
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
			if(P('borrower1_dob'))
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
		}
		if(P('borrower2_uid'))
		{
			if(!P('borrower2_name'))
			{
				flash_message("error", "BORROWER: Customer 2 Name required.");
				$submission_error = true;
			}
			//(2016-03-29)Ryan: make these fields to be mandatory for both Add/Edit GLF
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
			if(P('borrower2_dob'))
			{
				$dob_date = iso_date(P('borrower2_dob'), get_option('date_input_format', '%d-%m-%Y'));
				$format = 'Y-m-d';
				$d = DateTime::createFromFormat($format, $dob_date);
				if(!$d || $d->format($format) != $dob_date)
				{
					flash_message("error", "BORROWER 2: DOB is not valid.");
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
			if(P('surety1_dob'))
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
		}
		if(P('surety2_uid'))
		{
			if(!P('surety2_name'))
			{
				flash_message("error", "SURETY: Surety 2 Name required.");
				$submission_error = true;
			}
			if(P('surety2_dob'))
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
		}
		
		#Custom loan amount validations
		$annual_income = P('borrower1_annual_income');
		$combined_annual_income = P('borrower1_annual_income') + P('borrower2_annual_income');
		$loan_amount = P('disbursement1_amount');
		$interest_rate = P('loan_plan1_interest_rate');
		$interest_frequency_id = P('loan_plan1_interest_frequency_id');
		if($interest_frequency_id == 1) $interest_rate = $interest_rate*365;
		if($interest_frequency_id == 2) $interest_rate = $interest_rate*52.14;
		if($interest_frequency_id == 3) $interest_rate = $interest_rate*26.07;
		if($interest_frequency_id == 4) $interest_rate = $interest_rate*12;
		if($interest_frequency_id == 5) $interest_rate = $interest_rate*1;
		
		if((P('borrower1_country_id') == "1" || P('borrower1_country_id') == "2") && P('application1_loan_purpose_id') == "7" && !get_option("disable_borrower_annual_income_checks"))
		{
			if($combined_annual_income < 20000 && $loan_amount > 3000 || $combined_annual_income < 20000 && $interest_rate > 18)
			{
				flash_message("error", "LOAN AMOUNT: Customer having an annual income of \$$combined_annual_income is eligible for a maximum loan of \$3000 @ 18% Interest Rate. You specified $loan_amount @ $interest_rate% p.a.");
				$submission_error = true;
			}
			else if($combined_annual_income >= 20000 && $combined_annual_income < 30000 && $loan_amount > $combined_annual_income/12*2)
			{
				flash_message("error", "LOAN AMOUNT: Customer having an annual income of \$$combined_annual_income(between $20k-$30k) is eligible for a maximum loan of twice his monthly income - \$" . round($combined_annual_income/12*2, 2) . ".");
				$submission_error = true;
			}
			else if($combined_annual_income >= 30000 && $combined_annual_income < 120000 && $loan_amount > $combined_annual_income/12*4)
			{
				flash_message("error", "LOAN AMOUNT: Customer having an annual income of \$$combined_annual_income(between $30k-$120k) is eligible for a maximum loan of 4 times his monthly income - \$" . round($combined_annual_income/12*4, 2) . ".");
				$submission_error = true;
			}
		}
		
		#Checking that the account number is unique
		if($this->db->get_first("SELECT id FROM disbursements WHERE account_number = '".P('application1_account_number')."'"))
		{
			if($this->called_method == "add")
			{
				#Automatic account number generation and incrementing
				if(get_option('auto_account_numbering'))
				{
					$account_number_prefix = $this->db->get_first("SELECT account_number_prefix FROM disbursements ORDER BY id DESC LIMIT 1");
					if(!$account_number_prefix) $account_number_prefix = $this->db->get_first("SELECT value FROM `options` WHERE name = 'account_number_prefix'");
					$account_number_suffix = $this->db->get_first("SELECT account_number_suffix FROM disbursements ORDER BY id DESC LIMIT 1");
					if(!$account_number_suffix) $account_number_suffix = $this->db->get_first("SELECT value FROM `options` WHERE name = 'account_number_suffix'");
					
					$number = $this->db->get_first("SELECT REPLACE(REPLACE(account_number, IFNULL('$account_number_prefix', 0), ''), IFNULL('$account_number_suffix', 0), '') FROM disbursements ORDER BY id DESC LIMIT 1") + 1;
					$width = get_option("account_number_width") ? get_option("account_number_width") : 0;
					$account_number = get_option("account_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("account_number_suffix");
			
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
			$account_number_prefix = $this->db->get_first("SELECT account_number_prefix FROM disbursements ORDER BY id DESC LIMIT 1");
			if(!$account_number_prefix) $account_number_prefix = $this->db->get_first("SELECT value FROM `options` WHERE name = 'account_number_prefix'");
			$account_number_suffix = $this->db->get_first("SELECT account_number_suffix FROM disbursements ORDER BY id DESC LIMIT 1");
			if(!$account_number_suffix) $account_number_suffix = $this->db->get_first("SELECT value FROM `options` WHERE name = 'account_number_suffix'");
			
			$number = $this->db->get_first("SELECT REPLACE(REPLACE(account_number, IFNULL('$account_number_prefix', 0), ''), IFNULL('$account_number_suffix', 0), '') FROM disbursements ORDER BY id DESC LIMIT 1") + 1;
			if($number == 1) $number = get_option('account_number_start');
			$width = get_option("account_number_width") ? get_option("account_number_width") : 0;
			$account_number = get_option("account_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("account_number_suffix");
			
			$this->set_input("account_number" , $account_number);
			//echo $this->get_input("account_number");
		}
		
		if($this->called_method == "edit")
		{
			$id = $_GET['id'];
			$sql = "
			SELECT 
			
			b1.uid as b1_uid, b1.identification_type_id as b1_identification_type_id, b1.name as b1_name, d.borrower_annual_income as b1_annual_income, b1.dob as b1_dob, b1.country_id as b1_country_id, b1.blk as b1_blk, b1.level as b1_level, b1.street as b1_street, b1.unit as b1_unit, b1.building as b1_building, b1.pincode as b1_pincode, b1.address1 as b1_address1, b1.address2 as b1_address2, b1.hand_phone as b1_hand_phone, b1.home_phone as b1_home_phone, b1.work_phone as b1_work_phone, b1.sms_phone as b1_sms_phone, b1.email as b1_email, b1.company as b1_company, b1.designation as b1_designation, b1.borrower_type_id as b1_borrower_type_id, b1.nok_name as b1_nok_name, b1.nok_contact as b1_nok_contact, b1.nok_relation as b1_nok_relation, b1.remarks as b1_remarks, b1.marital_status as b1_marital_status, 
			b1.property_ownership as b1_property_ownership, b1.gender as b1_gender, b1.country_address_id as b1_country_address_id, b1.ethnic_group_id as b1_ethnic_group_id, b1.specialisation_code as b1_specialisation_code, b1.position_code as b1_position_code, 
			
			b2.uid as b2_uid, b2.identification_type_id as b2_identification_type_id, b2.name as b2_name, b2.annual_income as b2_annual_income, b2.dob as b2_dob, b2.country_id as b2_country_id, b2.blk as b2_blk, b2.level as b2_level, b2.street as b2_street, b2.unit as b2_unit, b2.building as b2_building, b2.pincode as b2_pincode, b2.address1 as b2_address1, b2.address2 as b2_address2, b2.hand_phone as b2_hand_phone, b2.home_phone as b2_home_phone, b2.work_phone as b2_work_phone, b2.sms_phone as b2_sms_phone, b2.email as b2_email, b2.company as b2_company, b2.designation as b2_designation, b2.nok_name as b2_nok_name, b2.nok_contact as b2_nok_contact, b2.nok_relation as b2_nok_relation, b2.remarks as b2_remarks, b2.marital_status as b2_marital_status, 
			b2.property_ownership as b2_property_ownership, b2.gender as b2_gender, b2.country_address_id as b2_country_address_id, b2.ethnic_group_id as b2_ethnic_group_id, b2.specialisation_code as b2_specialisation_code, b2.position_code as b2_position_code, 
			
			bc.company_name as bc_company_name, bc.incorporation_date as bc_incorporation_date, bc.incorporation_number as bc_incorporation_number, bc.incorporation_address as bc_incorporation_address, bc.country_id as bc_country_id, bc.contact_person as bc_contact_person, bc.designation as bc_designation, bc.uid as bc_uid, bc.identification_type_id as bc_identification_type_id, 
			
			s1.uid as s1_uid, s1.identification_type_id as s1_identification_type_id, s1.name as s1_name, s1.annual_income as s1_annual_income, s1.dob as s1_dob, s1.country_id as s1_country_id, s1.blk as s1_blk, s1.level as s1_level, s1.street as s1_street, s1.unit as s1_unit, s1.building as s1_building, s1.pincode as s1_pincode, s1.address1 as s1_address1, s1.address2 as s1_address2, s1.hand_phone as s1_hand_phone, s1.home_phone as s1_home_phone, s1.work_phone as s1_work_phone, s1.sms_phone as s1_sms_phone, s1.email as s1_email, s1.company as s1_company, s1.designation as s1_designation, s1.marital_status as s1_marital_status, 
			s1.property_ownership as s1_property_ownership, s1.gender as s1_gender, s1.country_address_id as s1_country_address_id, s1.ethnic_group_id as s1_ethnic_group_id, s1.specialisation_code as s1_specialisation_code, s1.position_code as s1_position_code, 
			
			s2.uid as s2_uid, s2.identification_type_id as s2_identification_type_id, s2.name as s2_name, s2.annual_income as s2_annual_income, s2.dob as s2_dob, s2.country_id as s2_country_id, s2.blk as s2_blk, s2.level as s2_level, s2.street as s2_street, s2.unit as s2_unit, s2.building as s2_building, s2.pincode as s2_pincode, s2.address1 as s2_address1, s2.address2 as s2_address2, s2.hand_phone as s2_hand_phone, s2.home_phone as s2_home_phone, s2.work_phone as s2_work_phone, s2.sms_phone as s2_sms_phone, s2.email as s2_email, s2.company as s2_company, s2.designation as s2_designation, s2.marital_status as s2_marital_status, 
			s2.property_ownership as s2_property_ownership, s2.gender as s2_gender, s2.country_address_id as s2_country_address_id, s2.ethnic_group_id as s2_ethnic_group_id, s2.specialisation_code as s2_specialisation_code, s2.position_code as s2_position_code, 
			
			d.account_number, d.Remarks, ap.date as application_date, ap.loan_purpose_id, ap.loan_type_id, 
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
			// echo $sql;
			$result = $this->db->query($sql);
			if(mysqli_num_rows($result) == 1)
			{
				$r = mysqli_fetch_assoc($result);
				
				$application1_account_number = $r['account_number'];
				$application1_date = showdate($r['application_date'], get_option('date_input_format' , '%d-%b-%Y'));
				$application1_loan_purpose_id = $r['loan_purpose_id'];
				$application1_loan_type_id = $r['loan_type_id'];
				
				$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$id'");
				$loan_has_principal_repayment = $this->db->get_first("SELECT IF(SUM(principal)>0, 1, 0) FROM repayments where disbursement_id = '$disbursement_id'");
				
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
				
				//(2016-03-29)Ryan: default values for mlcb required fields
				$default_ethnic_group_id = $this->db->get_first("Select id FROM ethnic_group WHERE `name` = 'Others' LIMIT 1");
				$default_specialisation_code = $this->db->get_first("Select code FROM specialisations WHERE `name` = 'Others' LIMIT 1");
				$default_position_code = $this->db->get_first("Select code FROM positions WHERE `name` = 'Others' LIMIT 1");
				$default_country_address_id = $this->db->get_first("Select id FROM countries WHERE `country` = 'Singapore' LIMIT 1");
				$default_property_ownership = $this->db->get_first("Select code FROM property_ownerships WHERE `name` = 'Does not own any property' LIMIT 1");
				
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
					$borrower1_pincode = $r['b1_pincode'];
					$borrower1_address1 = $r['b1_address1'];
					$borrower1_address2 = $r['b1_address2'];
					$borrower1_hand_phone = $r['b1_hand_phone'];
					$borrower1_home_phone = $r['b1_home_phone'];
					$borrower1_work_phone = $r['b1_work_phone'];
					$borrower1_sms_phone = $r['b1_sms_phone'];
					$borrower1_email = $r['b1_email'];
					$borrower1_company = $r['b1_company'];
					$borrower1_designation = $r['b1_designation'];
					$borrower1_nok_name = $r['b1_nok_name'];
					$borrower1_nok_contact = $r['b1_nok_contact'];
					$borrower1_nok_relation = $r['b1_nok_relation'];
					$borrower1_remarks = $r['b1_remarks'];
					$borrower1_marital_status = $r['b1_marital_status'];
					
					$borrower1_gender = (!in_array($r['b1_gender'], array('Male', 'Female')))? 'Male': $r['b1_gender'];
					$borrower1_ethnic_group_id = (!$r['b1_ethnic_group_id'])? $default_ethnic_group_id: $r['b1_ethnic_group_id'];
					$borrower1_specialisation_code = (!$r['b1_specialisation_code'])? $default_specialisation_code: $r['b1_specialisation_code'];
					$borrower1_position_code = (!$r['b1_position_code'])? $default_position_code: $r['b1_position_code'];
					$borrower1_country_address_id = (!$r['b1_country_address_id'])? $default_country_address_id: $r['b1_country_address_id'];
					$borrower1_property_ownership = (!$r['b1_property_ownership'])? $default_property_ownership: $r['b1_property_ownership'];
				}
				else
				{
					$corporate_borrower1_company_name = $r['bc_company_name'];
					$corporate_borrower1_incorporation_date = $r['bc_incorporation_date'];
					$corporate_borrower1_incorporation_number = $r['bc_incorporation_number'];
					$corporate_borrower1_incorporation_address = $r['bc_incorporation_address'];
					$corporate_borrower1_country_id = $r['bc_country_id'];
					$corporate_borrower1_contact_person = $r['bc_contact_person'];
					$corporate_borrower1_designation = $r['bc_designation'];
					$corporate_borrower1_uid = $r['bc_uid'];
					$corporate_borrower1_identification_type_id = $r['bc_identification_type_id'];
					
					$corporate_borrower1_hand_phone = $r['b1_hand_phone'];
					$corporate_borrower1_home_phone = $r['b1_home_phone'];
					$corporate_borrower1_work_phone = $r['b1_work_phone'];
					$corporate_borrower1_sms_phone = $r['b1_sms_phone'];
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
				$borrower2_pincode = $r['b2_pincode'];
				$borrower2_address1 = $r['b2_address1'];
				$borrower2_address2 = $r['b2_address2'];
				$borrower2_hand_phone = $r['b2_hand_phone'];
				$borrower2_home_phone = $r['b2_home_phone'];
				$borrower2_work_phone = $r['b2_work_phone'];
				$borrower2_sms_phone = $r['b2_sms_phone'];
				$borrower2_email = $r['b2_email'];
				$borrower2_company = $r['b2_company'];
				$borrower2_designation = $r['b2_designation'];
				$borrower2_nok_name = $r['b2_nok_name'];
				$borrower2_nok_contact = $r['b2_nok_contact'];
				$borrower2_nok_relation = $r['b2_nok_relation'];
				$borrower2_remarks = $r['b2_remarks'];
				$borrower2_marital_status = $r['b2_marital_status'];
				
				$borrower2_gender = (!in_array($r['b2_gender'], array('Male', 'Female')))? 'Male': $r['b2_gender'];
				$borrower2_ethnic_group_id = (!$r['b2_ethnic_group_id'])? $default_ethnic_group_id: $r['b2_ethnic_group_id'];
				$borrower2_specialisation_code = (!$r['b2_specialisation_code'])? $default_specialisation_code: $r['b2_specialisation_code'];
				$borrower2_position_code = (!$r['b2_position_code'])? $default_position_code: $r['b2_position_code'];
				$borrower2_country_address_id = (!$r['b2_country_address_id'])? $default_country_address_id: $r['b2_country_address_id'];
				$borrower2_property_ownership = (!$r['b2_property_ownership'])? $default_property_ownership: $r['b2_property_ownership'];
				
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
				$surety1_pincode = $r['s1_pincode'];
				$surety1_address1 = $r['s1_address1'];
				$surety1_address2 = $r['s1_address2'];
				$surety1_hand_phone = $r['s1_hand_phone'];
				$surety1_home_phone = $r['s1_home_phone'];
				$surety1_work_phone = $r['s1_work_phone'];
				$surety1_sms_phone = $r['s1_sms_phone'];
				$surety1_email = $r['b1_email'];
				$surety1_company = $r['s1_company'];
				$surety1_designation = $r['s1_designation'];
				$surety1_marital_status = $r['s1_marital_status'];
				
				$surety1_gender = (!in_array($r['s1_gender'], array('Male', 'Female')))? 'Male': $r['s1_gender'];
				$surety1_ethnic_group_id = (!$r['s1_ethnic_group_id'])? $default_ethnic_group_id: $r['s1_ethnic_group_id'];
				$surety1_specialisation_code = (!$r['s1_specialisation_code'])? $default_specialisation_code: $r['s1_specialisation_code'];
				$surety1_position_code = (!$r['s1_position_code'])? $default_position_code: $r['s1_position_code'];
				$surety1_country_address_id = (!$r['s1_country_address_id'])? $default_country_address_id: $r['s1_country_address_id'];
				$surety1_property_ownership = (!$r['s1_property_ownership'])? $default_property_ownership: $r['s1_property_ownership'];
				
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
				$surety2_pincode = $r['s2_pincode'];
				$surety2_address1 = $r['s2_address1'];
				$surety2_address2 = $r['s2_address2'];
				$surety2_hand_phone = $r['s2_hand_phone'];
				$surety2_home_phone = $r['s2_home_phone'];
				$surety2_work_phone = $r['s2_work_phone'];
				$surety2_sms_phone = $r['s2_sms_phone'];
				$surety2_email = $r['s2_email'];
				$surety2_company = $r['s2_company'];
				$surety2_designation = $r['s2_designation'];
				$surety2_marital_status = $r['s2_marital_status'];
				
				$surety2_gender = (!in_array($r['s2_gender'], array('Male', 'Female')))? 'Male': $r['s2_gender'];
				$surety2_ethnic_group_id = (!$r['s2_ethnic_group_id'])? $default_ethnic_group_id: $r['s2_ethnic_group_id'];
				$surety2_specialisation_code = (!$r['s2_specialisation_code'])? $default_specialisation_code: $r['s2_specialisation_code'];
				$surety2_position_code = (!$r['s2_position_code'])? $default_position_code: $r['s2_position_code'];
				$surety2_country_address_id = (!$r['s2_country_address_id'])? $default_country_address_id: $r['s2_country_address_id'];
				$surety2_property_ownership = (!$r['s2_property_ownership'])? $default_property_ownership: $r['s2_property_ownership'];
				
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
							(($controller == "disbursement") && $name == "bad_debt" || $name == "print" || $name == "bad_debt_reason" || $name == "eir" || $name == "irr" || $name == "Remarks" || $name == "legal_fee") || 
							(($controller == "loan_plan") && ($name == "name" || $name == "amount" || $name == "installments" || $name == "book_id" || $name == "payment_type_id" || $name == "first_payment_date" || $name == "payment_frequency_id" || $name == "legal_fee_percent"))
							)
							continue;
							
							//Determine colspan
							//$name == "book_id"
							$colspan = 2;
							if($name == "uid" || $name == "account_number" || $name == "loan_plan_id" || $name == "address1" || $name == "address2" || $name == "incorporation_address" || $name == "company_name" || $name == "email_deprecated" || $name == "_borrower_remarks" || ($controller == "surety" && $name == "street"))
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
	
	function process_view_data()
	{
		$default_position_code = $this->db->get_first("Select code FROM positions WHERE `name` = 'Others' LIMIT 1");
		
		/* (2017-01-03)Ryan: get All positions */
		$_positions = $this->db->get_rows("SELECT * FROM positions");
		$positions = array();
		foreach($_positions as $pos)
		{
			$positions[ $pos['code'] ] = $pos['name'];
		}
		
		foreach($this->rset as &$row)
		{
			if(get_option("show_branch_selection")){
				$branch_id = $this->db->get_first("Select branch_id FROM disbursements WHERE `id` = ".$row['did']);
					
					if($branch_id)
					{
						//print $row['did'].'<br>';
						$branch_color = $this->db->get_first("Select color FROM branch WHERE `id` = ".$branch_id);
						$row['account_number'] = "<span style='color:$branch_color'>".$row['account_number']."</span>";
						
					}
			}
			if(get_option("enable_qiannow_system")){
				$referral_id = $this->db->get_first("Select referral_id FROM disbursements WHERE `id` = ".$row['did']);
				if($referral_id)
				{
					//$branch_color = $this->db->get_first("Select color FROM referral WHERE `id` = ".$referral_id);
					//$row['account_number'] = "<span style='color:$branch_color'>".$row['account_number']."</span>";
				}
				$source_of_fund_id = $this->db->get_first("Select source_of_fund_id FROM disbursements WHERE `id` = ".$row['did']);
				if($source_of_fund_id)
				{
					//$branch_color = $this->db->get_first("Select color FROM source_of_fund WHERE `id` = ".$source_of_fund_id);
					//$row['account_number'] = "<span style='color:$branch_color'>".$row['account_number']."</span>";
				}
			}
			
			if($row['remarks'] == "Yes")
				$row['remarks'] = "<span href='#' class='show_remarks greentext' data-title='".htmlentities($row['remarks_text'], ENT_QUOTES)."'>Yes</span>";
			if($row['annual_income'] < 30000.00)
				$row['borrower'] = "<span class='low_income_symbol show_remarks' data-title='Annual Income < 30k'></span> ".$row['borrower'];
			if($row['surety'])
				$row['borrower'] = "<span class='surety_symbol show_remarks' data-title='Surety: {$row['surety']}({$row['surety_uid']})'></span> ".$row['borrower'];
			if($row['borrower_type_id'] == "2")
				$row['borrower'] = "<span style='color: #a00;'>".$row['borrower']."</span>";
			//$row['user_activity'] = "<i class='fa fa-pencil-square-o' style='font-size: 14px; line-height: 23px; color: #a00;'></span>";
			
			//$sql = "SELECT CONCAT(vu1.first_name, ' ', vu1.last_name) FROM vt_audit_log val LEFT JOIN vt_users vu1 ON val.user_id = vu1.id WHERE val.last_insert_id = '{$row['id']}' AND ((val.controller = 'application_june' AND val.method = 'giveloan'))";
			$sql = 
			"SELECT CONCAT(vu.first_name, ' ', vu.last_name) 
			FROM audit_report ar 
			LEFT JOIN vt_users vu ON ar.user_id = vu.id 
			WHERE 
				ar.application_id = '{$row['id']}' AND 
				(module = 'disbursement' AND action = 'add')";
			// echo $sql."<br />";
			//$row['creator'] = $this->db->get_first($sql);

			//override borrower details with loan-level-borrower-details if available
			$dcd = get_disbursement_contact_details($row['did']);
			if($dcd !== false)
			{
				$row['pincode'] = $dcd['b1']['pincode'] ? $dcd['b1']['pincode'] : $row['pincode'];
				$row['mailing_address'] = $dcd['b1']['address1'] ? $dcd['b1']['address1'] : $row['mailing_address'];
				$row['business_address'] = $dcd['b1']['address2'] ? $dcd['b1']['address2'] : $row['business_address'];
				
				$row['hand_phone'] = $dcd['b1']['hand_phone'] ? $dcd['b1']['hand_phone'] : $row['hand_phone'];
				$row['home_phone'] = $dcd['b1']['home_phone'] ? $dcd['b1']['home_phone'] : $row['home_phone'];
				$row['work_phone'] = $dcd['b1']['work_phone'] ? $dcd['b1']['work_phone'] : $row['work_phone'];
				$row['sms_phone'] = $dcd['b1']['sms_phone'] ? $dcd['b1']['sms_phone'] : $row['sms_phone'];
				$row['company'] = $dcd['b1']['company'] ? $dcd['b1']['company'] : $row['company'];
				$row['designation'] = $dcd['b1']['designation'] ? $dcd['b1']['designation'] : $row['designation'];
				
				$row['position_code'] = $dcd['b1']['position_code'] ? $dcd['b1']['position_code'] : ((!$row['position_code'])? $default_position_code: $row['position_code']);
				
				if($row['position_code'] != 'OTHERS') 
				{
					$row['designation'] = '';
					$row['position'] = $positions[ $row['position_code'] ];
				}
				else
				{
					$row['position'] = $positions[ $default_position_code ];
				}
			}

			$paystt_data = get_mlcb_paystt($row['did']);
			$row['late_days'] = $paystt_data['paystt'];
			
			if($row['mlcb_ref_no']) 
			{
				if($row['mlcb_ref_no']=="Failed")
					$params = "term={$row['mlcb_ref_id']}&submit=Search&fields[]=id&quick_search_type=exact&_search_type=quick";
				else
					$params = "term={$row['mlcb_ref_no']}&submit=Search&fields[]=dp_ref&quick_search_type=broad&_search_type=quick";
				
				$url = site_url("mlcb_log/search?$params");
				$row['mlcb_ref_no'] = "<a href='$url' class='simple'>{$row['mlcb_ref_no']}</a>";
			}
			
			if($row['mlcb_ref_notes'])
			{
				//remove last occurence of html comment that had been cut-off
				if(strpos($row['mlcb_ref_notes'], "Fatal error: Class 'SoapClient' not found") !== false)
				{
					$row['mlcb_ref_notes'] = "Fatal error: Class 'SoapClient' not found";
				}
				else
				{
					$left = strrpos($row['mlcb_ref_notes'], "<!--");
					$right = strrpos($row['mlcb_ref_notes'], "-->");
					if($left && $right && $right < $left)
					{
						$row['mlcb_ref_notes'] = substr_replace($row['mlcb_ref_notes'], '', $left);
					}
				}
			}
		}
		
		$this->__call('process_view_data');
	}
	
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
	
	function pdf_content_data($id)
	{
		$sql = "SELECT 
		
		b.name as b_name, b.dob as b_dob, b.uid as b_uid, b_c.name as b_nationality, b.dob as b_dob, d.borrower_annual_income as b_annual_income, DATE_FORMAT(FROM_DAYS(DATEDIFF(d.date, b.dob)), '%Y')+0 AS b_age, b.blk as b_blk, b.level as b_level, b.unit as b_unit, b.street as b_street, b.building as b_building, 
		b.email as b_email, b.address1 as b_address, b.work_phone as b_work_phone, b.home_phone as b_home_phone, b.hand_phone as b_hand_phone, b.pincode as b_pincode, 

		b2.name as b2_name, b2.dob as b2_dob, b2.uid as b2_uid, b2_c.name as b2_nationality, b2.dob as b2_dob, b2.annual_income as b2_annual_income, DATE_FORMAT(FROM_DAYS(DATEDIFF(d.date, b2.dob)), '%Y')+0 AS b2_age, b2.blk as b2_blk, b2.level as b2_level, b2.unit as b2_unit, b2.street as b2_street, b2.building as b2_building, 
		b2.email as b2_email, b2.address1 as b2_address, b2.work_phone as b2_work_phone, b2.home_phone as b2_home_phone, b2.hand_phone as b2_hand_phone, b2.pincode as b2_pincode, 

		s.name as s_name, s.dob as s_dob, s.uid as s_uid, s_c.name as s_nationality, s.dob as s_dob, s.annual_income as s_annual_income, DATE_FORMAT(FROM_DAYS(DATEDIFF(d.date, s.dob)), '%Y')+0 AS s_age, s.blk as s_blk, s.level as s_level, s.unit as s_unit, s.street as s_street, s.building as s_building, 
		s.email as s_email, s.address1 as s_address, s.work_phone as s_work_phone, s.home_phone as s_home_phone, s.hand_phone as s_hand_phone, s.pincode as s_pincode, 

		s2.name as s2_name, s2.dob as s2_dob, s2.uid as s2_uid, s2_c.name as s2_nationality, s2.dob as s2_dob, s2.annual_income as s2_annual_income, DATE_FORMAT(FROM_DAYS(DATEDIFF(d.date, s2.dob)), '%Y')+0 AS s2_age, s2.blk as s2_blk, s2.level as s2_level, s2.unit as s2_unit, s2.street as s2_street, s2.building as s2_building, 
		s2.email as s2_email, s2.address1 as s2_address, s2.work_phone as s2_work_phone, s2.home_phone as s2_home_phone, s2.hand_phone as s2_hand_phone, s2.pincode as s2_pincode, 

		s3.name as s3_name, s3.dob as s3_dob, s3.uid as s3_uid, s3_c.name as s3_nationality, s3.dob as s3_dob, s3.annual_income as s3_annual_income, DATE_FORMAT(FROM_DAYS(DATEDIFF(d.date, s3.dob)), '%Y')+0 AS s3_age, s3.blk as s3_blk, s3.level as s3_level, s3.unit as s3_unit, s3.street as s3_street, s3.building as s3_building, 
		s3.email as s3_email, s3.address1 as s3_address, s3.work_phone as s3_work_phone, s3.home_phone as s3_home_phone, s3.hand_phone as s3_hand_phone, s3.pincode as s3_pincode, 

		s4.name as s4_name, s4.dob as s4_dob, s4.uid as s4_uid, s4_c.name as s4_nationality, s4.dob as s4_dob, s4.annual_income as s4_annual_income, DATE_FORMAT(FROM_DAYS(DATEDIFF(d.date, s4.dob)), '%Y')+0 AS s4_age, s4.blk as s4_blk, s4.level as s4_level, s4.unit as s4_unit, s4.street as s4_street, s4.building as s4_building, 
		s4.email as s4_email, s4.address1 as s4_address, s4.work_phone as s4_work_phone, s4.home_phone as s4_home_phone, s4.hand_phone as s4_hand_phone, s4.pincode as s4_pincode, 

		b_it.name as b_identification, b2_it.name as b2_identification, s_it.name as s_identification, s2_it.name as s2_identification, s3_it.name as s3_identification, s4_it.name as s4_identification, 
		d.id as d_id, ap.id as ap_id, ap.account_number as ap_account_number, ap.date as ap_date, ap.amount as ap_amount, ap.loan_status_date as ap_status_date, d.security_details, 
		ls.name as ap_status, 
		lp.name as ap_purpose, 
		lt.name as ap_type, 
		bc.contact_person as b_contact_person, bc.incorporation_number, bc.incorporation_date, DATE_FORMAT(FROM_DAYS(DATEDIFF(d.date, bc.incorporation_date)), '%Y')+0 AS bc_age, bc.uid as bc_uid, d.date as d_date 
		
		FROM 
		applications ap 
		LEFT JOIN disbursements d ON ap.id = d.application_id 
		LEFT JOIN borrowers b ON ap.borrower_id=b.id 
		LEFT JOIN borrowers_corporate bc ON b.id = bc.borrower_id 
		LEFT JOIN borrowers s ON ap.new_surety_id=s.id 
		LEFT JOIN co_borrowers cb ON cb.application_id = ap.id 
		LEFT JOIN borrowers b2 ON cb.borrower_id = b2.id 
		LEFT JOIN co_sureties cs ON cs.application_id = ap.id 
		LEFT JOIN borrowers s2 ON cs.surety_id = s2.id 
		LEFT JOIN borrowers s3 ON ap.surety3_id = s3.id 
		LEFT JOIN borrowers s4 ON ap.surety4_id = s4.id 
		LEFT JOIN countries b_c ON b.country_id=b_c.id 
		LEFT JOIN countries s_c ON s.country_id=s_c.id 
		LEFT JOIN countries b2_c ON b2.country_id=b2_c.id 
		LEFT JOIN countries s2_c ON s2.country_id=s2_c.id 
		LEFT JOIN countries s3_c ON s3.country_id=s3_c.id 
		LEFT JOIN countries s4_c ON s4.country_id=s4_c.id 
		LEFT JOIN loan_purposes lp ON ap.loan_purpose_id=lp.id 
		LEFT JOIN loan_types lt ON ap.loan_type_id=lt.id  
		LEFT JOIN loan_statuses ls ON ap.loan_status_id=ls.id  
		LEFT JOIN identification_types b_it ON b.identification_type_id=b_it.id 
		LEFT JOIN identification_types b2_it ON b2.identification_type_id=b2_it.id 
		LEFT JOIN identification_types s_it ON s.identification_type_id=s_it.id 
		LEFT JOIN identification_types s2_it ON s2.identification_type_id=s2_it.id 
		LEFT JOIN identification_types s3_it ON s3.identification_type_id=s3_it.id 
		LEFT JOIN identification_types s4_it ON s4.identification_type_id=s4_it.id 
		
		WHERE ap.id = '$id'
		";
		//die($sql);
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			
			$data['d_date'] = $r['d_date'];
			$data['dcd'] = $dcd = get_disbursement_contact_details($r['d_id']);
			
			//Customer Details
			$data['b_name'] = $r['b_name'];
			$data['b_name'] = $dcd['b1']['name'] ? $dcd['b1']['name'] : $r['b_name'];
			
			$data['b_dob'] = $r['b_dob'];
			$data['b_dob'] = $r['incorporation_date'] ? $r['incorporation_date'] : $r['b_dob'];

			$data['b_uid'] = $r['incorporation_number'] ? $r['incorporation_number'] : $r['b_uid'];
			$data['b_uid_original'] = $r['b_uid'];

			$data['b_identification'] = $r['incorporation_number'] ? "" : $r['b_identification'];
			$data['b_email'] = $dcd['b1']['email'] ? $dcd['b1']['email'] : $r['b_email'];
			if(($r['b_blk'] || $r['b_level'] || $r['b_unit'] || $r['b_street'] || $r['b_building'] || $r['b_pincode']) && !$r['b_address'])
			{
				$data['b_address'] = "Blk: {$r['b_blk']}, Level: {$r['b_level']}, Unit: {$r['b_unit']}, Street: {$r['b_street']}, Building: {$r['b_building']}, Postal Code: {$r['b_pincode']}";
			}
			else
			{
				$data['b_address'] = $dcd['b1']['address1'] ? $dcd['b1']['address1'] : $r['b_address'];
			}
			$data['b_pincode'] = $dcd['b1']['pincode'] ? $dcd['b1']['pincode'] : $r['b_pincode'];
			$data['b_nationality'] = $r['b_nationality'];
			$data['b_dob'] = showdate($r['b_dob'], get_option('date_display_format' , '%d-%b-%Y'));
			$data['b_work_phone'] = $dcd['b1']['work_phone'] ? $dcd['b1']['work_phone'] : $r['b_work_phone'];
			$data['b_home_phone'] = $dcd['b1']['home_phone'] ? $dcd['b1']['home_phone'] : $r['b_home_phone'];
			$data['b_hand_phone'] = $dcd['b1']['hand_phone'] ? $dcd['b1']['hand_phone'] : $r['b_hand_phone'];
			$data['b_annual_income'] = $r['b_annual_income'] ? "$".$r['b_annual_income'] : "";
			$data['b_age'] = $r['b_age'];
			$data['b_contact_person'] = $r['b_contact_person'];
			//$b_sign_name = $b_contact_person ? $b_contact_person : $b_name;
			$data['b_sign_name'] = $r['b_name'];
			$data['b_sign_name'] = $dcd['b1']['name'] ? $dcd['b1']['name'] : $r['b_name'];
			
			$data['b_signature'] = get_signature("b1", "<br /><br /><hr /><br />");

			if($r['incorporation_number'])
			{
				$data['corporate_borrower_text'] = "* For a corporate loan, please attach the ACRA profile as a part of the loan application form.";
				
				/* Concat director names */
				if($r['b_contact_person']) $data['director_details'][] = $r['b_contact_person'];
				if($data['b_uid_original']) $data['director_details'][] = $data['b_uid_original'];
				$data['director_details'] = implode(' / ', $data['director_details']);
				
				$data['bc_uid'] = $r['bc_uid'];
				$data['b_dob'] = $r['incorporation_date'] ? $r['incorporation_date'] : $r['b_dob'];
				$r['b_dob']=$r['incorporation_date'];
				$data['b_age'] = $r['bc_age'];
				
				
			}

			//Customer2 Details
			$data['b2_name'] = $r['b2_name'];
			$data['b2_name'] = $dcd['b2']['name'] ? $dcd['b2']['name'] : $r['b2_name'];
			
			$data['b2_dob'] = $r['b2_dob'];
			$data['b2_uid'] = $r['incorporation_number'] ? $r['incorporation_number'] : $r['b2_uid'];
			$data['b2_uid_original'] = $r['b_uid'];

			$data['b2_identification'] = $r['incorporation_number'] ? "" : $r['b2_identification'];
			$data['b2_email'] = $dcd['b2']['email'] ? $dcd['b2']['email'] : $r['b2_email'];
			if(($r['b2_blk'] || $r['b2_level'] || $r['b2_unit'] || $r['b2_street'] || $r['b2_building'] || $r['b2_pincode']) && !$r['b2_address'])
			{
				$data['b2_address'] = "Blk: {$r['b2_blk']}, Level: {$r['b2_level']}, Unit: {$r['b2_unit']}, Street: {$r['b2_street']}, Building: {$r['b2_building']}, Postal Code: {$r['b2_pincode']}";
			}
			else
			{
				$data['b2_address'] = $dcd['b2']['address1'] ? $dcd['b2']['address1'] : $r['b2_address'];
			}
			$data['b2_pincode'] = $dcd['b2']['pincode'] ? $dcd['b2']['pincode'] : $r['b2_pincode'];
			$data['b2_nationality'] = $r['b2_nationality'];
			$data['b2_dob'] = showdate($r['b2_dob'], get_option('date_display_format' , '%d-%b-%Y'));
			$data['b2_work_phone'] = $dcd['b2']['work_phone'] ? $dcd['b2']['work_phone'] : $r['b2_work_phone'];
			$data['b2_home_phone'] = $dcd['b2']['home_phone'] ? $dcd['b2']['home_phone'] : $r['b2_home_phone'];
			$data['b2_hand_phone'] = $dcd['b2']['hand_phone'] ? $dcd['b2']['hand_phone'] : $r['b2_hand_phone'];
			$data['b2_annual_income'] = $r['b2_annual_income'] ? "$".$r['b2_annual_income'] : "";
			$data['b2_age'] = $r['b2_age'];
			$data['b2_contact_person'] = $r['b2_contact_person'];
			//$b2_sign_name = $b2_contact_person ? $b2_contact_person : $b2_name;
			$data['b2_sign_name'] = $b2_name;
			$data['s_signature'] = get_signature("s1", "<br /><br /><hr /><br />");

			//30032015 - decprecated - B2 details are not used for CB director
			// if($r['incorporation_number'])
			// {
			// 	$corporate_borrower_text = "* For a corporate loan, please attach the ACRA profile as a part of the loan application form.";
			// 	$director_details = "$b2_contact_person / $b2_uid_original";
			// }
			
			//Surety Details
			$data['s_name'] = $r['s_name'];
			$data['s_name'] = $dcd['s1']['name'] ? $dcd['s1']['name'] : $r['s_name'];
			
			$data['s_dob'] = $r['s_dob'];
			$data['s_uid'] = $r['s_uid'];
			$data['s_identification'] = $r['s_identification'];
			$data['s_email'] = $dcd['s1']['email'] ? $dcd['s1']['email'] : $r['s_email'];
			$data['s_address'] = $dcd['s1']['address1'] ? $dcd['s1']['address1'] : $r['s_address'];
			$data['s_nationality'] = $r['s_nationality'];
			$data['s_dob'] = showdate($r['s_dob'], get_option('date_display_format' , '%d-%b-%Y'));
			$data['s_work_phone'] = $dcd['s1']['work_phone'] ? $dcd['s1']['work_phone'] : $r['s_work_phone'];
			$data['s_home_phone'] = $dcd['s1']['home_phone'] ? $dcd['s1']['home_phone'] : $r['s_home_phone'];
			$data['s_hand_phone'] = $dcd['s1']['hand_phone'] ? $dcd['s1']['hand_phone'] : $r['s_hand_phone'];
			$data['s_annual_income'] = $r['s_annual_income'] ? "$".$r['s_annual_income'] : "";
			$data['s_age'] = $r['s_age'];
			$data['s_pincode'] = $dcd['s1']['pincode'] ? $dcd['s1']['pincode'] : $r['s_pincode'];

			//Surety 2 Details
			$data['s2_name'] = $r['s2_name'];
			$data['s2_name'] = $dcd['s2']['name'] ? $dcd['s2']['name'] : $r['s2_name'];
			
			$data['s2_dob'] = $r['s2_dob'];
			$data['s2_uid'] = $r['s2_uid'];
			$data['s2_identification'] = $r['s2_identification'];
			$data['s2_email'] = $dcd['s2']['email'] ? $dcd['s2']['email'] : $r['s2_email'];
			$data['s2_address'] = $dcd['s2']['address1'] ? $dcd['s2']['address1'] : $r['s2_address'];
			$data['s2_nationality'] = $r['s2_nationality'];
			$data['s2_dob'] = showdate($r['s2_dob'], get_option('date_display_format' , '%d-%b-%Y'));
			$data['s2_work_phone'] = $dcd['s2']['work_phone'] ? $dcd['s2']['work_phone'] : $r['s2_work_phone'];
			$data['s2_home_phone'] = $dcd['s2']['home_phone'] ? $dcd['s2']['home_phone'] : $r['s2_home_phone'];
			$data['s2_hand_phone'] = $dcd['s2']['hand_phone'] ? $dcd['s2']['hand_phone'] : $r['s2_hand_phone'];
			$data['s2_annual_income'] = $r['s2_annual_income'] ? "$".$r['s2_annual_income'] : "";
			$data['s2_age'] = $r['s2_age'];
			$data['s2_pincode'] = $dcd['s2']['pincode'] ? $dcd['s2']['pincode'] : $r['s2_pincode'];

			//Surety 3 Details
			$data['s3_name'] = $r['s3_name'];
			$data['s3_name'] = $dcd['s3']['name'] ? $dcd['s3']['name'] : $r['s3_name'];
			
			$data['s3_dob'] = $r['s3_dob'];
			$data['s3_uid'] = $r['s3_uid'];
			$data['s3_identification'] = $r['s3_identification'];
			$data['s3_email'] = $dcd['s3']['email'] ? $dcd['s3']['email'] : $r['s3_email'];
			$data['s3_address'] = $dcd['s3']['address1'] ? $dcd['s3']['address1'] : $r['s3_address'];
			$data['s3_nationality'] = $r['s3_nationality'];
			$data['s3_dob'] = showdate($r['s3_dob'], get_option('date_display_format' , '%d-%b-%Y'));
			$data['s3_work_phone'] = $dcd['s3']['work_phone'] ? $dcd['s3']['work_phone'] : $r['s3_work_phone'];
			$data['s3_home_phone'] = $dcd['s3']['home_phone'] ? $dcd['s3']['home_phone'] : $r['s3_home_phone'];
			$data['s3_hand_phone'] = $dcd['s3']['hand_phone'] ? $dcd['s3']['hand_phone'] : $r['s3_hand_phone'];
			$data['s3_annual_income'] = $r['s3_annual_income'] ? "$".$r['s3_annual_income'] : "";
			$data['s3_age'] = $r['s3_age'];
			$data['s3_pincode'] = $dcd['s3']['pincode'] ? $dcd['s3']['pincode'] : $r['s3_pincode'];

			//Surety 4 Details
			$data['s4_name'] = $r['s4_name'];
			$data['s4_name'] = $dcd['s4']['name'] ? $dcd['s4']['name'] : $r['s4_name'];
			
			$data['s4_dob'] = $r['s4_dob'];
			$data['s4_uid'] = $r['s4_uid'];
			$data['s4_identification'] = $r['s4_identification'];
			$data['s4_email'] = $dcd['s4']['email'] ? $dcd['s4']['email'] : $r['s4_email'];
			$data['s4_address'] = $dcd['s4']['address1'] ? $dcd['s4']['address1'] : $r['s4_address'];
			$data['s4_nationality'] = $r['s4_nationality'];
			$data['s4_dob'] = showdate($r['s4_dob'], get_option('date_display_format' , '%d-%b-%Y'));
			$data['s4_work_phone'] = $dcd['s4']['work_phone'] ? $dcd['s4']['work_phone'] : $r['s4_work_phone'];
			$data['s4_home_phone'] = $dcd['s4']['home_phone'] ? $dcd['s4']['home_phone'] : $r['s4_home_phone'];
			$data['s4_hand_phone'] = $dcd['s4']['hand_phone'] ? $dcd['s4']['hand_phone'] : $r['s4_hand_phone'];
			$data['s4_annual_income'] = $r['s4_annual_income'] ? "$".$r['s4_annual_income'] : "";
			$data['s4_age'] = $r['s4_age'];
			$data['s4_pincode'] = $dcd['s4']['pincode'] ? $dcd['s4']['pincode'] : $r['s4_pincode'];
			
			//Application Details
			$data['ap_id'] = $r['ap_id'];
			$data['account_number'] = $r['ap_account_number'];
			$data['ap_date'] = showdate($r['ap_date'], get_option('date_display_format' , '%d-%b-%Y'));
			$data['ap_amount'] = "$".$r['ap_amount'];
			$data['ap_purpose'] = $r['ap_purpose'];
			$data['ap_type'] = $r['ap_type'];
			$data['ap_status'] = $r['ap_status'];
			$data['ap_status_date'] = showdate($r['ap_status_date'], get_option('date_display_format' , '%d-%b-%Y'));

			$data['security_details'] = $r['security_details'];
			
			//Additional Customers
			if($r['b2_uid'])
				$data['ab_name'][] = $r['b2_name']."<br />".$r['b2_uid'];
			//Additional Sureties
			if($r['s2_uid'])
				$data['as_name'][] = $r['s2_name']."<br />".$r['s2_uid'];
			
			$data['an'] = count($ab_name) > count($as_name) ? count($ab_name) : count($as_name);
			
			$data['has_sureties'] = ($data['s_name'] || $data['s2_name'] || $data['s3_name'] || $data['s4_name'])? true: false;
		}
		
		if(get_option("enable_mlcb_integration")){
			//print "SELECT mlcb_application_id FROM disbursements WHERE id = '$id'";die();
			$mlcb_application_id = $this->db->get_first("SELECT mlcb_application_id FROM disbursements WHERE application_id = '$id'");
			$LonPro = $this->db->get_first("SELECT LonPro FROM applications WHERE id = '$id'");
			
			$month_1_income = $this->db->get_first("SELECT monthly_income FROM mlcb_applications WHERE id = '$mlcb_application_id'");
			$month_2_income = $this->db->get_first("SELECT IncMon2 FROM mlcb_applications WHERE id = '$mlcb_application_id'");
			$month_3_income = $this->db->get_first("SELECT IncMon3 FROM mlcb_applications WHERE id = '$mlcb_application_id'");
			$data['LonPro']=$LonPro;
			
			$data['month_1_income']=$month_1_income;
			$data['month_2_income']=$month_2_income;
			$data['month_3_income']=$month_3_income;
			
		}
		
		$this->load->helper("letter_head");
		
		$data['letter_head'] = letter_head();
		$result = $this->db->query("SELECT * FROM `options` WHERE name IN('contact_person', 'designation', 'service_phone', 'lender_name', 'registration_number', 'address1')");
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data[$r['name']] = $r['value'];
			}
		}

		return $data;
	}

	function pdf_content($id)
	{
		$data = $this->pdf_content_data($id);
		$html = $this->load->view("pdf/loan_application", $data, true);
		return $html;
	}

	function pdf_content_new($id)
	{
		$data = $this->pdf_content_data($id);
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$id'");
//print "<pre>"; print_r($data);die();
		$this->load->helper("letter_head");
		$data['contract_letter_head'] = contract_letter_head($account_number);

		$html = $this->load->view("pdf/loan_application_new", $data, true);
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
	
	
	function mlstatement($year, $quarter, $ignore_errors)
	{
		load_helper("voucher");
		$errors = array();

		//Opening date of the application
		$starting_date = get_option("opening_date");
		$data[0]['B5'] = $data[1]['B5'] = $data[2]['B5'] = $data[3]['B5'] = $data[4]['B5'] = $data[5]['B5'] = $data[6]['B5'] = $data[7]['B5'] = $data[8]['B5'] = $year;
		
		$quarter_dates = quarter_date_generator($year, $quarter);
		// variables extracted: 
		// $opening_date, $closing_date, $second_month_opening_date, $third_month_opening_date, $last_month, $quarter_text, $month_labels
		extract($quarter_dates);
		
		set_time_limit(0);
		ini_set('memory_limit','256M');

		
		$folder = "files/mlstatements/";
		//$template = "Moneylender_Statement_Template2_new.xls";
		$template = "mls_2014_10.xls";
		//$template = "mlstatement.xls";
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		
		// $cacheMethod = PHPExcel_CachedObjectStorageFactory::cache_to_phpTemp;
		// $cacheSettings = array( 'memoryCacheSize' => '8GB');
		// PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);
		
		$excel_readers = array('excel' => 'Excel5' , 'excel2003' => 'Excel2003XML' , 'excel2007' => 'Excel2007');
		$reader = PHPExcel_IOFactory::createReader($excel_readers['excel']);
		$reader->setReadDataOnly(true); //Removes all cell fomatting.
		$excel = $reader->load($folder.$template);
		$worksheet = $excel->getActiveSheet();
		$worksheets = $excel->getSheetNames();

		for($i = 20; $i <= 31; $i++)
			$data[8]["B$i"] = $data[8]["C$i"] = $data[8]["D$i"] = $data[8]["E$i"] = 0;

		for($i = 34; $i <= 46; $i++)
			$data[8]["B$i"] = $data[8]["C$i"] = $data[8]["D$i"] = $data[8]["E$i"] = 0;
		
		for($i=0; $i<count($worksheets); $i++)
		{
			//$data[$i]['B3'] = get_option('registration_number');
			$data[$i]['B3'] = get_option('reference_number');
			$data[$i]['B6'] = get_option('lender_name');
			$data[$i]['B7'] = get_option('blk');
			$data[$i]['B8'] = get_option('level');
			$data[$i]['B9'] = get_option('unit');
			$data[$i]['B10'] = get_option('postalcode');
			$data[$i]['B11'] = get_option('contact_person');
			$data[$i]['B12'] = get_option('designation');
			$data[$i]['B13'] = get_option('service_phone');
			$data[$i]['B14'] = date("d/m/Y");

			if($i <= 5)
			{
				$data[$i]['B15'] = "0";
				$data[$i]['B16'] = "0";
			}
		}
		$data[0]['B4'] = $data[3]['B4'] = $month_labels[0];
		$data[1]['B4'] = $data[4]['B4'] = $month_labels[1];
		$data[2]['B4'] = $data[5]['B4'] = $month_labels[2];
		
		//Loan data
		$sql = "SELECT d.account_number, d.id as disbursement_id, d.date as date, b.name as borrower, b.borrower_type_id, b.uid, it.name as identification_type, it.id as identification_type_id, c.name as nationality, b.address1 as unformatted_address, borrower_annual_income as annual_income, d.amount, lt.name as loan_type, interest_rate, interest_frequency_id, d.eir, d.interest_rate, date_format(d.date, '%M') as month, date_format(d.date, '%Y') as year, lp.ml_name as purpose, lp.name as mlcb_purpose, lp.id as lp_id, bc.incorporation_number, 
		b.blk, b.level, b.unit, b.street, b.building, b.pincode, 
		b.country_id, b.borrower_type_id, ap.loan_type_id 
		
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN loan_purposes lp ON ap.loan_purpose_id = lp.id 
		LEFT JOIN borrowers b ON ap.borrower_id=b.id 
		LEFT JOIN borrowers_corporate bc ON b.id = bc.borrower_id 
		LEFT JOIN identification_types it ON b.identification_type_id = it.id 
		LEFT JOIN countries c ON b.country_id = c.id 
		LEFT JOIN loan_types lt ON ap.loan_type_id=lt.id 
		
		WHERE d.date BETWEEN '$opening_date' AND '$closing_date' AND ap.deleted = 0 
		ORDER BY date ASC, d.id ASC
		";
		//die($sql);
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
			$c = 19;
			$sum = 0;
			while($r = mysqli_fetch_assoc($query))
			{
				$r['unit'] = preg_replace("/[^0-9]/", "", $r['unit'] );
				$r['unit']=str_replace('-','',$r['unit']);
				$r['unit']=str_replace('#','',$r['unit']);
				
				$r['unit']=substr($r['unit'], -5);
				$r['street']=substr($r['street'], 0, 30);
				
				$r['blk']=str_replace('-','',$r['blk']);
				$r['blk']=str_replace('#','',$r['blk']);
				
				if(strtotime($r['date']) < strtotime('2018-11-30')){
					$r['purpose'] = $this->db->get_first("SELECT name FROM loan_purposes_old WHERE id = '".$r['lp_id']."'");
				}
				//get historical address
				$dcd = get_disbursement_contact_details($r['disbursement_id']);

				if($month != $r['month'] && $month)
				{
					$data[$i]['B15'] = $c-19;
					$data[$i]['B16'] = number_format($sum, 2, '.', '');
					$c = 19;
					$sum = 0;
				}
				
				if($r['month'] == "January" || $r['month'] == "April" || $r['month'] == "July" || $r['month'] == "October") $i = 0;
				else if($r['month'] == "February" || $r['month'] == "May" || $r['month'] == "August" || $r['month'] == "November") $i = 1;
				else if($r['month'] == "March" || $r['month'] == "June" || $r['month'] == "September" || $r['month'] == "December") $i = 2;
				
				//$data[$i]["A".$c] = $c-18;
				$data[$i]["B".$c] = $r['account_number'];
				$data[$i]["C".$c] = showdate($r['date'], '%d/%m/%Y');
				$data[$i]["D".$c] = $r['borrower'];
				$data[$i]["E".$c] = $r['borrower_type_id'] == "2" ? "Others":$r['identification_type'];
				
				if($r['borrower_type_id'] != "2") $data[$i]["F".$c] = strtoupper($r['uid']);
				else $data[$i]["F".$c] = strtoupper($r['incorporation_number']);
				
				if($r['borrower_type_id'] != "2") $data[$i]["G".$c] = $r['nationality'];
				else $data[$i]["G".$c] = "Non-S'pore Citizen";
				
				$data[$i]["H".$c] = $r['blk'];
				$data[$i]["I".$c] = $r['level'];
				
				if(strtotime($r['date']) >= strtotime('2018-11-30')){
				//$data[$i]["J".$c] = $r['unit'];
				}else{
					//$data[$i]["J".$c] = '';
				}
				$data[$i]["J".$c] = $r['unit'];
				
				$data[$i]["K".$c] = $r['street'];
				$data[$i]["L".$c] = trim($r['building'])=='-'?'':$r['building'];
				$data[$i]["M".$c] = $dcd['b1']['pincode'] ? $dcd['b1']['pincode'] : $r['pincode'];
				
				if(strlen($r['pincode']) != 6)
					$data[$i]["N".$c] = $dcd['b1']['address1'] ? $dcd['b1']['address1'] : $r['unformatted_address'];

				$data[$i]["O".$c] = number_format($r['annual_income'], 2, '.', '');
				
				
				if(strtotime($r['date']) >= strtotime('2018-11-30') && $r['purpose'] == "Others"){
					$mlcb_purpose=explode("-",$r['mlcb_purpose']);
					$mlcb_purpose=trim($mlcb_purpose[0]);
					$r['other_purpose']=$mlcb_purpose;
				}
				
				if($r['purpose'] == "Personal")
				{
					$data[$i]["P".$c] = "Others";
					$data[$i]["Q".$c] = "Personal";
				}
				else
				{
					$data[$i]["P".$c] = $r['purpose'];
					$data[$i]["Q".$c] = $r['other_purpose'];
				}

				
				$data[$i]["R".$c] = number_format($r['amount'], 2, '.', '');
				$data[$i]["S".$c] = $r['loan_type'];
				//if(!$data[$i]['B5']) $data[$i]['B5'] = $r['year'];
				
				$interest_rate = $r['interest_rate'];
				$interest_frequency_id = $r['interest_frequency_id'];
				if(strtotime($r['date']) >= strtotime('2012-06-01') && strtotime($r['date']) <= strtotime('2015-09-30'))
				{
					$data[$i]["T".$c] = $r['eir'];
				}
				else
				{
					if($interest_frequency_id == 1) $interest_rate = $interest_rate*365;
					if($interest_frequency_id == 2) $interest_rate = $interest_rate*52;
					if($interest_frequency_id == 3) $interest_rate = $interest_rate*26;
					if($interest_frequency_id == 4) $interest_rate = $interest_rate*12;
					if($interest_frequency_id == 5) $interest_rate = $interest_rate*1;
					$data[$i]["T".$c] = number_format($interest_rate, 2, '.', '');
				}
				
				$month = $r['month'];
				$sum += $r['amount'];


				//error reporting
				if($r['eir'] <= 0 && $r['interest_rate'] > 0 && strtotime($r['date']) <= strtotime('2015-09-30') )
					$errors[] = "EIR missing for account {$data[$i]["B".$c]} dated {$data[$i]["C".$c]}";
				if($data[$i]["E".$c] == "")
					$errors[] = "ID Type missing for account {$data[$i]["B".$c]} dated {$data[$i]["C".$c]}";
				if($r['country_id'] == "2" && $r['borrower_type_id'] == "1")
					$errors[] = "Nationality for account {$data[$i]["B".$c]} for customer {$r['borrower']} dated {$data[$i]["C".$c]} is {$r['nationality']} which is not allowed.";
				if($r['identification_type'] == "Passport No.")
					$errors[] = "ID Type for Account {$data[$i]["B".$c]} for customer {$r['borrower']} dated {$data[$i]["C".$c]} is {$r['identification_type']} which is not allowed. Change it to 'Others'";

				if($r['identification_type'] == "Singapore NRIC No" && $r['nationality'] != "Singapore Citizen" && $r['borrower_type_id'] != '2')
					$errors[] = "ID Type for Account {$data[$i]["B".$c]} for customer {$r['borrower']} dated {$data[$i]["C".$c]} is {$r['identification_type']} which is not matching with nationality {$r['nationality']}.";
				if(strtoupper(substr($r['uid'], 0, 1)) == "S" AND $r['identification_type_id'] != '1' AND $r['identification_type_id'] != '2' && $r['borrower_type_id'] != '2')
					$errors[] = "Weird ID type: Account {$data[$i]["B".$c]} for customer {$r['borrower']} dated {$data[$i]["C".$c]} is {$r['identification_type']} which is not matching with the UID pattern {$r['uid']}.";
				if(strtoupper(substr($r['uid'], 0, 1)) != "S" AND strtoupper(substr($r['uid'], 0, 1)) != "T" AND ($r['identification_type_id'] == '1' OR $r['identification_type_id'] == '2') && $r['borrower_type_id'] != '2')
					$errors[] = "Weird ID type: Account {$data[$i]["B".$c]} for customer {$r['borrower']} dated {$data[$i]["C".$c]} is {$r['identification_type']} which is not matching with the UID pattern {$r['uid']}.";

				if(strtotime($r['date']) < strtotime('2018-11-30')){		
					//borrower filters
					if($r['loan_type_id'] != "1" && $r['annual_income'] < 20000.00 && $r['amount'] > 3000.00 && $r['borrower_type_id'] == "1" && ($r['country_id'] == "1" || $r['country_id'] == "2"))
						$errors[] = "Customer filter error: {$r['account_number']} - Customer income is {$r['annual_income']} and loan amount is {$r['amount']}. Customer with income less than 20k cannot be loaned more than 3k.";
					// if($r['loan_type_id'] != "1" && $r['annual_income'] < 20000.00 && $r['eir'] > 20.00 && $r['borrower_type_id'] == "1" && ($r['country_id'] == "1" || $r['country_id'] == "2" || true))
					// 	$errors[] = "Customer filter error: {$r['account_number']} - Customer income is {$r['annual_income']} and EIR is {$r['eir']}. Customer with income less than 20k cannot be loaned @ an EIR > 20%";
					if($r['loan_type_id'] != "1" && $r['annual_income'] >= 20000.00 && $r['annual_income'] < 30000.00 && $r['amount'] > $r['annual_income']/12*2 && $r['borrower_type_id'] == "1" && ($r['country_id'] == "1" || $r['country_id'] == "2"))
						$errors[] = "Customer filter error -  {$r['account_number']} - Customer income is {$r['annual_income']} and loan amount is {$r['amount']}. Customer with income between 20k-30k cannot be loaned more than 2X monthly income.";
					// if($r['loan_type_id'] != "1" && $r['annual_income'] >= 20000.00 && $r['annual_income'] < 30000.00 && $r['eir'] > 20.00 && $r['borrower_type_id'] == "1" && ($r['country_id'] == "1" || $r['country_id'] == "2" || true))
					// 	$errors[] = "Customer filter error: {$r['account_number']} - Customer income is {$r['annual_income']} and EIR is {$r['eir']}. Customer with income between 20k-30k cannot be loaned @ an EIR > 20%";
					if($r['loan_type_id'] != "1" && $r['annual_income'] >= 30000.00 && $r['annual_income'] < 120000.00 && $r['amount'] > $r['annual_income']/12*4 && $r['borrower_type_id'] == "1" && ($r['country_id'] == "1" || $r['country_id'] == "2"))
						$errors[] = "Customer filter error -  {$r['account_number']} - Customer income is {$r['annual_income']} and loan amount is {$r['amount']}. Customer with income between 30k-120k cannot be loaned more than 4X monthly income.";
				}
				

				$c++;
			}
			$data[$i]['B15'] = $c-19;
			$data[$i]['B16'] = number_format($sum, 2, '.', '');
		}
		
		//Repayment data
		$sql = "
		SELECT CONCAT(date_format(r.date, '%c')%3, '_', lt.name) as catcher, SUM(principal) as principal, SUM(interest+late_interest) as interest 
		FROM repayments r 
		LEFT JOIN applications ap ON ap.id = r.application_id 
		LEFT JOIN loan_types lt ON ap.loan_type_id = lt.id 
		LEFT JOIN books b ON r.book_id=b.id
		
		WHERE 
		r.date BETWEEN '$opening_date' AND '$closing_date' 
		AND cheque_dishonour != '1' 
		AND b.name NOT IN ('Goodwill Book', 'Bad Debt Book') 
		AND r.deleted = 0 
		
		group by date_format(r.date, '%M'), lt.name ORDER BY r.date";
		//die($sql);
		$query = $this->db->query($sql) or die($sql);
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
		
		#Bad Debt and Goodwill repayments
		//Repayment data
		$sql = "
		SELECT CONCAT(date_format(r.date, '%c')%3, '_', REPLACE(b.name, ' ', '_'), '_', lt.name) as catcher, SUM(principal) as principal, SUM(interest+late_interest) as interest 
		FROM repayments r 
		LEFT JOIN applications ap ON ap.id = r.application_id 
		LEFT JOIN loan_types lt ON ap.loan_type_id = lt.id 
		LEFT JOIN books b ON r.book_id=b.id 
		
		WHERE 
		r.date BETWEEN '$opening_date' AND '$closing_date' 
		AND cheque_dishonour != '1' 
		AND b.name IN ('Goodwill Book', 'Bad Debt Book') 
		AND r.deleted = 0 
		
		group by date_format(r.date, '%M'), b.name ORDER BY r.date";
		//die($sql);
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$principal[$r['catcher']] = $r['principal'];
				$interest[$r['catcher']] = $r['interest'];
			}
			$_1_Bad_Debt_Book_Unsecured = floatval($principal['1_Bad_Debt_Book_Unsecured']);
			$_2_Bad_Debt_Book_Unsecured = floatval($principal['2_Bad_Debt_Book_Unsecured']);
			$_0_Bad_Debt_Book_Unsecured = floatval($principal['0_Bad_Debt_Book_Unsecured']);
			$_1_Bad_Debt_Book_Secured = floatval($principal['1_Bad_Debt_Book_Secured']);
			$_2_Bad_Debt_Book_Secured = floatval($principal['2_Bad_Debt_Book_Secured']);
			$_0_Bad_Debt_Book_Secured = floatval($principal['0_Bad_Debt_Book_Secured']);
			$_1_Goodwill_Book_Unsecured = floatval($principal['1_Goodwill_Book_Unsecured']);
			$_2_Goodwill_Book_Unsecured = floatval($principal['2_Goodwill_Book_Unsecured']);
			$_0_Goodwill_Book_Unsecured = floatval($principal['0_Goodwill_Book_Unsecured']);
			$_1_Goodwill_Book_Secured = floatval($principal['1_Goodwill_Book_Secured']);
			$_2_Goodwill_Book_Secured = floatval($principal['2_Goodwill_Book_Secured']);
			$_0_Goodwill_Book_Secured = floatval($principal['0_Goodwill_Book_Secured']);
			// $data[7]['B36'] = $_1_Bad_Debt_Book_Unsecured+$_1_Bad_Debt_Book_Secured;
			// $data[7]['C36'] = $_2_Bad_Debt_Book_Unsecured+$_2_Bad_Debt_Book_Secured;
			// $data[7]['D36'] = $_0_Bad_Debt_Book_Unsecured+$_0_Bad_Debt_Book_Secured;
			// $data[7]['B37'] = $_1_Goodwill_Book_Unsecured+$_1_Goodwill_Book_Secured;
			// $data[7]['C37'] = $_2_Goodwill_Book_Unsecured+$_2_Goodwill_Book_Secured;
			// $data[7]['D37'] = $_0_Goodwill_Book_Unsecured+$_0_Goodwill_Book_Secured;
		}
		
		#Disbursement data
		$sql = "
		SELECT CONCAT(date_format(d.date, '%c')%3, '_', lt.name) as catcher, SUM(d.amount) as amount
		FROM disbursements d 
		LEFT JOIN applications ap ON ap.id = d.application_id
		LEFT JOIN loan_types lt ON ap.loan_type_id = lt.id 
		
		WHERE 
		d.date BETWEEN '$opening_date' AND '$closing_date' AND ap.deleted = 0 
		
		group by date_format(d.date, '%M'), lt.name ORDER BY d.date";
		//die($sql);
		$query = $this->db->query($sql) or die($sql);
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
		$result = $this->db->query("SELECT ap.loan_type_id, SUM(d.amount) as amount FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.date < '$opening_date' AND ap.deleted = 0 GROUP BY ap.loan_type_id");
		//echo "SELECT ap.loan_type_id, SUM(d.amount) as amount FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.date < '$opening_date' GROUP BY ap.loan_type_id<br /><br /><br />";
		while($r = mysqli_fetch_assoc($result))
		{
			if($r['loan_type_id'] == "1") $secured_opening_loan_balance = $r['amount'];
			else $unsecured_opening_loan_balance = $r['amount'];
		}
		//fixes for ot credit
		//$result = $this->db->query("SELECT ap.loan_type_id, SUM(r.principal) as principal FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id LEFT JOIN books b ON r.book_id=b.id WHERE  b.name NOT IN ('Goodwill Book', 'Bad Debt Book') and r.date < '$opening_date' AND cheque_dishonour != '1' AND r.deleted = 0 AND ap.deleted = 0 GROUP BY ap.loan_type_id");
		
		$result = $this->db->query("SELECT ap.loan_type_id, SUM(r.principal) as principal FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date < '$opening_date' AND cheque_dishonour != '1' AND r.deleted = 0 AND ap.deleted = 0 GROUP BY ap.loan_type_id");
		
		//echo "SELECT ap.loan_type_id, SUM(r.principal) as principal FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date < '$opening_date' AND cheque_dishonour != '1' GROUP BY ap.loan_type_id";
		//die();
		while($r = mysqli_fetch_assoc($result))
		{
			if($r['loan_type_id'] == "1") $secured_opening_repayment_balance = $r['principal'];
			else $unsecured_opening_repayment_balance = $r['principal'];
		}
		$data[7]['B20'] = $data[7]['E20'] = $secured_opening_loan_balance = $secured_opening_loan_balance - $secured_opening_repayment_balance;
		$data[7]['B21'] = $data[7]['E21'] = $unsecured_opening_loan_balance = $unsecured_opening_loan_balance - $unsecured_opening_repayment_balance;
		$data[7]['B22'] = $data[7]['E22'] = $data[7]['B20'] + $data[7]['B21'];
		
		
		//Opening Cash/Bank Balance for the time period
		$starting_bank_balance = $this->db->get_first("SELECT SUM(opening_balance) FROM books WHERE Bank='1' AND type='bank'");
		$starting_cash_balance = $this->db->get_first("SELECT SUM(opening_balance) FROM books WHERE Bank='1' AND type='cash'");
		
		#Pre-time txns
		$cash_receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date < '$opening_date' AND date >= '$starting_date' AND b.type = 'cash' AND Bank='1' AND cheque_dishonour != '1' AND v.deleted = 0");
		$bank_receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date < '$opening_date' AND date >= '$starting_date' AND b.type = 'bank' AND Bank='1' AND cheque_dishonour != '1' AND v.deleted = 0");
		$cash_payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date < '$opening_date' AND date >= '$starting_date' AND b.type = 'cash' AND Bank='1' AND cheque_dishonour != '1' AND v.deleted = 0");
		$bank_payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date < '$opening_date' AND date >= '$starting_date' AND b.type = 'bank' AND Bank='1' AND cheque_dishonour != '1' AND v.deleted = 0");
		//die();
		
		#1st month txns
		$fm_cash_receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date >= '$opening_date' AND date < '$second_month_opening_date' AND b.type = 'cash' AND Bank='1' AND cheque_dishonour != '1' AND v.deleted = 0");
		//die("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date >= '$opening_date' AND date < '$second_month_opening_date' AND b.type = 'cash' AND Bank='1' AND cheque_dishonour != '1'");
		$fm_bank_receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date >= '$opening_date' AND date < '$second_month_opening_date' AND b.type = 'bank' AND Bank='1' AND cheque_dishonour != '1' AND v.deleted = 0");
		//die("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date >= '$opening_date' AND date < '$second_month_opening_date' AND b.type = 'bank' AND Bank='1' AND cheque_dishonour != '1'");
		$fm_cash_payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date >= '$opening_date' AND date < '$second_month_opening_date' AND b.type = 'cash' AND Bank='1' AND cheque_dishonour != '1' AND v.deleted = 0");
		$fm_bank_payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date >= '$opening_date' AND date < '$second_month_opening_date' AND b.type = 'bank' AND Bank='1' AND cheque_dishonour != '1' AND v.deleted = 0");
		//die("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date >= '$opening_date' AND date < '$second_month_opening_date' AND b.type = 'bank' AND Bank='1' AND cheque_dishonour != '1'");
		//die("FM CR: $fm_cash_receipts, FM BR: $fm_bank_receipts, FM CP: $fm_cash_payments, FM BP: $fm_bank_payments");
		
		#2st month txns
		$sm_cash_receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date >= '$second_month_opening_date' AND date < '$third_month_opening_date' AND b.type = 'cash' AND Bank='1' AND cheque_dishonour != '1' AND v.deleted = 0");
		$sm_bank_receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date >= '$second_month_opening_date' AND date < '$third_month_opening_date' AND b.type = 'bank' AND Bank='1' AND cheque_dishonour != '1' AND v.deleted = 0");
		$sm_cash_payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date >= '$second_month_opening_date' AND date < '$third_month_opening_date' AND b.type = 'cash' AND Bank='1' AND cheque_dishonour != '1' AND v.deleted = 0");
		$sm_bank_payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date >= '$second_month_opening_date' AND date < '$third_month_opening_date' AND b.type = 'bank' AND Bank='1' AND cheque_dishonour != '1' AND v.deleted = 0");
		//die();
		
		#3rd month txns
		$tm_cash_receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date >= '$third_month_opening_date' AND date <= '$closing_date' AND b.type = 'cash' AND Bank='1' AND cheque_dishonour != '1' AND v.deleted = 0");
		$tm_bank_receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date >= '$third_month_opening_date' AND date <= '$closing_date' AND b.type = 'bank' AND Bank='1' AND cheque_dishonour != '1' AND v.deleted = 0");
		$tm_cash_payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date >= '$third_month_opening_date' AND date <= '$closing_date' AND b.type = 'cash' AND Bank='1' AND cheque_dishonour != '1' AND v.deleted = 0");
		$tm_bank_payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id LEFT JOIN books b ON b.id = v.book_id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date >= '$third_month_opening_date' AND date <= '$closing_date' AND b.type = 'bank' AND Bank='1' AND cheque_dishonour != '1' AND v.deleted = 0");
		
		#Opening balances
		$opening_cash_balance = round($starting_cash_balance + $cash_receipts - $cash_payments, 2);
		$opening_bank_balance = round($starting_bank_balance + $bank_receipts - $bank_payments, 2);
		
		$sm_opening_cash_balance = round($opening_cash_balance + $fm_cash_receipts - $fm_cash_payments, 2);
		$sm_opening_bank_balance = round($opening_bank_balance + $fm_bank_receipts - $fm_bank_payments, 2);
		//die($opening_bank_balance." + ".$fm_bank_receipts." - ".$fm_bank_payments);
		
		$tm_opening_cash_balance = round($sm_opening_cash_balance + $sm_cash_receipts - $sm_cash_payments, 2);
		$tm_opening_bank_balance = round($sm_opening_bank_balance + $sm_bank_receipts - $sm_bank_payments, 2);
		// echo $sm_opening_cash_balance." + ".$sm_cash_receipts." - ".$sm_cash_payments."<br />";
		// echo $sm_opening_bank_balance." + ".$sm_bank_receipts." - ".$sm_bank_payments;
		// die();
		
		$tm_closing_cash_balance = round($tm_opening_cash_balance + $tm_cash_receipts - $tm_cash_payments, 2);
		$tm_closing_bank_balance = round($tm_opening_bank_balance + $tm_bank_receipts - $tm_bank_payments, 2);
		
		//die($opening_cash_balance." -- ".$opening_bank_balance);
		
		//Other receipts and Other Payments information
		$sql = "
		SELECT date_format(date, '%c')%3 as catcher, sum(amount) as other_payments 
		FROM vouchers 
		WHERE transaction_type='P' AND date BETWEEN '$opening_date' AND '$closing_date' AND pay_type = 'O' AND parent_voucher_id = '0' AND (account_number = '' OR account_number = '0') AND entry_mode != 'T' AND entry_mode != 'A' AND ledger_id NOT IN (SELECT id FROM ledgers WHERE name IN('Bad Debt Expense', 'Goodwill Expense')) AND deleted = 0
		GROUP BY date_format(date, '%M') 
		ORDER BY date
		";
		//die($sql);
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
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
		WHERE transaction_type='R' AND date BETWEEN '$opening_date' AND '$closing_date' AND pay_type = 'O' AND entry_mode != 'T' AND entry_mode != 'A' AND deleted = 0
		GROUP BY date_format(date, '%M') 
		ORDER BY date
		";
		//die($sql);
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$other_receipts[$r['catcher']] = $r['other_receipts'];
			}
		}
		//var_dump($other_receipts);
		#Permit fees for adding in other receipts to get accurate cash positions
		$sql = "
		SELECT date_format(date, '%c')%3 as catcher, sum(permit_fee) as other_receipts_permit
		FROM repayments 
		WHERE date BETWEEN '$opening_date' AND '$closing_date' AND deleted = 0 
		GROUP BY date_format(date, '%M') 
		ORDER BY date
		";
		//die($sql);
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$other_receipts_permit[$r['catcher']] = $r['other_receipts_permit'];
			}
		}
		//var_dump($other_receipts_permit);
		//die();
		#Capital transactions for Money Lender statement - last sheet
		#Capital added
		$sql = "SELECT date_format(date, '%c')%3 as catcher, SUM(amount) as capital FROM vouchers WHERE ledger_id IN(SELECT id FROM ledgers WHERE name LIKE '%capital%') AND transaction_type = 'R' AND date BETWEEN '$opening_date' AND '$closing_date' AND deleted = 0 GROUP BY date_format(date, '%M')";
		//die($sql);
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$capital_added[$r['catcher']] = $r['capital'];
			}
		}
		
		$data[8]['B20'] = number_format($capital_added[1], 2, '.', '');
		$data[8]['C20'] = number_format($capital_added[2], 2, '.', '');
		$data[8]['D20'] = number_format($capital_added[0], 2, '.', '');
		$total_capital_added = $capital_added[1] + $capital_added[2] + $capital_added[0];
		$data[8]['E20'] = number_format($total_capital_added, 2, '.', '');
		
		#Capital withdrawn
		$sql = "SELECT date_format(date, '%c')%3 as catcher, SUM(amount) as capital FROM vouchers WHERE ledger_id IN(SELECT id FROM ledgers WHERE name LIKE '%capital%') AND transaction_type = 'P' AND date BETWEEN '$opening_date' AND '$closing_date' AND deleted = 0 GROUP BY date_format(date, '%M')";
		//die($sql);
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$capital_withdrawn[$r['catcher']] = $r['capital'];
			}
		}
		$data[8]['B34'] = number_format($capital_withdrawn[1], 2, '.', '');
		$data[8]['C34'] = number_format($capital_withdrawn[2], 2, '.', '');
		$data[8]['D34'] = number_format($capital_withdrawn[0], 2, '.', '');
		$total_capital_withdrawn = $capital_withdrawn[1] + $capital_withdrawn[2] + $capital_withdrawn[0];
		$data[8]['E34'] = number_format($total_capital_withdrawn, 2, '.', '');
		//print_r($capital_withdrawn);
		//die(var_dump($total_capital_withdrawn));
		
		#Bank Charges
		$sql = "SELECT date_format(date, '%c')%3 as catcher, SUM(amount) as bank_charges FROM vouchers WHERE ledger_id = (SELECT id FROM ledgers WHERE name = 'Bank Charges') AND transaction_type = 'P' AND date BETWEEN '$opening_date' AND '$closing_date' AND deleted = 0 GROUP BY date_format(date, '%M')";
		$result = $this->db->query($sql) or die($sql);
		//die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$bank_charges[$r['catcher']] = $r['bank_charges'];
			}
		}
		$data[8]['B36'] = number_format($bank_charges[1], 2, '.', '');
		$data[8]['C36'] = number_format($bank_charges[2], 2, '.', '');
		$data[8]['D36'] = number_format($bank_charges[0], 2, '.', '');
		$total_bank_charges = $bank_charges[1] + $bank_charges[2] + $bank_charges[0];
		$data[8]['E36'] = number_format($total_bank_charges, 2, '.', '');
		
		#OTHER RECEIPTS breakdown
		$sql = "SELECT 
		date_format(date, '%c')%3 as catcher, 'Other Receipts' as ledger, sum(amount) as other_receipts 

		FROM vouchers v 
		LEFT JOIN ledgers l ON v.ledger_id = l.id 

		WHERE 
		transaction_type='R' AND 
		date BETWEEN '$opening_date' AND '$closing_date' AND 
		parent_voucher_id = '0' AND 
		(account_number = '' OR account_number = '0') AND 
		entry_mode != 'T' AND entry_mode != 'A' AND 
		l.name NOT LIKE '%Capital%' AND v.deleted = 0 

		GROUP BY date_format(date, '%M'), ledger

		ORDER BY date";
		//die($sql);
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			$ledgers = array();
			while($r = mysqli_fetch_assoc($result))
			{
				$ledgers[] = $r['ledger'];
				$other_receipts_breakdown[$r['ledger']][$r['catcher']] = $r['other_receipts'];
			}
		}
		$ledgers[] = "permitfees";
		$other_receipts_breakdown['permitfees'][1] = $other_receipts_permit[1];
		$other_receipts_breakdown['permitfees'][2] = $other_receipts_permit[2];
		$other_receipts_breakdown['permitfees'][0] = $other_receipts_permit[0];
		
		$ledgers = array_values(array_unique($ledgers));
		//die(var_dump($other_receipts_breakdown));
		$index1_total = $index2_total = $index3_total = $index4_total = 0;
		foreach($ledgers as $k=>$l)
		{
			$index0 = "A" . ($k+22);
				$data[8][$index0] = $l;

			$index1 = "B" . ($k+22);
			$index2 = "C" . ($k+22);
			$index3 = "D" . ($k+22);
			$index4 = "E" . ($k+22);
			if($other_receipts_breakdown[$l][1] || $other_receipts_breakdown[$l][2] || $other_receipts_breakdown[$l][0])
			{
				$data[8][$index1] = number_format($other_receipts_breakdown[$l][1], 2, '.', '');
				$data[8][$index2] = number_format($other_receipts_breakdown[$l][2], 2, '.', '');
				$data[8][$index3] = number_format($other_receipts_breakdown[$l][0], 2, '.', '');
				$data[8][$index4] = round($other_receipts_breakdown[$l][1] + $other_receipts_breakdown[$l][2] + $other_receipts_breakdown[$l][0], 2);
				
				$index1_total += $other_receipts_breakdown[$l][1];
				$index2_total += $other_receipts_breakdown[$l][2];
				$index3_total += $other_receipts_breakdown[$l][0];
				$index4_total += $other_receipts_breakdown[$l][1] + $other_receipts_breakdown[$l][2] + $other_receipts_breakdown[$l][0];
			}
		}
		$data[8]['B31'] = number_format($index1_total+$capital_added[1], 2, '.', '');
		$data[8]['C31'] = number_format($index2_total+$capital_added[2], 2, '.', '');
		$data[8]['D31'] = number_format($index3_total+$capital_added[0], 2, '.', '');
		$data[8]['E31'] = round($index4_total+$total_capital_added, 2);
		
		#OTHER PAYMENTS breakdown
		$sql = "SELECT 
		date_format(date, '%c')%3 as catcher, IF(l.name IN('Bad Debt Expense', 'Goodwill Expense'), l.name, 'Other Payments') as ledger, sum(amount) as other_payments 

		FROM vouchers v 
		LEFT JOIN ledgers l ON v.ledger_id = l.id 

		WHERE 
		transaction_type='P' AND 
		date BETWEEN '$opening_date' AND '$closing_date' AND 
		parent_voucher_id = '0' AND 
		(account_number = '' OR account_number = '0') AND 
		entry_mode != 'T' AND entry_mode != 'A' AND 
		
		l.name NOT LIKE '%Capital%' AND
		l.name != 'Bank Charges' AND v.deleted = 0 

		GROUP BY date_format(date, '%M'), ledger

		ORDER BY date";
		//die($sql);
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			$ledgers = array();
			while($r = mysqli_fetch_assoc($result))
			{
				$ledgers[] = $r['ledger'];
				$other_payments_breakdown[$r['ledger']][$r['catcher']] = $r['other_payments'];
			}
		}
		$ledgers = array_values(array_unique($ledgers));
		$index1_total = $index2_total = $index3_total = $index4_total = 0;
		foreach($ledgers as $k=>$l)
		{
			$index0 = "A" . ($k+38);
				$data[8][$index0] = $l;

			$index1 = "B" . ($k+38);
			$index2 = "C" . ($k+38);
			$index3 = "D" . ($k+38);
			$index4 = "E" . ($k+38);
			if($other_payments_breakdown[$l][1] || $other_payments_breakdown[$l][2] || $other_payments_breakdown[$l][0])
			{
				$data[8][$index1] = number_format($other_payments_breakdown[$l][1], 2, '.', '');
				$data[8][$index2] = number_format($other_payments_breakdown[$l][2], 2, '.', '');
				$data[8][$index3] = number_format($other_payments_breakdown[$l][0], 2, '.', '');
				$data[8][$index4] = round($other_payments_breakdown[$l][1] + $other_payments_breakdown[$l][2] + $other_payments_breakdown[$l][0], 2);
				
				$index1_total += $other_payments_breakdown[$l][1];
				$index2_total += $other_payments_breakdown[$l][2];
				$index3_total += $other_payments_breakdown[$l][0];
				$index4_total += $other_payments_breakdown[$l][1] + $other_payments_breakdown[$l][2] + $other_payments_breakdown[$l][0];
			}
		}
		$data[8]['B47'] = number_format($index1_total+$capital_withdrawn[1]+$bank_charges[1], 2, '.', '');
		$data[8]['C47'] = number_format($index2_total+$capital_withdrawn[2]+$bank_charges[2], 2, '.', '');
		$data[8]['D47'] = number_format($index3_total+$capital_withdrawn[0]+$bank_charges[0], 2, '.', '');
		$data[8]['E47'] = round($index4_total+$total_capital_withdrawn+$total_bank_charges, 2);
		//die(var_dump($data[8]['E47']));
		
		
		//Same value cells information
		//$data[7]['B26'] = number_format($data[0]['B16'], 2, '.', ''); //Month 1 total loan grant(unsecured)
		//$data[7]['C26'] = number_format($data[1]['B16'], 2, '.', ''); //Month 2 total loan grant(unsecured)
		//$data[7]['D26'] = number_format($data[2]['B16'], 2, '.', ''); //Month 3 total loan grant(unsecured)
		
		$data[6]['B20'] = $data[6]['E20'] = $opening_cash_balance; 
		$data[6]['B21'] = $data[6]['E21'] = $opening_bank_balance; 
		$data[6]['C20'] = $data[6]['B46'] = $sm_opening_cash_balance; 
		$data[6]['C21'] = $data[6]['B47'] = $sm_opening_bank_balance; 
		$data[6]['D20'] = $data[6]['C46'] = $tm_opening_cash_balance; 
		$data[6]['D21'] = $data[6]['C47'] = $tm_opening_bank_balance; 
		$data[6]['E46'] = $data[6]['D46'] = $tm_closing_cash_balance; 
		$data[6]['E47'] = $data[6]['D47'] = $tm_closing_bank_balance; 
		
		$data[6]['B42'] = $other_payments[1] ? $other_payments[1] : 0; // Month 1 other payments
		$data[6]['C42'] = $other_payments[2] ? $other_payments[2] : 0; // Month 2 other payments
		$data[6]['D42'] = $other_payments[0] ? $other_payments[0] : 0; // Month 3 other payments
		
		$data[6]['B33'] = $other_receipts[1] + $other_receipts_permit[1]; // Month 1 other receipts
		$data[6]['C33'] = $other_receipts[2] + $other_receipts_permit[2]; // Month 2 other receipts
		$data[6]['D33'] = $other_receipts[0] + $other_receipts_permit[0]; // Month 3 other receipts
		
		$data[6]['B4'] = $data[7]['B4'] = $data[8]['B4'] = $quarter_text." QUARTER";
		$data[6]['B18'] = $data[7]['B18'] = $data[8]['B18'] = $data[0]['B4'];
		$data[6]['C18'] = $data[7]['C18'] = $data[8]['C18'] = $data[1]['B4'];
		$data[6]['D18'] = $data[7]['D18'] = $data[8]['D18'] = $data[2]['B4'];
		
		#Subtotals
		$data[6]['B28'] = $data[6]['B26'] + $data[6]['B27'];
		$data[6]['C28'] = $data[6]['C26'] + $data[6]['C27'];
		$data[6]['D28'] = $data[6]['D26'] + $data[6]['D27'];
		$data[7]['B33'] = $data[7]['B31'] + $data[7]['B32'];
		$data[7]['C33'] = $data[7]['C31'] + $data[7]['C32'];
		$data[7]['D33'] = $data[7]['D31'] + $data[7]['D32'];
		
		//Repayment + Bad Debt + Goodwill subtotal
		// $data[7]['B38'] = $data[7]['B33'] + $data[7]['B36'] + $data[7]['B37'];
		// $data[7]['C38'] = $data[7]['C33'] + $data[7]['C36'] + $data[7]['C37'];
		// $data[7]['D38'] = $data[7]['D33'] + $data[7]['D36'] + $data[7]['D37'];
		
		$data[6]['B32'] = $data[6]['B30'] + $data[6]['B31'];
		$data[6]['C32'] = $data[6]['C30'] + $data[6]['C31'];
		$data[6]['D32'] = $data[6]['D30'] + $data[6]['D31'];
		
		$data[6]['B34'] = $data[6]['B28'] + $data[6]['B32'] + $data[6]['B33'];
		$data[6]['C34'] = $data[6]['C28'] + $data[6]['C32'] + $data[6]['C33'];
		$data[6]['D34'] = $data[6]['D28'] + $data[6]['D32'] + $data[6]['D33'];
		
		$data[6]['B22'] = $data[6]['E22'] = round($data[6]['B20'] + $data[6]['B21'], 2);
		$data[6]['C22'] = round($data[6]['C20'] + $data[6]['C21'], 2);
		$data[6]['D22'] = round($data[6]['D20'] + $data[6]['D21'], 2);
		
		$data[6]['B41'] = $data[6]['B39'] + $data[6]['B40'];
		$data[6]['C41'] = $data[6]['C39'] + $data[6]['C40'];
		$data[6]['D41'] = $data[6]['D39'] + $data[6]['D40'];
		$data[7]['B27'] = $data[7]['B25'] + $data[7]['B26'];
		$data[7]['C27'] = $data[7]['C25'] + $data[7]['C26'];
		$data[7]['D27'] = $data[7]['D25'] + $data[7]['D26'];
		
		$data[6]['B35'] = $data[6]['B22'] + $data[6]['B34'];
		$data[6]['C35'] = $data[6]['C22'] + $data[6]['C34'];
		$data[6]['D35'] = $data[6]['D22'] + $data[6]['D34'];
		
		$data[6]['B43'] = $data[6]['B41'] + $data[6]['B42'];
		$data[6]['C43'] = $data[6]['C41'] + $data[6]['C42'];
		$data[6]['D43'] = $data[6]['D41'] + $data[6]['D42'];
		
		$data[7]['B36'] = $data[7]['C20'] = $data[7]['B20'] + $data[7]['B25'] - $data[7]['B31'];
		$data[7]['B37'] = $data[7]['C21'] = $data[7]['B21'] + $data[7]['B26'] - $data[7]['B32'];
		$data[7]['B38'] = $data[7]['C22'] = $data[7]['B22'] + $data[7]['B27'] - $data[7]['B33'];

		//deduct bad debts/goodwills only from opening balances to prevent rejection from authorities
		$data[7]['C20'] = $data[7]['C20'] - $_1_Bad_Debt_Book_Secured - $_1_Goodwill_Book_Secured;
		$data[7]['C21'] = $data[7]['C21'] - $_1_Bad_Debt_Book_Unsecured - $_1_Goodwill_Book_Unsecured;
		$data[7]['C22'] = $data[7]['C22'] - $_1_Bad_Debt_Book_Secured - $_1_Goodwill_Book_Secured - $_1_Bad_Debt_Book_Unsecured - $_1_Goodwill_Book_Unsecured;


		$data[7]['C36'] = $data[7]['D20'] = $data[7]['C20'] + $data[7]['C25'] - $data[7]['C31'];
		$data[7]['C37'] = $data[7]['D21'] = $data[7]['C21'] + $data[7]['C26'] - $data[7]['C32'];
		$data[7]['C38'] = $data[7]['D22'] = $data[7]['C22'] + $data[7]['C27'] - $data[7]['C33'];

		//deduct bad debts/goodwills only from opening balances to prevent rejection from authorities
		$data[7]['D20'] = $data[7]['D20'] - $_2_Bad_Debt_Book_Secured - $_2_Goodwill_Book_Secured;
		$data[7]['D21'] = $data[7]['D21'] - $_2_Bad_Debt_Book_Unsecured - $_2_Goodwill_Book_Unsecured;
		$data[7]['D22'] = $data[7]['D22'] - $_2_Bad_Debt_Book_Secured - $_2_Goodwill_Book_Secured - $_2_Bad_Debt_Book_Unsecured - $_2_Goodwill_Book_Unsecured;


		$data[7]['D36'] = $data[7]['E36'] = $data[7]['D20'] + $data[7]['D25'] - $data[7]['D31'];
		$data[7]['D37'] = $data[7]['E37'] = $data[7]['D21'] + $data[7]['D26'] - $data[7]['D32'];
		$data[7]['D38'] = $data[7]['E38'] = $data[7]['D22'] + $data[7]['D27'] - $data[7]['D33'];
		
		$data[7]['B28'] = $data[7]['B22'] + $data[7]['B27'];
		$data[7]['C28'] = $data[7]['C22'] + $data[7]['C27'];
		$data[7]['D28'] = $data[7]['D22'] + $data[7]['D27'];
		
		$data[6]['E26'] = $data[6]['B26'] + $data[6]['C26'] + $data[6]['D26'];
		$data[6]['E27'] = $data[6]['B27'] + $data[6]['C27'] + $data[6]['D27'];
		$data[6]['E28'] = $data[6]['B28'] + $data[6]['C28'] + $data[6]['D28'];
		
		$data[6]['E30'] = $data[6]['B30'] + $data[6]['C30'] + $data[6]['D30'];
		$data[6]['E31'] = $data[6]['B31'] + $data[6]['C31'] + $data[6]['D31'];
		$data[6]['E32'] = $data[6]['B32'] + $data[6]['C32'] + $data[6]['D32'];
		$data[6]['E33'] = $data[6]['B33'] + $data[6]['C33'] + $data[6]['D33'];
		$data[6]['E34'] = $data[6]['B34'] + $data[6]['C34'] + $data[6]['D34'];
		$data[6]['E35'] = $data[6]['E34'] + $data[6]['E22'];
		
		$data[6]['E39'] = $data[6]['B39'] + $data[6]['C39'] + $data[6]['D39'];
		$data[6]['E40'] = $data[6]['B40'] + $data[6]['C40'] + $data[6]['D40'];
		$data[6]['E41'] = $data[6]['B41'] + $data[6]['C41'] + $data[6]['D41'];
		$data[6]['E42'] = $data[6]['B42'] + $data[6]['C42'] + $data[6]['D42'];
		$data[6]['E43'] = $data[6]['B43'] + $data[6]['C43'] + $data[6]['D43'];
		
		$data[7]['E20'] = $data[7]['B20'];
		$data[7]['E21'] = $data[7]['B21'];
		$data[7]['E22'] = $data[7]['B22'];
		$data[7]['E25'] = $data[7]['B25'] + $data[7]['C25'] + $data[7]['D25'];
		$data[7]['E26'] = $data[7]['B26'] + $data[7]['C26'] + $data[7]['D26'];
		$data[7]['E27'] = $data[7]['B27'] + $data[7]['C27'] + $data[7]['D27'];
		$data[7]['E28'] = $data[7]['E22'] + $data[7]['E27'];
		$data[7]['E31'] = $data[7]['B31'] + $data[7]['C31'] + $data[7]['D31'];
		$data[7]['E32'] = $data[7]['B32'] + $data[7]['C32'] + $data[7]['D32'];
		$data[7]['E33'] = $data[7]['B33'] + $data[7]['C33'] + $data[7]['D33'];
		
		// $data[7]['E36'] = $data[7]['B36'] + $data[7]['C36'] + $data[7]['D36'];
		// $data[7]['E37'] = $data[7]['B37'] + $data[7]['C37'] + $data[7]['D37'];
		// $data[7]['E38'] = $data[7]['B38'] + $data[7]['C38'] + $data[7]['D38'];
		
		#Totals
		$data[6]['B48'] = round($data[6]['B22'] + $data[6]['B28'] + $data[6]['B32'] + $data[6]['B33'] - $data[6]['B43'], 2);
		//die($data[6]['B22']." + ".$data[6]['B28']." + ".$data[6]['B32']." + ".$data[6]['B33']." - ".$data[6]['B43']);
		$data[6]['C48'] = round($data[6]['C22'] + $data[6]['C28'] + $data[6]['C32'] + $data[6]['C33'] - $data[6]['C43'], 2);
		$data[6]['D48'] = round($data[6]['D22'] + $data[6]['D28'] + $data[6]['D32'] + $data[6]['D33'] - $data[6]['D43'], 2);
		$data[6]['E48'] = round($data[6]['E22'] + $data[6]['E28'] + $data[6]['E32'] + $data[6]['E33'] - $data[6]['E43'], 2);
		

		$errors = array_merge($errors, mls_data_checker($data, $year, $quarter));
		//display the errors if any
		if(count($errors) && !$ignore_errors)
		{
			$error_message = "<p style='font-size: 14px; margin-bottom: 5px;'>".implode("</p><p style='font-size: 14px; margin-bottom: 5px;'>", $errors)."</p>";
			$error_message .= "<br /><br /><a href='".site_url("application/mlstatement/$year/$quarter/true")."'>Download</a> the MLS anyway.";
			die($error_message);
		}


		//Finally - Replace cell values of all sheets in the excel file.
		foreach($data as $key=>$value)
		{
			$excel->setActiveSheetIndex($key);
			$worksheet = $excel->getActiveSheet();
			
			foreach($value as $k=>$v)
			{
				//$worksheet->setCellValueExplicit($k, $v, PHPExcel_Cell_DataType::TYPE_STRING);
				$zcol = substr($k, 0, 1); $zrow = substr($k, 1);
				
				if(
					(($key=="0" || $key=="1" || $key=="2") && $zcol=="M") || 
					(($key=="0" || $key=="1" || $key=="2" || $key=="3" || $key=="4" || $key=="5") && $zrow >= 19 && !in_array($zcol, array("R", "O", "T"))) || 
					(in_array($k, array('B3', 'B4', 'B5', 'B6', 'B7', 'B8', 'B9', 'B10', 'B11', 'B12', 'B13', 'B14', 'B15')))
				)
				{
					$worksheet->setCellValueExplicit($k, $v, PHPExcel_Cell_DataType::TYPE_STRING);
					$worksheet->getStyle($k)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
					//$worksheet->setCellValue($k, $v);
				}
				else if(($key=="0" || $key=="1" || $key=="2" || $key=="3" || $key=="4" || $key=="5") && $zrow >= 19 && $zcol == "T")
				{
					$worksheet->setCellValue($k, $v);
					$worksheet->getStyle($k)->getNumberFormat()->setFormatCode('0.00');
				}
				else
				{
					$worksheet->setCellValue($k, $v);

					//interest rate decimal and percentage formatting
					// if(($key=="0" || $key=="1" || $key=="2") && substr($k, 0, 1)=="T")
					// 	$worksheet->getStyle($k)->getNumberFormat()->setFormatCode('#,##0.00%');
					// else
					$worksheet->getStyle($k)->getNumberFormat()->setFormatCode('#,##0.00');
					
				}
				//$worksheet->setCellValueExplicit($k, $v, PHPExcel_Cell_DataType::TYPE_NUMERIC);

				if($k == "B5")
				{
					$ov1 = $worksheet->getCell($k)->getDataValidation();
				    $ov1->setType( PHPExcel_Cell_DataValidation::TYPE_LIST );
				    $ov1->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_INFORMATION );
				    $ov1->setAllowBlank(true);
				    $ov1->setShowInputMessage(true);
				    $ov1->setShowErrorMessage(true);
				    $ov1->setShowDropDown(true);
				    $ov1->setFormula1('"2006, 2007, 2008, 2009, 2010, 2011, 2012, 2013, 2014, 2015"');
				}
				else if($key <= 5 && $zcol == "E")
				{
					$ov2 = $worksheet->getCell($k)->getDataValidation();
				    $ov2->setType( PHPExcel_Cell_DataValidation::TYPE_LIST );
				    $ov2->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_INFORMATION );
				    $ov2->setAllowBlank(true);
				    $ov2->setShowInputMessage(true);
				    $ov2->setShowErrorMessage(true);
				    $ov2->setShowDropDown(true);
				    $ov2->setFormula1('"Singapore NRIC No, Singapore PR No, Foreign Identification Number, Unknown, Others, Foreign Person"');
				}
				else if($key <= 5 && $zcol == "S")
				{
					$ov2 = $worksheet->getCell($k)->getDataValidation();
				    $ov2->setType( PHPExcel_Cell_DataValidation::TYPE_LIST );
				    $ov2->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_INFORMATION );
				    $ov2->setAllowBlank(true);
				    $ov2->setShowInputMessage(true);
				    $ov2->setShowErrorMessage(true);
				    $ov2->setShowDropDown(true);
				    $ov2->setFormula1('"Secured, Unsecured"');
				}
				else if($key <= 5 && $zcol == "G")
				{
					$ov1 = $worksheet->getCell($k)->getDataValidation();
				    $ov1->setType( PHPExcel_Cell_DataValidation::TYPE_LIST );
				    $ov1->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_INFORMATION );
				    $ov1->setAllowBlank(true);
				    $ov1->setShowInputMessage(true);
				    $ov1->setShowErrorMessage(true);
				    $ov1->setShowDropDown(true);
				    $ov1->setFormula1('$A$2020:$A$2251');
				}
				else if($key <= 5 && $zcol == "P")
				{
					$ov1 = $worksheet->getCell($k)->getDataValidation();
				    $ov1->setType( PHPExcel_Cell_DataValidation::TYPE_LIST );
				    $ov1->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_INFORMATION );
				    $ov1->setAllowBlank(true);
				    $ov1->setShowInputMessage(true);
				    $ov1->setShowErrorMessage(true);
				    $ov1->setShowDropDown(true);
				    $ov1->setFormula1('$B$2020:$B$2026');
				}
				else if($key <= 5 && $k == "B4")
				{
					$ov1 = $worksheet->getCell($k)->getDataValidation();
				    $ov1->setType( PHPExcel_Cell_DataValidation::TYPE_LIST );
				    $ov1->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_INFORMATION );
				    $ov1->setAllowBlank(true);
				    $ov1->setShowInputMessage(true);
				    $ov1->setShowErrorMessage(true);
				    $ov1->setShowDropDown(true);
				    $ov1->setFormula1('"January, February, March, April, May, June, July, August, September, October, November, December"');
				}
				else if($key > 5 && $k == "B4")
				{
					$ov1 = $worksheet->getCell($k)->getDataValidation();
				    $ov1->setType( PHPExcel_Cell_DataValidation::TYPE_LIST );
				    $ov1->setErrorStyle( PHPExcel_Cell_DataValidation::STYLE_INFORMATION );
				    $ov1->setAllowBlank(true);
				    $ov1->setShowInputMessage(true);
				    $ov1->setShowErrorMessage(true);
				    $ov1->setShowDropDown(true);
				    $ov1->setFormula1('"1ST QUARTER, 2ND QUARTER, 3RD QUARTER, 4TH QUARTER"');
				}
			}
		}
		
		//Cell Styling
		for($s = 0; $s < 9; $s++)
		{
			$excel->setActiveSheetIndex($s);
			$worksheet = $excel->getActiveSheet();

			//Defaults
			$worksheet->getDefaultColumnDimension()->setWidth(28);
			$worksheet->getDefaultRowDimension()->setRowHeight(16);
			$worksheet->getDefaultStyle()->getFont()->setSize(12);
			$worksheet->getColumnDimension("A")->setWidth(40);

			
			if($s <= 5)
			{
				$worksheet->getColumnDimension("N")->setWidth(75);
				$worksheet->getColumnDimension("D")->setWidth(60);
				
				$worksheet->getRowDimension(4)->setRowHeight(32);
				$worksheet->getRowDimension(16)->setRowHeight(32);

				$last_table_row = $data[$s]['B15']+18;
				if($s <= 2)
				{
					$last_table_column = "T";
				}
				else
				{
					$last_table_column = "W";
				}
				
				$worksheet->getStyle("A3:B16")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
				$worksheet->getStyle('A18:T18')->getAlignment()->setWrapText(true);
				$worksheet->getStyle('A3:A16')->getAlignment()->setWrapText(true);

				for($ii = 2020; $ii <= 2251; $ii++)
					$worksheet->getRowDimension($ii)->setCollapsed(true)->setVisible(false)->setOutlineLevel(1);

				//Black BG
				//$worksheet->getStyle('A3:A16')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				//$worksheet->getStyle('A3:A16')->getFill()->getStartColor()->setARGB('FF000000');
			}
			else if($s == 6)
			{
				$last_table_row = 48;
				$last_table_column = "E";
				
				$worksheet->getStyle("A3:B14")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

				for($ii = 50; $ii <= 51; $ii++)
					$worksheet->getRowDimension($ii)->setCollapsed(true)->setVisible(false)->setOutlineLevel(1);

				//Black BG
				//$worksheet->getStyle('A3:A14')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				//$worksheet->getStyle('A3:A14')->getFill()->getStartColor()->setARGB('FF000000');
			}
			else if($s == 7)
			{
				$last_table_row = 38;
				$last_table_column = "E";
				
				$worksheet->getStyle("A3:B14")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

				for($ii = 40; $ii <= 41; $ii++)
					$worksheet->getRowDimension($ii)->setCollapsed(true)->setVisible(false)->setOutlineLevel(1);
				//Black BG
				//$worksheet->getStyle('A3:A14')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				//$worksheet->getStyle('A3:A14')->getFill()->getStartColor()->setARGB('FF000000');
			}
			else if($s == 8)
			{
				$last_table_row = 47;
				$last_table_column = "E";
				
				$worksheet->getStyle("A3:B14")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

				for($ii = 49; $ii <= 50; $ii++)
					$worksheet->getRowDimension($ii)->setCollapsed(true)->setVisible(false)->setOutlineLevel(1);
				//Black BG
				//$worksheet->getStyle('A3:A14')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				//$worksheet->getStyle('A3:A14')->getFill()->getStartColor()->setARGB('FF000000');
			}
			
			//Specifics
			$worksheet->mergeCells("A1:C1");
			$worksheet->mergeCells("A2:C2");
			$worksheet->getStyle("A1")->getFont()->setSize(14)->setBold(true);
			
			if($s <= 5 && false)
			{
				$worksheet->getStyle("A18:$last_table_column"."2018")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
			}
			else
			{
				$worksheet->getStyle("A18:$last_table_column$last_table_row")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
			}
			
			//Thead
			$worksheet->getStyle("A18:{$last_table_column}18")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
			$worksheet->getStyle("A18:{$last_table_column}18")->getFill()->getStartColor()->setARGB('FF33cccc');
			//$worksheet->getStyle('A3:A16')->getFont()->getColor()->setARGB(PHPExcel_Style_Color::COLOR_WHITE);
			$worksheet->getRowDimension("18")->setRowHeight(60);
			
			//Alignment for table
			$worksheet->getStyle("A18:$last_table_column$last_table_row")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
			$worksheet->getStyle("A18:A2518")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER)->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
			$worksheet->getStyle("A18:{$last_table_column}18")->getFont()->setSize('11')->setBold(true);//->getColor()->setARGB("FFFFFFFF");
			$worksheet->getStyle("B3:B16")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
			
			if($s >= 6) {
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
			}
			
			if($s == 6)
			{
				$worksheet->mergeCells("A19:E19")->mergeCells("A23:E23")->mergeCells("A24:E24")->mergeCells("A25:E25")->mergeCells("A29:E29")->mergeCells("A36:E36")->mergeCells("A37:E37")->mergeCells("A38:E38")->mergeCells("A44:E44")->mergeCells("A45:E45");
				
				$worksheet->getStyle("A19:A48")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				
				$worksheet->getStyle("A19")->getFont()->setBold(true);
				$worksheet->getStyle("A19")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A22")->getFont()->setBold(true);
				$worksheet->getStyle("A22")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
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

				$worksheet->getStyle("B20:E22")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$worksheet->getStyle("B20:E22")->getFill()->getStartColor()->setARGB('00FFFFFF');

				$worksheet->getStyle("B26:E28")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$worksheet->getStyle("B26:E28")->getFill()->getStartColor()->setARGB('00FFFFFF');

				$worksheet->getStyle("B30:E35")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$worksheet->getStyle("B30:E35")->getFill()->getStartColor()->setARGB('00FFFFFF');
				
				$worksheet->getStyle("B39:E43")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$worksheet->getStyle("B39:E43")->getFill()->getStartColor()->setARGB('00FFFFFF');

				$worksheet->getStyle("B46:E48")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$worksheet->getStyle("B46:E48")->getFill()->getStartColor()->setARGB('00FFFFFF');
			}
			else if($s == 7)
			{
				$worksheet->getStyle("A19:A43")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				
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
				$worksheet->getStyle("A33")->getFont()->setBold(true);
				$worksheet->getStyle("A33")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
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
				$worksheet->getStyle("A40")->getFont()->setBold(true);
				$worksheet->getStyle("A40")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$worksheet->getStyle("A43")->getFont()->setBold(true);
				$worksheet->getStyle("A43")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				
				$worksheet->getColumnDimension("C")->setWidth(35);
				$worksheet->getColumnDimension("C")->setWidth(16);
				$worksheet->getColumnDimension("D")->setWidth(16);
				$worksheet->getColumnDimension("E")->setWidth(22);

				$worksheet->getStyle("B20:E22")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$worksheet->getStyle("B20:E22")->getFill()->getStartColor()->setARGB('00FFFFFF');

				$worksheet->getStyle("B25:E28")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$worksheet->getStyle("B25:E28")->getFill()->getStartColor()->setARGB('00FFFFFF');

				$worksheet->getStyle("B31:E33")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$worksheet->getStyle("B31:E33")->getFill()->getStartColor()->setARGB('00FFFFFF');
				
				$worksheet->getStyle("B36:E38")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$worksheet->getStyle("B36:E38")->getFill()->getStartColor()->setARGB('00FFFFFF');
			}
			else if($s == 8)
			{
				$worksheet->mergeCells("A19:E19")->mergeCells("A32:E32")->mergeCells("A33:E33");
				$worksheet->getStyle("A19")->getFont()->setBold(true);
				$worksheet->getStyle("A31")->getFont()->setBold(true);
				$worksheet->getStyle("A33")->getFont()->setBold(true);
				$worksheet->getStyle("A47")->getFont()->setBold(true);
				$worksheet->getStyle("A19:A47")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				
				// $worksheet->mergeCells("A21:A30");
				// $worksheet->mergeCells("A37:A46");
				
				$worksheet->getColumnDimension("C")->setWidth(35);
				$worksheet->getColumnDimension("C")->setWidth(16);
				$worksheet->getColumnDimension("D")->setWidth(16);
				$worksheet->getColumnDimension("E")->setWidth(22);

				$worksheet->getStyle("B20:E31")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$worksheet->getStyle("B20:E31")->getFill()->getStartColor()->setARGB('00FFFFFF');

				$worksheet->getStyle("B34:E47")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
				$worksheet->getStyle("B34:E47")->getFill()->getStartColor()->setARGB('00FFFFFF');
			}
			
		}
		$excel->setActiveSheetIndex(0);
		
		$registration_number = get_option('registration_number');
		$reference_number = get_option('reference_number');
		
		//Write the new ML statement Excel file.
		$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		//$write_path = "$folder/mlstatement".time().".xls";
		//$write_path = "$folder/$registration_number$year$last_month"."01.xls";
		$write_path = "$folder/$reference_number".".xls";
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
		$application_id = $this->db->mres($_GET['application_id']);
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
		
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$application_id'");
		if(get_option('enable_audit_log') == 1) Audit_info::add('account_number' , $account_number);
		
		$date = $_GET['date'];
		$date = iso_date($date, get_option('date_input_format' , '%d-%m-%Y'));
		
		
		// deprecated 22nd nov 2016
		// $sql = "
		// SELECT 
		// b.name as borrower, b1.name as surety, d.amount, d.date, a.name as agent,
		// (SELECT date FROM payment_schedule WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as maturity_date, 
		// d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = ap.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0) - (SELECT IFNULL(SUM(principal), 0) FROM bad_debt_recoveries WHERE application_id = ap.id AND deleted = 0) as os_principal,
		// (SELECT SUM(interest) FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND deleted = 0) - (SELECT IFNULL(SUM(interest), 0) FROM repayments WHERE application_id = ap.id AND cheque_dishonour != 1 AND deleted = 0) as os_interest, 
		// (SELECT IFNULL(SUM(amount), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != 1 AND deleted = 0) - d.amount as profit, 
		// (SELECT IFNULL(SUM(r1.amount), 0) FROM repayments r1 LEFT JOIN applications ap1 ON r1.application_id = ap1.id WHERE ap1.borrower_id = ap.borrower_id AND cheque_dishonour != 1 AND r1.deleted = 0) - (SELECT SUM(d1.amount) FROM disbursements d1 LEFT JOIN applications ap1 ON d1.application_id = ap1.id WHERE ap1.borrower_id = ap.borrower_id AND ap1.deleted = 0) as total_profit
		
		// FROM applications ap 
		// LEFT JOIN agents a ON a.vt_user_id = ap.vt_user_id 
		// LEFT JOIN disbursements d ON ap.id = d.application_id 
		// LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		// LEFT JOIN borrowers b1 ON ap.new_surety_id = b1.id 
		
		// WHERE ap.id = '$application_id'
		// ";
		// $result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) == 1 || true)
		{
			// $r = mysqli_fetch_assoc($result);
			$r = everything_about_loan($disbursement_id);
			
			$r['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			$r['maturity_date'] = showdate($r['maturity_date'], get_option('date_display_format' , '%d-%b-%Y'));
			
			if($r['os_interest'] < 0) $r['os_interest'] = 0;
			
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
							<td>{$r['total_borrower_profit']}</td>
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
			
			$result = $this->db->query("SELECT * FROM payment_schedule WHERE application_id = '$application_id' AND skip = '0' AND deleted = 0 ORDER BY date ASC");
			if(mysqli_num_rows($result) > 0)
			{
				while($r = mysqli_fetch_assoc($result))
				{
					if($principal_paid >= $r['principal'])
					{
						$principal_paid = $principal_paid - $r['principal'];
						if($interest_paid >= $r['interest']) $interest_paid = $interest_paid - $r['interest'];
					}
					else
					{
						break;
					}
				}
			}
			//die($principal_paid." - ".$interest_paid);
			if(round($principal_paid, 2) > 0) $principal_notice = "(\$<span id='partial_principal_payment'>".round($principal_paid, 2)."</span> partly paid installment)";
			if(round($interest_paid, 2) > 0) $interest_notice = "(\$<span id='partial_interest_payment'>".round($interest_paid, 2)."</span> partly paid installment)";
		}
		
		
		$sql = "
		SELECT 
		b.name as borrower, d.amount, d.date, 
		(SELECT date FROM payment_schedule WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as maturity_date, 
		d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = ap.id AND deleted = 0) as os_principal, 
		(SELECT SUM(interest) FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND deleted = 0) - (SELECT IFNULL(SUM(interest), 0) FROM repayments WHERE application_id = ap.id AND deleted = 0) as os_interest, 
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
			
			$raw_disbursed_date = $r['date'];
			$r['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			$r['next_ps_date'] = showdate($r['next_ps_date'], get_option('date_display_format' , '%d-%b-%Y'));
			$r['maturity_date'] = showdate($r['maturity_date'], get_option('date_display_format' , '%d-%b-%Y'));;
			
			$this->load->helper("due");
			$due = due($application_id, $date);
			
			$os_installment_principal = $r['os_principal'] + $principal_paid;
			$os_installment_interest = $r['os_interest'] + $interest_paid;
			
			if($r['os_interest'] < 0) $r['os_interest'] = 0;
			
			//(2016-05-04)Ryan: optionally display repaid information table.
			$repaid_info_html = '';
			if($raw_disbursed_date > "2015-10-01")
			{
				$repaid_info_html = "<div class='loan_summary_wrap'>
					<h4>Repaid Information</h4><br />
					". $this->consolidation_repaid_information_summary($application_id) ."
				</div>";
			}
			
			$string = "
				<style>#loan_summary > .loan_summary_wrap {float:left; padding-right:20px; padding-bottom:20px;}</style>
				<div id=\"loan_summary\">
					<div class='loan_summary_wrap'>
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
							<td><span id=\"total_os_principal\">".round($os_installment_principal, 2)."</span> $principal_notice</td>
						</tr>
						<tr>
							<td>OS Installment Interest</td>
							<td><span id=\"total_os_interest\">".round($os_installment_interest, 2)."</span> $interest_notice</td>
						</tr>
					</table>
					</div>
					". $repaid_info_html ."
				</div>
				";
			// $string .= $this->consolidation_repaid_information_summary();
		}
		die($string);
	}
	
	function consolidation_repaid_information_summary($application_id) 
	{
		$loan_amount = $this->db->get_first("SELECT amount from applications WHERE id='$application_id'");
		$sql = "SELECT 
			SUM(principal) as principal_paid, SUM(interest) as interest_paid, SUM(late_interest) as late_interest_paid, SUM(acceptance_fee) as admin_fee_paid, SUM(late_fee) as late_fee_paid, 
			SUM(legal_fee + contract_variation_fee + cheque_dishonoured_fee + termination_fee) as other_permit_fee_paid, 
			SUM(amount - principal) as wo_principal_paid 
			FROM repayments 
			WHERE application_id = '$application_id' AND cheque_dishonour != 1 AND deleted = 0
		";
			
		$totals = $this->db->get_row($sql);
		// echo '<pre>', print_r($totals, true), '</pre>'; die;
		$perc_of_fees_over_principal = $totals['wo_principal_paid'] / $loan_amount * 100;
		if(!$perc_of_fees_over_principal) $perc_of_fees_over_principal = 0.00;
		
		$remaining_payable_fees = $loan_amount - $totals['wo_principal_paid'];
		
		return "<table class='normal'>
			<tr><td>Principal</td><td>{$totals['principal_paid']}</td></tr>
			<tr><td>Interest</td><td>{$totals['interest_paid']}</td></tr>
			<tr><td>Late Interest</td><td>{$totals['late_interest_paid']}</td></tr>
			<tr><td>Admin Fee</td><td>{$totals['admin_fee_paid']}</td></tr>
			<tr><td>Late Fee</td><td>{$totals['late_fee_paid']}</td></tr>
			<tr><td>Other Permitted Fees</td><td>{$totals['other_permit_fee_paid']}</td></tr>
			<tr><td>Total Repaid Fees excluding Principal</td><td>{$totals['wo_principal_paid']}</td></tr>
			<tr><td>Percentage of fees over Principal</td><td>$perc_of_fees_over_principal%</td></tr>
			<tr><td>Remaining payable fees excluding Principal</td><td>$remaining_payable_fees</td></tr>
			</table>";
	}
	
	function do_before_delete($id)
	{
		$this->load->helper("loan");
		quarter_check("applications", $id); daily_check("applications", $id);
		
		#Get account number from the disbursement related to the application
		$account_number = $this->db->get_first("SELECT d.account_number FROM applications ap LEFT JOIN disbursements d ON ap.id = d.application_id WHERE ap.id = '$id'");
		
		if($account_number)
		{
			//$disbursement_count = $this->db->get_first("SELECT COUNT(id) FROM disbursements WHERE application_id = '$id'");
			$repayment_count = $this->db->get_first("SELECT COUNT(id) FROM repayments WHERE application_id = '$id' AND deleted = '0'");
			//$payment_schedule_count = $this->db->get_first("SELECT COUNT(id) FROM payment_schedule WHERE application_id = '$id'");
			if($repayment_count)
			{
				$flash_message = "Account number $account_number has $repayment_count repayments attached to it, hence it cannot be deleted.";
				flash_message("error", $flash_message);
				goback();
			}
			
			#Delete all vouchers related to the account number
			if(!$this->db->query("UPDATE vouchers SET deleted = 1 WHERE account_number = '$account_number' AND pay_type != 'O'"))
			{
				flash_message("error", "Failed to delete vouchers for $account_number");
				goback();
			}
		}
		
		//(2016-03-29)Ryan: reject mlcb application before delete loan application
		if(get_option('enable_mlcb_integration'))
		{
			$this->current_mlcb_application_id = $this->db->get_first("SELECT d.mlcb_application_id FROM applications ap LEFT JOIN disbursements d ON ap.id = d.application_id WHERE ap.id = '$id'");
			if($this->current_mlcb_application_id)
			{
				$mo = $this->load->controller("mlcb_application");
				$mo->get_id_from_args = true;
				if(!$mo->reject_application($this->current_mlcb_application_id, false, false, true))
				{
					flash_message("error", "Failed to delete loan application due to mlcb submission failure."); //Display MLCB error message in Application view.
					//goback(); //If the API response is failed, do not delete the loan
				}
			}
		}
	}
	
	function do_after_delete($id)
	{
		#Delete payment schedules
		// $sql = "DELETE FROM payment_schedule WHERE application_id = '$id'";
		$sql = "UPDATE payment_schedule SET deleted = 1 WHERE application_id = '$id'";
		$this->db->query($sql) or die($sql);
		flash_message("success", "$number payment schedule entries deleted");

		#delete followups
		// $sql = "DELETE FROM calls WHERE application_id = '$id'";
		$sql = "UPDATE calls SET deleted = 1 WHERE application_id = '$id'";
		$this->db->query($sql) or die($sql);
		flash_message("success", "$number followups entries deleted");
		
		/* $sql = "DELETE FROM disbursements WHERE application_id = '$id'";
		$this->db->query($sql) or die($sql);
		flash_message("success", "$number disbursement entries deleted"); */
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
			$original_ids = $ids;
			$ids = "'" . implode("', '", $ids) . "'";
			$vt_user_id = $this->db->get_first("SELECT vt_user_id FROM agents WHERE id = '$agent_id'");
			if($this->db->query("UPDATE applications SET vt_user_id = '$vt_user_id' WHERE id IN ($ids)"))
			{
				flash_message("Agent Assigned Successfully.");
				foreach($original_ids as $oi)
				{
					$did = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$oi'");
					update_payment_due($did);
				}

				goback();
			}
			else
			{
				flash_message("error", "Failed to assign agent. - UPDATE applications SET vt_user_id = '$vt_user_id' WHERE id IN ($ids)");
				goback();
			}
			
		}
	}
	
	function submit_to_mlas($id)
	{
		$mlas_api_key = $this->db->get_first("SELECT secret_key FROM api_connections WHERE name = 'MLAS'");
		$mlas_url = "http://www.moneylenders.sg/members/credit_app/ins/index.php/";
		$mlas_name = "MLAS";

		if($this->db->get_first("SELECT secret_key FROM api_connections WHERE name = 'CVS'"))
		{
			$this->submit_to_cvs($id);
		}
		else
		{
			$ids = count($_POST['id']) ? $_POST['id'] : array($id);
			//die(var_dump($ids));
			
			$id_clause = "'".implode("', '", $ids)."'";
			//Get loan and borrower details
			$sql = "SELECT b.name as borrower, b.uid, b.identification_type_id, d.date, d.account_number, CASE d.status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END as status 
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
			$this->api->set_url($mlas_url , $mlas_api_key);
			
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

	function submit_to_cvs($id)
	{
		$mlas_url = $this->db->get_first("SELECT url FROM api_connections WHERE name = 'CVS'");
		$mlas_api_key = $this->db->get_first("SELECT secret_key FROM api_connections WHERE name = 'CVS'");
		$mlas_name = "CVS";

		$ids = count($_POST['id']) ? $_POST['id'] : array($id);
		//die(var_dump($ids));
		
		$id_clause = "'".implode("', '", $ids)."'";
		//Get loan and borrower details
		$sql = "SELECT b.name as borrower, b.uid, b.identification_type_id, d.date, d.account_number, d.amount, d.payment_frequency_id, CASE d.status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END as status 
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
		$this->api->set_url($mlas_url , $mlas_api_key);
		
		$request_object = array(
			'controller' => 'loan' , 
			'method' => 'remote_insert' , 
			'params' => $params, 
		);
		//var_dump($request_object);
		$status = json_decode($this->api->request($request_object), true);
		//die(var_dump($status));
		if($status['true']) flash_message("success", "Account numbers " . implode(", ", $status['true']) . " submitted to CVS successfully");
		if($status['false']) flash_message("error", "Account numbers " . implode(", ", $status['false']) . " could not be submitted to CVS successfully");
		foreach($status['true'] as $an)
		{
			if(!$this->db->query("UPDATE applications ap LEFT JOIN disbursements d ON ap.id = d.application_id SET mlas_submission = '1' WHERE d.account_number = '$an'"))
			{
				flash_message("error", "Could not mark $an as submitted");
			}
		}
		goback();
	}
	
	function submit_to_dp($id, $data, $goback = true)
	{
		//die(var_dump($goback));
		$ids = count($_POST['id']) ? $_POST['id'] : array($id);
		if(SYSTEM == "allesautos")
		{
			$agent = $this->db->get_first("SELECT vu.username FROM applications ap LEFT JOIN vt_users vu on ap.vt_user_id = vu.id WHERE ap.id = '{$ids[0]}'");
			if($agent != "Johnson" && $agent != "Gary")
			{
				//flash_message("info", "This loan belongs to $agent(SELECT vu.username FROM applications ap LEFT JOIN vt_users vu on ap.vt_user_id = vu.id WHERE ap.id = '$id') and not Jhonson or Gary, so it cannot be submitted to DP Credit.");
				if($goback)
				{
					goback();
				}
				else return false;
			}
		}
		
		/*Country codes for DP*/
		$country_codes = array(
			"AFG" => "AFGHANISTAN", 
			"ALB" => "ALBANIA", 
			"DZA" => "ALGERIA", 
			"ASM" => "AMERICAN SAMOA", 
			"AND" => "ANDORRA", 
			"AGO" => "ANGOLA", 
			"AIA" => "ANGUILLA", 
			"ATA" => "ANTARCTICA", 
			"ATG" => "ANTIGUA AND BARBUDA", 
			"ARG" => "ARGENTINA", 
			"ARM" => "ARMENIA", 
			"ABW" => "ARUBA", 
			"AUS" => "AUSTRALIA", 
			"AUT" => "AUSTRIA", 
			"AZE" => "AZERBAIJAN", 
			"BHS" => "BAHAMAS", 
			"BHR" => "BAHRAIN", 
			"BGD" => "BANGLADESH", 
			"BRB" => "BARBADOS", 
			"BLR" => "BELARUS", 
			"BEL" => "BELGIUM", 
			"BLZ" => "BELIZE", 
			"BEN" => "BENIN", 
			"BMU" => "BERMUDA", 
			"BTN" => "BHUTAN", 
			"BOL" => "BOLIVIA", 
			"BIH" => "BOSNIA AND HERZEGOWINA", 
			"BWA" => "BOTSWANA", 
			"BVT" => "BOUVET ISLAND", 
			"BRA" => "BRAZIL", 
			"IOT" => "BRITISH INDIAN OCEAN TERRITORY", 
			"BRN" => "BRUNEI DARUSSALAM", 
			"BGR" => "BULGARIA", 
			"BFA" => "BURKINA FASO", 
			"BDI" => "BURUNDI", 
			"KHM" => "CAMBODIA", 
			"CMR" => "CAMEROON", 
			"CAN" => "CANADA", 
			"CPV" => "CAPE VERDE", 
			"CYM" => "CAYMAN ISLANDS", 
			"CAF" => "CENTRAL AFRICAN REPUBLIC", 
			"TCD" => "CHAD", 
			"CHL" => "CHILE", 
			"CHN" => "CHINA", 
			"CXR" => "CHRISTMAS ISLAND", 
			"CCK" => "COCOS (KEELING) ISLANDS", 
			"COL" => "COLOMBIA", 
			"COM" => "COMOROS", 
			"COD" => "CONGO", 
			"COG" => "CONGO", 
			"COK" => "COOK ISLANDS", 
			"CRI" => "COSTA RICA", 
			"CIV" => "COTE D'IVOIRE", 
			"HRV" => "CROATIA (LOCAL NAME: HRVATSKA)", 
			"CUB" => "CUBA", 
			"CYP" => "CYPRUS", 
			"CZE" => "CZECH REPUBLIC", 
			"DNK" => "DENMARK", 
			"DJI" => "DJIBOUTI", 
			"DMA" => "DOMINICA", 
			"DOM" => "DOMINICAN REPUBLIC", 
			"TLS" => "EAST TIMOR", 
			"ECU" => "ECUADOR", 
			"EGY" => "EGYPT", 
			"SLV" => "EL SALVADOR", 
			"GNQ" => "EQUATORIAL GUINEA", 
			"ERI" => "ERITREA", 
			"EST" => "ESTONIA", 
			"ETH" => "ETHIOPIA", 
			"FLK" => "FALKLAND ISLANDS (MALVINAS)", 
			"FRO" => "FAROE ISLANDS", 
			"FJI" => "FIJI", 
			"FIN" => "FINLAND", 
			"FRA" => "FRANCE", 
			"GUF" => "FRENCH GUIANA", 
			"PYF" => "FRENCH POLYNESIA", 
			"ATF" => "FRENCH SOUTHERN TERRITORIES", 
			"GAB" => "GABON", 
			"GMB" => "GAMBIA", 
			"GEO" => "GEORGIA", 
			"DEU" => "GERMANY", 
			"GHA" => "GHANA", 
			"GIB" => "GIBRALTAR", 
			"GRC" => "GREECE", 
			"GRL" => "GREENLAND", 
			"GRD" => "GRENADA", 
			"GLP" => "GUADELOUPE", 
			"GUM" => "GUAM (USA)", 
			"GTM" => "GUATEMALA", 
			"GIN" => "GUINEA", 
			"GNB" => "GUINEA-BISSAU", 
			"GUY" => "GUYANA", 
			"HTI" => "HAITI", 
			"HMD" => "HEARD AND MCDONALD ISLANDS", 
			"HND" => "HONDURAS", 
			"HKG" => "HONG KONG", 
			"HUN" => "HUNGARY", 
			"ISL" => "ICELAND", 
			"IND" => "INDIA", 
			"IDN" => "INDONESIA", 
			"IRN" => "IRAN (ISLAMIC REPUBLIC OF)", 
			"IRQ" => "IRAQ", 
			"IRL" => "IRELAND", 
			"ISR" => "ISRAEL", 
			"ITA" => "ITALY", 
			"JAM" => "JAMAICA", 
			"JPN" => "JAPAN", 
			"JOR" => "JORDAN", 
			"KAZ" => "KAZAKHSTAN", 
			"KEN" => "KENYA", 
			"KIR" => "KIRIBATI", 
			"KOR" => "KOREA", 
			"PRK" => "KOREA", 
			"KWT" => "KUWAIT", 
			"KGZ" => "KYRGYZSTAN", 
			"LAO" => "LAO PEOPLE'S DEMOCRATIC REPUBLIC", 
			"LVA" => "LATVIA", 
			"LBN" => "LEBANON", 
			"LSO" => "LESOTHO", 
			"LBR" => "LIBERIA", 
			"LBY" => "LIBYAN ARAB JAMAHIRIYA", 
			"LIE" => "LIECHTENSTEIN", 
			"LTU" => "LITHUANIA", 
			"LUX" => "LUXEMBOURG", 
			"MAC" => "MACAU", 
			"MKD" => "MACEDONIA", 
			"MDG" => "MADAGASCAR", 
			"MWI" => "MALAWI", 
			"MYS" => "MALAYSIA", 
			"MDV" => "MALDIVES", 
			"MLI" => "MALI", 
			"MLT" => "MALTA", 
			"MHL" => "MARSHALL ISLANDS", 
			"MTQ" => "MARTINIQUE (FRENCH)", 
			"MRT" => "MAURITANIA", 
			"MUS" => "MAURITIUS", 
			"MYT" => "MAYOTTE", 
			"MEX" => "MEXICO", 
			"FSM" => "MICRONESIA", 
			"MDA" => "MOLDOVA", 
			"MCO" => "MONACO", 
			"MNG" => "MONGOLIA", 
			"MSR" => "MONTSERRAT", 
			"MAR" => "MOROCCO", 
			"MOZ" => "MOZAMBIQUE", 
			"MMR" => "MYANMAR", 
			"NAM" => "NAMIBIA", 
			"NRU" => "NAURU", 
			"NPL" => "NEPAL", 
			"NLD" => "NETHERLANDS", 
			"ANT" => "NETHERLANDS ANTILLES", 
			"NCL" => "NEW CALEDONIA (FRENCH)", 
			"NZL" => "NEW ZEALAND", 
			"NIC" => "NICARAGUA", 
			"NER" => "NIGER", 
			"NGA" => "NIGERIA", 
			"NIU" => "NIUE", 
			"NFK" => "NORFOLK ISLAND", 
			"MNP" => "NORTHERN MARIANA ISLANDS", 
			"NOR" => "NORWAY", 
			"OMN" => "OMAN", 
			"PAK" => "PAKISTAN", 
			"PLW" => "PALAU", 
			"PAN" => "PANAMA", 
			"PNG" => "PAPUA NEW GUINEA", 
			"PRY" => "PARAGUAY", 
			"PER" => "PERU", 
			"PHL" => "PHILIPPINES", 
			"PCN" => "PITCAIRN ISLAND", 
			"POL" => "POLAND", 
			"PRT" => "PORTUGAL", 
			"PRI" => "PUERTO RICO", 
			"QAT" => "QATAR", 
			"REU" => "REUNION (FRENCH)", 
			"ROU" => "ROMANIA", 
			"RUS" => "RUSSIAN FEDERATION", 
			"RWA" => "RWANDA", 
			"SHN" => "SAINT HELENA", 
			"KNA" => "SAINT KITTS AND NEVIS", 
			"LCA" => "SAINT LUCIA", 
			"SPM" => "SAINT PIERRE AND MIQUELON", 
			"VCT" => "SAINT VINCENT AND THE GRENADINES", 
			"WSM" => "SAMOA", 
			"SMR" => "SAN MARINO", 
			"STP" => "SAO TOME AND PRINCIPE", 
			"SAU" => "SAUDI ARABIA", 
			"SEN" => "SENEGAL", 
			"SYC" => "SEYCHELLES", 
			"SLE" => "SIERRA LEONE", 
			"SGP" => "SINGAPORE", 
			"SVK" => "SLOVAKIA (SLOVAK REPUBLIC)", 
			"SVN" => "SLOVENIA", 
			"SLB" => "SOLOMON ISLANDS", 
			"SOM" => "SOMALIA", 
			"ZAF" => "SOUTH AFRICA", 
			"SGS" => "SOUTH GEORGIA AND THE SOUTH SANDWICH ISLANDS", 
			"ESP" => "SPAIN", 
			"LKA" => "SRI LANKA", 
			"SDN" => "SUDAN", 
			"SUR" => "SURINAME", 
			"SJM" => "SVALBARD AND JAN MAYEN ISLANDS", 
			"SWZ" => "SWAZILAND", 
			"SWE" => "SWEDEN", 
			"CHE" => "SWITZERLAND", 
			"SYR" => "SYRIAN ARAB REPUBLIC", 
			"TWN" => "TAIWAN", 
			"TJK" => "TAJIKISTAN", 
			"TZA" => "TANZANIA", 
			"THA" => "THAILAND", 
			"TGO" => "TOGO", 
			"TKL" => "TOKELAU", 
			"TON" => "TONGA", 
			"TTO" => "TRINIDAD AND TOBAGO", 
			"TUN" => "TUNISIA", 
			"TUR" => "TURKEY", 
			"TKM" => "TURKMENISTAN", 
			"TCA" => "TURKS AND CAICOS ISLANDS", 
			"TUV" => "TUVALU", 
			"UGA" => "UGANDA", 
			"UKR" => "UKRAINE", 
			"ARE" => "UNITED ARAB EMIRATES", 
			"GBR" => "UNITED KINGDOM", 
			"USA" => "UNITED STATES", 
			"UMI" => "UNITED STATES MINOR OUTLYING ISLANDS", 
			"URY" => "URUGUAY", 
			"UZB" => "UZBEKISTAN", 
			"VUT" => "VANUATU", 
			"VAT" => "VATICAN CITY STATE (HOLY SEE)", 
			"VEN" => "VENEZUELA", 
			"VNM" => "VIETNAM", 
			"VGB" => "VIRGIN ISLANDS (BRITISH)", 
			"VIR" => "VIRGIN ISLANDS (USA)", 
			"WLF" => "WALLIS AND FUTUNA ISLANDS", 
			"ESH" => "WESTERN SAHARA", 
			"YEM" => "YEMEN", 
			"YUG" => "YUGOSLAVIA", 
			"ZMB" => "ZAMBIA", 
			"ZWE" => "ZIMBABWE"
		);
		
		$success_accounts = $failed_accounts = $errors = array();
		foreach($ids as $id)
		{
			$sql = "SELECT d.account_number, date_format(d.date, '%d-%b-%Y') as date, d.amount, d.status, b.name as borrower, b.work_phone, b.home_phone, b.hand_phone, b.sms_phone, b.email, b.uid, d.interest_rate*tf.ratio as annual_interest_rate, d.Remarks, it.name as identification_type_id, date_format(b.dob, '%d-%b-%Y') as dob, b.address1, d.borrower_annual_income as annual_income, lp.name as loan_purpose, c.name as country
			FROM applications ap 
			LEFT JOIN disbursements d ON ap.id = d.application_id 
			LEFT JOIN borrowers b ON ap.borrower_id = b.id 
			LEFT JOIN time_frequencies tf ON d.interest_frequency_id=tf.id 
			LEFT JOIN identification_types it ON b.identification_type_id=it.id 
			LEFT JOIN loan_purposes lp ON ap.loan_purpose_id=lp.id 
			LEFT JOIN countries c ON b.country_id=c.id 
			
			WHERE ap.id = '$id'";
			//die($sql);
			$result = $this->db->query($sql);
			if(mysqli_num_rows($result) == 1)
			{
				$r = mysqli_fetch_assoc($result);
				
				/*
				Identification type codes
				EMPL - EMPLOYMENT PASS
				FINO - FOREIGN IDENTIFICATION NUMBER
				NRIC - NRIC
				OTH - OTHERS
				PASS - PASSPORT
				UNKN - UNKNOWN
				WORK - WORK PERMIT
				*/
				if($r['identification_type'] == "Singapore NRIC No." || $r['identification_type'] == "Singapore PR No.") $DebIDType = "NRIC";
				else if($r['identification_type'] == "Foreign Identification No.") $DebIDType = "FINO";
				else if($r['identification_type'] == "Passport No.") $DebIDType = "PASS";
				else if($r['identification_type'] == "Other") $DebIDType = "OTH";
				else $DebIDType = "OTH";
				
				
				if($r['country'] == "Singapore Citizen" || $r['country'] == "Singapore Permanent Resident") $r['country'] = "Singapore";
				$country = array_search(strtoupper($r['country']), $country_codes);
				
				//$params['SubmitAccountData'] = "SubmitAccountData Request";
				$params['MCode'] = get_option('moneylender_code');
				$params['MUserID'] = get_option('moneylender_user_id');
				
				$params['LoanAccNo'] = $r['account_number'];
				$params['DteOfLoan'] = strtoupper($r['date']);
				//Obl
				$params['DebIDType'] = $DebIDType;
				$params['PtyName'] = $r['borrower'];
				//Salu
				//Type
				//Gdr
				$params['PtyICPsptNo'] = $r['uid'];
				$params['DOB'] = strtoupper($r['dob']);
				//MariStt
				$params['Nat'] = $country;
				//Race
				//LastEyr
				//PrevEyr
				//Occu
				$params['PtyAnnuIncm'] = $r['annual_income'];
				$params['PtyAddr'] = $r['address1'];
				$params['Ctry'] = $country;
				//$params['ContNo1'] = $r['work_phone'];
				//$params['ContNo2'] = $r['home_phone'];
				//$params['ContNo3'] = $r['hand_phone'];
				//$params['ContNo4'] = $r['sms_phone'];
				$params['ContNo1'] = "1";
				$params['ContNo2'] = "1";
				$params['ContNo3'] = "1";
				$params['ContNo4'] = "1";
				$params['Emai'] = $r['email'];
				$params['LoanPpos'] = $r['loan_purpose'];
				$params['LoanAmt'] = $r['amount'];
				//LoanType
				$params['IntrRatePerAnnu'] = $r['annual_interest_rate'];
				//LoanOSAmt
				//InstAmt
				//NumOfInst
				//FirsInst
				//FirsDueDate
				//InstDay
				//LastInst
				//InstPrd
				//TtlInstPrd
				//InstBal
				//$params['Rmrk'] = $r['Remarks'];
				if($r['status'] == "0") $params['Status'] = "Active";
				else if($r['status'] == "1") $params['Status'] = "Closed";
				
				//die(var_dump($params));
				
				$c = curl_init();
		
				//$url = "http://projects.omikrosys.com/dpapi/submit.php";
				$url = "http://46.137.243.57/dpapi/submit.php";

				if(get_option("enable_mlcb_integration"))
				{
					$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
					$url = "http://$mlcb_ip/dpapi/submit.php";

					if(get_option("enable_mlcb_direct_connection"))
						$url = site_url("dpapi/submit");

					$params['ApiKey'] = get_option('mlcb_api_key');
					$params['ApiSec'] = get_option('mlcb_api_secret');
					//flash_message("info", "new proxy server");
				}
		
				$options = array( 
					CURLOPT_RETURNTRANSFER => true,
					//CURLOPT_HEADER         => true,
					CURLOPT_FOLLOWLOCATION => true,
					CURLOPT_SSL_VERIFYHOST => false,
					CURLOPT_SSL_VERIFYPEER => false,
			
					CURLOPT_USERAGENT      => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
					//CURLOPT_VERBOSE        => true,
					CURLOPT_URL            => $url ,
					CURLOPT_SSLCERT => "mlas.pem" ,
					CURLOPT_SSLCERTPASSWD => "abcd" ,
			
					CURLOPT_POSTFIELDS => $params ,
				);
		
				curl_setopt_array($c , $options);
		
				$output = curl_exec($c);
//flash_message("info", $output);
				//ob_start(); var_dump($output); $dump = ob_get_clean();
				//flash_message("info", "output: $dump");
				$oa = json_decode($output);

				if(get_option("enable_mlcb_integration"))
				{
					if($oa->SubLonAppRes->Stt == "Failed")
					{
						flash_message("error", "Submission through new proxy server failed: ".$oa->SubLonAppRes->Err);
						//flash_message("info", $output);
					}
				}
				else
				{
					if($oa->SubmitAccountDataResult->Success == "Y")
					{
						$dp_ref = $this->db->mres($oa->SubmitAccountDataResult->DPREF);
						$sql = "UPDATE applications SET dp_ref = IF(dp_ref != '', CONCAT(dp_ref, ', ', '$dp_ref'), '$dp_ref') WHERE id = '$id'";
						if(!$this->db->query($sql))
						{
							flash_message("Failed to set DP Reference number for Account number {$r['account_number']}");
						}
						$success_accounts[] = $r['account_number'];
						//flash_message("info", "<pre>$output</pre>");
					}
					else
					{
						flash_message("error", $oa->SubmitAccountDataResult->ErrorMessage);
						flash_message("info", "<pre>".print_r($params, true)."</pre>");
						flash_message("info", "<pre>".print_r($output, true)."</pre>");
						$errors[] = $r['account_number']." - Error: ".$oa->SubmitAccountDataResult->ErrorMessage." ".print_r($oa, true);
						//flash_message("info", "<pre>".print_r($params)."</pre>");
						$failed_accounts[] = $r['account_number'];
					}
				}
				
			}
		}
		$success_count = count($success_accounts);
		$failed_count = count($failed_accounts);
		$success_accounts = implode(", ", $success_accounts);
		$failed_accounts = implode(", ", $failed_accounts);
		if($success_count) flash_message("success", "$success_count loans - [$success_accounts] submitted to DP Credit successfully.");
		if($failed_count) flash_message("error", "$failed_count loans - [$failed_accounts] failed to be submitted to DP Credit.");
		foreach($errors as $e)
		{
			flash_message("error", $e);
		}
		
		if($goback) goback();
	}

	function get_more_appinfos( $id, $appinfos = array() )
	{
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$id'");
		$eal = everything_about_loan($disbursement_id);
		 //echo '<pre>'; print_r($eal); echo '</pre>'; die;
		$dcd = get_disbursement_contact_details($disbursement_id);
		
		$empty_info = array(
			'SPR'        => "",
			'Gen'        => "",
			'EthGrp'     => "",
			//'BthDat'     => "",
			'CurEmp'     => "",
			'Spc'        => "",
			'Pos'        => "",
			'IncMon'     => "0",
			'IncPas6Mon' => "0",
			'ProOwn'     => "",
		);
		
		if($eal['b2_name'])
		{
			$appinfo = array(
				'IDNo' => $eal['b2_uid'],
				'IDNam' => $eal['b2_name'],
				'IDTyp' => $eal['b2_IDTyp'],
				'Nat' => $eal['b2_Nat'],
				'SPR' => $eal['b2_SPR'],
				'Obl' => $eal['b2_Obl'],
				'BthDat' => $eal['b2_BthDat'],
				'CurEmp' => $dcd['b2']['company'] ? $dcd['b2']['company'] : $eal['b2_CurEmp'],
				'IncMon' => $eal['b2_IncMon'],
				'IncPas6Mon' => $eal['b2_IncPas6Mon'],
				'ProTyp' => $dcd['b2']['ProTyp'],
				'AddBlk' => $eal['b2_AddBlk'],
				'AddStr' => $eal['b2_AddStr'],
				'AddUnt' => $eal['b2_AddUnt'],
				'AddBld' => $eal['b2_AddBld'],
				'AddPos' => $dcd['b2']['pincode'] ? $dcd['b2']['pincode'] : $eal['b2_AddPos'],
				'AddFul' => $dcd['b2']['address1'] ? $dcd['b2']['address1'] : $eal['b2_AddFul'],
				'Gen'    => $eal['b2_Gen'],
				'EthGrp' => $eal['b2_EthGrp'],
				'Spc'    => $eal['b2_Spc'],
				'Pos'    => $dcd['b2']['position_code'] ? $dcd['b2']['position_code'] : $eal['b2_Pos'],
				'ProOwn' => $eal['b2_ProOwn'],
				'AddCty' => $eal['b2_AddCty'],
				'ConCtyCode' => $dcd['b2']['ConCtyCode'],
				'ConNo' => $eal['b2_hand_phone'],

			);
			
			// $appinfo['AppInf']['IDTyp'] = $id_type = mlcb_id_type( $eal['b2_identification_type_name'] );
			// if($id_type == "UEN") $appinfo['AppInf'] = array_merge($appinfo['AppInf'], $empty_info);
			if($appinfo['IDTyp'] == "UEN"){
				$appinfo['BizTyp']=$this->db->get_first("SELECT mlcb_code FROM business_type WHERE id = '".$eal['b2_business_type_id']."'");
				$appinfo = array_merge($appinfo, $empty_info);
			}
			
			$appinfos[] = $appinfo;
		}
		if($eal['surety'])
		{
			$appinfo = array(
				// 'AppInf' => array(
					'IDNo' => $eal['s1_uid'],
					'IDNam' => $eal['s1_name'],
					'IDTyp' => $eal['s1_IDTyp'],
					'Nat' => $eal['s1_Nat'],
					'SPR' => $eal['s1_SPR'],
					'Obl' => $eal['s1_Obl'],
					'BthDat' => $eal['s1_BthDat'],
					'CurEmp' => $dcd['s1']['company'] ? $dcd['s1']['company'] : $eal['s1_CurEmp'],
					'IncMon' => $eal['s1_IncMon'],
					'IncPas6Mon' => $eal['s1_IncPas6Mon'],
					'ProTyp' => $eal['s1_ProTyp'],
					'AddBlk' => $eal['s1_AddBlk'],
					'AddStr' => $eal['s1_AddStr'],
					'AddUnt' => $eal['s1_AddUnt'],
					'AddBld' => $eal['s1_AddBld'],
					'AddPos' => $dcd['s1']['pincode'] ? $dcd['s1']['pincode'] : $eal['s1_AddPos'],
					'AddFul' => $dcd['s1']['address1'] ? $dcd['s1']['address1'] : $eal['s1_AddFul'],
					'Gen'    => $eal['s1_Gen'],
					'EthGrp' => $eal['s1_EthGrp'],
					'Spc'    => $eal['s1_Spc'],
					'Pos'    => $dcd['s1']['position_code'] ? $dcd['s1']['position_code'] : $eal['s1_Pos'],$eal['s1_Pos'],
					'ProOwn' => $eal['s1_ProOwn'],
					'AddCty' => $eal['s1_AddCty'],
					'ConCtyCode' => $eal['s1_ConCtyCode'],
					'ConNo' => $eal['s1_hand_phone'],
				// )
			);
			
			if($appinfo['IDTyp'] == "UEN"){
				$appinfo['BizTyp']=$this->db->get_first("SELECT mlcb_code FROM business_type WHERE id = '".$eal['s1_business_type_id']."'");
				$appinfo = array_merge($appinfo, $empty_info);
			}
			
			$appinfos[] = $appinfo;
		}
		if($eal['surety2'])
		{
			$appinfo = array(
				// 'AppInf' => array(
					'IDNo' => $eal['s2_uid'],
					'IDNam' => $eal['s2_name'],
					'IDTyp' => $eal['s2_IDTyp'],
					'Nat' => $eal['s2_Nat'],
					'SPR' => $eal['s2_SPR'],
					'Obl' => $eal['s2_Obl'],
					'BthDat' => $eal['s2_BthDat'],
					'CurEmp' => $dcd['s2']['company'] ? $dcd['s2']['company'] : $eal['s2_CurEmp'],
					'IncMon' => $eal['s2_IncMon'],
					'IncPas6Mon' => $eal['s2_IncPas6Mon'],
					'ProTyp' => $eal['s2_ProTyp'],
					'AddBlk' => $eal['s2_AddBlk'],
					'AddStr' => $eal['s2_AddStr'],
					'AddUnt' => $eal['s2_AddUnt'],
					'AddBld' => $eal['s2_AddBld'],
					'AddPos' => $dcd['s2']['pincode'] ? $dcd['s2']['pincode'] : $eal['s2_AddPos'],
					'AddFul' => $dcd['s2']['address1'] ? $dcd['s2']['address1'] : $eal['s2_AddFul'],
					'Gen'    => $eal['s2_Gen'],
					'EthGrp' => $eal['s2_EthGrp'],
					'Spc'    => $eal['s2_Spc'],
					'Pos'    => $dcd['s2']['position_code'] ? $dcd['s2']['position_code'] : $eal['s2_Pos'],$eal['s2_Pos'],
					'ProOwn' => $eal['s2_ProOwn'],
					'AddCty' => $eal['s2_AddCty'],
					'ConCtyCode' => $eal['s2_ConCtyCode'],
					'ConNo' => $eal['s2_hand_phone'],
				// )
			);
			
			if($appinfo['IDTyp'] == "UEN"){
				$appinfo['BizTyp']=$this->db->get_first("SELECT mlcb_code FROM business_type WHERE id = '".$eal['s2_business_type_id']."'");
				$appinfo = array_merge($appinfo, $empty_info);
			}
			
			$appinfos[] = $appinfo;
		}
		if($eal['s3_name'])
		{
			$appinfo = array(
				// 'AppInf' => array(
					'IDNo' => $eal['s3_uid'],
					'IDNam' => $eal['s3_name'],
					'IDTyp' => $eal['s3_IDTyp'],
					'Nat' => $eal['s3_Nat'],
					'SPR' => $eal['s3_SPR'],
					'Obl' => $eal['s3_Obl'],
					'BthDat' => $eal['s3_BthDat'],
					'CurEmp' => $dcd['s3']['company'] ? $dcd['s3']['company'] : $eal['s3_CurEmp'],
					'IncMon' => $eal['s3_IncMon'],
					'IncPas6Mon' => $eal['s3_IncPas6Mon'],
					'ProTyp' => $eal['s3_ProTyp'],
					'AddBlk' => $eal['s3_AddBlk'],
					'AddStr' => $eal['s3_AddStr'],
					'AddUnt' => $eal['s3_AddUnt'],
					'AddBld' => $eal['s3_AddBld'],
					'AddPos' => $dcd['s3']['pincode'] ? $dcd['s3']['pincode'] : $eal['s3_AddPos'],
					'AddFul' => $dcd['s3']['address1'] ? $dcd['s3']['address1'] : $eal['s3_AddFul'],
					'Gen'    => $eal['s3_Gen'],
					'EthGrp' => $eal['s3_EthGrp'],
					'Spc'    => $eal['s3_Spc'],
					'Pos'    => $dcd['s3']['position_code'] ? $dcd['s3']['position_code'] : $eal['s3_Pos'],$eal['s3_Pos'],
					'ProOwn' => $eal['s3_ProOwn'],
					'AddCty' => $eal['s3_AddCty'],
					'ConCtyCode' => $eal['s3_ConCtyCode'],
					'ConNo' => $eal['s3_hand_phone'],
				// )
			);
			
			// $appinfo['AppInf']['IDTyp'] = $id_type = mlcb_id_type( $eal['s3_identification_type_name'] );
			if($appinfo['IDTyp'] == "UEN") $appinfo = array_merge($appinfo, $empty_info);
			
			$appinfos[] = $appinfo;
		}
		if($eal['s4_name'])
		{
			$appinfo = array(
				// 'AppInf' => array(
					'IDNo' => $eal['s4_uid'],
					'IDNam' => $eal['s4_name'],
					'IDTyp' => $eal['s4_IDTyp'],
					'Nat' => $eal['s4_Nat'],
					'SPR' => $eal['s4_SPR'],
					'Obl' => $eal['s4_Obl'],
					'BthDat' => $eal['s4_BthDat'],
					'CurEmp' => $dcd['s4']['company'] ? $dcd['s4']['company'] : $eal['s4_CurEmp'],
					'IncMon' => $eal['s4_IncMon'],
					'IncPas6Mon' => $eal['s4_IncPas6Mon'],
					'ProTyp' => $eal['s4_ProTyp'],
					'AddBlk' => $eal['s4_AddBlk'],
					'AddStr' => $eal['s4_AddStr'],
					'AddUnt' => $eal['s4_AddUnt'],
					'AddBld' => $eal['s4_AddBld'],
					'AddPos' => $dcd['s4']['pincode'] ? $dcd['s4']['pincode'] : $eal['s4_AddPos'],
					'AddFul' => $dcd['s4']['address1'] ? $dcd['s4']['address1'] : $eal['s4_AddFul'],
					'Gen'    => $eal['s4_Gen'],
					'EthGrp' => $eal['s4_EthGrp'],
					'Spc'    => $eal['s4_Spc'],
					'Pos'    => $dcd['s4']['position_code'] ? $dcd['s4']['position_code'] : $eal['s4_Pos'],$eal['s4_Pos'],
					'ProOwn' => $eal['s4_ProOwn'],
					'AddCty' => $eal['s4_AddCty'],
					'ConCtyCode' => $eal['s4_ConCtyCode'],
					'ConNo' => $eal['s4_hand_phone'],
				// )
			);
			
			if($appinfo['IDTyp'] == "UEN") $appinfo = array_merge($appinfo, $empty_info);
			
			$appinfos[] = $appinfo;
		}
		
		return $appinfos;
	}
	function get_addinfos( $id, $addinfos = array() )
	{
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$id'");
		$eal = everything_about_loan($disbursement_id);
		 //echo '<pre>'; print_r($eal); echo '</pre>'; die;
		$dcd = get_disbursement_contact_details($disbursement_id);
		
		$empty_info = array(
			'SPR'        => "",
			'Gen'        => "",
			'EthGrp'     => "",
			'BthDat'     => "",
			'CurEmp'     => "",
			'Spc'        => "",
			'Pos'        => "",
			'IncMon'     => "0",
			'IncPas6Mon' => "0",
			'ProOwn'     => "",
		);

		$appinfo = array(
			'IDTyp' => $eal['b1_IDTyp'],
			'IDNo' => $eal['b1_uid'],
			'IDNam' => $eal['b_contact_person'],
			'Nat' => $this->db->get_first("SELECT dp_code FROM countries WHERE id='".$dcd['cr']['country_id']."'"),
			'SPR' => $eal['b1_SPR'],
			'ACRAPos' => $this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$dcd['cr']['acra_pos_id']."'"),
			'ProTyp' => $dcd['cr']['ProTyp'],
			
			'AddBlk' => $dcd['cr']['blk'],
			'AddStr' => $dcd['cr']['street'],
			'AddUnt' => $dcd['cr']['unit'],
			'AddBld' => $dcd['cr']['building'],
			'AddPos' => $dcd['cr']['pincode'],
			'AddFul' => $dcd['cr']['address1'],
			'AddCty' => $this->db->get_first("SELECT dp_code FROM countries WHERE id='".$dcd['cr']['country_address_id']."'"),
		);
			
		$addinfos[] = $appinfo;
		if($eal['b2_name'])
		{
			$appinfo = array(
				'IDTyp' => $eal['b2_IDTyp'],
				'IDNo' => $eal['b2_uid'],
				'IDNam' => $eal['b2_name'],
				'Nat' => $eal['b2_Nat'],
				'SPR' => $eal['b2_SPR'],
				'ACRAPos' => $this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$eal['b2_acra_pos_id']."'"),
				'ProTyp' => $eal['b2_ProTyp'],
				
				'AddBlk' => $eal['b2_AddBlk'],
				'AddStr' => $eal['b2_AddStr'],
				'AddUnt' => $eal['b2_AddUnt'],
				'AddBld' => $eal['b2_AddBld'],
				'AddPos' => $dcd['b2']['pincode'] ? $dcd['b2']['pincode'] : $eal['b2_AddPos'],
				'AddFul' => $dcd['b2']['address1'] ? $dcd['b2']['address1'] : $eal['b2_AddFul'],
				'AddCty' => $eal['b2_AddCty'],
			);
			
			// $appinfo['AddInf']['IDTyp'] = $id_type = mlcb_id_type( $eal['b2_identification_type_name'] );
			// if($id_type == "UEN") $appinfo['AddInf'] = array_merge($appinfo['AddInf'], $empty_info);
			//if($appinfo['IDTyp'] == "UEN") $appinfo = array_merge($appinfo, $empty_info);
			
			$addinfos[] = $appinfo;
		}
		if($eal['surety'])
		{
			/*
			$appinfo = array(
				// 'AddInf' => array(
					'IDNo' => $eal['s1_uid'],
					'IDNam' => $eal['s1_name'],
					'IDTyp' => $eal['s1_IDTyp'],
					'Nat' => $eal['s1_Nat'],
					'SPR' => $eal['s1_SPR'],
					'ProTyp' => $eal['s1_ProTyp'],
					'ACRAPos' => $this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$eal['s1_acra_pos_id']."'"),

					'AddBlk' => $eal['s1_AddBlk'],
					'AddStr' => $eal['s1_AddStr'],
					'AddUnt' => $eal['s1_AddUnt'],
					'AddBld' => $eal['s1_AddBld'],
					'AddPos' => $dcd['s1']['pincode'] ? $dcd['s1']['pincode'] : $eal['s1_AddPos'],
					'AddFul' => $dcd['s1']['address1'] ? $dcd['s1']['address1'] : $eal['s1_AddFul'],
					'AddCty' => $eal['s1_AddCty'],
				// )
			);
			
			
			$addinfos[] = $appinfo;
			*/
		}
		if($eal['surety2'])
		{
			/*
			$appinfo = array(
				// 'AddInf' => array(
					'IDNo' => $eal['s2_uid'],
					'IDNam' => $eal['s2_name'],
					'IDTyp' => $eal['s2_IDTyp'],
					'Nat' => $eal['s2_Nat'],
					'SPR' => $eal['s2_SPR'],
					'ProTyp' => $eal['s2_ProTyp'],
					'ACRAPos' => $this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$eal['s2_acra_pos_id']."'"),

					'AddBlk' => $eal['s2_AddBlk'],
					'AddStr' => $eal['s2_AddStr'],
					'AddUnt' => $eal['s2_AddUnt'],
					'AddBld' => $eal['s2_AddBld'],
					'AddPos' => $dcd['s2']['pincode'] ? $dcd['s2']['pincode'] : $eal['s2_AddPos'],
					'AddFul' => $dcd['s2']['address1'] ? $dcd['s2']['address1'] : $eal['s2_AddFul'],
					'AddCty' => $eal['s2_AddCty'],
				// )
			);
			
			
			$addinfos[] = $appinfo;
			*/
		}
		if($eal['s3_name'])
		{
			/*
			$appinfo = array(
				// 'AddInf' => array(
					'IDNo' => $eal['s3_uid'],
					'IDNam' => $eal['s3_name'],
					'IDTyp' => $eal['s3_IDTyp'],
					'Nat' => $eal['s3_Nat'],
					'SPR' => $eal['s3_SPR'],
					'ProTyp' => $eal['s3_ProTyp'],
					'ACRAPos' => $this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$eal['s3_acra_pos_id']."'"),
					
					'AddBlk' => $eal['s3_AddBlk'],
					'AddStr' => $eal['s3_AddStr'],
					'AddUnt' => $eal['s3_AddUnt'],
					'AddBld' => $eal['s3_AddBld'],
					'AddPos' => $dcd['s3']['pincode'] ? $dcd['s3']['pincode'] : $eal['s3_AddPos'],
					'AddFul' => $dcd['s3']['address1'] ? $dcd['s3']['address1'] : $eal['s3_AddFul'],
					'AddCty' => $eal['s3_AddCty'],
				// )
			);
			
			
			$addinfos[] = $appinfo;
			*/
		}
		if($eal['s4_name'])
		{
			/*
			$appinfo = array(
				// 'AddInf' => array(
					'IDNo' => $eal['s4_uid'],
					'IDNam' => $eal['s4_name'],
					'IDTyp' => $eal['s4_IDTyp'],
					'Nat' => $eal['s4_Nat'],
					'SPR' => $eal['s4_SPR'],
					'ProTyp' => $eal['s4_ProTyp'],
					'ACRAPos' => $this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$eal['s4_acra_pos_id']."'"),

					
					'AddBlk' => $eal['s4_AddBlk'],
					'AddStr' => $eal['s4_AddStr'],
					'AddUnt' => $eal['s4_AddUnt'],
					'AddBld' => $eal['s4_AddBld'],
					'AddPos' => $dcd['s4']['pincode'] ? $dcd['s4']['pincode'] : $eal['s4_AddPos'],
					'AddFul' => $dcd['s4']['address1'] ? $dcd['s4']['address1'] : $eal['s4_AddFul'],
					'AddCty' => $eal['s4_AddCty'],
				// )
			);
			
			if($appinfo['IDTyp'] == "UEN") $appinfo = array_merge($appinfo, $empty_info);
			
			$addinfos[] = $appinfo;
			*/
		}
		
		return $addinfos;
	}
	
	function submit_to_mlcb($id, $data, $goback = "true", $flash='1')
	{
		$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
		$url = "http://$mlcb_ip/dpapi/submit.php";

		if(get_option("enable_mlcb_direct_connection"))
			$url = site_url("dpapi/submit");

		$ApiKey = get_option('mlcb_api_key');
		$ApiSec = get_option('mlcb_api_secret');
		$registration_number = get_option("registration_number");
		//flash_message("info", "new proxy server");
		
		$ids = count($_POST['id']) ? $_POST['id'] : array($id);
		foreach($ids as $id)
		{
			//4.8
			//CHECK IF LOAN IS ALREADY SUBMITTED THEN DO NOT DO ANYTHING
			
			$dp_ref = $this->db->get_first("SELECT dp_ref FROM dp_ref_log WHERE module = 'application' AND reference_id = '$id' AND `action` != 'get_mlcb_report' ORDER BY id DESC LIMIT 1");
			if(trim($dp_ref)=='Failed' || trim($dp_ref)==''){
			
			}else{
				
				$account_number = $this->db->get_first("SELECT account_number FROM applications WHERE id = '$id' ORDER BY id DESC LIMIT 1");
				//flash_message("error", "MLCB error: "."Account Number ($account_number) already submitted to mlcb.");	
				//continue;
			}
			
			// ma.application_number as LonAppNo, 
			$sql = 
			"SELECT 
			d.date as loan_date,
			'$registration_number' as MLId, 
			ap.vt_user_id as UsrId, 
			'$ApiKey' as ApiKey, 
			'$ApiSec' as ApiSec, 
			
			ma.id as LonAppNo, ap.LonPro,
			d.account_number as LonAgrNo, 
			d.imported_LonAppNo as imported_LonAppNo, 
			'Approved' as LonAppStt, 
			date_format(d.date, '%d/%b/%Y') as LonAppDat, 
			lt.name as LonTyp, 
			lp.mlcb_code as LonPur, 
			'' as LonRsnRej, 
			IF(ma.amount,ma.amount,d.amount) as LonReqAmt, 
			(SELECT SUM(principal+interest) FROM payment_schedule WHERE application_id = ap.id AND deleted = 0) as LonPayAmt, 
			d.amount as LonPriAmt, 
			date_format(d.date, '%d/%b/%Y') as LonStrDat, 
			(SELECT date_format(date, '%d/%b/%Y') FROM payment_schedule ps WHERE d.id = ps.disbursement_id AND deleted = 0 ORDER BY date DESC LIMIT 1) as LonEndDat, 
			tf.name as LonPayPer, 
			d.interest_rate as RatNomInt, 
			d.late_interest_rate as RatLatInt, 
			'0' as FeeUpf, 
			d.late_fee as FeeLat, 
			d.acceptance_fee as FeeAdm, 
			contract_variation_fee+cheque_dishonour_fee+termination_fee as FeeOth, 
			installment_count as InsNum, 

			'MLBranch' as MLBrn, 
			'MLAddress' as MLAdd, 

			IF(b.borrower_type_id = '2', bc.incorporation_number, b.uid) as IDNo, 
			b.name as IDNam, 
			IF(b.borrower_type_id = '2', 'UEN', idt.name) as IDTyp, 
			c.dp_code as Nat, 
			IF(idt.name = 'Singapore PR No', 'YES', 'NO') as SPR, 
				'M' as Obl, b.ProTyp, b.ConCtyCode, b.hand_phone as ConNo,  
				IF(b.gender IN ('', 'M'), 'Male', IF(b.gender = 'F', 'Female', b.gender)) as Gen, 
				IF(eg.name IS NULL OR eg.name = '', 'Others', eg.name) as EthGrp, 
			date_format(b.dob, '%d/%b/%Y') as BthDat, 
				IF(b.company IS NULL OR b.company = '', '-', b.company) as CurEmp, 
				IF(b.specialisation_code IS NULL OR b.specialisation_code = '', (Select code FROM specialisations WHERE `name` = 'Others' LIMIT 1), b.specialisation_code) as Spc, 
				IF(b.position_code IS NULL OR b.position_code = '', (Select code FROM positions WHERE `name` = 'Others' LIMIT 1), b.position_code) as Pos, 
			ROUND(b.annual_income/12, 2) as IncMon, 
				ROUND(b.annual_income/12*6, 2) as IncPas6Mon, 
				IF(b.property_ownership IS NULL OR b.property_ownership = '', (Select code FROM property_ownerships WHERE `name` = 'Does not own any property' LIMIT 1), b.property_ownership) as ProOwn, 
			IF(b.blk = '', '-', b.blk) as AddBlk, 
			IF(b.street = '', '-', b.street) as AddStr, 
			IF(b.unit = '', '-', b.unit) as AddUnt, 
			IF(b.building = '', '-', b.building) as AddBld, 
			IF(b.pincode = '', '-', b.pincode) as AddPos, 
			IF(b.address1 = '', '-', b.address1) as AddFul,
			b.business_type_id,	
			IF(ca.dp_code IS NULL OR ca.dp_code = '', (Select dp_code FROM countries WHERE `country` = 'Singapore' LIMIT 1), ca.dp_code) as AddCty, d.id as did, 

			d.interest_frequency_id as interest_frequency_id
			
			FROM disbursements d 
			LEFT JOIN mlcb_applications ma ON d.mlcb_application_id = ma.id 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers b ON ap.borrower_id = b.id 
			LEFT JOIN borrowers_corporate bc ON b.id = bc.borrower_id 
			LEFT JOIN identification_types idt ON b.identification_type_id = idt.id 
			LEFT JOIN loan_types lt ON ap.loan_type_id = lt.id 
			LEFT JOIN countries c ON b.country_id = c.id 
			LEFT JOIN countries ca ON ca.id = b.country_address_id 
			LEFT JOIN loan_purposes lp ON ap.loan_purpose_id = lp.id 
			LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id 
			LEFT JOIN ethnic_group eg ON eg.id = b.ethnic_group_id 

			WHERE ap.id = '$id'";
			//die($sql);
			$result = $this->db->query($sql) or die($sql);
			$r = mysqli_fetch_assoc($result);


			//always submit annual I and LI rates
			if($r['interest_frequency_id'] == 1)
			{
				$r['RatNomInt'] = $r['RatNomInt']*365;
				$r['RatLatInt'] = $r['RatLatInt']*365;
			}
			else if($r['interest_frequency_id'] == 2)
			{
				$r['RatNomInt'] = $r['RatNomInt']*52.14;
				$r['RatLatInt'] = $r['RatLatInt']*52.14;
			}
			else if($r['interest_frequency_id'] == 3)
			{
				$r['RatNomInt'] = $r['RatNomInt']*26.07;
				$r['RatLatInt'] = $r['RatLatInt']*26.07;
			}
			else if($r['interest_frequency_id'] == 4)
			{
				$r['RatNomInt'] = $r['RatNomInt']*12;
				$r['RatLatInt'] = $r['RatLatInt']*12;
			}
			else if($r['interest_frequency_id'] == 5)
			{
				$r['RatNomInt'] = $r['RatNomInt']*1;
				$r['RatLatInt'] = $r['RatLatInt']*1;
			}


			// echo '<pre>' , print_r($r,true),'</pre>'; die;

			
			$loan_date = array_shift($r);
			
			#LonAppNo code
			$r['LonAppNo'] = $r['LonAppNo'] ? $r['LonAppNo'] : $r['LonAgrNo'];

			$mlcb_application_number_prefix = '';
			$prefix_start_date = get_option("prefix_start_date") ? get_option("prefix_start_date"): '';
			$prefix_start_account_number = get_option("prefix_start_account_number");

			if($prefix_start_account_number)
			{
				$prefix_start_application_id = $this->db->get_first("SELECT id FROM applications WHERE account_number = '$prefix_start_account_number'");
				if($id > $prefix_start_application_id){
					//changed by Prashant on 21-12-2017 to handle migrated branch data
					if(get_option("branch_data_migrated")){
						//ma.id
						$apps = $this->db->get_first("SELECT apps FROM mlcb_applications WHERE id = ".$r['LonAppNo']);
						switch($apps){
							case 'main':
								$mlcb_application_number_prefix = get_option("main_mlcb_application_number_prefix") ? get_option("main_mlcb_application_number_prefix"): '';
							break;
							case 'branch':
								$mlcb_application_number_prefix = get_option("branch_mlcb_application_number_prefix") ? get_option("branch_mlcb_application_number_prefix"): '';
								$r['LonAppNo'] = $this->db->get_first("SELECT id_old FROM mlcb_applications WHERE id = ".$r['LonAppNo']);
							break;
							default:
								$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
						}
						
					
					}else{
						$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
					}
					
				}
					//$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
			}
			else if($prefix_start_date)
			{
				$prefix_start_date = iso_date($prefix_start_date, get_option('date_input_format' , '%d-%m-%Y'));
				if(strtotime($loan_date) >= strtotime($prefix_start_date)) //old
				// if(strtotime(date('Y-m-d')) >= strtotime($prefix_start_date)) 
					//$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
					//changed by Prashant on 21-12-2017 to handle migrated branch data
					if(get_option("branch_data_migrated")){
						//ma.id
						$apps = $this->db->get_first("SELECT apps FROM mlcb_applications WHERE id = ".$r['LonAppNo']);
						switch($apps){
							case 'main':
								$mlcb_application_number_prefix = get_option("main_mlcb_application_number_prefix") ? get_option("main_mlcb_application_number_prefix"): '';
							break;
							case 'branch':
								$mlcb_application_number_prefix = get_option("branch_mlcb_application_number_prefix") ? get_option("branch_mlcb_application_number_prefix"): '';
								$r['LonAppNo'] = $this->db->get_first("SELECT id_old FROM mlcb_applications WHERE id = ".$r['LonAppNo']);
							break;
							default:
								$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
						}
					}else{
						$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
					}
				
			}
			else
			{
				//$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix");
				//changed by Prashant on 21-12-2017 to handle migrated branch data
				if(get_option("branch_data_migrated")){
						//ma.id
						$apps = $this->db->get_first("SELECT apps FROM mlcb_applications WHERE id = ".$r['LonAppNo']);
						switch($apps){
							case 'main':
								$mlcb_application_number_prefix = get_option("main_mlcb_application_number_prefix") ? get_option("main_mlcb_application_number_prefix"): '';
							break;
							case 'branch':
								$mlcb_application_number_prefix = get_option("branch_mlcb_application_number_prefix") ? get_option("branch_mlcb_application_number_prefix"): '';
								$r['LonAppNo'] = $this->db->get_first("SELECT id_old FROM mlcb_applications WHERE id = ".$r['LonAppNo']);
							break;
							default:
								$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
						}
				}else{
					$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
				}
				
			}
			
			// if(date('Y-m-d') >= $prefix_start_date)
			// 	$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
			
			$r['LonAppNo'] = $mlcb_application_number_prefix.$r['LonAppNo']; 
			$r['LonAppNo'] = $r['imported_LonAppNo'] ? $r['imported_LonAppNo'] : $r['LonAppNo'];
			
			#LonAppNo code
			
			$r['LonAgrNo'] = $mlcb_application_number_prefix.$r['LonAgrNo'];

			$r['MLAdd'] = get_option("address1");
			$r['MLAdd'] = str_replace("\n", ". ", $r['MLAdd']);
			//die($r['MLAdd']);
			
			if($this->db->get_first("select icm.name from disbursements d LEFT JOIN interest_calculation_methods icm ON icm.id = d.interest_calculation_method_id where d.application_id = '$id';") == "Rest")
			{
				$r['LonPayAmt'] = $r['LonPriAmt'];
			}

			load_helper('mlcb_code');
			if($r['IDTyp'] != 'UEN') $r['IDTyp'] = mlcb_id_type( $r['IDTyp'] );
			
			if($r['IDTyp'] == "UEN")
			{
				$r['SPR'] = "";
				$r['Gen'] = "";
				$r['EthGrp'] = "";
				$r['BthDat'] = "";
				$r['CurEmp'] = "";
				$r['Spc'] = "";
				$r['Pos'] = "";
				$r['IncMon'] = "0";
				$r['IncPas6Mon'] = "0";
				$r['ProOwn'] = "";
			}

			if($r['LonPayPer'] == "annually")
				$r['LonPayPer'] = "yearly";
			else if($r['LonPayPer'] == "payday" || $r['LonPayPer'] == "quarterly" || $r['LonPayPer'] == "semi-annually")
				$r['LonPayPer'] = "others";

			$r['LonPayPer'] = ucfirst($r['LonPayPer']);

			//(2016-01-29)Updated by Ryan.
			/* if($r['LonPur'] == "Business")
				$r['LonPur'] = "BUSINESS";
			else if($r['LonPur'] == "Education")
				$r['LonPur'] = "PEREDU";
			else if($r['LonPur'] == "Medical")
				$r['LonPur'] = "PERMED";
			else if($r['LonPur'] == "Others" || $r['LonPur'] == "Renovation" || $r['LonPur'] == "Domestic" || $r['LonPur'] == "Personal" || $r['LonPur'] == "Vehicle")
				$r['LonPur'] = "PEROTH"; */
			
			$dcd = get_disbursement_contact_details($r['did']);
			$r['CurEmp'] = $dcd['b1']['company'] ? $dcd['b1']['company'] : $r['CurEmp'];
			$r['Pos']    = $dcd['b1']['position_code'] ? $dcd['b1']['position_code'] : $r['Pos'];
			$r['AddPos'] = $dcd['b1']['pincode'] ? $dcd['b1']['pincode'] : $r['AddPos'];
			$r['AddFul'] = $dcd['b1']['address1'] ? $dcd['b1']['address1'] : $r['AddFul'];
			
			//(2016-03-23)Ryan: set the fields to empty if value is Null or empty. But only apply this code if the process is coming from edit loan
			if($this->loan_method == "edit")
			{
				if(!$r['Gen'] || $r['Gen'] == 'Select') $r['Gen'] = '';
				if(!$r['EthGrp']) $r['EthGrp'] = '';
				if(!$r['Spc']) $r['Spc'] = '';
				if(!$r['Pos']) $r['Pos'] = '';
				if(!$r['ProOwn']) $r['ProOwn'] = '';
			}
			if(!empty($r['Gen'])){
				$mystring = strtolower($r['Gen']);
				$findme   = 'fem';
				$pos = strpos($mystring, $findme);

				if ($pos === false) {
					//not found
					$r['Gen']='Male';
				} else {
					//found
					$r['Gen']='Female';
				}			
			}
			//temp fix for gender related problem
			//
			
			$appinfos = array();
			//print "<pre>";print_r($r);die();
			// $appinfos[] = array(
			$appinfo_individual = array(
					'IDNo' => $r['IDNo'],
					'IDNam' => $r['IDNam'],
					'IDTyp' => $r['IDTyp'],
					'Nat' => $r['Nat'],
					'SPR' => $r['SPR'],
					'Obl' => $r['Obl'],
					'Gen' => $r['Gen'],
					'EthGrp' => $r['EthGrp'],
					'BthDat' => $r['BthDat'],
					'CurEmp' => $r['CurEmp'],
					'Spc' => $r['Spc'],
					'Pos' => $r['Pos'],
					'IncMon' => $r['IncMon'],
					'IncPas6Mon' => $r['IncPas6Mon'],
					'ProOwn' => $r['ProOwn'],
					'ProTyp' => $r['ProTyp'],
					'AddBlk' => $r['AddBlk'],
					'AddStr' => $r['AddStr'],
					'AddUnt' => $r['AddUnt'],
					'AddBld' => $r['AddBld'],
					'AddPos' => $r['AddPos'],
					'AddFul' => $r['AddFul'],
					'AddCty' => $r['AddCty'],
					'ConCtyCode' => $r['ConCtyCode'],
					'ConNo' => $r['ConNo'],
			); 
			$appinfo_non_individual = array(
					'IDNo' => $r['IDNo'],
					'IDNam' => $r['IDNam'],
					'IDTyp' => $r['IDTyp'],
					'Nat' => $r['Nat'],
					'BizTyp' => $this->db->get_first("SELECT mlcb_code FROM business_type WHERE id = '".$r['business_type_id']."'"),
					'BthDat' => $this->db->get_first("SELECT date_format(incorporation_date, '%d/%b/%Y') as incorporation_date FROM borrowers_corporate WHERE incorporation_number = '".$r['IDNo']."'"),

					'ProTyp' => $r['ProTyp'],
					'AddBlk' => $r['AddBlk'],
					'AddStr' => $r['AddStr'],
					'AddUnt' => $r['AddUnt'],
					'AddBld' => $r['AddBld'],
					'AddPos' => $r['AddPos'],
					'AddFul' => $r['AddFul'],
					'AddCty' => $r['AddCty'],
					'ConCtyCode' => $r['ConCtyCode'],
					'ConNo' => $r['ConNo'],
			); 
			//$appinfos[] = $appinfo_individual;
			
			if($r['LonPro']=='C'){
				$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$id'");
				$eal = everything_about_loan($disbursement_id);
				$dcd = get_disbursement_contact_details($disbursement_id);
				//print "<pre>";print_r($dcd);die();
				//print "<pre>";print_r($eal);die();
				$c_r = array(
					'IDTyp' => $eal['b1_IDTyp'],
					'IDNo' => $eal['b1_uid'],
					'IDNam' => $eal['b_contact_person'],
					'Nat' => $this->db->get_first("SELECT dp_code FROM countries WHERE id='".$dcd['cr']['country_id']."'"),
					'SPR' => $eal['b1_SPR'],
					'ACRAPos' => $this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$eal['b1_acra_pos_id']."'"),
					'ProTyp' => $dcd['cr']['ProTyp'],
					
					
					'AddBlk' => $dcd['cr']['blk'],
					'AddStr' => $dcd['cr']['street'],
					'AddUnt' => $dcd['cr']['unit'],
					'AddBld' => $dcd['cr']['building'],
					'AddPos' => $dcd['cr']['pincode'],
					'AddFul' => $dcd['cr']['address1'],
					'AddCty' => $this->db->get_first("SELECT dp_code FROM countries WHERE id='".$dcd['cr']['country_address_id']."'"),
					
					'Obl' => $eal['b1_Obl'],
					'BthDat' => $eal['b1_BthDat'],
					'CurEmp' => $dcd['cr']['company'],
					'IncMon' => $eal['b1_IncMon'],
					'IncPas6Mon' => $eal['b1_IncPas6Mon'],
					
					'Gen'    => $eal['b1_Gen'],
					'EthGrp' => $eal['b1_EthGrp'],
					'Spc'    => $eal['b1_Spc'],
					'Pos'    => $eal['b1_Pos'],
					'ProOwn' => $eal['b1_ProOwn'],
					'ConCtyCode' => $dcd['cr']['ConCtyCode'],
					'ConNo' => $eal['b1_hand_phone'],
					
					
				);
				//print "<pre>"; print_r($c_r);die();
				$appinfos[] = $appinfo_non_individual;
				$appinfos[] = $c_r;
			}else{
				$appinfos[] = $appinfo_individual;
			}
			
			$appinfos = $this->get_more_appinfos( $id, $appinfos );
			

			$addinfos = $this->get_addinfos( $id, array() );
			
			
			$request_data = array(
				'MLInf' => array(
					'MLId' => $r['MLId'],
				    'UsrId' => $r['UsrId'],
				    'ApiKey' => $r['ApiKey'],
				    'ApiSec' => $r['ApiSec'],
				), 
				'LonInf' => array(
					'LonPro' => $r['LonPro'],
					'LonAppNo' => $r['LonAppNo'],
				    'LonAgrNo' => $r['LonAgrNo'],
				    'LonAppStt' => $r['LonAppStt'],
				    'LonAppDat' => $r['LonAppDat'],
				    'LonTyp' => $r['LonTyp'],
				    'LonPur' => $r['LonPur'],
				    'LonRsnRej' => $r['LonRsnRej'],
				    'LonReqAmt' => $r['LonReqAmt'],
				    'LonPriAmt' => $r['LonPriAmt'],
				    'LonPayAmt' => $r['LonPayAmt'],
				    'LonStrDat' => $r['LonStrDat'],
				    'LonEndDat' => $r['LonEndDat'],
				    'LonPayPer' => $r['LonPayPer'],
				    'RatNomInt' => $r['RatNomInt'],
				    'RatLatInt' => $r['RatLatInt'],
				    'FeeUpf' => $r['FeeUpf'],
				    'FeeLat' => $r['FeeLat'],
				    'FeeAdm' => $r['FeeAdm'],
				    'FeeOth' => $r['FeeOth'],
				    'InsNum' => $r['InsNum'],
				 //    'InsSchs' => array(
					// 	'InsSch' => array(
					// 		'InsNo' => '', 
					// 		'InsPriAmt' => '',  
					// 		'InsIntAmt' => '',  
					// 		'InsDueDat' => '',  
					// 	), 
					// ), 
					'MLBrn' => (get_option('lender_branch'))? get_option('lender_branch'): $r['MLBrn'],
		    		'MLAdd' => $r['MLAdd'],
				), 
				'AppInfs' => array('AppInf' => $appinfos)
				// 'AppInfs' => $appinfo
			);
			if($r['LonPro']=='C'){
				$request_data['AddInfs'] = $addinfos;
			}
			
			// if($r['Gen']) $request_data['AppInfs']['AppInf']['Gen'] = $r['Gen'];
			// if($r['EthGrp']) $request_data['AppInfs']['AppInf']['EthGrp'] = $r['EthGrp'];
			// if($r['Spc']) $request_data['AppInfs']['AppInf']['Spc'] = $r['Spc'];
			// if($r['Pos']) $request_data['AppInfs']['AppInf']['Pos'] = $r['Pos'];
			// if($r['ProOwn']) $request_data['AppInfs']['AppInf']['ProOwn'] = $r['ProOwn'];
			// if($r['AddCty']) $request_data['AppInfs']['AppInf']['AddCty'] = $r['AddCty'];
			
			//print_r($request_data);die();
			
			$ps = $this->db->query("SELECT id as InsNo, principal as InsPriAmt, interest as InsIntAmt, date_format(date, '%d/%b/%Y') as InsDueDat FROM payment_schedule WHERE application_id = '$id' AND deleted = 0");
			while($r = mysqli_fetch_assoc($ps))
			{
				$request_data['LonInf']['InsSchs'][] = $r;
			}

			$params = array();
			$params['function'] = "SubmitLoanApplication";
			$params['request_data'] = $request_data;
			//echo '<pre>', print_r($request_data, true), '</pre>'; die;

			$params_array = $params;
			$params = http_build_query($params);
			$c = curl_init();

			$options = array( 
				CURLOPT_RETURNTRANSFER => true,
				//CURLOPT_HEADER         => true,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_SSL_VERIFYHOST => false,
				CURLOPT_SSL_VERIFYPEER => false,
		
				CURLOPT_USERAGENT      => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
				//CURLOPT_VERBOSE        => true,
				CURLOPT_URL            => $url ,
				CURLOPT_SSLCERT => "mlas.pem" ,
				CURLOPT_SSLCERTPASSWD => "abcd" ,
		
				CURLOPT_POSTFIELDS => $params,
			);
	
			curl_setopt_array($c , $options);
	
			$output = curl_exec($c);
			// var_dump($output);
			// die();
			//ob_start(); var_dump($output); $dump = ob_get_clean();
			//flash_message("info", "output: $dump");
			//echo '<pre>', print_r($request_data, true), '</pre>';print $output;die();
			$oa = json_decode($output);
			// var_dump($oa);
			// die();
			if($oa->SubLonAppRes->Stt == "Failed")
			{
				//flash_message("error", "$output<br /><br />MLId: ".$oa->SubLonAppRes->MLId." - "."LonAppNo: ".$oa->SubLonAppRes->LonAppNo." - "."Error: ".$oa->SubLonAppRes->Err);
				//$message = "";
				// if($oa->SubLonAppRes->LonAppNo)
				// 	$message .= "LonAppNo: ".$oa->SubLonAppRes->LonAppNo;
				if($oa->SubLonAppRes->Err == "LonAppNo is mandatory.")
					$message = "LonAppNo is mandatory for every loan. Please create a MLCB loan application first and generate a report for it.";
				else if($oa->SubLonAppRes->Err == "LonAppNo is invalid.")
					$message = "LonAppNo: ".$oa->SubLonAppRes->LonAppNo." is invalid. Try downloading the report in MLCB Application page first.";
				else
					$message = $oa->SubLonAppRes->Err;

				if($flash)
				{
					flash_message("error", "MLCB error: ".$message);
					flash_message("error", "URGENT: MLCB Submission Failed. Please resubmit the loan again before 2359Hrs today. Otherwise, the loan will not be registered by MLCB.");
					//flash_message("info", "Params sent: <br /><br />".print_r($request_data, true));
				}
				else
				{
					$messages['error'] = "MLCB error: ".$message;
					$messages['error'] .= " URGENT: MLCB Submission Failed. Please resubmit the loan again before 2359Hrs today. Otherwise, the loan will not be registered by MLCB.";
					$messages['info'] = "Params sent: <br /><br />".print_r($request_data, true);
				}
				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => 'loan_application', 'module' => 'application', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));

				$dirname = HOMEPATH . "/tmp/mlcblog";
				if(!is_dir($dirname)){
					mkdir($dirname, 0777);
					chmod($dirname, 0777);
				}
				$fp = fopen($dirname.'/'.date('d_m_Y').'.log', 'a');
				fwrite($fp, '======================================================='."\r\n");
				fwrite($fp, 'Message: '.$message);
				fwrite($fp, "\r\n");
				fwrite($fp, '-------------------------------------------------------'."\r\n");
				fwrite($fp, json_encode($params_array));
				fclose($fp);

				}
			/* (2016-02-25)Ryan: 
			Some unexpected errors go here. 
			Resolves the issue where the system displays success mlcb submission when $oa is null because the $output returns an invalid json string.
			Based on my test, all issues are related to SOAP-ERROR so the code below will filter the string to get only the soap error message part.
			But added also a condition to get the first 497 characters of a long string $output value if $output is not related to soap error.
			*/
			elseif(!$oa)
			{
				if(strpos($output, 'SOAP-ERROR') !== false)
				{ 
					$start = strpos($output, 'SOAP-ERROR'); 
					$length = strpos($output, '"', $start) - $start; 
					$message = substr($output, $start, $length);
				}
				else
				{
					$message = substr($output, 0, 497) . '...';
				}

				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => 'loan_application', 'module' => 'application', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
				
				$dirname = HOMEPATH . "/tmp/mlcblog";
				if(!is_dir($dirname)){
					mkdir($dirname, 0777);
					chmod($dirname, 0777);
				}
				$fp = fopen($dirname.'/'.date('d_m_Y').'.log', 'a');
				fwrite($fp, '=======================================================');
				fwrite($fp, 'Message: '.$message);
				fwrite($fp, '-------------------------------------------------------');
				fwrite($fp, json_encode($params_array));
				fclose($fp);
					
					
				
				if($flash)
				{
					flash_message("error", $message);
					flash_message("error", "URGENT: MLCB Submission Failed. Please resubmit the loan again before 2359Hrs today. Otherwise, the loan will not be registered by MLCB.");
				}
				else
				{
					$messages['error'] = $message;
					$messages['error'] .= " URGENT: MLCB Submission Failed. Please resubmit the loan again before 2359Hrs today. Otherwise, the loan will not be registered by MLCB.";
				}
			}
			else
			{
				if($flash)
				{
					flash_message("success", "Submission to MLCB successful. Ref no.: " . $oa->SubLonAppRes->DPRef);
				}
				else
				{
					$messages['success'] = "Submission to MLCB successful. Ref no.: " . $oa->SubLonAppRes->DPRef;
				}
				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => $oa->SubLonAppRes->DPRef, 'reference_id' => $id, 'action' => 'loan_application', 'module' => 'application', 'created_at' => date('Y-m-d H:i:s'), 'params' => json_encode($params_array)));
			}
		}
		
		if($goback)
			goback();

		//die();
		return $messages;
	}
	
	function print_cautionary_letter($id, $return = false, $show_page = true)
	{
		load_helper("mpdf");
		$sql = "
		SELECT b.name as borrower, b2.name as borrower2 FROM disbursements d 
		LEFT JOIN applications a ON a.id = d.application_id 
		LEFT JOIN borrowers b ON b.id = a.borrower_id 
		LEFT JOIN co_borrowers cb ON cb.application_id = a.id 
		LEFT JOIN borrowers b2 ON cb.borrower_id = b2.id 
		WHERE d.id = '$id' 
		LIMIT 1;
		";
		// die($sql);
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) == 1)
		{
			$data = mysqli_fetch_assoc($result);
			$data['show_page'] = $show_page;
			$html = $this->load->view("pdf/cautionary_letter", $data, true);
		
			if($return) 
				return $html;
			
			$destination = "files/cautionary_letter/{$id}.pdf";
			mpdf ($destination, $html, true);
		}
		die;
	}
	function print_cautionary_letter_new($id, $return = false, $show_page = true)
	{
		
		load_helper("mpdf");
		$sql = "
		SELECT b.name as borrower, b2.name as borrower2 FROM disbursements d 
		LEFT JOIN applications a ON a.id = d.application_id 
		LEFT JOIN borrowers b ON b.id = a.borrower_id 
		LEFT JOIN co_borrowers cb ON cb.application_id = a.id 
		LEFT JOIN borrowers b2 ON cb.borrower_id = b2.id 
		WHERE d.id = '$id' 
		LIMIT 1;
		";
		// die($sql);
		$result = $this->db->query($sql);
		
		if(mysqli_num_rows($result) == 1)
		{
			$data = mysqli_fetch_assoc($result);
			$data['show_page'] = $show_page;
			$data['eal'] = everything_about_loan($id);
			
			//QV get name from DCD
			$data['borrower'] = $data['eal']['b_name'] ;
			$data['borrower2'] = $data['eal']['b2_name'] ;
			
			//print "<pre>";print_r($data['borrower']);die();
			$html = $this->load->view("pdf/cautionary_letter_4jan", $data, true);
		
			if($return) 
				return $html;
			
			$destination = "files/cautionary_letter/{$id}.pdf";
			mpdf ($destination, $html, true);
		}
		die;
	}

	//(2016-08-23)Ryan: check if there is a mlcb_report (report.pdf) file in our server.
	function has_mlcb_report()
	{
		$product_type = $_POST['type'];
		$id = $_POST['application_id'];
		
		/* need to get the mlcb application ID from disbursements so the code will know what mlcb report to download from the server */
		$ma_id = $this->db->get_first("SELECT mlcb_application_id FROM disbursements WHERE application_id = '$id'");
		
		/* default return data */
		$return = array('exists' => false);
		
		/* bail out early if there is no mlcb_application_id */
		if(!$ma_id) die( json_encode($return) );
		
		/* directory of mlcb reports in the server 
		   check if the mlcb report file exists
		  */
		$dirname = HOMEPATH . "/files/mlcb_reports";
		$pdf_filename = "$dirname/{$product_type}-mlcb_report-ma{$ma_id}.pdf";
		if(file_exists($pdf_filename))
			$return['exists'] = true;
	
		die( json_encode($return) );
	}
	
	//(2016-03-23)Ryan: download MLCB Reports
	function get_mlcb_report($id, $product_type, $track_download=0)
	{
		$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
		$url = "http://$mlcb_ip/dpapi/submit.php";

		if(get_option("enable_mlcb_direct_connection"))
			$url = site_url("dpapi/submit");

		//do not allow downloading of MB and ME reports if setting only_allow_download_mandatory_mlcb_reports is enabled
		if(get_option("only_allow_download_mandatory_mlcb_reports") && in_array($product_type, array('MB', 'ME')))
		{
			flash_message("error", "Only mandatory mlcb port is allowed to be downloaded.");
			goback();
		}
		
		$registration_number = get_option("registration_number");
		$ApiKey = get_option('mlcb_api_key');
		$ApiSec = get_option('mlcb_api_secret');
		
		$ids = count($_POST['id']) ? $_POST['id'] : array($id);
		foreach($ids as $id)
		{
			$application_id = $id;
			
			{
				$sql = "SELECT 
				ma.vt_user_id as UsrId, 
				ma.id as LonAppNo, 
				ma.amount as LonReqAmt, 
				ma.uid as IDNo, 
				ma.name as IDNam, 
				lt.name as LonTyp, 
				lp.mlcb_code as LonPur, 
				idt.name as IDTyp, 
				c.dp_code as NAT, 
				IF(idt.name = 'Singapore PR No', 'YES', 'NO') as SPR, idt.name as idt_name, 
				monthly_income as IncMon, 
				past_6m_income as IncPas6Mon, 
				property_ownership as ProOwn, d.date as loan_date , d.status 
				
				FROM disbursements d 
				LEFT JOIN applications a ON a.id = d.application_id 
				LEFT JOIN mlcb_applications ma ON ma.id = d.mlcb_application_id 
				LEFT JOIN identification_types idt ON ma.identification_type_id = idt.id 
				LEFT JOIN loan_types lt ON ma.loan_type_id = lt.id 
				LEFT JOIN countries c ON ma.country_id = c.id 
				LEFT JOIN loan_purposes lp ON ma.loan_purpose_id = lp.id 
				
				WHERE a.id = '$id';";
			}
			
			$result = $this->db->query($sql) or die($sql);
			$r = mysqli_fetch_assoc($result);
			
			//use this mlcb_app ID to save pdf data
			$ma_id = $r['LonAppNo'];
			
			
			
			//(2016-08-08) Try to get the report from this server first if the file exists.
			//If not then get it from mlcb using cURL.
			//But check first if the loan has mlcb_application linked to it.
			//29082017 - PP - disabled this to let the function always trigger a new request to MLCB
			// if($ma_id)
			// {
			// 	$dirname = HOMEPATH . "/files/mlcb_reports";
			// 	$pdf_filename = "$dirname/{$product_type}-mlcb_report-ma{$ma_id}.pdf";
			// 	if(!file_exists($dirname)) 
			// 		mkdir($dirname, 0777);
			// 	else
			// 	{
			// 		if(file_exists($pdf_filename))
			// 		{
			// 			// everytime mlcb report is downloaded, save download time 
			// 			// if($ma_id) $this->db->update_record("mlcb_applications", array('report_downloaded_at' => date('Y-m-d H:i:s')), "id = '$ma_id'");
						
			// 			load_helper("download");
			// 			force_download("{$ma_id}_MLCB_report.pdf", file_get_contents($pdf_filename));
			// 			goback();
			// 		}
			// 	}
			// }
			

			
			//if no mlcb application created, get details from applications table and borrowers table
			if(!$r['LonAppNo'])
			{
				{
					$sql = "SELECT 
					a.vt_user_id as UsrId, 
					a.account_number as LonAppNo, 
					a.amount as LonReqAmt, 
					b.uid as IDNo, 
					b.name as IDNam, 
					lt.name as LonTyp, 
					lp.mlcb_code as LonPur, 
					idt.name as IDTyp, 
					c.dp_code as NAT, 
					IF(idt.name = 'Singapore PR No', 'YES', 'NO') as SPR, 
					b.monthly_income as IncMon, 
					b.past_6m_income as IncPas6Mon, 
					property_ownership as ProOwn, d.date as loan_date, d.status, 
					b.borrower_type_id as borrower_type_id 
					
					FROM disbursements d 
					LEFT JOIN applications a ON a.id = d.application_id 
					LEFT JOIN borrowers b ON b.id = a.borrower_id 
					LEFT JOIN identification_types idt ON b.identification_type_id = idt.id 
					LEFT JOIN loan_types lt ON a.loan_type_id = lt.id 
					LEFT JOIN countries c ON b.country_id = c.id 
					LEFT JOIN loan_purposes lp ON a.loan_purpose_id = lp.id 
					
					WHERE a.id = '$id' LIMIT 1;";
					
					$result = $this->db->query($sql) or die($sql);
					$r = mysqli_fetch_assoc($result);
				}
				
				//if corr borr
				if($r['borrower_type_id'] == 2)
				{
					{
						$sql = "SELECT 
						a.vt_user_id as UsrId, 
						a.account_number as LonAppNo, 
						a.amount as LonReqAmt, 
						bc.incorporation_number as IDNo, 
						bc.company_name as IDNam, 
						lt.name as LonTyp, 
						lp.mlcb_code as LonPur, 
						'UEN' as IDTyp, 
						c.dp_code as NAT, 
						IF(idt.name = 'Singapore PR No', 'YES', 'NO') as SPR, 
						b.monthly_income as IncMon, 
						b.past_6m_income as IncPas6Mon, 
						b.borrower_type_id as borrower_type_id, 
						property_ownership as ProOwn, d.date as loan_date, d.status 
						
						FROM disbursements d 
						LEFT JOIN applications a ON a.id = d.application_id 
						LEFT JOIN borrowers b ON b.id = a.borrower_id 
						LEFT JOIN borrowers_corporate bc ON bc.borrower_id = b.id 
						LEFT JOIN identification_types idt ON b.identification_type_id = idt.id 
						LEFT JOIN loan_types lt ON a.loan_type_id = lt.id 
						LEFT JOIN countries c ON b.country_id = c.id 
						LEFT JOIN loan_purposes lp ON a.loan_purpose_id = lp.id 
						
						WHERE a.id = '$id' LIMIT 1;";
						
						$result = $this->db->query($sql) or die($sql);
						$r = mysqli_fetch_assoc($result);
					}
				}
			}

			if($r['IDTyp'] == "Singapore NRIC No" || $r['IDTyp'] == "Singapore PR No")
				$r['IDTyp'] = "NRIC";
			else if($r['IDTyp'] == "Foreign Identification Number")
				$r['IDTyp'] = "FINO";
			else if($r['IDTyp'] == "Passport No.")
				$r['IDTyp'] = "PASS";
			else if($r['IDTyp'] == "Others" || $r['IDTyp'] == "VISIT PASS")
				$r['IDTyp'] = "OPASS";
			else if($r['IDTyp'] == "Employment Pass")
				$r['IDTyp'] = "EMPL";
			else if($r['IDTyp'] == "Work Permit")
				$r['IDTyp'] = "WORK";
			else if($r['IDTyp'] == "Unique Entity No")
				$r['IDTyp'] = "UEN";

			if(!$r['ProOwn'])
				$r['ProOwn'] = "NOTOWNPP";
			
			//closed loan
			if($r['status']!='0')
			{
				flash_message("error", "Non-active loans are not allowed to download MLCB reports.");
				goback();
			}
			
			$loan_date = $r['loan_date'];
			
			$mlcb_application_number_prefix = '';
			$prefix_start_date = get_option("prefix_start_date") ? get_option("prefix_start_date"): '';
			$prefix_start_account_number = get_option("prefix_start_account_number");
			
			if($prefix_start_account_number)
			{
				$prefix_start_application_id = $this->db->get_first("SELECT id FROM applications WHERE account_number = '$prefix_start_account_number'");
				if($application_id > $prefix_start_application_id){
					//changed by Prashant on 21-12-2017 to handle migrated branch data
					if(get_option("branch_data_migrated")){
						$apps = $this->db->get_first("SELECT apps FROM applications WHERE id = '$id'");
						switch($apps){
							case 'main':
								$mlcb_application_number_prefix = get_option("main_mlcb_application_number_prefix") ? get_option("main_mlcb_application_number_prefix"): '';
							break;
							case 'branch':
								$mlcb_application_number_prefix = get_option("branch_mlcb_application_number_prefix") ? get_option("branch_mlcb_application_number_prefix"): '';
							break;
							default:
								$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
						}
						
					}else{
						$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
					}
				
				}
					//$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
			}
			else if($prefix_start_date)
			{
				$prefix_start_date = iso_date($prefix_start_date, get_option('date_input_format' , '%d-%m-%Y'));
				if(strtotime($loan_date) >= strtotime($prefix_start_date)){
					//changed by Prashant on 21-12-2017 to handle migrated branch data
					if(get_option("branch_data_migrated")){
						$apps = $this->db->get_first("SELECT apps FROM applications WHERE id = '$id'");
						switch($apps){
							case 'main':
								$mlcb_application_number_prefix = get_option("main_mlcb_application_number_prefix") ? get_option("main_mlcb_application_number_prefix"): '';
							break;
							case 'branch':
								$mlcb_application_number_prefix = get_option("branch_mlcb_application_number_prefix") ? get_option("branch_mlcb_application_number_prefix"): '';
							break;
							default:
								$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
						}
					}else{
						$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
					}
				
				}
					//$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
			}
			else
			{
				//$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix");
				//changed by Prashant on 21-12-2017 to handle migrated branch data
				if(get_option("branch_data_migrated")){
					$apps = $this->db->get_first("SELECT apps FROM applications WHERE id = '$id'");
					switch($apps){
						case 'main':
							$mlcb_application_number_prefix = get_option("main_mlcb_application_number_prefix") ? get_option("main_mlcb_application_number_prefix"): '';
						break;
						case 'branch':
							$mlcb_application_number_prefix = get_option("branch_mlcb_application_number_prefix") ? get_option("branch_mlcb_application_number_prefix"): '';
						break;
						default:
							$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
					}
				}else{
					$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
				}
				
			}
			if(get_option("branch_data_migrated")){
				$r['LonAppNo']=rtrim($r['LonAppNo'],'BR');
			}
			
			$r['LonAppNo'] = $mlcb_application_number_prefix.$r['LonAppNo'];
			
			//hardcode IncMon and IncPas6Mon
			$r['IncMon'] = 1000;
			$r['IncPas6Mon'] = 6000;
			
			$request_data = array(
				'MLInf' => array(
					'MLId' => $registration_number,
				    'ApiKey' => $ApiKey,
				    'ApiSec' => $ApiSec,
				    'UsrId' => $r['UsrId'],
				), 
				'ReqInf' => array(
					'ProCod' => $product_type,
				    'IDNo' => $r['IDNo'],
				    'IDNam' => $r['IDNam'],
				    'IDTyp' => $r['IDTyp'],
				    'Nat' => $r['NAT'],
				    'SPR' => $r['SPR'],
				    'LonAppNo' => $r['LonAppNo'],
				    'LonTyp' => $r['LonTyp'],
				    'LonPur' => $r['LonPur'],
				    'LonReqAmt' => $r['LonReqAmt'],
				    'IncMon' => $r['IncMon'],
				    'IncPas6Mon' => $r['IncPas6Mon'],
				    'ProOwn' => $r['ProOwn'],
				),   
			);
			
			$params['function'] = "GetMLCBReport";
			$params['request_data'] = $request_data;

			$params_array = $params;
			$params = http_build_query($params);

			$c = curl_init();

			$options = array( 
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_SSL_VERIFYHOST => false,
				CURLOPT_SSL_VERIFYPEER => false,
				CURLOPT_USERAGENT      => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
				CURLOPT_URL            => $url ,
				CURLOPT_SSLCERT => "mlas.pem" ,
				CURLOPT_SSLCERTPASSWD => "abcd" ,
				CURLOPT_POSTFIELDS => $params,
			);
	
			curl_setopt_array($c , $options);
	
			$output = curl_exec($c);
			
			$oa = json_decode($output);
			
			if($oa->GetMLCBRes->Res)
			{
				/* If the loan has mlcb_application */
				if($ma_id)
				{
					//(2016-08-05) Ryan: parse base64 pdf to get borrower details and save it to DB.
					load_helper("mlcb_report");
					$mlcb_report = new mlcb_report( $oa->GetMLCBRes->Res );
					$mlcb_report->collect_details();
					$data = $mlcb_report->filter_details();
					$borrower_id = $this->db->get_first("SELECT borrower_id FROM mlcb_applications WHERE id = '$ma_id'");
					$mlcb_report->save_to_borrower( $borrower_id, $data );
				
					//(2016-08-08) Ryan: dump the file to server. Meaning store the PDF report to the server.
					file_put_contents($pdf_filename, base64_decode($oa->GetMLCBRes->Res));
				
					/* everytime mlcb report is downloaded, save download time */
					// $this->db->update_record("mlcb_applications", array('report_downloaded_at' => date('Y-m-d H:i:s')), "id = '$ma_id'");
				}
				
				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => 0, 'reference_id' => $id, 'action' => 'get_mlcb_report', 'module' => 'application', 'created_at' => date('Y-m-d H:i:s'), 'params' => json_encode($params_array)));
				
				load_helper("download");
				force_download("{$ma_id}_MLCB_report.pdf", base64_decode($oa->GetMLCBRes->Res));
			}
			else
			{
				flash_message("error", "Failed. ".$oa->GetMLCBRes->Ord->Err);
				flash_message("info", print_r($request_data, true));
				
				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => 'get_mlcb_report', 'module' => 'application', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $oa->GetMLCBRes->Ord->Err, 'params' => json_encode($params_array)));
			}
			
			goback();
		}
	}
	
	function download_existing_report($id, $check_only = false)
	{
		/* Get the MLCB application ID */
		{
			$sql = "SELECT ma.id 
			FROM disbursements d 
			LEFT JOIN applications a ON a.id = d.application_id 
			LEFT JOIN mlcb_applications ma ON ma.id = d.mlcb_application_id 
			WHERE a.id = '$id';";
		}
		if(get_option("branch_data_migrated")){
			
			$apps = $this->db->get_first("SELECT apps FROM applications WHERE id = '$id'");
			switch($apps){
				case 'main':
					$sql = "SELECT ma.id 
					FROM disbursements d 
					LEFT JOIN applications a ON a.id = d.application_id 
					LEFT JOIN mlcb_applications ma ON ma.id = d.mlcb_application_id 
					WHERE a.id = '$id';";
				break;
				case 'branch':
						$sql = "SELECT ma.id 
						FROM disbursements d 
						LEFT JOIN applications a ON a.id = d.application_id 
						LEFT JOIN mlcb_applications ma ON ma.id_old = d.mlcb_application_id 
						WHERE ma.application_number='branch' and a.id = '$id';";
				break;
				default:
					$sql = "SELECT ma.id 
					FROM disbursements d 
					LEFT JOIN applications a ON a.id = d.application_id 
					LEFT JOIN mlcb_applications ma ON ma.id = d.mlcb_application_id 
					WHERE a.id = '$id';";
			}
		}
		
		$ma_id = $this->db->get_first($sql);
		
		$mlcb_application = $this->load->controller('mlcb_application');
		$mlcb_application->download_existing_report($ma_id, $check_only);
		
		die;
	}
	
	/* deprecated 11012015 
	function get_mlcb_report($id) 
	{
		$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
	 	$url = "http://$mlcb_ip/dpapi/submit.php";

	 	if(get_option("enable_mlcb_direct_connection"))
			$url = site_url("dpapi/submit");
			
		$ApiKey = get_option('mlcb_api_key');
		$ApiSec = get_option('mlcb_api_secret');
		$registration_number = get_option("registration_number");
		$registration_number = "201016188D";
		//flash_message("info", "new proxy server");

		$ids = count($_POST['id']) ? $_POST['id'] : array($id);
		foreach($ids as $id)
		{	
			$sql = 
			"SELECT 
			'$registration_number' as MLId, 
			ap.vt_user_id as UsrId, 
			'$ApiKey' as ApiKey, 
			'$ApiSec' as ApiSec, 
			
			d.account_number as LonAppNo, 
			lt.name as LonTyp, 
			lp.name as LonPur, 
			d.amount as LonReqAmt, 

			b.uid as IDNo, 
			b.name as IDNam, 
			idt.name as IDTyp, 
			c.dp_code as NAT, 
			IF(idt.name = 'Singapore PR No', 'YES', 'NO') as SPR, 
				'M' as Obl, 
				IF(b.gender = '', 'Male', b.gender) as Gen, 
				'Others' as EthGrp, 
			date_format(b.dob, '%d/%b/%Y') as BthDat, 
				'-' as CurEmp, 
				'OTHERS' as Spc, 
				'OTHERS' as Pos, 
			ROUND(b.annual_income/12, 2) as IncMon, 
				ROUND(b.annual_income/12*6, 2) as IncPas6Mon, 
				'NOTOWNPP' as ProOwn


			
			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers b ON ap.borrower_id = b.id 
			LEFT JOIN identification_types idt ON b.identification_type_id = idt.id 
			LEFT JOIN loan_types lt ON ap.loan_type_id = lt.id 
			LEFT JOIN countries c ON b.country_id = c.id 
			LEFT JOIN loan_purposes lp ON ap.loan_purpose_id = lp.id 
			LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id 

			WHERE ap.id = '$id'";
			$result = $this->db->query($sql) or die($sql);
			$r = mysqli_fetch_assoc($result);

			if($r['IDTyp'] == "Singapore NRIC No" || $r['IDTyp'] == "Singapore PR No")
				$r['IDTyp'] = "NRIC";
			else if($r['IDTyp'] == "Foreign Identification Number")
				$r['IDTyp'] = "FINO";
			else if($r['IDTyp'] == "Passport No.")
				$r['IDTyp'] = "PASS";
			else if($r['IDTyp'] == "Others" || $r['IDTyp'] == "VISIT PASS")
				$r['IDTyp'] = "OPASS";

			if($r['LonPur'] == "Business")
				$r['LonPur'] = "BUSINESS";
			else if($r['LonPur'] == "Education")
				$r['LonPur'] = "PEREDU";
			else if($r['LonPur'] == "Medical")
				$r['LonPur'] = "PERMED";
			else if($r['LonPur'] == "Others" || $r['LonPur'] == "Renovation" || $r['LonPur'] == "Domestic" || $r['LonPur'] == "Personal" || $r['LonPur'] == "Vehicle")
				$r['LonPur'] = "PEROTH";

			$request_data = array(
				'MLInf' => array(
					'MLId' => $r['MLId'],
				    'UsrId' => $r['UsrId'],
				    'ApiKey' => $r['ApiKey'],
				    'ApiSec' => $r['ApiSec'],
				), 
				'ReqInf' => array(
					'ProCod' => 'BM',
				    'IDNo' => $r['IDNo'],
				    'IDNam' => $r['IDNam'],
				    'IDTyp' => $r['IDTyp'],
				    'Nat' => $r['NAT'],
				    'SPR' => $r['SPR'],
				    'LonAppNo' => $r['LonAppNo'],
				    'LonTyp' => $r['LonTyp'],
				    'LonPur' => $r['LonPur'],
				    'LonReqAmt' => $r['LonReqAmt'],
				    'IncMon' => $r['IncMon'],
				    'IncPas6Mon' => $r['IncPas6Mon'],
				    'ProOwn' => $r['ProOwn'],
				),   
			);

			$params['function'] = "GetMLCBReport";
			$params['request_data'] = $request_data;

			$params = http_build_query($params);

			$c = curl_init();

			$options = array( 
				CURLOPT_RETURNTRANSFER => true,
				//CURLOPT_HEADER         => true,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_SSL_VERIFYHOST => false,
				CURLOPT_SSL_VERIFYPEER => false,
		
				CURLOPT_USERAGENT      => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
				//CURLOPT_VERBOSE        => true,
				CURLOPT_URL            => $url ,
				CURLOPT_SSLCERT => "mlas.pem" ,
				CURLOPT_SSLCERTPASSWD => "abcd" ,
		
				CURLOPT_POSTFIELDS => $params,
			);
	
			curl_setopt_array($c , $options);
	
			$output = curl_exec($c);
			//var_dump($output);
			//die();
			//ob_start(); var_dump($output); $dump = ob_get_clean();
			//flash_message("info", "output: $dump");
			
			$oa = json_decode($output);
			//var_dump($oa);
			//die();
			if($oa->GetMLCBRes->Res)
			{
				load_helper("download");
				force_download("report.pdf", base64_decode($oa->GetMLCBRes->Res));
			}
			else
			{
				flash_message("error", "Failed, Haha!");
			}
			goback();
		}
	} */

	//submit loans from last 30 days to DP
	function monthly_dp_submission()
	{
		if(get_option('enable_auto_dp_submission') == "1" AND get_option("monthly_dp_submission") == "1" AND $_SERVER['HTTP_HOST'] != 'localhost' AND !stristr($_SERVER['HTTP_HOST'] , '192.168'))
		{
			$sql = "SELECT id FROM applications WHERE date >= CURDATE() - INTERVAL 30 DAY AND dp_ref = ''";
			$result = $this->db->query($sql);
			if(mysqli_num_rows($result) > 0)
			{
				while($r = mysqli_fetch_assoc($result))
				{
					$this->submit_to_dp($r['id'], array(), false);
				}
			}
		}
		else if (!get_option('enable_auto_dp_submission'))
		{
			die("Auto DP Submission not enabled");
		}
		else if(!get_option("monthly_dp_submission"))
		{
			die("Monthly DP submission not enabled");
		}
	}

	//code by Manoj
	//code for ticket starts here
	function add_osticket($username,$subject,$comment,$email='',$file='',$img){
		$key = $this->db->get_first("select value FROM options WHERE `name` = 'osticket_key' LIMIT 1");
		$support_api_url = get_option("support_api_url");
		$config = array(
        //'url'=> $support_api_url.'support/api/tickets.json',
		'url'=> $support_api_url.'support/api_ost.php',
        'key'=> "$key"
        );
        //print_r($config); die();
		$data = array(
		    'name'      =>      $username,
		    'email'     =>      $email,
		    'subject'   =>      $subject,
		    'message'   =>      $comment,
		    'ip'        =>      $_SERVER['REMOTE_ADDR'],
		    'attachments' => array(),
		);

		function_exists('curl_version') or die('CURL support required');
		function_exists('json_encode') or die('JSON support required');
		if($file!='' && is_file($file)){
		$data['attachments'][] =
		array($img =>
		        'data:application/pdf;base64,' .
		            base64_encode(file_get_contents($file)));
		set_time_limit(30);
		}

		#curl post
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $config['url']);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($ch, CURLOPT_USERAGENT, 'osTicket API Client v1.7');
		curl_setopt($ch, CURLOPT_HEADER, FALSE);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Expect:', 'X-API-Key: '.$config['key']));
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, FALSE);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		$result=curl_exec($ch);
		$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		if ($code != 201)
		    throw new Exception('Unable to create ticket: '.$result);

		$ticket_id = (int) $result;
		return $ticket_id;
	}//end function 

	function showalltickets_old(){
		$ticket_id='';
		$support_api_url = get_option("support_api_url");
		$ticketlist = $support_api_url."api/ticketlist";
		//$ticketres = "http://127.0.0.1/api/ticketresponse";
		$user_id =  session_get('uid');
		$result = $this->db->query("select ticket_id FROM support WHERE `user_id` = $user_id order by id desc");
		if(mysqli_num_rows($result) >0){
			$ticket_id='';
			while($r = mysqli_fetch_assoc($result))
			{
				$ticket_id .= $r['ticket_id'].",";
			}

			if($ticket_id!=''){
				$ticket_id = rtrim($ticket_id,',');
				
			}
			
		}
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $ticketlist.'?ticketno='.$ticket_id);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$response = curl_exec($ch);
		$response = json_decode($response);
		$m=array();
		$r=array();
		if(count($response)>0){
			
			$m=$response;
			$r = $m;
			foreach(array_keys($response) as $key) {
			    if($response[$key]->type=='R' || $response[$key]->flags=='64'){
			        unset($m[$key]);
			    }
			    if($response[$key]->type=='M' && $response[$key]->flags=='1'){
			        unset($r[$key]);
				}
			}
		}

	$this->load->view("showtickets",array('ticket_id' => $ticket_id,'ticketlist' => $ticketlist,'response' => $response, 'm' => $m, 'r' => $r));
	}//end of function

	function showalltickets($rowno=0){
		// Row per page
		$per_page = 20;

		// Row position
		if($rowno != 0){
			$rowno = ($rowno-1) * $per_page;
		}

		$support_api_url = get_option("support_api_url");

		$ticket_id='';
		$ticketlist =  $support_api_url."api/supportticketlistall";
		//$ticketres = "http://127.0.0.1/api/ticketresponse";
		$user_id =  session_get('uid');

		$roles = session_get('role_label');
		if(strpos($roles, "admin") !== false || session_get('username') == "root") {
			$result = $this->db->query("select ticket_id FROM support order by id desc");
		}
		else {
			$result = $this->db->query("select ticket_id FROM support WHERE `user_id` = $user_id order by id desc");
		}
		if(mysqli_num_rows($result) >0){
			$ticket_id='';
			while($r = mysqli_fetch_assoc($result))
			{
				$ticket_id .= $r['ticket_id'].",";
			}
			if($ticket_id!=''){
				$ticket_id = rtrim($ticket_id,',');
			}
		}
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $ticketlist.'?ticketno='.$ticket_id);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$response = curl_exec($ch);
		$response = json_decode($response);
		$m=array();
		$r=array();
		if(count($response)>0){
			$m=$response;
			$r = $m;
			foreach(array_keys($response) as $key) {
			    if($response[$key]->type=='R' || $response[$key]->flags=='64'){
			        unset($m[$key]);
			    }
			    if($response[$key]->type=='M' && $response[$key]->flags=='1'){
			        unset($r[$key]);
				}
			}
		}
		$total_rows = count($m);

		// Calculate the total number of pages
		$total_pages = ceil($total_rows / $per_page);
		if ($total_pages == 1) {
			$rowno = 0;
		}
		else {
			$rowno = $rowno;
		}

		$ticketlist2 = $support_api_url."api/supportticketlist";
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $ticketlist2.'?ticketno='.$ticket_id.'&pageNo='.$rowno.'&perPage='.$per_page);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$response = curl_exec($ch);
		$response = json_decode($response);
		$m=array();
		$r=array();
		if(count($response)>0){
			$m=$response;
		}
		//print '<pre>'; print_r($response); 

		$nrc_array = array();
		foreach($response as $k => $val) {
			$support_reply = $this->db->query("SELECT id, read_flag FROM support_tickets_reply WHERE thread_id = '".$val->thread_id."'");
			$support_reply_count = (mysqli_num_rows($support_reply));
			$read_count = $this->db->get_first("SELECT COUNT(id) FROM support_tickets_reply WHERE thread_id = '".$val->thread_id."' AND read_flag=1");
			if(mysqli_num_rows($support_reply) >0){
				while($r = mysqli_fetch_assoc($support_reply))
				{
					$read_flag = $r['read_flag'];
					$r_flag = ($r['read_flag'] == 1 ) ? 1 : 0 ;
				}
			}
			else {
				$r_flag = 0;
			}

			if($val->reply_cnt==0 && $support_reply_count==0) {
				$nrc_array['read_flag'][] = 0;
			}
			if($val->reply_cnt>0 && $r_flag==1) {
				$nrc_array['read_flag'][] = 0;
			}
			if($val->reply_cnt>0 && $r_flag==0) {
				$nrc_array['read_flag'][] = 1;
			}

			$support_read_count =  $support_reply_count - $read_count;
			$new_reply_count = ($val->reply_cnt-$support_reply_count)  + ($support_reply_count - $read_count);

			$ticketlist3 = $support_api_url."api/getTicketsByThreadId";
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $ticketlist3.'?thread_id='.$val->thread_id);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			$threads = curl_exec($ch);
			$threads = json_decode($threads);
			//print '<pre>'; print_r($threads);
			foreach($threads as $v) {
				$thread_entry_id = $v->id;
				$thread_entry = $this->db->get_first("select thread_entry_id FROM support_tickets_reply WHERE thread_entry_id = '".$thread_entry_id."'");
				if($thread_entry != $thread_entry_id && $v->flags != 1 && $v->flags != 128) {
					$qr = $this->db->query("INSERT INTO support_tickets_reply(thread_entry_id, thread_id, ticket_number, user_id, read_flag) VALUES('$thread_entry_id', '$val->thread_id', '$val->ticket_id', '$user_id', 0)");
				}
			}

			$nrc_array['reply_count'][] = $val->reply_cnt;
			$nrc_array['new_reply_count'][] = $new_reply_count;
		}

		$this->load->view("supporttickets", array('ticket_id' => $ticket_id,'ticketlist' => $ticketlist,'response' => $response, 'm' => $m, 'r' => $r, 'total_rows' => $total_rows, 'total_pages' => $total_pages, 'nrc_array' => $nrc_array));
	}

	function supportTicketsPagination($rowno=0){
		// Row per page
		$per_page = 20;

		// Row position
		if($rowno != 0){
			$page = $rowno;
			$rowno = ($rowno-1) * $per_page;
		}

		$support_api_url = get_option("support_api_url");

		// All records count
		$ticket_id='';
		$ticketlist = $support_api_url."api/supportticketlistall";
		//$ticketres = "http://127.0.0.1/api/ticketresponse";
		$user_id =  session_get('uid');

		$roles = session_get('role_label');
		if(strpos($roles, "admin") !== false || session_get('username') == "root") {
			$result = $this->db->query("select ticket_id FROM support order by id desc");
		}
		else {
			$result = $this->db->query("select ticket_id FROM support WHERE `user_id` = $user_id order by id desc");
		}
		if(mysqli_num_rows($result) >0){
			$ticket_id='';
			while($r = mysqli_fetch_assoc($result))
			{
				$ticket_id .= $r['ticket_id'].",";
			}
			if($ticket_id!=''){
				$ticket_id = rtrim($ticket_id,',');
			}
		}

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $ticketlist.'?ticketno='.$ticket_id);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$response = curl_exec($ch);
		$response = json_decode($response);
		$m=array();
		$r=array();
		if(count($response)>0){
			$m=$response;
		}
		$total_rows = count($m);

		$slno = $rowno+1;

		$ticketlist2 = $support_api_url."api/supportticketlist";
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $ticketlist2.'?ticketno='.$ticket_id.'&pageNo='.$rowno.'&perPage='.$per_page);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$response = curl_exec($ch);
		$response = json_decode($response);
		$m=array();
		$r=array();
		if(count($response)>0){
			$m=$response;
		}

		$nrc_array = array();
		foreach($response as $val) {
			$support_reply = $this->db->query("SELECT id, read_flag FROM support_tickets_reply WHERE thread_id = '".$val->thread_id."'");
			$support_reply_count = (mysqli_num_rows($support_reply));
			$read_count = $this->db->get_first("SELECT COUNT(id) FROM support_tickets_reply WHERE thread_id = '".$val->thread_id."' AND read_flag=1");
			if(mysqli_num_rows($support_reply) >0){
				while($r = mysqli_fetch_assoc($support_reply))
				{
					$read_flag = $r['read_flag'];
					$r_flag = ($r['read_flag'] == 1 ) ? 1 : 0 ;
				}
			}
			else {
				$r_flag = 0;
			}

			if($val->reply_cnt==0 && $support_reply_count==0) {
				$nrc_array['read_flag'][] = 0;
			}
			if($val->reply_cnt>0 && $r_flag==1) {
				$nrc_array['read_flag'][] = 0;
			}
			if($val->reply_cnt>0 && $r_flag==0) {
				$nrc_array['read_flag'][] = 1;
			}

			$support_read_count =  $support_reply_count - $read_count;
			$new_reply_count = ($val->reply_cnt-$support_reply_count)  + ($support_reply_count - $read_count);

			$ticketlist3 = $support_api_url."api/getTicketsByThreadId";
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $ticketlist3.'?thread_id='.$val->thread_id);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			$threads = curl_exec($ch);
			$threads = json_decode($threads);
			//print '<pre>'; print_r($threads);
			foreach($threads as $v) {
				$thread_entry_id = $v->id;
				$thread_entry = $this->db->get_first("select thread_entry_id FROM support_tickets_reply WHERE thread_entry_id = '".$thread_entry_id."'");
				if($thread_entry != $thread_entry_id && $v->flags != 1 && $v->flags != 128) {
					$qr = $this->db->query("INSERT INTO support_tickets_reply(thread_entry_id, thread_id, ticket_number, user_id, read_flag) VALUES('$thread_entry_id', '$val->thread_id', '$val->ticket_id', '$user_id', 0)");
				}
			}

			$nrc_array['reply_count'][] = $val->reply_cnt;
			$nrc_array['new_reply_count'][] = $new_reply_count;
		}

		// Calculate the total number of pages
		$total_pages = ceil($total_rows / $per_page);
		if ($total_pages == 1) {
			$rowno = 0;
		}
		else {
			$rowno = $rowno;
		}

		if($page == $total_pages)
			$slMax = $total_rows - (($page-1)*$per_page);
		else
			$slMax = $per_page;

		$n=0;
		$vTable = '<table class="table table-hover"><thead>';
		$vTable .= '<tr><th style="width: 5%;">#</th><th style="width: 10%;">Ticket ID</th><th style="width: 55%;">Title</th><th style="width: 15%;">Status</th><th style="width: 15%;">Created on</th></tr></thead><tbody>';
		for($k=0;$k<$slMax;$k++) {
			$ticketlist3 = $support_api_url."api/getThreadsByThreadId";
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $ticketlist3.'?thread_id='.$m[$k]->thread_id);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			$threads = curl_exec($ch);
			$threads = json_decode($threads);
			//print '<pre>'; print_r($threads); //exit;
			$status = ($m[$k]->status_id == 1) ? 'label-danger' : 'label-success';
			$statusV = ($m[$k]->status_id == 1) ? 'Open' : 'Closed';
			$vTable .= '<tr>
							<td>'.($slno).'</td><td>'.$m[$k]->ticket_id.'</td>
							<td>
								<div class="panel-group" id="faqAccordion" style="margin-bottom:0px;">
									<div class="panel-default">
										<div class="panel-heading accordion-toggle question-toggle collapsed" style="padding:0px 0px;" data-toggle="collapse" data-parent="#faqAccordion" data-target="#question'.$k.'" aria-expanded="false">
											<h4 class="panel-title"><a href="javascript:void(0);" class="ing" onclick="setFlagRead(\''.$m[$k]->thread_id.'\',\''.$nrc_array['new_reply_count'][$n].'\');" >'.$m[$k]->title.'</a></h4>
										</div>
										<div id="question'.$k.'" class="panel-collapse collapse" style="height: 0px;" aria-expanded="false">
											<div class="panel-body">';
												foreach($threads as $v) {
													if($v->flags == 1) {
														$vTable .= '<p>Description: '.$v->body.'</p>';
													}
												}
												$reply_count=0;
												foreach($threads as $v) {
													if($v->flags != 1 && $v->flags != 128 ) {
														$chk = 1;
														$bc = '#bce8f1';
														$bgc = '#d9edf7';
														$c = '#31708f';
														if($v->type == 'M'){
															$bc = '#ffab40';
															$bgc = '#fff3e0';
															$c = '#e65100';
														}
														if($v->type == 'R')
															$reply_count++;

													$vTable .= '<h5><span style="padding: 3px; border-color: '.$bc.'; background-color: '.$bgc.'; color: '.$c.';">'.$v->created.'</span> <span>'.$v->body.'</span></h5>';
													}
													$repl = ($reply_count==0) ? 'No Reply' : ($reply_count==1) ? $reply_count.' reply' : $reply_count.' replies';
												}
											//	if($m[$k]->status_id == 1) {
										$vTable .= 	'<div>
														<form method="post" action="addreply" enctype="multipart/form-data">	
															<textarea style="margin-left: 6px;margin-top: 10px;width: 80%;height: 150px;" placeholder="Type your reply here" name="body"></textarea>
															<input type="hidden" name="thread_id" value="'.$m[$k]->thread_id.'">
															<input type="hidden" name="user_id" value="'.$m[$k]->user_id.'">
															<button style="margin-left: 6px; margin-top: 5px; border: 1px solid #dff0d8;color: #3c763d; background-color: #dff0d8; padding: 5px;" id="postreply">Post Reply</button>
														</form>
													</div>';
											//	}
						    $vTable .= 		'</div>';
							$vTable .= 	'</div>
									</div>
									<div>
										<span class="reply">'.$repl.'</span>';
										if($nrc_array['new_reply_count'][$n] > 0) {
											$vTable .= 	'<span class="count"  style="margin-left: 4px;">'.$nrc_array['new_reply_count'][$n].'</span>';
										}
							$vTable .='</div>
								</div>
							</td>
							<td><span class="label '.$status.' ">'.$statusV.'</span></td>
							<td>'.date('d-m-Y', strtotime($m[$k]->created)).'</td>
						</tr>';
			$slno++;
			$n++;
		}
		$vTable .= '</tbody></thead></table>';
		echo $vTable;
	}

	function searchTickets($rowno=0){
		$search_term = trim($_POST['search_term']);

		// Row per page
		$per_page = 20;

		// Row position
		if($rowno != 0){
			$rowno = ($rowno-1) * $per_page;
		}

		$support_api_url = get_option("support_api_url");

		$ticket_id='';
		$ticketlist = $support_api_url."api/supportSearchTicketsAll/";
		//$ticketres = "http://127.0.0.1/api/ticketresponse";
		$user_id =  session_get('uid');

		$roles = session_get('role_label');
		if(strpos($roles, "admin") !== false || session_get('username') == "root") {
			$result = $this->db->query("select ticket_id FROM support order by id desc");
		}
		else {
			$result = $this->db->query("select ticket_id FROM support WHERE `user_id` = $user_id order by id desc");
		}
		if(mysqli_num_rows($result) >0){
			$ticket_id='';
			while($r = mysqli_fetch_assoc($result))
			{
				$ticket_id .= $r['ticket_id'].",";
			}
			if($ticket_id!=''){
				$ticket_id = rtrim($ticket_id,',');
			}
		}
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $ticketlist.'?ticketno='.$ticket_id.'&term='.$search_term);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$response = curl_exec($ch);
		$response = json_decode($response);

		$m=array();
		$r=array();
		if(count($response)>0){
			$m=$response;
			$r = $m;
			foreach(array_keys($response) as $key) {
			    if($response[$key]->type=='R' || $response[$key]->flags=='64'){
			        unset($m[$key]);
			    }
			    if($response[$key]->type=='M' && $response[$key]->flags=='1'){
			        unset($r[$key]);
				}
			}
		}
		$total_rows = count($m);

		// Calculate the total number of pages
		$total_pages = ceil($total_rows / $per_page);
		if ($total_pages == 1) {
			$rowno = 0;
		}
		else {
			$rowno = $rowno;
		}

		$ticketlist2 = $support_api_url."api/supportSearchTicketsList/";
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $ticketlist2.'?ticketno='.$ticket_id.'&term='.$search_term.'&pageNo='.$rowno.'&perPage='.$per_page);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$response = curl_exec($ch);
		$response = json_decode($response);
		$m=array();
		$r=array();
		if(count($response)>0){
			$m=$response;
		}

		$nrc_array = array();
		foreach($response as $val) {
			$support_reply = $this->db->query("SELECT id, read_flag FROM support_tickets_reply WHERE thread_id = '".$val->thread_id."'");
			$support_reply_count = (mysqli_num_rows($support_reply));
			$read_count = $this->db->get_first("SELECT COUNT(id) FROM support_tickets_reply WHERE thread_id = '".$val->thread_id."' AND read_flag=1");
			if(mysqli_num_rows($support_reply) >0){
				while($r = mysqli_fetch_assoc($support_reply))
				{
					$read_flag = $r['read_flag'];
					$r_flag = ($r['read_flag'] == 1 ) ? 1 : 0 ;
				}
			}
			else {
				$r_flag = 0;
			}

			if($val->reply_cnt==0 && $support_reply_count==0) {
				$nrc_array['read_flag'][] = 0;
			}
			if($val->reply_cnt>0 && $r_flag==1) {
				$nrc_array['read_flag'][] = 0;
			}
			if($val->reply_cnt>0 && $r_flag==0) {
				$nrc_array['read_flag'][] = 1;
			}

			$support_read_count =  $support_reply_count - $read_count;
			$new_reply_count = ($val->reply_cnt-$support_reply_count)  + ($support_reply_count - $read_count);

			$ticketlist3 = $support_api_url."api/getTicketsByThreadId";
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $ticketlist3.'?thread_id='.$val->thread_id);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			$threads = curl_exec($ch);
			$threads = json_decode($threads);
			//print '<pre>'; print_r($threads);
			foreach($threads as $v) {
				$thread_entry_id = $v->id;
				$thread_entry = $this->db->get_first("select thread_entry_id FROM support_tickets_reply WHERE thread_entry_id = '".$thread_entry_id."'");
				if($thread_entry != $thread_entry_id && $v->flags != 1 && $v->flags != 128) {
					$qr = $this->db->query("INSERT INTO support_tickets_reply(thread_entry_id, thread_id, ticket_number, user_id, read_flag) VALUES('$thread_entry_id', '$val->thread_id', '$val->ticket_id', '$user_id', 0)");
				}
			}

			$nrc_array['reply_count'][] = $val->reply_cnt;
			$nrc_array['new_reply_count'][] = $new_reply_count;
		}

		$this->load->view("supporttickets", array('search_term' => $search_term,'ticket_id' => $ticket_id,'ticketlist' => $ticketlist,'response' => $response, 'm' => $m, 'r' => $r, 'total_rows' => $total_rows, 'total_pages' => $total_pages, 'nrc_array' => $nrc_array));
	}

	function searchTicketsPagination($rowno=0, $term){
		$search_term = $term;
		// Row per page
		$per_page = 20;

		// Row position
		if($rowno != 0){
			$page = $rowno;
			$rowno = ($rowno-1) * $per_page;
		}

		$support_api_url = get_option("support_api_url");

		// All records count
		$ticket_id='';
		$ticketlist = $support_api_url."api/supportSearchTicketsAll/";
		//$ticketres = "http://127.0.0.1/api/ticketresponse";
		$user_id =  session_get('uid');

		$roles = session_get('role_label');
		if(strpos($roles, "admin") !== false || session_get('username') == "root") {
			$result = $this->db->query("select ticket_id FROM support order by id desc");
		}
		else {
			$result = $this->db->query("select ticket_id FROM support WHERE `user_id` = $user_id order by id desc");
		}
		if(mysqli_num_rows($result) >0){
			$ticket_id='';
			while($r = mysqli_fetch_assoc($result))
			{
				$ticket_id .= $r['ticket_id'].",";
			}
			if($ticket_id!=''){
				$ticket_id = rtrim($ticket_id,',');
			}
		}
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $ticketlist.'?ticketno='.$ticket_id.'&term='.$search_term);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$response = curl_exec($ch);
		$response = json_decode($response);
		$m=array();
		$r=array();
		if(count($response)>0){
			$m=$response;
		}
		$total_rows = count($m);

		$slno = $rowno+1;

		$ticketlist2 = $support_api_url."api/supportSearchTicketsList/";
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $ticketlist2.'?ticketno='.$ticket_id.'&term='.$search_term.'&pageNo='.$rowno.'&perPage='.$per_page);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$response = curl_exec($ch);
		$response = json_decode($response);
		$m=array();
		$r=array();
		if(count($response)>0){
			$m=$response;
		}

		$nrc_array = array();
		foreach($response as $val) {
			$support_reply = $this->db->query("SELECT id, read_flag FROM support_tickets_reply WHERE thread_id = '".$val->thread_id."'");
			$support_reply_count = (mysqli_num_rows($support_reply));
			$read_count = $this->db->get_first("SELECT COUNT(id) FROM support_tickets_reply WHERE thread_id = '".$val->thread_id."' AND read_flag=1");
			if(mysqli_num_rows($support_reply) >0){
				while($r = mysqli_fetch_assoc($support_reply))
				{
					$read_flag = $r['read_flag'];
					$r_flag = ($r['read_flag'] == 1 ) ? 1 : 0 ;
				}
			}
			else {
				$r_flag = 0;
			}

			if($val->reply_cnt==0 && $support_reply_count==0) {
				$nrc_array['read_flag'][] = 0;
			}
			if($val->reply_cnt>0 && $r_flag==1) {
				$nrc_array['read_flag'][] = 0;
			}
			if($val->reply_cnt>0 && $r_flag==0) {
				$nrc_array['read_flag'][] = 1;
			}

			$support_read_count =  $support_reply_count - $read_count;
			//echo $val->thread_id.' trc : ' . $val->reply_cnt. ' src: ' . $support_reply_count. ' rf: ' . $r_flag . $support_reply_count. ' rc: ' . $read_count. ' src2: ' . $support_read_count; echo '<br>';

			$new_reply_count = ($val->reply_cnt-$support_reply_count)  + ($support_reply_count - $read_count);

			$ticketlist3 = $support_api_url."api/getTicketsByThreadId";
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $ticketlist3.'?thread_id='.$val->thread_id);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			$threads = curl_exec($ch);
			$threads = json_decode($threads);
			//print '<pre>'; print_r($threads);
			foreach($threads as $v) {
				$thread_entry_id = $v->id;
				$thread_entry = $this->db->get_first("select thread_entry_id FROM support_tickets_reply WHERE thread_entry_id = '".$thread_entry_id."'");
				if($thread_entry != $thread_entry_id && $v->flags != 1 && $v->flags != 128) {
					$qr = $this->db->query("INSERT INTO support_tickets_reply(thread_entry_id, thread_id, ticket_number, user_id, read_flag) VALUES('$thread_entry_id', '$val->thread_id', '$val->ticket_id', '$user_id', 0)");
				}
			}

			$nrc_array['reply_count'][] = $val->reply_cnt;
			$nrc_array['new_reply_count'][] = $new_reply_count;
		}

		// Calculate the total number of pages
		$total_pages = ceil($total_rows / $per_page);
		if ($total_pages == 1) {
			$rowno = 0;
		}
		else {
			$rowno = $rowno;
		}

		if($page == $total_pages)
			$slMax = $total_rows - (($page-1)*$per_page);
		else
			$slMax = $per_page;

		$n=0;
		$vTable = '<table class="table table-hover"><thead>';
		$vTable .= '<tr><th style="width: 5%;">#</th><th style="width: 10%;">Ticket ID</th><th style="width: 55%;">Title</th><th style="width: 15%;">Status</th><th style="width: 15%;">Created on</th></tr></thead><tbody>';
		for($k=0;$k<$slMax;$k++) {
			$ticketlist3 = $support_api_url."api/getThreadsByThreadId";
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $ticketlist3.'?thread_id='.$m[$k]->thread_id);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			$threads = curl_exec($ch);
			$threads = json_decode($threads);
			//print '<pre>'; print_r($threads); //exit;
			$status = ($m[$k]->status_id == 1) ? 'label-danger' : 'label-success';
			$statusV = ($m[$k]->status_id == 1) ? 'Open' : 'Closed';
			$vTable .= '<tr>
							<td>'.($slno).'</td><td>'.$m[$k]->ticket_id.'</td>
							<td>
								<div class="panel-group" id="faqAccordion" style="margin-bottom:0px;">
									<div class="panel-default">
										<div class="panel-heading accordion-toggle question-toggle collapsed" style="padding:0px 0px;" data-toggle="collapse" data-parent="#faqAccordion" data-target="#question'.$k.'" aria-expanded="false">
											<h4 class="panel-title"><a href="javascript:void(0);" class="ing" onclick="setFlagRead(\''.$m[$k]->thread_id.'\',\''.$nrc_array['new_reply_count'][$n].'\');" >'.$m[$k]->title.'</a></h4>
										</div>
										<div id="question'.$k.'" class="panel-collapse collapse" style="height: 0px;" aria-expanded="false">
											<div class="panel-body">';
												foreach($threads as $v) {
													if($v->flags == 1) {
														$vTable .= '<p>Description: '.$v->body.'</p>';
													}
												}
												$reply_count=0;
												foreach($threads as $v) {
													if($v->flags != 1 && $v->flags != 128 ) {
														$chk = 1;
														$bc = '#bce8f1';
														$bgc = '#d9edf7';
														$c = '#31708f';
														if($resp3[3] == 'M'){
															$bc = '#ffab40';
															$bgc = '#fff3e0';
															$c = '#e65100';
														}
														if($resp3[3] == 'R')
															$reply_count++;

													$vTable .= '<h5><span style="padding: 3px; border-color: '.$bc.'; background-color: '.$bgc.'; color: '.$c.';">'.$v->created.'</span> <span>'.$v->body.'</span></h5>';
													}
													$repl = ($reply_count==0) ? 'No Reply' : ($reply_count==1) ? $reply_count.' reply' : $reply_count.' replies';
												}
											//	if($m[$k]->status_id == 1) {
									$vTable .= 		'<div>
														<form method="post" action="addreply" enctype="multipart/form-data">	
															<textarea style="margin-left: 6px;margin-top: 10px;width: 80%;height: 150px;" placeholder="Type your reply here" name="body"></textarea>
															<input type="hidden" name="thread_id" value="'.$m[$k]->thread_id.'">
															<input type="hidden" name="user_id" value="'.$m[$k]->user_id.'">
															<button style="margin-left: 6px; margin-top: 5px; border: 1px solid #dff0d8;color: #3c763d; background-color: #dff0d8; padding: 5px;" id="postreply">Post Reply</button>
														</form>
													</div>';
											//	}
								$vTable .= 	'</div>';
							$vTable .= 	'</div>
										<div>
											<span class="reply">'.$repl.'</span>';
											if($nrc_array['new_reply_count'][$n] > 0) {
												$vTable .= 	'<span class="count"  style="margin-left: 4px;">'.$nrc_array['new_reply_count'][$n].'</span>';		
											}
							$vTable .=	'</div>
									</div>
							</td>
							<td><span class="label '.$status.' ">'.$statusV.'</span></td>
							<td>'.date('d-m-Y', strtotime($m[$k]->created)).'</td>
						</tr>';
			$slno++;
			$n++;
		}
		$vTable .= '</tbody></thead></table>';
		echo $vTable;
	}

	function addreply(){

		if($_POST){
			//echo '<pre>'; print_r($_POST); die();
			$support_api_url = get_option("support_api_url");
			$URL = $support_api_url."api/ticketreply";
			
			$body 		= $this->removespecial(mysql_escape_string($_REQUEST['body']));
			$thread_id 	= $_REQUEST['thread_id'];
			$user_id 	= $_REQUEST['user_id'];
		    $ip_address = $_SERVER['REMOTE_ADDR'];
		    $username = '';
			$u = $this->db->get_first("Select value FROM options WHERE `name` = 'ticket_prefix' LIMIT 1");
			if(!empty($u)){
				$username = $u.'_';
			}
			//$username .= session_get('username');

			$lender_name = get_option("lender_name");
			$res = preg_replace("/[^a-zA-Z ]/", "", $lender_name);
			$string = str_replace(' ', '_', $res);
			$username = $string.'_'.session_get('username');

		    $poster 	= $username;
		    if(empty($_REQUEST['body']) || empty($_REQUEST['thread_id']) || empty($_REQUEST['user_id']) || empty($ip_address) || empty($poster)){
				flash_message("error", "Reply field is missing.");
				goback();
			}

		    /*INVOKE API*/
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $URL);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_POSTFIELDS,
			"body=$body&thread_id=$thread_id&user_id=$user_id&ip_address=$ip_address&poster=$poster");
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			$response = curl_exec($ch);
			$response = json_decode($response);

			flash_message("success", "Your reply has been submitted.");
			redirect("index.php/application/showalltickets");
			die();
		    /*INVOKE API END*/

		}
	}

	function updateTicketsReadFlag($ticket_id){
		if($ticket_id > 0) {
			$qr = $this->db->query("UPDATE support_tickets_reply SET read_flag = 1 WHERE thread_id = '".$ticket_id."'");
			if($qr) {
				echo 'Success';
			}
		}
	}

	function addticket_intermediate()
	{
		$this->load->view("addticket_intermediate");
	}

	function addticket()
	{
		if($_POST){
			if(empty($_REQUEST['comment'])){
				flash_message("error", "Please fill all the mandatory field(s).");
				goback();
			}
			$username = '';
			$u = $this->db->get_first("Select value FROM options WHERE `name` = 'ticket_prefix' LIMIT 1");
			if(!empty($u)){
				$username = $u."_";
			}
			//$username .= session_get('username');

			$lender_name = get_option("lender_name");
			$res = preg_replace("/[^a-zA-Z ]/", "", $lender_name);
			$string = str_replace(' ', '_', $res);
			$username = $string.'_'.session_get('username');

			$user_id =  session_get('uid');
			if(isset($_FILES['filename']['name']) && $_FILES['filename']['name']!=''){
				if(!is_dir("files/support_docs/"))
					mkdir("files/support_docs", 0777, true);					

				$errors= array();
				$file_name = $_FILES['filename']['name'];
				$file_size =$_FILES['filename']['size'];
				$file_tmp =$_FILES['filename']['tmp_name'];
				$file_type=$_FILES['filename']['type'];
				$file_ext=strtolower(end(explode('.',$_FILES['filename']['name'])));
				
				$extensions= array("jpeg","jpg","png");
				if(in_array($file_ext, $extensions)=== false){
					$errors[]="Please check that the file is in jpg or png";
				}
				
				if($file_size > 2097152){
					$errors[]='File size must be less than 2 MB';
				}
				$file_name_rename = rand(1, 100000000000);
				$file_name = $file_name_rename."_".$file_name;
				if(empty($errors)==true){
					move_uploaded_file($file_tmp,"files/support_docs/".$file_name);
				}
			}//end if

			$file = "files/support_docs/".$file_name;
			$subject = $this->removespecial(mysql_escape_string($_REQUEST['subject']));
			//$comment = $this->removespecial(mysql_escape_string(nl2br($_REQUEST['comment'])));
			$comment = $_REQUEST['comment'];
			$email = mysql_escape_string($_REQUEST['email']);
			
			if(!$errors) {
				/*if(empty($email)){
					$email = $username."@gmail.com";
				}*/
				$ticket_id = $this->add_osticket($username,$subject,$comment,$email,$file,$file_name);
				if($ticket_id){
					$qr = $this->db->query("INSERT INTO support(filename, user_id, ticket_id) VALUES('$file_name', '$user_id', $ticket_id)");
					if($qr) {
						flash_message("success", "Ticket created successfully.");
						redirect("index.php/application/showalltickets");
					}
				}
			}
		}//post

		$email = $this->db->get_first("select email FROM vt_users WHERE `id` = $user_id LIMIT 1");
		$this->load->view("addticket", array('email' => $email, 'errors' => $errors));
	}
	
	function removespecial($str){
		// Remove all characters except A-Z, a-z, 0-9, dots, hyphens and spaces
        return preg_replace('/[^A-Za-z0-9\. -]/', '', $str);
	}	
	//code for tickets ends here
	function get_outstanding($application_id, $date)//for bdr
	{
		//$application_id = $this->db->mres($_GET['application_id']);
		
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$application_id'");
		if(get_option('enable_audit_log') == 1) Audit_info::add('account_number' , $account_number);
		
		//$date = $_GET['date'];
		//$date = iso_date($date, get_option('date_input_format' , '%d-%m-%Y'));
		
		
		$sql = "
		SELECT 
		b.name as borrower, b1.name as surety, d.amount, d.date, a.name as agent,
		(SELECT date FROM payment_schedule WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as maturity_date, 
		d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = ap.id AND cheque_dishonour != 1 AND deleted = 0) as os_principal, 
		(SELECT SUM(interest) FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND deleted = 0) - (SELECT IFNULL(SUM(interest), 0) FROM repayments WHERE application_id = ap.id AND cheque_dishonour != 1 AND deleted = 0) as os_interest, 
		(SELECT IFNULL(SUM(amount), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != 1 AND deleted = 0) - d.amount as profit, 
		(SELECT IFNULL(SUM(r1.amount), 0) FROM repayments r1 LEFT JOIN applications ap1 ON r1.application_id = ap1.id WHERE ap1.borrower_id = ap.borrower_id AND cheque_dishonour != 1 AND r1.deleted = 0) - (SELECT SUM(d1.amount) FROM disbursements d1 LEFT JOIN applications ap1 ON d1.application_id = ap1.id WHERE ap1.borrower_id = ap.borrower_id AND ap1.deleted = 0) as total_profit
		
		FROM applications ap 
		LEFT JOIN agents a ON a.vt_user_id = ap.vt_user_id 
		LEFT JOIN disbursements d ON ap.id = d.application_id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		LEFT JOIN borrowers b1 ON ap.new_surety_id = b1.id 
		
		WHERE ap.id = '$application_id'
		";
		//print $sql;
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) == 1)
		{
			$r = mysqli_fetch_assoc($result);
			
			$r['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			$r['maturity_date'] = showdate($r['maturity_date'], get_option('date_display_format' , '%d-%b-%Y'));
			
			if($r['os_interest'] < 0) $r['os_interest'] = 0;
			return $r;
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
		return array();
	}

	function upload_documents($id) {
		$data['id'] = $id;

		$result = $this->db->query("SELECT ad.*, ap.account_number, b.name FROM application_documents ad LEFT JOIN applications ap ON ap.id = ad.application_id LEFT JOIN borrowers b ON b.id = ap.borrower_id WHERE application_id = '$id'");
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result)) {
				$documentsArray[]=$r;
			}
			$data['documentsArray'] = $documentsArray;
		}

		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '".$id."'");

		if($_POST['submit'] == "Upload") {
			if(isset($_FILES['user_file']['name']) && $_FILES['user_file']['name']!='') {
				if(!is_dir("files/application_documents/"))
					mkdir("files/application_documents", 0777, true);

				$errors= array();
			    $file_name = $_FILES['user_file']['name'];
			    $file_size =$_FILES['user_file']['size'];
			    $file_tmp =$_FILES['user_file']['tmp_name'];
			    $file_type=$_FILES['user_file']['type'];
			    $file_ext=strtolower(end(explode('.',$_FILES['user_file']['name'])));

			    $extensions= array("doc","docx","pdf","jpeg","jpg","png");

				if(in_array($file_ext,$extensions)=== false){
					$errors[]="extension not allowed, please choose a DOC or PDF or JPEG or PNG file.";
				}
				if($file_size > 2097152){
					$errors[]='File size must be less than 2 MB';
				}
				$file_name = time()."_".$file_name;
				if(empty($errors)==true) {
					move_uploaded_file($file_tmp,"files/application_documents/".$file_name);

					$document_type = 'loan_application';
					$document_name = $file_name;
					$created = date('Y-m-d h:i:s');
					$sql = "INSERT INTO application_documents (application_id, disbursement_id, document_type, document_name, created_at, deleted) 
								VALUES ('$id', '$disbursement_id', '$document_type', '$document_name', '$created', 0) ";
					if(!$this->db->query($sql)) {
						flash_message("error", "Failed to insert - $sql - ".$this->db->error_message());
					}
					else {
						flash_message("success", "Your file has been uploaded Successfully.");
						goback();
					}
				}
				else{
					print_r($errors);
					die();
				}
			}
		}
		die($this->load->view("application/upload_documents", $data, true));
	}

	function pmft_updated_list() {
		//Gather names of borrowers with ACTIVE/BAD DEBT loans
		$result = $this->db->query("SELECT ap.id, ap.date, ap.account_number, b.id, b.name, d.status FROM borrowers b LEFT JOIN applications ap ON ap.borrower_id = b.id LEFT JOIN disbursements d ON d.application_id = ap.id WHERE (d.status='0' || d.status='2') GROUP BY b.id ORDER BY b.id ASC");
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result)) {
				$borrowerNames[]=$r['name'];
			}
		}

		$pmft_updated_list_api_url = get_option("pmft_updated_list_api_url");
		$key = get_option("pmft_updated_list_api_key");

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, $pmft_updated_list_api_url.'?key='.$key);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		$response = curl_exec($ch);
		curl_close($ch);
		$response = json_decode($response);

		$existingNameArray = array();
		$result = $this->db->query("SELECT * FROM pmft_list_temp");
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result)) {
				$existingNameArray[]= $r['name'];
			}
		}

		//Comparing borrower names with PMFT updated list api names, if borrower name exists in the pmft api list it will be shown as 'Added' Status, meanwhile adding this name in temporary table
		$pmft_name_array = array();
		if(count($response)>0){
			$k=0;
			foreach($response as $key=>$val) {
				$replace = array("'");
				$name = str_replace($replace, "", $val->name);
				$name = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $name);
				$alias = $this->db->mres($val->alias);
				$address =  $this->db->mres($val->address);
				$comments1 =  $this->db->mres($val->comments1);
				$nationality =  $this->db->mres($val->nationality);
				$created = date('Y-m-d h:i:s');

				$pmft_api_list_names[]= $name;

				if(in_array(trim($val->name), $borrowerNames)) {

					// Storing names in temporary table
					if(!in_array($name, $existingNameArray)) {
						$sql = "INSERT INTO pmft_list_temp (reference_number, list, listed_on, name, alias, address, pob, comments1, nationality, status, created_at) 
										VALUES ('$val->reference_number', '$list', '$val->listed_on', '$name', '$alias', '$address', '$val->pob', '$comments1', '$nationality', '0', '$created' ) ";
						if(!$this->db->query($sql)) {
							flash_message("error", "Failed to insert - $sql - ".$this->db->error_message());
						}
					}

					$pmft_name_array[$k]['reference_number'] = $val->reference_number;
					$pmft_name_array[$k]['list'] = $val->list;
					$pmft_name_array[$k]['listed_on'] = $val->listed_on;
					$pmft_name_array[$k]['name'] = $val->name;
					$pmft_name_array[$k]['alias'] = $val->alias;
					$pmft_name_array[$k]['address'] = $val->address;
					$pmft_name_array[$k]['pob'] = $val->pob;
					$pmft_name_array[$k]['comments1'] = $val->comments1;
					$pmft_name_array[$k]['nationality'] = $val->nationality;
					$pmft_name_array[$k]['status'] = 'Added';
					$k++;
				}
			}
		}

		// Comparing previously added names from temporary table with PMFT updated list api, if any name does not exist in the api and exists in our temporary table will be shown as 'Removed' status
		// First we will check whether removed name exists in borrowers table
		foreach($existingNameArray as  $k=>$v) {
			if(!in_array(trim($v), $borrowerNames)) {
				unset($existingNameArray[$k]);
				$sql = "DELETE from pmft_list_temp WHERE name='".$v."'";
				$this->db->query($sql);
			}
		}
		$arr = array_diff($existingNameArray, $pmft_api_list_names);

		//Remove the name from pmft name previously added array
		foreach($pmft_name_array as $k=>$v) {
			if(in_array($v['name'], $arr)) {
				unset($pmft_name_array[$k]);
			}
		}

		// to form array for removed names
		$pmft_removed_name_array = array();
		if(count($arr)>0){
			$k=0;
			foreach($arr as $v) {
				$pmft_removed_name_array[$k]['reference_number'] = '';
				$pmft_removed_name_array[$k]['list'] = '';
				$pmft_removed_name_array[$k]['listed_on'] = '';
				$pmft_removed_name_array[$k]['name'] = $v;
				$pmft_removed_name_array[$k]['alias'] = '';
				$pmft_removed_name_array[$k]['address'] = '';
				$pmft_removed_name_array[$k]['pob'] = '';
				$pmft_removed_name_array[$k]['comments1'] = '';
				$pmft_removed_name_array[$k]['nationality'] = '';
				$pmft_removed_name_array[$k]['status'] = 'Removed';

				$sql = "UPDATE pmft_list_temp SET status = '1', updated_at = '".date('Y-m-d h:i:s')."' WHERE name = '".$v."' ";
				if(!$this->db->query($sql)) {
					flash_message("error", "Failed to update - $sql - ".$this->db->error_message());
				}

				$k++;
			}
		}
		// final array, merged pmft name added array and removed name array
		$final_array = array_merge($pmft_name_array, $pmft_removed_name_array);
		$data['namesArray'] = $final_array;

		die($this->load->view("pmft_list", $data, true));
	}

	/* sarmila start modified for QV: Additional Page in Contract */
	function print_lender_name_letter_new($id, $return = false, $show_page = true,$pages)
	{
		load_helper("mpdf");
		$sql = "
		SELECT b.name as borrower, b2.name as borrower2,b.uid,b2.uid as uid2  FROM disbursements d 
		LEFT JOIN applications a ON a.id = d.application_id 
		LEFT JOIN borrowers b ON b.id = a.borrower_id 
		LEFT JOIN co_borrowers cb ON cb.application_id = a.id 
		LEFT JOIN borrowers b2 ON cb.borrower_id = b2.id 
		WHERE d.id = '$id' 
		LIMIT 1;
		";
		//die($sql);
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) == 1)
		{
			$data = mysqli_fetch_assoc($result);
			$data['show_page'] = $show_page;
		}
		
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$id'");
		$data['account_number'] = $account_number;
		
		$application_id = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '$id'");
		$data_content = $this->pdf_content_data($application_id);
		
		$data['contact_person'] = get_option('contact_person');

		$data1['uid'] = $data['uid'];
		$data1['account_number'] = $data['account_number'];
		$data1['borrower'] = $data['borrower'];
		$data1['total_pages'] = $pages;

		$data2['uid'] = $data['uid2'];
		$data2['account_number'] = $data['account_number'];
		$data2['borrower'] = $data['borrower2'];
		$data2['total_pages'] = $pages;
		
		$data3['uid'] 			 = $data_content['s_uid'];
		$data3['account_number'] = $data['account_number'];
		$data3['borrower'] 		 = $data_content['s_name'];
		$data3['total_pages'] 	 = $pages;

		$data4['uid'] 			 = $data_content['s2_uid'];
		$data4['account_number'] = $data['account_number'];
		$data4['borrower'] 		 = $data_content['s2_name'];
		$data4['total_pages']    = $pages;

		$data5['uid'] 			 = $data_content['s3_uid'];
		$data5['account_number'] = $data['account_number'];
		$data5['borrower'] 		 = $data_content['s3_name'];
		$data5['total_pages']    = $pages;

		$data6['uid'] 			 = $data_content['s4_uid'];
		$data6['account_number'] = $data['account_number'];
		$data6['borrower'] 		 = $data_content['s4_name'];
		$data6['total_pages']    = $pages;

		if($data1['uid']!='')
		{
			$html[] = $this->load->view("pdf/qv_lender_letter", $data1, true);
		}
		if($data2['uid']!='')
		{
			$html[] = $this->load->view("pdf/qv_lender_letter", $data2, true);
		}
		if($data3['uid']!='')
		{
			$html[] = $this->load->view("pdf/qv_lender_letter", $data3, true);
		}
		if($data4['uid']!='')
		{
			$html[] = $this->load->view("pdf/qv_lender_letter", $data4, true);
		}
		if($data5['uid']!='')
		{
			$html[] = $this->load->view("pdf/qv_lender_letter", $data5, true);
		}
		if($data6['uid']!='')
		{
			$html[] = $this->load->view("pdf/qv_lender_letter", $data6, true);
		}

		if($return) 
			return $html;
		
		$destination = "files/qv_lender_letter/{$id}.pdf";
		mpdf ($destination, $html, true);
		die;
	}
	
	function qv_mpdf($destination, $html, $take_default_styles = false, $page_layout = 'portrait', $mode = 'I', $options = array())
	{
	
	//$html can be an array of pages for multi page print. If its not an array convert it into a 1 page print array
	if(!is_array($html)) $html = array($html);
	
	if($take_default_styles)
	{
		$style="<style>
			body {font-size: 10pt;}
		
			table {width: 100%; margin-bottom: 15px; page-break-inside: avoid;}
			table td {vertical-align: top;}
			table th {font-weight: bold; text-align: left;}
		
			div {margin-bottom: 10px;}
	
			.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
			.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
			.listing th {width: 200px;font-weight: bold;}
			.listing td {}
		
			.table_parent { border: 1px solid #000; page-break-inside: avoid; }
			.table_parent table {border: 0 none;}
			.table_parent table th, .table_parent table td {border-right: 0 none;}
			.signatures {padding: 10px;}
			.signature td {width: 25%;}
		
			.simple {margin: 0; padding: 0;}
			.simple td {width: 50%;}
			.section_head {border-top: 1px solid #000;border-bottom: 1px solid #000;}
	
			h1 {text-align: center; font-size: 16pt; }
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 10px; padding-bottom: 10px; font-size: 11pt;}
			.subject {border-top: 1px solid #000; border-bottom: 1px solid #000; text-decoration: none; padding: 5px;}
		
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
		</style>";
	
		$html[0] = $style.$html[0];
	}
	
	set_time_limit(0);
	ini_set('memory_limit','-1');
	
	$pl = $page_layout == "landscape" ? "A4-L" : "A4";
	
	if(!require_once(BASEPATH."/lib/MPDF53/mpdf.php")) die(implode("<br />", $html));

	$mpdf=new mPDF(
		'c' , 
		$pl, 
		0,     // font size - default 0
		'',    // default font family
		10,    // margin_left
		10,    // margin right
		7,    // margin top
		($options['mpdf_margin_bottom']) ? $options['mpdf_margin_bottom'] : 12,    // margin bottom
		7,     // margin header
		($options['mpdf_margin_footer']) ? $options['mpdf_margin_footer'] : 7      // margin footer
	); 
	
	$mpdf->SetAuthor('Loan Application');
	$mpdf->SetDisplayMode('fullpage');
	$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
	
	if( isset($options['shrink_tables_to_fit']) ) 
	{
		$mpdf->shrink_tables_to_fit = $options['shrink_tables_to_fit'];
	}
	else 
		$mpdf->shrink_tables_to_fit=1;
	
	foreach($html as $k => $h)
	{
		$mpdf->AddPage();
		$mpdf->setFooter('{PAGENO}/{nb}');
		//temporary fix to remove hide page footer
		if(strpos($h, 'setpagefooter value="off"') !== false)
		{
			$mpdf->setFooter('{PAGENO}/{nb}');
		}
		$mpdf->WriteHTML($h);
	}
	$mpdf->Output($destination , F);
	return $destination;

	}
	/* sarmila end modified for QV: Additional Page in Contract */

}
//End
