<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<menu>
	<li1 link="#" title="Loans">
		<ul2>
			<?php
			if(get_option("enable_old_disb_form"))
			echo "<li2 link=\"application/add\" title=\"Loan Disbursement\"></li2>";
			?>
			<li2 link="application_june/add" title="Loan Disbursement(June)"></li2>
			<li2 link="application_june/giveloan" title="Loan Disbursement(New)"></li2>
			<li2 link="application" title="Application View"></li2>
			<li2 link="repayment" addlink="repayment/add"></li2>
			<li2 link="payment_schedule"></li2>
			<li2 link="follow_up" title="Follow Up" addlink="follow_up/add"></li2>
		</ul2>
	</li1>
	<li1 link="interview" />
	<li1 link="#" title="Transactions">
		<ul2>
			<li2 link="receipt" addlink="receipt/add"></li2>
			<li2 link="payment" addlink="payment/add"></li2>
			<li2 link="book_transfer" addlink="book_transfer/add"></li2>
			<li2 link="account_transfer" addlink="account_transfer/add"></li2>
		</ul2>
	</li1>
	<li1 link="#" title="SMS">
		<ul2>
			<li2 link="sms_payment_due_report"></li2>
			<li2 link="sms_closed_loan"></li2>
			<li2 link="sms_log" title="SMS Logs"></li2>
			<!--<li2 link="sms_payment_due"></li2>-->
			<li2 link="sms_template" ></li2>
		</ul2>
	</li1>
	<!--<li1 link="debt_collection" title="Debt Collection"/>-->
	<li1 link="#" title="Letters">
		<ul2>
			<li2 link="demand_letter"/>
			<li2 link="hr_letter"/>
			<li2 link="discharge_letter"/>
			<li2 link="caveat_letter"/>
			<!--<li2 link="giro_form"/>-->
		</ul2>
	</li1>
	<!-- <li1 link="calculator/add" title="Calculator"/> -->
	<li1 link="#" title="Audit">
		<ul2>
			<li2 link="diagnose" title="Diagnostics"/>
			<li2 link="audit_report/user_footprint" title="Today's Progress"/>
			<li2 link="bank_review" title="Bank Review"/>
		</ul2>
	</li1>
	<li1 link="reports" title="Reports"/>
	<li1 link="#" title="Masters">
		<box>
			<section title="Loan">
				<li2 link="borrower"/>
				<li2 link="rejected_borrower"/>
				<li2 link="agent"/>
				<li2 link="debt_collector"/>
				<li2 link="loan_type"/>
				<li2 link="loan_purpose"/>
				<li2 link="loan_plan"/>
				<!--<li2 link="action_code"/>-->
				<li2 link="book"></li2>
				<li2 link="ledger"></li2>
				<li2 link="blacklist_reason"></li2>
				<li2 link="consolidate" title="Consolidation List"></li2>
				<li2 link="corporate_borrower"></li2>
			</section>
			<section title="Transactions">
				<li2 link="payment_type" />
			</section>
			<section title="PBX">
				<li2 link="pbx" />
				<li2 link="pbx_log"/>
			</section>
			<!--<section title="API">
				<li2 link="external_connection" />
			</section>-->
			<section title="DP Credit">
				<li2 link="dp_view"/>
			</section>
		</box>
	</li1>
</menu>