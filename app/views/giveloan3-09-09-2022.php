<?php
//echo '<pre>'; print_r($_POST); echo '</pre>'; die();
$roles=session_get('roles');

$allow_to_edit_loan_plans =array('admin','Manager', 'Sub Admin', 'Manager Admin');
if(get_option("enable_rebate"))
	$glf_loan_plan_lock = 'readonly';

	//print "<pre>";print_r($roles);die();
	$allowEdit=0;
	foreach($roles as $role){
		//print $role;
		if(in_array($role, $allow_to_edit_loan_plans)){
			$allowEdit=1;
			
			
		}
	} 

if($allowEdit==1){
	$glf_loan_plan_lock = '';
}else{
	//$glf_loan_plan = 'readonly';
}	


$disable_borrower_annual_income_checks = get_option("disable_borrower_annual_income_checks");
if(!$disable_borrower_annual_income_checks) $disable_borrower_annual_income_checks = "0";	

$people_array = array("borrower1", "borrower2", "surety1", "surety2", "surety3", "surety4");
//$people_array = array("borrower1", "borrower2", "surety1", "surety2");

$id_type_hash = $this->db->get_hash("SELECT id, name FROM identification_types WHERE name not in ('Visit Pass')"); 

$mlcb_nationality_hash = $this->db->get_hash("SELECT id, name FROM countries WHERE name = 'Singapore Citizen'");
$mlcb_nationality_hash += $this->db->get_hash("SELECT id, name FROM countries WHERE name not in ('Singapore Permanent Resident', 'Singapore Citizen', 'Unknown', 'Non-S\'pore Citizen') AND name != '' ORDER BY name");
$mlcb_country_hash = $this->db->get_hash("(SELECT id, country FROM countries WHERE name = 'Singapore Citizen') UNION ALL (SELECT id, country FROM countries WHERE name not in ('Singapore Permanent Resident', 'Singapore Citizen') AND country != '' ORDER BY country)");

$ethnic_group_hash = $this->db->get_hash("SELECT id, name FROM ethnic_group");
$specialisation_hash = $this->db->get_hash("SELECT code, name FROM specialisations");
$position_hash = $this->db->get_hash("SELECT code, name FROM positions");
$property_ownership_hash = $this->db->get_hash("SELECT code, name FROM property_ownerships");
$acra_hash = $this->db->get_hash("SELECT id, description FROM acra_positions");
$business_type_hash = $this->db->get_hash("SELECT id, name FROM business_type WHERE mlcb_code != ''"); //var_dump($loan_purpose_data_set); die;

foreach($people_array as $p)
{
	$element_name = $p."_identification_types";
	$field_name = $p."_identification_type_id";
	$$element_name = drop_down_a($field_name, $id_type_hash, $_POST[$field_name], true);

	$element_name = $p."_countries";
	$field_name = $p."_country_id";
	$country_selected = (!empty($_POST[$field_name])) ? $_POST[$field_name] : 1;
	$$element_name = drop_down_a($field_name, $mlcb_nationality_hash, $country_selected, true);

	$element_name = $p."_ethnic_groups";
	$field_name = $p."_ethnic_group_id";
	$$element_name = drop_down_a($field_name, $ethnic_group_hash, $_POST[$field_name], true);

	$element_name = $p."_specialisation";
	$field_name = $p."_specialisation_code";
	$$element_name = drop_down_a($field_name, $specialisation_hash, $_POST[$field_name], true);

	$element_name = $p."_position";
	$field_name = $p."_position_code";
	$$element_name = drop_down_a($field_name, $position_hash, $_POST[$field_name], true);

	$element_name = $p."_country_address";
	$field_name = $p."_country_address_id";
	$country_address_selected = (!empty($_POST[$field_name])) ? $_POST[$field_name] : 1;
	$$element_name = drop_down_a($field_name, $mlcb_country_hash, $country_address_selected, true);

	$element_name = $p."_property_ownership";
	$field_name = $p."_property_ownership";
	$$element_name = drop_down_a($field_name, $property_ownership_hash, $_POST[$field_name], true);
	
	$element_name = $p."_acra_pos_id";
	$field_name = $p."_acra_pos_id";
	$$element_name = drop_down_a($field_name, $acra_hash, $_POST[$field_name], true);


	$element_name = $p."_ConCtyCode";
	$field_name = $p."_ConCtyCode";
	$$element_name = drop_down_a($field_name, isdCodeList(), $_POST[$field_name], true);


	$element_name = $p."_business_type_id";
	$field_name = $p."_business_type_id";
	$$element_name = drop_down_a($field_name, $business_type_hash, $_POST[$field_name], true);
}
// $borrower1_identification_types = drop_down_a("borrower1_identification_type_id", $id_type_hash, $_POST['borrower1_identification_type_id'], true);
// $borrower2_identification_types = drop_down_a("borrower2_identification_type_id", $id_type_hash, $_POST['borrower2_identification_type_id'], true);
// $surety1_identification_types = drop_down_a("surety1_identification_type_id", $id_type_hash, $_POST['surety1_identification_type_id'], true);
// $surety2_identification_types = drop_down_a("surety2_identification_type_id", $id_type_hash, $_POST['surety2_identification_type_id'], true);
// $surety3_identification_types = drop_down_a("surety3_identification_type_id", $id_type_hash, $_POST['surety3_identification_type_id'], true);
// $surety4_identification_types = drop_down_a("surety4_identification_type_id", $id_type_hash, $_POST['surety4_identification_type_id'], true);
$corporate_borrower1_identification_types = drop_down_a("corporate_borrower1_identification_type_id", $id_type_hash, $_POST['corporate_borrower1_identification_type_id'], true);


// if(get_option('enable_mlcb_integration')) $country_where_clause = "dp_code != ''"; else $country_where_clause = '1';
// $country_hash = $this->db->get_hash("SELECT id, name FROM countries WHERE name != 'Singapore Permanent Resident' AND $country_where_clause");


// $borrower1_countries = drop_down_a("borrower1_country_id", $mlcb_nationality_hash, $_POST['borrower1_country_id'], true);
// $borrower2_countries = drop_down_a("borrower2_country_id", $mlcb_nationality_hash, $_POST['borrower2_country_id'], true);
// $surety1_countries = drop_down_a("surety1_country_id", $mlcb_nationality_hash, $_POST['surety1_country_id'], true);
// $surety2_countries = drop_down_a("surety2_country_id", $mlcb_nationality_hash, $_POST['surety2_country_id'], true);
// $surety3_countries = drop_down_a("surety3_country_id", $mlcb_nationality_hash, $_POST['surety3_country_id'], true);
// $surety4_countries = drop_down_a("surety4_country_id", $mlcb_nationality_hash, $_POST['surety4_country_id'], true);
$corporate_borrower1_countries = drop_down_a("corporate_borrower1_country_id", $mlcb_nationality_hash, $_POST['corporate_borrower1_country_id'], true);
$cr_country_id = drop_down_a("cr_country_id", $mlcb_nationality_hash, $_POST['cr_country_id'], true);

$corporate_borrower1_business_type_id = drop_down_a("corporate_borrower1_business_type_id", $business_type_hash, $_POST['corporate_borrower1_business_type_id'], true);


$cr_business_type_id = drop_down_a("cr_business_type_id", $business_type_hash, $_POST['cr_business_type_id'], true);
$cr_acra_pos_id = drop_down_a("cr_acra_pos_id", $acra_hash, $_POST['cr_acra_pos_id'], true);

$cr_position_code = drop_down_a("cr_position_code", $position_hash, $_POST['cr_position_code'], true);
$cr_ethnic_group_id = drop_down_a("cr_ethnic_group_id", $ethnic_group_hash, $_POST['cr_ethnic_group_id'], true);
$cr_specialisation_code = drop_down_a("cr_specialisation_code", $specialisation_hash, $_POST['cr_specialisation_code'], true);
$cr_property_ownership = drop_down_a("cr_property_ownership", $property_ownership_hash, $_POST['cr_property_ownership'], true);
$cr_country_address_id = drop_down_a("cr_country_address_id", $mlcb_country_hash, $_POST['cr_country_address_id'], true);
// $borrower1_ethnic_groups = drop_down_a("borrower1_ethnic_group_id", $ethnic_group_hash, $_POST['borrower1_ethnic_group_id'], true);
// $borrower2_ethnic_groups = drop_down_a("borrower2_ethnic_group_id", $ethnic_group_hash, $_POST['borrower2_ethnic_group_id'], true);
// $surety1_ethnic_groups = drop_down_a("surety1_ethnic_group_id", $ethnic_group_hash, $_POST['surety1_ethnic_group_id'], true);
// $surety2_ethnic_groups = drop_down_a("surety2_ethnic_group_id", $ethnic_group_hash, $_POST['surety2_ethnic_group_id'], true);
// $surety3_ethnic_groups = drop_down_a("surety3_ethnic_group_id", $ethnic_group_hash, $_POST['surety3_ethnic_group_id'], true);
// $surety4_ethnic_groups = drop_down_a("surety4_ethnic_group_id", $ethnic_group_hash, $_POST['surety4_ethnic_group_id'], true);


// $borrower1_specialisation = drop_down_a("borrower1_specialisation_code", $specialisation_hash, $_POST['borrower1_specialisation_code'], true);
// $borrower2_specialisation = drop_down_a("borrower2_specialisation_code", $specialisation_hash, $_POST['borrower2_specialisation_code'], true);
// $surety1_specialisation = drop_down_a("surety1_specialisation_code", $specialisation_hash, $_POST['surety1_specialisation_code'], true);
// $surety2_specialisation = drop_down_a("surety2_specialisation_code", $specialisation_hash, $_POST['surety2_specialisation_code'], true);
// $surety3_specialisation = drop_down_a("surety3_specialisation_code", $specialisation_hash, $_POST['surety3_specialisation_code'], true);
// $surety4_specialisation = drop_down_a("surety4_specialisation_code", $specialisation_hash, $_POST['surety4_specialisation_code'], true);


// $borrower1_position = drop_down_a("borrower1_position_code", $position_hash, $_POST['borrower1_position_code'], true);
// $borrower2_position = drop_down_a("borrower2_position_code", $position_hash, $_POST['borrower2_position_code'], true);
// $surety1_position = drop_down_a("surety1_position_code", $position_hash, $_POST['surety1_position_code'], true);
// $surety2_position = drop_down_a("surety2_position_code", $position_hash, $_POST['surety2_position_code'], true);
// $surety3_position = drop_down_a("surety3_position_code", $position_hash, $_POST['surety3_position_code'], true);
// $surety4_position = drop_down_a("surety4_position_code", $position_hash, $_POST['surety4_position_code'], true);

// $borrower1_country_address = drop_down_a("borrower1_country_address_id", $mlcb_country_hash, $_POST['borrower1_country_address_id'], true);
// $borrower2_country_address = drop_down_a("borrower2_country_address_id", $mlcb_country_hash, $_POST['borrower2_country_address_id'], true);
// $surety1_country_address = drop_down_a("surety1_country_address_id", $mlcb_country_hash, $_POST['surety1_country_address_id'], true);
// $surety2_country_address = drop_down_a("surety2_country_address_id", $mlcb_country_hash, $_POST['surety2_country_address_id'], true);
// $surety3_country_address = drop_down_a("surety3_country_address_id", $mlcb_country_hash, $_POST['surety3_country_address_id'], true);
// $surety4_country_address = drop_down_a("surety4_country_address_id", $mlcb_country_hash, $_POST['surety4_country_address_id'], true);
$corporate_borrower1_country_address = drop_down_a("corporate_borrower1_country_address_id", $mlcb_country_hash, $_POST['corporate_borrower1_country_address_id'], true);
$corporate_borrower1_ConCtyCode = drop_down_a("corporate_borrower1_ConCtyCode", isdCodeList(), $_POST['corporate_borrower1_ConCtyCode'], true);
$cr_ConCtyCode = drop_down_a("cr_ConCtyCode", isdCodeList(), $_POST['cr_ConCtyCode'], true);

// $borrower1_property_ownership = drop_down_a("borrower1_property_ownership", $property_ownership_hash, $_POST['borrower1_property_ownership'], true);
// $borrower2_property_ownership = drop_down_a("borrower2_property_ownership", $property_ownership_hash, $_POST['borrower2_property_ownership'], true);
// $surety1_property_ownership = drop_down_a("surety1_property_ownership", $property_ownership_hash, $_POST['surety1_property_ownership'], true);
// $surety2_property_ownership = drop_down_a("surety2_property_ownership", $property_ownership_hash, $_POST['surety2_property_ownership'], true);
// $surety3_property_ownership = drop_down_a("surety3_property_ownership", $property_ownership_hash, $_POST['surety3_property_ownership'], true);
// $surety4_property_ownership = drop_down_a("surety4_property_ownership", $property_ownership_hash, $_POST['surety4_property_ownership'], true);

$selected_loan_type = $_POST['application1_loan_type_id'] ? $_POST['application1_loan_type_id'] : '2';
$selected_loan_purpose = $_POST['application1_loan_purpose_id'] ? $_POST['application1_loan_purpose_id'] : '7';
$selected_language = $_POST['disbursement1_language_code'] ? $_POST['disbursement1_language_code'] : 'en';

