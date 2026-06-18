
<div class="actions_parent">

	<a class="show_actions"><?php echo translate('Actions'); ?><b>&#9660;</b></a>

	<ul class="actions">

		<!--<li>
			<a onclick="$('#report_form').dialog('open')"><?php echo translate('Add to Reports'); ?></a>
		</li>-->

		<?php if($this->get_permission('bookmark')){ ?>

		<li>
			<a onclick="$('#bookmark_form').dialog('open')"><?php echo translate('Bookmark Page'); ?></a>
		</li>

		<?php } if($this->get_permission('search') and $this->get_config('enable_filter_box') != '0') { ?>

		<li>
			<a onclick="$('#search_table').dialog('open')"><?php echo translate('Advanced Search'); ?></a>
		</li>

		<?php } /*if($this->get_permission('custom_view') and $this->get_config('enable_custom_view') != '0' || true) { ?>

		<li>
			<a onclick="$('#custom_view_table').dialog('open')"><?php echo translate('Custom View'); ?></a>
		</li>

		<?php }*/ if($this->get_permission('cumulation') and $this->get_config('enable_cumulation_box') != '0') { ?>

		<li>
			<a onclick="$('#report_table').dialog('open')"><?php echo translate('Reporting'); ?></a>
		</li>

		

		<?php } if($this->get_permission('dashboard')) { ?>

		<li>
			<a onclick="$('#dashboard_form').dialog('open')"><?php echo translate('Add to Dashboard'); ?></a>
		</li>

		<?php }
		if($this->get_permission('print'))
		{
			if($this->called_method == "cumulation")
			{
				echo "<li><a href=\"{$this->class_name}/{$this->called_method}/1/?" . makeurl($_GET) . "\" target=\"_blank\">" . translate('Print') . "</a></li>";
			}
			else
			{
				echo "<li><a href=\"{$this->class_name}/_print/{$this->called_method}?" . makeurl($_GET) . "\" target=\"_blank\">" . translate('Print') . "</a></li>";			
			}
		}
		?>

		<?php if($this->get_permission('export')) { ?>

		<li>
			<a onclick="$('#export_form').dialog('open')"><?php echo translate('Export Data'); ?></a>
		</li>

		<?php } 
		
		if($this->get_permission('import')) 
		{ 
			?>
			<li><a onclick="$('#import_form').dialog('open')"><?php echo translate('Import Data'); ?></a></li>
			<?php
		} 
		
		if($this->get_permission('configure')) 
		{ 
			?>
			<li><a href="<?php echo site_url($this->class_name.'/configure'); ?>" ><?php echo translate('Configure'); ?></a></li>
			<?php 
		} 
		
		if($this->get_permission('alert')) 
		{ 
			?>
			<li><a onclick="$('#alert_table').dialog('open');"><?php echo translate('Create Alert'); ?></a></li>
			<?php 
		} 
		
		?>

	</ul>

</div>
