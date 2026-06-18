<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	corporate_borrower Module
	
*/
class corporate_borrower extends form
{
	function __construct()
	{
		parent::form('borrowers_corporate');
		
		define('AJAX', false);
		$this->set_config('disable_add', 1);
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'uid' => array('class' => 'auto', 'label' => 'ID No.'), 
							'name', 
							'main_borrower', 
							'incorporation_number' => array('class' => 'auto'), 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'bc.*',
												'name' => 'company_name', 
												'main_borrower' => 'b.name', 
												) ,
									
								'from' => "borrowers_corporate bc ",
								'master' => 'bc', 
								'join' => array(
										'borrowers b ON bc.borrower_id = b.id', 
									), 
								);
		
		$mlcb_country_hash = $this->db->get_hash("(SELECT id, country FROM countries WHERE name = 'Singapore Citizen') UNION ALL (SELECT id, country FROM countries WHERE name not in ('Singapore Permanent Resident', 'Singapore Citizen') AND country != '' ORDER BY country)");
		$input_fields = array(
							array(
								array(
									'company_name' => array('rules' => 'required', 'label' => 'Company'),
									'incorporation_number' => array('label' => 'Incorp. No.'), 
									'incorporation_date' => array('type' => 'date', 'label' => 'Incorp. Date'), 
									'incorporation_address' => array(
										'type' => 'multitext', 
										'style' => array('height' => '35px'), 
									), 
									'pincode' => array('intable' => 'no'), 
									'country_address_id' => array(
										'type' => 'list', 
										'data_set' => $mlcb_country_hash, 
										'label'=>'Country of Address',
									),
									'annual_income' => array('intable' => 'no', 'label'=>'Co. Ann. Income'), 
									'uid' => array('label' => 'ID No.'), 
									'identification_type_id' => array(
										'has_first' => array('0', 'Select Identification Type'), 
										'type'=>'dropdown', 
										'dropdowndata'=>array('identification_type_id', 'identification_types', 'id', 'name', 'id'), 
										'buttons'=>array(), 
										'label' => 'ID. Type'
									),
									'contact_person' => array('label' => 'Customer Name'), 
									'designation' => array('label' => 'Position(Others)'),
									'hand_phone' => array('intable' => 'no'), 
									'work_phone' => array('intable' => 'no'), 
									'country_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('country_id', 'countries', 'id', 'name', 'id'), 
										'label'=>'Citizenship', 
										'has_first' => array('0', 'Select Citizenship'), 
										'buttons' => '',
										'events' => array(
											'client' => array('onchange' => 'guess_idenfitication_type'),
										)
									),
								), 
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('application' => 'borrower_id');
	}
	
	#Used by ajax call on custom loan add page for borrower details
	function get_details($uid)
	{
		$uid = $this->db->mres($uid);
		$search_field = 'bc.uid';
		
		/* use incorporation_number to search if the request is coming from mlcb_application form */
		if((isset($_GET['mlcb_application']) && $_GET['mlcb_application']) || (isset($_GET['search_field']) && $_GET['search_field'] == 'incorporation_number')) 
		{
			$search_field = 'bc.incorporation_number';
		}
		
		/* sarmila start modified for fix QV: Photos of Business Loans */

		// $sql = "SELECT bc.*, b.annual_income, b.pincode, b.hand_phone, b.work_phoneFROM borrowers_corporate bc LEFT JOIN borrowers b ON bc.borrower_id = b.id WHERE $search_field = '$uid' ORDER BY id DESC LIMIT 1";

		$sql = "SELECT bc.*, b.annual_income, b.pincode, b.hand_phone, b.work_phone, b.image FROM borrowers_corporate bc LEFT JOIN borrowers b ON bc.borrower_id = b.id WHERE $search_field = '$uid' ORDER BY id DESC LIMIT 1";

		/* sarmila end modified for fix QV: Photos of Business Loans */

		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			$r['incorporation_date'] = feeddate($r['incorporation_date']);
			die(json_encode($r));
		}
	}
	#Used by ajax call on custom loan add page for borrower details
	function get_details_new($uid)
	{
		$uid = $this->db->mres($uid);
		$b = $this->load->controller("borrower");
		$row=$b->get_details_mlcb($uid);
		if($row){
			die(json_encode($row));
		}else{
			$search_field = 'bc.uid';
			/* use incorporation_number to search if the request is coming from mlcb_application form */
			if((isset($_GET['mlcb_application']) && $_GET['mlcb_application']) || (isset($_GET['search_field']) && $_GET['search_field'] == 'incorporation_number')) {
				$search_field = 'bc.incorporation_number';
			}
			
			$sql = "SELECT bc.*, b.annual_income, b.pincode, b.hand_phone, b.work_phone FROM borrowers_corporate bc LEFT JOIN borrowers b ON bc.borrower_id = b.id WHERE $search_field = '$uid' ORDER BY id DESC LIMIT 1";
			
			$query = $this->db->query($sql);
			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$r['BthDat'] = feeddate($r['incorporation_date']);
				$r['AddBlk'] = $r['blk'];
				$r['AddUnt'] = $r['unit'];
				$r['AddStr'] = $r['street'];
				$r['AddBld'] = $r['building'];
				//$r['AddBlk'] = $r['ConCtyCode'];
				//$r['AddBlk'] = $r['ConNo'];
				$r['AddPos'] = $r['pincode'];
				$r['ConNo'] = $r['ConNo'];
				$r['AddFul'] = $r['incorporation_address'];
				$r['AddCty_id'] = $r['country_id'];
				//$r['ConCtyCode'] = $r['incorporation_address'];
				$r['AddCty_id'] = 1;
				$r['ConCtyCode'] = 65;
				
				die(json_encode($r));
			}
		
		}
	}
	function get_details_43($uid, $group)
	{
		$uid = trim($this->db->mres($uid));

		if($group == "corporate_borrower1") $borrower_type_id = "2";
		else $borrower_type_id = "1";

		$r = array('uid' => $uid,
					'borrower_type_id' => $borrower_type_id,
					);

		$sql = "SELECT b.*, (SELECT SUM(d.amount - (SELECT IFNULL(SUM(r.principal), 0) FROM repayments r where disbursement_id = d.id AND cheque_dishonour !='1' AND r.deleted = 0)) FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b1 ON ap.borrower_id = b1.id WHERE b1.uid = b.uid AND ap.deleted = 0) as os_loan_amount, (SELECT COUNT(id) FROM applications ap WHERE borrower_id = b.id) as existing_loans FROM borrowers b left join WHERE uid = '$uid' AND borrower_type_id = '$borrower_type_id' ORDER BY id LIMIT 1";
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			$r['dob'] = feeddate($r['dob']);
			$r['giro_approval_date'] = feeddate($r['giro_approval_date']);
		}
		else if(mysqli_num_rows($query) == 0)
		{
			$result = $this->get_details_mlcb($uid);
			$r = $result;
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
	
}
//End
