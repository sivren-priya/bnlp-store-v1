<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	disbursement Module
	
*/
class disbursement extends form
{
	function __construct()
	{
		parent::form('disbursements');
		
		load_helper("mpdf");
		load_helper("loan");
		
		define('AJAX', false);
		$this->set_config('disable_add' , 1);
		$this->set_config('disable_edit' , true);
		
		$this->set_config('disable_delete' , true);
		$this->bulk_action['delete'] = null;
		
		// if($this->access->get_permission("disbursement", "close_loan"))
		// {
		// 	$this->context_menu['close'] = array('label' => 'Close Loan', 'link' => 'disbursement/close_loan/{id}');
		// }
		// if($this->access->get_permission("disbursement", "open_loan"))
		// {
		// 	$this->context_menu['open'] = array('label' => 'Open Loan', 'link' => 'disbursement/open_loan/{id}');
		// }
		//$this->context_menu['bad'] = array('label' => 'Bad Debt', 'link' => 'disbursement/bad_debt/{id}');
		if(1==2){
		$this->context_menu['print_all'] = array('label' => 'Print All Docs', 'link' => 'disbursement/print_all/{id}');
		$this->context_menu['print_contract_note'] = array('label' => 'Print Contract Note', 'link' => 'disbursement/print_pdf/{id}');
		$this->context_menu['print_payment_voucher'] = array('label' => 'Print Payment Voucher', 'link' => 'disbursement/print_payment_voucher/{id}');
		$this->context_menu['print_payment_schedule'] = array('label' => 'Print Repayment Schedule', 'link' => 'disbursement/print_payment_schedule/{id}');
		$this->context_menu['consolidate'] = array('label' => '
			Consolidate', 'link' => 'consolidate/loan?application_id={application_id}');
		}
		unset($this->context_menu['edit']);
		#Changing the books appearing in the dropdown for disbursement based on the agent accessing the system
		$agent_clause = "";
		if(session_get('username') != "root" && !is_admin())
		{
			$vt_user_id = session_get('uid');
			$agent_id = $this->db->get_first("SELECT id FROM agents WHERE vt_user_id = '$vt_user_id'");
			if(!$agent_id && ( in_array("Sub Agent", session_get('roles')) || in_array("Sub Agent 2", session_get('roles')) || in_array("Sub Agent 3", session_get('roles')) ))
			{
				$parent_id = $this->db->get_first("SELECT parent_id FROM vt_users WHERE id = '$vt_user_id'");
				$agent_id = $this->db->get_first("SELECT id FROM agents WHERE vt_user_id = '$parent_id'");
			}
			if($agent_id)
			{
				if($this->db->get_first("SELECT COUNT(id) FROM books WHERE agent_id = '$agent_id'"))
				{
					$agent_clause = "AND agent_id = '$agent_id'";
					$cash_book_id = $this->db->get_first("SELECT id FROM books WHERE type = 'cash' AND Bank = '1' AND agent_id = '$agent_id' LIMIT 1");
				}
				else
				{
					$agent_clause = "AND agent_id = '0'";
				}
			}
			if(!$cash_book_id)
			{
				if(get_option('default_disbursement_book'))
				{
					$cash_book_id = get_option('default_disbursement_book');
				}
				else
				{
					$cash_book_id = $this->db->get_first("SELECT id FROM books WHERE type = 'cash' AND Bank = '1' LIMIT 1");
				}
			}
		}
		
		$key = array_search(">=", $_GET['operators']);
		if($_GET['fields'][$key] == "date")
		{
			$opening_date = $_GET['terms'][$key];
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
		}
		$key = array_search("<=", $_GET['operators']);
		if($_GET['fields'][$key] == "date")
		{
			$closing_date = $_GET['terms'][$key];
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
		}
		if($opening_date || $closing_date)
		{
			 //$due_repayment_clause = "AND date BETWEEN '$opening_date' AND '$closing_date'";
		}
		
		$available_fields = array(
								'id', 
								'date',  
								'account_number', 
								'borrower', 
								'amount',
								'paid', 
								'status', 
								'late_interest_rate', 
								'acceptance_fee', 
								'late_repayment_fee', 
								'legal_fee', 
								'payment_frequency', 
								'agent_id', 
								);
		$this->set_available_fields($available_fields);
		
		$view_fields = array( 
							//'id' => array('class' => 'auto', 'link' => 'disbursement/detailed_view/{id}'), 
							'date' => array('class' => 'auto', 'type' => 'date'),  
							'account_number' => array('class' => 'auto', 'label' => 'ACCOUNT', 'link' => 'disbursement/detailed_view/{id}'), 
							'uid' => array('class' => 'auto', 'label' => "ID No."), 
							'borrower' => array('link' => 'borrower/detailed_view/{borrower_id}'), 
							'amount' => array('class' => 'auto', 'type' => 'currency'),
							'due' => array('class' => 'auto', 'type' => 'currency', 'label' => 'Principal Due'), 
							'status' => array('class' => 'auto', 'distinction' => 'true'), 
							);
		$this->set_view_fields($view_fields);
		
		$view_fields_a = array( 
							'book', 
							'acceptance_fee', 
							'interest_rate', 
							'legal_fee', 
							'installment_count', 
							'first_payment_date' => array('type' => 'date'), 
							'last_payment_date' => array('type' => 'date'), 
							'late_fee', 
							'late_interest_rate', 
							'returning_loan', 
							'agent', 
							'os_late_fee' => array('type' => 'boolean'), 
							'borrower_annual_income', 
							'identification_type', 
							'interest_calculation_method', 
							'borrower_status', 
							'blacklist_reason', 
							);
		$this->set_view_fields_a($view_fields_a);
		
		$current_date = date('Y-m-d');
		$this->view_code = array(
								'select' => array(
												'd.*',
												'borrower' => 'b.name',
												'borrower_id' => 'b.id',  
												'borrower_status' => "CONCAT(IF(b.blacklisted = 1, 'Blacklisted', 'Normal'), (SELECT IF(COUNT(dl.id) > 0, CONCAT(' [condemn - ', COUNT(dl.id), ' times]'), '') FROM demand_letters dl LEFT JOIN applications ap ON ap.id = dl.application_id LEFT JOIN borrowers b1 ON ap.borrower_id = b1.id WHERE b1.id = b.id))", 
												'blacklist_reason' => "(SELECT name FROM blacklist_reasons WHERE id = b.blacklist_reason_id)", 
												'identification_type' => 'it.name',  
												'borrower_annual_income' => 'b.annual_income', 
												'uid' => 'b.uid',
												'due' => "d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = ap.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0) - (SELECT IFNULL(SUM(principal), 0) FROM bad_debt_recoveries WHERE application_id = ap.id AND deleted = 0)", 
												'status' => "CASE status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END", 
												'payment_frequency' => "tf.name",
												'vt_user_id' => "ap.vt_user_id",  
												'returning_loan' => "(SELECT IF(COUNT(d1.id) > 0, 'Returning Loan', 'New Loan') FROM disbursements d1 LEFT JOIN applications ap ON d1.application_id = ap.id WHERE d1.id != d.id AND d1.date <= d.date AND ap.borrower_id = b.id)", 
												//'agent_id' => 'ap.agent_id', 
												'agent' => '(SELECT name FROM agents WHERE vt_user_id = ap.vt_user_id)', 
												//'late_interest_rate' => "CONCAT(late_interest_rate, '% ', tf.name)"
												'last_payment_date' => "IF(status = 1, (SELECT date FROM repayments r WHERE d.id = r.disbursement_id AND r.deleted = 0 ORDER BY date DESC LIMIT 1), (SELECT date FROM payment_schedule ps WHERE d.id = ps.disbursement_id AND ps.deleted = 0 ORDER BY date DESC LIMIT 1))", 
												'os_late_fee' => "IF((SELECT SUM(principal) FROM payment_schedule WHERE application_id = ap.id AND date <= '$current_date' AND deleted = 0) > (SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ), '1', '0')", 
												'application_id' => "ap.id", 
												'interest_calculation_method' => 'icm.name', 
												'book' => 'b.name', 
												) ,
									
								'from' => "disbursements d ",
								'master' => 'd', 
								'join' => array(
										'applications ap ON ap.id = d.application_id', 
										'borrowers b ON ap.borrower_id = b.id', 
										'books b1 ON d.book_id = b1.id', 
										'identification_types it ON b.identification_type_id = it.id', 
										'time_frequencies tf ON d.payment_frequency_id = tf.id', 
										'interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id', 
										//'time_frequencies tf ON d.late_interest_frequency_id=tf.id'
									),
								'where' => array("ap.deleted = '0'"),
								);
		
		$input_fields = array(
							array(
								array(
									'loan_plan_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('loan_plan_id', 'loan_plans', 'id', 'name', 'name'), 
										'label'=>'Loan Plan', 
										'intable' => 'no', 
										'buttons' => array(), 
										'has_first' => array('0', 'Select Premade Loan Plan'), 
										'rules' => 'required', 
										/*'events' => array(
											'client' => array('onchange' => 'apply_loan_plan'),
										),*/ 
										//'width' => '4', 
									),
									'application_id' => array(
										'type' => 'list' ,
										'label' => "Account No.", 
										'data_set' => $this->account_numbers() ,
									),
									'amount' => array(
										'label'=>'Amt Disbursed', 
										'rules' => 'required', 
									), 
									'installment_count' => array(
										'label' => 'Installments', 
										//'type'=>'numeric', 
										'rules' => 'required', 
										'width' => '1', 
									), 
									'language_code' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('language_code', 'vt_languages', 'code', 'name', 'name'), 
										'label'=>'Language', 
										'buttons' => array(), 
										'rules' => 'required', 
										'default' => 'en',
										'width' => '1',  
									),
									'date' => array(
										'type' => 'date', 
										'label' => 'Date of Loan', 
										'default' => date('d-m-Y'), 
										'rules' => 'required', 
									),
									'first_payment_date' => array(
										'type' => 'date', 
										'label' => '1st Pay Date', 
										'width' => '1', 
										'rules' => 'required', 
									),
									'second_payment_date' => array(
										'type' => 'date', 
										'label' => '2nd Pay Date', 
										'width' => '1', 
										'intable' => 'no', 
									),
									'book_id' => array(
										'type'=>'dropdown',
										'has_first' => array('0'),  
										'dropdowndata'=>array('book_id', 'books', 'id', 'name', 'name'), 
										'label'=>'Book 1', 
										'where'=>"Bank='1' $agent_clause", 
										'module'=>'ledger', 
										'class'=>'ledger', 
										'buttons' => array(),
										'rules' => 'required', 
										'width' => '1', 
										'default' => $cash_book_id, 
									),
									'book_amount' => array('label' => 'Amount 1', 'width' => '1', ), 
									'payment_type_id' => array(
										'type'=>'dropdown', 
										'has_first' => array('0'),  
										'dropdowndata'=>array('payment_type_id', 'payment_types', 'id', 'name', 'name'), 
										'label'=>'Pay Type 1', 
										'rules' => 'required', 
										'buttons' => array(), 
										'width' => '1', 
									),
									'transaction_number' => array('label' => 'Txn No 1', 'width' => '1', ),
									'book_id1' => array(
										'type'=>'dropdown',
										'has_first' => array('0'),  
										'dropdowndata'=>array('book_id', 'books', 'id', 'name', 'name'), 
										'label'=>'Book 2', 
										'where'=>"bank='1'", 
										'module'=>'ledger', 
										'class'=>'ledger', 
										'buttons' => array(),
										'width' => '1', 
									),
									'book_amount1' => array('label' => 'Amount 2', 'width' => '1', ), 
									'payment_type_id1' => array(
										'type'=>'dropdown', 
										'has_first' => array('0'),  
										'dropdowndata'=>array('payment_type_id', 'payment_types', 'id', 'name', 'name'), 
										'label'=>'Pay Type 2', 
										'buttons' => array(), 
										'width' => '1', 
									),
									'transaction_number1' => array('label' => 'Txn No 2', 'width' => '1', 'intable' => 'no'),
									//'enable_cash' => array('type' => 'boolean'),
									//'cash_payment' => array(),
									'payment_frequency_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('payment_frequency_id', 'time_frequencies', 'id', 'name', 'name'), 
										'label'=>'Pay Freq.', 
										'buttons' => array(), 
										'rules' => 'required', 
										'default' => '4', 
										'width' => '1', 
									),  
								), 
								/*'Loan Plan' => array(
									
								),*/ 
								'Interest Information' => array(
									'interest_rate' => array('type'=>'numeric', 'width' => '1',), 
									'late_interest_rate' => array('type'=>'numeric', 'width' => '1', 'label' => 'Late Int. Rate'), 
									'interest_frequency_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('interest_frequency_id', 'time_frequencies', 'id', 'name', 'name'), 
										'label'=>'Frequency', 
										'buttons' => array(), 
										'width' => '1',
									),
									/*'late_interest_frequency_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('late_interest_frequency_id', 'time_frequencies', 'id', 'name', 'name'), 
										'label'=>'Late Interest Frequency', 
										'buttons' => array(), 
									),
									*/
									'interest_calculation_method_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('interest_calculation_method_id', 'interest_calculation_methods', 'id', 'name', 'name'), 
										'label'=>'Calculation', 
										'buttons' => array(), 
										'width' => '1',
									),
								), 
								'Fees' => array(
									'acceptance_fee_percent' => array(
										'label' => 'Acceptance(%)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_fee'),
										), 
										'width' => '1', 
									), 
									'acceptance_fee' => array(
										'label' => 'Acceptance($)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_percent'),
										), 
										'width' => '1', 
									), 
									/*
									'late_repayment_fee_percent' => array(
										'label' => 'Late Interest(%)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_fee'),
										), 
										'width' => '1', 
									), 
									'late_repayment_fee' => array(
										'label' => 'Late Interest($)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_percent'),
										), 
										'width' => '1', 
									),
									*/ 
									'late_fee_percent' => array(
										'label' => 'Late Fee(%)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_fee'),
										), 
										'width' => '1', 
									), 
									'late_fee' => array(
										'label' => 'Late Fee($)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_percent'),
										), 
										'width' => '1', 
									), 
									'legal_fee_percent' => array(
										'label' => 'Legal Fee(%)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_fee'),
										), 
										'width' => '1', 
									), 
									'legal_fee' => array(
										'label' => 'Legal($)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_percent'),
										), 
										'width' => '1', 
									), 
									'renewal_fee_percent' => array(
										'label' => 'Renewal(%)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_fee'),
										), 
										'width' => '1', 
									), 
									'renewal_fee' => array(
										'label' => 'Renewal($)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_percent'),
										), 
										'width' => '1', 
									), 
									'contract_variation_fee_percent' => array(
										'label' => 'Contract Var.(%)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_fee'),
										), 
										'width' => '1', 
									), 
									'contract_variation_fee' => array(
										'label' => 'Contract Var.($)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_percent'),
										), 
										'width' => '1', 
									), 
									'cheque_dishonour_fee_percent' => array(
										'label' => 'Cheque/GIRO(%)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_fee'),
										), 
										'width' => '1', 
									), 
									'cheque_dishonour_fee' => array(
										'label' => 'Cheque/GIRO($)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_percent'),
										), 
										'width' => '1', 
									), 
									'termination_fee_percent' => array(
										'label' => 'Termination(%)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_fee'),
										), 
										'width' => '1', 
									), 
									'termination_fee' => array(
										'label' => 'Termination($)', 
										'events' => array(
											'client' => array('onchange' => 'calculate_percent'),
										), 
										'width' => '1', 
									), 
									'eir' => array('label' => 'EIR'), 
									'Remarks' => array('type' => 'multitext'), 
									'un_search_remarks' => array('type' => 'multitext'), 
									'un_search_datetime' => array('width' => '4'), 
									'giro_bank', 
									'giro_bank_id' => array(
										'type'=>'dropdown', 
										'has_first' => array('0'),  
										'dropdowndata'=>array('giro_bank_id', 'giro_banks', 'id', 'name', 'name'), 
										'label'=>'GIRO Bank Proper', 
										'buttons' => array(), 
										'width' => '1', 
									),
									'giro_branch', 
									'giro_account_number', 
									'borrower_bank_account_number', 
									'giro_approval_date' => array('type' => 'date'), 
									'dda_number', 
									'irr' => array('label' => 'PIR'), 
									'security_details' => array('type' => 'multitext'), 
								), 
								/*'Repayment Information' => array(
									
									
								), */
								'Bad Debt' => array(
									'bad_debt' => array(
										'type' => 'boolean', 
										'intable' => 'no', 
										'width' => '4', 
									), 
									//'bad_debt_reason' => array('type' => 'multitext', 'style' => array('height' => '35px'), 'label' => 'Reason')
								), 
								'Print' => array(
									'print' => array(
										'type' => 'boolean', 
										'intable' => 'no', 
										'width' => '4', 
									),
								)
							), 
						);
		$this->set_input_fields($input_fields);
		
		$this->secondary_modules = array(
			'payment_schedule' => 'disbursement_id', 
			'repayment' => 'disbursement_id', 
			'follow_up' => 'disbursement_id', 
		);
		
		if(session_get('username') != "superadmin" && session_get('username')) $this->enable_ro('vt_user_id');
		
	}
	
	function process_view_data()
	{
		foreach($this->rset as &$row)
		{
			$row['acceptance_fee'] = "$".$row['acceptance_fee'];
			$row['interest_rate'] = $row['interest_rate']."%";
			$row['late_fee'] = "$".$row['late_fee'];
			$row['late_interest_rate'] = $row['late_interest_rate']."%";
		}
		
		$this->__call('process_view_data');
	}
	
	function view() 
	{
		$this->called_method = 'view';
		
		#Conditional filter to work only on view pages to display current date's entries only
		$current_date = date("Y-m-d");
		$this->view_code['where'][] = "d.date = '$current_date'";
		
		// Display#print_data_table
		$this->print_data_table('view');
		
	}
	
	function add()
	{
		$this->called_method = 'add';
		$this->input_fields[0][0]['application_id'] = array(
			'type' => 'list' ,
			'data_set' => $this->account_numbers('add') ,
			'label' => "Account No.", 
		);
		$this->init_input_fields();
		
		return $this->_handler_add();
	}
	
	function process_data_set()
	{
		if($this->called_method == 'add')
		{
			$application_id = $this->get_input('account_number');
			
			//Define agent share in disbursement table
			$query = $this->db->query("SELECT principal_share, interest_share, late_fee_share, late_interest_share FROM agents a LEFT JOIN applications ap ON ap.agent_id=a.id WHERE ap.id = '$application_id'");
			if(mysqli_num_rows($query) > 0)
			{
				$result = mysqli_fetch_assoc($query);
				$this->data_set['agent_principal_share'] = $result['principal_share'];
				$this->data_set['agent_interest_share'] = $result['interest_share'];
				$this->data_set['agent_late_fee_share'] = $result['late_fee_share'];
				$this->data_set['agent_late_interest_share'] = $result['late_interest_share'];
			}
			
			//Terms and conditions to be saved for the disbursement
			$this->data_set['terms_and_conditions'] = get_option('terms_and_conditions');
		}
		if($this->called_method == 'edit')
		{
			$bad_debt = $this->get_input('bad_debt');
			if($bad_debt)
			{
				//Status - 1: Closed, 2: BadDebt, 0: Active
				$this->data_set['status'] = "2";
			}
			else
			{
				//Status - 1: Closed, 2: BadDebt, 0: Active
				$this->data_set['status'] = "0";
			}
		}
	}
	
	function do_after_insert($id)
	{
		#Input variables
		$book_id = $this->get_input('book_id');
		$date = $this->get_input('date');
		$amount = $loan_amount = $this->get_input('amount');
		$application_id = $this->get_input('account_number');
		$interest_rate = $this->get_input('interest_rate');
		$payment_terms = $this->get_input('installment_count');
		$payment_type_id = $this->get_input('payment_type_id');
		
		
		#Create Voucher entry
		$account_number = $this->db->get_first("SELECT account_number FROM applications WHERE application_id = '$application_id'");
		$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications ap WHERE ap.id = '$application_id'");
		$ledger_id = $this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower_id'");
		$surety_id = $this->db->get_first("SELECT b.id FROM applications ap LEFT JOIN borrowers b ON ap.surety_id=b.id WHERE ap.id = '$application_id'");
		$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1;
		$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id='$book_id'");
		
		if($this->db->query("
		INSERT INTO vouchers
		(date, voucher_number, transaction_type, pay_type, reference_number, amount, borrower_id, surety_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id) 
		VALUES('$date', '$voucher_number', 'P', 'D', '$id', '$amount', '$borrower_id', '$surety_id', '$account_number', '$payment_type_id', '$ledger_id', '$book_ledger_id', '$book_id')"))
		{
			if($this->db->query("UPDATE disbursements SET voucher_number = '$voucher_number', account_number = '$account_number' WHERE id = '$id'"))
			{
				$this->db->query("UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id'");
			}
		}
		else
		{
			flash_message("error", "INSERT INTO vouchers (date, voucher_number, transaction_type, pay_type, reference_number, amount, borrower_id, surety_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id) VALUES('$date', '$voucher_number', 'P', 'D', '$id', '$amount', '$borrower_id', '$surety_id', '$account_number', '$payment_type_id', '$ledger_id', '$book_ledger_id', '$book_id')");
		}
		
		#Create repayment entries with due dates
		#Repayment variables
		$interest_frequency = 1/$this->db->get_first("SELECT ratio FROM time_frequencies WHERE id = '".$this->get_input('interest_frequency_id')."'"); //In years
		$query = $this->db->query("SELECT name, ratio FROM time_frequencies WHERE id = '".$this->get_input('payment_frequency_id')."'");
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			
			if($r['name'] == "daily") $addition = "1 day";
			if($r['name'] == "weekly") $addition = "7 day";
			if($r['name'] == "bi-weekly") $addition = "14 day";
			if($r['name'] == "monthly") $addition = "1 month";
			if($r['name'] == "annually") $addition = "1 year";
			
			$payment_frequency = 1/$r['ratio']; //In years
		}
	
		$term_interest = $amount*$interest_rate/100; //Generally Annual Interest
		$total_interest = $term_interest * $payment_terms*$payment_frequency/$interest_frequency;
	
	
		$principal = round($amount/$payment_terms, 2);
		$interest = round($total_interest/$payment_terms, 2);
		$first_payment_date = iso_date($this->get_input('first_payment_date'), '%Y-%m-%d');
		
		#Insert repayment due dates in google calendar
		for($i = 0; $i<$payment_terms; $i++)
		{
			$insert_principal = $principal;
			$insert_interest = $interest;
			
			if($payment_terms - $i == 1)
			{
				$extra_principal = $principal*$payment_terms - $amount;
				if($extra_principal != 0)
				{
					$insert_principal = $insert_principal - $extra_principal;
				}
				$extra_interest = $interest*$payment_terms - $total_interest;
				if($extra_interest != 0)
				{
					$insert_interest = $insert_interest - $extra_interest;
				}
			}
			$sum_amount = $insert_principal+$insert_interest;
			$sql_values[] = "('$id', '$first_payment_date'+ interval $i*$addition, '$sum_amount',  '$insert_principal', '$insert_interest')";
		}
		$sql_values = implode(", ", $sql_values);
		$sql = "INSERT INTO payment_schedule(disbursement_id, date, amount, principal, interest) VALUES$sql_values";
		if($this->db->query($sql))
		{
			#Google Calendar entries
			$gc = load_class("Gcalendar");
			
			//Get borrower and loan details for google calendar entry
			$query = $this->db->query("SELECT name, hand_phone, home_phone, work_phone FROM borrowers b LEFT JOIN applications ap ON ap.borrower_id = b.id WHERE ap.id = '$application_id'");
			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$borrower = $r['name'];
				$hand_phone = $r['hand_phone'];
				$home_phone = $r['home_phone'];
				$work_phone = $r['work_phone'];
			}
			
			$result = $this->db->query("SELECT * FROM payment_schedule WHERE disbursement_id='$id' AND deleted = 0");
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
		
		//$this->print_all($id);
	}
	
	function do_after_update($id)
	{
		if($this->get_input('bad_debt'))
		{
			#Calculate pending principal
			$sql = "SELECT d.amount-IFNULL(SUM(repayments.principal), 0) as outstanding_principal FROM disbursements d LEFT JOIN repayments ON repayments.account_number = d.account_number AND repayments.deleted = 0  WHERE d.id = '$id'";
			$outstanding_principal = $this->db->get_first($sql);
			
			if($outstanding_principal > 0)
			{
				#Transactions and lock starts
				$this->db->query("SET autocommit=0;");
				$this->db->query("LOCK TABLES applications ap WRITE, disbursements d WRITE, repayments WRITE, vouchers WRITE, books WRITE, payment_types WRITE, ledgers WRITE;");
			
				#Create repayment entry with pending principal
				$sql = "SELECT ap.id, ap.account_number FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE d.id = '$id'";
				if($result = $this->db->query($sql))
				{
					if(mysqli_num_rows($result) == 1)
					{
						$r = mysqli_fetch_assoc($result);
						$application_id = $r['id'];
						$account_number = $r['account_number'];
					}
				}
				else
				{
					flash_message("error", $this->db->error_message());
				}
				$date = date("Y-m-d");
				$remarks = "Bad Debt";
				$voucher_number = "";
				$transaction_number = "";
				$book_id = $this->db->get_first("SELECT id FROM books WHERE name = 'Cash Book'");
				$payment_type_id = $this->db->get_first("SELECT id FROM payment_types WHERE name = 'Cash'");
			
				$sql = "INSERT INTO repayments(disbursement_id, application_id, account_number, date, voucher_number, payer_type_id, other_payer_name, amount, transaction_number, remarks, principal, receipt_number, outstanding_principal, payment_type_id, book_id) VALUES('$id', '$application_id', '$account_number', '$date', '$voucher_number', '3', 'Bad Debt', '$outstanding_principal', '$transaction_number', '$remarks', '$outstanding_principal', '$receipt_number', '0', '$payment_type_id', '$book_id')";
				if($this->db->query($sql))
				{
					#Last inserted repayment ID
					$repayment_id = $this->db->get_last_insert_id();
				
					#Create Voucher entry for the false repayment entry
					$disbursement_id = $id;
					$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications ap WHERE ap.id = '$application_id'");
					$ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE name = 'Bad Debt'"); // Ledger ID of Account Bad Debt, not the borrower because the borrower isn't paying anything
					$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1;
					$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id='$book_id'");
		
					if($this->db->query("
					INSERT INTO vouchers
					(date, voucher_number, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id) 
					VALUES('$date', '$voucher_number', 'R', 'R', '$repayment_id', '$outstanding_principal', '$borrower_id', '$account_number', '$payment_type_id', '$ledger_id', '$book_ledger_id', '$book_id')"))
					{
						if($this->db->query("UPDATE repayments SET voucher_number = '$voucher_number' WHERE id = '$repayment_id'"))
						{
							if($this->db->query("UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id'"))
							{
								#Create expense entry with pending principal - basically a simple entry in the vouchers table
								$transaction_number = "";
								$particulars = "";
								$transaction_type = "P";
								$pay_type = "O";
								$reference_number = 0; //Its 0 for non-loan txns
								$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1;
								$narration = "Bad Debt";
			
								$sql = "INSERT INTO vouchers(date, voucher_number, transaction_type, pay_type, reference_number, amount, narration, transaction_number, particulars, borrower_id, surety_id, payer_type_id, account_number, payment_type_id, entry_mode, ledger_id, book_ledger_id, parent_voucher_id, book_id) VALUES('$date', '$voucher_number', '$transaction_type', '$pay_type', '$reference_number', '$outstanding_principal', '$narration', '$transaction_number', '$particulars', '$borrower_id', '$surety_id', '$payer_type_id', '$account_number', '$payment_type_id', '$entry_mode', '$ledger_id', '$book_ledger_id', '$parent_voucher_id', '$book_id')";
								if(!$this->db->query($sql))
								{
									flash_message("error", "Failed to make expense entry for the Bad Debt");
					
									#Rollback
									$this->db->rollback();
								}
							}
							else
							{
								flash_message("error", "Failed to increase Max No of the Cash book after creation of voucher");
					
								#Rollback
								$this->db->rollback();
							}
						}
						else
						{
							flash_message("error", "Failed to set voucher number for the repayment");
					
							#Rollback
							$this->db->rollback();
						}
					}
					else
					{
						flash_message("error", "Failed to create voucher entry for the dummy repayment.");
					
						#Rollback
						$this->db->rollback();
					}
				}
				else
				{
					flash_message("error", "Failed to record repayment entry. - ".$this->db->error_message()." - ".$sql);
				
					#Rollback
					$this->db->rollback();
				}
			
				#TRANSACTION SHOULD END HERE
				$this->db->commit();
				$this->db->query("UNLOCK TABLES;");
			}
			else
			{
				flash_message("error", "This loan does not have any outstanding principal hence cannot be marked as Bad Debt. Use the Close Loan option instead.");
			}
		}
		if($this->get_input('print'))
		{
			$this->print_all($id);
		}
	}
	
	function print_all($id, $mode='I')
	{
		get_all_signatures($id);

		#Terms of loan
		$terms_of_loan_content_html = $this->terms_of_loan_content($id);

		//Get application form
		if($application_id = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '$id'"))
		{
			$a = $this->load->controller("application");
			$application_html = $a->pdf_content($application_id);
		}
		
		//Get dirbursement form
		$disbursement_html = $this->pdf_content($id);
		
		//Get payment voucher
		$payment_voucher_html = $this->payment_voucher_content($id);
		
		//Get payment schedule
		$payment_schedule_html = $this->payment_schedule_content($id);
		
		//Get Waiver Form
		if(SYSTEM != "allesautos")
			$waiver_form_html = $this->waiver_form_content($id);

		//Get customer due diligence
		$due_diligence_html = $this->due_diligence_content($id);
		
		if(SYSTEM != "allesautos")
			$pages = array($terms_of_loan_content_html, $application_html, $disbursement_html, $payment_voucher_html, $payment_schedule_html, $waiver_form_html, $due_diligence_html);
		else
			$pages = array($terms_of_loan_content_html, $application_html, $disbursement_html, $payment_voucher_html, $payment_schedule_html, $due_diligence_html);
		
		if(get_option('include_cautionary_letter_in_print_all'))
		{
			$o = $this->load->controller('application');
			$cautionary_letter_html = $o->print_cautionary_letter($id, true, $show_page = false);
			$pages[] = $cautionary_letter_html;
		}
		
		$_sql = "SELECT (
			SELECT IF(COUNT(d1.id) > 0, 'Reloan', 'New Loan') 
			FROM disbursements d1 
			LEFT JOIN applications ap ON d1.application_id = ap.id 
			WHERE d1.id != d.id 
			AND (d1.date < d.date OR (d1.date = d.date AND d1.id < d.id)) 
			AND ap.borrower_id = b.id 
			AND ap.deleted = 0
		) as returning_loan 
		
		FROM applications a LEFT JOIN borrowers b ON b.id = a.borrower_id LEFT JOIN disbursements d ON d.application_id = a.id
		WHERE d.id = '$id'";
		
		//Optionally include Giro form in print_all
		if(get_option('print_giro_form') && $this->db->get_first($_sql) == "New Loan") $pages[] = $this->giro_form($id);
		
		//Get Caveat letter
		if(get_option('print_caveat_letter')) $pages[] = $this->caveat_letter_content($id);
		
		$destination = "files/disbursements/{$id}.pdf";
		
		if(!file_exists("files/disbursements"))
			mkdir("files/disbursements");

		mpdf ($destination, $pages, true, 'portrait', $mode);

		return $destination;
	}

	function print_all_new($id, $mode='I')
	{
		//Get application form
		if($application_id = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '$id'"))
		{
			$a = $this->load->controller("application");
			$application_html = $a->pdf_content_new($application_id);
		}

		$disbursement_html = $this->pdf_content_new($id);
		$payment_voucher_html = $this->payment_voucher_content($id);
		$payment_schedule_html = $this->payment_schedule_content_new($id);
		$waiver_form_html = $this->waiver_form_content($id); //echo $waiver_form_html; die;
		$declaration_html = $this->declarations_content($id);
		
		//$pages = array($application_html, $disbursement_html, $payment_schedule_html, $declaration_html, $waiver_form_html);
		//$pages = array($application_html, $disbursement_html, $payment_schedule_html, $declaration_html);
		//removed application_html by Nathan request on 21-10-20
		if(get_option('enable_old_lon_application')){
			$pages = array($application_html, $disbursement_html, $payment_schedule_html, $declaration_html);
		}else{
			$pages = array($disbursement_html, $payment_schedule_html, $declaration_html);	
		}
		


		
		if(get_option('include_waiver_form_in_print_all'))
		{
			$pages[] = $waiver_form_html;
		}
		if(get_option('include_cautionary_letter_in_print_all'))
		{
			
			$o = $this->load->controller('application');
			$cautionary_letter_html = $o->print_cautionary_letter_new($id, true, $show_page = true);
			$pages[] = $cautionary_letter_html;
		}
		
		$_sql = "SELECT (
			SELECT IF(COUNT(d1.id) > 0, 'Reloan', 'New Loan') 
			FROM disbursements d1 
			LEFT JOIN applications ap ON d1.application_id = ap.id 
			WHERE d1.id != d.id 
			AND (d1.date < d.date OR (d1.date = d.date AND d1.id < d.id)) 
			AND ap.borrower_id = b.id 
			AND ap.deleted = 0
		) as returning_loan 
		
		FROM applications a LEFT JOIN borrowers b ON b.id = a.borrower_id LEFT JOIN disbursements d ON d.application_id = a.id
		WHERE d.id = '$id'";
		
		//Optionally include Giro form in print_all
		if(get_option('print_giro_form') && $this->db->get_first($_sql) == "New Loan") $pages[] = $this->giro_form($id);
		
		//Get Caveat letter
		if(get_option('print_caveat_letter')) $pages[] = $this->caveat_letter_content($id);
		
		$destination = "files/disbursements/{$id}.pdf";
		
		if(!file_exists("files/disbursements"))
			mkdir("files/disbursements");
		/* sarmila start modified for QV: Additional Page in Contract */
		if(get_option("lender_name")=='QV CREDIT PTE LTD')
		{
			$o 			  = $this->load->controller('application');
			
			if(!is_dir("files/qv_lender_letter/"))
			mkdir("files/qv_lender_letter", 0777, true);

			$destinations = "files/qv_lender_letter/{$id}.pdf";
			$o->qv_mpdf($destinations, $pages, true, 'portrait', $mode, array('mpdf_margin_bottom' => 5, 'mpdf_margin_footer' => 5));
			$count 	= $this->getNumPagesPdf($destinations);

			$lender_letter_html = $o->print_lender_name_letter_new($id, true, $show_page = true,$count);
			 
			 foreach ($lender_letter_html as $lender_letter) 
			 {
			 	$pages[] = $lender_letter;
			 }
			unlink($destinations);
			$this->mpdfs($destination, $pages, true, 'portrait', $mode, array('mpdf_margin_bottom' => 5, 'mpdf_margin_footer' => 5),$count);
		}
		else
		{
			mpdf($destination, $pages, true, 'portrait', $mode);
		}
		/* sarmila end modified for QV: Additional Page in Contract */

		// mpdf ($destination, $pages, true, 'portrait', $mode);
		//$this->mpdfs ($destination, $pages, true, 'portrait', $mode, array('mpdf_margin_bottom' => 5, 'mpdf_margin_footer' => 5));

		return $destination;
	}

	function print_agreement($id, $mode='I', $return = false, $show_page = true)
	{
		$loan_agreement_html = $this->pdf_content_loan_agreement($id);

		$pages = array($loan_agreement_html);
		$destination = "files/disbursements/{$id}.pdf";

		if(!file_exists("files/disbursements"))
			mkdir("files/disbursements");

		// mpdf ($destination, $pages, true, 'portrait', $mode);

		mpdf ($destination, $pages, true, 'portrait', $mode, array('mpdf_margin_bottom' => 5, 'mpdf_margin_footer' => 5));
		return $destination;
	}

	function email_contract($id)
	{
		//generate the contract and save it in folder.
		$pdf = $this->print_all($id, 'F');

		if($pdf)
		{
			$recipient = $this->db->get_first("SELECT b.email FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON b.id = ap.borrower_id WHERE d.id = '$id'");
			//$recipient = "puneet.pugalia@gmail.com";

			if($recipient)
			{
				/*
				$profile_id = "1";
				$subject = get_option("contract_email_subject", "Loan Contract");
				$message = nl2br(get_option("contract_email_message", "Your Loan Contract is attached."));
				$attachment['path'] = $pdf;
				//$attachment['name'] = "Customer Statement";
				$attachments[] = $attachment;
				if($this->_send_email( $profile_id , $subject , $message , $recipient ,  $attachments))
				{
					flash_message("Contract Emailed to $recipient.");
					goback();
				}
				*/

				$email_subject = get_option("contract_email_subject", "Loan Contract");
				$email_message = nl2br(get_option("contract_email_message", "Your Loan Contract is attached."));
				$email_to = $recipient;
				
				$email_profile_id = get_option('default_email_profile', "1");
				$result = $this->db->query("SELECT ep.* , ss.host , ss.port , ss.encryption , ss.require_auth , ss.name as smtp_name FROM vt_email_profiles ep LEFT JOIN vt_smtp_servers ss ON ep.smtp_server_id = ss.id WHERE ep.id = '$email_profile_id'");
				if( !$result )
				{
					flash_message('error' , 'Database query error: ' . $this->db->error_message());
					flash_message('info' , 'Query was: ' . $this->db->error_query());
					
					$this->log_db_error();
				}
				$r = mysqli_fetch_assoc($result);
			
				$this->load->helper("email2");
				
				// $lender_name = get_option('lender_name');
				// $lender_email = get_option('email');
		
				$params = array(
					'subject' => $email_subject ,
					'message' => $email_message ,
					'recipient' => $email_to ,
					'smtp_name' => $r['smtp_name'] ,
					// 'from_name' => $lender_name ,
					// 'email_from' => $lender_email ,
					'from_name' => $r['replyto_name'] , 
					'email_from' => $r['replyto_address'] ,
					
					/* optional. if not initialized, 
					   from_name and email_from will be used as replyto_name and replyto_address */
					// 'replyto_name' => $r['replyto_name'] , 
					// 'replyto_address' => $r['replyto_address'] ,
					
					'smtp_details' => array(
						'require_auth' => $r['require_auth'] , 
						'encryption' => $r['encryption'] ,
						'host' => $r['host'] ,
						'port' => $r['port'] ,
						'username' => $r['username'] ,
						'password' => $r['password'] ,
					) ,
					'attachments' => array(array('path' => $pdf, 'name' => 'LoanContract.pdf'))
				);
				
				//send the emails now
				ob_start();
				$return = Email2::send($params);
				$error = ob_get_clean();
				
				if(count($return))
				{
					flash_message("success", "Contract mailed to {$return[0]} successfully.");
					goback();
				}
				else
				{
					flash_message("error", "Contract mail to $email_to failed.");
					if($error) flash_message("error", "$error");
					goback();
				}
			}
			else
			{
				flash_message("error", "This borrower doesn't have an email address. $recipient");
				goback();
			}
		}
	}
	
	function download_agreement($application_id) {
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");

		//generate the contract and save it in folder.
		$pdf = $this->print_agreement($disbursement_id, 'F');

		if($pdf)
		{

			$dir = HOMEPATH."/files/disbursements";
			if(!is_dir($dir))
			{
				mkdir($dir, 0777);
				chmod($dir, 0777);
			}

			$dirname = HOMEPATH . "/files/disbursements";
			load_helper("download");
			$filepath = "$dirname/{$disbursement_id}.pdf";
			force_download("Sale_Agreement{$disbursement_id}.pdf", file_get_contents($filepath));
		}
		else
		{
			flash_message("error", "Failed. There is no file to download.");
		}
	}

	function print_pdf($id)
	{
		$html = $this->pdf_content($id);
		$destination = "files/contract_notes/{$id}.pdf";
		mpdf ($destination, $html, true);
	}
	
	function print_payment_voucher($id)
	{
		$html = $this->payment_voucher_content($id);
		$destination = "files/payment_vouchers/{$id}.pdf";
		mpdf ($destination, $html, true);
	}
	function print_loan_proposal($id, $mode='I')
	{
		//Get application form
		/*if($application_id = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '$id'"))
		{
			$a = $this->load->controller("application");
			
			//$application_html = $a->pdf_content_new($application_id);
		}*/
		
		///change the loan proposal pdf file //////////////////
		$application_html = $this->loan_proposal_content($id);
		$pages = array($application_html);
			///change the loan proposal pdf file //////////////////

		$destination = "files/disbursements/{$id}.pdf";
		
		if(!file_exists("files/disbursements"))
			mkdir("files/disbursements");

		// mpdf ($destination, $pages, true, 'portrait', $mode);
		mpdf ($destination, $pages, true, 'portrait', $mode, array('mpdf_margin_bottom' => 5, 'mpdf_margin_footer' => 5));

		return $destination;
		
	}
	
	function print_payment_schedule($id, $date_type = "disbursement", $show_inactive)
	{
		$html = $this->payment_schedule_content($id, $date_type, $show_inactive);
		$destination = "files/payment_schedules/{$id}.pdf";
		mpdf ($destination, $html, true);
	}
	
	function send_discharge_email($id)
	{
		$sql = "SELECT b.email as borrower_email, d.amount - (SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id) as os_principal 
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		WHERE d.id = '$id'";
		
		$r = $this->db->get_row($sql);
		$os_principal = $r['os_principal'];
		$borrower_email = $r['borrower_email'];
		if($os_principal > 0)
		{
			flash_message("error", "This loan has $os_principal principal due. Cannot generate discharge letter for this loan");
			goback();
		}
		
		if(!$borrower_email)
		{
			flash_message("error", "Customer has no email address.");
			goback();
		}
		
		$html = $this->discharge_letter_content_for_email($id);
		$folder = HOMEPATH . "/files/discharge_letters/";
		$destination = $folder . "{$id}.pdf";
		
		if(!is_dir($folder))
		{
			mkdir( $folder );
		}
		//print $html;die();
		mpdf($destination, $html, true, 'portrait', 'F'); 
		
		$attachments[] = array(
			'path' => $destination,
			'name' => "discharge_letters_$id.pdf",
		);
		$lender_name = get_option('lender_name');
		//send email
		$email_subject = get_option("discharge_letter_email_subject", "$lender_name: Discharge Letter.");
		$email_message = nl2br(get_option("discharge_letter_email_message", "Discharge Letter is attached."));
		
		$email_profile_id = get_option('default_email_profile', "1");
		$result = $this->db->query("SELECT ep.* , ss.host , ss.port , ss.encryption , ss.require_auth , ss.name as smtp_name FROM vt_email_profiles ep LEFT JOIN vt_smtp_servers ss ON ep.smtp_server_id = ss.id WHERE ep.id = '$email_profile_id'");
		if( !$result )
		{
			flash_message('error', 'Database query error: ' . $this->db->error_message());
			flash_message('info', 'Query was: ' . $this->db->error_query());
		}
		$r = mysqli_fetch_assoc($result);
		$lender_name = get_option('lender_name');
		$this->load->helper('email2');
		
		$options = array(
			'subject' => $email_subject,
			'message' => $email_message,
			'recipient' => $borrower_email,
			'smtp_name' => $r['smtp_name'], 
			'replyto_name' => $r['replyto_name'], 
			'replyto_address' => $r['replyto_address'],
			'from_name' => $r['name'] , 
			'email_from' => $r['email_address'] ,
			
			'smtp_details' => array(
				'require_auth' => $r['require_auth'], 
				'encryption' => $r['encryption'],
				'host' => $r['host'],
				'port' => $r['port'],
				'username' => $r['username'],
				'password' => $r['password'],
			),
			'attachments' => $attachments
		);
		//echo '<pre>', print_r($options, true), '</pre>'; die;
		
		ob_start();
		$return = Email2::send($options);
		$error = ob_get_clean();
		if(is_array($return) && count($return))
			flash_message("success", "Mail sent to $borrower_email successfully.");
		else
		{
			flash_message("error", "Mail to $borrower_email failed.");
			if($error) flash_message("error", $error);
		}
		
		goback();
	}
	
	function print_discharge_letter($id)
	{
		$sql = "SELECT d.amount - (SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND deleted = 0) as os_principal FROM disbursements d WHERE id = '$id'";
		$os_principal = $this->db->get_first($sql);
		if($os_principal > 0)
		{
			flash_message("error", "This loan has $os_principal principal due. Cannot generate discharge letter for this loan");
			goback();
		}
		
		$html = $this->discharge_letter_content($id);
		$destination = "files/discharge_letters/{$id}.pdf";
		mpdf ($destination, $html, true);
	}

	function print_discharge_letter_cmr($id)
	{
		$html = $this->discharge_letter_content($id);
		$destination = "files/discharge_letters/{$id}.pdf";
		mpdf ($destination, $html, true);
	}

	function print_caveat_letter($id)
	{
		$html = $this->caveat_letter_content($id);
		mpdf ($destination, $html, true);
	}
	
	function pdf_content_data($id)
	{
		$this->load->helper("letter_head");
		
		$sql = "SELECT 
		d.date as date, d.account_number, d.amount, d.interest_rate, d.eir, d.late_interest_rate, d.book_amount, d.book_amount1, 
		acceptance_fee_percent, acceptance_fee, late_repayment_fee_percent, late_repayment_fee, legal_fee_percent, legal_fee, renewal_fee_percent, renewal_fee, contract_variation_fee_percent, contract_variation_fee, cheque_dishonour_fee_percent, cheque_dishonour_fee, termination_fee_percent, termination_fee, late_fee_percent, late_fee, first_payment_date, security_details, 
		lt.name as type, 
		lp.name as purpose, tf.name as interest_frequency, pt.name as payment_type, pt1.name as payment_type1, tf1.name as payment_frequency, 
		b.name as b_name, b.uid as b_uid, b.borrower_type_id, 
		s.name as s_name, s.uid as s_uid, 
		s3.name as s3_name, s3.uid as s3_uid, 
		s4.name as s4_name, s4.uid as s4_uid, 
		l.name as language, 
		bc.contact_person as b_contact_person, bc.incorporation_number as borrower_incorporation_number
		
		FROM disbursements d 
		LEFT JOIN vt_languages l ON d.language_code = l.code 
		LEFT JOIN payment_types pt ON d.payment_type_id=pt.id 
		LEFT JOIN payment_types pt1 ON d.payment_type_id1=pt1.id 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		LEFT JOIN borrowers_corporate bc ON b.id = bc.borrower_id 
		LEFT JOIN borrowers s ON ap.new_surety_id = s.id 
		LEFT JOIN borrowers s3 ON ap.surety3_id = s3.id 
		LEFT JOIN borrowers s4 ON ap.surety4_id = s4.id 
		LEFT JOIN loan_purposes lp ON lp.id = ap.loan_purpose_id 
		LEFT JOIN loan_types lt ON lt.id = ap.loan_type_id 
		LEFT JOIN time_frequencies tf ON d.interest_frequency_id=tf.id 
		LEFT JOIN time_frequencies tf1 ON d.payment_frequency_id=tf1.id 
		
		WHERE d.id = '$id'";
		//die($sql);
		$query = $this->db->query($sql) or die($sql);
		
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			$disbursement_date = $r['date'];
			$date = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			$account_number = $r['account_number'];
			$amount = $r['amount'];
			$security_details = $r['security_details'];
			$language = $r['language'];
			$type = $r['type'];
			$purpose = $r['purpose'];
			$interest_rate = $r['interest_rate']."% ".$r['interest_frequency'];
			if($r['interest_frequency'] == "monthly") $interest_rate .= " or ".$r['interest_rate']*12 . "% annually";
			if($r['interest_frequency'] == "weekly") $interest_rate .= " or ".$r['interest_rate']*52 . "% annually";
			if($r['interest_frequency'] == "bi-weekly") $interest_rate .= " or ".$r['interest_rate']*26 . "% annually";

			//nominal interest rate for new regs
			if($r['interest_frequency'] == "monthly")
			{
				$nominal_interest_rate = $r['interest_rate']."% monthly";
				$nominal_late_interest_rate = $r['late_interest_rate']."% monthly";
			}
			else if($r['interest_frequency'] == "annually")
			{
				$nominal_interest_rate = round($r['interest_rate']/12, 2)."% monthly";
				$nominal_late_interest_rate = round($r['late_interest_rate']/12, 2)."% monthly";
			}

			//logic changed after oct2015 regulations
			//if(strtotime($disbursement_date) >= strtotime("2012-06-01"))
			if($r['eir'] > 0)
			{
				$eir_interest_rate = $r['eir']."%";
			}
			$late_interest_rate = $r['late_interest_rate'];
			$late_interest = $late_interest_rate."% ".$r['interest_frequency'];
			if($r['interest_frequency'] == "monthly") $late_interest .= " or ".$r['late_interest_rate']*12 . "% annually";
			if($r['interest_frequency'] == "weekly") $late_interest .= " or ".$r['late_interest_rate']*52 . "% annually";
			if($r['interest_frequency'] == "bi-weekly") $late_interest .= " or ".$r['late_interest_rate']*26 . "% annually";
			$payment_type = $r['payment_type'];
			$payment_type1 = $r['payment_type1'];
			$book_amount = $r['book_amount'];
			$book_amount1 = $r['book_amount1'];
			$b_name = $r['b_name'];
			$b_contact_person = $r['b_contact_person'];
			//$b_sign_name = $b_contact_person ? $b_contact_person:$b_name;
			$b_sign_name = $b_name;
			$b_uid = $r['borrower_incorporation_number'] ? $r['borrower_incorporation_number'] : $r['b_uid'];
			$borrower_incorporation_number = $r['borrower_incorporation_number'];
			$s_name = $r['s_name'];
			$s_uid = $r['s_uid'];
			$s3_name = $r['s3_name'];
			$s3_uid = $r['s3_uid'];
			$s4_name = $r['s4_name'];
			$s4_uid = $r['s4_uid'];

			//logic changed after oct2015 regulations
			//if(strtotime($disbursement_date) < strtotime("2012-06-01"))
			//{
				//acceptance fee is removed after 1st June 2012
				$acceptance_fee_percent = $r['acceptance_fee_percent'];
				$acceptance_fee = $r['acceptance_fee'];
				$book_amount  = (in_array($payment_type, array('Cheque','Transfer')))? ($book_amount-$acceptance_fee):$book_amount;
				$book_amount1 = (in_array($payment_type1, array('Cheque','Transfer')))? ($book_amount1-$acceptance_fee):$book_amount1;
				$book_amount  = number_format($book_amount,  2, '.', '');
				$book_amount1 = number_format($book_amount1, 2, '.', '');
				// var_dump($book_amount, $book_amount1); die();
				#Get receipt number of acceptance fee of this disbursement
				$receipt_number = $this->db->get_first("SELECT receipt_number FROM repayments WHERE disbursement_id = '$id' AND acceptance_fee = '$acceptance_fee'");
				
				//renewal fee is removed after 1st June 2012
				$renewal_fee_percent = $r['renewal_fee_percent'];
				$renewal_fee = $r['renewal_fee_percent'];
			//}
			$late_repayment_fee_percent = $r['late_repayment_fee_percent'];
			$late_repayment_fee = $r['late_repayment_fee'];
			$legal_fee_percent = $r['legal_fee_percent'];
			$legal_fee = $r['legal_fee'];
			$contract_variation_fee_percent = $r['renewal_fee_percent'];
			$contract_variation_fee = $r['contract_variation_fee'];
			$cheque_dishonour_fee_percent = $r['contract_variation_fee'];
			$cheque_dishonour_fee = $r['cheque_dishonour_fee'];
			$termination_fee_percent = $r['termination_fee_percent'];
			$termination_fee = $r['termination_fee'];
			$late_fee_percent = $r['late_fee_percent'];
			$late_fee = $r['late_fee'];
			$first_payment_date = showdate($r['first_payment_date'], get_option('date_display_format' , '%d-%b-%Y'));
			$payment_frequency = $r['payment_frequency'];

			$borrower_type_id = $r['borrower_type_id'];
			
			//Additional Customers
			$query = $this->db->query("
			SELECT b.name, b.uid
			FROM co_borrowers cb 
			LEFT JOIN borrowers b ON cb.borrower_id=b.id 
			LEFT JOIN applications ap ON cb.application_id = ap.id 
			LEFT JOIN disbursements d ON d.application_id = ap.id 
			
			WHERE d.id = '$id'");
			if(mysqli_num_rows($query) > 0)
			{
				while($r = mysqli_fetch_assoc($query))
				{
					$ab_name[] = array('name' => $r['name'], 'uid' => $r['uid']);
				}
			}
			//Additional Sureties
			$query = $this->db->query("
			SELECT b.name, b.uid
			FROM co_sureties cs 
			LEFT JOIN borrowers b ON cs.surety_id=b.id 
			LEFT JOIN applications ap ON cs.application_id = ap.id 
			LEFT JOIN disbursements d ON d.application_id = ap.id 
			
			WHERE d.id = '$id'");
			if(mysqli_num_rows($query) > 0)
			{
				while($r = mysqli_fetch_assoc($query))
				{
					$as_name[] = array('name' => $r['name'], 'uid' => $r['uid']);
				}
			}
			$an = count($ab_name) > count($as_name) ? count($ab_name):count($as_name);
		}
		//Count repayments
		$query = $this->db->query("SELECT COUNT(id) as installment_count, principal, interest, amount FROM payment_schedule WHERE disbursement_id='$id' AND skip = '0' AND deleted = 0");
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			$repayment_count = $r['installment_count'];
			$repayment_principal = $r['principal'];
			$repayment_interest = $r['interest'];
			$repayment_amount = $r['amount'];
		}
		
		$lender_name = get_option('lender_name');
		$letter_head = letter_head();

		$tnc = get_option("terms_and_conditions");
		if(get_option("corporate_terms_and_conditions") && $borrower_type_id == "2")
		{
			$tnc = get_option("corporate_terms_and_conditions");
		}

		$data = compact('disbursement_date', 'date', 'account_number', 'amount', 'security_details', 'language', 'type', 'purpose', 'interest_rate', 'eir_interest_rate', 'late_interest_rate', 'late_interest', 'payment_type', 'payment_type1', 'book_amount', 'book_amount1', 'b_name', 'b_contact_person', 'b_sign_name', 'b_uid', 's_name', 's_uid', 's3_name', 's3_uid', 's4_name', 's4_uid', 'acceptance_fee_percent', 'acceptance_fee', 'receipt_number', 'renewal_fee_percent', 'renewal_fee', 'late_repayment_fee_percent', 'late_repayment_fee', 'legal_fee_percent', 'legal_fee', 'contract_variation_fee_percent', 'contract_variation_fee', 'cheque_dishonour_fee_percent', 'cheque_dishonour_fee', 'termination_fee_percent', 'termination_fee', 'late_fee_percent', 'late_fee', 'first_payment_date', 'payment_frequency', 'ab_name', 'as_name', 'an', 'repayment_count', 'repayment_principal', 'repayment_interest', 'repayment_amount', 'lender_name', 'letter_head', 'nominal_interest_rate', 'nominal_late_interest_rate', 'tnc', 'borrower_incorporation_number');

		return $data;
	}
	
	function pdf_content_loan_agreement($id)
	{
		$data = $this->pdf_content_data($id);
		$data['eal'] = everything_about_loan($id);
		$data = $this->payment_schedule_content_data($id);

		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$id'");
		$this->load->helper("letter_head");
		$data['contract_letter_head'] = contract_letter_head($account_number);

		$data['lender_name'] = get_option('lender_name');
		$data['lender_registration_number']= get_option('registration_number');
		$data['lender_license_number']= get_option('license_number');
		$data['lender_address1']= get_option('address1');
		$data['lender_postalcode']= get_option('postalcode');
		$data['lender_country']= get_option('country');
		$data['loan_contract_officer']= get_option('lc_officer');
		$data['loan_contract_officer_nric']= get_option('lc_nric');
		$data['lender_giro_bank']= get_option('giro_bank');
		$data['lender_giro_account_number']= get_option('giro_account_number');

		$data['ten_percent_rental_amount'] = (10/100)*($data['eal']['amount']);
		$data['twenty_percent_rental_amount'] = (20/100)*($data['eal']['amount']);
		$data['fifth_rental_payment_due'] = $this->db->get_first("SELECT DATE_ADD(date, INTERVAL 4 WEEK) FROM disbursements WHERE id = '$id'");

		//print '<pre>'; print_r($data['eal']); exit;
		$html = $this->load->view("pdf/loan_agreement", $data, true);
		return $html;
	}

	function pdf_content($id)
	{
		$disbursement_date = $this->db->get_first("SELECT date FROM disbursements WHERE id = '$id'");
		if(strtotime($disbursement_date) > strtotime("2015-09-30"))
			$vsuffix = "_oct2015";

		$data = $this->pdf_content_data($id);
		$html = $this->load->view("pdf/note_of_contract$vsuffix", $data, true);
		//die($html);
		return $html;
	}

	function pdf_content_app_data($id)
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
		bc.contact_person as b_contact_person, bc.incorporation_number, bc.incorporation_date, DATE_FORMAT(FROM_DAYS(DATEDIFF(d.date, bc.incorporation_date)), '%Y')+0 AS bc_age, bc.uid as bc_uid 
		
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

			$data['dcd'] = $dcd = get_disbursement_contact_details($r['d_id']);
			
			//Customer Details
			$data['b_name'] = $r['b_name'];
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


	function pdf_content_new($id)
	{
		$data = $this->pdf_content_data($id);
		$data['eal'] = everything_about_loan($id);
		$data = $this->payment_schedule_content_data($id, $date_type = "disbursement", $show_inactive);
		$data['content'] = $this->pdf_content_app_data($id);

		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$id'");
		$this->load->helper("letter_head");
		$data['contract_letter_head'] = contract_letter_head($account_number);


		$data['registration_number'] = get_option('registration_number');
		$data['lender_name'] = get_option('lender_name');
		$data['registration_number'] = get_option('registration_number');
		$data['license_number'] = get_option('license_number');
		$db = load_class('database');

		if(get_option("show_branch_selection")){
		$data['branch_id']=$db->get_first("SELECT branch_id FROM disbursements WHERE account_number = '".$account_number."'");
		$lender_address=$db->get_first("SELECT address FROM branch WHERE id = '".$branch_id."'");
		}else{
		$lender_address = get_option('address1');
		}

		$data['lender_address'] = $lender_address;

		$data['contact_person'] = get_option('contact_person');
		$data['designation'] = get_option('designation');
		$data['service_phone'] = get_option('service_phone');


		$sql = "SELECT 
		d.date as date, d.account_number, d.amount, d.interest_rate, d.eir, d.late_interest_rate, d.book_amount, d.book_amount1, d.bank,
		acceptance_fee_percent, acceptance_fee, late_repayment_fee_percent, late_repayment_fee, legal_fee_percent, legal_fee, renewal_fee_percent, renewal_fee, contract_variation_fee_percent, contract_variation_fee, cheque_dishonour_fee_percent, cheque_dishonour_fee, termination_fee_percent, termination_fee, late_fee_percent, late_fee, first_payment_date, security_details, 
		lt.name as type, 
		lp.name as purpose, tf.name as interest_frequency, pt.name as payment_type, pt1.name as payment_type1, tf1.name as payment_frequency, 
		b.name as b_name, b.uid as b_uid, b.borrower_type_id, 
		s.name as s_name, s.uid as s_uid, 
		s3.name as s3_name, s3.uid as s3_uid, 
		s4.name as s4_name, s4.uid as s4_uid, 
		l.name as language, 
		bc.contact_person as b_contact_person, bc.incorporation_number as borrower_incorporation_number
		
		FROM disbursements d 
		LEFT JOIN vt_languages l ON d.language_code = l.code 
		LEFT JOIN payment_types pt ON d.payment_type_id=pt.id 
		LEFT JOIN payment_types pt1 ON d.payment_type_id1=pt1.id 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		LEFT JOIN borrowers_corporate bc ON b.id = bc.borrower_id 
		LEFT JOIN borrowers s ON ap.new_surety_id = s.id 
		LEFT JOIN borrowers s3 ON ap.surety3_id = s3.id 
		LEFT JOIN borrowers s4 ON ap.surety4_id = s4.id 
		LEFT JOIN loan_purposes lp ON lp.id = ap.loan_purpose_id 
		LEFT JOIN loan_types lt ON lt.id = ap.loan_type_id 
		LEFT JOIN time_frequencies tf ON d.interest_frequency_id=tf.id 
		LEFT JOIN time_frequencies tf1 ON d.payment_frequency_id=tf1.id 
		
		WHERE d.id = '$id'";
		//die($sql);
		$query = $this->db->query($sql) or die($sql);
		
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			$disbursement_date = $r['date'];
			$date = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			$account_number = $r['account_number'];
			$amount = $r['amount'];
			$security_details = $r['security_details'];
			$language = $r['language'];
			$type = $r['type'];
			$purpose = $r['purpose'];
			$interest_rate = $r['interest_rate']."% ".$r['interest_frequency'];
			if($r['interest_frequency'] == "monthly") $interest_rate .= " or ".$r['interest_rate']*12 . "% annually";
			if($r['interest_frequency'] == "weekly") $interest_rate .= " or ".$r['interest_rate']*52 . "% annually";
			if($r['interest_frequency'] == "bi-weekly") $interest_rate .= " or ".$r['interest_rate']*26 . "% annually";

			//nominal interest rate for new regs
			if($r['interest_frequency'] == "monthly")
			{
				$nominal_interest_rate = $r['interest_rate']."% monthly";
				$nominal_late_interest_rate = $r['late_interest_rate']."% monthly";
			}
			else if($r['interest_frequency'] == "annually")
			{
				$nominal_interest_rate = round($r['interest_rate']/12, 2)."% monthly";
				$nominal_late_interest_rate = round($r['late_interest_rate']/12, 2)."% monthly";
			}

			//logic changed after oct2015 regulations
			//if(strtotime($disbursement_date) >= strtotime("2012-06-01"))
			if($r['eir'] > 0)
			{
				$eir_interest_rate = $r['eir']."%";
			}
			$late_interest_rate = $r['late_interest_rate'];
			$late_interest = $late_interest_rate."% ".$r['interest_frequency'];
			if($r['interest_frequency'] == "monthly") $late_interest .= " or ".$r['late_interest_rate']*12 . "% annually";
			if($r['interest_frequency'] == "weekly") $late_interest .= " or ".$r['late_interest_rate']*52 . "% annually";
			if($r['interest_frequency'] == "bi-weekly") $late_interest .= " or ".$r['late_interest_rate']*26 . "% annually";
			$payment_type = $r['payment_type'];
			$payment_type1 = $r['payment_type1'];
			$book_amount = $r['book_amount'];
			$book_amount1 = $r['book_amount1'];
			$disbursement_bank = $r['bank'];
			$b_name = $r['b_name'];
			$b_contact_person = $r['b_contact_person'];
			//$b_sign_name = $b_contact_person ? $b_contact_person:$b_name;
			$b_sign_name = $b_name;
			$b_uid = $r['borrower_incorporation_number'] ? $r['borrower_incorporation_number'] : $r['b_uid'];
			$borrower_incorporation_number = $r['borrower_incorporation_number'];
			$s_name = $r['s_name'];
			$s_uid = $r['s_uid'];
			$s3_name = $r['s3_name'];
			$s3_uid = $r['s3_uid'];
			$s4_name = $r['s4_name'];
			$s4_uid = $r['s4_uid'];

			//logic changed after oct2015 regulations
			//if(strtotime($disbursement_date) < strtotime("2012-06-01"))
			//{
				//acceptance fee is removed after 1st June 2012
				$acceptance_fee_percent = $r['acceptance_fee_percent'];
				$acceptance_fee = $r['acceptance_fee'];
				$book_amount  = (in_array($payment_type, array('Cheque','Transfer')))? ($book_amount-$acceptance_fee):$book_amount;
				$book_amount1 = (in_array($payment_type1, array('Cheque','Transfer')))? ($book_amount1-$acceptance_fee):$book_amount1;
				$book_amount  = number_format($book_amount,  2, '.', '');
				$book_amount1 = number_format($book_amount1, 2, '.', '');
				// var_dump($book_amount, $book_amount1); die();
				#Get receipt number of acceptance fee of this disbursement
				$receipt_number = $this->db->get_first("SELECT receipt_number FROM repayments WHERE disbursement_id = '$id' AND acceptance_fee = '$acceptance_fee'");
				
				//renewal fee is removed after 1st June 2012
				$renewal_fee_percent = $r['renewal_fee_percent'];
				$renewal_fee = $r['renewal_fee_percent'];
			//}
			$late_repayment_fee_percent = $r['late_repayment_fee_percent'];
			$late_repayment_fee = $r['late_repayment_fee'];
			$legal_fee_percent = $r['legal_fee_percent'];
			$legal_fee = $r['legal_fee'];
			$contract_variation_fee_percent = $r['renewal_fee_percent'];
			$contract_variation_fee = $r['contract_variation_fee'];
			$cheque_dishonour_fee_percent = $r['contract_variation_fee'];
			$cheque_dishonour_fee = $r['cheque_dishonour_fee'];
			$termination_fee_percent = $r['termination_fee_percent'];
			$termination_fee = $r['termination_fee'];
			$late_fee_percent = $r['late_fee_percent'];
			$late_fee = $r['late_fee'];
			$first_payment_date = showdate($r['first_payment_date'], get_option('date_display_format' , '%d-%b-%Y'));
			$payment_frequency = $r['payment_frequency'];

			$borrower_type_id = $r['borrower_type_id'];
			
			//Additional Customers
			$query = $this->db->query("
			SELECT b.name, b.uid
			FROM co_borrowers cb 
			LEFT JOIN borrowers b ON cb.borrower_id=b.id 
			LEFT JOIN applications ap ON cb.application_id = ap.id 
			LEFT JOIN disbursements d ON d.application_id = ap.id 
			
			WHERE d.id = '$id'");
			if(mysqli_num_rows($query) > 0)
			{
				while($r = mysqli_fetch_assoc($query))
				{
					$ab_name[] = array('name' => $r['name'], 'uid' => $r['uid']);
				}
			}
			//Additional Sureties
			$query = $this->db->query("
			SELECT b.name, b.uid
			FROM co_sureties cs 
			LEFT JOIN borrowers b ON cs.surety_id=b.id 
			LEFT JOIN applications ap ON cs.application_id = ap.id 
			LEFT JOIN disbursements d ON d.application_id = ap.id 
			
			WHERE d.id = '$id'");
			if(mysqli_num_rows($query) > 0)
			{
				while($r = mysqli_fetch_assoc($query))
				{
					$as_name[] = array('name' => $r['name'], 'uid' => $r['uid']);
				}
			}
			$an = count($ab_name) > count($as_name) ? count($ab_name):count($as_name);
		}

		
		if($borrower_type_id == "2")
		{
			$tnc = get_option("corporate_terms_and_conditions");
		} else {
			$tnc = get_option("terms_and_conditions");
		}

		if(get_option("lender_name") == 'AKB CREDIT PTE. LTD.') { 
			if($disbursement_bank == 'DBS')
				$bank = 'DBS Autosave/Current Account No. 198- 900-264 -9 (Name: AKB CREDIT PTE. LTD.)';
			else 
				$bank = 'UOB Current Account No. 365-312-017-4 (Name: AKB CREDIT PTE. LTD.)';

			$tnc2 = str_replace('{bank}', $bank, $tnc);
		}
		else {
			$tnc2 = $tnc;
		}

		$data['tnc'] = $tnc2;


		if(get_option("enable_rebate"))
		{
			$html = $this->load->view("pdf/note_of_contract_12lend", $data, true);
		} else {
			$html = $this->load->view("pdf/note_of_contract_2018", $data, true);

		}


		//$html = $this->load->view("pdf/note_of_contract_new", $data, true);

		if(get_option("enable_qiannow_system")){
			$html = $this->load->view("pdf/note_of_contract_qiannow", $data, true);
		}else{
			$html = $this->load->view("pdf/note_of_contract_2018", $data, true);
		}
		//die($html);
		return $html;
	}

	function declarations_content($id)
	{
		$data['lender_name'] = get_option('lender_name');
		$data['eal'] = everything_about_loan($id);
		
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$id'");
		$this->load->helper("letter_head");
		$data['contract_letter_head'] = contract_letter_head($account_number);
		if(get_option("lender_name")=='FAST MONEY PTE. LTD.'){
			$html = $this->load->view("pdf/declarations-fastmoney", $data, true);
		}else{
			$html = $this->load->view("pdf/declarations", $data, true);
		}

		
		return $html;
	}

	function payment_voucher_content($id)
	{
		$this->load->helper("letter_head");
		
		$sql = "
		SELECT ap.*, b.name as borrower, b.uid, d.date, b.bank_account_number, d.acceptance_fee, d.amount as total_loan_amount, d.giro_account_number, d.giro_bank, gb.name as giro_bank_proper, d.giro_branch, d.borrower_bank_account_number, d.giro_approval_date, d.dda_number, 
		b2.name as borrower2, b2.uid as borrower2_uid, 
		pt.name as payment_type, transaction_number, book_amount, 
		pt1.name as payment_type1, book_amount1, bc.contact_person, bc.incorporation_number as borrower_incorporation_number 
		
		FROM disbursements d 
		LEFT JOIN giro_banks gb ON d.giro_bank_id = gb.id 
		LEFT JOIN payment_types pt ON d.payment_type_id=pt.id 
		LEFT JOIN payment_types pt1 ON d.payment_type_id1=pt1.id 
		LEFT JOIN applications ap ON ap.id = d.application_id 
		LEFT JOIN borrowers b ON ap.borrower_id=b.id 
		LEFT JOIN borrowers_corporate bc ON b.id = bc.borrower_id  
		LEFT JOIN co_borrowers cb ON cb.application_id = ap.id 
		LEFT JOIN borrowers b2 ON cb.borrower_id = b2.id 
		WHERE d.id = '$id'";
		//die($sql);
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			$date = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			$account_number = $r['account_number'];
			//$borrower = $r['contact_person'] ? $r['contact_person']:$r['borrower'];
			$borrower = $r['borrower'];
			$uid = $r['borrower_incorporation_number'] ? $r['borrower_incorporation_number'] : 	$r['uid'];
			$borrower2 = $r['borrower2'];
			$borrower2_uid = $r['borrower2_uid'];

			$bank_account_number = $r['bank_account_number'];
			$giro_account_number = $r['giro_account_number'];
			$giro_bank = $r['giro_bank'];
			$giro_bank_proper = $r['giro_bank_proper'];
			$giro_branch = $r['giro_branch'];
			$giro_approval_date = showdate($r['giro_approval_date'], get_option('date_display_format' , '%d-%b-%Y'));
			$dda_number = $r['dda_number'];
			
			$payment_type = $r['payment_type'];
			$payment_date = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			$transaction_number = $r['transaction_number'];
			$particular = $r['particular'];
			$book_amount = $r['book_amount'] - $r['acceptance_fee'];
			$acceptance_fee = $r['acceptance_fee'];
			$final_disbursement = $r['book_amount'] + $r['book_amount1'] - $r['acceptance_fee'];
			
			$payment_type1 = $r['payment_type1'];
			$payment_date1 = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			$transaction_number1 = $r['transaction_number1'];
			$particular1 = $r['particular1'];
			$book_amount1 = $r['book_amount1'];

			$total_loan_amount = $r['total_loan_amount'];
		}
		
		$lender_name = get_option('lender_name');
		//$letter_head = letter_head();
			if(get_option("show_branch_selection")){
				$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE id = '".$id."'");
				$letter_head = letter_head_branch($branch_id);
				//$data['address1']=$this->db->get_first("SELECT address FROM branch WHERE id = '".$branch_id."'");
			}else{
				$letter_head = letter_head();
			}
		
		$html = "
		$letter_head
		<h1 class=\"subject\">Payment Voucher</h1>
		<table class=\"blank\">
			<tr>
				<td><span class=\"bold\">Date:</span> $date</td>
				<td><span class=\"bold\">Paid to:</span> $borrower</td>
				<td><span class=\"bold\">Loan A/c Number:</span> $account_number</td>
			</tr>
		</table>
		<table class=\"listing\">
			<tr>
				<th colspan=\"2\" class=\"bg_ccc\">Payment Details</th>
			</tr>
			<tr>
				<th>Payment Mode:</th>
				<td>$payment_type</td>
			</tr>
			<tr>
				<th>Date:</th>
				<td>$payment_date</td>
			</tr>
			<tr>
				<th>Transaction No.:</th>
				<td>$transaction_number</td>
			</tr>
			<tr>
				<th>Bank Account No.:</th>
				<td>$bank_account_number</td>
			</tr>
			<tr>
				<th>Particular:</th>
				<td>$particular</td>
			</tr>
			<tr>
				<th>Amount:</th>
				<td>\$$book_amount</td>
			</tr>
		</table>";
		if($payment_type1) $html .= "
		<table class=\"listing\">
			<tr>
				<th colspan=\"2\" class=\"bg_ccc\">Payment Details</th>
			</tr>
			<tr>
				<th>Payment Mode:</th>
				<td>$payment_type1</td>
			</tr>
			<tr>
				<th>Date:</th>
				<td>$payment_date1</td>
			</tr>
			<tr>
				<th>Transaction No.:</th>
				<td>$transaction_number1</td>
			</tr>
			<tr>
				<th>Particular:</th>
				<td>$particular1</td>
			</tr>
			<tr>
				<th>Amount:</th>
				<td>\$$book_amount1</td>
			</tr>
		</table>";
		$html .= "
		<table class=\"listing\">
			<tr>
				<th colspan=\"2\" class=\"bg_ccc\">Summary</th>
			</tr>
			<tr>
				<th>Total Loan Amount:</th>
				<td>\$$total_loan_amount</td>
			</tr>
			<tr>
				<th>Administrative Fees Deducted:</th>
				<td>\$$acceptance_fee</td>
			</tr>
			<tr>
				<th>Final Disbursement Amount:</th>
				<td>\$$final_disbursement</td>
			</tr>
		</table><br />";
		if($giro_account_number)
		{
			$html .= "For the repayments, the company will deduct from:<br /> $giro_bank $giro_bank_proper $giro_branch $giro_account_number<br />DDA Number: $dda_number";
		}
		if($giro_approval_date)
		{
			$html .= "<br />GIRO approval date: $giro_approval_date.";
		}
		$html .= "<br /><br />
		<table class=\"blank signature\">
			<tr>
				<td colspan=\"2\">
				Issued By
				<br />$lender_name<br />
				".get_signature("l", "<br /><br />_________________________________________")."
				<br />$date
				</td>
				<td colspan=\"2\" class=\"align_right\">
				</td>
			</tr>
			<tr>
				<td colspan=\"2\">
				<br /><br /><br />
				<br />Customer's Signature
				<br />$borrower/$uid<br />
				".get_signature("b1", "<br /><br />_________________________________________")."
				<br />$date
				</td>
				<td colspan=\"2\" class=\"align_right\">";
				
		if($borrower2) 
		{
			$html .= "
				<br />Customer's Signature
				<br />$borrower2/$borrower2_uid<br />
				".get_signature("b1", "<br /><br />_________________________________________")."
				<br />$date";
		}
		
		$html .= "
				</td>
			</tr>
		</table>
		";
		return $html;
	}
	
	function payment_schedule_content_data($id, $date_type = "disbursement", $show_inactive)
	{
		$this->load->helper("letter_head");
		load_helper("loan");

		if($show_inactive == "false")
			$additional_where = " AND ps.skip != '2'";

		$dcd = get_disbursement_contact_details($id);
			
		$sql = "
		SELECT 
		d.id as disbursement_id, d.account_number, b.name as borrower, b.uid as uid, b.hand_phone, b.home_phone, d.date, b.address1 as address, b.blk, b.level, b.unit, b.street, b.building, b.pincode, bc.contact_person, bc.incorporation_number as borrower_incorporation_number, 
		b2.name as borrower2, b2.uid as borrower2_uid, 
		IF((SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) > 0, '1', '0') as consolidated
		
		FROM disbursements d 
		LEFT JOIN applications ap ON ap.id = d.application_id 
		LEFT JOIN borrowers b ON b.id = ap.borrower_id 
		LEFT JOIN borrowers_corporate bc ON b.id = bc.borrower_id  
		LEFT JOIN co_borrowers cb ON cb.application_id = ap.id 
		LEFT JOIN borrowers b2 ON cb.borrower_id = b2.id 
		
		WHERE d.id = '$id'";
		//die($sql);
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$dcd = get_disbursement_contact_details($id);
			
			$r = mysqli_fetch_assoc($query);
			$data['disbursement_id'] = $r['disbursement_id'];
			$data['account_number'] = $r['account_number'];
			//$data['borrower']= $r['contact_person'] ? $r['contact_person']:$r['borrower'];
			$data['borrower']= $r['borrower'];
			$data['uid'] = $r['borrower_incorporation_number'] ? $r['borrower_incorporation_number'] : $r['uid'];
			$data['borrower2'] = $r['borrower2'];
			$data['borrower2_uid'] = $r['borrower2_uid'];
			$data['hand_phone'] = $dcd['b1']['hand_phone'] ? $dcd['b1']['hand_phone'] : $r['hand_phone'];
			$data['home_phone'] = $dcd['b1']['home_phone'] ? $dcd['b1']['home_phone'] : $r['home_phone'];
			$data['consolidated'] = $r['consolidated'];
			
			if(($r['blk'] || $r['level'] || $r['unit'] || $r['street'] || $r['building'] || $r['pincode']) && !$r['address'])
			{
				$data['address'] = "Blk: {$r['b_blk']}, Level: {$r['b_level']}, Unit: {$r['b_unit']}, Street: {$r['b_street']}, Building: {$r['b_building']}, Postal Code: {$r['b_pincode']}";
			}
			else
			{
				$data['address'] = $dcd['b1']['address1'] ? $dcd['b1']['address1'] : $r['address'];
			}
			
			$data['loan_date'] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			if($date_type == "disbursement")
			{
				$data['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			}
			else if($date_type == "current")
			{
				$data['date'] = showdate(date("Y-m-d"), get_option('date_display_format' , '%d-%b-%Y'));
			}
			$data['date_type'] = $date_type;
			
			if($r['consolidated'] && get_option("hide_consolidated_ps_date"))
			{
				$data['date'] = "";
			}
		}
		$sql = "SELECT date, principal, interest, late_fee, contract_variation_fee, amount, skip, CASE skip WHEN '1' THEN 'Skipped' WHEN '2' THEN 'Inactive' END as status FROM payment_schedule ps WHERE disbursement_id='$id' $additional_where AND ps.deleted = 0";
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$r['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
				$result[] = $r;
			}
		}
		
		//$data['letter_head'] = letter_head();
			if(get_option("show_branch_selection")){
				$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE id = '".$id."'");
				$data['letter_head'] = letter_head_branch($branch_id);
				//$data['address1']=$this->db->get_first("SELECT address FROM branch WHERE id = '".$branch_id."'");
			}else{
				$data['letter_head'] = letter_head();
			}
		
		$data['lender_name'] = get_option("lender_name");
		$data['result'] = $result;
		$data['eal'] = everything_about_loan($id);
		
		// nominal interest rate
		if($data['eal']['interest_frequency'] == "monthly")
		{
			$data['eal']['nominal_interest_rate_calc'] = '(= IR)';
			$data['eal']['nominal_late_interest_rate_calc'] = '(= LIR)';
		}
		else if($r['interest_frequency'] == "annually")
		{
			$data['eal']['nominal_interest_rate_calc'] = '(= IR/12)';
			$data['eal']['nominal_late_interest_rate_calc'] = '(= LIR/12)';
		}
		else
		{
			$data['eal']['nominal_interest_rate_calc'] = '(= IR)';
			$data['eal']['nominal_late_interest_rate_calc'] = '(= LIR)';
		}

		return $data;
	}

	function payment_schedule_content($id, $date_type = "disbursement", $show_inactive)
	{
		$data = $this->payment_schedule_content_data($id, $date_type = "disbursement", $show_inactive);
		$html = $this->load->view("pdf/payment_schedule", $data, true);
		return $html;
	}

	function loan_proposal_content($id, $date_type = "disbursement", $show_inactive)
	{
		$data = $this->payment_schedule_content_data($id, $date_type = "disbursement", $show_inactive);

		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$id'");
		$this->load->helper("letter_head");
		$data['contract_letter_head'] = proposal_letter_head($account_number);

		$html = $this->load->view("pdf/loan_proposal", $data, true);
		return $html;
	}
	
	function payment_schedule_content_new($id, $date_type = "disbursement", $show_inactive)
	{
		$data = $this->payment_schedule_content_data($id, $date_type = "disbursement", $show_inactive);
		//print "<pre>";print_r($data);die();
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$id'");
		$this->load->helper("letter_head");
		$data['contract_letter_head'] = contract_letter_head($account_number);
		if(get_option("enable_qiannow_system")){
			$html = $this->load->view("pdf/payment_schedule_new_qiannow", $data, true);
		}else{
			$html = $this->load->view("pdf/payment_schedule_new", $data, true);
		}
		
		
		return $html;
	}
	
	function terms_of_loan_content($id)
	{
		$result = $this->db->query("SELECT * FROM `options` WHERE name IN('contact_person', 'designation', 'service_phone', 'lender_name', 'registration_number', 'address1')");
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data[$r['name']] = $r['value'];
			}
		}
		
		$sql = "SELECT d.id as disbursement_id, d.date, d.account_number, d.interest_rate, d.late_interest_rate, d.amount-d.acceptance_fee as disbursed_amount, eir, interest_rate*tf.ratio as annual_interest_rate, late_interest_rate*tf.ratio as annual_late_interest_rate, icm.name as interest_calculation_method, tf1.name as payment_frequency, cheque_dishonour_fee, late_fee, renewal_fee, contract_variation_fee, legal_fee, termination_fee, b.name as borrower, b.uid as borrower_uid, bc.incorporation_number as borrower_incorporation_number, acceptance_fee, 
		s.name as surety, s.uid as surety_uid, 
		s2.name as surety2, s2.uid as surety2_uid, 
		s3.name as surety3, s3.uid as surety3_uid, 
		s4.name as surety4, s4.uid as surety4_uid, 
		b2.name as borrower2, b2.uid as borrower2_uid, 
		(SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0) as installment_count, 
		icm.name as interest_calculation_method, tf.name as interest_frequency, 
		(SELECT principal FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY id LIMIT 1) as ps_principal, 
		(SELECT interest FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY id LIMIT 1) as ps_interest, 
		(SELECT SUM(principal) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0) as total_ps_principal, 
		(SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0) as total_ps_interest 
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		LEFT JOIN co_borrowers cb ON cb.application_id = ap.id 
		LEFT JOIN borrowers b2 ON cb.borrower_id = b2.id 
		LEFT JOIN borrowers s ON ap.new_surety_id = s.id 
		LEFT JOIN co_sureties cs ON ap.id = cs.application_id 
		LEFT JOIN borrowers s2 ON cs.surety_id = s2.id 
		LEFT JOIN borrowers s3 ON ap.surety3_id = s3.id 
		LEFT JOIN borrowers s4 ON ap.surety4_id = s4.id 
		LEFT JOIN borrowers_corporate bc ON b.id = bc.borrower_id 
		LEFT JOIN time_frequencies tf ON d.interest_frequency_id = tf.id 
		LEFT JOIN time_frequencies tf1 ON d.payment_frequency_id = tf1.id 
		LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id
		WHERE d.id = '$id'
		";
		//die($sql);
		$result = $this->db->query($sql);
		
		if(mysqli_num_rows($result) == 1)
		{
			$r = mysqli_fetch_assoc($result);
			$r['payment_frequency'] = ucwords($r['payment_frequency']);
			$r['display_date'] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			$r['borrower_uid'] = $r['borrower_incorporation_number'] ? $r['borrower_incorporation_number'] : $r['borrower_uid'];
			//logic changed after oct2015 regulations
			// if(strtotime($r['date']) >= strtotime('2012-06-01'))
			// {
			// 	$r['interest_rate'] = $r['annual_interest_rate']."% per annum(Simple Interest) or " . $r['eir']."% EIR.";
			// }
			// else
			// {
				// $r['interest_rate'] = $r['annual_interest_rate']."% per annum";
				// if($r['eir'] > 0)
					// $r['interest_rate'] .= " or " . $r['eir']."% EIR.";
			// }
			//print_r($r);

			if($r['interest_calculation_method'] == "Compound Interest")
				$r['interest_calculation_method'] = "Reducing Interest";
			
			if($r['interest_frequency'] == "monthly")
			{
				$nominal_interest_rate = $r['interest_rate']."% monthly";
				$nominal_late_interest_rate = $r['late_interest_rate']."% monthly";
			}
			else if($r['interest_frequency'] == "annually")
			{
				$nominal_interest_rate = round($r['interest_rate']/12, 2)."% monthly";
				$nominal_late_interest_rate = round($r['late_interest_rate']/12, 2)."% monthly";
			}
			$r['nominal_interest_rate'] = $nominal_interest_rate;
			$r['nominal_late_interest_rate'] = $nominal_late_interest_rate;
			
			$data = array_merge($data, $r);
		}

		if(strtotime($data['date']) > strtotime("2015-09-30"))
			$vsuffix = "_oct2015";

		//die(var_dump($data));
		//die("pdf/terms_of_loan$vsuffix");
		$html = $this->load->view("pdf/terms_of_loan$vsuffix", $data, true);
		return $html;
		$destination = "";
		// mpdf ($destination, $html, true);
		mpdf($destination, $html, true, 'portrait', 'I', array('mpdf_margin_bottom' => 5, 'mpdf_margin_footer' => 5));
	}
	
	function caveat_letter_content($id)
	{
		
		$sql = "
		SELECT b.name as borrower, b.uid as borrower_uid
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id
		WHERE d.id = '$id'";
		$result = $this->db->query($sql) or die();
		if(mysqli_num_rows($result) == 1)
		{
			$data = mysqli_fetch_assoc($result);
			
			$this->load->helper("letter_head");
			$data['letter_head'] = letter_head();
			
			$sql = "SELECT * from `options` WHERE name IN ('lender_name', 'registration_number', 'license_number', 'address1', 'service_phone', 'fax')";
			$result = $this->db->query($sql) or die($sql);
			if(mysqli_num_rows($result) > 0)
			{
				while($r = mysqli_fetch_assoc($result))
				{
					$data[$r['name']] = $r['value'];
				}
			}
			
			$html = $this->load->view("pdf/caveat_letter", $data, true);
			return $html;
		}
	}
	
	function mpdf_deprecated_04052015($destination, $html)
	{
		//Combine pages
		//$html = "<table class=\"listing\"><tr><th>asd</th></tr></table>";
		if(!is_array($html)) $html = array($html);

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
		foreach($html as $h)
		{
			//echo $h;
		}
		//die();
		
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		include(BASEPATH."/lib/MPDF53/mpdf.php");
		
		$mpdf=new mPDF(
			'c' , 
			'A4', 
			0,     // font size - default 0
			'',    // default font family
			10,    // margin_left
			10,    // margin right
			7,    // margin top
			7,    // margin bottom
			7,     // margin header
			7      // margin footer
		); 
		
		$mpdf->SetAuthor('Loan Application');
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
		$mpdf->setFooter('{PAGENO}/{nb}');
		$mpdf->shrink_tables_to_fit=1;
		foreach($html as $h)
		{
			$mpdf->AddPage();	
			$mpdf->WriteHTML($h);
		}
		
		$mpdf->Output($destination);
		return $destination;
	}
	
	function all_loans($vt_user_id = '')
	{
		$opening_date_label = showdate(G('opening_date'), get_option('date_display_format' , '%d-%b-%Y'));
		$closing_date_label = showdate(G('closing_date'), get_option('date_display_format' , '%d-%b-%Y'));
		if($_GET['opening_date']) $opening_date_clause = " AND d.date >= '".$this->db->mres($_GET['opening_date'])."'";
		if($_GET['closing_date']) $closing_date_clause = " AND d.date <= '".$this->db->mres($_GET['closing_date'])."'";
		$mode = G('mode');
		//die();

		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";

		if($vt_user_id) $vt_user_clause = " AND ap.vt_user_id = '$vt_user_id'";
		
		$ignore_repayments = " AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0";
		$sql = "SELECT 
		d.account_number, d.date as loan_date, d.amount as loan_amount, d.Remarks as remarks, 
		b.name as borrower, b.uid, b.address1 as address, tf.name as payment_frequency, 
		(SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id $ignore_repayments) as paid_principal, 
		d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id $ignore_repayments) as os_principal, 
		(SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0) - (SELECT SUM(interest) FROM repayments WHERE disbursement_id = d.id $ignore_repayments) as os_interest, 
		(SELECT IFNULL(SUM(r.amount), 0) FROM repayments r WHERE disbursement_id = d.id $ignore_repayments) - d.amount as profit, 
		(SELECT IFNULL(SUM(interest), 0) FROM repayments WHERE disbursement_id = d.id $ignore_repayments) as interest_collected, 
		(SELECT IFNULL(SUM(legal_fee+acceptance_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+renewal_fee+late_fee), 0) FROM repayments WHERE disbursement_id = d.id $ignore_repayments) as permit_fee_collected, 
		vu.username as username
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id 
		LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id 
		LEFT JOIN vt_users vu ON vu.id = ap.vt_user_id 
		WHERE 1 $vt_user_clause $opening_date_clause $closing_date_clause $ro_where AND ap.deleted = 0
		";
		//die($sql);
		$result = $this->db->get_rows($sql);

		if(!$result)
			die("No entries found");

		if($mode == "html")
		{
			$data['result'] = $result;
			$data['opening_date_label'] = $opening_date_label;
			$data['closing_date_label'] = $closing_date_label;
			$data['lender_name'] = get_option("lender_name");
			$html = $this->load->view("pdf/all_loans", $data, true);
			die($html);
		}

		else if($mode == "excel")
		{
			set_time_limit(0);
			ini_set('memory_limit','-1');
			
			require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
			
			$excel = new PHPExcel();
			$sheet = $excel->getActiveSheet();
			
			$sheet->setCellValue("A3", "Account");
			$sheet->setCellValue("B3", "Customer");
			$sheet->setCellValue("C3", "Identification No.");
			$sheet->setCellValue("D3", "Address");
			$sheet->setCellValue("E3", "Date");
			$sheet->setCellValue("F3", "Amount");
			$sheet->setCellValue("G3", "Remarks");
			$sheet->setCellValue("H3", "Payment Frequency");
			$sheet->setCellValue("I3", "Paid Principal");
			$sheet->setCellValue("J3", "OS Principal");
			$sheet->setCellValue("K3", "OS Interest");
			$sheet->setCellValue("L3", "Profit");
			$sheet->setCellValue("M3", "Interest Colelcted");
			$sheet->setCellValue("N3", "Permit Fee Collected");
			$sheet->setCellValue("O3", "Owner");
			
			$counter = 4;
			foreach($result as $r)
			{
				$sheet->setCellValue("A$counter", $r['account_number']);
				$sheet->setCellValue("B$counter", $r['borrower']);
				$sheet->setCellValue("C$counter", $r['uid']);
				$sheet->setCellValue("D$counter", $r['address']);
				$sheet->setCellValue("E$counter", showdate($r['loan_date'], get_option('date_display_format' , '%d-%b-%Y')));
				$sheet->setCellValue("F$counter", $r['loan_amount']);
				$sheet->setCellValue("G$counter", $r['remarks']);
				$sheet->setCellValue("H$counter", $r['payment_frequency']);
				$sheet->setCellValue("I$counter", $r['paid_principal']);
				$sheet->setCellValue("J$counter", $r['os_principal']);
				$sheet->setCellValue("K$counter", $r['os_interest']);
				$sheet->setCellValue("L$counter", $r['profit']);
				$sheet->setCellValue("M$counter", $r['interest_collected']);
				$sheet->setCellValue("N$counter", $r['permit_fee_collected']);
				$sheet->setCellValue("O$counter", $r['username']);
				
				$counter++;
				$total_profit += $r['profit'];
				$total_os_principal += $r['os_principal'];
				$total_paid_principal += $r['paid_principal'];
				$total_os_interest += $r['os_interest'];
				$total_loan_amount += $r['loan_amount'];
				$total_interest_collected += $r['interest_collected'];
				$total_permit_fee_collected += $r['permit_fee_collected'];
				
			}
			$sheet->setCellValue("F$counter", $total_loan_amount);
			$sheet->setCellValue("I$counter", $total_paid_principal);
			$sheet->setCellValue("J$counter", $total_os_principal);
			$sheet->setCellValue("K$counter", $total_os_interest);
			$sheet->setCellValue("L$counter", $total_profit);
			$sheet->setCellValue("M$counter", $total_interest_collected);
			$sheet->setCellValue("N$counter", $total_permit_fee_collected);
			

			$lender_name = get_option("lender_name");
			$sheet->setCellValue("A1", $lender_name);
			$sheet->setCellValue("A2", "All Invoices from {$opening_date_label} and {$closing_date_label}");

			$sheet->mergeCells("A1:O1");
			$sheet->mergeCells("A2:O2");

			//$excel->getActiveSheet()->getStyle("A1:AZ$counter")->getFont()->setSize(10);
			$excel->getActiveSheet()->getStyle("A1:AZ3")->getFont()->setBold(true);
			$excel->getActiveSheet()->getStyle("A2:AZ2")->getFont()->getColor()->setARGB('FF466B9E');
			//$excel->getActiveSheet()->getStyle("A3:AZ$counter")->getFont()->setBold(false);
			//$excel->getActiveSheet()->getStyle("A$counter:AZ$counter")->getFont()->setBold(true);
			
			$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
			$write_path = "files/All Loan Report.xls";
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
				die("The Loan Report: $file doesn't exist");
			}
		}

	}
	
	function loans($status=0, $type="html")
	{
		$content = $this->loans_content($status, $type);
		//print_r($content);
		//die();
		if($type == "html") die($content);
		else if($type == "excel")
		{
			$this->dump_excel($content, $status);
		}
		$destination = "files/loans/".date("Y-m-d")."$id.pdf";
		mpdf ($destination, $html, true);
	}
	
	function blacklisted_loans_without_loss()
	{
		$this->loans(3);
	}
	
	function loans_content($status=0, $type)
	{
		$status_org=$status;
		$opening_date_label = showdate(G('opening_date'), get_option('date_display_format' , '%d-%b-%Y'));
		$closing_date_label = showdate(G('closing_date'), get_option('date_display_format' , '%d-%b-%Y'));
		$opening_date_clause='';
		$closing_date_clause='';
		if($_GET['opening_date']) $opening_date_clause = " AND d.date >= '".$this->db->mres($_GET['opening_date'])."'";
		if($_GET['closing_date']) $closing_date_clause = " AND d.date <= '".$this->db->mres($_GET['closing_date'])."'";
		
		$today = showdate(date('Y-m-d'), get_option('date_display_format' , '%d-%b-%Y'));
		$showloss = $_GET['showloss'];
		$showloss = true;
		$blacklist_reason_id = $_GET['blacklist_reason_id'];
		
		$roles = session_get('role_label');
		if(stripos($roles, "manager") !== false)
			$is_manager = true;
		else
			$is_manager = false;
		
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		
		$status_check = "status = '$status'";
		$close_where_condition='';
		if($status == 0)
		{
			$status_name = "Active";
			if($_GET['ason'])
			{
				$ason = $this->db->mres($_GET['ason']);
				$today = showdate($ason, get_option('date_display_format' , '%d-%b-%Y'));
				$status_check = "
					(
						(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND date <= '$ason' AND deleted = 0)) > 0 OR 
						(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) > '$ason' OR 
						d.status = '0' 
					) AND 
					d.date <= '$ason'";
				$repayment_filter = "AND r.date <= '$ason'";
			}
		}
		else if($status == 1)
		{
			$status_name = "Closed";
			$close_where_condition="AND (SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) BETWEEN '".$this->db->mres($_GET['opening_date'])."' AND '".$this->db->mres($_GET['closing_date'])."'";
			
		}
		else if($status == 2)
		{
			$status_name = "Bad Debt";
			$bad_date_repayment_clause = "AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))";
		}
		else if($status == 3)
		{
			$status = 0;
			if(G('status_check') !== "") 
				$status_check = "status = '".$this->db->mres(G('status_check'))."'";
			else
				$status_check = "1";
			//$status_check = "";
			if(G('status_check') == "1") $sn = "(Closed Only)";
			else if(G('status_check') == "2") $sn = "(Bad Debt Only)";
			else if(G('status_check') == "0") $sn = "(Active Only)";

			$status_name = "Blacklisted $sn";
			$additional_check = "AND b.blacklisted = '1'";
			if($blacklist_reason_id) $blacklist_reason_clause = " AND b.blacklist_reason_id = '$blacklist_reason_id'";
		}
		// 1 closed
		//0 active
		// 2 bad debt
		
		$sql = "
		SELECT 
		ag.name as agent, 
		d.application_id, d.date, d.account_number, d.borrower_annual_income, d.amount, d.amount - (SELECT IFNULL(SUM(r.amount), 0) FROM repayments r WHERE disbursement_id = d.id AND cheque_dishonour != 1 AND book_id NOT IN (SELECT id FROM books WHERE name IN('Goodwill Book', 'Bad Debt Book')) $bad_date_repayment_clause $repayment_filter AND r.deleted = 0) as loss, 
		b.name as borrower, b.hand_phone, b.home_phone, b.address1, b.address2, b.uid, b.blacklist_date, b.borrower_remarks, b.designation, b.company, b.pincode, b.blacklist_reason_id, c.name as country,
		d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments r WHERE disbursement_id = d.id AND cheque_dishonour != '1' $bad_date_repayment_clause $repayment_filter AND r.deleted = 0) as principal_due, 
		(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as last_paid_date,
		d.installment_count as installment_count,
		tf1.name as payment_frequency, d.branch_id
		
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id
		LEFT JOIN borrowers b ON ap.borrower_id=b.id
		LEFT JOIN time_frequencies tf1 ON d.payment_frequency_id = tf1.id 
		LEFT JOIN countries c ON b.country_id = c.id
		
		WHERE $status_check $additional_check $blacklist_reason_clause $ro_where AND ap.deleted = 0 $close_where_condition
		ORDER BY date DESC, d.id DESC
		";
		
		//die($sql);
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
			$sno = 0;
			while($r = mysqli_fetch_assoc($query))
			{
				$sno++;

				$r['borrower'] .= "(".$r['uid'].")";
				$r['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
				if($showloss)
				{
					//if(intval($r['loss']) > 0) $r['borrower'] .= "<br />Loss: {$r['loss']}";
					//else $r['borrower'] .= "<br />Profit: ".$r['loss']*-1;
					
					$total_loss += $r['loss'];
					$r['loss'] *= -1;
					
					// if(intval($r['loss']) > 0) $r['loss'] = "Loss: {$r['loss']}";
					// else $r['loss'] = "Profit: ".$r['loss']*-1;

					// if(intval($r['loss']) > 0) $r['loss'] = $r['loss'];
					// else $r['loss'] = $r['loss']*-1;
				}
				$address_field = array();

				// if($r['blacklist_date'] != "0000-00-00")
				// 	$r['borrower'] .= "\nBlacklisted on ".$r['blacklist_date'];
				
				if($status_name == "Blacklisted" || $status_name == "Bad Debt")
				{
					if($r['address1']) $address_field[] = "Mailing Address: {$r['address1']}";
					if($r['address2']) $address_field[] = "Business Address: {$r['address2']}";
					if($type == "excel")
						$r['borrower'] .= "\n".implode(". ", $address_field);
					else
						$r['borrower'] .= "<br />".implode(". ", $address_field);
				}
				//if(!is_admin() && !$is_manager) $r['agent'] = "";
				$branch='';
				if(get_option("show_branch_selection")){
					$branch_id = $r['branch_id'];
						if($branch_id)
						{
							$branch = $this->db->get_first("Select branch_name FROM branch WHERE `id` = ".$branch_id);
						}
				}
				
				if($status_org == 3){
					
					//$last_repayment_date=$this->db->get_first("SELECT date FROM repayments WHERE account_number='".$r['account_number']."' AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Goodwill Book', 'Bad Debt Book')) AND deleted = 0 order by date desc limit 1");
					$last_repayment_date=$this->db->get_first("SELECT remarks FROM calls WHERE application_id='".$r['application_id']."' and deleted!= 1 order by date desc limit 1");
					//$last_repayment_date = showdate($last_repayment_date, get_option('date_display_format' , '%d-%b-%Y'));
					$entries[] = array(
						'sno' => $sno, 
						'date' => $r['date'], 
						'account_number' => $r['account_number'], 
						'agent' => $r['agent'], 
						'borrower' => $r['borrower'], 
						'amount' => $r['amount'], 
						'loss' => $r['loss'], 
						'principal_due' => $r['principal_due'], 
						//'last_paid_date' => showdate($r['last_paid_date'], get_option('date_display_format' , '%d-%b-%Y')), 
						'last_paid_date' => $r['last_paid_date'], 
						'contact_numbers' => "Hand: {$r['hand_phone']}, Home: {$r['home_phone']}", 
						'blacklist_date' => $r['blacklist_date'],
						'installment_count' => $r['installment_count'],
						'payment_frequency' => $r['payment_frequency'],
						'borrower_remarks' => $r['borrower_remarks'],
						'borrower_annual_income' => $r['borrower_annual_income'], 
						
						'designation' => $r['designation'],
						'company' => $r['company'],
						'pincode' => $r['pincode'],
						'country' => $r['country'],
						'address2' => $r['address2'],
						'address1' => $r['address1'],
						'blacklist_reason' => $this->db->get_first("SELECT name FROM blacklist_reasons WHERE id = ".$r['blacklist_reason_id']),
						'last_repayment_date' => $last_repayment_date,
						'branch' => $branch,
					);
					
					
				}else{
					if($status == 0) {
						$last_repayment_date=$this->db->get_first("SELECT r.date FROM repayments r LEFT JOIN disbursements d ON d.application_id = r.application_id WHERE r.application_id='".$r['application_id']."' AND deleted = 0 ORDER BY r.date DESC LIMIT 1");
					} else if($status == 1) {
						$last_repayment_date=$this->db->get_first("SELECT r.date FROM repayments r LEFT JOIN disbursements d ON d.application_id = r.application_id WHERE r.application_id='".$r['application_id']."' AND d.status ='1' AND deleted = 0 ORDER BY r.date DESC LIMIT 1");
					}
					$entries[] = array(
						'sno' => $sno, 
						'date' => $r['date'], 
						'last_repayment_date' => $last_repayment_date,
						'account_number' => $r['account_number'], 
						'agent' => $r['agent'], 
						'borrower' => $r['borrower'], 
						'amount' => $r['amount'], 
						'loss' => $r['loss'], 
						'principal_due' => $r['principal_due'], 
						//'last_paid_date' => showdate($r['last_paid_date'], get_option('date_display_format' , '%d-%b-%Y')), 
						'last_paid_date' => $r['last_paid_date'], 
						'contact_numbers' => "Hand: {$r['hand_phone']}, Home: {$r['home_phone']}", 
						'blacklist_date' => $r['blacklist_date'],
						'installment_count' => $r['installment_count'],
						'payment_frequency' => $r['payment_frequency'],
						'borrower_remarks' => $r['borrower_remarks'],
						'borrower_annual_income' => $r['borrower_annual_income'], 
						
						'designation' => $r['designation'],
						'company' => $r['company'],
						'pincode' => $r['pincode'],
						'country' => $r['country'],
						'address2' => $r['address2'],
						'address1' => $r['address1'],
						'branch' => $branch,
					);
				
				}
				$totals['amount'] += $r['amount'];
				$totals['loss'] = $total_loss;
				$totals['principal_due'] += $r['principal_due'];
			}
			if(!$showloss || $totals['loss'] == 0)
			{
				$totals['loss'] = "";
			}
			if($totals['loss'] > 0)
			{
				$totals['loss'] = "Loss: ".number_format($totals['loss'], 2);
			}
			else if($totals['loss'] < 0)
			{
				$totals['loss'] = "\nProfit: ".number_format($totals['loss']*-1, 2);
			}
			$totals['amount'] = number_format($totals['amount'], 2);
			$totals['principal_due'] = number_format($totals['principal_due'], 2);
			
			if($type == "excel")
			{
				$data['entries'] = $entries;
				$data['totals'] = $totals;
				$data['status_name'] = $status_name;
				$data['today'] = $today;
				return $data;
			}
			
		}
		else
		{
			die("No Entries Found");
		}
		$lender_name = get_option("lender_name");
		if($status == 1){
			$opening_date_label = showdate(G('opening_date'), get_option('date_display_format' , '%d-%b-%Y'));
			$closing_date_label = showdate(G('closing_date'), get_option('date_display_format' , '%d-%b-%Y'));
			
			$heading="<h1>$status_name Invoices between $opening_date_label and $closing_date_label</h1>";
		}else{
			$heading="<h1>$status_name Invoices as on $today</h1>";
		}
		$html = "
			<style>
			body {font-size: 10pt;}
			
			table {width: 100%; margin-bottom: 15px;}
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
			.signature td {width: 25%;}
			
			.simple {margin: 0; padding: 0;}
			.simple td {width: 50%;}
			.section_head {border-top: 1px solid #000;border-bottom: 1px solid #000;}
		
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
			<h1>$lender_name</h1>
			$heading
			<table class=\"listing\" cellpadding=\"5\">
				<thead>
					<tr class='thead'>
						<th width=\"0\" class=\"bold\">S No.</th>
						<th width=\"0\" class=\"bold\">Account Number</th>
						<th width=\"0\" class=\"bold\">Last Repayment Date</th>
						
						<th class=\"bold\">Customer Name</th>
						<th width=\"0\" class=\"bold\">Contact Numbers</th>
						<th width=\"0\" class=\"bold\">Amount</th>
						<th width=\"0\" class=\"bold\">Principal Bal</th>
						<th width=\"0\" class=\"bold\">P/L</th>
						<th width=\"0\" class=\"bold\">Last Paid Date</th>
						<th width=\"0\" class=\"bold\">Term</th>
						<th width=\"0\" class=\"bold\">Customer's Remarks</th>
						<th width=\"0\" class=\"bold\">Designation</th>
						<th width=\"0\" class=\"bold\">Company</th>
						<th width=\"0\" class=\"bold\">Pincode</th>
						<th width=\"0\" class=\"bold\">Country</th>
						<th width=\"0\" class=\"bold\">Business Address</th>
						<th width=\"0\" class=\"bold\">Mailing Address</th>";
						if($status_org == 3){
							$html .= "<th width=\"0\" class=\"bold\">Blacklist Reason</th><th width=\"0\" class=\"bold\">Followup Remark</th>";
						}
					$html .= "</tr>
				</thead>";
				foreach($entries as $k=>$r) {
				if($r['blacklist_date'] != "0000-00-00")
					$r['borrower'] .= "<br />[Blacklisted on ".$r['blacklist_date']."]";
				$html .= "
					<tr>
						<td width=\"0\">{$r['sno']}</td>
						
						<td>{$r['account_number']}<br />[{$r['agent']}]</td>
						<td width=\"0\">{$r['last_repayment_date']}</td>
						<td width=\"37.5%\">{$r['borrower']}</td>
						<td width=\"20%\">{$r['contact_numbers']}</td>
						<td width=\"7.5%\">".number_format($r['amount'], 2)."</td>
						<td width=\"7.5%\">".number_format($r['principal_due'], 2)."</td>
						<td width=\"7.5%\">{$r['loss']}</td>
						<td width=\"7.5%\">{$r['last_paid_date']}</td>
						<td width=\"7.5%\">{$r['installment_count']}&nbsp{$r['payment_frequency']} Installments</td>
						<td width=\"7.5%\">{$r['borrower_remarks']}</td>
						<td width=\"7.5%\">{$r['designation']}</td>
						<td width=\"7.5%\">{$r['company']}</td>
						<td width=\"7.5%\">{$r['pincode']}</td>
						<td width=\"7.5%\">{$r['country']}</td>
						<td width=\"7.5%\">{$r['address2']}</td>
						<td width=\"7.5%\">{$r['address1']}</td>";
						if($status_org == 3){
							$html .= "<td width=\"7.5%\">{$r['blacklist_reason']}</td><td width=\"7.5%\">{$r['last_repayment_date']}</td>";
						}
						
					$html .= "</tr>";
				}
				
				$html .= "
					<tr>
						<td width=\"7.5%\"></td>
						<td width=\"7.5%\"></td>
						<td></td>
						<td width=\"27.5%\">{$totals['loss']}</td>
						<td></td>
						<td width=\"7.5%\" class=\"bold\">{$totals['amount']}</td>
						<td class=\"bold\">{$totals['principal_due']}</td>
						<td class=\"bold\">{$totals['loss']}</td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>
						<td></td>";
						if($status_org == 3){
							$html .= "<td></td><td></td>";
						}
						
					$html .= "</tr>
			</table>
";
		//die($html);
		return $html;
	}
	
	function dump_excel($data, $status=0)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		

		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Cell/AdvancedValueBinder.php');
		
		$excel = new PHPExcel();
		$sheet = $excel->getActiveSheet();
		
		$sheet->setCellValue("A3", "S No.");
		$sheet->setCellValue("B3", "Loan Date");
		$sheet->setCellValue("C3", "Account Number");
		$sheet->setCellValue("D3", "Agent");
		$sheet->setCellValue("E3", "Customer Name");
		$sheet->setCellValue("F3", "Contact Numbers");
		$sheet->setCellValue("G3", "Loan Amount");
		$sheet->setCellValue("H3", "Principal Balance");
		$sheet->setCellValue("I3", "P/L");
		$sheet->setCellValue("J3", "Last Paid Date");
		$sheet->setCellValue("K3", "Blacklist Date");
		$sheet->setCellValue("L3", "Term of loan");
		$sheet->setCellValue("M3", "Customer's Remarks");
		$sheet->setCellValue("N3", "Customer's Annual Income");

		$sheet->setCellValue("O3", "Designation");
		$sheet->setCellValue("P3", "Company");
		$sheet->setCellValue("Q3", "Pincode");
		$sheet->setCellValue("R3", "Country");
		$sheet->setCellValue("S3", "Business Address");
		$sheet->setCellValue("T3", "Mailing Address");
		if($status == 3){
			$sheet->setCellValue("U3", "Blacklist Reason");
			$sheet->setCellValue("V3", "Followup Remark");
			//$html .= "<th width=\"0\" class=\"bold\">blacklist_reason</th><th width=\"0\" class=\"bold\">Last Repayment</th>";
			if(get_option("show_branch_selection")){
				$sheet->setCellValue("W3", "Office");
			}
		}else{
			if(get_option("show_branch_selection")){
				$sheet->setCellValue("U3", "Office");
			}
		}
		
		$counter = 4;
		foreach($data['entries'] as $k=>$r)
		{
			$sheet->setCellValue("A$counter", $r['sno']);
			$sheet->setCellValue("B$counter", $r['date']);
			$sheet->setCellValueExplicit("C$counter", $r['account_number'], PHPExcel_Cell_DataType::TYPE_STRING);
			$sheet->setCellValue("D$counter", $r['agent']);
			$sheet->setCellValue("E$counter", $r['borrower']);
			$sheet->setCellValue("F$counter", $r['contact_numbers']);
			$sheet->setCellValue("G$counter", $r['amount']);
			$sheet->setCellValue("H$counter", $r['principal_due']);
			$sheet->setCellValue("I$counter", $r['loss']);

			
			PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() ); 
			$sheet->setCellValue("J$counter", $r['last_paid_date']); 
			if($r['blacklist_date'] != "0000-00-00")
				$sheet->setCellValue("K$counter", $r['blacklist_date']);
			
			$sheet->setCellValue("L$counter", $r['installment_count']. " " . $r['payment_frequency']. " " . "Installments");
			$sheet->setCellValue("M$counter", $r['borrower_remarks']);
			$sheet->setCellValue("N$counter", $r['borrower_annual_income']);

			$sheet->setCellValue("O$counter", $r['designation']);
			$sheet->setCellValue("P$counter", $r['company']);
			$sheet->setCellValue("Q$counter", $r['pincode']);
			$sheet->setCellValue("R$counter", $r['country']);
			$sheet->setCellValue("S$counter", $r['address2']);
			$sheet->setCellValue("T$counter", $r['address1']);

		if($status == 3){
			$sheet->setCellValue("U$counter", !empty($r['blacklist_reason'])?$r['blacklist_reason']:'');
			$sheet->setCellValue("V$counter", $r['last_repayment_date']);
			if(get_option("show_branch_selection")){
				$sheet->setCellValue("W$counter", $r['branch']);
			}
		}else{
			if(get_option("show_branch_selection")){
				$sheet->setCellValue("U$counter", $r['branch']);
			}
		}
			
			$counter++;
		}
		$sheet->setCellValue("E$counter", "Total");
		$sheet->setCellValue("G$counter", $data['totals']['amount']);
		$sheet->setCellValue("H$counter", $data['totals']['principal_due']);
		$sheet->setCellValue("I$counter", $data['totals']['loss']);
		
		$lender_name = get_option("lender_name");
		$sheet->setCellValue("A1", $lender_name);
		if($status==1){
			$opening_date_label = showdate(G('opening_date'), get_option('date_display_format' , '%d-%b-%Y'));
			$closing_date_label = showdate(G('closing_date'), get_option('date_display_format' , '%d-%b-%Y'));
			$sheet->setCellValue("A2", "{$data['status_name']} Loans between {$opening_date_label} and {$closing_date_label}");
		}else{
			$sheet->setCellValue("A2", "{$data['status_name']} Loans as on {$data['today']}");	
		}
		
		$sheet->mergeCells("A1:J1");
		$sheet->mergeCells("A2:J2");
		
		//$excel->getActiveSheet()->getStyle("A1:AZ$counter")->getFont()->setSize(10);
		$excel->getActiveSheet()->getStyle("A2:AZ2")->getFont()->getColor()->setARGB('FF466B9E');
		$excel->getActiveSheet()->getStyle("A1:AZ3")->getFont()->setBold(true);
		//$excel->getActiveSheet()->getStyle("A3:AZ$counter")->getFont()->setBold(false);
		//$excel->getActiveSheet()->getStyle("A$counter:AZ$counter")->getFont()->setBold(true);

		//$excel->getActiveSheet()->getStyle("C3:C$counter")->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
		$excel->getActiveSheet()->getStyle("J4:K$counter")->getNumberFormat()->setFormatCode('dd/mm/yyyy');
		$excel->getActiveSheet()->getStyle("G4:I$counter")->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);

		//focus to this cell
		$sheet->setSelectedCell("K1");
			
		//auto resize all cols
		foreach(array('A','B','C','D','E','F','G','H','I','J','K','L','M', 'N', 'O', 'P', 'Q', 'R', 'S') as $col) {
			$sheet->getColumnDimension($col)->setAutoSize(true);
		}
		
		$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$write_path = "files/Loan Report.xls";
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
			die("The Loan Report: $file doesn't exist");
		}
	}
	
	function modified_active_loans($type="html")
	{
		$closing_date = $_GET['mal_ason'];


		$sql = "SELECT d.application_id, d.date, d.account_number, d.amount, b.name as borrower
				FROM disbursements d
				LEFT JOIN applications ap ON d.application_id = ap.id
				LEFT JOIN borrowers b ON ap.borrower_id=b.id
				LEFT JOIN time_frequencies tf1 ON d.payment_frequency_id = tf1.id
				LEFT JOIN countries c ON b.country_id = c.id
				WHERE d.status = 0 and d.date <= '$closing_date' and ap.deleted=0
				ORDER BY date DESC";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			$sno = 0;
			while($r = mysqli_fetch_assoc($result)) {
				$sno++;
				$o = $this->load->controller("repayment");
				$repayment_calculation = $o->calculate_repayment($r['application_id'], $closing_date);
				$repayment_calculation = json_decode($repayment_calculation);

				$dues[] = array(
							'sno' => $sno,
							'application_id' => $r['application_id'],
							'account_number' => $r['account_number'],
							'date' => $r['date'],
							'borrower' => $r['borrower'],
							'amount' => $r['amount'],
							'principal' => 	$repayment_calculation->principal,
							'interest' => 	$repayment_calculation->interest,
							'late_interest' => 	$repayment_calculation->late_interest,
							'late_fee' => 	$repayment_calculation->late_fee
						);
			}
		}
		//print '<pre>'; print_r($dues); exit;

		$lender_name = get_option("lender_name");
		$closing_date = showdate($closing_date, get_option('date_display_format' , '%d-%b-%Y'));
		$heading="<h1>Active Invoices as on $closing_date</h1>";

		if($type == "html") {
			$html = "
			<style>
				body {font-size: 10pt;}

				table {width: 100%; margin-bottom: 15px;}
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
				.signature td {width: 25%;}

				.simple {margin: 0; padding: 0;}
				.simple td {width: 50%;}
				.section_head {border-top: 1px solid #000;border-bottom: 1px solid #000;}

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
			<h1>$lender_name</h1>
			$heading
				<table class=\"listing\" cellpadding=\"5\">
					<thead>
						<tr class='thead'>
							<th width=\"0\" class=\"bold\">S No.</th>
							<th width=\"0\" class=\"bold\">Date</th>
							<th width=\"0\" class=\"bold\">Account Number</th>
							<th width=\"0\" class=\"bold\">Customer</th>
							<th width=\"0\" class=\"bold\">Amount</th>
							<th width=\"0\" class=\"bold\">P + I + LI + LF</th>
						</tr>
					</thead>";
					foreach($dues as $k=>$r) {
						$loan_date = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
						$html .= "
						<tr>
							<td width=\"7.5%\">{$r['sno']}</td>
							<td>{$loan_date}</td>
							<td>{$r['account_number']}</td>
							<td>{$r['borrower']}</td>
							<td>".number_format($r['amount'], 2)."</td>
							<td>".number_format(($r['principal'] + $r['interest'] + $r['late_interest'] + $r['late_fee']),2)."</td>
						</tr>";
					}
			$html .= "</table>";

			die($html);
		}
		else if($type == "excel") {
			set_time_limit(0);
			ini_set('memory_limit','-1');

			require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
			require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Cell/AdvancedValueBinder.php');

			$excel = new PHPExcel();
			$sheet = $excel->getActiveSheet();

			$sheet->setCellValue("A3", "S No.");
			$sheet->setCellValue("B3", "Loan Date");
			$sheet->setCellValue("C3", "Account Number");
			$sheet->setCellValue("D3", "Customer Name");
			$sheet->setCellValue("E3", "Loan Amount");
			$sheet->setCellValue("F3", "P + I + LI + LF");

			$counter = 4;
			foreach($dues as $k=>$r) {
				$sheet->setCellValue("A$counter", $r['sno']);
				$sheet->setCellValue("B$counter", showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y')) );
				$sheet->setCellValue("C$counter", $r['account_number']);
				$sheet->setCellValue("D$counter", $r['borrower']);
				$sheet->setCellValue("E$counter", number_format($r['amount'], 2) );
				$sheet->setCellValue("F$counter", number_format(($r['principal'] + $r['interest'] + $r['late_interest'] + $r['late_fee']), 2) );

				$sheet->getStyle("F$counter")->getNumberFormat()->setFormatCode('#,##0.00');
				$sheet->getStyle("F$counter")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

				$counter++;
			}

			$sheet->setCellValue("A1", $lender_name);
			$sheet->setCellValue("A2", "Active Loans as on ".$closing_date);
			$sheet->mergeCells("A1:F1");
			$sheet->mergeCells("A2:F2");

			$excel->getActiveSheet()->getStyle("A1:AZ$counter")->getFont()->setSize(10);
			$excel->getActiveSheet()->getStyle("A2:AZ2")->getFont()->getColor()->setARGB('FF466B9E');
			$excel->getActiveSheet()->getStyle("A1:AZ3")->getFont()->setBold(true);

			//auto resize all cols
			foreach(array('A','B','C','D','E','F') as $col) {
				$sheet->getColumnDimension($col)->setAutoSize(true);
			}

			$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
			$write_path = "files/Modified Active Loan Report.xls";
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
				die("The Loan Report: $file doesn't exist");
			}
		}
	}

	function waiver_form_content($id)
	{
		$this->load->helper("letter_head");
		$id = $this->db->mres($id);
		$sql = "
		SELECT b.name, b.uid, bc.contact_person, d.date, b2.name as borrower2, b2.uid as borrower2_uid, bc.incorporation_number as borrower_incorporation_number
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		LEFT JOIN borrowers_corporate bc ON b.id = bc.borrower_id 
		LEFT JOIN co_borrowers cb ON cb.application_id = ap.id 
		LEFT JOIN borrowers b2 ON cb.borrower_id = b2.id 
		
		WHERE d.id = '$id'
		";

		$borrower_details = $this->db->get_rows($sql);
		//$borrower = $borrower_details[0]['contact_person'] ? $borrower_details[0]['contact_person'] : $borrower_details[0]['name'];
		$borrower = $borrower_details[0]['name'];
		$uid = $borrower_details[0]['borrower_incorporation_number'] ? $borrower_details[0]['borrower_incorporation_number'] : $borrower_details[0]['uid'];
		$borrower2 = $borrower_details[0]['borrower2'];
		$borrower2_uid = $borrower_details[0]['borrower2_uid'];
		$date = showdate($borrower_details[0]['date'], get_option('date_display_format' , '%d-%b-%Y'));
		$list = nl2br(get_option('waiver_form_content'));
		$lender_name = get_option('lender_name');
		$data_protection_officer = get_option('data_protection_officer') ? get_option('data_protection_officer')."(Data Protection Officer)":"our Data Protection Officer";
		$service_phone = get_option('service_phone');
		
		$_waiver_list = get_option('waiver_form_content');
		$_waiver_list = explode(PHP_EOL, $_waiver_list);
		if(count($_waiver_list)) {
			$_waiver_list_html = "<table style='width:100%'>";
			for($i = 0; $i <= count($_waiver_list); $i = $i + 3) {
				$_waiver_list_html .= "<tr>";
				$_waiver_list_html .= ($_waiver_list[$i]) ? "<td style='width:3.3%;padding-top:5px;'><span class='_disc'>●</span></td><td style='width:30%'>{$_waiver_list[$i]}</td>" : "<td style='width:3.3%;padding-top:5px;'></td><td style='width:30%'></td>";
				$_waiver_list_html .= ($_waiver_list[$i+1]) ? "<td style='width:3.3%;padding-top:5px;'><span class='_disc'>●</span></td><td style='width:30%'>{$_waiver_list[$i+1]}</td>" : "<td style='width:3.3%;padding-top:5px;'></td><td style='width:30%'></td>";
				$_waiver_list_html .= ($_waiver_list[$i+2]) ? "<td style='width:3.3%;padding-top:5px;'><span class='_disc'>●</span></td><td style='width:30%'>{$_waiver_list[$i+2]}</td>" : "<td style='width:3.3%;padding-top:5px;'></td><td style='width:30%'></td>";
				$_waiver_list_html .= "</tr>";
			}
			$_waiver_list_html .= "</table>";
			$_waiver_list = $_waiver_list_html;
		}
		else {
			$_waiver_list = "";
		}
		
		$html = "
			<h1>$lender_name</h1>
			<style>
			._disc{font-size:7px;}
			</style>
			<!--<div style=\"text-align: center;padding-top:5px;\">Financial Services</div>-->
			<div style=\"text-align: center;\">
				<strong>CONSENT FOR RELEASE OF INFORMATION</strong>
			</div>
			<div>
				<!--I, <strong>$borrower</strong>, (Identity Card/ Passport Number / Fin No.) <strong>$uid</strong>, hereby consent and authorize $lender_name to release all or some of my <strong>Personal details and Loan details / Contract details</strong> to the following company / organization or parties . -->
				I hereby consent and authorize <b>$lender_name (the &ldquo;Company&rdquo;)</b> to release all or some of my <b>personal/loan/contract</b> details to the following company/organization or parties:
			</div>
			<!--<div>
				$list
			</div>-->
			<div>
				$_waiver_list
			</div>
			<div>
				<!--For the purpose of collating such information for credit management, assessment purposes and debts recovery, which information are accessible by subscribers to the above-mentioned parties. I am informed and understand that <strong>$lender_name</strong> is a contributor and subscriber of information with the above-mentioned parties.-->
				For the purpose of collating such information for credit management, assessment purpose and debt recovery, which information are accessible by subscribers to the above-mentioned parties. I am informed and understand that <b>$lender_name</b> is a contributor and subscriber of information with the above-mentioned parties.
			</div>
			<div>
				<!--In this connection, my personal and loan information shall include inter alia, my personal particulars including name, identity card , passport number or Fin. No., home address, income, assets, liabilities, loan amount, interest rate, loan disbursement date, tenure of loan, loan servicing history.-->
				In this connection, my personal/loan/contract details shall include inter alia, my personal particulars including name, identity card/passport/FIN number, home address, income, assets, liabilities, loan amount, interest rate, loan disbursement date, tenure of loan and loan-servicing history.
			</div>
			<div>
				<!--Agree to disclose true copies of my income or financial substantiation documents and/or other documents as may be required by the company, which documents shall thereby become and remain the company's properties;-->
				I agree to disclose true copies of my income or financial substantiation documents and/or other documents as may be required by the company, which documents shall thereby become and remain the company’s properties;
			</div>
			<div>
				<!--* Authorise the company to conduct credit checks and verify information given in this application with the above companies / organizations or parties without prior reference to me;-->
				I authorise the company to conduct credit checks and verify information given in this application with the above companies/organizations or parties without prior reference to me;
			</div>
			<div>
				<!--* Expressly permit and authorise the company and the company's officers to disclose, reveal and divulge any and all information and particulars relating to and in connection with me, any and all of my accounts with the company (whether held alone or jointly), any transactions or dealings between me and the company, this application and/or any facilities granted to me to the above companies / organizations or parties at any time and from time to time, including, but not limited to any of my guarantor or surety, any person who is jointly or jointly and severally liable or indebted to the company with me and any governmental agencies and authorities in Singapore;-->
				I expressly permit and authorise the company and the company’s officers to disclose, reveal and divulge any and all information and particulars relating to and in connection with me, any and all of my accounts with the company, any transactions or dealings between me and the company, this application and/or any facilities granted to me to the above companies/organizations or parties at any time and from time to time, including any governmental agencies and authorities in Singapore.
			</div>
			<!--<div>
				I, the undersigned, hereby confirm that <strong>I have read and it was clearly explained to me in English/Chinese/Malay/Tamil</strong> and I understood of the above.
				For any further clarifications or changes to the data provided by you and the purpose that will be used for, you may contact our Data Protection Officer at 97531246.
			</div>-->
			<br />
			<!--<div>
				Signature - $date: ".get_signature("b1", "_________________________________________")."
			</div>
			<div>
				Name of Signatory: <strong>$borrower</strong><br>
				Incorporation No./Identity Card/ Passport Number/Fin No.: <strong>$uid</strong>
			</div>-->";
			
		if($borrower2 && false)
		{
			$html .= "
				<div>
					Signature - $date: ".get_signature("b2", "_________________________________________")."
				</div>
				<div>
					Name of Signatory: <strong>$borrower2</strong><br>
					Incorporation No./Identity Card/ Passport Number/Fin No.: <strong>$borrower2_uid</strong>
				</div>";
		}
			
		$html .= "
			<div>
				<strong>For any further clarifications or changes for the data provided by you and the purposes that it will be used for, you may contact $data_protection_officer at $service_phone</strong>
			</div>
		";
		
		$data['eal'] = everything_about_loan($id);
		$html .= '<br>' . $this->load->view("pdf/borrowers_sureties_signature", $data, true);
		
		return $html;
	}
	
	function due_diligence_content($id)
	{
		$this->load->helper("letter_head");

		$data['disbursement_id'] = $id;
		$data['letter_head'] = letter_head();
		$data['lender_name'] = get_option('lender_name');

		$sql = "SELECT
				ap.id as application_id, d.date as d_date, 
				b.name as b_name, b.uid as b_uid, 
				s.name as s_name, s.uid as s_uid, 
				s3.name as s3_name, s3.uid as s3_uid, 
				s4.name as s4_name, s4.uid as s4_uid, 
				bc.incorporation_number as borrower_incorporation_number

				FROM
				applications ap
				LEFT JOIN disbursements d ON ap.id = d.application_id
				LEFT JOIN borrowers b ON ap.borrower_id=b.id
				LEFT JOIN borrowers s ON ap.new_surety_id=s.id 
				LEFT JOIN borrowers s3 ON ap.surety3_id=s3.id 
				LEFT JOIN borrowers s4 ON ap.surety4_id=s4.id 
				LEFT JOIN borrowers_corporate bc ON b.id = bc.borrower_id 

				WHERE d.id = '$id'
		        ";

		//die($sql."");
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
		        $r = mysqli_fetch_assoc($query);
		        $r['b_uid'] = $r['borrower_incorporation_number'] ? $r['borrower_incorporation_number'] : $r['b_uid'];
				$r['d_date'] = showdate($r['d_date'], get_option('date_display_format' , '%d-%b-%Y'));
		        $app_id = $r['application_id'];

		        $data = array_merge($data, $r);
		}

		//Additional Customer
		$sql = "SELECT
				b2.name as b2_name, b2.uid as b2_uid

				FROM co_borrowers cb
				LEFT JOIN borrowers b2 ON cb.borrower_id=b2.id

				WHERE cb.application_id='$app_id'
		";

		//die($sql."");
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
		        $r = mysqli_fetch_assoc($query);

		        $data = array_merge($data, $r);
		}

		//Additional Surety
		$sql = "SELECT
				s2.name as s2_name, s2.uid as s2_uid

				FROM co_sureties cs
				LEFT JOIN borrowers s2 ON cs.surety_id=s2.id

				WHERE cs.application_id='$app_id'
		";

		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
		        $r = mysqli_fetch_assoc($query);

		        $data = array_merge($data, $r);
		}

		//die(var_dump($data));
		$html = $this->load->view("pdf/due_diligence", $data, true);
		return $html;
		$destination = "";
		mpdf ($destination, $html, true);
	}

	function print_giro_form($id)
	{
		$html = $this->giro_form($id);
		mpdf ($destination, $html, true);
	}

	function qv_print_giro_form($id)
	{
		
		$html = $this->qv_giro_form($id);
		mpdf ($destination, $html, true);
	}
	
	function giro_form($id)
	{
		$sql = "SELECT b.name as borrower, b.uid as b1_uid,  b.id as borrower_id, b.borrower_type_id, b.bank_account_number as b1_bank_account_number, b.hand_phone as b1_hand_phone, b.home_phone as b1_home_phone, 
		d.date, d.account_number, d.giro_branch, d.giro_account_number, d.giro_approval_date, d.dda_number, 
		gb.name as giro_bank, gb.code as giro_bank_code, gb.swift as giro_swift_code
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		LEFT JOIN giro_banks gb ON gb.id = d.giro_bank_id 
		WHERE d.id = '$id'";
		//die($sql);
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			$r = mysqli_fetch_assoc($result);
			
			$r['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			
			if($r['b1_home_phone']) $r['b1_phones'][] = $r['b1_home_phone'];
			if($r['b1_hand_phone']) $r['b1_phones'][] = $r['b1_hand_phone'];
			
			$r['lender'] = get_option('lender_name');
			$r['lender_giro_bank'] = get_option("giro_bank");
			$r['lender_giro_branch'] = get_option("giro_branch");
			$r['lender_giro_account_number'] = get_option("giro_account_number");
			
			$lender_giro_account_number = get_option('giro_bank_account_number');
			$lender_giro_account_number = str_split($lender_giro_account_number);
			$r['lender_giro_account_number'] = array_slice($lender_giro_account_number, 0, 11);

			$lender_giro_branch = get_option('giro_branch');
			$lender_giro_branch = str_split($lender_giro_branch);
			$r['lender_giro_branch'] = array_slice($lender_giro_branch, 0, 4);

			$giro_bank_code = $r['giro_bank_code'];
			$r['lender_giro_bank_code'] = array_slice($giro_bank_code, 0, 4);

			$lender_giro_swift_code = get_option('giro_swift_code');
			$lender_giro_swift_code = str_split($lender_giro_swift_code);
			$r['lender_giro_swift_code'] = array_slice($lender_giro_swift_code, 0, 11);

			$lender_giro_bank = get_option('giro_bank');
			$lender_giro_bank = str_split($lender_giro_bank);
			$r['lender_giro_bank'] = array_slice($lender_giro_bank, 0, 4);
			if($r['borrower_type_id']==2){
				$r['b1_uid'] = $this->db->get_first("SELECT incorporation_number FROM borrowers_corporate WHERE borrower_id = '".$r['borrower_id']."'");
			}
			
			$html = $this->load->view("pdf/giro", $r, true);
			return $html;
			//mpdf ($destination, $html, 'I');
		}
	}

	function qv_giro_form($id)
	{
		$sql = "SELECT b.name as borrower, b.uid as b1_uid,  b.id as borrower_id, b.borrower_type_id, b.bank_account_number as b1_bank_account_number, b.hand_phone as b1_hand_phone, b.home_phone as b1_home_phone, 
		d.date, d.account_number, d.giro_branch, d.giro_account_number, d.giro_approval_date, d.dda_number, 
		gb.name as giro_bank, gb.code as giro_bank_code, gb.swift as giro_swift_code
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		LEFT JOIN giro_banks gb ON gb.id = d.giro_bank_id 
		WHERE d.id = '$id'";
		//die($sql);
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			$r = mysqli_fetch_assoc($result);
			//print "<pre>";print_r($r);die();
			$r['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			
			if($r['b1_home_phone']) $r['b1_phones'][] = $r['b1_home_phone'];
			if($r['b1_hand_phone']) $r['b1_phones'][] = $r['b1_hand_phone'];
			
			$r['lender'] = get_option('lender_name');
			$r['lender_giro_bank'] = get_option("giro_bank");
			$r['lender_giro_branch'] = get_option("giro_branch");
			$r['lender_giro_account_number'] = get_option("giro_account_number");
			
			$lender_giro_account_number = get_option('giro_bank_account_number');
			$lender_giro_account_number = str_split($lender_giro_account_number);
			$r['lender_giro_account_number'] = array_slice($lender_giro_account_number, 0, 11);

			$lender_giro_branch = get_option('giro_branch');
			$lender_giro_branch = str_split($lender_giro_branch);
			$r['lender_giro_branch'] = array_slice($lender_giro_branch, 0, 4);

			$giro_bank_code = $r['giro_bank_code'];
			$r['lender_giro_bank_code'] = array_slice($giro_bank_code, 0, 4);

			$lender_giro_swift_code = get_option('giro_swift_code');
			$lender_giro_swift_code = str_split($lender_giro_swift_code);
			$r['lender_giro_swift_code'] = array_slice($lender_giro_swift_code, 0, 11);

			$lender_giro_bank = get_option('giro_bank');
			$lender_giro_bank = str_split($lender_giro_bank);
			$r['lender_giro_bank'] = array_slice($lender_giro_bank, 0, 4);
			if($r['borrower_type_id']==2){
				$r['b1_uid'] = $this->db->get_first("SELECT incorporation_number FROM borrowers_corporate WHERE borrower_id = '".$r['borrower_id']."'");
			}
			
			//print "<pre>";print_r($r);die();
			$html = $this->load->view("pdf/giro_qv", $r, true);
			return $html;
			//mpdf ($destination, $html, 'I');
			//b1_uid
		}
	}
	
	function discharge_letter_content($id)
	{
		$sql = "
		SELECT b.name as borrower_name, b.uid, d.account_number, b.company, b.designation, address1, address2, (SELECT date FROM repayments WHERE disbursement_id = '$id' AND deleted = 0 ORDER BY id DESC LIMIT 1) as last_repayment_date
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id
		LEFT JOIN borrowers b ON ap.borrower_id = b.id
		WHERE d.id = '$id'";
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) == 1)
		{
			$data = mysqli_fetch_assoc($result);
			
			$data['last_repayment_date'] = showdate($data['last_repayment_date'], get_option('date_display_format' , '%d-%b-%Y'));
			
			//if($data['address2']) $data['borrower_address'][] = "Business Address: ".$data['designation'].", ".$data['company']."<br />".$data['address2'];
			if($data['address1']) $data['borrower_address'][] = "Mailing Address: ".$data['address1'];
			
			$data['borrower_address'] = implode("<br />", $data['borrower_address']);
		}
		
		$sql = "SELECT * from `options` WHERE name IN ('lender_name', 'registration_number', 'license_number', 'address1', 'service_phone', 'fax')";
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data[$r['name']] = $r['value'];
			}
		}
		
		$data['current_date'] = date('d-m-Y');
		$this->load->helper("letter_head");
		$data['letter_head'] = letter_head();
		
		$html = $this->load->view("pdf/discharge_letter", $data, true);
		//die($html);
		return $html;
	}
	
	function discharge_letter_content_for_email($id)
	{
		$sql = "
		SELECT b.name as borrower_name, b.uid, d.account_number, b.company, b.designation, address1, address2, (SELECT date FROM repayments WHERE disbursement_id = '$id' AND deleted = 0 ORDER BY id DESC LIMIT 1) as last_repayment_date
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id
		LEFT JOIN borrowers b ON ap.borrower_id = b.id
		WHERE d.id = '$id'";
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) == 1)
		{
			$data = mysqli_fetch_assoc($result);
			
			$data['last_repayment_date'] = showdate($data['last_repayment_date'], get_option('date_display_format' , '%d-%b-%Y'));
			
			//if($data['address2']) $data['borrower_address'][] = "Business Address: ".$data['designation'].", ".$data['company']."<br />".$data['address2'];
			if($data['address1']) $data['borrower_address'][] = "Mailing Address: ".$data['address1'];
			
			$data['borrower_address'] = implode("<br />", $data['borrower_address']);
		}
		
		$sql = "SELECT * from `options` WHERE name IN ('lender_name', 'registration_number', 'license_number', 'address1', 'service_phone', 'fax')";
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data[$r['name']] = $r['value'];
			}
		}
		
		$data['current_date'] = date('d-m-Y');
		$this->load->helper("letter_head");
		$data['letter_head'] = letter_head();
		
		$html = $this->load->view("pdf/discharge_letter_email", $data, true);
		//die($html);
		return $html;
	}
	
	function close_loan($id)
	{
		//This logic needs to be checked. Now payment schedule total needs to be checked with repayments total to check whether a loan is applicable to be closed or not.
		$sql = "SELECT d.amount-IFNULL(SUM(r.principal), 0) as outstanding_principal FROM disbursements d LEFT JOIN repayments r ON r.account_number = d.account_number WHERE d.id = '$id' AND r.deleted = 0";
		$outstanding_principal = $this->db->get_first($sql) or die($sql);
		
		$application_id = $this->db->get_first("SELECT application_id FROM disbursements where id = '$id'");
		
		if($outstanding_principal >= 1)
		{
			flash_message("error", "This loan cannot be closed. \$$outstanding_principal is due. Use the Bad Debt option if you still want to close the loan.");
			goback();
		}
		else
		{
			//Close code
			//Status - 1: Closed, 2: BadDebt, 0: Active
			if($this->db->query("UPDATE disbursements SET status='1' WHERE id = '$id'"))
			{
				flash_message("Loan Closed Successfully.");
				
				if(get_option('enable_auto_dp_submission') == "1" && false)
				{
					$o = $this->load->controller("application");
					$o->submit_to_dp($application_id, false);
				}
				
				goback();
			}
			else
			{
				flash_message("error", "Error closing loan.");
				goback();
			}
		}
	}
	
	function open_loan($id)
	{
		if($this->db->get_first("SELECT COUNT(id) FROM repayments WHERE disbursement_id = '$id' AND book_id IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND deleted = 0") > 0 && !is_admin())
		{
			flash_message("error", "This loan cannot be reopened. It has bad debt or goodwill entries. Need admin access to reopen the loan.");
			goback();
		}
		else
		{
			if($this->db->query("UPDATE disbursements SET status = '0' WHERE id = '$id'"))
			{
				flash_message("success", "Loan re-opened successfully.");
				goback();
			}
			else
			{
				flash_message("error", "Failed to re-open loan.");
				goback();
			}
		}
	}
	
	function declare_bad_debt($disbursement_id, $type="", $date="", $goback = true)
	{
		if(P('goback') == "false" ) $goback = false;
		
		$date = $date ? $date : date("Y-m-d");
		#Create repayment entry
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");
		$bad_debt_amount = $this->db->get_first("SELECT amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments r WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND r.deleted = 0) FROM disbursements d WHERE id = '$disbursement_id'");
		if($type == "goodwill")
		{
			$booktype = "Goodwill";
		}
		else
		{
			$booktype = "Bad Debt";
		}
		$bad_debt_book_id = $this->db->get_first("SELECT id FROM books WHERE name = '$booktype Book'");
		$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$bad_debt_book_id'")+1;
		
		$borrower_id = $this->db->get_first("SELECT borrower_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE d.id = '$disbursement_id'");
		$ledger_id = $this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower_id'");
		$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id='$bad_debt_book_id'");
		
		$bad_debt_expense_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE name = '$booktype Expense'");
		
		#Auto receipt numbering for the repayment
		#Bad debt will have its own sequence for receipt numbers
		$receipt_number = "$booktype - $account_number";
		/*if(get_option('auto_receipt_numbering'))
		{
			$number = $this->db->get_first("SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_suffix'), ''), '') as rn FROM repayments WHERE book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) ORDER BY id DESC, date DESC, rn DESC LIMIT 1") + 1;
			$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
			$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");
			
			while($this->db->get_first("SELECT id FROM repayments WHERE receipt_number = '$receipt_number'"))
			{
				$number++;
				$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
				$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");
			}
		}*/
		
		$error = false;
		//echo "1";
		if(!$bad_debt_book_id)
		{
			flash_message("error", "Cannot declare $booktype without \"$booktype Book\"");
			$error = true;
			//echo "2";
		}
		if($bad_debt_amount <= 0)
		{
			flash_message("error", "Cannot process request. This loan ($account_number) has been already paid off.");
			$error = true;
			//echo "3";
		}
		if(!$bad_debt_expense_ledger_id)
		{
			flash_message("error", "Cannot declare $booktype without \"$booktype Expense\" Account");
			$error = true;
			//echo "4";
		}
		//die();
		if(!$error)
		{
			$sql = "INSERT INTO repayments(disbursement_id, application_id, account_number, date, voucher_number, principal, amount, book_id, receipt_number) SELECT id, application_id, account_number, '$date', '$voucher_number', '$bad_debt_amount', '$bad_debt_amount', '$bad_debt_book_id', '$receipt_number' FROM disbursements d WHERE d.id = '$disbursement_id'";
			
			if(!$this->db->query($sql))
				die($sql." - ".$this->db->error_message());

			$last_repayment_id = $this->db->get_last_insert_id();
			flash_message("success", "<a href='".site_url("repayment/detailed_view/$last_repayment_id")."'>$booktype entry</a> created successfully.");
			update_payment_due($disbursement_id);
			
			#Create voucher entry
			$sql = "
			INSERT INTO vouchers
			(date, voucher_number, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, ledger_id, book_ledger_id, book_id) 
			VALUES('$date', '$voucher_number', 'R', 'R', '$last_repayment_id', '$bad_debt_amount', '$borrower_id', '$account_number', '$ledger_id', '$book_ledger_id', '$bad_debt_book_id')
			";
			if($this->db->query($sql))
			{
				#Increment voucher number
				$this->db->query("UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$bad_debt_book_id'");
				
				#Set voucher number for the repayment entry
				if(!$this->db->query("UPDATE repayments SET voucher_number = '$voucher_number' WHERE id = '$last_repayment_id'"))
				{
					flash_message("error", $sql);
				}
			}
			else
			{
				flash_message("error", $sql);
			}
		
			$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$bad_debt_book_id'")+1;
			
			#Create non loan related expense entry for bad debt
			$bad_debt_narration = "$booktype Expense for Account $account_number";
			$sql = "INSERT INTO vouchers(date, amount, narration, ledger_id, book_ledger_id, book_id, transaction_type, pay_type, entry_mode, voucher_number) VALUES('$date', '$bad_debt_amount', '$bad_debt_narration', '$bad_debt_expense_ledger_id', '$book_ledger_id', '$bad_debt_book_id', 'P', 'O', 'P', '$voucher_number')";
			if($this->db->query($sql))
			{
				$last_voucher_id = $this->db->get_last_insert_id();
				flash_message("success", "<a href='".site_url("payment/detailed_view/$last_voucher_id")."'>$booktype Expense entry</a> created successfully.");
				
				#Change loan status to bad debt
				if($booktype == "Bad Debt")
				{
					$sql = "UPDATE disbursements SET status = '2' WHERE id = '$disbursement_id'";
					$disbursement_status_string = "declared bad";
				}
				else if($booktype == "Goodwill")
				{
					$sql = "UPDATE disbursements SET status = '1' WHERE id = '$disbursement_id'";
					$disbursement_status_string = "closed";
				}
				if($this->db->query($sql))
				{
					flash_message("success", "Loan $account_number $disbursement_status_string successfully.");
				}
				else
				{
					flash_message("error", $sql);
				}
				
				#Increment voucher number
				$this->db->query("UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$bad_debt_book_id'");
			}
			else
			{
				flash_message("error", $sql);
			}
		}
		
		if($last_repayment_id && get_option("enable_mlcb_integration")) 
		{
			$ro = $this->load->controller("repayment");
			
			if($booktype == "Goodwill") $ro->is_goodwill_repayment = true;
			elseif($booktype == "Bad Debt") $ro->is_bad_debt_repayment = true;
			$ro->submit_to_mlcb($last_repayment_id, false, false);
		}
		
		if($goback) goback();
		// else 
		// {
		// 	$html = '<div id="session_message">' . $this->message->get_session_messages() . '</div>';
		// 	die( json_encode(array('content' => $html)) );
		// }
	}
	
	function declare_bad_debt_for_bdr($disbursement_id, $bdr_id, $date, $type="", $principal, $amount, $interest, $legal_fee, $acceptance_fee, $contract_variation_fee, $cheque_dishonoured_fee, $late_interest,$late_fee, $payment_type_id)
	{
		$goback = false;
		
		$date = $date ? $date : date("Y-m-d");
		#Create repayment entry
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");
		$bad_debt_amount = $this->db->get_first("SELECT amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments r WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND r.deleted = 0) FROM disbursements d WHERE id = '$disbursement_id'");
		if($type == "goodwill")
		{
			$booktype = "Goodwill";
		}
		else
		{
			$booktype = "Bad Debt";
		}
		$bad_debt_book_id = $this->db->get_first("SELECT id FROM books WHERE name = '$booktype Book'");
		$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$bad_debt_book_id'")+1;
		
		$borrower_id = $this->db->get_first("SELECT borrower_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE d.id = '$disbursement_id'");
		$ledger_id = $this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower_id'");
		$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id='$bad_debt_book_id'");
		
		$bad_debt_expense_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE name = '$booktype Expense'");
		
		#Auto receipt numbering for the repayment
		#Bad debt will have its own sequence for receipt numbers
		$receipt_number = "$booktype - $account_number";
		/*if(get_option('auto_receipt_numbering'))
		{
			$number = $this->db->get_first("SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_suffix'), ''), '') as rn FROM repayments WHERE book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) ORDER BY id DESC, date DESC, rn DESC LIMIT 1") + 1;
			$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
			$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");
			
			while($this->db->get_first("SELECT id FROM repayments WHERE receipt_number = '$receipt_number'"))
			{
				$number++;
				$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
				$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");
			}
		}*/
		
		$error = false;
		//echo "1";
		if(!$bad_debt_book_id)
		{
			flash_message("error", "Cannot declare $booktype without \"$booktype Book\"");
			$error = true;
			//echo "2";
		}
		if($bad_debt_amount <= 0)
		{
			//flash_message("error", "Cannot process request. This loan ($account_number) has been already paid off.");
			//$error = true;
			//echo "3";
		}
		if(!$bad_debt_expense_ledger_id)
		{
			flash_message("error", "Cannot declare $booktype without \"$booktype Expense\" Account");
			$error = true;
			//echo "4";
		}
		//die();
		if(!$error)
		{
			
			//print $sql = "INSERT INTO repayments(disbursement_id, application_id, account_number, date, voucher_number, principal, amount, book_id, receipt_number) SELECT id, application_id, account_number, '$date', '$voucher_number', '$bad_debt_amount', '$bad_debt_amount', '$bad_debt_book_id', '$receipt_number' FROM disbursements d WHERE d.id = '$disbursement_id'";
			if($type == "goodwill")	{
				$goodwillPK=1;
			}else{
				$goodwillPK=0;
			}				
			$sql = "INSERT INTO repayments_bdr(disbursement_id, application_id, account_number, date, voucher_number, principal, amount, interest, legal_fee, acceptance_fee, contract_variation_fee, cheque_dishonoured_fee, late_interest, late_fee, 
				book_id, receipt_number, goodwill, payment_type_id) SELECT id, application_id, account_number, '$date', '$voucher_number', '$principal', '$amount', '$interest', '$legal_fee', '$acceptance_fee', '$contract_variation_fee', '$cheque_dishonoured_fee', '$late_interest', '$late_fee', '$bad_debt_book_id', '$receipt_number', '$goodwillPK', '$payment_type_id' FROM disbursements d WHERE d.id = '$disbursement_id'";
			
			
			if(!$this->db->query($sql))
				die($sql." - ".$this->db->error_message());

			$last_repayment_id = $this->db->get_last_insert_id();
			$this->db->query("UPDATE repayments_bdr SET bdr_id = '$bdr_id' WHERE id = '$last_repayment_id'");
			/*
			$sql = "INSERT INTO repayments(disbursement_id, application_id, account_number, date, voucher_number, principal, amount, interest, legal_fee, acceptance_fee, contract_variation_fee, cheque_dishonoured_fee, late_interest, late_fee, 
				book_id, receipt_number, deleted) SELECT id, application_id, account_number, '$date', '$voucher_number', '$principal', '$amount', '$interest', '$legal_fee', '$acceptance_fee', '$contract_variation_fee', '$cheque_dishonoured_fee', '$late_interest', '$late_fee', '$bad_debt_book_id', '$receipt_number', '1' FROM disbursements d WHERE d.id = '$disbursement_id'";
			
			
			if(!$this->db->query($sql))
				die($sql." - ".$this->db->error_message());

			$last_repayment_id = $this->db->get_last_insert_id();
			*/
			#Change loan status to bad debt
			/*
			$sql = "UPDATE disbursements SET status = '1' WHERE id = '$disbursement_id'";
			$disbursement_status_string = "closed";
			if($this->db->query($sql))
			{
				flash_message("success", "Loan $account_number $disbursement_status_string successfully.");
			}
			else
			{
				flash_message("error", $sql);
			}
			*/
			/*
			flash_message("success", "<a href='".site_url("repayment/detailed_view/$last_repayment_id")."'>$booktype entry</a> created successfully.");
			update_payment_due($disbursement_id);
			
			#Create voucher entry
			$sql = "
			INSERT INTO vouchers
			(date, voucher_number, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, ledger_id, book_ledger_id, book_id) 
			VALUES('$date', '$voucher_number', 'R', 'R', '$last_repayment_id', '$bad_debt_amount', '$borrower_id', '$account_number', '$ledger_id', '$book_ledger_id', '$bad_debt_book_id')
			";
			if($this->db->query($sql))
			{
				#Increment voucher number
				$this->db->query("UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$bad_debt_book_id'");
				
				#Set voucher number for the repayment entry
				if(!$this->db->query("UPDATE repayments SET voucher_number = '$voucher_number' WHERE id = '$last_repayment_id'"))
				{
					flash_message("error", $sql);
				}
			}
			else
			{
				flash_message("error", $sql);
			}
		
			$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$bad_debt_book_id'")+1;
			
			#Create non loan related expense entry for bad debt
			$bad_debt_narration = "$booktype Expense for Account $account_number";
			$sql = "INSERT INTO vouchers(date, amount, narration, ledger_id, book_ledger_id, book_id, transaction_type, pay_type, entry_mode, voucher_number) VALUES('$date', '$bad_debt_amount', '$bad_debt_narration', '$bad_debt_expense_ledger_id', '$book_ledger_id', '$bad_debt_book_id', 'P', 'O', 'P', '$voucher_number')";
			if($this->db->query($sql))
			{
				$last_voucher_id = $this->db->get_last_insert_id();
				flash_message("success", "<a href='".site_url("payment/detailed_view/$last_voucher_id")."'>$booktype Expense entry</a> created successfully.");
				
				#Change loan status to bad debt
				
				if($booktype == "Bad Debt")
				{
					$sql = "UPDATE disbursements SET status = '2' WHERE id = '$disbursement_id'";
					$disbursement_status_string = "declared bad";
				}
				else if($booktype == "Goodwill")
				{
					$sql = "UPDATE disbursements SET status = '1' WHERE id = '$disbursement_id'";
					$disbursement_status_string = "closed";
				}
				if($this->db->query($sql))
				{
					flash_message("success", "Loan $account_number $disbursement_status_string successfully.");
				}
				else
				{
					flash_message("error", $sql);
				}
				
				#Increment voucher number
				$this->db->query("UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$bad_debt_book_id'");
			}
			else
			{
				flash_message("error", $sql);
			}
			*/
		}
		
		if($last_repayment_id && get_option("enable_mlcb_integration")) 
		{
			//$ro = $this->load->controller("repayment");
			
			//$ro->is_goodwill_repayment = true;
			//$ro->submit_to_mlcb($last_repayment_id, false, false);
		}
		
		//if($goback) goback();
		// else 
		// {
		// 	$html = '<div id="session_message">' . $this->message->get_session_messages() . '</div>';
		// 	die( json_encode(array('content' => $html)) );
		// }
	}
	
	/*
	#DEPRECATED FUNCTION. Was being used by context menu link but now a reason is needed along with bad debt declaration hence the edit form has to be used.
	function bad_debt($id)
	{
		$query = $this->db->query("SELECT r.id FROM repayments r LEFT JOIN disbursements d ON r.account_number = d.account_number WHERE d.id = '$id' AND r.paid_principal != r.principal AND skip = '0'");
		$count = mysqli_num_rows($query);
		if($count == 0)
		{
			flash_message("error", "This loan cannot be declared as Bad Debt. All the repayments' principal amounts have been paid. Use the Close Loan Feature to close it..");
			goback();
		}
		else
		{
			//Bad Debt code
			//Status - 1: Closed, 2: BadDebt, 0: Active
			if($this->db->query("UPDATE disbursements SET status='2' WHERE id = '$id'"))
			{
				flash_message("Loan declared Bad Debt");
				//Transaction entries for bad debt
				
				goback();
			}
			else
			{
				flash_message("error", "Error declaring loan as bad debt");
				goback();
			}
		}
	}
	*/

	function bulk_bad_debt()
	{
		$o = $this->load->controller("disbursement");
		$goback = false;

		$disbursement_ids = G('ids');
		$disbursement_ids = explode(",", $disbursement_ids);
		//print_r($disbursement_ids);
		//die();
		foreach($disbursement_ids as $d)
		{
			$date = date("Y-m-d");
			echo "$date<br />";
			
			$d = trim($d);
			echo $d."<br /><br />";
			$o->declare_bad_debt($d, "Bad Debt", $date, $goback);
		}
		die();
	}
	
	function process_edit_form($id)
	{
		$id = $_GET['id'];
		$query = $this->db->query("SELECT status FROM disbursements WHERE id = '$id'");
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				if($r['status'] == "2")
				{
					$this->set_input('bad_debt' , '1');
				}
			}
		}
	}
	
	//For account_number dropdown
	function account_numbers($type='')
	{
		if($type=='add' || true) 
		{ 
			//$extra_where = "AND d.account_number IS NULL"; 
		}
		
		$sql = "SELECT ap.id as id, ap.account_number, CONCAT(ap.account_number, ' - ', b.name, ' - [$', ap.amount, ']') as account_value 
		
		FROM applications ap 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		LEFT JOIN disbursements d ON ap.account_number=d.account_number 
		
		WHERE ap.loan_status_id='1' AND ap.deleted = 0 $extra_where";
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$data[$r['id']] = $r['account_value'];
			}
		}
		return $data;
	}
	
	/**
		@brief
		Get the api parameters
		
		@details
		This is called from within the _o_search function
		
		This function may be over-ridden in controller.
	*/
	function get_api_params()
	{
		$ob = $this->api_request_object;
		
		//Parameters
		$params = $ob['params'];
		if(SYSTEM == "allesautos")
		{
			//Add more params for agent filtration in allesautos
			//Allow loans only from Agent Johnson, Gary and Vincent.
			/*$params = array(
				"grps" => array("0"), 
				"cons" => array("AND"), 
				"fields" => array("uid"), 
				"operators" => array("="), 
				"terms" => array($uid)
			);*/
			$params['grps'][] = "0";
			$params['cons'][] = "AND";
			
			$params['fields'][] = "agent";
			$params['operators'][] = "=";
			$params['terms'][] = "Johnson";
			$params['grps'][] = "1";
			$params['cons'][] = "OR";
			
			$params['fields'][] = "agent";
			$params['operators'][] = "=";
			$params['terms'][] = "Gary";
			$params['grps'][] = "1";
			$params['cons'][] = "OR";
			
			$params['fields'][] = "agent";
			$params['operators'][] = "=";
			$params['terms'][] = "Vincent";
		}
		
		return $params;
	}
	
	function do_before_delete($id)
	{
		flash_message("error", "You cannot delete disbursements directly.");
		goback();
	}

	function do_after_delete($id)
	{
		// $sql = "DELETE FROM vouchers WHERE reference_number = '$id' AND pay_type='D' AND transaction_type = 'P'";
		$sql = "UPDATE vouchers SET deleted = 1 WHERE reference_number = '$id' AND pay_type='D' AND transaction_type = 'P'";
		if(!$this->db->query($sql))
		{
			flash_message("error", "Failed to delete voucher entry for this disbursement.");
		}
	}
	
	/**
	@brief
	Pre Process Api Request
	*/
	function pre_par()
	{
		$aro = $this->api_request_object;
		$api_key = $aro['api_key'];
		if($this->db->get_first("SELECT hide_loan_amount FROM vt_api_keys WHERE api_key = '$api_key'") == "1")
		{
			unset($this->view_code['select']['amount']);
		}
	}

	function digisign($id)
	{
		get_all_signatures($id);
		$data['disbursement_id'] = $id;
		$this->load->view('sigprint', $data);
	}

	function process_signature()
	{
		//require('config.php');
		require_once APPPATH."lib/pdfdemo/example/signature_panel.php";
		$jsonData = file_get_contents('php://input');
		$image = generate_signature_panel_image($jsonData);

		if(!is_dir("files/contract-signatures/"))
			mkdir("files/contract-signatures/");

		$filename = "files/contract-signatures/img-";
		for ($i = 0; $i < 8; $i++) {
		    $filename .= dechex(mt_rand(0, 65535));
		}
		$filename .= ".png";

		$disbursement_id = $this->db->mres($_GET['disbursement_id']);
		$code = $this->db->mres($_GET['code']);
		
		$serial_array = explode("_", $code);
		$serial = $serial_array[1];
		$person = $serial_array[0];

		//$result = $this->db->query( "update disbursements SET b1_signature = '$filename' WHERE id = '$disbursement_id'", $con );
		$result = $this->db->query( "INSERT INTO contract_signatures(disbursement_id, person, serial, image) VALUES('$disbursement_id', '$person', '$serial', '$filename') ON DUPLICATE KEY UPDATE image = '$filename'");
		if(!$result)
			die("Failed - ".$this->db->error_message($con));

		if(!imagepng($image, $filename))
			die("Failed to write image at $filename");

		echo "/" . $filename;
	}
	

	function mpdfs($destination, $html, $take_default_styles = false, $page_layout = 'portrait', $mode = 'I', $options = array(),$lender_letter_page_count)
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
		
		$total_count = 0;
		foreach($html as $k => $h)
		{
			$mpdf->AddPage();
			$mpdf->setFooter('{PAGENO}/'.$lender_letter_page_count );
			//temporary fix to remove hide page footer
			if(strpos($h, 'setpagefooter value="off"') !== false)
			{
				$mpdf->setFooter('{PAGENO}/'.$lender_letter_page_count );
			}
			$mpdf->WriteHTML($h);
		}
		
		$mpdf->Output($destination , $mode);
		return $destination;
	}

	function getNumPagesPdf($filepath) 
	{
	    $fp = @fopen(preg_replace("/\[(.*?)\]/i", "", $filepath), "r");
	    $max = 0;
	    if (!$fp) {
	        return "Could not open file: $filepath";
	    } else {
	        while (!@feof($fp)) {
	            $line = @fgets($fp, 255);
	            if (preg_match('/\/Count [0-9]+/', $line, $matches)) {
	                preg_match('/[0-9]+/', $matches[0], $matches2);
	                if ($max < $matches2[0]) {
	                    $max = trim($matches2[0]);
	                    break;
	                }
	            }
	        }
	        @fclose($fp);
	    }

	    return $max;
	}

}
//End
