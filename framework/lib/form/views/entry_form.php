<form method="post" id="<?php echo $this->class_name; ?>_<?php echo strtolower($type); ?>_form" onSubmit="return formSubmit('entry_form');" enctype="<?php echo $this->enctype; ?>" class="entry_form no_resubmit <?php echo $this->class_name; ?>_entry_form" data-type="<?php echo strtolower($type); ?>" data-id="<?php echo $form_id; ?>">
	
	<input type="hidden" name="_form_name" value="<?php echo $this->form_name; ?>" />
	<input type="hidden" name="module-view" value="<?php echo $this->view; ?>" />
	<input type="hidden" name="_class_name" value="<?php echo $this->class_name; ?>" />

	<table class="entry_form_table">
		<tr>

		<?php
		if(strlen(G('pull_field')) and strlen(G('pull_value'))) 
		{
			$pull_field = G('pull_field'); $pull_value = G('pull_value');
				
			// Readonly field for contact 
			$this->set_input($pull_field , $pull_value);
			$this->set_input_control_property($pull_field , 'readonly' , true);      
			?>

			<td class="pulley_td"><?php $this->get_pulley($pull_field, $pull_value); ?></td>

		<?php } ?>
	
		<td style="vertical-align:top;" class="tabbed_pages"><?php $this->load_view('entry_table'); ?></td>

		</tr>
	</table>
	
	<?php 
	if($this->submit_buttons != "false") 
	{ 
		?>
		<div class="go">
			Fields marked as * are mandatory<br />
			<input type="submit" name="submit_save_back" value="<?php echo translate('Save+Back'); ?>" class="save">
			
			<?php
			if($this->get_config('disable_add') !== 1)
			{
				echo '<input type="submit" name="submit_save_new" value="'.translate('Save+New').'" class="save">';
			}
			?>
			<?php
			/*
			<input type="submit" name="submit_save_stay" value="<?php echo translate('Save+Stay'); ?>" class="save">
			*/
			?>
			<input type="reset" value="<?php echo translate('Clear'); ?>" class="clear"/>
		</div>
		<?php 
	} 
	?>
	
	<?php
		//If editing a entry then the form should have the key of the row being edited
		if($this->form_type =='edit')
		{
			echo "<input type=\"hidden\" name=\"primary_key\" value=\"{$this->edit_key}\" />";
		}
	?>

</form>
<div class="history_information"></div>
