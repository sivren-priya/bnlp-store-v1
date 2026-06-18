<?php $this->load->view('doctype'); ?>
<head>
	<title><?php echo translate('Login'); ?></title>
	<?php $this->load->view('includes'); ?>
</head>
<body>
	<form method="post" class="login">
		<h1><?php echo get_option('application_logo') ? "<img src='".BASEURL."files/images/".get_option('application_logo')."'/>" : non_empty(get_option('application_title') , config_item('application_title') , 'CRM'); ?></h1>
		<?php 
		//Echo any session messages
		echo $this->message->get_session_messages();
		/*
		if($message) 
		{ 
		?><h3 class="login_message"><?=$message?></h3><?php 
		} */
		?>
		<div>
			<p><?php echo translate('Username:'); ?> <br /><input type="text" name="username" value="" id="username" class="logininput" autocomplete="off" /></p>
			<p><?php echo translate('Password:'); ?> <br /><input type="password" name="password" value="" id="password" class="logininput" /></p>
			
			<?php if(get_option('online_application_cap')) { ?>
			<p><?php echo translate('Counter:'); ?> <br />
				<select name="counter" class="logininput">
					<option value="">Select</option>
				<?php
					$counter_name = $this->db->query("SELECT counter_name,id from qms_counters order by counter_name");
					$rows = array();
							if(mysqli_num_rows($counter_name) >0){
								while($r = mysqli_fetch_assoc($counter_name)){
									//echo $r['counter_name']."<br>"; 
									$name = $r['counter_name'];
									$id = $r['id'];
									echo "<option value='$id'>$name</option>";   
								}
					}
				?>
				</select>
			</p>
			<?php } ?>
			<?php
			if(get_option("show_branch_selection")){
				$branch_hash = $this->db->get_hash(
					"SELECT id, branch_name
					FROM branch");
					
				
				?>
				<p><?php echo translate('Branch:'); ?> <br />
				<select name="branch_session" class="logininput">
					<option value="">Select</option>
				<?php 
					foreach($branch_hash as $k=>$v){
						echo "<option value='$k'>$v</option>";   
					}
				?>	
				</select>				
				<?php
				
			}
			
			?>
			<p>
				<input type="submit" name="submit" value="Login" id="submit" class="fr"/>
				<span class="rme"><input type="checkbox" name="remember" class="fl"/>Remember Me</span>
			</p>
		</div>
	</form>
	<?php $this->load->view('footer'); ?>
	<?php $this->load->view('include_js'); ?>
</body>
</html>
