<?php

//print_r($_POST);

$disable_borrower_annual_income_checks = get_option("disable_borrower_annual_income_checks");
if(!$disable_borrower_annual_income_checks) $disable_borrower_annual_income_checks = "0";

$giro_bank_hash = array('DBS' => 'DBS', 'OCBC' => 'OCBC', 'UOB' => 'UOB');
$borrower1_giro_banks = drop_down_a("borrower1_giro_bank", $giro_bank_hash, $_POST['borrower1_giro_bank'], true);
$borrower2_giro_banks = drop_down_a("borrower2_giro_bank", $giro_bank_hash, $_POST['borrower2_giro_bank'], true);
$surety1_giro_banks = drop_down_a("surety1_giro_bank", $giro_bank_hash, $_POST['surety1_giro_bank'], true);
$surety2_giro_banks = drop_down_a("surety2_giro_bank", $giro_bank_hash, $_POST['surety2_giro_bank'], true);

$id_type_hash = $this->db->get_hash("SELECT id, name FROM identification_types WHERE name != 'Visit Pass'");
$borrower1_identification_types = drop_down_a("borrower1_identification_type_id", $id_type_hash, $_POST['borrower1_identification_type_id'], true);
$borrower2_identification_types = drop_down_a("borrower2_identification_type_id", $id_type_hash, $_POST['borrower2_identification_type_id'], true);
$surety1_identification_types = drop_down_a("surety1_identification_type_id", $id_type_hash, $_POST['surety1_identification_type_id'], true);
$surety2_identification_types = drop_down_a("surety2_identification_type_id", $id_type_hash, $_POST['surety2_identification_type_id'], true);
$corporate_borrower1_identification_types = drop_down_a("corporate_borrower1_identification_type_id", $id_type_hash, $_POST['corporate_borrower1_identification_type_id'], true);

$country_hash = $this->db->get_hash("SELECT id, name FROM countries WHERE name != 'Singapore Permanent Resident'");
$borrower1_countries = drop_down_a("borrower1_country_id", $country_hash, $_POST['borrower1_country_id'], true);
$borrower2_countries = drop_down_a("borrower2_country_id", $country_hash, $_POST['borrower2_country_id'], true);
$surety1_countries = drop_down_a("surety1_country_id", $country_hash, $_POST['surety1_country_id'], true);
$surety2_countries = drop_down_a("surety2_country_id", $country_hash, $_POST['surety2_country_id'], true);
$corporate_borrower1_countries = drop_down_a("corporate_borrower1_country_id", $country_hash, $_POST['corporate_borrower1_country_id'], true);

$selected_loan_type = $_POST['application1_loan_type_id'] ? $_POST['application1_loan_type_id'] : '2';
$selected_loan_purpose = $_POST['application1_loan_purpose_id'] ? $_POST['application1_loan_purpose_id'] : '7';
$selected_language = $_POST['disbursement1_language_code'] ? $_POST['disbursement1_language_code'] : 'en';

$loan_types = drop_down("application1_loan_type_id", "loan_types", "id", "name", $selected_loan_type, "", true);
$loan_purposes = drop_down("application1_loan_purpose_id", "loan_purposes", "id", "name", $selected_loan_purpose, "", true);
$languages = drop_down("disbursement1_language_code", "vt_languages", "code", "name", $selected_language, "", true);

$loan_plans_hash = $this->db->get_hash("SELECT id, name FROM loan_plans");
//$loan_plans = drop_down("disbursement1_loan_plan_id", "loan_plans", "id", "name", $_POST['disbursement1_loan_plan_id'], "", true);
$loan_plans = drop_down_a("disbursement1_loan_plan_id", $loan_plans_hash, $_POST['disbursement1_loan_plan_id'], true, '' , 'Select Loan Plan');

