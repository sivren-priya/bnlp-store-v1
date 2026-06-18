<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	payment_schedule Module
	
*/
class payment_schedule extends form
{
	function __construct()
	{
		parent::form('payment_schedule');
		load_helper("loan");
		
		//$this->set_config('disable_edit' , 1);
		//$this->set_config('disable_delete' , 1);
		define('AJAX', false);
		
		$this->bulk_action['create_followup'] = array(
				'label' => 'Create Followup' ,
				'form' => array(
					'next_call_date' => array('type' => 'date'),
					'action_code_id' => array(
						'type'=>'dropdown', 
						'dropdowndata'=>array('action_code_id', 'action_codes', 'id', 'name', 'name'), 
						'label'=>'Action Code', 
						'buttons'=>array(),
					),
					'remarks' => array('type' => 'multitext'),
				)
			);
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'account_number'=> array('class' => 'auto', 'label' => 'Account', 'link' => 'application/detailed_view/{apid}'), 
							'date' => array('class' => 'auto', 'type'=>'date'), 
							'borrower' => array('link' => 'borrower/detailed_view/{borrower_id}', 'label' => 'Customer'), 
							'payment_frequency' => array('class' => 'auto', 'label' => 'Payment Freq'), 
							'agent' => array('class' => 'auto', 'distinction' => 'true'), 
							'principal' => array('class' => 'auto', 'type' => 'currency') , 
							'interest' => array('class' => 'auto', 'type' => 'currency') , 
							'contract_variation_fee' => array('class' => 'auto', 'type' => 'currency', 'label' => 'CV Fee') , 
							'late_fee' => array('class' => 'auto', 'type' => 'currency') , 
							'late_interest' => array('class' => 'auto', 'type' => 'currency') , 
							'other_fees' => array('class' => 'auto', 'type' => 'currency') , 
							'amount' => array('class' => 'auto', 'type' => 'currency', 'link' => 'payment_schedule/detailed_view/{id}') , 
							'status' => array('class' => 'auto'), 
							);
		$this->set_view_fields($view_fields);
		
		$view_fields_a = array( 
							'disbursement_id' => array('class' => 'auto', 'label' => 'DISB ID'),
							//'account_number' => array('class' => 'auto', 'label' => 'ACCOUNT'), 
							'loan_status', 
							'termination_fee', 
							'cheque_dishonour_fee', 
							'renewal_fee', 
							'legal_fee', 
							);
		$this->set_view_fields_a($view_fields_a);
		
		$this->view_code = array(
								'select' => array(
												'ps.*',
												'other_fees' => "ps.termination_fee + ps.cheque_dishonour_fee + ps.contract_variation_fee + ps.renewal_fee + ps.legal_fee + ps.late_fee", 
												'apid' => 'ap.id', 
												'borrower' => 'b.name', 
												'borrower_id' => 'b.id',
												'vt_user_id' => 'ap.vt_user_id', //for row level ownership
												'account_number' => 'd.account_number', 
												'agent' => 'ag.name', 
												'payment_frequency' => 'tf.name', 
												'status' => "CASE skip WHEN '1' THEN 'Skipped' WHEN '2' THEN 'Inactive' END", 
												'loan_status' => "CASE d.status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END", 
												) ,
									
								'from' => "payment_schedule ps ",
								'master' => 'ps', 
								'join' => array(
									'disbursements d ON ps.disbursement_id = d.id', 
									'applications ap ON ap.id = d.application_id', 
									'borrowers b ON b.id = ap.borrower_id', 
									'vt_users vu ON ap.vt_user_id = vu.id', 
									'agents ag ON vu.id = ag.vt_user_id', 
									'time_frequencies tf ON d.payment_frequency_id = tf.id', 
									), 
								'where' => array(
									//"skip != '2'", 
									//"d.status = '0' AND b.blacklisted = '0'", 
									"ps.deleted = 0"
									), 
								);
		
