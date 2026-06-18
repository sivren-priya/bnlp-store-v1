<?php
/**
	date: 2015-12-15
	Author : Ryan
	use: 
		update giro details in existing disbursements
*/
class giro extends form
{
	function __construct()
	{
		parent::form('disbursements');
		
		define('AJAX', false);
		$this->set_config('disable_add' , 1);
		
		$view_fields = array( 
			'account_number', 
			'dda_number', 
			'giro_approval_date', // 'dda_date', 
			'giro_account_number', // 'account_number', 
			'giro_approval_time' => array('class' => 'auto', 'type'=>'time'),
			
			/* all giro related fields in disbursements */
			// 'borrower_bank_account_number', 
			// 'giro_bank', 
			// 'giro_bank_id', 
			// 'giro_branch', 
			
			/*all giro fields in giro file*/
			// 'customer bank account number'
			// 'customer card name'
			// 'dda reference number'
			// 'dda date'
			// 'customer loan account number of approval dda'
			// 'timing of approval'
		);
		$this->set_view_fields($view_fields);

		$view_fields_a = array(
			// 'remarks_text', 
			// 'surety', 
		);
		$this->set_view_fields_a($view_fields_a);
		
		$this->view_code = array(
			'select' => array(
				'd.*', 
				'dda_number' => 'd.dda_number', 
				'borrower' => 'b.name', 
				'giro_approval_date' => 'd.giro_approval_date',
				'giro_account_number' => 'd.giro_account_number',
				'giro_approval_time' => 'd.giro_approval_time',
			), 
				
			'from' => "disbursements d ", 
			'master' => 'd', 
			'join' => array(
				'applications a ON a.id = d.application_id', 
				'borrowers b ON b.id = a.borrower_id', 
			), 
			'where' => array("a.deleted = 0"), 
		);
		
		$input_fields = array(
			array(
				array(
					'giro_approval_date' => array('type' => 'date', 'label' => 'DDA Date'),
					'giro_account_number', 
					'giro_approval_time' => array('type'=>'time'), 
					'account_number', 
					'dda_number' => array('label'=>'DDA Ref. Number'), 
				), 
			), 
		); 
		$this->set_input_fields($input_fields);
		
		$this->toolbar_buttons['report'] = array('label' => 'Upload Giro File' , 'link' => 'giro/upload_file');
		
		if(session_get('username') != "superadmin" && session_get('username')) $this->enable_ro('vt_user_id');
		
	}
	
	function index() 
	{
		$this->upload_file();
	}
	
	function upload_file_new()
	{
		if($_POST['submit'] == "Upload")
		{
			//Get giro file and save it.
			$file = new FileUpload('giro_file' , array('txt') , 1048576);
			
			//Now start Error checking and in last else enter in the database
			if($file->is_upload() && !$file->save_file('tmp/'.$file->get_name())) 
			{
				flash_message('error' , $file->get_error() );
			}
			else
			{
				$path = 'tmp/'.$file->get_name();
				$text_lines = $this->retrieve_text_contents($path);
				unlink($path);
				
				// Delete the last item in the parsed text since
				// it contains non useful data.
				array_pop($text_lines);
				
				$data = array();
				$up_count = $ignore_count = 0;
				foreach($text_lines as $key => $line)
				{
					if($key == 0) continue;
						
					$date = DateTime::createFromFormat('g:i A', $this->get_time_of_approval($line));
					$approval_time = $date->format('H:i:s');
					$giro_disbursement = array(
						'giro_account_number' => $this->get_account_num($line),
						'giro_approval_date'  => $this->get_DDA_Date($text_lines[0]), // dda_date
						'dda_number'          => $this->get_dda_ref_num($line),
						'giro_approval_time'  => $approval_time,
						'account_number'      => $this->get_num_of_approval($line),
					);
					
					$disbursement_id = $this->get_disbursement_id($giro_disbursement['account_number']);
					if($disbursement_id)
					{
						if($this->db->update_record("disbursements", $giro_disbursement, "id = '$disbursement_id'")) $up_count++;
						else flash_message('error' , $this->db->error_message());
					}
					else $ignore_count++;
				}
			
				if($up_count) 
				{
					$entries = ($up_count>1)? 'entries': 'entry';
					flash_message('success' , "Loan details of $up_count giro $entries updated successfully.");
				}
				else 
				{
					flash_message('info' , 'No loan details were updated');
				}
				
				if($ignore_count) 
				{
					$entries = ($ignore_count>1)? 'entries were': 'entry was';
					flash_message('info' , "Loan details of $ignore_count giro $entries not found ni loan applications.");
				}
			}
		}
		$this->load->view('giro/upload', $data);
	}
	
