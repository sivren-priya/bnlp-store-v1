<?php
ob_start();
	?>
	<table class='data_grid_master'>
		<tr>
			<td style="vertical-align:top;">

			<?php
				echo $this->get_data_grid();
			?>

			</td>

		</tr>
	</table>

		<?php

$content = ob_get_contents();
ob_end_clean();

$this->load->view('basict' , array('title' => 'group report' , 'content' => $content));
