<?php

$content = <<<EOF
	<!--<h2>$title</h2>-->
	<form action="" method="POST">
		<div class='horizontal_form input_section'>
			<div class='horizontal_block'>
				<div class="tabbed_pages">
					<ul id="input_page_h">
						<li class="active">Customer 1</li>
						<li>Customer 2</li>
						<li>Corporate Customer</li>
					</ul>
					<div id="input_box">
						<div class="input_page">$borrower_form_1</div>
						<div class="input_page" style="display:none;">$borrower_form_2</div>
						<div class="input_page" style="display:none;">$corporate_borrower_form_1</div>
					</div>
				</div>
				<div class="tabbed_pages">
					<ul id="input_page_h">
						<li class="active">Surety 1</li>
						<li>Surety 2</li>
					</ul>
					<div id="input_box">
						<div class="input_page">$surety_form_1</div>
						<div class="input_page" style="display:none;">$surety_form_2</div>
					</div>
				</div>
			</div>
			<div class='horizontal_block'>
				<div class="tabbed_pages">
					<ul id="input_page_h">
						<li class="active">Application</li>
					</ul>
					<div id="input_box">
						<div class="input_page">$application_form_1</div>
					</div>
				</div>
				<div class="tabbed_pages">
					<ul id="input_page_h">
						<li class="active">Disbursement</li>
					</ul>
					<div id="input_box">
						<div class="input_page">$disbursement_form_1</div>
					</div>
				</div>
			</div>
			<div class='horizontal_block'>
				<div class="tabbed_pages">
					<ul id="input_page_h">
						<li class="active">Loan Plan</li>
					</ul>
					<div id="input_box">
						<div class="input_page">$loan_plan_form_1</div>
					</div>
				</div>
				<div class="tabbed_pages">
					<ul id="input_page_h">
						<li class="active">Payment Schedule</li>
					</ul>
					<div id="input_box">
						<div class="input_page">$payment_schedule_form_1</div>
					</div>
				</div>
			</div>
		</div>
		<div class="go">
			Fields marked as * are mandatory<br />
			<!--<input type="submit" name="submit_save_stay" value="Save" class="save">-->
			<input type="submit" name="submit_save_new" value="Save" class="save">
			<input type="submit" name="submit_save_back" value="Save+Print" class="save">
			<input type="reset" value="Clear" class="clear"/>
		</div>
	</form>
EOF;

$data = array('title' => $title , 'content' => $content);

$this->load->view('basic' , $data);

?>