		$input_fields = array(
							array(
								array(
									/*'disbursement_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('disbursement_id', 'disbursements', 'id', array('id', 'account_number'), 'id'), 
										'label'=>'Disbursement'
									),*/
									'disbursement_id' => array(
										'type' => 'list' ,
										'data_set' => $this->disbursement_list() ,
										'label'=>'Disbursement', 
									),
									'date' => array('type' => 'date'), 
									'principal' => array(),
									'interest' => array(), 
								), 
								'Other fee/amounts' => array(
									'termination_fee' => array('label' => 'Termination'), 
									'cheque_dishonour_fee' => array('label' => 'Chq Dishonour'), 
									'contract_variation_fee' => array('label' => 'Contract Var'), 
									'renewal_fee' => array('label' => 'Renewal'), 
									'legal_fee' => array('label' => 'Legal Fee'), 
									'late_fee' => array('label' => 'Late Fee'), 
								), 
								'Skip Payment' => array(
									'skip' => array(
										'type' => 'boolean', 
										'intable' => 'no', 
										'width' => '4', 
									), 
									'skip_late_fee' => array(
										//'type' => 'numeric', 
										'intable' => 'no', 
										'label' => 'Late Fee Amount', 
									),
									'late_fee_date' => array(
										'type' => 'date', 
										'intable' => 'no', 
										'default' => date('d-m-Y'), 
									),  
									'book_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('book_id', 'books', 'id', 'name', 'name'), 
										'label'=>'Book', 
										'module'=>'book', 
										'class'=>'book', 
										'where'=>"bank='1'", 
										'buttons'=>array(), 
										'intable' => 'no', 
										'width' => '1', 
									),
									'payment_type_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('payment_type_id', 'payment_types', 'id', 'name', 'name'), 
										'label'=>'Payment Type', 
										'buttons'=>array(),
										'intable' => 'no', 
										'width' => '1', 
									),
									'transaction_number' => array('intable'=>'no', 'label' => 'Transaction No.'), 
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('teacher' => 'payment_schedule_id');
		
		if(session_get('username') != "superadmin" && session_get('username')) $this->enable_ro('vt_user_id');
	}
	
