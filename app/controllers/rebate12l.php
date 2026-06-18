<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	application Module
	
*/
class rebate12l extends form
{
	function __construct()
	{
		parent::form('applications');
		 
		define('AJAX', false);
		load_helper("loan");
		load_helper("diagnostic");
		$this->set_config('disable_add' , 1);
		$this->set_config('disable_edit' , 1);
		$this->set_config('disable_delete' , 1);
		$this->bulk_action['delete'] = null;
		
		$this->set_smart_search_fields($smart_search);
		
		
	
		$roles = session_get('role_label');
		if(strpos($roles, "admin") !== false || session_get('username') == "root" || $this->access->get_permission("application", "assign_agent"))
		{
			
		}
		//$this->context_menu['apply_rebate'] = array('label' => 'Delete Disbursed Rebate', 'link' => 'rebate/delete_rebate/{did}');
		//$this->context_menu['transfer_to_admin_fee'] = array('label' => 'Transfer Rebate To Admin Fee', 'link' => 'rebate/transfer_to_admin_fee/{did}');
			
		
			if(1==1)	{
			$agent_clause = get_agent_books();
			if($agent_clause) $agent_clause = " AND $agent_clause";
			if(get_option('enable_bad_good_books_in_dropdown'))
				$book_hash = $this->db->get_hash("SELECT id, name FROM books WHERE Bank = '1' $agent_clause");
			else
				$book_hash = $this->db->get_hash("SELECT id, name FROM books WHERE Bank = '1' AND name NOT IN('Bad Debt Book', 'Goodwill Book') $agent_clause");
				//$book_hash = array('0' => 'Select') + $book_hash;
				$default_repayment_book_id = get_option("default_repayment_book_id");
				//$book_dd = drop_down_a("book_id", $book_hash, $default_repayment_book_id, "", true);

			$payment_type_hash = $this->db->get_hash("SELECT id, name FROM payment_types");
			$default_repayment_payment_type_id = get_option("default_repayment_payment_type_id") ? get_option("default_repayment_payment_type_id") : '1';
			
			
			$this->bulk_action['apply_rebate'] = array(
				'label' => 'Disburse Rebate' ,
				'form' => array(
					'repayment_date' => array('type' => 'date','label' => 'Date'),
					'book_id' => array(
						'type' => 'list', 
						'data_set' => $book_hash, 
						'default' => $default_repayment_book_id, 
						'rules' => 'required', 
					),
					'payment_type' => array(
						'type' => 'list', 
						'data_set' => $payment_type_hash, 
						'default' => $default_repayment_payment_type_id, 
						'rules' => 'required', 
					)
				), 
			);
			$this->context_menu['delete_rebate'] = array('label' => 'Delete Disbursed Rebate', 'link' => 'rebate12l/delete_rebate/{did}');
			$c_html = '
			<script>
			function reject_application_validate() {
				/*$("#bulk_apply_rebate #session_message").remove();
				if($("#bulk_apply_rebate #reason").val()=="OTHERS" && $("#bulk_apply_rebate #message").val()=="") {
					$( "<div id=\"session_message\"><ul class=\"message_error\"><li>Remarks field is required.</li></ul></div>" ).insertBefore( "#bulk_apply_rebate table.normal" );
					$("#bulk_apply_rebate #message").focus();
					return false;
				}
				
				 
				max length = 500 
				minus (the length of dropdown value) and minus (the length of string " | " as separator when sending it to MLCB)
				500 - select.val.length - 3 = new_max_len
				
				var new_max_len = 500 - $("#bulk_apply_rebate select#reason").val().length - 3;
				if($("#bulk_apply_rebate #message").val().length>new_max_len) {
					$( "<div id=\"session_message\"><ul class=\"message_error\"><li>Remarks has a maximum length of "+new_max_len+" chars.</li></ul></div>" ).insertBefore( "#bulk_apply_rebate table.normal" );
					return false;
				}
				*/
				return true;
			}
			$(document).ready(function(){ 
				$("body").addClass("application");
			
				$("select#reason option[value=\'\']").remove();
				$attr = $("#bulk_apply_rebate input[type=button]").attr("onclick");
				$("#bulk_apply_rebate input[type=button]").attr("onclick", "if(!reject_application_validate()) return false;"+$attr);
				$("#bulk_apply_rebate").live("dialogopen", function( event, ui ){ $(this).dialog({title:"Disburse Rebate"}); });
			});
			</script>
			<style>
			textarea:focus {background: #FFFBCF;}
			</style>
			';
			$this->custom_bottom_view( $c_html );
					
			}
		
		$view_fields = array( 
							//'id' => array('class' => 'auto'), 
							'date' => array('class' => 'auto', 'type'=>'date'), 
							'account_number' => array('class' => 'auto', 'label' => 'ACCOUNT', 'link' => 'disbursement/detailed_view/{did}'),
							
							'uid' => array('class' => 'auto', 'label' => "ID No."), 
							'borrower' => array('link' => 'borrower/detailed_view/{borrower_id}', 'label' => 'Customer'), 
							'owner' => array('class' => 'auto', '_distinction' => 'true'), 
							'rebate' => array('class' => 'auto', '_distinction' => 'true', 'label' => 'Rebate Applicable'),
							'rebate_status' => array('class' => 'auto', '_distinction' => 'true', 'label' => 'Rebate Status'),
							'disbursed_date' => array('class' => 'auto', '_distinction' => 'true', 'label' => 'Date disbursed'),
							
							'damount' => array('type' => 'currency', 'label' => 'Loan Amount'),
							'rebate_amount' => array('type' => 'currency', 'label' => 'Rebate Amount'),
							'rebate_paid' => array('type' => 'currency', 'label' => 'Rebate Paid'),
							
							
							);
							if(get_option("show_branch_selection")){
								$view_fields['branch_id']= array('label' => 'Office');
							}
							if(get_option("enable_qiannow_system")){
								$view_fields['referral']= array('label' => 'Referral');
								$view_fields['source_of_fund']= array('label' => 'SOF');
							}
						
		//if(get_option("enable_mlcb_integration")) $view_fields['mlcb_ref_no'] = array('label' => 'MLCB ref no.', 'class' => 'auto');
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
												 
												'borrower_type_id' => 'b.borrower_type_id', 
												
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
												'rebate_amount' => "(select sum(discount) from repayments where disbursement_id=d.id and deleted=0)",
												'rebate_paid' => "IF(rebate_applied_12l =1, (select sum(discount) from repayments where disbursement_id=d.id and deleted=0),0)",
												'disbursed_date' => "IF(rebate_applied_12l =1, (select DATE_FORMAT(date, '%d-%m-%Y') from vouchers where account_number=d.account_number and is_12l_disburse_rebate='1' and deleted=0 limit 1),'00-00-0000')",
												
												
												'rebate'=>"IF(rebate_applicable_12l =1, 'Yes','No')",
												'rebate_status'=>"IF(rebate_applicable_12l =1, (CASE rebate_applied_12l WHEN '0' THEN 'Pending' WHEN '1' THEN 'Disbursed' WHEN '2' THEN 'Expired' END),'N/A')",
												
												'status' => "CASE status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END", 
												'damount' => "d.amount",
												'remarks' => "IF(LENGTH(d.Remarks) > 0, 'Yes', '')", 
												'remarks_text' => 'd.Remarks', 
												'book' => 'b1.name', 
												'interest_calculation_method' => 'icm.name', 
												'installment_count' => 'd.installment_count', 
												'loan_maturity_date' => "(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY date DESC LIMIT 1)", 
												'outstanding_loans' => "IF((SELECT COUNT(*) FROM applications ap LEFT JOIN disbursements d ON ap.id = d.application_id WHERE borrower_id = b.id AND d.status IN('0') > 0), '1', '0')", 
												'returning_loan' => "(SELECT IF(COUNT(d1.id) > 0, 'Reloan', 'New Loan') FROM disbursements d1 LEFT JOIN applications ap ON d1.application_id = ap.id WHERE d1.id != d.id AND (d1.date < d.date OR (d1.date = d.date AND d1.id < d.id)) AND ap.borrower_id = b.id AND ap.deleted = 0)", 
												
												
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
								'where' => array("a.deleted = '0' and d.status='1' and d.rebate_applicable_12l='1' and d.rebate_applicable_12l='1'"),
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
		{}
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
	
	function get_context_menu($c)
	{
		$temp_context_menu = $this->context_menu;
		//remove menu
		if(trim($this->rset[$c]['rebate']) =='No')
		{
			
			unset($this->context_menu['apply_rebate']);
		}
		
		$context_menu =  $this->__call('get_context_menu', array($c));
		
		//bring back original context menu.
		$this->context_menu = $temp_context_menu;
		
		return $context_menu;
	}
	//function apply_rebate($did){
	function apply_rebate(){
		
		$db = load_class('database');
		foreach($_POST['id'] as $key=>$aid){
			
		
		$did = $db->get_first("SELECT id FROM `disbursements` where application_id='$aid' ");
		$account_number = $db->get_first("SELECT account_number FROM `disbursements` where application_id='$aid' ");
		$today=iso_date(P('repayment_date'), get_option('date_input_format' , '%d-%m-%Y') );
		
		
		
		$is_rebate_applicable = $already_applied = $db->get_first("SELECT rebate_applicable_12l FROM `disbursements` where id='$did' ");
		if($is_rebate_applicable==0){
			flash_message( 'error' , 'Rebate not application on account number : ' . $account_number );
			continue;
		}
		$already_applied = $db->get_first("SELECT rebate_applied_12l FROM `disbursements` where id='$did' ");
		if($already_applied!=0){
			flash_message( 'error' , 'Rebate already disbursed for  account number : ' . $account_number );
			continue;
		}
		
		$repayment_id = $db->get_first("SELECT id FROM `repayments` where disbursement_id='$did' and (permit_fee!=0 and acceptance_fee!=0)");
		
		$voucher_number = $db->get_first("SELECT MaxNo FROM books WHERE id = (SELECT book_id FROM repayments WHERE id = '$repayment_id')")+1;
		$borrower_id = $db->get_first("SELECT borrowers.id FROM applications LEFT JOIN borrowers ON applications.borrower_id = borrowers.id LEFT JOIN repayments ON repayments.application_id = applications.id WHERE repayments.id = '$repayment_id' ");
		
		$book_id=$_POST['book_id'];
		//$ledger_id = $db->get_first("SELECT id FROM ledgers WHERE name = 'Cash Book'");
		$ledger_id = $db->get_first("SELECT id FROM ledgers WHERE book_id = '$book_id'");
		
		//print $book_ledger_id = $db->get_first("SELECT id FROM ledgers WHERE book_id = (SELECT book_id FROM repayments where repayments.id = '$repayment_id')");
		
		$book_ledger_id = $db->get_first("SELECT id FROM ledgers WHERE book_id = '$book_id'");
		$payment_type_id=$_POST['payment_type'];
		//print "<pre>";print_r($_POST);die();
		$af = $this->db->get_first("select sum(discount) from repayments where disbursement_id='$did' and deleted=0");
		if($af > 0){
			
		
			//$today=date('Y-m-d');
			//Unapplied Receipt
			/*
			$sql = "
			INSERT INTO vouchers(date, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, entry_mode, voucher_number,payer_type_id, is_12l_rebate) 
			SELECT 
				'$today', 'P', 'R', id, $af, '$borrower_id', account_number, '$payment_type_id', (SELECT id FROM ledgers WHERE name = '2001120 - Other payables'), '$ledger_id', '0', 'M', '$voucher_number' ,payer_type_id, '1' FROM repayments WHERE  repayments.id = '$repayment_id';";
			*/
			$sql = "
			INSERT INTO vouchers(date, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, entry_mode, voucher_number,payer_type_id, is_12l_rebate, is_12l_disburse_rebate) 
			SELECT 
				'$today', 'P', 'R', id, $af, '$borrower_id', account_number, '$payment_type_id', (SELECT id FROM ledgers WHERE name = '2001120 - Other payables'), '$ledger_id', '0', 'M', '$voucher_number' ,payer_type_id, '1', '1' FROM repayments WHERE  repayments.id = '$repayment_id';";
			
			
			//die($sql);
			if(!$db->query($sql))
				die($sql." - ".$db->error_message()); //return false;

			$sql = "
			INSERT INTO vouchers(date, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, entry_mode, voucher_number,payer_type_id, is_12l_rebate, is_12l_disburse_rebate) 
			SELECT 
				'$today', 'R', 'R', id, $af, '$borrower_id', account_number, '$payment_type_id', '$ledger_id', $book_ledger_id, '0', 'M', '$voucher_number',payer_type_id, '1', '1' FROM repayments WHERE repayments.id = '$repayment_id';";
			if(!$db->query($sql)) 
				die($sql." - ".$db->error_message()); //return false;
			
			$sql="update disbursements set rebate_applied_12l=1 where id='$did'";
			if(!$db->query($sql)) 
				die($sql." - ".$db->error_message()); //return false;
			flash_message('info' , 'Rebate disbursed for account number:'.$account_number);
		}
		
		}
		
		goback();
		
	}
	
	function delete_rebate($did){
		$db = load_class('database');
		$account_number = $db->get_first("SELECT account_number FROM `disbursements` where id='$did' ");
		
		
		$already_applied = $db->get_first("SELECT rebate_applied_12l FROM `disbursements` where id='$did' ");
		if($already_applied){
			
			$is_applied=$db->get_first("SELECT count(*) FROM `vouchers` where account_number='$account_number' and  is_12l_disburse_rebate='1' and deleted='0'");
			if($is_applied > 0){
				$db->query("UPDATE vouchers SET deleted='1' WHERE account_number = '$account_number' and is_12l_disburse_rebate='1' ");
				$db->query("UPDATE disbursements SET rebate_applied_12l='0' WHERE  id='$did'  ");
				flash_message('info' , 'Deleted disbursed Rebate for account number:'.$account_number);
			}
		}else{
			flash_message( 'error' , 'Rebate not yet disbursed for account number : ' . $account_number );
			//continue;
		}
		//$db->query("UPDATE disbursements SET rebate_applied_12l='0' WHERE where id='$did'  ");
		goback();
	}
	function transfer_to_admin_fee($did, $last_repayment_id, $go_back=1){
		$db = load_class('database');
		
		//$repayment_id = $db->get_first("SELECT id FROM `repayments` where disbursement_id='$did' and (permit_fee!=0 and acceptance_fee!=0)");
		$repayment_id = $last_repayment_id;
		$today = $db->get_first("SELECT date FROM repayments WHERE id = '$repayment_id'");
		
		$voucher_number = $db->get_first("SELECT MaxNo FROM books WHERE id = (SELECT book_id FROM repayments WHERE id = '$repayment_id')")+1;
		$borrower_id = $db->get_first("SELECT borrowers.id FROM applications LEFT JOIN borrowers ON applications.borrower_id = borrowers.id LEFT JOIN repayments ON repayments.application_id = applications.id WHERE repayments.id = '$repayment_id' ");
		$ledger_id = $db->get_first("SELECT borrowers.ledger_id FROM applications LEFT JOIN borrowers ON applications.borrower_id = borrowers.id LEFT JOIN repayments ON repayments.application_id = applications.id WHERE repayments.id = '$repayment_id' ");
		$book_ledger_id = $db->get_first("SELECT id FROM ledgers WHERE book_id = (SELECT book_id FROM repayments where repayments.id = '$repayment_id')");

		
		$af = $this->db->get_first("select sum(discount) from repayments where disbursement_id='$did' and deleted=0");
		if($af > 0){
			//$today=date('Y-m-d');
			//Unapplied Receipt
			$sql = "
			INSERT INTO vouchers(date, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, entry_mode, voucher_number,payer_type_id, is_12l_rebate) 
			SELECT 
				'$today', 'P', 'R', id, $af, '$borrower_id', account_number, payment_type_id, (SELECT id FROM ledgers WHERE name = '4001110 - Interest Income'), (SELECT id FROM ledgers WHERE name = '2001120 - Other payables'), '0', 'M', '$voucher_number' ,payer_type_id, '1' FROM repayments WHERE repayments.id = '$repayment_id';";
			//die($sql);
			if(!$db->query($sql))
				die($sql." - ".$db->error_message()); //return false;

			$sql = "
			INSERT INTO vouchers(date, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, entry_mode, voucher_number,payer_type_id, is_12l_rebate) 
			SELECT 
				'$today', 'R', 'R', id, $af, '$borrower_id', account_number, payment_type_id, (SELECT id FROM ledgers WHERE name = '2001120 - Other payables'), (SELECT id FROM ledgers WHERE name = '4001110 - Interest Income'), '0', 'M', '$voucher_number',payer_type_id, '1' FROM repayments WHERE  repayments.id = '$repayment_id';";
			if(!$db->query($sql)) 
				die($sql." - ".$db->error_message()); //return false;
			
			//$sql="update disbursements set rebate_applied_12l=1 where id='$did'";
			//if(!$db->query($sql)) 
			//	die($sql." - ".$db->error_message()); //return false;
			
			flash_message('info' , 'Rebate Transfered to 2001120 - Other payables.');
			//goback();
		}
		if($go_back==1){
			goback();
		}
	}
}
//End