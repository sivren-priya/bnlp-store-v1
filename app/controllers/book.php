<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	book Module
	
*/
class book extends form
{
	function __construct()
	{
		parent::form('books');
		load_helper("loan");
		
		define('AJAX', false);
		
		/* Remove Delete menu */
	/*	$this->set_config('disable_add', 1); */
		$this->bulk_action['delete'] = null;
		
		/*
		The book module has a field called 'Bank' used at many places. Bank is being used for enabled/disabled.
		The type of the book is set using the 'type' field.
		This is coming from the previous software and is not changed now as its related to complex modules and unecessary to correct.
		*/
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'name', 
							'Bank' => array('class' => 'auto', 'type' => 'boolean', 'label' => 'Enabled'), 
							'type' => array('class' => 'auto'), 
							'agent' => array('class' => 'auto'), 
							'balance' => array('class' => 'auto'), 
							);
		$this->set_view_fields($view_fields);
		
		$where_clause = get_agent_books();
		
		//book alias added by pkd
		if($where_clause) $where_clause = " b.$where_clause";
		
		if(SYSTEM == "sands" && !is_admin() && !is_root())
		{
			if($where_clause) $where_clause .= "AND b.id != '8'";
			else $where_clause = "b.id != '8'";
		}
		
		$current_date = date("Y-m-d");
		$starting_date = get_option("opening_date");
		$this->view_code = array(
								'select' => array(
												'b.*',
												'agent' => 'ag.name', 
												'balance' => "b.opening_balance + (SELECT IFNULL(SUM(amount), 0) FROM vouchers v WHERE book_id = b.id AND transaction_type='R' AND entry_mode != 'M' AND date <= '$current_date' AND date >= '$starting_date' AND cheque_dishonour != '1' AND v.deleted = 0) - (SELECT IFNULL(SUM(amount), 0) FROM vouchers v WHERE book_id = b.id AND transaction_type='P' AND entry_mode != 'M' AND date <= '$current_date' AND date >= '$starting_date' AND cheque_dishonour != '1' AND v.deleted = 0)", 
												) ,
									
								'from' => "books b ",
								'join' => array(
									'agents ag ON b.agent_id = ag.id', 
								), 
								'master' => 'b', 
								'where' => array($where_clause), 
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
									'opening_balance' => array('_type' => 'numeric'),
									'Bank' => array('type' => 'boolean', 'label' => 'Enabled'),
									'type' => array(
										'type'=>'list', 
										'data_set'=>array('cash' => 'Cash', 'bank' => 'Bank'), 
									), 
									'agent_id' => array(
										'has_first' => array('0', 'None'), 
										'type'=>'dropdown', 
										'dropdowndata'=>array('agent_id', 'agents', 'id', 'name', 'id'), 
										'buttons'=>array(), 
										'label' => 'Assign to Agent'
									)
								)
							)
						);
		$this->set_input_fields($input_fields);
	}
	
	function process_data_set()
	{
		//$this->data_set['Bank'] = "1";
	}
	
	function _process_view_data()
	{
		$starting_date = get_option("opening_date");
		$current_date = date("Y-m-d");
		foreach($this->rset as &$row)
		{
			$payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v WHERE book_id = '{$row['id']}' AND transaction_type='P' AND entry_mode != 'M' AND date <= '$current_date' AND date >= '$starting_date' AND cheque_dishonour != '1' AND v.deleted = 0");
			$receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v WHERE book_id = '{$row['id']}' AND transaction_type='R' AND entry_mode != 'M' AND date <= '$current_date' AND date >= '$starting_date' AND cheque_dishonour != '1' AND v.deleted = 0");
			$row['balance'] = $row['opening_balance'] + $receipts - $payments;
		}
		
		$this->__call('process_view_data');
	}
	
	function do_after_insert($id)
	{
		$book = $this->get_input('name');
		$sql = "INSERT INTO ledgers(name, ledger_type_id, book_id) VALUES('$book', '4', '$id')";
		if(!$this->db->query($sql))
		{
			flash_message("error", "Failed to create ledger entry for the book");
		}
	}
	
	function do_after_update($id)
	{
		$book = $this->get_input('name');
		$sql = "UPDATE ledgers SET name = '$book' WHERE book_id = '$id'";
		if(!$this->db->query($sql))
		{
			flash_message("error", "Failed to update ledger entry for the book");
		}
	}
	
	function print_book($id, $opening_date, $closing_date, $type = "")
	{
		$content = $this->pdf_content($id, $opening_date, $closing_date, $type);
		if($type == "html") die($content);
		else if($type == "excel")
		{
			$this->dump_excel($content);
		}
		else
		{
			$pdf_report_url = HOMEPATH."/files/form2/form2-".time().".pdf";
			$this->mpdf($pdf_report_url, $content);
		}
	}
	
	function dump_excel($data)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		//print_r($data);
		//die();
		
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		
		$excel = new PHPExcel();
		$sheet = $excel->getActiveSheet();
		
		$sheet->setCellValue("A3", "Date");
		$sheet->setCellValue("B3", "Receipt No.");
		$sheet->setCellValue("C3", "Loan Account Number");
		$sheet->setCellValue("D3", "Description of transaction");
		$sheet->setCellValue("E3", "Mode of payment, e.g. cash, cheque, interbank GIRO");
		$sheet->setCellValue("F3", "Receipt ($)");
		$sheet->setCellValue("G3", "Payment ($)");
		$sheet->setCellValue("H3", "Balance ($)");
		
		$counter = 4;
		foreach($data['entries'] as $k=>$r)
		{
			$sheet->setCellValue("A$counter", $r['date']);
			$sheet->setCellValue("B$counter", $r['receipt_number']);
			$sheet->setCellValue("C$counter", $r['account_number']);
			$sheet->setCellValue("D$counter", $r['ledger']);
			$sheet->setCellValue("E$counter", $r['payment_mode']);
			$sheet->setCellValue("F$counter", $r['receipt']);
			$sheet->setCellValue("G$counter", $r['payment']);
			$sheet->setCellValue("H$counter", $r['balance']);
			
			$counter++;
		}
		$lender_name = get_option("lender_name");
		$sheet->setCellValue("A1", $lender_name);
		$sheet->mergeCells("A1:H1");
		$sheet->setCellValue("A2", "{$data['book_name']} Report From {$data['opening_date']} to {$data['closing_date']}");
		$sheet->mergeCells("A2:H2");
		
		$excel->getActiveSheet()->getStyle("A1:AZ$counter")->getFont()->setSize(10);
		$excel->getActiveSheet()->getStyle("A2:AZ2")->getFont()->getColor()->setARGB('FF466B9E');
		$excel->getActiveSheet()->getStyle("A1:AZ3")->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle("A4:AZ$counter")->getFont()->setBold(false);
		
		$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$write_path = "files/Book Report.xls";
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
	
	function pdf_content($id, $opening_date, $closing_date, $type = "")
	{
		$book_name = $this->db->get_first("SELECT name FROM books WHERE id = '$id'");
		$starting_date = get_option("opening_date");
	
		//Balance at the beginning of time
		$starting_balance = $this->db->get_first("SELECT opening_balance FROM books WHERE id='$id'");
		//Transactions
		$receipts = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id WHERE transaction_type='R' AND entry_mode != 'M' AND v.book_id = '$id' AND cheque_dishonour != '1' AND date < '$opening_date' AND date >= '$starting_date' AND v.deleted = 0");
		//echo "SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id WHERE transaction_type='R' AND entry_mode != 'M' AND v.book_id = '$id' AND cheque_dishonour != '1' AND date < '$opening_date' AND date >= '$starting_date'";
		$payments = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id WHERE transaction_type='P' AND entry_mode != 'M' AND v.book_id = '$id' AND cheque_dishonour != '1' AND date < '$opening_date' AND date >= '$starting_date' AND v.deleted = 0");
		//echo "SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id WHERE transaction_type='P' AND entry_mode != 'M' AND v.book_id = '$id' AND cheque_dishonour != '1' AND date < '$opening_date' AND date >= '$starting_date'";
		//Final opening balance for the time span
		$opening_balance = round($starting_balance + $receipts - $payments, 2);
		//die("$starting_balance + $receipts - $payments = $opening_balance");
		
		$balance = $opening_balance;
		$first_entry = array(
					'date' => "", 
					'VoucherNo' => "", 
					'ledger' => "", 
					'payer_particulars' => "", 
					'payment_mode' => "Opening Balance", 
					'balance' => "", 
				);
		if($opening_balance >= 0) $first_entry['receipt'] = $opening_balance;
		else $first_entry['payment'] = $opening_balance*-1;
		$entries[] = $first_entry;
		
		//Query
		$sql = "
		SELECT v.date, v.voucher_number as entry_number, 
		(SELECT IF(r.receipt_number = '' , '', r.receipt_number) FROM repayments r WHERE v.reference_number=r.id AND v.pay_type = 'R') as receipt_number,
		v.account_number, v.narration, 
		IF(b.id != '', CONCAT(l.name, ' [', account_number, ']'), l.name) as ledger , 
		'' as mode_of_payment , 
		IF(transaction_type = 'R', amount, '') as receipt , 
		IF(transaction_type = 'P', amount, '') as payment 
		
		FROM vouchers v 
		LEFT JOIN ledgers l ON v.ledger_id=l.id 
		LEFT JOIN borrowers b ON l.borrower_id=b.id 
		
		WHERE v.book_id = '$id' AND ( v.date >= '$opening_date' ) AND ( v.date <= '$closing_date' ) AND date >= '$starting_date' AND entry_mode != 'M' AND cheque_dishonour != '1' AND v.deleted = 0
		ORDER BY v.date, v.id ASC
		";
		if(get_option("lender_name") == 'SU CREDIT PTE LTD'){
			$sql = "
			SELECT v.date, v.voucher_number as entry_number, 
			(SELECT IF(r.receipt_number = '' , '', r.receipt_number) FROM repayments r WHERE v.reference_number=r.id AND v.pay_type = 'R') as receipt_number,
			v.account_number, v.narration, 
			IF(b.id != '', CONCAT(l.name, ' [', account_number, ']'), l.name) as ledger , 
			'' as mode_of_payment , 
			IF(transaction_type = 'R', amount, '') as receipt , 
			IF(transaction_type = 'P', amount, '') as payment 
			
			FROM vouchers v 
			LEFT JOIN ledgers l ON v.ledger_id=l.id 
			LEFT JOIN borrowers b ON l.borrower_id=b.id 
			
			WHERE v.book_id = '$id' AND ( v.date >= '$opening_date' ) AND ( v.date <= '$closing_date' ) AND date >= '$starting_date' AND entry_mode != 'M' AND cheque_dishonour != '1' AND v.deleted = 0
			ORDER BY v.date, v.id ASC
			";
			
		}
		
		//die($sql);
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$balance += $r['receipt']-$r['payment'];
				$r['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
				
				$entries[] = array(
					'date' => $r['date'], 
					'entry_number' => $r['entry_number'], 
					'receipt_number' => $r['receipt_number'], 
					'account_number' => $r['account_number'], 
					'ledger' => $r['ledger']." - ".$r['narration'], 
					'payment_mode' => $r['mode_of_payment'], 
					'receipt' => round($r['receipt'], 2), 
					'payment' => round($r['payment'], 2), 
					'balance' => round($balance, 2), 
				);
				
				$total_receipts += $r['receipt'];
				$total_payments += $r['payment'];
			}
			$total_entry = array(
				'date' => "", 
				'entry_number' => "", 
				'receipt_number' => '',
				'account_number' => $r['account_number'], 
				'ledger' => "", 
				'payment_mode' => "Total", 
				'receipt' => $total_receipts,  
				'payment' => $total_payments, 
				'balance' => "", 
			);
			if($opening_balance >= 0) $total_entry['receipt'] += abs(round($opening_balance, 2));
			else $total_entry['payment'] += abs(round($opening_balance, 2));
			
			$total_entry['receipt'] = $total_entry['receipt'];
			$total_entry['payment'] = $total_entry['payment'];
			$entries[] = $total_entry;
			
			$array = array(
				'account_number' => $r['account_number'], 
				'payment_mode' => "Closing Balance", 
			);
			if($balance > 0) $array['receipt'] = abs(round($balance, 2));
			else $array['payment'] = abs(round($balance, 2));
			$entries[] = $array;
			
		}
		$data['lender_name'] = get_option("lender_name");
		$data['opening_date'] = $opening_date;
		$data['closing_date'] = $closing_date;
		$data['book_name'] = $book_name;
		$data['entries'] = $entries;
		
		if($type == "excel")
		{
			return $data;
		}
		else
		{
			$html = $this->load->view("pdf/book", $data, true);
			//die($html);
			return $html;
		}
	}
	
	function mpdf($destination, $html)
	{
		//die($html);
		//die($destination);
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		include(BASEPATH."/lib/MPDF53/mpdf.php");
	
		$mpdf=new mPDF('c' , 'A4-L'); 
		
		$mpdf->SetAuthor('Loan Application');
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
		$mpdf->setFooter('{PAGENO} of {nb}');
	
		$mpdf->WriteHTML($html);
	
		$mpdf->Output($destination , 'D');
	}
	
	function do_before_delete($id)
	{
		$book_name = $this->db->get_first("SELECT name FROM books WHERE id = '$id'");
		$voucher_count = $this->db->get_first("SELECT COUNT(id) FROM vouchers WHERE book_id = '$id' AND deleted = 0");
		$disbursement_count = $this->db->get_first("SELECT COUNT(d.id) FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.book_id = '$id' OR d.book_id1 = '$id' AND ap.deleted = 0");
		$repayment_count = $this->db->get_first("SELECT COUNT(id) FROM repayments WHERE book_id = '$id' AND deleted = 0");
		if($voucher_count || $disbursement_count || $repayment_count)
		{
			$flash_message = "$book_name has $voucher_count vouchers, $disbursement_count disbursements, $repayment_count repayments hence it cannot be deleted.";
			flash_message("error", $flash_message);
			goback();
		}
	}
	
	function do_after_delete($id)
	{
		if(!$this->db->query("DELETE FROM ledgers WHERE book_id = '$id'"))
		{
			$book_name = $this->db->get_first("SELECT name FROM books WHERE id = '$id'");
			flash_message("Ledger entry for $book_name could not be deleted.");
		}
	}
}
//End
