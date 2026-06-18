<?php 
$plus = BASEURL."files/plus100.png"; 
$minus = BASEURL."files/minus100.png";
//echo site_url(); die();
//echo $rows['third_form_name']; die();
if(!isset($borrower_remarks)){
	$borrower_remarks = '';
}
$formtype='';
if(isset($rows)){
	$formtype = $rows['formtype'];
	
}else{  
	die("Opps! Something went wrong.");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Online Application Form</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo EXTERNAL; ?>js/cap/css/font-awesome.min.css">
    <!-- Bootstrap core CSS -->
    <link href="<?php echo EXTERNAL; ?>js/cap/css/bootstrap.min.css" rel="stylesheet">
    <!-- Material Design Bootstrap -->
    <link href="<?php echo EXTERNAL; ?>js/cap/css/mdb.min.css" rel="stylesheet">
    <!-- Your custom styles (optional) -->
    <link href="<?php echo EXTERNAL; ?>js/cap/css/style.css" rel="stylesheet">
    
    <link href="<?php echo EXTERNAL; ?>js/cap/component/assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
    <link href="<?php echo EXTERNAL; ?>js/cap/component/material/css/style.css" rel="stylesheet">
    <!-- You can change the theme colors from here -->
	<link href="<?php echo EXTERNAL; ?>js/cap/component/material/css/colors/blue.css" id="theme" rel="stylesheet">
	<link href="<?php echo EXTERNAL; ?>js/cap/component/assets/plugins/toast-master/css/jquery.toast.css" rel="stylesheet">
	<style type="text/css">
		.error{
			color: red;
		}
		.jq-icon-info,.jq-icon-warning,.jq-icon-success,.jq-icon-error {
		    color: #ffffff;
		}
		.jq-icon-info {
		    background-color: #1e88e5;
		    
		}
		.jq-icon-warning {
		    background-color: #ffb22b;
		}
		.jq-icon-success {
		    background-color: #26c6da;
		}
		.jq-icon-error {
		    background-color: #fc4b6c;
		}
		.no-spin::-webkit-inner-spin-button, .no-spin::-webkit-outer-spin-button {
		    -webkit-appearance: none !important;
		    margin: 0 !important;
		    -moz-appearance:textfield !important;
		}
		.md-form label,.md-form label.active,.md-form input[type=date].valid, .md-form input[type=date]:focus.valid, .md-form input[type=datetime-local].valid, .md-form input[type=datetime-local]:focus.valid, .md-form input[type=email].valid, .md-form input[type=email]:focus.valid, .md-form input[type=number].valid, .md-form input[type=number]:focus.valid, .md-form input[type=password].valid, .md-form input[type=password]:focus.valid, .md-form input[type=search-md].valid, .md-form input[type=search-md]:focus.valid, .md-form input[type=search].valid, .md-form input[type=search]:focus.valid, .md-form input[type=tel].valid, .md-form input[type=tel]:focus.valid, .md-form input[type=text].valid, .md-form input[type=text]:focus.valid, .md-form input[type=time].valid, .md-form input[type=time]:focus.valid, .md-form input[type=url].valid, .md-form input[type=url]:focus.valid, .md-form textarea.md-textarea.valid, .md-form textarea.md-textarea:focus.valid,.md-form input[type=number].valid,.md-form input[type=date], .md-form input[type=datetime-local], .md-form input[type=email], .md-form input[type=number],.error,.md-form input[type=text],[type="radio"]:checked + label,.form-inline label,[type="radio"]:not(:checked) + label,.custom-select,form label,label,.md-form,.col-sm,.form-control{ font-size: 13px; font-weight: normal; font-family: arial; }
			h3,h5,.h3,h4,.h4{ font-size: 18px; font-family: arial; }
			input[type="number"], input[type="text"], textarea{ color:#67757c; }
		
	</style>
</head>

<body class="grey lighten-4">

    <!-- Start your project here-->
    
    <form class="globalftone" id="globalftone" method="post" action="<?php echo site_url()."/online_application_cap/staffedit";?>" accept-charset="UTF-8"  novalidate style="display: none;">
    
    	<div class="container-fluid" style="margin-top: 2%; ">
    		<div class="card card-body">
    			<div class="row ">
					<div class="col-sm-12">
						<p class="h3 text-center mb-4">NEW CUSTOMER FORM - EMPLOYEE</p>
					</div>
				</div>
		    <!--first form-->
		    	<section class="third-form">
			    	<div class="row">
										<div class="col-sm" >
											<!-- Default checkbox -->
												Are you a bankruptcy?
												<select required class="custom-select" name="third_form_bankruptcy">
													<option value="">Select</option>
													<option value="1" <?php if($rows['third_form_bankruptcy']=='1') {echo "selected='selected'";} ?>>Yes</option>
													<option value="0" <?php if($rows['third_form_bankruptcy']=='0') {echo "selected='selected'";} ?>>No</option>
												</select>	
											    
										</div>

										<div class="col-sm" >
											
												Do you have proof of income? 
												<select required class="custom-select" name="third_form_incomeproof">
													<option value="">Select</option>
													<option value="1" <?php if($rows['third_form_incomeproof']=='1') {echo "selected='selected'";} ?>>Yes</option>
													<option value="0" <?php if($rows['third_form_incomeproof']=='0') {echo "selected='selected'";} ?>>No</option>
												</select>	
											    
										</div>
										
										<div class="col-sm" >
											<!-- Default checkbox -->
												Are you a self-employed?
												<select required class="custom-select" name="third_form_self_employed">
													<option value="">Select</option>
													<option value="1" <?php if($rows['third_form_self_employed']=='1') {echo "selected='selected'";} ?>>Yes</option>
													<option value="0" <?php if($rows['third_form_self_employed']=='0') {echo "selected='selected'";} ?>>No</option>
												</select>	
										</div>
										
										<div class="col-sm" >
											<!-- Default checkbox -->
												Political-Exposed Beneficial?	
												<select required class="custom-select" name="third_form_political">
													<option value="">Select</option>
													<option value="1" <?php if($rows['third_form_political']=='1') {echo "selected='selected'";} ?>>Yes</option>
													<option value="0" <?php if($rows['third_form_political']=='0') {echo "selected='selected'";} ?>>No</option>
												</select>
											    
										</div>
									
										<div class="col-sm" >
												<!-- Default checkbox -->
												Stay Dormitory or company office?
												<select required class="custom-select" name="third_form_dormitory">
													<option value="">Select</option>
													<option value="1" <?php if($rows['third_form_dormitory']=='1') {echo "selected='selected'";} ?>>Yes</option>
													<option value="0" <?php if($rows['third_form_dormitory']=='0') {echo "selected='selected'";} ?>>No</option>
												</select>	
											    
										</div>
		    		</div>
	    		</section>
	    	<!--first form end-->

	    	<!--second form--> 
	    	<section class="fifth-form">
	    		<div class="row">
	    			<div class="col-sm md-form">
							Name <br>		        
							<input name="third_form_name" id="third_form_name" type="text"  class="" value="<?php echo $rows['third_form_name']?>" required>

	    			</div>
	    			<div class="col-sm md-form">
	    				Title
	    				<select class="custom-select" required name="fifth_form_surname">
	    					<option value="">Select Title</option>
	    					<option value="1" <?php if($rows['fifth_form_surname']=='1') { echo "selected='selected'";} ?>>Mr</option>
	    					<option value="2" <?php if($rows['fifth_form_surname']=='2') { echo "selected='selected'";} ?>>Ms</option>
	    					<option value="3" <?php if($rows['fifth_form_surname']=='3') { echo "selected='selected'";} ?>>Mdm</option>
	    					<option value="4" <?php if($rows['fifth_form_surname']=='4') { echo "selected='selected'";} ?>>Dr</option>
	    				</select>
	    			</div>
	    			<div class="col-sm md-form">
	    				
	    				NRIC No./Fin No.
	    				<input name="third_form_fin" id="third_form_fin" type="text"  class="" value="<?php echo $rows['third_form_fin']?>" required>
									        
	    			</div>
	    			<div class="col-sm md-form">
	    				Date Of Birth(DD-MM-YYYY)
	    				<input type="text" name="fifth_form_dob" id="mdate" class="" maxlength="10" value="<?php echo date("d-m-Y", strtotime($rows['fifth_form_dob'])); ?>" required>
									        
	    			</div>
	    			<div class="col-sm md-form">
	    				Gender
	    				<select class="custom-select" name="fifth_form_sex" required>
	    					<option value="">Select Gender</option>
	    					<option value="1" <?php if($rows['fifth_form_sex']=='1') {echo "selected='selected'";} ?>>Male</option>
	    					<option value="2" <?php if($rows['fifth_form_sex']=='2') {echo "selected='selected'";} ?>>Female</option>
	    				</select>
	    			</div>
	    		</div>
	    		<div id="work_permit" >
	    		<div class="row">
	    			<div class="col-sm md-form">
	    				Date of Application <br><input name="fifth_form_doa" id="fifth_form_doa" type="text" class="" value="<?php echo date("d-m-Y", strtotime($rows['fifth_form_doa'])); ?>">
										        
	    			</div>
	    			<div class="col-sm md-form">
	    				Work Permit Number<br> <input name="fifth_form_work_permit" id="fifth_form_work_permit" type="text"  class="" value="<?php echo $rows['fifth_form_work_permit']?>" maxlength="9">
										      
	    			</div>
	    			<div class="col-sm md-form">
	    				Work Pass Serial No.<br> <input name="fifth_form_work_passsr" id="fifth_form_work_passsr" type="text"  class="" value="<?php echo $rows['fifth_form_work_passsr']?>" maxlength="9">
										        
	    			</div>
	    			
	    			<div class="col-sm md-form">
	    				Passport Expire Date<br>
	    				<input name="fifth_form_passexp_date" id="fifth_form_passexp_date" type="text" class="" value="<?php echo date("d-m-Y", strtotime($rows['fifth_form_passexp_date'])); ?>">
										        
	    			</div>
	    			<div class="col-sm md-form" style="display: none;">
	    				Work Pass Expire Date<br>
	    				<input name="fifth_form_workpassexp_date" id="fifth_form_workpassexp_date" type="text" class="" value="<?php echo date("d-m-Y", strtotime($rows['fifth_form_workpassexp_date'])); ?>">
										        
	    			</div>
	    			
	    		</div>
	    		</div>
	    		<div class="row">
	    			<div class="col-sm md-form">
	    				Race
	    				<?php echo $fifthformrace;  ?>
	    			</div>
	    			<div class="col-sm md-form">
	    				Status
	    				<select class="custom-select" name="fifth_form_mstatus" required>
	    					<option value="">Select Status</option>
	    					<option value="1" <?php if($rows['fifth_form_mstatus']=='1') {echo "selected='selected'";} ?>>Single</option>
	    					<option value="2" <?php if($rows['fifth_form_mstatus']=='2') {echo "selected='selected'";} ?>>Married</option>
	    					<option value="3" <?php if($rows['fifth_form_mstatus']=='3') {echo "selected='selected'";} ?>>Divorced</option>
	    					<option value="4" <?php if($rows['fifth_form_mstatus']=='4') {echo "selected='selected'";} ?>>Widowed</option>
	    				</select>
	    			</div>
	    			<div class="col-sm md-form">
	    				No. of Children<br>
	    				<input name="fifth_form_noc" id="fifth_form_noc" type="number" min="0"  class="" value="<?php echo $rows['fifth_form_noc']?>">
									        
	    			</div>
	    			<div class="col-sm md-form">
	    				Children Age <div id="nocage"></div>
	    			</div>
	    			<div class="col-sm md-form">
	    				Home Tel<br>
	    				<input name="fifth_form_hometel" type="number"  class="no-spin" minlength="8" maxlength="8" value="<?php echo $rows['fifth_form_hometel']?>">
									        
	    			</div>
	    		</div>
	    		<div class="row">
	    			<div class="col-sm md-form">
	    				Handphone1 <br><input name="third_form_handphone" id="third_form_handphone" type="number"  class="no-spin" minlength="8" maxlength="8" value="<?php echo $rows['third_form_handphone']?>" required>
									        
	    			</div>
	    			<div class="col-sm md-form">
	    				Handphone2 <br><input name="fifth_form_handphone2" type="number"  class=" no-spin" minlength="8" maxlength="8" value="<?php echo $rows['fifth_form_handphone2']?>">
	    			</div>
	    			<div class="col-sm md-form">
	    				<select class="custom-select" name="fifth_form_mtype">
				    		<option value="">Select</option>
				    		<option value="1" <?php if($rows['fifth_form_mtype']=='1') {echo "selected='selected'";} ?>>Prepaid</option>
				    		<option value="1" <?php if($rows['fifth_form_mtype']=='2') {echo "selected='selected'";} ?>>Postpaid</option>
				    	</select>
	    			</div>
	    			<div class="col-sm md-form">
	    				Residential Address <input name="fifth_form_resaddress" type="text"  class="" required value="<?php echo $rows['fifth_form_resaddress']?>">
									        
	    			</div>
	    			<div class="col-sm md-form">
	    				Floor - Unit No<br>
	    				<input name="fifth_form_unitno" id="fifth_form_unitno" type="text" maxlength="9" value="<?php echo $rows['fifth_form_unitno']?>"  class="">
									        
	    			</div>
	    		</div>
	    		<div class="row">
	    			<div class="col-sm md-form">
	    				Postcode <br><input name="fifth_form_postcode" type="number"  class=" no-spin" maxlength="6" value="<?php echo $rows['fifth_form_postcode']?>" required>
	    			</div>
	    			<div class="col-sm md-form">
	    				Residential
	    				<select class="custom-select" name="fifth_form_address">
				    		<option value="">Select</option>
				    		<option value="1" <?php if($rows['fifth_form_address']=='1') {echo "selected='selected'";} ?>>Owned</option>
				    		<option value="2" <?php if($rows['fifth_form_address']=='2') {echo "selected='selected'";} ?>>Parent</option>
				    		<option value="2" <?php if($rows['fifth_form_address']=='3') {echo "selected='selected'";} ?>>Rental</option>
				    		<option value="4" <?php if($rows['fifth_form_address']=='4') {echo "selected='selected'";} ?>>Relative</option>
				    		<option value="5" <?php if($rows['fifth_form_address']=='5') {echo "selected='selected'";} ?>>Other</option>
				    	</select>
	    			</div>
	    			<div class="col-sm md-form fifth_form_othersCLASS" style="display: none;">
	    				Others <input name="fifth_form_others" type="text"  class="" value="<?php echo $rows['fifth_form_others']?>">
									        
	    			</div>
	    			<div class="col-sm md-form">
	    				Residential Type
	    				<select class="custom-select" name="fifth_form_hdbflat">
				    		<option value="">Select</option>
				    		<option value="5" <?php if($rows['fifth_form_hdbflat']=='5') {echo "selected='selected'";} ?>>Landed</option>
				    		<option value="6" <?php if($rows['fifth_form_hdbflat']=='6') {echo "selected='selected'";} ?>>Condo/Exec Condo/Private Apt</option>
				    		<option value="" <?php if($rows['fifth_form_hdbflat']=='1') {echo "selected='selected'";} ?>>HDB 1-2 rooms</option>
				    		<option value="" <?php if($rows['fifth_form_hdbflat']=='1') {echo "selected='selected'";} ?>>HDB 3 rooms</option>
				    		<option value="" <?php if($rows['fifth_form_hdbflat']=='1') {echo "selected='selected'";} ?>>HDB 4 rooms and above</option>
				    	</select>
	    			</div>
	    			<div class="col-sm md-form">
	    				How you get to know us
	    				<select name="fifth_form_know_us" id="fifth_form_know_us" class="custom-select">
											<option value="0" <?php if($rows['fifth_form_know_us']=='0') {echo "selected='selected'";} ?>>Select</option>
											<option value="1" <?php if($rows['fifth_form_know_us']=='1') {echo "selected='selected'";} ?>>www.onehourloan.sg</option>
											<option value="2" <?php if($rows['fifth_form_know_us']=='2') {echo "selected='selected'";} ?>>Google search</option>
											<option value="3" <?php if($rows['fifth_form_know_us']=='3') {echo "selected='selected'";} ?>>Friend recommend</option>
											<option value="4" <?php if($rows['fifth_form_know_us']=='4') {echo "selected='selected'";} ?>>Walk in</option>
											<option value="5" <?php if($rows['fifth_form_know_us']=='5') {echo "selected='selected'";} ?>>Existing customer</option>
											<option value="6" <?php if($rows['fifth_form_know_us']=='6') {echo "selected='selected'";} ?>>Other</option>
										</select>
	    			</div>
	    		</div>
	    		<div class="row">
	    			<div class="col-sm">
	    				<br>
	    				ALTERNATIVE DETAILS OF YOUR NEXT OF KIN: If Married, details must be Spouse/child/parent.
	    			</div>
	    		</div>
	    		<div class="row">
	    			<div class="col-sm md-form">
	    				Name1
	    				<input name="fifth_form_name1" type="text"  class="" required value="<?php echo $rows['fifth_form_name1']?>">
								               
	    			</div>
	    			<div class="col-sm md-form">
	    				Age<input name="fifth_form_age1" type="number" min="1"  class="" required value="<?php echo $rows['fifth_form_age1']?>">
								              
	    			</div>
	    			<div class="col-sm md-form">
	    				Nationality
	    				<?php echo $fifthformnationality;  ?>
	    			</div>
	    			<div class="col-sm md-form">
	    				Relationship<br><input name="fifth_form_relationship" type="text"  class="" required value="<?php echo $rows['fifth_form_relationship']?>">
								               
	    			</div>
	    			<div class="col-sm md-form">
	    				Contact No.<br><input name="fifth_form_contactno1" type="number"  class=" no-spin" required value="<?php echo $rows['fifth_form_contactno1']?>">
								               
	    			</div>
	    			<div class="col-sm md-form">
	    				Occupation<br><input name="fifth_form_occupation1" required type="text"  class="" value="<?php echo $rows['fifth_form_occupation1']?>">
								              
	    			</div>
	    			<div class="col-sm md-form">
	    				Income/Month <input name="fifth_form_income1" required min="0" type="number"  class="" value="<?php echo $rows['fifth_form_income1']?>">
								               
	    			</div>
	    			<div class="col-sm md-form">
	    				Next of kin local or Foreign Address
	    				<input name="fifth_form_nextofkin1" required type="text"  class="" value="<?php echo $rows['fifth_form_nextofkin1']?>">
								              
	    			</div>
	    		</div>
	    		<div class="row">
	    			<div class="col-sm">
	    				<br>
	    				ALTERNATIVE DETAILS OF YOUR NEXT OF KIN: For Single/divorce, details must be Parent/Sibling.
	    			</div>
	    		</div>
	    		<div class="row">
	    			<div class="col-sm md-form">
	    				Name2
	    				<input name="fifth_form_name2" type="text"  class=""  value="<?php echo $rows['fifth_form_name2']?>">
								       
	    			</div>
	    			<div class="col-sm md-form">
	    				Age
	    				<input name="fifth_form_age2" min="1" type="number"  class="" value="<?php echo $rows['fifth_form_age2']?>">
								              
	    			</div>
	    			<div class="col-sm md-form">
	    				Nationality <?php echo $fifthformnationality2;  ?>
	    			</div>
	    			<div class="col-sm md-form">
	    				Relationship
	    				<input name="fifth_form_relationship2" type="text"  class=""  value="<?php echo $rows['fifth_form_relationship2']?>">
								           
	    			</div>
	    			<div class="col-sm md-form">
	    				Contact No.
	    				<input name="fifth_form_contactno2" type="number"  class="no-spin"  value="<?php echo $rows['fifth_form_contactno2']?>">
								               
	    			</div>
	    			<div class="col-sm md-form">
	    				Occupation <input name="fifth_form_occupation2" type="text"  class="" value="<?php echo $rows['fifth_form_occupation2']?>">
								              
	    			</div>
	    			<div class="col-sm md-form">
	    				Income/Month
	    				<input name="fifth_form_income2" min="0" type="number"  class="" value="<?php echo $rows['fifth_form_income2']?>">
								             
	    			</div>
	    			<div class="col-sm md-form">
	    				Next of kin local or Foreign Address
	    				<input name="fifth_form_nextofkin2" type="text"  class="" value="<?php echo $rows['fifth_form_nextofkin2']?>">
								             
	    			</div>
	    		</div>
	    		
	    	</section>
	    	<!--second form end-->

	    	<!--third form--> 
	    	<section class="sixth-form">
	    		<div class="row">
	    			<div class="col-sm">
	    				<br>
	    				TELL US MORE ABOUT YOUR EMPLOYMENT NOW
	    			</div>
	    		</div>
	    		<div class="row">
	    			<div class="col-sm md-form">
	    				Company Name <br><input name="sixth_form_companyname" type="text"  class="" value="<?php echo $rows['sixth_form_companyname']?>" required>
									        
	    			</div>
	    			<div class="col-sm md-form form-inline">
	    				
										<!-- Default checkbox -->
										    <div class="form-check mr-3">
										        <input name="sixth_form_self_employed" class="with-gap" type="radio" <?php if($rows['third_form_self_employed']=='1') {echo "checked='checked'";} ?> id="radio26" value="1" checked="" disabled="" required>
										        <label for="radio26" >Self Employed</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="sixth_form_self_employed" class="with-gap" type="radio" <?php if($rows['third_form_self_employed']=='0') {echo "checked='checked'";} ?> id="radio27" value="0" disabled="">
										        <label for="radio27" >Employee</label>
										    </div>
										    
									
	    			</div>
	    			<div class="col-sm md-form">
	    				Occupation <br><input name="sixth_form_occupation" type="text"  class="" value="<?php echo $rows['sixth_form_occupation']?>" required>
									        
	    			</div>
	    			<div class="col-sm md-form">
	    				Department <br><input name="sixth_form_department" type="text"  class="" value="<?php echo $rows['sixth_form_department']?>" required>
									       
	    			</div>
	    			<div class="col-sm md-form">
	    				Position <br><input name="sixth_form_position" type="text"  class="" value="<?php echo $rows['sixth_form_position']?>">
									        
	    			</div>
	    		</div>
	    		<div class="row">
	    			<div class="col-sm md-form">Monthly Income $ <br>
	    				<input name="sixth_form_monthly_income" min="1" type="number"  class="" value="<?php echo $rows['sixth_form_monthly_income']?>" required>
									       
	    			</div>
	    			<div class="col-sm md-form">
						Annual Income $<br>
	    				<input name="sixth_form_annual_income" min="1" type="number"  class="" value="<?php echo $rows['sixth_form_annual_income']?>" required>
									        
	    			</div>
	    			<div class="col-sm md-form">
	    				Which day is your payday (1)<br>
	    				<input max="31" name="sixth_form_payday_1" type="text"  class="no-spin" value="<?php echo $rows['sixth_form_payday_1']?>" required>
											       
	    			</div>
	    			<div class="col-sm md-form">
	    				Which day is your payday (2)<br>
	    				<input max="31" name="sixth_form_payday_2" type="text"  class="no-spin" value="<?php echo $rows['sixth_form_payday_2']?>">
											        
	    			</div>
	    			
	    		</div>
	    		<div class="row">
	    			<div class="col-sm md-form">
	    				Length of current job: Year <br>
	    				<input name="sixth_form_job_year" type="number"  class="" min="0" max="100" value="<?php echo $rows['sixth_form_job_year']?>" required>
									        
	    			</div>
	    			<div class="col-sm md-form">
	    				Length of current job: Month<br>
	    				<input name="sixth_form_job_month" type="number"  class="" min="0" max="11" value="<?php echo $rows['sixth_form_job_month']?>" required>
									        
	    			</div>
	    			<div class="col-sm md-form">
	    				No. of years working in SG: Year<br>
	    				<input name="sixth_form_sg_year" type="number"  class="" min="0" max="100" value="<?php echo $rows['sixth_form_sg_year']?>" required>
									       

	    			</div>
	    			<div class="col-sm md-form">
	    				No. of years working in SG: Month<br>
	    				<input name="sixth_form_sg_month" type="number"  class="" min="0" max="11" value="<?php echo $rows['sixth_form_sg_month']?>" required>
									       
	    			</div>
	    			
	    		</div>
	    		<div style="height: 14px"></div>
	    		<div class="row">
	    			<div class="col-sm form-inline" >
										<!-- Default checkbox -->
											<div class="form-check mr-3">
												<label>Bonus: </label>
											</div>
										    <div class="form-check mr-3">
										        <input name="sixth_form_bonus" class="with-gap" type="radio" <?php if($rows['sixth_form_bonus']=='1') {echo "checked='checked'";} ?> id="radio28" value="1" required>
										        <label for="radio28" >Yes</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="sixth_form_bonus" class="with-gap" type="radio" <?php if($rows['sixth_form_bonus']=='0') {echo "checked='checked'";} ?> id="radio29" value="0">
										        <label for="radio29" >No</label>
										    </div>
										    
									</div>
	    			<div class="col-sm sixth_bonusCLASS md-form" style="display: none;">
										<div class="md-form">
									        <input type="text" id="sixth_form_estimated_date" name="sixth_form_estimated_date" class="form-control" maxlength="5" required value="<?php echo $rows['sixth_form_estimated_date']; ?>">
									        <label for="sixth_form_estimated_date">Estimated Month (DD-MM)</label>
									    </div> 
									    
					</div>
					<div class="col-sm sixth_bonusCLASS md-form" style="display: none;">	
										<div class="md-form">
									        <input name="sixth_form_amount_getting" id="sixth_form_amount_getting" min="1" type="number" class="form-control" required value="<?php echo $rows['sixth_form_amount_getting']?>">
									        <label>Amount Getting $</label>
									    </div> 
									    
					</div>
	    			
	    		</div>
	    		<div style="height: 14px"></div>
	    		<div class="row">
									
									<div class="col-sm form-inline" >
										<!-- Default checkbox -->
											<div class="form-check mr-3">
												<label>AWS: </label>
											</div>
										    <div class="form-check mr-3">
										        <input name="sixth_form_aws" class="with-gap" type="radio" <?php if($rows['sixth_form_aws']=='1') {echo "checked='checked'";} ?> id="radioaws" value="1"  required>
										        <label for="radioaws" >Yes</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="sixth_form_aws" class="with-gap" type="radio" <?php if($rows['sixth_form_aws']=='0') {echo "checked='checked'";} ?> id="radioawsno" value="0">
										        <label for="radioawsno" >No</label>
										    </div>
										    
									</div>
									<div class="col-sm sixth_awsCLASS" style="display: none;">
										<div class="md-form ">
									        <input name="sixth_form_estimated_date2" id="sixth_form_estimated_date2"  type="text"  class="form-control" maxlength="5" required value="<?php echo $rows['sixth_form_estimated_date2']; ?>">
									        <label for="sixth_form_estimated_date2">Estimated Month (DD-MM)</label>
									    </div> 
									    
									</div>
									<div class="col-sm sixth_awsCLASS" style="display: none;">
										<div class="md-form" >
									        <input name="sixth_form_amount_getting2" id="sixth_form_amount_getting2" min="1" type="number"  class="form-control" required value="<?php echo $rows['sixth_form_amount_getting2']?>">
									        <label for="sixth_form_amount_getting2">Amount Getting $</label>
									    </div> 
									    
									</div>
									
				</div>
				<div style="height: 14px"></div>
				<div class="row">
					<div class="col-sm " >
						
						Any other source of income <br>
						<input name="sixth_form_repayment_yes" class="with-gap" type="radio" <?php if($rows['sixth_form_repayment_yes']=='1') {echo "checked='checked'";} ?> id="radiorep" value="1" required>
						<label for="radiorep" >Yes</label>
										    
										        <input name="sixth_form_repayment_yes" class="with-gap" type="radio" <?php if($rows['sixth_form_repayment_yes']=='0') {echo "checked='checked'";} ?> id="radiorep2" value="0">
										        <label for="radiorep2" >No</label>
										    
					</div>

					<div class="col-sm form-inline sixth_income_sourceClass" style="display: none;">
											<!-- Default checkbox -->
												<select class="custom-select" name="sixth_form_parttime_job" required>
													<option value="">Select</option>
													<option value="1" <?php if($rows['sixth_form_parttime_job']=='1') {echo "selected='selected'";} ?>>Part Time Job</option>
													<option value="2" <?php if($rows['sixth_form_parttime_job']=='2') {echo "selected='selected'";} ?>>Investment Return</option>
													<option value="3" <?php if($rows['sixth_form_parttime_job']=='3') {echo "selected='selected'";} ?>>CPF Withdrawer</option>
													<option value="4" <?php if($rows['sixth_form_parttime_job']=='4') {echo "selected='selected'";} ?>>Property Rental/Sales</option>
													<option value="5" <?php if($rows['sixth_form_parttime_job']=='5') {echo "selected='selected'";} ?>>Other</option>
												</select>
												
											    
					</div>	
					<div class="col-sm  sixth_form_property_saleClass" style="display: none;">
											<div class="md-form " >
										        Other
										        <input name="sixth_form_other2" type="text"  class="" value="<?php echo $rows['sixth_form_other2']?>">
										        
										    </div> 
					</div>	
					<div class="col-sm sixth_income_sourceClass" >
											<div class="md-form" >
												
											<select name="sixth_form_monthly" id="sixth_form_monthly" class="custom-select">
												<option value="">Select</option>
												<option value="1" <?php if($rows['sixth_form_monthly']=='1') {echo "selected='selected'";} ?>>Monthly</option>
												<option value="2" <?php if($rows['sixth_form_monthly']=='2') {echo "selected='selected'";} ?>>One Time Amount</option>
											</select>
											</div>	
					</div>
					<div class="col-sm sixth_income_sourceClass " style="display: none;">
											<div class="md-form" >
												salary On which day/Date of receiving
												<input type="number" min="1" max="31" maxlength="2" name="sixth_form_whichdayofthemonth" id="sixth_form_whichdayofthemonth" class="" value="<?php echo $rows['sixth_form_whichdayofthemonth']?>">
												
										    </div> 
					</div>	
					<div class="col-sm sixth_income_sourceClass " style="display: none;">
											<div class="md-form">
										    	<input type="text" maxlength="5" name="sixth_form_receive_payment" id="sixth_form_receive_payment" class="form-control" value="<?php echo $rows['sixth_form_receive_payment']?>">
												<label for="sixth_form_receive_payment">Date of receiving payment(DD-MM)</label>
										    </div>
					</div>
					<div class="col-sm sixth_income_sourceClass sixth_form_amount_recevingCLASS">
											 
										    <div class="md-form" >
										        
										        <input name="sixth_form_amount_receving" min="1" type="number"  class="form-control" required value="<?php echo $rows['sixth_form_amount_receving']?>">
										        <label >Amount Receiving $</label>
										    </div> 
					</div>
																												    
				</div>

				<div class="row">
	    			<div class="col-sm md-form">
	    				Your Work Place
	    				<select class="custom-select" name="sixth_form_main_office">
				    		<option value="">Select Work Place</option>
				    		<option value="1" <?php if($rows['sixth_form_main_office']=='1') {echo "selected='selected'";} ?>>Main Office</option>
				    		<option value="2" <?php if($rows['sixth_form_main_office']=='2') {echo "selected='selected'";} ?>>Branch/Retails</option>
				    		<option value="3" <?php if($rows['sixth_form_main_office']=='3') {echo "selected='selected'";} ?>>Work Site</option>
				    		<option value="4" <?php if($rows['sixth_form_main_office']=='4') {echo "selected='selected'";} ?>>Others</option>
				    	</select>
	    			</div>
	    			<div class="col-sm md-form">
	    				Co. Building Type
	    				<select class="custom-select" name="sixth_form_company_owned">
				    		<option value="">Select</option>
				    		<option value="1" <?php if($rows['sixth_form_company_owned']=='1') {echo "selected='selected'";} ?>>Company Owned</option>
				    		<option value="2" <?php if($rows['sixth_form_company_owned']=='2') {echo "selected='selected'";} ?>>HDB Shop/Shop House</option>
				    		<option value="3" <?php if($rows['sixth_form_company_owned']=='3') {echo "selected='selected'";} ?>>Shopping CTR</option>
				    		<option value="4" <?php if($rows['sixth_form_company_owned']=='4') {echo "selected='selected'";} ?>>Other</option>
				    	</select>
	    			</div>
	    			<div class="col-sm md-form">
	    				Retails/Site Address
	    				<input name="sixth_form_retails" type="text"  class="" required value="<?php echo $rows['sixth_form_retails']?>">
	    			</div>
	    			<div class="col-sm md-form">
	    				Floor - Unit No <br>
	    				<input name="sixth_form_unit" id="sixth_form_unit" type="text"  class="" maxlength="9" value="<?php echo $rows['sixth_form_unit']?>">
										       
	    			</div>
	    			<div class="col-sm md-form">
	    				Postcode<br>
	    				<input name="sixth_form_postcode" type="number"  class="no-spin" maxlength="6"  value="<?php echo $rows['sixth_form_postcode']?>">
										      
	    			</div>
	    		</div>
	    		<div class="row">
	    			<div class="col-sm md-form">
	    				Director Superior Name<br>
	    				<input name="sixth_form_director" id="sixth_form_director" type="text"  class="" required value="<?php echo $rows['sixth_form_director']?>">
									        
	    			</div>
	    			<div class="col-sm md-form">
	    				Position<br>
	    				<input name="sixth_form_director_pos" type="text"  class="" required value="<?php echo $rows['sixth_form_director_pos']?>">
									       
	    			</div>
	    			<div class="col-sm md-form">
	    				HP/Tel<br>
	    				<input name="sixth_form_hp" id="sixth_form_hp" type="number"  class="no-spin" minlength="8" maxlength="8" required value="<?php echo $rows['sixth_form_hp']?>">
									       
	    			</div>
	    			
	    		</div>
	    		<div class="row">
					<div class="col-sm">
						<div class="md-form" >
							<p style="text-transform: uppercase;">Lets us know your loan details</p>										        
									        
						</div>
					</div>
				</div>
	    		<div class="row">
	    			<div class="col-sm md-form">
	    				Amount Require $<br>
	    				<input name="sixth_form_amount_needed" min="1" type="number"  class="" required value="<?php echo $rows['sixth_form_amount_needed']?>">
									        
	    			</div>
	    			<div class="col-sm md-form">
	    				Purpose Of Loan<br>
	    				<input name="sixth_form_purpose" type="text"  class="" required value="<?php echo $rows['sixth_form_purpose']?>">
									       
	    			</div>
	    			
	    			<div class="col-sm" >
	    								Do you processed any Credit Card/Personal Loans?
										    <br>
										        <input name="sixth_form_creditcard" class="with-gap" type="radio" <?php if($rows['sixth_form_creditcard']=='1') {echo "checked='checked'";} ?> id="radio42" value="1" required>
										        <label for="radio42" >Yes</label>
										    
										        <input name="sixth_form_creditcard" class="with-gap" type="radio" <?php if($rows['sixth_form_creditcard']=='0') {echo "checked='checked'";} ?> id="radio43" value="0">
										        <label for="radio43" >No</label>
										    
					</div>
	    			
			    			<div class="col-sm md-form sixth_form_cc" style="display: none;">
			    				Total Banks outstanding $<br>
			    				<input name="sixth_form_total_outstanding" min="1" type="number"  class="" value="<?php echo $rows['sixth_form_total_outstanding']?>">
											       
			    			</div>
			    			<div class="col-sm md-form sixth_form_cc" style="display: none;">
			    				Bank Monthly Repayment Amount $	  <br>  				
			    				<input name="sixth_form_current_rep_amount" min="1" type="number"  class="" required value="<?php echo $rows['sixth_form_current_rep_amount']?>">
			    			</div>
	    			
	    		</div>
	    		<div class="row">
									<div class="col-sm">
										<div class="md-form" >
											Outstanding loan from moneylender<br>
									        <input name="sixth_form_moneylen_amt" type="text"  class="" disabled="" style="border: none;">
									        
									    </div>
									</div>
										<div class="col-sm form-inline" >
										    <div class="form-check mr-3">
										        <input name="sixth_form_ml" class="with-gap" type="radio" <?php if($rows['sixth_form_ml']=='1') {echo "checked='checked'";} ?> id="radio44" value="1" required>
										        <label for="radio44" >Yes</label>
										    </div>
										    <div class="form-check mr-3">
										        <input name="sixth_form_ml" class="with-gap" type="radio" <?php if($rows['sixth_form_ml']=='0') {echo "checked='checked'";} ?> id="radio45" value="0">
										        <label for="radio45" >No</label>
										    </div>
									</div>
									<div class="col-sm md-form"></div>
					    			<div class="col-sm md-form"></div>
					    			<div class="col-sm md-form"></div>
				</div>
				<div id="sixth_form_mlid" style="display: none; border: 1px solid #ccc;padding: 5px;">	
								<div class="row" >
									<div class="col-sm">
										<div class="md-form" >
										(Include our company). If (YES), please specify below in details.	
										</div>	

									</div>
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form">
									        Loan Date
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        Name of Moneylender
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        Loan Amount Taken
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									    	Payment Mode
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        No. of installment
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        Amount payable
									    </div>
									</div>
									
								</div> 
								<?php 
									//sixth_form_loan_date extract
									if(isset($rows['sixth_form_loan_date'])){

										$sixth_form_loan_date = $rows['sixth_form_loan_date'];
										$sixth_form_loan_date1 = explode('<br />', $sixth_form_loan_date);
										$sixth_form_loan_date2 = '';
										$sixth_form_loan_date3 = '';
										$sixth_form_loan_date4 = array();
										$p=1;
										foreach ($sixth_form_loan_date1 as $key => $value) {
											$sixth_form_loan_date2 = explode(',', $value);
											if(count($sixth_form_loan_date2)==6){
												$loan_date = $sixth_form_loan_date3["loan_date"] = explode(': ', $sixth_form_loan_date2[0]);
												$name_of_m = $sixth_form_loan_date3["name_of_m"] = explode(': ', $sixth_form_loan_date2[1]);
												$loan_amt = $sixth_form_loan_date3["loan_amt"] = explode(': ', $sixth_form_loan_date2[2]);
												$installment = $sixth_form_loan_date3["installment"] = explode(': ', $sixth_form_loan_date2[3]);
												$insta_duration = $sixth_form_loan_date3["insta_duration"] = explode(': ', $sixth_form_loan_date2[4]);
												$insta_amt = $sixth_form_loan_date3["insta_amt"] = explode(': ', $sixth_form_loan_date2[5]);

												?>
												<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        <input name="sixth_form_loan_date[]" id="sixth_form_loan_date<?php echo $p;?>" type="text"  class="form-control sixth_form_loan_date" required value="<?php echo $loan_date[1]; ?>">
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        <input name="sixth_form_name_of_m[]" id="sixth_form_name_of_m" type="text"  class="form-control sixth_form_name_of_m" required value="<?php echo $name_of_m[1]; ?>">
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        <input name="sixth_form_loan_amt[]" min="1" type="number"  class="form-control sixth_form_loan_amt" required value="<?php echo $loan_amt[1]; ?>">
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        <div class="form-group">
		                                        <select class="custom-select sixth_form_installment" name="sixth_form_installment[]" required>
		                                        	<option value="">Select</option>
		                                        	<option value="1" <?php if($installment[1]=='1'){ echo "selected='selected'"; }?>>1 Time</option>
		                                            <option value="2" <?php if($installment[1]=='2'){ echo "selected='selected'"; }?>>Monthly</option>
		                                            <option value="3" <?php if($installment[1]=='3'){ echo "selected='selected'"; }?>>Payday</option>
		                                            <option value="4" <?php if($installment[1]=='4'){ echo "selected='selected'"; }?>>Biweekly</option>
		                                            <option value="5" <?php if($installment[1]=='5'){ echo "selected='selected'"; }?>>Weekly</option>
		                                        </select>
                                    		</div>
									    </div>
									</div>
									<div class="col-sm">
												<div class="md-form" >
											       <input name="sixth_form_insta_duration[]" type="number" min="1"  class="form-control sixth_form_insta_duration" required value="<?php echo $insta_duration[1]; ?>">
											       <label>x</label>
											    </div>
											</div>
											<div class="col-sm">
												<div class="md-form" >
											       <input name="sixth_form_insta_amt[]" min="1" type="number"  class="form-control sixth_form_insta_amt" required value="<?php echo $insta_amt[1]; ?>">
											       <label>$</label>
											    </div>
											</div>
									
								</div>
												<?php $p++;

											}
											
													
										}
									}else{
										//SHOW AT LEAST ONE ROW
										?>
										<div class="row">
											<div class="col-sm">
												<div class="md-form" >
											        <input name="sixth_form_loan_date[]" id="sixth_form_loan_date" type="text"  class="form-control sixth_form_loan_date" required>
											    </div>
											</div>
											<div class="col-sm">
												<div class="md-form" >
											        <input name="sixth_form_name_of_m[]" id="sixth_form_name_of_m" type="text"  class="form-control sixth_form_name_of_m" required>
											    </div>
											</div>
											<div class="col-sm">
												<div class="md-form" >
											        <input name="sixth_form_loan_amt[]" min="1" type="number"  class="form-control sixth_form_loan_amt" required>
											    </div>
											</div>
											<div class="col-sm">
												<div class="md-form" >
											        <div class="form-group">
				                                        <select class="custom-select sixth_form_installment" name="sixth_form_installment[]" required>
				                                        	<option value="">Select</option>
				                                        	<option value="1">1 Time</option>
				                                            <option value="2">Monthly</option>
				                                            <option value="3">Payday</option>
				                                            <option value="4">Biweekly</option>
				                                            <option value="5">Weekly</option>
				                                        </select>
		                                    		</div>
											    </div>
											</div>
											<div class="col-sm">
														<div class="md-form" >
													       <input name="sixth_form_insta_duration[]" type="number" min="1"  class="form-control sixth_form_insta_duration" required>
													       <label>x</label>
													    </div>
													</div>
													<div class="col-sm">
														<div class="md-form" >
													       <input name="sixth_form_insta_amt[]" min="1" type="number"  class="form-control sixth_form_insta_amt" required>
													       <label>$</label>
													    </div>
													</div>
											
										</div>
										<?php
									}
											

								?>
								
								<div id='sixthcustomFields'></div>
								<div class="row">
									<div class="col-sm text-left">
										<button class="btn btn-default addrow" type="button">Add Roll</button>  
									</div>
								</div>
							</div>
				</section>				
				<!--third form-->
			<section class="borrower-emp-form">
				<div class="row">
									<div class="col-sm form-inline" >
										    <div class="form-check mr-3">
										    	Override? 
										    	<input name="override" class="with-gap" type="radio" <?php if($rows['override']=='1') {echo "checked='checked'";} ?> id="radio_override" value="1" >
										        <label for="radio_override" >Yes</label>
										    </div>
										    <div class="form-check mr-3">
										        <input name="override" class="with-gap" type="radio" <?php if($rows['override']=='0') {echo "checked='checked'";} ?> id="radio_override2" value="0">
										        <label for="radio_override2" >No</label>
										    </div>

									</div>
									<div class="col-sm text-left card" style="border: 1px solid #c0c0c0; margin: 20px 20px 20px 0px; padding: 20px; ">
										<?php 
											$chk=false;
											foreach ($call_number as $key => $value) {
												if($value!=''){
													echo "<div style='color:#fc4b6c'>".$value."</div>";
													$chk = true;
												}
											}
											if(!$chk){  echo "<div style='color:#28a745'>No validation error found for this borrower</div>"; }
										?>
										 
									</div>
						
						<div class="col-sm md-form">
										Loan Status
										<select name="formstatus" class="custom-select">
											<option value="0" <?php if($rows['formstatus']=='0') {echo "selected='selected'";} ?>>Pending</option>
											<option value="2" <?php if($rows['formstatus']=='2') {echo "selected='selected'";} ?>>Reject</option>
											<option value="3" <?php if($rows['formstatus']=='3') {echo "selected='selected'";} ?>>Cancelled</option>
											<option value="1" <?php if($rows['formstatus']=='1') {echo "selected='selected'";} ?>>Approved</option>
											<option value="4" <?php if($rows['formstatus']=='4') {echo "selected='selected'";} ?>>Expired</option>
										</select>
						</div>	
						<div class="col-sm form-group md-form">
										Remark <br>
										<textarea class="rounded-0" rows="3" name="borrower_remarks" id="borrower_remarks"><?php echo $borrower_remarks;?></textarea>
									</div>	
						<div class="col-sm md-form">
										
									        Follow up Date <br>
									        <input name="followup_date" id="followup_date" type="text"  class="" value="<?php echo date("d-m-Y", strtotime($rows['followup_date'])); ?>">
									        
									    
									</div>										
					</div>
				<div class="row">
	    			
	    			<div class="col-sm md-form">Amount Approved<br>
	    				<input name="amount_approved" type="text"  class=""  value="<?php echo $rows['amount_approved']?>">
									       
	    			</div>
	    			<div class="col-sm md-form">
	    				Proposed Plan<br>
	    				<input name="proposed_plan" type="text"  class=""  value="<?php echo $rows['proposed_plan']?>">
									       
	    			</div>
	    			<div class="col-sm md-form">
	    				Risk Assessment(PMFT)
											
									        <select name="risk_assesment" id="risk_assesment" class="custom-select">
											<option value="1" <?php if($rows['risk_assesment']=='1') {echo "selected='selected'";} ?>>Low</option>
											<option value="2" <?php if($rows['risk_assesment']=='2') {echo "selected='selected'";} ?>>Medium</option>
											<option value="3" <?php if($rows['risk_assesment']=='3') {echo "selected='selected'";} ?>>High</option>
										</select>
	    			</div>
	    			<div class="col-sm md-form">
	    				Customer Source of fund for his repayment<br>
	    				<input name="source_of_found" type="text"  class=""  value="<?php echo $rows['source_of_found']?>">
									        
	    			</div>
	    		</div>
	    		<div class="row">
									<div class="col-sm">
										Interview end Time: <?php echo date("h:i:s a", strtotime($rows['updated_at'])); ?>
									</div>
								</div>
				<div class="row">
	    			<div class="col-sm md-form"></div>
	    			<div class="col-sm md-form"></div>
	    			<div class="col-sm md-form"></div>
	    			<div class="col-sm md-form"></div>
	    			<div class="col-sm md-form"></div>
	    		</div>				
				</section>				
				<!--third form-->
	    	<!--third form ends --> 


    	</div>
    	</div>

	<!--GLOBAL FIELDS TO ALL FORMS-->
	
	<input type="hidden" name="lid" value=""> 
	<section>
		<div class="row formtypeonebutton" style="display: none; margin-bottom: 45px;">
			<div class="col-sm text-center">
				<button class="btn btn-default " type="submit">Save</button>  
				<button class="btn btn-danger" onclick="location.href='<?php echo site_url(); ?>/online_application'" type="button">Cancel</button>  
				
			</div>
		</div>
	</section>
	</form>
	
	<!--GLOBAL FIELDS TO ALL FORMS-->

<form class="globalfttwo" id="globalfttwo" method="post" action="<?php echo site_url()."/online_application_cap/staffedit";?>" accept-charset="UTF-8"  novalidate style="display: none;">




	<!--form 2 starts here-->
		<div class="container-fluid" style="margin-top: 2%; ">
    		<div class="card card-body">
    			<div class="row ">
					<div class="col-sm-12">
						<p class="h3 text-center mb-4">NEW CUSTOMER FORM - HELPER</p>
					</div>
				</div>

				<!--Code starts here-->
				<section class="twelth-form">
	    		<div class="row">
	    			<div class="col-sm md-form">
	    				Name/Pangalan <br>
	    				<input name="twelth_form_name"  id="f" type="text"  class="validate" required value="<?php echo $rows['twelth_form_name']?>">

									        
	    			</div>
	    			<div class="col-sm md-form">
	    				<span style="text-transform: capitalize;">Handphone/Telephono</span>
	    				<br>
	    				<input name="twelth_form_handphone" type="number"  class="no-spin" minlength="8" maxlength="8" required value="<?php echo $rows['twelth_form_handphone']?>">
									        
	    			</div>
	    			<div class="col-sm md-form">
	    				<span style="text-transform: capitalize;">FIN NO.</span>
	    				<br>
	    				<input name="twelth_form_finno" id="twelth_form_finno" type="text"  class="" required value="<?php echo $rows['twelth_form_finno']?>">
									        
	    			</div>
	    			<div class="col-sm md-form">
	    				
	    				<input name="eightth_form_female" class="with-gap" type="radio" <?php if($rows['eightth_form_female']=='1') {echo "checked='checked'";} ?> id="radio46" value="1"><label>Female/Babae</label>
										       
	    			</div>
	    			<div class="col-sm md-form">
	    				Race/Lahi
						<?php echo $eightthformrace;  ?>
	    			</div>
	    		</div>
	    	</section>

	    	<section class="eightth-form">
	    		<div id="work_permit_helper" >
									<div class="row">
										<div class="col-sm">
											<div class="md-form" >
										        Date of Application <br>
										        <input name="eightth_form_doa" id="eightth_form_doa" type="text" class="" value="<?php echo date("d-m-Y", strtotime($rows['eightth_form_doa'])); ?>">
										        
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        Work Permit Number <br>
										        <input name="eightth_form_work_permit" id="eightth_form_work_permit" type="text"  class="" value="<?php echo $rows['eightth_form_work_permit']?>" maxlength="9">
										        
										    </div>
										</div>
										

										<div class="col-sm">
											<div class="md-form" >
										        Work Pass Serial No.
										        <input name="eightth_form_work_passsr" id="eightth_form_work_passsr" type="text"  class="" value="<?php echo $rows['eightth_form_work_passsr']?>" maxlength="9">
										        
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        Passport Expire Date
										        <input name="eightth_form_passexp_date" id="eightth_form_passexp_date" type="text" class="" value="<?php echo date("d-m-Y", strtotime($rows['eightth_form_passexp_date'])); ?>">
										        
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        Work Pass Expiry Date
										        <input name="eightth_form_workpassexp_date" id="eightth_form_workpassexp_date" type="text" class="" value="<?php echo date("d-m-Y", strtotime($rows['eightth_form_workpassexp_date'])); ?>">
										        
										    </div>
										</div>
										
									</div>
									
								</div>
	    		<div class="row">
	    			<div class="col-sm md-form">Date Of Birth/Araw ng kapanganakan <br> (DD-MM-YYYY)
	    				<br>
	    				<input name="eightth_form_dob" id="eightth_form_dob" type="text"  class="" id="doba" maxlength="10" required value="<?php echo date("d-m-Y", strtotime($rows['eightth_form_dob'])); ?>">
									        
	    			</div>
	    			<div class="col-sm md-form">
	    				 Marital status
	    				<select class="custom-select" name="eightth_form_mstatus">
				    		<option value="">Select Marital status</option>
				    		<option value="1" <?php if($rows['eightth_form_mstatus']=='1') {echo "selected='selected'";} ?>>Single</option>
				    		<option value="2" <?php if($rows['eightth_form_mstatus']=='2') {echo "selected='selected'";} ?>>Married</option>
				    		<option value="3" <?php if($rows['eightth_form_mstatus']=='3') {echo "selected='selected'";} ?>>Divorced</option>
				    		<option value="4" <?php if($rows['eightth_form_mstatus']=='4') {echo "selected='selected'";} ?>>Widowed</option>
				    	</select>
	    				


	    			</div>
	    			<div class="col-sm md-form">
	    				Which day off Day
	    				<select class="custom-select" name="eightth_form_offday">
				    		<option value="">Select</option>
				    		<option value="1" <?php if($rows['eightth_form_offday']=='1') {echo "selected='selected'";} ?>>1 Sunday/Month</option>
				    		<option value="2" <?php if($rows['eightth_form_offday']=='2') {echo "selected='selected'";} ?>>Every Sunday</option>
				    		<option value="3" <?php if($rows['eightth_form_offday']=='3') {echo "selected='selected'";} ?>>Any Day</option>
				    		
				    	</select>
	    			</div>
	    			<div class="col-sm md-form"></div>
	    			<div class="col-sm md-form"></div>
	    		</div>
	    		<div class="row">
	    			<div class="col-sm md-form">
	    				Hand Phone/Telepono 1
	    				<input name="eightth_form_handphone" id="eightth_form_handphone" type="number"  class="no-spin" minlength="8" maxlength="8" required value="<?php echo $rows['twelth_form_handphone']?>" >
									        
	    			</div>
	    			<div class="col-sm md-form">
	    				Hand Phone/Telepono 2
	    				<input name="eightth_form_handphone2" id="eightth_form_handphone2" type="number"  class=" no-spin" minlength="8" maxlength="8" value="<?php echo $rows['eightth_form_handphone2']?>">
									        <label for="eightth_form_handphone2"></label>
	    			</div>
	    			<div class="col-sm md-form">
	    				How you get to know us
	    				<select name="eightth_form_know_us" id="eightth_form_know_us" class="custom-select">
											<option value="0" <?php if($rows['eightth_form_know_us']=='0') {echo "selected='selected'";} ?>>Select</option>
											<option value="1" <?php if($rows['eightth_form_know_us']=='1') {echo "selected='selected'";} ?>>www.onehourloan.sg</option>
											<option value="2" <?php if($rows['eightth_form_know_us']=='2') {echo "selected='selected'";} ?>>Google search</option>
											<option value="3" <?php if($rows['eightth_form_know_us']=='3') {echo "selected='selected'";} ?>>Friend recommend</option>
											<option value="4" <?php if($rows['eightth_form_know_us']=='4') {echo "selected='selected'";} ?>>Walk in</option>
											<option value="5" <?php if($rows['eightth_form_know_us']=='5') {echo "selected='selected'";} ?>>Existing customer</option>
											<option value="6" <?php if($rows['eightth_form_know_us']=='6') {echo "selected='selected'";} ?>>Other</option>
										</select>
	    			</div>
	    			<div class="col-sm md-form">
	    				Are you a Bankruptcy? <br>
	    				<input name="eightth_form_bankrupt" class="with-gap" type="radio" <?php if($rows['eightth_form_bankrupt']=='1') {echo "checked='checked'";} ?> id="radio54" value="1" required>
						<label for="radio54" >Yes</label>
						<input name="eightth_form_bankrupt" class="with-gap" type="radio" <?php if($rows['eightth_form_bankrupt']=='0') {echo "checked='checked'";} ?> id="radio55" value="0">
						<label for="radio55" >No</label>
	    			</div>
	    			<div class="col-sm md-form eightth_form_bankruptClass">
	    				If yes, please specify <br>
	    				<input name="eightth_form_specify" id="eightth_form_specify" type="text"  class="" required value="<?php echo $rows['eightth_form_specify']?>">
									        
	    			</div>
	    		</div>
	    		<div class="row">
	    			<div class="col-sm md-form">
	    				Home town address/Address ng Pilipinas/Alamat Rumah Indonesia <br>
	    				<input name="eightth_form_ph_address" type="text"  class="" value="<?php echo $rows['eightth_form_ph_address']?>">
	    			</div>
	    			<div class="col-sm md-form">
	    				Postal Code / Kode Pos <br>
	    				<input name="eightth_form_postalcode" type="number" maxlength="6"  class=" no-spin"  value="<?php echo $rows['eightth_form_postalcode']?>">
	    			</div>
	    			<div class="col-sm md-form">
	    				<input  name="eightth_form_address_emp" class="with-gap" type="radio" <?php if($rows['eightth_form_address_emp']=='1') {echo "checked='checked'";} ?> id="radstay" required value="1">
										        <label for="radstay" >Stay with employer/Bahay ng employer</label>
	    			</div>
	    			<div class="col-sm md-form">
	    				<input name="eightth_form_address_emp" class="with-gap" type="radio" <?php if($rows['eightth_form_address_emp']=='2') {echo "checked='checked'";} ?> id="radrent" value="2">
										        <label for="radrent" >Renting / Upa ng bahay</label>
	    			</div>
	    			<div class="col-sm md-form"></div>
	    		</div>
	    		<div class="row eightth_form_empClass" style="display: none;">
									<div class="col-sm">
										<div class="md-form" >
											Pls Provide if got both address/ Lbigay lahat ng address

										</div>
									</div>
				</div>
				<div class="eightth_form_empClass" style="display:none;padding: 5px; border: 1px solid #CCC;">
									<div class="row">
										<div class="col-sm">
											<div class="md-form" >
										        Employer Address <br>
										        <input name="eightth_form_emp_add" type="text"  class="" required value="<?php echo $rows['eightth_form_emp_add']?>">
										       
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        Floor - Unit No <br>
										        <input name="eightth_form_unitno" id="eightth_form_unitno" type="text"  class="" value="<?php echo $rows['eightth_form_unitno']?>" maxlength="9">
										        
										    </div> 
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        Postcode <br>
										        <input name="eightth_form_postcode" type="number"  class=" no-spin" maxlength="6"  required value="<?php echo $rows['eightth_form_postcode']?>">
										       
										    </div> 
										</div>
										<div class="col-sm md-form">
											Residential Type <br>
												<select class="custom-select" name="eightth_form_rtypeaddress">
										    		<option value="">Select</option>
										    		<option value="1" <?php if($rows['eightth_form_rtypeaddress']=='1') {echo "selected='selected'";} ?>>Landed</option>
										    		<option value="2" <?php if($rows['eightth_form_rtypeaddress']=='2') {echo "selected='selected'";} ?>>Condo/Private Apt</option>
										    		<option value="3" <?php if($rows['eightth_form_rtypeaddress']=='3') {echo "selected='selected'";} ?>>HDB Flat</option>
										    	</select>
										</div>
									</div>
									<div class="row">
										<div class="col-sm">
											&nbsp;
										</div>
									</div>
									
				</div>
				<div class="eightth_form_rentClass" style="display:none; padding: 5px; border: 1px solid #CCC;">
									<div class="row">
										<div class="col-sm">
											<div class="md-form">
										        Rental Address <br>
										        <input name="eightth_form_resi_add" type="text"  class="" required value="<?php echo $rows['eightth_form_resi_add']?>">
										        
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        Floor - Unit No <br>
										        <input name="eightth_form_unitno2" id="eightth_form_unitno2" type="text"  class="" value="<?php echo $rows['eightth_form_unitno2']?>" >
										        
										    </div> 
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        Postcode <br>
										        <input name="eightth_form_postcode2" type="number"  class="no-spin" maxlength="6"  required value="<?php echo $rows['eightth_form_postcode2']?>">
										       
										    </div> 
										</div>
										<div class="col-sm md-form">
											Residential Type <br>
												<select class="custom-select" name="eightth_form_rtypeaddress2">
										    		<option value="">Select</option>
										    		<option value="1" <?php if($rows['eightth_form_rtypeaddress2']=='1') {echo "selected='selected'";} ?>>Landed</option>
										    		<option value="2" <?php if($rows['eightth_form_rtypeaddress2']=='2') {echo "selected='selected'";} ?>>Condo/Private Apt</option>
										    		<option value="3" <?php if($rows['eightth_form_rtypeaddress2']=='3') {echo "selected='selected'";} ?>>HDB Flat</option>
										    	</select>
										</div>
									</div>
									<div class="row">
										<div class="col-sm">
											&nbsp;
										</div>
									</div>

				</div>
				<div class="row">
									<div class="col-sm"><br>
										<p style="text-transform: uppercase;">Your Job / Detalye ng trabaho</p>
									</div>
								</div>
	    		<div class="row">
	    			<div class="col-sm md-form">
	    				Employer Name / Pangalan ng Amo
	    				<input name="nineth_form_emp_name" id="nineth_form_emp_name" type="text"  class="" required value="<?php echo $rows['nineth_form_emp_name']?>">
									        
	    			</div>
	    			<div class="col-sm form-inline" >
										<!-- Default checkbox -->
										    <div class="form-check mr-3">
										        <input name="nineth_form_sex" class="with-gap" type="radio" <?php if($rows['nineth_form_sex']=='1') {echo "checked='checked'";} ?> id="radio_91" required value="1">
										        <label for="radio_91" >Female</label>
										    </div>
										    <div class="form-check mr-3">
										        <input name="nineth_form_sex" class="with-gap" type="radio" <?php if($rows['nineth_form_sex']=='2') {echo "checked='checked'";} ?> id="radio_92" value="2">
										        <label for="radio_92" >Male</label>
										    </div>

										    
										    
									</div>
	    			<div class="col-sm md-form">
	    				Race
	    				<?php echo $eightthformnationality;  ?>
	    			</div>
	    			<div class="col-sm md-form">Employer Home No / Amo No
	    				<input name="nineth_form_emp_home" min="1" type="number"  class="" value="<?php echo $rows['nineth_form_emp_home']?>">
									     
	    			</div>
	    			<div class="col-sm md-form">Monthly Income / Buwanang sahod $
	    				<input name="nineth_form_monthly_income" min="1" type="number"  class="" required value="<?php echo $rows['nineth_form_monthly_income']?>">
									        
	    			</div>
	    		</div>
	    		<div class="row">
	    			<div class="col-sm md-form">
	    				Annual Income ($)
	    				<input name="nineth_form_annual_income" min="1" type="number"  class="" value="<?php echo $rows['nineth_form_annual_income']?>">
	    			</div>
	    			<div class="col-sm md-form">
	    				Payday on which day (1) <br> 
	    				<input max="31" name="nineth_form_payday1" type="number"  class="no-spin" value="<?php echo $rows['nineth_form_payday1']?>">
											        
	    			</div>
	    			<div class="col-sm md-form">
	    				Payday on which day (2) <br>
	    				<input max="31" name="nineth_form_payday2" type="number"  class="no-spin" value="<?php echo $rows['nineth_form_payday2']?>" >
											        
	    			</div>
	    			<div class="col-sm md-form">
	    				Length of current job: Year <br>
	    				<input name="nineth_form_year" min="0" max="100" type="number"  class="" required value="<?php echo $rows['nineth_form_year']?>">
	    			</div>
	    			<div class="col-sm md-form">
	    				Length of current job: Month <br>
	    				<input name="nineth_form_month" min="0" max="11" type="number"  class="" required value="<?php echo $rows['nineth_form_month']?>">
	    			</div>
	    		</div>
	    		<div class="row">
	    			<div class="col-sm md-form">
	    				Total Years working in SG: Year <br>
	    				<input name="nineth_form_year1" min="0" max="100"
  											type="number"  class="" required value="<?php echo $rows['nineth_form_year1']?>">
	    			</div>
	    			<div class="col-sm md-form">
	    				Total Years working in SG: Month <br>
	    				<input name="nineth_form_month2" min="0" max="11" type="number"  class="" required value="<?php echo $rows['nineth_form_month2']?>">
	    			</div>
	    			<div class="col-sm md-form">Employment Agency Name <br>
	    				<input name="nineth_form_agency_name" type="text"  class=""  value="<?php echo $rows['nineth_form_agency_name']?>">
									       
	    			</div>
	    			<div class="col-sm md-form">Person Incharge <br>
	    				<input name="nineth_form_person" type="text"  class=""  value="<?php echo $rows['nineth_form_person']?>">
									        
	    			</div>
	    			<div class="col-sm md-form">Contact <br>
	    				<input name="nineth_form_contact" type="number" class=""  value="<?php echo $rows['nineth_form_contact']?>">
									        
	    			</div>
	    		</div>
	    		<div class="row">
									<div class="col-sm"><br>
										<p style="text-transform: uppercase;">Next of kin details/malapit na kamaq-anak detalye</p>
										<br>
									</div>
								</div>
								<div class="row">
									<div class="col-sm">
										If Married, details must be Spouse/child/parent/ 
									</div>
									<div class="col-sm">
										Kung kasal detalye dapat Asawa/Anak/Magulang Para sa
									</div>
								</div>
								
								<div class="row">
									<div class="col-sm">
										For Single/divorce, details must be Parent/Sibling /
									</div>
									<div class="col-sm">
										Walang asawa, detalye dapat Magulang/Kapatid
									</div>
								</div>
								<div style="border: 1px solid #ccc; padding: 10px;">
									<div class="row">
										<div class="col-sm">
											<div class="md-form" >
												<input name="nineth_form_name" type="text"  class="form-control" required value="<?php echo $rows['nineth_form_name']?>">
										        <label >Name/Pangalan 1</label>
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="nineth_form_contact" type="text"  class="form-control" required value="<?php echo $rows['nineth_form_contact']?>">
										        <label >Contact/Numero ng Kontak</label>
										    </div> 
										</div>
									</div> 
									<div class="row">
										<div class="col-sm">
											<div class="md-form" >
												<label >Nationality/Nasyonalidad</label><br><br>
										        <?php echo $ninethformnationality;  ?>

										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="nineth_form_occupation" type="text"  class="form-control" value="<?php echo $rows['nineth_form_occupation']?>">
										        <label >Occupation/Okupasyon</label>
										    </div> 
										</div>
									</div>
								</div>
								<div style="border: 1px solid #ccc; padding: 10px;"> 
									<div class="row">
										<div class="col-sm">
											<div class="md-form" >
												<input name="nineth_form_name2" type="text"  class="form-control" required value="<?php echo $rows['nineth_form_name2']?>">
										        <label >Name/Pangalan 2</label>
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="nineth_form_contact2" type="text"  class="form-control no-spin" required value="<?php echo $rows['nineth_form_contact2']?>">
										        <label >Contact/Numero ng Kontak</label>
										    </div> 
										</div>
									</div> 
									<div class="row">
										<div class="col-sm">
											<div class="md-form" >
												 <label >Nationality/Nasyonalidad</label><br><br>
										        <?php echo $ninethformnationality2;  ?>
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="nineth_form_occupation2" type="text"  class="form-control" value="<?php echo $rows['nineth_form_occupation2']?>">
										        <label >Occupation/Okupasyon</label>
										    </div> 
										</div>
									</div> 
								</div> 
				<div class="row">
									<div class="col-sm">
										<div class="md-form">
											<p style="text-transform: uppercase;">Let us know your loan details</p>
										</div>
									</div>
								</div>				
	    		<div class="row">
	    			<div class="col-sm md-form">
						How much do you need/Magkano ang kailangan ($)
						<input name="tenth_form_you_need_amt" min="1" type="number"  class="" required value="<?php echo $rows['tenth_form_you_need_amt']?>">
						</div>
	    			<div class="col-sm md-form">
	    				Purpose of the Loan/Dahilan ng utang <br>
	    				<input name="tenth_form_loan_purpose" type="text"  class="" required value="<?php echo $rows['tenth_form_loan_purpose']?>">
	    			</div>
	    			<div class="col-sm">
										<div class="md-form" >
									        
									        Outstanding loan from moneylender<br>Natitirang utang sa ibang tagapagpahiram ng utang
									    </div>
									</div>
	    			<div class="col-sm form-inline" >
										    <div class="form-check mr-3">
										        <input name="tenth_form_ml" class="with-gap" type="radio" <?php if($rows['tenth_form_ml']=='1') {echo "checked='checked'";} ?> id="radio_98" value="1" required>
										        <label for="radio_98" >Yes</label>
										    </div>
										    <div class="form-check mr-3">
										        <input name="tenth_form_ml" class="with-gap" type="radio" <?php if($rows['tenth_form_ml']=='0') {echo "checked='checked'";} ?> id="radio_99" value="0">
										        <label for="radio_99" >No</label>
										    </div>
									</div>
	    			<div class="col-sm md-form"></div>
	    		</div>
	    		<div style="display: none;" id="tenth_form_dynamicID">
									<div class="row">
										<div class="col-sm">
											<div class="md-form">
												<p style="text-transform: uppercase;">
													If (YES), please specify below in details
												</p>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-sm">
											<div class="md-form" >
												
										        Date<br>Petsa
										    </div>
										</div>
										<div class="col-sm-4">
											<div class="md-form" >
										        Name of Moneylender<br>Pangalan tagapagpahiram
										    </div> 
										</div>
										<div class="col-sm">
											<div class="md-form" >
												 Total Loan Amount<br>Magkano Lahat
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        Payment Mode<br>Paano Magbayad
										    </div> 
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        Numero Instalment
										    </div> 
										</div>
									</div> 
									<?php 
										if(isset($rows['tenth_form_date'])){

										$tenth_form_date = $rows['tenth_form_date'];
										$tenth_form_date1 = explode('<br />', $tenth_form_date);
										$tenth_form_date2 = '';
										$tenth_form_date3 = '';
										$tenth_form_date4 = array();
										$q=1;
										foreach ($tenth_form_date1 as $key => $value) {
											$tenth_form_date2 = explode(',', $value);
											if(count($tenth_form_date2)==6){
												$loan_date = $tenth_form_date3["loan_date"] = explode(': ', $tenth_form_date2[0]);
												$name_of_m = $tenth_form_date3["name_of_m"] = explode(': ', $tenth_form_date2[1]);
												$loan_amt = $tenth_form_date3["loan_amt"] = explode(': ', $tenth_form_date2[2]);
												$installment = $tenth_form_date3["installment"] = explode(': ', $tenth_form_date2[3]);
												$insta_duration = $tenth_form_date3["insta_duration"] = explode(': ', $tenth_form_date2[4]);
												$insta_amt = $tenth_form_date3["insta_amt"] = explode(': ', $tenth_form_date2[5]);
												?>
												<div class="row" >
										<div class="col-sm">
											<div class="md-form" >
												 <input name="tenth_form_date[]" id="tenth_form_date<?php echo $q;?>" type="text"  class="form-control tenth_form_date" required value="<?php echo $loan_date[1]; ?>">
										        <label ></label>
										    </div>
										</div>
										<div class="col-sm-4">
											<div class="md-form" >
										        <input name="tenth_form_name_ml[]" id="tenth_form_name_ml" type="text"  class="form-control tenth_form_name_ml" required value="<?php echo $name_of_m[1]; ?>">
										        <label for="tenth_form_name_ml"></label>
										    </div> 
										</div>
										<div class="col-sm">
											<div class="md-form" >
												 <input name="tenth_form_loan_amount[]" min="1" type="text"  class="form-control tenth_form_loan_amount" required value="<?php echo $loan_amt[1]; ?>">
										        <label ></label>
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        <div class="form-group">
			                                        <select class="custom-select tenth_form_pay_mode" name="tenth_form_pay_mode[]" required>
			                                        	<option value="">Select</option>
			                                        	<option value="1"<?php if($installment[1]==1){ echo "selected='selected'"; } ?>>Weekly</option>
			                                        	<option value="2" <?php if($installment[1]==2){ echo "selected='selected'"; } ?>>Bi-weekly</option>	
			                                        	<option value="3" <?php if($installment[1]==3){ echo "selected='selected'"; } ?>>Monthly</option>
			                                            <option value="4" <?php if($installment[1]==4){ echo "selected='selected'"; } ?>>Payday</option>
			                                        </select>
	                                    		</div>
										    </div> 
										</div>
										<div class="col-sm">
											<div class="row">
												<div class="col-sm">
													<div class="md-form" >
														 <input name="tenth_form_installment[]" type="number" min="1"  class="form-control tenth_form_installment no-spin" required value="<?php echo $insta_duration[1]; ?>">
												        <label >x</label>
												    </div>
												</div>
												<div class="col-sm">
													<div class="md-form" >
														 <input min="1" name="tenth_form_inst_amt[]" type="number"  class="form-control tenth_form_inst_amt no-spin" required value="<?php echo $insta_amt[1]; ?>">
												        <label></label>
												    </div>
												</div>
											</div>
										</div>
									</div>
												<?php
							}
							$q++;
						}
					}else{
						?>
							<div class="row" >
										<div class="col-sm">
											<div class="md-form" >
												 <input name="tenth_form_date[]" id="tenth_form_date" type="text"  class="form-control tenth_form_date" required value="">
										        <label ></label>
										    </div>
										</div>
										<div class="col-sm-4">
											<div class="md-form" >
										        <input name="tenth_form_name_ml[]" id="tenth_form_name_ml" type="text"  class="form-control tenth_form_name_ml" required value="">
										        <label for="tenth_form_name_ml"></label>
										    </div> 
										</div>
										<div class="col-sm">
											<div class="md-form" >
												 <input name="tenth_form_loan_amount[]" min="1" type="text"  class="form-control tenth_form_loan_amount" required value="">
										        <label ></label>
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        <div class="form-group">
			                                        <select class="custom-select tenth_form_pay_mode" name="tenth_form_pay_mode[]" required>
			                                        	<option value="">Select</option>
			                                        	<option value="1">Weekly</option>
			                                        	<option value="2">Bi-weekly</option>	
			                                        	<option value="3">Monthly</option>
			                                            <option value="4">Payday</option>
			                                        </select>
	                                    		</div>
										    </div> 
										</div>
										<div class="col-sm">
											<div class="row">
												<div class="col-sm">
													<div class="md-form" >
														 <input name="tenth_form_installment[]" min="1" type="number"  class="form-control tenth_form_installment no-spin" required value="">
												        <label >x</label>
												    </div>
												</div>
												<div class="col-sm">
													<div class="md-form" >
														 <input name="tenth_form_inst_amt[]" min="1" type="number"  class="form-control tenth_form_inst_amt no-spin" required value="">
												        <label></label>
												    </div>
												</div>
											</div>
										</div>
									</div> 
						<?php
					}
									?>
									
									<div id='tenthcustomFields'></div>
									<div class="row">
										<div class="col-sm text-left">
											<button class="btn btn-default addrowtenth" type="button">Add Roll</button>  
										</div>
									</div>
								</div>
	    	</section>
	    	<section class="borrower-help-form">
	    		<div class="row">
					<div class="col-sm ">
						<div class="md-form">
						<p style="text-transform: uppercase;">Customer Remarks</p>
						</div>
						<br>
					</div>
				</div>
				<div class="row">
					<div class="col-sm text-left card" style="border: 1px solid #c0c0c0; margin: 20px 20px 20px 0px; padding: 20px; ">
										<?php 
											$chk=false;
											foreach ($call_number as $key => $value) {
												if($value!=''){
													echo "<div style='color:#fc4b6c'>".$value."</div>";
													$chk = true;
												}
											}
											if(!$chk){  echo "<div style='color:#28a745'>No validation error found for this borrower</div>"; }
										?>
										 
					</div>
					
					<div class="col-sm form-group">
						Enter Customer Remarks <br>
										<textarea class="form-control rounded-0" rows="3" name="borrower_remarks"><?php echo $borrower_remarks;?></textarea>
					</div>
					<div class="col-sm md-form"></div>
	    			<div class="col-sm md-form"></div>
	    			<div class="col-sm md-form"></div>
				</div>
								
	    	</section>
				<!--Code ends here-->
			</div>
		</div>	
	<!--form 2 ends here-->
	
    
	
	
	


	<input type="hidden" name="lid" value=""> 
	<input type="hidden" name="formstatus" id="formstatus" value="<?php echo $rows['formstatus']; ?>">
	<input type="hidden" name="formtype" value="2">
	<section>
		<div class="row formtypetwobutton" style="display: none; margin-bottom: 45px;">
			<div class="col-sm text-center">
				<button class="btn btn-default " type="submit">Save</button>  
				<button class="btn btn-danger" onclick="location.href='<?php echo site_url(); ?>/online_application'" type="button">Cancel</button> 
				
			</div>
		</div>
	</section>	
</form>	

	<!--NEW CUSTOMER FORM - HELPER : STARTS HERE-->
	
	<!--EIGHTTH FORM STARTS HERE DOMESTIC HELPER 1/3-->
	
	<!--NINETH FORM STARTS HERE DOMESTIC HELPER 2/3-->
	
	

	

	

	
    <!-- /Start your project here-->

    <!-- SCRIPTS -->
    <!-- JQuery -->
    <script type="text/javascript" src="<?php echo EXTERNAL; ?>js/cap/js/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap tooltips -->
    <script type="text/javascript" src="<?php echo EXTERNAL; ?>js/cap/js/popper.min.js"></script>
    <!-- Bootstrap core JavaScript -->
    <script type="text/javascript" src="<?php echo EXTERNAL; ?>js/cap/js/bootstrap.min.js"></script>
    <!-- MDB core JavaScript -->
    <script type="text/javascript" src="<?php echo EXTERNAL; ?>js/cap/js/mdb.min.js"></script>
    <script src="<?php echo EXTERNAL; ?>js/cap/component/assets/plugins/moment/moment.js"></script>
    <script src="<?php echo EXTERNAL; ?>js/cap/component/assets/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
    
    <script src="<?php echo EXTERNAL; ?>js/cap/component/material/js/jquery.validate.min.js" type="text/javascript" charset="utf-8">
    </script>
    <script src="<?php echo EXTERNAL; ?>js/cap/js/jquery.maskedinput.min.js" type="text/javascript" charset="utf-8">
    </script>
    <script src="<?php echo EXTERNAL; ?>js/cap/component/assets/plugins/toast-master/js/jquery.toast.js"></script>
   
    <script type="text/javascript">
    	$(document).ready(function() {
    		 	
    		//hideAllForms();
    		init();
    		<?php if($formtype==1){ ?>
    			showformtypeone();
    		<?php }else{ ?>
    			showformtypetwo();
    		<?php } ?>	
    		
    		$(".oa_domestic_helper").click(function(){
    			 hideAllForms();
    			 $(".twelth-form").show();
    		});
    		
    		$(".oa_employed").click(function(){
    			 hideAllForms();
    			 $(".third-form").show();
    		});
    		
    		
    		//JQUERY CUSTOM METHOD
    		$.validator.addMethod("validateNRICJQ", function(value, element) {
			    return this.optional(element) || (validateNRIC(value) == true);
			}, "Invalid NRIC value");
			$.validator.addMethod("validateHPP", function(value, element) {
				return this.optional(element) || (value.charAt(0)==8 || value.charAt(0)==9);
			}, "First character should start with 8 or 9");
			$.validator.addMethod("validateHPPSIX", function(value, element) {
				return this.optional(element) || (value.charAt(0)==8 || value.charAt(0)==9 || value.charAt(0)==6);
			}, "First character should start with 6 or 8 or 9");
			$.validator.addMethod("validateHPO", function(value, element) {
			    return this.optional(element) || (value.charAt(0)==6);
			}, "First character should start with 6");
			$.validator.addMethod("validateALPHA", function(value, element) {
			    return this.optional(element) || /^[!A-Za-z\s]+$/i.test(value);
			}, "Only alphabets are allowed");
			$.validator.addMethod("validateALPHANUMERIC", function(value, element) {
			    return this.optional(element) || /^[A-Za-z0-9]+$/i.test(value);
			}, "Only alphabets and numeric are allowed");
			$.validator.addMethod("validateUnit", function(value, element) {
				var c1 = value.substr(0, 2);

				var c2 = value.substr(3, 9);
				var chk = false;
				chk = $.isNumeric(c1);
				var c3 = value.substr(0, 4);
				console.log('c3='+c3); 
				if(chk) {
					chk = /^[a-zA-Z0-9]+$/.test(c2);
				}
			    return this.optional(element) || (chk==true);
			}, "Invalid Unit number");
			$.validator.addMethod("validateDDMM", function(value, element) {
				var c2 = value.substr(0, 2); //date
				var c1 = value.substr(3, 2); //month 
				var chk=false;
				/*
				For example he cannot select DD as 31 and MM as 2.
				If MM is 1/3/5/7/8/10/12, he can select 1-31
				If MM is 4/6/9/11, he can select 1-30
				IF MM is 2, he can select 1-28
				*/
				if(c1==1 || c1==3 || c1==5 || c1==7 || c1==8 || c1=='01' || c1=='03' || c1=='05' || c1=='07' || c1=='08' || c1==10 || c1==12){
					if(c2>=1 && c2<=31){ chk=true; }
				}
				else if(c1==4 || c1==6 || c1==9 || c1==11 || c1=='4' || c1=='06' || c1=='09'){
					if(c2>=1 && c2<=30){ chk=true; }
				}
				else if(c1==2 || c1=='2'){
					if(c2>=1 && c2<=28){ chk=true; }
				}
				else{
					chk=false;
				}
				console.log('validateDDMM='+chk); 
				return this.optional(element) || (chk==true);
			}, "Invalid DD-MM format");
			/*****************************************************/ 
			$.validator.addMethod("validateDDMMPassport", function(value, element) {
				var c2 = value.substr(0, 2); //date
				var c1 = value.substr(3, 2); //month 
				var c3 = value.substr(6, 4); //year 
				var chk=false;
				var sdm = c1-1;
				var CurrentDate = new Date();
				var SelectedDate = new Date(c3,sdm,c2);
				if(c1==1 || c1==3 || c1==5 || c1==7 || c1==8 || c1=='01' || c1=='03' || c1=='05' || c1=='07' || c1=='08' || c1==10 || c1==12){
					if(c2>=1 && c2<=31){ chk=true; }
				}
				else if(c1==4 || c1==6 || c1==9 || c1==11 || c1=='4' || c1=='06' || c1=='09'){
					if(c2>=1 && c2<=30){ chk=true; }
				}
				else if(c1==2 || c1=='2'){
					if(c2>=1 && c2<=28){ chk=true; }
				}
				else{
					chk=false;
				}
				
				var d = CurrentDate;

				var month = d.getMonth()+1;
				var day = d.getDate();

				var today = (day<10 ? '0' : '') + day+'-'+(month<10 ? '0' : '') + month+'-'+d.getFullYear();
				    console.log('output='+today+'chk='+chk); 
				if(((CurrentDate < SelectedDate) || (today == value)) && chk===true){ chk=true; }else{ chk=false; }
				
				return this.optional(element) || (chk==true);
			}, "Expiry date should be > or = current date<br>Or Invalid DD-MM format");
			/*****************************************************/
			$.validator.addMethod("validateDDMMNoFutureDate", function(value, element) {
				var c2 = value.substr(0, 2); //date
				var c1 = value.substr(3, 2); //month 
				var c3 = value.substr(6, 4); //year 
				var chk=false;
				var sdm = c1-1;
				var CurrentDate = new Date();
				var SelectedDate = new Date(c3,sdm,c2);
				if(c1==1 || c1==3 || c1==5 || c1==7 || c1==8 || c1=='01' || c1=='03' || c1=='05' || c1=='07' || c1=='08' || c1==10 || c1==12){
					if(c2>=1 && c2<=31){ chk=true; }
				}
				else if(c1==4 || c1==6 || c1==9 || c1==11 || c1=='4' || c1=='06' || c1=='09'){
					if(c2>=1 && c2<=30){ chk=true; }
				}
				else if(c1==2 || c1=='2'){
					if(c2>=1 && c2<=28){ chk=true; }
				}
				else{
					chk=false;
				}
				
				var d = CurrentDate;

				var month = d.getMonth()+1;
				var day = d.getDate();

				var today = (day<10 ? '0' : '') + day+'-'+(month<10 ? '0' : '') + month+'-'+d.getFullYear();
				    console.log('output='+today+'chk='+chk); 
				if(((CurrentDate > SelectedDate) || (today == value)) && chk===true){ chk=true; }else{ chk=false; }
				
				return this.optional(element) || (chk==true);
			}, "Future date not allowed<br>OR Invalid DD-MM format");
			/*****************************************************/
			$.validator.addMethod("validateChild", function(value, element) {
				console.log('validateChild invoked'); 
				chk=false;
				var age = [];
				$('input[name="fifth_form_noc_age[]"]').each(function(){
				  	console.log('validateChild='+$(this).val()); 
				  	age.push($(this).val());
				});
				len = age.length;
				if(len<=1){
					chk=true;
				}
				else if(len>1){

					for (var i = 0; i<age.length; i++) {
						console.log('age='+age[i]+' len='+age.length); 
						if(i>0){
							console.log('age1='+age[i]); 
							if(parseInt(age[i-1])<parseInt(age[i]) ){
								console.log('prev age='+age[i-1]); 
								console.log('next age='+age[i]); 
								chk=false;
								break;
							}else{
								chk=true;
							}
						}
					}
				}
				
				return this.optional(element) || (chk==true);
			}, "Previous child age should be > or = next child age");
			/*****************************************************/ 
			$.validator.addMethod("validateDOB", function(value, element) {
				var c2 = value.substr(0, 2); //date
				var c1 = value.substr(3, 2); //month 
				var c3 = value.substr(6,4); //year
				var chk=false;
				/*
				For example he cannot select DD as 31 and MM as 2.
				If MM is 1/3/5/7/8/10/12, he can select 1-31
				If MM is 4/6/9/11, he can select 1-30
				IF MM is 2, he can select 1-28
				*/
				/* CALCULATE DOB*/
				//DOB FORMAT = YYYY-MM-DD
				var d = c3+'-'+c1+'-'+c2;
				console.log('d='+d); 
				dob = new Date(d);
				var today = new Date();
				var age = Math.floor((today-dob) / (365.25 * 24 * 60 * 60 * 1000));
				console.log('dob = '+dob+' today='+today); 
				console.log('dob='+age+' years old'); 
				//$('#age').html(age+' years old');
				/* CALCULATE DOB*/
				if(c1==1 || c1==3 || c1==5 || c1==7 || c1==8 || c1=='01' || c1=='03' || c1=='05' || c1=='07' || c1=='08' || c1==10 || c1==12){
					if(c2>=1 && c2<=31){ chk=true; }
				}
				else if(c1==4 || c1==6 || c1==9 || c1==11 || c1=='4' || c1=='06' || c1=='09'){
					if(c2>=1 && c2<=30){ chk=true; }
				}
				else if(c1==2 || c1=='2'){
					if(c2>=1 && c2<=28){ chk=true; }
				}
				else{
					chk=false;
				}
				if(age>=18 && age<=67){
					chk=true;
				}else{
					chk=false;
				}
				console.log('validateDDMM='+chk); 
				return this.optional(element) || (chk==true);
			}, "Invalid DD-MM format or DOB not between 18 to 67 years");
			/*****************************************************/ 
			$.validator.addMethod("validateOverride", function(value, element) {
				var chk=false;
				var override = false;
				var third_form_bankruptcy = $('input[type=radio][name=third_form_bankruptcy]:checked').val();
				var third_form_self_employed = $('input[type=radio][name=third_form_self_employed]:checked').val();
				var third_form_incomeproof = $('input[type=radio][name=third_form_incomeproof]:checked').val();
				var third_form_political = $('input[type=radio][name=third_form_political]:checked').val();
				var third_form_dormitory = $('input[type=radio][name=third_form_dormitory]:checked').val();
				if(third_form_bankruptcy==1 ||
					third_form_self_employed==1 ||
					third_form_incomeproof==0 ||
					third_form_political==1 ||
					third_form_dormitory==1
					){
					override=true;
				}
				if(value==1 && override){
					chk=true;
				}else if(value==0 && !override){
					chk=true;
				}else{
					chk=false;
				}
				console.log('third_form_bankruptcy='+third_form_bankruptcy);
				console.log('third_form_self_employed='+third_form_self_employed);
				console.log('third_form_incomeproof='+third_form_incomeproof);
				console.log('third_form_political='+third_form_political);
				console.log('third_form_dormitory='+third_form_dormitory);
				console.log('override='+value);

				  	
			    return this.optional(element) || (chk==true);
			}, "Please select correct filters or values for override");
			/*****************************************************/ 
			//JQUERY CUSTOM METHOD ENDS HERE
			//GLOBAL FORM TYPE 1 START
				$("#globalftone").validate({
	    			rules: {
	    					third_form_fin: { validateNRICJQ: true },
					        third_form_handphone: {validateHPP: true },
					        third_form_name: {validateALPHA: true},
							fifth_form_fin: { validateNRICJQ: true },
					        fifth_form_handphone: {validateHPP: true },
					        fifth_form_hometel: {validateHPO: true },
					        fifth_form_name: {validateALPHA: true},
					        fifth_form_name1: {validateALPHA: true},
					        fifth_form_name2: {validateALPHA: true},
					        fifth_form_occupation1: {validateALPHA: true},
					        fifth_form_occupation2: {validateALPHA: true},
					        fifth_form_relationship2: {validateALPHA: true},
							fifth_form_relationship: {validateALPHA: true},
							fifth_form_dob: {validateDOB: true},
							fifth_form_passexp_date: {validateDDMMPassport: true},
							fifth_form_workpassexp_date: {validateDDMMPassport: true},
							"fifth_form_noc_age[]": {validateChild: true},
							sixth_form_hp: {validateHPPSIX: true },
							sixth_form_occupation: {validateALPHA: true },
							sixth_form_estimated_date: {validateDDMM: true},
							sixth_form_estimated_date2: {validateDDMM: true},
							sixth_form_receive_payment: {validateDDMM: true},
							sixth_form_name_of_m: {validateALPHANUMERIC: true},
							sixth_form_estimated_date: {validateDDMM: true},
							sixth_form_estimated_date2: {validateDDMM: true},
							sixth_form_receive_payment: {validateDDMM: true},
							sixth_form_director: {validateALPHA: true},
							sixth_form_director_pos: {validateALPHA: true},
							sixth_form_department: {validateALPHA: true},
							sixth_form_position: {validateALPHA: true},
							sixth_form_purpose: {validateALPHA: true},
							"sixth_form_loan_date[]": {validateDDMMNoFutureDate: true},
							seventh_form_date: {validateDDMM: true},
							followup_date: {validateDDMM: true},
							override: {validateOverride: true}
					       },
	    			submitHandler: function(){
	    				//$('#formstatus').val('0');
	    				saveform('globalftone',0,'globalftone');
				    }
    			});
			//GLOBAL FORM TYPE 1 END


			//GLOBAL FORM TYPE 2 START
				$("#globalfttwo").validate({
	    			rules: {
								twelth_form_handphone: {validateHPP: true },
								twelth_form_name: {validateALPHA: true},
								twelth_form_finno: { validateNRICJQ: true },
								eightth_form_handphone2: {validateHPP: true },
								eightth_form_handphone: {validateHPP: true },
								//eightth_form_name: {validateALPHA: true},
								//eightth_form_finno: { validateNRICJQ: true },
								eightth_form_dob: {validateDOB: true},
								eightth_form_passexp_date: {validateDDMMPassport: true},
								eightth_form_workpassexp_date: {validateDDMMPassport: true},
								nineth_form_emp_hp: {validateHPO: true },
								nineth_form_name: {validateALPHA: true},
								nineth_form_name2: {validateALPHA: true},
								nineth_form_occupation: {validateALPHA: true},
								nineth_form_occupation2: {validateALPHA: true},
								nineth_form_emp_home: {validateHPO: true },
								nineth_form_emp_hp: {validateHPP: true },
								nineth_form_person: {validateALPHA: true},
								nineth_form_contact: {validateHPPSIX: true},
								nineth_form_contact2: {validateHPPSIX: true},
								tenth_form_name_ml: {validateALPHANUMERIC: true},
								tenth_form_name_ml2: {validateALPHANUMERIC: true},
								tenth_form_date_aaplicant: {validateDDMM: true},
								"tenth_form_date[]": {validateDDMMNoFutureDate: true},
								tenth_form_loan_purpose: {validateALPHA: true}
					       },
	    			submitHandler: function(){
	    			   	
				     
	    			saveform('globalfttwo',0,'globalfttwo');
				    }
    			});
			//GLOBAL FORM TYPE 2 START

    		$(".thirteenth-form .cancel").click(function(){
    			$(".eightth-form form").trigger("reset");
    			$(".twelth-form form").trigger("reset");
    			hideAllForms();
    			$(".twelth-form").show();
    		});
    		$(".fourth-form .override").click(function(){
    			//$(".fourth-form form").trigger("reset");
    			hideAllForms();
    			$(".fifth-form").show();
    		});
    		$(".fourth-form .reject").click(function(){
    			//$(".fourth-form form").trigger("reset");
    			$('#formstatus').val('2');
    			var back = $(this).attr('data-back');
    			saveform('third-form',0,back);
    		});
    		$(".thirteenth-form .override").click(function(){
    			//$(".thirteenth-form form").trigger("reset");
    			hideAllForms();
    			$(".nineth-form").show();
    		});
    		
    		
    		
    		
    		
    		
    		$(".eightth-form .helpicon,.nineth-form .helpicon,.tenth-form .helpicon").click(function(e){
    			e.preventDefault();
    		});
    		//$('#mdate').bootstrapMaterialDatePicker({ weekStart : 0, time: false });
    		
    		$('#fifth_form_passexp_date').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		$('#fifth_form_workpassexp_date').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		$('#estimated_date').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		$('#fifth_form_doa').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		//$('#estimated_date2').bootstrapMaterialDatePicker({ weekStart : 0, time: false });
    		$('#sixth_form_estimated_date3').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		$('#eightth_form_passexp_date').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		$('#eightth_form_workpassexp_date').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		$('#eightth_form_dob').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		$('#followup_date').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		$('#eightth_form_doa').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		
			
    		//$('#sixth_form_loan_date').bootstrapMaterialDatePicker({ weekStart : 0, time: false });
    		//$('.sixth_form_loan_date2').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		
    		$('#seventh_form_date').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		//$('#doba').bootstrapMaterialDatePicker({ weekStart : 0, time: false });
    		$('#tenth_form_date_aaplicant').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		$('#tenth_form_date').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		//$('#tenth_form_date2').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		$('#mdate').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		$('#doba').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		$('#sixth_form_loan_date').mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
    		<?php for ($i=1; $i <=$p ; $i++) { 
							echo "$('#sixth_form_loan_date$i').mask('99-99-9999',{placeholder:'DD-MM-YYYY'});";
						}?>
			<?php for ($i=1; $i <=$q ; $i++) { 
							echo "$('#tenth_form_date$i').mask('99-99-9999',{placeholder:'DD-MM-YYYY'});";
						}?>			

    		
    		$('#sixth_form_receive_payment').mask("99-99",{placeholder:"DD-MM"});
    		
    		//$('#fifth_form_unitno').mask("99-*?***",{autoclear: false});
    		$('#fifth_form_unitno').mask("99-*?***",{autoclear: false});
    		$('#sixth_form_unit').mask("99-*?***",{autoclear: false});
    		$('#eightth_form_unitno').mask("99-*?***",{autoclear: false});
    		$('#eightth_form_unitno2').mask("99-*?***",{autoclear: false});
    		
    		$('#sixth_form_estimated_date').mask("99-99",{placeholder:"DD-MM"});
    		$('#sixth_form_estimated_date2').mask("99-99",{placeholder:"DD-MM"});

    		
    		
			


			 
    	});//end of dom
		function init(){
				$(".th_bankrupt").hide();
    		 	$(".th_incomeproof").hide();
    		 	$(".th_self_employed").hide();
    		 	$(".th_political").hide();
    		 	$(".th_dormitory").hide();
    		 	$('input[name=lid]').val(<?php echo $rows['id']; ?>);
    		 	textinit();
    		 	
		}
		function textinit(){
			console.log('textinit');

			//$('#fifth_form_noc').on('input', function() {
		    // do your stuff
		    	var k=0;
		    	var noc = $('#fifth_form_noc').val();
		    	$("#nocage").html('');
		    	//console.log('Manoj val = '+noc);
		    	if(noc>0){
		    		var nth = '';
		    		
		    		for (var l = 1; l <= noc; l++) {
		    			if(l==1) nth= '1st&nbsp;&nbsp;';
			    		if(l==2) nth= '2nd&nbsp;&nbsp;';
			    		if(l==3) nth= '3rd&nbsp;&nbsp;';
			    		if(l>=4) nth= l+'th&nbsp;&nbsp;';
			    		var nocageval = "<?php echo $rows['fifth_form_noc_age']; ?>";
			    		var array = nocageval.split(',');
			    		//console.log('nocageval='+array[l-1]); 
		    			$("#nocage").append('<input name="fifth_form_noc_age[]" type="number"  class="form-control1 no-spin" min="0" style="width: 50px;" value="'+array[l-1]+'">'+nth);
		    		}
		    		
		    	}
		    	
		    	
			//});
			//$('input[type=radio][name=sixth_form_bonus]').on('input', function() {
				
		    	var value = $('input[type=radio][name=sixth_form_bonus]:checked').val();
		    	console.log('sixth_form_bonus='+value); 
		    	if(value=='0'){
					    	$('#sixth_form_estimated_date').attr("disabled", "disabled");
					    	$('#sixth_form_amount_getting').attr("disabled", "disabled");
					    	$('#sixth_form_estimated_date').removeAttr("required");
					    	$('#sixth_form_amount_getting').removeAttr("required");
					    }else{
					    	$('#sixth_form_estimated_date').removeAttr("disabled");
					    	$('#sixth_form_amount_getting').removeAttr("disabled");
					    	$('#sixth_form_estimated_date').attr("required","");
					    	$('#sixth_form_amount_getting').attr("required","");
					    	var a = $('#sixth_form_estimated_date').val();
					    	var b = $('#sixth_form_amount_getting').val();
					    	if(a=='' || b==''){
					    		//alert('Please enter esimated month and amount for bonus'); 
					    		//return false; 
					    	}
					    }
		    	
			//});

			//$('input[type=radio][name=sixth_form_aws]').on('input', function() {
				
		    	var value = $('input[type=radio][name=sixth_form_aws]:checked').val();
		    	console.log('sixth_form_aws='+value); 
		    	if(value=='0'){
					    	$('#sixth_form_estimated_date2').attr("disabled", "disabled");
					    	$('#sixth_form_amount_getting2').attr("disabled", "disabled");
					    	$('#sixth_form_estimated_date2').removeAttr("required");
					    	$('#sixth_form_amount_getting2').removeAttr("required");
					    }else{
					    	$('#sixth_form_estimated_date2').removeAttr("disabled");
					    	$('#sixth_form_amount_getting2').removeAttr("disabled");
					    	$('#sixth_form_estimated_date2').attr("required","");
					    	$('#sixth_form_amount_getting2').attr("required","");
					    	var a = $('#sixth_form_estimated_date2').val();
					    	var b = $('#sixth_form_amount_getting2').val();
					    	if(a=='' || b==''){
					    		//alert('Please enter esimated month and amount for AWS'); 
					    		//return false; 
					    	}
					    }
		    	
			//});

			//$('input[type=radio][name=sixth_form_creditcard]').on('input', function() {
				
				var value = $('input[type=radio][name=sixth_form_creditcard]:checked').val();
				console.log('sixth_form_creditcard='+value); 
				if(value=='0'){
					$('.sixth_form_cc').hide();
				}else{
					$('.sixth_form_cc').show();
				}
				
			//});
			//$('input[type=radio][name=sixth_form_ml]').on('input', function() {
				
				var value = $('input[type=radio][name=sixth_form_ml]:checked').val();
				console.log('sixth_form_ml='+value); 
				if(value=='0'){
					$('#sixth_form_mlid').hide();
				}else{
					$('#sixth_form_mlid').show();
				}
				
			//});
			 
			 //$('input[type=radio][name=eightth_form_bankrupt]').on('input', function() {
		    	var value = $('input[type=radio][name=eightth_form_bankrupt]:checked').val();
		    	console.log('eightth_form_bankrupt='+value); 
		    	if(value=='0'){
		    				$('.eightth_form_bankruptClass').hide();
					    	//$('#eightth_form_specify').attr("disabled", "disabled");
					    	$('#eightth_form_specify').removeAttr("required");
					    }else{
					    	//$('#eightth_form_specify').removeAttr("disabled");
					    	$('#eightth_form_specify').attr("required","");
					    	$('.eightth_form_bankruptClass').show();
					    	
					    	var a = $('#eightth_form_specify').val();
					    	
					    	if(a==''){
					    		//alert('Please specify bankruptcy reason'); 
					    		//return false; 
					    	}
					    }
		    	
			//});

			 //$('input[type=radio][name=eightth_form_address_emp]').on('input', function() {
				var value = $('input[type=radio][name=eightth_form_address_emp]:checked').val();
				if(value=='1'){
					$('.eightth_form_empClass').show();
					$('.eightth_form_rentClass').hide();
				}else{
					$('.eightth_form_empClass').show();
					$('.eightth_form_rentClass').show();
				}
			//});

			 //$('input[type=radio][name=tenth_form_ml]').on('input', function() {
				var value = $('input[type=radio][name=tenth_form_ml]:checked').val();
				if(value=='0'){
					$('#tenth_form_dynamicID').hide();
				}else{
					$('#tenth_form_dynamicID').show();
				}
			//});
			 //$('input[type=radio][name=fifth_form_address]').on('input', function() {
				//var value = $('input[type=radio][name=fifth_form_address]:checked').val();
				var value = $('select[name=fifth_form_address]').val();
				console.log('fifth_form_address='+value); 
				if(value=='5'){
					$('.fifth_form_othersCLASS').show();
				}else{
					$('.fifth_form_othersCLASS').hide();
				}
			//});
			 //$('input[type=radio][name=sixth_form_bonus]').on('input', function() {
				var value = $('input[type=radio][name=sixth_form_bonus]:checked').val();
				if(value=='1'){
					$('.sixth_bonusCLASS').show();
				}else{
					$('.sixth_bonusCLASS').hide();
				}
			//});
			 //$('input[type=radio][name=sixth_form_aws]').on('input', function() {
				var value = $('input[type=radio][name=sixth_form_aws]:checked').val();
				if(value=='1'){
					$('.sixth_awsCLASS').show();
				}else{
					$('.sixth_awsCLASS').hide();
				}
			//});
			 //$('input[type=radio][name=sixth_form_parttime_job]').on('input', function() {
				//var value = $('input[type=radio][name=sixth_form_parttime_job]:checked').val();
				var value = $('select[name=sixth_form_parttime_job]').val();
				if(value=='5'){
					$('.sixth_form_property_saleClass').show();
				}else{
					$('.sixth_form_property_saleClass').hide();
				}
			//});
			 //$('input[type=radio][name=sixth_form_repayment_yes]').on('input', function() {
				var value = $('input[type=radio][name=sixth_form_repayment_yes]:checked').val();
				if(value=='1'){
					$('.sixth_income_sourceClass').show();
				}else{
					$('.sixth_income_sourceClass').hide();
				}
			//});

			 //$('#sixth_form_monthly').change('change', function() {
				var value = $('#sixth_form_monthly').val();
				console.log(value);
				if(value == '1'){
					$('.sixth_form_whichdayofthemonthCLASS').show();
					$('.sixth_form_receive_paymentCLASS').hide();
				}else{
					$('.sixth_form_receive_paymentCLASS').show();
					$('.sixth_form_whichdayofthemonthCLASS').hide();
				}
			//});
				//fifth_form_fin
				//work_permit
				var wp = $("#third_form_fin").val().substr(0, 1);
				console.log('wp='+wp); 
				if(wp=="T" || wp=="F" || wp=="G"){
					$("#work_permit").show();
				}else{
					$("#work_permit").hide();
				}
				/*--------------------------------------*/
				var wp = $("#twelth_form_finno").val().substr(0, 1);
				console.log('wph='+wp); 
				if(wp=="T" || wp=="F" || wp=="G"){
					$("#work_permit_helper").show();
				}else{
					$("#work_permit_helper").hide();
				}
				/****************************************/
	} //end of textinit function
		function showformtypeone(){
			hideAllForms();
			$(".third-form").show();
    		$(".fifth-form").show();
    		$(".sixth-form").show();
    		//$(".seventh-form").show();
    		$(".formtypeonebutton").show();
    		$(".borrower-emp-form").show();
    		$(".override-form").show();
    		$(".globalfttwo").hide();
    		$(".globalftone").show();
    		

		}
		function showformtypetwo(){
			hideAllForms();
			$(".eightth-form").show();
    		$(".nineth-form").show();
    		$(".tenth-form").show();
    		$(".twelth-form").show();
    		$(".formtypetwobutton").show();
    		$(".borrower-help-form").show();
    		$(".globalftone").hide();
    		$(".globalfttwo").show();

		}
    	function hideAllForms(){
    			$(".first-form").hide();
    		 	$(".second-form").hide();
    		 	$(".third-form").hide();
    		 	$(".fourth-form").hide();
    		 	$(".fifth-form").hide();
    		 	$(".sixth-form").hide();
    		 	$(".seventh-form").hide();
    		 	$(".eightth-form").hide();
    		 	$(".nineth-form").hide();
    		 	$(".tenth-form").hide();
    		 	$(".eleventh-form").hide();
    		 	$(".twelth-form").hide();
    		 	$(".thirteenth-form").hide();
    		 	$(".borrower-emp-form").hide();
    		 	$(".borrower-help-form").hide();
    		 	$(".override-form").hide();
    		 	//$(".globalftone").hide();
    		 	//$(".globalfttwo").hide();

    		 	
    		 	/*$(".th_bankrupt").hide();
    		 	$(".th_incomeproof").hide();
    		 	$(".th_self_employed").hide();
    		 	$(".th_political").hide();
    		 	$(".th_dormitory").hide();*/

    	}
    	function showAllForms(){
    			$(".first-form").show();
    		 	$(".second-form").show();
    		 	$(".third-form").show();
    		 	$(".fourth-form").show();
    		 	$(".fifth-form").show();
    		 	$(".sixth-form").show();
    		 	//$(".seventh-form").show();
    		 	$(".eightth-form").show();
    		 	$(".nineth-form").show();
    		 	$(".tenth-form").show();
    		 	$(".eleventh-form").show();
    		 	$(".twelth-form").show();
    		 	$(".thirteenth-form").show();
    		 	$(".borrower-emp-form").hide();
    		 	$(".borrower-help-form").hide();
    	}

    	function checkIfDisapproved(){
    		var bankruptcy = $('input[type=radio][name=third_form_bankruptcy]:checked').val();
    		console.log('bankruptcy='+bankruptcy);
    		//var bankruptcy = $(".third-form input[name='bankruptcy']:checked").val();
    		var incomeproof = $('input[type=radio][name=third_form_incomeproof]:checked').val();
    		var self_employed = $('input[type=radio][name=third_form_self_employed]:checked').val();
    		
    		var political = $('input[type=radio][name=third_form_political]:checked').val();
    		var dormitory = $('input[type=radio][name=third_form_dormitory]:checked').val();

    		if(bankruptcy=='1' || incomeproof=='0' || self_employed=='1' || political=='1' || dormitory=='1'){

    			
    		 	if(bankruptcy=='1'){ 
    		 		$('.th_bankrupt').show();
    		 		$('input[type=radio][name=third_form_bankruptcy_e][value=1]').prop('checked', 'checked');
    		 	}
    		 	if(incomeproof=='0'){ 
    		 		$('.th_incomeproof').show();
    		 		$('input[type=radio][name=third_form_incomeproof_e][value=0]').prop('checked', 'checked');
    		 	}
    		 	if(self_employed=='1'){ 
    		 		$('.th_self_employed').show();
    		 		$('input[type=radio][name=third_form_self_employed_e][value=1]').prop('checked', 'checked');
    		 	}
    		 	if(political=='1'){ 
    		 		$('.th_political').show();
    		 		$('input[type=radio][name=third_form_political_e][value=1]').prop('checked', 'checked');
    		 	}
    		 	if(dormitory=='1'){ 
    		 		$('.th_dormitory').show();
    		 		$('input[type=radio][name=third_form_dormitory_e][value=1]').prop('checked', 'checked');
    		 	}
    		 	//hideAllForms();
    		 	//$(".fourth-form").show();
    		 	$('input[name=fifth_form_name]').val($('input[name=third_form_name]').val());
    			   		$('input[name=fifth_form_fin]').val($('input[name=third_form_fin]').val());
    			   		$('input[name=fifth_form_handphone]').val($('input[name=third_form_handphone]').val());

    			   		$( "#nameinpass" ).addClass( "active" );
    			   		$( "#nricfrmfin" ).addClass( "active" );
    			   		$( "#fifth_form_handphonelbl" ).addClass( "active" );
    		 	var cc = $('input[type=radio][name=third_form_self_employed]:checked').val();
    		 	console.log('cc='+cc); 
    			   		if(cc==1){
    			   			$('input[type=radio][name=sixth_form_self_employed][value=1]').prop('checked', 'checked');

    			   		}
    			   		else{
    			   			$('input[type=radio][name=sixth_form_self_employed][value=0]').prop('checked', 'checked');
    			   		}

    		 	saveform('third-form',0,'fourth-form');

    		 	console.log('IF ==='+'bankruptcy='+bankruptcy+' incomeproof='+incomeproof+' self_employed='+self_employed+' political='+political+' dormitory='+dormitory);
    		 	return false;
    		}else{
    			
    			//hideAllForms();
    			//$(".fifth-form").show();
    			return true;
    		 	//console.log('Else ==='+'bankruptcy='+bankruptcy+' incomeproof='+incomeproof+' self_employed='+self_employed+' political='+political+' dormitory='+dormitory);
    		}
    	}
    	
    	
    </script>
    <script type="text/javascript">
    	function validateNRIC(str) {
		    if (str.length != 9) 
		        return false;

		    str = str.toUpperCase();

		    var i, 
		        icArray = [];
		    for(i = 0; i < 9; i++) {
		        icArray[i] = str.charAt(i);
		    }

		    icArray[1] = parseInt(icArray[1], 10) * 2;
		    icArray[2] = parseInt(icArray[2], 10) * 7;
		    icArray[3] = parseInt(icArray[3], 10) * 6;
		    icArray[4] = parseInt(icArray[4], 10) * 5;
		    icArray[5] = parseInt(icArray[5], 10) * 4;
		    icArray[6] = parseInt(icArray[6], 10) * 3;
		    icArray[7] = parseInt(icArray[7], 10) * 2;

		    var weight = 0;
		    for(i = 1; i < 8; i++) {
		        weight += icArray[i];
		    }

		    var offset = (icArray[0] == "T" || icArray[0] == "G") ? 4:0;
		    var temp = (offset + weight) % 11;

		    var st = ["J","Z","I","H","G","F","E","D","C","B","A"];
		    var fg = ["X","W","U","T","R","Q","P","N","M","L","K"];

		    var theAlpha;
		    if (icArray[0] == "S" || icArray[0] == "T") { theAlpha = st[temp]; }
		    else if (icArray[0] == "F" || icArray[0] == "G") { theAlpha = fg[temp]; }

		    return (icArray[8] === theAlpha);
		}
		function toastmsg(heading,description,msgtype='info',position='top-right',loaderBg='#ff6849'){
			$.toast({
			            heading: heading,
			            text: description,
			            position: position,
			            loaderBg: loaderBg,
			            icon: msgtype,
			            hideAfter: 5000, 
			            //hideAfter: 3600000, 
			            stack: 6
			        });
		}
		function saveform(formname,autosubmit=0,nextform=''){
					if(autosubmit==1) $("#"+formname).submit();
    				event.preventDefault(); 
				    var post_url = $("#"+formname).attr("action"); 
				    var request_method = $("#"+formname).attr("method"); 
				    var form_data = $("#"+formname).serialize(); //Encode form elements for submission
				    console.log(form_data);
				    //$('#'+formname+'input[name=lid]').val(localStorage.insertID);
    				console.log('before action lid='+$('input[name=lid]').val());
				    var insertID=0;
				    $.ajax({
				        url : post_url,
				        type: request_method,
				        data : form_data,
				        success: function(data) {
		                        
		                        if(data>0){
		    			   			
		    			   			$('input[name=lid]').val(data);
		    			   			console.log('after action lid='+$('input[name=lid]').val());

		    						toastmsg('Information Saved','Your previous form information was saved successfully','success');
		    						location.href='<?php echo site_url(); ?>/online_application_cap';	
				    			}else{
				    			   			toastmsg('Something went wrong','Sorry, an error has occured.<br>'+data,'error');
				    			   			console.log('');	
				    			   			console.log('Server Response:'+data);	
				    			   		}
		                },
		                error: function (data) {
		                       var r = jQuery.parseJSON(data.responseText);
		                       console.log("Message: " + r.Message);
		                       console.log("StackTrace: " + r.StackTrace);
		                       console.log("ExceptionType: " + r.ExceptionType);
		                }
				    });
					//return insertID;
    	}

    	function dulicateid(){
    		$('[id]').each(function(){
			  var ids = $('[id="'+this.id+'"]');
			  if(ids.length>1 && ids[0]==this)
			    console.warn('Multiple IDs #'+this.id);
			});
    	}

    	function inputnames(){
    		var i=1;
    		$('[name]').each(function(){
			    console.warn(this.name);

			    //$('.bind').append(''+this.type+' -> '+this.name+'<br>');
			    if(this.type=='text')
			    	$('.bind').append('`'+this.name+'`'+' '+'VARCHAR(255) CHARACTER SET utf8,'+'<br>');
				else if(this.type=='radio')
					$('.bind').append('`'+this.name+'`'+' '+'INT,'+'<br>');
				else if(this.type=='number')
					$('.bind').append('`'+this.name+'`'+' '+'INT,'+'<br>');
				else if(this.type=='select-one')
					$('.bind').append('`'+this.name+'`'+' '+'VARCHAR(80) CHARACTER SET utf8,'+'<br>');
				else
					$('.bind').append('`'+this.name+'`'+' '+'VARCHAR(256) CHARACTER SET utf8,'+'<br>');

				
			    i++;
			});
    	}
    </script>
    <script type="text/javascript">
    	$( "#eightth_form_race" ).addClass( "custom-select" );
    	$( "#fifth_form_race" ).addClass( "custom-select" );
    	$( "#nineth_form_nationality" ).addClass( "custom-select" );
		$( "#nineth_form_nationality2" ).addClass( "custom-select" );
		$( "#fifth_form_nationality" ).addClass( "custom-select" );
		$("#fifth_form_nationality").prop('required',true);
		$( "#fifth_form_nationalit2" ).addClass( "custom-select" );
		$( "#eightth_form_nationalit" ).addClass( "custom-select" );
    </script>
    <script type="text/javascript">
    	var i="<?php echo $p;?>";
    $(".addrow").click(function(){
    	
    	$("#sixthcustomFields").append('<div id="a'+i+'" class="row"> <div class="col-sm"> <div class="md-form" > <input name="sixth_form_loan_date[]" type="text" class="form-control sixth_form_loan_date" id="sixth_form_loan_date'+(i+1)+'" required> </div> </div> <div class="col-sm"> <div class="md-form" > <input name="sixth_form_name_of_m[]" id="sixth_form_name_of_m'+(i+1)+'" type="text" class="form-control sixth_form_name_of_m" required> </div> </div> <div class="col-sm"> <div class="md-form" > <input name="sixth_form_loan_amt[]" min="1" type="number" class="form-control sixth_form_loan_amt" id="sixth_form_loan_amt'+(i+1)+'" required> </div> </div> <div class="col-sm"> <div class="md-form" > <div class="form-group"> <select class="custom-select sixth_form_installment" name="sixth_form_installment[]" id="sixth_form_installment'+(i+1)+'"> <option value="1">1 Time</option> <option value="2">Monthly</option> <option value="3">Payday</option> <option value="4">Biweekly</option> <option value="5">Weekly</option> </select> </div> </div> </div><div class="col-sm"> <div class="md-form" > <input name="sixth_form_insta_duration[]" min="1" id="sixth_form_insta_duration'+(i+1)+'" type="number" class="form-control sixth_form_insta_duration" required> <label>x</label> </div> </div><div class="col-sm"> <div class="md-form" > <input name="sixth_form_insta_amt[]" id="sixth_form_insta_amt'+(i+1)+'" min="1" type="number" class="form-control sixth_form_insta_amt" required> <label>$</label> </div> </div> <div class="col-sm">   <div class="col-sm"><img id="b'+i+'" style="cursor: hand; width: 62px; height:55px; border: none; margin-top:20px; cursor:hand" src="<?php echo $minus; ?>" class="form-control addm" /></div> </div> </div>');
    	$('#sixth_form_loan_date'+(i+1)).mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
            i++;
            
    });
    
    $('#sixthcustomFields').delegate('.addm', 'click', function()
      {
        var id = $(this).attr('id').slice(1);
        console.log(id);
        $('#a'+id).remove();
      });

    var j="<?php echo $q; ?>";
    $(".addrowtenth").click(function(){
    	$("#tenthcustomFields").append('<div id="b'+j+'" class="row"> <div class="col-sm"> <div class="md-form" > <input name="tenth_form_date[]" id="tenth_form_date'+(j+1)+'" type="text" class="form-control tenth_form_date" required> </div> </div> <div class="col-sm"> <div class="md-form" > <input name="tenth_form_name_ml[]" type="text" id="tenth_form_name_ml'+(j+1)+'" class="form-control tenth_form_name_ml" required> </div> </div> <div class="col-sm"> <div class="md-form" > <input name="tenth_form_loan_amount[]" type="text" class="form-control tenth_form_loan_amount" id="tenth_form_loan_amount'+(j+1)+'" required> </div> </div> <div class="col-sm"> <div class="md-form" > <div class="form-group"> <select class="custom-select tenth_form_pay_mode" name="tenth_form_pay_mode[]"><option value="1">Weekly</option><option value="2">Biweekly</option> <option value="3">Monthly</option> <option value="4">Payday</option> </select> </div> </div> </div> <div class="col-sm"> <div class="row"> <div class="col-sm"> <div class="md-form" > <input name="tenth_form_installment[]" type="number" min="1" class="form-control tenth_form_installment no-spin" required> <label>x</label> </div> </div> <div class="col-sm"> <div class="md-form" > <input name="tenth_form_inst_amt[]" min="1" type="number" class="form-control tenth_form_inst_amt no-spin" required> <label>$</label> </div> </div><div class="col-sm"><img id="b'+j+'" style="cursor: hand; width: 62px; height:55px; border: none; margin-top:20px;cursor:hand;" src="<?php echo $minus; ?>" class="form-control addme" /></div> </div> </div> </div>');
    		$('#tenth_form_date'+(j+1)).mask("99-99-9999",{placeholder:"DD-MM-YYYY"});
            j++;
    });
    
    $('#tenthcustomFields').delegate('.addme', 'click', function()
      {
        var id = $(this).attr('id').slice(1);
        console.log(id);
        $('#b'+id).remove();
      });
    

    $('#fifth_form_noc').on('input', function() {
    // do your stuff
    	var k=0;
    	var noc = $(this).val();
    	$("#nocage").html('');
    	//console.log('Manoj val = '+noc);
    	if(noc>0){
    		var nth = '';
    		
    		for (var l = 1; l <= noc; l++) {
    			if(l==1) nth= '1st';
	    		if(l==2) nth= '2nd';
	    		if(l==3) nth= '3rd';
	    		if(l>=4) nth= l+'th';
    			$("#nocage").append('<input name="fifth_form_noc_age[]" type="number"  class="form-control1 no-spin" min="0" style="width: 30px;">'+nth);
    		}
    		
    	}
    	
    	
	});
	$('input[type=radio][name=sixth_form_bonus]').on('input', function() {
    	var value = $(this).val();
    	if(value=='0'){
			    	$('#sixth_form_estimated_date').attr("disabled", "disabled");
			    	$('#sixth_form_amount_getting').attr("disabled", "disabled");
			    	$('#sixth_form_estimated_date').removeAttr("required");
			    	$('#sixth_form_amount_getting').removeAttr("required");
			    }else{
			    	$('#sixth_form_estimated_date').removeAttr("disabled");
			    	$('#sixth_form_amount_getting').removeAttr("disabled");
			    	$('#sixth_form_estimated_date').attr("required","");
			    	$('#sixth_form_amount_getting').attr("required","");
			    	var a = $('#sixth_form_estimated_date').val();
			    	var b = $('#sixth_form_amount_getting').val();
			    	if(a=='' || b==''){
			    		//alert('Please enter esimated month and amount for bonus'); 
			    		return false; 
			    	}
			    }
    	
	});

	$('input[type=radio][name=sixth_form_aws]').on('input', function() {
    	var value = $(this).val();
    	if(value=='0'){
			    	$('#sixth_form_estimated_date2').attr("disabled", "disabled");
			    	$('#sixth_form_amount_getting2').attr("disabled", "disabled");
			    	$('#sixth_form_estimated_date2').removeAttr("required");
			    	$('#sixth_form_amount_getting2').removeAttr("required");
			    }else{
			    	$('#sixth_form_estimated_date2').removeAttr("disabled");
			    	$('#sixth_form_amount_getting2').removeAttr("disabled");
			    	$('#sixth_form_estimated_date2').attr("required","");
			    	$('#sixth_form_amount_getting2').attr("required","");
			    	var a = $('#sixth_form_estimated_date2').val();
			    	var b = $('#sixth_form_amount_getting2').val();
			    	if(a=='' || b==''){
			    		//alert('Please enter esimated month and amount for AWS'); 
			    		return false; 
			    	}
			    }
    	
	});

	$('input[type=radio][name=sixth_form_creditcard]').on('input', function() {
		var value = $(this).val();
		if(value=='0'){
			$('.sixth_form_cc').hide();
		}else{
			$('.sixth_form_cc').show();
		}
	});
	$('input[type=radio][name=sixth_form_ml]').on('input', function() {
		var value = $(this).val();
		if(value=='0'){
			$('#sixth_form_mlid').hide();
		}else{
			$('#sixth_form_mlid').show();
		}
	});
	 
	 $('input[type=radio][name=eightth_form_bankrupt]').on('input', function() {
    	var value = $(this).val();
    	if(value=='0'){
    				$('.eightth_form_bankruptClass').hide();
			    	//$('#eightth_form_specify').attr("disabled", "disabled");
			    	$('#eightth_form_specify').removeAttr("required");
			    }else{
			    	//$('#eightth_form_specify').removeAttr("disabled");
			    	$('#eightth_form_specify').attr("required","");
			    	$('.eightth_form_bankruptClass').show();
			    	
			    	var a = $('#eightth_form_specify').val();
			    	
			    	if(a==''){
			    		//alert('Please specify bankruptcy reason'); 
			    		return false; 
			    	}
			    }
    	
	});

	 $('input[type=radio][name=eightth_form_address_emp]').on('input', function() {
		var value = $(this).val();
		if(value=='1'){
			$('.eightth_form_empClass').show();
			$('.eightth_form_rentClass').hide();
		}else{
			$('.eightth_form_empClass').show();
			$('.eightth_form_rentClass').show();
		}
	});

	 $('input[type=radio][name=tenth_form_ml]').on('input', function() {
		var value = $(this).val();
		if(value=='0'){
			$('#tenth_form_dynamicID').hide();
		}else{
			$('#tenth_form_dynamicID').show();
		}
	});	
	 	$('select[name=fifth_form_address]').change('change', function() {
	 	//$('input[type=radio][name=fifth_form_address]').on('input', function() {
		var value = $(this).val();
		if(value=='5'){
			$('.fifth_form_othersCLASS').show();
		}else{
			$('.fifth_form_othersCLASS').hide();
		}
	});
	 $('input[type=radio][name=sixth_form_bonus]').on('input', function() {
		var value = $(this).val();
		if(value=='1'){
			$('.sixth_bonusCLASS').show();
		}else{
			$('.sixth_bonusCLASS').hide();
		}
	});
	 $('input[type=radio][name=sixth_form_aws]').on('input', function() {
		var value = $(this).val();
		if(value=='1'){
			$('.sixth_awsCLASS').show();
		}else{
			$('.sixth_awsCLASS').hide();
		}
	});
	 //$('input[type=radio][name=sixth_form_parttime_job]').on('input', function() {
	 	$('select[name=sixth_form_parttime_job]').change('change', function() {
		var value = $(this).val();
		if(value=='5'){
			$('.sixth_form_property_saleClass').show();
		}else{
			$('.sixth_form_property_saleClass').hide();
		}
	});
	 $('input[type=radio][name=sixth_form_repayment_yes]').on('input', function() {
		var value = $(this).val();
		if(value=='1'){
			$('.sixth_income_sourceClass').show();
		}else{
			$('.sixth_income_sourceClass').hide();
		}
	});

	 $('#sixth_form_monthly').change('change', function() {
		var value = $(this).val();
		console.log(value);
		if(value == '1'){
			$('.sixth_form_whichdayofthemonthCLASS').show();
			$('.sixth_form_receive_paymentCLASS').hide();
		}else{
			$('.sixth_form_receive_paymentCLASS').show();
			$('.sixth_form_whichdayofthemonthCLASS').hide();
		}
	});
    </script>
    
    
    <div class="bind"></div>
    
</body>

</html>