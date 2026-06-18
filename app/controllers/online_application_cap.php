<?php

class online_application_cap extends form
{
	 
	
	function __construct()
	{
		parent::form('onlineapps');
		load_helper("loan");
		define('AJAX', false);
		$this->set_config('disable_edit' , 1);
		//$this->set_config('disable_actions' , 1);
		$this->context_menu['call'] = array('label' => 'Call', 'link' => 'online_application_cap/calls/{id}');
		$this->context_menu['missedcall'] = array('label' => 'Move to Missed Queue', 'link' => 'online_application_cap/missedcall/{id}');
		
		$this->context_menu['editmode'] = array('label' => 'Edit', 'link' => 'online_application_cap/staffedit/?id={id}');
		$this->toolbar_buttons['create'] = array('label' => '+ Add New' , 'link' => 'oapps/home');
		$this->context_menu['pending'] = array('label' => 'Pending Application', 'link' => 'online_application_cap/pending/{id}');
		$this->context_menu['reject'] = array('label' => 'Reject Application', 'link' => 'online_application_cap/reject/{id}');
		$this->context_menu['cancel'] = array('label' => 'Cancel Application', 'link' => 'online_application_cap/cancel/{id}');
		$this->context_menu['print_pdf'] = array('label' => 'Print', 'link' => 'online_application_cap/print_pdf/{id}');
		$this->context_menu['vip'] = array('label' => 'Mark VIP', 'link' => 'online_application_cap/vip/{id}');
		$this->context_menu['removevip'] = array('label' => 'Remove VIP', 'link' => 'online_application_cap/vipremove/{id}');
		
		$date = date("Y-m-d");
		$view_fields = array( 
							
							'id' => array('class' => 'auto','label'=>'Queue Number'),
							'uid' => array('class' => 'auto','label'=>'ID Number', 'link' => 'online_application_cap/staffedit/?id={id}'),
							//'type' => array('class' => 'auto','label' => 'Form Type'), 
							'name1' => array('label' => 'Customer','link' => 'borrower/detailed_view/{borrower_id}?cmode=default'),
							'contact' => array('label' => 'Contact'), 
							'loan' => array('label' => 'Amount Applied'), 
							'override' => array('label' => 'Override'), 
							'interviewer' => array('label' => 'LO'), 
							'formstatus' => array('label' => 'Loan Status'),
							'remarks' => array('label' => 'Remark'), 
							'followup_date' => array('label' => 'Followup Date'), 
							'is_new_borrower' => array('label' => 'New Customer?'), 
							'is_missed' => array('label' => 'Missed Queue'), 
							'date' => array('class' => 'auto hidedate', 'type'=>'date','label'=>'Date'), 
							//'vip' => array('class' => 'auto','label'=>'VIP'), 
							'created_at' => array('class' => 'auto', 'type'=>'datetime','label'=>'Applied On'), 
							
							);
		$this->set_view_fields($view_fields);
		/*****************************************************/ 
			$loanstatus = '';
			if(isset($_REQUEST['loanstatus']) && $_REQUEST['loanstatus']!=''){
				$loanstatus = $_REQUEST['loanstatus'];
			}
			$qry = "1=1";
			if($loanstatus!=''){

				if($loanstatus==0){
					$qry = "(oa.formstatus=$loanstatus OR oa.formstatus=5)";	
				}
				else{	
					$qry = "oa.formstatus=$loanstatus";
				}
				
				
			}

			//1. INSERT IN TABLE IF DATE HAS CHANGED
			$exp_qry = $this->db->get_first("SELECT COUNT(formstatus) as formstatus FROM onlineapps where DATE(created_at)!='$date' and (DATE(updated_at)!='$date' OR updated_at IS NULL) AND (formstatus=0 OR formstatus=5)");
			if($exp_qry>0){
				$this->db->query("UPDATE onlineapps SET formstatus=4 WHERE DATE(created_at)!='$date' and (DATE(updated_at)!='$date' OR updated_at IS NULL) AND (formstatus=0 OR formstatus=5)");
				//$this->db->query("UPDATE onlineapps SET formstatus=4 WHERE DATE(created_at)!='$date' AND (formstatus=0 OR formstatus=5)");
			}
			//1. CHECK IF THE PAGE IS LOADED FOR THE FIRST TIME AND NO QUERY STRING IS USED
			//2. $_REQUEST['grps'] -> This means, when advance search button is clicked then it uses grps query string to perform search
			//3. $_REQUEST['dropdown'] -> date search
			if($loanstatus=='' && !isset($_REQUEST['grps']) && !isset($_REQUEST['dropdown']))
			{	//die('status='.$loanstatus);
				$qry .= " AND (DATE(oa.created_at)='$date' OR oa.formstatus=0)";
			}
			
		/*****************************************************/ 
		//$this->call_number()
		$this->view_code = array(
								'select' => array(
												'oa.*',
												'created_at'=>'oa.created_at',
												//'vip' => "oa.vip",
												'uid'=> "COALESCE(oa.third_form_fin,oa.twelth_form_finno)",
												'name1'=> "COALESCE(oa.third_form_name,oa.twelth_form_name)",
												'loan'=> "COALESCE(oa.sixth_form_amount_needed,oa.tenth_form_you_need_amt)",
												'contact'=> "COALESCE(oa.third_form_handphone,oa.twelth_form_handphone)",
												'override' => "(case (SELECT '1' from onlineapps where id=oa.id and (third_form_bankruptcy=1 or third_form_incomeproof=0 or third_form_self_employed=1 or third_form_political=1 or third_form_dormitory=1 or eightth_form_bankrupt=1)) when '1' then 'Yes' else 'N.A.' end)",
												'interviewer' => '(SELECT first_name from vt_users where id=oa.interviewer_id)',
												'formstatus' => "(case oa.formstatus  when '0' then 'Pending' when '1' then 'Approved' when '2' then 'Rejected' when '3' then 'Cancelled' when '4' then 'Expired' when '5' then 'Called' else '' end)",
												'remarks' => "(select 'my custom' from onlineapps where id=oa.id)",
												'is_new_borrower' => "(case oa.is_new_borrower when '0' then 'No' when '1' then 'Yes' else '' end)",
												'is_missed' => "(SELECT case is_missed when '0' then 'No' when '1' then 'Yes' else '' end from qms_calls where queue_id=(select id from qms_queues where queue_number=oa.id order by id desc limit 1) and DATE(created_at)='$date' order by id desc limit 1)",
												) ,
									
								'from' => "onlineapps oa",
								'where' => array("$qry"),
								'order_by' => array('oa.id' => 'DESC'),
								);
		
		
	}
	/******************CUSTOMIZING EXISTING GRID VIEW*******************************/ 
	//THIS FUNCTION DECIDES WHICH VIEW SHOULD BE USED..ONLY VIEW FILE NAME HAS BEEN CHANGED IN THIS FUNCTION
	function print_data_table($type = 'view')
	{
		$class = $this->class_name;
		
		## PAGINATION CODE STARTS ##
		$params = $_GET;
		
		
		//Filter the parameters for invalid data
		$params = $this->process_params($params);
		
		$start = $params['start'];
		//$limit = intval($params['limit']) > 0 ? $params['limit'] : get_option("{$class}_display_rows" , 20);
		$limit = $params['limit'];
		
		$data = array('start' => $start , 'limit' => $limit , 'params' => $params);
		
		$view_mode = non_empty($params['view_mode'] , 'table');
		
		$rset = $this->get_value_set($type , $params);
		
		$type = " &raquo; " . make_title($type);
		
		$data['result_count'] = $result_count = $this->result_count;
		
		$this->paging_data = $data;

		## PAGINATION CODE ENDS ##
		
		//Title of this particular page :)
		if($_GET['term']) 
		{
			$searchterm = " &raquo; " . $_GET['term']; 
		}
		
		//$report_title = $this->get_option('title');
		
		//!View name -> !dashlet name -> custom name.
		$title = $this->view_name ? $this->view_name : ($this->get_dashlet_name() ? $this->get_dashlet_name() : $this->module . translate($type) . $searchterm);
		/*
		if(strlen($report_title))
		{
			$title .= ' : ' . $report_title;
		}
		*/
		$data = array(
			'title' => $title ,
			//'description' => $this->get_option('description') ,
		);
		
		$data['view_mode'] = $view_mode;
		
		if( strlen($this->custom_bottom_content)>0 ) $data['custom_bottom_content'] = $this->custom_bottom_content;
		
		$this->load_view('oalistview' , $data);
	}
	function print_rset( $mode = 'view' )
	{
		$this->bm->start('print_rset');
		
		$sortby = G('sortby', $this->primary_key);
		
		$view_fields = $this->get_view_fields();
		
		//Process before viewing
		$this->process_view_data();
		
		$count = $this->result_count;
		
		//First print the data rows
		foreach($this->rset as $c => $row)
		{
			$orig_row = $this->orig_rset[$c];
			
			$output .= "<tr id=\"rset_$c\" class=\"rset rset_row\">";
			
			if($this->get_config('print_checkbox') !== false and $mode == 'view')
			{
				//Checkbox should be made using orig_row values since row values might be modified in process view data  , e.g. making a link
				$output .= "<td><input type=\"checkbox\" name=\"id[]\" value=\"{$orig_row[$this->primary_key]}\" class=\"row_selector\" /></td>";
			}
			
			if(count($this->context_menu) and $this->get_config('print_context_menu') !== false and $mode == 'view')
			{
				$k = $this->get_context_menu($c);
				
				//if($this->last_context_menu_count > 0)
				{
					//Now the context menu for each entry
					$output .= "<td>" . $k . "</td>";
				}
			} 
			
			//Popup information box
			if(count($this->view_fields_a) and $this->get_config('print_info_box') !== false)
			{
			
				$output .= "<td>";
				$output .= "<div class=\"context_menu\">";
				$output .= "<span class=\"context_menu_on\" >".translate('Info')."</span>";
				$output .= "<div class=\"additional_information\">";
				$output .= "<h1>".translate('Additional Information')."</h1>";
				$output .= "<table class=\"info\">";
				foreach($this->view_fields_a as $field => $prop)
				{
					$label = $prop['label'];
					$value = $row[$field];
					
					$output .= "<tr><th>$label : </th><td>".nl2br($value)."</td></tr>";
				}
				$output .= "</table>";
				$output .= "</div>";
				$output .= "</div>";
				$output .= "</td>";
			}
			//PRINT THE PRE HEADING VALUES
			foreach($this->pre_head as $v => $h)
			{
					$output .= "<td>{$row[$v]}</td>";
			}
			//PRINT THE MAIN HEADING VALUES
			foreach ( $view_fields as $field => $prop )
			{
				//$label = $view_field['label'];
				$type = $prop['type'];
				
				//SORTED MARK CLASS
				$class = array();
				$class[] = ($sortby == $field) ? 'sorted' : '';
				$class[] = ($prop['class']) ? $prop['class'] : '';
				$class[] = $field;
				$classes = 'class="'.implode(" ", $class).'"';
				//make the matching part bold just before display - dont process row set for this
				$classes = @preg_replace('@\{([^\{\}]*)\}@sie' , "\$row['\${1}']" , $classes);
				
				$value = $row[$field];
				
				/*
				if($this->called_method == 'quick_search')
				{
					$value = preg_replace("@{$this->quick_search_term}@si" ,"<b>$0</b>" , $value);
				}*/
				
				//CHANGE NEW LINES TO <BR> FOR PROPER DISPLAY
				$value = nl2br($value);
				
				//$output .= "<td $classes>$value</td>";
				
				
				if($mode == 'edit' and $this->get_view_field_property($field , 'editable') == true)
				{
					$p = $this->primary_key;
					$pv = $row[$p];
					$name = "row[{$pv}][{$field}]";
					$i = input_control::create($name , $this->_input_fields[$field] , $this);
					$i->set_db_value($orig_row[$field]);
					//$i->read();
					//$input[$field] = $i->get_db_value();
					
					$output .= "<td $classes>".$i->draw()."</td>";
				}
				else
				{	
					//echo $field."<br>";
					if($field=='id') 
					$m_id = $value;
					if($field=='remarks')
					{	
						//die('hh='.$m_id);
						$m_value_array='';
						$m_value = $this->call_number($m_id);
						foreach ($m_value as $mkey => $mval) {
							if($mval!='')
							$m_value_array .= $mval."<br>";
						}
						$output .= "<td $classes>$m_value_array</td>";
					}else{
						$output .= "<td $classes>$value</td>";
					}
					
				}
				
			}
			
			//PRINT POST HEADING VALUES
			foreach($this->post_head as $v => $h)
			{
					$output .= "<td>{$row[$v]}</td>";
			}
			
			//ROW COMPLETE
			$output .= "</tr>\n";
		}
		$this->bm->stop('print_rset');
		
		return $output;
	}
	

