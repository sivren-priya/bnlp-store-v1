<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	Reports Custom Controller
	
*/
class oapp extends Controller
{
	function __construct()
	{
		parent::Controller();
	}

	function filter($id) {
		if (session_get('logged') != true)
			die();
		redirect(site_url("oapp/advance_cash_online_application?loanstatus=".$id));
		
						
	}
	function pending($id) {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_application_advance_cash");
		$o->pending($id);
	}

	function reject($id) {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_application_advance_cash");
		$o->reject($id);
	}

	function cancel($id) {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_application_advance_cash");
		$o->cancel($id);
	}

	function print_pdf_apc($id) {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_application_advance_planners_credit");
		$o->print_pdf($id);
	}


	function print_pdf_365($id) {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_applications_365_credit");
		$o->print_pdf($id);
	}

	function print_pdf_a1($id) {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_applications_a1_credit");
		$o->print_pdf($id);
	}

	function print_pdf($id) {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_application_advance_cash");
		$o->print_pdf($id);
	}

	function first_capital_print_pdf($id) {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_application_1st_capital");
		$o->print_pdf($id);
	}

	function fastmoney_print_pdf($id) {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_application_fastmoney");
		$o->print_pdf($id);
	}

	function fastmoney_online_application() {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_application_fastmoney");
		$o->index();
	}

	function online_application_fastmoney() {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_application_fastmoney");
		$o->index();
	}

	function advance_planners_online_application() {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_application_advance_planners_credit");
		$o->index();
	}


	function online_applications_365_credit() {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_applications_365_credit");
		$o->index();
	}

	function online_applications_a1_credit() {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_applications_a1_credit");

		$o->index();
	}

	function advance_cash_online_application(){
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_application_advance_cash");
		$o->index();
	}

	function first_capital_online_application(){
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_application_1st_capital");
		$o->index();
	}

	function totp_advance_cash(){
		if (session_get('logged') != true)
			die();
	
		$o = $this->load->controller("totp_advance_cash");
		$o->index();
	}

	function edit_1st_capital($id) {

		 $rs = $this->db->query("SELECT * FROM online_applications_first_capital WHERE id = '$id'");
    
	    if(mysqli_num_rows($rs) == 1) 
	    {
			$u_record = mysqli_fetch_array($rs);

			$borrower_id = $u_record['borrower_id'];
	
			$rs1 = $this->db->query("SELECT * FROM first_capital_borrowers WHERE id = '$borrower_id'");

			if(mysqli_num_rows($rs1) == 1) 
			{
				$u_record = mysqli_fetch_array($rs1);
				$is_new = $u_record['is_new'];

			}
	    }

	    if ($is_new) {

			$url = current_url();
			$url_new = str_replace("oapp/edit_1st_capital","oapp/newcustomer_first_capital_form",$url);

	    } else {

			$url = current_url();
			$url_new = str_replace("oapp/edit_1st_capital","oapp/index_first_capital",$url);


	    }

   

    	$url = urlencode($url_new);
		header('Location: '.$url_new ."/?edit_id="."'".$id. "'");
	}

	function edit_advance($id) {

		 $rs = $this->db->query("SELECT * FROM online_applications_advance_cash WHERE id = '$id'");
    
	    if(mysqli_num_rows($rs) == 1) 
	    {
			$u_record = mysqli_fetch_array($rs);

			$borrower_id = $u_record['borrower_id'];
	
			$rs1 = $this->db->query("SELECT * FROM advance_cash_borrowers WHERE id = '$borrower_id'");

			if(mysqli_num_rows($rs1) == 1) 
			{
				$u_record = mysqli_fetch_array($rs1);
				$is_new = $u_record['is_new'];

			}
	    }

	    if ($is_new) {

			$url = current_url();
			$url_new = str_replace("oapp/edit_advance","oapp/newcustomer_advance",$url);

	    } else {

			$url = current_url();
			$url_new = str_replace("oapp/edit_advance","oapp/index_advance",$url);


	    }

   

    	$url = urlencode($url_new);
		header('Location: '.$url_new ."/?edit_id="."'".$id. "'");
	}

	function newcustomer_first_capital_form() {
		$count = 0;


		if(P('myform') == "Send Application Now")
		{
									
			
			$_POST['date'] = date();
			$name = $_POST['borrower1_name'];
			$uid = $_POST['borrower1_uid'];
			$_POST['name'] = $name;
			$_POST['uid'] = $uid;

			$_POST['bonus_on'] = serialize($_POST['bonus_on']);
			$_POST['pay_day'] = serialize($_POST['pay_day']);
			
			
			if(!count($_SESSION['app_messages']['error']))
			{

				/*if (P('nok_relation') == 'Other') {
					$_POST['nok_relation'] = $_POST['other_reason_1'];
				}
				if (P('nok_relation_2') == 'Other') {
					$_POST['nok_relation_2'] = $_POST['other_reason_2'];
				}*/
				if (P('edit_id')) {

				$insert_fields = array(
					'id',
					'dob',
					'race',
					'email',
					'annual_income',
					'name',
					'company',
					'designation',
					'direct_superior',
					'position_occupation',
					'pay_day',
					'bonus',
					'bonus_on',
					'employee_phone',
					'monthly_income',
					'nok_name',
					'nok_relation',
					'nok_contact',
					'nok_name_2',
					'nok_relation_2',
					'nok_contact_2',
					'no_of_children',
					'marital_status',
					'residential_type',
					'residential_status',
					'block_address',
					'unit_address',
					'postal',
					'phone_no_1',
					'phone_no_1_type',
					'phone_no_2',
					'phone_no_2_type',
					'purpose',
					'amount',
					'employee_year',
					'employee_month',
					'uid',
					'total_repayment_amount',
					'outstanding_credit',
					'other_reason_1',
					'other_reason_2',
					'outstanding_loan',
					'gender',
					'postal2',
					'address2',
					'unit_no2',
					'retail_outlet',
					'work_phone',
					'is_new',
					'site_company',
					'nok_occupation',
					'nok_occupation2',
					);

			    } else {
			    	$insert_fields = array(
					'annual_income',
					'name',
					'dob',
					'race',
					'email',
					'company',
					'designation',
					'direct_superior',
					'position_occupation',
					'pay_day',
					'bonus',
					'bonus_on',
					'employee_phone',
					'monthly_income',
					'nok_name',
					'nok_relation',
					'nok_contact',
					'nok_name_2',
					'nok_relation_2',
					'nok_contact_2',
					'no_of_children',
					'marital_status',
					'residential_type',
					'residential_status',
					'block_address',
					'unit_address',
					'postal',
					'phone_no_1',
					'phone_no_1_type',
					'phone_no_2',
					'phone_no_2_type',
					'purpose',
					'amount',
					'employee_year',
					'employee_month',
					'uid',
					'total_repayment_amount',
					'outstanding_credit',
					'other_reason_1',
					'other_reason_2',
					'outstanding_loan',
					'gender',
					'postal2',
					'address2',
					'unit_no2',
					'retail_outlet',
					'work_phone',
					'is_new',
					'site_company',
					'nok_occupation',
					'nok_occupation2',

					);
			    }
				#Insert values for borrowers
				$update_values = array();
		
				foreach($insert_fields as $f)
				{
					if($f == 'dob'){
						 $v = $insert_values[] = iso_date(P($f), get_option('date_input_format' , '%d-%m-%Y') );
					}
					else{
						 $v = $insert_values[] = $this->db->mres(P($f));
					}
			
					
					$update_values[] = $f." = '$v'";
				}
			
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);
				
				
				$sql = "INSERT INTO first_capital_borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
			
				//flash_message("info", $sql);
				$sql_temp = "set sql_mode = '';";
				$result = $this->db->query($sql_temp);
			
				if($this->db->query($sql) === TRUE){
					$borrower_id = $this->db->get_first("SELECT id FROM first_capital_borrowers WHERE uid = '".$this->db->mres(P('uid'))."'");
					
					
				}

				else
					die("Could not create borrower entry - ".$this->db->error_message());

				$today = date("Y-m-d H:i:s");;

				$date = $this->db->mres(iso_date($today, get_option('date_input_format' , '%d/%m/%Y')));
				
				$fi_paymode = array($_POST['paymode1'],
					$_POST['paymode2'],
					$_POST['paymode3'],
					$_POST['paymode4'],
					$_POST['paymode5'],
					$_POST['paymode6'],
					$_POST['paymode7'],
					$_POST['paymode8']);
				$fi = $this->db->mres(serialize(array('loandate' => $_POST['fi_loandate'], 'moneylender' => $_POST['fi_moneylender'], 'loanamount' => $_POST['fi_loanamount'],
					'paymode' => $fi_paymode,'outstanding_loan' => $_POST['fi_outloan'])));
				// print_r($references);
				// die();

				
				
				$application_created_date = $today;
				if (P('edit_id')) {
					$online_application_data = array(
					//'id' => P('edit_id'),
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'agent_id' => P('agent_id'),
				    'amount' => P('amount'),
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'updated_at' => $application_created_date,
					
					);

					if($this->db->update_record("online_applications_first_capital", 
						$online_application_data,'id='.P('edit_id')))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/home_first?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (Edit) - ".$this->db->error_message());
					}
					
				} else {
					$online_application_data = array(
					
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'surety_id' => $surety_id,
					'agent_id' => P('agent_id'),
					'amount' => P('amount'), 
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'created_at' => $application_created_date,
					
					);

					if($this->db->insert("online_applications_first_capital", $online_application_data,true))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/home_first?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (New) - ".$this->db->error_message());
					}
				}



				
				
			}
		}

		die($this->load->view("first_online_application_newcustomer", $data, true));

	}

	function newcustomer_advance()
	{

		$count = 0;

		if(P('myform') == "Send Application Now")
		{

						
			
			$_POST['date'] = date();
			$name = $_POST['borrower1_name'];
			$uid = $_POST['borrower1_uid'];
			$_POST['name'] = $name;
			$_POST['uid'] = $uid;

			$_POST['bonus_on'] = serialize($_POST['bonus_on']);
			$_POST['pay_day'] = serialize($_POST['pay_day']);
			
			
			if(!count($_SESSION['app_messages']['error']))
			{

				/*if (P('nok_relation') == 'Other') {
					$_POST['nok_relation'] = $_POST['other_reason_1'];
				}
				if (P('nok_relation_2') == 'Other') {
					$_POST['nok_relation_2'] = $_POST['other_reason_2'];
				}*/
				if (P('edit_id')) {

				$insert_fields = array(
					'id',
					'dob',
					'race',
					'email',
					'annual_income',
					'name',
					'company',
					'designation',
					'direct_superior',
					'position_occupation',
					'pay_day',
					'bonus',
					'bonus_on',
					'employee_phone',
					'monthly_income',
					'nok_name',
					'nok_relation',
					'nok_contact',
					'nok_name_2',
					'nok_relation_2',
					'nok_contact_2',
					'no_of_children',
					'marital_status',
					'residential_type',
					'residential_status',
					'block_address',
					'unit_address',
					'postal',
					'phone_no_1',
					'phone_no_1_type',
					'phone_no_2',
					'phone_no_2_type',
					'purpose',
					'amount',
					'employee_year',
					'employee_month',
					'uid',
					'total_repayment_amount',
					'outstanding_credit',
					'other_reason_1',
					'other_reason_2',
					'outstanding_loan',
					'gender',
					'postal2',
					'address2',
					'unit_no2',
					'retail_outlet',
					'work_phone',
					'is_new',
					'site_company'
					);

			    } else {
			    	$insert_fields = array(
					'annual_income',
					'name',
					'dob',
					'race',
					'email',
					'company',
					'designation',
					'direct_superior',
					'position_occupation',
					'pay_day',
					'bonus',
					'bonus_on',
					'employee_phone',
					'monthly_income',
					'nok_name',
					'nok_relation',
					'nok_contact',
					'nok_name_2',
					'nok_relation_2',
					'nok_contact_2',
					'no_of_children',
					'marital_status',
					'residential_type',
					'residential_status',
					'block_address',
					'unit_address',
					'postal',
					'phone_no_1',
					'phone_no_1_type',
					'phone_no_2',
					'phone_no_2_type',
					'purpose',
					'amount',
					'employee_year',
					'employee_month',
					'uid',
					'total_repayment_amount',
					'outstanding_credit',
					'other_reason_1',
					'other_reason_2',
					'outstanding_loan',
					'gender',
					'postal2',
					'address2',
					'unit_no2',
					'retail_outlet',
					'work_phone',
					'is_new',
					'site_company'

					);
			    }
				#Insert values for borrowers
				$update_values = array();
		
				foreach($insert_fields as $f)
				{
					if($f == 'dob'){
						 $v = $insert_values[] = iso_date(P($f), get_option('date_input_format' , '%d-%m-%Y') );
					}
					else{
						 $v = $insert_values[] = $this->db->mres(P($f));
					}
			
					
					$update_values[] = $f." = '$v'";
				}
			
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);
				
				
				$sql = "INSERT INTO advance_cash_borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
			
				//flash_message("info", $sql);
				$sql_temp = "set sql_mode = '';";
				$result = $this->db->query($sql_temp);
			
				if($this->db->query($sql) === TRUE){
					$borrower_id = $this->db->get_first("SELECT id FROM advance_cash_borrowers WHERE uid = '".$this->db->mres(P('uid'))."'");
					
					
				}

				else
					die("Could not create borrower entry - ".$this->db->error_message());

				$today = date("Y-m-d H:i:s");;

				$date = $this->db->mres(iso_date($today, get_option('date_input_format' , '%d/%m/%Y')));
				
				$fi_paymode = array($_POST['paymode1'],
					$_POST['paymode2'],
					$_POST['paymode3'],
					$_POST['paymode4'],
					$_POST['paymode5'],
					$_POST['paymode6'],
					$_POST['paymode7'],
					$_POST['paymode8']);
				$fi = $this->db->mres(serialize(array('loandate' => $_POST['fi_loandate'], 'moneylender' => $_POST['fi_moneylender'], 'loanamount' => $_POST['fi_loanamount'],
					'paymode' => $fi_paymode,'outstanding_loan' => $_POST['fi_outloan'])));
				// print_r($references);
				// die();

				
				
				/*$application_created_date = $today;
				if (P('edit_id')) {
					$online_application_data = array(
					'id' => P('edit_id'),
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'agent_id' => P('agent_id'),
				    'amount' => P('amount'),
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'updated_at' => $application_created_date,
					
					);
					
				} else {
					$online_application_data = array(
					
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'surety_id' => $surety_id,
					'agent_id' => P('agent_id'),
					'amount' => P('amount'), 
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'created_at' => $application_created_date,
					
					);
				}
				
				if($this->db->insert("online_applications_advance_cash", $online_application_data,true))
				{
					$message = '';
					if (P('edit_id')) {
						flash_message("success", "Online Application updated successfully.");
						$message = "Your application has been successfully updated, thank you.";
					} else {
						flash_message("success", "Online Application created successfully.");
						$message = "Your application has been successfully submitted, thank you.";
					}
					$data = 'sucess';
					session_set('message' , $message);
					redirect(site_url("oapp/home?data=".$message,$data));
				}
				else
				{
					die("Could not create Application - ".$this->db->error_message());
				}*/



				$application_created_date = $today;
				if (P('edit_id')) {
					$online_application_data = array(
					//'id' => P('edit_id'),
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'agent_id' => P('agent_id'),
				    'amount' => P('amount'),
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'updated_at' => $application_created_date,
					
					);

					if($this->db->update_record("online_applications_advance_cash", 
						$online_application_data,'id='.P('edit_id')))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/home?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (Edit) - ".$this->db->error_message());
					}
					
				} else {
					$online_application_data = array(
					
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'surety_id' => $surety_id,
					'agent_id' => P('agent_id'),
					'amount' => P('amount'), 
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'created_at' => $application_created_date,
					
					);

					if($this->db->insert("online_applications_advance_cash", $online_application_data,true))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/home?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (New) - ".$this->db->error_message());
					}
				}





			}
		}

		die($this->load->view("advance_online_application_newcustomer", $data, true));

	}

	function index_365($id='')
	{
		$count = 0;
		
		if (isset($_REQUEST['borrower_id'])) {
			$borrower_id = $_REQUEST['borrower_id'];
		} else {
			$borrower_id = '';
		}
		

		
		if(P('submit') == "Send Application Now")
		{
						
			/*if(!P('amount')){
				$count++;
				flash_message("error", "Loan amount required");
			}*/

			if (P('nok_email')) {
				if (!filter_var(P('nok_email'), FILTER_VALIDATE_EMAIL)) {
					$count++;
					flash_message("error", "Invalid Nok Email");
				}
			} 

			if (P('nok2_email')) {
				if (!filter_var(P('nok2_email'), FILTER_VALIDATE_EMAIL)) {
					$count++;
					flash_message("error", "Invalid Nok2 Email");
				}
			} 


			if (!filter_var(P('email'), FILTER_VALIDATE_EMAIL)) {
				$count++;
				flash_message("error", "Invalid Email");
			}

			
			if(!P('purpose')){
				$count++;
				flash_message("error", "Purpose Of Loan required");
			}

			if(!P('bankrupt')){
				$count++;
				flash_message("error", "Any Bankruptcy required");
			}

			if(!P('crime')){
				$count++;
				flash_message("error", "Have you ever been convicted of a crime before? required");
			}

			//print_r($_POST);
			//exit;

			if(!P('name')){
				$count++;
				flash_message("error", "Name (as in NRIC) required");
			}

			if(!P('uid')){
				$count++;
				flash_message("error", "NRIC / FIN No. required");
			}

			if(!P('country_id')){
				$count++;
				flash_message("error", "Nationality required");
			}

			if(!P('dob')){
				$count++;
				flash_message("error", " Date of Birth required");
			}
			

		 	if(!P('block_address'))
		 	{
				$count++;
				flash_message("error", "Residential Address required");
			}

			if(!P('residential_status'))
		 	{
				$count++;
				flash_message("error", "Residential Status required");
			}
			

			if(!P('residential_type'))
		 	{
				$count++;
				flash_message("error", "Residential Type required");
			}
			
			if(!P('marital_status'))
		 	{
				$count++;
				flash_message("error", "Marital Status required");
			}

			if(!P('education_level'))
		 	{
				$count++;
				flash_message("error", "Highest Education level required");
			}

			if(!P('sms_phone'))
		 	{
				$count++;
				flash_message("error", "Applicant Mobile No required");
			}

			if(!P('next_of_kin'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars required");
			}

			if(!P('nok_name'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Name (as in NRIC ) required");
			}

			
			
			if(!P('nok_block_address'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Residential Address required");
			}

			
			if(!P('nok_relation'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Relationship with Applicant required");
			}

			
			if(!P('nok_sms_phone'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Mobile No required");
			}

			
			if(!P('statement_receipt_sent_to') && !P('statement_receipt_sent_to2') && !P('statement_receipt_sent_to3') )
		 	{
				$count++;
				flash_message("error", "Half Yearly Statement and Repayment Receipt  - to be sent via required");
			}

			if(!P('job_status'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Job Status required");
			}    
			
			if(!P('occupation'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Occupation required");
			} 
			
			if(!P('company'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Company required");
			}

			if(!P('doj'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Date of Joining required");
			}

			/*if(!P('company_address'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Company Address required");
			}*/	
			
			if(!P('direct_superior'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Immdediate Superior Name required");
			}

			if(!P('employee_phone'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Office Contact Number required");
			}

			if (!isset($_REQUEST['borrower_id'])) {

			if(!P('customer_source'))
		 	{
				$count++;
				flash_message("error", "Customer Source required");
			}

			}


			if(!P('customer_due1'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 1 required");
			}

			if(!P('customer_due2'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 2  required");
			}

			if(!P('customer_due3'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 3 required");
			}

			if(!P('customer_due4'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 4 required");
			}

			

			if(!P('question'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - I am still under employment and did .. required");
			}
	
			if ( !P('pay_day') ) {
				$count++;
				flash_message("error", "Payday's on required");
			}

			/*if(!P('outstanding_credit'))
		 	{
				$count++;
				flash_message("error", "Any Outstanding credit card required");
			}*/
			
			if(!P('outstanding_loan'))
		 	{
				$count++;
				flash_message("error", "Outstanding loan required");
			}

			if(P('outstanding_loan') == 'Yes')
		 	{
		 		//print_r("here");
		 		/*if (!$_POST['paymode1']) {
		 			$count++;
					flash_message("error", "Outstanding loan from money lender required");
		 		}*/
				
			}

			$_POST['bonus_on'] = serialize($_POST['bonus_on']);
			$_POST['pay_day'] = serialize($_POST['pay_day']);
			
			//int_r($_POST['bonus_on']);
			//it;

			
			if ($count > 0) {
				die($this->load->view("online_application_365", $data, true));
			}
			

			if (!empty($_POST['residential_status_other']) && $_POST['residential_status'] == 'Other') {
				$_POST['residential_status'] = "OTHER - " .$_POST['residential_status_other'];
			}

			if (!empty($_POST['nok_residential_status_other']) && $_POST['nok_residential_status'] == 'Other') {
				$_POST['nok_residential_status'] = "OTHER - " .$_POST['nok_residential_status_other'];
			}

			if (!empty($_POST['nok2_residential_status_other']) && $_POST['nok2_residential_status'] == 'Other') {
				$_POST['nok2_residential_status'] = "OTHER - " .$_POST['nok2_residential_status_other'];
			}

			if (!empty($_POST['nok2_other_reason_1']) && $_POST['nok2_relation'] == 'Other') {
				$_POST['nok2_relation'] = "OTHER - " .$_POST['nok2_other_reason_1'];

			}

			if (!empty($_POST['unit_address_1']) && !empty($_POST['unit_address_2']) ) {
				$_POST['unit_address'] =  "#". $_POST ['unit_address_1'] . "-" .$_POST['unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Unit Address is required");
			}

			if (!empty($_POST['company_unit_address_1']) && !empty($_POST['company_unit_address_2']) ) {
				$_POST['company_unit_address'] =  "#". $_POST['company_unit_address_1'] . "-" . $_POST['company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Company Unit Address is required");
			}

			if (!empty($_POST['nok_unit_address_1']) && !empty($_POST['nok_unit_address_2']) ) {
				$_POST['nok_unit_address'] =  "#". $_POST['nok_unit_address_1'] . "-" .$_POST['nok_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok Unit Address is required");
			}

			if (!empty($_POST['nok_company_unit_address_1']) && !empty($_POST['nok_company_unit_address_2'])) {
				$_POST['nok_company_unit_address'] =  "#". $_POST['nok_company_unit_address_1'] . "-" . $_POST['nok_company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok Company Unit Address is required");
			}


			if (!empty($_POST['nok2_unit_address_1']) && !empty($_POST['nok2_unit_address_2'])) {
				$_POST['nok2_unit_address'] =  "#". $_POST['nok2_unit_address_1'] . "-" . $_POST['nok2_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok2 Unit Address is required");
			}

			if (!empty($_POST['nok2_company_unit_address_1']) && !empty($_POST['nok2_company_unit_address_2'])) {
				$_POST['nok2_company_unit_address'] =  "#". $_POST['nok2_company_unit_address_1'] . "-" . $_POST['nok2_company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok2 Company Unit Address is required");
			}


			

			

			
			//print_r($_POST['dependants']);
			//exit;
			/*
			bonus 1 - Yes
			      2 - No
			 */
			
			//$_POST['date'] = date();
			
			$status = 0; // 0 - Pending by default

			if(!count($_SESSION['app_messages']['error']))
			{

				/*if (P('nok_relation') == 'Other') {
					$_POST['nok_relation'] = $_POST['other_reason_1'];
				}
				if (P('nok_relation_2') == 'Other') {
					$_POST['nok_relation_2'] = $_POST['other_reason_2'];
				}*/
				if (P('edit_id')) {

				$insert_fields = array(
					'id',
					'name',
					'uid',
					'country_id',
					'dob',
					'pincode',
					'block_address',
					'unit_address',
					'residential_status',
					'residential_type',
					'marital_status',
					'education_level',
					'sms_phone',
					'home_phone',
					'work_phone',
					'email',
					'job_status',
					'occupation',
					'doj',
					'company',
					'company_postal',
					'company_block_address',
					'company_unit_address',
					'pay_day',
					'other_incoming_funds',
					'direct_superior',
					'employee_phone',
					'question',
					'amount',
					'loan_duration',
					'purpose',
					'purpose_others',
					'bankrupt',
					'bankrupt_details',
					'crime',
					'crime_details',
					'outstanding_loan',
					'next_of_kin',
					'nok_name',
					'nok_uid',
					'country_id_2',
					'nok_dob',
					'nok_marital_status',
					'nok_postal',
					'nok_block_address',
					'nok_unit_address',
					'nok_residential_status',
					'nok_residential_type',
					'nok_relation',
					'nok_email',
					'nok_sms_phone',
					'nok_home_phone',
					'nok_work_phone',
					'nok_job_status',
					'nok_occupation',
					'nok_company',
					'nok_company_address',
					'nok_company_postal',
					'nok_company_block_address',
					'nok_company_unit_address',
					'nok2_name',
					'nok2_uid',
					'country_id_3',
					'nok2_dob',
					'nok2_marital_status',
					'nok2_postal',
					'nok2_block_address',
					'nok2_unit_address',
					'nok2_residential_status',
					'nok2_residential_type',
					'nok2_relation',
					'nok2_email',
					'nok2_sms_phone',
					'nok2_home_phone',
					'nok2_work_phone',
					'nok2_job_status',
					'nok2_occupation',
					'nok2_company',
					'nok2_company_address',
					'nok2_company_postal',
					'nok2_company_block_address',
					'nok2_company_unit_address',
					'statement_receipt_sent_to',
					'statement_receipt_sent_to2',
					'statement_receipt_sent_to3',	
					'company_address',		
					'customer_due1',
					'customer_due2',
					'customer_due3',
					'customer_due4',
					'dependants',
					'other_reason_1'
					);

			    } else {
			    	$insert_fields = array(
						'name',
						'uid',
						'country_id',
						'dob',
						'pincode',
						'block_address',
						'unit_address',
						'residential_status',
						'residential_type',
						'marital_status',
						'education_level',
						'sms_phone',
						'home_phone',
						'work_phone',
						'email',
						'job_status',
						'occupation',
						'doj',
						'company',
						'company_postal',
						'company_block_address',
						'company_unit_address',
						'pay_day',
						'other_incoming_funds',
						'direct_superior',
						'employee_phone',
						'question',
						'amount',
						'loan_duration',
						'purpose',
						'purpose_others',
						'bankrupt',
						'bankrupt_details',
						'crime',
						'crime_details',
						'outstanding_loan',
						'next_of_kin',
						'nok_name',
						'nok_uid',
						'country_id_2',
						'nok_dob',
						'nok_marital_status',
						'nok_postal',
						'nok_block_address',
						'nok_unit_address',
						'nok_residential_status',
						'nok_residential_type',
						'nok_relation',
						'nok_email',
						'nok_sms_phone',
						'nok_home_phone',
						'nok_work_phone',
						'nok_job_status',
						'nok_occupation',
						'nok_company',
						'nok_company_address',
						'nok_company_postal',
						'nok_company_block_address',
						'nok_company_unit_address',
						'nok2_name',
						'nok2_uid',
						'country_id_3',
						'nok2_dob',
						'nok2_marital_status',
						'nok2_postal',
						'nok2_block_address',
						'nok2_unit_address',
						'nok2_residential_status',
						'nok2_residential_type',
						'nok2_relation',
						'nok2_email',
						'nok2_sms_phone',
						'nok2_home_phone',
						'nok2_work_phone',
						'nok2_job_status',
						'nok2_occupation',
						'nok2_company',
						'nok2_company_address',
						'nok2_company_postal',
						'nok2_company_block_address',
						'nok2_company_unit_address',
												
						'statement_receipt_sent_to',
						'statement_receipt_sent_to2',
						'statement_receipt_sent_to3',
												
						'company_address',
						
						'customer_due1',
						'customer_due2',
						'customer_due3',
						'customer_due4',
						'dependants',
						'other_reason_1'
												
					);
			    }
				#Insert values for borrowers
				$update_values = array();
		
				foreach($insert_fields as $f)
				{
					if($f == 'dob'){
						$v = $insert_values[] = $this->db->mres(iso_date(P('dob'), get_option('date_input_format' , '%d/%m/%Y')));
					} else if ($f == 'nok_dob') {
						$v = $insert_values[] = $this->db->mres(iso_date(P('nok_dob'), get_option('date_input_format' , '%d/%m/%Y')));
					} else if ($f == 'nok2_dob') {
						$v = $insert_values[] = $this->db->mres(iso_date(P('nok2_dob'), get_option('date_input_format' , '%d/%m/%Y')));
					}
					else{
						 $v = $insert_values[] = $this->db->mres(P($f));

					}
			
					
					$update_values[] = $f." = '$v'";
				}
			
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);
				
				
				$sql = "INSERT INTO borrowers_365_credit($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
			
				//flash_message("info", $sql);
				$sql_temp = "set sql_mode = '';";
				$result = $this->db->query($sql_temp);
			
				if($this->db->query($sql) === TRUE){
					$borrower_id = $this->db->get_first("SELECT id FROM borrowers_365_credit WHERE uid = '".$this->db->mres(P('uid'))."'");
					
					
				}

				else
					die("Could not create borrower entry - ".$this->db->error_message());

				$today = date("Y-m-d H:i:s");

				$date = $this->db->mres(iso_date(P('date'), get_option('date_input_format' , '%d/%m/%Y')));

				
				//$date = $this->db->mres(iso_date($today, get_option('date_input_format' , '%d/%m/%Y')));
				
				$fi_paymode = array($_POST['paymode1'],
					$_POST['paymode2'],
					$_POST['paymode3'],
					$_POST['paymode4'],
					$_POST['paymode5'],
					$_POST['paymode6'],
					$_POST['paymode7'],
					$_POST['paymode8']);
				$fi = $this->db->mres(serialize(array('loandate' => $_POST['fi_loandate'], 'moneylender' => $_POST['fi_moneylender'], 'loanamount' => $_POST['fi_loanamount']
					,
					'paymode' => $_POST['fi_paymode'],'outstanding_loan' => $_POST['fi_outloan'])));
				
				$customer_source = $_POST['customer_source'];


				$application_created_date = $today;
				if (P('edit_id')) {
					$online_application_data = array(
					//'id' => P('edit_id'),
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'agent_id' => P('agent_id'),
				    'amount' => P('amount'),
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'status' => $status,
					
					'updated_at' => $application_created_date,
					
					);

					if($this->db->update_record("online_applications_365_credit", 
						$online_application_data,'id='.P('edit_id')))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/online_applications_365_credit?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (Edit) - ".$this->db->error_message());
					}
					
				} else {
					
					$online_application_data = array(
					
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'surety_id' => $surety_id,
					'agent_id' => P('agent_id'),
					'amount' => P('amount'), 
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'status' => $status,
					
					'created_at' => $application_created_date,
					
					
					);

					if($this->db->insert("online_applications_365_credit", $online_application_data,true))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/online_applications_365_credit?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (New) - ".$this->db->error_message());
					}
				}

			}
		}

		if ($borrower_id != '') {
			 $rs1 = $this->db->query("SELECT * FROM borrowers_365_credit WHERE id = '$borrower_id'");
			   
			 if(mysqli_num_rows($rs1) == 0) {
			 	 $rs1 = $this->db->query("SELECT * FROM borrowers WHERE id = '$borrower_id'");
			 }   

			        if(mysqli_num_rows($rs1) == 1) {

			            $u_record = mysqli_fetch_array($rs1);
			            $sql = "SELECT name FROM borrowers WHERE uid = '". $u_record['uid'] ."'";
			            $borrower_name = $this->db->get_first($sql);
			            $remove[] = "'";
			            $uid = str_replace( $remove, "", $u_record['uid'] );
			            $amount_val = $u_record['amount'];
			           
			            $_POST['annual_income'] =  $u_record['annual_income'];
			            $_POST['direct_superior'] = $u_record['direct_superior'];
			            $_POST['position_occupation'] =  $u_record['position_occupation'];
			            $_POST['pay_day'] =  unserialize($u_record['pay_day']);
			            $_POST['bonus'] =  $u_record['bonus'];
			            $_POST['bonus_on'] =  unserialize($u_record['bonus_on']);
			            $_POST['employee_phone'] = $u_record['employee_phone'];
			            $_POST['monthly_income'] =  $u_record['monthly_income'];
			            $_POST['nok_name'] = $u_record['nok_name'];
			            $nok_relationship_1 = $u_record['nok_relation'];
			            $_POST['nok_contact'] = $u_record['nok_contact'];
			            $_POST['nok_name_2'] = $u_record['nok_name_2'];
			            $nok_relationship_2 = $u_record['nok_relation_2'];
			            $_POST['nok_contact_2'] = $u_record['nok_contact_2'];
			            $_POST['no_of_children'] = $u_record['no_of_children'];
			            $marital_status = $u_record['marital_status'];
			            $residential_type = $u_record['residential_type'];
			            $residential_status = $u_record['residential_status'];
			            $_POST['block_address'] = $u_record['block_address'];
			            $_POST['street_address'] = $u_record['street_address'];
			            $_POST['unit_address'] = $u_record['unit_address'];
			            $_POST['postal'] = $u_record['postal'];
			            $_POST['phone_no_1'] = $u_record['phone_no_1'];
			            $_POST['phone_no_1_type'] = $u_record['phone_no_1_type'];
			            $_POST['phone_no_2'] = $u_record['phone_no_2'];
			            $_POST['phone_no_2_type'] =$u_record['phone_no_2_type'];
			            $purpose = $u_record['purpose'];
			            $_POST['employee_year'] = $u_record['employee_year'];
			            $_POST['employee_month'] =$u_record['employee_month'];
			            $_POST['outstanding_credit'] = $u_record['outstanding_credit'];
			            $_POST['total_repayment_amount'] =$u_record['total_repayment_amount'];
			            $_POST['other_reason_1'] = $u_record['other_reason_1'];
			            $_POST['other_reason_2'] =$u_record['other_reason_2'];
			            $_POST['outstanding_loan'] =$u_record['outstanding_loan'];

			            $result =explode("-", $u_record['unit_address']);
			             $_POST['unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['unit_address_2'] = $result[1];

						$result =explode("-", $u_record['company_unit_address']);
			            
			            $_POST['company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['company_unit_address_2'] = $result[1];


		             	$_POST['name'] = $u_record['name'];
						$_POST['uid'] = $u_record['uid'];
						$_POST['country_id'] = $u_record['country_id'];
						$_POST['dob'] = $u_record['dob'];
						$_POST['pincode'] = $u_record['pincode'];
						$_POST['block_address'] = $u_record['block_address'];
						$_POST['unit_address'] = $u_record['unit_address'];
						$_POST['residential_status'] = $u_record['residential_status'];
						$_POST['residential_type'] = $u_record['residential_type'];
						$_POST['marital_status'] = $u_record['marital_status'];
						$_POST['education_level'] = $u_record['education_level'];
						$_POST['sms_phone'] = $u_record['sms_phone'];
						$_POST['home_phone'] = $u_record['home_phone'];
						$_POST['work_phone'] = $u_record['work_phone'];
						$_POST['email'] = $u_record['email'];
						$_POST['job_status'] = $u_record['job_status'];
						$_POST['occupation'] = $u_record['occupation'];
						$_POST['doj'] = $u_record['doj'];
						$_POST['company'] = $u_record['company'];
						$_POST['company_postal'] = $u_record['company_postal'];
						$_POST['company_block_address'] = $u_record['company_block_address'];
						$_POST['company_unit_address'] = $u_record['company_unit_address'];
						$_POST['pay_day'] = $u_record['pay_day'];
						$_POST['other_incoming_funds'] = $u_record['other_incoming_funds'];
						$_POST['direct_superior'] = $u_record['direct_superior'];
						$_POST['employee_phone'] = $u_record['employee_phone'];
						$_POST['question'] = $u_record['question'];
						//$_POST['amount'] = $u_record['amount'];
						//$_POST['loan_duration'] = $u_record['loan_duration'];
						//$_POST['purpose'] = $u_record['purpose'];
						//$_POST['purpose_others'] = $u_record['purpose_others'];
						//$_POST['bankrupt'] = $u_record['bankrupt'];
						//$_POST['bankrupt_details'] = $u_record['bankrupt_details'];
						//$_POST['crime'] = $u_record['crime'];
						//$_POST['crime_details'] = $u_record['crime_details'];
						$_POST['outstanding_loan'] = $u_record['outstanding_loan'];
						$_POST['next_of_kin'] = $u_record['next_of_kin'];
						$_POST['nok_name'] = $u_record['nok_name'];
						$_POST['nok_uid'] = $u_record['nok_uid'];
						$_POST['country_id_2'] = $u_record['country_id_2'];
						$_POST['nok_dob'] = $u_record['nok_dob'];
						$_POST['nok_marital_status'] = $u_record['nok_marital_status'];
						$_POST['nok_postal'] = $u_record['nok_postal'];
						$_POST['nok_block_address'] = $u_record['nok_block_address'];
						$_POST['nok_unit_address'] = $u_record['nok_unit_address'];
						$result =explode("-", $u_record['nok_unit_address']);
			            
			            $_POST['nok_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_unit_address_2'] = $result[1];

						$_POST['nok_residential_status'] = $u_record['nok_residential_status'];
						$_POST['nok_residential_type'] = $u_record['nok_residential_type'];
						$_POST['nok_relation'] = $u_record['nok_relation'];
						$_POST['nok_email'] = $u_record['nok_email'];
						$_POST['nok_sms_phone'] = $u_record['nok_sms_phone'];
						$_POST['nok_home_phone'] = $u_record['nok_home_phone'];
						$_POST['nok_work_phone'] = $u_record['nok_work_phone'];
						$_POST['nok_job_status'] = $u_record['nok_job_status'];
						$_POST['nok_occupation'] = $u_record['nok_occupation'];
						$_POST['nok_company'] = $u_record['nok_company'];
						$_POST['nok_company_address'] = $u_record['nok_company_address'];

						$result =explode("-", $u_record['nok_company_unit_address']);
			          
			            $_POST['nok_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_company_unit_address_2'] = $result[1];

						$_POST['nok_company_postal'] = $u_record['nok_company_postal'];
						$_POST['nok_company_block_address'] = $u_record['nok_company_block_address'];
						$_POST['nok_company_unit_address'] = $u_record['nok_company_unit_address'];
						$_POST['nok2_name'] = $u_record['nok2_name'];
						$_POST['nok2_uid'] = $u_record['nok2_uid'];
						$_POST['country_id_3'] = $u_record['country_id_3'];
						$_POST['nok2_dob'] = $u_record['nok2_dob'];
						$_POST['nok2_marital_status'] = $u_record['nok2_marital_status'];
						$_POST['nok2_postal'] = $u_record['nok2_postal'];
						$_POST['nok2_block_address'] = $u_record['nok2_block_address'];
						$_POST['nok2_unit_address'] = $u_record['nok2_unit_address'];
						$_POST['nok2_residential_status'] = $u_record['nok2_residential_status'];
						$_POST['nok2_residential_type'] = $u_record['nok2_residential_type'];
						$_POST['nok2_relation'] = $u_record['nok2_relation'];
						$_POST['nok2_email'] = $u_record['nok2_email'];
						$_POST['nok2_sms_phone'] = $u_record['nok2_sms_phone'];
						$_POST['nok2_home_phone'] = $u_record['nok2_home_phone'];
						$_POST['nok2_work_phone'] = $u_record['nok2_work_phone'];
						$_POST['nok2_job_status'] = $u_record['nok2_job_status'];
						$_POST['nok2_occupation'] = $u_record['nok2_occupation'];
						$_POST['nok2_company'] = $u_record['nok2_company'];
						$_POST['nok2_company_address'] = $u_record['nok2_company_address'];
						$_POST['nok2_company_postal'] = $u_record['nok2_company_postal'];
						$_POST['nok2_company_block_address'] = $u_record['nok2_company_block_address'];
						$_POST['nok2_company_unit_address'] = $u_record['nok2_company_unit_address'];
												
						$_POST['statement_receipt_sent_to'] = $u_record['statement_receipt_sent_to'];						
						$_POST['company_address'] = $u_record['company_address'];
						$_POST['customer_due1'] = $u_record['customer_due1'];
						$_POST['customer_due2'] = $u_record['customer_due2'];
						$_POST['customer_due3'] = $u_record['customer_due3'];
						$_POST['customer_due4'] = $u_record['customer_due4'];
						$_POST['dependants'] = $u_record['dependants'];
						

						//$fi_val = $u_record['financial_information'];

			        }
		}

		if(!empty($id)) {
    
			    $edit_id_val = $id;
			    $_POST['edit_id_val'] = $id;

			    $sql = "SELECT * FROM online_applications_365_credit WHERE id = $edit_id_val";

			    $rs = $this->db->query($sql);
			    
			    if(mysqli_num_rows($rs) == 1) {
			    	
			        $u_record = mysqli_fetch_array($rs);
			        $date=date_create($u_record['date']);
			        $_POST['date_val']= date_format($date,"d-m-Y");
			        $borrower_id = $u_record['borrower_id'];
		         	$_POST['borrower_id'] = $borrower_id;
		         	$_POST['customer_source'] = $u_record['customer_source'];

			        $fi_valule =  stripcslashes($u_record['financial_information'] );     
			        $rs1 = $this->db->query("SELECT * FROM borrowers_365_credit WHERE id = '$borrower_id'");
			      
			        if(mysqli_num_rows($rs1) == 1) {

			            $u_record = mysqli_fetch_array($rs1);
			            $sql = "SELECT name FROM borrowers WHERE uid = '". $u_record['uid'] ."'";
			            $borrower_name = $this->db->get_first($sql);
			            $remove[] = "'";
			            $uid = str_replace( $remove, "", $u_record['uid'] );
			            $amount_val = $u_record['amount'];
			           
			            $_POST['annual_income'] =  $u_record['annual_income'];
			            $_POST['direct_superior'] = $u_record['direct_superior'];
			            $_POST['position_occupation'] =  $u_record['position_occupation'];
			            $_POST['pay_day'] =  unserialize($u_record['pay_day']);
			            $_POST['bonus'] =  $u_record['bonus'];
			            $_POST['bonus_on'] =  unserialize($u_record['bonus_on']);
			            $_POST['employee_phone'] = $u_record['employee_phone'];
			            $_POST['monthly_income'] =  $u_record['monthly_income'];
			            $_POST['nok_name'] = $u_record['nok_name'];
			            $nok_relationship_1 = $u_record['nok_relation'];
			            $_POST['nok_contact'] = $u_record['nok_contact'];
			            $_POST['nok_name_2'] = $u_record['nok_name_2'];
			            $nok_relationship_2 = $u_record['nok_relation_2'];
			            $_POST['nok_contact_2'] = $u_record['nok_contact_2'];
			            $_POST['no_of_children'] = $u_record['no_of_children'];
			            $marital_status = $u_record['marital_status'];
			            $residential_type = $u_record['residential_type'];
			            $residential_status = $u_record['residential_status'];
			            $_POST['block_address'] = $u_record['block_address'];
			            $_POST['street_address'] = $u_record['street_address'];
			            
			            $result =explode("-", $u_record['unit_address']);
			            
			            $_POST['unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['unit_address_2'] = $result[1];


			            $_POST['postal'] = $u_record['postal'];
			            $_POST['phone_no_1'] = $u_record['phone_no_1'];
			            $_POST['phone_no_1_type'] = $u_record['phone_no_1_type'];
			            $_POST['phone_no_2'] = $u_record['phone_no_2'];
			            $_POST['phone_no_2_type'] =$u_record['phone_no_2_type'];
			            $purpose = $u_record['purpose'];
			            $_POST['employee_year'] = $u_record['employee_year'];
			            $_POST['employee_month'] =$u_record['employee_month'];
			            $_POST['outstanding_credit'] = $u_record['outstanding_credit'];
			            $_POST['total_repayment_amount'] =$u_record['total_repayment_amount'];
			            $_POST['other_reason_1'] = $u_record['other_reason_1'];
			            $_POST['other_reason_2'] =$u_record['other_reason_2'];
			            $_POST['outstanding_loan'] =$u_record['outstanding_loan'];

		             	$_POST['name'] = $u_record['name'];
						$_POST['uid'] = $u_record['uid'];
						$_POST['country_id'] = $u_record['country_id'];
						//$_POST['dob'] = $u_record['dob'];
						$date=date_create($u_record['dob']);
			        $_POST['dob']= date_format($date,"d-m-Y");
						$_POST['pincode'] = $u_record['pincode'];
						$_POST['block_address'] = $u_record['block_address'];
						$_POST['unit_address'] = $u_record['unit_address'];
						$_POST['residential_status'] = $u_record['residential_status'];
						$_POST['residential_type'] = $u_record['residential_type'];
						$_POST['marital_status'] = $u_record['marital_status'];
						$_POST['education_level'] = $u_record['education_level'];
						$_POST['sms_phone'] = $u_record['sms_phone'];
						$_POST['home_phone'] = $u_record['home_phone'];
						$_POST['work_phone'] = $u_record['work_phone'];
						$_POST['email'] = $u_record['email'];
						$_POST['job_status'] = $u_record['job_status'];
						$_POST['occupation'] = $u_record['occupation'];
						$_POST['doj'] = $u_record['doj'];
						$_POST['company'] = $u_record['company'];
						$_POST['company_postal'] = $u_record['company_postal'];
						$_POST['company_block_address'] = $u_record['company_block_address'];
						$_POST['company_unit_address'] = $u_record['company_unit_address'];

						$result =explode("-", $u_record['company_unit_address']);
			            
			            $_POST['company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['company_unit_address_2'] = $result[1];

						$_POST['pay_day'] = $u_record['pay_day'];
						$_POST['other_incoming_funds'] = $u_record['other_incoming_funds'];
						$_POST['direct_superior'] = $u_record['direct_superior'];
						$_POST['employee_phone'] = $u_record['employee_phone'];
						$_POST['question'] = $u_record['question'];
						$_POST['amount'] = $u_record['amount'];
						$_POST['loan_duration'] = $u_record['loan_duration'];
						$_POST['purpose'] = $u_record['purpose'];
						$_POST['purpose_others'] = $u_record['purpose_others'];
						$_POST['bankrupt'] = $u_record['bankrupt'];
						$_POST['bankrupt_details'] = $u_record['bankrupt_details'];
						$_POST['crime'] = $u_record['crime'];
						$_POST['crime_details'] = $u_record['crime_details'];
						$_POST['outstanding_loan'] = $u_record['outstanding_loan'];
						$_POST['next_of_kin'] = $u_record['next_of_kin'];
						$_POST['nok_name'] = $u_record['nok_name'];
						$_POST['nok_uid'] = $u_record['nok_uid'];
						$_POST['country_id_2'] = $u_record['country_id_2'];

						$date=date_create($u_record['nok_dob']);
			        $_POST['nok_dob']= date_format($date,"d-m-Y");
						//$_POST['nok_dob'] = $u_record['nok_dob'];
						$_POST['nok_marital_status'] = $u_record['nok_marital_status'];
						$_POST['nok_postal'] = $u_record['nok_postal'];
						$_POST['nok_block_address'] = $u_record['nok_block_address'];
						$_POST['nok_unit_address'] = $u_record['nok_unit_address'];

						$result =explode("-", $u_record['nok_unit_address']);
			            
			            $_POST['nok_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_unit_address_2'] = $result[1];

						$_POST['nok_residential_status'] = $u_record['nok_residential_status'];
						$_POST['nok_residential_type'] = $u_record['nok_residential_type'];
						$_POST['nok_relation'] = $u_record['nok_relation'];
						$_POST['nok_email'] = $u_record['nok_email'];
						$_POST['nok_sms_phone'] = $u_record['nok_sms_phone'];
						$_POST['nok_home_phone'] = $u_record['nok_home_phone'];
						$_POST['nok_work_phone'] = $u_record['nok_work_phone'];
						$_POST['nok_job_status'] = $u_record['nok_job_status'];
						$_POST['nok_occupation'] = $u_record['nok_occupation'];
						$_POST['nok_company'] = $u_record['nok_company'];
						$_POST['nok_company_address'] = $u_record['nok_company_address'];
						$_POST['nok_company_postal'] = $u_record['nok_company_postal'];
						$_POST['nok_company_block_address'] = $u_record['nok_company_block_address'];
						$_POST['nok_company_unit_address'] = $u_record['nok_company_unit_address'];

						$result =explode("-", $u_record['nok_company_unit_address']);
			            
			            $_POST['nok_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_company_unit_address_2'] = $result[1];

						$_POST['nok2_name'] = $u_record['nok2_name'];
						$_POST['nok2_uid'] = $u_record['nok2_uid'];
						$_POST['country_id_3'] = $u_record['country_id_3'];
						//$_POST['nok2_dob'] = $u_record['nok2_dob'];

						$date=date_create($u_record['nok2_dob']);
			        $_POST['nok2_dob']= date_format($date,"d-m-Y");
					

						$_POST['nok2_marital_status'] = $u_record['nok2_marital_status'];
						$_POST['nok2_postal'] = $u_record['nok2_postal'];
						$_POST['nok2_block_address'] = $u_record['nok2_block_address'];
						$_POST['nok2_unit_address'] = $u_record['nok2_unit_address'];

						$result =explode("-", $u_record['nok2_unit_address']);
			            
			            $_POST['nok2_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok2_unit_address_2'] = $result[1];

						$_POST['nok2_residential_status'] = $u_record['nok2_residential_status'];
						$_POST['nok2_residential_type'] = $u_record['nok2_residential_type'];
						$_POST['nok2_relation'] = $u_record['nok2_relation'];
						$_POST['nok2_email'] = $u_record['nok2_email'];
						$_POST['nok2_sms_phone'] = $u_record['nok2_sms_phone'];
						$_POST['nok2_home_phone'] = $u_record['nok2_home_phone'];
						$_POST['nok2_work_phone'] = $u_record['nok2_work_phone'];
						$_POST['nok2_job_status'] = $u_record['nok2_job_status'];
						$_POST['nok2_occupation'] = $u_record['nok2_occupation'];
						$_POST['nok2_company'] = $u_record['nok2_company'];
						$_POST['nok2_company_address'] = $u_record['nok2_company_address'];
						$_POST['nok2_company_postal'] = $u_record['nok2_company_postal'];
						$_POST['nok2_company_block_address'] = $u_record['nok2_company_block_address'];
						$_POST['nok2_company_unit_address'] = $u_record['nok2_company_unit_address'];

						$result =explode("-", $u_record['nok2_company_unit_address']);
			            
			            $_POST['nok2_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok2_company_unit_address_2'] = $result[1];

												
						$_POST['statement_receipt_sent_to'] = $u_record['statement_receipt_sent_to'];						
						$_POST['company_address'] = $u_record['company_address'];
						$_POST['customer_due1'] = $u_record['customer_due1'];
						$_POST['customer_due2'] = $u_record['customer_due2'];
						$_POST['customer_due3'] = $u_record['customer_due3'];
						$_POST['customer_due4'] = $u_record['customer_due4'];
						$_POST['dependants'] = $u_record['dependants'];

						$_POST['hid_residential_status'] = $_POST['residential_status'];

						if (strpos($_POST['hid_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_residential_status']);

						    $_POST['residential_status_other'] = ltrim($result[1]," ");
						    $_POST['residential_status'] = "Other_Selected";
						}

						$_POST['hid_nok_residential_status'] = $_POST['nok_residential_status'];

						if (strpos($_POST['nok_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok_residential_status']);

							$_POST['nok_residential_status_other'] = ltrim($result[1]," ");
						    $_POST['nok_residential_status'] = "Nok_Other_Selected";
						}

						$_POST['hid_nok2_residential_status'] = $_POST['nok2_residential_status'];

						if (strpos($_POST['nok2_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok2_residential_status']);

						    $_POST['nok2_residential_status_other'] = ltrim($result[1]," ");
						    $_POST['nok2_residential_status'] = "Nok2_Other";
						}

						$_POST['hid_nok2_relation'] = $_POST['nok2_relation'];

						if (strpos($_POST['nok2_relation'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok2_relation']);

							$_POST['nok2_other_reason_1'] = ltrim($result[1]," ");
						    $_POST['nok2_relation'] = "Nok2_Relation_Other";
						}

						$fi_val = $u_record['financial_information'];

			        }

			    }

			    $fi_val =unserialize($fi_valule);
			    $_POST['fi_loandate'] = $fi_val['loandate'];
			    $_POST['fi_moneylender'] = $fi_val['moneylender'];
			    $_POST['fi_loanamount'] = $fi_val['loanamount'];
			    $_POST['fi_outloan'] = $fi_val['outstanding_loan'];


			  

		}

		die($this->load->view("online_application_365", $data, true));
	}
	


	function index_apc($id='')
	{
		$count = 0;
		
		if (isset($_REQUEST['borrower_id'])) {
			$borrower_id = $_REQUEST['borrower_id'];
		} else {
			$borrower_id = '';
		}
		

		
		if(P('submit') == "Send Application Now")
		{
						
			/*if(!P('amount')){
				$count++;
				flash_message("error", "Loan amount required");
			}*/

			if (P('nok_email')) {
				if (!filter_var(P('nok_email'), FILTER_VALIDATE_EMAIL)) {
					$count++;
					flash_message("error", "Invalid Nok Email");
				}
			} 

			if (P('nok2_email')) {
				if (!filter_var(P('nok2_email'), FILTER_VALIDATE_EMAIL)) {
					$count++;
					flash_message("error", "Invalid Nok2 Email");
				}
			} 


			if (!filter_var(P('email'), FILTER_VALIDATE_EMAIL)) {
				$count++;
				flash_message("error", "Invalid Email");
			}

			
			if(!P('purpose')){
				$count++;
				flash_message("error", "Purpose Of Loan required");
			}

			if(!P('bankrupt')){
				$count++;
				flash_message("error", "Any Bankruptcy required");
			}

			if(!P('crime')){
				$count++;
				flash_message("error", "Have you ever been convicted of a crime before? required");
			}

			//print_r($_POST);
			//exit;

			if(!P('name')){
				$count++;
				flash_message("error", "Name (as in NRIC) required");
			}

			if(!P('uid')){
				$count++;
				flash_message("error", "NRIC / FIN No. required");
			}

			if(!P('country_id')){
				$count++;
				flash_message("error", "Nationality required");
			}

			if(!P('dob')){
				$count++;
				flash_message("error", " Date of Birth required");
			}
			

		 	if(!P('block_address'))
		 	{
				$count++;
				flash_message("error", "Residential Address required");
			}

			if(!P('residential_status'))
		 	{
				$count++;
				flash_message("error", "Residential Status required");
			}
			

			if(!P('residential_type'))
		 	{
				$count++;
				flash_message("error", "Residential Type required");
			}
			
			if(!P('marital_status'))
		 	{
				$count++;
				flash_message("error", "Marital Status required");
			}

			if(!P('education_level'))
		 	{
				$count++;
				flash_message("error", "Highest Education level required");
			}

			if(!P('sms_phone'))
		 	{
				$count++;
				flash_message("error", "Applicant Mobile No required");
			}

			if(!P('next_of_kin'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars required");
			}

			if(!P('nok_name'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Name (as in NRIC ) required");
			}

			
			
			if(!P('nok_block_address'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Residential Address required");
			}

			
			if(!P('nok_relation'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Relationship with Applicant required");
			}

			
			if(!P('nok_sms_phone'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Mobile No required");
			}

			
			if(!P('statement_receipt_sent_to') && !P('statement_receipt_sent_to2') && !P('statement_receipt_sent_to3') )
		 	{
				$count++;
				flash_message("error", "Half Yearly Statement and Repayment Receipt  - to be sent via required");
			}

			if(!P('job_status'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Job Status required");
			}    
			
			if(!P('occupation'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Occupation required");
			} 
			
			if(!P('company'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Company required");
			}

			if(!P('doj'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Date of Joining required");
			}

			/*if(!P('company_address'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Company Address required");
			}*/	
			
			if(!P('direct_superior'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Immdediate Superior Name required");
			}

			if(!P('employee_phone'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Office Contact Number required");
			}

			if (!isset($_REQUEST['borrower_id'])) {


			if(!P('customer_source'))
		 	{
				$count++;
				flash_message("error", "Customer Source required");
			}

			}


			if(!P('customer_due1'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 1 required");
			}

			if(!P('customer_due2'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 2  required");
			}

			if(!P('customer_due3'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 3 required");
			}

			if(!P('customer_due4'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 4 required");
			}

			

			if(!P('question'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - I am still under employment and did .. required");
			}
	
			if ( !P('pay_day') ) {
				$count++;
				flash_message("error", "Payday's on required");
			}

			/*if(!P('outstanding_credit'))
		 	{
				$count++;
				flash_message("error", "Any Outstanding credit card required");
			}*/
			
			if(!P('outstanding_loan'))
		 	{
				$count++;
				flash_message("error", "Outstanding loan required");
			}

			if(P('outstanding_loan') == 'Yes')
		 	{
		 		//print_r("here");
		 		/*if (!$_POST['paymode1']) {
		 			$count++;
					flash_message("error", "Outstanding loan from money lender required");
		 		}*/
				
			}

			$_POST['bonus_on'] = serialize($_POST['bonus_on']);
			$_POST['pay_day'] = serialize($_POST['pay_day']);
			
			//int_r($_POST['bonus_on']);
			//it;

			
			if ($count > 0) {
				die($this->load->view("apc_online_application", $data, true));
			}
			

			if (!empty($_POST['residential_status_other']) && $_POST['residential_status'] == 'Other') {
				$_POST['residential_status'] = "OTHER - " .$_POST['residential_status_other'];
			}

			if (!empty($_POST['nok_residential_status_other']) && $_POST['nok_residential_status'] == 'Other') {
				$_POST['nok_residential_status'] = "OTHER - " .$_POST['nok_residential_status_other'];
			}

			if (!empty($_POST['nok2_residential_status_other']) && $_POST['nok2_residential_status'] == 'Other') {
				$_POST['nok2_residential_status'] = "OTHER - " .$_POST['nok2_residential_status_other'];
			}

			if (!empty($_POST['nok2_other_reason_1']) && $_POST['nok2_relation'] == 'Other') {
				$_POST['nok2_relation'] = "OTHER - " .$_POST['nok2_other_reason_1'];

			}

			if (!empty($_POST['unit_address_1']) && !empty($_POST['unit_address_2']) ) {
				$_POST['unit_address'] =  "#". $_POST ['unit_address_1'] . "-" .$_POST['unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Unit Address is required");
			}

			if (!empty($_POST['company_unit_address_1']) && !empty($_POST['company_unit_address_2']) ) {
				$_POST['company_unit_address'] =  "#". $_POST['company_unit_address_1'] . "-" . $_POST['company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Company Unit Address is required");
			}

			if (!empty($_POST['nok_unit_address_1']) && !empty($_POST['nok_unit_address_2']) ) {
				$_POST['nok_unit_address'] =  "#". $_POST['nok_unit_address_1'] . "-" .$_POST['nok_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok Unit Address is required");
			}

			if (!empty($_POST['nok_company_unit_address_1']) && !empty($_POST['nok_company_unit_address_2'])) {
				$_POST['nok_company_unit_address'] =  "#". $_POST['nok_company_unit_address_1'] . "-" . $_POST['nok_company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok Company Unit Address is required");
			}


			if (!empty($_POST['nok2_unit_address_1']) && !empty($_POST['nok2_unit_address_2'])) {
				$_POST['nok2_unit_address'] =  "#". $_POST['nok2_unit_address_1'] . "-" . $_POST['nok2_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok2 Unit Address is required");
			}

			if (!empty($_POST['nok2_company_unit_address_1']) && !empty($_POST['nok2_company_unit_address_2'])) {
				$_POST['nok2_company_unit_address'] =  "#". $_POST['nok2_company_unit_address_1'] . "-" . $_POST['nok2_company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok2 Company Unit Address is required");
			}


			

			

			
			//print_r($_POST['dependants']);
			//exit;
			/*
			bonus 1 - Yes
			      2 - No
			 */
			
			//$_POST['date'] = date();
			
			$status = 0; // 0 - Pending by default

			if(!count($_SESSION['app_messages']['error']))
			{

				/*if (P('nok_relation') == 'Other') {
					$_POST['nok_relation'] = $_POST['other_reason_1'];
				}
				if (P('nok_relation_2') == 'Other') {
					$_POST['nok_relation_2'] = $_POST['other_reason_2'];
				}*/
				if (P('edit_id')) {

				$insert_fields = array(
					'id',
					'name',
					'uid',
					'country_id',
					'dob',
					'pincode',
					'block_address',
					'unit_address',
					'residential_status',
					'residential_type',
					'marital_status',
					'education_level',
					'sms_phone',
					'home_phone',
					'work_phone',
					'email',
					'job_status',
					'occupation',
					'doj',
					'company',
					'company_postal',
					'company_block_address',
					'company_unit_address',
					'pay_day',
					'other_incoming_funds',
					'direct_superior',
					'employee_phone',
					'question',
					'amount',
					'loan_duration',
					'purpose',
					'purpose_others',
					'bankrupt',
					'bankrupt_details',
					'crime',
					'crime_details',
					'outstanding_loan',
					'next_of_kin',
					'nok_name',
					'nok_uid',
					'country_id_2',
					'nok_dob',
					'nok_marital_status',
					'nok_postal',
					'nok_block_address',
					'nok_unit_address',
					'nok_residential_status',
					'nok_residential_type',
					'nok_relation',
					'nok_email',
					'nok_sms_phone',
					'nok_home_phone',
					'nok_work_phone',
					'nok_job_status',
					'nok_occupation',
					'nok_company',
					'nok_company_address',
					'nok_company_postal',
					'nok_company_block_address',
					'nok_company_unit_address',
					'nok2_name',
					'nok2_uid',
					'country_id_3',
					'nok2_dob',
					'nok2_marital_status',
					'nok2_postal',
					'nok2_block_address',
					'nok2_unit_address',
					'nok2_residential_status',
					'nok2_residential_type',
					'nok2_relation',
					'nok2_email',
					'nok2_sms_phone',
					'nok2_home_phone',
					'nok2_work_phone',
					'nok2_job_status',
					'nok2_occupation',
					'nok2_company',
					'nok2_company_address',
					'nok2_company_postal',
					'nok2_company_block_address',
					'nok2_company_unit_address',
					'statement_receipt_sent_to',
					'statement_receipt_sent_to2',
					'statement_receipt_sent_to3',	
					'company_address',		
					'customer_due1',
					'customer_due2',
					'customer_due3',
					'customer_due4',
					'dependants',
					'other_reason_1'
					);

			    } else {
			    	$insert_fields = array(
						'name',
						'uid',
						'country_id',
						'dob',
						'pincode',
						'block_address',
						'unit_address',
						'residential_status',
						'residential_type',
						'marital_status',
						'education_level',
						'sms_phone',
						'home_phone',
						'work_phone',
						'email',
						'job_status',
						'occupation',
						'doj',
						'company',
						'company_postal',
						'company_block_address',
						'company_unit_address',
						'pay_day',
						'other_incoming_funds',
						'direct_superior',
						'employee_phone',
						'question',
						'amount',
						'loan_duration',
						'purpose',
						'purpose_others',
						'bankrupt',
						'bankrupt_details',
						'crime',
						'crime_details',
						'outstanding_loan',
						'next_of_kin',
						'nok_name',
						'nok_uid',
						'country_id_2',
						'nok_dob',
						'nok_marital_status',
						'nok_postal',
						'nok_block_address',
						'nok_unit_address',
						'nok_residential_status',
						'nok_residential_type',
						'nok_relation',
						'nok_email',
						'nok_sms_phone',
						'nok_home_phone',
						'nok_work_phone',
						'nok_job_status',
						'nok_occupation',
						'nok_company',
						'nok_company_address',
						'nok_company_postal',
						'nok_company_block_address',
						'nok_company_unit_address',
						'nok2_name',
						'nok2_uid',
						'country_id_3',
						'nok2_dob',
						'nok2_marital_status',
						'nok2_postal',
						'nok2_block_address',
						'nok2_unit_address',
						'nok2_residential_status',
						'nok2_residential_type',
						'nok2_relation',
						'nok2_email',
						'nok2_sms_phone',
						'nok2_home_phone',
						'nok2_work_phone',
						'nok2_job_status',
						'nok2_occupation',
						'nok2_company',
						'nok2_company_address',
						'nok2_company_postal',
						'nok2_company_block_address',
						'nok2_company_unit_address',
												
						'statement_receipt_sent_to',
						'statement_receipt_sent_to2',
						'statement_receipt_sent_to3',
												
						'company_address',
						
						'customer_due1',
						'customer_due2',
						'customer_due3',
						'customer_due4',
						'dependants',
						'other_reason_1'
												
					);
			    }
				#Insert values for borrowers
				$update_values = array();
		
				foreach($insert_fields as $f)
				{
					if($f == 'dob'){
						$v = $insert_values[] = $this->db->mres(iso_date(P('dob'), get_option('date_input_format' , '%d/%m/%Y')));
					} else if ($f == 'doj') {
						$v = $insert_values[] = $this->db->mres(iso_date(P('doj'), get_option('date_input_format' , '%d/%m/%Y')));
					} else if ($f == 'nok_dob') {
						$v = $insert_values[] = $this->db->mres(iso_date(P('nok_dob'), get_option('date_input_format' , '%d/%m/%Y')));
					} else if ($f == 'nok2_dob') {
						$v = $insert_values[] = $this->db->mres(iso_date(P('nok2_dob'), get_option('date_input_format' , '%d/%m/%Y')));
					}
					else{
						 $v = $insert_values[] = $this->db->mres(P($f));

					}
			
					
					$update_values[] = $f." = '$v'";
				}
			
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);
				
				
				$sql = "INSERT INTO apc_borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
			
				//flash_message("info", $sql);
				$sql_temp = "set sql_mode = '';";
				$result = $this->db->query($sql_temp);
			
				if($this->db->query($sql) === TRUE){
					$borrower_id = $this->db->get_first("SELECT id FROM apc_borrowers WHERE uid = '".$this->db->mres(P('uid'))."'");
					
					
				}

				else
					die("Could not create borrower entry - ".$this->db->error_message());

				$today = date("Y-m-d H:i:s");

				$date = $this->db->mres(iso_date(P('date'), get_option('date_input_format' , '%d/%m/%Y')));

				
				//$date = $this->db->mres(iso_date($today, get_option('date_input_format' , '%d/%m/%Y')));
				
				$fi_paymode = array($_POST['paymode1'],
					$_POST['paymode2'],
					$_POST['paymode3'],
					$_POST['paymode4'],
					$_POST['paymode5'],
					$_POST['paymode6'],
					$_POST['paymode7'],
					$_POST['paymode8']);
				$fi = $this->db->mres(serialize(array('loandate' => $_POST['fi_loandate'], 'moneylender' => $_POST['fi_moneylender'], 'loanamount' => $_POST['fi_loanamount']
					,
					'paymode' => $_POST['fi_paymode'],'outstanding_loan' => $_POST['fi_outloan'])));
				
				$customer_source = $_POST['customer_source'];


				$application_created_date = $today;
				if (P('edit_id')) {
					$online_application_data = array(
					//'id' => P('edit_id'),
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'agent_id' => P('agent_id'),
				    'amount' => P('amount'),
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'status' => $status,
					
					'updated_at' => $application_created_date,
					
					);

					if($this->db->update_record("online_applications_advance_planners_credit", 
						$online_application_data,'id='.P('edit_id')))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/advance_planners_online_application?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (Edit) - ".$this->db->error_message());
					}
					
				} else {
					
					$online_application_data = array(
					
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'surety_id' => $surety_id,
					'agent_id' => P('agent_id'),
					'amount' => P('amount'), 
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'status' => $status,
					
					'created_at' => $application_created_date,
					
					
					);

					if($this->db->insert("online_applications_advance_planners_credit", $online_application_data,true))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/advance_planners_online_application?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (New) - ".$this->db->error_message());
					}
				}

			}
		}

		if ($borrower_id != '') {
			 $rs1 = $this->db->query("SELECT * FROM apc_borrowers WHERE id = '$borrower_id'");
			   
			 if(mysqli_num_rows($rs1) == 0) {
			 	 $rs1 = $this->db->query("SELECT * FROM borrowers WHERE id = '$borrower_id'");
			 }   

			        if(mysqli_num_rows($rs1) == 1) {

			            $u_record = mysqli_fetch_array($rs1);
			            $sql = "SELECT name FROM borrowers WHERE uid = '". $u_record['uid'] ."'";
			            $borrower_name = $this->db->get_first($sql);
			            $remove[] = "'";
			            $uid = str_replace( $remove, "", $u_record['uid'] );
			            $amount_val = $u_record['amount'];
			           
			            $_POST['annual_income'] =  $u_record['annual_income'];
			            $_POST['direct_superior'] = $u_record['direct_superior'];
			            $_POST['position_occupation'] =  $u_record['position_occupation'];
			            $_POST['pay_day'] =  unserialize($u_record['pay_day']);
			            $_POST['bonus'] =  $u_record['bonus'];
			            $_POST['bonus_on'] =  unserialize($u_record['bonus_on']);
			            $_POST['employee_phone'] = $u_record['employee_phone'];
			            $_POST['monthly_income'] =  $u_record['monthly_income'];
			            $_POST['nok_name'] = $u_record['nok_name'];
			            $nok_relationship_1 = $u_record['nok_relation'];
			            $_POST['nok_contact'] = $u_record['nok_contact'];
			            $_POST['nok_name_2'] = $u_record['nok_name_2'];
			            $nok_relationship_2 = $u_record['nok_relation_2'];
			            $_POST['nok_contact_2'] = $u_record['nok_contact_2'];
			            $_POST['no_of_children'] = $u_record['no_of_children'];
			            $marital_status = $u_record['marital_status'];
			            $residential_type = $u_record['residential_type'];
			            $residential_status = $u_record['residential_status'];
			            $_POST['block_address'] = $u_record['block_address'];
			            $_POST['street_address'] = $u_record['street_address'];
			            $_POST['unit_address'] = $u_record['unit_address'];
			            $_POST['postal'] = $u_record['postal'];
			            $_POST['phone_no_1'] = $u_record['phone_no_1'];
			            $_POST['phone_no_1_type'] = $u_record['phone_no_1_type'];
			            $_POST['phone_no_2'] = $u_record['phone_no_2'];
			            $_POST['phone_no_2_type'] =$u_record['phone_no_2_type'];
			            $purpose = $u_record['purpose'];
			            $_POST['employee_year'] = $u_record['employee_year'];
			            $_POST['employee_month'] =$u_record['employee_month'];
			            $_POST['outstanding_credit'] = $u_record['outstanding_credit'];
			            $_POST['total_repayment_amount'] =$u_record['total_repayment_amount'];
			            $_POST['other_reason_1'] = $u_record['other_reason_1'];
			            $_POST['other_reason_2'] =$u_record['other_reason_2'];
			            $_POST['outstanding_loan'] =$u_record['outstanding_loan'];

			            $result =explode("-", $u_record['unit_address']);
			             $_POST['unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['unit_address_2'] = $result[1];

						$result =explode("-", $u_record['company_unit_address']);
			            
			            $_POST['company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['company_unit_address_2'] = $result[1];


		             	$_POST['name'] = $u_record['name'];
						$_POST['uid'] = $u_record['uid'];
						$_POST['country_id'] = $u_record['country_id'];
						$_POST['dob'] = $u_record['dob'];
						$_POST['pincode'] = $u_record['pincode'];
						$_POST['block_address'] = $u_record['block_address'];
						$_POST['unit_address'] = $u_record['unit_address'];
						$_POST['residential_status'] = $u_record['residential_status'];
						$_POST['residential_type'] = $u_record['residential_type'];
						$_POST['marital_status'] = $u_record['marital_status'];
						$_POST['education_level'] = $u_record['education_level'];
						$_POST['sms_phone'] = $u_record['sms_phone'];
						$_POST['home_phone'] = $u_record['home_phone'];
						$_POST['work_phone'] = $u_record['work_phone'];
						$_POST['email'] = $u_record['email'];
						$_POST['job_status'] = $u_record['job_status'];
						$_POST['occupation'] = $u_record['occupation'];
						$_POST['doj'] = $u_record['doj'];
						$_POST['company'] = $u_record['company'];
						$_POST['company_postal'] = $u_record['company_postal'];
						$_POST['company_block_address'] = $u_record['company_block_address'];
						$_POST['company_unit_address'] = $u_record['company_unit_address'];
						$_POST['pay_day'] = $u_record['pay_day'];
						$_POST['other_incoming_funds'] = $u_record['other_incoming_funds'];
						$_POST['direct_superior'] = $u_record['direct_superior'];
						$_POST['employee_phone'] = $u_record['employee_phone'];
						$_POST['question'] = $u_record['question'];
						//$_POST['amount'] = $u_record['amount'];
						//$_POST['loan_duration'] = $u_record['loan_duration'];
						//$_POST['purpose'] = $u_record['purpose'];
						//$_POST['purpose_others'] = $u_record['purpose_others'];
						//$_POST['bankrupt'] = $u_record['bankrupt'];
						//$_POST['bankrupt_details'] = $u_record['bankrupt_details'];
						//$_POST['crime'] = $u_record['crime'];
						//$_POST['crime_details'] = $u_record['crime_details'];
						$_POST['outstanding_loan'] = $u_record['outstanding_loan'];
						$_POST['next_of_kin'] = $u_record['next_of_kin'];
						$_POST['nok_name'] = $u_record['nok_name'];
						$_POST['nok_uid'] = $u_record['nok_uid'];
						$_POST['country_id_2'] = $u_record['country_id_2'];
						$_POST['nok_dob'] = $u_record['nok_dob'];
						$_POST['nok_marital_status'] = $u_record['nok_marital_status'];
						$_POST['nok_postal'] = $u_record['nok_postal'];
						$_POST['nok_block_address'] = $u_record['nok_block_address'];
						$_POST['nok_unit_address'] = $u_record['nok_unit_address'];
						$result =explode("-", $u_record['nok_unit_address']);
			            
			            $_POST['nok_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_unit_address_2'] = $result[1];

						$_POST['nok_residential_status'] = $u_record['nok_residential_status'];
						$_POST['nok_residential_type'] = $u_record['nok_residential_type'];
						$_POST['nok_relation'] = $u_record['nok_relation'];
						$_POST['nok_email'] = $u_record['nok_email'];
						$_POST['nok_sms_phone'] = $u_record['nok_sms_phone'];
						$_POST['nok_home_phone'] = $u_record['nok_home_phone'];
						$_POST['nok_work_phone'] = $u_record['nok_work_phone'];
						$_POST['nok_job_status'] = $u_record['nok_job_status'];
						$_POST['nok_occupation'] = $u_record['nok_occupation'];
						$_POST['nok_company'] = $u_record['nok_company'];
						$_POST['nok_company_address'] = $u_record['nok_company_address'];

						$result =explode("-", $u_record['nok_company_unit_address']);
			          
			            $_POST['nok_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_company_unit_address_2'] = $result[1];

						$_POST['nok_company_postal'] = $u_record['nok_company_postal'];
						$_POST['nok_company_block_address'] = $u_record['nok_company_block_address'];
						$_POST['nok_company_unit_address'] = $u_record['nok_company_unit_address'];
						$_POST['nok2_name'] = $u_record['nok2_name'];
						$_POST['nok2_uid'] = $u_record['nok2_uid'];
						$_POST['country_id_3'] = $u_record['country_id_3'];
						$_POST['nok2_dob'] = $u_record['nok2_dob'];
						$_POST['nok2_marital_status'] = $u_record['nok2_marital_status'];
						$_POST['nok2_postal'] = $u_record['nok2_postal'];
						$_POST['nok2_block_address'] = $u_record['nok2_block_address'];
						$_POST['nok2_unit_address'] = $u_record['nok2_unit_address'];
						$_POST['nok2_residential_status'] = $u_record['nok2_residential_status'];
						$_POST['nok2_residential_type'] = $u_record['nok2_residential_type'];
						$_POST['nok2_relation'] = $u_record['nok2_relation'];
						$_POST['nok2_email'] = $u_record['nok2_email'];
						$_POST['nok2_sms_phone'] = $u_record['nok2_sms_phone'];
						$_POST['nok2_home_phone'] = $u_record['nok2_home_phone'];
						$_POST['nok2_work_phone'] = $u_record['nok2_work_phone'];
						$_POST['nok2_job_status'] = $u_record['nok2_job_status'];
						$_POST['nok2_occupation'] = $u_record['nok2_occupation'];
						$_POST['nok2_company'] = $u_record['nok2_company'];
						$_POST['nok2_company_address'] = $u_record['nok2_company_address'];
						$_POST['nok2_company_postal'] = $u_record['nok2_company_postal'];
						$_POST['nok2_company_block_address'] = $u_record['nok2_company_block_address'];
						$_POST['nok2_company_unit_address'] = $u_record['nok2_company_unit_address'];
												
						$_POST['statement_receipt_sent_to'] = $u_record['statement_receipt_sent_to'];						
						$_POST['company_address'] = $u_record['company_address'];
						$_POST['customer_due1'] = $u_record['customer_due1'];
						$_POST['customer_due2'] = $u_record['customer_due2'];
						$_POST['customer_due3'] = $u_record['customer_due3'];
						$_POST['customer_due4'] = $u_record['customer_due4'];
						$_POST['dependants'] = $u_record['dependants'];
						

						//$fi_val = $u_record['financial_information'];

			        }
		}

		if(!empty($id)) {
    
			    $edit_id_val = $id;
			    $_POST['edit_id_val'] = $id;

			    $sql = "SELECT * FROM online_applications_advance_planners_credit WHERE id = $edit_id_val";

			    $rs = $this->db->query($sql);
			    
			    if(mysqli_num_rows($rs) == 1) {
			    	
			        $u_record = mysqli_fetch_array($rs);
			        $date=date_create($u_record['date']);
			        $_POST['date_val']= date_format($date,"d-m-Y");
			        $borrower_id = $u_record['borrower_id'];
		         	$_POST['borrower_id'] = $borrower_id;
		         	$_POST['customer_source'] = $u_record['customer_source'];

			        $fi_valule =  stripcslashes($u_record['financial_information'] );     
			        $rs1 = $this->db->query("SELECT * FROM apc_borrowers WHERE id = '$borrower_id'");
			      
			        if(mysqli_num_rows($rs1) == 1) {

			            $u_record = mysqli_fetch_array($rs1);
			            $sql = "SELECT name FROM borrowers WHERE uid = '". $u_record['uid'] ."'";
			            $borrower_name = $this->db->get_first($sql);
			            $remove[] = "'";
			            $uid = str_replace( $remove, "", $u_record['uid'] );
			            $amount_val = $u_record['amount'];
			           
			            $_POST['annual_income'] =  $u_record['annual_income'];
			            $_POST['direct_superior'] = $u_record['direct_superior'];
			            $_POST['position_occupation'] =  $u_record['position_occupation'];
			            $_POST['pay_day'] =  unserialize($u_record['pay_day']);
			            $_POST['bonus'] =  $u_record['bonus'];
			            $_POST['bonus_on'] =  unserialize($u_record['bonus_on']);
			            $_POST['employee_phone'] = $u_record['employee_phone'];
			            $_POST['monthly_income'] =  $u_record['monthly_income'];
			            $_POST['nok_name'] = $u_record['nok_name'];
			            $nok_relationship_1 = $u_record['nok_relation'];
			            $_POST['nok_contact'] = $u_record['nok_contact'];
			            $_POST['nok_name_2'] = $u_record['nok_name_2'];
			            $nok_relationship_2 = $u_record['nok_relation_2'];
			            $_POST['nok_contact_2'] = $u_record['nok_contact_2'];
			            $_POST['no_of_children'] = $u_record['no_of_children'];
			            $marital_status = $u_record['marital_status'];
			            $residential_type = $u_record['residential_type'];
			            $residential_status = $u_record['residential_status'];
			            $_POST['block_address'] = $u_record['block_address'];
			            $_POST['street_address'] = $u_record['street_address'];
			            
			            $result =explode("-", $u_record['unit_address']);
			            
			            $_POST['unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['unit_address_2'] = $result[1];


			            $_POST['postal'] = $u_record['postal'];
			            $_POST['phone_no_1'] = $u_record['phone_no_1'];
			            $_POST['phone_no_1_type'] = $u_record['phone_no_1_type'];
			            $_POST['phone_no_2'] = $u_record['phone_no_2'];
			            $_POST['phone_no_2_type'] =$u_record['phone_no_2_type'];
			            $purpose = $u_record['purpose'];
			            $_POST['employee_year'] = $u_record['employee_year'];
			            $_POST['employee_month'] =$u_record['employee_month'];
			            $_POST['outstanding_credit'] = $u_record['outstanding_credit'];
			            $_POST['total_repayment_amount'] =$u_record['total_repayment_amount'];
			            $_POST['other_reason_1'] = $u_record['other_reason_1'];
			            $_POST['other_reason_2'] =$u_record['other_reason_2'];
			            $_POST['outstanding_loan'] =$u_record['outstanding_loan'];

		             	$_POST['name'] = $u_record['name'];
						$_POST['uid'] = $u_record['uid'];
						$_POST['country_id'] = $u_record['country_id'];
						//$_POST['dob'] = $u_record['dob'];
						$date=date_create($u_record['dob']);
			        $_POST['dob']= date_format($date,"d-m-Y");
						$_POST['pincode'] = $u_record['pincode'];
						$_POST['block_address'] = $u_record['block_address'];
						$_POST['unit_address'] = $u_record['unit_address'];
						$_POST['residential_status'] = $u_record['residential_status'];
						$_POST['residential_type'] = $u_record['residential_type'];
						$_POST['marital_status'] = $u_record['marital_status'];
						$_POST['education_level'] = $u_record['education_level'];
						$_POST['sms_phone'] = $u_record['sms_phone'];
						$_POST['home_phone'] = $u_record['home_phone'];
						$_POST['work_phone'] = $u_record['work_phone'];
						$_POST['email'] = $u_record['email'];
						$_POST['job_status'] = $u_record['job_status'];
						$_POST['occupation'] = $u_record['occupation'];
						$_POST['doj'] = $u_record['doj'];
						$_POST['company'] = $u_record['company'];
						$_POST['company_postal'] = $u_record['company_postal'];
						$_POST['company_block_address'] = $u_record['company_block_address'];
						$_POST['company_unit_address'] = $u_record['company_unit_address'];

						$result =explode("-", $u_record['company_unit_address']);
			            
			            $_POST['company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['company_unit_address_2'] = $result[1];

						$_POST['pay_day'] = $u_record['pay_day'];
						$_POST['other_incoming_funds'] = $u_record['other_incoming_funds'];
						$_POST['direct_superior'] = $u_record['direct_superior'];
						$_POST['employee_phone'] = $u_record['employee_phone'];
						$_POST['question'] = $u_record['question'];
						$_POST['amount'] = $u_record['amount'];
						$_POST['loan_duration'] = $u_record['loan_duration'];
						$_POST['purpose'] = $u_record['purpose'];
						$_POST['purpose_others'] = $u_record['purpose_others'];
						$_POST['bankrupt'] = $u_record['bankrupt'];
						$_POST['bankrupt_details'] = $u_record['bankrupt_details'];
						$_POST['crime'] = $u_record['crime'];
						$_POST['crime_details'] = $u_record['crime_details'];
						$_POST['outstanding_loan'] = $u_record['outstanding_loan'];
						$_POST['next_of_kin'] = $u_record['next_of_kin'];
						$_POST['nok_name'] = $u_record['nok_name'];
						$_POST['nok_uid'] = $u_record['nok_uid'];
						$_POST['country_id_2'] = $u_record['country_id_2'];

						$date=date_create($u_record['nok_dob']);
			        $_POST['nok_dob']= date_format($date,"d-m-Y");
						//$_POST['nok_dob'] = $u_record['nok_dob'];
						$_POST['nok_marital_status'] = $u_record['nok_marital_status'];
						$_POST['nok_postal'] = $u_record['nok_postal'];
						$_POST['nok_block_address'] = $u_record['nok_block_address'];
						$_POST['nok_unit_address'] = $u_record['nok_unit_address'];

						$result =explode("-", $u_record['nok_unit_address']);
			            
			            $_POST['nok_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_unit_address_2'] = $result[1];

						$_POST['nok_residential_status'] = $u_record['nok_residential_status'];
						$_POST['nok_residential_type'] = $u_record['nok_residential_type'];
						$_POST['nok_relation'] = $u_record['nok_relation'];
						$_POST['nok_email'] = $u_record['nok_email'];
						$_POST['nok_sms_phone'] = $u_record['nok_sms_phone'];
						$_POST['nok_home_phone'] = $u_record['nok_home_phone'];
						$_POST['nok_work_phone'] = $u_record['nok_work_phone'];
						$_POST['nok_job_status'] = $u_record['nok_job_status'];
						$_POST['nok_occupation'] = $u_record['nok_occupation'];
						$_POST['nok_company'] = $u_record['nok_company'];
						$_POST['nok_company_address'] = $u_record['nok_company_address'];
						$_POST['nok_company_postal'] = $u_record['nok_company_postal'];
						$_POST['nok_company_block_address'] = $u_record['nok_company_block_address'];
						$_POST['nok_company_unit_address'] = $u_record['nok_company_unit_address'];

						$result =explode("-", $u_record['nok_company_unit_address']);
			            
			            $_POST['nok_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_company_unit_address_2'] = $result[1];

						$_POST['nok2_name'] = $u_record['nok2_name'];
						$_POST['nok2_uid'] = $u_record['nok2_uid'];
						$_POST['country_id_3'] = $u_record['country_id_3'];
						//$_POST['nok2_dob'] = $u_record['nok2_dob'];

						$date=date_create($u_record['nok2_dob']);
			        $_POST['nok2_dob']= date_format($date,"d-m-Y");
					

						$_POST['nok2_marital_status'] = $u_record['nok2_marital_status'];
						$_POST['nok2_postal'] = $u_record['nok2_postal'];
						$_POST['nok2_block_address'] = $u_record['nok2_block_address'];
						$_POST['nok2_unit_address'] = $u_record['nok2_unit_address'];

						$result =explode("-", $u_record['nok2_unit_address']);
			            
			            $_POST['nok2_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok2_unit_address_2'] = $result[1];

						$_POST['nok2_residential_status'] = $u_record['nok2_residential_status'];
						$_POST['nok2_residential_type'] = $u_record['nok2_residential_type'];
						$_POST['nok2_relation'] = $u_record['nok2_relation'];
						$_POST['nok2_email'] = $u_record['nok2_email'];
						$_POST['nok2_sms_phone'] = $u_record['nok2_sms_phone'];
						$_POST['nok2_home_phone'] = $u_record['nok2_home_phone'];
						$_POST['nok2_work_phone'] = $u_record['nok2_work_phone'];
						$_POST['nok2_job_status'] = $u_record['nok2_job_status'];
						$_POST['nok2_occupation'] = $u_record['nok2_occupation'];
						$_POST['nok2_company'] = $u_record['nok2_company'];
						$_POST['nok2_company_address'] = $u_record['nok2_company_address'];
						$_POST['nok2_company_postal'] = $u_record['nok2_company_postal'];
						$_POST['nok2_company_block_address'] = $u_record['nok2_company_block_address'];
						$_POST['nok2_company_unit_address'] = $u_record['nok2_company_unit_address'];

						$result =explode("-", $u_record['nok2_company_unit_address']);
			            
			            $_POST['nok2_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok2_company_unit_address_2'] = $result[1];

												
						$_POST['statement_receipt_sent_to'] = $u_record['statement_receipt_sent_to'];						
						$_POST['company_address'] = $u_record['company_address'];
						$_POST['customer_due1'] = $u_record['customer_due1'];
						$_POST['customer_due2'] = $u_record['customer_due2'];
						$_POST['customer_due3'] = $u_record['customer_due3'];
						$_POST['customer_due4'] = $u_record['customer_due4'];
						$_POST['dependants'] = $u_record['dependants'];

						$_POST['hid_residential_status'] = $_POST['residential_status'];

						if (strpos($_POST['hid_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_residential_status']);

						    $_POST['residential_status_other'] = ltrim($result[1]," ");
						    $_POST['residential_status'] = "Other_Selected";
						}

						$_POST['hid_nok_residential_status'] = $_POST['nok_residential_status'];

						if (strpos($_POST['nok_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok_residential_status']);

							$_POST['nok_residential_status_other'] = ltrim($result[1]," ");
						    $_POST['nok_residential_status'] = "Nok_Other_Selected";
						}

						$_POST['hid_nok2_residential_status'] = $_POST['nok2_residential_status'];

						if (strpos($_POST['nok2_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok2_residential_status']);

						    $_POST['nok2_residential_status_other'] = ltrim($result[1]," ");
						    $_POST['nok2_residential_status'] = "Nok2_Other";
						}

						$_POST['hid_nok2_relation'] = $_POST['nok2_relation'];

						if (strpos($_POST['nok2_relation'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok2_relation']);

							$_POST['nok2_other_reason_1'] = ltrim($result[1]," ");
						    $_POST['nok2_relation'] = "Nok2_Relation_Other";
						}

						$fi_val = $u_record['financial_information'];

			        }

			    }

			    $fi_val =unserialize($fi_valule);
			    $_POST['fi_loandate'] = $fi_val['loandate'];
			    $_POST['fi_moneylender'] = $fi_val['moneylender'];
			    $_POST['fi_loanamount'] = $fi_val['loanamount'];
			    $_POST['fi_outloan'] = $fi_val['outstanding_loan'];


			  

		}

		die($this->load->view("apc_online_application", $data, true));
	}



	function index_a1($id='')
	{
		$count = 0;
		
		if (isset($_REQUEST['borrower_id'])) {
			$borrower_id = $_REQUEST['borrower_id'];
		} else {
			$borrower_id = '';
		}
		

		
		if(P('submit') == "Send Application Now")
		{
						
			/*if(!P('amount')){
				$count++;
				flash_message("error", "Loan amount required");
			}*/

			if (P('nok_email')) {
				if (!filter_var(P('nok_email'), FILTER_VALIDATE_EMAIL)) {
					$count++;
					flash_message("error", "Invalid Nok Email");
				}
			} 

			if (P('nok2_email')) {
				if (!filter_var(P('nok2_email'), FILTER_VALIDATE_EMAIL)) {
					$count++;
					flash_message("error", "Invalid Nok2 Email");
				}
			} 


			if (!filter_var(P('email'), FILTER_VALIDATE_EMAIL)) {
				$count++;
				flash_message("error", "Invalid Email");
			}

			
			if(!P('purpose')){
				$count++;
				flash_message("error", "Purpose Of Loan required");
			}

			if(!P('bankrupt')){
				$count++;
				flash_message("error", "Any Bankruptcy required");
			}

			if(!P('crime')){
				$count++;
				flash_message("error", "Have you ever been convicted of a crime before? required");
			}

			//print_r($_POST);
			//exit;

			if(!P('name')){
				$count++;
				flash_message("error", "Name (as in NRIC) required");
			}

			if(!P('uid')){
				$count++;
				flash_message("error", "NRIC / FIN No. required");
			}

			if(!P('country_id')){
				$count++;
				flash_message("error", "Nationality required");
			}

			if(!P('dob')){
				$count++;
				flash_message("error", " Date of Birth required");
			}
			

		 	if(!P('block_address'))
		 	{
				$count++;
				flash_message("error", "Residential Address required");
			}

			if(!P('residential_status'))
		 	{
				$count++;
				flash_message("error", "Residential Status required");
			}
			

			if(!P('residential_type'))
		 	{
				$count++;
				flash_message("error", "Residential Type required");
			}
			
			if(!P('marital_status'))
		 	{
				$count++;
				flash_message("error", "Marital Status required");
			}

			if(!P('education_level'))
		 	{
				$count++;
				flash_message("error", "Highest Education level required");
			}

			if(!P('sms_phone'))
		 	{
				$count++;
				flash_message("error", "Applicant Mobile No required");
			}

			if(!P('next_of_kin'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars required");
			}

			if(!P('nok_name'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Name (as in NRIC ) required");
			}

			
			
			if(!P('nok_block_address'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Residential Address required");
			}

			
			if(!P('nok_relation'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Relationship with Applicant required");
			}

			
			if(!P('nok_sms_phone'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Mobile No required");
			}

			
			if(!P('statement_receipt_sent_to') && !P('statement_receipt_sent_to2') && !P('statement_receipt_sent_to3') )
		 	{
				$count++;
				flash_message("error", "Half Yearly Statement and Repayment Receipt  - to be sent via required");
			}

			if(!P('job_status'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Job Status required");
			}    
			
			if(!P('occupation'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Occupation required");
			} 
			
			if(!P('company'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Company required");
			}

			if(!P('doj'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Date of Joining required");
			}

			/*if(!P('company_address'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Company Address required");
			}*/	
			
			if(!P('direct_superior'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Immdediate Superior Name required");
			}

			if(!P('employee_phone'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Office Contact Number required");
			}

			if (!isset($_REQUEST['borrower_id'])) {

			if(!P('customer_source'))
		 	{
				$count++;
				flash_message("error", "Customer Source required");
			}

			}


			if(!P('customer_due1'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 1 required");
			}

			if(!P('customer_due2'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 2  required");
			}

			if(!P('customer_due3'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 3 required");
			}

			if(!P('customer_due4'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 4 required");
			}

			

			if(!P('question'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - I am still under employment and did .. required");
			}
	
			if ( !P('pay_day') ) {
				$count++;
				flash_message("error", "Payday's on required");
			}

			/*if(!P('outstanding_credit'))
		 	{
				$count++;
				flash_message("error", "Any Outstanding credit card required");
			}*/
			
			if(!P('outstanding_loan'))
		 	{
				$count++;
				flash_message("error", "Outstanding loan required");
			}

			if(P('outstanding_loan') == 'Yes')
		 	{
		 		//print_r("here");
		 		/*if (!$_POST['paymode1']) {
		 			$count++;
					flash_message("error", "Outstanding loan from money lender required");
		 		}*/
				
			}

			$_POST['bonus_on'] = serialize($_POST['bonus_on']);
			$_POST['pay_day'] = serialize($_POST['pay_day']);
			
			//int_r($_POST['bonus_on']);
			//it;

			
			if ($count > 0) {
				die($this->load->view("a1_online_application", $data, true));
			}
			

			if (!empty($_POST['residential_status_other']) && $_POST['residential_status'] == 'Other') {
				$_POST['residential_status'] = "OTHER - " .$_POST['residential_status_other'];
			}

			if (!empty($_POST['nok_residential_status_other']) && $_POST['nok_residential_status'] == 'Other') {
				$_POST['nok_residential_status'] = "OTHER - " .$_POST['nok_residential_status_other'];
			}

			if (!empty($_POST['nok2_residential_status_other']) && $_POST['nok2_residential_status'] == 'Other') {
				$_POST['nok2_residential_status'] = "OTHER - " .$_POST['nok2_residential_status_other'];
			}

			if (!empty($_POST['nok2_other_reason_1']) && $_POST['nok2_relation'] == 'Other') {
				$_POST['nok2_relation'] = "OTHER - " .$_POST['nok2_other_reason_1'];

			}

			if (!empty($_POST['unit_address_1']) && !empty($_POST['unit_address_2']) ) {
				$_POST['unit_address'] =  "#". $_POST ['unit_address_1'] . "-" .$_POST['unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Unit Address is required");
			}

			if (!empty($_POST['company_unit_address_1']) && !empty($_POST['company_unit_address_2']) ) {
				$_POST['company_unit_address'] =  "#". $_POST['company_unit_address_1'] . "-" . $_POST['company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Company Unit Address is required");
			}

			if (!empty($_POST['nok_unit_address_1']) && !empty($_POST['nok_unit_address_2']) ) {
				$_POST['nok_unit_address'] =  "#". $_POST['nok_unit_address_1'] . "-" .$_POST['nok_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok Unit Address is required");
			}

			if (!empty($_POST['nok_company_unit_address_1']) && !empty($_POST['nok_company_unit_address_2'])) {
				$_POST['nok_company_unit_address'] =  "#". $_POST['nok_company_unit_address_1'] . "-" . $_POST['nok_company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok Company Unit Address is required");
			}


			if (!empty($_POST['nok2_unit_address_1']) && !empty($_POST['nok2_unit_address_2'])) {
				$_POST['nok2_unit_address'] =  "#". $_POST['nok2_unit_address_1'] . "-" . $_POST['nok2_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok2 Unit Address is required");
			}

			if (!empty($_POST['nok2_company_unit_address_1']) && !empty($_POST['nok2_company_unit_address_2'])) {
				$_POST['nok2_company_unit_address'] =  "#". $_POST['nok2_company_unit_address_1'] . "-" . $_POST['nok2_company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok2 Company Unit Address is required");
			}


			

			

			
			//print_r($_POST['dependants']);
			//exit;
			/*
			bonus 1 - Yes
			      2 - No
			 */
			
			//$_POST['date'] = date();
			
			$status = 0; // 0 - Pending by default

			if(!count($_SESSION['app_messages']['error']))
			{

				/*if (P('nok_relation') == 'Other') {
					$_POST['nok_relation'] = $_POST['other_reason_1'];
				}
				if (P('nok_relation_2') == 'Other') {
					$_POST['nok_relation_2'] = $_POST['other_reason_2'];
				}*/
				if (P('edit_id')) {

				$insert_fields = array(
					'id',
					'name',
					'uid',
					'country_id',
					'dob',
					'pincode',
					'block_address',
					'unit_address',
					'residential_status',
					'residential_type',
					'marital_status',
					'education_level',
					'sms_phone',
					'home_phone',
					'work_phone',
					'email',
					'job_status',
					'occupation',
					'doj',
					'company',
					'company_postal',
					'company_block_address',
					'company_unit_address',
					'pay_day',
					'other_incoming_funds',
					'direct_superior',
					'employee_phone',
					'question',
					'amount',
					'loan_duration',
					'purpose',
					'purpose_others',
					'bankrupt',
					'bankrupt_details',
					'crime',
					'crime_details',
					'outstanding_loan',
					'next_of_kin',
					'nok_name',
					'nok_uid',
					'country_id_2',
					'nok_dob',
					'nok_marital_status',
					'nok_postal',
					'nok_block_address',
					'nok_unit_address',
					'nok_residential_status',
					'nok_residential_type',
					'nok_relation',
					'nok_email',
					'nok_sms_phone',
					'nok_home_phone',
					'nok_work_phone',
					'nok_job_status',
					'nok_occupation',
					'nok_company',
					'nok_company_address',
					'nok_company_postal',
					'nok_company_block_address',
					'nok_company_unit_address',
					'nok2_name',
					'nok2_uid',
					'country_id_3',
					'nok2_dob',
					'nok2_marital_status',
					'nok2_postal',
					'nok2_block_address',
					'nok2_unit_address',
					'nok2_residential_status',
					'nok2_residential_type',
					'nok2_relation',
					'nok2_email',
					'nok2_sms_phone',
					'nok2_home_phone',
					'nok2_work_phone',
					'nok2_job_status',
					'nok2_occupation',
					'nok2_company',
					'nok2_company_address',
					'nok2_company_postal',
					'nok2_company_block_address',
					'nok2_company_unit_address',
					'statement_receipt_sent_to',
					'statement_receipt_sent_to2',
					'statement_receipt_sent_to3',	
					'company_address',		
					'customer_due1',
					'customer_due2',
					'customer_due3',
					'customer_due4',
					'dependants',
					'other_reason_1'
					);

			    } else {
			    	$insert_fields = array(
						'name',
						'uid',
						'country_id',
						'dob',
						'pincode',
						'block_address',
						'unit_address',
						'residential_status',
						'residential_type',
						'marital_status',
						'education_level',
						'sms_phone',
						'home_phone',
						'work_phone',
						'email',
						'job_status',
						'occupation',
						'doj',
						'company',
						'company_postal',
						'company_block_address',
						'company_unit_address',
						'pay_day',
						'other_incoming_funds',
						'direct_superior',
						'employee_phone',
						'question',
						'amount',
						'loan_duration',
						'purpose',
						'purpose_others',
						'bankrupt',
						'bankrupt_details',
						'crime',
						'crime_details',
						'outstanding_loan',
						'next_of_kin',
						'nok_name',
						'nok_uid',
						'country_id_2',
						'nok_dob',
						'nok_marital_status',
						'nok_postal',
						'nok_block_address',
						'nok_unit_address',
						'nok_residential_status',
						'nok_residential_type',
						'nok_relation',
						'nok_email',
						'nok_sms_phone',
						'nok_home_phone',
						'nok_work_phone',
						'nok_job_status',
						'nok_occupation',
						'nok_company',
						'nok_company_address',
						'nok_company_postal',
						'nok_company_block_address',
						'nok_company_unit_address',
						'nok2_name',
						'nok2_uid',
						'country_id_3',
						'nok2_dob',
						'nok2_marital_status',
						'nok2_postal',
						'nok2_block_address',
						'nok2_unit_address',
						'nok2_residential_status',
						'nok2_residential_type',
						'nok2_relation',
						'nok2_email',
						'nok2_sms_phone',
						'nok2_home_phone',
						'nok2_work_phone',
						'nok2_job_status',
						'nok2_occupation',
						'nok2_company',
						'nok2_company_address',
						'nok2_company_postal',
						'nok2_company_block_address',
						'nok2_company_unit_address',
												
						'statement_receipt_sent_to',
						'statement_receipt_sent_to2',
						'statement_receipt_sent_to3',
												
						'company_address',
						
						'customer_due1',
						'customer_due2',
						'customer_due3',
						'customer_due4',
						'dependants',
						'other_reason_1'
												
					);
			    }
				#Insert values for borrowers
				$update_values = array();
		
				foreach($insert_fields as $f)
				{
					if($f == 'dob'){
						$v = $insert_values[] = $this->db->mres(iso_date(P('dob'), get_option('date_input_format' , '%d/%m/%Y')));
					} else if ($f == 'nok_dob') {
						$v = $insert_values[] = $this->db->mres(iso_date(P('nok_dob'), get_option('date_input_format' , '%d/%m/%Y')));
					} else if ($f == 'nok2_dob') {
						$v = $insert_values[] = $this->db->mres(iso_date(P('nok2_dob'), get_option('date_input_format' , '%d/%m/%Y')));
					}
					else{
						 $v = $insert_values[] = $this->db->mres(P($f));

					}
			
					
					$update_values[] = $f." = '$v'";
				}
			
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);
				
				
				$sql = "INSERT INTO borrowers_a1_credit($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
			
				//flash_message("info", $sql);
				$sql_temp = "set sql_mode = '';";
				$result = $this->db->query($sql_temp);
			
				if($this->db->query($sql) === TRUE){
					$borrower_id = $this->db->get_first("SELECT id FROM borrowers_a1_credit WHERE uid = '".$this->db->mres(P('uid'))."'");
					
					
				}

				else
					die("Could not create borrower entry - ".$this->db->error_message());

				$today = date("Y-m-d H:i:s");

				$date = $this->db->mres(iso_date(P('date'), get_option('date_input_format' , '%d/%m/%Y')));

				
				//$date = $this->db->mres(iso_date($today, get_option('date_input_format' , '%d/%m/%Y')));
				
				$fi_paymode = array($_POST['paymode1'],
					$_POST['paymode2'],
					$_POST['paymode3'],
					$_POST['paymode4'],
					$_POST['paymode5'],
					$_POST['paymode6'],
					$_POST['paymode7'],
					$_POST['paymode8']);
				$fi = $this->db->mres(serialize(array('loandate' => $_POST['fi_loandate'], 'moneylender' => $_POST['fi_moneylender'], 'loanamount' => $_POST['fi_loanamount']
					,
					'paymode' => $_POST['fi_paymode'],'outstanding_loan' => $_POST['fi_outloan'])));
				
				$customer_source = $_POST['customer_source'];


				$application_created_date = $today;
				if (P('edit_id')) {
					$online_application_data = array(
					//'id' => P('edit_id'),
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'agent_id' => P('agent_id'),
				    'amount' => P('amount'),
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'status' => $status,
					
					'updated_at' => $application_created_date,
					
					);

					if($this->db->update_record("online_applications_a1_credit", 
						$online_application_data,'id='.P('edit_id')))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/online_applications_a1_credit?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (Edit) - ".$this->db->error_message());
					}
					
				} else {
					
					$online_application_data = array(
					
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'surety_id' => $surety_id,
					'agent_id' => P('agent_id'),
					'amount' => P('amount'), 
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'status' => $status,
					
					'created_at' => $application_created_date,
					
					
					);

					if($this->db->insert("online_applications_a1_credit", $online_application_data,true))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/online_applications_a1_credit?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (New) - ".$this->db->error_message());
					}
				}

			}
		}

		if ($borrower_id != '') {
			 $rs1 = $this->db->query("SELECT * FROM borrowers_a1_credit WHERE id = '$borrower_id'");
			   
			 if(mysqli_num_rows($rs1) == 0) {
			 	 $rs1 = $this->db->query("SELECT * FROM borrowers WHERE id = '$borrower_id'");
			 }   

			        if(mysqli_num_rows($rs1) == 1) {

			            $u_record = mysqli_fetch_array($rs1);
			            $sql = "SELECT name FROM borrowers WHERE uid = '". $u_record['uid'] ."'";
			            $borrower_name = $this->db->get_first($sql);
			            $remove[] = "'";
			            $uid = str_replace( $remove, "", $u_record['uid'] );
			            $amount_val = $u_record['amount'];
			           
			            $_POST['annual_income'] =  $u_record['annual_income'];
			            $_POST['direct_superior'] = $u_record['direct_superior'];
			            $_POST['position_occupation'] =  $u_record['position_occupation'];
			            $_POST['pay_day'] =  unserialize($u_record['pay_day']);
			            $_POST['bonus'] =  $u_record['bonus'];
			            $_POST['bonus_on'] =  unserialize($u_record['bonus_on']);
			            $_POST['employee_phone'] = $u_record['employee_phone'];
			            $_POST['monthly_income'] =  $u_record['monthly_income'];
			            $_POST['nok_name'] = $u_record['nok_name'];
			            $nok_relationship_1 = $u_record['nok_relation'];
			            $_POST['nok_contact'] = $u_record['nok_contact'];
			            $_POST['nok_name_2'] = $u_record['nok_name_2'];
			            $nok_relationship_2 = $u_record['nok_relation_2'];
			            $_POST['nok_contact_2'] = $u_record['nok_contact_2'];
			            $_POST['no_of_children'] = $u_record['no_of_children'];
			            $marital_status = $u_record['marital_status'];
			            $residential_type = $u_record['residential_type'];
			            $residential_status = $u_record['residential_status'];
			            $_POST['block_address'] = $u_record['block_address'];
			            $_POST['street_address'] = $u_record['street_address'];
			            $_POST['unit_address'] = $u_record['unit_address'];
			            $_POST['postal'] = $u_record['postal'];
			            $_POST['phone_no_1'] = $u_record['phone_no_1'];
			            $_POST['phone_no_1_type'] = $u_record['phone_no_1_type'];
			            $_POST['phone_no_2'] = $u_record['phone_no_2'];
			            $_POST['phone_no_2_type'] =$u_record['phone_no_2_type'];
			            $purpose = $u_record['purpose'];
			            $_POST['employee_year'] = $u_record['employee_year'];
			            $_POST['employee_month'] =$u_record['employee_month'];
			            $_POST['outstanding_credit'] = $u_record['outstanding_credit'];
			            $_POST['total_repayment_amount'] =$u_record['total_repayment_amount'];
			            $_POST['other_reason_1'] = $u_record['other_reason_1'];
			            $_POST['other_reason_2'] =$u_record['other_reason_2'];
			            $_POST['outstanding_loan'] =$u_record['outstanding_loan'];

			            $result =explode("-", $u_record['unit_address']);
			             $_POST['unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['unit_address_2'] = $result[1];

						$result =explode("-", $u_record['company_unit_address']);
			            
			            $_POST['company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['company_unit_address_2'] = $result[1];


		             	$_POST['name'] = $u_record['name'];
						$_POST['uid'] = $u_record['uid'];
						$_POST['country_id'] = $u_record['country_id'];
						$_POST['dob'] = $u_record['dob'];
						$_POST['pincode'] = $u_record['pincode'];
						$_POST['block_address'] = $u_record['block_address'];
						$_POST['unit_address'] = $u_record['unit_address'];
						$_POST['residential_status'] = $u_record['residential_status'];
						$_POST['residential_type'] = $u_record['residential_type'];
						$_POST['marital_status'] = $u_record['marital_status'];
						$_POST['education_level'] = $u_record['education_level'];
						$_POST['sms_phone'] = $u_record['sms_phone'];
						$_POST['home_phone'] = $u_record['home_phone'];
						$_POST['work_phone'] = $u_record['work_phone'];
						$_POST['email'] = $u_record['email'];
						$_POST['job_status'] = $u_record['job_status'];
						$_POST['occupation'] = $u_record['occupation'];
						$_POST['doj'] = $u_record['doj'];
						$_POST['company'] = $u_record['company'];
						$_POST['company_postal'] = $u_record['company_postal'];
						$_POST['company_block_address'] = $u_record['company_block_address'];
						$_POST['company_unit_address'] = $u_record['company_unit_address'];
						$_POST['pay_day'] = $u_record['pay_day'];
						$_POST['other_incoming_funds'] = $u_record['other_incoming_funds'];
						$_POST['direct_superior'] = $u_record['direct_superior'];
						$_POST['employee_phone'] = $u_record['employee_phone'];
						$_POST['question'] = $u_record['question'];
						//$_POST['amount'] = $u_record['amount'];
						//$_POST['loan_duration'] = $u_record['loan_duration'];
						//$_POST['purpose'] = $u_record['purpose'];
						//$_POST['purpose_others'] = $u_record['purpose_others'];
						//$_POST['bankrupt'] = $u_record['bankrupt'];
						//$_POST['bankrupt_details'] = $u_record['bankrupt_details'];
						//$_POST['crime'] = $u_record['crime'];
						//$_POST['crime_details'] = $u_record['crime_details'];
						$_POST['outstanding_loan'] = $u_record['outstanding_loan'];
						$_POST['next_of_kin'] = $u_record['next_of_kin'];
						$_POST['nok_name'] = $u_record['nok_name'];
						$_POST['nok_uid'] = $u_record['nok_uid'];
						$_POST['country_id_2'] = $u_record['country_id_2'];
						$_POST['nok_dob'] = $u_record['nok_dob'];
						$_POST['nok_marital_status'] = $u_record['nok_marital_status'];
						$_POST['nok_postal'] = $u_record['nok_postal'];
						$_POST['nok_block_address'] = $u_record['nok_block_address'];
						$_POST['nok_unit_address'] = $u_record['nok_unit_address'];
						$result =explode("-", $u_record['nok_unit_address']);
			            
			            $_POST['nok_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_unit_address_2'] = $result[1];

						$_POST['nok_residential_status'] = $u_record['nok_residential_status'];
						$_POST['nok_residential_type'] = $u_record['nok_residential_type'];
						$_POST['nok_relation'] = $u_record['nok_relation'];
						$_POST['nok_email'] = $u_record['nok_email'];
						$_POST['nok_sms_phone'] = $u_record['nok_sms_phone'];
						$_POST['nok_home_phone'] = $u_record['nok_home_phone'];
						$_POST['nok_work_phone'] = $u_record['nok_work_phone'];
						$_POST['nok_job_status'] = $u_record['nok_job_status'];
						$_POST['nok_occupation'] = $u_record['nok_occupation'];
						$_POST['nok_company'] = $u_record['nok_company'];
						$_POST['nok_company_address'] = $u_record['nok_company_address'];

						$result =explode("-", $u_record['nok_company_unit_address']);
			          
			            $_POST['nok_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_company_unit_address_2'] = $result[1];

						$_POST['nok_company_postal'] = $u_record['nok_company_postal'];
						$_POST['nok_company_block_address'] = $u_record['nok_company_block_address'];
						$_POST['nok_company_unit_address'] = $u_record['nok_company_unit_address'];
						$_POST['nok2_name'] = $u_record['nok2_name'];
						$_POST['nok2_uid'] = $u_record['nok2_uid'];
						$_POST['country_id_3'] = $u_record['country_id_3'];
						$_POST['nok2_dob'] = $u_record['nok2_dob'];
						$_POST['nok2_marital_status'] = $u_record['nok2_marital_status'];
						$_POST['nok2_postal'] = $u_record['nok2_postal'];
						$_POST['nok2_block_address'] = $u_record['nok2_block_address'];
						$_POST['nok2_unit_address'] = $u_record['nok2_unit_address'];
						$_POST['nok2_residential_status'] = $u_record['nok2_residential_status'];
						$_POST['nok2_residential_type'] = $u_record['nok2_residential_type'];
						$_POST['nok2_relation'] = $u_record['nok2_relation'];
						$_POST['nok2_email'] = $u_record['nok2_email'];
						$_POST['nok2_sms_phone'] = $u_record['nok2_sms_phone'];
						$_POST['nok2_home_phone'] = $u_record['nok2_home_phone'];
						$_POST['nok2_work_phone'] = $u_record['nok2_work_phone'];
						$_POST['nok2_job_status'] = $u_record['nok2_job_status'];
						$_POST['nok2_occupation'] = $u_record['nok2_occupation'];
						$_POST['nok2_company'] = $u_record['nok2_company'];
						$_POST['nok2_company_address'] = $u_record['nok2_company_address'];
						$_POST['nok2_company_postal'] = $u_record['nok2_company_postal'];
						$_POST['nok2_company_block_address'] = $u_record['nok2_company_block_address'];
						$_POST['nok2_company_unit_address'] = $u_record['nok2_company_unit_address'];
												
						$_POST['statement_receipt_sent_to'] = $u_record['statement_receipt_sent_to'];						
						$_POST['company_address'] = $u_record['company_address'];
						$_POST['customer_due1'] = $u_record['customer_due1'];
						$_POST['customer_due2'] = $u_record['customer_due2'];
						$_POST['customer_due3'] = $u_record['customer_due3'];
						$_POST['customer_due4'] = $u_record['customer_due4'];
						$_POST['dependants'] = $u_record['dependants'];
						

						//$fi_val = $u_record['financial_information'];

			        }
		}

		if(!empty($id)) {
    
			    $edit_id_val = $id;
			    $_POST['edit_id_val'] = $id;

			    $sql = "SELECT * FROM online_applications_a1_credit WHERE id = $edit_id_val";

			    $rs = $this->db->query($sql);
			    
			    if(mysqli_num_rows($rs) == 1) {
			    	
			        $u_record = mysqli_fetch_array($rs);
			        $date=date_create($u_record['date']);
			        $_POST['date_val']= date_format($date,"d-m-Y");
			        $borrower_id = $u_record['borrower_id'];
		         	$_POST['borrower_id'] = $borrower_id;
		         	$_POST['customer_source'] = $u_record['customer_source'];

			        $fi_valule =  stripcslashes($u_record['financial_information'] );     
			        $rs1 = $this->db->query("SELECT * FROM borrowers_a1_credit WHERE id = '$borrower_id'");
			      
			        if(mysqli_num_rows($rs1) == 1) {

			            $u_record = mysqli_fetch_array($rs1);
			            $sql = "SELECT name FROM borrowers WHERE uid = '". $u_record['uid'] ."'";
			            $borrower_name = $this->db->get_first($sql);
			            $remove[] = "'";
			            $uid = str_replace( $remove, "", $u_record['uid'] );
			            $amount_val = $u_record['amount'];
			           
			            $_POST['annual_income'] =  $u_record['annual_income'];
			            $_POST['direct_superior'] = $u_record['direct_superior'];
			            $_POST['position_occupation'] =  $u_record['position_occupation'];
			            $_POST['pay_day'] =  unserialize($u_record['pay_day']);
			            $_POST['bonus'] =  $u_record['bonus'];
			            $_POST['bonus_on'] =  unserialize($u_record['bonus_on']);
			            $_POST['employee_phone'] = $u_record['employee_phone'];
			            $_POST['monthly_income'] =  $u_record['monthly_income'];
			            $_POST['nok_name'] = $u_record['nok_name'];
			            $nok_relationship_1 = $u_record['nok_relation'];
			            $_POST['nok_contact'] = $u_record['nok_contact'];
			            $_POST['nok_name_2'] = $u_record['nok_name_2'];
			            $nok_relationship_2 = $u_record['nok_relation_2'];
			            $_POST['nok_contact_2'] = $u_record['nok_contact_2'];
			            $_POST['no_of_children'] = $u_record['no_of_children'];
			            $marital_status = $u_record['marital_status'];
			            $residential_type = $u_record['residential_type'];
			            $residential_status = $u_record['residential_status'];
			            $_POST['block_address'] = $u_record['block_address'];
			            $_POST['street_address'] = $u_record['street_address'];
			            
			            $result =explode("-", $u_record['unit_address']);
			            
			            $_POST['unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['unit_address_2'] = $result[1];


			            $_POST['postal'] = $u_record['postal'];
			            $_POST['phone_no_1'] = $u_record['phone_no_1'];
			            $_POST['phone_no_1_type'] = $u_record['phone_no_1_type'];
			            $_POST['phone_no_2'] = $u_record['phone_no_2'];
			            $_POST['phone_no_2_type'] =$u_record['phone_no_2_type'];
			            $purpose = $u_record['purpose'];
			            $_POST['employee_year'] = $u_record['employee_year'];
			            $_POST['employee_month'] =$u_record['employee_month'];
			            $_POST['outstanding_credit'] = $u_record['outstanding_credit'];
			            $_POST['total_repayment_amount'] =$u_record['total_repayment_amount'];
			            $_POST['other_reason_1'] = $u_record['other_reason_1'];
			            $_POST['other_reason_2'] =$u_record['other_reason_2'];
			            $_POST['outstanding_loan'] =$u_record['outstanding_loan'];

		             	$_POST['name'] = $u_record['name'];
						$_POST['uid'] = $u_record['uid'];
						$_POST['country_id'] = $u_record['country_id'];
						//$_POST['dob'] = $u_record['dob'];
						$date=date_create($u_record['dob']);
			        $_POST['dob']= date_format($date,"d-m-Y");
						$_POST['pincode'] = $u_record['pincode'];
						$_POST['block_address'] = $u_record['block_address'];
						$_POST['unit_address'] = $u_record['unit_address'];
						$_POST['residential_status'] = $u_record['residential_status'];
						$_POST['residential_type'] = $u_record['residential_type'];
						$_POST['marital_status'] = $u_record['marital_status'];
						$_POST['education_level'] = $u_record['education_level'];
						$_POST['sms_phone'] = $u_record['sms_phone'];
						$_POST['home_phone'] = $u_record['home_phone'];
						$_POST['work_phone'] = $u_record['work_phone'];
						$_POST['email'] = $u_record['email'];
						$_POST['job_status'] = $u_record['job_status'];
						$_POST['occupation'] = $u_record['occupation'];
						$_POST['doj'] = $u_record['doj'];
						$_POST['company'] = $u_record['company'];
						$_POST['company_postal'] = $u_record['company_postal'];
						$_POST['company_block_address'] = $u_record['company_block_address'];
						$_POST['company_unit_address'] = $u_record['company_unit_address'];

						$result =explode("-", $u_record['company_unit_address']);
			            
			            $_POST['company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['company_unit_address_2'] = $result[1];

						$_POST['pay_day'] = $u_record['pay_day'];
						$_POST['other_incoming_funds'] = $u_record['other_incoming_funds'];
						$_POST['direct_superior'] = $u_record['direct_superior'];
						$_POST['employee_phone'] = $u_record['employee_phone'];
						$_POST['question'] = $u_record['question'];
						$_POST['amount'] = $u_record['amount'];
						$_POST['loan_duration'] = $u_record['loan_duration'];
						$_POST['purpose'] = $u_record['purpose'];
						$_POST['purpose_others'] = $u_record['purpose_others'];
						$_POST['bankrupt'] = $u_record['bankrupt'];
						$_POST['bankrupt_details'] = $u_record['bankrupt_details'];
						$_POST['crime'] = $u_record['crime'];
						$_POST['crime_details'] = $u_record['crime_details'];
						$_POST['outstanding_loan'] = $u_record['outstanding_loan'];
						$_POST['next_of_kin'] = $u_record['next_of_kin'];
						$_POST['nok_name'] = $u_record['nok_name'];
						$_POST['nok_uid'] = $u_record['nok_uid'];
						$_POST['country_id_2'] = $u_record['country_id_2'];

						$date=date_create($u_record['nok_dob']);
			        $_POST['nok_dob']= date_format($date,"d-m-Y");
						//$_POST['nok_dob'] = $u_record['nok_dob'];
						$_POST['nok_marital_status'] = $u_record['nok_marital_status'];
						$_POST['nok_postal'] = $u_record['nok_postal'];
						$_POST['nok_block_address'] = $u_record['nok_block_address'];
						$_POST['nok_unit_address'] = $u_record['nok_unit_address'];

						$result =explode("-", $u_record['nok_unit_address']);
			            
			            $_POST['nok_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_unit_address_2'] = $result[1];

						$_POST['nok_residential_status'] = $u_record['nok_residential_status'];
						$_POST['nok_residential_type'] = $u_record['nok_residential_type'];
						$_POST['nok_relation'] = $u_record['nok_relation'];
						$_POST['nok_email'] = $u_record['nok_email'];
						$_POST['nok_sms_phone'] = $u_record['nok_sms_phone'];
						$_POST['nok_home_phone'] = $u_record['nok_home_phone'];
						$_POST['nok_work_phone'] = $u_record['nok_work_phone'];
						$_POST['nok_job_status'] = $u_record['nok_job_status'];
						$_POST['nok_occupation'] = $u_record['nok_occupation'];
						$_POST['nok_company'] = $u_record['nok_company'];
						$_POST['nok_company_address'] = $u_record['nok_company_address'];
						$_POST['nok_company_postal'] = $u_record['nok_company_postal'];
						$_POST['nok_company_block_address'] = $u_record['nok_company_block_address'];
						$_POST['nok_company_unit_address'] = $u_record['nok_company_unit_address'];

						$result =explode("-", $u_record['nok_company_unit_address']);
			            
			            $_POST['nok_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_company_unit_address_2'] = $result[1];

						$_POST['nok2_name'] = $u_record['nok2_name'];
						$_POST['nok2_uid'] = $u_record['nok2_uid'];
						$_POST['country_id_3'] = $u_record['country_id_3'];
						//$_POST['nok2_dob'] = $u_record['nok2_dob'];

						$date=date_create($u_record['nok2_dob']);
			        $_POST['nok2_dob']= date_format($date,"d-m-Y");
					

						$_POST['nok2_marital_status'] = $u_record['nok2_marital_status'];
						$_POST['nok2_postal'] = $u_record['nok2_postal'];
						$_POST['nok2_block_address'] = $u_record['nok2_block_address'];
						$_POST['nok2_unit_address'] = $u_record['nok2_unit_address'];

						$result =explode("-", $u_record['nok2_unit_address']);
			            
			            $_POST['nok2_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok2_unit_address_2'] = $result[1];

						$_POST['nok2_residential_status'] = $u_record['nok2_residential_status'];
						$_POST['nok2_residential_type'] = $u_record['nok2_residential_type'];
						$_POST['nok2_relation'] = $u_record['nok2_relation'];
						$_POST['nok2_email'] = $u_record['nok2_email'];
						$_POST['nok2_sms_phone'] = $u_record['nok2_sms_phone'];
						$_POST['nok2_home_phone'] = $u_record['nok2_home_phone'];
						$_POST['nok2_work_phone'] = $u_record['nok2_work_phone'];
						$_POST['nok2_job_status'] = $u_record['nok2_job_status'];
						$_POST['nok2_occupation'] = $u_record['nok2_occupation'];
						$_POST['nok2_company'] = $u_record['nok2_company'];
						$_POST['nok2_company_address'] = $u_record['nok2_company_address'];
						$_POST['nok2_company_postal'] = $u_record['nok2_company_postal'];
						$_POST['nok2_company_block_address'] = $u_record['nok2_company_block_address'];
						$_POST['nok2_company_unit_address'] = $u_record['nok2_company_unit_address'];

						$result =explode("-", $u_record['nok2_company_unit_address']);
			            
			            $_POST['nok2_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok2_company_unit_address_2'] = $result[1];

												
						$_POST['statement_receipt_sent_to'] = $u_record['statement_receipt_sent_to'];						
						$_POST['company_address'] = $u_record['company_address'];
						$_POST['customer_due1'] = $u_record['customer_due1'];
						$_POST['customer_due2'] = $u_record['customer_due2'];
						$_POST['customer_due3'] = $u_record['customer_due3'];
						$_POST['customer_due4'] = $u_record['customer_due4'];
						$_POST['dependants'] = $u_record['dependants'];

						$_POST['hid_residential_status'] = $_POST['residential_status'];

						if (strpos($_POST['hid_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_residential_status']);

						    $_POST['residential_status_other'] = ltrim($result[1]," ");
						    $_POST['residential_status'] = "Other_Selected";
						}

						$_POST['hid_nok_residential_status'] = $_POST['nok_residential_status'];

						if (strpos($_POST['nok_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok_residential_status']);

							$_POST['nok_residential_status_other'] = ltrim($result[1]," ");
						    $_POST['nok_residential_status'] = "Nok_Other_Selected";
						}

						$_POST['hid_nok2_residential_status'] = $_POST['nok2_residential_status'];

						if (strpos($_POST['nok2_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok2_residential_status']);

						    $_POST['nok2_residential_status_other'] = ltrim($result[1]," ");
						    $_POST['nok2_residential_status'] = "Nok2_Other";
						}

						$_POST['hid_nok2_relation'] = $_POST['nok2_relation'];

						if (strpos($_POST['nok2_relation'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok2_relation']);

							$_POST['nok2_other_reason_1'] = ltrim($result[1]," ");
						    $_POST['nok2_relation'] = "Nok2_Relation_Other";
						}

						$fi_val = $u_record['financial_information'];

			        }

			    }

			    $fi_val =unserialize($fi_valule);
			    $_POST['fi_loandate'] = $fi_val['loandate'];
			    $_POST['fi_moneylender'] = $fi_val['moneylender'];
			    $_POST['fi_loanamount'] = $fi_val['loanamount'];
			    $_POST['fi_outloan'] = $fi_val['outstanding_loan'];


			  

		}

		die($this->load->view("a1_online_application", $data, true));
	}




	function index_advance_regular()
	{
		$count = 0;

		if(P('submit') == "Send Application Now")
		{

						
			$_POST['bonus_on'] = serialize($_POST['bonus_on']);
			$_POST['pay_day'] = serialize($_POST['pay_day']);
		
			
			$_POST['date'] = date();
			
			if(!count($_SESSION['app_messages']['error']))
			{

				
				if (P('edit_id')) {

				$insert_fields = array(
					'id',
					'annual_income',
					'name',
					'direct_superior',
					'position_occupation',
					'pay_day',
					'bonus',
					'bonus_on',
					'employee_phone',
					'monthly_income',
					'nok_name',
					'nok_relation',
					'nok_contact',
					'nok_name_2',
					'nok_relation_2',
					'nok_contact_2',
					'no_of_children',
					'marital_status',
					'residential_type',
					'residential_status',
					'block_address',
					'unit_address',
					'postal',
					'phone_no_1',
					'phone_no_1_type',
					'phone_no_2',
					'phone_no_2_type',
					'purpose',
					'amount',
					'employee_year',
					'employee_month',
					'uid',
					'total_repayment_amount',
					'outstanding_credit',
					'other_reason_1',
					'other_reason_2',
					'outstanding_loan',
					);

			    } else {
			    	$insert_fields = array(
					'annual_income',
					'name',
					'direct_superior',
					'position_occupation',
					'pay_day',
					'bonus',
					'bonus_on',
					'employee_phone',
					'monthly_income',
					'nok_name',
					'nok_relation',
					'nok_contact',
					'nok_name_2',
					'nok_relation_2',
					'nok_contact_2',
					'no_of_children',
					'marital_status',
					'residential_type',
					'residential_status',
					'block_address',
					'unit_address',
					'postal',
					'phone_no_1',
					'phone_no_1_type',
					'phone_no_2',
					'phone_no_2_type',
					'purpose',
					'amount',
					'employee_year',
					'employee_month',
					'uid',
					'total_repayment_amount',
					'outstanding_credit',
					'other_reason_1',
					'other_reason_2',
					'outstanding_loan',
					);
			    }
				#Insert values for borrowers
				$update_values = array();
		
				foreach($insert_fields as $f)
				{
					
					 $v = $insert_values[] = $this->db->mres(P($f));
			
					
					$update_values[] = $f." = '$v'";
				}
			
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);
				
				
				$sql = "INSERT INTO advance_cash_borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
			
				//flash_message("info", $sql);
				$sql_temp = "set sql_mode = '';";
				$result = $this->db->query($sql_temp);
			
				if($this->db->query($sql) === TRUE){
					$borrower_id = $this->db->get_first("SELECT id FROM advance_cash_borrowers WHERE uid = '".$this->db->mres(P('uid'))."'");
					
					
				}

				else
					die("Could not create borrower entry - ".$this->db->error_message());

				$today = date("Y-m-d H:i:s");;

				$date = $this->db->mres(iso_date($today, get_option('date_input_format' , '%d/%m/%Y')));
				
				$fi_paymode = array($_POST['paymode1'],
					$_POST['paymode2'],
					$_POST['paymode3'],
					$_POST['paymode4'],
					$_POST['paymode5'],
					$_POST['paymode6'],
					$_POST['paymode7'],
					$_POST['paymode8']);
				$fi = $this->db->mres(serialize(array('loandate' => $_POST['fi_loandate'], 'moneylender' => $_POST['fi_moneylender'], 'loanamount' => $_POST['fi_loanamount'],
					'paymode' => $fi_paymode,'outstanding_loan' => $_POST['fi_outloan'])));
			


				$application_created_date = $today;
				if (P('edit_id')) {
					$online_application_data = array(
					//'id' => P('edit_id'),
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'agent_id' => P('agent_id'),
				    'amount' => P('amount'),
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'updated_at' => $application_created_date,
					
					);

					if($this->db->update_record("online_applications_advance_cash", 
						$online_application_data,'id='.P('edit_id')))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/home?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (Edit) - ".$this->db->error_message());
					}
					
				} else {
					$online_application_data = array(
					
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'surety_id' => $surety_id,
					'agent_id' => P('agent_id'),
					'amount' => P('amount'), 
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'created_at' => $application_created_date,
					
					);

					if($this->db->insert("online_applications_advance_cash", $online_application_data,true))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/home?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (New) - ".$this->db->error_message());
					}
				}










			}
		}

		die($this->load->view("advance_online_application_regular", $data, true));
	}

	function index_advance()
	{

		$count = 0;

		if(P('submit') == "Send Application Now")
		{

						
			if(!P('amount')){
				$count++;
				flash_message("error", "Loan amount required");
			}

			if(!P('purpose')){
				$count++;
				flash_message("error", "Purpose Of Loan required");
			}

			if(!P('phone_no_1')){
				$count++;
				flash_message("error", "Phone Number 1 required");
			}

			if( !P('phone_no_1_type')  ){
				
			
				$count++;
				flash_message("error", "Phone Number 1 Prepaid/Postpaid required");
			}

		 	if(!P('block_address'))
		 	{
				$count++;
				flash_message("error", "Home Address required");
			}

			if(!P('residential_status'))
		 	{
				$count++;
				flash_message("error", "Residential Status required");
			}
			

			if(!P('residential_type'))
		 	{
				$count++;
				flash_message("error", "Residential Type required");
			}
			
			if(!P('marital_status'))
		 	{
				$count++;
				flash_message("error", "Marital Status required");
			}

			if(!P('nok_name'))
		 	{
				$count++;
				flash_message("error", "Next of Kin Name - 1 required");
			}
			 
			if(!P('nok_relation'))
		 	{
				$count++;
				flash_message("error", "Next of Kin Relationship - 1 required");
			}	
			
			if(!P('nok_contact'))
		 	{
				$count++;
				flash_message("error", "Next of Kin Phone Number - 1 required");
			}
			
			/*if(P('employee_year'))
		 	{
				$count++;
				flash_message("error", "Length of employment Year required");
			}

			if(!P('employee_month'))
		 	{
				$count++;
				flash_message("error", "Length of employment Month required");
			}*/
			$emp_month = 0;
			$count_year = 0;

			if (empty(P('employee_year'))) {
				if (trim(P('employee_year'))== "0") {

				}else {
					$count_year++;
					//flash_message("error", "Length of employment Year required");
				}
				
			}

			if (empty(P('employee_month'))) {
				if (trim(P('employee_month'))== "0") {

				}else if ($count_year > 0){

						$count++;
						$emp_month ++;
						flash_message("error", "Length of employment Month required");
					}

					
				
				
			}

			if (empty(P('employee_year'))) {
				if (trim(P('employee_year'))== "0") {

				}else if ($emp_month > 0) {
					$count++;
					flash_message("error", "Length of employment Year required");
				}
				
			}
			
			if(!P('monthly_income'))
		 	{
				$count++;
				flash_message("error", "Monthly Income required");
			}

			if(!P('direct_superior'))
		 	{
				$count++;
				flash_message("error", "Superior Name required");
			}

			if ( !P('bonus') ) {
				$count++;
				flash_message("error", "Bonus required");
			}

			if ( !P('pay_day') ) {
				$count++;
				flash_message("error", "Payday's on required");
			}


			if(!P('position_occupation'))
		 	{
				$count++;
				flash_message("error", "Superior Position required");
			}

			if(!P('employee_phone'))
		 	{
				$count++;
				flash_message("error", "Employee Phone Number required");
			}

			if(!P('outstanding_credit'))
		 	{
				$count++;
				flash_message("error", "Any Outstanding credit card required");
			}
			
			if(!P('outstanding_loan'))
		 	{
				$count++;
				flash_message("error", "Outstanding loan required");
			}

			if(P('outstanding_loan') == 'Yes')
		 	{
		 		//print_r("here");
		 		if (!$_POST['paymode1']) {
		 			$count++;
					flash_message("error", "Outstanding loan from money lender required");
		 		}
				
			}

			$_POST['bonus_on'] = serialize($_POST['bonus_on']);
			$_POST['pay_day'] = serialize($_POST['pay_day']);
			
			//int_r($_POST['bonus_on']);
			//it;

			
			if ($count > 0) {
				die($this->load->view("advance_online_application", $data, true));
			}
			
			/*
			bonus 1 - Yes
			      2 - No
			 */
			
			$_POST['date'] = date();
			
			if(!count($_SESSION['app_messages']['error']))
			{

				/*if (P('nok_relation') == 'Other') {
					$_POST['nok_relation'] = $_POST['other_reason_1'];
				}
				if (P('nok_relation_2') == 'Other') {
					$_POST['nok_relation_2'] = $_POST['other_reason_2'];
				}*/
				if (P('edit_id')) {

				$insert_fields = array(
					'id',
					'annual_income',
					'name',
					'direct_superior',
					'position_occupation',
					'pay_day',
					'bonus',
					'bonus_on',
					'employee_phone',
					'monthly_income',
					'nok_name',
					'nok_relation',
					'nok_contact',
					'nok_name_2',
					'nok_relation_2',
					'nok_contact_2',
					'no_of_children',
					'marital_status',
					'residential_type',
					'residential_status',
					'block_address',
					'unit_address',
					'postal',
					'phone_no_1',
					'phone_no_1_type',
					'phone_no_2',
					'phone_no_2_type',
					'purpose',
					'amount',
					'employee_year',
					'employee_month',
					'uid',
					'total_repayment_amount',
					'outstanding_credit',
					'other_reason_1',
					'other_reason_2',
					'outstanding_loan',
					);

			    } else {
			    	$insert_fields = array(
					'annual_income',
					'name',
					'direct_superior',
					'position_occupation',
					'pay_day',
					'bonus',
					'bonus_on',
					'employee_phone',
					'monthly_income',
					'nok_name',
					'nok_relation',
					'nok_contact',
					'nok_name_2',
					'nok_relation_2',
					'nok_contact_2',
					'no_of_children',
					'marital_status',
					'residential_type',
					'residential_status',
					'block_address',
					'unit_address',
					'postal',
					'phone_no_1',
					'phone_no_1_type',
					'phone_no_2',
					'phone_no_2_type',
					'purpose',
					'amount',
					'employee_year',
					'employee_month',
					'uid',
					'total_repayment_amount',
					'outstanding_credit',
					'other_reason_1',
					'other_reason_2',
					'outstanding_loan',
					);
			    }
				#Insert values for borrowers
				$update_values = array();
		
				foreach($insert_fields as $f)
				{
					
					 $v = $insert_values[] = $this->db->mres(P($f));
			
					
					$update_values[] = $f." = '$v'";
				}
			
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);
				
				
				$sql = "INSERT INTO advance_cash_borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
			
				//flash_message("info", $sql);
				$sql_temp = "set sql_mode = '';";
				$result = $this->db->query($sql_temp);
			
				if($this->db->query($sql) === TRUE){
					$borrower_id = $this->db->get_first("SELECT id FROM advance_cash_borrowers WHERE uid = '".$this->db->mres(P('uid'))."'");
					
					
				}

				else
					die("Could not create borrower entry - ".$this->db->error_message());

				$today = date("Y-m-d H:i:s");;

				$date = $this->db->mres(iso_date($today, get_option('date_input_format' , '%d/%m/%Y')));
				
				$fi_paymode = array($_POST['paymode1'],
					$_POST['paymode2'],
					$_POST['paymode3'],
					$_POST['paymode4'],
					$_POST['paymode5'],
					$_POST['paymode6'],
					$_POST['paymode7'],
					$_POST['paymode8']);
				$fi = $this->db->mres(serialize(array('loandate' => $_POST['fi_loandate'], 'moneylender' => $_POST['fi_moneylender'], 'loanamount' => $_POST['fi_loanamount'],
					'paymode' => $fi_paymode,'outstanding_loan' => $_POST['fi_outloan'])));
				// print_r($references);
				// die();

				
				
				/*$application_created_date = $today;
				if (P('edit_id')) {
					$online_application_data = array(
					'id' => P('edit_id'),
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'agent_id' => P('agent_id'),
				    'amount' => P('amount'),
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'updated_at' => $application_created_date,
					
					);
					
				} else {
					$online_application_data = array(
					
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'surety_id' => $surety_id,
					'agent_id' => P('agent_id'),
					'amount' => P('amount'), 
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'created_at' => $application_created_date,
					
					);
				}
				
				if($this->db->insert("online_applications_advance_cash", $online_application_data,true))
				{
					$message = '';
					if (P('edit_id')) {
						flash_message("success", "Online Application updated successfully.");
						$message = "Your application has been successfully updated, thank you.";
					} else {
						flash_message("success", "Online Application created successfully.");
						$message = "Your application has been successfully submitted, thank you.";
					}
					$data = 'sucess';
					session_set('message' , $message);
					redirect(site_url("oapp/home?data=".$message,$data));
				}
				else
				{
					die("Could not create Application - ".$this->db->error_message());
				}*/



				$application_created_date = $today;
				if (P('edit_id')) {
					$online_application_data = array(
					//'id' => P('edit_id'),
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'agent_id' => P('agent_id'),
				    'amount' => P('amount'),
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'updated_at' => $application_created_date,
					
					);

					if($this->db->update_record("online_applications_advance_cash", 
						$online_application_data,'id='.P('edit_id')))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/home?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (Edit) - ".$this->db->error_message());
					}
					
				} else {
					$online_application_data = array(
					
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'surety_id' => $surety_id,
					'agent_id' => P('agent_id'),
					'amount' => P('amount'), 
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'created_at' => $application_created_date,
					
					);

					if($this->db->insert("online_applications_advance_cash", $online_application_data,true))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/home?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (New) - ".$this->db->error_message());
					}
				}










			}
		}

		die($this->load->view("advance_online_application", $data, true));

	}

	function index_first_regular()
	{
		$count = 0;

		if(P('submit') == "Send Application Now")
		{

			$_POST['date'] = date();

			$_POST['bonus_on'] = serialize($_POST['bonus_on']);
			$_POST['pay_day'] = serialize($_POST['pay_day']);
		
			
			if(!count($_SESSION['app_messages']['error']))
			{

				
				if (P('edit_id')) {

				$insert_fields = array(
					'id',
					'annual_income',
					'name',
					'direct_superior',
					'position_occupation',
					'pay_day',
					'bonus',
					'bonus_on',
					'employee_phone',
					'monthly_income',
					'nok_name',
					'nok_relation',
					'nok_contact',
					'nok_name_2',
					'nok_relation_2',
					'nok_contact_2',
					'no_of_children',
					'marital_status',
					'residential_type',
					'residential_status',
					'block_address',
					'unit_address',
					'postal',
					'phone_no_1',
					'phone_no_1_type',
					'phone_no_2',
					'phone_no_2_type',
					'purpose',
					'amount',
					'employee_year',
					'employee_month',
					'uid',
					'total_repayment_amount',
					'outstanding_credit',
					'other_reason_1',
					'other_reason_2',
					'outstanding_loan',
					);

			    } else {
			    	$insert_fields = array(
					'annual_income',
					'name',
					'direct_superior',
					'position_occupation',
					'pay_day',
					'bonus',
					'bonus_on',
					'employee_phone',
					'monthly_income',
					'nok_name',
					'nok_relation',
					'nok_contact',
					'nok_name_2',
					'nok_relation_2',
					'nok_contact_2',
					'no_of_children',
					'marital_status',
					'residential_type',
					'residential_status',
					'block_address',
					'unit_address',
					'postal',
					'phone_no_1',
					'phone_no_1_type',
					'phone_no_2',
					'phone_no_2_type',
					'purpose',
					'amount',
					'employee_year',
					'employee_month',
					'uid',
					'total_repayment_amount',
					'outstanding_credit',
					'other_reason_1',
					'other_reason_2',
					'outstanding_loan',
					);
			    }
				#Insert values for borrowers
				$update_values = array();
		
				foreach($insert_fields as $f)
				{
					
				 	$v = $insert_values[] = $this->db->mres(P($f));			
					
					$update_values[] = $f." = '$v'";
				}
			
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);
				
				
				$sql = "INSERT INTO first_capital_borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
			
				//flash_message("info", $sql);
				$sql_temp = "set sql_mode = '';";
				$result = $this->db->query($sql_temp);
			
				if($this->db->query($sql) === TRUE){
					$borrower_id = $this->db->get_first("SELECT id FROM first_capital_borrowers WHERE uid = '".$this->db->mres(P('uid'))."'");
					
					
				}

				else
					die("Could not create borrower entry - ".$this->db->error_message());

				$today = date("Y-m-d H:i:s");;

				$date = $this->db->mres(iso_date($today, get_option('date_input_format' , '%d/%m/%Y')));
				
				$fi_paymode = array($_POST['paymode1'],
					$_POST['paymode2'],
					$_POST['paymode3'],
					$_POST['paymode4'],
					$_POST['paymode5'],
					$_POST['paymode6'],
					$_POST['paymode7'],
					$_POST['paymode8']);
				$fi = $this->db->mres(serialize(array('loandate' => $_POST['fi_loandate'], 'moneylender' => $_POST['fi_moneylender'], 'loanamount' => $_POST['fi_loanamount'],
					'paymode' => $fi_paymode,'outstanding_loan' => $_POST['fi_outloan'])));
			


				$application_created_date = $today;
				if (P('edit_id')) {
					$online_application_data = array(
					//'id' => P('edit_id'),
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'agent_id' => P('agent_id'),
				    'amount' => P('amount'),
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'updated_at' => $application_created_date,
					
					);

					if($this->db->update_record("online_applications_first_capital", 
						$online_application_data,'id='.P('edit_id')))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/home?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (Edit) - ".$this->db->error_message());
					}
					
				} else {
					$online_application_data = array(
					
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'surety_id' => $surety_id,
					'agent_id' => P('agent_id'),
					'amount' => P('amount'), 
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'created_at' => $application_created_date,
					
					);

					if($this->db->insert("online_applications_first_capital", $online_application_data,true))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/home_first?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (New) - ".$this->db->error_message());
					}
				}



			}
		}

		die($this->load->view("first_online_application_regular", $data, true));
	}

	function index_first_capital()
	{

		$count = 0;

		if(P('submit') == "Send Application Now")
		{

						
			if(!P('amount')){
				$count++;
				flash_message("error", "Loan amount required");
			}

			if(!P('purpose')){
				$count++;
				flash_message("error", "Purpose Of Loan required");
			}

			if(!P('phone_no_1')){
				$count++;
				flash_message("error", "Phone Number 1 required");
			}

			if( !P('phone_no_1_type')  ){
				
			
				$count++;
				flash_message("error", "Phone Number 1 Prepaid/Postpaid required");
			}

		 	if(!P('block_address'))
		 	{
				$count++;
				flash_message("error", "Home Address required");
			}

			if(!P('residential_status'))
		 	{
				$count++;
				flash_message("error", "Residential Status required");
			}
			

			if(!P('residential_type'))
		 	{
				$count++;
				flash_message("error", "Residential Type required");
			}
			
			if(!P('marital_status'))
		 	{
				$count++;
				flash_message("error", "Marital Status required");
			}

			if(!P('nok_name'))
		 	{
				$count++;
				flash_message("error", "Next of Kin Name - 1 required");
			}
			 
			if(!P('nok_relation'))
		 	{
				$count++;
				flash_message("error", "Next of Kin Relationship - 1 required");
			}	
			
			if(!P('nok_contact'))
		 	{
				$count++;
				flash_message("error", "Next of Kin Phone Number - 1 required");
			}
			
			/*if(P('employee_year'))
		 	{
				$count++;
				flash_message("error", "Length of employment Year required");
			}

			if(!P('employee_month'))
		 	{
				$count++;
				flash_message("error", "Length of employment Month required");
			}*/
			$emp_month = 0;
			$count_year = 0;

			if (empty(P('employee_year'))) {
				if (trim(P('employee_year'))== "0") {

				}else {
					$count_year++;
					//flash_message("error", "Length of employment Year required");
				}
				
			}

			if (empty(P('employee_month'))) {
				if (trim(P('employee_month'))== "0") {

				}else if ($count_year > 0){

						$count++;
						$emp_month ++;
						flash_message("error", "Length of employment Month required");
					}

					
				
				
			}

			if (empty(P('employee_year'))) {
				if (trim(P('employee_year'))== "0") {

				}else if ($emp_month > 0) {
					$count++;
					flash_message("error", "Length of employment Year required");
				}
				
			}
			
			if(!P('monthly_income'))
		 	{
				$count++;
				flash_message("error", "Monthly Income required");
			}

			if(!P('direct_superior'))
		 	{
				$count++;
				flash_message("error", "Superior Name required");
			}

			if ( !P('bonus') ) {
				$count++;
				flash_message("error", "Bonus required");
			}

			if ( !P('pay_day') ) {
				$count++;
				flash_message("error", "Payday's on required");
			}


			if(!P('position_occupation'))
		 	{
				$count++;
				flash_message("error", "Superior Position required");
			}

			if(!P('employee_phone'))
		 	{
				$count++;
				flash_message("error", "Employee Phone Number required");
			}

			if(!P('outstanding_credit'))
		 	{
				$count++;
				flash_message("error", "Any Outstanding credit card required");
			}
			
			if(!P('outstanding_loan'))
		 	{
				$count++;
				flash_message("error", "Outstanding loan required");
			}

			if(P('outstanding_loan') == 'Yes')
		 	{
		 		//print_r("here");
		 		if (!$_POST['paymode1']) {
		 			$count++;
					flash_message("error", "Outstanding loan from money lender required");
		 		}
				
			}

			$_POST['bonus_on'] = serialize($_POST['bonus_on']);
			$_POST['pay_day'] = serialize($_POST['pay_day']);
			
			//int_r($_POST['bonus_on']);
			//it;

			
			if ($count > 0) {
				die($this->load->view("first_capital_online_application", $data, true));
			}
			
			/*
			bonus 1 - Yes
			      2 - No
			 */
			
			$_POST['date'] = date();
			
			if(!count($_SESSION['app_messages']['error']))
			{

				/*if (P('nok_relation') == 'Other') {
					$_POST['nok_relation'] = $_POST['other_reason_1'];
				}
				if (P('nok_relation_2') == 'Other') {
					$_POST['nok_relation_2'] = $_POST['other_reason_2'];
				}*/
				if (P('edit_id')) {

				$insert_fields = array(
					'id',
					'annual_income',
					'name',
					'direct_superior',
					'position_occupation',
					'pay_day',
					'bonus',
					'bonus_on',
					'employee_phone',
					'monthly_income',
					'nok_name',
					'nok_relation',
					'nok_contact',
					'nok_name_2',
					'nok_relation_2',
					'nok_contact_2',
					'no_of_children',
					'marital_status',
					'residential_type',
					'residential_status',
					'block_address',
					'unit_address',
					'postal',
					'phone_no_1',
					'phone_no_1_type',
					'phone_no_2',
					'phone_no_2_type',
					'purpose',
					'amount',
					'employee_year',
					'employee_month',
					'uid',
					'total_repayment_amount',
					'outstanding_credit',
					'other_reason_1',
					'other_reason_2',
					'outstanding_loan',
					'nok_occupation',
					'nok_occupation2',
					);

			    } else {
			    	$insert_fields = array(
					'annual_income',
					'name',
					'direct_superior',
					'position_occupation',
					'pay_day',
					'bonus',
					'bonus_on',
					'employee_phone',
					'monthly_income',
					'nok_name',
					'nok_relation',
					'nok_contact',
					'nok_name_2',
					'nok_relation_2',
					'nok_contact_2',
					'no_of_children',
					'marital_status',
					'residential_type',
					'residential_status',
					'block_address',
					'unit_address',
					'postal',
					'phone_no_1',
					'phone_no_1_type',
					'phone_no_2',
					'phone_no_2_type',
					'purpose',
					'amount',
					'employee_year',
					'employee_month',
					'uid',
					'total_repayment_amount',
					'outstanding_credit',
					'other_reason_1',
					'other_reason_2',
					'outstanding_loan',
					'nok_occupation',
					'nok_occupation2',
					);
			    }
				#Insert values for borrowers
				$update_values = array();
		
				foreach($insert_fields as $f)
				{
					
					 $v = $insert_values[] = $this->db->mres(P($f));
			
					
					$update_values[] = $f." = '$v'";
				}
			
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);
				
				
				$sql = "INSERT INTO first_capital_borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
			
				//flash_message("info", $sql);
				$sql_temp = "set sql_mode = '';";
				$result = $this->db->query($sql_temp);
			
				if($this->db->query($sql) === TRUE){
					$borrower_id = $this->db->get_first("SELECT id FROM first_capital_borrowers WHERE uid = '".$this->db->mres(P('uid'))."'");
					
					
				}

				else
					die("Could not create borrower entry - ".$this->db->error_message());

				$today = date("Y-m-d H:i:s");;

				$date = $this->db->mres(iso_date($today, get_option('date_input_format' , '%d/%m/%Y')));
				
				$fi_paymode = array($_POST['paymode1'],
					$_POST['paymode2'],
					$_POST['paymode3'],
					$_POST['paymode4'],
					$_POST['paymode5'],
					$_POST['paymode6'],
					$_POST['paymode7'],
					$_POST['paymode8']);
				$fi = $this->db->mres(serialize(array('loandate' => $_POST['fi_loandate'], 'moneylender' => $_POST['fi_moneylender'], 'loanamount' => $_POST['fi_loanamount'],
					'paymode' => $fi_paymode,'outstanding_loan' => $_POST['fi_outloan'])));
				// print_r($references);
				// die();

				
				/*
				$application_created_date = $today;
				if (P('edit_id')) {
					$online_application_data = array(
					'id' => P('edit_id'),
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'agent_id' => P('agent_id'),
				    'amount' => P('amount'),
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'updated_at' => $application_created_date,
					
					);
					
				} else {
					$online_application_data = array(
					
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'surety_id' => $surety_id,
					'agent_id' => P('agent_id'),
					'amount' => P('amount'), 
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'created_at' => $application_created_date,
					
					);
				}
				
				if($this->db->insert("online_applications_first_capital", $online_application_data,true))
				{
					$message = '';
					if (P('edit_id')) {
						flash_message("success", "Online Application updated successfully.");
						$message = "Your application has been successfully updated, thank you.";
					} else {
						flash_message("success", "Online Application created successfully.");
						$message = "Your application has been successfully submitted, thank you.";
					}
					$data = 'sucess';
					session_set('message' , $message);
					redirect(site_url("oapp/home_first?data=".$message,$data));
				}
				else
				{
					die("Could not create Application - ".$this->db->error_message());
				}*/





				$application_created_date = $today;
				if (P('edit_id')) {
					$online_application_data = array(
					//'id' => P('edit_id'),
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'agent_id' => P('agent_id'),
				    'amount' => P('amount'),
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'updated_at' => $application_created_date,
					
					);

					if($this->db->update_record("online_applications_first_capital", 
						$online_application_data,'id='.P('edit_id')))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/home_first?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (Edit) - ".$this->db->error_message());
					}
					
				} else {
					$online_application_data = array(
					
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'surety_id' => $surety_id,
					'agent_id' => P('agent_id'),
					'amount' => P('amount'), 
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					
					'created_at' => $application_created_date,
					
					);

					if($this->db->insert("online_applications_first_capital", $online_application_data,true))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/home_first?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (New) - ".$this->db->error_message());
					}
				}








			}
		}

		die($this->load->view("first_capital_online_application", $data, true));

	}

	function index_advance_old()
	{

		$count = 0;
		if(P('submit') == "Send Application Now")
		{
			

			if (!P('borrower1_bonus')) {
				$_POST['borrower1_bonus'] = -1;
				
			}

			if (!P('os_credit_cards')) {
				$_POST['os_credit_cards'] = -1;
				
			}
			
			if (!P('handphone1')) {
				$_POST['handphone1'] = -1;
				
			}

			if (!P('handphone2')) {
				$_POST['handphone2'] = -1;
				
			}

			if (!P('bankrupt')) {
				$_POST['bankrupt'] = -1;
				
			}

			if (!P('litigation')) {
				$_POST['litigation'] = -1;
				
			}

			if (!P('political')) {
				$_POST['political'] = -1;
				
			}

			if (!P('individual')) {
				$_POST['individual'] = -1;
				
			}

			if (!P('existing_customer')) {
				if ($_POST['reference_relation']){
				$temp = $_POST['reference_relation'];
				
				//array_unshift($temp,"Immediate Superior");
				$_POST['reference_relation'] = $temp;
			}
				
						
			if(!P('date')){
				$count++;
				flash_message("error", "Date required");
			}
			if(!P('amount')){
				$count++;
				flash_message("error", "Loan amount required");
			}
			if(!P('borrower1_name')){
				$count++;
				flash_message("error", "Customer Name required");
			}
			/*if(!P('customer_source')){
				$count++;
				flash_message("error", "How did you get to know us? required");
			}*/
			if(!P('borrower1_gender')){
				$count++;
				flash_message("error", "Customer Gender required");
			}
			if(!P('borrower1_uid')){
				$count++;
				flash_message("error", "Customer ID Number required");
			}
			if(!P('borrower1_identification_type_id')){
				$count++;
				flash_message("error", "Customer ID Type required");
			}
			
			if(!P('borrower1_hand_phone')){
				$count++;
				flash_message("error", "Customer Hand Phone required");
			}
			if(!P('borrower1_country_id')){
				$count++;
				flash_message("error", "Customer nationality required");
			}
			if(!P('dob_val')){
				$count++;
				flash_message("error", "Customer DOB required");
			}
			if(!P('borrower1_marital_status')){
				$count++;
				flash_message("error", "Customer Marital Status required");
			}

			if(!P('borrower1_address1')){
				$count++;
				flash_message("error", "Customer Address required");
			}

			/*if (empty(P('borrower1_no_of_children'))) {
				if (trim(P('borrower1_no_of_children'))== "0") {

				}else{
					$count++;
				flash_message("error", "Customer No of children required");
				}
				
			}*/
			


			if(!P('agent_id')){
				$count++;
				flash_message("error", "Agent Id required");
			}
			

			if ($count > 0) {
				die($this->load->view("advance_online_application", $data, true));
			}
			
		}
			
			if(!count($_SESSION['app_messages']['error']))
			{
				$insert_fields = array(
					'borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'pincode', 'company', 
					'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 
					'bank_account_number', 'home_status', 'home_status_others', 'giro_bank', 'giro_branch',  
					'gender', 'marital_status', 
					'site_company', 'site_address', 'site_phone', 'stay_address_years_month','work_location_years_month','dependants','residential_type','work_hours',
					'month_salary','pay_day','other_income','employment_type','borrower1_DID','no_of_children',
					'site_postal',
					'business_pincode',
					'purpose',
					'bonus',
					'bonus_date',
					'unit_no',
					'unit_no2',
					'race',
					'direct_superior',
					'hp',
					'position_occupation'
					);
				#Insert values for borrowers
				$update_values = array();
		
				foreach($insert_fields as $f)
				{
					if ($f == 'bonus_date') {
						$v = $insert_values[] = $this->db->mres(iso_date(P('borrower1_bonus_date'), get_option('date_input_format' , '%d/%m/%Y')));
					} else	if ($f == 'borrower1_DID') {
						$v = $insert_values[] = $this->db->mres(P($f));
					} else if($f == 'dob') 
						$v = $insert_values[] = $this->db->mres(iso_date(P('dob_val'), get_option('date_input_format' , '%d/%m/%Y')));
						//$v = $insert_values[] = iso_date(P($f), get_option('date_input_format' , '%d-%m-%Y') );
					else if($f == "borrower_type_id") $v = $insert_values[] = "1";
					
				
					
					else if(($f == 'stay_address_years_month')&&(P("borrower1_stay_address_years")!=0)&&(P("borrower1_stay_address_years")!=0)) $v = $insert_values[] = $this->db->mres(P("borrower1_stay_address_years"))." Years  ".$this->db->mres(P("borrower1_stay_address_years")). " Months";
					else if(($f == 'work_location_years_month')&&(P("borrower1_work_location_month")!=0)&&(P("borrower1_work_location_month")!=0))$v = $insert_values[] = $this->db->mres(P("borrower1_work_location_years"))." Years  ".$this->db->mres(P("borrower1_work_location_month")). " Months";
					
					else $v = $insert_values[] = $this->db->mres(P("borrower1_".$f));
			
					
					$update_values[] = $f." = '$v'";
				}
			
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);
				
				
				$sql = "INSERT INTO advance_cash_borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
			
				//flash_message("info", $sql);
				$sql_temp = "set sql_mode = '';";
				$this->db->query($sql_temp);
			
				if($this->db->query($sql))
					$borrower_id = $this->db->get_first("SELECT id FROM advance_cash_borrowers WHERE uid = '".$this->db->mres(P('borrower1_uid'))."'");
				else
					die("Could not create borrower entry - ".$this->db->error_message());

				if(P('surety1_uid'))
				{
					$insert_fields = array();
					$insert_values = array();
					$update_values = array();

					$insert_fields = array(
					'borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'pincode', 'company', 'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 
					'bank_account_number', 'home_status', 'home_status_others', 
					'site_company', 'site_address', 'site_phone', 'gender','marital_status'
					);
					#Insert values for borrowers
					$update_values = array();
					foreach($insert_fields as $f)
					{
						if($f == 'dob') $v = $insert_values[] = iso_date(P("surety1_".$f), get_option('date_input_format' , '%d-%m-%Y') );
						else if($f == "borrower_type_id") $v = $insert_values[] = "1";
						else $v = $insert_values[] = $this->db->mres(P("surety1_".$f));
						
						$update_values[] = $f." = '$v'";
					}
					$insert_fields = implode(", ", $insert_fields);
					$insert_values = "'".implode("', '", $insert_values)."'";
					$update_values = implode(", ", $update_values);

					if (P('surety_id')) {
						$insert_fields = 'id, ' . $insert_fields;
						$insert_values = P('surety_id') . ',' . $insert_values;
						
					} 
					$sql = "INSERT INTO advance_cash_borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
					
					//print_r($sql);
					//exit;

					if($this->db->query($sql))
						$surety_id = $this->db->get_first("SELECT id FROM advance_cash_borrowers WHERE uid = '".$this->db->mres(P('surety1_uid'))."'");
					else
						die("Could not create surety entry - ".$this->db->error_message());
				}

				$date = $this->db->mres(iso_date(P('date'), get_option('date_input_format' , '%d/%m/%Y')));
				$bonus_date =  $this->db->mres(iso_date(P('bonus_date'), get_option('date_input_format' , '%d/%m/%Y')));

				$card_expiry_date = $this->db->mres(iso_date(P('borrower1_card_expiry_date'), get_option('date_input_format' , '%d/%m/%Y')));
				$amount = $this->db->mres(P('amount'));
				$reloan = $this->db->mres(P('reloan'));
				//$customer_source = $this->db->mres(P('customer_source'));
				//$references = $this->db->mres(serialize(array('name' => $_POST['reference_name'], 'contact' => $_POST['reference_contact'], 'relation' => $_POST['reference_relation'],'relation1'=> $_POST['reference_relation_tmp1'],'relation2'=> $_POST['reference_relation_tmp2']

				$references = $this->db->mres(serialize(array('name' => $_POST['reference_name'], 'contact' => $_POST['reference_contact'],
					'relation' => $_POST['reference_relation'],
					'reference_relation_1'=> $_POST['reference_relation_1'],
					'reference_relation_2'=> $_POST['reference_relation_2']

					)));
				$fi = $this->db->mres(serialize(array('loandate' => $_POST['fi_loandate'], 'moneylender' => $_POST['fi_moneylender'], 'loanamount' => $_POST['fi_loanamount'],
					'paymode' => $_POST['fi_paymode'],'outstanding_loan' => $_POST['fi_outloan'])));
				// print_r($references);
				// die();
				
				$application_created_date = date("Y-m-d");
				if (P('edit_id')) {
					$online_application_data = array(
					'id' => P('edit_id'),
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'agent_id' => P('agent_id'),
					'surety_id' => $surety_id,
					'amount' => $amount, 
					'references_val' => $references, 
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					'reloan' => $reloan,
					'no_of_children' => P('borrower1_no_of_children'),
					'bankrupt' => P('bankrupt'),
					'litigation' => P('litigation'),
					'political' => P('political'),
					'individual' => P('individual'),
					'borrower_image' => P('txt_image'),
					'card_expiry_date' => $card_expiry_date,
					'employment_type' => P('borrower1_employment_type'),
					
					'headoffice_postal_code' => P('headoffice_postal_code'),
					

					
					'hand_phone1_scheme' => P('handphone1'),
					'hand_phone2_scheme' => P('handphone2'),
					'site_phone' => P('site_phone_no'),
					'employment_years' => P('borrower1_work_location_years'),
					'employment_month' => P('borrower1_work_location_month'),
					'os_credit_cards' => P('os_credit_cards'),
					'os_banks' => P('os_banks'),
					'total_repayment_amount' => P('total_repayment_amount'),
					
					'surety_card_expiry_date' => P('surety1_card_expiry_date'),
					'surety1_postal_code2' => P('surety1_postal_code2'),
					'surety1_site_postal_code' => P('surety1_site_postal_code'),
					'surety1_dependants' => P('surety1_dependants'),
					'surety1_residential_type' => P('surety1_residential_type'),

					'surety1_employment_years' => P('surety1_work_location_years'),
					'surety1_employment_months' => P('surety1_work_location_month'),

					'borrower1_DID' => P('borrower1_DID'),
					'surety1_DID' => P('surety1_DID'),
					'updated_at' => $application_created_date,
					
					);
					
				} else {
					$online_application_data = array(
					
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'surety_id' => $surety_id,
					'agent_id' => P('agent_id'),
					'amount' => $amount, 
					'references_val' => $references, 
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					'reloan' => $reloan,
					'no_of_children' => P('borrower1_no_of_children'),
					'bankrupt' => P('bankrupt'),
					'litigation' => P('litigation'),
					'political' => P('political'),
					'individual' => P('individual'),
					'borrower_image' => P('txt_image'),
					'card_expiry_date' => $card_expiry_date,
					'employment_type' => P('borrower1_employment_type'),

					'residence_postal_code' => P('residence_postal_code'),
					'headoffice_postal_code' => P('headoffice_postal_code'),
					
					'residence_address' => P('residence_address'),
					'headoffice_address' => P('headoffice_address'),
					'siteoffice_address' => P('siteoffice_address'),
					'hand_phone1_scheme' => P('handphone1'),
					'hand_phone2_scheme' => P('handphone2'),
					'site_phone' => P('site_phone_no'),
					'employment_years' => P('borrower1_work_location_years'),
					'employment_month' => P('borrower1_work_location_month'),
					'os_credit_cards' => P('os_credit_cards'),
					'os_banks' => P('os_banks'),
					'total_repayment_amount' => P('total_repayment_amount'),
					'surety_card_expiry_date' => P('surety1_card_expiry_date'),
					'surety1_postal_code2' => P('surety1_postal_code2'),
					'surety1_site_postal_code' => P('surety1_site_postal_code'),
					'surety1_dependants' => P('surety1_dependants'),
					'surety1_residential_type' => P('surety1_residential_type'),

					'surety1_employment_years' => P('surety1_work_location_years'),
					'surety1_employment_months' => P('surety1_work_location_month'),

					'borrower1_DID' => P('borrower1_DID'),
					'surety1_DID' => P('surety1_DID'),
					'created_at' => $application_created_date,
					
					);
				}
				
				if($this->db->insert("online_applications_advance_cash", $online_application_data,true))
				{
					$message = '';
					if (P('edit_id')) {
						flash_message("success", "Online Application updated successfully.");
						$message = "Online Application updated successfully.";
					} else {
						flash_message("success", "Online Application created successfully.");
						$message = "Online Application created successfully.";
					}
					$data = 'sucess';
					session_set('message' , $message);
					redirect(site_url("oapp/advance_cash_online_application",$data));
				}
				else
				{
					die("Could not create Application - ".$this->db->error_message());
				}
			}
		}

		die($this->load->view("advance_online_application", $data, true));

	}




	function index_fastmoney()
	{
		
		$count = 0;
		if(P('submit') == "Submit")
		{
			if (!P('borrower1_bonus')) {
				$_POST['borrower1_bonus'] = -1;
				
			}

			if (!P('os_credit_cards')) {
				$_POST['os_credit_cards'] = -1;
				
			}
			
			if (!P('handphone1')) {
				$_POST['handphone1'] = -1;
				
			}

			if (!P('handphone2')) {
				$_POST['handphone2'] = -1;
				
			}

			if (!P('bankrupt')) {
				$_POST['bankrupt'] = -1;
				
			}

			if (!P('litigation')) {
				$_POST['litigation'] = -1;
				
			}

			if (!P('political')) {
				$_POST['political'] = -1;
				
			}

			if (!P('individual')) {
				$_POST['individual'] = -1;
				
			}

			if (!P('existing_customer')) {
				if ($_POST['reference_relation']){
				$temp = $_POST['reference_relation'];
				
				//array_unshift($temp,"Immediate Superior");
				$_POST['reference_relation'] = $temp;
			}
				
						
			if(!P('date')){
				$count++;
				flash_message("error", "Date required");
			}
			if(!P('amount')){
				$count++;
				flash_message("error", "Loan amount required");
			}
			if(!P('borrower1_name')){
				$count++;
				flash_message("error", "Customer Name required");
			}
			/*if(!P('customer_source')){
				$count++;
				flash_message("error", "How did you get to know us? required");
			}*/
			if(!P('borrower1_gender')){
				$count++;
				flash_message("error", "Customer Gender required");
			}
			if(!P('borrower1_uid')){
				$count++;
				flash_message("error", "Customer ID Number required");
			}
			if(!P('borrower1_identification_type_id')){
				$count++;
				flash_message("error", "Customer ID Type required");
			}
			
			if(!P('borrower1_hand_phone')){
				$count++;
				flash_message("error", "Customer Hand Phone required");
			}
			if(!P('borrower1_country_id')){
				$count++;
				flash_message("error", "Customer nationality required");
			}
			if(!P('dob_val')){
				$count++;
				flash_message("error", "Customer DOB required");
			}
			if(!P('borrower1_marital_status')){
				$count++;
				flash_message("error", "Customer Marital Status required");
			}

			if(!P('borrower1_address1')){
				$count++;
				flash_message("error", "Customer Address required");
			}

			/*if (empty(P('borrower1_no_of_children'))) {
				if (trim(P('borrower1_no_of_children'))== "0") {

				}else{
					$count++;
				flash_message("error", "Customer No of children required");
				}
				
			}*/
			


			if(!P('agent_id')){
				$count++;
				flash_message("error", "Agent Id required");
			}
			

			if ($count > 0) {
				die($this->load->view("advance_online_application", $data, true));
			}
			
		}
			
			if(!count($_SESSION['app_messages']['error']))
			{
				$insert_fields = array(
					'borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'pincode', 'company', 
					'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 
					'bank_account_number', 'home_status', 'home_status_others', 'giro_bank', 'giro_branch',  
					'gender', 'marital_status', 
					'site_company', 'site_address', 'site_phone', 'stay_address_years_month','work_location_years_month','dependants','residential_type','work_hours',
					'month_salary','pay_day','other_income','employment_type','borrower1_DID','no_of_children',
					'site_postal',
					'business_pincode',
					'purpose',
					'bonus',
					'bonus_date',
					'unit_no',
					'unit_no2',
					'race',
					'direct_superior',
					'hp',
					'position_occupation'
					);
				#Insert values for borrowers
				$update_values = array();
		
				foreach($insert_fields as $f)
				{
					if ($f == 'bonus_date') {
						$v = $insert_values[] = $this->db->mres(iso_date(P('borrower1_bonus_date'), get_option('date_input_format' , '%d/%m/%Y')));
					} else	if ($f == 'borrower1_DID') {
						$v = $insert_values[] = $this->db->mres(P($f));
					} else if($f == 'dob') 
						$v = $insert_values[] = $this->db->mres(iso_date(P('dob_val'), get_option('date_input_format' , '%d/%m/%Y')));
						//$v = $insert_values[] = iso_date(P($f), get_option('date_input_format' , '%d-%m-%Y') );
					else if($f == "borrower_type_id") $v = $insert_values[] = "1";
					
				
					
					else if(($f == 'stay_address_years_month')&&(P("borrower1_stay_address_years")!=0)&&(P("borrower1_stay_address_years")!=0)) $v = $insert_values[] = $this->db->mres(P("borrower1_stay_address_years"))." Years  ".$this->db->mres(P("borrower1_stay_address_years")). " Months";
					else if(($f == 'work_location_years_month')&&(P("borrower1_work_location_month")!=0)&&(P("borrower1_work_location_month")!=0))$v = $insert_values[] = $this->db->mres(P("borrower1_work_location_years"))." Years  ".$this->db->mres(P("borrower1_work_location_month")). " Months";
					
					else $v = $insert_values[] = $this->db->mres(P("borrower1_".$f));
			
					
					$update_values[] = $f." = '$v'";
				}
			
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);
				
				
				$sql = "INSERT INTO fastmoney_borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
			
				//flash_message("info", $sql);
				$sql_temp = "set sql_mode = '';";
				$this->db->query($sql_temp);
			
				if($this->db->query($sql))
					$borrower_id = $this->db->get_first("SELECT id FROM fastmoney_borrowers WHERE uid = '".$this->db->mres(P('borrower1_uid'))."'");
				else
					die("Could not create borrower entry - ".$this->db->error_message());

				if(P('surety1_uid'))
				{
					$insert_fields = array();
					$insert_values = array();
					$update_values = array();

					$insert_fields = array(
					'borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'pincode', 'company', 'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 
					'bank_account_number', 'home_status', 'home_status_others', 
					'site_company', 'site_address', 'site_phone', 'gender','marital_status'
					);
					#Insert values for borrowers
					$update_values = array();
					foreach($insert_fields as $f)
					{
						if($f == 'dob') $v = $insert_values[] = iso_date(P("surety1_".$f), get_option('date_input_format' , '%d-%m-%Y') );
						else if($f == "borrower_type_id") $v = $insert_values[] = "1";
						else $v = $insert_values[] = $this->db->mres(P("surety1_".$f));
						
						$update_values[] = $f." = '$v'";
					}
					$insert_fields = implode(", ", $insert_fields);
					$insert_values = "'".implode("', '", $insert_values)."'";
					$update_values = implode(", ", $update_values);

					if (P('surety_id')) {
						$insert_fields = 'id, ' . $insert_fields;
						$insert_values = P('surety_id') . ',' . $insert_values;
						
					} 
					$sql = "INSERT INTO fastmoney_borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
					
					//print_r($sql);
					//exit;

					if($this->db->query($sql))
						$surety_id = $this->db->get_first("SELECT id FROM fastmoney_borrowers WHERE uid = '".$this->db->mres(P('surety1_uid'))."'");
					else
						die("Could not create surety entry - ".$this->db->error_message());
				}

				$date = $this->db->mres(iso_date(P('date'), get_option('date_input_format' , '%d/%m/%Y')));
				$bonus_date =  $this->db->mres(iso_date(P('bonus_date'), get_option('date_input_format' , '%d/%m/%Y')));

				$card_expiry_date = $this->db->mres(iso_date(P('borrower1_card_expiry_date'), get_option('date_input_format' , '%d/%m/%Y')));
				$amount = $this->db->mres(P('amount'));
				$reloan = $this->db->mres(P('reloan'));
				//$customer_source = $this->db->mres(P('customer_source'));
				//$references = $this->db->mres(serialize(array('name' => $_POST['reference_name'], 'contact' => $_POST['reference_contact'], 'relation' => $_POST['reference_relation'],'relation1'=> $_POST['reference_relation_tmp1'],'relation2'=> $_POST['reference_relation_tmp2']

				$references = $this->db->mres(serialize(array('name' => $_POST['reference_name'], 'contact' => $_POST['reference_contact'],
					'relation' => $_POST['reference_relation'],
					'reference_relation_1'=> $_POST['reference_relation_1'],
					'reference_relation_2'=> $_POST['reference_relation_2']

					)));
				$fi = $this->db->mres(serialize(array('loandate' => $_POST['fi_loandate'], 'moneylender' => $_POST['fi_moneylender'], 'loanamount' => $_POST['fi_loanamount'],
					'paymode' => $_POST['fi_paymode'],'outstanding_loan' => $_POST['fi_outloan'])));
				// print_r($references);
				// die();
				
				$application_created_date = date("Y-m-d");
				if (P('edit_id')) {
					$online_application_data = array(
					'id' => P('edit_id'),
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'agent_id' => P('agent_id'),
					'surety_id' => $surety_id,
					'amount' => $amount, 
					'references_val' => $references, 
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					'reloan' => $reloan,
					'no_of_children' => P('borrower1_no_of_children'),
					'bankrupt' => P('bankrupt'),
					'litigation' => P('litigation'),
					'political' => P('political'),
					'individual' => P('individual'),
					'borrower_image' => P('txt_image'),
					'card_expiry_date' => $card_expiry_date,
					'employment_type' => P('borrower1_employment_type'),
					
					'headoffice_postal_code' => P('headoffice_postal_code'),
					

					
					'hand_phone1_scheme' => P('handphone1'),
					'hand_phone2_scheme' => P('handphone2'),
					'site_phone' => P('site_phone_no'),
					'employment_years' => P('borrower1_work_location_years'),
					'employment_month' => P('borrower1_work_location_month'),
					'os_credit_cards' => P('os_credit_cards'),
					'os_banks' => P('os_banks'),
					'total_repayment_amount' => P('total_repayment_amount'),
					
					'surety_card_expiry_date' => P('surety1_card_expiry_date'),
					'surety1_postal_code2' => P('surety1_postal_code2'),
					'surety1_site_postal_code' => P('surety1_site_postal_code'),
					'surety1_dependants' => P('surety1_dependants'),
					'surety1_residential_type' => P('surety1_residential_type'),

					'surety1_employment_years' => P('surety1_work_location_years'),
					'surety1_employment_months' => P('surety1_work_location_month'),

					'borrower1_DID' => P('borrower1_DID'),
					'surety1_DID' => P('surety1_DID'),
					'updated_at' => $application_created_date,
					
					);
					
				} else {
					$online_application_data = array(
					
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'surety_id' => $surety_id,
					'agent_id' => P('agent_id'),
					'amount' => $amount, 
					'references_val' => $references, 
					'financial_information' => $fi, 
					//'customer_source' => $customer_source, 
					'reloan' => $reloan,
					'no_of_children' => P('borrower1_no_of_children'),
					'bankrupt' => P('bankrupt'),
					'litigation' => P('litigation'),
					'political' => P('political'),
					'individual' => P('individual'),
					'borrower_image' => P('txt_image'),
					'card_expiry_date' => $card_expiry_date,
					'employment_type' => P('borrower1_employment_type'),

					'residence_postal_code' => P('residence_postal_code'),
					'headoffice_postal_code' => P('headoffice_postal_code'),
					
					'residence_address' => P('residence_address'),
					'headoffice_address' => P('headoffice_address'),
					'siteoffice_address' => P('siteoffice_address'),
					'hand_phone1_scheme' => P('handphone1'),
					'hand_phone2_scheme' => P('handphone2'),
					'site_phone' => P('site_phone_no'),
					'employment_years' => P('borrower1_work_location_years'),
					'employment_month' => P('borrower1_work_location_month'),
					'os_credit_cards' => P('os_credit_cards'),
					'os_banks' => P('os_banks'),
					'total_repayment_amount' => P('total_repayment_amount'),
					'surety_card_expiry_date' => P('surety1_card_expiry_date'),
					'surety1_postal_code2' => P('surety1_postal_code2'),
					'surety1_site_postal_code' => P('surety1_site_postal_code'),
					'surety1_dependants' => P('surety1_dependants'),
					'surety1_residential_type' => P('surety1_residential_type'),

					'surety1_employment_years' => P('surety1_work_location_years'),
					'surety1_employment_months' => P('surety1_work_location_month'),

					'borrower1_DID' => P('borrower1_DID'),
					'surety1_DID' => P('surety1_DID'),
					'created_at' => $application_created_date,
					
					);
				}
				
				if($this->db->insert("online_applications_fastmoney", $online_application_data,true))
				{
					$message = '';
					if (P('edit_id')) {
						flash_message("success", "Online Application updated successfully.");
						$message = "Online Application updated successfully.";
					} else {
						flash_message("success", "Online Application created successfully.");
						$message = "Online Application created successfully.";
					}
					$data = 'sucess';
					session_set('message' , $message);
					redirect(site_url("oapp/online_application_fastmoney",$data));
				}
				else
				{
					die("Could not create Application - ".$this->db->error_message());
				}
			}
		}

		die($this->load->view("fastmoney_online_application", $data, true));

	}

	function get_address($postal_code, $uid)
	{
		$postal_code = trim($this->db->mres($postal_code));
		$uid = trim($this->db->mres($uid));

		//get address details
		$sql = "SELECT * FROM po_postcodes pc LEFT JOIN po_streets s ON pc.street_key = s.street_key WHERE pc.postal_code = '$postal_code' LIMIT 1";
		//die($sql);
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			$address = "";

			if($r['address_type'] = "H")
				$address .= "BLK";
			else if($r['address_type'] = "K")
				$address .= "BLK";
			else if($r['address_type'] = "A")
				$address .= "Apartment";
			else if($r['address_type'] = "C")
				$address .= "Condominium";
			else if($r['address_type'] = "G")
				$address .= "Godown";

			$address .= " ".trim($r['building_number']);
			$address .= " ".trim($r['street_name']);
			$address .= " SINGAPORE $postal_code";
			$country_id = $this->db->get_first("SELECT id from countries where country = 'Singapore'");
		}

		//get other borrowers with this same PO
		$result = $this->db->query("SELECT * FROM borrowers WHERE pincode = '$postal_code' AND uid != '$uid'");
		if(mysqli_num_rows($result) > 0)
		{
			$alert = strtoupper("These borrowers have the same postal code: \n\n");
			while($r = mysqli_fetch_assoc($result))
			{
				$alert .= $r['uid']." - ".$r['name']."\n";
			}
		}

		$array = array('address' => $address, 'alert' => $alert, 'country_id' => $country_id);

		die(json_encode($array));
	}

	function index()
	{
		//print_r($_POST);
		if(P('submit') == "Submit")
		{
			$count = 0;
			if(!P('date')) {
				$count++;
				flash_message("error", "Date required");
			}
			if(!P('amount')) {
				$count++;
				flash_message("error", "Loan amount required");
			}
			if(!P('borrower1_name')) {
				$count++;
				flash_message("error", "Customer Name required");
			}
			if(!P('customer_source')) {
				$count++;
				flash_message("error", "How did you get to know us? required");
			}
			if(!P('borrower1_gender')) {
				$count++;
				flash_message("error", "Customer Gender required");
			}
			if(!P('borrower1_uid')) {
				$count++;
				flash_message("error", "Customer ID Number required");
			}
			if(!P('borrower1_identification_type_id')) {
				$count++;
				flash_message("error", "Customer ID Type required");
			}
			if(!P('borrower1_address1')) {
				$count++;
				flash_message("error", "Customer Address required");
			}
			if(!P('borrower1_hand_phone')) {
				$count++;
				flash_message("error", "Customer Hand Phone required");
			}
			if(!P('borrower1_country_id')) {
				$count++;
				flash_message("error", "Customer nationality required");
			}
			if(!P('borrower1_dob')) {
				$count++;
				flash_message("error", "Customer DOB required");
			}
			if(!P('borrower1_marital_status')) {
				$count++;
				flash_message("error", "Customer Marital Status required");
			}
			if ($count > 0) {
				die($this->load->view("online_application", $data, true));
			}

			if(!count($_SESSION['app_messages']['error']))
			{
				$insert_fields = array(
					'borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'pincode', 'company', 
					'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 
					'bank_account_number', 'home_status', 'home_status_others', 'giro_bank', 'giro_branch',  
					'gender', 'marital_status', 
					'site_company', 'site_address', 'site_phone', 'stay_address_years_month','work_location_years_month','dependants','residential_type','work_hours',
					'month_salary','pay_day','other_income','monthly_income','2nd_monthly_income',
					'3rd_monthly_income'
					);
				#Insert values for borrowers
				$update_values = array();
		
				foreach($insert_fields as $f)
				{
					if($f == 'dob') $v = $insert_values[] = iso_date(P("borrower1_".$f), get_option('date_input_format' , '%d-%m-%Y') );
					else if($f == "borrower_type_id") $v = $insert_values[] = "1";
					else if(($f == 'stay_address_years_month')&&(P("borrower1_stay_address_years")!=0)&&(P("borrower1_stay_address_years")!=0)) $v = $insert_values[] = $this->db->mres(P("borrower1_stay_address_years"))." Years  ".$this->db->mres(P("borrower1_stay_address_month")). " Months";
					else if(($f == 'work_location_years_month')&&(P("borrower1_work_location_month")!=0)&&(P("borrower1_work_location_month")!=0))$v = $insert_values[] = $this->db->mres(P("borrower1_work_location_years"))." Years  ".$this->db->mres(P("borrower1_work_location_month")). " Months";
					else $v = $insert_values[] = $this->db->mres(P("borrower1_".$f));

					$update_values[] = $f." = '$v'";
				}
			
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);
				
				$sql = "INSERT INTO borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
				//flash_message("info", $sql);

				if($this->db->query($sql))
					$borrower_id = $this->db->get_first("SELECT id FROM borrowers WHERE uid = '".$this->db->mres(P('borrower1_uid'))."'");
				else
					die("Could not create borrower entry - ".$this->db->error_message());

				if(P('surety1_uid'))
				{
					$insert_fields = array();
					$insert_values = array();
					$update_values = array();

					$insert_fields = array(
					'borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'pincode', 'company', 'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 
					'bank_account_number', 'home_status', 'home_status_others', 'gender', 'marital_status',
					'site_company', 'site_address', 'site_phone', 'monthly_income','2nd_monthly_income',
					'3rd_monthly_income'
					);
					#Insert values for borrowers
					$update_values = array();
					foreach($insert_fields as $f)
					{
						if($f == 'dob') $v = $insert_values[] = iso_date(P("surety1_".$f), get_option('date_input_format' , '%d-%m-%Y') );
						else if($f == "borrower_type_id") $v = $insert_values[] = "1";
						else $v = $insert_values[] = $this->db->mres(P("surety1_".$f));
						
						$update_values[] = $f." = '$v'";
					}
					$insert_fields = implode(", ", $insert_fields);
					$insert_values = "'".implode("', '", $insert_values)."'";
					$update_values = implode(", ", $update_values);
					
					$sql = "INSERT INTO borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";

					if($this->db->query($sql))
						$surety_id = $this->db->get_first("SELECT id FROM borrowers WHERE uid = '".$this->db->mres(P('surety1_uid'))."'");
					else
						die("Could not create surety entry - ".$this->db->error_message());
				}

				$date = $this->db->mres(iso_date(P('date'), get_option('date_input_format' , '%d-%m-%Y')));
				$amount = $this->db->mres(P('amount'));
				$reloan = $this->db->mres(P('reloan'));
				$customer_source = $this->db->mres(P('customer_source'));
				$references = $this->db->mres(serialize(array('name' => $_POST['reference_name'], 'contact' => $_POST['reference_contact'], 'relation' => $_POST['reference_relation'])));
				$fi = $this->db->mres(serialize(array('company' => $_POST['fi_company'], 'amount' => $_POST['fi_amount'], 'repayment' => $_POST['fi_repayment'])));
				// print_r($references);
				// die();
				$online_application_data = array(
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'surety_id' => $surety_id,
					'amount' => $amount, 
					'references' => $references, 
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'reloan' => $reloan, 
				);
				if($this->db->insert("online_applications", $online_application_data))
				{
					flash_message("success", "Online Application created successfully.");
					//redirect(site_url("online_application"));
					$data = 'sucess';
					session_set('message' , 'Online Application created successfully.');
					//redirect(site_url("oapp/index?data=".$message,$data));
					redirect(site_url("oapp"));
				}
				else
				{
					die("Could not create Application - ".$this->db->error_message());
				}
			}
		}

		die($this->load->view("online_application", $data, true));
	}

	function edit()
	{
		$this->called_method = 'edit';
		$id = $this->db->mres(G('id'));

		if(P('submit') == "Submit")
		{
			//print '<pre>'; print_r($_POST); exit;
			$count = 0;
			if(!P('date')) {
				$count++;
				flash_message("error", "Date required");
			}
			if(!P('amount')) {
				$count++;
				flash_message("error", "Loan amount required");
			}
			if(!P('borrower1_name')) {
				$count++;
				flash_message("error", "Customer Name required");
			}
			if(!P('customer_source')) {
				$count++;
				flash_message("error", "How did you get to know us? required");
			}
			if(!P('borrower1_gender')) {
				$count++;
				flash_message("error", "Customer Gender required");
			}
			if(!P('borrower1_uid')) {
				$count++;
				flash_message("error", "Customer ID Number required");
			}
			if(!P('borrower1_identification_type_id')) {
				$count++;
				flash_message("error", "Customer ID Type required");
			}
			if(!P('borrower1_address1')) {
				$count++;
				flash_message("error", "Customer Address required");
			}
			if(!P('borrower1_hand_phone')) {
				$count++;
				flash_message("error", "Customer Hand Phone required");
			}
			if(!P('borrower1_country_id')) {
				$count++;
				flash_message("error", "Customer nationality required");
			}
			if(!P('borrower1_dob')) {
				$count++;
				flash_message("error", "Customer DOB required");
			}
			if(!P('borrower1_marital_status')) {
				$count++;
				flash_message("error", "Customer Marital Status required");
			}
			if ($count > 0) {
				die($this->load->view("online_application", $data, true));
			}

			if(!count($_SESSION['app_messages']['error']))
			{
				$date = $this->db->mres(iso_date(P('date'), get_option('date_input_format' , '%d-%m-%Y')));
				$amount = $this->db->mres(P('amount'));
				$reloan = $this->db->mres(P('reloan'));
				$customer_source = $this->db->mres(P('customer_source'));
				$references = $this->db->mres(serialize(array('name' => $_POST['reference_name'], 'contact' => $_POST['reference_contact'], 'relation' => $_POST['reference_relation'])));
				$fi = $this->db->mres(serialize(array('company' => $_POST['fi_company'], 'amount' => $_POST['fi_amount'], 'repayment' => $_POST['fi_repayment'])));
				$online_application_data = array(
					'date' => $date, 
					'amount' => $amount, 
					'references' => $references, 
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'reloan' => $reloan, 
				);
				$sql = "UPDATE `online_applications` SET date = '$date', amount = '$amount', `references` = '$references', financial_information = '$fi', reloan = '$reloan' WHERE id = '$id'";
				if(!$this->db->query($sql))
				{
					die("Could not update Application - ".$this->db->error_message());
				}

				$table = 'borrowers';
				$borrower_id = $this->db->get_first("SELECT borrower_id FROM online_applications WHERE id = '$id'");
				$surety_id = $this->db->get_first("SELECT surety_id FROM online_applications WHERE id = '$id'");

				$insert_fields = array(
					'borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'pincode', 'company', 'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 
					'bank_account_number', 'home_status', 'home_status_others', 'giro_bank', 'giro_branch',  
					'gender', 'marital_status', 
					'site_company', 'site_address', 'site_phone', 'stay_address_years_month','work_location_years_month','dependants','residential_type','work_hours',
					'month_salary','pay_day','other_income','monthly_income','2nd_monthly_income',
					'3rd_monthly_income'
					);
				#Insert values for borrowers
				$update_values = array();
				foreach($insert_fields as $f)
				{
					if($f == 'dob') $v = $insert_values[] = iso_date(P("borrower1_".$f), get_option('date_input_format' , '%d-%m-%Y') );
					else if($f == "borrower_type_id") $v = $insert_values[] = "1";
					else if(($f == 'stay_address_years_month')&&(P("borrower1_stay_address_years")!=0)&&(P("borrower1_stay_address_years")!=0)) $v = $insert_values[] = $this->db->mres(P("borrower1_stay_address_years"))." Years  ".$this->db->mres(P("borrower1_stay_address_month")). " Months";
					else if(($f == 'work_location_years_month')&&(P("borrower1_work_location_month")!=0)&&(P("borrower1_work_location_month")!=0))$v = $insert_values[] = $this->db->mres(P("borrower1_work_location_years"))." Years  ".$this->db->mres(P("borrower1_work_location_month")). " Months";
					else $v = $insert_values[] = $this->db->mres(P("borrower1_".$f));

					$update_values[] = $f." = '$v'";
				}
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);

				$sql1 = "UPDATE $table SET $update_values WHERE id = '$borrower_id'";
				if(!$this->db->query($sql1))
				{
					flash_message("error", "Failed to update borrowers");
					$db_error = true; $this->db->rollback(); goback();
				}

				if($surety_id > 0) {
					$sql2 = "UPDATE borrowers SET name = '".P('surety1_name')."', gender = '".P('surety1_gender')."', country_id = '".P('surety1_country_id')."', dob = '".iso_date(P('surety1_dob'), get_option('date_input_format' , '%d-%m-%Y'))."', uid = '".P('surety1_uid')."', identification_type_id = '".P('surety1_identification_type_id')."', email = '".P('surety1_email')."', marital_status = '".P('surety1_marital_status')."', bank_account_number = '".P('surety1_bank_account_number')."', annual_income = '".P('surety1_annual_income')."', hand_phone = '".P('surety1_hand_phone')."', sms_phone = '".P('surety1_sms_phone')."' WHERE id = '$surety_id'";
					if(!$this->db->query($sql2))
					{
						flash_message("error", "Failed to update surety");
						$db_error = true; $this->db->rollback(); goback();
					}
				}
				else {
					if(P('surety1_name')) {
						$insert_fields = array();
						$insert_values = array();
						$update_values = array();

						$insert_fields = array(
							'borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'pincode', 'company', 'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 
							'bank_account_number', 'home_status', 'home_status_others', 
							'gender', 'marital_status', 
							'site_company', 'site_address', 'site_phone', 'monthly_income','2nd_monthly_income',
							'3rd_monthly_income'
						);
						#Insert values for borrowers
						$update_values = array();
						foreach($insert_fields as $f)
						{
							if($f == 'dob') $v = $insert_values[] = iso_date(P("surety1_".$f), get_option('date_input_format' , '%d-%m-%Y') );
							else if($f == "borrower_type_id") $v = $insert_values[] = "1";
							else $v = $insert_values[] = $this->db->mres(P("surety1_".$f));

							$update_values[] = $f." = '$v'";
						}
						$insert_fields = implode(", ", $insert_fields);
						$insert_values = "'".implode("', '", $insert_values)."'";
						$update_values = implode(", ", $update_values);

						$sql = "INSERT INTO borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";

						if($this->db->query($sql))
							$surety_id = $this->db->get_first("SELECT id FROM borrowers WHERE uid = '".$this->db->mres(P('surety1_uid'))."'");
						else
							die("Could not create surety entry - ".$this->db->error_message());

						$sql4 = "UPDATE online_applications SET surety_id = '$surety_id' WHERE id = '$id'";
						$this->db->query($sql4);
					}
				}

				if(($sql) && ($sql1)) {
					flash_message("success", "Online Application updated successfully.");
					redirect(site_url("online_application"));
				}

			}
		}

		$rs = $this->db->query("SELECT * FROM online_applications WHERE id = '$id'");
	    if(mysqli_num_rows($rs) == 1) 
	    {
			$r = mysqli_fetch_assoc($rs);
			$borrower_id = $r['borrower_id'];
			$_POST['date'] = showdate($r['date'], get_option('date_input_format' , '%d-%b-%Y'));
			$_POST['amount'] = $r['amount'];
			$_POST['customer_source'] = $r['customer_source'];
			$_POST['reloan'] = $r['reloan'];
			$_POST['surety_id'] = $r['surety_id'];
			$surety_id = $r['surety_id'];

			$refs = unserialize(stripslashes($r['references']));
			$_POST['reference_name'] = array();
			$_POST['reference_contact'] = array();
			$_POST['reference_relation'] = array();
			foreach($refs['name'] as $k=>$f) {
				$_POST['reference_name'][] = $f;
			}
			foreach($refs['contact'] as $k=>$f) {
				$_POST['reference_contact'][] = $f;
			}
			foreach($refs['relation'] as $k=>$f) {
				$_POST['reference_relation'][] = $f;
			}

			$fi = unserialize(stripslashes($r['financial_information']));
			$_POST['fi_company'] = array();
			$_POST['fi_amount'] = array();
			$_POST['fi_repayment'] = array();
			foreach($fi['company'] as $k=>$f) {
				$_POST['fi_company'][] = $f;
			}
			foreach($fi['amount'] as $k=>$f) {
				$_POST['fi_amount'][] = $f;
			}
			foreach($fi['repayment'] as $k=>$f) {
				$_POST['fi_repayment'][] = $f;
			}

			$rs1 = $this->db->query("SELECT * FROM borrowers WHERE id = '$borrower_id'");
			if(mysqli_num_rows($rs1) == 1) 
			{
				$r1 = mysqli_fetch_assoc($rs1);
				$_POST['borrower1_uid'] = $r1['uid'];
				$_POST['borrower1_identification_type_id'] = $r1['identification_type_id'];
				$_POST['borrower1_name'] = $r1['name'];
				$_POST['borrower1_country_id'] = $r1['country_id'];
				$_POST['borrower1_gender'] = $r1['gender'];
				$_POST['borrower1_dob'] = showdate($r1['dob'], get_option('date_input_format' , '%d-%b-%Y'));
				$_POST['borrower1_email'] = $r1['email'];
				$_POST['borrower1_marital_status'] = $r1['marital_status'];
				$_POST['borrower1_hand_phone'] = $r1['hand_phone'];
				$_POST['borrower1_sms_phone'] = $r1['sms_phone'];

				$_POST['borrower1_address1'] = $r1['address1'];
				$_POST['borrower1_home_status'] = $r1['home_status'];
				$_POST['borrower1_home_status_others'] = $r1['home_status_others'];
				$_POST['borrower1_pincode'] = $r1['pincode'];
				$_POST['borrower1_home_phone'] = $r1['home_phone'];
				$str = explode(' ', $r1['stay_address_years_month']);
				$_POST['borrower1_stay_address_years'] = $str[0];
				$_POST['borrower1_stay_address_month'] = $str[3];
				$_POST['borrower1_dependants'] = $r1['dependants'];
				$_POST['borrower1_residential_type'] = $r1['residential_type'];

				$_POST['borrower1_company'] = $r1['company'];
				$_POST['borrower1_address2'] = $r1['address2'];
				$_POST['borrower1_work_phone'] = $r1['work_phone'];
				$_POST['borrower1_designation'] = $r1['designation'];
				$str2 = explode(' ', $r1['work_location_years_month']);
				$_POST['borrower1_work_location_years'] = $str2[0];
				$_POST['borrower1_work_location_month'] = $str2[3];
				$_POST['borrower1_work_hours'] = $r1['work_hours'];

				$_POST['borrower1_monthly_income'] = $r1['monthly_income'];
				$_POST['borrower1_2nd_monthly_income'] = $r1['2nd_monthly_income'];
				$_POST['borrower1_3rd_monthly_income'] = $r1['3rd_monthly_income'];
				$_POST['borrower1_pay_day'] = $r1['pay_day'];
				$_POST['borrower1_other_income'] = $r1['other_income'];

				$_POST['borrower1_site_company'] = $r1['site_company'];
				$_POST['borrower1_site_address'] = $r1['site_address'];
				$_POST['borrower1_site_phone'] = $r1['site_phone'];

				if($surety_id > 0) {
					$rs2 = $this->db->query("SELECT * FROM borrowers WHERE id = '$surety_id'");
					if(mysqli_num_rows($rs1) == 1) 
					{
						$r2 = mysqli_fetch_assoc($rs2);
						$_POST['surety1_name'] = $r2['name'];
						$_POST['surety1_gender'] = $r2['gender'];
						$_POST['surety1_country_id'] = $r2['country_id'];
						$_POST['surety1_dob'] = showdate($r2['dob'], get_option('date_input_format' , '%d-%b-%Y'));
						$_POST['surety1_uid'] = $r2['uid'];
						$_POST['surety1_identification_type_id'] = $r2['identification_type_id'];
						$_POST['surety1_email'] = $r2['email'];
						$_POST['surety1_marital_status'] = $r2['marital_status'];
						$_POST['surety1_bank_account_number'] = $r2['bank_account_number'];
						$_POST['surety1_annual_income'] = $r2['annual_income'];
						$_POST['surety1_hand_phone'] = $r2['hand_phone'];
						$_POST['surety1_sms_phone'] = $r2['sms_phone'];

						$_POST['surety1_address1'] = $r2['address1'];
						$_POST['surety1_home_status'] = $r2['home_status'];
						$_POST['surety1_home_status_others'] = $r2['home_status_others'];
						$_POST['surety1_pincode'] = $r2['pincode'];
						$_POST['surety1_home_phone'] = $r2['home_phone'];

						$_POST['surety1_company'] = $r2['company'];
						$_POST['surety1_designation'] = $r2['designation'];
						$_POST['surety1_address2'] = $r2['address2'];
						$_POST['surety1_work_phone'] = $r2['work_phone'];

						$_POST['surety1_site_company'] = $r2['site_company'];
						$_POST['surety1_site_address'] = $r2['site_address'];
						$_POST['surety1_site_phone'] = $r2['site_phone'];
						$_POST['surety1_monthly_income'] = $r2['monthly_income'];
						$_POST['surety1_2nd_monthly_income'] = $r2['2nd_monthly_income'];
						$_POST['surety1_3rd_monthly_income'] = $r2['3rd_monthly_income'];
					}
				}

				$_POST['borrower1_bank_account_number'] = $r1['bank_account_number'];
				$_POST['borrower1_giro_bank'] = $r1['giro_bank'];
				$_POST['borrower1_giro_branch'] = $r1['giro_branch'];
			}
		}

		die($this->load->view("online_application", $data, true));
	}

		function edit_fastmoney()
	{
		$this->called_method = 'edit';
		$id = $this->db->mres(G('id'));

		if(P('submit') == "Submit")
		{
			//print '<pre>'; print_r($_POST); exit;
			$count = 0;
			if(!P('date')) {
				$count++;
				flash_message("error", "Date required");
			}
			if(!P('amount')) {
				$count++;
				flash_message("error", "Loan amount required");
			}
			if(!P('borrower1_name')) {
				$count++;
				flash_message("error", "Customer Name required");
			}
			if(!P('customer_source')) {
				$count++;
				flash_message("error", "How did you get to know us? required");
			}
			if(!P('borrower1_gender')) {
				$count++;
				flash_message("error", "Customer Gender required");
			}
			if(!P('borrower1_uid')) {
				$count++;
				flash_message("error", "Customer ID Number required");
			}
			if(!P('borrower1_identification_type_id')) {
				$count++;
				flash_message("error", "Customer ID Type required");
			}
			if(!P('borrower1_address1')) {
				$count++;
				flash_message("error", "Customer Address required");
			}
			if(!P('borrower1_hand_phone')) {
				$count++;
				flash_message("error", "Customer Hand Phone required");
			}
			if(!P('borrower1_country_id')) {
				$count++;
				flash_message("error", "Customer nationality required");
			}
			if(!P('borrower1_dob')) {
				$count++;
				flash_message("error", "Customer DOB required");
			}
			if(!P('borrower1_marital_status')) {
				$count++;
				flash_message("error", "Customer Marital Status required");
			}
			if ($count > 0) {
				die($this->load->view("online_application", $data, true));
			}

			if(!count($_SESSION['app_messages']['error']))
			{
				$date = $this->db->mres(iso_date(P('date'), get_option('date_input_format' , '%d-%m-%Y')));
				$amount = $this->db->mres(P('amount'));
				$reloan = $this->db->mres(P('reloan'));
				$customer_source = $this->db->mres(P('customer_source'));
				$references = $this->db->mres(serialize(array('name' => $_POST['reference_name'], 'contact' => $_POST['reference_contact'], 'relation' => $_POST['reference_relation'])));
				$fi = $this->db->mres(serialize(array('company' => $_POST['fi_company'], 'amount' => $_POST['fi_amount'], 'repayment' => $_POST['fi_repayment'])));
				$online_application_data = array(
					'date' => $date, 
					'amount' => $amount, 
					'references' => $references, 
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'reloan' => $reloan, 
				);
				$sql = "UPDATE `online_applications` SET date = '$date', amount = '$amount', `references` = '$references', financial_information = '$fi', reloan = '$reloan' WHERE id = '$id'";
				if(!$this->db->query($sql))
				{
					die("Could not update Application - ".$this->db->error_message());
				}

				$table = 'borrowers_onlineapps';
				$borrower_id = $this->db->get_first("SELECT borrower_id FROM online_applications WHERE id = '$id'");
				$surety_id = $this->db->get_first("SELECT surety_id FROM online_applications WHERE id = '$id'");

				$insert_fields = array(
					'borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'pincode', 'company', 'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 
					'bank_account_number', 'home_status', 'home_status_others', 'giro_bank', 'giro_branch',  
					'gender', 'marital_status', 
					'site_company', 'site_address', 'site_phone', 'stay_address_years_month','work_location_years_month','dependants','residential_type','work_hours',
					'month_salary','pay_day','other_income','monthly_income','2nd_monthly_income',
					'3rd_monthly_income'
					);
				#Insert values for borrowers_onlineapps
				$update_values = array();
				foreach($insert_fields as $f)
				{
					if($f == 'dob') $v = $insert_values[] = iso_date(P("borrower1_".$f), get_option('date_input_format' , '%d-%m-%Y') );
					else if($f == "borrower_type_id") $v = $insert_values[] = "1";
					else if(($f == 'stay_address_years_month')&&(P("borrower1_stay_address_years")!=0)&&(P("borrower1_stay_address_years")!=0)) $v = $insert_values[] = $this->db->mres(P("borrower1_stay_address_years"))." Years  ".$this->db->mres(P("borrower1_stay_address_month")). " Months";
					else if(($f == 'work_location_years_month')&&(P("borrower1_work_location_month")!=0)&&(P("borrower1_work_location_month")!=0))$v = $insert_values[] = $this->db->mres(P("borrower1_work_location_years"))." Years  ".$this->db->mres(P("borrower1_work_location_month")). " Months";
					else $v = $insert_values[] = $this->db->mres(P("borrower1_".$f));

					$update_values[] = $f." = '$v'";
				}
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);

				$sql1 = "UPDATE $table SET $update_values WHERE id = '$borrower_id'";
				if(!$this->db->query($sql1))
				{
					flash_message("error", "Failed to update borrowers_onlineapps");
					$db_error = true; $this->db->rollback(); goback();
				}

				if($surety_id > 0) {
					$sql2 = "UPDATE borrowers_onlineapps SET name = '".P('surety1_name')."', gender = '".P('surety1_gender')."', country_id = '".P('surety1_country_id')."', dob = '".iso_date(P('surety1_dob'), get_option('date_input_format' , '%d-%m-%Y'))."', uid = '".P('surety1_uid')."', identification_type_id = '".P('surety1_identification_type_id')."', email = '".P('surety1_email')."', marital_status = '".P('surety1_marital_status')."', bank_account_number = '".P('surety1_bank_account_number')."', annual_income = '".P('surety1_annual_income')."', hand_phone = '".P('surety1_hand_phone')."', sms_phone = '".P('surety1_sms_phone')."' WHERE id = '$surety_id'";
					if(!$this->db->query($sql2))
					{
						flash_message("error", "Failed to update surety");
						$db_error = true; $this->db->rollback(); goback();
					}
				}
				else {
					if(P('surety1_name')) {
						$insert_fields = array();
						$insert_values = array();
						$update_values = array();

						$insert_fields = array(
							'borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'pincode', 'company', 'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 
							'bank_account_number', 'home_status', 'home_status_others', 
							'gender', 'marital_status', 
							'site_company', 'site_address', 'site_phone', 'monthly_income','2nd_monthly_income',
							'3rd_monthly_income'
						);
						#Insert values for borrowers_onlineapps
						$update_values = array();
						foreach($insert_fields as $f)
						{
							if($f == 'dob') $v = $insert_values[] = iso_date(P("surety1_".$f), get_option('date_input_format' , '%d-%m-%Y') );
							else if($f == "borrower_type_id") $v = $insert_values[] = "1";
							else $v = $insert_values[] = $this->db->mres(P("surety1_".$f));

							$update_values[] = $f." = '$v'";
						}
						$insert_fields = implode(", ", $insert_fields);
						$insert_values = "'".implode("', '", $insert_values)."'";
						$update_values = implode(", ", $update_values);

						$sql = "INSERT INTO borrowers_onlineapps($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";

						if($this->db->query($sql))
							$surety_id = $this->db->get_first("SELECT id FROM borrowers_onlineapps WHERE uid = '".$this->db->mres(P('surety1_uid'))."'");
						else
							die("Could not create surety entry - ".$this->db->error_message());

						$sql4 = "UPDATE online_applications SET surety_id = '$surety_id' WHERE id = '$id'";
						$this->db->query($sql4);
					}
				}

				if(($sql) && ($sql1)) {
					flash_message("success", "Online Application updated successfully.");
					redirect(site_url("fastmoney_online_application"));
				}

			}
		}

		$rs = $this->db->query("SELECT * FROM online_applications WHERE id = '$id'");
	    if(mysqli_num_rows($rs) == 1) 
	    {
			$r = mysqli_fetch_assoc($rs);
			$borrower_id = $r['borrower_id'];
			$_POST['date'] = showdate($r['date'], get_option('date_input_format' , '%d-%b-%Y'));
			$_POST['amount'] = $r['amount'];
			$_POST['customer_source'] = $r['customer_source'];
			$_POST['reloan'] = $r['reloan'];
			$_POST['surety_id'] = $r['surety_id'];
			$surety_id = $r['surety_id'];

			$refs = unserialize(stripslashes($r['references']));
			$_POST['reference_name'] = array();
			$_POST['reference_contact'] = array();
			$_POST['reference_relation'] = array();
			foreach($refs['name'] as $k=>$f) {
				$_POST['reference_name'][] = $f;
			}
			foreach($refs['contact'] as $k=>$f) {
				$_POST['reference_contact'][] = $f;
			}
			foreach($refs['relation'] as $k=>$f) {
				$_POST['reference_relation'][] = $f;
			}

			$fi = unserialize(stripslashes($r['financial_information']));
			$_POST['fi_company'] = array();
			$_POST['fi_amount'] = array();
			$_POST['fi_repayment'] = array();
			foreach($fi['company'] as $k=>$f) {
				$_POST['fi_company'][] = $f;
			}
			foreach($fi['amount'] as $k=>$f) {
				$_POST['fi_amount'][] = $f;
			}
			foreach($fi['repayment'] as $k=>$f) {
				$_POST['fi_repayment'][] = $f;
			}


			$cpf = unserialize(stripslashes($r['cpf_contributions']));
			$_POST['for_month'] = array();
			$_POST['paid_on'] = array();
			$_POST['for_amount'] = array();
			foreach($cpf['for_month'] as $k=>$f) {
				$_POST['for_month'][] = $f;
			}
			foreach($cpf['paid_on'] as $k=>$f) {
				$_POST['paid_on'][] = $f;
			}
			foreach($cpf['for_amount'] as $k=>$f) {
				$_POST['for_amount'][] = $f;
			}

			foreach($cpf['emp_contribution'] as $k=>$f) {
				$_POST['emp_contribution'][] = $f;
			}


			$rs1 = $this->db->query("SELECT * FROM borrowers_onlineapps WHERE id = '$borrower_id'");
			if(mysqli_num_rows($rs1) == 1) 
			{
				$r1 = mysqli_fetch_assoc($rs1);
				$_POST['borrower1_uid'] = $r1['uid'];
				$_POST['borrower1_identification_type_id'] = $r1['identification_type_id'];
				$_POST['borrower1_name'] = $r1['name'];
				$_POST['borrower1_country_id'] = $r1['country_id'];
				$_POST['borrower1_gender'] = $r1['gender'];
				$_POST['borrower1_dob'] = showdate($r1['dob'], get_option('date_input_format' , '%d-%b-%Y'));
				$_POST['borrower1_email'] = $r1['email'];
				$_POST['borrower1_marital_status'] = $r1['marital_status'];
				$_POST['borrower1_hand_phone'] = $r1['hand_phone'];
				$_POST['borrower1_sms_phone'] = $r1['sms_phone'];

				$_POST['borrower1_address1'] = $r1['address1'];
				$_POST['borrower1_home_status'] = $r1['home_status'];
				$_POST['borrower1_home_status_others'] = $r1['home_status_others'];
				$_POST['borrower1_pincode'] = $r1['pincode'];
				$_POST['borrower1_home_phone'] = $r1['home_phone'];
				$str = explode(' ', $r1['stay_address_years_month']);
				$_POST['borrower1_stay_address_years'] = $str[0];
				$_POST['borrower1_stay_address_month'] = $str[3];
				$_POST['borrower1_dependants'] = $r1['dependants'];
				$_POST['borrower1_residential_type'] = $r1['residential_type'];

				$_POST['borrower1_company'] = $r1['company'];
				$_POST['borrower1_address2'] = $r1['address2'];
				$_POST['borrower1_work_phone'] = $r1['work_phone'];
				$_POST['borrower1_designation'] = $r1['designation'];
				$str2 = explode(' ', $r1['work_location_years_month']);
				$_POST['borrower1_work_location_years'] = $str2[0];
				$_POST['borrower1_work_location_month'] = $str2[3];
				$_POST['borrower1_work_hours'] = $r1['work_hours'];

				$_POST['borrower1_monthly_income'] = $r1['monthly_income'];
				$_POST['borrower1_2nd_monthly_income'] = $r1['2nd_monthly_income'];
				$_POST['borrower1_3rd_monthly_income'] = $r1['3rd_monthly_income'];
				$_POST['borrower1_pay_day'] = $r1['pay_day'];
				$_POST['borrower1_other_income'] = $r1['other_income'];

				$_POST['borrower1_site_company'] = $r1['site_company'];
				$_POST['borrower1_site_address'] = $r1['site_address'];
				$_POST['borrower1_site_phone'] = $r1['site_phone'];

				$_POST['borrower1_race'] = $r1['race'];

				$_POST['borrower1_country_of_birth'] = $r1['country_of_birth'];
				$_POST['borrower1_residential_status'] = $r1['residential_status'];
				$_POST['borrower1_pass_type'] = $r1['pass_type'];
				$_POST['borrower1_pass_status'] = $r1['pass_status'];
				$_POST['borrower1_pass_expiry_date'] = $r1['pass_expiry_date'];


				

				$_POST['borrower1_year_of_assessment'] = $r1['year_of_assessment'];
				$_POST['borrower1_type_value'] = $r1['type_value'];
				$_POST['borrower1_assess_income'] = $r1['assess_income'];
				$_POST['borrower1_employment'] = $r1['employment'];
				$_POST['borrower1_trade'] = $r1['trade'];
				$_POST['borrower1_rent'] = $r1['rent'];
				$_POST['borrower1_interest'] = $r1['interest'];

$_POST['borrower1_private_residential_property'] =  $r1['private_residential_property'];
				$_POST['borrower1_hdbtype'] = $r1['hdbtype'];
				$_POST['borrower1_housingtype'] = $r1['housingtype'];
				$_POST['borrower1_hdbownership_address'] = $r1['hdbownership_address'];
				$_POST['borrower1_hdbownership_hdbtype'] = $r1['hdbownership_hdbtype'];
				$_POST['borrower1_vehicles_vehicleno'] = $r1['vehicles_vehicleno'];
				$_POST['borrower1_hdbownership_termoflease'] = $r1['hdbownership_termoflease'];
				$_POST['borrower1_hdbownership_leasecommencementdate'] = $r1['hdbownership_leasecommencementdate'];


				if($surety_id > 0) {
					$rs2 = $this->db->query("SELECT * FROM borrowers_onlineapps WHERE id = '$surety_id'");
					if(mysqli_num_rows($rs1) == 1) 
					{
						$r2 = mysqli_fetch_assoc($rs2);
						$_POST['surety1_name'] = $r2['name'];
						$_POST['surety1_gender'] = $r2['gender'];
						$_POST['surety1_country_id'] = $r2['country_id'];
						$_POST['surety1_dob'] = showdate($r2['dob'], get_option('date_input_format' , '%d-%b-%Y'));
						$_POST['surety1_uid'] = $r2['uid'];
						$_POST['surety1_identification_type_id'] = $r2['identification_type_id'];
						$_POST['surety1_email'] = $r2['email'];
						$_POST['surety1_marital_status'] = $r2['marital_status'];
						$_POST['surety1_bank_account_number'] = $r2['bank_account_number'];
						$_POST['surety1_annual_income'] = $r2['annual_income'];
						$_POST['surety1_hand_phone'] = $r2['hand_phone'];
						$_POST['surety1_sms_phone'] = $r2['sms_phone'];

						$_POST['surety1_address1'] = $r2['address1'];
						$_POST['surety1_home_status'] = $r2['home_status'];
						$_POST['surety1_home_status_others'] = $r2['home_status_others'];
						$_POST['surety1_pincode'] = $r2['pincode'];
						$_POST['surety1_home_phone'] = $r2['home_phone'];

						$_POST['surety1_company'] = $r2['company'];
						$_POST['surety1_designation'] = $r2['designation'];
						$_POST['surety1_address2'] = $r2['address2'];
						$_POST['surety1_work_phone'] = $r2['work_phone'];

						$_POST['surety1_site_company'] = $r2['site_company'];
						$_POST['surety1_site_address'] = $r2['site_address'];
						$_POST['surety1_site_phone'] = $r2['site_phone'];
						$_POST['surety1_monthly_income'] = $r2['monthly_income'];
						$_POST['surety1_2nd_monthly_income'] = $r2['2nd_monthly_income'];
						$_POST['surety1_3rd_monthly_income'] = $r2['3rd_monthly_income'];
					}
				}

				$_POST['borrower1_bank_account_number'] = $r1['bank_account_number'];
				$_POST['borrower1_giro_bank'] = $r1['giro_bank'];
				$_POST['borrower1_giro_branch'] = $r1['giro_branch'];
			}
		}

		die($this->load->view("fastmoney_online_application", $data, true));
	}


	function get_details($id){
		
		
		$uid = $this->db->get_first("SELECT uid FROM borrowers WHERE id = " .$id);

		$this->get_borrower_details($uid);
	}

	function get_borrower($id){
		$sql = "SELECT borrower_id FROM online_applications_advance_cash WHERE id = " .$id;

		$borrower_id = $this->db->get_first($sql);
		
		$uid = $this->db->get_first("SELECT uid FROM borrowers WHERE id = " .$borrower_id);

		$this->get_borrower_details($uid);
	}

	function get_borrower_details($uid)
	{
		if(get_option("lender_name") == 'QV CREDIT PTE LTD'){
		
		}else{
			if(!get_option('allow_loginless_borrower_search') && session_get('logged') != true)
				die();
		
		}

		$o = $this->load->controller("borrower");
		$o->get_details($uid, "borrower1");
	}

	function home_apc(){
		$o = $this->load->controller("online_application_advance_planners_credit");
		$o->home();
	}


	function home_365(){
		$o = $this->load->controller("online_applications_365_credit");
		$o->home();
	}

	function home_a1(){
		$o = $this->load->controller("online_applications_a1_credit");
		$o->home();
	}

	function home(){
		$o = $this->load->controller("online_application_advance_cash");
		$o->home();
	}

	function fastmoney_home() {
		$o = $this->load->controller("online_application_fastmoney");
		$o->home();
	}
	
	function home_first() {
		$o = $this->load->controller("online_application_1st_capital");
		$o->home();
	}

	function existing_nc($id){
		$url = current_url();
		$url_new = str_replace("oapp/existing_nc/".$id,"oapp/index_advance",$url);
		$url = urlencode($url_new);
		//redirect( site_url("authentication/google_authentication_advance_cash?redirect=$url/?id="."'".$id. "'") );	
		//redirect( $url );
		header('Location: '.$url_new ."/?id="."'".$id. "'");			
	}

	function existing_nc_apc($id){
		
		$o = $this->load->controller("online_application_advance_planners_credit");
		$o->existing();		
	}

	function newcustomer($id){
		$url = current_url();
		$url_new = str_replace("oapp/newcustomer","oapp/newcustomer_advance",$url);

    	$url = urlencode($url_new);
		//redirect( site_url("authentication/google_authentication_advance_cash?redirect=$url/?id="."'".$id. "'") );	
		//redirect( $url );
		header('Location: '.$url_new);			
	}

	function apcnewcustomer() {
		$url = current_url();
		$url_new = str_replace("oapp/apcnewcustomer","oapp/index_apc",$url);

    	$url = urlencode($url_new);
		//redirect( site_url("authentication/google_authentication_advance_cash?redirect=$url/?id="."'".$id. "'") );	
		//redirect( $url );
		header('Location: '.$url_new);		
	}


	function newcustomer365() {
		$url = current_url();
		$url_new = str_replace("oapp/newcustomer365","oapp/index_365",$url);


    	$url = urlencode($url_new);
		//redirect( site_url("authentication/google_authentication_advance_cash?redirect=$url/?id="."'".$id. "'") );	
		//redirect( $url );
		header('Location: '.$url_new);		
	}

	function a1newcustomer() {
		$url = current_url();
		$url_new = str_replace("oapp/a1newcustomer","oapp/index_a1",$url);


    	$url = urlencode($url_new);
		//redirect( site_url("authentication/google_authentication_advance_cash?redirect=$url/?id="."'".$id. "'") );	
		//redirect( $url );
		header('Location: '.$url_new);		
	}


	function newcustomer_first_capital($id){
		$url = current_url();
		$url_new = str_replace("oapp/newcustomer_first_capital","oapp/newcustomer_first_capital_form",$url);

    	$url = urlencode($url_new);
		//redirect( site_url("authentication/google_authentication_advance_cash?redirect=$url/?id="."'".$id. "'") );	
		//redirect( $url );
		header('Location: '.$url_new);			
	}

	function existing_first($id){
		$url = current_url();
		$url_new = str_replace("oapp/existing_first/".$id,"oapp/index_first_capital",$url);
		$url = urlencode($url_new);
		//redirect( site_url("authentication/google_authentication_advance_cash?redirect=$url/?id="."'".$id. "'") );	
		//redirect( $url );
		header('Location: '.$url_new ."/?id="."'".$id. "'");			
	}

	

	function existing_nc_fastmoney($id){
		$url = current_url();
		$url_new = str_replace("oapp/existing_nc_fastmoney/".$id,"oapp/index_fastmoney",$url);
		$url = urlencode($url_new);
		//redirect( site_url("authentication/google_authentication_advance_cash?redirect=$url/?id="."'".$id. "'") );	
		//redirect( $url );
		header('Location: '.$url_new ."/?id="."'".$id. "'");			
	}

	function new_customer(){
		$url = current_url();
		
		$url_new = str_replace("new_customer","index_advance",$url);
		$url = urlencode($url_new);
		
		//redirect( site_url("authentication/google_authentication_advance_cash?redirect=$url") );
		//redirect( $url );	
		//echo $url_new;
		header('Location: '.$url_new);			
	}	

	function existing(){
		$o = $this->load->controller("online_application_advance_cash");
		$o->existing();

	}

	function existing_regular(){
		$o = $this->load->controller("online_application_advance_cash");
		$o->existing_regular();

	}

	function apcexisting(){
		$o = $this->load->controller("online_application_advance_planners_credit");
		$o->existing();

	}


	function existing365(){
		$o = $this->load->controller("online_applications_365_credit");
		$o->existing();

	}


	function a1existing(){
		$o = $this->load->controller("online_applications_a1_credit");
		$o->existing();

	}

	function existing_first_capital(){
		$o = $this->load->controller("online_application_1st_capital");
		$o->existing();

	}

	function existing_regular_first(){
		$o = $this->load->controller("online_application_1st_capital");
		$o->existing_regular_first();

	}

	function new_customer_fastmoney(){
		$url = current_url();
		
		$url_new = str_replace("new_customer_fastmoney","index_fastmoney",$url);
		$url = urlencode($url_new);
		
		//redirect( site_url("authentication/google_authentication_advance_cash?redirect=$url") );
		//redirect( $url );	
		//echo $url_new;
		header('Location: '.$url_new);			
	}	

	function existing_fastmoney(){
		
		$o = $this->load->controller("fastmoney_online_application");
		$o->existing();

	}

	

	function get_details_fastmoney_edit($uid, $group)
	{
		//die($uid);
		$uid = trim($this->db->mres($uid));

		if($group == "corporate_borrower1") $borrower_type_id = "2";
		else $borrower_type_id = "1";
		
		//$sql = "SELECT b.*, (SELECT SUM(d.amount - (SELECT IFNULL(SUM(r.principal), 0) FROM repayments r where disbursement_id = d.id AND cheque_dishonour !='1' AND r.deleted = 0)) FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b1 ON ap.borrower_id = b1.id WHERE b1.uid = b.uid AND ap.deleted = 0) as os_loan_amount, (SELECT COUNT(id) FROM applications ap WHERE borrower_id = b.id) as existing_loans FROM borrowers b WHERE uid = '$uid' AND borrower_type_id = '$borrower_type_id' ORDER BY id LIMIT 1";
		// die($sql);

		$sql = "SELECT * FROM fastmoney_borrowers where uid = '$uid'";

		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) > 0)
		{
			
			$r = mysqli_fetch_assoc($query);
			$r['dob'] = feeddate($r['dob']);
			$r['bonus_date'] = feeddate($r['bonus_date']);
			$r['giro_approval_date'] = feeddate($r['giro_approval_date']);
		}
		$sql = "SELECT reason FROM borrowers_rejected WHERE uid = '$uid'";
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r1 = mysqli_fetch_assoc($query);
			$r['rejected'] = "1";
			$r['rejected_reason'] = $r1['reason'];
		}
		
		die(json_encode($r));
	}

	function get_details_advance_cash_edit($uid, $group)
	{
		//die($uid);
		$uid = trim($this->db->mres($uid));

		if($group == "corporate_borrower1") $borrower_type_id = "2";
		else $borrower_type_id = "1";
		
		//$sql = "SELECT b.*, (SELECT SUM(d.amount - (SELECT IFNULL(SUM(r.principal), 0) FROM repayments r where disbursement_id = d.id AND cheque_dishonour !='1' AND r.deleted = 0)) FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b1 ON ap.borrower_id = b1.id WHERE b1.uid = b.uid AND ap.deleted = 0) as os_loan_amount, (SELECT COUNT(id) FROM applications ap WHERE borrower_id = b.id) as existing_loans FROM borrowers b WHERE uid = '$uid' AND borrower_type_id = '$borrower_type_id' ORDER BY id LIMIT 1";
		// die($sql);

		$sql = "SELECT * FROM advance_cash_borrowers where uid = '$uid'";
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			$r['dob'] = feeddate($r['dob']);
			$r['bonus_date'] = feeddate($r['bonus_date']);
			$r['giro_approval_date'] = feeddate($r['giro_approval_date']);
		}
		$sql = "SELECT reason FROM borrowers_rejected WHERE uid = '$uid'";
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r1 = mysqli_fetch_assoc($query);
			$r['rejected'] = "1";
			$r['rejected_reason'] = $r1['reason'];
		}
		
		die(json_encode($r));
	}

	function get_details_fastmoney($uid, $group)
	{
		//die($uid);
		$uid = trim($this->db->mres($uid));

		if($group == "corporate_borrower1") $borrower_type_id = "2";
		else $borrower_type_id = "1";
	
		$sql = "SELECT * FROM borrowers where uid = '$uid'";
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			$r['dob'] = feeddate($r['dob']);
			$r['giro_approval_date'] = feeddate($r['giro_approval_date']);

			$sql = "SELECT * FROM fastmoney_borrowers where uid = '$uid'";
			$query = $this->db->query($sql);
			if(mysqli_num_rows($query) == 1)
			{
				$r1 = mysqli_fetch_assoc($query);
				$r['employment_type'] = $r1['employment_type'];
				$r['borrower1_DID'] = $r1['borrower1_DID'];
				$r['no_of_children'] = $r1['no_of_children'] == '0' ? '' : $r1['no_of_children'];

				$r['site_company'] = $r1['site_company'];
				$r['site_address'] = $r1['site_address'];
				$r['site_phone'] = $r1['site_phone'];
				$r['site_postal'] = $r1['site_postal'];
				$r['purpose'] = $r1['purpose'];
				$r['bonus'] = $r1['bonus'];
				$r['bonus_date'] = $r1['bonus_date'] == '0000-00-00'? '': $r1['bonus_date'];
				$r['bonus_date'] = feeddate($r['bonus_date']);
				$r['unit_no'] = $r1['unit_no'];
				$r['unit_no2'] = $r1['unit_no2'];
				$r['direct_superior'] = $r1['direct_superior'];
				$r['hp'] = $r1['hp'];
				$r['marital_status'] = $r1['marital_status'];
				$r['position_occupation'] = $r1['position_occupation'];
				$r['race'] = $r1['race'];
				$r['designation'] = $r1['designation'];
				


			}

			$r['hand_phone'] = '';
			$r['address1'] = '';

		}

		die(json_encode($r));
		exit;
	}

	function get_details_advance_cash($uid, $group)
	{
		//die($uid);
		$uid = trim($this->db->mres($uid));

		if($group == "corporate_borrower1") $borrower_type_id = "2";
		else $borrower_type_id = "1";
	
		$sql = "SELECT * FROM borrowers where uid = '$uid'";
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			$r['dob'] = feeddate($r['dob']);
			$r['giro_approval_date'] = feeddate($r['giro_approval_date']);

			$sql = "SELECT * FROM advance_cash_borrowers where uid = '$uid'";
			$query = $this->db->query($sql);
			if(mysqli_num_rows($query) == 1)
			{
				$r1 = mysqli_fetch_assoc($query);
				$r['employment_type'] = $r1['employment_type'];
				$r['borrower1_DID'] = $r1['borrower1_DID'];
				$r['no_of_children'] = $r1['no_of_children'] == '0' ? '' : $r1['no_of_children'];

				$r['site_company'] = $r1['site_company'];
				$r['site_address'] = $r1['site_address'];
				$r['site_phone'] = $r1['site_phone'];
				$r['site_postal'] = $r1['site_postal'];
				$r['purpose'] = $r1['purpose'];
				$r['bonus'] = $r1['bonus'];
				$r['bonus_date'] = $r1['bonus_date'] == '0000-00-00'? '': $r1['bonus_date'];
				$r['bonus_date'] = feeddate($r['bonus_date']);
				$r['unit_no'] = $r1['unit_no'];
				$r['unit_no2'] = $r1['unit_no2'];
				$r['direct_superior'] = $r1['direct_superior'];
				$r['hp'] = $r1['hp'];
				$r['marital_status'] = $r1['marital_status'];
				$r['position_occupation'] = $r1['position_occupation'];
				$r['race'] = $r1['race'];
				$r['designation'] = $r1['designation'];
				


			}

			$r['hand_phone'] = '';
			$r['address1'] = '';

		}

		die(json_encode($r));
		exit;
	}

	function print_pdf_gm($id) {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_applications_gm");
		$o->print_pdf($id);
	}

	function online_applications_gm() {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_applications_gm");
		$o->index();
	}

	function index_gm($id='')
	{
		$count = 0;
		
		if (isset($_REQUEST['borrower_id'])) {
			$borrower_id = $_REQUEST['borrower_id'];
		} else {
			$borrower_id = '';
		}
		

		
		if(P('submit') == "Send Application Now")
		{
						
			/*if(!P('amount')){
				$count++;
				flash_message("error", "Loan amount required");
			}*/

			if (P('nok_email')) {
				if (!filter_var(P('nok_email'), FILTER_VALIDATE_EMAIL)) {
					$count++;
					flash_message("error", "Invalid Nok Email");
				}
			} 

			if (P('nok2_email')) {
				if (!filter_var(P('nok2_email'), FILTER_VALIDATE_EMAIL)) {
					$count++;
					flash_message("error", "Invalid Nok2 Email");
				}
			} 


			if (!filter_var(P('email'), FILTER_VALIDATE_EMAIL)) {
				$count++;
				flash_message("error", "Invalid Email");
			}

			
			if(!P('purpose')){
				$count++;
				flash_message("error", "Purpose Of Loan required");
			}

			if(!P('bankrupt')){
				$count++;
				flash_message("error", "Any Bankruptcy required");
			}

			if(!P('crime')){
				$count++;
				flash_message("error", "Have you ever been convicted of a crime before? required");
			}

			//print_r($_POST);
			//exit;

			if(!P('name')){
				$count++;
				flash_message("error", "Name (as in NRIC) required");
			}

			if(!P('uid')){
				$count++;
				flash_message("error", "NRIC / FIN No. required");
			}

			if(!P('country_id')){
				$count++;
				flash_message("error", "Nationality required");
			}

			if(!P('dob')){
				$count++;
				flash_message("error", " Date of Birth required");
			}
			

		 	if(!P('block_address'))
		 	{
				$count++;
				flash_message("error", "Residential Address required");
			}

			if(!P('residential_status'))
		 	{
				$count++;
				flash_message("error", "Residential Status required");
			}
			

			if(!P('residential_type'))
		 	{
				$count++;
				flash_message("error", "Residential Type required");
			}
			
			if(!P('marital_status'))
		 	{
				$count++;
				flash_message("error", "Marital Status required");
			}

			if(!P('education_level'))
		 	{
				$count++;
				flash_message("error", "Highest Education level required");
			}

			if(!P('sms_phone'))
		 	{
				$count++;
				flash_message("error", "Applicant Mobile No required");
			}

			if(!P('next_of_kin'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars required");
			}

			if(!P('nok_name'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Name (as in NRIC ) required");
			}

			
			
			if(!P('nok_block_address'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Residential Address required");
			}

			
			if(!P('nok_relation'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Relationship with Applicant required");
			}

			
			if(!P('nok_sms_phone'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Mobile No required");
			}

			
			if(!P('statement_receipt_sent_to') && !P('statement_receipt_sent_to2') && !P('statement_receipt_sent_to3') )
		 	{
				$count++;
				flash_message("error", "Half Yearly Statement and Repayment Receipt  - to be sent via required");
			}

			if(!P('job_status'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Job Status required");
			}    
			
			if(!P('occupation'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Occupation required");
			} 
			
			if(!P('company'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Company required");
			}

			if(!P('doj'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Date of Joining required");
			}

			/*if(!P('company_address'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Company Address required");
			}*/	
			
			if(!P('direct_superior'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Immdediate Superior Name required");
			}

			if(!P('employee_phone'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Office Contact Number required");
			}

			if (!isset($_REQUEST['borrower_id'])) {


			if(!P('customer_source'))
		 	{
				$count++;
				flash_message("error", "Customer Source required");
			}

			}


			if(!P('customer_due1'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 1 required");
			}

			if(!P('customer_due2'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 2  required");
			}

			if(!P('customer_due3'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 3 required");
			}

			if(!P('customer_due4'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 4 required");
			}

			

			if(!P('question'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - I am still under employment and did .. required");
			}
	
			if ( !P('pay_day') ) {
				$count++;
				flash_message("error", "Payday's on required");
			}

			/*if(!P('outstanding_credit'))
		 	{
				$count++;
				flash_message("error", "Any Outstanding credit card required");
			}*/
			
			if(!P('outstanding_loan'))
		 	{
				$count++;
				flash_message("error", "Outstanding loan required");
			}

			if(P('outstanding_loan') == 'Yes')
		 	{
		 		//print_r("here");
		 		/*if (!$_POST['paymode1']) {
		 			$count++;
					flash_message("error", "Outstanding loan from money lender required");
		 		}*/
				
			}

			$_POST['bonus_on'] = serialize($_POST['bonus_on']);
			$_POST['pay_day'] = serialize($_POST['pay_day']);
			
			//int_r($_POST['bonus_on']);
			//it;

			
			if ($count > 0) {
				die($this->load->view("gm_online_application", $data, true));
			}
			

			if (!empty($_POST['residential_status_other']) && $_POST['residential_status'] == 'Other') {
				$_POST['residential_status'] = "OTHER - " .$_POST['residential_status_other'];
			}

			if (!empty($_POST['nok_residential_status_other']) && $_POST['nok_residential_status'] == 'Other') {
				$_POST['nok_residential_status'] = "OTHER - " .$_POST['nok_residential_status_other'];
			}

			if (!empty($_POST['nok2_residential_status_other']) && $_POST['nok2_residential_status'] == 'Other') {
				$_POST['nok2_residential_status'] = "OTHER - " .$_POST['nok2_residential_status_other'];
			}

			if (!empty($_POST['nok2_other_reason_1']) && $_POST['nok2_relation'] == 'Other') {
				$_POST['nok2_relation'] = "OTHER - " .$_POST['nok2_other_reason_1'];

			}

			if (!empty($_POST['unit_address_1']) && !empty($_POST['unit_address_2']) ) {
				$_POST['unit_address'] =  "#". $_POST ['unit_address_1'] . "-" .$_POST['unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Unit Address is required");
			}

			if (!empty($_POST['company_unit_address_1']) && !empty($_POST['company_unit_address_2']) ) {
				$_POST['company_unit_address'] =  "#". $_POST['company_unit_address_1'] . "-" . $_POST['company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Company Unit Address is required");
			}

			if (!empty($_POST['nok_unit_address_1']) && !empty($_POST['nok_unit_address_2']) ) {
				$_POST['nok_unit_address'] =  "#". $_POST['nok_unit_address_1'] . "-" .$_POST['nok_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok Unit Address is required");
			}

			if (!empty($_POST['nok_company_unit_address_1']) && !empty($_POST['nok_company_unit_address_2'])) {
				$_POST['nok_company_unit_address'] =  "#". $_POST['nok_company_unit_address_1'] . "-" . $_POST['nok_company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok Company Unit Address is required");
			}


			if (!empty($_POST['nok2_unit_address_1']) && !empty($_POST['nok2_unit_address_2'])) {
				$_POST['nok2_unit_address'] =  "#". $_POST['nok2_unit_address_1'] . "-" . $_POST['nok2_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok2 Unit Address is required");
			}

			if (!empty($_POST['nok2_company_unit_address_1']) && !empty($_POST['nok2_company_unit_address_2'])) {
				$_POST['nok2_company_unit_address'] =  "#". $_POST['nok2_company_unit_address_1'] . "-" . $_POST['nok2_company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok2 Company Unit Address is required");
			}


			

			

			
			//print_r($_POST['dependants']);
			//exit;
			/*
			bonus 1 - Yes
			      2 - No
			 */
			
			//$_POST['date'] = date();
			
			$status = 0; // 0 - Pending by default

			if(!count($_SESSION['app_messages']['error']))
			{

				/*if (P('nok_relation') == 'Other') {
					$_POST['nok_relation'] = $_POST['other_reason_1'];
				}
				if (P('nok_relation_2') == 'Other') {
					$_POST['nok_relation_2'] = $_POST['other_reason_2'];
				}*/
				if (P('edit_id')) {

				$insert_fields = array(
					'id',
					'name',
					'uid',
					'country_id',
					'dob',
					'pincode',
					'block_address',
					'unit_address',
					'residential_status',
					'residential_type',
					'marital_status',
					'education_level',
					'sms_phone',
					'home_phone',
					'work_phone',
					'email',
					'job_status',
					'occupation',
					'doj',
					'company',
					'company_postal',
					'company_block_address',
					'company_unit_address',
					'pay_day',
					'other_incoming_funds',
					'direct_superior',
					'employee_phone',
					'question',
					'amount',
					'loan_duration',
					'purpose',
					'purpose_others',
					'bankrupt',
					'bankrupt_details',
					'crime',
					'crime_details',
					'outstanding_loan',
					'next_of_kin',
					'nok_name',
					'nok_uid',
					'country_id_2',
					'nok_dob',
					'nok_marital_status',
					'nok_postal',
					'nok_block_address',
					'nok_unit_address',
					'nok_residential_status',
					'nok_residential_type',
					'nok_relation',
					'nok_email',
					'nok_sms_phone',
					'nok_home_phone',
					'nok_work_phone',
					'nok_job_status',
					'nok_occupation',
					'nok_company',
					'nok_company_address',
					'nok_company_postal',
					'nok_company_block_address',
					'nok_company_unit_address',
					'nok2_name',
					'nok2_uid',
					'country_id_3',
					'nok2_dob',
					'nok2_marital_status',
					'nok2_postal',
					'nok2_block_address',
					'nok2_unit_address',
					'nok2_residential_status',
					'nok2_residential_type',
					'nok2_relation',
					'nok2_email',
					'nok2_sms_phone',
					'nok2_home_phone',
					'nok2_work_phone',
					'nok2_job_status',
					'nok2_occupation',
					'nok2_company',
					'nok2_company_address',
					'nok2_company_postal',
					'nok2_company_block_address',
					'nok2_company_unit_address',
					'statement_receipt_sent_to',
					'statement_receipt_sent_to2',
					'statement_receipt_sent_to3',	
					'company_address',		
					'customer_due1',
					'customer_due2',
					'customer_due3',
					'customer_due4',
					'dependants',
					'other_reason_1'
					);

			    } else {
			    	$insert_fields = array(
						'name',
						'uid',
						'country_id',
						'dob',
						'pincode',
						'block_address',
						'unit_address',
						'residential_status',
						'residential_type',
						'marital_status',
						'education_level',
						'sms_phone',
						'home_phone',
						'work_phone',
						'email',
						'job_status',
						'occupation',
						'doj',
						'company',
						'company_postal',
						'company_block_address',
						'company_unit_address',
						'pay_day',
						'other_incoming_funds',
						'direct_superior',
						'employee_phone',
						'question',
						'amount',
						'loan_duration',
						'purpose',
						'purpose_others',
						'bankrupt',
						'bankrupt_details',
						'crime',
						'crime_details',
						'outstanding_loan',
						'next_of_kin',
						'nok_name',
						'nok_uid',
						'country_id_2',
						'nok_dob',
						'nok_marital_status',
						'nok_postal',
						'nok_block_address',
						'nok_unit_address',
						'nok_residential_status',
						'nok_residential_type',
						'nok_relation',
						'nok_email',
						'nok_sms_phone',
						'nok_home_phone',
						'nok_work_phone',
						'nok_job_status',
						'nok_occupation',
						'nok_company',
						'nok_company_address',
						'nok_company_postal',
						'nok_company_block_address',
						'nok_company_unit_address',
						'nok2_name',
						'nok2_uid',
						'country_id_3',
						'nok2_dob',
						'nok2_marital_status',
						'nok2_postal',
						'nok2_block_address',
						'nok2_unit_address',
						'nok2_residential_status',
						'nok2_residential_type',
						'nok2_relation',
						'nok2_email',
						'nok2_sms_phone',
						'nok2_home_phone',
						'nok2_work_phone',
						'nok2_job_status',
						'nok2_occupation',
						'nok2_company',
						'nok2_company_address',
						'nok2_company_postal',
						'nok2_company_block_address',
						'nok2_company_unit_address',
												
						'statement_receipt_sent_to',
						'statement_receipt_sent_to2',
						'statement_receipt_sent_to3',
												
						'company_address',
						
						'customer_due1',
						'customer_due2',
						'customer_due3',
						'customer_due4',
						'dependants',
						'other_reason_1'
												
					);
			    }
				#Insert values for borrowers
				$update_values = array();
		
				foreach($insert_fields as $f)
				{
					if($f == 'dob'){
						$v = $insert_values[] = $this->db->mres(iso_date(P('dob'), get_option('date_input_format' , '%d/%m/%Y')));
					}  else if ($f == 'nok_dob') {
						$v = $insert_values[] = $this->db->mres(iso_date(P('nok_dob'), get_option('date_input_format' , '%d/%m/%Y')));
					} else if ($f == 'nok2_dob') {
						$v = $insert_values[] = $this->db->mres(iso_date(P('nok2_dob'), get_option('date_input_format' , '%d/%m/%Y')));
					}
					else{
						 $v = $insert_values[] = $this->db->mres(P($f));

					}
			
					
					$update_values[] = $f." = '$v'";
				}
			
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);
				
				
				$sql = "INSERT INTO gm_borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
			
				//flash_message("info", $sql);
				$sql_temp = "set sql_mode = '';";
				$result = $this->db->query($sql_temp);
			
				if($this->db->query($sql) === TRUE){
					$borrower_id = $this->db->get_first("SELECT id FROM gm_borrowers WHERE uid = '".$this->db->mres(P('uid'))."'");
					
					
				}

				else
					die("Could not create borrower entry - ".$this->db->error_message());

				$today = date("Y-m-d H:i:s");

				$date = $this->db->mres(iso_date(P('date'), get_option('date_input_format' , '%d/%m/%Y')));

				
				//$date = $this->db->mres(iso_date($today, get_option('date_input_format' , '%d/%m/%Y')));
				
				$fi_paymode = array($_POST['paymode1'],
					$_POST['paymode2'],
					$_POST['paymode3'],
					$_POST['paymode4'],
					$_POST['paymode5'],
					$_POST['paymode6'],
					$_POST['paymode7'],
					$_POST['paymode8']);
				$fi = $this->db->mres(serialize(array('loandate' => $_POST['fi_loandate'], 'moneylender' => $_POST['fi_moneylender'], 'loanamount' => $_POST['fi_loanamount']
					,
					'paymode' => $_POST['fi_paymode'],'outstanding_loan' => $_POST['fi_outloan'])));
				
				$customer_source = $_POST['customer_source'];


				$application_created_date = $today;
				if (P('edit_id')) {
					$online_application_data = array(
					//'id' => P('edit_id'),
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'agent_id' => P('agent_id'),
				    'amount' => P('amount'),
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'status' => $status,
					
					'updated_at' => $application_created_date,
					
					);

					if($this->db->update_record("online_applications_gm", 
						$online_application_data,'id='.P('edit_id')))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/online_applications_gm?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (Edit) - ".$this->db->error_message());
					}
					
				} else {
					
					$online_application_data = array(
					
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'surety_id' => $surety_id,
					'agent_id' => P('agent_id'),
					'amount' => P('amount'), 
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'status' => $status,
					
					'created_at' => $application_created_date,
					
					
					);

					if($this->db->insert("online_applications_gm", $online_application_data,true))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/online_applications_gm?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (New) - ".$this->db->error_message());
					}
				}

			}
		}

		if ($borrower_id != '') {
			 $rs1 = $this->db->query("SELECT * FROM gm_borrowers WHERE id = '$borrower_id'");
			   
			 if(mysqli_num_rows($rs1) == 0) {
			 	 $rs1 = $this->db->query("SELECT * FROM borrowers WHERE id = '$borrower_id'");
			 }   

			        if(mysqli_num_rows($rs1) == 1) {

			            $u_record = mysqli_fetch_array($rs1);
			            $sql = "SELECT name FROM borrowers WHERE uid = '". $u_record['uid'] ."'";
			            $borrower_name = $this->db->get_first($sql);
			            $remove[] = "'";
			            $uid = str_replace( $remove, "", $u_record['uid'] );
			            $amount_val = $u_record['amount'];
			           
			            $_POST['annual_income'] =  $u_record['annual_income'];
			            $_POST['direct_superior'] = $u_record['direct_superior'];
			            $_POST['position_occupation'] =  $u_record['position_occupation'];
			            $_POST['pay_day'] =  unserialize($u_record['pay_day']);
			            $_POST['bonus'] =  $u_record['bonus'];
			            $_POST['bonus_on'] =  unserialize($u_record['bonus_on']);
			            $_POST['employee_phone'] = $u_record['employee_phone'];
			            $_POST['monthly_income'] =  $u_record['monthly_income'];
			            $_POST['nok_name'] = $u_record['nok_name'];
			            $nok_relationship_1 = $u_record['nok_relation'];
			            $_POST['nok_contact'] = $u_record['nok_contact'];
			            $_POST['nok_name_2'] = $u_record['nok_name_2'];
			            $nok_relationship_2 = $u_record['nok_relation_2'];
			            $_POST['nok_contact_2'] = $u_record['nok_contact_2'];
			            $_POST['no_of_children'] = $u_record['no_of_children'];
			            $marital_status = $u_record['marital_status'];
			            $residential_type = $u_record['residential_type'];
			            $residential_status = $u_record['residential_status'];
			            $_POST['block_address'] = $u_record['block_address'];
			            $_POST['street_address'] = $u_record['street_address'];
			            $_POST['unit_address'] = $u_record['unit_address'];
			            $_POST['postal'] = $u_record['postal'];
			            $_POST['phone_no_1'] = $u_record['phone_no_1'];
			            $_POST['phone_no_1_type'] = $u_record['phone_no_1_type'];
			            $_POST['phone_no_2'] = $u_record['phone_no_2'];
			            $_POST['phone_no_2_type'] =$u_record['phone_no_2_type'];
			            $purpose = $u_record['purpose'];
			            $_POST['employee_year'] = $u_record['employee_year'];
			            $_POST['employee_month'] =$u_record['employee_month'];
			            $_POST['outstanding_credit'] = $u_record['outstanding_credit'];
			            $_POST['total_repayment_amount'] =$u_record['total_repayment_amount'];
			            $_POST['other_reason_1'] = $u_record['other_reason_1'];
			            $_POST['other_reason_2'] =$u_record['other_reason_2'];
			            $_POST['outstanding_loan'] =$u_record['outstanding_loan'];

			            $result =explode("-", $u_record['unit_address']);
			             $_POST['unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['unit_address_2'] = $result[1];

						$result =explode("-", $u_record['company_unit_address']);
			            
			            $_POST['company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['company_unit_address_2'] = $result[1];


		             	$_POST['name'] = $u_record['name'];
						$_POST['uid'] = $u_record['uid'];
						$_POST['country_id'] = $u_record['country_id'];
						$_POST['dob'] = $u_record['dob'];
						$_POST['pincode'] = $u_record['pincode'];
						$_POST['block_address'] = $u_record['block_address'];
						$_POST['unit_address'] = $u_record['unit_address'];
						$_POST['residential_status'] = $u_record['residential_status'];
						$_POST['residential_type'] = $u_record['residential_type'];
						$_POST['marital_status'] = $u_record['marital_status'];
						$_POST['education_level'] = $u_record['education_level'];
						$_POST['sms_phone'] = $u_record['sms_phone'];
						$_POST['home_phone'] = $u_record['home_phone'];
						$_POST['work_phone'] = $u_record['work_phone'];
						$_POST['email'] = $u_record['email'];
						$_POST['job_status'] = $u_record['job_status'];
						$_POST['occupation'] = $u_record['occupation'];
						$_POST['doj'] = $u_record['doj'];
						$_POST['company'] = $u_record['company'];
						$_POST['company_postal'] = $u_record['company_postal'];
						$_POST['company_block_address'] = $u_record['company_block_address'];
						$_POST['company_unit_address'] = $u_record['company_unit_address'];
						$_POST['pay_day'] = $u_record['pay_day'];
						$_POST['other_incoming_funds'] = $u_record['other_incoming_funds'];
						$_POST['direct_superior'] = $u_record['direct_superior'];
						$_POST['employee_phone'] = $u_record['employee_phone'];
						$_POST['question'] = $u_record['question'];
						//$_POST['amount'] = $u_record['amount'];
						//$_POST['loan_duration'] = $u_record['loan_duration'];
						//$_POST['purpose'] = $u_record['purpose'];
						//$_POST['purpose_others'] = $u_record['purpose_others'];
						//$_POST['bankrupt'] = $u_record['bankrupt'];
						//$_POST['bankrupt_details'] = $u_record['bankrupt_details'];
						//$_POST['crime'] = $u_record['crime'];
						//$_POST['crime_details'] = $u_record['crime_details'];
						$_POST['outstanding_loan'] = $u_record['outstanding_loan'];
						$_POST['next_of_kin'] = $u_record['next_of_kin'];
						$_POST['nok_name'] = $u_record['nok_name'];
						$_POST['nok_uid'] = $u_record['nok_uid'];
						$_POST['country_id_2'] = $u_record['country_id_2'];
						$_POST['nok_dob'] = $u_record['nok_dob'];
						$_POST['nok_marital_status'] = $u_record['nok_marital_status'];
						$_POST['nok_postal'] = $u_record['nok_postal'];
						$_POST['nok_block_address'] = $u_record['nok_block_address'];
						$_POST['nok_unit_address'] = $u_record['nok_unit_address'];
						$result =explode("-", $u_record['nok_unit_address']);
			            
			            $_POST['nok_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_unit_address_2'] = $result[1];

						$_POST['nok_residential_status'] = $u_record['nok_residential_status'];
						$_POST['nok_residential_type'] = $u_record['nok_residential_type'];
						$_POST['nok_relation'] = $u_record['nok_relation'];
						$_POST['nok_email'] = $u_record['nok_email'];
						$_POST['nok_sms_phone'] = $u_record['nok_sms_phone'];
						$_POST['nok_home_phone'] = $u_record['nok_home_phone'];
						$_POST['nok_work_phone'] = $u_record['nok_work_phone'];
						$_POST['nok_job_status'] = $u_record['nok_job_status'];
						$_POST['nok_occupation'] = $u_record['nok_occupation'];
						$_POST['nok_company'] = $u_record['nok_company'];
						$_POST['nok_company_address'] = $u_record['nok_company_address'];

						$result =explode("-", $u_record['nok_company_unit_address']);
			          
			            $_POST['nok_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_company_unit_address_2'] = $result[1];

						$_POST['nok_company_postal'] = $u_record['nok_company_postal'];
						$_POST['nok_company_block_address'] = $u_record['nok_company_block_address'];
						$_POST['nok_company_unit_address'] = $u_record['nok_company_unit_address'];
						$_POST['nok2_name'] = $u_record['nok2_name'];
						$_POST['nok2_uid'] = $u_record['nok2_uid'];
						$_POST['country_id_3'] = $u_record['country_id_3'];
						$_POST['nok2_dob'] = $u_record['nok2_dob'];
						$_POST['nok2_marital_status'] = $u_record['nok2_marital_status'];
						$_POST['nok2_postal'] = $u_record['nok2_postal'];
						$_POST['nok2_block_address'] = $u_record['nok2_block_address'];
						$_POST['nok2_unit_address'] = $u_record['nok2_unit_address'];
						$_POST['nok2_residential_status'] = $u_record['nok2_residential_status'];
						$_POST['nok2_residential_type'] = $u_record['nok2_residential_type'];
						$_POST['nok2_relation'] = $u_record['nok2_relation'];
						$_POST['nok2_email'] = $u_record['nok2_email'];
						$_POST['nok2_sms_phone'] = $u_record['nok2_sms_phone'];
						$_POST['nok2_home_phone'] = $u_record['nok2_home_phone'];
						$_POST['nok2_work_phone'] = $u_record['nok2_work_phone'];
						$_POST['nok2_job_status'] = $u_record['nok2_job_status'];
						$_POST['nok2_occupation'] = $u_record['nok2_occupation'];
						$_POST['nok2_company'] = $u_record['nok2_company'];
						$_POST['nok2_company_address'] = $u_record['nok2_company_address'];
						$_POST['nok2_company_postal'] = $u_record['nok2_company_postal'];
						$_POST['nok2_company_block_address'] = $u_record['nok2_company_block_address'];
						$_POST['nok2_company_unit_address'] = $u_record['nok2_company_unit_address'];
												
						$_POST['statement_receipt_sent_to'] = $u_record['statement_receipt_sent_to'];						
						$_POST['company_address'] = $u_record['company_address'];
						$_POST['customer_due1'] = $u_record['customer_due1'];
						$_POST['customer_due2'] = $u_record['customer_due2'];
						$_POST['customer_due3'] = $u_record['customer_due3'];
						$_POST['customer_due4'] = $u_record['customer_due4'];
						$_POST['dependants'] = $u_record['dependants'];
						

						//$fi_val = $u_record['financial_information'];

			        }
		}

		if(!empty($id)) {
    
			    $edit_id_val = $id;
			    $_POST['edit_id_val'] = $id;

			    $sql = "SELECT * FROM online_applications_gm WHERE id = $edit_id_val";

			    $rs = $this->db->query($sql);
			    
			    if(mysqli_num_rows($rs) == 1) {
			    	
			        $u_record = mysqli_fetch_array($rs);
			        $date=date_create($u_record['date']);
			        $_POST['date_val']= date_format($date,"d-m-Y");
			        $borrower_id = $u_record['borrower_id'];
		         	$_POST['borrower_id'] = $borrower_id;
		         	$_POST['customer_source'] = $u_record['customer_source'];

			        $fi_valule =  stripcslashes($u_record['financial_information'] );     
			        $rs1 = $this->db->query("SELECT * FROM gm_borrowers WHERE id = '$borrower_id'");
			      
			        if(mysqli_num_rows($rs1) == 1) {

			            $u_record = mysqli_fetch_array($rs1);
			            $sql = "SELECT name FROM borrowers WHERE uid = '". $u_record['uid'] ."'";
			            $borrower_name = $this->db->get_first($sql);
			            $remove[] = "'";
			            $uid = str_replace( $remove, "", $u_record['uid'] );
			            $amount_val = $u_record['amount'];
			           
			            $_POST['annual_income'] =  $u_record['annual_income'];
			            $_POST['direct_superior'] = $u_record['direct_superior'];
			            $_POST['position_occupation'] =  $u_record['position_occupation'];
			            $_POST['pay_day'] =  unserialize($u_record['pay_day']);
			            $_POST['bonus'] =  $u_record['bonus'];
			            $_POST['bonus_on'] =  unserialize($u_record['bonus_on']);
			            $_POST['employee_phone'] = $u_record['employee_phone'];
			            $_POST['monthly_income'] =  $u_record['monthly_income'];
			            $_POST['nok_name'] = $u_record['nok_name'];
			            $nok_relationship_1 = $u_record['nok_relation'];
			            $_POST['nok_contact'] = $u_record['nok_contact'];
			            $_POST['nok_name_2'] = $u_record['nok_name_2'];
			            $nok_relationship_2 = $u_record['nok_relation_2'];
			            $_POST['nok_contact_2'] = $u_record['nok_contact_2'];
			            $_POST['no_of_children'] = $u_record['no_of_children'];
			            $marital_status = $u_record['marital_status'];
			            $residential_type = $u_record['residential_type'];
			            $residential_status = $u_record['residential_status'];
			            $_POST['block_address'] = $u_record['block_address'];
			            $_POST['street_address'] = $u_record['street_address'];
			            
			            $result =explode("-", $u_record['unit_address']);
			            
			            $_POST['unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['unit_address_2'] = $result[1];


			            $_POST['postal'] = $u_record['postal'];
			            $_POST['phone_no_1'] = $u_record['phone_no_1'];
			            $_POST['phone_no_1_type'] = $u_record['phone_no_1_type'];
			            $_POST['phone_no_2'] = $u_record['phone_no_2'];
			            $_POST['phone_no_2_type'] =$u_record['phone_no_2_type'];
			            $purpose = $u_record['purpose'];
			            $_POST['employee_year'] = $u_record['employee_year'];
			            $_POST['employee_month'] =$u_record['employee_month'];
			            $_POST['outstanding_credit'] = $u_record['outstanding_credit'];
			            $_POST['total_repayment_amount'] =$u_record['total_repayment_amount'];
			            $_POST['other_reason_1'] = $u_record['other_reason_1'];
			            $_POST['other_reason_2'] =$u_record['other_reason_2'];
			            $_POST['outstanding_loan'] =$u_record['outstanding_loan'];

		             	$_POST['name'] = $u_record['name'];
						$_POST['uid'] = $u_record['uid'];
						$_POST['country_id'] = $u_record['country_id'];
						//$_POST['dob'] = $u_record['dob'];
						$date=date_create($u_record['dob']);
			        $_POST['dob']= date_format($date,"d-m-Y");
						$_POST['pincode'] = $u_record['pincode'];
						$_POST['block_address'] = $u_record['block_address'];
						$_POST['unit_address'] = $u_record['unit_address'];
						$_POST['residential_status'] = $u_record['residential_status'];
						$_POST['residential_type'] = $u_record['residential_type'];
						$_POST['marital_status'] = $u_record['marital_status'];
						$_POST['education_level'] = $u_record['education_level'];
						$_POST['sms_phone'] = $u_record['sms_phone'];
						$_POST['home_phone'] = $u_record['home_phone'];
						$_POST['work_phone'] = $u_record['work_phone'];
						$_POST['email'] = $u_record['email'];
						$_POST['job_status'] = $u_record['job_status'];
						$_POST['occupation'] = $u_record['occupation'];
						$_POST['doj'] = $u_record['doj'];
						$_POST['company'] = $u_record['company'];
						$_POST['company_postal'] = $u_record['company_postal'];
						$_POST['company_block_address'] = $u_record['company_block_address'];
						$_POST['company_unit_address'] = $u_record['company_unit_address'];

						$result =explode("-", $u_record['company_unit_address']);
			            
			            $_POST['company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['company_unit_address_2'] = $result[1];

						$_POST['pay_day'] = $u_record['pay_day'];
						$_POST['other_incoming_funds'] = $u_record['other_incoming_funds'];
						$_POST['direct_superior'] = $u_record['direct_superior'];
						$_POST['employee_phone'] = $u_record['employee_phone'];
						$_POST['question'] = $u_record['question'];
						$_POST['amount'] = $u_record['amount'];
						$_POST['loan_duration'] = $u_record['loan_duration'];
						$_POST['purpose'] = $u_record['purpose'];
						$_POST['purpose_others'] = $u_record['purpose_others'];
						$_POST['bankrupt'] = $u_record['bankrupt'];
						$_POST['bankrupt_details'] = $u_record['bankrupt_details'];
						$_POST['crime'] = $u_record['crime'];
						$_POST['crime_details'] = $u_record['crime_details'];
						$_POST['outstanding_loan'] = $u_record['outstanding_loan'];
						$_POST['next_of_kin'] = $u_record['next_of_kin'];
						$_POST['nok_name'] = $u_record['nok_name'];
						$_POST['nok_uid'] = $u_record['nok_uid'];
						$_POST['country_id_2'] = $u_record['country_id_2'];

						$date=date_create($u_record['nok_dob']);
			        $_POST['nok_dob']= date_format($date,"d-m-Y");
						//$_POST['nok_dob'] = $u_record['nok_dob'];
						$_POST['nok_marital_status'] = $u_record['nok_marital_status'];
						$_POST['nok_postal'] = $u_record['nok_postal'];
						$_POST['nok_block_address'] = $u_record['nok_block_address'];
						$_POST['nok_unit_address'] = $u_record['nok_unit_address'];

						$result =explode("-", $u_record['nok_unit_address']);
			            
			            $_POST['nok_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_unit_address_2'] = $result[1];

						$_POST['nok_residential_status'] = $u_record['nok_residential_status'];
						$_POST['nok_residential_type'] = $u_record['nok_residential_type'];
						$_POST['nok_relation'] = $u_record['nok_relation'];
						$_POST['nok_email'] = $u_record['nok_email'];
						$_POST['nok_sms_phone'] = $u_record['nok_sms_phone'];
						$_POST['nok_home_phone'] = $u_record['nok_home_phone'];
						$_POST['nok_work_phone'] = $u_record['nok_work_phone'];
						$_POST['nok_job_status'] = $u_record['nok_job_status'];
						$_POST['nok_occupation'] = $u_record['nok_occupation'];
						$_POST['nok_company'] = $u_record['nok_company'];
						$_POST['nok_company_address'] = $u_record['nok_company_address'];
						$_POST['nok_company_postal'] = $u_record['nok_company_postal'];
						$_POST['nok_company_block_address'] = $u_record['nok_company_block_address'];
						$_POST['nok_company_unit_address'] = $u_record['nok_company_unit_address'];

						$result =explode("-", $u_record['nok_company_unit_address']);
			            
			            $_POST['nok_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_company_unit_address_2'] = $result[1];

						$_POST['nok2_name'] = $u_record['nok2_name'];
						$_POST['nok2_uid'] = $u_record['nok2_uid'];
						$_POST['country_id_3'] = $u_record['country_id_3'];
						//$_POST['nok2_dob'] = $u_record['nok2_dob'];

						$date=date_create($u_record['nok2_dob']);
			        $_POST['nok2_dob']= date_format($date,"d-m-Y");
					

						$_POST['nok2_marital_status'] = $u_record['nok2_marital_status'];
						$_POST['nok2_postal'] = $u_record['nok2_postal'];
						$_POST['nok2_block_address'] = $u_record['nok2_block_address'];
						$_POST['nok2_unit_address'] = $u_record['nok2_unit_address'];

						$result =explode("-", $u_record['nok2_unit_address']);
			            
			            $_POST['nok2_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok2_unit_address_2'] = $result[1];

						$_POST['nok2_residential_status'] = $u_record['nok2_residential_status'];
						$_POST['nok2_residential_type'] = $u_record['nok2_residential_type'];
						$_POST['nok2_relation'] = $u_record['nok2_relation'];
						$_POST['nok2_email'] = $u_record['nok2_email'];
						$_POST['nok2_sms_phone'] = $u_record['nok2_sms_phone'];
						$_POST['nok2_home_phone'] = $u_record['nok2_home_phone'];
						$_POST['nok2_work_phone'] = $u_record['nok2_work_phone'];
						$_POST['nok2_job_status'] = $u_record['nok2_job_status'];
						$_POST['nok2_occupation'] = $u_record['nok2_occupation'];
						$_POST['nok2_company'] = $u_record['nok2_company'];
						$_POST['nok2_company_address'] = $u_record['nok2_company_address'];
						$_POST['nok2_company_postal'] = $u_record['nok2_company_postal'];
						$_POST['nok2_company_block_address'] = $u_record['nok2_company_block_address'];
						$_POST['nok2_company_unit_address'] = $u_record['nok2_company_unit_address'];

						$result =explode("-", $u_record['nok2_company_unit_address']);
			            
			            $_POST['nok2_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok2_company_unit_address_2'] = $result[1];

												
						$_POST['statement_receipt_sent_to'] = $u_record['statement_receipt_sent_to'];						
						$_POST['company_address'] = $u_record['company_address'];
						$_POST['customer_due1'] = $u_record['customer_due1'];
						$_POST['customer_due2'] = $u_record['customer_due2'];
						$_POST['customer_due3'] = $u_record['customer_due3'];
						$_POST['customer_due4'] = $u_record['customer_due4'];
						$_POST['dependants'] = $u_record['dependants'];

						$_POST['hid_residential_status'] = $_POST['residential_status'];

						if (strpos($_POST['hid_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_residential_status']);

						    $_POST['residential_status_other'] = ltrim($result[1]," ");
						    $_POST['residential_status'] = "Other_Selected";
						}

						$_POST['hid_nok_residential_status'] = $_POST['nok_residential_status'];

						if (strpos($_POST['nok_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok_residential_status']);

							$_POST['nok_residential_status_other'] = ltrim($result[1]," ");
						    $_POST['nok_residential_status'] = "Nok_Other_Selected";
						}

						$_POST['hid_nok2_residential_status'] = $_POST['nok2_residential_status'];

						if (strpos($_POST['nok2_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok2_residential_status']);

						    $_POST['nok2_residential_status_other'] = ltrim($result[1]," ");
						    $_POST['nok2_residential_status'] = "Nok2_Other";
						}

						$_POST['hid_nok2_relation'] = $_POST['nok2_relation'];

						if (strpos($_POST['nok2_relation'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok2_relation']);

							$_POST['nok2_other_reason_1'] = ltrim($result[1]," ");
						    $_POST['nok2_relation'] = "Nok2_Relation_Other";
						}

						$fi_val = $u_record['financial_information'];

			        }

			    }

			    $fi_val =unserialize($fi_valule);
			    $_POST['fi_loandate'] = $fi_val['loandate'];
			    $_POST['fi_moneylender'] = $fi_val['moneylender'];
			    $_POST['fi_loanamount'] = $fi_val['loanamount'];
			    $_POST['fi_outloan'] = $fi_val['outstanding_loan'];


			  

		}

		die($this->load->view("gm_online_application", $data, true));
	}

	function home_gm(){
		$o = $this->load->controller("online_applications_gm");
		$o->home();
	}

	function gmnewcustomer() {
		$url = current_url();
		$url_new = str_replace("oapp/gmnewcustomer","oapp/index_gm",$url);

    	$url = urlencode($url_new);
		//redirect( site_url("authentication/google_authentication_advance_cash?redirect=$url/?id="."'".$id. "'") );	
		//redirect( $url );
		header('Location: '.$url_new);		
	}

	function gmexisting(){
		$o = $this->load->controller("online_applications_gm");
		$o->existing();

	}

	function print_pdf_fortune($id) {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_applications_fortune_credit");
		$o->print_pdf($id);
	}

	function online_applications_fortune_credit() {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_applications_fortune_credit");
		$o->index();
	}

	function index_fortune($id='')
	{
		$count = 0;
		
		if (isset($_REQUEST['borrower_id'])) {
			$borrower_id = $_REQUEST['borrower_id'];
		} else {
			$borrower_id = '';
		}
		

		
		if(P('submit') == "Send Application Now")
		{
						
			/*if(!P('amount')){
				$count++;
				flash_message("error", "Loan amount required");
			}*/

			if (P('nok_email')) {
				if (!filter_var(P('nok_email'), FILTER_VALIDATE_EMAIL)) {
					$count++;
					flash_message("error", "Invalid Nok Email");
				}
			} 

			if (P('nok2_email')) {
				if (!filter_var(P('nok2_email'), FILTER_VALIDATE_EMAIL)) {
					$count++;
					flash_message("error", "Invalid Nok2 Email");
				}
			} 


			if (!filter_var(P('email'), FILTER_VALIDATE_EMAIL)) {
				$count++;
				flash_message("error", "Invalid Email");
			}

			
			if(!P('purpose')){
				$count++;
				flash_message("error", "Purpose Of Loan required");
			}

			if(!P('bankrupt')){
				$count++;
				flash_message("error", "Any Bankruptcy required");
			}

			if(!P('crime')){
				$count++;
				flash_message("error", "Have you ever been convicted of a crime before? required");
			}

			//print_r($_POST);
			//exit;

			if(!P('name')){
				$count++;
				flash_message("error", "Name (as in NRIC) required");
			}

			if(!P('uid')){
				$count++;
				flash_message("error", "NRIC / FIN No. required");
			}

			if(!P('country_id')){
				$count++;
				flash_message("error", "Nationality required");
			}

			if(!P('dob')){
				$count++;
				flash_message("error", " Date of Birth required");
			}
			

		 	if(!P('block_address'))
		 	{
				$count++;
				flash_message("error", "Residential Address required");
			}

			if(!P('residential_status'))
		 	{
				$count++;
				flash_message("error", "Residential Status required");
			}
			

			if(!P('residential_type'))
		 	{
				$count++;
				flash_message("error", "Residential Type required");
			}
			
			if(!P('marital_status'))
		 	{
				$count++;
				flash_message("error", "Marital Status required");
			}

			if(!P('education_level'))
		 	{
				$count++;
				flash_message("error", "Highest Education level required");
			}

			if(!P('sms_phone'))
		 	{
				$count++;
				flash_message("error", "Applicant Mobile No required");
			}

			if(!P('next_of_kin'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars required");
			}

			if(!P('nok_name'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Name (as in NRIC ) required");
			}

			
			
			if(!P('nok_block_address'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Residential Address required");
			}

			
			if(!P('nok_relation'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Relationship with Applicant required");
			}

			
			if(!P('nok_sms_phone'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Mobile No required");
			}

			
			if(!P('statement_receipt_sent_to') && !P('statement_receipt_sent_to2') && !P('statement_receipt_sent_to3') )
		 	{
				$count++;
				flash_message("error", "Half Yearly Statement and Repayment Receipt  - to be sent via required");
			}

			if(!P('job_status'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Job Status required");
			}    
			
			if(!P('occupation'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Occupation required");
			} 
			
			if(!P('company'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Company required");
			}

			if(!P('doj'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Date of Joining required");
			}

			/*if(!P('company_address'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Company Address required");
			}*/	
			
			if(!P('direct_superior'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Immdediate Superior Name required");
			}

			if(!P('employee_phone'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Office Contact Number required");
			}

			if (!isset($_REQUEST['borrower_id'])) {

				if(!P('customer_source'))
			 	{
					$count++;
					flash_message("error", "Customer Source required");
				}

			}


			if(!P('customer_due1'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 1 required");
			}

			if(!P('customer_due2'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 2  required");
			}

			if(!P('customer_due3'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 3 required");
			}

			if(!P('customer_due4'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 4 required");
			}

			

			if(!P('question'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - I am still under employment and did .. required");
			}
	
			if ( !P('pay_day') ) {
				$count++;
				flash_message("error", "Payday's on required");
			}

			/*if(!P('outstanding_credit'))
		 	{
				$count++;
				flash_message("error", "Any Outstanding credit card required");
			}*/
			
			if(!P('outstanding_loan'))
		 	{
				$count++;
				flash_message("error", "Outstanding loan required");
			}

			if(P('outstanding_loan') == 'Yes')
		 	{
		 		//print_r("here");
		 		/*if (!$_POST['paymode1']) {
		 			$count++;
					flash_message("error", "Outstanding loan from money lender required");
		 		}*/
				
			}

			$_POST['bonus_on'] = serialize($_POST['bonus_on']);
			$_POST['pay_day'] = serialize($_POST['pay_day']);
			
			//int_r($_POST['bonus_on']);
			//it;

			
			if ($count > 0) {
				die($this->load->view("fortune_online_application", $data, true));
			}
			

			if (!empty($_POST['residential_status_other']) && $_POST['residential_status'] == 'Other') {
				$_POST['residential_status'] = "OTHER - " .$_POST['residential_status_other'];
			}

			if (!empty($_POST['nok_residential_status_other']) && $_POST['nok_residential_status'] == 'Other') {
				$_POST['nok_residential_status'] = "OTHER - " .$_POST['nok_residential_status_other'];
			}

			if (!empty($_POST['nok2_residential_status_other']) && $_POST['nok2_residential_status'] == 'Other') {
				$_POST['nok2_residential_status'] = "OTHER - " .$_POST['nok2_residential_status_other'];
			}

			if (!empty($_POST['nok2_other_reason_1']) && $_POST['nok2_relation'] == 'Other') {
				$_POST['nok2_relation'] = "OTHER - " .$_POST['nok2_other_reason_1'];

			}

			if (!empty($_POST['unit_address_1']) && !empty($_POST['unit_address_2']) ) {
				$_POST['unit_address'] =  "#". $_POST ['unit_address_1'] . "-" .$_POST['unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Unit Address is required");
			}

			if (!empty($_POST['company_unit_address_1']) && !empty($_POST['company_unit_address_2']) ) {
				$_POST['company_unit_address'] =  "#". $_POST['company_unit_address_1'] . "-" . $_POST['company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Company Unit Address is required");
			}

			if (!empty($_POST['nok_unit_address_1']) && !empty($_POST['nok_unit_address_2']) ) {
				$_POST['nok_unit_address'] =  "#". $_POST['nok_unit_address_1'] . "-" .$_POST['nok_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok Unit Address is required");
			}

			if (!empty($_POST['nok_company_unit_address_1']) && !empty($_POST['nok_company_unit_address_2'])) {
				$_POST['nok_company_unit_address'] =  "#". $_POST['nok_company_unit_address_1'] . "-" . $_POST['nok_company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok Company Unit Address is required");
			}


			if (!empty($_POST['nok2_unit_address_1']) && !empty($_POST['nok2_unit_address_2'])) {
				$_POST['nok2_unit_address'] =  "#". $_POST['nok2_unit_address_1'] . "-" . $_POST['nok2_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok2 Unit Address is required");
			}

			if (!empty($_POST['nok2_company_unit_address_1']) && !empty($_POST['nok2_company_unit_address_2'])) {
				$_POST['nok2_company_unit_address'] =  "#". $_POST['nok2_company_unit_address_1'] . "-" . $_POST['nok2_company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok2 Company Unit Address is required");
			}


			

			

			
			//print_r($_POST['dependants']);
			//exit;
			/*
			bonus 1 - Yes
			      2 - No
			 */
			
			//$_POST['date'] = date();
			
			$status = 0; // 0 - Pending by default

			if(!count($_SESSION['app_messages']['error']))
			{

				/*if (P('nok_relation') == 'Other') {
					$_POST['nok_relation'] = $_POST['other_reason_1'];
				}
				if (P('nok_relation_2') == 'Other') {
					$_POST['nok_relation_2'] = $_POST['other_reason_2'];
				}*/
				if (P('edit_id')) {

				$insert_fields = array(
					'id',
					'name',
					'uid',
					'country_id',
					'dob',
					'pincode',
					'block_address',
					'unit_address',
					'residential_status',
					'residential_type',
					'marital_status',
					'education_level',
					'sms_phone',
					'home_phone',
					'work_phone',
					'email',
					'job_status',
					'occupation',
					'doj',
					'company',
					'company_postal',
					'company_block_address',
					'company_unit_address',
					'pay_day',
					'other_incoming_funds',
					'direct_superior',
					'employee_phone',
					'question',
					'amount',
					'loan_duration',
					'purpose',
					'purpose_others',
					'bankrupt',
					'bankrupt_details',
					'crime',
					'crime_details',
					'outstanding_loan',
					'next_of_kin',
					'nok_name',
					'nok_uid',
					'country_id_2',
					'nok_dob',
					'nok_marital_status',
					'nok_postal',
					'nok_block_address',
					'nok_unit_address',
					'nok_residential_status',
					'nok_residential_type',
					'nok_relation',
					'nok_email',
					'nok_sms_phone',
					'nok_home_phone',
					'nok_work_phone',
					'nok_job_status',
					'nok_occupation',
					'nok_company',
					'nok_company_address',
					'nok_company_postal',
					'nok_company_block_address',
					'nok_company_unit_address',
					'nok2_name',
					'nok2_uid',
					'country_id_3',
					'nok2_dob',
					'nok2_marital_status',
					'nok2_postal',
					'nok2_block_address',
					'nok2_unit_address',
					'nok2_residential_status',
					'nok2_residential_type',
					'nok2_relation',
					'nok2_email',
					'nok2_sms_phone',
					'nok2_home_phone',
					'nok2_work_phone',
					'nok2_job_status',
					'nok2_occupation',
					'nok2_company',
					'nok2_company_address',
					'nok2_company_postal',
					'nok2_company_block_address',
					'nok2_company_unit_address',
					'statement_receipt_sent_to',
					'statement_receipt_sent_to2',
					'statement_receipt_sent_to3',	
					'company_address',		
					'customer_due1',
					'customer_due2',
					'customer_due3',
					'customer_due4',
					'dependants',
					'other_reason_1'
					);

			    } else {
			    	$insert_fields = array(
						'name',
						'uid',
						'country_id',
						'dob',
						'pincode',
						'block_address',
						'unit_address',
						'residential_status',
						'residential_type',
						'marital_status',
						'education_level',
						'sms_phone',
						'home_phone',
						'work_phone',
						'email',
						'job_status',
						'occupation',
						'doj',
						'company',
						'company_postal',
						'company_block_address',
						'company_unit_address',
						'pay_day',
						'other_incoming_funds',
						'direct_superior',
						'employee_phone',
						'question',
						'amount',
						'loan_duration',
						'purpose',
						'purpose_others',
						'bankrupt',
						'bankrupt_details',
						'crime',
						'crime_details',
						'outstanding_loan',
						'next_of_kin',
						'nok_name',
						'nok_uid',
						'country_id_2',
						'nok_dob',
						'nok_marital_status',
						'nok_postal',
						'nok_block_address',
						'nok_unit_address',
						'nok_residential_status',
						'nok_residential_type',
						'nok_relation',
						'nok_email',
						'nok_sms_phone',
						'nok_home_phone',
						'nok_work_phone',
						'nok_job_status',
						'nok_occupation',
						'nok_company',
						'nok_company_address',
						'nok_company_postal',
						'nok_company_block_address',
						'nok_company_unit_address',
						'nok2_name',
						'nok2_uid',
						'country_id_3',
						'nok2_dob',
						'nok2_marital_status',
						'nok2_postal',
						'nok2_block_address',
						'nok2_unit_address',
						'nok2_residential_status',
						'nok2_residential_type',
						'nok2_relation',
						'nok2_email',
						'nok2_sms_phone',
						'nok2_home_phone',
						'nok2_work_phone',
						'nok2_job_status',
						'nok2_occupation',
						'nok2_company',
						'nok2_company_address',
						'nok2_company_postal',
						'nok2_company_block_address',
						'nok2_company_unit_address',
												
						'statement_receipt_sent_to',
						'statement_receipt_sent_to2',
						'statement_receipt_sent_to3',
												
						'company_address',
						
						'customer_due1',
						'customer_due2',
						'customer_due3',
						'customer_due4',
						'dependants',
						'other_reason_1'
												
					);
			    }
				#Insert values for borrowers
				$update_values = array();
		
				foreach($insert_fields as $f)
				{
					if($f == 'dob'){
						$v = $insert_values[] = $this->db->mres(iso_date(P('dob'), get_option('date_input_format' , '%d/%m/%Y')));
					} else if ($f == 'nok_dob') {
						$v = $insert_values[] = $this->db->mres(iso_date(P('nok_dob'), get_option('date_input_format' , '%d/%m/%Y')));
					} else if ($f == 'nok2_dob') {
						$v = $insert_values[] = $this->db->mres(iso_date(P('nok2_dob'), get_option('date_input_format' , '%d/%m/%Y')));
					}
					else{
						 $v = $insert_values[] = $this->db->mres(P($f));

					}
			
					
					$update_values[] = $f." = '$v'";
				}
			
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);
				
				
				$sql = "INSERT INTO borrowers_fortune_credit($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
			
				//flash_message("info", $sql);
				$sql_temp = "set sql_mode = '';";
				$result = $this->db->query($sql_temp);
			
				if($this->db->query($sql) === TRUE){
					$borrower_id = $this->db->get_first("SELECT id FROM borrowers_fortune_credit WHERE uid = '".$this->db->mres(P('uid'))."'");
					
					
				}

				else
					die("Could not create borrower entry - ".$this->db->error_message());

				$today = date("Y-m-d H:i:s");

				$date = $this->db->mres(iso_date(P('date'), get_option('date_input_format' , '%d/%m/%Y')));

				
				//$date = $this->db->mres(iso_date($today, get_option('date_input_format' , '%d/%m/%Y')));
				
				$fi_paymode = array($_POST['paymode1'],
					$_POST['paymode2'],
					$_POST['paymode3'],
					$_POST['paymode4'],
					$_POST['paymode5'],
					$_POST['paymode6'],
					$_POST['paymode7'],
					$_POST['paymode8']);
				$fi = $this->db->mres(serialize(array('loandate' => $_POST['fi_loandate'], 'moneylender' => $_POST['fi_moneylender'], 'loanamount' => $_POST['fi_loanamount']
					,
					'paymode' => $_POST['fi_paymode'],'outstanding_loan' => $_POST['fi_outloan'])));
				
				$customer_source = $_POST['customer_source'];


				$application_created_date = $today;
				if (P('edit_id')) {
					$online_application_data = array(
					//'id' => P('edit_id'),
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'agent_id' => P('agent_id'),
				    'amount' => P('amount'),
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'status' => $status,
					
					'updated_at' => $application_created_date,
					
					);

					if($this->db->update_record("online_applications_fortune_credit", 
						$online_application_data,'id='.P('edit_id')))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/online_applications_fortune_credit?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (Edit) - ".$this->db->error_message());
					}
					
				} else {
					
					$online_application_data = array(
					
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'surety_id' => $surety_id,
					'agent_id' => P('agent_id'),
					'amount' => P('amount'), 
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'status' => $status,
					
					'created_at' => $application_created_date,
					
					
					);

					if($this->db->insert("online_applications_fortune_credit", $online_application_data,true))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/online_applications_fortune_credit?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (New) - ".$this->db->error_message());
					}
				}

			}
		}

		if ($borrower_id != '') {
			 $rs1 = $this->db->query("SELECT * FROM borrowers_fortune_credit WHERE id = '$borrower_id'");
			   
			 if(mysqli_num_rows($rs1) == 0) {
			 	 $rs1 = $this->db->query("SELECT * FROM borrowers WHERE id = '$borrower_id'");
			 }   

			        if(mysqli_num_rows($rs1) == 1) {

			            $u_record = mysqli_fetch_array($rs1);
			            $sql = "SELECT name FROM borrowers WHERE uid = '". $u_record['uid'] ."'";
			            $borrower_name = $this->db->get_first($sql);
			            $remove[] = "'";
			            $uid = str_replace( $remove, "", $u_record['uid'] );
			            $amount_val = $u_record['amount'];
			           
			            $_POST['annual_income'] =  $u_record['annual_income'];
			            $_POST['direct_superior'] = $u_record['direct_superior'];
			            $_POST['position_occupation'] =  $u_record['position_occupation'];
			            $_POST['pay_day'] =  unserialize($u_record['pay_day']);
			            $_POST['bonus'] =  $u_record['bonus'];
			            $_POST['bonus_on'] =  unserialize($u_record['bonus_on']);
			            $_POST['employee_phone'] = $u_record['employee_phone'];
			            $_POST['monthly_income'] =  $u_record['monthly_income'];
			            $_POST['nok_name'] = $u_record['nok_name'];
			            $nok_relationship_1 = $u_record['nok_relation'];
			            $_POST['nok_contact'] = $u_record['nok_contact'];
			            $_POST['nok_name_2'] = $u_record['nok_name_2'];
			            $nok_relationship_2 = $u_record['nok_relation_2'];
			            $_POST['nok_contact_2'] = $u_record['nok_contact_2'];
			            $_POST['no_of_children'] = $u_record['no_of_children'];
			            $marital_status = $u_record['marital_status'];
			            $residential_type = $u_record['residential_type'];
			            $residential_status = $u_record['residential_status'];
			            $_POST['block_address'] = $u_record['block_address'];
			            $_POST['street_address'] = $u_record['street_address'];
			            $_POST['unit_address'] = $u_record['unit_address'];
			            $_POST['postal'] = $u_record['postal'];
			            $_POST['phone_no_1'] = $u_record['phone_no_1'];
			            $_POST['phone_no_1_type'] = $u_record['phone_no_1_type'];
			            $_POST['phone_no_2'] = $u_record['phone_no_2'];
			            $_POST['phone_no_2_type'] =$u_record['phone_no_2_type'];
			            $purpose = $u_record['purpose'];
			            $_POST['employee_year'] = $u_record['employee_year'];
			            $_POST['employee_month'] =$u_record['employee_month'];
			            $_POST['outstanding_credit'] = $u_record['outstanding_credit'];
			            $_POST['total_repayment_amount'] =$u_record['total_repayment_amount'];
			            $_POST['other_reason_1'] = $u_record['other_reason_1'];
			            $_POST['other_reason_2'] =$u_record['other_reason_2'];
			            $_POST['outstanding_loan'] =$u_record['outstanding_loan'];

			            $result =explode("-", $u_record['unit_address']);
			             $_POST['unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['unit_address_2'] = $result[1];

						$result =explode("-", $u_record['company_unit_address']);
			            
			            $_POST['company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['company_unit_address_2'] = $result[1];


		             	$_POST['name'] = $u_record['name'];
						$_POST['uid'] = $u_record['uid'];
						$_POST['country_id'] = $u_record['country_id'];
						$_POST['dob'] = $u_record['dob'];
						$_POST['pincode'] = $u_record['pincode'];
						$_POST['block_address'] = $u_record['block_address'];
						$_POST['unit_address'] = $u_record['unit_address'];
						$_POST['residential_status'] = $u_record['residential_status'];
						$_POST['residential_type'] = $u_record['residential_type'];
						$_POST['marital_status'] = $u_record['marital_status'];
						$_POST['education_level'] = $u_record['education_level'];
						$_POST['sms_phone'] = $u_record['sms_phone'];
						$_POST['home_phone'] = $u_record['home_phone'];
						$_POST['work_phone'] = $u_record['work_phone'];
						$_POST['email'] = $u_record['email'];
						$_POST['job_status'] = $u_record['job_status'];
						$_POST['occupation'] = $u_record['occupation'];
						$_POST['doj'] = $u_record['doj'];
						$_POST['company'] = $u_record['company'];
						$_POST['company_postal'] = $u_record['company_postal'];
						$_POST['company_block_address'] = $u_record['company_block_address'];
						$_POST['company_unit_address'] = $u_record['company_unit_address'];
						$_POST['pay_day'] = $u_record['pay_day'];
						$_POST['other_incoming_funds'] = $u_record['other_incoming_funds'];
						$_POST['direct_superior'] = $u_record['direct_superior'];
						$_POST['employee_phone'] = $u_record['employee_phone'];
						$_POST['question'] = $u_record['question'];
						//$_POST['amount'] = $u_record['amount'];
						//$_POST['loan_duration'] = $u_record['loan_duration'];
						//$_POST['purpose'] = $u_record['purpose'];
						//$_POST['purpose_others'] = $u_record['purpose_others'];
						//$_POST['bankrupt'] = $u_record['bankrupt'];
						//$_POST['bankrupt_details'] = $u_record['bankrupt_details'];
						//$_POST['crime'] = $u_record['crime'];
						//$_POST['crime_details'] = $u_record['crime_details'];
						$_POST['outstanding_loan'] = $u_record['outstanding_loan'];
						$_POST['next_of_kin'] = $u_record['next_of_kin'];
						$_POST['nok_name'] = $u_record['nok_name'];
						$_POST['nok_uid'] = $u_record['nok_uid'];
						$_POST['country_id_2'] = $u_record['country_id_2'];
						$_POST['nok_dob'] = $u_record['nok_dob'];
						$_POST['nok_marital_status'] = $u_record['nok_marital_status'];
						$_POST['nok_postal'] = $u_record['nok_postal'];
						$_POST['nok_block_address'] = $u_record['nok_block_address'];
						$_POST['nok_unit_address'] = $u_record['nok_unit_address'];
						$result =explode("-", $u_record['nok_unit_address']);
			            
			            $_POST['nok_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_unit_address_2'] = $result[1];

						$_POST['nok_residential_status'] = $u_record['nok_residential_status'];
						$_POST['nok_residential_type'] = $u_record['nok_residential_type'];
						$_POST['nok_relation'] = $u_record['nok_relation'];
						$_POST['nok_email'] = $u_record['nok_email'];
						$_POST['nok_sms_phone'] = $u_record['nok_sms_phone'];
						$_POST['nok_home_phone'] = $u_record['nok_home_phone'];
						$_POST['nok_work_phone'] = $u_record['nok_work_phone'];
						$_POST['nok_job_status'] = $u_record['nok_job_status'];
						$_POST['nok_occupation'] = $u_record['nok_occupation'];
						$_POST['nok_company'] = $u_record['nok_company'];
						$_POST['nok_company_address'] = $u_record['nok_company_address'];

						$result =explode("-", $u_record['nok_company_unit_address']);
			          
			            $_POST['nok_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_company_unit_address_2'] = $result[1];

						$_POST['nok_company_postal'] = $u_record['nok_company_postal'];
						$_POST['nok_company_block_address'] = $u_record['nok_company_block_address'];
						$_POST['nok_company_unit_address'] = $u_record['nok_company_unit_address'];
						$_POST['nok2_name'] = $u_record['nok2_name'];
						$_POST['nok2_uid'] = $u_record['nok2_uid'];
						$_POST['country_id_3'] = $u_record['country_id_3'];
						$_POST['nok2_dob'] = $u_record['nok2_dob'];
						$_POST['nok2_marital_status'] = $u_record['nok2_marital_status'];
						$_POST['nok2_postal'] = $u_record['nok2_postal'];
						$_POST['nok2_block_address'] = $u_record['nok2_block_address'];
						$_POST['nok2_unit_address'] = $u_record['nok2_unit_address'];
						$_POST['nok2_residential_status'] = $u_record['nok2_residential_status'];
						$_POST['nok2_residential_type'] = $u_record['nok2_residential_type'];
						$_POST['nok2_relation'] = $u_record['nok2_relation'];
						$_POST['nok2_email'] = $u_record['nok2_email'];
						$_POST['nok2_sms_phone'] = $u_record['nok2_sms_phone'];
						$_POST['nok2_home_phone'] = $u_record['nok2_home_phone'];
						$_POST['nok2_work_phone'] = $u_record['nok2_work_phone'];
						$_POST['nok2_job_status'] = $u_record['nok2_job_status'];
						$_POST['nok2_occupation'] = $u_record['nok2_occupation'];
						$_POST['nok2_company'] = $u_record['nok2_company'];
						$_POST['nok2_company_address'] = $u_record['nok2_company_address'];
						$_POST['nok2_company_postal'] = $u_record['nok2_company_postal'];
						$_POST['nok2_company_block_address'] = $u_record['nok2_company_block_address'];
						$_POST['nok2_company_unit_address'] = $u_record['nok2_company_unit_address'];
												
						$_POST['statement_receipt_sent_to'] = $u_record['statement_receipt_sent_to'];						
						$_POST['company_address'] = $u_record['company_address'];
						$_POST['customer_due1'] = $u_record['customer_due1'];
						$_POST['customer_due2'] = $u_record['customer_due2'];
						$_POST['customer_due3'] = $u_record['customer_due3'];
						$_POST['customer_due4'] = $u_record['customer_due4'];
						$_POST['dependants'] = $u_record['dependants'];
						

						//$fi_val = $u_record['financial_information'];

			        }
		}

		if(!empty($id)) {
    
			    $edit_id_val = $id;
			    $_POST['edit_id_val'] = $id;

			    $sql = "SELECT * FROM online_applications_fortune_credit WHERE id = $edit_id_val";

			    $rs = $this->db->query($sql);
			    
			    if(mysqli_num_rows($rs) == 1) {
			    	
			        $u_record = mysqli_fetch_array($rs);
			        $date=date_create($u_record['date']);
			        $_POST['date_val']= date_format($date,"d-m-Y");
			        $borrower_id = $u_record['borrower_id'];
		         	$_POST['borrower_id'] = $borrower_id;
		         	$_POST['customer_source'] = $u_record['customer_source'];

			        $fi_valule =  stripcslashes($u_record['financial_information'] );     
			        $rs1 = $this->db->query("SELECT * FROM borrowers_fortune_credit WHERE id = '$borrower_id'");
			      
			        if(mysqli_num_rows($rs1) == 1) {

			            $u_record = mysqli_fetch_array($rs1);
			            $sql = "SELECT name FROM borrowers WHERE uid = '". $u_record['uid'] ."'";
			            $borrower_name = $this->db->get_first($sql);
			            $remove[] = "'";
			            $uid = str_replace( $remove, "", $u_record['uid'] );
			            $amount_val = $u_record['amount'];
			           
			            $_POST['annual_income'] =  $u_record['annual_income'];
			            $_POST['direct_superior'] = $u_record['direct_superior'];
			            $_POST['position_occupation'] =  $u_record['position_occupation'];
			            $_POST['pay_day'] =  unserialize($u_record['pay_day']);
			            $_POST['bonus'] =  $u_record['bonus'];
			            $_POST['bonus_on'] =  unserialize($u_record['bonus_on']);
			            $_POST['employee_phone'] = $u_record['employee_phone'];
			            $_POST['monthly_income'] =  $u_record['monthly_income'];
			            $_POST['nok_name'] = $u_record['nok_name'];
			            $nok_relationship_1 = $u_record['nok_relation'];
			            $_POST['nok_contact'] = $u_record['nok_contact'];
			            $_POST['nok_name_2'] = $u_record['nok_name_2'];
			            $nok_relationship_2 = $u_record['nok_relation_2'];
			            $_POST['nok_contact_2'] = $u_record['nok_contact_2'];
			            $_POST['no_of_children'] = $u_record['no_of_children'];
			            $marital_status = $u_record['marital_status'];
			            $residential_type = $u_record['residential_type'];
			            $residential_status = $u_record['residential_status'];
			            $_POST['block_address'] = $u_record['block_address'];
			            $_POST['street_address'] = $u_record['street_address'];
			            
			            $result =explode("-", $u_record['unit_address']);
			            
			            $_POST['unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['unit_address_2'] = $result[1];


			            $_POST['postal'] = $u_record['postal'];
			            $_POST['phone_no_1'] = $u_record['phone_no_1'];
			            $_POST['phone_no_1_type'] = $u_record['phone_no_1_type'];
			            $_POST['phone_no_2'] = $u_record['phone_no_2'];
			            $_POST['phone_no_2_type'] =$u_record['phone_no_2_type'];
			            $purpose = $u_record['purpose'];
			            $_POST['employee_year'] = $u_record['employee_year'];
			            $_POST['employee_month'] =$u_record['employee_month'];
			            $_POST['outstanding_credit'] = $u_record['outstanding_credit'];
			            $_POST['total_repayment_amount'] =$u_record['total_repayment_amount'];
			            $_POST['other_reason_1'] = $u_record['other_reason_1'];
			            $_POST['other_reason_2'] =$u_record['other_reason_2'];
			            $_POST['outstanding_loan'] =$u_record['outstanding_loan'];

		             	$_POST['name'] = $u_record['name'];
						$_POST['uid'] = $u_record['uid'];
						$_POST['country_id'] = $u_record['country_id'];
						//$_POST['dob'] = $u_record['dob'];
						$date=date_create($u_record['dob']);
			        $_POST['dob']= date_format($date,"d-m-Y");
						$_POST['pincode'] = $u_record['pincode'];
						$_POST['block_address'] = $u_record['block_address'];
						$_POST['unit_address'] = $u_record['unit_address'];
						$_POST['residential_status'] = $u_record['residential_status'];
						$_POST['residential_type'] = $u_record['residential_type'];
						$_POST['marital_status'] = $u_record['marital_status'];
						$_POST['education_level'] = $u_record['education_level'];
						$_POST['sms_phone'] = $u_record['sms_phone'];
						$_POST['home_phone'] = $u_record['home_phone'];
						$_POST['work_phone'] = $u_record['work_phone'];
						$_POST['email'] = $u_record['email'];
						$_POST['job_status'] = $u_record['job_status'];
						$_POST['occupation'] = $u_record['occupation'];
						$_POST['doj'] = $u_record['doj'];
						$_POST['company'] = $u_record['company'];
						$_POST['company_postal'] = $u_record['company_postal'];
						$_POST['company_block_address'] = $u_record['company_block_address'];
						$_POST['company_unit_address'] = $u_record['company_unit_address'];

						$result =explode("-", $u_record['company_unit_address']);
			            
			            $_POST['company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['company_unit_address_2'] = $result[1];

						$_POST['pay_day'] = $u_record['pay_day'];
						$_POST['other_incoming_funds'] = $u_record['other_incoming_funds'];
						$_POST['direct_superior'] = $u_record['direct_superior'];
						$_POST['employee_phone'] = $u_record['employee_phone'];
						$_POST['question'] = $u_record['question'];
						$_POST['amount'] = $u_record['amount'];
						$_POST['loan_duration'] = $u_record['loan_duration'];
						$_POST['purpose'] = $u_record['purpose'];
						$_POST['purpose_others'] = $u_record['purpose_others'];
						$_POST['bankrupt'] = $u_record['bankrupt'];
						$_POST['bankrupt_details'] = $u_record['bankrupt_details'];
						$_POST['crime'] = $u_record['crime'];
						$_POST['crime_details'] = $u_record['crime_details'];
						$_POST['outstanding_loan'] = $u_record['outstanding_loan'];
						$_POST['next_of_kin'] = $u_record['next_of_kin'];
						$_POST['nok_name'] = $u_record['nok_name'];
						$_POST['nok_uid'] = $u_record['nok_uid'];
						$_POST['country_id_2'] = $u_record['country_id_2'];

						$date=date_create($u_record['nok_dob']);
			        $_POST['nok_dob']= date_format($date,"d-m-Y");
						//$_POST['nok_dob'] = $u_record['nok_dob'];
						$_POST['nok_marital_status'] = $u_record['nok_marital_status'];
						$_POST['nok_postal'] = $u_record['nok_postal'];
						$_POST['nok_block_address'] = $u_record['nok_block_address'];
						$_POST['nok_unit_address'] = $u_record['nok_unit_address'];

						$result =explode("-", $u_record['nok_unit_address']);
			            
			            $_POST['nok_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_unit_address_2'] = $result[1];

						$_POST['nok_residential_status'] = $u_record['nok_residential_status'];
						$_POST['nok_residential_type'] = $u_record['nok_residential_type'];
						$_POST['nok_relation'] = $u_record['nok_relation'];
						$_POST['nok_email'] = $u_record['nok_email'];
						$_POST['nok_sms_phone'] = $u_record['nok_sms_phone'];
						$_POST['nok_home_phone'] = $u_record['nok_home_phone'];
						$_POST['nok_work_phone'] = $u_record['nok_work_phone'];
						$_POST['nok_job_status'] = $u_record['nok_job_status'];
						$_POST['nok_occupation'] = $u_record['nok_occupation'];
						$_POST['nok_company'] = $u_record['nok_company'];
						$_POST['nok_company_address'] = $u_record['nok_company_address'];
						$_POST['nok_company_postal'] = $u_record['nok_company_postal'];
						$_POST['nok_company_block_address'] = $u_record['nok_company_block_address'];
						$_POST['nok_company_unit_address'] = $u_record['nok_company_unit_address'];

						$result =explode("-", $u_record['nok_company_unit_address']);
			            
			            $_POST['nok_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_company_unit_address_2'] = $result[1];

						$_POST['nok2_name'] = $u_record['nok2_name'];
						$_POST['nok2_uid'] = $u_record['nok2_uid'];
						$_POST['country_id_3'] = $u_record['country_id_3'];
						//$_POST['nok2_dob'] = $u_record['nok2_dob'];

						$date=date_create($u_record['nok2_dob']);
			        $_POST['nok2_dob']= date_format($date,"d-m-Y");
					

						$_POST['nok2_marital_status'] = $u_record['nok2_marital_status'];
						$_POST['nok2_postal'] = $u_record['nok2_postal'];
						$_POST['nok2_block_address'] = $u_record['nok2_block_address'];
						$_POST['nok2_unit_address'] = $u_record['nok2_unit_address'];

						$result =explode("-", $u_record['nok2_unit_address']);
			            
			            $_POST['nok2_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok2_unit_address_2'] = $result[1];

						$_POST['nok2_residential_status'] = $u_record['nok2_residential_status'];
						$_POST['nok2_residential_type'] = $u_record['nok2_residential_type'];
						$_POST['nok2_relation'] = $u_record['nok2_relation'];
						$_POST['nok2_email'] = $u_record['nok2_email'];
						$_POST['nok2_sms_phone'] = $u_record['nok2_sms_phone'];
						$_POST['nok2_home_phone'] = $u_record['nok2_home_phone'];
						$_POST['nok2_work_phone'] = $u_record['nok2_work_phone'];
						$_POST['nok2_job_status'] = $u_record['nok2_job_status'];
						$_POST['nok2_occupation'] = $u_record['nok2_occupation'];
						$_POST['nok2_company'] = $u_record['nok2_company'];
						$_POST['nok2_company_address'] = $u_record['nok2_company_address'];
						$_POST['nok2_company_postal'] = $u_record['nok2_company_postal'];
						$_POST['nok2_company_block_address'] = $u_record['nok2_company_block_address'];
						$_POST['nok2_company_unit_address'] = $u_record['nok2_company_unit_address'];

						$result =explode("-", $u_record['nok2_company_unit_address']);
			            
			            $_POST['nok2_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok2_company_unit_address_2'] = $result[1];

												
						$_POST['statement_receipt_sent_to'] = $u_record['statement_receipt_sent_to'];						
						$_POST['company_address'] = $u_record['company_address'];
						$_POST['customer_due1'] = $u_record['customer_due1'];
						$_POST['customer_due2'] = $u_record['customer_due2'];
						$_POST['customer_due3'] = $u_record['customer_due3'];
						$_POST['customer_due4'] = $u_record['customer_due4'];
						$_POST['dependants'] = $u_record['dependants'];

						$_POST['hid_residential_status'] = $_POST['residential_status'];

						if (strpos($_POST['hid_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_residential_status']);

						    $_POST['residential_status_other'] = ltrim($result[1]," ");
						    $_POST['residential_status'] = "Other_Selected";
						}

						$_POST['hid_nok_residential_status'] = $_POST['nok_residential_status'];

						if (strpos($_POST['nok_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok_residential_status']);

							$_POST['nok_residential_status_other'] = ltrim($result[1]," ");
						    $_POST['nok_residential_status'] = "Nok_Other_Selected";
						}

						$_POST['hid_nok2_residential_status'] = $_POST['nok2_residential_status'];

						if (strpos($_POST['nok2_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok2_residential_status']);

						    $_POST['nok2_residential_status_other'] = ltrim($result[1]," ");
						    $_POST['nok2_residential_status'] = "Nok2_Other";
						}

						$_POST['hid_nok2_relation'] = $_POST['nok2_relation'];

						if (strpos($_POST['nok2_relation'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok2_relation']);

							$_POST['nok2_other_reason_1'] = ltrim($result[1]," ");
						    $_POST['nok2_relation'] = "Nok2_Relation_Other";
						}

						$fi_val = $u_record['financial_information'];

			        }

			    }

			    $fi_val =unserialize($fi_valule);
			    $_POST['fi_loandate'] = $fi_val['loandate'];
			    $_POST['fi_moneylender'] = $fi_val['moneylender'];
			    $_POST['fi_loanamount'] = $fi_val['loanamount'];
			    $_POST['fi_outloan'] = $fi_val['outstanding_loan'];


			  

		}

		die($this->load->view("fortune_online_application", $data, true));
	}

	function home_fortune(){
		$o = $this->load->controller("online_applications_fortune_credit");
		$o->home();
	}

	function fortunenewcustomer() {
		$url = current_url();
		$url_new = str_replace("oapp/fortunenewcustomer","oapp/index_fortune",$url);

    	$url = urlencode($url_new);
		//redirect( site_url("authentication/google_authentication_advance_cash?redirect=$url/?id="."'".$id. "'") );	
		//redirect( $url );
		header('Location: '.$url_new);		
	}

	function fortuneexisting(){
		$o = $this->load->controller("online_applications_fortune_credit");
		$o->existing();

	}

	function print_pdf_bugis($id) {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_applications_bugis");
		$o->print_pdf($id);
	}

	function online_applications_bugis() {
		if (session_get('logged') != true)
			die();
		$o = $this->load->controller("online_applications_bugis");
		$o->index();
	}

	function index_bugis($id='')
	{
		$count = 0;
		
		if (isset($_REQUEST['borrower_id'])) {
			$borrower_id = $_REQUEST['borrower_id'];
		} else {
			$borrower_id = '';
		}
		

		
		if(P('submit') == "Send Application Now")
		{
						
			/*if(!P('amount')){
				$count++;
				flash_message("error", "Loan amount required");
			}*/

			if (P('nok_email')) {
				if (!filter_var(P('nok_email'), FILTER_VALIDATE_EMAIL)) {
					$count++;
					flash_message("error", "Invalid Nok Email");
				}
			} 

			if (P('nok2_email')) {
				if (!filter_var(P('nok2_email'), FILTER_VALIDATE_EMAIL)) {
					$count++;
					flash_message("error", "Invalid Nok2 Email");
				}
			} 


			if (!filter_var(P('email'), FILTER_VALIDATE_EMAIL)) {
				$count++;
				flash_message("error", "Invalid Email");
			}

			
			if(!P('purpose')){
				$count++;
				flash_message("error", "Purpose Of Loan required");
			}

			if(!P('bankrupt')){
				$count++;
				flash_message("error", "Any Bankruptcy required");
			}

			if(!P('crime')){
				$count++;
				flash_message("error", "Have you ever been convicted of a crime before? required");
			}

			//print_r($_POST);
			//exit;

			if(!P('name')){
				$count++;
				flash_message("error", "Name (as in NRIC) required");
			}

			if(!P('uid')){
				$count++;
				flash_message("error", "NRIC / FIN No. required");
			}

			if(!P('country_id')){
				$count++;
				flash_message("error", "Nationality required");
			}

			if(!P('dob')){
				$count++;
				flash_message("error", " Date of Birth required");
			}
			

		 	if(!P('block_address'))
		 	{
				$count++;
				flash_message("error", "Residential Address required");
			}

			if(!P('residential_status'))
		 	{
				$count++;
				flash_message("error", "Residential Status required");
			}
			

			if(!P('residential_type'))
		 	{
				$count++;
				flash_message("error", "Residential Type required");
			}
			
			if(!P('marital_status'))
		 	{
				$count++;
				flash_message("error", "Marital Status required");
			}

			if(!P('education_level'))
		 	{
				$count++;
				flash_message("error", "Highest Education level required");
			}

			if(!P('sms_phone'))
		 	{
				$count++;
				flash_message("error", "Applicant Mobile No required");
			}

			if(!P('next_of_kin'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars required");
			}

			if(!P('nok_name'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Name (as in NRIC ) required");
			}

			
			
			if(!P('nok_block_address'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Residential Address required");
			}

			
			if(!P('nok_relation'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Relationship with Applicant required");
			}

			
			if(!P('nok_sms_phone'))
		 	{
				$count++;
				flash_message("error", "Next of Kin / Guarantor's Particulars  - Mobile No required");
			}

			
			if(!P('statement_receipt_sent_to') && !P('statement_receipt_sent_to2') && !P('statement_receipt_sent_to3') )
		 	{
				$count++;
				flash_message("error", "Half Yearly Statement and Repayment Receipt  - to be sent via required");
			}

			if(!P('job_status'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Job Status required");
			}    
			
			if(!P('occupation'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Occupation required");
			} 
			
			if(!P('company'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Company required");
			}

			if(!P('doj'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Date of Joining required");
			}

			/*if(!P('company_address'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Company Address required");
			}*/	
			
			if(!P('direct_superior'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Immdediate Superior Name required");
			}

			if(!P('employee_phone'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - Office Contact Number required");
			}

			if (!isset($_REQUEST['borrower_id'])) {

				if(!P('customer_source'))
			 	{
					$count++;
					flash_message("error", "Customer Source required");
				}

			}


			if(!P('customer_due1'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 1 required");
			}

			if(!P('customer_due2'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 2  required");
			}

			if(!P('customer_due3'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 3 required");
			}

			if(!P('customer_due4'))
		 	{
				$count++;
				flash_message("error", "Customer Due Diligence - 4 required");
			}

			

			if(!P('question'))
		 	{
				$count++;
				flash_message("error", "Applicant's Employment Status - I am still under employment and did .. required");
			}
	
			if ( !P('pay_day') ) {
				$count++;
				flash_message("error", "Payday's on required");
			}

			/*if(!P('outstanding_credit'))
		 	{
				$count++;
				flash_message("error", "Any Outstanding credit card required");
			}*/
			
			if(!P('outstanding_loan'))
		 	{
				$count++;
				flash_message("error", "Outstanding loan required");
			}

			if(P('outstanding_loan') == 'Yes')
		 	{
		 		//print_r("here");
		 		/*if (!$_POST['paymode1']) {
		 			$count++;
					flash_message("error", "Outstanding loan from money lender required");
		 		}*/
				
			}

			$_POST['bonus_on'] = serialize($_POST['bonus_on']);
			$_POST['pay_day'] = serialize($_POST['pay_day']);
			
			//int_r($_POST['bonus_on']);
			//it;

			
			if ($count > 0) {
				die($this->load->view("bugis_online_application", $data, true));
			}
			

			if (!empty($_POST['residential_status_other']) && $_POST['residential_status'] == 'Other') {
				$_POST['residential_status'] = "OTHER - " .$_POST['residential_status_other'];
			}

			if (!empty($_POST['nok_residential_status_other']) && $_POST['nok_residential_status'] == 'Other') {
				$_POST['nok_residential_status'] = "OTHER - " .$_POST['nok_residential_status_other'];
			}

			if (!empty($_POST['nok2_residential_status_other']) && $_POST['nok2_residential_status'] == 'Other') {
				$_POST['nok2_residential_status'] = "OTHER - " .$_POST['nok2_residential_status_other'];
			}

			if (!empty($_POST['nok2_other_reason_1']) && $_POST['nok2_relation'] == 'Other') {
				$_POST['nok2_relation'] = "OTHER - " .$_POST['nok2_other_reason_1'];

			}

			if (!empty($_POST['unit_address_1']) && !empty($_POST['unit_address_2']) ) {
				$_POST['unit_address'] =  "#". $_POST ['unit_address_1'] . "-" .$_POST['unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Unit Address is required");
			}

			if (!empty($_POST['company_unit_address_1']) && !empty($_POST['company_unit_address_2']) ) {
				$_POST['company_unit_address'] =  "#". $_POST['company_unit_address_1'] . "-" . $_POST['company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Company Unit Address is required");
			}

			if (!empty($_POST['nok_unit_address_1']) && !empty($_POST['nok_unit_address_2']) ) {
				$_POST['nok_unit_address'] =  "#". $_POST['nok_unit_address_1'] . "-" .$_POST['nok_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok Unit Address is required");
			}

			if (!empty($_POST['nok_company_unit_address_1']) && !empty($_POST['nok_company_unit_address_2'])) {
				$_POST['nok_company_unit_address'] =  "#". $_POST['nok_company_unit_address_1'] . "-" . $_POST['nok_company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok Company Unit Address is required");
			}


			if (!empty($_POST['nok2_unit_address_1']) && !empty($_POST['nok2_unit_address_2'])) {
				$_POST['nok2_unit_address'] =  "#". $_POST['nok2_unit_address_1'] . "-" . $_POST['nok2_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok2 Unit Address is required");
			}

			if (!empty($_POST['nok2_company_unit_address_1']) && !empty($_POST['nok2_company_unit_address_2'])) {
				$_POST['nok2_company_unit_address'] =  "#". $_POST['nok2_company_unit_address_1'] . "-" . $_POST['nok2_company_unit_address_2'];
			} else {
				$count++;
				flash_message("error", "Nok2 Company Unit Address is required");
			}


			

			

			
			//print_r($_POST['dependants']);
			//exit;
			/*
			bonus 1 - Yes
			      2 - No
			 */
			
			//$_POST['date'] = date();
			
			$status = 0; // 0 - Pending by default

			if(!count($_SESSION['app_messages']['error']))
			{

				/*if (P('nok_relation') == 'Other') {
					$_POST['nok_relation'] = $_POST['other_reason_1'];
				}
				if (P('nok_relation_2') == 'Other') {
					$_POST['nok_relation_2'] = $_POST['other_reason_2'];
				}*/
				if (P('edit_id')) {

				$insert_fields = array(
					'id',
					'name',
					'uid',
					'country_id',
					'dob',
					'pincode',
					'block_address',
					'unit_address',
					'residential_status',
					'residential_type',
					'marital_status',
					'education_level',
					'sms_phone',
					'home_phone',
					'work_phone',
					'email',
					'job_status',
					'occupation',
					'doj',
					'company',
					'company_postal',
					'company_block_address',
					'company_unit_address',
					'pay_day',
					'other_incoming_funds',
					'direct_superior',
					'employee_phone',
					'question',
					'amount',
					'loan_duration',
					'purpose',
					'purpose_others',
					'bankrupt',
					'bankrupt_details',
					'crime',
					'crime_details',
					'outstanding_loan',
					'next_of_kin',
					'nok_name',
					'nok_uid',
					'country_id_2',
					'nok_dob',
					'nok_marital_status',
					'nok_postal',
					'nok_block_address',
					'nok_unit_address',
					'nok_residential_status',
					'nok_residential_type',
					'nok_relation',
					'nok_email',
					'nok_sms_phone',
					'nok_home_phone',
					'nok_work_phone',
					'nok_job_status',
					'nok_occupation',
					'nok_company',
					'nok_company_address',
					'nok_company_postal',
					'nok_company_block_address',
					'nok_company_unit_address',
					'nok2_name',
					'nok2_uid',
					'country_id_3',
					'nok2_dob',
					'nok2_marital_status',
					'nok2_postal',
					'nok2_block_address',
					'nok2_unit_address',
					'nok2_residential_status',
					'nok2_residential_type',
					'nok2_relation',
					'nok2_email',
					'nok2_sms_phone',
					'nok2_home_phone',
					'nok2_work_phone',
					'nok2_job_status',
					'nok2_occupation',
					'nok2_company',
					'nok2_company_address',
					'nok2_company_postal',
					'nok2_company_block_address',
					'nok2_company_unit_address',
					'statement_receipt_sent_to',
					'statement_receipt_sent_to2',
					'statement_receipt_sent_to3',	
					'company_address',		
					'customer_due1',
					'customer_due2',
					'customer_due3',
					'customer_due4',
					'dependants',
					'other_reason_1'
					);

			    } else {
			    	$insert_fields = array(
						'name',
						'uid',
						'country_id',
						'dob',
						'pincode',
						'block_address',
						'unit_address',
						'residential_status',
						'residential_type',
						'marital_status',
						'education_level',
						'sms_phone',
						'home_phone',
						'work_phone',
						'email',
						'job_status',
						'occupation',
						'doj',
						'company',
						'company_postal',
						'company_block_address',
						'company_unit_address',
						'pay_day',
						'other_incoming_funds',
						'direct_superior',
						'employee_phone',
						'question',
						'amount',
						'loan_duration',
						'purpose',
						'purpose_others',
						'bankrupt',
						'bankrupt_details',
						'crime',
						'crime_details',
						'outstanding_loan',
						'next_of_kin',
						'nok_name',
						'nok_uid',
						'country_id_2',
						'nok_dob',
						'nok_marital_status',
						'nok_postal',
						'nok_block_address',
						'nok_unit_address',
						'nok_residential_status',
						'nok_residential_type',
						'nok_relation',
						'nok_email',
						'nok_sms_phone',
						'nok_home_phone',
						'nok_work_phone',
						'nok_job_status',
						'nok_occupation',
						'nok_company',
						'nok_company_address',
						'nok_company_postal',
						'nok_company_block_address',
						'nok_company_unit_address',
						'nok2_name',
						'nok2_uid',
						'country_id_3',
						'nok2_dob',
						'nok2_marital_status',
						'nok2_postal',
						'nok2_block_address',
						'nok2_unit_address',
						'nok2_residential_status',
						'nok2_residential_type',
						'nok2_relation',
						'nok2_email',
						'nok2_sms_phone',
						'nok2_home_phone',
						'nok2_work_phone',
						'nok2_job_status',
						'nok2_occupation',
						'nok2_company',
						'nok2_company_address',
						'nok2_company_postal',
						'nok2_company_block_address',
						'nok2_company_unit_address',
												
						'statement_receipt_sent_to',
						'statement_receipt_sent_to2',
						'statement_receipt_sent_to3',
												
						'company_address',
						
						'customer_due1',
						'customer_due2',
						'customer_due3',
						'customer_due4',
						'dependants',
						'other_reason_1'
												
					);
			    }
				#Insert values for borrowers
				$update_values = array();
		
				foreach($insert_fields as $f)
				{
					if($f == 'dob'){
						$v = $insert_values[] = $this->db->mres(iso_date(P('dob'), get_option('date_input_format' , '%d/%m/%Y')));
					} else if ($f == 'nok_dob') {
						$v = $insert_values[] = $this->db->mres(iso_date(P('nok_dob'), get_option('date_input_format' , '%d/%m/%Y')));
					} else if ($f == 'nok2_dob') {
						$v = $insert_values[] = $this->db->mres(iso_date(P('nok2_dob'), get_option('date_input_format' , '%d/%m/%Y')));
					}
					else{
						 $v = $insert_values[] = $this->db->mres(P($f));

					}
			
					
					$update_values[] = $f." = '$v'";
				}
			
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);
				
				
				$sql = "INSERT INTO borrowers_bugis($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
			
				//flash_message("info", $sql);
				$sql_temp = "set sql_mode = '';";
				$result = $this->db->query($sql_temp);
			
				if($this->db->query($sql) === TRUE){
					$borrower_id = $this->db->get_first("SELECT id FROM borrowers_bugis WHERE uid = '".$this->db->mres(P('uid'))."'");
					
					
				}

				else
					die("Could not create borrower entry - ".$this->db->error_message());

				$today = date("Y-m-d H:i:s");

				$date = $this->db->mres(iso_date(P('date'), get_option('date_input_format' , '%d/%m/%Y')));

				
				//$date = $this->db->mres(iso_date($today, get_option('date_input_format' , '%d/%m/%Y')));
				
				$fi_paymode = array($_POST['paymode1'],
					$_POST['paymode2'],
					$_POST['paymode3'],
					$_POST['paymode4'],
					$_POST['paymode5'],
					$_POST['paymode6'],
					$_POST['paymode7'],
					$_POST['paymode8']);
				$fi = $this->db->mres(serialize(array('loandate' => $_POST['fi_loandate'], 'moneylender' => $_POST['fi_moneylender'], 'loanamount' => $_POST['fi_loanamount']
					,
					'paymode' => $_POST['fi_paymode'],'outstanding_loan' => $_POST['fi_outloan'])));
				
				$customer_source = $_POST['customer_source'];


				$application_created_date = $today;
				if (P('edit_id')) {
					$online_application_data = array(
					//'id' => P('edit_id'),
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'agent_id' => P('agent_id'),
				    'amount' => P('amount'),
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'status' => $status,
					
					'updated_at' => $application_created_date,
					
					);

					if($this->db->update_record("online_applications_bugis", 
						$online_application_data,'id='.P('edit_id')))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/online_applications_bugis?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (Edit) - ".$this->db->error_message());
					}
					
				} else {
					
					$online_application_data = array(
					
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'borrower_uid' => P('borrower1_uid'),
					'surety_id' => $surety_id,
					'agent_id' => P('agent_id'),
					'amount' => P('amount'), 
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'status' => $status,
					
					'created_at' => $application_created_date,
					
					
					);

					if($this->db->insert("online_applications_bugis", $online_application_data,true))
					{
						$message = '';
						if (P('edit_id')) {
							flash_message("success", "Online Application updated successfully.");
							$message = "Your application has been successfully updated, thank you.";
						} else {
							flash_message("success", "Online Application created successfully.");
							$message = "Your application has been successfully submitted, thank you.";
						}
						$data = 'sucess';
						session_set('message' , $message);
						redirect(site_url("oapp/online_applications_bugis?data=".$message,$data));
					}
					else
					{
						die("Could not create Application (New) - ".$this->db->error_message());
					}
				}

			}
		}

		if ($borrower_id != '') {
			 $rs1 = $this->db->query("SELECT * FROM borrowers_bugis WHERE id = '$borrower_id'");
			   
			 if(mysqli_num_rows($rs1) == 0) {
			 	 $rs1 = $this->db->query("SELECT * FROM borrowers WHERE id = '$borrower_id'");
			 }   

			        if(mysqli_num_rows($rs1) == 1) {

			            $u_record = mysqli_fetch_array($rs1);
			            $sql = "SELECT name FROM borrowers WHERE uid = '". $u_record['uid'] ."'";
			            $borrower_name = $this->db->get_first($sql);
			            $remove[] = "'";
			            $uid = str_replace( $remove, "", $u_record['uid'] );
			            $amount_val = $u_record['amount'];
			           
			            $_POST['annual_income'] =  $u_record['annual_income'];
			            $_POST['direct_superior'] = $u_record['direct_superior'];
			            $_POST['position_occupation'] =  $u_record['position_occupation'];
			            $_POST['pay_day'] =  unserialize($u_record['pay_day']);
			            $_POST['bonus'] =  $u_record['bonus'];
			            $_POST['bonus_on'] =  unserialize($u_record['bonus_on']);
			            $_POST['employee_phone'] = $u_record['employee_phone'];
			            $_POST['monthly_income'] =  $u_record['monthly_income'];
			            $_POST['nok_name'] = $u_record['nok_name'];
			            $nok_relationship_1 = $u_record['nok_relation'];
			            $_POST['nok_contact'] = $u_record['nok_contact'];
			            $_POST['nok_name_2'] = $u_record['nok_name_2'];
			            $nok_relationship_2 = $u_record['nok_relation_2'];
			            $_POST['nok_contact_2'] = $u_record['nok_contact_2'];
			            $_POST['no_of_children'] = $u_record['no_of_children'];
			            $marital_status = $u_record['marital_status'];
			            $residential_type = $u_record['residential_type'];
			            $residential_status = $u_record['residential_status'];
			            $_POST['block_address'] = $u_record['block_address'];
			            $_POST['street_address'] = $u_record['street_address'];
			            $_POST['unit_address'] = $u_record['unit_address'];
			            $_POST['postal'] = $u_record['postal'];
			            $_POST['phone_no_1'] = $u_record['phone_no_1'];
			            $_POST['phone_no_1_type'] = $u_record['phone_no_1_type'];
			            $_POST['phone_no_2'] = $u_record['phone_no_2'];
			            $_POST['phone_no_2_type'] =$u_record['phone_no_2_type'];
			            $purpose = $u_record['purpose'];
			            $_POST['employee_year'] = $u_record['employee_year'];
			            $_POST['employee_month'] =$u_record['employee_month'];
			            $_POST['outstanding_credit'] = $u_record['outstanding_credit'];
			            $_POST['total_repayment_amount'] =$u_record['total_repayment_amount'];
			            $_POST['other_reason_1'] = $u_record['other_reason_1'];
			            $_POST['other_reason_2'] =$u_record['other_reason_2'];
			            $_POST['outstanding_loan'] =$u_record['outstanding_loan'];

			            $result =explode("-", $u_record['unit_address']);
			             $_POST['unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['unit_address_2'] = $result[1];

						$result =explode("-", $u_record['company_unit_address']);
			            
			            $_POST['company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['company_unit_address_2'] = $result[1];


		             	$_POST['name'] = $u_record['name'];
						$_POST['uid'] = $u_record['uid'];
						$_POST['country_id'] = $u_record['country_id'];
						$_POST['dob'] = $u_record['dob'];
						$_POST['pincode'] = $u_record['pincode'];
						$_POST['block_address'] = $u_record['block_address'];
						$_POST['unit_address'] = $u_record['unit_address'];
						$_POST['residential_status'] = $u_record['residential_status'];
						$_POST['residential_type'] = $u_record['residential_type'];
						$_POST['marital_status'] = $u_record['marital_status'];
						$_POST['education_level'] = $u_record['education_level'];
						$_POST['sms_phone'] = $u_record['sms_phone'];
						$_POST['home_phone'] = $u_record['home_phone'];
						$_POST['work_phone'] = $u_record['work_phone'];
						$_POST['email'] = $u_record['email'];
						$_POST['job_status'] = $u_record['job_status'];
						$_POST['occupation'] = $u_record['occupation'];
						$_POST['doj'] = $u_record['doj'];
						$_POST['company'] = $u_record['company'];
						$_POST['company_postal'] = $u_record['company_postal'];
						$_POST['company_block_address'] = $u_record['company_block_address'];
						$_POST['company_unit_address'] = $u_record['company_unit_address'];
						$_POST['pay_day'] = $u_record['pay_day'];
						$_POST['other_incoming_funds'] = $u_record['other_incoming_funds'];
						$_POST['direct_superior'] = $u_record['direct_superior'];
						$_POST['employee_phone'] = $u_record['employee_phone'];
						$_POST['question'] = $u_record['question'];
						//$_POST['amount'] = $u_record['amount'];
						//$_POST['loan_duration'] = $u_record['loan_duration'];
						//$_POST['purpose'] = $u_record['purpose'];
						//$_POST['purpose_others'] = $u_record['purpose_others'];
						//$_POST['bankrupt'] = $u_record['bankrupt'];
						//$_POST['bankrupt_details'] = $u_record['bankrupt_details'];
						//$_POST['crime'] = $u_record['crime'];
						//$_POST['crime_details'] = $u_record['crime_details'];
						$_POST['outstanding_loan'] = $u_record['outstanding_loan'];
						$_POST['next_of_kin'] = $u_record['next_of_kin'];
						$_POST['nok_name'] = $u_record['nok_name'];
						$_POST['nok_uid'] = $u_record['nok_uid'];
						$_POST['country_id_2'] = $u_record['country_id_2'];
						$_POST['nok_dob'] = $u_record['nok_dob'];
						$_POST['nok_marital_status'] = $u_record['nok_marital_status'];
						$_POST['nok_postal'] = $u_record['nok_postal'];
						$_POST['nok_block_address'] = $u_record['nok_block_address'];
						$_POST['nok_unit_address'] = $u_record['nok_unit_address'];
						$result =explode("-", $u_record['nok_unit_address']);
			            
			            $_POST['nok_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_unit_address_2'] = $result[1];

						$_POST['nok_residential_status'] = $u_record['nok_residential_status'];
						$_POST['nok_residential_type'] = $u_record['nok_residential_type'];
						$_POST['nok_relation'] = $u_record['nok_relation'];
						$_POST['nok_email'] = $u_record['nok_email'];
						$_POST['nok_sms_phone'] = $u_record['nok_sms_phone'];
						$_POST['nok_home_phone'] = $u_record['nok_home_phone'];
						$_POST['nok_work_phone'] = $u_record['nok_work_phone'];
						$_POST['nok_job_status'] = $u_record['nok_job_status'];
						$_POST['nok_occupation'] = $u_record['nok_occupation'];
						$_POST['nok_company'] = $u_record['nok_company'];
						$_POST['nok_company_address'] = $u_record['nok_company_address'];

						$result =explode("-", $u_record['nok_company_unit_address']);
			          
			            $_POST['nok_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_company_unit_address_2'] = $result[1];

						$_POST['nok_company_postal'] = $u_record['nok_company_postal'];
						$_POST['nok_company_block_address'] = $u_record['nok_company_block_address'];
						$_POST['nok_company_unit_address'] = $u_record['nok_company_unit_address'];
						$_POST['nok2_name'] = $u_record['nok2_name'];
						$_POST['nok2_uid'] = $u_record['nok2_uid'];
						$_POST['country_id_3'] = $u_record['country_id_3'];
						$_POST['nok2_dob'] = $u_record['nok2_dob'];
						$_POST['nok2_marital_status'] = $u_record['nok2_marital_status'];
						$_POST['nok2_postal'] = $u_record['nok2_postal'];
						$_POST['nok2_block_address'] = $u_record['nok2_block_address'];
						$_POST['nok2_unit_address'] = $u_record['nok2_unit_address'];
						$_POST['nok2_residential_status'] = $u_record['nok2_residential_status'];
						$_POST['nok2_residential_type'] = $u_record['nok2_residential_type'];
						$_POST['nok2_relation'] = $u_record['nok2_relation'];
						$_POST['nok2_email'] = $u_record['nok2_email'];
						$_POST['nok2_sms_phone'] = $u_record['nok2_sms_phone'];
						$_POST['nok2_home_phone'] = $u_record['nok2_home_phone'];
						$_POST['nok2_work_phone'] = $u_record['nok2_work_phone'];
						$_POST['nok2_job_status'] = $u_record['nok2_job_status'];
						$_POST['nok2_occupation'] = $u_record['nok2_occupation'];
						$_POST['nok2_company'] = $u_record['nok2_company'];
						$_POST['nok2_company_address'] = $u_record['nok2_company_address'];
						$_POST['nok2_company_postal'] = $u_record['nok2_company_postal'];
						$_POST['nok2_company_block_address'] = $u_record['nok2_company_block_address'];
						$_POST['nok2_company_unit_address'] = $u_record['nok2_company_unit_address'];
												
						$_POST['statement_receipt_sent_to'] = $u_record['statement_receipt_sent_to'];						
						$_POST['company_address'] = $u_record['company_address'];
						$_POST['customer_due1'] = $u_record['customer_due1'];
						$_POST['customer_due2'] = $u_record['customer_due2'];
						$_POST['customer_due3'] = $u_record['customer_due3'];
						$_POST['customer_due4'] = $u_record['customer_due4'];
						$_POST['dependants'] = $u_record['dependants'];
						

						//$fi_val = $u_record['financial_information'];

			        }
		}

		if(!empty($id)) {
    
			    $edit_id_val = $id;
			    $_POST['edit_id_val'] = $id;

			    $sql = "SELECT * FROM online_applications_bugis WHERE id = $edit_id_val";

			    $rs = $this->db->query($sql);
			    
			    if(mysqli_num_rows($rs) == 1) {
			    	
			        $u_record = mysqli_fetch_array($rs);
			        $date=date_create($u_record['date']);
			        $_POST['date_val']= date_format($date,"d-m-Y");
			        $borrower_id = $u_record['borrower_id'];
		         	$_POST['borrower_id'] = $borrower_id;
		         	$_POST['customer_source'] = $u_record['customer_source'];

			        $fi_valule =  stripcslashes($u_record['financial_information'] );     
			        $rs1 = $this->db->query("SELECT * FROM borrowers_bugis WHERE id = '$borrower_id'");
			      
			        if(mysqli_num_rows($rs1) == 1) {

			            $u_record = mysqli_fetch_array($rs1);
			            $sql = "SELECT name FROM borrowers WHERE uid = '". $u_record['uid'] ."'";
			            $borrower_name = $this->db->get_first($sql);
			            $remove[] = "'";
			            $uid = str_replace( $remove, "", $u_record['uid'] );
			            $amount_val = $u_record['amount'];
			           
			            $_POST['annual_income'] =  $u_record['annual_income'];
			            $_POST['direct_superior'] = $u_record['direct_superior'];
			            $_POST['position_occupation'] =  $u_record['position_occupation'];
			            $_POST['pay_day'] =  unserialize($u_record['pay_day']);
			            $_POST['bonus'] =  $u_record['bonus'];
			            $_POST['bonus_on'] =  unserialize($u_record['bonus_on']);
			            $_POST['employee_phone'] = $u_record['employee_phone'];
			            $_POST['monthly_income'] =  $u_record['monthly_income'];
			            $_POST['nok_name'] = $u_record['nok_name'];
			            $nok_relationship_1 = $u_record['nok_relation'];
			            $_POST['nok_contact'] = $u_record['nok_contact'];
			            $_POST['nok_name_2'] = $u_record['nok_name_2'];
			            $nok_relationship_2 = $u_record['nok_relation_2'];
			            $_POST['nok_contact_2'] = $u_record['nok_contact_2'];
			            $_POST['no_of_children'] = $u_record['no_of_children'];
			            $marital_status = $u_record['marital_status'];
			            $residential_type = $u_record['residential_type'];
			            $residential_status = $u_record['residential_status'];
			            $_POST['block_address'] = $u_record['block_address'];
			            $_POST['street_address'] = $u_record['street_address'];
			            
			            $result =explode("-", $u_record['unit_address']);
			            
			            $_POST['unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['unit_address_2'] = $result[1];


			            $_POST['postal'] = $u_record['postal'];
			            $_POST['phone_no_1'] = $u_record['phone_no_1'];
			            $_POST['phone_no_1_type'] = $u_record['phone_no_1_type'];
			            $_POST['phone_no_2'] = $u_record['phone_no_2'];
			            $_POST['phone_no_2_type'] =$u_record['phone_no_2_type'];
			            $purpose = $u_record['purpose'];
			            $_POST['employee_year'] = $u_record['employee_year'];
			            $_POST['employee_month'] =$u_record['employee_month'];
			            $_POST['outstanding_credit'] = $u_record['outstanding_credit'];
			            $_POST['total_repayment_amount'] =$u_record['total_repayment_amount'];
			            $_POST['other_reason_1'] = $u_record['other_reason_1'];
			            $_POST['other_reason_2'] =$u_record['other_reason_2'];
			            $_POST['outstanding_loan'] =$u_record['outstanding_loan'];

		             	$_POST['name'] = $u_record['name'];
						$_POST['uid'] = $u_record['uid'];
						$_POST['country_id'] = $u_record['country_id'];
						//$_POST['dob'] = $u_record['dob'];
						$date=date_create($u_record['dob']);
			        $_POST['dob']= date_format($date,"d-m-Y");
						$_POST['pincode'] = $u_record['pincode'];
						$_POST['block_address'] = $u_record['block_address'];
						$_POST['unit_address'] = $u_record['unit_address'];
						$_POST['residential_status'] = $u_record['residential_status'];
						$_POST['residential_type'] = $u_record['residential_type'];
						$_POST['marital_status'] = $u_record['marital_status'];
						$_POST['education_level'] = $u_record['education_level'];
						$_POST['sms_phone'] = $u_record['sms_phone'];
						$_POST['home_phone'] = $u_record['home_phone'];
						$_POST['work_phone'] = $u_record['work_phone'];
						$_POST['email'] = $u_record['email'];
						$_POST['job_status'] = $u_record['job_status'];
						$_POST['occupation'] = $u_record['occupation'];
						$_POST['doj'] = $u_record['doj'];
						$_POST['company'] = $u_record['company'];
						$_POST['company_postal'] = $u_record['company_postal'];
						$_POST['company_block_address'] = $u_record['company_block_address'];
						$_POST['company_unit_address'] = $u_record['company_unit_address'];

						$result =explode("-", $u_record['company_unit_address']);
			            
			            $_POST['company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['company_unit_address_2'] = $result[1];

						$_POST['pay_day'] = $u_record['pay_day'];
						$_POST['other_incoming_funds'] = $u_record['other_incoming_funds'];
						$_POST['direct_superior'] = $u_record['direct_superior'];
						$_POST['employee_phone'] = $u_record['employee_phone'];
						$_POST['question'] = $u_record['question'];
						$_POST['amount'] = $u_record['amount'];
						$_POST['loan_duration'] = $u_record['loan_duration'];
						$_POST['purpose'] = $u_record['purpose'];
						$_POST['purpose_others'] = $u_record['purpose_others'];
						$_POST['bankrupt'] = $u_record['bankrupt'];
						$_POST['bankrupt_details'] = $u_record['bankrupt_details'];
						$_POST['crime'] = $u_record['crime'];
						$_POST['crime_details'] = $u_record['crime_details'];
						$_POST['outstanding_loan'] = $u_record['outstanding_loan'];
						$_POST['next_of_kin'] = $u_record['next_of_kin'];
						$_POST['nok_name'] = $u_record['nok_name'];
						$_POST['nok_uid'] = $u_record['nok_uid'];
						$_POST['country_id_2'] = $u_record['country_id_2'];

						$date=date_create($u_record['nok_dob']);
			        $_POST['nok_dob']= date_format($date,"d-m-Y");
						//$_POST['nok_dob'] = $u_record['nok_dob'];
						$_POST['nok_marital_status'] = $u_record['nok_marital_status'];
						$_POST['nok_postal'] = $u_record['nok_postal'];
						$_POST['nok_block_address'] = $u_record['nok_block_address'];
						$_POST['nok_unit_address'] = $u_record['nok_unit_address'];

						$result =explode("-", $u_record['nok_unit_address']);
			            
			            $_POST['nok_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_unit_address_2'] = $result[1];

						$_POST['nok_residential_status'] = $u_record['nok_residential_status'];
						$_POST['nok_residential_type'] = $u_record['nok_residential_type'];
						$_POST['nok_relation'] = $u_record['nok_relation'];
						$_POST['nok_email'] = $u_record['nok_email'];
						$_POST['nok_sms_phone'] = $u_record['nok_sms_phone'];
						$_POST['nok_home_phone'] = $u_record['nok_home_phone'];
						$_POST['nok_work_phone'] = $u_record['nok_work_phone'];
						$_POST['nok_job_status'] = $u_record['nok_job_status'];
						$_POST['nok_occupation'] = $u_record['nok_occupation'];
						$_POST['nok_company'] = $u_record['nok_company'];
						$_POST['nok_company_address'] = $u_record['nok_company_address'];
						$_POST['nok_company_postal'] = $u_record['nok_company_postal'];
						$_POST['nok_company_block_address'] = $u_record['nok_company_block_address'];
						$_POST['nok_company_unit_address'] = $u_record['nok_company_unit_address'];

						$result =explode("-", $u_record['nok_company_unit_address']);
			            
			            $_POST['nok_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok_company_unit_address_2'] = $result[1];

						$_POST['nok2_name'] = $u_record['nok2_name'];
						$_POST['nok2_uid'] = $u_record['nok2_uid'];
						$_POST['country_id_3'] = $u_record['country_id_3'];
						//$_POST['nok2_dob'] = $u_record['nok2_dob'];

						$date=date_create($u_record['nok2_dob']);
			        $_POST['nok2_dob']= date_format($date,"d-m-Y");
					

						$_POST['nok2_marital_status'] = $u_record['nok2_marital_status'];
						$_POST['nok2_postal'] = $u_record['nok2_postal'];
						$_POST['nok2_block_address'] = $u_record['nok2_block_address'];
						$_POST['nok2_unit_address'] = $u_record['nok2_unit_address'];

						$result =explode("-", $u_record['nok2_unit_address']);
			            
			            $_POST['nok2_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok2_unit_address_2'] = $result[1];

						$_POST['nok2_residential_status'] = $u_record['nok2_residential_status'];
						$_POST['nok2_residential_type'] = $u_record['nok2_residential_type'];
						$_POST['nok2_relation'] = $u_record['nok2_relation'];
						$_POST['nok2_email'] = $u_record['nok2_email'];
						$_POST['nok2_sms_phone'] = $u_record['nok2_sms_phone'];
						$_POST['nok2_home_phone'] = $u_record['nok2_home_phone'];
						$_POST['nok2_work_phone'] = $u_record['nok2_work_phone'];
						$_POST['nok2_job_status'] = $u_record['nok2_job_status'];
						$_POST['nok2_occupation'] = $u_record['nok2_occupation'];
						$_POST['nok2_company'] = $u_record['nok2_company'];
						$_POST['nok2_company_address'] = $u_record['nok2_company_address'];
						$_POST['nok2_company_postal'] = $u_record['nok2_company_postal'];
						$_POST['nok2_company_block_address'] = $u_record['nok2_company_block_address'];
						$_POST['nok2_company_unit_address'] = $u_record['nok2_company_unit_address'];

						$result =explode("-", $u_record['nok2_company_unit_address']);
			            
			            $_POST['nok2_company_unit_address_1'] = trim(preg_replace('/#/', ' ', $result[0], 1));;
						$_POST['nok2_company_unit_address_2'] = $result[1];

												
						$_POST['statement_receipt_sent_to'] = $u_record['statement_receipt_sent_to'];						
						$_POST['company_address'] = $u_record['company_address'];
						$_POST['customer_due1'] = $u_record['customer_due1'];
						$_POST['customer_due2'] = $u_record['customer_due2'];
						$_POST['customer_due3'] = $u_record['customer_due3'];
						$_POST['customer_due4'] = $u_record['customer_due4'];
						$_POST['dependants'] = $u_record['dependants'];

						$_POST['hid_residential_status'] = $_POST['residential_status'];

						if (strpos($_POST['hid_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_residential_status']);

						    $_POST['residential_status_other'] = ltrim($result[1]," ");
						    $_POST['residential_status'] = "Other_Selected";
						}

						$_POST['hid_nok_residential_status'] = $_POST['nok_residential_status'];

						if (strpos($_POST['nok_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok_residential_status']);

							$_POST['nok_residential_status_other'] = ltrim($result[1]," ");
						    $_POST['nok_residential_status'] = "Nok_Other_Selected";
						}

						$_POST['hid_nok2_residential_status'] = $_POST['nok2_residential_status'];

						if (strpos($_POST['nok2_residential_status'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok2_residential_status']);

						    $_POST['nok2_residential_status_other'] = ltrim($result[1]," ");
						    $_POST['nok2_residential_status'] = "Nok2_Other";
						}

						$_POST['hid_nok2_relation'] = $_POST['nok2_relation'];

						if (strpos($_POST['nok2_relation'], 'OTHER -') !== false) {
							$result = explode('-',$_POST['hid_nok2_relation']);

							$_POST['nok2_other_reason_1'] = ltrim($result[1]," ");
						    $_POST['nok2_relation'] = "Nok2_Relation_Other";
						}

						$fi_val = $u_record['financial_information'];

			        }

			    }

			    $fi_val =unserialize($fi_valule);
			    $_POST['fi_loandate'] = $fi_val['loandate'];
			    $_POST['fi_moneylender'] = $fi_val['moneylender'];
			    $_POST['fi_loanamount'] = $fi_val['loanamount'];
			    $_POST['fi_outloan'] = $fi_val['outstanding_loan'];


			  

		}

		die($this->load->view("bugis_online_application", $data, true));
	}

	function home_bugis(){
		$o = $this->load->controller("online_applications_bugis");
		$o->home();
	}

	function bugisnewcustomer() {
		$url = current_url();
		$url_new = str_replace("oapp/bugisnewcustomer","oapp/index_bugis",$url);

    	$url = urlencode($url_new);
		//redirect( site_url("authentication/google_authentication_advance_cash?redirect=$url/?id="."'".$id. "'") );	
		//redirect( $url );
		header('Location: '.$url_new);		
	}

	function bugisexisting(){
		$o = $this->load->controller("online_applications_bugis");
		$o->existing();

	}

	
}
