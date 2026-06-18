<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	repayment Module
	
*/
class repayment extends form
{
	function __construct()
	{
		parent::form('repayments');
		load_helper("loan");
		load_helper("voucher");
		
		//$this->set_config('disable_add' , 1);
		/* if(get_option("enable_mlcb_integration")) 
		{
			$this->set_config('disable_edit' , 1);
			$uri = load_class('Uri');
			
			if($uri->get_class() == 'repayment' && $uri->get_method() == 'edit')
			{
				flash_message('info', "Editing repayment is not allowed if MLCB integration is enabled.");
				redirect(site_url("repayment"));
				die;
			}
		} */
		$this->set_config('disable_add' , 1);

		define('AJAX', false);
		
		//$this->context_menu['paid'] = array('label' => 'Mark Fully Paid', 'link' => 'repayment/paid/{id}');
		//$this->context_menu['print_pdf'] = array('label' => 'Print Receipt', 'link' => 'repayment/print_pdf/{id}');
		$this->context_menu['print_pdf'] = array('label' => 'Print Receipt', 'link' => 'pdf?file=repayment/print_pdf/{id}');
		//$this->context_menu['email_pdf'] = array('label' => 'Email Receipt', 'link' => 'repayment/email_pdf/{id}');
		$this->context_menu['whatsapp'] = array('label' => 'WhatsApp Receipt', 'link' => 'repayment/whatsapp/{id}');
		$this->context_menu['sms'] = array('label' => 'SMS Receipt', 'link' => 'repayment/sms/{id}');
		$this->context_menu['print_discharge_letter'] = array('label' => 'Print Discharge Letter', 'link' => 'pdf?file=disbursement/print_discharge_letter/{did}');
		$this->context_menu['send_discharge_email'] = array('label' => 'Send Discharge Email', 'link' => 'disbursement/send_discharge_email/{did}');
		//$this->context_menu['audit_report'] = array('label' => 'View Audit Report', 'link' => 'audit_report/get_audit_report/repayment/{id}');
		
		$this->bulk_action['email_receipts'] = array('label' => 'Email Receipt');
		if(get_option("enable_mlcb_integration")){
			$this->bulk_action['submit_to_mlcb'] = array('label' => 'Submit to MLCB');
		}
		// $this->bulk_action['submit_to_mlcb_reverse'] = array('label' => 'Reverse submit to MLCB');
		$this->bulk_action['print_selected_reciept'] = array('label' => 'Print Receipts');
		
		$this->set_config('print_info_box', false);
		$view_fields = array( 
							//'id' => array('class' => 'auto', 'link' => 'repayment/detailed_view/{id}'),
							'receipt_number' => array('class' => 'auto', 'link' => 'repayment/detailed_view/{id}', 'label' => "R No."),
							'account_number' => array('class' => 'auto', 'label' => 'ACCOUNT', 'link' => 'application/detailed_view/{application_id}'), 
							
							'date' => array('class' => 'auto', 'type'=>'date'),
							//'disbursement' => array('class' => 'auto', 'label' => 'DISB ID'),
							//'PayDetDate' => array('class' => 'auto', 'type'=>'date'),
							//'date' => array('class' => 'auto', 'type'=>'date'),    
							//'due' => array('class' => 'auto', 'type'=>'date'), 
							//'followup' => array('class' => 'auto'), 
							'borrower' => array(
								'label' => 'Customer',
								'link' => 'borrower/detailed_view/{borrower_id}', 
								'additional_fields' => array(
										//'principal', 
										//'interest', 
										//'acceptance_fee' => array('label'=>'(A)fee') ,
										//'late_fee' => array('label'=>'(L)fee') ,  
									)
								), 
							'book' => array('class' => 'auto'),
							'paid_by' => array('class' => 'auto'),
							'creator' => array('class' => 'auto'), 
							'agent' => array('class' => 'auto'), 
							'principal' => array('class' => 'auto', 'label'=>'Cost Price', 'type' => 'currency') , 
							'interest' => array('class' => 'auto', 'label'=>'Rates', 'type' => 'currency') ,
							'acceptance_fee' => array('class' => 'auto', 'type' => 'currency', 'label'=>'AF') ,
							//'late_interest' => array('class' => 'auto', 'type' => 'currency', 'label'=>'LI') ,
							//'acceptance_fee' => array('class' => 'auto', 'type' => 'currency', 'label'=>'(A)fee') ,
							'legal_fee' => array('class' => 'auto', 'type' => 'currency', 'label'=>'DF') ,
							'late_fee' => array('class' => 'auto', 'type' => 'currency', 'label'=>'LF') ,  
							'permit_fee' => array('class' => 'auto', 'type' => 'currency'),
							'amount' => array('class' => 'auto', 'type' => 'currency', 'link' => 'repayment/detailed_view/{id}'),
							//'late_days' => array('class' => 'auto'),
							);
							if(get_option('enable_rebate')){
								$view_fields['discount']= array('label' => 'Rebate');
							}
							if(get_option("show_branch_selection")){
								$view_fields['branch_id']= array('label' => 'Office');
							}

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
							'loan_date' => array('type' => 'date'),
							);
		if(get_option("enable_mlcb_integration")) $view_fields_a['mlcb_ref_notes'] = array('label' => 'MLCB Notes', 'class' => 'auto');
		$view_fields_a['time'] = array('label' => 'Time');
		$view_fields_a['date_of_repayment'] = array('label' => 'Date of Repayment');
		$view_fields_a['date_of_entry'] = array('label' => 'Date of Entry');
		
		$this->set_view_fields_a($view_fields_a);
		
		$where_clause = array();
		if(get_option("hide_bad_debt_and_goodwill_repayments"))
			$where_clause[] = "b1.name NOT IN('Bad Debt Book', 'Goodwill Book')";
		
		//$where_clause[] = "r.deleted = 0";
		if(get_option('show_deleted_repayment')){
			$where_clause[] = "(r.deleted = 0 OR r.deleted = 1)";
		}else{
			$where_clause[] = "r.deleted = 0";
		}