	/********************CUSTOMIZING EXISTING GRID VIEW***************************/ 
	function update_interviewer($id){
		//echo '<pre>';print_r($_SESSION); echo '</pre>';die();
		//$current_userid = $_SESSION['Chef_uid'];
		$current_userid = session_get('uid');
		$current_date = date('Y-m-d');
		$rows = $this->db->query("SELECT id from onlineapps where id=$id and interviewer_id IS NULL AND followup_date IS NULL");
		if(mysqli_num_rows($rows) >0){
			$sql = "UPDATE onlineapps SET interviewer_id=$current_userid,followup_date='$current_date' where id=$id";
			$query = $this->db->query($sql);
		}
	}
	function is_new_borrower($id,$nric){
		$is_new_borrower = $this->db->query("SELECT min(id) as id,COALESCE(third_form_fin,twelth_form_finno) as nric from onlineapps where third_form_fin='$nric' or twelth_form_finno='$nric' GROUP BY nric ASC HAVING COUNT(*) > 1");
			if(mysqli_num_rows($is_new_borrower) >0){
				//1. it means there are multiple occurance in table
				//2. if id is matched, it means, borrower is new = 1
				//3. if id is not matched, then borrower is old = 0
				$rows = mysqli_fetch_assoc($is_new_borrower);
				if($rows['id']==$id){
					return 1;
				}else{
					return 0;
				}
			}else{
				//NRIC IS UNIQUE AND IT MEANS, BORROWER IS NEW = 1
				return 1;
			}
	}
	function call_number($id){
		/*
		type 1 -> 3,5,6,7
		type 2 -> 12,8,9,10
		*/
		if (isset($id)) {

			//$id = $_REQUEST['id'];
			//$data['id']=$id;
			$formdata = $this->db->query("SELECT * from onlineapps where id=$id");
			if(mysqli_num_rows($formdata) >0){
				$rows = mysqli_fetch_assoc($formdata);
				//echo $r['third_form_name'];
				//$data['rows'] = $rows;
				$comparision_date = date('Y-m-d');

				if($rows['formtype']==1){
					/*******************Employee Form*****************/ 
					//date format stored in database = yyyy-mm-dd
					//1. CALCULATE AGE
					$fifth_form_dob = $rows['fifth_form_dob'];
					$date1=date_create($fifth_form_dob);
					$date2=date_create($comparision_date);
					$diff=date_diff($date1,$date2);
					$diff_year = $diff->format('%y');
					$diff_month = $diff->format('%m');
					//$days = $diff->format("%a"); = total days in date diff
					//echo $diff->format('%y years %m months and %d days');
					if($diff_year==54 && $diff_month>=4){
						$data['age'] = "Customer is reaching towards 55 years. Current age is $diff_year years, $diff_month month(s)";
					}
					else if($diff_year>54) {
						$data['age'] = "Customer has crossed 55 years of age.<br>Current age is $diff_year years, $diff_month month(s)";
					}
					else{
						$data['age'] = "";
					}

					/*****************************************************/ 
					//2.  A person income more than 10k ->Assumption -> Monthly income
					$sixth_form_monthly_income = $rows['sixth_form_monthly_income'];
					$sixth_form_annual_income = $rows['sixth_form_annual_income'];
					if($sixth_form_monthly_income>10000){
						$data['income'] = "Customer's salary is greater than 10k";
					}else{
						$data['income'] = "";
					}
					/*****************************************************/ 
					
					//3.Loan amount higher than salary -> assumption-> Annual income comparision
					$sixth_form_amount_needed = $rows['sixth_form_amount_needed'];
					if($sixth_form_amount_needed>$sixth_form_annual_income){
						$data['loanamount'] = "Loan amount is greater than salary";
					}else{
						$data['loanamount'] = "";
					}

					//4.  Bonus/aws is coming within 3 months, other source of income 
					$bonus_date = $rows['sixth_form_estimated_date']; // DD-MM
					$aws_date = $rows['sixth_form_estimated_date2']; // DD-MM
					$other_income_date = $rows['sixth_form_receive_payment']; // DD-MM
					$comparision_date_e = explode("-", $comparision_date);
					
					$bonus_date = $bonus_date.$comparision_date_e[0];
					$bonus_date = date("Y-m-d", strtotime($bonus_date));
					$aws_date = $aws_date.$comparision_date_e[0];
					$aws_date = date("Y-m-d", strtotime($aws_date));
					$other_income_date = $other_income_date.$comparision_date_e[0];
					$other_income_date = date("Y-m-d", strtotime($other_income_date));
					if($rows['sixth_form_bonus']==1){
						$date1=date_create($bonus_date);
						$date2=date_create($comparision_date);
						$diff=date_diff($date1,$date2);
						$bonus_date_m = $diff->format('%m');
						$bonus_date_d = $diff->format('%d');
						if($bonus_date_m<3 && $bonus_date_m>0){
							$data['bonus'] = "Bonus is coming within 3 months.";
						}
						
					}else{
						$data['bonus'] = "";
					}
					if($rows['sixth_form_aws']==1){
						$date1=date_create($aws_date);
						$date2=date_create($comparision_date);
						$diff=date_diff($date1,$date2);
						$aws_date_m = $diff->format('%m');
						$aws_date_d = $diff->format('%d');
						if($aws_date_m<3 && $aws_date_m>0){
							$data['aws'] = "AWS is coming within 3 months.";
						}
						
					}else{
						$data['aws'] = "";
					}
					if($rows['sixth_form_repayment_yes']==1){
						$date1=date_create($other_income_date);
						$date2=date_create($comparision_date);
						$diff=date_diff($date1,$date2);
						$other_income_date_m = $diff->format('%m');
						$other_income_date_d = $diff->format('%d');
						if($other_income_date_m<3 && $other_income_date_m>0){
							$data['otherincome'] = "Other income is coming within 3 months.";
						}
						
					}else{
						$data['otherincome'] = "";
					}
					

					//5. Work pass expiry date -pass expiry within 3 months 
					$fifth_form_passexp_date = $rows['fifth_form_passexp_date'];
					$date1=date_create($comparision_date);
					$date2=date_create($fifth_form_passexp_date);
					$diff=date_diff($date1,$date2);
					$fifth_form_passexp_date_m = $diff->format('%m');
					$fifth_form_passexp_date_d = $diff->format('%d');
					if($fifth_form_passexp_date_m<3 && $fifth_form_passexp_date_m>0){
							$data['passport'] = "Passport expiry is coming within 3 months.";
					}else{
						$data['passport'] = "";
					}


				}else{
					/******************Helper Form*********************/ 

					//date format stored in database = yyyy-mm-dd
					//1. CALCULATE AGE
					$fifth_form_dob = $rows['eightth_form_dob'];
					$date1=date_create($fifth_form_dob);
					$date2=date_create($comparision_date);
					$diff=date_diff($date1,$date2);
					$diff_year = $diff->format('%y');
					$diff_month = $diff->format('%m');
					//$days = $diff->format("%a"); = total days in date diff
					//echo $diff->format('%y years %m months and %d days');
					if($diff_year==54 && $diff_month>=4){
						$data['age'] = "Customer is reaching towards 55 years. Current age is $diff_year years, $diff_month month(s)";
					}
					else if($diff_year>54) {
						$data['age'] = "Customer has crossed 55 years of age.<br>Current age is $diff_year years, $diff_month month(s)";
					}
					else{
						$data['age'] = "";
					}

					/*****************************************************/ 
					//2.  A person income more than 10k ->Assumption -> Monthly income
					$sixth_form_monthly_income = $rows['nineth_form_monthly_income'];
					$sixth_form_annual_income = $rows['nineth_form_annual_income'];
					if($sixth_form_monthly_income>10000){
						$data['income'] = "Customer's salary is greater than 10k";
					}else{
						$data['income'] = "";
					}
					/*****************************************************/ 
					
					//3.Loan amount higher than salary -> assumption-> Annual income comparision
					$sixth_form_amount_needed = $rows['tenth_form_you_need_amt'];
					if($sixth_form_amount_needed>$sixth_form_annual_income){
						$data['loanamount'] = "Loan amount is greater than salary";
					}else{
						$data['loanamount'] = "";
					}

					//4.  Bonus/aws is coming within 3 months, other source of income 
					/*$bonus_date = $rows['sixth_form_estimated_date']; 
					$aws_date = $rows['sixth_form_estimated_date2']; 
					$other_income_date = $rows['sixth_form_receive_payment']; 
					$comparision_date_e = explode("-", $comparision_date);
					
					$bonus_date = $bonus_date.$comparision_date_e[0];
					$bonus_date = date("Y-m-d", strtotime($bonus_date));
					$aws_date = $aws_date.$comparision_date_e[0];
					$aws_date = date("Y-m-d", strtotime($aws_date));
					$other_income_date = $other_income_date.$comparision_date_e[0];
					$other_income_date = date("Y-m-d", strtotime($other_income_date));
					if($rows['sixth_form_bonus']==1){
						$date1=date_create($bonus_date);
						$date2=date_create($comparision_date);
						$diff=date_diff($date1,$date2);
						$bonus_date_m = $diff->format('%m');
						$bonus_date_d = $diff->format('%d');
						if($bonus_date_m<3 && $bonus_date_m>0){
							$data['bonus'] = "Bonus is coming within 3 months.";
						}
						
					}else{
						$data['bonus'] = "";
					}
					if($rows['sixth_form_aws']==1){
						$date1=date_create($aws_date);
						$date2=date_create($comparision_date);
						$diff=date_diff($date1,$date2);
						$aws_date_m = $diff->format('%m');
						$aws_date_d = $diff->format('%d');
						if($aws_date_m<3 && $aws_date_m>0){
							$data['aws'] = "AWS is coming within 3 months.";
						}
						
					}else{
						$data['aws'] = "";
					}
					if($rows['sixth_form_repayment_yes']==1){
						$date1=date_create($other_income_date);
						$date2=date_create($comparision_date);
						$diff=date_diff($date1,$date2);
						$other_income_date_m = $diff->format('%m');
						$other_income_date_d = $diff->format('%d');
						if($other_income_date_m<3 && $other_income_date_m>0){
							$data['otherincome'] = "Other income is coming within 3 months.";
						}
						
					}else{
						$data['otherincome'] = "";
					}
					*/
					

					//5. Work pass expiry date -pass expiry within 3 months 
					$fifth_form_passexp_date = $rows['eightth_form_passexp_date'];
					$date1=date_create($comparision_date);
					$date2=date_create($fifth_form_passexp_date);
					$diff=date_diff($date1,$date2);
					$fifth_form_passexp_date_m = $diff->format('%m');
					$fifth_form_passexp_date_d = $diff->format('%d');
					if($fifth_form_passexp_date_m<3 && $fifth_form_passexp_date_m>0){
							$data['passport'] = "Passport expiry is coming within 3 months.";
					}else{
						$data['passport'] = "";
					}
				}
				
			}

			
		}//end id check
		else{
			die('There is something wrong');
		}
		return $data;
		//die($this->load->view("online_application_callnumber", $data, true));
	}
	function get_details($id)
	{
		$id = $this->db->mres($id);
		$result = $this->db->query("SELECT * FROM onlineapps WHERE id = '$id'");
		if(mysqli_num_rows($result) == 1)
		{
			$r = mysqli_fetch_assoc($result);
			$r['fifth_form_dob'] = date("d-m-Y", strtotime($r['fifth_form_dob']));
			die(json_encode($r));
		}
	}
	function set_borrower_remarks($nric,$remarks){
		$sql = "INSERT INTO onlineapps_remarks (nicr,borrower_remarks) VALUES ('$nric','$remarks') ON DUPLICATE KEY UPDATE borrower_remarks='$remarks'";
		$query = $this->db->query($sql);
		return $query;
	}
	function staffedit_old(){

		if($_POST){
			if(isset($_POST['fifth_form_noc_age'])){
				$fifth_form_noc_age = $_POST['fifth_form_noc_age'];
				$fifth_form_noc_agec = '';
				foreach ($fifth_form_noc_age as $key => $value) {
					$fifth_form_noc_agec .= $value.",";
				}
				$fifth_form_noc_agec = rtrim($fifth_form_noc_agec,",");
				$_POST['fifth_form_noc_age'] = $fifth_form_noc_agec;
			}
			if(isset($_POST['sixth_form_loan_date'])){
				$parnumber=$_POST['sixth_form_loan_date'];
				$sixth_form_loan_date='';
				$sixth_form_name_of_m='';
				$sixth_form_loan_amt='';
				$sixth_form_installment='';
				$sixth_form_insta_duration='';
				$sixth_form_insta_amt='';
				$sixth_form ='';
		        foreach ($parnumber as $key => $value) {

		            $sixth_form_loan_date = $value; 
		            $sixth_form_loan_date = date("Y-m-d", strtotime($sixth_form_loan_date));
		            $sixth_form_name_of_m = $_POST['sixth_form_name_of_m'][$key];
		            $sixth_form_loan_amt = $_POST['sixth_form_loan_amt'][$key];
		            $sixth_form_installment = $_POST['sixth_form_installment'][$key];
		            $sixth_form_insta_duration = $_POST['sixth_form_insta_duration'][$key];
		            $sixth_form_insta_amt = $_POST['sixth_form_insta_amt'][$key];
		            $sixth_form .= "loan_date: $value, name_of_m: $sixth_form_name_of_m, loan_amt: $sixth_form_loan_amt, installment: $sixth_form_installment, insta_duration: $sixth_form_insta_duration, insta_amt: $sixth_form_insta_amt<br />";
		        }
		        $sixth_form = rtrim($sixth_form,"<br />");
		        $_POST['sixth_form_loan_date'] = $sixth_form;
		        //echo $_POST['sixth_form_loan_date'];die();

			}//if(isset($_POST['sixth_form_loan_date']))

			if(isset($_POST['tenth_form_date'])){
				$parnumber=$_POST['tenth_form_date'];
				$tenth_form_date='';
				$tenth_form_name_ml='';
				$tenth_form_loan_amount='';
				$tenth_form_pay_mode='';
				$tenth_form_installment='';
				$tenth_form_inst_amt='';
				$tenth_form ='';
		        foreach ($parnumber as $key => $value) {
		            $tenth_form_date = $value; 
		            $tenth_form_date = date("Y-m-d", strtotime($tenth_form_date));
		            $tenth_form_name_ml = $_POST['tenth_form_name_ml'][$key];
		            $tenth_form_loan_amount = $_POST['tenth_form_loan_amount'][$key];
		            $tenth_form_pay_mode = $_POST['tenth_form_pay_mode'][$key];
		            $tenth_form_installment = $_POST['tenth_form_installment'][$key];
		            $tenth_form_inst_amt = $_POST['tenth_form_inst_amt'][$key];
		            $tenth_form .= "loan_date: $value, name_of_m: $tenth_form_name_ml, loan_amt: $tenth_form_loan_amount, pay_mode: $tenth_form_pay_mode, insta_duration: $tenth_form_installment, insta_amt: $tenth_form_inst_amt<br />";
		        }
		        $_POST['tenth_form_date'] = $tenth_form;
		        //echo $_POST['tenth_form_date'];die();

			}//if(isset($_POST['tenth_form_date']))

			//die();
			//$test = print_r($_POST);  echo "<pre>$test</pre>";die();
			$t = $_POST;
			$fields = '';
			$values = '';
			//echo 'lid='.$_POST['lid']; die();
			//echo '17'; die();
			if(isset($_POST['lid']) && $_POST['lid']!=''){
				//UPDATE QUERY GOES HERE
				$col='';
				$query = "UPDATE onlineapps SET ";	
				foreach ($t as $k => $v) {
						if($k!='lid'){
							###CHECK FOR RADIOBUTTONS
							if($v=='yes') $v=1;
							if($v=='no')  $v=0;
							#########################
							#####CHANGE THE DATE FORMAT###
							if($k=='fifth_form_dob' || 
							$k=='fifth_form_doa' ||	
							$k=='eightth_form_passexp_date' || 
							$k=='eightth_form_doa' ||
							//$k=='sixth_form_loan_date' ||
							$k=='seventh_form_date' ||
							$k=='eightth_form_dob' ||
							$k=='fifth_form_passexp_date' ||
							$k=='fifth_form_workpassexp_date' ||
							$k=='eightth_form_workpassexp_date' ||
							$k=='tenth_form_date_aaplicant') 
							$v = date("Y-m-d", strtotime($v));
							##############################
							######SKIP FEW FIELDS#########
							if($k=='sixth_form_name_of_m' ||
							$k== 'sixth_form_loan_amt' ||
							$k== 'sixth_form_installment' ||
							$k== 'sixth_form_insta_duration' ||
							$k== 'sixth_form_insta_amt' ||
							$k== 'tenth_form_name_ml' ||
							$k== 'tenth_form_loan_amount' ||
							$k== 'tenth_form_pay_mode' ||
							$k== 'tenth_form_installment' ||
							$k=='borrower_remarks' ||
							$k== 'tenth_form_inst_amt'){
								//DO NOTHING
							}else{
								if($k!='formstatus' || $k!='borrower_id'){
								   	if($v=='')
									$col .= "$k=NULL, ";
									else
									$col .= "$k='$v', ";	
								}else{
									$col .= "$k='$v', ";
								}
									
							}
							##############################
							
						}
				    }
				$updated_at = date('Y-m-d H:i:s', time());    
				$col .= "updated_at='$updated_at', ";    
				$col = rtrim($col,", ");
				$id = $_POST['lid'];
				$query .= $col." WHERE id=$id";
				//echo $query; die();
				try {
				      $sql = $this->db->query($query);
				      if($sql) { 
				/**********************Customer Entry*********************/ 
				      	$online_apps_id = $id;
				      	//$this->borrower_info($online_apps_id);
				/*******************************************************/ 
				 		$nric1 = '';
						$nric2 = '';
						if(isset($_POST['third_form_fin'])){
							$nric1 = $_POST['third_form_fin'];
						}
						if(isset($_POST['twelth_form_finno'])){
							$nric2 = $_POST['twelth_form_finno'];
						}
						
						if(($nric1!='' || $nric2!='') && isset($_POST['borrower_remarks'])){
							if($nric1!=''){
								
								$this->set_borrower_remarks($nric1,$_POST['borrower_remarks']);
							}
							if($nric2!=''){
								
								$this->set_borrower_remarks($nric2,$_POST['borrower_remarks']);
							}
							
						}
				/*****************************************************/ 
				      	echo  $_POST['lid']; 
				      }
				      else
				      {
				      	echo $this->db->error_message();
				      }
				    } catch (Exception $e) {
				        echo $e->getMessage();
				    }


			}//end if
			else
			{
				//INSERT QUERY GOES HERE
					$query = 'INSERT INTO onlineapps (';
					foreach ($t as $k => $v) {
						if($k!='lid'){
							//$fields .= "$k, ";
							###CHECK FOR RADIOBUTTONS
							if($v=='yes') $v=1;
							if($v=='no')  $v=0;
							#########################
							#####CHANGE THE DATE FORMAT###
							if($k=='fifth_form_dob' || 
							$k=='fifth_form_doa' ||
							$k=='eightth_form_passexp_date' || 
							$k=='eightth_form_doa' ||
							//$k=='sixth_form_loan_date' ||
							$k=='seventh_form_date' ||
							$k=='eightth_form_dob' ||
							$k=='fifth_form_passexp_date' ||
							$k=='fifth_form_workpassexp_date' ||
							$k=='eightth_form_workpassexp_date' ||
							$k=='tenth_form_date_aaplicant') 
							$v = date("Y-m-d", strtotime($v));
							##############################
							######SKIP FEW FIELDS#########
							if($k=='sixth_form_name_of_m' ||
							$k== 'sixth_form_loan_amt' ||
							$k== 'sixth_form_installment' ||
							$k== 'sixth_form_insta_duration' ||
							$k== 'sixth_form_insta_amt' ||
							$k== 'tenth_form_name_ml' ||
							$k== 'tenth_form_loan_amount' ||
							$k== 'tenth_form_pay_mode' ||
							$k== 'tenth_form_installment' ||
							$k== 'tenth_form_inst_amt'){
								//DO NOTHING
							}else{
							$fields .= "$k, ";	
							if($k!='formstatus' || $k!='borrower_id'){
								   	if($v=='')
									$values .= "NULL, ";
									else
									$values .= "'$v', ";	
								}else{
									$values .= "'$v', ";
								}
								
							}
							##############################

							
						}
				    }
				    $created_at = date('Y-m-d H:i:s', time());
					$fields .= "created_at, ";	
					$values .= "'$created_at', ";
				    $fields = rtrim($fields,", ");
				    $values = rtrim($values,", ");
				    $query .= $fields.") VALUES(".$values.")";
				    
				    try {
				      //echo $query; die();
				      $sql = $this->db->query($query);
				      if($sql) { 
				      	$insert_id = $this->db->get_last_insert_id();
				      	/**********************Customer Entry*********************/ 
				      	$online_apps_id = $insert_id;
				      	//$borrower_id = $this->borrower_info($online_apps_id);
				      	//$this->db->query("UPDATE onlineapps set borrower_id=$borrower_id where id=$insert_id");
						/*******************************************************/ 
				      	echo  $insert_id; 
				      }
				      else
				      {
				      	echo $this->db->error_message();
				      }
				    } catch (Exception $e) {
				        echo $e->getMessage();
				    }	
			}
			
			

			die();
		}//end of $_POST
		###################

		###################
		$override = 0;
		if (isset($_REQUEST['id'])) {
			$id = $_REQUEST['id'];
			$this->update_interviewer($id);
			$data['id']=$id;
			$formdata = $this->db->query("SELECT * from onlineapps where id=$id");
			if(mysqli_num_rows($formdata) >0){
				$rows = mysqli_fetch_assoc($formdata);
				//echo $r['third_form_name'];
				/*****************************************************/ 
				if($rows['third_form_bankruptcy']==1 ||
					$rows['third_form_self_employed']==1 ||
					$rows['third_form_incomeproof']==0 ||
					$rows['third_form_political']==1 ||
					$rows['third_form_dormitory']==1
					){
					$override=1;
					/*NOW CHECK, IF THERE IS NULL VALUE FOR OVERRIDE
					  IT MEANS, USER DID NOT SAVE IT IN DB AND HENCE THERE IS NULL VALUE.
					  IF THERE IS NULL VALUE, THEN SYSTEM WILL AUTO DETECT FOR OVERRIDE	*/

					//$data['overridvalue'] = $override; 
				}
				/*****************************************************/ 
				$nric1 = $rows['third_form_fin'];
				$nric2 = $rows['twelth_form_finno'];
				$br = $this->db->query("SELECT borrower_remarks from onlineapps_remarks where nicr='$nric1' OR nicr='$nric2' LIMIT 1");
				if(mysqli_num_rows($br) >0){

					$rows1 = mysqli_fetch_assoc($br);
					//print_r($rows1);
					$data['borrower_remarks'] = $rows1['borrower_remarks'];


				}
			/*****************************************************/
				if($rows['override'] === NULL){
						//it means, it is null or empty
						$rows['override'] = $override;

					}
				$data['rows'] = $rows;

			}
			

		}//end id check
		
		$mlcb_nationality_hash = $this->db->get_hash("SELECT id, name FROM countries WHERE name = 'Singapore Citizen'");
		$mlcb_nationality_hash += $this->db->get_hash("SELECT id, name FROM countries WHERE name not in ('Singapore Permanent Resident', 'Singapore Citizen', 'Unknown', 'Non-S\'pore Citizen') AND name != '' ORDER BY name");
		$element_name = drop_down_a('eightth_form_race', $mlcb_nationality_hash, $rows['eightth_form_race'], true);
		$data['eightthformrace'] = $element_name;
		$element_name1 = drop_down_a('fifth_form_race', $mlcb_nationality_hash, $rows['fifth_form_race'], true);
		$data['fifthformrace'] = $element_name1;

		$element_name2 = drop_down_a('nineth_form_nationality', $mlcb_nationality_hash, $rows['nineth_form_nationality'], true);
		$data['ninethformnationality'] = $element_name2;
		$element_name3 = drop_down_a('nineth_form_nationality2', $mlcb_nationality_hash,$rows['nineth_form_nationality2'], true);
		$data['ninethformnationality2'] = $element_name3;

		$element_name4 = drop_down_a('fifth_form_nationality', $mlcb_nationality_hash, $rows['fifth_form_nationality'], true);
		$data['fifthformnationality'] = $element_name4;

		$element_name5 = drop_down_a('fifth_form_nationalit2', $mlcb_nationality_hash, $rows['fifth_form_nationalit2'], true);
		$data['fifthformnationality2'] = $element_name5;

		$element_name6 = drop_down_a('eightth_form_nationalit', $mlcb_nationality_hash, $rows['eightth_form_nationalit'], true);
		$data['eightthformnationality'] = $element_name6;

		$call_number = $this->call_number($id);
		//print_r($call_number); die();
		$data['call_number'] = $call_number;
		//print_r($data);
		//die();
		die($this->load->view("oa_cap/online_application_staffedit_old", $data, true));
	}
	function staffedit(){

		if($_POST){
			if(isset($_POST['fifth_form_noc_age'])){
				$fifth_form_noc_age = $_POST['fifth_form_noc_age'];
				$fifth_form_noc_agec = '';
				foreach ($fifth_form_noc_age as $key => $value) {
					$fifth_form_noc_agec .= $value.",";
				}
				$fifth_form_noc_agec = rtrim($fifth_form_noc_agec,",");
				$_POST['fifth_form_noc_age'] = $fifth_form_noc_agec;
			}
			if(isset($_POST['sixth_form_loan_date'])){
				$parnumber=$_POST['sixth_form_loan_date'];
				$sixth_form_loan_date='';
				$sixth_form_name_of_m='';
				$sixth_form_loan_amt='';
				$sixth_form_installment='';
				$sixth_form_insta_duration='';
				$sixth_form_insta_amt='';
				$sixth_form ='';
		        foreach ($parnumber as $key => $value) {

		            $sixth_form_loan_date = $value; 
		            $sixth_form_loan_date = date("Y-m-d", strtotime($sixth_form_loan_date));
		            $sixth_form_name_of_m = $_POST['sixth_form_name_of_m'][$key];
		            $sixth_form_loan_amt = $_POST['sixth_form_loan_amt'][$key];
		            $sixth_form_installment = $_POST['sixth_form_installment'][$key];
		            $sixth_form_insta_duration = $_POST['sixth_form_insta_duration'][$key];
		            $sixth_form_insta_amt = $_POST['sixth_form_insta_amt'][$key];
		            $sixth_form .= "loan_date: $value, name_of_m: $sixth_form_name_of_m, loan_amt: $sixth_form_loan_amt, installment: $sixth_form_installment, insta_duration: $sixth_form_insta_duration, insta_amt: $sixth_form_insta_amt<br />";
		        }
		        $sixth_form = rtrim($sixth_form,"<br />");
		        $_POST['sixth_form_loan_date'] = $sixth_form;
		        //echo $_POST['sixth_form_loan_date'];die();

			}//if(isset($_POST['sixth_form_loan_date']))

			if(isset($_POST['tenth_form_date'])){
				$parnumber=$_POST['tenth_form_date'];
				$tenth_form_date='';
				$tenth_form_name_ml='';
				$tenth_form_loan_amount='';
				$tenth_form_pay_mode='';
				$tenth_form_installment='';
				$tenth_form_inst_amt='';
				$tenth_form ='';
		        foreach ($parnumber as $key => $value) {
		            $tenth_form_date = $value; 
		            $tenth_form_date = date("Y-m-d", strtotime($tenth_form_date));
		            $tenth_form_name_ml = $_POST['tenth_form_name_ml'][$key];
		            $tenth_form_loan_amount = $_POST['tenth_form_loan_amount'][$key];
		            $tenth_form_pay_mode = $_POST['tenth_form_pay_mode'][$key];
		            $tenth_form_installment = $_POST['tenth_form_installment'][$key];
		            $tenth_form_inst_amt = $_POST['tenth_form_inst_amt'][$key];
		            $tenth_form .= "loan_date: $value, name_of_m: $tenth_form_name_ml, loan_amt: $tenth_form_loan_amount, pay_mode: $tenth_form_pay_mode, insta_duration: $tenth_form_installment, insta_amt: $tenth_form_inst_amt<br />";
		        }
		        $_POST['tenth_form_date'] = $tenth_form;
		        //echo $_POST['tenth_form_date'];die();

			}//if(isset($_POST['tenth_form_date']))

			//die();
			//$test = print_r($_POST);  echo "<pre>$test</pre>";die();
			$t = $_POST;
			$fields = '';
			$values = '';
			//echo 'lid='.$_POST['lid']; die();
			//echo '17'; die();
			if(isset($_POST['lid']) && $_POST['lid']!=''){
				//UPDATE QUERY GOES HERE
				$col='';
				$query = "UPDATE onlineapps SET ";	
				foreach ($t as $k => $v) {
						if($k!='lid'){
							###CHECK FOR RADIOBUTTONS
							if($v=='yes') $v=1;
							if($v=='no')  $v=0;
							#########################
							#####CHANGE THE DATE FORMAT###
							if($k=='fifth_form_dob' || 
							$k=='fifth_form_doa' ||	
							$k=='eightth_form_passexp_date' || 
							$k=='eightth_form_doa' ||
							//$k=='sixth_form_loan_date' ||
							$k=='seventh_form_date' ||
							$k=='eightth_form_dob' ||
							$k=='fifth_form_passexp_date' ||
							$k=='fifth_form_workpassexp_date' ||
							$k=='eightth_form_workpassexp_date' ||
							$k=='tenth_form_date_aaplicant' ||
							$k=='followup_date')
							$v = date("Y-m-d", strtotime($v));
							##############################
							######SKIP FEW FIELDS#########
							if($k=='sixth_form_name_of_m' ||
							$k== 'sixth_form_loan_amt' ||
							$k== 'sixth_form_installment' ||
							$k== 'sixth_form_insta_duration' ||
							$k== 'sixth_form_insta_amt' ||
							$k== 'tenth_form_name_ml' ||
							$k== 'tenth_form_loan_amount' ||
							$k== 'tenth_form_pay_mode' ||
							$k== 'tenth_form_installment' ||
							$k=='borrower_remarks' ||
							$k== 'tenth_form_inst_amt'){
								//DO NOTHING
							}else{
								if($k!='formstatus' || $k!='borrower_id'){
								   	if($v=='')
									$col .= "$k=NULL, ";
									else
									$col .= "$k='$v', ";	
								}else{
									$col .= "$k='$v', ";
								}
									
							}
							##############################
							
						}
				    }
				$updated_at = date('Y-m-d H:i:s', time());    
				$col .= "updated_at='$updated_at', ";    
				$col = rtrim($col,", ");
				$id = $_POST['lid'];
				$query .= $col." WHERE id=$id";
				//echo $query; die();
				try {
				      $sql = $this->db->query($query);
				      if($sql) { 
				/**********************Customer Entry*********************/ 
				      	$online_apps_id = $id;
				      	//$this->borrower_info($online_apps_id);
				/*******************************************************/ 
				 		$nric1 = '';
						$nric2 = '';
						if(isset($_POST['third_form_fin'])){
							$nric1 = $_POST['third_form_fin'];
						}
						if(isset($_POST['twelth_form_finno'])){
							$nric2 = $_POST['twelth_form_finno'];
						}
						
						if(($nric1!='' || $nric2!='') && isset($_POST['borrower_remarks'])){
							if($nric1!=''){
								
								$this->set_borrower_remarks($nric1,$_POST['borrower_remarks']);
							}
							if($nric2!=''){
								
								$this->set_borrower_remarks($nric2,$_POST['borrower_remarks']);
							}
							
						}
				/*****************************************************/ 
				      	echo  $_POST['lid']; 
				      }
				      else
				      {
				      	echo $this->db->error_message();
				      }
				    } catch (Exception $e) {
				        echo $e->getMessage();
				    }


			}//end if
			else
			{
				//INSERT QUERY GOES HERE
					$query = 'INSERT INTO onlineapps (';
					foreach ($t as $k => $v) {
						if($k!='lid'){
							//$fields .= "$k, ";
							###CHECK FOR RADIOBUTTONS
							if($v=='yes') $v=1;
							if($v=='no')  $v=0;
							#########################
							#####CHANGE THE DATE FORMAT###
							if($k=='fifth_form_dob' || 
							$k=='fifth_form_doa' ||
							$k=='eightth_form_passexp_date' || 
							$k=='eightth_form_doa' ||
							//$k=='sixth_form_loan_date' ||
							$k=='seventh_form_date' ||
							$k=='eightth_form_dob' ||
							$k=='fifth_form_passexp_date' ||
							$k=='fifth_form_workpassexp_date' ||
							$k=='eightth_form_workpassexp_date' ||
							$k=='tenth_form_date_aaplicant' || 
							$k=='followup_date') 
							$v = date("Y-m-d", strtotime($v));
							##############################
							######SKIP FEW FIELDS#########
							if($k=='sixth_form_name_of_m' ||
							$k== 'sixth_form_loan_amt' ||
							$k== 'sixth_form_installment' ||
							$k== 'sixth_form_insta_duration' ||
							$k== 'sixth_form_insta_amt' ||
							$k== 'tenth_form_name_ml' ||
							$k== 'tenth_form_loan_amount' ||
							$k== 'tenth_form_pay_mode' ||
							$k== 'tenth_form_installment' ||
							$k== 'tenth_form_inst_amt'){
								//DO NOTHING
							}else{
							$fields .= "$k, ";	
							if($k!='formstatus' || $k!='borrower_id'){
								   	if($v=='')
									$values .= "NULL, ";
									else
									$values .= "'$v', ";	
								}else{
									$values .= "'$v', ";
								}
								
							}
							##############################

							
						}
				    }
				    $created_at = date('Y-m-d H:i:s', time());
					$fields .= "created_at, ";	
					$values .= "'$created_at', ";
				    $fields = rtrim($fields,", ");
				    $values = rtrim($values,", ");
				    $query .= $fields.") VALUES(".$values.")";
				    
				    try {
				      //echo $query; die();
				      $sql = $this->db->query($query);
				      if($sql) { 
				      	$insert_id = $this->db->get_last_insert_id();
				      	/**********************Customer Entry*********************/ 
				      	$online_apps_id = $insert_id;
				      	//$borrower_id = $this->borrower_info($online_apps_id);
				      	//$this->db->query("UPDATE onlineapps set borrower_id=$borrower_id where id=$insert_id");
						/*******************************************************/ 
				      	echo  $insert_id; 
				      }
				      else
				      {
				      	echo $this->db->error_message();
				      }
				    } catch (Exception $e) {
				        echo $e->getMessage();
				    }	
			}
			
			

			die();
		}//end of $_POST
		###################

		###################
		$override = 0;
		if (isset($_REQUEST['id'])) {
			$id = $_REQUEST['id'];
			$this->update_interviewer($id);
			$data['id']=$id;
			$formdata = $this->db->query("SELECT * from onlineapps where id=$id");
			if(mysqli_num_rows($formdata) >0){
				$rows = mysqli_fetch_assoc($formdata);
				//echo $r['third_form_name'];
				/*****************************************************/ 
				if($rows['third_form_bankruptcy']==1 ||
					$rows['third_form_self_employed']==1 ||
					$rows['third_form_incomeproof']==0 ||
					$rows['third_form_political']==1 ||
					$rows['third_form_dormitory']==1
					){
					$override=1;
					/*NOW CHECK, IF THERE IS NULL VALUE FOR OVERRIDE
					  IT MEANS, USER DID NOT SAVE IT IN DB AND HENCE THERE IS NULL VALUE.
					  IF THERE IS NULL VALUE, THEN SYSTEM WILL AUTO DETECT FOR OVERRIDE	*/

					//$data['overridvalue'] = $override; 
				}
				/*****************************************************/ 
				$nric1 = $rows['third_form_fin'];
				$nric2 = $rows['twelth_form_finno'];
				$br = $this->db->query("SELECT borrower_remarks from onlineapps_remarks where nicr='$nric1' OR nicr='$nric2' LIMIT 1");
				if(mysqli_num_rows($br) >0){

					$rows1 = mysqli_fetch_assoc($br);
					//print_r($rows1);
					$data['borrower_remarks'] = $rows1['borrower_remarks'];


				}
			/*****************************************************/
				if($rows['override'] === NULL){
						//it means, it is null or empty
						$rows['override'] = $override;

					}
				$data['rows'] = $rows;

			}
			

		}//end id check
		
		$mlcb_nationality_hash = $this->db->get_hash("SELECT id, name FROM countries WHERE name = 'Singapore Citizen'");
		$mlcb_nationality_hash += $this->db->get_hash("SELECT id, name FROM countries WHERE name not in ('Singapore Permanent Resident', 'Singapore Citizen', 'Unknown', 'Non-S\'pore Citizen') AND name != '' ORDER BY name");
		$element_name = drop_down_a('eightth_form_race', $mlcb_nationality_hash, $rows['eightth_form_race'], true);
		$data['eightthformrace'] = $element_name;
		$element_name1 = drop_down_a('fifth_form_race', $mlcb_nationality_hash, $rows['fifth_form_race'], true);
		$data['fifthformrace'] = $element_name1;

		$element_name2 = drop_down_a('nineth_form_nationality', $mlcb_nationality_hash, $rows['nineth_form_nationality'], true);
		$data['ninethformnationality'] = $element_name2;
		$element_name3 = drop_down_a('nineth_form_nationality2', $mlcb_nationality_hash,$rows['nineth_form_nationality2'], true);
		$data['ninethformnationality2'] = $element_name3;

		$element_name4 = drop_down_a('fifth_form_nationality', $mlcb_nationality_hash, $rows['fifth_form_nationality'], true);
		$data['fifthformnationality'] = $element_name4;

		$element_name5 = drop_down_a('fifth_form_nationalit2', $mlcb_nationality_hash, $rows['fifth_form_nationalit2'], true);
		$data['fifthformnationality2'] = $element_name5;

		$element_name6 = drop_down_a('eightth_form_nationalit', $mlcb_nationality_hash, $rows['eightth_form_nationalit'], true);
		$data['eightthformnationality'] = $element_name6;

		$call_number = $this->call_number($id);
		//print_r($call_number); die();
		$data['call_number'] = $call_number;
		//print_r($data);
		//die();
		die($this->load->view("oa_cap/online_application_staffedit", $data, true));
	}
	function editclone(){

		if($_POST){
			$date = date("Y-m-d");
			if(isset($_POST['fifth_form_noc_age'])){
				$fifth_form_noc_age = $_POST['fifth_form_noc_age'];
				$fifth_form_noc_agec = '';
				foreach ($fifth_form_noc_age as $key => $value) {
					$fifth_form_noc_agec .= $value.",";
				}
				$fifth_form_noc_agec = rtrim($fifth_form_noc_agec,",");
				$_POST['fifth_form_noc_age'] = $fifth_form_noc_agec;
			}
			if(isset($_POST['sixth_form_loan_date'])){
				$parnumber=$_POST['sixth_form_loan_date'];
				$sixth_form_loan_date='';
				$sixth_form_name_of_m='';
				$sixth_form_loan_amt='';
				$sixth_form_installment='';
				$sixth_form_insta_duration='';
				$sixth_form_insta_amt='';
				$sixth_form ='';
		        foreach ($parnumber as $key => $value) {

		            $sixth_form_loan_date = $value; 
		            $sixth_form_loan_date = date("Y-m-d", strtotime($sixth_form_loan_date));
		            $sixth_form_name_of_m = $_POST['sixth_form_name_of_m'][$key];
		            $sixth_form_loan_amt = $_POST['sixth_form_loan_amt'][$key];
		            $sixth_form_installment = $_POST['sixth_form_installment'][$key];
		            $sixth_form_insta_duration = $_POST['sixth_form_insta_duration'][$key];
		            $sixth_form_insta_amt = $_POST['sixth_form_insta_amt'][$key];
		            $sixth_form .= "loan_date: $value, name_of_m: $sixth_form_name_of_m, loan_amt: $sixth_form_loan_amt, installment: $sixth_form_installment, insta_duration: $sixth_form_insta_duration, insta_amt: $sixth_form_insta_amt<br />";
		        }
		        $sixth_form = rtrim($sixth_form,"<br />");
		        $_POST['sixth_form_loan_date'] = $sixth_form;
		        //echo $_POST['sixth_form_loan_date'];die();

			}//if(isset($_POST['sixth_form_loan_date']))

			if(isset($_POST['tenth_form_date'])){
				$parnumber=$_POST['tenth_form_date'];
				$tenth_form_date='';
				$tenth_form_name_ml='';
				$tenth_form_loan_amount='';
				$tenth_form_pay_mode='';
				$tenth_form_installment='';
				$tenth_form_inst_amt='';
				$tenth_form ='';
		        foreach ($parnumber as $key => $value) {
		            $tenth_form_date = $value; 
		            $tenth_form_date = date("Y-m-d", strtotime($tenth_form_date));
		            $tenth_form_name_ml = $_POST['tenth_form_name_ml'][$key];
		            $tenth_form_loan_amount = $_POST['tenth_form_loan_amount'][$key];
		            $tenth_form_pay_mode = $_POST['tenth_form_pay_mode'][$key];
		            $tenth_form_installment = $_POST['tenth_form_installment'][$key];
		            $tenth_form_inst_amt = $_POST['tenth_form_inst_amt'][$key];
		            $tenth_form .= "loan_date: $value, name_of_m: $tenth_form_name_ml, loan_amt: $tenth_form_loan_amount, pay_mode: $tenth_form_pay_mode, insta_duration: $tenth_form_installment, insta_amt: $tenth_form_inst_amt<br />";
		        }
		        $_POST['tenth_form_date'] = $tenth_form;
		        //echo $_POST['tenth_form_date'];die();

			}//if(isset($_POST['tenth_form_date']))

			//die();
			//$test = print_r($_POST);  echo "<pre>$test</pre>";die();
			$t = $_POST;
			$fields = '';
			$values = '';
			//echo 'lid='.$_POST['lid']; die();
			//echo '17'; die();
			if(isset($_POST['lid']) && $_POST['lid']!=''){
				//UPDATE QUERY GOES HERE
				$col='';
				$query = "UPDATE onlineapps SET ";	
				foreach ($t as $k => $v) {
						if($k!='lid'){
							###CHECK FOR RADIOBUTTONS
							if($v=='yes') $v=1;
							if($v=='no')  $v=0;
							#########################
							#####CHANGE THE DATE FORMAT###
							if($k=='fifth_form_dob' || 
							$k=='fifth_form_doa' ||	
							$k=='eightth_form_passexp_date' || 
							$k=='eightth_form_doa' ||
							//$k=='sixth_form_loan_date' ||
							$k=='seventh_form_date' ||
							$k=='eightth_form_dob' ||
							$k=='fifth_form_passexp_date' ||
							$k=='fifth_form_workpassexp_date' ||
							$k=='eightth_form_workpassexp_date' ||
							$k=='tenth_form_date_aaplicant') 
							$v = date("Y-m-d", strtotime($v));
							##############################
							######SKIP FEW FIELDS#########
							if($k=='sixth_form_name_of_m' ||
							$k== 'sixth_form_loan_amt' ||
							$k== 'sixth_form_installment' ||
							$k== 'sixth_form_insta_duration' ||
							$k== 'sixth_form_insta_amt' ||
							$k== 'tenth_form_name_ml' ||
							$k== 'tenth_form_loan_amount' ||
							$k== 'tenth_form_pay_mode' ||
							$k== 'tenth_form_installment' ||
							$k== 'tenth_form_inst_amt'){
								//DO NOTHING
							}else{
								if($k!='formstatus' || $k!='borrower_id'){
								   	if($v=='')
									$col .= "$k=NULL, ";
									else
									$col .= "$k='$v', ";	
								}else{
									$col .= "$k='$v', ";
								}
									
							}
							##############################
							
						}
				    }
				$updated_at = date('Y-m-d H:i:s', time());    
				$col .= "updated_at='$updated_at', ";    
				$col = rtrim($col,", ");
				$id = $_POST['lid'];
				$query .= $col." WHERE id=$id";
				//echo $query; die();
				try {
				      $sql = $this->db->query($query);
				      if($sql) { 
				/**********************Customer Entry*********************/ 
				      	$online_apps_id = $id;
				      	//$this->borrower_info($online_apps_id);
				/*******************************************************/ 
				      	echo  $_POST['lid']; 
				      }
				      else
				      {
				      	echo $this->db->error_message();
				      }
				    } catch (Exception $e) {
				        echo $e->getMessage();
				    }


			}//end if
			else
			{
				//INSERT QUERY GOES HERE
					$query = 'INSERT INTO onlineapps (';
					foreach ($t as $k => $v) {
						if($k!='lid'){
							//$fields .= "$k, ";
							###CHECK FOR RADIOBUTTONS
							if($v=='yes') $v=1;
							if($v=='no')  $v=0;
							#########################
							#####CHANGE THE DATE FORMAT###
							if($k=='fifth_form_dob' || 
							$k=='fifth_form_doa' ||
							$k=='eightth_form_passexp_date' || 
							$k=='eightth_form_doa' ||
							//$k=='sixth_form_loan_date' ||
							$k=='seventh_form_date' ||
							$k=='eightth_form_dob' ||
							$k=='fifth_form_passexp_date' ||
							$k=='fifth_form_workpassexp_date' ||
							$k=='eightth_form_workpassexp_date' ||
							$k=='tenth_form_date_aaplicant') 
							$v = date("Y-m-d", strtotime($v));
							##############################
							######SKIP FEW FIELDS#########
							if($k=='sixth_form_name_of_m' ||
							$k== 'sixth_form_loan_amt' ||
							$k== 'sixth_form_installment' ||
							$k== 'sixth_form_insta_duration' ||
							$k== 'sixth_form_insta_amt' ||
							$k== 'tenth_form_name_ml' ||
							$k== 'tenth_form_loan_amount' ||
							$k== 'tenth_form_pay_mode' ||
							$k== 'tenth_form_installment' ||
							$k== 'tenth_form_inst_amt'){
								//DO NOTHING
							}else{
							$fields .= "$k, ";	
							if($k!='formstatus' || $k!='borrower_id'){
								   	if($v=='')
									$values .= "NULL, ";
									else
									$values .= "'$v', ";	
								}else{
									$values .= "'$v', ";
								}
								
							}
							##############################

							
						}
				    }
				    $created_at = date('Y-m-d H:i:s', time());
					$fields .= "created_at, ";	
					$values .= "'$created_at', ";
					$fields .= "date, ";	
					$values .= "'$date', ";
				    $fields = rtrim($fields,", ");
				    $values = rtrim($values,", ");
				    $query .= $fields.") VALUES(".$values.")";
				    
				    try {
				      //echo $query; die();
				      $sql = $this->db->query($query);
				      if($sql) { 
				      	$insert_id = $this->db->get_last_insert_id();
				      	/**********************Customer Entry*********************/ 
				      	$online_apps_id = $insert_id;
				      	$this->create_new_queue($insert_id);
						/*******************************************************/ 
				      	echo  $insert_id; 
				      }
				      else
				      {
				      	echo $this->db->error_message();
				      }
				    } catch (Exception $e) {
				        echo $e->getMessage();
				    }	
			}
			
			

			die();
		}//end of $_POST
		###################

		###################
		if (isset($_REQUEST['id'])) {
			$id = $_REQUEST['id'];
			$data['id']=$id;
			$formdata = $this->db->query("SELECT * from onlineapps where id=$id");
			if(mysqli_num_rows($formdata) >0){
				$rows = mysqli_fetch_assoc($formdata);
				//echo $r['third_form_name'];
				$data['rows'] = $rows;
			}
			

		}//end id check
		
		$mlcb_nationality_hash = $this->db->get_hash("SELECT id, name FROM countries WHERE name = 'Singapore Citizen'");
		$mlcb_nationality_hash += $this->db->get_hash("SELECT id, name FROM countries WHERE name not in ('Singapore Permanent Resident', 'Singapore Citizen', 'Unknown', 'Non-S\'pore Citizen') AND name != '' ORDER BY name");
		$element_name = drop_down_a('eightth_form_race', $mlcb_nationality_hash, $rows['eightth_form_race'], true);
		$data['eightthformrace'] = $element_name;
		$element_name1 = drop_down_a('fifth_form_race', $mlcb_nationality_hash, $rows['fifth_form_race'], true);
		$data['fifthformrace'] = $element_name1;

		$element_name2 = drop_down_a('nineth_form_nationality', $mlcb_nationality_hash, $rows['nineth_form_nationality'], true);
		$data['ninethformnationality'] = $element_name2;
		$element_name3 = drop_down_a('nineth_form_nationality2', $mlcb_nationality_hash,$rows['nineth_form_nationality2'], true);
		$data['ninethformnationality2'] = $element_name3;

		$element_name4 = drop_down_a('fifth_form_nationality', $mlcb_nationality_hash, $rows['fifth_form_nationality'], true);
		$data['fifthformnationality'] = $element_name4;

		$element_name5 = drop_down_a('fifth_form_nationalit2', $mlcb_nationality_hash, $rows['fifth_form_nationalit2'], true);
		$data['fifthformnationality2'] = $element_name5;

		$element_name6 = drop_down_a('eightth_form_nationalit', $mlcb_nationality_hash, $rows['eightth_form_nationalit'], true);
		$data['eightthformnationality'] = $element_name6;
		die($this->load->view("oa_cap/online_application_homeclone", $data, true));
	}
	function edit(){

		if($_POST){
			if(isset($_POST['fifth_form_noc_age'])){
				$fifth_form_noc_age = $_POST['fifth_form_noc_age'];
				$fifth_form_noc_agec = '';
				foreach ($fifth_form_noc_age as $key => $value) {
					$fifth_form_noc_agec .= $value.",";
				}
				$fifth_form_noc_agec = rtrim($fifth_form_noc_agec,",");
				$_POST['fifth_form_noc_age'] = $fifth_form_noc_agec;
			}
			if(isset($_POST['sixth_form_loan_date'])){
				$parnumber=$_POST['sixth_form_loan_date'];
				$sixth_form_loan_date='';
				$sixth_form_name_of_m='';
				$sixth_form_loan_amt='';
				$sixth_form_installment='';
				$sixth_form_insta_duration='';
				$sixth_form_insta_amt='';
				$sixth_form ='';
		        foreach ($parnumber as $key => $value) {

		            $sixth_form_loan_date = $value; 
		            $sixth_form_loan_date = date("Y-m-d", strtotime($sixth_form_loan_date));
		            $sixth_form_name_of_m = $_POST['sixth_form_name_of_m'][$key];
		            $sixth_form_loan_amt = $_POST['sixth_form_loan_amt'][$key];
		            $sixth_form_installment = $_POST['sixth_form_installment'][$key];
		            $sixth_form_insta_duration = $_POST['sixth_form_insta_duration'][$key];
		            $sixth_form_insta_amt = $_POST['sixth_form_insta_amt'][$key];
		            $sixth_form .= "loan_date: $value, name_of_m: $sixth_form_name_of_m, loan_amt: $sixth_form_loan_amt, installment: $sixth_form_installment, insta_duration: $sixth_form_insta_duration, insta_amt: $sixth_form_insta_amt<br />";
		        }
		        $sixth_form = rtrim($sixth_form,"<br />");
		        $_POST['sixth_form_loan_date'] = $sixth_form;
		        //echo $_POST['sixth_form_loan_date'];die();

			}//if(isset($_POST['sixth_form_loan_date']))

			if(isset($_POST['tenth_form_date'])){
				$parnumber=$_POST['tenth_form_date'];
				$tenth_form_date='';
				$tenth_form_name_ml='';
				$tenth_form_loan_amount='';
				$tenth_form_pay_mode='';
				$tenth_form_installment='';
				$tenth_form_inst_amt='';
				$tenth_form ='';
		        foreach ($parnumber as $key => $value) {
		            $tenth_form_date = $value; 
		            $tenth_form_date = date("Y-m-d", strtotime($tenth_form_date));
		            $tenth_form_name_ml = $_POST['tenth_form_name_ml'][$key];
		            $tenth_form_loan_amount = $_POST['tenth_form_loan_amount'][$key];
		            $tenth_form_pay_mode = $_POST['tenth_form_pay_mode'][$key];
		            $tenth_form_installment = $_POST['tenth_form_installment'][$key];
		            $tenth_form_inst_amt = $_POST['tenth_form_inst_amt'][$key];
		            $tenth_form .= "loan_date: $value, name_of_m: $tenth_form_name_ml, loan_amt: $tenth_form_loan_amount, pay_mode: $tenth_form_pay_mode, insta_duration: $tenth_form_installment, insta_amt: $tenth_form_inst_amt<br />";
		        }
		        $_POST['tenth_form_date'] = $tenth_form;
		        //echo $_POST['tenth_form_date'];die();

			}//if(isset($_POST['tenth_form_date']))

			//die();
			//$test = print_r($_POST);  echo "<pre>$test</pre>";die();
			$t = $_POST;
			$fields = '';
			$values = '';
			//echo 'lid='.$_POST['lid']; die();
			//echo '17'; die();
			if(isset($_POST['lid']) && $_POST['lid']!=''){
				//UPDATE QUERY GOES HERE
				$col='';
				$query = "UPDATE onlineapps SET ";	
				foreach ($t as $k => $v) {
						if($k!='lid'){
							###CHECK FOR RADIOBUTTONS
							if($v=='yes') $v=1;
							if($v=='no')  $v=0;
							#########################
							#####CHANGE THE DATE FORMAT###
							if($k=='fifth_form_dob' || 
							$k=='fifth_form_doa' ||	
							$k=='eightth_form_passexp_date' || 
							$k=='eightth_form_doa' ||
							//$k=='sixth_form_loan_date' ||
							$k=='seventh_form_date' ||
							$k=='eightth_form_dob' ||
							$k=='fifth_form_passexp_date' ||
							$k=='fifth_form_workpassexp_date' ||
							$k=='eightth_form_workpassexp_date' ||
							$k=='tenth_form_date_aaplicant') 
							$v = date("Y-m-d", strtotime($v));
							##############################
							######SKIP FEW FIELDS#########
							if($k=='sixth_form_name_of_m' ||
							$k== 'sixth_form_loan_amt' ||
							$k== 'sixth_form_installment' ||
							$k== 'sixth_form_insta_duration' ||
							$k== 'sixth_form_insta_amt' ||
							$k== 'tenth_form_name_ml' ||
							$k== 'tenth_form_loan_amount' ||
							$k== 'tenth_form_pay_mode' ||
							$k== 'tenth_form_installment' ||
							$k== 'tenth_form_inst_amt'){
								//DO NOTHING
							}else{
								if($k!='formstatus' || $k!='borrower_id'){
								   	if($v=='')
									$col .= "$k=NULL, ";
									else
									$col .= "$k='$v', ";	
								}else{
									$col .= "$k='$v', ";
								}
									
							}
							##############################
							
						}
				    }
				$updated_at = date('Y-m-d H:i:s', time());    
				$col .= "updated_at='$updated_at', ";    
				$col = rtrim($col,", ");
				$id = $_POST['lid'];
				$query .= $col." WHERE id=$id";
				//echo $query; die();
				try {
				      $sql = $this->db->query($query);
				      if($sql) { 
				/**********************Customer Entry*********************/ 
				      	$online_apps_id = $id;
				      	//$this->borrower_info($online_apps_id);
				/*******************************************************/ 
				      	echo  $_POST['lid']; 
				      }
				      else
				      {
				      	echo $this->db->error_message();
				      }
				    } catch (Exception $e) {
				        echo $e->getMessage();
				    }


			}//end if
			else
			{
				//INSERT QUERY GOES HERE
					$query = 'INSERT INTO onlineapps (';
					foreach ($t as $k => $v) {
						if($k!='lid'){
							//$fields .= "$k, ";
							###CHECK FOR RADIOBUTTONS
							if($v=='yes') $v=1;
							if($v=='no')  $v=0;
							#########################
							#####CHANGE THE DATE FORMAT###
							if($k=='fifth_form_dob' || 
							$k=='fifth_form_doa' ||
							$k=='eightth_form_passexp_date' || 
							$k=='eightth_form_doa' ||
							//$k=='sixth_form_loan_date' ||
							$k=='seventh_form_date' ||
							$k=='eightth_form_dob' ||
							$k=='fifth_form_passexp_date' ||
							$k=='fifth_form_workpassexp_date' ||
							$k=='eightth_form_workpassexp_date' ||
							$k=='tenth_form_date_aaplicant') 
							$v = date("Y-m-d", strtotime($v));
							##############################
							######SKIP FEW FIELDS#########
							if($k=='sixth_form_name_of_m' ||
							$k== 'sixth_form_loan_amt' ||
							$k== 'sixth_form_installment' ||
							$k== 'sixth_form_insta_duration' ||
							$k== 'sixth_form_insta_amt' ||
							$k== 'tenth_form_name_ml' ||
							$k== 'tenth_form_loan_amount' ||
							$k== 'tenth_form_pay_mode' ||
							$k== 'tenth_form_installment' ||
							$k== 'tenth_form_inst_amt'){
								//DO NOTHING
							}else{
							$fields .= "$k, ";	
							if($k!='formstatus' || $k!='borrower_id'){
								   	if($v=='')
									$values .= "NULL, ";
									else
									$values .= "'$v', ";	
								}else{
									$values .= "'$v', ";
								}
								
							}
							##############################

							
						}
				    }
				    $created_at = date('Y-m-d H:i:s', time());
					$fields .= "created_at, ";	
					$values .= "'$created_at', ";
				    $fields = rtrim($fields,", ");
				    $values = rtrim($values,", ");
				    $query .= $fields.") VALUES(".$values.")";
				    
				    try {
				      //echo $query; die();
				      $sql = $this->db->query($query);
				      if($sql) { 
				      	$insert_id = $this->db->get_last_insert_id();
				      	/**********************Customer Entry*********************/ 
				      	$online_apps_id = $insert_id;
				      	//$borrower_id = $this->borrower_info($online_apps_id);
				      	//$this->db->query("UPDATE onlineapps set borrower_id=$borrower_id where id=$insert_id");
						/*******************************************************/ 
				      	echo  $insert_id; 
				      }
				      else
				      {
				      	echo $this->db->error_message();
				      }
				    } catch (Exception $e) {
				        echo $e->getMessage();
				    }	
			}
			
			

			die();
		}//end of $_POST
		###################

		###################
		if (isset($_REQUEST['id'])) {
			$id = $_REQUEST['id'];
			$data['id']=$id;
			$formdata = $this->db->query("SELECT * from onlineapps where id=$id");
			if(mysqli_num_rows($formdata) >0){
				$rows = mysqli_fetch_assoc($formdata);
				//echo $r['third_form_name'];
				$data['rows'] = $rows;
			}
			

		}//end id check
		
		$mlcb_nationality_hash = $this->db->get_hash("SELECT id, name FROM countries WHERE name = 'Singapore Citizen'");
		$mlcb_nationality_hash += $this->db->get_hash("SELECT id, name FROM countries WHERE name not in ('Singapore Permanent Resident', 'Singapore Citizen', 'Unknown', 'Non-S\'pore Citizen') AND name != '' ORDER BY name");
		$element_name = drop_down_a('eightth_form_race', $mlcb_nationality_hash, $rows['eightth_form_race'], true);
		$data['eightthformrace'] = $element_name;
		$element_name1 = drop_down_a('fifth_form_race', $mlcb_nationality_hash, $rows['fifth_form_race'], true);
		$data['fifthformrace'] = $element_name1;

		$element_name2 = drop_down_a('nineth_form_nationality', $mlcb_nationality_hash, $rows['nineth_form_nationality'], true);
		$data['ninethformnationality'] = $element_name2;
		$element_name3 = drop_down_a('nineth_form_nationality2', $mlcb_nationality_hash,$rows['nineth_form_nationality2'], true);
		$data['ninethformnationality2'] = $element_name3;

		$element_name4 = drop_down_a('fifth_form_nationality', $mlcb_nationality_hash, $rows['fifth_form_nationality'], true);
		$data['fifthformnationality'] = $element_name4;

		$element_name5 = drop_down_a('fifth_form_nationalit2', $mlcb_nationality_hash, $rows['fifth_form_nationalit2'], true);
		$data['fifthformnationality2'] = $element_name5;

		$element_name6 = drop_down_a('eightth_form_nationalit', $mlcb_nationality_hash, $rows['eightth_form_nationalit'], true);
		$data['eightthformnationality'] = $element_name6;
		die($this->load->view("oa_cap/online_application_homeedit", $data, true));
	}
	function existing(){
		if($_POST){
			if(isset($_POST['nric'])){
				$nric = $_POST['nric'];
				$query = "SELECT COALESCE(third_form_name,twelth_form_name) AS name,id,seventh_form_date,tenth_form_date_aaplicant,formtype,`date` from onlineapps where third_form_fin='$nric' OR twelth_form_finno='$nric' order by id desc limit 1";
				$sql = $this->db->query($query);
				$rows = array();
				$p=0;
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
		die($this->load->view("oa_cap/online_application_existing", $data, true));
	}
	function home(){
		/*
		type 1 -> 3,5,6,7
		type 2 -> 12,8,9,10
		*/

		if($_POST){
			$date = date("Y-m-d");
			if(isset($_POST['fifth_form_noc_age'])){
				$fifth_form_noc_age = $_POST['fifth_form_noc_age'];
				$fifth_form_noc_agec = '';
				foreach ($fifth_form_noc_age as $key => $value) {
					$fifth_form_noc_agec .= $value.",";
				}
				$fifth_form_noc_agec = rtrim($fifth_form_noc_agec,",");
				$_POST['fifth_form_noc_age'] = $fifth_form_noc_agec;
			}
			if(isset($_POST['sixth_form_loan_date'])){
				$parnumber=$_POST['sixth_form_loan_date'];
				$sixth_form_loan_date='';
				$sixth_form_name_of_m='';
				$sixth_form_loan_amt='';
				$sixth_form_installment='';
				$sixth_form_insta_duration='';
				$sixth_form_insta_amt='';
				$sixth_form ='';
		        foreach ($parnumber as $key => $value) {

		            $sixth_form_loan_date = $value; 
		            $sixth_form_loan_date = date("Y-m-d", strtotime($sixth_form_loan_date));
		            $sixth_form_name_of_m = $_POST['sixth_form_name_of_m'][$key];
		            $sixth_form_loan_amt = $_POST['sixth_form_loan_amt'][$key];
		            $sixth_form_installment = $_POST['sixth_form_installment'][$key];
		            $sixth_form_insta_duration = $_POST['sixth_form_insta_duration'][$key];
		            $sixth_form_insta_amt = $_POST['sixth_form_insta_amt'][$key];
		            $sixth_form .= "loan_date: $value, name_of_m: $sixth_form_name_of_m, loan_amt: $sixth_form_loan_amt, installment: $sixth_form_installment, insta_duration: $sixth_form_insta_duration, insta_amt: $sixth_form_insta_amt<br />";
		        }
		        $sixth_form = rtrim($sixth_form,"<br />");
		        $_POST['sixth_form_loan_date'] = $sixth_form;
		        //echo $_POST['sixth_form_loan_date'];die();

			}//if(isset($_POST['sixth_form_loan_date']))

			if(isset($_POST['tenth_form_date'])){
				$parnumber=$_POST['tenth_form_date'];
				$tenth_form_date='';
				$tenth_form_name_ml='';
				$tenth_form_loan_amount='';
				$tenth_form_pay_mode='';
				$tenth_form_installment='';
				$tenth_form_inst_amt='';
				$tenth_form ='';
		        foreach ($parnumber as $key => $value) {
		            $tenth_form_date = $value; 
		            $tenth_form_date = date("Y-m-d", strtotime($tenth_form_date));
		            $tenth_form_name_ml = $_POST['tenth_form_name_ml'][$key];
		            $tenth_form_loan_amount = $_POST['tenth_form_loan_amount'][$key];
		            $tenth_form_pay_mode = $_POST['tenth_form_pay_mode'][$key];
		            $tenth_form_installment = $_POST['tenth_form_installment'][$key];
		            $tenth_form_inst_amt = $_POST['tenth_form_inst_amt'][$key];
		            $tenth_form .= "loan_date: $value, name_of_m: $tenth_form_name_ml, loan_amt: $tenth_form_loan_amount, pay_mode: $tenth_form_pay_mode, insta_duration: $tenth_form_installment, insta_amt: $tenth_form_inst_amt<br />";
		        }
		        $_POST['tenth_form_date'] = $tenth_form;
		        //echo $_POST['tenth_form_date'];die();

			}//if(isset($_POST['tenth_form_date']))

			//die();
			//$test = print_r($_POST);  echo "<pre>$test</pre>";die();
			$t = $_POST;
			$fields = '';
			$values = '';
			//echo 'lid='.$_POST['lid']; die();
			//echo '17'; die();
			if(isset($_POST['lid']) && $_POST['lid']!=''){
				//UPDATE QUERY GOES HERE
				$col='';
				$query = "UPDATE onlineapps SET ";	
				foreach ($t as $k => $v) {
						if($k!='lid'){
							###CHECK FOR RADIOBUTTONS
							if($v=='yes') $v=1;
							if($v=='no')  $v=0;
							#########################
							#####CHANGE THE DATE FORMAT###
							if($k=='fifth_form_dob' || 
							$k=='fifth_form_doa' ||
							$k=='eightth_form_passexp_date' || 
							$k=='eightth_form_doa' ||
							//$k=='sixth_form_loan_date' ||
							$k=='seventh_form_date' ||
							$k=='eightth_form_dob' ||
							$k=='fifth_form_passexp_date' ||
							$k=='fifth_form_workpassexp_date' ||
							$k=='eightth_form_workpassexp_date' ||
							$k=='tenth_form_date_aaplicant') 
							$v = date("Y-m-d", strtotime($v));
							##############################
							######SKIP FEW FIELDS#########
							if($k=='sixth_form_name_of_m' ||
							$k== 'sixth_form_loan_amt' ||
							$k== 'sixth_form_installment' ||
							$k== 'sixth_form_insta_duration' ||
							$k== 'sixth_form_insta_amt' ||
							$k== 'tenth_form_name_ml' ||
							$k== 'tenth_form_loan_amount' ||
							$k== 'tenth_form_pay_mode' ||
							$k== 'tenth_form_installment' ||
							$k== 'tenth_form_inst_amt'){
								//DO NOTHING
							}else{
							if($k!='formstatus' || $k!='borrower_id'){
								   	if($v=='')
									$col .= "$k=NULL, ";
									else
									$col .= "$k='$v', ";	
								}else{
									$col .= "$k='$v', ";
								}	
							
							}
							##############################
							
						}
				    }
				$updated_at = date('Y-m-d H:i:s', time());
				$col .= "updated_at='$updated_at', ";    
				$col = rtrim($col,", ");
				$id = $_POST['lid'];
				$query .= $col." WHERE id=$id";

				//echo $query; die();
				try {
				      $sql = $this->db->query($query);
				      if($sql) { 
				      	/**********************Customer Entry*********************/ 
					      	$online_apps_id = $id;
					      	//$this->borrower_info($online_apps_id);
						/*******************************************************/ 
				      	echo  $_POST['lid']; 
				      }
				      else
				      {
				      	echo $this->db->error_message();
				      }
				    } catch (Exception $e) {
				        echo $e->getMessage();
				    }


			}//end if
			else
			{	
				$m_nric='';
				//INSERT QUERY GOES HERE
					$query = 'INSERT INTO onlineapps (';
					foreach ($t as $k => $v) {
						if($k!='lid'){
							//$fields .= "$k, ";
							###CHECK FOR RADIOBUTTONS
							if($v=='yes') $v=1;
							if($v=='no')  $v=0;
							#########################
							#####CHANGE THE DATE FORMAT###
							if($k=='fifth_form_dob' || 
							$k=='fifth_form_doa' ||								
							$k=='eightth_form_passexp_date' || 
							$k=='eightth_form_doa' ||
							//$k=='sixth_form_loan_date' ||
							$k=='seventh_form_date' ||
							$k=='eightth_form_dob' ||
							$k=='fifth_form_passexp_date' ||
							$k=='fifth_form_workpassexp_date' ||
							$k=='eightth_form_workpassexp_date' ||
							$k=='tenth_form_date_aaplicant') 
							$v = date("Y-m-d", strtotime($v));
							##############################
							######SKIP FEW FIELDS#########
							if($k=='sixth_form_name_of_m' ||
							$k== 'sixth_form_loan_amt' ||
							$k== 'sixth_form_installment' ||
							$k== 'sixth_form_insta_duration' ||
							$k== 'sixth_form_insta_amt' ||
							$k== 'tenth_form_name_ml' ||
							$k== 'tenth_form_loan_amount' ||
							$k== 'tenth_form_pay_mode' ||
							$k== 'tenth_form_installment' ||
							$k== 'tenth_form_inst_amt'){
								//DO NOTHING
							}else{
							$fields .= "$k, ";
							if($k!='formstatus' || $k!='borrower_id'){
								   	if($v=='')
									$values .= "NULL, ";	
									else
									$values .= "'$v', ";	
								}else{
									$values .= "'$v', ";	
								}	
							
							}
							##############################

							
						}
						if($k=='third_form_fin' && $v!='')
							$m_nric=$v;
						if($k=='twelth_form_finno' && $v!='')
							$m_nric=$v;
				    }
				    $created_at = date('Y-m-d H:i:s', time());
				    $fields .= "created_at, ";	
					$values .= "'$created_at', ";
					$fields .= "date, ";	
					$values .= "'$date', ";
					$fields = rtrim($fields,", ");
				    $values = rtrim($values,", ");
				    $query .= $fields.") VALUES(".$values.")";
				    
				    try {
				      //echo $query; die();
				      $sql = $this->db->query($query);
				      if($sql) { 
				      	$insert_id = $this->db->get_last_insert_id();
				      	/**********************Customer Entry*********************/ 
				      	$online_apps_id = $insert_id;
				      	//$borrower_id = $this->borrower_info($online_apps_id);
				      	/*new field*/
						$is_new_borrower = $this->is_new_borrower($insert_id,$m_nric);
						/*---------*/
				      	$this->create_new_queue($insert_id);
						/*******************************************************/ 
				      	echo  $insert_id; 
				      }
				      else
				      {
				      	echo $this->db->error_message();
				      }
				    } catch (Exception $e) {
				        echo $e->getMessage();
				    }	
			}
			
			

			die();
		}//end of $_POST
		$data['id']=0;
		$mlcb_nationality_hash = $this->db->get_hash("SELECT id, name FROM countries WHERE name = 'Singapore Citizen'");
		$mlcb_nationality_hash += $this->db->get_hash("SELECT id, name FROM countries WHERE name not in ('Singapore Permanent Resident', 'Singapore Citizen', 'Unknown', 'Non-S\'pore Citizen') AND name != '' ORDER BY name");
		$element_name = drop_down_a('eightth_form_race', $mlcb_nationality_hash, $_POST[$field_name], true);
		$data['eightthformrace'] = $element_name;
		$element_name1 = drop_down_a('fifth_form_race', $mlcb_nationality_hash, $_POST[$field_name], true);
		$data['fifthformrace'] = $element_name1;

		$element_name2 = drop_down_a('nineth_form_nationality', $mlcb_nationality_hash, $_POST[$field_name], true);
		$data['ninethformnationality'] = $element_name2;
		$element_name3 = drop_down_a('nineth_form_nationality2', $mlcb_nationality_hash, $_POST[$field_name], true);
		$data['ninethformnationality2'] = $element_name3;

		$element_name4 = drop_down_a('fifth_form_nationality', $mlcb_nationality_hash, $_POST[$field_name], true);
		$data['fifthformnationality'] = $element_name4;

		$element_name5 = drop_down_a('fifth_form_nationalit2', $mlcb_nationality_hash, $_POST[$field_name], true);
		$data['fifthformnationality2'] = $element_name5;

		$element_name6 = drop_down_a('eightth_form_nationalit', $mlcb_nationality_hash, $_POST[$field_name], true);
		$data['eightthformnationality'] = $element_name6;
		die($this->load->view("oa_cap/online_application_home", $data, true));

	}
	function borrower_info($oa_id){
		$res = $this->db->query("SELECT * FROM onlineapps WHERE id = '".$oa_id."'");
		$rows = mysqli_fetch_assoc($res);
		$borrower_type_id=1;
		$identification_type_id=1;
		$formtype = $rows['formtype'];
		//if($mode=='edit'){
			if($formtype==1){
				//EMPLOYEE FORM
				$uid = $rows['third_form_fin'];
				$name = $rows['third_form_name']; 
				$annual_income = $rows['sixth_form_annual_income'];
				$dob = iso_date($rows['fifth_form_dob'], get_option('date_input_format' , '%d-%m-%Y') );
				$country_id = $rows['fifth_form_race'];
				$pincode = $rows['fifth_form_postcode']; 
				$company = $rows['sixth_form_companyname']; 
				$designation = $rows['sixth_form_position']; 
				$hand_phone = $rows['third_form_handphone'];  
				$home_phone = $rows['fifth_form_hometel']; 
				$work_phone = $rows['fifth_form_handphone2'];   
				$sms_phone = $rows['third_form_handphone']; 
				$email = '';
				$address1 = $rows['fifth_form_resaddress']; 
				$address2 = "";
				$bank_account_number = "";
				$home_status = "";
				$home_status_others = "";
				$giro_bank = "";
				$giro_branch = ""; 
				$gender = '';
				if($rows['fifth_form_sex']==1) $gender="Male"; else $gender="Female";
				$marital_status='';
				if($rows['fifth_form_mstatus']==1)
					$marital_status="Single";
				else if($rows['fifth_form_mstatus']==2)	
					$marital_status="Married";
				else
					$marital_status="Other";

			}else{
				//HELPER FORM
				$uid = $rows['twelth_form_finno'];
				$name = $rows['twelth_form_name']; 
				$annual_income = $rows['nineth_form_annual_income'];
				$dob = iso_date($rows['eightth_form_dob'], get_option('date_input_format' , '%d-%m-%Y') );
				$country_id = $rows['eightth_form_race'];
				$pincode = $rows['eightth_form_postalcode']; 
				
				$company = $rows['nineth_form_agency_name']; 
				$designation = $rows['sixth_form_position']; 
				$hand_phone = $rows['twelth_form_handphone'];  
				$home_phone = $rows['eightth_form_handphone2']; 
				$work_phone = "";
				$sms_phone = "";
				$email = '';
				$address1 = $rows['eightth_form_ph_address']; 
				$address2 = "";
				$bank_account_number = "";
				$home_status = "";
				$home_status_others = "";
				$giro_bank = "";
				$giro_branch = ""; 
				$gender = '';
				if($rows['nineth_form_sex']==1) $gender="Male"; else $gender="Female";
				$marital_status='';
				if($rows['eightth_form_mstatus']==1)
					$marital_status="Single";
				else if($rows['eightth_form_mstatus']==2)	
					$marital_status="Married";
				else
					$marital_status="Other";
			}

		/*************************QUERY************************/ 
				$insert_fields = array(
					'borrower_type_id', 'uid', 'name', 'identification_type_id', 'annual_income', 'dob', 'country_id', 'pincode', 'company', 'designation', 'hand_phone', 'home_phone', 'work_phone', 'sms_phone', 'email', 'address1', 'address2', 
					'bank_account_number', 'home_status', 'home_status_others', 'giro_bank', 'giro_branch',  
					'gender', 'marital_status', 
					);
				$update_values = array();
				foreach($insert_fields as $f)
				{	$v = $$f;
					$insert_values[] = $v;
					$update_values[] = $f." = '$v'";
				}
				$insert_fields = implode(", ", $insert_fields);
				$insert_values = "'".implode("', '", $insert_values)."'";
				$update_values = implode(", ", $update_values);
				$sql = "INSERT INTO borrowers($insert_fields) VALUES($insert_values) ON DUPLICATE KEY UPDATE $update_values";
				try {
				      if($this->db->query($sql)){
				      	$borrower_id = $this->db->get_first("SELECT id FROM borrowers WHERE uid = '".$uid."'");
				      	return $borrower_id;
				      	//echo $borrower_id;
				      }
					  else{
					  	echo ("Could not create borrower entry - ".$this->db->error_message());
					  }
						
				    } 
				    catch (Exception $e) {
				        echo $e->getMessage();
				    }

		/**************************Query Ends Here***************************/ 	
		//}//end of edit mode
		
	}
	function create()
	{
		redirect(site_url("oapp/index"));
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
					die("Could not create borrower entry - ".$this->db->error_message());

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
				$references = $this->db->mres(serialize(array('name' => $_POST['reference_name'], 'contact' => $_POST['reference_contact'], 'relation' => $_POST['reference_relation'])));
				$fi = $this->db->mres(serialize(array('company' => $_POST['fi_company'], 'amount' => $_POST['fi_amount'], 'repayment' => $_POST['fi_repayment'])));
				// print_r($references);
				// die();
				$online_application_data = array(
					'date' => $date, 
					'borrower_id' => $borrower_id,
					'surety_id' => $surety_id,
					'amount' => $amount, 
					'references' => $references, 
					'financial_information' => $fi, 
					'customer_source' => $customer_source, 
					'reloan' => $reloan, 
				);
				if($this->db->insert("online_applications", $online_application_data))
				{
					flash_message("success", "Online Application created successfully.");
					redirect(site_url("online_application_cap/create"));
				}
				else
				{
					die("Could not create Application - ".$this->db->error_message());
				}
			}
		}

		die($this->load->view("online_application", $data, true));
	}
	
