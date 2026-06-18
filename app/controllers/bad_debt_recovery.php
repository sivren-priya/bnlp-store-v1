<?php
/**
	Author : Ryan
	Url : http://www.omikron.in/
	
	bad_debt_recovery Module
	
*/
class bad_debt_recovery extends form
{
	function __construct()
	{
		parent::form('bad_debt_recoveries');
		load_helper("loan");
		load_helper("voucher");
		
		$this->set_config('disable_edit' , 1);
		#$this->set_config('disable_delete' , 1);
		#$this->bulk_action['delete'] = null;

		// $this->context_menu['print_pdf'] = array('label' => 'Print Receipt', 'link' => 'receipt/print_pdf/{voucher_id}');
		$this->context_menu['print_pdf_new'] = array('label' => 'Print Receipt New', 'link' => 'bad_debt_recovery/print_pdf/{id}');
		$this->bulk_action['email_receipts'] = array('label' => 'Email Receipts');
		$this->context_menu['whatsapp'] = array('label' => 'WhatsApp Receipt', 'link' => 'bad_debt_recovery/whatsapp/{id}');
		$this->context_menu['print_discharge_letter'] = array('label' => 'Print Discharge Letter', 'link' => 'disbursement/print_discharge_letter/{did}');
		define('AJAX', false);
		
		$view_fields = array( 
							'receipt_number' => array('class' => 'auto', 'link' => 'bad_debt_recovery/detailed_view/{id}', 'label' => "R No."),
							'account_number' => array('class' => 'auto', 'label' => 'ACCOUNT', 'link' => 'application/detailed_view/{application_id}'), 
							'date' => array('class' => 'auto', 'type'=>'date'),
							'borrower' => array(
								'link' => 'borrower/detailed_view/{borrower_id}', 
								'additional_fields' => array(
									)
								), 
							'email' => array('class' => 'auto', 'label'=>'Email'), 	
							'remarks_exists' => array('class' => 'auto', 'label'=>'Remarks'), 
							'book' => array('class' => 'auto'),
							'creator' => array('class' => 'auto'), 
							'agent' => array('class' => 'auto'), 
							'principal' => array('class' => 'auto', 'type' => 'currency') , 
							'interest' => array('class' => 'auto', 'type' => 'currency') ,
							'acceptance_fee' => array('class' => 'auto', 'type' => 'currency', 'label'=>'AF') ,
							'late_interest' => array('class' => 'auto', 'type' => 'currency', 'label'=>'LI') ,
							'late_fee' => array('class' => 'auto', 'type' => 'currency', 'label'=>'LF') ,  
							'permit_fee' => array('class' => 'auto', 'type' => 'currency'),
							'amount' => array('class' => 'auto', 'type' => 'currency', 'link' => 'bad_debt_recovery/detailed_view/{id}'),
							);
		if(get_option("enable_mlcb_integration")) $view_fields['mlcb_ref_no'] = array('label' => 'MLCB ref no.', 'class' => 'auto');
		$this->set_view_fields($view_fields);
		
		$view_fields_a = array( 
							'remarks_text', 
							'disbursement',
							'renewal_fee', 
							'contract_variation_fee', 
							'cheque_dishonour' => array('type' => 'boolean'),
							'cheque_dishonoured_fee', 
							'termination_fee', 
							'legal_fee', 
							'payment_type', 
							'transaction_number', 
							'status', 
							'agent', 
							'profit', 
							'uid',
							);
		// if(get_option("enable_mlcb_integration")) $view_fields_a['mlcb_ref_notes'] = array('label' => 'MLCB Notes', 'class' => 'auto');
		$this->set_view_fields_a($view_fields_a);
		
		$where_clause = array();
		
		if(get_option("hide_bad_debt_and_goodwill_repayments"))
			$where_clause[] = "b1.name NOT IN('Bad Debt Book', 'Goodwill Book')";
		
		$where_clause[] = "bdr.deleted = 0";

		$this->view_code = array(
								'select' => array(
												'bdr.*',
												'did' => 'd.id', 
												'borrower' => 'b.name', 
												'email' => "IF(b.email!='', 'Yes', 'No')", 
												'borrower_id' => 'b.id', 
												'uid' => 'b.uid', 
												'annual_income' => 'd.borrower_annual_income', 
												'book' => 'b1.name', 
												'bdr.amount', 
												'permit_fee', 
												'agent' => 'a.name', 
												'application_id' => 'ap.id', 
												'disbursement' => 'd.id', 
												'vt_user_id' => 'ap.vt_user_id', 
												'payment_type' => 'pt.name', 
												'status' => "CASE d.status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END", 
												// 'profit' => 'bdr.amount - bdr.principal', 
												//'principal' => 'bdr.principal',
												'remarks_exists' => "IF(LENGTH(bdr.remarks) > 0, 'Yes', '')", 
												'remarks_text' => 'bdr.remarks', 
												'mlcb_ref_no' => "(SELECT dp_ref FROM dp_ref_log WHERE module = 'bad_debt_recovery' AND reference_id = bdr.id ORDER BY id DESC LIMIT 1)", 
												// 'mlcb_ref_notes' => "(SELECT notes FROM dp_ref_log WHERE module = 'bad_debt_recovery' AND reference_id = bdr.id ORDER BY id DESC LIMIT 1)", 
												'mlcb_ref_id' => "(SELECT id FROM dp_ref_log WHERE module = 'bad_debt_recovery' AND reference_id = bdr.id ORDER BY id DESC LIMIT 1)", 
												) ,
									
								'from' => "bad_debt_recoveries bdr ", 
								'master' => 'bdr', 
								'join' => array(
									'applications ap ON bdr.application_id=ap.id',
									'disbursements d ON bdr.disbursement_id=d.id',  
									'borrowers b ON ap.borrower_id = b.id', 
									'payment_types pt ON bdr.payment_type_id = pt.id', 
									'books b1 ON b1.id = bdr.book_id', 
									'vt_users vu ON ap.vt_user_id = vu.id', 
									'agents a ON a.vt_user_id=ap.vt_user_id', 
								), 
								'where' => $where_clause
								);
		
		#Changing the books appearing in the dropdown for disbursement based on the agent accessing the system
		$agent_clause = "";
		$vt_user_id = session_get('uid');
		$agent_id = $this->db->get_first("SELECT id FROM agents WHERE vt_user_id = '$vt_user_id'");
		if($agent_id && !is_admin())
		{
			if($this->db->get_first("SELECT COUNT(id) FROM books WHERE agent_id = '$agent_id'"))
			{
				$agent_clause = "AND agent_id = '$agent_id'";
			}
		}
		
		$default_repayment_payment_type_id = get_option("default_repayment_payment_type_id") ? get_option("default_repayment_payment_type_id") : '1';
		$input_fields = array(
							array(
								array(
									'receipt_number', 
									'application_id' => array(
										'type' => 'custom_html' ,
										// 'properties' => array('data-dataset' => htmlspecialchars($this->account_numbers_json(), ENT_QUOTES, 'UTF-8')) ,
										'label' => 'Account No.',
										'rules' => 'required', 
										// 'intable' => 'no',
										'content' => '<input type="text" name="account_number" id="account_number" value="" data-dataset="'.htmlspecialchars($this->account_numbers_json(), ENT_QUOTES, 'UTF-8').'" style="width: 100%;"> <input type="hidden" name="application_id" id="application_id" value="">', 
									),
									'book_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('book_id', 'books', 'id', 'name', 'name'), 
										'label'=>'Book', 
										'module'=>'book', 
										'class'=>'book', 
										'where'=>"Bank='1' $agent_clause AND name!='Bad Debt Book'", 
										'buttons'=>array(), 
										'rules' => 'required', 
										'default' => default_repayment_book(),
									),
									'date' => array(
										'type' => 'date', 
										'label' => 'Date', 
										'default' => date('d-m-Y'),
										'rules' => 'required', 
										), 
									'payment_type_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('payment_type_id', 'payment_types', 'id', 'name', 'name'), 
										'label'=>'Payment Type', 
										'buttons'=>array(),
										'default' => $default_repayment_payment_type_id,
										'rules' => 'required', 
									),
									'transaction_number' => array(
										'label' => 'Transaction No.', 
									), 
									'payer_type_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('payer_type_id', 'payer_types', 'id', 'name', 'id'), 
										'label'=>'Paid By', 
										'buttons'=>'', 
										'default' => '1',
									),
									'remarks' => array('type' => 'multitext'), 
								), 
								'Other Payer Details' => array(
									'other_payer_name' => array('label' => 'Name'), 
									'other_payer_uid' => array('label' => 'Identification No.'), 
									'other_payer_address' => array('label' => 'Address', 'type' => 'multitext', 'style' => array('height' => '28px')), 
								), 
								'Fees' => array(
									'principal',
									'interest',
									'legal_fee',
									'acceptance_fee' => array('label' => 'Administrative Fees'), 
									'contract_variation_fee' => array('label' => 'Contract Var.'),
									'cheque_dishonoured_fee' => array('label' => 'Cheque/GIRO'),
									'termination_fee',
									'compound_interest',
								), 
								'Late penalty' => array(
									'late_interest',
									'late_fee',
									'skip_payment_schedule_id' => array(
										'type' => 'list' ,
										'data_set' => array() ,
										'label' => 'Skip PS',
										'width' => '4', 
										'intable' => 'no', 
									), 
									'new_ps_date' => array(
										'type' => 'date', 
										'label' => 'New PS Date', 
										'intable' => 'no', 
									), 
								),
								'Totals' => array(
									'permit_fee' => array('intable' => 'no'),
									'amount' => array('intable' => 'no'),
								),  
								'Status' => array(
									/*
									'close_loan' => array(
										'type' => 'boolean', 
										'intable' => 'no', 
										'default' => '0',
										'width' => '4', 
									),
									*/
									'close_loan' => array(
										'label' => 'Status', 
										'type' => 'custom_html', 
										'width' => '4', 
										'intable' => 'no', 
										'content' => "<label><input type='checkbox' class='close_or_goodwill' id='close1' value='1' name='close_loan' ". ((P('close_loan')=='1')? "checked='checked'": "") ."/>Close</label> &nbsp; <label><input type='checkbox' class='close_or_goodwill' id='goodwill1' value='5' name='close_loan' ". ((P('close_loan')=='5')? "checked='checked'": "") ."/>Goodwill</label>"
													 .$script_service_agreement, 
									),									
								),
								'Notification' => array(
									'notify_loan' => array(
										'label' => '&nbsp;', 
										'type' => 'custom_html', 
										'width' => '4', 
										'intable' => 'no', 
										'content' => "<label><input type='checkbox' class='close_or_goodwill' id='send_sms' value='1' name='send_sms' />Send SMS</label> &nbsp; <label><input type='checkbox' class='close_or_goodwill' id='send_email' value='1' name='send_email' />Send Email</label>&nbsp; <label><input type='checkbox' class='close_or_goodwill' id='send_whatsapp' value='1' name='send_whatsapp' />Send WhatsApp</label>", 
									),									
								),
							)
						);
		if($_GET['show_old_fees'] || get_option("show_old_fees"))
		{
			$input_fields[0]['Fees'][] = "renewal_fee";
		}

		$this->set_input_fields($input_fields);
		
		if(session_get('username') != "superadmin" && session_get('username'))  $this->enable_ro('vt_user_id');
	}

	function do_after_delete($id)
	{
		$application_id = $this->db->get_first("SELECT application_id FROM bad_debt_recoveries WHERE id = '$id';");
		$previous_status = $this->db->get_first("SELECT previous_status FROM disbursements WHERE application_id = '$application_id';");

		//mark the voucher as deleted
		$this->db->query("UPDATE repayments_bdr SET deleted='1' WHERE bdr_id = '$id'");
		
		$voucher_id = $this->db->get_first("SELECT voucher_id FROM bad_debt_recoveries WHERE id = '$id'");
		if($this->db->update_record("vouchers", array('deleted' => '1'), "id = '$voucher_id'"))
		{
			
			flash_message( 'success' , 'Please remember to delete associated repayment entry.');
			flash_message( 'success' , 'Voucher deleted successfully');
		}
		else
		{
			flash_message( 'error' , 'Voucher delete failed. Error Number : ' . $error_number );
		}

		// If status is bad debt, when deleted, revert back status to bad debt.
		if ($previous_status == 2) 
		{
			if( ! $this->db->update_record("disbursements", array('status' => '2'), "application_id = '$application_id'") )
			{
				//Update deleted status failed. Something went wrong
				
				//Error number
				$error_number = $this->db->error_number();
				
				$this->db->rollback();
				
				flash_message( 'error' , 'Status update has failed. Error Number : ' . $error_number );
				flash_message('error' , $this->db->error_query());
				
				$this->log_db_error();
				
				goback();
			}
		}
		
		if(get_option('enable_mlcb_integration'))
		{
			
			
			//$mlcb_submit_message = @$this->submit_to_mlcb($id, true, true, true); /* repayment_id, negative, dont_goback */
			// flash_message("info", $mlcb_submit_message);
			/*
			if(!$this->submitted_to_mlcb && false) {
				flash_message("error", "BadDebt ID: $id not deleted.");
				goback(); 
			}
			*/
		}
		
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
				
				if(get_option('enable_mlcb_integration'))
				{
					
					
					$mlcb_submit_message = $this->submit_to_mlcb($id, true, true, true); 
					
					// flash_message("info", $mlcb_submit_message);
					/*
					if(!$this->submitted_to_mlcb && false) {
						flash_message("error", "BadDebt ID: $id not deleted.");
						goback(); 
					}
					*/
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
	function do_before_delete($id)
	{
		
		
		/*if(get_option('enable_mlcb_integration'))
		{
			
			
			$mlcb_submit_message = @$this->submit_to_mlcb($id, true, true, true); 
			// flash_message("info", $mlcb_submit_message);
			
			if(!$this->submitted_to_mlcb && false) {
				flash_message("error", "BadDebt ID: $id not deleted.");
				goback(); 
			}
			
		}*/
	}

	function print_pdf($id)
	{
		$html = $this->pdf_content($id);
		$destination = "files/bad_debt_recoveries/{$id}.pdf";
		
		load_helper("mpdf");
		mpdf ($destination, $html);
	}

	function pdf_content($id)
	{
		$this->load->helper("letter_head");
		
		//unsuccessful_giro_fee removed as field is missing in repayments. as soon as field is found it should be used here.
		$sql = "SELECT 
		r.receipt_number, r.principal, r.outstanding_total, r.interest, r.legal_fee, r.acceptance_fee, r.contract_variation_fee, r.cheque_dishonoured_fee, r.termination_fee, r.late_fee, r.late_interest, b.name as borrower, b.uid, b.sms_phone, b.hand_phone, d.account_number as account_number, r.date, pt.name as payment_type, r.transaction_number, pyt.name as payer_type, r.remarks, bo.name as book
		FROM 
		bad_debt_recoveries r
		LEFT JOIN applications ap ON ap.id = r.application_id 
		LEFT JOIN disbursements d ON ap.id = d.application_id 
		LEFT JOIN borrowers b ON ap.borrower_id=b.id 
		LEFT JOIN payment_types pt ON r.payment_type_id=pt.id 
		LEFT JOIN payer_types pyt ON r.payer_type_id = pyt.id 
		LEFT JOIN books bo ON r.book_id = bo.id 
		
		WHERE r.id = '$id'
		";
		//die($sql);
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			
			//Repayment Details
			//$data['outstanding_total'] = $r['outstanding_total'];
			$o = $this->load->controller("repayment");	
			$sql = "SELECT application_id FROM bad_debt_recoveries  WHERE id = '$id'";
			$application_id = $this->db->get_first($sql) or die($sql);
			$sql = "SELECT date FROM bad_debt_recoveries  WHERE id = '$id'";
			$r_date = $this->db->get_first($sql) or die($sql);
			$data['outstanding_total'] = $o->calculate_outstanding_bdr($application_id, $r_date);
			
			$data['paid_principal'] = number_format($r['principal'], 2);
			$data['paid_interest'] = number_format($r['interest'], 2);
			$data['paid_legal_fee'] = number_format($r['legal_fee'], 2);
			$data['paid_acceptance_fee'] = number_format($r['acceptance_fee'], 2);
			$data['paid_contract_variation_fee'] = number_format($r['contract_variation_fee'], 2);
			$data['paid_cheque_dishonoured_fee'] = number_format($r['cheque_dishonoured_fee'], 2);
			$data['paid_termination_fee'] = number_format($r['termination_fee'], 2);
			$data['paid_late_fee'] = number_format($r['late_fee'], 2);
			$data['paid_late_interest'] = number_format($r['late_interest'], 2);
			$data['total'] = number_format($r['principal']+$r['interest']+$r['legal_fee']+$r['acceptance_fee']+$r['contract_variation_fee']+$r['cheque_dishonoured_fee']+$r['unsuccessful_giro_fee']+$r['termination_fee']+$r['late_fee']+$r['late_interest'], 2);
			
			$data['receipt_number'] = $r['receipt_number'];
			$data['remarks'] = $r['remarks'];
			$data['book'] = $r['book'];
			
			$data['borrower'] = $customer[0] = $r['borrower'];
			$data['borrower_uid'] = $customer[1] = $r['uid'];
			if($r['sms_phone']) $phone[] = "SMS Phone: ".$r['sms_phone'];
			if($r['hand_phone']) $phone[] = "Hand Phone: ".$r['hand_phone'];
			$data['phone'] = implode(", ", $phone);
			$data['account_number'] = $r['account_number'];
			$data['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			$data['payment_type'] = $r['payment_type'];
			$data['transaction_number'] = $r['transaction_number'];
			
			$data['paid_permit_fee'] = number_format($r['legal_fee'] + $r['acceptance_fee'] + $r['contract_variation_fee'] + $r['cheque_dishonoured_fee'] + $r['termination_fee'] + $r['renewal_fee'] + $r['late_fee'], 2);
			
			if($r['payer_type'] == "Other")
			{
				$sql = "SELECT other_payer_name as name, other_payer_uid as uid FROM repayments WHERE id = '$id'";
				$result = $this->db->query($sql);
				if(mysqli_num_rows($result) == 1)
				{
					$r = mysqli_fetch_assoc($result);
					$customer[0] = $r['name'];
					$customer[1] = $r['uid'];
				}
			}
			else if($r['payer_type'] == "Surety")
			{
				$sql = "SELECT s.name, s.uid FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id LEFT JOIN borrowers s ON ap.new_surety_id = s.id WHERE r.id = '$id'";
				$result = $this->db->query($sql);
				if(mysqli_num_rows($result) == 1)
				{
					$r = mysqli_fetch_assoc($result);
					$customer[0] = $r['name'];
					$customer[1] = $r['uid'];
				}
			}
			$data['customer'] = implode(" / ", $customer);
		}
		if(get_option("show_branch_selection")){
			$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE account_number = '".$r['account_number']."'");
			$data['letter_head'] = letter_head_branch($branch_id);
		}else{
			$data['letter_head'] = letter_head();
		}
		
		
		$data['lender_name'] = get_option('lender_name');
		//Prashant on 21-12-2018
		//if($this->db->get_first("SELECT id FROM repayments WHERE id = '$id' AND outstanding_principal = 0 AND principal != 0"))
		if($this->db->get_first("SELECT status FROM `repayments_bdr` where bdr_id='$id'"))
		{
			$data['final_settlement_notice'] = "<strong style=\"font-size: 12pt;\">This is the final and full settlement of the above loan</strong>";
		}
		
		$html = $this->load->view("pdf/receipt", $data, true);
		//die($html);
		return $html;
	}
	function pdf_content_customer_copy($id)
	{
		$this->load->helper("letter_head");
		
		//unsuccessful_giro_fee removed as field is missing in repayments. as soon as field is found it should be used here.
		$sql = "SELECT 
		r.receipt_number, r.principal, r.outstanding_total,  r.interest, r.legal_fee, r.acceptance_fee, r.contract_variation_fee, r.cheque_dishonoured_fee, r.termination_fee, r.late_fee, r.late_interest, b.name as borrower, b.uid, b.sms_phone, b.hand_phone, d.account_number as account_number, r.date, pt.name as payment_type, r.transaction_number, pyt.name as payer_type, r.remarks, bo.name as book
		FROM 
		bad_debt_recoveries r
		LEFT JOIN applications ap ON ap.id = r.application_id 
		LEFT JOIN disbursements d ON ap.id = d.application_id 
		LEFT JOIN borrowers b ON ap.borrower_id=b.id 
		LEFT JOIN payment_types pt ON r.payment_type_id=pt.id 
		LEFT JOIN payer_types pyt ON r.payer_type_id = pyt.id 
		LEFT JOIN books bo ON r.book_id = bo.id 
		
		WHERE r.id = '$id'
		";
		//die($sql);
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			
			$o = $this->load->controller("repayment");	
			$sql = "SELECT application_id FROM bad_debt_recoveries  WHERE id = '$id'";
			$application_id = $this->db->get_first($sql) or die($sql);
			$sql = "SELECT date FROM bad_debt_recoveries  WHERE id = '$id'";
			$r_date = $this->db->get_first($sql) or die($sql);
			$data['outstanding_total'] = $o->calculate_outstanding_bdr($application_id, $r_date);
			
			//Repayment Details
			//$data['outstanding_total'] =$r['outstanding_total'];
			$data['paid_principal'] = number_format($r['principal'], 2);
			$data['paid_interest'] = number_format($r['interest'], 2);
			$data['paid_legal_fee'] = number_format($r['legal_fee'], 2);
			$data['paid_acceptance_fee'] = number_format($r['acceptance_fee'], 2);
			$data['paid_contract_variation_fee'] = number_format($r['contract_variation_fee'], 2);
			$data['paid_cheque_dishonoured_fee'] = number_format($r['cheque_dishonoured_fee'], 2);
			$data['paid_termination_fee'] = number_format($r['termination_fee'], 2);
			$data['paid_late_fee'] = number_format($r['late_fee'], 2);
			$data['paid_late_interest'] = number_format($r['late_interest'], 2);
			$data['total'] = number_format($r['principal']+$r['interest']+$r['legal_fee']+$r['acceptance_fee']+$r['contract_variation_fee']+$r['cheque_dishonoured_fee']+$r['unsuccessful_giro_fee']+$r['termination_fee']+$r['late_fee']+$r['late_interest'], 2);
			
			$data['receipt_number'] = $r['receipt_number'];
			$data['remarks'] = $r['remarks'];
			$data['book'] = $r['book'];
			
			$data['borrower'] = $customer[0] = $r['borrower'];
			$data['borrower_uid'] = $customer[1] = $r['uid'];
			if($r['sms_phone']) $phone[] = "SMS Phone: ".$r['sms_phone'];
			if($r['hand_phone']) $phone[] = "Hand Phone: ".$r['hand_phone'];
			$data['phone'] = implode(", ", $phone);
			$data['account_number'] = $r['account_number'];
			$data['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			$data['payment_type'] = $r['payment_type'];
			$data['transaction_number'] = $r['transaction_number'];
			
			$data['paid_permit_fee'] = number_format($r['legal_fee'] + $r['acceptance_fee'] + $r['contract_variation_fee'] + $r['cheque_dishonoured_fee'] + $r['termination_fee'] + $r['renewal_fee'] + $r['late_fee'], 2);
			
			if($r['payer_type'] == "Other")
			{
				$sql = "SELECT other_payer_name as name, other_payer_uid as uid FROM repayments WHERE id = '$id'";
				$result = $this->db->query($sql);
				if(mysqli_num_rows($result) == 1)
				{
					$r = mysqli_fetch_assoc($result);
					$customer[0] = $r['name'];
					$customer[1] = $r['uid'];
				}
			}
			else if($r['payer_type'] == "Surety")
			{
				$sql = "SELECT s.name, s.uid FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id LEFT JOIN borrowers s ON ap.new_surety_id = s.id WHERE r.id = '$id'";
				$result = $this->db->query($sql);
				if(mysqli_num_rows($result) == 1)
				{
					$r = mysqli_fetch_assoc($result);
					$customer[0] = $r['name'];
					$customer[1] = $r['uid'];
				}
			}
			$data['customer'] = implode(" / ", $customer);
		}
		if(get_option("show_branch_selection")){
			$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE account_number = '".$r['account_number']."'");
			$data['letter_head'] = letter_head_branch($branch_id);
		}else{
			$data['letter_head'] = letter_head();
		}
		
		
		$data['lender_name'] = get_option('lender_name');
		
		//Prashant on 21-12-2018
		//if($this->db->get_first("SELECT id FROM repayments WHERE id = '$id' AND outstanding_principal = 0 AND principal != 0"))
		if($this->db->get_first("SELECT status FROM `repayments_bdr` where bdr_id='$id'"))
		{
			$data['final_settlement_notice'] = "<strong style=\"font-size: 12pt;\">This is the final and full settlement of the above loan</strong>";
		}
		
		$html = $this->load->view("pdf/email_receipt_customer_copy", $data, true);
		//die($html);
		return $html;
	}
	
	function process_view_data()
	{
		foreach($this->rset as &$row)
		{
			if($row['remarks_exists'] == "Yes")
			{
				$row['remarks_exists'] = "<span href='#' class='show_remarks greentext' data-title='".htmlentities($row['remarks_text'], ENT_QUOTES)."' style='position: relative; cursor: pointer;'>Yes</span>";
			}

			if($row['annual_income'] < 30000.00)
			{
				$row['borrower'] = "<span class='low_income_symbol show_remarks' data-title='Annual Income < 30k'></span> ".$row['borrower'];
			}
			
			if($row['cheque_dishonour'] == "1")
			{
				$row['receipt_number'] .= " dishonoured";
			}
			//$sql = "SELECT CONCAT(vu1.first_name, ' ', vu1.last_name) FROM vt_audit_log val LEFT JOIN vt_users vu1 ON val.user_id = vu1.id WHERE val.last_insert_id = '{$row['id']}' AND ((val.controller = 'repayment' AND val.method = 'add') OR (val.controller = 'payment_due' AND val.method = 'create_repayment')) ORDER BY val.id DESC LIMIT 1";
			$sql = "SELECT CONCAT(vu1.first_name, ' ', vu1.last_name) FROM vt_users vu1  WHERE id='".$row['creator_id']."' LIMIT 1";
			$row['creator'] = $this->db->get_first($sql);

			if($row['mlcb_ref_no']) 
			{
				if($row['mlcb_ref_no']=="Failed")
					$params = "term={$row['mlcb_ref_id']}&submit=Search&fields%5B%5D=id&quick_search_type=broad&_search_type=quick";
				else
					$params = "term={$row['mlcb_ref_no']}&submit=Search&fields%5B%5D=dp_ref&quick_search_type=broad&_search_type=quick";
				
				$url = site_url("mlcb_log/search?$params");
				$row['mlcb_ref_no'] = "<a href='$url' class='simple'>{$row['mlcb_ref_no']}</a>";
			}
			
			if(!$row['receipt_number'])
			{
				$row['receipt_number'] = "<a href='" . site_url("repayment/detailed_view/{$row['id']}") . "' class='simple'>Receipt No.</a>";
			}
			
			/* if($row['mlcb_ref_notes'])
			{
				$left = strrpos($row['mlcb_ref_notes'], "<!--");
				$right = strrpos($row['mlcb_ref_notes'], "-->");
				if($left && $right && $right < $left)
				{
					$row['mlcb_ref_notes'] = substr_replace($row['mlcb_ref_notes'], '', $left);
				}
			} */
		}
		
		$this->__call('process_view_data');
	}
	
	function edit()
	{
		$this->called_method = 'edit';
		
		$this->input_fields['default'][0][0]['receipt_number']['readonly'] = true;
		$this->input_fields['default'][0][0]['application_id']['readonly'] = true;
		
		//(2016-03-03)Ryan: disable the fields except book_id, remarks and payment_type_id
		if(get_option("enable_mlcb_integration")) 
		{
			foreach(array_keys($this->input_fields['default'][0]) as $section)
			{
				foreach(array_keys($this->input_fields['default'][0][$section]) as $field)
				{
					if(in_array($field, array('receipt_number','application_id','book_id','remarks','payment_type_id')))
						continue;
					
					if($field == "close_loan")
					{
						$this->input_fields['default'][0][$section][$field]['frozen'] = true;
						continue;
					}
					
					$this->input_fields['default'][0][$section][$field]['readonly'] = true;
				}
			}
		}
		
		$this->init_input_fields();
		
		$id = G('id');
		$this->load->helper("loan");
		quarter_check("repayments", $id); daily_check("repayments", $id);
		
		$this->_handler_edit();
	}
	
	#Function copied from entry.php to set value for application_id list control
	function load_db_to_controls($key)
	{
		return;
		$r = $this->get_by_id($key);
		
		if( $r )
		{
			//Set values of the controls using the database values
			foreach ( $this->get_input_controls() as $f => $i)
			{
				//Special processing for multientry controls
				if($i->get_property('type') == 'multientry' || $i->get_property('type') == 'nested')
				{
					//Set the parent key and load values
					$i->set_parent_id($key);
					$i->load_from_db();
				}
				else
				{
					$i->set_db_value($r[$f]);
				}
			}
			
			$id = $_GET['id'];
			$application_id = $this->db->get_first("SELECT application_id FROM repayments WHERE id = '$id'");
			
			$this->rset = $r;
			
			return true;
		}
		else
		{
			flash_message('error' , 'Error in load_db_to_controls');
			
			if(ENVIRONMENT == 'development')
			{
				flash_message('error' , 'Database error : ' . $this->db->error_message() );
				flash_message('info' , 'Query was : ' . $this->db->error_query() );
			}
			
			$this->log_db_error();
			
			return false;
		}
		
		return false;
	}
	
	function view() 
	{
		$this->called_method = 'view';
		
		#Conditional filter to work only on view pages to display current date's entries only
		$current_date = date("Y-m-d");
		$this->view_code['where'][] = "bdr.date = '$current_date'";
		
		// Display#print_data_table
		$this->print_data_table('view');
		
	}
	
	function add()
	{
		$this->called_method = 'add';
		
		// $this->input_fields['default'][0][0]['application_id']['data_set'] = $this->account_numbers("add");

		if(get_option("lock_receipt_number_input_field"))
			$this->input_fields['default'][0][0]['receipt_number']['readonly'] = true;

		$this->init_input_fields();
		
		if(get_option('auto_receipt_numbering'))
		{
			// die('auto RCT');

			/*deprecated 14 june 2016 puneet pugalia
			$number = $this->db->get_first("SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_suffix'), ''), '') as rn FROM bad_debt_recoveries ORDER BY id DESC, date DESC, rn DESC LIMIT 1") + 1;
			$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
			$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");

			while($this->db->get_first("SELECT id FROM bad_debt_recoveries WHERE receipt_number = '$receipt_number'"))
			{
				$number++;
				$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
				$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");
			}
			*/

			// Commented by Lorie as of June 2, 2017 for the task "Change the bad debt recovery auto running number receipt number to follow the next receipt number from collect money(repayment) and vice versa" as per si Marcus.
			
			/*
			$number = $this->db->get_first("SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_suffix'), ''), '') as rn FROM repayments WHERE book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND amount != acceptance_fee AND receipt_number != '' ORDER BY id DESC, date DESC, rn DESC LIMIT 1") + 1;
			
			$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
			$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");
			*/

			$pd = $this->load->controller("payment_due");
			$receipt_number = $pd->get_next_receipt_number(true);

			$this->set_input("receipt_number" , $receipt_number);
		}
		
		if($_GET['application_id'])
		{
			$this->set_input('application_id', $_GET['application_id']);
		}
		
		
		return $this->_handler_add();
	}
	
	function process_data_set()
	{

		#Set permit fee = total of various fees
		$this->data_set['permit_fee'] = $this->get_input('legal_fee')+$this->get_input('contract_variation_fee')+$this->get_input('cheque_dishonoured_fee')+$this->get_input('termination_fee')+$this->get_input('late_fee')+$this->get_input('acceptance_fee');

		if($_GET['show_acceptance_fee'] || get_option("enable_acceptance_fee"))
			$this->data_set['permit_fee'] += $this->get_input('acceptance_fee');
		if($_GET['show_old_fees'] || get_option("show_old_fees"))
		{
			$this->data_set['permit_fee'] += $this->get_input('acceptance_fee') + $this->get_input('renewal_fee');
		}
		
		#Set total amount
		$this->data_set['amount'] = $this->data_set['permit_fee']+$this->get_input('principal')+$this->get_input('interest')+$this->get_input('late_interest');
		
		#Data variables that might be used in update
		$edit_id = G('id');
		$this->old_book_id = $this->db->get_first("SELECT book_id FROM repayments WHERE id = '$edit_id'");
		
		#Skip payment schedule if asked to
		$skip_payment_schedule_id = $this->get_input("skip_payment_schedule_id");
		if($skip_payment_schedule_id)
		{
			$new_ps_date = iso_date($this->get_input("new_ps_date"), get_option('date_input_format' , '%d-%m-%Y'));
			if($this->db->get_first("SELECT id FROM payment_schedule WHERE id = '$skip_payment_schedule_id' AND skip = '0' AND deleted = 0"))
			{
				$o = $this->load->controller("payment_schedule");
				$o->create_new_installment($skip_payment_schedule_id, 0, $new_ps_date);
			}
		}
	}
	
	function create_bad_debt_recovery_receipt($data = array())
	{
		//2a. Bad Debt Recovery receipt entry to record the bad debt recovery.
		$book_id = $this->get_input('book_id');	
		$book_name = $this->db->get_first("SELECT name FROM books WHERE id='$book_id'");
		$book_ledger_id = $this->db->get_first("SELECT l.id as id, l.name as name FROM ledgers l LEFT JOIN books b ON l.book_id = b.id WHERE b.Bank = '1' AND l.book_id != '0' AND l.name = '$book_name' LIMIT 1");
		$book_id = $this->db->get_first("SELECT b.id FROM ledgers l LEFT JOIN books b ON l.book_id = b.id WHERE l.id ='$book_ledger_id'");	
		//date 20-10-2017
		if(trim(get_option("lender_name")) == 'HUP HOE CREDIT PTE LTD'){
			$ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE `name` = 'BAD DEBT RECOVERY BOOK' LIMIT 1");	
			
		}else{
			
			$ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE `name` = 'Bad Debt Recovery' LIMIT 1");
			
		}
		
		
		$borrower_name = $this->db->get_first("SELECT b.name FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '{$data['disbursement_id']}'");
		$voucher = array(
			'date' => $data['date'],
			'book_ledger_id' => $book_ledger_id,
			'book_id' => $book_id,
			'ledger_id' => $ledger_id,
			'amount' => $data['amount'],
			'narration' => 'Bad Debt Recovery Receipt - '. $data['account_number'].' - '.$borrower_name,
			'payment_type_id' => $data['payment_type_id'],
			'transaction_number' => $data['transaction_number'],
			'transaction_type' => 'R',
			'pay_type' => 'O',
			'entry_mode' => 'R',
			'reference_number' => 0,
			'entry_id' => 0,
			'voucher_number' => $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1,
		);
		
		if($this->db->insert('vouchers', $voucher)) 
		{
			$this->db->query("UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id'");
			return $this->db->get_last_insert_id();
		}
		return 0;
	}
	
	function do_after_insert($id)
	{
		$creator_id=session_get('uid');
		$this->db->query("UPDATE bad_debt_recoveries SET creator_id = '$creator_id' WHERE id = '$id'");
		
		$application_id = $this->get_input('application_id');
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$application_id'");
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
		if($this->db->query("UPDATE bad_debt_recoveries SET disbursement_id = '$disbursement_id', account_number = '$account_number' WHERE id = '$id'"))
		if($this->get_input('close_loan')!=5){
			$voucher_id = $this->create_bad_debt_recovery_receipt( array(
				'date' => iso_date($this->get_input('date'), get_option('date_input_format' , '%d-%m-%Y')), 
				'account_number' => $account_number, 
				'payment_type_id' => $this->get_input('payment_type_id'), 
				'transaction_number' => $this->get_input('transaction_number'), 
				'amount' => $this->get_input('amount') , 
				'disbursement_id' => $disbursement_id,
			) );
			
		
			$date=iso_date($this->get_input('date'), get_option('date_input_format' , '%d-%m-%Y'));
			if($voucher_id)
			{
				$voucher_id = $this->db->get_last_insert_id();
				$this->db->query("UPDATE bad_debt_recoveries SET voucher_id = '$voucher_id' WHERE id = '$id'");
				flash_message("success", "<a href='".site_url("bad_debt_recovery/print_pdf/$id")."'>Bad Debt Recovery receipt</a> created.");
			}
			else
				flash_message("error", "Bad Debt Recovery receipt entry failed.");
		}		
				
		#Close the loan in case of final repayment
		if($this->get_input('close_loan')==1)
		{
			$this->pay_stat = 'CL';
			// 06072017 - PP - no need to change status of the loan in case of a BDR
			// $previous_status = $this->db->get_first("SELECT status FROM disbursements WHERE application_id = '$application_id'");
			// if($this->db->query("UPDATE disbursements SET status = '1', previous_status = '$previous_status' WHERE id = '$disbursement_id'"))
			// {
			// 	$this->pay_stat = 'CL';
			// 	flash_message("success", "Loan closed successfully after bad debt recovery");
			// }
			// else
			// {
			// 	flash_message("error", "Failed to close the loan after bad debt recovery");
			// }
		}
		//
		if(get_option("enable_mlcb_integration"))
		{
			if($this->get_input('close_loan')==5){
				$dis = $this->load->controller("disbursement");
				$date = $date ? $date : date("Y-m-d");
				$principal=$this->get_input('principal');
				$amount=$this->get_input('amount');
				$interest=$this->get_input('interest');
				$legal_fee=$this->get_input('legal_fee');
				$acceptance_fee=$this->get_input('acceptance_fee');
				$contract_variation_fee=$this->get_input('contract_variation_fee');
				$cheque_dishonoured_fee=$this->get_input('cheque_dishonoured_fee');
				$late_interest=$this->get_input('late_interest');
				$late_fee=$this->get_input('late_fee');
				$payment_type_id=$this->get_input('payment_type_id');
				
				$receipt_number = $dis->declare_bad_debt_for_bdr($disbursement_id, $id, $date, 'goodwill', $principal, $amount, $interest, $legal_fee, $acceptance_fee, $contract_variation_fee, $cheque_dishonoured_fee, $late_interest,$late_fee, $payment_type_id);
				$this->pay_stat = 'CO';
				$message = $this->submit_to_mlcb($id, false, false);
			}else{
				$date = $date ? $date : date("Y-m-d");
				$booktype=$this->get_input('book_id');		
				//$bad_debt_book_id = $this->db->get_first("SELECT id FROM books WHERE name = '$booktype'");
				$bad_debt_book_id=$booktype;
				$booktype=$this->db->get_first("SELECT name FROM books WHERE id = '$booktype'");
				$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$bad_debt_book_id'")+1;
				
				$borrower_id = $this->db->get_first("SELECT borrower_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE d.id = '$disbursement_id'");
				$ledger_id = $this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower_id'");
				$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id='$bad_debt_book_id'");
				$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");
				
				$principal=$this->get_input('principal');
				$amount=$this->get_input('amount');
				$interest=$this->get_input('interest');
				$legal_fee=$this->get_input('legal_fee');
				$acceptance_fee=$this->get_input('acceptance_fee');
				$contract_variation_fee=$this->get_input('contract_variation_fee');
				$cheque_dishonoured_fee=$this->get_input('cheque_dishonoured_fee');
				$late_interest=$this->get_input('late_interest');
				$late_fee=$this->get_input('late_fee');
				$payment_type_id=$this->get_input('payment_type_id');
				
				$receipt_number = "$booktype - $account_number";
				
				$statusPK=$this->get_input('close_loan');
				
				$sql = "INSERT INTO repayments_bdr(disbursement_id, application_id, account_number, date, voucher_number, principal, amount, interest, legal_fee, acceptance_fee, contract_variation_fee, cheque_dishonoured_fee, late_interest, late_fee, 
				book_id, receipt_number, status, payment_type_id) SELECT id, application_id, account_number, '$date', '$voucher_number', '$principal', '$amount', '$interest', '$legal_fee', '$acceptance_fee', '$contract_variation_fee', '$cheque_dishonoured_fee', '$late_interest', '$late_fee', '$bad_debt_book_id', '$receipt_number', '$statusPK', '$payment_type_id' FROM disbursements d WHERE d.id = '$disbursement_id'";
				
				if(!$this->db->query($sql))
					die($sql." - ".$this->db->error_message());

				$last_repayment_id = $this->db->get_last_insert_id();
				$this->db->query("UPDATE repayments_bdr SET bdr_id = '$id' WHERE id = '$last_repayment_id'");
				//flash_message("success", "<a href='".site_url("repayment/detailed_view/$last_repayment_id")."'>$booktype entry</a> created successfully.");
				//update_payment_due($disbursement_id);
				/*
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
				*/
				
				$message = $this->submit_to_mlcb($id, false, false);
			}
			
			
			
			
		}
		
		
					//PRASHANT: STORE REPAYMENT Outstanding for BDR
					$o = $this->load->controller("application");	
					$r_date = iso_date(P("date"), get_option('date_input_format' , '%d-%m-%Y'));
					//$r=$o->calculate_repayment_from_disbursement(730, '22-11-2018');
					$outstanding=$o->get_outstanding($application_id, $r_date);
					$outstanding_total=0;
					$outstanding_interest=0;
					$outstanding_principal=0;
					if(!empty($outstanding)){
						$outstanding_total=$outstanding['os_principal'] + $outstanding['os_interest'];
						$outstanding_interest=$outstanding['os_interest'];
						$outstanding_principal=$outstanding['os_principal'];
						
					}
					
					$re = $this->load->controller("repayment");	
					$outstanding_total = $re->calculate_outstanding_bdr($application_id, $r_date);
					
					$sql="UPDATE bad_debt_recoveries SET 
					outstanding_total = '".$outstanding_total."', 
					outstanding_interest = '".$outstanding_interest."'
					WHERE id = '$id'";
					
					$this->db->query($sql) or die($sql);
					//outstanding_principal = '".$outstanding_principal."'
	
		
					if(P("send_email")){
						//$application_id = $this->get_input('application_id');
						//$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$application_id'");
						//$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications WHERE id = '$application_id'");
						//$borrower_email=$this->db->get_first("SELECT email FROM `borrowers` where id='".$borrower_id."'");
						
						$application_id = $this->db->get_first("SELECT application_id FROM bad_debt_recoveries WHERE id = '$id'");
						$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$application_id'");
						$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications WHERE id = '$application_id'");
						$borrower_email=$this->db->get_first("SELECT email FROM `borrowers` where id='".$borrower_id."'");
						
						
						
						$message = get_option("repayment_receipt_email_message");
						$subject= get_option("repayment_receipt_email_subject");
						$subject=empty($subject)?'Payment received':$subject;
						$default_message='Hi,

We have received a repayment of ${amount} on {date} for account number {account_number}.

Thanks
{company}';
						$message=empty($message)?$default_message:$message;
						$sms_date = $this->db->get_first("SELECT date FROM bad_debt_recoveries WHERE id = '$id'");
						$sms_date = date('d-m-Y',strtotime($sms_date));
						#Do the tag replacement - $account_number, $amount, and $date are declares at the beginning of this function
						$company = get_option("lender_name");
						$company_address = get_option("address1");

						$os_total=$this->db->get_first("SELECT outstanding_total FROM `bad_debt_recoveries` where id='".$id."'");
						$pf=$this->db->get_first("SELECT permit_fee FROM `bad_debt_recoveries` where id='".$id."'");
						$amount=$this->db->get_first("SELECT amount FROM `bad_debt_recoveries` where id='".$id."'");
						$principal=$this->db->get_first("SELECT principal FROM `bad_debt_recoveries` where id='".$id."'");
						$interest=$this->db->get_first("SELECT interest FROM `bad_debt_recoveries` where id='".$id."'");
						$legal_fee=$this->db->get_first("SELECT legal_fee FROM `bad_debt_recoveries` where id='".$id."'");
						$contract_variation_fee=$this->db->get_first("SELECT contract_variation_fee FROM `bad_debt_recoveries` where id='".$id."'");
						$cheque_dishonoured_fee=$this->db->get_first("SELECT cheque_dishonoured_fee FROM `bad_debt_recoveries` where id='".$id."'");
						$termination_fee=$this->db->get_first("SELECT termination_fee FROM `bad_debt_recoveries` where id='".$id."'");
						$late_fee=$this->db->get_first("SELECT late_fee FROM `bad_debt_recoveries` where id='".$id."'");
						$late_interest=$this->db->get_first("SELECT late_interest FROM `bad_debt_recoveries` where id='".$id."'");
						$acceptance_fee=$this->db->get_first("SELECT acceptance_fee FROM `bad_debt_recoveries` where id='".$id."'");
						$account_number=$this->db->get_first("SELECT account_number FROM `bad_debt_recoveries` where id='".$id."'");
						
						
						
						$search = array("{amount}", "{date}", "{company}", "{company_address}", "{account_number}", "{borrower}",
						"{P}",
						"{I}",
						"{LF}",
						"{CVF}",
						"{GF}",
						"{TF}",
						"{late_fee}",
						"{LI}",
						"{AF}",
						"{os_total}",
						"{PF}",
						);
						
						$replace = array($amount, $sms_date, $company, $company_address, $account_number, $borrower_name,
						$principal,
						$interest,
						$legal_fee,
						$contract_variation_fee,
						$cheque_dishonoured_fee,
						$termination_fee,
						$late_fee,
						$late_interest,
						$acceptance_fee,
						$os_total,
						$pf,
						);
						$message = str_replace($search, $replace, $message);
						
						//$borrower_email="contact.bablu@gmail.com";
						if(!empty($borrower_email)){
							$o = $this->load->controller("repayment");
							$r=$this->send_repayment_email($id, $borrower_id, $borrower_email, 'Payment received', nl2br($message));
							flash_message("info", $r);
						}
					}
					if(P("send_sms")){
						
						$pd = $this->load->controller("payment_due");
						$application_id = $this->get_input('application_id');
						$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications WHERE id = '$application_id'");
						
						$home_phone=$this->db->get_first("SELECT sms_phone FROM `borrowers` where id='".$borrower_id."'");
						$home_phone=$this->db->get_first("SELECT home_phone FROM `borrowers` where id='".$borrower_id."'");
						$hand_phone =$this->db->get_first("SELECT hand_phone  FROM `borrowers` where id='".$borrower_id."'");
						$work_phone =$this->db->get_first("SELECT work_phone  FROM `borrowers` where id='".$borrower_id."'");
						$borrower_name =$this->db->get_first("SELECT name  FROM `borrowers` where id='".$borrower_id."'");
						$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$application_id'");
						
						$message = $this->db->get_first("SELECT text FROM sms_templates WHERE name = 'receipt'");
						
						#Do the tag replacement - $account_number, $amount, and $date are declares at the beginning of this function
						$company = get_option("lender_name");
						$company_address = get_option("address1");
						$sms_date = P("date");
						$os_total=$this->db->get_first("SELECT outstanding_total FROM `bad_debt_recoveries` where id='".$id."'");
						
						$search = array("{amount}", "{date}", "{company}", "{company_address}", "{account_number}", "{borrower}",
						"{P}",
						"{I}",
						"{LF}",
						"{CVF}",
						"{GF}",
						"{TF}",
						"{late_fee}",
						"{LI}",
						"{AF}",
						"{PF}",
						"{os_total}",
						);
						$replace = array(P("amount"), $sms_date, $company, $company_address, $account_number, $borrower_name,
						P("principal"),
						P("interest"),
						P("legal_fee"),
						P("contract_variation_fee"),
						P("cheque_dishonoured_fee"),
						P("termination_fee"),
						P("late_fee"),
						P("late_interest"),
						P("acceptance_fee"),
						P("permit_fee"),
						$os_total
						);
						
						
						$message = str_replace($search, $replace, $message);
						//$return .= "<p>$message</p>";
						//$sms_phone='98178585';
						
						if(!empty($sms_phone)){
							$return =$pd->send_sms_payment_reciept( $sms_phone, $message, $borrower_name,$borrower_id );
							flash_message("info", $return);							
						}else if(!empty($hand_phone)){
							$return =$pd->send_sms_payment_reciept( $hand_phone, $message, $borrower_name,$borrower_id );	
							flash_message("info", $return);							
						}else if(!empty($home_phone)){
							$return =$pd->send_sms_payment_reciept( $home_phone, $message, $borrower_name,$borrower_id );
							flash_message("info", $return);							
						}else if(!empty($work_phone)){
							$return =$pd->send_sms_payment_reciept( $work_phone, $message, $borrower_name,$borrower_id );
							flash_message("info", $return);							
						}
						
					}
					if(P("send_whatsapp")){
						$application_id = $this->get_input('application_id');
						$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$application_id'");
						$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications WHERE id = '$application_id'");
						$borrower_name =$this->db->get_first("SELECT name  FROM `borrowers` where id='".$borrower_id."'");
						$message = $this->db->get_first("SELECT text FROM sms_templates WHERE name = 'receipt'");
						
						#Do the tag replacement - $account_number, $amount, and $date are declares at the beginning of this function
						$company = get_option("lender_name");
						$company_address = get_option("address1");
						$sms_date = P("date");
						$os_total=$this->db->get_first("SELECT outstanding_total FROM `bad_debt_recoveries` where id='".$id."'");
						
						$search = array("{amount}", "{date}", "{company}", "{company_address}", "{account_number}", "{borrower}",
						"{P}",
						"{I}",
						"{LF}",
						"{CVF}",
						"{GF}",
						"{TF}",
						"{late_fee}",
						"{LI}",
						"{AF}",
						"{PF}",
						"{os_total}"
						);
						$replace = array(P("amount"), $sms_date, $company, $company_address, $account_number, $borrower_name,
						P("principal"),
						P("interest"),
						P("legal_fee"),
						P("contract_variation_fee"),
						P("cheque_dishonoured_fee"),
						P("termination_fee"),
						P("late_fee"),
						P("late_interest"),
						P("acceptance_fee"),
						P("permit_fee"),
						$os_total
						);
						
						
						$message = str_replace($search, $replace, $message);
						$return.= "<p>WhatsApp Message</p>";
						$return .= "<textarea rows=\"4\" cols=\"50\" style=\"height:100px;\">".$message."</textarea><br>";
						flash_message("info", $return);
						
						
					}
		//flash_message("info", $return);	
		
	}
	function send_repayment_email($id, $borrower_id, $email, $subject, $message)
	{
		$html = $this->pdf_content_customer_copy($id);
		
		if(!is_dir("files/bad_debt_recoveries/"))
			mkdir("files/bad_debt_recoveries");
		if(!is_writable("files/bad_debt_recoveries/"))
			die("files/repayments not writable");

		$destination = "files/bad_debt_recoveries/{$id}.pdf";
		chmod($destination, 0755);
		$this->mpdf($destination, $html, 'portrait', 'F');
		if(!file_exists($destination)) die("$destination does not exist");
		
		$lender_name = get_option('lender_name');
		// $lender_email = get_option('email');
		
		$sql = "SELECT d.account_number FROM bad_debt_recoveries r LEFT JOIN disbursements d ON r.disbursement_id = d.id WHERE r.id = '$id'";
		$account_number = $this->db->get_first($sql) or die($sql);
		
		
		$borrower_email = $email;
		//$borrower_email = "puneet.pugalia@gmail.com";
		if(!$borrower_email)
		{
			die();
		}
		
		$email_subject = get_option("repayment_receipt_email_subject", "$lender_name: Receipt for account number $account_number");
		$email_message = nl2br(get_option("repayment_receipt_email_message", "Receipt is attached."));
		$email_to = $borrower_email;
		
		$email_profile_id = get_option('default_email_profile', "1");
		$result = $this->db->query("SELECT ep.* , ss.host , ss.port , ss.encryption , ss.require_auth , ss.name as smtp_name FROM vt_email_profiles ep LEFT JOIN vt_smtp_servers ss ON ep.smtp_server_id = ss.id WHERE ep.id = '$email_profile_id'");
		if( !$result )
		{
			flash_message('error', 'Database query error: ' . $this->db->error_message());
			flash_message('info', 'Query was: ' . $this->db->error_query());
		}
		$r = mysqli_fetch_assoc($result);
		
		$this->load->helper("email2");
		
		$params = array(
			'subject' => $email_subject ,
			'message' => $message ,
			'recipient' => $email ,
			'smtp_name' => $r['smtp_name'] ,
			// 'from_name' => $lender_name ,
			// 'email_from' => $lender_email ,
			'from_name' => $r['name'] , 
			'email_from' => $r['email_address'] ,
			
			'smtp_details' => array(
				'require_auth' => $r['require_auth'] , 
				'encryption' => $r['encryption'] ,
				'host' => $r['host'] ,
				'port' => $r['port'] ,
				'username' => $r['username'] ,
				'password' => $r['password'] ,
				// 'debug' => 4 , // 1, 2, 3, 4
			) ,
			'attachments' => array(array('path' => $destination, 'name' => 'Receipt.pdf'))
		);
					$o = $this->load->controller("repayment");
					ob_start();
					$prev_time = microtime(true);

					if(Email2::send($params))
					{
						$return="Receipt Emailed to $email.";
						$this->update_email_log(array('id'=>$id,  'borrower_id'=>$borrower_id, 'BDR', 'sent_at'=>date('Y-m-d H:i:s'), 'log'=>'success: '."Receipt emailed to $email.", 'status'=>'1'));
					}
					else
					{
						$this->email_sending_status = '2'; //sending failed 
						$err_sending = ob_get_clean();
						if($err_sending) 
						{
							$return=$err_sending;
							$this->update_email_log(array('id'=>$id,  'borrower_id'=>$borrower_id, 'BDR', 'sent_at'=>date('Y-m-d H:i:s'), 'log'=>$err_sending, 'status'=>'2'));
						}else{
							$return="Email sending failed: Unknown error -- ";
							$this->update_email_log(array('id'=>$id,  'borrower_id'=>$borrower_id, 'BDR', 'sent_at'=>date('Y-m-d H:i:s'), 'log'=>'Unknown error -- ', 'status'=>'2'));
						}
							
							
					}
					ob_get_clean();
		
		
		return $return;
	}
	
	function validate_input()
	{
		load_helper("loan");
		if(get_option('disable_arf_validations'))
			return true;

		if($this->called_method == "edit" || $this->called_method == "add")
		{
			$principal = round($this->get_input("principal"), 2);
			$interest = round($this->get_input("interest"), 2);
			$legal_fee = round($this->get_input("legal_fee"), 2);
			$contract_variation_fee = round($this->get_input("contract_variation_fee"), 2);
			$cheque_dishonoured_fee = round($this->get_input("cheque_dishonoured_fee"), 2);
			$termination_fee = round($this->get_input("termination_fee"), 2);
			//$renewal_fee = round($this->get_input("renewal_fee"), 2);
			$late_interest = round($this->get_input("late_interest"), 2);
			$late_fee = round($this->get_input("late_fee"), 2);
			$permit_fee = round($this->get_input("permit_fee"), 2);
			$amount = round($this->get_input("amount"), 2);
			$acceptance_fee = round($this->get_input("acceptance_fee"), 2);

			$bad_debt_book_id = $this->db->get_first("SELECT id FROM books WHERE name = 'Goodwill Book'");
			
			if($this->get_input('close_loan') == 5 && $this->get_input('book_id') !=$bad_debt_book_id)
			{
				$this->validation_errors['book_id'] = "Book must be Goodwill Book.";
				return false;
			}
			
			///////////////////////////////////////////////////////////////////////////
			#validation to prevent over charges 28-03-2018
			
			#Checking the principal - should not be more than the due principal.
			$application_id = $this->get_input('application_id');
			$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
			$disbursement_date = $this->db->get_first("SELECT date FROM disbursements WHERE application_id = '$application_id'");
			
			$paid = round($this->db->get_first("SELECT SUM(principal) FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' AND cheque_dishonour != '1' AND deleted = 0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book'))"), 2);
			
			$disbursement_principal = round($this->db->get_first("SELECT amount FROM disbursements WHERE id = '$disbursement_id'"), 2);
			$due_principal = round($disbursement_principal - $paid, 2);
			
			$paid_interest_row = $this->db->query("SELECT * FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' AND cheque_dishonour != '1' AND deleted = 0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book'))");
			$paid_interest=0;
			if(mysqli_num_rows($paid_interest_row))
			{
				while($row = mysqli_fetch_assoc($paid_interest_row)){
					//print_r($row);
					$paid_interest=$paid_interest+ $row['interest']+$row['legal_fee']+$row['contract_variation_fee']+$row['cheque_dishonoured_fee']+$row['termination_fee']+$row['late_interest']+$row['late_fee']+$row['renewal_fee']+$row['acceptance_fee'];
				}
			}		
			
			//$r = everything_about_loan($disbursement_id);
			//print "<pre>"; print_r($r);die();
			if(strtotime($disbursement_date) >= strtotime('2015-10-01')){
				if($principal > $due_principal)
				{
					$diff = $due_principal - $principal;
					$this->validation_errors['principal'] = "Principal Specified is more than the due principal(\$$due_principal).";
					return false;
				}
			}
			
			if(strtotime($disbursement_date) >= strtotime("2015-10-01") && get_option("12Lend_max_collections"))
			{
				
				$total_paid=$paid_interest ;
				$total_paying=round($interest+$legal_fee+$contract_variation_fee+$cheque_dishonoured_fee+$termination_fee+$late_interest+$late_fee+$renewal_fee+$acceptance_fee, 2);
			

				
				$max_percentage = get_option('12Lend_max_collections');
				$max_interest = $disbursement_principal * ($max_percentage / 100);

				
				if($max_interest < $total_paid + $total_paying)
				{
					$this->validation_errors['amount'] = "Late Fee+Late Interest+Interest collections+Administrative Fee combined ($total_paying specified and $total_paid already paid) cannot exceed maximum ($max_interest).";
					return false;
				}

				
			}

			//CHECK IF TOTAL AMOUNT EXCEED 2 x OF PRINCIPAL
			//print $paid_interest;die();
			$toal_paid=$paid_interest + $paid;
			$total_paying=round($principal+$interest+$legal_fee+$contract_variation_fee+$cheque_dishonoured_fee+$termination_fee+$late_interest+$late_fee+$renewal_fee+$acceptance_fee, 2);
			
			$princpal2x=$disbursement_principal * 2;
			if(strtotime($disbursement_date) >= strtotime('2015-10-01')){
				$paid_and_paying=trim($toal_paid) + trim($total_paying);

				if(floatval($paid_and_paying) > floatval($princpal2x)){
					$exceedBy=round(($toal_paid + $total_paying) -$princpal2x, 2);
					$this->validation_errors['amount'] = "Total amount exceeding 2X of principal amount by  \$$exceedBy.";
					return false;
				
				}
			}
			
			///////////////////////////////////////////////////////////////////////////////
			//prevent amount breakdown failure
			if(round($amount, 2) != round($principal+$interest+$legal_fee+$contract_variation_fee+$cheque_dishonoured_fee+$termination_fee+$late_interest+$late_fee+$renewal_fee+$acceptance_fee, 2))
			{
				$this->validation_errors['amount'] = "Total amount is flawed";
				return false;
			}

			if(!month_check_for_date($this->get_input('date')))
			{
				$this->validation_errors['date'] = "Cannot use the date you have specified. The date is locked for any entry.";
				return false;
			}
			$payment_type_id = $this->db->mres($this->get_input('payment_type_id'));
			$payment_type = $this->db->get_first("SELECT name FROM payment_types WHERE id = '$payment_type_id'");
			
			if($this->called_method == "add" && $payment_type == "Cash" && $this->get_input('date') != date('Y-m-d') && !is_admin() && get_option("only_allow_same_day_cash_repayments"))
			{
				$this->validation_errors['date'] = "Cash repayments must use current date";
				return false;
			}

			$application_id = $this->get_input('application_id');
			if($this->called_method == "edit")
			{
				$id = $_GET['id'];
				$additional_where = "AND id != '$id'";
			}

			$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
			
			if($this->get_input('amount') == 0)
			{
				$this->validation_errors['amount'] = "Amount cannot be 0.";
				return false;
			}
			
			#Checking the principal - should not be more than the due principal.
			$paid = round($this->db->get_first("SELECT SUM(principal) FROM repayments WHERE application_id = '$application_id' AND cheque_dishonour != '1' $additional_where"), 2);
			$disbursement_principal = round($this->db->get_first("SELECT amount FROM disbursements WHERE application_id = '$application_id'"), 2);
			$due_principal = round($disbursement_principal - $paid, 2);
			
			if($this->get_input('close_loan') == 5 && $this->get_input('book_id') ==$bad_debt_book_id)
			{
				$everything=everything_about_loan($disbursement_id);
				//print_r($everything);die();
				if($this->get_input('principal') !=$everything['os_principal']){
				$this->validation_errors['principal'] = "Principal must be ".number_format($everything['os_principal'],2);
				return false;
				}
			}
			
			// if($principal > $due_principal)
			// {
				// $diff = $due_principal - $principal;
				// $this->validation_errors['principal'] = "Principal Specified is more than the due principal(\$$due_principal).";
				// return false;
			// }
			//should not be able to close the loan if there is still os principal due.
			// if($this->get_input('close_loan') && $paid+$principal < $disbursement_principal)
			// {
			// 	$left_unpaid = $disbursement_principal - ($paid+$principal);
			// 	$this->validation_errors['close_loan'] = "Cannot close loan as full amount is not paid. \$$left_unpaid is still due.";
			// 	return false;
			// }
			
			
			#Checking the late fee - should not be more than the disbursement late fee * number of active+skipped installments. - only check if late fee is entered, else ignore.
			$late_fee = round($this->get_input("late_fee"), 2);
			if($late_fee > 0)
			{
				$paid_late_fee = round($this->db->get_first("SELECT SUM(late_fee) FROM repayments WHERE application_id = '$application_id' AND cheque_dishonour != '1' $additional_where"), 2);
				$disbursement_late_fee = round($this->db->get_first("SELECT late_fee FROM disbursements WHERE application_id = '$application_id'"), 2);
				$installment_count = $this->db->get_first("SELECT COUNT(id) FROM payment_schedule WHERE skip IN (0, 1) AND application_id = '$application_id' AND deleted = 0");
				$due_late_fee = round($disbursement_late_fee*$installment_count - $paid_late_fee, 2);
		
				if($late_fee > $due_late_fee && false)
				{
					$diff = $due_late_fee - $late_fee;
					$this->validation_errors['principal'] = "Late Fee Specified is more than the due late fee(\$$due_late_fee).";
					return false;
				}
			}
		
			if(strtotime($this->get_input('date')) > strtotime(date("Y-m-d")))
			{
				$this->validation_errors['date'] = "You cannot select future dates for repayments.";
				return false;
			}
			$disbursement_date = $this->db->get_first("SELECT date FROM disbursements WHERE application_id = '$application_id'");
			if(strtotime($this->get_input('date')) < strtotime($disbursement_date))
			{
				$this->validation_errors['date'] = "You cannot select dates older than the disbursement date for repayments.";
				return false;
			}
		
			#Receipt number checking - if its occupied - increment it automatically
			if($this->called_method == "add" AND get_option('auto_receipt_numbering'))
			{
				if($this->db->get_first("SELECT id FROM repayments WHERE receipt_number = '".P('receipt_number')."'"))
				{
					$number = $this->db->get_first("SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_suffix'), ''), '') FROM repayments WHERE book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND amount != acceptance_fee ORDER BY id DESC LIMIT 1") + 1; 
					//echo $number;
					//exit;
					/*$number = $this->db->get_first("SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_suffix'), ''), '') FROM bad_debt_recoveries ORDER BY id DESC LIMIT 1") + 1; */

					$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
					$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");

					$_POST['receipt_number'] = $receipt_number;
					flash_message("info", "Receipt Number automatically incremented to $receipt_number because the one you entered was already taken");
				}
				
			}

			//check if imp ledgers exist or not
			if(!$this->db->get_first("SELECT id FROM ledgers WHERE name='PermitFees'"))
			{
				$this->validation_errors['date'] = "Permit Fees Ledger not found, Voucher created for repayment ID $id with ledger_id 0. Please contact the developers with this error message ASAP.";
				return false;
			}
			if(!$this->db->get_first("SELECT id FROM ledgers WHERE name='LateInterest'"))
			{
				$this->validation_errors['date'] = "Late Interest Ledger not found, Voucher created for repayment ID $id with ledger_id 0. Please contact the developers with this error message ASAP.";
				return false;
			}

			$borrower_type_id = $this->db->get_first("SELECT b.borrower_type_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id' ");

			if(strtotime($disbursement_date) >= strtotime("2015-10-01") && $borrower_type_id != '2')
			{
				
				$total_ifee = $interest + $late_interest + $late_fee + $acceptance_fee;
				/*
				if($total_ifee > 0){
					$iprofits = $this->db->get_first("SELECT SUM(late_interest+late_fee+interest+acceptance_fee) FROM repayments WHERE disbursement_id = '$disbursement_id' $additional_where");
					if($disbursement_principal < $iprofits + $total_ifee)
					{
						$this->validation_errors['date'] = "Late Fee+Late Interest+Interest collections+Administrative Fee combined ($total_ifee specified and $iprofits already paid) cannot exceed loan amount ($disbursement_principal).";
						return false;
					}
				
				}
				*/
				
			}
		}
		
		return $this->__call('validate_input');
	}
	
	//For account_number dropdown
	function account_numbers($type='edit')
	{
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $where[] = "a.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		//die(var_dump($where));
		
		if($type=='add' || true) 
		{ 
			$where[] = "d.status = 2"; //bad debt = 2
		}
		$where[] = "d.id NOT IN (SELECT disbursement_id FROM `repayments_bdr` where goodwill='1')"; 
		
		$where[] = "a.deleted = 0";
		//22 aug 2017 - dont show account numbers which already have BDR principal worth more than BD principal
		// $where[] = "(SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE book_id = (SELECT id FROM books WHERE name = 'Bad Debt Book') AND disbursement_id = d.id AND deleted = 0) > (SELECT IFNULL(SUM(principal), 0) FROM bad_debt_recoveries WHERE disbursement_id = d.id AND deleted = 0)";
		
		if(count($where)) $where = "WHERE ".implode(" AND ", $where);
		//echo $where;
		
		$sql = "SELECT a.id as aid, CONCAT(d.account_number, ' - ', b.name) as account_value, (SELECT SUM(principal) FROM repayments WHERE book_id = (SELECT id FROM books WHERE name = 'Bad Debt Book') AND disbursement_id = d.id) as bad_debt_amount, (SELECT SUM(principal) FROM bad_debt_recoveries WHERE disbursement_id = d.id) as bad_debt_recovery_amount
		
		FROM disbursements d 
		LEFT JOIN applications a ON a.id = d.application_id 
		LEFT JOIN borrowers b ON a.borrower_id = b.id 
		
		$where
		ORDER BY a.id DESC";
		// echo $sql."<br /><br />";
		$query = $this->db->query($sql);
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
	
	function submit_to_mlcb($id, $goback = true, $flash='1', $negative=false)
	{
		$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
		$url = "http://$mlcb_ip/dpapi/submit.php";

		if(get_option("enable_mlcb_direct_connection"))
			$url = site_url("dpapi/submit");
		
		$ApiKey = get_option('mlcb_api_key');
		$ApiSec = get_option('mlcb_api_secret');
		$registration_number = get_option("registration_number");

		$ids = count($_POST['id']) ? $_POST['id'] : array($id);
		foreach($ids as $id)
		{
			// $disbursement_id = $this->db->get_first("SELECT disbursement_id FROM bad_debt_recoveries WHERE id = '$id'");
			
			$PayStt = 'BD';
			
			if($this->pay_stat)
			{
				$PayStt = $this->pay_stat;
			}
			if($negative){
				
				$bdr_status = $this->db->get_first("SELECT status FROM repayments_bdr WHERE bdr_id = '$id'");
				if($bdr_status==1){
					$PayStt = 'CL';
				}

				$bdr_status = $this->db->get_first("SELECT goodwill FROM repayments_bdr WHERE bdr_id = '$id'");
				if($bdr_status==1){
					$PayStt = 'CO';
				}
			}
			
			
			//d.account_number as LonAppNo, 
			$sql = 
			"SELECT 
			'$registration_number' as MLId, 
			ap.vt_user_id as UsrId, 
			'$ApiKey' as ApiKey, 
			'$ApiSec' as ApiSec, 
			
			d.mlcb_application_id as LonAppNo, 
			d.imported_LonAppNo as imported_LonAppNo, 
			d.account_number as LonAgrNo, 
			CONCAT('BadDebtRec', bdr.id) as PayRefNo, 
			date_format(bdr.date, '%d/%b/%Y') as PayDat,  
			d.date as loan_date, 
			bdr.principal as PayAmt, 
			bdr.interest as PayIntAmt,
			'0.00' as PayUpfFee, 
			bdr.late_fee as PayLatFee, 
			bdr.acceptance_fee as PayAdmFee, 
			bdr.late_interest as PayOthFee, 
				'$PayStt' as PayStt
			
			FROM bad_debt_recoveries bdr 
			LEFT JOIN disbursements d ON bdr.disbursement_id = d.id 
			LEFT JOIN applications ap ON d.application_id = ap.id

			WHERE bdr.id = '$id'";
			$result = $this->db->query($sql) or die($sql);
			$r = mysqli_fetch_assoc($result);
			
			$loan_date = $r['loan_date'];

			#LonAppNo code
			$r['LonAppNo'] = $r['LonAppNo'] ? $r['LonAppNo'] : $r['LonAgrNo'];
			
			$mlcb_application_number_prefix = '';
			$prefix_start_date = get_option("prefix_start_date") ? get_option("prefix_start_date"): '';
			$prefix_start_account_number = get_option("prefix_start_account_number");

			if($prefix_start_account_number)
			{
				$prefix_start_application_id = $this->db->get_first("SELECT id FROM applications WHERE account_number = '$prefix_start_account_number'");
				if($application_id > $prefix_start_application_id){
					//changed by Prashant on 21-12-2017 to handle migrated branch data
					if(get_option("branch_data_migrated")){
						$application_id_pk = $this->db->get_first("SELECT application_id FROM bad_debt_recoveries WHERE id = '$id'");
						$apps = $this->db->get_first("SELECT apps FROM applications WHERE id = '$application_id_pk'");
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
						$application_id_pk = $this->db->get_first("SELECT application_id FROM bad_debt_recoveries WHERE id = '$id'");
						$apps = $this->db->get_first("SELECT apps FROM applications WHERE id = '$application_id_pk'");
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
						$application_id_pk = $this->db->get_first("SELECT application_id FROM bad_debt_recoveries WHERE id = '$id'");
						$apps = $this->db->get_first("SELECT apps FROM applications WHERE id = '$application_id_pk'");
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
			$r['LonAppNo'] = $r['imported_LonAppNo'] ? $r['imported_LonAppNo'] : $r['LonAppNo'];
			
			$r['LonAgrNo'] = $mlcb_application_number_prefix.$r['LonAgrNo'];
			
			$r['PayRefNo'] = $mlcb_application_number_prefix.$r['PayRefNo'];

			$request_data = array(
				'MLInf' => array(
					'MLId' => $r['MLId'],
				    'UsrId' => $r['UsrId'],
				    'ApiKey' => $r['ApiKey'],
				    'ApiSec' => $r['ApiSec'],
				), 
				'LonPayInf' => array(
					'LonAppNo' => $r['LonAppNo'],
					'PayRefNo' => $r['PayRefNo'],
					'PayDat' => $r['PayDat'],
					'PayAmt' => $r['PayAmt'],
					'PayIntAmt' => $r['PayIntAmt'],
					'PayUpfFee' => $r['PayUpfFee'],
					'PayLatFee' => $r['PayLatFee'],
					'PayAdmFee' => $r['PayAdmFee'],
					'PayOthFee' => $r['PayOthFee'],
					'PayStt' => $r['PayStt'],
				), 
			);
			if($negative)
			{
				
				if($request_data['LonPayInf']['PayAmt'] > 0)
					$request_data['LonPayInf']['PayAmt'] *= -1;
				if($request_data['LonPayInf']['PayIntAmt'] > 0)
					$request_data['LonPayInf']['PayIntAmt'] *= -1;
				if($request_data['LonPayInf']['PayUpfFee'] > 0)
					$request_data['LonPayInf']['PayUpfFee'] *= -1;
				if($request_data['LonPayInf']['PayLatFee'] > 0)
					$request_data['LonPayInf']['PayLatFee'] *= -1;
				if($request_data['LonPayInf']['PayAdmFee'] > 0)
					$request_data['LonPayInf']['PayAdmFee'] *= -1;
				if($request_data['LonPayInf']['PayOthFee'] > 0)
					$request_data['LonPayInf']['PayOthFee'] *= -1;
			}
			
			$params['function'] = "SubmitLoanPayment";
			$params['request_data'] = $request_data;

			$params_array = $params;
			$params = http_build_query($params);
			//print "<pre>";print_r($request_data);die('deleting');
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
			//flash_message("info", "output: $dump");
			//die($output);
			
			$oa = json_decode($output);

			if($oa->SubLonPayRes->Stt == "Failed")
			{
				$submission_of_label = 'Bad debt recovery';
				
				if($negative)
					$submission_of_label = 'reverse Bad debt recovery';
				
				if($oa->SubLonPayRes->Err == "LonAppNo is invalid.")
					$message = "<span class='redtext'>Submission of $submission_of_label to MLCB failed. LonAppNo: ".$oa->SubLonPayRes->LonAppNo." is invalid. Try downloading the report in MLCB Application page first.</span>";
				else 
					$message = "<span class='redtext'>Submission of $submission_of_label to MLCB failed.</span><br /><br />$output<br /><br />LonAppNo: ".$oa->SubLonPayRes->LonAppNo." - "."Error: ".$oa->SubLonPayRes->Err."<br /><br />";


				if($negative)
				{
					$action = "loan_payment_reverse";
					$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => $action, 'module' => 'bad_debt_recovery', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
				}
				else 
				{
					$action = "loan_payment";
					$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => $action, 'module' => 'bad_debt_recovery', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
				}
				
				
				if($flash)
				{
					flash_message("error", $message);
				}
			}
			/* 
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

				
				if($negative)
				{
					$action = "loan_payment_reverse";
					$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => $action, 'module' => 'bad_debt_recovery', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
				}
				else 
				{
					$action = "loan_payment";
					$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => $action, 'module' => 'bad_debt_recovery', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
				}
				
				if($flash)
				{
					flash_message("error", $message);
				}
			}
			else
			{
				$submission_message = 'Bad Debt repayment submitted to MLCB succesfully.';
				if($negative)
					$submission_message = 'Reverse Bad Debt repayment submitted to MLCB succesfully.';
				
				$message = "<span class='greentext'>$submission_message</span> Ref no: ".$oa->SubLonPayRes->DPRef;
				

				if($negative)
				{
					$action = "loan_payment_reverse";
					$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => $oa->SubLonPayRes->DPRef, 'reference_id' => $id, 'action' => $action, 'module' => 'bad_debt_recovery', 'created_at' => date('Y-m-d H:i:s'), 'params' => json_encode($params_array)));
				}
				else 
				{
					$action = "loan_payment";
					$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => $oa->SubLonPayRes->DPRef, 'reference_id' => $id, 'action' => $action, 'module' => 'bad_debt_recovery', 'created_at' => date('Y-m-d H:i:s'), 'params' => json_encode($params_array)));
				}
				
				if($flash)
				{
					flash_message("success", $message);
				}
				
				$this->submitted_to_mlcb = true;
			}

			if($goback)
			{
				goback();
			}
			else
			{
				return $message;
			}
		}
		//die();
	}
	
	function resubmit_to_mlcb()
	{
		if($_POST['submit'] != "Resubmit")
		{
			die("Empty data");
		}
		
		$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
		$url = "http://$mlcb_ip/dpapi/submit.php";

		if(get_option("enable_mlcb_direct_connection"))
			$url = site_url("dpapi/submit");
		
		$ApiKey = get_option('mlcb_api_key');
		$ApiSec = get_option('mlcb_api_secret');
		$registration_number = get_option("registration_number");

		$request_data = array(
			'MLInf' => array(
				'MLId' => $registration_number,
			    'UsrId' => $_POST['UsrId'],
			    'ApiKey' => $ApiKey,
			    'ApiSec' => $ApiSec,
			), 
			'LonPayInf' => array(
				'LonAppNo' => $_POST['LonAppNo'],
				'PayRefNo' => $_POST['PayRefNo'],
				'PayDat' => $_POST['PayDat'],
				'PayAmt' => $_POST['PayAmt'],
				'PayIntAmt' => $_POST['PayIntAmt'],
				'PayUpfFee' => $_POST['PayUpfFee'],
				'PayLatFee' => $_POST['PayLatFee'],
				'PayAdmFee' => $_POST['PayAdmFee'],
				'PayOthFee' => $_POST['PayOthFee'],
				'PayStt' => $_POST['PayStt'],
			), 
		);

		$params['function'] = "SubmitLoanPayment";
		$params['request_data'] = $request_data;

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
		//flash_message("info", "output: $dump");
		//die($output);
		
		$oa = json_decode($output);
		$id = $_POST['repayment_id'];
		
		if($oa->SubLonPayRes->Stt == "Failed")
		{
			$submission_of_label = 'repayment';
				
			if($oa->SubLonPayRes->Err == "LonAppNo is invalid.")
				$message = "<span class='redtext'>Submission of $submission_of_label to MLCB failed. LonAppNo: ".$oa->SubLonPayRes->LonAppNo." is invalid. Try downloading the report in MLCB Application page first.</span>";
			else 
				$message = "<span class='redtext'>Submission of $submission_of_label to MLCB failed.</span><br /><br />$output<br /><br />LonAppNo: ".$oa->SubLonPayRes->LonAppNo." - "."Error: ".$oa->SubLonPayRes->Err."<br /><br />";

			$action = "loan_payment";
			$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => $action, 'module' => 'bad_debt_recovery', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));

			flash_message("error", $message);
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

			$action = "loan_payment";
			$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => $action, 'module' => 'bad_debt_recovery', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
			
			flash_message("error", $message);
		}
		else
		{
			$submission_message = 'Bad Debt repayment submitted to MLCB succesfully.';
			
			$message = "<span class='greentext'>$submission_message</span> Ref no: ".$oa->SubLonPayRes->DPRef;
			
			$action = "loan_payment";
			$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => $oa->SubLonPayRes->DPRef, 'reference_id' => $id, 'action' => $action, 'module' => 'bad_debt_recovery', 'created_at' => date('Y-m-d H:i:s'), 'params' => json_encode($params_array)));

			flash_message("success", $message);
			
			$this->submitted_to_mlcb = true;
		}
		goback();
		//die();
	}
	function mpdf($destination, $html, $page_layout = 'landscape', $mode = 'I')
	{
		//die($html);
		//die($destination);
		
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		$pl = $page_layout == "landscape" ? "A4-L" : "A4";
		
		if(!require_once(BASEPATH."/lib/MPDF53/mpdf.php")) die($html);
	
		$mpdf=new mPDF('c' , $pl, 
		0,     // font size - default 0
		'',    // default font family
		10,    // margin_left
		10,    // margin right
		5,    // margin top
		5,    // margin bottom
		5,     // margin header
		5      // margin footer
		); 
		
		$mpdf->SetAuthor('Loan Application');
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
		$mpdf->setFooter('{PAGENO} of {nb}');
	
		$mpdf->WriteHTML($html);
	
		$mpdf->Output($destination , $mode);
		//die();
	}
	function email_receipts($id)
	{

		$ids = count($_POST['id']) ? $_POST['id'] : array($id);
		//print_r($ids);die();
		foreach($ids as $id)
		{
			
			$application_id = $this->db->get_first("SELECT application_id FROM bad_debt_recoveries WHERE id = '$id'");
			$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$application_id'");
			$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications WHERE id = '$application_id'");
			$borrower_email=$this->db->get_first("SELECT email FROM `borrowers` where id='".$borrower_id."'");
			
			
			
						$message = get_option("repayment_receipt_email_message");
						$subject= get_option("repayment_receipt_email_subject");
						$subject=empty($subject)?'Payment received':$subject;
						$default_message='Hi,

We have received a repayment of ${amount} on {date} for account number {account_number}.

Thanks
{company}';
						$message=empty($message)?$default_message:$message;
			
			$sms_date = $this->db->get_first("SELECT date FROM bad_debt_recoveries WHERE id = '$id'");
			$sms_date = date('d-m-Y',strtotime($sms_date));
			#Do the tag replacement - $account_number, $amount, and $date are declares at the beginning of this function
			$company = get_option("lender_name");
			$company_address = get_option("address1");

			$os_total=$this->db->get_first("SELECT outstanding_total FROM `bad_debt_recoveries` where id='".$id."'");
			$pf=$this->db->get_first("SELECT permit_fee FROM `bad_debt_recoveries` where id='".$id."'");
			$amount=$this->db->get_first("SELECT amount FROM `bad_debt_recoveries` where id='".$id."'");
			$principal=$this->db->get_first("SELECT principal FROM `bad_debt_recoveries` where id='".$id."'");
			$interest=$this->db->get_first("SELECT interest FROM `bad_debt_recoveries` where id='".$id."'");
			$legal_fee=$this->db->get_first("SELECT legal_fee FROM `bad_debt_recoveries` where id='".$id."'");
			$contract_variation_fee=$this->db->get_first("SELECT contract_variation_fee FROM `bad_debt_recoveries` where id='".$id."'");
			$cheque_dishonoured_fee=$this->db->get_first("SELECT cheque_dishonoured_fee FROM `bad_debt_recoveries` where id='".$id."'");
			$termination_fee=$this->db->get_first("SELECT termination_fee FROM `bad_debt_recoveries` where id='".$id."'");
			$late_fee=$this->db->get_first("SELECT late_fee FROM `bad_debt_recoveries` where id='".$id."'");
			$late_interest=$this->db->get_first("SELECT late_interest FROM `bad_debt_recoveries` where id='".$id."'");
			$acceptance_fee=$this->db->get_first("SELECT acceptance_fee FROM `bad_debt_recoveries` where id='".$id."'");
			$account_number=$this->db->get_first("SELECT account_number FROM `bad_debt_recoveries` where id='".$id."'");
			
			
			
			$search = array("{amount}", "{date}", "{company}", "{company_address}", "{account_number}", "{borrower}",
			"{P}",
			"{I}",
			"{LF}",
			"{CVF}",
			"{GF}",
			"{TF}",
			"{late_fee}",
			"{LI}",
			"{AF}",
			"{os_total}",
			"{PF}",
			);
			
			$replace = array($amount, $sms_date, $company, $company_address, $account_number, $borrower_name,
			$principal,
			$interest,
			$legal_fee,
			$contract_variation_fee,
			$cheque_dishonoured_fee,
			$termination_fee,
			$late_fee,
			$late_interest,
			$acceptance_fee,
			$os_total,
			$pf,
			);
			$message = str_replace($search, $replace, $message);
		
			
			
			
			
			
			//$borrower_email="contact.bablu@gmail.com";
			if(!empty($borrower_email)){
				$o = $this->load->controller("repayment");
				$lender_name = get_option('lender_name');
				/*
				$message="Hi,<br><br>
				We have received a repayment of $".number_format($amount,2)." on ".$repayment_date." for account number $account_number.<br><br>
				Thanks<br>
				$lender_name";
				*/
				$r=$this->send_repayment_email($id, $borrower_id, $borrower_email, 'Payment received', nl2br($message));
				flash_message("success", 'Email sent. For more details see Email Queue - Repayment');
			}else{
				flash_message("error", 'No email  id associated with borrower.');
			}
			
		}
		//die();
		//flash_message("success", 'Email sent. For more details see Email Queue - Repayment');
		goback();
	}

	function whatsapp($id)
	{
		$message = $this->db->get_first("SELECT text FROM sms_templates WHERE name = 'receipt'");
		
		$sms_date = $this->db->get_first("SELECT date FROM bad_debt_recoveries WHERE id = '$id'");
		$sms_date = date('d-m-Y',strtotime($sms_date));
		#Do the tag replacement - $account_number, $amount, and $date are declares at the beginning of this function
		$company = get_option("lender_name");
		$company_address = get_option("address1");
		
		$o = $this->load->controller("repayment");	
		$sql = "SELECT application_id FROM bad_debt_recoveries  WHERE id = '$id'";
		$application_id = $this->db->get_first($sql) or die($sql);
		$sql = "SELECT date FROM bad_debt_recoveries  WHERE id = '$id'";
		$r_date = $this->db->get_first($sql) or die($sql);
		$os_total = $o->calculate_outstanding_bdr($application_id, $r_date);
		
		//$os_total=$this->db->get_first("SELECT outstanding_total FROM `bad_debt_recoveries` where id='".$id."'");
		$pf=$this->db->get_first("SELECT permit_fee FROM `bad_debt_recoveries` where id='".$id."'");

		
		
		$amount=$this->db->get_first("SELECT amount FROM `bad_debt_recoveries` where id='".$id."'");
		$principal=$this->db->get_first("SELECT principal FROM `bad_debt_recoveries` where id='".$id."'");
		
		$interest=$this->db->get_first("SELECT interest FROM `bad_debt_recoveries` where id='".$id."'");
		
		$legal_fee=$this->db->get_first("SELECT legal_fee FROM `bad_debt_recoveries` where id='".$id."'");
		
		$contract_variation_fee=$this->db->get_first("SELECT contract_variation_fee FROM `bad_debt_recoveries` where id='".$id."'");
		
		$cheque_dishonoured_fee=$this->db->get_first("SELECT cheque_dishonoured_fee FROM `bad_debt_recoveries` where id='".$id."'");
		
		$termination_fee=$this->db->get_first("SELECT termination_fee FROM `bad_debt_recoveries` where id='".$id."'");
		
		$late_fee=$this->db->get_first("SELECT late_fee FROM `bad_debt_recoveries` where id='".$id."'");
		
		$late_interest=$this->db->get_first("SELECT late_interest FROM `bad_debt_recoveries` where id='".$id."'");
		
		$acceptance_fee=$this->db->get_first("SELECT acceptance_fee FROM `bad_debt_recoveries` where id='".$id."'");
		
		$account_number=$this->db->get_first("SELECT account_number FROM `bad_debt_recoveries` where id='".$id."'");
		
		
		
		$search = array("{amount}", "{date}", "{company}", "{company_address}", "{account_number}", "{borrower}",
		"{P}",
		"{I}",
		"{LF}",
		"{CVF}",
		"{GF}",
		"{TF}",
		"{late_fee}",
		"{LI}",
		"{AF}",
		"{os_total}",
		"{PF}",
		);
		
		$replace = array($amount, $sms_date, $company, $company_address, $account_number, $borrower_name,
		$principal,
		$interest,
		$legal_fee,
		$contract_variation_fee,
		$cheque_dishonoured_fee,
		$termination_fee,
		$late_fee,
		$late_interest,
		$acceptance_fee,
		$os_total,
		$pf,
		);
		$message = str_replace($search, $replace, $message);
		$return .= "<p>WhatsApp Message</p>";
		$return .= "<textarea rows=\"4\" cols=\"100\" style=\"height:100px;\">".$message."</textarea><br>";
		flash_message("info", $return);
		goback();
		
						
						
						
					
		
	}
	function get_context_menu($c)
	{
		$temp_context_menu = $this->context_menu;

		//remove menu
		if($this->rset[$c]['email'] == '')
		{
			
			unset($this->context_menu['email_receipts']);
		}
		
		$context_menu =  $this->__call('get_context_menu', array($c));
		
		//bring back original context menu.
		$this->context_menu = $temp_context_menu;
		
		return $context_menu;
	}
	
	function update_email_log($log){
		//array('id'=>$id,  'borrower_id'=>$borrower_id, 'repayments', 'sent_at'=>date('Y-m-d H:i:s'), 'log'=>'success: '."Customer Statement emailed to $email.", 'status'=>'1')

		$sql="insert into email_log (borrower_id, controller, reference_id, status, log, date_sent, sent_at) values('".$log['borrower_id']."','bad_debt_recovery', '".$log['id']."', '".$log['status']."', '".$log['log']."', '".date('Y-m-d')."', NOW())";
		$this->db->query($sql);
	}
	
}
//End
