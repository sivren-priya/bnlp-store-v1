<?php
$title = "DB Audit";

$date_format = get_option('date_input_format');

$php_date_format = str_replace("%", "", $date_format);
$current_date = date($php_date_format);

$format = get_format_hint($date_format);
$jquery_format = str_replace('yy' , 'y' , $format);

$dsd = showdate(get_option("diagnostics_starting_date"), get_option('date_input_format' , '%d-%m-%Y'));

$content .= "<form action='' method='post'><h2>Starting Date:</h2> <input type='text' class='datepicker' data-format='$jquery_format' name='starting_date' value='$dsd'/> <input type='submit' name='submit' value='Submit' /><br /><br />Select a starting date if you want to filter out old diagnostics and focus on the new ones.<br />Once a starting date is set it will remain active even after refreshing the page until it's changed again.<br /><br /></form>";
$content .= $errors;
$content .= $detailed_errors;

$content = '<style>
table.submit_loan_total_payable_response th:last-child { width: 50%; }
table.submit_loan_total_payable_response td:last-child { word-break: break-all; }
</style>' . $content;

$data = array('title' => $title , 'content' => $content);

$this->load->view('basic' , $data);
