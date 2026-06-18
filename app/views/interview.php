<?php
$title = 'Interview';
$sites = "";
//$credit_report_proxy_server = get_option("credit_report_proxy_server");
//$credit_report_proxy_server = "http://projects.omikrosys.com/dpapi/index.php";
$credit_report_proxy_server = "http://46.137.243.57/dpapi/index.php";
$moneylender_code = $mcode = get_option("moneylender_code");
$moneylender_user_id  = $muserid = get_option("moneylender_user_id");
$credit_report_url = "$credit_report_proxy_server?MCode=$moneylender_code&MUserID=$moneylender_user_id";
//die($credit_report_url);



//new reports from dp
$license_number = get_option("license_number");

$server = "http://46.137.243.57/dpapi/mlind_report.php";
$qmle_url = "$server?LCode=$license_number&MCode=$mcode&MUserID=$muserid&Name=$name&PostalCode=$postal_code&UnitNo=$unit_no&LoanAmt=$loan_amount&report=qmle";
$qmld_url = "$server?LCode=$license_number&MCode=$mcode&MUserID=$muserid&Name=$name&PostalCode=$postal_code&UnitNo=$unit_no&LoanAmt=$loan_amount&report=qmld";
$cbsi_url = "$server?LCode=$license_number&MCode=$mcode&MUserID=$muserid&Name=$name&PostalCode=$postal_code&UnitNo=$unit_no&LoanAmt=$loan_amount&report=cbsi";
$mli_url = "$server?LCode=$license_number&MCode=$mcode&MUserID=$muserid&Name=$name&PostalCode=$postal_code&UnitNo=$unit_no&LoanAmt=$loan_amount&report=mli";
$bri_url = "$server?LCode=$license_number&MCode=$mcode&MUserID=$muserid&Name=$name&PostalCode=$postal_code&UnitNo=$unit_no&LoanAmt=$loan_amount&report=bri";



$sites = "
<div class='site_data un_search_results'><h2>United Nations</h2><br /><div class='api_data'></div></div>
<div class='site_data'><h2>".get_option("application_title")." <a href='#' rel='0' class='button api_fetch'>Fetch</a></h2><br /><div class='api_data'></div></div>";
foreach($api_sites as $id => $name)
{
	$sites .= "<div class='site_data'><h2>$name <a href='#' rel='$id' class='button api_fetch ".str_replace(" ", "_", strtolower($name))."'>Fetch</a></h2><br /><div class='api_data'></div></div>";
}
$content = <<<EOT
	<div class="page_heading">
		<h1 class="pagetitle">Interview:<h1>
	</div>
	<form action="" method="post" enctype="multipart/form-data">
		<table class="normal" style="line-height: 200%;">
			<tr>
				<td>ID No.: <input type="text" name="uid" value="" id="api_uid"/></td>
				<td><input type="submit" name="submit" value="Submit" id="api_fetch_all"/></td>
			</tr>
			<tr>
				<td>Name: <input type="text" name="name" value="" id="borrower1_name"/></td>
				<td><input type="button" name="submit" value="UN Search" class="un_search"/></td>
			</tr>
		</table>
EOT;
if($mcode)	$content .=	<<<EOT
		<!--<a href="" data-url="$credit_report_url" class="credit_report_url duplicate_button" style="float: none; margin: 5px 0; display: none;">Download DP Credit Report</a><br />-->
		<a href="" data-url="$qmle_url" class="credit_report_url duplicate_button" style="float: none; margin: 5px 0; display: none;">QMLE Report</a>
		<a href="" data-url="$qmld_url" class="credit_report_url duplicate_button" style="float: none; margin: 5px 0; display: none;">QMLD Report</a>
		<a href="" data-url="$cbsi_url" class="credit_report_url duplicate_button" style="float: none; margin: 5px 0; display: none;">CBSI Report</a>
		<a href="" data-url="$mli_url" class="credit_report_url duplicate_button" style="float: none; margin: 5px 0; display: none;">MLI Report</a>
		<a href="" data-url="$bri_url" class="credit_report_url duplicate_button" style="float: none; margin: 5px 0; display: none;">BRI Report</a>
EOT;
		$content .= <<<EOT
	</form>
	<br /><br />
	<!--<div class="page_heading">
		<h1 class="pagetitle">3rd Party Sites:<h1>
	</div>-->
	$sites
EOT;


$data = array('title' => $title , 'content' => $content);

$this->load->view('basic' , $data);
