<?php

class loan_cd extends Controller
{
	function __construct()
	{
		parent::Controller();
	}

	function edit_cd($disbursement_id)
	{
		
		if (P('submit') == 'Submit') {
			$disbursement_id = P('disbursement_id');
			$application_id = $this->db->get_first("SELECT application_id FROM disbursements where id='$disbursement_id' LIMIT 1");
			$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications where id='$application_id' LIMIT 1");
			
			$data = array(
					'email' => P('email'),
					'work_phone' => P('work_phone'),
					'home_phone' => P('home_phone'), 
					'hand_phone' => P('hand_phone'),
					'sms_phone' => P('sms_phone'),
					'address1' => P('address1'),
					'address2' => P('address2'),
					'company' => P('company'),
				);
			$record_exists = $this->db->get_first("SELECT count(*) as total FROM disbursement_contact_details where disbursement_id='$disbursement_id' and code='b1' LIMIT 1");
			if($record_exists == 0){
				$data2 = array(
						'disbursement_id' => P('disbursement_id'),
						'code' => 'b1',
						'email' => P('email'),
						'work_phone' => P('work_phone'),
						'home_phone' => P('home_phone'), 
						'hand_phone' => P('hand_phone'),
						'sms_phone' => P('sms_phone'),
						'address1' => P('address1'),
						'address2' => P('address2'),
						'company' => P('company'),
					);
				$this->db->insert("disbursement_contact_details", $data2);
			}
			$res = $this->db->update_record('disbursement_contact_details', $data, "disbursement_id = '$disbursement_id' and code='b1'");
			if ($res == 1) {
				$email=P('email');
				
				$this->db->query("UPDATE borrowers SET email = '$email' WHERE id = '$borrower_id'");
				$this->db->query("UPDATE payment_due_report SET borrower_email  = '$email' WHERE disbursement_id = '$disbursement_id'");
				
				echo "Successfully updated contact details.";
			}else{
				echo "Something went wrong.";
			}
			
		}else{
			$application_id = $this->db->get_first("SELECT application_id FROM disbursements where id='$disbursement_id' LIMIT 1");
			$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications where id='$application_id' LIMIT 1");
			
			$sql = "SELECT  email, work_phone, home_phone, hand_phone, sms_phone, address1, address2,company FROM disbursement_contact_details WHERE code='b1' and disbursement_id = '". $disbursement_id."'";
			$result = $this->db->query($sql) or die($sql);
			$email = $this->db->get_first("SELECT email FROM borrowers where id='$borrower_id' LIMIT 1");
			
			$r = mysqli_fetch_assoc($result);
			$r['email']=empty($email)?$r['email']:$email;
			die(json_encode($r));
		}
	}
	
}
