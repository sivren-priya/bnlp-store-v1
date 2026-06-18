<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	Reports Custom Controller
	
*/
class diagnose extends Controller
{
	function __construct()
	{
		parent::Controller();

		load_helper("loan");

		if(!G('disable_quarter_clause'))
			$quarter_clause = " AND d.date >= '2014-01-01'";
		
		$quarter_clause = " ";

		if(P('starting_date'))
		{
			$starting_date = iso_date(P('starting_date') , get_option('date_input_format' , '%d-%m-%Y'));
			set_option("diagnostics_starting_date", $starting_date);
		}
		
		$starting_date = get_option("diagnostics_starting_date");

		$opening_date = G('opening_date') ? G('opening_date') : $starting_date ? $starting_date : '0000-00-00';
		$closing_date = G('closing_date') ? G('closing_date') : '9999-12-31';
		$date_check = " AND date BETWEEN '$opening_date' AND '$closing_date' ";
		$adate_check = " AND a.date BETWEEN '$opening_date' AND '$closing_date' ";
		$ddate_check = " AND d.date BETWEEN '$opening_date' AND '$closing_date' ";
		$rdate_check = " AND r.date BETWEEN '$opening_date' AND '$closing_date' ";
		$vdate_check = " AND v.date BETWEEN '$opening_date' AND '$closing_date' ";
		$psdate_check = " AND ps.date BETWEEN '$opening_date' AND '$closing_date' ";

		$company_sqls['disbursements_with_blank_accounts'] = array(
			'data_query' => "select d.date, d.amount from disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.account_number = '' AND ap.deleted = 0;", 
			'critical' => true, 
		);
		$company_sqls['loan_amount_more_than_ps_principal'] = array(
			'data_query' => "select d.date, d.account_number, d.amount as loan_amount, (SELECT SUM(principal) FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0) as ps_principal FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE (SELECT SUM(principal) FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0) < d.amount AND ap.deleted = 0", 
			'critical' => true, 
		);
		$mls_sqls['books_without_cash_or_bank_type'] = array(
			'data_query' => "select * from books where type = '' and name NOT IN('Bad Debt Book', 'Goodwill Book') AND Bank='1';", 
			'critical' => true, 
			'affects' => 'MLS CP will mismatch', 
			'explain' => "You have <a href='".site_url("book/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=name&operators%5B%5D=NOT+IN&terms%5B%5D=Bad+Debt+Book%2CGoodwill+Book%2CContra+Account&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=type&operators%5B%5D=%3D&terms%5B%5D=&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=Bank&operators%5B%5D=%3D&terms%5B%5D=Yes&submit=Search")."'>some books</a> where the type is not defined. Edit them and decide their types - cash or bank. Else their figures won't appear in many reports such as MLS. Type is NOT required for Bad Debt/Goodwill/Contra Books. DO NOT touch them", 
		);

		$sqls['books_without_ledger'] = array(
			'data_query' => "select b.id, b.name from books b left join ledgers l ON b.id = l.book_id where l.id IS NULL;", 
			'critical' => true, 
		);
		
		$company_sqls['zero_interest_rate_with_positive_eir'] = array(
			'data_query' => "select d.date, d.account_number, d.amount, d.eir, d.interest_rate, d.installment_count, (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0) as ps_count, (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND skip='1' AND deleted = 0) as skip_ps_count, (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND skip='2' AND deleted = 0) as consolidated_ps_count, (SELECT name FROM time_frequencies WHERE id = d.payment_frequency_id) as payfreq, (SELECT name FROM time_frequencies WHERE id = d.interest_frequency_id) as intfreq from disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.interest_rate = 0 AND d.eir > 0 AND d.date >= '2012-06-01' $ddate_check $quarter_clause AND ap.deleted = 0", 
			'critical' => true, 
		);
		$company_sqls['zero_eir_with_positive_interest_rate'] = array(
			'data_query' => "select d.date, d.account_number, d.amount, d.eir, d.interest_rate, d.installment_count, (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0) as ps_count, (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND skip='1' AND deleted = 0) as skip_ps_count, (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND skip='2' AND deleted = 0) as consolidated_ps_count, (SELECT name FROM time_frequencies WHERE id = d.payment_frequency_id) as payfreq, (SELECT name FROM time_frequencies WHERE id = d.interest_frequency_id) as intfreq from disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.interest_rate > 0 AND d.eir = 0 AND d.date >= '2012-06-01' AND d.date <= '2015-09-30' $ddate_check $quarter_clause AND ap.deleted = 0", 
			'critical' => true, 
		);
		$sqls['orphan_corporate_borrowers'] = array(
			'data_query' => "select bc.id, bc.company_name, bc.uid, bc.incorporation_number, bc.borrower_id FROM borrowers_corporate bc LEFT JOIN borrowers b ON bc.borrower_id = b.id where b.id IS NULL", 
			//'critical' => true, 
		);
		$sqls['multiple_corporate_borrower'] = array(
			'data_query' => "select bc.company_name, b.name from borrowers_corporate bc LEFT JOIN borrowers b ON bc.borrower_id = b.id WHERE (SELECT COUNT(*) FROM borrowers_corporate WHERE id != bc.id and borrower_id = bc.borrower_id) > 0", 
			'affects' => "Application view will show multiple loan entries for the borrowers affected"
			//'critical' => true, 
		);
		$sqls['orphan_followups'] = array(
			'data_query' => "select c.* from calls c left join disbursements d on c.disbursement_id = d.id left join applications ap on d.application_id = ap.id where d.id is null AND ap.deleted = 0 AND c.deleted = 0", 
			//'critical' => true, 
		);
		$sqls['myisam_tables'] = array(
			'data_query' => "SELECT table_name FROM information_schema.tables WHERE table_schema = '".DB_NAME."' AND ENGINE = 'myisam';", 
		);
		// $company_sqls['suspicious_eir_values'] = array(
		// 	'data_query' => "select d.id, d.date, d.account_number, d.eir from disbursements d LEFT JOIN applications ap ON ap.id = d.application_id where ((d.eir%0.0000009 = 0 AND round(d.eir)%100=0) OR (d.eir%100 = 0)) AND d.eir >= 1000 AND (d.eir-floor(d.eir) = .99 OR d.eir-floor(d.eir) = 0) $ddate_check AND ap.deleted = 0;", 
		// 	'critical' => true, 
		// 	'affects' => "Eirs like 99999999.99 or 100000.00 are wrong. Please check.", 
		// );
		$mls_sqls['disbursements_from_bad_debt_book'] = array(
			'data_query' => "select d.date, d.account_number from disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.book_id = (SELECT id FROM books WHERE name = 'Bad Debt Book') $ddate_check AND ap.deleted = 0;", 
			'critical' => true, 
			'affects' => "Bad Debt Book Report. Could affect Cash Positions in MLS."
		);
		$company_sqls['loans_with_ps_before_first_pay_date'] = array(
			'data_query' => "select d.account_number, d.first_payment_date, (SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date ASC LIMIT 1) as first_ps_date, CASE d.status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END as status FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE first_payment_date > (SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date ASC LIMIT 1) AND d.status = '0' $ddate_check AND ap.deleted = 0", 
			'critical' => true, 
			'affects' => "Loans might not appear in CMR"
		);
		$company_sqls['applications_with_blank_accounts'] = array(
			'data_query' => "select date, amount from applications WHERE account_number = '' $date_check AND deleted = 0;", 
			'critical' => true, 
		);
		
		// $mls_sqls['borrower_income_conflict(MLS)'] = array(
		// 	'data_query' => "select d.date, d.account_number, d.amount, b.uid, b.name, d.borrower_annual_income, d.interest_rate, tf.name as interest_term, d.eir FROM disbursements d left join applications ap on d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id LEFT JOIN time_frequencies tf ON d.interest_frequency_id = tf.id WHERE b.country_id IN(1, 2) AND eir > 20 AND d.borrower_annual_income < 30000 AND d.date >= '2012-06-01' AND b.borrower_type_id != '2' $ddate_check AND ap.deleted = 0 ORDER BY d.date;", 
		// 	'critical' => true, 
		// 	'affects' => 'MLS', 
		// );

		$mls_sqls['goodwill_expense_payment_from_real_book'] = array(
			'data_query' => "select date, amount, (SELECT name FROM ledgers WHERE id = book_ledger_id) as book, (SELECT name FROM ledgers WHERE id = ledger_id) as ledger  from vouchers where ledger_id = (SELECT id FROM ledgers WHERE name = 'Goodwill Expense') and book_ledger_id != (SELECT id FROM ledgers WHERE name = 'Goodwill Book') and deleted = 0", 
			'critical' => true, 
			'affects' => 'MLS', 
		);
		$mls_sqls['bad_debt_expense_payment_from_real_book'] = array(
			'data_query' => "select date, amount, (SELECT name FROM ledgers WHERE id = book_ledger_id) as book, (SELECT name FROM ledgers WHERE id = ledger_id) as ledger  from vouchers where ledger_id = (SELECT id FROM ledgers WHERE name = 'Bad Debt Expense') and book_ledger_id != (SELECT id FROM ledgers WHERE name = 'Bad Debt Book') and deleted = 0 $date_check", 
			'critical' => true, 
			'affects' => 'MLS', 
			'explain' => "You have <a href='".site_url("receipt/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=ledger&operators%5B%5D=%3D&terms%5B%5D=Bad+Debt+Expense&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=book_ledger&operators%5B%5D=%21%3D&terms%5B%5D=Bad+Debt+Book&submit=Search")."'>receipts</a> or <a href='".site_url("payment/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=ledger&operators%5B%5D=%3D&terms%5B%5D=Bad+Debt+Expense&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=book_ledger&operators%5B%5D=%21%3D&terms%5B%5D=Bad+Debt+Book&submit=Search")."'>payments</a> to Bad Debt Expense account from a real book instead of the Bad Debt Book. Edit and fix the transactions ASAP."
		);
		
		/*$sqls['borrower_income_conflict(MLS)'] = array(
			'data_query' => "select d.date, d.account_number, d.amount, b.uid, b.name, d.borrower_annual_income, d.interest_rate, tf.name as interest_term, d.eir FROM disbursements d left join applications ap on d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id LEFT JOIN time_frequencies tf ON d.interest_frequency_id = tf.id WHERE b.country_id IN(1, 2) AND eir > 20 AND d.borrower_annual_income < 30000 AND d.date >= '2012-06-01' ORDER BY d.date;", 
		);*/
			
		$company_sqls['repayments_without_book_id'] = array(
			'data_query' => "SELECT id, date, principal, interest, permit_fee, amount, account_number, book_id FROM repayments r WHERE book_id = '0' $rdate_check  AND r.deleted = 0", 
			'critical' => true, 
		);
		$company_sqls['vouchers_from_before_1980'] = array(
			'data_query' => "SELECT id, date, amount, pay_type, transaction_type FROM vouchers v WHERE date < '1980-01-01' and deleted = 0 $vdate_check", 
			'critical' => true, 
		);
		$company_sqls['disbursements_without_book_id'] = array(
			'data_query' => "SELECT d.id, d.date, d.amount, d.account_number, d.book_id FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE book_id = '0' $ddate_check AND ap.deleted = 0", 
			'critical' => true, 
		);
		$company_sqls['postal_code_length_issue'] = array(
			'data_query' => "SELECT uid, name, pincode FROM `borrowers` WHERE length(pincode) != 6 AND length(pincode) != 0", 
		);
		$company_sqls['borrowers_without_pincode'] = array(
			'data_query' => "SELECT uid, name FROM `borrowers` WHERE pincode = ''", 
		);
		
		$mls_sqls['repayment_amount_breakdown_failure'] = array(
			'data_query' => "SELECT id, receipt_number, date, account_number, principal, interest, late_fee, late_interest, legal_fee as legal, contract_variation_fee as contract_variation, cheque_dishonoured_fee as cheque_dishonoured, termination_fee as termination, acceptance_fee as acceptance, renewal_fee as renewal, amount, amount - (principal+interest+late_fee+late_interest+legal_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+acceptance_fee+renewal_fee) as difference FROM repayments r WHERE 1 $rdate_check AND r.deleted = 0 having difference != 0 ORDER BY r.date DESC", 
			'critical' => true, 
			'affects' => 'MLS Cash Positions might be affected', 
		);
		if(get_option("migrated_from") == "dy")
		{
			$mls_sqls['dy_repayment_amount_breakdown_failure'] = array(
				'data_query' => "SELECT id, receipt_number, date, account_number, principal, interest, late_fee, late_interest, legal_fee as legal, contract_variation_fee as contract_variation, cheque_dishonoured_fee as cheque_dishonoured, termination_fee as termination, acceptance_fee as acceptance, renewal_fee as renewal, amount, amount - (principal+interest+late_fee+late_interest+legal_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+acceptance_fee+renewal_fee) as difference, rp.mOtherPermittedFee FROM repayments r LEFT JOIN _rep_payment rp ON r.receipt_number = rp.strReceiptRefNbr WHERE 1 $rdate_check AND r.deleted = 0 having difference != 0 ORDER BY r.date DESC", 
				'critical' => true, 
				'affects' => 'MLS Cash Positions might be affected', 
			);
		}
		$company_sqls['zero_value_repayments'] = array(
			'data_query' => "SELECT id, date, principal, interest, late_fee, late_interest, permit_fee, amount, account_number, book_id FROM repayments r WHERE amount = 0 $rdate_check AND r.deleted = 0", 
			'notes' => "Might want to delete some repayments which have 0 amount. <a target='_blank' href='".site_url("repayment/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=amount&operators%5B%5D=<%3D&terms%5B%5D=0&submit=Search")."'>List</a>", 
			'explain' => "You got some <a href='".site_url("repayment/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=amount&operators%5B%5D=<%3D&terms%5B%5D=0&submit=Search")."'>zero value repayments</a> which are useless, delete them if you can to remove errors which might come up.", 
		);
		$sqls['disbursement_voucher_bank_book_mismatch'] = array(
			'data_query' => "SELECT d.date, d.account_number, d.book_id as dbook1, d.book_id1 as dbook2, v.book_id as vbook FROM vouchers v LEFT JOIN disbursements d ON v.reference_number = d.id AND v.pay_type = 'D' LEFT JOIN applications ap ON ap.id = d.application_id WHERE v.book_id != d.book_id AND v.book_id != d.book_id1 $ddate_check AND ap.deleted = 0 AND v.deleted = 0;", 
			'critical' => true, 
			//this might go wrong for double book disbursements?
			'just_once_tried_fix' => "UPDATE vouchers v LEFT JOIN disbursements d ON v.reference_number = d.id AND v.pay_type = 'D' SET v.book_id = d.book_id WHERE v.book_id != d.book_id AND v.deleted = 0", 
			'fix_continued' => "update vouchers v set v.book_ledger_id = (select id from ledgers where book_id = v.book_id) where pay_type = 'D' and book_ledger_id != (select id from ledgers where book_id = v.book_id) and v.deleted = 0;"
		);
		/* slow
		$sqls['single_book_disbursement_with_multiple_vouchers'] = array(
			'data_query' => "select id, date, account_number from disbursements d where (SELECT count(*) FROM vouchers WHERE reference_number = d.id AND pay_type = 'D') > 1 and d.book_id1 = ''", 
			'critical' => true, 
		);*/
		$sqls['disbursements_without_application'] = array(
			'data_query' => "select d.id, d.date, d.account_number, d.amount from disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE ap.id IS NULL", 
			//'critical' => true, 
		);
		$sqls['application_voucher_borrower_id_mismatch'] = array(
			'data_query' => "SELECT d.date, d.account_number, ap.borrower_id as ap_borrower, (SELECT ledger_id FROM borrowers WHERE id = ap.borrower_id) as ap_blid, v.borrower_id as v_borrower, v.ledger_id as v_blid FROM vouchers v LEFT JOIN disbursements d ON v.reference_number = d.id AND v.pay_type = 'D' LEFT JOIN applications ap ON d.application_id = ap.id WHERE v.borrower_id != ap.borrower_id AND ap.deleted = 0 AND v.deleted = 0;", 
			'autofix' => "UPDATE vouchers v LEFT JOIN disbursements d ON v.reference_number = d.id AND v.pay_type = 'D' LEFT JOIN applications ap ON d.application_id = ap.id SET v.borrower_id = ap.borrower_id, v.ledger_id = (SELECT ledger_id FROM borrowers WHERE id = ap.borrower_id) WHERE v.borrower_id != ap.borrower_id AND v.deleted = 0", 
		);
		
		
		$sqls['vouchers_without_date'] = array(
			'data_query' => "SELECT * FROM vouchers v WHERE date = '0000-00-00' AND v.deleted = 0", 
			'critical' => true, 
			'affects' => 'Trial Balance', 
		);
		
		$mls_sqls['disbursements_without_borrower_annual_income'] = array(
			'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, b.uid, b.name, b.annual_income FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE borrower_annual_income = 0 AND b.borrower_type_id != '2' $ddate_check AND ap.deleted = 0", 
			'critical' => true, 
			'affects' => 'MLS', 
			'notes' => "Edit the loans and set the annual income. <a target='_blank' href='".site_url("application/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=annual_income&operators%5B%5D=<%3D&terms%5B%5D=0&submit=Search")."'>List</a>", 
		);
		
		$mls_sqls['disbursements_book_breakdown_failure'] = array(
			'data_query' => "SELECT d.id, d.account_number, d.amount, d.book_amount, d.book_amount1 FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.amount != d.book_amount+d.book_amount1 $ddate_check AND ap.deleted = 0", 
			'critical' => true, 
			'affects' => 'MLS', 
		);

		$mls_sqls['ps_breakdown_failure'] = array(
			'data_query' => "SELECT * FROM payment_schedule ps WHERE amount != principal+interest+late_fee+late_interest+legal_fee+renewal_fee+contract_variation_fee+cheque_dishonour_fee+termination_fee", 
			'critical' => true, 
			'fix' => "update payment_schedule SET amount = principal+interest+late_fee+late_interest+legal_fee+renewal_fee+contract_variation_fee+cheque_dishonour_fee+termination_fee WHERE amount != principal+interest+late_fee+late_interest+legal_fee+renewal_fee+contract_variation_fee+cheque_dishonour_fee+termination_fee AND late_interest > 0", 
		);
		
		$sqls['payment_schedules_without_date'] = array(
			'data_query' => "SELECT * FROM payment_schedule ps WHERE date = ''", 
			'critical' => true, 
		);
		
		#Applications without loan types - secured/unsecured - will affect ML statement LP disbursement/repayment figures
		$mls_sqls['loan_without_secured_unsecured_type'] = array(
			'data_query' => "SELECT d.date, d.account_number FROM applications ap LEFT JOIN disbursements d ON ap.id = d.application_id WHERE ap.loan_type_id = '' $ddate_check AND ap.deleted = 0", 
			'critical' => true, 
			'affects' => 'MLS', 
		);
		
		$company_sqls['permit_fee_breakdown_failure'] = array(
			'data_query' => "SELECT r.date, r.account_number, permit_fee, legal_fee, acceptance_fee, contract_variation_fee, cheque_dishonoured_fee, termination_fee, renewal_fee, late_fee FROM repayments r WHERE permit_fee != legal_fee+acceptance_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+renewal_fee+late_fee $rdate_check AND r.deleted = 0", 
		);
		
		$sqls['permit_fee_voucher_mismatch'] = array(
			'data_query' => "SELECT r.id, r.receipt_number, r.date, r.account_number, permit_fee, v.amount as voucher_amount FROM repayments r LEFT JOIN vouchers v ON v.reference_number = r.id WHERE pay_type = 'R' AND (ledger_id = (SELECT id FROM ledgers WHERE name = 'PermitFees') OR book_ledger_id = (SELECT id FROM ledgers WHERE name = 'PermitFees')) AND r.permit_fee != v.amount $rdate_check AND r.deleted = 0 AND v.deleted = 0",  
			'critical' => true, 
		);

		$sqls['loans_without_acceptance_fee_repayments'] = array(
			'data_query' => "select d.date, d.account_number, d.acceptance_fee_percent, d.acceptance_fee from disbursements d LEFT JOIN applications ap ON ap.id = d.application_id where d.acceptance_fee > 0 AND (select COUNT(id) from repayments where disbursement_id = d.id and acceptance_fee > 0 AND deleted = 0) = 0 AND ap.deleted = 0",  
			'critical' => true, 
		);
		
		$sqls['late_interest_voucher_issue'] = array(
			'data_query' => "SELECT r.date, r.account_number, r.late_interest as rlate_interest, (SELECT SUM(amount)/2 FROM vouchers WHERE reference_number = r.id AND entry_mode = 'M' AND (ledger_id = (SELECT id FROM ledgers WHERE name = 'LateInterest') OR book_ledger_id = (SELECT id FROM ledgers WHERE name = 'LateInterest'))) as vamount FROM repayments r WHERE r.late_interest != 0 AND r.deleted = 0 AND v.deleted = 0 HAVING vamount != rlate_interest OR vamount IS NULL", 
			'critical' => true, 
			'type' => 'slow', 
		);
		// $company_sqls['non_principal_repayments_after_principal_totally_paid_and_loan_closed_probably'] = array(
		// 	'data_query' => "select d.account_number, r.date as repayment_date, (SELECT date FROM repayments r WHERE disbursement_id = d.id AND principal > 0 ORDER BY date DESC LIMIT 1) AS last_repayment_date from repayments r LEFT JOIN disbursements d ON r.disbursement_id = d.id where status != '0' HAVING repayment_date > last_repayment_date", 
		// ); 
		$mls_sqls['disbursements_having_interest_rate_missing_eir_after_june_2012'] = array(
			'data_query' => "select d.id, d.date, d.account_number, d.interest_rate, d.eir, d.installment_count, icm.name as interest_calculation_method FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id where d.eir = '0' and d.date >= '2012-06-01' AND d.date <= '2015-09-30' AND d.interest_rate > 0 $quarter_clause $ddate_check AND ap.deleted = 0", 
			'critical' => true,
			'affects' => 'MLS', 
		); 
		$company_sqls['singapore_borrowers_with_weird_identification_numbers'] = array(
			'data_query' => "SELECT uid, b.name, it.name as identification_type FROM borrowers b LEFT JOIN identification_types it ON b.identification_type_id = it.id where identification_type_id IN('1','2') AND LEFT( uid, 1) != 'S'", 
		);
		$company_sqls['foreign_borrowers_with_weird_identification_numbers'] = array(
			'data_query' => "SELECT uid, b.name, it.name as identification_type FROM borrowers b LEFT JOIN identification_types it ON b.identification_type_id = it.id where identification_type_id NOT IN('1','2', '0', '') AND LEFT( uid, 1) = 'S'", 
			'explain' => "ID no. of foreign borrowers DO NOT start with 'S'. Please check such borrowers you have got and edit them if required from the borrowers module."
		);
		$mls_company_sqls['singapore_nric_with_wrong_nationality'] = array(
			'data_query' => "SELECT uid, b.name, it.name as identification_type, c.name as country FROM borrowers b LEFT JOIN identification_types it ON b.identification_type_id = it.id LEFT JOIN countries c ON b.country_id = c.id WHERE it.name = 'Singapore NRIC No' AND c.name != 'Singapore Citizen'", 
			'critical' => true,
			'affects' => 'MLS will be rejected', 
		);
		/*$company_sqls['disbursements_missing_interest_rate'] = array(
			'data_query' => "select date, account_number, interest_rate, eir FROM disbursements where interest_rate = 0.00", 
			'critical' => true,
			'affects' => 'MLS', 
		);*/ 
		$mls_sqls['disbursements_with_zero_payment_schedule'] = array(
			'data_query' => "select d.date, d.account_number, CASE status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END as status FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id where (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id) = 0 $ddate_check AND ap.deleted = 0", 
			'critical' => true,
			'affects' => "EIR generation will fail. Hence MLS will be affected.", 
		); 
		/*
		// fails for consolidated loans as the code does not change the installment count after a consolidation.
		$company_sqls['installment_count_discrepency'] = array(
			'data_query' => "select date, account_number, installment_count, (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id) as payment_schedules FROM disbursements d where (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0') != installment_count", 
		);*/ 
		
		//Ledger_id for Interest = 128
		/*$sqls['interest_voucher_issue'] = array(
			'data_query' => "SELECT r.id, r.date, r.receipt_number, r.account_number, r.interest as rinterest, (SELECT SUM(amount)/2 FROM vouchers WHERE reference_number = r.id AND entry_mode = 'M' AND (ledger_id = (SELECT id FROM ledgers WHERE name = 'Interest') OR book_ledger_id = (SELECT id FROM ledgers WHERE name = 'Interest'))) as vamount FROM repayments r WHERE r.interest != 0 HAVING vamount != rinterest OR vamount IS NULL", 
			'critical' => true, 
			'fix' => "UPDATE vouchers v SET amount = (SELECT interest FROM repayments WHERE id = v.reference_number) WHERE entry_mode = 'M' AND pay_type = 'R' AND (ledger_id = (SELECT id FROM ledgers WHERE name = 'Interest') OR book_ledger_id = (SELECT id FROM ledgers WHERE name = 'Interest')) AND amount != (SELECT interest FROM repayments WHERE id = v.reference_number);"
		);*/
		
		//permit fee check like above
		//SELECT r.id, r.date, r.account_number, r.receipt_number, r.permit_fee as rpermit_fee, (SELECT SUM(amount)/2 FROM vouchers WHERE reference_number = r.id AND entry_mode = 'M' AND (ledger_id = (SELECT id FROM ledgers WHERE name = 'PermitFees') OR book_ledger_id = (SELECT id FROM ledgers WHERE name = 'PermitFees'))) as vamount FROM repayments r WHERE r.permit_fee != 0 HAVING vamount != rpermit_fee OR vamount IS NULL

		/*$sqls['repayments_voucher_mismatch'] = array(
			'data_query' => "SELECT r.id, r.date, r.account_number, r.receipt_number, r.amount, v.amount FROM repayments r LEFT JOIN vouchers v ON v.reference_number = r.id WHERE (pay_type = 'R' AND transaction_type = 'R' AND entry_mode != 'M' AND v.amount != r.amount) OR v.id IS NULL", 
			'critical' => true, 
		);*/
		
		//modified after GC bad debts reinstate issue.
		//use carefully while deleting vouchers
		$sqls['vouchers_without_repayment'] = array(
			'data_query' => "SELECT v.id, v.date, v.reference_number, v.account_number, v.amount FROM repayments r RIGHT JOIN vouchers v ON v.reference_number = r.id WHERE pay_type = 'R' AND r.id IS NULL AND r.deleted = 0 AND v.deleted = 0 $vdate_check", 
			'critical' => true, 
			'testing_fix' => "delete v.* from repayments r RIGHT JOIN vouchers v ON v.reference_number = r.id WHERE pay_type = 'R' AND r.id IS NULL AND r.deleted = 0", 
		);
		$sqls['vouchers_without_disbursement'] = array(
			'data_query' => "SELECT v.id, v.date, v.reference_number, v.account_number, v.amount FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id RIGHT JOIN vouchers v ON v.reference_number = d.id WHERE pay_type = 'd' AND d.id IS NULL $vdate_check AND ap.deleted = 0 AND v.deleted = 0", 
			'critical' => true, 
		);
		
		//ALTER TABLE  `vouchers` ADD INDEX (  `pay_type` ,  `reference_number` ) ;
		//ALTER TABLE  `vouchers` ADD INDEX (  `transaction_type` ,  `pay_type` ,  `reference_number` ) ;
		$sqls['disbursement_voucher_mismatch'] = array(
			'data_query' => "SELECT d.date, d.account_number, SUM(v.amount) as vamount, d.amount as damount FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id LEFT JOIN vouchers v ON v.reference_number = d.id AND pay_type = 'D' AND transaction_type = 'P' AND ap.deleted = 0 AND v.deleted = 0 GROUP BY d.id HAVING damount != vamount", 
			'critical' => true, 
			'type' => 'slow', 
		);
		
		$company_sqls['disbursements_missing_interest_calculation_method'] = array(
			'data_query' => "SELECT d.date, d.account_number, d.amount FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.interest_calculation_method_id = '' $ddate_check AND ap.deleted = 0", 
			'critical' => true, 
			'fix' => "UPDATE disbursements set interest_calculation_method_id = (SELECT id FROM interest_calculation_methods WHERE name = 'Simple Interest') WHERE interest_calculation_method_id = ''", 
			'fix_label' => "Make it Simple Interest", 
		);
		
		$sqls['vouchers_borrower_ledger_mismatch'] = array(
			'data_query' => "SELECT date, account_number, v.borrower_id, v.ledger_id as vlid, b.ledger_id as blid, pay_type, transaction_type, v.reference_number FROM vouchers v LEFT JOIN borrowers b on b.id = v.borrower_id WHERE b.ledger_id != v.ledger_id and entry_mode != 'M' $vdate_check and v.deleted = 0", 
			'affects' => 'trial balance', 
			'testing_fix' => "UPDATE vouchers v LEFT JOIN borrowers b ON v.borrower_id = b.id SET v.ledger_id = b.ledger_id WHERE b.ledger_id != v.ledger_id AND b.ledger_id != '' AND entry_mode != 'M' AND v.deleted = 0"
		);
		
		#Voucher count discrepency for disbursements from 2 books
		$sqls['double_book_disbursement_voucher_count_discrepency'] = array(
			'data_query' => "SELECT d.account_number, (SELECT COUNT(id) FROM vouchers WHERE pay_type = 'D' AND transaction_type = 'P' AND reference_number = d.id) as voucher_count FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE book_amount1 != 0 $ddate_check AND ap.deleted = 0 HAVING voucher_count != 2;", 
			'critical' => true, 
		);
		
		#Payment Schedule missing application_id
		$sqls['payment_schedule_without_application/disbursement_ID'] = array(
			'data_query' => "SELECT ps.id, d.account_number as d_account_number, ps.disbursement_id, ap.account_number as ap_account_number, ps.application_id FROM payment_schedule ps LEFT JOIN disbursements d ON ps.disbursement_id = d.id LEFT JOIN applications ap ON ps.application_id = ap.id WHERE (ps.application_id = '0' OR ps.disbursement_id = '0') $psdate_check;"
		);
		$sqls['ps_with_loading_date'] = array(
			'data_query' => "select * from payment_schedule where date = 'Loading...'"
		);
		
		#Duplicate ledgers
		$sqls['duplicate_ledgers'] = array(
			'data_query' => "SELECT GROUP_CONCAT(l.id), l.name, COUNT(l.id), GROUP_CONCAT(b.uid) FROM ledgers l LEFT JOIN borrowers b ON l.id = b.ledger_id GROUP BY name HAVING COUNT(l.id) > 1"
		);

		$mls_sqls['reserved_ledgers_being_used_wrongly'] = array(
			'data_query' => "select date, transaction_type, pay_type, l.name as ledger, amount from vouchers v LEFT JOIN ledgers l ON v.ledger_id = l.id WHERE ledger_id IN (SELECT id FROM ledgers WHERE name IN ('interest', 'lateinterest', 'permit fee')) and entry_mode != 'M' and v.deleted = 0", 
			'affects' => 'MLS', 
			'critical' => true, 
			'explain' => "You have non-loan <a href='".site_url("receipt/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=ledger&operators%5B%5D=IN&terms%5B%5D=Interest%2CLateInterest%2CPermitFees&submit=Search")."'>receipt</a> or <a href='".site_url("payment/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=ledger&operators%5B%5D=IN&terms%5B%5D=Interest%2CLateInterest%2CPermitFees&submit=Search")."'>payment</a> entries involving ledgers such as 'Interest', 'Late Interest', 'Permit Fee' which will mess up with your MLS reports and many others. A common reason for this issue is using 'Interest' ledger for recording Bank interest on bank accounts. Please create a new ledger for that purpose and edit the transactions to use the new ledger."
		);
		
		#Ledgers Without Customers
		/*$sqls['ledgers_without_borrowers'] = array(
			'data_query' => "SELECT l.id, l.name FROM ledgers l LEFT JOIN borrowers b ON l.borrower_id = b.id WHERE b.id IS NULL AND l.ledger_type_id = '1'"
		);*/
		
		$company_sqls['same_book_ledger_id_and_ledger_id'] = array(
			'data_query' => "SELECT * FROM vouchers WHERE book_ledger_id = ledger_id $date_check and deleted = 0;", 
			'critical' => true, 
			'affects' => 'trial balance', 
		);

		$company_sqls['book_vs_book_ledger_id_discrepency'] = array(
			'data_query' => "SELECT id, date, book_id, book_ledger_id as current_book_ledger_id, (SELECT id FROM ledgers WHERE book_id = v.book_id) as ledger_id_of_book, (SELECT name FROM books WHERE id = book_id) as book, (SELECT name FROM ledgers WHERE id = book_ledger_id) as book_ledger, amount FROM vouchers v WHERE book_id != '0' AND book_ledger_id != (SELECT id FROM ledgers WHERE book_id = v.book_id) $date_check and v.deleted = 0 LIMIT 1000;", 
			'critical' => true, 
			// 'affects' => 'trial balance', 
		);
		
		$mls_sqls['bad_debt_or_goodwill_book_disbalance'] = array(
			'data_query' => "SELECT b.name, b.opening_balance + (SELECT IFNULL(SUM(amount), 0) FROM vouchers v WHERE book_id = b.id AND transaction_type='R' AND entry_mode != 'M' AND date <= CURDATE() AND date >= (SELECT value FROM options WHERE name = 'opening_date') AND cheque_dishonour != '1' and v.deleted = 0) - (SELECT IFNULL(SUM(amount), 0) FROM vouchers v WHERE book_id = b.id AND transaction_type='P' AND entry_mode != 'M' AND date <= CURDATE() AND date >= (SELECT value FROM options WHERE name = 'opening_date') AND cheque_dishonour != '1' and v.deleted = 0) as balance FROM books b WHERE name IN('Bad Debt Book', 'Goodwill Book') having balance != 0.00", 
			'critical' => true, 
			'affects' => 'MLS', 
		);
		
		#Vouchers with ghost borrowers
		$sqls['vouchers_with_ghost_borrowers'] = array(
			'data_query' => "SELECT v.id, v.amount, v.borrower_id FROM vouchers v LEFT JOIN borrowers b ON v.borrower_id = b.id WHERE b.id IS NULL AND v.borrower_id != '0' $vdate_check and v.deleted = 0;"
		);
		
		#Customers missing ledger_id
		$sqls['borrowers_without_ledger'] = array(
			'data_query' => "SELECT id, name, uid FROM borrowers WHERE ledger_id = '0'", 
			'critical' => true, 
			'affects' => "Form2 will not show Description of Transaction", 
		);
		$sqls['multiple_borrowers_with_same_ledger_id'] = array(
			'data_query' => "SELECT id, name, ledger_id from borrowers GROUP BY ledger_id having count(*) > 1",
			'critical' => true, 
			'affects' => "TB SQL fails because of subquery returning more than 1 row. Can be fixed by resaving the borrowers affected.", 
		);	
		$sqls['same_borrower_and_surety'] = array(
			'data_query' => "select date, account_number, borrower_id, new_surety_id, amount from applications where borrower_id = new_surety_id", 
			'critical' => true, 
			'affects' => "Edit page/Print all docs will show S1 details in B1 and vice-versa", 
		);
		$sqls['borrowers_ledger_name_conflict'] = array(
			'data_query' => "SELECT b.id, b.name as bname, l.name as lname, b.uid FROM borrowers b LEFT JOIN ledgers l ON b.ledger_id = l.id WHERE b.name != l.name", 
			'critical' => true, 
			'autofix' => "update ledgers l set name = (SELECT name FROM borrowers where ledger_id = l.id) where name != (SELECT name FROM borrowers where ledger_id = l.id) and ledger_type_id = '1' and borrower_id != '0'"
		);
		$sqls['borrowers_with_ghost_ledgers'] = array(
			'data_query' => 'select b.id, b.name, b.uid, b.ledger_id, l.name FROM borrowers b LEFT JOIN ledgers l ON b.ledger_id = l.id WHERE l.id IS NULL;', 
			'critical' => true, 
		);
		
		$company_sqls['borrowers_without_dob'] = array(
			'data_query' => "SELECT id, name, uid FROM borrowers b WHERE dob = '0000-00-00' AND borrower_type_id != '2' AND (SELECT COUNT(id) FROM applications WHERE borrower_id = b.id) > 0;", 
			'critical' => true, 
		);
		
		#Ledgers without ledger_type
		$company_sqls['ledgers_without_ledger_type'] = array(
			'data_query' => "SELECT id, name FROM ledgers WHERE ledger_type_id = '0'", 
			'critical' => true, 
		);
		
		#applications with non-existant borrower id
		$sql['applications_with_nonexistant_borrower'] = array(
			'data_query' => "SELECT ap.id, ap.date, ap.account_number FROM applications ap LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE b.id IS NULL;", 
			'critical' => true, 
		);
		
		#applications with non-existant surety id
		$sql['applications_with_nonexistant_surety'] = array(
			'data_query' => "SELECT ap.id, ap.date, ap.account_number FROM applications ap LEFT JOIN borrowers b ON ap.new_surety_id = b.id WHERE b.id IS NULL AND ap.new_surety_id != '0';", 
			'critical' => true, 
		);
		
		#Disbursement vouchers missing account number
		$sqls['disbursement_vouchers_missing_account_number'] = array(
			'data_query' => "SELECT id, date, amount FROM vouchers WHERE pay_type = 'D' AND account_number = '' $date_check and deleted = 0;"
		);
		
		#Repayments without a voucher 
		$sqls['repayments_without_voucher'] = array(
			'data_query' => "SELECT r.id, r.date, r.account_number, v.id FROM repayments r LEFT JOIN vouchers v ON r.account_number = v.account_number WHERE v.id IS NULL $rdate_check AND r.deleted = 0 and v.deleted = 0;", 
			//SELECT r.id, r.date, r.account_number, v.id FROM repayments r LEFT JOIN vouchers v ON r.id = v.reference_number AND v.pay_type = 'R' WHERE v.id IS NULL;
			'critical' => true, 
		);
		
		#Repayments without a voucher 
		$company_sqls['repayments_without_application_id'] = array(
			'data_query' => "SELECT r.id, r.date, r.receipt_number, r.amount, r.account_number FROM repayments r WHERE r.application_id = '0' AND r.deleted = 0;", 
			'critical' => true, 
		);
		
		$sqls['repayments_without_disbursement_id'] = array(
			'data_query' => "SELECT r.id, r.date, r.receipt_number, r.amount, r.account_number FROM repayments r WHERE r.disbursement_id = '0' $rdate_check AND r.deleted = 0;", 
			'critical' => true, 
		);

		#Repayment voucher without a repayment
		//refer to vouchers_without_repayment
		/*$sqls['repayment_voucher_without_repayment'] = array(
			'data_query' => "SELECT v.date, v.amount, r.id as rid, r.account_number as r_account_number, v.account_number as v_account_number, v.id as vid FROM repayments r RIGHT JOIN vouchers v ON r.account_number = v.account_number WHERE r.id IS NULL AND v.pay_type = 'R';", 
			'critical' => true, 
		);*/
		
		$sqls['repayments_vouchers_conflicting_accounts'] = array(
			'data_query' => "SELECT v.date, v.amount, r.account_number as r_account_number, v.account_number as v_account_number, v.id as vid, r.id as rid FROM repayments r RIGHT JOIN vouchers v ON r.id = v.reference_number and v.pay_type = 'R' WHERE r.account_number != v.account_number $rdate_check AND r.deleted = 0 and v.deleted = 0 ORDER BY v.date", 
			'testing_fix_1' => "update repayments r right join vouchers v ON r.id = v.reference_number and v.pay_type = 'R' SET v.account_number = r.account_number WHERE r.account_number != v.account_number"
		);
		$sqls['repayment_vouchers_missing_account_number'] = array(
			'data_query' => "SELECT v.date, v.amount, r.account_number as r_account_number, v.account_number as v_account_number, v.id as vid, r.id as rid FROM repayments r RIGHT JOIN vouchers v ON r.id = v.reference_number and v.pay_type = 'R' WHERE v.account_number = '' AND r.account_number IS NOT NULL $rdate_check AND r.deleted = 0 and v.deleted = 0 ORDER BY v.date", 
			'autofix' => "update repayments r right join vouchers v ON r.id = v.reference_number and v.pay_type = 'R' SET v.account_number = r.account_number WHERE v.account_number = '' AND r.account_number IS NOT NULL"
		);
		
		#fake book transfers - used in max credit
		$sqls['fake_book_transfers'] = array(
			'data_query' => "SELECT * FROM `vouchers` WHERE transaction_type = 'P' AND pay_type = 'O' and entry_mode = 'T' and parent_voucher_id != id and deleted = 0;", 
			'critical' => true, 
		);

		#catching repayments earlier than the loan date.
		$company_sqls['backdated_repayments'] = array(
			'data_query' => "SELECT d.account_number, d.date loan_date, r.id repayment_ID, r.date repayment_date, r.amount repayment_amount FROM repayments r LEFT JOIN disbursements d ON r.disbursement_id = d.id WHERE r.date < d.date $rdate_check AND r.deleted = 0;"
		);

		#Voucher entries pointing to wrong repayments
		//$sqls['wrong_repayment_vouchers'] = "SELECT v.id vid, r.id rid, v.date, reference_number, v.account_number v_account_no, r.account_number as r_account_no, v.amount as vamount, r.amount as ramount FROM vouchers v LEFT JOIN repayments r ON v.reference_number = r.id WHERE v.pay_type = 'R' AND v.account_number != r.account_number;";

		#Catch disbursements with acceptance fee different than the repayment entry.
		$company_sqls['acceptance_fee_discrepency'] = array(
			// 'data_query' => "SELECT d.date loan_date, d.id disbursement_ID, d.account_number, d.acceptance_fee disb_AFee, r.acceptance_fee repay_AFee, r.permit_fee, r.amount FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id LEFT JOIN repayments r ON d.id = r.disbursement_id WHERE r.acceptance_fee > 0 AND d.acceptance_fee != r.acceptance_fee $ddate_check AND ap.deleted = 0;"
			'data_query' => "SELECT d.date as loan_date, d.id disbursement_ID, d.account_number, d.acceptance_fee disb_AFee, r.acceptance_fee repay_AFee, r.permit_fee, r.amount FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id LEFT JOIN repayments r ON d.id = r.disbursement_id AND r.deleted = 0 WHERE r.acceptance_fee > 0 AND d.acceptance_fee != r.acceptance_fee AND ap.deleted = 0;"
		);
		$company_sqls['acceptance_fee_percent_value_discrepency'] = array(
			// 'data_query' => "SELECT d.date, d.id, d.account_number, d.amount, d.acceptance_fee_percent, d.acceptance_fee FROM disbursements d WHERE ROUND(d.acceptance_fee, 2) != ROUND(d.acceptance_fee_percent/100*d.amount, 2) $ddate_check;"
			'data_query' => "SELECT d.date, d.id, d.account_number, d.amount, d.acceptance_fee_percent, d.acceptance_fee FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.acceptance_fee != d.acceptance_fee_percent/100*d.amount $ddate_check AND ap.deleted = 0;"
		);

		#wrong account number mentioned in repayments
		$sqls['wrong_repayment_account_number'] = array(
			'data_query' => "SELECT d.id as disb_ID, r.id as repay_ID, d.account_number disb_account_number, r.account_number repay_account_number, r.date, r.receipt_number, r.amount FROM repayments r LEFT JOIN disbursements d ON r.disbursement_id = d.id WHERE r.account_number != d.account_number $rdate_check AND r.deleted = 0;", 
			'testing_fix_1' => "update repayments r set account_number = (SELECT account_number FROM disbursements where id = r.disbursement_id) WHERE r.account_number != (SELECT account_number FROM disbursements where id = r.disbursement_id)", 
		);

		$sqls['dashlet_duplicacy'] = array(
			'data_query' => "SELECT name, count(id) occurance FROM `vt_dashlets` group by name having count(id) > 1 order by count(id) desc;", 
			'critical' => true, 
		);
		#check UID duplicacy
		$company_sqls['uid_duplicacy'] = array(
			'data_query' => "SELECT name, uid, count(id) occurance FROM `borrowers` group by uid having count(id) > 1 order by count(id) desc;", 
			//'critical' => true, 
		);
		$company_sqls['uid_with_borrower_type_duplicacy'] = array(
			'data_query' => "SELECT name, uid, count(id) occurance FROM `borrowers` group by uid, borrower_type_id having count(id) > 1 order by count(id) desc;", 
			'critical' => true, 
		);
		$company_sqls['corporate_incorporation_number_duplicacy'] = array(
			'data_query' => "SELECT company_name, uid, incorporation_number, count(id) occurance FROM `borrowers_corporate` group by incorporation_number having count(id) > 1 order by count(id) desc;", 
			'critical' => true, 
		);
		$company_sqls['corporate_uid_duplicacy'] = array(
			'data_query' => "SELECT company_name, uid, incorporation_number, count(id) occurance FROM `borrowers_corporate` group by uid having count(id) > 1 order by count(id) desc;", 
			'critical' => true, 
			'affects' => 'corporate reloans will not work', 
		);
		$company_sqls['borrowers_without_borrower_type'] = array(
			'data_query' => "SELECT name, uid FROM `borrowers` WHERE borrower_type_id = ''", 
			'critical' => true, 
			'affects' => 'uid search', 
			'autofix' => "update borrowers set borrower_type_id = '1' where borrower_type_id = ''", 
		);
		$mls_sqls['closed_loans_with_os_principal'] = array(
			'data_query' => "SELECT date, account_number, d.amount - (SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0) as os_principal FROM disbursements d WHERE d.status = '1' and d.amount - (SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0) > 0;", 
			'critical' => true, 
			'mls' => true, 
			'notes' => "Either reopen the loan, or declare it bad debt. A loan cannot be closed with a due. <a target='_blank' href='".site_url("application/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=status&operators%5B%5D=%3D&terms%5B%5D=Closed&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=due&operators%5B%5D=>&terms%5B%5D=0&submit=Search")."'>List</a>", 
		);
		$mls_sqls['bad_debts_with_os_principal'] = array(
			'data_query' => "SELECT date, account_number, d.amount - (SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND deleted = 0) as os_principal FROM disbursements d WHERE d.status = '2' and d.amount - (SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND deleted = 0) > 0;", 
			'critical' => true, 
			'mls' => true, 
		);
		/*
		$company_sqls['active_loans_with_zero_os_principal'] = array(
			'data_query' => "SELECT d.date, d.account_number FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.status = '0' and d.amount = (SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND deleted = 0);", 
			'critical' => true, 
			//'fix' => "update disbursements d set status = '1' WHERE d.status = '0' and d.amount = (SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND deleted = 0);", 
		);
		*/
		$company_sqls['bad_debts_with_wrong_status'] = array(
			'data_query' => "SELECT date, account_number FROM disbursements d WHERE (SELECT COUNT(id) FROM repayments WHERE disbursement_id = d.id AND book_id = (SELECT id FROM books WHERE name = 'Bad Debt Book') AND deleted = 0) > 0 AND d.status != '2' $ddate_check;", 
			'critical' => true, 
		);
		/*
		$company_sqls['active_loans_with_negative_os_principal'] = array(
			'data_query' => "SELECT date, account_number, d.amount - (SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND deleted = 0) as os_principal FROM disbursements d WHERE d.status = '0' and d.amount < (SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND deleted = 0);", 
			'critical' => true, 
			//'fix' => "update disbursements d set status = '1' WHERE d.status = '0' and d.amount < (SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND deleted = 0);", 
		);
		
		$company_sqls['closed_loans_with_negative_os_principal'] = array(
			'data_query' => "SELECT date, account_number, d.amount - (SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND deleted = 0) as os_principal FROM disbursements d WHERE d.status = '1' and d.amount < (SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND deleted = 0);", 
			'critical' => true, 
			//'fix' => "update disbursements d set status = '1' WHERE d.status = '0' and d.amount < (SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND deleted = 0);", 
		);
		*/
		$company_sqls['rest_loans_with_payment_schedule'] = array(
			'data_query' => "SELECT date, account_number FROM disbursements d WHERE interest_calculation_method_id = (SELECT id FROM interest_calculation_methods WHERE name = 'Rest') AND (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0) > 0 $ddate_check", 
			'critical' => true, 
			'fix' => "UPDATE disbursements d set interest_calculation_method_id = (SELECT id FROM interest_calculation_methods WHERE name = 'Rest Schedule') WHERE interest_calculation_method_id = (SELECT id FROM interest_calculation_methods WHERE name = 'Rest') AND (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0) > 0", 
			'fix_label' => "Convert to RS", 
		);
		$company_sqls['incorporation_number_duplicacy'] = array(
			'data_query' => "SELECT company_name, uid, incorporation_number, count(id) occurance FROM `borrowers_corporate` group by incorporation_number having count(id) > 1 order by count(id) desc;", 
			'critical' => true, 
		);
		$company_sqls['bad_debt_loans_with_repayments_after_bad_debt_declaration'] = array(
			'data_query' => "SELECT d.account_number, (SELECT date FROM repayments WHERE disbursement_id = d.id AND book_id = (SELECT id FROM books WHERE name = 'Bad Debt Book') AND deleted = 0 LIMIT 1) as bad_debt_date, (SELECT date FROM repayments WHERE disbursement_id = d.id AND book_id != (SELECT id FROM books WHERE name = 'Bad Debt Book') AND deleted = 0 ORDER BY date DESC LIMIT 1) as last_repayment_date FROM disbursements d WHERE (SELECT COUNT(id) FROM repayments WHERE disbursement_id = d.id AND book_id = (SELECT id FROM books WHERE name = 'Bad Debt Book') AND deleted = 0) > 0 AND (SELECT book_id FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC, id DESC LIMIT 1) != (SELECT id FROM books WHERE name = 'Bad Debt Book');", 
			'critical' => true, 
		);
		$sqls['repayments_vouchers_book_discrepency'] = array(
			'data_query' => "SELECT r.id, r.date, r.account_number, r.receipt_number, r.amount, r.book_id as rbook, v.book_id as vbook, v.book_ledger_id FROM repayments r LEFT JOIN vouchers v ON r.id = v.reference_number AND v.pay_type = 'R' AND entry_mode != 'M' WHERE r.book_id != v.book_id AND r.deleted = 0 and v.deleted = 0", 
			'critical' => true, 
			'untested_fix' => "update repayments r LEFT JOIN vouchers v ON r.id = v.reference_number AND v.pay_type = 'R' AND entry_mode != 'M' SET v.book_id = r.book_id, v.book_ledger_id = (SELECT id FROM ledgers WHERE book_id = r.book_id) WHERE r.book_id != v.book_id and v.deleted = 0", 
		);
		$mls_sqls['borrowers_missing_identification_type'] = array(
			'data_query' => "SELECT name, uid FROM `borrowers` WHERE identification_type_id IN('', '0');", 
			'affects' => "MLS", 
			'fix1' => "update borrowers set identification_type_id = (SELECT id FROM identification_types WHERE name = 'Singapore NRIC No.') WHERE identification_type_id IN ('', '0') AND substr(uid, 1, 1) = 'S'", 
			'fix2' => "update borrowers set identification_type_id = (SELECT id FROM identification_types WHERE name = 'Foreign Identification No.') WHERE identification_type_id IN ('', '0') AND substr(uid, 1, 1) != 'S'", 
		);
		$company_sqls['borrowers_missing_nationality'] = array(
			'data_query' => "SELECT name, uid FROM `borrowers` b WHERE country_id IN('', '0') AND (SELECT COUNT(id) FROM applications WHERE borrower_id = b.id) > 0;", 
		);
		
		$sqls['receipt_number_duplicacy'] = array(
			'data_query' => "SELECT date, receipt_number, account_number, principal, interest, amount, count(id) occurance FROM `repayments` WHERE deleted = 0 group by receipt_number having count(id) > 1 order by count(id) desc;", 
			//'critical' => true, 
		);
		$sqls['disbursement_account_number_duplicacy'] = array(
			'data_query' => "SELECT date, account_number, amount, count(id) occurance FROM `disbursements` group by account_number having count(id) > 1 order by count(id) desc;", 
			'critical' => true, 
		);
		$sqls['disbursement_application_account_number_mismatch'] = array(
			'data_query' => "SELECT ap.id as application_id, d.id as disbursement_id, ap.account_number as application_acount, d.account_number as disb_account FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE ap.account_number != d.account_number $ddate_check", 
			'critical' => true, 
			'affects' => "MLCB submissions will fail", 
		);
		$sqls['application_account_number_duplicacy'] = array(
			'data_query' => "SELECT date, account_number, amount, count(id) occurance FROM `applications` group by account_number having count(id) > 1 order by count(id) desc;", 
			//'type' => 'slow', 
		);

		$sqls['agent_without_user_id'] = array(
			'data_query' => "SELECT name FROM `agents` where vt_user_id = '0'", 
			'critical' => true, 
		);

		// $sqls['agent_user_without_agent_entry'] = array(
		// 	'data_query' => "SELECT username FROM vt_users vu LEFT JOIN vt_user_roles vur ON vu.id = vur.id LEFT JOIN vt_roles vr ON vr.id = vur.role_id LEFT JOIN agents ag ON ag.vt_user_id = vu.id WHERE vr.name = 'Agent' AND ag.id IS NULL", 
		// 	'critical' => true, 
		// );

		#Check that there are no undisbursed or duplicate or over/under-disbursed account numbers
		$sqls['underdisbursed_loans'] = array(
			'data_query' => "SELECT ap.date, ap.account_number, ap.amount as AP_amount, d.amount as d_amount FROM applications ap left join disbursements d ON d.application_id = ap.id WHERE (ap.amount != d.amount || d.amount IS NULL) $ddate_check AND ap.deleted = 0;"
		);

		#Check whether all os principals are right or not in repayments
		$sqls['wrong_repayment_outstanding_principal'] = array(
			'data_query' => "SELECT id, date, disbursement_id, account_number, receipt_number, principal, amount, (SELECT amount FROM disbursements d WHERE id = r.disbursement_id) as loan_amount, (SELECT amount FROM disbursements d WHERE id = r.disbursement_id) - (SELECT SUM(principal) FROM repayments WHERE date <= r.date AND disbursement_id = r.disbursement_id AND deleted = 0 ORDER BY id) as actual_outstanding_principal, outstanding_principal as existing_outstanding_principal FROM repayments r WHERE 1 $rdate_check AND r.deleted = 0 HAVING actual_outstanding_principal != existing_outstanding_principal ORDER BY disbursement_id DESC;", 
			'critical' => true, 
			'affects' => 'Form 3, receipts could show wrong full and final settlement', 
			'autofix' => "update repayments r left join (SELECT r1.id as pk, d.amount - SUM(r2.principal) as amount FROM disbursements d LEFT JOIN repayments as r1 ON d.id = r1.disbursement_id LEFT JOIN repayments as r2 ON r1.disbursement_id = r2.disbursement_id WHERE r2.date <= r1.date AND r2.deleted = 0 AND r1.deleted = 0 GROUP BY r1.id ORDER BY r1.id) as tx on r.id = tx.pk set r.outstanding_principal = tx.amount WHERE tx.amount != r.outstanding_principal AND r.deleted = 0;"
		);
		
		$sqls['orphan_repayment_vouchers'] = array(
			'data_query' => "select v.date, v.reference_number, v.amount, v.account_number from vouchers v LEFT JOIN repayments r ON v.reference_number = r.id AND r.deleted = 0 WHERE v.pay_type = 'R' AND v.deleted = 0 AND r.id IS NULL AND v.date >= '2016-04-01';", 
			'critical' => true, 
			'affects' => 'MLS diagnostics will appear.', 
			'fix' => "update vouchers v LEFT JOIN repayments r ON v.reference_number = r.id AND r.deleted = 0 SET v.deleted = '1' WHERE v.pay_type = 'R' AND v.deleted = 0 AND r.id IS NULL AND v.date >= '2016-04-01';"
		);

		#disbursements and voucher account number format issue
		//$sqls['disbursements_and_voucher_account_number_format_issue'] = "SELECT d.id did, d.date, d.account_number as dac, d.amount as damount, v.id, v.account_number as vac, v.amount as vamount, d.voucher_number as dno, v.voucher_number as vno FROM disbursements d LEFT JOIN vouchers v ON d.account_number = v.account_number AND v.pay_type = 'D' AND d.voucher_number != '' AND v.voucher_number != '' WHERE v.voucher_number != d.voucher_number;";
		
		#disbursements and voucher account number format issue 2nd way
		$sqls['disbursements_and_voucher_account_number_format_issue_2'] = array(
			'data_query' => "SELECT d.id did, d.date, d.account_number as dac, d.amount as damount, v.id, v.account_number as vac, v.amount as vamount FROM disbursements d LEFT JOIN vouchers v ON d.id = v.reference_number AND v.pay_type = 'D' WHERE v.account_number != d.account_number $ddate_check and v.deleted = 0;"
		);
		
		#Check disbursements without a voucher
		$sqls['disbursements_without_a_voucher'] = array(
			'data_query' => "SELECT d.date, d.account_number, v.id FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id LEFT JOIN vouchers v ON d.account_number = v.account_number WHERE v.id IS NULL $ddate_check AND ap.deleted = 0 ORDER BY v.date DESC;", 
			'critical' => true, 
		);

		// $sqls['account_transfers_wrong_parent_link'] = array(
		// 	'data_query' => "SELECT * FROM  vouchers v WHERE parent_voucher_id != ( SELECT id FROM ( SELECT * FROM vouchers ) as tmp WHERE entry_id = v.parent_voucher_id) AND entry_mode = 'A'"
		// 	'critical' => true, 
		// 	'notes' => "Entries will not appear in the Account Transfers Module", 
		// );
		// $sqls['book_transfers_wrong_parent_link'] = array(
		// 	'data_query' => "SELECT * FROM  vouchers v WHERE parent_voucher_id != ( SELECT id FROM ( SELECT * FROM vouchers ) as tmp WHERE entry_id = v.parent_voucher_id) AND entry_mode = 'T'"
		// 	'critical' => true, 
		// 	'notes' => "Entries will not appear in the Book Transfers Module", 
		// );
		
		/*$company_sqls['borrowers_with_zero_income'] = array(
			'data_query' => "SELECT uid, name, (SELECT COUNT(id) FROM applications WHERE borrower_id = b.id) as loan_count FROM borrowers b WHERE annual_income = '0'", 
			'critical' => true, 
			'notes' => "Edit the loans and set the annual income. <a target='_blank' href='".site_url("borrower/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=annual_income&operators%5B%5D=<%3D&terms%5B%5D=0&submit=Search")."'>List</a>", 
		);*/
		
		/*$company_sqls['skip_discrepencies'] = array(
			'data_query' => "SELECT d.account_number, (SELECT COUNT(id) FROM repayments WHERE remarks LIKE '%due date adjustment%' AND disbursement_id = d.id) as due_date_adjustment_repayments, (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1') as skip_count FROM disbursements d HAVING due_date_adjustment_repayments != skip_count", 
			'critical' => true, 
		);*/
		
		$sqls['zero_value_vouchers'] = array(
			'data_query' => "SELECT id, date, pay_type, transaction_type, reference_number, account_number from vouchers where amount = 0 $date_check and deleted = 0;", 
			'critical' => true, 
			'testing_fix_tried_once_to_delete_repayment_vouchers' => "delete from vouchers where pay_type = 'R' and amount = '0' limit -1", 
		);
		
		$sqls['zero_interest_vouchers'] = array(
			'data_query' => "SELECT v.date, v.account_number, v.reference_number, v.pay_type, v.transaction_type, v.amount as voucher_amount, r.amount as ramount, r.interest as rinterest FROM vouchers v LEFT JOIN repayments r ON v.reference_number = r.id AND r.deleted = 0 WHERE (ledger_id = (SELECT id FROM ledgers WHERE name = 'Interest') OR book_ledger_id = (SELECT id FROM ledgers WHERE name = 'Interest')) AND v.amount = 0 $vdate_check and v.deleted = 0 ORDER BY v.reference_number;", 
			'critical' => true, 
		);
		
		$sqls['zero_value_disbursement_vouchers'] = array(
			'data_query' => "SELECT v.date, v.account_number, v.reference_number, v.pay_type, v.transaction_type, v.amount as vamouunt, d.amount as damount FROM vouchers v LEFT JOIN disbursements d ON v.reference_number = d.id LEFT JOIN applications ap ON ap.id = d.application_id WHERE pay_type = 'D' AND v.amount = 0 $ddate_check AND ap.deleted = 0 AND v.deleted = 0", 
			'critical' => true, 
		);
		
		$sqls['disbursement_vouchers_with_ghost_ledgers'] = array(
			'data_query' => "select v.date, v.account_number, v.borrower_id, ap.borrower_id as apbid from vouchers v LEFT JOIN disbursements d on v.reference_number = d.id LEFT JOIN applications ap ON ap.id = d.application_id where pay_type = 'D' and ledger_id = '0' $vdate_check AND ap.deleted = 0 AND v.deleted = 0", 
			'critical' => true, 
			'fix' => "update vouchers v set ledger_id = (SELECT id FROM ledgers WHERE borrower_id = v.borrower_id) WHERE pay_type = 'D' and ledger_id = '0'", 
			'affects' => 'Trial Balance', 
		);
		
		$company_sqls['multiple_bad_debt_repayment_entries'] = array(
			'data_query' => "select d.account_number, (SELECT COUNT(id) FROM repayments WHERE book_id = (SELECT id FROM books WHERE name = 'Bad Debt Book') AND disbursement_id = d.id AND deleted = 0) as bad_debt_repayment_count FROM disbursements d HAVING bad_debt_repayment_count > 1", 
			'critical' => true, 
		);
		
		$company_sqls['loans_with_first_pay_date_same_as_loan_date_after_june_2012'] = array(
			'data_query' => "select d.date, d.first_payment_date, (SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as first_ps_date, d.account_number FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id where d.date = d.first_payment_date AND d.date >= '2012-06-01' $ddate_check AND ap.deleted = 0", 
		);
		$company_sqls['loans_without_payment_frequency'] = array(
			'data_query' => "SELECT * FROM `disbursements` WHERE payment_frequency_id = ''", 
			'affects' => 'First pay date -> PS -> EIR/CMR will get messed up', 
		);
		$company_sqls['loans_purpose_missing'] = array(
			'data_query' => "SELECT d.date, d.account_number, d.amount FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE loan_purpose_id = '0' AND ap.deleted = 0", 
			//'affects' => 'Loans will not appear in regulatory excel', 
			'critical' => true, 
		);
		$company_sqls['loans_without_first_pay_date'] = array(
			'data_query' => "select d.date, (SELECT name FROM time_frequencies tf WHERE id = d.payment_frequency_id) as pay_freq, d.first_payment_date, d.account_number FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id where d.first_payment_date = '0000-00-00' AND ap.deleted = 0", 
			'affects' => 'Payment Schedule will have empty dates, EIR generation could mess up. CMR would mess up.', 
		);
		
		// $company_sqls['rest_loans_with_installment_count_value'] = array(
		// 	'data_query' => "select date, account_number, installment_count, CASE status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END as status, (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0) as ps_count FROM disbursements d where interest_calculation_method_id = (SELECT id FROM interest_calculation_methods where name = 'rest') and installment_count > 0 $ddate_check", 
		// 	'affects' => 'Payment Due Report', 
		// );

		// $company_sqls['rest_schedule_loans_without_installments'] = array(
		// 	'data_query' => "select date, account_number, installment_count FROM disbursements d where interest_calculation_method_id = (SELECT id FROM interest_calculation_methods where name = 'Rest Schedule') and (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0) <= 0 $ddate_check", 
		// 	'affects' => 'Payment Due Report', 
		// );
		
		$sqls['adjustment_vouchers_using_borrower_id_instead_of_borrower_ledger_id'] = array(
			'data_query' => "SELECT v.date, v.reference_number, v.account_number, v.borrower_id, v.ledger_id, v.book_ledger_id, v1.ledger_id, v.amount FROM vouchers v LEFT JOIN vouchers v1 ON v.reference_number = v1.reference_number AND v1.entry_mode != 'M' and v.entry_mode = 'M' and v1.pay_type = 'R' WHERE (v.book_ledger_id != v1.ledger_id AND v.transaction_type = 'R') OR (v.ledger_id != v1.ledger_id AND v.transaction_type = 'P') ORDER BY v.reference_number", 
			'autofix1' => "update vouchers v LEFT JOIN vouchers v1 ON v.reference_number = v1.reference_number AND v1.entry_mode != 'M' and v.entry_mode = 'M' and v1.pay_type = 'R' SET v.book_ledger_id = v1.ledger_id WHERE v.book_ledger_id != v1.ledger_id AND v.transaction_type = 'R'", 
			'autofix2' => "update vouchers v LEFT JOIN vouchers v1 ON v.reference_number = v1.reference_number AND v1.entry_mode != 'M' and v.entry_mode = 'M' and v1.pay_type = 'R' SET v.ledger_id = v1.ledger_id WHERE v.ledger_id != v1.ledger_id AND v.transaction_type = 'P'"
		);
		
		$sqls['vouchers_with_ghost_ledgers'] = array(
			'data_query' => "SELECT v.id, date, transaction_type, pay_type, reference_number, account_number, amount, entry_mode, ledger_id, book_ledger_id, l.name as ledger, l1.name as book_ledger FROM vouchers v LEFT JOIN ledgers l ON v.ledger_id = l.id LEFT JOIN ledgers l1 ON v.book_ledger_id = l1.id WHERE l.name IS NULL OR l1.name IS NULL", 
			'critical' => true, 
			'borrower_ledger_check' => "SELECT v.* FROM vouchers v WHERE ledger_id != (SELECT id FROM ledgers WHERE borrower_id = v.borrower_id) AND pay_type = 'R' AND transaction_type='P' AND entry_mode = 'M'", 
			'borrower_ledger_fix' => "UPDATE vouchers v set ledger_id = (SELECT id FROM ledgers WHERE borrower_id = v.borrower_id LIMIT 1) WHERE ledger_id != (SELECT id FROM ledgers WHERE borrower_id = v.borrower_id LIMIT 1) AND pay_type = 'R' AND transaction_type='P' AND entry_mode = 'M'", 
			'borrower_book_ledger_check' => "SELECT v.* FROM vouchers v WHERE book_ledger_id != (SELECT id FROM ledgers WHERE borrower_id = v.borrower_id) AND pay_type = 'R' AND transaction_type='R' AND entry_mode = 'M'", 
			'borrower_book_ledger_fix' => "UPDATE vouchers v set book_ledger_id = (SELECT id FROM ledgers WHERE borrower_id = v.borrower_id LIMIT 1) WHERE book_ledger_id != (SELECT id FROM ledgers WHERE borrower_id = v.borrower_id LIMIT 1) AND pay_type = 'R' AND transaction_type='R' AND entry_mode = 'M'", 
			'type' => 'slow', 
		);
		
		$sqls['double_book_disbursement_vouchers_wrong_book'] = array(
			'data_query' => "SELECT * FROM  `vouchers` v LEFT JOIN disbursements d ON v.pay_type =  'D' AND v.reference_number = d.id WHERE ((v.book_id = d.book_id AND v.amount != d.book_amount) OR (v.book_id = d.book_id1 AND v.amount != d.book_amount1)) $ddate_check and v.deleted = 0", 
			'critical' => 'true', 
		); 
		$sqls['duplicate_disbursement_audit_entry'] = array(
			'data_query' => "SELECT created_on, label, disbursement_id, COUNT(*) FROM `audit_report` WHERE module = 'disbursement' and action = 'add' group by disbursement_id HAVING COUNT(*) > 1", 
		); 

		$company_sqls['scheduler_disabled'] = array(
			'data_query' => "SELECT value FROM `options` WHERE name = 'enable_scheduler' AND value = '0'", 
			'critical' => true, 
		);
		$company_sqls['auto_db_backup_email_disabled'] = array(
			'data_query' => "SELECT value FROM `options` WHERE name = 'enable_auto_dbbackup' AND value = '0'", 
			'critical' => true, 
			'explain' => "Automatic DB backup is disabled. Very bad! You are prone to permanent data loss in case of server issues. Go and enable from Settings > General."
		);

		$company_sqls['auto_db_backup_email_is_empty'] = array(
			'data_query' => "SELECT value FROM `options` WHERE name = 'dbbackup_email' AND value = ''", 
			'critical' => true, 
		);

		$company_sqls['monthly_lock_disabled'] = array(
			'data_query' => "SELECT value FROM `options` WHERE name = 'disable_monthly_lock' AND value = '1'", 
			'critical' => true, 
		);
		$company_sqls['annual_income_checks_disabled'] = array(
			'data_query' => "SELECT value FROM `options` WHERE name = 'disable_borrower_annual_income_checks' AND value = '1'", 
			'critical' => true, 
		);
		
		//(2016-01-19)Ryan: CI > I
		$sqls['compound_interest_exceeds_interest'] = array(
			'data_query' => "SELECT id, account_number, receipt_number, compound_interest, interest FROM repayments where compound_interest > interest AND deleted = 0 ORDER BY disbursement_id", 
			'tempfix1' => "UPDATE repayments SET compound_interest = 0 WHERE interest = 0;",
			'tempfix2' => "UPDATE repayments SET compound_interest = interest WHERE compound_interset > interest AND interest > 0;",
		);
		$sqls['negative_compound_interest'] = array(
			'data_query' => "SELECT id, account_number, receipt_number, compound_interest, interest FROM repayments where compound_interest < 0 AND deleted = 0", 
		);
		$sqls['repayment_interest_exceeds_ps_interest'] = array(
			'data_query' => "SELECT id, d.date, account_number, (SELECT SUM(interest) FROM repayments WHERE disbursement_id = d.id) as repayment_interest, (SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0 and date <=NOW()) as ps_interest FROM disbursements d where (SELECT SUM(interest) FROM repayments WHERE disbursement_id = d.id) > (SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0 and date <=NOW())", 
		);

		$cmr_sqls['negative_late_interest'] = array(
			'data_query' => "SELECT pdr.due_date, pdr.account_number_raw as account, pdr.os_principal, pdr.due_late_interest, d.late_interest_rate, tf.name as interest_frequency FROM payment_due_report pdr LEFT JOIN disbursements d ON pdr.disbursement_id = d.id LEFT JOIN time_frequencies tf ON d.interest_frequency_id = tf.id WHERE due_late_interest < 0 ORDER BY due_date_raw DESC", 
		);
		$cmr_sqls['negative_interest'] = array(
			'data_query' => "SELECT pdr.due_date, pdr.account_number_raw as account, pdr.os_principal, pdr.due_interest, d.interest_rate, tf.name as interest_frequency FROM payment_due_report pdr LEFT JOIN disbursements d ON pdr.disbursement_id = d.id LEFT JOIN time_frequencies tf ON d.interest_frequency_id = tf.id WHERE due_interest < 0 ORDER BY due_date_raw DESC", 
		);
		$cmr_sqls['negative_late_fee'] = array(
			'data_query' => "SELECT pdr.due_date, pdr.account_number_raw as account, pdr.os_principal, pdr.due_late_fee, d.late_fee_percent, d.late_fee, tf.name as interest_frequency FROM payment_due_report pdr LEFT JOIN disbursements d ON pdr.disbursement_id = d.id  LEFT JOIN time_frequencies tf ON d.interest_frequency_id = tf.id WHERE due_late_fee < 0 ORDER BY due_date_raw DESC", 
		);

		//annual income related diagnostics
		// date >= 1st June 2012
		// loan_type_id != "1"

		$is_national_clause = "AND b.country_id IN('1', '2')";
		$is_national_clause_new = "AND b.identification_type_id IN('1', '2')";
		$is_individual_borrower = "AND b.borrower_type_id = '1'";

		// $borrower_filter_sqls['secured_loans_sub_30k_eir_issue'] = array(
		// 	'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, d.eir, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) as consolidated_ps_count, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_ps_count FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE (d.date >= '2012-06-01') AND loan_type_id = '1' AND borrower_annual_income < 30000 AND d.eir > 13 $is_individual_borrower $quarter_clause $ddate_check AND ap.deleted = 0", 
		// );
		
		//$combined_annual_income < 20000 && $loan_amount > 3000 && is national
		// $borrower_filter_sqls['sub_20k_loan_amount_issue'] = array(
		// 	'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, d.amount, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) as consolidated_ps_count, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_ps_count FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.date >= '2012-06-01' AND loan_type_id != '1' AND borrower_annual_income < 20000 AND d.amount > 3000 $is_national_clause $is_individual_borrower $quarter_clause AND ap.deleted = 0", 
		// );
		//$combined_annual_income < 20000 && $eir > 20
		// $borrower_filter_sqls['sub_20k_eir_issue'] = array(
		// 	'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, d.eir, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) as consolidated_ps_count, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_ps_count FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ((d.date >= '2012-06-01' $is_national_clause) OR d.date >= '2013-11-01') AND loan_type_id != '1' AND borrower_annual_income < 20000 AND d.eir > 20 AND d.date < '2015-10-01' $is_individual_borrower $quarter_clause $ddate_check AND ap.deleted = 0", 
		// );
		//$combined_annual_income < 20000 && $late_interest_rate > 18
		// $borrower_filter_sqls['sub_20k_LI_issue'] = array(
		// 	'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, d.late_interest_rate, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) as consolidated_ps_count, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_ps_count FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ((d.date >= '2012-06-01' $is_national_clause) OR d.date >= '2013-11-01') AND loan_type_id != '1' AND borrower_annual_income < 20000 AND d.late_interest_rate > 18 AND d.date < '2015-10-01' $is_individual_borrower $quarter_clause $ddate_check AND ap.deleted = 0", 
		// );


		//$combined_annual_income >= 20000 && $combined_annual_income < 30000 && $loan_amount > annual_income/12*2 && is national
		// $borrower_filter_sqls['sub_20k-to-30k_loan_amount_issue'] = array(
		// 	'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, d.amount, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) as consolidated_ps_count, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_ps_count FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.date >= '2012-06-01' AND loan_type_id != '1' AND borrower_annual_income >= 20000 AND borrower_annual_income < 30000 AND d.amount > borrower_annual_income/12*2 $is_national_clause $is_individual_borrower $quarter_clause $ddate_check AND ap.deleted = 0", 
		// );
		//$combined_annual_income >= 20000 && $combined_annual_income < 30000 && $eir > 20
		// $borrower_filter_sqls['sub_20k-to-30k_eir_issue'] = array(
		// 	'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, d.eir, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) as consolidated_ps_count, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_ps_count FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ((d.date >= '2012-06-01' $is_national_clause) OR d.date >= '2013-11-01') AND loan_type_id != '1' AND borrower_annual_income >= 20000 AND borrower_annual_income < 30000 AND d.eir > 20 AND d.date < '2015-10-01' $is_individual_borrower $quarter_clause $ddate_check AND ap.deleted = 0", 
		// );
		//$combined_annual_income >= 20000 && $combined_annual_income < 30000 && $late_interest_rate > 18
		// $borrower_filter_sqls['sub_20k-to-30k_LI_issue'] = array(
		// 	'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, d.late_interest_rate, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) as consolidated_ps_count, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_ps_count FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ((d.date >= '2012-06-01' $is_national_clause) OR d.date >= '2013-11-01') AND loan_type_id != '1' AND borrower_annual_income >= 20000 AND borrower_annual_income < 30000 AND d.late_interest_rate > 18 AND d.date < '2015-10-01' $is_individual_borrower $quarter_clause $ddate_check AND ap.deleted = 0", 
		// );

		
		
		//$combined_annual_income >= 30000 && $combined_annual_income < 120000 && $loan_amount > annual_income/12*4 && $is_national
		// $borrower_filter_sqls['30k_plus_loan_amount_issue'] = array(
		// 	'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, d.amount, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) as consolidated_ps_count, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_ps_count FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.date >= '2012-06-01' AND loan_type_id != '1' AND borrower_annual_income >= 30000 AND borrower_annual_income < 120000 AND d.amount > borrower_annual_income/12*4 $is_national_clause $is_individual_borrower $quarter_clause $ddate_check AND ap.deleted = 0", 
		// );

		//$combined_annual_income < 30000 && $late_interest_rate > $interest_rate
		// $borrower_filter_sqls['sub_30k_interest_vs_late_interest_issue'] = array(
		// 	'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, d.amount, d.interest_rate, d.late_interest_rate, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) as consolidated_ps_count, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_ps_count FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ((d.date >= '2012-06-01' $is_national_clause) OR d.date >= '2013-11-01') AND loan_type_id != '1' AND  borrower_annual_income < 30000 AND d.late_interest_rate > d.interest_rate AND d.date < '2015-10-01' $is_individual_borrower $quarter_clause $ddate_check AND ap.deleted = 0", 
		// );


		////////////////////////
		/////////New ID type based nationality of borrowers
		////////////////////////

		//$combined_annual_income < 20000 && $loan_amount > 3000 && is national
		// $borrower_filter_sqls['new_sub_20k_loan_amount_issue'] = array(
		// 	'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, d.amount, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) as consolidated_ps_count, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_ps_count FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.date >= '2012-06-01' AND loan_type_id != '1' AND borrower_annual_income < 20000 AND d.amount > 3000 $is_national_clause_new $is_individual_borrower $quarter_clause AND ap.deleted = 0", 
		// );
		//$combined_annual_income < 20000 && $eir > 20
		// $borrower_filter_sqls['new_sub_20k_eir_issue'] = array(
		// 	'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, d.eir, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) as consolidated_ps_count, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_ps_count FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ((d.date >= '2012-06-01' $is_national_clause_new) OR d.date >= '2013-11-01') AND loan_type_id != '1' AND borrower_annual_income < 20000 AND d.eir > 20 AND d.date < '2015-10-01' $is_individual_borrower $quarter_clause $ddate_check AND ap.deleted = 0", 
		// );
		//$combined_annual_income < 20000 && $late_interest_rate > 18
		// $borrower_filter_sqls['new_sub_20k_LI_issue'] = array(
		// 	'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, d.late_interest_rate, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) as consolidated_ps_count, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_ps_count FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ((d.date >= '2012-06-01' $is_national_clause_new) OR d.date >= '2013-11-01') AND loan_type_id != '1' AND borrower_annual_income < 20000 AND d.late_interest_rate > 18 AND d.date < '2015-10-01' $is_individual_borrower $quarter_clause $ddate_check AND ap.deleted = 0", 
		// );


		//$combined_annual_income >= 20000 && $combined_annual_income < 30000 && $loan_amount > annual_income/12*2 && is national
		// $borrower_filter_sqls['new_sub_20k-to-30k_loan_amount_issue'] = array(
		// 	'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, d.amount, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) as consolidated_ps_count, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_ps_count FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.date >= '2012-06-01' AND loan_type_id != '1' AND borrower_annual_income >= 20000 AND borrower_annual_income < 30000 AND d.amount > borrower_annual_income/12*2 $is_national_clause_new $is_individual_borrower $quarter_clause $ddate_check AND ap.deleted = 0", 
		// );
		//$combined_annual_income >= 20000 && $combined_annual_income < 30000 && $eir > 20
		// $borrower_filter_sqls['new_sub_20k-to-30k_eir_issue'] = array(
		// 	'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, d.eir, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) as consolidated_ps_count, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_ps_count FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ((d.date >= '2012-06-01' $is_national_clause_new) OR d.date >= '2013-11-01') AND loan_type_id != '1' AND borrower_annual_income >= 20000 AND borrower_annual_income < 30000 AND d.eir > 20 AND d.date < '2015-10-01' $is_individual_borrower $quarter_clause $ddate_check AND ap.deleted = 0", 
		// );
		//$combined_annual_income >= 20000 && $combined_annual_income < 30000 && $late_interest_rate > 18
		// $borrower_filter_sqls['new_sub_20k-to-30k_LI_issue'] = array(
		// 	'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, d.late_interest_rate, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) as consolidated_ps_count, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_ps_count FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ((d.date >= '2012-06-01' $is_national_clause_new) OR d.date >= '2013-11-01') AND loan_type_id != '1' AND borrower_annual_income >= 20000 AND borrower_annual_income < 30000 AND d.late_interest_rate > 18 AND d.date < '2015-10-01' $is_individual_borrower $quarter_clause $ddate_check AND ap.deleted = 0", 
		// );
		
		//$combined_annual_income >= 30000 && $combined_annual_income < 120000 && $loan_amount > annual_income/12*4 && $is_national
		// $borrower_filter_sqls['new_30k_plus_loan_amount_issue'] = array(
		// 	'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, d.amount, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) as consolidated_ps_count, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_ps_count FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.date >= '2012-06-01' AND loan_type_id != '1' AND borrower_annual_income >= 30000 AND borrower_annual_income < 120000 AND d.amount > borrower_annual_income/12*4 $is_national_clause_new $is_individual_borrower $quarter_clause $ddate_check AND ap.deleted = 0", 
		// );

		//$combined_annual_income < 30000 && $late_interest_rate > $interest_rate
		// $borrower_filter_sqls['new_sub_30k_interest_vs_late_interest_issue'] = array(
		// 	'data_query' => "SELECT d.date, d.account_number, d.borrower_annual_income, d.amount, d.interest_rate, d.late_interest_rate, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) as consolidated_ps_count, (SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_ps_count FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE ((d.date >= '2012-06-01' $is_national_clause_new) OR d.date >= '2013-11-01') AND loan_type_id != '1' AND  borrower_annual_income < 30000 AND d.late_interest_rate > d.interest_rate AND d.date < '2015-10-01' $is_individual_borrower $quarter_clause $ddate_check AND ap.deleted = 0", 
		// );

		////////////////////////
		/////////New income vs loan amount checks
		////////////////////////

		$is_national_clause_pr = "AND b.identification_type_id IN('2')";

		$select_987 = "SELECT b.name, b.uid, b.annual_income, SUM(d.amount) as active_loan_amount, COUNT(d.id) as active_loan_count, group_concat(concat(d.date, ' - $', d.amount) separator '<br />') as active_loan_amounts, group_concat(concat(d.date, ' - $', d.borrower_annual_income) separator '<br />') as active_loan_incomes, it.name as id_type, c.name as country";
		$from_987 = "FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id LEFT JOIN identification_types it ON b.identification_type_id = it.id LEFT JOIN countries c ON b.country_id = c.id";
		$where_987 = "WHERE d.status = '0' AND b.annual_income != 0 AND d.date >= '2012-06-01' AND loan_type_id != '1' $is_national_clause_pr $is_individual_borrower AND ap.deleted = 0";
//die("$select_987 $from_987 $where_987 AND b.annual_income < 20000 GROUP BY b.id HAVING active_loan_amount > 3000");
		$borrower_filter_sqls['sub_20k_active_loan_amount_issue'] = array(
			'data_query' => "$select_987 $from_987 $where_987 AND b.annual_income < 20000 GROUP BY b.id HAVING active_loan_amount > 3000", 
		);
		$borrower_filter_sqls['sub_20k-to-30k_active_loan_amount_issue'] = array(
			'data_query' => "$select_987 $from_987 $where_987 AND b.annual_income >= 20000 AND b.annual_income < 30000 GROUP BY b.id HAVING active_loan_amount > b.annual_income/12*2", 
		);
		$borrower_filter_sqls['30k_plus_active_loan_amount_issue'] = array(
			'data_query' => "$select_987 $from_987 $where_987 AND b.annual_income >= 30000 AND b.annual_income < 120000 GROUP BY b.id HAVING active_loan_amount > b.annual_income/12*4",
		);


		//$sqls['current_vs_submitted_eir_conflict'] = array('critical' => true, );
		$sqls['postal_code_data_missing'] = array('critical' => true);
		$sqls['mlas_connection_missing'] = array('critical' => true);
		//$sqls['cron_failure'] = array('critical' => true);


		$sqls['eir_messed_up_by_edit'] = array('critical' => true);
		//loans edited in oct having a different EIR than what was submitted originally

		//(2016-03-14)Ryan: 
		$sqls['failed_mlcb_submission_of_loan'] = array(
			'critical' => true, 
			'data_query' => "SELECT id, reference_id as application_id, IFNULL((SELECT account_number FROM applications WHERE id=dpr.reference_id), '') as account_number, dpr.action, dpr.notes FROM dp_ref_log dpr WHERE module='application' AND dp_ref='Failed'", 
		);
		$sqls['failed_mlcb_submission_of_repayment'] = array(
			'critical' => true, 
			'data_query' => "SELECT id, reference_id as repayment_id, IFNULL((SELECT receipt_number FROM repayments WHERE id=dpr.reference_id), '') as receipt_number, dpr.action, dpr.notes FROM dp_ref_log dpr WHERE module='repayment' AND dp_ref='Failed'", 
		);
		$sqls['failed_mlcb_submission_of_mlcb_application'] = array(
			'critical' => true, 
			'data_query' => "SELECT id, id as mlcb_ref_id, IFNULL((SELECT id FROM mlcb_applications WHERE id=dpr.reference_id), '') as id, dpr.action, dpr.notes FROM dp_ref_log dpr WHERE module='mlcb_application' AND dp_ref='Failed'", 
		);
		$sqls['payment_vouchers_not_hidden_while_payment_is_hidden'] = array(
			'critical' => true, 
			'data_query' => "SELECT v.id as v_id, r.receipt_number, v.amount, v.transaction_type, v.pay_type, r.id as r_id FROM vouchers v LEFT JOIN repayments r ON r.id = v.reference_number AND v.pay_type = 'R' WHERE r.deleted = 1 AND v.deleted = 0", 
		);

		/* (2016-08-29)Ryan: diagnostic to see how many borrowers do not have these MLCB required data */
		$sqls['borrowers_without_mlcb_required_data'] = array(
			'data_query' => "
				SELECT uid, identification_type_id, annual_income, property_ownership, name, country_id, gender, position_code, specialisation_code, company 
				FROM borrowers WHERE 
				uid = '' OR identification_type_id = '' OR annual_income = 0 OR property_ownership = '' OR name = '' OR country_id = 0 OR gender = '' OR position_code = '' OR specialisation_code = '' OR company = '';
			", 
		);
		/* (2016-10-20)Ryan: This will fetch the latest error log from SubmitLoanTotalPayable MLCB submission */
		$sqls['submit_loan_total_payable_response'] = array(
			'data_query' => "SELECT id, date_format(created_at, '%Y-%m-%d') as log_date, date_format(created_at, '%H-%i-%s') as log_time, dp_ref, module, action, notes FROM dp_ref_log WHERE module='reports' AND action='SubmitLoanTotalPayable' ORDER BY id DESC LIMIT 20;", 
		);
		
		$this->total_sqls = array('mls' => $mls_sqls, 'company' => $company_sqls, 'borrower_filter' => $borrower_filter_sqls, 'developer' => $sqls, 'cmr' => $cmr_sqls);
		$this->all_sqls = array_merge($company_sqls, $borrower_filter_sqls, $sqls, $cmr_sqls);
		foreach($this->total_sqls as $k => $v)
		{
			foreach($v as $k1=>$v1)
			{
				$key = 'archive_'.$k1;
				$sql = "SELECT value FROM `options` WHERE name = '$key'";
				$value = $this->db->get_first($sql);
				if($value > 0)
				{
					$this->total_sqls['archived'][$k1] = $v1;
					unset($this->total_sqls[$k][$k1]);
				}
			}
		}
	}
	
