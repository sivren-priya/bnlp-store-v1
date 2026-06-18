<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	borrower_statement Module
	
*/
require_once(APPPATH.'lib/VerifyEmail.class.php');
class borrower_statement extends form
{
	function __construct()
	{
		parent::form('borrower_statement');
		load_helper("loan");
		
		$this->set_config('disable_edit' , 1);
		$this->set_config('disable_delete' , 1);

		//Catch the date range
		/*$key = array_search(">=", $_GET['operators']);
		if($_GET['fields'][$key] == "date")
		{
			//$opening_date = $_GET['terms'][$key];
			$opening_date = '0000-00-00';
		}
		$key = array_search("<=", $_GET['operators']);
		if($_GET['fields'][$key] == "date")
		{
			$closing_date = $_GET['terms'][$key];		
		}
		*/
		$opening_date = $_GET['opening_date'];
		$closing_date = $_GET['closing_date'];
		
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		
		if($_GET['dstatus'] == "all")
		{
			$dstatus = "";
			$get_params = "show_closed_loans=1";
		}
		$show_all_bad_debt="";
		if(get_option('show_all_bad_debt_loan_in_soa')){
			$show_all_bad_debt=" (d.status = '2'  AND d.date <= '$closing_date') OR ";
		}

		if($_GET['dstatus'] == "active")
		{
			$dstatus = "AND ((d.status = '0' AND d.date <= '$closing_date') OR $show_all_bad_debt (SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$closing_date'
				OR
				((SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$opening_date' AND '$closing_date' ORDER BY date ASC LIMIT 1) >= '$opening_date' and (SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$opening_date' AND '$closing_date' ORDER BY date DESC LIMIT 1) <= '$closing_date'
				
				)
		)";



			


		}
		if($_GET['dstatus'] == "closed")
		{
			$dstatus = "AND d.status = '1' AND (SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$opening_date'";
			$get_params = "show_closed_loans=1";
		}
		
		$this->context_menu['print_statement'] = array('label' => 'Print Statement', 'link' => "borrower_statement/print_borrower_statement/{bid}/$opening_date/$closing_date?$get_params");
		$this->context_menu['print_logs'] = array('label' => 'Print Calculations', 'link' => "borrower_statement/print_borrower_statement/{bid}/$opening_date/$closing_date?$get_params&show_logs=1");
		$this->context_menu['email_statement'] = array('label' => 'Email Statement', 'link' => "borrower_statement/email_borrower_statement/{bid}/$opening_date/$closing_date?$get_params");
		
