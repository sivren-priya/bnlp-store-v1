<?php
$date_format = get_option('date_input_format');
$php_date_format = str_replace("%", "", $date_format);
$current_date = date($php_date_format);
$current_year = date("Y");
$format = get_format_hint($date_format);
$jquery_format = str_replace('yy' , 'y' , $format);


$country_hash = $this->db->get_hash("SELECT id, name FROM countries WHERE name != 'Singapore Permanent Resident'");
$borrower1_countries = drop_down_a("borrower1_country_id", $country_hash, $_POST['borrower1_country_id'], true);

$country_of_birth_hash = $this->db->get_hash("SELECT id, country FROM countries WHERE name != 'Singapore Permanent Resident'");


$country_of_birth = drop_down_a("borrower1_country_of_birth", $country_of_birth_hash, $_POST['borrower1_country_of_birth'], true);

$borrower1_countries = drop_down_a("borrower1_country_id", $country_hash, $_POST['borrower1_country_id'], true);
$surety1_countries = drop_down_a("surety1_country_id", $country_hash, $_POST['surety1_country_id'], true);

$id_type_hash = $this->db->get_hash("SELECT id, name FROM identification_types WHERE name != 'Visit Pass'");
$borrower1_identification_types = drop_down_a("borrower1_identification_type_id", $id_type_hash, $_POST['borrower1_identification_type_id'], true);
$surety1_identification_types = drop_down_a("surety1_identification_type_id", $id_type_hash, $_POST['surety1_identification_type_id'], true);

$marital_status_hash = array('Single' => 'Single', 'Married' => 'Married', 'Other' => 'Other',
'Widowed' => 'Widowed', 'Divorced' => 'Divorced');
$borrower1_marital_status = drop_down_a("borrower1_marital_status", $marital_status_hash, $_POST['borrower1_marital_status'], true);
$surety1_marital_status = drop_down_a("surety1_marital_status", $marital_status_hash, $_POST['surety1_marital_status'], true);

$gender_hash = array('Male' => 'Male', 'Female' => 'Female');
$borrower1_gender = drop_down_a("borrower1_gender", $gender_hash, $_POST['borrower1_gender'], true);
$surety1_gender = drop_down_a("surety1_gender", $gender_hash, $_POST['surety1_gender'], true);

$home_status_hash = array('Owned and fully paid' => 'Owned and fully paid', 'Owned and mortgaged' => 'Owned and mortgaged', 'Family/Relatives' => 'Family/Relatives', 'Rental' => 'Rental');
$borrower1_home_status = drop_down_a("borrower1_home_status", $home_status_hash, $_POST['borrower1_home_status'], true);
$surety1_home_status = drop_down_a("surety1_home_status", $home_status_hash, $_POST['surety1_home_status'], true);

$customer_source_hash = array('Internet' => 'Internet', 'Walk in' => 'Walk in', 'Referral' => 'Referral');
$customer_source = drop_down_a("customer_source", $customer_source_hash, $_POST['customer_source'], true);

$reloan_hash = array('1' => 'Yes', '0' => 'No');
$reloan = drop_down_a("reloan", $reloan_hash, $_POST['reloan']);

$ref_count = max(count($_POST['reference_name']), 5);
$ref_relations = $_POST['reference_relation'];
if(!$ref_relations[0]) $ref_relations[0] = "Immediate Superior";
if(!$ref_relations[1]) $ref_relations[1] = "Next of Kins";
if(!$ref_relations[2]) $ref_relations[2] = "Next of Kins";
if(!$ref_relations[3]) $ref_relations[3] = "Colleague or Friend";
if(!$ref_relations[4]) $ref_relations[4] = "Colleague or Friend";

