<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<menu>

	<?php 



	if(get_option('online_application_365')) { ?>
      
	 	<li1 link="oapp/online_applications_365_credit" title="Apply" >
	 	</li1>
		
   	<?php } ?>

   	<?php

	if(get_option('online_application_bugis')) { ?>
      
	 	<li1 link="oapp/online_applications_bugis" title="Apply" >
       		
   		</li1>
		
   	<?php } ?>
	

	<?php 

	if(get_option('online_application_a1_credit')) { ?>
      
	 	<li1 link="oapp/online_applications_a1_credit" title="Apply" >
	</li1>
		
   	<?php } ?>

   	<?php

	if(get_option('online_applications_gm')) { ?>
      
	 	<li1 link="oapp/online_applications_gm" title="Apply" >

	</li1>
		
   	<?php } ?>
	

	

	<?php 

	if(get_option('online_application_fortune')) { ?>
      
	 	<li1 link="oapp/online_applications_fortune_credit" title="Apply" >
	 	</li1>

	 <?php } ?>


	<?php 


	if(get_option('fast_money_online_application')) { ?>
      
	 	<li1 link="online_application_fastmoney" title="Online Application [My Info]" >

       		
   		</li1>
		
   	<?php } ?>

	<?php 

	if(get_option('online_application_apc')) { ?>
      
	 	<li1 link="oapp/advance_planners_online_application" title="Apply" >
       		
   		</li1>
		
   	<?php } ?>
	
	<?php 

	if(get_option('include_online_application')) { ?>
      
		 <li1 link="oapp/advance_cash_online_application" title="Apply" >
       		
   		</li1>
		
       <?php } ?>
    <?php if(get_option('online_application_cap')) { ?>
       <li1 link="oapp/first_capital_online_application" title="Online Application" >
       		<ul2>
       			<li2 link="oapps/queue" title="QMS"></li2>
       		</ul2>
   		</li1>
       <?php } ?>   

	<?php if(get_option('enable_mlcb_integration')) { ?>
	<li1 link="#" title="MLCB">
		<ul2>
			<li2 link="mlcb_application" title="1. Application Form"></li2>
			<li2 link="application_june/giveloan_oct2015" title="2. New Give Loan"></li2>
			<?php if(get_option("enable_old_disb_form")) { ?>
			<li2 link="application_june/giveloan" title="Give Loan"></li2>
			<li2 link="application/add" title="Loan Disbursement"></li2>
			<?php } ?>
			<!-- <li2 link="interview" /> -->
		</ul2>
	</li1>
	<?php } else { ?>
	<li1 link="application_june/giveloan_oct2015" title="New Invoice">
		<ul2>
			<!-- <li2 link="application_june/giveloan?regs=oct2015" title="New Give Loan"></li2> -->
			<?php if(get_option("enable_old_disb_form")) { ?>
			<li2 link="application_june/giveloan" title="Give Loan"></li2>
			<li2 link="application/add" title="Loan Disbursement"></li2>
			<?php } ?>
			<!-- <li2 link="interview" /> -->
		</ul2>
	</li1>
	<?php } ?>
	<li1 link="payment_due/cache_payment_due" title="Collect Money" />
	<li1 link="#" title="Records">
		<ul2>
			<!-- <li2 link="application" title="Application View"></li2> -->
			<li2 link="inventory" title="Inventory View"></li2>
			<li2 link="repayment" title="Repayment View"></li2>
			<?php  if(get_option('enable_rebate')){ ?>
			<li2 link="rebate12l" title="Rebate View"></li2>
			<?php  } ?>
			<?php  if(get_option("enable_pmft_updated_list")) { ?>
			<li2 link="application/pmft_updated_list" title="PMFT Updated List"></li2>
			<?php  } ?>
			<?php if(get_option("enable_payment_schedule_view")) { ?>
			<li2 link="payment_schedule"></li2>
			<?php } ?>
			<?php if(get_option("enable_follow_up_view")) { ?>
			<li2 link="follow_up" title="Follow Up"></li2>
			<?php } ?>
			<li2 link="demand_letter"/>
			<?php if(get_option("enable_hr_letter") || get_option("enable_lawyer_letter")  || get_option("enable_caveat_letter") ) { ?>
			<li2 link="#" title="Letters">
				<ul3>
					<?php if(get_option("enable_hr_letter")) { ?>
						<li3 link="hr_letter"/>
					<?php } ?>
					<?php if(get_option("enable_lawyer_letter")) { ?>
					<li3 link="lawyer_letter"/>
					<?php } ?>
					<!-- <li3 link="discharge_letter"/> -->
					<?php if(get_option("enable_caveat_letter")) { ?>
					<li3 link="caveat_letter"/>
					<?php } ?>
				</ul3>
			</li2>
			<?php } ?>
			<li2 link="#" title="Email Queue">
				<ul3>
					<li3 link="soa_queue_email" title="SOA"/>
					<li3 link="repayment_mail_log" title="Repayment"/>
				</ul3>
			</li2>
			
			<!-- <li2 link="email_template" title="Email Template"/> -->
			<li2 link="#" title="SMS">
				<ul3>
					<li3 link="sms_payment_due_report"></li3>
					<li3 link="sms_closed_loan"></li3>
					<li3 link="sms_log" title="SMS Logs"></li3>
					<li3 link="sms_template" ></li3>
				</ul3>
			</li2>
			
		</ul2>
	</li1>
	<?php if(get_option("enable_sms_chat")) { ?>
	<li1 link="smschat" title="SMSChat"></li1>
	<?php } ?>
	<?php 
		$ac = load_class('access');
		// Show Management menu for admin users or users with reports permission
		if(is_admin() || is_root() || $ac->get_permission("reports", "index")) { 
	?>
	<li1 link="#" title="Management">
		<ul2>
			<li2 link="reports" title="Reports"/>
			<li2 link="#" title="Transactions">
				<ul3>
					<li3 link="receipt"></li3>
					<li3 link="payment"></li3>
					<li3 link="book_transfer"></li3>
					<li3 link="account_transfer"></li3>
					<li3 link="bad_debt_recovery"></li3>
				</ul3>
			</li2>
			<li2 link="#" title="Audit">
				<ul3>
					<li3 link="diagnose" title="Diagnostics"/>
					<li3 link="audit_report/user_footprint" title="Today's Progress"/>
					<li3 link="bank_review" title="Bank Review"/>
					<li3 link="mlcb_log" title="MLCB Log"/>
				</ul3>
			</li2>
			<li2 link="#" title="Masters">
				<ul3>
					<li3 link="borrower" title="Customer"/>
					<li3 link="rejected_borrower" title="Rejected Customer"/>
				<?php		
				if(get_option("lender_name") !='FAST MONEY PTE. LTD.'){  ?>
					<li3 link="online_application"/>
				<?php } ?>
				
					<li3 link="agent"/>
					<li3 link="debt_collector"/>
					<!-- <li3 link="loan_type"/> -->
					<!-- <li3 link="loan_purpose"/> -->
					<li3 link="loan_plan"/>
					<li3 link="book"/>
					<li3 link="ledger"/>
					<li3 link="blacklist_reason"/>
					<li3 link="consolidate" title="Consolidation List"/>
					<li3 link="corporate_borrower" title="Corporate Customer"/>
					<!-- <li3 link="giro"  title="Giro Upload"/> -->
					<?php if(get_option('online_application_cap')) { ?>
						<li3 link="qms_counter" title="Counter List"></li3>
					<?php } ?>
					<?php if(get_option("show_branch_selection")) { ?>
						<li3 link="branch"/>
					<?php } ?>
					<?php if(get_option("enable_qiannow_system")) { ?>
						<li3 link="referral"/>
						<li3 link="source_of_fund"/>
					<?php } ?>

					<li3 link="remarks"/>
					<!-- <li3 link="recommending_officer"/>
					<li3 link="approving_officer "/>
					<li3 link="customer_type"/> -->
						
					
					<!-- <li3 link="payment_type" /> -->
					<!-- <li3 link="dp_view"/> -->
				</ul3>
			</li2>
		</ul2>
	</li1>
	<?php } ?>
	<!-- <li1 link="application/showalltickets" title="Support" /> -->
	<li1 link="setting" title="Admin">
		<ul2>
			<!-- <li2 link="page/index" title="Generic Dashboard" /> -->
			<li2 link="deployment/deploy" title="Deployment" />
			<li2 link="db/backup" title="Backup Database" />
			<li2 link="borrower/backup_images" title="Backup Customer Images" />
			<li2 link="#" title="User &amp; Security" >
				<ul3>
					<!--<li3 link='vt_designation' title='Designations' />-->
					<li3 link='role' title='Manage Roles' />
					<li3 link='user' title="Manage Users" />
					
					<?php
					
					if(get_option('enable_ip_authentication') == 1 || true) //true added because the admin needs to enter his IP first before enabling the IP authentication
					{
						echo "<li3 link='allowed_ip' title='Allowed IP' />";
					}
					?>
					
				</ul3>
			</li2>
			
			<li2 link='dashlet' />
			<!-- <li2 link="dashboard" title="Dashboard">
				<ul3>
					<li3 link='dashboard_perm' title='Dashboard Permissions' />
					<li3 link='dashboard' />
					<li3 link='dashlet' />
				</ul3>
			</li2> -->
					
			<li2 link="analytics/clear_cache" title="Clear Server Cache" />
			<li2 link="#" title="Email Settings" >
				<ul3>
					<li3 link="smtp_server" />
					<li3 link="email_profile" />
				</ul3>
			</li2>
			
			<li2 link="setting" title="Settings" />
			<li2 link="dashboard_notification" title="Dash Notification" />

			
		</ul2>
	</li1>
	<li1 link="authentication/logout" title="Logout" />
</menu>