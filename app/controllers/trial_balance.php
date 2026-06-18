<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	trial_balance Module
	
*/
class trial_balance extends form
{
	function __construct()
	{
		parent::form('vouchers');
		
		$this->set_config('print_context_menu' , false);
		$this->set_config('print_checkbox' , false);
		
		
		$view_fields = array( 
							//'date' => array('type' => 'date', 'class' => 'auto'), 
							'ledger_type' => array('class' => 'auto', 'label' => 'Type', 'link' => "#"), 
							'ledger' => array(), 
							'debit_balance' => array('class' => 'auto', 'label' => 'Debit', 'type'=>'currency'),
							'credit_balance' => array('class' => 'auto', 'label' => 'Credit', 'type'=>'currency'),
							//'balance' => array('class' => 'auto', ), 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'v.*',
												'ledger_type' => 'lt.name', 
												'ledger' => "IF((SELECT id FROM borrowers WHERE ledger_id = l.id) != '', 'Trade Debtors', l.name)", 
												//'debit' => "round(SUM(IF(transaction_type='P', amount, '')), 2)", 
												//'credit' => "round(SUM(IF(transaction_type='R', amount, '')), 2)", 
												//'balance' => "round(SUM(IF(transaction_type='P', amount, '')) - SUM(IF(transaction_type='R', amount, '')), 2)", 
												'debit_balance' => "IF(round(SUM(IF(transaction_type='P', amount, '')) - SUM(IF(transaction_type='R', amount, '')), 2) > 0, round(SUM(IF(transaction_type='P', amount, '')) - SUM(IF(transaction_type='R', amount, '')), 2), '')", 
												'credit_balance' => "IF(round(SUM(IF(transaction_type='P', amount, '')) - SUM(IF(transaction_type='R', amount, '')), 2) < 0, round(SUM(IF(transaction_type='R', amount, '')) - SUM(IF(transaction_type='P', amount, '')), 2), '')"
												) ,
									
								'from' => "vouchers v ",
								'master' => 'v', 
								'join' => array(
									'ledgers l ON v.ledger_id=l.id', 
									'ledger_types lt ON l.ledger_type_id=lt.id', 
									), 
								'where' => array(
									"lt.name != 'CashBank'", //Cashbank ledgers are added below in process_view_data()
									"v.deleted = 0", 
									), 
								'group_by' => "ledger", 
								'order_by' => 'lt.id', 
								);
	}
	
	/*
	Cash and bank ledgers are added to the view table in process_view_data
	The view code above excludes cashbank type of ledgers
	*/
	function process_view_data()
	{
		#Catch the date range
		$key = array_search(">=", $_GET['operators']);
		if($_GET['fields'][$key] == "date")
		{
			$opening_date = $_GET['terms'][$key];
		}
		$key = array_search("<=", $_GET['operators']);
		if($_GET['fields'][$key] == "date")
		{
			$closing_date = $_GET['terms'][$key];		
		}
		
		//selects ledger_type(cashbank), ledger_name, debit total, credit total, balance, debit_balance(abs of + balance), credit_balance(abs of - balance)
		$sql = "SELECT
		lt.name as ledger_type, l.name as ledger, 
		round(SUM(IF(transaction_type='R', amount, '')), 2) as debit,
		round(SUM(IF(transaction_type='P', amount, '')), 2) as credit,  
		round(SUM(IF(transaction_type='R', amount, '')) - SUM(IF(transaction_type='P', amount, '')), 2) as balance, 
		IF(round(SUM(IF(transaction_type='R', amount, '')) - SUM(IF(transaction_type='P', amount, '')), 2) > 0, round(SUM(IF(transaction_type='R', amount, '')) - SUM(IF(transaction_type='P', amount, '')), 2), '') as debit_balance, 
		IF(round(SUM(IF(transaction_type='R', amount, '')) - SUM(IF(transaction_type='P', amount, '')), 2) < 0, round(SUM(IF(transaction_type='P', amount, '')) - SUM(IF(transaction_type='R', amount, '')), 2), '') as credit_balance 
		from vouchers v
		left join ledgers l ON v.book_ledger_id=l.id 
		left join ledger_types lt ON l.ledger_type_id=lt.id 
		where date between '$opening_date' and '$closing_date' AND lt.name = 'CashBank' and v.deleted = 0
		group by l.id";
		
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				if($r['debit_balance'] != $r['credit_balance'])
				{
					$this->rset[] = array(
						'ledger_type' => $r['ledger_type'], 
						'ledger' => $r['ledger'], 
						'balance' => $r['balance'], 
						'debit_balance' => $r['debit_balance'], 
						'credit_balance' => $r['credit_balance'], 
						);
				}
			}
		}
		
		$this->rset = array_reverse($this->rset);
		$type = "";
		for($key=0; $key < count($this->rset); $key++)
		{
			$value = $this->rset[$key];
			if($value['ledger_type'] != $type && $type)
			{
				if($balance > 0)
				{
					$debit_balance = $balance;
					$credit_balance = "";
				}
				else
				{
					$credit_balance = abs($balance);
					$debit_balance = "";
				}
				$total_debit += $debit_balance;
				$total_credit += $credit_balance;
				
				$head = array(array('ledger_type' => $type, 'ledger' => "", 'debit_balance' => $debit_balance, 'credit_balance' => $credit_balance, ));
				array_splice($this->rset, $key, 0, $head);
				
				$key++;
				$balance = $credit_balance = $debit_balance = 0;
			}
			$balance = $balance + $value['debit_balance'] - $value['credit_balance'];
			$type = $value['ledger_type'];
		}
		if($balance > 0)
		{
			$debit_balance = $balance;
			$credit_balance = "";
		}
		else
		{
			$credit_balance = abs($balance);
			$debit_balance = "";
		}
		$total_debit += $debit_balance;
		$total_credit += $credit_balance;
		
		$head = array(array('ledger_type' => $type, 'ledger' => "", 'debit_balance' => $debit_balance, 'credit_balance' => $credit_balance));
		array_splice($this->rset, count($this->rset), -1, $head);
		
		$this->rset = array_reverse($this->rset);
		
		$head_summation = array(array('ledger_type' => "", 'ledger' => "", 'debit_balance' => $total_debit, 'credit_balance' => $total_credit));
		array_splice($this->rset, count($this->rset), -1, $head_summation);
		
		
		$this->__call('process_view_data');
	}
	
	function pdf()
	{
		$html = $this->tb_content();
		$pdf_report_url = HOMEPATH."/files/trial_balance/trial-balance-".time().".pdf";
		$this->mpdf($pdf_report_url, $html);
	}

	function pl_pdf()
	{
		$data = $this->tb_content("excel");
		//print_r($data['entries']['ProfitLoss']);
		//print_r($data);

		foreach ($data['entries'] as $key => $value) {
			if($key == "ProfitLoss" || $key == "Income" || $key == "Expense") 
			{
				foreach($value as $v)
				{
					if($v['debit_balance'] > 0)
					{
						$data['expenses'][] = $v;
						$data['total_expenses'] += $v['debit_balance'];
					}
					else if($v['credit_balance'] > 0)
					{
						$data['incomes'][] = $v;
						$data['total_incomes'] += $v['credit_balance'];
					}
				}
			}
		}

		//print_r($data);

		$this->load->helper("letter_head");
		$data['letter_head'] = letter_head();

		$html = $this->load->view("pdf/profit_loss", $data, true);
		//die($html);
		//return $html;

		load_helper("mpdf");
		$pdf_report_url = HOMEPATH."/files/profit_loss/profit-loss-".time().".pdf";
		mpdf($pdf_report_url, $html, true);
	}
	function pl_excel()
	{
		$data = $this->tb_content("excel");
		//print_r($data['entries']['ProfitLoss']);
		//print_r($data);

		foreach ($data['entries'] as $key => $value) {
			if($key == "ProfitLoss" || $key == "Income" || $key == "Expense") 
			{
				foreach($value as $v)
				{
					if($v['debit_balance'] > 0)
					{
						$data['expenses'][] = $v;
						$data['total_expenses'] += $v['debit_balance'];
					}
					else if($v['credit_balance'] > 0)
					{
						$data['incomes'][] = $v;
						$data['total_incomes'] += $v['credit_balance'];
					}
				}
			}
		}

		//print "<pre>";print_r($data);die();

		$this->load->helper("letter_head");
		$data['letter_head'] = letter_head();
		$this->dump_pl_excel($data);
		//$html = $this->load->view("pdf/profit_loss", $data, true);
		//die($html);
		//return $html;

		//load_helper("mpdf");
		//$pdf_report_url = HOMEPATH."/files/profit_loss/profit-loss-".time().".pdf";
		//mpdf($pdf_report_url, $html, true);
	}
	function dump_pl_excel($data)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		
		$excel = new PHPExcel();
		$sheet = $excel->getActiveSheet();
		$style = array(
				'alignment' => array(
					'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
				)
			);

    
		$sheet->mergeCells('A1:B1');
		$sheet->getStyle("A1:B1")->getAlignment()->setWrapText(true);
		//$sheet->setCellValue("A1",strip_tags(str_replace('<br />','\n',str_replace('<br>','\n',$data['letter_head']))));
		$sheet->setCellValue("A1",strip_tags($data['letter_head']));
		$head=strip_tags($data['letter_head']);
		$sheet->setCellValue("A1",$head);
		$sheet->getRowDimension('1')->setRowHeight(130);
		$sheet->getColumnDimension("A1")->setAutoSize(true);
		$excel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
		$sheet->getStyle("A1")->applyFromArray($style);
		
		$sheet->mergeCells('A2:B2');
		$sheet->setCellValue("A2","Profit and Loss Statement from {$data['opening_date_label']} {$data['closing_date_label']}");
		
		$sheet->getStyle("A2")->applyFromArray($style);	
		$excel->getActiveSheet()->getStyle("A2")->getFont()->setBold(true);
		$start=3;	
		$sheet->mergeCells('A3:B3');
		$sheet->setCellValue("A3","INCOMES");
		$excel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
		
		$counter = 4;
		foreach($data['incomes'] as $r)
		{
			
				$sheet->setCellValue("A$counter", strip_tags(str_replace('<br>','\n',$r['ledger'])));
				$sheet->getStyle("A$counter")->getAlignment()->setWrapText(true);
				$sheet->setCellValue("B$counter", $r['credit_balance']);
				
				$counter++;
			
		}
		$sheet->setCellValue("A$counter", 'Gross Profit');
		$sheet->setCellValue("B$counter", $data['total_incomes']);
		$excel->getActiveSheet()->getStyle("A$counter:B$counter")->getFont()->setBold(true);
		$end=$counter;
		$styleThinBlackBorderOutline = array(
			'borders' => array(
				'outline' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN,
					'color' => array('argb' => 'FF000000'),
				),
			),
		);
		$sheet->getStyle("A$start:B$end")->applyFromArray($styleThinBlackBorderOutline);

		
		$counter++;
		$sheet->mergeCells("A$counter:B$counter");
		
		$counter++;
		$start=$counter;
		
		$sheet->setCellValue("A$counter","EXPENSES");
		$excel->getActiveSheet()->getStyle("A$counter")->getFont()->setBold(true);
		
		$counter++;
		foreach($data['expenses'] as $r)
		{
			
				$sheet->setCellValue("A$counter", strip_tags(str_replace('<br>','\n',$r['ledger'])));
				$sheet->getStyle("A$counter")->getAlignment()->setWrapText(true);
				$sheet->setCellValue("B$counter", $r['debit_balance']);
				
				$counter++;
			
		}
		$sheet->setCellValue("A$counter", 'Total Expenses');
		$sheet->setCellValue("B$counter", $data['total_expenses']);
		$excel->getActiveSheet()->getStyle("A$counter:B$counter")->getFont()->setBold(true);
		$styleThinBlackBorderOutline = array(
			'borders' => array(
				'outline' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN,
					'color' => array('argb' => 'FF000000'),
				),
			),
		);
		$sheet->getStyle("A$start:B$counter")->applyFromArray($styleThinBlackBorderOutline);
		
		$counter++;
		$sheet->mergeCells("A$counter:B$counter");

		$counter++;
		$sheet->mergeCells("A$counter:B$counter");
		
		$counter++;
		$sheet->setCellValue("A$counter", 'Net Profit');
		$sheet->setCellValue("B$counter", $data['total_incomes'] - $data['total_expenses']);
		$excel->getActiveSheet()->getStyle("A$counter:B$counter")->getFont()->setBold(true);
		$excel->getActiveSheet()->getColumnDimension('A')->setWidth(50);
		$excel->getActiveSheet()->getColumnDimension('B')->setWidth(50);
		$styleThinBlackBorderOutline = array(
			'borders' => array(
				'outline' => array(
					'style' => PHPExcel_Style_Border::BORDER_THIN,
					'color' => array('argb' => 'FF000000'),
				),
			),
		);
		$sheet->getStyle("A$counter:B$counter")->applyFromArray($styleThinBlackBorderOutline);
		
		/*
		$sheet->setCellValue("B$counter", "Total");
		$sheet->setCellValue("C$counter", $debit_total);
		$sheet->setCellValue("D$counter", $credit_total);
		
		$sheet->setCellValue("A1", "Trial Balance from {$data['opening_date_label']} to {$data['closing_date_label']}");
		$sheet->mergeCells("A1:D1");
		*/
		
		/*
		$excel->getActiveSheet()->getStyle("A1:AZ$counter")->getFont()->setSize(10);
		$excel->getActiveSheet()->getStyle("A1:AZ1")->getFont()->getColor()->setARGB('FF466B9E');
		$excel->getActiveSheet()->getStyle("A1:AZ2")->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle("A3:AZ$counter")->getFont()->setBold(false);
		$excel->getActiveSheet()->getStyle("A$counter:AZ$counter")->getFont()->setBold(true);

		$excel->getActiveSheet()->getStyle("C3:D$counter")->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);
		*/
		
		$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$write_path = "files/PL.xls";
		//if(!is_writable($write_path))
			//die("$write_path not writable");
		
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
			die("The Trial Balance: $file doesn't exist");
		}
	}

	function excel()
	{
		$data = $this->tb_content('excel');
		$this->dump_excel($data);
	}
	
	function tb_content($type='')
	{
		$this->load->helper("letter_head");
		$letter_head = letter_head();
		
		$key = array_search(">=", $_GET['operators']);
		if($_GET['fields'][$key] == "date")
		{
			$opening_date = $_GET['terms'][$key];
			$opening_date_label = showdate($opening_date, get_option('date_display_format' , '%d-%m-%Y'));
		}
		
		$key = array_search("<=", $_GET['operators']);
		if($_GET['fields'][$key] == "date")
		{
			$closing_date = $_GET['terms'][$key];
			$closing_date_label = showdate($closing_date, get_option('date_display_format' , '%d-%m-%Y'));
		}
		
		$ProfitLoss = array();
		$Liabilities = array();
		$Asset = array();
		$result = $this->db->query("SELECT name FROM ledger_types");
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$heads[] = $r['name'];
			}
			//$heads = array('Asset', 'Liabilities', 'ProfitLoss', 'CashBank');
		}
		
		$sql = "
		SELECT IF((SELECT id FROM borrowers WHERE ledger_id = l.id) != '', 'Trade Debtors', l.name) as ledger, lt.name as ledger_type, 
		IF(round(SUM(IF(transaction_type='P', amount, '')) - SUM(IF(transaction_type='R', amount, '')), 2) > 0, round(SUM(IF(transaction_type='P', amount, '')) - SUM(IF(transaction_type='R', amount, '')), 2), '') as debit_balance, 
		IF(round(SUM(IF(transaction_type='P', amount, '')) - SUM(IF(transaction_type='R', amount, '')), 2) < 0, round(SUM(IF(transaction_type='R', amount, '')) - SUM(IF(transaction_type='P', amount, '')), 2), '') as credit_balance
		
		FROM vouchers v 
		LEFT JOIN ledgers l ON v.ledger_id = l.id 
		LEFT JOIN ledger_types lt ON l.ledger_type_id = lt.id
		
		WHERE date between '$opening_date' and '$closing_date' AND cheque_dishonour = '0' and v.deleted = 0 
		GROUP by ledger
		";
		//die($sql);
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$string = $r['ledger_type'];
				if($r['ledger']=='Trade Debtors'){
					$r['ledger']='Trade Debtors - Principal';
				}
				if($string != "CashBank")
				{
					$array['ledger'] = "<a href=\"".site_url("voucher/search?grps%5B0%5D=0&grps%5B1%5D=0&grps%5B2%5D=0&cons%5B0%5D=AND&cons%5B1%5D=AND&cons%5B2%5D=AND&fields%5B0%5D=date&fields%5B1%5D=date&fields%5B2%5D=ledger_alias&operators%5B0%5D=%3E%3D&operators%5B1%5D=%3C%3D&operators%5B2%5D=%3D&terms%5B0%5D=$opening_date_label&terms%5B1%5D=$closing_date_label&terms%5B2%5D=".urlencode(str_replace(' - Principal', '', $r['ledger']))."&submit=Search&limit=50&start=0")."\">".$r['ledger']."</a>";
					$array['ledger_raw'] = $r['ledger'];
					if($r['ledger'] == "PermitFees")
					{
						$permit_fees_breakdown = $this->db->query("SELECT SUM(legal_fee) as legal_fee, SUM(acceptance_fee) as acceptance_fee, SUM(contract_variation_fee) as contract_variation_fee, SUM(cheque_dishonoured_fee) as cheque_dishonoured_fee, SUM(termination_fee) as termination_fee, SUM(renewal_fee) as renewal_fee, SUM(late_fee) as late_fee FROM repayments WHERE date between '$opening_date' and '$closing_date' AND cheque_dishonour = '0' AND deleted = 0");
						$r1 = mysqli_fetch_assoc($permit_fees_breakdown);
						if($r1['acceptance_fee'] > 0) $pfb[] = "Administrative Fee: {$r1['acceptance_fee']}";
						if($r1['late_fee'] > 0) $pfb[] = "Late Fee: {$r1['late_fee']}";
						if($r1['legal_fee'] > 0) $pfb[] = "Legal Fee: {$r1['legal_fee']}";
						if($r1['contract_variation_fee'] > 0) $pfb[] = "Contract Variation Fee: {$r1['contract_variation_fee']}";
						if($r1['cheque_dishonoured_fee'] > 0) $pfb[] = "Cheque Dishonoured Fee: {$r1['cheque_dishonoured_fee']}";
						if($r1['termination_fee'] > 0) $pfb[] = "Termination Fee: {$r1['termination_fee']}";
						if($r1['renewal_fee'] > 0) $pfb[] = "Renewal Fee: {$r1['renewal_fee']}";
						
						$array['ledger'] .= "<br />".implode(", ", $pfb);
					}
					
					$array['ledger_type'] = $r['ledger_type'];
					$array['debit_balance'] = $r['debit_balance'];
					$array['credit_balance'] = $r['credit_balance'];
				
					${$string}[] = $array;
				}
			}
		}
		/*
		foreach($heads as $value)
		{
			foreach($$value as $v)
			{
				print "<pre>";print_r($v);
			}
			
		}
		die();
		*/
		$sql = "SELECT
		lt.name as ledger_type, l.name as ledger, 
		round(SUM(IF(transaction_type='R', amount, '')), 2) as debit,
		round(SUM(IF(transaction_type='P', amount, '')), 2) as credit,  
		round(SUM(IF(transaction_type='R', amount, '')) - SUM(IF(transaction_type='P', amount, '')), 2) as balance, 
		IF(round(SUM(IF(transaction_type='R', amount, '')) - SUM(IF(transaction_type='P', amount, '')), 2) > 0, round(SUM(IF(transaction_type='R', amount, '')) - SUM(IF(transaction_type='P', amount, '')), 2), '') as debit_balance, 
		IF(round(SUM(IF(transaction_type='R', amount, '')) - SUM(IF(transaction_type='P', amount, '')), 2) < 0, round(SUM(IF(transaction_type='P', amount, '')) - SUM(IF(transaction_type='R', amount, '')), 2), '') as credit_balance 
		from vouchers v
		left join ledgers l ON v.book_ledger_id=l.id 
		left join ledger_types lt ON l.ledger_type_id=lt.id 
		where date between '$opening_date' and '$closing_date' AND lt.name = 'CashBank' AND cheque_dishonour = '0' AND v.deleted = 0 
		group by l.id";
		//die($sql);
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				if($r['debit_balance'] != $r['credit_balance'])
				{
					$string = $r['ledger_type'];
					$array['ledger'] = "<a href=\"".site_url("voucher/search?grps%5B0%5D=0&grps%5B1%5D=0&grps%5B2%5D=0&cons%5B0%5D=AND&cons%5B1%5D=AND&cons%5B2%5D=AND&fields%5B0%5D=date&fields%5B1%5D=date&fields%5B2%5D=book_ledger_id&operators%5B0%5D=%3E%3D&operators%5B1%5D=%3C%3D&operators%5B2%5D=%3D&terms%5B0%5D=$opening_date_label&terms%5B1%5D=$closing_date_label&terms%5B2%5D=".urlencode($r['ledger'])."&submit=Search&limit=50&start=0")."\">".$r['ledger']."</a>";
					$array['ledger_raw'] = $r['ledger'];
					$array['ledger_type'] = $r['ledger_type'];
					$array['debit_balance'] = $r['debit_balance'];
					$array['credit_balance'] = $r['credit_balance'];
					
					${$string}[] = $array;
				}
			}
		}
		$repo = $this->load->controller("reports");

		$data['interest_due']=$repo->ageing_report($closing_date_label, 'pdf', true);
		
		if($type == "excel")
		{
			foreach($heads as $value)
			{
				$data['entries'][$value] = $$value;
			}
			$data['opening_date_label'] = $opening_date_label;
			$data['closing_date_label'] = $closing_date_label;
			return $data;
			//print_r($data);
		}

		#------------------
		#Preparing The PDF
		#------------------
		foreach($heads as $value)
		{
			foreach($$value as $v)
			{
				
				$rows .= "
				<tr>
					<td width=\"0%\">{$v['ledger_type']}</td>
					<td>{$v['ledger']}</td>
					<td width=\"0%\">{$v['debit_balance']}</td>
					<td width=\"0%\">{$v['credit_balance']}</td>
				</tr>";
				$credit_total += $v['credit_balance'];
				$debit_total += $v['debit_balance'];
			}
			
		}
		
		
		$rows .= "
			<tr>
				<td width=\"0%\">Asset</td>
				<td><a href='".site_url("reports/ageing_report/".$closing_date_label)."'>Trade Debtors - Accrued Interest</a></td>
				<td width=\"0%\">".number_format($data['interest_due'],2)."</td>
				<td width=\"0%\"></td>
			</tr>
		";
		$debit_total += $data['interest_due'];

		$rows .= "
			<tr>
				<td width=\"0%\">ProfitLoss</td>
				<td><a href='".site_url("reports/ageing_report/".$closing_date_label)."'>Interest - Accrued Interest</a></td>
				<td width=\"0%\"></td>
				<td width=\"0%\">".number_format($data['interest_due'],2)."</td>
			</tr>
		";
		$credit_total += $data['interest_due'];
		

		$rows .= "
			<tr>
				<td width=\"0%\"></td>
				<td><strong>Total</strong></td>
				<td width=\"0%\"><strong>$debit_total</strong></td>
				<td width=\"0%\"><strong>$credit_total</strong></td>
			</tr>
		";
		
		
		$output = <<<EOF
		<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">
		<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"en\" >
			<head>
				<style>
					body{font-size: 9pt; font-family: arial, helvetica, georgia;}
		
					table {width: 100%;}
					table td, table th {vertical-align: top;text-align: left;}
		
					.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
					.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
					.listing th {text-align: left;font-weight: bold;}
					.listing td {}
		
					h1 {text-align: center; font-size: 10pt; text-decoration: none;}
					h2 {font-size: 11pt;}
			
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
				$letter_head
				<h2 class="align_center">Trial Balance from $opening_date_label to $closing_date_label</h2>
				<table class="listing" cellpadding="7">
					<thead>
						<tr>
							<th width="0%">Category</th>
							<th>Account</th>
							<th width="0%">Debit</th>
							<th width="0%">Credit</th>
						</tr>
					</thead>
					$rows
				</table>
			</body>
		</html>
