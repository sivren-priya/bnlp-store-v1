<?php

function get_clubbed_contact_details($borrower_id)
{
	$db = load_class('database');

	$result = $db->get_rows("SELECT hand_phone, home_phone, work_phone FROM borrowers WHERE id = '$borrower_id'");
	$r = $result[0];

	$contact_number = "";
	if($r['hand_phone']) $contact_number = "HP: ".$r['hand_phone'];
	if($r['home_phone']) $contact_number .= " Home: ".$r['home_phone'];
	if($r['work_phone']) $contact_number .= " O: ".$r['work_phone'];

	return $contact_number;
}