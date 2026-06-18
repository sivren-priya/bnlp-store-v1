<?php 

$date_format = get_option('date_input_format');
$php_date_format = str_replace("%", "", $date_format);
$current_date = date($php_date_format);
$current_year = date("Y");
$format = get_format_hint($date_format);
$jquery_format = str_replace('yy' , 'y' , $format);

if (isset($_POST['date'])) {
    $_POST['date_val'] = $_POST['date'];
}

if (isset($_POST['edit_id'])) {
    $_POST['edit_id_val'] = $_POST['edit_id'];
}

if (isset($_POST['id'])) {
    $_POST['borrower_id'] = $_POST['id'];
}


if ($_POST['nok_dob']== '30-11--0001') {
    $_POST['nok_dob'] = '';
}

if (isset($_POST['pay_day'])) {
    $_POST['pay_day'] = unserialize($_POST['pay_day']);
}

if (isset($_POST['bonus_on'])) {
    $_POST['bonus_on'] = unserialize($_POST['bonus_on']);
}

if (isset($_POST['amount'])) {
    $amount_val = $_POST['amount'];
}

if (isset($_POST['nok_relation'])) {
    $nok_relationship_1 = $_POST['nok_relation'];
}

if (isset($_POST['nok_relation_2'])) {
    $nok_relationship_2 = $_POST['nok_relation_2'];
}

if (isset($_POST['purpose'])) {
    $purpose = $_POST['purpose'];
}

if (isset($_POST['marital_status'])) {
    $marital_status = $_POST['marital_status'];
}

if (isset($_POST['residential_type'])) {
    $residential_type = $_POST['residential_type'];
}

if (isset($_POST['residential_status'])) {
    $residential_status = $_POST['residential_status'];
}




if(isset($_REQUEST['id']) && $_REQUEST['id']!=''){

    $id_passed = $_REQUEST['id'];
    /*$sql = "SELECT * FROM online_applications_advance_cash WHERE borrower_id = 
    (Select id from advance_cash_borrowers where uid=$id_passed)  order by id desc limit 1";*/
    $sql = "SELECT name FROM borrowers WHERE uid = ".$id_passed;
    $borrower_name = $this->db->get_first($sql);
    $remove[] = "'";
    $uid = str_replace( $remove, "", $id_passed );
   
}

$country_hash = $this->db->get_hash("SELECT id, name FROM countries WHERE 
    name != 'Singapore Permanent Resident' and name !='' ");
$countries = drop_down_a("country_id", $country_hash, $_POST['country_id'], true);
$countries_2 = drop_down_a("country_id_2", $country_hash, $_POST['country_id_2'], true);
$countries_3 = drop_down_a("country_id_3", $country_hash, $_POST['country_id_3'], true);


$purpose_hash = array(
    'Medical Bills' => 'Medical Bills',
    'Educational Expenses' => 'Educational Expenses', 
    'Household Bills' => 'Household Bills',
    'Credit Card Bills' => 'Credit Card Bills',
    'Others' => 'Others',
    );

$purpose = drop_down_a("purpose", $purpose_hash, $_POST['purpose'], true);

$next_of_kin_hash = array(
    'Next of Kin' => 'Next of Kin',
    "Guarantor's Particulars" => "Guarantor's Particulars", 
    );

$next_of_kin = drop_down_a("next_of_kin", $next_of_kin_hash, $_POST['next_of_kin'], true);

$next_of_kin2 = drop_down_a("next_of_kin2", $next_of_kin_hash, $_POST['next_of_kin2'], true);



$customer_source_hash = array( 
    'Walk in' => 'Walk in',
    "Google Search Engine" => "Google Search Engine", 
    "Yahoo Search Engine" => "Yahoo Search Engine",
    "Referral" => "Referral",
    );

$customer_source = drop_down_a("customer_source", $customer_source_hash, $_POST['customer_source'], true);


$education_level_hash = array(   
    'Primary' => 'Primary',
    "Secondary" => "Secondary", 
    "ITE" => "ITE",
    "Diploma" => "Diploma",
    "Bachelor" => "Bachelor",
    "Master" => "Master",
    "Master" => "Master",
    "Doctoral (PhD)" => "Doctoral (PhD)",
    );

$education_level = drop_down_a("education_level", $education_level_hash, $_POST['education_level'], true);


$job_status_hash = array( 
    'Employee' => 'Employee',
    "Self-employed" => "Self-employed", 
    );

$job_status = drop_down_a("job_status", $job_status_hash, $_POST['job_status'], true);

$nok_job_status = drop_down_a("nok_job_status", $job_status_hash, $_POST['nok_job_status'], true);

$nok_job_status2 = drop_down_a("nok_job_status2", $job_status_hash, $_POST['nok_job_status2'], true);

$loan_duration_hash = array( 
    'Weekly' => 'Weekly',
    "Bi-Weekly" => "Bi-Weekly",
    "Monthly" => "Monthly", 
    "Payday" => "Payday",
    );

$loan_duration = drop_down_a("loan_duration", $loan_duration_hash, $_POST['loan_duration'], true);

$half_yearly_statement_hash = array(
    'Home Address' => 'Home Address',
    "Company Address" => "Company Address",
    "Email" => "Email",
    );

$statement_receipt_sent_to = drop_down_a("statement_receipt_sent_to", $half_yearly_statement_hash, $_POST['statement_receipt_sent_to'], true);


?>

<html lang="en">
<?php //$this->load->view('doctype'); ?>
<head>
    <title>Online Application Form</title>
  

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <link rel="stylesheet" href="<?php echo EXTERNAL; ?>js/ui/css/bootstrap.min.css"
    >
    <link rel="stylesheet" href="<?php echo EXTERNAL; ?>js/ui/css/ui-lightness/jquery-ui-1.8.4.custom.css">
    <link rel="stylesheet" href="<?php echo EXTERNAL; ?>themes/omikron/css/style.css">
    <link rel='stylesheet' href='https://use.fontawesome.com/releases/v5.7.0/css/all.css' integrity='sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ' crossorigin='anonymous'>
    <link rel="stylesheet" href="<?php echo EXTERNAL; ?>js/advance/select2.min.css"
    >
    <script src="<?php echo EXTERNAL; ?>js/advance/jquery.min.js"></script>
    <script src="<?php echo EXTERNAL; ?>js/advance/bootstrap.min.js"></script>
    <script src="<?php echo EXTERNAL; ?>js/advance/jquery-ui.js"></script>
    <script src="<?php echo EXTERNAL; ?>js/advance/select2.js"></script>
    <script type="text/javascript" src="<?php echo EXTERNAL; ?>js/helper.js"></script>

<style type="text/css">
    




    .align_form {
        padding-right: 15px;
        padding-left: 15px;
    }

    span {
        font-size: 14px !important;
    }

    p {
        font-size: 14px !important;
    }

    label {
        font-size: 14px !important;
    }

    .form-control {
        font-size: 14px !important;
    }

    .panel-heading {
        padding: 1px 1px !important
    } 

    h2{
        padding-left: 10px !important;
    }

    h4 {
        padding-left: 10px !important;
    }

    .form-group {
        padding-bottom: 15px !important;
        padding-top: 15px !important;
        margin-bottom: 0px;
    }

    .fix_width {
        width: 300px !important;
        max-width: 300px !important;
        height: 210px !important;
        max-height: 210px !important;
    }

    .img_width {
        width: 160px !important;
        height: 160px !important;
    }

    .head {
        color: #333;
        background-color: #f5f5f5;
        border-color: #ddd;
    }

    .top_pad {
        padding-top: 20px !important;
    }

    .bottom_pad {
        padding-bottom: 30px !important;
    }

    body {
        font-size: 12px !important;
    }

    .input-group-btn {
        vertical-align: middle !important;
    }

    .header {
        font-family: 'Arial';
        font-size: 15px;
        font-weight: bold;
        padding: 15px;

    }

    .required {
        color: #a00;
    }

    .datepicker table tr td.today, .datepicker table tr td.today.disabled, .datepicker table tr td.today.disabled:hover, .datepicker table tr td.today:hover {
        background: #009efb;
        color: #000; 
    }

    select{
        color:black;
    }

    .datepicker td, .datepicker th {
        padding: 5px 10px; 
    }

    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }

    h2{
        font-size: 21px;
        font-family: georgia, verdana, tahoma;
        font-weight: bold !important;
        margin: 10px 5px 5px 5px;
        color: #333;
        border-bottom: none !important;
        padding-bottom: 10px;
        padding-top: 10px;
    }

</style>

