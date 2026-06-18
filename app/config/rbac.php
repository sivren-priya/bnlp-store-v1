<?php
/**
	Controllers that dont require RBAC permissions
*/
$config['no_rbac_controllers'] = array(
	'authentication' ,  
	'cronjob' , 
	'jscript' , 
	'page' , 
	'setting_ajax' ,  
	'user_setting' ,
	'api' ,
	'delta', 
	'helper', 
	'data_api', 
	'sms_rcv', 
	'smssync', 
	'oapp', 
	'oapps', 
	'sms_burstsms', 

	'patch', 
	'dpapi',
	'online_application_cap',
	'pdf',
	
);

/**
	Methods that dont require any permission
*/
$config['no_rbac_methods'] = array(
	'input_gate', 
	'redraw',
	'show_secondary_box',
	'bulk_action',
	'mlcb_gss_today',

);

/**
	Grouped RBAC permissions
*/
$config['group_rbac_methods'] = array(
	'*:input_gate' => array('add' , 'edit'),
	'*:redraw' => array('add' , 'edit'),
	'*:mini_add_form' => array('add') ,
	'*:get_secondary_module' => array('view') ,
	'*:copy' => array('add') ,
	
	#permission grid simplification
	'*:quick_search' => array('search') ,
	
	#Custom RBAC added

	'application:print_pdf' => array('view'),
	'application:print_cautionary_letter' => array('view'),
	'application:print_cautionary_letter_new' => array('view'),
	'application:approve' => array('view'),
	'application:approve_print' => array('view'),
	'application:download_existing_report' => array('view'),
	'application:get_mlcb_report' => array('view'),
	'application:has_mlcb_report' => array('view'),
	'application:loan_summary' => array('view'),
	'application:reject_delete_application' => array('delete'),
	'application:upload_documents' => array('view'),
	'application:pmft_updated_list' => array('view'),

	'application:showalltickets' => array('view'),
	'application:addticket_intermediate' => array('view'),
	'application:addticket' => array('add'),
	'application:addreply' => array('add'),
	'application:searchtickets' => array('view'),
	'application:supportTicketsPagination' => array('view'),
	
	'mlcb_application:download_existing_report_all' => array('mlcb_application' => array('download_existing_report')),
	// 'disbursement:print_all' => array('view'),
	'disbursement:print_all' => array('disbursement' => array('view'), 'application' => array('add')),
	'disbursement:print_all_new' => array('disbursement' => array('view'), 'application' => array('add')),
	//'disbursement:print_loan_proposal' => array('disbursement' => array('view'), 'application' => array('add')),
	//'disbursement:print_payment_voucher' => array('disbursement' => array('view'), 'application' => array('add')),
	'disbursement:print_pdf' => array('view'),
	'disbursement:print_loan_proposal' => array('view'),
	'disbursement:print_payment_voucher' => array('view'),
	'disbursement:print_payment_schedule' => array('view'),
	'disbursement:print_discharge_letter' => array('repayment' => array('view')), 
	'disbursement:print_discharge_letter_cmr' => array('repayment' => array('view')),
	'disbursement:qv_print_giro_form' => array('giro_form' => array('view'), 'application' => array('view')), 
	'disbursement:print_giro_form' => array('giro_form' => array('view'), 'application' => array('view')), 
	'disbursement:all_loans' => array('loans'),

	'disbursement:print_agreement' => array('view'),
	'disbursement:download_agreement' => array('view'),
	
	'caveat_letter:print_caveat_letter' => array('view'),
	'caveat_letter:get_borrower_address' => array('add'), 
	
	'borrower:addresss_search' => array('application' => array('add')),
	'loan_plan:get_details' => array('view'),
	'loan_plan:get_details' => array('application' => array('add')),
	'borrower:get_details' => array('application' => array('add')),
	'borrower:get_details_new' => array('application' => array('add')),
	'borrower:get_address' => array('application' => array('add')),
	'corporate_borrower:get_details' => array('application' => array('add')),
	'corporate_borrower:get_details_new' => array('application' => array('add')),
	
	'repayment:calculate_repayment' => array('view', 'demand_letter' => array('add')),
	'repayment:calculate_repayment_from_disbursement' => array('view', 'demand_letter' => array('add')),
	'repayment:get_outstanding' => array('view', 'demand_letter' => array('add')),
	
	'borrower_statement:search' => array('index'),
	'borrower_statement:print_borrower_statement' => array('index'),
	'borrower_statement:email_borrower_statement' => array('index'),
	'borrower_statement:print_account_statement' => array('index'),
	'borrower_statement:bulk_print' => array("index"), 
	'borrower_statement_new:search' => array('borrower_statement' => array('index')),
	
	 'rejected_borrower:view' => array('borrower' => array('view')),
	 'rejected_borrower:index' => array('borrower' => array('index')),
	 'rejected_borrower:add' => array('borrower' => array('add')),
	 'rejected_borrower:edit' => array('borrower' => array('edit')),
	 'rejected_borrower:search' => array('borrower' => array('search')),
	 'rejected_borrower:quick_search' => array('borrower' => array('search')),
	 'rejected_borrower:bulk_action' => array('borrower' => array('bulk_action')),
	 'rejected_borrower:delete' => array('borrower' => array('delete')),

	// 'mlcb_application:view' => array('application' => array('view')),
	// 'mlcb_application:index' => array('application' => array('view')),
	// 'mlcb_application:add' => array('application' => array('view')),
	// 'mlcb_application:edit' => array('application' => array('view')),
	// 'mlcb_application:search' => array('application' => array('view')),
	// 'mlcb_application:quick_search' => array('application' => array('view')),
	// 'mlcb_application:bulk_action' => array('application' => array('view')),
	// 'mlcb_application:delete' => array('application' => array('view')),
	// 'mlcb_application:print_pdf' => array('application' => array('view')),
	// 'mlcb_application:get_mlcb_report' => array('application' => array('view')),
	// 'mlcb_application:get_details' => array('application' => array('view')),
	// 'mlcb_application:reject_application' => array('application' => array('view')),
	// 'mlcb_application:submit_to_mlcb' => array('application' => array('view')),
	// 'mlcb_application:set_read_service_agreement' => array('application' => array('view')),

	'blacklist_reason:index' => array('borrower' => array('edit')),
	'blacklist_reason:view' => array('borrower' => array('edit')),
	'blacklist_reason:add' => array('borrower' => array('edit')),
	'blacklist_reason:edit' => array('borrower' => array('edit')),

	
	'repayment:print_pdf' => array('view'),

	'demand_letter:print_pdf' => array('view'),
	'demand_letter:account_numbers' => array('add'),
	'demand_letter:email_letter_pdf' => array('view'),
	'payment_due:insert_cmr_row_hide' => array('repayment' => array('add')),
	
	
	//'demand_letter_loan_amount_only:view' => array('demand_letter' => array('view')),
	'demand_letter_loan_amount_only:add' => array('demand_letter' => array('add')),
	'demand_letter_loan_amount_only:print_pdf' => array('demand_letter' => array('add')),
	'payment_due:demand_letter_loan_amount_only' => array('repayment' => array('print_payment_due')),
	'payment_due:get_repayment_listing' => array('repayment' => array('view')),
	'payment_due:get_due_for_discharge_letter' => array('repayment' => array('view')),

	'application_june:add' => array('application' => array('add')),
	'application_june:giveloan' => array('application' => array('add')),
	'application_june:giveloan_oct2015' => array('application' => array('add')),
	'application_june:edit' => array('application' => array('edit')),  
	'interview:un_search' => array('application' => array('add')),
	'interview:index' => array('application' => array('add')),
	
	'trial_balance:pdf' => array('index'),
	'trial_balance:excel' => array('index'),
	'trial_balance:pl_pdf' => array('index'),
	'trial_balance:pl_excel' => array('index'),
	'trial_balance:search' => array('index'),
	
	'agent_profit_loss:view' => array('index'),
	'agent_profit_loss:search' => array('index'),
	'agent_profit_loss:agent_pl' => array('index'),
	
	'form3:print_form3' => array('index'),
	'form3:search' => array('index'),
	
	'calculator:add' => array('index'),
	
	'follow_up:search' => array('view'),

	'consolidate:loan' => array('index'),
	'consolidate:view' => array('index'),
	'consolidate:print_pdf' => array('index'),
	'consolidate:print_variation_plan' => array('application' => array('index'), 'consolidate' => array('index')),
	
	'application:consolidation_summary' => array('consolidate' => array('index')),
	'application:payment_schedule' => array('consolidate' => array('index')),
	'payment_schedule:print_pdf' => array('consolidate' => array('index'), 'repayment' => array('add')),
	
	//'consolidate:loan' => array('payment_schedule' => array('print_pdf')),
	
	'payment_schedule:create_followup' => array('follow_up' => array('add')),
	'payment_schedule:new_ps_date_ajax' => array('repayment' => array('add')),    
	'payment_schedule:print_html' => array('repayment' => array('add')),
	'payment_schedule:get_remarks' => array('edit'),
	'repayment:payment_schedules_ajax' => array('repayment' => array('add')),
	'payment_due:payment_schedules_ajax' => array('repayment' => array('add')),
	'payment_due:new_ps_date_ajax' => array('repayment' => array('add')),    

	'bad_debt_recovery:index' => array('repayment' => array('add')),
	'bad_debt_recovery:add' => array('repayment' => array('add')),
	'bad_debt_recovery:edit' => array('repayment' => array('add')),
	'bad_debt_recovery:view' => array('repayment' => array('add')),
	'bad_debt_recovery:delete' => array('repayment' => array('add')),
	'bad_debt_recovery:search' => array('repayment' => array('add')),
	'bad_debt_recovery:quick_search' => array('repayment' => array('add')),
	'bad_debt_recovery:print_pdf' => array('repayment' => array('add')),
	'bad_debt_recovery:pdf' => array('repayment' => array('add')),
	'bad_debt_recovery:mini_add_form' => array('repayment' => array('add')),
	'bad_debt_recovery:export' => array('repayment' => array('add')),
	
	
	
	
	'application:detailed_view' => array('follow_up' => array('add')),        
	'payment_due:index' => array('repayment' => array('print_payment_due')),
	
	'payment_due:send_bulk_sms' => array('repayment' => array('print_payment_due')),
	'payment_due:cache_payment_due' => array('repayment' => array('print_payment_due')),
	'payment_due:get_result_more_details' => array('repayment' => array('print_payment_due')),
	'payment_due:overdue_report' => array('repayment' => array('print_payment_due')),
	'payment_due:overdues_without_followup' => array('repayment' => array('print_payment_due')),
	'payment_due:excel' => array('repayment' => array('print_payment_due_excel')),
	'payment_due:edit_loan_remarks' => array('repayment' => array('print_payment_due')),
	'payment_due:get_loan_remarks' => array('repayment' => array('print_payment_due')),
	'payment_due:get_borrower_remarks' => array('repayment' => array('print_payment_due')),
	'payment_due:edit_borrower_remarks' => array('repayment' => array('print_payment_due')),
	'payment_due:get_giro_details' => array('repayment' => array('print_payment_due')),
	'payment_due:edit_giro_details' => array('repayment' => array('print_payment_due')),

	
	'payment_due:create_followup' => array('follow_up' => array('add')),
	'payment_due:edit_followup' => array('follow_up' => array('edit')),
	'payment_due:delete_followup' => array('follow_up' => array('delete')),
	'payment_due:get_followup_details' => array('follow_up' => array('edit')),
	
	'payment_due:create_repayment' => array('repayment' => array('add')),
	'payment_due:edit_repayment' => array('repayment' => array('edit')),
	'payment_due:delete_repayment' => array('repayment' => array('delete')),
	'payment_due:get_repayment_details' => array('repayment' => array('edit')),

	'payment_due:declare_blacklist' => array('borrower' => array('edit')),
	
	'payment_due:get_next_receipt_number' => array('repayment' => array('add')),
	'payment_due:ajax_request' => array('repayment' => array('print_payment_due')),
	'payment_due:global_search' => array('repayment' => array('print_payment_due')),
	'payment_due:global_search_ajax' => array('repayment' => array('print_payment_due')),
	'hr_letter:print_pdf' => array('view'),
	
	'voucher:search' => array('trial_balance' => array('index')),
	'voucher:export' => array('trial_balance' => array('index')),
	'ledger:general_ledger' => array('trial_balance' => array('index')),

	'borrower:upload_image' => array('application' => array('add'), 'borrower' => array('add')),
	'repayment_mail_log:index' => array('soa_queue_email' => array('index')),
	'repayment_mail_log:delete' => array('soa_queue_email' => array('delete')),
	
	'receipt:print_pdf' => array('add'),
	'payment:print_pdf' => array('add'),

	'audit_report:get_audit_report' => array('index'),
	'audit_report:user_footprint' => array('index'),
	'audit_report:parse_audit_info' => array('index'),
	'audit_report:data_log' => array('index'),

	'diagnose:index' => array('audit_report' => array('index')),
	'diagnose:super_diagnostic' => array('application' => array('view')),

	'smschat:conversation' => array('application' => array('view')),
	'smschat:index' => array('application' => array('view')),

	'bank_review_dbs_csv_autosave:index' => array('bank_review' => array('index')), 
	'bank_review_dbs_csv_autosave:display_entries' => array('bank_review' => array('index')), 
	'bank_review_dbs_csv:index' => array('bank_review' => array('index')), 
	'bank_review_dbs_csv:display_entries' => array('bank_review' => array('index')), 
	'bank_review_dbs_ideal:index' => array('bank_review' => array('index')), 
	'bank_review_dbs_ideal:display_entries' => array('bank_review' => array('index')), 
	'bank_review_uob:index' => array('bank_review' => array('index')), 
	'bank_review_uob:display_entries' => array('bank_review' => array('index')), 
	'bank_review_uob2:index' => array('bank_review' => array('index')), 
	'bank_review_uob2:display_entries' => array('bank_review' => array('index')), 
	'bank_review_uob_csv:index' => array('bank_review' => array('index')), 
	'bank_review_uob_csv:display_entries' => array('bank_review' => array('index')), 
	'bank_review_posb_csv:index' => array('bank_review' => array('index')), 
	'bank_review_posb_csv:display_entries' => array('bank_review' => array('index')), 
	'bank_review_cash_float:index' => array('bank_review' => array('index')), 
	'bank_review_cash_float:display_entries' => array('bank_review' => array('index')), 

	'application:submit_to_mlcb' => array('add'),
	'repayment:submit_to_mlcb' => array('add'),	
		
	'repayment:send_repayment_email' => array('add'),
	'loan_cd:edit_cd' => array('repayment' => array('print_payment_due')),

	'online_application:index' => array('application' => array('view')),
	'online_application:create' => array('application' => array('view')),
	
	//'online_application:create' => array('index'),	
	'oapp/index' => array('online_application' => array('index')),
	
	//new
	'sms_log:view' => array('sms_log' => array('index')),
	'soa_queue_email:view' => array('soa_queue_email' => array('index')),
	'repayment_mail_log:view' => array('soa_queue_email' => array('index')),
	'payment_due:send_sms' => array('repayment' => array('view'), 'repayment' => array('index')),
	'repayment:sms' => array('repayment' => array('view'), 'repayment' => array('index')),
	'repayment:whatsapp' => array('repayment' => array('view'), 'repayment' => array('index')),
	'repayment:email_pdf' => array('repayment' => array('view'), 'repayment' => array('index')),
	'payment_due:whatsapp' => array('repayment' => array('view'), 'repayment' => array('index')),
	'bad_debt_recovery:whatsapp' => array('repayment' => array('view'), 'repayment' => array('index')),
	'bad_debt_recovery:email_receipts' => array('repayment' => array('view'), 'repayment' => array('index')),
	'repayment:email_receipts' => array('repayment' => array('index'), 'repayment' => array('view')),
	'payment_due:getSmsTemplates' => array('repayment' => array('view'), 'repayment' => array('index')),
	'payment_due:getSmsText' => array('repayment' => array('view'), 'repayment' => array('index')),
	
	'repayment_mail_log:search' => array('soa_queue_email' => array('index')),
	'soa_queue_email:search' => array('soa_queue_email' => array('index')),
	
	'payment_due:get_hidden_loans' => array('repayment' => array('index'), 'repayment' => array('view')),
	
	'diagnose:cache' => array('diagnose' => array('index')),
	'diagnose:archive' => array('diagnose' => array('index')),
	'diagnose:unarchive' => array('diagnose' => array('index')),
	'diagnose:current_vs_submitted_eir_conflict' => array('diagnose' => array('index')),
	'diagnose:postal_code_data_missing' => array('diagnose' => array('index')),
	'diagnose:mlas_connection_missing' => array('diagnose' => array('index')),
	'diagnose:eir_messed_up_by_edit' => array('diagnose' => array('index')),
	'diagnose:old_giro_bank_deleted_by_edit' => array('diagnose' => array('index')),
	'diagnose:cron_failure' => array('diagnose' => array('index')),
	
	
	'corporate_borrower:index' => array('borrower' => array('index')),
	'corporate_borrower:add' => array('borrower' => array('add')),
	'corporate_borrower:edit' => array('borrower' => array('edit')),
	'corporate_borrower:view' => array('borrower' => array('view')),
	
	'rebate12l:search' => array('repayment' => array('index')),
	'rebate12l:quick_search' => array('repayment' => array('index')),
	'rebate12l:index' => array('repayment' => array('index')),
	'rebate12l:apply_rebate' => array('repayment' => array('index')),
	'rebate12l:transfer_to_admin_fee' => array('repayment' => array('index')),
	
	'disbursement:email_contract' => array('application' => array('index')),
	
	
	 'mlcb_application:search' => array('mlcb_application' => array('index')),
	 'mlcb_application:get_applicant_details' => array('mlcb_application' => array('index')),
	 'mlcb_application:get_mlcb_report_43' => array('mlcb_application' => array('index')),
	 'mlcb_application:get_order_report_list' => array('mlcb_application' => array('index')),
	 'mlcb_application:get_order_report' => array('mlcb_application' => array('index')),
	 'mlcb_application:reaccess_mlcb_report' => array('mlcb_application' => array('index')),
	 'mlcb_application:consent' => array('mlcb_application' => array('index')),
	 'mlcb_application:download_existing_report' => array('mlcb_application' => array('index')),
	 'mlcb_application:download_existing_report_all' => array('mlcb_application' => array('index')),
	 'mlcb_application:print_pdf' => array('mlcb_application' => array('index')),
	 'mlcb_application:view' => array('mlcb_application' => array('index')),
	 'mlcb_application:get_uids_from_ma' => array('mlcb_application' => array('index')),
	 'mlcb_application:get_details' => array('mlcb_application' => array('index')),
	 'mlcb_application:reject_application' => array('mlcb_application' => array('index')),
	 'mlcb_application:set_read_service_agreement' => array('mlcb_application' => array('index')),
	 'mlcb_application:search' => array('mlcb_application' => array('index')),
	 'mlcb_application:quick_search' => array('mlcb_application' => array('index')),

	 'payment:search' => array('payment' => array('index')),
	 'payment:quick_search' => array('payment' => array('index')),
	 'payment:view' => array('payment' => array('index')),
	 'payment:detailed_view' => array('payment' => array('index')),
	 'payment:print_pdf' => array('payment' => array('index')),

	 'receipt:search' => array('receipt' => array('index')),
	 'receipt:quick_search' => array('receipt' => array('index')),
	 'receipt:view' => array('receipt' => array('index')),
	 'receipt:detailed_view' => array('receipt' => array('index')),
	 'receipt:print_pdf' => array('receipt' => array('index')),
	 
	 'reports:ageing_report' => array('reports' => array('index')),
	
	
);

$single_tick_functions = array("agent_profit_loss", "book_transfer", "borrower_statement", "ledger", 
"loan_plan", "account_transfer", "reports", "trial_balance", "consolidate", "interview", "hr_letter", "smschat", "online_application");

foreach($single_tick_functions as $v)
{	
	$config['group_rbac_methods']["$v:add"] = array('index');
	$config['group_rbac_methods']["$v:edit"] = array('index');
	$config['group_rbac_methods']["$v:view"] = array('index');
	$config['group_rbac_methods']["$v:delete"] = array('index');
	$config['group_rbac_methods']["$v:search"] = array('index');
	$config['group_rbac_methods']["$v:quick_search"] = array('index');
	$config['group_rbac_methods']["$v:print_pdf"] = array('index');
	$config['group_rbac_methods']["$v:pdf"] = array('index');
	$config['group_rbac_methods']["$v:mini_add_form"] = array('index');
	$config['group_rbac_methods']["$v:export"] = array('index');	
	$config['group_rbac_methods']["$v:detailed_view"] = array('index');
	$config['group_rbac_methods']["$v:copy"] = array('index');
}
