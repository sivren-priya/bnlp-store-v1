<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	consolidate Module
	
*/
class consolidate extends form
{
	function __construct()
	{
		parent::form('applications');
		
		load_helper("mpdf");
		load_helper("loan");
		
		define('AJAX', false);
		$this->set_config('disable_add' , 1);
		$this->set_config('disable_edit' , 1);
		$this->set_config('disable_delete' , 1);
		//$this->set_config('print_context_menu' , false);
		
		$this->context_menu['print_pdf'] = array('label' => 'Print Contract Variation Form', 'link' => 'consolidate/print_pdf/{id}');
		$this->context_menu['print_variation_plan'] = array('label' => 'Variation Plan', 'link' => 'consolidate/print_variation_plan/{did}');
		
		$view_fields = array( 
							'date' => array('class' => 'auto', 'type'=>'date', 'label' => 'Loan Date'), 
							'cdate' => array('class' => 'auto', 'type'=>'date', 'label' => 'Consol Date'), 
							'account_number' => array('class' => 'auto', 'label' => 'ACCOUNT', 'link' => 'application/detailed_view/{id}'), 
							'uid' => array('class' => 'auto', 'label' => "ID No."), 
							'borrower' => array('link' => 'borrower/detailed_view/{borrower_id}'), 
							'damount' => array('class' => 'auto', 'type' => 'currency', 'label' => 'Loan Amount'),
							'status' => array('class' => 'auto', 'distinction' => 'true', 'label' => 'Status'),
							'li_based' => array('type' => 'boolean', 'class' => 'auto'), 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'a.*',
												'did' => 'd.id', 
												'borrower' => 'b.name',
												'borrower_id' => 'b.id',
												'uid' => 'b.uid',
												'account_number' => "d.account_number", 
												'status' => "CASE status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END", 
												'damount' => "d.amount", 
												//'cdate' => "c.entry_date", 
												'cdate' => "(SELECT entry_date FROM consolidations WHERE disbursement_id = d.id ORDER BY entry_date DESC LIMIT 1)", 
												'li_based' => "IF((SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND late_interest > 0 AND deleted = 0) > 0, 1, 0)"
												) ,
									
								'from' => "applications a ",
								'master' => 'a', 
								'join' => array(
									'borrowers b ON b.id = a.borrower_id', 
									'disbursements d ON d.application_id = a.id', 
									//'consolidations c ON d.id = c.disbursement_id', 
									), 
								'where' => array(
									"(SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND skip='2' AND deleted = 0) > 0",
									"a.deleted = 0"
									), 
								);
			
