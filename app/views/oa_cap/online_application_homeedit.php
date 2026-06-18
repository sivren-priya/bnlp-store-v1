<?php 
$plus = BASEURL."files/plus100.png"; 
$minus = BASEURL."files/minus100.png";
//echo site_url(); die();
//echo $rows['third_form_name']; die();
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
		.md-form label,.md-form label.active,.md-form input[type=date].valid, .md-form input[type=date]:focus.valid, .md-form input[type=datetime-local].valid, .md-form input[type=datetime-local]:focus.valid, .md-form input[type=email].valid, .md-form input[type=email]:focus.valid, .md-form input[type=number].valid, .md-form input[type=number]:focus.valid, .md-form input[type=password].valid, .md-form input[type=password]:focus.valid, .md-form input[type=search-md].valid, .md-form input[type=search-md]:focus.valid, .md-form input[type=search].valid, .md-form input[type=search]:focus.valid, .md-form input[type=tel].valid, .md-form input[type=tel]:focus.valid, .md-form input[type=text].valid, .md-form input[type=text]:focus.valid, .md-form input[type=time].valid, .md-form input[type=time]:focus.valid, .md-form input[type=url].valid, .md-form input[type=url]:focus.valid, .md-form textarea.md-textarea.valid, .md-form textarea.md-textarea:focus.valid,.md-form input[type=number].valid,.md-form input[type=date], .md-form input[type=datetime-local], .md-form input[type=email], .md-form input[type=number],.error,.md-form input[type=text],[type="radio"]:checked + label,.form-inline label,[type="radio"]:not(:checked) + label,.custom-select,form label,label,.md-form,.col-sm{ font-size: 13px; font-weight: normal; font-family: arial; }
			h3,h5,.h3,h4,.h4{ font-size: 18px; font-family: arial; }	
			.with-gap,.input[type=radio], input[type=radio]{ cursor: pointer;  }
	</style>
</head>

