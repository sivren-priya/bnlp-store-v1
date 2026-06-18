<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	borrower_statement Module
	
*/
class myob_export extends form
{
	function __construct()
	{
		parent::form('myob_export');
		load_helper("loan");
	}

	
	function export_data($opening_date, $closing_date, $types)
	{
		if($types == '01')
		{

			// Start of MYOB - 01 - Customer Cards ---------------------------------- //
			$content_one = $this->content_one($opening_date, $closing_date);
			$this->dump_excel_01($content_one);
			// End of MYOB - 01 - Customer Cards ---------------------------------- //
			
		}

		if($types == '02')
		{

			// Start of 02 - Service Sales ---------------------------------- //
			$content_two = $this->content_two($opening_date, $closing_date);
			$this->dump_excel_02($content_two);
			// End of 02 - Service Sales ----------------------------------- //

		}

		if($types == '03')
		{

			// Start of 03 - Loan Disbursement ---------------------------------- //
			$content_two = $this->content_three($opening_date, $closing_date);
			$this->dump_excel_03($content_two);
			// End of 03 - Loan Disbursement ----------------------------------- //
		}

		if($types == '04')
		{
			// Start of 04 - Principal ---------------------------------- //
			$content_two = $this->content_four($opening_date, $closing_date);
			$this->dump_excel_04($content_two);
			// End of 04 - Principal ----------------------------------- //
		}

		if($types == '05')
		{
			// Start of 05 - Interest ---------------------------------- //
			$content_two = $this->content_five($opening_date, $closing_date);
			$this->dump_excel_05($content_two);
			// End of 05 - Interest ----------------------------------- //
		}

		if($types == '06')
		{
			// Start of 06 - Permitted Fees ---------------------------------- //
			$content_two = $this->content_six($opening_date, $closing_date);
			$this->dump_excel_06($content_two);
			// End of 06 - Permitted Fees ----------------------------------- //
		}

		if($types == '07')
		{
			// Start of 07 - Unknown Receipt ---------------------------------- //
			$content_two = $this->content_seven($opening_date, $closing_date);
			$this->dump_excel_07($content_two);
			// End of 07 - Unknown Receipt ----------------------------------- //
		}

		if($types == '08'){
			// Start of 08 - Acceptance Fee ---------------------------------- //
			$content_two = $this->content_eight($opening_date, $closing_date);
			$this->dump_excel_08($content_two);
			// End of 08 - Acceptance Fee ----------------------------------- //
		}
		
	}


