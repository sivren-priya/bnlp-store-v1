<?php
require('config.php');
require_once "signature_panel.php";
$jsonData = file_get_contents('php://input');
$image = generate_signature_panel_image($jsonData);

$filename = "signatures/img-";
for ($i = 0; $i < 8; $i++) {
    $filename .= dechex(mt_rand(0, 65535));
}
$filename .= ".png";
// echo "INSERT INTO `signature` (`image`) VALUES ('$filename')" ; die;
//$result = mysql_query( "INSERT INTO `signature`(`image`) VALUES('$filename')" );
$disbursement_id = mysql_real_escape_string($_GET['disbursement_id']);
$result = mysql_query( "update disbursements SET b1_signature = '$filename' WHERE id = '$disbursement_id'", $con );
if(!$result)
	die("Failed - ".mysql_error($con));

imagepng($image, $filename);
echo "/" . $filename;
?>