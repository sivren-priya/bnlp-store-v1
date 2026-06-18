<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	follow_up Module
	
*/
class follow_up extends form
{
	function __construct()
	{
		parent::form('calls');
		load_helper("loan");
		
		define('AJAX', false);
		
		$view_fields = array( 
							//'id' => array('class' => 'auto'), 
							'date' => array('class' => 'auto', 'type' => 'date'), 
							'account_number' => array('class' => 'auto', 'label' => 'Account', 'link' => 'application/detailed_view/{apid}'), 
							'borrower' => array('link' => 'borrower/detailed_view/{borrower_id}', 'class' => 'auto'), 
							'remarks', 
							'installment_date' => array('class' => 'auto', 'type' => 'date', 'label' => 'INS Date'), 
							'installment_amount' => array('class' => 'auto', 'type' => 'currency', 'label' => 'INS Amount'), 
							'next_call_date' => array('class' => 'auto', 'type' => 'date'), 
							'last_call_date' => array('class' => 'auto', 'type' => 'date'), 
							'last_paid_date' => array('class' => 'auto', 'type' => 'date'), 
							//'action_code' => array('class'=> 'auto', 'distinction' => 'true', 'label' => 'A.C.'), 
							);
		$this->set_view_fields($view_fields);
		
		$view_fields_a = array( 
							'last_paid_date' => array('type' => 'date'), 
							'contact', 
							);
		$this->set_view_fields_a($view_fields_a);
		
		$this->view_code = array(
								'select' => array(
												'c.*',
												'apid' => 'ap.id', 
												'account_number' => 'd.account_number', 
												'borrower' => 'b.name', 
												'borrower_id' => 'b.id', 
												'action_code' => 'ac.name', 
												'installment_date' => 'IFNULL(ps.date, (SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0 AND date <= NOW() ORDER BY date DESC LIMIT 1))', 
												'installment_amount' => 'IFNULL(ps.amount, (SELECT amount FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0 AND date <= NOW() ORDER BY date DESC LIMIT 1))',
												'last_paid_date' => "(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1)", 
												'contact' => "CONCAT(IF(b.sms_phone != '', CONCAT('SMS Phone: ', b.sms_phone), ''), ' ', CONCAT('Hand Phone: ', b.hand_phone), '')", 
												'last_call_date' => "(SELECT date FROM calls WHERE application_id = c.application_id AND id != c.id ORDER BY date DESC LIMIT 1)", 
												) ,
									
								'from' => "calls c ",
								'master' => 'c', 
								'join' => array(
										'disbursements d ON d.id = c.disbursement_id', 
										'applications ap ON ap.id = c.application_id', 
										'borrowers b ON ap.borrower_id = b.id', 
										'action_codes ac ON c.action_code_id = ac.id', 
										'payment_schedule ps ON c.payment_schedule_id = ps.id'
									), 
								'where' => array("c.deleted = '0'"), 
								);
								
		if($this->uri->get_class() == "follow_up") 
			$this->view_code['where'][] = "d.status = '0'";
		
		if($_GET['_search_type'] == "quick" AND $_GET['term']) 
			$this->view_code['where'] = array("c.deleted = '0'");
		
		$input_fields = array(
							array(
								array(	
									'application_id' => array(
										'type' => 'list' ,
										'label' => "Account No.", 
										'data_set' => $this->account_numbers() ,
										'width' => '4', 
										'rules' => 'required', 
									),
									'date' => array('type' => 'date', 'default' => date('d-m-Y'), 'rules' => 'required', ),
									'next_call_date' => array('type' => 'date', 'rules' => 'required', ),
									'remarks' => array('type' => 'multitext'),
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		$this->enable_ro("ap.vt_user_id");
		
		//$this->secondary_modules = array('teacher' => 'call_id');
	}

	function view() 
	{
		$this->called_method = 'view';
		
		#Conditional filter to work only on view pages to display current date's entries only
		$current_date = date("Y-m-d");
		$this->view_code['where'][] = "c.next_call_date = '$current_date'";
		
		// Display#print_data_table
		$this->print_data_table('view');
		
	}

	function validate_input()
	{
		if($this->called_method == "edit" || $this->called_method == "add")
		{
			$date = iso_date($this->get_input('date') , get_option('date_input_format' , '%d-%m-%Y'));
			$next_call_date = iso_date($this->get_input('next_call_date') , get_option('date_input_format' , '%d-%m-%Y'));

			if(strtotime($date) < strtotime(date("Y-m-d")))
			{
				$this->validation_errors['date'] = "Date cannot be in the past.";
				return false;
			}
			if(strtotime($next_call_date) < strtotime(date("Y-m-d")))
			{
				$this->validation_errors['date'] = "Next call date cannot be in the past.";
				return false;
			}
			if(strtotime($next_call_date) > strtotime("+90 day"))
			{
				$this->validation_errors['date'] = "Next call date cannot be more than 90 days from today.";
				return false;
			}
			if($next_call_date < $date)
			{
				$this->validation_errors['date'] = "Next call date cannot be before of followup date.";
				return false;
			}
		}
		return $this->__call('validate_input');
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
		$application_id = $this->get_input('application_id');
		$this->data_set['disbursement_id'] = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
		if($_GET['payment_schedule_id'])
		{
			$this->data_set['payment_schedule_id'] = $this->db->mres($_GET['payment_schedule_id']);
		}
	}
	
	function add()
	{
		$this->called_method = 'add';
		
		$this->input_fields['default'][0][0]['application_id']['data_set'] = $this->account_numbers("add");
		//print_r($this->input_fields[0][0]['application_id']['data_set']);
		$this->init_input_fields();
		if($_GET['application_id'])
		{
			$this->set_input('application_id', $_GET['application_id']);
		}
		
		return $this->_handler_add();
	}
	
	//For account_number dropdown
	function account_numbers($type='edit')
	{
		if($type=='add') 
		{ 
			$where = "WHERE d.status = 0"; 
		}
		
		$sql = "SELECT ap.id as id, d.account_number, CONCAT(d.account_number, ' - ', b.name, ' - [$', ap.amount, ']') as account_value 
		
		FROM applications ap  
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		LEFT JOIN disbursements d ON ap.id=d.application_id 
		
		$where AND ap.deleted = 0 
		ORDER BY ap.id DESC";
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$data[$r['id']] = $r['account_value'];
			}
		}
		return $data;
	}
	
	function do_after_insert($id)
	{
		$application_id = $this->get_input('application_id');
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
		update_payment_due($disbursement_id);
		
		/*deprecated on 07072015
		#After successful loan creation do Gcal entries.
		if(get_option('google_calendar_email') AND get_option('google_calendar_password'))
		{
			$gc = load_class("Gcalendar");
			
			$content = $this->get_google_calendar_content($id);

			$edit_url = $gc->create_event($content['title'], $content['description'], "", $content['date'], "10:00", $content['date'], "11:00", "+05:30");
			if($edit_url)
			{
				$sql = "UPDATE calls SET google_calendar_url='$edit_url' WHERE id = '$id'";
				if(!$this->db->query($sql))
				{
					flash_message("error", "Failed to save the edit URL for the Google Calendar Event - UPDATE calls SET google_calendar_url='$edit_url' WHERE id = '$id'");
				}
			}
		}
		*/
	}
	
	function do_after_update($id)
	{
		$application_id = $this->get_input('application_id');
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
		update_payment_due($disbursement_id);
		
		/*deprecated on 07072015
		if(get_option('google_calendar_email') AND get_option('google_calendar_password'))
		{
			//UPDATE the GCalendar Entry.
			$gcal_url = $this->db->get_first("SELECT google_calendar_url FROM calls WHERE id = '$id'");
		
			//Delete and create new google calendar entry for the the payment due
			$gc = load_class("Gcalendar");
			if($gcal_url)
			{
				if(!$gc->delete_event($gcal_url))
				{
					flash_message("error", "Gcalendar update failed");
				}
			}
			
			$content = $this->get_google_calendar_content($id);
			
			$edit_url = $gc->create_event($content['title'], $content['description'], "", $content['date'], "10:00", $content['date'], "11:00", "+05:30");
			if($edit_url)
			{
				$sql = "UPDATE calls SET google_calendar_url='$edit_url' WHERE id = '$id'";
				if(!$this->db->query($sql))
				{
					flash_message("error", "Failed to save the edit URL for the Google Calendar Event - $sql");
				}
			}
		}
		*/
	}
	
	function get_google_calendar_content($id)
	{
		#Get borrower and loan details for google calendar entry
		$sql = "
		SELECT c.*, b.name as borrower, b.hand_phone, b.home_phone, b.work_phone, d.account_number, d.amount as loan_amount 
		FROM calls c 
		LEFT JOIN applications ap ON c.application_id = ap.id 
		LEFT JOIN disbursements d ON c.disbursement_id = d.id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		WHERE c.id = '$id'";
		//die($sql);
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			$borrower = $r['borrower'];
			$hand_phone = $r['hand_phone'];
			$home_phone = $r['home_phone'];
			$work_phone = $r['work_phone'];
			$account_number = $r['account_number'];
			$remarks = $r['remarks'];
			$date = $r['next_call_date'];
			$loan_amount = $r['loan_amount'];
			
			$title = "$account_number - Followup - $borrower";
			$description = "
Account Number: $account_number
Loan Amount: \$$loan_amount
Customer: $borrower
Remarks: $remarks
Home Phone: $home_phone
Hand Phone: $hand_phone
Work Phone: $work_phone
";
			
			$array['title'] = $title;
			$array['date'] = $date;
			$array['description'] = $description;
			return $array;
		}
	}
}
//End
