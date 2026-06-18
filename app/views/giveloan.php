<?php 

$date_format = get_option('date_input_format');
$php_date_format = str_replace("%", "", $date_format);
$current_date = date($php_date_format);
$current_year = date("Y");
$format = get_format_hint($date_format);
$jquery_format = str_replace('yy' , 'y' , $format);

//$identification_types_dd = drop_down("identification_type_id", "identification_types", "id", "name", "1");
//$loan_statuses_dd = drop_down("loan_status_id", "loan_statuses", "id", "name");
$loan_plan_dd = drop_down("loan_plan_id", "loan_plans", "id", "name");
		
?>
<!DOCTYPE html>
<html lang="en">
	<head>
	  	<meta charset="utf-8">
		<title></title>
		<style>
			* {_box-sizing: border-box; padding: 0; margin: 0;}
			html, body {
				min-height: 100%;
			}
			body {
				text-align: center; font-family: Ubuntu, 'Open Sans', arial; 
				background: #ddd;
				font-size: 12px;
			}
			
			h1 {text-transform: uppercase;}
			h2 {padding: 25px;}
			
			#search_box {
				margin: 0 auto; 
				background: #666; 
				background: #69C;
				padding: 50px 0 25px 0;
			}
			#search_form {
				width: 650px; 
				margin: 0 auto; 
				position: relative; 
				overflow: hidden;
			}
			#search{
				_width: 550px; 
				margin: 0 4px 0 0; 
				font-size: 15px; 
				padding: 10px; 
				float: left; 
				line-height: 19px;
			}
			#search:focus {
				border-color: green;
			}
			#search_button {
				float: left;
				font-family: entypo;
				font-size: 40px; 
				line-height: 19px;
				font-weight: bold;
				background: -webkit-linear-gradient(green, darkgreen);
				border: 0 none;
				padding: 11px;
				margin: 0;
				border-radius: 3px;
				color: white;
				width: 70px;
				cursor: pointer;
			}
			_#search_form::after {
				content: '\1F50D';
				position: absolute;
				right: 0; top: 0;
				padding: 16px;
				font-family: entypo;
				font-size: 40px; 
				line-height: 10px;
				width: 15px;
				font-weight: bold;
				color: #aaa;
			}
			input[type=text], input[type=password], select, textarea {
				border: 1px solid #aaa;
				padding: 5px;
				margin: 2px;
				font-family: ubuntu, arial;
				outline: none; 
				color: #444;
				width: 165px;
				background: white;
				font-size: 12px;
			}
			textarea {
				width: 300px;
			}
			input[type=text]:focus {
				box-shadow: inset 0 1px 5px 0px rgba(0, 0, 0, 0.2);
				border: 1px solid #aaa;
				outline: none;
			}
			
			.input_container {
				position: relative;
				float: left;
			}
			.label {
				position: absolute;
				top: 0; right: 0;
				margin: 6px;
				padding: 2px;
				font-size: 11px;
				_text-transform: uppercase;
				background: #999; color: white;
			}
			#password_form {
				position: absolute;
				right: 0;
				top: 100%;
				background: white;
				z-index: 1;
				padding: 5px;
				border: 1px solid #ccc;
				display: none;
			}
			#password_form input {
				display: block;
				width: 150px;
			}
			#entry_box {
				width: 100%;
				padding-bottom: 10px;
				_display: none;
				background: #666;
				background: #69C;
			}
			#entry_form {
				_background: #7DC322;
				width: 650px; 
				margin: 0 auto;
				padding-top: 20px;
				border-top: 1px solid #333;
				opacity: 0.5;
				-webkit-transition: all 0.5s;
				-moz-transition: all 0.5s;
				transition: all 0.5s;
			}
			#entry_form:hover {
				opacity: 1;
			}
			input[type='submit'], #show_latest_bad_debt, #my_latest_loans
			{
				padding: 6px 10px;
				background: -webkit-linear-gradient(lawngreen, darkgreen);
				background: -moz-linear-gradient(lawngreen, darkgreen);
				background: linear-gradient(lawngreen, darkgreen);
				border: 0 none;
				color: white;
				font-weight: bold;
				margin: 10px;
				border-radius: 5px;
				font-size: 12px;
				text-decoration: none;
				cursor: pointer;
			}
			.edit_form {
				padding: 15px;
				display: none;
				clear: both;
			}
			.edit_form input[type='submit'] {
				margin: 0;
			}
			#show_latest_bad_debt {
				font-size: 12px;
				padding: 6px 10px;
				background: -webkit-linear-gradient(red, darkred);
				background: -moz-linear-gradient(red, darkred);
				background: linear-gradient(red, darkred);
				margin: 10px; display: inline-block;
			}
			
			table {width: 33%; float: left; border-left: 1px solid #ccc;border-top: 1px solid #ccc; margin: 10px 0;}
			table th, table td {border-right: 1px solid #ccc;border-bottom: 1px solid #ccc; _padding: 5px; text-align: left;}
			
			ul.table {width: 850px; text-align: left; margin: 0 auto;}
			ul.table li {overflow: hidden; list-style-type: none; margin: 10px 0; box-shadow: 0 0 6px 0 rgba(0, 0, 0, 0.2); background: white; position: relative;}
			ul.table li>span {display: block; float: left; padding: 15px 0 15px 15px; position: relative;}
			
			ul.table .status, ul.table .amount {width: 60px;}
			ul.table .borrower {width: 305px; color: #333; font-weight: bold;}
			ul.table span.date {width: 90px; color: #999; font-weight: bold;}
			ul.table .owner, ul.table .complainer {width: 225px; margin: 10px; padding: 5px; background: #ddd; border-radius: 5px;}
			ul.table .complainer {width: 140px;}
			ul.table .reason {width: 145px;}
			ul.table span.remarks {width: 100%; border-top: 1px solid #ccc; padding: 10px 15px; box-sizing: border-box;}
			
			ul.table .status, .previous_searches .date {
				font-weight: bold; border-left: 5px solid rgba(0,0,0,0.5); color: white; padding: 15px;
				position: absolute; top: 0; left: 0; bottom: 0;
			}
			ul.table.previous_searches .date {background: orange; color: white; width: 65px;}
			ul.table.previous_searches .borrower {width: 485px;}
			
			ul.table li {padding-left: 95px;}
			
			.redtext { background: #A00; }
			.greentext { background: #035E03; }
			.greytext {background: grey;}
			
			#control_bar {background: #333; color: #fff; text-align: right; line-height: 25px;}
			#control_bar h1 {float: left; font-size: 15px;}
			#control_bar a {color: white; font-weight: bold; text-decoration: none;}
			#control_bar_wrapper {width: 850px; margin: 0 auto; padding: 10px 0; position: relative;}
			
			#result_info {color: white; padding: 5px; opacity: 0;}
			
			#stats {color: #666; color: #390; width: 650px; margin: 0 auto; padding-top: 20px;}
			#stats ul {height: 150px;}
			#stats li {
				width: 150px; 
				height: 150px; 
				text-align: center; 
				float: left; 
				list-style-type: none; 
				padding: 0 20px; 
				background: rgba(255, 255, 255, 0.75); 
				box-shadow: 0 0 5px 1px rgba(0, 0, 0, 0.2); 
				margin-right: 16px; 
				border-top: 10px solid rgba(0,0,0,0.75); 
				display: table;
				
				-moz-box-sizing: border-box;
				box-sizing: border-box;
			}
			#stats li:last-child {margin-right: 0;}
			#stats .stat {display: table-cell; vertical-align: middle;}
			.stats_number {font-size: 32px; display: block; font-weight: bold; color: #666; color: #69C;}
			.stats_text { text-transform: uppercase; font-size: 11px; font-weight: bold;}
			
			#footer {
				width: 650px;
				border-top: 1px solid #aaa;
				margin: 50px auto 20px auto;
				padding: 20px 0 50px 0;
			}
			#footer p { text-align: left;line-height: 150%; font-size: 14px; color: #666;}
			#footer img {padding: 5px; border: 1px solid #aaa; float: left; clear: both; margin-bottom: 10px;margin-right: 20px;}
			
			
			
			@font-face {
				font-family: 'entypo';
				src: url('<?php echo EXTERNAL; ?>themes/blue1/entypo.ttf');
			}
			@-moz-document url-prefix() {
				.stats_number { letter-spacing: -4px; }
				.stats_text { letter-spacing: -1px; }
			}
		</style>
		<link rel="stylesheet" type="text/css" href="<?php echo EXTERNAL; ?>/js/ui/css/ui-lightness/jquery-ui-1.8.4.custom.css">
		<!--<link href='http://fonts.googleapis.com/css?family=Ubuntu' rel='stylesheet' type='text/css'>-->
	</head>
	<body>
		<div id="control_bar">
			<div id="control_bar_wrapper">
				<h1><a href="home">Moneylender's Association of Singapore</a></h1>
				Welcome <?php echo $user; ?> &nbsp;|&nbsp;
				<?php if(is_admin()) { ?><a href="<?php echo site_url('page'); ?>">Old Design</a> &nbsp;|&nbsp; <?php } ?>
				<a href="" id="change_password">Change Password</a> &nbsp;|&nbsp; 
				<form id="password_form">
					<input type="password" name="old_password" placeholder="Old Password" />
					<input type="password" name="new_password" placeholder="New Password" />
					<input type="password" name="new_passconf" placeholder="Repeat New Password" />
					<input type="submit" name="submit" value="Change Password" />
				</form>
				<a href="<?php echo site_url('authentication/logout'); ?>">Logout</a>
			</div>
		</div>
		<div id="search_box">
			<form id="search_form">
				<table>
					<tr>
						<td>
							<input type="text" name="search" id="search" placeholder="Identification Number" autocomplete="off"/>
						</td>
						<td><?php echo $loan_plan_dd; ?></td>
						<td><input type="submit" name="submit" id="search_button" value="&#128269;"/></td>
					</tr>
				</table>
			</form>
		</div>
		<div>
			<form>
				<table>
					<tr>
						<td>
							<div class="input_container">
								<input type="text" name="borrower1_name" placeholder="Name" value="ABDUL SALEEM S/O PEER MOHAMAD" style="width: 300px;"/>
							</div>
						</td>
					</tr>
					<tr>
						<td>
							<div class="input_container">
								<input type="text" name="borrower1_name" placeholder="Annual Income" value="123456789"/>
							</div>
							<div class="input_container">
								<input type="text" name="borrower1_name" placeholder="DOB" value="2012-11-31"/>
							</div>
						</td>
					</tr>
					<tr>
						<td><input type="text" name="borrower1_name" placeholder="Citizenship"/></td>
					</tr>
					<tr>
						<td>
							<input type="text" name="borrower1_name" placeholder="BLK"/>
							<input type="text" name="borrower1_name" placeholder="Level"/>
						</td>
					</tr>
					<tr>
						<td>
							<input type="text" name="borrower1_name" placeholder="Unit"/>
							<input type="text" name="borrower1_name" placeholder="Street"/>
						</td>
					</tr>
					<tr>
						<td>
							<input type="text" name="borrower1_name" placeholder="Building"/>
							<input type="text" name="borrower1_name" placeholder="Postal Code"/>
						</td>
					</tr>
					<tr>
						<td>
							<input type="text" name="borrower1_name" placeholder="Company"/>
							<input type="text" name="borrower1_name" placeholder="Position(Others)"/>
						</td>
					</tr>
					<tr>
						<td><textarea name="borrower1_name" placeholder="Mailing Address"></textarea></td>
					</tr>
					<tr>
						<td><textarea name="borrower1_name" placeholder="Business Address"></textarea></td>
					</tr>
					<tr>
						<td>
							<input type="text" name="borrower1_name" placeholder="Hand Phone"/>
							<input type="text" name="borrower1_name" placeholder="Home Phone"/>
						</td>
					</tr>
					<tr>
						<td>
							<input type="text" name="borrower1_name" placeholder="Office Phone"/>
							<input type="text" name="borrower1_name" placeholder="SMS Phone"/>
						</td>
					</tr>
					<tr>
						<td><input type="text" name="borrower1_name" placeholder="Email"/></td>
					</tr>
					<tr>
						<td>
							<input type="text" name="borrower1_name" placeholder="NOK Name"/>
							<input type="text" name="borrower1_name" placeholder="NOK Contacts"/>
						</td>
					</tr>
					<tr>
						<td>
							<input type="text" name="borrower1_name" placeholder="NOK Relation"/>
							<input type="text" name="borrower1_name" placeholder="Remarks"/>
						</td>
					</tr>
				</table>
				<table>
					<tr>
						<th>Account No:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					<tr>
						<th>Date:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					<tr>
						<th>Purpose:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					<tr>
						<th>Loan Type:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					<tr>
						<th>Amount:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					<tr>
						<th>Installments:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					<tr>
						<th>Language:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					<tr>
						<th>1st Pay Date:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					<tr>
						<th>2nd Pay Date:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					
					<tr>
						<th>Book 1:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					<tr>
						<th>Amount 1:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					<tr>
						<th>Pay Type 1:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					<tr>
						<th>TXN No 1:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					
					<tr>
						<th>Pay Frequency:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					
					<tr>
						<th>Late Fee:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					<tr>
						<th>Legal Fee:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					<tr>
						<th>Contract Var Fee:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					<tr>
						<th>Cheque/GIRO Fee:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					<tr>
						<th>Termination Fee:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					
					<tr>
						<th>EIR:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					<tr>
						<th>PIR:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
					
					<tr>
						<th>Remarks:</th>
						<td><input type="text" name="borrower1_name" placeholder=""/></td>
					</tr>
				</table>
			</form>
		</div>










		
		
		<script src='<?php echo EXTERNAL; ?>js/jquery-1.7.2.min.js'></script>
		<!--<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js" type="text/javascript"></script>-->
		<script src='<?php echo EXTERNAL; ?>js/ui/jquery-ui-1.8.4.custom.min.js'></script>
		<script type="text/javascript" language="javascript">
			$(document).ready(function(){
				$("input").each(function(){
					if($(this).val().length)
						$(this).before("<span class='label'>"+$(this).attr("placeholder")+"</span>");
				})
			});
		</script>
		<script>
			$(document).ready(function(){
				$("#show_latest_bad_debt").click(function(){
					$("#stats").slideDown("fast");
					if(!$(".loader").length) $("#stats").html("<img class=\"loader\" style='padding: 20px;' src='<?php echo EXTERNAL; ?>/themes/blue1/334.gif' />");
					$url = "home/loans/20/baddebt";
					$.post($url, function(data){
						$("#stats").slideUp("fast");
						$("#results").html(data);
					});
					return false;
				});
				$("#my_latest_loans").click(function(){
					$("#stats").slideDown("fast");
					if(!$(".loader").length) $("#stats").html("<img class=\"loader\" style='padding: 20px;' src='<?php echo EXTERNAL; ?>/themes/blue1/334.gif' />");
					$url = "home/loans/20/myloans";
					$.post($url, function(data){
						$("#stats").slideUp("fast");
						$("#results").html(data);
					});
					return false;
				});
				
				$(".loans .edit").live("click", function(){
					var li = $(this).parents("li");
					$(".edit_form").slideUp();
					li.find(".edit_form").slideDown();
					return false;
				});
				
				$(".edit_form").live("submit", function(){
					var edit_form = $(this);
					var li = edit_form.parents("li");
					if(!edit_form.find(".uid").val())
					{
						alert("Identification Number missing");
						return false;
					}
					if(!edit_form.find(".name").val())
					{
						alert("Customer name missing");
						return false;
					}
					if(!edit_form.find(".date").val())
					{
						alert("Loan Date missing");
						return false;
					}
					
					edit_form.append("<img class='loader' width='20px' src='<?php echo EXTERNAL; ?>/themes/blue1/334.gif' />");
					$data = edit_form.serialize()+"&submit=Submit";
					$url = "home/edit/";
					$.post($url, $data, function(data){
						if(data == "success")
						{
							edit_form.find(".loader").remove();
							alert("Loan Edit Successfully");
							edit_form.slideUp();
							
							li.find("span.borrower").html(edit_form.find(".uid").val()+" - "+edit_form.find(".name").val())
							li.find("span.date").html(edit_form.find(".date").val())
							li.find("span.amount").html(edit_form.find(".amount").val())
							li.find("span.remarks").html(edit_form.find(".remarks").val())
							
							var loan_status = edit_form.find("#loan_status_id option:selected").html();
							if(loan_status == "Bad Debt" || loan_status == "Application Rejected")
							{
								$add_class = "redtext"; 
								$remove_class = "greentext";
							}
							else if(loan_status == "Active" || loan_status == "Closed" || loan_status == "Application Made")
							{
								$add_class = "greentext"; 
								$remove_class = "redtext";
							}
							li.find("span.status").html(loan_status).addClass($add_class).removeClass($remove_class);
						}
					});
					return false;	
				});
				
				$("#change_password").click(function(){
					$("#password_form").slideToggle();
					return false;
				});
				$(document).mouseup(function (e)
				{
					var container = $("#password_form");
					var trigger = $("#change_password");
					if (!container.is(e.target) && container.has(e.target).length === 0 && !trigger.is(e.target) && trigger.has(e.target).length === 0)
					{
						container.slideUp();
					}
				});


				$("#password_form").submit(function(){
					var password_form = $(this);
					var $data = password_form.serialize()+"&submit=Submit";
					var $url = "home/change_password/";
					password_form.append("<img class='loader' width='20px' src='<?php echo EXTERNAL; ?>/themes/blue1/334.gif' />");
					$.post($url, $data, function(data){
						password_form.find(".loader").remove();
						if(data == "success")
						{
							alert("Password Changed Successfully");
						}
						else
						{
							alert(data);
						}
					});
					return false;
				})

				$("#search_form").submit(function(){
					$("#results").html("");
					$("#stats").slideDown("fast");
					if(!$(".loader").length) $("#stats").html("<img class=\"loader\" style='padding: 20px;' src='<?php echo EXTERNAL; ?>/themes/blue1/334.gif' />");
					
					$keyword = $("#search").val();
					$url = "home/search/"+$keyword;
					$.get($url, function(data){
						$("#stats").slideUp("slow");
						if(data.length)
						{
							$("#results").html(data);
							$ban_request_count = $(data).find(".ban_requests li").length;
							$loan_count = $(data).find(".loans li").length;
							$previous_search_count = $(data).find(".previous_searches li").length;
							
							$("#ban_request_count").html($ban_request_count);
							$("#loan_count").html($loan_count);
							$("#previous_search_count").html($previous_search_count);
							
							if($("#result_info").css("opacity") == "0")
							{
								$("#result_info").css("opacity", "1");
							}
						}
						else
							$("#results").html("No Results Found");
					});
					return false;
				});
				
				$("#entry_form").submit(function(){
					if(!$("#entry_form .uid").val())
					{
						alert("Identification Number missing");
						return false;
					}
					if(!$("#entry_form .name").val())
					{
						alert("Customer name missing");
						return false;
					}
					if(!$("#entry_form .date").val())
					{
						alert("Loan Date missing");
						return false;
					}
					$data = $("#entry_form").serialize()+"&submit=Submit";
					$url = "home/add/";
					$.post($url, $data, function(data){
						if(data == "success")
						{
							alert("Loan Added Successfully");
							$('#entry_form')[0].reset();
						}
					});
					return false;
				});
				
				/*$(".datepicker").datepicker({
					dateFormat: "<?php echo $jquery_format; ?>" , 
				});*/
			});
			
			
			
			
			var uvOptions = {};
			(function() {
			var uv = document.createElement('script'); uv.type = 'text/javascript'; uv.async = true;
			uv.src = ('https:' == document.location.protocol ? 'https://' : 'http://') + 'widget.uservoice.com/1mbraFuRSPs9QbSVJcxrVA.js';
			var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(uv, s);
			})();
		</script>
	</body>
</html>
