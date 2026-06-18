<?php
/**
	Generate letter head for pdf printing purposes in varioud controllers
*/
function letter_head()
{
	//Logo and letter head stuff
	$logo = get_option('application_logo') ? "<img style=\"height: 60px;\" src='".BASEURL."files/images/".get_option('application_logo')."'/>" : "";
	//die($logo);
	$lender_name = get_option('lender_name');
	$registration_number = get_option('registration_number');
	$license_number = get_option('license_number');
	$lender_address1 = get_option('address1');
	$lender_country = get_option('country');
	$lender_postalcode = get_option('postalcode');
	$lender_address = $lender_address1.' '.$lender_country.' '.$lender_postalcode;
	if(get_option('service_phone')) $lender_phone[] = get_option('service_phone');
	//if(get_option('hand_phone')) $lender_phone[] = get_option('hand_phone');
	$lender_phone = implode(", ", $lender_phone);
	
	$letter_head = 
	"<table class='letter_head' style=\"width: 100%; margin: 0;\">
		<tr>
			<td style=\"width: 50%;\">$logo</td>
			<td style=\"width: 50%; margin-left : 30px;\">
				<h2>$lender_name</h2>
				UEN No.: $registration_number<br />
				License No.: $license_number<br />
				$lender_address<br />
				Phone: $lender_phone<br />
				 (GST Reg No. 202405964R)<br />
			</td>
		</tr>
	</table>";
	
	return $letter_head;
}

function letter_head_branch($branch_id)
{
	$db = load_class('database');
	//Logo and letter head stuff
	$logo = get_option('application_logo') ? "<img style=\"height: 60px;\" src='".BASEURL."files/images/".get_option('application_logo')."'/>" : "";
	//die($logo);
	$lender_name = get_option('lender_name');
	$registration_number = get_option('registration_number');
	$license_number = get_option('license_number');
	$lender_address = $db->get_first("SELECT address FROM branch WHERE id = '".$branch_id."'");
	if(get_option('service_phone')) $lender_phone[] = get_option('service_phone');
	//if(get_option('hand_phone')) $lender_phone[] = get_option('hand_phone');
	$lender_phone = implode(", ", $lender_phone);
	
	$letter_head = 
	"<table class='letter_head' style=\"width: 100%; margin: 0;\">
		<tr>
			<td style=\"\">$logo</td>
			<td style=\"\">
				<h2>$lender_name</h2>
				UEN No.: $registration_number<br />
				License No.: $license_number<br />
				$lender_address<br />
				Phone: $lender_phone<br />
			</td>
		</tr>
	</table>";
	
	return $letter_head;
}

function letter_head_raw()
{
	//Logo and letter head stuff
	$logo = get_option('application_logo') ? "<img src='".BASEURL."/files/images/".get_option('application_logo')."'/>" : "";
	$lender_name = get_option('lender_name');
	$registration_number = get_option('registration_number');
	$license_number = get_option('license_number');
	$lender_address = get_option('address1');
	$service_phone = get_option('service_phone');
	$fax = get_option('fax');
	
	if(get_option('service_phone')) $lender_phone[] = get_option('service_phone');
	if(get_option('hand_phone')) $lender_phone[] = get_option('fax');
	$lender_phone = implode(", ", $lender_phone);
	
	$return = array(
		'lender_name' => $lender_name, 
		'registration_number' => $registration_number, 
		'license_number' => $license_number, 
		'lender_address' => $lender_address, 
		'lender_phone' => $lender_phone, 
		'service_phone' => $service_phone, 
		'fax' => $fax, 
	);
	
	return $return;
}

function contract_letter_head($account_number)
{
	$registration_number = get_option('registration_number');
	$lender_name = get_option('lender_name');
	$registration_number = get_option('registration_number');
	$license_number = get_option('license_number');
	$db = load_class('database');
	
	if(get_option("show_branch_selection")){
		$branch_id=$db->get_first("SELECT branch_id FROM disbursements WHERE account_number = '".$account_number."'");
		$lender_address=$db->get_first("SELECT address FROM branch WHERE id = '".$branch_id."'");
	}else{
		$lender_address = get_option('address1');
	}
	
	$contact_person = get_option('contact_person');
	$designation = get_option('designation');
	$service_phone = get_option('service_phone');

	$return = "
	<table>
		<tr>
			<th>UEN No.</th>
			<td>$registration_number</td>
			<td rowspan=\"6\" style=\"text-align: center; font-weight: bold; font-size: 16px; border: 2px solid #000; width: 40%; padding: 10px 0;\">
				LOAN ACCOUNT NO.: $account_number
				<br /><br />
				MONEYLENDERS ACT <br />
				(CHAPTER 188)
			</td>
		</tr>
		<tr>
			<th>Business Name</th>
			<td>$lender_name</td>
		</tr>
		<tr>
			<th>Business Address</th>
			<td>$lender_address</td>
		</tr>
		<tr>
			<th>License No.</th>
			<td>$license_number</td>
		</tr>
		<tr>
			<th>Name of Contact Person</th>
			<td>$contact_person</td>
		</tr>
		<tr>
			<th>Contact No</th>
			<td>$service_phone</td>
		</tr>
	</table>";

	return $return;
}