		$view_fields = array( 
							'borrower' => array('link' => "borrower/detailed_view/{bid}"),
 							'email' => array('class' => 'auto', 'type' => 'email'), 
							);
		$this->set_view_fields($view_fields);
		$view_fields_a = array( 
							'date' => array('type' => "date"), 
							);
		$this->set_view_fields_a($view_fields_a);
		
		
		$this->view_code = array(
								'select' => array(
												'v.*',
												'bid' => 'b.id', 
												'borrower' => 'b.name', 
												'email' => 'b.email', 
												//'date' => 'v.date'
												) ,
									
								'from' => "vouchers v ",
								'master' => 'v', 
								'join' => array(
										'borrowers b ON v.borrower_id = b.id', 
										'applications ap ON ap.borrower_id = b.id', 
										'disbursements d ON ap.id = d.application_id'
									), 
								'group_by' => "bid", 
								'where' => array(
									"b.id IS NOT NULL AND v.date < '$closing_date' $ro_where $dstatus",
									"ap.deleted = 0",
									"v.deleted = 0",
									), 
								'order_by' => 'b.name', 
								);
	}
	
	function email_borrower_statement($id, $opening_date, $closing_date, $flash='1')
	{
		$pdf = $this->print_borrower_statement($id, $opening_date, $closing_date, 'F');
		
		if($pdf)
		{
			#Send the pdf in an email
			$recipient = $this->db->get_first("SELECT email FROM borrowers WHERE id = '$id'");
			//$recipient[] = "g0ld3n.tig3r@gmail.com";
			//$recipient[] = "sivrenweb@gmail.com";
		
			if($recipient)
			{
				try {				
					$profile_id = get_option('default_email_profile', "1");
					$subject = get_option("borrower_statement_email_subject", "Customer Statement.");
					$message = nl2br(get_option("borrower_statement_email_message", "Your Customer Statement is attached."));
					$attachment['path'] = $pdf;
					//$attachment['name'] = "Customer Statement";
					$attachments[] = $attachment;
					
					ob_start();
					$prev_time = microtime(true);

					if($this->send_email( $profile_id , $subject , $message , $recipient ,  $attachments))
					{
						$this->email_sending_status = '1'; //sent
						if($flash)
						{
							flash_message("Customer Statement Emailed to $recipient.");
							goback();
						}
						else
							$this->update_soa_bulk_mail(array('sent_at'=>date('Y-m-d H:i:s'), 'log'=>'success: '."Customer Statement emailed to $recipient.", 'status'=>'1'));
					}
					else
					{
						$this->email_sending_status = '2'; //sending failed 
						$err_sending = ob_get_clean();
						if(!$flash)
						{
							$exec_time = round(microtime(true) - $prev_time, 3);
							if($err_sending) 
							{
								if(strpos($err_sending,'SMTP Error') !== false) $this->stop_bulk_email_sending = true;
								$this->update_soa_bulk_mail(array('sent_at'=>date('Y-m-d H:i:s'), 'log'=>'error: '."$err_sending -- executed at:$exec_time secs.", 'status'=>'2'));
							}
							else
								$this->update_soa_bulk_mail(array('sent_at'=>date('Y-m-d H:i:s'), 'log'=>'error: '."Unknown error -- executed at:$exec_time secs.", 'status'=>'2'));
						}
						else
						{
							if($err_sending) 
							{
								flash_message("error", $err_sending);
								goback();
							}
						}
					}
					ob_get_clean();
				} catch (Exception $e) {
					$this->email_sending_status = '2'; //sending failed 
					if($flash)
					{
						flash_message("error", $e->getMessage());
						goback();
					}else{
						$this->update_soa_bulk_mail(array('sent_at'=>date('Y-m-d H:i:s'), 'log'=>$e->getMessage(), 'status'=>'2'));
					}
					
				}
				
			}
			else
			{
				$this->email_sending_status = '2'; //sending failed 
				if($flash)
				{
					flash_message("error", "This borrower doesn't have an email address");
					goback();
				}
				else
					$this->update_soa_bulk_mail(array('sent_at'=>date('Y-m-d H:i:s'), 'log'=>'error: No email address.', 'status'=>'2'));
			}
		}
		else
		{
			$this->email_sending_status = '2'; //sending failed 
			if($flash)
				flash_message("error", "No transactions of this borrower in the specified time period.");
			else
				$this->update_soa_bulk_mail(array('sent_at'=>date('Y-m-d H:i:s'), 'log'=>'error: Customer Statement pdf is missing.', 'status'=>'2')); 
		}
	}
	
	function print_borrower_statement($id, $opening_date, $closing_date, $mode = 'I')
	{
		$borrower_name = urlencode(str_replace(" ", "_", strtolower($this->db->get_first("SELECT name FROM borrowers WHERE id = '$id'"))));
		$dumpmode = G('dumpmode');
		$data = $this->borrower_statement_content_new($id, $opening_date, $closing_date, '', $dumpmode, $type='borrowers');

		if($data)
		{
			if($dumpmode != 'excel')
			{
				// $folder = "files/borrower_statements/";
				$folder = HOMEPATH."/files/borrower_statements/";
				$destination = $folder.$borrower_name.".pdf";

				if($mode == "F")
				{
					if(!is_dir($folder)) die("$folder doesnt exist.");
					if(!is_writable($folder)) die("$folder is not writable.");
				}
				$this->mpdf($destination, $data, $mode);
				return $destination;
			}
			else
			{
				$this->excel_statement_new($data);
			}
		}
		else
		{
			
			flash_message("error", "No entries for this borrower in the specified time period. He may have entries in some closed loans.");
			goback();
		}
	}

	function print_account_statement_old($disbursement_id, $dumpmode = 'html')
	{
		$sql = "
		SELECT d.date as opening_date, ap.borrower_id, d.status, 
		(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as last_repayment_date, 
		(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as last_ps_date 
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		WHERE d.id = '$disbursement_id' AND ap.deleted = 0";
		$result = $this->db->query($sql) or die($sql);
		$r = mysqli_fetch_assoc($result);

		$opening_date = $r['opening_date'];
		$borrower_id = $r['borrower_id'];
		
		if($r['status'] == "1")
		{
			$last_repayment_date = $r['last_repayment_date'];
			$last_ps_date = $r['last_ps_date'];
			//logic 1: whichever date is larger = closing date as loan is closed. Hence Last activity = closing date
			//$closing_date = strtotime($last_repayment_date) > strtotime($last_ps_date) ? $last_repayment_date : $last_ps_date;

			//logic 2: loan is closed, so ignore any PS entries after last repayment.
			$closing_date = $last_repayment_date;
		}
		else
		{
			$closing_date = date("Y-m-d");
		}
		
		if(!empty($_GET['opening_date'])){
			$opening_date = $this->db->mres($_GET['opening_date']);
		}
		if(!empty($_GET['closing_date'])){
			$closing_date = $this->db->mres($_GET['closing_date']);
		}
		//print $opening_date.'<br>'.$closing_date;die();
		
		$data = $this->borrower_statement_content($borrower_id, $opening_date, $closing_date, $disbursement_id, $dumpmode);
		
		if($dumpmode == "html")
		{
			$this->mpdf($destination, $data, $mode);
		}
		else if($dumpmode == "excel")
		{
			$this->excel_statement($data);
		}
	}

	function print_account_statement($disbursement_id, $dumpmode = 'html')
	{
		$sql = "
		SELECT d.date as opening_date, ap.borrower_id, d.status, 
		(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as last_repayment_date, 
		(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as last_ps_date 
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		WHERE d.id = '$disbursement_id' AND ap.deleted = 0";
		$result = $this->db->query($sql) or die($sql);
		$r = mysqli_fetch_assoc($result);

		$borrower_id = $r['borrower_id'];
		if(!empty($_GET['opening_date'])){
			//$opening_date = $this->db->mres($_GET['opening_date']);
		}
		if(!empty($_GET['closing_date'])){
			$closing_date = $this->db->mres($_GET['closing_date']);
		}else{
			$closing_date='';
		}

		$data = $this->borrower_statement_content_new($borrower_id, $opening_date='', $closing_date, $disbursement_id, $dumpmode, $type='accounts');
		
		if($dumpmode == "html")
		{
			$this->mpdf($destination, $data, $mode);
		}
		else if($dumpmode == "excel")
		{
			$this->excel_statement_new($data);
		}
	}

	function excel_statement($a)
	{
		//print_r($array);
		//die();
		
		$this->load->helper("letter_head");
		$lh = letter_head_raw();
		
		set_time_limit(0);
		ini_set('memory_limit','256M');
		
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		
		$excel = new PHPExcel();

		foreach($a as $i=>$array)
		{
			$sheet = $excel->createSheet($i); //Setting index when creating

			//$sheet = $excel->getActiveSheet();
			
			$sheet->getDefaultColumnDimension()->setWidth(12);

			$logo_file = get_option("application_logo");
			if($logo_file && file_exists("files/images/$logo_file"))
			{
				$objDrawing = new PHPExcel_Worksheet_Drawing();
				$objDrawing->setName('PHPExcel logo');
				$objDrawing->setDescription('PHPExcel logo');
				$objDrawing->setPath("files/images/$logo_file");       // filesystem reference for the image file
				$objDrawing->setHeight(40);                 // sets the image height to 36px (overriding the actual image height); 
				$objDrawing->setCoordinates('A1');    // pins the top-left corner of the image to cell D24
				$objDrawing->setOffsetX(0);                // pins the top left corner of the image at an offset of 10 points horizontally to the right of the top-left corner of the cell
				$objDrawing->setWorksheet($sheet);
				$sheet->mergeCells("A1:B1");
				$sheet->getRowDimension("1")->setRowHeight(40);
			}

			if(get_option("show_branch_selection")){
				$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE account_number = '".$array['account_number']."'");
				//$letter_head = letter_head_branch($branch_id);
				$lender_address= $this->db->get_first("SELECT address FROM branch WHERE id = '".$branch_id."'");
				if(!empty($lender_address)){
					$lh['lender_address']=$lender_address;
				}
			}
			
			$sheet->setCellValue("E2", $lh['lender_name']);
			$sheet->setCellValue("E3", "Registration No.");
			$sheet->setCellValue("F3", $lh['registration_number']);
			$sheet->setCellValue("E4", "License No.");
			$sheet->setCellValue("F4", $lh['license_number']);
			$sheet->setCellValue("E5", "Lender Address");
			$sheet->setCellValue("F5", $lh['lender_address']);
			$sheet->setCellValue("E6", "Lender Phone");
			$sheet->setCellValue("F6", $lh['lender_phone']);
			$sheet->mergeCells("E2:G2");
			$sheet->mergeCells("F5:G5");
			
			$sheet->setCellValue("A2", $array['borrower']);
			$sheet->setCellValue("A3", $array['address']);
			$sheet->setCellValue("A4", "Identification No.");
			$sheet->setCellValue("A5", "Hand Phone");
			$sheet->setCellValue("A6", "Account Number");
			$sheet->setCellValue("A7", "Loan Date");
			$sheet->setCellValue("A8", "Principal");
			$sheet->setCellValue("A9", "Rate Of Interest");
			$sheet->setCellValue("A10", "Late Fee");
			$sheet->setCellValue("A11", "Contract Variation Fee");
			if($array['rate_of_interest_eir']) $sheet->setCellValue("A10", "EIR");
			$sheet->setCellValue("B4", $array['uid']);
			$sheet->setCellValue("B5", $array['hand_phone']);
			$sheet->setCellValue("B6", $array['account_number']);
			$sheet->setCellValue("B7", $array['date']);
			$sheet->setCellValue("B8", $array['amount']);
			$sheet->setCellValue("B9", $array['rate_of_interest']);
			$sheet->setCellValue("B10", "{$array['fee_details']['late_fee_rate']}");
			$sheet->setCellValue("B11", "{$array['fee_details']['contract_variation_fee']} per occasion");
			if($array['rate_of_interest_eir']) $sheet->setCellValue("B10", $array['rate_of_interest_eir']);
			if($date_raw < "2015-10-01") 
			{
				$sheet->setCellValue("A10", "");
				$sheet->setCellValue("B10", "");
			}
			$sheet->mergeCells("A2:D2");
			$sheet->mergeCells("A3:D3");
			
			$sheet->setCellValue("A13", "Opening as of: {$array['opening_date_print']} Opening Principal: {$array['opening_principal']} Opening Interest: {$array['opening_interest']} Opening Late Interest: {$array['opening_late_interest']} Opening Permitted Fee: {$array['opening_permit_fee']}");
			$sheet->mergeCells("A13:H13");
			
			$sheet->setCellValue("A14", "Date");
			$sheet->setCellValue("B14", "Payable");
			$sheet->setCellValue("D14", "Paid");
			$sheet->setCellValue("B15", "Type");
			$sheet->setCellValue("C15", "Amount");
			$sheet->setCellValue("D15", "Total Amount Paid");
			$sheet->setCellValue("E15", "Amount paid towards principal");
			$sheet->setCellValue("F15", "Amount paid towards interest(including late interest)");
			$sheet->setCellValue("G15", "Amount paid towards late interest");
			$sheet->setCellValue("H15", "Amount paid towards permitted fees(including late fees)");
			
			
			$sheet->mergeCells("A14:A15");
			$sheet->mergeCells("B14:C14");
			$sheet->mergeCells("D14:H14");
			
			$sheet->getStyle('D15:H15')->getAlignment()->setWrapText(true); 
			$sheet->getRowDimension("15")->setRowHeight(80);
			
			//print "<pre>";print_r($array['entries']);die();
			$counter = 16;
			foreach($array['entries'] as $k=>$r1)
			{
				foreach($r1 as $r)
				{
					if($r['type'])
					{
						$sheet->setCellValue("A$counter", $r['date']);
						$sheet->setCellValue("B$counter", $r['type']);
						$sheet->setCellValue("C$counter", $r['amount']);
					}
					else
					{
						$sheet->setCellValue("A$counter", $r['date']);
						$sheet->setCellValue("D$counter", $r['amount_paid']);
						$sheet->setCellValue("E$counter", $r['principal']);
						$sheet->setCellValue("F$counter", $r['interest']);
						
						$sheet->setCellValue("G$counter", $r['late_interest']);
						
						$sheet->setCellValue("H$counter", $r['permit_fee']);
					}
					$excel->getActiveSheet()->getStyle("A$counter:H$counter")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
					$counter++;
				}
			}
			$sheet->setCellValue("D$counter", $array['totals']['amount_paid']);
			$sheet->setCellValue("E$counter", $array['totals']['principal_paid']);
			$sheet->setCellValue("F$counter", $array['totals']['inclusive_interest_paid']);
			$sheet->setCellValue("G$counter", $array['totals']['late_interest_paid']);
			$sheet->setCellValue("H$counter", $array['totals']['permit_fee_paid']);
			$total_counter = $counter;
			$excel->getActiveSheet()->getStyle("A$counter:H$counter")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
			$counter++;

			$sheet->setCellValue("A$counter", "Closing as of: {$array['closing_date_print']} Closing Principal: {$array['closing_principal']} Closing Interest: {$array['closing_interest']} Closing Late Interest: {$array['closing_late_interest']} Closing Permitted Fee: {$array['closing_permit_fee']}");
			$sheet->mergeCells("A$counter:H$counter");
			$counter++;

			if($array['closing_total'] > 0.00) 
			{
				$sheet->setCellValue("A$counter", "Total Due: {$array['closing_total']}");
				$counter++;
			}
			
			
			//$sheet->setCellValue("A1", "{$data['book_name']} Report From {$data['opening_date']} to {$data['closing_date']}");
			
			$excel->getActiveSheet()->getStyle("A1:H$counter")->getFont()->setSize(10);
			$excel->getActiveSheet()->getStyle("A1:AZ1")->getFont()->getColor()->setARGB('FF466B9E');
			$excel->getActiveSheet()->getStyle("A3:AZ$counter")->getFont()->setBold(false);
			$sheet->getStyle("A2")->getFont()->setBold(true);
			$sheet->getStyle("E2")->getFont()->setBold(true);
			$sheet->getStyle("A14:H15")->getFont()->setBold(true);
			$sheet->getStyle("D$total_counter:G$total_counter")->getFont()->setBold(true);

			//$excel->getActiveSheet()->getStyle("A14:G14")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
			$excel->getActiveSheet()->getStyle("A14:H14")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
			$excel->getActiveSheet()->getStyle("A15:H15")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
		}
		
		$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$folder = "files";
		$write_path = "$folder/Account Statement.xls";

		//if(!is_writable($folder)) die("$folder not writable");
		//if(!is_writable($write_path)) die("$write_path not writable");
		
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
			die("The Statement: $file doesn't exist");
		}
	}

	function excel_statement_new($a)
	{
		//echo '<pre>'; print_r($a);  die();

		$lender_name = get_option('lender_name');
		$lender_address = get_option('address1');
		$registration_number = get_option('registration_number');
		$service_phone = get_option('service_phone');

		$this->load->helper("letter_head");
		$lh = letter_head_raw();
		
		set_time_limit(0);
		ini_set('memory_limit','256M');
		
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		
		$excel = new PHPExcel();

		foreach($a as $i=>$array)
		{
			$sheet = $excel->createSheet($i); //Setting index when creating

			$sheet->getDefaultColumnDimension()->setWidth(12);

			/* $logo_file = get_option("application_logo");
			if($logo_file && file_exists("files/images/$logo_file"))
			{
				$objDrawing = new PHPExcel_Worksheet_Drawing();
				$objDrawing->setName('PHPExcel logo');
				$objDrawing->setDescription('PHPExcel logo');
				$objDrawing->setPath("files/images/$logo_file");       // filesystem reference for the image file
				$objDrawing->setHeight(40);                 // sets the image height to 36px (overriding the actual image height); 
				$objDrawing->setCoordinates('A1');    // pins the top-left corner of the image to cell D24
				$objDrawing->setOffsetX(0);                // pins the top left corner of the image at an offset of 10 points horizontally to the right of the top-left corner of the cell
				$objDrawing->setWorksheet($sheet);
				$sheet->mergeCells("A1:B1");
				$sheet->getRowDimension("1")->setRowHeight(40);
			} */

			if(get_option("show_branch_selection")){
				$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE account_number = '".$array['account_number']."'");
				//$letter_head = letter_head_branch($branch_id);
				$lender_address= $this->db->get_first("SELECT address FROM branch WHERE id = '".$branch_id."'");
				if(!empty($lender_address)){
					$lh['lender_address']=$lender_address;
				}
			}

			$sheet->getColumnDimension('A')->setWidth(3);
			$sheet->mergeCells("B1:K1");
			$sheet->mergeCells("B2:K2");
			$sheet->setCellValue("B2", "Statement of Accounts (as at ".$a[0]['closing_date_print'].")");
			$sheet->getStyle("B2")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
			$sheet->getStyle("B2")->getFont()->setBold(true);
			$sheet->getRowDimension("2")->setRowHeight(20);

			$sheet->getRowDimension("4")->setRowHeight(15);
			$sheet->mergeCells("B3:K3");
			$sheet->mergeCells("B4:C4");
			$sheet->setCellValue("B4", "Business Name:");
			$sheet->setCellValue("D4", $lh['lender_name']);
			$sheet->mergeCells("D4:F4");
			$sheet->getStyle("D4")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
			$sheet->getStyle("D4")->getFont()->setBold(true);

			$sheet->getRowDimension("5")->setRowHeight(30);
			$sheet->mergeCells("B5:C5");
			$sheet->setCellValue("B5", "Business Address:");
			$sheet->getStyle("B5")->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$addr2 = str_replace("<br>", "\n", $lender_address);
			$sheet->setCellValue("D5", $addr2);
			$sheet->mergeCells("D5:F5");
			$sheet->getStyle("D5")->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);

			$sheet->getRowDimension("6")->setRowHeight(15);
			$sheet->mergeCells("B6:C6");
			$sheet->setCellValue("B6", "Business Telephone:");
			$sheet->setCellValue("D6", rtrim($lh['lender_phone'], ' ,'));
			$sheet->mergeCells("D6:F6");
			$sheet->getStyle("D6")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

			$sheet->mergeCells("B7:L7");
			$sheet->getStyle("B7:L7")->getFont()->setUnderline(PHPExcel_Style_Font::UNDERLINE_SINGLE);

			$sheet->mergeCells("B8:J8");

			$sheet->mergeCells("B9:C9");
			$sheet->getStyle("B9")->getFont()->setBold(true);
			$sheet->setCellValue("B9", "Details of Invoice:");
			$sheet->getRowDimension("9")->setRowHeight(15);
			$sheet->getStyle("B9")->getFont()->setUnderline(PHPExcel_Style_Font::UNDERLINE_SINGLE);

			$sheet->mergeCells("B10:C10");
			$sheet->setCellValue("B10", "Name of Invoice:");
			$sheet->getRowDimension("10")->setRowHeight(15);
			$sheet->getStyle("B10")->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$sheet->setCellValue("D10", $a[0]['borrower']);
			$sheet->getStyle("D10")->getFont()->setBold(true);
			$sheet->getStyle("D10")->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$sheet->mergeCells("D10:F10");

			$sheet->mergeCells("B11:C12");
			$sheet->setCellValue("B11", "Address:");
			$sheet->getStyle("B11")->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$addr2 = str_replace("<br>", "\n", $a[0]['address']);
			$sheet->setCellValue("D11", $addr2);
			$sheet->getStyle("D11")->getFont()->setBold(true);
			$sheet->getStyle("D11")->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$sheet->mergeCells("D11:F12");
			$sheet->getRowDimension("11")->setRowHeight(30);

			$sheet->mergeCells("G10:H10");
			$sheet->setCellValue("G10", "ID No.:");
			$sheet->setCellValue("I10", $a[0]['uid']);
			$sheet->getStyle("I10")->getFont()->setBold(true);
			$sheet->getStyle("I10")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

			$sheet->mergeCells("G11:H11");
			$sheet->getStyle("G11")->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$sheet->setCellValue("G11", "Tel. No.:");
			$sheet->getStyle("I11")->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$sheet->setCellValue("I11", $a[0]['hand_phone']);
			$sheet->getStyle("I11")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
			$sheet->getStyle("I11")->getNumberFormat()->setFormatCode("0");
			$sheet->getStyle("I11")->getFont()->setBold(true);

			$sheet->getStyle("A13:L13")->getFont()->setUnderline(PHPExcel_Style_Font::UNDERLINE_SINGLE);

			$la_cnt = 15;
			$sheet->mergeCells("B$la_cnt:I$la_cnt");
			$sheet->getStyle("B$la_cnt")->getFont()->setBold(true);
			$sheet->setCellValue("B$la_cnt", "Details of Invoice No.: ".$array['account_number']);
			$sheet->getRowDimension($la_cnt)->setRowHeight(15);
			$sheet->getStyle("B$la_cnt")->getFont()->setUnderline(PHPExcel_Style_Font::UNDERLINE_SINGLE);
			$sheet->getStyle("B$la_cnt")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Font::UNDERLINE_SINGLE);

			$ld_cnt = $la_cnt+1;
			$sheet->mergeCells("B$ld_cnt:C$ld_cnt");
			$sheet->setCellValue("B$ld_cnt", "Invoice Disbursed Date:");
			$sheet->getRowDimension($ld_cnt)->setRowHeight(15);
			$sheet->getStyle("D$ld_cnt")->getFont()->setBold(true);
			$sheet->setCellValue("D$ld_cnt", $array['date']);
			$sheet->mergeCells("D$ld_cnt:E$ld_cnt");
			$sheet->getStyle("D$ld_cnt")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

			$lp_cnt = $la_cnt+2;
			$sheet->mergeCells("B$lp_cnt:C$lp_cnt");
			$sheet->setCellValue("B$lp_cnt", "Invoice Amount:");
			$sheet->getRowDimension($lp_cnt)->setRowHeight(15);
			$sheet->setCellValue("D$lp_cnt", number_format($array['total_principal_due'],2));
			$sheet->mergeCells("D$lp_cnt:E$lp_cnt");
			$sheet->getStyle("D$lp_cnt")->getFont()->setBold(true);
			$sheet->getStyle("D$lp_cnt")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

			$lad_cnt = $la_cnt+3;
			$sheet->mergeCells("B$lad_cnt:C$lad_cnt");
			$sheet->setCellValue("B$lad_cnt", "Invoice Amount Disbursed:");
			$sheet->getRowDimension($lad_cnt)->setRowHeight(15);
			$sheet->setCellValue("D$lad_cnt", number_format($array['amount'], 2));
			$sheet->mergeCells("D$lad_cnt:E$lad_cnt");
			$sheet->getStyle("D$lad_cnt")->getFont()->setBold(true);
			$sheet->getStyle("D$lad_cnt")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		 	$ir_cnt = $la_cnt+4;
			/*$sheet->mergeCells("B$ir_cnt:C$ir_cnt");
			$sheet->setCellValue("B$ir_cnt", "Interest Rate (Monthly):");
			$sheet->getRowDimension($ir_cnt)->setRowHeight(15);
			$sheet->setCellValue("D$ir_cnt", $array['rate_of_interest_monthly']);
			$sheet->getStyle("D$ir_cnt")->getFont()->setBold(true);
			$sheet->getStyle("D$ir_cnt")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

			$lr_cnt = $la_cnt+5;
			$sheet->mergeCells("B$lr_cnt:C$lr_cnt");
			$sheet->setCellValue("B$lr_cnt", "Late Interest Rate (Monthly):");
			$sheet->getRowDimension($lr_cnt)->setRowHeight(15);
			$sheet->setCellValue("D$lr_cnt", $array['rate_of_late_interest_monthly']);
			$sheet->getStyle("D$lr_cnt")->getFont()->setBold(true);
			$sheet->getStyle("D$lr_cnt")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT); */

			/* $sheet->mergeCells("G$ld_cnt:J$ld_cnt");
			$sheet->setCellValue("G$ld_cnt", "Permitted Fees (under Rule 12):"); */

			/* $sheet->mergeCells("G$lp_cnt:H$lp_cnt");
			$sheet->setCellValue("G$lp_cnt", "Deposit (".number_format($array['deposit_percent'], 2, '.', '')."%)");
			$sheet->getStyle("I$lp_cnt")->getFont()->setBold(true);
			$sheet->setCellValue("I$lp_cnt", $array['deposit']);
			$sheet->getStyle("I$lp_cnt")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT); */

			/* $sheet->mergeCells("G$lad_cnt:I$lad_cnt");
			$sheet->setCellValue("G$lad_cnt", "(ii) Late Fee (Per Month)");
			$sheet->getStyle("J$lad_cnt")->getFont()->setBold(true);
			$sheet->setCellValue("J$lad_cnt", $array['late_fee_rate']);
			$sheet->getStyle("J$lad_cnt")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

			$sheet->mergeCells("G$ir_cnt:I$ir_cnt");
			$sheet->setCellValue("G$ir_cnt", "(iii) Other Fees (if any)");
			$sheet->getStyle("J$ir_cnt")->getFont()->setBold(true);
			$sheet->setCellValue("J$ir_cnt", "-"); */

			$sheet->mergeCells("B".($la_cnt+7).":I".($la_cnt+7));
			$sheet->setCellValue("B".($la_cnt+7), "Loan Account Number: ".$array['account_number']);
			$sheet->getStyle("B".($la_cnt+7))->getFont()->setBold(true);
			$sheet->getRowDimension(($la_cnt+7))->setRowHeight(20);
			$sheet->getStyle("A".($la_cnt+7).":I".($la_cnt+7))->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
			$sheet->getStyle("B".($la_cnt+7).":I".($la_cnt+7))->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
			$sheet->getStyle("B".($la_cnt+8).":I".($la_cnt+8))->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

			$sheet->getStyle("B22:B".(22+6))->getBorders()->getLeft()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
			$sheet->getStyle("I22:I".(22+6))->getBorders()->getRight()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

			$sheet->mergeCells("B".($la_cnt+8).":B".($la_cnt+8+7));
			$sheet->getStyle("B".($la_cnt+8))->getFont()->setBold(true);
			$sheet->setCellValue("B".($la_cnt+8), "Date");
			$sheet->getStyle("B".($la_cnt+8))->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

			$sheet->mergeCells("C".($la_cnt+8).":E".($la_cnt+8));
			$sheet->getStyle("C".($la_cnt+8))->getFont()->setBold(true);
			$sheet->setCellValue("C".($la_cnt+8), "Payable");
			$sheet->getRowDimension(($la_cnt+8))->setRowHeight(16);
			$sheet->getStyle("C".($la_cnt+8))->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

			$sheet->mergeCells("F".($la_cnt+8).":I".($la_cnt+8));
			$sheet->getStyle("F".($la_cnt+8))->getFont()->setBold(true);
			$sheet->setCellValue("F".($la_cnt+8), "Paid");
			$sheet->getStyle("F".($la_cnt+8))->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

			$sheet->getRowDimension(($la_cnt+9))->setRowHeight(45);
			$sheet->mergeCells("C".($la_cnt+9).":C".($la_cnt+8+7));
			$sheet->setCellValue("C".($la_cnt+9), "Amount Payable towards Price");
			$sheet->getStyle("C".($la_cnt+9))->getFont()->setBold(true);
			$sheet->getStyle("C".($la_cnt+9))->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);

			$sheet->mergeCells("D".($la_cnt+9).":D".($la_cnt+8+7));
			$sheet->setCellValue("D".($la_cnt+9), "Amount Payable towards Labour Gold Diff");
			$sheet->getStyle("D".($la_cnt+9))->getFont()->setBold(true);
			$sheet->getStyle("D".($la_cnt+9))->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);

			/* $sheet->mergeCells("E".($la_cnt+9).":E".($la_cnt+8+7));
			$sheet->setCellValue("E".($la_cnt+9), "Amount Payable towards Late Interest");
			$sheet->getStyle("E".($la_cnt+9))->getFont()->setBold(true);
			$sheet->getStyle("E".($la_cnt+9))->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP); */

			$sheet->mergeCells("E".($la_cnt+9).":E".($la_cnt+8+7));
			$sheet->setCellValue("E".($la_cnt+9), "Amount Payable towards Admin Fee");
			$sheet->getStyle("E".($la_cnt+9))->getFont()->setBold(true);
			$sheet->getStyle("E".($la_cnt+9))->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);

			$sheet->mergeCells("F".($la_cnt+9).":F".($la_cnt+9+6));
			$sheet->setCellValue("F".($la_cnt+9), "Total Amount Paid");
			$sheet->getStyle("F".($la_cnt+9))->getFont()->setBold(true);
			$sheet->getStyle("F".($la_cnt+9))->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);

			$sheet->mergeCells("G".($la_cnt+9).":G".($la_cnt+9+6));
			$sheet->setCellValue("G".($la_cnt+9), "Amount Paid towards Price");
			$sheet->getStyle("G".($la_cnt+9))->getFont()->setBold(true);
			$sheet->getStyle("G".($la_cnt+9))->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);

			$sheet->mergeCells("H".($la_cnt+9).":H".($la_cnt+9+6));
			$sheet->setCellValue("H".($la_cnt+9), "Amount Paid towards Labour Gold Diff");
			$sheet->getStyle("H".($la_cnt+9))->getFont()->setBold(true);
			$sheet->getStyle("H".($la_cnt+9))->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);

			/* $sheet->mergeCells("J".($la_cnt+9).":J".($la_cnt+9+6));
			$sheet->setCellValue("J".($la_cnt+9), "Amount Paid towards Late Interest");
			$sheet->getStyle("J".($la_cnt+9))->getFont()->setBold(true);
			$sheet->getStyle("J".($la_cnt+9))->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP); */

			$sheet->mergeCells("I".($la_cnt+9).":I".($la_cnt+9+6));
			$sheet->setCellValue("I".($la_cnt+9), "Amount Paid towards Admin Fee");
			$sheet->getStyle("I".($la_cnt+9))->getFont()->setBold(true);
			$sheet->getStyle("I".($la_cnt+9))->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);

			$sheet->getStyle("B".($la_cnt+16).":I".($la_cnt+16))->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

			$previous_interest=0;
			$previous_late_interest=0;
			$last_ps_date='';
			foreach($entries as $k=>$r3) {
				foreach($r3 as $r4) {
					if($k != 'Ymd') {
						$last_ps_date=$k;
					}
				}
			}

			$counter = 31;
			$late_fee_already_carged_for_momth=array();
			foreach($array['entries'] as $k=>$r1)
			{
				foreach($r1 as $r)
				{

					$sheet->getStyle("B31:I$counter")->getBorders()->getLeft()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
					$sheet->getStyle("B31:I$counter")->getBorders()->getRight()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

					$sheet->getRowDimension($counter)->setRowHeight(16);
					$sheet->getStyle("C$counter:I$counter")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

					if($k != 'Ymd') {

						$principal = $r['principal'];
						$interest_rate = $r['interest_rate'];
						$late_interest = $r['late_interest'];
						$late_fee = $r['late_fee'];

						$total_interest_for_last_row=$total_interest_for_last_row + $interest_rate;

						if(empty($r['amount_paid'])) {
							if($k!=$last_ps_date){
								$sheet->setCellValue("B$counter", $r['date']);
								$sheet->setCellValue("C$counter", number_format($principal,2));
								$sheet->setCellValue("D$counter", number_format($interest_rate,2));
								//$sheet->setCellValue("E$counter", number_format($late_interest,2));
								$sheet->setCellValue("E$counter", number_format($late_fee,2));
								$sheet->setCellValue("F$counter", '');
								$sheet->setCellValue("G$counter", '');
								$sheet->setCellValue("H$counter", '');
								$sheet->setCellValue("I$counter", '');
							}
							else {
								$sheet->setCellValue("B$counter", $r['date']);
								$sheet->setCellValue("C$counter", number_format($principal,2));
								$sheet->setCellValue("D$counter", number_format($interest_rate,2));
								//$sheet->setCellValue("E$counter", '');
								$sheet->setCellValue("E$counter", '');
								$sheet->setCellValue("F$counter", '');
								$sheet->setCellValue("G$counter", '');
								$sheet->setCellValue("H$counter", '');
								$sheet->setCellValue("I$counter", '');
							}
						}
						if(($r['amount_paid']) && ($r['acceptance_fee']>0) ) {
							$sheet->setCellValue("B".($counter), $r['date']);
							$sheet->setCellValue("E".($counter), number_format($r['acceptance_fee'],2));
							$sheet->setCellValue("F".($counter), number_format($r['amount_paid'],2));
							$sheet->setCellValue("I".($counter), number_format($r['permit_fee_paid'],2));
						}
						else if(($r['amount_paid'])) {
							//DISPLAY DUES BEFORE REPAYMENT

							$dues=calculate_due_till_date($r['disbursement_id'], date('Y-m-d',strtotime($r['date'])),'',1);
							$du=$dues;
							$dues['late_fee']=($dues['late_fee'] < 0)?0:$dues['late_fee'];
							if(!in_array(date('Ym',strtotime($r['date'])),$late_fee_already_carged_for_momth)){
								$late_fee_already_carged_for_momth[]=date('Ym',strtotime($r['date']));
								$total_late_fee_for_last_row=$total_late_fee_for_last_row + $dues['late_fee'];
							}
							$dues['late_interest']=$dues['late_interest_total'] - $previous_late_interest;
							$previous_late_interest=$previous_late_interest + $dues['late_interest'];

							$dues['compound_interest']=$dues['compound_interest_total'] - $previous_interest;
							$previous_interest=$previous_interest + $dues['compound_interest'];
							//print "<br>previous_interest=$previous_interest<br>";
							$dues['principal']=($dues['principal'] < 0)?0:$dues['principal'];
							$dues['interest_rate']=($dues['interest'] < 0)?0:$dues['interest'];
							$du['late_interest']=($du['late_interest'] < 0)?0:$du['late_interest'];
							$dues['compound_interest']=($dues['compound_interest'] < 0)?0:$dues['compound_interest'];

							$total_late_interest_for_last_row=$total_late_interest_for_last_row + $dues['late_interest'];

							$total_interest_for_last_row=$total_interest_for_last_row + $dues['compound_interest'];
							if($dues['compound_interest']==0 && $dues['late_interest']==0 && $dues['late_fee']==0){
							}else{

								$sheet->setCellValue("B".($counter), $r['date']);
								$sheet->setCellValue("D".($counter), number_format($dues['interest_rate'],2));
								//$sheet->setCellValue("E".($counter), number_format($du['late_interest'],2));
								$sheet->setCellValue("E".($counter), number_format($dues['late_fee'],2));

							}

							$sheet->getRowDimension(($counter+1))->setRowHeight(16);
							$sheet->setCellValue("B".($counter+1), $r['date']);
							$sheet->setCellValue("F".($counter+1), number_format($r['amount_paid'],2));
							$sheet->setCellValue("G".($counter+1), number_format($r['principal_paid'],2));
							$sheet->setCellValue("H".($counter+1), number_format($r['interest_paid'],2));
							$sheet->setCellValue("I".($counter+1), number_format($r['permit_fee_paid'],2));
							$counter = $counter+1;
						}
					}
					$counter++;
				}
			}

			$counter2 = $counter-3;

			$o = $this->load->controller("repayment");
			$total_cost_imposed = $o->total_cost_imposed($array['application_id'], date('Y-m-d',strtotime($array['closing_date_print'])), 1);
			$total_cost_imposed_interest= $array['totals']['interest_paid'];
			$total_interest_for_last_row=$total_cost_imposed['interest'];// + $total_cost_imposed['compound_interest_total'] - $total_interest_for_last_row;
			$total_late_interest_for_last_row=$total_cost_imposed['late_interest'];// - $total_late_interest_for_last_row;

			//$total_late_fee_for_last_row=$total_cost_imposed['late_fee'] - $total_late_fee_for_last_row;
			$total_late_fee_for_last_row=$total_cost_imposed['late_fee'];

			if($array['bdrClosedFound'] != 1 && strtotime($array['entries']['Ymd'][0]['date']) >= strtotime($array['firstPaymentDate']) ) {
				if($total_interest_for_last_row==0 && $total_late_interest_for_last_row==0 && $total_late_fee_for_last_row==0){
				}
				else{
					if($array['loan_closed']==0){

						$sheet->setCellValue("B$counter2", $array['closing_date_print']);
						$sheet->setCellValue("D$counter2", number_format($total_interest_for_last_row,2));
						//$sheet->setCellValue("E$counter2", number_format($total_late_interest_for_last_row,2));
						$sheet->setCellValue("E$counter2", number_format($total_late_fee_for_last_row,2));

					}
				}
			}

			$counter3 = $counter2+2;

			$sheet->getStyle("B".($counter3).":B".($counter3+6))->getBorders()->getLeft()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
			$sheet->getStyle("I".($counter3).":I".($counter3+6))->getBorders()->getRight()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
			$sheet->getStyle("B".($counter3).":I".($counter3))->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
			$sheet->getStyle("B".($counter3+6).":I".($counter3+6))->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

			$sheet->mergeCells("B$counter3:C$counter3");
			$sheet->getRowDimension($counter3)->setRowHeight(17);
			$sheet->setCellValue("B$counter3", "Total Cost Imposed:");

			//$sheet->mergeCells("E$counter3:F$counter3");

			$sheet->mergeCells("B".($counter3+1).":C".($counter3+1));
			$sheet->getRowDimension(($counter3+1))->setRowHeight(15);
			$sheet->setCellValue("B".($counter3+1), "Rescheduled Admin Fee");

			//$sheet->mergeCells("E".($counter3+1).":F".($counter3+1));
			/* $sheet->getStyle("D".($counter3+1))->getFont()->setBold(true);
			$sheet->setCellValue("D".($counter3+1), number_format($array['totals']['reschedule_administration_charge_paid'],2));
			$sheet->getStyle("D".($counter3+1))->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT); */

			$sheet->mergeCells("B".($counter3+2).":C".($counter3+2));
			$sheet->getRowDimension(($counter3+2))->setRowHeight(15);
			$sheet->setCellValue("B".($counter3+2), "Admin Fee");

			//$sheet->mergeCells("E".($counter3+2).":F".($counter3+2));
			$sheet->getStyle("D".($counter3+2))->getFont()->setBold(true);
			$sheet->setCellValue("D".($counter3+2), number_format($array['totals']['acceptance_fee_paid'],2));
			$sheet->getStyle("D".($counter3+2))->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

			$sheet->mergeCells("B".($counter3+3).":C".($counter3+3));
			$sheet->getRowDimension(($counter3+3))->setRowHeight(15);
			//$sheet->setCellValue("B".($counter3+3), "(iii) Permitted Fees");

			//$sheet->mergeCells("E".($counter3+3).":F".($counter3+3));
			$sheet->getStyle("D".($counter3+3))->getFont()->setBold(true);
			//$sheet->setCellValue("D".($counter3+3), number_format($total_cost_imposed['late_fee'] + $array['acceptance_fee'],2));
			$sheet->getStyle("D".($counter3+3))->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

			$sheet->mergeCells("B".($counter3+4).":C".($counter3+4));
			$sheet->getRowDimension(($counter3+4))->setRowHeight(15);
			$sheet->setCellValue("B".($counter3+4), "Total Cost Paid:");

			//$sheet->mergeCells("E".($counter3+4).":F".($counter3+4));
			$sheet->getStyle("D".($counter3+4))->getFont()->setBold(true);
			$sheet->setCellValue("D".($counter3+4), number_format(($array['totals']['amount_paid'] - $array['totals']['principal_paid'] ),2));
			$sheet->getStyle("D".($counter3+4))->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

			$sheet->mergeCells("F".($counter3).":H".($counter3+2));
			$sheet->setCellValue("F$counter3", "Total Payment made towards Principal:");
			$sheet->getStyle("F$counter3")->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$sheet->getStyle("F$counter3")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

			//$sheet->mergeCells("J".($counter3).":K".($counter3+3));
			$sheet->setCellValue("I".($counter3), number_format($array['totals']['principal_paid'],2));
			$sheet->getStyle("I$counter3")->getFont()->setBold(true);
			$sheet->getStyle("I$counter3")->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$sheet->getStyle("I$counter3")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

			$sheet->mergeCells("F".($counter3+4).":H".($counter3+4));
			$sheet->setCellValue("F".($counter3+4), "Total Discount given:");
			$sheet->getStyle("F".($counter3+4))->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$sheet->getStyle("F".($counter3+4))->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

			//$sheet->mergeCells("J".($counter3+4).":K".($counter3+4));
			$sheet->setCellValue("I".($counter3+4), number_format($array['bdrGoodwillAmount'],2));
			$sheet->getStyle("I".($counter3+4))->getFont()->setBold(true);
			$sheet->getStyle("I".($counter3+4))->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);
			$sheet->getStyle("I".($counter3+4))->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

			$o = $this->load->controller("repayment");
			$total_payable = $o->calculate_outstanding_bdr($array['application_id'], date('Y-m-d',strtotime($array['closing_date_print'])),1);
			$outstanding=$total_payable;

			if(!get_option("disable_arf_validations")) 
			{
				$total_payable_cap = $array['amount'] * 2; //cap = 200% of principal
				$amount_paid = ($array['totals']['amount_paid']) ? $array['totals']['amount_paid']: 0;

				if($array['loan_closed'] == 1 || $total_payable < 0)
					$total_payable = 0;

				$sheet->mergeCells("B".($counter3+5).":C".($counter3+6));
				$sheet->getRowDimension(($counter3+5))->setRowHeight(15);
				$sheet->getStyle("B".($counter3+5))->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);
				$sheet->getRowDimension(($counter3+5))->setRowHeight(23);
				$sheet->setCellValue("B".($counter3+5), "Total Outstanding Payable Amount for Loan Number: ".$array['account_number']);

				$sheet->mergeCells("E".($counter3+5).":K".($counter3+6));
				$sheet->getStyle("E".($counter3+5))->getFont()->setBold(true);
				$sheet->setCellValue("E".($counter3+5), number_format($total_payable, 2));
				$sheet->getStyle("E".($counter3+5))->getFont()->setBold(true);
				$sheet->getStyle("E".($counter3+5))->getAlignment()->setWrapText(true)->setVERTICAL(PHPExcel_Style_Alignment::VERTICAL_TOP);
				$sheet->getStyle("E".($counter3+5))->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
			}

		}

		$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$folder = "files";
		$write_path = "$folder/Account Statement.xls";

		//if(!is_writable($folder)) die("$folder not writable");
		//if(!is_writable($write_path)) die("$write_path not writable");
		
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
			die("The Statement: $file doesn't exist");
		}
	}

	function borrower_statement_content($id, $opening_date, $closing_date, $disbursement_id_filter = '', $dumpmode='html')
	{
		$mode = G('mode');
		
		$this->load->helper("letter_head");
		
		#Convert user date to DB date
		$opening_date = dbdate($opening_date);
		$closing_date = dbdate($closing_date);
		
		$opening_date_print = showdate($opening_date, get_option('date_display_format' , '%d-%b-%Y'));
		$closing_date_print = showdate($closing_date, get_option('date_display_format' , '%d-%b-%Y'));
		
		$opening_date_key = showdate($opening_date, "Ymd");
		$closing_date_key = showdate($closing_date, "Ymd");
		
		#Get borrower and disbursements details
		$sql = "SELECT b.id, b.name, b.uid, b.hand_phone, b.address1, b.blk, b.level, b.unit, b.street, b.building, b.pincode, b.borrower_type_id FROM borrowers b WHERE b.id = '$id'";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			$r = mysqli_fetch_assoc($result);
			
			$borrower_type_id = $r['borrower_type_id'];
			$borrower_id = $r['id'];
			$borrower = $r['name'];
			$uid = $r['uid'];
			$hand_phone = $r['hand_phone'];
			$address = $r['address1'];
			if($address) {
				$str = explode(' ', $r['address1']);
				$addr = '';
				for($i=0; $i<count($str); $i++) {
					if($i==1 || $i==4)
						$addr .= $str[$i].' <br>';
					else
						$addr .= $str[$i].' ';
				}
				$address = $addr;
			}
			if($address == "")
			{
				if($r['blk']) $address_array[] = "Blk: {$r['blk']}";
				if($r['level']) $address_array[] = "Level: {$r['level']}";
				if($r['unit']) $address_array[] = "<br>Unit: {$r['unit']}";
				if($r['street']) $address_array[] = "Street: {$r['street']}";
				if($r['building']) $address_array[] = "<br>Building: {$r['building']}";
				if($r['pincode']) $address_array[] = "<br>Postal Code: {$r['pincode']}";
				$address = implode(", ", $address_array);
			}
			
			#Lender Data - for header
			$lender_name = get_option('lender_name');
			$lender_address = get_option('address1');
			$registration_number = get_option('registration_number');
			
			if($_GET['show_closed_loans'] == 1)
			{
				$dstatus = "AND d.status = '1' AND (SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$opening_date'";
			}
			else
			{
				//$dstatus = "AND (d.status = '0' OR (SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$closing_date')";
				$dstatus = "AND ap.id NOT IN(select application_id from repayments_bdr WHERE (status=1 OR goodwill=1) AND deleted = 0)
				
				AND ((d.status = '0') OR 
				
				(SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$closing_date'
				OR
				(SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$opening_date' AND '$closing_date' ORDER BY date ASC LIMIT 1) >= '$opening_date' and (SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$opening_date' AND '$closing_date' ORDER BY date DESC LIMIT 1) <= '$closing_date'
				
				)";
				
			}
			if($disbursement_id_filter)
			{
				$dstatus = "AND d.id = '$disbursement_id_filter'";
			}
			
			$uri = load_class('Uri');
			$ac = $this->load->controller("application");
			if(session_get('username') != "root" && !is_admin() && $uri->get_class()!='cronjob') $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";

			#Get open loan details for the borrower
			$sql = "
			SELECT ap.id as application_id, d.id as disbursement_id, d.account_number, d.date, d.amount as amount, d.interest_rate, tf.name as interest_frequency, d.eir, 
			(SELECT SUM(interest) as interest FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND deleted = 0) as interest, 
			(SELECT SUM(interest) as interest FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND date < '$opening_date' AND deleted = 0) as interest_due_on_opening, 
			IF(interest_calculation_method_id = '2', d.amount, (SELECT SUM(principal) FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND deleted = 0)) as principal
			
			FROM applications ap 
			LEFT JOIN disbursements d ON ap.id = d.application_id 
			LEFT JOIN time_frequencies tf ON tf.id = d.interest_frequency_id
			
			WHERE ap.borrower_id = '$borrower_id' $dstatus AND d.date <= '$closing_date' $ro_where AND ap.deleted = 0
			";
			//die($sql);
			$grand_total_principal=0;
			$grand_total_payable=0;

					$result = $this->db->query($sql);
			if(mysqli_num_rows($result) > 0)
			{
				while($r = mysqli_fetch_assoc($result))
				{

					$disbursement_id = $r['disbursement_id'];

					//get historical address
					$dcd = get_disbursement_contact_details($r['disbursement_id']);

					$account_number = $r['account_number'];
					$date_raw = $r['date'];
					$date = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
					$opening_date_print = (strtotime($opening_date_print) > strtotime($r['date'])) ? showdate($opening_date, get_option('date_display_format' , '%d-%b-%Y')) : $date;
					$total_principal_due = $r['principal'];
					$total_interest_due = $r['interest'];
					$total_interest_due_on_opening = $r['interest_due_on_opening'];
					$logs .= "------------------------------------------------<br />Account Number: <a href='".site_url("/application/detailed_view/{$r['application_id']}")."'>$account_number</a><br />------------------------------------------------<br />";
					$amount = $r['amount'];
					$interest_rate = $r['interest_rate'];
					$interest_frequency = $r['interest_frequency'];
					$rate_of_interest = $interest_rate."% ".$interest_frequency;
					if($r['eir'] > 0)
					{
						$rate_of_interest_eir = $r['eir']."%";
					}
					else
					{
						$rate_of_interest_eir = "";
					}
					
					#-----------------------------------------------
					#Get Installment details - from payment_schedule
					#-----------------------------------------------

					if($mode == "old")
					{
						$sql = "SELECT *, date_format(date, '%Y%m%d') as date_key FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND date BETWEEN '$opening_date' AND '$closing_date' AND deleted = 0";
					}
					else
					{
						//in case of a LF based verbal consolidation use the original PS of the loan
						if($this->db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND late_fee > 0 AND deleted = 0") > 0)
						{
							$installment_count = $this->db->get_first("SELECT installment_count FROM disbursements WHERE id = '$disbursement_id'");
							$ignore_inactive_ps = " AND 1 ";
							//$ignore_inactive_ps = " AND skip = '2' ";
							
						}
						//else use the active PS
						else
						{
							$installment_count = $this->db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");
							$ignore_inactive_ps = " AND skip != '2' ";
						}
						
						$sql = "SELECT *, date_format(date, '%Y%m%d') as date_key FROM (SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 ORDER BY date ASC LIMIT $installment_count) as limited_ps WHERE date BETWEEN '$opening_date' AND '$closing_date'";
					}

					$entries = array();
					// AND (skip = '0' OR skip = '1')
					//echo $disbursement_id."<br />";
					//die($sql);
					$result1 = $this->db->query($sql);
					$installment_totals['principal'] = 0;
					$installment_totals['interest'] = 0;
					if(mysqli_num_rows($result1) > 0)
					{
						while($r1 = mysqli_fetch_assoc($result1))
						{
							#Creating entries for the left hand side of the borrower statement showing the dues
							
							#Date of installment in displayable format
							$date1 = showdate($r1['date'], get_option('date_display_format' , '%d-%b-%Y'));
							
							if($r1['skip'] == "0")
								$type_append = "";
							else if($r1['skip'] == "1" && $mode == "old")
								$type_append = " - (Skipped)";
							else if($r1['skip'] == "2" && $mode == "old")
								$type_append = " - (Consolidated)";
							
							#Main due entries
							if($r1['principal'] > 0)
								$entries[$r1['date_key']][] = array('date' => $date1, 'type' => "Principal$type_append", 'amount' => $r1['principal']);
							if($r1['interest'] > 0)
								$entries[$r1['date_key']][] = array('date' => $date1, 'type' => "Interest$type_append", 'amount' => $r1['interest'], );
							if($r1['late_fee'] > 0)
								$entries[$r1['date_key']][] = array('date' => $date1, 'type' => "Late Fee$type_append", 'amount' => $r1['late_fee']);
							if($r1['legal_fee'] > 0)
								$entries[$r1['date_key']][] = array('date' => $date1, 'type' => "Legal Fee$type_append", 'amount' => $r1['legal_fee']);
							if($r1['renewal_fee'] > 0)
								$entries[$r1['date_key']][] = array('date' => $date1, 'type' => "Renewal Fee$type_append", 'amount' => $r1['renewal_fee']);
							if($r1['contract_variation_fee'] > 0)
								$entries[$r1['date_key']][] = array('date' => $date1, 'type' => "Contract Variation Fee$type_append", 'amount' => $r1['contract_variation_fee']);
							if($r1['cheque_dishonour_fee'] > 0)
								$entries[$r1['date_key']][] = array('date' => $date1, 'type' => "Cheque Dishonour Fee$type_append", 'amount' => $r1['cheque_dishonour_fee']);
							if($r1['termination_fee'] > 0)
								$entries[$r1['date_key']][] = array('date' => $date1, 'type' => "Termination Fee$type_append", 'amount' => $r1['termination_fee']);
							
							#Totals of principal and interest of the dues in the time span
							if($r1['skip'] == "0" || $mode != "old")
							{
								$installment_totals['principal'] += $r1['principal'];
								$installment_totals['interest'] += $r1['interest'];
							}
						}
					}
					
					
					#---------------------------------------
					#Get Repayment details - from repayments
					#---------------------------------------
					
					$totals = array();
					$sql = "SELECT `id`, `disbursement_id`, `application_id`, `account_number`, `date`, `voucher_number`, `payer_type_id`, `other_payer_name`, `other_payer_address`, `other_payer_uid`, `amount`, `PaymentMode`, `PayDetDate`, `transaction_number`, `PayDetBank`, `remarks`, `RegularPay`, `paid_principal`, `paid_interest`, `PrincipalAdj`, `InterestAdj`, `AmountAdj`, `permit_fee`, `acceptance_fee`, `renewal_fee`, `late_fee`, `contract_variation_fee`, `cheque_dishonoured_fee`, `termination_fee`, `legal_fee`, `principal`, `interest`, `compound_interest`, `interest_growth`, `LenderID`, `RegularPrincipal`, `RegularInterest`, `AmountPrincipal`, `late_interest`, `receipt_number`, `outstanding_principal`, `NoofLateDays`, `NoofLatePayment`, `cheque_dishonour`, `payment_type_id`, `book_id`, `CollectionFees`, `deleted`, `mlcb_paystt`, date_format(date, '%Y%m%d') as date_key, 'repayment' as entry_type FROM repayments WHERE disbursement_id = '$disbursement_id' AND date BETWEEN '$opening_date' AND '$closing_date' AND book_id != (SELECT id FROM books WHERE name = 'Bad Debt Book') AND deleted = 0";
					$sql.=" UNION ";
					$sql.="SELECT `id`, `disbursement_id`, `application_id`, `account_number`, `date`, `voucher_number`, `payer_type_id`, `other_payer_name`, `other_payer_address`, `other_payer_uid`, `amount`, `PaymentMode`, `PayDetDate`, `transaction_number`, `PayDetBank`, `remarks`, `RegularPay`, `paid_principal`, `paid_interest`, `PrincipalAdj`, `InterestAdj`, `AmountAdj`, `permit_fee`, `acceptance_fee`, `renewal_fee`, `late_fee`, `contract_variation_fee`, `cheque_dishonoured_fee`, `termination_fee`, `legal_fee`, `principal`, `interest`, `compound_interest`, `interest_growth`, `LenderID`, `RegularPrincipal`, `RegularInterest`, `AmountPrincipal`, `late_interest`, `receipt_number`, `outstanding_principal`, `NoofLateDays`, `NoofLatePayment`, `cheque_dishonour`, `payment_type_id`, `book_id`, `CollectionFees`, `deleted`, `mlcb_paystt`, date_format(date, '%Y%m%d') as date_key, 'repayment_bd' as entry_type FROM repayments_bdr WHERE disbursement_id = '$disbursement_id' AND date BETWEEN '$opening_date' AND '$closing_date'  AND deleted = 0";
					
					//die($sql);
					//added by prashant: to show loan as a close if goodwill bdr entered
						$goodwill_book_id = $this->db->get_first("SELECT id FROM books WHERE name = 'Goodwill Book'");
						$bdrGoodwillFound=0;
						$repaymentArray=array();
					//
					
					$result2 = $this->db->query($sql);
					if(mysqli_num_rows($result2) > 0)
					{
						while($r2 = mysqli_fetch_assoc($result2))
						{
							//print "<pre>"; print_r($r2);
							$repaymentArray[]=$r2;
							#Date of repayment in displayable format
							$date2 = showdate($r2['date'], get_option('date_display_format' , '%d-%b-%Y'));
							
							#If the repayment has an acceptance fee(charged automatically without a payment schedule) then create a new due entry in the borrower statement to balance it
							if($r2['acceptance_fee'] && $r2['acceptance_fee'] != 0.00)
							{
								$entries[$r2['date_key']][] = array('date' => $date2, 'type' => 'Administrative Fee', 'amount' => $r2['acceptance_fee']);
							}
							
							#Repayment entries - being stored in same array as the due entries. Different indices are used to display the data on the right side of the statement
							
							//$r2['permit_fee']=$r2['permit_fee'] + $r2['late_fee'];
							//$r2['permit_fee']=$r2['permit_fee'] + $r2['late_fee'];
							if($r2['entry_type']=='repayment_bd'){
								//$r2['permit_fee']=$r2['permit_fee'] + $r2['late_fee'];
							}else{
							}
							$new_entry = array(
								'date' => $date2, 
								'principal' => $r2['principal'], 
								'amount_paid' => $r2['amount'], 
								'principal' => $r2['principal'], 
								//'interest' => $r2['interest'] + $r2['late_interest'],  
								'interest' => $r2['interest'],  
								'late_interest' => $r2['late_interest'],  
								'permit_fee' => $r2['permit_fee']
							);
							if($r2['compound_interest'] > 0 AND $r2['compound_interest'] <= $r2['interest'])
							{
								$new_entry['compound_interest'] = $r2['compound_interest'];
								//$new_entry['interest'] -= $new_entry['compound_interest'];
							}
							$entries[$r2['date_key']][] = $new_entry;
							
							#Totals of the repayment for the last row at the bottom
							$totals['amount_paid'] += $r2['amount'];
							$totals['principal_paid'] += $r2['principal'];
							//$totals['inclusive_interest_paid'] += $r2['interest'] + $r2['late_interest'];
							$totals['interest_paid'] += $r2['interest'];
							if($r2['compound_interest'] > 0 AND $r2['compound_interest'] <= $r2['interest'])
							{
								$totals['compound_interest_paid'] += $r2['compound_interest'];
								//$totals['interest_paid'] -= $r2['compound_interest'];
							}
							
							$totals['late_interest_paid'] += $r2['late_interest'];
							$totals['permit_fee_paid'] += $r2['permit_fee'];
							//late fee added in permit fee by prashant on 10-01-2018
							//same condition handled again on 22-02-2018 
							//late fee removed from permit fee due to issue with other client
						}
						
					}
					
					ksort($entries);
					
						foreach($repaymentArray as $r2)
						{
							//$bdrGoodwillFound
							//print $r2['entry_type'].'<br>';
							if($r2['entry_type']=='repayment_bd' && $r2['book_id']==$goodwill_book_id){
								$bdrGoodwillFound=1;
							}
						}
					
					//print "<pre>";print_r($entries);die();
					#---------------------------------------
					#Getting LF/LI/etc as on closing date
					#---------------------------------------
					$return = calculate_due_borrowers_statement($disbursement_id, $closing_date, $mode, 1); $logs .= $return['logs'];
					$closing_late_fee = $return['late_fee'];
					$closing_contract_variation_fee = $return['contract_variation_fee'];
					$closing_late_interest = $return['late_interest'];
					$closing_permit_fee = $closing_late_fee + $closing_contract_variation_fee;
					//added on 16122015
					$ci = $return['compound_interest'];
					

					$interest_growth = get_interest_growth($disbursement_id, $closing_date, $opening_date); $logs .= $interest_growth['logs'];
					$interest_growth = $interest_growth['interest_growth'];

					
					#---------------------------------------
					#Opening data
					#---------------------------------------
					$sql = 
					"SELECT 
						IFNULL(SUM(principal), 0) as paid_principal, 
						IFNULL(SUM(r.interest - IF(r.compound_interest > 0 AND r.compound_interest <= r.interest, r.compound_interest, 0)), 0) as paid_interest, 
						IFNULL(SUM(amount), 0) as paid_amount 
					FROM repayments r
					WHERE 
						DATE < '$opening_date' AND deleted = 0 AND 
						disbursement_id = '$disbursement_id' AND book_id != (SELECT id FROM books WHERE name = 'Bad Debt Book')";
					//die($sql);
					$result3 = $this->db->query($sql) or die($sql);
					if(mysqli_num_rows($result3) > 0)
					{
						while($r = mysqli_fetch_assoc($result3))
						{
							$paid_principal = $r['paid_principal'];
							$paid_interest = $r['paid_interest'];
							$past_paid_amount = $r['paid_amount'];

							$opening_principal = $total_principal_due - $r['paid_principal'];

							#---------------------------------------
							#Getting LF/LI/etc for the timespan
							#---------------------------------------
							$return = calculate_due_borrowers_statement($disbursement_id, date("Y-m-d", strtotime($opening_date)-86400, 1), $mode); // $logs .= $return['logs'];
							$opening_late_fee = $return['late_fee'];
							$opening_contract_variation_fee = $return['contract_variation_fee'];
							$opening_late_interest = $return['late_interest'];
							$opening_permit_fee = $opening_late_fee + $opening_contract_variation_fee;

							$late_fee = $closing_late_fee - $opening_late_fee;
							$contract_variation_fee = $closing_contract_variation_fee - $opening_contract_variation_fee;
							$late_interest = $closing_late_interest - $opening_late_interest;
							
							$prev_closing_ig = get_interest_growth($disbursement_id, date("Y-m-d", strtotime($opening_date)-86400));
							$prev_closing_ig = round($prev_closing_ig['interest_growth'], 2);
							
							$opening_ig = get_interest_growth($disbursement_id, $opening_date);
							
							$opening_interest = $total_interest_due_on_opening - $r['paid_interest'] +  $prev_closing_ig;
							$logs .= "Total interest on opening date as per installements: $total_interest_due_on_opening<br />";
							$logs .= "Interest paid till opening date: {$r['paid_interest']}<br />";
							$logs .= "Opening Interest: $total_interest_due_on_opening - {$r['paid_interest']} = $opening_interest<br /><br />";
						}
					}
					
					
					if($bdrGoodwillFound==1){
						$closing_interest =0;
						$closing_late_interest =0;
						$closing_permit_fee=0;
						$closing_principal=0;
						$closing_interest=0;
					}else{
						if($late_fee > 0) $entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => 'Late Fee', 'amount' => $late_fee);
						if($late_interest > 0) $entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => "Late Interest", 'amount' => $late_interest);
						if($interest_growth) $entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => "Overdue Interest", 'amount' => $interest_growth);
						//added on 17122015
						if($ci > 0) $entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => "Compound Interest", 'amount' => $ci);

						#---------------------------------------
						#Closing data
						#---------------------------------------
						$closing_principal = round($opening_principal - $totals['principal_paid'], 2);
						
						#old closing_interest calculation having an issue to sometimes return a "-0".
						$closing_interest = round($total_interest_due_on_opening + $opening_ig['interest_growth'] - $paid_interest - ($totals['interest_paid']-$totals['compound_interest_paid']) + $installment_totals['interest'] + $interest_growth + $ci, 2); 
					
					}
					
					//09032016 - Negative closing interest/LI appearing in case of loans with pre payment of interest.
					//(2016-12-29)Ryan: change the condition from '<' to '<=' so negative zero will have the negative removed. Only Closing I was affected, closing LI and PF were added as precaution.
					if($closing_interest <= 0)
						$closing_interest = 0;
					if($closing_late_interest <= 0)
						$closing_late_interest = 0;
					if($closing_permit_fee <= 0)
						$closing_permit_fee = 0;
					
					$closing_total = $closing_principal + $closing_interest + $closing_late_interest + $closing_permit_fee;
					
					$logs .= "Total interest paid in time period: {$totals['interest_paid']}<br /><br />";
					$logs .= "Closing interest: ".round($opening_interest, 2)." - ".round($totals['interest_paid'], 2)." + ".round($installment_totals['interest'], 2)." = $closing_interest<br /><br />";
					
					
					if(get_option("show_branch_selection")){
						$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE id = '".$disbursement_id."'");
						$letter_head = letter_head_branch($branch_id);
					}else{
						$letter_head = letter_head();
					}

					$fee_details = get_fee_details($disbursement_id);

				//	$address = $dcd['b1']['address1'] ? $dcd['b1']['address1'] : $address;
					if($dcd['b1']['address1']) {
						$str = explode(' ', $dcd['b1']['address1']);
						$addr = '';
						for($i=0; $i<count($str); $i++) {
							if($i==1 || $i==4)
								$addr .= $str[$i].' <br>';
							else
								$addr .= $str[$i].' ';
						}
						$address = $addr;
					}
					$hand_phone = $dcd['b1']['hand_phone'] ? $dcd['b1']['hand_phone'] : $hand_phone;
					if($dumpmode == "excel")
					{
						$excel_data[] = array(
							'borrower' => $borrower, 
							'address' => $address, 
							'uid' => $uid, 
							'hand_phone' => $hand_phone, 
							'account_number' => $account_number, 
							'date' => $date, 
							'date_raw' => $date_raw, 
							'amount' => $amount, 
							'rate_of_interest' => $rate_of_interest, 
							'rate_of_interest_eir' => $rate_of_interest_eir, 
							'dispay_eir' => $dispay_eir, 
							'opening_date_print' => $opening_date_print, 
							'opening_principal' => $opening_principal, 
							'opening_interest' => $opening_interest, 
							'opening_late_interest' => $opening_late_interest, 
							'opening_permit_fee' => $opening_permit_fee, 
							'entries' => $entries,
							'totals' => $totals, 
							'closing_date_print' => $closing_date_print, 
							'closing_principal' => $closing_principal, 
							'closing_interest' => $closing_interest, 
							'closing_late_interest' => $closing_late_interest, 
							'closing_permit_fee' => $closing_permit_fee, 
							'closing_total' => $closing_total, 
							'fee_details' => $fee_details, 
						);
					}
					$opening_interest=number_format($opening_interest,2);
					$opening_principal=number_format($opening_principal,2);
					$opening_late_interest=number_format($opening_late_interest,2);
					$opening_permit_fee=number_format($opening_permit_fee,2);
					
					if($entries || true)
					{
						if($rate_of_interest_eir && $date_raw < "2015-10-01")
						{
							$dispay_eir = "
							<tr>
								<td>EIR:</td>
								<th>$rate_of_interest_eir</th>
							</tr>";
						}
						$page = "
							<table>
								<tr>
									<td width=\"50%\" style='padding-left:50px;'>
										<strong>$borrower</strong><br />
										$address<br />
									</td>
									<td width=\"50%\">$letter_head</td>
								</tr>
							</table>
							<hr />
							<table>
								<tr>
									<td width=\"50%\">
										<table>
											<tr>
												<td>Identification Number:</td>
												<th>$uid</th>
											</tr>
											<tr>
												<td>Hand Phone:</td>
												<th>$hand_phone</th>
											</tr>
											<tr>
												<td>Loan Account Number:</td>
												<th>$account_number</th>
											</tr>
											<tr>
												<td>Date of Loan:</td>
												<th>$date</th>
											</tr>
										</table>
									</td>
									<td>
										<table>
											<tr>
												<td>Principal:</td>
												<th>$amount</th>
											</tr>
											<tr>
												<td>Rate of Interest:</td>
												<th>$rate_of_interest</th>
											</tr>
											$dispay_eir
											<tr>
												<td>Late Fee:</td>
												<th>{$fee_details['late_fee_rate']}</th>
											</tr>
											<tr>
												<td>Contract Variation Fee:</td>
												<th>{$fee_details['contract_variation_fee']} per occasion</th>
											</tr>
										</table>
									</td>
								</tr>
							</table>
							<hr />
							<strong>STATEMENT OF ACCOUNTS</strong>
							<table>
								<tr>
									<td>Opening as of:</td>
									<th>$opening_date_print</th>
									<td>Opening Principal:</td>
									<th>$opening_principal</th>
									<td>Opening Interest:</td>
									<th>$opening_interest</th>
									<td>Opening Late Interest:</td>
									<th>$opening_late_interest</th>
									<td>Opening Permitted Fee:</td>
									<th>$opening_permit_fee</th>
								</tr>
							</table>
							<table class=\"listing\" cellpadding=\"5\">
								<thead>
									<tr>
										<th class=\"bold\" width=\"0\" rowspan=\"2\">Date</th>
										<th class=\"bold\" colspan=\"2\" style=\"text-align: center;\">Payable</th>
										<th class=\"bold\" colspan=\"5\" style=\"text-align: center;\">Paid</th>
									</tr>
									<tr>
										<th class=\"bold\" width=\"0\">Type</th>
										<th class=\"bold\" width=\"0\">Amount</th>
										<th class=\"bold\" width=\"100\">Total Amount Paid</th>
										<th class=\"bold\" width=\"100\">Amount paid towards principal</th>
										<th class=\"bold\" width=\"100\">Amount paid towards interest(including compound interest)</th>
										<th class=\"bold\" width=\"100\">Amount paid towards late interest</th>
										<th class=\"bold\" width=\"100\">Amount paid towards permitted fees(including late fees)</th>
									</tr>
								</thead>";
								foreach($entries as $k=>$r3) {
									foreach($r3 as $r4) {
									$page .= "
										<tr nobr=\"true\">
											<td>{$r4['date']}</td>
											<td>{$r4['type']}</td>
											<td>{$r4['amount']}</td>
											<td>{$r4['amount_paid']}</td>
											<td>{$r4['principal']}</td>
											<td>{$r4['interest']}</td>
											<td>{$r4['late_interest']}</td>
											<td>{$r4['permit_fee']}</td>
										</tr>";
									}
								}
								$page .= "
									<tr>
										<td></td>
										<td></td>
										<td></td>
										<td class=\"bold\">{$totals['amount_paid']}</td>
										<td class=\"bold\">{$totals['principal_paid']}</td>
										<td class=\"bold\">{$totals['interest_paid']}</td>
										<td class=\"bold\">{$totals['late_interest_paid']}</td>
										<td class=\"bold\">{$totals['permit_fee_paid']}</td>
									</tr>
							</table>
							<table>
								<tr>
									<td>Closing as of:</td>
									<th>$closing_date_print</th>
									<td>Closing Principal:</td>
									<th>$closing_principal</th>
									<td>Closing Interest:</td>
									<th>$closing_interest</th>
									<td>Closing Late Interest:</td>
									<th>$closing_late_interest</th>
									<td>Closing Permitted Fee:</td>
									<th>$closing_permit_fee</th>
								</tr>
							</table>
						";
						
						$grand_total_principal=$grand_total_principal + $closing_principal;
						
					
						//if($closing_total > 0 && false) $page .= "Total Due: <strong>$closing_total</strong>";
						/*
						$sql = "SELECT *, date_format(date, '%Y%m%d') as date_key, 'repayment' as entry_type FROM repayments WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date' AND book_id != (SELECT id FROM books WHERE name = 'Bad Debt Book') AND deleted = 0";
						$sql.=" UNION ";
						$sql.="SELECT `id`, `disbursement_id`, `application_id`, `account_number`, `date`, `voucher_number`, `payer_type_id`, `other_payer_name`, `other_payer_address`, `other_payer_uid`, `amount`, `PaymentMode`, `PayDetDate`, `transaction_number`, `PayDetBank`, `remarks`, `RegularPay`, `paid_principal`, `paid_interest`, `PrincipalAdj`, `InterestAdj`, `AmountAdj`, `permit_fee`, `acceptance_fee`, `renewal_fee`, `late_fee`, `contract_variation_fee`, `cheque_dishonoured_fee`, `termination_fee`, `legal_fee`, `principal`, `interest`, `compound_interest`, `interest_growth`, `LenderID`, `RegularPrincipal`, `RegularInterest`, `AmountPrincipal`, `late_interest`, `receipt_number`, `outstanding_principal`, `NoofLateDays`, `NoofLatePayment`, `cheque_dishonour`, `payment_type_id`, `book_id`, `CollectionFees`, `deleted`, `mlcb_paystt`, date_format(date, '%Y%m%d') as date_key, 'repayment_bd' as entry_type FROM repayments_bdr WHERE disbursement_id = '$disbursement_id' AND date <= '$closing_date'  AND deleted = 0";
						
						$amount_paid_2018=0;
						
						$result2 = $this->db->query($sql);
						if(mysqli_num_rows($result2) > 0)
						{
							while($r2 = mysqli_fetch_assoc($result2))
							{
								#Totals of the repayment for the last row at the bottom
								$amount_paid_2018 += $r2['amount'];
								
							}
						}
						$totals['amount_paid']=$amount_paid_2018;
						*/
						//(2016-03-18)Ryan: Show total payable to loans with date greater or equal to "2015-10-01"
						//if($date_raw >= "2015-10-01") 
						//{
							$total_payable_cap = $amount * 2; //cap = 200% of principal
							$amount_paid = ($totals['amount_paid']) ? $totals['amount_paid']: 0;
							//print "$closing_total + $amount_paid > $total_payable_cap";die();
							//$closing_date
							//print "$closing_total + $amount_paid > $total_payable_cap";die();
							//if calculated total is more than 200% of principal, make calc total equal to cap 
							if($closing_total + $amount_paid + $past_paid_amount> $total_payable_cap){ 
								
								$total_payable = $total_payable_cap - $amount_paid - $past_paid_amount;
							}else{
								$total_payable = $closing_total;
							}
							// $total_payable = $closing_total - $amount_paid; //deduct it by amount paid
							$grand_total_payable=$grand_total_payable +$total_payable ;
							if($borrower_type_id!=2){
								
								$page .= "Total Payable: <strong>$total_payable</strong><br>";
							}
						//}
							
						$pages[] = $page;
					}
					//grand total
					
				}
				if($_GET['show_logs']) die($logs);
				
					if(count($pages) > 0){
						$grand_total_principal='$'.number_format($grand_total_principal,2);
						$grand_total_payable='$'.number_format($grand_total_payable,2);
						
						$html="	<hr><table>
									<tr>
										<td>Total Outstanding Principal Amount: <b>$grand_total_principal</b></td>
										<td>Total Outstanding Payable Amount:<b>$grand_total_payable</b></td>
									</tr>
								</table><hr>";
						$pages[count($pages)-1].=$html;
					}
				
			}
			else
			{
				//$pages[] = "No loans found - $sql";
			}
		}
		if($dumpmode == "excel")
			return $excel_data;

		$pages = implode("<pagebreak />", $pages);
		if(!$pages) return false;
		//die($pages);
		#Generate HTML
		$html = "
		<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">
		<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"en\" >
		<head>
			<style>
				body {font-size: 9pt;}
		
				table {width: 100%; page-break-after: always; }
				table td, table th {vertical-align: top;text-align: left;}
		
				.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
				.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
				.listing th {width: 200px; text-align: left;font-weight: bold;}
				.listing td {}
				
				.letter_head{margin-bottom: 10px;}
		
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
			$pages
		</body>
		</html>
