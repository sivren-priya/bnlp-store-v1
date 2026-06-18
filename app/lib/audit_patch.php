<?php

class audit_patch
{
	function __construct()
	{
		$this->db = load_class('Database');
	}

	function generate_audit_report($controller = '', $method = '', $last_insert_id = '')
	{
		// $sql = "
		// SELECT val.*, CONCAT(controller, '/', method) as cm 
		// FROM vt_audit_log val 
		// LEFT JOIN audit_report ar ON val.id = ar.audit_log_id 

		// WHERE 
		// 	controller NOT IN('jscript', 'authentication', 'page', 'interview', 'loan_plan', 'db', 'cronjob', 'patch') AND 
		// 	method NOT IN('user_footprint', 'cumulation', 'print_borrower_statement', 'print_account_statement', 'print_form3', 'search', 'index', 'get_details', 'view', 'loan_summary', 'get_repayment_listing', 'global_search_ajax', 'get_followup_listing', 'global_search_ajax', 'calculate_repayment_from_disbursement', 'get_next_receipt_number', 'pdf', 'pl_pdf', 'loans', 'overdues_without_followup', 'ajax_request', 'cache_payment_due', 'calculate_repayment', 'global_search', 'new_ps_date_ajax', 'payment_schedules_ajax') AND 
		// 	val.audit_info != '{\"request\":{\"post\":[],\"get\":[]}}' AND ar.audit_log_id IS NULL ORDER BY id DESC LIMIT 200";

		$limit = "200";
		$order_clause = "ORDER BY id";

		if($controller)
		{
			$special_focus .= " AND controller = '$controller' ";
			$limit = "1000";
			$order_clause = "ORDER BY RAND()";
		}
		if($method)
		{
			$special_focus .= " AND method = '$method' ";
			$limit = "1000";
			$order_clause = "ORDER BY RAND()";
		}
		if($last_insert_id)
		{
			$special_focus .= " AND last_insert_id = '$last_insert_id' ";
			$limit = "1";
			$order_clause = "";
		}

		$sql = "
		SELECT val.*, CONCAT(controller, '/', method) as cm 
		FROM vt_audit_log val 
		LEFT JOIN audit_report ar ON val.id = ar.audit_log_id 

		WHERE 
			controller NOT IN('jscript', 'authentication', 'page', 'interview', 'loan_plan', 'db', 'cronjob', 'patch') AND 
			method NOT IN('user_footprint', 'cumulation', 'print_borrower_statement', 'print_account_statement', 'print_form3', 'search', 'index', 'get_details', 'view', 'loan_summary', 'get_repayment_listing', 'global_search_ajax', 'get_followup_listing', 'global_search_ajax', 'calculate_repayment_from_disbursement', 'get_next_receipt_number', 'pdf', 'pl_pdf', 'loans', 'overdues_without_followup', 'ajax_request', 'cache_payment_due', 'calculate_repayment', 'global_search', 'new_ps_date_ajax', 'payment_schedules_ajax') AND 
			CONCAT(val.request_method, val.params) != 'GET[]' AND 
			CONCAT(val.controller, val.method, val.request_method) != 'application_juneeditGET' AND 
			ar.audit_log_id IS NULL 

			$special_focus $order_clause LIMIT $limit";
		$result = $this->db->get_rows($sql);
		// var_dump($this->db->get_rows($sql));
		// echo $sql."<br />";

		// die();
		// echo count($result)." rows fetched<br />";
		$entries = 0;
		
		foreach($result as $r)
		{
			$audit_data = array();
			$audit_info = json_decode($r['audit_info']);
			$audit_data['audit_log_id'] = $r['id'];
			$audit_data['user_id'] = $r['user_id'];
			$audit_data['created_on'] = $r['created_on'];
			$audit_data['audit_info'] = $r['audit_info'];
			// echo $r['cm'];
			if($r['cm'] == "application_june/add" || $r['cm'] == "application_june/giveloan" || $r['cm'] == "application_june/add")
			{
				$audit_data['action'] = "add";
				$audit_data['application_id'] = $this->db->mres($audit_info->disbursement_inserts->application1_id);
				$audit_data['disbursement_id'] = $this->db->mres($audit_info->disbursement_inserts->disbursement1_id);
				$audit_data['label'] = $this->db->mres($audit_info->request->post->application1_account_number);
				$audit_data['module'] = "disbursement";

				if($audit_data['disbursement_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "application/bulk_action" && $audit_info->request->post->bulk_action == "delete")
			{
				$audit_data['action'] = "delete";
				$audit_data['application_id'] = $this->db->mres($audit_info->request->post->id);
				
				$audit_data['disbursement_id'] = $this->db->get_first("SELECT disbursement_id FROM audit_report WHERE application_id = '{$audit_data['application_id']}' AND module='disbursement' AND action='add' ORDER BY created_on ASC LIMIT 1");
				$audit_data['label'] = $this->db->mres("SELECT label FROM audit_report WHERE application_id = '{$audit_data['application_id']}' AND module='disbursement' AND action='add' ORDER BY created_on ASC LIMIT 1");
				
				$audit_data['module'] = "disbursement";

				if($audit_data['disbursement_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "application_june/edit" && $r['request_method'] == "POST")
			{
				$audit_data['action'] = "edit";
				$audit_data['application_id'] = $this->db->mres($audit_info->request->get->id);
				$audit_data['disbursement_id'] = $this->db->get_first("SELECT id FROM disbursements WHERE application_id = '{$audit_data['application_id']}'");
				$audit_data['label'] = $this->db->mres($audit_info->request->post->application1_account_number);
				$audit_data['module'] = "disbursement";

				if($audit_data['disbursement_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "disbursement/print_all")
			{
				//var_dump($r);
				$audit_data['action'] = "print";
				$audit_data['disbursement_id'] = str_replace('["', '', str_replace('"]', '', $r['params']));
				$audit_data['application_id'] = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '{$audit_data['disbursement_id']}'");
				$audit_data['label'] = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '{$audit_data['disbursement_id']}'");
				$audit_data['module'] = "disbursement";

				$this->db->insert("audit_report", $audit_data);
				$entries++;
			}
			else if($r['cm'] == "repayment/add" || $r['cm'] == "payment_due/create_repayment")
			{
				$audit_data['action'] = "add";
				$audit_data['repayment_id'] = $this->db->mres($audit_info->last_insert_id);
				$audit_data['module'] = "repayment";

				$audit_data['disbursement_id'] = $this->db->get_first("SELECT disbursement_id FROM repayments WHERE id = '{$audit_data['repayment_id']}'");
				$audit_data['application_id'] = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '{$audit_data['disbursement_id']}'");
				$audit_data['label'] = $this->db->mres($audit_info->request->post->receipt_number);
				if(!$audit_data['label'])
					$audit_data['label'] = $this->db->get_first("SELECT receipt_number FROM repayments WHERE id = '{$audit_data['repayment_id']}'");

				if($audit_data['repayment_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "follow_up/add" || $r['cm'] == "payment_due/create_followup")
			{
				$audit_data['action'] = "add";
				$audit_data['followup_id'] = $this->db->mres($audit_info->last_insert_id);
				$audit_data['disbursement_id'] = $this->db->mres($audit_info->request->post->disbursement_id);
				$audit_data['application_id'] = $this->db->mres($audit_info->request->post->application_id);
				$audit_data['module'] = "followup";
				// print_r($audit_data);
				if($audit_data['followup_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "consolidate/loan")
			{
				$audit_data['action'] = "consolidate";
				$audit_data['module'] = "disbursement";

				$audit_data['application_id'] = $this->db->mres($audit_info->request->get->application_id);
				$audit_data['disbursement_id'] = $this->db->get_first("SELECT id FROM disbursements d WHERE application_id = '{$audit_data['application_id']}'");
				$audit_data['label'] = $this->db->get_first("SELECT d.account_number FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE ap.id = '{$audit_data['application_id']}'");

				if($r['request_method'] == "POST")
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "borrower/edit")
			{
				if($r['request_method'] == "POST")
					$audit_data['action'] = "edit";
				else if($r['request_method'] == "GET")
					$audit_data['action'] = "edit-open";
				
				$audit_data['borrower_id'] = $this->db->mres($audit_info->request->get->id);
				$audit_data['module'] = "borrower";

				if($audit_data['borrower_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "repayment/edit")
			{
				$audit_data['action'] = "edit";
				$audit_data['repayment_id'] = $this->db->mres($audit_info->request->get->id);
				$audit_data['application_id'] = $this->db->mres($audit_info->request->post->application_id);
				$audit_data['disbursement_id'] = $this->db->get_first("SELECT id FROM disbursements d WHERE application_id = '{$audit_data['application_id']}'");
				$audit_data['module'] = "repayment";
				$audit_data['label'] = $this->db->mres($audit_info->request->post->receipt_number);
				
				if($audit_data['repayment_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "payment_due/edit_repayment")
			{
				$audit_data['action'] = "edit";
				$audit_data['repayment_id'] = $this->db->mres($audit_info->request->post->repayment_id);
				$audit_data['disbursement_id'] = $this->db->mres($audit_info->request->post->disbursement_id);
				$audit_data['application_id'] = $this->db->get_first("SELECT application_id FROM disbursements d WHERE disbursement_id = '{$audit_data['disbursement_id']}'");
				$audit_data['module'] = "repayment";
				$audit_data['label'] = $this->db->mres($audit_info->request->post->receipt_number);
				
				if($audit_data['repayment_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
			else if($r['cm'] == "borrower/detailed_view")
			{
				$audit_data['action'] = "detailed-view";
				$audit_data['borrower_id'] = str_replace('["', '', str_replace('"]', '', $r['params']));
				$audit_data['module'] = "borrower";

				if($audit_data['borrower_id'])
				{
					$this->db->insert("audit_report", $audit_data);
					$entries++;
				}
			}
		}
		// echo "$entries entries made.<br />";
	}

}
