<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	demand_letter Module
	
*/
class demand_letter extends form
{
	function __construct()
	{
		parent::form('demand_letters');
		load_helper("loan");
		
		$this->context_menu['print_pdf'] = array('label' => 'Print', 'link' => 'pdf?file=demand_letter/print_pdf/{id}');

		if(get_option("lender_name") == 'VM Credit Pte Ltd') {
			$this->context_menu['print_1st_reminder_letter_pdf'] = array('label' => 'Print 1st reminder letter', 'link' => 'pdf?file=demand_letter/print_pdf/{id}/first_reminder');
			$this->context_menu['print_2nd_reminder_letter_pdf'] = array('label' => 'Print 2nd reminder letter', 'link' => 'pdf?file=demand_letter/print_pdf/{id}/second_reminder');
		}

		$this->context_menu['email_letter_pdf'] = array('label' => 'Email Letter', 'link' => 'demand_letter/email_letter_pdf/{id}');

		$this->context_menu['print_pdf_loan_amount'] = array('label' => 'Print(Loan Amount Only)', 'link' => 'pdf?file=demand_letter/print_pdf/{id}/loan_amount_only');

		/* $this->context_menu['print_pdf_surety'] = array('label' => 'Print for Surety', 'link' => 'pdf?file=demand_letter/print_pdf/{id}/english/surety');

		$this->context_menu['print_pdf_surety_loan_amount'] = array('label' => 'Print for Surety(Loan Amount Only)', 'link' => 'pdf?file=demand_letter/print_pdf/{id}/surety_loan_amount_only'); */

		$this->context_menu['print_pdf_chinese'] = array('label' => 'Print(Chinese)', 'link' => 'pdf?file=demand_letter/print_pdf/{id}/chinese');

		$this->context_menu['print_pdf_negotiate'] = array('label' => 'Print(Invitation to Negotiate)', 'link' => 'pdf?file=demand_letter/print_pdf/{id}/negotiate');
		
		if($this->access->get_permission("demand_letter_loan_amount_only", "add"))
		{
			$this->toolbar_buttons['report'] = array('label' => 'Print(Loan Amount Only)' , 'link' => 'pdf?file=demand_letter_loan_amount_only/add');
		}
		
		define('AJAX', false);
		
		$roles = session_get('role_label');
		if(strpos($roles, "admin") !== false || strpos($roles, "Clerk") !== false || session_get('username') == "root")
		{
			$this->bulk_action['assign_to'] = array(
				'label' => 'Assign To' ,
				'form' => array(
					'vt_user_id' => array(
						'type'=>'dropdown', 
						'dropdowndata'=>array('', 'vt_users', 'id', 'username', 'username'),
						'where' => "{role} LIKE '%admin%' OR {role} LIKE '%lawyer%'", 
						'buttons' => array(), 
						'module' => 'user', 
						'use_view'=>'true', 
					),
				)
			);
		}
/*
'application_id' => array(
										'type' => 'list' ,
										'data_set' => $this->account_numbers() ,
										'label' => 'Account No.',
									),
*/		
		$input_fields = array(
							array(
								array(
									'date' => array('type' => 'date'), 
									'application_id' => array(
										'type' => 'custom_html' ,
										// 'properties' => array('data-dataset' => htmlspecialchars($this->account_numbers_json(), ENT_QUOTES, 'UTF-8')) ,
										'label' => 'Account No.',
										'rules' => 'required', 
										// 'intable' => 'no',
										'content' => '<input type="text" name="account_number" id="account_number" value="" data-dataset="'.htmlspecialchars($this->account_numbers_json(), ENT_QUOTES, 'UTF-8').'" style="width: 100%;"> <input type="hidden" name="application_id" id="application_id" value="">', 
									),
								), 
								'Dues' => array(
									'principal' => array('label' => 'Cost Price'),
									'interest' => array('label' => 'Rates'),
									'late_fee', 
									'amount' => array('intable' => 'no', 'label' => 'Total'), 
								), 
								'Other Details' => array(
									'debt_collector_mobile_number' => array('label' => 'DC Mobile'), 
									'company' => array(
										'type' => 'list', 
										'data_set' => array('1' => 'Company'), 
										'intable' => "no", 
									), 
								)
							)
						);
		//print_r($input_fields[0]['Other Details']);
		if(get_option('demand_letter_address') != "automatic")
		{
			$input_fields[0]['Other Details']['borrower_address'] = array(
				'type' => 'list', 
				'data_set' => array('address1' => 'Mailing Address', 'address2' => 'Business Address', 'both' => 'Both'), 
				'rules'=>'required', 
			);
		}
		$this->set_input_fields($input_fields);
		
		$view_fields = array( 
							'creator' => array('class' => 'auto'), 
							'account_number' => array('class' => 'auto', 'label' => 'ACCOUNT', 'link' => 'application/detailed_view/{application_id}'), 
							'borrower' => array('label' => 'Customer', 'link' => 'borrower/detailed_view/{borrower_id}'), 
							'loan_amount' => array('class' => 'auto', 'type' => 'currency', 'label' => 'Invoice Total'), 
							);
		$this->set_view_fields($view_fields);
		
		$view_fields_a = array( 
							'image', 
							'mailing_address', 
							'agent', 
							);
		$this->set_view_fields_a($view_fields_a);
		
		$this->view_code = array(
								'select' => array(
												'dl.*',
												'borrower' => 'b.name', 
												'borrower_id' => 'b.id',
												'image' => 'b.image', 
												'mailing_address' => 'b.address1', 
												'account_number' => 'd.account_number',
												'loan_amount' => '(dl.principal+dl.interest+dl.late_fee)',
												'total' => 'dl.principal+dl.interest+dl.late_fee', 
												'vt_user_id' => 'ap.vt_user_id', 
												'assigned_to' => 'vu.username', 
												'agent' => 'ag.name', 
												'surety' => 's.name',
												//'creator' => "CONCAT(vu1.first_name, ' ', vu1.last_name)", 
												) ,
									
								'from' => "demand_letters dl",
								'master' => 'dl', 
								'join' => array(
									'applications ap ON dl.application_id=ap.id',
									'disbursements d ON ap.id=d.application_id',  
									'borrowers b ON ap.borrower_id = b.id', 
									'borrowers s ON s.id = ap.new_surety_id', 
									'vt_users vu ON dl.assigned_to = vu.id', 
									'agents ag ON ap.vt_user_id = ag.vt_user_id'
									//"vt_audit_log val ON dl.id = val.last_insert_id AND val.controller = 'demand_letter' AND val.method = 'add'", 
									//'vt_users vu1 ON val.user_id = vu1.id'
								), 
								'where' => "ap.deleted = 0"
							);
		if(session_get('username') != "superadmin" && session_get('username')) $this->enable_ro('vt_user_id');
	}
	
