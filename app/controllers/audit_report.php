<?php

class audit_report extends Controller
{
	function __construct()
	{
		parent::Controller();
	}
	
	function get_audit_report($controller, $id)
	{
		$controller = $this->db->mres($controller);
		$sql = "
		SELECT date_format(created_on, '%d-%m-%y') as date, CONCAT(vu.first_name, ' ', vu.last_name) as user, val.*
		FROM vt_audit_log val LEFT JOIN vt_users vu ON val.user_id = vu.id 
		WHERE controller = '$controller' AND 
		(
			audit_info LIKE '%\"last_insert_id\":\"$id\"%' OR 
			audit_info LIKE '%\"id\":[\"$id\"]%' OR 
			params LIKE '%[\"$id\"%' OR 
			(
				audit_info LIKE '%\"get\":{\"id\":\"$id\"}%' AND 
				request_method = 'POST'
			)
		)";
		echo "$sql<br /><br /><br /><br />";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data = "";
				$audit_info = json_decode($r['audit_info']);
				//print_r($audit_info);
				if($audit_info->request->post) 
				{
					$data .= $this->parse_audit_info($audit_info->request->post);
				}
				if($audit_info->request->get) 
				{
					$data .= $this->parse_audit_info($audit_info->request->get);
				}
				echo "{$r['created_on']}: {$r['user']} - {$r['method']}<br />$data<br /><br />";
			}
		}
		die();
	}
	
	function user_footprint($id = '1')
	{
		if(G('mode') == "data_log")
			$this->data_log();


		$id = $this->db->mres($id);
		$ignore_cm = array(
			"audit_report/user_footprint", 
			"authentication/check_login", 
			"authentication/login", 
			//"authentication/second_factor", 
			"authentication/sudo", 
			"audit_log/user_footprint",
			
			"user/add",  
			"user/edit",  
			
			"loan_plan/get_details", 
			"borrower/get_details", 
			"jscript/load_css", 
			"jscript/load", 
			"repayment/calculate_repayment", 
			"repayment/calculate_repayment_from_disbursement", 
			"repayment/payment_schedules_ajax", 
			"payment_schedule/new_ps_date_ajax", 
			"payment_schedule/get_remarks", 
			"application/loan_summary", 
			"disbursement/cumulation", 
			"repayment/cumulation", 
			"payment_schedule/cumulation", 
			"application/consolidation_summary", 
			"cronjob/run", 
			"db_upgrade/apply",
			
			"payment_due/get_repayment_details", 
			"payment_due/get_repayment_listing", 
			"payment_due/get_next_receipt_number", 
			"payment_due/get_followup_details", 
			"payment_due/get_followup_listing", 
			"helper/file_preview", 
			"helper/image_preview", 
			"borrower/upload_image", 
			"borrower/get_address", 

			//"interview/un_search", 
			"files/borrower_images", 
			"delta/index", 
		);
		$ignore_methods = array(
			"detailed_view",
			"view",  
			"get_details", 
			"index", 
		);
		$ignore_cm_with_blank_post = array(
			"repayment/add", 
			//"interview/index", 
			"application_june/add", 
			"application_june/giveloan", 
			"demand_letter/add", 
			"application/edit",
			"application_june/edit",  
			"repayment/edit", 
			"user/edit", 
			"consolidate/loan", 
			"rejected_borrower/add", 
			"book/edit", 
			"borrower/edit", 
			"follow_up/edit", 
			"loan_plan/edit", 
			"payment/add", 
			"payment_schedule/edit",  
			"book_transfer/add", 
			"follow_up/add", 
			"api_key/add", 
			"authentication/second_factor", 
			"db/backup", 
		);
		$ignore_controllers = array(
			'api_key', 
			'external_connection', 
			//'db', 
		);
		
		//$ignore_cm = $ignore_methods = $ignore_cm_with_blank_post = $ignore_controllers = array();
		
		if(G("date"))
		{
			$date = iso_date(G("date") , get_option('date_input_format' , '%d-%m-%Y'));
		}
		else
		{
			$date = date("Y-m-d");
			$_GET['date'] = showdate($date , get_option('date_input_format' , '%d-%m-%Y'));
		}
		$date = $this->db->mres($date);
		$where[] = "created_on >= '$date' AND created_on < '$date' + INTERVAL 1 DAY";
		if(G("vt_user_id"))
		{
			$vt_user_id = $this->db->mres(G("vt_user_id"));
			$where[] = "vu.id = '$vt_user_id'";
		}
		if(G("controller"))
		{
			$controller = $this->db->mres(G("controller"));
			$where[] = "controller = '$controller'";
		}
		if(count($where)) $where = implode(" AND ", $where);
		
		if(!G('mode'))
			$sql = 
		"SELECT *, CONCAT(vu.first_name, ' ', vu.last_name) as user, CONCAT(controller, '/', method) as cm, date_format(created_on, '%h:%i %p') as time, date_format(created_on, '%d-%m-%Y') as date, date_format(created_on, '%M %Y') as monthyear 
		FROM vt_audit_log val 
		LEFT JOIN vt_users vu ON val.user_id = vu.id 
		WHERE 
		((controller NOT IN('jscript', 'page', 'loan_plan', 'cronjob', 'patch') AND 
		method NOT IN('user_footprint', 'cumulation', 'print_borrower_statement', 'print_account_statement', 'print_form3', 'index', 'get_details', 'view', 'loan_summary', 'get_repayment_listing', 'global_search_ajax', 'get_followup_listing', 'global_search_ajax', 'calculate_repayment_from_disbursement', 'get_next_receipt_number', 'pdf', 'pl_pdf', 'overdues_without_followup', 'ajax_request', 'calculate_repayment', 'global_search', 'new_ps_date_ajax', 'payment_schedules_ajax', 'giveloan_oct2015')) OR CONCAT(controller, '/', method) = 'interview/index') AND 
		$where 
		ORDER BY created_on DESC";
		else if(G('mode') == "after_office_hours")
			$sql = "SELECT *, CONCAT(vu.first_name, ' ', vu.last_name) as user, CONCAT(controller, '/', method) as cm, date_format(created_on, '%h:%i %p') as time, date_format(created_on, '%d-%m-%Y') as date, date_format(created_on, '%M %Y') as monthyear, date_format(created_on, '%k') as hour FROM vt_audit_log val LEFT JOIN vt_users vu ON val.user_id = vu.id WHERE (date_format(created_on, '%k') BETWEEN 21 AND 24 OR date_format(created_on, '%k') BETWEEN 0 AND 9) AND controller NOT IN ('cronjob', 'jscript', 'authentication') ORDER BY created_on DESC";
		else if(G('mode') == "repayment_deletes")
			$sql = "SELECT *, CONCAT(vu.first_name, ' ', vu.last_name) as user, CONCAT(controller, '/', method) as cm, date_format(created_on, '%h:%i %p') as time, date_format(created_on, '%d-%m-%Y') as date, date_format(created_on, '%M %Y') as monthyear FROM vt_audit_log val LEFT JOIN vt_users vu ON val.user_id = vu.id WHERE (controller = 'payment_due' and method = 'delete_repayment') OR (controller = 'repayment' and method = 'bulk_action') ORDER BY created_on DESC";
		else if(G('mode') == "application_deletes")
			$sql = "SELECT *, CONCAT(vu.first_name, ' ', vu.last_name) as user, CONCAT(controller, '/', method) as cm, date_format(created_on, '%h:%i %p') as time, date_format(created_on, '%d-%m-%Y') as date, date_format(created_on, '%M %Y') as monthyear FROM vt_audit_log val LEFT JOIN vt_users vu ON val.user_id = vu.id WHERE (controller = 'application' and method = 'bulk_action') AND audit_info LIKE '%delete%' ORDER BY created_on DESC";
		else if(G('mode') == "application_edits")
			$sql = "SELECT *, CONCAT(vu.first_name, ' ', vu.last_name) as user, CONCAT(controller, '/', method) as cm, date_format(created_on, '%h:%i %p') as time, date_format(created_on, '%d-%m-%Y') as date, date_format(created_on, '%M %Y') as monthyear FROM vt_audit_log val LEFT JOIN vt_users vu ON val.user_id = vu.id WHERE (controller = 'application_june' and method = 'edit') ORDER BY created_on DESC";
		else if(G('mode') == "repayment_edits")
			$sql = "SELECT *, CONCAT(vu.first_name, ' ', vu.last_name) as user, CONCAT(controller, '/', method) as cm, date_format(created_on, '%h:%i %p') as time, date_format(created_on, '%d-%m-%Y') as date, date_format(created_on, '%M %Y') as monthyear FROM vt_audit_log val LEFT JOIN vt_users vu ON val.user_id = vu.id WHERE (controller = 'payment_due' and method = 'edit_repayment') OR (controller = 'repayment' and method = 'edit') ORDER BY created_on DESC";

		// application deletes
		//SELECT val.id, created_on, controller, method, audit_info, url, CONCAT( vu.first_name,  ' ', vu.last_name ) AS user, CONCAT( controller,  '/', method ) AS cm, DATE_FORMAT( created_on,  '%h:%i %p' ) AS TIME FROM vt_audit_log val LEFT JOIN vt_users vu ON val.user_id = vu.id WHERE controller =  'application' AND (method ='delete' or audit_info like '%delete%' ) ORDER BY created_on DESC 



		//echo $sql."<br /><br />";
		$array = $this->db->get_rows($sql);
		$url = "<ul>";
		foreach($array as $r)
		{
			$suffix = $verb = $more_suffix = $get_params = $post_params = $extra = $audit_variable_style = $desc = "";
			$audit_info = json_decode($r['audit_info']);
			
			if(
				in_array($r['cm'], $ignore_cm) || in_array($r['controller'], $ignore_controllers) || 
				(
					in_array($r['method'], $ignore_methods) AND 
					$r['cm'] != "payment_due/index" AND 
					$r['cm'] != "interview/index" AND 
					$r['cm'] != "delta/index"
				) || 
				(
					count($audit_info->request->post) == 0 AND 
					in_array($r['cm'], $ignore_cm_with_blank_post)
				)
			)
			{
				continue;
			}
			
			$params = json_decode($r['params']);
			$audit_variables = $this->parse_audit_info("audit_info", $audit_info);
			if($audit_variables)
				$audit_variables = "{$r['url']}<br /><span class='audit_info'>$audit_variables</span><br />";
			
			if($r['method'] == "add" || $r['method'] == "create_repayment" || $r['method'] == "create_followup" || $r['method'] == "giveloan")
				$css_class="greentext";
			else if($r['method'] == "delete" || $r['method'] == "delete_repayment" || $r['method'] == "delete_followup" || ($r['method'] == "bulk_action" AND $audit_info->request->post->bulk_action == "delete"))
			{
				$css_class="redtext";

				$search = array('"', '[', ']'); $replace = array("", "", ""); $delete_id = "";
				
				if($r['controller'] == "repayment" || $r['controller'] == "payment_due")
				{
					if($r['cm'] == "payment_due/delete_repayment") 
						$delete_id = str_replace($search, $replace,  $r['params']);
					else if($r['cm'] == "repayment/bulk_action" && $audit_info->request->post->bulk_action == "delete")
					{
						$repayment_ids = $audit_info->request->post->id;
						$delete_id = $repayment_ids[0];
					}
					
					$indirect_audit_info_sql = "SELECT audit_info FROM audit_report WHERE action = 'add' AND module = 'repayment' AND repayment_id = '$delete_id'";
				}
				else if($r['controller'] == "application")
				{
					$application_ids = $audit_info->request->post->id;
					$delete_id = $application_ids[0];
					
					$indirect_audit_info_sql = "SELECT audit_info FROM audit_report WHERE action = 'add' AND module = 'disbursement' AND application_id = '$delete_id'";
					//die($indirect_audit_info_sql);
				}
				//echo $indirect_audit_info_sql;

				$indirect_audit_info = json_decode($this->db->get_first($indirect_audit_info_sql));

				$indirect_audit_variables = $this->parse_audit_info("audit_info", $indirect_audit_info);

				if($indirect_audit_variables)
					$audit_variables .= "<br /><span class='audit_info'>$indirect_audit_variables</span><br />";

				//$audit_variables = $r['url']."<br />".$audit_variables;

				// echo $audit_variables;
				// else
				// $audit_variables = "not sure".var_dump($indirect_audit_info);
			}
			else if($r['method'] == "edit" || $r['method'] == "edit_repayment" || $r['method'] == "edit_followup")
				$css_class="yellowtext";
			else if($r['method'] == "search" || $r['method'] == "cache_payment_due")
				$css_class="bluetext";
			else if($r['cm'] == "consolidate/loan")
				$css_class = "pinktext";
			else if($r['method'] == "print_pdf" || $r['method'] == "print_all")
				$css_class = "orangetext";
			else 
				$css_class="";
			
			if($r['cm'] == "payment_due/index")
			{
				$desc = "Generated CMR";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "disbursement/loans")
			{
				if($r['params'] == '["1"]')
					$dfg = 'Closed';
				else if($r['params'] == '["0"]')
					$dfg = 'Active';
				else 
					$dfg = $r['params'];
				$desc = "Generated $dfg Loan report";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "payment_due/delete_repayment") 
			{
				$desc = "Deleted Repayment ID {$r['params']} from CMR";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "payment_due/overdues_without_followup")
			{
				$desc = "Generated Overdues without Followup report";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "payment_due/global_search" || $r['cm'] == "payment_due/global_search_ajax")
			{
				$desc = "Searched {$audit_info->request->get->search_field} {$audit_info->request->get->keyword} on CMR Search";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "authentication/second_factor")
			{
				if($audit_info->request->post->submit_send_token == "Send Secure Code")
				{
					$desc = "Generated SMS code";
				}
				else if($audit_info->request->post->token)
				{
					$desc = "Logged in using SMS code: {$audit_info->request->post->token}";
				}
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "repayment/print_pdf")
			{
				$repayment_id = $this->db->mres($params[0]);
				$receipt_number = $this->db->get_first("SELECT receipt_number FROM repayments WHERE id = '$repayment_id'");
				$desc = "<a href='{$r['url']}'>Printed Receipt No. $receipt_number</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "repayment/print_payment_due")
			{
				$agent_id = $this->db->mres($audit_info->request->get->agent_id);
				$agent = $this->db->get_first("SELECT name FROM agents WHERE id = '$agent_id'");
				$agent_info = $agent_id ? " for agent: $agent" : "";
				$desc = "<a href='{$r['url']}'>Generated {$params[2]} CMR for {$params[0]} to {$params[1]}$agent_info</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "payment_due/cache_payment_due")
			{
				$desc = "Generated CMR";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "payment_schedule/print_pdf")
			{
				$application_id = $this->db->mres($params[0]);
				$account_number = $this->db->get_first("SELECT d.account_number FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE ap.id = '$application_id' AND ap.deleted = 0");
				$desc = "<a href='{$r['url']}'>Printed Payment Schedule for Account no. $account_number</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "repayment/add" || $r['cm'] == "payment_due/create_repayment")
			{
				$repayment_id = $this->db->mres($audit_info->last_insert_id);
				$repayment_url = site_url("repayment/detailed_view/$repayment_id");
				$receipt_number = $this->db->get_first("SELECT receipt_number FROM repayments WHERE id = '$repayment_id'");

				if($audit_info->request->post->close_loan == "1")
					$additional_title = "<span style='color: white; background: #050;'>and closed the loan</span>";
				else
					$additional_title = "";
				
				if($audit_info->notice == "failed")
					$failed_notice = " <span class='redtext'>but failed due to data entry errors</span>";
				else
					$failed_notice = "";

				if($r['cm'] == "payment_due/create_repayment") $extra = "from CMR";
				$desc = "<a href='$repayment_url'>Added a Repayment $additional_title - Receipt No. $receipt_number $extra $failed_notice</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "follow_up/add" || $r['cm'] == "payment_due/create_followup")
			{
				$followup_id = $this->db->mres($audit_info->last_insert_id);
				$followup_url = site_url("followup/detailed_view/$followup_id");
				$disbursement_id = $this->db->mres($audit_info->request->post->disbursement_id);
				if($disbursement_id)
					$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");
				else
				{
					$application_id = $this->db->mres($audit_info->request->post->application_id);
					$account_number = $this->db->get_first("SELECT d.account_number FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE ap.id = '$application_id' AND ap.deleted = 0");
				}
				
				if($r['cm'] == "payment_due/create_repayment") $extra = "from CMR";
				$desc = "<a href='".site_url("follow_up/detailed_view/$followup_id")."'>Created Followup for Account $account_number $extra</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "book_transfer/add" || $r['cm'] == "payment/add")
			{
				$li_id = $this->db->mres($audit_info->last_insert_id);
				$li_url = site_url($r['controller']."/detailed_view/$li_id");
				$title = make_title($r['controller']);
				$desc = "<a href='$li_url'>Added a $title of \${$audit_info->request->post->amount}</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "rejected_borrower/add")
			{
				$rejected_borrower_id = $this->db->mres($audit_info->last_insert_id);
				$rejected_borrower_url = site_url("rejected_borrower/detailed_view/$rejected_borrower_id");
				$rejected_borrower_name = $this->db->get_first("SELECT name FROM borrowers_rejected WHERE id = '$rejected_borrower_id'");
				$desc = "<a href='$rejected_borrower_url'>Added a Rejected Customer - $rejected_borrower_name</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "application_june/add" || $r['cm'] == "application_june/giveloan")
			{
				$disbursement_id = $this->db->mres($audit_info->disbursement_inserts->disbursement1_id);
				$disbursement_url = site_url("disbursement/detailed_view/$disbursement_id");
				$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");

				if($audit_info->notice == "failed")
					$failed_notice = " <span class='redtext'>but failed due to data entry errors</span>";
				else
					$failed_notice = "";

				$desc = "<a href='$disbursement_url'>Added a Disbursement - Account No. $account_number $failed_notice</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['method'] == "search")
			{
				if($audit_info->request->get->term)
				{
					$desc = "<a href='{$r['url']}'>Searched ".ucfirst($r['controller'])." for {$audit_info->request->get->term}</a>";
					$audit_variable_style = "display: none;";
				}
				else if($audit_info->request->get->terms)
				{
					$advanced_search = "";
					foreach($audit_info->request->get->terms as $k=>$v)
					{
						$and_or = ($k == 0) ? "":$audit_info->request->get->cons[$k];
						$advanced_search .= " $and_or {$audit_info->request->get->fields[$k]} {$audit_info->request->get->operators[$k]} {$audit_info->request->get->terms[$k]}";
					}
					$desc = "<a href='{$r['url']}'>Searched ".ucfirst($r['controller'])." for $advanced_search</a>";
					$audit_variable_style = "display: none;";
				}
			}
			else if($r['cm'] == "disbursement/print_all")
			{
				$disbursement_id = $this->db->mres($params[0]);
				$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");
				$desc = "<a href='{$r['url']}'>Printed All Docs for $account_number</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "borrower_statement/print_account_statement")
			{
				$disbursement_id = $this->db->mres($params[0]);
				$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");
				$desc = "<a href='{$r['url']}'>Printed Customer Account Statement for $account_number</a>";
			}
			else if($r['cm'] == "interview/index")
			{
				$api_connection_id = $this->db->mres($params[0]);
				if($params[0] !== false && $params[1] !== false)
				{
					$uid = $this->db->mres($params[1]);
					if($api_connection_id == "0")
					{
						$desc = "Interview Search for $uid from own system";
					}
					else
					{
						$api_name = $this->db->get_first("SELECT name FROM api_connections WHERE id = '$api_connection_id'");
						$desc = "Interview Search for $uid from $api_name";
					}	
				}
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "role/generate_permission")
			{
				$role_id = $this->db->mres($params[0]);
				$role_name = $this->db->get_first("SELECT name FROM vt_roles WHERE id = '$role_id'");
				$desc = "Generated Permission Grid for $role_name";
			}
			else if($r['cm'] == "role/set_permission")
			{
				$role_id = $this->db->mres($params[0]);
				$role_name = $this->db->get_first("SELECT name FROM vt_roles WHERE id = '$role_id'");
				$desc = "<a href='{$r['url']}'>Set Permissions for $role_name</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "analytics/clear_cache")
			{
				$desc = "Cleared Server Cache";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "demand_letter/print_pdf")
			{
				$dl_id = $this->db->mres($params[0]);
				$account_number = $this->db->get_first("SELECT d.account_number FROM demand_letters dl LEFT JOIN applications ap ON dl.application_id = ap.id LEFT JOIN disbursements d ON ap.id = d.application_id WHERE dl.id = '$dl_id'");
				$desc = "<a href='{$r['url']}'>Printed Demand Letter for $account_number</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "demand_letter/add")
			{
				$dl_id = $this->db->mres($audit_info->last_insert_id);
				$account_number = $this->db->get_first("SELECT d.account_number FROM demand_letters dl LEFT JOIN applications ap ON dl.application_id = ap.id LEFT JOIN disbursements d ON ap.id = d.application_id WHERE dl.id = '$dl_id'");
				$desc = "<a href='{$r['url']}'>Created a Demand Letter for $account_number</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "book/print_book")
			{
				$book_id = $this->db->mres($params[0]);
				$book = $this->db->get_first("SELECT name FROM books WHERE id = '$book_id'");
				$desc = "<a href='{$r['url']}'>Generated Book Report for $book from {$params[1]} to {$params[2]}</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "application_june/edit")
			{
				$application_id = $this->db->mres($audit_info->request->get->id);
				$account_number = $this->db->get_first("SELECT d.account_number FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE ap.id = '$application_id' AND ap.deleted = 0");
				$desc = "<a href='{$r['url']}'>Edited Disbursement Account no. $account_number</a>";
				$audit_variable_style = "display: none;";

				$past_audit_info_sql = "SELECT audit_info FROM audit_report WHERE module = 'disbursement' AND action IN ('add', 'edit') AND application_id = '$application_id' AND created_on < '{$r['created_on']}' ORDER BY created_on DESC LIMIT 1";
				//echo $past_audit_info_sql;
				$past_audit_info = json_decode($this->db->get_first($past_audit_info_sql));
				$past_audit_variables = $this->parse_audit_info("audit_info", $past_audit_info);
				$past_audit_variables = "<span class='audit_info'>PREVIOUS: $past_audit_variables</span><br />";
				$audit_variables .= "<br />".$past_audit_variables;

				$audit_variables = "<br />".$this->audit_diff($audit_info->request->post, $past_audit_info->request->post)."<br /><br />".$audit_variables;
			}
			else if($r['cm'] == "repayment/edit" || $r['cm'] == "payment_due/edit_repayment")
			{
				if($r['cm'] == "repayment/edit")
					$repayment_id = $this->db->mres($audit_info->request->get->id);
				if($r['cm'] == "payment_due/edit_repayment")
					$repayment_id = $this->db->mres($audit_info->request->post->repayment_id);
				$receipt_number = $this->db->get_first("SELECT receipt_number FROM repayments WHERE id = '$repayment_id'");
				$desc = "<a href='".site_url("repayment/detailed_view/$repayment_id")."'>Edited Repayment - Receipt No. $receipt_number</a>";
				$audit_variable_style = "display: none;";

				$past_audit_info_sql = "SELECT audit_info FROM audit_report WHERE module = 'repayment' AND action IN ('add', 'edit') AND repayment_id = '$repayment_id' AND created_on < '{$r['created_on']}' ORDER BY created_on DESC LIMIT 1";
				//echo $past_audit_info_sql;
				$past_audit_info = json_decode($this->db->get_first($past_audit_info_sql));
				$past_audit_variables = $this->parse_audit_info("audit_info", $past_audit_info);
				$past_audit_variables = "<span class='audit_info'>PREVIOUS: $past_audit_variables</span><br />";
				$audit_variables .= "<br />".$past_audit_variables;

				$audit_variables = "<br />".$this->audit_diff($audit_info->request->post, $past_audit_info->request->post)."<br /><br />".$audit_variables;
			}
			else if($r['cm'] == "borrower/edit")
			{
				$borrower_id = $this->db->mres($audit_info->request->get->id);
				$uid = $this->db->get_first("SELECT uid FROM borrowers WHERE id = '$borrower_id'");
				$name = $this->db->get_first("SELECT name FROM borrowers WHERE id = '$borrower_id'");
				$desc = "<a href='".site_url("borrower/detailed_view/$borrower_id")."'>Edited borrower - $uid - $name</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "loan_plan/edit")
			{
				$lp_id = $this->db->mres($audit_info->request->get->id);
				$name = $this->db->mres($audit_info->request->post->name);
				$desc = "<a href='".site_url("loan_plan/detailed_view/$lp_id")."'>Edited Loan Plan - $name</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "follow_up/edit" || $r['cm'] == "payment_due/edit_followup")
			{
				if($r['cm'] == "follow_up/edit")
				{
					$followup_id = $this->db->mres($audit_info->request->get->id);
					$application_id = $this->db->mres($audit_info->request->post->application_id);
					$disbursement_id = $this->db->get_first("SELECT d.id FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE application_id = '$application_id' AND ap.deleted = 0");
				}
				if($r['cm'] == "payment_due/edit_followup")
				{
					$followup_id = $this->db->mres($audit_info->request->post->followup_id);
					$disbursement_id = $this->db->mres($audit_info->request->post->disbursement_id);
				}
				$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");
				$desc = "<a href='".site_url("follow_up/detailed_view/$followup_id")."'>Edited Followup for Account $account_number</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "user/edit")
			{
				$user_id = $this->db->mres($audit_info->request->get->id);
				$username = $this->db->get_first("SELECT username FROM vt_users WHERE id = '$user_id'");
				$desc = "<a href='{$r['url']}'>Edited User - $username</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "book/edit")
			{
				$book_id = $this->db->mres($audit_info->request->get->id);
				$book = $this->db->get_first("SELECT name FROM books WHERE id = '$book_id'");
				$desc = "<a href='{$r['url']}'>Edited Book - $book</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "payment_schedule/edit")
			{
				$ps_id = $this->db->mres($audit_info->request->get->id);
				$account_number = $this->db->get_first("SELECT d.account_number FROM payment_schedule ps LEFT JOIN disbursements d ON ps.disbursement_id = d.id WHERE ps.id = '$ps_id'");
				$book = $this->db->get_first("SELECT name FROM books WHERE id = '$book_id'");
				$desc = "<a href='{$r['url']}'>Edited Payment Schedule ID $ps_id of loan $account_number</a>";
				$audit_variable_style = "display: none;";
			}
			else if($r['cm'] == "application/bulk_action")
			{
				if($audit_info->request->post->bulk_action == "assign_agent")
				{
					$agent_id = $this->db->mres($audit_info->request->post->agent_id);
					$agent = $this->db->get_first("SELECT name FROM agents WHERE id = '$agent_id'");
					$accounts = array();
					foreach($audit_info->request->post->id as $application)
					{
						$application = $this->db->mres($application);
						$accounts[] = $this->db->get_first("SELECT d.account_number FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE ap.id = '$application' AND ap.deleted = 0");
					}
					$accounts = implode(", ", $accounts);
					$desc = "Assigned $agent as agent for loan account(s) $accounts";
					$audit_variable_style = "display: none;";
				}
				if($audit_info->request->post->bulk_action == "delete")
				{
					$application_ids = $audit_info->request->post->id;
					$application_ids = implode(", ", $application_ids);
					//$agent = $this->db->get_first("SELECT name FROM agents WHERE id = '$agent_id'");
					$accounts = array();
					foreach($audit_info->request->post->id as $application)
					{
						$application = $this->db->mres($application);
						$account = $this->db->get_first("SELECT label FROM audit_report ar WHERE application_id = '$application'");
						$accounts[] = $account;
						$does_this_account_exist = $delete_note = "";
						if($account)
						{
							$does_this_account_exist = $this->db->get_first("SELECT id FROM disbursements WHERE account_number = '$account'");
							if($does_this_account_exist)
								$delete_note = "But account $account exists";
						}
					}
					$accounts = implode(", ", $accounts);
					$desc = "Deleted loan account $accounts <span style='color: white; background: #a00;'>$delete_note</span>";
					$audit_variable_style = "display: none;";
				}
			}
			else if($r['cm'] == "repayment/bulk_action")
			{
				if($audit_info->request->post->bulk_action == "delete")
				{
					$repayment_ids = $audit_info->request->post->id;
					$repayment_ids = implode(", ", $repayment_ids);
					$agent = $this->db->get_first("SELECT name FROM agents WHERE id = '$agent_id'");
					$accounts = array();
					foreach($audit_info->request->post->id as $application)
					{
						$application = $this->db->mres($application);
						$accounts[] = $this->db->get_first("SELECT d.account_number FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE ap.id = '$application' AND ap.deleted = 0");
					}
					$accounts = implode(", ", $accounts);
					$desc = "Deleted repayment ID $repayment_ids";
					$audit_variable_style = "display: none;";
				}
			}
			else if($r['cm'] == "consolidate/loan")
			{
				$application_id = $this->db->mres($audit_info->request->get->application_id);
				$account_number = $this->db->get_first("SELECT d.account_number FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id WHERE ap.id = '$application_id' AND ap.deleted = 0");
				$desc = "Consolidated loan - $account_number";
				$audit_variable_style = "display: none;";
			}
			
			else if($r['cm'] == "authentication/logout")
			{
				$desc = "Logged Out";
				$audit_variable_style = "display: none;";
			}
			else
			{
				$desc = "$verb $controller $suffix";
				$more_suffix = "- {$r['controller']}/{$r['method']}";
				if($params) $more_suffix .= $r['params'];
			}
			
			$css_user = str_replace(" ", "", strtolower($r['user']));

			if(G('mode') == "repayment_deletes" || G('mode') == "application_deletes" || G('mode') == "repayment_edits" || G('mode') == "application_edits")
			{
				if($r['monthyear'] != $previous_monthyear)
					$url .= "<li><h6>{$r['monthyear']}</h6></li>";
				$previous_monthyear = $r['monthyear'];
			}
			if(G('mode') == "application_deletes"){
				$extra_info='';
				if(!empty($r['audit_info'])){
					$audit_info=json_decode($r['audit_info']);
					$app_id=$audit_info->request->post->id[0];
					$sql="SELECT * FROM `applications` where id='$app_id'";
					$resultPk = $this->db->query($sql);
					if(mysqli_num_rows($resultPk) > 0)
					{
						$a = mysqli_fetch_assoc($resultPk);
						$b_name=$this->db->get_first("select name from borrowers where id='".$a['borrower_id']."'");
						$b_uid=$this->db->get_first("select uid from borrowers where id='".$a['borrower_id']."'");
						$extra_info="<b>Account Number:</b> {$a['account_number']}<br><b>Amount:</b> {$a['amount']}<br><b>Customer Name:</b> $b_name($b_uid)";
					}		
					
				}
				//print "<pre>"; print_r($a);die();
				$url .= "<li class=\"$css_class ".$css_user." {$r['controller']} {$r['method']}\"><span class=\"time\">{$r['time']}</span> <span class=\"detailed_time\">({$r['created_on']})</span> - {$r['user']} - $desc $more_suffix <br /><span class=\"parameters\" style=\"$audit_variable_style\">$audit_variables $extra_info</span></li>";
			}else{
				$url .= "<li class=\"$css_class ".$css_user." {$r['controller']} {$r['method']}\"><span class=\"time\">{$r['time']}</span> <span class=\"detailed_time\">({$r['created_on']})</span> - {$r['user']} - $desc $more_suffix <br /><span class=\"parameters\" style=\"$audit_variable_style\">$audit_variables</span></li>";
			}

			
			
			if(!$users[$css_user]) $users[$css_user] = $r['user'];
			if(!in_array($r['controller'], $controllers)) $controllers[] = $r['controller'];
			if(!in_array($r['method'], $methods)) $methods[] = $r['method'];
		}
		//print_r($users);
		$url .= "</ul>";
		$this->load->view("audit_report_new", array('data' => $url, 'users' => $users, 'controllers' => $controllers, 'methods' => $methods));
	}
	
	function parse_audit_info($name, $array)
	{
		foreach($array as $k=>$v)
		{
			if(is_object($v) || (is_array($v) AND count($v) > 0))
			{
				$rr = $this->parse_audit_info($k, $v);
				if($rr)
					$return[] = $rr;
			}
			else
			{
				$ignore_stuff = array('_form_name', 'module-view', '_class_name', 'submit_save_new', 'primary_key', 'submit_save_back', 'submit_save_stay');

				if(strlen($v) && !in_array($k, $ignore_stuff, true))
				{
					if(strpos($k, "identification_type_id") !== false)
						$v = $this->db->get_name_from_id("identification_types", $v);

					else if(strpos($k, "payment_type_id") !== false)
						$v = $this->db->get_name_from_id("payment_types", $v);
					
					else if(strpos($k, "frequency_id") !== false)
						$v = $this->db->get_name_from_id("time_frequencies", $v);
					
					else if(strpos($k, "country_id") !== false)
						$v = $this->db->get_name_from_id("countries", $v);
					
					else if(strpos($k, "loan_purpose_id") !== false)
						$v = $this->db->get_name_from_id("loan_purposes", $v);
					
					else if(strpos($k, "loan_type_id") !== false)
						$v = $this->db->get_name_from_id("loan_types", $v);

					else if(strpos($k, "loan_plan_id") !== false)
						$v = $this->db->get_name_from_id("loan_plans", $v);
					
					else if(strpos($k, "book_id") !== false)
						$v = $this->db->get_name_from_id("books", $v);
					
					else if(strpos($k, "interest_calculation_method_id") !== false)
						$v = $this->db->get_name_from_id("interest_calculation_methods", $v);
					
					$return[] = "$k: $v";
				}
			}
		}
		if(count($return))
		{
			$return = "$name: [".implode(", ", $return)."]";
			return $return;
		}
	}

	function data_log()
	{
		if(G('disbursement_id'))
		{
			$disbursement_id = G('disbursement_id');
			$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");
			$where_clause = "disbursement_id = '$disbursement_id'";
		}
		else if(G('borrower_id'))
		{
			$borrower_id = G('borrower_id');
			$where_clause = "borrower_id = '$borrower_id'";
		}
		$sql = "
			SELECT *, date_format(created_on, '%d-%m-%y') as date, date_format(created_on, '%h:%i %p') as time, CONCAT(vu.first_name, ' ', vu.last_name) as user 
			FROM audit_report ar 
			LEFT JOIN vt_users vu ON ar.user_id = vu.id 

			WHERE $where_clause 
			ORDER BY created_on DESC";
		$result = $this->db->get_rows($sql);
		$url = "<h2>Data log for account $account_number</h2></ul>";
		foreach($result as $r)
		{
			if($r['module'] == "disbursement") $index = "Account No. ".$r['label'];
			if($r['module'] == "repayment") $index = "Receipt No. ".$r['label'];
			if($r['module'] == "followup") $index = "ID: ".$r['followup_id'];

			if($r['action'] == "add")
				$css_class="greentext";
			else if($r['action'] == "delete")
				$css_class="redtext";
			else if($r['action'] == "edit")
				$css_class="yellowtext";
			else if($r['action'] == "consolidate")
				$css_class = "pinktext";
			else 
				$css_class="";
			
			$css_user = str_replace(" ", "", strtolower($r['user']));

			$audit_info = json_decode($r['audit_info']);

			$extra_notes = "";
			if($audit_info->request->post->disbursement_id && $r['module'] == "repayment" && $r['action'] == "edit")
				$extra_notes = " from CMR";


			$audit_variables = $this->parse_audit_info("audit_info", $audit_info);
			if($audit_variables)
				$audit_variables = "<span class='audit_info'>$audit_variables</span><br />";

			$audit_variable_style = "display: none;";

			$url .= "
			<li class=\"$css_class ".$css_user." {$r['module']} {$r['action']}\">
				<span class=\"time\">{$r['created_on']}</span> 
				{$r['user']} - {$r['action']}ed {$r['module']} $index $extra_notes<br />
				<span class=\"parameters\" style=\"$audit_variable_style\">$audit_variables</span>
			</li>";


			if(!$users[$css_user]) $users[$css_user] = $r['user'];
			if(!in_array($r['module'], $controllers)) $controllers[] = $r['module'];
			if(!in_array($r['action'], $methods)) $methods[] = $r['action'];
		}
		$url .= "</ul>";
		die($this->load->view("audit_report_new", array('data' => $url, 'users' => $users, 'controllers' => $controllers, 'methods' => $methods), true));
	}

	function audit_diff($one, $two)
	{
		//return "tango charlie";
		//print_r($one);
		foreach($one as $k=>$v)
		{
			//echo 'asd';	
			if(is_object($v) || (is_array($v) AND count($v) > 0))
			{
				$rr = $this->audit_diff($one->$k, $two->$k);
				if($rr)
					$return[] = $rr;
			}
			else
			{
				$ignore_stuff = array(
					'_form_name', 'module-view', '_class_name', 'submit_save_new', 'primary_key', 'submit_save_back', 'submit_save_stay', 
					'disbursement1_date', 

				);
				if(strlen($v) && !in_array($k, $ignore_stuff) && $one->$k != $two->$k)
				{
					if(strpos($k, "identification_type_id") !== false)
					{
						$two->$k = $this->db->get_name_from_id("identification_types", $two->$k);
						$one->$k = $this->db->get_name_from_id("identification_types", $one->$k);
					}
					else if(strpos($k, "payment_type_id") !== false)
					{
						$two->$k = $this->db->get_name_from_id("payment_types", $two->$k);
						$one->$k = $this->db->get_name_from_id("payment_types", $one->$k);
					}
					else if(strpos($k, "frequency_id") !== false)
					{
						$two->$k = $this->db->get_name_from_id("time_frequencies", $two->$k);
						$one->$k = $this->db->get_name_from_id("time_frequencies", $one->$k);
					}
					else if(strpos($k, "country_id") !== false)
					{
						$two->$k = $this->db->get_name_from_id("countries", $two->$k);
						$one->$k = $this->db->get_name_from_id("countries", $one->$k);
					}
					else if(strpos($k, "loan_purpose_id") !== false)
					{
						$two->$k = $this->db->get_name_from_id("loan_purposes", $two->$k);
						$one->$k = $this->db->get_name_from_id("loan_purposes", $one->$k);
					}
					else if(strpos($k, "loan_type_id") !== false)
					{
						$two->$k = $this->db->get_name_from_id("loan_types", $two->$k);
						$one->$k = $this->db->get_name_from_id("loan_types", $one->$k);
					}
					else if(strpos($k, "loan_plan_id") !== false)
					{
						$two->$k = $this->db->get_name_from_id("loan_plans", $two->$k);
						$one->$k = $this->db->get_name_from_id("loan_plans", $one->$k);
					}
					else if(strpos($k, "book_id") !== false)
					{
						$two->$k = $this->db->get_name_from_id("books", $two->$k);
						$one->$k = $this->db->get_name_from_id("books", $one->$k);
					}
					else if(strpos($k, "interest_calculation_method_id") !== false)
					{
						$two->$k = $this->db->get_name_from_id("interest_calculation_methods", $two->$k);
						$one->$k = $this->db->get_name_from_id("interest_calculation_methods", $one->$k);
					}
					
					$return[] = "$k: <span class='redtext'>{$two->$k}</span> changed to <span class='greentext'>{$one->$k}</span>";
				}
			}
		}
		if(count($return))
		{
			$return = implode("<br /> ", $return);
			return $return;
		}
	}
	function archive()
	{
		set_time_limit(0);
		$date = strtotime("-7 day");
		$date=date('Y-m-d', $date);
		$sql="insert into vt_audit_log_backup(select * from vt_audit_log where created_on < '$date');";
		if(!$this->db->query($sql))
		{
			flash_message("error", "Failed to archive data.");
		}else{
			$sql="delete from vt_audit_log where created_on < '$date';";
			$this->db->query($sql);
			flash_message("success", "Audit log data archived." );
		}
		goback();
	}
}
