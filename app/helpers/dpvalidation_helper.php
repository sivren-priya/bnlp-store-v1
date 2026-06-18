<?php

function total_loan_os_principal()
{
	$db = load_class('database');
	$sql="select a.*, (d.amount-(SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = a.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0 )) as due  from disbursements d join applications a on d.application_id=a.id join borrowers on 	a.borrower_id=borrowers.id join identification_types on borrowers.identification_type_id=identification_types.id where d.status=0 and a.deleted='0' and identification_types.name NOT IN('Singapore NRIC No', 'Singapore PR No') ";

	$result = $db->query($sql);
	$total_due=0;
	if(mysqli_num_rows($result) > 0)
	{
		while($r = mysqli_fetch_assoc($result)){
			$r = mysqli_fetch_assoc($result);
			
			$total_due=$total_due + $r['due'];
		}
		
	}
	print $total_due;die();
	return $total_due;
}	

//unique borrowers between date
function get_foreign_loan_count_between_date($first_day_this_month, $last_day_this_month, $dp_borrowers=array())
{
	$db = load_class('database');
	$sql="select * from applications join borrowers on applications.borrower_id=borrowers.id where applications.date >='$first_day_this_month' and applications.date <='$last_day_this_month' and deleted='0' and borrowers.borrower_type_id='1' and applications.deleted=0";
	$result = $db->query($sql);
	$total_due=0;
	$borrowers=array(0);
	if(mysqli_num_rows($result) > 0)
	{
		while($r = mysqli_fetch_assoc($result)){
			$borrowers[]=$r['borrower_id'];
			$sql="select * from co_borrowers where application_id='".$r['id']."' ";
			$result2 = $db->query($sql);
			
			if(mysqli_num_rows($result2) > 0)
			{
				while($r2 = mysqli_fetch_assoc($result2)){
					$borrowers[]=$r2['borrower_id'];
				}
			
			}
		}
	}
	/*
	$sql="select * from applications join borrowers on applications.borrower_id=borrowers.id where applications.date >='$first_day_this_month' and applications.date <='$last_day_this_month' and deleted='0' and borrowers.borrower_type_id='2' and applications.deleted=0";
	$result = $db->query($sql);
	if(mysqli_num_rows($result) > 0)
	{
		while($r = mysqli_fetch_assoc($result)){
			$sql="select * from co_borrowers where application_id='".$r['id']."' ";
			$result2 = $db->query($sql);
			if(mysqli_num_rows($result2) > 0)
			{
				while($r2 = mysqli_fetch_assoc($result2)){
					$borrowers[]=$r2['borrower_id'];
				}
			
			}else{
				$borrowers[]=$r['borrower_id'];
			}
		}
	}
	*/
	
	$borrowers=array_unique($borrowers);
	$borrowers=implode(',',$borrowers);
	$sql="SELECT count(*) as total FROM borrowers join identification_types on borrowers.identification_type_id=identification_types.id WHERE borrowers.id IN($borrowers) and identification_types.name NOT IN('Singapore NRIC No', 'Singapore PR No')";
	$unique_count=$db->get_first($sql);
	
	//check if current loan borrowers already exists in the system or not if not then add this in count.
	$new_user_count=count($dp_borrowers);
	if($new_user_count >0){
		foreach($dp_borrowers as $key=>$value){
			$sql="SELECT count(*) as total FROM borrowers join identification_types on borrowers.identification_type_id=identification_types.id WHERE borrowers.id IN($borrowers) and identification_types.name NOT IN('Singapore NRIC No', 'Singapore PR No') and borrowers.uid='".$value."'";
			$current_count=$db->get_first($sql);
			if($current_count==0){
				$unique_count++;
			}
		}
	}
	return $unique_count;
}	

