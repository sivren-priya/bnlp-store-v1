<meta charset="utf-8">
<base href="<?php echo BASEURL; ?>">

<?php 

//First session , then system default , then omikron
/* Modified Start by Sarmila B for SGP: Unable to Change Theme  */
//$theme = non_empty( session_get('theme') , get_option('theme') , 'omikron');
$theme = non_empty( session_get('theme') , get_option('theme') , 'blue2');
/* Modified end by Sarmila B for SGP: Unable to Change Theme  */

if( file_exists(APPPATH."/themes/$theme/css/style.css") )
{
	$style_css = "themes/$theme/css/style.css";
}
else
{
	$style_css = "themes/omikron/css/style.css";
}

if( file_exists(APPPATH."/themes/$theme/css/menu.css") )
{
	$menu_css = "themes/$theme/css/menu.css";
}
else
{
	$menu_css = "themes/omikron/css/menu.css";
}

$css_files = array(
	
	"themes/omikron/css/init.css" ,
	
	$style_css ,
	$menu_css ,

	"themes/omikron/css/common.css" ,
	
	//'js/autocomplete/jquery.autocomplete.css' ,
	
	"js/ui/css/ui-lightness/jquery-ui-1.8.4.custom.css" ,
	
	//'js/jquery-treeview/jquery.treeview.css' ,
	
	'js/form-validation/css/validationEngine.jquery.css' ,
	
	//'js/sidebar/css/sidebar.css' ,
	
	'js/date_range/css/ui.daterangepicker.css' ,
	
	
	//'themes/omikron/css/webrupee/font.css' ,
	
	//Keep override at last so that style , menu and plugin css can also be over ridden :)
	"themes/$theme/css/override.css" ,
);

foreach($css_files as $c)
{
	//$url = site_url('serve_static/serve/css?file='.urlencode("$c"));
	
	//echo "<script src=\"".EXTERNAL."js/$j\"></script>";
	//echo "<script src=\"$url\"></script>";
	
	echo "<link href=\"".EXTERNAL."$c\" rel=\"stylesheet\">\n";
}
?>

<link href="<?php echo site_url('jscript/load_css'); ?>" rel="stylesheet">

<!--[if IE]>
    <link rel="stylesheet" href="<?php echo EXTERNAL; ?>themes/omikron/css/ie7_fixes.css">
<![endif]-->

<!-- DO NOT REMOVE THE GOOGLE JQUERY FILE -->
<!-- <script src='https://ajax.googleapis.com/ajax/libs/jquery/1.6.2/jquery.js'></script> -->
<script src='<?php echo EXTERNAL; ?>/js/jquery-1.6.2.min.js'></script>

<?php 
	//The configuration javascript code
	//$this->load->view('config_js'); 
?>



