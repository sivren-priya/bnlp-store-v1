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
		.ing{font-size: 14px;}
		.panel-body h5{ font-size: 12px; margin: 5px; }
		.panel-body p{ font-size: 12px; margin: 5px; }

		.table>thead>tr>th, .table>tbody>tr>th, .table>tfoot>tr>th, .table>thead>tr>td, .table>tbody>tr>td, .table>tfoot>tr>td{ padding:4px; font-size: 14px; }

		.box.box-primary {
			border-top-color: #3c8dbc;
		}
		.box.box-info {
			border-top-color: #00c0ef;
		}
		.box {
			position: relative;
			border-radius: 3px;
			background: #ffffff;
			border-top: 3px solid #d2d6de;
			margin-bottom: 20px;
			width: 100%;
			box-shadow: 0 1px 1px rgba(0,0,0,0.1);
		}
		.box-header.with-border {
			border-bottom: 1px solid #f4f4f4;
		}
		.box-header {
			color: #444;
			display: block;
			padding: 10px;
			position: relative;
		}
		.reply {
			padding-top:3px;
			margin-left:8px;
			color: #888;
		}
		.count {
			position: absolute;
			background: #ff2929;
			color: #fff;
			border-radius: 100%;
			width: 20px;
			height: 18px;
			line-height: 18px;
			text-align: center;
			font-size: 10px;
			font-weight: bold;
		}
	</style>