</head>
<body>
    <div id="session_message"><?php echo $this->message->get_session_messages(); ?></div>
    <div class="container ">
    <h2> 
         <?php
            $logo = "<img  width='200' height='110' src='".BASEURL."files/images/a1_logo.jpg"."'/>" ;
        ?>
        <?php echo $logo; ?>
         Loan Application Form </h2>
    
    <form class="form-horizontal" method="POST" autocomplete="off">

    <h2> Applicant's Particulars </h2>
    <div class="form-group">
        <label class="control-label col-sm-3" for="name"><span class="required"> * </span> Name (as in NRIC ) </label>
        <div class="col-sm-3 input-group">      
            <input type="text" 
                class="form-control" id="name"  
                placeholder="Name (as in NRIC )" name="name" value="<?php echo $_POST['name']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="fin_no"><span class="required"> * </span> NRIC / FIN No. </label>
        <div class="col-sm-3 input-group">      
            <input type="text" 
                class="form-control" id="uid" 
                placeholder="NRIC / FIN No." name="uid" value="<?php echo $_POST['uid']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="name"><span class="required"> * </span> Nationality </label>
        <div class="col-sm-3 input-group">      
            <?php echo $countries; ?>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span>Date of Birth</label>
        <div class="col-sm-3 input-group">

             <input type="text" name="dob" id="dob" readonly="true" class="datepicker form-control" value="<?php echo $_POST['dob'] ? $_POST['dob'] : '';?>" data-format="<?php echo $jquery_format; ?>"/>

           
        </div>
    </div> 
    <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount">Postal / Zip Code</label>
        <div class="col-sm-2">
            <input type="text" class="form-control" id="pincode" 
                placeholder="Postal / Zip Code" name="pincode"
                value="<?php echo $_POST['pincode']; ?>"
                >
        </div>
        <div class="col-sm-3">
            <input type="button" name="posearch" class="btn btn-primary" 
                value="PO Search" onclick="residence_postalClick()"/>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Residential Address</label>
        <div class="col-sm-6">
            <input type="text" class="form-control" id="block_address" 
                placeholder="Block" name="block_address" value="<?php echo $_POST['block_address']; ?>">
            <!-- <span>Block</span> -->
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount">Unit Number <span> # </span></label>
        <div class="col-sm-2">

            <input type="text" class="form-control" id="unit_address_1" 
                placeholder="Floor Level" name="unit_address_1"
                value="<?php echo $_POST['unit_address_1']; ?>"
                >

        </div>
        <div class="col-sm-2">
            <input type="text" class="form-control" id="unit_address_2" 
                placeholder="Unit Number" name="unit_address_2"
                value="<?php echo $_POST['unit_address_2']; ?>"
                >
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span>Residential Status</label>
        <div class="col-sm-3">
            <!-- Default unchecked -->
            <div class="custom-control custom-radio">
                <input type="radio" class="custom-control-input" id="residential_status" name="residential_status" value="Owned" <?php if($residential_status == 'Owned') echo 'checked' ?> >
                <span>Owned</span>
            </div>
            <!-- Default checked -->
            <div class="custom-control custom-radio">
                <input type="radio" class="custom-control-input" id="residential_status" name="residential_status" value="Parents" <?php if($residential_status == 'Parents') echo 'checked' ?> >
                <span>Parents</span>
            </div>
            <!-- Default checked -->
            <div class="custom-control custom-radio">
                <input type="radio" class="custom-control-input" id="residential_status" name="residential_status" value="Rented" <?php if($residential_status == 'Rented') echo 'checked' ?> >
                <span>Rented</span>
            </div>

            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="residential_status" name="residential_status" value="Other" <?php 

                if($_POST['residential_status_other'] != '') 
                {
                    
                    echo 'checked';
                }
                 ?> >
                <input type="text" placeholder="Other"  name="residential_status_other" id="residential_status_other" value="<?php echo $_POST['residential_status_other'] ?>" />

                <input type="hidden" name="hid_residential_status" id="hid_residential_status" value="<?php echo $_POST['hid_residential_status'] ?>" />

                </div>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span>Residential Type</label>
        <div class="col-sm-6">
            <!-- Default unchecked -->

             <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="defaultUnchecked" name="residential_type" value="HDBPRS"  <?php if($residential_type == 'HDBPRS') echo 'checked' ?> >
                <span>HDB Public Rental Scheme</span>
            </div>

            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="defaultUnchecked" name="residential_type" value="NOTOWNPP"  <?php if($residential_type == 'NOTOWNPP') echo 'checked' ?> >
                <span>Does not own any property</span>
            </div>

           

            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="defaultUnchecked" name="residential_type" value="OWNHDB1R"  <?php if($residential_type == 'OWNHDB1R') echo 'checked' ?> >
                <span>HDB 1-Room</span>
            </div>
            <!-- Default checked -->
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="defaultChecked" name="residential_type" value="OWNHDB2R" <?php if($residential_type == 'OWNHDB2R') echo 'checked' ?> >
                <span>HDB 2-Room</span>
            </div>
            <!-- Default checked -->
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="defaultChecked" name="residential_type" value="OWNHDB3R" <?php if($residential_type == 'OWNHDB3R') echo 'checked' ?> >
                <span>HDB 3-Room</span>
            </div>
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="defaultChecked" name="residential_type" value="OWNHDB4R"  <?php if($residential_type == 'OWNHDB4R') echo 'checked' ?> >
                <span>HDB 4-Room</span>
            </div>
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="defaultChecked" name="residential_type" value="OWNHDB5R"  <?php if($residential_type == 'OWNHDB5R') echo 'checked' ?> >
                <span>HDB 5-Room</span>
            </div>
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="defaultChecked" name="residential_type" value="Executive" <?php if($residential_type == 'Executive') echo 'checked' ?> >
                <span>Executive</span>
            </div>
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="defaultChecked" name="residential_type" value="Condominium" <?php if($residential_type == 'Condominium') echo 'checked' ?> >
                <span>Condominium</span>
            </div>
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="defaultChecked" name="residential_type" value="Dormitory" <?php if($residential_type == 'Dormitory') echo 'checked' ?> >
                <span>Dormitory</span>
            </div>
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="defaultChecked" name="residential_type" value="OWNLNDED" <?php if($residential_type == 'OWNLNDED') echo 'checked' ?> >
                <span>Landed</span>
            </div>
        </div>
    </div>  

      <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"> <span class="required"> * </span>Marital Status</label>
        <div class="col-sm-2">
          <!-- Default unchecked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="defaultUnchecked" name="marital_status" value="Single" <?php if($marital_status == 'Single') echo 'checked' ?> >
            <span>Single</span>
          </div>

          <!-- Default checked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="defaultChecked" name="marital_status" value="Married" <?php if($marital_status == 'Married') echo 'checked' ?> >
            <span>Married</span>
          </div>

           <!-- Default checked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="defaultChecked" name="marital_status" value="Divorced" <?php if($marital_status == 'Divorced') echo 'checked' ?>>
            <span>Divorced</span>
          </div>

          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="defaultChecked" name="marital_status" value="Widowed" <?php if($marital_status == 'Widowed') echo 'checked' ?> >
            <span>Widowed</span>
          </div>

        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Highest Education Level</label>
        <div class="col-sm-3">
          <!--<input type="text" 
            
           class="form-control" id="education" 
          placeholder="Highest Education Level" name="education_level"
          value="<?php echo $_POST['education_level']; ?>" 
          > -->
          <?php echo $education_level; ?>
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount">Number Of Dependents</label>
        <div class="col-sm-3">
          <input type="number" 
            onkeypress="restrictMinus(event);"
           class="form-control" id="dependants" 
          placeholder="Number Of Dependents" name="dependants" id="dependants"
          value="<?php echo $_POST['dependants']; ?>" 
          >
        </div>
      </div> 
      <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span> Mobile No </label>
       

        <div class="col-sm-3 input-group">
         
          <input type="number" 
          
          class="form-control" id="sms_phone" 
          placeholder="Mobile No" name="sms_phone" value="<?php echo $_POST['sms_phone']; ?>">
        </div>
      </div>
      

      <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1">Home No</label>
       

        <div class="col-sm-3 input-group">
          
          <input type="number" 
                 
          class="form-control" id="home_phone" 
          placeholder="Home No" name="home_phone" value="<?php echo $_POST['home_phone']; ?>">
        </div>
      </div>


       <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1">Office No</label>
         <div class="col-sm-3 input-group">          
          <input type="number" 
                    
          class="form-control" id="work_phone" 
          placeholder="Office No" name="work_phone" value="<?php echo $_POST['work_phone']; ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span> Email </label>
         <div class="col-sm-3 input-group">          
          <input type="text" 
                    
          class="form-control" id="email" 
          placeholder="Email" name="email" value="<?php echo $_POST['email']; ?>">
        </div>
      </div>

      <h2> Applicant's Employment Status </h2>
<div class="form-group">
    <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Job Status</label>
    <div class="col-sm-2">
        <?php echo $job_status; ?>
    </div>
</div>
<div class="form-group">
    <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Occupation</label>
    <div class="col-sm-2">
        <input type="text" class="form-control" id="occupation" 
            placeholder="Occupation" name="occupation" 
            value="<?php 
                echo $_POST['occupation'] ?>"
            >
    </div>
</div>
<div class="form-group">
    <label class="control-label col-sm-3" for="loan_amount"> <span class="required"> * </span> Date of Joining</label>
    <div class="col-sm-2">
        <input type="text" name="doj" placeholder="Date of Joining" id="doj" class="form-control "  value="<?php echo $_POST['doj']; ?>"/>
    </div>
</div>
<div class="form-group">
    <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Company Name</label>
    <div class="col-sm-2">
        <input type="text" class="form-control" id="company" 
            placeholder="Company Name" name="company" 
            value="<?php 
                echo $_POST['company'] ?>"
            >
    </div>
</div>

<!--<div class="form-group">
    <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Company's Address</label>
    <div class="col-sm-2">
        <input type="text" class="form-control" id="company_address" 
            placeholder="Company's Address" name="company_address" 
            value="<?php 
                echo $_POST['company_address'] ?>"
            >
    </div>
