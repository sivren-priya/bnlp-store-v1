<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	Patches Custom Controller
	
*/
class migrate_ignis extends Controller
{
	function __construct()
	{
		parent::Controller();
	}

	function migrate_borrowers(){
		$sql = "SET FOREIGN_KEY_CHECKS=0; ";
		$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());
		
		$sql = "truncate table borrowers;";
		$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());				

		$result = $this->db->query("SELECT * FROM _borrowers");
		if(mysqli_num_rows($result) > 0)
		{
			//loop over all the uids
			while($r = mysqli_fetch_assoc($result))
			{
				//print "<pre>"; print_r($r);die();
				$sql = "INSERT INTO borrowers(name, borrower_type_id, country_id, uid, home_phone, hand_phone, address1, pincode, annual_income) 
				VALUES('{$r['[Contact Person]']}', '1', '1', '{$r['IC No.']}', '{$r['First Contact No.']}', '{$r['Mobile No']}', '{$r['Mailing Address']}', '{$r['Postal Code']}', '{$r['Annual Income']}')";
				
				$this->db->query($sql);
//				or die($sql." ----- ".$this->db->error_message());		
									
			}
		}
		$sql = "SET FOREIGN_KEY_CHECKS=1; ";
		$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());
	}
	function migrate_application(){
		$sql = "SET FOREIGN_KEY_CHECKS=0; ";
		$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());
		
		$sql = "truncate table applications;";
		$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());				

		$result = $this->db->query("SELECT * FROM _disbursements");
		if(mysqli_num_rows($result) > 0)
		{
			//loop over all the uids
			while($r = mysqli_fetch_assoc($result))
			{
				//print "<pre>"; print_r($r);die();
				$borrower_id=$this->db->get_first("SELECT id FROM borrowers WHERE uid = '{$r['[Customer IC]']}'");
				$sql = "INSERT INTO applications(account_number, date, borrower_id, amount, loan_purpose_id, loan_type_id, LonPro, loan_status_id, loan_status_date) 
				VALUES('{$r['Loan Reference No.']}','{$r['Loan Date2']}', '$borrower_id', '{$r['Principal_amount']}', '6', '1', 'I', '1', '{$r['Loan Date2']}')";
				
				$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());		
									
			}
		}
		$sql = "SET FOREIGN_KEY_CHECKS=1; ";
		$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());
	}
	function migrate_disbursements(){
		/*
		1,	'daily',	365,	1),
		(2,	'weekly',	52,	7),
		(3,	'bi-weekly',	26,	14),
		(4,	'monthly',	12,	0),
		(5,	'annually',	1,	0),
		(6,	'payday',	365,	1),
		(7,	'quarterly',	4,	0),
		(8,	'semi-annually',	2,	0);
		*/
		$frequency=array('BI-Weekly'=>'3','Half-Monthly'=>'3','Monthly'=>'4','Weekly'=>'2');
		$sql = "SET FOREIGN_KEY_CHECKS=0; ";
		$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());
		
		$sql = "truncate table disbursements;";
		$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());				

		$result = $this->db->query("SELECT * FROM _disbursements");
		if(mysqli_num_rows($result) > 0)
		{
			//loop over all the uids
			while($r = mysqli_fetch_assoc($result))
			{
				//print "<pre>"; print_r($r);die();
				$date=strtotime($r['Loan Date2']);
				switch($r['Term Type']){
					case "BI-Weekly":
					case "Half-Monthly":
						$first_payment_date = date('Y-m-d',strtotime("+2 week", $date));
					break;
					case "Monthly":
						$first_payment_date = date('Y-m-d',strtotime("+1 month", $date));
					break;
					case "Weekly":
						$first_payment_date = date('Y-m-d',strtotime("+1 week", $date));
					break;
				}
				//print $first_payment_date;die();
				
				$application_id=$this->db->get_first("SELECT id FROM applications WHERE account_number = '{$r['[Loan Reference No.]']}'");
				$sql = "INSERT INTO disbursements(date, application_id, account_number, amount, interest_rate, interest_frequency_id, interest_calculation_method_id, installment_count, payment_frequency_id, late_interest_rate, first_payment_date, payment_type_id, book_id, book_amount,acceptance_fee, acceptance_fee_percent, late_fee, borrower_annual_income) 
				
				
				VALUES('{$r['Loan Date2']}', '$application_id', '{$r['Loan Reference No.']}', '{$r['Principal_amount']}', '{$r['annual_interest']}', '5','4',  '{$r['Instalment']}', '{$frequency[$r['Term Type']]}', '{$r['annual_interest']}','$first_payment_date','1','1','{$r['Principal_amount']}','0',0,0,'{$r['Annual Income']}'  )";
				
				$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());		
									
			}
		}
		$sql = "SET FOREIGN_KEY_CHECKS=1; ";
		$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());
	}
	function migrate_books(){
		$sql = "SET FOREIGN_KEY_CHECKS=0; ";
		$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());
		
					

		$result = $this->db->query("SELECT * FROM `_repayments` group by `Payment Mode`");
		if(mysqli_num_rows($result) > 0)
		{
			//loop over all the uids
			while($r = mysqli_fetch_assoc($result))
			{
			
				$book_id=$this->db->get_first("SELECT id FROM books WHERE name = '{$r['Payment Mode']}'");
				if(!$book_id){
					$findme    = 'BANK';
					$mystring1 = $r['Payment Mode.'];
					$pos1 = stripos($mystring1, $findme);
					// Nope, 'a' is certainly not in 'xyz'
					if ($pos1 === false) {
						$type='cash';
					}else{
						$type='bank';
					}						
					$sql = "INSERT INTO books(name, Bank, type ) 
					VALUES('{$r['Payment Mode']}', '1', '$type')";
					$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());		
					
				}
					
									
			}
		}
		$sql = "SET FOREIGN_KEY_CHECKS=1; ";
		$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());
	}
	function migrate_repayments(){
		$sql = "SET FOREIGN_KEY_CHECKS=0; ";
		$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());
		
		$sql = "truncate table repayments;";
		$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());				

		$result = $this->db->query("SELECT * FROM _repayments");
		if(mysqli_num_rows($result) > 0)
		{
			//loop over all the uids
			while($r = mysqli_fetch_assoc($result))
			{
				
				$application_id=$this->db->get_first("SELECT id FROM applications WHERE account_number = '{$r['Loan Reference No.']}'");
				$disbursement_id=$this->db->get_first("SELECT id FROM disbursements WHERE account_number = '{$r['Loan Reference No.']}'");
				$book_id=$this->db->get_first("SELECT id FROM books WHERE name = '{$r['Payment Mode']}'");
				
				$sql = "INSERT INTO repayments(disbursement_id, application_id, account_number, date, amount, permit_fee, acceptance_fee,late_fee, principal, interest, late_interest, receipt_number, payment_type_id, book_id ) 
				
				
				VALUES('$disbursement_id', '$application_id', '{$r['Loan Reference No.']}', '{$r['Paid Date2']}', '{$r['Total Paid']}', '{$r['Other Fees']}', '{$r['Other Fees']}' , '{$r['Late Fee']}' , '{$r['Principal']}', '{$r['Interest']}', '{$r['Late Interest']}', '{$r['Receipt no.']}','3','$book_id'  )";
				
				$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());		
									
			}
		}
		$sql = "SET FOREIGN_KEY_CHECKS=1; ";
		$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());
	}

}