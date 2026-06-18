<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Queue Management System</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo EXTERNAL; ?>js/MDB_NEW/css/font-awesome.min.css">
    <!-- Bootstrap core CSS -->
    <link href="<?php echo EXTERNAL; ?>js/MDB_NEW/css/bootstrap.min.css" rel="stylesheet">
    <!-- Material Design Bootstrap -->
    <link href="<?php echo EXTERNAL; ?>js/MDB_NEW/css/mdb.min.css" rel="stylesheet">
    <!-- Your custom styles (optional) -->
    <link href="<?php echo EXTERNAL; ?>js/MDB_NEW/css/style.css" rel="stylesheet">
    
    <link href="<?php echo EXTERNAL; ?>js/MDB_NEW/component/assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
    <link href="<?php echo EXTERNAL; ?>js/MDB_NEW/component/material/css/style.css" rel="stylesheet">
    <!-- You can change the theme colors from here -->
	<link href="<?php echo EXTERNAL; ?>js/MDB_NEW/component/material/css/colors/blue.css" id="theme" rel="stylesheet">
	<link href="<?php echo EXTERNAL; ?>js/MDB_NEW/component/assets/plugins/toast-master/css/jquery.toast.css" rel="stylesheet">
	<link href="<?php echo EXTERNAL; ?>js/MDB_NEW/css/datatables.min.css" rel="stylesheet">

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
			.lastcalledno tr th{ font-size: 25px;  }
			.lastcalledno tr td{ font-size: 80px;  }
	</style>
</head>