	function view() 
	{
		$this->called_method = 'view';
		
		#Conditional filter to work only on view pages to display current date's entries only
		$current_date = date("Y-m-d");
		$this->view_code['where'][] = "ps.date = '$current_date'";
		
		// Display#print_data_table
		$this->print_data_table('view');
		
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
						flash_message( 'error' , $this->db->error_query() );
						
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
	
	function process_data_set()
	{
		$this->data_set['amount'] = $this->get_input('principal')+$this->get_input('interest') + $this->get_input('termination_fee') + $this->get_input('cheque_dishonour_fee') + $this->get_input('contract_variation_fee') + $this->get_input('renewal_fee') + $this->get_input('legal_fee') + $this->get_input('late_fee');
		
		$disbursement_id = $this->get_input('disbursement_id');
		$this->data_set['application_id'] = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '$disbursement_id'");
	}
	
	function do_after_insert($id)
	{
		$disbursement_id = $this->get_input('disbursement_id');
		update_payment_due($disbursement_id);
	}
	
	function do_after_update($id)
	{
		#Data Variables
		$new_id = $id;
		$disbursement_id = $this->get_input('disbursement_id');
		$application_id = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '$disbursement_id'");
		$principal = $this->get_input('principal');
		$interest = $this->get_input('interest');
		$termination_fee = $this->get_input('termination_fee');
		$cheque_dishonour_fee = $this->get_input('cheque_dishonour_fee');
		$contract_variation_fee = $this->get_input('contract_variation_fee');
		$renewal_fee = $this->get_input('renewal_fee');
		$legal_fee = $this->get_input('legal_fee');
		$late_fee = $this->get_input('late_fee');
		$amount = $principal+$interest+$termination_fee+$cheque_dishonour_fee+$contract_variation_fee+$renewal_fee+$legal_fee+$late_fee;
		$date = $old_date = $this->get_input('date');
		$late_fee = $this->get_input('skip_late_fee');
		
		update_payment_due($disbursement_id);
		
		#Create new EMI after last EMI at according interval
		if($this->get_input('skip')=="1")
		{
			$this->create_new_installment($id, $late_fee);
		}
		else
		{
			#Mark existing EMI as NOT-skipped.
			$this->db->query("UPDATE payment_schedule SET skip='0' WHERE id = '$id'");
		}
		
		/*Deprecated on 06072015 
		//UPDATE the GCalendar Entry.
		if(get_option('google_calendar_email') AND get_option('google_calendar_password'))
		{
			$gcal_url = $this->db->get_first("SELECT google_calendar_url FROM payment_schedule WHERE id = '$id'");
		
			//Delete and create new google calendar entry for the the payment due
			$gc = load_class("Gcalendar");
			if($gcal_url)
			{
				if(!$gc->delete_event($gcal_url))
				{
					flash_message("error", "Gcalendar update failed");
				}
			}
			#Gather data of updated payment due or the new payment due created in case of Skip payment.
			$result = $this->db->query("SELECT ps.*, b.name as borrower, hand_phone, home_phone, work_phone, d.account_number, d.amount as loan_amount, d.account_number as account_number 
			FROM payment_schedule ps 
			LEFT JOIN disbursements d ON ps.disbursement_id=d.id 
			LEFT JOIN applications ap ON ap.account_number = d.account_number 
			LEFT JOIN borrowers b ON ap.borrower_id=b.id
		
			WHERE ps.id='$new_id'");
			if(mysqli_num_rows($result) == 1)
			{
				while($r = mysqli_fetch_assoc($result))
				{
					$date = $r['date'];
					$amount = $r['principal']+$r['interest'];
					$description = "
	Account Number: {$r['account_number']}
	Loan Amount: \${$r['loan_amount']}
	Principal: \${$r['principal']}
	Interest: \${$r['interest']}
	Customer: {$r['borrower']}
	Home Phone: {$r['home_phone']}
	Hand Phone: {$r['hand_phone']}
	Work Phone: {$r['work_phone']}
	";
					$edit_url = $gc->create_event("{$r['account_number']} - Repayment Due - \$$amount", $description, "", $date, "10:00", $date, "11:00", "+05:30");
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
		*/
	}
	
	function create_new_installment($ps_id, $skip_late_fee = 0, $new_ps_date='')
	{
		$result = $this->db->query("SELECT * FROM payment_schedule WHERE id = '$ps_id' AND deleted = 0");
		if(mysqli_num_rows($result) == 1)
		{
			$r = mysqli_fetch_assoc($result);
			$disbursement_id = $r['disbursement_id'];
			$application_id = $r['application_id'];
			$principal = $r['principal'];
			$interest = $r['interest'];
			$date = $r['date'];
			$amount = $r['amount'];
			
			//New fees also to be copied
			$late_fee = $r['late_fee'];
			$legal_fee = $r['legal_fee'];
			$renewal_fee = $r['renewal_fee'];
			$contract_variation_fee = $r['contract_variation_fee'];
			$cheque_dishonour_fee = $r['cheque_dishonour_fee'];
			$termination_fee = $r['termination_fee'];
			
		}
		
		if(!$new_ps_date) $date = $this->new_ps_date($application_id);
		else $date = $new_ps_date;
		
		$sql = "INSERT INTO payment_schedule(disbursement_id, application_id, principal, interest, date, amount, late_fee, legal_fee, renewal_fee, contract_variation_fee, cheque_dishonour_fee, termination_fee) VALUES('$disbursement_id', '$application_id', '$principal', '$interest', '$date', '$amount', '$late_fee', '$legal_fee', '$renewal_fee', '$contract_variation_fee', '$cheque_dishonour_fee', '$termination_fee')";
		#Emi Entry
		if($this->db->query($sql))
		{
			flash_message("success", "Payment Due skipped successfully. New Payment Due created due on ".showdate($date, get_option('date_display_format' , '%d-%m-%Y'))); 
			$new_id = $this->db->get_last_insert_id();
			
			#Mark existing EMI as skipped.
			$this->db->query("UPDATE payment_schedule SET skip='1' WHERE id = '$ps_id'");
			
			#Repayment Entry if Late fee is paid for skipping the payment.
			if($skip_late_fee)
			{
				#Data variables
				$late_fee_date = $this->get_input('late_fee_date');
				$book_id = $this->get_input('book_id');
				$payment_type_id = $this->get_input('payment_type_id');
				$transaction_number = $this->get_input('transaction_number');
				$account_number = $this->db->get_first("SELECT account_number from disbursements WHERE id='$disbursement_id'");
				$application_id = $this->db->get_first("SELECT id from applications WHERE account_number='$account_number'");
				$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1;
				$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id='$book_id'");
				$amount = $permit_fee = $skip_late_fee;
				$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications ap WHERE ap.account_number = '$account_number'");
				$ledger_id = $this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower_id'");
				$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id='$book_id'");
				
				if(get_option('auto_receipt_numbering'))
				{
					$number = $this->db->get_first("SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_suffix'), ''), '') as rn FROM repayments WHERE book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND deleted = 0 ORDER BY id DESC, date DESC, rn DESC LIMIT 1") + 1;
					$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
					$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");
		
					while($this->db->get_first("SELECT id FROM repayments WHERE receipt_number = '$receipt_number'"))
					{
						$number++;
						$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
						$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");
					}
				}

				if($this->db->query("INSERT INTO repayments(disbursement_id, application_id, account_number, date, voucher_number, amount, transaction_number, permit_fee, late_fee, payment_type_id, book_id, receipt_number) VALUES('$disbursement_id', '$application_id', '$account_number', '$late_fee_date', '$voucher_number', '$amount', '$transaction_number', '$permit_fee', '$skip_late_fee', '$payment_type_id', '$book_id', '$receipt_number')"))
				{
					$last_repayment_id = $this->db->get_last_insert_id();
					flash_message("success", "Repayment creation for late fee successfull on ".showdate($late_fee_date, get_option('date_display_format' , '%d-%m-%Y')));
					
					#Reset outstanding principals
					set_outstanding_principals($disbursement_id);
					
					#Voucher entry for late fee repayment
					if($this->db->query("INSERT INTO vouchers(date, voucher_number, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id) VALUES('$late_fee_date', '$voucher_number', 'R', 'R', '$last_repayment_id', '$amount', '$borrower_id', '$account_number', '$payment_type_id', '$ledger_id', '$book_ledger_id', '$book_id')"))
					{
						$this->db->query("UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id'");
					}
					else
					{
						flash_message("error", "Voucher Entry Failed");
					}
				}
				else
				{
					flash_message("error", "Repayment creation for late fee failed.");
				}
			}
			else
			{
				//flash_message("info", "No late fee found");
			}
			
			update_payment_due($disbursement_id);
			
			return true;
		}
	}
	
	function new_ps_date($application_id)
	{
		#Payment Interval of the Loan
		$payment_frequency = $this->db->get_first("SELECT tf.name FROM disbursements d LEFT JOIN time_frequencies tf ON d.payment_frequency_id=tf.id WHERE d.application_id = '$application_id'");
		if($payment_frequency == "daily") $addition = "1 day";
		if($payment_frequency == "weekly") $addition = "7 day";
		if($payment_frequency == "bi-weekly") $addition = "14 day";
		if($payment_frequency == "monthly") $addition = "1 month";
		if($payment_frequency == "yearly") $addition = "1 year";
		
		#due_date of last EMI+Interval = Due date of new EMI
		$date = $this->db->get_first("SELECT date + interval $addition FROM payment_schedule ps WHERE application_id = '$application_id' AND ps.deleted = 0 ORDER BY date DESC LIMIT 1");
		
		return $date;
	}
	
	function new_ps_date_ajax($application_id)
	{
		die(showdate($this->new_ps_date($application_id), get_option('date_input_format' , '%d-%m-%Y')));
	}
	
	//For disbursement_list dropdown
	function disbursement_list()
	{
		$query = $this->db->query("
		SELECT d.id as did, CONCAT(d.account_number, ' - ', b.name) as account_value 
		
		FROM disbursements d 
		LEFT JOIN applications a ON a.id = d.application_id 
		LEFT JOIN borrowers b ON a.borrower_id = b.id 
		WHERE a.deleted = 0 
		");
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$data[$r['did']] = $r['account_value'];
			}
		}
		return $data;
	}
	
