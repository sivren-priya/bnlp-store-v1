<?php 
$plus = BASEURL."files/plus100.png";
$minus = BASEURL."files/minus100.png";
//echo site_url(); die();
$id_passed = '';
if(isset($_REQUEST['id']) && $_REQUEST['id']!=''){
				$id_passed = $_REQUEST['id'];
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
	</style>
</head>

<body class="grey lighten-4">

    <!-- Start your project here-->
    <section>
    	<div class="container-fluid first-form" style="padding-top: 10%;max-width: 550px; display: none;">
    	<div class="align-items-center" style="height: 100%;">
    		<form id="first-form" method="post" action="<?php echo site_url()."/oapp/existing_regular_first";?>" accept-charset="UTF-8"  novalidate>
                <div class="row">
                    <div class="col">
                        	<!--Card-->
							<div class="card">
							    <!--Card content-->
							    <div class="card-body">
							        <!--Title-->
							        <h4 class="card-title">Enter your NRIC/FIN number</h4>
							        <p></p>
							        <div class="md-form" >
									        
									        <input name="nric" id="nric" type="text"  class="form-control" value="" required >
									       
									    </div>
									<p></p>    
									<button type="submit" class="btn btn-primary btn-lg btn-block oa_new" >Submit</button>
-								</div>

							</div>
							<!--/.Card-->
                        
                    </div>
                </div>
            </form>    
        </div>
		</div>
	</section>
	<section>
    	<div class="container-fluid second-form" id="second-form" style="padding-top: 10%;max-width: 550px; display: none;">
    	<div class="align-items-center" style="height: 100%;">
                <div class="row">
                    <div class="col">
                        	<!--Card-->
							<div class="card">
							    <!--Card content-->
							    <div class="card-body">
							        <!--Title-->
							        <h4 class="card-title">Please Click to modify your details and submit your application form</h4>
							        <p></p>
							        
							        <div id="multiple_btn"></div>
							        <div >
							        	<br>
							        	<!--<button type="button" class="btn btn-primary btn-lg btn-block clone_btn" data-id="">Apply New Loan</button>
										-->
							        	</div>
							    </div>

							</div>
							<!--/.Card-->
                        
                    </div>
                </div>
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
    		var idval ='';
   		<?php if ($id_passed !='') { ?>
   			document.getElementById('nric').value = "<?php echo $id_passed; ?>";
    			saveform('first-form','second-form');
    		<?php } ?>
    		hideAllForms();
    		$(".first-form").show(); 
    		//$(".nric_btn").bind("click touchstart", function(){
    		$(document).on('click', '.nric_btn', function(){ 
    			localStorage.clear();
    			var id = $(this).data('id'); //getter
    			idval = $(this).data('id');
    			location.href='<?php echo site_url(); ?>/oapp/index_first_regular/?borrower_id='+id;
    			
    		});	
    		$(document).on('click', '.nric_btn_no', function(){ 
    			localStorage.clear();
    			var id = $(this).data('id'); //getter
    			location.href='<?php echo site_url(); ?>/oapp/existing_regular_first';
    		});
    		$(".clone_btn").bind("click touchstart", function(){
    		//$(document).on('click', '.clone_btn', function(){ 
    			localStorage.clear();
    			var id = $(this).data('id'); //getter
    			location.href='<?php echo site_url(); ?>/oapp/editclone/?id='+id;
    		});
    		//
    		//JQUERY CUSTOM METHOD
    		$.validator.addMethod("validateNRICJQ", function(value, element) {
			    return this.optional(element) || (validateNRIC(value) == true);
			}, "Invalid NRIC value");
			//JQUERY CUSTOM METHOD ENDS HERE

    		$("#first-form").validate({
    			rules: {
							nric: { validateNRICJQ: true }
				       },
    			submitHandler: function(){
    				console.log('1'); 
    				var id = document.getElementById('nric').value;
    				console.log("id",id);
    				saveform('first-form','second-form');
   				//location.href='<?php echo site_url(); ?>/oapp/existing_nc/' + id;
    				//saveform('first-form','second-form');
			    }
    		});
			 
    	});//end of dom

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
		function saveform(formname,nextform=''){
					
    				event.preventDefault(); 
				    var post_url = $("#"+formname).attr("action"); 
				    var request_method = $("#"+formname).attr("method"); 
				    var form_data = $("#"+formname).serialize(); //Encode form elements for submission
				    console.log(form_data);
				    $.ajax({
				        url : post_url,
				        type: request_method,
				        data : form_data,
				        success: function(data) {
		                        if(data!=''){
		                        	console.log(JSON.parse(data));
		                        	var iid = '';
		                        	$.each(JSON.parse(data), function(index, value){
								        var nam = value['name'];
								        var id = value['id'];
								        var formtype = value['formtype'];
								        var seventh_form_date = value['seventh_form_date'];
								        var tenth_form_date_aaplicant = value['tenth_form_date_aaplicant'];
								        var dates = value['date'];
								        var complete=1;
								        if(formtype==1 && !seventh_form_date){
								        	complete=0;
								        }
								        if(formtype==2 && !tenth_form_date_aaplicant){
								        	complete=0;
								        }
								        if(complete==1){
								        	$("#multiple_btn").append("<button type='button' class='btn btn-light-blue btn-lg btn-block nric_btn' data-id='"+id+"'>"+nam+"("+id+")</button><br>");	
								        }else{
								        	$("#multiple_btn").append("You have cancelled your application on "+dates+", do you want to continue your application?<br><button type='button' class='btn btn-light-blue btn-lg btn-block nric_btn' data-id='"+id+"'>Yes</button><br><button type='button' class='btn btn-light-blue btn-lg btn-block nric_btn_no'>No</button>");
								        }
								        
								        iid = id;
								    });
		                        	$('.clone_btn').data('id',iid); 
		                        	/*var comma = data.split(',');
		                        	var id = comma[1];
		                        	$(".nric_btn").html(comma[0]+' ('+ $("#nric").val()+')');
		                        	$('.nric_btn').data('id',comma[1]); 
		                        	*/
		                        	hideAllForms();
		    						$("."+nextform).show();
		    						
		    						toastmsg('Information Fetched','NRIC number entered was correct and an appropriate data has been found in our system','success');	
				    			}else{
				    			   			toastmsg('It seems like you entered wrong NRIC value that does not exist in our database.<br>'+data,'error');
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
    	function hideAllForms(){
    			$(".first-form").hide();
    		 	$(".second-form").hide();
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
    </script>
</body>

</html>
