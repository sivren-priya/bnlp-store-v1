<div class="pulley">

	<div class="heading"><?php echo $this->module; ?> Information
		<div class="context_menu">
			<span class="context_menu_on"><?php echo translate('Menu'); ?></span>

			<?php if(is_array($this->context_menu)) { ?>

			<div>
				<ul>

					<?php
					if( $this->get_permission('edit') and $this->context_menu['edit'] and $this->get_config('disable_edit') !== 1 and $this->get_config('disable_edit') !== true)
					{
						$label = translate($this->context_menu['edit']);
						$link = "{$this->class_name}/edit?{$this->primary_key}={$id}";
				
						/*
							What is being done here ??
							Fun ? OK
						*/
						$link = preg_replace('@\{([^\{\}]*)\}@sie' , "\$orig_row['\${1}']" , $link);
						
						echo "<li>".anchor(site_url($link) , $label, 0, array('class'=>'editbutton'))."</li>";
					?>

					

					<?php
					}

					foreach($this->context_menu as $name => $prop)
					{
						if($name == 'edit') 
						{
							continue;
						}
	
						$label = translate($prop['label']);
						$link = $prop['link'];
					
						$link = preg_replace('@\{([^\{\}]*)\}@sie' , "\$p['\${1}']" , $link);
					?>

					<li><?php echo anchor( site_url($link) , $label, 1); ?></li>

					<?php } ?>

				</ul>
			</div>

			<?php } ?>

		</div>

	</div>

	<table class="unit_table">

	<?php
		//Print the fields first
		foreach($v as $field => $prop)
		{
	?>

		<tr>
			<td><b><?php echo $prop['label']; ?></b></td>
			<td><?php echo $p[$field]; ?></td>
		</tr>

	<?php
		}
		
		//PRINT POST HEADING VALUES
		foreach($this->post_head as $h => $v)
		{
	?>

			<tr>
				<td><b><?php echo $h; ?></b></td>
				<td><?php echo $p[$v]; ?></td>
			</tr>

	<?php } ?>

	</table>

</div>
