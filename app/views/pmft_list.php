<?php $this->load->view('doctype'); ?> 
<head>
	<title>PMFT: Updated List</title>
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

		.listing {border-left: 1px solid #69c; border-bottom: 1px solid #69c; border-right: 1px solid #69c; background: #fff; border-collapse:collapse; width: 100%;}
		.listing th, .listing td {border-top: 1px solid #69c; _border-right: 1px solid #69c; padding: 5px;vertical-align: top; text-align: left;}
		.listing th {text-align: left; font-weight: bold; background: #69c; color: white;}
		.listing td {}
		.listing tr:hover {background: #eee;}

		#table {padding: 10px;width: 55%; float: left; background: #fff; border-right: 1px solid #ccc; _box-shadow: 0 0 10px 0px rgba(0, 0, 0, 0.35); min-height: 600px;margin-bottom: 20px;}
		#table>.listing td{padding: 10px 5px;}

	</style>
</head>
<body>
	<?php $this->load->view('header' , array() , false , true); ?>

	<div id="wrapper">
		<?php //The top red menu
			$this->load->view('topmenu');
		?>

		<div class="content" id="class_<?php echo $this->class_name; ?>_content">
		<!-- main content -->

			<div class="container ">
				<div id="session_message">
					<?php 
						//The session messages - success , info , error
						echo $this->message->get_session_messages();
					?>
				</div>
				<div style="float: left;"><h1 class="pagetitle">PMFT List</h1></div>

				<?php
					// print '<pre>'; print_r($namesArray); exit;
				?>
				<div class="result_block" style="margin-top: 100px;">
					<table class="listing" style="width:100%;">
						<tbody>
							<tr>
								<th>#</th>
								<th>Name</th>
								<th>Nationality</th>
								<th>Listed on</th>
								<th>Status</th>
							</tr>
							<?php 
								if($namesArray) {
									$slNo=1;
									foreach($namesArray as $v) { 
							?>
							<tr>
								<td><?php echo $slNo; ?></td>
								<td><?php echo $v['name']; ?></td>
								<td><?php echo $v['nationality']; ?></td>
								<td><?php echo showdate($v['listed_on'], get_option('date_display_format' , '%d-%m-%Y')); ?></td>
								<td><?php echo $v['status']; ?></td>
							</tr>
							<?php 
									$slNo++;
									}
								}
								else {
									echo '<tr><td colspan="5">No Records found</td></tr>';
								}
							?>
						</tbody>
					</table>
				</div>
    		<!--/panel-group-->
			</div>
			<!-- main content END-->
			
		</div><!--end class content-->
	
		<?php //The footer items
			$this->load->view('footer');
		?>
	</div> <!--end wrapper-->

</body>
</html>