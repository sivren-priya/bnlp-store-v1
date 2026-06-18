<?php 
$date_format = get_option('date_input_format');
$php_date_format = str_replace("%", "", $date_format);
$current_date = date($php_date_format);
$current_year = date("Y");
$format = get_format_hint($date_format);
$jquery_format = str_replace('yy' , 'y' , $format);

ob_start();
?>

		<style scoped>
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
			.greentext, .redtext, .bluetext, .yellowtext, .pinktext, .orangetext {font-weight: bold;}
			
			.time, .detailed_time {color: #666;}
			
			form {width: 18%; float: left; padding-top: 10px; margin-right: 2%;}
			#audit_data {width: 80%; float: left;}
			ul {margin: 10px 5px;}
			li {list-style-type: none; padding: 5px;}
			h1, h2, .title {font-family: arial, verdana; font-size: 18px; color: #333; font-weight: normal; border-bottom: 1px solid #ccc; padding: 10px 0; margin-bottom: 10px;}
			.title {color: #999;}
			.title a {font-family: arial, verdana; font-size: 18px; color: #999; font-weight: normal;}
			.title a.active {color: #333;}
			h2 {font-size: 14px;}
			
			input[name="date"] {margin: 5px 0;border: 1px solid #999; padding: 2px;}
			input[type="checkbox"] {margin: 0 5px 0 0; vertical-align: bottom;}
			
			.detailed_time {display: none;}
			.after_office_hours .detailed_time, .repayment_deletes .detailed_time, .application_deletes .detailed_time, .application_edits .detailed_time, .repayment_edits .detailed_time {display: inline-block;}
		</style>
		<form>
			<?php if(!G('mode')) { ?>
			<input name="date" type="text" class="datepicker" placeholder="date" value="<?php echo G('date'); ?>"/>
			<input name="submit" value="submit" type="submit"/>
			<br />
			<?php } ?>
			<h2>Settings</h2>
			<ul>
				<li><input type="checkbox" class="show_detailed_time" value="show_detailed_time"/>Show detailed time</li>
				<li><input type="checkbox" class="show_parameters" value="show_parameters"/>Show Parameters</li>
			</ul>
		<?php if(!G('mode') || G('mode') == "data_log" || G('mode') == "after_office_hours") { ?>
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
			<li><input type="checkbox" class="filter method_filter" value="<?php echo $v; ?>" checked="checked"/><?php echo $v; ?></li>
			<?php } ?>
			</ul>
			<?php } ?>
			<?php } ?>
			<h2>Generate audit report</h2>
			<ul>
				<li><a href="<?php echo site_url('patch/generate_audit_report'); ?>" target="_blank">Generate audit report</a></li>
				<li><a href="<?php echo site_url('patch/generate_audit_report/application_june/edit'); ?>" target="_blank">Loan edits</a></li>
				<li><a href="<?php echo site_url('patch/generate_audit_report/application_june/giveloan'); ?>" target="_blank">Giveloans</a></li>
				<li><a href="<?php echo site_url('patch/generate_audit_report/application_june/add'); ?>" target="_blank">Loan adds</a></li>
				<li><a href="<?php echo site_url('patch/generate_audit_report/repayment/add'); ?>" target="_blank">Repayment adds</a></li>
				<li><a href="<?php echo site_url('patch/generate_audit_report/repayment/edit'); ?>" target="_blank">Repayment edits</a></li>
				<li><a href="<?php echo site_url('patch/generate_audit_report/payment_due/create_repayment'); ?>" target="_blank">CMR Repayment adds</a></li>
				<li><a href="<?php echo site_url('patch/generate_audit_report/payment_due/edit_repayment'); ?>" target="_blank">CMR Repayment edits</a></li>
				<li><a href="<?php echo site_url('patch/generate_audit_report/payment_due/create_followup'); ?>" target="_blank">CMR Followup adds</a></li>
			</ul>
			<h2>Archive</h2>
			<ul>
				<li><a href="<?php echo site_url('audit_report/archive'); ?>" onclick="return confirm('Are you sure to archive log data?\n\nThis process may take time and system respond slow for some time.\n\n Always run this command after office hour.');">Archive audit log data</a></li>
			</ul>
		</form>
		<div id="audit_data" class="<?php echo G('mode'); ?>">
			<div class="title">
				<a href="index.php/audit_report/user_footprint" class="<?php if(!G('mode')) echo 'active'; ?>">Daily progress</a> / 
				<a href="index.php/audit_report/user_footprint?mode=data_log" class="<?php if(G('mode') == 'data_log') echo 'active'; ?>">Data Log</a> / 
				<a href="index.php/audit_report/user_footprint?mode=repayment_deletes" class="<?php if(G('mode') == 'repayment_deletes') echo 'active'; ?>">Repayment Deletes</a> / 
				<a href="index.php/audit_report/user_footprint?mode=application_deletes" class="<?php if(G('mode') == 'application_deletes') echo 'active'; ?>">Loan Deletes</a> / 
				<a href="index.php/audit_report/user_footprint?mode=after_office_hours" class="<?php if(G('mode') == 'after_office_hours') echo 'active'; ?>">After Office Hours</a> / 
				<a href="index.php/audit_report/user_footprint?mode=application_edits" class="<?php if(G('mode') == 'application_edits') echo 'active'; ?>">Loan Edits</a> / 
				<a href="index.php/audit_report/user_footprint?mode=repayment_edits" class="<?php if(G('mode') == 'repayment_edits') echo 'active'; ?>">Repayment Edits</a>
			</div>
			<?php echo $data; ?>
		</div>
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


<?php
$content = ob_get_clean( );
$data = array('title' => $title , 'content' => $content);

$this->load->view('basic' , $data);
?>