	function validate_input()
	{
		if($this->called_method == "edit" || $this->called_method == "add")
		{
			$demand_amount = round($this->get_input("amount"), 2);
			$application_id = $this->db->mres($this->get_input("application_id"));
			$loan_amount = $this->db->get_first("SELECT amount FROM disbursements WHERE application_id = '$application_id'");
			$loan_date = $this->db->get_first("SELECT date FROM disbursements WHERE application_id = '$application_id'");
			$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications WHERE id = '$application_id'");
			
			//(20016-03-30)Ryan:
			$total_repaid_amount = $this->db->get_first("SELECT SUM(principal+late_interest+interest+late_fee+acceptance_fee) FROM repayments WHERE application_id = '$application_id' AND book_id != (SELECT id FROM books WHERE name = 'Bad Debt Book') AND deleted = 0");
			$borrower_type_id = $this->db->get_first("SELECT borrower_type_id FROM borrowers WHERE id = '$borrower_id'");
			
			if(strtotime($loan_date) >= strtotime("2015-10-01") AND $demand_amount > ($loan_amount*2-$total_repaid_amount) && $borrower_type_id != '2')
			{
				// $this->validation_errors['amount'] = "Total amount(\$$demand_amount) cannot exceed twice the loan amount(\$$loan_amount)";
				$this->validation_errors['amount'] = "The total repayment exceeds 200% of the loan principal, of which \$$total_repaid_amount was already paid. Total Payable amount can only be $" . ($loan_amount*2-$total_repaid_amount) . ".";
				return false;
			}
			$loan_status = $this->db->get_first("SELECT status FROM disbursements WHERE application_id = '$application_id'");
			$bad_debt_loan_status = $this->db->get_first("SELECT status FROM repayments_bdr WHERE application_id = '$application_id'");
			if($loan_status == 1 || $bad_debt_loan_status==1 )
			{
				$this->validation_errors['amount'] = "Demand Letter can be added only for Active Loan.";
				return false;
			}
		}
		return $this->__call('validate_input');
	}

	function process_edit_form()
	{
		if (empty($this->rset['application_id'])) return;
		$form_name = isset($this->form_name) ? $this->form_name : 'default';
		$application_id = $this->db->mres($this->rset['application_id']);
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$application_id' ORDER BY id DESC LIMIT 1");
		$account_number = $account_number !== null && $account_number !== '' ? $account_number : '';
		$account_number_safe = htmlspecialchars($account_number, ENT_QUOTES, 'UTF-8');
		$application_id_safe = htmlspecialchars($application_id, ENT_QUOTES, 'UTF-8');
		$new_content = '<input type="text" name="account_number" id="account_number" value="'.$account_number_safe.'" data-dataset="'.htmlspecialchars($this->account_numbers_json(), ENT_QUOTES, 'UTF-8').'" style="width: 100%;"> <input type="hidden" name="application_id" id="application_id" value="'.$application_id_safe.'">';
		// Update linear list used by some code paths
		if (isset($this->_input_fields[$form_name]['application_id']['content'])) {
			$this->_input_fields[$form_name]['application_id']['content'] = $new_content;
		}
		// Update nested path (input_controls are built from this structure)
		if (isset($this->input_fields[$form_name]) && is_array($this->input_fields[$form_name])) {
			foreach ($this->input_fields[$form_name] as $page => $sections) {
				if (!is_array($sections)) continue;
				foreach ($sections as $section => $fields) {
					if (isset($fields['application_id']['content'])) {
						$this->input_fields[$form_name][$page][$section]['application_id']['content'] = $new_content;
						break 2;
					}
				}
			}
		}
		// Update the already-created input control so draw() outputs the new content
		if (isset($this->_input_controls['application_id'])) {
			$this->_input_controls['application_id']->set_property('content', $new_content);
		}
		// Fallback for view: pass to entry view so JS can set fields if control still empty
		$this->edit_form_account_number = $account_number_safe;
		$this->edit_form_application_id = $application_id_safe;
	}

	function process_view_data()
	{
		foreach($this->rset as &$row)
		{
			if($row['image']) $row['image'] = "<img src='".BASEURL."files/borrower_images/{$row['image']}' width='45'/>";
			else $row['image'] = "";
			
			if($row['type'] == "loan amount")
			{
				$row['borrower'] .= "(Loan amount only)";
				$creator_sql = "SELECT CONCAT(vu1.first_name, ' ', vu1.last_name) FROM vt_audit_log val LEFT JOIN vt_users vu1 ON val.user_id = vu1.id WHERE val.last_insert_id = '{$row['id']}' AND ((val.controller = 'demand_letter_loan_amount_only' AND val.method = 'add') || (val.controller = 'payment_due' AND val.method = 'demand_letter_loan_amount_only'))";
			}
			else
			{
				$creator_sql = "SELECT CONCAT(vu1.first_name, ' ', vu1.last_name) FROM vt_audit_log val LEFT JOIN vt_users vu1 ON val.user_id = vu1.id WHERE val.last_insert_id = '{$row['id']}' AND val.controller = 'demand_letter' AND val.method = 'add'";
			}
			// die( $creator_sql );
			$row['creator'] = $this->db->get_first($creator_sql);
			if (empty($row['creator']) && !empty($row['assigned_to']))
				$row['creator'] = $row['assigned_to'];
			if (empty($row['creator']) && !empty($row['agent']))
				$row['creator'] = $row['agent'];
			if($row['surety'])
				$row['borrower'] = "<span class='surety_symbol show_remarks' data-title='Surety: {$row['surety']}({$row['surety_uid']})'></span> ".$row['borrower'];
			
		}
		
		$this->__call('process_view_data');
	
	}
	
	function process_data_set()
	{
		if(get_option('demand_letter_address') == "automatic")
		{
			$this->data_set['borrower_address'] = "both";
		}
	}
	
	function do_after_insert($id)
	{
		if(get_option('enable_audit_log') == 1) Audit_info::add('last_insert_id' , $id);
		redirect(site_url("demand_letter/print_pdf/$id"));
	}
	
