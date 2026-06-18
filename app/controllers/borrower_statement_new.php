<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	borrower_statement Module
	
*/
class borrower_statement_new extends form
{
	function __construct()
	{
		parent::form('borrower_statement');
		load_helper("loan");
		
		$this->set_config('disable_edit' , 1);
		$this->set_config('disable_delete' , 1);

		$this->load->helper('progress_bar');
		
		$opening_date = $_GET['opening_date'];
		$closing_date = $_GET['closing_date'];
		$agent_id = $_GET['agent_id'];
		if($agent_id)
			$agent_clause = " AND a.id = '$agent_id' ";
		
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		
		/* deprecated since no UI to trigger this was found
		if($_GET['dstatus'] == "all")
		{
			$dstatus = "";
			$get_params = "show_closed_loans=1";
		}
		*/
		$show_all_bad_debt="";
		if(get_option('show_all_bad_debt_loan_in_soa')){
			$show_all_bad_debt=" (d.status = '2') OR ";
		}

		if($_GET['dstatus'] == "active")
		{
			//$dstatus = "AND ((d.status != '1') OR (SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) > '$closing_date')";
			$dstatus = "AND ap.id NOT IN(select application_id from repayments_bdr WHERE (status=1 OR goodwill=1) AND deleted = 0)
			
			AND
			
			((d.status = '0') OR $show_all_bad_debt
			
			(SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$closing_date'
			OR
			(SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$opening_date' AND '$closing_date' ORDER BY date ASC LIMIT 1) >= '$opening_date' and (SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$opening_date' AND '$closing_date' ORDER BY date DESC LIMIT 1) <= '$closing_date'
			
			)";
			
		}
		
		/* deprecated since no UI to trigger this was found
		if($_GET['dstatus'] == "closed")
		{
			$dstatus = "AND d.status = '1' AND (SELECT date FROM repayments WHERE application_id = ap.id ORDER BY date DESC LIMIT 1) >= '$opening_date'";
			$get_params = "show_closed_loans=1";
		}
		*/
		
		$this->context_menu['print_statement'] = array('label' => 'Print Statement', 'link' => "borrower_statement/print_borrower_statement/{bid}/$opening_date/$closing_date?$get_params");
		$this->context_menu['print_excel'] = array('label' => 'Print to Excel', 'link' => "borrower_statement/print_borrower_statement/{bid}/$opening_date/$closing_date?dumpmode=excel");
		$this->context_menu['print_logs'] = array('label' => 'Print Calculations', 'link' => "borrower_statement/print_borrower_statement/{bid}/$opening_date/$closing_date?$get_params&show_logs=1");
		$this->context_menu['email_statement'] = array('label' => 'Email Statement', 'link' => "borrower_statement/email_borrower_statement/{bid}/$opening_date/$closing_date?$get_params");


		$this->bulk_action['send_sms'] = array(
				'label' => 'Send SMS' ,
				'form' => array(
					'message' => array('type' => 'multitext')
				)
			);
		
		$view_fields = array( 
							'borrower' => array('link' => "borrower/detailed_view/{bid}"),
 							'email' => array('class' => 'auto', 'type' => 'email'), 
 							'hand_phone' => array('class' => 'auto'), 
 							'active_loans' => array('class' => 'auto'), 
 							'agent' => array('class' => 'auto'), 
							);
		$this->set_view_fields($view_fields);
		$view_fields_a = array( 
							'date' => array('type' => "date"), 
							'agent_id'
							);
		$this->set_view_fields_a($view_fields_a);
		
		
		$this->view_code = array(
								'select' => array(
												'b.*',
												'bid' => 'b.id', 
												'borrower' => 'b.name', 
												'email' => 'b.email', 
												'active_loans' => 'COUNT(d.id)', 
												'agent' => 'a.name', 
												// 'agent_id' => 'a.id', 
												//'date' => 'v.date'
												) ,
									
								'from' => "borrowers b ",
								'master' => 'b', 
								'join' => array(
										'applications ap ON ap.borrower_id = b.id', 
										'disbursements d ON ap.id = d.application_id',
										'agents a ON ap.vt_user_id = a.vt_user_id',
									), 
								'group_by' => "bid", 
								'where' => array(
									"d.date <= '$closing_date' $agent_clause $ro_where $dstatus",
									"ap.deleted = 0"
									), 
								'order_by' => 'b.name', 
								);
								
		$roles = session_get('role_label');

		if(strpos($roles, "admin") !== false || strpos($roles, "Clerk") !== false || session_get('username') == "root")
		{
			if(get_option('enable_bulk_email_soa_cronjob'))
			{
				$this->bulk_action['queue_borrowers_for_bulk_mail'] = array(
					'label' => 'Queue Email Statement' ,
				);
			}
		}
	}
	
	function process_view_data()
	{
		$opening_date = $_GET['opening_date'];
		$closing_date = $_GET['closing_date'];
		
		foreach($this->rset as &$row)
		{
			if($row['active_loans'])
				$row['active_loans'] = $row['borrower'] . "<input type='hidden' name='opening_date[]' value='$opening_date'/>" . "<input type='hidden' name='closing_date[]' value='$closing_date'/>";
		}
		
		$this->__call('process_view_data');
	}
	
	function queue_borrowers_for_bulk_mail($id)
	{
		$ids = count($_POST['id']) ? $_POST['id'] : array($id);
		$cnt = $number_sent = $number_still_inqueue = 0;
		foreach($ids as $k => $borrower_id) 
		{
			$email = $this->db->get_first("SELECT email FROM borrowers WHERE id = '$borrower_id' and email like '%@%'");
			if(!$email){
				continue;
			}

			$opening_date = $_POST['opening_date'][$k];
			$closing_date = $_POST['closing_date'][$k];
			$sql = "SELECT id, status from soa_bulk_mail where opening_date='$opening_date' and closing_date='$closing_date' and borrower_id='$borrower_id'";
			
			if($row = $this->db->get_first_row($sql))
			{
				if($row['status'] == '1') $number_sent++;
				if($row['status'] == '0' || $row['status'] == '2') $number_still_inqueue++;
				continue; //avoid multiple records.
			}

			if($this->db->insert("soa_bulk_mail", array('opening_date'=>$opening_date, 'closing_date'=>$closing_date, 'borrower_id'=>$borrower_id, 'created_at'=>date('Y-m-d H:i:s'))))
				$cnt++;
		}
		
		if($cnt)
		{
			flash_message("success", "Successfully added $cnt SOA(s) to email queue. <a target='_blank' href='".site_url('soa_queue_email')."'>SOA Queue Email</a>" );
		}
		
		if($number_sent)
		{
			flash_message("info", "($number_sent) of SOA have already been emailed to the borrower. Please choose a different period to submit the loans into SOA email queue");
		}
		
		if($number_still_inqueue)
		{
			flash_message("info", "($number_still_inqueue) of SOA are still in email queue. Please choose a different period to submit the loans into SOA email queue");
		}
		
		if(!$cnt)
		{
			flash_message("info", "No new entries added to email queue.");
		}
		goback();
	}

	function send_sms($params)
	{
		$message = $_POST['message'];
		$pd = $this->load->controller('payment_due');
		foreach($params as $p) 
		{
			$borrower_id = $this->db->mres($p);
			$borrower_name = $this->db->get_first("SELECT name FROM borrowers WHERE id = '$borrower_id'");
			$sms_number = $this->db->get_first("SELECT hand_phone FROM borrowers WHERE id = '$borrower_id'");
			if(!$sms_number) 
			{
				flash_message("error", "Hand Phone number not found for Customer ID #$borrower_id");
				continue;
			}
			$email = $this->db->get_first("SELECT email FROM borrowers WHERE id = '$borrower_id'");
			if($email) 
			{
				flash_message("error", "$borrower_name has an email address, so cannot SMS.");
				continue;
			}
			
			$_POST['sms_number'] = $sms_number;
			$_POST['sms_borrower_name'] = $borrower_name;
			$_POST['sms_borrower_id'] = $borrower_id;
			$_POST['sms_message'] = $message;

			$return = $pd->send_sms( true ) . PHP_EOL;
			flash_message("info", $return);
		}
		goback();
	}
	
}
//End