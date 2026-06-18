<?php

class hr_letter extends form
{
	function __construct()
	{
		parent::form('hr_letters');
		
		define('AJAX', false);
		
		$this->context_menu['print_pdf'] = array('label' => 'Print HR Letter', 'link' => 'hr_letter/print_pdf/{id}');
		$this->context_menu['print_borrower_authorization'] = array('label' => 'Print Customer Authorization', 'link' => 'hr_letter/print_borrower_authorization/{id}');
		
		$view_fields = array( 
							'date' => array('type' => 'date', 'class' => 'auto'), 
							'account' => array('link' => 'disbursement/detailed_view/{did}', 'class' => 'auto'), 
							'borrower' => array('link' => 'borrower/detailed_view/{bid}'), 
							);
		$this->set_view_fields($view_fields);

		$input_fields = array(
							array(
								array(
									'date' => array(
										'type' => 'date', 
										'rules' => "required", 
									), 
									//'application_id' => array(
									//	'type' => 'list' ,
									//	'data_set' => $this->account_numbers() ,
									//	'label' => 'Account No.',
									//	'rules' => "required", 
									//),
									'application_id' => array(
										'type' => 'custom_html' ,
										// 'properties' => array('data-dataset' => htmlspecialchars($this->account_numbers_json(), ENT_QUOTES, 'UTF-8')) ,
										'label' => 'Account No.',
										'rules' => 'required', 
										// 'intable' => 'no',
										'content' => '<input type="text" name="account_number" id="account_number" value="" data-dataset="'.htmlspecialchars($this->account_numbers_json(), ENT_QUOTES, 'UTF-8').'" style="width: 100%;"> <input type="hidden" name="application_id" id="application_id" value="">', 
									),
									
								), 
							)
						);
		$this->set_input_fields($input_fields);
						
		$this->view_code = array(
								'select' => array(
												'hr.*',
												'borrower' => 'b.name',
												'account' => "d.account_number",
												'did' => "d.id",
												'bid' => "b.id",
												) ,
									
								'from' => "hr_letters hr ",
								'master' => 'hr', 
								'join' => array(
									'applications ap ON hr.application_id = ap.id',
									'disbursements d ON d.application_id = ap.id',  
									'borrowers b ON ap.borrower_id = b.id', 
								), 
								);
								
								
		
	}
	
	function process_data_set()
	{

	}
	
	function do_after_insert($id)
	{
		$application_id = $this->get_input('application_id');
		$date = $this->get_input('date');
		
		redirect(site_url("hr_letter/print_pdf/$id"));
	}
	
	function print_pdf($id)
	{
		$application_id = $this->db->get_first("SELECT application_id FROM hr_letters WHERE id = '$id'");
		$date = $this->db->get_first("SELECT date FROM hr_letters WHERE id = '$id'");
		
		$this->load->helper("letter_head");
		$data['letter_head'] = letter_head();
		
		$data['nice_date'] = date("j F Y", strtotime($date));
		
		$sql = "
			SELECT d.amount, d.date, d.account_number, 
			b.name as borrower_name, b.uid, b.company, b.designation, b.address2 as business_address
			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers b ON ap.borrower_id = b.id 
			WHERE ap.id = '$application_id'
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
			$data['business_address'] = $r['business_address'];
			$data['uid'] = $data['borrower_uid'] = $r['uid'];
		}
		$hr_letter_content = get_option('hr_letter_content');
		if($hr_letter_content)
		{
			$search = array('{borrower_name}', '{designation}', '{company}', '{business_addess}', '{borrower_uid}', '{disbursement_amount}', '{disbursement_date}', '{account_number}', "\n");
			$replace = array($data['borrower_name'], $data['designation'], $data['company'], $data['business_addess'], $data['borrower_uid'], $data['disbursement_amount'], $data['disbursement_date'], $data['account_number'], '</p><p>');
			$data['hr_letter_content'] = "<p>".str_replace($search, $replace, $hr_letter_content)."</p>";
			//die($data['hr_letter_content']);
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
		if(get_option("show_branch_selection")){
			$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE application_id = '".$application_id."'");
			$data['letter_head'] = letter_head_branch($branch_id);
			$data['address1']=$this->db->get_first("SELECT address FROM branch WHERE id = '".$branch_id."'");
		}else{
			$data['letter_head'] = letter_head();
		}
		
		$html = $this->load->view("pdf/hr_letter", $data, true);
		$destination = "files/demand_letters/".md5($date.rand().$data['account_number']).".pdf";
		load_helper("mpdf");
		mpdf ($destination, $html);
		exit();
	}

	function print_borrower_authorization($id)
	{
		$application_id = $this->db->get_first("SELECT application_id FROM hr_letters WHERE id = '$id'");
		$date = $this->db->get_first("SELECT date FROM hr_letters WHERE id = '$id'");
		
		$this->load->helper("letter_head");
		$data['letter_head'] = letter_head();
		
		$data['nice_date'] = date("j F Y", strtotime($date));
		
		$sql = "
			SELECT d.amount, d.date, d.account_number, 
			b.name as borrower_name, b.uid, b.company, b.designation, b.address2 as business_address
			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers b ON ap.borrower_id = b.id 
			WHERE ap.id = '$application_id'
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
			$data['business_address'] = $r['business_address'];
			$data['uid'] = $data['borrower_uid'] = $r['uid'];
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
		if(get_option("show_branch_selection")){
			$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE application_id = '".$application_id."'");
			$data['letter_head'] = letter_head_branch($branch_id);
			$data['address1']=$this->db->get_first("SELECT address FROM branch WHERE id = '".$branch_id."'");
		}else{
			$data['letter_head'] = letter_head();
		}
		
		$html = $this->load->view("pdf/borrower_authorization", $data, true);
		$destination = "files/demand_letters/".md5($date.rand().$data['account_number']).".pdf";
		load_helper("mpdf");
		mpdf ($destination, $html);
		exit();
	}
	
	//For account_number dropdown
	function account_numbers()
	{
		if(session_get('username') != "root" && !is_admin()) $ro_where = "WHERE a.vt_user_id IN ('".implode("', '", $this->get_allowed_ids())."')";
		$query = $this->db->query("
		SELECT a.id as aid, CONCAT(d.account_number, ' - ', b.name) as account_value 
		
		FROM disbursements d 
		LEFT JOIN applications a ON a.id = d.application_id 
		LEFT JOIN borrowers b ON a.borrower_id = b.id 
		
		$ro_where AND a.deleted = 0 ORDER BY a.id DESC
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
}
//End