	//Counter parts in T vouchers needs to be checked.
	
	function index()
	{
		$sqls = array();
		
		$locks = array(
			'books-name', 
			//'borrowers-uid', 
			'borrowers_corporate-incorporation_number', 
			'borrowers_corporate-uid', 
			'disbursements-account_number', 
			'repayments-receipt_number', 
			'options-name'
		);
		$db_name = DB_NAME;
		$result = $this->db->query("SELECT TABLE_NAME, COLUMN_NAME, COLUMN_KEY FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = '$db_name' AND COLUMN_KEY = 'UNI' AND TABLE_NAME NOT LIKE '%vt_%'");
		while($r = mysqli_fetch_assoc($result))
		{
			$value = "{$r['TABLE_NAME']}-{$r['COLUMN_NAME']}";
			$key = array_search($value, $locks);
			unset($locks[$key]);
		}
		if(count($locks))
		{
			$ml = "<h2>Missing Unique Locks</h2><table class='report' style='width: auto;'><tr><th>Table</th><th>Field</th></tr>";
			foreach($locks as $l)
			{
				$le = explode("-", $l);
				$ml .= "<tr><td>{$le[0]}</td><td>{$le[1]}</td></tr>";
			}
			$ml .= "</table>";
		}
		
		$vt_classes = array('account_transfer', 'agent', 'agent_profit_loss', 'application', 'book', 'book_transfer', 'borrower', 'rejected_borrower', 'borrower_statement', 'calculator', 'cashbank', 'caveat_letter', 'consolidate', 'demand_letter', 'disbursement', 'discharge_letter', 'follow_up', 'form3', 'hr_letter', 'identification_type', 'interview', 'ledger', 'loan_plan', 'loan_purpose', 'loan_type', 'payment', 'payment_schedule', 'payment_type', 'receipt', 'repayment', 'reports', 'surety', 'transaction', 'trial_balance', 'bank_review');
		$existing_vt_classes = $this->db->get_hash("SELECT id, name FROM vt_classes");
		$missing_classes = array_diff($vt_classes, $existing_vt_classes);
		if(count($missing_classes))
			//$ml .= "<h2>Missing Classes</h2>".implode(", ", $missing_classes);
		
		
		$this->purge();

		
		$errors = "";
		$show_all = G('show_all');
		$show_slow = G('show_slow');
		
		foreach($this->total_sqls as $k => $v)
		{
			if(count($v))
			{
				if(G('show_fixes'))
					$fix_head = "<th>Fix</th>";
				else
					$fix_head = $fix_link = "";

				$heads_defined = false;
				foreach($v as $k1=>$v1)
				{
					$data_query = $v1['data_query'];
					$result = 0;

					if(G('show_fixes'))
					{
						$url = site_url("diagnose/fix/$k1");
						$fix_link = "<td>";
						$label = $v1['fix_label'] ? $v1['fix_label'] : "Fix!";
						if($v1['fix'])
							$fix_link .= "<a href='$url'>$label</a>";
						$fix_link .= "</td>";
					}
					else
						$fix_link = "";
				
					if($v1['type'] != 'slow' || $show_slow)
					{
						
						if($data_query)
						{
							$result_set = $this->db->query($data_query) or die("$data_query - failed - ".$this->db->error_message());
							$time_taken = $this->db->last_query_time();
							$result = mysqli_num_rows($result_set);
						}
						else
						{
							$result_set = $this->$k1();
							$result = count($result_set);
						}

						if($result > 0 && ($v1['autofix'] || $v1['autofix1'] || $v1['autofix2']) )
						{
							//apply sql fix
							if($v1['autofix'])
							{
								$this->db->query($v1['autofix']);
								$rows_affected = $this->db->affected_rows();
								if($rows_affected > 0)
								{
									flash_message("success", "AutoFix for ".make_title($k1)." applied - $rows_affected rows affected.");
								}
							}
							if($v1['autofix1'])
							{
								$this->db->query($v1['autofix1']);
								$rows_affected = $this->db->affected_rows();
								if($rows_affected > 0)
								{
									flash_message("success", "AutoFix1 for ".make_title($k1)." applied - $rows_affected rows affected.");
								}
							}
							if($v1['autofix2'])
							{
								$this->db->query($v1['autofix2']);
								$rows_affected = $this->db->affected_rows();
								if($rows_affected > 0)
								{
									flash_message("success", "AutoFix2 for ".make_title($k1)." applied - $rows_affected rows affected.");
								}
							}
							
							
							//retrigger data query
							$result_set = $this->db->query($data_query);
							$result = mysqli_num_rows($result_set);
						}
						
						//cache results
						$this->cache($k1, $result);
						
						if($result > 0 || $show_all)
						{
							if(!$heads_defined)
							{
								$errors .= "<h2>$k</h2>";
								$errors .= "<table class=\"report\" style=\"width: 100%;\">";
								if($k != "archived")
									$errors .= "<tr><th>Problem</th><th>Affected entries</th><th>Time Taken</th><th>Affects</th><th>Notes</th><th>Archive</th>$fix_head</tr>";
								else
									$errors .= "<tr><th>Problem</th><th>Affected entries</th><th>Time Taken</th><th>Affects</th><th>Notes</th><th>Un-archive</th>$fix_head</tr>";
								
								$heads_defined = true;
							}

							$errors .= "<tr><td><a href='".site_url("diagnose?detail=$k1")."' class='simple'>";
							if($v1['critical']) $errors .= "<span class='redtext'>";
							$errors .= make_title($k1);
							if($v1['critical']) $errors .= "</span>";

							if($k != "archived")
							{
								$errors .= "</a></td><td>$result</td><td>$time_taken</td><td>{$v1['affects']}</td><td>{$v1['notes']}</td><td><a href='".site_url("diagnose/archive/$k1")."/{$result}'>Archive</a></td>$fix_link</tr>";
							}
							else
							{
								$errors .= "</a></td><td>$result</td><td>$time_taken</td><td>{$v1['affects']}</td><td>{$v1['notes']}</td><td><a href='".site_url("diagnose/unarchive/$k1")."'>Un-Archive</a></td>$fix_link</tr>";
							}
						}
					}
				}
				$errors .= "</table>";
			}
		}
		
		if($_GET['detail'])
		{
			$detail = $_GET['detail'];
			if($this->total_sqls['company'][$detail]['data_query'])
				$sql = $this->total_sqls['company'][$detail]['data_query'];
			else if ($this->total_sqls['developer'][$detail]['data_query'])
				$sql = $this->total_sqls['developer'][$detail]['data_query'];
			else if ($this->total_sqls['mls'][$detail]['data_query'])
				$sql = $this->total_sqls['mls'][$detail]['data_query'];
			else if ($this->total_sqls['cmr'][$detail]['data_query'])
				$sql = $this->total_sqls['cmr'][$detail]['data_query'];
			else if ($this->total_sqls['borrower_filter'][$detail]['data_query'])
				$sql = $this->total_sqls['borrower_filter'][$detail]['data_query'];
			else if ($this->total_sqls['archived'][$detail]['data_query'])
				$sql = $this->total_sqls['archived'][$detail]['data_query'];

			//die($sql);
			if($sql)
			{
				$result = $this->db->query($sql);
				if(mysqli_num_rows($result) > 0)
				{
					$detailed_errors = "<h2>".make_title($detail)."(".mysqli_num_rows($result)." entries)</h2>";
					$detailed_errors .= $this->prepare_table($result);
				}
			}
			else
			{
				//echo $detail."<br />";
				$result_set = $this->$detail();
				$detailed_errors = "<h2>".make_title($detail)."(".count($result_set)." entries)</h2>";
				$detailed_errors .= $this->prepare_table_from_array($result_set);
			}
		}
		
		#Display slow queries
		$sql = "SELECT start_time, query_time, sql_text FROM `mysql`.`slow_log` WHERE db = '".DB_NAME."' and start_time >= SUBDATE(NOW(),1) order by start_time DESC;";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			$errors .= "<h2>Slow Queries(".mysqli_num_rows($result).") <span class='button show_slow_queries'>Show</span></h2>";
			$errors .= "<div class='slow_query_table'>".$this->prepare_table($result)."</div>";
		}
		