	function create_followup()
	{
		//die(var_dump($_POST));
		if(P('bulk_action') == "create_followup")
		{
			//var_dump($_POST);
			$ids = $_POST['id'];
			
			//$date = $this->db->mres(iso_date(P('date'), get_option('date_input_format' , '%d-%m-%Y') ));
			$next_call_date = $this->db->mres(iso_date(P('next_call_date'), get_option('date_input_format' , '%d-%m-%Y') ));
			$remarks = $this->db->mres(P('remarks'));
			$action_code_id = $this->db->mres(P('action_code_id'));
			
			
			if(!count($ids))
			{
				flash_message("error", "No Entries Selected.");
				goback();
			}
			else if(!$next_call_date)
			{
				flash_message("error", "Next Call Date not specified.");
				goback();
			}
			else
			{
				$id = $ids[0];
				$result = $this->db->query("SELECT application_id, disbursement_id FROM payment_schedule WHERE id = '$id' AND deleted = 0");
				if(mysqli_num_rows($result) == 1)
				{
					$r = mysqli_fetch_assoc($result);
					$application_id = $r['application_id'];
					$disbursement_id = $r['disbursement_id'];
				}
				
				$sql = "INSERT INTO calls(next_call_date, application_id, remarks, disbursement_id, payment_schedule_id, action_code_id) VALUES('$next_call_date', '$application_id', '$remarks', '$disbursement_id', '$id', '$action_code_id')";
				if($this->db->query($sql))
				{
					flash_message("Followup Created Successfully.");
					update_payment_due($disbursement_id);
					goback();
				}
				else
				{
					flash_message("error", "Failed to create Followup.");
					goback();
				}
			}
		}
	}
	
