<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	book_transfer Module
	
*/
class book_transfer extends form
{
	function __construct()
	{
		parent::form('vouchers');
		load_helper("loan");
		
		define('AJAX', false);

		$this->context_menu['print_pdf'] = array('label' => 'Print', 'link' => 'book_transfer/print_pdf/{id}');
		
		$view_fields = array( 
							'date' => array('class' => 'auto', 'type'=>'date'), 
							'book_ledger' => array('label'=>'From', 'link'=>'book_transfer/detailed_view/{id}'), 
							'ledger' => array('label'=>'To', 'class' => 'auto'),
							'narration' => array('class' => 'auto'),
							'amount' => array('class' => 'auto', 'type'=>'currency'), 
							);
		$this->set_view_fields($view_fields);

		$agent_clause = get_agent_books();
		if($agent_clause){
			//book alias added by pkd
			//$agent_clause = " AND (b.$agent_clause OR b1.$agent_clause)";
			$agent_clause2=$agent_clause;
			$agent_clause2=str_replace('b.','b1.',$agent_clause2);
			
			$agent_clause = " AND (b.$agent_clause OR b1.$agent_clause2)";
		}	
		
		$this->view_code = array(
								'select' => array(
												'v.*',
												'ledger' => 'l.name', 
												'book_ledger' => 'l1.name', 
												) ,
									
								'from' => "vouchers v ",
								'master' => 'v', 
								'join' => array(
									'ledgers l ON v.ledger_id=l.id', 
									'ledgers l1 ON v.book_ledger_id=l1.id', 
									'books b ON b.id=l.book_id', 
									'books b1 ON b1.id=l1.book_id', 
									), 
								'where' => array("entry_mode='T' AND v.id = v.parent_voucher_id $agent_clause AND v.deleted = 0"), 
								);
		
		$input_fields = array(
							array(
								array(
									'date' => array('type' => 'date', 'rules' => 'required'),
									/*'book_ledger_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('book_ledger_id', 'ledgers', 'id', 'name', 'name'), 
										'label'=>'From', 
										'module'=>'ledger', 
										'class'=>'ledger', 
										'where'=>"ledger_type_id = '4' AND book_id != '0'", 
									),*/
									'book_ledger_id' => array(
										'type' => 'list', 
										'data_set' => $this->book_ledgers() ,
										'label'=>'From', 
										'rules' => 'required', 
									), 
									/*'ledger_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('ledger_id', 'ledgers', 'id', 'name', 'name'), 
										'label'=>'To', 
										'module'=>'ledger', 
										'class'=>'ledger', 
										'where'=>"ledger_type_id = '4' AND book_id != '0'", 
									),*/
									'ledger_id' => array(
										'type' => 'list', 
										'data_set' => $this->book_ledgers() ,
										'label'=>'To', 
										'rules' => 'required', 
									), 
									'amount' => array(
										//'type' => 'numeric'
									),
									'narration' => array('type' => 'multitext'), 
								), 
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('teacher' => 'book_transfer_id');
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
		}
			
		return $this->__call('validate_input');
	}
	
	function process_data_set()
	{
		//Txn type = Receipt = P
		//Pay Type = O (Other/Non-loan related)
		$this->data_set['transaction_type'] = "P";
		$this->data_set['pay_type'] = "O";
		$this->data_set['entry_mode'] = "T";
		
		$book_ledger_id = $this->get_input('book_ledger_id');
		$this->data_set['book_id'] = $book_id = $this->db->get_first("SELECT b.id FROM ledgers l LEFT JOIN books b ON l.book_id = b.id WHERE l.id ='$book_ledger_id'");
		
		$this->data_set['voucher_number'] = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1;
		
		$this->data_set['reference_number'] = 0; //Its 0 for non-loan txns
		$this->data_set['entry_id'] = 0; //Entry_id is deprecated
	}
	
	function do_after_insert($id)
	{
		#Increment the voucher number for the book
		$book_ledger_id = $this->get_input('book_ledger_id');
		$book_id = $this->db->get_first("SELECT b.id FROM books b LEFT JOIN ledgers l ON l.book_id = b.id WHERE l.id ='$book_ledger_id'");
		$this->db->query("UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id'");
		
		if($this->db->query("UPDATE vouchers SET parent_voucher_id = '$id' WHERE id = '$id'"))
		{
			$date = $this->get_input('date');
			$transaction_type = "R"; // Reverse of original entry
			$pay_type = "O";
			$amount = $this->get_input('amount');
			$narration = $this->get_input('narration');
			$entry_mode = ""; //Not sure what to put for now
			$ledger_id = $this->get_input('book_ledger_id'); //Reverse
			$book_ledger_id = $this->get_input('ledger_id'); //Reverse
			$parent_voucher_id = $id;
			$entry_mode = "T";
			$book_id = $this->db->get_first("SELECT b.id FROM ledgers l LEFT JOIN books b ON l.book_id = b.id WHERE l.id ='$book_ledger_id'");
			$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1;
			
			#Duplicate entry for account transfer in vouchers table
			//$sql = "INSERT INTO vouchers(date, voucher_number, transaction_type, pay_type, amount, narration, entry_mode, ledger_id, book_ledger_id, parent_voucher_id, book_id) VALUES('$date', '$voucher_number', '$transaction_type', '$pay_type', '$amount', '$narration', '$entry_mode', '$ledger_id', '$book_ledger_id', '$parent_voucher_id', '$book_id')";
			
			$insert_data = array(
				'date' => $date,
				'voucher_number' => $voucher_number,
				'transaction_type' => $transaction_type,
				'pay_type' => $pay_type,
				'amount' => $amount,
				'narration' => $narration,
				'entry_mode' => $entry_mode,
				'ledger_id' => $ledger_id,
				'book_ledger_id' => $book_ledger_id,
				'parent_voucher_id' => $parent_voucher_id,
				'book_id' => $book_id, 
			);
			
			if(!$this->db->insert("vouchers", $insert_data))
			{
				flash_message("error", "Could not create reverse entry - $sql");
			}
			else
			{
				#Increment the voucher number for the second book
				$book_id = $this->db->get_first("SELECT b.id FROM books b LEFT JOIN ledgers l ON l.book_id = b.id WHERE l.id ='$book_ledger_id'");
				$this->db->query("UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id'");
			}
		}
		else
		{
			flash_message("error", "Could not set parent transaction id for the account transfer entry");
		}
	}
	
	function do_before_update()
	{
		$id = $_GET['id'];
		
		#Reduce Max number of old banks used for both entry
		$old_ledger_id = $this->db->get_first("SELECT b.id FROM vouchers v LEFT JOIN ledgers l ON v.ledger_id = l.id LEFT JOIN books b ON b.id = l.book_id WHERE v.id = '$id'");
		$old_book_ledger_id = $this->db->get_first("SELECT b.id FROM vouchers v LEFT JOIN ledgers l ON v.book_ledger_id = l.id LEFT JOIN books b ON b.id = l.book_id WHERE v.id = '$id'");
		$this->db->query("UPDATE books SET MaxNo = MaxNo - 1 WHERE id IN ('$old_ledger_id', '$old_book_ledger_id')");
	}
	
	function do_after_update($id)
	{
		#Set new voucher_numbers and max numbers of both entry banks
		$ledger_id = $this->get_input('ledger_id');
		$book_ledger_id = $this->get_input('book_ledger_id');
		$book_id = $this->db->get_first("SELECT b.id FROM books b LEFT JOIN ledgers l ON l.book_id = b.id WHERE l.id ='$book_ledger_id'");
		$this->db->query("UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id'");

		#Data Variables
		$date = $this->get_input('date');
		$amount = $this->get_input('amount');
		$narration = $this->get_input('narration');
		$ledger_id = $this->get_input('book_ledger_id'); //Reverse
		$book_ledger_id = $this->get_input('ledger_id'); //Reverse
		$parent_voucher_id = $id;
		$book_id = $this->db->get_first("SELECT b.id FROM ledgers l LEFT JOIN books b ON l.book_id = b.id WHERE l.id ='$book_ledger_id'");
		$voucher_number = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1;
		
		
		#Update the duplicate entry
		$update_data = array(
			'date' => $date, 
			'voucher_number' => $voucher_number, 
			'amount' => $amount, 
			'narration' => $narration, 
			'ledger_id' => $ledger_id, 
			'book_ledger_id' => $book_ledger_id, 
			'book_id' => $book_id, 
		);
		
		if(!$this->db->update_record("vouchers", $update_data, "parent_voucher_id = '$parent_voucher_id' AND id != '$id'"))
		{
			flash_message("error", "Failed updating reverse entry of voucher - $update_sql");
		}
		else
		{
			$this->db->query("UPDATE books SET MaxNo = MaxNo+1 WHERE id = '$book_id'");
		}
	}
	
	function book_ledgers()
	{
		$agent_clause = get_agent_books();
		if($agent_clause) $agent_clause = " AND b.$agent_clause";//book alias added by pkd
		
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
	
	function do_after_delete($id)
	{
		// if(!$this->db->query("DELETE FROM vouchers WHERE parent_voucher_id = '$id'"))
		if(!$this->db->query("UPDATE vouchers SET deleted = 1 WHERE parent_voucher_id = '$id'"))
		{
			flash_message("error", "Failed to delete the counterpart of this book transfer");
		}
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
		
		/*$sql = "
		SELECT l.name as ledger, l2.name as book_ledger, pt.name as payment_type, v.* 
		FROM vouchers v 
		LEFT JOIN ledgers l ON v.ledger_id = l.id 
		LEFT JOIN ledgers l2 ON v.book_ledger_id = l2.id 
		LEFT JOIN payment_types pt ON v.payment_type_id = pt.id 
		WHERE v.id = '$id' and v.deleted = 0";*/

		$sql = "
		SELECT l.name as ledger, l2.name as book_ledger, v.* 
		FROM vouchers v 
		LEFT JOIN ledgers l ON v.ledger_id = l.id 
		LEFT JOIN ledgers l2 ON v.book_ledger_id = l2.id 
		LEFT JOIN books b ON b.id = l.book_id
		LEFT JOIN books b2 ON b2.id = l2.book_id
		WHERE entry_mode='T' AND v.id = '$id' AND v.deleted = 0";

		//die($sql);
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);

			//die(print_r($r));
			
			//Reciept Details
			$voucher_number = $r['voucher_number'];
			$date = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
			$ledger = $r['ledger'];
			$book_ledger = $r['book_ledger'];
			$narration = $r['narration'];
			$amount = $r['amount'];
		}
		
		$letter_head = letter_head();
		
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
			<h1 class='subject'>Book Transfer Voucher</h1>
			<table cellpadding=\"5\">
				<tr>
					<td><span class=\"bold\">No.:</span> $voucher_number</td>
					<td><span class=\"bold\">Date:</span> $date</td>
				</tr>
				<tr>
					<td><span class=\"bold\">From:</span> $book_ledger</td>
					<td><span class=\"bold\">To:</span> $ledger</td>
				</tr>
				<tr>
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