if (get_option("enable_mlcb_43")) {
	$mlcb_application_hash = $this->db->get_hash(
		"SELECT ma.id, CONCAT(ma.id, ' - ', ma.name, ' - $', ma.amount) as application_number 
		FROM mlcb_applications ma 
		LEFT JOIN disbursements d ON ma.id = d.mlcb_application_id 
		WHERE created_on = CURDATE() AND 
		d.account_number IS NULL AND 
		ma.status = '0' AND 
		(ma.mlcb_status = 'Can Proceed' OR ma.mlcb_status = 'Please proceed to approve Debt Consolidation Loan'  OR ma.mlcb_status = 'Please proceed for loan approval' OR ma.mlcb_status = 'Please revise the Loan Amount Requested as it exceeds the aggregate cap' ) AND 
		ma.deleted='0' AND 
		ma.downloaded='1'  AND 
		$ma_ro_where");
}else {
	$mlcb_application_hash = $this->db->get_hash(
		"SELECT ma.id, CONCAT(ma.id, ' - ', ma.name, ' - $', ma.amount) as application_number 
		FROM mlcb_applications ma 
		LEFT JOIN disbursements d ON ma.id = d.mlcb_application_id 
		WHERE created_on = CURDATE() AND 
		d.account_number IS NULL AND 
		ma.status = '0' AND 
		ma.deleted='0' AND 
		ma.downloaded='1' AND 
		$ma_ro_where");
}

// $mlcb_application_hash = $this->db->get_hash("SELECT ma.id, CONCAT(ma.id, ' - ', ma.name, ' - $', ma.amount) as application_number FROM mlcb_applications ma LEFT JOIN disbursements d ON ma.id = d.mlcb_application_id WHERE created_on = CURDATE() AND d.account_number IS NULL AND ma.status = '0' AND ma.deleted='0' AND ma.downloaded='1' AND $ma_ro_where");
//$mlcb_applications = drop_down("disbursement1_mlcb_application_id", "mlcb_applications", "id", "application_number", $selected_mlcb_application, "", true);
//29-05-2017
//ADDED OR CONDIOTION WITH DOWNLOAD STATUS TO SHOW LOAN APPLICATION IN LIST. THIS IS FOR BUG REPORTED FOR API PRIOR TO 4.3

$mlcb_applications = drop_down_a("disbursement1_mlcb_application_id", $mlcb_application_hash, $_POST['disbursement1_mlcb_application_id'], true, '', "Select MLCB Application");
if(get_option("show_branch_selection")){
	$branch_hash = $this->db->get_hash(
		"SELECT id, branch_name
		FROM branch");
		$vt_branch_id=$this->db->get_first("SELECT branch_id FROM vt_users WHERE id='".session_get('uid')."'");
		if(!empty($_SESSION['branch_session']) && empty($_POST['disbursement1_branch_id'])){
			$_POST['disbursement1_branch_id']=$_SESSION['branch_session'];
		}else if(!empty($vt_branch_id) && empty($_POST['disbursement1_branch_id'])){
			$_POST['disbursement1_branch_id']=$vt_branch_id;
		}
	if(!empty($_SESSION['branch_session'])){	
		$branch_ddl = drop_down("disbursement1_branch_id", "branch", "id", "branch_name", $_POST['disbursement1_branch_id'], "", true, false, '', false);
	}else if(!empty($vt_branch_id)){	
		$branch_ddl = drop_down("disbursement1_branch_id", "branch", "id", "branch_name", $_POST['disbursement1_branch_id'], "", true, false, '', true);
	}else{
		$branch_ddl = drop_down_a("disbursement1_branch_id", $branch_hash, $_POST['disbursement1_branch_id'], true, '', "Select Branch");
	}
	
	
}

if(get_option("enable_qiannow_system")){
	$referral_hash = $this->db->get_hash(
		"SELECT id, name
		FROM referral");
		
	$referral_ddl = drop_down_a("disbursement1_referral_id", $referral_hash, $_POST['disbursement1_referral_id'], true, '', "Select Referral");
	
	$source_of_fund_hash = $this->db->get_hash(
		"SELECT id, name
		FROM source_of_fund");
		
	$source_of_fund_ddl = drop_down_a("disbursement1_source_of_fund_id", $source_of_fund_hash, $_POST['disbursement1_source_of_fund_id'], true, '', "Select Source of found");
	
	
}



$mlcb_application_id = $_POST['disbursement1_mlcb_application_id'] ? $_POST['disbursement1_mlcb_application_id'] : $disbursement1_mlcb_application_id;
if($mlcb_application_id) {
	$corp_borr_type = $this->db->get_first("SELECT id.name FROM mlcb_applications m LEFT JOIN identification_types id ON id.id=m.identification_type_id WHERE m.id='$mlcb_application_id'");
	$cb_type_is_uen = ($corp_borr_type == "Unique Entity No");
}


$loan_types = drop_down("application1_loan_type_id", "loan_types", "id", "name", $selected_loan_type, "", true);

if($mode != "edit" && get_option('enable_mlcb_integration'))
{
	$mlcb_code_hash = $this->db->get_hash("SELECT id, name FROM loan_purposes WHERE mlcb_code != ''");
	$loan_purposes = drop_down_a("application1_loan_purpose_id", $mlcb_code_hash, $selected_loan_purpose, true);
}
else
	$loan_purposes = drop_down("application1_loan_purpose_id", "loan_purposes", "id", "name", $selected_loan_purpose, "", true);

$languages = drop_down("disbursement1_language_code", "vt_languages", "code", "name", $selected_language, "", true);


$loan_plans_hash = $this->db->get_hash("SELECT id, name FROM loan_plans");
$loan_plans = drop_down_a("disbursement1_loan_plan_id", $loan_plans_hash, $_POST['disbursement1_loan_plan_id'], true, '' , 'Select Plan');

$agent_clause = get_agent_books();
if($agent_clause) $agent_clause = "AND b.$agent_clause";
$book_hash = $this->db->get_hash("SELECT id, name FROM books b WHERE Bank = '1' AND name NOT IN('Bad Debt Book', 'Goodwill Book') $agent_clause");
$book_hash[0] = "Select";

$selected_book = $_POST['disbursement1_book_id'] ? $_POST['disbursement1_book_id'] : default_disbursement_book();
$selected_book1 = $_POST['disbursement1_book_id1'] ? $_POST['disbursement1_book_id1'] : '';
$books = drop_down_a("disbursement1_book_id", $book_hash, $selected_book, "", true);
$books1 = drop_down_a("disbursement1_book_id1", $book_hash, $selected_book1, "", true);

$payment_types = drop_down("disbursement1_payment_type_id", "payment_types", "id", "name", $_POST['disbursement1_payment_type_id'], "", true);
$payment_types1 = drop_down("disbursement1_payment_type_id1", "payment_types", "id", "name", $_POST['disbursement1_payment_type_id1'], "", true);

$if_hash = $this->db->get_hash("SELECT id, name FROM time_frequencies WHERE name IN('annually', 'monthly')");
$if_hash[0] = "Select";

$pf_hash = $this->db->get_hash("SELECT id, name FROM time_frequencies WHERE name IN('weekly', 'monthly', 'bi-monthly', 'quarterly') ORDER BY FIELD(name, 'weekly', 'monthly', 'bi-monthly', 'quarterly' )");
$pf_hash[0] = "Select";
$payment_frequencies = drop_down_a("disbursement1_payment_frequency_id", $pf_hash, $_POST['disbursement1_payment_frequency_id'], "", true);
//$interest_frequencies = drop_down("loan_plan1_interest_frequency_id", "time_frequencies", "id", "name", $_POST['loan_plan1_interest_frequency_id'], "", true);
$interest_frequencies = drop_down_a("loan_plan1_interest_frequency_id", $if_hash, $_POST['loan_plan1_interest_frequency_id'], "", true);

/* $selected_icm = $_POST['loan_plan1_interest_calculation_method_id'] ? $_POST['loan_plan1_interest_calculation_method_id'] : $this->db->get_first("SELECT id FROM interest_calculation_methods WHERE name = 'Compound Interest'");
$icm_hash = $this->db->get_hash("SELECT id, IF(name = 'Compound Interest', 'Reducing Interest', 'Rest Schedule') as name FROM interest_calculation_methods WHERE name = 'Compound Interest' or name = 'Rest Schedule'");
$interest_calculation_methods = drop_down_a("loan_plan1_interest_calculation_method_id", $icm_hash, $selected_icm); */

$selected_icm = $_POST['loan_plan1_interest_calculation_method_id'] ? $_POST['loan_plan1_interest_calculation_method_id'] : $this->db->get_first("SELECT id FROM interest_calculation_methods WHERE name = 'Simple Interest'");
$icm_hash = $this->db->get_hash("SELECT id, name FROM interest_calculation_methods WHERE name = 'Simple Interest'");
$interest_calculation_methods = drop_down_a("loan_plan1_interest_calculation_method_id", $icm_hash, $selected_icm);

//$ci_id = $this->db->get_first("SELECT id FROM interest_calculation_methods WHERE name = 'Compound Interest'");
//$interest_calculation_methods = drop_down("loan_plan1_interest_calculation_method_id", "interest_calculation_methods", "id", "name", $ci_id, "", true);

$account_number = get_next_account_number();
$date = date("d-m-Y");

$api_sites = $this->db->get_hash("SELECT id, name FROM api_connections");

if($_POST['borrower1_image']) $borrower1_image = BASEURL."files/borrower_images/".$_POST['borrower1_image'];
if($_POST['borrower2_image']) $borrower2_image = BASEURL."files/borrower_images/".$_POST['borrower2_image'];
if($_POST['surety1_image']) $surety1_image = BASEURL."files/borrower_images/".$_POST['surety1_image'];
if($_POST['surety2_image']) $surety2_image = BASEURL."files/borrower_images/".$_POST['surety2_image'];
if($_POST['surety3_image']) $surety3_image = BASEURL."files/borrower_images/".$_POST['surety3_image'];
if($_POST['surety4_image']) $surety4_image = BASEURL."files/borrower_images/".$_POST['surety4_image'];
if($_POST['corporate_borrower1_image']) $corporate_borrower1_image = BASEURL."files/borrower_images/".$_POST['corporate_borrower1_image'];

//new reports from dp
$credit_report_proxy_server = "http://46.137.243.57/dpapi/index.php";
$moneylender_code = $mcode = get_option("moneylender_code");
$moneylender_user_id  = $muserid = get_option("moneylender_user_id");
$credit_report_url = "$credit_report_proxy_server?MCode=$moneylender_code&MUserID=$moneylender_user_id";
$license_number = get_option("license_number");

if(get_option("enable_dp_reports"))
{
	$server="http://46.137.243.57/dpapi/mlind_report.php";
	$qmle_url="$server?LCode=$license_number&MCode=$mcode&MUserID=$muserid&Name=$name&report=qmle";
	$qmld_url="$server?LCode=$license_number&MCode=$mcode&MUserID=$muserid&Name=$name&report=qmld";
	$cbsi_url="$server?LCode=$license_number&MCode=$mcode&MUserID=$muserid&Name=$name&report=cbsi";
	$mli_url="$server?LCode=$license_number&MCode=$mcode&MUserID=$muserid&Name=$name&report=mli";
	$bri_url="$server?LCode=$license_number&MCode=$mcode&MUserID=$muserid&Name=$name&report=bri";
}

$giro_banks_hash = $this->db->get_hash("SELECT id, name FROM giro_banks WHERE id NOT IN ('39') ORDER BY name ASC");
$giro_banks_hash[0] = "Select";
$selected_giro_bank1 = $_POST['borrower1_giro_bank_id'] ? $_POST['borrower1_giro_bank_id'] : '';
$borrower1_giro_banks = drop_down_a("borrower1_giro_bank_id", $giro_banks_hash, $selected_giro_bank1, true);
$selected_giro_bank2 = $_POST['borrower2_giro_bank_id'] ? $_POST['borrower2_giro_bank_id'] : '';
$borrower2_giro_banks = drop_down_a("borrower2_giro_bank_id", $giro_banks_hash, $selected_giro_bank2, true);

?>
<!DOCTYPE html>
<html lang="en">
	<head>
	  	<meta charset="utf-8">
		<title></title>
		<link href="<?php echo EXTERNAL; ?>themes/omikron/css/menu.css" rel="stylesheet">
		<style>
			@import url(<?php echo EXTERNAL; ?>themes/blue2/font-awesome/css/font-awesome.min.css);

			#menu {height: 44px;float: right;background: hsl(-130, 60%, 50%); background: hsl(298, 30%, 34%); padding-right: 30px;}
			#menu a:hover {background: #222 !important;}

			ul.navigation-1 {background: none; border: 0 none; height: auto; float: left;}
			ul.navigation-1 li, ul.navigation-1 li:hover {background: none; border: 0 none;}
			ul.navigation-1 li a:link, ul.navigation-1 li a:visited {padding: 0 10px;}
			ul.navigation-1 li a:link, ul.navigation-1 li a:visited, ul.navigation-1 li .navigation-box li a:link, ul.navigation-1 li .navigation-box li a:visited, ul.navigation-1 li .navigation-box li a, ul.navigation-1 li .navigation-box h1 {color: white; font-size: 11px; font-weight: bold; line-height: 44px;} 
			ul.navigation-1 li a:hover, ul.navigation-1 li a:active, ul.navigation-1 li:hover>a {background: #222;}
			ul.navigation-1 li ul.navigation-2, .navigation-box {background: #333; border: 0 none; border-radius: 0; top: 100%;}
			ul.navigation-1 li:last-child ul.navigation-2, ul.navigation-1 li:nth-last-child(2) ul.navigation-2 {left: auto; right: 0;}
			ul.navigation-1 li ul.navigation-2 li a:active, ul.navigation-1 li ul.navigation-2 li a:hover, ul.navigation-1 li ul.navigation-2 li:hover>a {background: #222;}
			ul.navigation-1 li ul.navigation-2 li {background: transparent;}
			ul.navigation-1 li ul.navigation-2 li a:link, ul.navigation-1 li ul.navigation-2 li a:visited, ul.navigation-1 li ul.navigation-2 li a {border: 0 none;}

			ul.navigation-1 li ul.navigation-2 li ul.navigation-3 { border: 0 none; left: auto; right: 100%;}
			ul.navigation-1 li ul.navigation-2 li ul.navigation-3 li a:link, ul.navigation-1 li ul.navigation-2 li ul.navigation-3 li a:visited {background: #333; border: 0 none;}
			ul.navigation-1 li:last-child {border-radius: 0;}

			ul.navigation-1 li ul.navigation-2 li ul.navigation-3 li:last-child, ul.navigation-1 li ul.navigation-2 li ul.navigation-3 li:last-child a {border-radius: 0;}

			[href*='authentication/logout'] {font-size: 0 !important; height: 45px !important;}
			[href*='authentication/logout']:before {
				content: "\f011";
				font-family: FontAwesome;
				font-size: 15px;
			}

			#links {float: right; }
			#session_information
			{
				background:#ffffff; color: #000;
				border:1px solid #ccc;
				display:none; 
				position:absolute; top:30px; right: 0;
				padding:5px;
				
			}

			#session_information table {border-collapse: collapse;}

			#session_information th {text-align: left; white-space: nowrap;border-bottom: 1px solid #ccc;}
			#session_information td {border-bottom: 1px solid #ccc; padding: 5px;}

			#logout
			{
				z-index:4;
				position: absolute;
				top: 14px;
				right: 15px;
			}

			#logout a, #logout .context_menu span {background: none; border: 0 none; padding: 0; line-height: 13px; color: #fff; font-weight: bold; border-bottom: 1px dotted #fff; padding-bottom: 2px; margin: 0 5px;}
			#logout a {border-bottom: 0 none;}
			#logout a:hover {text-decoration: none;}
			#logout .context_menu_active {-webkit-box-shadow:0px 0px 0px #fff; -moz-box-shadow:0px 0px 0px #fff; box-shadow:0px 0px 0px #fff;}
			#logout .context_menu_active .context_menu_on {border-bottom: 0 none;}
			#logout div.context_menu div {-webkit-box-shadow:0px 0px 0px #fff; -moz-box-shadow:0px 0px 0px #fff; box-shadow:0px 0px 0px #fff; -webkit-border-radius:2px 2px 0 0; 	-moz-border-radius:2px 2px 0 0; border-radius:2px 2px 0 0; left: 3px; top: 100%; border: 1px solid #ccc;}
			#logout div.context_menu div ul {margin: 0;color: #000;}
			#logout div.context_menu div ul li a{line-height: 25px; border-bottom: 0 none; font-weight: normal; color: #000;}

			#logout #links {float: right; }
			#logout i { font-size: 15px; }

			#logout table a {color: #00a; padding: 5px 0; display: block;}

		</style>
		<style>
			<?php $this->load->view("form"); ?>
		</style>
		<style>
			* {box-sizing: border-box; -moz-box-sizing: border-box; padding: 0; margin: 0;}
			body {
				font-family: arial; 
				font-size: 11px;
				color: #000;
			}
			a {color: #333; text-decoration: none;}
			h1, h1 a {
				color: #333; font-size: 14px; text-decoration: none; padding: 15px 0;
			}
			#control_bar { padding: 0 30px; float: right;}
			#control_bar a {display: block; float: left; line-height: 45px; margin-left: 20px; font-size: 13px; font-weight: bold; color: white;}
			#search_box { padding: 10px 10px 0 10px;  float: left;}
			#search_box input, #search_box i, #search_box select, .step-number {
				float: left; _margin-right: 5px;
				border: 0 none;
			}
			#search_box input[type="text"] {box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.35); margin-right: 0;}
			#search_box .green_button {
				margin-left: 0;
				border-radius: 0 3px 3px 0;
				padding: 7px 10px 5px 10px;
			}
			.step-number {
				background: white;
				border-radius: 3px 0 0 3px;
				display: block;
				line-height: 24px;
				font-size: 12px;
				font-weight: bold;
				width: 24px;
				text-align: center;
				margin-left: 10px;
				margin-right: 0;
				background: -webkit-linear-gradient(yellow, orange);
			}
			.step-number:first-of-type {
				margin-left: 0;
			}
			#disbursement_form {
				width: 70%;
				overflow: hidden;
				border-right: 1px solid #999;
				border-left: 1px solid #999;
			}
			#borrower_box, #disbursement1, #ps1, #loan_plan1 {width: 32%; overflow: hidden; float: left; border-right: 1px solid #999; padding: 10px;}
			#disbursement1 {min-height: 800px;}
			#ps1, #loan_plan1 {width: 36%; border-right: 0 none;}
			#borrower_box header, #disbursement1 header, #ps1 header, #loan_plan1 header {
				background: #7f8c8d;
				overflow: hidden;
				_border-radius: 3px;
			}
			#borrower_box header a, header p {
				color: white;
				padding: 6px;
				display: block; 
				float: left;
				font-weight: bold;
			}
			header p {
				float: none; text-transform: uppercase; text-align: center;
			}
			#borrower_box header a.active
			{
				background: #2c3e50;
				color: white;
			}
			#header {
				_padding: 5px;
				overflow: hidden;
				_border-bottom: 1px solid #999;
				background: #0E3246;
				background: hsl(-130, 60%, 50%);
				background: hsl(298, 30%, 34%);
			}
			#interview_results, #un_results {
				float: left;
				width: 0%;
				overflow: hidden;
				position: relative;
			}
			/*#interview_results {
				display: block;
				width: 30%;
			}*/
			#interview_results .site_data, #un_results .site_data {
				margin: 0 5px;
				clear: both;
			}
			#interview_results h2, #un_results h2 {
				margin-bottom: 10px;
				margin-top: 20px;
				border-radius: 3px 0 0 3px;
				background: linear-gradient(#7f8c8d, #6e7b7c);
				font-size: 12px;
				padding: 5px 10px;
				color: white;
				display: inline-block;
				position: relative;
			}
			#interview_results h3, #un_results h3 {
				font-size: 12px;
			}
			#interview_results table, #un_results table {
				width: 100%;
			}
			.hide_interview_results, .hide_un_results {
				font-family: entypo;
				font-size: 50px;
				_position: absolute; _top: 0px; _right: 10px;
				cursor: pointer;
				float: right; margin-right: 10px;
				color: #7f8c8d;
				font-weight: normal;
				opacity: 0.5;
			}
			.hide_interview_results:hover, .hide_un_results:hover {
				opacity: 1;
			}
			.print_interview_results {
				float: right;
				margin: 15px 15px 0 0;
			}
			#ps1 table {
				width: 100%;
				border-right: 0 none;
			}
			#ps1 table td {
				padding: 0;
			}
			#ps1 table td:first-child, #ps1 table th:first-child {
				border-left: 0 none;
			}
			#ps1 #ps_total_row td {
				padding: 7px;
				background: rgba(0, 0, 0, 0.2);
				font-weight: bold;
			}
			#ps1 input, #ps1 .input {
				font-size: 11px; padding: 5px; border: 0 none; display: block; float: left; width: 100%;
			}
			
			.input {
				padding: 10px; border: 1px solid white; display: inline-block; width: 160px; position: relative;
			}
			textarea[readonly], input[disabled] {
				background: #ddd !important;
			}
			
			
			#uid_search {
				margin-right: 5px;
				width: 90px;
			}
			#uid_search_button {
				background-image: linear-gradient(rgba(255, 255, 255, .15), rgba(0, 0, 0, .15));
				background-color: rgba(0, 113, 0, 1);
			}
			.pulsating {
				-webkit-animation: pulse .3s infinite alternate;
			}
			@-webkit-keyframes pulse {
				to { background-color: rgba(194, 194, 50, 1);}
			}
			
			
			#disbursement1_loan_plan_id {
				width: auto !important;
				margin-right: 5px;
			}
			.input span {
				text-transform: lowercase;
			}
			.input-head {
				width: 65px; float: left; display: block; padding: 5px 0;
				_border: 1px solid white;
				margin: 5px;
			}
			.input-container input, .input-container select, .input-container textarea {
				width: 100% !important;
			}
			.input-container.hidden {
				display: none;
			}
			option {
				color: black;
			}
			textarea {
				height: 50px;
			}
			#disbursement1_Remarks {
				height: 75px;
			}
			.input-container {
				float: left;
				width: 50%;
				_margin-left: -1px;
				margin-bottom: 5px;
				position: relative;
			}
			.input-container.full {
				width: 100%;
			}
			.input-container.required .input-label {
				color: red;
			}
			.input.button {
				background: white;
				color: #2c3e50;
			}
			.input-container.required::before {
				content: '';
				height: 19px;
				position: absolute;
				top: 0; left: 0;
				border: 2px solid #e74c3c;
			}
			
			table {
				border-right: 1px solid white;
				border-bottom: 1px solid white;
				margin-bottom: 10px;
				border-collapse:collapse;
			}
			table th {
				background: rgba(0, 0, 0, 0.2);
			}
			table td, table th {
				border-top: 1px solid white;
				border-left: 1px solid white;
				padding: 5px;
				font-size: 10px;
			}
			.input-label {
				_color: #222;
				font-size: 11px;
				display: block;
				height: 13px;
				overflow: hidden;
				margin-top: 2px;
			}
			
			fieldset {
				border: 0 none;
				margin-bottom: 5px;
				padding: 5px 0;
				border-bottom: 3px double #999;
			}
			
			.api_fetch, #un_results .un_search {
				background: linear-gradient(green, darkgreen); 
				padding: 5px 10px;
				opacity: 1;
				border-radius: 0 3px 3px 0;
				_border-radius: 3px;
				_margin-left: 10px;
				_display: none;
				color: white;
				position: absolute; top: 0; left: 100%;
			}
			
			#session_message {
				padding: 10px 10px 5px 10px;
				border-bottom: 1px solid #999;
			}
			#session_message:empty {
				display: none;
			}
			#session_message li {
				padding: 10px;
				margin-bottom: 5px;
				display: block;
				font-weight: bold;
				list-style-type: none;
			}
			#session_message .message_error li {
				color: #FFF;
				background: #7C1D1D;
			}
			#session_message .message_success li {
				color: #FFF;
				background: #1D7C3B;
			}
			#session_message .message_info li {
				color: #FFF;
				background: #4DCCCC;
			}
			#session_message a{color: #fff; border-bottom: 1px solid white; padding-bottom: 2px; text-decoration: none;}
			
			/*Webcam styles*/
			.webcam_input_icon {
				display: block; 
				color: white; 
				font-family: entypo; 
				font-size: 31px;
				line-height: 14px;
				font-weight: normal;
			}
			.webcam_input_button {
				padding: 5px;
			}
			.webcam_input {
				display: none;
			}
			#borrower1_thumb, #borrower2_thumb, #surety1_thumb, #surety2_thumb, #surety3_thumb, #surety4_thumb, #corporate_borrower1_thumb {
				position: absolute;
				top: 0;
				right: 0;
				width: 80px;
				height: 60px;
			}
			
			#borrower1_name, #borrower2_name, #surety1_name, #surety2_name, #surety3_name, #surety4_name, #corporate_borrower1_contact_person, 
			#borrower1_pincode, #borrower2_pincode, #surety1_pincode, #surety2_pincode, #surety3_pincode, #surety4_pincode, 
			#borrower1_business_pincode, #borrower2_business_pincode, #surety1_business_pincode, #surety2_business_pincode, #surety3_business_pincode, #surety4_business_pincode, #borrower1_hand_phone, #borrower1_home_phone {
				width: 68% !important;
				margin-right: 2%;
				float: left;
			}
			.input-container .un-search-button, #po-search-button, .input-container input.business_inline_po_search {
				float: left;
				width: 30% !important;
				padding: 7px 0 5px 0;
			}
			input.inline_phone_search {
				float: left;
				width: 30% !important;
				padding: 7px 0 5px 0;
			}
			.disabled {
				opacity: 0.5;
			}
			#credit_report_buttons {
				margin: 15px 5px 0 5px;
				overflow: hidden;
			}
			#credit_report_buttons .green_button {
				display: none;
				padding: 7px 10px 5px 10px;
				float: left;
				border-radius: 0;
				border-right: 1px solid darkgreen;
				font-size: 10px;
			}
			#credit_report_buttons .green_button:hover {
				background: linear-gradient(darkgreen, green);
			}
			#credit_report_buttons .green_button:last-child {
				border-radius: 0 3px 3px 0;
				border-right: none;
			}
			#credit_report_buttons .step-number {
				width: auto; padding: 0 10px;
			}
			
			@font-face {
				font-family: 'entypo';
				src: url('<?php echo EXTERNAL; ?>themes/blue1/entypo.ttf');
			}
			
			.select-disabled {
				background-color: #ddd;
			}
		</style>
	</head>
	<body class="page_glf">
		<?php $this->load->view('topmenu'); ?>
		<div id="giveloan_form" class="giveloan3">
			<div id="header">
				<div id="search_box">
					<span class="step-number">1</span>
					<?php if($mode != "edit" && get_option('enable_mlcb_integration')) { ?>
					<div style="width: 150px; float: left;"><?php echo $mlcb_applications; ?></div>
					<?php } ?>
					<input type="hidden" name="application_mode" id="application_mode" value="<?php echo ($mode == "edit")? 'edit': 'add'; ?>" />
					<input style="<?php if($mode != "edit" && get_option('enable_mlcb_integration')) { ?>display: none;<?php } ?>" type="text" name="uid_search" id="uid_search"/>
					<input type="hidden" name="" id="api_uid"/>
					<i id="uid_search_button" class="icon-search green_button"></i>
					
					<span class="step-number">2</span>
					<input type="button" name="api_fetch_all" id="api_fetch_all" value="Interview" class="green_button"/>
					
					<span class="step-number">3</span>
					<?php echo $loan_plans; ?>

					<span class="step-number">4</span>
					<input type="button" id="submit_form" name="submit" value="Submit" class="green_button <?php // if(!$_POST['corporate_borrower1_uid'] && !$_POST['corporate_borrower1_company_name']) { echo 'disabled'; ?><?php // } ?>"/>
					<input type="hidden" id="borrower1_os_loan_amount" />
				</div>

				<div id="logout">
					<div id="links">
						<a onclick="$('#session_information').toggle();" class="hilink"><i class="icon-user"></i></a>
					
						<div id="session_information">
							<table>
								<tr><th><?php echo translate('Username:'); ?> </th><td><?php echo session_get('username'); ?></td></tr>
								<tr><th><?php echo translate('Role:'); ?> </th><td><?php echo session_get('role_label'); ?></td></tr>
								<tr><th><?php echo translate('Login Time:'); ?> </th><td><?php echo date('d-M-Y h:i:s A' , session_get('login_time')); ?></td></tr>
								<tr><th><?php echo translate('Current IP:'); ?> </th><td><?php echo $_SERVER['REMOTE_ADDR']; ?></td></tr>
								<tr><th><?php echo translate('Language:'); ?> </th><td><?php echo session_get('language'); ?></td></tr>
								<tr><th><?php echo translate('Locale:'); ?> </th><td><?php echo setlocale(LC_ALL, 0); ?></td></tr>
								<tr><th><?php echo translate('Timezone:'); ?> </th><td><?php echo date_default_timezone_get()." ".date('P'); ?></td></tr>
								<?php 
								//Link to user settings page
								if( session_get('uid') > 0 )
								{
									echo "<tr><th colspan='2'><a class=\"logout\" href=\"" . site_url('user_setting') . "\">" . translate('Settings') . "</a></th></tr>";
								}
								?>
							</table>
						</div>
					</div>
				</div>
			</div>
			<div id="interview_results">
				<span class="hide_interview_results">&#10062;</span>
				<span class="print_interview_results green_button">Print</span>
				<?php if(get_option("enable_dp_reports")) { ?>
				<div id="credit_report_buttons">
					<span class="step-number">DP Reports</span>
					<a href="" data-url="<?php echo $qmle_url; ?>" class="credit_report_url green_button qmle" target="_blank">QMLE</a>
					<a href="" data-url="<?php echo $qmld_url; ?>" class="credit_report_url green_button qmld" target="_blank">QMLD</a>
					<a href="" data-url="<?php echo $cbsi_url; ?>" class="credit_report_url green_button cbsi" target="_blank">CBSI</a>
					<a href="" data-url="<?php echo $mli_url; ?>" class="credit_report_url green_button mli" target="_blank">MLI</a>
					<a href="" data-url="<?php echo $bri_url; ?>" class="credit_report_url green_button bri" target="_blank">BRI</a>
					<div style="clear: both; overflow: hidden;">
						<input type="text" class="qmle_input" id="qmle_unit_no" style="width: 100px; float: left;" placeholder="Unit No."/>
						<input type="text" class="qmle_input" id="qmle_loan_amount" style="width: 100px; float: left;" placeholder="Loan Amount"/>
						<input type="text" class="qmle_input" id="qmle_postal_code" style="width: 100px; float: left;" placeholder="Postal Code"/>
						<p style="clear: both;">[additional fields for QMLE report]</p>
					</div>
				</div>
				<?php } ?>
				<div class="site_data">
					<h2>
						<?php echo get_option("application_title"); ?>
						<a href="#" rel="0" class="button api_fetch">Fetch</a>	
					</h2>
					<div class="api_data"></div>
				</div>
				<?php foreach($api_sites as $id => $name) { ?>
				<div class="site_data">
					<h2>
						<?php echo $name; ?>
						<a href="#" rel="<?php echo $id; ?>" class="button api_fetch <?php echo str_replace(" ", "_", strtolower($name)); ?>">Fetch</a>
					</h2>
					<?php if($name == "MLAS" && false) { ?> <p style="font-weight: bold; color: #a00;">Dear Members, please drop us an email if you haven't received the membership certificate. For members who haven't renewed with us, please do so by 15th May 2016</p> <?php } ?>
					<div class="api_data">
						
					</div>
				</div>
				<?php } ?>
			</div>
			<div id="un_results">
				<span class="hide_un_results">&#10062;</span>
				<div class="site_data un_search_results" id="un_search_results">
					<h2>
						UN Records
						<a href="#" class="button un_search">Fetch</a>	
					</h2>
					<br />
					<span class="print_un_results green_button">Print</span>
					<div class="api_data"></div>
				</div>
			</div>
			<form id="disbursement_form" class="" action="" method="post">
				<input type="hidden" name="submitted" value="submitted" />
				<input type="hidden" name="regs" value="oct2015" />
				<div id="session_message"><?php echo $this->message->get_session_messages(); ?></div>
				<div id="borrower_box">
					<header id="borrower_switch">
						<p>BUYER DETAILS</p>
						<a href="#" class="active">B1</a>
						<!-- <a href="#">B2</a>
						<a href="#">S1</a>
						<a href="#">S2</a>
						<a href="#">S3</a>
						<a href="#">S4</a>
						<a href="#">Corp Borr</a> -->
					</header>
					<?php 
					$array = array("borrower1");
					//$array = array("borrower1", "borrower2", "surety1", "surety2");
					//print_r($_POST); die();
					foreach($array as $v) { ?>
					<div id="<?php echo $v; ?>_entry" class="borrower_entry entry">
						<fieldset>
							<div class="input-container">
								<span class="input-label">ID Number</span>
								<input type="text" name="<?php echo $v; ?>_uid" id="<?php echo $v; ?>_uid" class="required" value="<?php echo $_POST[$v.'_uid']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label"></span>
								<?php
								
								if($v != "borrower1") { ?>
								<div class="blue_button inline_uid_search" data-link="<?php echo $v; ?>" style="margin: 0 0 0 5px;">Search</div><br style="clear:both">
								<?php } else { ?>
								<?php } 
								?>
								
							</div>
							
							<div class="input-container" style="margin-bottom:20px;clear:both; width: 150px;">
								<span class="input-label"></span>
								
								<div id="cam_init_<?=$v?>" class="blue_button webcam_input_button" onClick="invoke_cam('<?=$v?>')" style="margin: 0 0 0 5px; float: left;"><span class="webcam_input_icon">&#128247;</span></div>
								
								<div id="cam_click_<?=$v?>" class="blue_button webcam_input_button" onClick="take_snapshot('<?=$v?>')" style="margin: 0 0 0 5px; float: left; display: none;"><span class="webcam_input_icon">&#128247;</span></div>

								<?php $a = $v."_image"; ?>
								<img id="<?php print $v;?>_thumbs" src="<?php echo $$a; ?>" style="float: left; margin-left: 5px;width:80px; height: 60px; <?php if(empty($$a)){  echo 'display: none;'; }?>" />
								<div id="<?php print $v;?>_visitor_face" width="80" height="60" style="float: left; margin-left: 5px; margin-top: 5px;">
									
								</div>
								
								
							</div>
							
							
							<?php //if($v == "borrower1") { ?>
							<div class="input-container full webcam_input">
								<!--<span class="input-label"></span>-->
								<div id="webcam_<?php print $v;?>"></div>
								<br />
								<div class="blue_button" onClick="webcam_<?php print $v;?>.configure()">Configure</div>
        						<div class="green_button" onClick="webcam_<?php print $v;?>.snap()">Take Snapshot</div>
							</div>
							<div class="input-container full">
								<!--<span class="input-label"></span>-->
								<!--<img id="borrower1_image_tag" src="<?php echo $borrower1_image; ?>" <?php if(!$_POST['borrower1_image']) { ?>style="display: none;"<?php } ?>/>-->
        						<input type="hidden" name="<?php print $v;?>_image" id="<?php print $v;?>_image" value="<?php $a = $v."_image"; echo $_POST[$a]; ?>"/>
							</div>
							<?php //} ?>
							<div class="input-container full">
								<span class="input-label">Name</span>
								<input type="text" name="<?php echo $v; ?>_name" id="<?php echo $v; ?>_name" class="required" value="<?php echo $_POST[$v.'_name']; ?>">
								<!-- <input type="button" name="" value="PMFT Search" class="green_button un_search un-search-button" data-module="<?php echo $v; ?>"/> -->
								<input type="hidden" name="<?php echo $v; ?>_business_type_id" id="<?php echo $v; ?>_business_type_id" value='2'>
							</div>
							<?php /*
							<div class="input-container" style='border:solid 1px red;'>
								<span class="input-label">Business Type</span>
								<?php $q = $v."_business_type_id"; echo $$q; ?>
							</div>
							*/
							?>
							<div class="input-container" style="display:none;" >
								<span class="input-label">Customer Consent</span>
								<select name="<?php echo $v; ?>_LonCon" id="<?php echo $v; ?>_LonCon" >
									<option>Select</option>
									<option <?php if(ucwords($_POST[$v.'_LonCon']) == 'Yes') echo 'selected="selected"'?> value="Yes" >Yes</option>
									<option <?php if(ucwords($_POST[$v.'_LonCon']) == 'No') echo 'selected="selected"'?> value="No">No</option>
								</select>
							</div>
							<div class="input-container">
								<span class="input-label">Gender</span>
								<select name="<?php echo $v; ?>_gender" id="<?php echo $v; ?>_gender" >
									<option>Select</option>
									<option <?php if(ucwords($_POST[$v.'_gender']) == 'Female') echo 'selected="selected"'?> >Female</option>
									<option <?php if(ucwords($_POST[$v.'_gender']) == 'Male') echo 'selected="selected"'?> >Male</option>
								</select>
							</div>
							<?php 
							/*
							<div class="input-container">
								<span class="input-label">DOB</span>
								<input type="text" name="<?php echo $v; ?>_dob" id="<?php echo $v; ?>_dob" class="required datepicker" data-format="dd-mm-yy" value="<?php echo $_POST[$v.'_dob']; ?>"/>
							</div>
							*/
							?>
							<div class="input-container hidden">
								<span class="input-label">Annual Income</span>
								<input type="text" name="<?php echo $v; ?>_annual_income" id="<?php echo $v; ?>_annual_income" class="required" value="<?php echo $_POST[$v.'_annual_income']; ?>"
								<?php // if ($mode=='edit') echo "readonly" ?> >
							</div>
							<div class="input-container">
								<span class="input-label">ID Type</span>
								<?php $q = $v."_identification_types"; echo $$q; ?>
							</div>
							<div class="input-container">
								<span class="input-label">Nationality</span>
								<?php $q = $v."_countries"; echo $$q; ?>
							</div>
							<div class="input-container hidden">
								<span class="input-label">Ethnic Group</span>
								<?php $q = $v."_ethnic_groups"; echo $$q; ?>
							</div>
							<div class="input-container hidden">
								<span class="input-label">Specialisation</span>
								<?php $q = $v."_specialisation"; echo $$q; ?>
							</div>
							<div class="input-container <?php echo ($_POST[$v.'_specialisation_code'] == "OTHERS")? '': 'hidden'; ?> full">
								<span class="input-label">Other Specialisation</span>
								<?php //$q = $v."_other_specialisation"; echo $$q; ?>
								<input type="text" name="<?php echo $v; ?>_other_specialisation" id="<?php echo $v; ?>_other_specialisation" class="required other_specialisation" value="<?php echo $_POST[$v.'_other_specialisation']; ?>">
							</div>
						</fieldset>
						<fieldset>
							<div class="input-container">
								<span class="input-label">Current Employer</span>
								<input type="text" name="<?php echo $v; ?>_company" id="<?php echo $v; ?>_company" value="<?php echo $_POST[$v.'_company']; ?>"/>
							</div>
							<div class="input-container full hidden">
								<span class="input-label">Position</span>
								<?php $q = $v."_position"; echo $$q; ?>
							</div>
							<div class="input-container <?php // echo ($_POST[$v.'_position_code'] == "OTHERS")? '': 'hidden'; ?>">
								<span class="input-label">Position</span>
								<input type="text" name="<?php echo $v; ?>_designation" id="<?php echo $v; ?>_designation" value="<?php echo $_POST[$v.'_designation']; ?>"/>
							</div>
						</fieldset>
						<fieldset>
							<div class="input-container full">
								<span class="input-label">Postal Code</span>
								<input type="text" name="<?php echo $v; ?>_pincode" id="<?php echo $v; ?>_pincode" value="<?php echo $_POST[$v.'_pincode']; ?>"/>
								<input type="button" name="" id="po-search-button" value="PO Search" class="green_button inline_po_search" data-link="<?php echo $v; ?>"/>
							</div>
							<div class="input-container full">
								<span class="input-label">Country of Address</span>
								<?php $q = $v."_country_address"; echo $$q; ?>
							</div>
							<!-- <div class="input-container full">
								<span class="input-label">Property Ownership</span>
								<?php $q = $v."_property_ownership"; echo $$q; ?>
							</div>
							<div class="input-container full" >
								<span class="input-label">Type of Residential / Incorporation Property</span>
								<select name="<?php echo $v; ?>_ProTyp" id="<?php echo $v; ?>_ProTyp" >
									<option>Select</option>
									<option <?php if(strtolower($_POST[$v.'_ProTyp']) == 'l') echo 'selected="selected"'?> value="L" >Landed</option>
									<option <?php if(strtolower($_POST[$v.'_ProTyp']) == 'nl') echo 'selected="selected"'?> value="NL" >Non-Landed</option>
								</select>
							</div>
							<div class="input-container full <?php print in_array($v,array('borrower1','borrower2'))?'acra_div':'';?>" style="display:none;">
								<span class="input-label">ACRA Position</span>
								<?php $q = $v."_acra_pos_id"; echo $$q; ?>
							</div> -->
							<div class="input-container" >
								<span class="input-label">Block</span>
								<input type="text" name="<?php echo $v; ?>_blk" id="<?php echo $v; ?>_blk" value="<?php echo $_POST[$v.'_blk']; ?>"/>
							</div>
							<div class="input-container" >
								<span class="input-label">Unit No</span>
								<input type="text" name="<?php echo $v; ?>_unit" id="<?php echo $v; ?>_unit" value="<?php echo $_POST[$v.'_unit']; ?>"/>
							</div>
							<div class="input-container full" >
								<span class="input-label">Street</span>
								<input type="text" name="<?php echo $v; ?>_street" id="<?php echo $v; ?>_street" value="<?php echo $_POST[$v.'_street']; ?>"/>
							</div>
							<div class="input-container full" >
								<span class="input-label">Building</span>
								<input type="text" name="<?php echo $v; ?>_building" id="<?php echo $v; ?>_building" value="<?php echo $_POST[$v.'_building']; ?>"/>
							</div>
							
							<div class="input-container full">
								<span class="input-label">Address</span>
								<textarea name="<?php echo $v; ?>_address1" id="<?php echo $v; ?>_address1" maxlength="200"><?php echo $_POST[$v.'_address1']; ?></textarea>
							</div>
							<div class="input-container full">
								<span class="input-label" style="width:50%; display:inline-block;">Employer Address</span> <span style="width:44%; float:right; display:inline-flex;"> <input type="checkbox" style="dislay:inline-block;width:15% !important;" id="<?php echo $v; ?>_address1_copy" name="<?php echo $v; ?>_address1_copy">Copy above address </span>
								<textarea name="<?php echo $v; ?>_address2" id="<?php echo $v; ?>_address2" maxlength="200"><?php echo $_POST[$v.'_address2']; ?></textarea>
							</div>
							<!-- <div class="input-container full">
								<span class="input-label">Business Postal Code</span>
								<input type="text" name="<?php echo $v; ?>_business_pincode" id="<?php echo $v; ?>_business_pincode" value="<?php echo $_POST[$v.'_business_pincode']; ?>"/>
								<input type="button" name="" id="<?php echo $v; ?>-business-po-search-button" value="PO Search" class="green_button inline_po_search business_inline_po_search" data-link="<?php echo $v.'_business'; ?>"/>
							</div> -->
							<div class="input-container full">
								<span class="input-label">Customer Remarks</span>
								<textarea name="<?php echo $v; ?>_borrower_remarks" id="<?php echo $v; ?>_borrower_remarks"><?php echo $_POST[$v.'_borrower_remarks']; ?></textarea>
							</div>
						</fieldset>
						<fieldset>
							<!-- <div class="input-container full" >
								<span class="input-label">Country Code</span>
								<?php $q = $v."_ConCtyCode"; echo $$q; ?>
							</div> -->
							
							<div class="input-container full">
								<span class="input-label">Contact Number</span>
								<input type="text" name="<?php echo $v; ?>_hand_phone" id="<?php echo $v; ?>_hand_phone" value="<?php echo $_POST[$v.'_hand_phone']; ?>"/>
								<input type="button" name="" id="<?php echo $v; ?>-hand_phone-po-search-button" value="Search" class="green_button inline_phone_search" data-link="<?php echo $v.'_hand_phone'; ?>"/>
							</div>
							<div class="input-container full">
								<span class="input-label">Home Phone</span>
								<input type="text" name="<?php echo $v; ?>_home_phone" id="<?php echo $v; ?>_home_phone" value="<?php echo $_POST[$v.'_home_phone']; ?>"/>
								<input type="button" name="" id="<?php echo $v; ?>-home_phone-po-search-button" value="Search" class="green_button inline_phone_search" data-link="<?php echo $v.'_home_phone'; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">Office Phone</span>
								<input type="text" name="<?php echo $v; ?>_work_phone" id="<?php echo $v; ?>_work_phone" value="<?php echo $_POST[$v.'_work_phone']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">SMS Phone</span>
								<input type="text" name="<?php echo $v; ?>_sms_phone" id="<?php echo $v; ?>_sms_phone" value="<?php echo $_POST[$v.'_sms_phone']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">Email</span>
								<input type="text" name="<?php echo $v; ?>_email" id="<?php echo $v; ?>_email" value="<?php echo $_POST[$v.'_email']; ?>" />
							</div>
							
							<?php if($v == "borrower1" || $v == "borrower2") { ?>
							<div class="input-container">
								<span class="input-label"></span>
								<div class="blue_button nok" style="margin: 0 0 0 5px;">Add NOK</div>
							</div>
							<!-- NOK stuff -->
							<div class="input-container">
								<span class="input-label">NOK Name</span>
								<input type="text" name="<?php echo $v; ?>_nok_name" id="<?php echo $v; ?>_nok_name" value="<?php echo $_POST[$v.'_nok_name']; ?>" />
							</div>
							<div class="input-container">
								<span class="input-label">NOK Contact</span>
								<input type="text" name="<?php echo $v; ?>_nok_contact" id="<?php echo $v; ?>_nok_contact" value="<?php echo $_POST[$v.'_nok_contact']; ?>" />
							</div>
							<div class="input-container">
								<span class="input-label">NOK Relation</span>
								<input type="text" name="<?php echo $v; ?>_nok_relation" id="<?php echo $v; ?>_nok_relation" value="<?php echo $_POST[$v.'_nok_relation']; ?>" />
							</div>
							<div class="input-container">
								<span class="input-label">Remarks</span>
								<input type="text" name="<?php echo $v; ?>_remarks" id="<?php echo $v; ?>_remarks" value="<?php echo $_POST[$v.'_remarks']; ?>" />
							</div>
							<!-- NOK stuff -->
						</fieldset>
						<!-- <fieldset> -->
							<!-- GIRO stuff -->
							<!-- <div class="input-container">
								<span class="input-label">GIRO Bank ID</span>
								<?php $q = $v."_giro_banks"; echo $$q; ?>
							</div>
							<div class="input-container">
								<span class="input-label">Bank Account No</span>
								<input type="text" name="<?php echo $v; ?>_bank_account_number" id="<?php echo $v; ?>_bank_account_number" value="<?php echo $_POST[$v.'_bank_account_number']; ?>"/>
							</div> -->
							<!-- <div class="input-container">
								<span class="input-label">GIRO Bank</span>
								<input type="text" name="<?php echo $v; ?>_giro_bank" id="<?php echo $v; ?>_giro_bank" value="<?php echo $_POST[$v.'_giro_bank']; ?>"/>
							</div> --> 
							<!-- <div class="input-container">
								<span class="input-label">GIRO Branch</span>
								<input type="text" name="<?php echo $v; ?>_giro_branch" id="<?php echo $v; ?>_giro_branch" value="<?php echo $_POST[$v.'_giro_branch']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">GIRO Account No</span>
								<input type="text" name="<?php echo $v; ?>_giro_account_number" id="<?php echo $v; ?>_giro_account_number" value="<?php echo $_POST[$v.'_giro_account_number']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">GIRO Approval Date</span>
								<input type="text" class="datepicker" data-format="dd-mm-yy" name="<?php echo $v; ?>_giro_approval_date" id="<?php echo $v; ?>_giro_approval_date" value="<?php echo $_POST[$v.'_giro_approval_date']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">DDA Ref No.</span>
								<input type="text" name="<?php echo $v; ?>_dda_number" id="<?php echo $v; ?>_dda_number" value="<?php echo $_POST[$v.'_dda_number']; ?>"/>
							</div> -->
							<!-- GIRO stuff -->
							<?php } ?>
						<!-- </fieldset> -->
					</div>
					<?php } ?>
					<div id="corporate_borrower1_entry" class="borrower_entry">
						<fieldset>
						<?php $v="corporate_borrower1";?>
							<div class="input-container" style="margin-bottom:20px;clear:both;width: 150px; ">
								<span class="input-label"></span>
								<div id="cam_init_<?=$v?>" class="blue_button webcam_input_button" onClick="invoke_cam('<?=$v?>')" style="margin: 0 0 0 5px; float: left;"><span class="webcam_input_icon">&#128247;</span></div>
								
								<div id="cam_click_<?=$v?>" class="blue_button webcam_input_button" onClick="take_snapshot('<?=$v?>')" style="margin: 0 0 0 5px; float: left; display: none;"><span class="webcam_input_icon">&#128247;</span></div>

								<?php $a = $v."_image"; //echo 'image='.$borrower1_image;  ?>
								<img id="<?php print $v;?>_thumbs" src="<?php  echo $$a; ?>" style="float: left; margin-left: 5px;width:80px; height: 60px; <?php if(empty($$a)){  echo 'display: none;'; }?>" />
								<div id="<?php print $v;?>_visitor_face" width="80" height="60" style="float: left; margin-left: 5px; margin-top: 5px;">
							</div>
							<?php //if($v == "borrower1") { ?>
							<div class="input-container full webcam_input">
								<!--<span class="input-label"></span>-->
								<div id="webcam_<?php print $v;?>"></div>
								<br />
								<div class="blue_button" onClick="webcam_<?php print $v;?>.configure()">Configure</div>
        						<div class="green_button" onClick="webcam_<?php print $v;?>.snap()">Take Snapshot</div>
							</div>
							<div class="input-container full">
								<!--<span class="input-label"></span>-->
								<!--<img id="borrower1_image_tag" src="<?php echo $borrower1_image; ?>" <?php if(!$_POST['borrower1_image']) { ?>style="display: none;"<?php } ?>/>-->
        						
        						<input type="hidden" name="<?php print $v;?>_image" id="<?php print $v;?>_image" value="<?php $a = $v."_image"; echo $_POST[$a]; ?>"/>
							</div>
							<div class="input-container full">
								<span class="input-label">Company</span>
								<input type="text" name="corporate_borrower1_company_name" id="corporate_borrower1_company_name" class="required" value="<?php echo $_POST['corporate_borrower1_company_name']; ?>" />
							</div>
							<div class="input-container">
								<span class="input-label">UEN</span>
								<input type="text" name="corporate_borrower1_incorporation_number" id="corporate_borrower1_incorporation_number" class="required" value="<?php echo $_POST['corporate_borrower1_incorporation_number']; ?>">
							</div>
							<div class="input-container">
								<span class="input-label">Incorporation Date</span>
								<input type="text" name="corporate_borrower1_incorporation_date" id="corporate_borrower1_incorporation_date" class="datepicker" data-format="dd-mm-yy" class="required" value="<?php echo $_POST['corporate_borrower1_incorporation_date']; ?>" >
							</div>
							<div class="input-container full">
								<span class="input-label">Incorporation Address</span>
								<textarea name="corporate_borrower1_incorporation_address" id="corporate_borrower1_incorporation_address" maxlength="200"><?php echo $_POST['corporate_borrower1_incorporation_address']; ?></textarea>
							</div>
							<div class="input-container full">
								<span class="input-label">Company Annual Income</span>
								<input type="text" name="corporate_borrower1_annual_income" id="corporate_borrower1_annual_income" class="required" value="<?php echo $_POST['corporate_borrower1_annual_income']; ?>">
							</div>
						</fieldset>

						<fieldset>
							<div class="input-container">
								<span class="input-label">Nationality</span>
								<?php echo $corporate_borrower1_countries; ?>
							</div>
							<div class="input-container" >
								<span class="input-label">Business Type</span>
								<?php echo $corporate_borrower1_business_type_id; ?>
							</div>
							<div class="input-container" style="display:none;" >
								<span class="input-label">Customer Consent</span>
								<select name="corporate_borrower1_LonCon" id="<?php echo $v; ?>_LonCon" >
									<option>Select</option>
									<option <?php if(ucwords($_POST['corporate_borrower1_LonCon']) == 'Yes') echo 'selected="selected"'?> value="Yes" >Yes</option>
									<option <?php if(ucwords($_POST['corporate_borrower1_LonCon']) == 'No') echo 'selected="selected"'?> value="No">No</option>
								</select>
							</div>
							<div class="input-container">
								<span class="input-label">Type of Residential / Incorporation Property</span>
								<select name="corporate_borrower1_ProTyp" id="<?php echo $v; ?>_ProTyp" >
									<option>Select</option>
									<option <?php if(strtolower($_POST['corporate_borrower1_ProTyp']) == 'l') echo 'selected="selected"'?> value="L" >Landed</option>
									<option <?php if(strtolower($_POST['corporate_borrower1_ProTyp']) == 'nl') echo 'selected="selected"'?> value="NL" >Non-Landed</option>
								</select>
							</div>
							<div class="input-container" >
								<span class="input-label">Block</span>
								<input type="text" name="corporate_borrower1_blk" id="corporate_borrower1_blk" value="<?php echo $_POST['corporate_borrower1_blk']; ?>"/>
							</div>
							<div class="input-container" >
								<span class="input-label">Unit No</span>
								<input type="text" name="corporate_borrower1_unit" id="corporate_borrower1_unit" value="<?php echo $_POST['corporate_borrower1_unit']; ?>"/>
							</div>
							<div class="input-container full" >
								<span class="input-label">Street</span>
								<input type="text" name="corporate_borrower1_street" id="corporate_borrower1_street" value="<?php echo $_POST['corporate_borrower1_street']; ?>"/>
							</div>
							<div class="input-container full" >
								<span class="input-label">Building</span>
								<input type="text" name="corporate_borrower1_building" id="corporate_borrower1_building" value="<?php echo $_POST['corporate_borrower1_building']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">Postal Code</span>
								<input type="text" name="corporate_borrower1_pincode" id="corporate_borrower1_pincode" value="<?php echo $_POST['corporate_borrower1_pincode']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">Country of Address</span>
								<?php echo $corporate_borrower1_country_address; ?>
							</div>
							<div class="input-container full">
								<span class="input-label">Mailing Address</span>
								<textarea name="corporate_borrower1_address1" id="corporate_borrower1_address1" maxlength="200"><?php echo $_POST['corporate_borrower1_address1']; ?></textarea>
							</div>
							<div class="input-container">
								<span class="input-label">Country Code</span>
								<?php echo $corporate_borrower1_ConCtyCode; ?>
							</div>
							<div class="input-container">
								<span class="input-label">Contact Number</span>
								<input type="text" name="corporate_borrower1_ConNo" id="corporate_borrower1_ConNo" value="<?php echo $_POST['corporate_borrower1_ConNo']; ?>"/>
							</div>
						</fieldset>

						<fieldset>
							<div class="input-container">
								<span class="input-label">ID No.</span>
								<input type="text" name="corporate_borrower1_uid" id="corporate_borrower1_uid" value="<?php echo $_POST['corporate_borrower1_uid']; ?>"  />
							</div>
							<div class="input-container">
								<span class="input-label"></span>
								<div class="blue_button inline_uid_search" data-link="corporate_borrower1" style="margin: 0 0 0 5px;">Search</div>
							</div>
							<div class="input-container full">
								<span class="input-label">Customer Name</span>
								<input type="text" name="corporate_borrower1_contact_person" id="corporate_borrower1_contact_person" value="<?php echo $_POST['corporate_borrower1_contact_person']; ?>"  />
								<!-- <input type="button" name="" value="PMFT Search" class="green_button un_search un-search-button" data-module="corporate_borrower1"/> -->
							</div>
							<div class="input-container" style="display:none;" >
								<span class="input-label">Customer Consent</span>
								<select name="cr_LonCon" id="cr_LonCon" >
									<option>Select</option>
									<option <?php if(ucwords($_POST['cr_LonCon']) == 'Yes') echo 'selected="selected"'?> value="Yes" >Yes</option>
									<option <?php if(ucwords($_POST['cr_LonCon']) == 'No') echo 'selected="selected"'?> value="No">No</option>
								</select>
							</div>
							<div class="input-container">
								<span class="input-label">Gender</span>
								<select name="cr_gender" id="cr_gender" >
									<option>Select</option>
									<option <?php if(ucwords($_POST['cr_gender']) == 'Female') echo 'selected="selected"'?> >Female</option>
									<option <?php if(ucwords($_POST['cr_gender']) == 'Male') echo 'selected="selected"'?> >Male</option>
								</select>
							</div>
							<div class="input-container">
								<span class="input-label">DOB</span>
								<input type="text" name="cr_dob" id="cr_dob" class="required datepicker" data-format="dd-mm-yy" value="<?php echo $_POST['cr_dob']; ?>"/>
							</div>
							<div class="input-container" style="display:none;">
								<span class="input-label">Annual Income</span>
								<input type="text" name="cr_annual_income" id="cr_annual_income" class="required" value="<?php echo $_POST['cr_annual_income']; ?>">
							</div>
							<div class="input-container">
								<span class="input-label">ID Type</span>
								<?php echo $corporate_borrower1_identification_types; ?>
							</div>
							<div class="input-container">
								<span class="input-label">Nationality</span>
								<?php echo $cr_country_id; ?>
							</div>
							<div class="input-container">
								<span class="input-label">Ethnic Group</span>
								<?php echo $cr_ethnic_group_id; ?>
							</div>
							<div class="input-container full">
								<span class="input-label">Specialisation</span>
								<?php echo $cr_specialisation_code; ?>
							</div>
							<div class="input-container full" style="display:none">
								<span class="input-label">Current Employer</span>
								<input type="text" name="cr_company" id="cr_company" value="<?php echo $_POST['cr_company']; ?>"/>
							</div>
							<div class="input-container full">
								<span class="input-label">Position</span>
								<?php echo $cr_position_code; ?>
							</div>
						</fieldset>
						<fieldset>
							<div class="input-container full">
								<span class="input-label">Country of Address</span>
								<?php echo $cr_country_address_id; ?>
							</div>
							<div class="input-container full">
								<span class="input-label">Type of Residential / Incorporation Property</span>
								<select name="cr_ProTyp" id="cr_ProTyp" >
									<option>Select</option>
									<option <?php if(strtolower($_POST['cr_ProTyp']) == 'l') echo 'selected="selected"'?> value="L" >Landed</option>
									<option <?php if(strtolower($_POST['cr_ProTyp']) == 'nl') echo 'selected="selected"'?> value="NL" >Non-Landed</option>
								</select>
							</div>
							<div class="input-container full">
								<span class="input-label">ACRA Position</span>
								<?php echo $cr_acra_pos_id; ?>
							</div>
							<div class="input-container" >
								<span class="input-label">Block</span>
								<input type="text" name="cr_blk" id="cr_blk" value="<?php echo $_POST['cr_blk']; ?>"/>
							</div>
							<div class="input-container" >
								<span class="input-label">Unit No</span>
								<input type="text" name="cr_unit" id="cr_unit" value="<?php echo $_POST['cr_unit']; ?>"/>
							</div>
							<div class="input-container full" >
								<span class="input-label">Street</span>
								<input type="text" name="cr_street" id="cr_street" value="<?php echo $_POST['cr_street']; ?>"/>
							</div>
							<div class="input-container full" >
								<span class="input-label">Building</span>
								<input type="text" name="cr_building" id="cr_building" value="<?php echo $_POST['cr_building']; ?>"/>
							</div>
							<div class="input-container full">
								<span class="input-label">Mailing Address</span>
								<textarea name="cr_address1" id="cr_address1" maxlength="200"><?php echo $_POST['cr_address1']; ?></textarea>
							</div>
							<div class="input-container">
								<span class="input-label">Postal Code</span>
								<input type="text" name="cr_pincode" id="cr_pincode" value="<?php echo $_POST['cr_pincode']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">Country Code</span>
								<?php echo $cr_ConCtyCode; ?>
							</div>
							<div class="input-container">
								<span class="input-label">Hand Phone</span>
								<input type="text" name="corporate_borrower1_hand_phone" id="corporate_borrower1_hand_phone" value="<?php echo $_POST['corporate_borrower1_hand_phone']; ?>"  />
							</div>
							<div class="input-container">
								<span class="input-label">Work Phone</span>
								<input type="text" name="corporate_borrower1_work_phone" id="corporate_borrower1_work_phone" value="<?php echo $_POST['corporate_borrower1_work_phone']; ?>"  />
							</div>

							<div class="input-container">
								<span class="input-label">Email</span>
								<input type="text" name="corporate_borrower1_email" id="corporate_borrower1_email" value="<?php echo $_POST['corporate_borrower1_email']; ?>" />
							</div>
						</fieldset>
					</div>
				</div>
				<div id="disbursement1">
					<header>
						<p style="text-align: center; text-transform: uppercase;">SALE DETAIL</p>
					</header>
					<fieldset>
						<?php if(get_option("show_branch_selection")){ ?>
						<div class="input-container full">
							<span class="input-label">Branch</span>
							<?php echo $branch_ddl; ?>
						</div>
						<?php }?>

						<?php if($mode != "edit" && get_option('enable_mlcb_integration')) { ?>
						<div class="input-container full">
							<span class="input-label">MLCB Application No.</span>
							<?php echo $mlcb_applications; ?>
						</div>
						<?php } else { ?>
							<input type="hidden" value="<?php echo $mlcb_application_id; ?>" name="disbursement1_mlcb_application_id" id="disbursement1_mlcb_application_id"/>
						<?php } ?>
						
						<div class="input-container">
							<span class="input-label">Invoice Number</span>
							<input type="text" value="<?php echo $_POST['application1_account_number'] ? $_POST['application1_account_number'] : $account_number; ?>" name="application1_account_number" id="application1_account_number" class="required" <?php if(get_option('auto_account_numbering') && !is_admin() || ($mode == "edit" && get_option('enable_mlcb_integration'))) echo "readonly"; ?> <?php if ($mode == "edit") echo "readonly"; ?> />
						</div>
						<div class="input-container">
							<span class="input-label">Date</span>
							<input type="text" value="<?php echo $_POST['application1_date'] ? $_POST['application1_date'] : $date; ?>" name="application1_date" id="application1_date" class="required datepicker" data-format="dd-mm-yy">
						</div>

						<fieldset>
							<div style="width:33%;float:left">
								<span class="input-label">MODEL</span>
								<input type="text" name="application1_model_name" id="application1_model_name" tabindex="101" value="<?php echo $_POST['application1_model_name']; ?>">
								<span id="model_span"></span>
								<input type="text" name="application1_model_name2" id="application1_model_name2" tabindex="104" value="<?php echo $_POST['application1_model_name2']; ?>">
								<span id="model2_span"></span>
								<input type="text" name="application1_model_name3" id="application1_model_name3" tabindex="107" value="<?php echo $_POST['application1_model_name3']; ?>">
								<span id="model3_span"></span>
								<input type="text" name="application1_model_name4" id="application1_model_name4" tabindex="110" value="<?php echo $_POST['application1_model_name4']; ?>">
								<span id="model4_span"></span>
								<input type="text" name="application1_model_name5" id="application1_model_name5" tabindex="113" value="<?php echo $_POST['application1_model_name5']; ?>">
								<span id="model5_span"></span>
							</div>
							<div style="width:33%;float:left">
								<span class="input-label" style="font-size:10px;">DESCRITION</span>
								<input type="text" name="application1_model_desc" id="application1_model_desc" tabindex="102" value="<?php echo $_POST['application1_model_desc']; ?>" class="imei_cls" >
								<span id="imei_span"></span>
								<input type="text" name="application1_model_desc2" id="application1_model_desc2" tabindex="105" value="<?php echo $_POST['application1_model_desc2']; ?>" class="imei_cls">
								<span id="imei2_span"></span>
								<input type="text" name="application1_model_desc3" id="application1_model_desc3" tabindex="108" value="<?php echo $_POST['application1_model_desc3']; ?>" class="imei_cls">
								<span id="imei3_span"></span>
								<input type="text" name="application1_model_desc4" id="application1_model_desc4" tabindex="111" value="<?php echo $_POST['application1_model_desc4']; ?>" class="imei_cls">
								<span id="imei4_span"></span>
								<input type="text" name="application1_model_desc5" id="application1_model_desc5" tabindex="114" value="<?php echo $_POST['application1_model_desc5']; ?>" class="imei_cls">
								<span id="imei5_span"></span>
							</div>
							<div style="width:33%;float:left">
								<span class="input-label">PRICE</span>
								<input type="text" name="application1_model_price" id="application1_model_price" tabindex="103" value="<?php echo $_POST['application1_model_price']; ?>" class="price_cls" >
								
								<input type="text" name="application1_model_price2" id="application1_model_price2" tabindex="106" value="<?php echo $_POST['application1_model_price2']; ?>" class="price_cls" >

								<input type="text" name="application1_model_price3" id="application1_model_price3" tabindex="109" value="<?php echo $_POST['application1_model_price3']; ?>" class="price_cls" >

								<input type="text" name="application1_model_price4" id="application1_model_price4" tabindex="112" value="<?php echo $_POST['application1_model_price4']; ?>" class="price_cls" >

								<input type="text" name="application1_model_price5" id="application1_model_price5" tabindex="115" value="<?php echo $_POST['application1_model_price5']; ?>" class="price_cls" >
							</div>
							<div>
							<span class="input-label" style="width:50%; display:inline-block;">Total Device = <span id="total_device">0</span> </span>
								<span class="input-label" style="width:44%; float:right; display:inline-flex;">Amount = <span id="total_device_amount">0</span></span>
							</div>
						</fieldset>
						<div class="input-container">
							<span class="input-label">Sale Type</span>
							<?php echo $loan_types; ?>
						</div>
						<div class="input-container full security-details" <?php if($_POST['application1_loan_type_id'] != "1") { ?>style="display: none;"<?php } ?>>
							<span class="input-label">Security Details</span>
							<textarea name="disbursement1_security_details" id="disbursement1_security_details"><?php echo $_POST['disbursement1_security_details']; ?></textarea>
						</div>
						<div class="input-container">
							<span class="input-label">Amount</span>
							<input type="text" name="disbursement1_amount" id="disbursement1_amount" class="required" readonly="readonly" <?php if($loan_has_principal_repayment) echo 'readonly="readonly"'; ?> value="<?php echo $_POST['disbursement1_amount']; ?>" <?php if ($mode=='edit') echo "readonly" ?>>
						</div>
						<div class="input-container">
							<span class="input-label">Installments </span>
							<input type="text" name="disbursement1_installment_count" id="disbursement1_installment_count" class="required" value="<?php echo $_POST['disbursement1_installment_count']; ?>" <?php echo $glf_loan_plan_lock; ?> >
						</div>
						<div class="input-container full">
							<span class="input-label">Language</span>
							<?php echo $languages; ?>
						</div>
					</fieldset>
					<fieldset>
						<div class="input-container">
							<span class="input-label">1st Pay Date</span>
							<input type="text" name="disbursement1_first_payment_date" id="disbursement1_first_payment_date" class="datepicker" data-format="dd-mm-yy" value="<?php echo $_POST['disbursement1_first_payment_date']; ?>" 
