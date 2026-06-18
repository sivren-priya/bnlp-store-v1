<div id="header">
	<?php $this->load->view('logged'); ?>
	
	<h1 id="logo">
		<?php 
		//Does an application logo exist , this was uploaded from settings > general page
		if( get_option('application_logo') )
		{
			$path = "files/images/" . get_option('application_logo');
			
			if(file_exists($path))
			{
				echo "<img src=\"$path\"/>";
			}
			else
			{
				//Echo the text
				echo non_empty( get_option('application_title') , config_item('application_title') , 'Application');
			}
		}
		else
		{
			//Echo the text
			echo non_empty( get_option('application_title') , config_item('application_title') , 'Application');
		}
		?>
	</h1>

</div>
