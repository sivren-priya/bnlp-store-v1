<?php

class online_application_fastmoney extends form
{
	function __construct()
	{
		parent::form('online_applications');
		load_helper("loan");
		
		define('AJAX', false);
		//$this->set_config('disable_edit' , 1);
		$this->toolbar_buttons['create'] = array('label' => '+ Retrieve From My Info' , 'link' => 'online_application_fastmoney/create');

		$this->context_menu['reject'] = array('label' => 'Reject Application', 'link' => 'online_application_fastmoney/reject/{id}');
		
		if(get_option("lender_name")=='FAST MONEY PTE. LTD.'){
			$this->context_menu['print_pdf'] = array('label' => 'Print', 'link' => 'online_application_fastmoney/print_pdf/{id}');
		} else {
			$this->context_menu['print_pdf'] = array('label' => 'Print', 'link' => 'online_application_fastmoney/print_pdf/{id}');
		}
		
		
		$view_fields = array(
							'borrower_id' => array('class' => 'b_id'), 
							'date' => array('class' => 'auto', 'type'=>'date'), 
							'customer_source' => array('class' => 'auto'), 
							'borrower' => array('link'=>'borrower/detailed_view/{borrower_id}'), 
							'surety' => array('link'=>'borrower/detailed_view/{surety_id}'), 
							'references', 
							'financial_information', 
							'amount' => array('class' => 'auto', 'type'=>'currency'), 
							'status', 
							'reloan' => array('class' => 'auto', 'type'=>'boolean'), 
							);
		$this->set_view_fields($view_fields);

		$this->view_code = array(
								'select' => array(
												'op.*',
												'borrower' => 'b.name', 
												'surety' => 's.name', 
												) ,
									
								'from' => "online_applications op ",
								'master' => 'op', 
								'join' => array(
									'borrowers_onlineapps b ON op.borrower_id=b.id', 
									'borrowers_onlineapps s ON op.surety_id=s.id', 
									), 
								);
	}

	/*CUSTOM CSV DOWNLOAD CODE STARTS HERE*/
	function heading(){
		$heading = array("Customer Type", "Country","Id Number","Annual Income","DOB","Address1","Address2","Pincode","Work Phone","Home Phone","Hand Phone","Sms Phone","Email","Company","Designation","Home_status","Gender","Marital Status","Bank Account Number","Giro Bank","Giro Bank Id","Giro Branch","Giro Account Number","Site Company","Site Address","Site Phone");
		return $heading;
	}
	
	function borrower(){
		$sql = "SELECT 
				b.id,
				b.name as borrower,
				bt.name as borrower_type,
				c.name as country,
				b.uid as id_number,
				b.annual_income,
				b.dob,
				b.address1,
				b.address2,
				b.pincode,
				b.work_phone,
				b.home_phone,
				b.hand_phone,
				b.sms_phone,
				b.email,
				b.company,
				b.designation,
				b.home_status,
				b.gender,
				b.marital_status,
				b.bank_account_number,
				b.giro_bank,
				b.giro_bank_id,
				b.giro_branch,
				b.giro_account_number,
				b.site_company,
				b.site_address,
				b.site_phone
				FROM borrowers_onlineapps b 
				LEFT JOIN borrower_types bt ON b.borrower_type_id = bt.id
				LEFT JOIN countries c ON b.country_id = c.id where b.id in (SELECT borrower_id from online_applications)
				";
		//die($sql);
		$result = $this->db->query($sql) or die($sql);
		$arr = array();
		if(mysqli_num_rows($result) > 0)
		{	$i=0;
			while($r = mysqli_fetch_assoc($result))
			{
				$arr[$i]['id'] = $r['id'];
				$arr[$i]['borrower'] = $r['borrower'];
				$arr[$i]['borrower_type'] = $r['borrower_type'];
				$arr[$i]['country'] = $r['country'];
				$arr[$i]['id_number'] = $r['id_number'];
				$arr[$i]['annual_income'] = $r['annual_income'];
				$arr[$i]['dob'] = $r['dob'];
				$arr[$i]['address1'] = $r['address1'];
				$arr[$i]['address2'] = $r['address2'];
				$arr[$i]['pincode'] = $r['pincode'];
				$arr[$i]['work_phone'] = $r['work_phone'];
				$arr[$i]['home_phone'] = $r['home_phone'];
				$arr[$i]['hand_phone'] = $r['hand_phone'];
				$arr[$i]['borrower_type'] = $r['borrower_type'];
				$arr[$i]['sms_phone'] = $r['sms_phone'];
				$arr[$i]['email'] = $r['email'];
				$arr[$i]['company'] = $r['company'];
				$arr[$i]['designation'] = $r['designation'];
				$arr[$i]['home_status'] = $r['home_status'];
				$arr[$i]['gender'] = $r['gender'];
				$arr[$i]['marital_status'] = $r['marital_status'];
				$arr[$i]['bank_account_number'] = $r['bank_account_number'];
				$arr[$i]['giro_bank'] = $r['giro_bank'];
				$arr[$i]['giro_bank_id'] = $r['giro_bank_id'];
				$arr[$i]['giro_branch'] = $r['giro_branch'];
				$arr[$i]['giro_account_number'] = $r['giro_account_number'];
				$arr[$i]['site_company'] = $r['site_company'];
				$arr[$i]['site_address'] = $r['site_address'];
				$arr[$i]['site_phone'] = $r['site_phone'];
				
				$i++;
			}
			//echo '<pre>'; print_r($arr); echo '</pre>';
			return $arr;
		}
		else
		{
			return '';
		}
	}

