<div id="idle_dialog">

</div>
<div id="footer">
	<?php echo get_option('application_title'); ?>  - <?php echo translate('Developed by'); ?> <a href="http://www.omikron.in/" target="_blank">Omikron</a>
	<br />
 	
 	<?php 
 		//if(ENVIRONMENT == 'development' or ENVIRONMENT == 'testing' or is_root())
 		//{
 			echo translate('Generated in').': '.round(microtime(true) - $GLOBALS['start_time'], 5).' '.translate('seconds'); 
 		//}
 	?>
</div>

<div id="progressbar">
</div>

<?php

if(get_option('enable_profiler') == '1')
{
	$total = microtime(true) - $GLOBALS['start_time'];
	
	global $BM;
	echo "<table class='report'>";
	echo "<tr><th>Function</th><th>Self Time</th><th>Percentage</th><th>Overall</th></tr>";
	$c = 0;
	foreach($BM->get_all_durations() as $name => $prop)
	{
		if($c == 0)
		{
			$start_overall = $prop['overall'];
		}
		$depth = $prop['depth'];
		$d = '';
		for($i = 0; $i < $depth ; $i++)
		{
			$d .= ' - - ';
		}
		$percent = number_format($prop['used']/$total * 100 , 2);
		echo "<tr><td>{$d}$name</td><td>{$prop['used']}</td><td>$percent</td><td>{$prop['overall']}</td></tr>";
		
		$c++;
	}
	echo "</table>";
	
	$load_percent = number_format( $start_overall / $total * 100 , 2);
	echo $start_overall. ' used before processing starts which is : ' . $load_percent;
	//echo "total time : ".$BM->total_time;
	
	echo "<br />loadavg load : ". file_get_contents('/proc/loadavg');
	
	echo "<br />Uptime metrics : <br />";
	
	//GET SERVER LOADS
	$loadresult = @exec('uptime');
	preg_match("/averages?: ([0-9\.]+),[\s]+([0-9\.]+),[\s]+([0-9\.]+)/",$loadresult,$avgs);
	
	//GET SERVER UPTIME
	$uptime = explode(' up ', $loadresult);
	$uptime = explode(',', $uptime[1]);
	$uptime = $uptime[0].', '.$uptime[1];
	$data .= "Server Load Averages $avgs[1], $avgs[2], $avgs[3]\n";
	$data .= "Server Uptime $uptime";
	echo $data;
	echo "<br /> uptime output : $loadresult";
}

