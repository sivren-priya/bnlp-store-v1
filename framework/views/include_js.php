<?php

//List of js files to include
$js = array(
	'ui/jquery-ui-1.8.4.custom.min.js' ,
	'fixedheader/jquery.fixedtableheader-1-0-2.min.js' ,
	'autonumeric/autoNumeric.js' ,
	//'capitalize/jquery.capitalize.js' ,
	
	//'jquery-treeview/jquery.treeview.js' ,
	//'watermark/jquery.updnWatermark.js' ,
	
	//Livequery plugin
	'jquery.livequery.min.js' ,
	
	'form-validation/js/jquery.validationEngine.js' ,
	'form-validation/js/languages/jquery.validationEngine-en.js' ,
	
	//HighCharts
	'highcharts/highcharts.src.js' ,
	'highcharts/modules/exporting.js' ,
	
	'simpletip/jquery.simpletip-1.3.1.pack.js' ,
	'jquery.blockUI.js' ,
	
	//'jquery-form/jquery.form.js' ,
	
	//Nest Control tree gerator
	//'jquery.checktree.js', 
	
	// Sort Elements
	//'sortelements/sort.js' ,
	
	//'sidebar/jquery.sidebar.js' ,
	
	//'flowplayer/flowplayer-3.2.6.min.js' ,
	
	//Filament group date range
	'date_range/js/date.js' ,
	//'date_range/js/daterangepicker.jQuery.js' ,
		
	'php.default.min.js' ,
	
	//'table_resize.js' ,
	
	
	//Custom js files
	'main.js' ,
	'form/js.php' ,
	
	'widget.js' ,
	'generic.js' ,
	'ui.js' ,
	//'date.js' ,
	'helper.js' ,
	//'ajax.js' ,
);

if( defined('AJAX') && AJAX === false ) 
{
	 
}
else 
{ 
	$js[] = 'ajax.js'; 
}

foreach($js as $j)
{
	//$url = site_url('serve_static/serve/js?file='.urlencode("js/$j"));
	echo "<script src=\"".EXTERNAL."js/$j\"></script>";
	//echo "<script src=\"$url\"></script>";
}

//Config js file
echo "<script src=\"" . site_url('jscript/load/config') . "\"></script>";

//Custom js file
echo "<script src=\"" . site_url('jscript/load/custom') . "\"></script>";

//require_once APPPATH.'res/controllers.php';
echo "<script>var controller_keywords = new Array($controller_keywords);</script>";

//require_once('tiny_mce.php');
?>

<script>
//On Load
$(document).ready(function() {
	//Initialise the widgets
	//set_session_option('screen_width' , $(window).width());
});
</script>
