<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	Patches Custom Controller
	
*/
class debug extends Controller
{
	function __construct()
	{
		parent::Controller();
	}

	function index(){
		
		print "<a href='".site_url('debug/voucher_repayment_check_1')."?start_date=2019-01-01&end_date=2019-01-31' target='_blank'>Disbursements voucher check</a><br><br>";
		print "<a href='".site_url('debug/voucher_repayment_check_2')."?start_date=2019-01-01&end_date=2019-01-31' target='_blank'>Admin Fee voucher check(disbursement)</a><br><br>";
		print "<a href='".site_url('debug/voucher_repayment_check_3')."?start_date=2019-01-01&end_date=2019-01-31' target='_blank'>Main Repayment voucher check</a><br><br>";
		print "<a href='".site_url('debug/voucher_repayment_check_4')."?start_date=2019-01-01&end_date=2019-01-31' target='_blank'>Permit Fee voucher check</a><br><br>";
		print "<a href='".site_url('debug/voucher_repayment_check_5')."?start_date=2019-01-01&end_date=2019-01-31' target='_blank'>Interest voucher check</a><br><br>";
		print "<a href='".site_url('debug/voucher_repayment_check_6')."?start_date=2019-01-01&end_date=2019-01-31' target='_blank'>Late Interest voucher check</a><br><br>";
		print "<a href='".site_url('debug/voucher_repayment_check_7')."?start_date=2019-01-01&end_date=2019-01-31' target='_blank'>voucher to disbursement check</a><br><br>";
		print "<a href='".site_url('debug/voucher_repayment_check_8')."?start_date=2019-01-01&end_date=2019-01-31' target='_blank'>voucher to repayment check</a><br><br>";
	}
	function voucher_repayment_check_1(){
		$start_date=G('start_date');
		$end_date=G('end_date');
		if(empty($start_date)){
			$start_date=date('Y-m-d');
		}
		if(empty($end_date)){
			$end_date=date('Y-m-d');
		}
		$error=array();
		$result = $this->db->query("SELECT * FROM `disbursements` join applications on disbursements.application_id=applications.id where disbursements.date >='$start_date' and disbursements.date <='$end_date' and applications.deleted=0 and acceptance_fee!=0");
		$counter=0;
		while($row = mysqli_fetch_assoc($result))
		{
			$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='D' and deleted=0 and reference_number=".$row['id']);
			//print "<br>$admin_fee_count</br>";die();
			if($admin_fee_count==0){
				$disbursement_voucher_missing[]=array('account_number'=>$row['account_number'], date=>$row['date']);
				$error['disbursement_voucher_missing'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
			}else if($admin_fee_count > 1){
				$disbursement_voucher_more_than_one[]=array('account_number'=>$row['account_number'], date=>$row['date']);
				$error['disbursement_voucher_more_than_one'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
			}else{
				$amount=$this->db->get_first("SELECT amount as total FROM `vouchers` where pay_type='D' and deleted=0 and reference_number=".$row['id']);
				if($amount!=$row['amount']){
					$disbursement_voucher_amount_not_matching[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['disbursement_voucher_amount_not_matching'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}
			}
		}
		

		print "<pre>";print_r($error);		
		die('Voucher check finished');
	}
	function voucher_repayment_check_2(){
		$start_date=G('start_date');
		$end_date=G('end_date');
		if(empty($start_date)){
			$start_date=date('Y-m-d');
		}
		if(empty($end_date)){
			$end_date=date('Y-m-d');
		}
		$error=array();
		//admin fee
		$result = $this->db->query("SELECT * FROM `repayments` where date >='$start_date' and date <='$end_date' and voucher_number='0' and deleted=0");
		$counter=0;
		while($row = mysqli_fetch_assoc($result))
		{
			$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and deleted=0 and reference_number=".$row['id']);
			if($admin_fee_count==0){
				$admin_fee_missing[]=array('account_number'=>$row['account_number'], date=>$row['date']);
				$error['admin_fee_missing'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
			}else if($admin_fee_count > 3){
				$admin_fee_more_than_one[]=array('account_number'=>$row['account_number'], date=>$row['date']);
				$error['admin_fee_more_than_one'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
			}else{
				$total=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and deleted=0 and amount!='".$row['amount']."' and reference_number=".$row['id']);
				if($total){
					$admin_fee_amount_not_matching[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['admin_fee_amount_not_matching'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}
			}
		}
		print "<pre>";print_r($error);		
		die('Voucher check finished');
	}
	function voucher_repayment_check_3(){
		$start_date=G('start_date');
		$end_date=G('end_date');
		if(empty($start_date)){
			$start_date=date('Y-m-d');
		}
		if(empty($end_date)){
			$end_date=date('Y-m-d');
		}
		$error=array();
		
		$result = $this->db->query("SELECT * FROM `repayments` where date >='$start_date' and date <='$end_date' and voucher_number!='0'  and deleted=0");
		$counter=0;

		while($row = mysqli_fetch_assoc($result))
		{
			
			//Main repayment voucher
			$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and transaction_type='R' and book_id='".$row['book_id']."' and deleted=0 and amount='".$row['amount']."' and  reference_number=".$row['id']);
			if($admin_fee_count==0){
				$main_repayment_missing=array('account_number'=>$row['account_number'], date=>$row['date']);
			}else if($admin_fee_count > 1){
				$main_repayment_more_than_one=array('account_number'=>$row['account_number'], date=>$row['date']);
			}
			
		}

		print "<pre>";print_r($error);		
		die('Main repayment Voucher check finished');
	}
	function voucher_repayment_check_4(){
		$start_date=G('start_date');
		$end_date=G('end_date');
		if(empty($start_date)){
			$start_date=date('Y-m-d');
		}
		if(empty($end_date)){
			$end_date=date('Y-m-d');
		}
		$error=array();
		print "<br>Start At: ".date('Y-m-d h:i:s').'<br>';
		$result = $this->db->query("SELECT * FROM `repayments` where date >='$start_date' and date <='$end_date' and voucher_number!='0'  and deleted=0");
		$counter=0;

		while($row = mysqli_fetch_assoc($result))
		{
			$ledger_id=$this->db->get_first("SELECT id FROM ledgers WHERE name = 'PermitFees'");
			//$borrower_ledger_id = $db->get_first("SELECT borrowers.ledger_id FROM applications LEFT JOIN borrowers ON applications.borrower_id = borrowers.id LEFT JOIN repayments ON repayments.application_id = applications.id WHERE repayments.id = '".$row['id']."' ");
			//Permit fee voucher
			$permit_fee=$row['legal_fee']+$row['acceptance_fee']+$row['contract_variation_fee']+$row['cheque_dishonoured_fee']+$row['termination_fee']+$row['renewal_fee']+$row['late_fee'];
			if($permit_fee > 0){
				
				$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and transaction_type='R' and book_id='0' and ledger_id='$ledger_id' and deleted=0  and  reference_number=".$row['id']);
				if($admin_fee_count==0){
					$error['permit_fee_missing_R'][]=array('account_number'=>$row['account_number'], 'date'=>$row['date'], 'amount'=>$row['amount']);
				}else if($admin_fee_count > 1){
					$error['permit_fee_more_than_one_R'][]=array('account_number'=>$row['account_number'], 'date'=>$row['date'], 'amount'=>$row['amount']);
				}
			}
			
			
			$permit_fee=$row['legal_fee']+$row['acceptance_fee']+$row['contract_variation_fee']+$row['cheque_dishonoured_fee']+$row['termination_fee']+$row['renewal_fee']+$row['late_fee'];
			if($permit_fee > 0){
				$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and transaction_type='P' and book_ledger_id='$ledger_id' and book_id='0' and deleted=0  and  reference_number=".$row['id']);
				if($admin_fee_count==0){
					$error['permit_fee_missing_P'][]=array('account_number'=>$row['account_number'], 'date'=>$row['date'], 'amount'=>$row['amount']);
				}else if($admin_fee_count > 1){
					$error['permit_fee_more_than_one_P'][]=array('account_number'=>$row['account_number'], 'date'=>$row['date'], 'amount'=>$row['amount']);
				}
			}
			
		}

		print "<pre>";print_r($error);		
		print "<br>End At: ".date('Y-m-d h:i:s').'<br>';
		die('permit fee Voucher check finished');
	}
	function voucher_repayment_check_5(){
		$start_date=G('start_date');
		$end_date=G('end_date');
		if(empty($start_date)){
			$start_date=date('Y-m-d');
		}
		if(empty($end_date)){
			$end_date=date('Y-m-d');
		}
		$error=array();
		print "<br>Start At: ".date('Y-m-d h:i:s').'<br>';
		$result = $this->db->query("SELECT * FROM `repayments` where date >='$start_date' and date <='$end_date' and voucher_number!='0'  and deleted=0");
		$counter=0;
		$ledger_id=$this->db->get_first("SELECT id FROM ledgers WHERE name = 'Interest'");
		
		while($row = mysqli_fetch_assoc($result))
		{
			
			//Interest voucher
			$permit_fee=$row['interest'];
			if($permit_fee > 0){
			
				$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and transaction_type='R' and ledger_id='$ledger_id' and book_id='0' and deleted=0 and reference_number=".$row['id']);
				if($admin_fee_count==0){
					$error['interest_missing_R'][]=array('account_number'=>$row['account_number'], 'date'=>$row['date'], 'amount'=>$row['amount']);
				}else if($admin_fee_count > 1){
					$error['interest_more_than_one_R'][]=array('account_number'=>$row['account_number'], 'date'=>$row['date'], 'amount'=>$row['amount']);
				}
				
				$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and transaction_type='P' and book_ledger_id='$ledger_id' and book_id='0' and deleted=0 and reference_number=".$row['id']);
				if($admin_fee_count==0){
					$error['interest_missing_P'][]=array('account_number'=>$row['account_number'], 'date'=>$row['date'], 'amount'=>$row['amount']);
				}else if($admin_fee_count > 1){
					$error['interest_more_than_one_P'][]=array('account_number'=>$row['account_number'], 'date'=>$row['date'], 'amount'=>$row['amount']);
				}
			}
		}

		print "<pre>";print_r($error);		
		print "<br>End At: ".date('Y-m-d h:i:s').'<br>';
		die('interest Voucher check finished');
	}
	function voucher_repayment_check_6(){
		$start_date=G('start_date');
		$end_date=G('end_date');
		if(empty($start_date)){
			$start_date=date('Y-m-d');
		}
		if(empty($end_date)){
			$end_date=date('Y-m-d');
		}
		$error=array();
		print "<br>Start At: ".date('Y-m-d h:i:s').'<br>';
		$result = $this->db->query("SELECT * FROM `repayments` where date >='$start_date' and date <='$end_date' and voucher_number!='0'  and deleted=0");
		$counter=0;
		$ledger_id=$this->db->get_first("SELECT id FROM ledgers WHERE name = 'LateInterest'");
		while($row = mysqli_fetch_assoc($result))
		{
			
			//Late Interest Voucher
			
			$permit_fee=$row['late_interest'];
			if($permit_fee > 0){
				$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and transaction_type='R' and ledger_id='$ledger_id' and book_id='0' and deleted=0 and reference_number=".$row['id']);
				if($admin_fee_count==0){
					$late_interest_missing_R[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['late_interest_missing_R'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}else if($admin_fee_count > 1){
					$late_interest_more_than_one_R[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['late_interest_more_than_one_R'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}
				
				$admin_fee_count=$this->db->get_first("SELECT count(*) as total FROM `vouchers` where pay_type='R' and transaction_type='P' and book_ledger_id='$ledger_id' and book_id='0' and deleted=0 and reference_number=".$row['id']);
				if($admin_fee_count==0){
					$late_interest_missing_P[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['late_interest_missing_P'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}else if($admin_fee_count > 1){
					$late_interest_more_than_one_P[]=array('account_number'=>$row['account_number'], date=>$row['date']);
					$error['late_interest_more_than_one_P'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
				}
			}
		}

		print "<pre>";print_r($error);		
		print "<br>End At: ".date('Y-m-d h:i:s').'<br>';
		die('Late Interest check finished');
	}
		
	function voucher_repayment_check_7(){
		$start_date=G('start_date');
		$end_date=G('end_date');
		if(empty($start_date)){
			$start_date=date('Y-m-d');
		}
		if(empty($end_date)){
			$end_date=date('Y-m-d');
		}
		$error=array();
		print "<br>Start At: ".date('Y-m-d h:i:s').'<br>';
		$result = $this->db->query("SELECT * FROM `vouchers` where date >='$start_date' and date <='$end_date' and pay_type='D'  and deleted=0");
		$counter=0;

		while($row = mysqli_fetch_assoc($result))
		{
			$sql="SELECT count(*) as total FROM `disbursements` join applications on disbursements.application_id=applications.id where applications.deleted=0 
	and disbursements.amount='".$row['amount']."' and disbursements.id='".$row['reference_number']."'";
	//print $sql;die();
			$count=$this->db->get_first($sql);
			
			//Voucher to disbursement check
			if($count==0){
				
				$error['voucher_to_disbursements_missing'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
			}else if($admin_fee_count > 1){
				
				$error['voucher_to_disbursements_more_than_one'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
			}
			

		}

		print "<pre>";print_r($error);		
		print "<br>End At: ".date('Y-m-d h:i:s').'<br>';
		die('Voucher to disbursement check finished');
	}
	function voucher_repayment_check_8(){
		$start_date=G('start_date');
		$end_date=G('end_date');
		if(empty($start_date)){
			$start_date=date('Y-m-d');
		}
		if(empty($end_date)){
			$end_date=date('Y-m-d');
		}
		$error=array();
		print "<br>Start At: ".date('Y-m-d h:i:s').'<br>';
		$result = $this->db->query("SELECT * FROM `vouchers` where date >='$start_date' and date <='$end_date' and pay_type='R'  and deleted=0");
		$counter=0;

		while($row = mysqli_fetch_assoc($result))
		{
			$sql="SELECT count(*) as total FROM `repayments`  where deleted=0  and id='".$row['reference_number']."'";
			$count=$this->db->get_first($sql);
			
			//Voucher to disbursement check
			if($count==0){
				
				$error['voucher_to_repayment_missing'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
			}else if($admin_fee_count > 1){
				
				$error['voucher_to_repayment_more_than_one'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
			}
		}

		print "<pre>";print_r($error);		
		print "<br>End At: ".date('Y-m-d h:i:s').'<br>';
		die('Voucher to disbursement check finished');
	}
	function voucher_repayment_check_9(){
		$start_date=G('start_date');
		$end_date=G('end_date');
		if(empty($start_date)){
			$start_date=date('Y-m-d');
		}
		if(empty($end_date)){
			$end_date=date('Y-m-d');
		}
		$error=array();
		print "<br>Start At: ".date('Y-m-d h:i:s').'<br>';
		$result = $this->db->query("SELECT * FROM `vouchers` where date >='$start_date' and date <='$end_date' and pay_type='R'  and deleted=1");
		$counter=0;

		while($row = mysqli_fetch_assoc($result))
		{
			$sql="SELECT count(*) as total FROM `repayments`  where deleted=0  and id='".$row['reference_number']."'";
			$count=$this->db->get_first($sql);
			
			//Voucher to disbursement check
			if($count > 0){
				$error['un_deleted_repayment'][]=array('account_number'=>$row['account_number'], date=>$row['date']);
			}
		}

		print "<pre>";print_r($error);		
		print "<br>End At: ".date('Y-m-d h:i:s').'<br>';
		die('Voucher to disbursement check finished');
	}
		
}