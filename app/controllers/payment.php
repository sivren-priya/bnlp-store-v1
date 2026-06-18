<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	payment Module
	
*/
class payment extends form
{
	function __construct()
	{
		parent::form('vouchers');
		load_helper("loan");
		
		define('AJAX', false);
		
		$this->context_menu['print_pdf'] = array('label' => 'Print Payment Voucher', 'link' => 'pdf?file=payment/print_pdf/{id}');
		$this->context_menu['document'] = array('label' => 'Document', 'link' => 'helper/file_download?path=files/payment/{document}');
		
		$view_fields = array( 
							'date' => array('class' => 'auto', 'type'=>'date'), 
							'book_ledger' => array('label'=>'Book', 'link'=>'payment/detailed_view/{id}', 'class' => 'auto'), 
							'ledger' => array('class' => 'auto'),
							'ledger_type' => array('class' => 'auto'),
							'narration', 
						//	'document' => array('link'=>'payment/detailed_view/{id}', 'class' => 'auto'),
							'document' => array('class' => 'auto'),
							'particulars', 
							'amount' => array('class' => 'auto', 'type'=>'currency'), 
							);
		$this->set_view_fields($view_fields);
		
		$agent_clause = get_agent_books();
		if($agent_clause) $agent_clause = " AND b.$agent_clause";//book alias added by pkd

		$this->view_code = array(
								'select' => array(
												'v.*',
												'ledger' => 'l.name', 
												'ledger_type' => 'lt.name', 
												'book_ledger' => 'l1.name', 
												) ,
									
								'from' => "vouchers v ",
								'master' => 'v', 
								'join' => array(
									'ledgers l ON v.ledger_id=l.id', 
									'ledgers l1 ON v.book_ledger_id=l1.id', 
									'ledger_types lt ON l.ledger_type_id = lt.id', 
									'books b ON v.book_id = b.id', 
									), 
								'where' => array("entry_mode='P' AND pay_type='O' $agent_clause and v.deleted = 0"), 
								);
		
		$input_fields = array(
							array(
								array(
									'date' => array('type' => 'date', 'rules' => 'required'),
									//'number' => array('label' => 'Receipt Number'), 
									/*
									'book_ledger_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('book_ledger_id', 'ledgers', 'id', 'name', 'name'), 
										'label'=>'Book', 
										'module'=>'book', 
										'class'=>'book', 
										'where'=>"ledger_type_id = '4' AND book_id != '0'", 
									),*/
									'book_ledger_id' => array(
										'type' => 'list', 
										'data_set' => $this->book_ledgers() ,
										'label'=>'Book', 
										'rules' => 'required', 
									), 
									'ledger_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('ledger_id', 'ledgers', 'id', 'name', 'name'), 
										'label'=>'Account', 
										'module'=>'ledger', 
										'class'=>'ledger', 
										'where'=>"borrower_id = '0' AND book_id = '0'", 
										'rules' => 'required', 
									),
									'document' => array(
										'type' => 'file',
										'file_type' => 'jpg|jpeg|png|csv|doc|docx|xls|xlsx|pdf',
										'max_size' => 2048 ,
										'save_location' => 'files/payment',
										'width' => 'full',
										'get_name' => array($this, 'get_document_name'),
									),
									'amount' => array(
										//'type' => 'numeric'
										'rules' => 'required', 
									),
									'narration' => array('type' => 'multitext'), 
								), 
								'Transaction Information' => array(
									'payment_type_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('payment_type_id', 'payment_types', 'id', 'name', 'name'), 
										'label'=>'Payment Type', 
										//'rules' => 'required', 
									),
									'transaction_number' => array('label' => 'Transaction No.'), 
									'particulars' => array('type' => 'multitext')
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('teacher' => 'payment_id');

		$dir = HOMEPATH."/files/payment";
		if(!is_dir($dir))
		{
			mkdir($dir, 0777);
			chmod($dir, 0777);
		}
	}

	function validate_input()
	{
		if($this->called_method == "edit" || $this->called_method == "add")
		{
			if(!month_check_for_date($this->get_input('date')))
			{
				$this->validation_errors['date'] = "Cannot use the date you have specified. The date is locked for any entry.";
				return false;
			}

			$book_ledger_id = $this->get_input("book_ledger_id");
			$ledger_id = $this->get_input("ledger_id");
			$book = $this->db->get_first("SELECT name FROM ledgers WHERE id = '$book_ledger_id'");
			$book_id = $this->db->get_first("SELECT book_id FROM ledgers WHERE id = '$book_ledger_id'");
			
			$account = $this->db->get_first("SELECT name FROM ledgers WHERE id = '$ledger_id'");
			if($account == "Bad Debt Expense" && $book != "Bad Debt Book")
			{
				$this->validation_errors['book_ledger_id'] = "Payments to Bad Debt Expense account can only be done through Bad Debt Book.";
				return false;
			}
			if($account == "Goodwill Expense" && $book != "Goodwill Book")
			{
				$this->validation_errors['book_ledger_id'] = "Payments to Goodwill Expense account can only be done through Goodwill Book.";
				return false;
			}
			if($book == "Bad Debt Book" && $account != "Bad Debt Expense")
			{
				$this->validation_errors['ledger_id'] = "Payments from Bad Debt Book can only go to Bad Debt Expense account.";
				return false;
			}
			if($book == "Goodwill Book" && $account != "Goodwill Expense")
			{
				$this->validation_errors['ledger_id'] = "Payments from Goodwill Book can only go to Goodwill Expense account.";
				return false;
			}
			/*
			if(get_option('enable_negative_cash_check')){
				$balance = $this->db->get_first("SELECT  b.opening_balance + (SELECT IFNULL(SUM(amount), 0) FROM vouchers v WHERE book_id = b.id AND transaction_type='R' AND entry_mode != 'M' AND date <= '2019-03-29' AND date >= '2017-01-01' AND cheque_dishonour != '1' AND v.deleted = 0) - (SELECT IFNULL(SUM(amount), 0) FROM vouchers v WHERE book_id = b.id AND transaction_type='P' AND entry_mode != 'M'  AND cheque_dishonour != '1' AND v.deleted = 0) as balance FROM books b where b.id='".$book_id."'");
				if($balance < P('amount')){
					$this->validation_errors['book_ledger_id'] = "Payment amount(".P('amount').") is greater than available book balance(".$balance.").";
					return false;
				}
			}
			*/

		}
			
		return $this->__call('validate_input');
	}
	
	function process_data_set()
	{
		//Txn type = Payment = P
		//Pay Type = O (Other/Non-loan related)
		$this->data_set['transaction_type'] = "P";
		$this->data_set['pay_type'] = "O";
		$this->data_set['entry_mode'] = "P";
		
		$book_ledger_id = $this->get_input('book_ledger_id');
		
		$this->data_set['book_id'] = $book_id = $this->db->get_first("SELECT b.id FROM ledgers l LEFT JOIN books b ON l.book_id = b.id WHERE l.id ='$book_ledger_id'");
		$this->data_set['reference_number'] = 0; //Its 0 for non-loan txns
		$this->data_set['entry_id'] = 0; //Entry_id is deprecated
		$this->data_set['voucher_number'] = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1;
	}
	
	function get_document_name( $properties )
	{
		$filename=$properties['name'];
		$ext=strrchr($filename, '.');
		return md5($properties['name'].rand().date()).$ext;
	}

	function process_view_data()
	{
		foreach($this->rset as &$row)
		{
			if($row['document']) $row['document'] = "<a href='".BASEURL."files/payment/{$row['document']}' class=\"simple\" />".$row['document']."</a>";
			else $row['document'] = "";
		}
		$this->__call('process_view_data');
	}

	function do_after_insert($id)
	{
		$book_ledger_id = $this->get_input('book_ledger_id');
		$book_id = $this->db->get_first("SELECT b.id FROM books b LEFT JOIN ledgers l ON l.book_id = b.id WHERE l.id ='$book_ledger_id'");
		
		$this->db->query("UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id'");
	}
	
	function book_ledgers()
	{
		$agent_clause = get_agent_books();
		if($agent_clause) $agent_clause = " AND $agent_clause";
		
		$sql = "SELECT l.id as id, l.name as name 
		
		FROM ledgers l 
		LEFT JOIN books b ON l.book_id = b.id
		
		WHERE b.Bank = '1' AND l.book_id != '0' $agent_clause

		ORDER BY b.name";
		//echo $sql."<br /><br />";
		$query = $this->db->query($sql);
		//$data[''] = "Select";
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$data[$r['id']] = $r['name'];
			}
		}
		return $data;
	}
	
	function edit()
	{
		$this->called_method = 'edit';
		
		$this->init_input_fields();
		
		$id = G('id');
		$this->load->helper("loan");
		quarter_check("vouchers", $id); daily_check("vouchers", $id);
		
		$this->_handler_edit();
	}
	function do_before_delete($id)
	{
		$this->load->helper("loan");
		quarter_check("vouchers", $id); daily_check("vouchers", $id);
	}
	
	function print_pdf($id)
	{
		$html = $this->pdf_content($id);
		$destination = "files/payments/{$id}.pdf";
		$this->mpdf($destination, $html, 'portrait');
	}

	function pdf_content($id)
	{
		$this->load->helper("letter_head");
		$id = $this->db->mres($id);
		
		$sql = "
		SELECT l.name as ledger, l2.name as book_ledger, pt.name as payment_type, v.* 
		FROM vouchers v 
		LEFT JOIN ledgers l ON v.ledger_id = l.id 
		LEFT JOIN ledgers l2 ON v.book_ledger_id = l2.id 
		LEFT JOIN payment_types pt ON v.payment_type_id = pt.id 
		WHERE v.id = '$id' and v.deleted = 0";
		//die($sql);
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			
			//Reciept Details
			$voucher_number = $r['voucher_number'];
			$date = showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y'));
			$ledger = $r['ledger'];
			$transaction_number = $r['transaction_number'];
			$narration = $r['narration'];
			$payment_type = $r['payment_type'];
			$amount = $r['amount'];
		}
		
		$letter_head = letter_head();
		
		if($this->db->get_first("SELECT id FROM repayments WHERE id = '$id' AND outstanding_principal = 0 AND principal != 0"))
		{
			$final_settlement_notice = "<strong style=\"font-size: 12pt;\">This is the final and full settlement of the above loan</strong>";
		}
		
		
		$html = "
		<style>
			* {font-size: 10pt;}
		
			table {width: 100%;}
			table td {vertical-align: top;}
		
			.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
			.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
			.listing th {width: 200px; text-align: left;font-weight: bold;}
			.listing td {}
		
			h1 {text-align: center; font-size: 16pt; text-decoration: underline;}
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 10px; padding-bottom: 10px; font-size: 11pt;}
			.subject {border-top: 1px solid #000; border-bottom: 1px solid #000; text-decoration: none; text-align: left; padding: 5px;}
		
			.bold {font-weight: bold;}
			.underline {text-decoration: underline;}
			.align_center {text-align: center;}
			.align_left {text-align: left;}
			.align_right {text-align: right;}
			.bg_999 {background-color: #999;}
			.bg_ccc {background-color: #ccc;}
		
			.space{padding: 5px;}
		</style>
		$letter_head
		<h1 class='subject'>Payment Voucher</h1>
		<table cellpadding=\"5\">
			<tr>
				<td><span class=\"bold\">No.:</span> $voucher_number</td>
				<td><span class=\"bold\">Date:</span> $date</td>
			</tr>
			<tr>
				<td><span class=\"bold\">Paid To:</span> $ledger</td>
				<td><span class=\"bold\">Payment Type:</span> $payment_type</td>
			</tr>
			<tr>
				<td><span class=\"bold\">Transaction No.:</span> $transaction_number</td>
				<td><span class=\"bold\">Narration.:</span> $narration</td>
			</tr>
		</table>
		<br />
		<table class=\"listing\" cellpadding=\"5\">
			<tr>
				<td colspan=\"2\" class=\"bg_999\">Receipt Details</td>
			</tr>
			<tr>
				<th width=\"80%\">Amount:</th>
				<td>\$$amount</td>
			</tr>
		</table>
		$final_settlement_notice
		<br /><br />
		<table class=\"blank\">
			<tr>
				<td colspan=\"2\" class=\"align_left\">
				Received By
				<br /><br />
				________________________________
				</td>
				<td colspan=\"2\" class=\"align_right\">
				Issued By
				<br /><br />
				________________________________
				</td>
			</tr>
		</table>
";
		return $html;
	}
	
	function mpdf($destination, $html, $page_layout = 'landscape')
	{
		//die($html);
		//die($destination);
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		$pl = $page_layout == "landscape" ? "A4-L" : "A4";
		
		include(BASEPATH."/lib/MPDF53/mpdf.php");
	
		$mpdf=new mPDF('c' , $pl); 
		
		$mpdf->SetAuthor('Loan Application');
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
		$mpdf->setFooter('{PAGENO} of {nb}');
	
		$mpdf->WriteHTML($html);
	
		$mpdf->Output($destination , 'I');
		die();
	}

}
//End
