<?php

class borrower extends form
{
	function __construct()
	{
		parent::form('borrowers');
		$this->module = translate('Customer');
		
		define('AJAX', false);
		
		$this->bulk_action['send_sms'] = array(
			'label' => 'Send SMS' ,
			'form' => array(
				'message' => array('type' => 'multitext')
			), 
		);

		$this->context_menu['data_log'] = array('label' => 'Track data history', 'link' => "audit_report/user_footprint?mode=data_log&borrower_id={id}");
		
		$view_fields = array( 
							//'id' => array('class' => 'auto'), 
							'image' => array('class' => 'auto'), 
							'name', 
							'lendings' => array('class' => 'auto', 'type'=>'numeric'),
							'collections' => array('class' => 'auto', 'type'=>'numeric'),  
							'profit' => array('class' => 'auto', 'type'=>'numeric'),  
							'uid' => array('class' => 'auto', 'label'=>'ID no.'), 
							'country' => array('class' => 'auto', 'distinction'=>'true'), 
							'outstanding_loans' => array('class' => 'auto', 'distinction'=>'true', 'type' => 'boolean', 'label' => 'OS Loans'), 
							'sms_subscription' => array('class' => 'auto', 'type' => 'boolean'), 
							'surety_count' => array('class' => 'auto', 'type'=>'numeric'), 
							'status' => array('class' => 'auto'), 
							);
		$this->set_view_fields($view_fields);
		
		$view_fields_a = array( 
							'address1' => array('label' => 'Address'), 
							'address2' => array('label' => 'Business Address'), 
							'last_loan_date' => array('type' => 'date'), 
							'hand_phone', 
							'company' => array('type' => 'Current Employer'), 
							'nok_name', 
							'nok_contact', 
							'nok_relation', 
							'email', 
							'home_phone', 
							'work_phone', 
							'dob', 
							'loans_from_me', 
							'voucher_count', 
							'property_ownership', 
							'borrower_remarks', 
							'at_risk' => array('type' => 'boolean'), 
							'last_pay_date' => array('label' => 'Last Pay Date','type' => 'date'),
							'creator',
							);
		$this->set_view_fields_a($view_fields_a);

		$this->view_code = array(
								'select' => array(
												'b.*',
												'country' => 'c.name',
												'loans_from_me' => "(SELECT COUNT(id) FROM applications ap WHERE borrower_id = b.id $ro_where)", 
												'status' => "CONCAT(IF(b.blacklisted = 1, 'Blacklisted', ''), (SELECT IF(COUNT(dl.id) > 0, CONCAT(' [condemn - ', COUNT(dl.id), ' times]'), '') FROM demand_letters dl LEFT JOIN applications ap ON ap.id = dl.application_id LEFT JOIN borrowers b1 ON ap.borrower_id = b1.id WHERE b1.id = b.id))", 
												'lendings' => "(SELECT IFNULL(SUM(d.amount), 0) FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE borrower_id = b.id AND ap.deleted = 0)", 
												'collections' => "(SELECT IFNULL(SUM(r.amount), 0) FROM repayments r LEFT JOIN applications ap ON ap.id = r.application_id WHERE borrower_id = b.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Goodwill Book', 'Bad Debt Book')) AND r.deleted = 0)",
												'profit' => "(SELECT IFNULL(SUM(r.amount), 0) FROM repayments r LEFT JOIN applications ap ON ap.id = r.application_id WHERE borrower_id = b.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Goodwill Book', 'Bad Debt Book')) AND r.deleted = 0) - (SELECT IFNULL(SUM(d.amount), 0) FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE borrower_id = b.id AND ap.deleted = 0)", 
												'outstanding_loans' => "IF((SELECT COUNT(*) FROM applications ap LEFT JOIN disbursements d ON ap.id = d.application_id WHERE borrower_id = b.id AND d.status IN('0') AND ap.deleted = 0 > 0), '1', '0')", 
												'last_loan_date' => "(SELECT d.date FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE ap.borrower_id = b.id AND ap.deleted = 0 ORDER BY d.date DESC LIMIT 1)", 
												'last_pay_date' => "(SELECT r.date FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE ap.borrower_id = b.id AND r.deleted = 0 ORDER BY r.date DESC LIMIT 1)", 
												'surety_count' => "(SELECT COUNT(*) FROM applications WHERE new_surety_id = b.id AND deleted = 0)", 
												'voucher_count' => "(SELECT COUNT(*) FROM vouchers WHERE borrower_id = b.id AND deleted = 0)", 
												'at_risk' => "'0'", 
												'creator' => "(SELECT CONCAT(first_name, ' ', last_name) FROM vt_users where id=(select vt_user_id from applications WHERE borrower_id = b.id OR surety_id = b.id OR new_surety_id = b.id  OR surety2_id = b.id  OR surety3_id = b.id  OR surety4_id = b.id limit 1))", 
												) ,
									
								'from' => "borrowers b ",
								'master' => 'b', 
								'join' => array(
									'countries c ON b.country_id=c.id', 
									), 
								'order_by' => 'name', 
								);

		if(session_get('username') != "root" && !is_admin())
		{
			$ac = $this->load->controller("application");
			$ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
			
			if(get_option("borrowers_without_loans_visible_to_all"))
				$this->view_code['where'] = array("((SELECT COUNT(id) FROM applications ap WHERE borrower_id = b.id $ro_where) > 0 OR (SELECT COUNT(id) FROM applications ap WHERE borrower_id = b.id OR new_surety_id = b.id) = 0)");
			else
				$this->view_code['where'] = array("(SELECT COUNT(id) FROM applications ap WHERE borrower_id = b.id $ro_where) > 0");

		}

		$mlcb_nationality_hash = $this->db->get_hash("SELECT id, name FROM countries WHERE name = 'Singapore Citizen'");
		$mlcb_nationality_hash = is_array($mlcb_nationality_hash) ? $mlcb_nationality_hash : array();
		$more_nationalities = $this->db->get_hash("SELECT id, name FROM countries WHERE name NOT IN ('Singapore Permanent Resident', 'Singapore Citizen', 'Unknown', 'Non-S\\'pore Citizen') AND TRIM(name) != '' ORDER BY name");
		if (is_array($more_nationalities)) {
			$mlcb_nationality_hash += $more_nationalities;
		}
		$mlcb_nationality_hash = array_filter($mlcb_nationality_hash, 'strlen');

		$mlcb_country_hash = $this->db->get_hash("(SELECT id, country FROM countries WHERE name = 'Singapore Citizen') UNION ALL (SELECT id, country FROM countries WHERE name not in ('Singapore Permanent Resident', 'Singapore Citizen') AND country != '' ORDER BY country)");
		$input_fields = array(
							array(
								'Personal Details' => array(
									'uid' => array('label' => 'ID no.'),  
									'name' => array('rules' => 'required'),
									'marital_status' => array(
										'type' => 'list', 
										'data_set' => array('Single' => 'Single', 'Married' => 'Married', 'Other' => 'Other'), 
									), 
									'dob' => array('type' => 'date'),
									'monthly_income' => array('label' => 'Gross Monthly Income'), 
									'past_6m_income' => array('label' => 'Past 6 months income'), 
									'country_id' => array(
										'type' => 'list', 
										'data_set' => $mlcb_nationality_hash, 
										'label'=>'Nationality',
										// 'events' => array(
											// 'client' => array('onchange' => 'guess_idenfitication_type'),
										// )
									),
									'company' => array('label' => 'Current Employer', 'rules' => 'required'),
									'designation' => array('label' => 'Position(Others)'),
									'position_code' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('position_code', 'positions', 'code', 'name', 'id'), 
										'label'=>'Position', 
										'has_first' => array('0', 'Select Position'), 
										'buttons' => '',
									),
									'ethnic_group_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('ethnic_group_id', 'ethnic_group', 'id', 'name', 'id'), 
										'label'=>'Ethnic Group', 
										'has_first' => array('0', 'Select Ethnic Group'), 
										'buttons' => '',
									),
									'specialisation_code' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('specialisation_code', 'specialisations', 'code', 'name', 'id'), 
										'label'=>'Specialisation', 
										'has_first' => array('0', 'Select Specialisation'), 
										'buttons' => '',
									),
									'other_specialisation' => array('label' => 'Other Specialisation'),
									'blacklisted' => array('type'=>'boolean'), 
									'blacklist_reason_id' => array(
										'has_first'=>array(0, 'Select Blacklist Reason'), 
										'type'=>'dropdown', 
										'dropdowndata'=>array('blacklist_reason_id', 'blacklist_reasons', 'id', 'name', 'name'), 
										'label' => 'Blacklist Reason', 
										'module' => 'blacklist_reason', 
										'class' => 'blacklist_reason', 
									),
									/*'borrower_type_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('borrower_type_id', 'borrower_types', 'id', 'name', 'name'), 
										'label' => 'Customer Type', 
									),*/
									'image' => array(
										'type' => 'file' ,
										'file_type' => 'jpg' ,
										'max_size' => 1024 ,
										'save_location' => 'files/borrower_images' ,
										'save_ext' => 'jpg' ,
										'width' => 'full', 
										'get_name' => array($this, 'get_photo_name') ,
									) ,
									'image2' => array(
										'type' => 'file' ,
										'file_type' => 'jpg' ,
										'max_size' => 1024 ,
										'save_location' => 'files/borrower_images' ,
										'save_ext' => 'jpg' ,
										'width' => 'full', 
										'get_name' => array($this, 'get_photo_name') ,
									) ,
									'borrower_remarks' => array('type' => 'multitext', 'style' => array('height' => '35px')),
									/* 'rating' => array(
										'type' => 'list', 
										'data_set' => array('AAA' => 'AAA', 'BBB' => 'BBB', 'CCC' => 'CCC', 'DDD' => 'DDD', 'EEE' => 'EEE', 'FFF' => 'FFF'), 
									), */ 
									'rating' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('rating', 'ratings', 'name', 'name', 'name'), 
										'has_first' => array('0', 'Select rating'), 
										'buttons' => '',
									), 
								), 
								'Address' => array(
									'blk', 
									'level',
									'unit',
									'street',
									'building',
									'pincode' => array('label' => 'Postal Code','rules' => 'required','type' => 'pincode'),
									'property_ownership' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('property_ownership', 'property_ownerships', 'code', 'name', 'code'), 
										'label'=>'Property Ownership', 
										'has_first' => array('0', 'Select Property Ownership'), 
										'buttons' => '',
									),
									'address1' => array(
										'label' => 'Mailing Address', 
										'type'=>'multitext', 
										'style' => array('height' => '35px'), 
									),
									'address1b' => array(
										'label' => 'Mailing Address 2', 
										'type'=>'multitext', 
										'style' => array('height' => '35px'), 
									),  
									'address2' => array(
										'label' => 'Business Address', 
										'type'=>'multitext', 
										'style' => array('height' => '35px'), 
									), 
									'country_address_id' => array(
										'type' => 'list', 
										'data_set' => $mlcb_country_hash, 
										'label'=>'Country of Address',
										'rules' => 'required'
									),
									'site_company', 
									'site_address', 
									'site_phone', 
								), 
								'Contact Details' => array(
									'hand_phone',
									'home_phone',
									'work_phone' => array('label' => 'Office Phone'),
									'sms_phone',
									'email', 
									'alternate_email', 
								), 
								'Bank Details' => array(
									'bank_account_number' => array('label' => 'Bank A/c No.'),
									'dda_number', 
									'batch_number', 
									'credit_limit', 
								), 
								'Next of Kin' => array(
									'nok_name' => array('label' => 'NOK Name'),
									'nok_contact' => array('label' => 'NOK Contact'),
									'nok_relation' => array('label' => 'NOK Relation'),
									'remarks' => array('type' => 'multitext', 'style' => array('height' => '35px')),
								), 
								'MLCB History' => array(
									'mlcb_last_os_principal' => array('label' => 'OS Principal'),
									'mlcb_last_datetime_request' => array('label' => 'Datetime Request'),
									'mlcb_last_no_of_loans' => array('label' => 'No. of Loans'),
								), 
								/*'Financial Details' => array(
									'annual_income' => array('type' => 'numeric')
								)*/
							)
						);
		$this->set_input_fields($input_fields);
		
		$this->secondary_modules = array(
			'application' => 'borrower_id', 
			'disbursement' => 'borrower_id', 
			'sms_log' => 'bid', 
		);
		
		$this->add_search_fields(
			array(
				'hand_phone', 
				'unit number', 
				'address1' => array('label' => 'Mailing Address'), 
			)
		);
	}
	/**
		Get the photo name
	   
		properties has these values, use them to decide the file name
		['tmp_name']- the uploaded file in the temporary directory on the web server.
		['name'] - the actual name of the uploaded file.
		['size'] - the size in bytes of the uploaded file.
		['type'] - the MIME type of the uploaded file.
		['error'] - the error code associated with this file upload.
    */
	function get_photo_name( $properties )
	{
		return md5($properties['name'].rand().date()).".jpg";
	}
	
	function process_view_data()
	{
		foreach($this->rset as &$row)
		{
			if($row['image']) $row['image'] = "<img src='".BASEURL."files/borrower_images/{$row['image']}' width='45'/>";
			else $row['image'] = "";
			
			$row['status'] = str_replace("Blacklisted", "<span class='redtext'>Blacklisted</span>", $row['status']);
			
			$pod = $this->property_ownership_data();
			if(isset($pod[$row['property_ownership']])) $row['property_ownership'] = $pod[$row['property_ownership']];
		}
		
		$this->__call('process_view_data');
	}

	function process_data_set()
	{
		$edit_id = G('id');
		$old_status = $this->db->get_first("SELECT blacklisted FROM borrowers WHERE id = '$edit_id'");
		$new_status = $this->data_set['blacklisted'];
		if($new_status == "1" AND $old_status == "0")
		{
			$this->data_set['blacklist_date'] = date("Y-m-d");
			flash_message("info", "Blacklist date set for this borrower as {$this->data_set['blacklist_date']}");
		}
	}
	
	function do_after_insert($id)
	{
		$name = $this->db->mres($this->get_input('name'));
		if(!$this->db->query("INSERT INTO ledgers(name, ledger_type_id, borrower_id) VALUES('$name', '1', '$id')"))
		{
			flash_message("error", "Failed to create corresponding Ledger for Customer - ".$this->db->error_message());
		}
		else
		{
			$lid = $this->db->get_last_insert_id();
			$this->db->query("UPDATE borrowers SET ledger_id = '$lid' WHERE id = '$id'");
		}
	}
	function do_after_update($id)
	{
		$this->load->helper("loan");
		
		$name = $this->db->mres($this->get_input('name'));

		//update loans in CMR beloging to this borrower.
		$this->db->query("UPDATE payment_due_report SET deprecated = '1' WHERE borrower_id = '$id'");
		regenerate_payment_due();

		//create ledger if missing. Else update it.
		if(!$this->db->get_first("SELECT id FROM ledgers WHERE borrower_id = '$id'"))
		{
			if(!$this->db->query("INSERT INTO ledgers(name, ledger_type_id, borrower_id) VALUES('$name', '1', '$id')"))
			{
				flash_message("error", "Failed to create corresponding Ledger for Customer - ".$this->db->error_message());
			}
			else
			{
				$lid = $this->db->get_last_insert_id();
				$this->db->query("UPDATE borrowers SET ledger_id = '$lid' WHERE id = '$id'");
			}
		}
		else
		{
			if(!$this->db->query("UPDATE ledgers SET name = '$name', ledger_type_id = '1' WHERE borrower_id = '$id'"))
			{
				flash_message("error", "Failed to update corresponding Ledger for Customer");
			}
		}

		// updating in mlcb table
		$uid=$this->get_input('uid');
		if(!$this->db->query("UPDATE mlcb_applications SET name = '$name' WHERE uid = '$uid'"))
		{
			flash_message("error", "Failed to update");
		}
	}

	function get_details_new($uid, $group="borrower1"){
		
		if(!get_option("online_application_cap")){
			$this->get_details_43($uid, $group);
		}else{
			$borrower_info = $this->borrower_info($uid);
			if($borrower_info){
				die(json_encode($borrower_info));
			}else{ 
				$this->get_details_43($uid, $group);
			}
		}

		
	}

	function borrower_info_apc($uid,$borrower_type_id=1,$group){
		
		if ($group == 'borrower1') {
			$id_val = 'uid';
		} else if ($group == 'surety1') {
			$id_val = 'nok_uid';
			$sql_nok = "SELECT *, upper(name) as name, dob as BthDat, upper(company) as CurEmp, upper(blk) as AddBlk, upper(street) as AddStr, upper(unit) as AddUnt, upper(building) as AddBld, postal as AddPos,postal1 as AdPos1,upper(street1) as AddStr1, upper(unit1) as AddUnt1, upper(building1) as AddBld1,upper(blk1) as AddBlk1, upper(address1) as AddFul, country_id as AddCty_id, hand_phone as ConNo, gender as Gen,annual_income as AnnualIncome,position_code as positions_id,specialisation_code as specialisations_id, appl.amount as LoanReqAmt,appl.new_surety_id as sr_id FROM borrowers as borr LEFT JOIN applications as appl on appl.borrower_id = borr.id WHERE borr.nok_uid = '$uid'  ORDER BY borr.id DESC LIMIT 1";
		} 
		$sql = "SELECT *, upper(name) as name, dob as BthDat, upper(company) as CurEmp, upper(blk) as AddBlk, upper(street) as AddStr, upper(unit_address) as AddUnt, upper(building) as AddBld, upper(pincode) as AddPos, upper(block_address) as AddFul, country_id as AddCty_id,amount,sms_phone as ConNo, gender as Gen FROM apc_borrowers WHERE ".$id_val ." = '$uid'  ORDER BY id DESC LIMIT 1";

			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 0)
			{
				$sql = "SELECT *, upper(name) as name, dob as BthDat, upper(company) as CurEmp, upper(blk) as AddBlk, upper(street) as AddStr, upper(unit) as AddUnt, upper(building) as AddBld, postal as AddPos,postal1 as AdPos1,upper(street1) as AddStr1, upper(unit1) as AddUnt1, upper(building1) as AddBld1,upper(blk1) as AddBlk1, upper(address1) as AddFul, country_id as AddCty_id, hand_phone as ConNo, gender as Gen,annual_income as AnnualIncome,position_code as positions_id,specialisation_code as specialisations_id, appl.amount as LoanReqAmt,appl.new_surety_id as sr_id FROM borrowers as borr LEFT JOIN applications as appl on appl.borrower_id = borr.id WHERE borr.uid = '$uid'  ORDER BY borr.id DESC LIMIT 1";

				if ($group == 'borrower1') {
					//$id_val = 'uid';
				} else if ($group == 'surety1') {
					$sql = $sql_nok;
				}
				



			}

						

			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$data = array();

				if(!empty($r['acra_pos_id'])){
					$r['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r['acra_pos_id']."'");
				}

				$r['property_ownership'] = $r['residential_type'];

				if(empty($r['AddPos'])) { $r['AddPos'] = $r['AdPos1']; }
				if(empty($r['AddStr'])) { $r['AddStr'] = $r['AddStr1']; }
				if(empty($r['AddUnt'])) { $r['AddUnt'] = $r['AddUnt1']; }
				if(empty($r['AddBld'])) { $r['AddBld'] = $r['AddBld1']; }
				if(empty($r['AddBlk'])) { $r['AddBlk'] = $r['AddBlk1']; }
				
				if (array_key_exists("next_of_kin",$r))
  				{
  					if($r['next_of_kin'] == "Guarantor's Particulars" && $group=='surety1')
  					{
  						$r['name'] = strtoupper($r['nok_name']);
  						$r['uid'] = strtoupper($r['nok_uid']);
  						$r['BthDat'] = feeddate($r['nok_dob']);
  						$r['CurEmp'] = strtoupper($r['nok_company']);
  						$r['AddUnt'] = strtoupper($r['nok_unit_address']);
  						$r['AddPos'] = $r['nok_postal'];
  						$r['AddFul'] = strtoupper($r['nok_block_address']);
  						$r['country_id'] = $r['country_id_2'];
  						$r['ConNo'] = $r['nok_sms_phone'];

  						$r['property_ownership'] = $r['nok_residential_type'];
  						
  					} 
  				} else {
  					if($r['sr_id'] != '0' && $r['sr_id'] != '') 
					{
						$s_sql = "SELECT *,identification_type_id as a2_identification_type_id, name as a2_name, dob as a2_BthDat, company as a2_CurEmp, blk as a2_AddBlk, street as a2_AddStr, unit as a2_AddUnt, building as a2_AddBld, postal as a2_AddPos, postal1 as a2_AdPos1, street1 as a2_AddStr1, unit1 as a2_AddUnt1, building1 as a2_AddBld1, blk1 as a2_AddBlk1, address1 as a2_AddFul, country_id as a2_country_id, hand_phone as a2_ConNo, gender as a2_Gen, annual_income as a2_annual_income, appl.amount as a2_amount,borr.uid as a2_uid FROM borrowers as borr LEFT JOIN applications as appl on borr.id = appl.new_surety_id WHERE borr.id = ".$r['sr_id']." ORDER BY borr.id DESC LIMIT 1";

						$s_query = $this->db->query($s_sql);

						if(mysqli_num_rows($s_query) == 1)
						{
							$r1 = mysqli_fetch_assoc($s_query);
							$r['mlcb'] = 0;
							$data = array();

							if(!empty($r1['acra_pos_id'])){
								$r1['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r1['acra_pos_id']."'");
							}
				
							if(!empty($r1['specialisation_code'])){
								$r1['a2_specialisations_id']=$this->db->get_first("SELECT id FROM specialisations WHERE id = '".$r1['specialisation_code']."'");
							}

							if(!empty($r1['position_code'])){
								$r1['a2_positions_id']=$this->db->get_first("SELECT id FROM positions WHERE id = '".$r1['position_code']."'");
							}

							if(empty($r1['a2_AddPos'])) { $r1['a2_AddPos'] = $r1['a2_AdPos1']; }
							if(empty($r1['a2_AddStr'])) { $r1['a2_AddStr'] = $r1['a2_AddStr1']; }
							if(empty($r1['a2_AddUnt'])) { $r1['a2_AddUnt'] = $r1['a2_AddUnt1']; }
							if(empty($r1['a2_AddBld'])) { $r1['a2_AddBld'] = $r1['a2_AddBld1']; }
							if(empty($r1['a2_AddBlk'])) { $r1['a2_AddBlk'] = $r1['a2_AddBlk1']; }
							$r1['a2_BthDat'] = feeddate($r1['a2_BthDat']);

							$data = $r1;
						}
					}
  				}

				$r['mlcb'] = 0;
				
				if(!empty($r['acra_pos_id'])) {
					$r['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r['acra_pos_id']."'");
				}
				
				if(!empty($r['specialisation_code'])) {
					$r['specialisations_id']=$this->db->get_first("SELECT id FROM specialisations WHERE code = '".$r['specialisation_code']."'");
				}

				if(!empty($r['position_code'])){
					$r['positions_id']=$this->db->get_first("SELECT id FROM positions WHERE code = '".$r['position_code']."'");
				}
				
				foreach($r as $k=>$v)
				{
					$data[str_replace('a3_','',$k)]=$v;
				}
				$data['dob'] = feeddate($r['BthDat']);
				//$data['AddCty_id'] = 1;
				//$data['ConCtyCode'] = 65;
			
				return $data;
				die();
			}
	}
	
	function borrower_info($uid, $borrower_type_id=1){
		$res = $this->db->query("SELECT * FROM onlineapps WHERE third_form_fin = '".$uid."' OR twelth_form_finno='".$uid."' ORDER BY ID DESC LIMIT 1");
		
		if(mysqli_num_rows($res) == 1)
		{	
			$rows = mysqli_fetch_assoc($res);
			$identification_type_id=1;
			$formtype = $rows['formtype'];
			if($formtype==1){
				//EMPLOYEE FORM
				//die('employee');
				$gender = '';
				$marital_status = '';
				if($rows['fifth_form_sex']==1) $gender="Male"; else $gender="Female";
				$marital_status='';
				if($rows['fifth_form_mstatus']==1)
					$marital_status="Single";
				else if($rows['fifth_form_mstatus']==2)	
					$marital_status="Married";
				else
					$marital_status="Other";
				$eightth_form_finno = '';
				$first = substr($rows['fifth_form_fin'], 0, 1);
				if($first=="T" || $first=="F" || $first=="G"){
					$eightth_form_finno = 3;
				}else{
					$eightth_form_finno = 1;
				}
				/*****************************************************/ 
				$row['id'] = 0;
				$row['ledger_id'] = 0;
				$row['uid'] = $rows['third_form_fin'];
				$row['name'] = $rows['third_form_name']; 
				$row['borrower_type_id'] = $borrower_type_id;
				$row['blacklisted']  = 0;
				$row['blacklist_date'] = '0000-00-00'; 
				$row['blacklist_reason_id'] = 0; 
				$row['uid'] = $uid; 
				$row['annual_income'] = $rows['sixth_form_annual_income'];
				$row['dob'] = iso_date($rows['fifth_form_dob'], get_option('date_input_format' , '%d-%m-%Y') );
				



				$row['identification_type_id'] = $eightth_form_finno;
				$row['address1'] = $rows['fifth_form_resaddress'];
				$row['address1b'] = '';
				$row['address2'] = '';
				$row['city'] = '';
				$row['state'] = '';

				$row['country_id']  = $rows['fifth_form_race'];
				$row['pincode'] = $rows['fifth_form_postcode']; 
				$row['work_phone'] = $rows['sixth_form_hp'];
				$row['home_phone'] = $rows['fifth_form_hometel']; 
				$row['hand_phone'] = $rows['third_form_handphone'];  
				$row['sms_phone'] = $rows['third_form_handphone']; 
				$row['email'] = ''; 
				$row['alternate_email'] = ''; 
				$row['blk'] = ''; 
				$row['level'] = ''; 
				$row['unit'] = $rows['fifth_form_unitno']; 
				$row['street'] = ''; 
				$row['building'] = ''; 
				$row['company'] = $rows['sixth_form_companyname']; 
				$row['designation'] = $rows['sixth_form_position']; 
				$row['sms_subscription'] = '1'; 
				$row['image'] = null;
				$row['image2'] = null;
				$row['nok_name'] = ''; 
				$row['nok_contact'] = ''; 
				$row['nok_relation'] = ''; 
				$row['remarks'] = ''; 
				$row['borrower_remarks'] = ''; 
				$row['bank_account_number'] = ''; 
				$row['home_status'] = ''; 
				$row['home_status_others'] = ''; 
				$row['giro_bank'] = ''; 
				$row['giro_bank_id'] = 0; 
				$row['giro_branch'] = ''; 
				$row['giro_account_number'] = ''; 
				$row['giro_approval_date'] = ''; 
				$row['dda_number'] = ''; 
				$row['gender'] = $gender;
				$row['marital_status'] = $marital_status;
				$row['site_company'] = ''; 
				$row['site_address'] = ''; 
				$row['site_phone'] = ''; 
				$row['rating'] = ''; 
				$row['business_pincode'] = $rows['sixth_form_postcode']; 
				$row['property_ownership'] = ''; 
				$row['monthly_income'] = '0.00'; 
				$row['past_6m_income'] = '0.00'; 
				$row['ethnic_group_id'] = 1; 
				$row['specialisation_code'] = ''; 
				$row['position_code'] = ''; 
				$row['country_address_id'] = ''; 
				$row['other_specialisation'] = ''; 
				$row['mlcb_last_os_principal'] = '0.00'; 
				$row['mlcb_last_datetime_request'] = '0000-00-00 00:00:00'; 
				$row['mlcb_last_no_of_loans'] = '0'; 
				$row['batch_number'] = ''; 
				$row['credit_limit'] = '0.00'; 
				$row['giro_remarks'] = ''; 
				$row['os_loan_amount'] = $rows['sixth_form_amount_needed'];
				$row['existing_loans'] = '0'; 
				
				return $row;
	
			}else{
				//HELPER FORM
				//die('helper');
				$gender = '';
				if($rows['nineth_form_sex']==1) $gender="Male"; else $gender="Female";
				$marital_status='';
				if($rows['eightth_form_mstatus']==1)
					$marital_status="Single";
				else if($rows['eightth_form_mstatus']==2)	
					$marital_status="Married";
				else
					$marital_status="Other";
				$eightth_form_finno = '';
				$first = substr($rows['eightth_form_finno'], 0, 1);
				if($first=="T" || $first=="F" || $first=="G"){
					$eightth_form_finno = 3;
				}else{
					$eightth_form_finno = 1;
				}
				/*****************************************************/ 
				$row['id'] = 0;
				$row['ledger_id'] = 0;
				$row['uid'] = $rows['twelth_form_finno'];
				$row['name'] = $rows['twelth_form_name']; 
				$row['borrower_type_id'] = $borrower_type_id;
				$row['blacklisted']  = 0;
				$row['blacklist_date'] = '0000-00-00'; 
				$row['blacklist_reason_id'] = 0; 
				$row['uid'] = $uid; 
				$row['annual_income'] = $rows['nineth_form_annual_income'];
				$row['dob'] = iso_date($rows['eightth_form_dob'], get_option('date_input_format' , '%d-%m-%Y') );
				$row['identification_type_id'] = $eightth_form_finno;
				$row['address1'] = $rows['eightth_form_ph_address'];
				$row['address1b'] = '';
				$row['address2'] = '';
				$row['city'] = '';
				$row['state'] = '';

				$row['country_id']  = $rows['eightth_form_race'];
				$row['pincode'] 	= $rows['eightth_form_postalcode']; 
				$row['work_phone'] 	= $rows['nineth_form_emp_hp'];
				$row['home_phone'] 	= $rows['eightth_form_handphone2'];
				$row['hand_phone'] 	= $rows['twelth_form_handphone'];
				$row['sms_phone'] 	= $rows['twelth_form_handphone'];
				$row['email'] = ''; 
				$row['alternate_email'] = ''; 
				$row['blk'] = ''; 
				$row['level'] = ''; 
				$row['unit'] = '';
				$row['street'] = ''; 
				$row['building'] = ''; 
				$row['company'] = $rows['nineth_form_agency_name'];  
				$row['designation'] = ""; 
				$row['sms_subscription'] = '1'; 
				$row['image'] = null;
				$row['image2'] = null;
				$row['nok_name'] = ''; 
				$row['nok_contact'] = ''; 
				$row['nok_relation'] = ''; 
				$row['remarks'] = ''; 
				$row['borrower_remarks'] = ''; 
				$row['bank_account_number'] = ''; 
				$row['home_status'] = ''; 
				$row['home_status_others'] = ''; 
				$row['giro_bank'] = ''; 
				$row['giro_bank_id'] = 0; 
				$row['giro_branch'] = ''; 
				$row['giro_account_number'] = ''; 
				$row['giro_approval_date'] = ''; 
				$row['dda_number'] = ''; 
				$row['gender'] = $gender;
				$row['marital_status'] = $marital_status;
				$row['site_company'] = ''; 
				$row['site_address'] = ''; 
				$row['site_phone'] = ''; 
				$row['rating'] = ''; 
				$row['business_pincode'] = ''; 
				$row['property_ownership'] = ''; 
				$row['monthly_income'] = '0.00'; 
				$row['past_6m_income'] = '0.00'; 
				$row['ethnic_group_id'] = 1; 
				$row['specialisation_code'] = ''; 
				$row['position_code'] = ''; 
				$row['country_address_id'] = ''; 
				$row['other_specialisation'] = ''; 
				$row['mlcb_last_os_principal'] = '0.00'; 
				$row['mlcb_last_datetime_request'] = '0000-00-00 00:00:00'; 
				$row['mlcb_last_no_of_loans'] = '0'; 
				$row['batch_number'] = ''; 
				$row['credit_limit'] = '0.00'; 
				$row['giro_remarks'] = ''; 
				$row['os_loan_amount'] = $rows['tenth_form_you_need_amt'];
				$row['existing_loans'] = '0'; 
				
				return $row;
			}
		}
		else
		{	//die("");
			return false;
		}
	} //END OF FUNCTION


	#Used by ajax call on custom loan add page for borrower details
	function get_details($uid, $group)
	{
		//die($uid);
		$uid = trim($this->db->mres($uid));

		if($group == "corporate_borrower1") $borrower_type_id = "2";
		else $borrower_type_id = "1";

		$online_application_apc = get_option('online_application_apc');
		$borrower_info_apc = $this->borrower_info_apc($uid,$borrower_type_id,$group);
		if($borrower_info_apc && $online_application_apc){
			die(json_encode($borrower_info_apc));
		}


		/**********************COMPARING DATA FROM ONLINEAPPS TABLE FIRST*****/ 
		$online_application_cap = get_option("online_application_cap");
		$borrower_info = $this->borrower_info($uid,$borrower_type_id);
		if($borrower_info && $online_application_cap){
			die(json_encode($borrower_info));
		}else{ 
		/**********************COMPARING DATA FROM ONLINEAPPS TABLE FIRST*****/
		$sql = "SELECT b.*, (SELECT SUM(d.amount - (SELECT IFNULL(SUM(r.principal), 0) FROM repayments r where disbursement_id = d.id AND cheque_dishonour !='1' AND r.deleted = 0)) FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b1 ON ap.borrower_id = b1.id WHERE b1.uid = b.uid AND ap.deleted = 0) as os_loan_amount, (SELECT COUNT(id) FROM applications ap WHERE borrower_id = b.id) as existing_loans FROM borrowers b WHERE uid = '$uid' AND borrower_type_id = '$borrower_type_id' ORDER BY id LIMIT 1";
		// die($sql);
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			$r['dob'] = feeddate($r['dob']);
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

		}//end else /*****************************************************/ 
	}

	function get_details_43($uid, $group)
	{
		$uid = trim($this->db->mres($uid));

		if($group == "corporate_borrower1") $borrower_type_id = "2";
		else $borrower_type_id = "1";

		$r = array('uid' => $uid,
					'borrower_type_id' => $borrower_type_id,
					);

		$sql = "SELECT b.*, (SELECT SUM(d.amount - (SELECT IFNULL(SUM(r.principal), 0) FROM repayments r where disbursement_id = d.id AND cheque_dishonour !='1' AND r.deleted = 0)) FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b1 ON ap.borrower_id = b1.id WHERE b1.uid = b.uid AND ap.deleted = 0) as os_loan_amount, (SELECT COUNT(id) FROM applications ap WHERE borrower_id = b.id) as existing_loans FROM borrowers b WHERE uid = '$uid' AND borrower_type_id = '$borrower_type_id' ORDER BY id LIMIT 1";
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
	
	

	function get_details_mlcb($uid)
	{
		$sql = "SELECT * FROM mlcb_applications WHERE uid = '$uid' AND created_on >='2018-11-30' ORDER BY id DESC LIMIT 1";
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			$r['mlcb'] = 1;

			foreach($r as $k=>$v)
			{
				if(substr($k, 0, 3) == "a2_" || substr($k, 0, 3) == "a3_")
				{
					unset($r[$k]);
				}
			}
				$r['AddCty_id'] = 1;
				$r['ConCtyCode'] = 65;
			
		}
		return $r;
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
	function addresss_search($postal_code, $uid)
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
			$building_number=trim($r['building_number']);
			$street_name=trim($r['street_name']);
			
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

		$array = array('address' => $address, 'building_number'=>$building_number, 'street_name'=>$street_name, 'country_id' => $country_id, 'alert' => $alert);

		die(json_encode($array));
	}
	
	function search_borrowers_with_mobile($phone)
	{
		//get other borrowers with this same PO
		//print "SELECT * FROM borrowers WHERE work_phone = '$phone' OR home_phone = '$phone' OR hand_phone = '$phone' OR sms_phone = '$phone' ";
		$result = $this->db->query("SELECT * FROM borrowers WHERE work_phone = '$phone' OR home_phone = '$phone' OR hand_phone = '$phone' OR sms_phone = '$phone' ");
		if(mysqli_num_rows($result) > 0)
		{
			
			$alert = strtoupper("These borrowers have the same phone number: \n\n");
			while($r = mysqli_fetch_assoc($result))
			{
				$alert .= $r['uid']." - ".$r['name']."\n";
			}
		}

		$array = array('alert' => $alert);

		die(json_encode($array));
	}
	
	function do_before_delete($id)
	{
		if($this->db->get_first("SELECT COUNT(*) FROM applications WHERE borrower_id = '$id' OR new_surety_id = '$id'"))
		{
			flash_message("error", "This borrower/surety has been used in some loan, hance cannot be deleted.");
			goback();
		}
		$used_vouchers = $this->db->get_first("SELECT COUNT(*) FROM vouchers WHERE borrower_id = '$id' AND deleted = 0");
		if($used_vouchers)
		{
			flash_message("error", "This borrower/surety has been used in $used_vouchers voucher(s), hance cannot be deleted - "."SELECT COUNT(*) FROM vouchers WHERE borrower_id = '$id' AND deleted = 0");
			goback();
		}
	}
	
	function do_after_delete($id)
	{
		if($id != 0)
		{
			if(!$this->db->query("DELETE FROM ledgers WHERE borrower_id = '$id'"))
			{
				flash_message("error", "Could not delete ledger entry for customer #$id");
			}
		}
	}
	
	function borrower_list($type)
	{
		if(session_get('username') != "root" && !is_admin())
		{
			$ac = $this->load->controller("application");
			$ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
			$where_clause = " AND (SELECT COUNT(id) FROM applications ap WHERE borrower_id = b.id $ro_where) > 0";
		}
		$lender_name = get_option("lender_name");

		$sql = "SELECT *, b.name as borrower, bt.name as borrower_type FROM borrowers b LEFT JOIN borrower_types bt ON b.borrower_type_id = bt.id LEFT JOIN applications ap ON ap.borrower_id = b.id WHERE bt.id = '$type' $where_clause AND ap.deleted = 0 ORDER BY b.name";
		//die($sql);
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$entry['borrower'] = $r['borrower'];
				$entry['uid'] = $r['uid'];
				$entry['borrower_type'] = $r['borrower_type'];
				$entry['account_number'] = $r['account_number'];
				$entry['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y'));
				$entry['amount'] = $r['amount'];
				$entry['contact'] = $r['address1']."<br />";
				$entry['contact'] .= "
				Hand Phone: {$r['hand_phone']}<br />
				Home Phone: {$r['home_phone']}<br />
				SMS Phone: {$r['sms_phone']}<br />
				Business Phone: {$r['work_phone']}<br />
				";
				
				$entries[] = $entry;
			}
			
			$html = "
				<style>
					body {font-size: 10pt;}
			
					table {width: 100%; margin-bottom: 15px;}
					table td {vertical-align: top;}
					table th {font-weight: bold; text-align: left;}
		
					.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
					.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
					.listing th {width: 200px;font-weight: bold;}
					.listing td {}
			
					.table_parent { border: 1px solid #000; page-break-inside: avoid; }
					.table_parent table {border: 0 none;}
					.table_parent table th, .table_parent table td {border-right: 0 none;}
			
					.simple td {width: 50%;}
					.section_head {border-top: 2px solid #000;border-bottom: 2px solid #000;}
		
					h1 {text-align: center; font-size: 16pt; }
					h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 10px; padding-bottom: 10px; font-size: 11pt;}
			
					.bold {font-weight: bold;}
					.normal {font-weight: normal;}
					.underline {text-decoration: underline;}
					.align_center {text-align: center;}
					.align_left {text-align: left;}
					.align_right {text-align: right;}
					.bg_999 {background-color: #999;}
					.bg_aaa {background-color: #aaa;}
					.bg_ccc {background-color: #ccc;}
			
					.half {float: left; width: 50%; }
		
					.space{padding: 5px;}
				</style>
				<h1>$lender_name</h1>
				<h1>Customer List</h1>
				<table class=\"listing\" cellpadding=\"5\">
					<thead>
						<tr class='thead'>
							<th class=\"bold\">Customer Name</th>
							<th class=\"bold\">Customer Type</th>
							<th class=\"bold\">Personal Identification, Incorporation or Registration Number</th>
							<th class=\"bold\">Loan Account Number</th>
							<th class=\"bold\">Date of Loan</th>
							<th class=\"bold\">Loan Amount</th>
						</tr>
					</thead>";
					foreach($entries as $r) {
					$html .= "
						<tr>
							<td>
								<strong>{$r['borrower']}</strong>
								<br />
								{$r['contact']}
							</td>
							<td>{$r['borrower_type']}</td>
							<td>{$r['uid']}</td>
							<td>{$r['account_number']}</td>
							<td>{$r['date']}</td>
							<td>{$r['amount']}</td>
						</tr>";
					}
					$html .= "
				</table>
";
			die($html);
			return $html;
		}
	}
	
	function send_sms()
	{
		$s = $this->load->controller('sms');
		$message = P('message');
		$ids = $_POST['id'];
		$success = $fail = 0;
		
		foreach($ids as $id)
		{
			$number = $this->db->get_first("SELECT hand_phone FROM borrowers WHERE id = '$id' AND sms_subscription = '1'");
			if($number)
			{
				$status = $s->send($number, $message);
				if($status == "success")
				{
					$success++;
					if(!$this->db->query("INSERT INTO vt_sms_log(number, message, status, category, reference, time_send) VALUES('$number', '$message', 'success', 'direct', $id, NOW())"))
					{
						flash_message("error", "SMS sent but failed to log it.");
					}
				}
				else
				{
					flash_message("error", "Message sending to $number failed - $status");
					$fail++;
				}
			}
			else
			{
				flash_message("error", "Hand Phone Number does not exists or SMS Subscription is disabled for this borrower");
			}
		}
		if($success) flash_message("success", "Message sent to $success borrowers successfully");
		if($fail) flash_message("error", "Message sending to $fail borrowers failed");
		
		goback();
	}
	
	function upload_image()
	{
		$jpeg_data = file_get_contents('php://input');
		
		$photo_name = md5(rand().rand().date()).".jpg";
		$url = "files/borrower_images/$photo_name";
		
		if(!file_exists("files/borrower_images/"))
			die("files/borrower_images/ doesn't exist");

		if(!is_writable("files/borrower_images/"))
			die("files/borrower_images/ is not writable");

		if(file_put_contents( $url, $jpeg_data ) !== false)
		{
			die($photo_name);
		}
		else
		{
			die("Failed to save photo");
		}
	}
	
	/*
	date: 2015-12-03
	author: Ryan
	note: this function is called when loading the dashboard page. This is called using ajax.
	use: to check if borrower_type_id + uid unique index is applied or not in borrowers table.
	*/
	function has_unique_key()
	{
		$sql = "SHOW INDEX FROM `borrowers` where Column_name IN ('borrower_type_id','uid') AND Key_name LIKE 'borrower_type_id%';";
		$result = $this->db->query($sql) or die('0');
		if(mysqli_num_rows($result) == 2)
		{
			$cnt = 0;
			while($r = mysqli_fetch_assoc($result))
			{
				if($r['Column_name'] == 'borrower_type_id' && $r['Seq_in_index'] == '1') $cnt++;
				if($r['Column_name'] == 'uid' && $r['Seq_in_index'] == '2') $cnt++;
			}
			if($cnt == 2) return true;
		}
		return false;
	}
	
	/*
	date: 2015-12-28
	author: Ryan
	use: this function is to backup borrower images.
	note: action = compress or download
	*/
	function backup_images($action = '', $name = '')
	{
		if($_POST['submit'] == "Backup Images Now") $action = 'compress';
		
		$this->load->helper('download');
		if($action == 'download')
		{
			$path = HOMEPATH.'/files/' . $name;
			download_file($path , $name);
			return;
		}
		elseif($action == 'compress')
		{
			$this->load->helper('archive');
			
			$dir = HOMEPATH."/files";
			
			$src = array();
			foreach(glob($dir.'/borrower_images/*.jpg') as $file) {
				$src[] = $file;
			}
			
			$datetime = date('Y-m-d-H-i-s');
			$zip = "files/borrower_images-$datetime.zip";
			
			//remove all previous borrower_images compressed files.
			foreach(glob($dir.'/borrower_images-*.zip') as $file) unlink($file);
			
			zip_compress($src, $zip);
			
			$url = site_url("borrower/backup_images/download/".urlencode("borrower_images-$datetime.zip"));
			
			// force_download("borrower_images-$datetime.zip", $zip);
			
			$download_link = "<a href=\"$url\">Download Customer Images (ZIP)</a>";
			flash_message("Backup borrower images was created successfully - $download_link");
		}
		
		$content = <<<EOT
		<form action="" method="post">
			<table class="normal">
			<tbody>
				<tr>
					<td>After clicking this button you shall get a backup file download link</td>
					<td><input type="submit" name="submit" value="Backup Images Now" class="save"></td>
				</tr>
			</tbody>
			</table>
		</form>
EOT;
		
		$data = array('title' => 'Customer Images Backup' , 'content' => $content);
		$this->load->view('basict' , $data);
	}
	
	function property_ownership_data()
	{
		return array(
			'NOTOWNPP' => 'Does not own any property', 
			'OWNHDB1R' => 'HDB 1-room', 
			'OWNHDB2R' => 'HDB 2-room', 
			'OWNHDB3R' => 'HDB 3-room', 
			'OWNHDB4R' => 'HDB 4-room', 
			'OWNHDB5R' => 'HDB 5-room', 
			'OWNACEC' => 'Apartment / Condo / Executive Condo', 
			'OWNLNDED' => 'Landed', 
		);
	}
	
	function add()
	{
		$this->called_method = 'add';
		
		if( $this->input_fields['default'][0]['MLCB History'] ) 
			unset( $this->input_fields['default'][0]['MLCB History'] );
		
		$this->init_input_fields();
		
		return $this->_handler_add();
	}
	
	function edit()
	{
		$this->called_method = 'edit';
		
		if( $this->input_fields['default'][0]['MLCB History'] ) 
			unset( $this->input_fields['default'][0]['MLCB History'] );
		
		$this->init_input_fields();
		
		return $this->_handler_edit();
	}
}
//End