	// Start of MYOB - 01 - Customer Cards ---------------------------------- //
	function content_one($opening_date, $closing_date)
	{
		$sql = "SELECT * FROM applications a, borrowers b 
		WHERE 
		a.borrower_id = b.id AND 
		a.date BETWEEN '$opening_date' AND '$closing_date'";
		
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
	
			while($r = mysqli_fetch_assoc($query))
			{
				
				$entries[] = array(
					'name' => $r['name'].'('.$r['uid'].')',  
					'account_number' => $r['account_number'], 
					'address1' => $r['address1'], 
					'address2' => $r['address2'], 
					'pincode' => $r['pincode'], 
					'work_phone' => $r['work_phone'], 	
				);
				
			}
				
			$data['entries'] = $entries;
			$data['totals'] = $totals;
			$data['status_name'] = $status_name;
			$data['today'] = $today;
			return $data;
			
		}
		else
		{
			
			die("No Entries Found");
		}
		
	}

	function dump_excel_01($data)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Writer/CSV.php');
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Cell/AdvancedValueBinder.php');
		
		$excel = new PHPExcel();
		$sheet = $excel->getActiveSheet();
		
		$sheet->setCellValue("A1", "Co./Last Name");
		$sheet->setCellValue("B1", "First Name");
		$sheet->setCellValue("C1", "Card ID");
		$sheet->setCellValue("D1", "Card Status");
		$sheet->setCellValue("E1", "Currency Code");
		$sheet->setCellValue("F1", "Addr1 Line1");
		$sheet->setCellValue("G1", "Addr1 Line2");
		$sheet->setCellValue("H1", "Addr1 Line3");
		$sheet->setCellValue("I1", "Addr1 Line4");
		$sheet->setCellValue("J1", "Addr1 City");
		$sheet->setCellValue("K1", "Addr1 State/District");
		$sheet->setCellValue("L1", "Addr1 Postcode");
		$sheet->setCellValue("M1", "Addr1 Country");
		$sheet->setCellValue("N1", "Addr1 Phone #1");
		$sheet->setCellValue("O1", "Addr1 Phone #2");
		$sheet->setCellValue("P1", "Addr1 Phone #3");
		$sheet->setCellValue("Q1", "Addr1 Fax #");
		$sheet->setCellValue("R1", "Addr1 Email");
		$sheet->setCellValue("S1", "Addr1 WWW");
		$sheet->setCellValue("T1", "Addr1 Contact Name");
		$sheet->setCellValue("U1", "Addr1 Salutation");
		$sheet->setCellValue("V1", "Addr2 Line1");
		$sheet->setCellValue("W1", "Addr2 Line2");
		$sheet->setCellValue("X1", "Addr2 Line3");
		$sheet->setCellValue("Y1", "Addr2 Line4");
		$sheet->setCellValue("Z1", "Addr2 City");
		$sheet->setCellValue("AA1", "Addr2 State/District");
		$sheet->setCellValue("AB1", "Addr2 Postcode");
		$sheet->setCellValue("AC1", "Addr2 Country");
		$sheet->setCellValue("AD1", "Addr2 Phone #1");
		$sheet->setCellValue("AE1", "Addr2 Phone #2");
		$sheet->setCellValue("AF1", "Addr2 Phone #3");
		$sheet->setCellValue("AG1", "Addr2 Fax #");
		$sheet->setCellValue("AH1", "Addr2 Email");
		$sheet->setCellValue("AI1", "Addr2 WWW");
		$sheet->setCellValue("AJ1", "Addr2 Contact Name");
		$sheet->setCellValue("AK1", "Addr2 Salutation");
		$sheet->setCellValue("AL1", "Addr3 Line1");
		$sheet->setCellValue("AM1", "Addr3 Line2");
		$sheet->setCellValue("AN1", "Addr3 Line3");
		$sheet->setCellValue("AO1", "Addr3 Line4");
		$sheet->setCellValue("AP1", "Addr3 City");
		$sheet->setCellValue("AQ1", "Addr3 State/District");
		$sheet->setCellValue("AR1", "Addr3 Postcode");
		$sheet->setCellValue("AS1", "Addr3 Country");
		$sheet->setCellValue("AT1", "Addr3 Phone #1");
		$sheet->setCellValue("AU1", "Addr3 Phone #2");
		$sheet->setCellValue("AV1", "Addr3 Phone #3");
		$sheet->setCellValue("AW1", "Addr3 Fax #");
		$sheet->setCellValue("AX1", "Addr3 Email");
		$sheet->setCellValue("AY1", "AAddr3 WWW");
		$sheet->setCellValue("AZ1", "Addr3 Contact Name");
		$sheet->setCellValue("BA1", "Addr3 Salutation");
		$sheet->setCellValue("BB1", "Addr4 Line1");
		$sheet->setCellValue("BC1", "Addr4 Line2");
		$sheet->setCellValue("BD1", "Addr4 Line3");
		$sheet->setCellValue("BE1", "Addr4 Line4");
		$sheet->setCellValue("BF1", "Addr4 City");
		$sheet->setCellValue("BG1", "Addr4 State/District");
		$sheet->setCellValue("BH1", "Addr4 Postcode");
		$sheet->setCellValue("BI1", "Addr4 Country");
		$sheet->setCellValue("BJ1", "Addr4 Phone #1");
		$sheet->setCellValue("BK1", "Addr4 Phone #2");
		$sheet->setCellValue("BL1", "Addr4 Phone #3");
		$sheet->setCellValue("BM1", "Addr4 Fax #");
		$sheet->setCellValue("BN1", "Addr4 Email");
		$sheet->setCellValue("BO1", "Addr4 WWW");
		$sheet->setCellValue("BP1", "Addr4 Contact Name");
		$sheet->setCellValue("BQ1", "Addr4 Salutation");
		$sheet->setCellValue("BR1", "Addr5 Line1");
		$sheet->setCellValue("BS1", "Addr5 Line2");
		$sheet->setCellValue("BT1", "Addr5 Line3");
		$sheet->setCellValue("BU1", "Addr5 Line4");
		$sheet->setCellValue("BV1", "Addr5 City");
		$sheet->setCellValue("BW1", "Addr5 State/District");
		$sheet->setCellValue("BX1", "Addr5 Postcode");
		$sheet->setCellValue("BY1", "Addr5 Country");
		$sheet->setCellValue("BZ1", "Addr5 Phone #1");
		$sheet->setCellValue("CA1", "Addr5 Phone #2");
		$sheet->setCellValue("CB1", "Addr5 Phone #3");
		$sheet->setCellValue("CC1", "Addr5 Fax #");
		$sheet->setCellValue("CD1", "Addr5 Email");
		$sheet->setCellValue("CE1", "Addr5 WWW");
		$sheet->setCellValue("CF1", "Addr5 Contact Name");
		$sheet->setCellValue("CG1", "Addr5 Salutation");
		$sheet->setCellValue("CH1", "Picture");
		$sheet->setCellValue("CI1", "Notes");
		$sheet->setCellValue("CJ1", "Identifiers");
		$sheet->setCellValue("CK1", "Custom List 1");
		$sheet->setCellValue("CL1", "Custom List 2");
		$sheet->setCellValue("CM1", "Custom List 3");
		$sheet->setCellValue("CN1", "Custom Field 1");
		$sheet->setCellValue("CO1", "Custom Field 2");
		$sheet->setCellValue("CP1", "Custom Field 3");
		$sheet->setCellValue("CQ1", "Billing Rate");
		$sheet->setCellValue("CR1", "Terms Payment is Due");
		$sheet->setCellValue("CS1", "Terms Discount Days");
		$sheet->setCellValue("CT1", "Terms Balance Due Days");
		$sheet->setCellValue("CU1", "Terms % Discount");
		$sheet->setCellValue("CV1", "Terms % Monthly Charge");
		$sheet->setCellValue("CW1", "Tax Code");
		$sheet->setCellValue("CX1", "Credit Limit");
		$sheet->setCellValue("CY1", "Tax ID No");
		$sheet->setCellValue("CZ1", "Volume Discount%");
		$sheet->setCellValue("DA1", "Sales/Purchase Layout");
		$sheet->setCellValue("DB1", "Price Level");
		$sheet->setCellValue("DC1", "Payment Method");
		$sheet->setCellValue("DD1", "Payment Notes");
		$sheet->setCellValue("DE1", "Name on Card");
		$sheet->setCellValue("DF1", "Card Number");
		$sheet->setCellValue("DG1", "Expiry Date");
		$sheet->setCellValue("DH1", "Account");
		$sheet->setCellValue("DI1", "Salesperson");
		$sheet->setCellValue("DJ1", "Salesperson Card ID");
		$sheet->setCellValue("DK1", "Comment");
		$sheet->setCellValue("DL1", "Shipping Method");
		$sheet->setCellValue("DM1", "Printed Form");
		$sheet->setCellValue("DN1", "Freight Tax Code");
		$sheet->setCellValue("DO1", "Use Customer's Tax Code");
		$sheet->setCellValue("DP1", "Receipt Memo");
		$sheet->setCellValue("DQ1", "Invoice/Purchase Order Delivery");
		$sheet->setCellValue("DR1", "Record ID");
		$sheet->setCellValue("DS1", "Customer UEN No");
		$sheet->setCellValue("DT1", "");
		
		$counter = 2;
		
		foreach($data['entries'] as $k=>$r)
		{
			
			$sheet->setCellValue("A$counter", $r['name']);
			$sheet->setCellValue("B$counter", $r['']);
			$sheet->setCellValueExplicit("C$counter", $r['account_number'], PHPExcel_Cell_DataType::TYPE_STRING);
			$sheet->setCellValue("D$counter", $r['']);
			$sheet->setCellValue("E$counter", $r['']);
			$sheet->setCellValue("F$counter", $r['address1']);
			$sheet->setCellValue("G$counter", $r['address2']);
			$sheet->setCellValue("H$counter", $r['']);
			$sheet->setCellValue("I$counter", $r['']);
			$sheet->setCellValue("J$counter", $r['']);
			$sheet->setCellValue("K$counter", $r['']);
			$sheet->setCellValue("L$counter", $r['pincode']);
			$sheet->setCellValue("M$counter", $r['']);
			$sheet->setCellValue("N$counter", $r['']);
			$sheet->setCellValue("O$counter", $r['work_phone']);
			$sheet->setCellValue("P$counter", $r['']);

			
			PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() ); 
			
			
			
			$counter++;
		}
		
		$excel->getActiveSheet()->getStyle("A1:DT1")->getFont()->getColor()->setARGB('FF466B9E');
		$excel->getActiveSheet()->getStyle("A1:DT1")->getFont()->setBold(true);
		
		$excel->getActiveSheet()->getStyle("J3:K$counter")->getNumberFormat()->setFormatCode('dd/mm/yyyy');
		$excel->getActiveSheet()->getStyle("G3:I$counter")->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);

		//focus to this cell
		$sheet->setSelectedCell("K1");
			
		//auto resize all cols
		foreach(array('A','B','C','D','E','F','G','H','I','J','K','L','M', 'N') as $col) {
			$sheet->getColumnDimension($col)->setAutoSize(true);
		}
		
		//$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$writer = PHPExcel_IOFactory::createWriter($excel, 'CSV');
		//$write_path = "files/01 - Customer Cards.xls";
		//$write_path = "files/01 - Customer Cards.txt";
		$write_path = "files/MYOB Export 01 Card - Customer Card.txt";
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
			die("The MYOB Report: $file doesn't exist");
		}
	}
	// End of MYOB - 01 - Customer Cards ---------------------------------- //

	
	// Start of 02 - Service Sales --------------------------------------- //
	function content_two($opening_date, $closing_date)
	{
		
		$sql = "SELECT * FROM applications a, borrowers b 
		WHERE 
		a.borrower_id = b.id AND 
		a.date BETWEEN  '$opening_date' AND '$closing_date'";
		
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
	
			while($r = mysqli_fetch_assoc($query))
			{
				
				$entries[] = array(
					'name' 			=> $r['name'].'('.$r['uid'].')',  
					'account_number'=> $r['account_number'], 
					'address1' 		=> $r['address1'], 
					'address2' 		=> $r['address2'], 
					'dates' 		=> $r['date'],
					'amount' 		=> $r['amount'], 
					'pincode' 		=> $r['pincode'], 
					'work_phone' 	=> $r['work_phone'], 
					
				);
				
			}
			
			$data['entries'] = $entries;

			return $data;
			
		}
		else
		{
			die("No Entries Found");
		}
		
	}

	function dump_excel_02($data)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Writer/CSV.php');
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Cell/AdvancedValueBinder.php');
		
		$excel = new PHPExcel();
		$sheet = $excel->getActiveSheet();
		
		$sheet->setCellValue("A1", "Co./Last Name");
		$sheet->setCellValue("B1", "First Name");
		$sheet->setCellValue("C1", "Addr1 Line1");
		$sheet->setCellValue("D1", "Addr1 Line2");
		$sheet->setCellValue("E1", "Addr1 Line3");
		$sheet->setCellValue("F1", "Addr1 Line4");
		$sheet->setCellValue("G1", "Destination Country");
		$sheet->setCellValue("H1", "Inclusive");
		$sheet->setCellValue("I1", "Invoice #");
		$sheet->setCellValue("J1", "Date");
		$sheet->setCellValue("K1", "Customer PO");
		$sheet->setCellValue("L1", "Ship Via");
		$sheet->setCellValue("M1", "Dlivery Status");
		$sheet->setCellValue("N1", "Description");
		$sheet->setCellValue("O1", "Account #");
		$sheet->setCellValue("P1", "Amount");
		$sheet->setCellValue("Q1", "Inc-Tax Amount");
		$sheet->setCellValue("R1", "Job");
		$sheet->setCellValue("S1", "Comment");
		$sheet->setCellValue("T1", "Journal Memo");
		$sheet->setCellValue("U1", "Salesperson Last Name");
		$sheet->setCellValue("V1", "Salesperson First Name");
		$sheet->setCellValue("W1", "Shipping Date");
		$sheet->setCellValue("X1", "Referral Source");
		$sheet->setCellValue("Y1", "Tax Code");
		$sheet->setCellValue("Z1", "Non-Tax Amount");
		$sheet->setCellValue("AA1", "GST Amount");
		$sheet->setCellValue("AB1", "Freight Amount");
		$sheet->setCellValue("AC1", "Inc-Tax Freight Amount");
		$sheet->setCellValue("AD1", "Freight Tax Code");
		$sheet->setCellValue("AE1", "Freight Non-GST Amount");
		$sheet->setCellValue("AF1", "Freight GST Amount");
		$sheet->setCellValue("AG1", "Sales Status");
		$sheet->setCellValue("AH1", "Currency Code");
		$sheet->setCellValue("AI1", "Exchange Rate");
		$sheet->setCellValue("AJ1", "Terms Payment is Due");
		$sheet->setCellValue("AK1", "Terms Discount Days");
		$sheet->setCellValue("AL1", "Terms Balance Due Days");
		$sheet->setCellValue("AM1", "Terms % Discount");
		$sheet->setCellValue("AN1", "Terms % Monthly Charge");
		$sheet->setCellValue("AO1", "Amount Paid");
		$sheet->setCellValue("AP1", "Payment Method");
		$sheet->setCellValue("AQ1", "Payment Notes");
		$sheet->setCellValue("AR1", "Name on Card");
		$sheet->setCellValue("AS1", "Card Number");
		$sheet->setCellValue("AT1", "Expiry Date");
		$sheet->setCellValue("AU1", "Authorisation Code");
		$sheet->setCellValue("AV1", "Account Number");
		$sheet->setCellValue("AW1", "Account Name");
		$sheet->setCellValue("AX1", "Cheque Number");
		$sheet->setCellValue("AY1", "Category");
		$sheet->setCellValue("AZ1", "Card ID");
		$sheet->setCellValue("BA1", "Record ID");
		
		
		$counter = 2;
		$name='';
		foreach($data['entries'] as $k=>$r)
		{
			
			$account = '2-2220';
			$sheet->setCellValue("A$counter", $r['name']);
			$sheet->setCellValue("B$counter", $r['']);
			$sheet->setCellValue("C$counter", $r['address1']);
			$sheet->setCellValue("D$counter", $r['address2']);
			//$sheet->setCellValueExplicit("C$counter", $r['address1'], PHPExcel_Cell_DataType::TYPE_STRING);
			$sheet->setCellValue("E$counter", $r['']);
			$sheet->setCellValue("F$counter", $r['']);
			$sheet->setCellValue("G$counter", $r['']);
			$sheet->setCellValue("H$counter", $r['']);
			$sheet->setCellValue("I$counter", $r['']);
			$sheet->setCellValue("J$counter", date('n/j/Y',strtotime($r['dates'])));
			$sheet->setCellValue("K$counter", $r['']);
			$sheet->setCellValue("L$counter", $r['']);
			$sheet->setCellValue("M$counter", $r['']);
			$sheet->setCellValue("N$counter", $r['']);
			$sheet->setCellValue("O$counter", ' '.$account.' ');
			$sheet->setCellValue("P$counter", $r['amount']);
			$sheet->setCellValue("Q$counter", $r['']);
			$sheet->setCellValue("R$counter", $r['']);
			$sheet->setCellValue("S$counter", $r['']);
			$sheet->setCellValue("T$counter", $r['']);
			$sheet->setCellValue("U$counter", $r['']);
			$sheet->setCellValue("V$counter", $r['']);
			$sheet->setCellValue("W$counter", $r['']);
			$sheet->setCellValue("X$counter", $r['']);
			$sheet->setCellValue("Y$counter", $r['']);
			$sheet->setCellValue("Z$counter", $r['']);
			$sheet->setCellValue("AA$counter", $r['']);
			$sheet->setCellValue("AB$counter", $r['']);
			$sheet->setCellValue("AC$counter", $r['']);
			$sheet->setCellValue("AD$counter", $r['']);
			$sheet->setCellValue("AE$counter", $r['']);
			$sheet->setCellValue("AF$counter", $r['']);
			$sheet->setCellValue("AG$counter", $r['']);
			$sheet->setCellValue("AH$counter", $r['']);
			$sheet->setCellValue("AI$counter", $r['']);
			$sheet->setCellValue("AJ$counter", $r['']);
			$sheet->setCellValue("AK$counter", $r['']);
			$sheet->setCellValue("AL$counter", $r['']);
			$sheet->setCellValue("AM$counter", $r['']);
			$sheet->setCellValue("AN$counter", $r['']);
			$sheet->setCellValue("AO$counter", $r['']);
			$sheet->setCellValue("AP$counter", $r['']);
			$sheet->setCellValue("AQ$counter", $r['']);
			$sheet->setCellValue("AR$counter", $r['']);
			$sheet->setCellValue("AS$counter", $r['']);
			$sheet->setCellValue("AT$counter", $r['']);
			$sheet->setCellValue("AU$counter", $r['']);
			$sheet->setCellValue("AV$counter", $r['']);
			$sheet->setCellValue("AW$counter", $r['']);
			$sheet->setCellValue("AX$counter", $r['']);
			$sheet->setCellValue("AY$counter", $r['']);
			$sheet->setCellValue("AZ$counter", $r['account_number']);
			$sheet->setCellValue("BA$counter", $r['']);
			
			PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() ); 
			$counter++;
			$counter++;
		}
		
		//$excel->getActiveSheet()->getStyle("A1:BA1")->getFont()->getColor()->setARGB('FF466B9E');
		//$excel->getActiveSheet()->getStyle("A1:BA1")->getFont()->setBold(true);
		
		$excel->getActiveSheet()->getStyle("J2:J$counter")->getNumberFormat()->setFormatCode('m/d/yyyy');
		$excel->getActiveSheet()->getStyle("J2:J$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		//$excel->getActiveSheet()->getStyle("O2:O$counter")->setQuotePrefix(true);
		//$excel->getActiveSheet()->getStyle("O2:O$counter")->getNumberFormat()->setFormatCode('m-yyyy');	
		//$excel->getActiveSheet()->getStyle("O2:O$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		//focus to this cell
		//$sheet->setSelectedCell("K1");
			
		//auto resize all cols
		foreach(array('A','B','C','D','E','F','G','H','I','J','K','L','M', 'N', 'O','AZ') as $col) {
			//$sheet->getColumnDimension($col)->setAutoSize(true);
		}
		
		$writer = PHPExcel_IOFactory::createWriter($excel, 'CSV');
		//$write_path = "files/02 - Service Sales.txt";
		$write_path = "files/MYOB Export 02 Sales - Service Sales.txt";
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
			die("The MYOB Report: $file doesn't exist");
		}
	}
	// End of 02 - Service Sales --------------------------------------- //


	// Start of 03 - Loan Disbursement --------------------------------------- //
	function content_three($opening_date, $closing_date)
	{
		
		$sql = "SELECT *, d.date as d_date, p.name as c_name, b.name as b_name 
		FROM applications a, borrowers b, disbursements d, payment_types p 
		WHERE 
		a.borrower_id = b.id AND
		a.id = d.application_id AND
		d.payment_type_id = p.id AND 
		a.date BETWEEN  '$opening_date' AND '$closing_date'";
		
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
	
			while($r = mysqli_fetch_assoc($query))
			{
				
				$entries[] = array(
					'name' 			=> $r['b_name'].'('.$r['uid'].')',  
					'account_number'=> $r['account_number'], 
					'address1' 		=> $r['address1'], 
					'address2' 		=> $r['address2'], 
					'dates' 		=> $r['d_date'],
					'amount' 		=> $r['amount'], 
					'pincode' 		=> $r['pincode'], 
					'work_phone' 	=> $r['work_phone'], 
					'txn_no' 		=> $r['transaction_number'],
					'payment_type_name' 		=> $r['c_name'],
				);
				
			}
			
			$data['entries'] = $entries;

			return $data;
			
		}
		else
		{
			die("No Entries Found");
		}
		
	}

	function dump_excel_03($data)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Writer/CSV.php');

		require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Cell/AdvancedValueBinder.php');
		
		$excel = new PHPExcel();
		$sheet = $excel->getActiveSheet();
		
		$sheet->setCellValue("A1", "Cheque Account");
		$sheet->setCellValue("B1", "Cheque #");
		$sheet->setCellValue("C1", "Date");
		$sheet->setCellValue("D1", "Inclusive");
		$sheet->setCellValue("E1", "Co./Last Name");
		$sheet->setCellValue("F1", "First Name");
		$sheet->setCellValue("G1", "Addr1 Line1");
		$sheet->setCellValue("H1", "Addr1 Line2");
		$sheet->setCellValue("I1", "Addr1 Line3");
		$sheet->setCellValue("J1", "Addr1 Line4");
		$sheet->setCellValue("K1", "Memo");
		$sheet->setCellValue("L1", "Allocation Account #");
		$sheet->setCellValue("M1", "Ex-Tax Amount");
		$sheet->setCellValue("N1", "Inc-Tax Amount");
		$sheet->setCellValue("O1", "job_no");
		$sheet->setCellValue("P1", "Tax Code:");
		$sheet->setCellValue("Q1", "Non GST Amount");
		$sheet->setCellValue("R1", "GST Amount");
		$sheet->setCellValue("S1", "Import Duty Amount");
		$sheet->setCellValue("T1", "Printed:");
		$sheet->setCellValue("U1", "Currency Code");
		$sheet->setCellValue("V1", "Exchange Rate");
		$sheet->setCellValue("W1", "Allocation Memo");