<body class="grey lighten-4">

    <!-- Start your project here-->
    <section>
    	<div class="container-fluid first-form" style="padding-top: 10%;max-width: 550px; display: none;">
    	<div class="align-items-center" style="height: 100%;">
                <div class="row">
                    <div class="col">
                        	<!--Card-->
							<div class="card">
							    <!--Card content-->
							    <div class="card-body">
							        <!--Title-->
							        <h4 class="card-title">Online Application: Click on customer type</h4>
							        <p> 
							        	
							        </p>
							        <!--Text-->
							        
							        <button type="button oa_old" class="btn btn-default btn-lg btn-block">Existing Customer</button>
							        <br><br>
									<button type="button" class="btn btn-light-blue btn-lg btn-block oa_new">New Customer</button>
							    </div>

							</div>
							<!--/.Card-->
                        
                    </div>
                </div>
        </div>
		</div>
	</section>

	<section>
    	<div class="container-fluid second-form" style="padding-top: 10%;max-width: 550px;display: none;">
    	<div class="align-items-center" style="height: 100%;">
    				<div class="row">
	                    <div class="col" style="">
	                    	<!--Card-->
								<div class="card">
								    <!--Card content-->
								    <div class="card-body">
								        <!--Title-->
								        <h4 class="card-title">Online Application: New Customer</h4>
								        <p> </p>
								        <!--Text-->
								        
								        <button type="button" class="btn btn-default btn-lg btn-block oa_employed">Employee</button>
								        <br><br>
										<button type="button" class="btn btn-light-blue btn-lg btn-block oa_domestic_helper">Domestic Helper</button>
										<br><br>
										<button type="button" class="btn btn-default btn-lg btn-block oa_employed">Others</button>
								    </div>

								</div>
								<!--/.Card-->
	                    </div>
                    </div>
                    	
                    
        </div>
		</div>
	</section>

	<section>
		<div class="container-fluid third-form" style="max-width: 1024px; display: none;">
			<div class="align-items-center" style="margin-top: 2%; ">
                    		
                    		
							<form class="card card-body" id="third-form" method="post" action="<?php echo site_url()."/oapps/edit";?>" accept-charset="UTF-8"  novalidate>
								<div class="row ">
									<div class="col-sm-12">
										<p class="h3 text-center mb-4">NEW CUSTOMER FORM - EMPLOYEE</p>
									</div>
								</div>
								<div class="row ">
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input  name="third_form_name" id="fu" type="text"  class="form-control" value="<?php echo $rows['third_form_name']?>" required>

									        <label for="fu">Name</label>
									    </div>
									    
									</div>
									<div class="col-sm" >
										<div class="md-form" >
									        
									        <input name="third_form_handphone" type="number"  class="form-control no-spin" minlength="8" maxlength="8" value="<?php echo $rows['third_form_handphone']?>" required>
									        <label >Handphone</label>
									    </div>
										    
									</div>
								</div>
							    
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="third_form_fin" type="text"  class="form-control" value="<?php echo $rows['third_form_fin']?>" required>
									        <label >NRIC/Fin</label>
									    </div>
									</div>
									
								</div>
								
								<div style="height: 14px; width: 100%;"></div>
								
								<div class="row">
									<div class="col-sm" >
										<div style="padding-top: 10px;">
									        
									        <span style="color: #757575;">Are you a bankruptcy?</span>
									    </div>
									</div>
									<div class="col-sm form-inline" >
										<!-- Default checkbox -->
												
										    <div class="form-check mr-3">
										        <input name="third_form_bankruptcy" class="with-gap" type="radio" <?php if($rows['third_form_bankruptcy']=='1') {echo "checked='checked'";} ?> id="radio_69" value="1"  required/>
										        <label for="radio_69" >Yes</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="third_form_bankruptcy" class="with-gap" type="radio" <?php if($rows['third_form_bankruptcy']=='0') {echo "checked='checked'";} ?> id="radio_70" value="0" />
										        <label for="radio_70" >No</label>
										    </div>

										   
									</div>
								</div>
								<div style="height: 14px; width: 100%;"></div>
								
								<div class="row">
									<div class="col-sm">
										<div style="padding-top: 10px;">
									        
									        
									        <span style="color: #757575;">Do you have proof of income eg, pay slip, bank </span>
									        <span style="color: #757575;">statement, cpf contribution, employment letter</span>
									    </div>
									</div>
									<div class="col-sm form-inline" >
										<!-- Default checkbox -->
												
										    <div class="form-check mr-3">
										        <input name="third_form_incomeproof" class="with-gap" type="radio" <?php if($rows['third_form_incomeproof']=='1') {echo "checked='checked'";} ?> id="radio_71" value="1"  required>
										        <label for="radio_71" >Yes</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="third_form_incomeproof" class="with-gap" type="radio" <?php if($rows['third_form_incomeproof']=='0') {echo "checked='checked'";} ?> id="radio_72" value="0">
										        <label for="radio_72" >No</label>
										    </div>

										    
									</div>
								</div>
								<div style="height: 14px; width: 100%;"></div>
								<div class="row">
									<div class="col-sm" >
										<div style="padding-top: 10px;">
									        
									        <span style="color: #757575;">Are you a self-employed?</span>
									    </div>
									</div>
									<div class="col-sm form-inline" >
										<!-- Default checkbox -->
												
										    <div class="form-check mr-3">
										        <input name="third_form_self_employed" class="with-gap" type="radio" <?php if($rows['third_form_self_employed']=='1') {echo "checked='checked'";} ?> id="radio_73" value="1" required>
										        <label for="radio_73" >Yes</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="third_form_self_employed" class="with-gap" type="radio" <?php if($rows['third_form_self_employed']=='0') {echo "checked='checked'";} ?> id="radio_74" value="0">
										        <label for="radio_74" >No</label>
										    </div>

										    
									</div>
								</div>

								<div style="height: 14px; width: 100%;"></div>
								<div class="row">
									<div class="col-sm" >
										<div style="padding-top: 10px;">
									        
									        <span style="color: #757575;">Are you a Political-Exposed Personnel and or for beneficial borrower with individual or company benefit from this loan? If Yes, Please Specify</span>
									    </div>
									</div>
									<div class="col-sm form-inline" >
										<!-- Default checkbox -->
												
										    <div class="form-check mr-3">
										        <input name="third_form_political" class="with-gap" type="radio" <?php if($rows['third_form_political']=='1') {echo "checked='checked'";} ?> id="radio_201" value="1" required>
										        <label for="radio_201" >Yes</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="third_form_political" class="with-gap" type="radio" <?php if($rows['third_form_political']=='0') {echo "checked='checked'";} ?> id="radio_202" value="0" >
										        <label for="radio_202" >No</label>
										    </div>

										    
									</div>
								</div>

								<div style="height: 14px; width: 100%;"></div>
								<div class="row">
									<div class="col-sm" >
										<div style="padding-top: 10px;">
									        
									        <span style="color: #757575;">Are you staying in a Dormitory or company office?</span>
									    </div>
									</div>
									<div class="col-sm form-inline" >
										<!-- Default checkbox -->
												
										    <div class="form-check mr-3">
										        <input name="third_form_dormitory" class="with-gap" type="radio" <?php if($rows['third_form_dormitory']=='1') {echo "checked='checked'";} ?> id="radio_203" value="1" required>
										        <label for="radio_203" >Yes</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="third_form_dormitory" class="with-gap" type="radio" <?php if($rows['third_form_dormitory']=='0') {echo "checked='checked'";} ?> id="radio_204" value="0">
										        <label for="radio_204" >No</label>
										    </div>

										    
									</div>
								</div>
								<div style="height: 14px; width: 100%;"></div>
								<div class="row" style="border: 1px solid #CCC;padding: 5px;">
									<div class="col-sm">
										<span style="color: blue;">
											To proceed, you agreed to let us keep a copy of all information you provided even at anytime you cancel this application or decided not to take up the loan. for more information pls <span aria-hidden="true" data-toggle="modal" data-target="#form3agree" style="cursor: pointer;color: #blue;text-decoration: underline;">click here</span>
											<br><br>
											1. It is an offence to declare a false residential address under the NATIONAL REGISTRATION ACT and liable for fine and/or jail term.<br><br>
											2. Under the law, any person without employment is not allow to take up a loan from Moneylenders in Singapore. Details may be submit to the Enforcement Authority for further investigation regard to the false information.
										</span>
									</div>
								</div>								
							    <!--form button goes here-->
							    <div style="height: 14px; width: 100%;"></div>
								
							    <div class="row">
									<div class="col-sm text-center">
										<input class="btn btn-default" id="btnProceeds" type="submit" value="Proceed"/>
										<!--<input class="btn btn-default cancel" type="button" value="Cancel"/>-->
										
									</div>
								</div>
								<input type="hidden" name="lid" value="">
								<input type="hidden" name="formstatus" id="formstatus" value="0">

								<!--REMEMBER DISABLED FIELD WILL NOT BE SAVED IN DATABASE
									formstatus=2 = rejected
								-->
							</form>
						
							<!-- Material form login -->
        	</div>
        </div>
    </section>

    <section>
    	<div class="container-fluid fourth-form" style="max-width: 1024px; display: none;">
    		<div class="align-items-center" style="margin-top: 2%; ">
    		<form class="card card-body" id="fourth-form" method="post" action="<?php echo site_url()."/oapps/edit";?>" accept-charset="UTF-8"  novalidate>
    			<div class="row">
    				<div class="col text-center" style="color: red"><h4>YOU MIGHT NOT BE ELIGIBLE FOR A LOAN, PLEASE APPROACH THE LOAN OFFICER FOR ADVICE</h3></div>
    			</div>
    			<div class="row">
    				<div class="col">&nbsp;</div>
    			</div>
    			<!--previous question starts here-->
    				<div class="th_bankrupt" style="height: 14px; width: 100%;"></div>
								
								<div class="row th_bankrupt">
									<div class="col-sm" >
										<div style="padding-top: 10px;">
									        
									        <span style="color: #757575;">Are you a bankruptcy?</span>
									    </div>
									</div>
									<div class="col-sm form-inline" >
										<!-- Default checkbox -->
												
										    <div class="form-check mr-3">
										        <input name="third_form_bankruptcy_e" class="with-gap" type="radio" <?php if($rows['third_form_bankruptcy_e']=='1') {echo "checked='checked'";} ?> id="radio_69" value="1" required/>
										        <label for="radio_69" >Yes</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="third_form_bankruptcy_e" class="with-gap" type="radio" <?php if($rows['third_form_bankruptcy_e']=='0') {echo "checked='checked'";} ?> id="radio_70" value="0" />
										        <label for="radio_70" >No</label>
										    </div>

										   
									</div>
								</div>
								<div class="th_bankrupt" style="height: 14px; width: 100%;"></div>
								
								<div class="row th_incomeproof">
									<div class="col-sm">
										<div style="padding-top: 10px;">
									        
									        
									        <span style="color: #757575;">Do you have proof of income eg, pay slip, bank </span>
									        <span style="color: #757575;">statement, cpf contribution, employment letter</span>
									    </div>
									</div>
									<div class="col-sm form-inline" >
										<!-- Default checkbox -->
												
										    <div class="form-check mr-3">
										        <input name="third_form_incomeproof_e" class="with-gap" type="radio" <?php if($rows['third_form_incomeproof_e']=='1') {echo "checked='checked'";} ?> id="radio_71" value="1" required>
										        <label for="radio_71" >Yes</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="third_form_incomeproof_e" class="with-gap" type="radio" <?php if($rows['third_form_incomeproof_e']=='0') {echo "checked='checked'";} ?> id="radio_72" value="0">
										        <label for="radio_72" >No</label>
										    </div>

										    
									</div>
								</div>
								<div class="th_incomeproof" style="height: 14px; width: 100%;"></div>
								<div class="row th_self_employed">
									<div class="col-sm" >
										<div style="padding-top: 10px;">
									        
									        <span style="color: #757575;">Are you a self-employed?</span>
									    </div>
									</div>
									<div class="col-sm form-inline" >
										<!-- Default checkbox -->
												
										    <div class="form-check mr-3">
										        <input name="third_form_self_employed_e" class="with-gap" type="radio" <?php if($rows['third_form_self_employed_e']=='1') {echo "checked='checked'";} ?> id="radio_73" value="1" required>
										        <label for="radio_73" >Yes</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="third_form_self_employed_e" class="with-gap" type="radio" <?php if($rows['third_form_self_employed_e']=='0') {echo "checked='checked'";} ?> id="radio_74" value="0">
										        <label for="radio_74" >No</label>
										    </div>

										    
									</div>
								</div>

								<div class="th_self_employed" style="height: 14px; width: 100%;"></div>
								<div class="row th_political">
									<div class="col-sm" >
										<div style="padding-top: 10px;">
									        
									        <span style="color: #757575;">Are you a Political-Exposed Personnel and or for the beneficial borrower with individual or company benefit from this loan? If Yes, Please Specify</span>
									    </div>
									</div>
									<div class="col-sm form-inline" >
										<!-- Default checkbox -->
												
										    <div class="form-check mr-3">
										        <input name="third_form_political_e" class="with-gap" type="radio" <?php if($rows['third_form_political_e']=='1') {echo "checked='checked'";} ?> id="radio_201" value="1" required>
										        <label for="radio_201" >Yes</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="third_form_political_e" class="with-gap" type="radio" <?php if($rows['third_form_political_e']=='0') {echo "checked='checked'";} ?> id="radio_202" value="0">
										        <label for="radio_202" >No</label>
										    </div>

										    
									</div>
								</div>

								<div class="th_political" style="height: 14px; width: 100%;"></div>
								<div class="row th_dormitory">
									<div class="col-sm" >
										<div style="padding-top: 10px;">
									        
									        <span style="color: #757575;">Are you staying in a Dormitory or company office?</span>
									    </div>
									</div>
									<div class="col-sm form-inline" >
										<!-- Default checkbox -->
												
										    <div class="form-check mr-3">
										        <input name="third_form_dormitory_e" class="with-gap" type="radio" <?php if($rows['third_form_dormitory_e']=='1') {echo "checked='checked'";} ?> id="radio_203" value="1" required>
										        <label for="radio_203" >Yes</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="third_form_dormitory_e" class="with-gap" type="radio" <?php if($rows['third_form_dormitory_e']=='0') {echo "checked='checked'";} ?> id="radio_204" value="0">
										        <label for="radio_204" >No</label>
										    </div>

										    
									</div>
								</div>
								<div class="th_dormitory" style="height: 14px; width: 100%;"></div>
    			<!--previous question ends here-->
    			<div class="row">
    				<div class="col text-right" style="color: red;">
    					FOR OFFICIAL USED, PLS DO NOT CLICK 
    				</div>
    			</div>
    			<div class="row">
    				<div class="col text-right">
    					<button type="button" class="btn btn-primary override">Override</button>
    					<button type="button" class="btn btn-danger reject" data-back="third-form">Reject</button>
    				</div>
    			</div>
    			<input type="hidden" name="lid" value="">  
    			

    		</form>
    		</div>
    	</div>
    </section>

	<section>
		<div class="container-fluid fifth-form" style="max-width: 1024px; display: none;">
			<div class="align-items-center" style="margin-top: 2%; ">
                    	
							<form class="card card-body" id="fifth-form" method="post" action="<?php echo site_url()."/oapps/edit";?>" accept-charset="UTF-8"  novalidate>
								<div class="row ">
									<div class="col-sm-12">
										<p class="h3 text-center mb-4" style="text-transform: uppercase;" >New Customer Form</p>
									</div>
								</div>
								<div class="row ">

									<div class="col-sm-5">
										<div class="md-form" >
									        
									        <input name="fifth_form_name" id="fifth_form_name" type="text"  class="form-control" value="<?php echo $rows['third_form_name']?>" required disabled>
									        <label for="fifth_form_name" id="nameinpass">Name as in NRIC Passport</label>
									    </div>
									    
									</div>
									<div class="col-sm-7" >
										<!-- Default checkbox -->
										<div class="row">
										   <div class="col-sm form-inline">	
											    <div class="form-check mr-3">
											        <input name="fifth_form_surname" class="with-gap" type="radio" <?php if($rows['fifth_form_surname']=='1') {echo "checked='checked'";} ?> id="radio_3" value="1" required checked="checked">
											        <label for="radio_3">Mr</label>
											    </div>

											    <!-- Filled-in checkbox -->
											    <div class="form-check mr-3">
											        <input name="fifth_form_surname" class="with-gap" type="radio" <?php if($rows['fifth_form_surname']=='2') {echo "checked='checked'";} ?> id="radio4" value="2">
											        <label for="radio4">Ms</label>
											    </div>

											    <div class="form-check mr-3">
											        <input name="fifth_form_surname" class="with-gap" type="radio" <?php if($rows['fifth_form_surname']=='3') {echo "checked='checked'";} ?> id="radio5" value="3">
											        <label for="radio5" >Mdm</label>
											    </div>

											    <div class="form-check mr-3">
											        <input name="fifth_form_surname" class="with-gap" type="radio" <?php if($rows['fifth_form_surname']=='4') {echo "checked='checked'";} ?> id="radio6" value="4" required>
											        <label for="radio6" >Dr</label>
											    </div>
										   </div>
										</div>    
										
										<div class="row">
										    	<div class="col-sm form-inline">
										    		<div class="form-check mr-3">
											        <input name="fifth_form_sex" class="with-gap" type="radio" <?php if($rows['fifth_form_sex']=='1') {echo "checked='checked'";} ?> id="radio10" value="1" required checked="checked">
											        <label for="radio10">
											        	Male
											        </label>
											    </div>

											    <!-- Filled-in checkbox -->
											    <div class="form-check mr-3">
											        <input name="fifth_form_sex" class="with-gap" type="radio" <?php if($rows['fifth_form_sex']=='2') {echo "checked='checked'";} ?> id="radio11" value="2">
											        <label for="radio11" >Female</label>
											    </div>
										    	</div>
										</div>
										    
									</div>
								</div>
							    
								<div class="row">
									<div class="col-sm" >
										<div class="md-form" >
									        
									        <input name="fifth_form_fin" id="fifth_form_fin" type="text"  class="form-control" value="<?php echo $rows['third_form_fin']?>" required disabled>
									        <label for="fifth_form_fin" id="nricfrmfin">NRIC No./Fin No.</label>
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input type="text" name="fifth_form_dob" id="mdate" class="form-control" maxlength="10" value="<?php echo date("d-m-Y", strtotime($rows['fifth_form_dob'])); ?>" required>
									        <label >Date Of Birth(DD-MM-YYYY)</label>
									    </div> 
									</div>
								</div>
								<div id="work_permit" >
									<div class="row">
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="fifth_form_work_permit" id="fifth_form_work_permit" type="text"  class="form-control" value="<?php echo $rows['fifth_form_work_permit']?>" maxlength="9">
										        <label for="fifth_form_work_permit">Work Permit Number</label>
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="fifth_form_doa" id="fifth_form_doa" type="text" class="form-control" value="<?php echo date("d-m-Y", strtotime($rows['fifth_form_doa'])); ?>" disabled>
										        <label for="fifth_form_doa">Date of Application</label>
										    </div>
										</div>
										
									</div>
									<div class="row">
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="fifth_form_work_passsr" id="fifth_form_work_passsr" type="text"  class="form-control" value="<?php echo $rows['fifth_form_work_passsr']?>" maxlength="9">
										        <label for="fifth_form_work_passsr">Work Pass Serial No.</label>
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="fifth_form_passexp_date" id="fifth_form_passexp_date" type="text" class="form-control" value="<?php echo date("d-m-Y", strtotime($rows['fifth_form_passexp_date'])); ?>">
										        <label for="fifth_form_passexp_date">Passport Expire Date</label>
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="fifth_form_workpassexp_date" id="fifth_form_workpassexp_date" type="text" class="form-control" value="<?php echo date("d-m-Y", strtotime($rows['fifth_form_workpassexp_date'])); ?>">
										        <label for="fifth_form_workpassexp_date">Work Pass Expire Date</label>
										    </div>
										</div>
										
									</div>
								</div>
								<div class="row">
									<div class="col-sm form-inline" >
										<!-- Default checkbox -->
										    <div class="form-check mr-3">
										        <input name="fifth_form_mstatus" class="with-gap" type="radio" <?php if($rows['fifth_form_mstatus']=='1') {echo "checked='checked'";} ?> id="radiosingle" value="1" required checked="checked">
										        <label for="radiosingle" >Single</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="fifth_form_mstatus" class="with-gap" type="radio" <?php if($rows['fifth_form_mstatus']=='2') {echo "checked='checked'";} ?> id="radio7" value="2">
										        <label for="radio7" >Married</label>
										    </div>

										    <!-- Default checkbox -->
										    

										    <div class="form-check mr-3">
										        <input name="fifth_form_mstatus" class="with-gap" type="radio" <?php if($rows['fifth_form_mstatus']=='3') {echo "checked='checked'";} ?> id="radio8"  value="3">
										        <label for="radio8" >Divorced</label>
										    </div>

										    <div class="form-check mr-3">
										        <input name="fifth_form_mstatus" class="with-gap" type="radio" <?php if($rows['fifth_form_mstatus']=='4') {echo "checked='checked'";} ?> id="radio9" value="4">
										        <label for="radio9" >Widowed</label>
										    </div>
										    
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <label >Nationality</label><br><br>
									        <?php echo $fifthformrace;  ?>
									    </div> 
									</div>
								</div>
								
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="fifth_form_noc" id="fifth_form_noc" type="number" min="0"  class="form-control" value="<?php echo $rows['fifth_form_noc']?>">
									        <label >No. of Children</label>
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <br>
									        <div id="nocage"></div>
									        <label class="active">Children Age</label>
									    </div>
									</div>
									
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="fifth_form_handphone" id="fifth_form_handphone" type="number"  class="form-control no-spin" minlength="8" maxlength="8" value="<?php echo $rows['fifth_form_handphone']?>" disabled required>
									        <label for="fifth_form_handphone" id="fifth_form_handphonelbl">Handphone1</label>
									    </div> 
									</div>
									<div class="col-sm form-inline" >
										<!-- Default checkbox -->
										    <div class="form-check mr-3">
										        <input name="fifth_form_mtype" class="with-gap" type="radio" <?php if($rows['fifth_form_mtype']=='1') {echo "checked='checked'";} ?> id="radio12"  value="1" required checked="checked">
										        <label for="radio12" >Prepaid</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="fifth_form_mtype" class="with-gap" type="radio" <?php if($rows['fifth_form_mtype']=='2') {echo "checked='checked'";} ?> id="radio13" value="2">
										        <label for="radio13" >Postpaid</label>
										    </div>
										    
									</div>
									
									
								</div>
								
								
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="fifth_form_handphone2" type="number"  class="form-control no-spin" minlength="8" maxlength="8" value="<?php echo $rows['fifth_form_handphone2']?>">
									        <label >Handphone2</label>
									    </div> 
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="fifth_form_hometel" type="number"  class="form-control no-spin" minlength="8" maxlength="8" value="<?php echo $rows['fifth_form_hometel']?>">
									        <label >Home Tel</label>
									    </div> 
									</div>
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="fifth_form_resaddress" type="text"  class="form-control" required value="<?php echo $rows['fifth_form_resaddress']?>">
									        <label >Residential Address</label>
									    </div>
									</div>
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="fifth_form_unitno" id="fifth_form_unitno" type="text" maxlength="9" value="<?php echo $rows['fifth_form_unitno']?>"  class="form-control">
									        <label >Floor - Unit No</label>
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="fifth_form_postcode" type="number"  class="form-control no-spin" maxlength="6"   value="<?php echo $rows['fifth_form_postcode']?>" required>
									        <label >Postcode</label>
									    </div> 
									</div>
								</div>
								<div class="row">
									<div class="col-sm-8 form-inline" >
										
										    <div class="form-check mr-3">
										        
										        <label for="" >Residential: </label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="fifth_form_address" class="with-gap" type="radio" <?php if($rows['fifth_form_address']=='1') {echo "checked='checked'";} ?> id="radio14" value="1" required checked="checked">
										        <label for="radio14" >Owned</label>
										    </div>
										    <div class="form-check mr-3">
										        <input name="fifth_form_address" class="with-gap" type="radio" <?php if($rows['fifth_form_address']=='2') {echo "checked='checked'";} ?> id="radio15" value="2">
										        <label for="radio15" >Parent</label>
										    </div>
										    <div class="form-check mr-3">
										        <input name="fifth_form_address" class="with-gap" type="radio" <?php if($rows['fifth_form_address']=='3') {echo "checked='checked'";} ?> id="radio16" value="3">
										        <label for="radio16" >Rental</label>
										    </div>
										    <div class="form-check mr-3">
										        <input name="fifth_form_address" class="with-gap" type="radio" <?php if($rows['fifth_form_address']=='4') {echo "checked='checked'";} ?> id="radio17" value="4">
										        <label for="radio17" >Relative</label>
										    </div>
										    <div class="form-check mr-3">
										        <input name="fifth_form_address" class="with-gap" type="radio" <?php if($rows['fifth_form_address']=='5') {echo "checked='checked'";} ?> id="radio17other" value="5">
										        <label for="radio17other" >Other</label>
										    </div>
										    
									</div>
									<div class="col-sm-4 fifth_form_othersCLASS" style="display: none;">
										<div class="md-form" >
									        
									        <input name="fifth_form_others" type="text"  class="form-control" value="<?php echo $rows['fifth_form_others']?>">
									        <label >Others</label>
									    </div> 
									</div>
								</div>
								<div style="height: 14px;">&nbsp;</div>
								<div class="row">
									<div class="col-sm form-inline" >
										
										    <div class="form-check mr-3">
										        
										        <label>Residential Type: </label>
										    </div>

										    <!-- Filled-in checkbox -->
										    
										    <div class="form-check mr-3">
										        <input name="fifth_form_hdbflat" class="with-gap" type="radio" <?php if($rows['fifth_form_hdbflat']=='5') { echo "checked='checked'";} ?> id="radioland" value="5" required >
										        <label for="radioland" >Landed</label>
										    </div>
										    <div class="form-check mr-3">
										        <input name="fifth_form_hdbflat" class="with-gap" type="radio" <?php if($rows['fifth_form_hdbflat']=='6') { echo "checked='checked'";} ?> id="radiocondo" value="6">
										        <label for="radiocondo" >Condo/Exec Condo/Private Apt</label>
										    </div>
										    
										    
										</div>
										
								</div>
								<div style="height: 14px;">&nbsp;</div>
								<div class="row">
									<div class="col-sm form-inline" >
										
										    <div class="form-check mr-3" style="display: none;">
										        
										        <label >HDB Flat: </label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="fifth_form_hdbflat" class="with-gap" type="radio" <?php if($rows['fifth_form_hdbflat']=='1') { echo "checked='checked'";} ?> id="radio21" value="1"  >
										        <label for="radio21" >HDB 1-2 rooms</label>
										    </div>
										    <div class="form-check mr-3">
										        <input name="fifth_form_hdbflat" class="with-gap" type="radio" <?php if($rows['fifth_form_hdbflat']=='3') {echo "checked='checked'";} ?> id="radio22" value="3">
										        <label for="radio22" >HDB 3 rooms</label>
										    </div>
										    <div class="form-check mr-3">
										        <input name="fifth_form_hdbflat" class="with-gap" type="radio" <?php if($rows['fifth_form_hdbflat']=='4') {echo "checked='checked'";} ?> id="radio23" value="4">
										        <label for="radio23" >HDB 4 rooms and above</label>
										    </div>
										    
										    
										</div>
								</div>
								<div style="height: 30px">&nbsp;</div>
								<div class="row">
									<div class="col-sm">
										<label for="fifth_form_know_us" >How you get to know us</label>
									</div>
									<div class="col-sm">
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
								<div style="height: 14px;">&nbsp;</div>

								
								
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        <p style="text-transform: uppercase;" >Alternative Details of your next of kin</p>
									    </div>
									</div>
									
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        If Married, details must be Spouse/child/parent. For Single/divorce, details must be Parent/Sibling
									    </div>
									</div>
									
								</div>
								<div class="row">
								   <div class="col-sm" style="border-top: 1px solid #CCC;border-bottom: 1px solid #CCC;border-left: 1px solid #CCC;">
								      <div class="row">
								         <div class="col-sm">
								            <div class="md-form" >
								               <input name="fifth_form_name1" type="text"  class="form-control" required value="<?php echo $rows['fifth_form_name1']?>">
								               <label >Name1</label>
								            </div>
								         </div>
								         <div class="col-sm">
								            <div class="md-form" >
								               <input name="fifth_form_age1" type="number" min="1"  class="form-control" required value="<?php echo $rows['fifth_form_age1']?>">
								               <label >Age</label>
								            </div>
								         </div>
								      </div>
								      <div class="row">
								         <div class="col-sm">
								            <div class="md-form" >
								               <label >Nationality</label><br><br>
								               <?php echo $fifthformnationality;  ?>
								            </div>
								         </div>
								         <div class="col-sm">
								            <div class="md-form" >
								               <input name="fifth_form_relationship" type="text"  class="form-control" required value="<?php echo $rows['fifth_form_relationship']?>">
								               <label >Relationship</label>
								            </div>
								         </div>
								      </div>
								      <div class="row">
								         <div class="col-sm">
								            <div class="md-form" >
								               <input name="fifth_form_contactno1" type="number"  class="form-control no-spin" required value="<?php echo $rows['fifth_form_contactno1']?>">
								               <label >Contact No.</label>
								            </div>
								         </div>
								         <div class="col-sm">
								            <div class="md-form" >
								               <input name="fifth_form_occupation1" required type="text"  class="form-control" value="<?php echo $rows['fifth_form_occupation1']?>">
								               <label >Occupation</label>
								            </div>
								         </div>
								      </div>
								      <div class="row">
								         <div class="col-sm">
								            <div class="md-form" >
								               <input name="fifth_form_income1" required min="0" type="number"  class="form-control" value="<?php echo $rows['fifth_form_income1']?>">
								               <label >Income/Month</label>
								            </div>
								         </div>
								      </div>
								      <div class="row">
								         <div class="col-sm">
								            <div class="md-form" >
								               <input name="fifth_form_nextofkin1" required type="text"  class="form-control" value="<?php echo $rows['fifth_form_nextofkin1']?>">
								               <label >Next of kin local or Foreign Address</label>
								            </div>
								         </div>
								      </div>
								   </div>
								   <div class="col-sm" style="border: 1px solid #CCC;">
								      <div class="row">
								         <div class="col-sm">
								            <div class="md-form" >
								               <input name="fifth_form_name2" type="text"  class="form-control"  value="<?php echo $rows['fifth_form_name2']?>">
								               <label >Name2</label>
								               
								            </div>
								         </div>
								         <div class="col-sm">
								            <div class="md-form" >
								               <input name="fifth_form_age2" min="1" type="number"  class="form-control" value="<?php echo $rows['fifth_form_age2']?>">
								               <label >Age</label>
								            </div>
								         </div>
								      </div>
								      <div class="row">
								         <div class="col-sm">
								            <div class="md-form" >
								               <label >Nationality</label><br><br>
								               <?php echo $fifthformnationality2;  ?>
								            </div>
								         </div>
								         <div class="col-sm">
								            <div class="md-form" >
								               <input name="fifth_form_relationship2" type="text"  class="form-control"  value="<?php echo $rows['fifth_form_relationship2']?>">
								               <label >Relationship</label>
								            </div>
								         </div>
								      </div>
								      <div class="row">
								         <div class="col-sm">
								            <div class="md-form" >
								               <input name="fifth_form_contactno2" type="number"  class="form-control no-spin"  value="<?php echo $rows['fifth_form_contactno2']?>">
								               <label >Contact No.</label>
								            </div>
								         </div>
								         <div class="col-sm">
								            <div class="md-form" >
								               <input name="fifth_form_occupation2" type="text"  class="form-control" value="<?php echo $rows['fifth_form_occupation2']?>">
								               <label >Occupation</label>
								            </div>
								         </div>
								      </div>
								      <div class="row">
								         <div class="col-sm">
								            <div class="md-form" >
								               <input name="fifth_form_income2" min="0" type="number"  class="form-control" value="<?php echo $rows['fifth_form_income2']?>">
								               <label >Income/Month</label>
								            </div>
								         </div>
								      </div>
								      <div class="row">
								         <div class="col-sm">
								            <div class="md-form" >
								               <input name="fifth_form_nextofkin2" type="text"  class="form-control" value="<?php echo $rows['fifth_form_nextofkin2']?>">
								               <label >Next of kin local or Foreign Address</label>
								            </div>
								         </div>
								      </div>
								   </div>
								</div>
								
								
								<div class="row">
									<div class="col-sm-1"></div>
									<div class="col-sm-10">
										<div class="md-form text-center" >
											<button class="btn btn-default fifth-form-btn back" type="button" data-back="third-form">Back</button>
									    <button class="btn btn-default fifth-form-btn" type="submit">Next</button>  
									    <button class="btn btn-default fifth-form-btn cancel-emp" type="button">Cancel</button>  
									    </div>
									</div>
									<div class="col-sm-1">
										<div class="md-form text-right" >
									        1/3
									    </div> 
									</div>
								</div>





							    <!--form button goes here-->
							    <input type="hidden" name="lid" value="">
							</form>
						
							<!-- Material form login -->
        	</div>
        </div>
    </section>  
     
    <section>
		<div class="container-fluid sixth-form" style="max-width: 1024px; display: none;">
			<div class="align-items-center" style="margin-top: 2%; ">
                    	
							<form class="card card-body" id="sixth-form" method="post" action="<?php echo site_url()."/oapps/edit";?>" accept-charset="UTF-8"  novalidate>
								<div class="row ">
									<div class="col-sm-12">
										<p class="h3 text-center mb-4" style="text-transform: uppercase;" >New Customer Form</p>
									</div>
								</div>
								<div class="row">
									<div class="col">
										<p style="text-transform: uppercase;" >Tell us more about your employment now</p>
									</div>
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="sixth_form_companyname" type="text"  class="form-control" value="<?php echo $rows['sixth_form_companyname']?>" required>
									        <label >Company Name</label>
									    </div>
									</div>
									<div class="col-sm form-inline" >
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
									
									
									<div class="col-sm">
										<div class="md-form" >
									        <input type="text"  class="form-control" disabled="disabled" style="border: none;">
									        <label ></label>
									    </div> 
									    
									</div>
								</div>
							    
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="sixth_form_occupation" type="text"  class="form-control" value="<?php echo $rows['sixth_form_occupation']?>" required>
									        <label >Occupation</label>
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="sixth_form_department" type="text"  class="form-control" value="<?php echo $rows['sixth_form_department']?>" required>
									        <label >Department</label>
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="sixth_form_position" type="text"  class="form-control" value="<?php echo $rows['sixth_form_position']?>">
									        <label >Position</label>
									    </div> 
									</div>
								</div>

								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="sixth_form_monthly_income" min="1" type="number"  class="form-control" value="<?php echo $rows['sixth_form_monthly_income']?>" required>
									        <label >Monthly Income $</label>
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="sixth_form_annual_income" min="1" type="number"  class="form-control" value="<?php echo $rows['sixth_form_annual_income']?>" required>
									        <label >Annual Income $</label>
									    </div> 
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        <label class="active">Which day is your payday</label>

									    </div>
									    <div class="row">
									    	<div class="col-sm">
									    		<div class="md-form" >
											        <input max="31" name="sixth_form_payday_1" type="text"  class="form-control no-spin" value="<?php echo $rows['sixth_form_payday_1']?>" required>
											        <label >1</label>
											    </div>
									    	</div>
									    	<div class="col-sm">
									    		<div class="md-form" >
											        <input max="31" name="sixth_form_payday_2" type="text"  class="form-control no-spin" value="<?php echo $rows['sixth_form_payday_2']?>">
											        <label >2</label>
											    </div>
									    	</div>
									    </div> 
									</div>
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        Length of current job
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="sixth_form_job_year" type="number"  class="form-control" min="0" max="100" value="<?php echo $rows['sixth_form_job_year']?>" required>
									        <label >Year</label>
									    </div> 
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="sixth_form_job_month" type="number"  class="form-control" min="0" max="11" value="<?php echo $rows['sixth_form_job_month']?>" required>
									        <label >Month</label>
									    </div> 
									</div>
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        No. of years working in SG
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="sixth_form_sg_year" type="number"  class="form-control" min="0" max="100" value="<?php echo $rows['sixth_form_sg_year']?>" required>
									        <label >Year</label>
									    </div> 
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="sixth_form_sg_month" type="number"  class="form-control" min="0" max="11" value="<?php echo $rows['sixth_form_sg_month']?>" required>
									        <label >Month</label>
									    </div> 
									</div>
								</div>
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
									<div class="col-sm sixth_bonusCLASS" style="display: none;">
										<div class="md-form">
									        <input type="text" id="sixth_form_estimated_date" name="sixth_form_estimated_date" class="form-control" maxlength="5" required value="<?php echo $rows['sixth_form_estimated_date']; ?>">
									        <label for="sixth_form_estimated_date">Estimated Month (DD-MM)</label>
									    </div> 
									    
									</div>
									<div class="col-sm sixth_bonusCLASS" style="display: none;">	
										<div class="md-form">
									        <input name="sixth_form_amount_getting" id="sixth_form_amount_getting" min="1" type="number" class="form-control" required value="<?php echo $rows['sixth_form_amount_getting']?>">
									        <label>Amount Getting $</label>
									    </div> 
									    
									</div>
									
								</div>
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
								<div style="height: 14px">&nbsp;</div>
								<div class="row">
									<div class="col-sm form-inline" >
										<!-- Default checkbox -->
											<div class="form-check mr-3">
												<label>Any other source of income to support your repayment: </label>
											</div>
										    <div class="form-check mr-3">
										        <input name="sixth_form_repayment_yes" class="with-gap" type="radio" <?php if($rows['sixth_form_repayment_yes']=='1') {echo "checked='checked'";} ?> id="radiorep" value="1" required>
										        <label for="radiorep" >Yes</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="sixth_form_repayment_yes" class="with-gap" type="radio" <?php if($rows['sixth_form_repayment_yes']=='0') {echo "checked='checked'";} ?> id="radiorep2" value="0">
										        <label for="radiorep2" >No</label>
										    </div>
										    
									</div>
								</div>
								<div style="height: 14px;"></div>
								<div class="sixth_income_sourceClass" style="border: 1px solid #CCC;padding: 5px; display: none;">
									<div class="row">
										<div class="col-sm form-inline" >
											<!-- Default checkbox -->
												<div class="form-check mr-3">
											        <input name="sixth_form_parttime_job" class="with-gap" type="radio" <?php if($rows['sixth_form_parttime_job']=='1') {echo "checked='checked'";} ?> id="radioptype" value="1" required>
											        <label for="radioptype" >Part Time Job</label>
											    </div>

											    <!-- Filled-in checkbox -->
											    <div class="form-check mr-3">
											        <input name="sixth_form_parttime_job" class="with-gap" type="radio" <?php if($rows['sixth_form_parttime_job']=='2') {echo "checked='checked'";} ?> id="radioinvest" value="2">
											        <label for="radioinvest" >Investment Return</label>
											    </div>
											    <div class="form-check mr-3">
											        <input name="sixth_form_parttime_job" class="with-gap" type="radio" <?php if($rows['sixth_form_parttime_job']=='3') {echo "checked='checked'";} ?> id="radiowith" value="3">
											        <label for="radiowith" >CPF Withdrawer</label>
											    </div>
											    <div class="form-check mr-3">
											        <input name="sixth_form_parttime_job" class="with-gap" type="radio" <?php if($rows['sixth_form_parttime_job']=='4') {echo "checked='checked'";} ?> id="radiopropren" value="4" required>
											        <label for="radiopropren" >Property Rental/Sales</label>
											    </div>
											    <div class="form-check mr-3">
											        <input name="sixth_form_parttime_job" class="with-gap" type="radio" <?php if($rows['sixth_form_parttime_job']=='5') {echo "checked='checked'";} ?> id="rother" value="5">
											        <label for="rother" >Other</label>
											    </div>
											    
										</div>
										
									</div>
									<div class="row sixth_form_property_saleClass" style="display: none;">
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="sixth_form_other2" type="text"  class="form-control" value="<?php echo $rows['sixth_form_other2']?>">
										        <label >Other</label>
										    </div> 
										</div>
									</div>
									<div class="row">
										<div class="col-sm" >
											<div class="md-form" >
												
											<select name="sixth_form_monthly" id="sixth_form_monthly" class="custom-select">
												<option value="">Select</option>
												<option value="1" <?php if($rows['sixth_form_monthly']=='1') {echo "selected='selected'";} ?>>Monthly Amount</option>
												<option value="2" <?php if($rows['sixth_form_monthly']=='2') {echo "selected='selected'";} ?>>One Time Amount</option>
											</select>
										</div>
											<!-- Default checkbox -->
											    
										</div>
										<div class="col-sm sixth_form_whichdayofthemonthCLASS" style="display: none;">
											<div class="md-form" >
												<input type="number" min="1" max="31" maxlength="2" name="sixth_form_whichdayofthemonth" id="sixth_form_whichdayofthemonth" class="form-control" value="<?php echo $rows['sixth_form_whichdayofthemonth']?>">
												<label for="sixth_form_whichdayofthemonth">Salary on which day</label>
										    </div> 
										    
										    
										</div>
										<div class="col-sm sixth_form_receive_paymentCLASS" style="display: none;">
											<div class="md-form">
										    	<input type="text" maxlength="5" name="sixth_form_receive_payment" id="sixth_form_receive_payment" class="form-control" value="<?php echo $rows['sixth_form_receive_payment']?>">
												<label for="sixth_form_receive_payment">Date of receiving payment(DD-MM)</label>
										    </div>
										    
										</div>
										<div class="col-sm sixth_form_amount_recevingCLASS">
											 
										    <div class="md-form" >
										        
										        <input name="sixth_form_amount_receving" min="1" type="number"  class="form-control" required value="<?php echo $rows['sixth_form_amount_receving']?>">
										        <label >Amount Receiving $</label>
										    </div> 
										</div>
									</div>
							    </div>
							    <div style="height: 14px;"></div>
								<div class="border" style="padding: 5px;">
									<div class="row">
										<div class="col-sm">
											<div class="col-sm form-inline" >
												<div class="form-check mr-3">
													<label>Your Work Place: </label>
												</div>
											    <div class="form-check mr-3">
											        <input name="sixth_form_main_office" class="with-gap" type="radio" <?php if($rows['sixth_form_main_office']=='1') {echo "checked='checked'";} ?> id="radiomainoffice" value="1" required>
											        <label for="radiomainoffice" >Main Office</label>
											    </div>

											    <div class="form-check mr-3">
											        <input name="sixth_form_main_office" class="with-gap" type="radio" <?php if($rows['sixth_form_main_office']=='2') {echo "checked='checked'";} ?> id="radiob" value="2">
											        <label for="radiob" >Branch/Retails</label>
											    </div>
											    <div class="form-check mr-3">
											        <input name="sixth_form_main_office" class="with-gap" type="radio" <?php if($rows['sixth_form_main_office']=='3') {echo "checked='checked'";} ?> id="radiosite" value="3">
											        <label for="radiosite" >Work Site</label>
											    </div>

											    <div class="form-check mr-3">
											        <input name="sixth_form_main_office" class="with-gap" type="radio" <?php if($rows['sixth_form_main_office']=='4') {echo "checked='checked'";} ?> id="rothers" value="4">
											        <label for="rothers" >Others</label>
											    </div>

											    
										</div>
										</div>
									</div>
									<div class="row">
										<div class="col-sm">
											<div class="col-sm form-inline" >
												<div class="form-check mr-3">
													<label>Co. Building Type: </label>
												</div>
											    <div class="form-check mr-3">
											        <input name="sixth_form_company_owned" class="with-gap" type="radio" <?php if($rows['sixth_form_company_owned']=='1') {echo "checked='checked'";} ?> id="rcomp" value="1" required>
											        <label for="rcomp" >Company Owned</label>
											    </div>

											    <div class="form-check mr-3">
											        <input name="sixth_form_company_owned" class="with-gap" type="radio" <?php if($rows['sixth_form_company_owned']=='2') {echo "checked='checked'";} ?> id="radiohdb" value="2">
											        <label for="radiohdb" >HDB Shop/Shop House</label>
											    </div>
											    <div class="form-check mr-3">
											        <input name="sixth_form_company_owned" class="with-gap" type="radio" <?php if($rows['sixth_form_company_owned']=='3') {echo "checked='checked'";} ?> id="radiosh" value="3">
											        <label for="radiosh" >Shopping CTR</label>
											    </div>

											    <div class="form-check mr-3">
											        <input name="sixth_form_company_owned" class="with-gap" type="radio" <?php if($rows['sixth_form_company_owned']=='4') {echo "checked='checked'";} ?> id="radiopp" value="4">
											        <label for="radiopp" >Other</label>
											    </div>

											    
										</div>
										</div>
									</div>
									<div class="row">
										<div class="col-sm-4">
											<div class="md-form" >
										        
										        <label >Retails/Site Address</label>
										    </div>
										</div>
										<div class="col-sm-8">
											<div class="md-form" >
										        
										        <input name="sixth_form_retails" type="text"  class="form-control" required value="<?php echo $rows['sixth_form_retails']?>">
										        <label ></label>
										    </div> 
										</div>
									</div>
									<div class="row">
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="sixth_form_unit" id="sixth_form_unit" type="text"  class="form-control" maxlength="9" value="<?php echo $rows['sixth_form_unit']?>">
										        <label >Floor - Unit No</label>
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="sixth_form_postcode" type="number"  class="form-control no-spin" maxlength="6" value="<?php echo $rows['sixth_form_postcode']?>">
										        <label >Postcode</label>
										    </div> 
										</div>
									</div>
								</div>
								<div class="row">
									
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="sixth_form_director" id="sixth_form_director" type="text"  class="form-control" required value="<?php echo $rows['sixth_form_director']?>">
									        <label for="sixth_form_director">Director Superior Name</label>
									    </div> 
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="sixth_form_director_pos" type="text"  class="form-control" required value="<?php echo $rows['sixth_form_director_pos']?>">
									        <label >Position</label>
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="sixth_form_hp" id="sixth_form_hp" type="number"  class="form-control no-spin" minlength="8" maxlength="8" required value="<?php echo $rows['sixth_form_hp']?>">
									        <label >HP/Tel</label>
									    </div>
									</div>
								</div>
								
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
											<p style="text-transform: uppercase;" >Lets us know your loan details</p>										        
									        
									    </div>
									</div>
									
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        
									        <label >How much do you need?</label>
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="sixth_form_amount_needed" min="1" type="number"  class="form-control" required value="<?php echo $rows['sixth_form_amount_needed']?>">
									        <label >$</label>
									    </div> 
									</div>
								</div>

								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        <label>Purpose of the loan</label>
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="sixth_form_purpose" type="text"  class="form-control" required value="<?php echo $rows['sixth_form_purpose']?>">
									        <label ></label>
									    </div> 
									</div>
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="sixth_form_creditcard" type="text"  class="form-control" disabled="disabled" style="border: none; ">
									        <label >Do you processed any Credit Card/Personal Loans?</label>
									    </div>
									</div>
									<div class="col-sm form-inline" >
										    <div class="form-check mr-3">
										        <input name="sixth_form_creditcard" class="with-gap" type="radio" <?php if($rows['sixth_form_creditcard']=='1') {echo "checked='checked'";} ?> id="radio42" value="1" required style="cursor: pointer;" onclick="">
										        <label for="radio42" >Yes</label>
										    </div>
										    <div class="form-check mr-3">
										        <input name="sixth_form_creditcard" class="with-gap" type="radio" <?php if($rows['sixth_form_creditcard']=='0') {echo "checked='checked'";} ?> id="radio43" value="0" style="cursor: pointer;" onclick="">
										        <label for="radio43" >No</label>
										    </div>
									</div>
								</div>
								<div id="sixth_form_cc" style="display: none; border: 1px solid #ccc; padding: 5px;">
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        <label >If Yes, Total Banks outstanding amount</label>
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="sixth_form_total_outstanding" min="1" type="number"  class="form-control" value="<?php echo $rows['sixth_form_total_outstanding']?>">
									        <label >$</label>
									    </div> 
									</div>
								</div>

								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        <label >Current Monthly Repayment Amount</label>
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form">
									        
									        <input name="sixth_form_current_rep_amount" min="1" type="number"  class="form-control" required value="<?php echo $rows['sixth_form_current_rep_amount']?>">
									        <label >$</label>
									    </div> 
									</div>
								</div>
							</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
											
									        <input name="sixth_form_moneylen_amt" type="text"  class="form-control" disabled="" style="border: none;">
									        <label >Outstanding loan from moneylender</label>
									    </div>
									</div>
										<div class="col-sm form-inline" >
										    <div class="form-check mr-3">
										        <input name="sixth_form_ml" class="with-gap" type="radio" <?php if($rows['sixth_form_ml']=='1') {echo "checked='checked'";} ?> id="radio44" value="1" required style="cursor: pointer;" onclick="">
										        <label for="radio44" >Yes</label>
										    </div>
										    <div class="form-check mr-3">
										        <input name="sixth_form_ml" class="with-gap" type="radio" <?php if($rows['sixth_form_ml']=='0') {echo "checked='checked'";} ?> id="radio45" value="0" style="cursor: pointer;" onclick="">
										        <label for="radio45" >No</label>
										    </div>
									</div>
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
											
	//sixth_form_loan_date extract
								?>
								
								<div id='sixthcustomFields'></div>
								<div class="row">
									<div class="col-sm text-left">
										<button class="btn btn-default addrow" type="button">Add Roll</button>  
									</div>
								</div>
							</div>	
								
								<div class="row">
									<div class="col-sm-1"></div>
									<div class="col-sm-10">
										<div class="md-form text-center" >
									    <button class="btn btn-default back" data-back="fifth-form" type="button">Back</button>  
									    <button class="btn btn-default sixth-form-btn" type="submit"  value="Next">Next</button>   
									    <button class="btn btn-default fifth-form-btn cancel-emp" type="button">Cancel</button>    
									    </div>
									</div>
									<div class="col-sm-1">
										<div class="md-form text-right" >
									        2/3
									    </div> 
									</div>
								</div>


							    <!--form button goes here-->
							    <input type="hidden" name="lid" value="">
							</form>
						
							<!-- Material form login -->
        	</div>
        </div>
    </section> 

    <section>
    	<div class="container-fluid seventh-form" style="display: none; max-width: 1024px;">
    	<div class="align-items-center" style="height: 100%;">
    		<form class="card card-body" id="seventh-form" method="post" action="<?php echo site_url()."/oapps/edit";?>" accept-charset="UTF-8"  novalidate>
                    <div class="" style="padding-top: 2%;">
							<div class="card">
							    <div class="card-body">
							    	<div class="row">
							    		<div class="col-sm ">
							    			<p class="h3 mb4 text-center" style="text-transform: uppercase;" >Declaration</p>
							    			<br>
							    		</div>
							    	</div>
							        <div class="row">
							        	<div class="col-sm">
							        		I agree and represent to 1st Capital Pte Ltd (hereby call The Company) that:<br><br>					
											1. The particulars & information furnished by me herein and in all documents are true					
											and accurate. I hereby unconditionally authorized The Company to disclose all such 					
											information's relating to me to any third parties credit reference companies to conduct					
											various due  diligence checks. I undertake that in the event any information becomes					
											inaccurate or changed in anyway before or after this application is approved or whilst					
											the facility is outstanding. I shall promptly notify The Company of any such Changes:					
											<br><br>
											2. To also provide proof of identity, Proof of income, Proof of resident or others relevant					
											documents and information, if necessary or requested					
											<br><br>
											3. I  hereby consent and authorize The Company to communicate with me  with respect					
											to this loan application by  email, contact number, address in this application and					
											The Company will only used for the purpose of granting the loan applied. Any					
											information that I provide to The Company with will be kept strictly confidential.					
											<br><br>
											4. I agree that approval of this application is at The Company's sole discretion, and					
											The Company is entitled to reject the application without assigning or notice to me.					
											<br><br>
											5.  All terms' and conditions are subjected to Ministry of Law and The Company review					
											The Company  reserve  the right to amend, add and delete the terms and conditions					
											without prior notice and reserved the right to report to the relevant Fraud Prevention 					
											Authority and or Law Enforcement Authorities if false or inaccurate information is 					
											identified. For more Details on our term and conditions, please enquire with our staff directly.
											<br><br><br><br>
							        	</div>
							        </div>

							        <div class="row">
							        	<div class="col-sm">
							        		Applicant's Signature
							        	</div>
							        	<div class="col-sm">
							        		<div class="md-form" >

											       <input name="seventh_form_date" id="seventh_form_date" type="text"  class="form-control" required value="<?php echo date("d-m-Y", strtotime($rows['seventh_form_date'])); ?>">
											       <label>Date</label>
											    </div>
							        	</div>
							        </div>
							        <div class="row">
							        	<div class="col-sm-3"><hr></div>
							        	<div class="col-sm-9"></div>
							        </div>
							        <div class="row">
							        	<div class="col-sm" style="padding-top: 15px;">
							        		&nbsp;
							        	</div>
							        </div>
							        <div class="row">
							        	<div class="col-sm-1"></div>
									<div class="col-sm">
										<div class="md-form text-center" >
										<button class="btn btn-default back" data-back="sixth-form" type="button">Back</button>
									    <button class="btn btn-default seventh-form-btn" type="submit">Submit</button>  
									    <button class="btn btn-default fifth-form-btn cancel-emp" type="button">Cancel</button>
									    </div>
									</div>
									<div class="col-sm-1">
										<div class="md-form text-right" >
									        3/3
									    </div> 
									</div>
								</div>
							    </div>
							</div>
                    </div>
                <input type="hidden" name="lid" value="">    
            </form>       
                    	
                    
        </div>
		</div>
	</section>

	<!--NEW CUSTOMER FORM - HELPER : STARTS HERE-->
	<section>
		<div class="container-fluid twelth-form" style="max-width: 1024px; display: none;">
			<div class="align-items-center" style="margin-top: 2%; ">
                    	
							<form class="card card-body" id="twelth-form" method="post" action="<?php echo site_url()."/oapps/edit";?>" accept-charset="UTF-8"  novalidate>
								<div class="row ">
									<div class="col-sm-12">
										<p class="h3 text-center mb-4">NEW CUSTOMER FORM - HELPER</p>
									</div>
								</div>
								<div class="row ">
									<div class="col-sm">
										
										<div class="md-form" >
									        
									        <input name="twelth_form_name"  id="f" type="text"  class="form-control validate" required value="<?php echo $rows['twelth_form_name']?>">

									        <label for="f">Name/Pangalan</label>
									    </div>
									    
									</div>
									<div class="col-sm" >
										<div class="md-form" >
									        
									        <input name="twelth_form_handphone" type="number"  class="form-control no-spin" minlength="8" maxlength="8" required value="<?php echo $rows['twelth_form_handphone']?>">
									        <label >Handphone/Telephono</label>
									    </div>
										    
									</div>
								</div>
							    
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="twelth_form_finno" type="text"  class="form-control" required value="<?php echo $rows['twelth_form_finno']?>">
									        <label >Fin No.</label>
									    </div>
									</div>
									
								</div>

								<div style="height: 14px; width: 100%;"></div>
								
								<div class="row">
									<div class="col-sm">
										<span style="color: blue;">
											With income proof such as Pay slip, Bank statement or Employment contract, you can borrow up to one month of the salary or higher amount. 
											If you dont not have proof of income, maximum loan up to $500 only.<br><br>

											To proceed, you agreed to let us keep a copy of all information you provided even at anytime you cancel this application or decided not to take up the loan. for more information pls <span aria-hidden="true" data-toggle="modal" data-target="#form4agree" style="cursor: pointer;color: #blue;text-decoration: underline;">click here</span>
											<br><br>
											<hr>
											<br><br>
											Kung mayroon kang katibayan na kita katulad ng payslip, pahayag ng bangko o kontrata ng trabaho, pinakamataas na mauutang hanggang sa isang buwan na sahod, kapag wala kang katibayan na kita, pinakamataas na mauutang ay $500 lamang.
											<br><br>
											Upang magpatuloy, sumang-ayon kang ipaalam sa amin ang kopya ng lahat ng impormasyong iyong ibinigay kahit na kailan mo kanselahin ang aplikasyon na ito o nagpasya na huwag ituloy. Para sa karagdagang impormasyon mangyaring pindutin <span aria-hidden="true" data-toggle="modal" data-target="#form4agree2" style="cursor: pointer;color: #blue;text-decoration: underline;">ito.</span>

										</span>
									</div>
								</div>								
							    <!--form button goes here-->
							    <div style="height: 14px; width: 100%;"></div>
								
							    <div class="row">
									<div class="col-sm text-center">
										
										<button class="btn btn-default" id="btnProceed" type="submit">Proceed</button>
										<!--<button class="btn btn-default cancel"  type="button">Cancel</button>-->
									</div>
								</div>
								<input type="hidden" name="lid" value="">  
								<input type="hidden" name="formtype" value="2"> 
							</form>
						
							<!-- Material form login -->
        	</div>
        </div>
    </section>
	<!--EIGHTTH FORM STARTS HERE DOMESTIC HELPER 1/3-->
	<section>
		<div class="container-fluid eightth-form" style="max-width: 1024px; display: none;">
			<div class="align-items-center" style="margin-top: 2%; ">
                    	
							<form class="card card-body" id="eightth-form" method="post" action="<?php echo site_url()."/oapps/edit";?>" accept-charset="UTF-8"  novalidate>
								<div class="row ">
									<div class="col-sm-12">
										<p class="h3 text-center mb-4" style="text-transform: uppercase;">New Customer Form - Domestic Helper
											
										</p>
									</div>
								</div>
								<div class="row ">
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="eightth_form_name" type="text"  id="namep" class="form-control" required value="<?php echo $rows['twelth_form_name']?>" disabled>
									        <label for="namep">NAME/ PANGALAN as in Work Permit</label>
									    </div>
									    
									</div>
									<div class="col-sm form-inline" >
										<!-- Default checkbox -->
										    <div class="form-check mr-3">
										        <input name="eightth_form_female" class="with-gap" type="radio" <?php if($rows['eightth_form_female']=='1') {echo "checked='checked'";} ?> id="radio46" value="1">
										        <label for="radio46" >Female/Babae</label>
										    </div>

										    
										    
									</div>
								</div>
							    <div class="row ">
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="eightth_form_finno" id="eightth_form_finno" type="text"  class="form-control" required value="<?php echo $rows['twelth_form_finno']?>" disabled>
									        <label >FIN NO.</label>
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <!--<input name="eightth_form_race" type="text"  class="form-control" required>-->
									        <label >Nationality/Lahi</label><br><br>
									        <?php echo $eightthformrace;  ?>
									        
									    </div>
									    
									</div>
								</div>
								<div id="work_permit_helper" >
									<div class="row">
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="eightth_form_work_permit" id="eightth_form_work_permit" type="text"  class="form-control" value="<?php echo $rows['eightth_form_work_permit']?>" maxlength="9">
										        <label for="eightth_form_work_permit">Work Permit Number</label>
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="eightth_form_doa" id="eightth_form_doa" type="text" class="form-control" value="<?php echo date("d-m-Y", strtotime($rows['eightth_form_doa'])); ?>" disabled>
										        <label for="eightth_form_doa">Date of Application</label>
										    </div>
										</div>
										
									</div>
									<div class="row">
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="eightth_form_work_passsr" id="eightth_form_work_passsr" type="text"  class="form-control" value="<?php echo $rows['eightth_form_work_passsr']?>" maxlength="9">
										        <label for="eightth_form_work_passsr">Work Pass Serial No.</label>
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="eightth_form_passexp_date" id="eightth_form_passexp_date" type="text" class="form-control" value="<?php echo date("d-m-Y", strtotime($rows['eightth_form_passexp_date'])); ?>">
										        <label for="eightth_form_passexp_date">Passport Expire Date</label>
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="eightth_form_workpassexp_date" id="eightth_form_workpassexp_date" type="text" class="form-control" value="<?php echo date("d-m-Y", strtotime($rows['eightth_form_workpassexp_date'])); ?>">
										        <label for="eightth_form_workpassexp_date">Work Pass Expiry Date</label>
										    </div>
										</div>
										
									</div>
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="eightth_form_dob" id="eightth_form_dob" type="text"  class="form-control" id="doba" maxlength="10" required value="<?php echo date("d-m-Y", strtotime($rows['eightth_form_dob'])); ?>">
									        <label for="doba">Date Of Birth/Araw ng kapanganakan (DD-MM-YYYY)</label>
									    </div> 
									</div>
								</div>

								<div class="row">
									<div class="col-sm form-inline">
										<!-- Default checkbox -->
											<div class="form-check mr-3">
										        
										        <label >Marital status</label>
										    </div>
										    <div class="form-check mr-3">
										        <input name="eightth_form_mstatus" class="with-gap" type="radio" <?php if($rows['eightth_form_mstatus']=='1') {echo "checked='checked'";} ?> id="radio47" required value="1">
										        <label for="radio47" >Single</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="eightth_form_mstatus" class="with-gap" type="radio" <?php if($rows['eightth_form_mstatus']=='2') {echo "checked='checked'";} ?> id="radio48" value="2">
										        <label for="radio48" >Married</label>
										    </div>

										    <!-- Default checkbox -->
										    

										    <div class="form-check mr-3">
										        <input name="eightth_form_mstatus" class="with-gap" type="radio" <?php if($rows['eightth_form_mstatus']=='3') {echo "checked='checked'";} ?> id="radio49" value="3" >
										        <label for="radio49" >Divorced</label>
										    </div>

										    <div class="form-check mr-3">
										        <input name="eightth_form_mstatus" class="with-gap" type="radio" <?php if($rows['eightth_form_mstatus']=='4') {echo "checked='checked'";} ?> id="radio50" value="4" >
										        <label for="radio50" >Widowed</label>
										    </div>
										    
									</div>
									
								</div>
								<div style="height: 14px;">&nbsp;</div>
								<div class="row">
									<div class="col-sm form-inline" >
										<!-- Default checkbox -->
											<div class="form-check mr-3">
										        
										        <label>Which day off Day</label>
										    </div>
										    <div class="form-check mr-3">
										        <input name="eightth_form_offday" class="with-gap" type="radio" <?php if($rows['eightth_form_offday']=='1') {echo "checked='checked'";} ?> id="radi01sun" required value="1">
										        <label for="radi01sun" >1 Sunday/Month</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="eightth_form_offday" class="with-gap" type="radio" <?php if($rows['eightth_form_offday']=='2') {echo "checked='checked'";} ?> id="rades" value="2">
										        <label for="rades" >Every Sunday</label>
										    </div>

										    <!-- Default checkbox -->
										    

										    <div class="form-check mr-3">
										        <input name="eightth_form_offday" class="with-gap" type="radio" <?php if($rows['eightth_form_offday']=='3') {echo "checked='checked'";} ?> id="radoff" value="3"  >
										        <label for="radoff" >Any Day</label>
										    </div>

										    
										    
									</div>
									
									
								</div>
								<div class="row">
									
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="eightth_form_handphone" id="eightth_form_handphone" type="number"  class="form-control no-spin" minlength="8" maxlength="8" required value="<?php echo $rows['twelth_form_handphone']?>" disabled>
									        <label for="eightth_form_handphone">Hand Phone/Telepono 1</label>
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="eightth_form_handphone2" id="eightth_form_handphone2" type="number"  class="form-control no-spin" minlength="8" maxlength="8" value="<?php echo $rows['eightth_form_handphone2']?>">
									        <label for="eightth_form_handphone2">Hand Phone/Telepono 2</label>
									    </div>
									</div>
								</div>
								<div style="height: 30px">&nbsp;</div>
								<div class="row">
									<div class="col-sm">
										<label for="eightth_form_know_us" >How you get to know us</label>
									</div>
									<div class="col-sm">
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
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
											Are you a Bankruptcy, Litigation Issued/ political-exposed person/ Beneficial Customer- Individual/company benefit from this loan? Paghiram ng pera para sa pampulitikang dahilan?
											<br> <br>
											Ikaw ba ay isang taong Nalugi, May Litigasyong Naipakita / taong nasa pulitika / Pakikinabangan ng Customer- Ang benepisyo ng indibidwal / kumpanya mula sa utang na ito?
									        
									    </div>
									</div>
									
								</div>
								<div class="row">
									<div class="col-sm form-inline" >
										    <div class="form-check mr-3">
										        <input name="eightth_form_bankrupt" class="with-gap" type="radio" <?php if($rows['eightth_form_bankrupt']=='1') {echo "checked='checked'";} ?> id="radio54" value="1" required>
										        <label for="radio54" >Yes</label>
										    </div>
										    <div class="form-check mr-3">
										        <input name="eightth_form_bankrupt" class="with-gap" type="radio" <?php if($rows['eightth_form_bankrupt']=='0') {echo "checked='checked'";} ?> id="radio55" value="0">
										        <label for="radio55" >No</label>
										    </div>

									</div>
									<div class="col-sm eightth_form_bankruptClass" style="display: none;">
										<div class="md-form" >
									        
									        <input name="eightth_form_specify" id="eightth_form_specify" type="text"  class="form-control" required value="<?php echo $rows['eightth_form_specify']?>">
									        <label for="eightth_form_specify">If yes, please specify</label>
									    </div> 
									</div>
								</div>
								
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
											Home town address/ 
									        Address ng Pilipinas/Alamat Rumah Indonesia 
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="eightth_form_ph_address" type="text"  class="form-control" value="<?php echo $rows['eightth_form_ph_address']?>">
									        <label ></label>
									    </div>
									</div>
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        Postal Code / Kode Pos
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="eightth_form_postalcode" type="number"  class="form-control no-spin" maxlength="6"   value="<?php echo $rows['eightth_form_postalcode']?>">
									        <label ></label>
									    </div>
									</div>
								</div>
								<div style="height: 14px;">&nbsp;</div>
								<div class="row">
									<div class="col-sm form-inline" >
											<div class="form-check mr-3">
										        <input  name="eightth_form_address_emp" class="with-gap" type="radio" <?php if($rows['eightth_form_address_emp']=='1') {echo "checked='checked'";} ?> id="radstay" required value="1">
										        <label for="radstay" >Stay with employer/Bahay ng employer</label>
										    </div>
										    

									</div>
									<div class="col-sm form-inline" >
											<div class="form-check mr-3">
										        <input name="eightth_form_address_emp" class="with-gap" type="radio" <?php if($rows['eightth_form_address_emp']=='2') {echo "checked='checked'";} ?> id="radrent" value="2">
										        <label for="radrent" >Renting / Upa ng bahay</label>
										    </div>
										    

									</div>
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
										        
										        <input name="eightth_form_emp_add" type="text"  class="form-control" required value="<?php echo $rows['eightth_form_emp_add']?>">
										        <label >Employer Address</label>
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="eightth_form_unitno" id="eightth_form_unitno" type="text"  class="form-control" value="<?php echo $rows['eightth_form_unitno']?>" maxlength="9">
										        <label for="eightth_form_unitno">Floor - Unit No</label>
										    </div> 
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="eightth_form_postcode" type="number"  class="form-control no-spin" maxlength="6"   required value="<?php echo $rows['eightth_form_postcode']?>">
										        <label >Postcode</label>
										    </div> 
										</div>
									</div>
									<div class="row">
										<div class="col-sm">
											&nbsp;
										</div>
									</div>
									<div class="row">
										<div class="col-sm form-inline" >
											
											    <div class="form-check mr-3">
											        
											        <label  >Residential Type: </label>
											    </div>

											    <!-- Filled-in checkbox -->
											    <div class="form-check mr-3">
											        <input name="eightth_form_rtypeaddress" class="with-gap" type="radio" <?php if($rows['eightth_form_rtypeaddress']=='1') {echo "checked='checked'";} ?> id="radlan" value="1" required>
											        <label for="radlan" >Landed</label>
											    </div>
											    <div class="form-check mr-3">
											        <input name="eightth_form_rtypeaddress" class="with-gap" type="radio" <?php if($rows['eightth_form_rtypeaddress']=='2') {echo "checked='checked'";} ?> id="radapt" value="2">
											        <label for="radapt" >Condo/Private Apt</label>
											    </div>
											    <div class="form-check mr-3">
											        <input name="eightth_form_rtypeaddress" class="with-gap" type="radio" <?php if($rows['eightth_form_rtypeaddress']=='3') {echo "checked='checked'";} ?> id="raddb" value="3">
											        <label for="raddb" >HDB Flat</label>
											    </div>
											    
											    
											</div>
									</div>
								</div>
								<div class="eightth_form_rentClass" style="display:none; padding: 5px; border: 1px solid #CCC;">
									<div class="row">
										<div class="col-sm">
											<div class="md-form">
										        
										        <input name="eightth_form_resi_add" type="text"  class="form-control" required value="<?php echo $rows['eightth_form_resi_add']?>">
										        <label >Rental Address</label>
										    </div>
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="eightth_form_unitno2" id="eightth_form_unitno2" type="text"  class="form-control" value="<?php echo $rows['eightth_form_unitno2']?>" >
										        <label for="eightth_form_unitno2">Floor - Unit No</label>
										    </div> 
										</div>
										<div class="col-sm">
											<div class="md-form" >
										        
										        <input name="eightth_form_postcode2" type="number"  class="form-control no-spin" maxlength="6"   required value="<?php echo $rows['eightth_form_postcode2']?>">
										        <label >Postcode</label>
										    </div> 
										</div>
									</div>
									<div class="row">
										<div class="col-sm">
											&nbsp;
										</div>
									</div>
									<div class="row">
										<div class="col-sm form-inline" >
											
											    <div class="form-check mr-3">
											        
											        <label for="radio_83" >Residential Type: </label>
											    </div>

											    <!-- Filled-in checkbox -->
											    <div class="form-check mr-3">
											        <input name="eightth_form_rtypeaddress2" class="with-gap" type="radio" <?php if($rows['eightth_form_rtypeaddress2']=='1') {echo "checked='checked'";} ?> id="radio_83" value="1" required>
											        <label for="radio_83" >Landed</label>
											    </div>
											    <div class="form-check mr-3">
											        <input name="eightth_form_rtypeaddress2" class="with-gap" type="radio" <?php if($rows['eightth_form_rtypeaddress2']=='2') {echo "checked='checked'";} ?> id="radio_84" value="2">
											        <label for="radio_84" >Condo/Private Apt</label>
											    </div>
											    <div class="form-check mr-3">
											        <input name="eightth_form_rtypeaddress2" class="with-gap" type="radio" <?php if($rows['eightth_form_rtypeaddress2']=='3') {echo "checked='checked'";} ?> id="radio_85" value="3">
											        <label for="radio_85" >HDB Flat</label>
											    </div>
											    
											    
											</div>
									</div>
								</div>
								<button style="background-color: #26c6da !important; border: 1px solid #26c6da" class="right-side-toggle waves-effect waves-light btn-success btn btn-circle btn-sm pull-right  helpicon" aria-hidden="true" data-toggle="modal" data-target="#centralModalLGInfoDemo"><i class="ti-settings text-white helpicon" ></i></button>
								<!---->								
								<div class="row">
									<div class="col-sm-1"></div>
									<div class="col-sm-10">
										<div class="md-form text-center" >
										<button class="btn btn-default back" type="button" data-back="twelth-form">Back</button>
									    <button class="btn btn-default eightth-form-btn" type="submit">Next</button>  
									    <button class="btn btn-default fifth-form-btn cancel-help" type="button">Cancel</button>
									    </div>
									</div>
									<div class="col-sm-1">
										<div class="md-form text-right" >
									        1/3
									    </div> 
									</div>
								</div>





							    <!--form button goes here-->
							    <input type="hidden" name="lid" value="">  
							</form>
						
							<!-- Material form login -->
        	</div>
        </div>
	</section>
	<!--NINETH FORM STARTS HERE DOMESTIC HELPER 2/3-->
	<section>
		<div class="container-fluid nineth-form" style="max-width: 1024px; display: none;">
			<div class="align-items-center" style="margin-top: 2%; ">
                    	
							<form class="card card-body" id="nineth-form" method="post" action="<?php echo site_url()."/oapps/edit";?>" accept-charset="UTF-8"  novalidate>
								<div class="row ">
									<div class="col-sm-12">
										<p class="h3 text-center mb-4" style="text-transform: uppercase;" >New Customer Form - Domestic Helper
											
										</p>
									</div>
								</div>
								<div class="row">
									<div class="col-sm">
										<p style="text-transform: uppercase;" >Your Job / Detalye ng trabaho</p>
									</div>
								</div>
								<div class="row ">
									<div class="col-sm">
										<div class="md-form" >
									        <input name="nineth_form_emp_name" id="nineth_form_emp_name" type="text"  class="form-control" required value="<?php echo $rows['nineth_form_emp_name']?>">
									        <label for="nineth_form_emp_name">Employer Name / Pangalan ng Amo</label>
									    </div>
									    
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
									
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
											<label >Nationality</label><br><br>
									        <?php echo $eightthformnationality;  ?>

									    </div>
									</div>
								</div>
							    <div class="row ">
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="nineth_form_emp_home" min="1" type="number"  class="form-control" value="<?php echo $rows['nineth_form_emp_home']?>">
									        <label >Employer Home No / Amo No</label>
									    </div>
									    
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="nineth_form_emp_hp" type="number"  class="form-control" maxlength="8" value="<?php echo $rows['nineth_form_emp_hp']?>">
									        <label >Employer HP/ Amo HP</label>
									    </div>
									    
									</div>
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        
									        Monthly Income / Buwanang sahod
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="nineth_form_monthly_income" min="1" type="number"  class="form-control" required value="<?php echo $rows['nineth_form_monthly_income']?>">
									        <label >$</label>
									    </div> 
									</div>
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        
									        Annual Income/ Taunang Kita
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="nineth_form_annual_income" min="1" type="number"  class="form-control" value="<?php echo $rows['nineth_form_annual_income']?>">
									        <label >$</label>
									    </div> 
									</div>
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        Payday on which day/Sahod sa anong araw
									    </div>
									</div>
									<div class="col-sm">
										
									    <div class="row">
									    	<div class="col-sm">
									    		<div class="md-form" >
											        <input max="31" name="nineth_form_payday1" type="number"  class="form-control no-spin" value="<?php echo $rows['nineth_form_payday1']?>">
											        <label >1</label>
											    </div> 
									    	</div>
									    	<div class="col-sm">
									    		<div class="md-form" >
											        <input max="31" name="nineth_form_payday2" type="number"  class="form-control no-spin" value="<?php echo $rows['nineth_form_payday2']?>" >
											        <label >2</label>
											    </div>
									    	</div>
									    </div>
									</div>
								</div>
								<div class="row">
									<div class="col-sm-6">
										<div class="md-form" >
									        
									        Length of current job/Haba ng Trabaho
									    </div>
									</div>
									<div class="col-sm-3">
										<div class="md-form" >
									        
									        <input name="nineth_form_year" min="0" max="100" type="number"  class="form-control" required value="<?php echo $rows['nineth_form_year']?>">
									        <label >Year</label>
									    </div> 
									</div>
									<div class="col-sm-3">
										<div class="md-form" >
									        
									        <input name="nineth_form_month" min="0" max="11" type="number"  class="form-control" required value="<?php echo $rows['nineth_form_month']?>">
									        <label >Month</label>
									    </div> 
									</div>
								</div>
								<div class="row">
									<div class="col-sm-6">
										<div class="md-form" >
									        
									        Total Years working in SG/Kabuuang Taon na nasa SG
									    </div>
									</div>
									<div class="col-sm-3">
										<div class="md-form" >
									        
									        <input name="nineth_form_year1" min="0" max="100"
  											type="number"  class="form-control" required value="<?php echo $rows['nineth_form_year1']?>">
									        <label>Year</label>
									    </div> 
									</div>
									<div class="col-sm-3">
										<div class="md-form" >
									        
									        <input name="nineth_form_month2" min="0" max="11" type="number"  class="form-control" required value="<?php echo $rows['nineth_form_month2']?>">
									        <label >Month</label>
									    </div> 
									</div>
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        <input name="nineth_form_agency_name" type="text"  class="form-control"  value="<?php echo $rows['nineth_form_agency_name']?>">
									        <label >Employment Agency Name</label>
									    </div> 
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        <input name="nineth_form_person" type="text"  class="form-control"  value="<?php echo $rows['nineth_form_person']?>">
									        <label >Person Incharge</label>
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form">
									        <input name="nineth_form_contact" type="number" class="form-control"  value="<?php echo $rows['nineth_form_contact']?>">
									        <label >Contact</label>
									    </div>
									</div>
								</div>
								<div style="height: 14px">&nbsp;</div>
								<div class="row">
									<div class="col-sm">
										<p style="text-transform: uppercase;" >Next of kin details/malapit na kamaq-anak detalye</p>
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
								<button style="background-color: #26c6da !important; border: 1px solid #26c6da" class="right-side-toggle waves-effect waves-light btn-success btn btn-circle btn-sm pull-right  helpicon" aria-hidden="true" data-toggle="modal" data-target="#centralModalLGInfoDemo"><i class="ti-settings text-white helpicon" ></i></button>
								<!---->								
								<div class="row">
									<div class="col-sm-1"></div>
									<div class="col-sm-10">
										<div class="md-form text-center">
									    <button class="btn btn-default back" data-back="eightth-form" type="button">Back</button>  
									    <button class="btn btn-default nineth-form-btn" type="submit">Next</button>  
									    <button class="btn btn-default fifth-form-btn cancel-help" type="button">Cancel</button>
									    </div>
									</div>
									<div class="col-sm-1">
										<div class="md-form text-right" >
									        2/3
									    </div> 
									</div>
								</div>





							    <!--form button goes here-->
							    <input type="hidden" name="lid" value="">  
							</form>
						
							<!-- Material form login -->
        	</div>
        </div>
	</section>
	<section>
		<div class="container-fluid tenth-form" style="max-width: 1024px; display: none;">
			<div class="align-items-center" style="margin-top: 2%; ">
                    	
							<form class="card card-body" id="tenth-form" method="post" action="<?php echo site_url()."/oapps/edit";?>" accept-charset="UTF-8"  novalidate>
								<div class="row ">
									<div class="col-sm-12">
										<p class="h3 text-center mb-4" style="text-transform: uppercase;" >New Customer Form - Domestic Helper
											
										</p>
									</div>
								</div>
								
								<div class="row">
									<div class="col-sm">
										<div class="md-form">
											<p style="text-transform: uppercase;" >Let us know your loan details</p>
										</div>
									</div>
								</div>
							    <div class="row ">
									<div class="col-sm">
										<div class="md-form" >
									        
									        How much do you need/Magkano ang kailangan
									    </div>
									    
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="tenth_form_you_need_amt" min="1" type="number"  class="form-control" required value="<?php echo $rows['tenth_form_you_need_amt']?>">
									        <label >$</label>
									    </div>
									    
									</div>
								</div>
								<div class="row">
									<div class="col-sm">
										<div class="md-form" >
									        
									        Purpose of the Loan/Dahilan ng utang
									    </div>
									</div>
									<div class="col-sm">
										<div class="md-form" >
									        
									        <input name="tenth_form_loan_purpose" type="text"  class="form-control" required value="<?php echo $rows['tenth_form_loan_purpose']?>">
									        <label ></label>
									    </div> 
									</div>
								</div>

								<div class="row">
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
								</div>
								
								<div style="display: none;" id="tenth_form_dynamicID">
									<div class="row">
										<div class="col-sm">
											<div class="md-form">
												<p style="text-transform: uppercase;" >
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

								

								
								<div class="row">
									<div class="col-sm">
										<div class="md-form text-center">
											<p class="h3 mb4 text-center" style="text-transform: uppercase;" >Declaration</p>
											<br>
										</div>
									</div>
								</div>
								<div class="row">
							        	<div class="col-sm">
							        		I agree and represent to 1st Capital Pte Ltd (hereby call The Company) that:<br><br>					
											1. The particulars & information furnished by me herein and in all documents are true					
											and accurate. I hereby unconditionally authorized The Company to disclose all such 					
											information's relating to me to any third parties credit reference companies to conduct					
											various due  diligence checks. I undertake that in the event any information becomes					
											inaccurate or changed in anyway before or after this application is approved or whilst					
											the facility is outstanding. I shall promptly notify The Company of any such Changes:<br><br>					
											2. To also provide proof of identity, Proof of income, Proof of resident or others					
											relevant documents and information, if necessary or requested<br><br>					
											3. I  hereby consent and authorize The Company to communicate with me  with					
											respect to this loan application by  email, contact number, address in this application					
											and The Company will only used for the purpose of granting the loan applied. Any					
											information that I provide to The Company with will be kept strictly confidential.	<br><br>				
											4. I agree that approval of this application is at The Company's sole discretion, and					
											The Company is entitled to reject the application without assigning or notice to me.<br><br>					
											5.  All terms' and conditions are subjected to Ministry of Law and The Company review					
											The Company  reserve  the right to amend, add and delete the terms and conditions					
											without prior notice and reserved the right to report to the relevant Fraud Prevention 					
											Authority and or Law Enforcement Authorities if false or inaccurate information is 					
											identified. For more Details on our term & conditions, please enquire with our staff directly.	
											<br><br><br><br>
							        	</div>
							    </div>
							    <div class="row">
									<div class="col-sm">
										<div class="md-form text-center">
											<p class="h3 mb4 text-center" style="text-transform: uppercase;" >Deklarasyon</p>
											<br>
										</div>
									</div>
								</div>
							    <div class="row">
							        	<div class="col-sm">
							        		Sumasang-ayon ako at kumakatawan sa 1st Capital Pte Ltd (sa pamamagitan nito na 					
											tawag Ang Kumpanya) upang:<br><br>					
											1. Ang detalye at impormasyon sa dokumentong ibinigay ko ay totoo at wasto. Sa 					
											pamamagitan nito ay walang kondisyon mag-autorisa ang kumpanya na ibunyag ang lahat					
											ng impormasyon na kaugnayan sa akin ng ikatlong partido na kompanya ng					
											sanggunian ng kredito upang magsagawa ng iba’t ibang legal na obligasyon. Isasabalikat ko					
											ang impormasyon na hindi akma o palitan sa paraang bago o pagkatapos maaprubahan ang					
											 aplikasyon o habang nasa natitirang pasilidad at kaagad kong sasabihan Ang Kumpanya ng					
											 anumang pagbabago:<br><br>			
											2. Upang magbigay ng patunay ng pagkakakilanlan, katibayan ng kita, patunay ng 					
											residente o iba pang mga dokumento at impormasyon, kung kailangan o hiniling.<br><br>				
											3. Sumasang-ayon ako at binibigyang kapangyarihan Ang Kumpanya upang ipabatid sa akin					
											sa aplikasyon ng utang na ito sa pamamagitan ng email, numero ng kontak, address at Ang 					
											Kumpanya ay gagamitin lamang para sa layunin ng pagbibigay ng pautang na inilapat at ito					
											ay pananatilihing mahigpit at kumpindensyal.<br><br>					
											4. Sumasang-ayon ako na ang pag-apruba ng aplikasyon ay sariling pagpapasya ng					
											kumpanya at may karapatang tanggihan ang aplikasyon nang hindi nagtatalaga o hindi					
											magbigay alam at akin<br><br>				
											5. Lahat ng alituntunin at kundisyon ay ipapaalam sa Ministeryo ng Batas at pananaw					
											ng Kumpanya. Ang Kumpanya ay may karapatan na baguhin, idagdag at tanggalin ang					
											sa tuntunin at kundisyon nang walang paunang abiso at nakareserba ang karapatang					
											mag-ulat Awtoridad sa Pagpigil sa Pandaraya at o Mga Awtoridad sa Pagpapatupad ng Batas					
											huwad o di-tumpak na impormasyon ay nakilala. Para sa higit pang detalye sa tuntunin at					
											 kung ang kundisyon, mangyaring magtanong nang direkta sa aming kawani
 											<br><br><br><br>
							        	</div>
							    </div>

							        <div class="row">
							        	<div class="col-sm">
							        		Applicant's Signature
							        	</div>
							        	<div class="col-sm">
							        		<div class="md-form" >
											       <input name="tenth_form_date_aaplicant" id="tenth_form_date_aaplicant" type="text"  class="form-control" required value="<?php echo date("d-m-Y", strtotime($rows['tenth_form_date_aaplicant'])); ?>">
											       <label>Date</label>
											    </div>
							        	</div>
							        </div>
							        <div class="row">
							        	<div class="col-sm"><hr></div>
							        	<div class="col-sm"></div>
							        </div>
							        <div class="row">
							        	<div class="col-sm" style="padding-top: 15px;">
							        		&nbsp;
							        	</div>
							        </div>
							        <button style="background-color: #26c6da !important; border: 1px solid #26c6da" class="right-side-toggle waves-effect waves-light btn-success btn btn-circle btn-sm pull-right  helpicon" aria-hidden="true" data-toggle="modal" data-target="#centralModalLGInfoDemo"><i class="ti-settings text-white helpicon" ></i></button>
								<!---->								
								<div class="row">
									<div class="col-sm-1"></div>
									<div class="col-sm-10">
										<div class="md-form text-center" >
									    <button class="btn btn-default back" type="button" data-back="nineth-form">Back</button>  
									    <button class="btn btn-default tenth-form-btn" type="submit">Submit</button>  
									    <button class="btn btn-default fifth-form-btn cancel-help" type="button">Cancel</button>
									    </div>
									</div>
									<div class="col-sm-1">
										<div class="md-form text-right" >
									        3/3
									    </div> 
									</div>
								</div>





							    <!--form button goes here-->
							    <input type="hidden" name="lid" value="">  
							</form>
						
							<!-- Material form login -->
        	</div>
        </div>
	</section>

	<section>
    	<div class="container-fluid eleventh-form" id="eleventh-form" style="padding-top: 10%;max-width: 550px; display: none;">
    	<div class="align-items-center" style="height: 100%;">
                <div class="row">
                    <div class="col">
                        	<!--Card-->
							<div class="card">
							    <!--Card content-->
							    <div class="card-body">
							        <!--Title-->
							        <h3 class="card-title">YOU HAVE COMPLETED YOUR APPLICATION, PLEASE WAIT FOR THE LOAN OFFICER TO CALL YOU.</h3>
							        <p> </p>
							        <br>
							        <h3 style="color: red">YOUR QUEUE NUMBER IS <span class="queueID">2</span></h3>
							        <div class="row">
							        	<div class="col-sm"></div>
							        	<div class="col-sm">
							        		<br>
							        		<button class="btn btn-default" id="gobackhome" type="submit" onclick="location.href='<?php echo site_url()."/oapps/home";?>'">Home</button>
							        	</div>
							        	<div class="col-sm"></div>
							        </div>
							        
							        <!--Text-->
							        
							        
							    </div>

							</div>
							<!--/.Card-->
                        
                    </div>
                </div>
        </div>
		</div>
	</section>

	<section>
    	<div class="container-fluid thirteenth-form" style="max-width: 1024px; display: none;">
    		<div class="align-items-center" style="margin-top: 2%; ">
    		<form class="card card-body" id="thirteenth-form" method="post" action="<?php echo site_url()."/oapps/edit";?>" accept-charset="UTF-8"  novalidate>
    			<div class="row">
    				<div class="col text-center" style="color: red"><h4>YOU MIGHT NOT BE ELIGIBLE FOR A LOAN, PLEASE APPROACH THE LOAN OFFICER FOR ADVICE</h3></div>
    			</div>
    			<div class="row">
    				<div class="col">&nbsp;</div>
    			</div>
    			<!--previous question starts here-->
    				<div class="th_bankrupt_helper" style="height: 14px; width: 100%;"></div>
								
								<div class="row th_bankrupt_helper">
									<div class="col-sm" >
										<div style="padding-top: 10px;">
									        
									        <span style="color: #757575;">
									        	Are you a Bankruptcy, Litigation Issued/ political-exposed person/ Beneficial Customer- Individual/company benefit from this loan? Paghiram ng pera para sa pampulitikang dahilan? 
									        	<br><br>
												Ikaw ba ay isang taong Nalugi, May Litigasyong Naipakita / taong nasa pulitika / Pakikinabangan ng Customer- Ang benepisyo ng indibidwal / kumpanya mula sa utang na ito?
												<br>
									        </span>
									    </div>
									</div>
								</div>
								<div class="row th_bankrupt_helper" style="border: 1px solid #CCC;padding: 50px 0px 50px 0px; margin: 10px;">
									
									<div class="col-sm form-inline" >
										<!-- Default checkbox -->
												
										    <div class="form-check mr-3">
										        <input name="eightth_form_bankrupt_e" class="with-gap" type="radio" <?php if($rows['eightth_form_bankrupt']=='1') {echo "checked='checked'";} ?> id="radio_69p" value="1" disabled />
										        <label for="radio_69p" >Yes</label>
										    </div>

										    <!-- Filled-in checkbox -->
										    <div class="form-check mr-3">
										        <input name="eightth_form_bankrupt_e" class="with-gap" type="radio" <?php if($rows['eightth_form_bankrupt']=='0') {echo "checked='checked'";} ?> id="radio_70p" value="0" disabled/>
										        <label for="radio_70p" >No</label>
										    </div>
									</div>
									<div class="col-sm">
										<div id="eightth_form_specify_e"></div>
										<?php //echo $rows['eightth_form_specify']; ?>
										
									</div>
								</div>
								<div class="th_bankrupt_helper" style="height: 14px; width: 100%;"></div>
								
    			<!--previous question ends here-->
    			<div class="row">
    				<div class="col text-right" style="color: red;">
    					FOR OFFICIAL USED, PLEASE DO NOT CLICK 
    				</div>
    			</div>
    			<div class="row">
    				<div class="col text-right">
    					<button type="button" class="btn btn-primary override">Override</button>
    					<button type="button" class="btn btn-danger back" data-back="twelth-form">Cancel</button>
    				</div>
    			</div>
    			<input type="hidden" name="lid" value="">  
    		</form>
    		</div>
    	</div>
    </section>

	<section>
	<!--to make it center remove "right", "modal-side", "modal-top-right" classes from both DIV  and add model-lg to second dev-->
  		<div class="modal fade right" id="centralModalLGInfoDemo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="padding-right: 17px;">
            <div class="modal-dialog modal-side modal-top-right  modal-notify modal-info" role="document">
                <!--Content-->
                <div class="modal-content">
                    <!--Header-->
                    <div class="modal-header">
                        <p class="heading lead">Deklarasyon</p>

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="white-text">×</span>
                        </button>
                    </div>

                    <!--Body-->
                    <div class="modal-body">
                        <div class="text-left">
                            <p class="text-center"><i class="fa fa-4x mb-3 animated rotateIn">FAQ</i></p>
                            <p>
                            	Sumasang-ayon ako at kumakatawan sa 1st Capital Pte Ltd (sa pamamagitan nito na tawag Ang Kumpanya) upang:	<br><br>				
								1. Ang detalye at impormasyon sa dokumentong ibinigay ko ay totoo at wasto. Sa 					
								pamamagitan nito ay walang kondisyon mag-autorisa ang kumpanya na ibunyag ang lahat					
								ng impormasyon na kaugnayan sa akin ng ikatlong partido na kompanya ng					
								sanggunian ng kredito upang magsagawa ng iba’t ibang legal na obligasyon. Isasabalikat ko					
								ang impormasyon na hindi akma o palitan sa paraang bago o pagkatapos maaprubahan ang					
								 aplikasyon o habang nasa natitirang pasilidad at kaagad kong sasabihan Ang Kumpanya ng					
								 anumang pagbabago:	
								 <br><br>				
								2. Upang magbigay ng patunay ng pagkakakilanlan, katibayan ng kita, patunay ng 					
								residente o iba pang mga dokumento at impormasyon, kung kailangan o hiniling.
								<br><br>					
								3. Sumasang-ayon ako at binibigyang kapangyarihan Ang Kumpanya upang ipabatid sa akin					
								sa aplikasyon ng utang na ito sa pamamagitan ng email, numero ng kontak, address at Ang 					
								Kumpanya ay gagamitin lamang para sa layunin ng pagbibigay ng pautang na inilapat at ito					
								ay pananatilihing mahigpit at kumpindensyal.	
								<br><br>				
								4. Sumasang-ayon ako na ang pag-apruba ng aplikasyon ay sariling pagpapasya ng					
								kumpanya at may karapatang tanggihan ang aplikasyon nang hindi nagtatalaga o hindi					
								magbigay alam at akin					
								<br><br>
								5. Lahat ng alituntunin at kundisyon ay ipapaalam sa Ministeryo ng Batas at pananaw					
								ng Kumpanya. Ang Kumpanya ay may karapatan na baguhin, idagdag at tanggalin ang					
								sa tuntunin at kundisyon nang walang paunang abiso at nakareserba ang karapatang					
								mag-ulat Awtoridad sa Pagpigil sa Pandaraya at o Mga Awtoridad sa Pagpapatupad ng Batas					
								huwad o di-tumpak na impormasyon ay nakilala. Para sa higit pang detalye sa tuntunin at					
								 kung ang kundisyon, mangyaring magtanong nang direkta sa aming kawani					
					

                            </p>
                        </div>
                        

                    </div>

                    <!--Footer-->
                    <div class="modal-footer ">
                        
                        <a type="button" class="btn btn-outline-info waves-effect" data-dismiss="modal">Close</a>
                        
                    </div>
                </div>
                <!--/.Content-->
            </div>
        </div>
  	<!-- Central Modal Medium Info-->

  		<div class="modal fade" id="form3agree" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1" style="padding-right: 17px;">
            <div class="modal-dialog  modal-notify modal-info" role="document">
                <!--Content-->
                <div class="modal-content">
                    <!--Header-->
                    <div class="modal-header">
                        <p class="heading lead">Do you Agree?</p>

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="white-text">×</span>
                        </button>
                    </div>

                    <!--Body-->
                    <div class="modal-body">
                        <div class="text-left">
                            <p class="text-center">
                            	<!--<i class="fa fa-4x mb-3 animated rotateIn">FAQ</i>-->
                            </p>
                            <p>
                            	By filling up this online appplication, the applicant agreed:<br><br>
								1. The information provided will be stored in our server and <br><br>
								2. Serve as an indicator that the applicant/s had intension to apply for a loan in our office and had deem <br><br>
								3. To consents authorised officers in 1ST Capital Pte Ltd to use the data to conducting credit searches, credit assessment through various credit bureau sources to assess the borrower's credit worthiness and risk profile in sole discretion. <br><br>
								4. Data provided will also be used for issuing of loan contract, repayment issue and recovered of loan by our debt collector If necessary. <br><br>
								5. 1st Capital Pte. Ltd. do not warrant how various credit bureau companies manage the data provided to them and<br><br> 
								6. Are obligated to provide information if the government enforcement authorities requested. <br><br>
								7. Data collected will not be distribute or sold to other parties not related to the purpose of granting the loan.
								
					

                            </p>
                        </div>
                        

                    </div>

                    <!--Footer-->
                    <div class="modal-footer ">
                        
                        <a type="button" class="btn btn-outline-info waves-effect" data-dismiss="modal">Close</a>
                        
                    </div>
                </div>
                <!--/.Content-->
            </div>
        </div>
  		<div class="modal fade" id="form4agree" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2" style="padding-right: 17px;">
            <div class="modal-dialog  modal-notify modal-info" role="document">
                <!--Content-->
                <div class="modal-content">
                    <!--Header-->
                    <div class="modal-header">
                        <p class="heading lead">Do you Agree?</p>

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="white-text">×</span>
                        </button>
                    </div>

                    <!--Body-->
                    <div class="modal-body">
                        <div class="text-left">
                            <p class="text-center">
                            	<!--<i class="fa fa-4x mb-3 animated rotateIn">FAQ</i>-->
                            </p>
                            <p>
                            	By filling up this online appplication, the applicant agreed:<br><br>
								1.The information provided will be stored in our server and <br><br>
								2. Serve as an indicator that the applicant/s had intension to apply for a loan in our office and had deem <br><br>
								3. To consents authorised officers in 1ST Capital Pte Ltd to use the data to conducting credit searches, credit assessment through various credit bureau sources to assess the borrower's credit worthiness and risk profile in sole discretion. <br><br>
								4. Data provided will also be used for issuing of loan contract, repayment issue and recovered of loan by our debt collector If necessary. <br><br>
								5. 1st Capital Pte. Ltd. do not warrant how various credit bureau companies manage the data provided to them and <br><br>
								6.Are obligated to provide information if the government enforcement authorities requested. <br><br>
								7. Data collected will not be distribute or sold to other parties not related to the purpose of granting the loan.
					
                            </p>
                        </div>
                        

                    </div>

                    <!--Footer-->
                    <div class="modal-footer ">
                        
                        <a type="button" class="btn btn-outline-info waves-effect" data-dismiss="modal">Close</a>
                        
                    </div>
                </div>
                <!--/.Content-->
            </div>
        </div>
        <div class="modal fade" id="form4agree2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel3" style="padding-right: 17px;">
            <div class="modal-dialog  modal-notify modal-info" role="document">
                <!--Content-->
                <div class="modal-content">
                    <!--Header-->
                    <div class="modal-header">
                        <p class="heading lead">Do you Agree?</p>

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" class="white-text">×</span>
                        </button>
                    </div>

                    <!--Body-->
                    <div class="modal-body">
                        <div class="text-left">
                            <p>
                            	Sa pamamagitan ng pagpuno sa online na aplikasyon na ito, ang aplikante ay sumang-ayon:
								1.   Ang impormasyong ibinigay ay maiimbak sa aming server at <br><br>
								2.   Maglingkod bilang isang tagapagpahiwatig na ang/mga aplikante ay may intensyon na mag-aplay para sa pautang sa aming opisina at <br><br>
								3.   Upang pahintulutan ang mga awtorisadong opisyal  sa 1ST Capital PTE Ltd na gamitin ang data na ito sa pagsasagawa ng mga paghahanap sa kredito, kredito pagtatasa sa pamamagitan ng iba't ibang mga mapagkukunan ng credit bureau upang masuri ang halaga ng kredito ng borrower at ang profile ng peligro sa sariling pagpapasya. <br><br>
								4.   Ang datos na ibinigay ay gagamitin din para sa pagpapalabas ng kontrata sa pautang, isyu sa pagbabayad at nakuhang muli na utang ng aming taga kolekta ng utang kung kailangan.<br><br>
								5.   Ang 1ST Capital ay hindi ginagarantiyahan kung paano pinamamahalaan ng iba't ibang mga kompanya ng credit bureau ang data na ibinigay sa kanila at <br><br>
								6.    Hindi obligadong magbigay ng impormasyon kung hiniling ng mga awtoridad sa pagpapatupad ng gobyerno <br><br>
								7.   Ang data na nakolekta ay hindi ipamamahagi o ibenta sa ibang mga partido na hindi nauugnay sa layunin ng pagbibigay ng pautang.

					
                            </p>
                        </div>
                        

                    </div>

                    <!--Footer-->
                    <div class="modal-footer ">
                        
                        <a type="button" class="btn btn-outline-info waves-effect" data-dismiss="modal">Close</a>
                        
                    </div>
                </div>
                <!--/.Content-->
            </div>
        </div>
	</section> 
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
    		 	
    		hideAllForms();
    		 //window.onload=function() { init() }

    		init();
    		//inputnames();
    		<?php if($formtype==1){ ?>
    			$(".third-form").show();
    		<?php }else{ ?>
    			$(".twelth-form").show();
    		<?php } ?>	
    		
    		/*localStorage.clear();
    		if(localStorage.insertID){
    			$('input[name=lid]').val(localStorage.insertID);	
    			console.log('llid='+$('input[name=lid]').val());
    		}*/
    		
    		//console.log('llid='+$('input[name=lid]').val());
    		//showAllForms();
    		/*$(".oa_new").bind("click touchstart", function(){
    			 hideAllForms();
    			 $(".second-form").show();
    		});*/
    		$(".oa_domestic_helper").bind("click touchstart", function(){
    			 hideAllForms();
    			 $(".twelth-form").show();
    		});
    		
    		$(".oa_employed").bind("click touchstart", function(){
    			 hideAllForms();
    			 $(".third-form").show();
    		});
    		
    		/*$(".cancel").click(function(){
    			 var Things = ['third-form','fifth-form','sixth-form','seventh-form','twelth-form','eightth-form','nineth-form','tenth-form'];
    			 for (var i = 0; i < Things.length; i++) {
    			 	$('#'+Things[i]).trigger("reset");
    			 	console.log('#'+Things[i]+' has been reset');	
    			 }
    			 hideAllForms();
    			 $(".second-form").show();
    		});*/
    		$(".back").bind("click touchstart", function(){
    			 var back = $(this).attr('data-back');
    			 hideAllForms();
    			 $("."+back).show();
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
			//JQUERY CUSTOM METHOD ENDS HERE

    		$("#twelth-form").validate({
    			rules: {
							twelth_form_handphone: {validateHPP: true },
							twelth_form_name: {validateALPHA: true},
							twelth_form_finno: { validateNRICJQ: true }
				       },
    			submitHandler: function(){
    			   	
			     //e.preventDefault();
    			//$(".twelth-form form").trigger("reset");
    			//hideAllForms();
    			//$(".eightth-form").show();
    			saveform('twelth-form',0,'eightth-form');
			    }
    		});

    		
    		$("#fifth-form").validate({
    			rules: {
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
							//fifth_form_passexp_date: {validateDDMM: true},
							fifth_form_passexp_date: {validateDDMMPassport: true},
							fifth_form_workpassexp_date: {validateDDMMPassport: true},
							"fifth_form_noc_age[]": {validateChild: true}

					    },
    			submitHandler: function(){
    			   	saveform('fifth-form',0,'sixth-form');

			       //$(".fifth-form form").trigger("reset");
			        //hideAllForms();
    				//$(".sixth-form").show();
					
			    }
    		});
    		$("#sixth-form").validate({
    			rules: {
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
						"sixth_form_loan_date[]": {validateDDMMNoFutureDate: true}

				       },
    			submitHandler: function(){
    			   	
			     //e.preventDefault();
    			//$(".sixth-form form").trigger("reset");
    			saveform('sixth-form',0,'seventh-form');
    			//hideAllForms();
    			//$(".seventh-form").show();
					
			    }
    		});
    		$("#third-form").validate({
    			rules: {
					        third_form_fin: { validateNRICJQ: true },
					        third_form_handphone: {validateHPP: true },
					        third_form_name: {validateALPHA: true}
					    },
				submitHandler: function(form){
					 
					 
    			   	if(checkIfDisapproved()){
    			   		$('input[name=fifth_form_name]').val($('input[name=third_form_name]').val());
    			   		$('input[name=fifth_form_fin]').val($('input[name=third_form_fin]').val());
    			   		$('input[name=fifth_form_handphone]').val($('input[name=third_form_handphone]').val());

    			   		$( "#nameinpass" ).addClass( "active" );
    			   		$( "#nricfrmfin" ).addClass( "active" );
    			   		$( "#fifth_form_handphonelbl" ).addClass( "active" );
    			   		var cc = $('input[type=radio][name=third_form_self_employed]:checked').val();
    			   		
    			   		if(cc==1){
    			   			$('input[type=radio][name=sixth_form_self_employed][value=1]').prop('checked', 'checked');

    			   		}
    			   		else{
    			   			$('input[type=radio][name=sixth_form_self_employed][value=0]').prop('checked', 'checked');
    			   		}
    			   		$('#formstatus').val('0');
    			   		saveform('third-form',0,'fifth-form');
    			   	}
    			   	//console.log('form='+$(this));
    			   	//$('.third-form form #btnProceeds').click();
			       //$(".third-form form").trigger("reset");
			    }
    		});
    		$("#eightth-form").validate({
    			rules: {
						eightth_form_handphone2: {validateHPP: true },
						eightth_form_handphone: {validateHPP: true },
						eightth_form_name: {validateALPHA: true},
						eightth_form_finno: { validateNRICJQ: true },
						eightth_form_dob: {validateDOB: true},
						eightth_form_passexp_date: {validateDDMMPassport: true},
						eightth_form_workpassexp_date: {validateDDMMPassport: true}
						//eightth_form_unitno: { validateUnit: true },
						//eightth_form_unitno2: { validateUnit: true }
					   },
    			submitHandler: function(){
			       	//e.preventDefault();
	    			//$(".seventh-form form").trigger("reset");
	    			//hideAllForms();
	    			//$(".nineth-form").show();
	    			var cc = $('input[type=radio][name=eightth_form_bankrupt]:checked').val();
    			   		
    			   		if(cc==1){
    			   			$('input[type=radio][name=eightth_form_bankrupt_e][value=1]').prop('checked', 'checked');
    			   			$('#eightth_form_specify_e').html($('#eightth_form_specify').val());
    			   			saveform('eightth-form',0,'thirteenth-form');
    			   		}
    			   		else{
    			   			$('input[type=radio][name=eightth_form_bankrupt_e][value=0]').prop('checked', 'checked');
    			   			saveform('eightth-form',0,'nineth-form');
    			   		}
	    			

			    }
    		});
    		
    		$("#nineth-form").validate({
    			rules: {
						nineth_form_emp_hp: {validateHPO: true },
						nineth_form_name: {validateALPHA: true},
						nineth_form_name2: {validateALPHA: true},
						nineth_form_occupation: {validateALPHA: true},
						nineth_form_occupation2: {validateALPHA: true},
						nineth_form_emp_home: {validateHPO: true },
						nineth_form_emp_hp: {validateHPP: true },
						//nineth_form_agency_name: {validateALPHA: true},
						nineth_form_person: {validateALPHA: true},
						nineth_form_contact: {validateHPPSIX: true},
						nineth_form_contact2: {validateHPPSIX: true}

				       },
    			submitHandler: function(){
    			   	
			       //e.preventDefault();
    			/*$(".eightth-form form").trigger("reset");
    			$(".nineth-form form").trigger("reset");
    			hideAllForms();
    			$(".tenth-form").show();*/
    			saveform('nineth-form',0,'tenth-form');
			    }
    		});
    		
    		$("#tenth-form").validate({
    			rules: {
							tenth_form_name_ml: {validateALPHANUMERIC: true},
							tenth_form_name_ml2: {validateALPHANUMERIC: true},
							tenth_form_date_aaplicant: {validateDDMM: true},
							"tenth_form_date[]": {validateDDMMNoFutureDate: true},
							tenth_form_loan_purpose: {validateALPHA: true}
				       },
    			submitHandler: function(){
			       
    			//$(".nineth-form form").trigger("reset");
    			//hideAllForms();
    			//$(".eleventh-form").show();
    			saveform('tenth-form',0,'eleventh-form');
			    }
    		});

    		$(".cancel-emp").bind("click touchstart", function(){
    			 var Things = ['third-form','fifth-form','sixth-form','seventh-form','twelth-form','eightth-form','nineth-form','tenth-form'];
    			 for (var i = 0; i < Things.length; i++) {
    			 	//$('#'+Things[i]).trigger("reset");
    			 	console.log('#'+Things[i]+' has been reset');	
    			 }
    			 hideAllForms();
    			 $(".third-form").show();
    		});
    		$(".cancel-help").bind("click touchstart", function(){
    			 var Things = ['third-form','fifth-form','sixth-form','seventh-form','twelth-form','eightth-form','nineth-form','tenth-form'];
    			 for (var i = 0; i < Things.length; i++) {
    			 	//$('#'+Things[i]).trigger("reset");
    			 	console.log('#'+Things[i]+' has been reset');	
    			 }
    			 hideAllForms();
    			 $(".twelth-form").show();
    		});

    		$(".thirteenth-form .cancel").bind("click touchstart", function(){
    			$(".eightth-form form").trigger("reset");
    			$(".twelth-form form").trigger("reset");
    			hideAllForms();
    			$(".twelth-form").show();
    		});
    		$(".fourth-form .override").bind("click touchstart", function(){
    			//$(".fourth-form form").trigger("reset");
    			hideAllForms();
    			$(".fifth-form").show();
    		});
    		$(".fourth-form .reject").bind("click touchstart", function(){
    			//$(".fourth-form form").trigger("reset");
    			$('#formstatus').val('2');
    			var back = 'online_application';
    			//var back = $(this).attr('data-back');
    			saveform('third-form',0,back);
    		});
    		$(".thirteenth-form .override").bind("click touchstart", function(){
    			//$(".thirteenth-form form").trigger("reset");
    			hideAllForms();
    			$(".nineth-form").show();
    		});
    		
    		
    		/*$(".seventh-form .seventh-form-btn").click(function(e){
    			e.preventDefault();
    			saveform('seventh-form',0,'eleventh-form');
    			
    		});*/
    		$("#seventh-form").validate({
    			rules: {
							seventh_form_date: {validateDDMM: true}
							
				       },
    			submitHandler: function(){
    			saveform('seventh-form',0,'eleventh-form');
			    }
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
    		 	//console.log('id='+$('input[name=lid]').val());
    		 	/*$(window).load(function(){
    		 		textinit();	
    		 	});*/
    		 	//window.onload = textinit;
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
					$('#sixth_form_cc').hide();
				}else{
					$('#sixth_form_cc').show();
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
				var value = $('input[type=radio][name=fifth_form_address]:checked').val();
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
				var value = $('input[type=radio][name=sixth_form_parttime_job]:checked').val();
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
				var wp = $("#fifth_form_fin").val().substr(0, 1);
				console.log('wp='+wp); 
				if(wp=="T" || wp=="F" || wp=="G"){
					$("#work_permit").show();
				}else{
					$("#work_permit").hide();
				}
				/*--------------------------------------*/
				var wp = $("#eightth_form_finno").val().substr(0, 1);
				console.log('wph='+wp); 
				if(wp=="T" || wp=="F" || wp=="G"){
					$("#work_permit_helper").show();
				}else{
					$("#work_permit_helper").hide();
				}
				/****************************************/
	} //end of textinit function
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
    		 	$(".seventh-form").show();
    		 	$(".eightth-form").show();
    		 	$(".nineth-form").show();
    		 	$(".tenth-form").show();
    		 	$(".eleventh-form").show();
    		 	$(".twelth-form").show();
    		 	$(".thirteenth-form").show();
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
		                        //localStorage.insertID = data;
		                        if(data>0){
		    			   			//console.log('lat insert id='+data);
		    			   			//if($('input[name=lid]').val()==''){
		    			   			$('input[name=lid]').val(data);
		    			   			console.log('after action lid='+$('input[name=lid]').val());

		    						if(nextform=='eleventh-form'){
		    							//eleventh form is last form, 
		    							//that means, we should delete localstorage value now
		    							//and we should provide form ID number as a queue number
		    							location.href='<?php echo site_url(); ?>/oapps/home';


		    						}else if(nextform=='online_application'){
		    							location.href='<?php echo site_url(); ?>/online_application_cap/?loanstatus=2';
		    						}else{ 
		    							hideAllForms();
		    							$("."+nextform).show();
		    						 }
		    						
		    						toastmsg('Information Saved','Your previous form information was saved successfully','success');	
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
    $(".addrow").bind("click touchstart", function(){
    	
    	$("#sixthcustomFields").append('<div id="a'+i+'" class="row"> <div class="col-sm"> <div class="md-form" > <input name="sixth_form_loan_date[]" type="text" class="form-control sixth_form_loan_date" id="sixth_form_loan_date'+(i+1)+'" required> </div> </div> <div class="col-sm"> <div class="md-form" > <input name="sixth_form_name_of_m[]" id="sixth_form_name_of_m'+(i+1)+'" type="text" class="form-control sixth_form_name_of_m" required> </div> </div> <div class="col-sm"> <div class="md-form" > <input name="sixth_form_loan_amt[]" min="1" type="number" class="form-control sixth_form_loan_amt" id="sixth_form_loan_amt'+(i+1)+'" required> </div> </div> <div class="col-sm"> <div class="md-form" > <div class="form-group"> <select class="custom-select sixth_form_installment" name="sixth_form_installment[]" id="sixth_form_installment'+(i+1)+'"> <option value="1">1 Time</option> <option value="2">Monthly</option> <option value="3">Payday</option> <option value="4">Biweekly</option> <option value="5">Weekly</option> </select> </div> </div> </div><div class="col-sm"> <div class="md-form" > <input name="sixth_form_insta_duration[]" min="1" id="sixth_form_insta_duration'+(i+1)+'" type="number" class="form-control sixth_form_insta_duration" required> <label>x</label> </div> </div><div class="col-sm"> <div class="md-form" > <input name="sixth_form_insta_amt[]" id="sixth_form_insta_amt'+(i+1)+'" min="1" type="number" class="form-control sixth_form_insta_amt" required> <label>$</label> </div> </div> <div class="col-sm">   <div class="col-sm"><img id="b'+i+'" style="cursor: hand; min-width: 62px; height:55px; border: none; margin-top:20px; cursor:hand" src="<?php echo $minus; ?>" class="form-control addm" /></div> </div> </div>');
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
    $(".addrowtenth").bind("click touchstart", function(){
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
    

    $('#fifth_form_noc').bind("click touchstart", function(){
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
	$('input[type=radio][name=sixth_form_bonus]').bind("click touchstart", function(){
    	var value = $(this).val();
    	if(value=='1'){
			$('.sixth_bonusCLASS').show();
		}else{
			$('.sixth_bonusCLASS').hide();
		}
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
    	
	});
	/*
	$('input[type=radio][name=sixth_form_bonus]').on('input', function() {
		var value = $(this).val();
		if(value=='1'){
			$('.sixth_bonusCLASS').show();
		}else{
			$('.sixth_bonusCLASS').hide();
		}
	});*/

	$('input[type=radio][name=sixth_form_aws]').bind("click touchstart", function(){
    	var value = $(this).val();
    	if(value=='1'){
			$('.sixth_awsCLASS').show();
		}else{
			$('.sixth_awsCLASS').hide();
		}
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
    	
	});
	/*
	$('input[type=radio][name=sixth_form_aws]').on('input', function() {
		var value = $(this).val();
		if(value=='1'){
			$('.sixth_awsCLASS').show();
		}else{
			$('.sixth_awsCLASS').hide();
		}
	});*/


	$('input[type=radio][name=sixth_form_creditcard]').bind("click touchstart", function(){
		var value = $(this).val();
		if(value=='0'){
			$('#sixth_form_cc').hide();
			$('[name=sixth_form_total_outstanding]').val('');
			$('[name=sixth_form_current_rep_amount]').val('');
		}else{
			$('#sixth_form_cc').show();
		}
	});
	$('input[type=radio][name=sixth_form_ml]').bind("click touchstart", function(){
		var value = $(this).val();
		if(value=='0'){
			$('#sixth_form_mlid').hide();
		}else{
			$('#sixth_form_mlid').show();
		}
	});
	 
	 $('input[type=radio][name=eightth_form_bankrupt]').bind("click touchstart", function(){
    	var value = $(this).val();
    	if(value=='0'){
    				$('.eightth_form_bankruptClass').hide();
			    	//$('#eightth_form_specify').attr("disabled", "disabled");
			    	$('#eightth_form_specify').removeAttr("required");
			    	
			    	$('[name=eightth_form_specify]').val('');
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
    	
	});

	 $('input[type=radio][name=eightth_form_address_emp]').bind("click touchstart", function(){
		var value = $(this).val();
		if(value=='1'){
			//stay with employer
			$('.eightth_form_empClass').show();
			$('.eightth_form_rentClass').hide();
			
			$('[name=eightth_form_emp_add]').val('');
			$('[name=eightth_form_unitno]').val('');
			$('[name=eightth_form_postcode]').val('');
			$('[name=eightth_form_resi_add]').val('');
			$('[name=eightth_form_unitno2]').val('');
			$('[name=eightth_form_postcode2]').val('');
		}else{
			//Renting / Upa ng bahay
			$('.eightth_form_empClass').show();
			$('.eightth_form_rentClass').show();
			
			$('[name=eightth_form_emp_add]').val('');
			$('[name=eightth_form_unitno]').val('');
			$('[name=eightth_form_postcode]').val('');
		}
	});

	 $('input[type=radio][name=tenth_form_ml]').bind("click touchstart", function(){
		var value = $(this).val();
		if(value=='0'){
			$('#tenth_form_dynamicID').hide();
		}else{
			$('#tenth_form_dynamicID').show();
		}
	});
	 $('input[type=radio][name=fifth_form_address]').bind("click touchstart", function(){
		var value = $(this).val();
		if(value=='5'){
			$('.fifth_form_othersCLASS').show();

		}else{
			$('.fifth_form_othersCLASS').hide();
			$('[name=fifth_form_others]').val('');
		}
	});
	 
	 
	 $('input[type=radio][name=sixth_form_parttime_job]').bind("click touchstart", function(){
		var value = $(this).val();
		if(value=='5'){
			$('.sixth_form_property_saleClass').show();
		}else{
			$('.sixth_form_property_saleClass').hide();
		}
	});
	 $('input[type=radio][name=sixth_form_repayment_yes]').bind("click touchstart", function(){
		var value = $(this).val();
		if(value=='1'){
			$('.sixth_income_sourceClass').show();
		}else{
			$('.sixth_income_sourceClass').hide();

			$('[name=sixth_form_whichdayofthemonth]').val('');
			$('[name=sixth_form_amount_receving]').val('');
			$('[name=sixth_form_monthly]').val('');
			$('[name=sixth_form_other2]').val('');
			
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
