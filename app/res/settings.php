<?php
/**
	Application specific settings
	An array similar to std/settings.php
*/
class app_settings 
{
	/**
		Define the fields/parameters to be used as settings
	*/
	function __construct()
	{
		$input_fields = array(
							'Company' => array(
								'Basic' => array(
									'lender_name', 
									'registration_number' => array('label' => 'UEN No.'), 
									'license_number', 
									'reference_number', 
									'lender_branch' 
								), 
								'Address' => array(
									'address1' => array('type'=>'multitext'), 
									'address2' => array('type'=>'multitext'), 
									'blk' => array('label' => 'BLK'), 
									'level',
									'unit',
									'street',
									'building',
									'city', 
									'state', 
									'country', 
									'postalcode',
								), 
								'Contact' => array(
									'contact_person', 
									'designation' => array('label' => 'Position(Others)'), 
									'service_phone', 
									'hand_phone', 
									'other_phone', 
									'fax', 
									'email', 
									'data_protection_officer', 
								), 
								'Loan Contract' => array(
									'lc_officer' => array('label' => 'Officer'),
									'lc_nric' => array('label' => 'NRIC'),
								), 
								'Giro' => array(
									'giro_org_id',
									'giro_bank_account_number', 
									'giro_bank' => array('label' => 'Bank'), 
									'giro_branch' => array('label' => 'Branch'), 
									'giro_account_number' => array('label' => 'Account Number'),
									'giro_swift_code' => array('label' => 'Giro Swift code'),
								), 
							), 
							'CMS' => array(
								'Templates' => array(
									'terms_and_conditions' => array('type' => 'multitext'), 
									'corporate_terms_and_conditions' => array('type' => 'multitext'), 
									//'demand_letter_format' => array('type' => 'multitext'),
									'waiver_form_content' => array('type' => 'multitext', 'label' => 'Consent Form Sharing(opt-in)'),  
									'waiver_form_content_out' => array('type' => 'multitext', 'label' => 'Consent Form Sharing(opt-out)'),  
									'hr_letter_content' => array(
										'type' => 'multitext', 
										'remarks' => "tags: {borrower_name}, {designation}, {company}, {business_addess}, {borrower_uid}, {disbursement_amount}, {disbursement_date}, {account_number}", 
									),  
									'lawyer_letter_content' => array(
										'type' => 'multitext', 
										'remarks' => "tags: {borrower_name}, {designation}, {company}, {business_addess}, {borrower_uid}, {disbursement_amount}, {disbursement_date}, {account_number}", 
									),
									'demand_letter_content' => array(
										'type' => 'multitext', 
										'remarks' => "tags: {disbursement_amount}, {disbursement_date}, {surety_name}, {surety_uid}, {surety_address}, {surety_phones}, {os_principal}, {os_interest}, {os_late_fee}, {os_late_interest}, {os_other_permit_fee}, {total_due}, {account_number}, {borrower_name}, {designation}, {company}, {borrower_phones}, {borrower_address}, {demand_letter_date}, {borrower_uid}, {surety_uid}", 
									),
									'1st_reminder_letter_content' => array(
										'type' => 'multitext', 
										'remarks' => "tags: {disbursement_amount}, {disbursement_date}, {surety_name}, {surety_uid}, {surety_address}, {surety_phones}, {os_principal}, {os_interest}, {os_late_fee}, {os_late_interest}, {os_other_permit_fee}, {total_due}, {account_number}, {borrower_name}, {designation}, {company}, {borrower_phones}, {borrower_address}, {demand_letter_date}, {borrower_uid}, {surety_uid}", 
									),
									'2nd_reminder_letter_content' => array(
										'type' => 'multitext', 
										'remarks' => "tags: {disbursement_amount}, {disbursement_date}, {surety_name}, {surety_uid}, {surety_address}, {surety_phones}, {os_principal}, {os_interest}, {os_late_fee}, {os_late_interest}, {os_other_permit_fee}, {total_due}, {account_number}, {borrower_name}, {designation}, {company}, {borrower_phones}, {borrower_address}, {demand_letter_date}, {borrower_uid}, {surety_uid}", 
									),
									'demand_letter_negotiate_content' => array(
										'type' => 'multitext', 
										'remarks' => "tags: {disbursement_amount}, {disbursement_date}, {surety_name}, {surety_uid}, {surety_address}, {surety_phones}, {os_principal}, {os_interest}, {os_late_fee}, {os_late_interest}, {os_other_permit_fee}, {total_due}, {account_number}, {borrower_name}, {designation}, {company}, {borrower_phones}, {borrower_address}, {demand_letter_date}, {borrower_uid}, {surety_uid}", 
									),    
									'cmr_remind_all' => array(
										'type' => 'multitext', 
										'label' => 'CMR - Remind All', 
										// 'remarks' => "", 
									),    
								), 
							), 
							'Setup' => array(
								/* 'Application Number Setup' => array(
									'auto_application_numbering' => array('type' => 'boolean'), 
									'application_number_start', 
									'application_number_prefix', 
									'application_number_suffix', 
									'application_number_width', 
								), */ 
								'Account Number Setup' => array(
									'auto_account_numbering' => array('type' => 'boolean'), 
									'account_number_start', 
									'account_number_prefix', 
									'account_number_suffix', 
									'account_number_width', 
								), 
								'Receipt Number Setup' => array(
									'auto_receipt_numbering' => array('type' => 'boolean'), 
									'receipt_number_start', 
									'receipt_number_prefix', 
									'receipt_number_suffix',
									'receipt_number_width',  
									'lock_receipt_number_input_field' => array('type' => 'boolean'), 
								), 
								'Customer Statement' => array(
									"borrower_statement_email_subject", 
									"borrower_statement_email_message" => array('type' => 'multitext')
								), 
								'Contract' => array(
									"contract_email_subject", 
									"contract_email_message" => array('type' => 'multitext')
								), 
								'Discharge Letter' => array(
									"discharge_letter_email_subject", 
									"discharge_letter_email_message" => array('type' => 'multitext')
								), 
								'Repayment Receipt' => array(
									"repayment_receipt_email_subject", 
									"repayment_receipt_email_message" => array('type' => 'multitext'),
									"repayment_receipt_email_message_encrpted" => array('type' => 'multitext'),
									'enable_receipt_protection' => array('type' => 'boolean'), 
								), 
								'Single Amount Collection' => array(
									'enable_single_amount_collection' => array('type' => 'boolean'), 
									'sac_principal_preference' => array(
										'type' => 'list', 
										'data_set' => array("1" => "1", "2" => "2", "3" => "3", "4" => "4"), 
									), 
									'sac_interest_preference' => array(
										'type' => 'list', 
										'data_set' => array("1" => "1", "2" => "2", "3" => "3", "4" => "4"), 
									), 
									'sac_late_fee_preference' => array(
										'type' => 'list', 
										'data_set' => array("1" => "1", "2" => "2", "3" => "3", "4" => "4"), 
									), 
									'sac_late_interest_preference' => array(
										'type' => 'list', 
										'data_set' => array("1" => "1", "2" => "2", "3" => "3", "4" => "4"), 
									), 
								), 
								'Others' => array(
									'migrated_from',
									'opening_date' => array('type' => 'date'), 
									'print_giro_form' => array('type' => 'boolean'), 
									'biweekly_calculation_method' => array(
										'type' => 'list', 
										'data_set' => array(
											"custom" => "Custom", 
											"automatic" => "Automatic", 
										), 
									), 
									'demand_letter_address' => array(
										'type' => 'list', 
										'data_set' => array(
											"custom" => "Custom", 
											"automatic" => "Print Both Automatically", 
										), 
									),
									'demand_letter_notice_period' => array(
										'type' => 'list', 
										'data_set' => array(
											"immediately" => "Immediately", 
											"seven" => "Seven Days", 
											"three" => "Three Days", 
										), 
									),  
									'do_not_load_annual_income_on_disbursement_form' => array('type' => 'boolean'),
									'disable_repayment_form_autocalculation' => array('type' => 'boolean'),  
									'merge_permit_fee_on_receipt_print' => array('type' => 'boolean'),  
									'pdr_disable_permit_fee' => array('type' => 'boolean'),
									'single_book_disbursements' => array('type' => 'boolean'), 
									'enable_0_annual_income_loans' => array('type' => 'boolean'), 
									'enable_interest_growth' => array('type' => 'boolean'), 
									'allow_consolidated_loan_edits' => array('type' => 'boolean'), 
									'manual_mlas_interview' => array('type' => 'boolean'), 
									'enable_acceptance_fee' => array('type' => 'boolean'), 
									'cmr_ignore_due_if_followup_exists' => array('type' => 'boolean'), 
									'allow_loginless_borrower_search' => array('type' => 'boolean'), 
									'enable_max_value_filter_for_arf' => array('type' => 'boolean'), 
									// 'check_previous_loan_disbursed' => array('type' => 'boolean'), 
									'enable_single_click_submit_in_glf' => array('type' => 'boolean'), 
									'enable_bad_good_books_in_dropdown' => array('type' => 'boolean', 'label' => 'Enable Bad / Good Books in Dropdown'), 
									'hide_repayment_breakdown_in_receipt' => array('type' => 'boolean'), 
									'disable_cdd_risk_assessment' => array('type' => 'boolean'),
									'enable_payday_loan_cap' => array('type' => 'boolean'),
									'pdr_hide_loans_with_negative_due_amount' => array('type' => 'boolean'),
									'payment_api_notification_email', 
									'interest_decimal' => array(
										'type' => 'list', 
										'label'=>'Interest Decimal in Contract',
										'data_set' => array("2" => "2", "3" => "3"), 
									), 
									'arf_auto_tick_email_or_sms' => array('type' => 'boolean'),
								), 
								'Navigation' => array(
									'enable_old_disb_form' => array('type' => 'boolean'),
									'enable_sms_chat' => array('type' => 'boolean'),
									'enable_payment_schedule_view' => array('type' => 'boolean'),
									'enable_follow_up_view' => array('type' => 'boolean'),
									'enable_hr_letter' => array('type' => 'boolean'),
									'enable_lawyer_letter' => array('type' => 'boolean'),
									'enable_caveat_letter' => array('type' => 'boolean'),
									'enable_payment_due_report' => array('type' => 'boolean'),
									//'enable_diagnostics_link' => array('type' => 'boolean'),
									'enable_pmft_updated_list' => array('type' => 'boolean'),
									
								), 
								'Data Display' => array(
									'hide_bad_debt_and_goodwill_repayments' => array('type' => 'boolean'), 
									'hide_consolidated_ps_date' => array('type' => 'boolean'), 
									'hide_demand_letter_outstanding_breakdown' => array('type' => 'boolean'), 
									'do_not_print_receipt_customer_copy' => array('type' => 'boolean'), 
									'hide_receipt_book_name' => array('type' => 'boolean'), 
									'erase_bank_receipt_numbers' => array('type' => 'boolean'), 
									'hide_datetime_on_un_search' => array('type' => 'boolean'), 
									'hide_profits' => array('type' => 'boolean'), 
									'show_bad_debts_in_cmr' => array('type' => 'boolean'), 

									//29042016 - (NOT SURE) - if a loan is due today, or has a followup today, but the due amount is zero, this setting makes the loan show up
									'pdrb_show_followup_without_dues' => array('type' => 'boolean'),    

									'show_eir_in_glf' => array('type' => 'boolean'),    
									'hide_overdue_withoutfollowup_if_due_is_less_than_1' => array('type' => 'boolean', 'label' => 'Hide loans <$1 in overdue'),
									'show_deleted_repayment' => array('type' => 'boolean'),    									
									'show_dbr_in_cmr' => array('type' => 'boolean', 'label' => 'Show BDR in CMR'),    									
									   									
								), 
								'Defaults' => array(
									'default_disbursement_book_id' => array(
										'type'=>'dropdown',
										'has_first' => array('0'),
										'dropdowndata'=>array('book_id', 'books', 'id', 'name', 'name'), 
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
									'default_repayment_payment_type_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('payment_type_id', 'payment_types', 'id', 'name', 'name'), 
										'label'=>'Default Repayment Payment Type', 
										'buttons'=>array(), 
									),
								), 
								'Configurations' => array(
									'disable_monthly_lock' => array('type' => 'boolean'), 
									'lock_after_days' => array(
										'type' => 'list', 
										'data_set' => array("1" => "1", "2" => "2", "3" => "3", "4" => "4", "5" => "5", "6" => "6", "7" => "7", "8" => "8"
										, "9" => "9", "10" => "10", "11" => "11", "12" => "12", "13" => "13", "14" => "14", "15" => "15", "16" => "16", "17" => "17",
										"18" => "18", "19" => "19", "20" => "20", "21" => "21", "22" => "22", "23" => "23", "24" => "24", "25" => "25",
										"26" => "26", "27" => "27", "28" => "28", "29" => "29", "30" => "30"), 
									), 
									
									'enable_daily_lock' => array('type' => 'boolean'), 
									'disable_borrower_annual_income_checks' => array('type' => 'boolean'), 
									'disable_interest_rate_checks' => array('type' => 'boolean'), 
									'only_allow_same_day_cash_repayments' => array('type' => 'boolean'), 
									'allow_only_one_active_loan_per_borrower' => array('type' => 'boolean'), 
									'make_disbursement_late_fee_optional' => array('type' => 'boolean'), 
									'charge_late_interest_on_interest' => array('type' => 'boolean'), 
									'disable_rs_loan_principal_adjustment_on_repayment' => array('type' => 'boolean'), 
									'borrowers_without_loans_visible_to_all' => array('type' => 'boolean'), 
									'enable_autocount_api' => array('type' => 'boolean'), 
									'disable_arf_validations' => array('type' => 'boolean'), 
									'enable_negative_values_for_repayments' => array('type' => 'boolean'), 
									// 'enable_loan_open_close_option' => array('type' => 'boolean'), 
									'include_cautionary_letter_in_print_all' => array('type' => 'boolean'), 
									'include_waiver_form_in_print_all' => array('type' => 'boolean'), 
									'only_highlight_due_date_if_giro_has_active_date' => array('type' => 'boolean'), 
									'enable_bulk_email_soa_cronjob' => array('type' => 'boolean', 'label' => 'Enable Bulk Email SOA Cronjob'), 
									'enable_sms_cronjob' => array('type' => 'boolean', 'label' => 'Enable SMS Cronjob'), 
									'enable_auto_goodwill_4_cents' => array('type' => 'boolean'), 
									'include_declared_bad_debts_before_12_Feb_2015_in_payable_psv'=>array('type' => 'boolean', 'label' => ' Include declared bad debts before 12 Feb 2015 in payable psv'),
									'show_any_next_call_date' => array('type' => 'boolean'),
									
									'remain_at_last_entered_date_for_arf_in_cmr' => array('type' => 'boolean', 'label' => 'Remain at last entered date for Add Repayment Form in CMR'),
									'include_bad_debt_loans_in_agent_os_principal' => array('type' => 'boolean', 'label' => 'Include Bad Debt Loans in Agent OS Principal dashlet'),
									'include_closed_loans_in_agent_os_principal' => array('type' => 'boolean', 'label' => 'Include Closed Loans in Agent OS Principal dashlet'),
									'reverse_cmr_followup_sorting' => array('type' => 'boolean'),
									'disable_demand_letter_show_further_notice' => array('type' => 'boolean'),
									'enable_pink_followup_feature_in_cmr' => array('type' => 'boolean'),

									'disable_demand_letter_contact_numbers' => array('type' => 'boolean'),
									
									'enable_export_myob_data' => array('type' => 'boolean','label' => 'Enable Export MYOB Data'),
									'enable_export_nav_data' => array('type' => 'boolean','label' => 'Enable Export NAV Data'),

									'disable_demand_letter_contact_numbers' => array('type' => 'boolean'), 
									//'cmr_hide_loans_if_followup_in_future' => array('label' => 'CMR Hide Loan', 'type' => 'boolean'), 
									'display_total_outstanding_principal' => array('type' => 'boolean'), 
									//'include_online_application' => array('type' => 'boolean','label' => 'Enable OA Menu'),
									//'inlude_advance_cash_qrcode' => array('type' => 'boolean','label' => 'Enable Advance Cash Google Authentication'),
									'allow_admin_fee_changes_for_corp_Loan' => array('type' => 'boolean'), 
									'mlcb_zip_period_suffix'=> array('label' => 'Fortnight Mlcb Zip Period Suffix<br><span style="font-size:10px;color:#b20000;"><i>Less than one from actual required</i></span>'),
									//'enable_negative_cash_check' => array('type' => 'boolean'), 
									'enable_record_of_location_in_cmr' => array('type' => 'boolean'),
									'enable_borrower_statement_with_date_range' => array('type' => 'boolean'),
									'block_new_foreigner_loans' => array('type' => 'boolean'),
									'enable_old_lon_application' => array('type' => 'boolean','label' => 'Show Old Loan Application<br><span style="font-size:10px;color:#b20000;"><i>Show LOAN APPLICATION in application -> print all doc</i></span>'),
									'show_all_bad_debt_loan_in_soa' => array('type' => 'boolean'),
									
									
								), 
								'Branch Data Miration' => array(
									'branch_data_migrated' => array('type' => 'boolean'),
									'main_mlcb_application_number_prefix', 
									'branch_mlcb_application_number_prefix', 
									'show_branch_selection' => array('type' => 'boolean'),
								), 
							), 
							'API Integrations' => array(
								'DP Credit Integration' => array(
									'moneylender_code', 
									'moneylender_user_id', 
									//'credit_report_proxy_server' => array(), 
									'enable_auto_dp_submission' => array('type' => 'boolean'), 
									'monthly_dp_submission' => array('type' => 'boolean'), 
									'enable_dp_reports' => array('type' => 'boolean'), 
								), 
								'MLCB Integration' => array(
									// 'enable_mlcb_integration' => array('type' => 'boolean'), 
									'mlcb_api_key', 
									'mlcb_api_secret', 
									'make_mlcb_application_no_optional' => array('type' => 'boolean'),  
									'mlcb_application_number_prefix', 
									'prefix_start_date' => array('type' => 'date'), 
									'prefix_start_account_number',
									'override_mlcb_ip', 
									'enable_mlcb_direct_connection' => array('type' => 'boolean'), 
									'only_allow_download_mandatory_mlcb_reports' => array('type' => 'boolean'), 
									'enable_mlcb_43' => array('type' => 'boolean', 'label' => 'Enable MLCB 48')
								), 
								/*
								'Additional DP reports' => array(
									'dp_muserid' => array('label' => 'MUserID'), 
									'dp_mcode' => array('label' => 'MCode'), 
									'dp_license_number' => array('label' => 'License Number'), 
								), */
								'Google Calendar' => array(
									'google_calendar_email', 
									'google_calendar_password' => array('type' => 'password', 'hash' => 'none'),
								), 
								'Support Ticket System' => array(
									'support_api_url', 
								),
								'PMFT Updated List Api' => array(
									'pmft_updated_list_api_url', 
									'pmft_updated_list_api_key', 
								),
								'SMS Server' => array(
									'app_id', 
									'access_token', 
								), 
								'Frontline SMS Server' => array(
									'frontline_api_url', 
									'frontline_api_secret', 
								), 
								'Burstsms API settings' => array(
									'burstsms_api_key', 
									'burstsms_api_secret', 
									'burstsms_caller_id',
								), 
								'SMSSync' => array(
									'smssync_secret', 
								), 
								'replyX API settings' => array(
									'replyx_api_key', 
									'replyx_caller_id',
								), 
								'teddy' => array(
									'teddy_username', 
									'teddy_password',
									'teddy_caller_id',
								), 
								'twilio' => array(
									'twilio_account_sid', 
									'twilio_auth_token',
									'twilio_phone',
									'twilio_caller_id',
									'twilio_country_code',
								), 
								'SMS Config' => array(
									'active_sms_api' => array(
										'type' => 'list',
										'label' => 'Active SMS API',
										'data_set' => array('hoiio' => 'Hoiio', 'frontlinesms' => 'Frontline SMS', 'burstsms' => 'Burstsms', 'smssync' => 'SMSSync', 'replyx' => 'replyX', 'teddy' => 'teddy', 'twilio' => 'twilio'),
									), 
								),


							), 
						);

						if(get_option("lender_name") != 'VM Credit Pte Ltd') {
							unset($input_fields["CMS"]['Templates']['1st_reminder_letter_content']);
							unset($input_fields["CMS"]['Templates']['2nd_reminder_letter_content']);
						}

		// Settings visible only to root
		if(is_root())
		{
			$input_fields['API Integrations']['MLCB Integration']['enable_mlcb_integration'] = array('type' => 'boolean');
			$input_fields['Setup']['Configurations']['include_online_application'] = array('type' => 'boolean','label' => 'Advance Cash Online Application');
			$input_fields['Setup']['Configurations']['online_application_cap'] = array('type' => 'boolean','label' => '1st Capital Online Application');

			$input_fields['Setup']['Configurations']['online_application_apc'] = array('type' => 'boolean','label' => 'Advance Planners Credit Online Application');



			$input_fields['Setup']['Configurations']['online_application_365'] = array('type' => 'boolean','label' => '365 Credit Solutions Online Application');

			$input_fields['Setup']['FastMoney MYINFO settings'] = array(
									// 'enable_mlcb_integration' => array('type' => 'boolean'), 
									'fastmoney_myinfo_app_client_id', 
									'fastmoney_myinfo_app_client_secret',
									'fastmoney_myinfo_app_redirect_url',
									'fastmoney_myinfo_auth_level',
									'fastmoney_myinfo_api_authorise',
									'fastmoney_myinfo_api_token',
									'fastmoney_myinfo_api_person',
									'fastmoney_myinfo_app_signature_cert_private_key',
									'fastmoney_myinfo_signature_cert_public_cert'
								);

			

			$input_fields['Setup']['Configurations']['online_applications_gm'] = array('type' => 'boolean','label' => 'GM Creditz Online Application');

			$input_fields['Setup']['Configurations']['online_application_fortune'] = array('type' => 'boolean','label' => 'Fortune Credit Online Application');

			$input_fields['Setup']['Configurations']['online_application_bugis'] = array('type' => 'boolean','label' => 'Bugis Credit Online Application');			
			
			$input_fields['Setup']['Configurations']['online_application_a1_credit'] = array('type' => 'boolean','label' => 'A1 Credit Online Application');

			$input_fields['Setup']['Configurations']['enable_rebate'] = array('type' => 'boolean','label' => 'Enable 12Lend System');

			$input_fields['Setup']['Configurations']['fast_money_online_application'] = array('type' => 'boolean','label' => 'Fastmoney - Online Application');

			/*$input_fields['Setup']['Configurations']['lock_loan_plan_fields'] = array('type' => 'boolean',
				'label' => '1 2 Lend - Lock Loan Plan fields, Note of Contract');*/

		
			$input_fields['Setup']['Configurations']['cmr_hide_loans_if_followup_in_future'] = array('type' => 'boolean','label' => 'CMR Hide Loan');
			$input_fields['Setup']['Configurations']['cmr_calculator'] = array('type' => 'boolean','label' => '1st Capital CMR Calculator');
			$input_fields['Setup']['Configurations']['enable_qiannow_system'] = array('type' => 'boolean', 'label' => 'Enable Qiannow System');
			

			$input_fields['Setup']['Others']['interest_rate_max'] = array('label'=> 'Interest Rate (max)');
			$input_fields['Setup']['Others']['late_interest_rate_max'] = array('label'=> 'Late Interest Rate (max)');
			$input_fields['Setup']['Others']['admin_fee_percent_max'] = array('label'=> 'Admin Fee % (max)');

			$input_fields['Setup']['Others']['12Lend_default_late_fee'] = array('label'=> 'Default Late Fee');

			$input_fields['Setup']['Others']['12Lend_max_collections'] = array('label'=> 'Maximum Charge Collection');


			//'online_application_cap' => array('type' => 'boolean','label' => 'Online Application Form'),

		}
						
		//Google Authentication
		$class = 'Totp_auth';
		$paths = array( APPPATH.'lib/'.$class.EXT, BASEPATH.'lib/'.$class.EXT );
		foreach( $paths as $p ) 
			if( file_exists($p) ) 
			{
				//add this settings
				$input_fields['API Integrations']['Google Authentication'] = array(
					'totp_enabled' => array('type' => 'boolean', 'label' => 'Enable Google Authenticator'), 
				);
			}$_totp_class_exists = TRUE;
			
		$this->params = $input_fields;
	}
	
	function get_params()
	{
		return $this->params;
	}
}
