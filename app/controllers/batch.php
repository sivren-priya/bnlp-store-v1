<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	repayment Module
	
*/
class batch extends form
{
	function test($params){
		return "done";
	}
	function job($params){
	
	try {
		
		// Undefined | Multiple Files | $_FILES Corruption Attack
		// If this request falls under any of them, treat it invalid.
		if (
			!isset($_FILES['upfile']['error']) ||
			is_array($_FILES['upfile']['error'])
		) {
			throw new RuntimeException('Invalid parameters.');
		}

		// Check $_FILES['upfile']['error'] value.
		switch ($_FILES['upfile']['error']) {
			case UPLOAD_ERR_OK:
				break;
			case UPLOAD_ERR_NO_FILE:
				throw new RuntimeException('No file sent.');
			case UPLOAD_ERR_INI_SIZE:
			case UPLOAD_ERR_FORM_SIZE:
				throw new RuntimeException('Exceeded filesize limit.');
			default:
				throw new RuntimeException('Unknown errors.');
		}

		// You should also check filesize here. 
		if ($_FILES['upfile']['size'] > 1000000) {
			throw new RuntimeException('Exceeded filesize limit.');
		}

		// DO NOT TRUST $_FILES['upfile']['mime'] VALUE !!
		// Check MIME Type by yourself.
		$finfo = new finfo(FILEINFO_MIME_TYPE);
		$mimes = array('application/vnd.ms-excel','text/plain','text/csv','text/tsv');
		if(in_array($_FILES['upfile']['type'],$mimes)){
		  // do something
		} else {
		  throw new RuntimeException('Invalid file format.');
		}		
		/*
		if (false === $ext = array_search(
			$finfo->file($_FILES['upfile']['tmp_name']),
			array(
				'jpg' => 'application/vnd.ms-excel',
				'png' => 'image/png',
				'gif' => 'image/gif',
				'csv' => 'text/csv',
			),
			true
		)) {
			throw new RuntimeException('Invalid file format.');
		}
		*/
		// You should name it uniquely.
		// DO NOT USE $_FILES['upfile']['name'] WITHOUT ANY VALIDATION !!
		// On this example, obtain safe unique name from its binary data.
		$file_name='tmp/import_'.time().'_.csv';
		if (!move_uploaded_file($_FILES['upfile']['tmp_name'],$file_name)) {
			$this->api_reply('error' , 'Failed to move uploaded file.');
		}else{
			$row = 0;
			$o = $this->load->controller("repayment");
			if (($handle = fopen($file_name, "r")) !== FALSE) {
				while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
					$row++;
					if($row==1) continue;
					$book_id = $this->db->get_first("SELECT id FROM books WHERE name='".$data[3]."'");
					$payment_type_id = $this->db->get_first("SELECT id FROM payment_types WHERE name='".$data[4]."'");
					$payer_type_id = $this->db->get_first("SELECT id FROM payer_types WHERE name='".$data[5]."'");
					$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE account_number='".$data[0]."'");
					$application_id = $this->db->get_first("SELECT application_id FROM disbursements WHERE account_number='".$data[0]."'");
					
					$json = $o->calculate_repayment($application_id, date('Y-m-d',strtotime($data[2])));
					$json=json_decode($json);
					//$site_url = site_url();
					//$json=file_get_contents("$site_url/repayment/calculate_repayment_from_disbursement?disbursement_id=$disbursement_id&date=".date('d-m-Y',strtotime($data[2])));
					if($data[16] > $json->interest){
						$principal=$data[16]-$json->interest;
						$interest=$json->interest;
					
					}else{
						$principal=0;
						$interest=$data[16];
					
					}
					//$this->api_reply('succes' ,$amount.'===='. $json->interest);
					//die();
					
					$sql="insert into repayment_batch (disbursement_id, application_id, account_number, receipt_number, date, book_id, payment_type_id, payer_type_id, remarks, principal, interest, legal_fee, contract_variation_fee, cheque_dishonoured_fee, termination_fee, late_fee, late_interest, acceptance_fee, amount, date_added) values
														('$disbursement_id','$application_id', '".$data[0]."', '".$data[1]."', '".date('Y-m-d',strtotime($data[2]))."', '".$book_id."', '".$payment_type_id."', '".$payer_type_id."', '".$data[6]."', '".$principal."', '".$interest."', '0', '0', '0', '0', '0', '0', '0', '".$data[16]."', '".date('Y-m-d')."' )";
					/*										
					$sql="insert into repayment_batch (disbursement_id, application_id, account_number, receipt_number, date, book_id, payment_type_id, payer_type_id, remarks, principal, interest, legal_fee, contract_variation_fee, cheque_dishonoured_fee, termination_fee, late_fee, late_interest, acceptance_fee, amount, date_added) values
														('$disbursement_id','$application_id', '".$data[0]."', '".$data[1]."', '".date('Y-m-d',strtotime($data[2]))."', '".$book_id."', '".$payment_type_id."', '".$payer_type_id."', '".$data[6]."', '".$data[7]."', '".$data[8]."', '".$data[9]."', '".$data[10]."', '".$data[11]."', '".$data[12]."', '".$data[13]."', '".$data[14]."', '".$data[15]."', '".$data[16]."', '".date('Y-m-d')."' )";
														
					*/
					//print $sql; die();
					$this->db->query($sql);									
				}
				fclose($handle);
			}			
			//$sql = "INSERT INTO payment_schedule(application_id, disbursement_id, date, principal, interest, amount) VALUES $values";
			//$this->db->query($sql);
		}
		$row=$row-1;
		$this->api_reply('succes' , $row .' records added for processing.');

	} catch (RuntimeException $e) {

		$this->api_reply('error' , $e->getMessage());

	}
			