		/*Custom check*/
		$sql1 = "select date_format(date, '%Y%m') as k, SUM(interest) as v FROM repayments WHERE deleted = 0";
		$result = $this->db->query($sql1);
		$r = mysqli_fetch_assoc($result);
		$repayment_interest = $r['v'];
		$sql2 = "SELECT date_format(date, '%Y%m') as k, SUM(amount) as v FROM vouchers WHERE book_ledger_id = (SELECT id FROM ledgers WHERE name = 'Interest') AND entry_mode = 'M' AND transaction_type = 'P' AND pay_type = 'R' AND deleted = 0";
		$result = $this->db->query($sql2);
		$r = mysqli_fetch_assoc($result);
		$voucher_interest = $r['v'];
		if($repayment_interest != $voucher_interest)
		{
			$result1 = $this->db->query($sql1." GROUP BY date_format(date, '%Y%m')");
			$result2 = $this->db->query($sql2." GROUP BY date_format(date, '%Y%m')");
			while($value = mysqli_fetch_assoc($result1))
			{
				$table_data[$value['k']]['repayment_interest'] = $value['v'];
			}
			while($value = mysqli_fetch_assoc($result2))
			{
				$table_data[$value['k']]['voucher_interest'] = $value['v'];
			}
			
			$errors .= "<h2>Interest Discrepency</h2>";
			$errors .= "<table class=\"report\" style=\"width: auto;\"><tr><th>Month</th><th>Repayment Interest</th><th>Voucher Interest</th><th>Difference</th></tr>";
			foreach($table_data as $k=>$v)
			{
				$diff = $v['repayment_interest'] - $v['voucher_interest'];
				if($diff)
				{
					$errors .= "<tr><td>$k</td><td>{$v['repayment_interest']}</td><td>{$v['voucher_interest']}</td><td>$diff</td></tr>";
					$total['repayment_interest'] += $v['repayment_interest'];
					$total['voucher_interest'] += $v['voucher_interest'];
					$total['diff'] += $diff;
				}
			}
			$errors .= "<tr><th>Total</th><th>{$total['repayment_interest']}</th><th>{$total['voucher_interest']}</th><th>{$total['diff']}</th></tr>";
			$errors .= "</table>";
		}
		