	function export($mode = 'view') 
	{
		$this->check_permission(__METHOD__);
		
		/*
			Exports are method specific , whether called from search page or view page or etc.
			$mode = 'view' or 'search' or 'quick_search'
		*/
		$entries = P('entries');
		
		//Parems like paging come from get
		$params = $_GET;
		
		//First prepare the query
		switch($entries)
		{
			case 'visible' : 
				//for visible , or default do not set anything
				break;
			
			case 'all' :
				//All in current criteria
				$params['limit'] = -1;
				//lift the limit checking
				$this->set_config('no_row_limit' , true);
				break;
		}
		
		$query = $this->prepare_query($mode , $params);
		$query_limit_check = $this->prepare_query($mode , $params);
	
		//No prepare the export pre context 
		$valid_formats = array(
			'csv' , 
			'tsv', 
			'excel' , 
			'html' , 
			'xml' , 
			'pdf'
		);
		
		//Process them for export
		$format = P('format');
		
		if(!in_array($format , $valid_formats))
		{
			flash_message('error' , 'Not a valid export format');
			goback();
		}
		
		$export_file = $tmp = HOMEPATH.'/tmp/export-'.time().'-'.rand(0,100);
	
		if(!($result = $this->db->query($query)))
		{
			$this->load_db_error();			
			goback();
			
		}
		if(!($result_limit_check = $this->db->query($query_limit_check)))
		{
			$this->load_db_error();		
			goback();
			
		}
	
		$export_fields = isset($this->export_fields) ? $this->export_fields : $this->get_all_view_fields();

		#GET ALL THE ADDITIONAL DETAILS
		$borrower = array();
		$borrower = $this->borrower();
		
		
		//ADD the dynamic colum for the code
		
		$count_refer=array();$count_financial=array();		
		
		while ($find_max = mysqli_fetch_assoc($result_limit_check)) 
		{				
			$references_find_max = $find_max['references'];
			$refs_max= unserialize(stripslashes($references_find_max));
			$trimmedreferencesArray =count(array_filter($refs_max['name']));
			$count_refer[]=$trimmedreferencesArray;			
			
			$financial_information_find_max = $find_max['financial_information'];
			$financial_information_max = unserialize(stripslashes($financial_information_find_max));
			
			$trimmedFinArray =count(array_filter($financial_information_max['company']));
			$count_financial[]=$trimmedFinArray;
			
		}
		$reference_limit=max($count_refer);
		$financial_limit=max($count_financial);
		
		//ADD the dynamic colum for the code
			
		#ADDITIONAL DETAILS END HERE
		/*
			CSV - Comma Separated Values - opens in excel
		*/
		
		if($format == 'csv') 
		{
			$filename = 'export.csv';
			$glue = ',' ;
			$fp = fopen($tmp , 'w+');
			
			//unable to open file for writing, check directory permissions
			if($fp == false)
			{	
				flash_message('error' , "Failed to create $tmp.  Please check folder permissions.");
				goback();
			}
			
			#Print the heading
			//$data = implode($glue , $this->get_export_field_labels())."\n";
			//echo $this->db->last_query()."<br/>";
			
			$reference_data='';
			$financial_data='';
			for($re=1;$re<$reference_limit+1;$re++)
			{
				$reference_data .="Reference Name ".$re.",";
				$reference_data .="Reference Contact ".$re.",";
				$reference_data .="Reference Relationship ".$re.",";
			}
			//echo $reference_data ."<br/>";
			//die();
			for($fin=1;$fin<$financial_limit+1;$fin++){
				$financial_data.="Financial Information Company ".$fin.",";
				$financial_data .="Financial Information Loan Amount ".$fin.",";
				$financial_data .="Financial Information Repayment ".$fin.",";
			}
			
			
			$data = implode($glue , $this->get_export_field_labels()).",";
			$data_add = $reference_data .$financial_data;
			
			$data =str_ireplace("References,Financial Information,",$data_add,$data);
				
			$data .= implode($glue , $this->heading())."\n";
			
			fwrite($fp , $data);
			
			
			while ($r = mysqli_fetch_assoc($result)) 
			{
				
				$row = array();
				$borrower_id = 0;
				foreach($export_fields as $name => $prop)
				{
					//Replace in field tabs
					
					if($name=='borrower_id'){
						$borrower_id = $r[$name];
					}//end of if-borrower_id	
					$val = str_replace('"' , '""' , $r[$name]);
					
					if($name=='borrower_id')
					{
						$row[] = '"' . $val . '"';
					}
					if($name=='date')
					{
						$row[] = '"' . $val . '"';
					}
					if($name=='customer_source')
					{
						$row[] = '"' . $val . '"';
					}
					if($name=='borrower')
					{
						$row[] = '"' . $val . '"';
					}
					if($name=='surety')
					{
						$row[] = '"' . $val . '"';
					}
					//if(($name!='references')&&($name!='financial_information'))	$row[] = '"' . $val . '"';
				
					
					
					if($name=='references')
					{
						$references = $r[$name];
						$refs = unserialize(stripslashes($references));
							
						foreach($refs['name'] as $k=>$f)
						{
						
								
								//if($f && $refs['contact'][$k] && $refs['relation'][$k])
								//$new_refs .= "Name: $f, Contact: {$refs['contact'][$k]}, Relationship: {$refs['relation'][$k]}, ";
							
								if($k <$reference_limit)
								{
									if(!empty($f))
									{
									
										$row[] = '"' . $f . '"';
										$row[] = '"' .$refs['contact'][$k] . '"';
										$row[] = '"' . $refs['relation'][$k] . '"';
									}
									else
									{
										
										$row[] ='""';
										$row[] ='""';
										$row[] ='""';
									}
								}
						}
					

					//	echo $new_refs;
						//die();
						/*if(!empty($new_refs)){
							$new_refs = rtrim($new_refs,", ");
							$references = $new_refs;
							$row[count($row)-1] = '"' . $references . '"';
						}else{
							$row[count($row)-1] = '""';
						}*/
					}
				
					if($name=='financial_information')
					{
						$new_fi = "";
						#fi
						$financial_information = $r[$name];
						$fi = unserialize(stripslashes($financial_information));
						$new_fi = '';
						foreach($fi['company'] as $kfi=>$fina)
						{
							
							if($kfi<$financial_limit)
							{
							//	if($fina && $fi['amount'][$kfi] && $fi['repayment'][$kfi])
								if(!empty($fina))
								{
									$row[] = '"' . $fina . '"';
									$row[] = '"' .$fi['amount'][$kfi] . '"';
									$row[] = '"' . $fi['repayment'][$kfi] . '"';
								}
								else
								{
									

									$row[] ='""';
									$row[] ='""';
									$row[] ='""';
								}
							}
							//	$new_fi .= "Company: $f, Loan Amount: {$fi['amount'][$k]}, Repayment: {$fi['repayment'][$k]}";
						}
						/*if(!empty($new_fi)){
							$financial_information = $new_fi;
							$row[count($row)-1] = '"' . $financial_information . '"';
						}else{
							$row[count($row)-1] = '""';
						}*/
					}
						
					if($name=='status'){
						if($r[$name] == "1"){
							$status = "Rejected (".showdate($r['status_date'], get_option('date_display_format' , '%d-%m-%Y')).")";
							$row[] = '"' . $status . '"';
						}
						else
						{
							$sql = 
							"SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications WHERE borrower_id = b.id AND date > '{$r['date']}' ORDER BY date ASC LIMIT 1))
							FROM disbursements d 
							LEFT JOIN applications ap ON d.application_id = ap.id 
							LEFT JOIN borrowers_onlineapps b ON ap.borrower_id = b.id 
							WHERE d.date >= '{$r['date']}' AND ap.deleted = 0 AND 
							b.id = '{$r['borrower_id']}'
							";
							//echo $sql.'<br />';
							$loans_granted = $this->db->get_first($sql);
							if($loans_granted > 0){
								$status = "$loans_granted loan(s) granted";
								$row[] = '"' . $status . '"';
							}
							else{
								$status = "";
								$row[] = '"' . $status . '"';
							}
						}
					}
				
					if($name=='reloan')
					{
						//if($r[$name]==)
						$reloan = 'No';
						if($r[$name]==0){ $row[] = '"' . $reloan . '"'; }
						else
						{
							$row[] = '"Yes"'; 
						}

						/*ADDING TO BORROWER DETAILS IN ARRAY*/
							if($borrower_id!=0){
								#BORROWER VARIBALE ASSIGNED VALUE ABOVE
								foreach ($borrower as $key => $value) {
									if($borrower_id==$value['id']){
										$row[] = '"'.$value['borrower_type'].'"'; 
										$row[] = '"'.$value['country'].'"'; 
										$row[] = '"'.$value['id_number'].'"'; 
										$row[] = '"'.$value['annual_income'].'"'; 
										$row[] = '"'.$value['dob'].'"'; 
										$row[] = '"'.$value['address1'].'"'; 
										$row[] = '"'.$value['address2'].'"'; 
										$row[] = '"'.$value['pincode'].'"'; 
										$row[] = '"'.$value['work_phone'].'"'; 
										$row[] = '"'.$value['home_phone'].'"'; 
										$row[] = '"'.$value['hand_phone'].'"'; 
										$row[] = '"'.$value['sms_phone'].'"'; 
										$row[] = '"'.$value['email'].'"'; 
										$row[] = '"'.$value['company'].'"'; 
										$row[] = '"'.$value['designation'].'"'; 
										$row[] = '"'.$value['home_status'].'"'; 
										$row[] = '"'.$value['gender'].'"'; 
										$row[] = '"'.$value['marital_status'].'"'; 
										$row[] = '"'.$value['bank_account_number'].'"'; 
										$row[] = '"'.$value['giro_bank'].'"'; 
										$row[] = '"'.$value['giro_bank_id'].'"'; 
										$row[] = '"'.$value['giro_branch'].'"'; 
										$row[] = '"'.$value['giro_account_number'].'"'; 
										$row[] = '"'.$value['site_company'].'"'; 
										$row[] = '"'.$value['site_address'].'"'; 
										$row[] = '"'.$value['site_phone'].'"'; 
									}
								}//END FOREACH
							}

						/*ADDING BORROWER DETAILS IN ARRAY ENDS HERE*/
						
					}//end reloan if check
					
				}				
			
			
				$data = implode(',' , $row) . "\n";
				fwrite($fp , $data);
			
			}
		
			//die();
			fclose($fp);
		}
		
		/*
			TSV - Tab separated values , opens in excel
		*/
		else if($format == 'tsv') 
		{
			$glue = "\t";
			$filename = 'export.tsv';
			
			$fp = fopen($tmp , 'w+');
			
			if($fp == false)
			{	
				flash_message('error' , "Failed to create $tmp .  You may want to check folder permissions.");
				goback();
			}
			
			#Print the heading
			
			
			
			$data = implode($glue , $this->get_export_field_labels());
			
			//$data .= "\t".$this->headingtsv(); //USE THIS
			$data .= "\t".implode($glue , $this->heading())."\n";
			
			fwrite($fp , $data);
			
			while ($r = mysqli_fetch_assoc($result)) 
			{
				$row = array();
				$borrower_id = 0; //USE THIS
				foreach($export_fields as $name => $prop)
				{
					//Replace in field tabs
					if($name=='borrower_id'){
						$borrower_id = $r[$name];
					}//end of if-borrower_id
					$val = str_replace("\t" , "\\t" , $r[$name] );
					$row[] = '"' . $val . '"';
						if($name=='references'){
						$references = $r[$name];
						$refs = unserialize(stripslashes($references));
						$new_refs = '';
						foreach($refs['name'] as $k=>$f)
						{
							if($f && $refs['contact'][$k] && $refs['relation'][$k])
								$new_refs .= "Name: $f, Contact: {$refs['contact'][$k]}, Relationship: {$refs['relation'][$k]}, ";
						}
						if(!empty($new_refs)){
							$new_refs = rtrim($new_refs,", ");
							$references = $new_refs;
							$references = str_replace("\t" , "\\t" , $references );
							$row[count($row)-1] = '"' . $references . '"';
						}else{
							$row[count($row)-1] = '""';
						}
					}
					if($name=='financial_information'){
						$new_fi = "";
						#fi
						$financial_information = $r[$name];
						$fi = unserialize(stripslashes($financial_information));
						$new_fi = '';
						foreach($fi['company'] as $k=>$f)
						{
							if($f && $fi['amount'][$k] && $fi['repayment'][$k])
								$new_fi .= "Company: $f, Loan Amount: {$fi['amount'][$k]}, Repayment: {$fi['repayment'][$k]}";
						}
						if(!empty($new_fi)){
							$financial_information = $new_fi;
							$financial_information = str_replace("\t" , "\\t" , $financial_information );
							$row[count($row)-1] = '"' . $financial_information . '"';
						}else{
							$row[count($row)-1] = '""';
						}
					}
					if($name=='status'){
						if($r[$name] == "1"){
							$status = "Rejected (".showdate($r['status_date'], get_option('date_display_format' , '%d-%m-%Y')).")";
							$status = str_replace("\t" , "\\t" , $status );
							$row[count($row)-1] = '"' . $status . '"';
						}
						else
						{
							$sql = 
							"SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications WHERE borrower_id = b.id AND date > '{$r['date']}' ORDER BY date ASC LIMIT 1))
							FROM disbursements d 
							LEFT JOIN applications ap ON d.application_id = ap.id 
							LEFT JOIN borrowers_onlineapps b ON ap.borrower_id = b.id 
							WHERE d.date >= '{$r['date']}' AND ap.deleted = 0 AND 
							b.id = '{$r['borrower_id']}'
							";
						
							$loans_granted = $this->db->get_first($sql);
							if($loans_granted > 0){
								$status = "$loans_granted loan(s) granted";
								$status = str_replace("\t" , "\\t" , $status );
								$row[count($row)-1] = '"' . $status . '"';
							}
							else{
								$status = "";
								$status = str_replace("\t" , "\\t" , $status );
								$row[count($row)-1] = '"' . $status . '"';
							}
						}
					}
					if($name=='reloan'){
						//if($r[$name]==)
						$reloan = 'No';
						if($r[$name]==0){ 
							$reloan = str_replace("\t" , "\\t" , $reloan );
							$row[count($row)-1] = '"' . $reloan . '"'; 
						}
						else
						{
							$row[count($row)-1] = '"Yes"'; 
						}
						/*ADDING TO BORROWER DETAILS IN ARRAY*/
							if($borrower_id!=0){
								#BORROWER VARIBALE ASSIGNED VALUE ABOVE
								foreach ($borrower as $key => $value) {
									if($borrower_id==$value['id']){
										$row[] = '"'.str_replace("\t" , "\\t" , $value['borrower_type']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['country']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['id_number']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['annual_income']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['dob']).'"'; 
										$address1 = trim(preg_replace('/\s\s+/', ' ', $value['address1']));
										$address2 = trim(preg_replace('/\s\s+/', ' ', $value['address2']));
										$row[] = '"'.str_replace("\t" , "\\t" , $address1).'"'; 
										
										$row[] = '"'.str_replace("\t" , "\\t" , $address2).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['pincode']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['work_phone']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['home_phone']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['hand_phone']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['sms_phone']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['email']).'"'; 


										$row[] = '"'.str_replace("\t" , "\\t" , $value['company']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['designation']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['home_status']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['gender']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['marital_status']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['bank_account_number']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['giro_bank']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['giro_bank_id']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['giro_branch']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['giro_account_number']).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['site_company']).'"'; 
										$site_address = trim(preg_replace('/\s\s+/', ' ', $value['site_address']));
										$row[] = '"'.str_replace("\t" , "\\t" , $site_address).'"'; 
										$row[] = '"'.str_replace("\t" , "\\t" , $value['site_phone']).'"'; 
										
									}
								}//END FOREACH
								
							}

						/*ADDING BORROWER DETAILS IN ARRAY ENDS HERE*/
						
					}
				}
				//die();
				$data = implode("\t" , $row) . "\n";
				fwrite($fp , $data);
			}
			