";
		//die($html);
		return $html;
	}

	function borrower_statement_content_new($id, $opening_date, $closing_date, $disbursement_id_filter = '', $dumpmode='html', $type)
	{
		/*
		$o = $this->load->controller("repayment");
		$dues=calculate_due_till_date(29, '2019-05-31','',1);
		//$dues = $o->total_cost_imposed(29, '2019-05-31',1);
		print "<pre>";print_r($dues);
		die();
		*/
		$mode = G('mode');
		//$dues=calculate_due_till_date(4332, '2019-01-10','',1);
		//print "<pre>";print_r($dues);die();
		$this->load->helper("letter_head");

		if(!empty($closing_date)){
			$closing_date = $this->db->mres($closing_date);
		}
		else {
			$closing_date = date("d-m-Y");
		}
		//print "*****$closing_date*********";die();
		#Get borrower and disbursements details
		$sql = "SELECT b.id, b.name, b.uid, b.hand_phone, b.address1, b.email, b.blk, b.level, b.unit, b.street, b.building, b.pincode, b.borrower_type_id FROM borrowers b WHERE b.id = '$id'";
		$result = $this->db->query($sql);
		$r = mysqli_fetch_assoc($result);
		$borrower_type_id = $r['borrower_type_id'];
		$borrower_id = $r['id'];
		$borrower = $r['name'];
		$uid = $r['uid'];
		$hand_phone = $r['hand_phone'];
		$address = $r['address1'];
		$email = $r['email'];
		if($address) {
			$str = explode(' ', $r['address1']);
			$addr = '';
			for($i=0; $i<count($str); $i++) {
				if($i==1 || $i==4)
					$addr .= $str[$i].' <br>';
				else
					$addr .= $str[$i].' ';
			}
			$address = $addr;
		}
		if($address == "")
		{
			if($r['blk']) $address_array[] = "Blk: {$r['blk']}";
			if($r['level']) $address_array[] = "Level: {$r['level']}";
			if($r['unit']) $address_array[] = "<br>Unit: {$r['unit']}";
			if($r['street']) $address_array[] = "Street: {$r['street']}";
			if($r['building']) $address_array[] = "<br>Building: {$r['building']}";
			if($r['pincode']) $address_array[] = "<br>Postal Code: {$r['pincode']}";
			$address = implode(", ", $address_array);
		}

		#Lender Data - for header
		$lender_name = get_option('lender_name');
		$lender_address = get_option('address1');
		$registration_number = get_option('registration_number');
		if(get_option('service_phone')) $lender_phone[] = get_option('service_phone');
		$lender_phone = implode(", ", $lender_phone);

		$timestamp = strtotime($closing_date);
		$statementDate = date('d-m-Y', $timestamp);

			$grand_total_principal=0;
			$grand_total_payable=0;
		
		if(get_option("show_branch_selection")){
			$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE id = '".$disbursement_id_filter."'");
			$lender_address = $this->db->get_first("SELECT address FROM branch WHERE id = '".$branch_id."'");
		}
		
		$page = "
				<table>
					<tr><td align=\"center\" style=\"font-size:16px;\"><strong>Statement of Accounts (as at $statementDate)</strong></td></tr>
				</table>
				<table style=\"padding-top: 20px;\">
					<tr>
						<td width=\"50%\">
							<table>
								<tr>
									<td>Business Name: </td><th style='padding-left:15px;'><strong>$lender_name</strong></span></th>
								</tr>
								<tr>
									<td>Business Address: </td><td style='padding-left:15px;'>$lender_address</span></td>
								</tr>
								<tr>
									<td>Business Telephone: </td><td style='padding-left:15px;'>$lender_phone</span></td>
								</tr>
							</table>
						</td>
						<td>
						</td>
					</tr>
				</table>
				<hr />
				<table>
					<tr>
						<th>Details of Invoice</th>
					</tr>
					<tr>
						<td width=\"50%\">
							<table>
								<tr>
									<td>Name:</td>
									<th style='padding-left:15px;'>$borrower</th>
								</tr>
								<tr>
									<td>Address:</td>
									<th style='padding-left:15px;'>$address</th>
								</tr>
							</table>
						</td>
						<td>
							<table>
								<tr>
									<td>ID No.:</td>
									<th style='padding-left:15px;'>$uid</th>
								</tr>
								<tr>
									<td>Tel. No.</td>
									<th style='padding-left:15px;'>$hand_phone</th>
								</tr>
							</table>
						</td>
					</tr>
				</table>
				<hr />";

		$lArray = array();
		if(mysqli_num_rows($result) > 0) { 
			/* if($_GET['show_closed_loans'] == 1) {
				$condition = "";
			} else {
				$condition = " AND d.status!=1
						AND d.id NOT IN (SELECT disbursement_id FROM `repayments_bdr` WHERE status=1)";
			} */
			// getting active loans & bad debt active loans
			
		$show_all_bad_debt="";
		if(get_option('show_all_bad_debt_loan_in_soa')){
			$show_all_bad_debt=" (d.status = '2') OR ";
		}

			/* code added on 16-01-2019 */
			if($_GET['show_closed_loans'] == 1)
			{
				//$dstatus = "AND d.status = '1' AND (SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$closing_date'";
			}
			else
			{
				$dstatus = "AND ap.id NOT IN(select application_id from repayments_bdr WHERE (status=1 OR goodwill=1) AND deleted = 0)
				
				AND ((d.status = '0') OR $show_all_bad_debt
				
				(SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$closing_date'
				OR
				(SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$opening_date' AND '$closing_date' ORDER BY date ASC LIMIT 1) >= '$opening_date' and (SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$opening_date' AND '$closing_date' ORDER BY date DESC LIMIT 1) <= '$closing_date'
				
				)";
				
			}
			/* code added on 16-01-2019 */
			
			
			if($disbursement_id_filter)
			{
				$dstatus = "AND d.id = '$disbursement_id_filter'";
			}
			$d_status = "";
			$bd_status = "";
			if($type == 'borrowers') {
				//commented by Prashant
				//$d_status = " AND d.status=0";
				
				$bd_status = " AND bd.status=0";
			}
			//ADDED DISBURSEMENT ID IN WHERE CONDITION AND REMOVED STATUS FILTER 
			$sql1 = "SELECT ap.id as ApplId, d.id, d.account_number, borrower_id 
						FROM applications ap 
						LEFT JOIN disbursements d ON d.application_id = ap.id 
						WHERE ap.borrower_id = '$id' AND ap.deleted=0 $d_status $dstatus";
			$sql1.=" UNION ";
			$sql1 .= "SELECT ap.id as ApplId, d.id, d.account_number, borrower_id 
						FROM applications ap 
						LEFT JOIN disbursements d ON d.application_id = ap.id 
						LEFT JOIN repayments_bdr bd ON bd.disbursement_id = d.id
						WHERE ap.borrower_id = '$id' AND ap.deleted=0 $bd_status AND bd.deleted=0 $dstatus";
			//die($sql1);
			$result1 = $this->db->query($sql1);
			while($l = mysqli_fetch_assoc($result1)) {
				$lArray[]=$l;
			}

			if(mysqli_num_rows($result1) > 0)
			{
				for($s=0;$s<count($lArray);$s++) {

					$sql = "
					SELECT d.date as opening_date, ap.borrower_id, d.status, 
					(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as last_repayment_date, 
					(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as last_ps_date 
					FROM disbursements d 
					LEFT JOIN applications ap ON d.application_id = ap.id 
					WHERE d.id = '".$lArray[$s]['id']."' AND ap.deleted = 0";
					$result = $this->db->query($sql) or die($sql);
					$r = mysqli_fetch_assoc($result);
			
					$opening_date = $r['opening_date'];
					$borrower_id = $r['borrower_id'];

					$loan_closed = 0;
					if($r['status'] == "1")
					{
						$last_repayment_date = $r['last_repayment_date'];
						$last_ps_date = $r['last_ps_date'];
						//logic 1: whichever date is larger = closing date as loan is closed. Hence Last activity = closing date
						//$closing_date = strtotime($last_repayment_date) > strtotime($last_ps_date) ? $last_repayment_date : $last_ps_date;
			
						//logic 2: loan is closed, so ignore any PS entries after last repayment.
						//$closing_date = $last_repayment_date;
						if(strtotime($last_repayment_date) > strtotime($closing_date)) {
							$closing_date = $closing_date;
						}
						else {
							$closing_date = $last_repayment_date;
							$loan_closed = 1;
						}
						
					}
					else
					{
						if(empty($closing_date)){
							$closing_date = date("Y-m-d");
						}
					}
					
					if(!empty($opening_date)){
						$opening_date = $this->db->mres($opening_date);
					}
					if(!empty($closing_date)){
						$closing_date = $this->db->mres($closing_date);
					}
					//print $opening_date.'<br>'.$closing_date;die();

					#Convert user date to DB date
					$opening_date = dbdate($opening_date);
					$closing_date = dbdate($closing_date);

					$opening_date_print = showdate($opening_date, get_option('date_display_format' , '%d-%b-%Y'));
					$closing_date_print = showdate($closing_date, get_option('date_display_format' , '%d-%b-%Y'));

					$opening_date_key = showdate($opening_date, "Ymd");
					$closing_date_key = showdate($closing_date, "Ymd");
					
					if($_GET['show_closed_loans'] == 1)
					{
						$dstatus = "AND d.status = '1' AND (SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$opening_date'";
					}
					else
					{
						//$dstatus = "AND (d.status = '0' OR (SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$closing_date')";
						$dstatus = "AND ap.id NOT IN(select application_id from repayments_bdr WHERE (status=1 OR goodwill=1) AND deleted = 0)
						
						AND ((d.status = '0') OR 
						
						(SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$closing_date'
						OR
						(SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$opening_date' AND '$closing_date' ORDER BY date ASC LIMIT 1) >= '$opening_date' and (SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$opening_date' AND '$closing_date' ORDER BY date DESC LIMIT 1) <= '$closing_date'
						
						)";
						
					}
					$disbursement_id_filter1 = $lArray[$s]['id'];
					/* if($disbursement_id_filter)
					{
						$dstatus = "AND d.id = '$disbursement_id_filter'";
					} */
					$dstatus = "AND d.id = '$disbursement_id_filter1'";
					
					$uri = load_class('Uri');
					$ac = $this->load->controller("application");
					if(session_get('username') != "root" && !is_admin() && $uri->get_class()!='cronjob') $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";

					#Get open loan details for the borrower
					$sql = "
					SELECT ap.id as application_id, d.id as disbursement_id, d.account_number, d.date, d.amount as amount, d.interest_rate, d.late_interest_rate, d.acceptance_fee, d.acceptance_fee_percent, d.deposit, d.deposit_percent, tf.name as interest_frequency, d.eir, 
					(SELECT SUM(interest) as interest FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND deleted = 0) as interest, 
					(SELECT SUM(interest) as interest FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND date < '$opening_date' AND deleted = 0) as interest_due_on_opening, 
					IF(interest_calculation_method_id = '2', d.amount, (SELECT SUM(principal) FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND deleted = 0)) as principal
					
					FROM applications ap 
					LEFT JOIN disbursements d ON ap.id = d.application_id 
					LEFT JOIN time_frequencies tf ON tf.id = d.interest_frequency_id
					
					WHERE ap.borrower_id = '$borrower_id' $dstatus AND d.date <= '$closing_date' $ro_where AND ap.deleted = 0
					";
					//die($sql);
					$result = $this->db->query($sql);
					if(mysqli_num_rows($result) > 0)
					{
						while($r = mysqli_fetch_assoc($result))
						{

							$application_id = $r['application_id'];
							$disbursement_id = $r['disbursement_id'];

							//get historical address
							$dcd = get_disbursement_contact_details($r['disbursement_id']);

							$account_number = $r['account_number'];
							$date_raw = $r['date'];
							$date = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
							$opening_date_print = (strtotime($opening_date_print) > strtotime($r['date'])) ? showdate($opening_date, get_option('date_display_format' , '%d-%b-%Y')) : $date;
							$total_principal_due = $r['principal'];
							$total_interest_due = $r['interest'];
							$acceptance_fee = $r['acceptance_fee'];
							$acceptance_fee_percent = $r['acceptance_fee_percent'];
							$deposit = $r['deposit'];
							$deposit_percent = $r['deposit_percent'];
							$total_interest_due_on_opening = $r['interest_due_on_opening'];
							$logs .= "------------------------------------------------<br />Account Number: <a href='".site_url("/application/detailed_view/{$r['application_id']}")."'>$account_number</a><br />------------------------------------------------<br />";
							$amount = $r['amount'];
							$interest_rate = $r['interest_rate'];
							$late_interest_rate = $r['late_interest_rate'];
							$interest_frequency = $r['interest_frequency'];
							$rate_of_interest = $interest_rate."% ".$interest_frequency;
							if($interest_frequency == "monthly")
							{
								$rate_of_interest_monthly = $interest_rate."% ";
								$rate_of_late_interest_monthly = $late_interest_rate."% ";
							}
							else if($interest_frequency == "annually")
							{
								$rate_of_interest_monthly = round($interest_rate/12, 2)."% ";
								$rate_of_late_interest_monthly = round($late_interest_rate/12, 2)."% ";
							}
							if($r['eir'] > 0)
							{
								$rate_of_interest_eir = $r['eir']."%";
							}
							else
							{
								$rate_of_interest_eir = "";
							}
							
							#-----------------------------------------------
							#Get Installment details - from payment_schedule
							#-----------------------------------------------

							if($mode == "old")
							{
								$sql = "SELECT *, date_format(date, '%Y%m%d') as date_key FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND date BETWEEN '$opening_date' AND '$closing_date' AND deleted = 0";
							}
							else
							{
								//in case of a LF based verbal consolidation use the original PS of the loan
								if($this->db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND late_fee > 0 AND deleted = 0") > 0)
								{
									$installment_count = $this->db->get_first("SELECT installment_count FROM disbursements WHERE id = '$disbursement_id'");
									$ignore_inactive_ps = " AND 1 ";
									//$ignore_inactive_ps = " AND skip = '2' ";
									
								}
								//else use the active PS
								else
								{
									$installment_count = $this->db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");
									$ignore_inactive_ps = " AND skip != '2' ";
								}

								$sql = "SELECT *, date_format(date, '%Y%m%d') as date_key FROM (SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 ORDER BY date ASC LIMIT $installment_count) as limited_ps WHERE date BETWEEN '$opening_date' AND '$closing_date'";
							}

							$entries = array();
							// AND (skip = '0' OR skip = '1')
							//echo $disbursement_id."<br />";
							//die($sql);
							$result1 = $this->db->query($sql);
							$installment_totals['amount'] = 0;
							$installment_totals['principal'] = 0;
							$installment_totals['interest'] = 0;
							if(mysqli_num_rows($result1) > 0)
							{
								while($r1 = mysqli_fetch_assoc($result1))
								{
									
									#Creating entries for the left hand side of the borrower statement showing the dues
									
									#Date of installment in displayable format
									$date1 = showdate($r1['date'], get_option('date_display_format' , '%d-%b-%Y'));
									

									$entries[$r1['date_key']][] = array(
											'data_type' => 'PS', 
											'application_id' => $r1['application_id'], 
											'disbursement_id' => $r1['disbursement_id'], 
											'date' => $date1, 
											'principal' => $r1['principal'],
											'interest_rate' => $r1['interest'],
											'late_interest' => $r1['late_interest'],
											'late_fee' => $r1['late_fee']
										);	
									
									#Totals of principal and interest of the dues in the time span
									if($r1['skip'] == "0" || $mode != "old")
									{
										$installment_totals['amount'] += $r1['amount'];
										$installment_totals['principal'] += $r1['principal'];
										$installment_totals['interest'] += $r1['interest'];
									}
								}
							}
							$first_payment_date = $this->db->get_first("SELECT date FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");

							#---------------------------------------
							#Get Repayment details - from repayments
							#---------------------------------------
							
							$totals = array();
							$sql = "SELECT `id`, `disbursement_id`, `application_id`, `account_number`, `date`, `voucher_number`, `payer_type_id`, `other_payer_name`, `other_payer_address`, `other_payer_uid`, `amount`, `PaymentMode`, `PayDetDate`, `transaction_number`, `PayDetBank`, `remarks`, `RegularPay`, `paid_principal`, `paid_interest`, `PrincipalAdj`, `InterestAdj`, `AmountAdj`, `permit_fee`, `acceptance_fee`, `renewal_fee`, `late_fee`, `contract_variation_fee`, `cheque_dishonoured_fee`, `termination_fee`, `legal_fee`, `principal`, `interest`, `compound_interest`, `interest_growth`, `LenderID`, `RegularPrincipal`, `RegularInterest`, `AmountPrincipal`, `late_interest`, `receipt_number`, `outstanding_principal`, `NoofLateDays`, `NoofLatePayment`, `cheque_dishonour`, `payment_type_id`, `book_id`, `CollectionFees`, `deleted`, `mlcb_paystt`, date_format(date, '%Y%m%d') as date_key, 'repayment' as entry_type, null as bdr_status FROM repayments WHERE disbursement_id = '$disbursement_id' AND date BETWEEN '$opening_date' AND '$closing_date' AND book_id != (SELECT id FROM books WHERE name = 'Bad Debt Book') AND deleted = 0";
							$sql.=" UNION ";
							$sql.="SELECT `id`, `disbursement_id`, `application_id`, `account_number`, `date`, `voucher_number`, `payer_type_id`, `other_payer_name`, `other_payer_address`, `other_payer_uid`, `amount`, `PaymentMode`, `PayDetDate`, `transaction_number`, `PayDetBank`, `remarks`, `RegularPay`, `paid_principal`, `paid_interest`, `PrincipalAdj`, `InterestAdj`, `AmountAdj`, `permit_fee`, `acceptance_fee`, `renewal_fee`, `late_fee`, `contract_variation_fee`, `cheque_dishonoured_fee`, `termination_fee`, `legal_fee`, `principal`, `interest`, `compound_interest`, `interest_growth`, `LenderID`, `RegularPrincipal`, `RegularInterest`, `AmountPrincipal`, `late_interest`, `receipt_number`, `outstanding_principal`, `NoofLateDays`, `NoofLatePayment`, `cheque_dishonour`, `payment_type_id`, `book_id`, `CollectionFees`, `deleted`, `mlcb_paystt`, date_format(date, '%Y%m%d') as date_key, 'repayment_bd' as entry_type, status as bdr_status FROM repayments_bdr WHERE disbursement_id = '$disbursement_id' AND date BETWEEN '$opening_date' AND '$closing_date'  AND deleted = 0";
							
							//die($sql);
							//added by prashant: to show loan as a close if goodwill bdr entered
								$goodwill_book_id = $this->db->get_first("SELECT id FROM books WHERE name = 'Goodwill Book'");
								$bdrGoodwillFound=0;
								$bdrGoodwillAmount=0;
								$bdrClosedFound=0;
								$repaymentArray=array();
							//
							
							$result2 = $this->db->query($sql);
							if(mysqli_num_rows($result2) > 0)
							{
								while($r2 = mysqli_fetch_assoc($result2))
								{
									//print "<pre>"; print_r($r2);
									$repaymentArray[]=$r2;
									#Date of repayment in displayable format
									$date2 = showdate($r2['date'], get_option('date_display_format' , '%d-%b-%Y'));
									
									$new_entry = array(
										'data_type' => 'REPAYMENT', 
										'application_id' => $r2['application_id'], 
										'disbursement_id' => $r2['disbursement_id'], 
										'date' => $date2, 
										'amount_paid' => $r2['amount'], 
										'principal_paid' => $r2['principal'], 
										//'interest' => $r2['interest'] + $r2['late_interest'],  
										'interest_paid' => $r2['interest'],  
										'late_interest_paid' => $r2['late_interest'],  
										'permit_fee_paid' => $r2['permit_fee'],
										'acceptance_fee' => $r2['acceptance_fee'],
									);
									if($r2['compound_interest'] > 0 AND $r2['compound_interest'] <= $r2['interest'])
									{
										$new_entry['compound_interest'] = $r2['compound_interest'];
										//$new_entry['interest'] -= $new_entry['compound_interest'];
									}
									$entries[$r2['date_key']][] = $new_entry;

									#Totals of the repayment for the last row at the bottom
									$totals['amount_paid'] += $r2['amount'];
									$totals['principal_paid'] += $r2['principal'];
									//$totals['inclusive_interest_paid'] += $r2['interest'] + $r2['late_interest'];
									$totals['interest_paid'] += $r2['interest'];
									if($r2['compound_interest'] > 0 AND $r2['compound_interest'] <= $r2['interest'])
									{
										$totals['compound_interest_paid'] += $r2['compound_interest'];
										//$totals['interest_paid'] -= $r2['compound_interest'];
									}
									
									$totals['late_interest_paid'] += $r2['late_interest'];
									$totals['permit_fee_paid'] += $r2['permit_fee'];
									$totals['acceptance_fee_paid'] += $r2['acceptance_fee'];
									//late fee added in permit fee by prashant on 10-01-2018
									//same condition handled again on 22-02-2018 
									//late fee removed from permit fee due to issue with other client
								}
							}
							
							ksort($entries);
							//print "<pre>";print_r($entries);die();
							foreach($repaymentArray as $r2)
							{
								//$bdrGoodwillFound
								//print $r2['entry_type'].'<br>';
								if($r2['entry_type']=='repayment_bd' && $r2['book_id']==$goodwill_book_id){
									$bdrGoodwillFound=1;
								}
								if($r2['entry_type']=='repayment_bd' && $r2['bdr_status']==1){
									$bdrClosedFound=1;
									$loan_closed = 1;
								}
								// amount declare for goodwill will be the amount shown in discount given column
								if($r2['book_id']==$goodwill_book_id) {
									$bdrGoodwillAmount=$r2['amount'];
								}
							}
							$loan_status = $this->db->get_first("SELECT status FROM disbursements WHERE id = '$disbursement_id'");
							if($loan_status=='1'){
								//$bdrClosedFound=1;
								$loan_closed = 1;
							}
							
							#---------------------------------------
							#Getting LF/LI/etc as on closing date
							#---------------------------------------
							$return = calculate_due_borrowers_statement($disbursement_id, $closing_date, $mode, 1); $logs .= $return['logs'];
							$closing_late_fee = $return['late_fee'];
							$closing_contract_variation_fee = $return['contract_variation_fee'];
							$closing_late_interest = $return['late_interest'];
							$closing_permit_fee = $closing_late_fee + $closing_contract_variation_fee;
							//added on 16122015
							$ci = $return['compound_interest'];

							$interest_growth = get_interest_growth($disbursement_id, $closing_date, $opening_date); $logs .= $interest_growth['logs'];
							$interest_growth = $interest_growth['interest_growth'];

							#---------------------------------------
							#Opening data
							#---------------------------------------
							$sql = 
							"SELECT 
								IFNULL(SUM(principal), 0) as paid_principal, 
								IFNULL(SUM(r.interest - IF(r.compound_interest > 0 AND r.compound_interest <= r.interest, r.compound_interest, 0)), 0) as paid_interest, 
								IFNULL(SUM(amount), 0) as paid_amount 
							FROM repayments r
							WHERE 
								DATE < '$opening_date' AND deleted = 0 AND 
								disbursement_id = '$disbursement_id' AND book_id != (SELECT id FROM books WHERE name = 'Bad Debt Book')";
							//die($sql);
							$result3 = $this->db->query($sql) or die($sql);
							if(mysqli_num_rows($result3) > 0)
							{
								while($r = mysqli_fetch_assoc($result3))
								{
									$paid_principal = $r['paid_principal'];
									$paid_interest = $r['paid_interest'];
									$past_paid_amount = $r['paid_amount'];

									$opening_principal = $total_principal_due - $r['paid_principal'];

									#---------------------------------------
									#Getting LF/LI/etc for the timespan
									#---------------------------------------
									$return = calculate_due_borrowers_statement($disbursement_id, date("Y-m-d", strtotime($opening_date)-86400, 1), $mode); // $logs .= $return['logs'];
									$opening_late_fee = $return['late_fee'];
									$opening_contract_variation_fee = $return['contract_variation_fee'];
									$opening_late_interest = $return['late_interest'];
									$opening_permit_fee = $opening_late_fee + $opening_contract_variation_fee;

									$late_fee = $closing_late_fee - $opening_late_fee;
									$contract_variation_fee = $closing_contract_variation_fee - $opening_contract_variation_fee;
									$late_interest = $closing_late_interest - $opening_late_interest;
									
									$prev_closing_ig = get_interest_growth($disbursement_id, date("Y-m-d", strtotime($opening_date)-86400));
									$prev_closing_ig = round($prev_closing_ig['interest_growth'], 2);
									
									$opening_ig = get_interest_growth($disbursement_id, $opening_date);
									
									$opening_interest = $total_interest_due_on_opening - $r['paid_interest'] +  $prev_closing_ig;
									$logs .= "Total interest on opening date as per installements: $total_interest_due_on_opening<br />";
									$logs .= "Interest paid till opening date: {$r['paid_interest']}<br />";
									$logs .= "Opening Interest: $total_interest_due_on_opening - {$r['paid_interest']} = $opening_interest<br /><br />";
								}
							}

							if($bdrGoodwillFound==1){
								$closing_interest =0;
								$closing_late_interest =0;
								$closing_permit_fee=0;
								$closing_principal=0;
								$closing_interest=0;
							}else {
								if($late_fee > 0) 
									$entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => 'Late Fee', 'amount' => $late_fee);
								else 
									$entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => 'Late Fee', 'amount' => 0);
								if($late_interest > 0) 
									$entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => "Late Interest", 'amount' => $late_interest);
								else 
									$entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => "Late Interest", 'amount' => 0);
								if($interest_growth) $entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => "Overdue Interest", 'amount' => $interest_growth);
								//added on 17122015
								if($ci > 0) 
									$entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => "Compound Interest", 'amount' => $ci);
								else 
									$entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => "Compound Interest", 'amount' => 0);

								#---------------------------------------
								#Closing data
								#---------------------------------------
								$closing_principal = round($opening_principal - $totals['principal_paid'], 2);
								
								#old closing_interest calculation having an issue to sometimes return a "-0".
								$closing_interest = round($total_interest_due_on_opening + $opening_ig['interest_growth'] - $paid_interest - ($totals['interest_paid']-$totals['compound_interest_paid']) + $installment_totals['interest'] + $interest_growth + $ci, 2); 
							
							}

							//09032016 - Negative closing interest/LI appearing in case of loans with pre payment of interest.
							//(2016-12-29)Ryan: change the condition from '<' to '<=' so negative zero will have the negative removed. Only Closing I was affected, closing LI and PF were added as precaution.
							if($closing_interest <= 0)
								$closing_interest = 0;
							if($closing_late_interest <= 0)
								$closing_late_interest = 0;
							if($closing_permit_fee <= 0)
								$closing_permit_fee = 0;
							
							$closing_total = $closing_principal + $closing_interest + $closing_late_interest + $closing_permit_fee;
							
							$logs .= "Total interest paid in time period: {$totals['interest_paid']}<br /><br />";
							$logs .= "Closing interest: ".round($opening_interest, 2)." - ".round($totals['interest_paid'], 2)." + ".round($installment_totals['interest'], 2)." = $closing_interest<br /><br />";

							if(get_option("show_branch_selection")){
								$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE id = '".$disbursement_id."'");
								$letter_head = letter_head_branch($branch_id);
							}
							else{
								$letter_head = letter_head();
							}

							$fee_details = get_fee_details($disbursement_id);

							//	$address = $dcd['b1']['address1'] ? $dcd['b1']['address1'] : $address;
							if($dcd['b1']['address1']) {
								$str = explode(' ', $dcd['b1']['address1']);
								$addr = '';
								for($i=0; $i<count($str); $i++) {
									if($i==1 || $i==4)
										$addr .= $str[$i].' <br>';
									else
										$addr .= $str[$i].' ';
								}
								$address = $addr;
							}
							$hand_phone = $dcd['b1']['hand_phone'] ? $dcd['b1']['hand_phone'] : $hand_phone;
							if($dumpmode == "excel")
							{
								$excel_data[] = array(
									'borrower' => $borrower, 
									'address' => $address, 
									'uid' => $uid, 
									'hand_phone' => $hand_phone,
									'email' => $email, 
									'account_number' => $account_number, 
									'date' => $date, 
									'date_raw' => $date_raw, 
									'amount' => $amount, 
									'rate_of_interest_monthly' => $rate_of_interest_monthly, 
									'rate_of_late_interest_monthly' => $rate_of_late_interest_monthly,
									'acceptance_fee_percent' => $acceptance_fee_percent, 
									'acceptance_fee' => $acceptance_fee, 
									'deposit_percent' => $deposit_percent, 
									'deposit' => $deposit,
									'late_fee_rate' => $fee_details['late_fee_rate'], 
									'bdrClosedFound' => $bdrClosedFound,
									'bdrGoodwillAmount' => $bdrGoodwillAmount,
									'firstPaymentDate' => $first_payment_date,
									'borrower_type_id' => $borrower_type_id,
									'application_id' => $application_id,
									'disbursement_id' => $disbursement_id,
									'loan_closed' => $loan_closed,																		
									'rate_of_interest' => $rate_of_interest, 
									'rate_of_interest_eir' => $rate_of_interest_eir, 
									'dispay_eir' => $dispay_eir, 
									'opening_date_print' => $opening_date_print, 
									'opening_principal' => $opening_principal, 
									'opening_interest' => $opening_interest, 
									'opening_late_interest' => $opening_late_interest, 
									'opening_permit_fee' => $opening_permit_fee, 
									'total_principal_due' => $total_principal_due,
									'entries' => $entries,
									'totals' => $totals, 
									'closing_date_print' => $closing_date_print, 
									'closing_principal' => $closing_principal, 
									'closing_interest' => $closing_interest, 
									'closing_late_interest' => $closing_late_interest, 
									'closing_permit_fee' => $closing_permit_fee, 
									'closing_total' => $closing_total, 
									'fee_details' => $fee_details, 
								);
							}
							$opening_interest=number_format($opening_interest,2);
							$opening_principal=number_format($opening_principal,2);
							$opening_late_interest=number_format($opening_late_interest,2);
							$opening_permit_fee=number_format($opening_permit_fee,2);

							//print '<pre>'; print_r($entries); exit;

							$total_principal_payable = 0;
							$total_interest_payable = 0;
							$total_late_interest_payable = 0;
							$total_late_fees_payable = 0;
							$total_interest_for_last_row=0;	
							$total_late_interest_for_last_row=0;	
							$total_late_fee_for_last_row=0;	
							if($entries || true)
							{
								$page .= "
									<table>
										<tr>
											<th>Details of Invoice No.: ".$lArray[$s]['account_number']."</th>
										</tr>
										<tr>
											<td width=\"50%\">
												<table>
													<tr>
														<td>Invoice Disbursed Date:</td>
														<th style='padding-left:15px;'>$date</th>
													</tr>
													<tr>
														<td>Invoice Amount:</td>
														<th style='padding-left:15px;'>$total_principal_due</th>
													</tr>
													<tr>
														<td>Invoice Amount Disbursed:</td>
														<th style='padding-left:15px;'>".number_format($amount - $acceptance_fee, 2, '.', '')."</th>
													</tr>
												</table>
											</td>
											<td>
												
											</td>
										</tr>
									</table>";
								$page .= "
									<table class=\"listing\" cellpadding=\"5\">
										<thead>
											<tr>
												<th class=\"bold\" colspan=\"8\" style=\"text-align: center;\">Invoice Number: ".$lArray[$s]['account_number']."</th>
											</tr>
											<tr>
												<th class=\"bold\" width=\"0\" rowspan=\"2\">Date</th>
												<th class=\"bold\" colspan=\"3\" style=\"text-align: center;\">Payable</th>
												<th class=\"bold\" colspan=\"4\" style=\"text-align: center;\">Paid</th>
											</tr>
											<tr>
												<th class=\"bold\" width=\"80\">Amount Payable towards Price</th>
												<th class=\"bold\" width=\"80\">Amount Payable towards Labour Gold Diff</th>
												<th class=\"bold\" width=\"80\">Amount Payable towards Admin Fees</th>
												<th class=\"bold\" width=\"80\">Total Amount Paid</th>
												<th class=\"bold\" width=\"100\">Amount paid towards Price</th>
												<th class=\"bold\" width=\"100\">Amount paid towards Labour Gold Diff</th>
												<th class=\"bold\" width=\"100\">Amount paid towards Admin Fees</th>
											</tr>
										</thead>";
									
									//print "<pre>";print_r($entries);die();
									//loop to get last ps date
									
									/////////////////////////////////////////////////////////
									/////////////////////////////////////////////////////////
									$one_row=0;
									if($one_row==1){
									$j=1;
									$previous_interest=0;
									$previous_compound_interest=0;
									$previous_late_interest=0;
									$last_ps_date='';
									$master_data=array();
									foreach($entries as $k=>$r3) {
										foreach($r3 as $r4) {
											if($k != 'Ymd') {
												$last_ps_date=$k;
												$master_data[$k]=array(
												'date'=>$r4['date'],'payable_principal'=>0,'payable_interest'=>0, 'payable_late_interest'=>0,'payable_late_fee'=>0,
												'paid_total'=>0,'paid_principal'=>0,'paid_interest'=>0, 'paid_late_interest'=>0,'paid_late_fee'=>0
												);
											}
										}
									}
									//print "<pre>";print_r($master_data);die();
									$loop_counter=0;
									$late_fee_already_carged_for_momth=array();
									
									foreach($entries as $k=>$r3) {
										foreach($r3 as $r4) {
											
											if($k != 'Ymd') {
												
												if((!$r4['amount_paid'])) {
													$total_principal_payable += $r4['principal'];
													$total_interest_payable += $r4['interest_rate'];
													$total_late_interest_payable += $r4['late_interest_rate'];

													$principal = $r4['principal'];
													$interest_rate = $r4['interest_rate'];
													$late_interest = $r4['late_interest'];
													$late_fee = $r4['late_fee'];
													
													$previous_late_fee=$previous_late_fee + $late_fee;
													$previous_interest=$previous_interest + $interest_rate;
													
													$total_interest_for_last_row=$total_interest_for_last_row + $interest_rate;
														if($k!=$last_ps_date){
															$master_data[$k]['payable_principal']=$master_data[$k]['payable_principal'] + number_format($principal,2);
															$master_data[$k]['payable_interest']=$master_data[$k]['payable_interest'] + number_format($interest_rate,2);
															$master_data[$k]['payable_late_interest']=$master_data[$k]['payable_late_interest'] + number_format($late_interest,2);
															$master_data[$k]['payable_late_fee']=$master_data[$k]['payable_late_fee'] + number_format($late_fee,2);
															
														}else{
															$master_data[$k]['payable_principal']=$master_data[$k]['payable_principal'] + number_format($principal,2);
															$master_data[$k]['payable_interest']=$master_data[$k]['payable_interest'] + number_format($interest_rate,2);
															
														
														}															
												}else {
													//DISPLAY DUES BEFORE REPAYMENT
													if($loop_counter!=0){
														$dues=calculate_due_till_date($r4['disbursement_id'], date('Y-m-d',strtotime($r4['date'])),'',1);
														
														$du=$dues;
														$dues['late_fee']=($dues['late_fee'] < 0)?0:$dues['late_fee'];
														if(!in_array(date('Ym',strtotime($r4['date'])),$late_fee_already_carged_for_momth)){
															$late_fee_already_carged_for_momth[]=date('Ym',strtotime($r4['date']));
															$total_late_fee_for_last_row=$total_late_fee_for_last_row + $dues['late_fee'];
														}
														
														
														
														$dues['late_interest']=$dues['late_interest_total'] - $previous_late_interest;
														$previous_late_interest=$previous_late_interest + $dues['late_interest'];
														
														$dues['late_fee']=$dues['late_fee_total'] - $previous_late_fee;
														$previous_late_fee=$previous_late_fee + $dues['late_fee'];
														
														
														$dues['interest']=($dues['interest_total'] + $dues['compound_interest_total'])  - $previous_interest;
														$previous_interest=$previous_interest + $dues['interest'];
														
														$dues['compound_interest']=$dues['compound_interest_total'] - $previous_compound_interest;//NOT CLEAR
														$previous_compound_interest=$previous_compound_interest + $dues['compound_interest'];
														
														
														$dues['principal']=($dues['principal'] < 0)?0:$dues['principal'];
														$dues['interest_rate']=($dues['interest'] < 0)?0:$dues['interest'];
														$dues['late_interest']=($dues['late_interest'] < 0)?0:$dues['late_interest'];
														$dues['compound_interest']=($dues['compound_interest'] < 0)?0:$dues['compound_interest'];
														
														
														
														
														$total_late_interest_for_last_row=$total_late_interest_for_last_row + $dues['late_interest'];	
														$total_interest_for_last_row=$total_interest_for_last_row + $dues['compound_interest'];
														
														//$master_data[$k]['payable_principal']=$master_data[$k]['payable_principal'] + number_format($principal,2);
														$master_data[$k]['payable_interest']=$master_data[$k]['payable_interest'] + number_format($dues['interest_rate'],2);
														$master_data[$k]['payable_late_interest']=$master_data[$k]['payable_late_interest'] + number_format($dues['late_interest'],2);
														$master_data[$k]['payable_late_fee']=$master_data[$k]['payable_late_fee'] + number_format($dues['late_fee'],2);
														
													
													}
												
												$master_data[$k]['payable_late_fee']=$master_data[$k]['payable_late_fee'] + number_format($r4['acceptance_fee'],2);
												$master_data[$k]['paid_total']=$master_data[$k]['paid_total'] + number_format($r4['amount_paid'],2);
												$master_data[$k]['paid_principal']=$master_data[$k]['paid_principal'] + number_format($r4['principal_paid'],2);
												$master_data[$k]['paid_interest']=$master_data[$k]['paid_interest'] + number_format($r4['interest_paid'],2);
												$master_data[$k]['paid_late_interest']=$master_data[$k]['paid_late_interest'] + number_format($r4['late_interest_paid'],2);
												$master_data[$k]['paid_late_fee']=$master_data[$k]['paid_late_fee'] + number_format($r4['permit_fee_paid'],2);
												
												}
											}
										}
										if($bdrClosedFound != 1) {
											$compoundInterest = $entries['Ymd'][2]['amount'];
											$lateInterest = $entries['Ymd'][1]['amount'];
											$lateFee = $entries['Ymd'][0]['amount'];
										}
										else {
											$compoundInterest = 0;
											$lateInterest = 0;
											$lateFee = 0;
										}
										$j++;
										$loop_counter++;
									}
										
										$o = $this->load->controller("repayment");

										$total_cost_imposed = $o->total_cost_imposed($application_id, $closing_date,1);
										$total_late_fee_for_last_row=$total_cost_imposed['late_fee'] - $previous_late_fee;
										$total_interest_for_last_row=($total_cost_imposed['interest_total'] + $total_cost_imposed['compound_interest_total'])  - $previous_interest;
										$total_late_interest_for_last_row=$total_cost_imposed['late_interest_total'] - $previous_late_interest;
										
										$total_cost_imposed_interest=$bottom_interest + $totals['interest_paid'];//not verified

										//if($total_interest_for_last_row==0 && $total_late_interest_for_last_row
										$last_row_key=date('Ymd',strtotime($entries['Ymd'][0]['date']));
										$master_data[$last_row_key]['date']=$entries['Ymd'][0]['date'];
										$master_data[$last_row_key]['payable_interest']=$master_data[$last_row_key]['payable_interest'] + number_format($total_interest_for_last_row,2);
										$master_data[$last_row_key]['payable_late_interest']=$master_data[$last_row_key]['payable_late_interest'] + number_format($total_late_interest_for_last_row,2);
										$master_data[$last_row_key]['payable_late_fee']=$master_data[$last_row_key]['payable_late_fee'] + number_format($total_late_fee_for_last_row,2);
								//print "<pre>";print_r($master_data);die();
								foreach($master_data as $key=>$value){
								$page .= "
												<tr nobr=\"true\">
													<td>".$value['date']."</td>
													<td>".number_format($value['payable_principal'],2)."</td>
													<td>".number_format($value['payable_interest'],2)."</td>
													<td>".number_format($value['payable_late_fee'],2)."</td>
													<td>".number_format($value['paid_total'],2)."</td>
													<td>".number_format($value['paid_principal'],2)."</td>
													<td>".number_format($value['paid_interest'],2)."</td>
													<td>".number_format($value['paid_late_fee'],2)."</td>
												</tr>";
								
								}	
								$page .= "</table>";
								$page .=	
										"<tr>
											<td colspan=\"8\"></td>
										</tr>";
									//number_format(($bottom_interest + $totals['interest_paid']),2)
									
								$page .= "
										<table class=\"listing\" cellpadding=\"5\">
											<thead>
											<tr>
												<td colspan=\"3\">
													Total Cost Imposed:<br>
													Rescheduled Admin Fee<br>
													Admin Fee
												</td>
												<td colspan=\"2\">
													<br>
													<strong>0.00</strong><br>
													<strong>".number_format($totals['acceptance_fee_paid'],2)."</strong><br>
													
												</td>
												<td colspan=\"2\" style='padding-top:30px;'>Total payment made towards Principal:</td>
												<th colspan=\"3\" style='padding-top:30px;'>".number_format($totals['principal_paid'],2)."</th>
											</tr>
											<tr>
												<td colspan=\"3\">Total Cost Paid:</td>
												<th colspan=\"2\">".number_format(($totals['amount_paid'] - $totals['principal_paid'] ),2)."</th>
												<td colspan=\"2\">Total Discount given:</td>
												<th colspan=\"3\">".number_format($bdrGoodwillAmount,2)."</th>
											</tr>";
											
											$o = $this->load->controller("repayment");
											$total_payable = $o->calculate_outstanding_bdr($application_id, $closing_date,1);
											$outstanding=$total_payable;
											//print $outstanding;die();
											
											//if($date_raw >= "2015-10-01" && !get_option("disable_arf_validations")) 
											if(!get_option("disable_arf_validations")) 
											{
												$total_payable_cap = $amount * 2; //cap = 200% of principal
												$amount_paid = ($totals['amount_paid']) ? $totals['amount_paid']: 0;

												
												if($loan_closed == 1 || $total_payable < 0){
													$total_payable = 0;
												}else{
													$grand_total_payable=$grand_total_payable +$total_payable ;
												}

												if($borrower_type_id!=2){
													
													$page .="
															<tr>
																<td colspan=\"3\">Total Outstanding Payable Amount for <br>Loan Number: <b>".$lArray[$s]['account_number']."</b></td>
																<th colspan=\"7\">".number_format($total_payable, 2)."</th>
															</tr>";
												}
											}
								
								
								$page .= "
										</thead>
									</table><br><hr />";
								$page .= "<br>";
								
										
						}else{	
									/////////////////////////////////////////////////////////
									/////////////////////////////////////////////////////////
									
									
									//print "<pre>";print_r($entries);die();
									
									
									
									
									
									
									$j=1;
									$previous_interest=0;
									$previous_compound_interest=0;
									$previous_late_interest=0;
									$last_ps_date='';
									foreach($entries as $k=>$r3) {
										foreach($r3 as $r4) {
											if($k != 'Ymd') {
												$last_ps_date=$k;
											}
										}
									}
									$loop_counter=0;
									$late_fee_already_carged_for_momth=array();
									foreach($entries as $k=>$r3) {
										foreach($r3 as $r4) {
											
											if($k != 'Ymd') {
												if((!$r4['amount_paid'])) {
													//print $r4['date'];
													//$dues=calculate_due_till_date($r4['disbursement_id'], date('Y-m-d',strtotime($r4['date'])),'',1);
													//additon on 26 Aug 2019 to handle advance repayment.
													//$r4['principal']=$dues['principal'];
													//$r4['interest_rate']=$dues['interest'];
													//$r4['late_fee']=$dues['late_fee'];
													//$r4['late_interest']=$dues['late_interest'];
													//$r4['late_interest_rate']=$dues['late_interest'];//NOT CLEAR BUT ADDED 26 AUG 2019
													
													
													//print "<pre>";print_r($dues);die();
													$total_principal_payable += $r4['principal'];
													$total_interest_payable += $r4['interest_rate'];
													$total_late_interest_payable += $r4['late_interest_rate'];

													$principal = $r4['principal'];
													$interest_rate = $r4['interest_rate'];
													$late_interest = $r4['late_interest'];
													$late_fee = $r4['late_fee'];
													
													$previous_late_fee=$previous_late_fee + $late_fee;
													$previous_interest=$previous_interest + $interest_rate;
													$previous_late_interest=$previous_late_interest + $late_interest;
													
													$total_interest_for_last_row=$total_interest_for_last_row + $interest_rate;
														if($k!=$last_ps_date){
															$page .= "
																<tr nobr=\"true\">
																	<td>{$r4['date']}</td>
																	<td>".number_format($principal,2)."</td>
																	<td>".number_format($interest_rate,2)."</td>
																	<td>".number_format($late_fee,2)."</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																</tr>";
														
														}else{
															$page .= "
																<tr nobr=\"true\">
																	<td>{$r4['date']}</td>
																	<td>".number_format($principal,2)."</td>
																	<td>".number_format($interest_rate,2)."</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																</tr>";
														
														}															
												}else {
													//DISPLAY DUES BEFORE REPAYMENT
													if($loop_counter!=0){
														$dues=calculate_due_till_date($r4['disbursement_id'], date('Y-m-d',strtotime($r4['date'])),'',1);
														//print "<pre>";print $r4['date']; print_r($dues);die();
														//if($loop_counter>3)
														//print "<pre>";print $r4['date']; print_r($dues);die();
														$du=$dues;
														$dues['late_fee']=($dues['late_fee'] < 0)?0:$dues['late_fee'];
														if(!in_array(date('Ym',strtotime($r4['date'])),$late_fee_already_carged_for_momth)){
															$late_fee_already_carged_for_momth[]=date('Ym',strtotime($r4['date']));
															$total_late_fee_for_last_row=$total_late_fee_for_last_row + $dues['late_fee'];
														}
														
														
														
														$dues['late_interest']=$dues['late_interest_total'] - $previous_late_interest;
														$previous_late_interest=$previous_late_interest + $dues['late_interest'];
														
														$dues['late_fee']=$dues['late_fee_total'] - $previous_late_fee;
														$previous_late_fee=$previous_late_fee + $dues['late_fee'];
														
														//print $previous_interest;
														//print "<pre>";print $r4['date']; print_r($dues);die();
														$dues['interest']=($dues['interest_total'] + $dues['compound_interest_total'])  - $previous_interest;
														$previous_interest=$previous_interest + $dues['interest'];
														
														$dues['compound_interest']=$dues['compound_interest_total'] - $previous_compound_interest;//NOT CLEAR
														$previous_compound_interest=$previous_compound_interest + $dues['compound_interest'];
														
														//print "<br>previous_interest=$previous_interest<br>";
														$dues['principal']=($dues['principal'] < 0)?0:$dues['principal'];
														$dues['interest_rate']=($dues['interest'] < 0)?0:$dues['interest'];
														//$du['late_interest']=($du['late_interest'] < 0)?0:$du['late_interest'];
														
														$dues['late_interest']=($dues['late_interest'] < 0)?0:$dues['late_interest'];
														
														$dues['compound_interest']=($dues['compound_interest'] < 0)?0:$dues['compound_interest'];
														
														
														
														
														$total_late_interest_for_last_row=$total_late_interest_for_last_row + $dues['late_interest'];	
														$total_interest_for_last_row=$total_interest_for_last_row + $dues['compound_interest'];
														
														
														if($dues['interest_rate']==0 && $dues['late_interest']==0 && $dues['late_fee']==0){
															//DO NOT PRINT IF ALL DUES IS ZERO
														}else{
														$page .= "
															<tr nobr=\"true\">
																<td>{$r4['date']}</td>
																<td>0.00</td>
																<td>".number_format($dues['interest_rate'],2)."</td>
																<td>".number_format($dues['late_fee'],2)."</td>
																<td>0.00</td>
																<td>0.00</td>
																<td>0.00</td>
																<td>0.00</td>
																<td>0.00</td>
															</tr>";
														}
													
													}

													$page .= "
														<tr nobr=\"true\">
															<td>{$r4['date']}</td>
															<td>0.00</td>
															<td>0.00</td>
															<td>".number_format($r4['acceptance_fee'],2)."</td>
															<td>".number_format($r4['amount_paid'],2)."</td>
															<td>".number_format($r4['principal_paid'],2)."</td>
															<td>".number_format($r4['interest_paid'],2)."</td>
															<td>".number_format($r4['permit_fee_paid'],2)."</td>
														</tr>";
												}
											}
										}
										if($bdrClosedFound != 1) {
											$compoundInterest = $entries['Ymd'][2]['amount'];
											$lateInterest = $entries['Ymd'][1]['amount'];
											$lateFee = $entries['Ymd'][0]['amount'];
										}
										else {
											$compoundInterest = 0;
											$lateInterest = 0;
											$lateFee = 0;
										}
										$j++;
										$loop_counter++;
									}
										
										$o = $this->load->controller("repayment");

										$total_cost_imposed = $o->total_cost_imposed($application_id, $closing_date,1);
										//print $previous_late_interest;
										//print "<pre>";print_r($total_cost_imposed);die();
										//print "<pre>";print_r($total_cost_imposed);
										//print "<br>******".$total_interest_for_last_row;
										//print "<br>******".$previous_interest;
										//die();
										//verified
										$total_late_fee_for_last_row=$total_cost_imposed['late_fee'] - $previous_late_fee;
										$total_interest_for_last_row=($total_cost_imposed['interest_total'] + $total_cost_imposed['compound_interest_total'])  - $previous_interest;
										$total_late_interest_for_last_row=$total_cost_imposed['late_interest_total'] - $previous_late_interest;
										
										$total_cost_imposed_interest=$bottom_interest + $totals['interest_paid'];
										
										
										
										
										
										//$total_late_fee_for_last_row=$total_cost_imposed['late_fee'] - $total_late_fee_for_last_row;
										
										
										if($bdrClosedFound != 1 && strtotime($entries['Ymd'][0]['date']) >= strtotime($first_payment_date) ) {

											
											if($total_interest_for_last_row==0 && $total_late_interest_for_last_row==0 && $total_late_fee_for_last_row==0){
											}else{
												/* if($loan_closed==0){
													$page .= "
															<tr nobr=\"true\">
																<td>".$entries['Ymd'][0]['date']."</td>
																<td>0.00</td>
																
																<td>".number_format($total_interest_for_last_row,2)."</td>
																<td>".number_format($total_late_interest_for_last_row,2)."</td>
																<td>".number_format($total_late_fee_for_last_row,2)."</td>
																<td>0.00</td>
																<td>0.00</td>
																<td>0.00</td>
															</tr>";	
												} */
											}
													
										}												
								$page .= "</table>";
								$page .=	
										"<tr>
											<td colspan=\"10\"></td>
										</tr>";
									//number_format(($bottom_interest + $totals['interest_paid']),2)
									
								$page .= "
										<table class=\"listing\" cellpadding=\"5\">
											<thead>
											<tr>
												<td colspan=\"3\">
													Total Cost Imposed:<br>
													Labour Gold Diff<br>
													Admin Fee
												</td>
												<td colspan=\"2\">
													<br>
													<strong>".number_format($totals['interest_paid'],2)."</strong><br>
													<strong>".number_format($totals['acceptance_fee_paid'],2)."</strong><br>
													
												</td>
												<td colspan=\"2\" style='padding-top:30px;'>Total payment made towards Price:</td>
												<th colspan=\"3\" style='padding-top:30px;'>".number_format($totals['principal_paid'],2)."</th>
											</tr>
											<tr>
												<td colspan=\"3\">Total Cost Paid:</td>
												<th colspan=\"2\">".number_format(($totals['amount_paid'] - $totals['principal_paid'] ),2)."</th>
												<td colspan=\"2\">Total Discount given:</td>
												<th colspan=\"3\">".number_format($bdrGoodwillAmount,2)."</th>
											</tr>";


								$o = $this->load->controller("repayment");

								$total_payable = $o->calculate_outstanding_bdr($application_id, $closing_date,1);
								$outstanding=$total_payable;
								//print $outstanding;die();

								$total_payable1 = ($installment_totals['amount'] - ($totals['amount_paid']-$totals['acceptance_fee_paid']) );
								
								//if($date_raw >= "2015-10-01" && !get_option("disable_arf_validations")) 
								if(!get_option("disable_arf_validations")) 
								{
									$total_payable_cap = $amount * 2; //cap = 200% of principal
									$amount_paid = ($totals['amount_paid']) ? $totals['amount_paid']: 0;

									
									if($loan_closed == 1 || $total_payable < 0){
										$total_payable = 0;
									}else{
										$grand_total_payable=$grand_total_payable +$total_payable ;
									}

									if($borrower_type_id!=2){
										
										$page .="
												<tr>
													<td colspan=\"3\">Total Outstanding Payable Amount for <br>Invoice Number: <b>".$lArray[$s]['account_number']."</b></td>
													<th colspan=\"7\">".number_format($total_payable1, 2)."</th>
												</tr>";
									}
								}
								$page .= "
										</thead>
									</table><br><hr />";
								$page .= "<br>";
							}
							}
							$grand_total_principal=$grand_total_principal + $closing_principal;
						}
						if($_GET['show_logs']) die($logs);
						
					}
					else
					{
						//$pages[] = "No loans found - $sql";
					}
				}
				$pages[] = $page;
				
			}
			if(count($pages) > 0){
				$grand_total_principal='$'.number_format($grand_total_principal,2);
				$grand_total_payable='$'.number_format($grand_total_payable,2);
				
				$html="	<hr><table>
							<tr>
								<td>Total Outstanding Amount: <b>$grand_total_principal</b></td>
								
							</tr>
						</table><hr>";
				$pages[count($pages)-1].=$html;
			}
			
		}
		if($dumpmode == "excel")
			return $excel_data;

		$pages = implode("<pagebreak />", $pages);
		if(!$pages) return false;
		//die($pages);
		#Generate HTML
		$html = "
		<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">
		<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"en\" >
		<head>
			<style>
				body {font-size: 9pt;}
		
				table {width: 100%; page-break-after: always; }
				table td, table th {vertical-align: top;text-align: left;}
		
				.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
				.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
				.listing th {width: 200px; text-align: left;font-weight: bold;}
				.listing td {}
				
				.letter_head{margin-bottom: 10px;}
		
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
			$pages
		</body>
		</html>