		$this->api_reply('succes' , 'done');
	}

	function add_repayment()
	{
		$email_message='';
		$sql="select *  from repayment_batch where processing_status=1";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				foreach($r as $key=>$value){
					$_POST[$key]=$value;
				}
			$repayment_batch_id=$r['id'];	
			$return='';	
			$errors=array();
			$repayment_data = array(
				'disbursement_id' => P("disbursement_id"), 
				
				'receipt_number' => P("receipt_number"), 
				'date' => P("date"), 
				'book_id' => P("book_id"), 
				'payment_type_id' => P("payment_type_id"), 
				'transaction_number' => P("transaction_number"), 
				'payer_type_id' => P("payer_type_id"), 
				'remarks' => P("remarks"), 

				'principal' => P("principal"), 
				'interest' => P("interest"), 
				'compound_interest' => P("compound_interest"), 
				'late_fee' => P("late_fee"), 
				'late_interest' => P("late_interest"), 
				'legal_fee' => P("legal_fee"), 
				'acceptance_fee' => P("acceptance_fee"), 
				'contract_variation_fee' => P("contract_variation_fee"), 
				'cheque_dishonoured_fee' => P("cheque_dishonoured_fee"), 
				'termination_fee' => P("termination_fee"), 
				'renewal_fee' => P("renewal_fee"), 
				'permit_fee' => P('legal_fee')+P('acceptance_fee')+P('contract_variation_fee')+P('cheque_dishonoured_fee')+P('termination_fee')+P('renewal_fee')+P('late_fee'), 
				'amount' => P("amount"), 
				'vt_user_id' => session_get('uid'), 
			);
			$this->db->query("UPDATE repayment_batch SET processing_status = '0' WHERE id =".$r['id']);
			 //print_r($repayment_data);
			 //die();
			if(!get_option('enable_negative_values_for_repayments'))
			{
				$fees = array(
					'principal' => 'Principal', 'interest' => 'Interest', 'legal_fee' => 'Legal Fee', 'acceptance_fee' => 'Acceptance Fee', 
					'contract_variation_fee' => 'Contract Var', 'cheque_dishonoured_fee' => 'Cheque/GIRO', 'termination_fee' => 'Termination Fee',
					'late_fee' => 'Late Fee', 'late_interest' => 'Late Interest'
				);
				$neg_fields = '';
				foreach($fees as $k => $v)
				{
					//check if negative value
					if(floatval(P($k)) < 0) $neg_fields .= "$v, ";
				}
				if($neg_fields)
					$errors[] = "No negative values allowed to the ff.: " . rtrim($neg_fields, ', ') . '.';
			}
			/*
			--- end of code
			*/
			
			$disbursement_id = $this->db->mres($repayment_data['disbursement_id']);
			$borrower_type_id = $this->db->get_first("SELECT b.borrower_type_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id' ");
			
			//prevent amount breakdown failure
			if(round($repayment_data['amount'], 2) != round($repayment_data['principal']+$repayment_data['interest']+$repayment_data['legal_fee']+$repayment_data['contract_variation_fee']+$repayment_data['cheque_dishonoured_fee']+$repayment_data['termination_fee']+$repayment_data['late_interest']+$repayment_data['late_fee']+$repayment_data['renewal_fee']+$repayment_data['acceptance_fee'], 2))
				$errors[] = "Total amount is flawed.";

			if(!$repayment_data['amount'])
				$errors[] = "Amount cannot be 0.";
			if(!$repayment_data['date'])
				$errors[] = "Date Required";
			if(!$repayment_data['book_id'])
				$errors[] = "Book Required";
			if(!$repayment_data['payment_type_id'])
    			$errors[] = "Payment type required.";
    		// if(!$repayment_data['receipt_number'])
    		// 	$errors[] = "Receipt Number required.";
    		if(!month_check_for_date(iso_date($repayment_data['date'] , get_option('date_input_format' , '%d-%m-%Y'))))
				$errors[] = "Cannot use the date you have specified. The date is locked for any entry.";
			if($this->db->get_first("SELECT COUNT(id) FROM disbursements WHERE id = '".$repayment_data['disbursement_id']."' AND status != '0'")>0)
				$errors[] = "Cannot add repayments for loans which are closed or bad.";

			if($repayment_data['receipt_number'] AND $this->db->get_first("SELECT id FROM repayments WHERE receipt_number = '".$repayment_data['receipt_number']."' AND deleted = 0"))
			{
				$repayment_data['receipt_number'] = $this->get_next_receipt_number(true);
				$return .= "<p class=\"green\">Receipt Number automatically incremented to <strong>{$repayment_data['receipt_number']}</strong> because the one you entered was already taken</p>";
			}else{
				$repayment_data['receipt_number'] = $this->get_next_receipt_number(true);
			}

			$payment_type = $this->db->get_first("SELECT name FROM payment_types WHERE id = '".$this->db->mres($repayment_data['payment_type_id'])."'");
			if($payment_type == "Cash" && iso_date($repayment_data['date'] , get_option('date_input_format' , '%d-%m-%Y')) != date('Y-m-d') && !is_admin() && get_option("only_allow_same_day_cash_repayments"))
				$errors[] = "Cash repayments must use current date ".iso_date($repayment_data['date'] , get_option('date_input_format' , '%d-%m-%Y'));
			
			if(P('close_loan'))
			{
				$due_principal = $this->db->get_first("SELECT d.amount - SUM(principal) FROM disbursements d LEFT JOIN repayments r ON d.id = r.disbursement_id WHERE d.id = '$disbursement_id' AND r.deleted = 0");
				if(P('principal') < $due_principal)
					$errors[] = "Cannot close loan. Principal not fully paid.";
			}
			
			#Checking the principal - should not be more than the due principal.
			$principal = round($repayment_data['principal'], 2);
			$paid = round($this->db->get_first("SELECT SUM(principal) FROM repayments WHERE disbursement_id = '$disbursement_id' AND cheque_dishonour != '1' AND deleted = 0"), 2);
			$disbursement_principal = round($this->db->get_first("SELECT amount FROM disbursements WHERE id = '$disbursement_id'"), 2);
			$due_principal = round($disbursement_principal - $paid, 2);
		
			if($principal > $due_principal)
			{
				$diff = $due_principal - $principal;
				$errors[] = "Principal Specified is more than the due principal(\$$due_principal).";
			}
			
			if(strtotime($repayment_data['date']) > strtotime(date("Y-m-d")))
				$errors[] = "You cannot select future dates for repayments.";
			
			$disbursement_date = $this->db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
			if(strtotime($repayment_data['date']) < strtotime($disbursement_date))
				$errors[] = "You cannot select dates older than the disbursement date for repayments.";

			if(strtotime($disbursement_date) >= strtotime("2015-10-01") && $borrower_type_id != '2' && !get_option("disable_arf_validations"))
			{
				$total_ifee = $repayment_data['interest'] + $repayment_data['late_interest'] + $repayment_data['late_fee'] + $repayment_data['acceptance_fee'];
				$iprofits = $this->db->get_first("SELECT SUM(late_interest+late_fee+interest+acceptance_fee) FROM repayments WHERE disbursement_id = '$disbursement_id' AND deleted = 0");
				if($disbursement_principal < $iprofits + $total_ifee)
				{
					$errors[] = "Late Fee+Late Interest+Interest collections+Administrative Fee combined ($total_ifee specified and $iprofits already paid) cannot exceed loan amount ($disbursement_principal).";
				}
			}
			
			if(!count($errors))
			{
				
				$book_id = $this->db->mres($repayment_data['book_id']);
				$repayment_data['application_id'] = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '$disbursement_id'");
				$repayment_data['account_number'] = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");
				$repayment_data['date'] = iso_date($repayment_data['date'] , get_option('date_input_format' , '%d-%m-%Y'));
				$repayment_data['voucher_number'] = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1;
				
				// die(print_r($repayment_data));
				if(!$this->db->insert("repayments", $repayment_data))
				{
					$errors[] = "Could not create repayment entry - ".$this->db->last_query()." - ".$this->db->error_message();
				}
				else
				{
					$last_repayment_id = $this->db->get_last_insert_id();
					if(get_option('enable_audit_log') == 1) Audit_info::add('last_insert_id' , $last_repayment_id);
					
					update_payment_due($disbursement_id);
					set_outstanding_principals($disbursement_id);
				
					if(!create_repayment_vouchers($last_repayment_id))
					{
						$errors[] = "Failed to create repayment vouchers for repayment ID $last_repayment_id - ".$this->db->last_query()." - ".$this->db->error_message();
					}
					
					#edit future PS if its a REST SCHEDULE loan
					if($this->db->get_first("SELECT icm.name FROM repayments r LEFT JOIN disbursements d ON r.disbursement_id = d.id LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id WHERE r.id = '$last_repayment_id'") == "Rest Schedule" && $repayment_data['principal'] > 0.00 && !get_option('disable_rs_loan_principal_adjustment_on_repayment'))
					{
						adjust_rs_installments($last_repayment_id);
					}
				}
			}
			if(count($errors))
			{
				$repayment_data['receipt_number']='';
				if(get_option('enable_audit_log') == 1) Audit_info::add('notice' , "failed");
				$return .= "<p class=\"red\">".implode("<br />", $errors)."</p>";
			}
			else
			{
				$return .= "<p class=\"green\">Repayment Created Successfully. <a href='".site_url("repayment/print_pdf/$last_repayment_id")."' target='_blank'>Print Receipt</a></p>";
				
				#Skip payment schedule if asked to
				$skip_payment_schedule_id = P("skip_payment_schedule_id");
				if($skip_payment_schedule_id)
				{
					$new_ps_date = iso_date(P("new_ps_date"), get_option('date_input_format' , '%d-%m-%Y'));
					if($this->db->get_first("SELECT id FROM payment_schedule WHERE id = '$skip_payment_schedule_id' AND skip = '0' AND deleted = 0"))
					{
						$o = $this->load->controller("payment_schedule");
						$o->create_new_installment($skip_payment_schedule_id, 0, $new_ps_date);
						$return .= $this->message->get_session_messages();
					}
				}
				
				#Close the loan in case of final repayment
				$closed_loan = false;
				if(P('close_loan'))
				{
					if($this->db->query("UPDATE disbursements SET status = '1' WHERE id = '$disbursement_id'"))
					{
						$closed_loan = true;
						$return .= "<p class=\"green\">Loan closed successfully after final repayment</p>";
					}
					else
					{
						$return .= "<p class=\"red\">Failed to close the loan after final repayment</p>";
					}
				}

				#Submit to MLCB
				if(get_option("enable_mlcb_integration"))
				{
					
					$o = $this->load->controller("repayment");
					$_POST['id']=array($last_repayment_id);
					if($closed_loan) $o->is_closed_loan = true;
					$message = $o->submit_to_mlcb($last_repayment_id, false, false, false);
					//log_message('debug', __METHOD__ . "UPDATE repayment_batch SET processing_comments = '$message', processing_status = '0' WHERE id =".$repayment_batch_id);
					//$this->db->query("UPDATE repayment_batch SET processing_comments = '$message', processing_status = '0' WHERE id =".$repayment_batch_id);
					$return .= "<p>$message</p>";
				}else{
					
				}

				#Declare goodwill in case of < 0.04 cents
				if(P('declare_goodwill'))
				{
					$o = $this->load->controller("disbursement");
					$result = $o->declare_bad_debt($disbursement_id, "goodwill", "", false);
					$return .= "<p>$result</p>";
				}
			}
			//die($return);
			if($return==''){
				$return='Success';
			}
			//log_message('debug', __METHOD__ . "UPDATE repayment_batch SET processing_comments = '$return', processing_status = '0' WHERE id =".$repayment_batch_id);
			$this->db->query("UPDATE repayment_batch SET processing_comments = '".base64_encode($return)."', processing_status = '0' WHERE id =".$repayment_batch_id);
			
			$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");
			$email_message.="<tr><td>".$account_number."</td><td>".$repayment_data['receipt_number']."</td><td>".$return."</td></tr>";
		}
		if(get_option('payment_api_notification_email')){
			$profile_id = get_option('default_email_profile', "1");
			$subject="Repayment API processing response.";
			$message="<table width='100%' border='1'>
			<tr><td>Account No.</td><td>Receipt Number</td><td>Message</td></tr>
			$email_message
			</table>";
			$this->send_email( $profile_id , $subject , $message , get_option('payment_api_notification_email'));
		}
	}
}
	

	function api_reply($type , $message)
	{
		//log_message('info' , 'api_reply');
		
		//Prepare XML for rset
		$xml = new DOMDocument('1.0', 'UTF-8');
		
		//Wrapper of all rows is the resultset
		$response = $xml->createElement('response');
		$response = $xml->appendChild($response);
		
		$m = $xml->createElement('status' , $type);
		$response->appendChild($m);
		
		$m = $xml->createElement('message' , $message);
		$response->appendChild($m);
		
		//get the xml output
		$xml_output = $xml->saveXML();
		
		//log_message('info' , $xml_output);
		die($xml_output);
	}
	
	function __construct()
	{
		parent::form('repayments');
		load_helper("loan");
		load_helper("voucher");
		
		$this->set_config('disable_add' , 1);

		define('AJAX', false);
		/*
		$this->context_menu['print_pdf'] = array('label' => 'Print Receipt', 'link' => 'repayment/print_pdf/{id}');
		$this->context_menu['email_pdf'] = array('label' => 'Email Receipt', 'link' => 'repayment/email_pdf/{id}');
		$this->context_menu['print_discharge_letter'] = array('label' => 'Print Discharge Letter', 'link' => 'disbursement/print_discharge_letter/{did}');
		$this->context_menu['send_discharge_email'] = array('label' => 'Send Discharge Email', 'link' => 'disbursement/send_discharge_email/{did}');

		if(get_option("enable_mlcb_integration"))
			$this->bulk_action['submit_to_mlcb'] = array('label' => 'Submit to MLCB');
		*/	
		$view_fields = array( 
							//'id' => array('class' => 'auto', 'link' => 'repayment/detailed_view/{id}'),
							'receipt_number' => array('class' => 'auto', 'link' => 'batch/detailed_view/{id}', 'label' => "R No."),
							'account_number' => array('class' => 'auto', 'label' => 'ACCOUNT'), 
							'date' => array('class' => 'auto', 'type'=>'date'),
							'processing_status' => array('class' => 'auto',  'label'=>'Status'),
							'processing_comments' => array('class' => 'auto',  'label'=>'Message'),
							'remarks_exists' => array('class' => 'auto', 'label'=>'Remarks'), 
							'book' => array('class' => 'auto'),
							'paid_by' => array('class' => 'auto'),
							'principal' => array('class' => 'auto', 'type' => 'currency') , 
							'interest' => array('class' => 'auto', 'type' => 'currency') ,
							'acceptance_fee' => array('class' => 'auto', 'type' => 'currency', 'label'=>'AF') ,
							'late_interest' => array('class' => 'auto', 'type' => 'currency', 'label'=>'LI') ,
							'late_fee' => array('class' => 'auto', 'type' => 'currency', 'label'=>'LF') ,  
							'permit_fee' => array('class' => 'auto', 'type' => 'currency'),
							'amount' => array('class' => 'auto', 'type' => 'currency'),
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
							'date_added' => array('type' => 'date'),
							);
		if(get_option("enable_mlcb_integration")) $view_fields_a['mlcb_ref_notes'] = array('label' => 'MLCB Notes', 'class' => 'auto');
		$this->set_view_fields_a($view_fields_a);
		
		$where_clause = array();
		if(get_option("hide_bad_debt_and_goodwill_repayments"))
			$where_clause[] = "b1.name NOT IN('Bad Debt Book', 'Goodwill Book')";
		
		$where_clause[] = "r.deleted = 0";

		$this->view_code = array(
								'select' => array(
												'r.*',
												'receipt_number1' => 'convert(r.receipt_number, decimal)',
												'did' => 'd.id', 
												'borrower' => 'b.name', 
												'borrower_id' => 'b.id', 
												'uid' => 'b.uid', 
												'annual_income' => 'd.borrower_annual_income',
												'book' => 'b1.name', 
												'paid_by' => 'payt.name', 
												'r.amount', 
												'permit_fee', 
												//'followup' => 'IF(followup_date != "0000-00-00", "Followup", "")', 
												//'due' => 'IF(followup_date != "0000-00-00", followup_date, due_date)', 
												//'agent_id' => 'ap.agent_id', 
												'agent' => 'a.name', 
												'loan_date' => 'd.date', 
												'application_id' => 'ap.id', 
												'disbursement' => 'd.id', 
												'vt_user_id' => 'ap.vt_user_id', 
												'payment_type' => 'pt.name', 
												'status' => "CASE d.status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END", 
												'profit' => 'r.amount - r.principal', 
												'remarks_exists' => "IF(LENGTH(r.remarks) > 0, 'Yes', '')", 
												'remarks_text' => 'r.remarks', 
												'creator' => "CONCAT(vu1.first_name, ' ', vu1.last_name)", 
												'mlcb_ref_no' => "(SELECT dp_ref FROM dp_ref_log WHERE module = 'repayment' AND reference_id = r.id ORDER BY id DESC LIMIT 1)", 
												'mlcb_ref_notes' => "(SELECT notes FROM dp_ref_log WHERE module = 'repayment' AND reference_id = r.id ORDER BY id DESC LIMIT 1)", 
												'mlcb_ref_id' => "(SELECT id FROM dp_ref_log WHERE module = 'repayment' AND reference_id = r.id ORDER BY id DESC LIMIT 1)", 
												) ,
									
								'from' => "repayment_batch r ",
								'master' => 'r', 
								'join' => array(
									'applications ap ON r.application_id=ap.id',
									'disbursements d ON r.disbursement_id=d.id',  
									'borrowers b ON ap.borrower_id = b.id', 
									'payment_types pt ON r.payment_type_id = pt.id', 
									'books b1 ON b1.id = r.book_id', 
									'vt_users vu ON ap.vt_user_id = vu.id', 
									'agents a ON a.vt_user_id=ap.vt_user_id', 
									'payer_types payt ON r.payer_type_id=payt.id', 
									//"vt_audit_log val ON r.id = val.last_insert_id AND val.controller = 'repayment' AND val.method = 'add'", 
									'vt_users vu1 ON r.vt_user_id = vu1.id'
								), 
								'where' => 
									//"r.skip != '1'", 
									//"d.status = '0' "
									//"b1.name NOT IN('Bad Debt Book', 'Goodwill Book')", 
									$where_clause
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
		
		if(get_option('enable_bad_good_books_in_dropdown'))
			$book_hash = $this->db->get_hash("SELECT id, name FROM books WHERE Bank = '1' $agent_clause");
		else
			$book_hash = $this->db->get_hash("SELECT id, name FROM books WHERE Bank = '1' AND name NOT IN('Bad Debt Book', 'Goodwill Book') $agent_clause");
		
		$input_fields = array(
							array(
								array(
									'receipt_number', 
									'application_id' => array(
										'type' => 'list' ,
										'data_set' => $this->account_numbers() ,
										'label' => 'Account No.',
										'rules' => 'required', 
									),
									'disbursement_id'=> array(
										'label'=>'Disbursement', 
									),
									'book_id' => array(
										'type'=>'list', 
										'data_set' => $book_hash, 
										'label'=>'Book', 
										'has_first' => array('0', 'Select'), 
										'rules' => 'required', 
										'buttons' => '',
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
									//'renewal_fee',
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
									'amount',
								),  
								'Message' => array(
									'processing_comments',
								),
								'Print' => array(
									'close_loan' => array(
										'type' => 'boolean', 
										'intable' => 'no', 
										'width' => '4', 
									),
								)
							)
						);
		// if($_GET['show_acceptance_fee'] || get_option("enable_acceptance_fee"))
		// 	$input_fields[0]['Fees'][] = "acceptance_fee";
		if($_GET['show_old_fees'] || get_option("show_old_fees"))
		{
			$input_fields[0]['Fees'][] = "renewal_fee";
			//$input_fields[0]['Fees'][] = "acceptance_fee";
		}

		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('teacher' => 'repayment_id');
		
		if(session_get('username') != "superadmin" && session_get('username'))  $this->enable_ro('vt_user_id');
	}
	function process_view_data()
	{
		
		foreach($this->rset as &$row)
		{
			if($row['processing_comments'] == ""){
				//$row['processing_comments'] = "<span href='#' class='show_remarks greentext' data-title='Success'>Success</span>";
			}else{
				//$row['processing_comments'] = "<span href='#' class='show_remarks redtext' data-title='".htmlentities($row['processing_comments'], ENT_QUOTES)."'>Failed</span>";
			}
			$row['processing_comments'] = "<span href='#' class='show_remarks redtext' >".base64_decode($row['processing_comments'])."</span>";
			if($row['processing_status'] == 1){
				$row['processing_status'] = "Queued";
			}else{
				$row['processing_status'] = "Proccessed";
			}
		}
		
		$this->__call('process_view_data');
	}
	
	//For account_number dropdown
	function account_numbers($type='edit')
	{
		ini_set('memory_limit','256M');
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $where[] = "a.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		//die(var_dump($where));
		
		if($type=='add') 
		{ 
			$where[] = "d.status = 0"; 
		}
		if(count($where)) $where = "WHERE ".implode(" AND ", $where);
		//echo $where;
		
		$sql = "SELECT a.id as aid, CONCAT(d.account_number, ' - ', b.name) as account_value 
		
		FROM disbursements d 
		LEFT JOIN applications a ON a.id = d.application_id 
		LEFT JOIN borrowers b ON a.borrower_id = b.id 
		
		$where AND a.deleted = 0 
		ORDER BY a.id DESC";
		//echo $sql."<br /><br />";
		$query = $this->db->query($sql);
		//$data[''] = "Select";
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$data[$r['aid']] = $r['account_value'];
			}
		}
		return $data;
	}
	function get_next_receipt_number($return = false, $debug)
	{
		#Receipt number checking - if its occupied - increment it automatically
		if(get_option('auto_receipt_numbering'))
		{
			$sql = "SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_suffix'), ''), '') as rn 
					FROM repayments 
					WHERE book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND 
					amount != acceptance_fee AND 
					receipt_number != ''
				ORDER BY id DESC, date DESC, rn DESC LIMIT 1";
				/*
				$sql = "SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_suffix'), ''), '') as rn 
					FROM repayments 
					WHERE book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND 
					amount != acceptance_fee AND 
					receipt_number != ''
				ORDER BY convert(`receipt_number`, decimal) DESC LIMIT 1";
				*/
			// echo $sql;
			$repayment_number = $this->db->get_first($sql);

			$sql = "SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_suffix'), ''), '') as rn 
					FROM bad_debt_recoveries 
					WHERE book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND 
					receipt_number != ''
				ORDER BY id DESC, date DESC, rn DESC LIMIT 1";
			$bdr_number = $this->db->get_first($sql);
			$number = max($repayment_number, $bdr_number) + 1;
			
			if($debug)
				echo $number;

			$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
			$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");
			
			if(!$return)
				die($receipt_number);
			else
				return $receipt_number;
		}
	}
	
	function send_email($profile_id, $subject, $message, $recipient, $attachments)
	{
		//fetch the profile details
		$result = $this->db->query("SELECT ep.* , ss.host , ss.port , ss.encryption , ss.require_auth , ss.name as smtp_name FROM vt_email_profiles ep LEFT JOIN vt_smtp_servers ss ON ep.smtp_server_id = ss.id WHERE ep.id = '$profile_id'");
		
		if( !$result )
		{
			flash_message('error' , 'Database query error: ' . $this->db->error_message());
			flash_message('info' , 'Query was: ' . $this->db->error_query());
			
			$this->log_db_error();
		}
		
		$r = mysqli_fetch_assoc($result);
		
		$this->load->helper('email2');
		
		// $lender_name = get_option('lender_name');
		// $lender_email = get_option('email');
		
		$options = array(
			'subject' => $subject ,
			'message' => $message ,
			
			'recipient' => $recipient ,
			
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
			) 
		);
		// echo '<pre>', print_r($options, true), '</pre>'; die;
		
		return Email2::send($options);
	}

	
	function repayment($params){
	
		try {
			
			if (empty(P('account_number'))) {
				throw new RuntimeException('Account number missing');
			}
			if (empty(P('date'))) {
				throw new RuntimeException('date is missing');
			}
			if (empty(P('book'))) {
				throw new RuntimeException('book is missing');
			}
			if (empty(P('payment_type'))) {
				throw new RuntimeException('Payment Type is missing');
			}
			if (empty(P('paid_by'))) {
				throw new RuntimeException('Paid by field is missing');
			}
			if (empty(P('amount'))) {
				throw new RuntimeException('Amount field is missing');
			}
			$o = $this->load->controller("repayment");
			//$this->api_reply('succes' , json_encode(P));
			//die();
			$date=explode("/",P('date'));
			$date=$date[2].'-'.$date[1].'-'.$date[0];
			//return $date;
			//$this->api_reply('error' , $date);
			$book_id = $this->db->get_first("SELECT id FROM books WHERE name='".P('book')."'");
			$payment_type_id = $this->db->get_first("SELECT id FROM payment_types WHERE name='".P('payment_type')."'");
			$payer_type_id = $this->db->get_first("SELECT id FROM payer_types WHERE name='".P('paid_by')."'");
			$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE account_number='".P('account_number')."'");
			$application_id = $this->db->get_first("SELECT application_id FROM disbursements WHERE account_number='".P('account_number')."'");
			
			$json = $o->calculate_repayment($application_id, $date);
			$json=json_decode($json);
			if(P('amount') > $json->interest){
				$principal=P('amount')-$json->interest;
				$interest=$json->interest;
			
			}else{
				$principal=0;
				$interest=P('amount');
			
			}
			$receipt='';
			$sql="insert into repayment_batch (disbursement_id, application_id, account_number, receipt_number, date, book_id, payment_type_id, payer_type_id, remarks, principal, interest, legal_fee, contract_variation_fee, cheque_dishonoured_fee, termination_fee, late_fee, late_interest, acceptance_fee, amount, date_added) values
												('$disbursement_id','$application_id', '".P('account_number')."', '".$receipt."', '".$date."', '".$book_id."', '".$payment_type_id."', '".$payer_type_id."', '".P('remarks')."', '".$principal."', '".$interest."', '0', '0', '0', '0', '0', '0', '0', '".P('amount')."', '".date('Y-m-d')."' )";
			$this->db->query($sql);									
			$last_inserted_id = $this->db->get_last_insert_id();		
			$this->create_repayment($last_inserted_id);
			
			
			$this->api_reply('succes' , 'Repayment entry created.');

		} catch (RuntimeException $e) {

			$this->api_reply('error' , $e->getMessage());

		}
				
			$this->api_reply('succes' , 'done');
	}
	function create_repayment($batch_id)
	{
		$email_message='';
		$sql="select *  from repayment_batch where id=$batch_id";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				foreach($r as $key=>$value){
					$_POST[$key]=$value;
				}
			$repayment_batch_id=$r['id'];	
			$return='';	
			$errors=array();
			$repayment_data = array(
				'disbursement_id' => P("disbursement_id"), 
				
				'receipt_number' => P("receipt_number"), 
				'date' => P("date"), 
				'book_id' => P("book_id"), 
				'payment_type_id' => P("payment_type_id"), 
				'transaction_number' => P("transaction_number"), 
				'payer_type_id' => P("payer_type_id"), 
				'remarks' => P("remarks"), 

				'principal' => P("principal"), 
				'interest' => P("interest"), 
				'compound_interest' => P("compound_interest"), 
				'late_fee' => P("late_fee"), 
				'late_interest' => P("late_interest"), 
				'legal_fee' => P("legal_fee"), 
				'acceptance_fee' => P("acceptance_fee"), 
				'contract_variation_fee' => P("contract_variation_fee"), 
				'cheque_dishonoured_fee' => P("cheque_dishonoured_fee"), 
				'termination_fee' => P("termination_fee"), 
				'renewal_fee' => P("renewal_fee"), 
				'permit_fee' => P('legal_fee')+P('acceptance_fee')+P('contract_variation_fee')+P('cheque_dishonoured_fee')+P('termination_fee')+P('renewal_fee')+P('late_fee'), 
				'amount' => P("amount"), 
				'vt_user_id' => session_get('uid'), 
			);
			$this->db->query("UPDATE repayment_batch SET processing_status = '0' WHERE id =".$r['id']);
			 //print_r($repayment_data);
			 //die();
			if(!get_option('enable_negative_values_for_repayments'))
			{
				$fees = array(
					'principal' => 'Principal', 'interest' => 'Interest', 'legal_fee' => 'Legal Fee', 'acceptance_fee' => 'Acceptance Fee', 
					'contract_variation_fee' => 'Contract Var', 'cheque_dishonoured_fee' => 'Cheque/GIRO', 'termination_fee' => 'Termination Fee',
					'late_fee' => 'Late Fee', 'late_interest' => 'Late Interest'
				);
				$neg_fields = '';
				foreach($fees as $k => $v)
				{
					//check if negative value
					if(floatval(P($k)) < 0) $neg_fields .= "$v, ";
				}
				if($neg_fields)
					$errors[] = "No negative values allowed to the ff.: " . rtrim($neg_fields, ', ') . '.';
			}
			/*
			--- end of code
			*/
			$this->db->query("UPDATE repayment_batch SET processing_comments = '".base64_encode($return)."', processing_status = '0' WHERE id =".$repayment_batch_id);	
			
			$disbursement_id = $this->db->mres($repayment_data['disbursement_id']);
			$borrower_type_id = $this->db->get_first("SELECT b.borrower_type_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id' ");
			
			//prevent amount breakdown failure
			if(round($repayment_data['amount'], 2) != round($repayment_data['principal']+$repayment_data['interest']+$repayment_data['legal_fee']+$repayment_data['contract_variation_fee']+$repayment_data['cheque_dishonoured_fee']+$repayment_data['termination_fee']+$repayment_data['late_interest']+$repayment_data['late_fee']+$repayment_data['renewal_fee']+$repayment_data['acceptance_fee'], 2))
				$errors[] = "Total amount is flawed.";

			if(!$repayment_data['amount'])
				$errors[] = "Amount cannot be 0.";
			if(!$repayment_data['date'])
				$errors[] = "Date Required";
			if(!$repayment_data['book_id'])
				$errors[] = "Book Required";
			if(!$repayment_data['payment_type_id'])
    			$errors[] = "Payment type required.";
    		// if(!$repayment_data['receipt_number'])
    		// 	$errors[] = "Receipt Number required.";
    		if(!month_check_for_date(iso_date($repayment_data['date'] , get_option('date_input_format' , '%d-%m-%Y'))))
				$errors[] = "Cannot use the date you have specified. The date is locked for any entry.";
			if($this->db->get_first("SELECT COUNT(id) FROM disbursements WHERE id = '".$repayment_data['disbursement_id']."' AND status != '0'")>0)
				$errors[] = "Cannot add repayments for loans which are closed or bad.";

			if($repayment_data['receipt_number'] AND $this->db->get_first("SELECT id FROM repayments WHERE receipt_number = '".$repayment_data['receipt_number']."' AND deleted = 0"))
			{
				$repayment_data['receipt_number'] = $this->get_next_receipt_number(true);
				$return .= "<p class=\"green\">Receipt Number automatically incremented to <strong>{$repayment_data['receipt_number']}</strong> because the one you entered was already taken</p>";
			}else{
				$repayment_data['receipt_number'] = $this->get_next_receipt_number(true);
			}

			$payment_type = $this->db->get_first("SELECT name FROM payment_types WHERE id = '".$this->db->mres($repayment_data['payment_type_id'])."'");
			if($payment_type == "Cash" && iso_date($repayment_data['date'] , get_option('date_input_format' , '%d-%m-%Y')) != date('Y-m-d') && !is_admin() && get_option("only_allow_same_day_cash_repayments"))
				$errors[] = "Cash repayments must use current date ".iso_date($repayment_data['date'] , get_option('date_input_format' , '%d-%m-%Y'));
			
			if(P('close_loan'))
			{
				$due_principal = $this->db->get_first("SELECT d.amount - SUM(principal) FROM disbursements d LEFT JOIN repayments r ON d.id = r.disbursement_id WHERE d.id = '$disbursement_id' AND r.deleted = 0");
				if(P('principal') < $due_principal)
					$errors[] = "Cannot close loan. Principal not fully paid.";
			}
			
			#Checking the principal - should not be more than the due principal.
			$principal = round($repayment_data['principal'], 2);
			$paid = round($this->db->get_first("SELECT SUM(principal) FROM repayments WHERE disbursement_id = '$disbursement_id' AND cheque_dishonour != '1' AND deleted = 0"), 2);
			$disbursement_principal = round($this->db->get_first("SELECT amount FROM disbursements WHERE id = '$disbursement_id'"), 2);
			$due_principal = round($disbursement_principal - $paid, 2);
		
			if($principal > $due_principal)
			{
				$diff = $due_principal - $principal;
				$errors[] = "Principal Specified is more than the due principal(\$$due_principal).";
			}
			
			if(strtotime($repayment_data['date']) > strtotime(date("Y-m-d")))
				$errors[] = "You cannot select future dates for repayments.";
			
			$disbursement_date = $this->db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
			if(strtotime($repayment_data['date']) < strtotime($disbursement_date))
				$errors[] = "You cannot select dates older than the disbursement date for repayments.";

			if(strtotime($disbursement_date) >= strtotime("2015-10-01") && $borrower_type_id != '2' && !get_option("disable_arf_validations"))
			{
				$total_ifee = $repayment_data['interest'] + $repayment_data['late_interest'] + $repayment_data['late_fee'] + $repayment_data['acceptance_fee'];
				$iprofits = $this->db->get_first("SELECT SUM(late_interest+late_fee+interest+acceptance_fee) FROM repayments WHERE disbursement_id = '$disbursement_id' AND deleted = 0");
				if($disbursement_principal < $iprofits + $total_ifee)
				{
					$errors[] = "Late Fee+Late Interest+Interest collections+Administrative Fee combined ($total_ifee specified and $iprofits already paid) cannot exceed loan amount ($disbursement_principal).";
				}
			}
			
			if(!count($errors))
			{
				
				$book_id = $this->db->mres($repayment_data['book_id']);
				$repayment_data['application_id'] = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '$disbursement_id'");
				$repayment_data['account_number'] = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");
				$repayment_data['date'] = iso_date($repayment_data['date'] , get_option('date_input_format' , '%d-%m-%Y'));
				$repayment_data['voucher_number'] = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1;
				
				// die(print_r($repayment_data));
				if(!$this->db->insert("repayments", $repayment_data))
				{
					$errors[] = "Could not create repayment entry - ".$this->db->last_query()." - ".$this->db->error_message();
				}
				else
				{
					$last_repayment_id = $this->db->get_last_insert_id();
					if(get_option('enable_audit_log') == 1) Audit_info::add('last_insert_id' , $last_repayment_id);
					
					update_payment_due($disbursement_id);
					set_outstanding_principals($disbursement_id);
				
					if(!create_repayment_vouchers($last_repayment_id))
					{
						$errors[] = "Failed to create repayment vouchers for repayment ID $last_repayment_id - ".$this->db->last_query()." - ".$this->db->error_message();
					}
					
					#edit future PS if its a REST SCHEDULE loan
					if($this->db->get_first("SELECT icm.name FROM repayments r LEFT JOIN disbursements d ON r.disbursement_id = d.id LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id WHERE r.id = '$last_repayment_id'") == "Rest Schedule" && $repayment_data['principal'] > 0.00 && !get_option('disable_rs_loan_principal_adjustment_on_repayment'))
					{
						adjust_rs_installments($last_repayment_id);
					}
				}
			}
			if(count($errors))
			{
				$this->db->query("UPDATE repayment_batch SET processing_comments = '".base64_encode($return)."', processing_status = '0' WHERE id =".$repayment_batch_id);
				$this->api_reply('error' , $return);	
			}
			else
			{
				$return .= "<p class=\"green\">Repayment Created Successfully. <a href='".site_url("repayment/print_pdf/$last_repayment_id")."' target='_blank'>Print Receipt</a></p>";
				
				#Skip payment schedule if asked to
				$skip_payment_schedule_id = P("skip_payment_schedule_id");
				if($skip_payment_schedule_id)
				{
					$new_ps_date = iso_date(P("new_ps_date"), get_option('date_input_format' , '%d-%m-%Y'));
					if($this->db->get_first("SELECT id FROM payment_schedule WHERE id = '$skip_payment_schedule_id' AND skip = '0' AND deleted = 0"))
					{
						$o = $this->load->controller("payment_schedule");
						$o->create_new_installment($skip_payment_schedule_id, 0, $new_ps_date);
						$return .= $this->message->get_session_messages();
					}
				}
				
				#Close the loan in case of final repayment
				$closed_loan = false;
				if(P('close_loan'))
				{
					if($this->db->query("UPDATE disbursements SET status = '1' WHERE id = '$disbursement_id'"))
					{
						$closed_loan = true;
						$return .= "<p class=\"green\">Loan closed successfully after final repayment</p>";
					}
					else
					{
						$return .= "<p class=\"red\">Failed to close the loan after final repayment</p>";
					}
				}

				#Submit to MLCB
				if(get_option("enable_mlcb_integration"))
				{
					
					$o = $this->load->controller("repayment");
					$_POST['id']=array($last_repayment_id);
					if($closed_loan) $o->is_closed_loan = true;
					$message = $o->submit_to_mlcb($last_repayment_id, false, false, false);
					//log_message('debug', __METHOD__ . "UPDATE repayment_batch SET processing_comments = '$message', processing_status = '0' WHERE id =".$repayment_batch_id);
					//$this->db->query("UPDATE repayment_batch SET processing_comments = '$message', processing_status = '0' WHERE id =".$repayment_batch_id);
					$return .= "<p>$message</p>";
				}else{
					
				}

				#Declare goodwill in case of < 0.04 cents
				if(P('declare_goodwill'))
				{
					$o = $this->load->controller("disbursement");
					$result = $o->declare_bad_debt($disbursement_id, "goodwill", "", false);
					$return .= "<p>$result</p>";
				}
				$this->db->query("UPDATE repayment_batch SET processing_comments = '".base64_encode($return)."', processing_status = '0' WHERE id =".$repayment_batch_id);
				$this->api_reply('succes' , $repayment_data['receipt_number']);

			
			}
		}
	}
}
	
	
}
//End