?>
<?php $this->load->view('doctype'); ?>
<head>
	<title>Online Application Form</title>
	<?php $this->load->view('includes'); 
	?>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
	<style type="text/css">
		.content h3 {padding: 5px; background: #333; color: white; margin: 0; line-height: 1; text-align: center;}
		h2 {border-bottom: none; padding-bottom: 5px; text-align: center; color: black; font-weight: bold;}
		.required {color: #a00;}
		.fi-subhead {text-align: center;}
		#wrapper {width: 100%; min-width: 0;}
		.agreeterms{width:100%;font-size:14px;line-height:2em}
		#borrower1_stay_address_years,#borrower1_stay_address_month,#borrower1_work_location_years,#borrower1_work_location_month{width:30% !important;}

		.col{
			padding: 5px;
		}
	</style>
</head>
<body>

<?php //$this->load->view('header' , array() , false , true); ?>

<div id="wrapper">
	
	<?php 
		//The top red menu
		//$this->load->view('topmenu'); 
		//print_r($_POST);
	?>
	
	<br /><br /><br /><br /><br />
	<div id="session_message"><?php echo $this->message->get_session_messages(); ?></div>
	<h1>Loan Application Form</h1>
	<div class="content" id="class_<?php echo $this->class_name; ?>_content">
		<form method="POST" class="oapp_form" enctype="multipart/form-data">
			<input type="hidden" id="edit_id" name="edit_id" value="<?php echo $_REQUEST['id']; ?>" />
			<table class="normal">
				<tr>
					<th class="required">Date</th>
					<td><input type="text" name="date" class="datepicker" value="<?php echo $_POST['date'] ? $_POST['date']:$current_date;?>"/></td>
					<th class="required">Loan Amount</th>
					<td><input type="text" name="amount" value="<?php echo $_POST['amount']; ?>"/></td>
				</tr>
				<tr>
					<th class="required">How did you get to know us?</th>
					<td><?php echo $customer_source; ?></td>
					<th>Reloan?</th>
					<td><?php echo $reloan; ?></td>
				</tr>
				<tr><td colspan="4"><h2>Customer Details</h2></td></tr>
				<tr><td colspan="4"><h3>Personal Particulars</h3></td></tr>
				<tr>
					<th class="required">NRIC / FIN</th>
					<td><input type="text" name="borrower1_uid" id="borrower1_uid" value="<?php echo $_POST['borrower1_uid']; ?>"/><button class="oapp_uid_search_button">Search</button></td>

					<th class="required">ID Type</th>
					<td><?php echo $borrower1_identification_types; ?></td>
					
				</tr>
				<tr>
					<th class="required">Full Name</th>
					<td><input type="text" name="borrower1_name" id="borrower1_name" value="<?php echo $_POST['borrower1_name']; ?>"/></td>
					
					<th class="required">Nationality</th>
					<td><?php echo $borrower1_countries; ?></td>
				</tr>
				<tr>
					<th class="required">Sex</th>
					<td><?php echo $borrower1_gender; ?></td>

					<th class="required">Date Of Birth</th>
					<td><input type="text" name="borrower1_dob" id="borrower1_dob" class="datepicker" data-format="<?php echo $jquery_format; ?>" value="<?php echo $_POST['borrower1_dob']; ?>"/></td>

					
				</tr>
				<tr>
					<th>Email</th>
					<td><input type="text" name="borrower1_email" id="borrower1_email" value="<?php echo $_POST['borrower1_email']; ?>"/></td>
					<th class="required">Marital Status</th>
					<td><?php echo $borrower1_marital_status; ?></td>
				</tr>

				
				<tr>
					<th class="required">Mobile Number</th>
					<td><input type="text" name="borrower1_hand_phone" id="borrower1_hand_phone" value="<?php echo $_POST['borrower1_hand_phone']; ?>"/></td>
					<th>SMS Phone No</th>
					<td><input type="text" name="borrower1_sms_phone" id="borrower1_sms_phone" value="<?php echo $_POST['borrower1_sms_phone']; ?>"/></td>
				</tr>


				<tr>
					<th class="required">Race</th>
					<td><input type="text" name="borrower1_race" id="borrower1_race" value="<?php echo $_POST['borrower1_race']; ?>"/></td>
					<th class="required">Country of Birth</th>
					<td><?php echo $country_of_birth; ?></td>
				</tr>

				<tr>
					<th class="required">Residential Status</th>
					<td><input type="text" name="borrower1_residential_status" id="borrower1_residential_status"  value="<?php echo $_POST['borrower1_residential_status']; ?>"/></td>
				</tr>

				<tr>
					<th class="required">Pass Type</th>
					<td><input type="text" name="borrower1_pass_type" id="borrower1_pass_type" value="<?php echo $_POST['borrower1_pass_type']; ?>"/></td>
					<th class="required">Pass Status</th>
					<td>
						<input type="text" name="borrower1_pass_status" id="borrower1_pass_status" value="<?php echo $_POST['borrower1_pass_status']; ?>"/>
					</td>
				</tr>

				<tr>
					<th class="required">Pass Expiry Date</th>
					<td><input type="text" name="borrower1_pass_expiry_date" id="borrower1_pass_expiry_date" class="datepicker" data-format="<?php echo $jquery_format; ?>" value="<?php echo $_POST['borrower1_pass_expiry_date']; ?>"/></td>
					<!--<th>Pass Status</th>
					<td>
						<input type="text" name="borrower1_pass_status" id="borrower1_pass_status" value="<?php echo $_POST['borrower1_pass_status']; ?>"/>
					</td> -->
				</tr>


				<tr><td colspan="4"><h3>Residence</h3></td></tr>
				<tr>
					<th class="required">Registered Address</th>
					<td><textarea name="borrower1_address1" id="borrower1_address1" style="height: 100px;"><?php echo $_POST['borrower1_address1']; ?></textarea></td>
					<th>Home status</th>
					<td>
						<?php echo $borrower1_home_status; ?><br />
						Others <input type="text" name="borrower1_home_status_others" id="borrower1_home_status_others" value="<?php echo $_POST['borrower1_home_status_others']; ?>"/>
					</td>
				</tr>
				<tr>
					<th>Postal Code</th>
					<td><input type="text" name="borrower1_pincode" id="borrower1_pincode" value="<?php echo $_POST['borrower1_pincode']; ?>" size="10" maxlength="10" style="width:20% !important"/>

					<input type="button" name="posearch" id="posearch" class="btn btn-primary" 
                value="PO Search" onclick="residence_postalClick()" style="width: 20% !important" />

					</td>
					<!--<th>Home Phone No</th>
					<td><input type="text" name="borrower1_home_phone" id="borrower1_home_phone" value="<?php echo $_POST['borrower1_home_phone']; ?>"/></td> -->
				</tr>
				<tr>
					<!--<th>Length of Stay at Address</th>
					
					<td><b>Years</b><select name="borrower1_stay_address_years" id="borrower1_stay_address_years">
					<?php for($year = 0; $year <= 60; $year++) { ?>
					<option value="<?php echo $year ?>" <?php if($_POST['borrower1_stay_address_years'] == $year) { echo "selected='selected'"; } ?> ><?php echo $year ?></option>
					<?php }?>
					
					</select><b>Month</b>  <select name="borrower1_stay_address_month" id="borrower1_stay_address_month">
					<?php for($stay_month = 0; $stay_month <= 12; $stay_month++) { ?>
					<option value="<?php echo $stay_month ?>" <?php if($_POST['borrower1_stay_address_month'] == $stay_month) { echo "selected='selected'"; } ?> ><?php echo $stay_month ?></option>
					<?php }?>
					</select></td> -->
					<th>Number of Dependants</th>
					<td><input type="text" name="borrower1_dependants" id="borrower1_dependants" value="<?php echo $_POST['borrower1_dependants']; ?>"/></td>
				
				<!--	<input type="text" name="borrower1_pincode" id="borrower1_pincode" value="<?php echo $_POST['borrower1_pincode']; ?>"/></td><td><input type="text" name="borrower1_home_phone" id="borrower1_home_phone" value="<?php echo $_POST['borrower1_home_phone']; ?>"/></td>-->
				</tr>
				
				<tr><th>Residential Type</th><td>
					<select name="borrower1_residential_type" id="borrower1_residential_type"  >
						<option value=''>Select</option>
						<option value='Condominium' <?php if(!empty($_POST['borrower1_residential_type']) && $_POST['borrower1_residential_type'] == 'Condominium' ) { echo 'selected'; } ?> >Condominium</option>
						<option value='Apartments' <?php if(!empty($_POST['borrower1_residential_type']) && $_POST['borrower1_residential_type'] == 'Apartments' ) { echo 'selected'; } ?> >Apartments</option>
						<option value='Landed' <?php if(!empty($_POST['borrower1_residential_type']) && $_POST['borrower1_residential_type'] == 'Landed' ) { echo 'selected'; } ?> >Landed</option>
						<option value='Others'  <?php if(!empty($_POST['borrower1_residential_type']) && $_POST['borrower1_residential_type'] == 'Other' ) { echo 'selected'; } ?> >Other</option>
					</select>
				</td></tr>
				<!--<tr>
					<th class="required">Mailing Address</th>
					<td><textarea name="borrower1_mailing_address" id="borrower1_mailing_address" style="height: 100px;"><?php echo $_POST['borrower1_mailing_address']; ?></textarea></td>

					<th class="required">Billing Address</th>
					<td><textarea name="borrower1_billing_address" id="borrower1_billing_address" style="height: 100px;"><?php echo $_POST['borrower1_billing_address']; ?></textarea></td>
					
				</tr> -->

				<tr>
					<th class="required">Ownership of Private Residentail Property</th>
					<td><input type="text" name="borrower1_private_residential_property" id="borrower1_private_residential_property" value="<?php echo $_POST['borrower1_private_residential_property']; ?>"/></td>
					<th class="required">Type of HDB</th>
					<td><input type="text" name="borrower1_hdbtype" id="borrower1_hdbtype" value="<?php echo $_POST['borrower1_hdbtype']; ?>"/></td>
				</tr>

				<tr>
					<th class="required">Type of Housing</th>
					<td><input type="text" name="borrower1_housingtype" id="borrower1_housingtype" value="<?php echo $_POST['borrower1_housingtype']; ?>"/></td>
					<th class="required">HDB Ownership - Address</th>
					<td><input type="text" name="borrower1_hdbownership_address" id="borrower1_hdbownership_address" value="<?php echo $_POST['borrower1_hdbownership_address']; ?>"/></td>
				</tr>

				<tr>
					<th class="required">HDB Ownership - Type of HDB Dwelling</th>
					<td><input type="text" name="borrower1_hdbownership_hdbtype" id="borrower1_hdbownership_hdbtype" value="<?php echo $_POST['borrower1_hdbownership_hdbtype']; ?>"/></td>
					<th class="required">Vehicle Number</th>
					<td><input type="text" name="borrower1_vehicles_vehicleno" id="borrower1_vehicles_vehicleno" value="<?php echo $_POST['borrower1_vehicles_vehicleno']; ?>"/></td>
				</tr>

				<tr>
					<th class="required">HDB Ownership - Terms of Lease</th>
					<td><input type="text" name="borrower1_hdbownership_termoflease" id="borrower1_hdbownership_termoflease" value="<?php echo $_POST['borrower1_hdbownership_termoflease']; ?>"/></td>
					<th class="required">HDB Ownership - Lease Commencement Date</th>
					<td><input type="text" name="borrower1_hdbownership_leasecommencementdate" id="borrower1_hdbownership_leasecommencementdate" class="datepicker" data-format="<?php echo $jquery_format; ?>" value="<?php echo $_POST['borrower1_hdbownership_leasecommencementdate']; ?>"/></td>
				</tr>


				<tr><td colspan="4"><h3>Employment Details</h3></td></tr>
				<tr>
					<th>Name of employer</th>
					<td><input type="text" name="borrower1_company" id="borrower1_company" value="<?php echo $_POST['borrower1_company']; ?>"/></td>
					<th>Address</th>
					<td>
					<textarea name="borrower1_address2" id="borrower1_address2" style="height: 100px;"><?php echo $_POST['borrower1_address2']; ?></textarea>
					
					</td>
				</tr>
				
				<tr>
					<th>Work Phone No</th>
					<td><input type="text" name="borrower1_work_phone" id="borrower1_work_phone" value="<?php echo $_POST['borrower1_work_phone']; ?>"/></td>
					<th>Occupation</th>
					<td><input type="text" name="borrower1_designation" id="borrower1_designation" value="<?php echo $_POST['borrower1_designation']; ?>"/></td>
				</tr>
				<tr>
					<th>Length of Current Employment</th>
					
					<td><b>Years</b><select name="borrower1_work_location_years" id="borrower1_work_location_years">
					<?php for($work_year = 0; $work_year <= 60; $work_year++) { ?>
					<option value="<?php echo $work_year ?>" <?php if($_POST['borrower1_work_location_years'] == $work_year) { echo "selected='selected'"; } ?> ><?php echo $work_year ?></option>
					<?php }?>
					
					</select><b>Month</b>  <select id="borrower1_work_location_month" name="borrower1_work_location_month">
					<?php for($work_month = 0; $work_month <= 12; $work_month++) { ?>
					<option value="<?php echo $work_month ?>" <?php if($_POST['borrower1_work_location_month'] == $work_month) { echo "selected='selected'"; } ?> ><?php echo $work_month ?></option>
					<?php }?>
					</select></td>
					<!-- <th>Working hours</th>
					<td><input type="text" name="borrower1_work_hours" id="borrower1_work_hours" value="<?php echo $_POST['borrower1_work_hours']; ?>"/></td> -->
				
				<!--	<input type="text" name="borrower1_pincode" id="borrower1_pincode" value="<?php echo $_POST['borrower1_pincode']; ?>"/></td><td><input type="text" name="borrower1_home_phone" id="borrower1_home_phone" value="<?php echo $_POST['borrower1_home_phone']; ?>"/></td>-->
				</tr>

				<tr><td colspan="4"><h3>Site Office</h3></td></tr>
				<tr>
					<!--<th>Company</th>
					<td><input type="text" name="borrower1_site_company" id="borrower1_site_company" value="<?php echo $_POST['borrower1_site_company']; ?>"/></td> -->
					
					<th>Site Office Address</th>
					<td>
					<textarea name="borrower1_site_address" id="borrower1_site_address" style="height: 100px;"><?php echo $_POST['borrower1_site_address']; ?></textarea>
					</td>
				</tr>
				<tr>
					<th>Site Office Work Phone No</th>
					<td><input type="text" name="borrower1_site_phone" id="borrower1_site_phone" value="<?php echo $_POST['borrower1_site_phone']; ?>"/></td>
					<th></th>
					<td></td>
				</tr>

				<tr><td colspan="4"><h3>Financial Details</h3></td></tr>

				<tr>
					<th>Latest Month Income </th>
					<td> <input type="text" name="borrower1_monthly_income" id="borrower1_monthly_income" value="<?php echo $_POST['borrower1_monthly_income']; ?>"/> </td>
					<th>2nd Latest Month Income </th>
					<td> <input type="text" name="borrower1_2nd_monthly_income" id="borrower1_2nd_monthly_income" value="<?php echo $_POST['borrower1_2nd_monthly_income']; ?>"/></td>
				</tr>
				<tr>
					<th>3rd Latest Month Income </th>
					<td>  <input type="text" name="borrower1_3rd_monthly_income" id="borrower1_3rd_monthly_income" value="<?php echo $_POST['borrower1_3rd_monthly_income']; ?>"/></td>
					<th>Pay Day</th>
				<td><input type="text" name="borrower1_pay_day" id="borrower1_pay_day" value="<?php echo $_POST['borrower1_pay_day']; ?>"/></td>
				</tr>
				<!-- <tr>
					<th></th>
					<td></td>
					<th>Annual Income</th>
					<td><input type="text" name="borrower1_annual_income" id="borrower1_annual_income" value="<?php echo $_POST['borrower1_annual_income']; ?>"/></td>
				</tr> -->


				<tr>
					<!--<th>Monthly Salary</th>
				<td><input type="text" name="borrower1_month_salary" id="borrower1_month_salary" value="<?php echo $_POST['borrower1_pay_day']; ?>"/></td> -->
				
					<tr><th>Other Source(s) Of Income(if any)</th>
				<td><input type="text" name="borrower1_other_income" id="borrower1_other_income" value="<?php echo $_POST['borrower1_other_income']; ?>"/></td>
				
				
				</tr>

				<tr><td colspan="4"><h3>Income & CPF</h3></td></tr>

				<tr>
					<tr><th>CPF Contribution History (up to 15 months) </th>
				<td>
					   


				</td>


				
				
				</tr>
			</tr>
			<tr>

				<td colspan="8">
					<?php for($i = 1; $i <= 15; $i++) { ?>
					<div class="row">
						    <div class="col ">
						    	<input type="text" name="for_month[]" value="<?php echo $_POST['for_month'][$i-1]; ?>" placeholder="For Month" />
						    </div>
						    <div class="col ">
						    	<input type="text" name="paid_on[]" value="<?php echo $_POST['paid_on'][$i-1]; ?>" placeholder="Paid On" />
						    </div>
						    <div class="col"><input type="text" name="for_amount[]" value="<?php echo $_POST['for_amount'][$i-1]; ?>" placeholder="Amount ($)" /> </div>
						    <div class="col">
						    	<input type="text" name="emp_contribution[]" value="<?php echo $_POST['emp_contribution'][$i-1]; ?>" placeholder="Employer Contribution" />
						    </div>
					</div>
					<?php } ?>
				</td>


								
				
				
				
			<tr>
					<tr><th>Notice of Assessment (Detailed, Latest Year) </th>
				<td>
					Year Of Assessment : <input type="text" name="borrower1_year_of_assessment" id="borrower1_year_of_assessment"
					value="<?php echo $_POST['borrower1_year_of_assessment']; ?>">
				</td>
			
				</tr>
				<tr>
					<td>
						Type <input type="text" name="borrower1_type_value" id="borrower1_type_value"
						value="<?php echo $_POST['borrower1_type_value']; ?>">
					</td>
				</tr>
				<tr>
					<td>
						Assessable Income <input type="text" name="borrower1_assess_income" id="borrower1_assess_income"
						value="<?php echo $_POST['borrower1_assess_income']; ?>">
					</td>
				</tr>
				<tr><td> <strong> Income Breakdown </strong></td> </tr>

				<tr>
					<td>
						Employment <input type="text" name="borrower1_employment" id="borrower1_employment"
						value="<?php echo $_POST['borrower1_employment']; ?>">
					</td>
				</tr>

				<tr>
					<td>
						Trade <input type="text" name="borrower1_trade" id="borrower1_trade"
						value="<?php echo $_POST['borrower1_trade']; ?>">
					</td>
				</tr>

				<tr>
					<td>
						Rent <input type="text" name="borrower1_rent" id="borrower1_rent"
						value="<?php echo $_POST['borrower1_rent']; ?>">
					</td>
				</tr>
				<tr>
					<td>
						Interest <input type="text" name="borrower1_interest" id="borrower1_interest"
						value="<?php echo $_POST['borrower1_interest']; ?>">
					</td>
				</tr>
			</tr>


				
				<tr>
					<td colspan="4">
						<button type="button" class="add-surety">Add a Surety</button>
					</td>
				</tr>
				<tr class="surety-fields"><td colspan="4"><h2> Surety / Joint Customer (optional)</h2></td></tr>
				<tr class="surety-fields"><td colspan="4"><h3> Surety / Joint Customer Particulars</h3></td></tr>
				<tr class="surety-fields">
					<th>Full Name</th>
					<td><input type="text" name="surety1_name" id="surety1_name" value="<?php echo $_POST['surety1_name']; ?>"/></td>
					<th>Gender</th>
					<td><?php echo $surety1_gender; ?></td>
				</tr>
				<tr class="surety-fields">
					<th>Nationality</th>
					<td><?php echo $surety1_countries; ?></td>
					<th>DOB</th>
					<td><input type="text" name="surety1_dob" id="surety1_dob" class="datepicker" data-format="<?php echo $jquery_format; ?>" value="<?php echo $_POST['surety1_dob']; ?>"/></td>
				</tr>
				<tr class="surety-fields">
					<th>ID Number</th>
				
					<td><input type="text" name="surety1_uid" id="surety1_uid" value="<?php echo $_POST['surety1_uid']; ?>"/><button class="oapp_uid_search_button_surety">Search</button></td>
					<th>ID Type</th>
					<td><?php echo $surety1_identification_types; ?></td>
				</tr>
				<tr class="surety-fields">
					<th>Email</th>
					<td><input type="text" name="surety1_email" id="surety1_email" value="<?php echo $_POST['surety1_email']; ?>"/></td>
					<th>Marital Status</th>
					<td><?php echo $surety1_marital_status; ?></td>
				</tr>
				<tr class="surety-fields">
					<th>Bank Account No</th>
					<td><input type="text" name="surety1_bank_account_number" 
						id="surety1_bank_account_number" value="<?php echo $_POST['surety1_bank_account_number']; ?>"/></td>
					<!--<th>Annual Income</th>
					<td><input type="text" name="surety1_annual_income"
					id="surety1_annual_income" value="<?php echo $_POST['surety1_annual_income']; ?>"/></td> -->
					<th>Latest Month Income </th>
					<td> <input type="text" name="surety1_monthly_income" id="surety1_monthly_income" value="<?php echo $_POST['surety1_monthly_income']; ?>"/> </td>

				</tr>
				<tr class="surety-fields">
					
					<th>2nd Latest Month Income </th>
					<td> <input type="text" name="surety1_2nd_monthly_income" id="surety1_2nd_monthly_income" value="<?php echo $_POST['surety1_2nd_monthly_income']; ?>"/></td>
					<th>3rd Latest Month Income </th>
					<td>  <input type="text" name="surety1_3rd_monthly_income" id="surety1_3rd_monthly_income" value="<?php echo $_POST['surety1_3rd_monthly_income']; ?>"/></td>
				</tr>
				
				<!--<tr class="surety-fields">
					<th>Latest Month Income </th>
					<td> <input type="text" name="surety1_monthly_income" id="surety1_monthly_income" value="<?php echo $_POST['surety1_monthly_income']; ?>"/> </td>
					<th>2nd Latest Month Income </th>
					<td> <input type="text" name="surety1_2nd_monthly_income" id="surety1_2nd_monthly_income" value="<?php echo $_POST['surety1_2nd_monthly_income']; ?>"/></td>
				</tr>
				<tr class="surety-fields">
					<th>3rd Latest Month Income </th>
					<td>  <input type="text" name="surety1_3rd_monthly_income" id="surety1_3rd_monthly_income" value="<?php echo $_POST['surety1_3rd_monthly_income']; ?>"/></td>
				</tr> -->
				
				<tr class="surety-fields">
					<th>Hand Phone No</th>
					<td><input type="text" name="surety1_hand_phone" id="surety1_hand_phone" value="<?php echo $_POST['surety1_hand_phone']; ?>"/></td>
					<th>SMS Phone No</th>
					<td><input type="text" name="surety1_sms_phone" id="surety1_sms_phone" value="<?php echo $_POST['surety1_sms_phone']; ?>"/></td>
				</tr>
				<tr class="surety-fields"><td colspan="4"><h3>Residence</h3></td></tr>
				<tr class="surety-fields">
					<th>Home Address</th>
					<td><textarea name="surety1_address1" id="surety1_address1" style="height: 100px;"><?php echo $_POST['surety1_address1']; ?></textarea></td>
					<th>Home status</th>
					<td>
						<?php echo $surety1_home_status; ?><br />
						Others <input type="text" name="surety1_home_status_others" 
						id="surety1_home_status_others" value="<?php echo $_POST['surety1_home_status_others']; ?>"/>
					</td>
				</tr>
				<tr class="surety-fields">
					<th>Postal Code</th>
					<td><input type="text" name="surety1_pincode"  id="surety1_pincode" value="<?php echo $_POST['surety1_pincode']; ?>"/></td>
					<th>Home Phone No</th>
					<td><input type="text" name="surety1_home_phone" id="surety1_home_phone" value="<?php echo $_POST['surety1_home_phone']; ?>"/></td>
				</tr>
				<tr class="surety-fields"><td colspan="4"><h3>Head Office</h3></td></tr>
				<tr class="surety-fields">
					<th>Current Employer</th>
					<td><input type="text" name="surety1_company"  id="surety1_company" value="<?php echo $_POST['surety1_company']; ?>"/></td>
					<th>Position</th>
					<td><input type="text" name="surety1_designation" id="surety1_designation" value="<?php echo $_POST['surety1_designation']; ?>"/></td>
				</tr>
				<tr class="surety-fields">
					<th>Address</th>
					<td><input type="text" name="surety1_address2" id="surety1_address2" value="<?php echo $_POST['surety1_address2']; ?>"/></td>
					<th>Work Phone No</th>
					<td><input type="text" name="surety1_work_phone"  id="surety1_work_phone" value="<?php echo $_POST['surety1_work_phone']; ?>"/></td>
				</tr>
				<tr class="surety-fields"><td colspan="4"><h3>Site Office</h3></td></tr>
				<tr class="surety-fields">
					<th>Company</th>
					<td><input type="text" name="surety1_site_company" id="surety1_site_company" value="<?php echo $_POST['surety1_site_company']; ?>"/></td>
					<th>Address</th>
					<td><input type="text" name="surety1_site_address" id="surety1_site_address" value="<?php echo $_POST['surety1_site_address']; ?>"/></td>
				</tr>
				<tr class="surety-fields">
					<th>Work Phone No</th>
					<td><input type="text" name="surety1_site_phone" id="surety1_site_phone" value="<?php echo $_POST['surety1_site_phone']; ?>"/></td>
					<th></th>
					<td></td>
				</tr>


				<tr><td colspan="4"><h2>Reference Phone Numbers</h2></td></tr>
				<tr class="ref_head"><th></th><th>Name</th><th>Contact</th><th>Relationship</th></tr>
				<?php for($i = 1; $i <= $ref_count; $i++) { ?>
				<tr class="ref ref_<?php echo $i; ?>">
					<th><span class="ref_count"><?php echo $i; ?></span>.</th>
					<td><input type="text" name="reference_name[]" value="<?php echo $_POST['reference_name'][$i-1]; ?>" /></td>
					<td><input type="text" name="reference_contact[]" value="<?php echo $_POST['reference_contact'][$i-1]; ?> "/></td>
					<td>
						<select name="reference_relation[]">
							<option <?php if($ref_relations[$i-1] == 'Immediate Superior') echo "selected='selected'" ?> value='Immediate Superior'>Immediate Superior</option>
							<option <?php if($ref_relations[$i-1] == 'Next of Kins') echo "selected='selected'" ?> value='Next of Kins'>Next of Kins</option>
							<option <?php if($ref_relations[$i-1] == 'Colleague or Friend') echo "selected='selected'" ?> value='Colleague or Friend'>Colleague or Friend</option>
							<option <?php if($ref_relations[$i-1] == 'Other') echo "selected='selected'" ?> value='Other'>Other</option>
						</select>
					</td>
				</tr>
				<?php } ?>
				<tr>
					<td colspan="4">
						<button type="button" class="add-ref">Add more references</button>
					</td>
				</tr>

				<tr>
					<td colspan="4">
						<h2>Financial Information</h2>
						<p class="fi-subhead">Please submit loan details you have taken with other licensed or non-licensed moneylenders below</p>
					</td>
				</tr>
				<tr class="fi_head"><th></th><th>Company</th><th>Loan Amount</th><th>Repayment Schedule</th></tr>
				<?php for($i = 1; $i <= 10; $i++) { ?>
				<tr class="fi fi_<?php echo $i; ?>">
					<th><?php echo $i; ?>.</th>
					<td><input type="text" name="fi_company[]" value="<?php echo $_POST['fi_company'][$i-1]; ?>" /></td>
					<td><input type="text" name="fi_amount[]" value="<?php echo $_POST['fi_amount'][$i-1]; ?>" /></td>
					<td><input type="text" name="fi_repayment[]" value="<?php echo $_POST['fi_repayment'][$i-1]; ?>" /></td>
				</tr>
				<?php } ?>

				<tr><td colspan="4"><h2>Giro Information</h2></td></tr>
				<!-- Originally from the borrower section -->
				<tr class="gi">
					<th>Bank Account No</th>
					<td colspan="3"><input type="text" name="borrower1_bank_account_number" value="<?php echo $_POST['borrower1_bank_account_number']; ?>"/></td>
				</tr>
				<tr class="gi">
					<th>Bank Name</th>
					<td colspan="3"><input type="text" name="borrower1_giro_bank" value="<?php echo $_POST['borrower1_giro_bank']; ?>"/></td>
				</tr>
				<tr class="gi">
					<th>Branch Name/Code</th>
					<td colspan="3"><input type="text" name="borrower1_giro_branch" value="<?php echo $_POST['borrower1_giro_branch']; ?>"/></td>
				</tr>
				
					<tr><td colspan="6"><h3>Point to Take Note of Before Taking Up a Loan</h3></td></tr>
					
					<tr> <td colspan="6" style="text-align: justify !important;">
					<div style="font-size: 14px">
					<span style="text-align: justify; font-size: 14px !important">
					1.  Declare and warrant that the information given in this application and all documents submitted to you are complete; true and accurate. If any of the information given herein changes or: become inaccurate in any way, I / We shall immediately notify you of any such change and/or inaccuracy;  <br />  <br />
					
					2.  Authorize and give your consent to release all or some of my information to the Registry of Moneylenders, Moneylenders Credit Bureau. <br />  <br />
					
					3.  Declare that I/we am/are not bankrupt pnd no Statutory Demand has been served on me/us.<br /> <br />
					</span>
					<span style="text-align: justify; font-size: 14px !important">
						 I / We hereby declare that the information given here by me / us are true and correct. At the time of this application, I am / We are not an undischarged bankrupt and there has been no statutory demand served to me or any legal proceedings commenced against me / us. <br /><br />

							I / We hereby authorise / consent (<?php echo get_option("lender_name"); ?>) to disclose all/or some of my personal/loan/contract details for the purpose of performing  a search on me / us on the  CAS  web portal, access my Moneylenders Credit Bureau records, contact any person listed here to obtain or verify any information that I / we have provided and visit my / our house / workplace for the purpose of collecting money due from the loan. 
							<br /><br />

							I / We accept that it is my / our full responsibility to keep (<?php echo get_option("lender_name"); ?>) updated on any changes to my / our personal particulars on an immediate basis. I / We understand that failure to do so may result in me / us having to immediately return the full loan amount as well as late interest and late  fees incurred, if any. <br /><br />

							I / We hereby declare that I / We are of sound mind and I / We do not have any mental incapacity that will inhibit my ability to make repayments to my loan.  <br /><br />

							 I / We hereby declare that I / We do not have any existing gambling debts of any kind and I / We do not have any addictions that will incur any monetary distress to me.  
							<br /> <br />
					</span>
				</div>
			</td> </tr>
		
				<tr>
					<td colspan="4"><input type="submit" name="submit" value="Submit"/></td>
				</tr>
			</table>
		</form>
	</div>
	
	<?php 
		//The footer items
		$this->load->view('footer'); 
	?>
</div>

<?php
	$this->load->view('custom_html'); 
?>
<?php 
	//Javascript files , good to include at bottom
	$this->load->view('include_js'); 
?>
<script type="text/javascript">
	$(document).ready(function(){
		clearInterval(checklogin);

		var surety_id = '<?php echo $_POST['surety_id']; ?>';
		if(surety_id > 0 ) {
			$(".surety-fields").show();
		}
	})

	$(".add-ref").click(function(){
		var $new_ref = $(".ref_1").clone()
		$new_ref.addClass("ref ref_new").removeClass("ref_1").insertBefore($(this).parents("tr"));
		$new_ref.find(".ref_count").html(parseInt($(".ref").last().prev().find(".ref_count").html())+1)
	})

	$(".surety-fields").toggle();
	$(".add-surety").click(function(){
		$(".surety-fields").toggle();
	});

	$(".oapp_uid_search_button_surety").click(function(){
		inject_borrower_details_oapp($("#surety1_uid").val(), "surety1");
		return false;
	})

	$(".oapp_uid_search_button").click(function(){
		inject_borrower_details_oapp($("#borrower1_uid").val(), "borrower1");
		return false;
	})

	function residence_postalClick() 
	{
	    var postalCode = document.getElementById('borrower1_pincode').value;
	    inject_borrower_address(postalCode,1);
	}

	function inject_borrower_address($po, $group='', $uid='')
	{
	    console.log("Inject borrower details");
	    var site_url_val = "<?php echo site_url()."/oapp/get_address/";?>";

	    $.get(site_url_val+$po+"/"+$uid, function(data){
	    console.log("data",data);

	        if(data) {
	            if ($group == 1) {
	                $("#borrower1_address1").val(data.address);
	            }
	            /*
	            if ($group == 2) {
	                $("#nok_block_address").val(data.address);
	            }
	            if ($group == 3) {
	                $("#company_block_address").val(data.address);
	            }
	            if ($group == 4) {
	                $("#nok_company_block_address").val(data.address);
	            } */
	        }
	    }, "json");
	}


	function inject_borrower_details_oapp($uid,$group)
	{
		//var $group = "borrower1";
		$.get(site_url("oapp/get_borrower_details/")+$uid+"/"+'borrower1', function(data){
			if(data)
			{
				for(var property in data)
				{
					if(property == "annual_income")
						continue;
					if(property == "existing_loans")
					{
						if(data[property] > 0)
							$("#reloan").val("1");
						continue;
					}
					
					$("#"+$group+"_"+property).val(data[property]);
					console.log($group,property);
					console.log(data[property]);
				}
			}
			else
			{
				alert("Nothing found, please enter all the details.");

				$("#"+$group+"_name").val("");
				$("#"+$group+"_identification_type_id").val("");
				$("#"+$group+"_dob").val("");
				$("#"+$group+"_country_id").val("");
				//$("#"+$group+"_blacklisted").val("");
				$("#"+$group+"_address1").val("");
				$("#"+$group+"_address2").val("");
				$("#"+$group+"_blk").val("");
				$("#"+$group+"_level").val("");
				$("#"+$group+"_unit").val("");
				$("#"+$group+"_street").val("");
				$("#"+$group+"_building").val("");
				$("#"+$group+"_pincode").val("");
				$("#"+$group+"_hand_phone").val("");
				$("#"+$group+"_home_phone").val("");
				$("#"+$group+"_work_phone").val("");
				$("#"+$group+"_sms_phone").val("");
				$("#"+$group+"_email").val("");
				$("#"+$group+"_alternate_email").val("");
				$("#"+$group+"_annual_income").val("");
				$("#"+$group+"_address1").val("");
				$("#"+$group+"_company").val("");
				$("#"+$group+"_designation").val("");
				$("#"+$group+"_image").val("");

				$("#"+$group+"_site_company").val("");
				$("#"+$group+"_site_address").val("");
				$("#"+$group+"_site_phone").val("");
				
				//borrower1 webcam image shot
				$("#"+$group+"_image_tag").attr("src", "").hide();
				$("#"+$group+"_thumb").attr("src", "");
				$("#reloan").val("0");
			}
		}, "json");
	}
</script>

<script type="text/javascript">


	$("head").append("<link href='http://fonts.googleapis.com/css?family=Raleway:100|Nunito|Roboto|Lato|Source+Sans+Pro' rel='stylesheet' type='text/css'>");

	$(".oapp_form").css({maxWidth: "670px", margin: '0 auto'});
	$(".oapp_form table").css({width: '100%'});

	$("h1").css({textAlign: "center"});
	$("th").css({textAlign: "left"})
	$("input, select, textarea").css({padding: '5px', borderRadius: '3px'});
	$("input, textarea").css({padding: '5px 9px'});

	$("body").css({fontSize: '14px;'})

	$("th").each(function(){
		if(!$(this).parent().hasClass("fi_head") && !$(this).parent().hasClass("ref_head"))
		{
			var s = "<p class='input-label "+$(this).attr("class")+"'>"+$(this).html()+"</p>";
			$(this).next().prepend(s).attr("colspan", "3")//.css("width", "50%");
			$(this).remove();
		}
	})
	$(".fi_head").children().first().remove();
	$(".ref_head").children().first().remove();
	$(".fi_head th, .ref_head th").attr("colspan", "2").each(function(){
		var s = "<p class='input-label'>"+$(this).html()+"</p>";
		$(this).html(s);
	});

	$(".input-label").css({fontWeight: 'bold'});
	$("h2, h3, button:only-child, input[type='submit']:only-child").parent().attr("colspan", "6")
	$("button:only-child, input[type='submit']:only-child").parent().css({textAlign: 'center'});
	$(".ref td, .fi td").attr("colspan", "2")

	$("button:only-child, input[type='submit']:only-child").css({boxSizing: 'border-box', borderRadius: '3px', background: 'linear-gradient(#fff, #ddd)', border: '1px solid #999'});


	$("input, select, textarea, th").css({fontSize: "14px"})

	$("input, select, textarea").css({width: '100%', boxSizing: 'border-box', lineHeight: '18px'})

	var h = "";
	$(".gi").each(function(){
		h += $(this).html();
	});
	$(".gi").not(":first").remove();
	$(".gi").first().html(h).find("td").attr("colspan", "2");

	$("table.normal, table.normal tr td, table.normal tr th").css({border: '0 none'});
	$("table.normal tr td").css({padding: '5px', position: 'relative'});

	$(".fi_head th, .ref_head th").css("padding", "0 5px")
	$(".ref_1 td, .fi_1 td").css({paddingTop: '0'})

	$(".oapp_uid_search_button").css({boxSizing: 'border-box', padding: '8px', position: 'absolute', right: '3px', bottom: '6px', borderRadius: '0 3px 3px 0', background: 'linear-gradient(#fff, #ddd)', border: '1px solid #999'})

	$(".oapp_uid_search_button_surety").css({boxSizing: 'border-box', padding: '8px', position: 'absolute', right: '3px', bottom: '6px', borderRadius: '0 3px 3px 0', background: 'linear-gradient(#fff, #ddd)', border: '1px solid #999'})

	$("body").css({background: '#aaa'});
	$(".oapp_form").css({background: "white", padding: '40px', boxShadow: '0 0 15px 0 rgba(0, 0, 0, 0.5)'});


	$("h2").css({fontFamily: 'Raleway', fontWeight: '100', fontStyle: 'normal', textAlign: 'center', fontSize: '36px', textAlign: 'left', marginLeft: '0', paddingLeft: '0'})

	$(".content h3").css({paddingLeft: '45px', marginLeft: '-45px', textAlign: 'left', background: 'linear-gradient(to right, #333, transparent)'})

	$("h2").first().parents("tr").clone().prependTo($("table")).addClass("first-heading").find("h2").html($("h1").html()).addClass("form-head").css({textTransform: 'capitalize'});
	$("h1").remove();

	$(".add-ref, .add-surety").css({padding: '10px 20px', textAlign: 'center'})

	$(".content h3").css({margin: '10px 0 10px -45px'})

	$("h2").css({marginBottom: '0', paddingBottom: '0', marginTop: '30px'})

	$("input, select, textarea").css({width: '90%'})
	$(".oapp_uid_search_button").css({right: '36px'})
	$(".oapp_uid_search_button_surety").css({right: '36px'})

	$(".oapp_form").css({paddingTop: '10px'});
	$(".form-head").css({marginBottom: '15px'})

	$("input[type='text'], select, textarea").css({background: 'white'})

	$(".ref .input-label, .fi .input-label").css({position: 'absolute', top: '16px', left: '-23px'})

	$(".fi-subhead").css({textAlign: 'left', opacity: '0.75', fontSize: '13px', lineHeight: '2'})

	$(".ref_head th, .fi_head th, .gi td").css({paddingTop: '15px'})

	//colors
	$("body").css({background: 'linear-gradient(hsl(590, 100%, 90%), hsl(190, 100%, 95%))', backgroundAttachment: 'fixed'});
	$(".oapp_form").css({boxShadow: 'rgba(0, 0, 0, 0.15) 0px 0px 45px 0px', background: 'rgba(255, 255, 255, .95)'});
	$("input, textarea, select").css({border: '1px solid rgba(0, 0, 0, 0.2)', boxShadow: 'inset 0 1px 2px 0 rgba(0, 0, 0, 0.075)'})
	$(".content h3").css({background: 'linear-gradient(to right, hsl(233, 27%, 56%), transparent)'});
	$("button").css({borderColor: '#C7C7C7'});

	$(".required").css({color: 'hsl(0, 80%, 40%)'})
	$(".input-label, body").css({fontFamily: 'Lato', fontSize: '12px'});
	$(".fi-subhead").css({fontSize: '14px'})

	$("body, h2").css({color: '#555', color: 'hsl(200, 20%, 30%)'});
	$("select, input, textarea").css({color: '#333', fontFamily:'Lato'})
	$(".content h3").css({fontFamily: 'Lato', fontSize: '12px'});

	$('#borrower1_pincode').css({width: '48%'});

	$('#posearch').css({width: '40%'});


</script>

<style type="text/css">
	b {
		font-size: 14px !important;
	}


</style>
</body>
</html>