";
		//die($html);
		return $html;
	}	
	
	function borrower_statement_content_new_backup($id, $opening_date, $closing_date, $disbursement_id_filter = '', $dumpmode='html', $type)
	{
		/*
		$o = $this->load->controller("repayment");
		$dues=calculate_due_till_date(29, '2019-05-31','',1);
		//$dues = $o->total_cost_imposed(29, '2019-05-31',1);
		print "<pre>";print_r($dues);
		die();
		*/
		$mode = G('mode');
		//$dues=calculate_due_till_date(4332, '2019-01-10','',1);
		//print "<pre>";print_r($dues);die();
		$this->load->helper("letter_head");

		if(!empty($closing_date)){
			$closing_date = $this->db->mres($closing_date);
		}
		else {
			$closing_date = date("d-m-Y");
		}
		//print "*****$closing_date*********";die();
		#Get borrower and disbursements details
		$sql = "SELECT b.id, b.name, b.uid, b.hand_phone, b.address1, b.email, b.blk, b.level, b.unit, b.street, b.building, b.pincode, b.borrower_type_id FROM borrowers b WHERE b.id = '$id'";
		$result = $this->db->query($sql);
		$r = mysqli_fetch_assoc($result);
		$borrower_type_id = $r['borrower_type_id'];
		$borrower_id = $r['id'];
		$borrower = $r['name'];
		$uid = $r['uid'];
		$hand_phone = $r['hand_phone'];
		$address = $r['address1'];
		$email = $r['email'];
		if($address) {
			$str = explode(' ', $r['address1']);
			$addr = '';
			for($i=0; $i<count($str); $i++) {
				if($i==1 || $i==4)
					$addr .= $str[$i].' <br>';
				else
					$addr .= $str[$i].' ';
			}
			$address = $addr;
		}
		if($address == "")
		{
			if($r['blk']) $address_array[] = "Blk: {$r['blk']}";
			if($r['level']) $address_array[] = "Level: {$r['level']}";
			if($r['unit']) $address_array[] = "<br>Unit: {$r['unit']}";
			if($r['street']) $address_array[] = "Street: {$r['street']}";
			if($r['building']) $address_array[] = "<br>Building: {$r['building']}";
			if($r['pincode']) $address_array[] = "<br>Postal Code: {$r['pincode']}";
			$address = implode(", ", $address_array);
		}

		#Lender Data - for header
		$lender_name = get_option('lender_name');
		$lender_address = get_option('address1');
		$registration_number = get_option('registration_number');
		if(get_option('service_phone')) $lender_phone[] = get_option('service_phone');
		$lender_phone = implode(", ", $lender_phone);

		$timestamp = strtotime($closing_date);
		$statementDate = date('d-m-Y', $timestamp);

			$grand_total_principal=0;
			$grand_total_payable=0;
		
		if(get_option("show_branch_selection")){
			$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE id = '".$disbursement_id_filter."'");
			$lender_address = $this->db->get_first("SELECT address FROM branch WHERE id = '".$branch_id."'");
		}
		
		$page = "
				<table>
					<tr><td align=\"center\" style=\"font-size:16px;\"><strong>Statement of Accounts (as at $statementDate)</strong></td></tr>
				</table>
				<table style=\"padding-top: 20px;\">
					<tr>
						<td width=\"50%\">
							<table>
								<tr>
									<td>Business Name: </td><th style='padding-left:15px;'><strong>$lender_name</strong></span></th>
								</tr>
								<tr>
									<td>Business Address: </td><td style='padding-left:15px;'>$lender_address</span></td>
								</tr>
								<tr>
									<td>Business Telephone: </td><td style='padding-left:15px;'>$lender_phone</span></td>
								</tr>
							</table>
						</td>
						<td>
						</td>
					</tr>
				</table>
				<hr />
				<table>
					<tr>
						<th>Details of Customer</th>
					</tr>
					<tr>
						<td width=\"50%\">
							<table>
								<tr>
									<td>Name of Customer:</td>
									<th style='padding-left:15px;'>$borrower</th>
								</tr>
								<tr>
									<td>Address of Borrrower:</td>
									<th style='padding-left:15px;'>$address</th>
								</tr>
							</table>
						</td>
						<td>
							<table>
								<tr>
									<td>Customer's ID No.:</td>
									<th style='padding-left:15px;'>$uid</th>
								</tr>
								<tr>
									<td>Tel. No. of Customer</td>
									<th style='padding-left:15px;'>$hand_phone</th>
								</tr>
								<tr>
									<td>Email of Customer:</td>
									<th style='padding-left:15px;'>$email</th>
								</tr>
							</table>
						</td>
					</tr>
				</table>
				<hr />";

		$lArray = array();
		if(mysqli_num_rows($result) > 0) { 
			/* if($_GET['show_closed_loans'] == 1) {
				$condition = "";
			} else {
				$condition = " AND d.status!=1
						AND d.id NOT IN (SELECT disbursement_id FROM `repayments_bdr` WHERE status=1)";
			} */
			// getting active loans & bad debt active loans
			
			/* code added on 16-01-2019 */
			if($_GET['show_closed_loans'] == 1)
			{
				//$dstatus = "AND d.status = '1' AND (SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$closing_date'";
			}
			else
			{
				$dstatus = "AND ap.id NOT IN(select application_id from repayments_bdr WHERE (status=1 OR goodwill=1) AND deleted = 0)
				
				AND ((d.status = '0') OR 
				
				(SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$opening_date'
				OR
				(SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$opening_date' AND '$closing_date' ORDER BY date ASC LIMIT 1) >= '$opening_date' and (SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$opening_date' AND '$closing_date' ORDER BY date DESC LIMIT 1) <= '$closing_date'
				
				)";
				
			}
			/* code added on 16-01-2019 */
			
			
			if($disbursement_id_filter)
			{
				$dstatus = "AND d.id = '$disbursement_id_filter'";
			}
			$d_status = "";
			$bd_status = "";
			if($type == 'borrowers') {
				//commented by Prashant
				//$d_status = " AND d.status=0";
				
				$bd_status = " AND bd.status=0";
			}
			//ADDED DISBURSEMENT ID IN WHERE CONDITION AND REMOVED STATUS FILTER 
			$sql1 = "SELECT ap.id as ApplId, d.id, d.account_number, borrower_id 
						FROM applications ap 
						LEFT JOIN disbursements d ON d.application_id = ap.id 
						WHERE ap.borrower_id = '$id' AND ap.deleted=0 $d_status $dstatus";
			$sql1.=" UNION ";
			$sql1 .= "SELECT ap.id as ApplId, d.id, d.account_number, borrower_id 
						FROM applications ap 
						LEFT JOIN disbursements d ON d.application_id = ap.id 
						LEFT JOIN repayments_bdr bd ON bd.disbursement_id = d.id
						WHERE ap.borrower_id = '$id' AND ap.deleted=0 $bd_status AND bd.deleted=0 $dstatus";
			//die($sql1);
			$result1 = $this->db->query($sql1);
			while($l = mysqli_fetch_assoc($result1)) {
				$lArray[]=$l;
			}

			if(mysqli_num_rows($result1) > 0)
			{
				for($s=0;$s<count($lArray);$s++) {

					$sql = "
					SELECT d.date as opening_date, ap.borrower_id, d.status, 
					(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as last_repayment_date, 
					(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as last_ps_date 
					FROM disbursements d 
					LEFT JOIN applications ap ON d.application_id = ap.id 
					WHERE d.id = '".$lArray[$s]['id']."' AND ap.deleted = 0";
					$result = $this->db->query($sql) or die($sql);
					$r = mysqli_fetch_assoc($result);
			
					$opening_date = $r['opening_date'];
					$borrower_id = $r['borrower_id'];

					$loan_closed = 0;
					if($r['status'] == "1")
					{
						$last_repayment_date = $r['last_repayment_date'];
						$last_ps_date = $r['last_ps_date'];
						//logic 1: whichever date is larger = closing date as loan is closed. Hence Last activity = closing date
						//$closing_date = strtotime($last_repayment_date) > strtotime($last_ps_date) ? $last_repayment_date : $last_ps_date;
			
						//logic 2: loan is closed, so ignore any PS entries after last repayment.
						//$closing_date = $last_repayment_date;
						if(strtotime($last_repayment_date) > strtotime($closing_date)) {
							$closing_date = $closing_date;
						}
						else {
							$closing_date = $last_repayment_date;
							$loan_closed = 1;
						}
						
					}
					else
					{
						if(empty($closing_date)){
							$closing_date = date("Y-m-d");
						}
					}
					
					if(!empty($opening_date)){
						$opening_date = $this->db->mres($opening_date);
					}
					if(!empty($closing_date)){
						$closing_date = $this->db->mres($closing_date);
					}
					//print $opening_date.'<br>'.$closing_date;die();

					#Convert user date to DB date
					$opening_date = dbdate($opening_date);
					$closing_date = dbdate($closing_date);

					$opening_date_print = showdate($opening_date, get_option('date_display_format' , '%d-%b-%Y'));
					$closing_date_print = showdate($closing_date, get_option('date_display_format' , '%d-%b-%Y'));

					$opening_date_key = showdate($opening_date, "Ymd");
					$closing_date_key = showdate($closing_date, "Ymd");
					
					if($_GET['show_closed_loans'] == 1)
					{
						$dstatus = "AND d.status = '1' AND (SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$opening_date'";
					}
					else
					{
						//$dstatus = "AND (d.status = '0' OR (SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$closing_date')";
						$dstatus = "AND ap.id NOT IN(select application_id from repayments_bdr WHERE (status=1 OR goodwill=1) AND deleted = 0)
						
						AND ((d.status = '0') OR 
						
						(SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$closing_date'
						OR
						(SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$opening_date' AND '$closing_date' ORDER BY date ASC LIMIT 1) >= '$opening_date' and (SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$opening_date' AND '$closing_date' ORDER BY date DESC LIMIT 1) <= '$closing_date'
						
						)";
						
					}
					$disbursement_id_filter1 = $lArray[$s]['id'];
					/* if($disbursement_id_filter)
					{
						$dstatus = "AND d.id = '$disbursement_id_filter'";
					} */
					$dstatus = "AND d.id = '$disbursement_id_filter1'";
					
					$uri = load_class('Uri');
					$ac = $this->load->controller("application");
					if(session_get('username') != "root" && !is_admin() && $uri->get_class()!='cronjob') $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";

					#Get open loan details for the borrower
					$sql = "
					SELECT ap.id as application_id, d.id as disbursement_id, d.account_number, d.date, d.amount as amount, d.interest_rate, d.late_interest_rate, d.acceptance_fee, d.acceptance_fee_percent, tf.name as interest_frequency, d.eir, 
					(SELECT SUM(interest) as interest FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND deleted = 0) as interest, 
					(SELECT SUM(interest) as interest FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND date < '$opening_date' AND deleted = 0) as interest_due_on_opening, 
					IF(interest_calculation_method_id = '2', d.amount, (SELECT SUM(principal) FROM payment_schedule WHERE application_id = ap.id AND skip = '0' AND deleted = 0)) as principal
					
					FROM applications ap 
					LEFT JOIN disbursements d ON ap.id = d.application_id 
					LEFT JOIN time_frequencies tf ON tf.id = d.interest_frequency_id
					
					WHERE ap.borrower_id = '$borrower_id' $dstatus AND d.date <= '$closing_date' $ro_where AND ap.deleted = 0
					";
					//die($sql);
					$result = $this->db->query($sql);
					if(mysqli_num_rows($result) > 0)
					{
						while($r = mysqli_fetch_assoc($result))
						{

							$application_id = $r['application_id'];
							$disbursement_id = $r['disbursement_id'];

							//get historical address
							$dcd = get_disbursement_contact_details($r['disbursement_id']);

							$account_number = $r['account_number'];
							$date_raw = $r['date'];
							$date = showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y'));
							$opening_date_print = (strtotime($opening_date_print) > strtotime($r['date'])) ? showdate($opening_date, get_option('date_display_format' , '%d-%b-%Y')) : $date;
							$total_principal_due = $r['principal'];
							$total_interest_due = $r['interest'];
							$acceptance_fee = $r['acceptance_fee'];
							$acceptance_fee_percent = $r['acceptance_fee_percent'];
							$total_interest_due_on_opening = $r['interest_due_on_opening'];
							$logs .= "------------------------------------------------<br />Account Number: <a href='".site_url("/application/detailed_view/{$r['application_id']}")."'>$account_number</a><br />------------------------------------------------<br />";
							$amount = $r['amount'];
							$interest_rate = $r['interest_rate'];
							$late_interest_rate = $r['late_interest_rate'];
							$interest_frequency = $r['interest_frequency'];
							$rate_of_interest = $interest_rate."% ".$interest_frequency;
							if($interest_frequency == "monthly")
							{
								$rate_of_interest_monthly = $interest_rate."% ";
								$rate_of_late_interest_monthly = $late_interest_rate."% ";
							}
							else if($interest_frequency == "annually")
							{
								$rate_of_interest_monthly = round($interest_rate/12, 2)."% ";
								$rate_of_late_interest_monthly = round($late_interest_rate/12, 2)."% ";
							}
							if($r['eir'] > 0)
							{
								$rate_of_interest_eir = $r['eir']."%";
							}
							else
							{
								$rate_of_interest_eir = "";
							}
							
							#-----------------------------------------------
							#Get Installment details - from payment_schedule
							#-----------------------------------------------

							if($mode == "old")
							{
								$sql = "SELECT *, date_format(date, '%Y%m%d') as date_key FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND date BETWEEN '$opening_date' AND '$closing_date' AND deleted = 0";
							}
							else
							{
								//in case of a LF based verbal consolidation use the original PS of the loan
								if($this->db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND late_fee > 0 AND deleted = 0") > 0)
								{
									$installment_count = $this->db->get_first("SELECT installment_count FROM disbursements WHERE id = '$disbursement_id'");
									$ignore_inactive_ps = " AND 1 ";
									//$ignore_inactive_ps = " AND skip = '2' ";
									
								}
								//else use the active PS
								else
								{
									$installment_count = $this->db->get_first("SELECT COUNT(*) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");
									$ignore_inactive_ps = " AND skip != '2' ";
								}

								$sql = "SELECT *, date_format(date, '%Y%m%d') as date_key FROM (SELECT * FROM payment_schedule WHERE disbursement_id = '$disbursement_id' $ignore_inactive_ps AND deleted = 0 ORDER BY date ASC LIMIT $installment_count) as limited_ps WHERE date BETWEEN '$opening_date' AND '$closing_date'";
							}

							$entries = array();
							// AND (skip = '0' OR skip = '1')
							//echo $disbursement_id."<br />";
							//die($sql);
							$result1 = $this->db->query($sql);
							$installment_totals['amount'] = 0;
							$installment_totals['principal'] = 0;
							$installment_totals['interest'] = 0;
							if(mysqli_num_rows($result1) > 0)
							{
								while($r1 = mysqli_fetch_assoc($result1))
								{
									
									#Creating entries for the left hand side of the borrower statement showing the dues
									
									#Date of installment in displayable format
									$date1 = showdate($r1['date'], get_option('date_display_format' , '%d-%b-%Y'));
									
									if($r1['skip'] == "0")
										$type_append = "";
									else if($r1['skip'] == "1" && $mode == "old")
										$type_append = " - (Skipped)";
									else if($r1['skip'] == "2" && $mode == "old")
										$type_append = " - (Consolidated)";
									
									#Main due entries
									/* if($r1['principal'] > 0)
										$entries[$r1['date_key']][] = array('date' => $date1, 'type' => "Principal$type_append", 'amount' => $r1['principal']);
									if($r1['interest'] > 0)
										$entries[$r1['date_key']][] = array('date' => $date1, 'type' => "Interest$type_append", 'amount' => $r1['interest'], );
									if($r1['late_interest'] > 0)
										$entries[$r1['date_key']][] = array('date' => $date1, 'type' => "Late Interest$type_append", 'late_interest' => $r1['late_interest'], );									
									if($r1['late_fee'] > 0)
										$entries[$r1['date_key']][] = array('date' => $date1, 'type' => "Late Fee$type_append", 'amount' => $r1['late_fee']);
									if($r1['legal_fee'] > 0)
										$entries[$r1['date_key']][] = array('date' => $date1, 'type' => "Legal Fee$type_append", 'amount' => $r1['legal_fee']);
									if($r1['renewal_fee'] > 0)
										$entries[$r1['date_key']][] = array('date' => $date1, 'type' => "Renewal Fee$type_append", 'amount' => $r1['renewal_fee']);
									if($r1['contract_variation_fee'] > 0)
										$entries[$r1['date_key']][] = array('date' => $date1, 'type' => "Contract Variation Fee$type_append", 'amount' => $r1['contract_variation_fee']);
									if($r1['cheque_dishonour_fee'] > 0)
										$entries[$r1['date_key']][] = array('date' => $date1, 'type' => "Cheque Dishonour Fee$type_append", 'amount' => $r1['cheque_dishonour_fee']);
									if($r1['termination_fee'] > 0)
										$entries[$r1['date_key']][] = array('date' => $date1, 'type' => "Termination Fee$type_append", 'amount' => $r1['termination_fee']); */


									$entries[$r1['date_key']][] = array(
											'application_id' => $r1['application_id'], 
											'disbursement_id' => $r1['disbursement_id'], 
											'date' => $date1, 
											'principal' => $r1['principal'],
											'interest_rate' => $r1['interest'],
											'late_interest' => $r1['late_interest'],
											'late_fee' => $r1['late_fee']
										);	
									
									#Totals of principal and interest of the dues in the time span
									if($r1['skip'] == "0" || $mode != "old")
									{
										$installment_totals['amount'] += $r1['amount'];
										$installment_totals['principal'] += $r1['principal'];
										$installment_totals['interest'] += $r1['interest'];
									}
								}
							}
							$first_payment_date = $this->db->get_first("SELECT date FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0");

							#---------------------------------------
							#Get Repayment details - from repayments
							#---------------------------------------
							
							$totals = array();
							$sql = "SELECT `id`, `disbursement_id`, `application_id`, `account_number`, `date`, `voucher_number`, `payer_type_id`, `other_payer_name`, `other_payer_address`, `other_payer_uid`, `amount`, `PaymentMode`, `PayDetDate`, `transaction_number`, `PayDetBank`, `remarks`, `RegularPay`, `paid_principal`, `paid_interest`, `PrincipalAdj`, `InterestAdj`, `AmountAdj`, `permit_fee`, `acceptance_fee`, `renewal_fee`, `late_fee`, `contract_variation_fee`, `cheque_dishonoured_fee`, `termination_fee`, `legal_fee`, `principal`, `interest`, `compound_interest`, `interest_growth`, `LenderID`, `RegularPrincipal`, `RegularInterest`, `AmountPrincipal`, `late_interest`, `receipt_number`, `outstanding_principal`, `NoofLateDays`, `NoofLatePayment`, `cheque_dishonour`, `payment_type_id`, `book_id`, `CollectionFees`, `deleted`, `mlcb_paystt`, date_format(date, '%Y%m%d') as date_key, 'repayment' as entry_type, null as bdr_status FROM repayments WHERE disbursement_id = '$disbursement_id' AND date BETWEEN '$opening_date' AND '$closing_date' AND book_id != (SELECT id FROM books WHERE name = 'Bad Debt Book') AND deleted = 0";
							$sql.=" UNION ";
							$sql.="SELECT `id`, `disbursement_id`, `application_id`, `account_number`, `date`, `voucher_number`, `payer_type_id`, `other_payer_name`, `other_payer_address`, `other_payer_uid`, `amount`, `PaymentMode`, `PayDetDate`, `transaction_number`, `PayDetBank`, `remarks`, `RegularPay`, `paid_principal`, `paid_interest`, `PrincipalAdj`, `InterestAdj`, `AmountAdj`, `permit_fee`, `acceptance_fee`, `renewal_fee`, `late_fee`, `contract_variation_fee`, `cheque_dishonoured_fee`, `termination_fee`, `legal_fee`, `principal`, `interest`, `compound_interest`, `interest_growth`, `LenderID`, `RegularPrincipal`, `RegularInterest`, `AmountPrincipal`, `late_interest`, `receipt_number`, `outstanding_principal`, `NoofLateDays`, `NoofLatePayment`, `cheque_dishonour`, `payment_type_id`, `book_id`, `CollectionFees`, `deleted`, `mlcb_paystt`, date_format(date, '%Y%m%d') as date_key, 'repayment_bd' as entry_type, status as bdr_status FROM repayments_bdr WHERE disbursement_id = '$disbursement_id' AND date BETWEEN '$opening_date' AND '$closing_date'  AND deleted = 0";
							
							//die($sql);
							//added by prashant: to show loan as a close if goodwill bdr entered
								$goodwill_book_id = $this->db->get_first("SELECT id FROM books WHERE name = 'Goodwill Book'");
								$bdrGoodwillFound=0;
								$bdrGoodwillAmount=0;
								$bdrClosedFound=0;
								$repaymentArray=array();
							//
							
							$result2 = $this->db->query($sql);
							if(mysqli_num_rows($result2) > 0)
							{
								while($r2 = mysqli_fetch_assoc($result2))
								{
									//print "<pre>"; print_r($r2);
									$repaymentArray[]=$r2;
									#Date of repayment in displayable format
									$date2 = showdate($r2['date'], get_option('date_display_format' , '%d-%b-%Y'));
									
									#If the repayment has an acceptance fee(charged automatically without a payment schedule) then create a new due entry in the borrower statement to balance it
									/* if($r2['acceptance_fee'] && $r2['acceptance_fee'] != 0.00)
									{
										$entries[$r2['date_key']][] = array('date' => $date2, 'type' => 'Administrative Fee', 'amount' => $r2['acceptance_fee']);
									} */

									#Repayment entries - being stored in same array as the due entries. Different indices are used to display the data on the right side of the statement
									
									//$r2['permit_fee']=$r2['permit_fee'] + $r2['late_fee'];
									//$r2['permit_fee']=$r2['permit_fee'] + $r2['late_fee'];
									if($r2['entry_type']=='repayment_bd'){
										//$r2['permit_fee']=$r2['permit_fee'] + $r2['late_fee'];
									}
									else{
									}
									$new_entry = array(
										'application_id' => $r2['application_id'], 
										'disbursement_id' => $r2['disbursement_id'], 
										'date' => $date2, 
										'amount_paid' => $r2['amount'], 
										'principal_paid' => $r2['principal'], 
										//'interest' => $r2['interest'] + $r2['late_interest'],  
										'interest_paid' => $r2['interest'],  
										'late_interest_paid' => $r2['late_interest'],  
										'permit_fee_paid' => $r2['permit_fee'],
										'acceptance_fee' => $r2['acceptance_fee']
									);
									if($r2['compound_interest'] > 0 AND $r2['compound_interest'] <= $r2['interest'])
									{
										$new_entry['compound_interest'] = $r2['compound_interest'];
										//$new_entry['interest'] -= $new_entry['compound_interest'];
									}
									$entries[$r2['date_key']][] = $new_entry;

									#Totals of the repayment for the last row at the bottom
									$totals['amount_paid'] += $r2['amount'];
									$totals['principal_paid'] += $r2['principal'];
									//$totals['inclusive_interest_paid'] += $r2['interest'] + $r2['late_interest'];
									$totals['interest_paid'] += $r2['interest'];
									if($r2['compound_interest'] > 0 AND $r2['compound_interest'] <= $r2['interest'])
									{
										$totals['compound_interest_paid'] += $r2['compound_interest'];
										//$totals['interest_paid'] -= $r2['compound_interest'];
									}
									
									$totals['late_interest_paid'] += $r2['late_interest'];
									$totals['permit_fee_paid'] += $r2['permit_fee'];
									//late fee added in permit fee by prashant on 10-01-2018
									//same condition handled again on 22-02-2018 
									//late fee removed from permit fee due to issue with other client
								}
							}

							ksort($entries);

							foreach($repaymentArray as $r2)
							{
								//$bdrGoodwillFound
								//print $r2['entry_type'].'<br>';
								if($r2['entry_type']=='repayment_bd' && $r2['book_id']==$goodwill_book_id){
									$bdrGoodwillFound=1;
								}
								if($r2['entry_type']=='repayment_bd' && $r2['bdr_status']==1){
									$bdrClosedFound=1;
									$loan_closed = 1;
								}
								// amount declare for goodwill will be the amount shown in discount given column
								if($r2['book_id']==$goodwill_book_id) {
									$bdrGoodwillAmount=$r2['amount'];
								}
							}
							$loan_status = $this->db->get_first("SELECT status FROM disbursements WHERE id = '$disbursement_id'");
							if($loan_status=='1'){
								//$bdrClosedFound=1;
								$loan_closed = 1;
							}
							if($loan_status=='2'){
								//$bdrClosedFound=1;
								//$loan_closed = 1;
							}
							#---------------------------------------
							#Getting LF/LI/etc as on closing date
							#---------------------------------------
							$return = calculate_due_borrowers_statement($disbursement_id, $closing_date, $mode, 1); $logs .= $return['logs'];
							$closing_late_fee = $return['late_fee'];
							$closing_contract_variation_fee = $return['contract_variation_fee'];
							$closing_late_interest = $return['late_interest'];
							$closing_permit_fee = $closing_late_fee + $closing_contract_variation_fee;
							//added on 16122015
							$ci = $return['compound_interest'];

							$interest_growth = get_interest_growth($disbursement_id, $closing_date, $opening_date); $logs .= $interest_growth['logs'];
							$interest_growth = $interest_growth['interest_growth'];

							#---------------------------------------
							#Opening data
							#---------------------------------------
							$sql = 
							"SELECT 
								IFNULL(SUM(principal), 0) as paid_principal, 
								IFNULL(SUM(r.interest - IF(r.compound_interest > 0 AND r.compound_interest <= r.interest, r.compound_interest, 0)), 0) as paid_interest, 
								IFNULL(SUM(amount), 0) as paid_amount 
							FROM repayments r
							WHERE 
								DATE < '$opening_date' AND deleted = 0 AND 
								disbursement_id = '$disbursement_id' AND book_id != (SELECT id FROM books WHERE name = 'Bad Debt Book')";
							//die($sql);
							$result3 = $this->db->query($sql) or die($sql);
							if(mysqli_num_rows($result3) > 0)
							{
								while($r = mysqli_fetch_assoc($result3))
								{
									$paid_principal = $r['paid_principal'];
									$paid_interest = $r['paid_interest'];
									$past_paid_amount = $r['paid_amount'];

									$opening_principal = $total_principal_due - $r['paid_principal'];

									#---------------------------------------
									#Getting LF/LI/etc for the timespan
									#---------------------------------------
									$return = calculate_due_borrowers_statement($disbursement_id, date("Y-m-d", strtotime($opening_date)-86400, 1), $mode); // $logs .= $return['logs'];
									$opening_late_fee = $return['late_fee'];
									$opening_contract_variation_fee = $return['contract_variation_fee'];
									$opening_late_interest = $return['late_interest'];
									$opening_permit_fee = $opening_late_fee + $opening_contract_variation_fee;

									$late_fee = $closing_late_fee - $opening_late_fee;
									$contract_variation_fee = $closing_contract_variation_fee - $opening_contract_variation_fee;
									$late_interest = $closing_late_interest - $opening_late_interest;
									
									$prev_closing_ig = get_interest_growth($disbursement_id, date("Y-m-d", strtotime($opening_date)-86400));
									$prev_closing_ig = round($prev_closing_ig['interest_growth'], 2);
									
									$opening_ig = get_interest_growth($disbursement_id, $opening_date);
									
									$opening_interest = $total_interest_due_on_opening - $r['paid_interest'] +  $prev_closing_ig;
									$logs .= "Total interest on opening date as per installements: $total_interest_due_on_opening<br />";
									$logs .= "Interest paid till opening date: {$r['paid_interest']}<br />";
									$logs .= "Opening Interest: $total_interest_due_on_opening - {$r['paid_interest']} = $opening_interest<br /><br />";
								}
							}

							if($bdrGoodwillFound==1){
								$closing_interest =0;
								$closing_late_interest =0;
								$closing_permit_fee=0;
								$closing_principal=0;
								$closing_interest=0;
							} 
							else {
								if($late_fee > 0) 
									$entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => 'Late Fee', 'amount' => $late_fee);
								else 
									$entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => 'Late Fee', 'amount' => 0);
								if($late_interest > 0) 
									$entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => "Late Interest", 'amount' => $late_interest);
								else 
									$entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => "Late Interest", 'amount' => 0);
								if($interest_growth) $entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => "Overdue Interest", 'amount' => $interest_growth);
								//added on 17122015
								if($ci > 0) 
									$entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => "Compound Interest", 'amount' => $ci);
								else 
									$entries[$closing_date_key][] = array('date' => $closing_date_print, 'type' => "Compound Interest", 'amount' => 0);

								#---------------------------------------
								#Closing data
								#---------------------------------------
								$closing_principal = round($opening_principal - $totals['principal_paid'], 2);
								
								#old closing_interest calculation having an issue to sometimes return a "-0".
								$closing_interest = round($total_interest_due_on_opening + $opening_ig['interest_growth'] - $paid_interest - ($totals['interest_paid']-$totals['compound_interest_paid']) + $installment_totals['interest'] + $interest_growth + $ci, 2); 
							
							}

							//09032016 - Negative closing interest/LI appearing in case of loans with pre payment of interest.
							//(2016-12-29)Ryan: change the condition from '<' to '<=' so negative zero will have the negative removed. Only Closing I was affected, closing LI and PF were added as precaution.
							if($closing_interest <= 0)
								$closing_interest = 0;
							if($closing_late_interest <= 0)
								$closing_late_interest = 0;
							if($closing_permit_fee <= 0)
								$closing_permit_fee = 0;
							
							$closing_total = $closing_principal + $closing_interest + $closing_late_interest + $closing_permit_fee;
							
							$logs .= "Total interest paid in time period: {$totals['interest_paid']}<br /><br />";
							$logs .= "Closing interest: ".round($opening_interest, 2)." - ".round($totals['interest_paid'], 2)." + ".round($installment_totals['interest'], 2)." = $closing_interest<br /><br />";

							if(get_option("show_branch_selection")){
								$branch_id=$this->db->get_first("SELECT branch_id FROM disbursements WHERE id = '".$disbursement_id."'");
								$letter_head = letter_head_branch($branch_id);
							}
							else{
								$letter_head = letter_head();
							}

							$fee_details = get_fee_details($disbursement_id);

							//	$address = $dcd['b1']['address1'] ? $dcd['b1']['address1'] : $address;
							if($dcd['b1']['address1']) {
								$str = explode(' ', $dcd['b1']['address1']);
								$addr = '';
								for($i=0; $i<count($str); $i++) {
									if($i==1 || $i==4)
										$addr .= $str[$i].' <br>';
									else
										$addr .= $str[$i].' ';
								}
								$address = $addr;
							}
							$hand_phone = $dcd['b1']['hand_phone'] ? $dcd['b1']['hand_phone'] : $hand_phone;
							if($dumpmode == "excel")
							{
								$excel_data[] = array(
									'borrower' => $borrower, 
									'address' => $address, 
									'uid' => $uid, 
									'hand_phone' => $hand_phone,
									'email' => $email, 
									'account_number' => $account_number, 
									'date' => $date, 
									'date_raw' => $date_raw, 
									'amount' => $amount, 
									'rate_of_interest_monthly' => $rate_of_interest_monthly, 
									'rate_of_late_interest_monthly' => $rate_of_late_interest_monthly,
									'acceptance_fee_percent' => $acceptance_fee_percent, 
									'acceptance_fee' => $acceptance_fee, 
									'late_fee_rate' => $fee_details['late_fee_rate'], 
									'bdrClosedFound' => $bdrClosedFound,
									'bdrGoodwillAmount' => $bdrGoodwillAmount,
									'firstPaymentDate' => $first_payment_date,
									'borrower_type_id' => $borrower_type_id,
									'application_id' => $application_id,
									'disbursement_id' => $disbursement_id,
									'loan_closed' => $loan_closed,																		
									'rate_of_interest' => $rate_of_interest, 
									'rate_of_interest_eir' => $rate_of_interest_eir, 
									'dispay_eir' => $dispay_eir, 
									'opening_date_print' => $opening_date_print, 
									'opening_principal' => $opening_principal, 
									'opening_interest' => $opening_interest, 
									'opening_late_interest' => $opening_late_interest, 
									'opening_permit_fee' => $opening_permit_fee, 
									'entries' => $entries,
									'totals' => $totals, 
									'closing_date_print' => $closing_date_print, 
									'closing_principal' => $closing_principal, 
									'closing_interest' => $closing_interest, 
									'closing_late_interest' => $closing_late_interest, 
									'closing_permit_fee' => $closing_permit_fee, 
									'closing_total' => $closing_total, 
									'fee_details' => $fee_details, 
								);
							}
							$opening_interest=number_format($opening_interest,2);
							$opening_principal=number_format($opening_principal,2);
							$opening_late_interest=number_format($opening_late_interest,2);
							$opening_permit_fee=number_format($opening_permit_fee,2);

							//print '<pre>'; print_r($entries); exit;

							$total_principal_payable = 0;
							$total_interest_payable = 0;
							$total_late_interest_payable = 0;
							$total_late_fees_payable = 0;
							$total_interest_for_last_row=0;	
							$total_late_interest_for_last_row=0;	
							$total_late_fee_for_last_row=0;	
							if($entries || true)
							{
								$page .= "
									<table>
										<tr>
											<th>Details of Loan Account no.: ".$lArray[$s]['account_number']."</th>
										</tr>
										<tr>
											<td width=\"50%\">
												<table>
													<tr>
														<td>Loan Disbursed Date:</td>
														<th style='padding-left:15px;'>$date</th>
													</tr>
													<tr>
														<td>Loan Principal Amount:</td>
														<th style='padding-left:15px;'>$total_principal_due</th>
													</tr>
													<tr>
														<td>Loan Amount Disbursed:</td>
														<th style='padding-left:15px;'>".number_format($amount - $acceptance_fee, 2, '.', '')."</th>
													</tr>
													<tr>
														<td>Interest Rate (Monthly):</td>
														<th style='padding-left:15px;'>$rate_of_interest_monthly</th>
													</tr>
													<tr>
														<td>Late Interest Rate (Monthly):</td>
														<th style='padding-left:15px;'>$rate_of_late_interest_monthly</th>
													</tr>
												</table>
											</td>
											<td>
												<table>
													<tr>
														<td>Permitted Fees (under Rule 12)</td>
														<th style='padding-left:15px;'></th>
													</tr>
													<tr>
														<td>(i) Admin Fee (".number_format($acceptance_fee_percent, 2, '.', '')."%):</td>
														<th>$acceptance_fee</th>
													</tr>
													<tr>
														<td>(ii) Late Fee (Per Month):</td>
														<th>{$fee_details['late_fee_rate']}</th>
													</tr>
													<tr>
														<td>(iii) Other Fees (if any):</td>
														<th></th>
													</tr>
												</table>
											</td>
										</tr>
									</table>";
								$page .= "
									<table class=\"listing\" cellpadding=\"5\">
										<thead>
											<tr>
												<th class=\"bold\" colspan=\"10\" style=\"text-align: center;\">Loan Account Number: ".$lArray[$s]['account_number']."</th>
											</tr>
											<tr>
												<th class=\"bold\" width=\"0\" rowspan=\"2\">Date</th>
												<th class=\"bold\" colspan=\"4\" style=\"text-align: center;\">Payable</th>
												<th class=\"bold\" colspan=\"5\" style=\"text-align: center;\">Paid</th>
											</tr>
											<tr>
												<th class=\"bold\" width=\"80\">Amount Payable towards Price</th>
												<th class=\"bold\" width=\"80\">Amount Payable towards Labour Gold Diff</th>
												<th class=\"bold\" width=\"80\">Amount Payable towards Late Interest</th>
												<th class=\"bold\" width=\"80\">Amount Payable towards Permitted Fees (including Late Fees)</th>
												<th class=\"bold\" width=\"80\">Total Amount Paid</th>
												<th class=\"bold\" width=\"100\">Amount paid towards Price</th>
												<th class=\"bold\" width=\"100\">Amount paid towards Labour Gold Diff</th>
												<th class=\"bold\" width=\"100\">Amount paid towards late interest</th>
												<th class=\"bold\" width=\"100\">Amount paid towards permitted fees(including late fees)</th>
											</tr>
										</thead>";
									$j=1;
									//print "<pre>";print_r($entries);die();
									//loop to get last ps date
									$previous_interest=0;
									$previous_late_interest=0;
									$last_ps_date='';
									foreach($entries as $k=>$r3) {
										foreach($r3 as $r4) {
											if($k != 'Ymd') {
												$last_ps_date=$k;
											}
										}
									}
									$loop_counter=0;
									$late_fee_already_carged_for_momth=array();
									foreach($entries as $k=>$r3) {
										foreach($r3 as $r4) {
											//GET THE DUES BEFORE THIS REPAYMENT
											//$dues=calculate_due_till_date($r4['disbursement_id'], '2018-09-01');
											//print "<pre>";print_r($dues);die();
											/*
											$dues=calculate_due_till_date($r4['disbursement_id'], date('Y-m-d',strtotime($r4['date'])),'',1);
											$dues['principal']=($dues['principal'] < 0)?0:$dues['principal'];
											$dues['interest_rate']=($dues['interest'] < 0)?0:$dues['interest'];
											$dues['late_interest']=($dues['late_interest'] < 0)?0:$dues['late_interest'];
											$dues['late_fee']=($dues['late_fee'] < 0)?0:$dues['late_fee'];
											*/
											
											//print "<pre>";print_r($dues);die();
											
											if($k != 'Ymd') {
												if((!$r4['amount_paid'])) {
													$total_principal_payable += $r4['principal'];
													$total_interest_payable += $r4['interest_rate'];
													$total_late_interest_payable += $r4['late_interest_rate'];

													//if($dues['principal'] == 0)	{
														$principal = $r4['principal'];
														$interest_rate = $r4['interest_rate'];
														$late_interest = $r4['late_interest'];
														$late_fee = $r4['late_fee'];
													/*
													} else {
														
														$principal = $dues['principal'];
														$interest_rate = $dues['interest_rate'];
														$late_interest = $dues['late_interest'];
														$late_fee = $dues['late_fee'];
													}
													*/
													$total_interest_for_last_row=$total_interest_for_last_row + $interest_rate;
														//if(date('Y-m-d',strtotime($r4['date']))!=$closing_date){
														if($k!=$last_ps_date){
														//$total_late_interest_for_last_row=$total_late_interest_for_last_row + $late_interest;	
														//$total_late_fee_for_last_row=$total_late_fee_for_last_row + $late_fee;
															$page .= "
																<tr nobr=\"true\">
																	<td>{$r4['date']}</td>
																	<td>".number_format($principal,2)."</td>
																	<td>".number_format($interest_rate,2)."</td>
																	<td>".number_format($late_interest,2)."</td>
																	<td>".number_format($late_fee,2)."</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																</tr>";
														
														}else{
															$page .= "
																<tr nobr=\"true\">
																	<td>{$r4['date']}</td>
																	<td>".number_format($principal,2)."</td>
																	<td>".number_format($interest_rate,2)."</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																</tr>";
														
														}															
												}
												else {
													//DISPLAY DUES BEFORE REPAYMENT
													if($loop_counter!=0){
														if(1==1){
														//if(!in_array(date('Ym',strtotime($r4['date'])),$late_fee_already_carged_for_momth)){
															//print $r4['disbursement_id'];die();
															$dues=calculate_due_till_date($r4['disbursement_id'], date('Y-m-d',strtotime($r4['date'])),'',1);
															$du=$dues;
															$dues['late_fee']=($dues['late_fee'] < 0)?0:$dues['late_fee'];
															if(!in_array(date('Ym',strtotime($r4['date'])),$late_fee_already_carged_for_momth)){
																$late_fee_already_carged_for_momth[]=date('Ym',strtotime($r4['date']));
																$total_late_fee_for_last_row=$total_late_fee_for_last_row + $dues['late_fee'];
															}
															
															
															
															$dues['late_interest']=$dues['late_interest_total'] - $previous_late_interest;
															$previous_late_interest=$previous_late_interest + $dues['late_interest'];
															
															$dues['compound_interest']=$dues['compound_interest_total'] - $previous_interest;
															$previous_interest=$previous_interest + $dues['compound_interest'];
															//print "<br>previous_interest=$previous_interest<br>";
															$dues['principal']=($dues['principal'] < 0)?0:$dues['principal'];
															$dues['interest_rate']=($dues['interest'] < 0)?0:$dues['interest'];
															$du['late_interest']=($du['late_interest'] < 0)?0:$du['late_interest'];
															$dues['compound_interest']=($dues['compound_interest'] < 0)?0:$dues['compound_interest'];
															
															
															
															
															$total_late_interest_for_last_row=$total_late_interest_for_last_row + $dues['late_interest'];	
															
															
															
															$total_interest_for_last_row=$total_interest_for_last_row + $dues['compound_interest'];
															if($dues['compound_interest']==0 && $dues['late_interest']==0 && $dues['late_fee']==0){
															}else{
															$page .= "
																<tr nobr=\"true\">
																	<td>{$r4['date']}</td>
																	<td>0.00</td>
																	<td>".number_format($dues['interest_rate'],2)."</td>
																	<td>".number_format($du['late_interest'],2)."</td>
																	<td>".number_format($dues['late_fee'],2)."</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																</tr>";
															}
														}else{
															/*
															$page .= "
																<tr nobr=\"true\">
																	<td>{$r4['date']}</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																	<td>0.00</td>
																</tr>";
														*/
														}
													}

													$page .= "
														<tr nobr=\"true\">
															<td>{$r4['date']}</td>
															<td>0.00</td>
															<td>0.00</td>
															<td>0.00</td>
															<td>".number_format($r4['acceptance_fee'],2)."</td>
															<td>".number_format($r4['amount_paid'],2)."</td>
															<td>".number_format($r4['principal_paid'],2)."</td>
															<td>".number_format($r4['interest_paid'],2)."</td>
															<td>".number_format($r4['late_interest_paid'],2)."</td>
															<td>".number_format($r4['permit_fee_paid'],2)."</td>
														</tr>";
												}
											}
										}
										if($bdrClosedFound != 1) {
											$compoundInterest = $entries['Ymd'][2]['amount'];
											$lateInterest = $entries['Ymd'][1]['amount'];
											$lateFee = $entries['Ymd'][0]['amount'];
										}
										else {
											$compoundInterest = 0;
											$lateInterest = 0;
											$lateFee = 0;
										}
										$j++;
										$loop_counter++;
									}
										
										$o = $this->load->controller("repayment");

										$total_cost_imposed = $o->total_cost_imposed($application_id, $closing_date,1);
										//print "<pre>";print_r($total_cost_imposed);die();
										//print "<pre>";print_r($total_cost_imposed);
										//print "<br>******".$total_interest_for_last_row;
										//print "<br>******".$previous_interest;
										//die();
										$total_cost_imposed_interest=$bottom_interest + $totals['interest_paid'];
										
										$total_interest_for_last_row=$total_cost_imposed['interest'];// + $total_cost_imposed['compound_interest_total'] - $total_interest_for_last_row;
										$total_late_interest_for_last_row=$total_cost_imposed['late_interest'];// - $total_late_interest_for_last_row;
										
										//$total_late_fee_for_last_row=$total_cost_imposed['late_fee'] - $total_late_fee_for_last_row;
										$total_late_fee_for_last_row=$total_cost_imposed['late_fee'];
										
										if($bdrClosedFound != 1 && strtotime($entries['Ymd'][0]['date']) >= strtotime($first_payment_date) ) {

											/*
											$dues2=calculate_due_till_date($disbursement_id, date('Y-m-d',strtotime($entries['Ymd'][0]['date'])),'',1);
											$bottom_principal=($dues2['principal'] < 0)?0:$dues2['principal'];
											$bottom_interest=($dues2['interest'] < 0)?0:$dues2['interest'];
											$bottom_late_interest=($dues2['late_interest'] < 0)?0:$dues2['late_interest'];
											$bottom_late_fee=($dues2['late_fee'] < 0)?0:$dues2['late_fee'];
											*/
/*
											$page .= "
													<tr nobr=\"true\">
														<td>".$entries['Ymd'][0]['date']."</td>
														<td>".number_format($bottom_principal,2)."</td>
														<td>".number_format($bottom_interest,2)."</td>
														<td>".number_format($bottom_late_interest,2)."</td>
														<td>".number_format($bottom_late_fee,2)."</td>
														<td>0.00</td>
														<td>0.00</td>
														<td>0.00</td>
														<td>0.00</td>
														<td>0.00</td>
													</tr>";	
													*/
											if($total_interest_for_last_row==0 && $total_late_interest_for_last_row==0 && $total_late_fee_for_last_row==0){
											}else{
												if($loan_closed==0){
													$page .= "
															<tr nobr=\"true\">
																<td>".$entries['Ymd'][0]['date']."</td>
																<td>0.00</td>
																
																<td>".number_format($total_interest_for_last_row,2)."</td>
																<td>".number_format($total_late_interest_for_last_row,2)."</td>
																<td>".number_format($total_late_fee_for_last_row,2)."</td>
																<td>0.00</td>
																<td>0.00</td>
																<td>0.00</td>
																<td>0.00</td>
																<td>0.00</td>
															</tr>";	
												}	
											}
													
										}												
								$page .= "</table>";
								$page .=	
										"<tr>
											<td colspan=\"10\"></td>
										</tr>";
									//number_format(($bottom_interest + $totals['interest_paid']),2)
									
								$page .= "
										<table class=\"listing\" cellpadding=\"5\">
											<thead>
											<tr>
												<td colspan=\"3\">
													Total Cost Imposed:<br>
													(i) Interest<br>
													(ii) Late Interest<br>
													(iii) Permitted Fees<br>
												</td>
												<td colspan=\"2\">
													<br>
													<strong>".number_format(($total_cost_imposed['interest_growth'] + $total_cost_imposed['interest_total'] + $total_cost_imposed['compound_interest_total']),2)."</strong><br>
													<strong>".number_format($total_cost_imposed['late_interest'],2)."</strong><br>
													<strong>".number_format($total_cost_imposed['late_fee'] + $acceptance_fee,2)."</strong><br>
													
												</td>
												<td colspan=\"2\" style='padding-top:30px;'>Total payment made towards Principal:</td>
												<th colspan=\"3\" style='padding-top:30px;'>".number_format($totals['principal_paid'],2)."</th>
											</tr>
											<tr>
												<td colspan=\"3\">Total Cost Paid:</td>
												<th colspan=\"2\">".number_format(($totals['amount_paid'] - $totals['principal_paid'] ),2)."</th>
												<td colspan=\"2\">Total Discount given:</td>
												<th colspan=\"3\">".number_format($bdrGoodwillAmount,2)."</th>
											</tr>";


								$o = $this->load->controller("repayment");

								$total_payable = $o->calculate_outstanding_bdr($application_id, $closing_date,1);
								$outstanding=$total_payable;
								//print $outstanding;die();
								
								//if($date_raw >= "2015-10-01" && !get_option("disable_arf_validations")) 
								if(!get_option("disable_arf_validations")) 
								{
									$total_payable_cap = $amount * 2; //cap = 200% of principal
									$amount_paid = ($totals['amount_paid']) ? $totals['amount_paid']: 0;

									
									if($loan_closed == 1 || $total_payable < 0){
										$total_payable = 0;
									}else{
										$grand_total_payable=$grand_total_payable +$total_payable ;
									}

									if($borrower_type_id!=2){
										
										$page .="
												<tr>
													<td colspan=\"3\">Total Outstanding Payable Amount for <br>Loan Number: <b>".$lArray[$s]['account_number']."</b></td>
													<th colspan=\"7\">".number_format($total_payable, 2)."</th>
												</tr>";
									}
								}
								$page .= "
										</thead>
									</table><br><hr />";
								$page .= "<br>";
							}
							$grand_total_principal=$grand_total_principal + $closing_principal;
						}
						if($_GET['show_logs']) die($logs);
						
					}
					else
					{
						//$pages[] = "No loans found - $sql";
					}
				}
				$pages[] = $page;
				
			}
			if(count($pages) > 0){
				$grand_total_principal='$'.number_format($grand_total_principal,2);
				$grand_total_payable='$'.number_format($grand_total_payable,2);
				
				$html="	<hr><table>
							<tr>
								<td>Total Outstanding Principal Amount: <b>$grand_total_principal</b></td>
								<td>Total Outstanding Payable Amount:<b>$grand_total_payable</b></td>
							</tr>";
				if(get_option('enable_rebate')){
					$total_rebate=$this->db->get_first("SELECT sum(discount) FROM repayments WHERE account_number = '".$account_number."'");
					$total_rebate=number_format($total_rebate,2);
					$html.="
					<tr><td  colspan='2'><hr></td></tr>
					<tr>
								<td>Total Rebate Earned: <b>\$$total_rebate</b></td>
								<td>&nbsp;</td>
							</tr>";				
				}
				
				$html.="</table><hr>";
						
						
						
				$pages[count($pages)-1].=$html;
			}
			
		}
		if($dumpmode == "excel")
			return $excel_data;

		$pages = implode("<pagebreak />", $pages);
		if(!$pages) return false;
		//die($pages);
		#Generate HTML
		$html = "
		<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">
		<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"en\" >
		<head>
			<style>
				body {font-size: 9pt;}
		
				table {width: 100%; page-break-after: always; }
				table td, table th {vertical-align: top;text-align: left;}
		
				.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
				.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
				.listing th {width: 200px; text-align: left;font-weight: bold;}
				.listing td {}
				
				.letter_head{margin-bottom: 10px;}
		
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
			$pages
		</body>
		</html>