</div> -->

<div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount">Postal / Zip Code</label>
        <div class="col-sm-2">
          <input type="text" class="form-control" id="company_postal" 
          placeholder="Postal / Zip Code" name="company_postal"
          value="<?php echo $_POST['company_postal']; ?>"
       
          >
          <!-- <span>Postal / Zip Code</span> -->
        </div>
        <div class="col-sm-3">
          <input type="button" name="company_posearch" class="btn btn-primary" 
          value="PO Search" onclick="company_residence_postalClick()"/>
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Company Address</label>
        <div class="col-sm-6">
          <input type="text" class="form-control" id="company_block_address" 
          placeholder="Block" name="company_block_address" value="<?php echo $_POST['company_block_address']; ?>">
          <!-- <span>Block</span> -->
        </div>
      </div>

     
      <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount">Unit Number #</label>
         <div class="col-sm-2">
          <input type="text" class="form-control" id="company_unit_address_1" 
          placeholder="Floor Level" name="company_unit_address_1"
          value="<?php echo $_POST['company_unit_address_1']; ?>"
        >
        </div>
        <div class="col-sm-2">
          <input type="text" class="form-control" id="company_unit_address_2" 
          placeholder="Unit Number" name="company_unit_address_2"
          value="<?php echo $_POST['company_unit_address_2']; ?>"
        >
          <!-- <span>Unit Number</span> -->
        </div>
      </div>





<div class="form-group">
    <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Pay Date on</label>
    <div class="col-sm-3">
        <select class="form-control pay" id="pay_day[]" name="pay_day[]" multiple="multiple" >
            <option value="DAILY"
                <?php if (in_array("DAILY", $_POST['pay_day'])) echo selected; ?>
                > DAILY </option>
            <option value="WEEKLY"
                <?php if (in_array("WEEKLY", $_POST['pay_day'])) echo selected; ?>
                > WEEKLY </option>
            
            <option value="MONTH END"
                <?php if (in_array("MONTH END", $_POST['pay_day'])) echo selected; ?>
                > MONTH END </option>
           
            <option value="1ST"
                <?php if (in_array("1ST", $_POST['pay_day'])) echo selected; ?>
                > 1&#x02E2;&#x1D40;   </option>
            <option value="2ND"
                <?php if (in_array("2ND", $_POST['pay_day'])) echo selected; ?>
                > 2&#x1D3A;&#x1D30;  </option>
            <option value="3RD"
                <?php if (in_array("3RD", $_POST['pay_day'])) echo selected; ?>
                > 3&#x1D3F;&#x1D30;  </option>
            <option value="4TH"
                <?php if (in_array("4TH", $_POST['pay_day'])) echo selected; ?>
                > 4&#x1D40;&#x1D34; </option>
            <option value="5TH"
                <?php if (in_array("5TH", $_POST['pay_day'])) echo selected; ?>
                > 5&#x1D40;&#x1D34; </option>
            <option value="6TH"
                <?php if (in_array("6TH", $_POST['pay_day'])) echo selected; ?>
                > 6&#x1D40;&#x1D34; </option>
            <option value="7TH"
                <?php if (in_array("7TH", $_POST['pay_day'])) echo selected; ?>
                > 7&#x1D40;&#x1D34; </option>
            <option value="8TH"
                <?php if (in_array("8TH", $_POST['pay_day'])) echo selected; ?>  
                > 8&#x1D40;&#x1D34; </option>
            <option value="9TH"
                <?php if (in_array("9TH", $_POST['pay_day'])) echo selected; ?>
                > 9&#x1D40;&#x1D34; </option>
            <option value="10TH"
                <?php if (in_array("10TH", $_POST['pay_day'])) echo selected; ?>
                > 10&#x1D40;&#x1D34; </option>
            <option value="11TH"
                <?php if (in_array("11TH", $_POST['pay_day'])) echo selected; ?>
                > 11&#x1D40;&#x1D34; </option>
            <option value="12TH"
                <?php if (in_array("12TH", $_POST['pay_day'])) echo selected; ?>
                > 12&#x1D40;&#x1D34; </option>
            <option value="13TH"
                <?php if (in_array("13TH", $_POST['pay_day'])) echo selected; ?>
                > 13&#x1D40;&#x1D34;</option>
            <option value="14TH"
                <?php if (in_array("14TH", $_POST['pay_day']))echo selected; ?>
                > 14&#x1D40;&#x1D34; </option>
            <option value="15TH"
                <?php if (in_array("15TH", $_POST['pay_day'])) echo selected; ?>
                > 15&#x1D40;&#x1D34; </option>
            <option value="16TH"
                <?php if (in_array("16TH", $_POST['pay_day'])) echo selected; ?>
                > 16&#x1D40;&#x1D34; </option>
            <option value="17TH"
                <?php if (in_array("17TH", $_POST['pay_day'])) echo selected; ?>
                > 17&#x1D40;&#x1D34; </option>
            <option value="18TH"
                <?php if (in_array("18TH", $_POST['pay_day'])) echo selected; ?>
                > 18&#x1D40;&#x1D34; </option>
            <option value="19TH"
                <?php if (in_array("19TH", $_POST['pay_day'])) echo selected; ?>
                > 19&#x1D40;&#x1D34; </option>
            <option value="20TH"
                <?php if (in_array("20TH", $_POST['pay_day'])) echo selected; ?>
                > 20&#x1D40;&#x1D34; </option>
            <option value="21ST"
                <?php if (in_array("21ST", $_POST['pay_day'])) echo selected; ?>
                > 21&#x02E2;&#x1D40; </option>
            <option value="22nd"
                <?php if (in_array("22ND", $_POST['pay_day'])) echo selected; ?>
                > 22&#x1D3A;&#x1D30; </option>
            <option value="23RD"
                <?php if (in_array("23RD", $_POST['pay_day'])) echo selected; ?>
                > 23&#x1D3F;&#x1D30; </option>
            <option value="24TH"
                <?php if (in_array("24TH", $_POST['pay_day'])) echo selected; ?>
                > 24&#x1D40;&#x1D34; </option>
            <option value="25TH"
                <?php if(in_array("25TH", $_POST['pay_day'])) echo selected; ?>
                > 25&#x1D40;&#x1D34; </option>
            <option value="26TH"
                <?php if (in_array("26TH", $_POST['pay_day'])) echo selected; ?>
                > 26&#x1D40;&#x1D34; </option>
            <option value="27TH"
                <?php if (in_array("27TH", $_POST['pay_day'])) echo selected; ?>
                > 27&#x1D40;&#x1D34; </option>
            <option value="28TH"
                <?php if (in_array("28TH", $_POST['pay_day'])) echo selected; ?>
                > 28&#x1D40;&#x1D34; </option>
            <option value="29TH"
                <?php if (in_array("29TH", $_POST['pay_day'])) echo selected; ?>
                > 29&#x1D40;&#x1D34; </option>
            <option value="30TH"
                <?php if (in_array("30TH", $_POST['pay_day'])) echo selected; ?>
                > 30&#x1D40;&#x1D34; </option>
            <option value="31st"
                <?php if (in_array("31st", $_POST['pay_day'])) echo selected; ?>
                > 31&#x02E2;&#x1D40; </option>
        </select>
    </div>
</div>
<div class="form-group">
    <label class="control-label col-sm-3" for="loan_amount">Other Incoming Funds</label>
    <div class="col-sm-3">
        <input type="text" 
            
            class="form-control" id="other_incoming_funds" 
            placeholder="Other Incoming Funds" name="other_incoming_funds" 
            value="<?php 
                echo $_POST['other_incoming_funds'] ?>"    
            >
    </div>