		$this->view_code = array(
								'select' => array(
												'r.*',
												'receipt_number1' => 'convert(r.receipt_number, decimal)',
												'branch_id' => "IF(d.branch_id ='1', 'M', 'B')",
												'did' => 'd.id', 
												'borrower' => 'b.name', 
												'email' => "IF(b.email!='', 'Yes', 'No')", 
												/*
												'email_sent' => "IF(COUNT((SELECT status FROM email_log WHERE controller='repayments' and reference_id = r.id ORDER BY sent_at DESC LIMIT 1)) = 1, (SELECT IF(email_log.status =1, 'Success', 'Failed') FROM email_log WHERE controller='repayments' and reference_id = r.id ORDER BY sent_at DESC LIMIT 1), 'No')", 
												*/
												'email_sent' => "(SELECT CASE email_log.status WHEN '1' THEN 'Success' WHEN '2' THEN 'Failed' ELSE 'No' END FROM email_log WHERE controller='repayments' and reference_id = r.id ORDER BY sent_at DESC LIMIT 1)", 
												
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
												'time' => 'd.created_at',
												'date_of_repayment' => 'DATE_FORMAT(r.date, "%d-%m-%Y")',
												'date_of_entry' => 'DATE_FORMAT(r.created_on, "%d-%m-%Y")',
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
									
								'from' => "repayments r ",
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
									$where_clause,
								'order_by' => 'r.date', 	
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
									// 'book_id' => array(
										// 'type'=>'dropdown', 
										// 'dropdowndata'=>array('book_id', 'books', 'id', 'name', 'name'), 
										// 'label'=>'Book', 
										// 'module'=>'book', 
										// 'class'=>'book', 
										// 'where'=>"Bank='1' $agent_clause", 
										// 'buttons'=>array(), 
										// 'rules' => 'required', 
										// 'default' => get_option("default_repayment_book_id"),
										// 'default' => default_repayment_book(),
									// ),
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
									'legal_fee' => array('label' => 'Delivery Fee'),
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
								'Print' => array(
									/*'print' => array(
										'type' => 'boolean', 
										'intable' => 'no', 
										'width' => '4', 
									),*/
									'close_loan' => array(
										'type' => 'boolean', 
										'intable' => 'no', 
										'width' => '4', 
									),
									/*'send_sms' => array(
										'type' => 'boolean', 
										'intable' => 'no', 
										'width' => '4', 
									),*/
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
	function _import_data($params)
	{
		$this->_lookup_log = array();
	
		$input_format = P('input_format');
		$ignore_header = P('ignore_header');
		
		$path = 'tmp/import';
		
		load_class('Parsecsv' , false);
		$csv = new parsecsv();
		$csv->heading = false;
		
		//$csv->encoding('UTF-16', 'UTF-8');
		if($input_format == 'auto')
		{
			if(!$csv->auto($path))
			{
				flash_message('error' , 'Autodetection of import file format has failed. Please specify another format');
				goback();
			}
		}
		else
		{
			if($input_format == 'other')
			{
				$csv->delimiter = $delimiter = P('delimiter');
				$enclosure = P('enclosure');
			}
			
			else if( stristr($input_format , 'excel') )
			{
				/*
					If excel file then convert to csv
				*/
				/*
				$excel_readers = array('excel' => 'Excel5' , 'excel2003' => 'Excel2003XML' , 'excel2007' => 'Excel2007');
				
				require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
				
				$reader = PHPExcel_IOFactory::createReader($excel_readers[$input_format]);
				$reader->setReadDataOnly(true);
				
				$excel = $reader->load($path);
				
				$writer = PHPExcel_IOFactory::createWriter($excel, 'CSV');
				$writer->save($path);
				*/
				$csv->delimiter = ',';
				$enclosure = '"';
				
			}
			
			else
			{
				$delimiters = array('csv' => ',' , 'tsv' => "\t" , 'psv' => '|');
				$delimiter = $delimiters[$input_format];
				$enclosure = '"';
			}
			
			$csv->parse($path);
		}
		//CSV fields now read
		//Remove first row if ignore header is true
		if($ignore_header == 'yes')
		{
			array_shift($csv->data);
		}
		
		//Map specific data
		$field_map = $params['field_map'];
		$date_input_format = $params['date_input_format'];
		
		$input_fields = $this->get_input_fields();

		//Check for multiple selection of a field
		$counts = array();
		foreach($field_map as $f)
		{
			$counts[$f] += 1;
			if($counts[$f] > 1 and $f != '*')
			{
				die("Field $f has been selected twice. Go back and try again");
			}
		}
		
		$data_set = array();
		
		$rows= 0;
		//Read the Delimited File
		foreach($csv->data as $k => $data)
		{
			//$num = count($data);
			$r = array();
			foreach($data as $c => $field)
			{
				if( strlen($field_map[$c]) > 0)
				{
					$f = $field_map[$c];
					if($f != '*')
					{
						$type = $this->get_input_control_property($f , 'type');
						$nature = $this->get_input_control_property($f , 'nature');
						
						$r[$f] = $field;
						
						//Process the data as per types
						$r[$f] = ($type == 'date') ? iso_date($r[$f] , $date_input_format) : $r[$f];
						
						//Lookup Table , advanced thing , eh!!!
						$r[$f] = ($nature == 'lookup') ? $this->_lookup_value($f , $r[$f]) : $r[$f];
					}
				}
			}
			
			$data_set[] = $r;
			$rows++;
		}
		
		/*
			How many lookup entries were created , highlight them
		*/
		foreach($this->_lookup_log as $f => $info)
		{
			flash_message('info' , "For field $f , {$info['count']} entries created in masters");
		}
		
		//Add this data set to class variable
		$this->import_data_set =& $data_set;
		
		//Now call the pre import processor
		$this->pre_import();
		
		// Make sure there is data to insert
		if( count($data_set) )
		{
			/* Map text with its parent table id */
			foreach($data_set as $key=>$value){
				//book_id
				if(!empty($value['book_id'])){
					$book_id = $this->db->get_first("SELECT id FROM books WHERE name = '".$value['book_id']."'");	
					if(!empty($book_id)){
						$data_set[$key]['book_id']=$book_id;
					}
				
				}
				
				//book_id
				if(!empty($value['payment_type_id'])){
					$payment_type_id = $this->db->get_first("SELECT id FROM payment_types WHERE name = '".$value['payment_type_id']."'");	
					if(!empty($book_id)){
						$data_set[$key]['payment_type_id']=$payment_type_id;
					}
				}
				//book_id
				if(!empty($value['payer_type_id'])){
					$payment_type_id = $this->db->get_first("SELECT id FROM payer_types WHERE name = '".$value['payer_type_id']."'");	
					if(!empty($book_id)){
						$data_set[$key]['payment_type_id']=$payment_type_id;
					}
				}
				
			}
			//print "<pre>";print_r($data_set);die();
			/*
				All data is ready in array
				Finally insert data
			*/
			
			
			if( $this->db->insert_multiple($this->table , $data_set) )
			{
				//Import complete
				
				//Call the post import handler
				$this->post_import();
				
				$c = count($data_set);
				flash_message("$c rows were imported.");	
			}
			
			//Some problem!!
			else
			{
				//Import failed
				flash_message('error' , "Import failed. Database error was : ".$this->db->error_message()." - ".$this->db->last_query() );	
			}
		}
		
		//Now save the map if a name given
		$map = $params['map'];
		
		if(strlen($map) > 0)
		{
			$class = $this->class_name;
			$map_data = serialize($params);
			$query = "INSERT INTO vt_import_maps(name , class , map) VALUES('$map' , '$class' , '$map_data') ON DUPLICATE KEY UPDATE map = '$map_data'";
			$this->db->query($query);
			
			flash_message("Map was saved as $map");
		}
		
		fclose($f);
		
		$this->import_redirect();
	}
	
	//Ryan: for optional Context Menu
	function get_context_menu($c)
	{
		$temp_context_menu = $this->context_menu;

		//remove menu
		if($this->rset[$c]['status'] != 'Closed')
		{
			unset($this->context_menu['send_discharge_email']);
		}
		
		$context_menu =  $this->__call('get_context_menu', array($c));
		
		//bring back original context menu.
		$this->context_menu = $temp_context_menu;
		
		return $context_menu;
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
					
					if(get_option('enable_rebate')){
						$did = $this->db->get_first("SELECT disbursement_id FROM repayments WHERE id = '$id'");
						$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$did'");
						$this->db->query("UPDATE disbursements SET rebate_applicable_12l = '0', rebate_applied_12l='0' WHERE id = '$did'");
						$this->db->query("UPDATE vouchers SET is_12l_rebate = '0', deleted='1' WHERE account_number = '$account_number' and is_12l_rebate='1' ");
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
	
	function process_view_data()
	{
		foreach($this->rset as &$row)
		{
			if(get_option("show_branch_selection")){
				$branch_id = $this->db->get_first("Select branch_id FROM disbursements WHERE `id` = ".$row['did']);
					
					if($branch_id)
					{
						$branch_color = $this->db->get_first("Select color FROM branch WHERE `id` = ".$branch_id);
						$row['account_number'] = "<span style='color:$branch_color'>".$row['account_number']."</span>";
						
					}
			}
			
			
			/*
			if($row['email'] != ""){
				$row['email']='Yes';
			}else{
				$row['email']='No';
			}
			*/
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
			//$row['creator'] = $this->db->get_first($sql);
			//"vt_audit_log val ON r.id = val.last_insert_id AND val.controller = 'repayment' AND val.method = 'add'", 
			//'vt_users vu1 ON val.user_id = vu1.id'


			//$row['late_days'] = get_late_days($row['id']);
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
				
				if($row['deleted'] == "1"){
					$row['receipt_number'] = "<a href='" . site_url("repayment/detailed_view/{$row['id']}") . "' style='font-color:#f58220'>Receipt No.</a>";
				}else{
					$row['receipt_number'] = "<a href='" . site_url("repayment/detailed_view/{$row['id']}") . "' class='simple'>Receipt No.</a>";
				}
				
			}else{
				if($row['deleted'] == "1"){
					$row['receipt_number'] = "<a href='" . site_url("repayment/detailed_view/{$row['id']}") . "' style='color:#f58220'>".$row['receipt_number']."</a>";
				}else{
					$row['receipt_number'] = "<a href='" . site_url("repayment/detailed_view/{$row['id']}") . "' class='simple'>".$row['receipt_number']."</a>";
				}
			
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
		// print_r($this->input_fields['default'][0]);die;
		
		$this->init_input_fields();
		
		$id = G('id');
		$this->load->helper("loan");
		quarter_check("repayments", $id); daily_check("repayments", $id);
		
		$this->_handler_edit();
	}
	
	#Function copied from entry.php to set value for application_id list control
	function load_db_to_controls($key)
	{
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
			//$this->_input_controls['application_id']->set_db_value($application_id);
			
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
		$this->view_code['where'][] = "r.date = '$current_date'";
		
		// Display#print_data_table
		$this->print_data_table('view');
		
	}
	function search() 
	{
		$this->called_method = 'search';
		
		//sortby=receipt_number
		/* if(isset($_GET['sortby'])){
			if($_GET['sortby']=='receipt_number'){
				$_GET['sortby']='receipt_number1';
			}
		} */
		$this->print_data_table('search');
		
		
	}

	function generate_pagination($data , $class)
	{
		$start = $data['start'];
		$limit = $data['limit'];
		$result_count = $data['result_count'];
		$start_last = (int)($result_count / $limit)*$limit;
		
		$class_name = $this->class_name;
		$method = $this->called_method;
		
		$params = $data['params'];
		//print_r($params);die();
		if($params['sortby'] == 'receipt_number1'){
			$params['sortby'] = 'receipt_number';
		}
		
		//FIRST PAGE
		if($start > 0)
		{
			$link_first = "<a class=\"first\" href=\"".site_url("$class_name/$method?".makeurl($params , 'start=0'))."\">".translate('First')."</a>";
		}
		else
		{
			 $link_first = '<span class="page_disabled first">'.translate('First').'</span>';
		}
		
		//PREVIOUS PAGE
		if($start > 1)
		{
			$link_previous = "<a href=\"".site_url("$class_name/$method?".makeurl($params , 'start='.max($start-$limit , 0) )). "\">".translate('Previous')."</a>";
		}
		else
		{
			$link_previous = '<span class="page_disabled">'.translate('Previous').'</span>';
		}
		
		//NEXT PAGE
		if($start + $limit < $result_count)
		{
			$link_next = "<a href='".site_url("$class_name/$method?".makeurl($params , 'start='.min($start+$limit,$result_count)))."'>".translate('Next')."</a>";
		}
		else
		{
			$link_next = '<span class="page_disabled">'.translate('Next').'</span>';
		}
		
		//LAST PAGE
		if($start < $start_last)
		{
			$link_last = "<a class=\"last\" href='".site_url("$class_name/$method?".makeurl($params , 'start='.$start_last ))."'>".translate('Last')."</a>";
		}
		else
		{
			$link_last = '<span class="page_disabled last">'.translate('Last').'</span>';
		}
		

		$paging_limits = $this->get_config('paging_limits');
		
		//Default values :) , just keep working !!
		if(!is_array($paging_limits))
		{
			$paging_limits = array(20 , 50 , 100);
		}
		
		$limit_list = '';
		
		foreach($paging_limits as $p)
		{
			$limit_list .= "<li><a href=\"".site_url("$class_name/$method?".makeurl($params , "limit=$p"))."\">$p</a></li>"; 
		}
		
		$starting = $start + 1;
		$ending = min($start+$limit , $result_count);
		
		$o = '';
		$o .= "<div class=\"paging_$class paging\">";
		
		if(!count($this->_smart_search_fields))
		{
			#Date control - only for top pagination
			if($class == "top") 
			{
				$date_control_html = $this->print_date_control();
			}
			
			//global option
			//if(get_option('enable_view_date_filter') == 1)
			{
				$o .= $date_control_html;
			}
			
		}
		
		$o .= '<table><tr><td>';
		$o .= "<span class=\"page_info\">".translate('Viewing')." <b>$starting</b> ".translate('to')." <b>$ending</b> ".translate('of')." <b class=\"bright\">[ $result_count ".translate('entries')." ]</b></span> <span class=\"page_buttons\">{$link_first}{$link_previous}{$link_next}{$link_last}</span>";
		
		$o .= '</td><td>';
		
		
			//'print_wrap_option' => false
		
		if($this->get_config('print_limit_menu') !== false)
		{
			ob_start();
			?>
			<div class="table_actions contain">
				<div class="bulk_action">
					<div class="bulk_handle"><?php echo translate('Show'); ?><b>&#9660;</b></div>
					<div class="drop">
						<ul>
						<?php
							echo "<li>$form</li>";
							echo $limit_list;
						?>
						</ul>
					</div>
				</div>
				<?php
			$content = ob_get_contents();
			ob_end_clean();
			
			$o .= $content;
		}
		
		//Generate the bulk action menu 
		if( $this->get_config('print_bulk_action_menu') !== false)
		{
			ob_start();
			?>
			<div class="bulk_action">
				<div class="bulk_handle"><?php echo translate('Bulk Action'); ?><b>&#9660;</b></div>
				<div class="drop">
					<ul>
					<?php
					foreach($this->bulk_action as $func => $label)
					{
						//Check permission of each bulk function
						if( $this->get_permission($func) )
						{
							//Link to activate the bulk function
							if(is_string($label))
							{
								echo "<li><a onclick=\"bulk_submit(this , 'all');\" data-label=\"$label\" data-method=\"$func\" data-class=\"{$this->class_name}\">$label</a></li>";
							}
							else if(is_array($label))
							{
								if(isset($label['form']))
								{
									echo "<li><a onclick=\"bulk_open_form('{$this->class_name}' , '$func' , '{$label['label']}');\">{$label['label']}</a></li>";
								}
								else
								{
									echo "<li><a onclick=\"bulk_submit(this);\" data-label=\"{$label['label']}\" data-method=\"$func\" data-class=\"{$this->class_name}\" data-confirm=\"{$label['confirm']}\">{$label['label']}</a></li>";
								}
							}
						}
					}
					?>
					</ul>
				</div>
			</div>
			<?php
			$content = ob_get_contents();
			ob_end_clean();
		
			$o .= $content;
		}
		
		if($this->get_config('print_wrap_option') !== false)
		{
			$o .= "<div class=\"checkbutton wrap_table\" onclick=\"wrap()\" ><input type=\"checkbox\" name=\"\" value =\"\"/>".translate('No Wrap')."</div>";
		}
		
		$o .= '</div>';
		$o .= '</td></tr></table>';
		
		$o .= "</div>";
		
		return $o;
	}
	
	function add()
	{
		// redirect(site_url("repayment")); //to disable repayment/add.
		
		$this->called_method = 'add';
		
		$this->input_fields['default'][0][0]['application_id']['data_set'] = $this->account_numbers("add");

		if(get_option("lock_receipt_number_input_field"))
			$this->input_fields['default'][0][0]['receipt_number']['readonly'] = true;

		$this->init_input_fields();
		
		if(get_option('auto_receipt_numbering'))
		{
			$number = $this->db->get_first("SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_suffix'), ''), '') as rn FROM repayments WHERE book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND amount != acceptance_fee AND receipt_number != '' ORDER BY id DESC, date DESC, rn DESC LIMIT 1") + 1;
			$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
			$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");

			while($this->db->get_first("SELECT id FROM repayments WHERE receipt_number = '$receipt_number' AND deleted = 0"))
			{
				$number++;
				$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
				$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");
			}
			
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
		//$this->data_set['permit_fee'] = $this->get_input('legal_fee')+$this->get_input('acceptance_fee')+$this->get_input('contract_variation_fee')+$this->get_input('cheque_dishonoured_fee')+$this->get_input('termination_fee')+$this->get_input('renewal_fee')+$this->get_input('late_fee');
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
	
	function do_after_insert($id)
	{
		#Input variables
		$book_id = $this->get_input('book_id');
		$date = $this->get_input('date');
		
		//$acceptance_fee = $this->get_input('acceptance_fee');
		//$renewal_fee = $this->get_input('renewal_fee');
		$late_fee = $this->get_input('late_fee');
		$contract_variation_fee = $this->get_input('contract_variation_fee');
		$cheque_dishonoured_fee = $this->get_input('cheque_dishonoured_fee');
		$termination_fee = $this->get_input('termination_fee');
		$legal_fee = $this->get_input('legal_fee');
		$principal = $this->get_input('principal');
		$interest = $this->get_input('interest');
		$late_interest = $this->get_input('late_interest');
		$permit_fee = $this->data_set['permit_fee'];
		
		//$next_call_date = $this->get_input('next_call_date');
		//$remarks = $this->get_input('remarks');
		
		$application_id = $this->get_input('application_id');
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$application_id'");
		$payment_type_id = $this->get_input('payment_type_id');
		$amount = $permit_fee+$late_interest+$principal+$interest;
		
		#Create Voucher entry
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
		$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications ap WHERE ap.id = '$application_id'");
		$ledger_id = $this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower_id'");
		$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1;
		$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id='$book_id'");

		update_payment_due($disbursement_id);

		if($this->db->query("UPDATE repayments SET disbursement_id = '$disbursement_id', account_number = '$account_number' WHERE id = '$id'"))
			
		if(!create_repayment_vouchers($id))
		{
			$errors[] = "Failed to create repayment vouchers for repayment ID $id - ".$this->db->last_query()." - ".$this->db->error_message();
		}
		
		#Followup entry[mostly in case of part payments]
		if($next_call_date)
		{
			if($this->db->query("INSERT INTO calls(date, next_call_date, remarks, application_id, disbursement_id) VALUES('".date('Y-m-d')."', '$next_call_date', '$remarks', '$application_id', '$disbursement_id')"))
			{
				flash_message("success", "Followup Entry Successful");
			}
			else
			{
				flash_message("error", "Followup Entry Failed");
			}
		}
		
		#Close the loan in case of final repayment
		if($this->get_input('close_loan'))
		{
			if($this->db->query("UPDATE disbursements SET status = '1' WHERE id = '$disbursement_id'"))
			{
				flash_message("success", "Rental closed successfully after final repayment");
				if(get_option('enable_auto_dp_submission') == "1" && false)
				{
					$o = $this->load->controller("application");
					$o->submit_to_dp($application_id, false);
				}
			}
			else
			{
				flash_message("error", "Failed to close the Rental after final repayment");
			}
		}
		
		/* 
		#Send SMS for the repayment.
		if($this->get_input('send_sms'))
		{
			#In case its the last repayment along with which the loan is closed only send loan close message. Not the receipt SMS.
			if($this->get_input('close_loan')) $template = "loan closed";
			else $template = "receipt";
			
			$number = $this->db->get_first("SELECT hand_phone FROM borrowers WHERE id = '$borrower_id'");
			$message = $this->db->get_first("SELECT text FROM sms_templates WHERE name = '$template'");
			
			#Do the tag replacement - $account_number, $amount, and $date are declares at the beginning of this function
			$company = get_option("lender_name");
			$sms_date = showdate($date, get_option('date_display_format' , '%d-%m-%Y'));
			$borrower = $this->db->get_first("SELECT name FROM applications ap LEFT JOIN borrowers b on ap.borrower_id = b.id WHERE ap.id = '$application_id'");
			
			$search = array("{amount}", "{date}", "{company}", "{account_number}", "{borrower}");
			$replace = array($amount, $sms_date, $company, $account_number, $borrower);
			$message = str_replace($search, $replace, $message);
			
			$s = $this->load->controller('sms');
			if($s->send($number, $message) == "success")
			{
				flash_message("success", "SMS sent successfully.");
				if(!$this->db->query("INSERT INTO vt_sms_log(number, message, status, category, reference, time_send) VALUES('$number', '$message', 'success', 'receipt', $id, NOW())"))
				{
					flash_message("error", "SMS sent but failed to log it.");
				}
			}
			else
			{
				flash_message("error", "Failed to send SMS.");
			}
		}
		*/
		#Reset outstanding principals
		set_outstanding_principals($disbursement_id);
		 
		#edit future PS if its a REST SCHEDULE loan
		if($this->db->get_first("SELECT icm.name FROM repayments r LEFT JOIN disbursements d ON r.disbursement_id = d.id LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id WHERE r.id = '$id'") == "Rest Schedule" && $principal > 0.00 && !get_option('disable_rs_loan_principal_adjustment_on_repayment') )
		{
			adjust_rs_installments($id);
		}
		
		if(get_option('enable_audit_log') == 1) Audit_info::add('last_insert_id' , $id);

		if(get_option("enable_mlcb_integration"))
		{
			if($this->get_input('close_loan')) $this->is_closed_loan = true;
			$message = $this->submit_to_mlcb($id, false, false, false);
			// flash_message("info", $message);
		}

		$pdf_link = site_url("repayment/print_pdf/$id");
		flash_message("success", "<a href='$pdf_link' target='_blank'>Print Repayment PDF</a>");
	}
	
	function do_after_update($id)
	{
		#Delete all vouchers related to the repayment.
		// $this->db->query("DELETE FROM vouchers WHERE reference_number = '$id' AND pay_type = 'R'");
		$this->db->query("UPDATE vouchers SET deleted = 1 WHERE reference_number = '$id' AND pay_type = 'R'");
		
		#Create brand new vouchers.
		
		#Input variables
		$book_id = $this->get_input('book_id');
		if($this->old_book_id != $book_id) //If book Id is changed in edit. Then accomodate for book voucher numbers acordingly
		{
			$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1; //Voucher number already decided above.
			$this->db->query("UPDATE books SET MaxNo = MaxNo-1 WHERE id = '{$this->old_book_id}'"); //Decrement the Max No of previous book.
		}
		else
		{
			#We will copy the (book)voucher number from the repayments table for the new vouchers
			$voucher_number = $this->db->get_first("SELECT voucher_number FROM repayments WHERE id = '$id'");
		}
		$date = $this->get_input('date');
		
		//$acceptance_fee = floatval($this->get_input('acceptance_fee'));
		//$renewal_fee = floatval($this->get_input('renewal_fee'));
		$late_fee = floatval($this->get_input('late_fee'));
		$contract_variation_fee = floatval($this->get_input('contract_variation_fee'));
		$cheque_dishonoured_fee = floatval($this->get_input('cheque_dishonoured_fee'));
		$termination_fee = floatval($this->get_input('termination_fee'));
		$legal_fee = floatval($this->get_input('legal_fee'));
		$principal = floatval($this->get_input('principal'));
		$interest = floatval($this->get_input('interest'));
		$late_interest = floatval($this->get_input('late_interest'));
		$permit_fee = $this->data_set['permit_fee'];
		
		//$next_call_date = $this->get_input('next_call_date');
		//$remarks = $this->get_input('remarks');
		
		$application_id = $this->get_input('application_id');
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$application_id'");
		$payment_type_id = $this->get_input('payment_type_id');
		$amount = $permit_fee+$late_interest+$principal+$interest;
		
		
		#Create Voucher entry
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
		$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications ap WHERE ap.id = '$application_id'");
		$ledger_id = $this->db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower_id'");
		$book_ledger_id = $this->db->get_first("SELECT id FROM ledgers WHERE book_id='$book_id'");
		

		update_payment_due($disbursement_id);
		if(!create_repayment_vouchers($id))
		{
			$errors[] = "Failed to create repayment vouchers for repayment ID $id - ".$this->db->last_query()." - ".$this->db->error_message();
		}

		#Reset outstanding principals
		set_outstanding_principals($disbursement_id);
		
		#edit future PS if its a REST SCHEDULE loan
		if($this->db->get_first("SELECT icm.name FROM repayments r LEFT JOIN disbursements d ON r.disbursement_id = d.id LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id WHERE r.id = '$id'") == "Rest Schedule" && !get_option('disable_rs_loan_principal_adjustment_on_repayment'))
		{
			adjust_rs_installments($id);
		}
		/*
		if($this->get_input('print'))
		{
			$this->print_pdf($id);
		}
		*/
	}
	/*
	deprecated 25012016
	function paid($id)
	{
		if($this->db->query("UPDATE repayments SET paid_principal = principal, paid_interest = interest, paid_legal_fee = legal_fee, paid_acceptance_fee = acceptance_fee, paid_contract_variation_fee = contract_variation_fee, paid_cheque_dishonoured_fee = cheque_dishonoured_fee, paid_unsuccessful_giro_fee = unsuccessful_giro_fee, paid_termination_fee = termination_fee, paid_late_fee = latYese_fee, paid_late_interest = late_interest WHERE id = '$id'"))
		{
			flash_message("Repayment marked Fully Paid successfully");
			goback();
		}
		else
		{
			flash_message("Failed to mark Repayment Fully Paid");
			goback();
		}
	}
	*/
	
	function validate_input()
	{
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
			$loan_status = $this->db->get_first("SELECT status FROM disbursements WHERE id = '$disbursement_id'");
			if($loan_status != "0" && $this->called_method == "add")
			{
				$this->validation_errors['amount'] = "Cannot add repayments for loans which are closed or bad.";
				return false;
			}	
			
			if($this->get_input('amount') == 0)
			{
				$this->validation_errors['amount'] = "Amount cannot be 0.";
				return false;
			}

			// if(!$this->get_input('receipt_number'))
			// {
				// $this->validation_errors['receipt_number'] = "Receipt Number required.";
				// return false;
			// }
			
			#Checking the principal - should not be more than the due principal.
			$paid = round($this->db->get_first("SELECT SUM(principal) FROM repayments WHERE application_id = '$application_id' AND cheque_dishonour != '1' $additional_where AND deleted = 0"), 2);
			$disbursement_principal = round($this->db->get_first("SELECT amount FROM disbursements WHERE application_id = '$application_id'"), 2);
			$due_principal = round($disbursement_principal - $paid, 2);
		
			if($principal > $due_principal)
			{
				$diff = $due_principal - $principal;
				$this->validation_errors['principal'] = "Principal Specified is more than the due principal(\$$due_principal).";
				return false;
			}
			//should not be able to close the loan if there is still os principal due.
			if($this->get_input('close_loan') && $paid+$principal < $disbursement_principal)
			{
				$left_unpaid = $disbursement_principal - ($paid+$principal);
				$this->validation_errors['close_loan'] = "Cannot close rental as full amount is not paid. \$$left_unpaid is still due.";
				return false;
			}
			
			
			#Checking the late fee - should not be more than the disbursement late fee * number of active+skipped installments. - only check if late fee is entered, else ignore.
			$late_fee = round($this->get_input("late_fee"), 2);
			if($late_fee > 0)
			{
				$paid_late_fee = round($this->db->get_first("SELECT SUM(late_fee) FROM repayments WHERE application_id = '$application_id' AND cheque_dishonour != '1' $additional_where AND deleted = 0"), 2);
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
					$number = $this->db->get_first("SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_suffix'), ''), '') as rn FROM repayments WHERE book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND amount != acceptance_fee AND receipt_number != '' ORDER BY id DESC, date DESC, rn DESC LIMIT 1") + 1;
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
				$iprofits = $this->db->get_first("SELECT SUM(late_interest+late_fee+interest+acceptance_fee) FROM repayments WHERE disbursement_id = '$disbursement_id' $additional_where AND deleted = 0");
				if($disbursement_principal < $iprofits + $total_ifee)
				{
					$this->validation_errors['date'] = "Late Fee+Late Interest+Interest collections+Administrative Fee combined ($total_ifee specified and $iprofits already paid) cannot exceed rental amount ($disbursement_principal).";
					return false;
				}
			}
		}
		return $this->__call('validate_input');
	}
	
	function print_pdf($id)
	{
		$html = $this->pdf_content($id);
		$destination = "files/repayments/{$id}.pdf";
		
		load_helper("mpdf");
		mpdf ($destination, $html);
	}
	
	function whatsapp($id)
	{
		$message = $this->db->get_first("SELECT text FROM sms_templates WHERE name = 'receipt'");
		
		$sms_date = $this->db->get_first("SELECT date FROM repayments WHERE id = '$id'");
		
		$sql = "SELECT application_id FROM repayments  WHERE id = '$id'";
		$application_id = $this->db->get_first($sql) or die($sql);
		$os_total=$this->calculate_outstanding($application_id, $sms_date);
		//print $os_total;die();
		
		if($this->db->get_first("SELECT id FROM repayments WHERE id = '$id' AND outstanding_principal = 0 AND principal != 0"))
		{
			$os_total='0.00';
		}
		
		$sms_date = date('d-m-Y',strtotime($sms_date));
		#Do the tag replacement - $account_number, $amount, and $date are declares at the beginning of this function
		$company = get_option("lender_name");
		$company_address = get_option("address1");
		
		//$os_total=$this->db->get_first("SELECT outstanding_total FROM `repayments` where id='".$id."'");

		$pf = $this->db->get_first("SELECT SUM(legal_fee+acceptance_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+renewal_fee+late_fee) FROM repayments WHERE id = '$id' ");
		
		$receipt_number=$this->db->get_first("SELECT receipt_number FROM `repayments` where id='".$id."'");
		$amount=$this->db->get_first("SELECT amount FROM `repayments` where id='".$id."'");
		$principal=$this->db->get_first("SELECT principal FROM `repayments` where id='".$id."'");
		
		$interest=$this->db->get_first("SELECT interest FROM `repayments` where id='".$id."'");
		
		$legal_fee=$this->db->get_first("SELECT legal_fee FROM `repayments` where id='".$id."'");
		
		$contract_variation_fee=$this->db->get_first("SELECT contract_variation_fee FROM `repayments` where id='".$id."'");
		
		$cheque_dishonoured_fee=$this->db->get_first("SELECT cheque_dishonoured_fee FROM `repayments` where id='".$id."'");
		
		$termination_fee=$this->db->get_first("SELECT termination_fee FROM `repayments` where id='".$id."'");
		
		$late_fee=$this->db->get_first("SELECT late_fee FROM `repayments` where id='".$id."'");
		
		$late_interest=$this->db->get_first("SELECT late_interest FROM `repayments` where id='".$id."'");
		
		$acceptance_fee=$this->db->get_first("SELECT acceptance_fee FROM `repayments` where id='".$id."'");
		
		$account_number=$this->db->get_first("SELECT account_number FROM `repayments` where id='".$id."'");
		
		
		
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
		"{receipt_number}",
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
		$receipt_number,
		);
		$message = str_replace($search, $replace, $message);
		
		if(get_option('enable_rebate')){
			if($this->db->get_first("SELECT id FROM repayments WHERE id = '$id' AND outstanding_principal = 0 AND principal != 0"))
			{
				$total_rebate=$this->db->get_first("SELECT sum(discount) FROM repayments WHERE account_number = '".$account_number."'");
				$footer="\nYour Rental is fully settled and the total rebate earned for this rental is $".number_format($total_rebate,2).". Please collect the rebate from our office within 90 days from the date of final repayment.";
			
			}else{
				$rebate=$this->db->get_first("SELECT discount FROM repayments WHERE id = '".$id."'");
				$footer="\nRebate Accumulated:$".number_format($rebate,2);

			}
			$message.=$footer;
		}
		
		$return .= "<p>WhatsApp Message</p>";
		$return .= "<textarea rows=\"4\" cols=\"100\" style=\"height:100px;\">".$message."</textarea><br>";
		flash_message("info", $return);
		goback();
		
						
						
						
					
		
	}
	
	
	function sms($id)
	{

		$application_id =$this->db->get_first("SELECT application_id  FROM `repayments` where id='$id'");
		$borrower_id =$this->db->get_first("SELECT borrower_id  FROM `applications` where id='$application_id'");
		
		
		$borrower_name=$this->db->get_first("SELECT name FROM `borrowers` where id='$borrower_id'");
		$sms_phone=$this->db->get_first("SELECT sms_phone FROM `borrowers` where id='$borrower_id'");
		$home_phone=$this->db->get_first("SELECT home_phone FROM `borrowers` where id='$borrower_id'");
		$hand_phone=$this->db->get_first("SELECT hand_phone FROM `borrowers` where id='$borrower_id'");
		$work_phone=$this->db->get_first("SELECT work_phone FROM `borrowers` where id='$borrower_id'");
		


		$message = $this->db->get_first("SELECT text FROM sms_templates WHERE name = 'receipt'");
		
		$sms_date = $this->db->get_first("SELECT date FROM repayments WHERE id = '$id'");

		$sql = "SELECT application_id FROM repayments  WHERE id = '$id'";
		$application_id = $this->db->get_first($sql) or die($sql);

		$os_total=$this->calculate_outstanding($application_id, $sms_date);
		if($this->db->get_first("SELECT id FROM repayments WHERE id = '$id' AND outstanding_principal = 0 AND principal != 0"))
		{
			$os_total='0.00';
		}
		
		$sms_date = date('d-m-Y',strtotime($sms_date));
		#Do the tag replacement - $account_number, $amount, and $date are declares at the beginning of this function
		$company = get_option("lender_name");
		$company_address = get_option("address1");
		
		//$os_total=$this->db->get_first("SELECT outstanding_total FROM `repayments` where id='".$id."'");

		$pf = $this->db->get_first("SELECT SUM(legal_fee+acceptance_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+renewal_fee+late_fee) FROM repayments WHERE id = '$id' ");
		
		$amount=$this->db->get_first("SELECT amount FROM `repayments` where id='".$id."'");
		$principal=$this->db->get_first("SELECT principal FROM `repayments` where id='".$id."'");
		
		$interest=$this->db->get_first("SELECT interest FROM `repayments` where id='".$id."'");
		
		$legal_fee=$this->db->get_first("SELECT legal_fee FROM `repayments` where id='".$id."'");
		
		$contract_variation_fee=$this->db->get_first("SELECT contract_variation_fee FROM `repayments` where id='".$id."'");
		
		$cheque_dishonoured_fee=$this->db->get_first("SELECT cheque_dishonoured_fee FROM `repayments` where id='".$id."'");
		
		$termination_fee=$this->db->get_first("SELECT termination_fee FROM `repayments` where id='".$id."'");
		
		$late_fee=$this->db->get_first("SELECT late_fee FROM `repayments` where id='".$id."'");
		
		$late_interest=$this->db->get_first("SELECT late_interest FROM `repayments` where id='".$id."'");
		
		$acceptance_fee=$this->db->get_first("SELECT acceptance_fee FROM `repayments` where id='".$id."'");
		
		$account_number=$this->db->get_first("SELECT account_number FROM `repayments` where id='".$id."'");
		$receipt_number=$this->db->get_first("SELECT receipt_number FROM `repayments` where id='".$id."'");
		
		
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
		"{receipt_number}",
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
		$receipt_number,
		);
		$message = str_replace($search, $replace, $message);
		if(get_option('enable_rebate')){
			if($this->db->get_first("SELECT id FROM repayments WHERE id = '$id' AND outstanding_principal = 0 AND principal != 0"))
			{
				$total_rebate=$this->db->get_first("SELECT sum(discount) FROM repayments WHERE account_number = '".$account_number."'");
				$footer="\nYour Rental is fully settled and the total rebate earned for this rental is $".number_format($total_rebate,2).". Please collect the rebate from our office within 90 days from the date of final repayment.";
			
			}else{
				$rebate=$this->db->get_first("SELECT discount FROM repayments WHERE id = '".$id."'");
				$footer="\nRebate Accumulated:$".number_format($rebate,2);
			}
			$message.=$footer;
		}
		
		
		
		
		$o = $this->load->controller("payment_due");
		if(!empty($hand_phone)){
			$return .=$o->send_sms_payment_reciept( $hand_phone, $message, $borrower_name,$borrower_id );							
		}else if(!empty($sms_phone)){
			$return .=$o->send_sms_payment_reciept( $sms_phone, $message, $borrower_name,$borrower_id );	
		}else if(!empty($home_phone)){
			$return .=$o->send_sms_payment_reciept( $home_phone, $message, $borrower_name,$borrower_id );
		}else if(!empty($work_phone)){
			$return .=$o->send_sms_payment_reciept( $work_phone, $message, $borrower_name,$borrower_id );
		}
		flash_message("info", $return);
		goback();
		
	}
	
	function email_pdf($id)
	{
		$html = $this->pdf_content_email($id);
		if(!is_dir("files/repayments/"))
			mkdir("files/repayments");
		if(!is_writable("files/repayments/"))
			die("files/repayments not writable");

		$destination = "files/repayments/{$id}.pdf";
		chmod($destination, 0755);
		$this->mpdf($destination, $html, 'portrait', 'F');
		if(!file_exists($destination)) die("$destination does not exist");
		
		$lender_name = get_option('lender_name');
		// $lender_email = get_option('email');
		
		$sql = "SELECT d.account_number FROM repayments r LEFT JOIN disbursements d ON r.disbursement_id = d.id WHERE r.id = '$id'";
		$account_number = $this->db->get_first($sql) or die($sql);
		
		$sql = "SELECT b.email as borrower_email FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE r.id = '$id'";
		$borrower_email = $this->db->get_first($sql);
		//$borrower_email = "puneet.pugalia@gmail.com";
		if(!$borrower_email)
		{
			flash_message("error", "This borrower does not have any email address");
			goback();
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
			'message' => $email_message ,
			'recipient' => $email_to ,
			'smtp_name' => $r['smtp_name'] ,
			// 'from_name' => $lender_name ,
			// 'email_from' => $lender_email ,
			'from_name' => $r['name'] , 
			'email_from' => $r['email_address'] ,
			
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
				// 'debug' => 4 , // 1, 2, 3, 4
			) ,
			'attachments' => array(array('path' => $destination, 'name' => 'Receipt.pdf'))
		);
		// echo '<pre>', print_r($params, true), '</pre>';

		 //send the emails now
		ob_start();
		$return = Email2::send($params);
		$error = ob_get_clean();
		
		if(count($return))
		{
			flash_message("success", "Receipt mailed to {$return[0]} successfully.");
			goback();
		}
		else
		{
			flash_message("error", "Receipt mail to $email_to failed.");
			if($error) flash_message("error", $error);
			goback();
		}
	}
	function update_email_log($log){
		//array('id'=>$id,  'borrower_id'=>$borrower_id, 'repayments', 'sent_at'=>date('Y-m-d H:i:s'), 'log'=>'success: '."Customer Statement emailed to $email.", 'status'=>'1')

		$sql="insert into email_log (borrower_id, controller, reference_id, status, log, date_sent, sent_at) values('".$log['borrower_id']."','repayments', '".$log['id']."', '".$log['status']."', '".$log['log']."', '".date('Y-m-d')."', NOW())";
		$this->db->query($sql);
	}
	function send_repayment_email($id, $borrower_id, $email, $subject, $message)
	{
		
		$html = $this->pdf_content_email_customer($id);
		if(!is_dir("files/repayments/"))
			mkdir("files/repayments");
		if(!is_writable("files/repayments/"))
			die("files/repayments not writable");

		$destination = "files/repayments/{$id}.pdf";
		chmod($destination, 0755);
		
		$dob = $this->db->get_first("SELECT dob FROM borrowers WHERE id = '$borrower_id'");
		$dob=explode("-",$dob);
		$pdf_pass=$dob[2].$dob[1].$dob[0];
		
		$this->mpdf($destination, $html, 'portrait', 'F', $pdf_pass);
		if(!file_exists($destination)) die("$destination does not exist");
		
		$lender_name = get_option('lender_name');
		// $lender_email = get_option('email');
		
		$sql = "SELECT d.account_number FROM repayments r LEFT JOIN disbursements d ON r.disbursement_id = d.id WHERE r.id = '$id'";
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
				// 'debug' => 4 , // 1, 2, 3, 4
			) ,
			'attachments' => array(array('path' => $destination, 'name' => 'Receipt.pdf'))
		);
		// echo '<pre>', print_r($params, true), '</pre>';

		 //send the emails now
		//ob_start();
		//$return =Email2::send($params);
		
					ob_start();
					$prev_time = microtime(true);

					if(Email2::send($params))
					{
						$return="Receipt Emailed to $email.";
						$this->update_email_log(array('id'=>$id,  'borrower_id'=>$borrower_id, 'repayments', 'sent_at'=>date('Y-m-d H:i:s'), 'log'=>'success: '."Receipt emailed to $email.", 'status'=>'1'));
					}
					else
					{
						$this->email_sending_status = '2'; //sending failed 
						$err_sending = ob_get_clean();
						if($err_sending) 
						{
							$return=$err_sending;
							$this->update_email_log(array('id'=>$id,  'borrower_id'=>$borrower_id, 'repayments', 'sent_at'=>date('Y-m-d H:i:s'), 'log'=>$err_sending, 'status'=>'2'));
						}else{
							$return="Email sending failed: Unknown error -- ";
							$this->update_email_log(array('id'=>$id,  'borrower_id'=>$borrower_id, 'repayments', 'sent_at'=>date('Y-m-d H:i:s'), 'log'=>'Unknown error -- ', 'status'=>'2'));
						}
							
							
					}
					ob_get_clean();
		
		
		return $return;
	}
	
	function pdf_content($id)
	{
		$this->load->helper("letter_head");
		
		//unsuccessful_giro_fee removed as field is missing in repayments. as soon as field is found it should be used here.
		$sql = "SELECT 
		r.receipt_number, r.principal, r.outstanding_principal, r.outstanding_total, ap.id as application_id, r.outstanding_interest, r.outstanding_compound_interest, r.outstanding_interest_growth, r.outstanding_late_fee, r.outstanding_late_interest, r.outstanding_contract_variation_fee, r.interest, r.legal_fee, r.acceptance_fee, r.contract_variation_fee, r.cheque_dishonoured_fee, r.termination_fee, r.late_fee, r.late_interest, b.name as borrower, b.uid, b.sms_phone, b.hand_phone, d.account_number as account_number, d.legal_fee as disb_legal_fee, r.date, pt.name as payment_type, r.transaction_number, pyt.name as payer_type, r.remarks, bo.name as book
		,r.discount, r.discount_percent,
		ap.model_name, ap.model_name2, ap.model_name3, ap.model_name4, ap.model_name5, ap.model_desc, ap.model_desc2, ap.model_desc3, ap.model_desc4, ap.model_desc5
		FROM 
		repayments r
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
			$data['discount'] = number_format($r['discount'],2);
			$data['total_rebate']=$this->db->get_first("SELECT sum(discount) FROM repayments WHERE account_number = '".$r['account_number']."'");
			$data['discount_percent'] = number_format($r['discount_percent'],2);
			
			//$os=$this->get_outstanding($r['application_id'],$r['date']);
			//print "<pre>";print_r($os);die();
			//print "<pre>";print_r($r);die();
			//Repayment Details
			
			$sql = "SELECT application_id FROM repayments  WHERE id = '$id'";
			$application_id = $this->db->get_first($sql) or die($sql);
			$sql = "SELECT date FROM repayments  WHERE id = '$id'";
			$r_date = $this->db->get_first($sql) or die($sql);
			$data['outstanding_total'] = $this->calculate_outstanding($application_id, $r_date);
			
			$data['outstanding_principal'] = $r['outstanding_principal'];
			//$data['outstanding_total'] = $r['outstanding_total'];
			$data['outstanding_interest'] = $r['outstanding_interest'];
			$data['outstanding_compound_interest'] = $r['outstanding_compound_interest'];
			$data['outstanding_interest_growth'] = $r['outstanding_interest_growth'];
			$data['outstanding_late_fee'] = $r['outstanding_late_fee'];
			$data['outstanding_late_interest'] = $r['outstanding_late_interest'];
			$data['outstanding_contract_variation_fee'] = $r['outstanding_contract_variation_fee'];
			
			$data['paid_principal'] = number_format($r['principal'], 2);
			$data['paid_interest'] = number_format($r['interest'], 2);
			$data['purchase_option'] = $r['purchase_option'];
			$data['paid_legal_fee'] = number_format($r['legal_fee'], 2);
			$data['paid_acceptance_fee'] = number_format($r['acceptance_fee'], 2);
			$data['paid_contract_variation_fee'] = number_format($r['contract_variation_fee'], 2);
			$data['paid_cheque_dishonoured_fee'] = number_format($r['cheque_dishonoured_fee'], 2);
			$data['paid_termination_fee'] = number_format($r['termination_fee'], 2);
			$data['paid_late_fee'] = number_format($r['late_fee'], 2);
			$data['paid_late_interest'] = number_format($r['late_interest'], 2);
			$data['total'] = number_format($r['principal']+$r['interest']+$r['legal_fee']+$r['acceptance_fee']+$r['contract_variation_fee']+$r['cheque_dishonoured_fee']+$r['unsuccessful_giro_fee']+$r['termination_fee']+$r['late_fee']+$r['late_interest'], 2);
			
			$data['receipt_number'] = $r['receipt_number'];
			$data['remarks'] = ($r['remarks'] == 'Administrative Fee' ) ? '' : $r['remarks'];
			$data['book'] = $r['book'];
			
			$data['borrower'] = $customer[0] = $r['borrower'];
			$data['borrower_uid'] = $customer[1] = $r['uid'];
			if($r['sms_phone']) $phone[] = "SMS Phone: ".$r['sms_phone'];
			if($r['hand_phone']) $phone[] = "Hand Phone: ".$r['hand_phone'];
			$data['phone'] = implode(", ", $phone);
			$data['account_number'] = $r['account_number'];
			$data['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y'));
			$data['payment_type'] = $r['payment_type'];
			$data['transaction_number'] = $r['transaction_number'];
			
			$data['paid_permit_fee'] = number_format($r['legal_fee'] + $r['acceptance_fee'] + $r['contract_variation_fee'] + $r['cheque_dishonoured_fee'] + $r['termination_fee'] + $r['renewal_fee'] + $r['late_fee'], 2);
			
			$model2 = ($r['model_name2']) ? ' / '.$r['model_name2'] : '';
			$model3 = ($r['model_name3']) ? ' / '.$r['model_name3'] : '';
			$model4 = ($r['model_name4']) ? ' / '.$r['model_name4'] : '';
			$model5 = ($r['model_name5']) ? ' / '.$r['model_name5'] : '';
			$data['model_names'] = $r['model_name'].$model2.$model3.$model4.$model5;

			$imei2 = ($r['model_desc2']) ? ' / '.$r['model_desc2'] : '';
			$imei3 = ($r['model_desc3']) ? ' / '.$r['model_desc3'] : '';
			$imei4 = ($r['model_desc4']) ? ' / '.$r['model_desc4'] : '';
			$imei5 = ($r['model_desc5']) ? ' / '.$r['model_desc5'] : '';
			$data['model_descs'] = $r['model_desc'].$imei2.$imei3.$imei4.$imei5;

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
		
		//$data['letter_head'] = letter_head();
		if(get_option("show_branch_selection")){
			$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE account_number = '".$r['account_number']."'");
			$data['letter_head'] = letter_head_branch($branch_id);
		}else{
			$data['letter_head'] = letter_head();
		}
		
		$data['lender_name'] = get_option('lender_name');
		
		if($this->db->get_first("SELECT id FROM repayments WHERE id = '$id' AND outstanding_principal <= 0 AND principal != 0"))
		{
			$data['final_settlement_notice'] = "<strong style=\"font-size: 12pt;\">This is the final and full settlement of the above invoice</strong>";
		}
		
		$html = $this->load->view("pdf/receipt", $data, true);
		//die($html);
		return $html;
	}

	function pdf_content_email($id)
	{
		$this->load->helper("letter_head");
		
		//unsuccessful_giro_fee removed as field is missing in repayments. as soon as field is found it should be used here.
		$sql = "SELECT 
		r.receipt_number, r.principal, r.outstanding_principal, r.outstanding_total, r.outstanding_interest, r.outstanding_compound_interest, r.outstanding_interest_growth, r.outstanding_late_fee, r.outstanding_late_interest, r.outstanding_contract_variation_fee, r.interest, r.legal_fee, r.acceptance_fee, r.contract_variation_fee, r.cheque_dishonoured_fee, r.termination_fee, r.late_fee, r.late_interest, b.name as borrower, b.uid, b.sms_phone, b.hand_phone, d.account_number as account_number, r.date, pt.name as payment_type, r.transaction_number, pyt.name as payer_type, r.remarks, bo.name as book
		FROM 
		repayments r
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
			
			$sql = "SELECT application_id FROM repayments  WHERE id = '$id'";
			$application_id = $this->db->get_first($sql) or die($sql);
			$sql = "SELECT date FROM repayments  WHERE id = '$id'";
			$r_date = $this->db->get_first($sql) or die($sql);
			$data['outstanding_total'] = $this->calculate_outstanding($application_id, $r_date);
			
			
			$data['discount'] = number_format($r['discount'],2);
			$data['total_rebate']=$this->db->get_first("SELECT sum(discount) FROM repayments WHERE account_number = '".$r['account_number']."'");
			
			//Repayment Details
			$data['outstanding_principal'] = $r['outstanding_principal'];
			//$data['outstanding_total'] = $r['outstanding_total'];
			$data['outstanding_interest'] = $r['outstanding_interest'];
			$data['outstanding_compound_interest'] = $r['outstanding_compound_interest'];
			$data['outstanding_interest_growth'] = $r['outstanding_interest_growth'];
			$data['outstanding_late_fee'] = $r['outstanding_late_fee'];
			$data['outstanding_late_interest'] = $r['outstanding_late_interest'];
			$data['outstanding_contract_variation_fee'] = $r['outstanding_contract_variation_fee'];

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
			$data['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y'));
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
		
		$data['letter_head'] = letter_head();
		if(get_option("show_branch_selection")){
			$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE account_number = '".$r['account_number']."'");
			$data['letter_head'] = letter_head_branch($branch_id);
		}else{
			$data['letter_head'] = letter_head();
		}
		$data['lender_name'] = get_option('lender_name');
		
		if($this->db->get_first("SELECT id FROM repayments WHERE id = '$id' AND outstanding_principal = 0 AND principal != 0"))
		{
			$data['final_settlement_notice'] = "<strong style=\"font-size: 12pt;\">This is the final and full settlement of the above invoice</strong>";
		}
		
		$html = $this->load->view("pdf/email_receipt_customer_copy", $data, true);
		//die($html);
		return $html;
	}
	function pdf_content_email_customer($id)
	{
		$this->load->helper("letter_head");
		
		
		//unsuccessful_giro_fee removed as field is missing in repayments. as soon as field is found it should be used here.
		$sql = "SELECT 
		r.receipt_number, r.principal, r.outstanding_principal, r.outstanding_total, r.outstanding_interest, r.outstanding_compound_interest, r.outstanding_interest_growth, r.outstanding_late_fee, r.outstanding_late_interest, r.outstanding_contract_variation_fee, r.interest, r.legal_fee, r.acceptance_fee, r.contract_variation_fee, r.cheque_dishonoured_fee, r.termination_fee, r.late_fee, r.late_interest, b.name as borrower, b.uid, b.sms_phone, b.hand_phone, d.account_number as account_number, r.date, pt.name as payment_type, r.transaction_number, pyt.name as payer_type, r.remarks, bo.name as book
		,r.discount, r.discount_percent
		FROM 
		repayments r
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
			$data['discount'] = number_format($r['discount'],2);
			$data['discount_percent'] = number_format($r['discount_percent'],2);
			$data['total_rebate']=$this->db->get_first("SELECT sum(discount) FROM repayments WHERE account_number = '".$r['account_number']."'");
			

			$sql = "SELECT application_id FROM repayments  WHERE id = '$id'";
			$application_id = $this->db->get_first($sql) or die($sql);
			$sql = "SELECT date FROM repayments  WHERE id = '$id'";
			$r_date = $this->db->get_first($sql) or die($sql);
			$data['outstanding_total'] = $this->calculate_outstanding($application_id, $r_date);
			
			//Repayment Details
			$data['outstanding_principal'] = $r['outstanding_principal'];
			//$data['outstanding_total'] = $r['outstanding_total'];
			$data['outstanding_interest'] = $r['outstanding_interest'];
			$data['outstanding_compound_interest'] = $r['outstanding_compound_interest'];
			$data['outstanding_interest_growth'] = $r['outstanding_interest_growth'];
			$data['outstanding_late_fee'] = $r['outstanding_late_fee'];
			$data['outstanding_late_interest'] = $r['outstanding_late_interest'];
			$data['outstanding_contract_variation_fee'] = $r['outstanding_contract_variation_fee'];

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
			$data['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y'));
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
		