</head>
<body>
	<?php $this->load->view('header' , array() , false , true); ?>
	<?php // print '<pre>'; print_r($m); 
		//echo $ticketlist['idlist'];
	//exit; ?>
	<div id="wrapper">
		<?php 
			//The top red menu
			$this->load->view('topmenu');
		?>
		<div class="content" id="class_<?php echo $this->class_name; ?>_content">
			<!-- main content -->
			<div class="container ">
				<div id="session_message">
					<?php //The session messages - success , info , error
						echo $this->message->get_session_messages();
					?>
				</div>

				<div class="col-xs-12" style="padding-top: 5px;">
					<form id="search_form" method="post" action="searchtickets" style="height: 50px;" >
						<div class="input-group input-group-sm" style="width: 300px; padding-bottom: 10px; float: left;">
							<input type="text" class="form-control" id="search_term" name="search_term" value="<?php if(!empty($search_term)) echo $search_term; else echo ''; ?>" />
							<span class="input-group-btn">
								<button type="submit" class="btn btn-info btn-flat">Search Ticket</button>
							</span>
						</div>
						<div style="float: right;"><a class="btn btn-success" href="<?php echo site_url(); ?>/application/addticket_intermediate">Create Support Ticket</a></div>
					</form>
					<div class="box">
						<div id="target-content" class="box-body table-responsive no-padding">
							<table class="table table-hover" style="width: 100%;">
								<tbody>
									<tr>
										<th style="width: 5%;">#</th>
										<th style="width: 10%;">Ticket ID</th>
										<th style="width: 55%;">Title</th>
										<th style="width: 15%;">Status</th>
										<th style="width: 25%;">Created on</th>
									</tr>
									<?php $i=0; $n=0; ?>
									<?php 
										//print '<pre>'; print_r($response); exit;
	
										if(count($response)>0){
											foreach ($response as $key => $value) { 
												$i++; 
												$support_api_url = get_option("support_api_url");
												$ticketlist = $support_api_url."api/getThreadsByThreadId";
												$ch = curl_init();
												curl_setopt($ch, CURLOPT_URL, $ticketlist.'?thread_id='.$value->thread_id);
												curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
												$threads = curl_exec($ch);
												$threads = json_decode($threads);
												//print '<pre>'; print_r($threads);
										?>
												<tr>
													<td><?php echo $i; ?></td>
													<td><?php echo $value->ticket_id; ?></td>
													<td>
														<div class="panel-group" id="faqAccordion" style="margin-bottom:0px;">
															<div class="panel-default">
																<div class="panel-heading accordion-toggle question-toggle collapsed" style="padding:0px 0px;" data-toggle="collapse" data-parent="#faqAccordion" data-target="#question<?php echo $i; ?>" aria-expanded="false">
																	<h4 class="panel-title">
																		<a href="javascript:void(0);" class="ing" onclick="setFlagRead('<?php echo $value->thread_id; ?>', '<?php echo $nrc_array['new_reply_count'][$n]; ?>');" ><?php echo $value->title; ?></a>
																	</h4>
																</div>
																<div id="question<?php echo $i; ?>" class="panel-collapse collapse" style="height:0px;" aria-expanded="false">
																	<div class="panel-body">
																		<?php 
																			foreach($threads as $v) {
																				if($v->flags == 1) { ?>
																					<p>Description: <?php echo $v->body; ?></p><br>
																		<?php 	}
																			} 
																		?>
																		<?php
																			$chk = 0;
																			$reply_count=0;
																			foreach($threads as $v) {
																				if($v->flags != 1 && $v->flags != 128 && $v->type != 'N') {
																					$chk = 1;
																					$bc = '#bce8f1';
																					$bgc = '#d9edf7';
																					$c = '#31708f';
																					if($v->type == 'M'){
																						$bc = '#ffab40';
																						$bgc = '#fff3e0';
																						$c = '#e65100';
																					}
																					if($v->type == 'R')
																						$reply_count++;
																			?>
																			<h5><span style="padding: 3px; border-color: <?=$bc?>; background-color: <?=$bgc?>;color:<?=$c?>"><?php echo $v->created; ?></span> <?php echo $v->body; ?></h5>
																			<?php			
																					}
																				}
																				if($chk == 0){
																					echo '<p><span style="background-color:#fcf8e3;color:#8a6d3b;padding:5px;">No Response</span></p>';
																				}
																			?>
																			<div>
																				<form method="post" action="addreply" enctype="multipart/form-data">	
																					<textarea style="margin-left: 6px;margin-top: 10px;width: 80%;height: 150px;" placeholder="Type your reply here" name="body" maxlength="600"></textarea>
																					<input type="hidden" name="thread_id" value="<?php echo $value->thread_id;?>">
																					<input type="hidden" name="ticket_number" value="<?php echo $value->ticket_id;?>">
																					<input type="hidden" name="user_id" value="<?php echo $value->user_id;?>">
																					<button style="margin-left: 6px; margin-top: 5px; border: 1px solid #dff0d8;color: #3c763d; background-color: #dff0d8; padding: 5px;" id="postreply">Post Reply</button>
																					<span class="reply">Max 600 characters</span>
																				</form>
																			</div>
																	</div>
																</div>
															</div>
															<div>
																<span class="reply"><?php echo ($reply_count==0) ? 'No Reply' : ($reply_count==1) ? $reply_count.' reply' : $reply_count.' replies'; ?></span>
																<?php if($nrc_array['new_reply_count'][$n] > 0) { ?> <span class="count" id="span_<?php echo $value->thread_id; ?>" style="margin-left: 4px;"><?php echo $nrc_array['new_reply_count'][$n]; ?> </span> <?php } ?>
															</div>
														</div>
													</td>
													<td>
														<?php if($value->status_id == 1) { ?>
															<span class="label label-danger">Open</span>
														<?php } else if($value->status_id == 3) { ?>
															<span class="label label-success">Closed</span>
														<?php } ?>
													</td>
													<td><?php echo date('d-m-Y', strtotime($value->created)); ?></td>
												</tr>
								<?php 			$n++;
											}
										}
										else {
											echo '<tr>
													<td colspan="5">No records found</td>
													</tr>';
										}

								?>
								</tbody>
							</table>
						</div>
						<div style="font-size:12px;"> 
							<?php if($total_rows > 0) echo 'Total '.$total_rows.' records'; ?>
						</div>
						<div align="right">
							<ul class='pagination text-center' id="pagination">
							<?php 
								if(!empty($total_pages) && $total_pages > 1):
									for($i=1; $i<=$total_pages; $i++):
										if($i == 1):?>
											<li class='active' id="<?php echo $i;?>"><a href='#'><?php echo $i;?></a></li>
										<?php else:?>
											<li id="<?php echo $i;?>"><a href='#'><?php echo $i;?></a></li>									
										<?php endif;?>
									<?php endfor;
								endif;
							?>
							</ul>
						</div>
					</div>
				</div>
			</div>
    	</div>
	</div>

	<script>
		jQuery(document).ready(function() {
			jQuery("#pagination li").click(function(e){
				e.preventDefault();
				jQuery("#pagination li").removeClass('active');
				jQuery(this).addClass('active');
				var search_val = $("#search_term").val();
				//alert(search_val);
				var pageNum = this.id;
				if(search_val == '') {
					$.ajax({
						type: 'GET',
						url : "supportTicketsPagination/"+pageNum,
						dataType: "html",
						success: function(data) {
							//console.log(data);
							$('#target-content').html(data);
						}                              
					});
				}
				else {
					$.ajax({
						type: 'GET',
						url : "searchTicketsPagination/"+pageNum+"/"+search_val,
						dataType: "html",
						success: function(data) {
							//console.log(data);
							$('#target-content').html(data);
						}                              
					});
				}
			});

		});

		function setFlagRead(ticket_id, new_reply_count) {
			if(new_reply_count > 0) {
				$.ajax({
					type: 'POST',
					url : "updateTicketsReadFlag/"+ticket_id,
					dataType: "html",
					success: function(data) {
						//console.log(data);
						if(data == "Success")
							$("#span_"+ticket_id).hide();
					}
				});
			}
		}
	</script>
	<?php //The footer items
		$this->load->view('footer');?>

<?php //$this->load->view('custom_html');?>
<?php //Javascript files , good to include at bottom
	//$this->load->view('include_js');?>

</body>
</html>