		/*Custom check*/
		$total_disbursements = round($this->db->get_first("SELECT IFNULL(SUM(d.amount), 0) FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE ap.deleted = 0"), 4);
		//month-by-month-comparison
		//SELECT date_format(d.date, '%Y%m'), IFNULL(SUM(d.amount), 0) FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE ap.deleted = 0 GROUP BY date_format(d.date, '%Y%m');
		$total_repayments = round($this->db->get_first("SELECT IFNULL(SUM(r.amount), 0) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE ap.deleted = 0 AND r.deleted = 0"), 4);
		//SELECT date_format(r.date, '%Y%m'), IFNULL(SUM(r.amount), 0) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE ap.deleted = 0 AND r.deleted = 0 GROUP BY date_format(r.date, '%Y%m');
		$total_interest = round($this->db->get_first("SELECT IFNULL(SUM(r.interest), 0) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE ap.deleted = 0 AND r.deleted = 0"), 4);
		$total_late_interest = round($this->db->get_first("SELECT IFNULL(SUM(r.late_interest), 0) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE ap.deleted = 0 AND r.deleted = 0"), 4);
		$total_permit_fees = round($this->db->get_first("SELECT IFNULL(SUM(r.legal_fee+r.acceptance_fee+r.contract_variation_fee+r.cheque_dishonoured_fee+r.termination_fee+r.renewal_fee+r.late_fee), 0) as permit_fee FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE ap.deleted = 0 AND r.deleted = 0"), 4);
		$total = round($total_disbursements + $total_repayments + $total_interest + $total_late_interest + $total_permit_fees, 4);
		