</div>

    <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Immediate Superior Name</label>
        <div class="col-sm-3">
            <input type="text" 
                onkeypress="textOnly(event,this.value)"
                class="form-control" id="direct_superior" 
                placeholder="Immediate Superior Name" name="direct_superior" 
                value="<?php 
                    echo $_POST['direct_superior'] ?>"
                >
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span>Immediate Superior’s Contact No</label>
        <div class="col-sm-3 input-group">
            <input type="number" 
                onkeypress="restrictMinusPlus(event);" 
                class="form-control" id="employee_phone" 
                placeholder="Immediate Superior’s Contact No" name="employee_phone"
                value="<?php 
                    echo $_POST['employee_phone'] ?>"
                >
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span>
        I am still under employment and did not tender a resignation from the above mentioned job.
        </label>
        <div class="col-sm-3 input-group">
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="question" name="question" value="Yes" <?php if ($_POST['question'] == 'Yes') echo checked; ?> >
                <span>Yes</span> 
            </div>
            <!-- Default checked -->
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="question" name="question" value="No" <?php if ($_POST['question'] == 'No') echo checked; ?> >
                <span>No</span>
            </div>
        </div>
    </div>
      <h2> Loan Request </h2>
    <?php 

    if ($_POST['edit_id_val'] != ''){ ?>
    <input type="hidden" id="edit_id" name="edit_id" value="<?php echo $_POST['edit_id_val']; ?>" />
    <input type="hidden" id="id" name="id" value="<?php echo $_POST['borrower_id']; ?>" />
    <?php } ?>
    <input type="hidden" name="borrower_name" id="borrower_name" value="<?php echo $borrower_name; ?>" />
    <!--<input type="hidden" name="uid" id="uid"  value="<?php echo $uid; ?>" >-->
    
     <div class="form-group">
        <label class="control-label col-sm-3" for="purpose_of_loan"> <span class="required"> * </span>Date </label>
        
         <div class="col-sm-3">          
             <input type="text" name="date" id="date" readonly="true" class="datepicker form-control" value="<?php echo $_POST['date_val'] ? $_POST['date_val'] :$current_date;?>" data-format="<?php echo $jquery_format; ?>"/>
        </div>
    </div>
 
    <!-- <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount"> <span class="required"> * </span> Loan Amount</label>
        <div class="col-sm-3 input-group">
            <span class="input-group-addon">$</span>
            <input type="text" class="form-control currency" 
                data-number-to-fixed="2"
                onkeypress="restrictMinusPlus(event);"
                id="amount" 
                placeholder="Loan Amount" name="amount" value="<?php echo $amount_val; ?>">
        </div>
    </div>

    <div class="form-group">
        <label class="control-label col-sm-3" for="purpose_of_loan"> <span class="required"> * </span>Loan Duration </label>
        <div class="col-sm-3">          
            <?php echo $loan_duration; ?>
        </div>
    </div> -->

    <div class="form-group">
        <label class="control-label col-sm-3" for="purpose_of_loan"> <span class="required"> * </span>Purpose Of Loan</label>
        <div class="col-sm-3">          
            <?php echo $purpose; ?>
        </div>
    </div>

   

    <div class="form-group">
        <label class="control-label col-sm-3" for="purpose_of_loan"> 
        Please elaborate if you have selected "Others" above
        </label>
        <div class="col-sm-3">
            <input type="textbox" name="purpose_others" id="purpose_others" class="form-control" 
            placeholder="Purpose - Others" value="<?php echo $_POST['purpose_others']; ?>" />
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="purpose_of_loan"> <span class="required"> * </span>
        Any Bankruptcy / Pending Writ of Summons / Lawsuits?
        </label>
        <div class="col-sm-24">
            <span style='display:flex;'>
            <input type="radio" id="bankrupt" name="bankrupt" <?php 
                            if ($_POST['bankrupt'] == 'No')
                            echo 'checked="true"';
                            else
                            echo ''; ?> value="No" > No </input> &nbsp; &nbsp;
            <input type="radio" id="bankrupt" name="bankrupt" <?php 
                            if ($_POST['bankrupt'] == 'Yes')
                            echo 'checked="true"';
                            else
                            echo ''; ?> value="Yes" > Yes </input> &nbsp; &nbsp;
            &nbsp; &nbsp; - Details &nbsp; &nbsp; </input><input style="width: 200px" type="textbox" placeholder="Details" name="bankrupt_details" id="bankrupt_details" class="form-control" 
            value="<?php echo $_POST['bankrupt_details'] ?>" 
             />
            </span>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="purpose_of_loan"> <span class="required"> * </span>
        Have you ever been convicted of a crime before?
        </label>
        <div class="col-sm-24">
            <span style='display:flex;'>
            <input type="radio" id="crime" name="crime" <?php 
                            if ($_POST['crime'] == 'No')
                            echo 'checked="true"';
                            else
                            echo ''; ?> value="No" > No </input> &nbsp; &nbsp;
            <input type="radio" id="crime" name="crime" <?php 
                            if ($_POST['crime'] == 'Yes')
                            echo 'checked="true"';
                            else
                            echo ''; ?> value="Yes" > Yes </input> 
             &nbsp; &nbsp; - Details &nbsp; &nbsp;<input style="width: 200px" type="textbox" placeholder="Details" name="crime_details" id="crime_details" class="form-control" 
             value="<?php echo $_POST['crime_details'] ?>" />
            </span>
        </div>
    </div>  

     <h2> Oustanding loan from other licensed moneylender </h2>
    <!--<div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span> Any outstanding Credit Card / Personal Loans with bank</label>
        <div class="col-sm-3">
            <!-- Default unchecked 
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="outstanding_credit" name="outstanding_credit" value="Yes" <?php if ($_POST['outstanding_credit'] == 'Yes') echo checked; ?> >
                <span>Yes</span> 
            </div>
            <!-- Default checked 
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="outstanding_credit" name="outstanding_credit" value="No" <?php if ($_POST['outstanding_credit'] == 'No') echo checked; ?> >
                <span>No</span>
            </div>
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1">Current Total Monthly Repayment Amount </label>
        <div class="col-sm-3">
            <input type="number" class="form-control" id="total_repayment_amount" 
                placeholder="Total Monthly Repayment Amount" name="total_repayment_amount"
                value="<?php 
                    echo $_POST['total_repayment_amount'] ?>"
                >
        </div>
    </div> -->
    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span>Oustanding loan from other licensed moneylender ?</label>
        <div class="col-sm-3">
            <!-- Default unchecked -->
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="outstanding_loan" name="outstanding_loan" value="Yes" <?php if ($_POST['outstanding_loan'] == 'Yes') echo checked; ?> >
                <span>Yes</span> 
            </div>
            <!-- Default checked -->
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="outstanding_loan" name="outstanding_loan" value="No" <?php if ($_POST['outstanding_loan'] == 'No') echo checked; ?> >
                <span>No</span>
            </div>
        </div>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th> </th>
                <!--<th>Loan Date</th> -->
                <th>Name Of Moneylender</th>
                <th>Loan Amount</th>
                <!--<th>Payment Term</th>
                <th>Outstanding Loan (Remaining)</th> -->
            </tr>
        </thead>
        <tbody>
            <?php for($i = 1; $i <= 5; $i++) { ?>
            <tr>
                <td> <?php echo $i; ?> </td>
               <!-- <td> <input type="text"  placeholder="Loan Date" class="form-control" name="fi_loandate[]" value="<?php echo $_POST['fi_loandate'][$i-1]; ?>" /> </td> -->
                <td><input type="text" placeholder=" Name of the Moneylender" class="form-control" name="fi_moneylender[]" value="<?php echo $_POST['fi_moneylender'][$i-1]; ?>" </td>
                <td><input type="text"  placeholder="Loan Amount" class="form-control" name="fi_loanamount[]" value="<?php echo $_POST['fi_loanamount'][$i-1]; ?>"</td>
                <!--<td>
                    <div class="form-group">
                        <div class="col-sm-10">
                            <!-- Default unchecked 
                            <div class="custom-control custom-radio">
                                <input type="radio" class="custom-control-input" 
                                    id="<?php echo 'paymode'.$i; ?>" name="<?php echo 'paymode'.$i; ?>" value="Weekly"  <?php if ($_POST['paymode'.$i] == 'Weekly') echo checked; ?> >
                                <span>Weekly</span>
                            </div>
                            <!-- Default checked 
                            <div class="custom-control custom-radio">
                                <input type="radio" class="custom-control-input" id="<?php echo 'paymode'.$i; ?>" name="<?php echo 'paymode'.$i; ?>" value="Bi-weekly" 
                                    <?php if ($_POST['paymode'.$i] == 'Bi-weekly') echo checked; ?>
                                    >
                                <span>Bi-weekly</span>
                            </div>
                            <!-- Default checked 
                            <div class="custom-control custom-radio">
                                <input type="radio" class="custom-control-input" id="<?php echo 'paymode'.$i; ?>" name="<?php echo 'paymode'.$i; ?>" value="Monthly" 
                                    <?php if ($_POST['paymode'.$i] == 'Monthly') echo checked; ?>
                                    >
                                <span>Monthly</span>
                            </div>
                        </div>
                    </div>
                </td>
                <td><input type="text" placeholder="Outstanding Loan" class="form-control" name="fi_outloan[]" value="<?php echo $_POST['fi_outloan'][$i-1]; ?>"</td> -->
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <span> *Please inform the loan officer if you have more than 5 outstanding loans. </span>
        

        
        <div id="nok_id">
            <div class="form-group">
                <label class="control-label col-sm-3" for="name"><span class="required"> * </span> Next of Kin / Guarantor's Particulars </label>
                 <div class="col-sm-3 input-group">      
                    <?php echo $next_of_kin; ?>
                </div>
            </div>


          <div class="form-group">
            <label class="control-label col-sm-3" for="name"><span class="required"> * </span> Name (as in NRIC ) </label>
           

            <div class="col-sm-3 input-group">      
              <input type="text" 
              
              class="form-control" id="nok_name" 
              placeholder="Name (as in NRIC )" name="nok_name" value="<?php echo $_POST['nok_name']; ?>">
            </div>
          </div>

           <div class="form-group">
            <label class="control-label col-sm-3" for="fin_no"> NRIC / FIN No. </label>
           

            <div class="col-sm-3 input-group">      
              <input type="text" 
              
              class="form-control" id="nok_uid" 
              placeholder="NRIC / FIN No." name="nok_uid" value="<?php echo $_POST['nok_uid']; ?>">
            </div>
          </div>

           <div class="form-group">
            <label class="control-label col-sm-3" for="name"> Nationality </label>
           

            <div class="col-sm-3 input-group">      
              <?php echo $countries_2; ?>
              </div>
          </div>

           <div class="form-group">

            <label class="control-label col-sm-3" for="phone_no1">Date of Birth</label>
           
            <div class="col-sm-3 input-group">
             


              <input type="text" readonly="true" placeholder="Date of Birth" name="nok_dob" id="nok_dob" class="form-control datepicker" data-format="<?php echo $jquery_format; ?>" value="<?php echo $_POST['nok_dob']; ?>"/>

              </div>
          </div>

          <div class="form-group">
            <label class="control-label col-sm-3" for="phone_no1"> Marital Status</label>
            <div class="col-sm-2">
              <!-- Default unchecked -->
              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_marital_status" name="nok_marital_status" value="Single" <?php if($_POST['nok_marital_status'] == 'Single') echo 'checked' ?> >
                <span>Single</span>
              </div>

              <!-- Default checked -->
              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_marital_status" name="nok_marital_status" value="Married" <?php if($_POST['nok_marital_status'] == 'Married') echo 'checked' ?> >
                <span>Married</span>
              </div>

               <!-- Default checked -->
              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_marital_status" name="nok_marital_status" value="Divorced" <?php if($_POST['nok_marital_status'] == 'Divorced') echo 'checked' ?>>
                <span>Divorced</span>
              </div>

              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_marital_status" name="nok_marital_status" value="Widowed" <?php if($_POST['nok_marital_status'] == 'Widowed') echo 'checked' ?> >
                <span>Widowed</span>
              </div>

            </div>
          </div>
         
          <div class="form-group">
            <label class="control-label col-sm-3" for="loan_amount">Postal / Zip Code</label>
            <div class="col-sm-2">
              <input type="text" class="form-control" id="nok_postal" 
              placeholder="Postal / Zip Code" name="nok_postal"
              value="<?php echo $_POST['nok_postal']; ?>"
           
              >
              <!-- <span>Postal / Zip Code</span> -->
            </div>
            <div class="col-sm-3">
              <input type="button" name="nok_posearch" class="btn btn-primary" 
              value="PO Search" onclick="nok_residence_postalClick()"/>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Residential Address</label>
            <div class="col-sm-6">
              <input type="text" class="form-control" id="nok_block_address" 
              placeholder="Block" name="nok_block_address" value="<?php echo $_POST['nok_block_address']; ?>">
              <!-- <span>Block</span> -->
            </div>
          </div>

         
          <div class="form-group">
            <label class="control-label col-sm-3" for="loan_amount">Unit Number #</label>
            <div class="col-sm-2">
              <input type="text" class="form-control" id="nok_unit_address_1" 
              placeholder="Floor Level" name="nok_unit_address_1"
              value="<?php echo $_POST['nok_unit_address_1']; ?>"
            >             
            </div>
            
            <div class="col-sm-2">
              <input type="text" class="form-control" id="nok_unit_address_2" 
              placeholder="Unit Number" name="nok_unit_address_2"
              value="<?php echo $_POST['nok_unit_address_2']; ?>"
            >
             
            </div>
          </div>

          

          <div class="form-group">
            <label class="control-label col-sm-3" for="phone_no1">Residential Status</label>
            <div class="col-sm-3">
              <!-- Default unchecked -->
              <div class="custom-control custom-radio">
                <input type="radio" class="custom-control-input" id="nok_residential_status" name="nok_residential_status" value="Owned" <?php if($_POST['nok_residential_status'] == 'Owned') echo 'checked' ?> >
                <span>Owned</span>
              </div>

              <!-- Default checked -->
              <div class="custom-control custom-radio">
                <input type="radio" class="custom-control-input" id="nok_residential_status" name="nok_residential_status" value="Parents" <?php if($_POST['nok_residential_status'] == 'Parents') echo 'checked' ?> >
                <span>Parents</span>
              </div>

               <!-- Default checked -->
              <div class="custom-control custom-radio">
                <input type="radio" class="custom-control-input" id="nok_residential_status" name="nok_residential_status" value="Rented" <?php if($_POST['nok_residential_status'] == 'Rented') echo 'checked' ?> >
                <span>Rented</span>
              </div>
              <div class="custom-control custom-radio">
                    <input type="radio" class="residential-type-input" id="nok_residential_status" name="nok_residential_status" value="Other" <?php 
                    if($_POST['nok_residential_status_other'] != '') echo 'checked' ?> >
                    <input type="text" placeholder="Other"  name="nok_residential_status_other" id="nok_residential_status_other" value="<?php echo $_POST['nok_residential_status_other'] ?>" />

                    <input type="hidden" name="hid_nok_residential_status" id="hid_nok_residential_status" value="<?php echo $_POST['hid_nok_residential_status'] ?>" />

                </div>
              
            </div> 
          
          </div>

           <div class="form-group">
            <label class="control-label col-sm-3" for="phone_no1">Residential Type</label>
            <div class="col-sm-6">
              <!-- Default unchecked -->

                <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_residential_type" name="nok_residential_type" value="HDBPRS"  <?php if($_POST['nok_residential_type'] == 'HDBPRS') echo 'checked' ?> >
                <span>HDB Public Rental Scheme</span>
              </div>

              <!-- Default checked -->
              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_residential_type" name="nok_residential_type" value="NOTOWNPP" <?php if($_POST['nok_residential_type'] == 'NOTOWNPP') echo 'checked' ?> >
                <span>Does not own any property</span>
              </div>


              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_residential_type" name="nok_residential_type" value="OWNHDB1R"  <?php if($_POST['nok_residential_type'] == 'OWNHDB1R') echo 'checked' ?> >
                <span>HDB 1-Room</span>
              </div>

              <!-- Default checked -->
              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_residential_type" name="nok_residential_type" value="OWNHDB2R" <?php if($_POST['nok_residential_type'] == 'OWNHDB2R') echo 'checked' ?> >
                <span>HDB 2-Room</span>
              </div>

               <!-- Default checked -->
              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_residential_type" name="nok_residential_type" value="OWNHDB3R" <?php if($_POST['nok_residential_type'] == 'OWNHDB3R') echo 'checked' ?> >
                <span>HDB 3-Room</span>
              </div>

              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_residential_type" name="nok_residential_type" value="OWNHDB4R"  <?php if($_POST['nok_residential_type'] == 'OWNHDB4R') echo 'checked' ?> >
                <span>HDB 4-Room</span>
              </div>

              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_residential_type" name="nok_residential_type" value="OWNHDB5R"  <?php if($_POST['nok_residential_type'] == 'OWNHDB5R') echo 'checked' ?> >
                <span>HDB 5-Room</span>
              </div>

              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_residential_type" name="nok_residential_type" value="Executive" <?php if($_POST['nok_residential_type'] == 'Executive') echo 'checked' ?> >
                <span>Executive</span>
              </div>

              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_residential_type" name="nok_residential_type" value="Condominium" <?php if($_POST['nok_residential_type'] == 'Condominium') echo 'checked' ?> >
                <span>Condominium</span>
              </div>
              
              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_residential_type" name="nok_residential_type" value="Dormitory" <?php if($_POST['nok_residential_type'] == 'Dormitory') echo 'checked' ?> >
                <span>Dormitory</span>
              </div>

              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_residential_type" name="nok_residential_type" value="OWNLNDED" <?php if($_POST['nok_residential_type'] == 'OWNLNDED') echo 'checked' ?> >
                <span>Landed</span>
              </div>
            </div> 
          
          </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span>Relationship with Applicant</label>
        <div class="col-sm-4">
            <!-- Default unchecked -->
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_relation" name="nok_relation" value="Roommate" <?php if($_POST['nok_relation']  == 'Roommate') echo 'checked' ?> >
                <span>Roommate</span>
            </div>
            <!-- Default checked -->
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_relation" name="nok_relation" value="Spouse" <?php if($_POST['nok_relation'] == 'Spouse') echo 'checked' ?> >
                <span>Spouse</span>
            </div>
            <!-- Default checked -->
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_relation" name="nok_relation" value="Parents" <?php if($_POST['nok_relation'] == 'Parents') echo 'checked' ?> >
                <span>Parents</span>
            </div>
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_relation" name="nok_relation" value="Siblings" <?php if($_POST['nok_relation'] == 'Siblings') echo 'checked' ?> >
                <span>Siblings</span>
            </div>
           <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok_relation" name="nok_relation" value="Other" <?php if($_POST['nok_relation'] == 'Other') echo 'checked' ?> >
                <input type="text" placeholder="Other"  name="other_reason_1" id="other_reason_1" value="<?php echo $_POST['other_reason_1'] ?>" /> </div>
        </div>
    </div>

    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"> Email </label>
        <div class="col-sm-3 input-group">
            <input type="text" 
                class="form-control" id="nok_email" 
                placeholder="Email" name="nok_email" value="<?php echo $_POST['nok_email']; ?>">
        </div>
    </div>

    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span> Mobile No </label>
        <div class="col-sm-3 input-group">
            <input type="number" 
                
                class="form-control" id="nok_sms_phone"  placeholder="Mobile No" name="nok_sms_phone" value="<?php echo $_POST['nok_sms_phone']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1">Home No</label>
        <div class="col-sm-3 input-group">
            <input type="number" 
                
                class="form-control" id="nok_home_phone" 
                placeholder="Home No" name="nok_home_phone" value="<?php echo $_POST['nok_home_phone']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1">Office No</label>
        <div class="col-sm-3 input-group">
            <input type="number" 
                
                class="form-control" id="nok_work_phone" 
                placeholder="Office No" name="nok_work_phone" value="<?php echo $_POST['nok_work_phone']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount">Job Status</label>
        <div class="col-sm-3">
            <?php echo $nok_job_status; ?>
        </div>    
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount">Occupation</label>
        <div class="col-sm-2">
            <input type="text" class="form-control" id="nok_occupation" 
                placeholder="Occupation" name="nok_occupation" 
                value="<?php 
                    echo $_POST['nok_occupation'] ?>"
                >
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount">Company Name</label>
        <div class="col-sm-2">
            <input type="text" class="form-control" id="nok_company" 
                placeholder="Company Name" name="nok_company" 
                value="<?php 
                    echo $_POST['nok_company'] ?>"
                >
        </div>
    </div>
    <!--<div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Company's Address</label>
        <div class="col-sm-2">
            <input type="text" class="form-control" id="nok_company_address" 
                placeholder="Complany's address" name="nok_company_address" 
                value="<?php 
                    echo $_POST['nok_company_address'] ?>"
                >
        </div>
    </div> -->

            <div class="form-group">
            <label class="control-label col-sm-3" for="loan_amount">Postal / Zip Code</label>
            <div class="col-sm-2">
              <input type="text" class="form-control" id="nok_company_postal" 
              placeholder="Postal / Zip Code" name="nok_company_postal"
              value="<?php echo $_POST['nok_company_postal']; ?>"
           
              >
              <!-- <span>Postal / Zip Code</span> -->
            </div>
            <div class="col-sm-3">
              <input type="button" name="nok_company_posearch" class="btn btn-primary" 
              value="PO Search" onclick="nok_company_residence_postalClick()"/>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-sm-3" for="loan_amount">Company Address</label>
            <div class="col-sm-6">
              <input type="text" class="form-control" id="nok_company_block_address" 
              placeholder="Block" name="nok_company_block_address" value="<?php echo $_POST['nok_company_block_address']; ?>">
              <!-- <span>Block</span> -->
            </div>
          </div>

         
          <div class="form-group">
            <label class="control-label col-sm-3" for="loan_amount">Unit Number #</label>
            <div class="col-sm-2">
              <input type="text" class="form-control" id="nok_company_unit_address_1" 
              placeholder="Floor Level" name="nok_company_unit_address_1"
              value="<?php echo $_POST['nok_company_unit_address_1']; ?>"
            >

            </div>
            <div class="col-sm-2">
              <input type="text" class="form-control" id="nok_company_unit_address_2" 
              placeholder="Unit Number" name="nok_company_unit_address_2"
              value="<?php echo $_POST['nok_company_unit_address_2']; ?>"
            >

            </div>
          </div>

      </div>

    <div class="form-group">
        <label class="control-label col-sm-3" for="name"> </label>
         <div class="col-sm-3 input-group">      
            <input type="button" class="btn btn-primary" value="ADD NOK 2" onclick="addnokclick()">  </input>
        </div>
    </div>
     <div id="nok_id2">
            <div class="form-group">
                <label class="control-label col-sm-3" for="name"> <span class="required"> * </span> Next of Kin / Guarantor's Particulars </label>
                 <div class="col-sm-3 input-group">      
                    <?php echo $next_of_kin2; ?>
                </div>
            </div>


          <div class="form-group">
            <label class="control-label col-sm-3" for="name"> <span class="required"> * </span> Name (as in NRIC ) </label>
           

            <div class="col-sm-3 input-group">      
              <input type="text" 
              
              class="form-control" id="nok2_name" 
              placeholder="Name (as in NRIC )" name="nok2_name" value="<?php echo $_POST['nok2_name']; ?>">
            </div>
          </div>

           <div class="form-group">
            <label class="control-label col-sm-3" for="fin_no"> NRIC / FIN No. </label>
           

            <div class="col-sm-3 input-group">      
              <input type="text" 
              
              class="form-control" id="nok2_uid" 
              placeholder="NRIC / FIN No." name="nok2_uid" value="<?php echo $_POST['nok2_uid']; ?>">
            </div>
          </div>

           <div class="form-group">
            <label class="control-label col-sm-3" for="name"> Nationality </label>
           

            <div class="col-sm-3 input-group">      
              <?php echo $countries_3; ?>
              </div>
          </div>

           <div class="form-group">

            <label class="control-label col-sm-3" for="phone_no1">Date of Birth</label>
           
            <div class="col-sm-3 input-group">
             
              <input type="text" readonly="true" placeholder="Date of Birth" name="nok2_dob" id="nok2_dob" class="form-control datepicker" data-format="<?php echo $jquery_format; ?>" value="<?php echo $_POST['nok2_dob']; ?>"/>

              </div>
          </div>

          <div class="form-group">
            <label class="control-label col-sm-3" for="phone_no1"> Marital Status</label>
            <div class="col-sm-2">
              <!-- Default unchecked -->
              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_marital_status" name="nok2_marital_status" value="Single" <?php if($_POST['nok2_marital_status'] == 'Single') echo 'checked' ?> >
                <span>Single</span>
              </div>

              <!-- Default checked -->
              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_marital_status" name="nok2_marital_status" value="Married" <?php if($_POST['nok2_marital_status'] == 'Married') echo 'checked' ?> >
                <span>Married</span>
              </div>

               <!-- Default checked -->
              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_marital_status" name="nok2_marital_status" value="Divorced" <?php if($_POST['nok2_marital_status'] == 'Divorced') echo 'checked' ?>>
                <span>Divorced</span>
              </div>

              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_marital_status" name="nok2_marital_status" value="Widowed" <?php if($_POST['nok2_marital_status'] == 'Widowed') echo 'checked' ?> >
                <span>Widowed</span>
              </div>

            </div>
          </div>
         
          <div class="form-group">
            <label class="control-label col-sm-3" for="loan_amount">Postal / Zip Code</label>
            <div class="col-sm-2">
              <input type="text" class="form-control" id="nok2_postal" 
              placeholder="Postal / Zip Code" name="nok2_postal"
              value="<?php echo $_POST['nok2_postal']; ?>"
           
              >
              <!-- <span>Postal / Zip Code</span> -->
            </div>
            <div class="col-sm-3">
              <input type="button" name="nok2_posearch" id="nok2_posearch" class="btn btn-primary" 
              value="PO Search" onclick="nok2_residence_postalClick()"/>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-sm-3" for="loan_amount"> <span class="required">*</span>Residential Address</label>
            <div class="col-sm-6">
              <input type="text" class="form-control" id="nok2_block_address" 
              placeholder="Block" name="nok2_block_address" value="<?php echo $_POST['nok2_block_address']; ?>">
              <!-- <span>Block</span> -->
            </div>
          </div>

         
          <div class="form-group">
            <label class="control-label col-sm-3" for="loan_amount">Unit Number #</label>
            <div class="col-sm-2">
              <input type="text" class="form-control" id="nok2_unit_address_1" 
              placeholder="Floor Level" name="nok2_unit_address_1"
              value="<?php echo $_POST['nok2_unit_address_1']; ?>"
            >
              
            </div>
            <div class="col-sm-2">
              <input type="text" class="form-control" id="nok2_unit_address_2" 
              placeholder="Unit Number" name="nok2_unit_address_2"
              value="<?php echo $_POST['nok2_unit_address_2']; ?>"
            >
              
            </div>
          </div>

          

          <div class="form-group">
            <label class="control-label col-sm-3" for="phone_no1">Residential Status</label>
            <div class="col-sm-3">
              <!-- Default unchecked -->
                <div class="custom-control custom-radio">
                    <input type="radio" class="custom-control-input" id="nok2_residential_status" name="nok2_residential_status" value="Owned" <?php if($_POST['nok2_residential_status'] == 'Owned') echo 'checked' ?> >
                    <span>Owned</span>
                </div>

                <!-- Default checked -->
                <div class="custom-control custom-radio">
                    <input type="radio" class="custom-control-input" id="nok2_residential_status" name="nok2_residential_status" value="Parents" <?php if($_POST['nok2_residential_status'] == 'Parents') echo 'checked' ?> >
                    <span>Parents</span>
                </div>

               <!-- Default checked -->
                <div class="custom-control custom-radio">
                    <input type="radio" class="custom-control-input" id="nok2_residential_status" name="nok2_residential_status" value="Rented" <?php if($_POST['nok2_residential_status'] == 'Rented') echo 'checked' ?> >
                    <span>Rented</span>
                </div>

                <div class="custom-control custom-radio">
                    <input type="radio" class="residential-type-input" id="nok2_residential_status" name="nok2_residential_status" value="Other" <?php 
                    if($_POST['nok2_residential_status'] != '') echo 'checked' ?> >
                    <input type="text" placeholder="Other"  name="nok2_residential_status_other" id="nok2_residential_status_other" value="<?php echo $_POST['nok2_residential_status_other'] ?>" />

                    <input type="hidden" name="hid_nok2_residential_status" id="hid_nok2_residential_status" value="<?php echo $_POST['hid_nok2_residential_status'] ?>" />
                </div>
            </div> 
          
          </div>

           <div class="form-group">
            <label class="control-label col-sm-3" for="phone_no1">Residential Type</label>
            <div class="col-sm-6">
              <!-- Default unchecked -->

              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_residential_type" name="nok2_residential_type" value="HDBPRS"  <?php if($_POST['nok2_residential_type'] == 'HDBPRS') echo 'checked' ?> >
                <span>HDB Public Rental Scheme</span>
              </div>

              <!-- Default checked -->
              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_residential_type" name="nok2_residential_type" value="NOTOWNPP" <?php if($_POST['nok2_residential_type'] == 'NOTOWNPP') echo 'checked' ?> >
                <span>Does not own any property</span>
              </div>


              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_residential_type" name="nok2_residential_type" value="OWNHDB1R"  <?php if($_POST['nok2_residential_type'] == 'OWNHDB1R') echo 'checked' ?> >
                <span>HDB 1-Room</span>
              </div>

              <!-- Default checked -->
              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_residential_type" name="nok2_residential_type" value="OWNHDB2R" <?php if($_POST['nok2_residential_type'] == 'OWNHDB2R') echo 'checked' ?> >
                <span>HDB 2-Room</span>
              </div>

               <!-- Default checked -->
              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_residential_type" name="nok2_residential_type" value="OWNHDB3R" <?php if($_POST['nok2_residential_type'] == 'OWNHDB3R') echo 'checked' ?> >
                <span>HDB 3-Room</span>
              </div>

              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_residential_type" name="nok2_residential_type" value="OWNHDB4R"  <?php if($_POST['nok2_residential_type'] == 'OWNHDB4R') echo 'checked' ?> >
                <span>HDB 4-Room</span>
              </div>

              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_residential_type" name="nok2_residential_type" value="OWNHDB5R"  <?php if($_POST['nok2_residential_type'] == 'OWNHDB5R') echo 'checked' ?> >
                <span>HDB 5-Room</span>
              </div>

              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_residential_type" name="nok2_residential_type" value="Executive" <?php if($_POST['nok2_residential_type'] == 'Executive') echo 'checked' ?> >
                <span>Executive</span>
              </div>

              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_residential_type" name="nok2_residential_type" value="Condominium" <?php if($_POST['nok2_residential_type'] == 'Condominium') echo 'checked' ?> >
                <span>Condominium</span>
              </div>
              
              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_residential_type" name="nok2_residential_type" value="Dormitory" <?php if($_POST['nok2_residential_type'] == 'Dormitory') echo 'checked' ?> >
                <span>Dormitory</span>
              </div>

              <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_residential_type" name="nok2_residential_type" value="OWNLNDED" <?php if($_POST['nok2_residential_type'] == 'OWNLNDED') echo 'checked' ?> >
                <span>Landed</span>
              </div>
            </div> 
          
          </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span>Relationship with Applicant</label>
        <div class="col-sm-4">
            <!-- Default unchecked -->
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_relation" name="nok2_relation" value="Roommate" <?php if($_POST['nok2_relation']  == 'Roommate') echo 'checked' ?> >
                <span>Roommate</span>
            </div>
            <!-- Default checked -->
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_relation" name="nok2_relation" value="Spouse" <?php if($_POST['nok2_relation'] == 'Spouse') echo 'checked' ?> >
                <span>Spouse</span>
            </div>
            <!-- Default checked -->
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_relation" name="nok2_relation" value="Parents" <?php if($_POST['nok2_relation'] == 'Parents') echo 'checked' ?> >
                <span>Parents</span>
            </div>
            <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_relation" name="nok2_relation" value="Siblings" <?php if($_POST['nok2_relation'] == 'Siblings') echo 'checked' ?> >
                <span>Siblings</span>
            </div>
           <div class="custom-control custom-radio">
                <input type="radio" class="residential-type-input" id="nok2_relation" name="nok2_relation" value="Other" <?php if($_POST['nok2_relation'] == 'Nok2_Relation_Other') echo 'checked' ?> >
                <input type="text" placeholder="Other"  name="nok2_other_reason_1" id="nok2_other_reason_1" value="<?php echo $_POST['nok2_other_reason_1'] ?>" /> 

                 <input type="hidden" name="hid_nok2_relation" id="hid_nok2_relation" value="<?php echo $_POST['hid_nok2_relation'] ?>" /> 
            </div>
        </div>
    </div>

    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"> Email </label>
        <div class="col-sm-3 input-group">
            <input type="text" 
                class="form-control" id="nok2_email" 
                placeholder="Email" name="nok2_email" value="<?php echo $_POST['nok2_email']; ?>">
        </div>
    </div>

    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"> <span class="required"> * </span> Mobile No </label>
        <div class="col-sm-3 input-group">
            <input type="number" 
                
                class="form-control" id="nok2_sms_phone"  placeholder="Mobile No" name="nok2_sms_phone" value="<?php echo $_POST['nok2_sms_phone']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1">Home No</label>
        <div class="col-sm-3 input-group">
            <input type="number" 
                
                class="form-control" id="nok2_home_phone" 
                placeholder="Home No" name="nok2_home_phone" value="<?php echo $_POST['nok2_home_phone']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1">Office No</label>
        <div class="col-sm-3 input-group">
            <input type="number" 
                
                class="form-control" id="nok2_work_phone" 
                placeholder="Office No" name="nok2_work_phone" value="<?php echo $_POST['nok2_work_phone']; ?>">
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount">Job Status</label>
        <div class="col-sm-3">
            <?php echo $nok_job_status2; ?>
        </div>    
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount">Occupation</label>
        <div class="col-sm-2">
            <input type="text" class="form-control" id="nok2_occupation" 
                placeholder="Occupation" name="nok2_occupation" 
                value="<?php 
                    echo $_POST['nok2_occupation'] ?>"
                >
        </div>
    </div>
    <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount">Company Name</label>
        <div class="col-sm-2">
            <input type="text" class="form-control" id="nok2_company" 
                placeholder="Company Name" name="nok2_company" 
                value="<?php 
                    echo $_POST['nok2_company'] ?>"
                >
        </div>
    </div>
    <!--<div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Company's Address</label>
        <div class="col-sm-2">
            <input type="text" class="form-control" id="nok_company_address" 
                placeholder="Complany's address" name="nok_company_address" 
                value="<?php 
                    echo $_POST['nok_company_address'] ?>"
                >
        </div>
    </div> -->

            <div class="form-group">
            <label class="control-label col-sm-3" for="loan_amount">Postal / Zip Code</label>
            <div class="col-sm-2">
              <input type="text" class="form-control" id="nok2_company_postal" 
              placeholder="Postal / Zip Code" name="nok2_company_postal"
              value="<?php echo $_POST['nok2_company_postal']; ?>"
           
              >
              <!-- <span>Postal / Zip Code</span> -->
            </div>
            <div class="col-sm-3">
              <input type="button" name="nok2_company_posearch" id="nok2_company_posearch" class="btn btn-primary" 
              value="PO Search" onclick="nok2_company_residence_postalClick()"/>
            </div>
          </div>
          <div class="form-group">
            <label class="control-label col-sm-3" for="loan_amount">Company Address</label>
            <div class="col-sm-6">
              <input type="text" class="form-control" id="nok2_company_block_address" 
              placeholder="Block" name="nok2_company_block_address" value="<?php echo $_POST['nok2_company_block_address']; ?>">
              <!-- <span>Block</span> -->
            </div>
          </div>

         
          <div class="form-group">
            <label class="control-label col-sm-3" for="loan_amount">Unit Number</label>
            <div class="col-sm-2">
              <input type="text" class="form-control" id="nok2_company_unit_address_1" 
              placeholder="Floor Level" name="nok2_company_unit_address_1"
              value="<?php echo $_POST['nok2_company_unit_address_1']; ?>"
            >
              
            </div>
            <div class="col-sm-2">
              <input type="text" class="form-control" id="nok2_company_unit_address_2" 
              placeholder="Unit Number" name="nok2_company_unit_address_2"
              value="<?php echo $_POST['nok2_company_unit_address_2']; ?>"
            >
              
            </div>
          </div>

      </div>

    
   

    <h2> Half Yearly Statement and Repayment Receipt </h2>
    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"> <span class="required"> * </span> To be sent via: </label>
        <div class="col-sm-3 input-group">
           <?php echo $statement_receipt_sent_to; ?>
        </div>
    </div>

    <?php if (!isset($_GET['borrower_id'])) { ?>

    <h2> How did you get to know A1 Credit SG Pte Ltd? (Required for New Customers Only)  </h2>
    <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"></label>
        <div class="col-sm-24 input-group">
            <?php echo $customer_source; ?>

            
        </div>
    </div>
    <?php } ?>

    
    <h2> Customer Due Diligence </h2>
    <table>
    
        <tr>
            <td width="64">
                <p> <input type="radio" class="residential-type-input" id="customer_due1" name="customer_due1" value="Yes" <?php if ($_POST['customer_due1'] == 'Yes') echo checked; ?> >
                <span>Yes</span></p>
            </td>
            <td width="71">
                <p><input type="radio" class="residential-type-input" id="customer_due1" name="customer_due1" value="No" <?php if ($_POST['customer_due1'] == 'No') echo checked; ?> >
                <span>No</span></p>
            </td>
            <td width="530">
                <span class="required"> * </span><span>Is there any other individual or company that will benefit from the loan?</span>
            </td>
        </tr>
        <tr>
            <td width="64">
                <p> <input type="radio" class="residential-type-input" id="customer_due2" name="customer_due2" value="Yes" <?php if ($_POST['customer_due2'] == 'Yes') echo checked; ?> >
                <span>Yes</span></p>
            </td>
            <td width="71">
                <p><input type="radio" class="residential-type-input" id="customer_due2" name="customer_due2" value="No" <?php if ($_POST['customer_due2'] == 'No') echo checked; ?> >
                <span>No</span></p>
            </td>
            <td width="530">
                 <span class="required"> * </span><span>Are you a politically-exposed person?</span>
            </td>
        </tr>
        <tr>
            <td width="64">
                <p> <input type="radio" class="residential-type-input" id="customer_due3" name="customer_due3" value="Yes" <?php if ($_POST['customer_due3'] == 'Yes') echo checked; ?> >
                <span>Yes</span></p>
            </td>
            <td width="71">
                <p><input type="radio" class="residential-type-input" id="customer_due3" name="customer_due3" value="No" <?php if ($_POST['customer_due3'] == 'No') echo checked; ?> >
                <span>No</span></p>
            </td>
            <td width="530">
                <span class="required"> * </span><span>Have you ever applied any loans from unlicensed moneylenders?</span>
            </td>
        </tr>
        <tr>
            <td width="64">
                <p> <input type="radio" class="residential-type-input" id="customer_due4" name="customer_due4" value="Yes" <?php if ($_POST['customer_due4'] == 'Yes') echo checked; ?> >
                <span>Yes</span></p>
            </td>
            <td width="71">
                <p><input type="radio" class="residential-type-input" id="customer_due4" name="customer_due4" value="No" <?php if ($_POST['customer_due4'] == 'No') echo checked; ?> >
                <span>No</span></p>
            </td>
            <td width="530">
                <span class="required"> * </span><span>Do you have any bad debt / default / restructured payment history with other licensed moneylenders?</span>
            </td>
        </tr>
    
    </table>

    <h2> Information to Applicant </h2>
    <div class="form-group">        
        <div class="col-sm-24 input-group">
           <p style="text-align: justify;"> 1) It is our duty to disclose upfront to the applicant all the terms & conditions of the loan, including interest rates, late interest and late fees, in a language that the applicant understands. </p>
           <p style="text-align: justify;"> 2) Applicants should make full use of this information to decide whether to accept the loan. </p>
           <p style="text-align: justify;"> 3) We always seek co-operation from applicants to prevent any inconvenience caused to them. </p>
           <p style="text-align: justify;"> 4) Please note that any overdue payment/s will be listed in Credit Bureau's records and these maybe assessed by financial institutions and other approving credit companies. </p>
        </div>
    </div>

     <div class="form-group">        
        <div class="col-sm-24 input-group">
            <p style="text-align: justify;"> * This application does not construe or imply an approval for your loan. The company reserves the right to reject the application or vary
            the terms of the loan granted, at our sole discretion and without giving you any reason for doing so. In the event that this application is not
            approved, you consent to us retaining all your documents submitted by you. We will process your application and get back to you as soon
            as possible. </p>
        </div>
    </div>

    <div class="form-group">
        <div style="text-align: center;">
            <input type="submit" name="submit" class="btn btn-default" 
                value="Send Application Now"/>
        </div>
    </div>
    </form>