	function upload_file()
	{
		if($_POST['submit'] == "Upload")
		{
			//Get giro file and save it.
			$file = new FileUpload('giro_file' , array('txt') , 1048576);
			
			//Now start Error checking and in last else enter in the database
			if($file->is_upload() && !$file->save_file('tmp/'.$file->get_name())) 
			{
				flash_message('error' , $file->get_error() );
			}
			else
			{
				$path = 'tmp/'.$file->get_name();
				$text_lines = $this->retrieve_text_contents($path);
				unlink($path);
				
				// Delete the last item in the parsed text since
				// it contains non useful data.
				array_pop($text_lines);
				
				$data = array();
				$cnt_not_found = $cnt_found_by_dda = 0;
				foreach($text_lines as $key => $line)
				{
					if($key == 0) continue;
						
					$giro = array(
						'giro_account_number' => $this->get_account_num($line),
						'card_name'           => $this->get_cust_name($line),
						'giro_approval_date'  => $this->get_DDA_Date($text_lines[0]),
						'dda_number'          => $this->get_dda_ref_num($line),
						'giro_approval_time'  => $this->get_time_of_approval($line),
						'account_number'      => $this->get_num_of_approval($line),
					);
					
					$giro['disbursement_id'] = $this->get_disbursement_id($giro['account_number']);
					$giro['to_remove'] = $this->to_remove($line);
					
					if(!$giro['disbursement_id'] && !$giro['to_remove']) $cnt_not_found++;
					
					if($giro['to_remove']) 
					{
						$ids = $this->get_disbursement_ids_by_dda($giro['dda_number']);
						$giro['to_remove_ids'] = implode(',', $ids);
						$cnt_found_by_dda += $giro['to_remove_cnt'] = count( $ids );
					}
					
					$data[] = $giro;
				}
				
				if(count($data)) 
				{
					if($cnt_not_found)
					{
						$entries = ($cnt_not_found > 1)? 'entries are' : 'entry is';
						flash_message('error' , "$cnt_not_found giro $entries not found in loan applications using loan account number.");
					}
				}
				else 
					flash_message('error' , 'No entries fetched from Giro file. ');
				
				if($cnt_found_by_dda)
				{
					$entries = ($cnt_found_by_dda > 1)? 'entries are' : 'entry is';
					flash_message('info' , "$cnt_found_by_dda loan $entries found using DDA Number. Giro details of this/these loan(s) will be removed.");
				}
				
				if(count($data))
				{
					$this->load->view('giro/list' , array('giro_data' => $data));
					return;
				}
			}
		}
		
		//save or remove giro details
		elseif(!empty($_POST['submit_save_back']) && strpos($_POST['submit_save_back'], 'Save giro details for') !== false)
		{
			$giros = $_POST['giros'];
			$up_count = $ignore_count = $removed_giro_details_count = 0;

			$default_giro_bank_id = $this->db->get_first("SELECT id FROM giro_banks WHERE name = 'DBS BANK LTD'");

			foreach($giros as $giro)
			{
				if($giro['to_remove'])
				{
					$giro_disbursement = array(
						'giro_account_number' => '',
						'giro_approval_date'  => '',
						'dda_number'          => '',
						'giro_approval_time'  => '',
						'giro_bank_id'        => '',
					);
					
					$disbursement_ids = $giro['to_remove_ids'];
					if($disbursement_ids)
					{
						if($this->db->update_record("disbursements", $giro_disbursement, "id IN ($disbursement_ids)")) 
						{
							$removed_giro_details_count += $this->db->affected_rows();
							
							//clean borrower giro details by disbursemnt id
							$arr_dids = explode(',', $disbursement_ids);
							if(is_array($arr_dids) && count($arr_dids)) 
							{
								$this->empty_borrower_giro_details( $arr_dids );
							}
						}
					}
				}

				if(!$giro['to_remove'])
				{
					$date = DateTime::createFromFormat('g:i A', $giro['giro_approval_time']);
					$approval_time = $date->format('H:i:s');
					
					$giro_disbursement = array(
						'giro_account_number' => $giro['giro_account_number'],
						'giro_approval_date'  => $giro['giro_approval_date'], // dda_date
						'dda_number'          => $giro['dda_number'],
						'giro_approval_time'  => $approval_time,
						'giro_bank_id'        => $default_giro_bank_id,
					);
					
					$disbursement_id = $giro['disbursement_id'];
					if($disbursement_id)
					{
						//update disbursement giro details
						if($this->db->update_record("disbursements", $giro_disbursement, "id = '$disbursement_id'")) 
						{
							$up_count++;
							$giro_data = array(
								'giro_account_number' => $giro_disbursement['giro_account_number'],
								'giro_approval_date'  => $giro_disbursement['giro_approval_date'],
								'dda_number'          => $giro_disbursement['dda_number'],
								'giro_bank_id'        => $giro_disbursement['giro_bank_id'],
							);
							
							//update borrower giro details
							$borrower_id = $this->db->get_first("SELECT b.id FROM disbursements d LEFT JOIN applications a ON a.id=d.application_id LEFT JOIN borrowers b ON b.id=a.borrower_id WHERE d.id='$disbursement_id' LIMIT 1");
							if($borrower_id) $this->db->update_record("borrowers", $giro_data, "id = '$borrower_id'");
						} 
						else flash_message('error' , $this->db->error_message());
					}
					else 
						$ignore_count++;
					
				}
			}
			
			if($up_count) 
			{
				$entries = ($up_count>1)? 'entries were': 'entry was';
				flash_message('success' , "Loan details of $up_count giro $entries updated successfully.");
			}
			
			if($ignore_count) 
			{
				$entries = ($ignore_count>1)? 'entries were': 'entry was';
				flash_message('info' , "Loan details of $ignore_count giro $entries not found.");
			}
			
			if($removed_giro_details_count)
			{
				$loan_text = ($removed_giro_details_count > 1)? 'loans were': 'loan was';
				flash_message('info' , "Giro details of $removed_giro_details_count $loan_text removed.");
			}
		}
		$this->load->view('giro/upload', $data);
	}
	