		$voucher_disbursements = round($this->db->get_first("SELECT IFNULL(SUM(amount), 0) FROM vouchers WHERE pay_type = 'D' and deleted = 0"), 4);
		//SELECT date_format(date, '%Y%m'), IFNULL(SUM(amount), 0) FROM vouchers WHERE pay_type = 'D' and deleted = 0 GROUP BY date_format(date, '%Y%m');
		$voucher_repayments = round($this->db->get_first("SELECT IFNULL(SUM(amount), 0) FROM vouchers WHERE pay_type = 'R' AND entry_mode != 'M' AND transaction_type = 'R' and deleted = 0"), 4);
		$voucher_interest = round($this->db->get_first("SELECT IFNULL(SUM(amount), 0) FROM vouchers WHERE ledger_id = (SELECT id FROM ledgers WHERE name = 'Interest') AND pay_type = 'R' AND entry_mode = 'M' AND transaction_type = 'R' and deleted = 0"), 4);
		$voucher_late_interest = round($this->db->get_first("SELECT IFNULL(SUM(amount), 0) FROM vouchers WHERE ledger_id = (SELECT id FROM ledgers WHERE name = 'LateInterest') AND pay_type = 'R' AND entry_mode = 'M' AND transaction_type = 'R' and deleted = 0"), 4);
		$voucher_permit_fees = round($this->db->get_first("SELECT IFNULL(SUM(amount), 0) FROM vouchers WHERE ledger_id = (SELECT id FROM ledgers WHERE name = 'PermitFees') AND pay_type = 'R' AND entry_mode = 'M' AND transaction_type = 'R' and deleted = 0"), 4);
		$voucher_total = round($this->db->get_first("SELECT IFNULL(SUM(amount), 0) FROM vouchers WHERE pay_type != 'O' and deleted = 0") - $voucher_late_interest - $voucher_interest - $voucher_permit_fees, 4);
		
