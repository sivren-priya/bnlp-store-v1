<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	repayment Module
	
*/
class mlcb_application extends form
{
	function __construct()
	{
		parent::form('mlcb_applications');
		load_helper("loan");
		load_helper("voucher");
		load_helper("mpdf");

		//$this->set_config('disable_edit' , 1);
		$this->set_config('disable_delete' , 1);
		$this->bulk_action['delete'] = null;
		
		define('AJAX', false);
		
		//print "<pre>";print_r($_POST);die();
		// $this->bulk_action[''] = array('label' => 'Get MLCB report');
		// $this->bulk_action['get_basic_report'] = array('label' => 'Get MLCB report');
		// $this->bulk_action['get_enhanced_report'] = array('label' => 'Get MLCB report');
		// $this->bulk_action['reject_application'] = array('label' => 'Reject Application');

		$this->context_menu['get_order_report'] = array('label' => 'Download Report from MLCB', 'link' => 'mlcb_application/get_order_report_list/{id}/BM');
		if(get_option("enable_mlcb_43"))
			$this->context_menu['reaccess_mandatory_report'] = array('label' => 'Get Mandatory Report', 'link' => 'mlcb_application/reaccess_mlcb_report/{id}/BM');
		else
			$this->context_menu['get_mandatory_report'] = array('label' => 'Get Mandatory Report', 'link' => 'mlcb_application/get_mlcb_report/{id}/BM/1');
		
		
		//hide these menus if setting only_allow_download_mandatory_mlcb_reports is enabled
		if(!get_option("only_allow_download_mandatory_mlcb_reports")) {
			if(get_option("enable_mlcb_43"))
			{
				$this->context_menu['get_basic_report'] = array('label' => 'Get Basic Report', 'link' => 'mlcb_application/get_mlcb_report/{id}/MB/1');
				//$this->context_menu['reaccess_basic_report'] = array('label' => 'Get Basic Report', 'link' => 'mlcb_application/reaccess_mlcb_report/{id}/MB');
				//$this->context_menu['reaccess_enhanced_report'] = array('label' => 'Get Enhanced Report', 'link' => 'mlcb_application/reaccess_mlcb_report/{id}/ME');
				$this->context_menu['consent_withdrawal'] = array('label' => 'Consent withdrawal', 'link' => 'mlcb_application/consent/{id}');
			}
			else
			{
				$this->context_menu['get_basic_report'] = array('label' => 'Get Basic Report', 'link' => 'mlcb_application/get_mlcb_report/{id}/MB/1');
				$this->context_menu['get_enhanced_report'] = array('label' => 'Get Enhanced Report', 'link' => 'mlcb_application/get_mlcb_report/{id}/ME/1');
			}
		}

		if(get_option("enable_mlcb_43"))
		{
			//$this->context_menu['reaccess_mandatory_report_a2'] = array('label' => 'Get Mandatory Report for A2', 'link' => 'mlcb_application/reaccess_mlcb_report/{id}/BM?applicant_prefix=a2_');
			if(!get_option("only_allow_download_mandatory_mlcb_reports")) 
			{
				//$this->context_menu['reaccess_basic_report_a2'] = array('label' => 'Get Basic Report for A2', 'link' => 'mlcb_application/reaccess_mlcb_report/{id}/MB?applicant_prefix=a2_');
				//$this->context_menu['reaccess_enhanced_report_a2'] = array('label' => 'Get Enhanced Report for A2', 'link' => 'mlcb_application/reaccess_mlcb_report/{id}/ME?applicant_prefix=a2_');
			}

			//$this->context_menu['reaccess_mandatory_report_a3'] = array('label' => 'Get Mandatory Report for A3', 'link' => 'mlcb_application/reaccess_mlcb_report/{id}/BM?applicant_prefix=a3_');
			if(!get_option("only_allow_download_mandatory_mlcb_reports")) 
			{
				//$this->context_menu['reaccess_basic_report_a3'] = array('label' => 'Get Basic Report for A3', 'link' => 'mlcb_application/reaccess_mlcb_report/{id}/MB?applicant_prefix=a3_');
				//$this->context_menu['reaccess_enhanced_report_a3'] = array('label' => 'Get Enhanced Report for A3', 'link' => 'mlcb_application/reaccess_mlcb_report/{id}/ME?applicant_prefix=a3_');
			}
		}
		
		$this->context_menu['download_existing_report'] = array('label' => 'Download Existing MLCB Report', 'link' => 'mlcb_application/download_existing_report/{id}');
		$this->context_menu['download_existing_report_all'] = array('label' => 'Download Existing MLCB Report(All)', 'link' => 'mlcb_application/download_existing_report_all/{id}');
		
		$this->context_menu['print'] = array('label' => 'Print Application documents(Opt-In)', 'link' => 'pdf?file=mlcb_application/print_pdf/{id}/optin');
		$this->context_menu['print2'] = array('label' => 'Print Application documents(Opt-Out)', 'link' => 'pdf?file=mlcb_application/print_pdf/{id}/optout');
		// $this->context_menu['reject_application'] = array('label' => 'Reject Application', 'link' => 'mlcb_application/reject_application/{id}');
		
		$view_fields = array( 
							'id' => array('label' => '#', 'link' => 'mlcb_application/detailed_view/{id}', 'class' => 'auto'), 
							'real_LonAppNo' => array('label' => 'LonAppNo'),
							'uid' => array('label' => 'ID', 'class' => 'auto'), 
							'borrower',
							'loan_type' => array('label' => 'Type', 'class' => 'auto'), 
							'loan_purpose' => array('label' => 'Purpose', 'class' => 'auto'), 
							'amount' => array('class' => 'auto'), 
							'IncMonAvg' => array('label'=>'Monthly Income','class' => 'auto'), 
							//'past_6m_income' => array('class' => 'auto'), 
							'creator' => array('class' => 'auto'), 
							'status' => array('class' => 'auto'), 
							'reason',
							'other_reason' => array('label' => 'Remarks'), 
							'created_on' => array('type' => 'date', 'class' => 'auto'), 
							'downloaded' => array('class' => 'auto'),
							'applicants' => array('class' => 'auto'),

							);
		//if(get_option("enable_mlcb_integration")) $view_fields['mlcb_ref_no'] = array('label' => 'MLCB ref no.', 'class' => 'auto');
		$view_fields['report_downloaded_at'] = array('type' => 'datetime', 'class' => 'auto', 'label' => 'Download Time');
		$view_fields['report_type'] = array('class' => 'auto', 'label' => 'Report Type');

		$this->set_view_fields($view_fields);

		$view_fields_a = array( 
							'past_6m_income' => array('class' => 'auto'), 
							'identification_type' => array('label' => 'ID Type', 'class' => 'auto'), 
							'nationality' => array('class' => 'auto'), 
							'property_ownership' => array('class' => 'auto'), 
							'a1_first_order_url' => array('label' => 'A1 First order'), 
							'a2_first_order_url' => array('label' => 'A2 First order'), 
							'a3_first_order_url' => array('label' => 'A3 First order'), 
							);
		$this->set_view_fields_a($view_fields_a);
		
		$this->view_code = array(
								'select' => array(
												'ma.*',
												'date_created' => 'ma.created_on', 
												'real_LonAppNo' => 'ma.id', 
												'borrower' => 'ma.name', 
												'bid' => 'b.id', 
												'nationality' => 'c.name', 
												'loan_purpose' => 'lp.name', 
												'loan_type' => 'lt.name', 
												'identification_type' => 'it.name', 
												'creator' => 'vu.username', 
												// 'downloaded' => 'downloaded', 
												//'downloaded' => "(SELECT COUNT(distinct mlcb_order_id) FROM mlcb_reports_downloaded WHERE mlcb_application_id = ma.id AND report_type = 'BM' AND mode != 'reaccess' GROUP BY mlcb_application_id)", 
												'downloaded' => "(SELECT COUNT(distinct mlcb_order_id) FROM mlcb_reports_downloaded WHERE mlcb_application_id = ma.id AND mode != 'reaccess' GROUP BY mlcb_application_id)", 
												'applicants' => "if(ma.uid = '', 0, 1) + if(a2_uid = '', 0, 1) + if(a3_uid = '', 0, 1) + if(a4_uid = '', 0, 1) + if(a5_uid = '', 0, 1)", 
												'status' => $this->get_status(), 
												
												
												'mlcb_ref_no' => "(SELECT dp_ref FROM dp_ref_log WHERE module = 'mlcb_application' AND reference_id = ma.id AND `action` != 'get_mlcb_report' ORDER BY id DESC LIMIT 1)",
												'report_type' => "CASE (SELECT report_type FROM mlcb_reports_downloaded mr WHERE mr.mlcb_application_id = ma.id ORDER BY mr.date DESC LIMIT 1) WHEN 'BM' THEN 'Mandatory Report' WHEN 'MB' THEN 'Basic Report' WHEN 'ME' THEN 'Enhanced Report' END", 
												'reason' => "CONCAT(reason, ' ', reason2, ' ', reason3)", 

												) , 
									
								'from' => "mlcb_applications ma ",
								'master' => 'ma', 
								'join' => array(
									'loan_purposes lp ON ma.loan_purpose_id = lp.id',
									'loan_types lt ON ma.loan_type_id = lt.id',
									'countries c ON ma.country_id = c.id', 
									'identification_types it ON ma.identification_type_id = it.id', 
									'vt_users vu ON ma.vt_user_id = vu.id', 
									'disbursements d ON ma.id = d.mlcb_application_id', 
									'borrowers b ON ma.borrower_id = b.id',

								),								

								);
		
		$business_type_data_set = $this->db->get_hash("SELECT mlcb_code, name FROM business_type WHERE mlcb_code != ''"); //var_dump($loan_purpose_data_set); die;
		$loan_purpose_data_set = $this->db->get_hash("SELECT id, name FROM loan_purposes WHERE mlcb_code != ''"); //var_dump($loan_purpose_data_set); die;
		$id_types_hash = $this->db->get_hash("SELECT id, name FROM identification_types WHERE name not in ('Visit Pass')"); 
		$ethnic_group_hash = $this->db->get_hash("SELECT id, name FROM ethnic_group");	
$acra_position_hash = $this->db->get_hash("SELECT code, description FROM acra_positions");
$specialisation_hash = $this->db->get_hash("SELECT id, name FROM specialisations");
$position_hash = $this->db->get_hash("SELECT id, name FROM positions");
$property_ownership_hash = $this->db->get_hash("SELECT code, name FROM property_ownerships");
$mlcb_nationality_hash = $this->db->get_hash("SELECT id, name FROM countries WHERE name = 'Singapore Citizen'");
$mlcb_nationality_hash[1]='Singapore';
$mlcb_nationality_hash += $this->db->get_hash("SELECT id, name FROM countries WHERE name not in ('Singapore Permanent Resident', 'Singapore Citizen', 'Unknown', 'Non-S\'pore Citizen') AND name != '' ORDER BY name");
		
$mlcb_country_hash = $this->db->get_hash("(SELECT id, country FROM countries WHERE name = 'Singapore Citizen') UNION ALL (SELECT id, country FROM countries WHERE name not in ('Singapore Permanent Resident', 'Singapore Citizen') AND country != '' ORDER BY country)");
		
		
		/* if current user has not yet read service agreement then prepare the script */
		$user_id = get_userid();
		$script_service_agreement = (get_option("read_service_agreement_user$user_id"))? '': '
			<script>
				function set_read_service_agreement()
				{
					$.get(site_url("mlcb_application/set_read_service_agreement"), function(data) {
						console.log(data);
						if(data) window.location.reload();
					});
				}
				/* read_service_agreement modal */
				$(document).ready(function(){ 
					var html = \'<div id="read_service_agreement"><p>Please read and agree with the<br><a href="'. BASEURL . 'files/Online Service Agreement to Moneylenders.pdf' .'" target="_blank">MLCB Online Service Agreement</a>.</p><br><p><input type="button" class="green_button" value="Click to Accept this agreement" onclick="set_read_service_agreement()"/></p></div>\';
					$("body").prepend(html);
					$("#read_service_agreement").dialog({ 
						closeOnEscape: false, 
						modal: true, 
						open: function(event, ui) { $(".ui-dialog-titlebar-close", ui.dialog | ui).hide(); } 
					});
				});
			</script>
			<style>
				#read_service_agreement > p, #read_service_agreement form > p {
					text-align: center;
					font-size: 13px;
					line-height: 18px;
				}
				#read_service_agreement > p:first-child { margin-top: 20px; margin-bottom: 5px; }
				#read_service_agreement > p a { color: #0a0; font-size: 13px; }
				.green_button {
					display: inline-block;
					color: white;
					border-radius: 3px;
					padding: 7px 10px 5px 10px;
					margin-bottom: 10px;
					line-height: 12px;
					text-transform: uppercase;
					text-decoration: none;
					text-align: center;
					border: 0 none;
					font-weight: bold;
					cursor: pointer;
					font-size: 11px;
					background: -webkit-linear-gradient(green, darkgreen);
					background: -moz-linear-gradient(green, darkgreen);
					background: linear-gradient(green, darkgreen);
					#email{width:43% !imprtant}
				}
			</style>
		';

		$mlcb_nationality_hash = $this->db->get_hash("SELECT id, name FROM countries WHERE name = 'Singapore Citizen'");
		$mlcb_nationality_hash += $this->db->get_hash("SELECT id, name FROM countries WHERE name not in ('Singapore Permanent Resident', 'Singapore Citizen', 'Unknown', 'Non-S\'pore Citizen') AND name != '' ORDER BY name");

		$mlcb_country_hash = $this->db->get_hash("(SELECT id, country FROM countries WHERE name = 'Singapore Citizen') UNION ALL (SELECT id, country FROM countries WHERE name not in ('Singapore Permanent Resident', 'Singapore Citizen') AND country != '' ORDER BY country)");
		
		$edit_id=G('id');
		if($edit_id){
			$sql = "SELECT  * FROM mlcb_applications WHERE id = '$edit_id'  ORDER BY id DESC LIMIT 1";
			//die($sql);
			$query = $this->db->query($sql);
			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$_POST['uid']=$r['uid'];
				$_POST['a2_uid']=$r['a2_uid'];
				$_POST['a3_uid']=$r['a3_uid'];
				$_POST['a4_uid']=$r['a4_uid'];
				$_POST['a5_uid']=$r['a5_uid'];
				$_POST['cr_uid']=$r['cr_uid'];
				
				$_POST['AddPos']=$r['AddPos'];
				$_POST['a2_AddPos']=$r['a2_AddPos'];
				$_POST['a3_AddPos']=$r['a3_AddPos'];
				$_POST['a4_AddPos']=$r['a4_AddPos'];
				$_POST['a5_AddPos']=$r['a5_AddPos'];
				$_POST['cr_AddPos']=$r['cr_AddPos'];
				
			}
		}	
		
		if($_GET['mode']=='NI'){
			$input_fields_43 = array(
							'MLCB Application Information' => array(
								'Company Information' => array(
									// 'uid' => array('label' => 'ID', 'rules' => 'required'), 
									/*
									'identification_type_id' => array(
										'type'=>'list', 
										'data_set' => $id_types_hash, 
										'label' => 'ID. Type', 
										'has_first' => array('0', 'Select Identification Type'), 
										'rules' => 'required', 
										'buttons' => '',
										'default' => '10', 
									),
									*/
									'uid' => array(
										'label' => '* incorporation no', 
										'type' => 'custom_html', 
										'content' => '<input type="text" name="uid" id="uid" value="'.P('uid').'" class="validate[required]"> <input type="button" value="Go" class="search_uid_corporate" data-applicant-prefix="">
										<input type="hidden" name="borrower_id" id="borrower_id" value="">',
									),
									
									'name' => array('rules' => 'required', 'label' => 'Name of company'), 
									
									
									'country_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_nationality_hash, 
										'label'=>'Nationality of company', 
										'has_first' => array('0', 'Select Nationality'), 
										'rules' => 'required', 
										'buttons' => '',
									),

									 
									'loan_type_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('', 'loan_types', 'id', 'name', 'name'), 
										'label'=>'Loan Type', 
										'default' => '2', 
										'rules' => 'required', 
										'buttons' => '',
									),
									/*'loan_purpose_id' => array(
										'type'=>'list', 
										'data_set' => $loan_purpose_data_set,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Purpose', 
										'default' => '1', 
										'rules' => 'required', 
										'buttons' => '',
									), */
									'amount' => array(
										'label' => 'Requested Loan Amount',
										'rules' => 'required'
									), 
									'Obl' => array(
										'type'=>'list', 
										'data_set' => array('M' => 'MAIN BORROWER','J' => 'JOINT BORROWER'),
										'label'=>'Customer Type', 
										'default' => 'M',
										'rules' => 'required', 
										// 'buttons' => '',
									),
									/*
									'LonPro' => array(
										'type'=>'list', 
										'data_set' => array('C'=>'NON-INDIVIDUAL'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Type of Loan Product', 
										'default' => 'C', 
										'rules' => 'required', 
										'buttons' => '',
									), */
									'LonCon' => array(
										'type'=>'list', 
										'data_set' => array('Yes'=>'Yes (opt in)','No'=>'No (opt out)'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Customer Consent', 
										'default' => 'No', 
										'rules' => 'required', 
										'buttons' => '',
									), 
									'business_type' => array(
										'type'=>'list', 
										'data_set' => $business_type_data_set,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Business Type', 
										'rules' => 'required', 
										'buttons' => ''
									), 
									
									'BthDat' => array('type' => 'date','label' => 'Date of Incorporation'),
									'ProTyp' => array(
										'type'=>'list', 
										'data_set' => array('L'=>'Landed','NL'=>'Non-Landed'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Type of Residential Property', 
										'buttons' => '',
										'rules' => 'required',
									), 
									'AddPos' => array(
										'label' => '* Postal', 
										'type' => 'custom_html', 
										'content' => '<input type="text" name="AddPos" id="AddPos" value="'.P('AddPos').'" class="validate[required]"> <input type="button" value="Go" class="search_AddPos" rel="a1" data-applicant-prefix="">',
									), 
								    'AddBlk' => array('label' => 'Block'),
								    'AddStr' => array('label' => 'Street'),
								    'AddUnt' => array('label' => 'Unit No'),
								    'AddBld' => array('label' => 'Building'),
									'AddCty_id' => array(
										'type'=>'list', 
										'rules' => 'required',
										'data_set' => $mlcb_country_hash,
										'label'=>'Country', 
										'default' => '1', 
										'buttons' => '',
									), 									
									'ConCtyCode' => array(
										'type'=>'list', 
										'data_set' => isdCodeList(),
										'label'=>'Country code', 
										'rules' => 'required',
										'default' => '65', 
										'buttons' => '',
									), 									
									
									'ConNo' => array('label' => 'Contact Number'),
									'home_phone' => array('label' => 'Home Phone'),
									'business_phone' => array('label' => 'Business Phone'),
									//'email' => array('type'=>'multitext','label' => 'Email','style' => array('width' => '45%','height' => '17px')),
									
								    'AddFul' => array('type'=>'multitext','label' => 'Address (Overseas)', 'style' => array('height' => '35px'),),
									
									
									// 'IncAnn' => '', 
								    // 'Obl' => '',  
								),  
							  
								'Company Representative (Mandatory)' => array(
									'cr_identification_type_id' => array(
										'type'=>'list', 
										'data_set' => $id_types_hash, 
										'label' => 'ID. Type', 
										'has_first' => array('0', 'Select Identification Type'), 
										'buttons' => '',
										'rules' => 'required',
									),
									'cr_uid' => array(
										'label' => 'ID number', 
										'type' => 'custom_html',
										'rules' => 'required',
										//value="'.P('uid').'"
										'content' => '<input type="text" name="cr_uid" id="cr_uid" class="" value="'.P('cr_uid').'" > <input type="button" value="Go" id="cr_search_uid" class="search_uid_48" data-applicant-prefix="cr"/>',
									), 
									
									'cr_name' => array('label' => 'Name of individual', 'rules' => 'required',), 
									'cr_country_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_nationality_hash, 
										'label'=>'Nationality of individual', 
										'has_first' => array('0', 'Select Nationality'), 
										'buttons' => '',
										'rules' => 'required',
									),
/*									
									'cr_property_ownership' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('property_ownership', 'property_ownerships', 'code', 'name', 'code'), 
										'label'=>'Property Ownership', 
										'has_first' => array('0', 'Select Property Ownership'), 
										'buttons' => '',
										'rules' => 'required',
									),
									*/
									//'cr_monthly_income' => array('label' => 'Month 1', 'width' => '2',),
									'cr_Obl' => array(
										'type'=>'list', 
										'data_set' => array('R' => 'COMPANY REPRESENTATIVE'),
										'label'=>'Customer Type', 
										'rules' => 'required',
										'default' => 'R', 
									), 
									//'cr_IncMon2' => array('label' => 'Month 2', 'width' => '2'),
									'cr_EmpSta' => array(
										'type'=>'list', 
										'data_set' => array('EMP' => 'Employed', 'SELFEMPY' => 'Self Employed', 'UNEMPINC' => 'Unemployed with income', 'UNEMP' => 'Unemployed without income'),
										'label'=>'Employment Status', 
										'rules' => 'required',
									),
									//'cr_IncMon3' => array('label' => 'Month 3', 'width' => '2'), 
								    'cr_DocTyp1' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 1', 
									), 
									
									//'cr_IncMonAvg' => array('label' => 'Avg Monthly Income of latest 3 months', 'width' => '2'),
								    'cr_DocTyp2' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 2', 
									), 
									/*'cr_annual_income' => array('label' => 'Annual Income'),
									*/
									'cr_LonCon' => array(
										'type'=>'list', 
										'data_set' => array('Yes'=>'Yes (opt in)','No'=>'No (opt out)'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Customer Consent', 
										'default' => 'No', 
										'buttons' => '',
										'rules' => 'required',
									), 
									/*'cr_business_type' => array(
										'type'=>'list', 
										'data_set' => $business_type_data_set,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Business Type', 
										'default' => '0', 
										'buttons' => '',
										'rules' => 'required',
										'remarks' => 'Required for individual',
									), */
									'cr_BthDat' => array('type' => 'date','label' => 'Date of Birth',),
									'cr_Gen' => array(
										'type' => 'list', 
										'data_set' => array('Male' => 'Male', 'Female' => 'Female'), 
										'rules' => 'required',
										'label'=>'Gender',
										
									), 
									'cr_ethnic_group_id' => array(
										'type'=>'list', 
										'data_set' => $ethnic_group_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Ethnic Group', 
										'buttons' => '',
									), 
									//'cr_CurEmp' => array('label' => 'Current Employer','rules' => 'required',),
									'cr_specialisations_id' => array(
										'type'=>'list', 
										'data_set' => $specialisation_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Specialization', 
										'buttons' => '',
										'rules' => 'required',
									), 
									'cr_positions_id' => array(
										'type'=>'list', 
										'data_set' => $position_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Position', 
										'buttons' => '',
									), 
									'cr_ACRAPos' => array(
										'type'=>'list', 
										'data_set' => $acra_position_hash,
										'label'=>'ACRA Position', 
										'buttons' => '',
									), 									
									'cr_ProTyp' => array(
										'type'=>'list', 
										'data_set' => array('L'=>'Landed','NL'=>'Non-Landed'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Type of Residential Property', 
										'buttons' => '',
										'rules' => 'required',
									), 
									'cr_AddPos' => array(
										'label' => '* Postal', 
										'type' => 'custom_html', 
										'content' => '<input type="text" name="cr_AddPos" id="cr_AddPos" value="'.P('cr_AddPos').'" class="validate[required]"> <input type="button" value="Go" class="search_AddPos" rel="cr" data-applicant-prefix="">',
									), 
								    'cr_AddBlk' => array('label' => 'Block','rules' => 'required',),
								    'cr_AddStr' => array('label' => 'Street','rules' => 'required',),
								    'cr_AddUnt' => array('label' => 'Unit No',),
								    'cr_AddBld' => array('label' => 'Building','rules' => 'required',),
									'cr_AddCty_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_country_hash,
										'label'=>'Country', 
										'default' => '1', 
										'buttons' => '',
										'rules' => 'required',
									), 									
									'cr_ConCtyCode' => array(
										'type'=>'list', 
										'data_set' => isdCodeList(),
										'label'=>'Country code', 
										'rules' => 'required',
										'default' => '65', 
										'buttons' => '',
									), 									
									'cr_ConNo' => array('label' => 'Contact Number'),
									'cr_home_phone' => array('label' => 'Home Phone'),
									'cr_business_phone' => array('label' => 'Business Phone'),

									'cr_email' => array('type'=>'multitext','label' => 'Email','style' => array('width' => '45%','height' => '17px')),
								    'cr_AddFul' => array('label' => 'Address (Overseas)','type'=>'multitext','style' => array('height' => '35px'),),
									
									
								),
								'hidden_Information' => array(
									// 'uid' => array('label' => 'ID', 'rules' => 'required'), 
									'LonPro' => array(
										'type'=>'list', 
										'data_set' => array('C'=>'NON-INDIVIDUAL'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Type of Loan Product', 
										'default' => 'C', 
										'rules' => 'required', 
										'buttons' => '',
									), 
									'identification_type_id' => array(
										'type'=>'list', 
										'data_set' => $id_types_hash, 
										'label' => 'ID. Type', 
										'has_first' => array('0', 'Select Identification Type'), 
										'rules' => 'required', 
										'buttons' => '',
										'default' => $this->db->get_first("SELECT id FROM identification_types WHERE name = 'Unique Entity No'"), 
										
									),
									
									'loan_purpose_id' => array(
										'type'=>'list', 
										'data_set' => $loan_purpose_data_set,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Purpose', 
										'default' => '1', 
										'rules' => 'required', 
										'buttons' => '',
									),
									
								),	
								
								'Report Type' => array(
									'IsDCL' => array(
										'type'=>'boolean', 
										'data_set' => array('0'=>'No','1'=>'Yes'),
										'label'=>'Debt Consolidation Loan', 
										'default' => '0', 
										'buttons' => '',
									), 
								
									'mlcb_report' => array(
										'label' => 'Report', 
										'type' => 'custom_html', 
										'width' => '4', 
										'intable' => 'no', 
										'content' => "<label><input type='radio' value='BM' name='mlcb_report' ". ((!P('mlcb_report') || P('mlcb_report')=='BM')? "checked='checked'": "") ."/>Get Mandatory Report</label> &nbsp; <label><input type='radio' value='MB' name='mlcb_report' ". ((P('mlcb_report')=='MB')? "checked='checked'": "") ."/>Get Basic Report</label> &nbsp; <label><input type='radio' value='ME' name='mlcb_report' ". ((P('mlcb_report')=='ME')? "checked='checked'": "") ."/>Get Enhanced Report</label>"
													 .$script_service_agreement, 
									),
									'valid_license' => array(
										'label' => 'Pre-loan declaration', 
										'type' => 'custom_html', 
										'width' => '4', 
										'intable' => 'no', 
										'content' => "<label><input type='checkbox' value='Yes' name='valid_license' class='validate[required]' ". ((P('valid_license')=='Yes')? "checked='checked'": "") ." />In submitting this request for a credit report in relation to the loan applicant under section 30(5)(a) of the Moneylenders Act, we declare that:</label><ul style='padding-left:50px;'><li style='list-style-type: circle;'><label>We hold a valid moneylending licence under the Moneylenders Act; and</label></li><li style='list-style-type: circle;'><label>We submit this request to the Moneylenders Credit Bureau solely for the purpose of assessing the creditworthiness of the loan applicant and for complying with the aggregate unsecured loan caps under the Moneylenders Act and Rules.</label></li></ul>&nbsp;<style>#hidden_Information_input_section{display:none;}</style>"
													, 
									),
								), 
								
							),
							'MLCB Applicant 2 Information (If Any)' => array(
								'MLCB Applicant 2 Information (If Any)' => array(
									'copy_info' => array(
										'label' => '&nbsp;', 
										'type' => 'custom_html', 
										'width' => '4', 
										'intable' => 'no', 
										'content' => "<label><a href='#' id='copy_rep_as_a2'>Copy Representative Information</a></label>", 
									),
								
									'a2_identification_type_id' => array(
										'type'=>'list', 
										'data_set' => $id_types_hash, 
										'label' => 'ID. Type', 
										'has_first' => array('0', 'Select Identification Type'), 
										'buttons' => '',
									),
									'a2_uid' => array(
										'label' => 'ID number', 
										'type' => 'custom_html',
										//value="'.P('uid').'"
										'content' => '<input type="text" name="a2_uid" id="a2_uid" class="" value="'.P('a2_uid').'"> <input type="button" value="Go" id="a2_search_uid" class="search_uid_48" data-applicant-prefix="a2"/>',
									), 
									
									'a2_name' => array('label' => 'Name of individual'), 
									'a2_country_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_nationality_hash, 
										'label'=>'Nationality of individual', 
										'has_first' => array('0', 'Select Nationality'), 
										'buttons' => '',
									), 
									'a2_property_ownership' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('property_ownership', 'property_ownerships', 'code', 'name', 'code'), 
										'label'=>'Property Ownership', 
										'has_first' => array('0', 'Select Property Ownership'), 
										'buttons' => '',
									),
									'a2_business_type' => array(
										'type'=>'list', 
										'data_set' => $business_type_data_set,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Business Type', 
										'default' => '0', 
										'buttons' => '',
										
									),
									'a2_monthly_income' => array('label' => 'Month 1', 'width' => '2',),
									'a2_Obl' => array(
										'type'=>'list', 
										'data_set' => array('J' => 'JOINT BORROWER', 'G' => 'GUARANTOR'),
										'label'=>'Customer Type', 
									), 
									'a2_IncMon2' => array('label' => 'Month 2', 'width' => '2'),
									'a2_EmpSta' => array(
										'type'=>'list', 
										'data_set' => array('EMP' => 'Employed', 'SELFEMPY' => 'Self Employed', 'UNEMPINC' => 'Unemployed with income', 'UNEMP' => 'Unemployed without income'),
										'label'=>'Employment Status', 
									),
									'a2_IncMon3' => array('label' => 'Month 3', 'width' => '2'), 
								    'a2_DocTyp1' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 1', 
									), 
									
									'a2_IncMonAvg' => array('label' => 'Avg Monthly Income of latest 3 months', 'width' => '2'),
								    'a2_DocTyp2' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 2', 
									), 
									'a2_annual_income' => array('label' => 'Annual Income'),
									'a2_LonCon' => array(
										'type'=>'list', 
										'data_set' => array('Yes'=>'Yes (opt in)','No'=>'No (opt out)'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Customer Consent', 
										'default' => 'No', 
										'buttons' => '',
									), 
									'a2_BthDat' => array('type' => 'date','label' => 'Date of Birth'),
									'a2_Gen' => array(
										'type' => 'list', 
										'data_set' => array('Male' => 'Male', 'Female' => 'Female'), 
										'label'=>'Gender',
										
									), 
									'a2_ethnic_group_id' => array(
										'type'=>'list', 
										'data_set' => $ethnic_group_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Ethnic Group', 
										'buttons' => '',
									), 
									'a2_CurEmp' => array('label' => 'Current Employer'),
									'a2_specialisations_id' => array(
										'type'=>'list', 
										'data_set' => $specialisation_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Specialization', 
										'buttons' => '',
									), 
									'a2_positions_id' => array(
										'type'=>'list', 
										'data_set' => $position_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Position', 
										'buttons' => '',
									), 
									'a2_ACRAPos' => array(
										'type'=>'list', 
										'data_set' => $acra_position_hash,
										'label'=>'ACRA Position', 
										'buttons' => '',
									), 									
									'a2_ProTyp' => array(
										'type'=>'list', 
										'data_set' => array('L'=>'Landed','NL'=>'Non-Landed'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Type of Residential Property', 
										'buttons' => '',
									), 
									'a2_AddPos' => array(
										'label' => '* Postal', 
										'type' => 'custom_html', 
										'content' => '<input type="text" name="a2_AddPos" id="a2_AddPos" value="'.P('a2_AddPos').'" class="validate[required]"> <input type="button" value="Go" class="search_AddPos" rel="a2" data-applicant-prefix="">',
									), 
								    'a2_AddBlk' => array('label' => 'Block'),
								    'a2_AddStr' => array('label' => 'Street'),
								    'a2_AddUnt' => array('label' => 'Unit No'),
								    'a2_AddBld' => array('label' => 'Building'),
									
									'a2_AddCty_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_country_hash,
										'label'=>'Country', 
										'default' => '0', 
										'buttons' => '',
									), 									
									'a2_ConCtyCode' => array(
										'type'=>'list', 
										'data_set' => isdCodeList(),
										'rules' => 'required',
										'label'=>'Country code', 
										'default' => '65', 
										'buttons' => '',
									), 									
									'a2_ConNo' => array('label' => 'Contact Number'),
									'a2_home_phone' => array('label' => 'Home Phone'),
									'a2_business_phone' => array('label' => 'Business Phone'),

								    'a2_email' => array('type'=>'multitext','label' => 'Email','style' => array('width' => '45%','height' => '17px')),
								    'a2_AddFul' => array('label' => 'Address (Overseas)','type'=>'multitext','style' => array('height' => '35px'),),
									
									
								),
							),
								
							'MLCB Applicant 3 Information (If Any)' => array(
								'MLCB Applicant 3 Information (If Any)' => array(
									'a3_identification_type_id' => array(
										'type'=>'list', 
										'data_set' => $id_types_hash, 
										'label' => 'ID. Type', 
										'has_first' => array('0', 'Select Identification Type'), 
										'buttons' => '',
									),
									'a3_uid' => array(
										'label' => 'ID number', 
										'type' => 'custom_html', 
										//value="'.P('uid').'"
										'content' => '<input type="text" name="a3_uid" id="a3_uid" class="" value="'.P('a3_uid').'"> <input type="button" value="Go" id="a3_search_uid" class="search_uid_48" data-applicant-prefix="a3"/>',
									),
									// 'a3_uid' => array(
									// 	'label' => 'ID number / incorporation no', 
									// ), 
									'a3_name' => array('label' => 'Name of individual'), 
									'a3_country_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_nationality_hash, 
										'label'=>'Nationality of individual', 
										'has_first' => array('0', 'Select Nationality'), 
										'buttons' => '',
									),
									'a3_property_ownership' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('property_ownership', 'property_ownerships', 'code', 'name', 'code'), 
										'label'=>'Property Ownership', 
										'has_first' => array('0', 'Select Property Ownership'), 
										'buttons' => '',
									),
									'a3_business_type' => array(
										'type'=>'list', 
										'data_set' => $business_type_data_set,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Business Type', 
										'default' => '0', 
										'buttons' => '',
									), 
									'a3_monthly_income' => array('label' => 'Month 1', 'width' => '2'),
									'a3_Obl' => array(
										'type'=>'list', 
										'data_set' => array('J' => 'JOINT BORROWER', 'G' => 'GUARANTOR'),
										'label'=>'Customer Type', 
									),
									'a3_IncMon2' => array('label' => 'Month 2', 'width' => '2'), 
									'a3_EmpSta' => array(
										'type'=>'list', 
										'data_set' => array('EMP' => 'Employed', 'SELFEMPY' => 'Self Employed', 'UNEMPINC' => 'Unemployed with income', 'UNEMP' => 'Unemployed without income'),
										'label'=>'Employment Status', 
									),
									'a3_IncMon3' => array('label' => 'Month 3', 'width' => '2'), 
								    'a3_DocTyp1' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 1', 
									),
									'a3_IncMonAvg' => array('label' => 'Avg Monthly Income of latest 3 months', 'width' => '2'),
								    'a3_DocTyp2' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 2', 
									),  
									'a3_annual_income' => array('label' => 'Annual Income'),
									'a3_LonCon' => array(
										'type'=>'list', 
										'data_set' => array('Yes'=>'Yes (opt in)','No'=>'No (opt out)'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Customer Consent', 
										'default' => 'No', 
										'buttons' => '',
									), 
									
									'a3_BthDat' => array('type' => 'date','label' => 'Date of Birth'),
									'a3_Gen' => array(
										'type' => 'list', 
										'label'=>'Gender', 
										'data_set' => array('Male' => 'Male', 'Female' => 'Female'), 
										
									), 
									'a3_ethnic_group_id' => array(
										'type'=>'list', 
										'data_set' => $ethnic_group_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Ethnic Group', 
										'buttons' => '',
									), 
									'a3_CurEmp' => array('label' => 'Current Employer'),
									'a3_specialisations_id' => array(
										'type'=>'list', 
										'data_set' => $specialisation_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Specialization', 
										'buttons' => '',
									), 
									'a3_positions_id' => array(
										'type'=>'list', 
										'data_set' => $position_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Position', 
										'buttons' => '',
									), 
									'a3_ACRAPos' => array(
										'type'=>'list', 
										'data_set' => $acra_position_hash,
										'label'=>'ACRA Position', 
										'buttons' => '',
									), 									
									'a3_ProTyp' => array(
										'type'=>'list', 
										'data_set' => array('L'=>'Landed','NL'=>'Non-Landed'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Type of Residential Property', 
										'buttons' => '',
									), 
									'a3_AddPos' => array(
										'label' => '* Postal', 
										'type' => 'custom_html', 
										'content' => '<input type="text" name="a3_AddPos" id="a3_AddPos" value="'.P('a3_AddPos').'" > <input type="button" value="Go" class="search_AddPos" rel="a3" data-applicant-prefix="">',
									), 
								    'a3_AddBlk' => array('label' => 'Block'),
								    'a3_AddStr' => array('label' => 'Street'),
								    'a3_AddUnt' => array('label' => 'Unit No'),
								    'a3_AddBld' => array('label' => 'Building'),
								    //'a3_AddPos' => array('label' => 'Postal'),
									
									'a3_AddCty_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_country_hash,
										'label'=>'Country', 
										'default' => '1', 
										'buttons' => '',
									), 									
									'a3_ConCtyCode' => array(
										'type'=>'list', 
										'data_set' => isdCodeList(),
										'label'=>'Country code', 
										'default' => '65', 
										'buttons' => '',
									), 									
									'a3_ConNo' => array('label' => 'Contact Number'),
									'a3_home_phone' => array('label' => 'Home Phone'),
									'a3_business_phone' => array('label' => 'Business Phone'),

									'a3_email' => array('type'=>'multitext','label' => 'Email','style' => array('width' => '45%','height' => '17px')),
								    'a3_AddFul' => array('label' => 'Address (Overseas)','type'=>'multitext','style' => array('height' => '35px'),),
									
									
								), 
							), 
							'MLCB Applicant 4 Information (If Any)' => array(
								'MLCB Applicant 4 Information (If Any)' => array(
									'a4_identification_type_id' => array(
										'type'=>'list', 
										'data_set' => $id_types_hash, 
										'label' => 'ID. Type', 
										'has_first' => array('0', 'Select Identification Type'), 
										'buttons' => '',
									),
									'a4_uid' => array(
										'label' => 'ID number', 
										'type' => 'custom_html', 
										//value="'.P('uid').'"
										'content' => '<input type="text" name="a4_uid" id="a4_uid" class="" value="'.P('a4_uid').'"> <input type="button" value="Go" id="a4_search_uid" class="search_uid_48" data-applicant-prefix="a4"/>',
									),
									// 'a4_uid' => array(
									// 	'label' => 'ID number / incorporation no', 
									// ), 
									'a4_name' => array('label' => 'Name of individual'), 
									'a4_country_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_nationality_hash, 
										'label'=>'Nationality of individual', 
										'has_first' => array('0', 'Select Nationality'), 
										'buttons' => '',
									),
									'a4_property_ownership' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('property_ownership', 'property_ownerships', 'code', 'name', 'code'), 
										'label'=>'Property Ownership', 
										'has_first' => array('0', 'Select Property Ownership'), 
										'buttons' => '',
									),
									'a4_business_type' => array(
										'type'=>'list', 
										'data_set' => $business_type_data_set,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Business Type', 
										'default' => '0', 
										'buttons' => '',
									), 
									'a4_monthly_income' => array('label' => 'Month 1', 'width' => '2'),
									'a4_Obl' => array(
										'type'=>'list', 
										'data_set' => array('G' => 'GUARANTOR'),
										'label'=>'Customer Type', 
										'default' => 'G', 
									),
									'a4_IncMon2' => array('label' => 'Month 2', 'width' => '2'), 
									'a4_EmpSta' => array(
										'type'=>'list', 
										'data_set' => array('EMP' => 'Employed', 'SELFEMPY' => 'Self Employed', 'UNEMPINC' => 'Unemployed with income', 'UNEMP' => 'Unemployed without income'),
										'label'=>'Employment Status', 
									),
									'a4_IncMon3' => array('label' => 'Month 3', 'width' => '2'), 
								    'a4_DocTyp1' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 1', 
									),
									'a4_IncMonAvg' => array('label' => 'Avg Monthly Income of latest 3 months', 'width' => '2'),
								    'a4_DocTyp2' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 2', 
									),  
									'a4_annual_income' => array('label' => 'Annual Income'),
									'a4_LonCon' => array(
										'type'=>'list', 
										'data_set' => array('Yes'=>'Yes (opt in)','No'=>'No (opt out)'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Customer Consent', 
										'default' => 'No', 
										'buttons' => '',
									), 
									
									'a4_BthDat' => array('type' => 'date','label' => 'Date of Birth'),
									'a4_Gen' => array(
										'type' => 'list', 
										'label'=>'Gender', 
										'data_set' => array('Male' => 'Male', 'Female' => 'Female'), 
										
									), 
									'a4_ethnic_group_id' => array(
										'type'=>'list', 
										'data_set' => $ethnic_group_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Ethnic Group', 
										'buttons' => '',
									), 
									'a4_CurEmp' => array('label' => 'Current Employer'),
									'a4_specialisations_id' => array(
										'type'=>'list', 
										'data_set' => $specialisation_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Specialization', 
										'buttons' => '',
									), 
									'a4_positions_id' => array(
										'type'=>'list', 
										'data_set' => $position_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Position', 
										'buttons' => '',
									), 
									'a4_ACRAPos' => array(
										'type'=>'list', 
										'data_set' => $acra_position_hash,
										'label'=>'ACRA Position', 
										'buttons' => '',
									), 									
									'a4_ProTyp' => array(
										'type'=>'list', 
										'data_set' => array('L'=>'Landed','NL'=>'Non-Landed'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Type of Residential Property', 
										'buttons' => '',
									), 
									'a4_AddPos' => array(
										'label' => '* Postal', 
										'type' => 'custom_html', 
										'content' => '<input type="text" name="a4_AddPos" id="a4_AddPos" value="'.P('a4_AddPos').'" > <input type="button" value="Go" class="search_AddPos" rel="a4" data-applicant-prefix="">',
									), 
								    'a4_AddBlk' => array('label' => 'Block'),
								    'a4_AddStr' => array('label' => 'Street'),
								    'a4_AddUnt' => array('label' => 'Unit No'),
								    'a4_AddBld' => array('label' => 'Building'),
								    //'a4_AddPos' => array('label' => 'Postal'),
									
									'a4_AddCty_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_country_hash,
										'label'=>'Country', 
										'default' => '1', 
										'buttons' => '',
									), 									
									'a4_ConCtyCode' => array(
										'type'=>'list', 
										'data_set' => isdCodeList(),
										'label'=>'Country code', 
										'default' => '65', 
										'buttons' => '',
									), 									
									'a4_ConNo' => array('label' => 'Contact Number'),
									'a4_home_phone' => array('label' => 'Home Phone'),
									'a4_business_phone' => array('label' => 'Business Phone'),

									'a4_email' => array('type'=>'multitext','label' => 'Email','style' => array('width' => '45%','height' => '17px')),
								    'a4_AddFul' => array('label' => 'Address (Overseas)','type'=>'multitext','style' => array('height' => '35px'),),
									
									
								), 
							), 
							'MLCB Applicant 5 Information (If Any)' => array(
								'MLCB Applicant 5 Information (If Any)' => array(
									'a5_identification_type_id' => array(
										'type'=>'list', 
										'data_set' => $id_types_hash, 
										'label' => 'ID. Type', 
										'has_first' => array('0', 'Select Identification Type'), 
										'buttons' => '',
									),
									'a5_uid' => array(
										'label' => 'ID number', 
										'type' => 'custom_html', 
										//value="'.P('uid').'"
										'content' => '<input type="text" name="a5_uid" id="a5_uid" class="" value="'.P('a5_uid').'"> <input type="button" value="Go" id="a5_search_uid" class="search_uid_48" data-applicant-prefix="a5"/>',
									),
									// 'a5_uid' => array(
									// 	'label' => 'ID number / incorporation no', 
									// ), 
									'a5_name' => array('label' => 'Name of individual'), 
									'a5_country_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_nationality_hash, 
										'label'=>'Nationality of individual', 
										'has_first' => array('0', 'Select Nationality'), 
										'buttons' => '',
									),
									'a5_property_ownership' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('property_ownership', 'property_ownerships', 'code', 'name', 'code'), 
										'label'=>'Property Ownership', 
										'has_first' => array('0', 'Select Property Ownership'), 
										'buttons' => '',
									),
									'a5_business_type' => array(
										'type'=>'list', 
										'data_set' => $business_type_data_set,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Business Type', 
										'default' => '0', 
										'buttons' => '',
									), 
									'a5_monthly_income' => array('label' => 'Month 1', 'width' => '2'),
									'a5_Obl' => array(
										'type'=>'list', 
										'data_set' => array('G' => 'GUARANTOR'),
										'label'=>'Customer Type', 
										'default' => 'G', 
									),
									'a5_IncMon2' => array('label' => 'Month 2', 'width' => '2'), 
									'a5_EmpSta' => array(
										'type'=>'list', 
										'data_set' => array('EMP' => 'Employed', 'SELFEMPY' => 'Self Employed', 'UNEMPINC' => 'Unemployed with income', 'UNEMP' => 'Unemployed without income'),
										'label'=>'Employment Status', 
									),
									'a5_IncMon3' => array('label' => 'Month 3', 'width' => '2'), 
								    'a5_DocTyp1' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 1', 
									),
									'a5_IncMonAvg' => array('label' => 'Avg Monthly Income of latest 3 months', 'width' => '2'),
								    'a5_DocTyp2' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 2', 
									),  
									'a5_annual_income' => array('label' => 'Annual Income'),
									'a5_LonCon' => array(
										'type'=>'list', 
										'data_set' => array('Yes'=>'Yes (opt in)','No'=>'No (opt out)'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Customer Consent', 
										'default' => 'No', 
										'buttons' => '',
									), 
									
									'a5_BthDat' => array('type' => 'date','label' => 'Date of Birth'),
									'a5_Gen' => array(
										'type' => 'list', 
										'label'=>'Gender', 
										'data_set' => array('Male' => 'Male', 'Female' => 'Female'), 
										
									), 
									'a5_ethnic_group_id' => array(
										'type'=>'list', 
										'data_set' => $ethnic_group_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Ethnic Group', 
										'buttons' => '',
									), 
									'a5_CurEmp' => array('label' => 'Current Employer'),
									'a5_specialisations_id' => array(
										'type'=>'list', 
										'data_set' => $specialisation_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Specialization', 
										'buttons' => '',
									), 
									'a5_positions_id' => array(
										'type'=>'list', 
										'data_set' => $position_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Position', 
										'buttons' => '',
									), 
									'a5_ACRAPos' => array(
										'type'=>'list', 
										'data_set' => $acra_position_hash,
										'label'=>'ACRA Position', 
										'buttons' => '',
									), 									
									'a5_ProTyp' => array(
										'type'=>'list', 
										'data_set' => array('L'=>'Landed','NL'=>'Non-Landed'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Type of Residential Property', 
										'buttons' => '',
									), 
									'a5_AddPos' => array(
										'label' => '* Postal', 
										'type' => 'custom_html', 
										'content' => '<input type="text" name="a5_AddPos" id="a5_AddPos" value="'.P('a5_AddPos').'" > <input type="button" value="Go" class="search_AddPos" rel="a5" data-applicant-prefix="">',
									), 
								    'a5_AddBlk' => array('label' => 'Block'),
								    'a5_AddStr' => array('label' => 'Street'),
								    'a5_AddUnt' => array('label' => 'Unit No'),
								    'a5_AddBld' => array('label' => 'Building'),
								    //'a5_AddPos' => array('label' => 'Postal'),
									
									'a5_AddCty_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_country_hash,
										'label'=>'Country', 
										'default' => '1', 
										'buttons' => '',
									), 									
									'a5_ConCtyCode' => array(
										'type'=>'list', 
										'data_set' => isdCodeList(),
										'label'=>'Country code', 
										'default' => '65', 
										'buttons' => '',
									), 									
									'a5_ConNo' => array('label' => 'Contact Number'),
									'a5_home_phone' => array('label' => 'Home Phone'),
									'a5_business_phone' => array('label' => 'Business Phone'),

									'a5_email' => array('type'=>'multitext','label' => 'Email','style' => array('width' => '45%','height' => '17px')),
								    'a5_AddFul' => array('label' => 'Address (Overseas)','type'=>'multitext','style' => array('height' => '35px'),),
									
									
								), 
							), 
								
								
							
						);
						}else{
		$input_fields_43 = array(
							'MLCB Application Information' => array(
								'MLCB Applicant Information' => array(
									// 'uid' => array('label' => 'ID', 'rules' => 'required'), 
									'identification_type_id' => array(
										'type'=>'list', 
										'data_set' => $id_types_hash, 
										'label' => 'ID. Type', 
										'has_first' => array('0', 'Select Identification Type'), 
										'rules' => 'required', 
										'buttons' => '',
									),
									'uid' => array(
										'label' => '* ID number', 
										'type' => 'custom_html', 
										'content' => '<input type="text" name="uid" id="uid" value="'.P('uid').'" class="validate[required]"> <input type="button" value="Go" class="search_uid_48" data-applicant-prefix="">
										<input type="hidden" name="borrower_id" id="borrower_id" value="">',
									), 
									'name' => array('rules' => 'required', 'label' => 'Name of individual'), 
									/* 'identification_type_id' => array(
										'has_first' => array('0', 'Select Identification Type'), 
										'type'=>'dropdown', 
										'dropdowndata'=>array('identification_type_id', 'identification_types', 'id', 'name', 'id'), 
										'label' => 'ID. Type', 
										'buttons'=>array(), 
										'rules' => 'required', 
									), */
									/* 'country_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('country_id', 'countries', 'id', 'name', 'id'), 
										'label'=>'Nationality', 
										'has_first' => array('0', 'Select Nationality'), 
										'buttons' => '',
										'rules' => 'required', 
									), */
									
									'country_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_nationality_hash, 
										'label'=>'Nationality of individual', 
										'has_first' => array('0', 'Select Nationality'), 
										'rules' => 'required', 
										'buttons' => '',
									),

									// 'application_number' => array('rules' => 'required'), 
									'loan_type_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('', 'loan_types', 'id', 'name', 'name'), 
										'label'=>'Loan Type', 
										'default' => '2', 
										'rules' => 'required', 
										'buttons' => '',
									),
									'loan_purpose_id' => array(
										'type'=>'list', 
										'data_set' => $loan_purpose_data_set,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Purpose', 
										'default' => '6', 
										'rules' => 'required', 
										'buttons' => '',
									), 
									'amount' => array(
										'label' => 'Requested Loan Amount',
										'rules' => 'required'
									), 
									'property_ownership' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('property_ownership', 'property_ownerships', 'code', 'name', 'code'), 
										'label'=>'Property Ownership', 
										'has_first' => array('0', 'Select Property Ownership'), 
										'buttons' => '',
										'rules' => 'required'
									),
									//'bunos' => array('label' => 'Annual Bonus', 'width' => '1',),
									/*'bunos' => array(
										'label' => 'Annual Bonus',
										'type' => 'custom_html', 
										'width' => '4', 
										'content' => "<input type='text' name='bunos' id='bunos' value='".P('bunos')."' class='' > 
										<label>
											<input type='radio' value=1 name='include_bonus'/>Include
										</label> &nbsp; 
										<label>
											<input type='radio' value=0 name='include_bonus' checked/>Exclude
										</label>"
									),*/
									'monthly_income' => array('label' => 'Month 1', 'width' => '2','rules' => 'required'), 
									'Obl' => array(
										'type'=>'list', 
										'data_set' => array('M' => 'MAIN BORROWER','J' => 'JOINT BORROWER'),
										'label'=>'Customer Type', 
										'default' => 'M',
										'rules' => 'required', 
										// 'buttons' => '',
									),
									'IncMon2' => array('label' => 'Month 2', 'width' => '2','rules' => 'required'), 
									'EmpSta' => array(
										'type'=>'list', 
										'data_set' => array('EMP' => 'Employed', 'SELFEMPY' => 'Self Employed', 'UNEMPINC' => 'Unemployed with income', 'UNEMP' => 'Unemployed without income'),
										'label'=>'Employment Status', 
										'rules' => 'required', 
										// 'buttons' => '',
									),
								    'IncMon3' => array('label' => 'Month 3', 'width' => '2','rules' => 'required'), 
								    'DocTyp1' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 1', 
									),
								    'IncMonAvg' => array('label' => 'Avg Monthly Income of latest 3 months', 'width' => '2'), 
								    'DocTyp2' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 2', 
									),
								    'annual_income',
									/*
									'LonPro' => array(
										'type'=>'list', 
										'data_set' => array('I'=>'INDIVIDUAL','C'=>'NON-INDIVIDUAL'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Type of Loan Product', 
										'default' => 'I', 
										'rules' => 'required', 
										'buttons' => '',
									), */
									'LonCon' => array(
										'type'=>'list', 
										'data_set' => array('Yes'=>'Yes (opt in)','No'=>'No (opt out)'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Customer Consent', 
										'default' => 'No', 
										'rules' => 'required', 
										'buttons' => '',
									), 
									/*
									'business_type' => array(
										'type'=>'list', 
										'data_set' => $business_type_data_set,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Business Type', 
										'default' => '0', 
										'buttons' => '',
										'remarks' => 'Required for individual',
									), */
									'BthDat' => array('type' => 'date','label' => 'Date of Birth', 'rules' => 'required'),
									'Gen' => array(
										'type' => 'list', 
										'label'=>'Gender', 
										'data_set' => array('Male' => 'Male', 'Female' => 'Female'), 
										//'remarks' => 'Required for individual',
										'rules' => 'required',
									), 
									'ethnic_group_id' => array(
										'type'=>'list', 
										'data_set' => $ethnic_group_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Ethnic Group', 
										'buttons' => '',
										'rules' => 'required',
										//'remarks' => 'Required for individual',
									), 
									
									'CurEmp' => array('label' => 'Current Employer'),
									'specialisations_id' => array(
										'type'=>'list', 
										'data_set' => $specialisation_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Specialization', 
										'buttons' => '',
										'rules' => 'required',
										//'remarks'=>'Mandatory for new loan submission'
									), 
									'positions_id' => array(
										'type'=>'list', 
										'data_set' => $position_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Position', 
										'buttons' => '',
										'rules' => 'required',
									), 
									'ProTyp' => array(
										'type'=>'list', 
										'data_set' => array('L'=>'Landed','NL'=>'Non-Landed'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Type of Residential Property', 
										'buttons' => '',
										'rules' => 'required',
									), 
									'AddPos' => array(
										'label' => '* Postal', 
										'type' => 'custom_html', 
										'content' => '<input type="text" name="AddPos" id="AddPos" value="'.P('AddPos').'" class="validate[required]"> <input type="button" value="Go" class="search_AddPos" rel="a1" data-applicant-prefix="">',
									), 
								    'AddBlk' => array('label' => 'Block'),
								    'AddStr' => array('label' => 'Street'),
								    'AddUnt' => array('label' => 'Unit No'),
								    'AddBld' => array('label' => 'Building'),
									
									'AddCty_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_country_hash,
										'label'=>'Country', 
										'rules' => 'required',
										'default' => '1', 
										'buttons' => '',
									), 									
									'ConCtyCode' => array(
										'type'=>'list', 
										'data_set' => isdCodeList(),
										'label'=>'Country code', 
										'rules' => 'required',
										'default' => '65', 
										'buttons' => '',
									), 									
									//'ConNo' => array('rules' => 'required','label' => 'Contact Number','style' => array('width' => '50%','height' => '35px')),

								    'ConNo' => array('label' => 'Contact Number'),
									'home_phone' => array('label' => 'Home Phone'),
									'business_phone' => array('label' => 'Business Phone'),

								    'email' => array('label' => 'Email'),
								    'AddFul' => array('label' => 'Address (Overseas)','type'=>'multitext','style' => array('height' => '35px'),),
									
									// 'IncAnn' => '', 
								    // 'Obl' => '',  
								),  
								'hidden_Information' => array(
									// 'uid' => array('label' => 'ID', 'rules' => 'required'), 
									'LonPro' => array(
										'type'=>'list', 
										'data_set' => array('I'=>'NON-INDIVIDUAL'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Type of Loan Product', 
										'default' => 'I', 
										'rules' => 'required', 
										'buttons' => '',
									), 
								),	
								
								'Report Type' => array(
									'IsDCL' => array(
										'type'=>'boolean', 
										'data_set' => array('0'=>'No','1'=>'Yes'),
										'label'=>'Debt Consolidation Loan', 
										'default' => '0', 
										'buttons' => '',
									), 
								
									'mlcb_report' => array(
										'label' => 'Report', 
										'type' => 'custom_html', 
										'width' => '4', 
										'intable' => 'no', 
										'content' => "<label><input type='radio' value='BM' name='mlcb_report' ". ((!P('mlcb_report') || P('mlcb_report')=='BM')? "checked='checked'": "") ."/>Get Mandatory Report</label> &nbsp; <label><input type='radio' value='MB' name='mlcb_report' ". ((P('mlcb_report')=='MB')? "checked='checked'": "") ."/>Get Basic Report</label> &nbsp; <label><input type='radio' value='ME' name='mlcb_report' ". ((P('mlcb_report')=='ME')? "checked='checked'": "") ."/>Get Enhanced Report</label>"
													 .$script_service_agreement, 
									),
									'valid_license' => array(
										'label' => 'Pre-loan declaration', 
										'type' => 'custom_html', 
										'width' => '4', 
										'intable' => 'no', 
										'content' => "<label><input type='checkbox' value='Yes' name='valid_license' class='validate[required]' ". ((P('valid_license')=='Yes')? "checked='checked'": "") ." />In submitting this request for a credit report in relation to the loan applicant under section 30(5)(a) of the Moneylenders Act, we declare that:</label><ul style='padding-left:50px;'><li style='list-style-type: circle;'><label>We hold a valid moneylending licence under the Moneylenders Act; and</label></li><li style='list-style-type: circle;'><label>We submit this request to the Moneylenders Credit Bureau solely for the purpose of assessing the creditworthiness of the loan applicant and for complying with the aggregate unsecured loan caps under the Moneylenders Act and Rules.</label></li></ul>&nbsp;<style>#hidden_Information_input_section{display:none;}</style>"
																		, 
									),

								), 
								
								),  
								'MLCB Applicant 2 Information (If Any)' => array(
								'MLCB Applicant 2 Information (If Any)' => array(
									'a2_identification_type_id' => array(
										'type'=>'list', 
										'data_set' => $id_types_hash, 
										'label' => 'ID. Type', 
										'has_first' => array('0', 'Select Identification Type'), 
										'buttons' => '',
									),
									'a2_uid' => array(
										'label' => 'ID number', 
										'type' => 'custom_html', 
										//value="'.P('uid').'"
										'content' => '<input type="text" name="a2_uid" id="a2_uid" class="" value="'.P('a2_uid').'"> <input type="button" value="Go" id="a2_search_uid" class="search_uid_48" data-applicant-prefix="a2"/>',
									), 
									
									// 'a2_uid' => array(
									// 	'label' => 'ID number / incorporation no', 
									// ), 
									'a2_name' => array('label' => 'Name of individual'), 
									'a2_country_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_nationality_hash, 
										'label'=>'Nationality of individual', 
										'has_first' => array('0', 'Select Nationality'), 
										'buttons' => '',
									), 
									'a2_property_ownership' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('property_ownership', 'property_ownerships', 'code', 'name', 'code'), 
										'label'=>'Property Ownership', 
										'has_first' => array('0', 'Select Property Ownership'), 
										'buttons' => '',
										'width' => '4'
									),
									'a2_monthly_income' => array('label' => 'Month 1', 'width' => '2'),
									'a2_Obl' => array(
										'type'=>'list', 
										'data_set' => array('J' => 'JOINT BORROWER', 'G' => 'GUARANTOR'),
										'label'=>'Customer Type', 
									), 
									'a2_IncMon2' => array('label' => 'Month 2', 'width' => '2'),
									'a2_EmpSta' => array(
										'type'=>'list', 
										'data_set' => array('EMP' => 'Employed', 'SELFEMPY' => 'Self Employed', 'UNEMPINC' => 'Unemployed with income', 'UNEMP' => 'Unemployed without income'),
										'label'=>'Employment Status', 
									),
									'a2_IncMon3' => array('label' => 'Month 3', 'width' => '2'), 
								    'a2_DocTyp1' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 1', 
									), 
									
									'a2_IncMonAvg' => array('label' => 'Avg Monthly Income of latest 3 months', 'width' => '2'),
								    'a2_DocTyp2' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 2', 
									), 
									'a2_annual_income' => array('label' => 'Annual Income'),
									'a2_LonCon' => array(
										'type'=>'list', 
										'data_set' => array('Yes'=>'Yes (opt in)','No'=>'No (opt out)'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Customer Consent', 
										'default' => 'No', 
										'buttons' => '',
									), 
									/*
									'a2_business_type' => array(
										'type'=>'list', 
										'data_set' => $business_type_data_set,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Business Type', 
										'default' => '0', 
										'buttons' => '',
										'remarks' => 'Required for individual',
									), 
									*/
									'a2_BthDat' => array('type' => 'date','label' => 'Date of Birth'),
									'a2_Gen' => array(
										'type' => 'list', 
										'label'=>'Gender', 
										'data_set' => array('Male' => 'Male', 'Female' => 'Female'), 
										
									), 
									'a2_ethnic_group_id' => array(
										'type'=>'list', 
										'data_set' => $ethnic_group_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Ethnic Group', 
										'buttons' => '',
									), 
									'a2_CurEmp' => array('label' => 'Current Employer'),
									'a2_specialisations_id' => array(
										'type'=>'list', 
										'data_set' => $specialisation_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Specialization', 
										'buttons' => '',
									), 
									'a2_positions_id' => array(
										'type'=>'list', 
										'data_set' => $position_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Position', 
										'buttons' => '',
									), 
									'a2_ProTyp' => array(
										'type'=>'list', 
										'data_set' => array('L'=>'Landed','NL'=>'Non-Landed'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Type of Residential Property', 
										'buttons' => '',
									), 
									'a2_AddPos' => array(
										'label' => '* Postal', 
										'type' => 'custom_html', 
										'content' => '<input type="text" name="a2_AddPos" id="a2_AddPos" value="'.P('a2_AddPos').'" > <input type="button" value="Go" class="search_AddPos" rel="a2" data-applicant-prefix="">',
									), 
								    'a2_AddBlk' => array('label' => 'Block'),
								    'a2_AddStr' => array('label' => 'Street'),
								    'a2_AddUnt' => array('label' => 'Unit No'),
								    'a2_AddBld' => array('label' => 'Building'),
									
									'a2_AddCty_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_country_hash,
										'label'=>'Country', 
										'default' => '1', 
										'buttons' => '',
									), 									
									'a2_ConCtyCode' => array(
										'type'=>'list', 
										'data_set' => isdCodeList(),
										'label'=>'Country code', 
										'default' => '65', 
										'buttons' => '',
									), 									
									//'a2_ConNo' => array('label' => 'Contact Number'),
									'a2_ConNo' => array('label' => 'Contact Number'),
									'a2_home_phone' => array('label' => 'Home Phone'),
									'a2_business_phone' => array('label' => 'Business Phone'),

									'a2_email' => array('label' => 'Email'),
								    'a2_AddFul' => array('label' => 'Address (Overseas)','type'=>'multitext','style' => array('height' => '35px'),),
									
									
								),
								),
								
								'MLCB Applicant 3 Information (If Any)' => array(
								'MLCB Applicant 3 Information (If Any)' => array(
									'a3_identification_type_id' => array(
										'type'=>'list', 
										'data_set' => $id_types_hash, 
										'label' => 'ID. Type', 
										'has_first' => array('0', 'Select Identification Type'), 
										'buttons' => '',
									),
									'a3_uid' => array(
										'label' => 'ID number', 
										'type' => 'custom_html', 
										//value="'.P('uid').'"
										'content' => '<input type="text" name="a3_uid" id="a3_uid" class="" value="'.P('a3_uid').'"> <input type="button" value="Go" id="a3_search_uid" class="search_uid_48" data-applicant-prefix="a3"/>',
									),
									// 'a3_uid' => array(
									// 	'label' => 'ID number / incorporation no', 
									// ), 
									'a3_name' => array('label' => 'Name of individual'), 
									'a3_country_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_nationality_hash, 
										'label'=>'Nationality of individual', 
										'has_first' => array('0', 'Select Nationality'), 
										'buttons' => '',
									),
									'a3_property_ownership' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('property_ownership', 'property_ownerships', 'code', 'name', 'code'), 
										'label'=>'Property Ownership', 
										'has_first' => array('0', 'Select Property Ownership'), 
										'buttons' => '',
										'width' => '4'
									),
									'a3_monthly_income' => array('label' => 'Month 1', 'width' => '2'),
									'a3_Obl' => array(
										'type'=>'list', 
										'data_set' => array('J' => 'JOINT BORROWER', 'G' => 'GUARANTOR'),
										'label'=>'Customer Type', 
									),
									'a3_IncMon2' => array('label' => 'Month 2', 'width' => '2'), 
									'a3_EmpSta' => array(
										'type'=>'list', 
										'data_set' => array('EMP' => 'Employed', 'SELFEMPY' => 'Self Employed', 'UNEMPINC' => 'Unemployed with income', 'UNEMP' => 'Unemployed without income'),
										'label'=>'Employment Status', 
									),
									'a3_IncMon3' => array('label' => 'Month 3', 'width' => '2'), 
								    'a3_DocTyp1' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 1', 
									),
									'a3_IncMonAvg' => array('label' => 'Avg Monthly Income of latest 3 months', 'width' => '2'),
								    'a3_DocTyp2' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 2', 
									),  
									'a3_annual_income' => array('label' => 'Annual Income'),
									'a3_LonCon' => array(
										'type'=>'list', 
										'data_set' => array('Yes'=>'Yes (opt in)','No'=>'No (opt out)'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Customer Consent', 
										'default' => 'No', 
										'buttons' => '',
									), 
									/*
									'a3_business_type' => array(
										'type'=>'list', 
										'data_set' => $business_type_data_set,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Business Type', 
										'default' => '0', 
										'buttons' => '',
										'remarks' => 'Required for individual',
									), 
									*/
									'a3_BthDat' => array('type' => 'date','label' => 'Date of Birth'),
									'a3_Gen' => array(
										'type' => 'list', 
										'label'=>'Gender', 
										'data_set' => array('Male' => 'Male', 'Female' => 'Female'), 
									), 
									'a3_ethnic_group_id' => array(
										'type'=>'list', 
										'data_set' => $ethnic_group_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Ethnic Group', 
										'buttons' => '',
									), 
									'a3_CurEmp' => array('label' => 'Current Employer'),
									'a3_specialisations_id' => array(
										'type'=>'list', 
										'data_set' => $specialisation_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Specialization', 
										'buttons' => '',
									), 
									'a3_positions_id' => array(
										'type'=>'list', 
										'data_set' => $position_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Position', 
										'buttons' => '',
									), 
									'a3_ProTyp' => array(
										'type'=>'list', 
										'data_set' => array('L'=>'Landed','NL'=>'Non-Landed'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Type of Residential Property', 
										'buttons' => '',
									), 
									'a3_AddPos' => array(
										'label' => '* Postal', 
										'type' => 'custom_html', 
										'content' => '<input type="text" name="a3_AddPos" id="a3_AddPos" value="'.P('a3_AddPos').'" > <input type="button" value="Go" class="search_AddPos" rel="a3" data-applicant-prefix="">',
									), 
								    'a3_AddBlk' => array('label' => 'Block'),
								    'a3_AddStr' => array('label' => 'Street'),
								    'a3_AddUnt' => array('label' => 'Unit No'),
								    'a3_AddBld' => array('label' => 'Building'),
									
									'a3_AddCty_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_country_hash,
										'label'=>'Country', 
										'default' => '1', 
										'buttons' => '',
									), 									
									'a3_ConCtyCode' => array(
										'type'=>'list', 
										'data_set' => isdCodeList(),
										'label'=>'Country code', 
										'default' => '65', 
										'buttons' => '',
									), 									
									//'a3_ConNo' => array('label' => 'Contact Number'),
									'a3_ConNo' => array('label' => 'Contact Number'),
									'a3_home_phone' => array('label' => 'Home Phone'),
									'a3_business_phone' => array('label' => 'Business Phone'),

									'a3_email' =>array('label' => 'Email'),
								    'a3_AddFul' => array('label' => 'Address (Overseas)','type'=>'multitext','style' => array('height' => '35px'),),
									
									
								), 
								), 
								
								'MLCB Applicant 4 Information (If Any)' => array(
								'MLCB Applicant 4 Information (If Any)' => array(
									'a4_identification_type_id' => array(
										'type'=>'list', 
										'data_set' => $id_types_hash, 
										'label' => 'ID. Type', 
										'has_first' => array('0', 'Select Identification Type'), 
										'buttons' => '',
									),
									'a4_uid' => array(
										'label' => 'ID number', 
										'type' => 'custom_html', 
										//value="'.P('uid').'"
										'content' => '<input type="text" name="a4_uid" id="a4_uid" class="" value="'.P('a4_uid').'"> <input type="button" value="Go" id="a4_search_uid" class="search_uid_48" data-applicant-prefix="a4"/>',
									),
									// 'a4_uid' => array(
									// 	'label' => 'ID number / incorporation no', 
									// ), 
									'a4_name' => array('label' => 'Name of individual'), 
									'a4_country_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_nationality_hash, 
										'label'=>'Nationality of individual', 
										'has_first' => array('0', 'Select Nationality'), 
										'buttons' => '',
									),
									'a4_property_ownership' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('property_ownership', 'property_ownerships', 'code', 'name', 'code'), 
										'label'=>'Property Ownership', 
										'has_first' => array('0', 'Select Property Ownership'), 
										'buttons' => '',
										'width' => '4'
									),
									'a4_monthly_income' => array('label' => 'Month 1', 'width' => '2'),
									'a4_Obl' => array(
										'type'=>'list', 
										'data_set' => array( 'G' => 'GUARANTOR'),
										'label'=>'Customer Type', 
										'default' => 'G', 
									),
									'a4_IncMon2' => array('label' => 'Month 2', 'width' => '2'), 
									'a4_EmpSta' => array(
										'type'=>'list', 
										'data_set' => array('EMP' => 'Employed', 'SELFEMPY' => 'Self Employed', 'UNEMPINC' => 'Unemployed with income', 'UNEMP' => 'Unemployed without income'),
										'label'=>'Employment Status', 
									),
									'a4_IncMon3' => array('label' => 'Month 3', 'width' => '2'), 
								    'a4_DocTyp1' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 1', 
									),
									'a4_IncMonAvg' => array('label' => 'Avg Monthly Income of latest 3 months', 'width' => '2'),
								    'a4_DocTyp2' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 2', 
									),  
									'a4_annual_income' => array('label' => 'Annual Income'),
									'a4_LonCon' => array(
										'type'=>'list', 
										'data_set' => array('Yes'=>'Yes (opt in)','No'=>'No (opt out)'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Customer Consent', 
										'default' => 'No', 
										'buttons' => '',
									), 
									/*
									'a4_business_type' => array(
										'type'=>'list', 
										'data_set' => $business_type_data_set,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Business Type', 
										'default' => '0', 
										'buttons' => '',
										'remarks' => 'Required for individual',
									), 
									*/
									'a4_BthDat' => array('type' => 'date','label' => 'Date of Birth'),
									'a4_Gen' => array(
										'type' => 'list', 
										'label'=>'Gender', 
										'data_set' => array('Male' => 'Male', 'Female' => 'Female'), 
									), 
									'a4_ethnic_group_id' => array(
										'type'=>'list', 
										'data_set' => $ethnic_group_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Ethnic Group', 
										'buttons' => '',
									), 
									'a4_CurEmp' => array('label' => 'Current Employer'),
									'a4_specialisations_id' => array(
										'type'=>'list', 
										'data_set' => $specialisation_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Specialization', 
										'buttons' => '',
									), 
									'a4_positions_id' => array(
										'type'=>'list', 
										'data_set' => $position_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Position', 
										'buttons' => '',
									), 
									'a4_ProTyp' => array(
										'type'=>'list', 
										'data_set' => array('L'=>'Landed','NL'=>'Non-Landed'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Type of Residential Property', 
										'buttons' => '',
									), 
									'a4_AddPos' => array(
										'label' => '* Postal', 
										'type' => 'custom_html', 
										'content' => '<input type="text" name="a4_AddPos" id="a4_AddPos" value="'.P('a4_AddPos').'" > <input type="button" value="Go" class="search_AddPos" rel="a4" data-applicant-prefix="">',
									), 
								    'a4_AddBlk' => array('label' => 'Block'),
								    'a4_AddStr' => array('label' => 'Street'),
								    'a4_AddUnt' => array('label' => 'Unit No'),
								    'a4_AddBld' => array('label' => 'Building'),
									
									'a4_AddCty_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_country_hash,
										'label'=>'Country', 
										'default' => '1', 
										'buttons' => '',
									), 									
									'a4_ConCtyCode' => array(
										'type'=>'list', 
										'data_set' => isdCodeList(),
										'label'=>'Country code', 
										'default' => '65', 
										'buttons' => '',
									), 									
									//'a4_ConNo' => array('label' => 'Contact Number'),
									'a4_ConNo' => array('label' => 'Contact Number'),
									'a4_home_phone' => array('label' => 'Home Phone'),
									'a4_business_phone' => array('label' => 'Business Phone'),

									'a4_email' => array('label' => 'Email'),
								    'a4_AddFul' => array('label' => 'Address (Overseas)','type'=>'multitext','style' => array('height' => '35px'),),
									
									
								), 
								), 
								'MLCB Applicant 5 Information (If Any)' => array(
								'MLCB Applicant 5 Information (If Any)' => array(
									'a5_identification_type_id' => array(
										'type'=>'list', 
										'data_set' => $id_types_hash, 
										'label' => 'ID. Type', 
										'has_first' => array('0', 'Select Identification Type'), 
										'buttons' => '',
									),
									'a5_uid' => array(
										'label' => 'ID number', 
										'type' => 'custom_html', 
										//value="'.P('uid').'"
										'content' => '<input type="text" name="a5_uid" id="a5_uid" class="" value="'.P('a5_uid').'"> <input type="button" value="Go" id="a5_search_uid" class="search_uid_48" data-applicant-prefix="a5"/>',
									),
									// 'a5_uid' => array(
									// 	'label' => 'ID number / incorporation no', 
									// ), 
									'a5_name' => array('label' => 'Name of individual'), 
									'a5_country_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_nationality_hash, 
										'label'=>'Nationality of individual', 
										'has_first' => array('0', 'Select Nationality'), 
										'buttons' => '',
									),
									'a5_property_ownership' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('property_ownership', 'property_ownerships', 'code', 'name', 'code'), 
										'label'=>'Property Ownership', 
										'has_first' => array('0', 'Select Property Ownership'), 
										'buttons' => '',
										'width' => '4'
									),
									'a5_monthly_income' => array('label' => 'Month 1', 'width' => '2'),
									'a5_Obl' => array(
										'type'=>'list', 
										'data_set' => array('G' => 'GUARANTOR'),
										'label'=>'Customer Type', 
										'default' => 'G', 
									),
									'a5_IncMon2' => array('label' => 'Month 2', 'width' => '2'), 
									'a5_EmpSta' => array(
										'type'=>'list', 
										'data_set' => array('EMP' => 'Employed', 'SELFEMPY' => 'Self Employed', 'UNEMPINC' => 'Unemployed with income', 'UNEMP' => 'Unemployed without income'),
										'label'=>'Employment Status', 
									),
									'a5_IncMon3' => array('label' => 'Month 3', 'width' => '2'), 
								    'a5_DocTyp1' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 1', 
									),
									'a5_IncMonAvg' => array('label' => 'Avg Monthly Income of latest 3 months', 'width' => '2'),
								    'a5_DocTyp2' => array(
										'type'=>'list', 
										'data_set' => array('IR8A' => 'IR8A', 'PaySlip' => 'PaySlip', 'Ltr' => 'Employment Letter', 'CPF' => 'CPF', 'Receipts' => 'Receipts', 'NOA' => 'NOA', 'NA' => 'NA', 'OTHERS' => 'OTHERS'), 
										'label'=>'Income Document Type 2', 
									),  
									'a5_annual_income' => array('label' => 'Annual Income'),
									'a5_LonCon' => array(
										'type'=>'list', 
										'data_set' => array('Yes'=>'Yes (opt in)','No'=>'No (opt out)'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Customer Consent', 
										'default' => 'No', 
										'buttons' => '',
									), 
									/*
									'a5_business_type' => array(
										'type'=>'list', 
										'data_set' => $business_type_data_set,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Business Type', 
										'default' => '0', 
										'buttons' => '',
										'remarks' => 'Required for individual',
									), 
									*/
									'a5_BthDat' => array('type' => 'date','label' => 'Date of Birth'),
									'a5_Gen' => array(
										'type' => 'list', 
										'label'=>'Gender', 
										'data_set' => array('Male' => 'Male', 'Female' => 'Female'), 
									), 
									'a5_ethnic_group_id' => array(
										'type'=>'list', 
										'data_set' => $ethnic_group_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Ethnic Group', 
										'buttons' => '',
									), 
									'a5_CurEmp' => array('label' => 'Current Employer'),
									'a5_specialisations_id' => array(
										'type'=>'list', 
										'data_set' => $specialisation_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Specialization', 
										'buttons' => '',
									), 
									'a5_positions_id' => array(
										'type'=>'list', 
										'data_set' => $position_hash,
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Position', 
										'buttons' => '',
									), 
									'a5_ProTyp' => array(
										'type'=>'list', 
										'data_set' => array('L'=>'Landed','NL'=>'Non-Landed'),
										// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
										'label'=>'Type of Residential Property', 
										'buttons' => '',
									), 
									'a5_AddPos' => array(
										'label' => '* Postal', 
										'type' => 'custom_html', 
										'content' => '<input type="text" name="a5_AddPos" id="a5_AddPos" value="'.P('a5_AddPos').'" > <input type="button" value="Go" class="search_AddPos" rel="a5" data-applicant-prefix="">',
									), 
								    'a5_AddBlk' => array('label' => 'Block'),
								    'a5_AddStr' => array('label' => 'Street'),
								    'a5_AddUnt' => array('label' => 'Unit No'),
								    'a5_AddBld' => array('label' => 'Building'),
									
									'a5_AddCty_id' => array(
										'type'=>'list', 
										'data_set' => $mlcb_country_hash,
										'label'=>'Country', 
										'default' => '1', 
										'buttons' => '',
									), 									
									'a5_ConCtyCode' => array(
										'type'=>'list', 
										'data_set' => isdCodeList(),
										'label'=>'Country code', 
										'default' => '65', 
										'buttons' => '',
									), 									
									//'a5_ConNo' => array('label' => 'Contact Number'),
									'a5_ConNo' => array('label' => 'Contact Number'),
									'a5_home_phone' => array('label' => 'Home Phone'),
									'a5_business_phone' => array('label' => 'Business Phone'),

									'a5_email' => array('label' => 'Email'),
								    'a5_AddFul' => array('label' => 'Address (Overseas)','type'=>'multitext','style' => array('height' => '35px'),),
									
									
								), 
								), 
								
								
								
						);
		
		}			
		$input_fields = array(
					'MLCB Application Information' => array(
						'MLCB Application Information' => array(
							// 'uid' => array('label' => 'ID', 'rules' => 'required'), 
							'identification_type_id' => array(
								'type'=>'list', 
								'data_set' => $id_types_hash, 
								'label' => 'ID. Type', 
								'has_first' => array('0', 'Select Identification Type'), 
								'rules' => 'required', 
								'buttons' => '',
								'remarks' => 'Please select Unique Entity No. if entered incorporation no.',
							),
							'uid' => array(
								'label' => '* ID number / incorporation no', 
								'type' => 'custom_html', 
								'content' => '<input type="text" name="uid" id="uid" value="'.P('uid').'" class="validate[required]"> <input type="button" value="Go" id="search_uid" class="search_uid">
								<input type="hidden" name="borrower_id" id="borrower_id" value="">',
							), 
							'name' => array('rules' => 'required', 'label' => 'Name of individual / company'), 
							/* 'identification_type_id' => array(
								'has_first' => array('0', 'Select Identification Type'), 
								'type'=>'dropdown', 
								'dropdowndata'=>array('identification_type_id', 'identification_types', 'id', 'name', 'id'), 
								'label' => 'ID. Type', 
								'buttons'=>array(), 
								'rules' => 'required', 
							), */
							/* 'country_id' => array(
								'type'=>'dropdown', 
								'dropdowndata'=>array('country_id', 'countries', 'id', 'name', 'id'), 
								'label'=>'Nationality', 
								'has_first' => array('0', 'Select Nationality'), 
								'buttons' => '',
								'rules' => 'required', 
							), */
							'country_id' => array(
								'type'=>'list', 
								'data_set' => $mlcb_nationality_hash, 
								'label'=>'Nationality of individual / company', 
								'has_first' => array('0', 'Select Nationality'), 
								'rules' => 'required', 
								'buttons' => '',
							),

							// 'application_number' => array('rules' => 'required'), 
							'loan_type_id' => array(
								'type'=>'dropdown', 
								'dropdowndata'=>array('', 'loan_types', 'id', 'name', 'name'), 
								'label'=>'Loan Type', 
								'default' => '2', 
								'rules' => 'required', 
								'buttons' => '',
							),
							'loan_purpose_id' => array(
								'type'=>'list', 
								'data_set' => $loan_purpose_data_set,
								// 'dropdowndata'=>array('', 'loan_purposes', 'id', 'name', 'name'), 
								'label'=>'Purpose', 
								'default' => '7', 
								'rules' => 'required', 
								'buttons' => '',
							),
							//'annual_income' => array('rules' => 'required'), 
							'annual_income' => array(
								'label' => 'Annual Income', 
								'type' => 'custom_html', 
								'width' => '2', 
								'intable' => 'yes', 
								'content' => "<input type='text' id='annual_income' name='annual_income' style='width:100%;' data-mlcb='".get_option("enable_mlcb_43")."' value>", 
							),
							'amount' => array('rules' => 'required'), 
							'property_ownership' => array(
								'type'=>'dropdown', 
								'dropdowndata'=>array('property_ownership', 'property_ownerships', 'code', 'name', 'code'), 
								'label'=>'Property Ownership', 
								'has_first' => array('0', 'Select Property Ownership'), 
								'buttons' => '',
								'rules' => 'required'
							),
						), 
						'Report' => array(
							'mlcb_report' => array(
								'label' => 'Report', 
								'type' => 'custom_html', 
								'width' => '4', 
								'intable' => 'no', 
								'content' => "<label><input type='radio' value='BM' name='mlcb_report' ". ((!P('mlcb_report') || P('mlcb_report')=='BM')? "checked='checked'": "") ."/>Get Mandatory Report</label> &nbsp; <label><input type='radio' value='MB' name='mlcb_report' ". ((P('mlcb_report')=='MB')? "checked='checked'": "") ."/>Get Basic Report</label> &nbsp; <label><input type='radio' value='ME' name='mlcb_report' ". ((P('mlcb_report')=='ME')? "checked='checked'": "") ."/>Get Enhanced Report</label>"
											 .$script_service_agreement, 
							),
						), 
					)
				);
		
		if(get_option("enable_mlcb_43")){
			$this->set_input_fields($input_fields_43);
		}else{
			$this->set_input_fields($input_fields);
		}

		/*if(!get_option("enable_mlcb_43"))
			unset($input_fields['MLCB Application Information']['New MLCB Fields for B1']);
		*/
	
		$this->bulk_action['reject_application'] = array(
			'label' => 'Reject Application' ,
			'form' => array(
				'reason' => array(
					'type' => 'list', 
					'data_set' => array(
						'BANKRUPT' => 'Bankrupt',
						'EXCDQTUM' => 'Exceed Income/ Global Cap',
						'BUSIDECI' => 'Business Decision - Assess as too risky',
						'OTHDEE' => 'Data entry errors',
						'OTHDWL' => 'Doesn\'t want to take loan',
						'OTHERS' => 'Others',
					), 
					'default' => 'OTHERS', 
					'rules' => 'required', 
				),
				'message' => array('type' => 'multitext', 'label' => 'Remarks')
			), 
		);

		if(get_option("enable_mlcb_43"))
		{
			$this->bulk_action['reject_application']['form']['reason']['data_set'] = array(
				// '' => 'Select',
				'FCABAN' => 'Fail credit assessment – Bankrupt', 
				'FCAPRH' => 'Fail credit assessment – Poor repayment history',
				'FCAOUT' => 'Fail credit assessment – Too many outstanding loans',
				'FCAINI' => 'Fail credit assessment – Insufficient income to repay loan',
				'FCADNL' => 'Fail credit assessment – Under MLAS blacklist or “Do Not Lend” list',
				'RREXC' => 'Regulatory requirement – Loan requested exceeds borrowing cap',
				'RRNOD' => 'Regulatory requirement – Documents required for loan application not provided',
				'RRMDRS' => 'Regulatory requirement – Customer on Moneylenders Debt Restructuring Scheme',
				'WITHDRAW' => 'Withdrawal of loan application by borrower',
				'UNLAWFUL' => 'Suspicion of money-laundering, terrorism financing or other unlawful activities',
			);
			unset($this->bulk_action['reject_application']['form']['reason']['default']);
			
			$this->bulk_action['reject_application']['form']['reason2'] = array(
				'type' => 'list', 
				'data_set' => array(
					'FCABAN' => 'Fail credit assessment – Bankrupt', 
					'FCAPRH' => 'Fail credit assessment – Poor repayment history',
					'FCAOUT' => 'Fail credit assessment – Too many outstanding loans',
					'FCAINI' => 'Fail credit assessment – Insufficient income to repay loan',
					'FCADNL' => 'Fail credit assessment – Under MLAS blacklist or “Do Not Lend” list',
					'RREXC' => 'Regulatory requirement – Loan requested exceeds borrowing cap',
					'RRNOD' => 'Regulatory requirement – Documents required for loan application not provided',
					'RRMDRS' => 'Regulatory requirement – Customer on Moneylenders Debt Restructuring Scheme',
					'WITHDRAW' => 'Withdrawal of loan application by borrower',
					'UNLAWFUL' => 'Suspicion of money-laundering, terrorism financing or other unlawful activities',
				), 
			);
			$this->bulk_action['reject_application']['form']['reason3'] = array(
				'type' => 'list', 
				'data_set' => array(
					'FCABAN' => 'Fail credit assessment – Bankrupt', 
					'FCAPRH' => 'Fail credit assessment – Poor repayment history',
					'FCAOUT' => 'Fail credit assessment – Too many outstanding loans',
					'FCAINI' => 'Fail credit assessment – Insufficient income to repay loan',
					'FCADNL' => 'Fail credit assessment – Under MLAS blacklist or “Do Not Lend” list',
					'RREXC' => 'Regulatory requirement – Loan requested exceeds borrowing cap',
					'RRNOD' => 'Regulatory requirement – Documents required for loan application not provided',
					'RRMDRS' => 'Regulatory requirement – Customer on Moneylenders Debt Restructuring Scheme',
					'WITHDRAW' => 'Withdrawal of loan application by borrower',
					'UNLAWFUL' => 'Suspicion of money-laundering, terrorism financing or other unlawful activities',
				), 
			);
		}
		
		$c_html = '
		<script>
		function reject_application_validate() {
			$("#bulk_reject_application #session_message").remove();
			if($("#bulk_reject_application #reason").val()=="OTHERS" && $("#bulk_reject_application #message").val()=="") {
				$( "<div id=\"session_message\"><ul class=\"message_error\"><li>Remarks field is required.</li></ul></div>" ).insertBefore( "#bulk_reject_application table.normal" );
				$("#bulk_reject_application #message").focus();
				return false;
			}
			
			/* 
			max length = 500 
			minus (the length of dropdown value) and minus (the length of string " | " as separator when sending it to MLCB)
			500 - select.val.length - 3 = new_max_len
			*/
			var new_max_len = 500 - $("#bulk_reject_application select#reason").val().length - 3;
			if($("#bulk_reject_application #message").val().length>new_max_len) {
				$( "<div id=\"session_message\"><ul class=\"message_error\"><li>Remarks has a maximum length of "+new_max_len+" chars.</li></ul></div>" ).insertBefore( "#bulk_reject_application table.normal" );
				return false;
			}
			
			return true;
		}
		$(document).ready(function(){ 
			$("body").addClass("mlcb_application");
			
			$("select#reason option[value=\'\']").remove();
			$attr = $("#bulk_reject_application input[type=button]").attr("onclick");
			$("#bulk_reject_application input[type=button]").attr("onclick", "if(!reject_application_validate()) return false;"+$attr);
		});
		</script>
		<style>
		textarea:focus {background: #FFFBCF;}
		</style>
		';
		$this->custom_bottom_view( $c_html );
		
		// $this->bulk_action['delete_mlcb'] = array(
			// 'label' => 'Delete',
		// );
		if(session_get('username') && !is_admin() && !is_root()) $this->enable_ro('vt_user_id');
	}
	
	function edit()
	{	
			if(isset($_SESSION['mlcb_form_data']))
		unset($_SESSION['mlcb_form_data']);

		$this->called_method = 'edit';
		$LonPro = $this->db->get_first("SELECT LonPro FROM mlcb_applications WHERE id = '". $this->db->mres(G('id')) ."'");
		if($LonPro=='C' && G('mode')!='NI'){
			//$REQUEST_URI=trim($_SERVER['REQUEST_URI'],'&');
			//$REQUEST_URI=$REQUEST_URI.'&mode=NI';
			redirect("index.php/mlcb_application/edit?id=".G('id')."&mode=NI");
		}
		
		$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE mlcb_application_id = '". $this->db->mres(G('id')) ."'");
		if($disbursement_id)
		{
			flash_message("error", "Application already processed.");
			goback();
		}
		$created_on = $this->db->get_first("SELECT created_on FROM mlcb_applications WHERE id = '". $this->db->mres(G('id')) ."'");
		if(strtotime($created_on) < strtotime('2018-11-30'))
		{
			flash_message("error", "You can edit applicaion before 30-11-2018.");
			goback();
		}
		
		$this->init_input_fields();
		return $this->_handler_edit();
	}	
	function add(){
		$this->called_method = 'add';
		if($this->form_submitted())
		{
			if($_POST['LonPro']=='C'){
				$_POST['loan_purpose_id']=1;
			}
			
			$this->db->query("SET autocommit=0;");
		}else{
			//$_SESSION['mlcb_form_data']='';
		}
		$this->init_input_fields();
		
		return $this->_handler_add();
	
	}		
	function delete_mlcb($ids) 
	{
		$ma_ids = implode(',', $ids);
		if(!$ma_ids) goback();
		
		if($this->db->update_record("mlcb_applications", array('deleted' => '1'), "id IN ($ma_ids)"))
		{
			$cnt = $this->db->affected_rows();
			flash_message("success", "$cnt MLCB application entries Deleted." );
		}
		else
		{
			$error = $this->db->get_error();
			if($error) 
				flash_message("info", "No MLCB application entries Deleted." );
			else
				flash_message("error", "Error when deleting MLCB application entries. -- $error" );
		}
		goback();
	}
	
	function view() 
	{
		$this->called_method = 'view';
		
		#Conditional filter to work only on view pages to display current date's entries only
		$current_date = date("Y-m-d");
		$this->view_code['where'] = array("ma.created_on = '$current_date' AND ma.deleted='0'");
		
		// Display#print_data_table
		$this->print_data_table('view');
		
	}
	
	//(2016-01-22)Ryan: show a mlcb report link
	function do_after_insert($id)
	{
		//die('inserting');
		#Some on the fly auto variables like creator_id and application_amount to be saved in applications table
		$application_owner = session_get('uid');
		if(implode(", ", session_get('roles')) == "Sub Agent" || implode(", ", session_get('roles')) == "Sub Agent 1" || implode(", ", session_get('roles')) == "Sub Agent 2" || implode(", ", session_get('roles')) == "Sub Agent 3" || implode(", ", session_get('roles')) == "Sub Agent 4")
		{
			$application_owner = $this->db->get_first("SELECT parent_id FROM vt_users WHERE id = '$application_owner'");
		}
		
		//derive monthly and past 6m income from annual income if MLCB version is < 4.3
		if(!get_option("enable_mlcb_43"))
		{
			
			
			
				$annual_income = $this->get_input('annual_income');
				$monthly_income = round($annual_income/12, 2);
				$past_6m_income = round($annual_income/2, 2);
				
				$borrower_id = P('borrower_id');
				/* if there is no borrower_id then fetch from DB based on UID */
				if(!$borrower_id) $borrower_id = $this->db->get_first("SELECT id FROM borrowers WHERE uid = '" . P('uid') . "' LIMIT 1");
				
				$this->db->update_record('mlcb_applications', array('vt_user_id'=>$application_owner, 'monthly_income'=>$monthly_income, 'past_6m_income'=>$past_6m_income, 'borrower_id' => $borrower_id), "id=$id");
			
		}else{
			if($this->get_input('LonPro')=='I'){
				$include_bonus = P('include_bonus');
				if ($include_bonus == 1) {
					$bunos = $this->get_input('bunos');
					$monthly_bonus = round($bunos / 12, 2);
				}else{
					$monthly_bonus = 0;
				}

				$mon1_raw = $this->get_input('monthly_income');
				$mon2_raw = $this->get_input('IncMon2');
				$mon3_raw = $this->get_input('IncMon3');

				$mon1 = $mon1_raw + $monthly_bonus;
				$mon2 = $mon2_raw + $monthly_bonus;
				$mon3 = $mon3_raw + $monthly_bonus;
				
				$this->db->update_record('mlcb_applications', array('monthly_income'=>$mon1, 'IncMon2'=>$mon2, 'IncMon3'=>$mon3, 'monthly_income_raw'=>$mon1_raw, 'IncMon2_raw'=>$mon2_raw, 'IncMon3_raw'=>$mon3_raw, 'include_bonus'=> $include_bonus ), "id=$id");
			}
		}
		
		// When Reloan updating latest mlcb details in borrowers table
		$borrower_id = $this->db->get_first("SELECT id FROM borrowers WHERE uid = '" . P('uid') . "' LIMIT 1");
		if($borrower_id) {
			$dob = iso_date($this->get_input('BthDat'), get_option('date_input_format' , '%d-%m-%Y') );
			if($this->get_input('LonPro')=='I'){
				$gender = $this->get_input('Gen');
				$current_company = $this->get_input('CurEmp');
				$email = $this->get_input('email');
			}
			$property_ownership = $this->db->mres(P('property_ownership'));
			$pincode = $this->get_input('AddPos');
			$blk = $this->get_input('AddBlk');
			$unit = $this->get_input('AddUnt');
			$street = $this->get_input('AddStr');
			$building = $this->get_input('AddBld');
			$hand_phone = $this->get_input('ConNo');
			$home_phone = $this->get_input('home_phone');
			$work_phone = $this->get_input('business_phone');
			
			$address='';
			if(!empty($blk)){
				$address .= 'BLK '.$blk;
			}
			if(!empty($street)){
				$address .= ' '.$street;
			}
			if(!empty($unit)){
				$address .= ' '.'#'.$unit;
			}
			if(!empty($building)){
				$address .= ' '.$building;
			}
			if($this->get_input('AddCty_id')){
				$country = $this->db->get_first("SELECT country FROM countries WHERE id='".$this->get_input('AddCty_id')."'");
				$address .= ' '.$country;
			}
			if(!empty($pincode)){
				$address .= ' '.$pincode;
			}
			if(!$this->db->update_record('borrowers', array('dob'=>$dob, 'gender'=>$gender, 'company'=>$current_company, 'property_ownership'=>$property_ownership, 'pincode'=>$pincode, 'blk'=>$blk, 'unit'=> $unit, 'street'=> $street, 'address1'=> $address, 'hand_phone'=> $hand_phone, 'home_phone'=> $home_phone, 'work_phone'=> $work_phone, 'email'=> $email ), "id=$borrower_id"))
			{
				flash_message("error", "Failed to update in borrowers");
			}
		}

		$mlcb_report = $this->get_input('mlcb_report');
		$mlcb_reports_arr = array(
			'BM' => 'Get Mandatory Report',
			'MB' => 'Get Basic Report',
			'ME' => 'Get Enhanced Report',
		);
		//die('imhere');
		$mlcb_report_link = site_url("mlcb_application/get_mlcb_report/$id/$mlcb_report/1");
		if(isset($mlcb_reports_arr[$mlcb_report]))
		{
			// flash_message("success", "{$mlcb_reports_arr[$mlcb_report]} <a href='$mlcb_report_link' class='mlcb_report_download'>here</a>.");
			flash_message("success", "Application Number: $id");
			$LonCon_a1 = $this->db->get_first("SELECT LonCon FROM mlcb_applications WHERE id = '$id'");
			if($LonCon_a1=='Yes'){
				$pdf = site_url("mlcb_application/print_pdf/$id/optin");
			}else{
				$pdf = site_url("mlcb_application/print_pdf/$id/optout");
			}
			
			
			flash_message("success", "<a href='$pdf' target='_blank'>Print Application documents</a>");

			$message=$this->get_mlcb_report($id, $mlcb_report, 1, 1);//last parameter for commit;
			if($message=='error'){
				$_SESSION['mlcb_form_data']=$_POST;
				print "<style>.message_success{display:none;}</style>";
				//$this->db->commit();
				$this->db->rollback();
				$this->db->query("SET autocommit=1;");

				$ms = load_class('message');
				$ms->fetch_clean('success');
				goback();
			}else{
				$_SESSION['mlcb_form_data']='';
				$this->db->commit();
				$this->db->query("SET autocommit=1;");
				
				flash_message("success", "Application Number: $id");

				$pdf = site_url("mlcb_application/print_pdf/$id");
				$LonCon_a1 = $this->db->get_first("SELECT LonCon FROM mlcb_applications WHERE id = '$id'");
				if($LonCon_a1=='Yes'){
					$pdf = site_url("mlcb_application/print_pdf/$id/optin");
				}else{
					$pdf = site_url("mlcb_application/print_pdf/$id/optout");
				}
				
				flash_message("success", "<a href='$pdf' target='_blank'>Print Application documents</a>");
			
			}
			/*
			if(P('submit_save_back') == "Save+Back")
				{
					redirect("index.php/mlcb_application");
				}
			*/
		}
	}
	//added by Prashant
	function do_after_update($id)
	{
		//die('inserting');
		#Some on the fly auto variables like creator_id and application_amount to be saved in applications table
		$application_owner = session_get('uid');
		if(implode(", ", session_get('roles')) == "Sub Agent" || implode(", ", session_get('roles')) == "Sub Agent 1" || implode(", ", session_get('roles')) == "Sub Agent 2" || implode(", ", session_get('roles')) == "Sub Agent 3" || implode(", ", session_get('roles')) == "Sub Agent 4")
		{
			$application_owner = $this->db->get_first("SELECT parent_id FROM vt_users WHERE id = '$application_owner'");
		}
		
		//derive monthly and past 6m income from annual income if MLCB version is < 4.3
		if(!get_option("enable_mlcb_43"))
		{
			
			
			
				$annual_income = $this->get_input('annual_income');
				$monthly_income = round($annual_income/12, 2);
				$past_6m_income = round($annual_income/2, 2);
				
				$borrower_id = P('borrower_id');
				/* if there is no borrower_id then fetch from DB based on UID */
				if(!$borrower_id) $borrower_id = $this->db->get_first("SELECT id FROM borrowers WHERE uid = '" . P('uid') . "' LIMIT 1");
				
				$this->db->update_record('mlcb_applications', array('vt_user_id'=>$application_owner, 'monthly_income'=>$monthly_income, 'past_6m_income'=>$past_6m_income, 'borrower_id' => $borrower_id), "id=$id");
			
		}else{
			if($this->get_input('LonPro')=='I'){
				$include_bonus = P('include_bonus');
				if ($include_bonus == 1) {
					$bunos = $this->get_input('bunos');
					$monthly_bonus = round($bunos / 12, 2);
				}else{
					$monthly_bonus = 0;
				}

				$mon1_raw = $this->get_input('monthly_income');
				$mon2_raw = $this->get_input('IncMon2');
				$mon3_raw = $this->get_input('IncMon3');

				$mon1 = $mon1_raw + $monthly_bonus;
				$mon2 = $mon2_raw + $monthly_bonus;
				$mon3 = $mon3_raw + $monthly_bonus;
				
				$this->db->update_record('mlcb_applications', array('monthly_income'=>$mon1, 'IncMon2'=>$mon2, 'IncMon3'=>$mon3, 'monthly_income_raw'=>$mon1_raw, 'IncMon2_raw'=>$mon2_raw, 'IncMon3_raw'=>$mon3_raw, 'include_bonus'=> $include_bonus ), "id=$id");
			}
		}

		// When Reloan updating latest mlcb details in borrowers table
		$borrower_id = $this->db->get_first("SELECT id FROM borrowers WHERE uid = '" . P('uid') . "' LIMIT 1");
		if($borrower_id) {
			$dob = iso_date($this->get_input('BthDat'), get_option('date_input_format' , '%d-%m-%Y') );
			if($this->get_input('LonPro')=='I'){
				$gender = $this->get_input('Gen');
				$current_company = $this->get_input('CurEmp');
				$email = $this->get_input('email');
			}
			$property_ownership = $this->db->mres(P('property_ownership'));
			$pincode = $this->get_input('AddPos');
			$blk = $this->get_input('AddBlk');
			$unit = $this->get_input('AddUnt');
			$street = $this->get_input('AddStr');
			$building = $this->get_input('AddBld');
			$hand_phone = $this->get_input('ConNo');
			$home_phone = $this->get_input('home_phone');
			$work_phone = $this->get_input('business_phone');
			
			$address='';
			if(!empty($blk)){
				$address .= 'BLK '.$blk;
			}
			if(!empty($street)){
				$address .= ' '.$street;
			}
			if(!empty($unit)){
				$address .= ' '.'#'.$unit;
			}
			if(!empty($building)){
				$address .= ' '.$building;
			}
			if($this->get_input('AddCty_id')){
				$country = $this->db->get_first("SELECT country FROM countries WHERE id='".$this->get_input('AddCty_id')."'");
				$address .= ' '.$country;
			}
			if(!empty($pincode)){
				$address .= ' '.$pincode;
			}
			if(!$this->db->update_record('borrowers', array('dob'=>$dob, 'gender'=>$gender, 'company'=>$current_company, 'property_ownership'=>$property_ownership, 'pincode'=>$pincode, 'blk'=>$blk, 'unit'=> $unit, 'street'=> $street, 'address1'=> $address, 'hand_phone'=> $hand_phone, 'home_phone'=> $home_phone, 'work_phone'=> $work_phone, 'email'=> $email ), "id=$borrower_id"))
			{
				flash_message("error", "Failed to update in borrowers");
			}
		}
		
		$mlcb_report = $this->get_input('mlcb_report');
		$mlcb_reports_arr = array(
			'BM' => 'Get Mandatory Report',
			'MB' => 'Get Basic Report',
			'ME' => 'Get Enhanced Report',
		);
		//die('imhere');
		$mlcb_report_link = site_url("mlcb_application/get_mlcb_report/$id/$mlcb_report/1");
		if(isset($mlcb_reports_arr[$mlcb_report]))
		{
			// flash_message("success", "{$mlcb_reports_arr[$mlcb_report]} <a href='$mlcb_report_link' class='mlcb_report_download'>here</a>.");
			flash_message("success", "Application Number: $id");
			$LonCon_a1 = $this->db->get_first("SELECT LonCon FROM mlcb_applications WHERE id = '$id'");
			if($LonCon_a1=='Yes'){
				$pdf = site_url("mlcb_application/print_pdf/$id/optin");
			}else{
				$pdf = site_url("mlcb_application/print_pdf/$id/optout");
			}
			
			
			flash_message("success", "<a href='$pdf' target='_blank'>Print Application documents</a>");

			$message=$this->get_mlcb_report($id, $mlcb_report, 1, 1);//last parameter for commit;
			if($message=='error'){
				$_SESSION['mlcb_form_data']=$_POST;
				print "<style>.message_success{display:none;}</style>";
				//$this->db->commit();
				$this->db->rollback();
				$this->db->query("SET autocommit=1;");

				$ms = load_class('message');
				$ms->fetch_clean('success');
				goback();
			}else{
				$_SESSION['mlcb_form_data']='';
				$this->db->commit();
				$this->db->query("SET autocommit=1;");
				
				flash_message("success", "Application Number: $id");

				$pdf = site_url("mlcb_application/print_pdf/$id");
				$LonCon_a1 = $this->db->get_first("SELECT LonCon FROM mlcb_applications WHERE id = '$id'");
				if($LonCon_a1=='Yes'){
					$pdf = site_url("mlcb_application/print_pdf/$id/optin");
				}else{
					$pdf = site_url("mlcb_application/print_pdf/$id/optout");
				}
				
				flash_message("success", "<a href='$pdf' target='_blank'>Print Application documents</a>");
			
			}
			/*
			if(P('submit_save_back') == "Save+Back")
				{
					redirect("index.php/mlcb_application");
				}
			*/
		}
	}

	function print_pdf($id, $inout='optin')
	{
		
		#application form
		// $a = $this->load->controller("application");
		// $application_html = $a->pdf_content($application_id);

		$this->load->helper("letter_head");
		$letter_head = letter_head();

		$sql = 
		"SELECT ma.*, idt.name as identification_type, c.name as country, lt.name as loan_type, lp.name as loan_purpose  
		FROM mlcb_applications ma 
		LEFT JOIN identification_types idt ON ma.identification_type_id = idt.id 
		LEFT JOIN countries c ON ma.country_id = c.id 
		LEFT JOIN loan_purposes lp ON ma.loan_purpose_id = lp.id 
		LEFT JOIN loan_types lt ON ma.loan_type_id = lt.id 
		WHERE ma.id = '$id'";
		$result = $this->db->query($sql);
		$r = mysqli_fetch_assoc($result);

		$r['created_on'] = showdate($r['created_on'], get_option('date_display_format' , '%d-%b-%Y'));
		

		$list = nl2br(get_option('waiver_form_content'));
		$lender_name = get_option('lender_name');
		$data_protection_officer = get_option('data_protection_officer') ? get_option('data_protection_officer')."(Data Protection Officer)":"our Data Protection Officer";
		$service_phone = get_option('service_phone');

		//$pages[] = $html;
		$data = array(
			'borrower' => $r['name'], 
			'date' => $r['created_on'],
			'borrower_uid' => $r['uid'], 
			'LonCon' => $r['LonCon'], 
			'Obl' => $r['Obl'], 

			'a2' => $r['a2_name'], 
			'borrower2' => $r['a2_name'],
			'a2_uid' => $r['a2_uid'], 
			'a2_LonCon' => $r['a2_LonCon'], 
			'a2_Obl' => $r['a2_Obl'], 

			'a3' => $r['a3_name'], 
			'borrower3' => $r['a3_name'],
			'a3_uid' => $r['a3_uid'], 
			'a3_LonCon' => $r['a3_LonCon'], 
			'a3_Obl' => $r['a3_Obl'], 
			
			'a4' => $r['a4_name'], 
			'borrower4' => $r['a4_name'],
			'a4_uid' => $r['a4_uid'], 
			'a4_LonCon' => $r['a4_LonCon'], 
			'a4_Obl' => $r['a4_Obl'], 
			
			'a5' => $r['a5_name'], 
			'borrower5' => $r['a5_name'],
			'a5_uid' => $r['a5_uid'], 
			'a5_LonCon' => $r['a5_LonCon'], 
			'a5_Obl' => $r['a5_Obl'], 
			
			'list' => $list,
			'data_protection_officer' => $data_protection_officer,
			'service_phone' => $service_phone,
			'lender_name'=> $lender_name,
		);
		$data['id']=$id;
		//print "<pre>"; print_r($r);die();
		$optinArray=array();
		$optoutArray=array();
		if(!empty($r['uid']) && $r['LonCon']=='Yes'){
			$optinArray[]=$r['uid'];
		}
		if(!empty($r['a2_uid']) && $r['a2_LonCon']=='Yes'){
			$optinArray[]=$r['a2_uid'];
		}
		if(!empty($r['a3_uid']) && $r['a3_LonCon']=='Yes'){
			$optinArray[]=$r['a3_uid'];
		}
		if(!empty($r['a4_uid']) && $r['a4_LonCon']=='Yes'){
			$optinArray[]=$r['a4_uid'];
		}
		if(!empty($r['a5_uid']) && $r['a5_LonCon']=='Yes'){
			$optinArray[]=$r['a5_uid'];
		}
		
		
		if(!empty($r['uid']) && $r['LonCon']=='No'){
			$optoutArray[]=$r['uid'];
		}
		if(!empty($r['a2_uid']) && $r['a2_LonCon']=='No'){
			$optoutArray[]=$r['a2_uid'];
		}
		if(!empty($r['a3_uid']) && $r['a3_LonCon']=='No'){
			$optoutArray[]=$r['a3_uid'];
		}
		if(!empty($r['a4_uid']) && $r['a4_LonCon']=='No'){
			$optoutArray[]=$r['a4_uid'];
		}
		if(!empty($r['a5_uid']) && $r['a5_LonCon']=='No'){
			$optoutArray[]=$r['a5_uid'];
		}
		//print "<pre>";print_r($optinArray);print_r($optoutArray);die();
		//print "<pre>";print_r($r);die();
		$this->load->helper("letter_head");
		$r['contract_letter_head'] = contract_letter_head_mlcb($account_number);
		if(get_option('enable_old_lon_application')){
		
		}else{
			$created_on=$this->db->get_first("SELECT created_on from mlcb_applications where id='{$r['id']}' ");
		if($r['uid']){
			$BthDat=$r['BthDat'];
			$r['age']=$this->db->get_first("SELECT DATE_FORMAT(FROM_DAYS(DATEDIFF('$created_on','$BthDat')), '%Y')+0 AS b_age ");
		}
		if($r['a2_uid']){
			$BthDat=$r['a2_BthDat'];
			$r['a2_age']=$this->db->get_first("SELECT DATE_FORMAT(FROM_DAYS(DATEDIFF('$created_on','$BthDat')), '%Y')+0 AS b_age ");
		}
		if($r['a3_uid']){
			$BthDat=$r['a3_BthDat'];
			$r['a3_age']=$this->db->get_first("SELECT DATE_FORMAT(FROM_DAYS(DATEDIFF('$created_on','$BthDat')), '%Y')+0 AS b_age ");
		}
		if($r['a4_uid']){
			$BthDat=$r['a4_BthDat'];
			$r['a4_age']=$this->db->get_first("SELECT DATE_FORMAT(FROM_DAYS(DATEDIFF('$created_on','$BthDat')), '%Y')+0 AS b_age ");
		}
		if($r['a5_uid']){
			$BthDat=$r['a5_BthDat'];
			$r['a5_age']=$this->db->get_first("SELECT DATE_FORMAT(FROM_DAYS(DATEDIFF('$created_on','$BthDat')), '%Y')+0 AS b_age ");
		}

		$pages[] = $this->load->view("pdf/loan_application_mlcb", $r, true);
		}

		
		//$pages[] = $this->load->view("pdf/borrowers_consent", $data, true);

		if($inout=='optin'){
			if(count($optinArray)==0){
				flash_message("info", "No borrowers Opt-in consent" );
				goback();
			}
			$pages[] = $this->load->view("pdf/borrowers_consent", $data, true);
		}
		
		
		if($inout=='optout'){
			if(count($optoutArray)==0){
				flash_message("info", "No borrowers Opt-out consent" );
				goback();
			}
			$pages[] = $this->load->view("pdf/borrowers_consent_opt_out", $data, true);
		}
		

		
		$data = array('borrower' => $r['name'], 'borrower2' => $data['borrower2'], 'borrower3' => $data['borrower3'], 'borrower4' => $data['borrower4'], 'borrower5' => $data['borrower5'], 'date' => $r['created_on']);
		
		$pages[] = $this->load->view("pdf/cautionary_letter_4jan", $data, true);








		$folder = HOMEPATH."/files/mlcb_applications/";
		$destination = $folder."{$id}.pdf";

		if(!file_exists("files/mlcb_applications"))
			mkdir("files/mlcb_applications");

		if($mode == "F")
		{
			if(!is_dir($folder)) die("$folder doesnt exist.");
			if(!is_writable($folder)) die("$folder is not writable.");
		}
		
		mpdf ($destination, $pages, true, 'portrait', "I");

		return $destination;
	}
	
	//(2016-01-18)Ryan: custom validation
	function validate_input()
	{
		
		load_helper("dpvalidation");
		if($this->get_input('identification_type_id') == "1" || $this->get_input('identification_type_id') == "2")
			$is_national = true;
		
		if($this->called_method == "edit" || $this->called_method == "add")
		{
			// $application_number = P('application_number');
			// if($this->db->get_first("SELECT id FROM mlcb_applications WHERE application_number='$application_number' LIMIT 1"))
			// {
				// $this->validation_errors['application_number'] = "Application Number is already used.";
				// $submission_error = true;
			// }
	
			//MLCB DP VLIDATION ADDED ON  13-08-2019
				
				if (get_option("block_new_foreigner_loans")) {
					if($this->get_input('LonPro')=='I'){
						if(!empty($_POST['uid'])){
							$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('identification_type_id')."'");
							if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){
								$this->validation_errors['identification_type_id'] = "A1: Foreigner loans are not allowed. Please check settings";
								$submission_error = true;
							}
						}
						if(!empty($_POST['a2_uid'])){
							$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a2_identification_type_id')."'");
							if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){
								$this->validation_errors['a2_identification_type_id'] = "A2: Foreigner loans are not allowed. Please check settings";
								$submission_error = true;
							}
						}
						if(!empty($_POST['a3_uid'])){
							$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a3_identification_type_id')."'");
							if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){
								$this->validation_errors['a3_identification_type_id'] = "A3: Foreigner loans are not allowed. Please check settings";
								$submission_error = true;
							}
						}
						if(!empty($_POST['cr_uid'])){
							$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('cr_identification_type_id')."'");
							if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){
								$this->validation_errors['cr_identification_type_id'] = "CR: Foreigner loans are not allowed. Please check settings";
								$submission_error = true;
							}
						}
					}
				}
				//Unsecured can only allowed to Singapore NRIC No or Singapore PR No
				if($this->get_input('LonPro')=='I'){
					if(isset($_POST['loan_type_id'])){
						$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('identification_type_id')."'");
						$loan_type=$this->db->get_first("SELECT name FROM loan_types WHERE id = '".$this->get_input('loan_type_id')."'");
						//if($loan_type=='Unsecured' && !in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){	
						if($loan_type=='Unsecured'){	
							if($_POST['a2_Obl']=='G' && !empty($_POST['a2_uid'])){
								$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a2_identification_type_id')."'");
								if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){
									$this->validation_errors['a2_identification_type_id'] = "A2: ID. Type must be Singapore NRIC No or Singapore PR No for unsecured loan";
									$submission_error = true;
								}
							}
							if($_POST['a3_Obl']=='G' && !empty($_POST['a3_uid'])){
								$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a3_identification_type_id')."'");
								if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){
									$this->validation_errors['a3_identification_type_id'] = "A3: ID. Type must be Singapore NRIC No or Singapore PR No for unsecured loan";
									$submission_error = true;
								}
							}
							
						}
						
						
					}
				
				}else{
					/*
					if(isset($_POST['loan_type_id'])){
						
						$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('identification_type_id')."'");
						$loan_type=$this->db->get_first("SELECT name FROM loan_types WHERE id = '".$this->get_input('loan_type_id')."'");
						//if($loan_type=='Unsecured' && !in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){	
						if($loan_type=='Unsecured'){	
							if($_POST['a2_Obl']=='G' && !empty($_POST['a2_uid'])){
								$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a2_identification_type_id')."'");
								if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){
									$this->validation_errors['a2_identification_type_id'] = "ID. Type must be Singapore NRIC No or Singapore PR No for unsecured loan";
									$submission_error = true;
								}
							}
							if($_POST['a3_Obl']=='G' && !empty($_POST['a3_uid'])){
								$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a3_identification_type_id')."'");
								if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){
									$this->validation_errors['a3_identification_type_id'] = "ID. Type must be Singapore NRIC No or Singapore PR No for unsecured loan";
									$submission_error = true;
								}
							}
							
						}
					}
					*/
				}
				//Max 15 loan per calender month to non Singapore NRIC No or Singapore PR No
				
			$monthly_foreign_loan=15;
			$yearly_foreign_loan=50;
			$max_foreign_loan_count=300;
			$max_foreign_loan_os=150000;
			$validation_applicable=0;
			//MLCB DP VLIDATION ADDED ON  13-08-2019
			$dp_borrowers=array();
			if($this->get_input('LonPro')=='I'){
				if(!empty($_POST['identification_type_id'])){
					$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".$_POST['identification_type_id']."'");
					if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){	
						$validation_applicable=1;
						$dp_borrowers[]=$_POST['uid'];
					}
				}
				if(!empty($_POST['a2_identification_type_id']) && !empty($_POST['a2_Obl'])){
					if($_POST['a2_Obl']=='J'){
						$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".$_POST['a2_identification_type_id']."'");
						if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){	
							$validation_applicable=1;
							$dp_borrowers[]=$_POST['a2_uid'];
						}
					}
				}
				if(!empty($_POST['a3_identification_type_id']) && !empty($_POST['a3_Obl'])){
					if($_POST['a3_Obl']=='J'){
						$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".$_POST['a3_identification_type_id']."'");
						if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){	
						$validation_applicable=1;
						$dp_borrowers[]=$_POST['a3_uid'];
						}
					}
				}
				
			}else{
				/*
				if(!empty($_POST['a2_identification_type_id']) && !empty($_POST['a2_Obl'])){
					if($_POST['a2_Obl']=='J'){
						$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".$_POST['a2_identification_type_id']."'");
						if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){	
						$validation_applicable=1;
						$dp_borrowers[]=$_POST['a2_uid'];
						}
					}
				}
				if(!empty($_POST['a3_identification_type_id']) && !empty($_POST['a3_Obl'])){
					if($_POST['a3_Obl']=='J'){
						$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".$_POST['a3_identification_type_id']."'");
						if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){	
						$validation_applicable=1;
						$dp_borrowers[]=$_POST['a3_uid'];
						}
					}
				}
				if(empty($_POST['a3_identification_type_id']) && empty($_POST['a2_identification_type_id'])){
					$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".$_POST['cr_identification_type_id']."'");
					if(!in_array($id_type,array('Singapore NRIC No', 'Singapore PR No'))){	
					$validation_applicable=1;
					$dp_borrowers[]=$_POST['cr_uid'];
					}
					
				}
				*/
			}	
			$loan_type=$this->db->get_first("SELECT name FROM loan_types WHERE id = '".$this->get_input('loan_type_id')."'");
			if($loan_type=='Unsecured'){	
				//$validation_applicable=0;
			}
			
			if($validation_applicable==1){		
				
				
				//total active foreign loan
				if($loan_type=='Unsecured'){
					$first_day_this_month = date('Y-m-01'); // hard-coded '01' for first day
					$last_day_this_month  = date('Y-m-t');
					$id_type=$this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('identification_type_id')."'");
					
					$monthly_foreign_loan_count=get_foreign_loan_count_between_date($first_day_this_month, $last_day_this_month, $dp_borrowers);

					if($this->get_input('IsDCL')=='0'){

						if($monthly_foreign_loan_count > $monthly_foreign_loan){
							$this->validation_errors['error1'] = "You have already reached the cap of $monthly_foreign_loan unique foreign borrowers this month";
							$submission_error = true;
						}
					}
					
					
					

					$first_day_this_month = date('Y-01-01'); // hard-coded '01' for first day
					$last_day_this_month  = date('Y-12-31');
					
					
					$monthly_foreign_loan_count=get_foreign_loan_count_between_date($first_day_this_month, $last_day_this_month, $dp_borrowers);
					if($this->get_input('IsDCL')=='0'){

						if($monthly_foreign_loan_count > $yearly_foreign_loan){
							$this->validation_errors['error2'] = "You have already reached the cap of $yearly_foreign_loan unique foreign borrowers this year";
							$submission_error = true;
						}
					}
					$all_foreign_loan_count=get_total_foreign_loan_count($dp_borrowers);
					if($this->get_input('IsDCL')=='0'){


						if($all_foreign_loan_count > $max_foreign_loan_count){
							$this->validation_errors['error2'] = "You have already reached the total cap of $max_foreign_loan_count active foreign borrowers";
							$submission_error = true;
						}
						
						
						//total loan os validation
						if(get_total_foreign_loan_os($_POST['amount']) >  $max_foreign_loan_os){
							$this->validation_errors['error4'] = "You have already reached the total cap of \$$max_foreign_loan_os outstanding principal for foreigner loans";
							$submission_error = true;
						
						}
					}
				}
				
			}else{
			
			}
			
			if(!isset($_POST['valid_license'])){
				$this->validation_errors['valid_license'] = "Please select Pre-Loan declaration";
				$submission_error = true;
			}
			

			if($this->get_input('uid') && strlen($this->get_input('uid')) != 9 && $is_national)
			{
				$this->validation_errors['uid'] = "BORROWER: Only 9 alphanumeric characters allowed for NRIC of Singapore Citizen/Singaporean PR borrowers.";
				$submission_error = true;
			}
			
			// Only allow Singapore Citizen in Nationality be submitted if Singapore NRIC is chosen
			if($this->get_input('identification_type_id') == "1" && $this->get_input('country_id') != '1')
			{
				$this->validation_errors['citizen'] = "Customer with ID type Singapore NRIC has to be a Singapore citizen in nationality.";
				$submission_error = true;
			}
			
			/* If Singapore PR No. is chosen, Nationality cannot be singapore citizen */
			if($this->get_input('identification_type_id') == "2" && $this->get_input('country_id') == '1')
			{
				$this->validation_errors['citizen'] = "For nationality, please choose the country of origin if the borrower is a Singapore PR.";
				$submission_error = true;
			}

			if (get_option("enable_mlcb_43")) {
					
				
				if($this->get_input('LonPro')=='I'){
					if($this->get_input('BthDat')){
						$dob=iso_date(P('BthDat'), get_option('date_input_format' , '%d-%m-%Y') );	
						$diff=day_diff($dob, date('Y-m-d'));
						if($diff->y < 18){
								$this->validation_errors['BthDat'] = "A1: Date of Birth must be >=18.";
								$submission_error = true;
							
						}
					}
				}else{
					if($this->get_input('BthDat')){
						$dob=iso_date(P('BthDat'), get_option('date_input_format' , '%d-%m-%Y') );	
						$diff=day_diff($dob, date('Y-m-d'));

						if($diff->y < 2){
								//$this->validation_errors['BthDat'] = "Date of Incorporation must be >=2.";
								//$submission_error = true;

						}
					}
				
				}
				
				
				$monthly_bonus = 0;
				if (P('include_bonus') == 1) {
					$bonus = $this->get_input('bunos');
					$monthly_bonus = round($bonus / 12, 2);
				}
				if($this->get_input('LonPro')=='I'){
					if($this->get_input('monthly_income')==''){
						$this->validation_errors['monthly_income'] = "Month 1 income required for Applicant 1";
						$submission_error = true;
					}
					if($this->get_input('IncMon2')==''){
						$this->validation_errors['IncMon2'] = "Month 2 income required for Applicant 1";
						$submission_error = true;
					}
					if($this->get_input('IncMon3')==''){
						$this->validation_errors['IncMon3'] = "Month 3 income required for Applicant 1";
						$submission_error = true;
					}
					
					$mon1 = $this->get_input('monthly_income') + $monthly_bonus;
					$mon2 = $this->get_input('IncMon2') + $monthly_bonus;
					$mon3 = $this->get_input('IncMon3') + $monthly_bonus;
					$monAvg = $this->get_input('IncMonAvg');

					$E_monAvg = round(($mon1+$mon2+$mon3)/3, 2);

					if ($E_monAvg != $monAvg) 
					{
						$this->validation_errors['IncMonAvg'] = "Average Monthly Income should be the average of the three monthly income";
						$submission_error = true;
					}
				}else{
					$mon1=$mon2=$mon3=$monAvg=$E_monAvg=0;
				}
				if($this->get_input('a2_Obl') == "J" && $this->get_input('a3_Obl') == "J")
				{
					$this->validation_errors['a3_Obl'] = "Only one Joint Customer allowed. Others should be Guarantors";
					$submission_error = true;
				}

				if($this->get_input('a2_uid') AND !$this->get_input('a2_Obl'))
				{
					//$this->validation_errors['a2_Obl'] = "Customer type required for Applicant 2";
					//$submission_error = true;
				}
				if($this->get_input('a3_uid') AND !$this->get_input('a3_Obl'))
				{
					$this->validation_errors['a3_Obl'] = "Customer type required for Applicant 3";
					$submission_error = true;
				}

					if($this->get_input('AddCty_id')==1 && $this->get_input('ConCtyCode') !='65'){
						$this->validation_errors['ConCtyCode'] = "A1: Country code must be 65 for Singapore address.";
						$submission_error = true;
					}
					if($this->get_input('AddCty_id')==1 && strlen($this->get_input('ConNo'))!=8){
						$this->validation_errors['ConNo'] = "A1: Contact number must of 8 digit number.";
						$submission_error = true;
					}
					if($this->get_input('AddCty_id')==1){
						if (strlen($this->get_input('AddPos')) !=6)
						{
							$this->validation_errors['AddPos'] = "A1: Postal must in 6 digit number for Singapore address.";
							$submission_error = true;
						}					
					}
				
				## MLCB 4.8 VALIDATION START ##
				if($this->get_input('LonPro')=='I'){
					if($this->get_input('uid'))
					{
						if(!$this->get_input('email')){
							//$this->validation_errors['email'] = "Email required for Applicant 1";
							//$submission_error = true;
						}
					}
				}
				if($this->get_input('LonPro')!='I'){
					if($this->get_input('cr_uid'))
					{
						if(!$this->get_input('cr_email')){
							//$this->validation_errors['cr_email'] = "Email required for Company Representative";
							//$submission_error = true;
						}
					}
				}
				if($this->get_input('a2_uid'))
				{
					if(!$this->get_input('a2_email')){
						//$this->validation_errors['a2_email'] = "Email required for Applicant 2";
						//$submission_error = true;
					}
				}
				if($this->get_input('a3_uid'))
				{
					if(!$this->get_input('a3_email')){
						///$this->validation_errors['a3_email'] = "Email required for Applicant 3";
						//$submission_error = true;
					}
				}
				if($this->get_input('a4_uid'))
				{
					if(!$this->get_input('a4_email')){
						//$this->validation_errors['a4_email'] = "Email required for Applicant 4";
						//$submission_error = true;
					}
				}
				if($this->get_input('a5_uid'))
				{
					if(!$this->get_input('a5_email')){
						//$this->validation_errors['a5_email'] = "Email required for Applicant 5";
						//$submission_error = true;
					}
				}

				if($this->get_input('uid'))
				{
					if(!$this->get_input('LonCon')){
						$this->validation_errors['LonCon'] = "Customer Consent required for Applicant 1";
						$submission_error = true;
					}
					if($this->get_input('AddCty_id')==1){
						if(!$this->get_input('AddBlk')){
							$this->validation_errors['AddBlk'] = "Block required for Applicant 1";
							$submission_error = true;
						}
						if(!$this->get_input('AddStr')){
							$this->validation_errors['AddStr'] = "Street required for Applicant 1";
							$submission_error = true;
						}
						if($this->get_input('ProTyp')=='NL'){
							if(!$this->get_input('AddUnt')){
								//$this->validation_errors['AddUnt'] = "Unit No required for Applicant 1";
								//$submission_error = true;
							}
							if (!preg_match('/^[0-9][0-9]-[0-9][0-9]?/i',$this->get_input('AddUnt')))
							{
								//$this->validation_errors['AddUnt'] = "A1: Unit must in 11-123 format for Singapore address.";
								//$submission_error = true;
							}					
						}
						if(!$this->get_input('AddBld')){
							//$this->validation_errors['AddBld'] = "Building required for Applicant 1";
							//$submission_error = true;
						}
					
					}else{
						if(!$this->get_input('AddFul')){
							$this->validation_errors['AddFul'] = "Address is required for Applicant 1";
							$submission_error = true;
						}
					
					}
				}
				if($this->get_input('a2_uid'))
				{
						
		
					if(!$this->get_input('a2_identification_type_id')){
						$this->validation_errors['a2_identification_type_id'] = "ID Type required for Applicant 2";
						$submission_error = true;
					}
					if(!$this->get_input('a2_name')){
						$this->validation_errors['a2_name'] = "Name of individual required for Applicant 2";
						$submission_error = true;
					}
					if(!$this->get_input('a2_country_id')){
						$this->validation_errors['a2_country_id'] = "Nationality of individual required for Applicant 2";
						$submission_error = true;
					}
					if(!$this->get_input('a2_property_ownership')){
						$this->validation_errors['a2_property_ownership'] = "Property Ownership required for Applicant 2";
						$submission_error = true;
					}
					if($this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a2_identification_type_id')."'")!='Unique Entity No'){
						if($this->get_input('a2_monthly_income')==''){
							$this->validation_errors['a2_monthly_income'] = "Month 1 income required for Applicant 2";
							$submission_error = true;
						}
						if($this->get_input('a2_IncMon2')==''){
							$this->validation_errors['a2_IncMon2'] = "Month 2 income required for Applicant 2";
							$submission_error = true;
						}
						if($this->get_input('a2_IncMon3')==''){
							$this->validation_errors['a2_IncMon3'] = "Month 3 income required for Applicant 2";
							$submission_error = true;
						}
					}
					if(!$this->get_input('a2_Obl')){
						$this->validation_errors['a2_Obl'] = "Customer Type required for Applicant 2";
						$submission_error = true;
					}
					if(!$this->get_input('a2_EmpSta')){
						$this->validation_errors['a2_EmpSta'] = "Employment Status required for Applicant 2";
						$submission_error = true;
					}
					if($this->get_input('a2_EmpSta')=='EMP'){
						if(!$this->get_input('a2_DocTyp1')){
							$this->validation_errors['a2_DocTyp1'] = "ncome Document Type 1 required for Applicant 2";
							$submission_error = true;
						}
					}
					
					
					if(!$this->get_input('a2_LonCon') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a2_identification_type_id')."'")!='Unique Entity No'){
						$this->validation_errors['a2_LonCon'] = "Customer Consent required for Applicant 2";
						$submission_error = true;
					}
					/*if(!$this->get_input('a2_BthDat')){
						$this->validation_errors['a2_BthDat'] = "Date of Birth / Date of Incorporation required for Applicant 2";
						$submission_error = true;
					}*/
					if($this->get_input('a2_BthDat') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a2_identification_type_id')."'")!='Unique Entity No'){
						$dob=iso_date(P('a2_BthDat'), get_option('date_input_format' , '%d-%m-%Y') );	
						$diff=day_diff($dob, date('Y-m-d'));
						if($diff->y < 18){
								$this->validation_errors['a2_BthDat'] = "A2: Date of Birth must be >=18.";
								$submission_error = true;
							
						}
					}
					if(!$this->get_input('a2_Gen') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a2_identification_type_id')."'")!='Unique Entity No'){
						$this->validation_errors['a2_Gen'] = "Gender is required for Applicant 2";
						$submission_error = true;
					}
					if(!$this->get_input('a2_ethnic_group_id')){
						$this->validation_errors['a2_ethnic_group_id'] = "Ethnic Group required for Applicant 2";
						$submission_error = true;
					}
					if(!$this->get_input('a2_CurEmp')){
						//$this->validation_errors['a2_CurEmp'] = "Current Employer required for Applicant 2";
						//$submission_error = true;
					}
					if(!$this->get_input('a2_specialisations_id') &&  $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a2_identification_type_id')."'")!='Unique Entity No'){
						$this->validation_errors['a2_specialisations_id'] = "Specialization required for Applicant 2";
						$submission_error = true;
					}
					if(!$this->get_input('a2_positions_id') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a2_identification_type_id')."'")!='Unique Entity No'){
						$this->validation_errors['a2_positions_id'] = "Position required for Applicant 2";
						$submission_error = true;
					}
					if(!$this->get_input('a2_ProTyp')){
						$this->validation_errors['a2_ProTyp'] = "Type of Residential Property required for Applicant 2";
						$submission_error = true;
					}
					if($this->get_input('a2_AddCty_id')==1){
						if(!$this->get_input('a2_AddBlk')){
							$this->validation_errors['a2_AddBlk'] = "Block required for Applicant 2";
							$submission_error = true;
						}
						if(!$this->get_input('a2_AddStr')){
							$this->validation_errors['a2_AddStr'] = "Street required for Applicant 2";
							$submission_error = true;
						}
						if($this->get_input('a2_ProTyp')=='NL'){
							if(!$this->get_input('a2_AddUnt')){
								//$this->validation_errors['a2_AddUnt'] = "Unit No required for Applicant 2";
								//$submission_error = true;
							}
						if (!preg_match('/^[0-9][0-9]-[0-9][0-9]?/i',$this->get_input('a2_AddUnt')))
						{
							//$this->validation_errors['a2_AddUnt'] = "Unit must in 11-123 format for Singapore address for Applicant 2.";
							//$submission_error = true;
						}					
						}
						if(!$this->get_input('a2_AddBld')){
							//$this->validation_errors['a2_AddBld'] = "Building required for Applicant 2";
							//$submission_error = true;
						}
					
					}else{
						if(!$this->get_input('a2_AddFul')){
							$this->validation_errors['a2_AddFul'] = "Address is required for Applicant 2";
							$submission_error = true;
						}
					
					}
					if(!$this->get_input('a2_AddPos')){
						$this->validation_errors['a2_AddPos'] = "Postal Code required for Applicant 2";
						$submission_error = true;
					}
					if(!$this->get_input('a2_AddCty_id')){
						$this->validation_errors['a2_AddCty_id'] = "Postal Code required for Applicant 2";
						$submission_error = true;
					}
					if(!$this->get_input('a2_ConCtyCode')){
						$this->validation_errors['a2_ConCtyCode'] = "Phone Country code required for Applicant 2";
						$submission_error = true;
					}
					if(!$this->get_input('a2_ConNo')){
						$this->validation_errors['a2_ConNo'] = "Contact Number required for Applicant 2";
						$submission_error = true;
					}
					if($this->get_input('a2_AddCty_id')==1 && $this->get_input('a2_ConCtyCode') !='65'){
						$this->validation_errors['a2_ConCtyCode'] = "Country code must be 65 for Singapore address for Applicant 2.";
						$submission_error = true;
					}
					if($this->get_input('a2_AddCty_id')==1 && strlen($this->get_input('a2_ConNo'))!=8){
						$this->validation_errors['a2_ConNo'] = "Contact number must of 8 digit number for Applicant 2.";
						$submission_error = true;
					}
					if($this->get_input('a2_AddCty_id')==1){
						if (strlen($this->get_input('a2_AddPos')) !=6)
						{
							$this->validation_errors['a2_AddPos'] = "Postal must in 6 digit number for Singapore address for Applicant 2.";
							$submission_error = true;
						}					
					}
				}
				if($this->get_input('a3_uid'))
				{
					if(!$this->get_input('a3_identification_type_id')){
						$this->validation_errors['a3_identification_type_id'] = "ID Type required for Applicant 3";
						$submission_error = true;
					}
					if(!$this->get_input('a3_name')){
						$this->validation_errors['a3_name'] = "Name of individual required for Applicant 3";
						$submission_error = true;
					}
					if(!$this->get_input('a3_country_id')){
						$this->validation_errors['a3_country_id'] = "Nationality of individual required for Applicant 3";
						$submission_error = true;
					}
					if(!$this->get_input('a3_property_ownership')){
						$this->validation_errors['a3_property_ownership'] = "Property Ownership required for Applicant 3";
						$submission_error = true;
					}
					if($this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a3_identification_type_id')."'")!='Unique Entity No'){
						if($this->get_input('a3_monthly_income')==''){
							$this->validation_errors['a3_monthly_income'] = "Month 1 income required for Applicant 3";
							$submission_error = true;
						}
						if($this->get_input('a3_IncMon2')==''){
							$this->validation_errors['a3_IncMon2'] = "Month 2 income required for Applicant 3";
							$submission_error = true;
						}
						if($this->get_input('a3_IncMon3')==''){
							$this->validation_errors['a3_IncMon3'] = "Month 3 income required for Applicant 3";
							$submission_error = true;
						}
					}
					if(!$this->get_input('a3_Obl')){
						$this->validation_errors['a3_Obl'] = "Customer Type required for Applicant 3";
						$submission_error = true;
					}
					if(!$this->get_input('a3_EmpSta') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a3_identification_type_id')."'")!='Unique Entity No'){
						$this->validation_errors['a3_EmpSta'] = "Employment Status required for Applicant 3";
						$submission_error = true;
					}
					if($this->get_input('a3_EmpSta')=='EMP'){
						if(!$this->get_input('a3_DocTyp1')){
							$this->validation_errors['a3_DocTyp1'] = "income Document Type 1 required for Applicant 3";
							$submission_error = true;
						}
					}
					
					if(!$this->get_input('a3_LonCon')){
						$this->validation_errors['a3_LonCon'] = "Customer Consent required for Applicant 3";
						$submission_error = true;
					}
					/*if(!$this->get_input('a3_BthDat')){
						$this->validation_errors['a3_BthDat'] = "Date of Birth / Date of Incorporation required for Applicant 3";
						$submission_error = true;
					}*/
					if($this->get_input('a3_BthDat') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a3_identification_type_id')."'")!='Unique Entity No'){
						$dob=iso_date(P('a3_BthDat'), get_option('date_input_format' , '%d-%m-%Y') );	
						$diff=day_diff($dob, date('Y-m-d'));
						if($diff->y < 18){
								$this->validation_errors['a3_BthDat'] = "A3: Date of Birth must be >=18.";
								$submission_error = true;
							
						}
					}
					
					if(!$this->get_input('a3_Gen') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a3_identification_type_id')."'")!='Unique Entity No'){
						$this->validation_errors['a3_Gen'] = "Gender is required for Applicant 3";
						$submission_error = true;
					}
					if(!$this->get_input('a3_ethnic_group_id')){
						$this->validation_errors['a3_ethnic_group_id'] = "Ethnic Group required for Applicant 3";
						$submission_error = true;
					}
					if(!$this->get_input('a3_CurEmp')){
						//$this->validation_errors['a3_CurEmp'] = "Current Employer required for Applicant 3";
						//$submission_error = true;
					}
					if(!$this->get_input('a3_specialisations_id') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a3_identification_type_id')."'")!='Unique Entity No'){
						$this->validation_errors['a3_specialisations_id'] = "Specialization required for Applicant 3";
						$submission_error = true;
					}
					if(!$this->get_input('a3_positions_id') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a3_identification_type_id')."'")!='Unique Entity No'){
						$this->validation_errors['a3_positions_id'] = "Position required for Applicant 3";
						$submission_error = true;
					}
					if(!$this->get_input('a3_ProTyp')){
						$this->validation_errors['a3_ProTyp'] = "Type of Residential Property required for Applicant 3";
						$submission_error = true;
					}
					if($this->get_input('a3_AddCty_id')==1){
						if(!$this->get_input('a3_AddBlk')){
							$this->validation_errors['a3_AddBlk'] = "Block required for Applicant 3";
							$submission_error = true;
						}
						if(!$this->get_input('a3_AddStr')){
							$this->validation_errors['a3_AddStr'] = "Street required for Applicant 3";
							$submission_error = true;
						}
						if($this->get_input('a3_ProTyp')=='NL'){
							if(!$this->get_input('a3_AddUnt')){
								//$this->validation_errors['a3_AddUnt'] = "Unit No required for Applicant 3";
								//$submission_error = true;
							}
							if (!preg_match('/^[0-9][0-9]-[0-9][0-9]?/i',$this->get_input('a3_AddUnt')))
							{
								//$this->validation_errors['a3_AddUnt'] = "Unit must in 11-123 format for Singapore address for Applicant 3.";
								//$submission_error = true;
							}					
						}
						if(!$this->get_input('a3_AddBld')){
							//$this->validation_errors['a3_AddBld'] = "Building required for Applicant 3";
							//$submission_error = true;
						}
					
					}else{
						if(!$this->get_input('a3_AddFul')){
							$this->validation_errors['AddFul'] = "Address is required for Applicant 3";
							$submission_error = true;
						}
					
					}
					if(!$this->get_input('a3_AddPos')){
						$this->validation_errors['a3_AddPos'] = "Postal Code required for Applicant 3";
						$submission_error = true;
					}
					if(!$this->get_input('a3_AddCty_id')){
						$this->validation_errors['a3_AddCty_id'] = "Country required for Applicant 3";
						$submission_error = true;
					}
					if(!$this->get_input('a3_ConCtyCode')){
						$this->validation_errors['a3_ConCtyCode'] = "Phone Country Code required for Applicant 3";
						$submission_error = true;
					}
					if(!$this->get_input('a3_ConNo')){
						$this->validation_errors['a3_ConNo'] = "Contact Number required for Applicant 3";
						$submission_error = true;
					}
					if($this->get_input('a3_AddCty_id')==1 && $this->get_input('a3_ConCtyCode') !='65'){
						$this->validation_errors['a3_ConCtyCode'] = "Country code must be 65 for Singapore address for Applicant 3.";
						$submission_error = true;
					}
					if($this->get_input('a3_AddCty_id')==1 && strlen($this->get_input('a3_ConNo'))!=8){
						$this->validation_errors['a3_ConNo'] = "Contact number must of 8 digit number for Applicant 3.";
						$submission_error = true;
					}

					if($this->get_input('a3_AddCty_id')==1){
						if (strlen($this->get_input('a3_AddPos')) !=6)
						{
							$this->validation_errors['a3_AddPos'] = "Postal must in 6 digit number for Singapore address for Applicant 3.";
							$submission_error = true;
						}					
					}
				}
				
				if($this->get_input('a4_uid'))
				{
					if(!$this->get_input('a4_identification_type_id')){
						$this->validation_errors['a4_identification_type_id'] = "ID Type required for Applicant 4";
						$submission_error = true;
					}
					if(!$this->get_input('a4_name')){
						$this->validation_errors['a4_name'] = "Name of individual required for Applicant 4";
						$submission_error = true;
					}
					if(!$this->get_input('a4_country_id')){
						$this->validation_errors['a4_country_id'] = "Nationality of individual required for Applicant 4";
						$submission_error = true;
					}
					if(!$this->get_input('a4_property_ownership')){
						$this->validation_errors['a4_property_ownership'] = "Property Ownership required for Applicant 4";
						$submission_error = true;
					}
					if($this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a4_identification_type_id')."'")!='Unique Entity No'){
						if($this->get_input('a4_monthly_income')==''){
							$this->validation_errors['a4_monthly_income'] = "Month 1 income required for Applicant 4";
							$submission_error = true;
						}
						if($this->get_input('a4_IncMon2')==''){
							$this->validation_errors['a4_IncMon2'] = "Month 2 income required for Applicant 4";
							$submission_error = true;
						}
						if($this->get_input('a4_IncMon3')==''){
							$this->validation_errors['a4_IncMon3'] = "Month 3 income required for Applicant 4";
							$submission_error = true;
						}
					}
					if(!$this->get_input('a4_Obl')){
						$this->validation_errors['a4_Obl'] = "Customer Type required for Applicant 4";
						$submission_error = true;
					}
					if(!$this->get_input('a4_EmpSta') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a4_identification_type_id')."'")!='Unique Entity No'){
						$this->validation_errors['a4_EmpSta'] = "Employment Status required for Applicant 4";
						$submission_error = true;
					}
					if($this->get_input('a4_EmpSta')=='EMP'){
						if(!$this->get_input('a4_DocTyp1')){
							$this->validation_errors['a4_DocTyp1'] = "income Document Type 1 required for Applicant 4";
							$submission_error = true;
						}
					}
					
					if(!$this->get_input('a4_LonCon')){
						$this->validation_errors['a4_LonCon'] = "Customer Consent required for Applicant 4";
						$submission_error = true;
					}
					/*if(!$this->get_input('a4_BthDat')){
						$this->validation_errors['a4_BthDat'] = "Date of Birth / Date of Incorporation required for Applicant 4";
						$submission_error = true;
					}*/
					if($this->get_input('a4_BthDat') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a4_identification_type_id')."'")!='Unique Entity No'){
						$dob=iso_date(P('a4_BthDat'), get_option('date_input_format' , '%d-%m-%Y') );	
						$diff=day_diff($dob, date('Y-m-d'));
						if($diff->y < 18){
								$this->validation_errors['a4_BthDat'] = "A3: Date of Birth must be >=18.";
								$submission_error = true;
							
						}
					}
					
					if(!$this->get_input('a4_Gen') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a4_identification_type_id')."'")!='Unique Entity No'){
						$this->validation_errors['a4_Gen'] = "Gender is required for Applicant 4";
						$submission_error = true;
					}
					if(!$this->get_input('a4_ethnic_group_id')){
						$this->validation_errors['a4_ethnic_group_id'] = "Ethnic Group required for Applicant 4";
						$submission_error = true;
					}
					if(!$this->get_input('a4_CurEmp')){
						//$this->validation_errors['a4_CurEmp'] = "Current Employer required for Applicant 4";
						//$submission_error = true;
					}
					if(!$this->get_input('a4_specialisations_id') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a4_identification_type_id')."'")!='Unique Entity No'){
						$this->validation_errors['a4_specialisations_id'] = "Specialization required for Applicant 4";
						$submission_error = true;
					}
					if(!$this->get_input('a4_positions_id') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a4_identification_type_id')."'")!='Unique Entity No'){
						$this->validation_errors['a4_positions_id'] = "Position required for Applicant 4";
						$submission_error = true;
					}
					if(!$this->get_input('a4_ProTyp')){
						$this->validation_errors['a4_ProTyp'] = "Type of Residential Property required for Applicant 4";
						$submission_error = true;
					}
					if($this->get_input('a4_AddCty_id')==1){
						if(!$this->get_input('a4_AddBlk')){
							$this->validation_errors['a4_AddBlk'] = "Block required for Applicant 4";
							$submission_error = true;
						}
						if(!$this->get_input('a4_AddStr')){
							$this->validation_errors['a4_AddStr'] = "Street required for Applicant 4";
							$submission_error = true;
						}
						if($this->get_input('a4_ProTyp')=='NL'){
							if(!$this->get_input('a4_AddUnt')){
								//$this->validation_errors['a4_AddUnt'] = "Unit No required for Applicant 4";
								//$submission_error = true;
							}
							if (!preg_match('/^[0-9][0-9]-[0-9][0-9]?/i',$this->get_input('a4_AddUnt')))
							{
								//$this->validation_errors['a4_AddUnt'] = "Unit must in 11-123 format for Singapore address for Applicant 4.";
								//$submission_error = true;
							}					
						}
						if(!$this->get_input('a4_AddBld')){
							//$this->validation_errors['a4_AddBld'] = "Building required for Applicant 4";
							//$submission_error = true;
						}
					
					}else{
						if(!$this->get_input('a4_AddFul')){
							$this->validation_errors['AddFul'] = "Address is required for Applicant 4";
							$submission_error = true;
						}
					
					}
					if(!$this->get_input('a4_AddPos')){
						$this->validation_errors['a4_AddPos'] = "Postal Code required for Applicant 4";
						$submission_error = true;
					}
					if(!$this->get_input('a4_AddCty_id')){
						$this->validation_errors['a4_AddCty_id'] = "Country required for Applicant 4";
						$submission_error = true;
					}
					if(!$this->get_input('a4_ConCtyCode')){
						$this->validation_errors['a4_ConCtyCode'] = "Phone Country Code required for Applicant 4";
						$submission_error = true;
					}
					if(!$this->get_input('a4_ConNo')){
						$this->validation_errors['a4_ConNo'] = "Contact Number required for Applicant 4";
						$submission_error = true;
					}
					if($this->get_input('a4_AddCty_id')==1 && $this->get_input('a4_ConCtyCode') !='65'){
						$this->validation_errors['a4_ConCtyCode'] = "Country code must be 65 for Singapore address for Applicant 4.";
						$submission_error = true;
					}
					if($this->get_input('a4_AddCty_id')==1 && strlen($this->get_input('a4_ConNo'))!=8){
						$this->validation_errors['a4_ConNo'] = "Contact number must of 8 digit number for Applicant 4.";
						$submission_error = true;
					}

					if($this->get_input('a4_AddCty_id')==1){
						if (strlen($this->get_input('a4_AddPos')) !=6)
						{
							$this->validation_errors['a4_AddPos'] = "Postal must in 6 digit number for Singapore address for Applicant 4.";
							$submission_error = true;
						}					
					}
				}

				if($this->get_input('a5_uid'))
				{
					if(!$this->get_input('a5_identification_type_id')){
						$this->validation_errors['a5_identification_type_id'] = "ID Type required for Applicant 5";
						$submission_error = true;
					}
					if(!$this->get_input('a5_name')){
						$this->validation_errors['a5_name'] = "Name of individual required for Applicant 5";
						$submission_error = true;
					}
					if(!$this->get_input('a5_country_id')){
						$this->validation_errors['a5_country_id'] = "Nationality of individual required for Applicant 5";
						$submission_error = true;
					}
					if(!$this->get_input('a5_property_ownership')){
						$this->validation_errors['a5_property_ownership'] = "Property Ownership required for Applicant 5";
						$submission_error = true;
					}
					if($this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a5_identification_type_id')."'")!='Unique Entity No'){
						if($this->get_input('a5_monthly_income')==''){
							$this->validation_errors['a5_monthly_income'] = "Month 1 income required for Applicant 5";
							$submission_error = true;
						}
						if($this->get_input('a5_IncMon2')==''){
							$this->validation_errors['a5_IncMon2'] = "Month 2 income required for Applicant 5";
							$submission_error = true;
						}
						if($this->get_input('a5_IncMon3')==''){
							$this->validation_errors['a5_IncMon3'] = "Month 3 income required for Applicant 5";
							$submission_error = true;
						}
					}
					if(!$this->get_input('a5_Obl')){
						$this->validation_errors['a5_Obl'] = "Customer Type required for Applicant 5";
						$submission_error = true;
					}
					if(!$this->get_input('a5_EmpSta') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a5_identification_type_id')."'")!='Unique Entity No'){
						$this->validation_errors['a5_EmpSta'] = "Employment Status required for Applicant 5";
						$submission_error = true;
					}
					if($this->get_input('a5_EmpSta')=='EMP'){
						if(!$this->get_input('a5_DocTyp1')){
							$this->validation_errors['a5_DocTyp1'] = "income Document Type 1 required for Applicant 5";
							$submission_error = true;
						}
					}
					
					if(!$this->get_input('a5_LonCon')){
						$this->validation_errors['a5_LonCon'] = "Customer Consent required for Applicant 5";
						$submission_error = true;
					}
					/*if(!$this->get_input('a5_BthDat')){
						$this->validation_errors['a5_BthDat'] = "Date of Birth / Date of Incorporation required for Applicant 5";
						$submission_error = true;
					}*/
					if($this->get_input('a5_BthDat') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a5_identification_type_id')."'")!='Unique Entity No'){
						$dob=iso_date(P('a5_BthDat'), get_option('date_input_format' , '%d-%m-%Y') );	
						$diff=day_diff($dob, date('Y-m-d'));
						if($diff->y < 18){
								$this->validation_errors['a5_BthDat'] = "A3: Date of Birth must be >=18.";
								$submission_error = true;
							
						}
					}
					
					if(!$this->get_input('a5_Gen') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a5_identification_type_id')."'")!='Unique Entity No'){
						$this->validation_errors['a5_Gen'] = "Gender is required for Applicant 5";
						$submission_error = true;
					}
					if(!$this->get_input('a5_ethnic_group_id')){
						$this->validation_errors['a5_ethnic_group_id'] = "Ethnic Group required for Applicant 5";
						$submission_error = true;
					}
					if(!$this->get_input('a5_CurEmp')){
						//$this->validation_errors['a5_CurEmp'] = "Current Employer required for Applicant 5";
						//$submission_error = true;
					}
					if(!$this->get_input('a5_specialisations_id') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a5_identification_type_id')."'")!='Unique Entity No'){
						$this->validation_errors['a5_specialisations_id'] = "Specialization required for Applicant 5";
						$submission_error = true;
					}
					if(!$this->get_input('a5_positions_id') && $this->db->get_first("SELECT name FROM identification_types WHERE id = '".$this->get_input('a5_identification_type_id')."'")!='Unique Entity No'){
						$this->validation_errors['a5_positions_id'] = "Position required for Applicant 5";
						$submission_error = true;
					}
					if(!$this->get_input('a5_ProTyp')){
						$this->validation_errors['a5_ProTyp'] = "Type of Residential Property required for Applicant 5";
						$submission_error = true;
					}
					if($this->get_input('a5_AddCty_id')==1){
						if(!$this->get_input('a5_AddBlk')){
							$this->validation_errors['a5_AddBlk'] = "Block required for Applicant 5";
							$submission_error = true;
						}
						if(!$this->get_input('a5_AddStr')){
							$this->validation_errors['a5_AddStr'] = "Street required for Applicant 5";
							$submission_error = true;
						}
						if($this->get_input('a5_ProTyp')=='NL'){
							if(!$this->get_input('a5_AddUnt')){
								//$this->validation_errors['a5_AddUnt'] = "Unit No required for Applicant 5";
								//$submission_error = true;
							}
							if (!preg_match('/^[0-9][0-9]-[0-9][0-9]?/i',$this->get_input('a5_AddUnt')))
							{
								//$this->validation_errors['a5_AddUnt'] = "Unit must in 11-123 format for Singapore address for Applicant 5.";
								//$submission_error = true;
							}					
						}
						if(!$this->get_input('a5_AddBld')){
							//$this->validation_errors['a5_AddBld'] = "Building required for Applicant 5";
							//$submission_error = true;
						}
					
					}else{
						if(!$this->get_input('a5_AddFul')){
							$this->validation_errors['AddFul'] = "Address is required for Applicant 5";
							$submission_error = true;
						}
					
					}
					if(!$this->get_input('a5_AddPos')){
						$this->validation_errors['a5_AddPos'] = "Postal Code required for Applicant 5";
						$submission_error = true;
					}
					if(!$this->get_input('a5_AddCty_id')){
						$this->validation_errors['a5_AddCty_id'] = "Country required for Applicant 5";
						$submission_error = true;
					}
					if(!$this->get_input('a5_ConCtyCode')){
						$this->validation_errors['a5_ConCtyCode'] = "Phone Country Code required for Applicant 5";
						$submission_error = true;
					}
					if(!$this->get_input('a5_ConNo')){
						$this->validation_errors['a5_ConNo'] = "Contact Number required for Applicant 5";
						$submission_error = true;
					}
					if($this->get_input('a5_AddCty_id')==1 && $this->get_input('a5_ConCtyCode') !='65'){
						$this->validation_errors['a5_ConCtyCode'] = "Country code must be 65 for Singapore address for Applicant 5.";
						$submission_error = true;
					}
					if($this->get_input('a5_AddCty_id')==1 && strlen($this->get_input('a5_ConNo'))!=8){
						$this->validation_errors['a5_ConNo'] = "Contact number must of 8 digit number for Applicant 5.";
						$submission_error = true;
					}

					if($this->get_input('a5_AddCty_id')==1){
						if (strlen($this->get_input('a5_AddPos')) !=6)
						{
							$this->validation_errors['a5_AddPos'] = "Postal must in 6 digit number for Singapore address for Applicant 5.";
							$submission_error = true;
						}					
					}
				}
								
				if($this->get_input('LonPro')=='C'){
					if(!$this->get_input('cr_LonCon')){
						$this->validation_errors['cr_LonCon'] = "Customer Consent required for company representative";
						$submission_error = true;
					}
					if(!$this->get_input('cr_BthDat')){
						$this->validation_errors['cr_BthDat'] = "Date of Birth for company representative";
						$submission_error = true;
					}
					if($this->get_input('cr_BthDat')){
						$dob=iso_date(P('cr_BthDat'), get_option('date_input_format' , '%d-%m-%Y') );	
						$diff=day_diff($dob, date('Y-m-d'));
						if($diff->y < 18){
								$this->validation_errors['cr_BthDat'] = "CR: Date of Birth must be >=18.";
								$submission_error = true;
							
						}
					}
					
					if(!$this->get_input('cr_Gen')){
						$this->validation_errors['cr_Gen'] = "Gender is required for company representative";
						$submission_error = true;
					}
					if(!$this->get_input('cr_ethnic_group_id')){
						$this->validation_errors['cr_ethnic_group_id'] = "Ethnic Group required for company representative";
						$submission_error = true;
					}
					/*
					if(!$this->get_input('cr_CurEmp')){
						$this->validation_errors['cr_CurEmp'] = "Current Employer required for company representative";
						$submission_error = true;
					}
					*/
					if(!$this->get_input('cr_specialisations_id')){
						$this->validation_errors['cr_specialisations_id'] = "Specialization required for company representative";
						$submission_error = true;
					}
					if(!$this->get_input('cr_ACRAPos')){
						$this->validation_errors['cr_ACRAPos'] = "ACRA Position required for company representative";
						$submission_error = true;
					}
					if(!$this->get_input('cr_positions_id')){
						$this->validation_errors['cr_positions_id'] = "Position required for company representative";
						$submission_error = true;
					}
					if(!$this->get_input('cr_ProTyp')){
						$this->validation_errors['cr_ProTyp'] = "Type of Residential Property required for company representative";
						$submission_error = true;
					}
					if($this->get_input('cr_AddCty_id')==1){
						if(!$this->get_input('cr_AddBlk')){
							$this->validation_errors['cr_AddBlk'] = "Block required for company representative";
							$submission_error = true;
						}
						if(!$this->get_input('cr_AddStr')){
							$this->validation_errors['cr_AddStr'] = "Street required for company representative";
							$submission_error = true;
						}
						if($this->get_input('cr_ProTyp')=='NL'){
							if(!$this->get_input('cr_AddUnt')){
								//$this->validation_errors['cr_AddUnt'] = "Unit No required for company representative";
								//$submission_error = true;
							}
							if (!preg_match('/^[0-9][0-9]-[0-9][0-9]?/i',$this->get_input('cr_AddUnt')))
							{
								//$this->validation_errors['cr_AddUnt'] = "Unit must in 11-123 format for Singapore address for company representative.";
								//$submission_error = true;
							}					
						}
						if(!$this->get_input('cr_AddBld')){
							//$this->validation_errors['cr_AddBld'] = "Building required for company representative";
							//$submission_error = true;
						}
					
					}else{
						if(!$this->get_input('cr_AddFul')){
							$this->validation_errors['AddFul'] = "Address is required for company representative";
							$submission_error = true;
						}
					
					}
					if(!$this->get_input('cr_AddPos')){
						$this->validation_errors['cr_AddPos'] = "Postal Code required for company representative";
						$submission_error = true;
					}
					if(!$this->get_input('cr_AddCty_id')){
						$this->validation_errors['cr_AddCty_id'] = "Country required for company representative";
						$submission_error = true;
					}
					if(!$this->get_input('cr_ConCtyCode')){
						$this->validation_errors['cr_ConCtyCode'] = "Phone Country Code required for company representative";
						$submission_error = true;
					}
					if(!$this->get_input('cr_ConNo')){
						$this->validation_errors['cr_ConNo'] = "Contact Number required for company representative";
						$submission_error = true;
					}
					if($this->get_input('cr_AddCty_id')==1 && $this->get_input('cr_ConCtyCode') !='65'){
						$this->validation_errors['cr_ConCtyCode'] = "Country code must be 65 for Singapore address for company representative.";
						$submission_error = true;
					}
					if($this->get_input('cr_AddCty_id')==1 && strlen($this->get_input('cr_ConNo'))!=8){
						$this->validation_errors['cr_ConNo'] = "Contact number must of 8 digit number for company representative.";
						$submission_error = true;
					}
					if($this->get_input('cr_AddCty_id')==1){
						if (strlen($this->get_input('cr_AddPos')) !=6)
						{
							$this->validation_errors['cr_AddPos'] = "Postal must in 6 digit number for Singapore address for company representative.";
							$submission_error = true;
						}					
					}
				}
				
				## MLCB 4.8 VALIDATION END ##
			}
		}
		if($submission_error) 
		{
			return false;
		}
		
		return $this->__call('validate_input');
	}

	function process_data_set()
	{
		$this->data_set['vt_user_id'] = session_get('uid');
		$this->data_set['created_on'] = date("Y-m-d");
	}

	function process_view_data()
	{
		//print "<pre>";print_r($this->rset);die();
		foreach($this->rset as &$row)
		{
			$submitted_data = $this->db->get_first("SELECT params FROM dp_ref_log WHERE module = 'mlcb_application' AND reference_id = {$row['id']} AND `action` = 'get_mlcb_report' ORDER BY id ASC LIMIT 1");
			$submitted_data = json_decode($submitted_data);
			$row['real_LonAppNo'] = $submitted_data->request_data->ReqInf->LonAppNo;

			if($row['bid'])
			{
				$row['uid'] = "<a href='".site_url("borrower/detailed_view/{$row['bid']}")."' class='simple'>{$row['uid']}</a>";
			}
			if($row['a1_first_order_id'])
			{
				$row['a1_first_order_url'] = "<a href='".site_url("mlcb_application/get_mlcb_report_43/{$row['id']}/BM/{$row['vt_user_id']}/{$row['a1_first_order_id']}")."' class='simple'>A1 First order</a>";
			}
			if($row['a2_first_order_id'])
			{
				$row['a2_first_order_url'] = "<a href='".site_url("mlcb_application/get_mlcb_report_43/{$row['id']}/BM/{$row['vt_user_id']}/{$row['a2_first_order_id']}")."' class='simple'>A2 First order</a>";
			}
			if($row['a3_first_order_id'])
			{
				$row['a3_first_order_url'] = "<a href='".site_url("mlcb_application/get_mlcb_report_43/{$row['id']}/BM/{$row['vt_user_id']}/{$row['a3_first_order_id']}")."' class='simple'>A3 First order</a>";
			}
			if($row['a4_first_order_id'])
			{
				$row['a4_first_order_url'] = "<a href='".site_url("mlcb_application/get_mlcb_report_43/{$row['id']}/BM/{$row['vt_user_id']}/{$row['a4_first_order_id']}")."' class='simple'>A4 First order</a>";
			}
			if($row['a5_first_order_id'])
			{
				$row['a5_first_order_url'] = "<a href='".site_url("mlcb_application/get_mlcb_report_43/{$row['id']}/BM/{$row['vt_user_id']}/{$row['a5_first_order_id']}")."' class='simple'>A5 First order</a>";
			}
		}
		if (get_option("enable_mlcb_43")) 
		{
			foreach($this->rset as &$row)
			{
				if($row['status'] == 'Please proceed for loan approval'){
					$row['status'] = 'Can Proceed';
				}
				if($row['status'] == 'Please proceed to approve Debt Consolidation Loan'){
					$row['status'] = 'Can Proceed';
				}
				if($row['status'] == 'Please proceed for loan approval'){
					$row['status'] = 'Can Proceed';
				}
				if($row['status'] == 'Can Proceed')
					$row['status'] = "<span class='greentext'>{$row['status']}</span>";
				else if(strtolower(trim($row['status'])) == strtolower("Please revise the Loan Amount Requested as it exceeds the aggregate cap"))
					$row['status'] = "<span class='redtext'>{$row['status']}</span>";
				else if(strtolower(trim($row['status'])) == strtolower("Regulatory requirement – Customer has existing Debt Consolidation Loan"))
					$row['status'] = "<span class='redtext'>{$row['status']}</span>";
				else if(strtolower(trim($row['status'])) == strtolower("Regulatory requirement – Customer registered in Exclusion Listing"))
					$row['status'] = "<span class='redtext'>{$row['status']}</span>";
				else if(strtolower(trim($row['status'])) == strtolower("Regulatory requirement – Moneylender issuance of Debt Consolidation Loan has not been approved or expired"))
					$row['status'] = "<span class='redtext'>{$row['status']}</span>";
				else if($row['status'] == "Expired" || $row['status'] == "Rejected")
					$row['status'] = "<span class='redtext'>{$row['status']}</span>";
				//for backward compatiblity. check if download status is 1 then display can proceed
				//added on 29-05-2017
				// else if($row['downloaded']==1)
				// 	$row['status'] = "<span class='greentext'>{$row['status']}</span>";
				else if($row['downloaded'] >= 1)
				{
					// $row['status'] = "<span class='redtext'>{$row['status']}</span>";	
					$link = "<a href='".get_disbursement_view_link($row['status'])."' class='simple'>{$row['status']}</a>";
					$row['status'] = "<span class='greentext'>Approved</span> $link";
				}
			}
		}
		else
		{
			foreach($this->rset as &$row)
			{
				if($row['status'] == "Pending")
					$row['status'] = "<span class='greentext'>{$row['status']}</span>";
				else if($row['status'] == "Expired" || $row['status'] == "Rejected")
					$row['status'] = "<span class='redtext'>{$row['status']}</span>";
				else
				{
					$link = "<a href='".get_disbursement_view_link($row['status'])."' class='simple'>{$row['status']}</a>";
					$row['status'] = "<span class='greentext'>Approved</span> $link";
				}
				
			}
		}



		
		$this->__call('process_view_data');
	}

	function url_decider()
	{
		$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
		$url = "http://$mlcb_ip/dpapi/submit.php";
		
		if(get_option("enable_mlcb_direct_connection"))
			$url = site_url("dpapi/submit");
		
		//$url = "https://203.117.203.142/mlcbws/mlcbws.asmx";

		return $url;
	}

	function curl_execution($url, $params)
	{
		// flash_message("info", "Pinging $url");
		$c = curl_init();

		$options = array( 
			CURLOPT_RETURNTRANSFER => true,
			//CURLOPT_HEADER         => true,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_SSL_VERIFYHOST => false,
			CURLOPT_SSL_VERIFYPEER => false,

			CURLOPT_USERAGENT      => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
			//CURLOPT_VERBOSE        => true,
			CURLOPT_URL            => $url ,
			CURLOPT_SSLCERT => "mlas.pem" ,
			CURLOPT_SSLCERTPASSWD => "abcd" ,

			CURLOPT_POSTFIELDS => $params,
		);

		curl_setopt_array($c , $options);
		$output = curl_exec($c);
		// flash_message("info", print_r($output, true));
		// die();
		if($output === false)
		{
			// flash_message("info", $output);
			flash_message("error", curl_error($c));
			flash_message("error", curl_errno($c));
		}

		return $output;
	}

	function get_status(){
		if(get_option("enable_mlcb_43")){
			return $status ="IF(ma.status = '1', 'Rejected', IF(d.account_number IS NOT NULL, d.account_number, IF(created_on < CURDATE(), 'Expired', IF(ma.mlcb_status = '', 'Pending', ma.mlcb_status))))";
		}else{
			return $status ="IF(ma.status = '1', 'Rejected', IF(d.account_number IS NOT NULL, d.account_number, IF(created_on < CURDATE(), 'Expired', 'Pending')))";
		}
	}

	function unsubscribe($id, $a)
	{
		$url = $this->url_decider();

		$ApiKey = get_option('mlcb_api_key');
		$ApiSec = get_option('mlcb_api_secret');
		$registration_number = get_option("registration_number");
		//flash_message("info", "new proxy server");

		$ids = count($_POST['id']) ? $_POST['id'] : array($id);
		foreach($ids as $id)
		{	
			$details = $this->db->query("SELECT ma.status as status, d.account_number, IF(created_on < CURDATE(), 'Expired', '') as expired FROM mlcb_applications ma LEFT JOIN disbursements d ON ma.id = d.mlcb_application_id WHERE ma.id = '$id'");
			$d = mysqli_fetch_assoc($details);

			
			
			// ma.application_number as LonAppNo, 
			$sql = 
			"SELECT 
			ma.vt_user_id as UsrId, 

			ma.id as LonAppNo, 
			lt.name as LonTyp, 
			lp.mlcb_code as LonPur, 
			ma.amount as LonReqAmt, 

			ma.uid as IDNo, 
			ma.name as IDNam, 
			idt.name as IDTyp, 
			c.dp_code as NAT, 
			IF(idt.name = 'Singapore PR No', 'YES', 'NO') as SPR, 
			monthly_income as IncMon, 
			past_6m_income as IncPas6Mon, 
			property_ownership as ProOwn, 

			annual_income as IncAnn, 
			IncMon2, 
			IncMon3, 
			IncMonAvg, 
			Obl,
			EmpSta, 
			DocTyp1, 
			DocTyp2, 
			LonPro,LonCon,business_type,BthDat,Gen,ethnic_group_id,CurEmp,specialisations_id,positions_id,ProTyp,AddBlk,AddStr,AddUnt,AddBld,AddPos,AddFul,AddCty_id,ConCtyCode,  ConNo,ACRAPos,
			
			
			a2_uid as a2_IDNo,
	    	a2_name as a2_IDNam,
	    	a2_idt.name as a2_IDTyp,
	    	a2_c.dp_code as a2_NAT, 
	    	IF(a2_idt.name = 'Singapore PR No', 'YES', 'NO') as a2_SPR, 
		    a2_monthly_income as a2_IncMon, 
		    a2_past_6m_income as a2_IncPas6Mon, 
		    a2_IncMon2, 
		    a2_IncMon3, 
		    a2_IncMonAvg, 
		    a2_annual_income as a2_IncAnn, 
		    a2_DocTyp1, 
		    a2_DocTyp2, 
		    a2_Obl, 
		    a2_EmpSta, 
		    a2_property_ownership as a2_ProOwn,
			a2_LonCon,a2_business_type,a2_BthDat,a2_Gen,a2_ethnic_group_id,a2_CurEmp,a2_specialisations_id,a2_positions_id,a2_ProTyp,a2_AddBlk,a2_AddStr,a2_AddUnt,a2_AddBld,a2_AddPos,a2_AddFul,a2_AddCty_id,a2_ConCtyCode,  a2_ConNo,a2_ACRAPos,

		    a3_uid as a3_IDNo,
	    	a3_name as a3_IDNam,
	    	a3_idt.name as a3_IDTyp,
	    	a3_c.dp_code as a3_NAT, 
	    	IF(a3_idt.name = 'Singapore PR No', 'YES', 'NO') as a3_SPR,
		    a3_monthly_income as a3_IncMon, 
		    a3_past_6m_income as a3_IncPas6Mon, 
		    a3_IncMon2, 
		    a3_IncMon3, 
		    a3_IncMonAvg, 
		    a3_annual_income as a3_IncAnn, 
		    a3_DocTyp1, 
		    a3_DocTyp2, 
		    a3_Obl, 
		    a3_EmpSta, 
		    a3_property_ownership as a3_ProOwn,
			a3_LonCon,a3_business_type,a3_BthDat,a3_Gen,a3_ethnic_group_id,a3_CurEmp,a3_specialisations_id,a3_positions_id,a3_ProTyp,a3_AddBlk,a3_AddStr,a3_AddUnt,a3_AddBld,a3_AddPos,a3_AddFul,a3_AddCty_id,a3_ConCtyCode,  a3_ConNo, a3_ACRAPos,

		    a4_uid as a4_IDNo,
	    	a4_name as a4_IDNam,
	    	a4_idt.name as a4_IDTyp,
	    	a4_c.dp_code as a4_NAT, 
	    	IF(a4_idt.name = 'Singapore PR No', 'YES', 'NO') as a4_SPR,
		    a4_monthly_income as a4_IncMon, 
		    a4_past_6m_income as a4_IncPas6Mon, 
		    a4_IncMon2, 
		    a4_IncMon3, 
		    a4_IncMonAvg, 
		    a4_annual_income as a4_IncAnn, 
		    a4_DocTyp1, 
		    a4_DocTyp2, 
		    a4_Obl, 
		    a4_EmpSta, 
		    a4_property_ownership as a4_ProOwn,
			a4_LonCon,a4_business_type,a4_BthDat,a4_Gen,a4_ethnic_group_id,a4_CurEmp,a4_specialisations_id,a4_positions_id,a4_ProTyp,a4_AddBlk,a4_AddStr,a4_AddUnt,a4_AddBld,a4_AddPos,a4_AddFul,a4_AddCty_id,a4_ConCtyCode,  a4_ConNo, a4_ACRAPos,

		    a5_uid as a5_IDNo,
	    	a5_name as a5_IDNam,
	    	a5_idt.name as a5_IDTyp,
	    	a5_c.dp_code as a5_NAT, 
	    	IF(a5_idt.name = 'Singapore PR No', 'YES', 'NO') as a5_SPR,
		    a5_monthly_income as a5_IncMon, 
		    a5_past_6m_income as a5_IncPas6Mon, 
		    a5_IncMon2, 
		    a5_IncMon3, 
		    a5_IncMonAvg, 
		    a5_annual_income as a5_IncAnn, 
		    a5_DocTyp1, 
		    a5_DocTyp2, 
		    a5_Obl, 
		    a5_EmpSta, 
		    a5_property_ownership as a5_ProOwn,
			a5_LonCon,a5_business_type,a5_BthDat,a5_Gen,a5_ethnic_group_id,a5_CurEmp,a5_specialisations_id,a5_positions_id,a5_ProTyp,a5_AddBlk,a5_AddStr,a5_AddUnt,a5_AddBld,a5_AddPos,a5_AddFul,a5_AddCty_id,a5_ConCtyCode,  a5_ConNo, a5_ACRAPos,

			cr_uid as cr_IDNo,
	    	cr_name as cr_IDNam,
	    	cr_idt.name as cr_IDTyp,
	    	cr_c.dp_code as cr_NAT, 
	    	IF(cr_idt.name = 'Singapore PR No', 'YES', 'NO') as cr_SPR, 
		    cr_monthly_income as cr_IncMon, 
		    cr_past_6m_income as cr_IncPas6Mon, 
		    cr_IncMon2, 
		    cr_IncMon3, 
		    cr_IncMonAvg, 
		    cr_annual_income as cr_IncAnn, 
		    cr_DocTyp1, 
		    cr_DocTyp2, 
		    cr_Obl, 
		    cr_EmpSta, 
		    cr_property_ownership as cr_ProOwn,
			cr_LonCon,cr_business_type,cr_BthDat,cr_Gen,cr_ethnic_group_id,cr_CurEmp,cr_specialisations_id,cr_positions_id,cr_ProTyp,cr_AddBlk,cr_AddStr,cr_AddUnt,cr_AddBld,cr_AddPos,cr_AddFul,cr_AddCty_id,cr_ConCtyCode,  cr_ConNo,cr_ACRAPos
			
			
			FROM mlcb_applications ma 
			LEFT JOIN identification_types idt ON ma.identification_type_id = idt.id 
			LEFT JOIN identification_types a2_idt ON ma.a2_identification_type_id = a2_idt.id 
			LEFT JOIN identification_types a3_idt ON ma.a3_identification_type_id = a3_idt.id 
			LEFT JOIN identification_types a4_idt ON ma.a4_identification_type_id = a4_idt.id 
			LEFT JOIN identification_types a5_idt ON ma.a5_identification_type_id = a5_idt.id 
			LEFT JOIN identification_types cr_idt ON ma.cr_identification_type_id = cr_idt.id 
			LEFT JOIN loan_types lt ON ma.loan_type_id = lt.id 
			LEFT JOIN countries c ON ma.country_id = c.id 
			LEFT JOIN countries a2_c ON ma.a2_country_id = a2_c.id 
			LEFT JOIN countries a3_c ON ma.a3_country_id = a3_c.id 
			LEFT JOIN countries cr_c ON ma.cr_country_id = cr_c.id 
			LEFT JOIN loan_purposes lp ON ma.loan_purpose_id = lp.id 

			WHERE ma.id = '$id'";
			$result = $this->db->query($sql) or die($sql);
			$r = mysqli_fetch_assoc($result);
			

			$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';

			$r['LonAppNo'] = $mlcb_application_number_prefix.$r['LonAppNo'];

			// $r['UsrId'] = get_option("lender_name")." (CUST ID: {$r['UsrId']})";

			if($r['IDTyp'] == "Singapore NRIC No" || $r['IDTyp'] == "Singapore PR No")
				$r['IDTyp'] = "NRIC";
			else if($r['IDTyp'] == "Foreign Identification Number")
				$r['IDTyp'] = "FINO";
			else if($r['IDTyp'] == "Passport No.")
				$r['IDTyp'] = "PASS";
			else if($r['IDTyp'] == "Others" || $r['IDTyp'] == "VISIT PASS")
				$r['IDTyp'] = "OPASS";
			else if($r['IDTyp'] == "Employment Pass")
				$r['IDTyp'] = "EMPL";
			else if($r['IDTyp'] == "Work Permit")
				$r['IDTyp'] = "WORK";
			else if($r['IDTyp'] == "Unique Entity No")
				$r['IDTyp'] = "UEN";

			if(!$r['ProOwn'])
				$r['ProOwn'] = "NOTOWNPP";


			if($r['a2_IDTyp'] == "Singapore NRIC No" || $r['a2_IDTyp'] == "Singapore PR No")
				$r['a2_IDTyp'] = "NRIC";
			else if($r['a2_IDTyp'] == "Foreign Identification Number")
				$r['a2_IDTyp'] = "FINO";
			else if($r['a2_IDTyp'] == "Passport No.")
				$r['a2_IDTyp'] = "PASS";
			else if($r['a2_IDTyp'] == "Others" || $r['a2_IDTyp'] == "VISIT PASS")
				$r['a2_IDTyp'] = "OPASS";
			else if($r['a2_IDTyp'] == "Employment Pass")
				$r['a2_IDTyp'] = "EMPL";
			else if($r['a2_IDTyp'] == "Work Permit")
				$r['a2_IDTyp'] = "WORK";
			else if($r['a2_IDTyp'] == "Unique Entity No")
				$r['a2_IDTyp'] = "UEN";

			if(!$r['a2_ProOwn'])
				$r['a2_ProOwn'] = "NOTOWNPP";

			if($r['a3_IDTyp'] == "Singapore NRIC No" || $r['a3_IDTyp'] == "Singapore PR No")
				$r['a3_IDTyp'] = "NRIC";
			else if($r['a3_IDTyp'] == "Foreign Identification Number")
				$r['a3_IDTyp'] = "FINO";
			else if($r['a3_IDTyp'] == "Passport No.")
				$r['a3_IDTyp'] = "PASS";
			else if($r['a3_IDTyp'] == "Others" || $r['a3_IDTyp'] == "VISIT PASS")
				$r['a3_IDTyp'] = "OPASS";
			else if($r['a3_IDTyp'] == "Employment Pass")
				$r['a3_IDTyp'] = "EMPL";
			else if($r['a3_IDTyp'] == "Work Permit")
				$r['a3_IDTyp'] = "WORK";
			else if($r['a3_IDTyp'] == "Unique Entity No")
				$r['a3_IDTyp'] = "UEN";

			if(!$r['a3_ProOwn'])
				$r['a3_ProOwn'] = "NOTOWNPP";

			if($r['cr_IDTyp'] == "Singapore NRIC No" || $r['cr_IDTyp'] == "Singapore PR No")
				$r['cr_IDTyp'] = "NRIC";
			else if($r['cr_IDTyp'] == "Foreign Identification Number")
				$r['cr_IDTyp'] = "FINO";
			else if($r['cr_IDTyp'] == "Passport No.")
				$r['cr_IDTyp'] = "PASS";
			else if($r['cr_IDTyp'] == "Others" || $r['cr_IDTyp'] == "VISIT PASS")
				$r['cr_IDTyp'] = "OPASS";
			else if($r['cr_IDTyp'] == "Employment Pass")
				$r['cr_IDTyp'] = "EMPL";
			else if($r['cr_IDTyp'] == "Work Permit")
				$r['cr_IDTyp'] = "WORK";
			else if($r['cr_IDTyp'] == "Unique Entity No")
				$r['cr_IDTyp'] = "UEN";

			if(!$r['cr_ProOwn'])
				$r['cr_ProOwn'] = "NOTOWNPP";



			//New data format for MLCB v4.3 update starting 1st may 2017
			//coding started on 24th april 2017
			$cr_details = array(
				'LonCon'=>$r['cr_LonCon'],
				'ProCod' => $product_type,
				'IDNo' => $r['cr_IDNo'],
		    	'IDNam' => $r['cr_IDNam'],
		    	'IDTyp' => $r['cr_IDTyp'],
			    'Nat' => $r['cr_NAT'],
			    'SPR' => $r['cr_SPR'],
				'BthDat'=>date('d/M/Y',strtotime($r['cr_BthDat'])),//format date here
				
			    'IncMon' => $r['cr_IncMon'],
			    'IncMon2' => $r['cr_IncMon2'],
			    'IncMon3' => $r['cr_IncMon3'],
			    'IncMonAvg' => $r['cr_IncMonAvg'],
			    'IncPas6Mon' => $r['cr_IncPas6Mon'],
			    'IncAnn' => $r['cr_IncAnn'], 
			    'IncTyps' => array(
			    	'IncTyp' => array(
			    		array('DocTyp' => $r['cr_DocTyp1']), 
			    	), 
			    ),
				
				'Obl' => $r['cr_Obl'], 
				'Gen'=>$r['cr_Gen'],
				'EthGrp'=>!empty($r['cr_ethnic_group_id'])?$this->db->get_first("SELECT name FROM ethnic_group WHERE id='".$r['cr_ethnic_group_id']."' LIMIT 1"):'',
				'EmpSta' => $r['cr_EmpSta'], 
				'CurEmp'=>$r['cr_CurEmp'],
				'Spc'=>!empty($r['cr_specialisations_id'])?$this->db->get_first("SELECT code FROM specialisations WHERE id='".$r['cr_specialisations_id']."' LIMIT 1"):'',
				'Pos'=>!empty($r['cr_positions_id'])?$this->db->get_first("SELECT code FROM positions WHERE id='".$r['cr_positions_id']."' LIMIT 1"):'',
				'ProOwn' => $r['cr_ProOwn'],
				'ProTyp'=>$r['cr_ProTyp'],
				'AddBlk'=>$r['cr_AddBlk'],
				'AddStr'=>$r['cr_AddStr'],
				'AddUnt'=>$r['cr_AddUnt'],
				'AddBld'=>$r['cr_AddBld'],
				'AddPos'=>$r['cr_AddPos'],
				'AddFul'=>$r['cr_AddFul'],
				'AddCty'=>!empty($r['cr_AddCty_id'])?$this->db->get_first("SELECT dp_code FROM countries WHERE id='".$r['cr_AddCty_id']."' LIMIT 1"):'',
				'ConCtyCode'=>$r['cr_ConCtyCode'],
				'ConNo'=>$r['cr_ConNo'],
				
			);
			

			$request_data_new = array(
				'MLInf' => array(
					'MLId' => $registration_number,
				    'UsrId' => $r['UsrId'],
				    'ApiKey' => $ApiKey,
				    'ApiSec' => $ApiSec,
				), 
				'LonAppNo' => $r['LonAppNo'],
				 
			);
			$field='';
			switch($a){
				case 'a1':
					$request_data_new['IDNo']=$r['IDNo'];
					$request_data_new['IDTyp']=$r['IDTyp'];
					$request_data_new['Nat']=$r['NAT'];
					$field='LonCon';
				break;
				case 'a2':
					$request_data_new['IDNo']=$r['a2_IDNo'];
					$request_data_new['IDTyp']=$r['a2_IDTyp'];
					$request_data_new['Nat']=$r['a2_NAT'];
					$field='a2_LonCon';
				break;
				case 'a3':
					$request_data_new['IDNo']=$r['a3_IDNo'];
					$request_data_new['IDTyp']=$r['a3_IDTyp'];
					$request_data_new['Nat']=$r['a3_NAT'];
					$field='a3_LonCon';
				break;
				case 'cr':
					$request_data_new['IDNo']=$r['cr_IDNo'];
					$request_data_new['IDTyp']=$r['cr_IDTyp'];
					$request_data_new['Nat']=$r['cr_NAT'];
					$field='cr_LonCon';
				break;
			}
			$request_data = $request_data_new;

			//print "<pre>";print_r($request_data_new);die();
			// var_dump($request_data);
			// die();

			$params['function'] = "SubmitConsentWithdrawal";
			$params['request_data'] = $request_data;

			$params_array = $params;
			$params = http_build_query($params);

			$output = $this->curl_execution($url, $params);
			//print "<pre>"; print_r($request_data_new); print "<pre>";print_r($output);die();
			// var_dump($output);
			
			$oa = json_decode($output);
			//print  "<pre>";print_r($request_data_new); print "<pre>";print_r($output);die();
			// die(print_r($oa));
			if($oa->SubConWitRes->Stt == "Success")
			{
				$this->db->update_record("mlcb_applications", array($field => 'No'), "id = '$id'");	
				
				//flash_message("info", $output);
			}else{
				flash_message("error", "Submission failed: ".$oa->SubConWitRes->Err);
			}

			
		
			goback();
		}
		
	}
	function consent($id)
	{
		/*if($this->db->get_first("SELECT id FROM mlcb_applications WHERE id = '$id'") == "1")
		{
			flash_message("error", "This loan is already rejected. Cannot request MLCB report for the application.");
		}
		*/
		//print $id;die();
			// ma.application_number as LonAppNo, 
			$sql = 
			"SELECT 
				ma.*		
			FROM mlcb_applications ma 
			WHERE ma.id = '$id'";
			$result = $this->db->query($sql) or die($sql);
			$r = mysqli_fetch_assoc($result);
		
		die($this->load->view("consent", $r, true));
	}
	function get_mlcb_report($id, $product_type, $track_download=0, $handle_db_commit=0)
	{
		if($this->db->get_first("SELECT status FROM mlcb_applications WHERE id = '$id'") == "1")
		{
			flash_message("error", "This loan is already rejected. Cannot request MLCB report for the application.");
		}
		else if($this->db->get_first("SELECT status FROM mlcb_applications WHERE id = '$id'") == "1")
		{
			flash_message("error", "This loan is already rejected. Cannot request MLCB report for the application.");
		}
		//do not allow downloading of MB and ME reports if setting only_allow_download_mandatory_mlcb_reports is enabled
		else if(get_option("only_allow_download_mandatory_mlcb_reports") && in_array($product_type, array('MB', 'ME')))
		{
			flash_message("error", "Only mandatory mlcb port is allowed to be downloaded.");
		}

		$url = $this->url_decider();
		
		/*
		$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
		$url = "http://$mlcb_ip/dpapi/submit.php";
		
		if(get_option("enable_mlcb_direct_connection"))
			$url = site_url("dpapi/submit");
		*/

		// var_dump($url);

		$ApiKey = get_option('mlcb_api_key');
		$ApiSec = get_option('mlcb_api_secret');
		$registration_number = get_option("registration_number");
		//flash_message("info", "new proxy server");

		$ids = count($_POST['id']) ? $_POST['id'] : array($id);
		foreach($ids as $id)
		{	
			$details = $this->db->query("SELECT ma.status as status, d.account_number, IF(created_on < CURDATE(), 'Expired', '') as expired FROM mlcb_applications ma LEFT JOIN disbursements d ON ma.id = d.mlcb_application_id WHERE ma.id = '$id'");
			$d = mysqli_fetch_assoc($details);

			// if($d['account_number'])
			// {
			// 	flash_message("error", "Cannot request MLCB report for approved applications. This application has already been disbursed as {$d['account_number']}");
			// 	goback();
			// }
			if($d['status'] == "1")
			{
				flash_message("error", "Cannot request MLCB report for rejected applications");
				goback();
			}
			if($d['expired'] == "Expired")
			{
				flash_message("error", "Cannot request MLCB report for expired applications.");
				goback();
			}
			
			
			// ma.application_number as LonAppNo, 
			$sql = 
			"SELECT 
			ma.vt_user_id as UsrId, 

			ma.id as LonAppNo, 
			lt.name as LonTyp, 
			lp.mlcb_code as LonPur, 
			IsDCL,
			ma.amount as LonReqAmt, 

			ma.uid as IDNo, 
			ma.name as IDNam, 
			idt.name as IDTyp, 
			c.dp_code as NAT, 
			IF(idt.name = 'Singapore PR No', 'YES', 'NO') as SPR, 
			monthly_income as IncMon, 
			past_6m_income as IncPas6Mon, 
			property_ownership as ProOwn, 

			annual_income as IncAnn, 
			IncMon2, 
			IncMon3, 
			IncMonAvg, 
			Obl,
			EmpSta, 
			DocTyp1, 
			DocTyp2, 
			LonPro,LonCon,business_type,BthDat,Gen,ethnic_group_id,CurEmp,specialisations_id,positions_id,ProTyp,AddBlk,AddStr,AddUnt,AddBld,AddPos,AddFul,AddCty_id,ConCtyCode,  ConNo,ACRAPos,
			
			
			a2_uid as a2_IDNo,
	    	a2_name as a2_IDNam,
	    	a2_idt.name as a2_IDTyp,
	    	a2_c.dp_code as a2_NAT, 
	    	IF(a2_idt.name = 'Singapore PR No', 'YES', 'NO') as a2_SPR, 
		    a2_monthly_income as a2_IncMon, 
		    a2_past_6m_income as a2_IncPas6Mon, 
		    a2_IncMon2, 
		    a2_IncMon3, 
		    a2_IncMonAvg, 
		    a2_annual_income as a2_IncAnn, 
		    a2_DocTyp1, 
		    a2_DocTyp2, 
		    a2_Obl, 
		    a2_EmpSta, 
		    a2_property_ownership as a2_ProOwn,
			a2_LonCon,a2_business_type,a2_BthDat,a2_Gen,a2_ethnic_group_id,a2_CurEmp,a2_specialisations_id,a2_positions_id,a2_ProTyp,a2_AddBlk,a2_AddStr,a2_AddUnt,a2_AddBld,a2_AddPos,a2_AddFul,a2_AddCty_id,a2_ConCtyCode,  a2_ConNo,a2_ACRAPos,

		    a3_uid as a3_IDNo,
	    	a3_name as a3_IDNam,
	    	a3_idt.name as a3_IDTyp,
	    	a3_c.dp_code as a3_NAT, 
	    	IF(a3_idt.name = 'Singapore PR No', 'YES', 'NO') as a3_SPR,
		    a3_monthly_income as a3_IncMon, 
		    a3_past_6m_income as a3_IncPas6Mon, 
		    a3_IncMon2, 
		    a3_IncMon3, 
		    a3_IncMonAvg, 
		    a3_annual_income as a3_IncAnn, 
		    a3_DocTyp1, 
		    a3_DocTyp2, 
		    a3_Obl, 
		    a3_EmpSta, 
		    a3_property_ownership as a3_ProOwn,
			a3_LonCon,a3_business_type,a3_BthDat,a3_Gen,a3_ethnic_group_id,a3_CurEmp,a3_specialisations_id,a3_positions_id,a3_ProTyp,a3_AddBlk,a3_AddStr,a3_AddUnt,a3_AddBld,a3_AddPos,a3_AddFul,a3_AddCty_id,a3_ConCtyCode,  a3_ConNo, a3_ACRAPos,

		    a4_uid as a4_IDNo,
	    	a4_name as a4_IDNam,
	    	a4_idt.name as a4_IDTyp,
	    	a4_c.dp_code as a4_NAT, 
	    	IF(a4_idt.name = 'Singapore PR No', 'YES', 'NO') as a4_SPR,
		    a4_monthly_income as a4_IncMon, 
		    a4_past_6m_income as a4_IncPas6Mon, 
		    a4_IncMon2, 
		    a4_IncMon3, 
		    a4_IncMonAvg, 
		    a4_annual_income as a4_IncAnn, 
		    a4_DocTyp1, 
		    a4_DocTyp2, 
		    a4_Obl, 
		    a4_EmpSta, 
		    a4_property_ownership as a4_ProOwn,
			a4_LonCon,a4_business_type,a4_BthDat,a4_Gen,a4_ethnic_group_id,a4_CurEmp,a4_specialisations_id,a4_positions_id,a4_ProTyp,a4_AddBlk,a4_AddStr,a4_AddUnt,a4_AddBld,a4_AddPos,a4_AddFul,a4_AddCty_id,a4_ConCtyCode,  a4_ConNo, a4_ACRAPos,
			
		    a5_uid as a5_IDNo,
	    	a5_name as a5_IDNam,
	    	a5_idt.name as a5_IDTyp,
	    	a5_c.dp_code as a5_NAT, 
	    	IF(a5_idt.name = 'Singapore PR No', 'YES', 'NO') as a5_SPR,
		    a5_monthly_income as a5_IncMon, 
		    a5_past_6m_income as a5_IncPas6Mon, 
		    a5_IncMon2, 
		    a5_IncMon3, 
		    a5_IncMonAvg, 
		    a5_annual_income as a5_IncAnn, 
		    a5_DocTyp1, 
		    a5_DocTyp2, 
		    a5_Obl, 
		    a5_EmpSta, 
		    a5_property_ownership as a5_ProOwn,
			a5_LonCon,a5_business_type,a5_BthDat,a5_Gen,a5_ethnic_group_id,a5_CurEmp,a5_specialisations_id,a5_positions_id,a5_ProTyp,a5_AddBlk,a5_AddStr,a5_AddUnt,a5_AddBld,a5_AddPos,a5_AddFul,a5_AddCty_id,a5_ConCtyCode,  a5_ConNo, a5_ACRAPos,
			
			cr_uid as cr_IDNo,
	    	cr_name as cr_IDNam,
	    	cr_idt.name as cr_IDTyp,
	    	cr_c.dp_code as cr_NAT, 
	    	IF(cr_idt.name = 'Singapore PR No', 'YES', 'NO') as cr_SPR, 
		    cr_monthly_income as cr_IncMon, 
		    cr_past_6m_income as cr_IncPas6Mon, 
		    cr_IncMon2, 
		    cr_IncMon3, 
		    cr_IncMonAvg, 
		    cr_annual_income as cr_IncAnn, 
		    cr_DocTyp1, 
		    cr_DocTyp2, 
		    cr_Obl, 
		    cr_EmpSta, 
		    cr_property_ownership as cr_ProOwn,
			cr_LonCon,cr_business_type,cr_BthDat,cr_Gen,cr_ethnic_group_id,cr_CurEmp,cr_specialisations_id,cr_positions_id,cr_ProTyp,cr_AddBlk,cr_AddStr,cr_AddUnt,cr_AddBld,cr_AddPos,cr_AddFul,cr_AddCty_id,cr_ConCtyCode,  cr_ConNo,cr_ACRAPos
			
			
			FROM mlcb_applications ma 
			LEFT JOIN identification_types idt ON ma.identification_type_id = idt.id 
			LEFT JOIN identification_types a2_idt ON ma.a2_identification_type_id = a2_idt.id 
			LEFT JOIN identification_types a3_idt ON ma.a3_identification_type_id = a3_idt.id 
			LEFT JOIN identification_types a4_idt ON ma.a4_identification_type_id = a4_idt.id 
			LEFT JOIN identification_types a5_idt ON ma.a5_identification_type_id = a5_idt.id 
			LEFT JOIN identification_types cr_idt ON ma.cr_identification_type_id = cr_idt.id 
			LEFT JOIN loan_types lt ON ma.loan_type_id = lt.id 
			LEFT JOIN countries c ON ma.country_id = c.id 
			LEFT JOIN countries a2_c ON ma.a2_country_id = a2_c.id 
			LEFT JOIN countries a3_c ON ma.a3_country_id = a3_c.id 
			LEFT JOIN countries a4_c ON ma.a4_country_id = a4_c.id 
			LEFT JOIN countries a5_c ON ma.a5_country_id = a5_c.id 
			LEFT JOIN countries cr_c ON ma.cr_country_id = cr_c.id 
			LEFT JOIN loan_purposes lp ON ma.loan_purpose_id = lp.id 

			WHERE ma.id = '$id'";
			$result = $this->db->query($sql) or die($sql);
			$r = mysqli_fetch_assoc($result);
			
			// $created_on = $this->db->get_first("SELECT created_on FROM mlcb_applications WHERE id = '$id'");
			// $prefix_start_date = get_option("prefix_start_date") ? get_option("prefix_start_date"): '';
			// if($created_on >= $prefix_start_date) 
				$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';

			$r['LonAppNo'] = $mlcb_application_number_prefix.$r['LonAppNo'];

			// $r['UsrId'] = get_option("lender_name")." (CUST ID: {$r['UsrId']})";

			if($r['IDTyp'] == "Singapore NRIC No" || $r['IDTyp'] == "Singapore PR No")
				$r['IDTyp'] = "NRIC";
			else if($r['IDTyp'] == "Foreign Identification Number")
				$r['IDTyp'] = "FINO";
			else if($r['IDTyp'] == "Passport No.")
				$r['IDTyp'] = "PASS";
			else if($r['IDTyp'] == "Others" || $r['IDTyp'] == "VISIT PASS")
				$r['IDTyp'] = "OPASS";
			else if($r['IDTyp'] == "Employment Pass")
				$r['IDTyp'] = "EMPL";
			else if($r['IDTyp'] == "Work Permit")
				$r['IDTyp'] = "WORK";
			else if($r['IDTyp'] == "Unique Entity No")
				$r['IDTyp'] = "UEN";

			if(!$r['ProOwn'])
				$r['ProOwn'] = "NOTOWNPP";


			if($r['a2_IDTyp'] == "Singapore NRIC No" || $r['a2_IDTyp'] == "Singapore PR No")
				$r['a2_IDTyp'] = "NRIC";
			else if($r['a2_IDTyp'] == "Foreign Identification Number")
				$r['a2_IDTyp'] = "FINO";
			else if($r['a2_IDTyp'] == "Passport No.")
				$r['a2_IDTyp'] = "PASS";
			else if($r['a2_IDTyp'] == "Others" || $r['a2_IDTyp'] == "VISIT PASS")
				$r['a2_IDTyp'] = "OPASS";
			else if($r['a2_IDTyp'] == "Employment Pass")
				$r['a2_IDTyp'] = "EMPL";
			else if($r['a2_IDTyp'] == "Work Permit")
				$r['a2_IDTyp'] = "WORK";
			else if($r['a2_IDTyp'] == "Unique Entity No")
				$r['a2_IDTyp'] = "UEN";

			if(!$r['a2_ProOwn'])
				$r['a2_ProOwn'] = "NOTOWNPP";

			if($r['a3_IDTyp'] == "Singapore NRIC No" || $r['a3_IDTyp'] == "Singapore PR No")
				$r['a3_IDTyp'] = "NRIC";
			else if($r['a3_IDTyp'] == "Foreign Identification Number")
				$r['a3_IDTyp'] = "FINO";
			else if($r['a3_IDTyp'] == "Passport No.")
				$r['a3_IDTyp'] = "PASS";
			else if($r['a3_IDTyp'] == "Others" || $r['a3_IDTyp'] == "VISIT PASS")
				$r['a3_IDTyp'] = "OPASS";
			else if($r['a3_IDTyp'] == "Employment Pass")
				$r['a3_IDTyp'] = "EMPL";
			else if($r['a3_IDTyp'] == "Work Permit")
				$r['a3_IDTyp'] = "WORK";
			else if($r['a3_IDTyp'] == "Unique Entity No")
				$r['a3_IDTyp'] = "UEN";

			if(!$r['a3_ProOwn'])
				$r['a3_ProOwn'] = "NOTOWNPP";

			if($r['a4_IDTyp'] == "Singapore NRIC No" || $r['a4_IDTyp'] == "Singapore PR No")
				$r['a4_IDTyp'] = "NRIC";
			else if($r['a4_IDTyp'] == "Foreign Identification Number")
				$r['a4_IDTyp'] = "FINO";
			else if($r['a4_IDTyp'] == "Passport No.")
				$r['a4_IDTyp'] = "PASS";
			else if($r['a4_IDTyp'] == "Others" || $r['a4_IDTyp'] == "VISIT PASS")
				$r['a4_IDTyp'] = "OPASS";
			else if($r['a4_IDTyp'] == "Employment Pass")
				$r['a4_IDTyp'] = "EMPL";
			else if($r['a4_IDTyp'] == "Work Permit")
				$r['a4_IDTyp'] = "WORK";
			else if($r['a4_IDTyp'] == "Unique Entity No")
				$r['a4_IDTyp'] = "UEN";

			if(!$r['a4_ProOwn'])
				$r['a4_ProOwn'] = "NOTOWNPP";

			if($r['a5_IDTyp'] == "Singapore NRIC No" || $r['a5_IDTyp'] == "Singapore PR No")
				$r['a5_IDTyp'] = "NRIC";
			else if($r['a5_IDTyp'] == "Foreign Identification Number")
				$r['a5_IDTyp'] = "FINO";
			else if($r['a5_IDTyp'] == "Passport No.")
				$r['a5_IDTyp'] = "PASS";
			else if($r['a5_IDTyp'] == "Others" || $r['a5_IDTyp'] == "VISIT PASS")
				$r['a5_IDTyp'] = "OPASS";
			else if($r['a5_IDTyp'] == "Employment Pass")
				$r['a5_IDTyp'] = "EMPL";
			else if($r['a5_IDTyp'] == "Work Permit")
				$r['a5_IDTyp'] = "WORK";
			else if($r['a5_IDTyp'] == "Unique Entity No")
				$r['a5_IDTyp'] = "UEN";

			if(!$r['a5_ProOwn'])
				$r['a5_ProOwn'] = "NOTOWNPP";
			
			if($r['cr_IDTyp'] == "Singapore NRIC No" || $r['cr_IDTyp'] == "Singapore PR No")
				$r['cr_IDTyp'] = "NRIC";
			else if($r['cr_IDTyp'] == "Foreign Identification Number")
				$r['cr_IDTyp'] = "FINO";
			else if($r['cr_IDTyp'] == "Passport No.")
				$r['cr_IDTyp'] = "PASS";
			else if($r['cr_IDTyp'] == "Others" || $r['cr_IDTyp'] == "VISIT PASS")
				$r['cr_IDTyp'] = "OPASS";
			else if($r['cr_IDTyp'] == "Employment Pass")
				$r['cr_IDTyp'] = "EMPL";
			else if($r['cr_IDTyp'] == "Work Permit")
				$r['cr_IDTyp'] = "WORK";
			else if($r['cr_IDTyp'] == "Unique Entity No")
				$r['cr_IDTyp'] = "UEN";

			if(!$r['cr_ProOwn'])
				$r['cr_ProOwn'] = "NOTOWNPP";

			//(2016-01-29)Updated by Ryan.
			/* if($r['LonPur'] == "Business")
				$r['LonPur'] = "BUSINESS";
			else if($r['LonPur'] == "Education")
				$r['LonPur'] = "PEREDU";
			else if($r['LonPur'] == "Medical")
				$r['LonPur'] = "PERMED";
			else if($r['LonPur'] == "Others" || $r['LonPur'] == "Renovation" || $r['LonPur'] == "Domestic" || $r['LonPur'] == "Personal" || $r['LonPur'] == "Vehicle")
				$r['LonPur'] = "PEROTH"; */

			$request_data = array(
				'MLInf' => array(
					'MLId' => $registration_number,
				    'UsrId' => $r['UsrId'],
				    'ApiKey' => $ApiKey,
				    'ApiSec' => $ApiSec,
				), 
				'ReqInf' => array(
					'ProCod' => $product_type,
				    'IDNo' => $r['IDNo'],
				    'IDNam' => $r['IDNam'],
				    'IDTyp' => $r['IDTyp'],
				    'Nat' => $r['NAT'],
				    'SPR' => $r['SPR'],
				    'LonAppNo' => $r['LonAppNo'],
				    'LonTyp' => $r['LonTyp'],
				    'LonPur' => $r['LonPur'],
				    'IsDCL' => $r['IsDCL'],
				    'LonReqAmt' => $r['LonReqAmt'],
				    'IncMon' => $r['IncMon'],
				    'IncPas6Mon' => $r['IncPas6Mon'],
				    'ProOwn' => $r['ProOwn'],
				),   
			);

			//New data format for MLCB v4.3 update starting 1st may 2017
			//coding started on 24th april 2017
			$cr_details = array(
				'LonCon'=>$r['cr_LonCon'],
				'ProCod' => $product_type,
				'IDNo' => $r['cr_IDNo'],
		    	'IDNam' => $r['cr_IDNam'],
		    	'IDTyp' => $r['cr_IDTyp'],
			    'Nat' => $r['cr_NAT'],
			    'SPR' => $r['cr_SPR'],
				'BthDat'=>date('d/M/Y',strtotime($r['cr_BthDat'])),//format date here
				
			    'IncMon' => $r['cr_IncMon'],
			    'IncMon2' => $r['cr_IncMon2'],
			    'IncMon3' => $r['cr_IncMon3'],
			    'IncMonAvg' => $r['cr_IncMonAvg'],
			    'IncPas6Mon' => $r['cr_IncPas6Mon'],
			    'IncAnn' => $r['cr_IncAnn'], 
			    'IncTyps' => array(
			    	'IncTyp' => array(
			    		array('DocTyp' => $r['cr_DocTyp1']), 
			    	), 
			    ),
				
				'Obl' => $r['cr_Obl'], 
				'Gen'=>$r['cr_Gen'],
				'EthGrp'=>!empty($r['cr_ethnic_group_id'])?$this->db->get_first("SELECT name FROM ethnic_group WHERE id='".$r['cr_ethnic_group_id']."' LIMIT 1"):'',
				'EmpSta' => $r['cr_EmpSta'], 
				'CurEmp'=>$r['cr_CurEmp'],
				'Spc'=>!empty($r['cr_specialisations_id'])?$this->db->get_first("SELECT code FROM specialisations WHERE id='".$r['cr_specialisations_id']."' LIMIT 1"):'',
				'Pos'=>!empty($r['cr_positions_id'])?$this->db->get_first("SELECT code FROM positions WHERE id='".$r['cr_positions_id']."' LIMIT 1"):'',
				'ProOwn' => $r['cr_ProOwn'],
				'ProTyp'=>$r['cr_ProTyp'],
				'AddBlk'=>$r['cr_AddBlk'],
				'AddStr'=>$r['cr_AddStr'],
				'AddUnt'=>$r['cr_AddUnt'],
				'AddBld'=>$r['cr_AddBld'],
				'AddPos'=>$r['cr_AddPos'],
				'AddFul'=>$r['cr_AddFul'],
				'AddCty'=>!empty($r['cr_AddCty_id'])?$this->db->get_first("SELECT dp_code FROM countries WHERE id='".$r['cr_AddCty_id']."' LIMIT 1"):'',
				'ConCtyCode'=>$r['cr_ConCtyCode'],
				'ConNo'=>$r['cr_ConNo'],
				
			);
			
			$a2_details = array(
				'LonCon'=>$r['a2_LonCon'],
				'ProCod' => $product_type,
				'IDNo' => $r['a2_IDNo'],
		    	'IDNam' => $r['a2_IDNam'],
		    	'IDTyp' => $r['a2_IDTyp'],
			    'Nat' => $r['a2_NAT'],
			    'SPR' => $r['a2_SPR'],
				//'BizTyp'=>($r['LonPro']=='C')?$r['a3_business_type']:'',//its correct
				//'BizTyp'=>($r['LonPro']=='C')?$r['a2_business_type']:'',//its correct
				'BthDat'=>date('d/M/Y',strtotime($r['a2_BthDat'])),//format date here
				
			    'IncMon' => $r['a2_IncMon'],
			    'IncMon2' => $r['a2_IncMon2'],
			    'IncMon3' => $r['a2_IncMon3'],
			    'IncMonAvg' => $r['a2_IncMonAvg'],
			    'IncPas6Mon' => $r['a2_IncPas6Mon'],
			    'IncAnn' => $r['a2_IncAnn'], 
			    'IncTyps' => array(
			    	'IncTyp' => array(
			    		array('DocTyp' => $r['a2_DocTyp1']), 
			    	), 
			    ),
				
				'Obl' => $r['a2_Obl'], 
				'Gen'=>$r['a2_Gen'],
				'EthGrp'=>!empty($r['a2_ethnic_group_id'])?$this->db->get_first("SELECT name FROM ethnic_group WHERE id='".$r['a2_ethnic_group_id']."' LIMIT 1"):'',
				'EmpSta' => $r['a2_EmpSta'], 
				'CurEmp'=>$r['a2_CurEmp'],
				'Spc'=>!empty($r['a2_specialisations_id'])?$this->db->get_first("SELECT code FROM specialisations WHERE id='".$r['a2_specialisations_id']."' LIMIT 1"):'',
				'Pos'=>!empty($r['a2_positions_id'])?$this->db->get_first("SELECT code FROM positions WHERE id='".$r['a2_positions_id']."' LIMIT 1"):'',
				'ProOwn' => $r['a2_ProOwn'],
				'ProTyp'=>$r['a2_ProTyp'],
				'AddBlk'=>$r['a2_AddBlk'],
				'AddStr'=>$r['a2_AddStr'],
				'AddUnt'=>$r['a2_AddUnt'],
				'AddBld'=>$r['a2_AddBld'],
				'AddPos'=>$r['a2_AddPos'],
				'AddFul'=>$r['a2_AddFul'],
				'AddCty'=>!empty($r['a2_AddCty_id'])?$this->db->get_first("SELECT dp_code FROM countries WHERE id='".$r['a2_AddCty_id']."' LIMIT 1"):'',
				'ConCtyCode'=>$r['a2_ConCtyCode'],
				'ConNo'=>$r['a2_ConNo'],
				
			);
			if($r['a2_IDTyp']=='UEN'){
				$a2_details['BizTyp']=$r['a2_business_type'];
			}
			$a3_details = array(
				'LonCon'=>$r['a3_LonCon'],
				'ProCod' => $product_type,
				'IDNo' => $r['a3_IDNo'],
		    	'IDNam' => $r['a3_IDNam'],
		    	'IDTyp' => $r['a3_IDTyp'],
			    'Nat' => $r['a3_NAT'],
			    'SPR' => $r['a3_SPR'],
				//'BizTyp'=>($r['LonPro']=='C')?$r['a3_business_type']:'',//its correct
				'BthDat'=>date('d/M/Y',strtotime($r['a3_BthDat'])),//format date here
			    'IncMon' => $r['a3_IncMon'],
			    'IncMon2' => $r['a3_IncMon2'],
			    'IncMon3' => $r['a3_IncMon3'],
			    'IncMonAvg' => $r['a3_IncMonAvg'],
			    'IncPas6Mon' => $r['a3_IncPas6Mon'],
			    'IncAnn' => $r['a3_IncAnn'], 
			    'IncTyps' => array(
			    	'IncTyp' => array(
			    		array('DocTyp' => $r['a3_DocTyp1']), 
			    	), 
			    ),
			    'Obl' => $r['a3_Obl'], 
					'Gen'=>$r['a3_Gen'],
					'EthGrp'=>!empty($r['a3_ethnic_group_id'])?$this->db->get_first("SELECT name FROM ethnic_group WHERE id='".$r['a3_ethnic_group_id']."' LIMIT 1"):'',
			    'EmpSta' => $r['a3_EmpSta'], 
					'CurEmp'=>$r['a3_CurEmp'],
					'Spc'=>!empty($r['a3_specialisations_id'])?$this->db->get_first("SELECT code FROM specialisations WHERE id='".$r['a3_specialisations_id']."' LIMIT 1"):'',
					'Pos'=>!empty($r['a3_positions_id'])?$this->db->get_first("SELECT code FROM positions WHERE id='".$r['a3_positions_id']."' LIMIT 1"):'',
			    'ProOwn' => $r['a3_ProOwn'],
				
				
					'ProTyp'=>$r['a3_ProTyp'],
					'AddBlk'=>$r['a3_AddBlk'],
					'AddStr'=>$r['a3_AddStr'],
					'AddUnt'=>$r['a3_AddUnt'],
					'AddBld'=>$r['a3_AddBld'],
					'AddPos'=>$r['a3_AddPos'],
					'AddFul'=>$r['a3_AddFul'],
					'AddCty'=>!empty($r['a3_AddCty_id'])?$this->db->get_first("SELECT dp_code FROM countries WHERE id='".$r['a3_AddCty_id']."' LIMIT 1"):'',
					'ConCtyCode'=>$r['a3_ConCtyCode'],
					'ConNo'=>$r['a3_ConNo'],
				
			);
			if($r['a3_IDTyp']=='UEN'){
				$a3_details['BizTyp']=$r['a3_business_type'];
			}

			$a4_details = array(
				'LonCon'=>$r['a4_LonCon'],
				'ProCod' => $product_type,
				'IDNo' => $r['a4_IDNo'],
		    	'IDNam' => $r['a4_IDNam'],
		    	'IDTyp' => $r['a4_IDTyp'],
			    'Nat' => $r['a4_NAT'],
			    'SPR' => $r['a4_SPR'],
				//'BizTyp'=>($r['LonPro']=='C')?$r['a4_business_type']:'',//its correct
				'BthDat'=>date('d/M/Y',strtotime($r['a4_BthDat'])),//format date here
			    'IncMon' => $r['a4_IncMon'],
			    'IncMon2' => $r['a4_IncMon2'],
			    'IncMon3' => $r['a4_IncMon3'],
			    'IncMonAvg' => $r['a4_IncMonAvg'],
			    'IncPas6Mon' => $r['a4_IncPas6Mon'],
			    'IncAnn' => $r['a4_IncAnn'], 
			    'IncTyps' => array(
			    	'IncTyp' => array(
			    		array('DocTyp' => $r['a4_DocTyp1']), 
			    	), 
			    ),
			    'Obl' => $r['a4_Obl'], 
					'Gen'=>$r['a4_Gen'],
					'EthGrp'=>!empty($r['a4_ethnic_group_id'])?$this->db->get_first("SELECT name FROM ethnic_group WHERE id='".$r['a4_ethnic_group_id']."' LIMIT 1"):'',
			    'EmpSta' => $r['a4_EmpSta'], 
					'CurEmp'=>$r['a4_CurEmp'],
					'Spc'=>!empty($r['a4_specialisations_id'])?$this->db->get_first("SELECT code FROM specialisations WHERE id='".$r['a4_specialisations_id']."' LIMIT 1"):'',
					'Pos'=>!empty($r['a4_positions_id'])?$this->db->get_first("SELECT code FROM positions WHERE id='".$r['a4_positions_id']."' LIMIT 1"):'',
			    'ProOwn' => $r['a4_ProOwn'],
				
				
					'ProTyp'=>$r['a4_ProTyp'],
					'AddBlk'=>$r['a4_AddBlk'],
					'AddStr'=>$r['a4_AddStr'],
					'AddUnt'=>$r['a4_AddUnt'],
					'AddBld'=>$r['a4_AddBld'],
					'AddPos'=>$r['a4_AddPos'],
					'AddFul'=>$r['a4_AddFul'],
					'AddCty'=>!empty($r['a4_AddCty_id'])?$this->db->get_first("SELECT dp_code FROM countries WHERE id='".$r['a4_AddCty_id']."' LIMIT 1"):'',
					'ConCtyCode'=>$r['a4_ConCtyCode'],
					'ConNo'=>$r['a4_ConNo'],
				
			);
			if($r['a4_IDTyp']=='UEN'){
				$a4_details['BizTyp']=$r['a4_business_type'];
			}
			$a5_details = array(
				'LonCon'=>$r['a5_LonCon'],
				'ProCod' => $product_type,
				'IDNo' => $r['a5_IDNo'],
		    	'IDNam' => $r['a5_IDNam'],
		    	'IDTyp' => $r['a5_IDTyp'],
			    'Nat' => $r['a5_NAT'],
			    'SPR' => $r['a5_SPR'],
				//'BizTyp'=>($r['LonPro']=='C')?$r['a5_business_type']:'',//its correct
				'BthDat'=>date('d/M/Y',strtotime($r['a5_BthDat'])),//format date here
			    'IncMon' => $r['a5_IncMon'],
			    'IncMon2' => $r['a5_IncMon2'],
			    'IncMon3' => $r['a5_IncMon3'],
			    'IncMonAvg' => $r['a5_IncMonAvg'],
			    'IncPas6Mon' => $r['a5_IncPas6Mon'],
			    'IncAnn' => $r['a5_IncAnn'], 
			    'IncTyps' => array(
			    	'IncTyp' => array(
			    		array('DocTyp' => $r['a5_DocTyp1']), 
			    	), 
			    ),
			    'Obl' => $r['a5_Obl'], 
					'Gen'=>$r['a5_Gen'],
					'EthGrp'=>!empty($r['a5_ethnic_group_id'])?$this->db->get_first("SELECT name FROM ethnic_group WHERE id='".$r['a5_ethnic_group_id']."' LIMIT 1"):'',
			    'EmpSta' => $r['a5_EmpSta'], 
					'CurEmp'=>$r['a5_CurEmp'],
					'Spc'=>!empty($r['a5_specialisations_id'])?$this->db->get_first("SELECT code FROM specialisations WHERE id='".$r['a5_specialisations_id']."' LIMIT 1"):'',
					'Pos'=>!empty($r['a5_positions_id'])?$this->db->get_first("SELECT code FROM positions WHERE id='".$r['a5_positions_id']."' LIMIT 1"):'',
			    'ProOwn' => $r['a5_ProOwn'],
				
				
					'ProTyp'=>$r['a5_ProTyp'],
					'AddBlk'=>$r['a5_AddBlk'],
					'AddStr'=>$r['a5_AddStr'],
					'AddUnt'=>$r['a5_AddUnt'],
					'AddBld'=>$r['a5_AddBld'],
					'AddPos'=>$r['a5_AddPos'],
					'AddFul'=>$r['a5_AddFul'],
					'AddCty'=>!empty($r['a5_AddCty_id'])?$this->db->get_first("SELECT dp_code FROM countries WHERE id='".$r['a5_AddCty_id']."' LIMIT 1"):'',
					'ConCtyCode'=>$r['a5_ConCtyCode'],
					'ConNo'=>$r['a5_ConNo'],
				
			);
			if($r['a5_IDTyp']=='UEN'){
				$a5_details['BizTyp']=$r['a5_business_type'];
			}
			
			$a1_non_individual=array(
				'LonCon'=>$r['LonCon'],
				'ProCod' => $product_type,
				'IDNo' => $r['IDNo'],
				'IDNam' => $r['IDNam'],
				'IDTyp' => $r['IDTyp'],
				'Nat' => $r['NAT'],
				'BizTyp'=>($r['LonPro']=='C')?$r['business_type']:'',//its correct
				'BthDat'=>date('d/M/Y',strtotime($r['BthDat'])),//format date here
				'Obl' => $r['Obl'], 
				'ProTyp'=>$r['ProTyp'],
				'AddBlk'=>$r['AddBlk'],
				'AddStr'=>$r['AddStr'],
				'AddUnt'=>$r['AddUnt'],
				'AddBld'=>$r['AddBld'],
				'AddPos'=>$r['AddPos'],
				'AddFul'=>$r['AddFul'],
				'AddCty'=>!empty($r['AddCty_id'])?$this->db->get_first("SELECT dp_code FROM countries WHERE id='".$r['AddCty_id']."' LIMIT 1"):'',
				'ConCtyCode'=>$r['ConCtyCode'],
				'ConNo'=>$r['ConNo'],
				
			);
			$a1_individual=array(
				'LonCon'=>$r['LonCon'],
				'ProCod' => $product_type,
				'IDNo' => $r['IDNo'],
				'IDNam' => $r['IDNam'],
				'IDTyp' => $r['IDTyp'],
				'Nat' => $r['NAT'],
				'SPR' => $r['SPR'],
				'BizTyp'=>($r['LonPro']=='C')?$r['business_type']:'',//its correct
				'BthDat'=>date('d/M/Y',strtotime($r['BthDat'])),//format date here
				'IncMon' => $r['IncMon'],
				'IncMon2' => $r['IncMon2'],
				'IncMon3' => $r['IncMon3'],
				'IncMonAvg' => $r['IncMonAvg'],
				'IncPas6Mon' => $r['IncPas6Mon'],
				'IncAnn' => $r['IncAnn'], 
				'IncTyps' => array(
					'IncTyp' => array(
						array('DocTyp' => $r['DocTyp1']), 
					), 
				),
				'Obl' => $r['Obl'],//!empty($r['a2_Obl'])?$r['a2_Obl']:$r['Obl'],//$r['Obl'], //J for joint borrowers
				'Gen'=>$r['Gen'],
				'EthGrp'=>!empty($r['ethnic_group_id'])?$this->db->get_first("SELECT name FROM ethnic_group WHERE id='".$r['ethnic_group_id']."' LIMIT 1"):'',
				'EmpSta' => $r['EmpSta'], 
				'CurEmp'=>$r['CurEmp'],
				'Spc'=>!empty($r['specialisations_id'])?$this->db->get_first("SELECT code FROM specialisations WHERE id='".$r['specialisations_id']."' LIMIT 1"):'',
				'Pos'=>!empty($r['positions_id'])?$this->db->get_first("SELECT code FROM positions WHERE id='".$r['positions_id']."' LIMIT 1"):'',
				'ProOwn' => $r['ProOwn'],
				'ProTyp'=>$r['ProTyp'],
				'AddBlk'=>$r['AddBlk'],
				'AddStr'=>$r['AddStr'],
				'AddUnt'=>$r['AddUnt'],
				'AddBld'=>$r['AddBld'],
				'AddPos'=>$r['AddPos'],
				'AddFul'=>$r['AddFul'],
				'AddCty'=>!empty($r['AddCty_id'])?$this->db->get_first("SELECT dp_code FROM countries WHERE id='".$r['AddCty_id']."' LIMIT 1"):'',
				'ConCtyCode'=>$r['ConCtyCode'],
				'ConNo'=>$r['ConNo'],
				
			);
	
			$request_data_new = array(
				'MLInf' => array(
					'MLId' => $registration_number,
				    'UsrId' => $r['UsrId'],
				    'ApiKey' => $ApiKey,
				    'ApiSec' => $ApiSec,
				), 
				'ReqInf' => array(
					//'ProCod' => $product_type,
				    
					'LonPro'=>$r['LonPro'],
					'LonAppNo' => $r['LonAppNo'],
				    'LonTyp' => $r['LonTyp'],
				    'LonPur' => $r['LonPur'],
					'IsDCL' => $r['IsDCL'],
				    'LonReqAmt' => $r['LonReqAmt'],  
				),
				'PreLonDec'=>'1',
				'AppInfs' => array(
					'AppInf' => array(
						//B1
						//$a1_non_individual
					), 
				), 
			);
			if($r['LonPro']=='C'){
				$request_data_new["AppInfs"]["AppInf"][] = $a1_non_individual;
				$request_data_new["AppInfs"]["AppInf"][] = $cr_details;
			}else{
				$request_data_new["AppInfs"]["AppInf"][] = $a1_individual;
			}
	
			
			$AddInfs = array(
				'AddInfs' => array(
					'AddInf' => array(
						//B1
					), 
				), 
			);
			$cr_add_info=array(
				'IDTyp' => $r['cr_IDTyp'],
				'IDNo' => $r['cr_IDNo'],
				'IDNam' => $r['cr_IDNam'],
				'Nat' => $r['cr_NAT'],
				'SPR' => $r['cr_SPR'],
				'ACRAPos' => $r['cr_ACRAPos'],
				'ProTyp'=>$r['cr_ProTyp'],
				'AddBlk'=>$r['cr_AddBlk'],
				'AddStr'=>$r['cr_AddStr'],
				'AddUnt'=>$r['cr_AddUnt'],
				'AddBld'=>$r['cr_AddBld'],
				'AddPos'=>$r['cr_AddPos'],
				'AddFul'=>$r['cr_AddFul'],
				'AddCty'=>!empty($r['cr_AddCty_id'])?$this->db->get_first("SELECT dp_code FROM countries WHERE id='".$r['cr_AddCty_id']."' LIMIT 1"):'',
				
			);
			$a2_add_info=array(
				'IDTyp' => $r['a2_IDTyp'],
				'IDNo' => $r['a2_IDNo'],
				'IDNam' => $r['a2_IDNam'],
				'Nat' => $r['a2_NAT'],
				'SPR' => $r['a2_SPR'],
				'ACRAPos' => $r['a2_ACRAPos'],
				'ProTyp'=>$r['a2_ProTyp'],
				'AddBlk'=>$r['a2_AddBlk'],
				'AddStr'=>$r['a2_AddStr'],
				'AddUnt'=>$r['a2_AddUnt'],
				'AddBld'=>$r['a2_AddBld'],
				'AddPos'=>$r['a2_AddPos'],
				'AddFul'=>$r['a2_AddFul'],
				'AddCty'=>!empty($r['a2_AddCty_id'])?$this->db->get_first("SELECT dp_code FROM countries WHERE id='".$r['a2_AddCty_id']."' LIMIT 1"):'',
				
			);
			$a3_add_info=array(
				'IDTyp' => $r['a3_IDTyp'],
				'IDNo' => $r['a3_IDNo'],
				'IDNam' => $r['a3_IDNam'],
				'Nat' => $r['a3_NAT'],
				'SPR' => $r['a3_SPR'],
				'ACRAPos' => $r['a3_ACRAPos'],
				'ProTyp'=>$r['a3_ProTyp'],
				'AddBlk'=>$r['a3_AddBlk'],
				'AddStr'=>$r['a3_AddStr'],
				'AddUnt'=>$r['a3_AddUnt'],
				'AddBld'=>$r['a3_AddBld'],
				'AddPos'=>$r['a3_AddPos'],
				'AddFul'=>$r['a3_AddFul'],
				'AddCty'=>!empty($r['a3_AddCty_id'])?$this->db->get_first("SELECT dp_code FROM countries WHERE id='".$r['a3_AddCty_id']."' LIMIT 1"):'',
				
			);
	
			$a4_add_info=array(
				'IDTyp' => $r['a4_IDTyp'],
				'IDNo' => $r['a4_IDNo'],
				'IDNam' => $r['a4_IDNam'],
				'Nat' => $r['a4_NAT'],
				'SPR' => $r['a4_SPR'],
				'ACRAPos' => $r['a4_ACRAPos'],
				'ProTyp'=>$r['a4_ProTyp'],
				'AddBlk'=>$r['a4_AddBlk'],
				'AddStr'=>$r['a4_AddStr'],
				'AddUnt'=>$r['a4_AddUnt'],
				'AddBld'=>$r['a4_AddBld'],
				'AddPos'=>$r['a4_AddPos'],
				'AddFul'=>$r['a4_AddFul'],
				'AddCty'=>!empty($r['a4_AddCty_id'])?$this->db->get_first("SELECT dp_code FROM countries WHERE id='".$r['a4_AddCty_id']."' LIMIT 1"):'',
				
			);
			$a5_add_info=array(
				'IDTyp' => $r['a5_IDTyp'],
				'IDNo' => $r['a5_IDNo'],
				'IDNam' => $r['a5_IDNam'],
				'Nat' => $r['a5_NAT'],
				'SPR' => $r['a5_SPR'],
				'ACRAPos' => $r['a5_ACRAPos'],
				'ProTyp'=>$r['a5_ProTyp'],
				'AddBlk'=>$r['a5_AddBlk'],
				'AddStr'=>$r['a5_AddStr'],
				'AddUnt'=>$r['a5_AddUnt'],
				'AddBld'=>$r['a5_AddBld'],
				'AddPos'=>$r['a5_AddPos'],
				'AddFul'=>$r['a5_AddFul'],
				'AddCty'=>!empty($r['a5_AddCty_id'])?$this->db->get_first("SELECT dp_code FROM countries WHERE id='".$r['a5_AddCty_id']."' LIMIT 1"):'',
				
			);
			
			
			$uid_applicant_number[$r['IDNo']] = "1";
			$AddInfs["AddInfs"]["AddInf"][] = $cr_add_info;
			if ($r['a2_IDNo'])
			{
				$request_data_new["AppInfs"]["AppInf"][] = $a2_details;
				$uid_applicant_number[$r['a2_IDNo']] = "2";
				if($a2_details['Obl']!='G'){
					$AddInfs["AddInfs"]["AddInf"][] = $a2_add_info;
				}
				
			}
			if ($r['a3_IDNo'])
			{
				$request_data_new["AppInfs"]["AppInf"][] = $a3_details;
				$uid_applicant_number[$r['a3_IDNo']] = "3";
				if($a3_details['Obl']!='G'){
					$AddInfs["AddInfs"]["AddInf"][] = $a3_add_info;
				}
			}
			if ($r['a4_IDNo'])
			{
				$request_data_new["AppInfs"]["AppInf"][] = $a4_details;
				$uid_applicant_number[$r['a4_IDNo']] = "4";
				if($a4_details['Obl']!='G'){
					$AddInfs["AddInfs"]["AddInf"][] = $a4_add_info;
				}
			}
			if ($r['a5_IDNo'])
			{
				$request_data_new["AppInfs"]["AppInf"][] = $a5_details;
				$uid_applicant_number[$r['a5_IDNo']] = "5";
				
				if($a5_details['Obl']!='G'){
					$AddInfs["AddInfs"]["AddInf"][] = $a5_add_info;
				}
			}

			if($r['LonPro']=='C'){
				
				$request_data_new['AddInfs']=$AddInfs['AddInfs'];
			}
			//print "<pre>";print_r($a5_details);
			//print "<pre>"; die(print_r($request_data_new));die();
	
			if(get_option("enable_mlcb_43"))
				$request_data = $request_data_new;

			//print "<pre>";print_r($request_data);die();
			//print "<pre>";print_r($request_data_new);die();
			// var_dump($request_data);
			// die();

			$params['function'] = "GetMLCBReport";
			//$params['function'] = "ReAccessMLCBReport";
			$params['request_data'] = $request_data;

			$params_array = $params;
			$params = http_build_query($params);

			$output = $this->curl_execution($url, $params);
			//print "<pre>"; print_r($request_data_new); print "<pre>";print_r($output);die();
			// var_dump($output);
			
			$oa = json_decode($output);
			// die(print_r($oa));

			set_option("mlcb_PtsBal", $oa->GetMLCBRes->Ord->PtsBal);
			set_option("mlcb_FreSrc", $oa->GetMLCBRes->Ord->FreSrc);
			//flash_message("info", print_r($oa->GetMLCBRes->Ord, true));
			if(isset($oa->GetMLCBRes->Ord->ResMsg)){
				$this->db->update_record("mlcb_applications", array('mlcb_status' => $oa->GetMLCBRes->Ord->ResMsg), "id = '$id'");	
			}
			/*
				22-05-2017
				Below condition is to check if ResMsg message is not returned by MLCB API.
				Blank ResMsg means load is edither corporate loans or foreigner loans
			*/			
			if(isset($oa->GetMLCBRes->Ord->LonSta) && @$oa->GetMLCBRes->Ord->ResMsg==''){
				$this->db->update_record("mlcb_applications", array('mlcb_status' => 'Can Proceed'), "id = '$id'");	
			}
			 
			 
			if(get_option("enable_mlcb_43"))
			{
				if($oa->GetMLCBRes->Ord->OrdStt == "A")
				{
					if (count($oa->GetMLCBRes->Ord->OrdIds->OrdID) > 1) {
						//flash_message("info", "Greater than 1");
						$message = "MLQ: {$oa->GetMLCBRes->Ord->MLQ}, LonSta: {$oa->GetMLCBRes->Ord->LonSta}, ResMsg: {$oa->GetMLCBRes->Ord->ResMsg}.<br />";
						foreach($oa->GetMLCBRes->Ord->OrdIds->OrdID as $o)
						{
							$report_trigger_url = site_url("mlcb_application/get_mlcb_report_43/$id/$product_type/{$r['UsrId']}/{$o->ID}");
							$message .= "Download <a href='$report_trigger_url'>{$o->PrdDes} for {$o->IDNo}/{$o->IDNam}</a><br />";

							$first_order_id_field = "a".$uid_applicant_number[$o->IDNo]."_first_order_id";
							$this->db->update_record("mlcb_applications", array($first_order_id_field => $o->ID,'product_type'=>$product_type), "id = '$id'");	
						}
					}
					else
					{
						//flash_message("info", "Equal to 1");
						$o = $oa->GetMLCBRes->Ord->OrdIds->OrdID;
						$report_trigger_url = site_url("mlcb_application/get_mlcb_report_43/$id/$product_type/{$r['UsrId']}/{$o->ID}");
						$message .= "Download <a href='$report_trigger_url'>{$o->PrdDes} for {$o->IDNo}/{$o->IDNam}</a><br />";

						$first_order_id_field = "a1_first_order_id";
						$this->db->update_record("mlcb_applications", array($first_order_id_field => $o->ID,'product_type'=>$product_type), "id = '$id'");	
						

				}

					$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => 0, 'reference_id' => $id, 'action' => 'get_mlcb_report', 'module' => 'mlcb_application', 'created_at' => date('Y-m-d H:i:s'), 'params' => json_encode($params_array)));

					flash_message("success", $message);
				}
				else
				{
					$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => 'get_mlcb_report', 'module' => 'mlcb_application', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $oa->GetMLCBRes->Ord->Err, 'params' => json_encode($params_array)));
					$ms = load_class('message');
					
					//flash_message("error", "{$oa->GetMLCBRes->Ord->Err}");
					$roles = session_get('role_label');
					if(strpos($roles, "admin") !== false || session_get('username') == "root" ){
						//flash_message("info", print_r($request_data, true));
					}
					
					//flash_message("info", print_r($request_data, true));
					flash_message("info", print_r($oa, true));
					flash_message("info", print_r($url, true));
					
					return 'error';
					//goback();
				}
			}
			else
			{
				if($oa->GetMLCBRes->Res)
				{
					if($track_download)
						$this->db->update_record('mlcb_applications', array('downloaded'=>'1'), "id=$id");

					/*
						29-05-2017
						for backward compability for the api which not returned loan status.
					*/			
					$this->db->update_record("mlcb_applications", array('mlcb_status' => 'Can Proceed'), "id = '$id' /*and mlcb_status=''*/");	
					
					
					/* create a directory if not exists and generate a mlcb report filename */
					$dirname = HOMEPATH . "/files/mlcb_reports";
					$pdf_filename = "$dirname/{$product_type}-mlcb_report-ma{$id}.pdf";
					
					$download_file_name="{$product_type}-mlcb_report-ma{$id}.pdf";
					$download_file_name_display_name="{$product_type}-mlcb_report-ma{$id}";
					
					if(!file_exists($dirname)) 
						mkdir($dirname, 0777);
					
					mkdir($dirname, 0777);
					
					//(2016-08-05) Ryan: parse base64 pdf to get borrower details and save it
					load_helper("mlcb_report");
					$mlcb_report = new mlcb_report( $oa->GetMLCBRes->Res );
					$mlcb_report->collect_details();
					$data = $mlcb_report->filter_details();
					$borrower_id = $this->db->get_first("SELECT borrower_id FROM mlcb_applications WHERE id = '$id'");
					$mlcb_report->save_to_borrower( $borrower_id, $data );
					
					// flash_message("info", $pdf_filename);
					//(2016-08-08) Ryan: dump the file to server.
					file_put_contents($pdf_filename, base64_decode($oa->GetMLCBRes->Res));
					
					/* everytime mlcb report is downloaded, save download time */
					$this->db->update_record("mlcb_applications", array('report_downloaded_at' => date('Y-m-d H:i:s')), "id = '$id'");

					$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => 0, 'reference_id' => $id, 'action' => 'get_mlcb_report', 'module' => 'mlcb_application', 'created_at' => date('Y-m-d H:i:s'), 'params' => json_encode($params_array)));

					$this->db->insert("mlcb_reports_downloaded", array('mlcb_application_id' => $id, 'date' => date('Y-m-d H:i:s'), 'report_type' => $product_type), "id = '$id'");
					
					// flash_message( 'info', "MLCB PtsBal: {$oa->GetMLCBRes->Ord->PtsBal}, MLCB FreSrc: {$oa->GetMLCBRes->Ord->FreSrc}" );

					$report_trigger_url = BASEURL.'files/mlcb_reports/'.$download_file_name;
					// $report_trigger_url2 = site_url("mlcb_application/download/").urlencode(BASEURL.'files/mlcb_reports/'.$download_file_name);
					$message = "Download <a href='$report_trigger_url'>Download {$download_file_name_display_name}</a><br />";
					// $message .= "Download <a href='$report_trigger_url2'>Doanload {$download_file_name_display_name}</a><br />";
					flash_message("success", $message);
					//commented to stop auto download
					/*
					load_helper("download");
					force_download("{$id}_MLCB_report.pdf", base64_decode($oa->GetMLCBRes->Res));
					*/
				}
				else
				{
					flash_message("info", print_r($oa, true));
					flash_message("error", "Failed - ".$oa->GetMLCBRes->Ord->Err);
					flash_message("info", print_r($request_data, true));
					
					$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => 'get_mlcb_report', 'module' => 'mlcb_application', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $oa->GetMLCBRes->Ord->Err, 'params' => json_encode($params_array)));
				}
			}
			//back to main page condition added on 10-08-2017
			/*
			if(P('submit_save_back') == "Save+Back")
				{
					redirect("index.php/mlcb_application");
				}
			*/
			if($handle_db_commit){
				if(isset($_SESSION['mlcb_form_data'])){
					unset($_SESSION['mlcb_form_data']);
				}
				$this->db->commit();
				$this->db->query("SET autocommit=1;");
			}
			goback();
		}
	}

	
	
	
	
	
	
	
	
	
	function download($filepath)
	{
		force_download("download.pdf", file_get_contents($filepath));
	}

	function get_uids_from_ma($id)
	{
		$result = $this->db->get_row("SELECT uid, a2_uid, a2_Obl, a3_uid, a3_Obl, a4_uid, a4_Obl, a5_uid, a5_Obl FROM mlcb_applications WHERE id = '$id'");

		die(json_encode($result));
	}

	function get_mlcb_report_43($mlcb_application_id, $product_type, $user_id, $order_id)
	{		
		
		$ApiKey = get_option('mlcb_api_key');
		$ApiSec = get_option('mlcb_api_secret');
		$registration_number = get_option("registration_number");

		// GetOrderReport
		$request_data = array(
			'MLInf' => array(
				'MLId' => $registration_number,
			    'UsrId' => $user_id,
			    'ApiKey' => $ApiKey,
			    'ApiSec' => $ApiSec,
			), 
			'ReqInf' => array(
				'OrdID' => $order_id,
			),
		);

		// print_r($request_data);

		$url = $this->url_decider();
		// var_dump($url);

		/*
		$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
		$url = "http://$mlcb_ip/dpapi/submit.php";
		
		if(get_option("enable_mlcb_direct_connection"))
			$url = site_url("dpapi/submit");
		*/

		$params['function'] = "GetOrderReport";
		$params['request_data'] = $request_data;

		$params_array = $params;
		$params = http_build_query($params);
		// die($params);

		$output =  $this->curl_execution($url, $params);
		// var_dump($output);

		// flash_message("info", print_r($output, true));
		// die();
		
		$oa = json_decode($output);
		if($oa->OrderReportRes->Stt == "Success")
		{
			//I (PP) dont know what's the point of $track_download. So tracking for all instances.
			if($track_download || true)
				$this->db->update_record('mlcb_applications', array('downloaded'=>'1'), "id=$mlcb_application_id");

				/*
					29-05-2017
					for backward compability for the api which not returned loan status.
				*/			
				$this->db->update_record("mlcb_applications", array('mlcb_status' => 'Can Proceed'), "id = '$mlcb_application_id' and mlcb_status=''");	
			
			/* create a directory if not exists and generate a mlcb report filename */
			$dirname = HOMEPATH . "/files/mlcb_reports";
			$pdf_filename = "$dirname/{$product_type}-mlcb_report-ma{$mlcb_application_id}.pdf";
			$pdf_filename_2 = "$dirname/{$product_type}-mlcb_report-ma{$mlcb_application_id}_$order_id.pdf";
			if(!file_exists($dirname)) 
				mkdir($dirname, 0777);
			
			//always change the permission
			chmod($dirname, 0777);
			//(2016-08-05) Ryan: parse base64 pdf to get borrower details and save it
			 load_helper("mlcb_report");
			 $mlcb_report = new mlcb_report( $oa->OrderReportRes->Res );
			 $mlcb_report->collect_details();
			 $data = $mlcb_report->filter_details();
			 $borrower_id = $this->db->get_first("SELECT borrower_id FROM mlcb_applications WHERE id = '$id'");
			
			 $data_for_mlcb=array();
			 $data_for_mlcb['last_os_principal']=empty($data['mlcb_last_os_principal'])?0:$data['mlcb_last_os_principal'];
			 $data_for_mlcb['last_datetime_request']=empty($data['mlcb_last_datetime_request'])?0:$data['mlcb_last_datetime_request'];
			 $data_for_mlcb['last_no_of_loans']=empty($data['mlcb_last_no_of_loans'])?0:$data['mlcb_last_no_of_loans'];
			  //print_r($data);print_r($data_for_mlcb);die();
			$a1_first_order_id=$this->db->get_first("SELECT a1_first_order_id FROM mlcb_applications WHERE id = '$mlcb_application_id'");
			//print "$a1_first_order_id==$order_id";die();
			if($a1_first_order_id==$order_id){  
				$mlcb_report->save_to_mlcb( $mlcb_application_id, $data_for_mlcb );
			 //$mlcb_report->save_to_borrower( $borrower_id, $data );
			}

			//(2016-08-08) Ryan: dump the file to server.
			file_put_contents($pdf_filename, base64_decode($oa->OrderReportRes->Res));
			file_put_contents($pdf_filename_2, base64_decode($oa->OrderReportRes->Res));
			
			/* everytime mlcb report is downloaded, save download time */
			$this->db->update_record("mlcb_applications", array('report_downloaded_at' => date('Y-m-d H:i:s')), "id = '$mlcb_application_id'");

			$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => 0, 'reference_id' => $mlcb_application_id, 'action' => 'get_mlcb_report_order', 'module' => 'mlcb_application', 'created_at' => date('Y-m-d H:i:s'), 'params' => json_encode($params_array)));

			$this->db->insert("mlcb_reports_downloaded", array('mlcb_application_id' => $mlcb_application_id, 'date' => date('Y-m-d H:i:s'), 'report_type' => $product_type, 'mode' => G('mode'), 'mlcb_order_id' => $order_id));
			
			load_helper("download");
			force_download("{$id}_MLCB_report.pdf", base64_decode($oa->OrderReportRes->Res));
		}

	}

	function get_order_report($mlcb_application_id, $product_type, $user_id, $order_id)
	{		
		
		//print "$mlcb_application_id, $product_type, $user_id, $order_id";die();
		$ApiKey = get_option('mlcb_api_key');
		$ApiSec = get_option('mlcb_api_secret');
		$registration_number = get_option("registration_number");

		// GetOrderReport
		$request_data = array(
			'MLInf' => array(
				'MLId' => $registration_number,
			    'UsrId' => $user_id,
			    'ApiKey' => $ApiKey,
			    'ApiSec' => $ApiSec,
			), 
			'ReqInf' => array(
				'OrdID' => $order_id,
			),
		);

		// print_r($request_data);

		$url = $this->url_decider();
		// var_dump($url);

		/*
		$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
		$url = "http://$mlcb_ip/dpapi/submit.php";
		
		if(get_option("enable_mlcb_direct_connection"))
			$url = site_url("dpapi/submit");
		*/

		$params['function'] = "GetOrderReport";
		$params['request_data'] = $request_data;

		$params_array = $params;
		$params = http_build_query($params);
		// die($params);

		$output =  $this->curl_execution($url, $params);
		// var_dump($output);

		// flash_message("info", print_r($output, true));
		// die();
		
		$oa = json_decode($output);
		if($oa->OrderReportRes->Stt == "Success")
		{
			//I (PP) dont know what's the point of $track_download. So tracking for all instances.
			if($track_download || true)
				$this->db->update_record('mlcb_applications', array('downloaded'=>'1'), "id=$mlcb_application_id");

				/*
					29-05-2017
					for backward compability for the api which not returned loan status.
				*/			
				$this->db->update_record("mlcb_applications", array('mlcb_status' => 'Can Proceed'), "id = '$mlcb_application_id' and mlcb_status=''");	
			
			/* create a directory if not exists and generate a mlcb report filename */
			$dirname = HOMEPATH . "/files/mlcb_reports";
			$pdf_filename = "$dirname/{$product_type}-mlcb_report-ma{$mlcb_application_id}.pdf";
			$pdf_filename_2 = "$dirname/{$product_type}-mlcb_report-ma{$mlcb_application_id}_$order_id.pdf";
			if(!file_exists($dirname)) 
				mkdir($dirname, 0777);
			
			//always change the permission
			chmod($dirname, 0777);
			//(2016-08-05) Ryan: parse base64 pdf to get borrower details and save it
			 load_helper("mlcb_report");
			 $mlcb_report = new mlcb_report( $oa->OrderReportRes->Res );
			 $mlcb_report->collect_details();
			 $data = $mlcb_report->filter_details();
			 $borrower_id = $this->db->get_first("SELECT borrower_id FROM mlcb_applications WHERE id = '$id'");
			
			 $data_for_mlcb=array();
			 $data_for_mlcb['last_os_principal']=empty($data['mlcb_last_os_principal'])?0:$data['mlcb_last_os_principal'];
			 $data_for_mlcb['last_datetime_request']=empty($data['mlcb_last_datetime_request'])?0:$data['mlcb_last_datetime_request'];
			 $data_for_mlcb['last_no_of_loans']=empty($data['mlcb_last_no_of_loans'])?0:$data['mlcb_last_no_of_loans'];
			  //print_r($data);print_r($data_for_mlcb);die();
			$a1_first_order_id=$this->db->get_first("SELECT a1_first_order_id FROM mlcb_applications WHERE id = '$mlcb_application_id'");
			//print "$a1_first_order_id==$order_id";die();
			if($a1_first_order_id==$order_id){  
				$mlcb_report->save_to_mlcb( $mlcb_application_id, $data_for_mlcb );
			 //$mlcb_report->save_to_borrower( $borrower_id, $data );
			}

			//(2016-08-08) Ryan: dump the file to server.
			file_put_contents($pdf_filename, base64_decode($oa->OrderReportRes->Res));
			file_put_contents($pdf_filename_2, base64_decode($oa->OrderReportRes->Res));
			
			/* everytime mlcb report is downloaded, save download time */
			$this->db->update_record("mlcb_applications", array('report_downloaded_at' => date('Y-m-d H:i:s')), "id = '$mlcb_application_id'");

			$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => 0, 'reference_id' => $mlcb_application_id, 'action' => 'get_mlcb_report_order', 'module' => 'mlcb_application', 'created_at' => date('Y-m-d H:i:s'), 'params' => json_encode($params_array)));

			$this->db->insert("mlcb_reports_downloaded", array('mlcb_application_id' => $mlcb_application_id, 'date' => date('Y-m-d H:i:s'), 'report_type' => $product_type, 'mode' => G('mode'), 'mlcb_order_id' => $order_id));
			
			load_helper("download");
			force_download("{$id}_MLCB_report.pdf", base64_decode($oa->OrderReportRes->Res));
		}

	}


	function get_order_report_list($mlcb_application_id, $product_type, $user_id, $order_id)
	{
		
		$result = $this->db->query("select * from mlcb_applications where id='$mlcb_application_id'") or die($sql);
		$r = mysqli_fetch_assoc($result);
		$product_type=$r['product_type'];
		if($r['a1_first_order_id']){
			$report_trigger_url = site_url("mlcb_application/get_order_report/$mlcb_application_id/$product_type/{$r['vt_user_id']}/{$r['a1_first_order_id']}");
			$message .= "Click to Download Order Report <a href='$report_trigger_url'>{$r['a1_first_order_id']} for {$r['uid']}/{$r['name']}</a><br />";
		}
		if($r['a2_first_order_id']){
			$report_trigger_url = site_url("mlcb_application/get_order_report/$mlcb_application_id/$product_type/{$r['vt_user_id']}/{$r['a2_first_order_id']}");
			$message .= "Click to Download Order Report <a href='$report_trigger_url'>{$r['a2_first_order_id']} for {$r['a2_uid']}/{$r['a2_name']}</a><br />";
		}
		if($r['a3_first_order_id']){
			$report_trigger_url = site_url("mlcb_application/get_order_report/$mlcb_application_id/$product_type/{$r['vt_user_id']}/{$r['a3_first_order_id']}");
			$message .= "Click to Download Order Report <a href='$report_trigger_url'>{$r['a3_first_order_id']} for {$r['a3_uid']}/{$r['a3_name']}</a><br />";
		}
		if($r['a4_first_order_id']){
			$report_trigger_url = site_url("mlcb_application/get_order_report/$mlcb_application_id/$product_type/{$r['vt_user_id']}/{$r['a4_first_order_id']}");
			$message .= "Click to Download Order Report <a href='$report_trigger_url'>{$r['a4_first_order_id']} for {$r['a4_uid']}/{$r['a4_name']}</a><br />";
		}
		if($r['a5_first_order_id']){
			$report_trigger_url = site_url("mlcb_application/get_order_report/$mlcb_application_id/$product_type/{$r['vt_user_id']}/{$r['a5_first_order_id']}");
			$message .= "Click to Download Order Report <a href='$report_trigger_url'>{$r['a5_first_order_id']} for {$r['a5_uid']}/{$r['a5_name']}</a><br />";
		}
		flash_message("success", $message);
		goback();
	}


	function reaccess_mlcb_report($id, $product_type)
	{
		$ApiKey = get_option('mlcb_api_key');
		$ApiSec = get_option('mlcb_api_secret');
		$registration_number = get_option("registration_number");

		//IF(idt.name = 'Singapore PR No', 'YES', 'NO') as SPR 
		$sql = 
		"SELECT 
		'$registration_number' as MLId, 
		ma.vt_user_id as UsrId, 
		'$ApiKey' as ApiKey, 
		'$ApiSec' as ApiSec, 
		
		ma.id as LonAppNo, 

		ma.uid as IDNo, 
		ma.name as IDNam, 
		idt.name as IDTyp, 
		c.dp_code as Nat, 

		ma.a2_uid as a2_IDNo, 
		ma.a2_name as a2_IDNam, 
		idt2.name as a2_IDTyp, 
		c2.dp_code as a2_Nat, 

		ma.a3_uid as a3_IDNo, 
		ma.a3_name as a3_IDNam, 
		idt3.name as a3_IDTyp, 
		c3.dp_code as a3_Nat
		
		FROM mlcb_applications ma 
		LEFT JOIN borrowers b ON ma.uid = b.uid 
		
		LEFT JOIN identification_types idt ON ma.identification_type_id = idt.id 
		LEFT JOIN countries c ON ma.country_id = c.id 

		LEFT JOIN identification_types idt2 ON ma.a2_identification_type_id = idt2.id 
		LEFT JOIN countries c2 ON ma.a2_country_id = c2.id 

		LEFT JOIN identification_types idt3 ON ma.a3_identification_type_id = idt3.id 
		LEFT JOIN countries c3 ON ma.a3_country_id = c3.id 
		
		WHERE ma.id = '$id'";
		// die($sql);
		$result = $this->db->query($sql) or die($sql);
		$r = mysqli_fetch_assoc($result);

		$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
		$r['LonAppNo'] = $mlcb_application_number_prefix.$r['LonAppNo'];

		$search = array("Singapore NRIC No", "Singapore PR No", "Foreign Identification Number", "Passport No.", "Others", "VISIT PASS", "Employment Pass", "Work Permit", "Unique Entity No");
		$replace = array("NRIC", "NRIC", "FINO", "PASS", "OPASS", "OPASS", "EMPL", "WORK", "UEN");

		$r['IDTyp'] = str_replace($search, $replace, $r['IDTyp']);
		$r['a2_IDTyp'] = str_replace($search, $replace, $r['a2_IDTyp']);
		$r['a3_IDTyp'] = str_replace($search, $replace, $r['a3_IDTyp']);

		// if($r['IDTyp'] == "Singapore NRIC No" || $r['IDTyp'] == "Singapore PR No")
		// 	$r['IDTyp'] = "NRIC";
		// else if($r['IDTyp'] == "Foreign Identification Number")
		// 	$r['IDTyp'] = "FINO";
		// else if($r['IDTyp'] == "Passport No.")
		// 	$r['IDTyp'] = "PASS";
		// else if($r['IDTyp'] == "Others" || $r['IDTyp'] == "VISIT PASS")
		// 	$r['IDTyp'] = "OPASS";
		// else if($r['IDTyp'] == "Employment Pass")
		// 	$r['IDTyp'] = "EMPL";
		// else if($r['IDTyp'] == "Work Permit")
		// 	$r['IDTyp'] = "WORK";
		// else if($r['IDTyp'] == "Unique Entity No")
		// 	$r['IDTyp'] = "UEN";

		$applicant_prefix = G('applicant_prefix');

		$request_data = array(
			'MLInf' => array(
				'MLId' => $r['MLId'],
				'UsrId' => $r['UsrId'],
				'ApiKey' => $r['ApiKey'],
				'ApiSec' => $r['ApiSec'],
			), 
			'ReqInf' => array(
				'ProCod' => $product_type,
				'LonAppNo' => $r['LonAppNo'],
				
				'IDNo' => $r[$applicant_prefix.'IDNo'],
				'IDTyp' => $r[$applicant_prefix.'IDTyp'],
				'IDNam' => $r[$applicant_prefix.'IDNam'],
				'Nat' => $r[$applicant_prefix.'Nat'],
			),   
		);

		$params['function'] = "ReAccessMLCBReport";
		$params['request_data'] = $request_data;

		// print_r($request_data);

		$params_array = $params;
		$params = http_build_query($params);

		$url = $this->url_decider(); 

		$output = $this->curl_execution($url, $params);
		// print_r($output);
		
		$oa = json_decode($output);
		// print_r($oa);
		// die();

		if(get_option("enable_mlcb_43"))
		{
			if($oa->ReAccessMLCBRes->Ord->OrdStt == "A")
			{
				$o = $oa->ReAccessMLCBRes->Ord;
				$report_trigger_url = site_url("mlcb_application/get_mlcb_report_43/$id/$product_type/{$r['UsrId']}/{$o->OrdId}?mode=reaccess");
				$message .= "Download <a href='$report_trigger_url'>{$o->PrdDes}</a><br />";

				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => 0, 'reference_id' => $id, 'action' => 'reaccess_mlcb_report', 'module' => 'mlcb_application', 'created_at' => date('Y-m-d H:i:s'), 'params' => json_encode($params_array)));

				flash_message("success", $message);
			}
			else
			{
				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => 'reaccess_mlcb_report', 'module' => 'mlcb_application', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $oa->ReAccessMLCBRes->Ord->Err, 'params' => json_encode($params_array)));

				flash_message("error", "{$oa->ReAccessMLCBRes->Ord->Err}");
				flash_message("info", print_r($request_data, true));
				flash_message("info", print_r($oa, true));
				flash_message("info", print_r($url, true));
				//goback();
			}
			goback();
		}
	}

	function get_details($id)
	{
		
		$id = $this->db->mres($id);
		$result = $this->db->query("SELECT * FROM mlcb_applications WHERE id = '$id'");
		if(mysqli_num_rows($result) == 1)
		{
			$r = mysqli_fetch_assoc($result);
			//added by Prashant
					//$uid='G2671152K';
					$uid=$r['uid'];
					$uid = trim($this->db->mres($uid));


					/* sarmila start modified for QV: Unit Number Auto Pop */
					
					$ctry_id = $r['AddCty_id'];
					$res_country = $this->db->query( "SELECT * FROM countries WHERE id = $ctry_id " );
					$r_cty = mysqli_fetch_assoc($res_country);
					$r['country'] = $r_cty['country'];

					$cr_ctry_id = $r['cr_AddCty_id'];
					$res_cr_country = $this->db->query( "SELECT * FROM countries WHERE id = $cr_ctry_id " );
					$r_cr_cty = mysqli_fetch_assoc($res_cr_country);
					$r['cr_country'] = $r_cr_cty['country'];

					$a2_ctry_id = $r['a2_AddCty_id'];
					$res_a2_country = $this->db->query( "SELECT * FROM countries WHERE id = $a2_ctry_id " );
					$r_res_cty = mysqli_fetch_assoc($res_a2_country);
					$r['a2_country'] = $r_res_cty['country'];

					$a3_ctry_id = $r['a3_AddCty_id'];
					$res_a3_country = $this->db->query( "SELECT * FROM countries WHERE id = $a3_ctry_id " );
					$r_res_cty = mysqli_fetch_assoc($res_a3_country);
					$r['a3_country'] = $r_res_cty['country'];

					/* sarmila end modified for QV: Unit Number Auto Pop */

					if($group == "corporate_borrower1") $borrower_type_id = "2";
					else $borrower_type_id = "1";
					
					$sql = "SELECT b.*, (SELECT SUM(d.amount - (SELECT IFNULL(SUM(r.principal), 0) FROM repayments r where disbursement_id = d.id AND cheque_dishonour !='1' AND r.deleted = 0)) FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b1 ON ap.borrower_id = b1.id WHERE b1.uid = b.uid AND ap.deleted = 0) as os_loan_amount, (SELECT COUNT(id) FROM applications ap WHERE borrower_id = b.id) as existing_loans FROM borrowers b WHERE uid = '$uid' AND borrower_type_id = '$borrower_type_id' ORDER BY id LIMIT 1";
					// die($sql);
					$query = $this->db->query($sql);
					if(mysqli_num_rows($query) == 1)
					{
						$b = mysqli_fetch_assoc($query);
						$b['dob'] = feeddate($b['dob']);
						$b['giro_approval_date'] = feeddate($b['giro_approval_date']);
						
						$sql = "SELECT reason FROM borrowers_rejected WHERE uid = '$uid'";
						$query = $this->db->query($sql);
						if(mysqli_num_rows($query) == 1)
						{
							$b1 = mysqli_fetch_assoc($query);
							$b['rejected'] = "1";
							$b['rejected_reason'] = $b1['reason'];
						}
						
					}else{
						$b='NOT_FOUND';
					}
					
				/* sarmila modified start for QV: Customer Photo */
				$sql = "SELECT bc.*, b.annual_income, b.pincode, b.hand_phone, b.work_phone, b.image FROM borrowers_corporate bc LEFT JOIN borrowers b ON bc.borrower_id = b.id WHERE bc.incorporation_number = '$uid' ORDER BY id DESC LIMIT 1";
				
				$query = $this->db->query($sql);
				if(mysqli_num_rows($query) == 1)
				{
					$b2 = mysqli_fetch_assoc($query);
					$r['cr_image'] = $b2['image'];

					/* sarmila modified start for get mailing address from borrowers table */
					if(get_option("lender_name") == 'FAST MONEY PTE. LTD')
					{
						$prefix = 'cr_';
						$r[$prefix.'AddBlk']=$b2['blk'];
						$r[$prefix.'AddStr']=$b2['street'];
						$r[$prefix.'AddBld']=$b2['building'];
						$r[$prefix.'AddPos']=$b2['pincode'];
						$r[$prefix.'AddUnt']=$b2['unit'];
					}
					/* sarmila modified end for get mailing address from borrowers table */

				}
				/* sarmila modified start for QV: Customer Photo */

			//4.8
				if(!empty($r['cr_ACRAPos'])){
					$r['cr_ACRAPos_id']=$this->db->get_first("SELECT id FROM acra_positions WHERE code = '".$r['cr_ACRAPos']."'");
				}
				if(!empty($r['a2_ACRAPos'])){
					$r['a2_ACRAPos_id']=$this->db->get_first("SELECT id FROM acra_positions WHERE code = '".$r['a2_ACRAPos']."'");
				}
				if(!empty($r['a3_ACRAPos'])){
					$r['a3_ACRAPos_id']=$this->db->get_first("SELECT id FROM acra_positions WHERE code = '".$r['a3_ACRAPos']."'");
				}

				if(!empty($r['specialisations_id'])){
					$r['specialisations_code']=$this->db->get_first("SELECT code FROM specialisations WHERE id = '".$r['specialisations_id']."'");
				}
				if(!empty($r['positions_id'])){
					$r['position_code']=$this->db->get_first("SELECT code FROM positions WHERE id = '".$r['positions_id']."'");
				}
				if(!empty($r['business_type'])){
					$r['business_type_id']=$this->db->get_first("SELECT id FROM business_type WHERE mlcb_code = '".$r['business_type']."'");
				}
				if(!empty($r['BthDat'])){
					
					$r['borrower1_dob']=feeddate($r['BthDat']);
					$r['BthDat']=$r['borrower1_dob'];
				}
				
				if(!empty($r['a2_specialisations_id'])){
					$r['a2_specialisations_code']=$this->db->get_first("SELECT code FROM specialisations WHERE id = '".$r['a2_specialisations_id']."'");
				}
				if(!empty($r['a2_positions_id'])){
					$r['a2_position_code']=$this->db->get_first("SELECT code FROM positions WHERE id = '".$r['a2_positions_id']."'");
				}
				if(!empty($r['a2_business_type'])){
					$r['a2_business_type_id']=$this->db->get_first("SELECT id FROM business_type WHERE mlcb_code = '".$r['a2_business_type']."'");
				}
				if(!empty($r['a2_BthDat'])){
					$r['a2_dob']=feeddate($r['a2_BthDat']);
					$r['a2_BthDat']=$r['a2_dob'];
				}
				
				if(!empty($r['a3_specialisations_id'])){
					$r['a3_specialisations_code']=$this->db->get_first("SELECT code FROM specialisations WHERE id = '".$r['a3_specialisations_id']."'");
				}
				if(!empty($r['a3_positions_id'])){
					$r['a3_position_code']=$this->db->get_first("SELECT code FROM positions WHERE id = '".$r['a3_positions_id']."'");
				}
				if(!empty($r['a3_business_type'])){
					$r['a3_business_type_id']=$this->db->get_first("SELECT id FROM business_type WHERE mlcb_code = '".$r['a3_business_type']."'");
				}
				if(!empty($r['a3_BthDat'])){
					$r['a3_dob']=feeddate($r['a3_BthDat']);
					$r['a3_BthDat']=$r['a3_dob'];
				}

				if(!empty($r['a4_specialisations_id'])){
					$r['a4_specialisations_code']=$this->db->get_first("SELECT code FROM specialisations WHERE id = '".$r['a4_specialisations_id']."'");
				}
				if(!empty($r['a4_positions_id'])){
					$r['a4_position_code']=$this->db->get_first("SELECT code FROM positions WHERE id = '".$r['a4_positions_id']."'");
				}
				if(!empty($r['a4_business_type'])){
					$r['a4_business_type_id']=$this->db->get_first("SELECT id FROM business_type WHERE mlcb_code = '".$r['a4_business_type']."'");
				}
				if(!empty($r['a4_BthDat'])){
					$r['a4_dob']=feeddate($r['a4_BthDat']);
					$r['a4_BthDat']=$r['a4_dob'];
				}
				if(!empty($r['a5_specialisations_id'])){
					$r['a5_specialisations_code']=$this->db->get_first("SELECT code FROM specialisations WHERE id = '".$r['a5_specialisations_id']."'");
				}
				if(!empty($r['a5_positions_id'])){
					$r['a5_position_code']=$this->db->get_first("SELECT code FROM positions WHERE id = '".$r['a5_positions_id']."'");
				}
				if(!empty($r['a5_business_type'])){
					$r['a5_business_type_id']=$this->db->get_first("SELECT id FROM business_type WHERE mlcb_code = '".$r['a5_business_type']."'");
				}
				if(!empty($r['a5_BthDat'])){
					$r['a5_dob']=feeddate($r['a5_BthDat']);
					$r['a5_BthDat']=$r['a5_dob'];
				}
				

				if(!empty($r['cr_specialisations_id'])){
					$r['cr_specialisations_code']=$this->db->get_first("SELECT code FROM specialisations WHERE id = '".$r['cr_specialisations_id']."'");
				}
				if(!empty($r['cr_positions_id'])){
					$r['cr_position_code']=$this->db->get_first("SELECT code FROM positions WHERE id = '".$r['cr_positions_id']."'");
				}
				if(!empty($r['cr_business_type'])){
					$r['cr_business_type_id']=$this->db->get_first("SELECT id FROM business_type WHERE mlcb_code = '".$r['cr_business_type']."'");
				}
				if(!empty($r['cr_BthDat'])){
					$r['cr_dob']=feeddate($r['cr_BthDat']);
					$r['cr_BthDat']=$r['cr_dob'];
				}
				$r['hand_phone']=$r['ConNo'];
				
				
				if(!empty($r['uid'])){
					$sql = "SELECT *  FROM borrowers  WHERE uid = '".$r['uid']."' order by id desc limit 1 ";
					$query = $this->db->query($sql);
					if(mysqli_num_rows($query) == 1)
					{
						$prefix="";
						$b = mysqli_fetch_assoc($query);
						$r[$prefix.'other_specialisation']=$b['other_specialisation'];
						$r[$prefix.'designation']=$b['designation'];
                                                       $r[$prefix.'bank_account_number']=$b['bank_account_number'];
						$r[$prefix.'nok_name']=$b['nok_name'];
						$r[$prefix.'nok_contact']=$b['nok_contact'];
						$r[$prefix.'nok_contact']=$b['nok_contact'];
						$r[$prefix.'nok_relation']=$b['nok_relation'];
						$r[$prefix.'remarks']=$b['remarks'];
						$r[$prefix.'borrower_remarks']=$b['borrower_remarks'];
						
						$r[$prefix.'giro_bank']=$b['giro_bank'];
						$r[$prefix.'giro_bank_id']=$b['giro_bank_id'];
						$r[$prefix.'giro_branch']=$b['giro_branch'];
						$r[$prefix.'giro_account_number']=$b['giro_account_number'];
						
						$r[$prefix.'giro_approval_date']=feeddate($b['giro_approval_date']);
						$r[$prefix.'dda_number']=$b['dda_number'];
						
						$r[$prefix.'work_phone']=empty($r[$prefix.'work_phone'])?$b['work_phone']:$r[$prefix.'work_phone'];
						$r[$prefix.'home_phone']=empty($r[$prefix.'home_phone'])?$b['home_phone']:$r[$prefix.'home_phone'];
						$r[$prefix.'hand_phone']=empty($r[$prefix.'hand_phone'])?$b['hand_phone']:$r[$prefix.'hand_phone'];
						$r[$prefix.'sms_phone']=$b['sms_phone'];
						//22-10-2019 by Prashant -> commented since email id added in mlcb form
						//$r[$prefix.'email']=$b['email'];

						$r[$prefix.'address2']=empty($b['address1b'])?$b['address2']:$b['address1b'];
						$r[$prefix.'address2'] = $b['address2'];
						//$r[$prefix.'address2']=$b['address1b'];
						/* sarmila modified start for QV: Customer Photo */
						$r[$prefix.'image']=$b['image'];
						/* sarmila modified end for QV: Customer Photo */

						/* sarmila modified start for get mailing address from borrowers table */
						if(get_option("lender_name") == 'FAST MONEY PTE. LTD')
						{
							$r[$prefix.'AddBlk']=$b['blk'];
							$r[$prefix.'AddStr']=$b['street'];
							$r[$prefix.'AddBld']=$b['building'];
							$r[$prefix.'AddPos']=$b['pincode'];
							$r[$prefix.'AddUnt']=$b['unit'];
						}
						/* sarmila modified end for get mailing address from borrowers table */

						$sql = "SELECT reason FROM borrowers_rejected WHERE uid = '".$r['uid']."'";
						$query = $this->db->query($sql);
						if(mysqli_num_rows($query) == 1)
						{
							$b1 = mysqli_fetch_assoc($query);
							$b[$prefix.'rejected'] = "1";
							$b[$prefix.'rejected_reason'] = $b1['reason'];
						}
					}
					
				}
				if(!empty($r['a2_uid'])){
					$sql = "SELECT *  FROM borrowers  WHERE uid = '".$r['a2_uid']."' ORDER BY id LIMIT 1";
					$query = $this->db->query($sql);
					if(mysqli_num_rows($query) == 1)
					{
						$prefix="a2_";
						$b = mysqli_fetch_assoc($query);
						$r[$prefix.'other_specialisation']=$b['other_specialisation'];
						$r[$prefix.'designation']=$b['designation'];
						$r[$prefix.'nok_name']=$b['nok_name'];
						$r[$prefix.'nok_contact']=$b['nok_contact'];
						$r[$prefix.'nok_contact']=$b['nok_contact'];
						$r[$prefix.'nok_relation']=$b['nok_relation'];
						$r[$prefix.'remarks']=$b['remarks'];
						$r[$prefix.'borrower_remarks']=$b['borrower_remarks'];
						
						$r[$prefix.'giro_bank']=$b['giro_bank'];
						$r[$prefix.'giro_bank_id']=$b['giro_bank_id'];
						$r[$prefix.'giro_branch']=$b['giro_branch'];
						$r[$prefix.'giro_account_number']=$b['giro_account_number'];
						
						$r[$prefix.'giro_approval_date']=feeddate($b['giro_approval_date']);
						$r[$prefix.'dda_number']=$b['dda_number'];
						
						$r[$prefix.'work_phone']=empty($r[$prefix.'work_phone'])?$b['work_phone']:$r[$prefix.'work_phone'];
						$r[$prefix.'home_phone']=empty($r[$prefix.'home_phone'])?$b['home_phone']:$r[$prefix.'home_phone'];
						$r[$prefix.'hand_phone']=empty($r[$prefix.'hand_phone'])?$b['hand_phone']:$r[$prefix.'hand_phone'];
						$r[$prefix.'sms_phone']=$b['sms_phone'];
						//22-10-2019 by Prashant -> commented since email id added in mlcb form
						//$r[$prefix.'email']=$b['email'];
						/* sarmila modified start for QV: Customer Photo */
						$r[$prefix.'image']=$b['image'];
						/* sarmila modified end for QV: Customer Photo */

						/* sarmila modified start for get mailing address from borrowers table */
						if(get_option("lender_name") == 'FAST MONEY PTE. LTD')
						{
							$r[$prefix.'AddBlk']=$b['blk'];
							$r[$prefix.'AddStr']=$b['street'];
							$r[$prefix.'AddBld']=$b['building'];
							$r[$prefix.'AddPos']=$b['pincode'];
							$r[$prefix.'AddUnt']=$b['unit'];
						}
						/* sarmila modified end for get mailing address from borrowers table */

						$sql = "SELECT reason FROM borrowers_rejected WHERE uid = '".$r['a2_uid']."'";
						$query = $this->db->query($sql);
						if(mysqli_num_rows($query) == 1)
						{
							$b1 = mysqli_fetch_assoc($query);
							$b[$prefix.'rejected'] = "1";
							$b[$prefix.'rejected_reason'] = $b1['reason'];
						}
					}
				}
				if(!empty($r['a3_uid'])){
					$sql = "SELECT *  FROM borrowers  WHERE uid = '".$r['a3_uid']."' ORDER BY id LIMIT 1";
					$query = $this->db->query($sql);
					if(mysqli_num_rows($query) == 1)
					{
						$prefix="a3_";
						$b = mysqli_fetch_assoc($query);
						$r[$prefix.'other_specialisation']=$b['other_specialisation'];
						$r[$prefix.'designation']=$b['designation'];
						$r[$prefix.'nok_name']=$b['nok_name'];
						$r[$prefix.'nok_contact']=$b['nok_contact'];
						$r[$prefix.'nok_contact']=$b['nok_contact'];
						$r[$prefix.'nok_relation']=$b['nok_relation'];
						$r[$prefix.'remarks']=$b['remarks'];
						$r[$prefix.'borrower_remarks']=$b['borrower_remarks'];
						
						$r[$prefix.'giro_bank']=$b['giro_bank'];
						$r[$prefix.'giro_bank_id']=$b['giro_bank_id'];
						$r[$prefix.'giro_branch']=$b['giro_branch'];
						$r[$prefix.'giro_account_number']=$b['giro_account_number'];
						
						$r[$prefix.'giro_approval_date']=feeddate($b['giro_approval_date']);
						$r[$prefix.'dda_number']=$b['dda_number'];
						
						$r[$prefix.'work_phone']=empty($r[$prefix.'work_phone'])?$b['work_phone']:$r[$prefix.'work_phone'];
						$r[$prefix.'home_phone']=empty($r[$prefix.'home_phone'])?$b['home_phone']:$r[$prefix.'home_phone'];
						$r[$prefix.'hand_phone']=empty($r[$prefix.'hand_phone'])?$b['hand_phone']:$r[$prefix.'hand_phone'];
						$r[$prefix.'sms_phone']=$b['sms_phone'];
						//22-10-2019 by Prashant -> commented since email id added in mlcb form
						//$r[$prefix.'email']=$b['email'];
						/* sarmila modified start for QV: Customer Photo */
						$r[$prefix.'image']=$b['image'];
						/* sarmila modified end for QV: Customer Photo */
						/* sarmila modified start for get mailing address from borrowers table */
						if(get_option("lender_name") == 'FAST MONEY PTE. LTD')
						{
							$r[$prefix.'AddBlk']=$b['blk'];
							$r[$prefix.'AddStr']=$b['street'];
							$r[$prefix.'AddBld']=$b['building'];
							$r[$prefix.'AddPos']=$b['pincode'];
							$r[$prefix.'AddUnt']=$b['unit'];
						}
						/* sarmila modified end for get mailing address from borrowers table */
						$sql = "SELECT reason FROM borrowers_rejected WHERE uid = '".$r['a3_uid']."'";
						$query = $this->db->query($sql);
						if(mysqli_num_rows($query) == 1)
						{
							$b1 = mysqli_fetch_assoc($query);
							$b[$prefix.'rejected'] = "1";
							$b[$prefix.'rejected_reason'] = $b1['reason'];
						}
					}
				}
				if(!empty($r['a4_uid'])){
					$sql = "SELECT *  FROM borrowers  WHERE uid = '".$r['a3_uid']."' ORDER BY id LIMIT 1";
					$query = $this->db->query($sql);
					if(mysqli_num_rows($query) == 1)
					{
						$prefix="a4_";
						$b = mysqli_fetch_assoc($query);
						$r[$prefix.'other_specialisation']=$b['other_specialisation'];
						$r[$prefix.'designation']=$b['designation'];
						$r[$prefix.'nok_name']=$b['nok_name'];
						$r[$prefix.'nok_contact']=$b['nok_contact'];
						$r[$prefix.'nok_contact']=$b['nok_contact'];
						$r[$prefix.'nok_relation']=$b['nok_relation'];
						$r[$prefix.'remarks']=$b['remarks'];
						$r[$prefix.'borrower_remarks']=$b['borrower_remarks'];
						
						$r[$prefix.'giro_bank']=$b['giro_bank'];
						$r[$prefix.'giro_bank_id']=$b['giro_bank_id'];
						$r[$prefix.'giro_branch']=$b['giro_branch'];
						$r[$prefix.'giro_account_number']=$b['giro_account_number'];
						
						$r[$prefix.'giro_approval_date']=feeddate($b['giro_approval_date']);
						$r[$prefix.'dda_number']=$b['dda_number'];
						
						$r[$prefix.'work_phone']=empty($r[$prefix.'work_phone'])?$b['work_phone']:$r[$prefix.'work_phone'];
						$r[$prefix.'home_phone']=empty($r[$prefix.'home_phone'])?$b['home_phone']:$r[$prefix.'home_phone'];
						$r[$prefix.'hand_phone']=empty($r[$prefix.'hand_phone'])?$b['hand_phone']:$r[$prefix.'hand_phone'];
						$r[$prefix.'sms_phone']=$b['sms_phone'];
						//22-10-2019 by Prashant -> commented since email id added in mlcb form
						//$r[$prefix.'email']=$b['email'];
						/* sarmila modified start for QV: Customer Photo */
						$r[$prefix.'image']=$b['image'];
						/* sarmila modified end for QV: Customer Photo */
						/* sarmila modified start for get mailing address from borrowers table */
						if(get_option("lender_name") == 'FAST MONEY PTE. LTD')
						{
							$r[$prefix.'AddBlk']=$b['blk'];
							$r[$prefix.'AddStr']=$b['street'];
							$r[$prefix.'AddBld']=$b['building'];
							$r[$prefix.'AddPos']=$b['pincode'];
							$r[$prefix.'AddUnt']=$b['unit'];
						}
						/* sarmila modified end for get mailing address from borrowers table */
						$sql = "SELECT reason FROM borrowers_rejected WHERE uid = '".$r['a3_uid']."'";
						$query = $this->db->query($sql);
						if(mysqli_num_rows($query) == 1)
						{
							$b1 = mysqli_fetch_assoc($query);
							$b[$prefix.'rejected'] = "1";
							$b[$prefix.'rejected_reason'] = $b1['reason'];
						}
					}
				}
				if(!empty($r['a5_uid'])){
					$sql = "SELECT *  FROM borrowers  WHERE uid = '".$r['a3_uid']."' ORDER BY id LIMIT 1";
					$query = $this->db->query($sql);
					if(mysqli_num_rows($query) == 1)
					{
						$prefix="a5_";
						$b = mysqli_fetch_assoc($query);
						$r[$prefix.'other_specialisation']=$b['other_specialisation'];
						$r[$prefix.'designation']=$b['designation'];
						$r[$prefix.'nok_name']=$b['nok_name'];
						$r[$prefix.'nok_contact']=$b['nok_contact'];
						$r[$prefix.'nok_contact']=$b['nok_contact'];
						$r[$prefix.'nok_relation']=$b['nok_relation'];
						$r[$prefix.'remarks']=$b['remarks'];
						$r[$prefix.'borrower_remarks']=$b['borrower_remarks'];
						
						$r[$prefix.'giro_bank']=$b['giro_bank'];
						$r[$prefix.'giro_bank_id']=$b['giro_bank_id'];
						$r[$prefix.'giro_branch']=$b['giro_branch'];
						$r[$prefix.'giro_account_number']=$b['giro_account_number'];
						
						$r[$prefix.'giro_approval_date']=feeddate($b['giro_approval_date']);
						$r[$prefix.'dda_number']=$b['dda_number'];
						
						$r[$prefix.'work_phone']=empty($r[$prefix.'work_phone'])?$b['work_phone']:$r[$prefix.'work_phone'];
						$r[$prefix.'home_phone']=empty($r[$prefix.'home_phone'])?$b['home_phone']:$r[$prefix.'home_phone'];
						$r[$prefix.'hand_phone']=empty($r[$prefix.'hand_phone'])?$b['hand_phone']:$r[$prefix.'hand_phone'];
						$r[$prefix.'sms_phone']=$b['sms_phone'];
						//22-10-2019 by Prashant -> commented since email id added in mlcb form
						//$r[$prefix.'email']=$b['email'];
						/* sarmila modified start for QV: Customer Photo */
						$r[$prefix.'image']=$b['image'];
						/* sarmila modified end for QV: Customer Photo */
						/* sarmila modified start for get mailing address from borrowers table */
						if(get_option("lender_name") == 'FAST MONEY PTE. LTD')
						{
							$r[$prefix.'AddBlk']=$b['blk'];
							$r[$prefix.'AddStr']=$b['street'];
							$r[$prefix.'AddBld']=$b['building'];
							$r[$prefix.'AddPos']=$b['pincode'];
							$r[$prefix.'AddUnt']=$b['unit'];
						}
						/* sarmila modified end for get mailing address from borrowers table */
						$sql = "SELECT reason FROM borrowers_rejected WHERE uid = '".$r['a3_uid']."'";
						$query = $this->db->query($sql);
						if(mysqli_num_rows($query) == 1)
						{
							$b1 = mysqli_fetch_assoc($query);
							$b[$prefix.'rejected'] = "1";
							$b[$prefix.'rejected_reason'] = $b1['reason'];
						}
					}
				}
				
				
				if(!empty($r['ConNo'])){
					$r['hand_phone']=$r['ConNo'];
				}
				if(!empty($r['a2_ConNo'])){
					$r['a2_hand_phone']=$r['a2_ConNo'];
				}
				if(!empty($r['a3_ConNo'])){
					$r['a3_hand_phone']=$r['a3_ConNo'];
					$r['a3_home_phone']=$r['a3_ConNo'];
				}
				if(!empty($r['a4_ConNo'])){
					$r['a4_hand_phone']=$r['a4_ConNo'];
					$r['a4_home_phone']=$r['a4_ConNo'];
				}
				if(!empty($r['a5_ConNo'])){
					$r['a5_hand_phone']=$r['a5_ConNo'];
					$r['a5_home_phone']=$r['a5_ConNo'];
				}
				
				if(!empty($r['home_phone'])){
					$r['home_phone']=$r['home_phone'];
				}
				if(!empty($r['a2_home_phone'])){
					$r['a2_home_phone']=$r['a2_home_phone'];
				}
				if(!empty($r['a3_home_phone'])){
					
					$r['a3_home_phone']=$r['a3_home_phone'];
				}
				if(!empty($r['a4_home_phone'])){
					$r['a4_home_phone']=$r['a4_home_phone'];
				}
				if(!empty($r['a5_home_phone'])){
					$r['a5_home_phone']=$r['a5_home_phone'];
				}
				
				if(!empty($r['business_phone'])){
					$r['work_phone']=$r['business_phone'];
				}
				if(!empty($r['a2_business_phone'])){
					$r['a2_work_phone']=$r['a2_business_phone'];
				}
				if(!empty($r['a3_business_phone'])){
					
					$r['a3_work_phone']=$r['a3_business_phone'];
				}
				if(!empty($r['a4_business_phone'])){
					$r['a4_work_phone']=$r['a4_business_phone'];
				}
				if(!empty($r['a5_business_phone'])){
					$r['a5_work_phone']=$r['a5_business_phone'];
				}
				if(!empty($r['cr_business_phone'])){
					$r['work_phone']=$r['cr_business_phone'];
				}
				



			//4.8 end	
			//$r['borrower1']=$b;
			//
			
			//print "<pre>";print_r($r);die();
			die(json_encode($r));
		}
	}


	function get_borrower_details_details($id)
	{
		$id = $this->db->mres($id);
		$result = $this->db->query("SELECT * FROM 
		borrowers b, 
		mlcb_applications m 
		WHERE m.uid = b.uid AND m.id = '$id'");
		if(mysqli_num_rows($result) == 1)
		{
			$r = mysqli_fetch_assoc($result);
			die(json_encode($r));
		}
	}

	//force delete will reject the MLCB even if loan exists. It's used by loan > delete to reject the MLCB first and then delete the loan.
	function reject_application($id, $goback = true, $flash='1', $force_delete = false)
	{
		$ids = count($_POST['id']) ? $_POST['id'] : array($id);
		if($this->get_id_from_args) $ids = array($id);
		
		$reason = P('reason');
		// $message = (P('reason') == "OTHERS" && P('message'))? P('message'): '';
		$message = P('message');
		$message = $this->db->mres($message);

		$reason2 = $this->db->mres(P('reason2'));
		$reason3 = $this->db->mres(P('reason3'));

		foreach($ids as $id)
		{
			$id = $this->db->mres($id);
			// $application_number = $this->db->get_first("SELECT application_number FROM mlcb_applications WHERE id = '$id'");
			$application_number = $id;

			//validate first
			$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE mlcb_application_id = '$id'");
			if($account_number && !$force_delete)
			{
				flash_message("error", "This application number has already been disbursed - $account_number. Cannot reject it.");
				continue;
			}
			$row = $this->db->get_first_row("SELECT downloaded, status FROM mlcb_applications WHERE id = '$id'");
			if($row['status'] == '1') 
			{
				if($flash) flash_message("error", "MLCB Application Number: $application_number. MLCB Application is rejected already.");
				continue;
			}
			if(!$row['downloaded'])
			{
				//if($flash) flash_message("error", "MLCB Application Number: $application_number. Unable to update status. Try downloading the report in MLCB Application page first.");
				//continue;
			}
			
			$rejected = false;
			//reason2 and 3 added on 12th may 2017 to support v4.3
			$dp_ref = $this->submit_rejection_to_mlcb($id, array('reason'=>$reason, 'other_reason'=>$message, 'reason2'=>$reason2, 'reason3'=>$reason3, 'action' => 'reject'), false, $flash);
			// flash_message("info", "dp_ref = $dp_ref");
			
			if($dp_ref && $this->db->query("UPDATE mlcb_applications SET status = '1', reason = '$reason', other_reason = '$message', reason2 = '$reason2', reason3 = '$reason3' where id = '$id'"))
			{
				if($flash) flash_message("success", "Application Number $application_number rejected successfully.");
				$rejected = true;
			}
			else
			{
				if($flash) flash_message("error", "Rejection for application number $application_number failed. " . $this->db->error_message());
			}
			
			// flash_message( "info", "SELECT * FROM mlcb_applications WHERE id = '$id'" );
			// flash_message( "info", print_r( $this->db->get_row("SELECT * FROM mlcb_applications WHERE id = '$id'") ) );
		}
		
		if($goback) 
			goback();
		else
			return $rejected;
		
	}
	
	function submit_rejection_to_mlcb($id, $data, $goback = "true", $flash='1')
	{
		$url = $this->url_decider(); 
		/*
		$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
		$url = "http://$mlcb_ip/dpapi/submit.php";
		
		if(get_option("enable_mlcb_direct_connection"))
			$url = site_url("dpapi/submit");
		*/
//print "<pre>";print_r($data);die();
//FCAPRH
//FCAOUT
//FCAINI
		$ApiKey = get_option('mlcb_api_key');
		$ApiSec = get_option('mlcb_api_secret');
		$registration_number = get_option("registration_number");
		//flash_message("info", "new proxy server");

		// ma.application_number as LonAppNo, 
		
		if(in_array($data['reason'], array('OTHDEE', 'OTHDWL'))) $data['reason'] = "OTHERS";
		$loan_reason = ($data['reason'] && $data['other_reason'])? ($data['reason'].' | '.$data['other_reason']): (($data['reason'])? $data['reason']: '');

		/* $disbursed_amount = $this->db->get_first("
			SELECT d.amount FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN mlcb_applications ma ON ma.id = d.mlcb_application_id 
			WHERE ma.id = '$id'
		"); */
		$disbursed_amount = "0";

		$sql = 
		"SELECT 
		'$registration_number' as MLId, 
		ma.vt_user_id as UsrId, 
		'$ApiKey' as ApiKey, 
		'$ApiSec' as ApiSec, 
		
		ma.id as LonAppNo, 
		'' as LonAgrNo, 
		'Rejected' as LonAppStt, 
		date_format(now(), '%d/%b/%Y') as LonAppDat, 
		lt.name as LonTyp, 
		lp.mlcb_code as LonPur, 
		'$loan_reason' as LonRsnRej, 
		'$disbursed_amount' as LonPriAmt, 
		ma.amount as LonReqAmt, 

		'MLBranch' as MLBrn, 
		'MLAddress' as MLAdd, 

		ma.a2_uid as a2_IDNo, 
		ma.a2_name as a2_IDNam,
		idt2.name as a2_IDTyp, 
		c2.dp_code as a2_Nat,
		
		ma.a3_uid as a3_IDNo, 
		ma.a3_name as a3_IDNam,
		idt3.name as a3_IDTyp, 
		c3.dp_code as a3_Nat,
		
		ma.cr_uid as cr_IDNo, 
		ma.cr_name as cr_IDNam,
		idt4.name as cr_IDTyp, 
		c4.dp_code as cr_Nat,
		
		ma.uid as IDNo, 
		ma.name as IDNam, 
		idt.name as IDTyp, 
		c.dp_code as Nat, 
			c.dp_code as AddCty, 
		IF(idt.name = 'Singapore PR No', 'YES', 'NO') as SPR, 
		ROUND(ma.monthly_income, 2) as IncMon, 
		ma.past_6m_income as IncPas6Mon, 
		ma.property_ownership as ProOwn 
		
		
		FROM mlcb_applications ma 
		LEFT JOIN borrowers b ON ma.uid = b.uid 
		LEFT JOIN identification_types idt ON ma.identification_type_id = idt.id 
		LEFT JOIN identification_types idt2 ON ma.a2_identification_type_id = idt2.id 
		LEFT JOIN identification_types idt3 ON ma.a3_identification_type_id = idt3.id 
		LEFT JOIN identification_types idt4 ON ma.cr_identification_type_id = idt4.id 
		
		LEFT JOIN loan_types lt ON ma.loan_type_id = lt.id 
		LEFT JOIN countries c ON ma.country_id = c.id 
		LEFT JOIN countries c2 ON ma.a2_country_id = c2.id 
		LEFT JOIN countries c3 ON ma.a3_country_id = c3.id 
		LEFT JOIN countries c4 ON ma.cr_country_id = c4.id 
		
		LEFT JOIN loan_purposes lp ON ma.loan_purpose_id = lp.id 

		WHERE ma.id = '$id'";
		// die($sql);
		$result = $this->db->query($sql) or die($sql);
		$r = mysqli_fetch_assoc($result);
		//echo '<pre>mlcb data' , print_r($r,true),'</pre>'; //die;

		$r['LonAppNo'] = get_option("mlcb_application_number_prefix").$r['LonAppNo'];

		$r['MLAdd'] = get_option("address1");
		$r['MLAdd'] = str_replace("\n", ". ", $r['MLAdd']);
		//die($r['MLAdd']);

		if($r['IDTyp'] == "Singapore NRIC No" || $r['IDTyp'] == "Singapore PR No")
			$r['IDTyp'] = "NRIC";
		else if($r['IDTyp'] == "Foreign Identification Number")
			$r['IDTyp'] = "FINO";
		else if($r['IDTyp'] == "Passport No.")
			$r['IDTyp'] = "PASS";
		else if($r['IDTyp'] == "Others" || $r['IDTyp'] == "VISIT PASS")
			$r['IDTyp'] = "OPASS";
		else if($r['IDTyp'] == "Unique Entity No")
		{
			$r['IDTyp'] = "UEN";
			$r['SPR'] = "";
			$r['IncMon'] = "0";
			$r['IncPas6Mon'] = "0";
			$r['ProOwn'] = "";
		}
		if($r['cr_IDTyp'] == "Singapore NRIC No" || $r['cr_IDTyp'] == "Singapore PR No")
			$r['cr_IDTyp'] = "NRIC";
		else if($r['cr_IDTyp'] == "Foreign Identification Number")
			$r['cr_IDTyp'] = "FINO";
		else if($r['cr_IDTyp'] == "Passport No.")
			$r['cr_IDTyp'] = "PASS";
		else if($r['cr_IDTyp'] == "Others" || $r['cr_IDTyp'] == "VISIT PASS")
			$r['cr_IDTyp'] = "OPASS";
		else if($r['cr_IDTyp'] == "Unique Entity No")
		{
			$r['cr_IDTyp'] = "UEN";
			$r['SPR'] = "";
			$r['IncMon'] = "0";
			$r['IncPas6Mon'] = "0";
			$r['ProOwn'] = "";
		}
		if($r['a2_IDTyp'] == "Singapore NRIC No" || $r['a2_IDTyp'] == "Singapore PR No")
			$r['a2_IDTyp'] = "NRIC";
		else if($r['a2_IDTyp'] == "Foreign Identification Number")
			$r['a2_IDTyp'] = "FINO";
		else if($r['a2_IDTyp'] == "Passport No.")
			$r['a2_IDTyp'] = "PASS";
		else if($r['a2_IDTyp'] == "Others" || $r['a2_IDTyp'] == "VISIT PASS")
			$r['a2_IDTyp'] = "OPASS";
		else if($r['a2_IDTyp'] == "Unique Entity No")
		{
			$r['a2_IDTyp'] = "UEN";
			$r['SPR'] = "";
			$r['IncMon'] = "0";
			$r['IncPas6Mon'] = "0";
			$r['ProOwn'] = "";
		}
		if($r['a3_IDTyp'] == "Singapore NRIC No" || $r['a3_IDTyp'] == "Singapore PR No")
			$r['a3_IDTyp'] = "NRIC";
		else if($r['a3_IDTyp'] == "Foreign Identification Number")
			$r['a3_IDTyp'] = "FINO";
		else if($r['a3_IDTyp'] == "Passport No.")
			$r['a3_IDTyp'] = "PASS";
		else if($r['a3_IDTyp'] == "Others" || $r['a3_IDTyp'] == "VISIT PASS")
			$r['a3_IDTyp'] = "OPASS";
		else if($r['a3_IDTyp'] == "Unique Entity No")
		{
			$r['a3_IDTyp'] = "UEN";
			$r['SPR'] = "";
			$r['IncMon'] = "0";
			$r['IncPas6Mon'] = "0";
			$r['ProOwn'] = "";
		}

		
		$a1=array(
					'IDNo' => $r['IDNo'],
					'IDTyp' => $r['IDTyp'],
					'Nat' => $r['Nat'],
				);
		
		$request_data = array(
			'MLInf' => array(
				'MLId' => $r['MLId'],
				'UsrId' => $r['UsrId'],
				'ApiKey' => $r['ApiKey'],
				'ApiSec' => $r['ApiSec'],
			), 
			'RejLonInf' => array(
				'LonAppNo' => $r['LonAppNo'],
			), 
			'RejAppInfs' => array(
				'RejAppInf' => array(), 
			)
		);
		$request_data['RejAppInfs']['RejAppInf'][]=$a1;
		if($r['cr_IDNo']!=''){
			$request_data['RejAppInfs']['RejAppInf'][]=array(
					'IDNo' => $r['cr_IDNo'],
					'IDTyp' => $r['cr_IDTyp'],
					'Nat' => $r['cr_Nat'],
				);
		}
		
		if($r['a2_IDNo']!=''){
			$request_data['RejAppInfs']['RejAppInf'][]=array(
					'IDNo' => $r['a2_IDNo'],
					'IDTyp' => $r['a2_IDTyp'],
					'Nat' => $r['a2_Nat'],
				);
		}
		
		if($r['a3_IDNo']!=''){
			$request_data['RejAppInfs']['RejAppInf'][]=array(
					'IDNo' => $r['a3_IDNo'],
					'IDTyp' => $r['a3_IDTyp'],
					'Nat' => $r['a3_Nat'],
				);
		}
		
		//if reject process
		if($data['action'] && $data['action'] == 'reject')
		{
			//$request_data['LonInf']['LonPayAmt'] = "0";
			// $request_data['LonInf']['LonPayAmt'] = "$disbursed_amount";

			if(get_option("enable_mlcb_43"))
			{
				unset($request_data['RejLonInf']['LonRsnRej']);
				
				if($data['reason'])
					$request_data['RejLonInf']['LonRejRsns'][] = array('RejRsn' => $data['reason']);
				if($data['reason2'])
					$request_data['RejLonInf']['LonRejRsns'][] = array('RejRsn' => $data['reason2']);
				if($data['reason2'])
					$request_data['RejLonInf']['LonRejRsns'][] = array('RejRsn' => $data['reason3']);

				// $request_data['LonInf']['RejRsn'] = $data['other_reason'];
			}
		}
			
		
		//if reject process
		/* if($data['action'] && $data['action'] == 'reject') {
			$ps_total_amount = $this->db->get_first("SELECT IFNULL(SUM(ps.amount), 0) FROM payment_schedule ps LEFT JOIN disbursements d ON d.id=ps.disbursement_id WHERE d.mlcb_application_id='$id'");
			$request_data['LonInf']['LonPayAmt'] ="$ps_total_amount";
		} */

		//print "<pre>";print_r($request_data);
		//$params['function'] = "SubmitLoanApplication";
		$params['function'] = "SubmitRejectedLoan";
		$params['request_data'] = $request_data;
		
		$params_array = $params;
		// print_r($params_array);
		// die();
		$params = http_build_query($params);

		$output = $this->curl_execution($url, $params);

		//print "<pre>"; print_r($output);die();
		
		
		$error = ($output === false)? curl_error($c): '';
		curl_close($c);
		// die("asd");
		$dp_ref = 0;
		if($error) 
		{
			if($flash) flash_message("error", $error);
			$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => 'reject', 'module' => 'mlcb_application', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $error, 'params' => json_encode($params_array)));
		}
		else
		{
			$oa = json_decode($output);
			//print_r($oa);die();
			// flash_message("info", '<pre>'.$output.'</pre>');
			// flash_message("info", '<pre>'.print_r($oa, true).'</pre>');
			if($oa->SubRejLonAppRes->Stt == "Failed")
			{
				//flash_message("error", "$output<br /><br />MLId: ".$oa->SubLonAppRes->MLId." - "."LonAppNo: ".$oa->SubLonAppRes->LonAppNo." - "."Error: ".$oa->SubLonAppRes->Err);
				//$message = "";
				// if($oa->SubLonAppRes->LonAppNo)
				// 	$message .= "LonAppNo: ".$oa->SubLonAppRes->LonAppNo;
				if($oa->SubRejLonAppRes->Err == "LonAppNo is mandatory.")
					$message = "LonAppNo is mandatory for every loan. Please create a MLCB loan application first and generate a report for it.";
				else if($oa->SubRejLonAppRes->Err == "LonAppNo is invalid.")
					$message = "LonAppNo: ".$oa->SubRejLonAppRes->LonAppNo." is invalid. Try downloading the report in MLCB Application page first.";
				else
					$message = $oa->SubRejLonAppRes->Err;

				if($flash) flash_message("error", $message);
				// flash_message("info", "Params sent: <br /><br />".print_r($request_data, true));
				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => 'reject', 'module' => 'mlcb_application', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
			}
			/* (2016-02-25)Ryan: 
			Some unexpected errors go here. 
			Resolves the issue where the system displays success mlcb submission when $oa is null because the $output returns an invalid json string.
			Based on my test, all issues are related to SOAP-ERROR so the code below will filter the string to get only the soap error message part.
			But added also a condition to get the first 497 characters of a long string $output value if $output is not related to soap error.
			*/
			elseif(!$oa)
			{
				if(strpos($output, 'SOAP-ERROR') !== false)
				{ 
					$start = strpos($output, 'SOAP-ERROR'); 
					$length = strpos($output, '"', $start) - $start; 
					$message = substr($output, $start, $length);
				}
				else
				{
					$message = substr($output, 0, 497) . '...';
				}
				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => 'reject', 'module' => 'mlcb_application', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
			}
			else
			{
				if($flash) flash_message("success", "Submission to MLCB successful. Ref no.: " . $oa->SubRejLonAppRes->DPRef);
				$dp_ref = ($oa->SubRejLonAppRes->DPRef)? $oa->SubRejLonAppRes->DPRef:  0;
				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => $dp_ref, 'reference_id' => $id, 'action' => 'reject', 'module' => 'mlcb_application', 'created_at' => date('Y-m-d H:i:s'), 'params' => json_encode($params_array)));
			}
		}
				

		if($goback)
			goback();
		
		return $dp_ref;
	}
	
	function set_read_service_agreement()
	{
		$user_id = get_userid();
		set_option("read_service_agreement_user$user_id", '1');
		die('1');
	}
	
	function download_existing_report($id, $check_only = false)
	{
		$ma_id = $id;
		
		/* prepare directory */
		$dirname = HOMEPATH . "/files/mlcb_reports";
		
		/* create the folder first */
		if(!file_exists($dirname)) mkdir($dirname, 0777);
		
		/* get the pdf files */
		$pdf_to_download = '';
		foreach(glob("$dirname/*-mlcb_report-ma{$ma_id}.pdf") as $filename) 
		{
			/* prepare the latest file to download */
			if(!$pdf_to_download) 
				$pdf_to_download = $filename;
			elseif(filemtime($filename) > filemtime($pdf_to_download)) 
				$pdf_to_download = $filename;
		}
		
		/* if check the file only, then do not continue downloading */
		if($check_only)
		{
			if($pdf_to_download)
			{
				/* in here, this means a pdf file is existing */
				die(json_encode(array('exists' => true)));
			}
			else
			{
				/* we don't get any pdf file so the file isn't existing */
				die(json_encode(array('exists' => false)));
			}
		}

		if($pdf_to_download)
		{
			/* download now */
			load_helper("download");
			force_download("{$ma_id}_MLCB_report.pdf", file_get_contents($pdf_to_download));
		}
		else
		{
			flash_message("error", "Failed. There is no file to download.");
		}
		goback();
	}
	
	function download_existing_report_all($id, $check_only = false)
	{
		$ma_id = $id;
		
		/* prepare directory */
		$dirname = HOMEPATH . "/files/mlcb_reports";
		$zip_path = HOMEPATH . "/files/mlcb_reports/{$id}.zip";
		
		/* create the folder first */
		if(!file_exists($dirname)) mkdir($dirname, 0777);
		
		/* get the pdf files */
		$pdf_to_download = array();
		foreach(glob("$dirname/*-mlcb_report-ma{$ma_id}_*.pdf") as $filename) 
		{
			$pdf_to_download[] = $filename;
		}
		//print "<pre>"; print_r($pdf_to_download);die();
		
		

		if(count($pdf_to_download))
		{
			/*
			$dest_dir=$dirname.'/'.$id;
			if(!file_exists($dirname.'/'.$id)){
				mkdir($dirname.'/'.$id,0777);
			}
			chmod($dirname.'/'.$id,0777);
			foreach($pdf_to_download as $key=>$value){
				copy($value, $dest_dir.'/'.basename($value));
			}
			*/
			/* download now */
			load_helper("download");
			load_helper('archive');
			
			zip_compress($pdf_to_download, $zip_path);
			force_download("{$id}_MLCB_report.zip", file_get_contents($zip_path));
		}
		else
		{
			flash_message("error", "Failed. There is no file to download.");
		}
		goback();
	}
	
	/* 
	function reject_application_old($id)
	{ 
		$ids = count($_POST['id']) ? $_POST['id'] : array($id);
		foreach($ids as $id)
		{
			$id = $this->db->mres($id);
			$application_number = $this->db->get_first("SELECT application_number FROM mlcb_applications WHERE id = '$id'");

			$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE mlcb_application_id = '$id'");
			if($account_number)
			{
				flash_message("error", "This application number has already been disbursed - $account_number. Cannot reject it.");
				goback();
			}
			
			if($this->db->query("UPDATE mlcb_applications SET status = '1' where id = '$id'"))
			{
				flash_message("success", "Application Number $application_number rejected successfully.");
			}
			else
			{
				flash_message("error", "Rejection for application number $application_number failed: . ".$this->db->error_message());
			}
			goback();
		}
	}
	*/
	
	function get_applicant_details($uid, $group)
	{

		if(get_option('fast_money_online_application')) { 

			$sql = "SELECT * FROM mlcb_applications WHERE (uid = '$uid' OR cr_uid= '$uid' OR a2_uid= '$uid' OR a3_uid= '$uid' OR a4_uid= '$uid' OR a5_uid= '$uid') AND created_on >='2018-11-30' ORDER BY id DESC LIMIT 1";
		
			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$r['mlcb'] = 1;
			
				$r['BthDat'] = feeddate($r['BthDat']);
				$r['a2_BthDat'] = feeddate($r['a2_BthDat']);
				$r['a3_BthDat'] = feeddate($r['a3_BthDat']);
				$r['cr_BthDat'] = feeddate($r['cr_BthDat']);

				//$r['AddCty_id'] = 1;
				//$r['ConCtyCode'] = 65;
			
				//$r['a2_AddCty_id'] = 1;
				//$r['a2_ConCtyCode'] = 65;
			
				//$r['a3_AddCty_id'] = 1;
				//$r['a3_ConCtyCode'] = 65;
			
				//$r['cr_AddCty_id'] = 1;
				//$r['cr_ConCtyCode'] = 65;
			
				if(strtolower($r['uid'])==strtolower($uid)){
					$data = array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 2, 1) != "_")
						{
							$data[$k]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");

						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['cr_uid'])==strtolower($uid)){
					$data=array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "cr_")
						{
							$data[str_replace('cr_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['a2_uid'])==strtolower($uid)){
					$data=array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a2_")
						{
							$data[str_replace('a2_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['a3_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a3_")
						{
							$data[str_replace('a3_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
				if(strtolower($r['a4_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a4_")
						{
							$data[str_replace('a4_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
				if(strtolower($r['a5_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a5_")
						{
							$data[str_replace('a5_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
			} 

			$sql = "SELECT *, upper(name) as name, dob as BthDat, upper(company) as CurEmp, upper(blk) as AddBlk, upper(street) as AddStr, upper(unit) as AddUnt, upper(building) as AddBld, upper(pincode) as AddPos, upper(address1) as AddFul, country_id as AddCty_id,sms_phone as ConNo, gender as Gen FROM borrowers_onlineapps WHERE uid = '$uid'  ORDER BY id DESC LIMIT 1";

			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 0)
			{
				$sql = "SELECT *, upper(name) as name, dob as BthDat, upper(company) as CurEmp, upper(blk) as AddBlk, upper(street) as AddStr, upper(unit) as AddUnt, upper(building) as AddBld, postal as AddPos,postal1 as AdPos1,upper(street1) as AddStr1, upper(unit1) as AddUnt1, upper(building1) as AddBld1,upper(blk1) as AddBlk1, upper(address1) as AddFul, country_id as AddCty_id, hand_phone as ConNo, gender as Gen,annual_income as AnnualIncome,position_code as positions_id,specialisation_code as specialisations_id, appl.amount as LoanReqAmt,appl.new_surety_id as sr_id FROM borrowers as borr LEFT JOIN applications as appl on appl.borrower_id = borr.id WHERE borr.uid = '$uid'  ORDER BY borr.id DESC LIMIT 1";




			}

			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$data = array();

				if(!empty($r['acra_pos_id'])){
					$r['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r['acra_pos_id']."'");
				}

				$r['property_ownership'] = $r['residential_type'];

				if(empty($r['AddPos'])) { $r['AddPos'] = $r['AdPos1']; }
				if(empty($r['AddStr'])) { $r['AddStr'] = $r['AddStr1']; }
				if(empty($r['AddUnt'])) { $r['AddUnt'] = $r['AddUnt1']; }
				if(empty($r['AddBld'])) { $r['AddBld'] = $r['AddBld1']; }
				if(empty($r['AddBlk'])) { $r['AddBlk'] = $r['AddBlk1']; }
				
				if (array_key_exists("next_of_kin",$r))
  				{
  					if($r['next_of_kin'] == "Guarantor's Particulars")
  					{
  						$r['a2_name'] = strtoupper($r['nok_name']);
  						$r['a2_uid'] = strtoupper($r['nok_uid']);
  						$r['a2_BthDat'] = feeddate($r['nok_dob']);
  						$r['a2_CurEmp'] = strtoupper($r['nok_company']);
  						$r['a2_AddUnt'] = strtoupper($r['nok_unit_address']);
  						$r['a2_AddPos'] = $r['nok_postal'];
  						$r['a2_AddFul'] = strtoupper($r['nok_block_address']);
  						$r['a2_country_id'] = $r['country_id_2'];
  						$r['a2_ConNo'] = $r['nok_sms_phone'];

  						$r['a2_property_ownership'] = $r['nok_residential_type'];
  						
  					} 
  				} else {
  					if($r['sr_id'] != '0' && $r['sr_id'] != '') 
					{
						$s_sql = "SELECT *,identification_type_id as a2_identification_type_id, name as a2_name, dob as a2_BthDat, company as a2_CurEmp, blk as a2_AddBlk, street as a2_AddStr, unit as a2_AddUnt, building as a2_AddBld, postal as a2_AddPos, postal1 as a2_AdPos1, street1 as a2_AddStr1, unit1 as a2_AddUnt1, building1 as a2_AddBld1, blk1 as a2_AddBlk1, address1 as a2_AddFul, country_id as a2_country_id, hand_phone as a2_ConNo, gender as a2_Gen, annual_income as a2_annual_income, appl.amount as a2_amount,borr.uid as a2_uid FROM borrowers as borr LEFT JOIN applications as appl on borr.id = appl.new_surety_id WHERE borr.id = ".$r['sr_id']." ORDER BY borr.id DESC LIMIT 1";

						$s_query = $this->db->query($s_sql);

						if(mysqli_num_rows($s_query) == 1)
						{
							$r1 = mysqli_fetch_assoc($s_query);
							$r['mlcb'] = 0;
							$data = array();

							if(!empty($r1['acra_pos_id'])){
								$r1['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r1['acra_pos_id']."'");
							}
				
							if(!empty($r1['specialisation_code'])){
								$r1['a2_specialisations_id']=$this->db->get_first("SELECT id FROM specialisations WHERE id = '".$r1['specialisation_code']."'");
							}

							if(!empty($r1['position_code'])){
								$r1['a2_positions_id']=$this->db->get_first("SELECT id FROM positions WHERE id = '".$r1['position_code']."'");
							}

							if(empty($r1['a2_AddPos'])) { $r1['a2_AddPos'] = $r1['a2_AdPos1']; }
							if(empty($r1['a2_AddStr'])) { $r1['a2_AddStr'] = $r1['a2_AddStr1']; }
							if(empty($r1['a2_AddUnt'])) { $r1['a2_AddUnt'] = $r1['a2_AddUnt1']; }
							if(empty($r1['a2_AddBld'])) { $r1['a2_AddBld'] = $r1['a2_AddBld1']; }
							if(empty($r1['a2_AddBlk'])) { $r1['a2_AddBlk'] = $r1['a2_AddBlk1']; }
							$r1['a2_BthDat'] = feeddate($r1['a2_BthDat']);

							$data = $r1;
						}
					}
  				}

				$r['mlcb'] = 0;
				
				if(!empty($r['acra_pos_id'])) {
					$r['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r['acra_pos_id']."'");
				}
				
				if(!empty($r['specialisation_code'])) {
					$r['specialisations_id']=$this->db->get_first("SELECT id FROM specialisations WHERE code = '".$r['specialisation_code']."'");
				}

				if(!empty($r['position_code'])){
					$r['positions_id']=$this->db->get_first("SELECT id FROM positions WHERE code = '".$r['position_code']."'");
				}
				
				foreach($r as $k=>$v)
				{
					$data[str_replace('a3_','',$k)]=$v;
				}
				$data['BthDat'] = feeddate($r['BthDat']);
				//$data['AddCty_id'] = 1;
				//$data['ConCtyCode'] = 65;
			
				print json_encode($data);
				die();
			}
		}	

		if(get_option('online_application_bugis')) { 

			$sql = "SELECT * FROM mlcb_applications WHERE (uid = '$uid' OR cr_uid= '$uid' OR a2_uid= '$uid' OR a3_uid= '$uid' OR a4_uid= '$uid' OR a5_uid= '$uid') AND created_on >='2018-11-30' ORDER BY id DESC LIMIT 1";
		
			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$r['mlcb'] = 1;
			
				$r['BthDat'] = feeddate($r['BthDat']);
				$r['a2_BthDat'] = feeddate($r['a2_BthDat']);
				$r['a3_BthDat'] = feeddate($r['a3_BthDat']);
				$r['cr_BthDat'] = feeddate($r['cr_BthDat']);

				//$r['AddCty_id'] = 1;
				//$r['ConCtyCode'] = 65;
			
				//$r['a2_AddCty_id'] = 1;
				//$r['a2_ConCtyCode'] = 65;
			
				//$r['a3_AddCty_id'] = 1;
				//$r['a3_ConCtyCode'] = 65;
			
				//$r['cr_AddCty_id'] = 1;
				//$r['cr_ConCtyCode'] = 65;
			
				if(strtolower($r['uid'])==strtolower($uid)){
					$data = array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 2, 1) != "_")
						{
							$data[$k]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");

						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['cr_uid'])==strtolower($uid)){
					$data=array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "cr_")
						{
							$data[str_replace('cr_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['a2_uid'])==strtolower($uid)){
					$data=array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a2_")
						{
							$data[str_replace('a2_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['a3_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a3_")
						{
							$data[str_replace('a3_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
				if(strtolower($r['a4_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a4_")
						{
							$data[str_replace('a4_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
				if(strtolower($r['a5_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a5_")
						{
							$data[str_replace('a5_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
			} 

			$sql = "SELECT *, upper(name) as name, dob as BthDat, upper(company) as CurEmp, upper(blk) as AddBlk, upper(street) as AddStr, upper(unit_address) as AddUnt, upper(building) as AddBld, upper(pincode) as AddPos, upper(block_address) as AddFul, country_id as AddCty_id,amount,sms_phone as ConNo, gender as Gen FROM borrowers_bugis WHERE uid = '$uid'  ORDER BY id DESC LIMIT 1";

			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 0)
			{
				$sql = "SELECT *, upper(name) as name, dob as BthDat, upper(company) as CurEmp, upper(blk) as AddBlk, upper(street) as AddStr, upper(unit) as AddUnt, upper(building) as AddBld, postal as AddPos,postal1 as AdPos1,upper(street1) as AddStr1, upper(unit1) as AddUnt1, upper(building1) as AddBld1,upper(blk1) as AddBlk1, upper(address1) as AddFul, country_id as AddCty_id, hand_phone as ConNo, gender as Gen,annual_income as AnnualIncome,position_code as positions_id,specialisation_code as specialisations_id, appl.amount as LoanReqAmt,appl.new_surety_id as sr_id FROM borrowers as borr LEFT JOIN applications as appl on appl.borrower_id = borr.id WHERE borr.uid = '$uid'  ORDER BY borr.id DESC LIMIT 1";




			}

			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$data = array();

				if(!empty($r['acra_pos_id'])){
					$r['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r['acra_pos_id']."'");
				}

				$r['property_ownership'] = $r['residential_type'];

				if(empty($r['AddPos'])) { $r['AddPos'] = $r['AdPos1']; }
				if(empty($r['AddStr'])) { $r['AddStr'] = $r['AddStr1']; }
				if(empty($r['AddUnt'])) { $r['AddUnt'] = $r['AddUnt1']; }
				if(empty($r['AddBld'])) { $r['AddBld'] = $r['AddBld1']; }
				if(empty($r['AddBlk'])) { $r['AddBlk'] = $r['AddBlk1']; }
				
				if (array_key_exists("next_of_kin",$r))
  				{
  					if($r['next_of_kin'] == "Guarantor's Particulars")
  					{
  						$r['a2_name'] = strtoupper($r['nok_name']);
  						$r['a2_uid'] = strtoupper($r['nok_uid']);
  						$r['a2_BthDat'] = feeddate($r['nok_dob']);
  						$r['a2_CurEmp'] = strtoupper($r['nok_company']);
  						$r['a2_AddUnt'] = strtoupper($r['nok_unit_address']);
  						$r['a2_AddPos'] = $r['nok_postal'];
  						$r['a2_AddFul'] = strtoupper($r['nok_block_address']);
  						$r['a2_country_id'] = $r['country_id_2'];
  						$r['a2_ConNo'] = $r['nok_sms_phone'];

  						$r['a2_property_ownership'] = $r['nok_residential_type'];
  						
  					} 
  				} else {
  					if($r['sr_id'] != '0' && $r['sr_id'] != '') 
					{
						$s_sql = "SELECT *,identification_type_id as a2_identification_type_id, name as a2_name, dob as a2_BthDat, company as a2_CurEmp, blk as a2_AddBlk, street as a2_AddStr, unit as a2_AddUnt, building as a2_AddBld, postal as a2_AddPos, postal1 as a2_AdPos1, street1 as a2_AddStr1, unit1 as a2_AddUnt1, building1 as a2_AddBld1, blk1 as a2_AddBlk1, address1 as a2_AddFul, country_id as a2_country_id, hand_phone as a2_ConNo, gender as a2_Gen, annual_income as a2_annual_income, appl.amount as a2_amount,borr.uid as a2_uid FROM borrowers as borr LEFT JOIN applications as appl on borr.id = appl.new_surety_id WHERE borr.id = ".$r['sr_id']." ORDER BY borr.id DESC LIMIT 1";

						$s_query = $this->db->query($s_sql);

						if(mysqli_num_rows($s_query) == 1)
						{
							$r1 = mysqli_fetch_assoc($s_query);
							$r['mlcb'] = 0;
							$data = array();

							if(!empty($r1['acra_pos_id'])){
								$r1['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r1['acra_pos_id']."'");
							}
				
							if(!empty($r1['specialisation_code'])){
								$r1['a2_specialisations_id']=$this->db->get_first("SELECT id FROM specialisations WHERE id = '".$r1['specialisation_code']."'");
							}

							if(!empty($r1['position_code'])){
								$r1['a2_positions_id']=$this->db->get_first("SELECT id FROM positions WHERE id = '".$r1['position_code']."'");
							}

							if(empty($r1['a2_AddPos'])) { $r1['a2_AddPos'] = $r1['a2_AdPos1']; }
							if(empty($r1['a2_AddStr'])) { $r1['a2_AddStr'] = $r1['a2_AddStr1']; }
							if(empty($r1['a2_AddUnt'])) { $r1['a2_AddUnt'] = $r1['a2_AddUnt1']; }
							if(empty($r1['a2_AddBld'])) { $r1['a2_AddBld'] = $r1['a2_AddBld1']; }
							if(empty($r1['a2_AddBlk'])) { $r1['a2_AddBlk'] = $r1['a2_AddBlk1']; }
							$r1['a2_BthDat'] = feeddate($r1['a2_BthDat']);

							$data = $r1;
						}
					}
  				}

				$r['mlcb'] = 0;
				
				if(!empty($r['acra_pos_id'])) {
					$r['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r['acra_pos_id']."'");
				}
				
				if(!empty($r['specialisation_code'])) {
					$r['specialisations_id']=$this->db->get_first("SELECT id FROM specialisations WHERE code = '".$r['specialisation_code']."'");
				}

				if(!empty($r['position_code'])){
					$r['positions_id']=$this->db->get_first("SELECT id FROM positions WHERE code = '".$r['position_code']."'");
				}
				
				foreach($r as $k=>$v)
				{
					$data[str_replace('a3_','',$k)]=$v;
				}
				$data['BthDat'] = feeddate($r['BthDat']);
				//$data['AddCty_id'] = 1;
				//$data['ConCtyCode'] = 65;
			
				print json_encode($data);
				die();
			}
		}
		if(get_option('online_applications_gm')) { 

			$sql = "SELECT * FROM mlcb_applications WHERE (uid = '$uid' OR cr_uid= '$uid' OR a2_uid= '$uid' OR a3_uid= '$uid' OR a4_uid= '$uid' OR a5_uid= '$uid') AND created_on >='2018-11-30' ORDER BY id DESC LIMIT 1";
		
			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$r['mlcb'] = 1;
			
				$r['BthDat'] = feeddate($r['BthDat']);
				$r['a2_BthDat'] = feeddate($r['a2_BthDat']);
				$r['a3_BthDat'] = feeddate($r['a3_BthDat']);
				$r['cr_BthDat'] = feeddate($r['cr_BthDat']);

				//$r['AddCty_id'] = 1;
				//$r['ConCtyCode'] = 65;
			
				//$r['a2_AddCty_id'] = 1;
				//$r['a2_ConCtyCode'] = 65;
			
				//$r['a3_AddCty_id'] = 1;
				//$r['a3_ConCtyCode'] = 65;
			
				//$r['cr_AddCty_id'] = 1;
				//$r['cr_ConCtyCode'] = 65;
			
				if(strtolower($r['uid'])==strtolower($uid)){
					$data = array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 2, 1) != "_")
						{
							$data[$k]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");

						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['cr_uid'])==strtolower($uid)){
					$data=array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "cr_")
						{
							$data[str_replace('cr_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['a2_uid'])==strtolower($uid)){
					$data=array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a2_")
						{
							$data[str_replace('a2_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['a3_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a3_")
						{
							$data[str_replace('a3_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
				if(strtolower($r['a4_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a4_")
						{
							$data[str_replace('a4_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
				if(strtolower($r['a5_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a5_")
						{
							$data[str_replace('a5_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
			} 

			$sql = "SELECT *, upper(name) as name, dob as BthDat, upper(company) as CurEmp, upper(blk) as AddBlk, upper(street) as AddStr, upper(unit_address) as AddUnt, upper(building) as AddBld, upper(pincode) as AddPos, upper(block_address) as AddFul, country_id as AddCty_id,amount,sms_phone as ConNo, gender as Gen FROM gm_borrowers WHERE uid = '$uid'  ORDER BY id DESC LIMIT 1";

			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 0)
			{
				$sql = "SELECT *, upper(name) as name, dob as BthDat, upper(company) as CurEmp, upper(blk) as AddBlk, upper(street) as AddStr, upper(unit) as AddUnt, upper(building) as AddBld, postal as AddPos,postal1 as AdPos1,upper(street1) as AddStr1, upper(unit1) as AddUnt1, upper(building1) as AddBld1,upper(blk1) as AddBlk1, upper(address1) as AddFul, country_id as AddCty_id, hand_phone as ConNo, gender as Gen,annual_income as AnnualIncome,position_code as positions_id,specialisation_code as specialisations_id, appl.amount as LoanReqAmt,appl.new_surety_id as sr_id FROM borrowers as borr LEFT JOIN applications as appl on appl.borrower_id = borr.id WHERE borr.uid = '$uid'  ORDER BY borr.id DESC LIMIT 1";




			}

			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$data = array();

				if(!empty($r['acra_pos_id'])){
					$r['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r['acra_pos_id']."'");
				}

				$r['property_ownership'] = $r['residential_type'];

				if(empty($r['AddPos'])) { $r['AddPos'] = $r['AdPos1']; }
				if(empty($r['AddStr'])) { $r['AddStr'] = $r['AddStr1']; }
				if(empty($r['AddUnt'])) { $r['AddUnt'] = $r['AddUnt1']; }
				if(empty($r['AddBld'])) { $r['AddBld'] = $r['AddBld1']; }
				if(empty($r['AddBlk'])) { $r['AddBlk'] = $r['AddBlk1']; }
				
				if (array_key_exists("next_of_kin",$r))
  				{
  					if($r['next_of_kin'] == "Guarantor's Particulars")
  					{
  						$r['a2_name'] = strtoupper($r['nok_name']);
  						$r['a2_uid'] = strtoupper($r['nok_uid']);
  						$r['a2_BthDat'] = feeddate($r['nok_dob']);
  						$r['a2_CurEmp'] = strtoupper($r['nok_company']);
  						$r['a2_AddUnt'] = strtoupper($r['nok_unit_address']);
  						$r['a2_AddPos'] = $r['nok_postal'];
  						$r['a2_AddFul'] = strtoupper($r['nok_block_address']);
  						$r['a2_country_id'] = $r['country_id_2'];
  						$r['a2_ConNo'] = $r['nok_sms_phone'];

  						$r['a2_property_ownership'] = $r['nok_residential_type'];
  						
  					} 
  				} else {
  					if($r['sr_id'] != '0' && $r['sr_id'] != '') 
					{
						$s_sql = "SELECT *,identification_type_id as a2_identification_type_id, name as a2_name, dob as a2_BthDat, company as a2_CurEmp, blk as a2_AddBlk, street as a2_AddStr, unit as a2_AddUnt, building as a2_AddBld, postal as a2_AddPos, postal1 as a2_AdPos1, street1 as a2_AddStr1, unit1 as a2_AddUnt1, building1 as a2_AddBld1, blk1 as a2_AddBlk1, address1 as a2_AddFul, country_id as a2_country_id, hand_phone as a2_ConNo, gender as a2_Gen, annual_income as a2_annual_income, appl.amount as a2_amount,borr.uid as a2_uid FROM borrowers as borr LEFT JOIN applications as appl on borr.id = appl.new_surety_id WHERE borr.id = ".$r['sr_id']." ORDER BY borr.id DESC LIMIT 1";

						$s_query = $this->db->query($s_sql);

						if(mysqli_num_rows($s_query) == 1)
						{
							$r1 = mysqli_fetch_assoc($s_query);
							$r['mlcb'] = 0;
							$data = array();

							if(!empty($r1['acra_pos_id'])){
								$r1['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r1['acra_pos_id']."'");
							}
				
							if(!empty($r1['specialisation_code'])){
								$r1['a2_specialisations_id']=$this->db->get_first("SELECT id FROM specialisations WHERE id = '".$r1['specialisation_code']."'");
							}

							if(!empty($r1['position_code'])){
								$r1['a2_positions_id']=$this->db->get_first("SELECT id FROM positions WHERE id = '".$r1['position_code']."'");
							}

							if(empty($r1['a2_AddPos'])) { $r1['a2_AddPos'] = $r1['a2_AdPos1']; }
							if(empty($r1['a2_AddStr'])) { $r1['a2_AddStr'] = $r1['a2_AddStr1']; }
							if(empty($r1['a2_AddUnt'])) { $r1['a2_AddUnt'] = $r1['a2_AddUnt1']; }
							if(empty($r1['a2_AddBld'])) { $r1['a2_AddBld'] = $r1['a2_AddBld1']; }
							if(empty($r1['a2_AddBlk'])) { $r1['a2_AddBlk'] = $r1['a2_AddBlk1']; }
							$r1['a2_BthDat'] = feeddate($r1['a2_BthDat']);

							$data = $r1;
						}
					}
  				}

				$r['mlcb'] = 0;
				
				if(!empty($r['acra_pos_id'])) {
					$r['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r['acra_pos_id']."'");
				}
				
				if(!empty($r['specialisation_code'])) {
					$r['specialisations_id']=$this->db->get_first("SELECT id FROM specialisations WHERE code = '".$r['specialisation_code']."'");
				}

				if(!empty($r['position_code'])){
					$r['positions_id']=$this->db->get_first("SELECT id FROM positions WHERE code = '".$r['position_code']."'");
				}
				
				foreach($r as $k=>$v)
				{
					$data[str_replace('a3_','',$k)]=$v;
				}
				$data['BthDat'] = feeddate($r['BthDat']);
				//$data['AddCty_id'] = 1;
				//$data['ConCtyCode'] = 65;
			
				print json_encode($data);
				die();
			}
		}
		
		
		if(get_option('online_application_apc')) { 

			$sql = "SELECT * FROM mlcb_applications WHERE (uid = '$uid' OR cr_uid= '$uid' OR a2_uid= '$uid' OR a3_uid= '$uid' OR a4_uid= '$uid' OR a5_uid= '$uid') AND created_on >='2018-11-30' ORDER BY id DESC LIMIT 1";
		
			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$r['mlcb'] = 1;
			
				$r['BthDat'] = feeddate($r['BthDat']);
				$r['a2_BthDat'] = feeddate($r['a2_BthDat']);
				$r['a3_BthDat'] = feeddate($r['a3_BthDat']);
				$r['cr_BthDat'] = feeddate($r['cr_BthDat']);

				//$r['AddCty_id'] = 1;
				//$r['ConCtyCode'] = 65;
			
				//$r['a2_AddCty_id'] = 1;
				//$r['a2_ConCtyCode'] = 65;
			
				//$r['a3_AddCty_id'] = 1;
				//$r['a3_ConCtyCode'] = 65;
			
				//$r['cr_AddCty_id'] = 1;
				//$r['cr_ConCtyCode'] = 65;
			
				if(strtolower($r['uid'])==strtolower($uid)){
					$data = array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 2, 1) != "_")
						{
							$data[$k]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['cr_uid'])==strtolower($uid)){
					$data=array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "cr_")
						{
							$data[str_replace('cr_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['a2_uid'])==strtolower($uid)){
					$data=array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a2_")
						{
							$data[str_replace('a2_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['a3_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a3_")
						{
							$data[str_replace('a3_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
				if(strtolower($r['a4_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a4_")
						{
							$data[str_replace('a4_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
				if(strtolower($r['a5_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a5_")
						{
							$data[str_replace('a5_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
			} 

			$sql = "SELECT *, upper(name) as name, dob as BthDat, upper(company) as CurEmp, upper(blk) as AddBlk, upper(street) as AddStr, upper(unit_address) as AddUnt, upper(building) as AddBld, upper(pincode) as AddPos, upper(block_address) as AddFul, country_id as AddCty_id,amount,sms_phone as ConNo, gender as Gen FROM apc_borrowers WHERE uid = '$uid'  ORDER BY id DESC LIMIT 1";

			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 0)
			{
				$sql = "SELECT *, upper(name) as name, dob as BthDat, upper(company) as CurEmp, upper(blk) as AddBlk, upper(street) as AddStr, upper(unit) as AddUnt, upper(building) as AddBld, postal as AddPos,postal1 as AdPos1,upper(street1) as AddStr1, upper(unit1) as AddUnt1, upper(building1) as AddBld1,upper(blk1) as AddBlk1, upper(address1) as AddFul, country_id as AddCty_id, hand_phone as ConNo, gender as Gen,annual_income as AnnualIncome,position_code as positions_id,specialisation_code as specialisations_id, appl.amount as LoanReqAmt,appl.new_surety_id as sr_id FROM borrowers as borr LEFT JOIN applications as appl on appl.borrower_id = borr.id WHERE borr.uid = '$uid'  ORDER BY borr.id DESC LIMIT 1";




			}

			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$data = array();

				if(!empty($r['acra_pos_id'])){
					$r['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r['acra_pos_id']."'");
				}

				$r['property_ownership'] = $r['residential_type'];

				if(empty($r['AddPos'])) { $r['AddPos'] = $r['AdPos1']; }
				if(empty($r['AddStr'])) { $r['AddStr'] = $r['AddStr1']; }
				if(empty($r['AddUnt'])) { $r['AddUnt'] = $r['AddUnt1']; }
				if(empty($r['AddBld'])) { $r['AddBld'] = $r['AddBld1']; }
				if(empty($r['AddBlk'])) { $r['AddBlk'] = $r['AddBlk1']; }
				
				if (array_key_exists("next_of_kin",$r))
  				{
  					if($r['next_of_kin'] == "Guarantor's Particulars")
  					{
  						$r['a2_name'] = strtoupper($r['nok_name']);
  						$r['a2_uid'] = strtoupper($r['nok_uid']);
  						$r['a2_BthDat'] = feeddate($r['nok_dob']);
  						$r['a2_CurEmp'] = strtoupper($r['nok_company']);
  						$r['a2_AddUnt'] = strtoupper($r['nok_unit_address']);
  						$r['a2_AddPos'] = $r['nok_postal'];
  						$r['a2_AddFul'] = strtoupper($r['nok_block_address']);
  						$r['a2_country_id'] = $r['country_id_2'];
  						$r['a2_ConNo'] = $r['nok_sms_phone'];

  						$r['a2_property_ownership'] = $r['nok_residential_type'];
  						
  					} 
  				} else {
  					if($r['sr_id'] != '0' && $r['sr_id'] != '') 
					{
						$s_sql = "SELECT *,identification_type_id as a2_identification_type_id, name as a2_name, dob as a2_BthDat, company as a2_CurEmp, blk as a2_AddBlk, street as a2_AddStr, unit as a2_AddUnt, building as a2_AddBld, postal as a2_AddPos, postal1 as a2_AdPos1, street1 as a2_AddStr1, unit1 as a2_AddUnt1, building1 as a2_AddBld1, blk1 as a2_AddBlk1, address1 as a2_AddFul, country_id as a2_country_id, hand_phone as a2_ConNo, gender as a2_Gen, annual_income as a2_annual_income, appl.amount as a2_amount,borr.uid as a2_uid FROM borrowers as borr LEFT JOIN applications as appl on borr.id = appl.new_surety_id WHERE borr.id = ".$r['sr_id']." ORDER BY borr.id DESC LIMIT 1";

						$s_query = $this->db->query($s_sql);

						if(mysqli_num_rows($s_query) == 1)
						{
							$r1 = mysqli_fetch_assoc($s_query);
							$r['mlcb'] = 0;
							$data = array();

							if(!empty($r1['acra_pos_id'])){
								$r1['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r1['acra_pos_id']."'");
							}
				
							if(!empty($r1['specialisation_code'])){
								$r1['a2_specialisations_id']=$this->db->get_first("SELECT id FROM specialisations WHERE id = '".$r1['specialisation_code']."'");
							}

							if(!empty($r1['position_code'])){
								$r1['a2_positions_id']=$this->db->get_first("SELECT id FROM positions WHERE id = '".$r1['position_code']."'");
							}

							if(empty($r1['a2_AddPos'])) { $r1['a2_AddPos'] = $r1['a2_AdPos1']; }
							if(empty($r1['a2_AddStr'])) { $r1['a2_AddStr'] = $r1['a2_AddStr1']; }
							if(empty($r1['a2_AddUnt'])) { $r1['a2_AddUnt'] = $r1['a2_AddUnt1']; }
							if(empty($r1['a2_AddBld'])) { $r1['a2_AddBld'] = $r1['a2_AddBld1']; }
							if(empty($r1['a2_AddBlk'])) { $r1['a2_AddBlk'] = $r1['a2_AddBlk1']; }
							$r1['a2_BthDat'] = feeddate($r1['a2_BthDat']);

							$data = $r1;
						}
					}
  				}

				$r['mlcb'] = 0;
				
				if(!empty($r['acra_pos_id'])) {
					$r['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r['acra_pos_id']."'");
				}
				
				if(!empty($r['specialisation_code'])) {
					$r['specialisations_id']=$this->db->get_first("SELECT id FROM specialisations WHERE code = '".$r['specialisation_code']."'");
				}

				if(!empty($r['position_code'])){
					$r['positions_id']=$this->db->get_first("SELECT id FROM positions WHERE code = '".$r['position_code']."'");
				}
				
				foreach($r as $k=>$v)
				{
					$data[str_replace('a3_','',$k)]=$v;
				}
				$data['BthDat'] = feeddate($r['BthDat']);
				//$data['AddCty_id'] = 1;
				//$data['ConCtyCode'] = 65;
			
				print json_encode($data);
				die();
			}
		} 
		
		if(get_option('online_application_a1_credit')) { 

			$sql = "SELECT * FROM mlcb_applications WHERE (uid = '$uid' OR cr_uid= '$uid' OR a2_uid= '$uid' OR a3_uid= '$uid' OR a4_uid= '$uid' OR a5_uid= '$uid') AND created_on >='2018-11-30' ORDER BY id DESC LIMIT 1";
		
			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$r['mlcb'] = 1;
			
				$r['BthDat'] = feeddate($r['BthDat']);
				$r['a2_BthDat'] = feeddate($r['a2_BthDat']);
				$r['a3_BthDat'] = feeddate($r['a3_BthDat']);
				$r['cr_BthDat'] = feeddate($r['cr_BthDat']);

				//$r['AddCty_id'] = 1;
				//$r['ConCtyCode'] = 65;
			
				//$r['a2_AddCty_id'] = 1;
				//$r['a2_ConCtyCode'] = 65;
			
				//$r['a3_AddCty_id'] = 1;
				//$r['a3_ConCtyCode'] = 65;
			
				//$r['cr_AddCty_id'] = 1;
				//$r['cr_ConCtyCode'] = 65;
			
				if(strtolower($r['uid'])==strtolower($uid)){
					$data = array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 2, 1) != "_")
						{
							$data[$k]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['cr_uid'])==strtolower($uid)){
					$data=array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "cr_")
						{
							$data[str_replace('cr_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['a2_uid'])==strtolower($uid)){
					$data=array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a2_")
						{
							$data[str_replace('a2_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['a3_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a3_")
						{
							$data[str_replace('a3_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
				if(strtolower($r['a4_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a4_")
						{
							$data[str_replace('a4_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
				if(strtolower($r['a5_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a5_")
						{
							$data[str_replace('a5_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
			} 

			$sql = "SELECT *, upper(name) as name, dob as BthDat, upper(company) as CurEmp, upper(blk) as AddBlk, upper(street) as AddStr, upper(unit_address) as AddUnt, upper(building) as AddBld, upper(pincode) as AddPos, upper(block_address) as AddFul, country_id as AddCty_id,amount,sms_phone as ConNo, gender as Gen FROM borrowers_a1_credit WHERE uid = '$uid'  ORDER BY id DESC LIMIT 1";

			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 0)
			{
				$sql = "SELECT *, upper(name) as name, dob as BthDat, upper(company) as CurEmp, upper(blk) as AddBlk, upper(street) as AddStr, upper(unit) as AddUnt, upper(building) as AddBld, postal as AddPos,postal1 as AdPos1,upper(street1) as AddStr1, upper(unit1) as AddUnt1, upper(building1) as AddBld1,upper(blk1) as AddBlk1, upper(address1) as AddFul, country_id as AddCty_id, hand_phone as ConNo, gender as Gen,annual_income as AnnualIncome,position_code as positions_id,specialisation_code as specialisations_id, appl.amount as LoanReqAmt,appl.new_surety_id as sr_id FROM borrowers as borr LEFT JOIN applications as appl on appl.borrower_id = borr.id WHERE borr.uid = '$uid'  ORDER BY borr.id DESC LIMIT 1";




			}

			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$data = array();

				if(!empty($r['acra_pos_id'])){
					$r['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r['acra_pos_id']."'");
				}

				$r['property_ownership'] = $r['residential_type'];

				if(empty($r['AddPos'])) { $r['AddPos'] = $r['AdPos1']; }
				if(empty($r['AddStr'])) { $r['AddStr'] = $r['AddStr1']; }
				if(empty($r['AddUnt'])) { $r['AddUnt'] = $r['AddUnt1']; }
				if(empty($r['AddBld'])) { $r['AddBld'] = $r['AddBld1']; }
				if(empty($r['AddBlk'])) { $r['AddBlk'] = $r['AddBlk1']; }
				
				if (array_key_exists("next_of_kin",$r))
  				{
  					if($r['next_of_kin'] == "Guarantor's Particulars")
  					{
  						$r['a2_name'] = strtoupper($r['nok_name']);
  						$r['a2_uid'] = strtoupper($r['nok_uid']);
  						$r['a2_BthDat'] = feeddate($r['nok_dob']);
  						$r['a2_CurEmp'] = strtoupper($r['nok_company']);
  						$r['a2_AddUnt'] = strtoupper($r['nok_unit_address']);
  						$r['a2_AddPos'] = $r['nok_postal'];
  						$r['a2_AddFul'] = strtoupper($r['nok_block_address']);
  						$r['a2_country_id'] = $r['country_id_2'];
  						$r['a2_ConNo'] = $r['nok_sms_phone'];

  						$r['a2_property_ownership'] = $r['nok_residential_type'];
  						
  					} 
  				} else {
  					if($r['sr_id'] != '0' && $r['sr_id'] != '') 
					{
						$s_sql = "SELECT *,identification_type_id as a2_identification_type_id, name as a2_name, dob as a2_BthDat, company as a2_CurEmp, blk as a2_AddBlk, street as a2_AddStr, unit as a2_AddUnt, building as a2_AddBld, postal as a2_AddPos, postal1 as a2_AdPos1, street1 as a2_AddStr1, unit1 as a2_AddUnt1, building1 as a2_AddBld1, blk1 as a2_AddBlk1, address1 as a2_AddFul, country_id as a2_country_id, hand_phone as a2_ConNo, gender as a2_Gen, annual_income as a2_annual_income, appl.amount as a2_amount,borr.uid as a2_uid FROM borrowers as borr LEFT JOIN applications as appl on borr.id = appl.new_surety_id WHERE borr.id = ".$r['sr_id']." ORDER BY borr.id DESC LIMIT 1";

						$s_query = $this->db->query($s_sql);

						if(mysqli_num_rows($s_query) == 1)
						{
							$r1 = mysqli_fetch_assoc($s_query);
							$r['mlcb'] = 0;
							$data = array();

							if(!empty($r1['acra_pos_id'])){
								$r1['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r1['acra_pos_id']."'");
							}
				
							if(!empty($r1['specialisation_code'])){
								$r1['a2_specialisations_id']=$this->db->get_first("SELECT id FROM specialisations WHERE id = '".$r1['specialisation_code']."'");
							}

							if(!empty($r1['position_code'])){
								$r1['a2_positions_id']=$this->db->get_first("SELECT id FROM positions WHERE id = '".$r1['position_code']."'");
							}

							if(empty($r1['a2_AddPos'])) { $r1['a2_AddPos'] = $r1['a2_AdPos1']; }
							if(empty($r1['a2_AddStr'])) { $r1['a2_AddStr'] = $r1['a2_AddStr1']; }
							if(empty($r1['a2_AddUnt'])) { $r1['a2_AddUnt'] = $r1['a2_AddUnt1']; }
							if(empty($r1['a2_AddBld'])) { $r1['a2_AddBld'] = $r1['a2_AddBld1']; }
							if(empty($r1['a2_AddBlk'])) { $r1['a2_AddBlk'] = $r1['a2_AddBlk1']; }
							$r1['a2_BthDat'] = feeddate($r1['a2_BthDat']);

							$data = $r1;
						}
					}
  				}

				$r['mlcb'] = 0;
				
				if(!empty($r['acra_pos_id'])) {
					$r['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r['acra_pos_id']."'");
				}
				
				if(!empty($r['specialisation_code'])) {
					$r['specialisations_id']=$this->db->get_first("SELECT id FROM specialisations WHERE code = '".$r['specialisation_code']."'");
				}

				if(!empty($r['position_code'])){
					$r['positions_id']=$this->db->get_first("SELECT id FROM positions WHERE code = '".$r['position_code']."'");
				}
				
				foreach($r as $k=>$v)
				{
					$data[str_replace('a3_','',$k)]=$v;
				}
				$data['BthDat'] = feeddate($r['BthDat']);
				//$data['AddCty_id'] = 1;
				//$data['ConCtyCode'] = 65;
			
				print json_encode($data);
				die();
			}
		} 

		if(get_option('online_application_365')) { 

			$sql = "SELECT * FROM mlcb_applications WHERE (uid = '$uid' OR cr_uid= '$uid' OR a2_uid= '$uid' OR a3_uid= '$uid' OR a4_uid= '$uid' OR a5_uid= '$uid') AND created_on >='2018-11-30' ORDER BY id DESC LIMIT 1";
		
			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$r['mlcb'] = 1;
			
				$r['BthDat'] = feeddate($r['BthDat']);
				$r['a2_BthDat'] = feeddate($r['a2_BthDat']);
				$r['a3_BthDat'] = feeddate($r['a3_BthDat']);
				$r['cr_BthDat'] = feeddate($r['cr_BthDat']);

				//$r['AddCty_id'] = 1;
				//$r['ConCtyCode'] = 65;
			
				//$r['a2_AddCty_id'] = 1;
				//$r['a2_ConCtyCode'] = 65;
			
				//$r['a3_AddCty_id'] = 1;
				//$r['a3_ConCtyCode'] = 65;
			
				//$r['cr_AddCty_id'] = 1;
				//$r['cr_ConCtyCode'] = 65;
			
				if(strtolower($r['uid'])==strtolower($uid)){
					$data = array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 2, 1) != "_")
						{
							$data[$k]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['cr_uid'])==strtolower($uid)){
					$data=array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "cr_")
						{
							$data[str_replace('cr_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['a2_uid'])==strtolower($uid)){
					$data=array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a2_")
						{
							$data[str_replace('a2_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['a3_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a3_")
						{
							$data[str_replace('a3_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
				if(strtolower($r['a4_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a4_")
						{
							$data[str_replace('a4_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
				if(strtolower($r['a5_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a5_")
						{
							$data[str_replace('a5_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
			} 

			$sql = "SELECT *, upper(name) as name, dob as BthDat, upper(company) as CurEmp, upper(blk) as AddBlk, upper(street) as AddStr, upper(unit_address) as AddUnt, upper(building) as AddBld, upper(pincode) as AddPos, upper(block_address) as AddFul, country_id as AddCty_id,amount,sms_phone as ConNo, gender as Gen FROM borrowers_365_credit WHERE uid = '$uid'  ORDER BY id DESC LIMIT 1";

			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 0)
			{
				$sql = "SELECT *, upper(name) as name, dob as BthDat, upper(company) as CurEmp, upper(blk) as AddBlk, upper(street) as AddStr, upper(unit) as AddUnt, upper(building) as AddBld, postal as AddPos,postal1 as AdPos1,upper(street1) as AddStr1, upper(unit1) as AddUnt1, upper(building1) as AddBld1,upper(blk1) as AddBlk1, upper(address1) as AddFul, country_id as AddCty_id, hand_phone as ConNo, gender as Gen,annual_income as AnnualIncome,position_code as positions_id,specialisation_code as specialisations_id, appl.amount as LoanReqAmt,appl.new_surety_id as sr_id FROM borrowers as borr LEFT JOIN applications as appl on appl.borrower_id = borr.id WHERE borr.uid = '$uid'  ORDER BY borr.id DESC LIMIT 1";




			}

			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$data = array();

				if(!empty($r['acra_pos_id'])){
					$r['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r['acra_pos_id']."'");
				}

				$r['property_ownership'] = $r['residential_type'];

				if(empty($r['AddPos'])) { $r['AddPos'] = $r['AdPos1']; }
				if(empty($r['AddStr'])) { $r['AddStr'] = $r['AddStr1']; }
				if(empty($r['AddUnt'])) { $r['AddUnt'] = $r['AddUnt1']; }
				if(empty($r['AddBld'])) { $r['AddBld'] = $r['AddBld1']; }
				if(empty($r['AddBlk'])) { $r['AddBlk'] = $r['AddBlk1']; }
				
				if (array_key_exists("next_of_kin",$r))
  				{
  					if($r['next_of_kin'] == "Guarantor's Particulars")
  					{
  						$r['a2_name'] = strtoupper($r['nok_name']);
  						$r['a2_uid'] = strtoupper($r['nok_uid']);
  						$r['a2_BthDat'] = feeddate($r['nok_dob']);
  						$r['a2_CurEmp'] = strtoupper($r['nok_company']);
  						$r['a2_AddUnt'] = strtoupper($r['nok_unit_address']);
  						$r['a2_AddPos'] = $r['nok_postal'];
  						$r['a2_AddFul'] = strtoupper($r['nok_block_address']);
  						$r['a2_country_id'] = $r['country_id_2'];
  						$r['a2_ConNo'] = $r['nok_sms_phone'];

  						$r['a2_property_ownership'] = $r['nok_residential_type'];
  						
  					} 
  				} else {
  					if($r['sr_id'] != '0' && $r['sr_id'] != '') 
					{
						$s_sql = "SELECT *,identification_type_id as a2_identification_type_id, name as a2_name, dob as a2_BthDat, company as a2_CurEmp, blk as a2_AddBlk, street as a2_AddStr, unit as a2_AddUnt, building as a2_AddBld, postal as a2_AddPos, postal1 as a2_AdPos1, street1 as a2_AddStr1, unit1 as a2_AddUnt1, building1 as a2_AddBld1, blk1 as a2_AddBlk1, address1 as a2_AddFul, country_id as a2_country_id, hand_phone as a2_ConNo, gender as a2_Gen, annual_income as a2_annual_income, appl.amount as a2_amount,borr.uid as a2_uid FROM borrowers as borr LEFT JOIN applications as appl on borr.id = appl.new_surety_id WHERE borr.id = ".$r['sr_id']." ORDER BY borr.id DESC LIMIT 1";

						$s_query = $this->db->query($s_sql);

						if(mysqli_num_rows($s_query) == 1)
						{
							$r1 = mysqli_fetch_assoc($s_query);
							$r['mlcb'] = 0;
							$data = array();

							if(!empty($r1['acra_pos_id'])){
								$r1['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r1['acra_pos_id']."'");
							}
				
							if(!empty($r1['specialisation_code'])){
								$r1['a2_specialisations_id']=$this->db->get_first("SELECT id FROM specialisations WHERE id = '".$r1['specialisation_code']."'");
							}

							if(!empty($r1['position_code'])){
								$r1['a2_positions_id']=$this->db->get_first("SELECT id FROM positions WHERE id = '".$r1['position_code']."'");
							}

							if(empty($r1['a2_AddPos'])) { $r1['a2_AddPos'] = $r1['a2_AdPos1']; }
							if(empty($r1['a2_AddStr'])) { $r1['a2_AddStr'] = $r1['a2_AddStr1']; }
							if(empty($r1['a2_AddUnt'])) { $r1['a2_AddUnt'] = $r1['a2_AddUnt1']; }
							if(empty($r1['a2_AddBld'])) { $r1['a2_AddBld'] = $r1['a2_AddBld1']; }
							if(empty($r1['a2_AddBlk'])) { $r1['a2_AddBlk'] = $r1['a2_AddBlk1']; }
							$r1['a2_BthDat'] = feeddate($r1['a2_BthDat']);

							$data = $r1;
						}
					}
  				}

				$r['mlcb'] = 0;
				
				if(!empty($r['acra_pos_id'])) {
					$r['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r['acra_pos_id']."'");
				}
				
				if(!empty($r['specialisation_code'])) {
					$r['specialisations_id']=$this->db->get_first("SELECT id FROM specialisations WHERE code = '".$r['specialisation_code']."'");
				}

				if(!empty($r['position_code'])){
					$r['positions_id']=$this->db->get_first("SELECT id FROM positions WHERE code = '".$r['position_code']."'");
				}
				
				foreach($r as $k=>$v)
				{
					$data[str_replace('a3_','',$k)]=$v;
				}
				$data['BthDat'] = feeddate($r['BthDat']);
				//$data['AddCty_id'] = 1;
				//$data['ConCtyCode'] = 65;
			
				print json_encode($data);
				die();
			}
		} 

		if(get_option('online_application_fortune')) { 

			$sql = "SELECT * FROM mlcb_applications WHERE (uid = '$uid' OR cr_uid= '$uid' OR a2_uid= '$uid' OR a3_uid= '$uid' OR a4_uid= '$uid' OR a5_uid= '$uid') AND created_on >='2018-11-30' ORDER BY id DESC LIMIT 1";
		
			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$r['mlcb'] = 1;
			
				$r['BthDat'] = feeddate($r['BthDat']);
				$r['a2_BthDat'] = feeddate($r['a2_BthDat']);
				$r['a3_BthDat'] = feeddate($r['a3_BthDat']);
				$r['cr_BthDat'] = feeddate($r['cr_BthDat']);

				//$r['AddCty_id'] = 1;
				//$r['ConCtyCode'] = 65;
			
				//$r['a2_AddCty_id'] = 1;
				//$r['a2_ConCtyCode'] = 65;
			
				//$r['a3_AddCty_id'] = 1;
				//$r['a3_ConCtyCode'] = 65;
			
				//$r['cr_AddCty_id'] = 1;
				//$r['cr_ConCtyCode'] = 65;
			
				if(strtolower($r['uid'])==strtolower($uid)){
					$data = array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 2, 1) != "_")
						{
							$data[$k]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['cr_uid'])==strtolower($uid)){
					$data=array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "cr_")
						{
							$data[str_replace('cr_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['a2_uid'])==strtolower($uid)){
					$data=array();
				
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a2_")
						{
							$data[str_replace('a2_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}

				if(strtolower($r['a3_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a3_")
						{
							$data[str_replace('a3_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
				if(strtolower($r['a4_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a4_")
						{
							$data[str_replace('a4_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
				if(strtolower($r['a5_uid'])==strtolower($uid)){
					$data=array();
					foreach($r as $k=>$v)
					{
						if(substr($k, 0, 3) == "a5_")
						{
							$data[str_replace('a5_','',$k)]=$v;
						}
					}
					if(empty($data['email'])){
						$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
						$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
					}
					print json_encode($data);
					die();
				}
			} 

			$sql = "SELECT *, upper(name) as name, dob as BthDat, upper(company) as CurEmp, upper(blk) as AddBlk, upper(street) as AddStr, upper(unit_address) as AddUnt, upper(building) as AddBld, upper(pincode) as AddPos, upper(block_address) as AddFul, country_id as AddCty_id,amount,sms_phone as ConNo, gender as Gen FROM borrowers_fortune_credit WHERE uid = '$uid'  ORDER BY id DESC LIMIT 1";

			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 0)
			{
				$sql = "SELECT *, upper(name) as name, dob as BthDat, upper(company) as CurEmp, upper(blk) as AddBlk, upper(street) as AddStr, upper(unit) as AddUnt, upper(building) as AddBld, postal as AddPos,postal1 as AdPos1,upper(street1) as AddStr1, upper(unit1) as AddUnt1, upper(building1) as AddBld1,upper(blk1) as AddBlk1, upper(address1) as AddFul, country_id as AddCty_id, hand_phone as ConNo, gender as Gen,annual_income as AnnualIncome,position_code as positions_id,specialisation_code as specialisations_id, appl.amount as LoanReqAmt,appl.new_surety_id as sr_id FROM borrowers as borr LEFT JOIN applications as appl on appl.borrower_id = borr.id WHERE borr.uid = '$uid'  ORDER BY borr.id DESC LIMIT 1";




			}

			$query = $this->db->query($sql);

			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$data = array();

				if(!empty($r['acra_pos_id'])){
					$r['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r['acra_pos_id']."'");
				}

				$r['property_ownership'] = $r['residential_type'];

				if(empty($r['AddPos'])) { $r['AddPos'] = $r['AdPos1']; }
				if(empty($r['AddStr'])) { $r['AddStr'] = $r['AddStr1']; }
				if(empty($r['AddUnt'])) { $r['AddUnt'] = $r['AddUnt1']; }
				if(empty($r['AddBld'])) { $r['AddBld'] = $r['AddBld1']; }
				if(empty($r['AddBlk'])) { $r['AddBlk'] = $r['AddBlk1']; }
				
				if (array_key_exists("next_of_kin",$r))
  				{
  					if($r['next_of_kin'] == "Guarantor's Particulars")
  					{
  						$r['a2_name'] = strtoupper($r['nok_name']);
  						$r['a2_uid'] = strtoupper($r['nok_uid']);
  						$r['a2_BthDat'] = feeddate($r['nok_dob']);
  						$r['a2_CurEmp'] = strtoupper($r['nok_company']);
  						$r['a2_AddUnt'] = strtoupper($r['nok_unit_address']);
  						$r['a2_AddPos'] = $r['nok_postal'];
  						$r['a2_AddFul'] = strtoupper($r['nok_block_address']);
  						$r['a2_country_id'] = $r['country_id_2'];
  						$r['a2_ConNo'] = $r['nok_sms_phone'];

  						$r['a2_property_ownership'] = $r['nok_residential_type'];
  						
  					} 
  				} else {
  					if($r['sr_id'] != '0' && $r['sr_id'] != '') 
					{
						$s_sql = "SELECT *,identification_type_id as a2_identification_type_id, name as a2_name, dob as a2_BthDat, company as a2_CurEmp, blk as a2_AddBlk, street as a2_AddStr, unit as a2_AddUnt, building as a2_AddBld, postal as a2_AddPos, postal1 as a2_AdPos1, street1 as a2_AddStr1, unit1 as a2_AddUnt1, building1 as a2_AddBld1, blk1 as a2_AddBlk1, address1 as a2_AddFul, country_id as a2_country_id, hand_phone as a2_ConNo, gender as a2_Gen, annual_income as a2_annual_income, appl.amount as a2_amount,borr.uid as a2_uid FROM borrowers as borr LEFT JOIN applications as appl on borr.id = appl.new_surety_id WHERE borr.id = ".$r['sr_id']." ORDER BY borr.id DESC LIMIT 1";

						$s_query = $this->db->query($s_sql);

						if(mysqli_num_rows($s_query) == 1)
						{
							$r1 = mysqli_fetch_assoc($s_query);
							$r['mlcb'] = 0;
							$data = array();

							if(!empty($r1['acra_pos_id'])){
								$r1['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r1['acra_pos_id']."'");
							}
				
							if(!empty($r1['specialisation_code'])){
								$r1['a2_specialisations_id']=$this->db->get_first("SELECT id FROM specialisations WHERE id = '".$r1['specialisation_code']."'");
							}

							if(!empty($r1['position_code'])){
								$r1['a2_positions_id']=$this->db->get_first("SELECT id FROM positions WHERE id = '".$r1['position_code']."'");
							}

							if(empty($r1['a2_AddPos'])) { $r1['a2_AddPos'] = $r1['a2_AdPos1']; }
							if(empty($r1['a2_AddStr'])) { $r1['a2_AddStr'] = $r1['a2_AddStr1']; }
							if(empty($r1['a2_AddUnt'])) { $r1['a2_AddUnt'] = $r1['a2_AddUnt1']; }
							if(empty($r1['a2_AddBld'])) { $r1['a2_AddBld'] = $r1['a2_AddBld1']; }
							if(empty($r1['a2_AddBlk'])) { $r1['a2_AddBlk'] = $r1['a2_AddBlk1']; }
							$r1['a2_BthDat'] = feeddate($r1['a2_BthDat']);

							$data = $r1;
						}
					}
  				}

				$r['mlcb'] = 0;
				
				if(!empty($r['acra_pos_id'])) {
					$r['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r['acra_pos_id']."'");
				}
				
				if(!empty($r['specialisation_code'])) {
					$r['specialisations_id']=$this->db->get_first("SELECT id FROM specialisations WHERE code = '".$r['specialisation_code']."'");
				}

				if(!empty($r['position_code'])){
					$r['positions_id']=$this->db->get_first("SELECT id FROM positions WHERE code = '".$r['position_code']."'");
				}
				
				foreach($r as $k=>$v)
				{
					$data[str_replace('a3_','',$k)]=$v;
				}
				$data['BthDat'] = feeddate($r['BthDat']);
				//$data['AddCty_id'] = 1;
				//$data['ConCtyCode'] = 65;
			
				print json_encode($data);
				die();
			}
		}


	    $sql = "SELECT * FROM mlcb_applications WHERE (uid = '$uid' OR cr_uid= '$uid' OR a2_uid= '$uid' OR a3_uid= '$uid' OR a4_uid= '$uid' OR a5_uid= '$uid') AND created_on >='2018-11-30' ORDER BY id DESC LIMIT 1";
		
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) == 1)
		{
			$r = mysqli_fetch_assoc($query);
			$r['mlcb'] = 1;
			
			$r['BthDat'] = feeddate($r['BthDat']);
			$r['a2_BthDat'] = feeddate($r['a2_BthDat']);
			$r['a3_BthDat'] = feeddate($r['a3_BthDat']);
			$r['a4_BthDat'] = feeddate($r['a4_BthDat']);
			$r['a5_BthDat'] = feeddate($r['a5_BthDat']);
			$r['cr_BthDat'] = feeddate($r['cr_BthDat']);

			
			if(strtolower($r['uid'])==strtolower($uid)){
				$data=array();
				
				foreach($r as $k=>$v)
				{
					//print substr($k, 0, 3).'<br>';
					if(substr($k, 2, 1) != "_")
					{
						$data[$k]=$v;
					}
				}
				if(empty($data['email'])){
					$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");

					$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
				}
				
				print json_encode($data);
				die();
				
				//print json_encode($r);
				//die();
			}
			if(strtolower($r['cr_uid'])==strtolower($uid)){
				$data=array();
				
				foreach($r as $k=>$v)
				{
					//print substr($k, 0, 3).'<br>';
					if(substr($k, 0, 3) == "cr_")
					{
						//echo 'yes';
						//print str_replace('cr_','',$k);
						$data[str_replace('cr_','',$k)]=$v;
					}
				}
				if(empty($data['email'])){
					$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");

					$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
				}
				print json_encode($data);
				die();
			}
			if(strtolower($r['a2_uid'])==strtolower($uid)){
				$data=array();
				
				foreach($r as $k=>$v)
				{
					if(substr($k, 0, 3) == "a2_")
					{
						$data[str_replace('a2_','',$k)]=$v;
					}
				}
				if(empty($data['email'])){
					$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");


					$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
				}
				print json_encode($data);
				die();
			}
			if(strtolower($r['a3_uid'])==strtolower($uid)){
				$data=array();
				foreach($r as $k=>$v)
				{
					if(substr($k, 0, 3) == "a3_")
					{
						$data[str_replace('a3_','',$k)]=$v;
					}
				}
				if(empty($data['email'])){
					$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");
					
					$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
				}
				print json_encode($data);
				die();
			}
			
			if(strtolower($r['a4_uid'])==strtolower($uid)){
				$data=array();
				foreach($r as $k=>$v)
				{
					if(substr($k, 0, 3) == "a4_")
					{
						$data[str_replace('a4_','',$k)]=$v;
					}
				}
				if(empty($data['email'])){
					$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");

					$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
				}
				print json_encode($data);
				die();
			}
			
			if(strtolower($r['a5_uid'])==strtolower($uid)){
				$data=array();
				foreach($r as $k=>$v)
				{
					if(substr($k, 0, 3) == "a5_")
					{
						$data[str_replace('a5_','',$k)]=$v;
					}
				}
				if(empty($data['email'])){
					$data['email']=$this->db->get_first("SELECT email FROM borrowers WHERE uid = '".$data['uid']."'");

					$data['business_phone']=$this->db->get_first("SELECT work_phone FROM borrowers WHERE uid = '".$data['uid']."'");
				}
				print json_encode($data);
				die();
			}
			
		}else{
			$sql = "SELECT 
			
			
			*, dob as BthDat,   company as CurEmp, blk as AddBlk, street as AddStr, unit as AddUnt, building as AddBld, pincode as AddPos, address1 as AddFul, country_id as AddCty_id, hand_phone as ConNo, gender as Gen
			
			FROM borrowers WHERE uid = '$uid'  ORDER BY id DESC LIMIT 1";
			$query = $this->db->query($sql);
			if(mysqli_num_rows($query) == 1)
			{
				$r = mysqli_fetch_assoc($query);
				$r['mlcb'] = 0;
				$data=array();
				
				if(!empty($r['acra_pos_id'])){
					$r['ACRAPos']=$this->db->get_first("SELECT code FROM acra_positions WHERE id = '".$r['acra_pos_id']."'");
				}
				
				if(!empty($r['specialisation_code'])){
					$r['specialisations_id']=$this->db->get_first("SELECT id FROM specialisations WHERE code = '".$r['specialisation_code']."'");
				}
				if(!empty($r['position_code'])){
					$r['positions_id']=$this->db->get_first("SELECT id FROM positions WHERE code = '".$r['position_code']."'");
				}
				
				foreach($r as $k=>$v)
				{
					$data[str_replace('a3_','',$k)]=$v;
				}
				$data['BthDat'] = feeddate($r['BthDat']);
				//$data['AddCty_id'] = 1;
				//$data['ConCtyCode'] = 65;
			
				print json_encode($data);
				die();
				
			}
				
		}
		print json_encode(array());
		die();
		
	}

	function resubmit_to_mlcb()
	{
		if($_POST['submit'] != "Resubmit")
		{
			die("Empty data");
		}
		
		$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
		$url = "http://$mlcb_ip/dpapi/submit.php";

		if(get_option("enable_mlcb_direct_connection"))
			$url = site_url("dpapi/submit");
		
		$ApiKey = get_option('mlcb_api_key');
		$ApiSec = get_option('mlcb_api_secret');
		$registration_number = get_option("registration_number");

		/*$request_data = array(
			'MLInf' => array(
				'MLId' => $registration_number,
			    'UsrId' => $_POST['UsrId'],
			    'ApiKey' => $ApiKey,
			    'ApiSec' => $ApiSec,
			), 
			'LonPayInf' => array(
				'LonAppNo' => $_POST['LonAppNo'],
				'RejRsn' => $_POST['RejRsn'],
				'IDNo' => $_POST['IDNo'],
				'IDTyp' => $_POST['IDTyp'],
				'Nat' => $_POST['Nat'],
				
			), 
		);*/

		$request_data = array(
			'MLInf' => array(
				'MLId' => $registration_number,
				'UsrId' => $_POST['UsrId'],
				'ApiKey' => $ApiKey,
				'ApiSec' => $ApiSec,
			), 
			'RejLonInf' => array(
				'LonAppNo' => $_POST['LonAppNo'],
			), 
			'RejAppInfs' => array(
				'RejAppInf' => array(), 
			)
		);
		$request_data['RejAppInfs']['RejAppInf'][]=array(
			'IDNo' => $_POST['IDNo'],
			'IDTyp' =>  $_POST['IDTyp'],
			'Nat' => $_POST['Nat'],
		);
		$request_data['RejLonInf']['LonRejRsns'][] = array('RejRsn' => $_POST['RejRsn']);

		$params['function'] = "SubmitRejectedLoan";
		$params['request_data'] = $request_data;

		$params_array = $params;
		$params = http_build_query($params);
		
		$c = curl_init();

		$options = array( 
			CURLOPT_RETURNTRANSFER => true,
			//CURLOPT_HEADER         => true,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_SSL_VERIFYHOST => false,
			CURLOPT_SSL_VERIFYPEER => false,
	
			CURLOPT_USERAGENT      => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
			//CURLOPT_VERBOSE        => true,
			CURLOPT_URL            => $url ,
			CURLOPT_SSLCERT => "mlas.pem" ,
			CURLOPT_SSLCERTPASSWD => "abcd" ,
	
			CURLOPT_POSTFIELDS => $params,
		);

		curl_setopt_array($c , $options);

		$output = curl_exec($c);
		//flash_message("info", "output: $dump");
		//die($output);
		
		$oa = json_decode($output);
		$id = $_POST['repayment_id'];
		
		if($oa->SubLonPayRes->Stt == "Failed")
		{
			$submission_of_label = 'mlcb_application';
				
			if($oa->SubLonPayRes->Err == "LonAppNo is invalid.")
				$message = "<span class='redtext'>Submission of $submission_of_label to MLCB failed. LonAppNo: ".$oa->SubLonPayRes->LonAppNo." is invalid. Try downloading the report in MLCB Application page first.</span>";
			else 
				$message = "<span class='redtext'>Submission of $submission_of_label to MLCB failed.</span><br /><br />$output<br /><br />LonAppNo: ".$oa->SubLonPayRes->LonAppNo." - "."Error: ".$oa->SubLonPayRes->Err."<br /><br />";

			$action = "reject";
			$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => $action, 'module' => 'mlcb_application', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));

			flash_message("error", $message);
		}
		/* (2016-02-25)Ryan: 
		Some unexpected errors go here. 
		Resolves the issue where the system displays success mlcb submission when $oa is null because the $output returns an invalid json string.
		Based on my test, all issues are related to SOAP-ERROR so the code below will filter the string to get only the soap error message part.
		But added also a condition to get the first 497 characters of a long string $output value if $output is not related to soap error.
		*/
		elseif(!$oa)
		{
			if(strpos($output, 'SOAP-ERROR') !== false)
			{ 
				$start = strpos($output, 'SOAP-ERROR'); 
				$length = strpos($output, '"', $start) - $start; 
				$message = substr($output, $start, $length);
			}
			else
			{
				$message = substr($output, 0, 497) . '...';
			}

			$action = "reject";
			$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => $action, 'module' => 'mlcb_application', 'created_at' => date('Y-m-d H:i:s'), 'notes' => $message, 'params' => json_encode($params_array)));
			
			flash_message("error", $message);
		}
		else
		{
			$submission_message = 'Mlcb Application reject submitted to MLCB succesfully.';
			
			$message = "<span class='greentext'>$submission_message</span> Ref no: ".$oa->SubLonPayRes->DPRef;
			
			$action = "reject";
			$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => $oa->SubLonPayRes->DPRef, 'reference_id' => $id, 'action' => $action, 'module' => 'mlcb_application', 'created_at' => date('Y-m-d H:i:s'), 'params' => json_encode($params_array)));

			flash_message("success", $message);
			
			$this->submitted_to_mlcb = true;
		}
		goback();
		//die();
	}
	function get_context_menu($c)
	{
		$temp_context_menu = $this->context_menu;
//print $this->rset[$c]['created_on'];
//print date('d-m-Y');
		//remove menu
		if(trim($this->rset[$c]['date_created']) != date('Y-m-d'))
		{
			
			unset($this->context_menu['get_order_report']);
		}
		
		$context_menu =  $this->__call('get_context_menu', array($c));
		
		//bring back original context menu.
		$this->context_menu = $temp_context_menu;
		
		return $context_menu;
	}
	
}

//End
