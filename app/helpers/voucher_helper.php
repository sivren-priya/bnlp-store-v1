<?php

function create_repayment_vouchers($repayment_id)
{
	$db = load_class('database');
	
	$voucher_number = $db->get_first("SELECT MaxNo FROM books WHERE id = (SELECT book_id FROM repayments WHERE id = '$repayment_id')")+1;
	$borrower_id = $db->get_first("SELECT borrowers.id FROM applications LEFT JOIN borrowers ON applications.borrower_id = borrowers.id LEFT JOIN repayments ON repayments.application_id = applications.id WHERE repayments.id = '$repayment_id' ");
	$ledger_id = $db->get_first("SELECT borrowers.ledger_id FROM applications LEFT JOIN borrowers ON applications.borrower_id = borrowers.id LEFT JOIN repayments ON repayments.application_id = applications.id WHERE repayments.id = '$repayment_id' ");
	$book_ledger_id = $db->get_first("SELECT id FROM ledgers WHERE book_id = (SELECT book_id FROM repayments where repayments.id = '$repayment_id')");
	
	//Main repayment voucher
	$sql = "
	INSERT INTO vouchers(date, voucher_number, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, payer_type_id) 
	SELECT date, '$voucher_number', 'R', 'R', id, amount, '$borrower_id',  account_number, payment_type_id, '$ledger_id', '$book_ledger_id', book_id ,payer_type_id
	FROM repayments WHERE repayments.id = '$repayment_id';";
	if(!$db->query($sql)) 
		die($sql." - ".$db->error_message()); //return false;
	
	//permit_fee = legal_fee+acceptance_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+renewal_fee+late_fee
	
	//Permit fee voucher
	$sql = "
	INSERT INTO vouchers(date, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, entry_mode, voucher_number,payer_type_id) 
	SELECT 
		date, 'R', 'R', id, legal_fee+acceptance_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+renewal_fee+late_fee, '$borrower_id', account_number, payment_type_id, (SELECT id FROM ledgers WHERE name = 'PermitFees'), '$ledger_id', '0', 'M', '$voucher_number' ,payer_type_id
	FROM repayments WHERE legal_fee+acceptance_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+renewal_fee+late_fee != 0 AND repayments.id = '$repayment_id';";
	if(!$db->query($sql))
		die($sql." - ".$db->error_message()); //return false;

	$sql = "
	INSERT INTO vouchers(date, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, entry_mode, voucher_number,payer_type_id) 
	SELECT 
		date, 'P', 'R', id, legal_fee+acceptance_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+renewal_fee+late_fee, '$borrower_id', account_number, payment_type_id, '$ledger_id', (SELECT id FROM ledgers WHERE name = 'PermitFees'), '0', 'M', '$voucher_number',payer_type_id FROM repayments WHERE legal_fee+acceptance_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+renewal_fee+late_fee != 0 AND repayments.id = '$repayment_id';";
	if(!$db->query($sql)) 
		die($sql." - ".$db->error_message()); //return false;
	
	//Interest voucher
	$sql = "
	INSERT INTO vouchers(date, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, entry_mode, voucher_number,payer_type_id) 
	SELECT date, 'R', 'R', id, interest, '$borrower_id', account_number, payment_type_id, (SELECT id FROM ledgers WHERE name = 'Interest'), '$ledger_id', '0', 'M', '$voucher_number',payer_type_id FROM repayments WHERE interest != 0 AND repayments.id = '$repayment_id';";
	if(!$db->query($sql)) 
		die($sql." - ".$db->error_message()); //return false;

	$sql = "
	INSERT INTO vouchers(date, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, entry_mode, voucher_number,payer_type_id) 
	SELECT 
		date, 'P', 'R', id, interest, '$borrower_id', account_number, payment_type_id, '$ledger_id', (SELECT id FROM ledgers WHERE name = 'Interest'), '0', 'M', '$voucher_number',payer_type_id FROM repayments WHERE interest != 0 AND repayments.id = '$repayment_id';";
	if(!$db->query($sql)) 
		die($sql." - ".$db->error_message()); //return false;

	//Late Interest Voucher
	$sql = "
	INSERT INTO vouchers(date, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, entry_mode, voucher_number,payer_type_id) 
	SELECT 
		date, 'R', 'R', id, late_interest, '$borrower_id', account_number, payment_type_id, (SELECT id FROM ledgers WHERE name = 'LateInterest'), '$ledger_id', '0', 'M', '$voucher_number',payer_type_id FROM repayments WHERE late_interest != 0 AND repayments.id = '$repayment_id';";
	if(!$db->query($sql)) 
		die($sql." - ".$db->error_message()); //return false;

	$sql = "
	INSERT INTO vouchers(date, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, entry_mode, voucher_number,payer_type_id) 
	SELECT date, 'P', 'R', id, late_interest, '$borrower_id', account_number, payment_type_id, '$ledger_id', (SELECT id FROM ledgers WHERE name = 'LateInterest'), '0', 'M', '$voucher_number',payer_type_id FROM repayments WHERE late_interest != 0 AND repayments.id = '$repayment_id';";
	if(!$db->query($sql)) 
		die($sql." - ".$db->error_message()); //return false;


	#Increment voucher number of the book
	$db->query("UPDATE books SET MaxNo = MaxNo+1 WHERE id = (SELECT book_id FROM repayments WHERE id = '$repayment_id')");
	#Set voucher number for the repayment
	$db->query("UPDATE repayments SET voucher_number = '$voucher_number' WHERE id = '$repayment_id')");
	
	return true;
}

