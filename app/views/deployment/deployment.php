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
			
			#deploy, .green_button {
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
			#deploy {
				width: 300px;
				display: block;
				margin: 20px auto;
				clear: both;
			}
			#deploy.loading {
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
			
			.add_repayment, .add_followup {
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
			#add_repayment_form, #edit_repayment_form {width: 850px; _margin-left: -450px; max-height: 90%; overflow: scroll; left: 25px; bottom: 25px; top: auto;}
			#deployment_form, #edit_followup_form {width: 500px; margin-left: -250px;}
			#add_demand_letter_loan_amount_only_form {width: 400px; margin-left: -200px;}
			input[type=submit][disabled=disabled].green_button { background: #aaa; }
			#add_demand_letter_loan_amount_only_form div > .account_info {font-weight:bold; margin-left:10px;}
			#send_sms_form, #send_bulk_email_form, #send_bulk_sms_form {width: 500px; margin-left: -250px;}
			#send_sms_form textarea, #send_bulk_email_form textarea, #send_bulk_sms_form textarea {height: 100px;}
			select.borrower_ids { height:auto;margin-bottom:10px; }
			#edit_remarks_form, #edit_borrower_remarks_form {width: 400px; margin-left: -200px;}
			#edit_remarks_form textarea, #edit_borrower_remarks_form textarea {height: 100px; width: 300px;}
			#edit_giro_details_form {width: 500px; margin-left: -250px;}
			#edit_giro_details_form tr.giro_banks {display:none;}
			#declare_blacklist_form {width: 400px; margin-left: -200px;}

			.repayment_logs {background: #eee; margin-left: -20px; margin-right: -20px; padding: 20px; display: none; margin-bottom: -10px;}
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
			.status-Closed .account_number a {color: white;}
			.status-BadDebt .account_number {background: rgba(200, 0, 0, 0.5); color: white;}
			.status-BadDebt .account_number a {color: white;}

			.close_message { color: #a00; }

			@media print
			{
				.non-printable { display: none; }
				#table {border: 0 none;}
				.listing th {color: #444;}
				#deploy {display: none;}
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

			.repayment_close_loan_wrapper {display: none;}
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
	<body>
		<div id="header" class="non-printable">
			<?php $this->load->view('topmenu'); ?>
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
		<a href="" id="deploy">Deploy</a>
		<div id="deploy_loader"></div>
		<div id="modal_forms" style="display: none; clear: both; background: rgba(0, 0, 0, 0.5); position: fixed; top: 0; left: 0; right: 0; bottom: 0;">
			<form id="deployment_form" class="modal_form">
				<span class="modal_close">X</span>
				<h4>Deployment Details<span class="add_followup_form_account_number"></span><p>Please fillup everything!</p></h4>

				<div class="ajax_message">
				</div>
				<table>
					<tr>
						<th>Server/Group</th>
						<td><input type="text" name="dest1" id="dest1" required /></td>
						<th>Server Key</th>
						<td><input type="text" name="dest2" id="dest2" required /></td>
					</tr>
				</table>
				<input type="submit" name="submit" value="submit" class="green_button"/>
			</form>
		</div>
	</body>
	<script type="text/javascript">
		//Popup modal for Deployment
		$("#deploy").live("click", function(){
			$("#deploy_loader").addClass("loading").after("<img class=\"loader loading_results\" src='<?php echo EXTERNAL; ?>/themes/blue1/328.gif' />");
			$(document).scrollTop($(document).scrollTop()+300);
			var url = "<?php echo site_url(); ?>/deployment/get_commitId";
			$.post(url, function(data){
				var commits = data.values;
				var html = "<table><tr><th>COMMIT NUMBER</th><th>COMMIT MESSAGE</th></tr>";
				for (var i = 0; i < 10; i++) {
					var commitId = commits[i]["hash"];
					var commitId = commitId.slice(0, 7);
					var commitMsg = commits[i]["message"];
					html += "<tr><td><input type='radio' name='new_ref' required value='" + commitId + "'/>&nbsp&nbsp" + commitId + "</td><td>" + commitMsg + "</td></tr>";
				}
				html += "</table>";
				$(".loader").remove();
				$(".ajax_message").html("");
				$(".ajax_message").html(html);

				$("#deployment_form, #modal_forms").show();

			}, "json");
			return false;
		});

		$("#deployment_form").submit(function(){
			var $data = $(this).serialize()+"&submit=Submit";
			$(this).addClass("loading").after("<img class=\"loader loading_results\" src='<?php echo EXTERNAL; ?>/themes/blue1/328.gif' />");
			$(document).scrollTop($(document).scrollTop()+300);
			var url = "<?php echo site_url(); ?>/deployment/deploy";
			$.post(url, $data, function(data){
				$(".loader").remove();
				$(".ajax_message").html("");
				$(".ajax_message").html(data);
			})

			return false;
		});

		$(".modal_close").click(function(){
			/* script to hide the modal */
			$("#modal_forms").hide();
			$(".modal_form").hide();
			
			cleanup_modal_forms();
			
			return false;
		});

		function cleanup_modal_forms() 
		{
			/* fields and form contents present to more multiple forms */
			$("#modal_forms").find('input:text, input:password, input:file, select, textarea').not("#repayment_date, #followup_date, #demand_letter_date, select#disbursement_id").val('');
			$("#modal_forms").find('input:radio, input:checkbox').removeAttr('checked').removeAttr('selected');
			$(".ajax_message").html("");
			$(".close_message").remove();
		}

	</script>	
</html>