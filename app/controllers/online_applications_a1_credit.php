<?php

class online_applications_a1_credit extends form
{
 
	function __construct()
	{
		parent::form('online_applications_a1_credit');
		load_helper("loan");
		
		define('AJAX', false);
		
		$message_original = session_get('message');
		$message = "<ul class='message_success'> <li> $message_original  </li> </ul>";
		if ($message_original != '') {
			//flash_message("success", $message);
		?>
		<script>
			
		
			window.onload = function(e){ 
			    console.log("loaded");
			    document.getElementById('session_message').innerHTML = "<?php echo $message;?>";
			}

		</script>

		<?php

		}

		session_set('message','');



		
					
		//$this->toolbar_buttons['create'] = array('label' => '+ Add New' , 'link' => 'online_application/create');

		$this->toolbar_buttons['create'] = array('label' => '+ Add New' , 'link' => 'oapp/home_a1');

		/*
		$this->toolbar_buttons['create2'] = array('label' => 'PENDING' , 'link' => 'oapp/filter/0');
	$this->toolbar_buttons['create3'] = array('label' => 'REJECTED' , 'link' => 'oapp/filter/1');
		$this->toolbar_buttons['create4'] = array('label' => 'CANCELLED' , 'link' => 'oapp/filter/3');
		$this->toolbar_buttons['create5'] = array('label' => 'APPROVED' , 'link' => 'oapp/filter/2');
		$this->toolbar_buttons['create1'] = array('label' => 'EXPIRED' , 'link' => 'oapp/filter/4'); */

		
		$this->context_menu['edit'] = '';
		$this->context_menu['Edit'] = array('label' => 'Edit', 'link' => 'oapp/index_a1/{id}');

		$roles = session_get('role_label');

		if(strpos($roles, "admin") !== false || session_get('username') == "root" || $this->access->get_permission("online_applications_a1_credit", "a1_assign_officer"))
		{
			$this->bulk_action['a1_assign_officer'] = array(
				'label' => 'Assign Officer' ,
				'form' => array(
					'name_of_recommending_officer' => array(
						'type'=>'dropdown', 
						'dropdowndata'=>array('', 'recommending_officer', 'id', 'officer_name', 'officer_name'),
						'buttons' => array(), 
					),
					'name_of_approving_officer' => array(
						'type'=>'dropdown', 
						'dropdowndata'=>array('', 'approving_officer', 'id', 'officer_name', 'officer_name'),
						'buttons' => array(), 
					),
					'customer_type' => array(
						'type'=>'dropdown', 
						'dropdowndata'=>array('', 'customer_type', 'id', 'customer_type', 'customer_type'),
						'buttons' => array(), 
					),
					
					'remarks' => array(
						'type'=>'dropdown', 
						'dropdowndata'=>array('', 'remarks', 'id', 'remarks', 'remarks'),
						'buttons' => array(), 
					),
				)
			);
		}

		/*$this->context_menu['pending'] = array('label' => 'Pending Application', 'link' => 'oapp/pending/{id}');

		$this->context_menu['reject'] = array('label' => 'Reject Application', 'link' => 'oapp/reject/{id}');

		$this->context_menu['cancel'] = array('label' => 'Cancel Application', 'link' => 'oapp/cancel/{id}');*/

		$this->context_menu['print_pdf'] = array('label' => 'Print', 'link' => 'oapp/print_pdf_a1/{id}');
		$date = date("Y-m-d");
		$view_fields = array(
							'borrower_id' => array('class' => 'b_id'), 
							'date' => array('class' => 'auto', 'type'=>'date'), 
							'borrower' , 
							/*'surety' => array('link'=>'borrower/detailed_view/{surety_id}'), 
							'agent',
							'references_val', */
							'financial_information', 
							'amount' => array('class' => 'auto'	), 
							'status', 
							'reloan' => array('class' => 'auto', 'type'=>'boolean'), 
							);
		$this->set_view_fields($view_fields);
		/*****************************************************/ 
			

			$loanstatus = '';
			if(isset($_REQUEST['loanstatus']) && $_REQUEST['loanstatus']!=''){
				$loanstatus = $_REQUEST['loanstatus'];
			}
			$qry = "1=1";
			if($loanstatus!=''){
				$qry = "op.status=$loanstatus";
			}

			//1. INSERT IN TABLE IF DATE HAS CHANGED
			$exp_qry = $this->db->get_first("SELECT COUNT(status) as formstatus FROM online_applications_a1_credit where DATE(created_at)!='$date' and status=0");
			if($exp_qry>0){
				//$this->db->query("UPDATE online_applications_a1_credit SET status=4, status_date= Now(), updated_at=Now() WHERE DATE(created_at)!='$date' AND status=0");
			}
			//1. CHECK IF THE PAGE IS LOADED FOR THE FIRST TIME AND NO QUERY STRING IS USED
			//2. $_REQUEST['grps'] -> This means, when advance search button is clicked then it uses grps query string to perform search
			//3. $_REQUEST['dropdown'] -> date search
			if(!isset($_REQUEST['grps']) && !isset($_REQUEST['dropdown']))
			{	//die('status='.$loanstatus);
				$qry .= " AND DATE(op.date)='$date'";
			}
		/*****************************************************/ 
		//print_r($qry);

		$this->view_code = array(
								'select' => array(
												'op.*',
												'borrower' => 'b.name', 
												'surety' => 's.name', 
												'agent' => 'a.name'
												) ,
									
								'from' => "online_applications_a1_credit op ",
								'master' => 'op', 
								'join' => array(
									'borrowers_a1_credit b ON op.borrower_id=b.id', 
									'borrowers_a1_credit s ON op.surety_id=s.id', 
									'agents a ON op.agent_id=a.id',
									), 
								'where' => array("$qry"),
								);
	}

