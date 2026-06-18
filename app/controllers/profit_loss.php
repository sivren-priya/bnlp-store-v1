<?php
/**
	profit_loss Module

*/
class profit_loss extends form
{
	function __construct()
	{
		parent::form('disbursements');
		
		$this->set_config('print_context_menu' , false);
		$this->set_config('print_checkbox' , false);
		//$this->print_checkbox = 0;
		
		$view_fields = array( 
							//'id' => array('class' => 'auto'), 
							'agent', 
							//'account_number' => array('class' => 'auto', 'label' => 'Account'), 
							'disbursements' => array('class' => 'auto', 'type'=>'currency'),
							'repayments' => array('class' => 'auto', 'type'=>'currency'),  
							'principal' => array('class' => 'auto', 'type'=>'currency'),  
							'interest' => array('class' => 'auto', 'type'=>'currency'),  
							'late_interest' => array('class' => 'auto', 'type'=>'currency', 'label' => 'Late Int'),
							'acceptance_fee' => array('class' => 'auto', 'type'=>'currency', 'label' => 'Accept Fee'),
							'late_fee' => array('class' => 'auto', 'type'=>'currency'),  
							//'permit_fee' => array('class' => 'auto', 'type'=>'currency'),  
							'legal_fee' => array('class' => 'auto', 'type'=>'currency', 'label' => 'Legal'),
							'contract_variation_fee' => array('class' => 'auto', 'type'=>'currency', 'label' => 'Contract Var'),  
							'cheque_dishonoured_fee' => array('class' => 'auto', 'type'=>'currency', 'label' => 'Chq Dishonour'),  
							'termination_fee' => array('class' => 'auto', 'type'=>'currency', 'label' => 'Termination'),  
							'renewal_fee' => array('class' => 'auto', 'type'=>'currency', 'label' => 'Renewal'),    
							'expenses' => array('class' => 'auto', 'type'=>'currency'),    
							'profits' => array('class' => 'auto', 'type'=>'currency'),    
							);
		$this->set_view_fields($view_fields);
		
		$key = array_search(">=", $_GET['operators']);
		if($_GET['fields'][$key] == "date")
		{
			$this->opening_date = $_GET['terms'][$key];
			$opening_date = $this->opening_date;
			unset($_GET['fields'][$key]);
		}
		$key = array_search("<=", $_GET['operators']);
		if($_GET['fields'][$key] == "date")
		{
			$this->closing_date = $_GET['terms'][$key];
			$closing_date = $this->closing_date;
			unset($_GET['terms'][$key]);
		}
		unset($_GET['operators']);

		$ignore_books = " AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))";

		$this->view_code = array(
								'select' => array(
												'a.*',
												'agent_id' => 'a.id', 
												'agent' => "IFNULL(a.name, 'Company(Default)')", 
												//'disbursements' => "SUM(d.amount)", 
												'disbursements' => "(SELECT SUM(d.amount) FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE d.date BETWEEN '$opening_date' AND '$closing_date' AND ap.vt_user_id = a.vt_user_id AND ap.deleted = 0)", 
												'repayments' => "(SELECT SUM(r.amount) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date' AND '$closing_date' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0)", 
												'principal' => "(SELECT SUM(r.principal) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date' AND '$closing_date' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0)", 
												'interest' => "(SELECT SUM(r.interest) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date' AND '$closing_date' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0)", 
												'late_interest' => "(SELECT SUM(r.late_interest) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date' AND '$closing_date' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0)", 
												'acceptance_fee' => "(SELECT SUM(r.acceptance_fee) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date' AND '$closing_date' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0)", 
												'late_fee' => "(SELECT SUM(r.late_fee) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date' AND '$closing_date' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0)", 
												'permit_fee' => "(SELECT SUM(r.permit_fee) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date' AND '$closing_date' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0)",
												
												'legal_fee' => "(SELECT SUM(r.legal_fee) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date' AND '$closing_date' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0)",
												'contract_variation_fee' => "(SELECT SUM(r.contract_variation_fee) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date' AND '$closing_date' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0)",  
												'cheque_dishonoured_fee' => "(SELECT SUM(r.cheque_dishonoured_fee) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date' AND '$closing_date' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0)",  
												'termination_fee' => "(SELECT SUM(r.termination_fee) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date' AND '$closing_date' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0)",  
												'renewal_fee' => "(SELECT SUM(r.renewal_fee) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date' AND '$closing_date' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0)",  
												
												'expenses' => "(SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id = lt.id WHERE pay_type = 'O' AND transaction_type = 'P' AND entry_mode = 'P' AND lt.name NOT IN('Liabilities', 'Asset', 'Equity') AND v.book_id IN(SELECT id FROM books WHERE agent_id = a.id) AND v.date BETWEEN '$opening_date' AND '$closing_date' AND v.deleted = 0)", 
												 
												'profits' => "
													(SELECT IFNULL(SUM(r.amount),0) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date' AND '$closing_date' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0) - 
													(SELECT IFNULL(SUM(r.principal),0) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date' AND '$closing_date' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0) - 
													(SELECT IFNULL(SUM(r.acceptance_fee),0) + IFNULL(SUM(r.late_fee),0) + IFNULL(SUM(r.legal_fee),0) + IFNULL(SUM(r.contract_variation_fee),0) + IFNULL(SUM(r.cheque_dishonoured_fee),0) + IFNULL(SUM(r.termination_fee),0) + IFNULL(SUM(r.renewal_fee),0) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date' AND '$closing_date' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0)
												", 
												 
												'amount' => "d.amount", 
												'date' => 'd.date', 
												) ,
												
								//legal_fee, contract_variation_fee, cheque_dishonoured_fee, termination_fee, renewal_fee, 
									
								'from' => "agents a",
								'master' => 'a', 
								'join' => array(
										'applications ap ON a.vt_user_id = ap.vt_user_id', 
										'disbursements d ON d.application_id = ap.id', 
										'vt_users vu ON ap.vt_user_id = vu.id', 
										//'disbursements d ON d.account_number = ap.account_number', 
										//'repayments r ON d.id = r.disbursement_id'
									), 
								'where' => " AND ap.deleted = 0",
								'group_by' => "a.id"
								);
		$this->enable_ro("vu.id");
	}

	function process_view_data()
	{
		foreach($this->rset as &$row)
		{
			$params = array();
			$agent_books = $this->db->get_rows("SELECT name FROM books WHERE agent_id = '{$row['agent_id']}'");
			foreach($agent_books as $a)
			{
				$params['terms'][] = $a['name'];
				$params['grps'][] = "1";
				$params['cons'][] = "OR";
				$params['fields'][] = "book_ledger";
				$params['operators'][] = "=";
			}

			$params['grps'][]="0";
			$params['cons'][]="AND";
			$params['fields'][]="date";
			$params['operators'][]=">=";
			$params['terms'][]=$this->opening_date;

			$params['grps'][]="0";
			$params['cons'][]="AND";
			$params['fields'][]="date";
			$params['operators'][]="<=";
			$params['terms'][]=$this->closing_date;

			$params['grps'][]="0";
			$params['cons'][]="AND";
			$params['fields'][]="ledger_type";
			$params['operators'][]="NOT IN";
			$params['terms'][]="Liabilities,Asset,Equity";
			

			$params = http_build_query($params);
			$url = site_url("payment/search?$params");
			$row['expenses'] = "<a class='simple' href='$url'>{$row['expenses']}</a>";
		}
	}
	function agent_pl()
	{
		$opening_date_label = showdate(G('opening_date'), get_option('date_display_format' , '%d-%m-%Y'));
		$closing_date_label = showdate(G('closing_date'), get_option('date_display_format' , '%d-%m-%Y'));
		if($_GET['opening_date']) $opening_date_clause = " AND d.date >= '".$this->db->mres($_GET['opening_date'])."'";
		if($_GET['closing_date']) $closing_date_clause = " AND d.date <= '".$this->db->mres($_GET['closing_date'])."'";

		$opening_date_label1 = date("Y-m-d", strtotime($opening_date_label));
		$closing_date_label1 = date("Y-m-d", strtotime($closing_date_label));
		
		$mode = G('mode');

		$ignore_books = " AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))";

		$from_vouchers = "FROM vouchers v LEFT JOIN ledgers l ON v.ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id = lt.id WHERE pay_type = 'O' AND transaction_type = 'P' AND entry_mode = 'P' AND lt.name NOT IN('Liabilities', 'Asset', 'Equity') AND v.book_id IN(SELECT id FROM books WHERE agent_id = a.id) AND v.date BETWEEN '$opening_date_label1' AND '$closing_date_label1' AND v.deleted = 0";

		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";

		$sql = "SELECT a.*,
		a.id as agent_id, 
		IFNULL(a.name, 'Company(Default)') as agent,
		(SELECT SUM(d.amount) FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE 1 $opening_date_clause $closing_date_clause AND ap.vt_user_id = a.vt_user_id AND ap.deleted = 0) as disbursements, 
		(SELECT SUM(r.amount) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date_label1' AND '$closing_date_label1' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0) as repayments, 
		(SELECT SUM(r.principal) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date_label1' AND '$closing_date_label1' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0)  as principal,
		(SELECT SUM(r.interest) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date_label1' AND '$closing_date_label1' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0)  as interest,
		(SELECT SUM(r.late_interest) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date_label1' AND '$closing_date_label1' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0)  as late_interest,
		(SELECT SUM(r.acceptance_fee) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date_label1' AND '$closing_date_label1' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0)  as acceptance_fee,
		(SELECT SUM(r.late_fee) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date_label1' AND '$closing_date_label1' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0) as late_fee,
		(SELECT SUM(r.legal_fee) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date_label1' AND '$closing_date_label1' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0) as legal_fee,
		(SELECT SUM(r.contract_variation_fee) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date_label1' AND '$closing_date_label1' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0) as contract_variation_fee,
		(SELECT SUM(r.cheque_dishonoured_fee) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date_label1' AND '$closing_date_label1' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0) as cheque_dishonoured_fee,
		(SELECT SUM(r.termination_fee) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date_label1' AND '$closing_date_label1' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0) as termination_fee,
		(SELECT SUM(r.renewal_fee) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date_label1' AND '$closing_date_label1' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0) as renewal_fee,
		(SELECT SUM(amount) $from_vouchers) as expenses,
		(SELECT IFNULL(SUM(r.amount),0) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date  BETWEEN '$opening_date_label1' AND '$closing_date_label1' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0) - 
			(SELECT SUM(d.amount) FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE 1 $opening_date_clause $closing_date_clause AND ap.vt_user_id = a.vt_user_id AND ap.deleted = 0) - 
			(SELECT SUM(r.acceptance_fee) + SUM(r.late_fee) + SUM(r.legal_fee) + SUM(r.contract_variation_fee) + SUM(r.cheque_dishonoured_fee) + SUM(r.termination_fee) + SUM(r.renewal_fee) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date_label1' AND '$closing_date_label1' AND ap.vt_user_id = a.vt_user_id AND cheque_dishonour != '1' $ignore_books AND r.deleted = 0 ) as profits,
		d.amount as amount,
		d.date as date
		FROM agents a
		LEFT JOIN applications ap ON a.vt_user_id = ap.vt_user_id 
		LEFT JOIN repayments r ON r.application_id = ap.id 
		LEFT JOIN disbursements d ON d.application_id = ap.id 
		LEFT JOIN vt_users vu ON ap.vt_user_id = vu.id
		WHERE ap.deleted = 0 $ro_where AND 1 $opening_date_clause $closing_date_clause GROUP BY a.id";

		$result = $this->db->get_rows($sql);

		if(!$result)
			die("No entries found");

		if($mode == "html")
		{
			$data['result'] = $result;
			$data['opening_date_label'] = $opening_date_label;
			$data['closing_date_label'] = $closing_date_label;
			$data['lender_name'] = get_option("lender_name");
			
			$html = $this->load->view("agent_profit_loss", $data, true);
			die($html);
		}

		else if($mode == "excel")
		{
			set_time_limit(0);
			ini_set('memory_limit','-1');
			
			require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
			
			$excel = new PHPExcel();
			$sheet = $excel->getActiveSheet();
			
			$sheet->setCellValue("A3", "Agent");
			$sheet->setCellValue("B3", "Disbursements");
			$sheet->setCellValue("C3", "Repayments");
			$sheet->setCellValue("D3", "Principal");
			$sheet->setCellValue("E3", "Interest");
			$sheet->setCellValue("F3", "late interest");
			$sheet->setCellValue("G3", "Acceptance fee");
			$sheet->setCellValue("H3", "late fee");
			$sheet->setCellValue("J3", "Legal fee");
			$sheet->setCellValue("K3", "Contract variation fee");
			$sheet->setCellValue("L3", "Cheque dishonoured fee");
			$sheet->setCellValue("M3", "Termination fee");
			$sheet->setCellValue("N3", "Renewal_fee");
			$sheet->setCellValue("O3", "Expenses");
			$sheet->setCellValue("P3", "Profits");
			
			$counter = 4;
			foreach($result as $r)
			{
				$sheet->setCellValue("A$counter", $r['agent']);
				$sheet->setCellValue("B$counter", $r['disbursements']);
				$sheet->setCellValue("C$counter", $r['repayments']);
				$sheet->setCellValue("D$counter", $r['principal']);
				$sheet->setCellValue("E$counter", $r['interest']);
				$sheet->setCellValue("F$counter", $r['late_interest']);
				$sheet->setCellValue("G$counter", $r['acceptance_fee']);
				$sheet->setCellValue("H$counter", $r['late_fee']);
				$sheet->setCellValue("J$counter", $r['legal_fee']);
				$sheet->setCellValue("K$counter", $r['contract_variation_fee']);
				$sheet->setCellValue("L$counter", $r['cheque_dishonoured_fee']);
				$sheet->setCellValue("M$counter", $r['termination_fee']);
				$sheet->setCellValue("N$counter", $r['renewal_fee']);
				$sheet->setCellValue("O$counter", $r['expenses']);
				$sheet->setCellValue("P$counter", $r['profits']);
				
				$counter++;
				
			}
			
			$lender_name = get_option("lender_name");
			$sheet->setCellValue("A1", $lender_name);
			$sheet->setCellValue("A2", "Agent profit loss from {$opening_date_label} and {$closing_date_label}");

			$sheet->mergeCells("A1:O1");
			$sheet->mergeCells("A2:O2");

			//$excel->getActiveSheet()->getStyle("A1:AZ$counter")->getFont()->setSize(10);
			$excel->getActiveSheet()->getStyle("A1:AZ3")->getFont()->setBold(true);
			$excel->getActiveSheet()->getStyle("A2:AZ2")->getFont()->getColor()->setARGB('FF466B9E');
			//$excel->getActiveSheet()->getStyle("A3:AZ$counter")->getFont()->setBold(false);
			//$excel->getActiveSheet()->getStyle("A$counter:AZ$counter")->getFont()->setBold(true);
			
			$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
			$write_path = "files/Agent Profit Loss.xls";
			$writer->save($write_path);
			
			$file = $write_path;
			
			if (file_exists($file)) {
				header('Content-Description: File Transfer');
				header('Content-Type: application/octet-stream');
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
				die("Agent Profit Loss: $file doesn't exist");
			}
		}

	}
}
//End
