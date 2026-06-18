<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	debt_collection Module
	
*/
class debt_collection extends form
{
	function __construct()
	{
		parent::form('debt_collections');
		
		define('AJAX', false);
		
		$view_fields = array( 
							//'id' => array('class' => 'auto'), 
							'loan_date' => array('type' => 'date', 'class' => 'auto', 'link' => 'debt_collection/detailed_view/{id}'), 
							'account_number' => array('class' => 'auto', 'label' => 'Account', 'link' => 'application/detailed_view/{application_id}'), 
							'borrower' => array('class' => 'auto', 'link' => 'borrower/detailed_view/{borrower_id}'), 
							'latest_remark', 
							'debt_collector' => array('class' => 'auto'), 
							'status' => array('class' => 'auto', 'distinction' => 'true'), 
							'principal' => array('class' => 'auto', 'type' => 'currency'), 
							'interest' => array('class' => 'auto', 'type' => 'currency'), 
							'late_fee' => array('class' => 'auto', 'type' => 'currency'), 
							'late_interest' => array('class' => 'auto', 'type' => 'currency'), 
							'amount' => array('class' => 'auto', 'type' => 'currency', 'link' => 'debt_collection/detailed_view/{id}'), 
							'remarks' => array('class' => 'auto'), 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'dc.*',
												'account_number' => 'd.account_number', 
												'debt_collector' => 'dco.name', 
												'borrower' => 'b.name', 
												'status' => "IF(b.blacklisted = '1', 'Blacklisted', CASE status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END)", 
												'blacklisted' => 'b.blacklisted', 
												'loan_date' => 'd.date', 
												'application_id' => 'ap.id', 
												'borrower_id' => 'b.id', 
												'latest_remark' => "(SELECT CONCAT('[', date_format(dcr.date, '%d-%m-%Y'), '] ', dcr.remark) FROM debt_collection_remarks dcr WHERE debt_collection_id = dc.id ORDER BY dcr.date DESC LIMIT 1)"
												) ,
									
								'from' => "debt_collections dc ",
								'master' => 'dc', 
								'join' => array(
									'disbursements d ON dc.disbursement_id = d.id', 
									'applications ap ON ap.id = d.application_id', 
									'borrowers b ON ap.borrower_id = b.id', 
									'vt_users vu ON dc.vt_user_id = vu.id', 
									'debt_collectors dco ON dco.vt_user_id = vu.id'
								), 
								'where' => array("ap.deleted = 0")
								);
		
		$input_fields = array(
							array(
								array(
									'disbursement_id' => array(
										'type' => 'list' ,
										'data_set' => $this->account_numbers() ,
										'label' => 'Account No.',
										'rules' => 'required', 
									),
									'vt_user_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('', 'debt_collectors', 'vt_user_id', 'name', 'name'),
										'buttons' => array(), 
										'label' => 'Debt Collector', 
										'rules' => 'required', 
									),
								), 
								'Remarks' => array(
									'remarks' => array(
										'label' => 'Remarks' ,
										'type' => 'multientry' ,
										'intable' => 'no' ,
	
										'multi_table' => 'debt_collection_remarks' ,
										'parent_field' => 'debt_collection_id' ,
			
										'multi_fields' => array(
											'date' => array('type' => 'date') ,
											'remark' => array('type' => 'multitext') ,
										)
									)
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('application' => 'borrower_id');
	}
	
	function add()
	{
		$this->called_method = 'add';
		
		$this->input_fields['default'][0][0]['disbursement_id']['data_set'] = $this->account_numbers("add");
		$this->init_input_fields();
		
		return $this->_handler_add();
	}
	
	function process_view_data()
	{
		$o = $this->load->controller('repayment');
		foreach($this->rset as &$row)
		{
			$due = $o->calculate_repayment($row['application_id'], date('Y-m-d'));
			$due = json_decode($due);
			$row['principal'] = $due->principal;
			$row['interest'] = $due->interest;
			$row['late_fee'] = $due->late_fee;
			$row['late_interest'] = $due->late_interest;
			$row['amount'] = $row['principal'] + $row['interest'] + $row['late_fee'] + $row['late_interest'];
			
			if($row['blacklisted'] == "1")
			{
				$row['status'] = "<span class='redtext'>{$row['status']}</span>";
			}
			
			$row['remarks'] = "<a href='debt_collection/edit?id={$row['id']}'>Add Remarks</a>";
		}
		
		$this->__call('process_view_data');
	}
	
	function do_after_insert($id)
	{
		$this->_input_controls['remarks']->save_multi_field($id);
	}

	function do_after_update($id)
	{
		$this->_input_controls['remarks']->save_multi_field($id);
	}
	
	function account_numbers($type='edit')
	{
		if($type=='add') 
		{ 
			$where[] = "d.status = 0"; 
		}
		if(count($where)) $where = "WHERE ".implode(" AND ", $where);
		
		$sql = "SELECT d.id as did, CONCAT(d.account_number, ' - ', b.name) as account_value 
		
		FROM disbursements d 
		LEFT JOIN applications a ON a.id = d.application_id 
		LEFT JOIN borrowers b ON a.borrower_id = b.id 
		
		$where AND a.deleted = 0";
		//echo $sql."<br /><br />";
		$query = $this->db->query($sql);
		//$data[''] = "Select";
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$data[$r['did']] = $r['account_value'];
			}
		}
		return $data;
	}
}
//End
