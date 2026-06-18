<?php $this->load->view('doctype'); ?>
<head>
	<title><?php echo $title; ?></title>
	<?php $this->load->view('includes'); ?>
</head>
<body id = "print">

<div id="wrapper">
	<div class="content" id="<?php echo $this->class_name; ?>_content">
		<?php 
			//The session messages - success , info , error
			echo $this->message->get_session_messages();
		?>
		
		<?php 
			//The main content of this page
			echo $content; 
		?>
	
	</div>
</div>
<?php 
	//Javascript files , good to include at bottom
	$this->load->view('include_js'); 
?>
</body>
</html>
