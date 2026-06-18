<?php

$total_js = "";

$files = glob("controls/*.js");
/*
$files = array(
	'controls/date.js' ,
	'controls/dropdown.js' ,
	'controls/external.js' ,
	'controls/file.js' ,
	'controls/multientry.js' ,
	'controls/numeric.js' ,
	'controls/tree.js' ,
);
*/
foreach($files as $filename)
{
    $total_js .= "\n//Now reading $filename \n";
    $total_js .= file_get_contents($filename);
    $total_js .= "\n//$filename done \n";
}


//Custom headers
header("content-type: application/x-javascript");
echo $total_js;