function create_disbursement_vouchers($id)
{
	$db = load_class('database');

	#Voucher entry for the disbursements
	#If disursement is made from 2 books then 2 vouchers are created and the number of the first voucher is used in the disbursements module. 1st book is used similarly in the disbursements table.
	
	$voucher_number = $db->get_first("SELECT MaxNo FROM books WHERE id = (SELECT book_id FROM disbursements WHERE id = '$id')")+1;
	//fetching basic details separately instead of using subqueries aftwareds because something fails subqueries in GLF due to table locks.
	$borrower_id = $db->get_first("SELECT borrower_id FROM applications LEFT JOIN disbursements ON disbursements.application_id = applications.id WHERE disbursements.id = '$id'");
	$surety_id = $db->get_first("SELECT new_surety_id FROM applications LEFT JOIN disbursements ON disbursements.application_id = applications.id WHERE disbursements.id = '$id'");
	$borrower_ledger_id = $db->get_first("SELECT ledger_id FROM borrowers WHERE id = '$borrower_id'");
	$book_id = $db->get_first("SELECT book_id FROM disbursements WHERE id = '$id'");
	$book_id1 = $db->get_first("SELECT book_id1 FROM disbursements WHERE id = '$id'");
	
	#First voucher entry
	$sql = 
	"INSERT INTO vouchers(date, voucher_number, transaction_type, transaction_number, pay_type, reference_number, amount, borrower_id, surety_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id) 
	
	SELECT date, '$voucher_number', 'P', transaction_number, 'D', id, book_amount, '$borrower_id', '$surety_id', account_number, payment_type_id, '$borrower_ledger_id', (SELECT id FROM ledgers WHERE book_id = disbursements.book_id), book_id 

	FROM disbursements where disbursements.id = '$id'";

	if($db->query($sql))
	{
		if($db->update_record("disbursements", array('voucher_number' => $voucher_number), "id = '$id'"))
		{
			$sql = "UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id'";
			if(!$db->query($sql))
				die("Failed to update Max Number of Books after 1st voucher entry - ".$db->error_message());
			
			#Second voucher entry
			if($db->get_first("SELECT book_id1 FROM disbursements WHERE id = '$id'"))
			{
				$voucher_number1 = $db->get_first("SELECT MaxNo FROM books WHERE id =(SELECT book_id1 FROM disbursements WHERE id = '$id')")+1;
				
				#Second voucher entry
				$sql = 
				"INSERT INTO vouchers(date, voucher_number, transaction_type, transaction_number, pay_type, reference_number, amount, borrower_id, surety_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id) 
				
				SELECT 
					date, '$voucher_number1', 'P', transaction_number1, 'D', id, book_amount1, '$borrower_id', '$surety_id', account_number, payment_type_id1, '$borrower_ledger_id', (SELECT id FROM ledgers WHERE book_id = disbursements.book_id1), book_id1 

				FROM disbursements where disbursements.id = '$id'";

				if($db->query($sql))
				{
					if($db->update_record("disbursements", array('voucher_number1' => $voucher_number1), "id = '$id'"))
					{
						$sql = "UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id1'";
						if(!$db->query($sql))
							die("Failed to update Max Number of Second Book after 1st voucher entry");
					}
					else
						die("Failed to assign 2nd voucher entry to its disbursement - ".$db->error_message());
				}
				else
					die("Failed to make 2nd voucher entry $sql - ".$db->error_message());
			}
		}
		else
			die("Failed to assign 1st voucher entry to its disbursement");
	}
	else
		die("Failed to make 1st voucher entry - ".$db->error_message());

	return true;
}

function create_deposit_vouchers($repayment_id)
{
	$db = load_class('database');
	
	$voucher_number = $db->get_first("SELECT MaxNo FROM books WHERE id = (SELECT book_id FROM repayments WHERE id = '$repayment_id')")+1;
	//fetching basic details separately instead of using subqueries aftwareds because something fails subqueries in GLF due to table locks.
	$borrower_id = $db->get_first("SELECT borrowers.id FROM applications LEFT JOIN borrowers ON applications.borrower_id = borrowers.id LEFT JOIN repayments ON repayments.application_id = applications.id WHERE repayments.id = '$repayment_id' ");
	$ledger_id = $db->get_first("SELECT borrowers.ledger_id FROM applications LEFT JOIN borrowers ON applications.borrower_id = borrowers.id LEFT JOIN repayments ON repayments.application_id = applications.id WHERE repayments.id = '$repayment_id' ");
	$book_ledger_id = $db->get_first("SELECT id FROM ledgers WHERE book_id = (SELECT book_id FROM repayments where repayments.id = '$repayment_id')");
	$book_id = $db->get_first("SELECT book_id FROM repayments WHERE id = '$id'");

	$sql = "
	INSERT INTO vouchers(date, voucher_number, transaction_type, pay_type, reference_number, amount, borrower_id, account_number, payment_type_id, ledger_id, book_ledger_id, book_id, payer_type_id) 
	SELECT date, '$voucher_number', 'R', 'R', id, amount, '$borrower_id',  account_number, payment_type_id, '$ledger_id', '$book_ledger_id', book_id ,payer_type_id
	FROM repayments WHERE repayments.id = '$repayment_id';";

	if($db->query($sql))
	{

		#Increment voucher number of the book
		$db->query("UPDATE books SET MaxNo = MaxNo+1 WHERE id = (SELECT book_id FROM repayments WHERE id = '$repayment_id')");
		#Set voucher number for the repayment
		$db->query("UPDATE repayments SET voucher_number = '$voucher_number' WHERE id = '$repayment_id')");

	}
	else
		die("Failed to make 1st voucher entry - ".$db->error_message());

	return true;
}