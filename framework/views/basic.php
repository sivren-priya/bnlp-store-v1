<?php
/**
	@brief
	Basic page generation template
	
	@details
	Just provide the contents and it will generate a framework based page using the contents
*/
?>
<?php $this->load->view('doctype'); ?>
<head>
	<title><?php echo $title; ?></title>
	<?php $this->load->view('includes'); 
	//$this->load->view('include_js'); 
	?>
</head>
<body class="<?php echo "module_".strtolower(str_replace(" ", "_", $title)); ?>">

<?php $this->load->view('header' , array() , false , true); ?>

<div id="wrapper">
	
	<?php 
		//The top red menu
		$this->load->view('topmenu'); 
	?>
	
	
	<div class="content" id="class_<?php echo $this->class_name; ?>_content">
		<div id="session_message">
		<?php 
			//The session messages - success , info , error
			echo $this->message->get_session_messages();
		?>
		</div>
		<?php 
			//The main content of this page
			echo $content; 
		?>
	
	</div>
	
	<?php 
		//The footer items
		$this->load->view('footer'); 
	?>
</div>

<?php
	$this->load->view('custom_html'); 
?>
<?php 
	//Javascript files , good to include at bottom
	$this->load->view('include_js'); 
?>
<script>
	    	/* console.log("invoked mlcb balance update");
			var old_PtsBal = $('li.contain.mlcb_PtsBal .fr').text();
			var old_FreSrc = $('li.contain.mlcb_FreSrc .fr').text();
			
			$('li.contain.mlcb_PtsBal .fr, li.contain.mlcb_FreSrc .fr').text('Loading...');
			
			$.post(site_url('reports/mlcb_gss_today'), function(data){
				if(data) {
					$('li.contain.mlcb_PtsBal .fr').text('$'+data.PtsBal);
					$('li.contain.mlcb_FreSrc .fr').text(data.FreSrc);
				}
				else {
					$('li.contain.mlcb_PtsBal .fr').text(old_PtsBal);
					$('li.contain.mlcb_FreSrc .fr').text(old_FreSrc);
				}
			}, 'json'); */
</script>
</body>
</html>