	/*Deprecated 27062015
	function mm_patch()
	{
		$result = $this->db->query("SELECT d.id, application_id, first_payment_date, amount, interest_rate, payment_frequency_id, installment_count, tf.name as payment_frequency FROM disbursements d LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id");
		while($r = mysqli_fetch_assoc($result))
		{
			$first_payment_date = $r['first_payment_date'];
			$disbursement_id = $r['id'];
			$application_id = $r['application_id'];
			
			$amount = $r['amount'];
			$installments = $r['installment_count'];
			$interest_rate = $r['interest_rate'];
			$payment_frequency_html = $r['payment_frequency'];
	
			if($payment_frequency_html == "annually")
			{
				$payment_frequency = 1/1; //In years
				$time_adjust = '1 year';
			}
			if($payment_frequency_html == "bi-weekly")
			{
				$payment_frequency = 1/24; //In years
				$time_adjust = '14 day';
			}
			if($payment_frequency_html == "daily")
			{
				$payment_frequency = 1/365; //In years
				$time_adjust = '1 day';
			}
			if($payment_frequency_html == "monthly")
			{
				$payment_frequency = 1/12; //In years
				$time_adjust = '1 month';
			}
			if($payment_frequency_html == "weekly")
			{
				$payment_frequency = 1/52; //In years
				$time_adjust = '7 day';
			}
	
			$interest_frequency = 1/1; //In years
	
			$term_interest = $amount*$interest_rate/100; //Generally Annual Interest. If Principal = 5000, R = 10% monthly then I = Rs.500 monthly
			$total_interest = ($term_interest * $payment_frequency * $installments / $interest_frequency); // 500 * 1(yearly) / (1/12) = 12000
			$emi_interest = $total_interest / $installments;
	
			//Final variables to be used
			$principal = round($amount/$installments, 2);
			$principal_adjust_add = round(($amount - $principal*$installments), 2);
			$last_principal = round(($principal + $principal_adjust_add), 2);
	
			$interest = round($emi_interest, 2);
			$interest_adjust_add = round(($total_interest - $interest*$installments), 2);
			$last_interest = round(($interest + $interest_adjust_add), 2);
			
			$amount = $principal + $interest;
			$last_amount = $last_principal + $last_interest;
	
			//Create the payment_schedules
			for($i = 0; $i < $installments; $i++)
			{
				if($installments - $i > 1)
				{
					$sql = "INSERT INTO payment_schedule(application_id, disbursement_id, date, amount, principal, interest) VALUES('$application_id', '$disbursement_id', '$first_payment_date' + interval $i*$time_adjust , '$amount', '$principal', '$interest')";
				}
				else if($installments - $i == 1)
				{
					$sql = "INSERT INTO payment_schedule(application_id, disbursement_id, date, amount, principal, interest) VALUES('$application_id', '$disbursement_id', '$first_payment_date' + interval $i*$time_adjust, '$last_amount', '$last_principal', '$last_interest')";
				}
				$this->db->query($sql);
			}
		}
	}*/
	
	function get_remarks($disbursement_id)
	{
		$sql = "SELECT Remarks FROM disbursements d WHERE id = '$disbursement_id' AND (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) = 0";
		//die($sql);
		die($this->db->get_first($sql));
	}
	