$agent_clause = get_agent_books();
if($agent_clause) $agent_clause = "AND $agent_clause";
$book_hash = $this->db->get_hash("SELECT id, name FROM books WHERE Bank = '1' AND name NOT IN('Bad Debt Book', 'Goodwill Book') $agent_clause");
$book_hash[0] = "Select";

$selected_book = $_POST['disbursement1_book_id'] ? $_POST['disbursement1_book_id'] : default_disbursement_book();
$selected_book1 = $_POST['disbursement1_book_id1'] ? $_POST['disbursement1_book_id1'] : '';
$books = drop_down_a("disbursement1_book_id", $book_hash, $selected_book, "", true);
$books1 = drop_down_a("disbursement1_book_id1", $book_hash, $selected_book1, "", true);

$payment_types = drop_down("disbursement1_payment_type_id", "payment_types", "id", "name", $_POST['disbursement1_payment_type_id'], "", true);
$payment_types1 = drop_down("disbursement1_payment_type_id1", "payment_types", "id", "name", $_POST['disbursement1_payment_type_id1'], "", true);
$payment_frequencies = drop_down("disbursement1_payment_frequency_id", "time_frequencies", "id", "name", $_POST['disbursement1_payment_frequency_id'], "", true);

$interest_frequencies = drop_down("loan_plan1_interest_frequency_id", "time_frequencies", "id", "name", $_POST['loan_plan1_interest_frequency_id'], "", true);
$interest_calculation_methods = drop_down("loan_plan1_interest_calculation_method_id", "interest_calculation_methods", "id", "name", $_POST['loan_plan1_interest_calculation_method_id'], "", true);

$account_number = get_next_account_number();
$date = date("d-m-Y");

$api_sites = $this->db->get_hash("SELECT id, name FROM api_connections");

if($_POST['borrower1_image'])
	$borrower1_image = BASEURL."files/borrower_images/".$_POST['borrower1_image'];

