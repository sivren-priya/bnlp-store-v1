<?php $this->load->view('doctype'); ?>
<head>
	<title><?php echo translate('Secure Authentication'); ?></title>
	<?php $this->load->view('includes'); ?>
</head>
<body>
	<form method="post" class="login">
		<h1><?php echo get_option('application_logo') ? "<img src='".BASEURL."files/images/".get_option('application_logo')."'/>" : non_empty(get_option('application_title') , config_item('application_title') , 'CRM'); ?></h1>
		
		<?php echo $this->message->get_session_messages(); ?>
		
		<?php 
		if($message) 
		{ 
			?><h3 class="login_message"><?=$message?></h3><?php } ?>
		<div>
			<p><?php echo translate('Enter Secure Code:'); ?> <br /><input type="text" name="token" id="token" class="logininput" /></p>
			<p>
				<input type="submit" name="submit" value="<?php echo translate('Submit'); ?>" id="submit" class="fr"/>
			</p>
		</div>
	</form>
	
	<form method="post" class="login">
		<div>
			<p>Please click the Send Secure Code button and enter the code received.</p>
			<p><input type="submit" name="submit_send_token" value="<?php echo translate('Send Secure Code'); ?>" class="button" /></p>
		</div>
	</form>
	<?php $this->load->view('footer'); ?>
	<?php $this->load->view('include_js'); ?>
</body>
</html>