<?php echo $glf_loan_plan_lock; ?>/>
						</div>
						<div class="input-container">
							<span class="input-label">2nd Pay Date</span>
							<input type="text" name="disbursement1_second_payment_date" id="disbursement1_second_payment_date" class="datepicker" data-format="dd-mm-yy" value="<?php echo $_POST['disbursement1_second_payment_date']; ?>"/>
						</div>
					</fieldset>
					<fieldset>
						<div class="input-container">
							<span class="input-label">Book 1</span>
							<?php echo $books; ?>
						</div>
						<div class="input-container">
							<span class="input-label">Amount 1</span>
							<input type="text" name="disbursement1_book_amount" id="disbursement1_book_amount" value="<?php echo $_POST['disbursement1_book_amount']; ?>" />
						</div>
						<div class="input-container">
							<span class="input-label">Payment Type 1</span>
							<?php echo $payment_types; ?>
						</div>
						<div class="input-container">
							<span class="input-label">Txn No. 1</span>
							<input type="text" name="disbursement1_transaction_number" id="disbursement1_transaction_number" value="<?php echo $_POST['disbursement1_transaction_number']; ?>" />
						</div>
					</fieldset>
					<?php if(!get_option('single_book_disbursements')) {  ?>
					<fieldset>
						<div class="input-container">
							<span class="input-label">Book 2</span>
							<?php echo $books1; ?>
						</div>
						<div class="input-container">
							<span class="input-label">Amount 2</span>
							<input type="text" name="disbursement1_book_amount1" id="disbursement1_book_amount1" value="<?php echo $_POST['disbursement1_book_amount1']; ?>" />
						</div>
						<div class="input-container">
							<span class="input-label">Payment Type 2</span>
							<?php echo $payment_types1; ?>
						</div>
						<div class="input-container">
							<span class="input-label">Txn No. 2</span>
							<input type="text" name="disbursement1_transaction_number1" id="disbursement1_transaction_number1" value="<?php echo $_POST['disbursement1_transaction_number1']; ?>" />
						</div>
					</fieldset>
					<?php } ?>
					<fieldset>
						<div class="input-container">
							<span class="input-label">Pay Frequency</span>
							<?php echo $payment_frequencies; ?>
						</div>
						<div class="input-container">
							<span class="input-label">Processing Fee</span>
							<input type="text" name="disbursement1_acceptance_fee" id="disbursement1_acceptance_fee" value="<?php echo $_POST['disbursement1_acceptance_fee'] ? $_POST['disbursement1_acceptance_fee'] : '50'; ?>" />
						</div>
						<div class="input-container">
							<span class="input-label">Late Fee</span>
							<input type="text" name="disbursement1_late_fee" id="disbursement1_late_fee" value="<?php echo $_POST['disbursement1_late_fee'] ? $_POST['disbursement1_late_fee'] : '80'; ?>" />
						</div>
						<div class="input-container">
							<span class="input-label">Delivery Fee</span>
							<input type="text" name="disbursement1_legal_fee" id="disbursement1_legal_fee" value="<?php echo $_POST['disbursement1_legal_fee'] ? $_POST['disbursement1_legal_fee'] : '30'; ?>" />
						</div>
						<div class="input-container">
							<span class="input-label">Contract Var Fee</span>
							<input type="text" class="optional_fee" name="disbursement1_contract_variation_fee" id="disbursement1_contract_variation_fee" value="<?php echo $_POST['disbursement1_contract_variation_fee'] ? $_POST['disbursement1_contract_variation_fee'] : '50'; ?>" />
						</div>
						<!-- <div class="input-container hidden">
							<span class="input-label">Cheque/GIRO Fee</span>
							<input type="text" class="optional_fee" disabled name="disbursement1_cheque_dishonour_fee" id="disbursement1_cheque_dishonour_fee" value="<?php echo $_POST['disbursement1_cheque_dishonour_fee']; ?>" />
						</div>
						<div class="input-container">
							<span class="input-label">Termination Fee</span>
							<input type="text" class="optional_fee" disabled name="disbursement1_termination_fee" id="disbursement1_termination_fee" value="<?php echo $_POST['disbursement1_termination_fee']; ?>" />
						</div> -->
						<div class="input-container">
							<span class="input-label">Promo Code</span>
							<input type="text" name="disbursement1_promo_code" id="disbursement1_promo_code" value="<?php echo $_POST['disbursement1_promo_code']; ?>" />
						</div>
						<div class="input-container <?php if(!get_option('show_eir_in_glf')) { ?>hidden<?php } ?>">
							<span class="input-label">EIR</span>
							<input type="text" name="disbursement1_eir" id="disbursement1_eir" value="<?php echo $_POST['disbursement1_eir']; ?>" readonly/>
							<input type="hidden" name="disbursement1_irr" id="disbursement1_irr" value="<?php echo $_POST['disbursement1_irr']; ?>" readonly/>
						</div>
						<div class="input-container full">
							<span class="input-label">Remarks</span>
							<textarea name="disbursement1_Remarks" id="disbursement1_Remarks"><?php echo $_POST['disbursement1_Remarks']; ?></textarea>
						</div>
						<div class="input-container full hidden">
							<span class="input-label">UN Search Remarks</span>
							<textarea readonly name="disbursement1_un_search_remarks" id="disbursement1_un_search_remarks" style="height: 200px;"><?php echo $_POST['disbursement1_un_search_remarks']; ?></textarea>
						</div>
						<div class="input-container hidden">
							<span class="input-label">UN Search DateTime</span>
							<input type="text" name="disbursement1_un_search_datetime" id="disbursement1_un_search_datetime" value="<?php echo $_POST['disbursement1_un_search_datetime']; ?>" readonly/>
						</div>
					</fieldset>
				</div>
				<div id="loan_plan1">
					<header>
						<p>Installment Plan</p>
					</header>
					<fieldset>
						<div class="input-container">
							<span class="input-label">LABOUR N GOLD DIFF (%)</span>
							<input type="text" name="loan_plan1_interest_rate" id="loan_plan1_interest_rate" value="<?php echo $_POST['loan_plan1_interest_rate']; ?>" 