</div>
     
</body>

<script type="text/javascript">

$('#amount').keypress(function (e) 
{
    var regex = new RegExp("^[a-zA-Z-]+$");
    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
    if (!regex.test(str)) {
        return true;
    }

    e.preventDefault();
    return false;
});  

$('#monthly_income').keypress(function (e) 
{
    var regex = new RegExp("^[a-zA-Z-]+$");
    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
    if (!regex.test(str)) {
        return true;
    }

    e.preventDefault();
    return false;
});  

$('#annual_income').keypress(function (e) 
{
    var regex = new RegExp("^[a-zA-Z-]+$");
    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);

    if (!regex.test(str)) {
        return true;
    }

    e.preventDefault();
    return false;
}); 

$('.bonus-on').select2({

});

$('.pay').select2({

});

function textOnly(e,values) 
{
    var key = e.keyCode ? e.keyCode : e.which;

    if (key != null) {
        if ((key > 64 && key < 91) || (key> 96 && key< 123) || key== 8 || key== 32 ) {
            console.log("here",key);
        }else {
            e.preventDefault();
        }
    }
}

function checkfirstdigit()
{
    console.log("value");
    var first_digit = $('#phone_no_1').val().charAt(0);

    if (first_digit == '8' || first_digit=='9') {

    } else {
        alert("Invalid Phone Number First digit should be 8 or 9.");
        $('#phone_no_1').val('');
        //document.getElementById("phone_no_1").focus();
    }
}