		if($total_disbursements != $voucher_disbursements || $total_repayments != $voucher_repayments || $total_interest != $voucher_interest || $total_late_interest != $voucher_late_interest || $total_permit_fees != $voucher_permit_fees || $total != $voucher_total)
		{
			$voucher_stats = "
			<h2>Voucher Discrepencies</h2>
			<table class=\"report\" style=\"width: auto;\">
				<tr><th></th><th>Application</th><th>Voucher</th><th>Difference</th></tr>";
			
			//select date_format(date, '%Y%m%d') as k, SUM(amount) as d, (select SUM(amount) FROM vouchers where date_format(date, '%Y%m%d') = k and pay_type = 'D') as v FROM disbursements group by k having d != v
			if($total_disbursements != $voucher_disbursements)
			{
				$voucher_stats .= "<tr><td>Disbursement</td><td>$total_disbursements</td><td>$voucher_disbursements</td><td>".($total_disbursements-$voucher_disbursements)."</td></tr>";
				$this->cache('general_stat_disbursements', ($total_disbursements-$voucher_disbursements));
			}
			
			//select date_format(date, '%Y%m%d') as k, SUM(amount) as r, (select SUM(amount) FROM vouchers where date_format(date, '%Y%m%d') = k and pay_type = 'R' and entry_mode != 'M') as v FROM repayments group by k having r != v
			if($total_repayments != $voucher_repayments)
			{
				$voucher_stats .= "<tr><td>Repayments</td><td>$total_repayments</td><td>$voucher_repayments</td><td>".($total_repayments-$voucher_repayments)."</td></tr>";
				$this->cache('general_stat_repayments', ($total_repayments-$voucher_repayments));
			}
			if($total_interest != $voucher_interest)
			{
				$voucher_stats .= "<tr><td>Interest</td><td>$total_interest</td><td>$voucher_interest</td><td>".($total_interest-$voucher_interest)."</td></tr>";
				$this->cache('general_stat_interest', ($total_interest-$voucher_interest));
			}
			if($total_late_interest != $voucher_late_interest)
			{
				$voucher_stats .= "<tr><td>Late Interest</td><td>$total_late_interest</td><td>$voucher_late_interest</td><td>".($total_late_interest-$voucher_late_interest)."</td></tr>";
				$this->cache('general_stat_late_interest', ($total_late_interest-$voucher_late_interest));
			}
			if($total_permit_fees != $voucher_permit_fees)
			{
				$voucher_stats .= "<tr><td>Permit Fees</td><td>$total_permit_fees</td><td>$voucher_permit_fees</td><td>".($total_permit_fees-$voucher_permit_fees)."</td></tr>";
				$this->cache('general_stat_permit_fees', ($total_permit_fees-$voucher_permit_fees));
			}
			if($total != $voucher_total)
			{
				$voucher_stats .= "<tr><td>Total</td><td>$total</td><td>$voucher_total</td><td>".($total-$voucher_total)."</td></tr>";	
			}
		
			$voucher_stats .= "</table><br />";
		}
		
		
		$data['errors'] = $ml.$voucher_stats.$errors;
		$data['detailed_errors'] = $detailed_errors;
		