<?php echo $glf_loan_plan_lock; ?>/>
						</div>
						<div class="input-container">
							<span class="input-label">Freq</span>
							<?php echo $interest_frequencies; ?>
						</div>
						<div class="input-container hidden">
							<span class="input-label">Late Interest(%)</span>
							<input type="text" name="loan_plan1_late_interest_rate" id="loan_plan1_late_interest_rate" value="<?php echo $_POST['loan_plan1_late_interest_rate']; ?>" 
<?php echo $glf_loan_plan_lock; ?>/>
						</div>
						<div class="input-container">
							<span class="input-label">Calc Method</span>
							<?php echo $interest_calculation_methods; ?>
						</div>
						<div class="input-container hidden">
							<span class="input-label">Administrative Fee(%)
</span>
							<input type="text" name="loan_plan1_acceptance_fee_percent" id="loan_plan1_acceptance_fee_percent" value="<?php echo $_POST['loan_plan1_acceptance_fee_percent']; ?>" 
<?php echo $glf_loan_plan_lock; ?> />
						</div>
					<!-- 	<div class="input-container">
							<span class="input-label">Deposit(%)</span>
							<input type="text" name="loan_plan1_deposit_percent" id="loan_plan1_deposit_percent" value="<?php echo $_POST['loan_plan1_deposit_percent'] ? $_POST['loan_plan1_deposit_percent'] : '20'; ?>"  <?php if ($mode=='edit') echo "readonly" ?> />
						</div>
						<div class="input-container">
							<span class="input-label">Deposit </span>
							<input type="text" name="loan_plan1_deposit" id="loan_plan1_deposit" value="<?php echo $_POST['loan_plan1_deposit']; ?>" readonly />
							<input type="hidden" name="loan_plan1_displayed_amount" id="loan_plan1_displayed_amount" value="<?php echo $_POST['disbursement1_amount']; ?>" >
						</div> -->
						<div class="input-container hidden">
							<span class="input-label">Late Fee(%)</span>
							<input type="text" name="loan_plan1_late_fee_percent" id="loan_plan1_late_fee_percent" value="<?php echo $_POST['loan_plan1_late_fee_percent']; ?>" />
						</div>
						<div class="input-container hidden">
							<span class="input-label">Legal Fee(%)</span>
							<input type="text" name="loan_plan1_legal_fee_percent" id="loan_plan1_legal_fee_percent" value="<?php echo $_POST['loan_plan1_legal_fee_percent']; ?>" />
						</div>
						<div class="input-container hidden">
							<span class="input-label">Contract Var Fee(%)</span>
							<input type="text" name="loan_plan1_contract_variation_fee_percent" id="loan_plan1_contract_variation_fee_percent" value="<?php echo $_POST['loan_plan1_contract_variation_fee_percent']; ?>" />
						</div>
						<div class="input-container hidden">
							<span class="input-label">Cheque Dis Fee(%)</span>
							<input type="text" name="loan_plan1_cheque_dishonour_fee_percent" id="loan_plan1_cheque_dishonour_fee_percent" value="<?php echo $_POST['loan_plan1_cheque_dishonour_fee_percent']; ?>" />
						</div>
						<div class="input-container hidden">
							<span class="input-label">Termination Fee(%)</span>
							<input type="text" name="loan_plan1_termination_fee_percent" id="loan_plan1_termination_fee_percent" value="<?php echo $_POST['loan_plan1_termination_fee_percent']; ?>" />
						</div>
					</fieldset>
				</div>
				<div id="ps1">
					<header>
						<p>Payment Schedule</p>
					</header>
					<table id="payment_schedule1_entry">
						<tr>
							<th>DATE</th>
							<th>COST PRICE</th>
							<th>LABOUR N GOLD DIFF</th>
							<th>TOTAL</th>
						</tr>
						<tr class="ps_entry">
							<td><input type="text" name="payment_schedule1_date[]" class="datepicker" data-format="dd-mm-yy"/></td>
							<td><input type="text" name="payment_schedule1_principal[]" /></td>
							<td><input type="text" name="payment_schedule1_interest[]" /></td>
							<td><div class="input emivalue"></div></td>
						</tr>
						<tr id="ps_total_row">
							<td>Total</td>
							<td id="principal_total"></td>
							<td id="interest_total"></td>
							<td id="emi_total"></td>
						</tr>
					</table>
				</div>
				
				<input type="hidden" name="source" value="giveloan" class=""/>
				<!--<input type="submit" name="submit" value="Submit" class="green_button"/>-->
			</form>
		</div>
		
		
		<link href="<?php echo EXTERNAL; ?>js/ui/css/ui-lightness/jquery-ui-1.8.4.custom.css" rel="stylesheet">
		
		<script src="<?php echo EXTERNAL; ?>/js/jquery-1.6.2.min.js"></script>
		<script src="<?php echo EXTERNAL; ?>js/ui/jquery-ui-1.8.4.custom.min.js"></script>
		
		
		<script type="text/javascript" src="<?php echo EXTERNAL; ?>lib/printThis/printThis.js"></script>

		
		
		<script type="text/javascript" language="javascript">
			var currrent_target_image='';

			
			$(".print_interview_results").click(function(){
				var prtContent = document.getElementById("interview_results");
				var WinPrint = window.open('', '', 'letf=0,top=0,width=800,height=900,toolbar=0,scrollbars=0,status=0');
				WinPrint.document.write(prtContent.innerHTML);
				WinPrint.document.close();
				WinPrint.focus();
				WinPrint.print();
				WinPrint.close();

			})
			$(".print_un_results").click(function(){
				$("#un_search_results").printThis();
			})

			function my_callback_function(response) {
				alert(response);
				$("#"+currrent_target_image+"_image").val(response);
				$("#"+currrent_target_image+"_thumb").attr("src", base_url() + "files/borrower_images/" + response);
				$(".webcam_input").hide();
			}
			function clearDiv(){
					$("#webcam_borrower1").empty();
					$("#webcam_borrower2").empty();
					$("#webcam_surety1").empty();
					$("#webcam_surety2").empty();
					$("#webcam_surety3").empty();
					$("#webcam_surety4").empty();
					$("#corporate_borrower1").empty();
			
			}				
			$(document).ready(function(){
				var $disable_annual_income_check = <?php echo $disable_borrower_annual_income_checks; ?>;
				

				$("#loan_plan1_interest_calculation_method_id option:contains('Rest Schedule')").hide();
				
				
				$(".webcam_input_button_borrower1").click(function(){
					clearDiv();
					$("#webcam_borrower1").html(webcam_borrower1.get_html(280, 210));
					currrent_target_image=$(this).attr('rel');
					$(".webcam_input").toggle();
					if($(".webcam_input").is(":visible"))
						$("#borrower1_image_tag").hide();
					else if($("#borrower1_image_tag").attr("src") != "")
						$("#borrower1_image_tag").show();
				});
        
				$(".webcam_input_button_borrower2").click(function(){
					clearDiv();
					$("#webcam_borrower2").html(webcam_borrower1.get_html(280, 210));
					currrent_target_image=$(this).attr('rel');
					$(".webcam_input").toggle();
					if($(".webcam_input").is(":visible"))
						$("#borrower2_image_tag").hide();
					else if($("#borrower2_image_tag").attr("src") != "")
						$("#borrower2_image_tag").show();
				});
        
				$(".webcam_input_button_surety1").click(function(){
					clearDiv();
					$("#webcam_surety1").html(webcam_borrower1.get_html(280, 210));
					currrent_target_image=$(this).attr('rel');
					$(".webcam_input").toggle();
					if($(".webcam_input").is(":visible"))
						$("#surety1_image_tag").hide();
					else if($("#surety1_image_tag").attr("src") != "")
						$("#surety1_image_tag").show();
				});
        
				$(".webcam_input_button_surety2").click(function(){
					clearDiv();
					$("#webcam_surety2").html(webcam_borrower1.get_html(280, 210));
					currrent_target_image=$(this).attr('rel');
					$(".webcam_input").toggle();
					if($(".webcam_input").is(":visible"))
						$("#surety2_image_tag").hide();
					else if($("#surety2_image_tag").attr("src") != "")
						$("#surety2_image_tag").show();
				});
        
				$(".webcam_input_button_surety3").click(function(){
					clearDiv();
					$("#webcam_surety3").html(webcam_borrower1.get_html(280, 210));
					currrent_target_image=$(this).attr('rel');
					$(".webcam_input").toggle();
					if($(".webcam_input").is(":visible"))
						$("#surety3_image_tag").hide();
					else if($("#surety3_image_tag").attr("src") != "")
						$("#surety3_image_tag").show();
				});
        
				$(".webcam_input_button_corporate_borrower1").click(function(){
					clearDiv();
					$("#webcam_corporate_borrower1").html(webcam_borrower1.get_html(280, 210));
					currrent_target_image=$(this).attr('rel');
					$(".webcam_input").toggle();
					if($(".webcam_input").is(":visible"))
						$("#corporate_borrower1_image_tag").hide();
					else if($("#corporate_borrower1_image_tag").attr("src") != "")
						$("#corporate_borrower1_image_tag").show();
				});
        
		
				$(".webcam_input_button_surety4").click(function(){
					clearDiv();
					$("#webcam_surety4").html(webcam_borrower1.get_html(280, 210));
					currrent_target_image=$(this).attr('rel');
					$(".webcam_input").toggle();
					if($(".webcam_input").is(":visible"))
						$("#surety4_image_tag").hide();
					else if($("#surety4_image_tag").attr("src") != "")
						$("#surety4_image_tag").show();
				});
        
		
		
		
		
		
		
				$(".datepicker").each(function(){
					$(this).datepicker({
						dateFormat: $(this).attr('data-format') , 
						changeMonth: true,
						changeYear: true, 
						yearRange: "-80:+10", 
					});
				});
				
				$(".borrower_entry").hide().eq($("#borrower_switch a").index("#borrower_switch a.active")).show();
				$("#borrower_switch a").click(function(){
					$(".borrower_entry").hide().eq($("#borrower_switch a").index($(this))).show();
					$("#borrower_switch a").removeClass("active");
					$(this).addClass("active");
					
					return false;
				});
				
				$("#disbursement1_amount").keyup(function(){
					//amount_validation();
				})
				var selectedText='B1';
				$("#application1_loan_type_id").change(function(){
					console.log("here 1");
					$("#loan_plan1_interest_calculation_method_id option:contains('Rest Schedule')").show();
					//$("#loan_plan1_interest_calculation_method_id").val('4');
					/*if($(this).val() == 1) {
						$("#loan_plan1_interest_calculation_method_id option:contains('Rest Schedule')").show();
						$("#loan_plan1_interest_calculation_method_id").val('3');
					}
					else {
						$("#loan_plan1_interest_calculation_method_id option:contains('Rest Schedule')").hide();
						$("#loan_plan1_interest_calculation_method_id").val('4');
					}*/
				})
				$("#application1_loan_type_id").trigger('change');
				$('a').click(function(){
					console.log("here 2");
					$("#application1_loan_type_id").trigger('change');
					$("#loan_plan1_interest_calculation_method_id").val('4');
					selectedText = $(this).text();
					/*if($(this).text() == 'Corp Borr' && $("#application1_loan_type_id").val() == 1 ) {
						$("#loan_plan1_interest_calculation_method_id option:contains('Rest Schedule')").show();
						$("#loan_plan1_interest_calculation_method_id").val('3');
						$("#application1_loan_type_id").trigger('change');
					}
					else {
						$("#loan_plan1_interest_calculation_method_id option:contains('Rest Schedule')").hide();
						$("#loan_plan1_interest_calculation_method_id").val('4');
						$("#application1_loan_type_id").trigger('change');
					}*/
				});

				$("#submit_form").click(function(){
					<?php // if(get_option('enable_single_click_submit_in_glf')) { ?>
					if(!$("#submit_form").data('btn_disabled'))
					{
						//$("#submit_form").data('btn_disabled', 1);
						
						/* Before we submit the form, check first if there is one or more exact UN search
						   If there is then prompt the user if he wants to continue */
						//if($("#disbursement1_un_search_remarks").data('exact_match') > 0){
							/*if(!confirm( 'Are you sure you want to proceed with an exact match for PMFT search?' )){
								$("#submit_form").data('btn_disabled', 0);
								return false;
							}*/
							/* if(!confirm( 'There is an exact search result for PMFT Search. Do you want to proceed?' )){
								$("#submit_form").data('btn_disabled', 0);
								return false;
							} */
						//}
						
						$("#disbursement_form").submit();
						return false;
					}
					<?php // } else { ?>

					/* Before we submit the form, check first if there is one or more exact UN search
					   If there is then prompt the user if he wants to continue */
					/* if($("#disbursement1_un_search_remarks").data('exact_match') > 0){
						if(!confirm( 'Are you sure you want to proceed with an exact match for PMFT search?' )){
							return false;
						}
					} */
						
					$("#disbursement_form").submit();
					return false;
					<?php // } ?>
				})

				/* $("#corporate_borrower1_uid").keyup(function(){
					if($(this).val().length > 0)
					{
						$("#application1_loan_purpose_id option").filter(function () { return $(this).html() == "Business"; }).attr("selected","selected");
					}
					else
					{
						$("#application1_loan_purpose_id option").filter(function () { return $(this).html() == "Personal"; }).attr("selected","selected");
					}
				}) */

				$('input:checkbox[id*=borrower1_address1_copy]').change(function() {
					if ($(this).is(':checked')) {
						$('#borrower1_address2').val($('#borrower1_address1').val());
    					$('#borrower1_address2').attr('disabled', 'disabled');
					}
					else {
						$('#borrower1_address2').removeAttr('disabled');
						$('#borrower1_address2').val('');
					}
				});

				$('input:checkbox[id*=borrower2_address1_copy]').change(function() {
					if ($(this).is(':checked')) {
						$('#borrower2_address2').val($('#borrower2_address1').val());
    					$('#borrower2_address2').attr('disabled', 'disabled');
					}
					else {
						$('#borrower2_address2').removeAttr('disabled');
						$('#borrower2_address2').val('');
					}
				});

				$('input:checkbox[id*=surety1_address1_copy]').change(function() {
					if ($(this).is(':checked')) {
						$('#surety1_address2').val($('#surety1_address1').val());
    					$('#surety1_address2').attr('disabled', 'disabled');
					}
					else {
						$('#surety1_address2').removeAttr('disabled');
						$('#surety1_address2').val('');
					}
				});

				if($("#application_mode").val() == 'edit') {
					$('.price_cls').css('background', '#ddd');
					$("#application1_model_price").prop("disabled", true);
					$("#application1_model_price2").prop("disabled", true);
					$("#application1_model_price3").prop("disabled", true);
					$("#application1_model_price4").prop("disabled", true);
					$("#application1_model_price5").prop("disabled", true);

					var total_device = 0;
					$('.imei_cls').each(function(){
						if($(this).val().length > 0)
						total_device = total_device + 1;
					});
					$("#total_device").html(total_device);
					calculate_total_device_amount();

					var application1_model_price_custom = '<?php echo $_POST['application1_model_price_custom']; ?>';
					var application1_model_price2_custom = '<?php echo $_POST['application1_model_price2_custom']; ?>';
					var application1_model_price3_custom = '<?php echo $_POST['application1_model_price3_custom']; ?>';
					var application1_model_price4_custom = '<?php echo $_POST['application1_model_price4_custom']; ?>';
					var application1_model_price5_custom = '<?php echo $_POST['application1_model_price5_custom']; ?>';

					if(application1_model_price_custom !='0.00') {
						$("#imei_span").html( '<input type="text" disabled style="border-right: 0px;">');
						$("#model_span").html( '<input type="text" disabled style="border-left: 0px;">');
						$("#application1_model_price").val('custom');
						$("#price_span").show();
					}
					else {
						$("#price_span").hide();
					}
					if(application1_model_price2_custom !='0.00') {
						$("#imei2_span").html( '<input type="text" disabled style="border-right: 0px;">');
						$("#model2_span").html( '<input type="text" disabled style="border-left: 0px;">');
						$("#application1_model_price2").val('custom');
						$("#price2_span").show();
					}
					else {
						$("#price2_span").hide();
					}
					if(application1_model_price3_custom !='0.00') {
						$("#imei3_span").html( '<input type="text" disabled style="border-right: 0px;">');
						$("#model3_span").html( '<input type="text" disabled style="border-left: 0px;">');
						$("#application1_model_price3").val('custom');
						$("#price3_span").show();
					}
					else {
						$("#price3_span").hide();
					}
					if(application1_model_price4_custom !='0.00') {
						$("#imei4_span").html( '<input type="text" disabled style="border-right: 0px;">');
						$("#model4_span").html( '<input type="text" disabled style="border-left: 0px;">');
						$("#application1_model_price4").val('custom');
						$("#price4_span").show();
					}
					else {
						$("#price_span4").hide();
					}
					if(application1_model_price5_custom !='0.00') {
						$("#imei5_span").html( '<input type="text" disabled style="border-right: 0px;">');
						$("#model5_span").html( '<input type="text" disabled style="border-left: 0px;">');
						$("#application1_model_price5").val('custom');
						$("#price5_span").show();
					}
					else {
						$("#price5_span").hide();
					}
				}

				$(".imei_cls").keyup(function(){
					var total_device = 0;
					$('.imei_cls').each(function(){
						if($(this).val().length > 0)
						total_device = total_device + 1;
					});
					$("#total_device").html(total_device);
				});

				$(".price_cls").change(function(){
					//if($(this).val() != 'custom' ) {
					//	var id_attr = $(this).attr('id');
					//	$('input[name="'+id_attr+'"]').val('');
					//}
					calculate_total_device_amount();
				});

				$('.custom_price_cls').keyup(function( event ) {
					calculate_total_device_amount();
				});

				function calculate_total_device_amount() {
					var total_device_amount = 0;
					var amnt=0;
					//$('.price_cls').each(function(){
						//if($(this).val() != 'custom' )
					//		amnt = amnt + parseInt($(this).val());
					//});
					var amnt2 = parseInt($('input[name="application1_model_price"]').val()||0) + parseInt($('input[name="application1_model_price2"]').val()||0) + parseInt($('input[name="application1_model_price3"]').val()||0) + parseInt($('input[name="application1_model_price4"]').val()||0) + parseInt($('input[name="application1_model_price5"]').val()||0);

					var total_device_amount = parseInt(amnt) + parseInt(amnt2);

					$("#total_device_amount").html('$'+total_device_amount);
					$("#disbursement1_amount").val(total_device_amount);
					$('#disbursement1_amount').trigger('change');
				}

				function amount_validation()
				{
					if($disable_annual_income_check)
						return true;

					$(".amount_message").remove();
					$(".message_error:empty").remove();
					
					var $annual_income = parseFloat($("#borrower1_annual_income").val());
					var $combined_annual_income = parseFloat($("#borrower1_annual_income").val()); // This used to combine co-borrowers income earlier
					var $loan_amount = parseFloat($("#disbursement1_amount").val());
					var $interest_rate = parseFloat($("#loan_plan1_interest_rate").val());
					var $late_interest_rate = parseFloat($("#loan_plan1_late_interest_rate").val());
					var $interest_frequency_id = $("#loan_plan1_interest_frequency_id").val();
					var $eir = $("#disbursement1_eir").val();
					if($interest_frequency_id == 1)
					{
						$interest_rate = $interest_rate*365;
						$late_interest_rate = $late_interest_rate*365;
					}
					if($interest_frequency_id == 2)
					{
						$interest_rate = $interest_rate*52.14;
						$late_interest_rate = $late_interest_rate*52.14;
					}
					if($interest_frequency_id == 3)
					{
						$interest_rate = $interest_rate*26.07;
						$late_interest_rate = $late_interest_rate*26.07;
					}
					if($interest_frequency_id == 4)
					{
						$interest_rate = $interest_rate*12;
						$late_interest_rate = $late_interest_rate*12;
					}
					if($interest_frequency_id == 5)
					{
						$interest_rate = $interest_rate*1;
						$late_interest_rate = $late_interest_rate*1;
					}
					
					if(($("#borrower1_country_id").val() == "1" || $("#borrower1_country_id").val() == "2") && $("#application1_loan_type_id").val() != "1")
					{
						//edit case
						/*
						if($this->called_method == "edit")
						{
							$edit_id = $this->db->mres($_GET['id']);
							$exclude_current_loan = " ap.id != $edit_id AND ";
						}
						*/
						var $os_loan_amount = parseFloat($("#borrower1_os_loan_amount").val())||0;
						var $max_lend = 0; var $error = 0;
						if(
							$combined_annual_income < 20000 && $loan_amount+$os_loan_amount > 3000 
							|| $combined_annual_income < 20000 && $eir > 20
							|| $combined_annual_income < 20000 && $late_interest_rate > 18
						)
						{
							$max_lend = 3000 - $os_loan_amount;
							$error = "LOAN AMOUNT: Customer having an annual income of $"+$combined_annual_income+" is eligible for a maximum loan of \$3000(excluding due amount till date - $"+$os_loan_amount+") @  at an EIR of 20% and a late interest rate of 18%. You specified "+$loan_amount+" @ "+$eir+"% EIR";
						}
						else if(
							$combined_annual_income >= 20000 && $combined_annual_income < 30000 && $loan_amount+$os_loan_amount > $combined_annual_income/12*2 
							|| $combined_annual_income >= 20000 && $combined_annual_income < 30000 && $eir > 20
							|| $combined_annual_income >= 20000 && $combined_annual_income < 30000 && $late_interest_rate > 18
						)
						{
							$max_lend = $combined_annual_income/12*2 - $os_loan_amount;
							$error = "LOAN AMOUNT: Customer having an annual income of $"+$combined_annual_income+"(between $20k-$30k) is eligible for a maximum loan of twice his monthly income - \$" + $combined_annual_income/12*2 + "(excluding due amount till date - $"+$os_loan_amount+") at an EIR of 20% and a late interest rate of 18%";
						}
						else if($combined_annual_income >= 30000 && $combined_annual_income < 120000 && $loan_amount+$os_loan_amount > $combined_annual_income/12*4)
						{
							$max_lend = $combined_annual_income/12*4 - $os_loan_amount;
							$error = "LOAN AMOUNT: Cannot lend more than $"+$max_lend+". Customer having an annual income of $"+$combined_annual_income+"(between $30k-$120k) is eligible for a maximum loan of 4 times his monthly income - \$" + $combined_annual_income/12*4 + "(excluding due amount till date - $"+$os_loan_amount+").";
						}
						
						if($error.length)
						{
							if(!$(".message_error").length)
								$("#session_message").prepend("<ul class=\"message_error\"><li class=\"amount_message\">"+$error+"</li></ul>");
							else
								$(".message_error").append("<li class=\"amount_message\">"+$error+"</li>");
						}
					}
					else
					{
						//console.log("Did not check");
					}
				}
				
				//function empty_checks(){}
				//function date_validations(){}
				//function duplicate_ledger_check(){}
				
				$(".hide_interview_results").click(function(){
					$("#interview_results").animate({width: "0%"}, 250);
					$("#interview_results .site_data").children(".api_data").html("");
				})
				$(".hide_un_results").click(function(){
					$("#un_results").first().css({width: "0%"});
				})



				//calculate_fee();
				$("#disbursement1_acceptance_fee, #disbursement1_termination_fee, #disbursement1_contract_variation_fee, #disbursement1_cheque_dishonour_fee, #disbursement1_late_fee").keyup(function(){
					calculate_percent();
				});

				$("#loan_plan1_acceptance_fee_percent, #loan_plan1_termination_fee_percent, #loan_plan1_contract_variation_fee_percent, #loan_plan1_cheque_dishonour_fee_percent, #loan_plan1_late_fee_percent").keyup(function(){
					calculate_fee();
				});

				$("#loan_plan1_deposit_percent").keyup(function(){
					calculate_deposit();
				});


				$("#corporate_borrower1_uid").keyup(function(){
					var $allow_admin_fee = '<?php echo get_option('allow_admin_fee_changes_for_corp_Loan'); ?>';
					if($(this).val().length)
					{
						$(".optional_fee").removeAttr("disabled");
					}
					else
					{
					//	$(".optional_fee").attr("disabled", "disabled").val("");
					}
					if($(this).val().length && $allow_admin_fee == 0) {
						$("#disbursement1_acceptance_fee, #loan_plan1_acceptance_fee_percent").attr("disabled", "disabled").val("");
					} else {
						$("#disbursement1_acceptance_fee, #loan_plan1_acceptance_fee_percent").removeAttr("disabled");
					}
				}).trigger("keyup");
				
				//activate corp borrower if UEN Type
				var $select_corp_borr = '<?php if(get_option('enable_mlcb_integration') && $_POST['corporate_borrower1_company_name'] && $cb_type_is_uen) echo '1'; ?>';
				if($select_corp_borr){
					$('#borrower_switch a:last').trigger('click');
				}
			});
		</script>
		<?php 
			$this->load->view('include_js'); 
		?>
