<?php $this->load->view('doctype'); ?>
<head>
	<title>Ticket List</title>
	<meta charset="utf-8">
	<script src="<?php echo EXTERNAL; ?>/js/jquery-1.11.1.min.js"></script>	
	<link href="<?php echo EXTERNAL; ?>/js/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
	<script src="<?php echo EXTERNAL; ?>/js/bootstrap.min.js"></script>
	<link href="<?php echo EXTERNAL; ?>/themes/omikron/css/init.css" rel="stylesheet">
	<link href="<?php echo EXTERNAL; ?>/themes/omikron/css/style.css" rel="stylesheet">
	<link href="<?php echo EXTERNAL; ?>/themes/omikron/css/menu.css" rel="stylesheet">
	<link href="<?php echo EXTERNAL; ?>/themes/omikron/css/common.css" rel="stylesheet">
	<link href="<?php echo EXTERNAL; ?>/themes/blue2/css/override.css" rel="stylesheet">

	<link href="<?php echo EXTERNAL; ?>../ins/index.php/jscript/load_css" rel="stylesheet">

	<!--[if IE]>
	    <link rel="stylesheet" href="<?php echo EXTERNAL; ?>/themes/omikron/css/ie7_fixes.css">
	<![endif]-->
	<style type="text/css">
		.ing{font-size: 16px;}
		.panel-body h5{ font-size: 14px; margin: 5px; }
		.panel-body p{ font-size: 14px; margin: 5px; }

	</style>
</head>
<body>

	<?php $this->load->view('header' , array() , false , true); ?>
	<div id="wrapper">
	
	<?php //The top red menu
		$this->load->view('topmenu');?>
	
	
	<div class="content" id="class_<?php echo $this->class_name; ?>_content">
		

		<!-- main content -->

			<div class="container ">
				<div id="session_message">
				<?php //The session messages - success , info , error
					echo $this->message->get_session_messages();?>
				</div>
			<div style="float: left;"><h1 class="pagetitle">Ticket » List</h1> <div style="margin-right:auto; margin-left: auto; width: 400px; padding-top: 11px;">(Click on ticket to view its response)</div></div>
			<div style="float: right;"><a class="btn btn-success" href="<?php echo site_url(); ?>/application/addticket">Create Ticket</a></div>
				
    <div class="panel-group" id="faqAccordion" style="margin-top: 50px;">

    	<?php 
    			$i=0;
				if(count($response)==0){
							echo '<div>No Ticket Created!</div>';
				}
					
				foreach ($m as $key => $value) {
					$i++;
					?>
						<div class="panel panel-default ">
            <div class="panel-heading accordion-toggle question-toggle collapsed" data-toggle="collapse" data-parent="#faqAccordion" data-target="#question<?php echo $i; ?>">
                 <h4 class="panel-title">
                    <a href="#" class="ing">
                    	<?php echo $value->title; ?> 
                    </a>
              </h4>

            </div>
            <div id="question<?php echo $i; ?>" class="panel-collapse collapse" style="height: 0px;">
            	<div class="panel-body">
            		Ticket Created on: <?php echo $value->created; ?> | Ticket ID: <?php echo $value->ticket_id; ?> | Status: 
            		<?php if(empty($value->closed)) {
                    		echo "<span style='color: #a94442; background-color: #f2dede; padding: 5px;'>Open</span>";
                    	}
                    	else{
                    		echo "<span style='color: #3c763d; background-color: #dff0d8; padding: 5px;'>Closed</span> on $value->closed";
                    	} ?>
            	</div>
                <div class="panel-body">
                	<?php if(isset($value->body)) {?>
                	<p>Description: <?php echo $value->body; ?></p><br>
                	<?php } ?>
                	<?php 

				$chk=0;
				foreach ($r as $k => $v) {
					if($v->ticket_id==$value->ticket_id){
						$bc = '#bce8f1';
						$bgc = '#d9edf7';
						$c = '#31708f';
						if($v->type=='M'){
							$bc = '#ffab40';
							$bgc = '#fff3e0';
							$c = '#e65100';
						}
					?>
                     <h5><span style="padding: 3px; border-color: <?=$bc?>; background-color: <?=$bgc?>;color:<?=$c?>"><?php echo $v->created; ?></span> <?php echo $v->body; ?>
                     	<?php //echo $v->type; ?> <?php //echo $v->flags; ?>
                     </h5>
                    <?php 
                    $chk=1;
                	}
                }
						if($chk==0){
							echo '<p><span style="background-color:#fcf8e3;color:#8a6d3b;padding:5px;">No Response</span></p>';
						}
                    	?>
                    		<div>
                    		<form method="post" action="addreply" enctype="multipart/form-data">	
                    		<textarea style="margin-left: 6px;margin-top: 10px;width: 80%;height: 150px;" placeholder="Type your reply here" name="body"></textarea>
                    		<input type="hidden" name="thread_id" value="<?php echo $value->thread_id;?>">
                    		<input type="hidden" name="user_id" value="<?php echo $value->user_id;?>">
                    		<button style="margin-left: 6px; margin-top: 5px; border: 1px solid #dff0d8;color: #3c763d; background-color: #dff0d8; padding: 5px;" id="postreply">Post Reply</button>
                    		</form>
                    		</div>
                    	
                    	

                    	
                </div>
            </div>
        </div>			
					<?php
				}
    	?>
        
        
    </div>
    <!--/panel-group-->
</div>
		<!-- main content END-->

		
	</div><!--end class content-->
	
	<?php //The footer items
		$this->load->view('footer');?>
</div> <!--end wrapper-->

<?php //$this->load->view('custom_html');?>
<?php //Javascript files , good to include at bottom
	//$this->load->view('include_js');?>
	

</body>
</html>