";
		//die($html);
		return $html;
	}	
	
	function mpdf($destination, $html, $mode ='I')
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		require_once(BASEPATH."/lib/MPDF53/mpdf.php");
		$mpdf=new mPDF(
			'c' , 
			'A4', 
			0,     // font size - default 0
			'',    // default font family
			8,    // margin_left
			8,    // margin right
			18,    // margin top
			8,    // margin bottom
			7,     // margin header
			7      // margin footer
		); 
		
		$mpdf->SetAuthor('Loan Application');
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
		$mpdf->setFooter('{PAGENO} of {nb}');
	
		$mpdf->WriteHTML($html);
	
		$mpdf->Output($destination , $mode);

		return $destination;
	}
	
	/**
		Prints PDF for all borrowers WITHOUT and WITH email and saves it in a zip file.
	*/
	function bulk_print($opening_date, $closing_date, $email_filter = "false", $goback = true, $progress = 0, $bdr_opening_date='')
	{
		$this->load->helper('archive');
		$this->load->helper('download');
		
		if($bdr_opening_date==''){
			$bdr_opening_date=$opening_date;
		}
		if($progress) 
		{
			ignore_user_abort(true);//allows this process script to keep going, even if the user cancels the loading in their browser
			$this->load->helper('progress_bar');
		}
		
		//$opening_date = ''; // hack to print reports for active loans without transaction in the specified time span
		
		if($email_filter == "true")
		{
			//$email_clause = "AND b.email != ''";
			$email_clause = "AND b.email like '%@%'";
			$file_append = "_with_email";
		}
		else
		{
			$email_clause = "AND b.email not like '%@%'";
			$file_append = "_without_email";
		}
		$show_all_bad_debt="";
		if(get_option('show_all_bad_debt_loan_in_soa')){
			$show_all_bad_debt=" (d.status = '2') OR ";
		}
		
		//$dstatus = "(d.status = '0' OR (SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) > '$closing_date')";
		//new code added by Prashant on 13-Jan-2018
		$dstatus = " 
		ap.id NOT IN(select application_id from repayments_bdr WHERE (status=1 OR goodwill=1) AND deleted = 0)	
		
		AND
		((d.status = '0') OR $show_all_bad_debt 
		
		(SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$closing_date'
		OR
		(SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$bdr_opening_date' AND '$closing_date' ORDER BY date ASC LIMIT 1) >= '$bdr_opening_date' and (SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$bdr_opening_date' AND '$closing_date' ORDER BY date DESC LIMIT 1) <= '$closing_date'
		
		)";
		
		$uri = load_class('Uri');
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin() && $uri->get_class()!='cronjob') $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		
		$sql = "SELECT v.*, b.id as bid, b.email as email, b.name as borrower, v.date as date 
		FROM vouchers v 
		LEFT JOIN borrowers b ON v.borrower_id = b.id 
		LEFT JOIN applications ap ON ap.borrower_id = b.id 
		LEFT JOIN disbursements d ON ap.id = d.application_id
		WHERE (d.date <= '$closing_date') $ro_where AND $dstatus $email_clause AND ap.deleted = 0 AND v.deleted = 0
		GROUP BY b.id 
		";
		//die($sql);

		$array = $this->db->rows_assoc($sql);
		$dir = HOMEPATH."/files/borrower_statements/bulk$file_append";
		if(!is_dir($dir))
		{
			if(!mkdir($dir, 0777))
			{
				$error = error_get_last();
				die("Could not create folder: $dir - {$error['message']}");
			}
			chmod($dir, 0777);
		}
		$src = array();
		
		/* check if we got borrower records to be processed */
		if(!count($array)) 
		{
			$progress = false;
		}
		/* initialize our progressbar */
		if($progress) 
		{
			$prog = new ProgressBar();
			$prog->progress("pb-start");
			$prog_count = 0;
			$prog_total = count($array) + 1; //add 1 for compressing the pdf files
		}
		
		foreach($array as $a)
		{
			$borrower_name = urlencode(str_replace(" ", "_", strtolower($a['borrower'])));
			$bid=$a['bid'];
			$borrower_name=$bid.'_'.$borrower_name;
			//delete the soa pdf if its older thank 30 days
			if (file_exists("$dir/$borrower_name.pdf")) {
				if(time() - filectime("$dir/$borrower_name.pdf") > 30 * 24 * 60 * 60){
					unlink("$dir/$borrower_name.pdf");	
				}
			}
			
			if(!is_file("$dir/$borrower_name.pdf")){
			//$html = $this->borrower_statement_content_new($a['bid'], $opening_date, $closing_date);
			$html = $this->borrower_statement_content_new($a['bid'], $bdr_opening_date, $closing_date);
			$destination = "$dir/$borrower_name.pdf";
			$src[] = $destination;
			$this->mpdf($destination, $html, "F");
			}else{
				$destination = "$dir/$borrower_name.pdf";
				$src[] = $destination;
			}
			/* Show or generate the progressbar */
			if($progress) $prog->progress("", $prog_count, $prog_total);
			$prog_count++;
			
		}
		
		
		//added by Ryan: added HOMEPATH as a fix to issue: not successfully creating zip files when bulk_print is processed by cronjob
		$path = "files/borrower_statements/bulk_statements$file_append.zip";
		$zip = HOMEPATH . "/$path";
		
		unlink($zip);
		zip_compress($src, $zip);
		if($progress) 
		{
			/* set the progressbar to 100% */
			$prog->progress("pb-end");
		}

		set_option("last_soa{$file_append}_url", $path); //last_soa_without_email_datetime OR last_soa_with_email_datetime
		set_option("last_soa{$file_append}_datetime", date("Y-m-d H:i:s")); 

		//force_download("borrower_statements.zip", $zip);
		$link = BASEURL . $path;
		flash_message("<a href=\"$link\">Download Bulk Statements (". trim(make_title( $file_append )) .")</a>");
		
		if($goback) goback();
	}

	function auto_generate($opening_date, $closing_date)
	{
		if($opening_date && $closing_date)
		{
			$on = date("Y-m-d");
		}
		else
		{
			$on = get_option("generate_soa_on");
			$opening_date = get_option("generate_soa_opening_date");
			$closing_date = get_option("generate_soa_closing_date");
		}

		if($on == date("Y-m-d"))
		{
			$without_emails = $this->bulk_print($opening_date, $closing_date, false, false);
			$with_emails = $this->bulk_print($opening_date, $closing_date, true, false);
		}
	}
	
	/*
	date: 2015-12-29
	author: Ryan
	use: run this function at after office hours. Only accepts hours 10pm and 11pm
	note: this code is called and run thru cronjob
	*/
	function auto_generate_biannual($mysql_datetime='')
	{
		// check the current server date if it is within 1 to 21 of Jan or 1 to 21 of Jul
		// and check the hour if it is in between 10pm to 11pm
		
		$datetime = date('Y-m-d H:i:s');
		if($mysql_datetime) 
		{
			//validate datetime format first
			$dt = DateTime::createFromFormat('Y-m-d H:i:s', $mysql_datetime);
			if($dt && $dt->format('Y-m-d H:i:s') == $mysql_datetime)
				$datetime = $mysql_datetime;
		}
		
		$hour = date('H', strtotime($datetime));
		$day = date('d', strtotime($datetime));
		$month = date('m', strtotime($datetime));
		
		if(!in_array($month, array('01','07')))
		{
			log_message('debug', __METHOD__ . " --> MONTH($month) is not valid.");
			$has_error = true;
		}
		if($day>'21')
		{
			log_message('debug', __METHOD__ . " --> DAY($day) is not valid.");
			$has_error = true;
		}
		if($hour<'22')
		{
			log_message('debug', __METHOD__ . " --> HOUR($hour) is not valid.");
			$has_error = true;
		}
		if($has_error)
		{
			//do not continue
			return false;
		}
		
		log_message('debug', __METHOD__ . " --> Preparing borrower statements.");
		//set opening and closing date
		if($month=='01') 
		{
			$bdr_opening_date = date('Y-07-01', strtotime("$datetime -1 year"));
			$opening_date = date('Y-12-31', strtotime("$datetime -1 year"));
			$closing_date = date('Y-12-31', strtotime("$datetime -1 year"));
		}
		else 
		{
			$bdr_opening_date = date('Y-01-01', strtotime($datetime));
			$opening_date = date('Y-06-30', strtotime($datetime));
			$closing_date = date('Y-06-30', strtotime($datetime));
		}

		//process borrower statements
		$without_emails = $this->bulk_print($opening_date, $closing_date, false, false, 0, $bdr_opening_date);
		$with_emails = $this->bulk_print($opening_date, $closing_date, true, false, 0, $bdr_opening_date);
		log_message('debug', __METHOD__ . " --> Finished processing borrower statements.");
		set_option('done_fix_last_soa_download_link', '0');
	}
	
	function bulk_email_borrower_statement($limit=0)
	{
		load_helper("function");
		$mail = new VerifyEmail();
		$mail->setStreamTimeoutWait(20);
		$mail->Debug= false; 
		$mail->setEmailFrom('test@example.com');
		
		$mail->Debugoutput= 'html';
		//log_message('debug', __METHOD__ . " --> bulk_email_borrower_statement called.");
		if(!get_option('enable_bulk_email_soa_cronjob'))
		{
			echo __METHOD__ . " not allowed. Setting 'Enable Bulk Email Soa Cronjob' is disabled.";
			return false;
		}
		
		log_message('debug', __METHOD__ . " --> Preparing bulk email.");
		
		//SET MAX RETRY ATTEMPT LIMIT
		$attempt_limit=29; //29 MEANS 30 RETRY

		$sql = "SELECT * FROM soa_bulk_mail WHERE attempts <= '$attempt_limit' and status!='1' and borrower_id > 0 ORDER BY sent_at,status,id;";
		$rows = $this->db->rows_assoc($sql);
		if(!is_array($rows) || !count($rows)) return false;
		
		$this->stop_bulk_email_sending = false;
		$count = $success = $failed = 0;
		foreach($rows as $r)
		{

			//limit the number of soa to send; upto 5 soa's only per 30mins
			//30mins = this function is called thru cron every 30mins
			// if($count >= 5) break;
			if($limit > 0 && $count >= $limit) break;
				

			//UPDATE ATTEMPT LIMIT
			$attempts=$r['attempts'] + 1;	
			$this->db->update_record("soa_bulk_mail", array('attempts'=>$attempts), "id='{$r['id']}'");


			$this->current_soa_bm_id = $r['id'];
			$email = $this->db->get_first("SELECT email FROM borrowers WHERE id = '{$r['borrower_id']}'");	
		
			if(!valid_email($email)){
				$this->email_sending_status='2';
				$this->update_soa_bulk_mail(array('sent_at'=>date('Y-m-d H:i:s'), 'log'=>'error: '."$email: Invalid email format", 'status'=>'2'));
				
			}else{
				if($mail->check($email)){ 
					$this->email_borrower_statement($r['borrower_id'], $r['opening_date'], $r['closing_date'], '0');
				}else{ 
					//echo 'Email &lt;'.$email.'&gt; is not valid and not exist!<br>'; 
					$this->email_sending_status='2';
					$this->update_soa_bulk_mail(array('sent_at'=>date('Y-m-d H:i:s'), 'log'=>'error: '."$email: Email id does not exist", 'status'=>'2'));
				} 
			
			}				
						
			
			
			
			
			if(isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST']) 
				echo '<pre>', " --> soa id = {$this->current_soa_bm_id} status={$this->email_sending_status}", '</pre>';
			
			if($this->email_sending_status=='1') $success++; 
			if($this->email_sending_status=='2') $failed++; 
			
			if($this->stop_bulk_email_sending===true) break;
			
			$count++;
		}
		
		if(isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST']) 
		{
			$address_w = ($success && $success>1)? 'addresses': 'address';
			if($success) echo "Successfully sent to $success email $address_w.<br>";
			
			$address_w = ($failed && $failed>1)? 'addresses': 'address';
			if($failed) echo "Failed to send to $failed email $address_w.<br>";
		}
		log_message('debug', __METHOD__ . " --> End bulk email.");
	}
	
	//USE THIS FUNCTION TO SEND EMAIL DIRECTLY AFTER ADDING IN QUEUE 
	//IF MAILGUN SMTP SERVER USED.
	function email_borrower_statement_directly($id=0)
	{
		
		//log_message('debug', __METHOD__ . " --> bulk_email_borrower_statement called.");
		if(!get_option('enable_bulk_email_soa_cronjob'))
		{
			//echo __METHOD__ . " not allowed. Setting 'Enable Bulk Email Soa Cronjob' is disabled.";
			//return false;
		}
		
		log_message('debug', __METHOD__ . " --> Preparing bulk email.");
		$sql = "SELECT * FROM soa_bulk_mail WHERE status!='1' and id=$id";
		$rows = $this->db->rows_assoc($sql);
		if(!is_array($rows) || !count($rows)) return false;
		
		$this->stop_bulk_email_sending = false;
		$count = $success = $failed = 0;
		foreach($rows as $r)
		{
			
				
			$this->current_soa_bm_id = $r['id'];

			$this->email_borrower_statement($r['borrower_id'], $r['opening_date'], $r['closing_date'], '0');
			
			//if(isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST']) 
			//	echo '<pre>', " --> soa id = {$this->current_soa_bm_id} status={$this->email_sending_status}", '</pre>';
			
			if($this->email_sending_status=='1') $success++; 
			if($this->email_sending_status=='2') $failed++; 
			
			if($this->stop_bulk_email_sending===true) break;
			
			$count++;
		}
		
		if(isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST']) 
		{
			$address_w = ($success && $success>1)? 'addresses': 'address';
			//if($success) echo "Successfully sent to $success email $address_w.<br>";
			
			$address_w = ($failed && $failed>1)? 'addresses': 'address';
			//if($failed) echo "Failed to send to $failed email $address_w.<br>";
		}
		log_message('debug', __METHOD__ . " --> End bulk email.");
	}
	
	function update_soa_bulk_mail($data=array(), $condition='')
	{
		if(!is_array($data) || !count($data)) return false;
		if(!$condition) 
		{
			if($this->current_soa_bm_id) $condition = "id='{$this->current_soa_bm_id}'";
			else return false;
		}
			
		$this->db->update_record("soa_bulk_mail", $data, $condition);
	}

	function send_email($profile_id, $subject, $message, $recipient, $attachments)
	{
		//fetch the profile details
		$result = $this->db->query("SELECT ep.* , ss.host , ss.port , ss.encryption , ss.require_auth , ss.name as smtp_name FROM vt_email_profiles ep LEFT JOIN vt_smtp_servers ss ON ep.smtp_server_id = ss.id WHERE ep.id = '$profile_id'");
		
		if( !$result )
		{
			flash_message('error' , 'Database query error: ' . $this->db->error_message());
			flash_message('info' , 'Query was: ' . $this->db->error_query());
			
			$this->log_db_error();
		}
		
		$r = mysqli_fetch_assoc($result);
		
		$this->load->helper('email2');
		
		// $lender_name = get_option('lender_name');
		// $lender_email = get_option('email');
		
		$options = array(
			'subject' => $subject ,
			'message' => $message ,
			
			'recipient' => $recipient ,
			
			'smtp_name' => $r['smtp_name'] , 
			
			// 'from_name' => $lender_name ,
			// 'email_from' => $lender_email ,
			'from_name' => $r['replyto_name'] , 
			'email_from' => $r['replyto_address'] ,
			
			/* optional. if not initialized, 
			   from_name and email_from will be used as replyto_name and replyto_address */
			// 'replyto_name' => $r['replyto_name'] , 
			// 'replyto_address' => $r['replyto_address'] ,
			
			'smtp_details' => array(
				'require_auth' => $r['require_auth'] , 
				'encryption' => $r['encryption'] ,
				'host' => $r['host'] ,
				'port' => $r['port'] ,
				'username' => $r['username'] ,
				'password' => $r['password'] ,
			) ,
			
			'attachments' => $attachments
		);
		// echo '<pre>', print_r($options, true), '</pre>'; die;
		
		return Email2::send($options);
	}
}
//adding blank line to change the modified time.
//End