//$identification_types = drop_down_a("identification_type_id" , $this->db->get_hash("SELECT id, name FROM identification_types") , $r['identification_type_id'], true, '', 'Select');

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
?>
<!DOCTYPE html>
<html lang="en">
	<head>
	  	<meta charset="utf-8">
		<title></title>
		<link href="<?php echo EXTERNAL; ?>themes/omikron/css/menu.css" rel="stylesheet">
		<style>
			@import url(<?php echo EXTERNAL; ?>themes/blue2/font-awesome/css/font-awesome.min.css);
			@import url('http://fonts.googleapis.com/css?family=Righteous|Raleway:100,200,300,400,500,600,700,800,900');

			#menu {height: 44px;float: right;background: #333; padding-right: 30px;}
			#menu a:hover {background: #222 !important;}
			#menu a {font-family: raleway;font-weight: 500;font-size: 13px;}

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
				padding: 6px 10px;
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
				background: #333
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
			textarea[readonly] {
				background: #ddd;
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
			#borrower1_thumb {
				position: absolute;
				top: 0;
				right: 0;
				width: 80px;
				height: 60px;
			}
			#borrower1_name, #borrower2_name, #surety1_name, #surety2_name, #corporate_borrower1_contact_person, 
			#borrower1_pincode, #borrower2_pincode, #surety1_pincode, #surety2_pincode {
				width: 68% !important;
				margin-right: 2%;
				float: left;
			}
			.input-container .un-search-button, #po-search-button {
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
		</style>
	</head>
	<body>
		<?php $this->load->view('topmenu'); ?>
		<div id="giveloan_form">
			<div id="header">
				<div id="search_box">
					<span class="step-number">1</span>
					<input type="text" name="uid_search" id="uid_search"/>
					<input type="hidden" name="" id="api_uid"/>
					<i id="uid_search_button" class="icon-search green_button"></i>
					
					<span class="step-number">2</span>
					<input type="button" name="api_fetch_all" id="api_fetch_all" value="Interview" class="green_button"/>
					
					<span class="step-number">3</span>
					<?php echo $loan_plans; ?>

					<span class="step-number">4</span>
					<input type="button" id="submit_form" name="submit" value="Submit" class="green_button <?php if(!$_POST['corporate_borrower1_uid'] && !$_POST['corporate_borrower1_company_name']) { ?>disabled<?php } ?>"/>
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
					<?php if($name == "MLAS") { ?> <p style="font-weight: bold; color: #a00;">Please ensure the borrower has  signed a disclosure form permitting you to do a search on the MLAS Web Portal</p> <?php } ?>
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
						<!-- <a href="#" class="button un_search">Fetch</a>	 -->
					</h2>
					<br />
					<span class="print_un_results green_button">Print</span>
					<div class="api_data"></div>
				</div>
			</div>
			<form id="disbursement_form" class="giveloan2" action="giveloan" method="post">
				<div id="session_message">
					<ul class="message_error"><li>Since 1st October 2015 you are supposed to use the <a href="<?php echo site_url("application_june/giveloan_oct2015"); ?>">new Give Loan Form</a>.</li></ul>
					<?php echo $this->message->get_session_messages(); ?>
				</div>
				<div id="borrower_box">
					<header id="borrower_switch">
						<p>BORROWER DETAILS</p>
						<a href="#" class="active">B1</a>
						<a href="#">B2</a>
						<a href="#">S1</a>
						<a href="#">S2</a>
						<a href="#">Corp Borr</a>
					</header>
					<?php 
					$array = array("borrower1", "borrower2", "surety1", "surety2");
					foreach($array as $v) { ?>
					<div id="<?php echo $v; ?>_entry" class="borrower_entry entry">
						<fieldset>
							<div class="input-container">
								<span class="input-label">ID Number</span>
								<input type="text" name="<?php echo $v; ?>_uid" id="<?php echo $v; ?>_uid" class="required" value="<?php echo $_POST[$v.'_uid']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label"></span>
								<?php if($v != "borrower1") { ?>
								<div class="blue_button inline_uid_search" data-link="<?php echo $v; ?>" style="margin: 0 0 0 5px;">Search</div>
								<?php } else { ?>
								<div class="blue_button webcam_input_button" style="margin: 0 0 0 5px;"><span class="webcam_input_icon">&#128247;</span></div>
								<img id="borrower1_thumb" src="<?php echo $borrower1_image; ?>" />
								<?php } ?>
							</div>
							<?php if($v == "borrower1") { ?>
							<div class="input-container full webcam_input">
								<!--<span class="input-label"></span>-->
								<div id="webcam"></div>
								<br />
								<div class="blue_button" onClick="webcam.configure()">Configure</div>
        						<div class="green_button" onClick="webcam.snap()">Take Snapshot</div>
							</div>
							<div class="input-container full">
								<!--<span class="input-label"></span>-->
								<!--<img id="borrower1_image_tag" src="<?php echo $borrower1_image; ?>" <?php if(!$_POST['borrower1_image']) { ?>style="display: none;"<?php } ?>/>-->
        						<input type="hidden" name="borrower1_image" id="borrower1_image" value="<?php echo $_POST['borrower1_image']; ?>"/>
							</div>
							<?php } ?>
							<div class="input-container full">
								<span class="input-label">Name</span>
								<input type="text" name="<?php echo $v; ?>_name" id="<?php echo $v; ?>_name" class="required" value="<?php echo $_POST[$v.'_name']; ?>">
								<input type="button" name="" value="PMFT Search" class="green_button un_search un-search-button"  data-module="<?php echo $v; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">Annual Income</span>
								<input type="text" name="<?php echo $v; ?>_annual_income" id="<?php echo $v; ?>_annual_income" class="required" value="<?php echo $_POST[$v.'_annual_income']; ?>">
							</div>
							<div class="input-container">
								<span class="input-label">DOB</span>
								<input type="text" name="<?php echo $v; ?>_dob" id="<?php echo $v; ?>_dob" class="datepicker" data-format="dd-mm-yy" value="<?php echo $_POST[$v.'_dob']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">ID Type</span>
								<?php $q = $v."_identification_types"; echo $$q; ?>
							</div>
							<div class="input-container">
								<span class="input-label">Citizenship</span>
								<?php $q = $v."_countries"; echo $$q; ?>
							</div>
						</fieldset>
						<fieldset>
							<!-- <div class="input-container">
								<span class="input-label">Blk</span>
								<input type="text" name="<?php echo $v; ?>_blk" id="<?php echo $v; ?>_blk" value="<?php echo $_POST[$v.'_blk']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">Level</span>
								<input type="text" name="<?php echo $v; ?>_level" id="<?php echo $v; ?>_level" value="<?php echo $_POST[$v.'_level']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">Unit</span>
								<input type="text" name="<?php echo $v; ?>_unit" id="<?php echo $v; ?>_unit" value="<?php echo $_POST[$v.'_unit']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">Street</span>
								<input type="text" name="<?php echo $v; ?>_street" id="<?php echo $v; ?>_street" value="<?php echo $_POST[$v.'_street']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">Building</span>
								<input type="text" name="<?php echo $v; ?>_building" id="<?php echo $v; ?>_building" value="<?php echo $_POST[$v.'_building']; ?>"/>
							</div> -->
							<div class="input-container full">
								<span class="input-label">Postal Code</span>
								<input type="text" name="<?php echo $v; ?>_pincode" id="<?php echo $v; ?>_pincode" value="<?php echo $_POST[$v.'_pincode']; ?>"/>
								<input type="button" name="" id="po-search-button" value="PO Search" class="green_button inline_po_search" data-link="<?php echo $v; ?>"/>
							</div>
						</fieldset>
						<fieldset>
							<div class="input-container full">
								<span class="input-label">Company</span>
								<input type="text" name="<?php echo $v; ?>_company" id="<?php echo $v; ?>_company" value="<?php echo $_POST[$v.'_company']; ?>"/>
							</div>
							<div class="input-container full">
								<span class="input-label">Position(Others)</span>
								<input type="text" name="<?php echo $v; ?>_designation" id="<?php echo $v; ?>_designation" value="<?php echo $_POST[$v.'_designation']; ?>"/>
							</div>
						</fieldset>
						<fieldset>
							<div class="input-container full">
								<span class="input-label">Mailing Address</span>
								<textarea name="<?php echo $v; ?>_address1" id="<?php echo $v; ?>_address1"><?php echo $_POST[$v.'_address1']; ?></textarea>
							</div>
							<div class="input-container full">
								<span class="input-label">Business Address</span>
								<textarea name="<?php echo $v; ?>_address2" id="<?php echo $v; ?>_address2"><?php echo $_POST[$v.'_address2']; ?></textarea>
							</div>
							<div class="input-container full">
								<span class="input-label">Customer Remarks</span>
								<textarea name="<?php echo $v; ?>_borrower_remarks" id="<?php echo $v; ?>_borrower_remarks"><?php echo $_POST[$v.'_borrower_remarks']; ?></textarea>
							</div>
						</fieldset>
						<fieldset>
							<div class="input-container">
								<span class="input-label">Hand Phone</span>
								<input type="text" name="<?php echo $v; ?>_hand_phone" id="<?php echo $v; ?>_hand_phone" value="<?php echo $_POST[$v.'_hand_phone']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">Home Phone</span>
								<input type="text" name="<?php echo $v; ?>_home_phone" id="<?php echo $v; ?>_home_phone" value="<?php echo $_POST[$v.'_home_phone']; ?>"/>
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
						<fieldset>
							<!-- GIRO stuff -->
							<div class="input-container">
								<span class="input-label">Bank Account No</span>
								<input type="text" name="<?php echo $v; ?>_bank_account_number" id="<?php echo $v; ?>_bank_account_number" value="<?php echo $_POST[$v.'_bank_account_number']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">GIRO Bank</span>
								<!-- <input type="text" name="<?php echo $v; ?>_giro_bank" id="<?php echo $v; ?>_giro_bank" value="<?php echo $_POST[$v.'_giro_bank']; ?>"/> -->
								<?php $q = $v."_giro_banks"; echo $$q; ?>
							</div>
							<div class="input-container">
								<span class="input-label">GIRO Branch</span>
								<input type="text" name="<?php echo $v; ?>_giro_branch" id="<?php echo $v; ?>_giro_branch" value="<?php echo $_POST[$v.'_giro_branch']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">GIRO Account No</span>
								<input type="text" name="disbursement1_giro_account_number" id="<?php echo $v; ?>_giro_account_number" value="<?php echo $_POST[$v.'_giro_account_number']; ?>"/>
							</div>
							<!-- GIRO stuff -->
							<?php } ?>
						</fieldset>
					</div>
					<?php } ?>
					<div id="corporate_borrower1_entry" class="borrower_entry">
						<fieldset>
							<div class="input-container full">
								<span class="input-label">Company</span>
								<input type="text" name="corporate_borrower1_company_name" id="corporate_borrower1_company_name" class="required" value="<?php echo $_POST['corporate_borrower1_company_name']; ?>" />
							</div>
							<div class="input-container">
								<span class="input-label">Incorporation Number</span>
								<input type="text" name="corporate_borrower1_incorporation_number" id="corporate_borrower1_incorporation_number" class="required" value="<?php echo $_POST['corporate_borrower1_incorporation_number']; ?>">
							</div>
							<div class="input-container">
								<span class="input-label">Incorporation Date</span>
								<input type="text" name="corporate_borrower1_incorporation_date" id="corporate_borrower1_incorporation_date" class="datepicker" data-format="dd-mm-yy" class="required" value="<?php echo $_POST['corporate_borrower1_incorporation_date']; ?>" >
							</div>
							<div class="input-container full">
								<span class="input-label">Incorporation Address</span>
								<textarea name="corporate_borrower1_incorporation_address" id="corporate_borrower1_incorporation_address"><?php echo $_POST['corporate_borrower1_incorporation_address']; ?></textarea>
							</div>
							<div class="input-container">
								<span class="input-label">Postal Code</span>
								<input type="text" name="corporate_borrower1_pincode" id="corporate_borrower1_pincode" value="<?php echo $_POST['corporate_borrower1_pincode']; ?>"/>
							</div>
							<div class="input-container">
								<span class="input-label">Company Annual Income</span>
								<input type="text" name="corporate_borrower1_annual_income" id="corporate_borrower1_annual_income" class="required" value="<?php echo $_POST['corporate_borrower1_annual_income']; ?>">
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
								<input type="button" name="" value="UN Search" class="green_button un_search un-search-button" data-module="corporate_borrower1"/>
							</div>
							<div class="input-container">
								<span class="input-label">ID Type</span>
								<?php echo $corporate_borrower1_identification_types; ?>
							</div>
							<div class="input-container">
								<span class="input-label">Designation</span>
								<input type="text" name="corporate_borrower1_designation" id="corporate_borrower1_designation" value="<?php echo $_POST['corporate_borrower1_designation']; ?>"  />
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
								<span class="input-label">Citizenship</span>
								<?php echo $corporate_borrower1_countries; ?>
							</div>
						</fieldset>
					</div>
				</div>
				<div id="disbursement1">
					<header>
						<p style="text-align: center; text-transform: uppercase;">Loan Details</p>
					</header>
					<fieldset>
						<div class="input-container">
							<span class="input-label">Account No.</span>
							<input type="text" value="<?php echo $_POST['application1_account_number'] ? $_POST['application1_account_number'] : $account_number; ?>" name="application1_account_number" id="application1_account_number" class="required" <?php if(get_option('auto_account_numbering') && !is_admin()) echo "readonly"; ?>/>
						</div>
						<div class="input-container">
							<span class="input-label">Date</span>
							<input type="text" value="<?php echo $_POST['application1_date'] ? $_POST['application1_date'] : $date; ?>" name="application1_date" id="application1_date" class="required datepicker" data-format="dd-mm-yy">
						</div>
						<div class="input-container">
							<span class="input-label">Purpose</span>
							<?php echo $loan_purposes; ?>
						</div>
						<div class="input-container">
							<span class="input-label">Loan Type</span>
							<?php echo $loan_types; ?>
						</div>
						<div class="input-container full security-details" <?php if($_POST['application1_loan_type_id'] != "1") { ?>style="display: none;"<?php } ?>>
							<span class="input-label">Security Details</span>
							<textarea name="disbursement1_security_details" id="disbursement1_security_details"><?php echo $_POST['disbursement1_security_details']; ?></textarea>
						</div>
						<div class="input-container">
							<span class="input-label">Amount</span>
							<input type="text" name="disbursement1_amount" id="disbursement1_amount" class="required" value="<?php echo $_POST['disbursement1_amount']; ?>">
						</div>
						<div class="input-container">
							<span class="input-label">Installments</span>
							<input type="text" name="disbursement1_installment_count" id="disbursement1_installment_count" class="required" value="<?php echo $_POST['disbursement1_installment_count']; ?>">
						</div>
						<div class="input-container full">
							<span class="input-label">Language</span>
							<?php echo $languages; ?>
						</div>
					</fieldset>
					<fieldset>
						<div class="input-container">
							<span class="input-label">1st Pay Date</span>
							<input type="text" name="disbursement1_first_payment_date" id="disbursement1_first_payment_date" class="datepicker" data-format="dd-mm-yy" value="<?php echo $_POST['disbursement1_first_payment_date']; ?>"/>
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
							<span class="input-label">Late Fee</span>
							<input type="text" name="disbursement1_late_fee" id="disbursement1_late_fee" value="<?php echo $_POST['disbursement1_late_fee']; ?>" />
						</div>
						<!--<div class="input-container">
							<span class="input-label">Legal Fee</span>
							<input type="text" name="disbursement1_legal_fee" id="disbursement1_legal_fee" value="<?php echo $_POST['disbursement1_legal_fee']; ?>" />
						</div>-->
						<div class="input-container">
							<span class="input-label">Contract Var Fee</span>
							<input type="text" name="disbursement1_contract_variation_fee" id="disbursement1_contract_variation_fee" value="<?php echo $_POST['disbursement1_contract_variation_fee']; ?>" />
						</div>
						<div class="input-container">
							<span class="input-label">Cheque/GIRO Fee</span>
							<input type="text" name="disbursement1_cheque_dishonour_fee" id="disbursement1_cheque_dishonour_fee" value="<?php echo $_POST['disbursement1_cheque_dishonour_fee']; ?>" />
						</div>
						<div class="input-container">
							<span class="input-label">Termination Fee</span>
							<input type="text" name="disbursement1_termination_fee" id="disbursement1_termination_fee" value="<?php echo $_POST['disbursement1_termination_fee']; ?>" />
						</div>
					<!--</fieldset>
					<fieldset>-->
						<div class="input-container">
							<span class="input-label">EIR</span>
							<input type="text" name="disbursement1_eir" id="disbursement1_eir" value="<?php echo $_POST['disbursement1_eir']; ?>" readonly/>
							<input type="hidden" name="disbursement1_irr" id="disbursement1_irr" value="<?php echo $_POST['disbursement1_irr']; ?>" readonly/>
						</div>
						<div class="input-container full">
							<span class="input-label">Remarks</span>
							<textarea name="disbursement1_Remarks" id="disbursement1_Remarks"><?php echo $_POST['disbursement1_Remarks']; ?></textarea>
						</div>
						<div class="input-container full">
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
						<p>Loan Plan</p>
					</header>
					<fieldset>
						<div class="input-container">
							<span class="input-label">Interest(%)</span>
							<input type="text" name="loan_plan1_interest_rate" id="loan_plan1_interest_rate" value="<?php echo $_POST['loan_plan1_interest_rate']; ?>" />
						</div>
						<div class="input-container">
							<span class="input-label">Interest Freq</span>
							<?php echo $interest_frequencies; ?>
						</div>
						<div class="input-container">
							<span class="input-label">Late Interest(%)</span>
							<input type="text" name="loan_plan1_late_interest_rate" id="loan_plan1_late_interest_rate" value="<?php echo $_POST['loan_plan1_late_interest_rate']; ?>" />
						</div>
						<div class="input-container">
							<span class="input-label">Interest Calc Metod</span>
							<?php echo $interest_calculation_methods; ?>
						</div>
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
							<th>Date</th>
							<th>Principal</th>
							<th>Interest</th>
							<th>Total</th>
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
		<!--<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>-->
		<script src="<?php echo EXTERNAL; ?>/js/jquery-1.6.2.min.js"></script>
		<script src="<?php echo EXTERNAL; ?>js/ui/jquery-ui-1.8.4.custom.min.js"></script>
		
		<script type="text/javascript" src="<?php echo EXTERNAL; ?>lib/jpegcam/htdocs/webcam.js"></script>
		<script type="text/javascript" src="<?php echo EXTERNAL; ?>lib/printThis/printThis.js"></script>
		<script type="text/javascript" language="javascript">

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
				// var prtContent = document.getElementById("un_search_results");
				// var WinPrint = window.open('', '', 'letf=0,top=0,width=800,height=900,toolbar=0,scrollbars=0,status=0');
				// WinPrint.document.write(prtContent.innerHTML);
				// WinPrint.document.close();
				// WinPrint.focus();
				// WinPrint.print();
				// WinPrint.close();

				$("#un_search_results").printThis();
			})

			function my_callback_function(response) {
				$("#borrower1_image").val(response);
				$("#borrower1_thumb").attr("src", base_url() + "files/borrower_images/" + response);
				$(".webcam_input").hide();
			}
			
			$(document).ready(function(){
				var $disable_annual_income_check = <?php echo $disable_borrower_annual_income_checks; ?>;
				webcam.set_api_url(site_url("borrower/upload_image"));
				webcam.set_quality( 90 ); // JPEG quality (1 - 100)
				webcam.set_shutter_sound( false ); 
				webcam.set_swf_url("<?php echo EXTERNAL; ?>lib/jpegcam/htdocs/webcam.swf");
				webcam.set_hook('onComplete', 'my_callback_function');
				
				$("#webcam").html(webcam.get_html(280, 210));
				
				$(".webcam_input_button").click(function(){
					$(".webcam_input").toggle();
					if($(".webcam_input").is(":visible"))
						$("#borrower1_image_tag").hide();
					else if($("#borrower1_image_tag").attr("src") != "")
						$("#borrower1_image_tag").show();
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
				
				$("#submit_form").click(function(){
					$("#disbursement_form").submit();
					return false;
				})

				$("#corporate_borrower1_uid").keyup(function(){
					if($(this).val().length > 0)
					{
						$("#application1_loan_purpose_id option").filter(function () { return $(this).html() == "Business"; }).attr("selected","selected");
					}
					else
					{
						$("#application1_loan_purpose_id option").filter(function () { return $(this).html() == "Personal"; }).attr("selected","selected");
					}
				})
				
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
				
			});
		</script>
		<?php 
			$this->load->view('include_js'); 
		?>
	</body>
</html>
