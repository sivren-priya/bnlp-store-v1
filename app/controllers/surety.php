<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	surety Module
	
*/
class surety extends form
{
	function __construct()
	{
		parent::form('borrowers');
		
		define('AJAX', false);
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'name', 
							'country' => array('class' => 'auto', 'distinction'=>'true'), 
							'uid' => array('class' => 'auto', 'label'=>'ID no.'), 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'b.*',
												'country' => 'c.name'
												) ,
									
								'from' => "borrowers b ",
								'master' => 'b', 
								'join' => array(
									'countries c ON b.country_id=c.id'
									)
								);
		
		$input_fields = array(
							array(
								'Personal Details' => array(
									'uid' => array('label' => 'ID no.'),  
									'identification_type_id' => array(
										'has_first' => array('0', 'Select Identification Type'), 
										'type'=>'dropdown', 
										'dropdowndata'=>array('identification_type_id', 'identification_types', 'id', 'name', 'id'), 
										'buttons'=>array(), 
										'label' => 'ID. Type'
									),
									'name' => array('rules' => 'required'),
									'annual_income' => array(
										//'type' => 'numeric'
									), 
									'dob' => array('type' => 'date'),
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
									'blacklisted' => array('type'=>'boolean'), 
									'blacklist_reason_id' => array(
										'has_first'=>array(0, 'Select Blacklist Reason'), 
										'type'=>'dropdown', 
										'dropdowndata'=>array('blacklist_reason_id', 'blacklist_reasons', 'id', 'name', 'name'), 
										'label' => 'Blacklist Reason', 
										'module' => 'blacklist_reason', 
										'class' => 'blacklist_reason', 
									),
								), 
								'Address' => array(
									'blk', 
									'level',
									'unit',
									'street',
									'building',
									'pincode' => array('label' => 'Postal Code'),
									'company' => array('label' => 'Current Employer'),
									'designation' => array('label' => 'Position(Others)'),
									'address1' => array(
										'label' => 'Mailing Address', 
										'type'=>'multitext', 
										'style' => array('height' => '35px'), 
									), 
									'address2' => array(
										'label' => 'Business Address', 
										'type'=>'multitext', 
										'style' => array('height' => '35px'), 
									), 
								), 
								'Contact Details' => array(
									'hand_phone',
									'home_phone',
									'work_phone' => array('label' => 'Office Phone'),
									'sms_phone',
									'email', 
									'alternate_email', 
								), 
								/*'Financial Details' => array(
									'annual_income' => array('type' => 'numeric')
								)*/
							)
						);
		$this->set_input_fields($input_fields);
		
		$this->secondary_modules = array(
			//'application' => 'surety_id', 
			//'disbursement' => 'surety_id'
		);
	}
	
	function do_after_insert($id)
	{
		$name = $this->get_input('name');
		if(!$this->db->query("INSERT INTO ledgers(name, ledger_type_id, borrower_id) VALUES('$name', '1', '$id')"))
		{
			flash_message("error", "Failed to create corresponding Ledger for Customer");
		}
		else
		{
			$lid = $this->db->get_last_insert_id();
			$this->db->query("UPDATE borrowers SET ledger_id = '$lid' WHERE id = '$id'");
		}
	}
	
	function do_before_delete($id)
	{
		if($this->db->get_first("SELECT COUNT(*) FROM applications WHERE borrower_id = '$id' OR new_surety_id = '$id'"))
		{
			flash_message("error", "This borrower/surety has been used in some loan, hance cannot be deleted.");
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
}
//End
