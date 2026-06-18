<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<menu>
	<li1 link="application_june/giveloan" title="Give Loan">
		<ul2>
			<?php if(get_option("enable_old_disb_form")) { ?>
			<li2 link="application/add" title="Loan Disbursement"></li2>
			<?php } ?>
			<li2 link="interview" />
		</ul2>
	</li1>
	<li1 link="payment_due/cache_payment_due" title="Collect Money" />
	<li1 link="#" title="Records">
		<ul2>
			<li2 link="#" title="Letters">
				<ul3>
					<li3 link="demand_letter"/>
					<li3 link="hr_letter"/>
					<li3 link="discharge_letter"/>
					<li3 link="caveat_letter"/>
				</ul3>
			</li2>
			<li2 link="application" title="Loan View"></li2>
			<li2 link="repayment" title="Repayment View"></li2>
			<?php if(get_option("enable_payment_schedule_view")) { ?>
			<li2 link="payment_schedule"></li2>
			<?php } ?>
			<?php if(get_option("enable_follow_up_view")) { ?>
			<li2 link="follow_up" title="Follow Up"></li2>
			<?php } ?>
		</ul2>
	</li1>
	<li1 link="#" title="Management">
		<ul2>
			<li2 link="reports" title="Reports"/>
			<li2 link="#" title="Transactions">
				<ul3>
					<li3 link="receipt" addlink="receipt/add"></li3>
					<li3 link="payment" addlink="payment/add"></li3>
					<li3 link="book_transfer" addlink="book_transfer/add"></li3>
				</ul3>
			</li2>
			<li2 link="#" title="Audit">
				<ul3>
					<li3 link="diagnose" title="Diagnostics"/>
					<li3 link="audit_report/user_footprint" title="Today's Progress"/>
					<li3 link="bank_review" title="Bank Review"/>
				</ul3>
			</li2>
			<li2 link="#" title="Masters">
				<ul3>
					<li3 link="borrower" title="Customer"/>
					<li3 link="rejected_borrower" title="Rejected Customer"/>
					<li3 link="agent"/>
					<li3 link="debt_collector"/>
					<li3 link="loan_type"/>
					<li3 link="loan_purpose"/>
					<li3 link="loan_plan"/>
					<li3 link="book"/>
					<li3 link="ledger"/>
					<li3 link="blacklist_reason"/>
					<li3 link="consolidate" title="Consolidation List"/>
					<li3 link="corporate_borrower" title="Corporate Customer"/>
					<li3 link="payment_type" />
					<li3 link="dp_view"/>
					<?php if(get_option("show_branch_selection")) { ?>
					<li3 link="branch"/>
					<?php } ?>
				</ul3>
			</li2>
		</ul2>
	</li1>
	<li1 link="#" title="Admin">
		<ul2>
			<li2 link="page/index" title="Generic Dashboard" />
			<li2 link="#" title="Database" >
				<ul3>
					<li3 link="db/backup" title="Backup Database" />
					<li3 link="db/restore" title="Restore Database" />
				</ul3>
			</li2>
			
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
			
			<li2 link="dashboard" title="Dashboard">
				<ul3>
					<li3 link='dashboard_perm' title='Dashboard Permissions' />
					<li3 link='dashboard' />
					<li3 link='dashlet'  />
				</ul3>
			</li2>
					
			<li2 link="analytics/clear_cache" title="Clear Server Cache" />
			<li2 link="#" title="Email Settings" >
				<ul3>
					<li3 link="smtp_server" />
					<li3 link="email_profile" />
				</ul3>
			</li2>
			
			<li2 link="setting" title="Settings" />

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
</menu>