		$data['letter_head'] = letter_head();
		if(get_option("show_branch_selection")){
			$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE account_number = '".$r['account_number']."'");
			$data['letter_head'] = letter_head_branch($branch_id);
		}else{
			$data['letter_head'] = letter_head();
		}
		
		$data['lender_name'] = get_option('lender_name');
		
		if($this->db->get_first("SELECT id FROM repayments WHERE id = '$id' AND outstanding_principal <= 0 AND principal != 0"))
		{
			$data['final_settlement_notice'] = "<strong style=\"font-size: 12pt;\">This is the final and full settlement of the above invoice</strong>";
		}
		
		$html = $this->load->view("pdf/email_receipt_customer_copy", $data, true);
		//die($html);
		return $html;
	}
	
	function print_payment_due($opening_date, $closing_date, $type)
	{
		$html = $this->payment_due_content($opening_date, $closing_date, $type);
		$pdf_report_url = HOMEPATH."/files/payment_due/payment_due-".time().".pdf";
		//die($html);
		load_helper("mpdf");
		mpdf ($pdf_report_url, $html, false, 'landscape');
	}
	
	function payment_due_content($opening_date, $closing_date, $type)
	{
		$show_contact = true;
		$current_date = date('Y-m-d');
		
		$agent_id = G('agent_id');
		if($agent_id) $agent_clause = "AND ag.id = '$agent_id'";
		
		if($type == "Due" || $type == "Due + filter < 20 cents")
		{
			$date_clause = "AND due_date >= '$opening_date'";
			$followup_clause = "AND followup_date >= '$opening_date'";
			$blacklisted_clause = "AND b.blacklisted = '0'";
			if($type == "Due + filter < 20 cents")
			{
				$having_clause = "AND due_principal+due_interest > 0.20";
			}
		}
		else if($type == "Due and Outstanding(Past)") $date_clause = "";
		else if($type == "Due and Outstanding(Current)")
		{
			if(date('n', strtotime($closing_date)) > date('n', strtotime($opening_date)))
			{
				$opening_day = date('j', strtotime($opening_date));
				$closing_day = date('j', strtotime($closing_date));
				for($i = $opening_day; $i <= 31; $i++)
				{
					$virtual_days[] = $i;
				}
				for($i = $closing_day; $i >= 1; $i--)
				{
					$virtual_days[] = $i;
				}
				$virtual_days = "('".implode("', '", $virtual_days)."')";
				$date_clause = "AND date_format(due_date, '%d') IN $virtual_days";
			}
			else
			{
				$date_clause = "AND date_format(due_date, '%d') BETWEEN date_format('$opening_date', '%d') AND date_format('$closing_date', '%d')";
			}
		}
		else if($type == "Blacklisted")
		{
			$blacklisted_clause = "AND b.blacklisted = '1'";
			$loss_clause = "d.amount - (SELECT SUM(r.amount) FROM repayments r WHERE disbursement_id = d.id AND deleted = 0) as loss, ";
		}
		else if($type == "Due(WC)")
		{
			$show_contact = false;
			$date_clause = "AND due_date >= '$opening_date'";
			$followup_clause = "AND followup_date >= '$opening_date'";
			$blacklisted_clause = "AND b.blacklisted = '0'";
		}
		
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		
		$roles = session_get('role_label');
		if(stripos($roles, "manager") !== false)
		{
			$is_manager = true;
		}
		else
		{
			$is_manager = false;
		}
		
		if(!get_option("pdr_disable_permit_fee"))
		{
			$ps_other_fee_clause = "OR ps_other_fees > 0";
		}

		$followup_date_without_due_clause = "";
		if(get_option("pdrb_show_followup_without_dues"))
			$followup_date_without_due_clause = "OR (followup_date <= '$closing_date' $followup_clause) ";
		
		#PAYMENT DUES 
		$sql = "
		SELECT 
		ag.name as agent, d.date, d.first_payment_date, d.account_number, d.id as disbursement_id, d.amount as loan_amount, d.late_fee, b.id as bid, b.name as borrower, b.home_phone, b.hand_phone, b.work_phone, tf.name as payment_frequency, ap.id as application_id, d.Remarks, $loss_clause
		
		(SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_count, 
		
		IFNULL(SUM(r.principal), 0) as paid_principal, 
		IFNULL(SUM(r.interest), 0) as paid_interest, 
		IF(d.interest_calculation_method_id IN(2, 3), IFNULL(SUM(r.principal), 0), IFNULL(SUM(r.principal+r.interest), 0)) as paid_amount, 
		IFNULL(SUM(r.late_fee+r.late_interest), 0) as paid_late_fee, 
		
		IF(d.interest_calculation_method_id = 2, d.amount, IFNULL((SELECT SUM(principal) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND date <= '$closing_date' AND deleted = 0), 0)) as psprincipal, 
		IF(d.interest_calculation_method_id = 2, d.amount, IFNULL((SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND date <= '$closing_date' AND deleted = 0), 0)) as psinterest, 
		
		IF(d.interest_calculation_method_id IN(2), d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND deleted = 0), IFNULL((SELECT SUM(principal+interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0), 0)) as psamount, 
		
		IF(d.interest_calculation_method_id = 2, 
			ROUND(
				interest_rate/100*(d.amount-IFNULL(SUM(r.principal), 0))*(
				PERIOD_DIFF(
					DATE_FORMAT(
						'$closing_date' 
						+ interval (DATE_FORMAT(d.first_payment_date, '%e') - DATE_FORMAT('$closing_date', '%e')) day 
						- interval IF(DATE_FORMAT(d.first_payment_date, '%e') > DATE_FORMAT('$closing_date', '%e'), 1, 0) month
					, '%Y%m'), 
					DATE_FORMAT(IFNULL((SELECT date FROM repayments WHERE date < '$closing_date'  AND disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1), d.first_payment_date - interval 1 month), '%Y%m'))
				), 
			2), 
			IFNULL((SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND date <= '$closing_date' AND deleted = 0), 0) - IFNULL(SUM(r.interest), 0)
		) as due_interest, 
		
		
		
		IF(d.interest_calculation_method_id IN(2), 0, IFNULL((SELECT SUM(principal) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND date <= '$closing_date' AND deleted = 0), 0) - IFNULL(SUM(r.principal), 0)
		) as due_principal, 
		
		IFNULL((SELECT SUM(contract_variation_fee) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND date BETWEEN '$opening_date' AND '$closing_date' AND deleted = 0), 0) - IFNULL((SELECT SUM(contract_variation_fee) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND date BETWEEN '$opening_date' AND '$closing_date' AND deleted = 0), 0) as ps_other_fees, 
		
		IF((SUM(r.interest)) - (SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND date <= '$closing_date' AND deleted = 0) > 0, (SUM(r.interest)) - (SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND date <= '$closing_date' AND deleted = 0), 0) as overpaid_interest, 
		
		IFNULL((SELECT amount FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1), 0) as last_paid_amount, 
		
		(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as last_paid_date, 
		
		IF(d.interest_calculation_method_id = 2, 
			'$closing_date' 
				+ interval (DATE_FORMAT(d.first_payment_date, '%e') - DATE_FORMAT('$closing_date', '%e')) day 
				- interval IF(DATE_FORMAT(d.first_payment_date, '%e') > DATE_FORMAT('$closing_date', '%e'), 1, 0) month, 
			(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND date <= '$closing_date' AND deleted = 0 ORDER by date DESC LIMIT 1)
		) as due_date,  
		
		IFNULL((SELECT next_call_date FROM calls WHERE application_id = ap.id AND next_call_date > due_date AND deleted = 0 ORDER BY next_call_date DESC LIMIT 1), '0000-00-00') as followup_date 

		FROM disbursements d 
		LEFT JOIN repayments r ON r.disbursement_id=d.id 
		LEFT JOIN applications ap ON d.application_id = ap.id  
		LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id 
		
		WHERE d.status = '0' $blacklisted_clause $ro_where $agent_clause AND ap.deleted = 0 AND r.deleted = 0

		GROUP BY d.id
		HAVING (
			(due_date <= '$closing_date' AND due_date >= d.first_payment_date $date_clause) OR 
			(followup_date <= '$closing_date' $followup_clause)
		) AND 
		psamount >= paid_amount - overpaid_interest AND 
		(due_principal > 0 OR due_interest > 0 $followup_date_without_due_clause $ps_other_fee_clause) 
		$having_clause
		
		ORDER BY due_date, REPLACE(REPLACE(d.account_number, (SELECT value FROM `options` WHERE name = 'account_number_suffix'), ''), (SELECT value FROM `options` WHERE name = 'account_number_prefix'), '')+0
		";
		
		//die($sql);
		
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			$totals = array();
			$dues_count = mysqli_num_rows($result);
			while($r = mysqli_fetch_assoc($result))
			{
				$contact_number = "";
				if($r['hand_phone']) $contact_number = "HP: ".$r['hand_phone'];
				if($r['home_phone']) $contact_number .= " Home: ".$r['home_phone'];
				if($r['work_phone']) $contact_number .= " O: ".$r['work_phone'];
				
				$r['due_amount'] = $r['due_principal'] + $r['due_interest'];
				if(floatval($r['overpaid_interest']) > 0.00)
				{
					$r['due_amount'] = $r['due_amount'] + $r['overpaid_interest'];
				}
				
				#new logic
				$repayment_calculation = json_decode($this->calculate_repayment($r['application_id'], date('d-m-Y')));
				$r['due_late_fee'] = $repayment_calculation->late_fee;
				
				if($r['loss'])
				{
					if($r['loss'] > 0) $r['borrower'] .= "<br />Loss: {$r['loss']}";
					else $r['borrower'] .= "<br />Profit: {$r['loss']}";
				}
				//if($r['Remarks'] && $r['skip_count'] == 0) $asterix = "*";
				if($r['Remarks']) $asterix = "*";
				else $asterix = "";
				
				if(is_admin() || $is_manager) $r['account_number'] .= "<br />[{$r['agent']}]";
				
				$repayment_url = site_url("repayment/add?application_id=".$r['application_id']);
				$call_url = site_url("follow_up/add?application_id=".$r['application_id']);
				$r['due_date'] = showdate($r['due_date'], get_option('date_display_format' , '%d-%m-%Y'));
				if($r['ps_other_fees'] > 0 && !get_option("pdr_disable_permit_fee")) $print_ps_other_fees = "<br />[{$r['ps_other_fees']}]";
				else $print_ps_other_fees = "";
				$dues[] = array(
					'due_date' => $r['due_date'],
					'followup_date' => showdate($r['followup_date'], get_option('date_display_format' , '%d-%m-%Y')), 
					'account_number' => $r['account_number'], 
					'borrower' => $r['borrower'], 
					'contact_number' => "<a href='$call_url'>".$contact_number."</a>", 
					'call_action' => "<a href='$call_url' style='font-size: 12px; text-decoration: none;'>(+)</a>", 
					'loan_amount' => $r['loan_amount'], 
					'payment_frequency' => $r['payment_frequency'], 
					'paid_principal' => $r['paid_principal'], 
					'paid_interest' => $r['paid_interest'], 
					'paid_late_fee' => $r['paid_late_fee'], 
					'due_amount' => "<a href='$repayment_url'>".$r['due_amount']."$asterix</a>$print_ps_other_fees", 
					'due_late_fee' => $r['due_late_fee'], 
					'last_paid_amount' => $r['last_paid_amount'], 
					'last_paid_date' => showdate($r['last_paid_date'], get_option('date_display_format' , '%d-%m-%Y'))
				);
				$totals['loan_amount'] += $r['loan_amount'];
				$totals['paid_principal'] += $r['paid_principal'];
				$totals['paid_interest'] += $r['paid_interest'];
				$totals['paid_late_fee'] += $r['paid_late_fee'];
				$totals['due_amount'] += $r['due_amount'];
			}
		}
		
		/*
		#REST stuff
		$sql ="
		SELECT 
		
		r.date, 
		
		d.amount-d.acceptance_fee - IFNULL((SELECT SUM(principal) as os_principal FROM repayments WHERE date < r.date AND disbursement_id = d.id), 0) as principal_due, 
		
		ROUND(interest_rate/100*(d.amount-d.acceptance_fee-IFNULL((SELECT SUM(principal) as os_principal FROM repayments WHERE date < r.date AND disbursement_id = d.id), 0)) * (
		PERIOD_DIFF(
			DATE_FORMAT(r.date + interval (DATE_FORMAT(d.date, '%e') - DATE_FORMAT(r.date, '%e')) day - interval IF(DATE_FORMAT(d.date, '%e') > DATE_FORMAT(r.date, '%e'), 1, 0) month, '%Y%m'), 
			DATE_FORMAT(IFNULL((SELECT date FROM repayments WHERE date < r.date  AND disbursement_id = d.id ORDER BY date DESC LIMIT 1), d.date), '%Y%m'))
		), 2) as interest_due, 
		
		r.interest as interest_payment, 
		
		r.date + interval (DATE_FORMAT(d.date, '%e') - DATE_FORMAT(r.date, '%e')) day - interval IF(DATE_FORMAT(d.date, '%e') > DATE_FORMAT(r.date, '%e'), 1, 0) month as closing_date_ps, 
		
		IFNULL((SELECT date FROM repayments WHERE date < r.date AND disbursement_id = d.id ORDER BY date DESC LIMIT 1), d.date) as opening_date_ps, 
		
		(PERIOD_DIFF(DATE_FORMAT(r.date + interval (DATE_FORMAT(d.date, '%e') - DATE_FORMAT(r.date, '%e')) day - interval IF(DATE_FORMAT(d.date, '%e') > DATE_FORMAT(r.date, '%e'), 1, 0) month, '%Y%m'), DATE_FORMAT(IFNULL((SELECT date FROM repayments WHERE date < r.date  AND disbursement_id = d.id ORDER BY date DESC LIMIT 1), d.date), '%Y%m'))) as period_diff, 
		
		r.principal as principal_payment, 
		
		d.amount-d.acceptance_fee-IFNULL((SELECT SUM(principal) as os_principal FROM repayments WHERE date < r.date AND disbursement_id = d.id), 0) - r.principal as os_principal, 
		
		ROUND((d.amount-d.acceptance_fee-IFNULL((SELECT SUM(principal) FROM repayments WHERE date < r.date AND disbursement_id = d.id), 0))*interest_rate/100* (
		PERIOD_DIFF(
			DATE_FORMAT(r.date + interval (DATE_FORMAT(d.date, '%e') - DATE_FORMAT(r.date, '%e')) day - interval IF(DATE_FORMAT(d.date, '%e') > DATE_FORMAT(r.date, '%e'), 1, 0) month, '%Y%m'), 
			DATE_FORMAT(IFNULL((SELECT date FROM repayments WHERE date < r.date  AND disbursement_id = d.id ORDER BY date DESC LIMIT 1), d.date), '%Y%m'))
		), 2)-r.interest as unpaid_interest 
		
		FROM disbursements d 
		LEFT JOIN repayments r on d.id = r.disbursement_id 
		WHERE d.id = '5674'
		";
		
		die($sql);
		*/
		
		
		
		$html = "
		<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">
		<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"en\" >
		<head>
			<style>
				body{padding: 10px; font-family: arial, helvetica, georgia;}
				* {font-size: 8pt;}
		
				table {width: 100%; /*page-break-after: always; page-break-inside: avoid;*/}
				table td, table th {vertical-align: top;text-align: left;}
		
				.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
				.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
				.listing th {width: 200px; text-align: left;font-weight: bold;}
				.listing td {}
		
				h1 {text-align: center; font-size: 10pt; text-decoration: none;}
				h2 {font-size: 11pt;}
			
				.bold {font-weight: bold;}
				.underline {text-decoration: underline;}
				.align_center {text-align: center;}
				.align_left {text-align: left;}
				.align_right {text-align: right;}
				.bg_ccc {background: #ccc;}
		
				.space{padding: 5px;}
			</style>
		</head>
		<body>
			<h2>Payment Due From ".showdate($opening_date, get_option('date_display_format' , '%d-%m-%Y'))." to ".showdate($closing_date, get_option('date_display_format' , '%d-%m-%Y'))."[$dues_count entries]</h2>
			<h4>Generated on: ".showdate($current_date, get_option('date_display_format' , '%d-%m-%Y'))."</h4>
			<table class=\"listing\" cellpadding=\"5\" width=\"100%\">
				<thead>
					<tr>
						<th class=\"bold\" style=\"border-top: 1px solid #000;\" rowspan=\"2\" width=\"7%\">Due Date</th>
						<th class=\"bold\" style=\"border-top: 1px solid #000;\" rowspan=\"2\" width=\"7%\">Followup</th>
						<th class=\"bold\" style=\"border-top: 1px solid #000;\" rowspan=\"2\" width=\"6%\">Account No</th>
						<th class=\"bold\" style=\"border-top: 1px solid #000;\" rowspan=\"2\">Customer</th>";
			if($show_contact) $html .= "<th class=\"bold\" style=\"border-top: 1px solid #000;\" rowspan=\"2\">Contact Number</th>";
			$html .= "
						<th class=\"bold\" style=\"border-top: 1px solid #000;\" rowspan=\"2\" width=\"6%\">Payment Frequency</th>
						<th class=\"bold\" style=\"border-top: 1px solid #000;\" rowspan=\"2\" width=\"6%\">Loan Amount</th>
						<th class=\"bold\" style=\"border-top: 1px solid #000; text-align:center;\" colspan=\"3\">Amount Paid till Date</th>
						<th class=\"bold\" style=\"border-top: 1px solid #000;\" rowspan=\"2\" width=\"6%\">Due Amount</th>
						<th class=\"bold\" style=\"border-top: 1px solid #000;\" rowspan=\"2\" width=\"6%\">Due Late Fee</th>
						<th class=\"bold\" style=\"border-top: 1px solid #000;\" rowspan=\"2\" width=\"6%\">Last Paid Amount</th>
						<th class=\"bold\" style=\"border-top: 1px solid #000;\" rowspan=\"2\" width=\"7%\">Last Paid Date</th>
					</tr>
					<tr>
						<th class=\"bold\" style=\"border-top: 1px solid #000;\" width=\"6%\">Principal</th>
						<th class=\"bold\" style=\"border-top: 1px solid #000;\" width=\"6%\">Interest</th>
						<th class=\"bold\" style=\"border-top: 1px solid #000;\" width=\"6%\">Late Fee</th>
					</tr>
				</thead>";
				foreach($dues as $k=>$r) {
				$html .= "
					<tr nobr=\"true\">
						<td width=\"7%\">{$r['due_date']}</td>
						<td width=\"7%\">{$r['followup_date']}{$r['call_action']}</td>
						<td width=\"6%\">{$r['account_number']}</td>
						<td>{$r['borrower']}</td>";
				if($show_contact) $html .= "<td>{$r['contact_number']}</td>";
				$html .= "
						<td width=\"6%\">{$r['payment_frequency']}</td>
						<td width=\"6%\">{$r['loan_amount']}</td>
						<td width=\"6%\">{$r['paid_principal']}</td>
						<td width=\"6%\">{$r['paid_interest']}</td>
						<td width=\"6%\">{$r['paid_late_fee']}</td>
						<td width=\"6%\">{$r['due_amount']}</td>
						<td width=\"6%\">{$r['due_late_fee']}</td>
						<td width=\"6%\">{$r['last_paid_amount']}</td>
						<td width=\"7%\">{$r['last_paid_date']}</td>
					</tr>";
				}
				$html .= "
					<tr nobr=\"true\">
						<td width=\"7%\"></td>
						<td width=\"7%\"></td>
						<td width=\"6%\"></td>
						<td class=\"bold\">Total</td>";
				if($show_contact) $html .= "<td></td>";
				$html .= "<td></td>
						<td class=\"bold\" width=\"6%\">{$totals['loan_amount']}</td>
						<td class=\"bold\" width=\"6%\">{$totals['paid_principal']}</td>
						<td class=\"bold\" width=\"6%\">{$totals['paid_interest']}</td>
						<td class=\"bold\" width=\"6%\">{$totals['paid_late_fee']}</td>
						<td class=\"bold\" width=\"6%\">{$totals['due_amount']}</td>
						<td class=\"bold\" width=\"6%\">{$totals['due_late_fee']}</td>
						<td width=\"6%\"></td>
						<td width=\"7%\"></td>
					</tr>
			</table>
		</body>
		</html>
";
		if(!$show_contact) die($html);
		return $html;
		
	}
	
	function mpdf($destination, $html, $page_layout = 'landscape', $mode = 'I', $pdf_pass='')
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
		if($mode=='F'){
			if(get_option("enable_receipt_protection")) {
			$mpdf->SetProtection(array(),$pdf_pass);
			}
		}
		$mpdf->WriteHTML($html);
		
		
		$mpdf->Output($destination , $mode);
		//die();
	}
	
	function calculate_repayment_from_disbursement($disbursement_id = '', $date = '')
	{
		if(!$disbursement_id) $disbursement_id = $_GET['disbursement_id'];
	
		$disbursement_id = $this->db->mres($disbursement_id);
		$application_id = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '$disbursement_id'");
		die($this->calculate_repayment($application_id, $date));
	}
	
	function calculate_repayment($application_id = '', $date = '')
	{
		if(!$application_id) $application_id = $_GET['application_id'];
		
		if(!$date) $date = isset($_GET['date']) ? trim($_GET['date']) : '';
		if($date) {
			$date = trim($date);
			$date = iso_date($date, get_option('date_input_format', '%d-%m-%Y'));
		} else {
			$date = date('Y-m-d');
		}
		
		//Deduct 1 day from the date to ignore late fee and late interest for the date the person is paying money on
		//Edit - calculate_due is now ignoring lf/li if due date = closing/queried date so the code below is commented
		//$date = date('Y-m-d', strtotime('-1 day', strtotime($date)));
	
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$application_id'");
		$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications WHERE id = '$application_id'");
		$borrower_email = $this->db->get_first("SELECT email FROM borrowers WHERE id = '$borrower_id'");
		
		$sms_phone=$this->db->get_first("SELECT sms_phone FROM `borrowers` where id='$borrower_id'");
		$home_phone=$this->db->get_first("SELECT home_phone FROM `borrowers` where id='$borrower_id'");
		$hand_phone=$this->db->get_first("SELECT hand_phone FROM `borrowers` where id='$borrower_id'");
		$work_phone=$this->db->get_first("SELECT work_phone FROM `borrowers` where id='$borrower_id'");
		$phone='';
		if(!empty($hand_phone)){
			$phone=$hand_phone;
		}else if(!empty($sms_phone)){
			$phone=$hand_phone;
		}else if(!empty($home_phone)){
			$phone=$hand_phone;
		}else if(!empty($work_phone)){
			$phone=$hand_phone;
		}
		
		
		if(get_option('enable_audit_log') == 1) Audit_info::add('account_number' , $account_number);
		$return = calculate_due($disbursement_id, $date);
		
		$return['borrower_email']=$borrower_email;
		$return['phone']=$phone;
		
		//if(empty($return['closing_total'])){
		if($return['closing_total'] <=0 ){
			$db = load_class('database');
			//in case of a LF based verbal consolidation use the original PS of the loan
			if($db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0 AND late_fee > 0") > 0)
			{
				$installment_count = $db->get_first("SELECT installment_count FROM disbursements WHERE id = '$disbursement_id'");
				$ignore_inactive_ps = " AND 1 ";
			}
			//else use the active PS (- this basically means the original contract PS - this is wrongly commented i think 3/11/2015)
			//get the installment count by checking the number of active installments and the select the TOP # of installments based on that to get the original contract PS.
			else
			{
				$installment_count = $db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");
				$ignore_inactive_ps = " AND skip != '2' ";
			}
			//$sql = "SELECT * FROM (SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 and date >= '$date'ORDER BY date, id ASC LIMIT 1) as limited_ps WHERE date >= '$date' ORDER BY date ASC";
			$sql = "SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 and date >= '$date'ORDER BY date, id ASC LIMIT 1";
			$shedule=$db->get_rows($sql);
			foreach($shedule as $key=>$value){
				$cap = calculate_due($disbursement_id, $value['date']);
				$return['max_cap']=$cap;
			}
			
		}
		
		$interest = $this->db->get_first("SELECT IFNULL(SUM(interest), 0) as interest FROM repayments WHERE disbursement_id = '$disbursement_id' and deleted=0");	
		$compound_interest = $this->db->get_first("SELECT IFNULL(SUM(compound_interest), 0) as interest FROM repayments WHERE disbursement_id = '$disbursement_id' and deleted=0");	
		$ps_interest = $this->db->get_first("SELECT IFNULL(SUM(interest), 0) as interest FROM payment_schedule WHERE disbursement_id = '$disbursement_id' and deleted=0");	
		//$interest_paid=$interest - $compound_interest;
		if($interest > $compound_interest){
			$interest_paid=$interest - $compound_interest;
		}else{
			$interest_paid=$interest;
		}
		
		$interest_pending=$ps_interest - $interest_paid;
		//print_r($return);die();
		$return['interest_paid']=$interest_paid;
		
		// OLD CODE START
		/*
		//adjust already calculated interest
		//if(!empty($return['compound_interest'])){
			$adjusted_interest=$return['interest']-$return['compound_interest'];
		//}
		$return['interest_pending']=$interest_pending - $adjusted_interest;
		*/
		// OLD CODE END

		//adjust already calculated interest
		if($return['interest'] > $return['compound_interest'] && $return['interest'] > 0){
			$adjusted_interest=$return['interest']-$return['compound_interest'];
			$return['interest_pending']=$interest_pending - $adjusted_interest;
		}else{
			$return['interest_pending']=$interest_pending;
		}
		
		
		if(get_option('enable_rebate')){
			
			$total_ps_interest=$this->db->get_first("SELECT SUM(principal+interest) FROM payment_schedule WHERE disbursement_id = $disbursement_id AND skip = '0' AND deleted = 0 ");
			$last_ps=$this->db->get_first("SELECT principal FROM payment_schedule WHERE disbursement_id = $disbursement_id AND skip = '0' AND deleted = 0 order by date desc limit 1 ");
			$last_interest=$this->db->get_first("SELECT interest FROM payment_schedule WHERE disbursement_id = $disbursement_id AND skip = '0' AND deleted = 0 order by date desc limit 1 ");
			$last_ps_interest=$last_ps + $last_interest;
			
			$reward_applicable_after=$total_ps_interest - $last_ps_interest;
			
			$paid_principal=$this->db->get_first("SELECT IFNULL(SUM(principal), 0) as principal FROM repayments WHERE disbursement_id = $disbursement_id AND deleted = 0");
			$paid_interest=$this->db->get_first("SELECT IFNULL(SUM(interest - IF(compound_interest > 0 AND compound_interest <= interest , compound_interest, 0)), 0) as paid_interest FROM repayments WHERE disbursement_id = $disbursement_id AND deleted = 0");
			$paid_ps_interest=$paid_principal + $paid_interest;
			$total_rebate=0;
			$rebate_applicable=0;
			//if($paid_ps_interest >=$reward_applicable_after){
			$no_repayment_pending=$this->db->get_first("SELECT count(*) as total FROM payment_schedule WHERE disbursement_id = $disbursement_id AND skip = '0' AND deleted = 0 and date >='$date' ");
			$already_redemed=$paid_principal=$this->db->get_first("SELECT count(*) as total FROM repayments WHERE disbursement_id = $disbursement_id AND deleted = 0 and rebate_redeemed=1");
			if($no_repayment_pending <=1 && $already_redemed==0){
				$rebate_applicable=1;
				$rebate_redeemed=$this->db->get_first("SELECT rebate_redeemed FROM repayments WHERE disbursement_id = $disbursement_id AND deleted = 0");
				if($rebate_redeemed!=1){
					$total_rebate=$this->db->get_first("SELECT IFNULL(SUM(discount), 0) as discount FROM repayments WHERE disbursement_id = $disbursement_id AND deleted = 0");
				}else{
					
					
				}
			}else{
				$total_rebate=$this->db->get_first("SELECT rebate_redeemed_amount FROM repayments WHERE disbursement_id = $disbursement_id AND deleted = 0 and rebate_redeemed=1");			
			}
			$return['total_discount']=$this->db->get_first("SELECT IFNULL(SUM(discount), 0) as discount FROM repayments WHERE disbursement_id = $disbursement_id AND deleted = 0");
			$return['rebate_applicable']=$rebate_applicable;	
			$return['total_rebate']=number_format($total_rebate,2);	
			/*
			print "<br>paid_principal=$paid_principal";
			print "<br>paid_interest=$paid_interest";
			print "<br>total_ps_interest=$total_ps_interest";
			print "<br>last_ps_interest=$last_ps_interest";
			print "<br>reward_applicable_after=$reward_applicable_after";
			print "<br>rebate_applicable=$rebate_applicable";
			print "<br>total_rebate=$total_rebate";
			die();
			*/
			
			
			//calculate rebate percent for this repayment
			$return['discount_percent']=0;
			$rebate_log='';
			//print "<br>date=$date";
			
			$total_ps_interest=$this->db->get_first("SELECT SUM(principal+interest) FROM payment_schedule WHERE disbursement_id = $disbursement_id AND skip = '0' AND deleted = 0 and date < '$date'");
			$paid_principal=$this->db->get_first("SELECT IFNULL(SUM(principal), 0) as principal FROM repayments WHERE disbursement_id = $disbursement_id AND deleted = 0");
			$paid_interest=$this->db->get_first("SELECT IFNULL(SUM(interest - IF(compound_interest > 0 AND compound_interest <= interest , compound_interest, 0)), 0) as paid_interest FROM repayments WHERE disbursement_id = $disbursement_id AND deleted = 0");
			$paid_ps_interest=$paid_principal + $paid_interest;
			

			
			
			$rebate_log.="<br>date=$date";
			$next_ps_date=$this->db->get_first("Select date FROM payment_schedule WHERE date > '$date' and disbursement_id = $disbursement_id AND skip = '0' AND deleted = 0  order by date asc  LIMIT 1");
			$rebate_log.="<br>next_ps_date=$next_ps_date";
			
			if($next_ps_date && $total_ps_interest <= $paid_ps_interest){
				$next_ps_date_raw=date('d-m-Y',strtotime($next_ps_date));
				$due_on_next_ps=$this->calculate_repayment($application_id, $next_ps_date);
				$due_on_next_ps=json_decode($due_on_next_ps);
				
				$rebate_log.="<br>closing_total=".$due_on_next_ps->closing_total;
				$datediff = strtotime($next_ps_date) - strtotime($date);
				$days_before=round($datediff / (60 * 60 * 24));
				
				//FIND DISCOUNT FOR DATE RANGE
				$return['discount_percent']=$this->db->get_first("Select discount_percent FROM rebates WHERE days_from <= '$days_before' and days_to >= '$days_before'  LIMIT 1");
			}
			//print $rebate_log;
			
		}
		
		if(G('show_logs')) die($return['logs']);
		$return = json_encode($return);
	
		if($_GET['application_id'] && $_GET['date'])
		{
			die($return);
		}
		else
		{
			return $return;
		}
	}
	function calculate_outstanding($application_id = '', $date = '', $show_bad_debit_till_date=0)
	{
		if(!$application_id) $application_id = $_GET['application_id'];
		if(!$date) $date = date('Y-m-d', strtotime($_GET['date']));
		//payment_schedule
		//Deduct 1 day from the date to ignore late fee and late interest for the date the person is paying money on
		//Edit - calculate_due is now ignoring lf/li if due date = closing/queried date so the code below is commented
		//$date = date('Y-m-d', strtotime('-1 day', strtotime($date)));
	
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$application_id'");
		$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications WHERE id = '$application_id'");
		$borrower_email = $this->db->get_first("SELECT email FROM borrowers WHERE id = '$borrower_id'");
		
		if(get_option('enable_audit_log') == 1) Audit_info::add('account_number' , $account_number);
		
		$return = calculate_due_at_end_of_date($disbursement_id, $date, '', $show_bad_debit_till_date);
		
		//print "<pre>";print_r($return);die();
		$return['borrower_email']=$borrower_email;
		//late_interest
		//if(empty($return['closing_total'])){
		if($return['closing_total'] <=0 ){
			$db = load_class('database');
			//in case of a LF based verbal consolidation use the original PS of the loan
			if($db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0 AND late_fee > 0") > 0)
			{
				$installment_count = $db->get_first("SELECT installment_count FROM disbursements WHERE id = '$disbursement_id'");
				$ignore_inactive_ps = " AND 1 ";
			}
			//else use the active PS (- this basically means the original contract PS - this is wrongly commented i think 3/11/2015)
			//get the installment count by checking the number of active installments and the select the TOP # of installments based on that to get the original contract PS.
			else
			{
				$installment_count = $db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");
				$ignore_inactive_ps = " AND skip != '2' ";
			}
			//$sql = "SELECT * FROM (SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 and date >= '$date'ORDER BY date, id ASC LIMIT 1) as limited_ps WHERE date >= '$date' ORDER BY date ASC";
			$sql = "SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 AND skip = '0' and date >= '$date'ORDER BY date, id ASC LIMIT 1";
			$shedule=$db->get_rows($sql);
			foreach($shedule as $key=>$value){
				
				$cap = calculate_due($disbursement_id, $value['date']);
				$return['max_cap']=$cap;
			}
			
		}
		
		$interest = $this->db->get_first("SELECT IFNULL(SUM(interest), 0) as interest FROM repayments WHERE disbursement_id = '$disbursement_id' and deleted=0  and date <= '$date' and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");	
		$compound_interest = $this->db->get_first("SELECT IFNULL(SUM(compound_interest), 0) as interest FROM repayments WHERE disbursement_id = '$disbursement_id' and deleted=0 and date <= '$date' and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");	
		$ps_interest = $this->db->get_first("SELECT IFNULL(SUM(interest), 0) as interest FROM payment_schedule WHERE disbursement_id = '$disbursement_id' and deleted=0 AND skip = '0' ");	
		
		//ADDITON AFTER MAX CREDIT BUG REPORTED FOR CONSOLIDATION
		/*
		$late_fee = $this->db->get_first("SELECT IFNULL(SUM(late_fee), 0) as interest FROM repayments WHERE disbursement_id = '$disbursement_id' and deleted=0  and date <= '$date' and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");	
		
		$late_interest = $this->db->get_first("SELECT IFNULL(SUM(late_interest), 0) as interest FROM repayments WHERE disbursement_id = '$disbursement_id' and deleted=0  and date <= '$date' and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");	
		
		$ps_late_fee = $this->db->get_first("SELECT IFNULL(SUM(late_fee), 0) as interest FROM payment_schedule WHERE disbursement_id = '$disbursement_id' and deleted=0 AND skip = '0' ");	
		$ps_late_interest = $this->db->get_first("SELECT IFNULL(SUM(late_interest), 0) as interest FROM payment_schedule WHERE disbursement_id = '$disbursement_id' and deleted=0 AND skip = '0' ");	
		$late_fee_pending=$ps_late_fee - $late_fee;
		$late_interest_pending=$ps_late_interest - $late_interest;
		*/
		$late_fee_pending = $this->db->get_first("SELECT IFNULL(SUM(late_fee), 0) as interest FROM payment_schedule WHERE disbursement_id = '$disbursement_id' and deleted=0 AND skip = '0' and date > '$date' ");	
		$late_interest_pending = $this->db->get_first("SELECT IFNULL(SUM(late_interest), 0) as interest FROM payment_schedule WHERE disbursement_id = '$disbursement_id' and deleted=0 AND skip = '0' and date > '$date'");	
		

		//
		
		//$interest_paid=$interest - $compound_interest;
		if($interest > $compound_interest){
			$interest_paid=$interest - $compound_interest;
		}else{
			$interest_paid=$interest;
		}
		
		$interest_pending=$ps_interest - $interest_paid;
		//print_r($return);die();
		$return['interest_paid']=$interest_paid;
		

		//adjust already calculated interest
		if($return['interest'] > $return['compound_interest'] && $return['interest'] > 0){
			$adjusted_interest=$return['interest']-$return['compound_interest'];
			$return['interest_pending']=$interest_pending - $adjusted_interest;
		}else{
			$return['interest_pending']=$interest_pending;
		}
		
		
		
		if(G('show_logs')) die($return['logs']);
		
		$return = json_encode($return);
		
		$r=json_decode($return);
		$disbursement_date = $this->db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
		$borrower_type_id = $this->db->get_first("SELECT b.borrower_type_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id' ");
		$outstanding=0;
		if($r->full_os_principal > 0){
			$outstanding=$outstanding+$r->full_os_principal;
		}
		if($r->interest_pending > 0){
			$outstanding=$outstanding+$r->interest_pending;
		}
		if($r->interest > 0){
			$outstanding=$outstanding+$r->interest;
		}
		if($r->compound_interest > 0){
			//$outstanding=$outstanding+$r->compound_interest;
		}
		if($r->interest_growth > 0){
			//$outstanding=$outstanding+$r->interest_growth;
		}
		if($r->late_fee > 0){
			$outstanding=$outstanding+$r->late_fee;
		}
		if($r->late_interest > 0){
			$outstanding=$outstanding+$r->late_interest;
		}
		if($r->contract_variation_fee > 0){
			$outstanding=$outstanding+$r->contract_variation_fee;
		}
		
		
		$outstanding=$outstanding + $late_fee_pending + $late_interest_pending;
		
		if(strtotime($disbursement_date) >= strtotime("2015-10-01") && $borrower_type_id != '2' && !get_option("disable_arf_validations"))
		{
			$paid = round($this->db->get_first("SELECT SUM(principal) FROM repayments WHERE disbursement_id = '$disbursement_id' AND cheque_dishonour != '1' AND deleted = 0 and date <= '$date' and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))"), 2);
			$disbursement_principal = round($this->db->get_first("SELECT amount FROM disbursements WHERE id = '$disbursement_id'"), 2);
			//$due_principal = round($disbursement_principal - $paid, 2);
			$iprofits = $this->db->get_first("SELECT SUM(late_interest+late_fee+interest+acceptance_fee) FROM repayments WHERE disbursement_id = '$disbursement_id' AND deleted = 0  and date <= '$date' and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");
			
			$total_paid_so_far=$paid + $iprofits;
			$max_limit= $disbursement_principal * 2;
			//print $outstanding;die();
			if($total_paid_so_far + $outstanding > $max_limit){
				
				$outstanding=$max_limit - $total_paid_so_far;
			}
		}
		
		if($outstanding < 0){
			return '0';
		}else{
			return $outstanding;
		}
	}
	function calculate_outstanding_form4($application_id = '', $date = '', $show_bad_debit_till_date=0)
	{
		if(!$application_id) $application_id = $_GET['application_id'];
		if(!$date) $date = date('Y-m-d', strtotime($_GET['date']));
		//payment_schedule
		//Deduct 1 day from the date to ignore late fee and late interest for the date the person is paying money on
		//Edit - calculate_due is now ignoring lf/li if due date = closing/queried date so the code below is commented
		//$date = date('Y-m-d', strtotime('-1 day', strtotime($date)));
	
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$application_id'");
		$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications WHERE id = '$application_id'");
		$borrower_email = $this->db->get_first("SELECT email FROM borrowers WHERE id = '$borrower_id'");
		
		if(get_option('enable_audit_log') == 1) Audit_info::add('account_number' , $account_number);
		
		$return = calculate_due_at_end_of_date($disbursement_id, $date, '', $show_bad_debit_till_date);
		
		//print "<pre>";print_r($return);die();
		$return['borrower_email']=$borrower_email;
		//late_interest
		//if(empty($return['closing_total'])){
		if($return['closing_total'] <=0 ){
			$db = load_class('database');
			//in case of a LF based verbal consolidation use the original PS of the loan
			if($db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0 AND late_fee > 0") > 0)
			{
				$installment_count = $db->get_first("SELECT installment_count FROM disbursements WHERE id = '$disbursement_id'");
				$ignore_inactive_ps = " AND 1 ";
			}
			//else use the active PS (- this basically means the original contract PS - this is wrongly commented i think 3/11/2015)
			//get the installment count by checking the number of active installments and the select the TOP # of installments based on that to get the original contract PS.
			else
			{
				$installment_count = $db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");
				$ignore_inactive_ps = " AND skip != '2' ";
			}
			//$sql = "SELECT * FROM (SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 and date >= '$date'ORDER BY date, id ASC LIMIT 1) as limited_ps WHERE date >= '$date' ORDER BY date ASC";
			$sql = "SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 AND skip = '0' and date >= '$date'ORDER BY date, id ASC LIMIT 1";
			$shedule=$db->get_rows($sql);
			foreach($shedule as $key=>$value){
				
				$cap = calculate_due($disbursement_id, $value['date']);
				$return['max_cap']=$cap;
			}
			
		}
		
		$interest = $this->db->get_first("SELECT IFNULL(SUM(interest), 0) as interest FROM repayments WHERE disbursement_id = '$disbursement_id' and deleted=0  and date <= '$date' and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");	
		$compound_interest = $this->db->get_first("SELECT IFNULL(SUM(compound_interest), 0) as interest FROM repayments WHERE disbursement_id = '$disbursement_id' and deleted=0 and date <= '$date' and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");	
		$ps_interest = $this->db->get_first("SELECT IFNULL(SUM(interest), 0) as interest FROM payment_schedule WHERE disbursement_id = '$disbursement_id' and deleted=0 AND skip = '0' ");	
		
		//ADDITON AFTER MAX CREDIT BUG REPORTED FOR CONSOLIDATION
		/*
		$late_fee = $this->db->get_first("SELECT IFNULL(SUM(late_fee), 0) as interest FROM repayments WHERE disbursement_id = '$disbursement_id' and deleted=0  and date <= '$date' and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");	
		
		$late_interest = $this->db->get_first("SELECT IFNULL(SUM(late_interest), 0) as interest FROM repayments WHERE disbursement_id = '$disbursement_id' and deleted=0  and date <= '$date' and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");	
		
		$ps_late_fee = $this->db->get_first("SELECT IFNULL(SUM(late_fee), 0) as interest FROM payment_schedule WHERE disbursement_id = '$disbursement_id' and deleted=0 AND skip = '0' ");	
		$ps_late_interest = $this->db->get_first("SELECT IFNULL(SUM(late_interest), 0) as interest FROM payment_schedule WHERE disbursement_id = '$disbursement_id' and deleted=0 AND skip = '0' ");	
		$late_fee_pending=$ps_late_fee - $late_fee;
		$late_interest_pending=$ps_late_interest - $late_interest;
		*/
		$late_fee_pending = $this->db->get_first("SELECT IFNULL(SUM(late_fee), 0) as interest FROM payment_schedule WHERE disbursement_id = '$disbursement_id' and deleted=0 AND skip = '0' and date > '$date' ");	
		$late_interest_pending = $this->db->get_first("SELECT IFNULL(SUM(late_interest), 0) as interest FROM payment_schedule WHERE disbursement_id = '$disbursement_id' and deleted=0 AND skip = '0' and date > '$date'");	
		

		//
		
		//$interest_paid=$interest - $compound_interest;
		if($interest > $compound_interest){
			$interest_paid=$interest - $compound_interest;
		}else{
			$interest_paid=$interest;
		}
		
		$interest_pending=$ps_interest - $interest_paid;
		//print_r($return);die();
		$return['interest_paid']=$interest_paid;
		

		//adjust already calculated interest
		if($return['interest'] > $return['compound_interest'] && $return['interest'] > 0){
			$adjusted_interest=$return['interest']-$return['compound_interest'];
			$return['interest_pending']=$interest_pending - $adjusted_interest;
		}else{
			$return['interest_pending']=$interest_pending;
		}
		
		
		
		if(G('show_logs')) die($return['logs']);
		
		$return = json_encode($return);
		
		$r=json_decode($return);
		//print "<pre>";print_r($r);
		$disbursement_date = $this->db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
		$borrower_type_id = $this->db->get_first("SELECT b.borrower_type_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id' ");
		$outstanding=0;
		if($r->full_os_principal > 0){
			$outstanding=$outstanding+$r->full_os_principal;
		}
		if($r->interest_pending > 0){
			$outstanding=$outstanding+$r->interest_pending;
		}
		if($r->interest > 0){
			$outstanding=$outstanding+$r->interest;
		}
		if($r->compound_interest > 0){
			//$outstanding=$outstanding+$r->compound_interest;
		}
		if($r->interest_growth > 0){
			//$outstanding=$outstanding+$r->interest_growth;
		}
		if($r->late_fee > 0){
			$outstanding=$outstanding+$r->late_fee;
		}
		if($r->late_interest > 0){
			$outstanding=$outstanding+$r->late_interest;
		}
		if($r->contract_variation_fee > 0){
			$outstanding=$outstanding+$r->contract_variation_fee;
		}
		
		
		$outstanding=$outstanding + $late_fee_pending + $late_interest_pending;
		
		if(strtotime($disbursement_date) >= strtotime("2015-10-01") && $borrower_type_id != '2' && !get_option("disable_arf_validations"))
		{
			$paid = round($this->db->get_first("SELECT SUM(principal) FROM repayments WHERE disbursement_id = '$disbursement_id' AND cheque_dishonour != '1' AND deleted = 0 and date <= '$date' and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))"), 2);
			$disbursement_principal = round($this->db->get_first("SELECT amount FROM disbursements WHERE id = '$disbursement_id'"), 2);
			//$due_principal = round($disbursement_principal - $paid, 2);
			$iprofits = $this->db->get_first("SELECT SUM(late_interest+late_fee+interest+acceptance_fee) FROM repayments WHERE disbursement_id = '$disbursement_id' AND deleted = 0  and date <= '$date' and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))");
			
			$total_paid_so_far=$paid + $iprofits;
			$max_limit= $disbursement_principal * 2;
			//print $outstanding;die();
			if($total_paid_so_far + $outstanding > $max_limit){
				
				$outstanding=$max_limit - $total_paid_so_far;
			}
		}
		
		if($outstanding < 0){
			return array('total_os'=>0, 'full_os_principal'=>$r->full_os_principal, 'loan_closed'=>$r->loan_closed);
		}else{
			
			return array('total_os'=>$outstanding, 'full_os_principal'=>$r->full_os_principal, 'loan_closed'=>$r->loan_closed);
		}
	}
	function calculate_outstanding_bdr($application_id = '', $date = '')
	{
		if(!$application_id) $application_id = $_GET['application_id'];
		if(!$date) $date = date('Y-m-d', strtotime($_GET['date']));
		
		//Deduct 1 day from the date to ignore late fee and late interest for the date the person is paying money on
		//Edit - calculate_due is now ignoring lf/li if due date = closing/queried date so the code below is commented
		//$date = date('Y-m-d', strtotime('-1 day', strtotime($date)));
	
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$application_id'");
		$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications WHERE id = '$application_id'");
		$borrower_email = $this->db->get_first("SELECT email FROM borrowers WHERE id = '$borrower_id'");
		
		if(get_option('enable_audit_log') == 1) Audit_info::add('account_number' , $account_number);
		$return = calculate_due_at_end_of_date_bdr($disbursement_id, $date);
		
		$return['borrower_email']=$borrower_email;
		
		//if(empty($return['closing_total'])){
		if($return['closing_total'] <=0 ){
			$db = load_class('database');
			//in case of a LF based verbal consolidation use the original PS of the loan
			if($db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0 AND late_fee > 0") > 0)
			{
				$installment_count = $db->get_first("SELECT installment_count FROM disbursements WHERE id = '$disbursement_id'");
				$ignore_inactive_ps = " AND 1 ";
			}
			//else use the active PS (- this basically means the original contract PS - this is wrongly commented i think 3/11/2015)
			//get the installment count by checking the number of active installments and the select the TOP # of installments based on that to get the original contract PS.
			else
			{
				$installment_count = $db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");
				$ignore_inactive_ps = " AND skip != '2' ";
			}
			//$sql = "SELECT * FROM (SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 and date >= '$date'ORDER BY date, id ASC LIMIT 1) as limited_ps WHERE date >= '$date' ORDER BY date ASC";
			$sql = "SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 AND skip = '0' and date >= '$date'ORDER BY date, id ASC LIMIT 1";
			$shedule=$db->get_rows($sql);
			foreach($shedule as $key=>$value){
				
				$cap = calculate_due($disbursement_id, $value['date']);
				$return['max_cap']=$cap;
			}
			
		}
		
		$interest = $this->db->get_first("SELECT IFNULL(SUM(interest), 0) as interest FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' and deleted=0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) and date <= '$date'");	
		$compound_interest = $this->db->get_first("SELECT IFNULL(SUM(compound_interest), 0) as interest FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' and deleted=0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))  and date <= '$date'");	
		
		//$ps_interest = $this->db->get_first("SELECT IFNULL(SUM(interest), 0) as interest FROM payment_schedule WHERE disbursement_id = '$disbursement_id' and deleted=0  and date <= '$date'");	
		$ps_interest = $this->db->get_first("SELECT IFNULL(SUM(interest), 0) as interest FROM payment_schedule WHERE disbursement_id = '$disbursement_id' and deleted=0 AND skip = '0' ");	
		
		//ADDITON AFTER MAX CREDIT BUG REPORTED FOR CONSOLIDATION
		$late_fee_pending = $this->db->get_first("SELECT IFNULL(SUM(late_fee), 0) as interest FROM payment_schedule WHERE disbursement_id = '$disbursement_id' and deleted=0 AND skip = '0' and date > '$date' ");	
		$late_interest_pending = $this->db->get_first("SELECT IFNULL(SUM(late_interest), 0) as interest FROM payment_schedule WHERE disbursement_id = '$disbursement_id' and deleted=0 AND skip = '0' and date > '$date'");	
		//
		
		
		if($interest > $compound_interest){
			$interest_paid=$interest - $compound_interest;
		}else{
			$interest_paid=$interest;
		}
		
		$interest_pending=$ps_interest - $interest_paid;
		//print_r($return);die();
		$return['interest_paid']=$interest_paid;
		

		//adjust already calculated interest
		if($return['interest'] > $return['compound_interest'] && $return['interest'] > 0){
			$adjusted_interest=$return['interest']-$return['compound_interest'];
			$return['interest_pending']=$interest_pending - $adjusted_interest;
		}else{
			$return['interest_pending']=$interest_pending;
		}
		
		
		
		if(G('show_logs')) die($return['logs']);
		
		$return = json_encode($return);
		
		$r=json_decode($return);
		$disbursement_date = $this->db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
		$borrower_type_id = $this->db->get_first("SELECT b.borrower_type_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id' ");
		$outstanding=0;
		if($r->full_os_principal > 0){
			$outstanding=$outstanding+$r->full_os_principal;
		}
		if($r->interest_pending > 0){
			$outstanding=$outstanding+$r->interest_pending;
		}
		if($r->interest > 0){
			$outstanding=$outstanding+$r->interest;
		}
		if($r->compound_interest > 0){
			//$outstanding=$outstanding+$r->compound_interest;
		}
		if($r->interest_growth > 0){
			//$outstanding=$outstanding+$r->interest_growth;
		}
		if($r->late_fee > 0){
			$outstanding=$outstanding+$r->late_fee;
		}
		if($r->late_interest > 0){
			$outstanding=$outstanding+$r->late_interest;
		}
		if($r->contract_variation_fee > 0){
			$outstanding=$outstanding+$r->contract_variation_fee;
		}
		
		
		$outstanding=$outstanding + $late_fee_pending + $late_interest_pending;
		
		if(strtotime($disbursement_date) >= strtotime("2015-10-01") && $borrower_type_id != '2' && !get_option("disable_arf_validations"))
		{
			
			$paid = round($this->db->get_first("SELECT SUM(principal) FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' AND cheque_dishonour != '1' AND deleted = 0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))  and date <= '$date'"), 2);
			$disbursement_principal = round($this->db->get_first("SELECT amount FROM disbursements WHERE id = '$disbursement_id'"), 2);
			//$due_principal = round($disbursement_principal - $paid, 2);
			$iprofits = $this->db->get_first("SELECT SUM(late_interest+late_fee+interest+acceptance_fee) FROM repayments_bdr_view WHERE disbursement_id = '$disbursement_id' AND deleted = 0 and book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))  and date <= '$date'");
			$total_paid_so_far=$paid + $iprofits;
			$max_limit= $disbursement_principal * 2;
			if($total_paid_so_far + $outstanding > $max_limit){
				$outstanding=$max_limit - $total_paid_so_far;
			}
		}
		
		if($outstanding < 0){
			return '0';
		}else{
			return $outstanding;
		}
	}
	function total_cost_imposed($application_id = '', $date = '')
	{
		if(!$application_id) $application_id = $_GET['application_id'];
		if(!$date) $date = date('Y-m-d', strtotime($_GET['date']));
		
		//Deduct 1 day from the date to ignore late fee and late interest for the date the person is paying money on
		//Edit - calculate_due is now ignoring lf/li if due date = closing/queried date so the code below is commented
		//$date = date('Y-m-d', strtotime('-1 day', strtotime($date)));
	
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$application_id'");
		$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications WHERE id = '$application_id'");
		$borrower_email = $this->db->get_first("SELECT email FROM borrowers WHERE id = '$borrower_id'");
		
		if(get_option('enable_audit_log') == 1) Audit_info::add('account_number' , $account_number);
		$return = calculate_due_for_total_cost_imposed($disbursement_id, $date);
		
		
		
		
		//if(G('show_logs')) die($return['logs']);
		//print "<pre>";print_r($return);die();
		return $return;
		
	}
	
	//For account_number dropdown
	function account_numbers($type='edit')
	{
		ini_set('memory_limit','-1');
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
	
	function payment_schedules($application_id = '')
	{
		$where[] = "ps.skip = '$skip'";
		$where[] = "ps.deleted = 0";
		if($application_id) $where[] = "ps.application_id = '$application_id'";
		
		if(count($where)) $where = "WHERE ".implode(" AND ", $where);
		
		$sql = "
		SELECT ps.*, b.name as borrower, d.account_number
		FROM payment_schedule ps 
		LEFT JOIN applications ap ON ps.application_id = ap.id 
		LEFT JOIN disbursements d ON ap.id = d.application_id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id
		
		$where
		";
		
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$date = showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y'));
				$data[$r['id']] = $date . " - " . $r['account_number'] . " - " . $r['borrower'] . " - " . $r['principal'] ." + " . $r['interest'] . " = " . $r['amount'];
			}
		}

		return $data;
	}
	
	function payment_schedules_ajax($application_id)
	{
		$data = $this->payment_schedules($application_id);
		if(count($data))
		{
			$options = "<option value=''>Select</option>";
			foreach($data as $k => $v)
			{
				$options .= "<option value = \"$k\">$v</option>";
			}
		}
		else
		{
			$options = "<option value=''>No PS Found</option>";
		}
		die($options);
	}
	
	function calculate_dues($application_id = '', $date = '')
	{
		$opening_date = $closing_date = $date;
		
		#Get open loan details for the borrower
		$sql = "
		SELECT ap.id as application_id, d.id as disbursement_id, d.account_number, d.date, d.amount as amount, d.interest_rate, tf.name as interest_frequency, 
		(SELECT SUM(interest) as interest FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND deleted = 0) as interest, 
		(SELECT SUM(interest) as interest FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND deleted = 0 AND date <= '$opening_date') as interest_due_on_opening, 
		IF(interest_calculation_method_id = '2', d.amount, (SELECT SUM(principal) FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND deleted = 0)) as principal
		
		FROM applications ap 
		LEFT JOIN disbursements d ON ap.id = d.application_id 
		LEFT JOIN time_frequencies tf ON tf.id = d.interest_frequency_id
		
		WHERE ap.id = '$application_id' AND ap.deleted = 0 
		";
		//die($sql);
		$result = $this->db->query($sql);
		$r = mysqli_fetch_assoc($result);
				
		$disbursement_id = $r['disbursement_id'];
		$account_number = $r['account_number'];
		$date = showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y'));
		$opening_date_print = (strtotime($opening_date_print) > strtotime($r['date'])) ? showdate($opening_date, get_option('date_display_format' , '%d-%m-%Y')) : $date;
		$total_principal_due = $r['principal'];
		$total_interest_due = $r['interest'];
		$total_interest_due_on_opening = $r['interest_due_on_opening'];
		$logs .= "------------------------------------------------<br />Account Number: <a href='".site_url("/application/detailed_view/{$r['application_id']}")."'>$account_number</a><br />------------------------------------------------<br />";
		$amount = $r['amount'];
		$interest_rate = $r['interest_rate'];
		$interest_frequency = $r['interest_frequency'];
		$rate_of_interest = $interest_rate."% ".$interest_frequency;
		
		#-----------------------------------------------
		#Get Installment details - from payment_schedule
		#-----------------------------------------------
		$entries = array();
		$sql = "SELECT *, date_format(date, '%Y%m%d') as date_key FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND date BETWEEN '$opening_date' AND '$closing_date' AND skip = '0' AND deleted = 0";
		//echo $disbursement_id."<br />";
		//die($sql);
		$result1 = $this->db->query($sql);
		if(mysqli_num_rows($result1) > 0)
		{
			$installment_totals['principal'] = 0;
			$installment_totals['interest'] = 0;
			while($r1 = mysqli_fetch_assoc($result1))
			{
				#Creating entries for the left hand side of the borrower statement showing the dues
				
				#Date of installment in displayable format
				$date1 = showdate($r1['date'], get_option('date_display_format' , '%d-%m-%Y'));
				
				#Main due entries
				if($r1['principal'] > 0)
					$entries[$r1['date_key']][] = array('date' => $date1, 'type' => 'Principal', 'amount' => $r1['principal']);
				if($r1['interest'] > 0)
					$entries[$r1['date_key']][] = array('date' => $date1, 'type' => 'Interest', 'amount' => $r1['interest']);
				if($r1['late_fee'] > 0)
					$entries[$r1['date_key']][] = array('date' => $date1, 'type' => 'Late Fee', 'amount' => $r1['late_fee']);
				if($r1['legal_fee'] > 0)
					$entries[$r1['date_key']][] = array('date' => $date1, 'type' => 'Legal Fee', 'amount' => $r1['legal_fee']);
				if($r1['renewal_fee'] > 0)
					$entries[$r1['date_key']][] = array('date' => $date1, 'type' => 'Renewal Fee', 'amount' => $r1['renewal_fee']);
				if($r1['contract_variation_fee'] > 0)
					$entries[$r1['date_key']][] = array('date' => $date1, 'type' => 'Contract Variation Fee', 'amount' => $r1['contract_variation_fee']);
				if($r1['cheque_dishonour_fee'] > 0)
					$entries[$r1['date_key']][] = array('date' => $date1, 'type' => 'Cheque Dishonour Fee', 'amount' => $r1['cheque_dishonour_fee']);
				if($r1['termination_fee'] > 0)
					$entries[$r1['date_key']][] = array('date' => $date1, 'type' => 'Termination Fee', 'amount' => $r1['termination_fee']);
				
				#Totals of principal and interest of the dues in the time span
				$installment_totals['principal'] += $r1['principal'];
				$installment_totals['interest'] += $r1['interest'];
			}
		}
		
		#---------------------------------------
		#Get Repayment details - from repayments
		#---------------------------------------
		$totals = array();
		$sql = "SELECT *, date_format(date, '%Y%m%d') as date_key FROM repayments WHERE disbursement_id = '$disbursement_id' AND date BETWEEN '$opening_date' AND '$closing_date' AND deleted = 0";
		//die($sql);
		$result2 = $this->db->query($sql);
		if(mysqli_num_rows($result2) > 0)
		{
			while($r2 = mysqli_fetch_assoc($result2))
			{
				#Date of repayment in displayable format
				$date2 = showdate($r2['date'], get_option('date_display_format' , '%d-%m-%Y'));
				
				#If the repayment has an acceptance fee(charged automatically without a payment schedule) then create a new due entry in the borrower statement to balance it
				if($r2['acceptance_fee'] && $r2['acceptance_fee'] != 0.00)
				{
					$entries[$r2['date_key']][] = array('date' => $date2, 'type' => 'Administrative Fee', 'amount' => $r2['acceptance_fee']);
				}
				
				#Repayment entries - being stored in same array as the due entries. Different indices are used to display the data on the right side of the statement
				$entries[$r2['date_key']][] = array(
					'date' => $date2, 
					'principal' => $r2['principal'], 
					'amount_paid' => $r2['amount'], 
					'principal' => $r2['principal'], 
					'interest' => $r2['interest'] + $r2['late_interest'],  
					'permit_fee' => $r2['permit_fee']
					);
				
				#Totals of the repayment for the last row at the bottom
				$totals['amount_paid'] += $r2['amount'];
				$totals['principal_paid'] += $r2['principal'];
				$totals['inclusive_interest_paid'] += $r2['interest'] + $r2['late_interest'];
				$totals['interest_paid'] += $r2['interest'];
				$totals['late_interest_paid'] += $r2['late_interest'];
				$totals['permit_fee_paid'] += $r2['permit_fee'];
			}
		}
		
		ksort($entries);
		
		#---------------------------------------------------------
		#Late interest and Late fee calculation - added at the end
		#---------------------------------------------------------
		#Late interest and Late fee if there are unpaid payment schedules
		#Get all repayments and Payment schedules. Cancell off the fully paid ones. Remaining payment schedule will be used to calculate late fee and late interest.
		
		#Variables for calculation of late interest and late fee
		$sql = "SELECT late_fee, late_interest_rate, interest_frequency_id FROM disbursements WHERE id = '$disbursement_id'";
		$result4 = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result4) == 1)
		{
			$r4 = mysqli_fetch_assoc($result4);
			$late_fee_rate = $r4['late_fee'];
			$late_interest_rate = $r4['late_interest_rate'];
			$interest_frequency_id = $r4['interest_frequency_id'];
			if($interest_frequency_id == "2")
			{
				$daily_late_interest_rate = $late_interest_rate/7;
				$logs .= "Daily late interest rate: $daily_late_interest_rate [$late_interest_rate/7]<br />";
			}
			if($interest_frequency_id == "3")
			{
				$daily_late_interest_rate = $late_interest_rate/14;
				$logs .= "Daily late interest rate: $daily_late_interest_rate [$late_interest_rate/14]<br />";
			}
			if($interest_frequency_id == "4")
			{
				$daily_late_interest_rate = $late_interest_rate/30;
				$logs .= "Daily late interest rate: $daily_late_interest_rate [$late_interest_rate/30]<br />";
			}
			if($interest_frequency_id == "5")
			{
				$daily_late_interest_rate = $late_interest_rate/365;
				$logs .= "Daily late interest rate: $daily_late_interest_rate [$late_interest_rate/365]<br />";
			}
			
		}
		
		#Repayments done
		$total_paid = 0;
		$sql = "SELECT * FROM repayments WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND deleted = 0 ORDER BY date ASC";
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query))
		{
			while($r3 = mysqli_fetch_assoc($query))
			{
				if($r3['amount'] > 0)
				{
					$repayments[] = array('date' => $r3['date'], 'principal' => $r3['principal'], 'interest' => $r3['interest'], 'late_fee' => $r3['late_fee']);
				}
			}
		}
		
		#Payment Schedule
		$query = $this->db->query("SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND date <= '$closing_date' AND deleted = 0 ORDER BY date ASC");
		if(mysqli_num_rows($query))
		{
			$due = array();
			while($r = mysqli_fetch_assoc($query))
			{
				$due[] = array('date' => $r['date'], 'principal' => $r['principal'], 'interest' => $r['interest']);
			}
		}
		
		#New logic
		$late_interest = 0;
		$late_fee = 0;
		foreach($due as $k => $installment)
		{
			$late_fee_raised = false;
			$installment_late_fee_charged = 0;
			$installment_late_fee = 0;
			if(count($repayments))
			{
				unset($old_rv_date);
				foreach($repayments as $rkey=>$rv)
				{
					$installment_late_fee_charged += $rv['late_fee'];
					if(!$freeze_date) $freeze_date = $installment['date'];
					if($rv['principal'] > 0)
					{
						//If the full principal was paid in the repayment
						if($rv['principal'] >= $installment['principal'] && $installment['principal'] > 0)
						{
							$datediff = diff_date($freeze_date, $rv['date']);
							//If it was paid late
							if($datediff > 0)
							{
								$installment_late_fee = $late_fee_rate;
								$late_interest += round($daily_late_interest_rate/100*$installment['principal']*$datediff, 2);
						
								$logs .= "Late payment of {$installment['principal']} due on {$installment['date']} not fully paid on {$rv['date']} - $daily_late_interest_rate/100*{$installment['principal']}*$datediff = ".($daily_late_interest_rate/100*$installment['principal']*$datediff)."<br />";
							}
							if($rv['principal'] > $installment['principal'])
							{
								$repayments[$rkey+1]['principal'] += $installment['principal'] - $rv['principal'];
							}
							$installment['principal'] -= $rv['principal'];
							unset($repayments[$rkey]);
							unset($freeze_date);
							break;
						}
						else if($rv['principal'] < $installment['principal'])
						{
							$datediff = diff_date($freeze_date, $rv['date']);
							$late_interest_days = min(diff_date($freeze_date, $rv['date']), diff_date($old_rv_date, $rv['date']));
							//If it was paid late
							if($datediff > 0)
							{
								$installment_late_fee = $late_fee_rate;
								$late_interest += round($daily_late_interest_rate/100*$installment['principal']*$late_interest_days, 2);
								
								$logs .= "Late payment of {$installment['principal']} due on {$installment['date']} not fully paid on {$rv['date']} - $daily_late_interest_rate/100*{$installment['principal']}*".$late_interest_days." = ".($daily_late_interest_rate/100*$installment['principal']*$late_interest_days)."<br />";
						
							}
							unset($repayments[$rkey]);
							$installment['principal'] -= $rv['principal'];
						}
						$old_rv_date = $rv['date'];
					}
					else
					{
						//This block of code seems to be useless.
						$datediff = diff_date($installment['date'], $closing_date);
						//If it was paid late
						if($datediff > 0)
						{
							$installment_late_fee = $late_fee_rate;
						}
					}
				}
				//If the last installment due was paid partly, calculate late interest till closing date for the unpaid part
				if($installment['principal'] > 0)
				{
					$datediff = diff_date($freeze_date, $closing_date);
					$late_interest_days = min(diff_date($freeze_date, $closing_date), diff_date($old_rv_date, $closing_date));
					
					$installment_late_fee = $late_fee_rate;
					$late_interest += round($daily_late_interest_rate/100*$installment['principal']*$late_interest_days, 2);
								
					$logs .= "Late payment of {$installment['principal']} due on {$installment['date']} not fully paid on $closing_date - $daily_late_interest_rate/100*{$installment['principal']}*".$late_interest_days." = ".($daily_late_interest_rate/100*$installment['principal']*$late_interest_days)."<br />";
				}
				$logs .= "Late fee: $installment_late_fee - $installment_late_fee_charged = ".round(max($installment_late_fee-$installment_late_fee_charged), 2)."<br />";
				$late_fee += max($installment_late_fee - $installment_late_fee_charged, 0);
			}
			else
			{
				$datediff = diff_date($installment['date'], $closing_date);
				//If it was paid late
				if($datediff > 0)
				{
					if(!$late_fee_raised)
					{
						$late_fee += $late_fee_rate;
					}
					$late_interest += round($daily_late_interest_rate/100*$installment['principal']*$datediff, 2);
					
					$logs .= "Payment of {$installment['principal']} due on {$installment['date']} - $daily_late_interest_rate/100*{$installment['principal']}*$datediff = ".($daily_late_interest_rate/100*$installment['principal']*$datediff)."<br />";
				}
			}
			unset($freeze_date);
		}
		$logs .= "Total Late Interest: $late_interest<br /><br /><br />";
		
		#Closing Data
		$closing_principal = $total_principal_due - $totals['principal_paid'];
		$closing_interest = round($total_interest_due_on_opening, 2) - round($totals['interest_paid'], 2) + round($installment_totals['interest'], 2);
		$closing_late_interest = $late_interest;
		$closing_permit_fee = $late_fee;
		
		$logs .= "Total interest paid in time period: {$totals['interest_paid']}<br /><br />";
		$logs .= "Closing interest: ".round($opening_interest, 2)." - ".round($totals['interest_paid'], 2)." + ".round($installment_totals['interest'], 2)." = $closing_interest<br /><br />";
		
		//die($logs);
		
		$return['principal'] = $closing_principal;
		$return['interest'] = $closing_interest;
		$return['late_fee'] = $late_fee;
		$return['late_interest'] = round($late_interest, 2);
		$return = json_encode($return);
		
		return $return;
	}
	
	function do_before_delete($id)
	{
		$this->load->helper("loan");
		quarter_check("repayments", $id); daily_check("repayments", $id);
		
		//to-be-deleted repayment's disbursement_id
		if($this->db->get_first("SELECT principal FROM repayments WHERE id = '$id'") > 0.00)
			$this->drdid = $this->db->get_first("SELECT disbursement_id FROM repayments WHERE id = '$id'");
		
		if(get_option('enable_mlcb_integration'))
		{
			/* (2016-02-15)Ryan: do mlcb reverse submit */
			$mlcb_submit_message = $this->submit_to_mlcb($id, true, false, false); /* repayment_id, negative, dont_goback */
			// flash_message("info", $mlcb_submit_message);

			if(!$this->submitted_to_mlcb && false) { /* added false to temporarily prevent breaking of delete process if mlcb submission is not successful */
				flash_message("error", "Repayment ID: $id not deleted.");
				goback();  /* goback so that the process will not continue to delete repayment */
			}
		}
	}
	
	function do_after_delete($id)
	{
		if($id != 0)
		{
			// if(!$this->db->query("DELETE FROM vouchers WHERE reference_number = '$id' AND pay_type='R'"))
			if(!$this->db->query("UPDATE vouchers SET deleted = 1 WHERE reference_number = '$id' AND pay_type='R'"))
			{
				flash_message("error", "Could not delete voucher entry for repayment #$id");
			}
			if($this->db->get_first("SELECT icm.name FROM disbursements d LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id WHERE d.id = '{$this->drdid}'") == "Rest Schedule" && $this->drdid && !get_option('disable_rs_loan_principal_adjustment_on_repayment'))
			{
				adjust_rs_installments("", $this->drdid);
			}

			$loan_status = $this->db->get_first("SELECT status FROM disbursements WHERE id = '{$this->drdid}'");
			if($loan_status == "1" || $loan_status == "2")
			{
				if($this->db->query("UPDATE disbursements d SET d.status = '0' WHERE d.id = '{$this->drdid}'"))
				{
					flash_message("success", "Rental re-opened.");
				}
				else
				{
					flash_message("error", "Failed to re-open Rental.");
				}
			}
		}
		update_payment_due($this->drdid);
		set_outstanding_principals($this->drdid);
	}

	function submit_to_mlcb_reverse($id)
	{
		$this->submit_to_mlcb($id, true);
	}
	function print_selected_reciept($id)
	{
		$this->load->helper('archive');
		$this->load->helper('download');
		load_helper("mpdf");
		$dir = HOMEPATH."/files/reciept/bulk";
		if(!is_dir($dir))
		{
			if(!mkdir($dir, 0777))
			{
				$error = error_get_last();
				die("Could not create folder: $dir - {$error['message']}");
			}
			chmod($dir, 0777);
		}
		$src = array();
		
		$ids = count($_POST['id']) ? $_POST['id'] : array($id);
		foreach($ids as $id)
		{
			$html = $this->pdf_content($id);
			$destination = "$dir/{$id}.pdf";
			$src[] = $destination;
			mpdf($destination, $html, false, 'portrait', "F");
			//$this->mpdf($destination, $html,'F','F');
			
		}
		
		$path = "files/reciept/bulk_reciepts.zip";
		$zip = HOMEPATH . "/$path";
		if(is_file($path)){
			unlink($zip);
		}
		
		//unlink($zip);
		zip_compress($src, $zip);
		$this->delete_directory($dir);
		
		$link = BASEURL . $path;
		flash_message("<a href=\"$link\">Download reciepts </a>");
		goback();
	}
	function email_receipts($id)
	{

		$ids = count($_POST['id']) ? $_POST['id'] : array($id);
		//print_r($ids);die();
		foreach($ids as $id)
		{
			
			//MESSAGE PART Start
						
						
						$subject= get_option("repayment_receipt_email_subject");
						$subject=empty($subject)?'Payment received':$subject;
						if(get_option("enable_receipt_protection")) {
						$message = get_option("repayment_receipt_email_message_encrpted");
						$default_message='Hi,

We have received a repayment of ${amount} on {date} for account number {account_number}.

Your receipt is attached and ready for viewing. To provide you with greater peace of mind, all electronic receipts delivered to you via your email have been password protected.

The format for the default password is DDMMYYYY, whereby DD is your birth date, MM is your birth month, YYYY is your birth year. For example, if your birthday falls on 9th August 1965, your unique password will be 09081965.

Thanks
{company}';
						}else{
						$message = get_option("repayment_receipt_email_message");
						$default_message='Hi,

We have received a repayment of ${amount} on {date} for account number {account_number}.

Thanks
{company}';
						}
						
						$message=empty($message)?$default_message:$message;
						$sms_date = $this->db->get_first("SELECT date FROM repayments WHERE id = '$id'");
						$sms_date = date('d-m-Y',strtotime($sms_date));
						#Do the tag replacement - $account_number, $amount, and $date are declares at the beginning of this function
						$company = get_option("lender_name");
						$company_address = get_option("address1");
						
						$os_total=$this->db->get_first("SELECT outstanding_total FROM `repayments` where id='".$id."'");

						$pf = $this->db->get_first("SELECT SUM(legal_fee+acceptance_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+renewal_fee+late_fee) FROM repayments WHERE id = '$id' ");
						
						$amount=$this->db->get_first("SELECT amount FROM `repayments` where id='".$id."'");
						$principal=$this->db->get_first("SELECT principal FROM `repayments` where id='".$id."'");
						$interest=$this->db->get_first("SELECT interest FROM `repayments` where id='".$id."'");
						$legal_fee=$this->db->get_first("SELECT legal_fee FROM `repayments` where id='".$id."'");
						$contract_variation_fee=$this->db->get_first("SELECT contract_variation_fee FROM `repayments` where id='".$id."'");
						$cheque_dishonoured_fee=$this->db->get_first("SELECT cheque_dishonoured_fee FROM `repayments` where id='".$id."'");
						$termination_fee=$this->db->get_first("SELECT termination_fee FROM `repayments` where id='".$id."'");
						$late_fee=$this->db->get_first("SELECT late_fee FROM `repayments` where id='".$id."'");
						$late_interest=$this->db->get_first("SELECT late_interest FROM `repayments` where id='".$id."'");
						$acceptance_fee=$this->db->get_first("SELECT acceptance_fee FROM `repayments` where id='".$id."'");
						$account_number=$this->db->get_first("SELECT account_number FROM `repayments` where id='".$id."'");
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
			
			//MESSAGE PART END
			
			
			$disbursement_id = $this->db->get_first("SELECT disbursement_id FROM repayments WHERE id = '$id'");
			$application_id = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '$disbursement_id'");
			$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications WHERE id = '$application_id'");
			$repayment_date = $this->db->get_first("SELECT date FROM repayments WHERE id = '$id'");
			$amount = $this->db->get_first("SELECT amount FROM repayments WHERE id = '$id'");
			$repayment_date=iso_date($repayment_date, get_option('date_input_format' , '%d-%m-%Y'));
			
			$borrower_email=$this->db->get_first("SELECT email FROM `borrowers` where id='".$borrower_id."'");
			$account_number=$this->db->get_first("SELECT account_number FROM `disbursements` where id='".$disbursement_id."'");
			
			
			
			
			//$borrower_email='contact.bablu@gmail.com';
			if(!empty($borrower_email)){
				
				$lender_name = get_option('lender_name');
				/*
				$message="Hi,<br><br>
				We have received a repayment of $".number_format($amount,2)." on ".$repayment_date." for account number $account_number.<br><br>
				Thanks<br>
				$lender_name";
				*/
				$this->send_repayment_email($id, $borrower_id, $borrower_email, $subject, nl2br($message));
				
			}
			
		}
		//die();
		flash_message("success", 'Email sent. For more details see Email Queue - Repayment');
		goback();
	}
			
	function submit_to_mlcb($id, $negative = false, $goback = true, $flash = '1')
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
			$disbursement_id = $this->db->get_first("SELECT disbursement_id FROM repayments WHERE id = '$id'");
			$application_id = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '$disbursement_id'");
			$repayment_date = $this->db->get_first("SELECT date FROM repayments WHERE id = '$id'");
			
			$PayStt = '';
			if($negative)
			{
				$PayStt = $this->db->get_first("SELECT mlcb_paystt FROM repayments WHERE id = '$id'");
			}
			if(!$PayStt)
			{
				if($this->is_closed_loan) 
					$PayStt = 'CL';
				
				if($this->is_goodwill_repayment) 
					$PayStt = 'CO';

				if($this->is_bad_debt_repayment) 
					$PayStt = 'BD';

				if(!$PayStt)
				{
					if($this->db->get_first("SELECT b.name FROM repayments r LEFT JOIN books b ON r.book_id = b.id WHERE r.id = '$id'") == "Bad Debt Book") 
						$PayStt = 'BD';
					else if($this->db->get_first("SELECT b.name FROM repayments r LEFT JOIN books b ON r.book_id = b.id WHERE r.id = '$id'") == "Goodwill Book") 
						$PayStt = 'CO';

					else if($this->db->get_first("SELECT d.status FROM repayments r LEFT JOIN disbursements d ON r.disbursement_id = d.id WHERE r.id = '$id'") == "1")
					{
						if($this->db->get_first("SELECT r.id FROM repayments r WHERE disbursement_id = '$disbursement_id' AND r.deleted = 0 ORDER BY date DESC, id DESC LIMIT 1") == $id)
							$PayStt = 'CL';
					}
				}
				if(!$PayStt)
				{
					$paystt_data = get_mlcb_paystt($disbursement_id, $repayment_date);
					$PayStt = $paystt_data['paystt'];
				}
				
				if(!$PayStt)
					$PayStt = 'OK';

				//set Paystt for repayment
				$this->db->query("UPDATE repayments SET mlcb_paystt = '$PayStt' WHERE id = '$id'");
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
			r.id as PayRefNo, 
			date_format(r.date, '%d/%b/%Y') as PayDat,  
			d.date as loan_date, 
			r.principal as PayAmt, 
			r.interest as PayIntAmt,
			'0.00' as PayUpfFee, 
			r.late_fee as PayLatFee, 
			r.acceptance_fee as PayAdmFee, 
			r.late_interest as PayOthFee, 
				'$PayStt' as PayStt
			
			FROM repayments r 
			LEFT JOIN disbursements d ON r.disbursement_id = d.id 
			LEFT JOIN applications ap ON d.application_id = ap.id

			WHERE r.id = '$id'";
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
						$apps = $this->db->get_first("SELECT apps FROM applications WHERE id = '$application_id'");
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
						$apps = $this->db->get_first("SELECT apps FROM applications WHERE id = '$application_id'");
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
					
				// if(strtotime(date('Y-m-d')) >= strtotime($prefix_start_date))
					//$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
				}
			}
			else
			{
				//$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix");
				//changed by Prashant on 21-12-2017 to handle migrated branch data
				if(get_option("branch_data_migrated")){
						$apps = $this->db->get_first("SELECT apps FROM applications WHERE id = '$application_id'");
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
			
			//(2016-07-28)Ryan: if bad debt, amounts should be zero
			if($r['PayStt'] == "BD")
			{
				$r['PayAmt'] = $r['PayIntAmt'] = $r['PayUpfFee'] = $r['PayLatFee'] = $r['PayAdmFee'] = $r['PayOthFee'] = '0.00';
			}
			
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
			// print_r($request_data);
			// die();
			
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

			$params = array();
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

			if($oa->SubLonPayRes->Stt == "Failed")
			{
				$submission_of_label = 'repayment';
				if($negative)
					$submission_of_label = 'reverse repayment';
					
				if($oa->SubLonPayRes->Err == "LonAppNo is invalid.")
					$message = "<span class='redtext'>Submission of $submission_of_label to MLCB failed. LonAppNo: ".$oa->SubLonPayRes->LonAppNo." is invalid. Try downloading the report in MLCB Application page first.</span>";
				else 
					$message = "<span class='redtext'>Submission of $submission_of_label to MLCB failed.</span><br /><br />$output<br /><br />LonAppNo: ".$oa->SubLonPayRes->LonAppNo." - "."Error: ".$oa->SubLonPayRes->Err."<br /><br />";

				if($negative)
				{
					$action = "loan_payment_reverse";
					$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => $action, 'module' => 'repayment', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
				}
				else 
				{
					$action = "loan_payment";
					$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => $action, 'module' => 'repayment', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
				}

				if($flash)
				{
					flash_message("error", $message);
				}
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

				if($negative)
				{
					$action = "loan_payment_reverse";
					$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => $action, 'module' => 'repayment', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
				}
				else 
				{
					$action = "loan_payment";
					$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => $action, 'module' => 'repayment', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
				}
				
				if($flash)
				{
					flash_message("error", $message);
				}
			}
			else
			{
				$submission_message = 'Repayment submitted to MLCB succesfully.';
				if($this->is_acceptance_fee_repayment) 
					$submission_message = 'Administrative fee submitted to MLCB succesfully.';
				
				if($this->is_goodwill_repayment) 
					$submission_message = 'Good Will repayment submitted to MLCB succesfully.';
				
				if($this->is_bad_debt_repayment) 
					$submission_message = 'Bad Debt repayment submitted to MLCB succesfully.';
				
				if($negative)
					$submission_message = 'Reverse repayment submission to MLCB is successfully submitted.';
				
				$message = "<span class='greentext'>$submission_message</span> Ref no: ".$oa->SubLonPayRes->DPRef;
				
				if($negative)
				{
					$action = "loan_payment_reverse";
					$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => $oa->SubLonPayRes->DPRef, 'reference_id' => $id, 'action' => $action, 'module' => 'repayment', 'created_at' => date('Y-m-d H:i:s'), 'params' => json_encode($params_array)));
				}
				else 
				{
					$action = "loan_payment";
					$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => $oa->SubLonPayRes->DPRef, 'reference_id' => $id, 'action' => $action, 'module' => 'repayment', 'created_at' => date('Y-m-d H:i:s'), 'params' => json_encode($params_array)));
				}

				if($flash)
				{
					flash_message("success", $message);
				}
				
				$this->submitted_to_mlcb = true;
			}
		}

		if($goback)
			goback();

		return $message;
		//die();
	}

	function get_paystt_logs($disbursement_id, $repayment_date)
	{
		$repayment_date = date('Y-m-d', strtotime($repayment_date));
		
		$paystt_data = get_mlcb_paystt($disbursement_id, $repayment_date);
		die($paystt_data['logs']);
	}

	//manual submission from mlcb ref module using form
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
			if($negative)
				$submission_of_label = 'reverse repayment';
				
			if($oa->SubLonPayRes->Err == "LonAppNo is invalid.")
				$message = "<span class='redtext'>Submission of $submission_of_label to MLCB failed. LonAppNo: ".$oa->SubLonPayRes->LonAppNo." is invalid. Try downloading the report in MLCB Application page first.</span>";
			else 
				$message = "<span class='redtext'>Submission of $submission_of_label to MLCB failed.</span><br /><br />$output<br /><br />LonAppNo: ".$oa->SubLonPayRes->LonAppNo." - "."Error: ".$oa->SubLonPayRes->Err."<br /><br />";

			if($negative)
			{
				$action = "loan_payment_reverse";
				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => $action, 'module' => 'repayment', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
			}
			else 
			{
				$action = "loan_payment";
				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => $action, 'module' => 'repayment', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
			}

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

			if($negative)
			{
				$action = "loan_payment_reverse";
				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => $action, 'module' => 'repayment', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
			}
			else 
			{
				$action = "loan_payment";
				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => $action, 'module' => 'repayment', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
			}
			
			flash_message("error", $message);
		}
		else
		{
			$submission_message = 'Repayment submitted to MLCB succesfully.';
			if($this->is_acceptance_fee_repayment) 
				$submission_message = 'Administrative fee submitted to MLCB succesfully.';
			
			if($this->is_goodwill_repayment) 
				$submission_message = 'Good Will repayment submitted to MLCB succesfully.';
			
			if($this->is_bad_debt_repayment) 
				$submission_message = 'Bad Debt repayment submitted to MLCB succesfully.';
			
			if($negative)
				$submission_message = 'Reverse repayment submission to MLCB is successfully submitted.';
			
			$message = "<span class='greentext'>$submission_message</span> Ref no: ".$oa->SubLonPayRes->DPRef;
			
			if($negative)
			{
				$action = "loan_payment_reverse";
				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => $oa->SubLonPayRes->DPRef, 'reference_id' => $id, 'action' => $action, 'module' => 'repayment', 'created_at' => date('Y-m-d H:i:s'), 'params' => json_encode($params_array)));
			}
			else 
			{
				$action = "loan_payment";
				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => $oa->SubLonPayRes->DPRef, 'reference_id' => $id, 'action' => $action, 'module' => 'repayment', 'created_at' => date('Y-m-d H:i:s'), 'params' => json_encode($params_array)));
			}

			flash_message("success", $message);
			
			$this->submitted_to_mlcb = true;
		}
		goback();
		//die();
	}
