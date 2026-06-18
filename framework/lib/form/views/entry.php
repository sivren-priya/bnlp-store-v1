<!doctype html>
<html>

<head>
	<title><?php echo $type." ".$this->module; ?> Entry</title>
	<?php $this->load->view('includes'); ?>
</head>
<body>

	<?php $this->load->view('header'); ?>

	<div id="wrapper">

		<?php $this->load->view('topmenu'); ?>

		<div class="content" id="class_<?php echo $this->class_name; ?>_content">
			
			<div id="session_message">
				<?php echo $this->message->get_session_messages(); ?>
			</div>
			
			<div class="page_heading">
				<h1 class="pagetitle"><?php echo $this->module." &raquo; ".$type; ?></h1>
				<div class="table_top">
				<?php
					if($type == "Edit")
					{
						$this->print_button_duplicate($this->edit_key);
						$this->print_button_add();
					}
				?>
				</div>
				<div style="clear:both;"></div>
			</div>
				
			<div id='info_box'></div>
				
				<?php
					
					$this->load_view('entry_form' , array('type' => $type));
					
					/*
					//Load secondary modules on edit pages
					if($this->form_type =='edit')
					{
						echo $this->load_secondary_modules($this->edit_key);
					}
					*/
				?>

		</div>
		<!-- content end -->

	</div>
	<!-- wrapper end -->
	
<?php $this->load->view('footer'); ?>
		
<?php $this->load->view('include_js'); ?>

<script>
<?php 
	//Highlight any erroneous fields
	$field = array_shift(array_keys($this->validation_errors));
	$field = strlen( $field ) ? $field : array_shift(array_keys($this->_input_controls)) ;
	echo "$(function() { $('input[name=$field]').focus() } )";
?>
</script>

</body>
</html>
