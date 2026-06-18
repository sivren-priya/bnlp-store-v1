<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	demand_letter Module
	
*/
class demand_letter_loan_amount_only extends form
{
	function __construct()
	{
		parent::form('demand_letters');
		
		define('AJAX', false);
		
		$input_fields = array(
							array(
								array(
									'date' => array(
										'type' => 'date', 
										'rules' => "required", 
									), 
									'application_id' => array(
										'type' => 'list' ,
										'data_set' => $this->account_numbers() ,
										'label' => 'Account No.',
										'rules' => "required", 
									),
								), 
								'Other Details' => array(
									'debt_collector_mobile_number' => array('label' => 'DC Mobile'), 
								), 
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
							'date' => array('type' => 'date', 'class' => 'auto'), 
							'account_number' => array('class' => 'auto', 'label' => 'ACCOUNT', 'link' => 'application/detailed_view/{application_id}'), 
							//'assigned_to' => array('class' => 'auto'), 
							'borrower' => array('link' => 'borrower/detailed_view/{borrower_id}'), 
							'loan_amount' => array('class' => 'auto', 'type' => 'currency'), 
							'principal' => array('class' => 'auto', 'type' => 'currency'), 
							'interest' => array('class' => 'auto', 'type' => 'currency'), 
							'late_fee' => array('class' => 'auto', 'type' => 'currency'), 
							'late_interest' => array('class' => 'auto', 'type' => 'currency'), 
							'total' => array('class' => 'auto', 'type' => 'currency'), 
							//'pdf_url' => array('class' => 'auto', 'label' => 'PDF'), 
							);
		$this->set_view_fields($view_fields);
		
	}
	
	function process_data_set()
	{
		$this->data_set['type'] = "loan amount";
		if(get_option('demand_letter_address') == "automatic")
		{
			$this->data_set['borrower_address'] = "both";
		}
	}
	
	function do_after_insert($id)
	{
		$application_id = $this->get_input('application_id');
		$date = $this->get_input('date');
		$borrower_address_flag = $this->get_input('borrower_address');
		$dc_mobile = $this->get_input("debt_collector_mobile_number");
		
		if(get_option('enable_audit_log') == 1) Audit_info::add('last_insert_id' , $id);
		
		redirect(site_url("demand_letter_loan_amount_only/print_pdf/$application_id/$date/$borrower_address_flag/$dc_mobile"));
	}
	
	function print_pdf($application_id, $date, $borrower_address_flag = 'both', $dc_mobile = '')
	{
		$this->load->helper("letter_head");
		$data['letter_head'] = letter_head();
		
		$data['nice_date'] = date("j F Y", strtotime($date));
		$address_field = $borrower_address_flag != "both" ? $borrower_address_flag." as address" : "address1, address2";

		if($dc_mobile) 
			$data['debt_collector_mobile_number'] = "/".$dc_mobile;
		
		$sql = "
			SELECT d.amount, d.date, d.account_number, 
			b.name as borrower_name, b.uid, b.company, b.designation, $address_field 
			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers b ON ap.borrower_id = b.id 
			WHERE ap.id = '$application_id' AND ap.deleted = 0
		";
		$result1 = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result1) == 1)
		{
			$r = mysqli_fetch_assoc($result1);
			$data['disbursement_amount'] = $r['amount'];
			$data['disbursement_date'] = date("j F Y", strtotime($r['date']));
			$data['account_number'] = $r['account_number'];
			
			$data['borrower_name'] = $r['borrower_name'];
			$data['designation'] = $r['designation'];
			$data['company'] = $r['company'];
			$data['uid'] = $r['uid'];
			
			if($borrower_address_flag == "address2")
			{
				$data['borrower_address'] = $r['designation'].", ".$r['company']."<br />".$r['address'];
			}
			else if($borrower_address_flag == "address1")
			{
				$data['borrower_address'] = $r['address'];
			}
			else
			{
				if($r['designation']) $r['designation'] .= ", ";
				if($r['company']) $r['company'] .= ", ";
			
				if($r['address1']) $data['borrower_address'][] = "Mailing Address: ".$r['address1'];
				if($r['address2']) $data['borrower_address'][] = "Business Address: ".$r['designation'].$r['company'].$r['address2'];
			
				$data['borrower_address'] = implode("<br />", $data['borrower_address']);
			}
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

		if(get_option('registration_number') == "RM123272011A" || get_option('registration_number') == "53176319J" || get_option('demand_letter_notice_period') == "immediately") //JLC and MMC...
		{
			$data['due_time'] = "immediately";
			$data['demand_time'] = "immediately";
		}
		
		$html = $this->load->view("pdf/demand_letter_loan_amount", $data, true);
		
		$destination = "files/demand_letters/".md5($date.rand().$data['account_number']).".pdf";
		$this->mpdf($destination, $html, 'I');
	}
	
	//For account_number dropdown
	function account_numbers()
	{
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND a.vt_user_id IN ('".implode("', '", $this->get_allowed_ids())."')";
		$query = $this->db->query("
		SELECT a.id as aid, CONCAT(d.account_number, ' - ', b.name) as account_value 
		
		FROM disbursements d 
		LEFT JOIN applications a ON a.id = d.application_id 
		LEFT JOIN borrowers b ON a.borrower_id = b.id 
		
		WHERE d.status IN('0', '2') $ro_where AND a.deleted = 0 ORDER BY a.id DESC
		");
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
}
//End
