<?php

$site_url = site_url();
$lender_name = get_option('lender_name');
$date_format = get_option('date_input_format');
$arf_auto_tick_email_or_sms = get_option('arf_auto_tick_email_or_sms');

$php_date_format = str_replace("%", "", $date_format);
$current_date = date($php_date_format);
$today_date = date($php_date_format); /* always today (for ARF: show today's due when opening from CMR) */
$current_year = date("Y");
$format = get_format_hint($date_format);
$jquery_format = str_replace('yy' , 'y' , $format);

// Use actual filter dates in inputs when set (so date filter reflects current results)
$opening_date_display = (isset($opening_date) && $opening_date !== '') ? date($php_date_format, strtotime($opening_date)) : $current_date;
$closing_date_display = (isset($closing_date) && $closing_date !== '') ? date($php_date_format, strtotime($closing_date)) : $current_date;

if(get_option('remain_at_last_entered_date_for_arf_in_cmr'))
{
	$repayment_date = $this->db->get_first("SELECT date FROM repayments ORDER BY ID DESC LIMIT 1");
	$current_date = date($php_date_format, strtotime($repayment_date));
}

$result = $this->db->query("SELECT id, name FROM agents");
if(mysqli_num_rows($result) > 0)
{
	while($r = mysqli_fetch_assoc($result))
		$array[$r['id']] = $r['name'];
}
$agent_dd = drop_down_a("agent_id", $array, '', true, '', $first_text = 'None');

$single_amount_collection = get_option("enable_single_amount_collection") ? get_option("enable_single_amount_collection") : '0';

//Dropdowns for Repayment add form
$default_repayment_payment_type_id = get_option("default_repayment_payment_type_id") ? get_option("default_repayment_payment_type_id") : '1';
$payment_type_dd = drop_down("payment_type_id", "payment_types", "id", "name", $default_repayment_payment_type_id, true, true);
$payer_type_dd = drop_down("payer_type_id", "payer_types", "id", "name");
$payer_type_edit_dd = drop_down("payer_type_edit_id", "payer_types", "id", "name");
$ps_dd = drop_down_a("skip_payment_schedule_id", array(), '');

$blacklist_reason_dd = drop_down("blacklist_reason_id", "blacklist_reasons", "id", "name", '', true, true);

//$book_dd = drop_down("book_id", "books", "id", "name", "", true, true);
$agent_clause = get_agent_books();
if($agent_clause) $agent_clause = " AND $agent_clause";
if(get_option('enable_bad_good_books_in_dropdown'))
	$book_hash = $this->db->get_hash("SELECT id, name FROM books WHERE Bank = '1' $agent_clause");
else
	$book_hash = $this->db->get_hash("SELECT id, name FROM books WHERE Bank = '1' AND name NOT IN('Bad Debt Book', 'Goodwill Book') $agent_clause");
	
if(!$book_hash)
	$book_hash = array();
//$book_hash[0] = "Select";
//$book_hash = array_merge(array('0' => 'Select'), $book_hash);
$book_hash = array('0' => 'Select') + $book_hash;
$default_repayment_book_id = get_option("default_repayment_book_id");
$book_dd = drop_down_a("book_id", $book_hash, $default_repayment_book_id, "", true);

$book_hash = $this->db->get_hash("SELECT id, name FROM books WHERE Bank = '1' $agent_clause");
//$book_hash[0] = "Select";
//$book_hash = array_merge(array('0' => 'Select'), $book_hash);
//$book_hash = array('0' => 'Select') + $book_hash;
//print_r($book_hash);

//$book_hash = array_merge(array('0'=>'Select'),$book_hash);

$default_repayment_book_id = get_option("default_repayment_book_id");
$book_dd_edit = drop_down_a("book_id", $book_hash, $default_repayment_book_id, "", true);

//Dropdowns for Followup add form
//$disbursement_dd = drop_down_a("disbursement_id", $array, '', true, '');

$disable_repayment_form_autocalculation = get_option("disable_repayment_form_autocalculation");
if(!$disable_repayment_form_autocalculation) $disable_repayment_form_autocalculation = "0";

$erase_bank_receipt_numbers = get_option("erase_bank_receipt_numbers");
if(!$erase_bank_receipt_numbers) $erase_bank_receipt_numbers = "0";


?>

