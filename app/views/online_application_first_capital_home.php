<?php 
$plus = BASEURL."files/plus100.png";
$minus = BASEURL."files/minus100.png";
//echo site_url(); die();
?>
<?php
$params = '';

if(isset($_REQUEST['app']) && $_REQUEST['app']!=''){
	$params = 1;
	$_SESSION['agent_params'] = 1;
}

if(isset($_REQUEST['acc']) && $_REQUEST['acc']!=''){
	$params = 2;
	$_SESSION['agent_params'] = 2;
}



$message_original = session_get('message');
		$message = "<ul class='message_success'> <li> $message_original  </li> </ul>";
		if ($message_original != '') {
			//flash_message("success", $message);
		?>
		<script>
			
		
			window.onload = function(e){ 
			    console.log("loaded");
			    document.getElementById('session_message').innerHTML = "<?php echo $message;?>";
			}

		</script>

		<?php

		}

		session_set('message','');

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Online Application Form</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo EXTERNAL; ?>js/css/font-awesome.min.css">
    <!-- Bootstrap core CSS -->
    <link href="<?php echo EXTERNAL; ?>js/css/bootstrap.min.css" rel="stylesheet">
    <!-- Material Design Bootstrap -->
    <link href="<?php echo EXTERNAL; ?>js/css/mdb.min.css" rel="stylesheet">
    <!-- Your custom styles (optional) -->
    <link href="<?php echo EXTERNAL; ?>js/css/style.css" rel="stylesheet">
    
    
    <link href="<?php echo EXTERNAL; ?>js/css/material/style.css" rel="stylesheet">
    <!-- You can change the theme colors from here -->
	<link href="<?php echo EXTERNAL; ?>js/css/blue.css" id="theme" rel="stylesheet">
	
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
    	<div class="container-fluid first-form" style="padding-top: 10%;max-width: 620px">
    	<div class="align-items-center" style="height: 100%;">
                <div class="row">
                    <div class="col">
                        	<!--Card-->
							<div class="card">
							    <!--Card content-->
							    <div class="card-body">
							       
							        <p> 
							        	
							        </p>
							        <!--Text-->
							        
							        <button type="button" class="btn btn-primary btn-lg btn-block oa_old">Existing Customer</button>
							        <br>						     
							        <button type="button" class="btn btn-primary btn-lg btn-block oa_new">New Customer</button>
							    </div>
							    
							</div>
							
							<!--/.Card-->
                        
                    </div>


                </div>
                <?php 
							    if (isset($_REQUEST['data'])) {
									$data = $_REQUEST['data'];
									//print_r($data);
									//flash_message("success", $data);

									$message = "<span class='message_success' 
									style='font-size: 18px;
								    color: green;
								    font-weight: 500;'

									>  $data   </span>";
									if ($data != '') {
										print_r($message);
									}
								}
								?>
        </div>
		</div>
	</section>

    <!-- /Start your project here-->

    <!-- SCRIPTS -->
    <!-- JQuery -->
   	<script src="<?php echo EXTERNAL; ?>js/advance/jquery.min.js"></script>
   
    <!-- Bootstrap core JavaScript -->
    <script src="<?php echo EXTERNAL; ?>js/advance/bootstrap.min.js"></script>
    <!-- MDB core JavaScript -->
   
    <script type="text/javascript">
    	$(document).ready(function() {
    		$(".first-form").show();
   		
    		$(".oa_old").click(function(){
    			 //hideAllForms();
    			 //$(".second-form").show();
    			 location.href='<?php echo site_url(); ?>/oapp/existing_first_capital/' + "<?php echo $params; ?>";
    		});

    		$(".oa_new").click(function(){
    			 //hideAllForms();
    			 //$(".second-form").show();
    			 location.href='<?php echo site_url(); ?>/oapp/newcustomer_first_capital';
    		});
 			 
    	});//end of dom
  	
    </script>
    
    <div class="bind"></div>
    
</body>

</html>