EOF;
		return $output;
	}

	function dump_excel($data)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		
		$excel = new PHPExcel();
		$sheet = $excel->getActiveSheet();
		
		$sheet->setCellValue("A3", "Category");
		$sheet->setCellValue("B3", "Account");
		$sheet->setCellValue("C3", "Debit");
		$sheet->setCellValue("D3", "Credit");
		
		$counter = 4;
		foreach($data['entries'] as $r)
		{
			foreach($r as $v)
			{
				$sheet->setCellValue("A$counter", $v['ledger_type']);
				$sheet->setCellValue("B$counter", $v['ledger_raw']);
				$sheet->setCellValue("C$counter", $v['debit_balance']);
				$sheet->setCellValue("D$counter", $v['credit_balance']);
				
				$counter++;
				$credit_total += $v['credit_balance'];
				$debit_total += $v['debit_balance'];
			}
		}

		
		$sheet->setCellValue("A$counter", "Asset");
		$sheet->setCellValue("B$counter", "Trade Debtors - Accrued Interest");
		$sheet->setCellValue("C$counter", number_format($data['interest_due'],2));
		$sheet->setCellValue("D$counter", '');
		$debit_total += $data['interest_due'];

		$counter++;
		$sheet->setCellValue("A$counter", "ProfitLoss");
		$sheet->setCellValue("B$counter", "Interest - Accrued Interest ");
		$sheet->setCellValue("C$counter", '');
		$sheet->setCellValue("D$counter", number_format($data['interest_due'],2));
		$credit_total += $data['interest_due'];
		$counter++;
		

		$sheet->setCellValue("B$counter", "Total");
		$sheet->setCellValue("C$counter", $debit_total);
		$sheet->setCellValue("D$counter", $credit_total);
		



		$lender_name = get_option("lender_name");
		$sheet->setCellValue("A1", $lender_name);
		$sheet->mergeCells("A1:D1");
		$sheet->setCellValue("A2", "Trial Balance from {$data['opening_date_label']} to {$data['closing_date_label']}");
		$sheet->mergeCells("A2:D2");
		
		$excel->getActiveSheet()->getStyle("A1:AZ$counter")->getFont()->setSize(10);
		$excel->getActiveSheet()->getStyle("A2:AZ2")->getFont()->getColor()->setARGB('FF466B9E');
		$excel->getActiveSheet()->getStyle("A1:AZ3")->getFont()->setBold(true);
		$excel->getActiveSheet()->getStyle("A4:AZ$counter")->getFont()->setBold(false);
		$excel->getActiveSheet()->getStyle("A$counter:AZ$counter")->getFont()->setBold(true);

		$excel->getActiveSheet()->getStyle("C4:D$counter")->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);


		
		$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$write_path = "files/TrialBalance.xls";
		//if(!is_writable($write_path))
			//die("$write_path not writable");
		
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
			die("The Trial Balance: $file doesn't exist");
		}
	}
	
	function mpdf($destination, $html, $page_layout = 'landscape')
	{
		//die($html);
		//die($destination);
		//set_time_limit(0);
		//ini_set('memory_limit','-1');
		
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
