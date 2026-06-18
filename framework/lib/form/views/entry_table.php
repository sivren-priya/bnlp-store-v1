<!-- the full container of tab headings and tabs themselves -->

<div class="tabbed_pages">

<!-- Print The Tabs -->
<ul id="input_page_h">

<?php

$s = $this->secondary_modules;
		
/*
	Load other modules according to rules
*/
$sc = array();
$rules = array();

$pkv = $this->edit_key;

$a = 0;
foreach($this->input_controls as $page => $sections) 
{
	if(is_int($page)) 
	{
		$page = $this->module . " Information";
	}
	?>

	<li <?php echo ($a == 0) ? 'class="active"' : ''; ?>><?php echo translate($page); ?></li>

	<?php
	$a++;
}

if($this->called_method == 'detailed_view')
{
	foreach($s as $m => $o)
	{
		$label = make_title($m);
		if(is_array($o))
		{
			$label = non_empty($o['label'] , make_title($m));
		}
		
		echo "<li style=\"background:#9AB5E7;\">".translate($label)."</li>";
	}
}

?>

</ul>

<!-- div id input_box begins here -->
<div id="input_box">

<?php

$a = 0;

//Pages first
foreach($this->input_controls as $page => $sections) 
{
	$style = ($a > 0) ? 'style="display:none;"' : '';
	// Create a new div for page
	echo "<div class=\"input_page input_page_".strtolower($page)."\" $style>";
			
	foreach($sections as $section => $fields) 
	{
		if(is_int($section))
		{
			$section = $this->module . " Information";
		}
		else 
		{
			$section = $section;
		}

		?>

	<div class="input_section" id="<?php echo str_replace(' ', '', $section); ?>_input_section">
		<!-- Print the Input Sections -->
		<h1 class="input_section_h"><?php echo translate($section); ?></h1>

		<div class="input_section_fields">

			<table class="entry">

			<?php				
			$fc = 0;
			$consumed_cells = 0;
			$inputs = array_values($fields);
			
			foreach($fields as $name => $i)
			{
				//Increment field count
				$fc++;
				
				if($consumed_cells == 0)
				{
					echo "<tr>";
				}
				
				//If any rule applied that is not optional then field is required
				$rules = explode( '|', $i->get_property('rules') );
				$required = array_intersect($rules, array('required' , 'valid_date' , 'valid_time' , 'integer'));
				$required = count($required) ? '*' : '';
				
				//Label
				$label = $i->get_property('label');
				$name = $i->get_name();
				$label_class = (isset($this->validation_errors[$name])) ? 'red' : '';
				
				#Width can now be 1, 2, 3, 4 - Yes, upto 
				$width = $i->get_property('width') ? $i->get_property('width') : 'half';
				if($width == "half") 
				{
					$width = 2;
				}
				if($width == "full") 
				{
					$width = 4;
				}
				
				#In total there are 8 cells for max 4 input controls
				$cells = $width*2;
				
				#Colspan for the TR width
				$colspan = $cells - 1;
				
				#Consumed cells[gets empty when 8 cells are consumed]
				$consumed_cells += $cells;
				$available_width = 8-$consumed_cells;


				//If there is a NEXT input
				if($inputs[$fc])
				{
					//Get the width of the NEXT input
					$next_element_width = $inputs[$fc]->get_property('width') ? $inputs[$fc]->get_property('width') : 'half';
					if($next_element_width == "half") $next_element_width = 2;
					if($next_element_width == "full") $next_element_width = 4;
					
					$next_element_cells = $next_element_width*2;
					//Debug: echo "Next elem cells: $next_element_cells, Available $available_width<br />";
					if($next_element_cells > $available_width && $consumed_cells < 8)
					{
						$colspan += $available_width;
						$consumed_cells = 8;
					}
				}
				//Debug: echo "$name Width: $width, Consumed: $consumed_cells, Colspan: $colspan<br />";

				?>

				<th class="entrylabel <?php echo $label_class; ?>">
					<label for="<?php echo $name; ?>"><?php echo $required . ' ' . $label; ?></label>
				</th>
				
				<td class="control_holder <?php echo "colspan{$colspan}"; ?>" colspan="<?php echo $colspan; ?>" data-class="<?php echo $this->class_name; ?>" data-control="<?php echo $name; ?>">

				<!-- Draw the control -->
				<?php echo $i->draw(); ?>
				</td>

				<?php
					
					//Close row of the input control
					if($consumed_cells == 8)
					{
						echo "</tr>\n";
						$consumed_cells = 0;
					}
			}
		
		//Add a blank td at last if the last input control has 'half' width
		if($available_width) {
		$last_colspan = $available_width - 1;
	?>

	<th class="noborder" colspan="<?php echo $last_colspan; ?>"></th>
	<td></td>
	</tr>
	
	<?php } ?>

			</table>

		</div>
		<!-- End of input_section_fields-->
	</div>
	<!-- End of input_section-->
	
	<?php
	//End of input section
	}
	?>

</div>
<!-- End of input_page-->
	<?php 
	$a++; 
	} 

/**
	Show secondary modules , for edit type forms
*/

if($this->called_method == 'detailed_view')
{
	$s = $this->secondary_modules;
	
	foreach($s as $m => $f)
	{
		
		echo "<div class=\"input_page\" style=\"display:none;\">\n";
		echo "<div class=\"input_section\">\n";
		
		$this->get_secondary_module($m , $pkv);
		
		echo "</div>\n</div>\n";
	}
}

?>

</div>
<!-- div id input_box closes here -->

</div>
<!-- tab container closes here -->