<body class="grey lighten-4">
	
	<section class="container-fluid" id="ht" style="background-color: #FFF; padding: 20px;">
		<div class="row h-100" >
			<div class="col-sm-9">
				<div class="row h-75" style="margin: 10px; ">
					<div class="col-sm card testimonial-card text-center d-flex justify-content-center disp" style="padding-top: 10px;">
							<!--TOP TOKEN DIV STARTS HERE-->
							<div style="font-size: 60px; margin-bottom: -47px;">Number</div>
							<div style="font-size: 185px;  color: red; font-weight: bold;" id="queue_number"></div>
							<div style="font-size: 60px;margin-top: -47px;">Please proceed to</div>
							<div style="font-size: 75px; color: red; font-weight: bold;" id="counter_number"></div>
							<!--TOP TOKEN DIV ENDS HERE-->
					</div>
				</div>
				<div class="row h-25" style="margin: 0px 10px 0px 10px; ">
					<div class="col-sm card testimonial-card" style="padding-top: 10px;">
						<span style="font-size: 30px;">Missed queue numbers:</span> 
						<span style="color: red; font-size: 80px;" id="missed_number"></span>
					</div>
				</div>
			</div>
			<div class="col-sm-3 card testimonial-card" style="margin-top: 10px;padding-top: 10px;">
				<span style="font-weight: bold; font-size: 30px; margin-bottom: -25px;">Last 4 called numbers</span> <br>
				<div id="lcn" >
					
				</div>
				
			</div>
		</div>
	</section>
	

    
	
    <!-- /Start your project here-->

    <!-- SCRIPTS -->
    <!-- JQuery -->
    <script type="text/javascript" src="<?php echo EXTERNAL; ?>js/MDB_NEW/js/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap tooltips -->
    <script type="text/javascript" src="<?php echo EXTERNAL; ?>js/MDB_NEW/js/popper.min.js"></script>
    <!-- Bootstrap core JavaScript -->
    <script type="text/javascript" src="<?php echo EXTERNAL; ?>js/MDB_NEW/js/bootstrap.min.js"></script>
    <!-- MDB core JavaScript -->
    <script type="text/javascript" src="<?php echo EXTERNAL; ?>js/MDB_NEW/js/mdb.min.js"></script>
    <script src="<?php echo EXTERNAL; ?>js/MDB_NEW/component/assets/plugins/moment/moment.js"></script>
    <script src="<?php echo EXTERNAL; ?>js/MDB_NEW/component/assets/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
    
    <script src="<?php echo EXTERNAL; ?>js/MDB_NEW/component/material/js/jquery.validate.min.js" type="text/javascript" charset="utf-8">
    </script>
    <script src="<?php echo EXTERNAL; ?>js/MDB_NEW/js/jquery.maskedinput.min.js" type="text/javascript" charset="utf-8">
    </script>
    <script src="<?php echo EXTERNAL; ?>js/MDB_NEW/component/assets/plugins/toast-master/js/jquery.toast.js"></script>
   	<script type="text/javascript" src="<?php echo EXTERNAL; ?>js/MDB_NEW/js/datatables.min.js"></script>
   	<script type="text/javascript" src="<?php echo EXTERNAL; ?>js/MDB_NEW/js/voice.min.js"></script>

    <script type="text/javascript">
    	localStorage.QNumber = '';
    	(function update() {
		    $.ajax({
		         type : 'POST',
		         dataType : 'json',
		         cache : false,
		         url : "<?php echo site_url()."/oapps/current_queue";?>",
		         success : function(data){
		            console.log(data);
		            var addzero = ('00' + data.current_queue_number).slice(-3);
		            addzero = data.vip + addzero;
		            //console.log('vip='+data.vip+' '+data.current_queue_number);
		            if(data.current_queue_number!='')
		            	$("#queue_number").html(addzero);
		        	else
		        		$("#queue_number").html('&nbsp;');
		        	if(data.current_counter_name!='')
		            	$("#counter_number").html('Counter '+data.current_counter_name);
		            else
		            	$("#counter_number").html('Counter '+'');
		        	if(data.is_missed)
		        	{
			            var str = '';	
			            for (var i = 0; i<data.is_missed.length; i++) {
			            	//console.log(data.is_missed[i]);
			            	var comma = '';
			            	if((i+1)!=data.is_missed.length){
			            		comma = ', ';
			            	}else{
			            		comma = '';
			            	}
			            	str += data.is_missed[i]+comma;
			            	
			            }
			            $("#missed_number").html(str);
		        	}
		            var recent = "<table class='table table-striped lastcalledno text-center'><thead class='black white-text'><tr><th>Number</th><th>Counter</th></tr></thead>";
		            if(data.recent)
		            {
			            for (var j = 0; j<data.recent.length; j++) {
			            	console.log(data.recent[j].counter_name);
			            	console.log(data.recent[j].queue_number);
			            	recent += "<tr><td>"+data.recent[j].queue_number+"</td><td>"+data.recent[j].counter_name+"</td></tr>";
			            }
		        	}
		            recent += "</table>";
		            $("#lcn").html(recent);
		            var read = "Number "+data.vip+data.current_queue_number+" Please proceed to counter "+data.current_counter_name;
		            
                    /*	USE THESE SETTINGS IN YOUR BROWSER TO GET RID OF AUTO PLAY ISSUE
						1. Open chrome://flags/#autoplay-policy
						2. Setting "No user gesture is required"
						3. Relaunch Chrome	
                    */
		            if(localStorage.QNumber=='' && data.current_queue_number!='' && data.current_counter_name!=''){ 
		            	//first time
		            	beep(read);
		            }else if(localStorage.QNumber!=data.current_queue_number && data.current_queue_number!='' && data.current_counter_name!='')
		            {
		            	//IT MEANS NEW QUEUE NUMBER IS CALLED, SO SOUND SHOULD PLAY
		            	beep(read);
			            	
			        }//end if
			        localStorage.QNumber=data.current_queue_number;
		            
		            


		         },
		    }).then(function() {           // on completion, restart
		       setTimeout(update, 5000);  // function refers to itself
		    });
		})();
		function beep(read){
			var bleep = new Audio();
	        bleep.src = "<?php echo EXTERNAL; ?>js/MDB_NEW/js/sound1.mp3";
	        bleep.play();
	        $("#queue_number").hide().fadeIn(4000);
		    $("#counter_number").hide().fadeIn(4000);
			window.setTimeout(function() {
	            responsiveVoice.speak(read, "UK English Female", {rate: 0.85});
	        }, 800);
		}

    	$(document).ready(function() {
    			var height = $(window).height();
    			$("#ht").css({"height": height});

    	
    	
    	});//end of dom
    </script>
    
    
    
    
    
    
    
</body>

</html>