function checkfirstdigitnok()
{
    console.log("value");
    var first_digit = $('#nok_contact').val().charAt(0);

    if (first_digit == '8' || first_digit=='9') {

    } else {
        alert("Invalid Phone Number First digit should be 8 or 9.");
        $('#nok_contact').val('');
        //document.getElementById("phone_no_1").focus();
    }
}



function restrictMinus(e) 
{
    var inputKeyCode = e.keyCode ? e.keyCode : e.which;

    if (inputKeyCode != null) {
        if (inputKeyCode == 45 ) e.preventDefault();
    }

}

function restrictMinusPlus(e) 
{
    var inputKeyCode = e.keyCode ? e.keyCode : e.which;

    if (inputKeyCode != null) {
        if (inputKeyCode == 45 ) e.preventDefault();
    }

}

function nok2_residence_postalClick()
{
    var postalCode = document.getElementById('nok2_postal').value;
    inject_borrower_address(postalCode,5);

}

function nok_residence_postalClick()
{
    var postalCode = document.getElementById('nok_postal').value;
    inject_borrower_address(postalCode,2);

}

function company_residence_postalClick()
{
    var postalCode = document.getElementById('company_postal').value;
    inject_borrower_address(postalCode,3);

}

function nok2_company_residence_postalClick()
{
    var postalCode = document.getElementById('nok2_company_postal').value;
    inject_borrower_address(postalCode,6);

}