//		$sheet->setCellValue("W1", "Shipping Date");
		$sheet->setCellValue("X1", "Category");
		$sheet->setCellValue("Y1", "Card ID");
		$sheet->setCellValue("Z1", "Record ID");
		$sheet->setCellValue("AA1", "Delivery Status");
		
		$counter = 2;
		$name='';
		foreach($data['entries'] as $k=>$r)
		{
			$account=" 1-2110";
			$sheet->setCellValue("A$counter", $account);
			$sheet->setCellValue("B$counter", $r['txn_no']);
			$sheet->setCellValue("C$counter", date('n/j/Y',strtotime($r['dates'])));
			$sheet->setCellValue("D$counter", $r['']);
			$sheet->setCellValue("E$counter", $r['name']);
			$sheet->setCellValue("F$counter", $r['']);
			$sheet->setCellValue("G$counter", $r['address1']);
			$sheet->setCellValue("H$counter", $r['address2']);
			$sheet->setCellValue("I$counter", $r['']);
			$sheet->setCellValue("J$counter", $r['']);
			$sheet->setCellValue("K$counter", $r['payment_type_name']);
			$sheet->setCellValue("L$counter", '');
			$sheet->setCellValue("M$counter", $r['amount']);
			$sheet->setCellValue("N$counter", $r['amount']);
			$sheet->setCellValue("O$counter", $r['']);
			$sheet->setCellValue("P$counter", $r['']);
			$sheet->setCellValue("Q$counter", $r['id']);
			$sheet->setCellValue("R$counter", $r['']);
			$sheet->setCellValue("S$counter", $r['']);
			$sheet->setCellValue("T$counter", $r['']);
			$sheet->setCellValue("U$counter", $r['']);
			$sheet->setCellValue("V$counter", $r['']);
			$sheet->setCellValue("W$counter", $r['']);
			//$sheet->setCellValue("W$counter", $r['']);
			$sheet->setCellValue("X$counter", $r['']);
			$sheet->setCellValue("Y$counter", $r['account_number']);
			$sheet->setCellValue("Z$counter", $r['']);
			$sheet->setCellValue("AA$counter", $r['']);
			
			PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() ); 
			
			$counter++;
			//$account=" 4-1000";
			$sheet->setCellValue("A$counter", '');
			$sheet->setCellValue("B$counter", $r['txn_no']);
			$sheet->setCellValue("C$counter", date('n/j/Y',strtotime($r['dates'])));
			$sheet->setCellValue("D$counter", $r['']);
			$sheet->setCellValue("E$counter", $r['name']);
			$sheet->setCellValue("F$counter", $r['']);
			$sheet->setCellValue("G$counter", $r['address1']);
			$sheet->setCellValue("H$counter", $r['address2']);
			$sheet->setCellValue("I$counter", $r['']);
			$sheet->setCellValue("J$counter", $r['']);
			$sheet->setCellValue("K$counter", $r['payment_type_name']);
			$sheet->setCellValue("L$counter", $account);
			$sheet->setCellValue("M$counter", $r['amount']);
			$sheet->setCellValue("N$counter", $r['amount']);
			$sheet->setCellValue("O$counter", $r['']);
			$sheet->setCellValue("P$counter", $r['']);
			$sheet->setCellValue("Q$counter", $r['id']);
			$sheet->setCellValue("R$counter", $r['']);
			$sheet->setCellValue("S$counter", $r['']);
			$sheet->setCellValue("T$counter", $r['']);
			$sheet->setCellValue("U$counter", $r['']);
			$sheet->setCellValue("V$counter", $r['']);
			$sheet->setCellValue("W$counter", $r['']);
			//$sheet->setCellValue("W$counter", $r['']);
			$sheet->setCellValue("X$counter", $r['']);
			$sheet->setCellValue("Y$counter", '');
			$sheet->setCellValue("Z$counter", $r['']);
			$sheet->setCellValue("AA$counter", $r['']);
			
			PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() ); 
			
			$counter++;
			$counter++;
		}
		
		$excel->getActiveSheet()->getStyle("A1:AA1")->getFont()->getColor()->setARGB('FF466B9E');
		$excel->getActiveSheet()->getStyle("A1:AA1")->getFont()->setBold(true);
		
		//$excel->getActiveSheet()->getStyle("A2:A$counter")->getNumberFormat()->setFormatCode('m-yyyy');	
		//$excel->getActiveSheet()->getStyle("A2:A$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		$excel->getActiveSheet()->getStyle("C2:C$counter")->getNumberFormat()->setFormatCode('m/d/yyyy');
		$excel->getActiveSheet()->getStyle("C2:C$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		//$excel->getActiveSheet()->getStyle("L2:L$counter")->getNumberFormat()->setFormatCode('m-yyyy');	
		//$excel->getActiveSheet()->getStyle("L2:L$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		//focus to this cell
		$sheet->setSelectedCell("K1");
			
		//auto resize all cols
		foreach(array('A','B','C','D','E','F','G','H','I','J','K','L','M', 'N', 'O', 'Y', 'AZ') as $col) {
			$sheet->getColumnDimension($col)->setAutoSize(true);
		}
		
		$writer = PHPExcel_IOFactory::createWriter($excel, 'CSV');
		$write_path = "files/03 - Loan Disbursement.txt";
		$write_path = "files/MYOB Export 03 Disbursement - Spend Money - Loan Disbursement.txt";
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
			die("The MYOB Report: $file doesn't exist");
		}
	}
	// End of 03 - Loan Disbursement --------------------------------------- //

	// Start of 04 - Principal --------------------------------------- //
	function content_four($opening_date, $closing_date)
	{
		
		$sql = "SELECT *, r.date as r_date, r.transaction_number as txn_no 
		FROM applications a, borrowers b, repayments r
		WHERE 
		a.borrower_id = b.id AND
		a.id = r.application_id AND
		r.date BETWEEN  '$opening_date' AND '$closing_date'";
		
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
	
			while($r = mysqli_fetch_assoc($query))
			{
				
				$entries[] = array(
					'name' 			=> $r['name'].'('.$r['uid'].')',  
					'account_number'=> $r['account_number'], 
					'dates' 		=> $r['date'],
					'r_dates' 		=> $r['r_date'],
					'principal'		=> $r['principal'], 
					'pincode' 		=> $r['pincode'], 
					'work_phone' 	=> $r['work_phone'], 
					'txn_no' 		=> $r['txn_no'],
					'remarks' 		=> $r['remarks'],
				);
				
			}
			
			$data['entries'] = $entries;

			return $data;
			
		}
		else
		{
			die("No Entries Found");
		}
		
	}

	function dump_excel_04($data)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Writer/CSV.php');
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Cell/AdvancedValueBinder.php');
		
		$excel = new PHPExcel();
		$sheet = $excel->getActiveSheet();
		
		$sheet->setCellValue("A1", "Co./Last Name");
		$sheet->setCellValue("B1", "First Name");
		$sheet->setCellValue("C1", "Deposit Account #");
		$sheet->setCellValue("D1", "ID #");
		$sheet->setCellValue("E1", "Receipt Date");
		$sheet->setCellValue("F1", "Invoice #");
		$sheet->setCellValue("G1", "Customer PO #");
		$sheet->setCellValue("H1", "Invoice Date");
		$sheet->setCellValue("I1", "Amount Applied");
		$sheet->setCellValue("J1", "Memo");
		$sheet->setCellValue("K1", "Currency Code");
		$sheet->setCellValue("L1", "Exchange Rate");
		$sheet->setCellValue("M1", "GainLoss Tax Code");
		$sheet->setCellValue("N1", "Payment Method");
		$sheet->setCellValue("O1", "Payment Notes");
		$sheet->setCellValue("P1", "Name on Card");
		$sheet->setCellValue("Q1", "Card Number");
		$sheet->setCellValue("R1", "Expiry Date");
		$sheet->setCellValue("S1", "Authorisation Code");
		$sheet->setCellValue("T1", "Account Number");
		$sheet->setCellValue("U1", "Account Name");
		$sheet->setCellValue("V1", "Cheque Number");
		$sheet->setCellValue("W1", "Card ID");
		$sheet->setCellValue("X1", "Record ID");
		
		$counter = 2;
		$name='';
		foreach($data['entries'] as $k=>$r)
		{
			
			if(empty($r['principal'])) continue;
			
			if($r['principal']!='0'){
			
			$account=' 1-2120';
			$sheet->setCellValue("A$counter", $r['name']);
			$sheet->setCellValue("B$counter", $r['']);
			$sheet->setCellValue("C$counter", $account);
			$sheet->setCellValue("D$counter", $r['id']);
			//$sheet->setCellValue("E$counter", $r['r_dates']);
			$sheet->setCellValue("E$counter", date('n/j/Y',strtotime($r['r_dates'])));
			$sheet->setCellValue("F$counter", $r['']);
			$sheet->setCellValue("G$counter", $r['']);
			$sheet->setCellValue("H$counter", $r['']);
			$sheet->setCellValue("I$counter", $r['principal']);
			$sheet->setCellValue("J$counter", $r['remarks']);
			$sheet->setCellValue("K$counter", $r['']);
			$sheet->setCellValue("L$counter", $r['']);
			$sheet->setCellValue("M$counter", $r['']);
			$sheet->setCellValue("N$counter", $r['']);
			$sheet->setCellValue("O$counter", $r['']);
			$sheet->setCellValue("P$counter", $r['']);
			$sheet->setCellValue("Q$counter", $r['']);
			$sheet->setCellValue("R$counter", $r['']);
			$sheet->setCellValue("S$counter", $r['']);
			$sheet->setCellValue("T$counter", $r['']);
			$sheet->setCellValue("U$counter", $r['']);
			$sheet->setCellValue("V$counter", $r['txn_no']);
			$sheet->setCellValue("W$counter", $r['account_number']);
			$sheet->setCellValue("X$counter", $r['']);
			
			PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() ); 
			
			$counter++;
			$counter++;
			}
		}
		
		$excel->getActiveSheet()->getStyle("A1:AA1")->getFont()->getColor()->setARGB('FF466B9E');
		$excel->getActiveSheet()->getStyle("A1:AA1")->getFont()->setBold(true);

		//$excel->getActiveSheet()->getStyle("C2:C$counter")->getNumberFormat()->setFormatCode('m-yyyy');	
		//$excel->getActiveSheet()->getStyle("C2:C$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		$excel->getActiveSheet()->getStyle("E2:E$counter")->getNumberFormat()->setFormatCode('m/d/yyyy');
		$excel->getActiveSheet()->getStyle("E2:E$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		//focus to this cell
		$sheet->setSelectedCell("K1");
			
		//auto resize all cols
		foreach(array('A','B','C','D','E','F','G','H','I','J','K','L','M', 'N', 'V', 'W', 'AZ') as $col) {
			$sheet->getColumnDimension($col)->setAutoSize(true);
		}
		
		$writer = PHPExcel_IOFactory::createWriter($excel, 'CSV');
		$write_path = "files/04 - Principal.txt";
		$write_path = "files/MYOB Export 04 Receipts - Receive Payments - Principal.txt";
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
			die("The MYOB Report: $file doesn't exist");
		}
	}
	// End of 04 - Principal --------------------------------------- //
	

	// Start of 05 - Interest --------------------------------------- //
	function content_five($opening_date, $closing_date)
	{
		
		$sql = "SELECT *, r.date as r_date, r.transaction_number as txn_no 
		FROM applications a, borrowers b, repayments r
		WHERE 
		a.borrower_id = b.id AND
		a.id = r.application_id AND
		r.date BETWEEN  '$opening_date' AND '$closing_date'";
		
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
	
			while($r = mysqli_fetch_assoc($query))
			{
				
				$entries[] = array(
					'name' 			=> $r['id'],  
					'name' 			=> $r['name'].'('.$r['uid'].')',  
					'account_number'=> $r['account_number'], 
					'dates' 		=> $r['date'],
					'r_dates' 		=> $r['r_date'],
					'interest'		=> $r['interest'], 
					'pincode' 		=> $r['pincode'], 
					'work_phone' 	=> $r['work_phone'], 
					'txn_no' 		=> $r['txn_no'],
					'remarks' 		=> $r['remarks'],
				);
				
			}
			
			$data['entries'] = $entries;

			return $data;
			
		}
		else
		{
			die("No Entries Found");
		}
		
	}

	function dump_excel_05($data)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Writer/CSV.php');

		require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Cell/AdvancedValueBinder.php');
		
		$excel = new PHPExcel();
		$sheet = $excel->getActiveSheet();
		
		$sheet->setCellValue("A1", "Deposit Account");
		$sheet->setCellValue("B1", "ID #");
		$sheet->setCellValue("C1", "Date");
		$sheet->setCellValue("D1", "Co./Last Name");
		$sheet->setCellValue("E1", "First Name");
		$sheet->setCellValue("F1", "Memo");
		$sheet->setCellValue("G1", "Inclusive");
		$sheet->setCellValue("H1", "Allocation Account #");
		$sheet->setCellValue("I1", "Ex-Tax Amount");
		$sheet->setCellValue("J1", "Inc-Tax Amount");
		$sheet->setCellValue("K1", "job_no");
		$sheet->setCellValue("L1", "Tax Code:");
		$sheet->setCellValue("M1", "Non GST Amount");
		$sheet->setCellValue("N1", "GST Amount");
		$sheet->setCellValue("O1", "Currency Code");
		$sheet->setCellValue("P1", "Exchange Rate");
		$sheet->setCellValue("Q1", "Payment Method");
		$sheet->setCellValue("R1", "Account Name");
		$sheet->setCellValue("S1", "Account Number");
		$sheet->setCellValue("T1", "Cheque Number");
		$sheet->setCellValue("U1", "Card Number");
		$sheet->setCellValue("V1", "Name on Card");
		$sheet->setCellValue("W1", "Expiry Date");
		$sheet->setCellValue("X1", "Authorisation Code");
		$sheet->setCellValue("Y1", "Notes");
		$sheet->setCellValue("Z1", "Allocation Memo");
		$sheet->setCellValue("AA1", "Category");
		$sheet->setCellValue("AB1", "Card ID");
		$sheet->setCellValue("AC1", "Record ID");
		
		$counter = 2;
		foreach($data['entries'] as $k=>$r)
		{
			if(empty($r['interest'])) continue;
			
			if($r['interest']!='0'){
			//$all_account = '`'.'4-1000';
			$d_acount=' 1-2120';
			$all_account = '';
			$sheet->setCellValue("A$counter", $d_acount);
			$sheet->setCellValue("B$counter", $r['']);
			$sheet->setCellValue("C$counter", date('n/j/Y',strtotime($r['r_dates'])));
			$sheet->setCellValue("D$counter", $r['name']);
			$sheet->setCellValue("E$counter", $r['']);
			$sheet->setCellValue("F$counter", $r['remarks']);
			$sheet->setCellValue("G$counter", $r['']);
			$sheet->setCellValue("H$counter", $all_account);
			$sheet->setCellValue("I$counter", $r['interest']);
			$sheet->setCellValue("J$counter", $r['interest']);
			$sheet->setCellValue("K$counter", $r['id']);
			$sheet->setCellValue("L$counter", $r['']);
			$sheet->setCellValue("M$counter", $r['']);
			$sheet->setCellValue("N$counter", $r['']);
			$sheet->setCellValue("O$counter", $r['']);
			$sheet->setCellValue("P$counter", $r['']);
			$sheet->setCellValue("Q$counter", $r['']);
			$sheet->setCellValue("R$counter", $r['']);
			$sheet->setCellValue("S$counter", $r['']);
			$sheet->setCellValue("T$counter", $r['']);
			$sheet->setCellValue("U$counter", $r['']);
			$sheet->setCellValue("V$counter", $r['']);
			$sheet->setCellValue("W$counter", $r['']);
			$sheet->setCellValue("X$counter", $r['']);
			$sheet->setCellValue("Y$counter", $r['']);
			$sheet->setCellValue("Z$counter", $r['']);
			$sheet->setCellValue("AA$counter", $r['']);
			$sheet->setCellValue("AB$counter", $r['account_number']);
			$sheet->setCellValue("AC$counter", $r['']);
			
			//PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() ); 
			$counter++;

			$all_account = ' 4-1000';
			$sheet->setCellValue("A$counter", '');
			$sheet->setCellValue("B$counter", $r['']);
			$sheet->setCellValue("C$counter", date('n/j/Y',strtotime($r['r_dates'])));
			$sheet->setCellValue("D$counter", $r['name']);
			$sheet->setCellValue("E$counter", $r['']);
			$sheet->setCellValue("F$counter", $r['remarks']);
			$sheet->setCellValue("G$counter", $r['']);
			$sheet->setCellValue("H$counter", $all_account);
			$sheet->setCellValue("I$counter", $r['interest']);
			$sheet->setCellValue("J$counter", $r['interest']);
			$sheet->setCellValue("K$counter", $r['id']);
			$sheet->setCellValue("L$counter", $r['']);
			$sheet->setCellValue("M$counter", $r['']);
			$sheet->setCellValue("N$counter", $r['']);
			$sheet->setCellValue("O$counter", $r['']);
			$sheet->setCellValue("P$counter", $r['']);
			$sheet->setCellValue("Q$counter", $r['']);
			$sheet->setCellValue("R$counter", $r['']);
			$sheet->setCellValue("S$counter", $r['']);
			$sheet->setCellValue("T$counter", $r['']);
			$sheet->setCellValue("U$counter", $r['']);
			$sheet->setCellValue("V$counter", $r['']);
			$sheet->setCellValue("W$counter", $r['']);
			$sheet->setCellValue("X$counter", $r['']);
			$sheet->setCellValue("Y$counter", $r['']);
			$sheet->setCellValue("Z$counter", $r['']);
			$sheet->setCellValue("AA$counter", $r['']);
			$sheet->setCellValue("AB$counter", $r['account_number']);
			$sheet->setCellValue("AC$counter", $r['']);
			
			//PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() ); 
			$counter++;
			$counter++;
			}
		}
		/*
		$excel->getActiveSheet()->getStyle("A1:AC1")->getFont()->getColor()->setARGB('FF466B9E');
		$excel->getActiveSheet()->getStyle("A1:AC1")->getFont()->setBold(true);

		$excel->getActiveSheet()->getStyle("A2:A$counter")->getNumberFormat()->setFormatCode('m-yyyy');	
		$excel->getActiveSheet()->getStyle("A2:A$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		*/
		$excel->getActiveSheet()->getStyle("C2:C$counter")->getNumberFormat()->setFormatCode('m/d/yyyy');
		$excel->getActiveSheet()->getStyle("C2:C$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		/*
		$excel->getActiveSheet()->getStyle("H2:H$counter")->getNumberFormat()->setFormatCode('m-yyyy');	
		$excel->getActiveSheet()->getStyle("H2:H$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		//focus to this cell
		$sheet->setSelectedCell("K1");
		*/	
		//auto resize all cols
		foreach(array('A','B','C','D','E','F','G','H','I','J','K','L','M', 'N', 'V', 'W', 'AB') as $col) {
			//$sheet->getColumnDimension($col)->setAutoSize(true);
		}
		
		$writer = PHPExcel_IOFactory::createWriter($excel, 'CSV');
		//$writer = PHPExcel_IOFactory::createWriter($excel, 'CSV')->setDelimiter("\t")->setEnclosure('');
		$write_path = "files/05 - Interest.txt";
		$write_path = "files/MYOB Export 05 Receipts - Receive Money - Interest.txt";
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
			die("The MYOB Report: $file doesn't exist");
		}
	}
	// End of 05 - Interest --------------------------------------- //

	// Start of 06 - Permitted Fees --------------------------------------- //
	function content_six($opening_date, $closing_date)
	{
		
		$sql = "SELECT *, r.date as r_date, r.transaction_number as txn_no 
		FROM applications a, borrowers b, repayments r
		WHERE 
		a.borrower_id = b.id AND
		a.id = r.application_id AND
		r.date BETWEEN  '$opening_date' AND '$closing_date'";
		
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
	
			while($r = mysqli_fetch_assoc($query))
			{
				
				$entries[] = array(
					'id' 			=> $r['id'],  
					'name' 			=> $r['name'].'('.$r['uid'].')',  
					'account_number'=> $r['account_number'], 
					'dates' 		=> $r['date'],
					'r_dates' 		=> $r['r_date'],
					'tax_amount'	=> $r['late_fee'] + $r['late_interest'], 
					'pincode' 		=> $r['pincode'], 
					'work_phone' 	=> $r['work_phone'], 
					'txn_no' 		=> $r['txn_no'],
					'remarks' 		=> $r['remarks'],
				);
				
			}
			
			$data['entries'] = $entries;

			return $data;
			
		}
		else
		{
			die("No Entries Found");
		}
		
	}

	function dump_excel_06($data)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Writer/CSV.php');
		
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Cell/AdvancedValueBinder.php');
		
		$excel = new PHPExcel();
		$sheet = $excel->getActiveSheet();
		
		$sheet->setCellValue("A1", "Deposit Account");
		$sheet->setCellValue("B1", "ID #");
		$sheet->setCellValue("C1", "Date");
		$sheet->setCellValue("D1", "Co./Last Name");
		$sheet->setCellValue("E1", "First Name");
		$sheet->setCellValue("F1", "Memo");
		$sheet->setCellValue("G1", "Inclusive");
		$sheet->setCellValue("H1", "Allocation Account #");
		$sheet->setCellValue("I1", "Ex-Tax Amount");
		$sheet->setCellValue("J1", "Inc-Tax Amount");
		$sheet->setCellValue("K1", "job_no");
		$sheet->setCellValue("L1", "Tax Code:");
		$sheet->setCellValue("M1", "Non GST Amount");
		$sheet->setCellValue("N1", "GST Amount");
		$sheet->setCellValue("O1", "Currency Code");
		$sheet->setCellValue("P1", "Exchange Rate");
		$sheet->setCellValue("Q1", "Payment Method");
		$sheet->setCellValue("R1", "Account Name");
		$sheet->setCellValue("S1", "Account Number");
		$sheet->setCellValue("T1", "Cheque Number");
		$sheet->setCellValue("U1", "Card Number");
		$sheet->setCellValue("V1", "Name on Card");
		$sheet->setCellValue("W1", "Expiry Date");
		$sheet->setCellValue("X1", "Authorisation Code");
		$sheet->setCellValue("Y1", "Notes");
		$sheet->setCellValue("Z1", "Allocation Memo");
		$sheet->setCellValue("AA1", "Category");
		$sheet->setCellValue("AB1", "Card ID");
		$sheet->setCellValue("AC1", "Record ID");
		
		$counter = 2;
		foreach($data['entries'] as $k=>$r)
		{
			/*
			$all_account = '`'.'4-1150';
			$sheet->setCellValue("A$counter", '1-2120');
			$sheet->setCellValue("B$counter", $r['']);
			$sheet->setCellValue("C$counter", $r['r_dates']);
			$sheet->setCellValue("D$counter", $r['name']);
			$sheet->setCellValue("E$counter", $r['']);
			$sheet->setCellValue("F$counter", $r['remarks']);
			$sheet->setCellValue("G$counter", $r['']);
			$sheet->setCellValue("H$counter", $all_account);
			$sheet->setCellValue("I$counter", $r['tax_amount']);
			$sheet->setCellValue("J$counter", $r['tax_amount']);
			$sheet->setCellValue("K$counter", $r['']);
			$sheet->setCellValue("L$counter", $r['']);
			$sheet->setCellValue("M$counter", $r['']);
			$sheet->setCellValue("N$counter", $r['']);
			$sheet->setCellValue("O$counter", $r['']);
			$sheet->setCellValue("P$counter", $r['']);
			$sheet->setCellValue("Q$counter", $r['']);
			$sheet->setCellValue("R$counter", $r['']);
			$sheet->setCellValue("S$counter", $r['']);
			$sheet->setCellValue("T$counter", $r['']);
			$sheet->setCellValue("U$counter", $r['']);
			$sheet->setCellValue("V$counter", $r['']);
			$sheet->setCellValue("W$counter", $r['']);
			$sheet->setCellValue("X$counter", $r['']);
			$sheet->setCellValue("Y$counter", $r['']);
			$sheet->setCellValue("Z$counter", $r['']);
			$sheet->setCellValue("AA$counter", $r['']);
			$sheet->setCellValue("AB$counter", $r['account_number']);
			$sheet->setCellValue("AC$counter", $r['']);
			
			PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() ); 
			
			$counter++;
			$counter++;
			*/
			if(empty($r['tax_amount'])) continue;
			
			if($r['tax_amount']!='0'){
			//$all_account = '`'.'4-1000';
			$d_acount = ' 1-2120';
			
			$sheet->setCellValue("A$counter", $d_acount);
			$sheet->setCellValue("B$counter", $r['']);
			$sheet->setCellValue("C$counter", date('n/j/Y',strtotime($r['r_dates'])));
			$sheet->setCellValue("D$counter", $r['name']);
			$sheet->setCellValue("E$counter", $r['']);
			$sheet->setCellValue("F$counter", $r['remarks']);
			$sheet->setCellValue("G$counter", $r['']);
			$sheet->setCellValue("H$counter", $all_account);
			$sheet->setCellValue("I$counter", $r['tax_amount']);
			$sheet->setCellValue("J$counter", $r['tax_amount']);
			$sheet->setCellValue("K$counter", $r['id']);
			$sheet->setCellValue("L$counter", $r['']);
			$sheet->setCellValue("M$counter", $r['']);
			$sheet->setCellValue("N$counter", $r['']);
			$sheet->setCellValue("O$counter", $r['']);
			$sheet->setCellValue("P$counter", $r['']);
			$sheet->setCellValue("Q$counter", $r['']);
			$sheet->setCellValue("R$counter", $r['']);
			$sheet->setCellValue("S$counter", $r['']);
			$sheet->setCellValue("T$counter", $r['']);
			$sheet->setCellValue("U$counter", $r['']);
			$sheet->setCellValue("V$counter", $r['']);
			$sheet->setCellValue("W$counter", $r['']);
			$sheet->setCellValue("X$counter", $r['']);
			$sheet->setCellValue("Y$counter", $r['']);
			$sheet->setCellValue("Z$counter", $r['']);
			$sheet->setCellValue("AA$counter", $r['']);
			$sheet->setCellValue("AB$counter", $r['account_number']);
			$sheet->setCellValue("AC$counter", $r['']);
			
			//PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() ); 
			$counter++;

			$all_account = ' 4-1000';
			$sheet->setCellValue("A$counter", '');
			$sheet->setCellValue("B$counter", $r['']);
			$sheet->setCellValue("C$counter", date('n/j/Y',strtotime($r['r_dates'])));
			$sheet->setCellValue("D$counter", $r['name']);
			$sheet->setCellValue("E$counter", $r['']);
			$sheet->setCellValue("F$counter", $r['remarks']);
			$sheet->setCellValue("G$counter", $r['']);
			$sheet->setCellValue("H$counter", $all_account);
			$sheet->setCellValue("I$counter", $r['tax_amount']);
			$sheet->setCellValue("J$counter", $r['tax_amount']);
			$sheet->setCellValue("K$counter", $r['id']);
			$sheet->setCellValue("L$counter", $r['']);
			$sheet->setCellValue("M$counter", $r['']);
			$sheet->setCellValue("N$counter", $r['']);
			$sheet->setCellValue("O$counter", $r['']);
			$sheet->setCellValue("P$counter", $r['']);
			$sheet->setCellValue("Q$counter", $r['']);
			$sheet->setCellValue("R$counter", $r['']);
			$sheet->setCellValue("S$counter", $r['']);
			$sheet->setCellValue("T$counter", $r['']);
			$sheet->setCellValue("U$counter", $r['']);
			$sheet->setCellValue("V$counter", $r['']);
			$sheet->setCellValue("W$counter", $r['']);
			$sheet->setCellValue("X$counter", $r['']);
			$sheet->setCellValue("Y$counter", $r['']);
			$sheet->setCellValue("Z$counter", $r['']);
			$sheet->setCellValue("AA$counter", $r['']);
			$sheet->setCellValue("AB$counter", $r['account_number']);
			$sheet->setCellValue("AC$counter", $r['']);
			
			//PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() ); 
			$counter++;
			$counter++;
			}
			
		}
		
		$excel->getActiveSheet()->getStyle("A1:AC1")->getFont()->getColor()->setARGB('FF466B9E');
		$excel->getActiveSheet()->getStyle("A1:AC1")->getFont()->setBold(true);

		//$excel->getActiveSheet()->getStyle("A2:A$counter")->getNumberFormat()->setFormatCode('m-yyyy');	
		//$excel->getActiveSheet()->getStyle("A2:A$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		$excel->getActiveSheet()->getStyle("C2:C$counter")->getNumberFormat()->setFormatCode('m/d/yyyy');
		$excel->getActiveSheet()->getStyle("C2:C$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		//$excel->getActiveSheet()->getStyle("H2:H$counter")->getNumberFormat()->setFormatCode('m-yyyy');	
		//$excel->getActiveSheet()->getStyle("H2:H$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		//focus to this cell
		$sheet->setSelectedCell("K1");
			
		//auto resize all cols
		foreach(array('A','B','C','D','E','F','G','H','I','J','K','L','M', 'N', 'V', 'W', 'AB') as $col) {
			$sheet->getColumnDimension($col)->setAutoSize(true);
		}
		
		$writer = PHPExcel_IOFactory::createWriter($excel, 'CSV');
		$write_path = "files/06 - Permitted Fees.txt";
		$write_path = "files/MYOB Export 06 Receipts - Receive Money - Permitted Fees.txt";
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
			die("The MYOB Report: $file doesn't exist");
		}
	}
	// End of 06 - Permitted Fees --------------------------------------- //

	// Start of 07 - Unknown Receipt --------------------------------------- //
	function content_seven($opening_date, $closing_date)
	{
		/*
		$sql = "SELECT *, r.date as r_date, r.transaction_number as txn_no 
		FROM applications a, borrowers b, repayments r
		WHERE 
		a.borrower_id = b.id AND
		a.id = r.application_id AND
		r.date BETWEEN  '$opening_date' AND '$closing_date'";
		*/
		$sql = "SELECT * FROM `vouchers` where ledger_id=(SELECT id FROM `ledgers` where name like '%unknown%' limit 1) and date BETWEEN  '$opening_date' AND '$closing_date' and pay_type='O'";

		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
	
			while($r = mysqli_fetch_assoc($query))
			{
				
				$entries[] = array(
					'name' 			=> 'UR'.$r['id'],  
					'id' 			=> 'UR'.$r['id'],  
					'account_number'=> $r['account_number'], 
					'dates' 		=> $r['date'],
					'r_dates' 		=> $r['date'],
					'tax_amount'	=> $r['amount'], 
					'pincode' 		=> '', 
					'work_phone' 	=> '', 
					'txn_no' 		=> $r['id'],
					'remarks' 		=> $r['narration'],
				);
				
			}
			
			$data['entries'] = $entries;

			return $data;
			
		}
		else
		{
			die("No Entries Found");
		}
		
	}

	function dump_excel_07($data)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Writer/CSV.php');
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Cell/AdvancedValueBinder.php');
		
		$excel = new PHPExcel();
		$sheet = $excel->getActiveSheet();
		
		$sheet->setCellValue("A1", "Deposit Account");
		$sheet->setCellValue("B1", "ID #");
		$sheet->setCellValue("C1", "Date");
		$sheet->setCellValue("D1", "Co./Last Name");
		$sheet->setCellValue("E1", "First Name");
		$sheet->setCellValue("F1", "Memo");
		$sheet->setCellValue("G1", "Inclusive");
		$sheet->setCellValue("H1", "Allocation Account #");
		$sheet->setCellValue("I1", "Ex-Tax Amount");
		$sheet->setCellValue("J1", "Inc-Tax Amount");
		$sheet->setCellValue("K1", "job_no");
		$sheet->setCellValue("L1", "Tax Code:");
		$sheet->setCellValue("M1", "Non GST Amount");
		$sheet->setCellValue("N1", "GST Amount");
		$sheet->setCellValue("O1", "Currency Code");
		$sheet->setCellValue("P1", "Exchange Rate");
		$sheet->setCellValue("Q1", "Payment Method");
		$sheet->setCellValue("R1", "Account Name");
		$sheet->setCellValue("S1", "Account Number");
		$sheet->setCellValue("T1", "Cheque Number");
		$sheet->setCellValue("U1", "Card Number");
		$sheet->setCellValue("V1", "Name on Card");
		$sheet->setCellValue("W1", "Expiry Date");
		$sheet->setCellValue("X1", "Authorisation Code");
		$sheet->setCellValue("Y1", "Notes");
		$sheet->setCellValue("Z1", "Allocation Memo");
		$sheet->setCellValue("AA1", "Category");
		$sheet->setCellValue("AB1", "Card ID");
		$sheet->setCellValue("AC1", "Record ID");
		
		$counter = 2;
		foreach($data['entries'] as $k=>$r)
		{
			/*
			$sheet->setCellValue("A$counter", '1-2120');
			$sheet->setCellValue("B$counter", $r['']);
			$sheet->setCellValue("C$counter", $r['r_dates']);
			$sheet->setCellValue("D$counter", $r['name']);
			$sheet->setCellValue("E$counter", $r['']);
			$sheet->setCellValue("F$counter", $r['remarks']);
			$sheet->setCellValue("G$counter", $r['']);
			$sheet->setCellValue("H$counter", '1-2170');
			$sheet->setCellValue("I$counter", $r['']);
			$sheet->setCellValue("J$counter", $r['']);
			$sheet->setCellValue("K$counter", $r['']);
			$sheet->setCellValue("L$counter", $r['']);
			$sheet->setCellValue("M$counter", $r['']);
			$sheet->setCellValue("N$counter", $r['']);
			$sheet->setCellValue("O$counter", $r['']);
			$sheet->setCellValue("P$counter", $r['']);
			$sheet->setCellValue("Q$counter", $r['']);
			$sheet->setCellValue("R$counter", $r['']);
			$sheet->setCellValue("S$counter", $r['']);
			$sheet->setCellValue("T$counter", $r['']);
			$sheet->setCellValue("U$counter", $r['']);
			$sheet->setCellValue("V$counter", $r['']);
			$sheet->setCellValue("W$counter", $r['']);
			$sheet->setCellValue("X$counter", $r['']);
			$sheet->setCellValue("Y$counter", $r['']);
			$sheet->setCellValue("Z$counter", $r['']);
			$sheet->setCellValue("AA$counter", $r['']);
			$sheet->setCellValue("AB$counter", $r['account_number']);
			$sheet->setCellValue("AC$counter", $r['']);
			
			PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() ); 
			
			$counter++;
			$counter++;
			*/
			if(empty($r['tax_amount'])) continue;
			
			if($r['tax_amount']!='0'){
			//$all_account = '`'.'4-1000';
			$d_acount = ' 1-2120';
			
			$sheet->setCellValue("A$counter", $d_acount);
			$sheet->setCellValue("B$counter", $r['']);
			$sheet->setCellValue("C$counter", date('n/j/Y',strtotime($r['r_dates'])));
			$sheet->setCellValue("D$counter", $r['name']);
			$sheet->setCellValue("E$counter", $r['']);
			$sheet->setCellValue("F$counter", $r['remarks']);
			$sheet->setCellValue("G$counter", $r['']);
			$sheet->setCellValue("H$counter", $all_account);
			$sheet->setCellValue("I$counter", $r['tax_amount']);
			$sheet->setCellValue("J$counter", $r['tax_amount']);
			$sheet->setCellValue("K$counter", $r['id']);
			$sheet->setCellValue("L$counter", $r['']);
			$sheet->setCellValue("M$counter", $r['']);
			$sheet->setCellValue("N$counter", $r['']);
			$sheet->setCellValue("O$counter", $r['']);
			$sheet->setCellValue("P$counter", $r['']);
			$sheet->setCellValue("Q$counter", $r['']);
			$sheet->setCellValue("R$counter", $r['']);
			$sheet->setCellValue("S$counter", $r['']);
			$sheet->setCellValue("T$counter", $r['']);
			$sheet->setCellValue("U$counter", $r['']);
			$sheet->setCellValue("V$counter", $r['']);
			$sheet->setCellValue("W$counter", $r['']);
			$sheet->setCellValue("X$counter", $r['']);
			$sheet->setCellValue("Y$counter", $r['']);
			$sheet->setCellValue("Z$counter", $r['']);
			$sheet->setCellValue("AA$counter", $r['']);
			$sheet->setCellValue("AB$counter", $r['account_number']);
			$sheet->setCellValue("AC$counter", $r['']);
			
			//PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() ); 
			$counter++;

			$all_account = ' 1-2170';
			$sheet->setCellValue("A$counter", '');
			$sheet->setCellValue("B$counter", $r['']);
			$sheet->setCellValue("C$counter", date('n/j/Y',strtotime($r['r_dates'])));
			$sheet->setCellValue("D$counter", $r['name']);
			$sheet->setCellValue("E$counter", $r['']);
			$sheet->setCellValue("F$counter", $r['remarks']);
			$sheet->setCellValue("G$counter", $r['']);
			$sheet->setCellValue("H$counter", $all_account);
			$sheet->setCellValue("I$counter", $r['tax_amount']);
			$sheet->setCellValue("J$counter", $r['tax_amount']);
			$sheet->setCellValue("K$counter", $r['id']);
			$sheet->setCellValue("L$counter", $r['']);
			$sheet->setCellValue("M$counter", $r['']);
			$sheet->setCellValue("N$counter", $r['']);
			$sheet->setCellValue("O$counter", $r['']);
			$sheet->setCellValue("P$counter", $r['']);
			$sheet->setCellValue("Q$counter", $r['']);
			$sheet->setCellValue("R$counter", $r['']);
			$sheet->setCellValue("S$counter", $r['']);
			$sheet->setCellValue("T$counter", $r['']);
			$sheet->setCellValue("U$counter", $r['']);
			$sheet->setCellValue("V$counter", $r['']);
			$sheet->setCellValue("W$counter", $r['']);
			$sheet->setCellValue("X$counter", $r['']);
			$sheet->setCellValue("Y$counter", $r['']);
			$sheet->setCellValue("Z$counter", $r['']);
			$sheet->setCellValue("AA$counter", $r['']);
			$sheet->setCellValue("AB$counter", $r['account_number']);
			$sheet->setCellValue("AC$counter", $r['']);
			
			//PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() ); 
			$counter++;
			$counter++;
			}
			
		}
		
		$excel->getActiveSheet()->getStyle("A1:AC1")->getFont()->getColor()->setARGB('FF466B9E');
		$excel->getActiveSheet()->getStyle("A1:AC1")->getFont()->setBold(true);

		$excel->getActiveSheet()->getStyle("A2:A$counter")->getNumberFormat()->setFormatCode('m-yyyy');	
		$excel->getActiveSheet()->getStyle("A2:A$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		$excel->getActiveSheet()->getStyle("C2:C$counter")->getNumberFormat()->setFormatCode('yyyy-mm-dd');
		$excel->getActiveSheet()->getStyle("C2:C$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		$excel->getActiveSheet()->getStyle("H2:H$counter")->getNumberFormat()->setFormatCode('m-yyyy');	
		$excel->getActiveSheet()->getStyle("H2:H$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		//focus to this cell
		$sheet->setSelectedCell("K1");
			
		//auto resize all cols
		foreach(array('A','B','C','D','E','F','G','H','I','J','K','L','M', 'N', 'V', 'W', 'AB') as $col) {
			$sheet->getColumnDimension($col)->setAutoSize(true);
		}
		
		$writer = PHPExcel_IOFactory::createWriter($excel, 'CSV');
		$write_path = "files/07 - Unknown Receipt.txt";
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
			die("The MYOB Report: $file doesn't exist");
		}
	}
	// End of 07 - Unknown Receipt --------------------------------------- //

	// Start of 08 - Acceptance Fee --------------------------------------- //
	function content_eight($opening_date, $closing_date)
	{
		
		$sql = "SELECT *, r.date as r_date, r.transaction_number as txn_no 
		FROM applications a, borrowers b, repayments r
		WHERE 
		a.borrower_id = b.id AND
		a.id = r.application_id AND
		r.date BETWEEN  '$opening_date' AND '$closing_date'";
		
		$query = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($query) > 0)
		{
	
			while($r = mysqli_fetch_assoc($query))
			{
				
				$entries[] = array(
					'name' 			=> $r['name'].'('.$r['uid'].')',  
					'account_number'=> $r['account_number'], 
					'dates' 		=> $r['date'],
					'r_dates' 		=> $r['r_date'],
					'tax_amount'	=> $r['acceptance_fee'], 
					'pincode' 		=> $r['pincode'], 
					'work_phone' 	=> $r['work_phone'], 
					'txn_no' 		=> $r['txn_no'],
					'remarks' 		=> $r['remarks'],
				);
				
			}
			
			$data['entries'] = $entries;

			return $data;
			
		}
		else
		{
			die("No Entries Found");
		}
		
	}

	function dump_excel_08($data)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Writer/CSV.php');
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Cell/AdvancedValueBinder.php');
		
		$excel = new PHPExcel();
		$sheet = $excel->getActiveSheet();
		
		$sheet->setCellValue("A1", "Deposit Account");
		$sheet->setCellValue("B1", "ID #");
		$sheet->setCellValue("C1", "Date");
		$sheet->setCellValue("D1", "Co./Last Name");
		$sheet->setCellValue("E1", "First Name");
		$sheet->setCellValue("F1", "Memo");
		$sheet->setCellValue("G1", "Inclusive");
		$sheet->setCellValue("H1", "Allocation Account #");
		$sheet->setCellValue("I1", "Ex-Tax Amount");
		$sheet->setCellValue("J1", "Inc-Tax Amount");
		$sheet->setCellValue("K1", "job_no");
		$sheet->setCellValue("L1", "Tax Code:");
		$sheet->setCellValue("M1", "Non GST Amount");
		$sheet->setCellValue("N1", "GST Amount");
		$sheet->setCellValue("O1", "Currency Code");
		$sheet->setCellValue("P1", "Exchange Rate");
		$sheet->setCellValue("Q1", "Payment Method");
		$sheet->setCellValue("R1", "Account Name");
		$sheet->setCellValue("S1", "Account Number");
		$sheet->setCellValue("T1", "Cheque Number");
		$sheet->setCellValue("U1", "Card Number");
		$sheet->setCellValue("V1", "Name on Card");
		$sheet->setCellValue("W1", "Expiry Date");
		$sheet->setCellValue("X1", "Authorisation Code");
		$sheet->setCellValue("Y1", "Notes");
		$sheet->setCellValue("Z1", "Allocation Memo");
		$sheet->setCellValue("AA1", "Category");
		$sheet->setCellValue("AB1", "Card ID");
		$sheet->setCellValue("AC1", "Record ID");
		
		$counter = 2;
		foreach($data['entries'] as $k=>$r)
		{
			/*
			$all_account = '`'.'4-1400';
			$sheet->setCellValue("A$counter", '1-2120');
			$sheet->setCellValue("B$counter", $r['']);
			$sheet->setCellValue("C$counter", $r['r_dates']);
			$sheet->setCellValue("D$counter", $r['name']);
			$sheet->setCellValue("E$counter", $r['']);
			$sheet->setCellValue("F$counter", $r['remarks']);
			$sheet->setCellValue("G$counter", $r['']);
			$sheet->setCellValue("H$counter", $all_account);
			$sheet->setCellValue("I$counter", $r['tax_amount']);
			$sheet->setCellValue("J$counter", $r['tax_amount']);
			$sheet->setCellValue("K$counter", $r['']);
			$sheet->setCellValue("L$counter", $r['']);
			$sheet->setCellValue("M$counter", $r['']);
			$sheet->setCellValue("N$counter", $r['']);
			$sheet->setCellValue("O$counter", $r['']);
			$sheet->setCellValue("P$counter", $r['']);
			$sheet->setCellValue("Q$counter", $r['']);
			$sheet->setCellValue("R$counter", $r['']);
			$sheet->setCellValue("S$counter", $r['']);
			$sheet->setCellValue("T$counter", $r['']);
			$sheet->setCellValue("U$counter", $r['']);
			$sheet->setCellValue("V$counter", $r['']);
			$sheet->setCellValue("W$counter", $r['']);
			$sheet->setCellValue("X$counter", $r['']);
			$sheet->setCellValue("Y$counter", $r['']);
			$sheet->setCellValue("Z$counter", $r['']);
			$sheet->setCellValue("AA$counter", $r['']);
			$sheet->setCellValue("AB$counter", $r['account_number']);
			$sheet->setCellValue("AC$counter", $r['']);
			
			PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() ); 
			
			$counter++;
			$counter++;
			*/
			if(empty($r['tax_amount'])) continue;
			
			if($r['tax_amount']!='0'){
			//$all_account = '`'.'4-1000';
			$d_acount = ' 1-2170';
			
			$sheet->setCellValue("A$counter", $d_acount);
			$sheet->setCellValue("B$counter", $r['']);
			$sheet->setCellValue("C$counter", date('n/j/Y',strtotime($r['r_dates'])));
			$sheet->setCellValue("D$counter", $r['name']);
			$sheet->setCellValue("E$counter", $r['']);
			$sheet->setCellValue("F$counter", $r['remarks']);
			$sheet->setCellValue("G$counter", $r['']);
			$sheet->setCellValue("H$counter", $all_account);
			$sheet->setCellValue("I$counter", $r['tax_amount']);
			$sheet->setCellValue("J$counter", $r['tax_amount']);
			$sheet->setCellValue("K$counter", $r['id']);
			$sheet->setCellValue("L$counter", $r['']);
			$sheet->setCellValue("M$counter", $r['']);
			$sheet->setCellValue("N$counter", $r['']);
			$sheet->setCellValue("O$counter", $r['']);
			$sheet->setCellValue("P$counter", $r['']);
			$sheet->setCellValue("Q$counter", $r['']);
			$sheet->setCellValue("R$counter", $r['']);
			$sheet->setCellValue("S$counter", $r['']);
			$sheet->setCellValue("T$counter", $r['']);
			$sheet->setCellValue("U$counter", $r['']);
			$sheet->setCellValue("V$counter", $r['']);
			$sheet->setCellValue("W$counter", $r['']);
			$sheet->setCellValue("X$counter", $r['']);
			$sheet->setCellValue("Y$counter", $r['']);
			$sheet->setCellValue("Z$counter", $r['']);
			$sheet->setCellValue("AA$counter", $r['']);
			$sheet->setCellValue("AB$counter", $r['account_number']);
			$sheet->setCellValue("AC$counter", $r['']);
			
			//PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() ); 
			$counter++;

			$all_account = ' 4-1400';
			$sheet->setCellValue("A$counter", '');
			$sheet->setCellValue("B$counter", $r['']);
			$sheet->setCellValue("C$counter", date('n/j/Y',strtotime($r['r_dates'])));
			$sheet->setCellValue("D$counter", $r['name']);
			$sheet->setCellValue("E$counter", $r['']);
			$sheet->setCellValue("F$counter", $r['remarks']);
			$sheet->setCellValue("G$counter", $r['']);
			$sheet->setCellValue("H$counter", $all_account);
			$sheet->setCellValue("I$counter", $r['tax_amount']);
			$sheet->setCellValue("J$counter", $r['tax_amount']);
			$sheet->setCellValue("K$counter", $r['id']);
			$sheet->setCellValue("L$counter", $r['']);
			$sheet->setCellValue("M$counter", $r['']);
			$sheet->setCellValue("N$counter", $r['']);
			$sheet->setCellValue("O$counter", $r['']);
			$sheet->setCellValue("P$counter", $r['']);
			$sheet->setCellValue("Q$counter", $r['']);
			$sheet->setCellValue("R$counter", $r['']);
			$sheet->setCellValue("S$counter", $r['']);
			$sheet->setCellValue("T$counter", $r['']);
			$sheet->setCellValue("U$counter", $r['']);
			$sheet->setCellValue("V$counter", $r['']);
			$sheet->setCellValue("W$counter", $r['']);
			$sheet->setCellValue("X$counter", $r['']);
			$sheet->setCellValue("Y$counter", $r['']);
			$sheet->setCellValue("Z$counter", $r['']);
			$sheet->setCellValue("AA$counter", $r['']);
			$sheet->setCellValue("AB$counter", $r['account_number']);
			$sheet->setCellValue("AC$counter", $r['']);
			
			//PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() ); 
			$counter++;
			$counter++;
			}
			
		}
		
		$excel->getActiveSheet()->getStyle("A1:AC1")->getFont()->getColor()->setARGB('FF466B9E');
		$excel->getActiveSheet()->getStyle("A1:AC1")->getFont()->setBold(true);

		//$excel->getActiveSheet()->getStyle("A2:A$counter")->getNumberFormat()->setFormatCode('m-yyyy');	
		//$excel->getActiveSheet()->getStyle("A2:A$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		$excel->getActiveSheet()->getStyle("C2:C$counter")->getNumberFormat()->setFormatCode('m/d/yyyy');
		$excel->getActiveSheet()->getStyle("C2:C$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		//$excel->getActiveSheet()->getStyle("H2:H$counter")->getNumberFormat()->setFormatCode('m-yyyy');	
		//$excel->getActiveSheet()->getStyle("H2:H$counter")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		//focus to this cell
		$sheet->setSelectedCell("K1");
			
		//auto resize all cols
		foreach(array('A','B','C','D','E','F','G','H','I','J','K','L','M', 'N', 'V', 'W', 'AB') as $col) {
			$sheet->getColumnDimension($col)->setAutoSize(true);
		}
		
		$writer = PHPExcel_IOFactory::createWriter($excel, 'CSV');
		$write_path = "files/08 - Acceptance Fee.txt";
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
			die("The MYOB Report: $file doesn't exist");
		}
	}
	// End of 08 - Acceptance Fee --------------------------------------- //	
}
//End
