<?php

ob_start();
if(!is_ajax_request())
{
 
?>

	<?php 
		$this->bm->start('print_data_table_ob');

		$this->print_tool_divs(); 
	?>
	
	<div class="page_heading">
		<h1 class="pagetitle">Online Application » Search<?php //echo $title; ?></h1>
		
		<div class="table_top">
			<?php
				if($this->get_permission('quick_search'))
				{
					//Quick Search widget
					echo $this->print_quick_search_box();
				}
				
				// Printer#print_toolbox
				echo $this->print_toolbox(); 
				?>
				<div class="blue_button nok" style="margin: 0 0 0 5px;" onclick="redirectme('4');">Expired</div>
				<div class="blue_button nok" style="margin: 0 0 0 5px;" onclick="redirectme('0');">Pending</div>
				<div class="blue_button nok" style="margin: 0 0 0 5px;" onclick="redirectme('2');">Rejected</div>
				<div class="blue_button nok" style="margin: 0 0 0 5px;" onclick="redirectme('3');">Cancelled</div>
				<div class="blue_button nok" style="margin: 0 0 0 5px;" onclick="redirectme('1');">Approved</div>
				<?php
			?>
		</div>
	
		<?php
			if(strlen($description))
			{
				echo "<span style=\"clear: both; display: block; margin-left: 2px;\">$description</span>";
			}
		?>
	
	<div style="clear:both;"></div>
	</div>
	
	<?php
	}
	//Filter box please
	if(count($this->_smart_search_fields))
	{
		$links = array();
		
		//prepare the links to cancel the search criteria at one click , with a cross mark ?
		foreach($this->ss_record as $field => $value)
		{
			$links[$field] = "$field : $value ( <a href=\"". site_url($this->class_name.'/search?' . makeurl($_GET , "$field=")) . "\">X</a> )";
		}
	?>
	<div id="smart_search">
		<div class="input_section">
			
			<h1 class="input_section_h">Search [ <?php echo implode(' , ',$links); ?> ]</h1>
			
			<div class="input_section_fields">
			
			<form action="<?php echo site_url($this->class_name.'/search'); ?>">
			
			<table class="entry">
			
			<?php
				$c = 0;
				foreach($this->_smart_search_controls as $name => $control)
				{
					if($c%2 == 0)
					{
						echo "<tr>";
					}
					
					if(!is_array($control))
					{
						echo "<th class=\"entrylabel\">".$control->get_property('label')." : </th><td class=\"control_holder\" >
						<table>
						<tr>
						<td>
							".$control->draw()."
						</td>
						<td>
						<input type=\"checkbox\" /> Exact
						</td>
						</tr>
						</table>
						</td>";
					}
					else
					{
						//date controls etc
						echo "
							<th class=\"entrylabel\">".$control[0]->get_property('label')." : </th><td class=\"control_holder\" >
							<table style=\"border:none;\">
								<tr>
									<td style=\"border:none; padding:0;\">".$control[0]->draw()."</td><td style=\"border:none; vertical-align:middle;  padding:0;\"><b>-</b></td>
									<td style=\"border:none;  padding:0;\">".$control[1]->draw()."</td>
								</tr>
							</table>
							</td>";
					}
						
					if($c%2 == 1)
					{
						echo "</tr>";
					}
					
					$c++;
				}
			?>
			
			<tr>
				<td colspan="4" style="text-align:center;">
					<input type="submit" name="submit" value="Search" class="save" />
					<input type="hidden" name="_search_type" value="smart" />
					<input type="hidden" name="cmode" value="<?php echo G('cmode'); ?>" />
				</td>
			</tr>
			</table>
			</form>
			</div>
		</div>
	</div>
	<?php
	}
	?>
	<table class='data_grid_master'>
		<tr>

			<?php
				if(strlen(G('pull_field')) and strlen(G('pull_value'))) {
					// Utilities#get_pulley
		?>

			<td class="pulley_td"><?php echo $this->get_pulley(G('pull_field') , G('pull_value')); ?></td>

			<?php } ?>

			<td style="vertical-align:top;">

			<?php
				if($view_mode == 'table')
				{
					// Display#get_data_grid
					echo $this->get_data_grid();
				}
				else if($view_mode == 'list')
				{
					echo $this->get_data_list();
				}
			?>

			</td>

		</tr>
	</table>
<script type="text/javascript">
	function redirectme(vv){
		location.href='<?php echo site_url()."/online_application_cap/?loanstatus=" ?>'+vv;
	}
	
	$(".cm_call").click(function(){
		var c=confirm("Are you sure, you want to call?");
		if(!c){
			return false;
		}
	});
</script>
<style type="text/css">
	.hidedate{ display: none; }
	/*.actions_parent{ display: none; }*/
	.blue_button {
	    background: -webkit-linear-gradient(#27A8A8, #278383);
	    background: -moz-linear-gradient(#27A8A8, #278383);
	    background: linear-gradient(#27A8A8, #278383);
	    display: inline-block;
	    color: white;
	    border-radius: 3px;
	    padding: 7px 10px 7px 10px;
	    margin-bottom: 10px;
	    line-height: 12px;
	    text-transform: uppercase;
	    text-decoration: none;
	    text-align: center;
	    border: 0 none;
	    font-weight: bold;
	    cursor: pointer;
	    font-size: 11px;
	    
	}
</style>
	<?php $this->bm->stop('print_data_table_ob'); ?>
	
	<?php
	if(!is_ajax_request())
	{
		?>
		</div>
		<?php
	}

$content = ob_get_contents();
ob_end_clean();

$content .= $custom_bottom_content;

$this->load->view('basic' , array('content' => $content));
