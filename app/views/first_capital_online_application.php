<?php 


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

if(isset($_REQUEST['edit_id']) && $_REQUEST['edit_id']!=''){
  $edit_id_val = $_REQUEST['edit_id'];



  $rs = $this->db->query("SELECT * FROM online_applications_first_capital WHERE id = $edit_id_val");
    if(mysqli_num_rows($rs) == 1) 
    {
      $u_record = mysqli_fetch_array($rs);
      
      $date=date_create($u_record['date']);
      $date_val= date_format($date,"d-m-Y");

      //$amount_val = $u_record['amount'];
      $borrower_id = $u_record['borrower_id'];
      $fi_valule =  stripcslashes($u_record['financial_information'] );

      $rs1 = $this->db->query("SELECT * FROM first_capital_borrowers WHERE id = '$borrower_id'");
      
      if(mysqli_num_rows($rs1) == 1) 
      {
        $u_record = mysqli_fetch_array($rs1);
        
        $sql = "SELECT name FROM borrowers WHERE uid = '". $u_record['uid'] ."'";
    
          $borrower_name = $this->db->get_first($sql);

          $remove[] = "'";

        $uid = str_replace( $remove, "", $u_record['uid'] );


         $amount_val = $u_record['amount'];
         $_POST['annual_income'] =  $u_record['annual_income'];
         // $u_record['name'],
         $_POST['direct_superior'] = $u_record['direct_superior'];
         $_POST['position_occupation'] =  $u_record['position_occupation'];
         $_POST['pay_day'] =  unserialize($u_record['pay_day']);
         $_POST['bonus'] =  $u_record['bonus'];
         $_POST['bonus_on'] =  unserialize($u_record['bonus_on']);
         
         $_POST['employee_phone'] = $u_record['employee_phone'];
          $_POST['monthly_income'] =  $u_record['monthly_income'];
         $_POST['nok_name'] = $u_record['nok_name'];
         $nok_relationship_1 = $u_record['nok_relation'];
         $_POST['nok_contact'] = $u_record['nok_contact'];
         $_POST['nok_name_2'] = $u_record['nok_name_2'];
         $nok_relationship_2 = $u_record['nok_relation_2'];
         $_POST['nok_contact_2'] = $u_record['nok_contact_2'];
         $_POST['no_of_children'] = $u_record['no_of_children'];
         $marital_status = $u_record['marital_status'];
         $residential_type = $u_record['residential_type'];
         $residential_status = $u_record['residential_status'];
         $_POST['block_address'] = $u_record['block_address'];
         $_POST['street_address'] = $u_record['street_address'];
         $_POST['unit_address'] = $u_record['unit_address'];
         $_POST['postal'] = $u_record['postal'];
         $_POST['phone_no_1'] = $u_record['phone_no_1'];
         $_POST['phone_no_1_type'] = $u_record['phone_no_1_type'];
          $_POST['phone_no_2'] = $u_record['phone_no_2'];
          $_POST['phone_no_2_type'] =$u_record['phone_no_2_type'];
          $purpose = $u_record['purpose'];
          $_POST['employee_year'] = $u_record['employee_year'];
          $_POST['employee_month'] =$u_record['employee_month'];
          
          $_POST['outstanding_credit'] = $u_record['outstanding_credit'];
          $_POST['total_repayment_amount'] =$u_record['total_repayment_amount'];

          $_POST['other_reason_1'] = $u_record['other_reason_1'];
          $_POST['other_reason_2'] =$u_record['other_reason_2'];
          $_POST['outstanding_loan'] =$u_record['outstanding_loan'];

          $_POST['nok_occupation'] =$u_record['nok_occupation'];
          $_POST['nok_occupation2'] =$u_record['nok_occupation2'];


      }

      
    }
$fi_val =unserialize($fi_valule);


$_POST['fi_loandate'] = $fi_val['loandate'];
$_POST['fi_moneylender'] = $fi_val['moneylender'];
$_POST['fi_loanamount'] = $fi_val['loanamount'];

$_POST['fi_outloan'] = $fi_val['outstanding_loan'];
$_POST['paymode1'] = $fi_val['paymode'][0];
$_POST['paymode2'] = $fi_val['paymode'][1];
$_POST['paymode3'] = $fi_val['paymode'][2];
$_POST['paymode4'] = $fi_val['paymode'][3];
$_POST['paymode5'] = $fi_val['paymode'][4];
$_POST['paymode6'] = $fi_val['paymode'][5];
$_POST['paymode7'] = $fi_val['paymode'][6];
$_POST['paymode8'] = $fi_val['paymode'][7];






}