		$this->load->view('diagnose', $data);
	}

	function cache($k1, $result)
	{
		//cache results
		$delete_sql = "DELETE FROM diagnostics WHERE name = '$k1'";
		$this->db->query($delete_sql);
		$sql = "INSERT INTO diagnostics(name, value) VALUES('$k1', '$result')";
		//echo $sql."<br />";
		$this->db->query($sql);
	}

	function archive($name, $count)
	{
		$option_name = "archive_".$this->db->mres($name);
		$count = $this->db->mres($count);
		$sql = "INSERT INTO `options`(name, value) VALUES('$option_name', '$count')";
		//die($sql);
		if($this->db->query($sql))
		{
			flash_message("success", "$name archived");
		}
		redirect(site_url("diagnose/index"));
	}
	function unarchive($name)
	{
		$option_name = "archive_".$this->db->mres($name);
		$sql = "DELETE FROM `options` WHERE name = '$option_name'";
		if($this->db->query($sql))
		{
			flash_message("success", "$name un-archived");
		}
		redirect(site_url("diagnose/index"));
	}

	function current_vs_submitted_eir_conflict()
	{
		//return 25;
		$count = 0;
		$sql = "SELECT d.date, d.account_number, d.eir, ar.audit_info FROM disbursements d LEFT JOIN audit_report ar ON d.id = ar.disbursement_id AND ar.action = 'add' AND module = 'disbursement' WHERE ar.id IS NOT NULL AND ar.audit_info != '' AND (SELECT COUNT(*) FROM audit_report WHERE action = 'edit' AND module = 'disbursement' AND disbursement_id = d.id) <= 0 AND d.date >= '2014-01-01' ORDER BY d.date DESC";
		//die($sql);
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$audit_info = json_decode($r['audit_info']);
				$submitted_eir = $audit_info->request->post->disbursement1_eir;
				//echo "{$r['eir']} v/s $submitted_eir <br />";
				if($submitted_eir != $r['eir'])
				{
					//echo $r['account_number']."<br />";
					//$count++;
					$r['submitted_eir'] = $submitted_eir;
					unset($r['audit_info']);
					$return[] = $r;
				}
			}
		}
		return $return;
	}

	function postal_code_data_missing()
	{
		if(!$this->db->get_first("SELECT 1 FROM po_postcodes LIMIT 1"))
			return array(array('notes' => "po_postcodes doesn't exist"));
	}

	function mlas_connection_missing()
	{
		if(!$this->db->get_first("SELECT url FROM api_connections WHERE name = 'MLAS'"))
			return array(array('notes' => "MLAS connection doesn't exist"));
	}

	function eir_messed_up_by_edit()
	{
		return;
		$sql = "SELECT * FROM `vt_audit_log` WHERE `controller` LIKE 'application_june' AND `method` LIKE 'edit' and created_on >= '2015-10-01' AND request_method = 'POST'";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$ai = json_decode($r['audit_info']);

				$application_id = $ai->request->get->id;
				$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '$application_id'");
				$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");
				$loan_date = $this->db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
				$eir = $ai->request->post->disbursement1_eir;

				//echo "$account_number - $disbursement_id<br />";
				
				if($account_number)
				{
					$original_data = $this->db->get_first("SELECT audit_info FROM `audit_report` WHERE `disbursement_id` = '$disbursement_id' AND module = 'disbursement' and action='add'");
					if(!$original_data)
					{
						$account_pattern = '%"application1_account_number":"'.$account_number.'"%';
						$original_data = $this->db->get_first("SELECT audit_info FROM vt_audit_log WHERE audit_info LIKE '$account_pattern' AND controller = 'application_june' AND method = 'giveloan' AND request_method = 'POST'");
					}
					//echo "SELECT audit_info FROM vt_audit_log WHERE audit_info LIKE '$account_pattern' AND controller = 'application_june' AND method != 'edit' \n";
					//die();
					$ai2 = json_decode($original_data);
					$original_eir = $ai2->request->post->disbursement1_eir;

					if($eir != $original_eir)
						$accounts[] = array("$account_number dated $loan_date (EIR changed from $original_eir to $eir)");	
				}
			}
			return $accounts;
			//return array(array('notes' => "$accounts accounts got messed up by an edit in october 2015."));
		}
	}

	function old_giro_bank_deleted_by_edit()
	{
		load_helper("loan");

		echo "<style>td {border: 1px solid #ccc;}</style>";
		//get borrowers with multiple loans
		$borrowers_result = $this->db->query("SELECT id, uid, name FROM borrowers b WHERE (SELECT COUNT(id) FROM applications WHERE borrower_id = b.id) > 1");
		$count = mysqli_num_rows($borrowers_result);
		//echo "$count borrowers found with multiple loans<br />";
		//scan all loans in past 1 year
		while($r = mysqli_fetch_assoc($borrowers_result))
		{
			$disbursement_giro_bank = "";
			$log = "";

			//check loans
			$sql = "SELECT d.date as disbursement_date, d.id as disbursement_id, d.account_number as account_number FROM applications ap LEFT JOIN disbursements d ON ap.id = d.application_id WHERE ap.borrower_id = '{$r['id']}' AND d.date >= '2015-01-01' ORDER BY d.id";
			$giro_result = $this->db->query($sql) or die($sql);
			if(mysqli_num_rows($giro_result) > 0)
			{
				$log = "<table>";
				$log .= "<tr><th>Loan Date</th><th>UID</th><th>Account Number</th><th>Giro Bank</th><th>Backup Giro Bank</th><th>Update</th></tr>";
				while($gr = mysqli_fetch_assoc($giro_result))
				{
					$update = "";

					//check audit logs for probably correct value from past
					$sql = "SELECT audit_info FROM audit_report WHERE disbursement_id = '{$gr['disbursement_id']}' AND action = 'add'";
					$al = $this->db->get_first($sql);
					if($al)
					{
						$al1 = json_decode($al);
						$giro_bank = $al1->request->post->borrower1_giro_bank;
						if($giro_bank)
							$disbursement_giro_bank = $giro_bank;
					}
					// else
					// {
					// 	//echo "{$gr['account_number']} - {$r['uid']} - {$gr['account_number']} - $sql<br />";
					// 	continue;
					// }

					//check backups for probably correct value from past
					$backup_giro_value = $this->db->get_first("SELECT rtg3 FROM _patch_backup_giro WHERE account_number = {$gr['account_number']}");
					if($backup_giro_value)
						$backup_giro_value = "Backup: $backup_giro_value";
					

					$current_giro_bank = $this->db->get_first("SELECT giro_bank FROM disbursements WHERE id = '{$gr['disbursement_id']}'");

					if($disbursement_giro_bank AND !$current_giro_bank)
					{
						$array['disbursement_id'] = $gr['disbursement_id'];
						$array['giro_bank'] = $disbursement_giro_bank;
						$params = http_build_query($array);
						$update_url = site_url("patch/set_giro_bank?$params");
						$update = "Set to <a href='$update_url' target='_blank'>$disbursement_giro_bank</a>";
					}
					
					$log .= "<tr><td>{$gr['disbursement_date']}</td><td>{$r['uid']}</td><td><a href='".get_disbursement_view_link($gr['account_number'])."'>{$gr['account_number']}</a></td><td>$current_giro_bank</td><td>$backup_giro_value</td><td>$update</td></tr>";
				}
				$log .= "</table>";
			}

			//check borrower giro bank
			$borrower_giro_bank = $this->db->get_first("SELECT giro_bank FROM borrowers WHERE id = '{$r['id']}'");
			if(!$borrower_giro_bank)
			{
				$array2['borrower_id'] = $r['id'];
				$array2['giro_bank'] = $disbursement_giro_bank;
				$params2 = http_build_query($array2);
				$borrower_update_url = site_url("patch/set_borrower_giro_bank?$params2");
				$log .= "<tr><td rowspan='6'>Customer's Giro Bank for <a href='".get_borrower_view_link($r['uid'])."'>{$r['uid']}</a> details is empty. Set it to: <a href='$borrower_update_url' target='_blank'>$disbursement_giro_bank</a></td></tr>";
			}
			else
			{
				$log .= "<tr><td rowspan='6'>Customer's Giro Bank for <a href='".get_borrower_view_link($r['uid'])."'>{$r['uid']}</a> is $borrower_giro_bank</a></td></tr>";
			}

			if($disbursement_giro_bank)
			{
				echo $log;
				echo $update_borrower;
				echo "<br /><br />";
			}
		}
	}

	function cron_failure()
	{
		$current_date = date("Y-m-d");
		if(!$this->db->get_first("SELECT COUNT(id) FROM vt_cronlogs WHERE created_on >= '$current_date'"))
			return array(array('notes' => "No CRON entries today"));
	}

	function api()
	{
		foreach($this->total_sqls as $k => $v)
		{
			if(count($v))
			{
				foreach($v as $k1=>$v1)
				{
					$data_query = $v1['data_query'];
					$result = 0;
				
					if($v1['type'] != 'slow')
					{
						if($data_query)
						{
							$result_set = $this->db->query($data_query);
							$result = mysqli_num_rows($result_set);
						}
						else
						{
							$result_set = $this->$k1();
							$result = count($result_set);
						}

						if($result > 0)
						{
							//$errors[$k][$k1] = $result;
							$errors[$k1] = $result;
						}
					}
				}
			}
		}
		//$result = $this->db->get_hash("SELECT * FROM diagnostics");
		die(json_encode($errors));
	}

	function fix($issue)
	{
		if($this->total_sqls['company'][$issue])
			$sql = $this->total_sqls['company'][$issue]['fix'];
		else if($this->total_sqls['developer'][$issue])
			$sql = $this->total_sqls['developer'][$issue]['fix'];
		else
			die("issue not found");

		//die($sql);
		$this->db->query($sql);
		$rows_affected = $this->db->affected_rows();
		
		if($rows_affected > 0)
			flash_message("success", "Fixed issue: ".make_title($issue)." applied - $rows_affected rows affected.");
		else
			flash_message("info", "Tried to fix: ".make_title($issue)." - $rows_affected rows affected.");
		goback();
	}
	
	function prepare_table($result, $width = 'auto')
	{
		$heads = array();
		$return = "<table class=\"report {$_GET['detail']}\" style=\"width: $width;\">";
		while($r = mysqli_fetch_assoc($result))
		{
			if(!$heads)
			{
				$heads = array_keys($r);
				$return .= "<tr>";
				foreach($heads as $h)
				{
					$return .= "<th>".make_title($h)."</th>";
				}
				$return .= "</tr>";
			}
			$return .= "<tr>";
			foreach($heads as $h)
			{
				if($r[$h] == "0.00" || $r[$h] == "0")
				{
					$return .= "<td>&nbsp;</td>";
				}
				else
				{
					if($h == "account_number")
						$value = "<a class='simple' href='".get_disbursement_view_link($r[$h])."'>{$r[$h]}</a> <a class='simple' href='".get_dh_link($r[$h])."'>[DH]</a>";
					else if($h == "uid")
						$value = "<a class='simple' href='".get_borrower_view_link($r[$h])."'>{$r[$h]}</a>";
					else 
						$value = $r[$h];
					
					//(2016-03-14)Ryan: remove last occurence of html comment that had been cut-off like the notes with "504 Gateway Time-out"
					if(in_array($_GET['detail'], array('failed_mlcb_submission_of_loan', 'failed_mlcb_submission_of_repayment', 'failed_mlcb_submission_of_mlcb_application')) && $h == "notes") 
					{
						$left = strrpos($value, "<!--");
						$right = strrpos($value, "-->");
						if($left && $right && $right < $left)
						{
							$value = substr_replace($value, '', $left);
						}
					}
					
					$return .= "<td>$value</td>";
				}
			}
			$return .= "</tr>";
		}
		$return .= "</table>";
		
		//echo $return;
		return $return;
	}

	function prepare_table_from_array($result, $width = 'auto')
	{
		$heads = array();
		$return = "<table class=\"report {$_GET['detail']}\" style=\"width: $width;\">";
		//while($r = mysqli_fetch_assoc($result))
		foreach($result as $k=>$v)
		{
			if(!$heads)
			{
				$heads = array_keys($v);
				$return .= "<tr>";
				foreach($heads as $h)
				{
					$return .= "<th>".make_title($h)."</th>";
				}
				$return .= "</tr>";
			}
			$return .= "<tr>";
			foreach($heads as $h)
			{
				if($v[$h] == "0.00" || $v[$h] == "0")
				{
					$return .= "<td>&nbsp;</td>";
				}
				else
				{
					if($h == "account_number")
						$value = "<a class='simple' href='".get_disbursement_view_link($v[$h])."'>{$v[$h]}</a>";
					else if($h == "uid")
						$value = "<a class='simple' href='".get_borrower_view_link($v[$h])."'>{$v[$h]}</a>";
					else 
						$value = $v[$h];
					
					$return .= "<td>$value</td>";
				}
			}
			$return .= "</tr>";
		}
		$return .= "</table>";
		
		//echo $return;
		return $return;
	}

	function purge()
	{
		$truncate_sql = "DELETE FROM diagnostics";
		$this->db->query($truncate_sql) or die($truncate_sql);
	}

	function dashboard_diagnostics()
	{
		if(!is_admin())
			return;

		$checks = array(
			//last DD check - 16/4/2015
			"auto_db_backup_email_disabled", //9
			//"auto_db_backup_email_is_empty", 
			"books_without_cash_or_bank_type", //3
			"reserved_ledgers_being_used_wrongly", //26 
			"bad_debt_expense_payment_from_real_book", //86
			//"zero_value_repayments", 
			"foreign_borrowers_with_weird_identification_numbers", //2
			"bad_debts_with_wrong_status", //15
			"bad_debts_with_os_principal", 
			"goodwill_expense_payment_from_real_book", 
		);

		$message = "<div class='dashboard_diagnostics'><h4 style='padding: 6px 12px;'>Important Diagnostic Alert:</h4>";
		$message .= "<ul class='diagnostics_alert' style='padding: 12px;'>";
		$issues = 0;
		foreach($checks as $c)
		{
			if($this->db->get_first("SELECT * FROM diagnostics WHERE name = '$c' AND `value` != '0'") && $this->all_sqls[$c]['explain'])
			{
				$issues++;
				$message.="<li style='margin-bottom: 10px; color: red; list-style-type: decimal; margin-left: 12px;'>".$this->all_sqls[$c]['explain']."</li>";
			}
		}
		$message .= "</ul></div>";
		
		if($issues)
			die($message);
	}
	
	/*
	date: 2015-12-09
	author: Ryan
	use: display popup modals in dashboard for super diagnostic
	*/
	function super_diagnostic()
	{
		
		$data = array();
		$b = $this->load->controller('borrower');
		//echo $b->has_unique_key();
		if(!$b->has_unique_key()) 
		{
			$data['borrower_ukey'] = '"borrower_type_id + uid" unique index is not applied in DB.';
		}
		
		/*
		//check if the system has loans but payment_schedule table is empty.
		$num_disbursements = $this->db->get_first("SELECT count(*) FROM disbursements where date >='2012-06-01';");
		if($num_disbursements)
		{
			$num_payment_scheds = $this->db->get_first("SELECT count(*) FROM payment_schedule;");
			if(!$num_payment_scheds)
			{
				$data['loan_payment_schedule'] = 'The system has loans but payment_schedule table is empty.';
			}
		}
		
		$num_bad_debt_or_goodwill = $this->db->get_first("SELECT count(*) FROM books where name IN('Bad Debt Book', 'Goodwill Book');");
		if(!$num_bad_debt_or_goodwill || $num_bad_debt_or_goodwill!=2)
		{
			$data['bad_debt_or_goodwill_book'] = 'Bad Debt Book or Goodwill Book doesn\'t exist in the system.';
		}
		
		//check if the system has disbursements and repayments but vouchers table is empty.
		$num_disbursements = $this->db->get_first("SELECT count(*) FROM disbursements;");
		$num_repayments = $this->db->get_first("SELECT count(*) FROM repayments WHERE deleted = 0;");
		if($num_disbursements && $num_repayments)
		{
			$num_vouchers = $this->db->get_first("SELECT count(*) FROM vouchers WHERE deleted = 0;");
			if(!$num_vouchers)
			{
				$data['no_voucher'] = 'The system has disbursements and repayments but vouchers table is empty.';
			}
		}
		
		//check if setting > 'disable_borrower_annual_income_checks' is enabled.
		if(get_option('disable_borrower_annual_income_checks'))
		{
			$data['disable_borrower_annual_income_checks'] = "Setting > 'disable_borrower_annual_income_checks' is enabled.";
		}
		
		//check if setting > 'disable_interest_rate_checks' is enabled.
		if(get_option('disable_interest_rate_checks'))
		{
			$data['disable_interest_rate_checks'] = "Setting > 'disable_interest_rate_checks' is enabled.";
		}
		*/
		// echo '<pre>', print_r($data, true), '</pre>'; die;
		echo json_encode($data);
		die();
		
	}
}
