<?php

if(!is_ajax_request())
{
?>
<!DOCTYPE html>
<html>
<head>
	<title><?php echo $title; ?></title>
	<?php $this->load->view('includes'); ?>
</head>
<body>
<?php $this->load->view('header' , array() , false , true); ?>
<div id="wrapper">
	<?php //The top red menu
		$this->load->view('topmenu'); 
	?>
	<div class="content" id="class_<?php echo $this->class_name; ?>_content">
		<?php
		
		}
		?>
		<?php
			//The session messages - success , info , error
			echo $this->message->get_session_messages();
			
			$this->load_view('email_form'); 
			/*
				Start a form
			*/
			//if( $this->get_permission('bulk_action') and  $this->get_config('bulk_action') !== 0 and $this->get_config('print_bulk_action_form') !== false)
			{
				//echo $this->print_bulk_action_form();
			}
			
			echo $this->generate_bulk_action_forms();
		?>

		<div class="page_heading">
			
			<div id='info_box'></div>
			<input type="hidden" id="module-view" value="<?php echo $this->view; ?>" />
			<h1 class="pagetitle"><?php echo $title; ?></h1>
			<div class="table_top">
			
			<?php 
				
				echo "<a href=\"$url_next\" class=\"next_button\" >".translate('Next')."<span class=\"icon\">&raquo;</span></a>";
				echo "<a href=\"$url_prev\" class=\"previous_button\" ><span class=\"icon\">&laquo;</span>".translate('Previous')."</a> ";
				
				// Printer#print_button_duplicate
				$this->print_button_duplicate($this->edit_key);
				// Printer#print_button_add
				$this->print_button_add();
			?>
			
			</div>
			
			<div style="clear:both;"></div>
		</div>

		<table style="width:100%;">
			<tr>

				<td>

					<table style="width:100%;">

						<tr>

						<?php if(strlen(G('pull_field')) and strlen(G('pull_value'))) { ?>

							<td class="pulley_td"><?php $this->get_pulley(G('pull_field') , G('pull_value')); ?></td>

						<?php } ?>
				
						<td style="vertical-align:top;" class="tabbed_pages"><?php $this->load_view('entry_table'); ?></td>

						</tr>

					</table>

				</td>

				<?php
				
				if(is_array($this->context_menu) && count($this->context_menu))
				{
					?>
				
				<td style="width:225px; padding-top:21px;">
					
					<?php echo $this->print_bulk_action_form(); ?>
					
					<div class="section_box">

						<div class="input_section">
					
							<h1 class="input_section_h"><?php echo translate('For this entry'); ?></h1>

							<div class="input_section_fields">
								
								<input type="hidden" value="<?php echo $this->edit_key; ?>" name="id[]"  />

								<table class="entry_actions">

								<?php
							
								//Edit link of context menu
								if($this->get_permission('edit') == TRUE  and  $this->context_menu['edit'])
								{
									$this->load->library('uri');
							
									if(strlen(G('pull_field')) and strlen(G('pull_value')) and $this->class_name == $this->uri->get_class())
									{
										$pull_field = G('pull_field');
										$pull_value = G('pull_value');
								
										$str = "pull_field=$pull_field&amp;pull_value=$pull_value";
									}
							
									$label = translate($this->context_menu['edit']);
									
									$link = "{$this->class_name}/edit?{$this->primary_key}={{$this->primary_key}}&amp;$str";
							
									$link = preg_replace('@\{([^\{\}]*)\}@sie' , "\$r['\${1}']" , $link);
									
									echo "<tr><td>" . anchor( site_url($link) , $label, 0, array('class'=>'editbutton')) . "</td><td class=\"iconsize\">" . anchor( site_url($link) , '[+]' , 1) . "</td></tr>";
							
								}
								
								//The context menu only things
								foreach($this->context_menu as $name => $prop)
								{
									//edit has already been printed above
									if($name == 'edit') 
									{
										continue;
									}

									$label = $prop['label'];
									$link = $prop['link'];
							
									$link = preg_replace('@\{([^\{\}]*)\}@sie' , "\$r['\${1}']" , $link);
							
									echo "<tr><td>".anchor(site_url($link) , translate($label) )."</td><td>".anchor(site_url($link) , '[+]' , 1)."</td></tr>";
								}
								
								//Bulk action things
								
								//Now add the bulk actions to the context menu too
								foreach($this->bulk_action as $func => $label)
								{
									//Check permission of each bulk function , very important , for example delete may not be permitted for a role
									if( $this->get_permission($func) )
									{
										//Link to activate the bulk function
										if(is_string($label))
										{
											echo "<tr><td><a onclick=\"bulk_submit(this , 'detailed_view');\" data-label=\"$label\" data-method=\"$func\" data-class=\"{$this->class_name}\">$label</a></td><td></td></tr>";
										}
										
										else if(is_array($label))
										{
											
											/*
												There is a custom form
											*/
											if(isset($label['form']))
											{
												echo "<tr><td><a onclick=\"bulk_open_form(this , '$func' , '{$label['label']}' , 'detailed_view');\">{$label['label']}</a></td><td></td></tr>";
											}
											
											/*
												Not a custom form , just some additional attributes
											*/
											else
											{
												echo "<tr><td><a onclick=\"bulk_submit(this , 'detailed_view');\" data-label=\"{$label['label']}\" data-method=\"$func\" data-class=\"{$this->class_name}\" data-confirm=\"{$label['confirm']}\">{$label['label']}</a></td><td></td></tr>";
											}
										}
										
									}
									//Now increase the count of links in the context menu
									$count++;
								}
								
								?>

								</table>

							</div>
	
						</div>

					</div>

				</td>

			<?php } ?>

			</tr>

		</table>

		<?php
			//Secondary modules
			//echo $this->load_secondary_modules($this->edit_key);
			
		?>
	
	<?php

if(!is_ajax_request())
{
?>
	
	</div>



<?php $this->load->view('footer'); ?>
	
<?php $this->load->view('include_js'); ?>
</div>

</body>
</html>
<?php
}
?>