if(isset($_REQUEST['id']) && $_REQUEST['id']!=''){
  $id_passed = $_REQUEST['id'];

   /*$sql = "SELECT * FROM online_applications_advance_cash WHERE borrower_id = 
    (Select id from advance_cash_borrowers where uid=$id_passed)  order by id desc limit 1";*/
    $sql = "SELECT name FROM borrowers WHERE uid = ".$id_passed;
    
    $borrower_name = $this->db->get_first($sql);

    $remove[] = "'";

$uid = str_replace( $remove, "", $id_passed );

    //$borrower1_uid = $id_passed;
  

/*
  $rs = $this->db->query($sql);
    
  


    if(mysqli_num_rows($rs) == 1) 
    {

      $u_record = mysqli_fetch_array($rs);
     

       $no_of_children = $u_record['no_of_children'];
    
      
      $emp_type_val = $u_record['employment_type'];
      $date=date_create($u_record['date']);
      $date_val= date_format($date,"d-m-Y");

      
     
      if (!isset($_POST['amount'])) {
          $amount_val = $u_record['amount'];
      }else{
          $amount_val = $_POST['amount'];
      }



      $bankrupt =  $u_record['bankrupt'];
      $litigation = $u_record['litigation'];
      $political = $u_record['political'];
      $individual = $u_record['individual'];

      $customer_source_val = $u_record['customer_source'];
      $reloan_val = $u_record['reloan'];

      $no_of_children = $u_record['no_of_children'];
      $borrower_image = $u_record['borrower_image'];

      $references_val =  stripcslashes($u_record['references_val'] );
      $fi_valule =  stripcslashes($u_record['financial_information'] );

      

      $date=date_create($u_record['card_expiry_date']);
      $borrower1_card_expiry_date= date_format($date,"d-m-Y");

      $borrower_id = $u_record['borrower_uid'];
       
      $emp_type_val = $u_record['employment_type'];

      
      //$headoffice_postal_code = $u_record['headoffice_postal_code'];
      $siteoffice_postal_code = $u_record['siteoffice_postal_code'];

      if ($_POST['handphone1'] == 1 || $_POST['handphone1']==0){

      }else{
         $_POST['handphone1'] =  $u_record['hand_phone1_scheme'];
      }

      if ($_POST['handphone2'] == 1 || $_POST['handphone2']==0){

      }else{
         $_POST['handphone2'] =  $u_record['hand_phone2_scheme'];
      }
     
      $site_phone_no =  $u_record['site_phone'];
      $employment_years =  $u_record['employment_years'];
      $employment_month = $u_record['employment_month'];
      $surety1_employment_years =  $u_record['surety1_employment_years'];
      $surety1_employment_month = $u_record['surety1_employment_months'];
      $os_credit_cards = $u_record['os_credit_cards'];
      $os_banks =  $u_record['os_banks'];
      $total_repayment_amount = $u_record['total_repayment_amount'];
      $surety_id = $u_record['surety_id'];
      $surety1_card_expiry_date = $u_record['surety_card_expiry_date'];

      $surety1_postal_code2 = $u_record['surety1_postal_code2'];

      $surety1_site_postal_code = $u_record['surety1_site_postal_code'];

      $surety1_dependants = $u_record['surety1_dependants'];
      $borrower1_residential_type_val = $u_record['borrower1_residential_type'];

      $borrower1_DID = $u_record['borrower1_DID'];
      $surety1_DID = $u_record['surety1_DID'];
      $agent_id = $u_record['agent_id'];

      $agent_id_selection = $agent_id;
      $sql = "SELECT * FROM advance_cash_borrowers WHERE uid = '$borrower_id'";

      $rs1 = $this->db->query($sql);
      
      if(mysqli_num_rows($rs1) == 1) 
      {
        $u_record = mysqli_fetch_array($rs1);

        $annual_income = $u_record['annual_income'];
        
        $uid_val = $u_record['uid'];
        $borrower1_bonus = $u_record['bonus'];
        
        if (!isset($_POST['borrower1_bonus'])) {
          $borrower1_bonus = $u_record['bonus'];
        }else{
          $borrower1_bonus = $_POST['borrower1_bonus'];
        }
        
        if (!isset($_POST['borrower1_purpose'])) {
          $borrower1_purpose = $u_record['borrower1_purpose'];
        }else{
          $borrower1_purpose = $_POST['borrower1_purpose'];
        }

        if (!isset($_POST['marital_status'])) {
          $marital_status = $u_record['marital_status'];
        }else{
          $marital_status = $_POST['marital_status'];
        }


        if (!isset($_POST['residential_type'])) {
            $residential_type = $u_record['residential_type'];
        }else{
          $residential_type = $_POST['residential_type'];
        }

        if (!isset($_POST['residential_status'])) {
            $residential_status = $u_record['home_status'];
        }else{
          $residential_status = $_POST['residential_status'];
        }
        

         $monthly_income = $u_record['monthly_income'];
         $annual_income = $u_record['annual_income'];


        $date=date_create($u_record['dob']);
        $borrower1_dob_val= date_format($date,"d-m-Y");
        $bonus_date=date_create($u_record['bonus_date']);
        $borrower1_bonus_date_val = date_format($bonus_date,"d-m-Y");
        $borrower1_site_postal = $u_record['site_postal'];
        $borrower1_business_pincode = $_POST['business_pincode'];
        $borrower1_position_occupation = $u_record['position_occupation'];
        $borrower1_direct_superior = $u_record['direct_superior'];

      } 

     
    }
$ref_val =unserialize($references_val);
$fi_val = unserialize($fi_valule);

$_POST['reference_name'] = $ref_val['Yeaname'];
$_POST['reference_contact'] = $ref_val['contact'];
$_POST['reference_relation'] = $ref_val['relation'];
$_POST['reference_relation_1'] = $ref_val['reference_relation_1'];
$_POST['reference_relation_2'] = $ref_val['reference_relation_2'];

$_POST['fi_loandate'] = $fi_val['loandate'];
$_POST['fi_moneylender'] = $fi_val['moneylender'];
$_POST['fi_loanamount'] = $fi_val['loanamount'];
$_POST['fi_paymode'] = $fi_val['paymode'];
$_POST['fi_outloan'] = $fi_val['outstanding_loan'];
 
 */
      



 
}
//print_r($_POST['handphone1']);
//exit;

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
  .required {color: #a00;}

  .datepicker table tr td.today, .datepicker table tr td.today.disabled, .datepicker table tr td.today.disabled:hover, .datepicker table tr td.today:hover {
  background: #009efb;
  color: #000; }

  select{
    color:black;
  }

.datepicker td, .datepicker th {
  padding: 5px 10px; }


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
    <h2> Loan Application Form </h2>
    <form class="form-horizontal" method="POST" autocomplete="off">

      <?php if ($edit_id_val != ''){ ?>
          <input type="hidden" id="edit_id" name="edit_id" value="<?php echo $edit_id_val ?>" />

          <input type="hidden" id="id" name="id" value="<?php echo $borrower_id ?>" />
          

        <?php } ?>

      <input type="hidden" name="name" id="name" value="<?php echo $borrower_name; ?>" />
      <input type="hidden" name="uid" id="uid" 
      value="<?php echo $uid; ?>" >

      <div class="form-group">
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
        <label class="control-label col-sm-3" for="purpose_of_loan"> <span class="required"> * </span>Purpose Of Loan</label>
        <div class="col-sm-3">          
          <input type="text" class="form-control"
          onkeypress="textOnly(event,this.value)" placeholder="Purpose Of Loan" 
          name="purpose" id="purpose" value="<?php echo $purpose; ?>">
        </div>
      </div>
      <h2> Personal Details </h2>
      <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span>Phone Number 1</label>
       <!-- <div class="col-sm-2">
          <input type="number" 
          onkeypress="restrictMinus(event);"
           class="form-control" id="area_code_1" 
          placeholder="Area Code" name="area_code_1"
          value="<?php //echo $_POST['area_code_1']; ?>"
          >

        </div>  -->

        <div class="col-sm-3 input-group">
         
          <input type="number" 
          onkeypress="restrictMinusPlus(event);"
          class="form-control" id="phone_no_1" onblur="checkfirstdigit()"
          placeholder="Phone Number 1" name="phone_no_1" value="<?php echo $_POST['phone_no_1']; ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span>Postpaid/Prepaid</label>
        <div class="col-sm-2">
          <!-- Default unchecked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="custom-control-input" id="phone_no_1_type" name="phone_no_1_type" value="postpaid" <?php if ($_POST['phone_no_1_type'] =='postpaid') echo checked; ?> >
            <span>Postpaid</span>
          </div>

          <!-- Default checked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="custom-control-input" id="phone_no_1_type" name="phone_no_1_type" value="prepaid" <?php if ($_POST['phone_no_1_type'] =='prepaid') echo checked; ?>  >
            <span>Prepaid</span>
          </div>
          
        </div> 
      
      </div>

      <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1">Phone Number 2</label>
        <!--<div class="col-sm-2">
         <input type="number" 
          onkeypress="restrictMinus(event);"
          class="form-control" id="area_code2" 
          placeholder="Area Code" name="area_code2" value="<?php //echo $_POST['area_code2']; ?>"> 
          
        </div> -->

        <div class="col-sm-3 input-group">
          
          <input type="number" 
          onkeypress="restrictMinusPlus(event);"
          
          class="form-control" id="phone_no_2" 
          placeholder="Phone Number 2" name="phone_no_2" value="<?php echo $_POST['phone_no_2']; ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1">Postpaid/Prepaid</label>
        <div class="col-sm-2">
          <!-- Default unchecked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="custom-control-input" id="phone_no_2_type" name="phone_no_2_type" value="postpaid" <?php if ($_POST['phone_no_2_type'] =='postpaid') echo checked; ?> >
            <span>Postpaid</span>
          </div>

          <!-- Default checked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="custom-control-input" id="phone_no_2_type" name="phone_no_2_type" value="prepaid" <?php if ($_POST['phone_no_2_type'] == 'prepaid') echo checked; ?> >
            <span>Prepaid</span>
          </div>
          
        </div> 
      
      </div>
      <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount">Postal / Zip Code</label>
        <div class="col-sm-2">
          <input type="text" class="form-control" id="postal" 
          placeholder="Postal / Zip Code" name="postal"
          value="<?php echo $_POST['postal']; ?>"
       
          >
          <!-- <span>Postal / Zip Code</span> -->
        </div>
        <div class="col-sm-3">
          <input type="button" name="posearch" class="btn btn-primary" 
          value="PO Search" onclick="residence_postalClick()"/>
        </div>
      </div>
      <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Home Address</label>
        <div class="col-sm-6">
          <input type="text" class="form-control" id="block_address" 
          placeholder="Block" name="block_address" value="<?php echo $_POST['block_address']; ?>">
          <!-- <span>Block</span> -->
        </div>
      </div>

      <!-- <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount">Street Address</label>
        <div class="col-sm-6">
          <input type="text"  class="form-control" id="street_address" 
          placeholder="Street Address" name="street_address" 
          value="<?php //echo $_POST['street_address']; ?>"
          >
          
        </div>
      </div> -->

      <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount">Unit Number</label>
        <div class="col-sm-3">
          <input type="text" class="form-control" id="unit_address" 
          placeholder="Unit Number" name="unit_address"
          value="<?php echo $_POST['unit_address']; ?>"
        >
          <!-- <span>Unit Number</span> -->
        </div>
      </div>

      

      <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span>Residential Status</label>
        <div class="col-sm-2">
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
            <input type="radio" class="custom-control-input" id="residential_status" name="residential_status" value="Rental" <?php if($residential_status == 'Rental') echo 'checked' ?> >
            <span>Rental</span>
          </div>
          
        </div> 
      
      </div>

       <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span>Residential Type</label>
        <div class="col-sm-6">
          <!-- Default unchecked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="defaultUnchecked" name="residential_type" value="HDB 1-Room"  <?php if($residential_type == 'HDB 1-Room') echo 'checked' ?> >
            <span>HDB 1-Room</span>
          </div>

          <!-- Default checked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="defaultChecked" name="residential_type" value="HDB 2-Room" <?php if($residential_type == 'HDB 2-Room') echo 'checked' ?> >
            <span>HDB 2-Room</span>
          </div>

           <!-- Default checked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="defaultChecked" name="residential_type" value="HDB 3-Room" <?php if($residential_type == 'HDB 3-Room') echo 'checked' ?> >
            <span>HDB 3-Room</span>
          </div>

          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="defaultChecked" name="residential_type" value="HDB 4-Room"  <?php if($residential_type == 'HDB 4-Room') echo 'checked' ?> >
            <span>HDB 4-Room</span>
          </div>

          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="defaultChecked" name="residential_type" value="HDB 5-Room"  <?php if($residential_type == 'HDB 5-Room') echo 'checked' ?> >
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
            <input type="radio" class="residential-type-input" id="defaultChecked" name="residential_type" value="Landed" <?php if($residential_type == 'Landed') echo 'checked' ?> >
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
        <label class="control-label col-sm-3" for="loan_amount">Number Of Children</label>
        <div class="col-sm-3">
          <input type="number" 
            onkeypress="restrictMinus(event);"
           class="form-control" id="no_of_children" 
          placeholder="Number Of Children" name="no_of_children"
          value="<?php echo $_POST['no_of_children']; ?>" 
          >
        </div>
      </div>
      <h2> Next Of Kin </h2>
      <span> If you are married, details must be Spouse/Child/Parent </span> <br/>
      <span> For Single/Divorce, details must be Parent/Sibling </span>
      <div class="form-group">
        <label class="control-label col-sm-3" for="name"><span class="required"> * </span>Name</label>
        <div class="col-sm-3">          
          <input type="text" class="form-control" id="input-field" 
          placeholder="Name" name="nok_name" id="nok_name"
          value="<?php echo $_POST['nok_name']; ?>" 
          onkeypress="textOnly(event,this.value)">
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span>Relationship</label>
        <div class="col-sm-4">
          <!-- Default unchecked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="nok_relation" name="nok_relation" value="Roommate" <?php if($nok_relationship_1 == 'Roommate') echo 'checked' ?> >
            <span>Roommate</span>
          </div>

          <!-- Default checked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="nok_relation" name="nok_relation" value="Spouse" <?php if($nok_relationship_1 == 'Spouse') echo 'checked' ?> >
            <span>Spouse</span>
          </div>

           <!-- Default checked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="nok_relation" name="nok_relation" value="Parents" <?php if($nok_relationship_1 == 'Parents') echo 'checked' ?> >
            <span>Parents</span>
          </div>

          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="nok_relation" name="nok_relation" value="Siblings" <?php if($nok_relationship_1 == 'Siblings') echo 'checked' ?> >
            <span>Siblings</span>
          </div>

          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="nok_relation" name="nok_relation" value="Other" <?php if($nok_relationship_1 == 'Other') echo 'checked' ?> >
            <input type="text" placeholder="Other"  name="other_reason_1" id="other_reason_1" value="<?php echo $_POST['other_reason_1'] ?>" />​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​
          </div>

        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span>Local HP Number </label>
        <!-- <div class="col-sm-2">
          <input type="number" 
          onkeypress="restrictMinus(event);"
          class="form-control" id="nok_area_code_1" 
          placeholder="Area Code" name="nok_area_code_1">

        </div> -->

        <div class="col-sm-3 input-group">
                    <input type="number" 
          onkeypress="restrictMinusPlus(event);"
          class="form-control" id="nok_contact" onblur="checkfirstdigitnok()"
          placeholder="Local HP Number" name="nok_contact" value="<?php 
          echo $_POST['nok_contact'] ?>">
        </div>
        
      </div>

      <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1">Occupation </label>
        <!-- <div class="col-sm-2">
          <input type="number" 
          onkeypress="restrictMinus(event);"
          class="form-control" id="nok_area_code_1" 
          placeholder="Area Code" name="nok_area_code_1">

        </div> -->

        <div class="col-sm-3 input-group">
                    <input type="text" 
          onkeypress="restrictMinusPlus(event);"
          class="form-control" id="nok_occupation"  placeholder="Occupation" name="nok_occupation" value="<?php 
          echo $_POST['nok_occupation'] ?>">
        </div>
        
      </div>

      <div class="form-group">
        <label class="control-label col-sm-3" for="name">Name</label>
        <div class="col-sm-3">          
          <input type="text" class="form-control" id="input-field" 
          placeholder="Name" name="nok_name_2" id="nok_name_2"
          value="<?php 
          echo $_POST['nok_name_2'] ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1">Relationship</label>
        <div class="col-sm-6">
          <!-- Default unchecked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="nok_relation_2" name="nok_relation_2" value="Roommate"  <?php if($nok_relationship_2 == 'Roommate') echo 'checked' ?> >
            <span>Roommate</span>
          </div>

          <!-- Default checked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="nok_relation_2" name="nok_relation_2" value="Spouse" <?php if($nok_relationship_2 == 'Spouse') echo 'checked' ?> >
            <span>Spouse</span>
          </div>

           <!-- Default checked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="nok_relation_2" name="nok_relation_2" value="Parents" <?php if($nok_relationship_2 == 'Parents') echo 'checked' ?> >
            <span>Parents</span>
          </div>

          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="nok_relation_2" name="nok_relation_2" value="Siblings" <?php if($nok_relationship_2 == 'Siblings') echo 'checked' ?> >
            <span>Siblings</span>
          </div>

          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="nok_relation_2" name="nok_relation_2"  value="Other"  <?php if($nok_relationship_2 == 'Other') echo 'checked' ?>>
            <input type="text" placeholder="Other"  name="other_reason_2" id="other_reason_2" value="<?php echo $_POST['other_reason_2']; ?>" />​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​​
          </div>

        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1">Local/Foreign HP Number </label>
        <!-- <div class="col-sm-2">
          <input type="number" 
          onkeypress="restrictMinus(event);"
          class="form-control" id="area_code" 
          placeholder="Area Code" name="area_code">

        </div> -->

        <div class="col-sm-3 input-group">
          
          <input type="number" 
          onkeypress="restrictMinusPlus(event);"
          class="form-control" id="nok_contact_2" 
          placeholder="Local/Foreign HP Number" name="nok_contact_2" value="<?php 
          echo $_POST['nok_contact_2'] ?>">
        </div>
        
      </div>

       <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1">Occupation </label>
        <!-- <div class="col-sm-2">
          <input type="number" 
          onkeypress="restrictMinus(event);"
          class="form-control" id="nok_area_code_1" 
          placeholder="Area Code" name="nok_area_code_1">

        </div> -->

        <div class="col-sm-3 input-group">
                    <input type="text" 
          onkeypress="restrictMinusPlus(event);"
          class="form-control" id="nok_occupation2"  placeholder="Occupation" name="nok_occupation2" value="<?php 
          echo $_POST['nok_occupation2'] ?>">
        </div>
        
      </div>
      <h2> Employment Information </h2>
      <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Length of Employment</label>
        <div class="col-sm-2">
          <input type="number" class="form-control" id="employee_year" 
          placeholder="Year" name="employee_year" 
          value="<?php 
          echo $_POST['employee_year'] ?>"
          >
          
        </div>

        <div class="col-sm-2">
          <input type="number" class="form-control" id="employee_month" 
          placeholder="Month" name="employee_month" 
           
          value="<?php 
          echo $_POST['employee_month'] ?>"
          >
          
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Monthly income</label>
        <div class="col-sm-3">
          <input type="text" 
          onkeypress="restrictMinus(event);"
           class="form-control" id="monthly_income" 
          placeholder="Monthly income" name="monthly_income" 
           value="<?php 
          echo $_POST['monthly_income'] ?>"    
          >
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount">Annual income</label>
        <div class="col-sm-3">
          <input type="text" 
          onkeypress="restrictMinus(event);"
          class="form-control" id="annual_income" 
          placeholder="Annual income" name="annual_income"
          
           value="<?php 
          echo $_POST['annual_income'] ?>"
          >
          
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Payday's on</label>
        <div class="col-sm-3">
          <select class="form-control pay" id="pay_day[]" name="pay_day[]" multiple="multiple">
            <option value="0"
            <?php if (in_array("0", $_POST['pay_day'])) echo selected; ?>
            > 0 </option>
            <option value="1"
            <?php if (in_array("1", $_POST['pay_day'])) echo selected; ?>
            > 1 </option>
            <option value="2"
            <?php if (in_array("2", $_POST['pay_day'])) echo selected; ?>
            > 2 </option>
            <option value="3"
            <?php if (in_array("3", $_POST['pay_day'])) echo selected; ?>
            > 3 </option>
            <option value="4"
             <?php if (in_array("4", $_POST['pay_day'])) echo selected; ?>
            > 4 </option>
            <option value="5"
             <?php if (in_array("5", $_POST['pay_day'])) echo selected; ?>
            > 5 </option>
            <option value="6"
             <?php if (in_array("6", $_POST['pay_day'])) echo selected; ?>
            > 6 </option>
            <option value="7"
             <?php if (in_array("7", $_POST['pay_day'])) echo selected; ?>
            > 7 </option>
              <option value="8"
             <?php if (in_array("8", $_POST['pay_day'])) echo selected; ?>  
            > 8 </option>
            <option value="9"
             <?php if (in_array("9", $_POST['pay_day'])) echo selected; ?>
            > 9 </option>
            <option value="10"
             <?php if (in_array("10", $_POST['pay_day'])) echo selected; ?>
            > 10 </option>
            <option value="11"
             <?php if (in_array("11", $_POST['pay_day'])) echo selected; ?>
            > 11 </option>
            <option value="12"
             <?php if (in_array("12", $_POST['pay_day'])) echo selected; ?>
            > 12 </option>
            <option value="13"
             <?php if (in_array("13", $_POST['pay_day'])) echo selected; ?>
            > 13 </option>
            <option value="14"
             <?php if (in_array("14", $_POST['pay_day']))echo selected; ?>
            > 14 </option>
            <option value="15"
             <?php if (in_array("15", $_POST['pay_day'])) echo selected; ?>
            > 15 </option>
            <option value="16"
             <?php if (in_array("16", $_POST['pay_day'])) echo selected; ?>
            > 16 </option>
            <option value="17"
             <?php if (in_array("17", $_POST['pay_day'])) echo selected; ?>
            > 17 </option>
            <option value="18"
             <?php if (in_array("18", $_POST['pay_day'])) echo selected; ?>
            > 18 </option>
            <option value="19"
             <?php if (in_array("19", $_POST['pay_day'])) echo selected; ?>
            > 19 </option>
            <option value="20"
             <?php if (in_array("20", $_POST['pay_day'])) echo selected; ?>
            > 20 </option>
            <option value="21"
             <?php if (in_array("21", $_POST['pay_day'])) echo selected; ?>
            > 21 </option>
            <option value="22"
             <?php if (in_array("22", $_POST['pay_day'])) echo selected; ?>
            > 22 </option>
            <option value="23"
             <?php if (in_array("23", $_POST['pay_day'])) echo selected; ?>
            > 23 </option>
            <option value="24"
             <?php if (in_array("24", $_POST['pay_day'])) echo selected; ?>
            > 24 </option>
            <option value="25"
             <?php if(in_array("25", $_POST['pay_day'])) echo selected; ?>
            > 25 </option>
            <option value="26"
             <?php if (in_array("26", $_POST['pay_day'])) echo selected; ?>
            > 26 </option>
            <option value="27"
             <?php if (in_array("27", $_POST['pay_day'])) echo selected; ?>
            > 27 </option>
            <option value="28"
             <?php if (in_array("28", $_POST['pay_day'])) echo selected; ?>
            > 28 </option>
            <option value="29"
             <?php if (in_array("29", $_POST['pay_day'])) echo selected; ?>
            > 29 </option>
            <option value="30"
             <?php if (in_array("30", $_POST['pay_day'])) echo selected; ?>
            > 30 </option>
            <option value="31"
             <?php if (in_array("31", $_POST['pay_day'])) echo selected; ?>
            > 31 </option>
          </select>
          
        </div>
      </div>

       <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span>Bonus/AWS?</label>
        <div class="col-sm-3">
          <!-- Default unchecked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="bonus" name="bonus" value="1" <?php if ($_POST['bonus'] == '1') echo checked; ?> >
            <span>Yes</span> 
          </div>

          <!-- Default checked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="bonus" name="bonus" value="2" <?php if ($_POST['bonus'] == '2') echo checked; ?> >
            <span>No</span>
          </div>

        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount">Bonus/AWS On?</label>
        <div class="col-sm-3">
          <select class="form-control bonus-on" id="bonus_on[]" name="bonus_on[]" size="13" multiple="multiple" >
             
            

            
            <option value="0" <?php if (in_array("0", $_POST['bonus_on'])) echo selected; ?> > Unknown </option>
            <option value="January" <?php if (in_array("January", $_POST['bonus_on']))  echo selected; ?> > January </option>
            <option value="February"
            <?php if  (in_array("February", $_POST['bonus_on']))   echo selected; ?>

            > February </option>
            <option value="March"
            <?php if  (in_array("March", $_POST['bonus_on']))  echo selected; ?>
            > March </option>
            <option value="April"
            <?php if  (in_array("April", $_POST['bonus_on']))  echo selected; ?>
            > April </option>
            <option value="May"
            <?php if  (in_array("May", $_POST['bonus_on']))  echo selected; ?>
            > May </option>
            <option value="June"
            <?php if (in_array("June", $_POST['bonus_on']))  echo selected; ?>
            > June </option>
            <option value="July"
            <?php if (in_array("July", $_POST['bonus_on']))  echo selected; ?>
            > July </option>
            <option value="August"
            <?php if (in_array("August", $_POST['bonus_on']))  echo selected; ?>
            > August </option>
            <option value="September"
            <?php if (in_array("September", $_POST['bonus_on']))  echo selected; ?>
            > September </option>
            <option value="October"
            <?php if (in_array("October", $_POST['bonus_on']))  echo selected; ?>
            > October </option>
            <option value="November"
            <?php if (in_array("November", $_POST['bonus_on']))  echo selected; ?>
            > November </option>
            <option value="December"
            <?php if (in_array("December", $_POST['bonus_on'])) echo selected; ?>
            > December </option>

          
            
          </select>
          
        </div>
      </div>

       <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Superior Name</label>
        <div class="col-sm-3">
          <input type="text" 
          onkeypress="textOnly(event,this.value)"
          class="form-control" id="direct_superior" 
          placeholder="Superior Name" name="direct_superior" 
          
          value="<?php 
          echo $_POST['direct_superior'] ?>"
          >
          
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-sm-3" for="loan_amount"><span class="required"> * </span>Superior Position</label>
        <div class="col-sm-3">
          <input type="text" 
          onkeypress="textOnly(event,this.value)"

           class="form-control" name="position_occupation" id="position_occupation" 
          placeholder="Superior Position"  
          value="<?php 
          echo $_POST['position_occupation'] ?>"
          >
          
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span>Phone Number</label>
        <!--<div class="col-sm-2">
          <input type="number" class="form-control" id="area_code" 
          placeholder="Area Code" name="area_code">

        </div> --> 

        <div class="col-sm-3 input-group">
        
          <input type="number" 
          onkeypress="restrictMinusPlus(event);" 

          class="form-control" id="employee_phone" 
          placeholder="Phone Number" name="employee_phone"
          value="<?php 
          echo $_POST['employee_phone'] ?>"
          >
        </div>
      </div>

      <div class="form-group">
        <label class="control-label col-sm-3" for="phone_no1"><span class="required"> * </span> Any outstanding Credit Card / Personal Loans with bank</label>
        <div class="col-sm-3">
          <!-- Default unchecked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="residential-type-input" id="outstanding_credit" name="outstanding_credit" value="Yes" <?php if ($_POST['outstanding_credit'] == 'Yes') echo checked; ?> >
            <span>Yes</span> 
          </div>

          <!-- Default checked -->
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
      </div>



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
              <th>Loan Date</th>
              <th>Name Of Moneylender</th>
              <th>Loan Amount</th>
              <th>Payment Term (Weekly,Bi-weekly,Monthly)</th>
              <th>Outstanding Loan (Remaining how much to pay)</th>
            </tr>
          </thead>
          <tbody>
            <?php for($i = 1; $i <= 8; $i++) { ?>
              <tr>
                <td> <?php echo $i; ?> </td>
                <td> <input type="text"  placeholder="Loan Date" class="form-control" name="fi_loandate[]" value="<?php echo $_POST['fi_loandate'][$i-1]; ?>" /> </td>
                <td><input type="text" placeholder=" Name of the Moneylender" class="form-control" name="fi_moneylender[]" value="<?php echo $_POST['fi_moneylender'][$i-1]; ?>" </td>
                <td><input type="text"  placeholder="Loan Amount" class="form-control" name="fi_loanamount[]" value="<?php echo $_POST['fi_loanamount'][$i-1]; ?>"</td>
                <td>
                  
                   <div class="form-group">
            <div class="col-sm-10">
          <!-- Default unchecked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="custom-control-input" 
            id="<?php echo 'paymode'.$i; ?>" name="<?php echo 'paymode'.$i; ?>" value="Weekly"  <?php if ($_POST['paymode'.$i] == 'Weekly') echo checked; ?> >
            <span>Weekly</span>
          </div>

          <!-- Default checked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="custom-control-input" id="<?php echo 'paymode'.$i; ?>" name="<?php echo 'paymode'.$i; ?>" value="Bi-weekly" 
             <?php if ($_POST['paymode'.$i] == 'Bi-weekly') echo checked; ?>
             >
            <span>Bi-weekly</span>
          </div>

           <!-- Default checked -->
          <div class="custom-control custom-radio">
            <input type="radio" class="custom-control-input" id="<?php echo 'paymode'.$i; ?>" name="<?php echo 'paymode'.$i; ?>" value="Monthly" 
            <?php if ($_POST['paymode'.$i] == 'Monthly') echo checked; ?>
             >
            <span>Monthly</span>
          </div>
          
        </div> 
      
      </div>


                </td>
                <td><input type="text" placeholder="Outstanding Loan" class="form-control" name="fi_outloan[]" value="<?php echo $_POST['fi_outloan'][$i-1]; ?>"</td>
              </tr>
            <?php } ?>
           
          </tbody>
        </table>

      <div class="form-group">
        <p> I agree and represent to 1st Capital Pte Ltd (hereby call The Company) that: </p>

<p style="text-align: justify;"> 1. The particulars & information furnished by me herein and in all documents are true and accurate. I hereby consent & authorized The Company to disclose all information to Registry of Moneylender, Moneylender Credit Bureau and DP Information Network Pte Ltd to conduct various due diligence checks. In the event any information becomes inaccurate or changed in anyway before or after this application is approved or whilst the facility is outstanding, I shall promptly notify The Company of any such Changes. </p>

<p style="text-align: justify;"> 2. To also provide proof of identity, Proof of income, Proof of resident or others relevant resident or others relevant documents and information, if necessary or requested </p>

<p style="text-align: justify;"> 3. I hereby consent and authorize The Company to communicate with me with respect to this loan application by email, contact number, address in this application and The Company will only use for the purpose of granting the loan applied. Any information that I provide to The Company with will be kept strictly confidential. </p>

<p style="text-align: justify;">4. I agree that approval of this application is at The Company's sole discretion, and The Company is entitled to reject the application without assigning or notice to me. </p>
<p style="text-align: justify;">5.  All terms and conditions are subjected to Ministry of Law and The Company reserve the right to amend, add and delete the terms and conditions without prior notice and reserved the right to report to the relevant Fraud Prevention Authority and or Law Enforcement Authorities if false or inaccurate information is identified. For more Details on our term and conditions, please enquire with our staff directly </p>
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

$('#amount').keypress(function (e) {
    var regex = new RegExp("^[a-zA-Z-]+$");
    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
    if (!regex.test(str)) {
        return true;
    }

    e.preventDefault();
    return false;
});  

$('#monthly_income').keypress(function (e) {
    var regex = new RegExp("^[a-zA-Z-]+$");
    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
    if (!regex.test(str)) {
        return true;
    }

    e.preventDefault();
    return false;
});  

$('#annual_income').keypress(function (e) {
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

function textOnly(e,values) {
  var key = e.keyCode ? e.keyCode : e.which;

    if (key != null) {
      if ((key > 64 && key < 91) || (key> 96 && key< 123) || key== 8 || key== 32 ) {
        console.log("here",key);
      }else {
        e.preventDefault();
      }
    }
}

function checkfirstdigit(){
  console.log("value");
  var first_digit = $('#phone_no_1').val().charAt(0);

  if (first_digit == '8' || first_digit=='9') {

  } else {
     alert("Invalid Phone Number First digit should be 8 or 9.");
     $('#phone_no_1').val('');
     //document.getElementById("phone_no_1").focus();
  }
}

function checkfirstdigitnok(){
  console.log("value");
  var first_digit = $('#nok_contact').val().charAt(0);

  if (first_digit == '8' || first_digit=='9') {

  } else {
     alert("Invalid Phone Number First digit should be 8 or 9.");
     $('#nok_contact').val('');
     //document.getElementById("phone_no_1").focus();
  }
}



function restrictMinus(e) {
    var inputKeyCode = e.keyCode ? e.keyCode : e.which;

    if (inputKeyCode != null) {
      
      if (inputKeyCode == 45 ) e.preventDefault();
    }
    
}

function restrictMinusPlus(e) {
    var inputKeyCode = e.keyCode ? e.keyCode : e.which;

    if (inputKeyCode != null) {
      
      if (inputKeyCode == 45 ) e.preventDefault();
    }
    
}



function residence_postalClick() {
    var postalCode = document.getElementById('postal').value;
    inject_borrower_address(postalCode,1);
}

function inject_borrower_address($po, $group='', $uid='')
  {
    console.log("Inject borrower details");
    var site_url_val = "<?php echo site_url()."/oapp/get_address/";?>";

    $.get(site_url_val+$po+"/"+$uid, function(data){
      console.log("data",data);

      if(data)
      {
        
        if ($group == 1) {
          $("#block_address").val(data.address);
        }

        
      }
    }, "json");
  }

</script>
</html>