			fclose($fp , $data);
		}
		
		/*
			HTML Export - create table
		*/
		else if($format == 'html')
		{
			$filename = 'export.html';
			
			if(!($fp = fopen($tmp , 'w+')))
			{
				die("Failed to write data to $tmp . You may want to check folder permissions.");
			}
			
			//Styling for html
			$html = "<html>
					<style>
					* {
						font-family:Verdana;
						font-size:11px;
					}
					table {
						background:#ccc;
					}
					td {
						background:#fff;
					}
					</style>
					<body>";
        	
        	$html .= '<table>';
			
			#Print the heading
			//$html .= '<tr><td>' . implode('</td><td>' , $this->get_export_field_labels()) . '</td></tr>';
			$html .= '<tr><td>' . implode('</td><td>' , $this->get_export_field_labels()).'</td><td>';
			$html .= implode('</td><td>',$this->heading()).'</td></tr>';
			//die($html);
			
			fwrite($fp , $html);
			
			while ($r = mysqli_fetch_assoc($result)) 
			{
				
				$html = '<tr>';
				$borrower_id = 0;
				foreach($export_fields as $name => $prop)
				{
					if($name=='borrower_id'){
						$borrower_id = $r[$name];
					}//end of if-borrower_id

					if($name=='references'){
						$references = $r[$name];
						$refs = unserialize(stripslashes($references));
						$new_refs = '';
						foreach($refs['name'] as $k=>$f)
						{
							if($f && $refs['contact'][$k] && $refs['relation'][$k])
								$new_refs .= "Name: $f, Contact: {$refs['contact'][$k]}, Relationship: {$refs['relation'][$k]}, ";
						}
						if(!empty($new_refs)){
							$new_refs = rtrim($new_refs,", ");
							$references = $new_refs;
							$html .= "<td>" . htmlspecialchars( $references ) . "</td>\n";
						}else{
							$html .= "<td></td>\n";
						}
					}
					else if($name=='financial_information'){
						$new_fi = "";
						#fi
						$financial_information = $r[$name];
						$fi = unserialize(stripslashes($financial_information));
						$new_fi = '';
						foreach($fi['company'] as $k=>$f)
						{
							if($f && $fi['amount'][$k] && $fi['repayment'][$k])
								$new_fi .= "Company: $f, Loan Amount: {$fi['amount'][$k]}, Repayment: {$fi['repayment'][$k]}";
						}
						if(!empty($new_fi)){
							$financial_information = $new_fi;
							$html .= "<td>" . htmlspecialchars( $financial_information ) . "</td>\n";
						}else{
							$html .= "<td></td>\n";
						}
					}
					else if($name=='status'){
						if($r[$name] == "1"){
							$status = "Rejected (".showdate($r['status_date'], get_option('date_display_format' , '%d-%m-%Y')).")";
							$html .= "<td>" . htmlspecialchars( $status ) . "</td>\n";
						}
						else
						{
							$sql = 
							"SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications WHERE borrower_id = b.id AND date > '{$r['date']}' ORDER BY date ASC LIMIT 1))
							FROM disbursements d 
							LEFT JOIN applications ap ON d.application_id = ap.id 
							LEFT JOIN borrowers_onlineapps b ON ap.borrower_id = b.id 
							WHERE d.date >= '{$r['date']}' AND ap.deleted = 0 AND 
							b.id = '{$r['borrower_id']}'
							";
							//echo $sql.'<br />';
							$loans_granted = $this->db->get_first($sql);
							if($loans_granted > 0){
								$status = "$loans_granted loan(s) granted";
								$html .= "<td>" . htmlspecialchars( $status ) . "</td>\n";
							}
							else{
								$status = "";
								$html .= "<td>" . htmlspecialchars( $status ) . "</td>\n";
							}
						}
					}
					else if($name=='reloan'){
						//if($r[$name]==)
						$reloan = 'No';
						if($r[$name]==0)
							{ 
								$html .= "<td>" . htmlspecialchars( $reloan ) . "</td>\n";
							}
						else
						{
							$html .= "<td>Yes</td>\n";
						}
						
						/*ADDING TO BORROWER DETAILS IN ARRAY*/
							if($borrower_id!=0){
								#BORROWER VARIBALE ASSIGNED VALUE ABOVE
								foreach ($borrower as $key => $value) {
									if($borrower_id==$value['id']){
										$html .= "<td>" . htmlspecialchars( $value['borrower_type']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['country']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['id_number']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['annual_income']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['dob']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['address1']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['address2']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['pincode']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['work_phone']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['home_phone']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['hand_phone']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['sms_phone']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['email']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['company']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['designation']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['home_status']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['gender']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['marital_status']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['bank_account_number']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['giro_bank']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['giro_bank_id']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['giro_branch']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['giro_account_number']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['site_company']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['site_address']) . "</td>\n"; 
										$html .= "<td>" . htmlspecialchars( $value['site_phone']) . "</td>\n"; 
									}
								}//END FOREACH
							}

						/*ADDING BORROWER DETAILS IN ARRAY ENDS HERE*/	
					}
					else{
						$html .= "<td>" . htmlspecialchars( $r[$name] ) . "</td>\n";
					}


				}
				$html .= '</tr>';
				fwrite($fp , $html);
			}
			
			$html = "</table>\n";
			fwrite($fp , $html);
			
			fclose($fp);
		}
		
		else if($format == 'xml')
		{
			$filename = 'export.xml';
			
			if(!($fp = fopen($tmp , 'w+')))
			{
				die("Failed to write data to $tmp . You may want to check folder permissions.");
			}
			
			$data = "<?xml version=\"1.0\" encoding='UTF-8'?>\n";
			$data .= "<!--Root Element DataSet Starting Here-->\n";
        	$data .= "<dataset>\n";
			
			fwrite($fp , $data);
			
			while ($r = mysqli_fetch_assoc($result)) 
			{
				$data = "\t<{$this->table}>\n";
				$borrower_id = 0;	
				foreach($export_fields as $name => $prop)
				{
					$value = $r[$name];
					if($name=='borrower_id'){
						$borrower_id = $r[$name];
					}//end of if-borrower_id
					if($name=='references'){
						$references = $r[$name];
						$refs = unserialize(stripslashes($references));
						$new_refs = '';
						foreach($refs['name'] as $k=>$f)
						{
							if($f && $refs['contact'][$k] && $refs['relation'][$k])
								$new_refs .= "Name: $f, Contact: {$refs['contact'][$k]}, Relationship: {$refs['relation'][$k]}, ";
						}
						if(!empty($new_refs)){
							$new_refs = rtrim($new_refs,", ");
							$references = $new_refs;
							if( htmlspecialchars($references) != $references)
							{
								$data .= "\t\t<$name><![CDATA[$references]]></$name>\n";
							}
							else
							{
								$data .= "\t\t<$name>$references</$name>\n";
							}

						}else{
							$data .= "\t\t<$name></$name>\n";
						}
					}
					else if($name=='financial_information'){
						$new_fi = "";
						#fi
						$financial_information = $r[$name];
						$fi = unserialize(stripslashes($financial_information));
						$new_fi = '';
						foreach($fi['company'] as $k=>$f)
						{
							if($f && $fi['amount'][$k] && $fi['repayment'][$k])
								$new_fi .= "Company: $f, Loan Amount: {$fi['amount'][$k]}, Repayment: {$fi['repayment'][$k]}";
						}
						if(!empty($new_fi)){
							$financial_information = $new_fi;
							if( htmlspecialchars($financial_information) != $financial_information)
							{
								$data .= "\t\t<$name><![CDATA[$financial_information]]></$name>\n";
							}
							else
							{
								$data .= "\t\t<$name>$financial_information</$name>\n";
							}
						}else{
							$data .= "\t\t<$name></$name>\n";
						}
					}
					else if($name=='status'){
						if($r[$name] == "1"){
							$status = "Rejected (".showdate($r['status_date'], get_option('date_display_format' , '%d-%m-%Y')).")";
							$data .= "\t\t<$name>$status</$name>\n";
						}
						else
						{
							$sql = 
							"SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications WHERE borrower_id = b.id AND date > '{$r['date']}' ORDER BY date ASC LIMIT 1))
							FROM disbursements d 
							LEFT JOIN applications ap ON d.application_id = ap.id 
							LEFT JOIN borrowers_onlineapps b ON ap.borrower_id = b.id 
							WHERE d.date >= '{$r['date']}' AND ap.deleted = 0 AND 
							b.id = '{$r['borrower_id']}'
							";
							//echo $sql.'<br />';
							$loans_granted = $this->db->get_first($sql);
							if($loans_granted > 0){
								$status = "$loans_granted loan(s) granted";
								$data .= "\t\t<$name>$status</$name>\n";
							}
							else{
								$status = "";
								$data .= "\t\t<$name>$status</$name>\n";
							}
						}
					}
					else if($name=='reloan'){
						//if($r[$name]==)
						$reloan = 'No';
						if($r[$name]==0)
						{ 
							
							$data .= "\t\t<$name>$reloan</$name>\n";
						}
						else
						{
							
							$data .= "\t\t<$name>Yes</$name>\n";
						}

						/*ADDING TO BORROWER DETAILS IN ARRAY*/
							if($borrower_id!=0){
								#BORROWER VARIBALE ASSIGNED VALUE ABOVE
								foreach ($borrower as $key => $value) {
									if($borrower_id==$value['id']){
										$borrower_type = $value['borrower_type'];
										$country = $value['country'];
										$id_number = $value['id_number'];
										$annual_income = $value['annual_income'];
										$dob = $value['dob'];
										$address1 = $value['address1'];
										$address2 = $value['address2'];
										//$address2 = $value['borrower_type'];
										$pincode = $value['pincode'];
										$work_phone = $value['work_phone'];
										$home_phone = $value['home_phone'];
										$hand_phone = $value['hand_phone'];
										$sms_phone = $value['sms_phone'];
										$email = $value['email'];
										$company = $value['company'];
										$designation = $value['designation'];
										$home_status = $value['home_status'];
										$gender = $value['gender'];
										$marital_status = $value['marital_status'];
										$bank_account_number = $value['bank_account_number'];
										$giro_bank = $value['giro_bank'];
										$giro_bank_id = $value['giro_bank_id'];
										$giro_branch = $value['giro_branch'];
										$giro_account_number = $value['giro_account_number'];
										$site_company = $value['site_company'];
										$site_address = $value['site_address'];
										$site_phone = $value['site_address'];

										$data .= "\t\t<borrower_type>$borrower_type</borrower_type>\n"; 
										$data .= "\t\t<country>$country</country>\n"; 
										$data .= "\t\t<id_number>$id_number</id_number>\n"; 
										$data .= "\t\t<annual_income>$annual_income</annual_income>\n"; 
										$data .= "\t\t<dob>$dob</dob>\n"; 
										$data .= "\t\t<address1>$address1</address1>\n"; 
										$data .= "\t\t<address2>$address2</address2>\n"; 
										$data .= "\t\t<pincode>$pincode</pincode>\n"; 
										$data .= "\t\t<work_phone>$work_phone</work_phone>\n"; 
										$data .= "\t\t<home_phone>$home_phone</home_phone>\n"; 
										$data .= "\t\t<hand_phone>$hand_phone</hand_phone>\n"; 
										$data .= "\t\t<sms_phone>$sms_phone</sms_phone>\n"; 
										$data .= "\t\t<email>$email</email>\n"; 
										$data .= "\t\t<company>$company</company>\n"; 
										$data .= "\t\t<designation>$designation</designation>\n"; 
										$data .= "\t\t<home_status>$home_status</home_status>\n"; 
										$data .= "\t\t<gender>$gender</gender>\n"; 
										$data .= "\t\t<marital_status>$marital_status</marital_status>\n"; 
										$data .= "\t\t<bank_account_number>$bank_account_number</bank_account_number>\n"; 
										$data .= "\t\t<giro_bank>$giro_bank</giro_bank>\n"; 
										$data .= "\t\t<giro_bank_id>$giro_bank_id</giro_bank_id>\n"; 
										$data .= "\t\t<giro_branch>$giro_branch</giro_branch>\n"; 
										$data .= "\t\t<giro_account_number>$giro_account_number</giro_account_number>\n"; 
										$data .= "\t\t<site_company>$site_company</site_company>\n"; 
										$data .= "\t\t<site_address>$site_address</site_address>\n"; 
										$data .= "\t\t<site_phone>$site_phone</site_phone>\n"; 
									}
								}//END FOREACH
							}

						/*ADDING BORROWER DETAILS IN ARRAY ENDS HERE*/
					}
					else{
						if( htmlspecialchars($value) != $value)
						{
							$data .= "\t\t<$name><![CDATA[$value]]></$name>\n";
						}
						else
						{
							$data .= "\t\t<$name>$value</$name>\n";
						}
					}	

					
				}
				$data .= "\t</{$this->table}>\n";
				
				fwrite($fp , $data);
			}
			
			$data .= "</dataset>\n";
			fwrite($fp , $data);
			
			fclose($fp);
		}
		
		/*
			Excel format
			Use PHPExcel
		*/
		else if( $format == 'excel' )
		{
			$filename = 'export.xls';
			
			require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
			
			$als = array('');
			
			for($i = 0 ; $i < 26 ; $i++)
			{
				$als[] = chr(ord('A') + $i);
			}
			
			$excel = new PHPExcel();
			
			/*
			$objPHPExcel->getProperties()->setCreator("Omikron Technologies");
			$objPHPExcel->getProperties()->setLastModifiedBy("Omikron Technologies");
			$objPHPExcel->getProperties()->setTitle("Export File");
			$objPHPExcel->getProperties()->setSubject("Export File");
			$objPHPExcel->getProperties()->setDescription("Export File");
			*/
			
			$sheet = $excel->getActiveSheet();
			
			//Write the headings
			$labels = $this->get_export_field_labels();
			foreach($labels as $c => $label)
			{
				$cell = $als[$c/26].chr(ord('A') + $c%26) . '1';
				$sheet->setCellValue( $cell , $label);
			}
			
			//Color the header
			//Font color
			$excel->getActiveSheet()->getStyle('A1:AZ1')->getFont()->setBold(true);
			$excel->getActiveSheet()->getStyle('A1:AZ1')->getFont()->getColor()->setARGB('FF466B9E');
			
			//Background color
			$excel->getActiveSheet()->getStyle('A1:AZ1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('FFD5E9FF');
			
			//Freeze the toprow
			$excel->getActiveSheet()->freezePane('A2');
			
			//Print the Data
			//foreach($rset as $c => $row) 
			
			$c = 0;
			while($r = mysqli_fetch_assoc($result))
			{
				/*
					Note -  reform the row with the head_sort sequence - since the process_view_data if overridden may have added
					extra fields
				*/
				$d = 0;
				foreach($export_fields as $name => $prop)
				{
					$val = $r[$name];
					if($name=='references'){
						$references = $r[$name];
						$refs = unserialize(stripslashes($references));
						$new_refs = '';
						foreach($refs['name'] as $k=>$f)
						{
							if($f && $refs['contact'][$k] && $refs['relation'][$k])
								$new_refs .= "Name: $f, Contact: {$refs['contact'][$k]}, Relationship: {$refs['relation'][$k]}, ";
						}
						if(!empty($new_refs)){
							$new_refs = rtrim($new_refs,", ");
							$val = $new_refs;
							
						}else{
							$val = '';
						}
					}
					if($name=='financial_information'){
						$new_fi = "";
						#fi
						$financial_information = $r[$name];
						$fi = unserialize(stripslashes($financial_information));
						$new_fi = '';
						foreach($fi['company'] as $k=>$f)
						{
							if($f && $fi['amount'][$k] && $fi['repayment'][$k])
								$new_fi .= "Company: $f, Loan Amount: {$fi['amount'][$k]}, Repayment: {$fi['repayment'][$k]}";
						}
						if(!empty($new_fi)){
							$financial_information = $new_fi;
							$val = $financial_information;
						}else{
							$val = '';
						}
					}
					if($name=='status'){
						if($r[$name] == "1"){
							$status = "Rejected (".showdate($r['status_date'], get_option('date_display_format' , '%d-%m-%Y')).")";
							$val = $status;
						}
						else
						{
							$sql = 
							"SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications WHERE borrower_id = b.id AND date > '{$r['date']}' ORDER BY date ASC LIMIT 1))
							FROM disbursements d 
							LEFT JOIN applications ap ON d.application_id = ap.id 
							LEFT JOIN borrowers_onlineapps b ON ap.borrower_id = b.id 
							WHERE d.date >= '{$r['date']}' AND ap.deleted = 0 AND 
							b.id = '{$r['borrower_id']}'
							";
							//echo $sql.'<br />';
							$loans_granted = $this->db->get_first($sql);
							if($loans_granted > 0){
								$status = "$loans_granted loan(s) granted";
								$val = $status;
							}
							else{
								$status = "";
								$val = $status;
							}
						}
					}
					if($name=='reloan'){
						//if($r[$name]==)
						$reloan = 'No';
						if($r[$name]==0)
							{ 
								$val = $reloan; }
						else
						{
							$val = 'Yes'; 
						}
						
					}	

					
					$cell = $als[$d/26] . chr(ord('A') + $d%26) . ($c+2);
					
					$sheet->setCellValue( $cell , $val);
					
					$d++;
				}
				$c++;
			}
			
			$objWriter = PHPExcel_IOFactory::createWriter($excel , 'Excel5');
			$objWriter->save($tmp);
		}
		
		/*
			PDF Export - uses fpdf + scripts from www.fpdf.org
		*/
		else if($format == 'pdf')
		{
			$filename = 'export.pdf';
			
			require_once(BASEPATH.'lib/tcpdf/tcpdf.php');
			
			// create new PDF document
			$pdf = new TCPDF(PDF_PAGE_ORIENTATION , PDF_UNIT , PDF_PAGE_FORMAT , true , 'UTF-8' , false);
			
			// set document information
			$pdf->SetCreator(get_option('application_title'));
			
			$pdf->SetTitle('Data Export');
			$pdf->SetAuthor( get_option('application_title') );
	
			$pdf->SetSubject('Export to PDF');
			$pdf->SetKeywords('Data Export, PDF , Omikron Technologies');
			
			// set default header data
			//$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 048', PDF_HEADER_STRING);
			
			// set header and footer fonts
			//$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			//$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
			
			// remove default header/footer
			$pdf->setPrintHeader(false);
			$pdf->setPrintFooter(false);
			
			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
			
			//set margins
			$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
			
			//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			//$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
			
			//set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
			
			//set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
			
			//set some language-dependent strings
			$pdf->setLanguageArray($l);
			
			// ---------------------------------------------------------
			
			// set font
			$pdf->SetFont('helvetica', 'B', 10);
			
			// add a page
			$pdf->AddPage();
			
			$pdf->Write(0 , 'Data Export' , '' , 0 , 'L' , true , 0 , false , false , 0);
			
			$pdf->SetFont('helvetica', '', 8);
			
			
			//Prepare the html 
			$html = '<table border="1" cellpadding="2">';
			
			#Print the heading
			$html .= '<tr><td><b>' . implode('</b></td><td><b>' , $this->get_export_field_labels()) . '</b></td></tr>';
			
			while($r = mysqli_fetch_assoc($result))
			{
				$html .= '<tr>';
				
				foreach($r as $field => $value)
				{
					//$html .= "<td>$value</td>\n";
					if($name=='references'){
						$references = $r[$name];
						$refs = unserialize(stripslashes($references));
						$new_refs = '';
						foreach($refs['name'] as $k=>$f)
						{
							if($f && $refs['contact'][$k] && $refs['relation'][$k])
								$new_refs .= "Name: $f, Contact: {$refs['contact'][$k]}, Relationship: {$refs['relation'][$k]}, ";
						}
						if(!empty($new_refs)){
							$new_refs = rtrim($new_refs,", ");
							$references = $new_refs;
							$html .= "<td>" . htmlspecialchars( $references ) . "</td>\n";
						}else{
							$html .= "<td></td>\n";
						}
					}
					else if($name=='financial_information'){
						$new_fi = "";
						#fi
						$financial_information = $r[$name];
						$fi = unserialize(stripslashes($financial_information));
						$new_fi = '';
						foreach($fi['company'] as $k=>$f)
						{
							if($f && $fi['amount'][$k] && $fi['repayment'][$k])
								$new_fi .= "Company: $f, Loan Amount: {$fi['amount'][$k]}, Repayment: {$fi['repayment'][$k]}";
						}
						if(!empty($new_fi)){
							$financial_information = $new_fi;
							$html .= "<td>" . htmlspecialchars( $financial_information ) . "</td>\n";
						}else{
							$html .= "<td></td>\n";
						}
					}
					else if($name=='status'){
						if($r[$name] == "1"){
							$status = "Rejected (".showdate($r['status_date'], get_option('date_display_format' , '%d-%m-%Y')).")";
							$html .= "<td>" . htmlspecialchars( $status ) . "</td>\n";
						}
						else
						{
							$sql = 
							"SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications WHERE borrower_id = b.id AND date > '{$r['date']}' ORDER BY date ASC LIMIT 1))
							FROM disbursements d 
							LEFT JOIN applications ap ON d.application_id = ap.id 
							LEFT JOIN borrowers_onlineapps b ON ap.borrower_id = b.id 
							WHERE d.date >= '{$r['date']}' AND ap.deleted = 0 AND 
							b.id = '{$r['borrower_id']}'
							";
							//echo $sql.'<br />';
							$loans_granted = $this->db->get_first($sql);
							if($loans_granted > 0){
								$status = "$loans_granted loan(s) granted";
								$html .= "<td>" . htmlspecialchars( $status ) . "</td>\n";
							}
							else{
								$status = "";
								$html .= "<td>" . htmlspecialchars( $status ) . "</td>\n";
							}
						}
					}
					else if($name=='reloan'){
						//if($r[$name]==)
						$reloan = 'No';
						if($r[$name]==0)
							{ 
								$html .= "<td>" . htmlspecialchars( $reloan ) . "</td>\n";
							}
						else
						{
							$html .= "<td>Yes</td>\n";
						}
						
					}
					else{
						$html .= "<td>" . htmlspecialchars( $r[$name] ) . "</td>\n";
					}
				}
				
				$html .= '</tr>';
			}
			$html .= "</table>\n";
			
			$pdf->writeHTML($html , true, false, false, false, '');
			
			//Save pdf to file
			$pdf->Output($tmp , 'F');
		}
		
		//Now check for compression
		$compression = P('compression');
		$compress_formats = array('zip' => 'zip' , 'gz' => 'gz' , 'rar' => 'rar' , 'bzip' => 'bzip');
		if($compression != 'none')
		{
			/*
				Compress the export file
			*/
			
			$this->load->helper('archive');
			$func = $compression.'_compress';
			$new_file = $export_file.'.'.$compress_formats[$compression];
			
			$func($export_file , $new_file , $filename);
			
			$tmp = $new_file;
			$filename = pathinfo($new_file , PATHINFO_BASENAME);
		}
		
		$this->load->helper('download');
		
		#Send for download
		download_file($tmp , $filename);
	}
	/*CUSTOM CSV DOWNLOAD END*/

	
	function create()
	{
		redirect("https://staging.sivren.org");
		redirect(site_url("oapp/index_fastmoney"));
		//print_r($_POST);
		if(P('submit') == "Submit")
		{
			if(!P('date'))
				flash_message("error", "Date required");
			if(!P('amount'))
				flash_message("error", "Loan amount required");
			if(!P('borrower1_name'))
				flash_message("error", "Customer Name required");
			if(!P('customer_source'))
				flash_message("error", "Customer Source required");
			if(!P('borrower1_gender'))
				flash_message("error", "Customer Gender required");
			if(!P('borrower1_uid'))
				flash_message("error", "Customer ID Number required");
			if(!P('borrower1_identification_type_id'))
				flash_message("error", "Customer ID Type required");
			if(!P('borrower1_address1'))
				flash_message("error", "Customer Address required");
			if(!P('borrower1_hand_phone'))
				flash_message("error", "Customer Hand Phone required");
			if(!P('borrower1_country_id'))
				flash_message("error", "Customer nationality required");
			if(!P('borrower1_dob'))
				flash_message("error", "Customer DOB required");
			if(!P('borrower1_marital_status'))
				flash_message("error", "Customer Marital Status required");

			if(!count($_SESSION['app_messages']['error']))
			{
				$insert_fields = array(
					'borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'pincode', 'company', 'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 
					'bank_account_number', 'home_status', 'home_status_others', 'giro_bank', 'giro_branch',  
					'gender', 'marital_status', 
					);
				#Insert values for borrowers_onlineapps
				$update_values = array();
				foreach($insert_fields as $f)
				{
					if($f == 'dob') $v = $insert_values[] = iso_date(P("borrower1_".$f), get_option('date_input_format' , '%d-%m-%Y') );
					else if($f == "borrower_type_id") $v = $insert_values[] = "1";
					else $v = $insert_values[] = $this->db->mres(P("borrower1_".$f));
					
					$update_values[] = $f." = '$v'";
				}
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);
				
				$sql = "INSERT INTO borrowers_onlineapps($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
				if($this->db->query($sql))
					$borrower_id = $this->db->get_first("SELECT id FROM borrowers_onlineapps WHERE uid = '".$this->db->mres(P('borrower1_uid'))."'");
				else
					die("Could not create borrower entry - ".$this->db->error_message());

				if(P('surety1_uid'))
				{
					$insert_fields = array();
					$insert_values = array();
					$update_values = array();

					$insert_fields = array(
					'borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'pincode', 'company', 'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 
					'bank_account_number', 'home_status', 'home_status_others', 'gender', 'marital_status'
					);
					#Insert values for borrowers_onlineapps
					$update_values = array();
					foreach($insert_fields as $f)
					{
						if($f == 'dob') $v = $insert_values[] = iso_date(P("surety1_".$f), get_option('date_input_format' , '%d-%m-%Y') );
						else if($f == "borrower_type_id") $v = $insert_values[] = "1";
						else $v = $insert_values[] = $this->db->mres(P("surety1_".$f));
						
						$update_values[] = $f." = '$v'";
					}
					$insert_fields = implode(", ", $insert_fields);
					$insert_values = "'".implode("', '", $insert_values)."'";
					$update_values = implode(", ", $update_values);
					
					$sql = "INSERT INTO borrowers_onlineapps($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";

					if($this->db->query($sql))
						$surety_id = $this->db->get_first("SELECT id FROM borrowers_onlineapps WHERE uid = '".$this->db->mres(P('surety1_uid'))."'");
					else
						die("Could not create surety entry - ".$this->db->error_message());
				}

				$date = $this->db->mres(iso_date(P('date'), get_option('date_input_format' , '%d-%m-%Y')));
				$amount = $this->db->mres(P('amount'));
				$reloan = $this->db->mres(P('reloan'));
				$customer_source = $this->db->mres(P('customer_source'));
				$references = $this->db->mres(serialize(array('name' => $_POST['reference_name'], 'contact' => $_POST['reference_contact'], 'relation' => $_POST['reference_relation'])));
				$fi = $this->db->mres(serialize(array('company' => $_POST['fi_company'], 'amount' => $_POST['fi_amount'], 'repayment' => $_POST['fi_repayment'])));
				// print_r($references);
				// die();
				$online_application_fastmoney_data = array(
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'surety_id' => $surety_id,
					'amount' => $amount, 
					'references' => $references, 
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'reloan' => $reloan, 
				);
				if($this->db->insert("online_applications", $online_application_fastmoney_data))
				{
					flash_message("success", "Online Application created successfully.");
					redirect(site_url("online_application_fastmoney/create"));
				}
				else
				{
					die("Could not create Application - ".$this->db->error_message());
				}
			}
		}

		die($this->load->view("online_application_fastmoney", $data, true));
	}

	function edit()
	{
		$edit_id = $_GET['id'];
		redirect(site_url("oapp/edit_fastmoney?id=$edit_id"));
		exit;
	}

	function process_view_data()
	{
		foreach($this->rset as &$row)
		{
			$new_fi = $new_refs = "";
			
			#fi
			$financial_information = $row['financial_information'];
			$fi = unserialize(stripslashes($financial_information));
			foreach($fi['company'] as $k=>$f)
			{
				if($f && $fi['amount'][$k] && $fi['repayment'][$k])
					$new_fi .= "Company: $f, Loan Amount: {$fi['amount'][$k]}, Repayment: {$fi['repayment'][$k]}<br />";
			}
			$row['financial_information'] = $new_fi;

			#refs
			$references = $row['references'];
			$refs = unserialize(stripslashes($references));
			//print_r($refs);
			foreach($refs['name'] as $k=>$f)
			{
				if($f && $refs['contact'][$k] && $refs['relation'][$k])
					$new_refs .= "Name: $f, Contact: {$refs['contact'][$k]}, Relationship: {$refs['relation'][$k]}<br />";
			}
			$row['references'] = $new_refs;


			if($row['status'] == "1")
				$row['status'] = "<span class='redtext'>Rejected (".showdate($row['status_date'], get_option('date_display_format' , '%d-%m-%Y')).")</span>";
			else
			{
				$sql = 
				"SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications WHERE borrower_id = b.id AND date > '{$row['date']}' ORDER BY date ASC LIMIT 1))
				FROM disbursements d 
				LEFT JOIN applications ap ON d.application_id = ap.id 
				LEFT JOIN borrowers_onlineapps b ON ap.borrower_id = b.id 
				WHERE d.date >= '{$row['date']}' AND ap.deleted = 0 AND 
				b.id = '{$row['borrower_id']}'
				";
				//echo $sql.'<br />';
				$loans_granted = $this->db->get_first($sql);
				if($loans_granted > 0)
					$row['status'] = "<span class='greentext'>$loans_granted loan(s) granted</span>";
				else
					$row['status'] = "";
			}
		}
		
		$this->__call('process_view_data');
	}

	function reject($id)
	{
		if($this->db->query("UPDATE online_applications SET status = '1', status_date = CURDATE() WHERE id = '$id'"))
		{
			flash_message("success", "Application rejected successfully.");
			goback();
		}
	}

	function print_pdf_fastmoney($id)
	{
		$sql = 
		"SELECT oa.*, 
		b.monthly_income as monthly_income,
		b.2nd_monthly_income as monthly_income_second,
		b.3rd_monthly_income as monthly_income_third,
		b.name as borrower, b.gender as b_gender, b.dob as b_dob, cb.name as b_citizenship, b.uid as b_uid, b.email as b_email, b.marital_status as b_marital_status, b.bank_account_number as b_bank_account_number, b.designation as b_designation, b.hand_phone as b_hand_phone, b.sms_phone as b_sms_phone, b.annual_income as b_annual_income, 
		b.address1 as b_home_address, b.home_status as b_home_status, b.home_phone as b_home_phone, 
		b.company as b_company, b.address2 as b_address2, b.work_phone as b_work_phone, b.site_company as b_site_company, b.site_address as b_site_address, b.site_phone as b_site_phone, 
		
		s.name as surety, s.gender as s_gender, s.dob as s_dob, cb.name as s_citizenship, s.uid as s_uid, s.email as s_email, s.marital_status as s_marital_status, s.bank_account_number as s_bank_account_number, s.designation as s_designation, s.hand_phone as s_hand_phone, s.sms_phone as s_sms_phone, s.annual_income as s_annual_income, 
		s.address1 as s_home_address, s.home_status as s_home_status, s.home_phone as s_home_phone, 
		s.company as s_company, s.address2 as s_address2, s.work_phone as s_work_phone, s.site_company as s_site_company, s.site_address as s_site_address, s.site_phone as s_site_phone 
		FROM online_applications oa 
		LEFT JOIN borrowers_onlineapps b ON oa.borrower_id = b.id 
		LEFT JOIN countries cb ON cb.id = b.country_id 
		LEFT JOIN borrowers_onlineapps s ON oa.surety_id = s.id 
		LEFT JOIN countries cs ON cs.id = s.country_id 
		WHERE oa.id = '$id'";
		$result = $this->db->query($sql);

		$r = mysqli_fetch_assoc($result);

		if($r['reloan'] == "1")
			$r['reloan'] = "Yes";
		else
			$r['reloan'] = "No";

		$new_fi = $new_refs = "";
		
		#fi
		$financial_information = $r['financial_information'];
		$fi = unserialize(stripslashes($financial_information));
		foreach($fi['company'] as $k=>$f)
		{
			if($f && $fi['amount'][$k] && $fi['repayment'][$k])
				$new_fi .= "Company: $f, Loan Amount: {$fi['amount'][$k]}, Repayment: {$fi['repayment'][$k]}<br />";
		}
		$r['financial_information'] = $new_fi;

		#refs
		$references = $r['references'];
		$refs = unserialize(stripslashes($references));
		//print_r($refs);
		foreach($refs['name'] as $k=>$f)
		{
			if($f && $refs['contact'][$k] && $refs['relation'][$k])
				$new_refs .= "Name: $f, Contact: {$refs['contact'][$k]}, Relationship: {$refs['relation'][$k]}<br />";
		}
		$r['references'] = $new_refs;

		if($r['status'] == "1")
			$r['status'] = "<span class='redtext'>Rejected (".showdate($r['status_date'], get_option('date_display_format' , '%d-%m-%Y')).")</span>";
		else
		{
			$sql = 
			"SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications WHERE borrower_id = b.id AND date > '{$r['date']}' ORDER BY date ASC LIMIT 1))
			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers_onlineapps b ON ap.borrower_id = b.id 
			WHERE d.date >= '{$r['date']}' AND ap.deleted = 0 AND 
			b.id = '{$r['borrower_id']}'
			";
			//echo $sql.'<br />';
			$loans_granted = $this->db->get_first($sql);
			if($loans_granted > 0)
				$r['status'] = "<span class='greentext'>$loans_granted loan(s) granted</span>";
			else
				$r['status'] = "";
		}

		$r['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y'));
		$r['b_dob'] = showdate($r['b_dob'], get_option('date_display_format' , '%d-%m-%Y'));
		$r['s_dob'] = showdate($r['s_dob'], get_option('date_display_format' , '%d-%m-%Y'));

		// $text = "
		// Date: {$r['date']}<br />
		// Loan Amount: {$r['amount']}<br />
		// Reloan?: {$r['reloan']}<br />
		// Application Status: {$r['status']}<br /><br />

		// Customer: {$r['borrower']}<br />
		// Customer UID: {$r['b_uid']}<br /><br />";

		if($r['references']) $text .= "References: <br /> {$r['references']}";
		if($r['financial_information']) $text .= "Financial Info: <br /> {$r['financial_information']}";

		//print_r($r);
		//echo $text;
		//die();


		$html = $this->load->view("pdf/online_application_fastmoney_fastmoney", $r, true);
		$destination = "files/online_application_fastmoney/{$id}.pdf";
		// echo $html; die;
		load_helper("mpdf");
		mpdf ($destination, $html, 'I');
		exit();
	}

	function print_pdf($id)
	{
		$sql = 
		"SELECT oa.*, 
		b.country as country,
				b.monthly_income as monthly_income1,
		b.2nd_monthly_income as monthly_income2,
		b.3rd_monthly_income as monthly_income3,
		TIMESTAMPDIFF(YEAR, b.dob, CURDATE()) AS age,
		b.name as borrower, b.gender as b_gender, b.dob as b_dob, cb.name as b_citizenship, b.uid as b_uid, b.email as b_email, b.marital_status as b_marital_status, b.bank_account_number as b_bank_account_number, b.designation as b_designation, b.hand_phone as b_hand_phone, b.sms_phone as b_sms_phone, b.annual_income as b_annual_income, 
		b.address1 as b_home_address, b.home_status as b_home_status, b.home_phone as b_home_phone, 
		b.company as b_company, b.address2 as b_address2, b.work_phone as b_work_phone, b.site_company as b_site_company, b.site_address as b_site_address, b.site_phone as b_site_phone, b.mobile as b_mobile,b.regadd as b_regadd,
		
		s.name as surety, s.gender as s_gender, s.dob as s_dob, cb.name as s_citizenship, s.uid as s_uid, s.email as s_email, s.marital_status as s_marital_status, s.bank_account_number as s_bank_account_number, s.designation as s_designation, s.hand_phone as s_hand_phone, s.sms_phone as s_sms_phone, s.annual_income as s_annual_income, 
		s.address1 as s_home_address, s.home_status as s_home_status, s.home_phone as s_home_phone, 
		s.company as s_company, s.address2 as s_address2, s.work_phone as s_work_phone, s.site_company as s_site_company, s.site_address as s_site_address, s.site_phone as s_site_phone 
		FROM online_applications oa 
		LEFT JOIN borrowers_onlineapps b ON oa.borrower_id = b.id 
		LEFT JOIN countries cb ON cb.id = b.country_id 
		LEFT JOIN borrowers_onlineapps s ON oa.surety_id = s.id 
		LEFT JOIN countries cs ON cs.id = s.country_id 
		WHERE oa.id = '$id'";
		$result = $this->db->query($sql);

		$r = mysqli_fetch_assoc($result);

		if($r['reloan'] == "1")
			$r['reloan'] = "Yes";
		else
			$r['reloan'] = "No";

		$new_fi = $new_refs = "";
		
		#fi
		$financial_information = $r['financial_information'];
		$fi = unserialize(stripslashes($financial_information));
		foreach($fi['company'] as $k=>$f)
		{
			if($f && $fi['amount'][$k] && $fi['repayment'][$k])
				$new_fi .= "Company: $f, Loan Amount: {$fi['amount'][$k]}, Repayment: {$fi['repayment'][$k]}<br />";
		}
		$r['financial_information'] = $new_fi;

		#refs
		$references = $r['references'];
		$refs = unserialize(stripslashes($references));
		//print_r($refs);
		foreach($refs['name'] as $k=>$f)
		{
			if($f && $refs['contact'][$k] && $refs['relation'][$k])
				$new_refs .= "Name: $f, Contact: {$refs['contact'][$k]}, Relationship: {$refs['relation'][$k]}<br />";
		}
		$r['references'] = $new_refs;

		if($r['status'] == "1")
			$r['status'] = "<span class='redtext'>Rejected (".showdate($r['status_date'], get_option('date_display_format' , '%d-%m-%Y')).")</span>";
		else
		{
			$sql = 
			"SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications WHERE borrower_id = b.id AND date > '{$r['date']}' ORDER BY date ASC LIMIT 1))
			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers_onlineapps b ON ap.borrower_id = b.id 
			WHERE d.date >= '{$r['date']}' AND ap.deleted = 0 AND 
			b.id = '{$r['borrower_id']}'
			";
			//echo $sql.'<br />';
			$loans_granted = $this->db->get_first($sql);
			if($loans_granted > 0)
				$r['status'] = "<span class='greentext'>$loans_granted loan(s) granted</span>";
			else
				$r['status'] = "";
		}

		$r['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y'));
		$r['b_dob'] = showdate($r['b_dob'], get_option('date_display_format' , '%d-%m-%Y'));
		$r['s_dob'] = showdate($r['s_dob'], get_option('date_display_format' , '%d-%m-%Y'));

		// $text = "
		// Date: {$r['date']}<br />
		// Loan Amount: {$r['amount']}<br />
		// Reloan?: {$r['reloan']}<br />
		// Application Status: {$r['status']}<br /><br />

		// Customer: {$r['borrower']}<br />
		// Customer UID: {$r['b_uid']}<br /><br />";

		if($r['references']) $text .= "References: <br /> {$r['references']}";
		if($r['financial_information']) $text .= "Financial Info: <br /> {$r['financial_information']}";

		//print_r($r);
		//echo $text;
		//die();


		$html = $this->load->view("pdf/online_application_fastmoney", $r, true);
		$destination = "files/online_application_fastmoney/{$id}.pdf";
		// echo $html; die;
		load_helper("mpdf");
		mpdf ($destination, $html, 'I');
		exit();
	}
}
//End