	function empty_borrower_giro_details( $disbursement_ids = array() )
	{
		foreach($disbursement_ids as $id)
		{
			$borrower_id = $this->db->get_first("SELECT borrower_id FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.id = '$id'");

			if(!$borrower_id) continue;
			
			$giro_data = array(
				'giro_account_number' => '',
				'giro_approval_date'  => '',
				'dda_number'          => '',
				'giro_bank_id'        => '',
			);
			$this->db->update_record("borrowers", $giro_data, "id = '$borrower_id'");
		}
	}
	
	function get_disbursement_ids_by_dda($dda_number)
	{
		if(!$dda_number) return array();
		
		$sql = "SELECT d.id FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.dda_number = '$dda_number' AND ap.deleted = 0 ORDER BY d.date DESC";
		
		$rows = $this->db->rows_assoc($sql);
		
		$ids = array();
		foreach($rows as $row)
		{
			$ids[] = $row['id'];
		}
		
		if(!$ids) $ids = array();
		return $ids;
	}
	
	function get_disbursement_id($account_number)
	{
		if(!$account_number) return 0;
		
		// $sql = "SELECT id FROM disbursements WHERE account_number LIKE '$account_number%' ORDER BY `date` DESC"; 
		$sql = "SELECT d.id FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE d.account_number LIKE '$account_number%' AND ap.deleted = 0 ORDER BY d.date DESC";
		
		$disbursement_id = $this->db->get_first($sql);
		if(!$disbursement_id) $disbursement_id = '0';
		return $disbursement_id;
	}
	
	function get_borrower_id_by_name($name)
	{
		$sql = "SELECT id FROM borrowers WHERE `name`='$name' LIMIT 1";
		$id = $this->db->get_first($sql);
		if(!$id) $id = '0';
		return $id;
	}
	
	function to_remove($line)
	{
		$text_columns = explode(" ", $line);
		return (substr($text_columns[0], 1, 1)=='T')? 1: 0;
	}
	
	function get_account_num($line)
	{
		$text_columns = explode(" ", $line);

		return substr($text_columns[0], 2);
	}

	function get_cust_name($line)
	{
		$text_columns = explode(" ", $line);
		array_pop($text_columns);
		array_pop($text_columns);
		
		if(count($text_columns) && substr($text_columns[0], 1, 1) == "T") 
			array_pop($text_columns);
		
		unset($text_columns[0]);
		
		$text_columns[1] = substr($text_columns[1], 3);
		
		$name = '';
		foreach($text_columns as $column) {
			$name .= $column . ' ';
		}

		return $name;
	}

	function get_dda_ref_num($line)
	{
		$text_columns = explode(" ", $line);
		
		if(count($text_columns) && substr($text_columns[0], 1, 1) == "T") 
		{
			$index = count($text_columns) - 3;
		}
		else
			$index = count($text_columns) - 2;
		
		$dda_ref_num = substr($text_columns[$index],0,-11);
		
		// return $line;
		return $dda_ref_num;
		// return substr($text_columns[0], 1, 1);
	}

	function get_num_of_approval($line)
	{
		$text_columns = explode(" ", $line);
		$index = count($text_columns) - 1;
		$num_of_approval = substr($text_columns[$index],10,-9);
		

		return $num_of_approval;
	}

	function get_time_of_approval($line)
	{
		$text_columns = explode(" ", $line);
		$index = count($text_columns) - 1;
		$num_of_approval = substr($text_columns[$index],15,-3);
		
		return date( 'g:i A', strtotime( $num_of_approval ) );
	}

	function get_DDA_Date($line)
	{
		$str 			= explode(" ", trim($line));
		$last_column 	= end($str);
		$len 			= strlen($last_column)-8;
		$dda_date 		= substr($last_column, 0,-$len);
		$dda_date 		= date('Y-m-d', strtotime($dda_date));

		return  $dda_date;
	}

	function retrieve_column($line, $index)
	{
		$str 	= explode(" ", trim($line));
		return $str[$index];
	}

	function retrieve_text_contents($src)
	{
		$fp = fopen($src, 'rb');
		$counter = 1;
		$text_lines = array();

	    while ( ($line = fgets($fp)) !== false) {
	    	$text_lines[] = preg_replace("/[[:blank:]]+/", " ", trim($line));
	    }

	    return $text_lines;
	}
	
}
//End
