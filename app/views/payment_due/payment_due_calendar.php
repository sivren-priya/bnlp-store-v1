<?php 
$datediff = diff_date($opening_date, $closing_date);

$dues_cal=array();
foreach($dues as $key=>$value){
	foreach($value as $k=>$v){
			if(get_option("pdr_hide_loans_with_negative_due_amount")){
				$due_amount=preg_replace('#<a.*?>([^>]*)</a>#i', '$1', $v['due_amount']);
				$due_amount=str_replace('*','',$due_amount);
				$due_amount=str_replace('$','',$due_amount);
				$due_amount=floatval($due_amount);
				//print "enabled".$due_amount.'<br>';
				if($due_amount > 0){
					//print "greatter found ".$due_amount.'<br>';
					$dues_cal[$key][]=$v;
					
				}
			}else{
				$dues_cal[$key][]=$v;
			}
		
	}
}
//print "<pre>";print_r($dues_cal);die();
?>
					<div class="calendar">
						<div class="calendar_head">
							<div class="calendar_cell">Sun</div>
							<div class="calendar_cell">Mon</div>
							<div class="calendar_cell">Tue</div>
							<div class="calendar_cell">Wed</div>
							<div class="calendar_cell">Thu</div>
							<div class="calendar_cell">Fri</div>
							<div class="calendar_cell">Sat</div>
						</div>
						<div class="calendar_row">
						<?php
						$opening_day = date("w", strtotime($opening_date));
						for($i = 0; $i < $opening_day; $i++)
						{
							echo "<div class='calendar_cell'></div>";
						}
						for($i = 0; $i <= $datediff; $i++)
						{
							$tdclass = "";
							$date = date('Y-m-d', strtotime($opening_date . " + $i day"));
							$date_key = showdate($date, get_option('date_display_format' , '%d-%m-%Y'));
							
							if($date == date('Y-m-d')) $tdclass = "active";
							
							echo "<div class='calendar_cell $tdclass'>";
							if(count($dues_cal[$date_key]) > 0)
							{
								echo "<span class='grey'>$date_key</span><br /><br />";
								echo "<span class='calendar_due_count'>".count($dues_cal[$date_key])."</span> dues";
								echo "<span class='overlay'><table class='listing'>";
								foreach($dues_cal[$date_key] as $v)
								{
									echo "
									<tr class=\"agent_{$v['agent_id']} dues disbursement_{$v['disbursement_id']}\" data-disbursement_id=\"{$v['disbursement_id']}\">
										<td>{$v['account_number']}</td>
										<td style='width: 175px;'>{$v['borrower']}</td>
										<td>{$v['due_amount']}</td>
									</tr>";
								}
								echo "</table></span>";
							}
							echo "</div>";
							if(date("w", strtotime($date)) == 6)
							{
								echo "</div><div class=\"calendar_row\">";
							}
						}
						?>
						</div>
					</div>
