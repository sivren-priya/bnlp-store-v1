<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	caveat_letters Module
	
*/
class caveat_letter extends form
{
	function __construct()
	{
		parent::form('caveat_letters');
		
		define('AJAX', false);
		
		$this->context_menu['print_caveat_letter'] = array('label' => 'Print Caveat Letter', 'link' => 'caveat_letter/print_caveat_letter/{id}');
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'date' => array('class' => 'auto', 'type' => 'date'), 
							'account_number' => array('class' => 'auto', 'label' => 'ACCOUNT', 'link' => 'application/detailed_view/{application_id}'), 
							'uid' => array('class' => 'auto', 'label' => "ID No."), 
							'borrower' => array('class' => 'auto', 'link' => 'borrower/detailed_view/{borrower_id}'), 
							'property_address', 
							'second_person_name' => array('class' => 'auto'), 
							'second_person_uid' => array('class' => 'auto'), 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'cl.*',
												'account_number' => 'd.account_number', 
												'uid' => 'b.uid', 
												'borrower' => 'b.name', 
												'borrower_id' => 'b.id', 
												'application_id' => 'ap.id', 
												) ,
									
								'from' => "caveat_letters cl ",
								'master' => 'cl', 
								'join' => array(
									'applications ap ON cl.application_id = ap.id', 
									'disbursements d ON ap.id = d.application_id', 
									'borrowers b ON ap.borrower_id = b.id', 
								), 
								'where' => array('ap.deleted = 0')
								);
		
		$input_fields = array(
							array(
								array(
									'date' => array(
										'type' => 'date', 
										'rules' => 'required', 
										'default' => date('d-m-Y'),
									),
									'application_id' => array(
										'type' => 'list', 
										'data_set' => $this->account_numbers() ,
										'label' => 'Account No.',
										'rules' => 'required', 
									), 
									'property_address' => array(
										'type' => 'multitext', 
									), 
								), 
								'Second Person' => array(
									'second_person_uid' => array('label' => 'NRIC'), 
									'second_person_name' => array('label' => 'Name'), 
								), 
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('application' => 'borrower_id');
	}
	
	function get_borrower_address($application_id)
	{
		$sql = "SELECT address1 FROM applications ap LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ap.id = '$application_id'";
		die($this->db->get_first($sql));
	}
	
	function print_caveat_letter($id)
	{
		$html = $this->caveat_letter_content($id);
		$destination = "files/caveat_letters/{$id}.pdf";
		$this->mpdf($destination, $html);
	}
	
	function caveat_letter_content($id)
	{
		
		$sql = "
		SELECT cl.*, d.account_number as account_number, b.name as borrower, b.uid as uid 
		FROM caveat_letters cl
		LEFT JOIN applications ap ON cl.application_id = ap.id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		LEFT JOIN disbursements d ON ap.id = d.application_id 
		WHERE cl.id = '$id'
		";
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) == 1)
		{
			$data = mysqli_fetch_assoc($result);
			$data['date'] = showdate($data['date'], get_option('date_display_format' , '%d-%b-%Y'));
			
			$this->load->helper("letter_head");
			$data['letter_head'] = letter_head();
		
			$sql = "SELECT * from `options` WHERE name IN ('lender_name', 'registration_number', 'license_number', 'address1', 'service_phone', 'fax')";
			$result = $this->db->query($sql) or die($sql);
			if(mysqli_num_rows($result) > 0)
			{
				while($r = mysqli_fetch_assoc($result))
				{
					$data[$r['name']] = $r['value'];
				}
			}
			
			
			return $this->load->view("pdf/caveat_letter", $data, true);
		}
		
	}
	
	function mpdf($destination, $html, $email=0)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		include(BASEPATH."/lib/MPDF53/mpdf.php");
	
		$mpdf=new mPDF('c' , 'A4', 
		0,     // font size - default 0
		'',    // default font family
		15,    // margin_left
		15,    // margin right
		15,    // margin top
		15,    // margin bottom
		5,     // margin header
		5      // margin footer
		); 
		
		$mpdf->SetAuthor('Loan Application');
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
		$mpdf->setFooter('{PAGENO}/{nb}');
		$mpdf->shrink_tables_to_fit=1;
		$mpdf->WriteHTML($html);
	
		$mpdf->Output($destination , 'I');
	}
	
	function account_numbers()
	{
		$sql = "
		SELECT ap.id as application_id, d.account_number as account_number, b.name as borrower, b.uid as uid 
		FROM applications ap 
		LEFT JOIN disbursements d ON ap.id = d.application_id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		
		WHERE ap.deleted = 0 
		ORDER BY ap.id DESC
		";
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data[$r['application_id']] = "{$r['account_number']} - {$r['uid']} - {$r['borrower']}";
			}
			return $data;
		}
	}
}
//End
