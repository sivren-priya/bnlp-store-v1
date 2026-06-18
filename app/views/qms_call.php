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
	</style>
</head>

<body class="grey lighten-4">
	<section>
		
        <div class="row">
        	<div class="col-sm-12">
        		<div class="container-fluid second-form" style="max-width: 1024px;margin-top: 2%;">
			<div>			<div id="session_message" class="bg-info" style="color: #FFF;"><?php echo $this->message->get_session_messages(); ?></div>
							<form class="card card-body" id="second-form" method="post" action="<?php echo site_url()."/qms_counter/call";?>" accept-charset="UTF-8"  novalidate>
								<div class="row ">
									<div class="col-sm-12">
										<p class="h3 text-center mb-4">TODAY'S QUEUE</p>
									</div>
								</div>
								<div class="row">
									<div class="col-sm">
										<table id="dtBasicExample" class="table  table-bordered table-sm" cellspacing="0" width="100%">
										  <thead>
										    <tr>
										      <th class="th-sm">Queue No.
										        <i class="fa fa-sort float-right" aria-hidden="true"></i>
										      </th>
										      <th class="th-sm">Called?
										        <i class="fa fa-sort float-right" aria-hidden="true"></i>
										      </th>
										      <th class="th-sm">Counter
										        <i class="fa fa-sort float-right" aria-hidden="true"></i>
										      </th>
										      <th class="th-sm">Call Date
										        <i class="fa fa-sort float-right" aria-hidden="true"></i>
										      </th>
										      <th class="th-sm">Missed?
										        <i class="fa fa-sort float-right" aria-hidden="true"></i>
										      </th>
										      <th class="th-sm">Re-Call
										        <i class="fa fa-sort float-right" aria-hidden="true"></i>
										      </th>
										      
										    </tr>
										  </thead>
											  <tbody>
											  	<?php 
											  		$i=1;
											  		$active_queue = $current_queue_id;
											  		foreach ($queue as $key => $value) { ?>
											  		<tr <?php if($active_queue==$value['queue_id']){
											  			echo 'class="grey lighten-2"';
											  		}?>>
												      <td><?php echo $value['queue_number'];  ?></td>
												      <td>No</td>
												      <td></td>
												      <td></td>
												      <td></td>
												      <td class="text-center">
												      	<a href="#" class="recall" data-id="<?php echo $value['queue_id'];  ?>">
												      		<i class="fa fa-microphone" aria-hidden="true" style="font-size: 20px; "></i>	
												      	</a>
												      	
												      </td>
												    </tr>
											  	<?php $i++; }

											  	$j=1;
											  	foreach ($calls as $key => $value) { ?>
											  		<tr <?php if($active_queue==$value['queue_id']){
											  			echo 'class="grey lighten-2"';
											  		}?>>
												      <td><?php echo $value['queue_number'];  ?></td>
												      <td>Yes</td>
												      <td><?php echo $value['counter_name'];  ?></td>
												      <td><?php echo $value['created_at'];  ?></td>
												      <td class="text-center">
												      	   <?php if($value['is_missed']==0){?>
												      	   	<span class="missednumber" style="background-color: green; color:#FFF;padding:5px 20px 5px 20px;cursor: pointer; " data-missed="<?php echo $value['queue_id'];  ?>">No</span>
												      	   <?php }else{ ?>
												      	   	<span class="missednumber" style="background-color: red; color:#FFF;padding:5px 20px 5px 20px;cursor: pointer;" data-missed="<?php echo $value['queue_id'];  ?>">Yes</span>
												      	   <?php }?>
												      		
												      		
												      </td>
												      <td class="text-center">
												      	<a href="#" class="recall" data-id="<?php echo $value['queue_id'];  ?>">
												      		<i class="fa fa-microphone" aria-hidden="true" style="font-size: 20px;"></i>	
												      	</a>
												      	
												      </td>
												    </tr>
											  	<?php $j++; }?>
											    
											    
											    
											  </tbody>
											  <tfoot>
											    <tr>
											      <th>Queue No.
											      </th>
											      <th>Called?
											      </th>
											      <th>Counter
											      </th>
											      <th>Call Date</th>
											      <th>Missed?</th>
											      <th>Re-Call
											      </th>
											      
											    </tr>
											  </tfoot>
											</table>
									</div>
								</div>
								
								
								<div style="height: 14px; width: 100%;"></div>
								
							    <div class="row">
									<div class="col-sm text-center">
										
										<input class="btn btn-default cancel" type="button" value="Cancel"/>
										
									</div>
								</div>
								<input type="hidden" name="missedn" id="missedn">
								<input type="hidden" name="irecall" id="irecall">
							</form>
						
							<!-- Material form login -->
        	</div>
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

    <script type="text/javascript">
    	$(document).ready(function() {
    		 $('#dtBasicExample').DataTable({
			    "order": [[ 0, "asc" ]]
			  });
  			 $('.dataTables_length').addClass('bs-select');
    		//JQUERY CUSTOM METHOD
    		$.validator.addMethod("validateNRICJQ", function(value, element) {
			    return this.optional(element) || (validateNRIC(value) == true);
			}, "Invalid NRIC value");
			
			//JQUERY CUSTOM METHOD ENDS HERE
			//$("#first-form").validate();
			$(".cancel").bind("click touchstart", function(){
    			location.href='<?php echo site_url(); ?>/qms_counter';

    		});
			$(".recall").bind("click touchstart", function(){
    			 var queue_id = $(this).attr('data-id');
    			 if (confirm('Are you sure, you want to call?')) {
    			 	$('#irecall').val(queue_id);
				    //$("#first-form").submit();
				    $("#second-form").submit();
				 }
    		});
    		$(".missednumber").bind("click touchstart", function(){
    			 var queue_id = $(this).attr('data-missed');
    			 console.log('msd='+queue_id);
    			 if (confirm('Are you sure, you want to change call status?')) {
    			 	$('#missedn').val(queue_id);
				    $("#second-form").submit();
				 }
    		});
    	});//end of dom
    </script>
    
    
    
    
    
    
    
</body>

</html>