<script type="text/javascript" src="<?php echo EXTERNAL; ?>lib/webcam/webcam.min.js"></script>
	<script language="JavaScript">
		function invoke_cam(response){
			$("#cam_init_"+response).hide();
			$("#cam_click_"+response).show();
			Webcam.set({
			width: 215,
			height: 150,
			//crop_width: 120,
			//crop_height: 90,
			image_format: 'jpeg',
			jpeg_quality: 90
			});
			$("#"+response+"_visitor_face").show();
			Webcam.attach( "#"+response+"_visitor_face" );
		}
		function take_snapshot(target) {
				var image = '';
        		var print_image = '';
        		Webcam.snap( function(data_uri) {
		            image = data_uri.replace(/^data\:image\/\w+\;base64\,/, '');
		            $("#"+target+"_thumbs").attr('src', data_uri);
		            $("#"+target+"_thumbs").show();
		            $("#"+target+"_image").val(image);
		            $("#"+target+"_visitor_face").hide();
		            $("#cam_click_"+target).hide();
		        } );
		        Webcam.reset();
			}
	</script>

	<?php if(get_option("show_branch_selection")){?>
		<?php if(!empty($vt_branch_id) || !empty($_SESSION['branch_session'])){?>
			<script language="JavaScript">
				$('#disbursement1_branch_id').attr('readonly', 'true');
				$('#disbursement1_branch_id').addClass('disabled');
				$('#disbursement1_branch_id').addClass('returnfalse');
				
				$('.returnfalse').click(function(){
					
					if('<?php print !empty($vt_branch_id)?$vt_branch_id:'';?>'!=''){
							$('#disbursement1_branch_id').val('<?php print $vt_branch_id;?>');
						
					}else if('<?php print !empty($_SESSION['branch_session'])?$_SESSION['branch_session']:'';?>' != ''){
						$('#disbursement1_branch_id').val('<?php print $_SESSION['branch_session'];?>');
						
					}	
				})

		</script>
		<?php } ?>
	<?php } ?>

	<script language="JavaScript">
	//mlcb 4.8
       if($('#application1_loan_purpose_id :selected').text()=='Business'){
			$('.acra_div').show();
	   }else{
			$('.acra_div').hide();
	   }
	</script>


	<?php if($glf_loan_plan_lock == "readonly" ) { ?>
			<script language="JavaScript">
				console.log("Here Here");
				//$('#disbursement1_payment_frequency_id').attr('disabled', 'true');
				$('#disbursement1_payment_frequency_id').attr("style", "pointer-events: none;");

				$('#disbursement1_payment_frequency_id').css('background', '#ddd');

				//$('#disbursement1_payment_frequency_id').addClass('disabled');

				//$('#loan_plan1_interest_frequency_id').attr('disabled', 'true');
				$('#loan_plan1_interest_frequency_id').attr("style", "pointer-events: none;");
				$('#loan_plan1_interest_frequency_id').css('background', '#ddd');
				
				//$('#disbursement1_first_payment_date').attr('disabled','true');
				$('#disbursement1_first_payment_date').attr("style", "pointer-events: none;");

				//$('#loan_plan1_interest_calculation_method_id').attr('disabled', 'true');
				$('#loan_plan1_interest_calculation_method_id').attr("style", "pointer-events: none;");
				$('#loan_plan1_interest_calculation_method_id').css('background', '#ddd');

				
			</script>
	<?php } ?>

	</body>
</html>
