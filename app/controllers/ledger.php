<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	ledger Module
	
*/
class ledger extends form
{
	function __construct()
	{
		parent::form('ledgers');
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'name', 
							'type' => array('class' => 'auto', 'distinction'=>'true'), 
							'transactions' => array('class' => 'auto'), 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'l.*',
												'type' => 'lt.name', 
												'transactions' => "(SELECT COUNT(id) FROM vouchers WHERE (ledger_id = l.id OR book_ledger_id = l.id) and deleted = 0)", 
												) ,
									
								'from' => "ledgers l ",
								'master' => 'l', 
								'join'=>array(
									'ledger_types lt ON l.ledger_type_id=lt.id'
									), 
								'where' => array("borrower_id = '0' AND book_id = '0'"), 
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
									'ledger_type_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('ledger_type_id', 'ledger_types', 'id', 'name', 'name'), 
										'buttons'=>array(), 
										'label' => "Ledger Type", 
										'rules' => 'required'
									),
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('teacher' => 'ledger_id');
	}
	
	function edit()
	{
		$this->called_method = 'edit';
		
		// Utilities#init_input_fields
		$this->init_input_fields();
		
		$id = G('id');
		if($this->db->get_first("SELECT edit_disabled FROM ledgers WHERE id = '$id'"))
		{
			flash_message("error", "Cannot edit this ledger. Contact the developer.");
			goback();
			return false;
		}
		
		//Call the edit handler
		// Entry#_handler_edit
		$this->_handler_edit();
	}
	
	function general_ledger($opening_date, $closing_date)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		$data['opening_date'] = showdate($opening_date, get_option('date_display_format' , '%d-%b-%Y'));
		$data['closing_date'] = showdate($closing_date, get_option('date_display_format' , '%d-%b-%Y'));

		$ledger = $this->db->mres(G('ledger'));
		$mode = $this->db->mres(G('mode'));
		
		
		//$ledger_id_clause = "AND (SELECT borrower_id FROM ledgers WHERE id = v.ledger_id) != ''";
		if($ledger)
		{
			if($ledger == 'Trade Debtors')
			{
				$ledger_id_clause = "AND (SELECT borrower_id FROM ledgers WHERE id = v.ledger_id) != ''";
				$book_ledger_id_clause = "AND (SELECT borrower_id FROM ledgers WHERE id = v1.book_ledger_id) != ''";
			}
			else
			{
				$ledger_id_clause = "AND (SELECT name FROM ledgers WHERE id = v.ledger_id) = '$ledger'";
				$book_ledger_id_clause = "AND (SELECT name FROM ledgers WHERE id = v1.book_ledger_id) = '$ledger'";
			}
		}
		
		//why does the sql loop vouchers twice ? General ledger shows a transaction from the perspective of both the ledgers involved so need to loop twice - basic double entry rule of accounting.
		//why does first part ignore 'T' entry_mode ? Book transfers (T) already have 2 entries for each transaction - so no need to loop twice for them
		//why does second part ignore '0' book_id ? - 
		//14042016 - book_id != '0' replaced with entry_mode != 'M' because potentialold had some entries where M entries had book_id, and book_id != 0 was probably done to ignore M entries, so directly used M instead of book_id to filter out those entries. Let's see how it goes.
		//27042016 - entry_mode != M -> A was added to be ignored as well in the second part of the SQL because account transfers were appearing twice for AKB. The entries in AKB have 0 book_id for everything and M entry_mode for everything as well.
		$sql = "
		SELECT v.id, date, transaction_type, 
		(SELECT IF(ledger_type_id = '1' AND borrower_id != '0', 'Trade Debtors', name) FROM ledgers WHERE id = v.ledger_id) as ledger, 
		(SELECT IF(ledger_type_id = '1' AND borrower_id != '0', 'Trade Debtors', name) FROM ledgers WHERE id = v.book_ledger_id) as account, 
		CASE pay_type WHEN 'D' THEN CONCAT('Account No. ', account_number, ' ', b.name) WHEN 'R' THEN (SELECT CONCAT('Account No. ', account_number, ' Receipt No. ', receipt_number, ' - ', b.name) FROM repayments WHERE id = v.reference_number) WHEN 'O' THEN v.narration END as description, 
		round(IF(transaction_type='R', amount, ''), 2) as credit,
		round(IF(transaction_type='P', amount, ''), 2) as debit 
		FROM vouchers v 
		LEFT JOIN borrowers b ON v.borrower_id = b.id 
		WHERE date BETWEEN '$opening_date' AND '$closing_date' AND entry_mode NOT IN('T') $ledger_id_clause and v.deleted = 0 AND cheque_dishonour = '0'
		
		UNION
		
		SELECT v1.id, date, transaction_type, 
		(SELECT IF(ledger_type_id = '1' AND borrower_id != '0', 'Trade Debtors', name) FROM ledgers WHERE id = v1.book_ledger_id) as ledger, 
		(SELECT IF(ledger_type_id = '1' AND borrower_id != '0', 'Trade Debtors', name) FROM ledgers WHERE id = v1.ledger_id) as account, 
		CASE pay_type WHEN 'D' THEN CONCAT('Account No. ', account_number, ' ', b1.name) WHEN 'R' THEN (SELECT CONCAT('Account No. ', account_number, ' Receipt No. ', receipt_number, ' - ', b1.name) FROM repayments WHERE id = v1.reference_number) WHEN 'O' THEN v1.narration END as description, 
		round(IF(transaction_type='P', amount, ''), 2) as credit, 
		round(IF(transaction_type='R', amount, ''), 2) as debit
		FROM vouchers v1 
		LEFT JOIN borrowers b1 ON v1.borrower_id = b1.id 
		WHERE date BETWEEN '$opening_date' AND '$closing_date' AND entry_mode NOT IN ('M', 'A') $book_ledger_id_clause and v1.deleted = 0 AND cheque_dishonour = '0'
		ORDER BY ledger, date;
		";
		// echo $sql."<br />";
		//die($sql);
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data['entries'][$r['ledger']][] = $r;
			}
		}
		
		#Opening balances of ALL ledgers as on opening date
		$start_date = get_option("opening_date");

		$sql = "
		SELECT ledger, debit, credit, balance FROM 
		(SELECT 
			(SELECT IF(ledger_type_id != '1', name, 'Trade Debtors') FROM ledgers WHERE id = v.ledger_id) as ledger, 
			round(SUM(IF(transaction_type='R', amount, '')), 2) as credit,
			round(SUM(IF(transaction_type='P', amount, '')), 2) as debit, 
			round(SUM(IF(transaction_type='P', amount, '')), 2) - round(SUM(IF(transaction_type='R', amount, '')), 2) as balance 
		FROM vouchers v 
		WHERE date >= '$start_date' AND date < '$opening_date' AND entry_mode NOT IN('T') $ledger_id_clause and v.deleted = 0 AND cheque_dishonour = '0'
		GROUP BY ledger
		
		UNION 
		
		SELECT 
			(SELECT IF(ledger_type_id != '1', name, 'Trade Debtors') FROM ledgers WHERE id = v1.book_ledger_id) as ledger, 
			round(SUM(IF(transaction_type='P', amount, '')), 2) as credit, 
			round(SUM(IF(transaction_type='R', amount, '')), 2) as debit,
			round(SUM(IF(transaction_type='R', amount, '')), 2) - round(SUM(IF(transaction_type='P', amount, '')), 2) as balance 
		FROM vouchers v1 WHERE date >= '$start_date' AND date < '$opening_date' AND entry_mode NOT IN ('M', 'A')  and v1.deleted = 0 AND cheque_dishonour = '0'
		GROUP BY ledger) as t
		GROUP BY ledger
		";
		//echo $sql."<br />";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$start_balance = $this->db->get_first("SELECT opening_balance FROM books WHERE name = '{$r['ledger']}'");
				$opening_balance = $r['balance'] + $start_balance;
				if($opening_balance > 0)
					$data['opening_balances'][$r['ledger']]['Debit'] = abs($opening_balance);
				else 
					$data['opening_balances'][$r['ledger']]['Credit'] = abs($opening_balance);
				$start_balance = 0;
			}
		}
		//add balances for books if missed by looping over books instead of vouchers
		$result = $this->db->query("SELECT name, opening_balance FROM books");
		while($r = mysqli_fetch_assoc($result))
		{
			//echo $r['name']." ".$r['opening_balance']."<br />";
			if($data['opening_balances'][$r['name']]['Debit'] == 0 && $data['opening_balances'][$r['name']]['Credit'] == 0)
			{
				$opening_balance = $r['opening_balance'];
				if($opening_balance > 0)
					$data['opening_balances'][$r['name']]['Debit'] = abs($opening_balance);
				else 
					$data['opening_balances'][$r['name']]['Credit'] = abs($opening_balance);
			}
		}
		//print_r($data['opening_balances']);

		$data['lender_name'] = get_option("lender_name");
		if($mode=='excel'){
			//print "<pre>";print_r($data);die();
			$this->dump_excel($data);
		}else{
			$html = $this->load->view("pdf/general_ledger", $data, true);
			die($html);
		
		}
	}
	function dump_excel($data)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		//print_r($data);
		//die();
		$opening_balances=$data['opening_balances'];
		
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		
		$excel = new PHPExcel();
		$sheet = $excel->getActiveSheet();
		
		
		$counter = 3;
		foreach($data['entries'] as $l=>$v)
		{
			
			$sheet->setCellValue("A$counter", " ");
			$sheet->setCellValue("B$counter", " ");
			$sheet->setCellValue("C$counter", $l);
			$sheet->setCellValue("D$counter", " ");
			$sheet->setCellValue("E$counter", " ");
			$sheet->setCellValue("F$counter", " ");
			
			//$sheet->mergeCells("A$counter:F$counter");
			$counter++;
			
			$sheet->setCellValue("A$counter", "S.No");
			$sheet->setCellValue("B$counter", "Date");
			$sheet->setCellValue("C$counter", "Account");
			$sheet->setCellValue("D$counter", "Debit ($)	");
			$sheet->setCellValue("E$counter", "Credit ($)");
			$sheet->setCellValue("F$counter", "Balance ($)");
			$counter++;
		
			$debit_total = 0;
			$credit_total = 0;
			$debit_closing = 0;
			$credit_closing = 0;
			$sno = 0;
			
			/*
			$sheet->setCellValue("A$counter", " ");
			$sheet->setCellValue("B$counter", " ");
			$sheet->setCellValue("C$counter", $k);
			$sheet->setCellValue("D$counter", " ");
			$sheet->setCellValue("E$counter", " ");
			$sheet->setCellValue("F$counter",  " ");
			*/
		
			
			
			
			$sheet->setCellValue("A$counter", '');
			$sheet->setCellValue("B$counter", '');
			$sheet->setCellValue("C$counter", 'Opening Balance');
			$sheet->setCellValue("D$counter", $opening_balances[$l]['Debit']);
			$sheet->setCellValue("E$counter", $opening_balances[$l]['Credit']);
			$sheet->setCellValue("F$counter", '');
			$counter++;
			
			foreach($v as $k=>$r){
				$debit_total += $r['debit'];
				$credit_total += $r['credit'];
				$sno++;
				if($r['debit'] > 0){
				}else{
					$r['debit']='';
				}
				if($r['credit'] > 0){
				}else{
					$r['credit']='';
				}
				
				$sheet->setCellValue("A$counter", $sno);
				$sheet->setCellValue("B$counter", showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y')));
				$sheet->setCellValue("C$counter", $r['account'].'-'. $r['description']);
				$sheet->setCellValue("D$counter", $r['debit']);
				$sheet->setCellValue("E$counter", $r['credit']);
				$sheet->setCellValue("F$counter", $r['balance']);
				$counter++;
			}
			$debit_total += $opening_balances[$l]['Debit'];
			$credit_total += $opening_balances[$l]['Credit'];
					
			$closing_balance = round($debit_total - $credit_total, 2);
			if($closing_balance > 0) $debit_closing = abs($closing_balance);
			else $credit_closing = abs($closing_balance);
			
			
			$sheet->setCellValue("A$counter", '');
			$sheet->setCellValue("B$counter", '');
			$sheet->setCellValue("C$counter", 'Totals');
			$sheet->setCellValue("D$counter", $debit_total);
			$sheet->setCellValue("E$counter", $credit_total);
			$sheet->setCellValue("F$counter", '');
			$counter++;
			
			$sheet->setCellValue("A$counter", '');
			$sheet->setCellValue("B$counter", '');
			$sheet->setCellValue("C$counter", 'Closing Balance');
			$sheet->setCellValue("D$counter", $debit_closing);
			$sheet->setCellValue("E$counter", $credit_closing);
			$sheet->setCellValue("F$counter", '');
			$counter++;
			$counter++;
			
			
			
		}
		$lender_name = get_option("lender_name");
		$sheet->setCellValue("C1", $lender_name);
		//$sheet->mergeCells("A1:F1");
		$sheet->setCellValue("C2", "From {$data['opening_date']} to {$data['closing_date']}");
		//$sheet->mergeCells("A2:F2");
		/*
		$excel->getActiveSheet()->getStyle("A1:AZ$counter")->getFont()->setSize(10);
		$excel->getActiveSheet()->getStyle("A2:AZ2")->getFont()->getColor()->setARGB('FF466B9E');
		$excel->getActiveSheet()->getStyle("A1:AZ3")->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle("A4:AZ$counter")->getFont()->setBold(false);
		*/
		//$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$writer = PHPExcel_IOFactory::createWriter($excel, 'CSV');
		
		$write_path = "files/General Ledger.csv";
		$writer->save($write_path);
		
		$file = $write_path;
		
		if (file_exists($file)) {
			header('Content-Description: File Transfer');
			header('Content-Type: application/vnd.ms-excel');
			header('Content-Disposition: attachment; filename='.basename($file));
			header('Content-Transfer-Encoding: binary');
			header('Expires: 0');
			header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
			header('Pragma: public');
			header('Content-Length: ' . filesize($file));
			ob_clean();
			flush();
			readfile($file);
			exit;
		}
		else
		{
			die("$file doesn't exist");
		}
	}
		
	function do_before_delete($id)
	{
		$ledger_name = $this->db->get_first("SELECT name FROM ledgers l WHERE id = '$id'");
		$voucher_count = $this->db->get_first("SELECT COUNT(id) FROM vouchers WHERE (ledger_id = '$id' OR book_ledger_id = '$id') and deleted = 0");
		if($voucher_count > 0)
		{
			$flash_message = "$ledger_name has $voucher_count voucher entries, hence it cannot be deleted.";
			flash_message("error", $flash_message);
			goback();
		}
	}
}
//End