	function print_html($application_id)
	{
		$data['account_number'] = $this->db->get_first("SELECT d.account_number FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE ap.id = '$application_id'");
		
		$sql = "SELECT ps.*, d.account_number FROM payment_schedule ps LEFT JOIN applications ap ON ps.application_id = ap.id LEFT JOIN disbursements d ON ps.disbursement_id = d.id WHERE ps.application_id = '$application_id' AND ps.deleted = 0";
		//die($sql);
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			$payment_schedule = array();
			while($r = mysqli_fetch_assoc($result))
			{
				if($r['skip'] == "0") $status = "Active";
				else if($r['skip'] == "1") $status = "Skipped";
				else if($r['skip'] == "2") $status = "Inactive";
				$other_fee = $r['late_fee'] + $r['legal_fee'] + $r['renewal_fee'] + $r['contract_variation_fee'] + $r['cheque_dishonour_fee'] + $r['termination_fee'];
				$r['other_fee'] = $other_fee;
				$r['status'] = $status;
				$r['amount'] = $r['principal'] + $r['interest'] + $other_fee;
				$payment_schedule[] = $r;
			}
			$data['payment_schedule'] = $payment_schedule;
		}
		$this->load->view("payment_schedule", $data);
		//die($content);
	}
	
	function print_pdf($application_id, $show_inactive = "true")
	{
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
		$o = $this->load->controller("disbursement");
		$o->print_payment_schedule($disbursement_id, "current", $show_inactive);
	}
	
	function do_before_delete($id)
	{
		//to-be-deleted repayment's disbursement_id
		$this->dpsdid = $this->db->get_first("SELECT disbursement_id FROM payment_schedule WHERE id = '$id' AND deleted = 0");
	}
	
	function do_after_delete($id)
	{
		update_payment_due($this->dpsdid);
	}
	
	/**
		@brief
		Print the footer of a data grid , totals and grand totals
		
		@details
		This function may be over-ridden , for example to change the total and grand total
		based on certain criterias
	*/
	function print_footer()
	{
		$class = $this->class_name;
		
		//If no summations to print in the footer then return
		if(!count($this->rset_sums))
		{
			return;
		}
		
		//Start printing the footer
		$output .= "<tr class=\"summation\">";
		
		//Print Checkbox
		if($this->get_config('print_checkbox') !== false)
		{
			$output .= "<td></td>";
		}
		
		//For Menu
		if($this->get_config('print_context_menu') !== false)
		{
			$output .= "<td></td>";
		}
		
		if(is_array($this->view_fields_a))
		{
			$output .= "<td></td>";
		}
		
		//PRE HEADINGS
		foreach($this->pre_head as $h => $v)
		{
			$output .= "<td></td>";
		}
		$view_fields = $this->get_view_fields();
		
		//MAIN HEADINGS
		foreach($view_fields as $field => $prop) 
		{
			$label = translate($prop['label']);
			
			$output .= "<td>";
			
			if(isset($this->rset_sums[$field]))
			{
				$currency_class="";
				$total = 0;
				//$rset_sum = $this->rset_sums[$field];
				foreach($this->orig_rset as $v)
				{
					if(!$v['status'])
					{
						$total += $v[$field];
					}
				}
				
				if($rset_sum < 0) $currency_class = "negative";
				$output .=  "<span class=\"currency $currency_class\">".money_format('%!i', $total)."</span>";
			}
			
			$output .= "</td>\n";
		}
		
		//POST HEADINGS
		foreach($this->post_head as $h => $v)
		{
			$output .= "<td></td>";
		}
		
		$output .= "</tr>";
		
		//Grand Totals please !!
		if( $this->get_option('display_grand_total') )
		{
			//Start printing the footer
			$output .= "<tr class=\"summation\">";
			
			//Print Checkbox
			if($this->print_checkbox)
			{
				$output .= "<td></td>";
			}
			
			//For Menu
			if($this->get_config('print_context_menu') !== false)
			{
				$output .= "<td></td>";
			}
			
			if(is_array($this->view_fields_a))
			{
				$output .= "<td></td>";
			}
			
			//PRE HEADINGS
			foreach($this->pre_head as $h => $v)
			{
				$output .= "<td></td>";
			}
			
			
			$view_fields = $this->get_view_fields();
			
			//MAIN HEADINGS
			foreach($view_fields as $field => $prop) 
			{
				$label = translate($prop['label']);
				
				$output .= "<td>";
				
				if(isset($this->rset_sums[$field]))
				{
					$currency_class="";
										
					//Get the grandtotal of this field ...
					$grand_total = $this->grand_totals[$field];
					
					if($rset_sum < 0) 
					{
						$currency_class = "negative";
					}
					
					$output .=  "<span class=\"currency $currency_class\">".money_format('%!i', $grand_total)."</span>";
				}
				
				$output .= "</td>\n";
			}
			
			//POST HEADINGS
			foreach($this->post_head as $h => $v)
			{
				$output .= "<td></td>";
			}
			
			$output .= "</tr>";
		}
		
		
		return $output;
	}
}
//End
