<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	voucher Module
	
*/
class voucher extends form
{
	function __construct()
	{
		parent::form('vouchers');
		
		$view_fields = array( 
							'date' => array('class' => 'auto', 'type' => 'date'), 
							'transaction_type' => array('class' => 'auto', 'distinction' => 'true', 'label' => 'Type'),
							'pay_type' => array('class' => 'auto', 'distinction' => 'true', 'label' => 'Pay Type'),  
							//'entry_id' => array('class' => 'auto', 'label' => 'Entry'), 
							//'voucher_number' => array('class' => 'auto', 'label' => 'Voucher'), 
							'ledger', 
							'book_ledger_id' => array('label' => 'Account', 'class' => 'auto'),
							'narration', 
							'payment_type' => array('distinction' => 'true', 'class' => 'auto'), 
							//'account_type' => array('distinction' => 'true', 'class' => 'auto'), 
							//'amount' => array('class' => 'auto', 'type'=>'currency'), 
							'debit' => array('class' => 'auto', 'type'=>'currency'), 
							'credit' => array('class' => 'auto', 'type'=>'currency'), 
							'balance' => array('class' => 'auto', 'type'=>'currency'), 
							);
		$this->set_view_fields($view_fields);
		
		$view_fields_a = array( 
							'entry_mode', 
							'ledger_alias', 
							);
		$this->set_view_fields_a($view_fields_a);
		
		$this->view_code = array(
								'select' => array(
												'v.*',
												'ledger' => 'l.name', 
												'book_ledger_id' => 'l1.name', 
												'payment_type' => 'pt.name', 
												'account_type' => 'lt.name', 
												'transaction_type' => "CASE transaction_type WHEN 'P' THEN 'Payment' WHEN 'R' THEN 'Receipt' END", 
												'pay_type' => "CASE pay_type WHEN 'D' THEN 'Disbursement' WHEN 'O' THEN 'Other' WHEN 'R' THEN 'Repayment' END", 
												'debit' => "IF(round(IF(transaction_type='P', amount, '') - IF(transaction_type='R', amount, ''), 2) > 0, round(IF(transaction_type='P', amount, '') - IF(transaction_type='R', amount, ''), 2), '')", 
												'credit' => "IF(round(IF(transaction_type='P', amount, '') - IF(transaction_type='R', amount, ''), 2) < 0, round(IF(transaction_type='R', amount, '') - IF(transaction_type='P', amount, ''), 2), '')", 
												'ledger_alias' => "IF((SELECT id FROM borrowers WHERE ledger_id = l.id) != '', 'Trade Debtors', l.name)", 
												'balance' => "IF(round(IF(transaction_type='P', amount, '') - IF(transaction_type='R', amount, ''), 2) > 0, round(IF(transaction_type='P', amount, '') - IF(transaction_type='R', amount, ''), 2), '') - IF(round(IF(transaction_type='P', amount, '') - IF(transaction_type='R', amount, ''), 2) < 0, round(IF(transaction_type='R', amount, '') - IF(transaction_type='P', amount, ''), 2), '')",
												) ,
									
								'from' => "vouchers v ",
								'master' => 'v', 
								'join' => array(
										'ledgers l ON v.ledger_id=l.id', 
										'ledgers l1 ON v.book_ledger_id=l1.id', 
										'ledger_types lt ON l1.ledger_type_id=lt.id', 
										'payment_types pt ON v.payment_type_id=pt.id'
									), 
								'where' => array("v.cheque_dishonour != '1' and v.deleted = 0"), 
								);
	}
	/*
	function trade_debtors($opening_date, $closing_date)
	{
		$opening_date = iso_date($opening_date, get_option('date_input_format', '%d-%m-%Y'));
		$closing_date = iso_date($closing_date, get_option('date_input_format', '%d-%m-%Y'));
		
		$sql = "SELECT b.id, b.name, (SELECT SUM(d.amount) FROM applications ap LEFT JOIN disbursements d ON ap.id = d.application_id WHERE ap.borrower_id = b.id AND d.date BETWEEN '$opening_date' AND '$closing_date') - (SELECT SUM(principal) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE ap.borrower_id = b.id AND r.date BETWEEN '$opening_date' AND '$closing_date') as os_principal
		FROM borrowers b
		HAVING os_principal > 0
		";
		
		$sql = "
		SELECT b.name, d.date, d.amount, d.amount - (SELECT SUM(r.principal) FROM repayments r WHERE application_id = ap.id AND r.date BETWEEN '$opening_date' AND '$closing_date') as due
		FROM borrowers b
		LEFT JOIN applications ap ON b.id = ap.borrower_id 
		LEFT JOIN disbursements d ON ap.id = d.application_id 
		WHERE d.date BETWEEN '$opening_date' AND '$closing_date'
		HAVING due > 0
		";
		
		die($sql);
	}
	*/
}
//End
