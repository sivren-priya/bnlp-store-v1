<?php $this->load->view('doctype'); ?> 
<head>
	<title>Online Application: Call Number</title>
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
		ul{ margin: 10px;  }
		ul li{ padding-top: 10px; font-size: 17px; }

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
			<div style="float: left;"><h1 class="pagetitle">Online Application » Call Number</h1> </div>
			<div style="float: right;"><a class="btn btn-success" href="<?php echo site_url(); ?>/online_application/">Back</a></div>
				
    <div class="panel-group" id="faqAccordion" style="margin-top: 50px;">
						<div class="panel panel-default">
            				<ul>
            					<li><?=$age?></li>
            					<li><?=$income?></li>
            					<li><?=$loanamount?></li>
            					<li><?=$bonus?></li>
            					<li><?=$aws?></li>
            					<li><?=$otherincome?></li>
            					<li><?=$passport?></li>
            				</ul> 
            
        				</div>			
					
        
        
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