<!DOCTYPE html>
<html lang="en">
	<head>
		<base href="<?php echo base_url(); ?>">
		<style>
			* {font-size: 11px; margin: 0; padding: 0;
				box-sizing: border-box;
				-moz-box-sizing: border-box;
			}
			body{_padding: 20px; font-family: arial, helvetica, georgia; background: #eee;}
			a {_text-decoration: none; color: #270; font-weight: bold;}
	
			.listing {border-left: 1px solid #69c; border-bottom: 1px solid #69c; border-right: 1px solid #69c; background: #fff; border-collapse:collapse; width: 100%;}
			.listing th, .listing td {border-top: 1px solid #69c; _border-right: 1px solid #69c; padding: 5px;vertical-align: top; text-align: left;}
			.listing th {width: 200px; text-align: left; font-weight: bold; background: #444; color: white;}
			.listing td {}
			.listing tr:hover {background: #eee;}
			.nobottomborder td, .nobottomborder th {border-top-color: transparent;}
			
			.calendar {clear: both;}
			.result_head { margin: 15px 0; font-size: 18px; font-style: italic; color: #333;}
			
			.info { _border-bottom: 1px solid #69c; border-collapse:collapse; width: 100%; margin-top: 10px;}
			.info th {width: 90px;}
			.info th, .info td{text-align: left; padding: 5px 0; _border-bottom: 1px solid #69c; _border-right: 1px solid #69c; }
			.info td div {padding: 5px 0; 
			}
			.info td div.green {background: green; color: white; font-weight: bold;	}
			.info td div.orange {background: darkorange; color: white; font-weight: bold;}
			.info td div span {text-shadow: 0 0 5px rgba(0, 0, 0, 0.75); padding: 10px;}
			
			#output {width: 100%; }
			#table {padding: 10px;width: 55%; float: left; background: #fff; border-right: 1px solid #ccc; _box-shadow: 0 0 10px 0px rgba(0, 0, 0, 0.35); min-height: 600px;margin-bottom: 20px;}
			#table>.listing td{padding: 10px 5px;}
			#extra_information {width: 45%; _border-left: 1px solid #ccc; padding: 10px; background: #fff; _box-shadow: 0 0 10px 0px rgba(0, 0, 0, 0.35); min-height: 600px; margin-bottom: 20px;
				position: absolute; right: 0px; top: 45px;
			}
			#table_controls {padding-bottom: 10px; border-bottom: 1px solid #ccc;}
			
			#extra_information table {margin-bottom: 15px;}
			#extra_information .listing, #extra_information .listing {border-right: 1px solid #69c;border-bottom: 1px solid #69c;}
			#extra_information .listing th {background: #69c;}
			#extra_information .listing th, #extra_information .listing td {border-right: 0 none; border-bottom: 0 none; border-top: 1px solid #69c; _white-space: nowrap;}
			#extra_information h4 {background: #444; padding: 10px; color: white;}
			#extra_information h4 a {color: white;}
			
			h1 {text-align: center; font-size: 10pt; text-decoration: none;}
			h2 {font-size: 11pt;}
			h4 {text-transform: uppercase; padding: 12px 0;}
			
			/*.row_more {display: none;}*/
			.show_more {
				display: inline-block; 
				line-height: 8px; 
				border: 2px solid #69c; 
				padding: 5px; 
				border-radius: 3px; 
				color: #69c; 
				font-family: entypo; 
				font-size: 30px;
				cursor: pointer;
			}
			.active .show_more {
				color: white;
				background: darkgreen;
				border-color: darkgreen;
			}
			tr.active {
				background: #CEFCCC;
			}
			
			input[type=text], select, textarea {
				border: 2px solid #aaa;
				padding: 2px;
				font-family: ubuntu, arial;
				outline: none; 
				color: #444;
				width: 100px;
				background: white;
				font-size: 12px;
			}
			
			.loader {margin: 0 auto; display: block; text-align: center; padding: 75px 0; opacity: 0.5;}
			
			.followup_remarks {
				font-weight: bold;
				font-style: italic;
				color: #a00;
			}
			
			#load_overdues, .green_button {
				display: inline-block;
				color: white;
				border-radius: 3px;
				padding: 7px 15px;
				margin-bottom: 10px;
				text-transform: uppercase;
				text-decoration: none;
				text-align: center;
				border: 0 none;
				font-weight: bold;
				cursor: pointer;
				
				background: -webkit-linear-gradient(green, darkgreen);
				background: -moz-linear-gradient(green, darkgreen);
				background: linear-gradient(green, darkgreen);
				
			}
			#load_overdues {
				width: 300px;
				display: block;
				margin: 20px auto;
				clear: both;
			}
			#load_overdues.loading {
				opacity: 0.25;
			}
			.blacklist_alert {
				color: black;
				text-shadow: 0 0 2px red;
			}
			#agent_id {width: 100px;}
			
			
			
			.modal_close {
				float: right;
				_font-weight: bold;
				margin: 15px 0;
				color: #666;
				font-weight: bold;
				cursor: pointer;
			}
			.modal_close:hover {
				color: #000;
			}
			
			.add_repayment, .add_followup,.calculator {
				_padding: 2px 5px;
				_font-weight: bold;
				_font-size: 10px;
				_float: right;
				_margin: -4px;
			}
			#add_repayment_os_principal {display: none;}
			
			.modal_form {
				display: none;
				background: white; 
				border: 1px solid #999; 
				padding: 10px 20px; 
				position: absolute; 
				top: 25px; left: 50%;
				box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
			}
			#calculator_form,#add_repayment_form, #edit_repayment_form {width: 850px; _margin-left: -450px; max-height: 90%; overflow: scroll; left: 25px; bottom: 25px; top: auto;}
			#add_followup_form, #edit_followup_form, #edit_cd_form, #add_record_of_location_form {width: 500px; margin-left: -250px;}
			#add_demand_letter_loan_amount_only_form {width: 400px; margin-left: -200px;}
			input[type=submit][disabled=disabled].green_button { background: #aaa; }
			#add_demand_letter_loan_amount_only_form div > .account_info {font-weight:bold; margin-left:10px;}
			#send_sms_form, #send_bulk_email_form, #send_bulk_sms_form {width: 500px; margin-left: -250px;}
			#send_sms_form textarea, #send_bulk_email_form textarea, #send_bulk_sms_form textarea {height: 100px;}
			select.borrower_ids { height:auto;margin-bottom:10px; }
			#edit_remarks_form, #edit_borrower_remarks_form {width: 400px; margin-left: -200px;}
			#edit_remarks_form textarea, #edit_borrower_remarks_form textarea {height: 100px; width: 300px;}
			#declare_blacklist_form {width: 400px; margin-left: -200px;}

			.repayment_logs, .paystt_logs {background: #eee; margin-left: -20px; margin-right: -20px; padding: 20px; display: none; margin-bottom: -10px;}
			.max_value {display: none;}
			
			.modal_form input[type="text"], .modal_form textarea, .modal_form select {
				width: 100%;
				border: 1px solid #999;
				padding: 3px;
			}
			.modal_form input[type="text"]:focus, .modal_form textarea:focus, .modal_form select:focus 
			{
				border-color: #47A;
				box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.35);
			}
			.modal_form th, .modal_form td {
				padding: 3px 2px;
			}
			.modal_form th {
				text-align: left; 
				width: 80px;
				font-weight: normal;
				font-size: 11px;
				vertical-align: top;
				padding-top: 9px;
			}
			.modal_form .table_division {
				width: 50%;
				vertical-align: top;
				padding: 0;
			}
			.modal_form .table_division table {
				width: 100%;
			}
			.modal_form .table_division:nth-child(1) {
				_padding-right: 15px;
				_border-right: 1px dotted #ccc;
			}
			.modal_form .table_division:nth-child(2) {
				padding-left: 15px;
			}
			.modal_form .table_division:nth-child(2) td {
				width: 50px;
			}
			.modal_form .table_division table.checkbox_controls {
				width: auto; 
				margin-left: -5px;
			}
			.modal_form .checkbox_controls th {
				width: 16px;
				padding-top: 4px;
			}
			.modal_form .checkbox_controls td {
				padding-right: 10px;
			}
			.modal_form h4 {
				font-size: 16px; 
				font-weight: normal; 
				text-transform: none; 
				border-bottom: 1px solid #999; 
				margin-bottom: 10px;
				_color: #333;
			}
			.modal_form h4 span {
				font-size: 16px; 
				_color: #000;
				_border-bottom: 1px dotted black;
				_font-style: italic;
				font-weight: bold;
			}
			
			
			
			.red, .redtext {color: #a00;}
			.green, .greentext {color: #0a0;}
			.grey {color: grey;}
			.message_success li {color: #0a0; list-style-type: none;}
			.orange{ color: orange; }
			
			.greenbg {background: green; color: white; font-weight: bold;}
			.lightgreenbg {background: lightgreen;}
			.greybg {background: grey; color: white;}
			.orangebg {background: pink;}
			
			.delete_followup, .delete_repayment {color: #a00; cursor: pointer;}
			.edit_followup, .edit_repayment {color: #aa0; cursor: pointer;}

			td.lightgreenbg:hover span.amountleft {
				display: block!important;
				position: absolute;
				background: #eee;
				border: 1px solid #333;
				padding: 5px;
			}

			span.amountleft {
				display: none;
			}
			
			.pr_pf {position: relative;}
			.pr_pf span {display: none; position: absolute; right: 100%; top: 0; z-index: 9999; width: 100px; background: white; padding: 5px; box-shadow: 0 0 5px 0 rgba(0, 0, 0, 0.25);}
			/*.pr_pf span:empty-child {display: none;}*/
			.pr_pf:hover span {display: block;}
			
			.calendar {
				width: 100%;
				border-top: 1px solid #ccc;
				border-left: 1px solid #ccc;
				border-collapse:collapse;
			}
			.calendar_cell {
				border-right: 1px solid #ccc;
				border-bottom: 1px solid #ccc;
				width: 14.28%;
				padding: 5px;
				position: relative;
			}
			.calendar_row .calendar_cell:hover {
				background: white;
				background: azure;
				_border-right-color: azure;
				box-shadow: 5px 8px 6px -3px rgba(0, 0, 0, 0.25);
			}
			.calendar .overlay {
				visibility: hidden;
				margin: 0 -5px;
				position: relative;
				display: block;
				-webkit-transition: all 0.00125s;
			}
			.calendar .overlay li {
				list-style-type: none;
				padding: 2px;
			}
			.calendar_row .calendar_cell:hover .overlay {
				visibility: visible;
			}
			.overlay .listing {
				border: 0 none;
				z-index: 1;
				box-shadow: 0 5px 0 0 rgb(167, 231, 231);
				box-shadow: 0 10px 6px -6px rgba(0, 0, 0, 0.25);
				background: none;
				position: absolute;
				_margin: 5px;
				background: azure;
				min-height: 200%;
				width: 300%; min-height: 200%;
				border: 1px solid #ccc;
				top: -45px; left: 100%;
			}
			.overlay .listing td {
				border-right: 0 none;
				cursor: pointer;
				border-color: #ccc;
			}
			.calendar .calendar_cell.active {background: lightyellow;}
			
			.calendar {display: table;}
			.calendar_head, .calendar_row {display: table-row; _width: 100%;}
			.calendar_head .calendar_cell, .calendar_row .calendar_cell {display: table-cell; _width: 14.28%; }
			.calendar_row .calendar_cell {_height: 200px; box-sizing: border-box;}
			
			@font-face {
				font-family: 'entypo';
				src: url('<?php echo EXTERNAL; ?>themes/blue1/entypo.ttf');
			}
			@-moz-document url-prefix() {
				
			}
			
			/*styles copied from giveloan*/
			#header {
				_overflow: hidden;
				height: 45px;
				border-bottom: 1px solid #999;
				background: #0E3246;
				background: #333;
			}
			#header th, #header td {
				vertical-align: top; padding-right: 5px;
			}
			#header th {
				padding: 5px 5px 5px 0;
			}
			#control_bar {
				padding: 0 30px;
				float: right;
			}
			#search_box {
				padding: 10px 10px 0 10px;
				float: left;
				color: white;
			}
			#date_filter {
				width: 460px;
			}
			#control_bar { padding: 0 30px; float: right;}
			#control_bar a {display: block; float: left; line-height: 45px; margin-left: 20px; font-size: 13px; font-weight: bold; color: white; text-decoration: none;}

			.low_income_symbol, .surety_symbol {width: 10px; height: 10px; background: plum; border-radius: 100%; display: inline-block;}
			.low_income_symbol span, .surety_symbol span {white-space: nowrap;}
			.surety_symbol {background: #0A58AA;}
			.show_remarks {position: relative; cursor: pointer;}

			.status-Closed .account_number {background: rgba(0, 0, 0, 0.5); color: white;}
			.account_bg {background: rgb(211,211,211) !import;}
			.status-Closed .account_number a {color: white;}
			.status-BadDebt .account_number {background: rgba(200, 0, 0, 0.5); color: white;}
			.status-BadDebt .account_number a {color: white;}

			.close_message { color: #a00; }

			@media print
			{
				.non-printable { display: none; }
				#table {border: 0 none;}
				.listing th {color: #444;}
				#load_overdues {display: none;}
			}
		</style>
		<link href="<?php echo EXTERNAL.'themes/omikron/css/menu.css'; ?>" rel="stylesheet">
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

			.negative {border: 2px solid #a00 !important;}
			.ajax_message { padding-bottom: 5px; }
			.message_info li {
				border: 1px solid #33C3CF;
				color: #006A7F;
				background: #CFF7FF;
				word-wrap: break-word;
			}
			#delete_error_message { padding: 5px; }
			
			.message_error li, .message_success li, .message_info li , label.error
			{
				font-weight: bold;
				padding: 10px;
				list-style-type: none;
				margin: 3px 0;
			}
			.message_error li , label.error
			{
				border: 1px solid #a00;
				color: #a00;
				background: #FFCFCF;
				display:block;
			}
			.message_success li
			{
				border: 1px solid #0a0;
				color: #0a0;
				background: #CFFFCF;
			}
			.message_info li
			{
				border: 1px solid #33C3CF;
				color: #006A7F;
				background: #CFF7FF;
			}
			.green_button.disabled {
				opacity: 0.5;
			}

			/* .repayment_close_loan_wrapper {display: none;} */
		</style>
		<style>
			<?php $this->load->view("form"); ?>
		</style>
		<link rel="stylesheet" type="text/css" href="<?php echo EXTERNAL; ?>/js/ui/css/ui-lightness/jquery-ui-1.8.4.custom.css">
		<!--<link href='http://fonts.googleapis.com/css?family=Ubuntu' rel='stylesheet' type='text/css'>-->
		<script src='<?php echo EXTERNAL; ?>/js/jquery-1.7.2.min.js'></script>
		<script src='<?php echo EXTERNAL; ?>/js/ui/jquery-ui-1.8.4.custom.min.js'></script>
		<script type="text/javascript" language="javascript">
			/**
			* jQuery Unveil
			* A very lightweight jQuery plugin to lazy load images
			* http://luis-almeida.github.com/unveil
			*
			* Licensed under the MIT license.
			* Copyright 2012 Luís Almeida
			* https://github.com/luis-almeida
			*/
			(function($){$.fn.unveil=function(threshold){var $w=$(window),th=threshold||0,images=this,loaded,inview,source;this.one("unveil",function(){source=this.getAttribute("data-src");this.setAttribute("src",source);this.removeAttribute("data-src");});function unveil(){inview=images.filter(function(){var $e=$(this),wt=$w.scrollTop(),wb=wt+$w.height(),et=$e.offset().top,eb=et+$e.height();return eb>=wt-th&&et<=wb+th;});loaded=inview.trigger("unveil");images=images.not(loaded);}$w.scroll(unveil);$w.resize(unveil);unveil();return this;};})(jQuery);
		</script>
	</head>
	<body class="page_cmr">
		<div id="header" class="non-printable">
			<!-- <div id="control_bar">
				<a href="<?php echo site_url('page/index'); ?>">Dashboard</a>
				<a href="<?php echo site_url('application_june/add'); ?>">Give Loan</a>
			</div> -->
			<?php $this->load->view('topmenu'); ?>
			<div id="search_box">
				<div id="date_filter" style="float:left;">
					<form>
						<table border="0" cellpadding="0" cellspacing="0">
							<tr>
								<td><input type="text" class="datepicker" name="opening_date" id="opening_date" data-format="<?php echo $jquery_format; ?>" value="<?php echo $opening_date_display; ?>"/></td>
								<th>To: </th>
								<td><input type="text" class="datepicker" name="closing_date" id="closing_date" data-format="<?php echo $jquery_format; ?>" value="<?php echo $closing_date_display; ?>"/></td>
								<td style="width: 216px;">
									<input type="submit" name="submit" value="GO" class="green_button" style="margin-bottom: 0;"/>
									<?php if($this->access->get_permission("repayment", "print_payment_due_excel")) { ?>
									<a href="#" id="excel_report" data-overdue_clicked="0" class="green_button" style="margin: 2px;">Excel</a>
									<?php } ?>
									<?php 
									if($this->access->get_permission("payment_due", "regenerate")){
									//if(is_admin()) { ?>
									<a href="<?php echo site_url('payment_due/regenerate'); ?>" id="regenerate_cmr" class="green_button" style="margin: 2px;">Regenerate</a>
									<?php } ?>
								</td>
							</tr>
						</table>
					</form>
				</div>
				<div id="agent_filter" style="float:left;">
					<table>
						<tr>
							<th>Agent Filter: </th>
							<td><?php echo $agent_dd; ?></td>
						</tr>
					</table>
				</div>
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
		<div id="output">
			<div id="table">
				<div id="account_search" class="non-printable" style="float:right; padding: 10px;">
					<form>
						<table>
							<tr>
								<?php if(get_option('cmr_hide_loans_if_followup_in_future')){ ?>
								<td><input type="button" class=" green_button btn_view_hidden_loans" value="View Hidden Loan(s)" style="margin-bottom: 0px;" /></td>
								<?php } ?>
								<td>
									<span class='help'></span>
									<input type="text" name="account_search" placeholder="Search" style="width: 150px;"/>
									<input type="radio" name="search_field" value="account" checked="checked"/>Account &nbsp;
									<input type="radio" name="search_field" value="id" />ID &nbsp;
									<input type="radio" name="search_field" value="borrower" />Customer &nbsp;
									<input type="radio" name="search_field" value="phone" />Phone &nbsp;
									<!-- Rating removed as per requirements -->
								</td>
								<td><input type="submit" name="submit" value="GO"/></td>
							</tr>
						</table>
					</form>
				</div>
				<div class="results" style="clear:both">
					<div class="result_block search"></div>
					<?php $this->load->view("payment_due/payment_due_results", array("dues" => $dues, "totals" => $totals, 'opening_date' => $opening_date, 'closing_date' => $closing_date)); ?>
					<a href="" id="load_overdues">Load Overdues</a>
					Overdues: <a href="<?php echo site_url('payment_due/overdue_report/overdues'); ?>" target="_blank"><?php echo $overdues; ?></a>
					Overdues14: <a href="<?php echo site_url('payment_due/overdue_report/overdues14'); ?>" target="_blank"><?php echo $overdues14; ?></a>
					Overdues without followup: <a href="<?php echo site_url('payment_due/overdue_report/overdues_without_followup'); ?>" target="_blank"><?php echo $overdues_without_followup; ?></a> 
					Overdue without followup (including blacklisted): <a href="<?php echo site_url('payment_due/overdue_report/overdues_without_followup_including_blacklisted'); ?>" target="_blank"><?php echo $overdues_without_followup_including_black_listed; ?></a> 
					Overdues without any payment: <a href="<?php echo site_url('payment_due/overdue_report/overdues_without_any_payment'); ?>" target="_blank"><?php echo $overdues_without_any_payment; ?></a>
				</div>
			</div>
			<div id="extra_information" class="non-printable"></div>
		</div>
		<div id="modal_forms" style="display: none; clear: both; background: rgba(0, 0, 0, 0.5); position: fixed; top: 0; left: 0; right: 0; bottom: 0;">
			<form id="edit_cd_form" class="modal_form">
				<span class="modal_close">X</span>
				<h4>Edit Contact Details<span class="edit_cd_form_account_number"></span></h4>
				<div class="ajax_message green"></div>
				<input type="hidden" id="disbursement_id" name="disbursement_id" value="" />
				<table>
					<tr>
						<th>Email</th>
						<td><input type='text' name='email' value=''/></td>
						<th>Current Employer</th>
						<td><input type='text' name='company' value=''/></td>
					</tr>
					<tr>
						<th>Work Phone</th>
						<td><input type='text' name='work_phone' value=''/></td>
						<th>Home Phone</th>
						<td><input type='text' name='home_phone' value=''/></td>
					</tr>
					<tr>
						<th>Hand Phone</th>
						<td><input type='text' name='hand_phone' value=''/></td>
						<th>SMS Phone</th>
						<td><input type='text' name='sms_phone' value=''/></td>
					</tr>
					<tr>
						<th>Mailing Address</th>
						<td><textarea name='address1' id='address1' style="height: 100px"></textarea></td>
						<th>Business Address</th>
						<td><textarea name='address2' id='address2' style="height: 100px"></textarea></td>
					</tr>
				</table>
				<input type="submit" name="submit" value="submit" class="green_button"/>
			</form>
			<form id="calculator_form" class="modal_form">
				<!--
					739 -> calculator form
					1698 -> date change event
					2344 -> calculate_repayment_for_calc
					2624 -> calculate_repayment_total_calc
					2051 -> change event for all inputs
				-->
				<span class="modal_close">X</span>
				<h4>Calculator for Account <span class="calculator_form_account_number"></span></h4>
				<div class="ajax_message"></div>
				<span id="add_repayment_os_principal_calc"></span>
				<input type="hidden" id="max_cap_principal_calc" value="">
				<input type="hidden" id="max_cap_full_os_principal_calc" value="">
				<input type="hidden" id="max_cap_interest_calc" value="">
				<input type="hidden" id="max_cap_compound_interest_calc" value="">
				<input type="hidden" id="max_cap_interest_growth_calc" value="">
				<input type="hidden" id="max_cap_late_fee_calc" value="">
				<input type="hidden" id="max_cap_late_interest_calc" value="">
				<input type="hidden" id="max_cap_contract_variation_fee_calc" value="">
				<input type="hidden" id="max_cap_closing_total_calc" value="">
				
				<table>
					<tr>
						
						<td class="table_division">
							<table>
								<tr>
									<th>Costs</th>
									<td>

										<input type="text" name="principal_calc" id="repayment_principal_calc" value="" data-original-value="" class="check_max_cap repayment_sequence_<?php echo get_option('sac_principal_preference'); ?>"/>
									</td>
									<th>
										Rates<br />
										(CI: <span class="compound_interest_label">0</span><?php if(get_option("enable_interest_growth")) { ?>, IG: <span class="interest_growth_label">0</span><?php } ?>)
									</th>
									<td>
										<input type="text" name="interest_calc" id="repayment_interest_calc" value="" data-original-value="" class="check_max_cap repayment_sequence_<?php echo get_option('sac_interest_preference'); ?>" />
										<input type="hidden" name="compound_interest_calc" id="repayment_compound_interest_calc" value="" />
										<input type="hidden" name="interest_growth_calc" id="repayment_interest_growth_calc" value="" />
									</td>
								</tr>
								<tr>
									<th>Legal Fee</th>
									<td><input type="text" name="legal_fee_calc" id="repayment_legal_fee_calc" value="" class="check_max_cap" /></td>
									<th>Contract Var.</th>
									<td><input type="text" name="contract_variation_fee_calc" id="repayment_contract_variation_fee_calc" value="" class="check_max_cap" /></td>
								</tr>
								<tr>
									<th>Cheque</th>
									<td><input type="text" name="cheque_dishonoured_fee_calc" id="repayment_cheque_dishonoured_fee_calc" value=""  /></td>
									<th>Termination Fee.</th>
									<td><input type="text" name="termination_fee_calc" id="repayment_termination_fee_calc" value=""  /></td>
								</tr>
								<tr>
									<th>Late Fee</th>
									<td>
										<input type="text" name="late_fee_calc" id="repayment_late_fee_calc" value="" data-original-value="" class="check_max_cap repayment_sequence_<?php echo get_option('sac_late_fee_preference'); ?>" />
									</td>
									<th>Late Interest</th>
									<td>
										<input type="text" name="late_interest_calc" id="repayment_late_interest_calc" value="" data-original-value="" class="check_max_cap repayment_sequence_<?php echo get_option('sac_late_interest_preference'); ?>" />
									</td>
								</tr>
								<tr>
									<th>Date</th>
									<td>
										<select style="display: none;" name="disbursement_id" id="disbursement_id">
											<option value=""></option>
										</select>	
										<input  type="text" name="date" id="repayment_date1" data-current_date="<?php echo $current_date; ?>" value="<?php echo $current_date;?> " class="datepicker"/>
									</td>
									<th>Administrative Fees</th>
									<td><input type="text" name="acceptance_fee_calc" value="" /></td>
								</tr>
								<tr>
									<td colspan="4" style="padding: 5px 0;"><hr /></td>
								</tr>
								<tr>
									<th colspan="3">Total Amount</th>
									<td><input type="text" name="amount_calc" id="repayment_amount_calc" value="" /></td>
								</tr>
								<tr>
									<td colspan="4" style="padding: 5px 0;">
										<hr />
										<?php if(get_option('enable_max_value_filter_for_arf')) { ?>
										<span class="repayment_interest max_value"></span>
										<span class="repayment_late_fee max_value"></span>
										<span class="repayment_late_interest max_value"></span>
										<?php } ?>
									</td>
								</tr>
							</table>
							<div id="load_cal_schedule">
								
								
							</div>

						</td>
					</tr>
				</table>
				<?php //if($this->access->get_permission("payment_due", "create_repayment")) { ?>
				<!--<input type="submit" name="submit" value="submit" class="green_button arf_button"/>-->
				
				<?php //} ?>
				<div class="repayment_logs"></div>
				<div class="paystt_logs"></div>
			</form>
			<form id="add_repayment_form" class="modal_form">
				<span class="modal_close">X</span>
				<h4>Add Repayment for Account <span class="add_repayment_form_account_number"></span></h4>
				<div class="ajax_message"></div>
				<span id="add_repayment_os_principal"></span>
				<input type="hidden" name="payment_type_id" id="payment_type_id" value="<?php echo $default_repayment_payment_type_id; ?>">
				<input type="hidden" name="transaction_number" value="">
				<input type="hidden" name="legal_fee" id="repayment_legal_fee" value="0">
				<input type="hidden" name="contract_variation_fee" id="repayment_contract_variation_fee" value="0">
				<input type="hidden" name="termination_fee" id="repayment_termination_fee" value="0">
				<input type="hidden" id="max_cap_principal" value="">
				<input type="hidden" id="max_cap_full_os_principal" value="">
				<input type="hidden" id="max_cap_interest" value="">
				<input type="hidden" id="max_cap_compound_interest" value="">
				<input type="hidden" id="max_cap_interest_growth" value="">
				<input type="hidden" id="max_cap_late_fee" value="">
				<input type="hidden" id="max_cap_late_interest" value="">
				<input type="hidden" id="max_cap_contract_variation_fee" value="">
				<input type="hidden" id="max_cap_closing_total" value="">
				
				<table>
					<tr>
						<td class="table_division">
							<table id="repay">
								<tr>
									<th>Account</th>
									<td colspan="3">
										<!-- <input type="hidden" id="disbursement_id" name="disbursement_id" value="" /> --> 
										<select name="disbursement_id" id="disbursement_id">
											<option value=""></option>
										</select>
									</td>
								</tr>
								<tr>
									<th>Receipt No.</th>
									<td><input type="text" name="receipt_number" id="repayment_receipt_number" value="" <?php if(get_option('lock_receipt_number_input_field')) {echo "readonly='readonly'";} ?>/></td>
									<th>Date</th>
									<td><input type="text" name="date" id="repayment_date" data-current_date="<?php echo $current_date; ?>" value="<?php echo $current_date;?> " class="datepicker"/></td>
								</tr>
								<tr>
									<th>Book</th>
									<td><?php echo $book_dd; ?></td>
									<th>Item Type</th>
									<td><?php echo $payer_type_dd; ?></td>
								</tr>

								<tr class="pay">
									<th>Full Name</th>
									<td><input type="text" name="other_full_name" id="other_full_name" value="" /></td>
									<th>Id No</th>
									<td><input type="text" name="other_id_no" id="other_id_no" value="" /></td>
								</tr>

								<tr class="pay">
									<th>Address</th>
									<td><input type="text" name="other_address" id="other_address" value="" /></td>
									<th>Contact No</th>
									<td><input type="text" name="other_contact_no" id="other_contact_no" value="" /></td>
								</tr>

								<tr>
									<th>Remarks</th>
									<td colspan="3"><textarea name="remarks" id="repayment_remarks"></textarea></td>
								</tr>
								<!-- Skip PS removed as per requirement -->
								<tr>
									<td colspan="4">
										<table class="checkbox_controls">
											<tr>
												<th class="repayment_close_loan_wrapper"><input type="checkbox" name="close_loan" value="1" id="repayment_close_loan" /></th> <!-- disabled="disabled" -->
												<td colspan="7">Close Loan </td>
											</tr>
										</table>
									</td>
								</tr>
								<tr>
									<td colspan="4">
										<table class="checkbox_controls">
											<tr>
												<?php if(get_option('enable_max_value_filter_for_arf')) { ?>
												<th><input type="checkbox" name="allow_excess_value" value="1" id="repayment_allow_excess_value"/></th>
												<td>Allow excess value (I/LI/LF)</td>
												<?php } ?>
												<?php if(get_option('enable_auto_goodwill_4_cents')) { ?>
												<th><input type="checkbox" name="declare_goodwill" value="1" id="repayment_declare_goodwill"/></th>
												<td>Declare goodwill</td>
												<?php } ?>
											</tr>
										</table>
									</td>
								</tr>
								<tr>
									<td colspan="4" class="overflow_error"></td>
								</tr>
							</table>
						</td>
						<td class="table_division">
							<table>
							<?php if(get_option('enable_rebate')){ ?>	
								<input type="hidden" name="max_principal_for_rebate" id="max_principal_for_rebate" value="">
								<input type="hidden" name="max_interest_for_rebate" id="max_interest_for_rebate" value="">
								<input type="hidden" name="rebate_redeemed_amount" id="rebate_redeemed_amount" value="0">
								<tr class="total_rebate_earned_label_tr" align="right">
									<td colspan="2" style="color:green;" class="total_rebate_value" rel="0">Total rebate earned: <span class="total_rebate_label">$0.00</span></td>
									<td colspan="2" style="color:blue;" class="total_rebate_for_this_value" rel="0">Rebate on this repayment: <span class="total_rebate_for_this_label" rel="0">$0.00</span></td>
								</tr>
								<tr class="rebate_label_tr_1" style="display:none;" align="right" rel="0"><td colspan="3" style="color:red;">Rebate applicable on this repayment: <span class="rebate_label" rel="0">0</span></td><td><input type="checkbox" name="apply_rebate" id="apply_rebate" value="1"><span>Apply</span></td></tr>
								<?php } ?>	
								<tr>
									<th>Cost Price</th>
									<td><input type="text" name="principal" id="repayment_principal" value="" data-original-value="" class="check_max_cap repayment_sequence_<?php echo get_option('sac_principal_preference'); ?>"/></td>
									<th>Rates</th>
									<td>
										<input type="text" name="interest" id="repayment_interest" value="" data-original-value="" class="check_max_cap repayment_sequence_<?php echo get_option('sac_interest_preference'); ?>" />
										<input type="hidden" name="compound_interest" id="repayment_compound_interest" value="" />
										<input type="hidden" name="interest_growth" id="repayment_interest_growth" value="" />
									</td>
								</tr>
								<tr>
									<th>Late Fee</th>
									<td>
										<input type="text" name="late_fee" id="repayment_late_fee" value="" data-original-value="" class="check_max_cap repayment_sequence_<?php echo get_option('sac_late_fee_preference'); ?>" />
									</td>
									<th></th>
									<td></td>
								</tr>
								<!-- <tr>
									<th>Late Fee</th>
									<td>
										<input type="text" name="late_fee" id="repayment_late_fee" value="" data-original-value="" class="check_max_cap repayment_sequence_<?php echo get_option('sac_late_fee_preference'); ?>" />
									</td>
									<th>Late Interest</th>
									<td>
										<input type="text" name="late_interest" id="repayment_late_interest" value="" data-original-value="" class="check_max_cap repayment_sequence_<?php echo get_option('sac_late_interest_preference'); ?>" />
									</td>
								</tr> -->
								<!-- <tr>
									<th></th>
									<td></td>
									<th>Administrative Fees</th>
									<td><input type="text" name="acceptance_fee" value="" /></td>
								</tr> -->
								<tr>
									<td colspan="4" style="padding: 5px 0;"></td>
								</tr>
								<tr>
									<td colspan="4" style="padding: 5px 0;"><hr /></td>
								</tr>
								<tr>
									<th colspan="3">Total Amount</th>
									<td><input type="text" name="amount" id="repayment_amount" value="" /></td>
								</tr>
								<tr>
									<td colspan="4" style="padding: 5px 0;">
										<hr />
										<?php if(get_option('enable_max_value_filter_for_arf')) { ?>
										<span class="repayment_interest max_value"></span>
										<span class="repayment_late_fee max_value"></span>
										<span class="repayment_late_interest max_value"></span>
										<?php } ?>
									</td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
				<?php if($this->access->get_permission("payment_due", "create_repayment")) { ?>
				<input type="submit" name="submit" value="submit" class="green_button arf_button"/>
				<a class="show_repayment_logs" href="#">Show calculations</a>
				<?php } ?>
				<div class="repayment_logs"></div>
				<div class="paystt_logs"></div>
			</form>
			<form id="edit_repayment_form" class="modal_form">
				<span class="modal_close">X</span>
				<h4>Edit Repayment for Account <span class="edit_repayment_form_account_number"></span></h4>
				<div class="ajax_message"></div>
				<input type="hidden" name="disbursement_id" value="" />
				<input type="hidden" name="repayment_id" value="" />
				<table>
					<tr>
						<td class="table_division">
							<table id="repay_edit">
								<tr>
									<th>Receipt No.</th>
									<td><input type="text" name="receipt_number" value="" <?php if(get_option('lock_receipt_number_input_field')) {echo "readonly='readonly'";} ?>/></td>
									<th>Date</th>
									<td><input type="text" name="date" value="" class="datepicker"/></td>
								</tr>
								<tr>
									<th>Book</th>
									<td><?php echo $book_dd_edit; ?></td>
									<th>Item Type</th>
									<td><?php echo $payer_type_edit_dd; ?></td>
								</tr>
								<tr>
									<th>&nbsp;</th>
									<td><input type="hidden" name="transaction_number" value="" /></td>
									<th>&nbsp;</th>
									<td>&nbsp;</td>
								</tr>

								<tr class="pay_edit">
									<th>Full Name</th>
									<td><input type="text" name="other_full_name" id="other_full_name" value="" /></td>
									<th>Id No</th>
									<td><input type="text" name="other_id_no" id="other_id_no" value="" /></td>
								</tr>

								<tr class="pay_edit">
									<th>Address</th>
									<td><input type="text" name="other_address" id="other_address" value="" /></td>
									<th>Contact No</th>
									<td><input type="text" name="other_contact_no" id="other_contact_no" value="" /></td>
								</tr>
								<tr>
									<th>Remarks</th>
									<td colspan="3"><textarea name="remarks"></textarea></td>
								</tr>
								<!-- Skip PS removed as per requirement -->
								<tr>
									<td colspan="4">
										<table class="checkbox_controls">
											<tr>
												<th><input type="checkbox" name="close_loan" disabled="disabled"/>Close Loan</th>
												<td></td>
											</tr>
										</table>
									</td>
								</tr>
							</table>
						</td>
						<td class="table_division">
							<table>
								<tr>
									<th>Costs</th>
									<td><input type="text" name="principal" value="" /></td>
									<th>Rates</th>
									<td><input type="text" name="interest" value="" /></td>
								</tr>
								<tr style="display:none;">
									<th>Legal Fee</th>
									<td><input type="hidden" name="legal_fee" value="0" /></td>
									<th>Contract Var.</th>
									<td><input type="hidden" name="contract_variation_fee" value="0" /></td>
								</tr>
								<tr style="display:none;">
									<th>Cheque/GIRO</th>
									<td><input type="hidden" name="cheque_dishonoured_fee" value="0" /></td>
									<th>Termination Fee.</th>
									<td><input type="hidden" name="termination_fee" value="0" /></td>
								</tr>
								<tr>
									<th>Late Fee</th>
									<td><input type="text" name="late_fee" value="" /></td>
									<th></th>
									<td></td>
								</tr>
								<tr style="display:none;">
									<th>Late Interest</th>
									<td><input type="hidden" name="late_interest" value="0" /></td>
									<th>Administrative Fees</th>
									<td><input type="hidden" name="acceptance_fee" value="0" /></td>
								</tr>
								<tr>
									<td colspan="4" style="padding: 5px 0;"><hr /></td>
								</tr>
								<tr>
									<th colspan="3">Total Amount</th>
									<td><input type="text" name="amount" value="" /></td>
								</tr>
								<tr>
									<td colspan="4" style="padding: 5px 0;"><hr /></td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
				<input type="submit" name="submit" value="Edit" class="green_button"/>
			</form>
			<form id="add_followup_form" class="modal_form">
				<span class="modal_close">X</span>
				<h4>Add Followup for Account <span class="add_followup_form_account_number"></span></h4>
				<div class="ajax_message"></div>
				<input type="hidden" id="disbursement_id" name="disbursement_id" value="" />
				<table>
					<tr>
						<th>Date</th>
						<td><input type="text" name="date" id="followup_date" value="<?php echo $current_date; ?>" class="datepicker"/></td>
						<th>Next Call Date</th>
						<td><input type="text" name="next_call_date" id="followup_next_call_date" class="datepicker"/></td>
					</tr>
					<tr>
						<th>Remarks.</th>
						<td colspan="3"><textarea name="remarks" id="followup_remarks"></textarea></td>
					</tr>
				</table>
				<input type="submit" name="submit" value="submit" class="green_button"/>
			</form>
			<form id="edit_followup_form" class="modal_form">
				<span class="modal_close">X</span>
				<h4>Edit Followup for Account <span class="edit_followup_form_account_number"></span></h4>
				<div class="ajax_message"></div>
				<input type="hidden" id="disbursement_id" name="disbursement_id" value="" />
				<input type="hidden" id="followup_id" name="followup_id" value="" />
				<table>
					<tr>
						<th>Date</th>
						<td><input type="text" name="date" value="" class="datepicker"/></td>
						<th>Next Call Date</th>
						<td><input type="text" name="next_call_date" class="datepicker"/></td>
					</tr>
					<tr>
						<th>Remarks.</th>
						<td colspan="3"><textarea name="remarks"></textarea></td>
					</tr>
				</table>
				<input type="submit" name="submit" value="Edit" class="green_button"/>
			</form>
			<form id="edit_remarks_form" class="modal_form">
				<span class="modal_close">X</span>
				<h4>Edit Remarks for Account <span class="edit_remarks_form_account_number"></span></h4>
				<div class="ajax_message"></div>
				<input type="hidden" id="disbursement_id" name="disbursement_id" value="" />
				<table>
					<tr>
						<th>Remarks.</th>
						<td colspan="3"><textarea name="remarks"></textarea></td>
					</tr>
				</table>
				<input type="submit" name="submit" value="Edit" class="green_button"/>
			</form>
			
			<form id="edit_borrower_remarks_form" class="modal_form">
				<span class="modal_close">X</span>
				<h4>Edit Remarks for Customer <span class="edit_borrower_remarks_form_borrower_name"></span></h4>
				<div class="ajax_message"></div>
				<input type="hidden" id="borrower_id" name="borrower_id" value="" />
				<input type="hidden" id="disbursement_id" name="disbursement_id" value="" />
				<table>
					<tr>
						<th>Remarks.</th>
						<td colspan="3"><textarea name="remarks"></textarea></td>
					</tr>
				</table>
				<input type="submit" name="submit" value="Edit" class="green_button"/>
			</form>
			<form id="view_hidden_loans" class="modal_form" style="min-width: 400px;">
				<span class="modal_close">X</span>
				<h4>View Hidden Loan(s) </h4>
				<div id="get_hidden_loans" style="overflow-y: scroll; height: 400px;"></div>
				
			</form>
			<?php
			/*
			date: 2016-02-16
			author: Ryan
			desc: demand letter form
			--- start of code
			*/
			?>
			<form id="add_demand_letter_loan_amount_only_form" class="modal_form">
				<span class="modal_close">X</span>
				<h4>Demand Letter > Loan Amount Only</h4>
				<div class="ajax_message"></div>
				<div>Account No: <span class="account_info">Account No</span></div><br>
				<input type="hidden" id="application_id" name="application_id" value="" />
				<input type="hidden" id="borrower_address" name="borrower_address" value="address1" />
				<input type="hidden" id="demand_letter_type" name="type" value="loan amount" />
				<div>
					<p style="margin-bottom: 5px;">Date</p>
					<input type="text" name="date" id="demand_letter_date" value="<?php echo $current_date; ?>" class="datepicker"/>
				</div>
				<br>
				<input type="submit" name="submit" value="Submit" class="green_button"/>
			</form>
			<?php
			/*
			--- end of code
			*/
			?>

			<!-- SMS/Email modal forms removed as per requirement -->

			<form id="declare_blacklist_form" class="modal_form">
				<span class="modal_close">X</span>
				<h4>Blacklist <span class="blacklist_borrower_name"></span></h4>
				<div class="ajax_message"></div>
				<input type="hidden" id="blacklist_borrower_id" name="blacklist_borrower_id" value="" />
				<div>
					<p style="margin-bottom: 5px;">Reason<a href="<?php echo site_url('blacklist_reason/add'); ?>" target="_blank" style="float: right;">Add a blacklist reason</a></p>
					<?php echo $blacklist_reason_dd; ?>
					<p style="margin: 5px 0 15px 0;"></p>
				</div>
				<input type="submit" name="submit" value="Blacklist" class="green_button"/>
			</form>

			<form id="add_record_of_location_form" class="modal_form">
				<span class="modal_close">X</span>
				<h4>Add Record of Location for Account <span class="add_record_of_location_form_account_number"></span></h4>
				<div class="ajax_message"></div>
				<input type="hidden" id="disbursement_id" name="disbursement_id" value="" />
				<input type="hidden" id="account_number" name="account_number" value="" />
				<table>
					<tr>
						<th>Location </th>
						<td colspan="3">
							<select name="record_of_location" id="record_of_location" >
								<option>Select</option>
								<option value="Office" <?php // if(ucwords($_POST[$v.'_record_of_location']) == 'Office') echo 'selected="selected"'?> >In office</option>
								<option value="Warehouse" <?php // if(ucwords($_POST[$v.'_record_of_location']) == 'Warehouse') echo 'selected="selected"'?> >Warehouse</option>
								<option value="Disposed" <?php // if(ucwords($_POST[$v.'_record_of_location']) == 'Disposed') echo 'selected="selected"'?> >Disposed (after 5 years)</option>
							</select>
						</td>
					</tr>
				</table>
				<input type="submit" name="submit" value="submit" class="green_button"/>
			</form>

		</div>
	</body>
	<script>
		$(document).ready(function(){
			var rows = $('#repay tr');
	        var black = rows.filter('.pay').hide();

			$("#payer_type_id").change(function() {
				var rows = $('#repay tr');
		        
				if($(this).val() == 3)
				{
					
					var black = rows.filter('.pay').show();
				}
				else
				{
					
					var black = rows.filter('.pay').hide();
				}

		    });


			var rows = $('#repay_edit tr');
	        var black = rows.filter('.pay_edit').hide();

		    $("#payer_type_edit_id").change(function() {
				var rows = $('#repay_edit tr');
		        
				if($(this).val() == 3)
				{
					
					var black = rows.filter('.pay_edit').show();
				}
				else
				{
					
					var black = rows.filter('.pay_edit').hide();
				}

		    });

			//Popup modal for edit contact details
			$(".edit_cd").live("click", function(){
				$disbursement_id = $(this).attr("data-disbursement_id");
				$("#edit_cd_form #disbursement_id").val($disbursement_id);
				$("#edit_cd_form .edit_cd_form_account_number").html($(this).attr("data-account_number"));

				$url = "<?php echo $site_url; ?>/loan_cd/edit_cd/"+$disbursement_id;

				$.post($url, function(data){
					$("#edit_cd_form input[name='email']").val(data.email);
					$("#edit_cd_form input[name='work_phone']").val(data.work_phone);
					$("#edit_cd_form input[name='home_phone']").val(data.home_phone);
					$("#edit_cd_form input[name='hand_phone']").val(data.hand_phone);
					$("#edit_cd_form input[name='sms_phone']").val(data.sms_phone);
					$("#edit_cd_form textarea[name='address1']").val(data.address1);
					$("#edit_cd_form textarea[name='address1b']").val(data.address1b);
					$("#edit_cd_form textarea[name='address2']").val(data.address2);
					$("#edit_cd_form input[name='company']").val(data.company);
					
					$("#edit_cd_form, #modal_forms").show();
					$(".inline_loader").remove();
				}, "json");
				return false;
			});
			$("#edit_cd_form").submit(function(){

				$("#edit_cd_form input[type='submit']").after("<span class='inline_loader'>Loading...</span>");
				
				var $disbursement_id = $(this).find("input[name='disbursement_id']").val();
				var $data = $(this).serialize()+"&submit=Submit";
				$.post("<?php echo $site_url; ?>/loan_cd/edit_cd/", $data, function(data){
					refresh_disbursement($disbursement_id);
					$(".inline_loader").remove();
					$(".ajax_message").html("");
					$(".ajax_message").html(data);
				})
				return false;
			});
			$(".show_repayment_logs").click(function(){
				$(".repayment_logs, .paystt_logs").slideToggle();
				return false;
			})

			//Popup modal for add followup
			$(".add_record_of_location").live("click", function(){
				$("#add_record_of_location_form #disbursement_id").val($(this).attr("data-disbursement_id"));
				$("#add_record_of_location_form .add_record_of_location_form_account_number").html($(this).attr("data-account_number"));
				$("#account_number").val($(this).attr("data-account_number"));
				$("#record_of_location").val($(this).attr("data-application_loc"));
				
				$("#add_record_of_location_form, #modal_forms").show();
				return false;
			});
			$("#add_record_of_location_form").submit(function(){
				$("#add_record_of_location_form input[type='submit']").after("<span class='inline_loader'>Loading...</span>");
				
				var $disbursement_id = $(this).find("input[name='disbursement_id']").val();
				var $data = $(this).serialize()+"&submit=Submit";
				$.post("<?php echo $site_url; ?>/payment_due/save_record_of_location/", $data, function(data){
					$(".inline_loader").remove();
					$(".ajax_message").html("");
					$(".ajax_message").html(data);
					//refresh_side_listing($disbursement_id, "");
					refresh_disbursement($disbursement_id);
				})
				return false;
			});


			$("#repayment_close_loan").click(function(){
				if ($(this).is(':checked')) {
					$(".close_message").show();
				}
				else {
					$(".close_message").hide();
				}
			})

			//Remarks tooltip
			$(".show_remarks").live("mouseenter", function(){
				var text = $(this).attr("data-title");
				$(this).append("<span class='remarks_tooltip' style='position: absolute; background: #fff; padding: 5px; border: 1px solid #ccc; top: 100%; left: 0; z-index: 1;'>"+text+"</span>");
			});
			$(".show_remarks").live("mouseleave", function(){
				$(".remarks_tooltip").remove();
			});
			
			$("#excel_report").click(function(){
				var $op_date = $("#opening_date").val();
				var $cl_date = $("#closing_date").val();
				var $overdue_clicked = $(this).attr('data-overdue_clicked');
				//alert("<?php echo $site_url; ?>/payment_due/cache_payment_due/"+$op_date+"/"+$cl_date+"?mode=excel");
				window.location.href = "<?php echo $site_url; ?>/payment_due/excel/"+$op_date+"/"+$cl_date+"/"+$overdue_clicked+" ";

				return false;
			})
			$(".datepicker").datepicker({
				dateFormat: "<?php echo $jquery_format; ?>" , 
			});
			// $("#table").on("click", ".listing .show_more", function(){
			// 	$(".show_more").parents("table").find("tr").removeClass("active");
			// 	$(this).parents("tr").addClass("active");
			// 	var $disbursement_id = $(this).attr("data-disbursement_id");

			// 	download_more_info($disbursement_id);
				
			// });
			$("#table").on("click", ".dues", function(){
				$(".dues").removeClass("active");
				$(this).addClass("active");
				var $disbursement_id = $(this).attr("data-disbursement_id");

				download_more_info($disbursement_id);
			});
			$(".show_more").first().trigger("click");

			function download_more_info($disbursement_id)
			{
				$url = "<?php echo $site_url; ?>/payment_due/get_result_more_details/"+$disbursement_id;
				$.get($url, function(data){
					var $more_data = data;

					$("#extra_information").html($more_data).css("top", $(document).scrollTop()+46);
					$("#extra_information img").unveil();
				});
			}
			
			//Agent filtration
			$("#agent_id").change(function(){
				if(!$(this).val())
				{
					$(".dues, .dues_total").show();
				}
				else
				{
					var $catcher = ".agent_"+$(this).val();
					//console.log($catcher);
					$(".dues, .dues_total").hide();
					$(".dues"+$catcher).show();

				}
				//calendar stuff
				$(".calendar_due_count").each(function(){
					var $c = $(this).parent().find("tr:visible").length;
					//console.log($c)
					$(this).html($c);
				})
			});
			
			//Date change ajax request - use query params so date format (e.g. 18/02/2026) is not broken by path segments
			$("#date_filter form").submit(function(){
				$(".results").parent().append("<img class=\"loader loading_results\" src='<?php echo EXTERNAL; ?>/themes/blue1/328.gif' />");
				$(".results").remove();
				$("#extra_information").html("<img class=\"loader loading_results\" src='<?php echo EXTERNAL; ?>/themes/blue1/328.gif' />");
				var $url = "<?php echo $site_url; ?>/payment_due/ajax_request?opening_date="+encodeURIComponent($("#opening_date").val())+"&closing_date="+encodeURIComponent($("#closing_date").val());
				$.get($url, function(data){
					$(".loading_results").replaceWith($(data).find(".results").outerHTML());
					$(".show_more").first().trigger("click");
					//anchor_calendar_cell_height();
				});
				return false;
			});
			$("#load_overdues").live("click", function(){
				$(this).addClass("loading").after("<img class=\"loader loading_results\" src='<?php echo EXTERNAL; ?>/themes/blue1/328.gif' />");
				$(document).scrollTop($(document).scrollTop()+300);
				var $url = "<?php echo $site_url; ?>/payment_due/ajax_request?opening_date="+encodeURIComponent($("#opening_date").val())+"&closing_date="+encodeURIComponent($("#closing_date").val())+"&type=Overdue";
				$.get($url, function(data){
					var $overdues = "";
					$(".loader").remove();
					$(data).find(".result_block.overdue").each(function(){
						$overdues += $(this).outerHTML();
					})
					$("#load_overdues").replaceWith($overdues);
				});
				$("#excel_report").attr('data-overdue_clicked', 1);
				return false;
			});
			
			// (2016-02-16)Ryan: Popup modal for demand letter -> loan amount only
			$(".demand_letter").live("click", function(){
				var appId = $(this).attr("data-application_id");
				if(!appId || String(appId).replace(/^\s+|\s+$/g, '') === ''){
					alert("Loan application could not be determined for this row. Please click the row again to refresh, then try Demand Letter.");
					return false;
				}
				$("#add_demand_letter_loan_amount_only_form #application_id").val(appId);
				$("#add_demand_letter_loan_amount_only_form .account_info").html($(this).attr("data-account_info"));
				$("#add_demand_letter_loan_amount_only_form input[type=submit]").attr('disabled', false);
				$("#add_demand_letter_loan_amount_only_form, #modal_forms").show();
				return false;
			});

			$(".discharge_letter_cmr").live("click", function(){
				var id = $(".discharge_letter_cmr").attr("data-disbursement_id")
				$.ajax({
					url: "<?php echo $site_url; ?>/payment_due/get_due_for_discharge_letter/"+id, 
					type: "GET",
					dataType : 'text',
					success: function(data){
						console.log(data)
						if(data == 'Closed') {
							window.location.href = "<?php echo $site_url; ?>/disbursement/print_discharge_letter_cmr/"+id;
						}
					}, 
					error: function(a,b,c){
						
					}
				});
			});

			//Popup modal for send sms
			$(".send_sms").live("click", function(){
				//$url = 'payment_due/sms';
				var $disbursement_id = $(this).attr("data-disbursement_id");
				var $os_principal = $(this).attr("data-os_principal");
				var $borrower_name = $(this).attr("data-borrower_name");
				
				console.log("disbursement id", $disbursement_id);

				var url = "<?php echo $site_url; ?>/payment_due/getSmsTemplates";
				$.post(url, function(data){
					console.log(data);
					$("#sms_templates").empty();
					$("#sms_templates").append( "<option value='Select'>Select</option>" );
					$("#sms_templates").append( data );

				});
				$("#send_sms_form #sms_borrower_id").val($(this).attr("data-borrower_id"));
				$("#send_sms_form .sms_borrower_name").html($(this).attr("data-borrower_name"));
				// $("#send_sms_form #sms_number").val($(this).attr("data-sms_phone"));
				$("#send_sms_form #sms_number").val($(this).attr("data-hand_phone"));

				$("#send_sms_form #disbursement_id").val($disbursement_id);
				$("#send_sms_form #os_principal").val($os_principal);
				$("#send_sms_form #borrower_name").val($borrower_name);

				$("#send_sms_form, #modal_forms").show();
				return false;
			});

			$("#sms_template").change(function() {
		         //alert( $('option:selected', this).text() );
     			var $disbursement_id = $(".modal_form:visible [name=disbursement_id]").val();
     			console.log("disbursement id",$disbursement_id);

		        var selectedText = $('option:selected', this).text();
		        var url = "<?php echo $site_url; ?>/payment_due/getSmsText/"+selectedText;
				$.post(url, function(data){
					console.log(data);
			        $("textarea#sms_message").val(data);
					$("textarea#sms_message2").val(data);
				});

		    });

		    $("#sms_templates").change(function() {
		         //alert( $('option:selected', this).text() );

		        var selectedText = $('option:selected', this).text();
		        var url = "<?php echo $site_url; ?>/payment_due/getSmsText/"+selectedText;
				$.post(url, function(data){
					console.log(data);
			        $("textarea#sms_message").val(data);
				});

		    });

			//Popup modal for send bulk sms
			$("a.send_bulk_sms").live("click", function(){
				var borrowers_html = '';
				var borrower_ids_html = '';
				var data = $(this).data('borrowers');
				console.log("data",data);

				//$url = 'payment_due/sms';
				var url = "<?php echo $site_url; ?>/payment_due/getSmsTemplates";
				$.post(url, function(data){
					console.log(data);
					$("#sms_template").empty();
					$("#sms_template").append( "<option value='Select'>Select</option>" );
					$("#sms_template").append( data );

				});

				for(var i in data){
					borrowers_html += '<input type="hidden" value="'+ data[i]['sms_number'] +'" name="borrowers['+ i +'][sms_number]">';
					borrowers_html += '<input type="hidden" value="'+ data[i]['sms_borrower_name'] +'" name="borrowers['+ i +'][sms_borrower_name]"> ';
					borrowers_html += '<input type="hidden" value="'+ data[i]['disbursement_id'] +'" name="borrowers['+ i +'][disbursement_id]"> ';
					borrower_ids_html += '<option selected="selected" value="'+ i +', '+data[i]['disbursement_id']+'">'+ data[i]['sms_borrower_name'] +', '+ data[i]['sms_number'] +'</option>';
				}
				
				$("#send_bulk_sms_form div.borrowers").html( borrowers_html );
				$("#send_bulk_sms_form select.borrower_ids").html( borrower_ids_html );
				$("#send_bulk_sms_form h4").html( $(this).data('title') );
				$("#send_bulk_sms_form .filter").val( $(this).data('filter') );
				
				$("#send_bulk_sms_form, #modal_forms").show();
				return false;
			});

			$("#add_demand_letter_loan_amount_only_form").submit(function(){
				$("#add_demand_letter_loan_amount_only_form input[type='submit']").after("<span class='inline_loader'>Loading...</span>").attr('disabled', true);
				
				var $data = $(this).serialize()+"&submit=Submit";
				$.post("<?php echo $site_url; ?>/payment_due/demand_letter_loan_amount_only/", $data, function(data){
					$(".inline_loader").remove();
					$(".ajax_message").html("");
					$("#add_demand_letter_loan_amount_only_form .ajax_message").html(data.message);

					var $disbursement_id = $(".dues.active").attr("data-disbursement_id");
					refresh_disbursement($disbursement_id);
					
					if(!data.success) $("#add_demand_letter_loan_amount_only_form input[type='submit']").attr('disabled', false);
				}, 'json');
				return false;
			});

			$("#send_sms_form").submit(function(){
				$("#send_sms_form input[type='submit']").after("<span class='inline_loader'>Loading...</span>");
				
				var $data = $(this).serialize()+"&submit=Submit";
				$.post("<?php echo $site_url; ?>/payment_due/send_sms/", $data, function(data){
					$(".inline_loader").remove();
					$(".ajax_message").html("");
					$(".ajax_message").html(data);
				})
				return false;
			});
			$(".calculator").live("click", function(){
				$( "#load_cal_schedule" ).html('');

				/* setup the account_numbers dropdown */
				fill_arf_accounts();

				$("#calculator_form #disbursement_id").val($(this).attr("data-disbursement_id"));
				
				$("#calculator_form .calculator_form_account_number").html($(this).attr("data-account_number"));
				$("#calculator_form #add_repayment_os_principal").html($(this).attr("data-os_principal"));
				
				$.post("<?php echo $site_url; ?>/payment_due/get_next_receipt_number", function(data){
					$("#calculator_form #repayment_receipt_number").val(data);
					
					$dfrno = $("#calculator_form #repayment_receipt_number").val();
				});
				$( "#load_cal_schedule" ).load("<?php echo $site_url; ?>/payment_due/calculator_schedule/"+$(this).attr("data-disbursement_id"));

				$("#calculator_form, #modal_forms").show();
				calculate_repayment_for_calc();
				
				return false;
			});
			
			$("#calculator_form #payment_type_id").change(function(){

				var $erase_bank_receipt_numbers = <?php echo $erase_bank_receipt_numbers; ?>;
				if(!$erase_bank_receipt_numbers) return false;

				var $selected = $(this).find("option:selected").html();
				if($selected == "Cheque" || $selected == "Transfer")
				{
					$("#calculator_form #repayment_receipt_number").val("");
				}
				else
				{
					$("#calculator_form #repayment_receipt_number").val($dfrno);
				}
			});

			/*$("#calculator_form input[name='principal'],#calculator_form input[name='interest']").live("change", function(){
				//$(".mm_p").live("change", function(){
				$( "#load_cal_schedule" ).html('Loading...');
				mm_prin = $("#calculator_form #repayment_principal").val();
				mm_inter = $("#calculator_form #repayment_interest").val();
				$( "#load_cal_schedule" ).load("<?php echo $site_url; ?>/payment_due/calculator_schedule/"+$(".calculator").attr("data-disbursement_id")+"/"+mm_prin+"/"+mm_inter);
			});*/
			
			$("#calculator_form input[name='calculator_principal[]'],#calculator_form input[name='calculator_interest[]'],#calculator_form input[name='calculator_contract_variation_fee[]'],#calculator_form input[name='calculator_late_fee[]'],#calculator_form input[name='calculator_amount[]']").live("change", function(){
				calculator_tot();
			});
			function calculator_tot(){
				$principal_total = 0;
				$interest_total = 0;
				$emi_total = 0;
				$calculator_contract_variation_fee_total = 0;
				$calculator_late_fee_total =0;
				$calculator_amount_total =0;
				$calculator_amount_hor_total =0;
				var $principals = []; 
				var $interests = [];
				var $contract_variation_fee = [];
				var $calc_late_fee = [];
				var $amount = [];

				$("input[name='calculator_principal[]']").each(function(){
					$principal_total = $principal_total + parseFloat($(this).val() || 0);
					$principals.push($(this).val() || 0);
				});
				$("input[name='calculator_interest[]']").each(function(){
					$interest_total = $interest_total + parseFloat($(this).val() || 0);
					$interests.push($(this).val() || 0);
				});
				$("input[name='calculator_contract_variation_fee[]']").each(function(){
					$calculator_contract_variation_fee_total = $calculator_contract_variation_fee_total + parseFloat($(this).val() || 0);
					$contract_variation_fee.push($(this).val() || 0);
				});
				$("input[name='calculator_late_fee[]']").each(function(){
					$calculator_late_fee_total = $calculator_late_fee_total + parseFloat($(this).val() || 0);
					$calc_late_fee.push($(this).val() || 0);
				});
				
				$('#calc_tot_principal').html(Math.round($principal_total*100)/100);
				$('#calc_tot_interest').html(Math.round($interest_total*100)/100);
				$('#calc_tot_cvf').html(Math.round($calculator_contract_variation_fee_total*100)/100);
				$('#calc_tot_late_fee').html(Math.round($calculator_late_fee_total*100)/100);
				
				//console.log(principals);
				for (var i = 0; i<$principals.length; i++) {
					//console.log(principals[i]); 
					$calculator_amount_hor_total=0;
					$calculator_amount_hor_total = Math.round($principals[i]*100)/100+Math.round($interests[i]*100)/100+Math.round($contract_variation_fee[i]*100)/100+Math.round($calc_late_fee[i]*100)/100;
					$calculator_amount_hor_total = Math.round($calculator_amount_hor_total*100)/100;
					//console.log('calculator_amount_hor_total='+calculator_amount_hor_total);
					//$("input[name='calculator_amount[0]").val(calculator_amount_hor_total);
					$("input[name='calculator_amount[]").eq(i).val($calculator_amount_hor_total);


				}
				$("input[name='calculator_amount[]']").each(function(){
					$calculator_amount_total = $calculator_amount_total + parseFloat($(this).val() || 0);
					//amount.push($(this).val() || 0);
				});
				$('#calc_tot_amount').html(Math.round($calculator_amount_total*100)/100);


			}
			$("#send_bulk_sms_form").submit(function(){
				var form = $(this);
				if($("#send_bulk_sms_form [name='sms_message']").val().length <= 0){
					alert( 'Please fill in your message.' );
					return false;
				}
				$("#send_bulk_sms_form input[type='submit']").after("<span class='inline_loader'>Loading...</span>");
				
				var $data = $(this).serialize()+"&submit=Submit";
				$.post("<?php echo $site_url; ?>/payment_due/send_bulk_sms/", $data, function(data){
					$(".inline_loader", form).remove();
					$(".ajax_message", form).html(data);
				})
				return false;
			});

			//(2016-01-13) Ryan: copied from ms-loanapp
			//Popup modal for sending bulk email
			$(".send_bulk_email").live("click", function(){
				$("#send_bulk_email_form #bulk_email_address").val($(this).attr("data-email"));
				$("#send_bulk_email_form, #modal_forms").show();
				return false;
			});

			$("#send_bulk_email_form").submit(function(){
				$("#send_bulk_email_form input[type='submit']").after("<span class='inline_loader'>Loading...</span>");
				
				var $data = $(this).serialize()+"&submit=Submit";
				// console.log($data); return false;
				$.post("<?php echo $site_url; ?>/payment_due/send_bulk_email/", $data, function(data){
					$(".inline_loader").remove();
					$(".ajax_message").html("");
					$(".ajax_message").html(data);
				})
				return false;
			});
			
			//Popup modal for declaring a borrower blacklisted
			$(".declare_blacklist").live("click", function(){
				$("#declare_blacklist_form #blacklist_borrower_id").val($(this).attr("data-borrower_id"));
				$("#declare_blacklist_form .blacklist_borrower_name").html($(this).attr("data-borrower_name"));
				$("#declare_blacklist_form, #modal_forms").show();
				return false;
			});

			$("#declare_blacklist_form").submit(function(){
				$("#declare_blacklist_form input[type='submit']").after("<span class='inline_loader'>Loading...</span>");
				
				var $data = $(this).serialize()+"&submit=Submit";
				$.post("<?php echo $site_url; ?>/payment_due/declare_blacklist/", $data, function(data){
					$(".inline_loader").remove();
					$(".ajax_message").html("");
					$(".ajax_message").html(data);

					var $disbursement_id = $(".dues.active").attr("data-disbursement_id");
					refresh_disbursement($disbursement_id);
					//$(".modal_close").trigger("click");
				})
				return false;
			});

			//Popup modal for add repayment
			$(".add_repayment").live("click", function(){
				/* setup the account_numbers dropdown */
				fill_arf_accounts();

				$("#add_repayment_form #disbursement_id").val($(this).attr("data-disbursement_id"));
				
				$("#add_repayment_form .add_repayment_form_account_number").html($(this).attr("data-account_number"));
				$("#add_repayment_form #add_repayment_os_principal").html($(this).attr("data-os_principal"));
				
				/* Set repayment date to today so Cost Price/Rates/Late Fee show today's due amount (e.g. 80.73), not a past date's due */
				$("#add_repayment_form #repayment_date").val("<?php echo $today_date; ?>");
				
				$.post("<?php echo $site_url; ?>/payment_due/get_next_receipt_number", function(data){
					$("#add_repayment_form #repayment_receipt_number").val(data);
					
					$dfrno = $("#add_repayment_form #repayment_receipt_number").val();
				});
				
				$("#add_repayment_form, #modal_forms").show();
				calculate_repayment();
				$('#payer_type_id').trigger('change');
				return false;
			});
			
			$("#add_repayment_form #payment_type_id").change(function(){

				var $erase_bank_receipt_numbers = <?php echo $erase_bank_receipt_numbers; ?>;
				if(!$erase_bank_receipt_numbers) return false;

				var $selected = $(this).find("option:selected").html();
				if($selected == "Cheque" || $selected == "Transfer")
				{
					$("#add_repayment_form #repayment_receipt_number").val("");
				}
				else
				{
					$("#add_repayment_form #repayment_receipt_number").val($dfrno);
				}
			});
			
			$("#repayment_date").change(function(){
				calculate_repayment();
				calculate_paystt();
			});
			$("#repayment_date1").change(function(){
				calculate_repayment_for_calc();
				calculate_repayment_total_calc();
				//calculate_paystt();
			});

			$(".edit_repayment").live("click", function(){
				$("#edit_repayment_form input[name='disbursement_id']").val($(this).attr("data-disbursement_id"));
				$("#edit_repayment_form input[name='repayment_id']").val($(this).attr("data-id"));
				$("#edit_repayment_form .edit_repayment_form_account_number").html($(this).attr("data-account_number"));
				
				$("#edit_repayment_form input[type='submit']").after("<span class='inline_loader'>Loading...</span>");
				
				$.post("<?php echo $site_url; ?>/payment_due/get_repayment_details/"+$(this).attr("data-id"), function(data){
					console.log("data",data[0]);
					$("#edit_repayment_form input[name='date']").val(data[0].date);
					$("#edit_repayment_form input[name='receipt_number']").val(data[0].receipt_number);
					$("#edit_repayment_form select[name='book_id']").val(data[0].book_id);
					$("#edit_repayment_form select[name='payment_type_id']").val(data[0].payment_type_id);
					$("#edit_repayment_form input[name='transaction_number']").val(data[0].transaction_number);
					$("#edit_repayment_form select[name='payer_type_edit_id']").val(data[0].payer_type_id);
					$("#edit_repayment_form textarea[name='remarks']").val(data[0].remarks);
					$("#edit_repayment_form input[name='principal']").val(data[0].principal);
					$("#edit_repayment_form input[name='interest']").val(data[0].interest);
					$("#edit_repayment_form input[name='late_fee']").val(data[0].late_fee);
					$("#edit_repayment_form input[name='late_interest']").val(data[0].late_interest);
					$("#edit_repayment_form input[name='legal_fee']").val(data[0].legal_fee);
					$("#edit_repayment_form input[name='acceptance_fee']").val(data[0].acceptance_fee);
					$("#edit_repayment_form input[name='contract_variation_fee']").val(data[0].contract_variation_fee);
					$("#edit_repayment_form input[name='cheque_dishonoured_fee']").val(data[0].cheque_dishonoured_fee);
					$("#edit_repayment_form input[name='termination_fee']").val(data[0].termination_fee);
					$("#edit_repayment_form input[name='renewal_fee']").val(data[0].renewal_fee);
					$("#edit_repayment_form input[name='permit_fee']").val(data[0].permit_fee);
					$("#edit_repayment_form input[name='amount']").val(data[0].amount);

					$("#edit_repayment_form input[name='other_full_name']").val(data[0].other_full_name);
					$("#edit_repayment_form input[name='other_id_no']").val(data[0].other_id_no);
					$("#edit_repayment_form input[name='other_address']").val(data[0].other_address);
					$("#edit_repayment_form input[name='other_contact_no']").val(data[0].other_contact_no);

					 $('#payer_type_edit_id').trigger('change');
					
					//(2016-03-03)Ryan: disable the fields except book_id, remarks and payment_type_id
					var enable_mlcb_integration = '<?php echo get_option("enable_mlcb_integration"); ?>';
					if(enable_mlcb_integration == 1) {
						$("#edit_repayment_form input:not([type='submit'])").attr("readonly", true);
						$("#edit_repayment_form select#payer_type_id").attr("disabled", true).css({'background' : '#ddd'});
						
						//remove datepicker in date field
						$("#edit_repayment_form input[name=date]").datepicker("destroy");
						
						//if not exist, create these fields
						if(!$("#edit_repayment_form input#payer_type_id_hidden").length) $( "<input type='hidden' name='payer_type_id' id='payer_type_id_hidden' />" ).insertBefore( "#edit_repayment_form > table" );
						
						//copy the value from disabled select to hidden input
						$("#edit_repayment_form input#payer_type_id_hidden").val( $("#edit_repayment_form select#payer_type_id").val() );
					}
					
					$(".inline_loader").remove();
				}, "json");
				
				$("#edit_repayment_form, #modal_forms").show();
				return false;
			});
			
			$("#edit_repayment_form").submit(function(){
				$("#edit_repayment_form input[type='submit']").after("<span class='inline_loader'>Loading...</span>");
				
				var $disbursement_id = $(this).find("input[name='disbursement_id']").val();
				var $data = $(this).serialize()+"&submit=Submit";
				$.post("<?php echo $site_url; ?>/payment_due/edit_repayment/", $data, function(data){
					$(".inline_loader").remove();
					$(".ajax_message").html("");
					$(".ajax_message").html(data);
					refresh_side_listing($disbursement_id, "repayment");
					refresh_disbursement($disbursement_id);
				})
				return false;
			});
			
			function refresh_disbursement($disbursement_id)
			{
				var $class = ".disbursement_"+$disbursement_id;
				var result_row_class = ".results > .result_block " + $class;
				
				//account search
				var $account_number = $(result_row_class).attr("data-account_number");
				var $url = "<?php echo $site_url; ?>/payment_due/global_search_ajax/";
				var $closing_date = $("#closing_date").val();
				
				$(result_row_class+" .account_number").append("<br />Refreshing...");
				
				window.result_row_refresh_stat = 'refreshing';
				$.get($url, {keyword: $account_number, closing_date: $closing_date, search_field: "account"}, function(data){
					if(data.length > 0)
					{
						var $new_entry = $(data).find($class).outerHTML();
						
						$(result_row_class).replaceWith($new_entry);
						$(result_row_class).trigger("click");
						
						window.result_row_refresh_stat = 'finished';
					}
				});
				return false;
			}
			
			$(".repayment_skip_ps").live("change", function(){
				$(this).parents(".modal_form").find(".skip_ps_row").toggle();
				
				//Ajax request to drilldown skip_payment_schedule dropdown
				$url = "<?php echo $site_url; ?>/payment_due/payment_schedules_ajax/"+encodeURIComponent($("#add_repayment_form #disbursement_id").val());
				$.post($url, function(data){
					$("#skip_payment_schedule_id").html(data);
				});
				
				//Ajax request to get new_ps_date if the user wants to skip a PS
				$url = "<?php echo $site_url; ?>/payment_due/new_ps_date_ajax/"+encodeURIComponent($("#add_repayment_form #disbursement_id").val());
				$("#repayment_new_ps_date").val("Loading...");
				$.post($url, function(data){
					$("#repayment_new_ps_date").val(data);
				});
			});

			//popup modal to edit loan remarks
			$(".edit_remarks").live("click", function(){
				$("#edit_remarks_form #disbursement_id").val($(this).attr("data-disbursement_id"));
				$("#edit_remarks_form .edit_remarks_form_account_number").html($(this).attr("data-account_number"));
				
				$("#edit_remarks_form input[type='submit']").after("<span class='inline_loader'>Loading...</span>");
				
				$.post("<?php echo $site_url; ?>/payment_due/get_loan_remarks/"+$(this).attr("data-disbursement_id"), function(data){
					$("#edit_remarks_form textarea[name='remarks']").val(data[0].remarks);
					
					$(".inline_loader").remove();
				}, "json");
				
				$("#edit_remarks_form, #modal_forms").show();
				return false;
			})
			$("#edit_remarks_form").submit(function(){
				$("#edit_remarks_form input[type='submit']").after("<span class='inline_loader'>Loading...</span>");
				
				var $disbursement_id = $(this).find("input[name='disbursement_id']").val();
				var $data = $(this).serialize()+"&submit=Submit";
				$.post("<?php echo $site_url; ?>/payment_due/edit_loan_remarks/", $data, function(data){
					$(".inline_loader").remove();
					$(".ajax_message").html("");
					$(".ajax_message").html(data);
					refresh_disbursement($disbursement_id);
				})
				return false;
			})

			//popup modal to edit borrower remarks
			$(".edit_borrower_remarks").live("click", function(){
				$("#edit_borrower_remarks_form #borrower_id").val($(this).attr("data-borrower_id"));
				$("#edit_borrower_remarks_form #disbursement_id").val($(this).attr("data-disbursement_id"));
				$("#edit_borrower_remarks_form .edit_borrower_remarks_form_borrower_name").html($(this).attr("data-borrower_name"));
				
				$("#edit_remarks_form input[type='submit']").after("<span class='inline_loader'>Loading...</span>");
				
				$.post("<?php echo $site_url; ?>/payment_due/get_borrower_remarks/"+$(this).attr("data-borrower_id"), function(data){
					$("#edit_borrower_remarks_form textarea[name='remarks']").val(data[0].borrower_remarks);
					
					$(".inline_loader").remove();
				}, "json");
				
				$("#edit_borrower_remarks_form, #modal_forms").show();
				return false;
			})
			$("#edit_borrower_remarks_form").submit(function(){
				$("#edit_borrower_remarks_form input[type='submit']").after("<span class='inline_loader'>Loading...</span>");
				
				var $borrower_id = $(this).find("input[name='borrower_id']").val();
				var $disbursement_id = $(this).find("input[name='disbursement_id']").val();
				var $data = $(this).serialize()+"&submit=Submit";
				$.post("<?php echo $site_url; ?>/payment_due/edit_borrower_remarks/", $data, function(data){
					$(".inline_loader").remove();
					$(".ajax_message").html("");
					$(".ajax_message").html(data);
					refresh_disbursement($disbursement_id);
				})
				return false;
			})
			
			//Popup modal for add followup
			$(".add_followup").live("click", function(){
				$("#add_followup_form #disbursement_id").val($(this).attr("data-disbursement_id"));
				$("#add_followup_form .add_followup_form_account_number").html($(this).attr("data-account_number"));
				
				$("#add_followup_form, #modal_forms").show();
				return false;
			});
			$(".edit_followup").live("click", function(){
				$("#edit_followup_form #disbursement_id").val($(this).attr("data-disbursement_id"));
				$("#edit_followup_form #followup_id").val($(this).attr("data-id"));
				$("#edit_followup_form .edit_followup_form_account_number").html($(this).attr("data-account_number"));
				
				$("#edit_followup_form input[type='submit']").after("<span class='inline_loader'>Loading...</span>");
				
				$.post("<?php echo $site_url; ?>/payment_due/get_followup_details/"+$(this).attr("data-id"), function(data){
					$("#edit_followup_form input[name='date']").val(data[0].date);
					$("#edit_followup_form input[name='next_call_date']").val(data[0].next_call_date);
					$("#edit_followup_form textarea[name='remarks']").val(data[0].remarks);
					
					$(".inline_loader").remove();
				}, "json");
				
				$("#edit_followup_form, #modal_forms").show();
				return false;
			});
			$("#edit_followup_form").submit(function(){
				$("#edit_followup_form input[type='submit']").after("<span class='inline_loader'>Loading...</span>");
				
				var $disbursement_id = $(this).find("input[name='disbursement_id']").val();
				var $data = $(this).serialize()+"&submit=Submit";
				$.post("<?php echo $site_url; ?>/payment_due/edit_followup/", $data, function(data){
					$(".inline_loader").remove();
					$(".ajax_message").html("");
					$(".ajax_message").html(data);
					refresh_side_listing($disbursement_id, "followup");
					refresh_disbursement($disbursement_id);
				})
				return false;
			})
			
			$(".modal_close").click(function(){
				/* script to hide the modal */
				$("#modal_forms").hide();
				$(".modal_form").hide();
				
				cleanup_modal_forms();
				
				return false;
			})

			$(document).keyup(function(e) { 
			    if (e.keyCode == 27) { 
			        $(".modal_close").trigger("click");
			    } 
			});
			
			$("#add_repayment_form").submit(function(){
				
				var $this_form = $(this);
				if($this_form.data('submitting') == 1) return false; //(2016-07-13)Rynn: bail out if currently submitting the form
				
				$this_form.data('submitting', 1); 
				$this_form.find('.green_button[name="submit"]').addClass('disabled');
				
				var cmv = check_max_values();
				if(cmv)
				{
					$(".ajax_message").html("<p class='red'>"+cmv+"</p>");
					return false;
				}
				$("#add_repayment_form input[type='submit']").after("<span class='inline_loader'>Loading...</span>");
				
				var $disbursement_id = $(this).find("[name='disbursement_id']").val();
				var $data = $(this).serialize()+"&submit=Submit";
				$.post("<?php echo $site_url; ?>/payment_due/create_repayment/", $data, function(data){
					$(".inline_loader").remove();
					$(".ajax_message").html("");
					$(".ajax_message").html(data);
					//$(".modal_close").trigger("click");
					
					refresh_side_listing($disbursement_id, "repayment");
					refresh_disbursement($disbursement_id);
					
					$this_form.data('submitting', 0);
					$this_form.find('.green_button[name="submit"]').removeClass('disabled');
					
					/* if successfully created then reset the form */
					if(data.includes('Repayment Created Successfully')){
					
						/* (2016-12-08)Ryan: wait for the result row to finish refreshing by this function refresh_disbursement().
						Then we can safely reset the ARF Form and do calculate_repayment().
						note: window.result_row_refresh_stat should be set to true when ajax response is received.
						*/
						var intrv = setInterval(function(){
							if(window.window.result_row_refresh_stat == 'finished'){
								window.result_row_refresh_stat = 'idle';
								clearInterval( intrv ); //stop this loop
								
								/* (2016-12-08)Ryan: reset the ARF Form and do calculate_repayment() */
								setup_arf( $disbursement_id );
							}
						},100);
						
						return false;
						/* cleanup the form fields */
						// $('form#add_repayment_form')[0].reset();
						
						/* set the repayment_date back to its previous date */
						// $('#repayment_date').val( prev_date_value );
						
						/* (2016-12-01)Ryan: Auto receipt numbering */
						// $.post("<?php echo $site_url; ?>/payment_due/get_next_receipt_number", function(data){
							// $("#add_repayment_form #repayment_receipt_number").val(data);
						// });
					}
				})
				
				return false;
			})
			$("input[name='principal'], input[name='interest'], input[name='legal_fee'], input[name='acceptance_fee'], input[name='contract_variation_fee'], input[name='cheque_dishonoured_fee'], input[name='termination_fee'], input[name='renewal_fee'], input[name='late_interest'], input[name='late_fee'], input[name='reschedule_administration_charge']").change(function(){
				calculate_repayment_total();
			});
			$("input[name='principal_calc'], input[name='interest_calc'], input[name='legal_fee_calc'], input[name='acceptance_fee_calc'], input[name='contract_variation_fee_calc'], input[name='cheque_dishonoured_fee_calc'], input[name='termination_fee_calc'], input[name='renewal_fee_calc'], input[name='late_interest_calc'], input[name='late_fee_calc']").change(function(){
				calculate_repayment_total_calc();
			});
			$(".check_max_cap").change(function(){
				//alert($('#max_cap_'+$(this).attr('name')).val());
				if('<?php print get_option('enable_payday_loan_cap'); ?>'=='1'){
					if($('#max_cap_'+$(this).attr('name')).val()!=''){
						if( parseFloat($(this).val()) > parseFloat($('#max_cap_'+$(this).attr('name')).val()) ){
							alert('The value for this can not be more than '+parseFloat($('#max_cap_'+$(this).attr('name')).val()));
							$(this).focus();
							$('.arf_button').hide();
						}else{
							$('.arf_button').show();
						}
					}
				}
				
			});
			$("#repayment_principal").change(function(){
				$(".over_principal").remove();
				$(".close_message").remove();
				//tick option to close loan after this repayment
				if($(this).val() == parseFloat($("#add_repayment_os_principal").html()))
				{
					$("#repayment_close_loan")
						.attr("disabled", false)
						.attr("checked", "checked")
						.parent().next().append("<span class='close_message'>No Outstanding Costs after this repayment. This lease will be completed after this repayment</span>");
				}
				else if(parseFloat($(this).val()) > parseFloat($("#add_repayment_os_principal").html()).toFixed(2))
				{
					//console.log($(this).val()+" > "+$("#add_repayment_os_principal").html())
					var $os_principal = $("#add_repayment_os_principal").html();
					//$(".table_division").first().append("<p class='red over_principal'>Principal is more than the outstanding principal($"+$os_principal+")</p>");
					//$(".overflow_error").append("<p class='red over_principal'>Principal is more than the outstanding principal($"+$os_principal+")</p>");
					//alert('hi');
				}
				else
				{
					//$("#repayment_close_loan").attr("disabled", "disabled");
				}
				//tick option to goodwill loan after this repayment
				var $due_after_this = Math.round((parseFloat($("#add_repayment_os_principal").html()) - $(this).val())*100)/100;
				console.log($due_after_this);
				if($due_after_this <= 0.04 && $due_after_this > 0)
				{
					$("#repayment_declare_goodwill").attr("disabled", false).attr("checked", "checked").parent().next().append("<span class='close_message'> - Just "+$due_after_this+" due after this repayment.</span>");
				}
				else
				{
					$("#repayment_declare_goodwill").attr("disabled", "disabled");
				}
				checkRebate();
			});
			function check_max_values()
			{
				var check = "";
				if(!$("#add_repayment_form .max_value").length)
					return check;
				
				if($("#repayment_allow_excess_value:checked").length)
					return check;
				
				if(parseFloat($("#repayment_interest").val()) > parseFloat($(".repayment_interest.max_value").html()))
					check += "Rates cannot exceed $"+$(".repayment_interest.max_value").html()+". ";
				if(parseFloat($("#repayment_late_interest").val()) > parseFloat($(".repayment_late_interest.max_value").html()))
					check += "Late Interest cannot exceed $"+$(".repayment_late_interest.max_value").html()+". ";
				if(parseFloat($("#repayment_late_fee").val()) > parseFloat($(".repayment_late_fee.max_value").html()))
					check += "Late Fee cannot exceed $"+$(".repayment_late_fee.max_value").html()+". ";

				return check;
			}
			
			$("#add_followup_form").submit(function(){
				$("#add_followup_form input[type='submit']").after("<span class='inline_loader'>Loading...</span>");
				
				var $disbursement_id = $(this).find("input[name='disbursement_id']").val();
				var $data = $(this).serialize()+"&submit=Submit";
				$.post("<?php echo $site_url; ?>/payment_due/create_followup/", $data, function(data){
					$(".inline_loader").remove();
					$(".ajax_message").html("");
					$(".ajax_message").html(data);
					refresh_side_listing($disbursement_id, "followup");
					refresh_disbursement($disbursement_id);
				})
				return false;
			});
			
			var typing_timer;
			$("input[name='account_search']").keyup(function(){
				clearTimeout(typing_timer);
  				typing_timer = setTimeout(account_search, 300);
			});
			//on keydown, clear the countdown 
			$("input[name='account_search']").keydown(function() {
				clearTimeout(typing_timer);
			});

			function account_search()
			{
				var $keyword = $("input[name='account_search']").val().toLowerCase();
				if($keyword.length == 0)
				{
					$(".dues").show();
					// $(".dues").css("display", "block");
				}
				else
				{
					$(".dues_total").hide();
					$(".dues").each(function(){
						var $account_number = $(this).attr("data-account_number")||"";
						var $work_phone = $(this).attr("data-work_phone")||"";
						var $hand_phone = $(this).attr("data-hand_phone")||"";
						var $home_phone = $(this).attr("data-home_phone")||"";
						var $sms_phone = $(this).attr("data-sms_phone")||"";
						var $borrower_uid = $(this).attr("data-borrower_uid")||"";
						var $borrower = $(this).attr("data-borrower")||"";
						var $surety_uid = $(this).attr("data-surety_uid")||"";
						var $total_keyword = $account_number.toLowerCase() + "-" + $work_phone.toLowerCase() + "-" + $hand_phone.toLowerCase() + "-" + $home_phone.toLowerCase() + "-" + $sms_phone.toLowerCase() + "-" + $borrower.toLowerCase() + "-" + $borrower_uid.toLowerCase() + "-" + $surety_uid.toLowerCase();
						if($total_keyword.indexOf($keyword) !== -1)
						{
							$(this).show();
							// $(this).css("display", "block");
						}
						else
						{
							$(this).hide();
							// $(this).css("display", "none");
						}
					});
					if($(".dues:visible").first().length > 0)
					{
						$(".dues:visible").first().find(".show_more").trigger("click");
					}
					else
					{
						$("#extra_information").html("");
					}
					if(!$(".dues:visible").length)
					{
						$("#account_search .help").html("Hit enter to search outside the report.");
					}
					else
					{
						$("#account_search .help").html("");
					}
				}
			}
			
			$("#account_search form").submit(function(){
				var $url = "<?php echo $site_url; ?>/payment_due/global_search_ajax/";
				var $keyword = $("input[name='account_search']").val();
				if($keyword.length <= 2 && false)
				{
					alert("You have to type more than 2 characters.");
					return false;
				}
				var $search_field = $("input[name='search_field']:radio:checked").val();
				if(!$search_field)
				{
					alert("Please select a search field.");
					return false;
				}
				var $closing_date = $("#closing_date").val();
				var $opening_date = $("#opening_date").val();
				
				$(".results").prepend("<img class=\"loader loading_results\" src='<?php echo EXTERNAL; ?>/themes/blue1/328.gif' />");
				$.get($url, {keyword: $keyword, closing_date: $closing_date, search_field: $search_field, _opening_date: $opening_date}, function(data){
					if(data.trim().length > 0)
					{
						$(".result_block.search").replaceWith(data);
						$(".dues:visible").first().find(".show_more").trigger("click");
						$("#account_search .help").html("");
					}
					else
					{
						$(".result_block.search").html("");
					}
					$(".loader").remove();
				});
				return false;
			});
			
			$(".delete_followup").live("click", function(){
				var r=confirm("Are you sure you want to delete this followup?");
				if (r==true)
				{
					var $parent = $(this).parents("tr");
					$(this).replaceWith("Loading...");
					var $id = $(this).attr("data-id");
					var $disbursement_id = $(this).attr("data-disbursement_id");
					$.post("<?php echo $site_url; ?>/payment_due/delete_followup/"+$id, function(data){
						if(data == "success")
						{
							$parent.remove();
							refresh_disbursement($disbursement_id);
						}
						else
						{
							alert("Failed to delete this followup.");
						}
					});
				}
				return false;
			});
			
			$(".delete_repayment").live("click", function(){
				var r=confirm("Are you sure you want to delete this repayment?");
				if (r==true)
				{
					var $parent = $(this).parents("tr");
					var $id = $(this).attr("data-id");
					var $disbursement_id = $(this).attr("data-disbursement_id");
					var td = $(this).closest('td');
					var old_html = td.html();
					$(this).replaceWith("Loading..."); //console.log("/payment_due/delete_repayment/"+$id); return false;
					$.post("<?php echo $site_url; ?>/payment_due/delete_repayment/"+$id, function(data){
						if(data.substr(0, 7) == "success")
						{
							$parent.remove();
							refresh_disbursement($disbursement_id);
						}
						else
						{
							td.html( old_html );
							var res = ''; try{ res = $.parseJSON(data) } catch (e) {};
							if(typeof res == "object" && res.message) {
								if(!$('#delete_error_message').length) $('body').append("<div id='delete_error_message'></div>");
								if(res.data.substr(0, 7) == "success") {
									$parent.remove();
									alert(res.data);
									$('#delete_error_message').html(res.message).css({'padding':'5px;'}).dialog();
								}
								else {
									alert("Failed to delete this repayment. " + res.data);
									$('#delete_error_message').html(res.message).css({'padding':'5px;'}).dialog();
								}
							}
							else {
								alert("Failed to delete this repayment. " + data);
							}
						}
					});
				}
				return false;
			});

			$(".modal_form:visible input[name='principal'], .modal_form:visible input[name='interest'], .modal_form:visible input[name='late_fee'], .modal_form:visible input[name='late_interest'], .modal_form:visible input[name='legal_fee'], .modal_form:visible input[name='contract_variation_fee'], .modal_form:visible input[name='cheque_dishonoured_fee'], .modal_form:visible input[name='termination_fee']").live("keyup", function(){
				check_negatives();
			});
			
			function refresh_side_listing($disbursement_id, $name)
			{
				$listing = $("."+$name+"_listing_"+$disbursement_id);
				$listing.css("opacity", "0.25");
				$.post("<?php echo $site_url; ?>/payment_due/get_"+$name+"_listing/" + $disbursement_id + "/true", function(data){
					$listing.replaceWith(data);
				});
			}
			
			$('select#disbursement_id').change(function(){
				cleanup_modal_forms();
				
				/* click on the right due row based on the account selected in ARF account dropdown */
				$('.results > .result_block tr.dues.disbursement_'+ $(this).val()).trigger('click');
				
				/* Refill ARF form with new loan details */
				setup_arf( $(this).val() );
			});
			
			jQuery.fn.outerHTML = function(s) {
				return s
					? this.before(s).remove()
					: jQuery("<p>").append(this.eq(0).clone()).html();
			};
		});
		
		function cleanup_modal_forms() 
		{
			/* fields and form contents present to more multiple forms */
			$("#modal_forms").find('input:text, input:password, input:file, select, textarea').not("#repayment_date, #followup_date, #demand_letter_date, select#disbursement_id").val('');
			$("#modal_forms").find('input:radio, input:checkbox').removeAttr('checked').removeAttr('selected');
			$(".ajax_message").html("");
			$(".close_message").remove();
			
			/* fields and form contents present only to ARF */
			$(".over_principal").remove();
			$("#add_repayment_form #book_id").val("<?php echo $default_repayment_book_id; ?>");
			$("#add_repayment_form #payment_type_id").val("<?php echo $default_repayment_payment_type_id; ?>");
			$("#add_repayment_form").data('submitting', 0); $('.green_button[name="submit"]').removeClass('disabled');
			$(".skip_ps_row").hide();
			//$("#repayment_close_loan").attr("disabled", "disabled");
			
			/* for Add demand letter form */
			$("#add_demand_letter_loan_amount_only_form input[type=submit]").attr('disable', false);
		}

		function calculate_repayment_for_calc()
		{
			var $disable_repayment_form_autocalculation = <?php echo $disable_repayment_form_autocalculation; ?>;
			if($disable_repayment_form_autocalculation) return false;
			
			$('#repayment_date1').val( $('#repayment_date1').data('current_date') );
			console.log('my date: '+$("#calculator_form #repayment_date1").val());
			var $date = $("#calculator_form #repayment_date1").val();
			var $disbursement_id = $(".modal_form:visible [name=disbursement_id]").val();
			$(".modal_form:visible input[name='principal_calc']").val("Loading...");
			$(".modal_form:visible input[name='interest_calc']").val("Loading...");
			$(".modal_form:visible input[name='late_fee_calc']").val("Loading...");
			$(".modal_form:visible input[name='late_interest_calc']").val("Loading...");

			//Ajax request
			//PKD
			$.get("<?php echo $site_url; ?>/repayment/calculate_repayment_from_disbursement", {disbursement_id: $disbursement_id, date: $date}, function(data){
				$('.arf_button').show();
				if(data)
				{
					//disable email checkbox if there is no email associated with borrowers start
						if('<?php echo $arf_auto_tick_email_or_sms;?>'=='1'){
							if(data.borrower_email==''){
								$('#repayment_send_email').removeAttr('checked');
								$('#repayment_send_email').attr("disabled", true);
							}else{
								$('#repayment_send_email').removeAttr("disabled");
							}
						}else{
							if(data.borrower_email==''){
								$('#repayment_send_email').removeAttr('checked');
								$('#repayment_send_email').attr("disabled", true);
							}
						}
					//disable email checkbox if there is no email associated with borrowers end
					
					
					$("#compound_interest, input[name=compound_interest_calc]").val(data.compound_interest).attr("data-original-value", data.compound_interest);
					$("#interest_growth, input[name=interest_growth_calc]").val(data.interest_growth).attr("data-original-value", data.interest_growth);
					$(".compound_interest_label").html(data.compound_interest);
					$(".interest_growth_label").html(data.interest_growth);
					$("#compound_interest, input[name=compound_interest_calc], #interest_growth, input[name=interest_growth_calc]").trigger("change");

					if(parseFloat(data.principal) > 0.00)
						$(".modal_form:visible input[name='principal_calc']").val(data.principal).attr("data-original-value", data.principal).trigger("change");
					else
						$(".modal_form:visible input[name='principal_calc']").val("0").attr("data-original-value", 0).trigger("change");
		
					if(parseFloat(data.interest) > 0.00)
						$(".modal_form:visible input[name='interest_calc']").val(data.interest).attr("data-original-value", data.interest).trigger("change");
					else
						$(".modal_form:visible input[name='interest_calc']").val("0").attr("data-original-value", 0).trigger("change");
		
					$("#os_principal").html(data.principal).trigger("change");
					$("#os_interest").html(data.interest).trigger("change");
					$("#late_fee, input[name=late_fee_calc]").val(data.late_fee).attr("data-original-value", data.late_fee).trigger("change");
					$("#late_interest, input[name=late_interest_calc]").val(data.late_interest).attr("data-original-value", data.late_interest).trigger("change");

					$(".repayment_interest.max_value").html(data.interest);
					$(".repayment_late_interest.max_value").html(data.late_interest);
					$(".repayment_late_fee.max_value").html(data.late_fee);

					if(data.late_fee < 0) $("#late_fee, input[name=late_fee_calc]").addClass("negative");
					if(data.late_interest < 0) $("#late_interest, input[name=late_interest_calc]").addClass("negative");

					$(".repayment_logs").html(data.logs);

					$('#max_cap_principal_calc').val('');
					$('#max_cap_full_os_principal_calc').val('');
					$('#max_cap_interest_calc').val('');
					$('#max_cap_compound_interest_calc').val('');
					$('#max_cap_interest_growth_calc').val('');
					$('#max_cap_late_fee_calc').val('');
					$('#max_cap_late_interest_calc').val('');
					$('#max_cap_contract_variation_fee_calc').val('');
					$('#max_cap_closing_total_calc').val('');
					
					if(data.max_cap){
						$('#max_cap_principal_calc').val(data.max_cap.principal);
						$('#max_cap_full_os_principal_calc').val(data.max_cap.full_os_principal);
						$('#max_cap_interest_calc').val(data.max_cap.interest);
						$('#max_cap_compound_interest_calc').val(data.max_cap.compound_interest);
						$('#max_cap_interest_growth_calc').val(data.max_cap.interest_growth);
						$('#max_cap_late_fee_calc').val(data.max_cap.late_fee);
						$('#max_cap_late_interest_calc').val(data.max_cap.late_interest);
						$('#max_cap_contract_variation_fee_calc').val(data.max_cap.contract_variation_fee);
						$('#max_cap_closing_total_calc').val(data.max_cap.closing_total);
					}
					
				}
				else
				{
					$(".modal_form:visible input[name='principal_calc'], .modal_form:visible input[name='interest_calc'], .modal_form:visible input[name='late_fee_calc'], .modal_form:visible input[name='late_interest_calc']").val("0");
				}
			}, "json");
		}//end of function calculate_repayment_for_calc
		function calculate_repayment()
		{
			var $disable_repayment_form_autocalculation = <?php echo $disable_repayment_form_autocalculation; ?>;
			if($disable_repayment_form_autocalculation) return false;

			var $date = $(".modal_form:visible input[name=date]").val();
			var $disbursement_id = $(".modal_form:visible [name=disbursement_id]").val();
			$(".modal_form:visible input[name='principal']").val("Loading...");
			$(".modal_form:visible input[name='interest']").val("Loading...");
			$(".modal_form:visible input[name='late_fee']").val("Loading...");
			$(".modal_form:visible input[name='late_interest']").val("Loading...");

			//Ajax request
			//PKD
			$.get("<?php echo $site_url; ?>/repayment/calculate_repayment_from_disbursement", {disbursement_id: $disbursement_id, date: $date}, function(data){
				$('.arf_button').show();
				if(data)
				{
					//disable email checkbox if there is no email associated with borrowers start
						if('<?php echo get_option('enable_rebate');?>'=='1'){
							$("#apply_rebate"). prop("checked", false);
							$('#repayment_principal').val(0);
							$('#repayment_interest').val(0);
							$("#repayment_principal").prop("readonly", false);
							$("#repayment_interest").prop("readonly", false);
							
							$('.total_rebate_label').text('$'+data.total_discount);
							$('.total_rebate_value').attr('rel',data.total_discount);
							$('.total_rebate_for_this_label').attr('rel',data.discount_percent);
							
							$('.rebate_label_tr').attr('rel',data.rebate_applicable);
							if(data.rebate_applicable=='1'){
								
								$('.rebate_label_tr').show();
								$('.rebate_label').text('$'+data.total_rebate);
								$('.rebate_label').attr('rel',data.total_rebate);
							}else{
								$('.rebate_label_tr').hide();
							}
							if(data.max_cap){
								$('#max_principal_for_rebate').val(data.max_cap.full_os_principal);
								$('#max_interest_for_rebate').val(data.max_cap.interest);
							
							}else{
							$('#max_principal_for_rebate').val(data.full_os_principal);
							$('#max_interest_for_rebate').val(data.interest);
							
							}
						}
						if('<?php echo $arf_auto_tick_email_or_sms;?>'=='1'){
							if(data.borrower_email==''){
								$('#repayment_send_email').removeAttr('checked');
								$('#repayment_send_email').attr("disabled", true);
								if(data.phone==''){
									$('#repayment_send_sms').removeAttr('checked');
									$('#repayment_send_sms').attr("disabled", true);
								}else{
									$('#repayment_send_sms').removeAttr("disabled");
									$('#repayment_send_sms').attr('checked',true);
								}
								
							}else{
								$('#repayment_send_email').removeAttr("disabled");
								$('#repayment_send_email').attr('checked',true);
							}
						}else{
							if(data.borrower_email==''){
								$('#repayment_send_email').removeAttr('checked');
								$('#repayment_send_email').attr("disabled", true);
							}else{
								$('#repayment_send_email').removeAttr('checked');
								$('#repayment_send_email').removeAttr("disabled");
							}
							if(data.phone==''){
								$('#repayment_send_sms').removeAttr('checked');
								$('#repayment_send_sms').attr("disabled", true);
							}else{
								$('#repayment_send_sms').removeAttr('checked');
								$('#repayment_send_sms').removeAttr("disabled");
							}
						}
					//disable email checkbox if there is no email associated with borrowers end
					
					$("#compound_interest, input[name=compound_interest]").val(data.compound_interest).attr("data-original-value", data.compound_interest);
					$("#interest_growth, input[name=interest_growth]").val(data.interest_growth).attr("data-original-value", data.interest_growth);
					$(".compound_interest_label").html(data.compound_interest);
					$(".interest_growth_label").html(data.interest_growth);
					$("#compound_interest, input[name=compound_interest], #interest_growth, input[name=interest_growth]").trigger("change");

					if(parseFloat(data.principal) > 0.00)
						$(".modal_form:visible input[name='principal']").val(data.principal).attr("data-original-value", data.principal).trigger("change");
					else
						$(".modal_form:visible input[name='principal']").val("0").attr("data-original-value", 0).trigger("change");
		
					if(parseFloat(data.interest) > 0.00)
						$(".modal_form:visible input[name='interest']").val(data.interest).attr("data-original-value", data.interest).trigger("change");
					else
						$(".modal_form:visible input[name='interest']").val("0").attr("data-original-value", 0).trigger("change");
		
					$("#os_principal").html(data.principal).trigger("change");
					$("#os_interest").html(data.interest).trigger("change");
					$("#late_fee, input[name=late_fee]").val(data.late_fee).attr("data-original-value", data.late_fee).trigger("change");
					$("#late_interest, input[name=late_interest]").val(data.late_interest).attr("data-original-value", data.late_interest).trigger("change");

					$(".repayment_interest.max_value").html(data.interest);
					$(".repayment_late_interest.max_value").html(data.late_interest);
					$(".repayment_late_fee.max_value").html(data.late_fee);

					if(data.late_fee < 0) $("#late_fee, input[name=late_fee]").addClass("negative");
					if(data.late_interest < 0) $("#late_interest, input[name=late_interest]").addClass("negative");

					$(".repayment_logs").html(data.logs);

					$('#reschedule_administration_charge').val('');
					$("input[name='acceptance_fee']").val('');

					$('#max_cap_principal').val('');
					$('#max_cap_full_os_principal').val('');
					$('#max_cap_interest').val('');
					$('#max_cap_compound_interest').val('');
					$('#max_cap_interest_growth').val('');
					$('#max_cap_late_fee').val('');
					$('#max_cap_late_interest').val('');
					$('#max_cap_contract_variation_fee').val('');
					$('#max_cap_closing_total').val('');
					
					if(data.max_cap){
						$('#max_cap_principal').val(data.max_cap.principal);
						$('#max_cap_full_os_principal').val(data.max_cap.full_os_principal);
						$('#max_cap_interest').val(data.max_cap.interest);
						$('#max_cap_compound_interest').val(data.max_cap.compound_interest);
						$('#max_cap_interest_growth').val(data.max_cap.interest_growth);
						$('#max_cap_late_fee').val(data.max_cap.late_fee);
						$('#max_cap_late_interest').val(data.max_cap.late_interest);
						$('#max_cap_contract_variation_fee').val(data.max_cap.contract_variation_fee);
						$('#max_cap_closing_total').val(data.max_cap.closing_total);
					}
					
					/*
					//TODO - has errors doesnt work
					//repayment calculation logs url
					var $rclu = site_url("repayment/calculate_repayment?application_id="+application_id+"&date="+date+"&show_logs=1");
					if(!$(".rclu").length)
						$("#loan_summary").after("<a href='"+$rclu+"' target='_blank' class='rclu'>View Repayment Calculation</a><br /><br />")
					else
						$(".rclu").attr("href", $rclu);
					*/
					
					//Account Statement URL
					/*
					var $asu = site_url("borrower_statement/print_account_statement/515");
					if(!$(".asu").length)
						$("#loan_summary").after("<a href='"+$asu+"' target='_blank' class='asu'>View Accounts Statement</a><br /><br />")
					else
						$(".asu").attr("href", $rclu);
					*/
				}
				else
				{
					$(".modal_form:visible input[name='principal'], .modal_form:visible input[name='interest'], .modal_form:visible input[name='late_fee'], .modal_form:visible input[name='late_interest']").val("0");
				}
			}, "json");
		}

		function calculate_paystt()
		{
			var $date = $(".modal_form:visible input[name=date]").val();
			var $disbursement_id = $(".modal_form:visible [name=disbursement_id]").val();

			$.get("<?php echo $site_url; ?>/repayment/get_paystt_logs/"+$disbursement_id+"/"+$date, function(data){
				$(".paystt_logs").html(data);
			});
		}

		//Distribute amount through P/I/LF/LI for Single amount collection.
		//Instead of filling up all the individual fields in the ARF, only the amount is keyed in.
		//The amount then is distributed among P/I/LF/LI based on the sequence specifing in settings > setup > single amount collection
		$("#repayment_amount").keyup(function(){
			var $sac = "<?php echo $single_amount_collection; ?>";

			//Do nothing if SAC is not enabled in setting
			if($sac != "1")
				return;

			var $amount = $(this).val();
			
			var $first_cap = $(".repayment_sequence_1").attr("data-original-value");
			var $first = Math.round(Math.min($amount, $first_cap)*100)/100;
			$(".repayment_sequence_1").val($first);

			$amount -= $first;
			if($amount < 0) $amount = 0;
			var $second_cap = $(".repayment_sequence_2").attr("data-original-value");
			var $second = Math.round(Math.min($amount, $second_cap)*100)/100;
			$(".repayment_sequence_2").val($second);

			$amount -= $second;
			if($amount < 0) $amount = 0;
			var $third_cap = $(".repayment_sequence_3").attr("data-original-value");
			var $third = Math.round(Math.min($amount, $third_cap)*100)/100;
			$(".repayment_sequence_3").val($third);

			$amount -= $third;
			if($amount < 0) $amount = 0;
			var $fourth_cap = $(".repayment_sequence_4").attr("data-original-value");
			var $fourth = Math.round(Math.min($amount, $fourth_cap)*100)/100;
			$(".repayment_sequence_4").val($fourth);

			$amount -= $fourth;
			//in case of excess payment assign to P. If P submitted makes the Rs cross D, the server should throw error to let the lender deal with it.
			if($amount > 0)
			{
				$("#repayment_principal").val(parseFloat($("#repayment_principal").val())+parseFloat($amount));
			}

			// $("#repayment_principal, #repayment_interest, #repayment_late_fee, #repayment_late_interest").trigger("change");
			distribute_interest();
		})

		$("#repayment_interest").change(function(){
			distribute_interest();
		})
		$("#repayment_interest").keyup(function(){
			distribute_interest();
		})
		
		$("#apply_rebate").click(function(){
			if ($(this).is(':checked')) {
				$('#repayment_principal').val($('#max_principal_for_rebate').val());
				$('#repayment_interest').val($('#max_interest_for_rebate').val());
				$("#repayment_principal").prop("readonly", true);
				$("#repayment_interest").prop("readonly", true);
			}else{
				$("#repayment_principal").prop("readonly", false);
				$("#repayment_interest").prop("readonly", false);
			}
			
			distribute_interest();
		})
		function checkRebate(){
			
		}

		//Triggered when I value in ARF is changed by the user or by SAC.
		//Preference: Normal I first, then CI, then IG
		function distribute_interest()
		{
			//Fields for IG and CI are hidden in the ARF form beside the I field
			//CI and IG are very much like normal I or P input field, but are just hidden for user convenience. They both also have data-original-values used for max-capping.

			var $original_i = $("#repayment_interest").attr("data-original-value") ? $("#repayment_interest").attr("data-original-value") : 0;
			var $original_ci = $("#repayment_compound_interest").attr("data-original-value") ? $("#repayment_compound_interest").attr("data-original-value") : 0;
			var $original_ig = $("#repayment_interest_growth").attr("data-original-value") ? $("#repayment_interest_growth").attr("data-original-value") : 0;
			//The I includes CI and IG when the ARF is auto filled. Hence raw I is calculated by subtracting IG and CI
			var $original_raw_i = $original_i - $original_ci - $original_ig;

			var $entered_value = $("#repayment_interest").val();

			var $new_ci = Math.round(Math.max(Math.min($entered_value - $original_raw_i, $original_ci), 0)*100)/100;
			var $new_ig = Math.round(Math.max(Math.min($entered_value - $original_raw_i - $original_ci, $original_ig), 0)*100)/100;

			$(".compound_interest_label").html($new_ci);
			$("#repayment_compound_interest").val($new_ci);
			
			$(".interest_growth_label").html($new_ig);
			$("#repayment_interest_growth").val($new_ig);
			
			if('<?php echo get_option('enable_rebate');?>'=='1'){
				var iPK=$("#repayment_interest").val();
				
				if(iPK > $original_ci){
					iPK=parseFloat(iPK - $original_ci);
				}else{
					iPK=0;
				}
				var rebate=0;
				var rebate_percent=parseFloat($('.total_rebate_for_this_label').attr('rel'));
				//console.log('iPK='+iPK);
				//console.log('rebate_percent='+rebate_percent);
				if(iPK > 0 && rebate_percent > 0){
					rebate=(iPK * rebate_percent)/100;
				}
				//console.log('rebate applicable='+rebate);
				$('.total_rebate_for_this_label').html(rebate.toFixed(2));
				$('.total_rebate_for_this_value').attr('rel',rebate.toFixed(2));
				if ($('#apply_rebate').is(':checked')) {
					//alert('hi');
					var grand_total_rebate=parseFloat($('.total_rebate_for_this_value').attr('rel')) + parseFloat($('.rebate_label').attr('rel')) ;
					grand_total_rebate=grand_total_rebate.toFixed(2);
					$('.rebate_label').text('$'+grand_total_rebate);
					
					var final_repayment=parseFloat($("#repayment_interest").val()) - grand_total_rebate;
					
					$('#rebate_redeemed_amount').val(grand_total_rebate);
					final_repayment=final_repayment.toFixed(2);
					$("#repayment_interest").val(final_repayment)
				}else{
					/*
					var grand_total_rebate=parseFloat($('.rebate_label').attr('rel')) ;
					grand_total_rebate=grand_total_rebate.toFixed(2);
					$('.rebate_label').text('$'+grand_total_rebate);
					$('#rebate_redeemed_amount').val(grand_total_rebate);
					var final_repayment=parseFloat($("#repayment_interest").val());
					final_repayment=final_repayment.toFixed(2);
					$("#repayment_interest").val(final_repayment)
					*/
					
				}
				calculate_repayment_total();
				$("#repayment_principal").trigger('change');
				checkRebate();
			}				
			
		}

		function check_negatives()
		{
			$(".modal_form:visible input[name='principal'], .modal_form:visible input[name='interest'], .modal_form:visible input[name='late_fee'], .modal_form:visible input[name='late_interest'], .modal_form:visible input[name='legal_fee'], .modal_form:visible input[name='contract_variation_fee'], .modal_form:visible input[name='cheque_dishonoured_fee'], .modal_form:visible input[name='termination_fee']").each(function(){
				if($(this).val() < 0.00)
				{
					$(this).addClass("negative");
				}
				else
				{
					$(this).removeClass("negative");
				}
			})
		}
		function calculate_repayment_total_calc()
		{
			var $permit_fee = 0;
			var $amount = 0;
			
			$permit_fee = Math.round((parseFloat($(".modal_form:visible input[name='legal_fee_calc']").val()||0) + parseFloat($(".modal_form:visible input[name='acceptance_fee_calc']").val()||0) + parseFloat($(".modal_form:visible input[name='contract_variation_fee_calc']").val()||0) + parseFloat($(".modal_form:visible input[name='cheque_dishonoured_fee_calc']").val()||0) + parseFloat($(".modal_form:visible input[name='termination_fee_calc']").val()||0) + parseFloat($(".modal_form:visible input[name='renewal_fee_calc']").val()||0) + parseFloat($(".modal_form:visible input[name='late_fee_calc']").val()||0))*100)/100||0;
			
			$amount = Math.round(($permit_fee + parseFloat($(".modal_form:visible input[name='principal_calc']").val()||0) + parseFloat($(".modal_form:visible input[name='interest_calc']").val()||0) + parseFloat($(".modal_form:visible input[name='late_interest_calc']").val()||0))*100)/100||0;
			
			$(".modal_form:visible input[name='permit_fee_calc']").val($permit_fee);
			$(".modal_form:visible input[name='amount_calc']").val($amount);
		}
		function calculate_repayment_total()
		{
			var $permit_fee = 0;
			var $amount = 0;
			
			$permit_fee = Math.round((parseFloat($(".modal_form:visible input[name='legal_fee']").val()||0) + parseFloat($(".modal_form:visible input[name='acceptance_fee']").val()||0) + parseFloat($(".modal_form:visible input[name='contract_variation_fee']").val()||0) + parseFloat($(".modal_form:visible input[name='cheque_dishonoured_fee']").val()||0) + parseFloat($(".modal_form:visible input[name='termination_fee']").val()||0) + parseFloat($(".modal_form:visible input[name='renewal_fee']").val()||0) + parseFloat($(".modal_form:visible input[name='late_fee']").val()||0)+ parseFloat($(".modal_form:visible input[name='reschedule_administration_charge']").val()||0))*100)/100||0;
			
			$amount = Math.round(($permit_fee + parseFloat($(".modal_form:visible input[name='principal']").val()||0) + parseFloat($(".modal_form:visible input[name='interest']").val()||0) + parseFloat($(".modal_form:visible input[name='late_interest']").val()||0))*100)/100||0;
			
			$(".modal_form:visible input[name='permit_fee']").val($permit_fee);
			$(".modal_form:visible input[name='amount']").val($amount);
		}
		
		function anchor_calendar_cell_height()
		{
			$(".calendar_row .calendar_cell").each(function(){
				$(this).height($(this).height());
				// console.log($(this).height());
			})
		}
		
		if($('body.page_cmr').length) {
			$.get("<?php echo site_url('delta')?>", function(data) {
			});
		}
		
		/* setup the ARF account dropdown optons */
		function fill_arf_accounts() 
		{
			if($('.results > .result_block tr.dues').length) {
				
				/* Add <option>'s to dropdown #disbursement_id in ARF */
				var $html = '';
				$('.results > .result_block tr.dues').each(function(){
					$html += '<option value="' + $(this).data('disbursement_id') + '">' + $(this).data('account_number') + '</option>';
				});
				$('select#disbursement_id').html( $html );
				
			}
		}
		
		/* refill the ARF form with a different loan account details */
		function setup_arf( disbursement_id )
		{
			/* setup the account_numbers dropdown */
			fill_arf_accounts();
			
			// var $arf_btn = $('#extra_information .add_repayment');
			var $arf_btn = $('.results > .result_block tr.dues.disbursement_'+ disbursement_id);
			
			$("#add_repayment_form #disbursement_id").val( $arf_btn.attr("data-disbursement_id") ); 
			
			$("#add_repayment_form .add_repayment_form_account_number").html( $arf_btn.attr("data-account_number") );
			$("#add_repayment_form #add_repayment_os_principal").html( $arf_btn.attr("data-os_principal") );
			
			$.post("<?php echo $site_url; ?>/payment_due/get_next_receipt_number", function(data){
				$("#add_repayment_form #repayment_receipt_number").val(data);
				
				// $dfrno = $("#add_repayment_form #repayment_receipt_number").val();
			});
			
			/* (2017-02-06)Ryan: Only add this script if remain_at_last_entered_date_for_arf_in_cmr is disabled */
			<?php if(!get_option('remain_at_last_entered_date_for_arf_in_cmr')) { ?>
				/* (2016-12-08)Ryan: set ARF date to current_date */
				$('#repayment_date').val( $('#repayment_date').data('current_date') );
			<?php } ?>

			$("#add_repayment_form, #modal_forms").show();
			calculate_repayment();
		}

		function hide_me(){
		if (confirm('Are you sure, you want to hide row(s)?')) {
					var vv = '';
				    $("input[name='cmr_r[]']").each( function () {
				    	if ($(this).is(':checked')) {
				    		vv += $(this).val()+',';
				    	}	
				    });	
				    vv = vv.replace(/^,|,$/g,'');	
				    console.log(vv);
				    if(vv!=''){
				    window.location.href = "<?php echo site_url("payment_due/insert_cmr_row_hide");?>/"+vv;
					}else{
						alert('Please select at least one row');
					}
				    
				} else {
				    return false;
				}
	}
	function show_me(){
		if (confirm('Are you sure, you want to show row(s)?')) {
					var vv = '';
				    $("input[name='cmr_rs[]']").each( function () {
				    	if ($(this).is(':checked')) {
				    		vv += $(this).val()+',';
				    	}	
				    });	
				    vv = vv.replace(/^,|,$/g,'');	
				    console.log(vv);
				    if(vv!=''){
				    window.location.href = "<?php echo site_url("payment_due/cmr_row_show");?>/"+vv;
					}else{
						alert('Please select at least one row');
					}
				    
				} else {
				    return false;
				}
	}
	//by manoj
			$(".btn_view_hidden_loans").live("click", function(){
				
				$.post("<?php echo $site_url; ?>/payment_due/get_hidden_loans", function(data){
					console.log(data);
					$("#get_hidden_loans").html(data);
				});
				$("#view_hidden_loans, #modal_forms").show();
			});
		//by manoj
	</script>
	
</html>
