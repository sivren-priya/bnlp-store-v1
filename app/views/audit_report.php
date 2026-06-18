<?php 
$date_format = get_option('date_input_format');
$php_date_format = str_replace("%", "", $date_format);
$current_date = date($php_date_format);
$current_year = date("Y");
$format = get_format_hint($date_format);
$jquery_format = str_replace('yy' , 'y' , $format);

?>
<!DOCTYPE html>
<html lang="en">
	<head>
	  	<meta charset="utf-8">
		<title></title>
		<style>
			* {padding: 0; margin: 0;}
			body {
				font-family: Ubuntu, 'Open Sans', arial; 
				font-size: 12px;
				padding: 10px;
			}
			
			.get_params, .post_params, .audit_info {
				opacity: 0.5;
			}
			a {text-decoration: none; }
			a:hover {text-decoration: underline;}
			.greentext, .greentext a{color: #050; }
			.redtext, .redtext a{color: #A00;}
			.bluetext, .bluetext a{color: #009;}
			.yellowtext, .yellowtext a{color: #990;}
			.pinktext, .pinktext a{color: magenta;}
			.orangetext, .orangetext a{color: darkorange;}
			.greentext a, .yellowtext a, .pinktext a, .pinktext, .orangetext a{font-weight: bold;}
			
			.time, .detailed_time {color: #666;}
			
			form {width: 18%; float: left; padding-top: 10px; margin-right: 2%;}
			#audit_data {width: 80%; float: left;}
			ul {margin: 10px 5px;}
			li {list-style-type: none; padding: 2px;}
			h1, h2 {font-family: arial, verdana; font-size: 18px; color: #333; font-weight: normal; border-bottom: 1px solid #ccc; padding: 10px 0; margin-bottom: 10px;}
			h2 {font-size: 14px;}
			
			input[name="date"] {margin: 5px 0;border: 1px solid #999; padding: 2px;}
			input[type="checkbox"] {margin-right: 5px;}
			
			.detailed_time {display: none;}
		</style>
		
		<link rel="stylesheet" type="text/css" href="<?php echo EXTERNAL; ?>/js/ui/css/ui-lightness/jquery-ui-1.8.4.custom.css">
		<!--<link href='http://fonts.googleapis.com/css?family=Ubuntu' rel='stylesheet' type='text/css'>-->
		<script src='<?php echo EXTERNAL; ?>/js/jquery-1.7.2.min.js'></script>
		<script src='<?php echo EXTERNAL; ?>/js/ui/jquery-ui-1.8.4.custom.min.js'></script>
		<script type="text/javascript" language="javascript">
			$(document).ready(function(){
				$(".datepicker").datepicker({
					dateFormat: "<?php echo $jquery_format; ?>" , 
				});
				
				$(".filter").change(function(){
					$("li").show();
					$(".filter:not(':checked')").each(function(){
						$("li."+$(this).val()).hide();
					})
				});
				$(".check_all").change(function(){
					$("."+$(this).attr("data-type")).attr('checked', $(this).is(":checked")).trigger("change")
				});
				
				$(".show_parameters").change(function(){
					if($(this).is(":checked"))
						$(".parameters").show();
					else
						$(".parameters").hide();
				});
				$(".show_detailed_time").change(function(){
					if($(this).is(":checked"))
						$(".detailed_time").show();
					else
						$(".detailed_time").hide();
				});
			});
		</script>
	</head>
	<body>
		<form>
			<input name="date" type="text" class="datepicker" placeholder="date" value="<?php echo G('date'); ?>"/>
			<input name="submit" value="submit" type="submit"/>
			<br />
			<h2>Settings</h2>
			<ul>
				<li><input type="checkbox" class="show_detailed_time" value="show_detailed_time"/>Show detailed time</li>
				<li><input type="checkbox" class="show_parameters" value="show_parameters"/>Show Parameters</li>
			</ul>
			<h2>Users</h2>
			<?php if(count($users)) { ?>
			<ul>
			<li><input type="checkbox" class="check_all" data-type="user_filter" value="<?php echo $v; ?>" checked="checked"/>All</li>
			<?php foreach($users as $k => $v) { ?>
			<li><input type="checkbox" class="filter user_filter" value="<?php echo $k; ?>" checked="checked"/><?php echo $v; ?></li>
			<?php } ?>
			</ul>
			<?php } ?>
			<h2>Modules</h2>
			<?php if(count($controllers)) { ?>
			<ul>
			<li><input type="checkbox" class="check_all" data-type="controller_filter" value="<?php echo $v; ?>" checked="checked"/>All</li>
			<?php foreach($controllers as $k => $v) { ?>
			<li><input type="checkbox" class="filter controller_filter" value="<?php echo $v; ?>" checked="checked"/><?php echo $v; ?></li>
			<?php } ?>
			</ul>
			<?php } ?>
			<h2>Methods</h2>
			<?php if(count($methods)) { ?>
			<ul>
			<li><input type="checkbox" class="check_all" data-type="method_filter" value="<?php echo $v; ?>" checked="checked"/>All</li>
			<?php foreach($methods as $k => $v) { ?>
			<input type="checkbox" class="filter method_filter" value="<?php echo $v; ?>" checked="checked"/><?php echo $v; ?><br />
			<?php } ?>
			</ul>
			<?php } ?>
		</form>
		<div id="audit_data">
			<h1>Daily progress <a href="">Repayment Deletes</a></h1>
			<?php echo $data; ?>
		</div>
</html>