function nok_company_residence_postalClick()
{
    var postalCode = document.getElementById('nok_company_postal').value;
    inject_borrower_address(postalCode,4);

}

function residence_postalClick() 
{
    var postalCode = document.getElementById('pincode').value;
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
                $("#block_address").val(data.address);
            }
            if ($group == 2) {
                $("#nok_block_address").val(data.address);
            }
            if ($group == 3) {
                $("#company_block_address").val(data.address);
            }
            if ($group == 4) {
                $("#nok_company_block_address").val(data.address);
            }

            if ($group == 5) {
                $("#nok2_block_address").val(data.address);
            }

            if ($group == 6) {
                $("#nok2_company_block_address").val(data.address);
            }
        }
    }, "json");
}

function addnokclick() {
    $('#nok_id2').toggle();
}

$("#country_id").attr("class",'form-control');
$("#country_id_2").attr("class",'form-control');
$("#purpose").attr("class",'form-control');
$("#next_of_kin").attr("class",'form-control');
$("#customer_source").attr("class",'form-control');
$('#education_level').attr('class','form-control');
$('#job_status').attr('class','form-control');
$('#loan_duration').attr('class','form-control');
$('#nok_job_status').attr('class','form-control');
$('#nok_id2').hide();
$("#next_of_kin2").attr("class",'form-control');
$("#country_id_3").attr("class",'form-control');
$('#nok_job_status2').attr('class','form-control');
$('#statement_receipt_sent_to').attr('class','form-control');