	function print_pdf($id, $mode = 'english', $for = 'borrower')
	{
		$sql = "SELECT date, type, application_id, principal, interest, late_fee, late_interest, other_permit_fee, borrower_address, debt_collector_mobile_number FROM demand_letters WHERE id = '$id'";
		$result = $this->db->get_first_row($sql) or die($sql);

		$data['type'] = $result['type'];
		$application_id = $result['application_id'];
		
		$date = $result['date'];
		$data['nice_date'] = date("j F Y", strtotime($date));
		$data['demand_letter_date'] = $data['nice_date'];
		
		if($result['debt_collector_mobile_number']) 
			$data['debt_collector_mobile_number'] = $result['debt_collector_mobile_number'];
		
		if(get_option('demand_letter_notice_period') == "seven")
			$demand_time = strtotime($date)+604800;
		else if(get_option('demand_letter_notice_period') == "three")
			$demand_time = strtotime($date)+259200;

		$data['sale_price'] = $this->db->get_first("SELECT SUM(amount) FROM payment_schedule WHERE application_id = '$application_id' AND skip=0 AND deleted=0");

		$data['demand_date'] = date("j F Y", $demand_time);
		#surety details
		$sql = "
			SELECT d.amount, d.date, s.name as surety_name, s.uid as surety_uid, s.address1 as surety_address, s.work_phone, s.home_phone, s.hand_phone, s.sms_phone, s.company, s.designation 
			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers s ON ap.new_surety_id = s.id
			WHERE ap.id = '{$result['application_id']}' AND ap.deleted = 0
		";
		$result1 = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result1) == 1)
		{
			$r = mysqli_fetch_assoc($result1);
			$data['disbursement_amount'] = $r['amount'];
			$data['disbursement_date'] = date("j F Y", strtotime($r['date']));
			$data['surety_name'] = $r['surety_name'];
			$data['surety_uid'] = $r['surety_uid'];
			$data['surety_address'] = $r['surety_address'];
			
			$surety_phones[] = $r['work_phone'];
			$surety_phones[] = $r['home_phone'];
			$surety_phones[] = $r['hand_phone'];
			$surety_phones[] = $r['sms_phone'];
			$data['surety_phones'] = implode(", ", array_filter($surety_phones));
		}
		#surety2 details 
		$sql2 = "
			SELECT d.amount as amount2, d.date as date2, s.name as surety_name2, s.uid as surety_uid2, s.address1 as surety_address2, s.work_phone as work_phone2, s.home_phone as home_phone2, s.hand_phone as hand_phone2, s.sms_phone as sms_phone2, s.company as company2, s.designation as designation2 
			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers s ON ap.surety2_id = s.id
			WHERE ap.id = '{$result['application_id']}' AND ap.deleted = 0
		";
		$result2 = $this->db->query($sql2) or die($sql2);
		if(mysqli_num_rows($result2) == 1)
		{
			$r2 = mysqli_fetch_assoc($result2);
			$data['disbursement_amount2'] = $r2['amount2'];
			$data['disbursement_date2'] = date("j F Y", strtotime($r2['date2']));
			$data['surety_name2'] = $r2['surety_name2'];
			$data['surety_uid2'] = $r2['surety_uid2'];
			$data['surety_address2'] = $r2['surety_address2'];
			
			$surety_phones[] = $r2['work_phone2'];
			$surety_phones[] = $r2['home_phone2'];
			$surety_phones[] = $r2['hand_phone2'];
			$surety_phones[] = $r2['sms_phone2'];
			$data['surety_phones'] = implode(", ", array_filter($surety_phones));
		}

		#surety3 details 
		$sql3 = "
			SELECT d.amount as amount3, d.date as date3, s.name as surety_name3, s.uid as surety_uid3, s.address1 as surety_address3, s.work_phone as work_phone3, s.home_phone as home_phone3, s.hand_phone as hand_phone3, s.sms_phone as sms_phone3, s.company as company3, s.designation as designation3 
			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers s ON ap.surety3_id = s.id
			WHERE ap.id = '{$result['application_id']}' AND ap.deleted = 0
		";
		$result3 = $this->db->query($sql3) or die($sql3);
		if(mysqli_num_rows($result3) == 1)
		{
			$r3 = mysqli_fetch_assoc($result3);
			$data['disbursement_amount3'] = $r3['amount3'];
			$data['disbursement_date3'] = date("j F Y", strtotime($r3['date3']));
			$data['surety_name3'] = $r3['surety_name3'];
			$data['surety_uid3'] = $r3['surety_uid3'];
			$data['surety_address3'] = $r3['surety_address3'];
			
			$surety_phones[] = $r3['work_phone3'];
			$surety_phones[] = $r3['home_phone3'];
			$surety_phones[] = $r3['hand_phone3'];
			$surety_phones[] = $r3['sms_phone3'];
			$data['surety_phones'] = implode(", ", array_filter($surety_phones));
		}

		#surety4 details 
		$sql4 = "
			SELECT d.amount as amount4, d.date as date4, s.name as surety_name4, s.uid as surety_uid4, s.address1 as surety_address4, s.work_phone as work_phone4, s.home_phone as home_phone4, s.hand_phone as hand_phone4, s.sms_phone as sms_phone4, s.company as company4, s.designation as designation4 
			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers s ON ap.surety4_id = s.id
			WHERE ap.id = '{$result['application_id']}' AND ap.deleted = 0
		";
		$result4 = $this->db->query($sql4) or die($sql4);
		if(mysqli_num_rows($result4) == 1)
		{
			$r4 = mysqli_fetch_assoc($result4);
			$data['disbursement_amount4'] = $r4['amount4'];
			$data['disbursement_date4'] = date("j F Y", strtotime($r4['date4']));
			$data['surety_name4'] = $r4['surety_name4'];
			$data['surety_uid4'] = $r4['surety_uid4'];
			$data['surety_address4'] = $r4['surety_address4'];
			
			$surety_phones[] = $r4['work_phone4'];
			$surety_phones[] = $r4['home_phone4'];
			$surety_phones[] = $r4['hand_phone4'];
			$surety_phones[] = $r4['sms_phone4'];
			$data['surety_phones'] = implode(", ", array_filter($surety_phones));
		}
		//die("SELECT amount FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE ap.id = '{$result['application_id']}'");
			
		$application_id = $result['application_id'];
		
		$data['os_principal'] = $result['principal'];
		$data['os_interest'] = $result['interest'];
		$data['os_late_fee'] = $result['late_fee'];
		$data['os_late_interest'] = $result['late_interest'];
		$data['os_other_permit_fee'] = $result['other_permit_fee'];
		// Outstanding amount = Cost Price + Rates + Late fee (demanded amount)
		$data['total_due'] = $data['os_principal'] + $data['os_interest'] + $data['os_late_fee'];
		// Invoice amount = Cost Price + Rates only (without late fee)
		$data['invoice_amount'] = $data['os_principal'] + $data['os_interest'];
		// When demand letter was created from collect money (no principal/interest/late_fee stored), use due amount as of demand letter date
		if (($data['total_due'] <= 0 || $data['invoice_amount'] <= 0) && $application_id) {
			$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id' ORDER BY id DESC LIMIT 1");
			if ($disbursement_id) {
				$due = calculate_due($disbursement_id, $date);
				$due_total = round(floatval($due['principal']) + floatval($due['interest']) + floatval($due['late_interest']) + floatval($due['late_fee']), 2);
				$due_invoice = round(floatval($due['principal']) + floatval($due['interest']), 2);
				if ($due_total > 0) {
					$data['total_due'] = $due_total;
					$data['invoice_amount'] = $due_invoice > 0 ? $due_invoice : $due_total;
				}
			}
		}
		if(!get_option("hide_demand_letter_outstanding_breakdown"))
		{
			$outstanding_breakup = array();
			if($data['os_principal'] > 0) $outstanding_breakup[] = "Cost Price: \${$data['os_principal']}";
			if($data['os_interest'] > 0) $outstanding_breakup[] = "Rates: \${$data['os_interest']}";
			if($data['os_late_fee'] > 0) $outstanding_breakup[] = "Late Fee: \${$data['os_late_fee']}";
			$data['outstanding_breakup'] = implode(", ", $outstanding_breakup);
		}
		// Total amount paid to date (from repayments, excluding Bad Debt Book) for use in PDF
		$paid_amount = $this->db->get_first("SELECT SUM(principal+late_interest+interest+late_fee+acceptance_fee) FROM repayments WHERE application_id = '$application_id' AND book_id != (SELECT id FROM books WHERE name = 'Bad Debt Book') AND deleted = 0");
		$data['paid_amount'] = ($paid_amount !== null && $paid_amount !== '') ? floatval($paid_amount) : 0;
		
		$borrower_address_flag = $result['borrower_address'];
		$address_field = $result['borrower_address'] != "both" ? $result['borrower_address']." as address" : "address1, address2";
		
		$sql = "SELECT * from `options` WHERE name IN ('lender_name', 'registration_number', 'license_number', 'address1', 'service_phone', 'fax')";
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data[$r['name']] = $r['value'];
			}
		}
		$data['bank_account'] = get_option('bank_account_number') ? get_option('bank_account_number') : '';
		$user_row = $this->db->get_first_row("SELECT u.username, u.mobile FROM applications ap LEFT JOIN vt_users u ON ap.vt_user_id = u.id WHERE ap.id = '$application_id'");
		$data['agent_name'] = ($user_row && !empty($user_row['username'])) ? $user_row['username'] : $data['lender_name'];
		$data['agent_phone'] = ($user_row && !empty($user_row['mobile'])) ? $user_row['mobile'] : (isset($data['debt_collector_mobile_number']) ? $data['debt_collector_mobile_number'] : $data['service_phone']);
		$item_row = $this->db->get_first_row("SELECT model_name, model_name2, model_name3, model_desc, model_desc2 FROM applications WHERE id = '$application_id'");
		$data['item_purchased_names'] = '';
		$data['item_purchased_desc'] = '';
		if($item_row) {
			$item_parts = array_filter(array($item_row['model_name'], $item_row['model_name2'], $item_row['model_name3']));
			$data['item_purchased_names'] = implode(' / ', $item_parts);
			$desc_parts = array_filter(array($item_row['model_desc'], $item_row['model_desc2']));
			$data['item_purchased_desc'] = implode(' / ', $desc_parts);
		}
		
		$sql = "SELECT d.account_number, d.id as disbursement_id, b.name as borrower_name, b.uid, b.work_phone, b.home_phone, b.hand_phone, b.sms_phone, b.company, b.designation, $address_field FROM applications ap LEFT JOIN disbursements d ON ap.id = d.application_id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ap.id = '$application_id' AND ap.deleted = 0";
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) == 1)
		{
			$r = mysqli_fetch_assoc($result);

			//get historical address
			$dcd = get_disbursement_contact_details($r['disbursement_id']);
			
			$data['account_number'] = $r['account_number'];
		
			$data['borrower_name'] = $r['borrower_name'];
			$data['borrower_uid'] = $r['uid'];
			$data['designation'] = $r['designation'];
			$data['company'] = $r['company'];
			
			$borrower_phones[] = $r['work_phone'];
			$borrower_phones[] = $r['home_phone'];
			$borrower_phones[] = $r['hand_phone'];
			$borrower_phones[] = $r['sms_phone'];
			$data['borrower_phones'] = implode(", ", array_filter($borrower_phones));
			
			if($borrower_address_flag == "address2")
			{
				$r['address'] = $dcd['b1']['address2'] ? $dcd['b1']['address2'] : $r['address'];
				$data['borrower_address'] = $r['designation'].", ".$r['company']."<br />".$r['address'];
			}
			else if($borrower_address_flag == "address1")
			{
				$r['address'] = $dcd['b1']['address1'] ? $dcd['b1']['address1'] : $r['address'];
				$data['borrower_address'] = $r['address'];
			}
			else
			{
				if($r['designation']) $r['designation'] .= ", ";
				if($r['company']) $r['company'] .= ", ";

				$r['address1'] = $dcd['b1']['address1'] ? $dcd['b1']['address1'] : $r['address1'];
				$r['address2'] = $dcd['b1']['address2'] ? $dcd['b1']['address2'] : $r['address2'];
				
				if($r['address1']) $data['borrower_address'][] = "Mailing Address: ".$r['address1'];
				if($r['address2']) $data['borrower_address'][] = "Business Address: ".$r['designation'].$r['company'].$r['address2'];
				
				$data['borrower_address'] = implode("<br />", $data['borrower_address']);
			}
			$data['uid'] = $r['uid'];
			
			$this->load->helper("letter_head");
			if(get_option("show_branch_selection")){
				$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE id = '".$r['disbursement_id']."'");
				$data['letter_head'] = letter_head_branch($branch_id);
				$data['address1']=$this->db->get_first("SELECT address FROM branch WHERE id = '".$branch_id."'");
			}else{
				$data['letter_head'] = letter_head();
			}
			
			if($mode == "english")
			{
				$demand_letter_content = get_option('demand_letter_content');
				if($demand_letter_content)
				{
					$search = array('{disbursement_amount}', '{disbursement_date}', '{surety_name}', '{surety_uid}', '{surety_address}', '{surety_phones}', '{os_principal}', '{os_interest}', '{os_late_fee}', '{os_late_interest}', '{os_other_permit_fee}', '{total_due}', '{lender_name}', '{registration_number}', '{license_number}', '{address1}', '{service_phone}', '{fax}', '{account_number}', '{borrower_name}', '{designation}', '{company}', '{borrower_phones}', '{borrower_address}', '{uid}', '{demand_letter_date}', '{borrower_uid}', '{surety_uid}', "\n");
					$replace = array($data['disbursement_amount'], $data['disbursement_date'], $data['surety_name'], $data['surety_uid'], $data['surety_address'], $data['surety_phones'], $data['os_principal'], $data['os_interest'], $data['os_late_fee'], $data['os_late_interest'], $data['os_other_permit_fee'], $data['total_due'], $data['lender_name'], $data['registration_number'], $data['license_number'], $data['address1'], $data['service_phone'], $data['fax'], $data['account_number'], $data['borrower_name'], $data['designation'], $data['company'], $data['borrower_phones'], $data['borrower_address'], $data['uid'], $data['demand_letter_date'], $data['borrower_uid'], $data['surety_uid'], '<br />');
					$data['demand_letter_content'] = "<p>".str_replace($search, $replace, $demand_letter_content)."</p>";
					//die($data['demand_letter_content']);
				}
			}
			else if($mode == "negotiate")
			{
				$demand_letter_content = get_option('demand_letter_negotiate_content');
				if($demand_letter_content)
				{
					$search = array('{disbursement_amount}', '{disbursement_date}', '{surety_name}', '{surety_uid}', '{surety_address}', '{surety_phones}', '{os_principal}', '{os_interest}', '{os_late_fee}', '{os_late_interest}', '{os_other_permit_fee}', '{total_due}', '{lender_name}', '{registration_number}', '{license_number}', '{address1}', '{service_phone}', '{fax}', '{account_number}', '{borrower_name}', '{designation}', '{company}', '{borrower_phones}', '{borrower_address}', '{uid}', '{demand_letter_date}', '{borrower_uid}', '{surety_uid}', "\n");
					$replace = array($data['disbursement_amount'], $data['disbursement_date'], $data['surety_name'], $data['surety_uid'], $data['surety_address'], $data['surety_phones'], $data['os_principal'], $data['os_interest'], $data['os_late_fee'], $data['os_late_interest'], $data['os_other_permit_fee'], $data['total_due'], $data['lender_name'], $data['registration_number'], $data['license_number'], $data['address1'], $data['service_phone'], $data['fax'], $data['account_number'], $data['borrower_name'], $data['designation'], $data['company'], $data['borrower_phones'], $data['borrower_address'], $data['uid'], $data['demand_letter_date'], $data['borrower_uid'], $data['surety_uid'], '<br />');
					$data['demand_letter_content'] = "<p>".str_replace($search, $replace, $demand_letter_content)."</p>";
					//die($data['demand_letter_content']);
				}
			}
			else if($mode == "first_reminder")
			{
				$data['letter_head'] = reminder_letter_head();
				$first_reminder_letter_content = get_option('1st_reminder_letter_content');
				if($first_reminder_letter_content)
				{
					$search = array('{disbursement_amount}', '{disbursement_date}', '{surety_name}', '{surety_uid}', '{surety_address}', '{surety_phones}', '{os_principal}', '{os_interest}', '{os_late_fee}', '{os_late_interest}', '{os_other_permit_fee}', '{total_due}', '{lender_name}', '{registration_number}', '{license_number}', '{address1}', '{service_phone}', '{fax}', '{account_number}', '{borrower_name}', '{designation}', '{company}', '{borrower_phones}', '{borrower_address}', '{uid}', '{demand_letter_date}', '{borrower_uid}', '{surety_uid}', "\n");
					$replace = array($data['disbursement_amount'], $data['disbursement_date'], $data['surety_name'], $data['surety_uid'], $data['surety_address'], $data['surety_phones'], $data['os_principal'], $data['os_interest'], $data['os_late_fee'], $data['os_late_interest'], $data['os_other_permit_fee'], $data['total_due'], $data['lender_name'], $data['registration_number'], $data['license_number'], $data['address1'], $data['service_phone'], $data['fax'], $data['account_number'], $data['borrower_name'], $data['designation'], $data['company'], $data['borrower_phones'], $data['borrower_address'], $data['uid'], $data['demand_letter_date'], $data['borrower_uid'], $data['surety_uid'], '<br />');
					$data['first_reminder_letter_content'] = "<p>".str_replace($search, $replace, $first_reminder_letter_content)."</p>";
					//die($data['first_reminder_letter_content']);
				}
			}
			else if($mode == "second_reminder")
			{
				$data['letter_head'] = reminder_letter_head();
				$second_reminder_letter_content = get_option('2nd_reminder_letter_content');
				if($second_reminder_letter_content)
				{
					$search = array('{disbursement_amount}', '{disbursement_date}', '{surety_name}', '{surety_uid}', '{surety_address}', '{surety_phones}', '{os_principal}', '{os_interest}', '{os_late_fee}', '{os_late_interest}', '{os_other_permit_fee}', '{total_due}', '{lender_name}', '{registration_number}', '{license_number}', '{address1}', '{service_phone}', '{fax}', '{account_number}', '{borrower_name}', '{designation}', '{company}', '{borrower_phones}', '{borrower_address}', '{uid}', '{demand_letter_date}', '{borrower_uid}', '{surety_uid}', "\n");
					$replace = array($data['disbursement_amount'], $data['disbursement_date'], $data['surety_name'], $data['surety_uid'], $data['surety_address'], $data['surety_phones'], $data['os_principal'], $data['os_interest'], $data['os_late_fee'], $data['os_late_interest'], $data['os_other_permit_fee'], $data['total_due'], $data['lender_name'], $data['registration_number'], $data['license_number'], $data['address1'], $data['service_phone'], $data['fax'], $data['account_number'], $data['borrower_name'], $data['designation'], $data['company'], $data['borrower_phones'], $data['borrower_address'], $data['uid'], $data['demand_letter_date'], $data['borrower_uid'], $data['surety_uid'], '<br />');
					$data['second_reminder_letter_content'] = "<p>".str_replace($search, $replace, $second_reminder_letter_content)."</p>";
					//die($data['second_reminder_letter_content']);
				}
			}
			
			
			
			
			
			if(get_option('registration_number') == "RM123272011A" || get_option('registration_number') == "53176319J" || get_option('demand_letter_notice_period') == "immediately") //JLC and MMC...
			{
				$data['due_time'] = "immediately";
				$data['demand_time'] = "immediately";
			}
			else if(get_option('demand_letter_notice_period') == "seven")
			{
				$data['due_time'] = "within <strong>Seven (7)</strong> Days from the date hereof.";
				$data['demand_time'] = "within the next <strong>seven(7)</strong> days i.e. <strong>{$data['demand_date']}</strong>";
			}
			else if(get_option('demand_letter_notice_period') == "three")
			{
				$data['due_time'] = "within <strong>Three (3)</strong> Days from the date hereof.";
				$data['demand_time'] = "within the next <strong>three(3)</strong> days i.e. <strong>{$data['demand_date']}</strong>";
			}
		
			if($mode == "chinese")
			{
				$html = $this->load->view("pdf/demand_letter_chinese", $data, true);
				die($html);
			}
			else if($mode == "negotiate")
			{
				$html = $this->load->view("pdf/demand_letter_negotiate", $data, true);
			}
			else if($mode == "loan_amount_only")
			{
				$html = $this->load->view("pdf/demand_letter_loan_amount", $data, true);
			}
			else if($mode == "surety_loan_amount_only")
			{
				$html = $this->load->view("pdf/demand_letter_loan_amount_surety", $data, true);
			}
			else if($mode == "first_reminder") {
				$html = $this->load->view("pdf/first_reminder_letter", $data, true);
			}
			else if($mode == "second_reminder") {
				$html = $this->load->view("pdf/second_reminder_letter", $data, true);
			}
			else
			{
				if($for == "borrower")
					$html = $this->load->view("pdf/demand_letter", $data, true);
				else if($for == "surety")
					$html = $this->load->view("pdf/demand_letter_surety", $data, true);
			}
			
			
			$destination = "files/demand_letters/".md5($date.rand().$data['account_number']).".pdf";
			//die($html);
			$this->mpdf($destination, $html, 'I');
		}
	}


	function email_letter_pdf($id, $mode = 'english', $for = 'borrower')
	{

		$sql = "SELECT date, type, application_id, principal, interest, late_fee, late_interest, other_permit_fee, borrower_address, debt_collector_mobile_number FROM demand_letters WHERE id = '$id'";
		$result = $this->db->get_first_row($sql) or die($sql);

		$data['type'] = $result['type'];
		$application_id = $result['application_id'];
		
		$date = $result['date'];
		$data['nice_date'] = date("j F Y", strtotime($date));
		$data['demand_letter_date'] = $data['nice_date'];
		
		if($result['debt_collector_mobile_number']) 
			$data['debt_collector_mobile_number'] = $result['debt_collector_mobile_number'];
		
		if(get_option('demand_letter_notice_period') == "seven")
			$demand_time = strtotime($date)+604800;
		else if(get_option('demand_letter_notice_period') == "three")
			$demand_time = strtotime($date)+259200;

		$data['sale_price'] = $this->db->get_first("SELECT SUM(amount) FROM payment_schedule WHERE application_id = '$application_id' AND skip=0 AND deleted=0");

		$data['demand_date'] = date("j F Y", $demand_time);
		#surety details
		$sql = "
			SELECT d.amount, d.date, s.name as surety_name, s.uid as surety_uid, s.address1 as surety_address, s.work_phone, s.home_phone, s.hand_phone, s.sms_phone, s.company, s.designation 
			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers s ON ap.new_surety_id = s.id
			WHERE ap.id = '{$result['application_id']}' AND ap.deleted = 0
		";
		$result1 = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result1) == 1)
		{
			$r = mysqli_fetch_assoc($result1);
			$data['disbursement_amount'] = $r['amount'];
			$data['disbursement_date'] = date("j F Y", strtotime($r['date']));
			$data['surety_name'] = $r['surety_name'];
			$data['surety_uid'] = $r['surety_uid'];
			$data['surety_address'] = $r['surety_address'];
			
			$surety_phones[] = $r['work_phone'];
			$surety_phones[] = $r['home_phone'];
			$surety_phones[] = $r['hand_phone'];
			$surety_phones[] = $r['sms_phone'];
			$data['surety_phones'] = implode(", ", array_filter($surety_phones));
		}
		#surety2 details 
		$sql2 = "
			SELECT d.amount as amount2, d.date as date2, s.name as surety_name2, s.uid as surety_uid2, s.address1 as surety_address2, s.work_phone as work_phone2, s.home_phone as home_phone2, s.hand_phone as hand_phone2, s.sms_phone as sms_phone2, s.company as company2, s.designation as designation2 
			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers s ON ap.surety2_id = s.id
			WHERE ap.id = '{$result['application_id']}' AND ap.deleted = 0
		";
		$result2 = $this->db->query($sql2) or die($sql2);
		if(mysqli_num_rows($result2) == 1)
		{
			$r2 = mysqli_fetch_assoc($result2);
			$data['disbursement_amount2'] = $r2['amount2'];
			$data['disbursement_date2'] = date("j F Y", strtotime($r2['date2']));
			$data['surety_name2'] = $r2['surety_name2'];
			$data['surety_uid2'] = $r2['surety_uid2'];
			$data['surety_address2'] = $r2['surety_address2'];
			
			$surety_phones[] = $r2['work_phone2'];
			$surety_phones[] = $r2['home_phone2'];
			$surety_phones[] = $r2['hand_phone2'];
			$surety_phones[] = $r2['sms_phone2'];
			$data['surety_phones'] = implode(", ", array_filter($surety_phones));
		}

		#surety3 details 
		$sql3 = "
			SELECT d.amount as amount3, d.date as date3, s.name as surety_name3, s.uid as surety_uid3, s.address1 as surety_address3, s.work_phone as work_phone3, s.home_phone as home_phone3, s.hand_phone as hand_phone3, s.sms_phone as sms_phone3, s.company as company3, s.designation as designation3 
			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers s ON ap.surety3_id = s.id
			WHERE ap.id = '{$result['application_id']}' AND ap.deleted = 0
		";
		$result3 = $this->db->query($sql3) or die($sql3);
		if(mysqli_num_rows($result3) == 1)
		{
			$r3 = mysqli_fetch_assoc($result3);
			$data['disbursement_amount3'] = $r3['amount3'];
			$data['disbursement_date3'] = date("j F Y", strtotime($r3['date3']));
			$data['surety_name3'] = $r3['surety_name3'];
			$data['surety_uid3'] = $r3['surety_uid3'];
			$data['surety_address3'] = $r3['surety_address3'];
			
			$surety_phones[] = $r3['work_phone3'];
			$surety_phones[] = $r3['home_phone3'];
			$surety_phones[] = $r3['hand_phone3'];
			$surety_phones[] = $r3['sms_phone3'];
			$data['surety_phones'] = implode(", ", array_filter($surety_phones));
		}

		#surety4 details 
		$sql4 = "
			SELECT d.amount as amount4, d.date as date4, s.name as surety_name4, s.uid as surety_uid4, s.address1 as surety_address4, s.work_phone as work_phone4, s.home_phone as home_phone4, s.hand_phone as hand_phone4, s.sms_phone as sms_phone4, s.company as company4, s.designation as designation4 
			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers s ON ap.surety4_id = s.id
			WHERE ap.id = '{$result['application_id']}' AND ap.deleted = 0
		";
		$result4 = $this->db->query($sql4) or die($sql4);
		if(mysqli_num_rows($result4) == 1)
		{
			$r4 = mysqli_fetch_assoc($result4);
			$data['disbursement_amount4'] = $r4['amount4'];
			$data['disbursement_date4'] = date("j F Y", strtotime($r4['date4']));
			$data['surety_name4'] = $r4['surety_name4'];
			$data['surety_uid4'] = $r4['surety_uid4'];
			$data['surety_address4'] = $r4['surety_address4'];
			
			$surety_phones[] = $r4['work_phone4'];
			$surety_phones[] = $r4['home_phone4'];
			$surety_phones[] = $r4['hand_phone4'];
			$surety_phones[] = $r4['sms_phone4'];
			$data['surety_phones'] = implode(", ", array_filter($surety_phones));
		}
		//die("SELECT amount FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE ap.id = '{$result['application_id']}'");
			
		$application_id = $result['application_id'];
		
		$data['os_principal'] = $result['principal'];
		$data['os_interest'] = $result['interest'];
		$data['os_late_fee'] = $result['late_fee'];
		$data['os_late_interest'] = $result['late_interest'];
		$data['os_other_permit_fee'] = $result['other_permit_fee'];
		// Outstanding amount = Cost Price + Rates + Late fee (demanded amount)
		$data['total_due'] = $data['os_principal'] + $data['os_interest'] + $data['os_late_fee'];
		// Invoice amount = Cost Price + Rates only (without late fee)
		$data['invoice_amount'] = $data['os_principal'] + $data['os_interest'];
		// When demand letter was created from collect money (no principal/interest/late_fee stored), use due amount as of demand letter date
		if (($data['total_due'] <= 0 || $data['invoice_amount'] <= 0) && $application_id) {
			$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id' ORDER BY id DESC LIMIT 1");
			if ($disbursement_id) {
				$due = calculate_due($disbursement_id, $date);
				$due_total = round(floatval($due['principal']) + floatval($due['interest']) + floatval($due['late_interest']) + floatval($due['late_fee']), 2);
				$due_invoice = round(floatval($due['principal']) + floatval($due['interest']), 2);
				if ($due_total > 0) {
					$data['total_due'] = $due_total;
					$data['invoice_amount'] = $due_invoice > 0 ? $due_invoice : $due_total;
				}
			}
		}
		if(!get_option("hide_demand_letter_outstanding_breakdown"))
		{
			$outstanding_breakup = array();
			if($data['os_principal'] > 0) $outstanding_breakup[] = "Cost Price: \${$data['os_principal']}";
			if($data['os_interest'] > 0) $outstanding_breakup[] = "Rates: \${$data['os_interest']}";
			if($data['os_late_fee'] > 0) $outstanding_breakup[] = "Late Fee: \${$data['os_late_fee']}";
			$data['outstanding_breakup'] = implode(", ", $outstanding_breakup);
		}
		$paid_amount_2 = $this->db->get_first("SELECT SUM(principal+late_interest+interest+late_fee+acceptance_fee) FROM repayments WHERE application_id = '$application_id' AND book_id != (SELECT id FROM books WHERE name = 'Bad Debt Book') AND deleted = 0");
		$data['paid_amount'] = ($paid_amount_2 !== null && $paid_amount_2 !== '') ? floatval($paid_amount_2) : 0;
		$data['bank_account'] = get_option('bank_account_number') ? get_option('bank_account_number') : '';
		$agent_row = $this->db->get_first_row("SELECT ag.name as agent_name FROM applications ap LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id WHERE ap.id = '$application_id'");
		$data['agent_name'] = ($agent_row && !empty($agent_row['agent_name'])) ? $agent_row['agent_name'] : get_option('lender_name', '');
		$data['agent_phone'] = $this->db->get_first("SELECT ag.hand_phone FROM applications ap LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id WHERE ap.id = '$application_id'");
		if(!$data['agent_phone']) $data['agent_phone'] = isset($data['debt_collector_mobile_number']) ? $data['debt_collector_mobile_number'] : (isset($data['service_phone']) ? $data['service_phone'] : '');
		$item_row = $this->db->get_first_row("SELECT model_name, model_name2, model_name3, model_desc, model_desc2 FROM applications WHERE id = '$application_id'");
		$data['item_purchased_names'] = '';
		$data['item_purchased_desc'] = '';
		if($item_row) {
			$item_parts = array_filter(array($item_row['model_name'], $item_row['model_name2'], $item_row['model_name3']));
			$data['item_purchased_names'] = implode(' / ', $item_parts);
			$desc_parts = array_filter(array($item_row['model_desc'], $item_row['model_desc2']));
			$data['item_purchased_desc'] = implode(' / ', $desc_parts);
		}
		
		$borrower_address_flag = $result['borrower_address'];
		$address_field = $result['borrower_address'] != "both" ? $result['borrower_address']." as address" : "address1, address2";
		
		$sql = "SELECT * from `options` WHERE name IN ('lender_name', 'registration_number', 'license_number', 'address1', 'service_phone', 'fax')";
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data[$r['name']] = $r['value'];
			}
		}
		
		$sql = "SELECT d.account_number, d.id as disbursement_id, b.name as borrower_name, b.email as borrower_email, b.uid, b.work_phone, b.home_phone, b.hand_phone, b.sms_phone, b.company, b.designation, $address_field FROM applications ap LEFT JOIN disbursements d ON ap.id = d.application_id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ap.id = '$application_id' AND ap.deleted = 0";
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) == 1)
		{
			$r = mysqli_fetch_assoc($result);
			$lender_name = $r['borrower_name'];
			$account_number = $r['account_number'];
			$borrower_email = $r['borrower_email'];

			//get historical address
			$dcd = get_disbursement_contact_details($r['disbursement_id']);
			
			$data['account_number'] = $r['account_number'];
		
			$data['borrower_name'] = $r['borrower_name'];
			$data['borrower_uid'] = $r['uid'];
			$data['designation'] = $r['designation'];
			$data['company'] = $r['company'];
			
			$borrower_phones[] = $r['work_phone'];
			$borrower_phones[] = $r['home_phone'];
			$borrower_phones[] = $r['hand_phone'];
			$borrower_phones[] = $r['sms_phone'];
			$data['borrower_phones'] = implode(", ", array_filter($borrower_phones));
			
			if($borrower_address_flag == "address2")
			{
				$r['address'] = $dcd['b1']['address2'] ? $dcd['b1']['address2'] : $r['address'];
				$data['borrower_address'] = $r['designation'].", ".$r['company']."<br />".$r['address'];
			}
			else if($borrower_address_flag == "address1")
			{
				$r['address'] = $dcd['b1']['address1'] ? $dcd['b1']['address1'] : $r['address'];
				$data['borrower_address'] = $r['address'];
			}
			else
			{
				if($r['designation']) $r['designation'] .= ", ";
				if($r['company']) $r['company'] .= ", ";

				$r['address1'] = $dcd['b1']['address1'] ? $dcd['b1']['address1'] : $r['address1'];
				$r['address2'] = $dcd['b1']['address2'] ? $dcd['b1']['address2'] : $r['address2'];
				
				if($r['address1']) $data['borrower_address'][] = "Mailing Address: ".$r['address1'];
				if($r['address2']) $data['borrower_address'][] = "Business Address: ".$r['designation'].$r['company'].$r['address2'];
				
				$data['borrower_address'] = implode("<br />", $data['borrower_address']);
			}
			$data['uid'] = $r['uid'];
			
			$this->load->helper("letter_head");
			
			if(get_option("show_branch_selection")){
				$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE id = '".$r['disbursement_id']."'");
				$data['letter_head'] = letter_head_branch($branch_id);
				$data['address1']=$this->db->get_first("SELECT address FROM branch WHERE id = '".$branch_id."'");
			}else{
				$data['letter_head'] = letter_head();
			}
			
			if($mode == "english")
			{
				$demand_letter_content = get_option('demand_letter_content');
				if($demand_letter_content)
				{
					$search = array('{disbursement_amount}', '{disbursement_date}', '{surety_name}', '{surety_uid}', '{surety_address}', '{surety_phones}', '{os_principal}', '{os_interest}', '{os_late_fee}', '{os_late_interest}', '{os_other_permit_fee}', '{total_due}', '{lender_name}', '{registration_number}', '{license_number}', '{address1}', '{service_phone}', '{fax}', '{account_number}', '{borrower_name}', '{designation}', '{company}', '{borrower_phones}', '{borrower_address}', '{uid}', '{demand_letter_date}', '{borrower_uid}', '{surety_uid}', "\n");
					$replace = array($data['disbursement_amount'], $data['disbursement_date'], $data['surety_name'], $data['surety_uid'], $data['surety_address'], $data['surety_phones'], $data['os_principal'], $data['os_interest'], $data['os_late_fee'], $data['os_late_interest'], $data['os_other_permit_fee'], $data['total_due'], $data['lender_name'], $data['registration_number'], $data['license_number'], $data['address1'], $data['service_phone'], $data['fax'], $data['account_number'], $data['borrower_name'], $data['designation'], $data['company'], $data['borrower_phones'], $data['borrower_address'], $data['uid'], $data['demand_letter_date'], $data['borrower_uid'], $data['surety_uid'], '<br />');
					$data['demand_letter_content'] = "<p>".str_replace($search, $replace, $demand_letter_content)."</p>";
					//die($data['demand_letter_content']);
				}
			}
			else if($mode == "negotiate")
			{
				$demand_letter_content = get_option('demand_letter_negotiate_content');
				if($demand_letter_content)
				{
					$search = array('{disbursement_amount}', '{disbursement_date}', '{surety_name}', '{surety_uid}', '{surety_address}', '{surety_phones}', '{os_principal}', '{os_interest}', '{os_late_fee}', '{os_late_interest}', '{os_other_permit_fee}', '{total_due}', '{lender_name}', '{registration_number}', '{license_number}', '{address1}', '{service_phone}', '{fax}', '{account_number}', '{borrower_name}', '{designation}', '{company}', '{borrower_phones}', '{borrower_address}', '{uid}', '{demand_letter_date}', '{borrower_uid}', '{surety_uid}', "\n");
					$replace = array($data['disbursement_amount'], $data['disbursement_date'], $data['surety_name'], $data['surety_uid'], $data['surety_address'], $data['surety_phones'], $data['os_principal'], $data['os_interest'], $data['os_late_fee'], $data['os_late_interest'], $data['os_other_permit_fee'], $data['total_due'], $data['lender_name'], $data['registration_number'], $data['license_number'], $data['address1'], $data['service_phone'], $data['fax'], $data['account_number'], $data['borrower_name'], $data['designation'], $data['company'], $data['borrower_phones'], $data['borrower_address'], $data['uid'], $data['demand_letter_date'], $data['borrower_uid'], $data['surety_uid'], '<br />');
					$data['demand_letter_content'] = "<p>".str_replace($search, $replace, $demand_letter_content)."</p>";
					//die($data['demand_letter_content']);
				}
			}
			
			
			if(get_option('registration_number') == "RM123272011A" || get_option('registration_number') == "53176319J" || get_option('demand_letter_notice_period') == "immediately") //JLC and MMC...
			{
				$data['due_time'] = "immediately";
				$data['demand_time'] = "immediately";
			}
			else if(get_option('demand_letter_notice_period') == "seven")
			{
				$data['due_time'] = "within <strong>Seven (7)</strong> Days from the date hereof.";
				$data['demand_time'] = "within the next <strong>seven(7)</strong> days i.e. <strong>{$data['demand_date']}</strong>";
			}
			else if(get_option('demand_letter_notice_period') == "three")
			{
				$data['due_time'] = "within <strong>Three (3)</strong> Days from the date hereof.";
				$data['demand_time'] = "within the next <strong>three(3)</strong> days i.e. <strong>{$data['demand_date']}</strong>";
			}
		
			if($mode == "chinese")
			{
				$html = $this->load->view("pdf/demand_letter_chinese", $data, true);
				die($html);
			}
			else if($mode == "negotiate")
			{
				$html = $this->load->view("pdf/demand_letter_negotiate", $data, true);
			}
			else if($mode == "loan_amount_only")
			{
				$html = $this->load->view("pdf/demand_letter_loan_amount", $data, true);
			}
			else if($mode == "surety_loan_amount_only")
			{
				$html = $this->load->view("pdf/demand_letter_loan_amount_surety", $data, true);
			}
			else
			{
				if($for == "borrower")
					$html = $this->load->view("pdf/demand_letter_email", $data, true);
				else if($for == "surety")
					$html = $this->load->view("pdf/demand_letter_surety", $data, true);
			}

			//$destination = "files/demand_letters/".md5($date.rand().$data['account_number']).".pdf";
			if(!is_dir("files/demand_letters/"))
				mkdir("files/demand_letters");
			if(!is_writable("files/demand_letters/"))
				die("files/demand_letters not writable");

			$destination = "files/demand_letters/{$id}.pdf";
			chmod($destination, 0755);
			$this->mpdf($destination, $html, 'F');
			if(!file_exists($destination)) die("$destination does not exist");

			$email_subject = "Demand Letter of $lender_name: with the account number $account_number";
			$email_message = "Demand Letter is attached.";
			$email_to = $borrower_email;

			$email_profile_id = get_option('default_email_profile', "1");
			$result = $this->db->query("SELECT ep.* , ss.host , ss.port , ss.encryption , ss.require_auth , ss.name as smtp_name FROM vt_email_profiles ep LEFT JOIN vt_smtp_servers ss ON ep.smtp_server_id = ss.id WHERE ep.id = '$email_profile_id'");
			if( !$result )
			{
				flash_message('error', 'Database query error: ' . $this->db->error_message());
				flash_message('info', 'Query was: ' . $this->db->error_query());
			}
			$k = mysqli_fetch_assoc($result);
			//echo $k['username'];
			$this->load->helper("email2");
			
			$params = array(
				'subject' => $email_subject ,
				'message' => $email_message ,
				'recipient' => $email_to ,
				'smtp_name' => $k['smtp_name'] ,
				'from_name' => $k['require_auth'] , 
				'email_from' => $k['replyto_address'] ,
				
				'smtp_details' => array(
					'require_auth' => $k['require_auth'] , 
					'encryption' => $k['encryption'] ,
					'host' => $k['host'] ,
					'port' => $k['port'] ,
					'username' => $k['username'] ,
					'password' => $k['password'] ,
				) ,
				'attachments' => array(array('path' => $destination, 'name' => 'Demand_Letter.pdf'))
			);
			// echo '<pre>', print_r($params, true), '</pre>';

			//send the emails now
			ob_start();
			$return = Email2::send($params);
			$error = ob_get_clean();
			
			if(count($return))
			{
				flash_message("success", "Demand Letter mailed to {$return[0]} successfully.");
				goback();
			}
			else
			{
				flash_message("error", "Demand Letter mail to $email_to failed.");
				if($error) flash_message("error", $error);
				goback();
			}
			
			
			
		}
	}
	
	//For account_number dropdown
	function account_numbers()
	{
		if(session_get('username') != "root" && !is_admin()) $ro_where = "WHERE a.vt_user_id IN ('".implode("', '", $this->get_allowed_ids())."')";
		//echo $ro_where;
		$sql = "
		SELECT a.id as aid, CONCAT(d.account_number, ' - ', b.name) as account_value 
		
		FROM disbursements d 
		LEFT JOIN applications a ON a.id = d.application_id 
		LEFT JOIN borrowers b ON a.borrower_id = b.id 
		
		$ro_where AND d.status != 1 AND a.deleted = 0 ORDER BY a.id DESC
		";
		//die($sql);
		$query = $this->db->query($sql);
		//removed - ORDER BY REPLACE(REPLACE(d.account_number, (SELECT value FROM `options` WHERE name = 'account_number_suffix'), ''), (SELECT value FROM `options` WHERE name = 'account_number_prefix'), '')+0
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$data[$r['aid']] = $r['account_value'];
			}
		}
		return $data;
	}
	function account_numbers_json($type = 'edit')
	{
		$data = $this->account_numbers($type);
		return json_encode($data);
	}
	
	function mpdf($destination, $html, $mode = 'F')
	{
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
		$mpdf->setFooter('{PAGENO} of {nb}');
	
		$mpdf->WriteHTML($html);
	
		$mpdf->Output($destination , $mode);
	}
	
	function assign_to($params)
	{
		$ids = $_POST['id'];
		$vt_user_id = P('vt_user_id');
		if(!count($ids))
		{
			flash_message("error", "No Entries Selected.");
			goback();
		}
		elseif(!$vt_user_id)
		{
			flash_message("error", "No Users Selected.");
			goback();
		}
		else
		{
			$ids = "'" . implode("', '", $ids) . "'";
			if($this->db->query("UPDATE demand_letters SET assigned_to = '$vt_user_id' WHERE id IN ($ids)"))
			{
				flash_message("Demand letter assigned successfully.");
				goback();
			}
			else
			{
				flash_message("error", "Failed to assign demand letter.");
				goback();
			}
			
		}
	}
}
//End