	function a1_assign_officer($params)
	{
		
		$ids = $_POST['id'];

		$recommending_officer_id = P('name_of_recommending_officer');
		$approving_officer_id = P('name_of_approving_officer');
		$remarks_id = P('remarks');
		$customer_type_id = P('customer_type');

		if(!count($ids))
		{
			flash_message("error", "No Entries Selected.");
			goback();
		}
		elseif(!$recommending_officer_id)
		{
			flash_message("error", "No Recommending Officer Selected.");
			goback();
		} 
		elseif(!$approving_officer_id)
		{
			flash_message("error", "No Approving Officer Selected.");
			goback();
		} 
		elseif(!$remarks_id) 
		{
			flash_message("error", "No Remarks Selected.");
			goback();
		}
		elseif(!$customer_type_id) 
		{
			flash_message("error", "No Customer Type Selected.");
			goback();
		}
		
		else
		{
			$original_ids = $ids;
			$ids_original = "'" . implode("', '", $ids) . "'";
            /*$sql = "select borrower_id from online_applications_a1_credit where id in ($ids)";
        	$result = $this->db->query($sql);

            $res = array();
        	while($r = mysqli_fetch_assoc($result))
			{
				print_r($r['borrower_id']);
				array_push($res, $r['borrower_id']);
				//exit;				
			}
			$ids_original = "'" . implode("', '", $res) . "'";*/


			$sql_1 = "UPDATE online_applications_a1_credit SET remarks_id = '$remarks_id'  WHERE id IN ($ids_original)";
			$sql_2 = "UPDATE online_applications_a1_credit SET recommend_officer_id = '$recommending_officer_id' WHERE id IN ($ids_original)";
			$sql_3 = "UPDATE online_applications_a1_credit SET approve_officer_id = '$approving_officer_id' WHERE id IN ($ids_original)";
			$sql_4 = "UPDATE online_applications_a1_credit SET customer_type_id = '$customer_type_id' WHERE id IN ($ids_original)";


			//flash_message("success", $sql_1);
			//flash_message("success", $sql_2);
			//flash_message("success", $sql_3);
			//$vt_user_id = $this->db->get_first("SELECT vt_user_id FROM agents WHERE id = '$agent_id'");
			//print_r($sql);
			//exit;
			//$query = "SET SQL_SAFE_UPDATES = 0";

			///$this->db->query($query);

			if($this->db->query($sql_1) && $this->db->query($sql_2) && $this->db->query($sql_3) && $this->db->query($sql_4))
			{ 
				//$query = "SET SQL_SAFE_UPDATES = 1";

			$this->db->query($query);
				flash_message("Officers & Remarks Assigned Successfully.");
				goback();
			}
			else
			{
				flash_message("error", "Failed to assign officers and remarks. - UPDATE online_applications_a1_credit SET remarks_id = '
				$remarks_id' , $recommending_officer_id' , approve_officer_id = '$approving_officer_id'  WHERE id IN ($ids)");
				goback();
			}
		}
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
				FROM borrowers b 
				LEFT JOIN borrower_types bt ON b.borrower_type_id = bt.id
				LEFT JOIN countries c ON b.country_id = c.id where b.id in (SELECT borrower_id from online_applications_a1_credit)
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
			$references_val_find_max = $find_max['references_val'];
			$refs_max= unserialize(stripslashes($references_val_find_max));
			$trimmedreferences_valArray =count(array_filter($refs_max['name']));
			$count_refer[]=$trimmedreferences_valArray;			
			
			$financial_information_find_max = $find_max['financial_information'];
			$financial_information_max = unserialize(stripslashes($financial_information_find_max));
			
			$trimmedFinArray =count(array_filter($financial_information_max['moneylender']));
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
				$financial_data.="Financial Information loandate ".$fin.",";
				$financial_data .="Financial Information moneylender ".$fin.",";
				$financial_data .="Financial Information loanamount ".$fin.",";
				$financial_data .="Financial Information paymode ".$fin.",";
				$financial_data .="Financial Information outstanding_loan ".$fin.",";
			}
			
			
			$data = implode($glue , $this->get_export_field_labels()).",";
			$data_add = $reference_data .$financial_data;
			
			$data =str_ireplace("references_val,Financial Information,",$data_add,$data);
				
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
					//if(($name!='references_val')&&($name!='financial_information'))	$row[] = '"' . $val . '"';
				
					
					
					if($name=='references_val')
					{
						$references_val = $r[$name];
						$refs = unserialize(stripslashes($references_val));
							
						foreach($refs['name'] as $k=>$f)
						{
						
								
								if($f && $refs['contact'][$k] )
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
							$references_val = $new_refs;
							$row[count($row)-1] = '"' . $references_val . '"';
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
						foreach($fi['moneylender'] as $kfi=>$fina)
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
							"SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications_a1_credit WHERE borrower_id = b.id AND date > '{$r['date']}' ORDER BY date ASC LIMIT 1))
							FROM disbursements d 
							LEFT JOIN applications ap ON d.application_id = ap.id 
							LEFT JOIN borrowers b ON ap.borrower_id = b.id 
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
						if($name=='references_val'){
						$references_val = $r[$name];
						$refs = unserialize(stripslashes($references_val));
						$new_refs = '';
						foreach($refs['name'] as $k=>$f)
						{
							if($f && $refs['contact'][$k] ){
								$relation_1 = $refs['reference_relation_1'][$k] == 'Select'  ? 
									$refs['reference_relation_2'][$k] : $refs['reference_relation_1'][$k];
								$new_refs .= "Name: $f, Contact: {$refs['contact'][$k]}, Relationship: {$refs['relation'][$k]}  <br />";
							}
						}
						if(!empty($new_refs)){
							$new_refs = rtrim($new_refs,", ");
							$references_val = $new_refs;
							$references_val = str_replace("\t" , "\\t" , $references_val );
							$row[count($row)-1] = '"' . $references_val . '"';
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
						foreach($fi['moneylender'] as $k=>$f)
						{
							//if($f && $fi['amount'][$k] && $fi['repayment'][$k])
								//$new_fi .= "Company: $f, Loan Amount: {$fi['amount'][$k]}, Repayment: {$fi['repayment'][$k]}";

								if($f && $fi['moneylender'][$k] && $fi['loanamount'][$k])
				$new_fi .= " 
							Money Lender:  {$fi['moneylender'][$k]},
							Loan Amount: {$fi['loanamount'][$k]},
											";
											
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
							"SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications_a1_credit WHERE borrower_id = b.id AND date > '{$r['date']}' ORDER BY date ASC LIMIT 1))
							FROM disbursements d 
							LEFT JOIN applications ap ON d.application_id = ap.id 
							LEFT JOIN borrowers b ON ap.borrower_id = b.id 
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

					if($name=='references_val'){
						$references_val = $r[$name];
						$refs = unserialize(stripslashes($references_val));
						$new_refs = '';
						foreach($refs['name'] as $k=>$f)
						{
							if($f && $refs['contact'][$k] ) {
								$relation_1 = $refs['reference_relation_1'][$k] == 'Select'  ? 
									$refs['reference_relation_2'][$k] : $refs['reference_relation_1'][$k]; 
								$new_refs .= "Name: $f, Contact: {$refs['contact'][$k]}, Relationship: {$refs['relation'][$k]}";
							}
						}
						if(!empty($new_refs)){
							$new_refs = rtrim($new_refs,", ");
							$references_val = $new_refs;
							$html .= "<td>" . htmlspecialchars( $references_val ) . "</td>\n";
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
						foreach($fi['moneylender'] as $k=>$f)
						{
							//if($f && $fi['amount'][$k] && $fi['repayment'][$k])
								//$new_fi .= "Company: $f, Loan Amount: {$fi['amount'][$k]}, Repayment: {$fi['repayment'][$k]}";
							if($f && $fi['moneylender'][$k] && $fi['loanamount'][$k])
				$new_fi .= " 
							Money Lender:  {$fi['moneylender'][$k]},
							Loan Amount: {$fi['loanamount'][$k]},
											";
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
							"SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications_a1_credit WHERE borrower_id = b.id AND date > '{$r['date']}' ORDER BY date ASC LIMIT 1))
							FROM disbursements d 
							LEFT JOIN applications ap ON d.application_id = ap.id 
							LEFT JOIN borrowers b ON ap.borrower_id = b.id 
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
					if($name=='references_val'){
						$references_val = $r[$name];
						$refs = unserialize(stripslashes($references_val));
						$new_refs = '';
						foreach($refs['name'] as $k=>$f)
						{
							if($f && $refs['contact'][$k] ) {
								$relation_1 = $refs['reference_relation_1'][$k] == 'Select'  ? 
									$refs['reference_relation_2'][$k] : $refs['reference_relation_1'][$k];
								$new_refs .= "Name: $f, Contact: {$refs['contact'][$k]}, Relationship: {$refs['relation'][$k]}  ";
								}
						}
						if(!empty($new_refs)){
							$new_refs = rtrim($new_refs,", ");
							$references_val = $new_refs;
							if( htmlspecialchars($references_val) != $references_val)
							{
								$data .= "\t\t<$name><![CDATA[$references_val]]></$name>\n";
							}
							else
							{
								$data .= "\t\t<$name>$references_val</$name>\n";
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
						foreach($fi['moneylender'] as $k=>$f)
						{
							//if($f && $fi['amount'][$k] && $fi['repayment'][$k])
								//$new_fi .= "Company: $f, Loan Amount: {$fi['amount'][$k]}, Repayment: {$fi['repayment'][$k]}";

							if($f && $fi['moneylender'][$k] && $fi['loanamount'][$k])
				$new_fi .= " 
							Money Lender:  {$fi['moneylender'][$k]},
							Loan Amount: {$fi['loanamount'][$k]},
											";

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
							"SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications_a1_credit WHERE borrower_id = b.id AND date > '{$r['date']}' ORDER BY date ASC LIMIT 1))
							FROM disbursements d 
							LEFT JOIN applications ap ON d.application_id = ap.id 
							LEFT JOIN borrowers b ON ap.borrower_id = b.id 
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
					if($name=='references_val'){
						$references_val = $r[$name];
						$refs = unserialize(stripslashes($references_val));
						$new_refs = '';
						foreach($refs['name'] as $k=>$f)
						{
							if($f && $refs['contact'][$k]){
								$relation_1 = $refs['reference_relation_1'][$k] == 'Select'  ? 
									$refs['reference_relation_2'][$k] : $refs['reference_relation_1'][$k]; 
								$new_refs .= "Name: $f, Contact: {$refs['contact'][$k]}, Relationship: {$refs['relation'][$k]}";
							 }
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
						foreach($fi['moneylender'] as $k=>$f)
						{
							//if($f && $fi['amount'][$k] && $fi['repayment'][$k])
								//$new_fi .= "Company: $f, Loan Amount: {$fi['amount'][$k]}, Repayment: {$fi['repayment'][$k]}";

							if($f && $fi['moneylender'][$k] && $fi['loanamount'][$k])
				$new_fi .= " 
							Money Lender:  {$fi['moneylender'][$k]},
							Loan Amount: {$fi['loanamount'][$k]},
											";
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
							"SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications_a1_credit WHERE borrower_id = b.id AND date > '{$r['date']}' ORDER BY date ASC LIMIT 1))
							FROM disbursements d 
							LEFT JOIN applications ap ON d.application_id = ap.id 
							LEFT JOIN borrowers b ON ap.borrower_id = b.id 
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
					if($name=='references_val'){
						$references_val = $r[$name];
						$refs = unserialize(stripslashes($references_val));
						$new_refs = '';
						foreach($refs['name'] as $k=>$f)
						{
							if($f && $refs['contact'][$k] ) {
								$relation_1 = $refs['reference_relation_1'][$k] == 'Select'  ? 
									$refs['reference_relation_2'][$k] : $refs['reference_relation_1'][$k]; 
								$new_refs .= "Name: $f, Contact: {$refs['contact'][$k]}, Relationship: {$refs['relation'][$k]}";
							}
						}
						if(!empty($new_refs)){
							$new_refs = rtrim($new_refs,", ");
							$references_val = $new_refs;
							$html .= "<td>" . htmlspecialchars( $references_val ) . "</td>\n";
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
						foreach($fi['moneylender'] as $k=>$f)
						{
							//if($f && $fi['amount'][$k] && $fi['repayment'][$k])
								//$new_fi .= "Company: $f, Loan Amount: {$fi['amount'][$k]}, Repayment: {$fi['repayment'][$k]}";
							if($f && $fi['moneylender'][$k] && $fi['loanamount'][$k])
				$new_fi .= " 
							Money Lender:  {$fi['moneylender'][$k]},
							Loan Amount: {$fi['loanamount'][$k]},
											";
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
							"SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications_a1_credit WHERE borrower_id = b.id AND date > '{$r['date']}' ORDER BY date ASC LIMIT 1))
							FROM disbursements d 
							LEFT JOIN applications ap ON d.application_id = ap.id 
							LEFT JOIN borrowers b ON ap.borrower_id = b.id 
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
		redirect(site_url("oapp/index_advance"));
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
				#Insert values for borrowers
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
				
				$sql = "INSERT INTO borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
				if($this->db->query($sql))
					$borrower_id = $this->db->get_first("SELECT id FROM borrowers WHERE uid = '".$this->db->mres(P('borrower1_uid'))."'");
				else
					//die("Could not create borrower entry - ".$this->db->error_message());

				if(P('surety1_uid'))
				{
					$insert_fields = array();
					$insert_values = array();
					$update_values = array();

					$insert_fields = array(
					'borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'pincode', 'company', 'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 
					'bank_account_number', 'home_status', 'home_status_others' 
					);
					#Insert values for borrowers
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
					
					$sql = "INSERT INTO borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";

					if($this->db->query($sql))
						$surety_id = $this->db->get_first("SELECT id FROM borrowers WHERE uid = '".$this->db->mres(P('surety1_uid'))."'");
					else
						die("Could not create surety entry - ".$this->db->error_message());
				}

				$date = $this->db->mres(iso_date(P('date'), get_option('date_input_format' , '%d-%m-%Y')));
				$amount = $this->db->mres(P('amount'));
				$reloan = $this->db->mres(P('reloan'));
				$customer_source = $this->db->mres(P('customer_source'));
				$references_val = $this->db->mres(serialize(array('name' => $_POST['reference_name'], 'contact' => $_POST['reference_contact'], 'relation' => $_POST['reference_relation'])));
				$fi = $this->db->mres(serialize(array('company' => $_POST['fi_company'], 'amount' => $_POST['fi_amount'], 'repayment' => $_POST['fi_repayment'])));
				// print_r($references_val);
				// die();
				$online_application_data = array(
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'surety_id' => $surety_id,
					'amount' => $amount, 
					'references_val' => $references_val, 
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'reloan' => $reloan, 
				);
				if($this->db->insert("online_applications_a1_credit", $online_application_data))
				{
					flash_message("success", "Online Application created successfully.");
					redirect(site_url("online_application/create"));
				}
				else
				{
					die("Could not create Application - ".$this->db->error_message());
				}
			}
		}

		die($this->load->view("advance_online_application", $data, true));
	}
	
	function process_view_data()
	{
		foreach($this->rset as &$row)
		{
			$new_fi = $new_refs = "";
			
			#fi
			$financial_information = $row['financial_information'];
			$fi = unserialize(stripslashes($financial_information));
			foreach($fi['moneylender'] as $k=>$f)
			{
				//if($f && $fi['amount'][$k] && $fi['repayment'][$k])
					//$new_fi .= "Company: $f, Loan Amount: {$fi['amount'][$k]}, Repayment: {$fi['repayment'][$k]}<br />";
				if($f && $fi['moneylender'][$k] && $fi['loanamount'][$k])
				$new_fi .= " 
							Money Lender:  {$fi['moneylender'][$k]},
							Loan Amount: {$fi['loanamount'][$k]},
											";
			}
			$row['financial_information'] = $new_fi;

			#refs
			$references_val = $row['references_val'];
			$refs = unserialize(stripslashes($references_val));
			//print_r($refs);
			foreach($refs['name'] as $k=>$f)
			{
				if($f && $refs['contact'][$k] ){
					$relation_1 = $refs['reference_relation_1'][$k] == 'Select'  ? 
									$refs['reference_relation_2'][$k] : $refs['reference_relation_1'][$k];
								$new_refs .= "Name: $f, Contact: {$refs['contact'][$k]}, Relationship: {$refs['relation'][$k]}<br />";
				}
			}
			$row['references_val'] = $new_refs;
/*
			0=pending
			1=rejected
			2=processed
			3=cancelled
		*/

			/*$sql = 
				"SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications_a1_credit WHERE borrower_id = b.id AND date >= '{$row['date']}' ORDER BY date ASC LIMIT 1))
				FROM disbursements d 
				LEFT JOIN applications ap ON d.application_id = ap.id 
				LEFT JOIN borrowers_a1_credit b ON ap.borrower_id = b.id 
				WHERE d.date >= '{$row['date']}' AND ap.deleted = 0 AND 
				b.id = '{$row['borrower_id']}'
				";*/

				$sql = "SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications_a1_credit WHERE borrower_id = b.id AND date >= '{$row['date']}' ORDER BY date ASC LIMIT 1))
				FROM disbursements d 
				LEFT JOIN applications ap ON d.application_id = ap.id 
				LEFT JOIN borrowers b ON ap.borrower_id = b.id 
				WHERE d.date >= '{$row['date']}' AND ap.deleted = 0 AND 
				b.uid = (select uid from borrowers_a1_credit where id = '{$row['borrower_id']}' )";
				//echo $sql.'<br />';

				$loans_granted = $this->db->get_first($sql);
				if($loans_granted > 0){
					$row['status'] = "Approved <span class='greentext'>$loans_granted loan(s) granted</span>";


					$sql = "SELECT ap.returning_loan FROM disbursements WHERE date >= (SELECT date FROM online_applications_a1_credit WHERE borrower_id = b.id AND date >= '{$row['date']}' ORDER BY date ASC LIMIT 1))
				FROM disbursements d 
				LEFT JOIN applications ap ON d.application_id = ap.id 
				LEFT JOIN borrowers b ON ap.borrower_id = b.id 
				WHERE d.date >= '{$row['date']}' AND ap.deleted = 0 AND 
				b.uid = (select uid from borrowers_a1_credit where id = '{$row['borrower_id']}' )";
				//echo $sql.'<br />';

				$reloan = $this->db->get_first($sql);

				    $row['reloan'] = $reloan;


				}
				else
				{
					//$row['status'] = "";
				

					if($row['status'] == "1")
						$row['status'] = "<span class='redtext'>Rejected (".showdate($row['status_date'], get_option('date_display_format' , '%d-%m-%Y')).")</span>";
					else if($row['status'] == "0")
						$row['status'] = "<span >Pending</span>";
					else if($row['status'] == "3")
						$row['status'] = "<span >Cancelled</span>";
					else if($row['status'] == "4")
						$row['status'] = "<span >Expired</span>";
					
				}

				


		}
		
		$this->__call('process_view_data');
	}

	function existing(){

		if($_POST){
			if(isset($_POST['nric'])){
				
				$nric = $_POST['nric'];
				$query = "SELECT 'borrower' AS name,id from borrowers_a1_credit  where uid='$nric' ";
				$sql = $this->db->query($query);
				$rows = array();
				$p=0;

				if (mysqli_num_rows($sql) == 0) {
					$query = "SELECT 'borrower' AS name,id from borrowers where uid='$nric' ";
					$sql = $this->db->query($query);
				}
				
				if(mysqli_num_rows($sql) >0){
					while($r = mysqli_fetch_assoc($sql)){
					    //$rows[] = $r['name']."::".$r['id'];
					    $rows[] = $r;
					    $p++;
					    //$rows[] = array('data' => $r);
					}
					//$rows = mysqli_fetch_assoc($sql);
					//echo $r['third_form_name'];
					//$data['nric'] = $nric;
					//echo $rows['name'].",".$rows['id'];
					echo json_encode($rows);
					//echo $p;
					//echo $rows;
					die();
				}
				else
				{
					echo '';
					die();
				}

			}else{
				echo '';
			}
		}
		die($this->load->view("online_application_existing_a1", $data, true));
	}
	function home(){
		
		die($this->load->view("online_application_a1_home", $data, true));

	}

	function reject($id)
	{
		/*
			0=pending
			1=rejected
			2=processed
			3=cancelled
		*/

		
		if($this->db->query("UPDATE online_applications_a1_credit SET status = '1', updated_at = NOW(),status_date=NOW() WHERE id = '$id'"))
		{
			flash_message("success", "Application rejected successfully.");
			goback();
		}
	}

	function pending($id)
	{
		if($this->db->query("UPDATE online_applications_a1_credit SET status = '0', updated_at = NOW(), status_date=NOW() WHERE id = '$id'"))
		{
			flash_message("success", "Application status changed to pending.");
			goback();
		}
	}

	function cancel($id)
	{
		if($this->db->query("UPDATE online_applications_a1_credit SET status = '3', updated_at = NOW(), status_date=NOW() WHERE id = '$id'"))
		{
			flash_message("success", "Application cancelled successfully.");
			goback();
		}
	}

	function print_pdf($id)
	{
		$sql = 
		"SELECT oa.*,
		b.name as name,
		b.uid as uid,
		b.country_id as country_id,
		b.dob as dob,
		b.pincode as pincode,
		b.block_address as block_address,
		b.unit_address as unit_address,
		b.residential_status as residential_status,
	
		b.residential_type as residential_type,
		b.marital_status as marital_status,
		b.education_level as education_level,
		b.sms_phone as sms_phone,
		b.home_phone as home_phone,
		b.work_phone as work_phone,
		b.email as email,
		b.job_status as job_status,
		b.occupation as occupation,
		b.doj as doj,
		b.company as company,
		b.company_postal as company_postal,
		b.company_block_address as company_block_address,
		b.company_unit_address as company_unit_address,
		b.pay_day as pay_day,
		b.other_incoming_funds as other_incoming_funds,
		b.direct_superior as direct_superior,
		b.employee_phone as employee_phone,
		b.question as question,
		b.amount as amount,
		b.loan_duration as loan_duration,
		b.purpose as purpose,
		b.purpose_others as purpose_others,
		b.bankrupt as bankrupt, 
		b.bankrupt_details as bankrupt_details,
		b.crime as crime,
		b.crime_details as crime_details,
		b.outstanding_loan as outstanding_loan,
		b.next_of_kin as next_of_kin,
		b.nok_name as nok_name,
		b.nok_uid as nok_uid,
		b.country_id_2 as country_id_2,
		b.nok_dob as nok_dob,
		b.nok_marital_status as nok_marital_status,
		b.nok_postal as nok_postal,
		b.nok_block_address as nok_block_address,
		b.nok_unit_address as nok_unit_address,
		b.nok_residential_status as nok_residential_status,
		b.nok_residential_type as nok_residential_type, 
		b.nok_relation as nok_relation,
		b.nok_email as nok_email,
		b.nok_sms_phone as nok_sms_phone,
		b.nok_home_phone as nok_home_phone,
		b.nok_work_phone as nok_work_phone,
		b.nok_job_status as nok_job_status,
		b.nok_occupation as nok_occupation,
		b.nok_company as nok_company,
		b.nok_company_address as nok_company_address,
		b.nok_company_postal as nok_company_postal,
		b.nok_company_block_address as nok_company_block_address,
		b.nok_company_unit_address as nok_company_unit_address,
		b.nok2_name as nok2_name,
		b.nok2_uid as nok2_uid,
		b.country_id_3 as country_id_3,
		b.nok2_dob as nok2_dob,
		b.nok2_marital_status as nok2_marital_status,
		b.nok2_postal as nok2_postal,
		b.nok2_block_address as nok2_block_address,
		b.nok2_unit_address as nok2_unit_address,
		b.nok2_residential_status as nok2_residential_status,
		b.nok2_residential_type as nok2_residential_type,
		b.nok2_relation as nok2_relation,
		b.nok2_email as nok2_email,
		b.nok2_sms_phone as nok2_sms_phone,
		b.nok2_home_phone as nok2_home_phone,
		b.nok2_work_phone as nok2_work_phone,
		b.nok2_job_status as nok2_job_status,
		b.nok2_occupation as nok2_occupation,
		b.nok2_company as nok2_company,
		b.nok2_company_address as nok2_company_address,
		b.nok2_company_postal as nok2_company_postal,
		b.nok2_company_block_address as nok2_company_block_address,
		b.nok2_company_unit_address as nok2_company_unit_address,
		b.statement_receipt_sent_to as statement_receipt_sent_to,
		b.statement_receipt_sent_to2 as statement_receipt_sent_to2,
		b.statement_receipt_sent_to3 as statement_receipt_sent_to3,
		b.company_address as company_address,
		b.customer_due1 as customer_due1,
		b.customer_due2 as customer_due2,
		b.customer_due3 as customer_due3,
		b.customer_due4 as customer_due4,
		b.dependants as dependants,
		b.other_reason_1 as other_reason_1,
		oa.remarks_id as remarks_id,
		oa.recommend_officer_id as recommend_officer_id,
		oa.approve_officer_id as approve_officer_id,
		oa.customer_type_id as customer_type_id
		

		FROM online_applications_a1_credit oa 
		LEFT JOIN borrowers_a1_credit b ON oa.borrower_id = b.id 
		WHERE oa.id = '$id'";

    	$result = $this->db->query($sql);

		$r = mysqli_fetch_assoc($result);

		if($r['reloan'] == "1")
			$r['reloan'] = "Yes";
		else
			$r['reloan'] = "No";

		$new_fi = $new_refs = "";

		//$property_ownership_hash = $this->db->get_hash("SELECT code, name FROM property_ownerships");

		$sql_temp = "SELECT  name FROM property_ownerships where code='" . $r['residential_type'] ."'";

		$r['residential_type'] = $this->db->get_first($sql_temp) != '' ? $this->db->get_first($sql_temp) : $r['residential_type'] ;

		$sql_temp = "SELECT  name FROM property_ownerships where code='" . $r['nok_residential_type'] . "'";
		
		$r['nok_residential_type'] = $this->db->get_first($sql_temp) != '' ? $this->db->get_first($sql_temp) : $r['nok_residential_type'] ;


		$sql_temp = "SELECT  name FROM property_ownerships where code='" . $r['nok2_residential_type'] ."'";
		$r['nok2_residential_type'] = $this->db->get_first($sql_temp);

		$r['nok2_residential_type'] = $this->db->get_first($sql_temp) != '' ? $this->db->get_first($sql_temp) : $r['nok2_residential_type'] ;



		$sql_temp = "select name from countries where id=" . $r['country_id'];
		$r['country_id'] = $this->db->get_first($sql_temp);

		$sql_temp = "select name from countries where id=" . $r['country_id_2'];
		$r['country_id_2'] = $this->db->get_first($sql_temp);

		$sql_temp = "select name from countries where id=" . $r['country_id_3'];
		$r['country_id_3'] = $this->db->get_first($sql_temp);

		$sql = "select * from borrowers where uid='".$r['b_uid'] . "'";
		$result1 = $this->db->query($sql);
		$r1 = mysqli_fetch_assoc($result1);
		/*if ($r['is_new'] == 0) { // 0 for existing customers
			$r['b_email'] = $r1['email'];
			$r['b_gender'] = $r1['gender'];
			$r['b_dob'] = $r1['dob'];
			$r['b_company'] = $r1['company'];
			$r['b_designation'] = $r1['designation'];
			$r['b_address2'] = $r1['address2'];
			$r['b_work_phone'] = $r1['work_phone'];
		
		
			
			$ethnic = $r1['ethnic_group_id'];

			$sql = "select * from ethnic_group where id=" . $ethnic;
			$result2 = $this->db->query($sql);

			$r2 = mysqli_fetch_assoc($result2);
			$r['b_race'] = $r2['name'];
		}*/

		


		
		//$r['date'] = showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y'));
		//$r['card_expiry_date'] = showdate($r['card_expiry_date'], get_option('date_display_format' , '%d-%m-%Y'));
		//$r['dob'] = showdate($r['dob'], get_option('date_display_format' , '%d-%m-%Y'));
		//$r['doj'] = showdate($r['doj'], get_option('date_display_format' , '%d-%m-%Y'));

		//$r['nok_dob'] = showdate($r['nok_dob'], get_option('date_display_format' , '%d-%m-%Y'));

		$date=date_create($r['dob']);
		if ($r['dob'] == '0000-00-00') {
			$r['dob'] = '';
		} else {
			$r['dob'] = date_format($date,"d/m/Y");
		}

		$date=date_create($r['date']);

		if ($r['date'] == '0000-00-00') {
			$r['date'] = '';
		} else {
			$r['date'] = date_format($date,"d/m/Y");
		}

		/*if($r['doj'] != '0000-00-00') {
			$date = date_create($r['doj']);
			$r['doj'] = strtoupper(date_format($date,"M Y"));
		} else {
			$r['doj'] = '';
		}*/
		
		//print_r($r['nok_dob']);
		//exit;
		$date=date_create($r['nok_dob']);
		if ($r['nok_dob'] == '0000-00-00') {
			$r['nok_dob'] = '';
		} else {
		$r['nok_dob'] = date_format($date,"d/m/Y");
		}	

		//$r['dob_from_borrowers'] = showdate($r['dob_from_borrowers'], get_option('date_display_format' , '%d-%m-%Y'));

		$sql_1 = "select remarks from remarks where id=" . $r['remarks_id'];
		$r['remarks'] = $this->db->get_first($sql_1);
		//flash_message("success", $sql_1);

		$sql_2 = "select officer_name from recommending_officer where id=" . $r['recommend_officer_id'];
		$r['recommend_officer_name'] = $this->db->get_first($sql_2);
		//flash_message("success", $sql_2);

		$sql_3 = "select officer_name from approving_officer where id=" . $r['approve_officer_id'];
		$r['approve_officer_name'] = $this->db->get_first($sql_3);


		$sql_4 = "select customer_type from customer_type where id=" . $r['customer_type_id'];
		$r['customer_type'] = $this->db->get_first($sql_4);
		//flash_message("success", $sql_3);

		//exit;

		$html = $this->load->view("pdf/online_applications_a1_credit", $r, true);
		$destination = "files/online_application/{$id}.pdf";
		$this->mpdf ($destination, $html, 'I');
		
	}

	function mpdf($destination, $html, $email=0)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		include(BASEPATH."/lib/MPDF53/mpdf.php");
	
		$mpdf=new mPDF('c' , 'A4', 
		0,     // font size - default 0
		'',    // default font family
		15,    // margin_left
		5,    // margin right
		10,    // margin top
		5,    // margin bottom
		5,     // margin header
		5      // margin footer
		); 
		
		$mpdf->SetAuthor('Loan Application');
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
		//$mpdf->setFooter('{PAGENO}/{nb}');
		$mpdf->shrink_tables_to_fit=1;
		$mpdf->WriteHTML($html);
	
		$mpdf->Output($destination , 'I');
	}
}
//End