$(".datepicker").each(function(){
    $(this).datepicker({
        dateFormat: 'dd-mm-yy' , 
        changeMonth: true,
        changeYear: true, 
        yearRange: "-80:+10", 
    });
});



$("#next_of_kin").change(function() {
        if ($('option:selected', this).text() == "Next of Kin" ) {
            $('#nok_uid').attr('disabled','disabled');
            $('#nok_uid').val('N/A');
        } else {
            $('#nok_uid').removeAttr('disabled');
            $('#nok_uid').val('');
        }
});

$("#next_of_kin2").change(function() {
        if ($('option:selected', this).text() == "Next of Kin" ) {
            $('#nok2_uid').attr('disabled','disabled');
            $('#nok2_uid').val('N/A');
        } else {
            $('#nok2_uid').removeAttr('disabled');
            $('#nok2_uid').val('');
        }
});

if ($('#next_of_kin option:selected').text() == "Next of Kin") {
 $('#nok_uid').attr('disabled','disabled');
            $('#nok_uid').val('N/A');
        } else {
            $('#nok_uid').removeAttr('disabled');
            //$('#nok_uid').val('');
        }


if ($('#next_of_kin2 option:selected').text() == "Next of Kin") {
 $('#nok2_uid').attr('disabled','disabled');
            $('#nok2_uid').val('N/A');
        } else {
            $('#nok2_uid').removeAttr('disabled');
            //$('#nok2_uid').val('');
        }


/*$(".custom-control-input").change(function() {
    var id = $(this).attr('id');
    var value = $(this).attr('value');

    if($(this).attr('id') == 'residential_status') {
        if($(this).attr('value') != 'Other')
        {
            $("#hid_residential_status").val('');
        }

    } else if($(this).attr('id') == 'nok_residential_status') {
        if($(this).attr('value') != 'Other')
        {
            $("#hid_nok_residential_status").val('');
        }
    } else {
        if($(this).attr('value') != 'Other')
        {
            $("#hid_nok2_residential_status").val('');
        }
    }
});*/

//$('#dob').datepicker({ dateFormat: 'dd-mm-yy' }).val();


//residential-type-input

</script>
</html>