//unique active foreign borrowers in system
function get_total_foreign_loan_count($dp_borrowers=array())
{
	$db = load_class('database');
	
	$sql="select applications.* from disbursements join applications on disbursements.application_id=applications.id join borrowers on applications.borrower_id=borrowers.id where borrowers.borrower_type_id='1' and disbursements.status='0' and applications.deleted=0";
	$result = $db->query($sql);
	$loan_count=0;
	$borrowers=array(0);
	if(mysqli_num_rows($result) > 0)
	{
		while($r = mysqli_fetch_assoc($result)){
			
			$borrowers[]=$r['borrower_id'];
			$sql="select * from co_borrowers where application_id='".$r['id']."' ";
			$result2 = $db->query($sql);
			if(mysqli_num_rows($result2) > 0)
			{
				while($r2 = mysqli_fetch_assoc($result2)){
					$borrowers[]=$r2['borrower_id'];
				}
			}
		}
	}
	/*
	$sql="select applications.* from disbursements join applications on disbursements.application_id=applications.id join borrowers on applications.borrower_id=borrowers.id where borrowers.borrower_type_id='2' and disbursements.status='0'  and applications.deleted=0";
	$result = $db->query($sql);
	if(mysqli_num_rows($result) > 0)
	{
		while($r = mysqli_fetch_assoc($result)){
			
			
			$sql="select * from co_borrowers where application_id='".$r['id']."' ";
			$result2 = $db->query($sql);
			
			if(mysqli_num_rows($result2) > 0)
			{
				while($r2 = mysqli_fetch_assoc($result2)){
					$borrowers[]=$r2['borrower_id'];
				}
			}else{
				$borrowers[]=$r['borrower_id'];
			}
			
			
		}
	}
	*/
	$borrowers=array_unique($borrowers);
	$borrowers=implode(',',$borrowers);
	$sql="SELECT count(*) as total FROM borrowers join identification_types on borrowers.identification_type_id=identification_types.id WHERE borrowers.id IN($borrowers) and identification_types.name NOT IN('Singapore NRIC No', 'Singapore PR No')";
	$unique_count=$db->get_first($sql);

	//check if current loan borrowers already exists in the system or not if not then add this in count.
	$new_user_count=count($dp_borrowers);
	if($new_user_count >0){
		foreach($dp_borrowers as $key=>$value){
			$sql="SELECT count(*) as total FROM borrowers join identification_types on borrowers.identification_type_id=identification_types.id WHERE borrowers.id IN($borrowers) and identification_types.name NOT IN('Singapore NRIC No', 'Singapore PR No') and borrowers.uid='".$value."'";
			$current_count=$db->get_first($sql);
			if($current_count==0){
				$unique_count++;
			}
		}
	}

	return $unique_count;
}	

function get_total_foreign_loan_os($total_due=0)
{
	$db = load_class('database');
	
	$sql="select applications.* from disbursements join applications on disbursements.application_id=applications.id join borrowers on applications.borrower_id=borrowers.id where borrowers.borrower_type_id='1' and disbursements.status='0' and applications.deleted=0";
	$result = $db->query($sql);
	$foreign_loan=array('0');
	
	if(mysqli_num_rows($result) > 0)
	{
		while($r = mysqli_fetch_assoc($result)){
			$borrowers=array(0);
			$borrowers[]=$r['borrower_id'];
			$sql="select * from co_borrowers where application_id='".$r['id']."' ";
			$result2 = $db->query($sql);
			
			if(mysqli_num_rows($result2) > 0)
			{
				while($r2 = mysqli_fetch_assoc($result2)){
					$borrowers[]=$r2['borrower_id'];
				}
			}
			$borrowers=implode(',',$borrowers);
			
			$sql="SELECT count(*) as total FROM borrowers join identification_types on borrowers.identification_type_id=identification_types.id WHERE borrowers.id IN($borrowers) and identification_types.name NOT IN('Singapore NRIC No', 'Singapore PR No')";
			$unique_count=$db->get_first($sql);
			if($unique_count > 0){
				$foreign_loan[]=$r['id'];
			}
			
		}
	}
	/*
	$sql="select applications.* from disbursements join applications on disbursements.application_id=applications.id join borrowers on applications.borrower_id=borrowers.id where borrowers.borrower_type_id='2' and disbursements.status='0' and applications.deleted=0'";
	$result = $db->query($sql);
	if(mysqli_num_rows($result) > 0)
	{
		while($r = mysqli_fetch_assoc($result)){
			$borrowers=array();
			
			$sql="select * from co_borrowers where application_id='".$r['id']."' ";
			$result2 = $db->query($sql);
			
			if(mysqli_num_rows($result2) > 0)
			{
				while($r2 = mysqli_fetch_assoc($result2)){
					$borrowers[]=$r2['borrower_id'];
				}
			}else{
				$borrowers[]=$r['borrower_id'];
			}
			$borrowers=implode(',',$borrowers);
			$sql="SELECT count(*) as total FROM borrowers join identification_types on borrowers.identification_type_id=identification_types.id WHERE borrowers.id IN($borrowers) and identification_types.name NOT IN('Singapore NRIC No', 'Singapore PR No')";
			$unique_count=$db->get_first($sql);
			if($unique_count > 0){
				$foreign_loan[]=$r['id'];
			}
			
		}
	}
	*/
	$foreign_loan=array_unique($foreign_loan);
	$foreign_loan=implode(',',$foreign_loan);
	
	$sql="select a.*, (d.amount-(SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = a.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0 )) as due  from disbursements d join applications a on d.application_id=a.id where a.id IN($foreign_loan)  ";

	$result = $db->query($sql);
	
	if(mysqli_num_rows($result) > 0)
	{
		while($r = mysqli_fetch_assoc($result)){
			$total_due=$total_due + $r['due'];
		}
		
	}
	return $total_due;

	
}	