	function process_view_data()
	{	
		foreach($this->rset as &$row)
		{	
			$vip = "<span style='padding: 3px 5px 3px 5px; background-color: green; color: #fff;'>".$row['name1']."</span>"; 
			//echo $row['vip']."<br>";
			//die('h'); 
			if($row['vip']==1){
				//die('hhh');
				$row['name1'] = $vip;
			}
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
				$row['status'] = "<span class='redtext'>Rejected (".showdate($row['status_date'], get_option('date_display_format' , '%d-%b-%Y')).")</span>";
			else
			{
				$sql = 
				"SELECT COUNT(*) - (SELECT COUNT(*) FROM disbursements WHERE date >= (SELECT date FROM online_applications WHERE borrower_id = b.id AND date > '{$row['date']}' ORDER BY date ASC LIMIT 1))
				FROM disbursements d 
				LEFT JOIN applications ap ON d.application_id = ap.id 
				LEFT JOIN borrowers b ON ap.borrower_id = b.id 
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
		/*
			0=pending
			1=processed
			2=rejected
			3=cancelled
		*/
		if($this->db->query("UPDATE onlineapps SET formstatus = '2', updated_at = NOW() WHERE id = '$id'"))
		{
			flash_message("success", "Application rejected successfully.");
			goback();
		}
	}
	function pending($id)
	{
		/*
			0=pending
			1=processed
			2=rejected
			3=cancelled
		*/
		if($this->db->query("UPDATE onlineapps SET formstatus = '0', updated_at = NOW() WHERE id = '$id'"))
		{	
			$this->create_new_queue($id);
			flash_message("success", "Application status changed to pending.");
			goback();
		}
	}
	function cancel($id)
	{
		/*
			0=pending
			1=processed
			2=rejected
			3=cancelled
		*/
		if($this->db->query("UPDATE onlineapps SET formstatus = '3', updated_at = NOW() WHERE id = '$id'"))
		{
			flash_message("success", "Application cancelled successfully.");
			goback();
		}
	}

	/*function reject($id)
	{
		if($this->db->query("UPDATE online_applications SET status = '1', status_date = CURDATE() WHERE id = '$id'"))
		{
			flash_message("success", "Application rejected successfully.");
			goback();
		}
	}*/

	function print_pdf($id)
	{
		$sql = "SELECT * FROM onlineapps WHERE id = $id";
		$result = $this->db->query($sql);
		$rows = mysqli_fetch_assoc($result);
			
		/**********************PDF DATA********************/
		$country = $this->db->get_hash("SELECT id, name FROM countries WHERE name = 'Singapore Citizen'");
		$country += $this->db->get_hash("SELECT id, name FROM countries WHERE name not in ('Singapore Permanent Resident', 'Singapore Citizen', 'Unknown', 'Non-S\'pore Citizen') AND name != '' ORDER BY name");
		//echo '<pre>';print_r($country); die();
		foreach ($country as $key => $value) {
			if($key==$rows['eightth_form_race'])
			$rows['eightth_form_race'] = $value;

			if($key==$rows['eightth_form_nationalit'])
			$rows['eightth_form_nationalit'] = $value;
			if($key==$rows['nineth_form_nationality'])
			$rows['nineth_form_nationality'] = $value;
			if($key==$rows['nineth_form_nationality2'])
			$rows['nineth_form_nationality2'] = $value;
			if($key==$rows['fifth_form_race'])
			$rows['fifth_form_race'] = $value;
			
			if($key==$rows['fifth_form_nationality'])
			$rows['fifth_form_nationality'] = $value;
			if($key==$rows['fifth_form_nationalit2'])
			$rows['fifth_form_nationalit2'] = $value;
			
		}
		if($rows['eightth_form_female']==1) $rows['eightth_form_female']='Yes'; else $rows['eightth_form_female'] = 'No';
		if($rows['eightth_form_mstatus']==1) $rows['eightth_form_mstatus']='Single';
		else if($rows['eightth_form_mstatus']==2) $rows['eightth_form_mstatus']='Married'; 
		else if($rows['eightth_form_mstatus']==3) $rows['eightth_form_mstatus']='Divorced';
		else if($rows['eightth_form_mstatus']==4) $rows['eightth_form_mstatus']='Widowed';
		/*-------------------------------------------------------------------------------*/
		if($rows['eightth_form_offday']==1) $rows['eightth_form_offday']='1 Sunday/Month';
		else if($rows['eightth_form_offday']==2) $rows['eightth_form_offday']='Every Sunday'; 
		else if($rows['eightth_form_offday']==3) $rows['eightth_form_offday']='Any Day';
		/*--------------------------------------------------------------------------*/
		if($rows['eightth_form_bankrupt']==1) $rows['eightth_form_bankrupt']='Yes'; else $rows['eightth_form_bankrupt'] = 'No';
		/*-----------------------------------------------------------------*/
		if($rows['eightth_form_address_emp']==1) $rows['eightth_form_address_emp']='Stay with employer/Bahay ng employer'; else $rows['eightth_form_address_emp'] = 'Renting / Upa ng bahay';
		/*-----------------------------------------------------------------*/ 
		if($rows['eightth_form_rtypeaddress2']==1) $rows['eightth_form_rtypeaddress2']='Landed';
		else if($rows['eightth_form_rtypeaddress2']==2) $rows['eightth_form_rtypeaddress2']='Condo/Private Apt'; 
		else if($rows['eightth_form_rtypeaddress2']==3) $rows['eightth_form_rtypeaddress2']='HDB Flat';
		if($rows['eightth_form_rtypeaddress']==1) $rows['eightth_form_rtypeaddress']='Landed';
		else if($rows['eightth_form_rtypeaddress']==2) $rows['eightth_form_rtypeaddress']='Condo/Private Apt'; 
		else if($rows['eightth_form_rtypeaddress']==3) $rows['eightth_form_rtypeaddress']='HDB Flat';
		/*-----------------------------------------------------------------*/ 
		if($rows['nineth_form_sex']==1) $rows['nineth_form_sex']='Female'; else $rows['nineth_form_sex'] = 'Male';
		/*-----------------------------------------------------------------*/ 
		if($rows['tenth_form_ml']==1) $rows['tenth_form_ml']='Yes'; else $rows['tenth_form_ml'] = 'No';
		/*-----------------------------------------------------------------*/ 
		if($rows['third_form_bankruptcy']==1) $rows['third_form_bankruptcy']='Yes'; else $rows['third_form_bankruptcy'] = 'No';
		if($rows['third_form_incomeproof']==1) $rows['third_form_incomeproof']='Yes'; else $rows['third_form_incomeproof'] = 'No';
		if($rows['third_form_self_employed']==1) $rows['third_form_self_employed']='Yes'; else $rows['third_form_self_employed'] = 'No';
		if($rows['third_form_political']==1) $rows['third_form_political']='Yes'; else $rows['third_form_political'] = 'No';
		if($rows['third_form_dormitory']==1) $rows['third_form_dormitory']='Yes'; else $rows['third_form_dormitory'] = 'No';
		/*-----------------------------------------------------------------*/ 
		if($rows['fifth_form_surname']==1) $rows['fifth_form_surname']='Mr';
		else if($rows['fifth_form_surname']==2) $rows['fifth_form_surname']='Ms'; 
		else if($rows['fifth_form_surname']==3) $rows['fifth_form_surname']='Mdm';
		else if($rows['fifth_form_surname']==4) $rows['fifth_form_surname']='Dr';
		/*-----------------------------------------------------------------*/ 
		if($rows['fifth_form_sex']==1) $rows['fifth_form_sex']='Male'; else $rows['fifth_form_sex'] = 'Female';		
		/*-----------------------------------------------------------------*/ 
		if($rows['fifth_form_mstatus']==1) $rows['fifth_form_mstatus']='Single';
		else if($rows['fifth_form_mstatus']==2) $rows['fifth_form_mstatus']='Married'; 
		else if($rows['fifth_form_mstatus']==3) $rows['fifth_form_mstatus']='Divorced';
		else if($rows['fifth_form_mstatus']==4) $rows['fifth_form_mstatus']='Widowed';
		/*-----------------------------------------------------------------*/ 
		if($rows['fifth_form_mtype']==1) $rows['fifth_form_mtype']='Prepaid'; else $rows['fifth_form_mtype'] = 'Postpaid';
		/*-----------------------------------------------------------------*/ 
		/*if($rows['fifth_form_rtypeaddress']==1) $rows['fifth_form_rtypeaddress']='Landed';
		else if($rows['fifth_form_rtypeaddress']==2) $rows['fifth_form_rtypeaddress']='Condo/Exec Condo/Private Apt';
		*/ 
		/*-----------------------------------------------------------------*/ 
		if($rows['fifth_form_hdbflat']==1) $rows['fifth_form_hdbflat']='1-2 rooms';
		else if($rows['fifth_form_hdbflat']==3) $rows['fifth_form_hdbflat']='3 rooms'; 
		else if($rows['fifth_form_hdbflat']==4) $rows['fifth_form_hdbflat']='4 rooms and above';
		else if($rows['fifth_form_hdbflat']==5) $rows['fifth_form_hdbflat']='Landed'; 
		else if($rows['fifth_form_hdbflat']==6) $rows['fifth_form_hdbflat']='Condo/Exec Condo/Private Apt'; 
		/*-----------------------------------------------------------------*/
		if($rows['sixth_form_bonus']==1) $rows['sixth_form_bonus']='Yes'; else $rows['sixth_form_bonus'] = 'No';
		if($rows['sixth_form_aws']==1) $rows['sixth_form_aws']='Yes'; else $rows['sixth_form_aws'] = 'No';
		if($rows['sixth_form_repayment_yes']==1) $rows['sixth_form_repayment_yes']='Yes'; else $rows['sixth_form_repayment_yes'] = 'No';
		if($rows['sixth_form_creditcard']==1) $rows['sixth_form_creditcard']='Yes'; else $rows['sixth_form_creditcard'] = 'No';
		if($rows['sixth_form_ml']==1) $rows['sixth_form_ml']='Yes'; else $rows['sixth_form_ml'] = 'No';
		/*-----------------------------------------------------------------*/ 
		if($rows['sixth_form_parttime_job']==1) $rows['sixth_form_parttime_job']='Part Time Job';
		else if($rows['sixth_form_parttime_job']==2) $rows['sixth_form_parttime_job']='Investment Return'; 
		else if($rows['sixth_form_parttime_job']==3) $rows['sixth_form_parttime_job']='CPF Withdrawer'; 
		else if($rows['sixth_form_parttime_job']==4) $rows['sixth_form_parttime_job']='Property Rental/Sales'; 
		else if($rows['sixth_form_parttime_job']==5) $rows['sixth_form_parttime_job']='Other';
		/*-----------------------------------------------------------------*/ 
		if($rows['sixth_form_company_owned']==1) $rows['sixth_form_company_owned']='Company Owned';
		else if($rows['sixth_form_company_owned']==2) $rows['sixth_form_company_owned']='HDB Shop/Shop House'; 
		else if($rows['sixth_form_company_owned']==3) $rows['sixth_form_company_owned']='Shopping CTR'; 
		else if($rows['sixth_form_company_owned']==4) $rows['sixth_form_company_owned']='Other'; 
	   /*-----------------------------------------------------------------*/ 
	   if($rows['sixth_form_main_office']==1) $rows['sixth_form_main_office']='Main Office';
		else if($rows['sixth_form_main_office']==2) $rows['sixth_form_main_office']='Branch/Retails'; 
		else if($rows['sixth_form_main_office']==3) $rows['sixth_form_main_office']='Work Site'; 
		else if($rows['sixth_form_main_office']==4) $rows['sixth_form_main_office']='Other'; 
	   /*-----------------------------------------------------------------*/ 
	   if($rows['sixth_form_monthly']=='1')
	    $rows['sixth_form_monthly']='Monthly Salary';
	   else $rows['sixth_form_monthly']='One Time Amount';
	   /*-----------------------------------------------------------------*/ 
	   if($rows['fifth_form_address']==1) $rows['fifth_form_address']='Owned';
		else if($rows['fifth_form_address']==2) $rows['fifth_form_address']='Parent'; 
		else if($rows['fifth_form_address']==3) $rows['fifth_form_address']='Rental'; 
		else if($rows['fifth_form_address']==4) $rows['fifth_form_address']='Relative'; 
		else if($rows['fifth_form_address']==5) $rows['fifth_form_address']='Other'; 
	   
	   /*****************************************************/ 
				$nric1 = $rows['third_form_fin'];
				$nric2 = $rows['twelth_form_finno'];
				$br = $this->db->query("SELECT borrower_remarks from onlineapps_remarks where nicr='$nric1' OR nicr='$nric2' LIMIT 1");
				if(mysqli_num_rows($br) >0){

					$rows1 = mysqli_fetch_assoc($br);
					//print_r($rows1);
					$data['borrower_remarks'] = $rows1['borrower_remarks'];


				}
			/*****************************************************/

		/**********************PDF DATA ENDS HERE**********/
		$data['rows'] = $rows;
		$html = $this->load->view("pdf/online_application", $data, true);
		$destination = "files/online_application_cap/{$id}.pdf";
		// echo $html; die;
		load_helper("mpdf");
		mpdf ($destination, $html, 'I');
		exit();
	}

	function create_new_queue($application_id){
		$qry = $this->db->query("INSERT INTO qms_queues (queue_number) values($application_id)");
	}
	function calls($application_id){
		$date = date("Y-m-d");
		$counter_id = session_get('counter_id');
		$user_id = session_get('uid');

		//echo 'counter='.$counter_id."<br>";
		$queue_number = $application_id;
		if(empty($counter_id)){
			flash_message("error", "Missing counter number. Please logout and login again by selecting counter from the dropdown.");
					goback();
		}
		$queue_id = $this->db->get_first("SELECT id from qms_queues where queue_number='$application_id' and DATE(created_at)='$date'");
			if(!empty($queue_id)){
					$qry = $this->db->query("INSERT INTO qms_calls (queue_id,counter_id,user_id,called_date) values($queue_id,$counter_id,$user_id,'$date')");
					$qry = $this->db->query("UPDATE onlineapps set formstatus=5, updated_at = NOW() WHERE id=$application_id");
					//die("INSERT INTO qms_calls (queue_id,counter_id,user_id,called_date) values($queue_id,$counter_id,$user_id,'$date')");
					flash_message("success", "You have successfully called this number.");
					goback();

			}else{
					flash_message("error", "It seems like wrong date application was selected for call or an error has occured. Please try to select today's date application only.");
					goback();

			}
	}

	function missedcall($application_id){
		$date = date("Y-m-d");
		$counter_id = session_get('counter_id');
		$user_id = session_get('uid');
		$queue_number = $application_id;
		if(empty($counter_id)){
			flash_message("error", "Missing counter number. Please logout and login again by selecting counter from the dropdown.");
					goback();
		}
		$queue_id = $this->db->get_first("SELECT id from qms_queues where queue_number='$application_id' and DATE(created_at)='$date'");
		$chk_id_in_call = $this->db->get_first("SELECT id from qms_calls where queue_id='$queue_id' and DATE(created_at)='$date'");
		if($chk_id_in_call==''){
			flash_message("error", "It seems like you did not make any call. Please call first, before making it missed queue number");
			goback();
		}
		if(!empty($queue_id)){
			$qry = $this->db->query("UPDATE qms_calls SET `is_missed` = 1 where queue_id = $queue_id and DATE(created_at)='$date'");
				flash_message("success", "Missed queue status has been changed successfully.");
				goback();
		}else
		{
			flash_message("error", "It seems like wrong date application was selected for call or an error has occured. Please try to select today's date application only.");
			goback();
		}
	}

	function vip($application_id){
		$qry = $this->db->query("UPDATE onlineapps set vip=1 WHERE id=$application_id");
		flash_message("success", "Selected customer changed to VIP customer successfully.");
		goback();
	}
	function vipremove($application_id){
		$qry = $this->db->query("UPDATE onlineapps set vip=0 WHERE id=$application_id");
		flash_message("success", "Selected customer changed to normal customer successfully.");
		goback();
	}

	
}
//End