function delete_directory($dirname) {
         if (is_dir($dirname))
           $dir_handle = opendir($dirname);
     if (!$dir_handle)
          return false;
     while($file = readdir($dir_handle)) {
           if ($file != "." && $file != "..") {
                if (!is_dir($dirname."/".$file))
                     unlink($dirname."/".$file);
                else
                     delete_directory($dirname.'/'.$file);
           }
     }
     closedir($dir_handle);
     rmdir($dirname);
     return true;
}	

	function get_outstanding($application_id = '', $date = '')
	{
		if(!$application_id) $application_id = $_GET['application_id'];
		if(!$date) $date = date('Y-m-d', strtotime($_GET['date']));
		//Deduct 1 day from the date to ignore late fee and late interest for the date the person is paying money on
		//Edit - calculate_due is now ignoring lf/li if due date = closing/queried date so the code below is commented
		//$date = date('Y-m-d', strtotime('-1 day', strtotime($date)));
	
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
		$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE application_id = '$application_id'");
		$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications WHERE id = '$application_id'");
		$borrower_email = $this->db->get_first("SELECT email FROM borrowers WHERE id = '$borrower_id'");
		
		if(get_option('enable_audit_log') == 1) Audit_info::add('account_number' , $account_number);
		$return = calculate_due($disbursement_id, $date);
		
		$return['borrower_email']=$borrower_email;
		
		//if(empty($return['closing_total'])){
		if($return['closing_total'] <=0 ){
			$db = load_class('database');
			//in case of a LF based verbal consolidation use the original PS of the loan
			if($db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0 AND late_fee > 0") > 0)
			{
				$installment_count = $db->get_first("SELECT installment_count FROM disbursements WHERE id = '$disbursement_id'");
				$ignore_inactive_ps = " AND 1 ";
			}
			//else use the active PS (- this basically means the original contract PS - this is wrongly commented i think 3/11/2015)
			//get the installment count by checking the number of active installments and the select the TOP # of installments based on that to get the original contract PS.
			else
			{
				$installment_count = $db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");
				$ignore_inactive_ps = " AND skip != '2' ";
			}
			//$sql = "SELECT * FROM (SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 and date >= '$date'ORDER BY date, id ASC LIMIT 1) as limited_ps WHERE date >= '$date' ORDER BY date ASC";
			$sql = "SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 and date >= '$date'ORDER BY date, id ASC LIMIT 1";
			$shedule=$db->get_rows($sql);
			foreach($shedule as $key=>$value){
				
				$cap = calculate_due($disbursement_id, $value['date']);
				$return['max_cap']=$cap;
			}
			
		}
		
		$interest = $this->db->get_first("SELECT IFNULL(SUM(interest), 0) as interest FROM repayments WHERE disbursement_id = '$disbursement_id' and deleted=0 and date <= '$date'");	
		$compound_interest = $this->db->get_first("SELECT IFNULL(SUM(compound_interest), 0) as interest FROM repayments WHERE disbursement_id = '$disbursement_id' and deleted=0 and date <= '$date'");	
		$ps_interest = $this->db->get_first("SELECT IFNULL(SUM(interest), 0) as interest FROM payment_schedule WHERE disbursement_id = '$disbursement_id' and deleted=0 and date <= '$date'");	
		$interest_paid=$interest - $compound_interest;
		$interest_pending=$ps_interest - $interest_paid;
		//print_r($return);die();
		$return['interest_paid']=$interest_paid;
		
		
		//adjust already calculated interest
		$adjusted_interest=0;
		if($return['compound_interest'] > $return['interest']){
			$adjusted_interest=$return['interest']-$return['compound_interest'];
		}
		$return['interest_pending']=$interest_pending - $adjusted_interest;
		
		if(G('show_logs')) die($return['logs']);
		$r = json_encode($return);
		$r=json_decode($r);
						$disbursement_date = $this->db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
						$borrower_type_id = $this->db->get_first("SELECT b.borrower_type_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id' ");
						$outstanding=0;
						$os_principal=$r->full_os_principal;
						if($r->full_os_principal > 0){
							$outstanding=$outstanding+$r->full_os_principal;
						}else{
							$os_principal=0;
						}
						if($r->interest_pending > 0){
							$outstanding=$outstanding+$r->interest_pending;
						}
						if($r->interest > 0){
							$outstanding=$outstanding+$r->interest;
						}
						if($r->compound_interest > 0){
							//$outstanding=$outstanding+$r->compound_interest;
						}
						if($r->interest_growth > 0){
							//$outstanding=$outstanding+$r->interest_growth;
						}
						if($r->late_fee > 0){
							$outstanding=$outstanding+$r->late_fee;
						}
						if($r->late_interest > 0){
							$outstanding=$outstanding+$r->late_interest;
						}
						if($r->contract_variation_fee > 0){
							$outstanding=$outstanding+$r->contract_variation_fee;
						}
						if(strtotime($disbursement_date) >= strtotime("2015-10-01") && $borrower_type_id != '2' && !get_option("disable_arf_validations"))
						{
							$paid = round($this->db->get_first("SELECT SUM(principal) FROM repayments WHERE disbursement_id = '$disbursement_id' AND cheque_dishonour != '1' AND deleted = 0 and date <= '$date'"), 2);
							$disbursement_principal = round($this->db->get_first("SELECT amount FROM disbursements WHERE id = '$disbursement_id'"), 2);
							//$due_principal = round($disbursement_principal - $paid, 2);
							$iprofits = $this->db->get_first("SELECT SUM(late_interest+late_fee+interest+acceptance_fee) FROM repayments WHERE disbursement_id = '$disbursement_id' AND deleted = 0 and date <= '$date'");
							$total_paid_so_far=$paid + $iprofits;
							$max_limit= $disbursement_principal * 2;
							if($total_paid_so_far + $outstanding > $max_limit){
								$outstanding=$max_limit - $total_paid_so_far;
							}
						}
					
				return array('os_principal'=>$os_principal, 'os_interest'=>$return['interest_pending'], 'os_total'=>$outstanding);
	}

}
//End