function get_total_foreign_loan_os_list($total_due=0)
{
	$db = load_class('database');
	
	$sql="select applications.* from disbursements join applications on disbursements.application_id=applications.id join borrowers on applications.borrower_id=borrowers.id where borrowers.borrower_type_id='1' and disbursements.status='0' and applications.deleted=0";
	$result = $db->query($sql);
	$foreign_loan=array('0');
	
	if(mysqli_num_rows($result) > 0)
	{
		while($r = mysqli_fetch_assoc($result)){
			$borrowers=array(0);
			$borrowers[]=$r['borrower_id'];
			$sql="select * from co_borrowers where application_id='".$r['id']."' ";
			$result2 = $db->query($sql);
			
			if(mysqli_num_rows($result2) > 0)
			{
				while($r2 = mysqli_fetch_assoc($result2)){
					$borrowers[]=$r2['borrower_id'];
				}
			}
			$borrowers=implode(',',$borrowers);
			
			$sql="SELECT count(*) as total FROM borrowers join identification_types on borrowers.identification_type_id=identification_types.id WHERE borrowers.id IN($borrowers) and identification_types.name NOT IN('Singapore NRIC No', 'Singapore PR No')";
			$unique_count=$db->get_first($sql);
			if($unique_count > 0){
				$foreign_loan[]=$r['id'];
			}
			
		}
	}
	/*
	$sql="select applications.* from disbursements join applications on disbursements.application_id=applications.id join borrowers on applications.borrower_id=borrowers.id where borrowers.borrower_type_id='2' and disbursements.status='0'  and applications.deleted=0";
	$result = $db->query($sql);
	if(mysqli_num_rows($result) > 0)
	{
		while($r = mysqli_fetch_assoc($result)){
			$borrowers=array();
			
			$sql="select * from co_borrowers where application_id='".$r['id']."' ";
			$result2 = $db->query($sql);
			
			if(mysqli_num_rows($result2) > 0)
			{
				while($r2 = mysqli_fetch_assoc($result2)){
					$borrowers[]=$r2['borrower_id'];
				}
			}else{
				$borrowers[]=$r['borrower_id'];
			}
			$borrowers=implode(',',$borrowers);
			$sql="SELECT count(*) as total FROM borrowers join identification_types on borrowers.identification_type_id=identification_types.id WHERE borrowers.id IN($borrowers) and identification_types.name NOT IN('Singapore NRIC No', 'Singapore PR No')";
			$unique_count=$db->get_first($sql);
			if($unique_count > 0){
				$foreign_loan[]=$r['id'];
			}
			
		}
	}
	*/
	$foreign_loan=array_unique($foreign_loan);
	$foreign_loan=implode(',',$foreign_loan);
	print "<br><br>";
	print $sql="select a.*, (d.amount-(SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = a.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0 )) as due  from disbursements d join applications a on d.application_id=a.id where a.id IN($foreign_loan)  ";
print "<br><br>";
	$result = $db->query($sql);
	
	if(mysqli_num_rows($result) > 0)
	{
		while($r = mysqli_fetch_assoc($result)){
			$total_due=$total_due + $r['due'];
		}
		
	}
	return $total_due;

	
}	