		if(session_get('username') != "superadmin" && session_get('username')) $this->enable_ro('vt_user_id');
	}
	
	function loan()
	{
		$this->called_method = 'loan';
		
		//$c = $this->class_name;
		
		//Create the default configuration form for this module
		$input_fields = array(
							array(
								array(
									'application_id' => array(
										'type' => 'list' ,
										'data_set' => $this->account_numbers() ,
										'label' => 'Account No.',
										'width' => '4'
									),
									'os_principal' => array('label' => 'Principal'), 
									'os_interest' => array('label' => 'Interest'), 
									'os_late_fee' => array('label' => 'Late Fee'), 
									'os_late_interest' => array('label' => 'Late Interest'), 
									'os_contract_variation_fee' => array('label' => 'Variation Fee'), 
									'installments' => array('rules' => 'required'),
									'first_payment_date' => array('type' => 'date', 'label' =>'First Pay Date'),
									'payment_frequency_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('payment_frequency_id', 'time_frequencies', 'id', 'name', 'name'), 
										'label'=>'Pay Freq.', 
										'buttons' => array(), 
									),
									'calculation_method' => array(
										'type' => 'list', 
										'data_set' => array('si' => 'Simple Interest', 'rs' => 'Rest Schedule', 'ci' => 'Reducing Interest'), 
										'buttons' => array(), 
									),
									'interest_rate' => array('label' => 'Interest(%)'), 
									'late_interest_rate' => array('label' => 'Late Interest(%)'), 
									'interest_frequency' => array(
										'type' => 'list', 
										'data_set' => array($this->db->get_first("SELECT id FROM time_frequencies WHERE name IN('monthly') limit 1") => 'monthly', $this->db->get_first("SELECT id FROM time_frequencies WHERE name IN('annually')  limit 1") => 'annually'), 
										'buttons' => array(), 
										'default' => '5', 
									),
									
									'print' => array('type' => 'boolean', 'intable' => 'no'), 
									'disbursement_id' => array('type' => 'hidden', 'label' =>' '), 
									
									'previous_ammount_collected' => array('type' => 'hidden', 'label' =>' '), 
									'original_p' => array('type' => 'hidden', 'label' =>' '), 
									'principal_due' => array('type' => 'hidden', 'label' =>' '), 
									'borrower_type_id' => array('type' => 'hidden', 'label' =>' '), 
									'max_allowed' => array('type' => 'hidden', 'label' =>' '), 
								) ,
							) ,
						);
		
		$this->set_input_fields($input_fields);
		
		//Initialise the input fields right away
		$this->init_input_fields();
		
		if($_GET['application_id'])
		{
			$this->set_input('application_id', $_GET['application_id']);
			$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '{$_GET['application_id']}'");
			$this->set_input('disbursement_id', $disbursement_id);
			$interest_rate = $this->db->get_first("SELECT interest_rate FROM disbursements WHERE application_id = '{$_GET['application_id']}'");
			$this->set_input('interest_rate', $interest_rate);
			
			$late_interest_rate = $this->db->get_first("SELECT late_interest_rate FROM disbursements WHERE application_id = '{$_GET['application_id']}'");
			$this->set_input('late_interest_rate', $late_interest_rate);
			
			
			$this->set_input('previous_ammount_collected', $this->previous_ammount_collected($disbursement_id));
			$this->set_input('principal_due', $this->principal_due($disbursement_id));
			$this->set_input('original_p', $this->original_p($disbursement_id));
			$max_allowed=$this->original_p($disbursement_id) * 2;
			$max_allowed=$max_allowed - $this->previous_ammount_collected($disbursement_id);
			$this->set_input('max_allowed', $max_allowed);
			
			
			$borrower_type_id=$this->db->get_first("SELECT borrower_type_id FROM borrowers WHERE id = (select borrower_id from applications where id='{$_GET['application_id']}')");
			$this->set_input('borrower_type_id', $borrower_type_id);
			//die($this->principal_due($disbursement_id));
			
			$payment_frequency_id = $this->db->get_first("SELECT payment_frequency_id FROM disbursements WHERE application_id = '{$_GET['application_id']}'");
			$this->set_input('payment_frequency_id', $payment_frequency_id);
		}
		
		//To hide the save+new button ? what a zoke
		//$this->set_config('disable_add' , 1);
		
		//Call the configuration form handler
		$this->_handler_configuration_custom();
	}
	
	function previous_ammount_collected($did)
	{
		return $this->db->get_first("SELECT sum(amount) as total FROM repayments WHERE disbursement_id = '$did' and deleted=0");
	}
	function principal_due($did)
	{
		$paid_principal=$this->db->get_first("SELECT sum(principal) as total FROM repayments WHERE disbursement_id = '$did' and deleted=0");
		$principal=$this->db->get_first("SELECT amount as total FROM disbursements WHERE id = '$did'");
		return $principal-$paid_principal;
	}
	function original_p($did)
	{
		
		return $this->db->get_first("SELECT amount as total FROM disbursements WHERE id = '$did'");
		
	}
	function _handler_configuration_custom()
	{
		//If no input fields then go back
		if(!count($this->input_fields))
		{
			flash_message('info' , 'Nothing to input');
			goback();
		}
		
		if( $this->form_submitted() ) 
		{
			
			//Gather the input and assign them default values
			$this->gather_input();
			
			//If valid then go for db insertion
			if( $this->validate_input() ) 
			{
				//Update the data
				$this->consolidate_loan();

				
				//update disbursement table 
				$application_id = $this->data_set['application_id'];
				$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
				$this->db->query("UPDATE disbursements SET interest_frequency_id = '".$this->get_input("interest_frequency")."' WHERE id = '$disbursement_id'");
				$this->db->query("UPDATE disbursements SET interest_rate = '".$this->get_input("interest_rate")."' WHERE id = '$disbursement_id'");
				$this->db->query("UPDATE disbursements SET late_interest_rate = '".$this->get_input("late_interest_rate")."' WHERE id = '$disbursement_id'");
				
				//Ajax based submission
				if(is_ajax_request())
				{
					$o = $this->get_json_object();
					
					$o['action'] = 'configure';
					$o['status'] = 'SUCCESS';
					//$o['last_insert_id'] = $this->last_insert_id;
					//$o['reload_form'] = $this->get_config('reload_form');
		
					$o = $this->flash_json($o);
					exit( json_encode($o) );
				}
				
				else
				{
					if($this->get_input('print'))
					{
						$application_id = $this->data_set['application_id'];
						$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
						//redirect(site_url("payment_schedule/print_pdf/$application_id"));
						redirect(site_url("consolidate/print_variation_plan/$disbursement_id"));
					}
					//REDIRECT TO ADD PAGE AGAIN FOR MORE ENTRIES
					else if(stristr(P('submit_action') , 'stay'))
					{
						redirect("{$this->class_name}/configure");
					}
					else
					{
						redirect($_SESSION['previouspage']);
					}
				}
			}
		}
		//Else if was an edit page then load some editable data
		else if( $_SERVER['REQUEST_METHOD'] == 'GET' )
		{
			//Save the previous page - i.e. the page from where the user came here
			$_SESSION['previouspage'] = $_SERVER['HTTP_REFERER'];
		}
		else
		{
			flash_message('error' , 'Unknown request method');
			goback();
		}
		
		//Now generate the entry form
		$this->_entry_form('Add');
	}

	function validate_input()
	{
		$application_id = $this->db->mres($this->get_input("application_id"));
		$first_payment_date = $this->db->mres($this->get_input("first_payment_date"));
		$error=0;
		
		$interest_frequency = $this->db->mres($this->get_input("interest_frequency"));
		$interest_rate = $this->db->mres($this->get_input("interest_rate"));
		if(empty($interest_frequency)){
			flash_message("error", "Interest frequency is required");
			$error=1;
		}
		if(empty($interest_rate)){
			flash_message("error", "Interest rate is required");
			$error=1;
		}
		if($error==1){
			goback();
		}
		
		$loan_date = $this->db->get_first("SELECT date FROM disbursements WHERE application_id = '$application_id'");

		if(strtotime($loan_date) > strtotime($first_payment_date))
		{
			flash_message("error", "First payment date cannot be less than the loan date($loan_date)");
			goback();
			//return false;
		}
		//die("$loan_date > $first_payment_date");
			
		return $this->__call('validate_input');
	}
	
	/*function add()
	{
		if($_GET['application_id'])
		{
			$this->set_input('application_id', $_GET['application_id']);
		}
	}*/
	
	function consolidate_loan()
	{
		$this->get_db_input();
		$data_set = $this->data_set;
		
		$os_principal = $data_set['os_principal'];
		$os_interest = $data_set['os_interest'];
		$partial_principal_payment = P('partial_principal_payment');
		$application_id = $data_set['application_id'];
		$payment_frequency_id = $data_set['payment_frequency_id'];
		$first_payment_date = $data_set['first_payment_date'];
		$calculation_method = $data_set['calculation_method'] ? $data_set['calculation_method'] : 'si';
		
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
		
		#Mark all unpaid payment schedules as inactive
		$principal_check = $os_principal;
		$interest_check = $os_interest;
		$sql = "SELECT * FROM payment_schedule WHERE application_id = '$application_id' AND skip = '0' AND deleted = 0 ORDER BY id DESC";
		
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				if($principal_check > 0 || $interest_check > 0)
				{
					$this->db->query("UPDATE payment_schedule SET skip = '2' WHERE id = '{$r['id']}'");
					$principal_check = round($principal_check - $r['principal'], 2);
					$interest_check = round($interest_check - $r['interest'], 2);
				}
			}
		}
		
		#Create new Payment schedules
		foreach($_POST['date'] as $k=>$date)
		{
			$date = iso_date($date, get_option('date_input_format' , '%d-%m-%Y'));
			$principal = $_POST['principal'][$k];
			$interest = $_POST['interest'][$k];
			$late_fee = $_POST['late_fee'][$k];
			$late_interest = $_POST['late_interest'][$k];
			$contract_variation_fee = $_POST['contract_variation_fee'][$k];
			$amount = $principal + $interest + $late_fee + $contract_variation_fee + $late_interest;
			
			$sql = "INSERT INTO payment_schedule(application_id, disbursement_id, date, principal, interest, late_fee, contract_variation_fee, amount, skip, late_interest) VALUES('$application_id', '$disbursement_id', '$date', '$principal', '$interest', '$late_fee', '$contract_variation_fee', '$amount', '0', '$late_interest')";
			if(!$this->db->query($sql))
			{
				flash_message("error", "Failed to create new installments - $sql");
			}
		}
		
		#Change the payment_frequency_id of the loan
		$sql = "UPDATE disbursements SET payment_frequency_id = '$payment_frequency_id' WHERE id = '$disbursement_id'";
		$this->db->query($sql) or die($sql);

		#Change the interest calculation method to simple interest if its a RS loan
		$sql = "UPDATE disbursements SET interest_calculation_method_id = (SELECT id FROM interest_calculation_methods WHERE name = 'Simple Interest') WHERE id = '$disbursement_id' AND interest_calculation_method_id = (SELECT id FROM interest_calculation_methods WHERE name = 'Rest Schedule')";
		$this->db->query($sql) or die($sql);
		
		$sql = "INSERT INTO consolidations(disbursement_id, next_payment_date, entry_date, calculation_method) VALUES('$disbursement_id', '$first_payment_date', NOW(), '$calculation_method')";
		$this->db->query($sql) or die($sql);
		
		update_payment_due($disbursement_id);
		
		//Set status message
		flash_message('success' , 'Loan consolidated successfully');
	}
	
	//For account_number dropdown
	function account_numbers()
	{
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "WHERE a.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		//die($ro_where);
		
		$query = $this->db->query("
		SELECT a.id as aid, CONCAT(d.account_number, ' - ', b.name) as account_value 
		
		FROM disbursements d 
		LEFT JOIN applications a ON a.id = d.application_id 
		LEFT JOIN borrowers b ON a.borrower_id = b.id 
		
		$ro_where AND a.deleted = 0 
		");
		$data[''] = "Select";
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$data[$r['aid']] = $r['account_value'];
			}
		}
		return $data;
	}
	
	function print_pdf($application_id)
	{
		$sql = "
			SELECT d.account_number, d.application_id, b.name as borrower_name, b.uid as borrower_uid, b.address1 as mailing_address, b1.name as surety_name, b1.uid as surety_uid
			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers b ON ap.borrower_id = b.id 
			LEFT JOIN borrowers b1 ON ap.new_surety_id = b1.id 
			WHERE ap.id = '$application_id' AND ap.deleted = 0 
		";
		$result1 = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result1) == 1)
		{
			$r = mysqli_fetch_assoc($result1);
			$data['account_number'] = $r['account_number'];
			$data['application_id'] = $r['application_id'];
			$data['borrower_name'] = $r['borrower_name'];
			$data['borrower_uid'] = $r['borrower_uid'];
			$data['borrower_address'] = $r['mailing_address'];
			$data['surety_name'] = $r['surety_name'];
			$data['surety_uid'] = $r['surety_uid'];
		}
		$co_sureties=array();
		$sql="SELECT borrowers.* FROM co_sureties left join `borrowers`  on co_sureties.surety_id=borrowers.id where co_sureties.application_id=".$data['application_id'];
		//die($sql);
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$co_sureties[]=$r;
			}
		}
		$data['co_sureties']=$co_sureties;
		
		load_helper("letter_head");
		$lh = letter_head_raw();
		$data = array_merge($data, $lh);

		$html = $this->load->view("pdf/contract_variation_letter", $data, true);
		//die($html);
		$destination = "files/contract_variation/".md5($date.rand().$data['account_number']).".pdf";
		
		load_helper("mpdf");
		mpdf ($destination, $html, 'I');
		exit();
	}
	
	function print_variation_plan($disbursement_id)
	{
		$html = $this->variation_plan_content($disbursement_id);
		//die($html);
		mpdf ($destination, $html, true);
	}
	
	function variation_plan_content($disbursement_id)
	{
		$this->load->helper("letter_head");
		
		$consolidation_date = $this->db->get_first("SELECT entry_date FROM consolidations WHERE disbursement_id = '$disbursement_id' ORDER BY entry_date DESC LIMIT 1");
		if(!$consolidation_date) die("Variation Plan not available for this loan. Try printing out the consolidated Payment Schedule.");
		
		$sql = "
		SELECT 
		d.account_number, d.application_id, d.late_fee, d.late_interest_rate, d.interest_rate, b.name as borrower, b.uid as uid, s.name as surety, s.uid as surety_uid, b.hand_phone, b.home_phone, d.date, b.address1 as address, b.blk, b.level, b.unit, b.street, b.building, b.pincode, bc.contact_person, bc.incorporation_number, IF((SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) > 0, '1', '0') as consolidated
		
		FROM disbursements d 
		LEFT JOIN applications ap ON ap.id = d.application_id 
		LEFT JOIN borrowers b ON b.id = ap.borrower_id 
		LEFT JOIN borrowers_corporate bc ON b.id = bc.borrower_id  
		LEFT JOIN borrowers s ON s.id = ap.new_surety_id 
		
		WHERE d.id = '$disbursement_id' AND ap.deleted = 0";
		//die($sql);
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			
			$data['account_number']=$r['account_number'];
			$data['application_id']=$r['application_id'];
			//$data['borrower']= $r['contact_person'] ? $r['contact_person']:$r['borrower']; // 21/10/2014 - dont know why this was done
			$data['borrower']= $r['borrower'];
			$data['uid']= $r['incorporation_number'] ? $r['incorporation_number'] : $r['uid'];
			$data['surety']= $r['surety'];
			$data['surety_uid']=$r['surety_uid'];
			$data['hand_phone']=$r['hand_phone'];
			$data['home_phone']=$r['home_phone'];
			$data['consolidated']=$r['consolidated'];
			$data['consolidation_date']=$r['consolidation_date'];

			$data['late_fee']=$r['late_fee'];
			$data['interest_rate']=$r['interest_rate'];
			$data['late_interest_rate']=$r['late_interest_rate'];
			
			$data['address'] = $r['address'];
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
		
		$sql = "SELECT date, principal, interest, late_fee, contract_variation_fee, amount, skip, late_interest, CASE skip WHEN '1' THEN 'Skipped' WHEN '2' THEN 'Inactive' END as status FROM payment_schedule ps WHERE disbursement_id='$disbursement_id' AND ps.date >= '$consolidation_date' AND ps.skip = '0' AND ps.deleted = 0";
		//die($sql);
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$r['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
				$result[] = $r;
			}
		}
		
		$data['letter_head'] = letter_head();
		$data['lender_name'] = get_option("lender_name");
		$data['result'] = $result;
		
		$co_sureties=array();
		$sql="SELECT borrowers.* FROM co_sureties left join `borrowers`  on co_sureties.surety_id=borrowers.id where co_sureties.application_id=".$data['application_id'];
		//die($sql);
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$co_sureties[]=$r;
			}
		}
		$data['co_sureties']=$co_sureties;
		//print "<pre>";print_r($data);die();
		$html = $this->load->view("pdf/variation_plan", $data, true);
		return $html;
		//late_interest
	}
}
//End