function contract_letter_head_mlcb($account_number)
{
	$registration_number = get_option('registration_number');
	$lender_name = get_option('lender_name');
	$registration_number = get_option('registration_number');
	$license_number = get_option('license_number');
	$db = load_class('database');
	
	if(get_option("show_branch_selection")){
		$branch_id=$db->get_first("SELECT branch_id FROM disbursements WHERE account_number = '".$account_number."'");
		$lender_address=$db->get_first("SELECT address FROM branch WHERE id = '".$branch_id."'");
	}else{
		$lender_address = get_option('address1');
	}
	//bypassed above as we don't have branch info at mlcb level.
	
	$lender_address = get_option('address1');
	$contact_person = get_option('contact_person');
	$designation = get_option('designation');
	$service_phone = get_option('service_phone');

	$return = "
	<table>
		<tr>
			<th>UEN No.</th>
			<td>$registration_number</td>
			<td rowspan=\"6\" style=\"text-align: center; font-weight: bold; font-size: 16px; border: 2px solid #000; width: 40%; padding: 10px 0;\">
				
				MONEYLENDERS ACT <br />
				(CHAPTER 188)
			</td>
		</tr>
		<tr>
			<th>Business Name</th>
			<td>$lender_name</td>
		</tr>
		<tr>
			<th>Business Address</th>
			<td>$lender_address</td>
		</tr>
		<tr>
			<th>License No.</th>
			<td>$license_number</td>
		</tr>
		<tr>
			<th>Name of Contact Person</th>
			<td>$contact_person</td>
		</tr>
		<tr>
			<th>Contact No</th>
			<td>$service_phone</td>
		</tr>
	</table>";

	return $return;
}

function proposal_letter_head($account_number)
{
	$registration_number = get_option('registration_number');
	$lender_name = get_option('lender_name');
	$registration_number = get_option('registration_number');
	$license_number = get_option('license_number');
	//$lender_address = get_option('address1');
	$db = load_class('database');
	
	if(get_option("show_branch_selection")){
		$branch_id=$db->get_first("SELECT branch_id FROM disbursements WHERE account_number = '".$account_number."'");
		$lender_address=$db->get_first("SELECT address FROM branch WHERE id = '".$branch_id."'");
	}else{
		$lender_address = get_option('address1');
	}
	
	$contact_person = get_option('contact_person');
	$designation = get_option('designation');
	$service_phone = get_option('service_phone');

	$return = "
	<table width=72%>		
		<tr>
			<th>Business Name</th>
			<td>$lender_name</td>
		</tr>
		<tr>
			<th>Business Address</th>
			<td>$lender_address</td>
		</tr>
		<tr>
			<th>License No.</th>
			<td>$license_number</td>
		</tr>
		<tr>
			<th>Name of Contact Person</th>
			<td>$contact_person</td>
		</tr>
		<tr>
			<th>Contact No</th>
			<td>$service_phone</td>
		</tr>
	</table>";

	return $return;
}

function reminder_letter_head()
{
	//Logo and letter head stuff
	$logo = get_option('application_logo') ? "<img style=\"height: 60px;\" src='".BASEURL."files/images/".get_option('application_logo')."'/>" : "";
	//die($logo);
	$lender_name = get_option('lender_name');
	$registration_number = get_option('registration_number');
	$license_number = get_option('license_number');
	$lender_address = get_option('address1');
	if(get_option('service_phone')) $lender_phone[] = get_option('service_phone');
	//if(get_option('hand_phone')) $lender_phone[] = get_option('hand_phone');
	$lender_phone = implode(", ", $lender_phone);
	
	$letter_head = 
	"<table class='letter_head' style=\"width: 100%; margin: 0;\">
		<tr>
			<td style=\"\">$logo</td>
		</tr>
	</table>";
	
	return $letter_head;
}