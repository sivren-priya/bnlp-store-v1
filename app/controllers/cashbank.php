<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	CashBank report
	
*/
class cashbank extends form
{
	function __construct()
	{
		parent::form('vouchers');
		
		$params = http_build_query($_GET);
		$this->context_menu['print_cashbank'] = array('label' => 'Print Form 2', 'link' => "cashbank/print_cashbank/?$params");
		
		$view_fields = array( 
							'date' => array('class' => 'auto', 'type' => 'date'), 
							'voucher_number' => array('class' => 'auto'), 
							//'transaction_type' => array('class' => 'auto'), 
							//'entry_id' => array('class' => 'auto'), 
							'ledger', 
							'payer_particulars', 
							'mode_of_payment', 
							'receipt' => array('class' => 'auto', 'type'=>'currency'), 
							'payment' => array('class' => 'auto', 'type'=>'currency'), 
							'balance' => array('class' => 'auto', 'type'=>'currency'), 
							//'book_ledger_id' => array('label' => 'Account'),
							//'payment_type' => array('distinction' => 'true', 'class' => 'auto'), 
							//'account_type' => array('distinction' => 'true', 'class' => 'auto'), 
							//'amount' => array('class' => 'auto', 'type'=>'currency'), 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'v.*',
												'ledger' => "IF(b.id != '', CONCAT(l.name, ' [', account_number, ']'), l.name)", 
												'book_ledger_id' => 'l1.name', 
												'payment_type' => 'pt.name', 
												'account_type' => 'lt.name', 
												'payer_particulars' => "''", 
												'mode_of_payment' => "''", 
												'receipt' => "IF(transaction_type = 'R', amount, '')", 
												'payment' => "IF(transaction_type = 'P', amount, '')", 
												'balance' => "''", 
												) ,
									
								'from' => "vouchers v ",
								'master' => 'v', 
								'join' => array(
										'ledgers l ON v.ledger_id=l.id', 
										'ledgers l1 ON v.book_ledger_id=l1.id', 
										'ledger_types lt ON l1.ledger_type_id=lt.id', 
										'payment_types pt ON v.payment_type_id=pt.id', 
										'borrowers b ON l.borrower_id = b.id'
									), 
								'where' => array(
									"lt.name = 'CashBank'", 
									"v.deleted = 0", 
									)
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
								)
							)
						);
		$this->set_input_fields($input_fields);
	}
	
	function process_view_data()
	{
		$key = array_search(">=", $_GET['operators']);
		if($_GET['fields'][$key] == "date")
		{
			$opening_date = $_GET['terms'][$key];		
		}
		//Calculate opening balance
		//Balance at the beginning of time
		$starting_balance = $this->db->get_first("SELECT SUM(opening_balance) FROM books WHERE Bank='1'");
		//Transactions
		$receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id WHERE transaction_type='R' AND lt.name = 'CashBank' AND date < '$opening_date' AND v.deleted = 0");
		$payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id WHERE transaction_type='P' AND lt.name = 'CashBank' AND date < '$opening_date' AND v.deleted = 0");
		//Final opening balance for the time span
		$opening_balance = $starting_balance + $receipts - $payments;
		
		$balance = 0;
		$opening_data = array(
			'ledger' => "Opening Balance", 
			'receipt' => $opening_balance, 
			'payment' => '', 
		);
		array_unshift($this->rset, $opening_data);
		$total_receipts = -$opening_balance;
		foreach($this->rset as &$row)
		{
			$balance += $row['receipt']-$row['payment'];
			$total_receipts += $row['receipt'];
			$total_payments += $row['payment'];
			$row['balance'] = $balance;
		}
		$closing_data = array(
			'ledger' => "Closing Balance", 
			'receipt' => $total_receipts, 
			'payment' => $total_payments, 
			'balance' => $row['balance'], 
		);
		//$this->rset[] = $closing_data;
		
		$this->__call('process_view_data');
	}
	
	function print_cashbank($opening_date, $closing_date)
	{
		$html = $this->pdf_content($opening_date, $closing_date);
		$pdf_report_url = HOMEPATH."/files/form2/form2-".time().".pdf";
		$this->mpdf($pdf_report_url, $html);
	}
	
	function pdf_content($opening_date, $closing_date)
	{
		//Calculate opening balance
		$starting_date = get_option("opening_date");
		
		//Balance at the beginning of time
		$starting_balance = $this->db->get_first("SELECT SUM(opening_balance) FROM books WHERE Bank='1'");
		//Transactions
		$receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id WHERE transaction_type='R' AND entry_mode != 'M' AND v.cheque_dishonour != '1' AND lt.name = 'CashBank' AND date < '$opening_date' AND date >= '$starting_date' AND v.deleted = 0");
		$payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id=lt.id WHERE transaction_type='P' AND entry_mode != 'M' AND v.cheque_dishonour != '1' AND lt.name = 'CashBank' AND date < '$opening_date' AND date >= '$starting_date' AND v.deleted = 0");
		//Final opening balance for the time span
		$opening_balance = $starting_balance + $receipts - $payments;

		$lender_name = get_option("lender_name");
		
		$balance = $opening_balance;
		$first_entry = array(
					'date' => "", 
					'voucher_number' => "", 
					'ledger' => "", 
					'payer_particulars' => "", 
					'payment_type' => "<strong>Opening Balance</strong>", 
					'balance' => "", 
				);
		if($opening_balance >= 0) $first_entry['receipt'] = "<strong>$opening_balance</strong>";
		else $first_entry['payment'] = "<strong>".($opening_balance*-1)."</strong>";
		
		$entries[] = $first_entry;
				
		//Query
		$sql = "
		SELECT v.* , 
		

		IF(pert.id = 3 and l.id !='',CONCAT(l.name, ' [', v.account_number, ']'),
		IF ( pert.id =2 , 


		 CONCAT( (select name from borrowers where id=(select new_surety_id from applications where borrower_id=v.borrower_id)),' [', v.account_number, ']') 


		 ,CONCAT(l.name, ' [', v.account_number, ']')) ) as ledger ,

		IF(pert.id = 3, CONCAT(rep.other_full_name,' <br />', rep.other_id_no, ' <br />', rep.other_address, ' <br />',rep.other_contact_no),
		IF ( pert.id =2 ,  (select name from borrowers where id=(select new_surety_id from applications where borrower_id=v.borrower_id) )
		


		,l.name) ) as payer_particulars ,
		l1.name as book_ledger_id , 
		CONCAT(pt.name, ' ', rep.transaction_number ) as payment_type , 
		lt.name as account_type , 
		
		'' as mode_of_payment , 
		IF(transaction_type = 'R', v.amount, '') as receipt , 
		IF(transaction_type = 'P', v.amount, '') as payment , 
		'' as balance 
		
		FROM vouchers v 
		LEFT JOIN ledgers l ON v.ledger_id=l.id 
		LEFT JOIN ledgers l1 ON v.book_ledger_id=l1.id 
		LEFT JOIN ledger_types lt ON l1.ledger_type_id=lt.id 
		LEFT JOIN payment_types pt ON v.payment_type_id=pt.id
		LEFT JOIN payer_types pert ON v.payer_type_id=pert.id
		LEFT JOIN repayments rep ON v.voucher_number = rep.voucher_number

		WHERE lt.name = 'CashBank' AND ( v.date >= '$opening_date' ) AND ( v.date <= '$closing_date' ) AND v.cheque_dishonour != '1' AND v.deleted = 0  GROUP BY voucher_number
		ORDER BY v.id asc , v.date asc
		
		";
		//die($sql);
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$balance += $r['receipt']-$r['payment'];
				$r['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
				//Repayment Details(array)
				$entries[] = array(
					'date' => $r['date'], 
					//'entry_number' => $r['entry_id'], 
					'voucher_number' => $r['id'], 
					'ledger' => $r['ledger'],
					'account_number' => $r['account_number'],  
					'payer_particulars' => $r['payer_particulars'], 
					'payment_type' => $r['payment_type'], 
					'receipt' => $r['receipt'], 
					'payment' => $r['payment'], 
					'balance' => $balance, 
				);
				
				$total_receipts += $r['receipt'];
				$total_payments += $r['payment'];
				
		
				$total['total'] += $r['paid_principal'] + $r['paid_interest'] + $r['acceptance_fee'];
				$total['paid_principal'] += $r['paid_principal'];
				$total['paid_interest'] += $r['paid_interest'];
				$total['permit_fees'] += $r['permit_fees'];
			}
			#Totals
			$total_entry = array(
				'date' => "", 
				'voucher_number' => "", 
				'ledger' => "", 
				'account_number' => "",
				'payer_particulars' => "", 
				'payment_type' => "<strong>Total</strong>", 
				'receipt' => $total_receipts, 
				'payment' => $total_payments, 
				'balance' => "", 
			);
			if($opening_balance >= 0) $total_entry['receipt'] += abs($opening_balance);
			else $total_entry['payment'] += abs($opening_balance);
			
			$total_entry['receipt'] = "<strong>".$total_entry['receipt']."</strong>";
			$total_entry['payment'] = "<strong>".$total_entry['payment']."</strong>";
			$entries[] = $total_entry;
			
			#Last column for closing Balance
			$last_entry = array(
				'date' => "", 
				'voucher_number' => "", 
				'ledger' => "", 
				'account_number' => "",
				'payer_particulars' => "", 
				'payment_type' => "<strong>Closing Balance</strong>", 
				'balance' => "", 
			);
			if($balance >= 0) $last_entry['receipt'] = "<strong>$balance</strong>";
			else $last_entry['payment'] = "<strong>".($balance*-1)."</strong>";
		
			$entries[] = $last_entry;
		}
		
		$html = "
		<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">
		<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"en\" >
		<head>
			<style>
				body {font-size: 9pt;}
		
				table {width: 100%;}
				table td, table th {vertical-align: top;text-align: left;}
		
				.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
				.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
				.listing th {width: 200px; text-align: left;font-weight: bold;}
				.listing td {}
		
				h1 {text-align: center; font-size: 10pt; text-decoration: none;}
				h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 10px; padding-bottom: 10px; font-size: 11pt;}
			
				.bold {font-weight: bold;}
				.underline {text-decoration: underline;}
				.align_center {text-align: center;}
				.align_left {text-align: left;}
				.align_right {text-align: right;}
				.bg_ccc {background: #ccc;}
		
				.space{padding: 5px;}
			</style>
		</head>
		<body>
			<h1>$lender_name</h1>
			<table class=\"listing\" cellpadding=\"5\">
				<thead>
					<tr>
						<td colspan=\"5\" style=\"text-align: center;\">
							<h1>
																
								FORM OF CASH ACCOUNT BOOK
							</h1>
						</td>
						<td colspan=\"4\" class=\"align_right\">
							<h1 class=\"align_right\">FORM 3</h1>
						</td>
					</tr>
					<tr class='thead'>
						<th width=\"7.5%\" class=\"bold\" style=\"border-top: 2px solid #000;\">Date</th>
						<th width=\"7.5%\" class=\"bold\" style=\"border-top: 2px solid #000;\">Entry No.</th>
						<th width=\"27.5%\" class=\"bold\" style=\"border-top: 2px solid #000;\">Description of transaction</th>
						<th class=\"bold\" style=\"border-top: 2px solid #000;\">Particulars of payer</th>
						<th class=\"bold\" style=\"border-top: 2px solid #000;\">Invoice No.</th>
						<th width=\"12%\" class=\"bold\" style=\"border-top: 2px solid #000;\">Mode of x`, e.g. cash, cheque, interbank GIRO or others</th>
						<th width=\"12%\" class=\"bold\" style=\"border-top: 2px solid #000;\">Receipt ($)</th>
						<th width=\"12%\" class=\"bold\" style=\"border-top: 2px solid #000;\">Payment ($)</th>
						<th width=\"12%\" class=\"bold\" style=\"border-top: 2px solid #000;\">Balance ($)</th>
					</tr>
				</thead>";
				foreach($entries as $k=>$r) {
				$html .= "
					<tr nobr=\"true\" class=\"$class\">
						<td width=\"7.5%\">{$r['date']}</td>
						<td width=\"7.5%\">{$r['voucher_number']}</td>
						<td width=\"27.5%\">{$r['ledger']}</td>
						<td>{$r['payer_particulars']}</td>
						<td width=\"17.5%\"> {$r['account_number']}</td>
						<td>{$r['payment_type']}</td>
						<td>{$r['receipt']}</td>
						<td>{$r['payment']}</td>
						<td>{$r['balance']}</td>
					</tr>";
				}
				$html .= "
			</table>
		</body>
		</html>
";
		//die($html);
		return $html;
	}
	
	function mpdf($destination, $html)
	{
		//die($html);
		//die($destination);
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		include(BASEPATH."/lib/MPDF53/mpdf.php");
	
		$mpdf=new mPDF(
			'c' , 
			'A4-L', 
			0,     // font size - default 0
			'',    // default font family
			15,    // margin_left
			15,    // margin right
			10,    // margin top
			10,    // margin bottom
			9,     // margin header
			9      // margin footer
		); 
		
		$mpdf->SetAuthor('Loan Application');
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
		$mpdf->setFooter('{PAGENO} of {nb}');
	
		$mpdf->WriteHTML($html);
	
		$mpdf->Output($destination , 'I');
	}
	
	function microtime_float()
	{
		list($usec, $sec) = explode(" ", microtime());
		return ((float)$usec + (float)$sec);
	}


}
//End
