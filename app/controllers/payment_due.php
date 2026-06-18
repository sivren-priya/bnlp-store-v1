<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	Reports Custom Controller
	
*/
class payment_due extends Controller
{
	function __construct()
	{
		parent::Controller();
		load_helper("voucher");
		load_helper("loan");
		load_helper("borrower");
		
		$this->enable_cache = false;
	}
	
	function setup_pdr_sql($opening_date, $closing_date)
	{
		$this->select_fields = "SELECT ag.name as agent, ag.id as agent_id, ap.vt_user_id, d.date, d.first_payment_date, d.account_number, d.id as disbursement_id, d.amount as loan_amount, d.late_fee, b.id as bid, b.name as borrower, d.borrower_annual_income as annual_income, b.home_phone, b.hand_phone, b.work_phone, b.blacklisted, b.blacklist_date, b.rating as borrower_rating, br.name as blacklist_reason, b.image, b.uid as borrower_uid, b.borrower_remarks as borrower_remarks, b.address1, b.address2, s.name as surety, s.uid as surety_uid, s.id as sid, tf.name as payment_frequency, tf1.name as interest_frequency, icm.name as interest_calculation_method, ap.id as application_id, d.Remarks, b.sms_phone, b.email, interest_rate, CASE d.status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END as loan_status, 
			d.giro_account_number, gb.name as giro_bank, d.giro_approval_date, d.borrower_bank_account_number, gb.swift as giro_swift_code, 
			d.dda_number, b.company as borrower_company, b.designation, po.name as position, b.vip, 
			b.mlcb_last_os_principal, b.mlcb_last_datetime_request, b.mlcb_last_no_of_loans, bc.incorporation_number as incorporation_number, 
			d.giro_bank as giro_batch_number, d.giro_remarks as giro_remarks, 
		";

		$this->select_fields_debug = "SELECT ag.name as agent, ag.id as agent_id, ap.vt_user_id, d.date, d.first_payment_date, d.account_number, b.blacklisted, ";

		//followup date/remarks/creator
		$sancd_order = "DESC";
		if(get_option("show_any_next_call_date"))
		{
			$sancd = " AND next_call_date >= CURDATE()";
			$sancd_order = "ASC";
		}

		$followup_drc = "
		IFNULL((SELECT next_call_date FROM calls WHERE application_id = ap.id $sancd AND deleted = 0 ORDER BY next_call_date $sancd_order LIMIT 1), '0000-00-00') as followup_date, 
					  (SELECT remarks FROM calls WHERE application_id = ap.id AND next_call_date >= due_date AND deleted = 0 ORDER BY next_call_date DESC, id DESC LIMIT 1) as followup_remarks,
					   (SELECT date FROM calls WHERE application_id = ap.id AND date = CURDATE() AND deleted = 0 LIMIT 1) as call_date,
		(SELECT (SELECT first_name FROM vt_users WHERE id = c.created_by)
			FROM calls c 
			WHERE c.application_id = ap.id AND c.next_call_date >= due_date AND c.deleted = 0 
			ORDER BY c.next_call_date DESC, c.id DESC LIMIT 1 
		) as followup_remarks_creator
		";

/*
		//removed the join from audit report table on 22-03-2018
		
		$followup_drc = "
		IFNULL((SELECT next_call_date FROM calls WHERE application_id = ap.id $sancd AND deleted = 0 ORDER BY next_call_date $sancd_order LIMIT 1), '0000-00-00') as followup_date, 
					  (SELECT remarks FROM calls WHERE application_id = ap.id AND next_call_date >= due_date AND deleted = 0 ORDER BY next_call_date DESC, id DESC LIMIT 1) as followup_remarks,
					   (SELECT date FROM calls WHERE application_id = ap.id AND date = CURDATE() AND deleted = 0 LIMIT 1) as call_date,
		(SELECT (SELECT first_name FROM vt_users WHERE id = ar.user_id)
			FROM calls c 
			LEFT JOIN audit_report ar ON ar.followup_id = c.id AND ar.action = 'add' 
			WHERE c.application_id = ap.id AND c.next_call_date >= due_date AND ar.disbursement_id = c.disbursement_id AND c.deleted = 0 
			ORDER BY c.next_call_date DESC, c.id DESC LIMIT 1 
		) as followup_remarks_creator
		";

*/
		
		//28th oct 2014 - AND next_call_date >= due_date was removed from followup_remarks to make sure the followup remarks appear even if the loan isnt due today. It wasn't appearing for loans without a due date but was somehow appearing in the followup box
		//16122015 " AND next_call_date >= due_date AND next_call_date <= '$closing_date'" was added for followup date to make loans appear on next call dates of non latest followups also. and to filter out followups before due date.
		//16122015 - "next_call_date >= due_date AND " removed from both followup date and remarks because not sure why its there.
		$this->select_clause = "
		(SELECT COUNT(id) FROM demand_letters dl WHERE application_id = ap.id) as dl_count, 
		(SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '1' AND deleted = 0) as skip_count, 
		
		IFNULL(SUM(r.principal), 0) as paid_principal, 
		IFNULL(SUM(r.interest - IF(r.compound_interest > 0 AND r.compound_interest <= r.interest AND d.date >= '2015-10-01', r.compound_interest, 0)), 0) as paid_interest, 
		IFNULL(SUM(r.interest), 0) as paid_ici, 
		IF(d.interest_calculation_method_id IN(2, 3), IFNULL(SUM(r.principal), 0), IFNULL(SUM(r.principal+r.interest), 0)) as paid_amount, 
		IFNULL(SUM(r.late_fee), 0) as paid_late_fee, 
		
		IF(d.interest_calculation_method_id = 2, d.amount, IFNULL((SELECT SUM(principal) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 AND date <= '$closing_date'), 0)) as psprincipal, 
		IF(d.interest_calculation_method_id = 2, d.amount, IFNULL((SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 AND date <= '$closing_date'), 0)) as psinterest, 
		
		IF(d.interest_calculation_method_id IN(2), d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND deleted = 0), IFNULL((SELECT SUM(principal+interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0), 0)) as psamount, 
		
		IF(d.interest_calculation_method_id = 2, 
			ROUND(
				interest_rate/100*tf1.ratio/12*(d.amount-IFNULL(SUM(r.principal), 0))*(
				PERIOD_DIFF(
					DATE_FORMAT(
						'$closing_date' 
						+ interval (DATE_FORMAT(d.first_payment_date, '%e') - DATE_FORMAT('$closing_date', '%e')) day 
						- interval IF(DATE_FORMAT(d.first_payment_date, '%e') > DATE_FORMAT('$closing_date', '%e'), 1, 0) month
					, '%Y%m'), 
					DATE_FORMAT(IFNULL((SELECT date FROM repayments WHERE date < '$closing_date'  AND disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1), d.first_payment_date - interval 1 month), '%Y%m'))
				), 
			2), 
			IFNULL((SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 AND date <= '$closing_date'), 0) - IFNULL(SUM(r.interest - IF(r.compound_interest > 0 AND r.compound_interest <= r.interest AND d.date >= '2015-10-01', r.compound_interest, 0)), 0)
		) as due_interest, 
		
		IF(d.interest_calculation_method_id IN(2), 0, IFNULL((SELECT SUM(principal) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 AND date <= '$closing_date'), 0) - IFNULL(SUM(r.principal), 0)
		) as due_principal, 
		
		IFNULL((SELECT SUM(late_interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 AND date <= '$closing_date'), 0) as due_li, 
		
		IFNULL((SELECT SUM(contract_variation_fee) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 AND date BETWEEN '$opening_date' AND '$closing_date'), 0) - IFNULL((SELECT SUM(contract_variation_fee) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND date BETWEEN '$opening_date' AND '$closing_date' AND deleted = 0), 0) as ps_other_fees, 
		
		IF((SUM(r.interest)) - (SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 AND date <= '$closing_date') > 0, (SUM(r.interest)) - (SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 AND date <= '$closing_date'), 0) as overpaid_interest, 
		
		IFNULL((SELECT amount FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1), 0) as last_paid_amount, 
		
		(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as last_paid_date, 
		
		IF(d.interest_calculation_method_id = 2, 
			'$closing_date' 
				+ interval (DATE_FORMAT(d.first_payment_date, '%e') - DATE_FORMAT('$closing_date', '%e')) day 
				- interval IF(DATE_FORMAT(d.first_payment_date, '%e') > DATE_FORMAT('$closing_date', '%e'), 1, 0) month, 
			(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 AND date <= '$closing_date' ORDER by date DESC LIMIT 1)
		) as due_date,  
		
		$followup_drc
		
		";

		$this->from_clause = "
		FROM disbursements d 
		LEFT JOIN repayments r ON r.disbursement_id=d.id AND r.deleted = '0'
		LEFT JOIN applications ap ON d.application_id = ap.id  
		LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		LEFT JOIN borrowers_corporate bc ON bc.borrower_id = b.id 
		LEFT JOIN borrowers s ON ap.new_surety_id = s.id 
		LEFT JOIN blacklist_reasons br ON b.blacklist_reason_id = br.id 
		LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id 
		LEFT JOIN time_frequencies tf1 ON d.interest_frequency_id = tf1.id 
		LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id 
		LEFT JOIN giro_banks gb ON d.giro_bank_id = gb.id 
		LEFT JOIN positions po ON b.position_code = po.code 
		";
		$this->order_clause = "ORDER BY due_date DESC, cast(REPLACE(REPLACE(d.account_number, (SELECT value FROM `options` WHERE name = 'account_number_suffix'), ''), (SELECT value FROM `options` WHERE name = 'account_number_prefix'), '')+0 as unsigned) desc";
	}
	
	function regenerate()
	{
		$this->db->query("DELETE FROM payment_due_report WHERE 1;");
		redirect("index.php/payment_due/cache_payment_due");
	}

	function ajax_request($opening_date = '', $closing_date = '', $type = 'Due')
	{
		// Prefer GET params so dates with slashes (dd/mm/yyyy) are not broken by path segments
		if (G('opening_date') !== null && G('opening_date') !== '') $opening_date = G('opening_date');
		if (G('closing_date') !== null && G('closing_date') !== '') $closing_date = G('closing_date');
		if (G('type') !== null && G('type') !== '') $type = G('type');
		$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
		$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
		$this->index($opening_date, $closing_date, $type);
		//$this->cache_payment_due($opening_date, $closing_date, $type);
	}
	
	function index($opening_date = '', $closing_date = '', $type = 'Due', $mode)
	{
		if(!$opening_date) $opening_date = date("Y-m-d");
		if(!$closing_date) $closing_date = date("Y-m-d");
		
		$show_contact = true;
		$current_date = date('Y-m-d');
		
		$agent_id = G('agent_id');
		if($agent_id) $agent_clause = "AND ag.id = '$agent_id'";
		else $agent_clause = "";
		
		if($type == "Due" || $type == "Due + filter < 20 cents")
		{
			$date_clause = "AND due_date >= '$opening_date'";
			$followup_clause = "AND followup_date >= '$opening_date'";
			$blacklisted_clause = "AND b.blacklisted = '0'";
			if($type == "Due + filter < 20 cents")
			{
				$having_clause = "AND due_principal+due_interest+due_li > 0.20";
			}
		}
		else if($type == "Due and Outstanding(Past)") $date_clause = "";
		else if($type == "Due and Outstanding(Current)") $date_clause = "AND date_format(due_date, '%d') BETWEEN date_format('$opening_date', '%d') AND date_format('$closing_date', '%d')";
		else if($type == "Blacklisted")
		{
			$blacklisted_clause = "AND b.blacklisted = '1'";
			$loss_clause = "d.amount - (SELECT SUM(r.amount) FROM repayments r WHERE disbursement_id = d.id AND deleted = 0) as loss, ";
		}
		else if($type == "Due(WC)")
		{
			$show_contact = false;
			$date_clause = "AND due_date >= '$opening_date'";
			$followup_clause = "AND followup_date >= '$opening_date'";
			$blacklisted_clause = "AND b.blacklisted = '0'";
		}
		else if($type == "Overdue")
		{
			$show_contact = false;
			$date_clause = "AND due_date < '$opening_date'";
			$followup_clause = "AND followup_date > '0000-00-00'";
			$blacklisted_clause = "AND b.blacklisted = '0'";
		}
		else if($type == "Due and Overdue")
		{
			$show_contact = false;
			$date_clause = "AND due_date <= '$opening_date'";
			$followup_clause = "AND followup_date > '0000-00-00'";
			$blacklisted_clause = "AND b.blacklisted = '0'";
		}
		$blacklisted_clause = "";
		
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		else $ro_where = "";
		
		if(!isset($having_clause)) $having_clause = "";
		if(!isset($loss_clause)) $loss_clause = "";
		
		if(!get_option("pdr_disable_permit_fee"))
		{
			$ps_other_fee_clause = "OR ps_other_fees > 0";
		}
		else if(!isset($ps_other_fee_clause)) $ps_other_fee_clause = "";

		$followup_date_without_due_clause = "";
		if(get_option("pdrb_show_followup_without_dues"))
			$followup_date_without_due_clause = "OR (followup_date <= '$closing_date' $followup_clause) ";
		
		$this->setup_pdr_sql($opening_date, $closing_date);

		if(get_option('show_bad_debts_in_cmr'))
			$status_clause = "d.status != '1'";
		else
			$status_clause = "d.status = '0'";
		
		// Giro removed from system.
		$dbs_nondbs = "";

		#PAYMENT DUES 
		$sql = "
		
		{$this->select_fields} $loss_clause {$this->select_clause} {$this->from_clause}
		
		WHERE $status_clause $blacklisted_clause $ro_where $agent_clause $dbs_nondbs AND ap.deleted = 0

		GROUP BY d.id
		HAVING (
			(due_date <= '$closing_date' ". /* AND due_date >= d.first_payment_date */ " $date_clause) 
			OR (followup_date <= '$closing_date' $followup_clause) 
		) AND 
		psamount >= paid_amount - overpaid_interest AND 
		(due_principal > 0 OR due_interest > 0 OR due_li > 0 $followup_date_without_due_clause $ps_other_fee_clause) 
		$having_clause
		
		{$this->order_clause}
		";
		//die($sql);
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			$totals = array();
			$dues_count = mysqli_num_rows($result);
			$o = $this->load->controller("repayment");
			
			/* Temporarily store DB positions for converting position_code to position.name */
			$positions = $this->db->get_hash("SELECT code, name FROM positions");
			/* Default value for position code */
			$default_position_code = $this->db->get_first("Select code FROM positions WHERE `name` = 'Others' LIMIT 1");
			
			while($r = mysqli_fetch_assoc($result))
			{
				$contact_number = get_clubbed_contact_details($r['bid']);
				$due_amount_raw_pk=$r['due_principal'] + $r['due_interest'] + $r['due_li'];
				if(get_option("hide_overdue_withoutfollowup_if_due_is_less_than_1") && $due_amount_raw_pk < 1){
					if($due_amount_raw_pk < 1){
						continue;
					}
				}
				
				$r['due_amount'] = $r['due_principal'] + $r['due_interest'];
				$r['due_amount'] += $r['due_li']; //for consolidated loans with PS having LIs
				if(floatval($r['overpaid_interest']) > 0.00 && false)
				{
					$r['due_amount'] += $r['overpaid_interest'];
				}
				$r['due_amount'] = round($r['due_amount'], 2);
				
				#new logic
				if($mode == "excel")
				{
					$repayment_calculation = $o->calculate_repayment($r['application_id'], date('Y-m-d'));
					$repayment_calculation = json_decode($repayment_calculation);
					$r['due_late_fee'] = $repayment_calculation->late_fee;
					$r['due_late_interest'] = $repayment_calculation->late_interest;
					$r['due_compound_interest'] = $repayment_calculation->compound_interest;
				}
				
				if($r['loss'])
				{
					if($r['loss'] > 0) $r['loss_text'] = "<br />Loss: {$r['loss']}";
					else $r['loss_text'] = "<br />Profit: {$r['loss']}";
				}
				if($r['blacklisted'] == "1")
				{
					$r['blacklisted_text'] = "<span class=\"blacklist_alert\"> [BLACKLISTED]</span>";
				}
				if($r['vip'] == "Yes")
				{
					$r['vip_text'] = "";
				}

				if($r['Remarks']) $asterix = "*";
				else $asterix = "";
				
				$disbursement_url = site_url("disbursement/detailed_view/".$r['disbursement_id']);
				$repayment_url = site_url("repayment/add?application_id=".$r['application_id']);
				$call_url = site_url("follow_up/add?application_id=".$r['application_id']);

				if(strtotime($r['due_date']) >= strtotime($opening_date) && strtotime($r['due_date']) <= strtotime($closing_date))
				{
					$r['due_date_label'] = showdate($r['due_date'], get_option('date_display_format' , '%d-%m-%Y'));
				}
				else if(strtotime($r['followup_date']) >= strtotime($opening_date) && strtotime($r['followup_date']) <= strtotime($closing_date))
				{
					$r['due_date_label'] = "Followups";
				}
				
				else if(strtotime($r['due_date']) < strtotime($opening_date))
				{
					if(diff_date($r['due_date'], $opening_date) <= 3)
						$r['due_date_label'] = "OverDue 3 days";
					else if(diff_date($r['due_date'], $opening_date) <= 7)
						$r['due_date_label'] = "OverDue 7 days";
					else if(diff_date($r['due_date'], $opening_date) <= 15)
						$r['due_date_label'] = "OverDue 15 days";
					else if(diff_date($r['due_date'], $opening_date) <= 30)
						$r['due_date_label'] = "OverDue 30 days";
					else if(diff_date($r['due_date'], $opening_date) <= 60)
						$r['due_date_label'] = "OverDue 60 days";
					else if(diff_date($r['due_date'], $opening_date) > 60)
						$r['due_date_label'] = "OverDue 61+ days";
				}
				$r['due_date_raw'] = $r['due_date'];
				$r['due_date'] = showdate($r['due_date'], get_option('date_display_format' , '%d-%m-%Y'));
				
				$total_ps_interest = $this->db->get_first("(SELECT SUM(interest) FROM payment_schedule WHERE application_id = '{$r['application_id']}' AND skip = '0' AND deleted = 0)");
				$total_due_message = ($r['loan_amount'] - $r['paid_principal'])."[P] + ".($total_ps_interest - $r['paid_interest'])."[I without CI] + {$repayment_calculation->late_fee}[LF] + {$repayment_calculation->late_interest}[LI] = ".round(($r['loan_amount'] - $r['paid_principal']) + ($total_ps_interest - $r['paid_interest']) + $repayment_calculation->late_fee+$repayment_calculation->late_interest, 2);
				
				if($r['ps_other_fees'] > 0 && !get_option("pdr_disable_permit_fee")) $ps_other_fees = $r['ps_other_fees'];
				else $ps_other_fees = "";
				
				if($r['dl_count'] > 0) $condemn = "<br />[condemn - {$r['dl_count']} times]";
				else $condemn = "";

				//get historical address
				$dcd = get_disbursement_contact_details($r['disbursement_id']);
				
				$r['hand_phone'] = $dcd['b1']['hand_phone'] ? $dcd['b1']['hand_phone'] : $r['hand_phone'];
				$r['home_phone'] = $dcd['b1']['home_phone'] ? $dcd['b1']['home_phone'] : $r['home_phone'];
				$r['work_phone'] = $dcd['b1']['work_phone'] ? $dcd['b1']['work_phone'] : $r['work_phone'];
				$r['sms_phone'] = $dcd['b1']['sms_phone'] ? $dcd['b1']['sms_phone'] : $r['sms_phone'];
				
				/* (2017-01-04)Ryan: overwrite $contact_number */
				$contact_number = array();
				if( $r['hand_phone'] ) $contact_number[] = "HP: ".$r['hand_phone'];
				if( $r['home_phone'] ) $contact_number[] = "Home: ".$r['home_phone'];
				if( $r['work_phone'] ) $contact_number[] = "O: ".$r['work_phone'];
				$contact_number = implode(" ", $contact_number);
				
				$linkStyle='';	
				if(get_option("show_branch_selection")){
					$branch_id = $this->db->get_first("Select branch_id FROM disbursements WHERE `id` = ".$r['disbursement_id']);
					if($branch_id)
					{
						$branch_color = $this->db->get_first("Select color FROM branch WHERE `id` = ".$branch_id);
						$linkStyle = " style='color:$branch_color' ";
					}
				}
				
				
				$dues[$r['due_date_label']][] = array(
					'agent' => $r['agent'], 
					'agent_id' => $r['agent_id'], 
					'due_date' => $r['due_date'], 
					'due_date_raw' => $r['due_date_raw'], 
					'loan_date' => showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y')), 
					'followup_date_raw' => $r['followup_date'], 
					'followup_date' => showdate($r['followup_date'], get_option('date_display_format' , '%d-%m-%Y')), 
					'followup_remarks' => $r['followup_remarks'],
					'followup_remarks_creator' => $r['followup_remarks_creator'],
					'account_number' => "<a href='$disbursement_url' $linkStyle>".$r['account_number']."</a>$condemn", 
					'account_number_raw' => $r['account_number'],
					'borrower' => $r['borrower'], 
					'loss_text' => $r['loss_text'], 
					'blacklisted_text' => $r['blacklisted_text'], 
					'blacklist_reason' => $r['blacklist_reason'], 
					'blacklist_date' => $r['blacklist_date'], 
					'borrower_rating' => $r['borrower_rating'], 
					'borrower_id' => $r['bid'], 
					'annual_income' => $r['annual_income'], 
					'address1' => $dcd['b1']['address1'] ? $dcd['b1']['address1'] : $r['address1'], 
					'address2' => $dcd['b1']['address2'] ? $dcd['b1']['address2'] : $r['address2'], 
					'image' => $r['image'], 
					'loan_status' => $r['loan_status'], 
					'vt_user_id' => $r['vt_user_id'], 
					
					'blacklisted' => $r['blacklisted'], 
					'vip' => $r['vip'],
					'vip_text' => $r['vip_text'],
					'dl_count' => $r['dl_count'], 
					'due_principal' => $r['due_principal'], 
					'due_interest' => $r['due_interest'], 
					'due_li' => $r['due_li'], 

					'contact_number' => "<a href='$call_url'>".$contact_number."</a>", 
					'hand_phone' => $r['hand_phone'], 
					'home_phone' => $r['home_phone'], 
					'work_phone' => $r['work_phone'], 
					'sms_phone' => $r['sms_phone'],
					'borrower_email' => $dcd['b1']['email'] ? $dcd['b1']['email'] : $r['email'],
					'borrower_uid' => $r['borrower_uid'], 
					'borrower_remarks' => $r['borrower_remarks'], 

					'surety_id' => $r['sid'], 
					'surety_uid' => $r['surety_uid'], 
					'surety' => $r['surety'], 
					
					'call_action' => "<a href='$call_url' style='font-size: 12px; text-decoration: none;'>(+)</a>", 
					'loan_amount' => $r['loan_amount'], 
					'payment_frequency' => $r['payment_frequency'], 
					'interest_frequency' => $r['interest_frequency'], 
					'interest_calculation_method' => $r['interest_calculation_method'], 
					'interest_rate' => $r['interest_rate'], 
					'paid_principal' => $r['paid_principal'], 
					'os_principal' => $r['loan_amount'] - $r['paid_principal'], 
					'paid_interest' => $r['paid_interest'], 
					'paid_ici' => $r['paid_ici'], 
					'paid_late_fee' => $r['paid_late_fee'], 
					'due_amount' => "<a href='$repayment_url'>$".number_format($r['due_amount'], 2, '.', '')."$asterix</a>",
					'ps_other_fees' => $ps_other_fees, 
					'due_amount_raw' => $r['due_amount'], 
					'due_late_fee' => $r['due_late_fee'], 
					'due_late_interest' => $r['due_late_interest'], 
					'last_paid_amount' => $r['last_paid_amount'], 
					'last_paid_date' => showdate($r['last_paid_date'], get_option('date_display_format' , '%d-%m-%Y')), 
					
					'remarks' => $r['Remarks'], 
					'total_due_message' => $total_due_message, 
					
					'disbursement_id' => $r['disbursement_id'],
					'application_id' => $r['application_id'],  

					'first_payment_date' => $r['first_payment_date'], 

					'giro_bank' => $r['giro_bank'], 
					'giro_batch_number' => $r['giro_batch_number'], 
					'giro_remarks' => $r['giro_remarks'], 
					'giro_account_number' => $r['giro_account_number'], 
					'giro_approval_date' => $r['giro_approval_date'], 
					'borrower_bank_account_number' => $r['borrower_bank_account_number'], 
					'giro_swift_code' => $r['giro_swift_code'], 
					'dda_number' => $r['dda_number'], 
					'position' => $dcd['b1']['position_code'] ? $positions[ $dcd['b1']['position_code'] ] : ((!$r['position'])? $default_position_code: $r['position']), 
					'borrower_company' => $dcd['b1']['company'] ? $dcd['b1']['company'] : $r['borrower_company'], 
					'designation' => $dcd['b1']['designation'] ? $dcd['b1']['designation'] : $r['designation'], 
					'mlcb_last_os_principal' => $r['mlcb_last_os_principal'], 
					'mlcb_last_datetime_request' => $r['mlcb_last_datetime_request'], 
					'mlcb_last_no_of_loans' => $r['mlcb_last_no_of_loans'], 
					'call_date' => $r['call_date']
				);
				
				$totals[$r['due_date_label']]['loan_amount'] += $r['loan_amount'];
				$totals[$r['due_date_label']]['paid_principal'] += $r['paid_principal'];
				$totals[$r['due_date_label']]['paid_interest'] += $r['paid_interest'];
				$totals[$r['due_date_label']]['paid_late_fee'] += $r['paid_late_fee'];
				$totals[$r['due_date_label']]['due_amount'] += $r['due_amount'];
			}
		}
		$data['opening_date'] = $opening_date;
		$data['closing_date'] = $closing_date;
		$data['dues_count'] = $dues_count;
		$data['show_contact'] = $show_contact;
		$data['current_data'] = $current_data;
		$data['totals'] = $totals;
		$data['dues'] = $dues;
		
		if($mode == "excel")
		{
			$this->dump_excel($data);
		}
		else if($mode == "giro" || G('mode') == "giro")
		{
			$current_date = date("dmY");
			$giro_closing_date = date("dmY", strtotime($closing_date));
			$lender_name = get_option('lender_name');
			$giro_org_id = get_option('giro_org_id');
			$giro_ban = get_option('giro_bank_account_number');
			//header
			$giro = "HEADER,$current_date,$giro_org_id,$lender_name,\n";
			$counter = 0;
			
			if(substr( G('additional_mode'), 0, 4 ) == "dues")
			{
				foreach($dues as $x1=>$d1)
				{
					if($x1 != "Followups")
					{
						foreach($d1 as $d)
						{
							if($d['giro_account_number'] && !$d['blacklisted'])
							{
								$gan = str_replace(" ", "", str_replace("-", "", $d['giro_account_number']));
								$b = str_replace(",", "", $d['borrower']);
								$b = substr($b, 0, 35);
								$b_uid = $d['dda_number'] ? $d['dda_number'] : $d['borrower_uid'];
								$due_amount_raw = $d['due_amount_raw'];
								$giro_swift_code = $d['giro_swift_code'];
								$due_date = date("dmY", strtotime($d['due_date_raw']));

								if($d['giro_bank'] == "DBS BANK LTD")
									$d02 = "SCE";
								else
									$d02 = "COL";

								$counter++;
								$total_due += $due_amount_raw;

								//5th field $giro_closing_date changed to $due_date
								$giro .= "PAYMENT,$d02,$giro_ban,SGD,$due_date,SGD,00024,$giro_closing_date,,,$b,,,,,$gan,,,,,$giro_swift_code,,,,,,,$due_amount_raw,,,,,30,,$b_uid,,,,,,,,OTHR,,,,,,,,,,,,,,,,,,,,,,,,,,\n";
							}
						}
					}
				}
			}
			if(G('additional_mode') == "followups")
			{
				foreach($dues as $x1=>$d1)
				{
					if($x1 == "Followups")
					{
						foreach($d1 as $d)
						{
							if($d['giro_account_number'] && !$d['blacklisted'])
							{
								$gan = str_replace(" ", "", str_replace("-", "", $d['giro_account_number']));
								$b = str_replace(",", "", $d['borrower']);
								$b = substr($b, 0, 35);
								$b_uid = $d['dda_number'] ? $d['dda_number'] : $d['borrower_uid'];
								$due_amount_raw = $d['due_amount_raw'];
								$giro_swift_code = $d['giro_swift_code'];
								
								if($d['giro_bank'] == "DBS BANK LTD")
									$d02 = "SCE";
								else
									$d02 = "COL";

								$counter++;
								$total_due += $due_amount_raw;

								$giro .= "PAYMENT,$d02,$giro_ban,SGD,$giro_closing_date,SGD,00024,$giro_closing_date,,,$b,,,,,$gan,,,,,$giro_swift_code,,,,,,,$due_amount_raw,,,,,30,,$b_uid,,,,,,,,OTHR,,,,,,,,,,,,,,,,,,,,,,,,,,\n";
							}
						}
					}
				}
			}
			//footer
			$giro .= "TRAILER,$counter,$total_due";

			$filename = 'giro.txt';

			header("Content-Type: text/plain");
			header('Content-Disposition: attachment; filename="'.$filename.'"');
			header("Content-Length: " . strlen($giro));
			echo $giro;
			exit; 
		}
		else
		{
			$this->load->view("payment_due/payment_due", $data);
		}
	}
	
	function cache_payment_due($opening_date = '', $closing_date = '', $type = 'Due', $mode)
	{
		
		//generate fresh if its a range search sending dates in get params - might trigger in case of failed ajax requests
		if(!$opening_date && !$closing_date && G('opening_date') && G('closing_date'))
		{
			$opening_date = iso_date(G('opening_date') , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date(G('closing_date') , get_option('date_input_format' , '%d-%m-%Y'));
			$this->index($opening_date, $closing_date);
			return;
		}
		
		if(!$opening_date) $opening_date = date("Y-m-d");
		if(!$closing_date) $closing_date = date("Y-m-d");
		
		// Cache only contains rows for "today" - for any other date range use fresh data from index()
		$today = date("Y-m-d");
		if($opening_date != $today || $closing_date != $today)
		{
			$this->index($opening_date, $closing_date, $type, $mode);
			return;
		}
		
		//If cached version is available for CMR.
		if(strtotime(get_option("pdr_generation_date")) == strtotime("today") && $this->db->get_first("SELECT COUNT(*) FROM payment_due_report") > 0)
		{
			$ac = $this->load->controller("application");
			if(session_get('username') != "root" && !is_admin()) $ro_where = "AND vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
			
			// Required for $followup_date_without_due_clause when pdrb_show_followup_without_dues is on
			$followup_clause = "AND followup_date_raw >= '$opening_date'";
			
			if(!get_option("pdr_disable_permit_fee"))
				$ps_other_fee_clause = "OR ps_other_fees > 0";

			if(get_option("pdrb_show_followup_without_dues"))
				$followup_date_without_due_clause = "OR (followup_date_raw <= '$closing_date' $followup_clause) ";

			if(get_option("cmr_ignore_due_if_followup_exists"))
				$extra_clause = "AND (due_date_raw >= followup_date_raw OR followup_date_raw = CURDATE())";
			
			if(get_option("cmr_hide_loans_if_followup_in_future")){
				//print 
			}
			

			$select_pdr = "SELECT pdr.*, d.giro_account_number, d.giro_bank, d.giro_approval_date FROM payment_due_report pdr LEFT JOIN disbursements d ON pdr.disbursement_id = d.id WHERE loan_status != 'Closed' AND";
			if($type == 'Due') $sql = "$select_pdr ((due_date_raw BETWEEN '$opening_date' AND '$closing_date' OR followup_date_raw BETWEEN '$opening_date' AND '$closing_date') AND (due_amount_raw > 0.00 OR due_principal > 0.00 OR due_interest > 0.00 OR due_li > 0.00 $ps_other_fee_clause $followup_date_without_due_clause)) $ro_where $extra_clause ORDER BY blacklisted, due_date_raw DESC, cast(account_number_raw as unsigned) desc, borrower_uid";
			else if($type == 'Overdue') $sql = "$select_pdr due_date_label = 'OverDue' $ro_where ORDER BY due_date_raw DESC, cast(account_number_raw as unsigned) desc";


			//$data['overdues'] = $this->db->get_first("SELECT COUNT(*) FROM payment_due_report pdr LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE due_date_label = 'OverDue' AND blacklisted = '0' and (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where");
			$overdue_sql = "SELECT COUNT(*) FROM payment_due_report pdr LEFT JOIN disbursements d ON pdr.disbursement_id = d.id LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE (due_date_label = 'Search' OR due_date_label = 'Followups' OR due_date_label = 'OverDue' OR (payment_frequency = 'daily' AND DATEDIFF(due_date_raw, IF(STR_TO_DATE(last_paid_date, '%d-%m-%Y') = '0000-00-00', pdr.first_payment_date, STR_TO_DATE(last_paid_date, '%d-%m-%Y'))) > 1)) AND blacklisted = '0' AND d.status = '0' AND (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where"; 
			$data['overdues'] = $this->db->get_first($overdue_sql);
			
			
			$data['overdues14'] = $this->db->get_first("SELECT COUNT(*) FROM payment_due_report pdr LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE due_date_label = 'OverDue' AND due_date_raw < DATE( DATE_SUB( NOW() , INTERVAL 14 DAY ) ) AND blacklisted = '0' and (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where");
			$curdate = date("Y-m-d");
			
			if(get_option("hide_overdue_withoutfollowup_if_due_is_less_than_1")){
			$data['overdues_without_followup'] = $this->db->get_first("SELECT COUNT(*) FROM payment_due_report pdr LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE due_date_label = 'OverDue' AND due_amount_raw >= 1 AND followup_date_raw < '$curdate' AND blacklisted = '0' and (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where");
			}else{
				$data['overdues_without_followup'] = $this->db->get_first("SELECT COUNT(*) FROM payment_due_report pdr LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE due_date_label = 'OverDue' AND followup_date_raw < '$curdate' AND blacklisted = '0' and (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where");
			}
			
			
			/*
				Overdue without followup (including blacklisted loans)
				25-05-2017
			*/
			if(get_option("hide_overdue_withoutfollowup_if_due_is_less_than_1")){
				$data['overdues_without_followup_including_black_listed'] = $this->db->get_first("SELECT COUNT(*) FROM payment_due_report pdr LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE due_date_label = 'OverDue' AND due_amount_raw >= 1 AND followup_date_raw < '$curdate' and (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where");
			}else{
				$data['overdues_without_followup_including_black_listed'] = $this->db->get_first("SELECT COUNT(*) FROM payment_due_report pdr LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE due_date_label = 'OverDue' AND followup_date_raw < '$curdate' and (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where");
			}
			
			
			$data['overdues_without_any_payment'] = $this->db->get_first("SELECT COUNT(*) FROM payment_due_report pdr LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE due_date_label = 'OverDue' AND last_paid_date = '' AND blacklisted = '0' and (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where");

			//die($sql);
			$result = $this->db->query($sql) or die($sql);
			$totals = array();
			while($r = mysqli_fetch_assoc($result))
			{
				if(strtotime($r['due_date']) >= strtotime($opening_date) && strtotime($r['due_date']) <= strtotime($closing_date))
					$r['due_date_label'] = showdate($r['due_date'], get_option('date_display_format' , '%d-%m-%Y'));
						
				else if(strtotime($r['followup_date']) >= strtotime($opening_date) && strtotime($r['followup_date']) <= strtotime($closing_date))
					$r['due_date_label'] = "Followups";
				
				if($mode != "excel")
				{
					$r['past_repayments'] = $this->get_repayment_listing($r['disbursement_id']);
					$r['past_followups'] = $this->get_followup_listing($r['disbursement_id']);
					$r['past_loans'] = $this->get_loan_listing($r['disbursement_id']);
				}

				$ps_cv_sql = "SELECT SUM(contract_variation_fee) FROM payment_schedule WHERE disbursement_id = '{$r['disbursement_id']}' AND skip = '0' AND deleted = 0";
				$ps_cv = $this->db->get_first($ps_cv_sql);
				$re_cv_sql = "SELECT SUM(contract_variation_fee) FROM repayments WHERE disbursement_id = '{$r['disbursement_id']}' AND cheque_dishonour != '1' AND deleted = 0";
				$re_cv = $this->db->get_first($re_cv_sql);
				$r['total_cv_due'] = $ps_cv - $re_cv;

				$dues[$r['due_date_label']][] = $r;
				
				$totals[$r['due_date_label']]['loan_amount'] += $r['loan_amount'];
				$totals[$r['due_date_label']]['paid_principal'] += $r['paid_principal'];
				$totals[$r['due_date_label']]['paid_interest'] += $r['paid_interest'];
				$totals[$r['due_date_label']]['paid_late_fee'] += $r['paid_late_fee'];
				$totals[$r['due_date_label']]['due_amount'] += $r['due_amount_raw'];
			}
			$data['dues'] = $dues;
			$data['totals'] = $totals;
			$data['opening_date'] = $opening_date;
			$data['closing_date'] = $closing_date;

			if($mode == "excel")
			{
				$this->dump_excel($data);
			}
		}
		//If cache version not available or if CMR needs to be regenerated
		else
		{
			$this->db->query("truncate table payment_due_report");
			$show_contact = true;
		
			$date_clause = "";
			//newly added on 11/01/2014
			$followup_clause = "AND followup_date > '0000-00-00'";
		
			if(!get_option("pdr_disable_permit_fee"))
				$ps_other_fee_clause = "OR ps_other_fees > 0";

			if(get_option("pdrb_show_followup_without_dues"))
				$followup_date_without_due_clause = "OR (followup_date <= '$closing_date' $followup_clause) ";
		
			$this->setup_pdr_sql($opening_date, $closing_date);	

			if(get_option('show_bad_debts_in_cmr'))
				$status_clause = "d.status != '1'";
			else
				$status_clause = "d.status = '0'";

			$agent_id = G('agent_id');
			if($agent_id) $agent_clause = "AND ag.id = '$agent_id'";
			else $agent_clause = "";
			if(!isset($blacklisted_clause)) $blacklisted_clause = "";
			if(!isset($loss_clause)) $loss_clause = "";
			if(!isset($having_clause)) $having_clause = "";
			$ac = $this->load->controller("application");
			if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
			else $ro_where = "";
			if(!isset($ps_other_fee_clause)) $ps_other_fee_clause = "";
			if(!isset($followup_date_without_due_clause)) $followup_date_without_due_clause = "";

			#PAYMENT DUES 
			$sql = "
		
			{$this->select_fields} $loss_clause {$this->select_clause} {$this->from_clause}
		
			WHERE $status_clause $blacklisted_clause $ro_where $agent_clause AND ap.deleted = 0 

			GROUP BY d.id
			HAVING (
				(due_date <= '$closing_date' ". /*AND due_date >= d.first_payment_date*/ " $date_clause) 
				OR (followup_date <= '$closing_date' $followup_clause) 
			) AND 
			psamount >= paid_amount - overpaid_interest AND 
			(due_principal > 0 OR due_interest > 0 OR due_li > 0 $followup_date_without_due_clause $ps_other_fee_clause) 
			$having_clause
		
			{$this->order_clause}
			";
			//die($sql);
			$result = $this->db->query($sql) or die($sql);

			set_option('pdr_generation_date', date('Y-m-d'));

			if(mysqli_num_rows($result) > 0)
			{
				$totals = array();
				$dues_count = mysqli_num_rows($result);
				$o = $this->load->controller("repayment");
				
				/* Temporarily store DB positions for converting position_code to position.name */
				$positions = $this->db->get_hash("SELECT code, name FROM positions");
				/* Default value for position code */
				$default_position_code = $this->db->get_first("Select code FROM positions WHERE `name` = 'Others' LIMIT 1");
				
				while($r = mysqli_fetch_assoc($result))
				{
					$contact_number = get_clubbed_contact_details($r['bid']);
				
					$r['due_amount'] = $r['due_principal'] + $r['due_interest'];
					$r['due_amount'] += $r['due_li']; //for consolidated loans with PS having LIs
					if(floatval($r['overpaid_interest']) > 0.00 && false)
					{
						$r['due_amount'] += $r['overpaid_interest'];
					}
					$r['due_amount'] = round($r['due_amount'], 2);
					$repayment_calculation = $o->calculate_repayment($r['application_id'], date('Y-m-d'));
					$repayment_calculation = json_decode($repayment_calculation);
					$r['due_late_fee'] = $repayment_calculation->late_fee;
					$r['due_late_interest'] = $repayment_calculation->late_interest;
					$r['due_principal'] = $repayment_calculation->principal;
					$r['due_interest'] = $repayment_calculation->interest;
				
					if($r['loss'])
					{
						if($r['loss'] > 0) $r['loss_text'] = "<br />Loss: {$r['loss']}";
						else $r['loss_text'] = "<br />Profit: {$r['loss']}";
					}
					if($r['blacklisted'] == "1")
					{
						$r['blacklisted_text'] = "<span class=\"blacklist_alert\"> [BLACKLISTED]</span>";
					}
					if($r['vip'] == "Yes")
					{
						$r['vip_text'] = "";
					}
					if($r['Remarks']) $asterix = "*";
					else $asterix = "";
					
					$disbursement_url = site_url("disbursement/detailed_view/".$r['disbursement_id']);
					$repayment_url = site_url("repayment/add?application_id=".$r['application_id']);
					$call_url = site_url("follow_up/add?application_id=".$r['application_id']);

					if(strtotime($r['due_date']) >= strtotime($opening_date) && strtotime($r['due_date']) <= strtotime($closing_date))
						$r['due_date_label'] = showdate($r['due_date'], get_option('date_display_format' , '%d-%m-%Y'));
				
					else if(strtotime($r['followup_date']) >= strtotime($opening_date) && strtotime($r['followup_date']) <= strtotime($closing_date))
						$r['due_date_label'] = "Followups";
				
					else if(strtotime($r['due_date']) < strtotime($opening_date))
						$r['due_date_label'] = "OverDue";
				
					$r['due_date_raw'] = $r['due_date'];
					$r['due_date'] = showdate($r['due_date'], get_option('date_display_format' , '%d-%m-%Y'));
				
					$total_ps_interest = $this->db->get_first("(SELECT SUM(interest) FROM payment_schedule WHERE application_id = '{$r['application_id']}' AND skip = '0' AND deleted = 0)");
					$total_due_message = ($r['loan_amount'] - $r['paid_principal'])."[P] + ".($total_ps_interest - $r['paid_interest'])."[I without CI] + {$repayment_calculation->late_fee}[LF] + {$repayment_calculation->late_interest}[LI] = ".round(($r['loan_amount'] - $r['paid_principal']) + ($total_ps_interest - $r['paid_interest']) + $repayment_calculation->late_fee+$repayment_calculation->late_interest, 2);
				
					if($r['ps_other_fees'] > 0 && !get_option("pdr_disable_permit_fee")) $ps_other_fees = $r['ps_other_fees'];
					else $ps_other_fees = "";
				
					if($r['dl_count'] > 0) $condemn = "<br />[condemn - {$r['dl_count']} times]";
					else $condemn = "";
					
					//get historical address
					$dcd = get_disbursement_contact_details($r['disbursement_id']);

					$r['hand_phone'] = $dcd['b1']['hand_phone'] ? $dcd['b1']['hand_phone'] : $r['hand_phone'];
					$r['home_phone'] = $dcd['b1']['home_phone'] ? $dcd['b1']['home_phone'] : $r['home_phone'];
					$r['work_phone'] = $dcd['b1']['work_phone'] ? $dcd['b1']['work_phone'] : $r['work_phone'];
					$r['sms_phone'] = $dcd['b1']['sms_phone'] ? $dcd['b1']['sms_phone'] : $r['sms_phone'];
					
					/* (2017-01-04)Ryan: overwrite $contact_number */
					$contact_number = array();
					if( $r['hand_phone'] ) $contact_number[] = "HP: ".$r['hand_phone'];
					if( $r['home_phone'] ) $contact_number[] = "Home: ".$r['home_phone'];
					if( $r['work_phone'] ) $contact_number[] = "O: ".$r['work_phone'];
					$contact_number = implode(" ", $contact_number);
					
					$linkStyle='';	
					if(get_option("show_branch_selection")){
						$branch_id = $this->db->get_first("Select branch_id FROM disbursements WHERE `id` = ".$r['disbursement_id']);
						if($branch_id)
						{
							$branch_color = $this->db->get_first("Select color FROM branch WHERE `id` = ".$branch_id);
							$linkStyle = " style='color:$branch_color' ";
						}
					}
					
					$due = array(
						'agent' => $r['agent'], 
						'agent_id' => $r['agent_id'], 
						'due_date' => $r['due_date'], 
						'due_date_raw' => $r['due_date_raw'], 
						'due_date_label' => $r['due_date_label'], 
						'loan_date' => showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y')), 
						'followup_date_raw' => $r['followup_date'], 
						'followup_date' => showdate($r['followup_date'], get_option('date_display_format' , '%d-%m-%Y')), 
						'followup_remarks' => $r['followup_remarks'],
						'followup_remarks_creator' => $r['followup_remarks_creator'],
						'account_number' => "<a href='$disbursement_url' $linkStyle>".$r['account_number']."</a>$condemn", 
						'account_number_raw' => $r['account_number'],
						'borrower' => $r['borrower'], 
						'loss_text' => $r['loss_text'], 
						'blacklisted_text' => $r['blacklisted_text'], 
						'blacklist_reason' => $r['blacklist_reason'], 
						'blacklist_date' => $r['blacklist_date'], 
						'borrower_rating' => $r['borrower_rating'], 
						'borrower_id' => $r['bid'], 
						'annual_income' => $r['annual_income'], 
						'address1' => $dcd['b1']['address1'] ? $dcd['b1']['address1'] : $r['address1'], 
						'address2' => $dcd['b1']['address2'] ? $dcd['b1']['address2'] : $r['address2'], 
						'image' => $r['image'], 
						'loan_status' => $r['loan_status'], 
						'vt_user_id' => $r['vt_user_id'], 
						
						'blacklisted' => $r['blacklisted'],
						'dl_count' => $r['dl_count'], 
						'due_principal' => $r['due_principal'], 
						'due_interest' => $r['due_interest'], 
						'due_li' => $r['due_li'], 

						'contact_number' => "<a href='$call_url'>".$contact_number."</a>", 
						'hand_phone' => $r['hand_phone'], 
						'home_phone' => $r['home_phone'], 
						'work_phone' => $r['work_phone'], 
						'sms_phone' => $r['sms_phone'], 
						'borrower_email' => $dcd['b1']['email'] ? $dcd['b1']['email'] : $r['email'],
						'borrower_uid' => $r['incorporation_number'] ? $r['incorporation_number'] : $r['borrower_uid'], 
						'borrower_remarks' => $r['borrower_remarks'], 

						'surety_id' => $r['sid'], 
						'surety_uid' => $r['surety_uid'], 
						'surety' => $r['surety'], 
					
						'call_action' => "<a href='$call_url' style='font-size: 12px; text-decoration: none;'>(+)</a>", 
						'loan_amount' => $r['loan_amount'], 
						'payment_frequency' => $r['payment_frequency'], 
						'interest_frequency' => $r['interest_frequency'], 
						'interest_calculation_method' => $r['interest_calculation_method'], 
						'interest_rate' => $r['interest_rate'], 
						'paid_principal' => $r['paid_principal'], 
						'os_principal' => $r['loan_amount'] - $r['paid_principal'], 
						'paid_interest' => $r['paid_interest'], 
						'paid_ici' => $r['paid_ici'], 
						'paid_late_fee' => $r['paid_late_fee'], 
						'due_amount' => "<a href='$repayment_url'>$".number_format($r['due_amount'], 2, '.', '')."$asterix</a>", 
						'ps_other_fees' => $ps_other_fees, 
						'due_amount_raw' => $r['due_amount'], 
						'due_late_fee' => $r['due_late_fee'], 
						'due_late_interest' => $r['due_late_interest'], 
						'last_paid_amount' => $r['last_paid_amount'], 
						'last_paid_date' => showdate($r['last_paid_date'], get_option('date_display_format' , '%d-%m-%Y')), 
					
						'remarks' => $r['Remarks'], 
						'total_due_message' => $total_due_message, 
					
						'disbursement_id' => $r['disbursement_id'],
						'application_id' => $r['application_id'],  

						'first_payment_date' => $r['first_payment_date'], 

						'giro_bank' => $r['giro_bank'], 
						'giro_batch_number' => $r['giro_batch_number'], 
						'giro_remarks' => $r['giro_remarks'], 
						'giro_account_number' => $r['giro_account_number'], 
						'giro_approval_date' => $r['giro_approval_date'], 
						'borrower_bank_account_number' => $r['borrower_bank_account_number'], 
						'dda_number' => $r['dda_number'], 
						'position' => $dcd['b1']['position_code'] ? $positions[ $dcd['b1']['position_code'] ] : ((!$r['position'])? $default_position_code: $r['position']), 
						'borrower_company' => $dcd['b1']['company'] ? $dcd['b1']['company'] : $r['borrower_company'], 
						'designation' => $dcd['b1']['designation'] ? $dcd['b1']['designation'] : $r['designation'], 
						'mlcb_last_os_principal' => $r['mlcb_last_os_principal'], 
						'mlcb_last_datetime_request' => $r['mlcb_last_datetime_request'], 
						'mlcb_last_no_of_loans' => $r['mlcb_last_no_of_loans'], 
						'call_date' => $r['call_date'],
						'vip' => $r['vip'],
						'vip_text' => $r['vip_text']
					); 
					#Not sending overdues to the view
					if($r['due_date_label'] != "OverDue") $dues[$r['due_date_label']][] = $due;
					if(!$this->db->insert("payment_due_report", $due))
					{
						die($this->db->error_message());
					}
				}
				redirect("index.php/payment_due/cache_payment_due");
				exit;
			}
		}
		
		$this->load->view("payment_due/payment_due", $data);
	}

	function get_result_more_details($disbursement_id)
	{
		$o = $this->load->controller("repayment");

		$loan_data = everything_about_loan($disbursement_id);
		
		$r = $this->db->get_rows("SELECT * FROM payment_due_report WHERE disbursement_id = '$disbursement_id'");
		// echo '<pre>', print_r($r, true), '</pre>';

		$data['r']['loan_status']=$loan_data['loan_status'];
		if($r)
		{
			$data['r'] = $r[0];
			//profit details
			$data['r']['profit'] = $loan_data['profit'];
			$data['r']['total_borrower_profit'] = $loan_data['total_borrower_profit'];
		}
		else
		{
			$data['r'] = $loan_data;

			$repayment_calculation = $o->calculate_repayment($data['r']['application_id'], date('Y-m-d'));
			$repayment_calculation = json_decode($repayment_calculation);
			
			$data['r']['due_late_fee'] = $repayment_calculation->late_fee;
			$data['r']['due_late_interest'] = $repayment_calculation->late_interest;

			$data['r']['total_due_message'] = ($data['r']['loan_amount'] - $data['r']['paid_principal'])."[P] + ".($data['r']['total_ps_interest'] - $data['r']['paid_interest'])."[I without CI] + {$repayment_calculation->late_fee}[LF] + {$repayment_calculation->late_interest}[LI] = ".round(($data['r']['loan_amount'] - $data['r']['paid_principal']) + ($data['r']['total_ps_interest'] - $data['r']['paid_interest']) + $repayment_calculation->late_fee+$repayment_calculation->late_interest, 2);
		}

		//Past repayments and followups
		$data['r']['past_repayments'] = $this->get_repayment_listing($disbursement_id);
		
		if(get_option("show_dbr_in_cmr") && $data['r']['loan_status']=='Bad Debt' ){
			$data['r']['past_bdr'] = $this->get_bdr_listing($disbursement_id);
		}
		$data['r']['past_payment_schedule'] = $this->get_payment_schedule_listing($disbursement_id);
		$data['r']['past_followups'] = $this->get_followup_listing($disbursement_id);
		$data['r']['past_loans'] = $this->get_loan_listing($disbursement_id);
		$data['r']['everything_about_loan']=$loan_data;
		$specialisation_hash = $this->db->get_hash("SELECT code, name FROM specialisations");
		
		$data['r']['specialisation_hash']=$specialisation_hash;

		$id = $this->db->mres($data['r']['borrower_id']);
		
		$sql = "SELECT borrower_remarks FROM borrowers WHERE id = '$id'";
		$remarks = $this->db->get_first($sql);

		$sql = "SELECT company FROM borrowers WHERE id = '$id'";
		$company = $this->db->get_first($sql);

		$data['r']['borrower_remarks'] = $remarks;
		//$data['r']['borrower_company'] = $company;
		
		$did_pk=$data['r']['disbursement_id'];
		$date_pk = $this->db->get_first("select date from disbursements where id='$did_pk'");
		if(get_option("enable_mlcb_integration") && strtotime($date_pk) >= strtotime('2018-11-30')){	
		
		$mlcb_application_id = $this->db->get_first("select mlcb_application_id from disbursements where id='$did_pk'");		
		$mlcb_application_id = $this->db->get_first("select mlcb_application_id from disbursements where id='$did_pk'");		
		$data['r']['mlcb_last_os_principal']=$this->db->get_first("select last_os_principal from mlcb_applications where id='$mlcb_application_id'");
		$data['r']['mlcb_last_datetime_request']=$this->db->get_first("select last_datetime_request from mlcb_applications where id='$mlcb_application_id'");
		$data['r']['mlcb_last_no_of_loans']=$this->db->get_first("select last_no_of_loans from mlcb_applications where id='$mlcb_application_id'");
		}
		die($this->load->view("payment_due/payment_due_results_more", $data, true));
	}

	function excel($opening_date, $closing_date, $overdue_clicked)
	{
		$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
		$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
		$overdue_clicked;

		if($overdue_clicked == 0)
		{
			$this->index($opening_date, $closing_date, "Due", "excel");
		}
		elseif($overdue_clicked == 1)
		{
			$this->index($opening_date, $closing_date, "Due and OverDue", "excel");
		}
	}

	function dump_excel($data)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		
		$excel = new PHPExcel();
		$sheet = $excel->getActiveSheet();
		
		
		$sheet->setCellValue("B2", "Due Date");
		$sheet->setCellValue("C2", "Owner");
		$sheet->setCellValue("D2", "Account Number");
		$sheet->setCellValue("E2", "Customer");
		$sheet->setCellValue("F2", "NRIC No.");
		$sheet->setCellValue("G2", "Phone Number");
		$sheet->setCellValue("H2", "Due Amount");
		$sheet->setCellValue("I2", "Due Costs");
		$sheet->setCellValue("J2", "Due Rates");
		$sheet->setCellValue("K2", "Loan Amount");
		$sheet->setCellValue("L2", "Due Late Fee");
		$sheet->setCellValue("M2", "Due Late Rates");
		$sheet->setCellValue("N2", "Total OS Costs");
		$sheet->setCellValue("O2", "Condemned");
		$sheet->setCellValue("P2", "Total CV Due");
		$sheet->setCellValue("Q2", "CV Due");
		$sheet->setCellValue("R2", "Customer Remarks");
		
		$counter = 3;
		//print_r($data['dues']);
		//die();
		foreach($data['dues'] as $date_label=>$entries)
		{
			//echo $date_label."<br />";
			$sheet->setCellValue("A$counter", $date_label);
			$sheet->getStyle("A$counter")->getFont()->setBold(true);
			foreach($entries as $r)
			{
				if($r['blacklisted'] == "1")
					$r['borrower'] .= "[Blacklisted]";

				
				$sheet->setCellValue("B$counter", $r['due_date']);
				$sheet->setCellValue("C$counter", $r['agent']);
				$sheet->setCellValue("D$counter", $r['account_number_raw']);
				$sheet->setCellValue("E$counter", $r['borrower']);
				$sheet->setCellValue("F$counter", $r['borrower_uid']);
				$sheet->setCellValue("G$counter", $r['hand_phone']);
				$sheet->setCellValue("H$counter", $r['due_amount_raw']);
				$sheet->setCellValue("I$counter", $r['due_principal']);
				$sheet->setCellValue("J$counter", $r['due_interest']);
				$sheet->setCellValue("K$counter", $r['loan_amount']);
				$sheet->setCellValue("L$counter", $r['due_late_fee']);
				$sheet->setCellValue("M$counter", $r['due_late_interest']);
				$sheet->setCellValue("N$counter", $r['os_principal']);
				
				if($r['dl_count'] > 0)
					$sheet->setCellValue("O$counter", $r['dl_count']." times");

				$sheet->setCellValue("P$counter", $r['total_cv_due']);
				$sheet->setCellValue("Q$counter", $r['ps_other_fees']);
				$sheet->setCellValue("R$counter", $r['borrower_remarks']);

				if($r['annual_income'] < 30000.00)
				{
					$sheet->getStyle("E$counter")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
					$sheet->getStyle("E$counter")->getFill()->getStartColor()->setARGB('FFDDA0DD');
				}
				
				$counter++;
			}
			$sheet->setCellValue("F$counter", "Total");
			$sheet->setCellValue("H$counter", $data['totals'][$date_label]['due_amount']);
			$sheet->getStyle("F$counter:N$counter")->getFont()->setBold(true);
			$last_counter = $counter;
			$counter++;$counter++;
		}
		//die();
		
		$sheet->setCellValue("A1", "Payment Dues/Collect Money");
		$sheet->mergeCells("A1:E1");
		
		$sheet->getStyle("A1:AZ$counter")->getFont()->setSize(10);
		$sheet->getStyle("A1:AZ1")->getFont()->getColor()->setARGB('FF466B9E');
		$sheet->getStyle("A1:AZ2")->getFont()->setBold(true);
		$sheet->getStyle("A$counter:AZ$counter")->getFont()->setBold(true);

		// $sheet->getStyle("E3:E$counter")->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);
		$sheet->getStyle("H3:N$last_counter")->getNumberFormat()->setFormatCode('#,##0.00');
		$sheet->getStyle("P3:Q$last_counter")->getNumberFormat()->setFormatCode('#,##0.00');

		//focus to this cell
		$sheet->setSelectedCell("A2");
			
		//auto resize all cols
		foreach(array('A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R') as $col) {
			$sheet->getColumnDimension($col)->setAutoSize(true);
		}
		
		$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$write_path = "files/cmr.xls";
		$writer->save($write_path);
		
		$file = $write_path;
		
		if (file_exists($file)) {
			header('Content-Description: File Transfer');
			header('Content-Type: application/octet-stream');
			header('Content-Disposition: attachment; filename='.basename($file));
			header('Content-Transfer-Encoding: binary');
			header('Expires: 0');
			header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
			header('Pragma: public');
			header('Content-Length: ' . filesize($file));
			ob_clean();
			flush();
			readfile($file);
			exit;
		}
		else
		{
			die("CMR: $file doesn't exist");
		}
	}
	
	function calendarize($dues, $opening_date, $closing_date)
	{
		$day = date('w', strtotime($opening_date));
	}
	function send_sms_payment_reciept( $contact_number, $message, $borrower_name,$borrower_id )
	{
		$number = $contact_number;
		$sc = $this->load->controller('smschat');
		$sc->source = 'code';
		$sc->data_set = array(
			'contact_number' => $contact_number,
			'message'        => $message,
			'borrower_name'  => $borrower_name,
			'borrower_id'    => $borrower_id
		);
		// echo '<pre>'; print_r($sc->data_set); echo '</pre>';
		$sc->send_sms();
		
		$return = '';
		if( $sc->sent && $sc->saved ) //for hoiio or frontline or burstsms
			$return = "<p class='green'>Message sent to borrower successfully. (". $borrower_name .")</p>";
		elseif( $sc->sent && !$sc->saved ) //for hoiio or frontline or burstsms
			$return = "<p class='red'>SMS sent but failed to log it. - " . $sc->db->error_message() . " (". $borrower_name .")</p>";
		elseif( !$sc->sent && !$sc->saved && $sc->used_api != 'smssync') //for hoiio or frontline or burstsms or no_api
			$return = "<p class='red'>Message sending to borrower failed. (". $borrower_name .")</p>";
		elseif( $sc->saved ) //for smssync only
			$return = "<p class='green'>Message for $number is successfully added to queue.</p>";
		elseif( !$this->saved ) //for smssync only
			$return = "<p class='red'>Message is not added to queue. - " . $sc->db->error_message() . " (". $borrower_name .")</p>";
		
		if($sc->error_message) $return .= "<p class='red'>{$sc->error_message}</p>";
		
		if($sc->used_api) $return = "<p class='green'>". $sc->used_api ."</p>" . $return;
		
		return $return;
		
		die( $return );
	}

	function send_sms( $to_return = false )
	{
		$message = $_POST['sms_message'];
		$disbursement_id = (!empty($_POST['disbursement_id'])) ? $_POST['disbursement_id'] : $_POST['sms_disbursement_id'];

		#Do the tag replacement - $account_number, $amount, and $date are declares at the beginning of this function
		$company = get_option("lender_name");
		$company_address = get_option("address1");
		$sms_date = date('d-m-Y');

		$application_id = $this->db->get_first("SELECT application_id FROM disbursements where id = '$disbursement_id'");

		$sql = "SELECT * FROM repayments WHERE disbursement_id = '$disbursement_id' AND deleted=0 order by id desc limit 1";
		$result = $this->db->query($sql) or die($sql);
		$r = mysqli_fetch_assoc($result);
		$receipt_number=$r['receipt_number'];
		$r_date= $r["date"];
		$o = $this->load->controller("repayment");
		$os_total=$o->calculate_outstanding($application_id, $r_date);
		$os_total=number_format($os_total,2);

		$closing_date = date("Y-m-d", strtotime($sms_date));
		$due_date = $this->db->get_first("SELECT date FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0 AND date <= '$closing_date' ORDER by date DESC LIMIT 1");

		$pf=$r['legal_fee']+ $r['acceptance_fee'] + $r['contract_variation_fee'] + $r['cheque_dishonoured_fee']
		+$r['termination_fee']+ $r['renewal_fee']+ $r['late_fee'];

		$account_number= $r["account_number"];
		$amount= $r["amount"];
		$principal= $r["principal"];
		$interest= $r["interest"];
		$late_interest= $r["late_interest"];
		$late_fee=$r["late_fee"];
		$legal_fee=$r["legal_fee"];
		$contract_variation_fee = $r["contract_variation_fee"];
		$cheque_dishonoured_fee = $r["cheque_dishonoured_fee"];
		$termination_fee = $r["termination_fee"];

		$repayment_calculation = $o->calculate_repayment($application_id, date('Y-m-d'));
		$repayment_calculation = json_decode($repayment_calculation);
		//print '<pre>'; print_r($repayment_calculation); exit;
		$due_principal = $repayment_calculation->principal;
		$due_interest = $repayment_calculation->interest;
		$due_ci = $repayment_calculation->compound_interest;
		$due_amount = $due_principal + $due_interest - $due_ci;

		$due_date = showdate($due_date, get_option('date_display_format' , '%d-%m-%Y'));
		$r_date = showdate($r_date, get_option('date_display_format' , '%d-%m-%Y'));

		$search = array("{installment_amount}", "{due_date}", "{amount}", "{date}", "{company}", "{company_address}", "{account_number}", "{borrower}",
		"{P}",
		"{I}",
		"{LF}",
		"{CVF}",
		"{GF}",
		"{TF}",
		"{late_fee}",
		"{LI}",
		"{AF}",
		"{os_total}",
		"{PF}",
		"{receipt_number}",
		);

		$replace = array($due_amount, $due_date, $amount, $r_date, $company, $company_address, $account_number, $borrower_name,
		$principal,
		$interest,
		$legal_fee,
		$contract_variation_fee,
		$cheque_dishonoured_fee,
		$termination_fee,
		$late_fee,
		$late_interest,
		$acceptance_fee,
		$os_total,
		$pf,
		$receipt_number,
		);

		//echo 'due amount : '.$due_amount.' , due date : '.$due_date.' amount : '.$amount.' , date : '.$r_date.' , account_number : '.$account_number.' , borrower_name : '.$borrower_name.' , principal : '.$principal.' , interest : '.$interest.' , lf : '.$late_fee.' , li : '.$late_interest.' , os_total : '.$os_total.' , pf : '.$pf; echo '<br>'."===".'<br>'; 

		if(!empty($_POST['disbursement_id'])) {
			$number = P('sms_number');
			$borrower_name = P('sms_borrower_name');
			$borrower_id = P('sms_borrower_id');
		}
		else {
			$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications where id = '$application_id'");
			$number = $this->db->get_first("SELECT hand_phone FROM borrowers where id = '$borrower_id'");
			if(empty($number))
				$number = $this->db->get_first("SELECT hand_phone FROM disbursement_contact_details where disbursement_id = '$disbursement_id'");
			$borrower_name = $this->db->get_first("SELECT name FROM borrowers where id = '$borrower_id'");
		}

		$message = str_replace($search, $replace, $message);

		$sc = $this->load->controller('smschat');
		$sc->source = 'code';
		$sc->data_set = array(
			'contact_number' => $number,
			'message'        =>  $message,
			'borrower_name'  => $borrower_name,
			'borrower_id'    => $borrower_id
		);
		// echo '<pre>'; print_r($sc->data_set); echo '</pre>';
		$sc->send_sms();
		
		$return = '';
		if( $sc->sent && $sc->saved ) //for hoiio or frontline or burstsms
			$return = "<p class='green'>Message sent to borrower successfully. (". $borrower_name .")</p>";
		elseif( $sc->sent && !$sc->saved ) //for hoiio or frontline or burstsms
			$return = "<p class='red'>SMS sent but failed to log it. - " . $sc->db->error_message() . " (". $borrower_name .")</p>";
		elseif( !$sc->sent && !$sc->saved && $sc->used_api != 'smssync') //for hoiio or frontline or burstsms or no_api
			$return = "<p class='red'>Message sending to borrower failed. (". $borrower_name .")</p>";
		elseif( $sc->saved ) //for smssync only
			$return = "<p class='green'>Message for $number is successfully added to queue.</p>";
		elseif( !$this->saved ) //for smssync only
			$return = "<p class='red'>Message is not added to queue. - " . $sc->db->error_message() . " (". $borrower_name .")</p>";
		
		if($sc->error_message) $return .= "<p class='red'>{$sc->error_message}</p>";
		
		if($sc->used_api) $return = "<p class='green'>". $sc->used_api ."</p>" . $return;
		
		if($to_return) return $return;
		
		die( $return );
	}

	function send_bulk_sms()
	{
		$return_message = '';
		$borrowers = P( 'borrowers' );
		$borrower_ids = P( 'borrower_ids' );
		// $filter = P( 'filter' );

		foreach($borrower_ids as $borrower_id)
		{
			$_POST['sms_number'] = $borrowers[ $borrower_id ]['sms_number'];
			$_POST['sms_borrower_name'] = $borrowers[ $borrower_id ]['sms_borrower_name'];
			//$_POST['sms_borrower_id'] = $borrower_id;

			$str = explode(', ', $borrower_id);
			$_POST['sms_borrower_id'] = $str[0];
			$_POST['sms_disbursement_id'] = $str[1];
			
			$return_message .= $this->send_sms( true ) . PHP_EOL;
		}
		
		die( $return_message );
	}
	
	function send_bulk_email()
	{
		load_helper("email2");
		// load_helper("voucher");
		
		$email_subject = "PAYMENT REMINDER EMAIL";
		$email_message = nl2br(get_option('cmr_remind_all'));
		$email_to = P('bulk_email_address');
		// $lender_name = get_option('lender_name');
		// $lender_email = get_option('email');
		
		if(!$email_message) die('Empty email message.<br> Please create a message in Admin > Settings > CMS Templates > CMR - Remind All');

		$_emails = explode(",", $email_to);

		$email_array = array();
		foreach($_emails as $email)
		{
			$trimmed_email = trim($email);
			if($trimmed_email != "") 
			{
				$email_array[] = $trimmed_email;
			}
		}
		
		$email_profile_id = get_option('default_email_profile', "1");
		$result = $this->db->query("SELECT ep.* , ss.host , ss.port , ss.encryption , ss.require_auth , ss.name as smtp_name FROM vt_email_profiles ep LEFT JOIN vt_smtp_servers ss ON ep.smtp_server_id = ss.id WHERE ep.id = '$email_profile_id'");
		if( !$result )
		{
			flash_message('error', 'Database query error: ' . $this->db->error_message());
			flash_message('info', 'Query was: ' . $this->db->error_query());
		}
		$r = mysqli_fetch_assoc($result);
			
		foreach($email_array as $ea)
		{
			$params = array(
				'subject' => $email_subject ,
				'message' => $email_message ,
				'recipient' => $ea ,
				'smtp_name' => $r['smtp_name'] ,
				// 'from_name' => $lender_name ,
				// 'email_from' => $lender_email ,
				'from_name' => $r['replyto_name'] , 
				'email_from' => $r['replyto_address'] ,
				
				/* optional. if not initialized, 
				   from_name and email_from will be used as replyto_name and replyto_address */
				// 'replyto_name' => $r['replyto_name'] , 
				// 'replyto_address' => $r['replyto_address'] ,
				
				'smtp_details' => array(
					'require_auth' => $r['require_auth'] , 
					'encryption' => $r['encryption'] ,
					'host' => $r['host'] ,
					'port' => $r['port'] ,
					'username' => $r['username'] ,
					'password' => $r['password'] ,
				) ,
			);
			// die( implode("==", $params) );
			//send the emails now
			ob_start();
			$return = Email2::send($params);
			$error = ob_get_clean();
			
			if(is_array($return) && count($return))
				$return123 .= "Mail sent to ".implode($return)." successfully.<br />";
			else
			{
				if($error) $return123 .= "$error<br />";
				$return123 .= "Mail to $ea failed.<br />";
			}
		}
		
		$return123 .= "<br />";
		die($return123);
	}
	
	function create_repayment()
	{
		if(P('submit') == "Submit")
		{
			$creator=session_get('uid');
			/*
			if(!empty(session_get('uid'))){
				$creator=session_get('uid');
			}else{
				if(!empty($_SESSION['Chef_uid'])){
					$creator=$_SESSION['Chef_uid'];
				}
			}
			*/
			$default_payment_type_id = get_option('default_repayment_payment_type_id') ? get_option('default_repayment_payment_type_id') : '1';
			$repayment_data = array(
				'disbursement_id' => P("disbursement_id"), 
				
				'receipt_number' => P("receipt_number"), 
				'date' => P("date"), 
				'book_id' => P("book_id"), 
				'payment_type_id' => P("payment_type_id") ? P("payment_type_id") : $default_payment_type_id, 
				'transaction_number' => P("transaction_number"), 
				'payer_type_id' => P("payer_type_id"), 
				'remarks' => P("remarks"), 

				'principal' => P("principal"), 
				'interest' => P("interest"), 
				'compound_interest' => P("compound_interest"), 
				'late_fee' => P("late_fee"), 
				'late_interest' => P("late_interest"), 
				'legal_fee' => P("legal_fee"), 
				'acceptance_fee' => P("acceptance_fee"), 
				'contract_variation_fee' => P("contract_variation_fee"), 
				'cheque_dishonoured_fee' => P("cheque_dishonoured_fee"), 
				'termination_fee' => P("termination_fee"), 
				'renewal_fee' => P("renewal_fee"), 
				'permit_fee' => P('legal_fee')+P('acceptance_fee')+P('contract_variation_fee')+P('cheque_dishonoured_fee')+P('termination_fee')+P('renewal_fee')+P('late_fee'), 
				'amount' => P("amount"), 
				'vt_user_id' => $creator, 
				'other_full_name' => P("other_full_name"),
				'other_id_no' => P("other_id_no"),
				'other_address' => P("other_address"),
				'other_contact_no' => P("other_contact_no"),
				'created_on' => date('Y-m-d h:i:s'),
			);
			$other_full_name = P("other_full_name");
			$other_id_no = P("other_id_no");
			$other_address = P("other_address");
			$other_contact_no = P("other_contact_no");


			$disbursement_id = $this->db->mres($repayment_data['disbursement_id']);
			$borrower_id = $this->db->get_first("SELECT b.id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id' ");

			$application_id = $this->db->get_first("SELECT ap.id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id' ");
			
			$surety_name = $this->db->get_first("select name from borrowers where id=(select new_surety_id from applications where id='$application_id')");		


			if((P('close_loan')) && $repayment_data['amount'] == 0 )
			{
				$due_principal = $this->db->get_first("SELECT d.amount - SUM(principal) FROM disbursements d LEFT JOIN repayments r ON d.id = r.disbursement_id WHERE d.id = '$disbursement_id' AND r.deleted = 0");
				$total_ps_principal = $this->db->get_first("(SELECT SUM(principal) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '0' AND deleted = 0)");
				$total_paid_principal = $this->db->get_first("(SELECT SUM(principal) FROM repayments WHERE disbursement_id = '$disbursement_id' AND deleted = 0)");
				$due_rental = $total_ps_principal - $total_paid_principal;

				if(P('principal') < $due_principal)
					$errors[] = "Cannot complete Lease. Rental not fully paid.";

				if(!count($errors)) {
					if($this->db->query("UPDATE disbursements SET status = '1' WHERE id = '$disbursement_id'"))
					{
						$return .= "<p class=\"green\">Lease completed successfully</p>";
						die($return);
					}
					else
					{
						$return .= "<p class=\"red\">Failed to close the lease</p>";
					}
				}
			}

			if (P("payer_type_id") == 2) {
				if (empty($surety_name)) {
					$errors[] = "Surety does not exist.";
					//die();
				}
			}
			
			/*
			date: 2015-12-10
			author: Ryan
			note: check for negative values of the following fields in $fees
			--- start of code
			*/
			if(!get_option('enable_negative_values_for_repayments'))
			{
				$fees = array(
					'principal' => 'Costs', 'interest' => 'Rates', 'legal_fee' => 'Legal Fee', 'acceptance_fee' => 'Acceptance Fee', 
					'contract_variation_fee' => 'Contract Var', 'cheque_dishonoured_fee' => 'Cheque/GIRO', 'termination_fee' => 'Termination Fee',
					'late_fee' => 'Late Fee', 'late_interest' => 'Late Interest'
				);
				$neg_fields = '';
				foreach($fees as $k => $v)
				{
					//check if negative value
					if(floatval(P($k)) < 0) $neg_fields .= "$v, ";
				}
				if($neg_fields)
					$errors[] = "No negative values allowed to the ff.: " . rtrim($neg_fields, ', ') . '.';
			}
			/*
			--- end of code
			*/
			
			$disbursement_id = $this->db->mres($repayment_data['disbursement_id']);
			$borrower_type_id = $this->db->get_first("SELECT b.borrower_type_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id' ");
			
			//prevent amount breakdown failure
			if(round($repayment_data['amount'], 2) != round($repayment_data['principal']+$repayment_data['interest']+$repayment_data['legal_fee']+$repayment_data['contract_variation_fee']+$repayment_data['cheque_dishonoured_fee']+$repayment_data['termination_fee']+$repayment_data['late_interest']+$repayment_data['late_fee']+$repayment_data['renewal_fee']+$repayment_data['acceptance_fee'], 2))
				$errors[] = "Total amount is flawed.";

			if(!$repayment_data['amount'])
				$errors[] = "Amount cannot be 0.";
			if(!$repayment_data['date'])
				$errors[] = "Date Required";
			if(!$repayment_data['book_id'])
				$errors[] = "Book Required";
    		// if(!$repayment_data['receipt_number'])
    		// 	$errors[] = "Receipt Number required.";
    		if(!month_check_for_date(iso_date($repayment_data['date'] , get_option('date_input_format' , '%d-%m-%Y'))))
				$errors[] = "Cannot use the date you have specified. The date is locked for any entry.";
			if($this->db->get_first("SELECT COUNT(id) FROM disbursements WHERE id = '".$repayment_data['disbursement_id']."' AND status != '0'")>0)
				$errors[] = "Cannot add repayments for loans which are closed or bad.";

			if($repayment_data['receipt_number'] AND $this->db->get_first("SELECT id FROM repayments WHERE receipt_number = '".$repayment_data['receipt_number']."' AND deleted = 0"))
			{
				$repayment_data['receipt_number'] = $this->get_next_receipt_number(true);
				$return .= "<p class=\"green\">Receipt Number automatically incremented to <strong>{$repayment_data['receipt_number']}</strong> because the one you entered was already taken</p>";
			}

			$payment_type = $this->db->get_first("SELECT name FROM payment_types WHERE id = '".$this->db->mres($repayment_data['payment_type_id'])."'");
			if($payment_type == "Cash" && iso_date($repayment_data['date'] , get_option('date_input_format' , '%d-%m-%Y')) != date('Y-m-d') && !is_admin() && get_option("only_allow_same_day_cash_repayments"))
				$errors[] = "Cash repayments must use current date ".iso_date($repayment_data['date'] , get_option('date_input_format' , '%d-%m-%Y'));
			
			if(P('close_loan'))
			{
				$due_principal = $this->db->get_first("SELECT d.amount - SUM(principal) FROM disbursements d LEFT JOIN repayments r ON d.id = r.disbursement_id WHERE d.id = '$disbursement_id' AND r.deleted = 0");
				if(P('principal') < $due_principal)
					$errors[] = "Cannot close loan. Principal not fully paid.";
			}
			
			#Checking the principal - should not be more than the due principal.
			$principal = round($repayment_data['principal'], 2);
			$paid = round($this->db->get_first("SELECT SUM(principal) FROM repayments WHERE disbursement_id = '$disbursement_id' AND cheque_dishonour != '1' AND deleted = 0"), 2);
			$disbursement_principal = round($this->db->get_first("SELECT amount FROM disbursements WHERE id = '$disbursement_id'"), 2);
			$due_principal = round($disbursement_principal - $paid, 2);
		
			/* if($principal > $due_principal)
			{
				$diff = $due_principal - $principal;
				$errors[] = "Principal Specified is more than the due principal(\$$due_principal).";
			} */
			
			if(strtotime($repayment_data['date']) > strtotime(date("Y-m-d")))
				$errors[] = "You cannot select future dates for repayments.";
			
			$disbursement_date = $this->db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
			$disbursement_date = showdate($disbursement_date, get_option('date_display_format' , '%d-%m-%Y'));
			if(strtotime($repayment_data['date']) < strtotime($disbursement_date))
				$errors[] = "You cannot select dates older than the disbursement date for repayments.";

			

			if(strtotime($disbursement_date) >= strtotime("2015-10-01") && $borrower_type_id != '2' && !get_option("disable_arf_validations"))
			{
				$total_ifee = $repayment_data['interest'] + $repayment_data['late_interest'] + $repayment_data['late_fee'] + $repayment_data['acceptance_fee'];
				$iprofits = $this->db->get_first("SELECT SUM(late_interest+late_fee+interest+acceptance_fee) FROM repayments WHERE disbursement_id = '$disbursement_id' AND deleted = 0");
				if($disbursement_principal < $iprofits + $total_ifee)
				{
					$errors[] = "Late Fee+Late Interest+Interest collections+Administrative Fee combined ($total_ifee specified and $iprofits already paid) cannot exceed loan amount ($disbursement_principal).";
				}
			}


			if(strtotime($disbursement_date) >= strtotime("2015-10-01") && $borrower_type_id != '2' && get_option("12Lend_max_collections"))
			{
				
				$total_ifee = $repayment_data['interest'] + $repayment_data['late_interest'] + $repayment_data['late_fee'] + $repayment_data['acceptance_fee'];
				$iprofits = $this->db->get_first("SELECT SUM(late_interest+late_fee+interest+acceptance_fee) FROM repayments WHERE disbursement_id = '$disbursement_id' AND deleted = 0");

				$max_percentage = get_option('12Lend_max_collections');
				$max_interest = $disbursement_principal * ($max_percentage / 100);

				if($max_interest < $iprofits + $total_ifee)
				{
					$errors[] = "Late Fee+Late Interest+Interest collections+Administrative Fee combined ($total_ifee specified and $iprofits already paid) cannot exceed maximum ($max_interest).[Max Percentage: $max_percentage]";
				}

				
			}
			
			if(!count($errors))
			{
				$book_id = $this->db->mres($repayment_data['book_id']);
				$repayment_data['application_id'] = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '$disbursement_id'");
				$repayment_data['account_number'] = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");
				$repayment_data['date'] = iso_date($repayment_data['date'] , get_option('date_input_format' , '%d-%m-%Y'));
				$repayment_data['voucher_number'] = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1;
				
				// die(print_r($repayment_data));
				if(!$this->db->insert("repayments", $repayment_data))
				{
					$errors[] = "Could not create repayment entry - ".$this->db->last_query()." - ".$this->db->error_message();
				}
				else
				{
					$last_repayment_id = $this->db->get_last_insert_id();
					if(get_option('enable_audit_log') == 1) Audit_info::add('last_insert_id' , $last_repayment_id);
					
					update_payment_due($disbursement_id);
					set_outstanding_principals($disbursement_id);
				
					if(!create_repayment_vouchers($last_repayment_id))
					{
						$errors[] = "Failed to create repayment vouchers for repayment ID $last_repayment_id - ".$this->db->last_query()." - ".$this->db->error_message();
					}
					
					#edit future PS if its a REST SCHEDULE loan
					if($this->db->get_first("SELECT icm.name FROM repayments r LEFT JOIN disbursements d ON r.disbursement_id = d.id LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id WHERE r.id = '$last_repayment_id'") == "Rest Schedule" && $repayment_data['principal'] > 0.00 && !get_option('disable_rs_loan_principal_adjustment_on_repayment'))
					{
						adjust_rs_installments($last_repayment_id);
					}
					
					
					//PRASHANT: STORE REPAYMENT Outstanding
					$o = $this->load->controller("repayment");	
					$application_id = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '".P("disbursement_id")."'");
					
					$r_date = iso_date(P("date"), get_option('date_input_format' , '%d-%m-%Y'));
					//$r=$o->calculate_repayment_from_disbursement(730, '22-11-2018');
					//CHECK AND PROCESS IF REBATE SYSTEM IS ENABLED
					if(get_option('enable_rebate')){
						$rebate_log='';
						//print "<br>r_date=$r_date";
						$rebate_log.="<br>r_date=$r_date";
						$next_ps_date=$this->db->get_first("Select date FROM payment_schedule WHERE date > '$r_date' and disbursement_id = $disbursement_id AND skip = '0' AND deleted = 0  order by date asc  LIMIT 1");
						$rebate_log.="<br>next_ps_date=$next_ps_date";
						
						
						if($next_ps_date){
							$next_ps_date_raw=date('d-m-Y',strtotime($next_ps_date));
							$due_on_next_ps=$o->calculate_repayment($application_id, $next_ps_date);
							$due_on_next_ps=json_decode($due_on_next_ps);
							//print "<pre>";print_r($due_on_next_ps);
							//print "<br>".$due_on_next_ps->closing_total;
							$rebate_log.="<br>closing_total=".$due_on_next_ps->closing_total;
							
							$apply_rebate=P("apply_rebate");
							if($apply_rebate){
								$due_on_next_ps->closing_total=0;
							}
							
							if($due_on_next_ps->closing_total <=0){
								$next_ps_interest=$this->db->get_first("Select interest FROM payment_schedule WHERE date > '$r_date' and disbursement_id = $disbursement_id AND skip = '0' AND deleted = 0 order by date asc LIMIT 1");
								$rebate_log.="<br>next_ps_interest=$next_ps_interest";
								//find the gap between ps date and repayment date
								
								$datediff = strtotime($next_ps_date) - strtotime($r_date);
								$days_before=round($datediff / (60 * 60 * 24));
								$rebate_log.="<br>days_before=$days_before";
								//FIND DISCOUNT FOR DATE RANGE
								$discount_percent=$this->db->get_first("Select discount_percent FROM rebates WHERE days_from <= '$days_before' and days_to >= '$days_before'  LIMIT 1");
								$rebate_log.="<br>discount_percent=$discount_percent";
								if($discount_percent){
									//UPDATE DISCOUNT IN Repayment TABLES
									$discount=($next_ps_interest * $discount_percent)/100;
									$rebate_log.="<br>discount=$discount";
									$rebate_log.="<br>discount=UPDATE repayments SET discount = '".$discount."', discount_percent = '".$discount_percent."'	WHERE id = '$last_repayment_id'";
									$this->db->query("UPDATE repayments SET 
									discount = '".$discount."', 
									discount_percent = '".$discount_percent."'
									WHERE id = '$last_repayment_id'")	;
								}
							}
						}
						$apply_rebate=P("apply_rebate");
						$rebate_redeemed_amount=P("rebate_redeemed_amount");
						if($apply_rebate){
							/*
							$this->db->query("UPDATE repayments SET 
									rebate_redeemed = '1', 
									rebate_redeemed_amount = '".$rebate_redeemed_amount."'
									WHERE id = '$last_repayment_id'")	;	
							*/						
						}
						//print $rebate_log;
					}

					$loan_status=$this->db->get_first("SELECT status FROM disbursements WHERE id = '$disbursement_id'");
					if(P('close_loan')){
					}else{
					//if($loan_status!=1){
						$r=$o->calculate_repayment($application_id, $r_date);
						
						$r=json_decode($r);
						$outstanding=0;
						if($r->full_os_principal > 0){
							$outstanding=$outstanding+$r->full_os_principal;
						}
						if($r->interest_pending > 0){
							$outstanding=$outstanding+$r->interest_pending;
						}
						if($r->interest > 0){
							$outstanding=$outstanding+$r->interest;
						}
						if($r->compound_interest > 0){
							//$outstanding=$outstanding+$r->compound_interest;
						}
						if($r->interest_growth > 0){
							//$outstanding=$outstanding+$r->interest_growth;
						}
						if($r->late_fee > 0){
							$outstanding=$outstanding+$r->late_fee;
						}
						if($r->late_interest > 0){
							$outstanding=$outstanding+$r->late_interest;
						}
						if($r->contract_variation_fee > 0){
							$outstanding=$outstanding+$r->contract_variation_fee;
						}
						if(strtotime($disbursement_date) >= strtotime("2015-10-01") && $borrower_type_id != '2' && !get_option("disable_arf_validations"))
						{
							$paid = round($this->db->get_first("SELECT SUM(principal) FROM repayments WHERE disbursement_id = '$disbursement_id' AND cheque_dishonour != '1' AND deleted = 0"), 2);
							$disbursement_principal = round($this->db->get_first("SELECT amount FROM disbursements WHERE id = '$disbursement_id'"), 2);
							//$due_principal = round($disbursement_principal - $paid, 2);
							$iprofits = $this->db->get_first("SELECT SUM(late_interest+late_fee+interest+acceptance_fee) FROM repayments WHERE disbursement_id = '$disbursement_id' AND deleted = 0");
							$total_paid_so_far=$paid + $iprofits;
							$max_limit= $disbursement_principal * 2;
							if($total_paid_so_far + $outstanding > $max_limit){
								$outstanding=$max_limit - $total_paid_so_far;
							}
						}
						
						
						$this->db->query("UPDATE repayments SET 
						outstanding_total = '".$outstanding."', 
						outstanding_interest = '".$r->interest."', 
						outstanding_compound_interest = '".$r->compound_interest."', 
						outstanding_interest_growth = '".$r->interest_growth."', 
						outstanding_late_fee = '".$r->late_fee."', 
						outstanding_late_interest = '".$r->late_interest."', 
						outstanding_contract_variation_fee = '".$r->contract_variation_fee."'
						WHERE id = '$last_repayment_id'")	;
					}
					if(P("send_email")){
						$id=$last_repayment_id;	
						//$message = $this->db->get_first("SELECT text FROM email_templates WHERE name = 'receipt'");
						
						$subject= get_option("repayment_receipt_email_subject");
						$subject=empty($subject)?'Payment received':$subject;
						if(get_option("enable_receipt_protection")) {
							$message = get_option("repayment_receipt_email_message_encrpted");
						$default_message='Hi,

We have received a repayment of ${amount} on {date} for account number {account_number}.

Your receipt is attached and ready for viewing. To provide you with greater peace of mind, all electronic receipts delivered to you via your email have been password protected.

The format for the default password is DDMMYYYY, whereby DD is your birth date, MM is your birth month, YYYY is your birth year. For example, if your birthday falls on 9th August 1965, your unique password will be 09081965.

Thanks
{company}';
						$message=empty($message)?$default_message:$message;
						}else{
							$message = get_option("repayment_receipt_email_message");
						$default_message='Hi,

We have received a repayment of ${amount} on {date} for account number {account_number}.

Thanks
{company}';
						$message=empty($message)?$default_message:$message;
						}
						
						
						
						$sms_date = $this->db->get_first("SELECT date FROM repayments WHERE id = '$id'");
						
						$sql = "SELECT application_id FROM repayments  WHERE id = '$id'";
						$application_id = $this->db->get_first($sql) or die($sql);

						$os_total=$o->calculate_outstanding($application_id, $sms_date);
						$os_total=number_format($os_total,2);
						
						$sms_date = date('d-m-Y',strtotime($sms_date));
						#Do the tag replacement - $account_number, $amount, and $date are declares at the beginning of this function
						$company = get_option("lender_name");
						$company_address = get_option("address1");
						
						//$os_total=$this->db->get_first("SELECT outstanding_total FROM `repayments` where id='".$id."'");

						$pf = $this->db->get_first("SELECT SUM(legal_fee+acceptance_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+renewal_fee+late_fee) FROM repayments WHERE id = '$id' ");
						
						$amount=$this->db->get_first("SELECT amount FROM `repayments` where id='".$id."'");
						$principal=$this->db->get_first("SELECT principal FROM `repayments` where id='".$id."'");
						$interest=$this->db->get_first("SELECT interest FROM `repayments` where id='".$id."'");
						$legal_fee=$this->db->get_first("SELECT legal_fee FROM `repayments` where id='".$id."'");
						$contract_variation_fee=$this->db->get_first("SELECT contract_variation_fee FROM `repayments` where id='".$id."'");
						$cheque_dishonoured_fee=$this->db->get_first("SELECT cheque_dishonoured_fee FROM `repayments` where id='".$id."'");
						$termination_fee=$this->db->get_first("SELECT termination_fee FROM `repayments` where id='".$id."'");
						$late_fee=$this->db->get_first("SELECT late_fee FROM `repayments` where id='".$id."'");
						$late_interest=$this->db->get_first("SELECT late_interest FROM `repayments` where id='".$id."'");
						$acceptance_fee=$this->db->get_first("SELECT acceptance_fee FROM `repayments` where id='".$id."'");
						$account_number=$this->db->get_first("SELECT account_number FROM `repayments` where id='".$id."'");
						$receipt_number=$this->db->get_first("SELECT receipt_number FROM `repayments` where id='".$id."'");
						$search = array("{amount}", "{date}", "{company}", "{company_address}", "{account_number}", "{borrower}",
						"{P}",
						"{I}",
						"{LF}",
						"{CVF}",
						"{GF}",
						"{TF}",
						"{late_fee}",
						"{LI}",
						"{AF}",
						"{os_total}",
						"{PF}",
						"{receipt_number}",
						);
						
						$replace = array($amount, $sms_date, $company, $company_address, $account_number, $borrower_name,
						$principal,
						$interest,
						$legal_fee,
						$contract_variation_fee,
						$cheque_dishonoured_fee,
						$termination_fee,
						$late_fee,
						$late_interest,
						$acceptance_fee,
						$os_total,
						$pf,
						$receipt_number,
						);
						$message = str_replace($search, $replace, $message);
						
						if(get_option('enable_rebate')){
							if($this->db->get_first("SELECT id FROM repayments WHERE id = '$id' AND outstanding_principal = 0 AND principal != 0"))
							{
								$total_rebate=$this->db->get_first("SELECT sum(discount) FROM repayments WHERE account_number = '".$account_number."'");
								$footer="\nYour loan is fully settled and the total rebate earned for this loan is $".number_format($total_rebate,2).". Please collect the rebate from our office within 90 days from the date of final repayment.";
							
							}else{
								$rebate=$this->db->get_first("SELECT discount FROM repayments WHERE id = '".$id."'");
								$footer="\nRebate Accumulated:$".number_format($rebate,2);
							}
							$message.=$footer;
						}
						
						
						$disbursement_id = $this->db->get_first("SELECT disbursement_id FROM repayments WHERE id = '$id'");
						$application_id = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '$disbursement_id'");
						$borrower_id = $this->db->get_first("SELECT borrower_id FROM applications WHERE id = '$application_id'");
						$borrower_email=$this->db->get_first("SELECT email FROM `borrowers` where id='".$borrower_id."'");
						
						
						//$borrower_email="contact.bablu@gmail.com";
						if(!empty($borrower_email)){
							$o = $this->load->controller("repayment");
							$lender_name = get_option('lender_name');
							/*
							$message="Hi,<br><br>
							We have received a repayment of $".P("amount")." on ".P("date")." for account number $account_number.<br><br>
							Thanks<br>
							$lender_name";
							*/
							
							$r=$o->send_repayment_email($last_repayment_id, $borrower_id, $borrower_email, $subject, nl2br($message));
							$return.=$r;
							
						}
					}

					if(P("send_sms")){
						$borrower_id =$this->db->get_first("SELECT borrower_id  FROM `payment_due_report` where disbursement_id='".P("disbursement_id")."'");
						$sms_phone=$this->db->get_first("SELECT sms_phone FROM `payment_due_report` where disbursement_id='".P("disbursement_id")."'");
						$home_phone=$this->db->get_first("SELECT home_phone FROM `payment_due_report` where disbursement_id='".P("disbursement_id")."'");
						$hand_phone =$this->db->get_first("SELECT hand_phone  FROM `payment_due_report` where disbursement_id='".P("disbursement_id")."'");
						$work_phone =$this->db->get_first("SELECT work_phone  FROM `payment_due_report` where disbursement_id='".P("disbursement_id")."'");
						$borrower_name =$this->db->get_first("SELECT borrower  FROM `payment_due_report` where disbursement_id='".P("disbursement_id")."'");
						$account_number=$this->db->get_first("SELECT account_number FROM `disbursements` where id='".P("disbursement_id")."'");
						
						$message = $this->db->get_first("SELECT text FROM sms_templates WHERE name = 'receipt'");
						
						#Do the tag replacement - $account_number, $amount, and $date are declares at the beginning of this function
						$company = get_option("lender_name");
						$company_address = get_option("address1");
						$sms_date = P("date");
						$sql = "SELECT application_id FROM repayments  WHERE id = '$last_repayment_id'";
						$application_id = $this->db->get_first($sql) or die($sql);
						$sql = "SELECT date FROM repayments  WHERE id = '$last_repayment_id'";
						$r_date = $this->db->get_first($sql) or die($sql);
						$receipt_number=$this->db->get_first("SELECT receipt_number FROM `repayments` where id='".$last_repayment_id."'");

						$os_total=$o->calculate_outstanding($application_id, $r_date);
						$os_total=number_format($os_total,2);
						
						//$os_total=$this->db->get_first("SELECT outstanding_total FROM `repayments` where id='".$last_repayment_id."'");
						
						$pf=P('legal_fee')+P('acceptance_fee')+P('contract_variation_fee')+P('cheque_dishonoured_fee')+P('termination_fee')+P('renewal_fee')+P('late_fee');
						$principal='0.00';
						if(!empty(P("principal"))){
							$principal=P("principal");
						}
						$interest='0.00';
						if(!empty(P("interest"))){
							$interest=P("interest");
						}
						$legal_fee='0.00';
						if(!empty(P("legal_fee"))){
							$legal_fee=P("legal_fee");
						}
						$contract_variation_fee='0.00';
						if(!empty(P("contract_variation_fee"))){
							$contract_variation_fee=P("contract_variation_fee");
						}
						$cheque_dishonoured_fee='0.00';
						if(!empty(P("cheque_dishonoured_fee"))){
							$cheque_dishonoured_fee=P("cheque_dishonoured_fee");
						}
						$termination_fee='0.00';
						if(!empty(P("termination_fee"))){
							$termination_fee=P("termination_fee");
						}
						$late_fee='0.00';
						if(!empty(P("late_fee"))){
							$late_fee=P("late_fee");
						}
						$late_interest='0.00';
						if(!empty(P("late_interest"))){
							$late_interest=P("late_interest");
						}
						$acceptance_fee='0.00';
						if(!empty(P("acceptance_fee"))){
							$acceptance_fee=P("acceptance_fee");
						}
						
						
						$search = array("{amount}", "{date}", "{company}", "{company_address}", "{account_number}", "{borrower}",
						"{P}",
						"{I}",
						"{LF}",
						"{CVF}",
						"{GF}",
						"{TF}",
						"{late_fee}",
						"{LI}",
						"{AF}",
						"{os_total}",
						"{PF}",
						"{receipt_number}",
						);
						
						$replace = array(P("amount"), $sms_date, $company, $company_address, $account_number, $borrower_name,
						$principal,
						$interest,
						$legal_fee,
						$contract_variation_fee,
						$cheque_dishonoured_fee,
						$termination_fee,
						$late_fee,
						$late_interest,
						$acceptance_fee,
						$os_total,
						$pf,
						$receipt_number,
						);
						
						
						$message = str_replace($search, $replace, $message);
						//$return .= "<p>$message</p>";
						//$sms_phone='98178585';
						//$sms_phone='98178585';
						if(get_option('enable_rebate')){
							if($this->db->get_first("SELECT id FROM repayments WHERE id = '$id' AND outstanding_principal = 0 AND principal != 0"))
							{
								$total_rebate=$this->db->get_first("SELECT sum(discount) FROM repayments WHERE account_number = '".$account_number."'");
								$footer="\nYour loan is fully settled and the total rebate earned for this loan is $".number_format($total_rebate,2).". Please collect the rebate from our office within 90 days from the date of final repayment.";
							
							}else{
								$rebate=$this->db->get_first("SELECT discount FROM repayments WHERE id = '".$id."'");
								$footer="\nRebate Accumulated:$".number_format($rebate,2);
							}
							$message.=$footer;
						}
						
						if(!empty($sms_phone)){
							$return .=$this->send_sms_payment_reciept( $sms_phone, $message, $borrower_name,$borrower_id );							
						}else if(!empty($hand_phone)){
							$return .=$this->send_sms_payment_reciept( $hand_phone, $message, $borrower_name,$borrower_id );	
						}else if(!empty($home_phone)){
							$return .=$this->send_sms_payment_reciept( $home_phone, $message, $borrower_name,$borrower_id );
						}else if(!empty($work_phone)){
							$return .=$this->send_sms_payment_reciept( $work_phone, $message, $borrower_name,$borrower_id );
						}
						
					}
					if(P("send_whatsapp")){
						$borrower_id =$this->db->get_first("SELECT borrower_id  FROM `payment_due_report` where disbursement_id='".P("disbursement_id")."'");
						$sms_phone=$this->db->get_first("SELECT sms_phone FROM `payment_due_report` where disbursement_id='".P("disbursement_id")."'");
						$home_phone=$this->db->get_first("SELECT home_phone FROM `payment_due_report` where disbursement_id='".P("disbursement_id")."'");
						$hand_phone =$this->db->get_first("SELECT hand_phone  FROM `payment_due_report` where disbursement_id='".P("disbursement_id")."'");
						$work_phone =$this->db->get_first("SELECT work_phone  FROM `payment_due_report` where disbursement_id='".P("disbursement_id")."'");
						$borrower_name =$this->db->get_first("SELECT borrower  FROM `payment_due_report` where disbursement_id='".P("disbursement_id")."'");
						$account_number=$this->db->get_first("SELECT account_number FROM `disbursements` where id='".P("disbursement_id")."'");
						
						$message = $this->db->get_first("SELECT text FROM sms_templates WHERE name = 'receipt'");
						
						#Do the tag replacement - $account_number, $amount, and $date are declares at the beginning of this function
						$company = get_option("lender_name");
						$company_address = get_option("address1");
						$sms_date = P("date");
						//$os_total=$this->db->get_first("SELECT outstanding_total FROM `repayments` where id='".$last_repayment_id."'");
						$sql = "SELECT application_id FROM repayments  WHERE id = '$last_repayment_id'";
						$application_id = $this->db->get_first($sql) or die($sql);
						$sql = "SELECT date FROM repayments  WHERE id = '$last_repayment_id'";
						$r_date = $this->db->get_first($sql) or die($sql);
						$receipt_number=$this->db->get_first("SELECT receipt_number FROM `repayments` where id='".$last_repayment_id."'");
						
						$os_total=$o->calculate_outstanding($application_id, $r_date);
						$os_total=number_format($os_total,2);

						$pf=P('legal_fee')+P('acceptance_fee')+P('contract_variation_fee')+P('cheque_dishonoured_fee')+P('termination_fee')+P('renewal_fee')+P('late_fee');
						$principal='0.00';
						if(!empty(P("principal"))){
							$principal=P("principal");
						}
						$interest='0.00';
						if(!empty(P("interest"))){
							$interest=P("interest");
						}
						$legal_fee='0.00';
						if(!empty(P("legal_fee"))){
							$legal_fee=P("legal_fee");
						}
						$contract_variation_fee='0.00';
						if(!empty(P("contract_variation_fee"))){
							$contract_variation_fee=P("contract_variation_fee");
						}
						$cheque_dishonoured_fee='0.00';
						if(!empty(P("cheque_dishonoured_fee"))){
							$cheque_dishonoured_fee=P("cheque_dishonoured_fee");
						}
						$termination_fee='0.00';
						if(!empty(P("termination_fee"))){
							$termination_fee=P("termination_fee");
						}
						$late_fee='0.00';
						if(!empty(P("late_fee"))){
							$late_fee=P("late_fee");
						}
						$late_interest='0.00';
						if(!empty(P("late_interest"))){
							$late_interest=P("late_interest");
						}
						$acceptance_fee='0.00';
						if(!empty(P("acceptance_fee"))){
							$acceptance_fee=P("acceptance_fee");
						}
						
						
						$search = array("{amount}", "{date}", "{company}", "{company_address}", "{account_number}", "{borrower}",
						"{P}",
						"{I}",
						"{LF}",
						"{CVF}",
						"{GF}",
						"{TF}",
						"{late_fee}",
						"{LI}",
						"{AF}",
						"{os_total}",
						"{PF}",
						"{receipt_number}",
						);
						
						$replace = array(P("amount"), $sms_date, $company, $company_address, $account_number, $borrower_name,
						$principal,
						$interest,
						$legal_fee,
						$contract_variation_fee,
						$cheque_dishonoured_fee,
						$termination_fee,
						$late_fee,
						$late_interest,
						$acceptance_fee,
						$os_total,
						$pf,
						$receipt_number,
						);
						$message = str_replace($search, $replace, $message);
						if(get_option('enable_rebate')){
							if($this->db->get_first("SELECT id FROM repayments WHERE id = '$id' AND outstanding_principal = 0 AND principal != 0"))
							{
								$total_rebate=$this->db->get_first("SELECT sum(discount) FROM repayments WHERE account_number = '".$account_number."'");
								$footer="\nYour loan is fully settled and the total rebate earned for this loan is $".number_format($total_rebate,2).". Please collect the rebate from our office within 90 days from the date of final repayment.";
							
							}else{
								$rebate=$this->db->get_first("SELECT discount FROM repayments WHERE id = '".$id."'");
								$footer="\nRebate Accumulated:$".number_format($rebate,2);
							}
							$message.=$footer;
						}
						$return .= "<p>WhatsApp Message</p>";
						$return .= "<textarea rows=\"4\" cols=\"50\" style=\"height:100px;\">".$message."</textarea><br>";
						
						
						
					}
					

				}
			}
			if(count($errors))
			{
				if(get_option('enable_audit_log') == 1) Audit_info::add('notice' , "failed");
				$return .= "<p class=\"red\">".implode("<br />", $errors)."</p>";
			}
			else
			{
				$return .= "<p class=\"green\">Repayment Created Successfully. <a href='".site_url("pdf?file=repayment/print_pdf/$last_repayment_id")."' target='_blank'>Print Receipt</a></p>";
				
				#Skip payment schedule if asked to
				$skip_payment_schedule_id = P("skip_payment_schedule_id");
				if($skip_payment_schedule_id)
				{
					$new_ps_date = iso_date(P("new_ps_date"), get_option('date_input_format' , '%d-%m-%Y'));
					if($this->db->get_first("SELECT id FROM payment_schedule WHERE id = '$skip_payment_schedule_id' AND skip = '0' AND deleted = 0"))
					{
						$o = $this->load->controller("payment_schedule");
						$o->create_new_installment($skip_payment_schedule_id, 0, $new_ps_date);
						$return .= $this->message->get_session_messages();
					}
				}
				
				#Close the loan in case of final repayment
				$closed_loan = false;
				if(P('close_loan'))
				{
					if($this->db->query("UPDATE disbursements SET status = '1' WHERE id = '$disbursement_id'"))
					{
						$closed_loan = true;
						$return .= "<p class=\"green\">Lease completed successfully after final repayment</p>";
					}
					else
					{
						$return .= "<p class=\"red\">Failed to close the lease after final repayment</p>";
					}
				}

				#Submit to MLCB
				if(get_option("enable_mlcb_integration"))
				{
					$o = $this->load->controller("repayment");
					if($closed_loan) $o->is_closed_loan = true;
					$message = $o->submit_to_mlcb($last_repayment_id, false, false, false);
					//$return .= "<p>$message</p>";
				}

				#Declare goodwill in case of < 0.04 cents
				if(P('declare_goodwill'))
				{
					$o = $this->load->controller("disbursement");
					$result = $o->declare_bad_debt($disbursement_id, "goodwill", "", false);
				}
				if(get_option('enable_rebate')){
					$r = $this->load->controller("rebate12l");
					$is_rebate_applicable = $this->db->get_first("select sum(discount) from repayments where disbursement_id='$disbursement_id' and deleted=0");
					$status = $this->db->get_first("SELECT status FROM `disbursements` where id='$disbursement_id' ");
					if($status==1 && $is_rebate_applicable > 0){
						$this->db->query("UPDATE disbursements SET 
								rebate_applicable_12l = '1'
								WHERE id = '$disbursement_id'")	;
						$r->transfer_to_admin_fee($disbursement_id, $last_repayment_id, 0);
					}else{
						/*
						$this->db->query("UPDATE repayments SET 
								rebate_redeemed = '1', 
								rebate_redeemed_amount = '".$rebate_redeemed_amount."'
								WHERE id = '$last_repayment_id'")	;
*/								
					
					}
				}
				
			}
			die($return);
		}
	}
	
	function edit_repayment()
	{
		if(P('submit') == "Submit")
		{
			// if(get_option("enable_mlcb_integration"))
			// {
				// $return = "<p class=\"red\">Editing repayment is not allowed if MLCB integration is enabled.</p>";
				// die($return);
			// }
			
			$repayment_data = array(
				'disbursement_id' => P("disbursement_id"), 
				
				'receipt_number' => P("receipt_number"), 
				'date' => P("date"), 
				'book_id' => P("book_id"), 
				'payment_type_id' => P("payment_type_id"), 
				'transaction_number' => P("transaction_number"), 
				'payer_type_id' => P("payer_type_edit_id"), 
				'remarks' => P("remarks"), 

				'principal' => P("principal"), 
				'interest' => P("interest"), 
				'late_fee' => P("late_fee"), 
				'late_interest' => P("late_interest"), 
				'legal_fee' => P("legal_fee"), 
				'acceptance_fee' => P("acceptance_fee"), 
				'contract_variation_fee' => P("contract_variation_fee"), 
				'cheque_dishonoured_fee' => P("cheque_dishonoured_fee"), 
				'termination_fee' => P("termination_fee"), 
				'renewal_fee' => P("renewal_fee"), 
				'permit_fee' => P('legal_fee')+P('acceptance_fee')+P('contract_variation_fee')+P('cheque_dishonoured_fee')+P('termination_fee')+P('renewal_fee')+P('late_fee'), 
				'amount' => P("amount"), 
				'other_full_name' => P("other_full_name"),
				'other_id_no' => P("other_id_no"),
				'other_address' => P("other_address"),
				'other_contact_no' => P("other_contact_no"),
			);

			$other_full_name = P("other_full_name");
			$other_id_no = P("other_id_no");
			$other_address = P("other_address");
			$other_contact_no = P("other_contact_no");


			$repayment_id = $this->db->mres(P("repayment_id"));
			$disbursement_id = $this->db->mres(P("disbursement_id"));
			$borrower_type_id = $this->db->get_first("SELECT b.borrower_type_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$disbursement_id' ");
			
			/*$this->db->query("UPDATE borrowers SET other_full_name = '$other_full_name',
			other_id_no = '$other_id_no',
			other_address = '$other_address',
			other_contact_no = '$other_contact_no'
			 WHERE id = '$borrower_id'");*/
			
			
			
			//prevent amount breakdown failure
			if(round($repayment_data['amount'], 2) != round($repayment_data['principal']+$repayment_data['interest']+$repayment_data['legal_fee']+$repayment_data['contract_variation_fee']+$repayment_data['cheque_dishonoured_fee']+$repayment_data['termination_fee']+$repayment_data['late_interest']+$repayment_data['late_fee']+$repayment_data['renewal_fee']+$repayment_data['acceptance_fee'], 2))
				$errors[] = "Total amount is flawed.";

			if(!$repayment_data['amount'])
				$errors[] = "Amount cannot be 0";
			if(!$repayment_data['date'])
				$errors[] = "Date Required";
			if(!$repayment_data['book_id'])
				$errors[] = "Book Required";
			if(!$repayment_data['payment_type_id'])
    			$errors[] = "Payment type required.";
			
			#Checking the principal - should not be more than the due principal.
			$principal = round($repayment_data['principal'], 2);
			$paid = round($this->db->get_first("SELECT SUM(principal) FROM repayments WHERE disbursement_id = '$disbursement_id' AND cheque_dishonour != '1' AND id != '$repayment_id' AND deleted = 0"), 2);
			$disbursement_principal = round($this->db->get_first("SELECT amount FROM disbursements WHERE id = '$disbursement_id'"), 2);
			$due_principal = round($disbursement_principal - $paid, 2);
		
			/* if($principal > $due_principal)
			{
				$diff = $due_principal - $principal;
				$errors[] = "Principal Specified is more than the due principal($disbursement_principal - $paid = \$$due_principal).";
			} */
			
			if(strtotime($repayment_data['date']) > strtotime(date("Y-m-d")))
				$errors[] = "You cannot select future dates for repayments.";
			
			$disbursement_date = $this->db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
			$disbursement_date = showdate($disbursement_date, get_option('date_display_format' , '%d-%m-%Y'));
			if(strtotime($repayment_data['date']) < strtotime($disbursement_date))
				$errors[] = "You cannot select dates older than the disbursement date for repayments.";

			if(strtotime($disbursement_date) >= strtotime("2015-10-01") && $borrower_type_id != '2' && !get_option("disable_arf_validations"))
			{
				$total_ifee = $repayment_data['interest'] + $repayment_data['late_interest'] + $repayment_data['late_fee'] + $repayment_data['acceptance_fee'];
				$iprofits = $this->db->get_first("SELECT SUM(late_interest+late_fee+interest+acceptance_fee) FROM repayments WHERE disbursement_id = '$disbursement_id' AND id != '$repayment_id' AND deleted = 0");
				if($disbursement_principal < $iprofits + $total_ifee)
				{
					$errors[] = "Late Fee+Late Interest+Interest collections+Administrative Fee combined ($total_ifee specified and $iprofits already paid) cannot exceed loan amount ($disbursement_principal).";
				}
			}
			
			if(!count($errors))
			{
				#Delete all vouchers related to the repayment.
				// $this->db->query("DELETE FROM vouchers WHERE reference_number = '$repayment_id' AND pay_type = 'R'");
				$this->db->query("UPDATE vouchers SET deleted = 1 WHERE reference_number = '$repayment_id' AND pay_type = 'R'");
		
				$book_id = $this->db->mres($repayment_data['book_id']);
				$repayment_data['application_id'] = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '$disbursement_id'");
				$repayment_data['account_number'] = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");
				$repayment_data['date'] = iso_date($repayment_data['date'] , get_option('date_input_format' , '%d-%m-%Y'));
				$repayment_data['voucher_number'] = $this->db->get_first("SELECT MaxNo FROM books WHERE id ='$book_id'")+1;
				
				//die(print_r($repayment_data));
				if(!$this->db->update_record("repayments", $repayment_data, "id='$repayment_id'"))
				{
					$errors[] = "Could not create repayment entry - ".$this->db->last_query()." - ".$this->db->error_message();
				}
				
				if(!create_repayment_vouchers($repayment_id))
				{
					$errors[] = "Failed to create repayment vouchers for repayment ID $repayment_id - ".$this->db->last_query()." - ".$this->db->error_message();
				}
				
				update_payment_due($disbursement_id);
				
				#Reset outstanding principals
				set_outstanding_principals($disbursement_id);
				
				#edit future PS if its a REST SCHEDULE loan
				if($this->db->get_first("SELECT icm.name FROM repayments r LEFT JOIN disbursements d ON r.disbursement_id = d.id LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id WHERE r.id = '$repayment_id' AND r.deleted = 0") == "Rest Schedule" && !get_option('disable_rs_loan_principal_adjustment_on_repayment'))
				{
					adjust_rs_installments($repayment_id);
				}
			}
			if(count($errors))
			{
				$return = "<p class=\"red\">".implode("<br />", $errors)."</p>";
			}
			else
			{
				$return = "<p class=\"green\">Repayment Edited Successfully. <a href='".site_url("repayment/print_pdf/$repayment_id")."' target='_blank'>Print Receipt</a></p>";
			}
			die($return);
		}
	}
	
	function create_followup()
	{
		if(P('submit') == "Submit")
		{
			$followup_data = array(
				'disbursement_id' => P("disbursement_id"), 
				
				'date' => P("date"),
				'next_call_date' => P("next_call_date"),  
				'remarks' => P("remarks"), 
				'created_by' => session_get('uid'), 
			);
			
			/*
			date: 2015-12-10
			author: Ryan
			note: check for past dates. Should not allow past dates on both date and next_call_date
			*/
			$followup_data['date'] = iso_date($followup_data['date'] , get_option('date_input_format' , '%d-%m-%Y'));
			$followup_data['next_call_date'] = iso_date($followup_data['next_call_date'] , get_option('date_input_format' , '%d-%m-%Y'));
			
			if(!$followup_data['date'])
				$errors[] = "Date Required";
			if(!$followup_data['next_call_date'])
				$errors[] = "Next Call Date Required";
			if(strtotime($followup_data['date']) < strtotime(date("Y-m-d")))
				$errors[] = "Date cannot be in the past."; //author Ryan
			if(strtotime($followup_data['next_call_date']) < strtotime(date("Y-m-d")))
				$errors[] = "Next call date cannot be in the past."; //author Ryan
			if(strtotime($followup_data['next_call_date']) > strtotime("+90 day"))
				$errors[] = "Next call date cannot be more than 90 days from today.";
			if($followup_data['next_call_date'] < $followup_data['date'])
				$errors[] = "Next call date cannot be before of followup date."; //author Ryan
			
			if(!count($errors))
			{
				$disbursement_id = $this->db->mres($followup_data['disbursement_id']);
				$followup_data['application_id'] = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '$disbursement_id'");
				
				if(!$this->db->insert("calls", $followup_data))
				{
					$errors[] = "Could not create followup entry - ".$this->db->last_query()." - ".$this->db->error_message();
				}
				else
				{
					$last_followup_id = $this->db->get_last_insert_id();
					if(get_option('enable_audit_log') == 1) Audit_info::add('last_insert_id' , $last_followup_id);
					
					update_payment_due($disbursement_id);
				}
			}
			if(count($errors)) $return = "<p class=\"red\">".implode("<br />", $errors)."</p>";
			else
			{
				$return = "<p class=\"green\">Followup Created Successfully.</p>";
			}
			die($return);
		}
	}
	
	function get_next_receipt_number($return = false, $debug)
	{
		#Receipt number checking - if its occupied - increment it automatically
		if(get_option('auto_receipt_numbering'))
		{
			$rn_prefix = $this->db->get_first("SELECT value FROM `options` WHERE name = 'receipt_number_prefix'");

			$sql = "SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_suffix'), ''), '') as rn 
					FROM repayments 
					WHERE book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND 
					#amount != (acceptance_fee+deposit) AND 
					receipt_number LIKE '$rn_prefix%' AND
					receipt_number != ''
				ORDER BY id DESC, date DESC, rn DESC LIMIT 1";
				/*
				$sql = "SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_suffix'), ''), '') as rn 
					FROM repayments 
					WHERE book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND 
					amount != acceptance_fee AND 
					receipt_number != ''
				ORDER BY convert(`receipt_number`, decimal) DESC LIMIT 1";
				*/
			// echo $sql;
			$repayment_number = $this->db->get_first($sql);

			$sql = "SELECT REPLACE(REPLACE(receipt_number, IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_prefix'), ''), ''), IFNULL((SELECT value FROM `options` WHERE name = 'receipt_number_suffix'), ''), '') as rn 
					FROM bad_debt_recoveries 
					WHERE book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND 
					receipt_number != ''
				ORDER BY id DESC, date DESC, rn DESC LIMIT 1";
			$bdr_number = $this->db->get_first($sql);
			$number = max($repayment_number, $bdr_number) + 1;
			
			if($debug)
				echo $number;

			$width = get_option("receipt_number_width") ? get_option("receipt_number_width") : 0;
			$receipt_number = get_option("receipt_number_prefix").str_pad($number, $width, 0,  STR_PAD_LEFT).get_option("receipt_number_suffix");
			
			if(!$return)
				die($receipt_number);
			else
				return $receipt_number;
		}
	}
	
	function payment_schedules_ajax($disbursement_id)
	{
		$data = $this->payment_schedules($disbursement_id);
		if(count($data))
		{
			$options = "<option value=''>Select</option>";
			foreach($data as $k => $v)
			{
				$options .= "<option value = \"$k\">$v</option>";
			}
		}
		else
		{
			$options = "<option value=''>No PS Found</option>";
		}
		die($options);
	}
	
	function payment_schedules($disbursement_id = '')
	{
		$where[] = "ps.skip = '$skip'";
		$where[] = "ps.deleted = 0";
		if($disbursement_id) $where[] = "ps.disbursement_id = '$disbursement_id'";
		
		if(count($where)) $where = "WHERE ".implode(" AND ", $where);
		
		$sql = "
		SELECT ps.*, b.name as borrower, d.account_number
		FROM payment_schedule ps 
		LEFT JOIN applications ap ON ps.application_id = ap.id 
		LEFT JOIN disbursements d ON ap.id = d.application_id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id
		
		$where
		";
		
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$date = showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y'));
				$data[$r['id']] = $date . " - " . $r['account_number'] . " - " . $r['borrower'] . " - " . $r['principal'] ." + " . $r['interest'] . " = " . $r['amount'];
			}
		}

		return $data;
	}
	
	function new_ps_date($disbursement_id)
	{
		#Payment Interval of the Loan
		$payment_frequency = $this->db->get_first("SELECT tf.name FROM disbursements d LEFT JOIN time_frequencies tf ON d.payment_frequency_id=tf.id WHERE d.id = '$disbursement_id'");
		if($payment_frequency == "daily") $addition = "1 day";
		if($payment_frequency == "weekly") $addition = "7 day";
		if($payment_frequency == "bi-weekly") $addition = "14 day";
		if($payment_frequency == "monthly") $addition = "1 month";
		if($payment_frequency == "yearly") $addition = "1 year";
		
		#due_date of last EMI+Interval = Due date of new EMI
		$date = $this->db->get_first("SELECT date + interval $addition FROM payment_schedule ps WHERE disbursement_id = '$disbursement_id' AND deleted = 0 ORDER BY date DESC LIMIT 1");
		
		return $date;
	}
	
	function new_ps_date_ajax($disbursement_id)
	{
		die(showdate($this->new_ps_date($disbursement_id), get_option('date_input_format' , '%d-%m-%Y')));
	}
	
	function global_search_ajax()
	{
		$keyword = $this->db->mres(G('keyword'));
		$closing_date = $this->db->mres(G('closing_date'));
		$search_field = $this->db->mres(G('search_field'));
		
		die($this->global_search($keyword, $closing_date, $search_field));
	}
	
	function global_search($keyword, $closing_date, $search_field)
	{
		if(!$keyword) die("keyword missing. blanket search not allowed");
		
		$keyword = $this->db->mres($keyword);
		$closing_date = $this->db->mres($closing_date);
		$search_field = $this->db->mres($search_field);
		
		$having_clause = "";
		if($search_field == "account")
			$having_clause = "AND d.account_number LIKE '%$keyword%'";
		else if($search_field == "id")
			$having_clause = "AND (b.uid LIKE '%$keyword%' OR bc.incorporation_number LIKE '%$keyword%')";
		else if($search_field == "borrower")
			$having_clause = "AND b.name LIKE '%$keyword%'";
		else if($search_field == "phone")
			$having_clause = "AND (b.work_phone LIKE '%$keyword%' OR b.hand_phone LIKE '%$keyword%' OR b.home_phone LIKE '%$keyword%' OR b.sms_phone LIKE '%$keyword%')";
		else if($search_field == "rating")
			$having_clause = "AND b.rating = '$keyword'";
			
		$keyword = $this->db->mres($keyword);
		$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
		$closing_date = $this->db->mres($closing_date);
		
		$opening_date = $closing_date;
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		else $ro_where = "";
		$agent_id = G('agent_id');
		$agent_clause = $agent_id ? "AND ag.id = '$agent_id'" : "";
		$loss_clause = "";
		
		$this->setup_pdr_sql($opening_date, $closing_date);
		
		$sql = "
		{$this->select_fields} $loss_clause {$this->select_clause} {$this->from_clause}
		WHERE d.status IN('0', '1', '2') $ro_where $agent_clause $having_clause AND ap.deleted = 0
		GROUP BY d.id
		
		{$this->order_clause}
		";
		//die($sql);
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			$totals = array();
			$dues_count = mysqli_num_rows($result);
			$o = $this->load->controller("repayment");
			
			/* Temporarily store DB positions for converting position_code to position.name */
			$positions = $this->db->get_hash("SELECT code, name FROM positions");
			/* Default value for position code */
			$default_position_code = $this->db->get_first("Select code FROM positions WHERE `name` = 'Others' LIMIT 1");
			
			while($r = mysqli_fetch_assoc($result))
			{
				$contact_number = get_clubbed_contact_details($r['bid']);
				$due_amount_raw_pk=$r['due_principal'] + $r['due_interest'] + $r['due_li'];
				//print "****$due_amount_raw_pk****<br>";
				if(get_option("hide_overdue_withoutfollowup_if_due_is_less_than_1") && $due_amount_raw_pk < 1){
					if($due_amount_raw_pk < 1){
						//continue;
					}
				}
				
				
				$r['due_amount'] = $r['due_principal'] + $r['due_interest'];
				$r['due_amount'] += $r['due_li']; //for consolidated loans with PS having LIs
				if(floatval($r['overpaid_interest']) > 0.00 && false)
				{
					$r['due_amount'] += $r['overpaid_interest'];
				}
				$r['due_amount'] = round($r['due_amount'], 2);
				$repayment_calculation = $o->calculate_repayment($r['application_id'], date('Y-m-d'));
				$repayment_calculation = json_decode($repayment_calculation);
				
				$r['due_late_fee'] = $repayment_calculation->late_fee;
				$r['due_late_interest'] = $repayment_calculation->late_interest;

				if($r['loss'])
				{
					if($r['loss'] > 0) $r['loss_text'] = "<br />Loss: {$r['loss']}";
					else $r['loss_text'] = "<br />Profit: {$r['loss']}";
				}
				if($r['blacklisted'] == "1")
				{
					$r['blacklisted_text'] = "<span class=\"blacklist_alert\"> [BLACKLISTED]</span>";
				}
				if($r['vip'] == "Yes")
				{
					$r['vip_text'] = "";
				}
				
				if($r['Remarks']) $asterix = "*";
				else $asterix = "";
				
				$disbursement_url = site_url("disbursement/detailed_view/".$r['disbursement_id']);
				$repayment_url = site_url("repayment/add?application_id=".$r['application_id']);
				$call_url = site_url("follow_up/add?application_id=".$r['application_id']);
				
				$r['due_date_label'] = "Search";
				$r['due_date_raw'] = $r['due_date'];
				$r['due_date'] = showdate($r['due_date'], get_option('date_display_format' , '%d-%m-%Y'));
				
				$total_ps_interest = $this->db->get_first("(SELECT SUM(interest) FROM payment_schedule WHERE application_id = '{$r['application_id']}' AND skip = '0' AND deleted = 0)");
				$total_due_message = round($r['loan_amount'] - $r['paid_principal'], 2)."[P] + ".round($total_ps_interest - $r['paid_interest'], 2)."[I without CI] + {$repayment_calculation->late_fee}[LF] + {$repayment_calculation->late_interest}[LI] = ".round(($r['loan_amount'] - $r['paid_principal']) + ($total_ps_interest - $r['paid_interest']) + $repayment_calculation->late_fee+$repayment_calculation->late_interest, 2);
				
				if($r['ps_other_fees'] > 0 && !get_option("pdr_disable_permit_fee")) $ps_other_fees = $r['ps_other_fees'];
				else $ps_other_fees = "";
				
				if($r['dl_count'] > 0) $condemn = "<br />[condemn - {$r['dl_count']} times]";
				else $condemn = "";

				//get historical address
				$dcd = get_disbursement_contact_details($r['disbursement_id']);
				
				$r['hand_phone'] = $dcd['b1']['hand_phone'] ? $dcd['b1']['hand_phone'] : $r['hand_phone'];
				$r['home_phone'] = $dcd['b1']['home_phone'] ? $dcd['b1']['home_phone'] : $r['home_phone'];
				$r['work_phone'] = $dcd['b1']['work_phone'] ? $dcd['b1']['work_phone'] : $r['work_phone'];
				$r['sms_phone'] = $dcd['b1']['sms_phone'] ? $dcd['b1']['sms_phone'] : $r['sms_phone'];
				
				/* (2017-01-04)Ryan: overwrite $contact_number */
				$contact_number = array();
				if( $r['hand_phone'] ) $contact_number[] = "HP: ".$r['hand_phone'];
				if( $r['home_phone'] ) $contact_number[] = "Home: ".$r['home_phone'];
				if( $r['work_phone'] ) $contact_number[] = "O: ".$r['work_phone'];
				$contact_number = implode(" ", $contact_number);

				$linkStyle='';	
				if(get_option("show_branch_selection")){
					$branch_id = $this->db->get_first("Select branch_id FROM disbursements WHERE `id` = ".$r['disbursement_id']);
					if($branch_id)
					{
						$branch_color = $this->db->get_first("Select color FROM branch WHERE `id` = ".$branch_id);
						$linkStyle = " style='color:$branch_color' ";
					}
				}
				
				$due = array(
					'agent' => $r['agent'], 
					'agent_id' => $r['agent_id'], 
					'due_date' => $r['due_date'], 
					'due_date_raw' => $r['due_date_raw'], 
					'due_date_label' => $r['due_date_label'], 
					'loan_date' => showdate($r['date'], get_option('date_display_format' , '%d-%m-%Y')), 
					'followup_date_raw' => $r['followup_date'], 
					'followup_date' => showdate($r['followup_date'], get_option('date_display_format' , '%d-%m-%Y')), 
					'followup_remarks' => $r['followup_remarks'],
					'followup_remarks_creator' => $r['followup_remarks_creator'],
					'account_number' => "<a href='$disbursement_url' $linkStyle>".$r['account_number']."</a>$condemn", 
					'account_number_raw' => $r['account_number'],
					'borrower' => $r['borrower'], 
					'loss_text' => $r['loss_text'], 
					'blacklisted_text' => $r['blacklisted_text'], 
					'blacklist_reason' => $r['blacklist_reason'], 
					'blacklist_date' => $r['blacklist_date'], 
					'borrower_rating' => $r['borrower_rating'], 
					'borrower_id' => $r['bid'], 
					'annual_income' => $r['annual_income'], 
					'address1' => $dcd['b1']['address1'] ? $dcd['b1']['address1'] : $r['address1'], 
					'address2' => $dcd['b1']['address2'] ? $dcd['b1']['address2'] : $r['address2'], 
					'image' => $r['image'], 
					'loan_status' => $r['loan_status'], 
					'vt_user_id' => $r['vt_user_id'], 

					'blacklisted' => $r['blacklisted'],
					'dl_count' => $r['dl_count'], 
					'due_principal' => $r['due_principal'], 
					'due_interest' => $r['due_interest'], 
					'due_li' => $r['due_li'], 
				
					'contact_number' => "<a href='$call_url'>".$contact_number."</a>", 
					'hand_phone' => $r['hand_phone'], 
					'home_phone' => $r['home_phone'], 
					'work_phone' => $r['work_phone'], 
					'sms_phone' => $r['sms_phone'], 
					'borrower_email' => $dcd['b1']['email'] ? $dcd['b1']['email'] : $r['email'],
					'borrower_uid' => $r['incorporation_number'] ? $r['incorporation_number'] : $r['borrower_uid'], 
					'borrower_remarks' => $r['borrower_remarks'], 

					'surety_id' => $r['sid'], 
					'surety_uid' => $r['surety_uid'], 
					'surety' => $r['surety'], 
				
					'call_action' => "<a href='$call_url' style='font-size: 12px; text-decoration: none;'>(+)</a>", 
					'loan_amount' => $r['loan_amount'], 
					'payment_frequency' => $r['payment_frequency'], 
					'interest_frequency' => $r['interest_frequency'], 
					'interest_calculation_method' => $r['interest_calculation_method'], 
					'interest_rate' => $r['interest_rate'], 
					'paid_principal' => $r['paid_principal'], 
					'os_principal' => round($r['loan_amount'] - $r['paid_principal'], 2), 
					'paid_interest' => $r['paid_interest'], 
					'paid_ici' => $r['paid_ici'], 
					'paid_late_fee' => $r['paid_late_fee'], 
					'due_amount' => "<a href='$repayment_url'>$".number_format($r['due_amount'], 2, '.', '')."$asterix</a>", 
					'ps_other_fees' => $ps_other_fees, 
					'due_amount_raw' => $r['due_amount'], 
					'due_late_fee' => $r['due_late_fee'], 
					'due_late_interest' => $r['due_late_interest'], 
					'last_paid_amount' => $r['last_paid_amount'], 
					'last_paid_date' => showdate($r['last_paid_date'], get_option('date_display_format' , '%d-%m-%Y')), 
				
					'remarks' => $r['Remarks'], 
					'total_due_message' => $total_due_message, 
				
					'disbursement_id' => $r['disbursement_id'],
					'application_id' => $r['application_id'],  
					
					'deprecated' => '0', 

					'first_payment_date' => $r['first_payment_date'], 

					'giro_bank' => $r['giro_bank'], 
					'giro_batch_number' => $r['giro_batch_number'], 
					'giro_remarks' => $r['giro_remarks'], 
					'giro_account_number' => $r['giro_account_number'], 
					'giro_approval_date' => $r['giro_approval_date'], 
					'borrower_bank_account_number' => $r['borrower_bank_account_number'], 
					'dda_number' => $r['dda_number'], 
					'position' => $dcd['b1']['position_code'] ? $positions[ $dcd['b1']['position_code'] ] : ((!$r['position'])? $default_position_code: $r['position']), 
					'borrower_company' => $dcd['b1']['company'] ? $dcd['b1']['company'] : $r['borrower_company'], 
					'designation' => $dcd['b1']['designation'] ? $dcd['b1']['designation'] : $r['designation'], 
					'mlcb_last_os_principal' => $r['mlcb_last_os_principal'], 
					'mlcb_last_datetime_request' => $r['mlcb_last_datetime_request'], 
					'mlcb_last_no_of_loans' => $r['mlcb_last_no_of_loans'], 
					'call_date' => $r['call_date'],
					'vip' => $r['vip'],
					'vip_text' => $r['vip_text']
				);
				
				if($r['loan_status'] == "Active")
				{
					$totals[$r['due_date_label']]['active_loan_count']++;
					$totals[$r['due_date_label']]['active_loan_due_amount'] += $r['due_amount'];
				}
				
				$dues[$r['due_date_label']][] = $due;
				if($this->db->get_first("SELECT COUNT(*) FROM payment_due_report WHERE disbursement_id = '{$r['disbursement_id']}'") == 0)
				{
					if(!$this->db->insert("payment_due_report", $due))
						die($this->db->last_query()." - ".$this->db->error_message());
				}
				else
				{
					if(!$this->db->update_record("payment_due_report", $due, "disbursement_id = '{$r['disbursement_id']}'"))
						die($this->db->last_query()." - ".$this->db->error_message());
				}
				$totals[$r['due_date_label']]['loan_amount'] += $r['loan_amount'];
				$totals[$r['due_date_label']]['paid_principal'] += $r['paid_principal'];
				$totals[$r['due_date_label']]['paid_interest'] += $r['paid_interest'];
				$totals[$r['due_date_label']]['paid_late_fee'] += $r['paid_late_fee'];
				$totals[$r['due_date_label']]['due_amount'] += $r['due_amount'];
			}
		}
		$data['opening_date'] = $opening_date;
		$data['closing_date'] = $closing_date;
		$data['dues_count'] = $dues_count;
		$data['show_contact'] = $show_contact;
		$data['current_data'] = $current_data;
		$data['totals'] = $totals;
		$data['dues'] = $dues;
		$data['search_keyword'] = $keyword;
		$data['global_search_ajax'] = 1;
		
		return $this->load->view("payment_due/payment_due_results", $data, true);
	}
	
	function get_repayment_listing($disbursement_id, $dump = false)
	{
		$data['disbursement_id'] = $disbursement_id;
		$data['account_number'] = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");
		$data['past_repayments'] = get_all_repayments($disbursement_id);
		

		if(count($data['past_repayments']))
		{
			if($dump)
				$this->load->view("payment_due/payment_due_repayments", $data);
			else
				return $this->load->view("payment_due/payment_due_repayments", $data, true);
		}
	}
	
	function get_bdr_listing($disbursement_id, $dump = false)
	{
		$data['disbursement_id'] = $disbursement_id;
		$data['account_number'] = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");
		$data['past_repayments'] = get_all_bdr($disbursement_id);
		

		if(count($data['past_repayments']))
		{
			if($dump)
				$this->load->view("payment_due/payment_due_bdr", $data);
			else
				return $this->load->view("payment_due/payment_due_bdr", $data, true);
		}
	}
	
	function get_repayment_details($id)
	{
		$id = $this->db->mres($id);
		
		$sql = "SELECT * FROM repayments WHERE id = '$id'";
		$array = $this->db->get_rows($sql);
		//$array[0]['date'] = showdate($array[0]['date'], get_option('date_display_format' , '%d-%m-%Y'));
		$array[0]['date'] = date("d-m-Y", strtotime($array[0]['date']));
		
			
		die(json_encode($array));
	}
	
	function get_payment_schedule_listing($disbursement_id, $dump = false)
	{
		$data['disbursement_id'] = $disbursement_id;
		$data['past_payment_schedule'] = get_all_ps($disbursement_id);
	
		if(count($data['past_payment_schedule']))
		{
			$data['paid_principal'] = $this->db->get_first("SELECT SUM(principal) FROM repayments WHERE disbursement_id = '$disbursement_id' AND cheque_dishonour != '1' AND deleted = 0");
			$data['paid_interest'] = $this->db->get_first("SELECT SUM(r.interest-IF(r.compound_interest > 0 AND r.compound_interest <= r.interest AND d.date >= '2015-10-01', r.compound_interest, 0)) FROM repayments r LEFT JOIN disbursements d ON r.disbursement_id = d.id WHERE r.disbursement_id = '$disbursement_id' AND cheque_dishonour != '1' AND r.deleted = 0");
			
			if($dump)
				$this->load->view("payment_due/payment_due_payment_schedule", $data);
			else
				return $this->load->view("payment_due/payment_due_payment_schedule", $data, true);
		}
	}
	function get_followup_listing($disbursement_id, $dump = false)
	{
		$cache_file = HOMEPATH . '/tmp/' . $disbursement_id . '_followups';
		if(file_exists($cache_file) && $this->enable_cache)
		{
			$content = file_get_contents($cache_file);
			if($dump)
				echo $content;
			else
				return $content;
		}
		else
		{
			$data['disbursement_id'] = $disbursement_id;
		
			$disbursement_id = $this->db->mres($disbursement_id);
			$data['account_number'] = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$disbursement_id'");
		
			$data['total_followups'] = $this->db->get_first("SELECT COUNT(*) FROM calls WHERE disbursement_id = '$disbursement_id' AND deleted = 0");

			$sql = "SELECT c.id, c.date, next_call_date, remarks, vu.first_name as creator FROM calls c LEFT JOIN vt_users vu ON c.created_by = vu.id WHERE c.disbursement_id = '$disbursement_id' AND c.deleted = 0 ORDER BY c.date DESC, c.id DESC LIMIT 10";
			$data['past_followups'] = $this->db->get_rows($sql);
			if(count($data['past_followups']))
			{
				if(!get_option('reverse_cmr_followup_sorting'))
					$data['past_followups'] = array_reverse($data['past_followups']);
				
				$content = $this->load->view("payment_due/payment_due_followups", $data, true);
				
				if(is_writable(HOMEPATH."/tmp") && $this->enable_cache)
				{
					$fh = fopen($cache_file, 'w') or die("can't open file");
					$cache_data = "\n <!-- c -->\n" . $content;
					fwrite($fh, $cache_data);
					fclose($fh);
				}
				
				if($dump)
					echo $content;
				else
					return $content;
			}
		}
	}
	
	function get_followup_details($id)
	{
		$id = $this->db->mres($id);
		
		$sql = "SELECT id, date, next_call_date, remarks FROM calls WHERE id = '$id' AND deleted = 0";
		$array = $this->db->get_rows($sql);
		$array[0]['date'] = showdate($array[0]['date'], get_option('date_display_format' , '%d-%m-%Y'));
		$array[0]['next_call_date'] = showdate($array[0]['next_call_date'], get_option('date_display_format' , '%d-%m-%Y'));
		
		die(json_encode($array));
	}

	function get_loan_remarks($id)
	{
		$id = $this->db->mres($id);
		
		$sql = "SELECT remarks FROM disbursements WHERE id = '$id'";
		$array = $this->db->get_rows($sql);
		
		die(json_encode($array));
	}

	function edit_loan_remarks()
	{
		if(P('submit') == "Submit")
		{
			$remarks_data = array(
				'remarks' => P("remarks"), 
			);

			$disbursement_id = $this->db->mres(P("disbursement_id"));
			
			if(!$this->db->update_record("disbursements", $remarks_data, "id='$disbursement_id'"))
				$errors[] = "Could not edit disbursement entry - ".$this->db->last_query()." - ".$this->db->error_message();
			else
				update_payment_due($disbursement_id);

			if(count($errors)) $return = "<p class=\"red\">".implode("<br />", $errors)."</p>";
			else $return = "<p class=\"green\">Loan Remarks Edited Successfully.</p>";
			die($return);
		}
	}

	function get_borrower_remarks($id)
	{
		$id = $this->db->mres($id);
		
		$sql = "SELECT borrower_remarks FROM borrowers WHERE id = '$id'";
		$array = $this->db->get_rows($sql);
		
		die(json_encode($array));
	}
	function edit_borrower_remarks()
	{
		if(P('submit') == "Submit")
		{
			$remarks_data = array(
				'borrower_remarks' => P("remarks"), 
			);

			$borrower_id = $this->db->mres(P("borrower_id"));
			$disbursement_id = $this->db->mres(P("disbursement_id"));
			
			if(!$this->db->update_record("borrowers", $remarks_data, "id='$borrower_id'"))
				$errors[] = "Could not edit borrower remarks - ".$this->db->last_query()." - ".$this->db->error_message();
			else
				update_payment_due($disbursement_id);

			if(count($errors)) $return = "<p class=\"red\">".implode("<br />", $errors)."</p>";
			else $return = "<p class=\"green\">Customer Remarks Edited Successfully.</p>";
			die($return);
		}
	}
	
	/*
	date: 2015-12-07
	author: Ryan
	use: to get giro details displayed in CMR.
	function: get_giro_details
	*/
	function get_giro_details($id)
	{
		die(json_encode(array("error" => "Giro feature removed from system.")));
	}
	
	/*
	date: 2015-12-07
	author: Ryan
	use: to edit giro details displayed in CMR.
	function: edit_giro_details
	*/
	function edit_giro_details()
	{
		die("<p class=\"red\">Giro feature removed from system.</p>");
	}
	
	function edit_followup()
	{
		if(P('submit') == "Submit")
		{
			$followup_data = array(
				'date' => P("date"),
				'next_call_date' => P("next_call_date"),  
				'remarks' => P("remarks"), 
			);
			
			if(!$followup_data['date'])
				$errors[] = "Date Required";
			if(!$followup_data['next_call_date'])
				$errors[] = "Next Call Date Required";
			
			if(!count($errors))
			{
				$followup_id = $this->db->mres(P("followup_id"));
				$disbursement_id = $this->db->get_first("SELECT disbursement_id FROM calls WHERE id = '$followup_id' AND deleted = 0");
				$followup_data['date'] = iso_date($followup_data['date'] , get_option('date_input_format' , '%d-%m-%Y'));
				$followup_data['next_call_date'] = iso_date($followup_data['next_call_date'] , get_option('date_input_format' , '%d-%m-%Y'));
				
				if(!$this->db->update_record("calls", $followup_data, "id='$followup_id'"))
					$errors[] = "Could not edit followup entry - ".$this->db->last_query()." - ".$this->db->error_message();
				else
					update_payment_due($disbursement_id);
			}
			if(count($errors)) $return = "<p class=\"red\">".implode("<br />", $errors)."</p>";
			else $return = "<p class=\"green\">Followup Edited Successfully.</p>";
			die($return);
		}
	}
	
	function delete_followup($id)
	{
		$id = $this->db->mres($id);
		// if($this->db->query("DELETE FROM calls WHERE id = '$id'"))
		if($this->db->query("UPDATE calls SET deleted = 1 WHERE id = '$id'"))
		{
			$disbursement_id = $this->db->get_first("SELECT disbursement_id FROM calls WHERE id = '$followup_id'");
			update_payment_due($disbursement_id);
			die("success");
		}
	}
	
	function get_loan_listing($disbursement_id)
	{
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";

		$disbursement_id = $this->db->mres($disbursement_id);
		$borrower_id = $this->db->get_first("SELECT ap.borrower_id FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE d.id = '$disbursement_id'");
	
		$sql = 
		"SELECT d.id, d.date, d.account_number, d.amount, d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND deleted = 0) as os_principal, CASE status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END as status, (SELECT IFNULL(SUM(r.amount), 0) FROM repayments r WHERE disbursement_id = d.id AND cheque_dishonour != 1 AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND r.deleted = 0) - d.amount as profit 

		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		WHERE ap.borrower_id = '$borrower_id' AND d.id != '$disbursement_id' $ro_where AND ap.deleted = 0 
		";
		$data['loans'] = $this->db->get_rows($sql);
		$data['disbursement_id'] = $disbursement_id;
		if(count($data['loans']))
		{
			$content = $this->load->view("payment_due/payment_due_loans", $data, true);
			return $content;
		}
	}
	
	function delete_repayment($id)
	{
		$id = $this->db->mres($id);
		$disbursement_id = $this->db->get_first("SELECT disbursement_id FROM repayments WHERE id = '$id'");
		$repayment_principal = $this->db->get_first("SELECT principal FROM repayments WHERE id = '$id'");
		
		if(get_option('enable_mlcb_integration'))
		{
			/* (2016-02-15)Ryan: do mlcb reverse submit */
			$o = $this->load->controller('repayment');
			// $mlcb_submit_message = $o->submit_to_mlcb($id, true, false); /* repayment_id, negative, dont_goback */
			$o->submit_to_mlcb($id, true, false, false); /* repayment_id, negative, dont_goback */
			/* $mlcb_submit_message = ($mlcb_submit_message)? $mlcb_submit_message: '';
			$mlcb_message = '<ul class="message_info"><li>'.$mlcb_submit_message.'</li></ul>';
			if(!$o->submitted_to_mlcb && false) { // added false to temporarily prevent breaking of delete process if mlcb submission is not successful
				echo json_encode( array('message'=>$mlcb_message, 'data'=>'Error on MLCB submission.') );
				die();
			} */
		}
		
		$return_message = '';
		// if($this->db->query("DELETE FROM repayments WHERE id = '$id'"))
		if($this->db->update_record('repayments', array('deleted' => '1'), "id = '$id'"))
		{
			update_payment_due($disbursement_id);
			
			// if($this->db->query("DELETE FROM vouchers WHERE reference_number = '$id' AND pay_type='R'"))
			if($this->db->query("UPDATE vouchers SET deleted = 1 WHERE reference_number = '$id' AND pay_type='R'"))
			{
				#Reset outstanding principals
				set_outstanding_principals($disbursement_id);
				
				//rest schedule loan interest adjustment
				if($this->db->get_first("SELECT icm.name FROM disbursements d LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id WHERE d.id = '$disbursement_id'") == "Rest Schedule" && $repayment_principal > 0.00 && !get_option('disable_rs_loan_principal_adjustment_on_repayment'))
				{
					adjust_rs_installments("", $disbursement_id);
				}
			
				$return_message .= "success. ";
			}
			else
			{
				$return_message .= "Could not delete voucher entry for repayment #$id. ";
			}
			
			$loan_status = $this->db->get_first("SELECT status FROM disbursements WHERE id = '$disbursement_id'");
			if($loan_status == "1" || $loan_status == "2")
			{
				if($this->db->query("UPDATE disbursements d SET d.status = '0' WHERE d.id = '$disbursement_id'"))
				{
					$return_message .= "Loan re-opened. ";
				}
				else
				{
					$return_message .= "Failed to re-open loan. ";
				}
			}
		}
		else
		{
			$return_message .= "failed - ".$this->db->last_query();
		}
		if(get_option('enable_rebate')){
			$did = $this->db->get_first("SELECT disbursement_id FROM repayments WHERE id = '$id'");
			$account_number = $this->db->get_first("SELECT account_number FROM disbursements WHERE id = '$did'");
			$this->db->query("UPDATE disbursements SET rebate_applicable_12l = '0', rebate_applied_12l='0' WHERE id = '$did'");
			//$this->db->query("UPDATE vouchers SET is_12l_rebate = '0', deleted='1' WHERE account_number = '$account_number'");
			$this->db->query("UPDATE vouchers SET is_12l_rebate = '0', deleted='1' WHERE account_number = '$account_number' and is_12l_rebate='1' ");
		}
		
		if(get_option('enable_mlcb_integration') && $mlcb_submit_message) 
			echo json_encode( array('message'=>$mlcb_message, 'data'=>$return_message) );
		else
			echo $return_message;
		
		die();
	}

	function declare_blacklist()
	{
		$borrower_id = $this->db->mres(P('blacklist_borrower_id'));
		$blacklist_reason_id = $this->db->mres(P('blacklist_reason_id'));
		$today = date("Y-m-d");

		if($this->db->get_first("SELECT blacklisted FROM borrowers WHERE id = '$borrower_id'") == "1")
		{
			$sql = "UPDATE borrowers SET blacklist_reason_id = '$blacklist_reason_id' WHERE id = '$borrower_id'";
			if($this->db->query($sql))
			{
				die("Blacklist reason changed.");
			}
		}

		$sql = "UPDATE borrowers SET blacklisted = '1', blacklist_reason_id = '$blacklist_reason_id', blacklist_date = '$today' WHERE id = '$borrower_id'";
		if($this->db->query($sql))
		{
			die("Success. Blacklist date = $today");
		}
	}

	function save_record_of_location()
	{
		if(P('submit') == "Submit")
		{
			$disbursement_id = P("disbursement_id");
			$application_id = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '$disbursement_id'");
			$record_of_location = P("record_of_location");
			$account_number = P("account_number");

			$sql = "UPDATE applications SET record_of_location = '$record_of_location' WHERE id = '$application_id'";
			if($this->db->query($sql))
			{
				die("<p class=\"green\">Success. Record of Location $record_of_location updated for Account $account_number.</p>");
			}
		}
	}

	function make_borrower_vip()
	{
		$borrower_id = $this->db->mres(P('vip_borrower_id'));
		$borrower_name = $this->db->mres(P('vip_borrower_name'));
		$vip = $this->db->mres(P('radio_vip'));

		$sql = "UPDATE borrowers SET vip = '$vip' WHERE id = '$borrower_id'";
		if($this->db->query($sql))
		{
			if($vip == 'Yes')
				die("<p class=\"green\">Success. Customer $borrower_name have been added to VIP.");
			else if($vip == 'No')
				die("<p class=\"orange\">Success. Customer $borrower_name have been removed from VIP.");
		}
	}

	function overdue_report($type)
	{
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";

		//13th july 2017 - PP - added a caluse to include daily loans whose last paid date is more than a day ago. Beacuse daily loans keep appearing in the current date due section in CMR instead of overdues.
		
		if($type == "overdues" ){
		//	$sql = "SELECT * FROM payment_due_report pdr LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE (due_date_label = 'Search' OR due_date_label = 'Followups' OR due_date_label = 'OverDue' OR (payment_frequency = 'daily' AND DATEDIFF(due_date_raw, IF(STR_TO_DATE(last_paid_date, '%d-%m-%Y') = '0000-00-00', first_payment_date, STR_TO_DATE(last_paid_date, '%d-%m-%Y'))) > 1)) AND blacklisted = '0' AND loan_status = 'Active' AND (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where";  
			// Not to show bad debt closed loans changes done on 05-08-2019
			$sql = "SELECT pdr.*, pdr.account_number as account_number FROM payment_due_report pdr LEFT JOIN disbursements d ON pdr.disbursement_id = d.id LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE (due_date_label = 'Search' OR due_date_label = 'Followups' OR due_date_label = 'OverDue' OR (payment_frequency = 'daily' AND DATEDIFF(due_date_raw, IF(STR_TO_DATE(last_paid_date, '%d-%m-%Y') = '0000-00-00', pdr.first_payment_date, STR_TO_DATE(last_paid_date, '%d-%m-%Y'))) > 1)) AND blacklisted = '0' AND d.status = '0' AND (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where ORDER BY d.account_number";
		
		}else{
			$sql = "SELECT * FROM payment_due_report pdr LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE (due_date_label = 'OverDue' OR (payment_frequency = 'daily' AND DATEDIFF(due_date_raw, IF(STR_TO_DATE(last_paid_date, '%d-%m-%Y') = '0000-00-00', first_payment_date, STR_TO_DATE(last_paid_date, '%d-%m-%Y'))) > 1)) AND blacklisted = '0' AND loan_status = 'Active' AND (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where";  
		
		}
		// die($sql);
		
		/*
			Overdue without followup (including blacklisted loans)
			25-05-2017
		*/
		if($type == "overdues_without_followup_including_blacklisted" ){
			$data['title'] = "Overdue without followup (including blacklisted loans)";
			$sql = "SELECT pdr.*, b.address1, b.address2 FROM payment_due_report pdr LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id LEFT JOIN borrowers b on pdr.borrower_id = b.id WHERE due_date_label = 'OverDue' and (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where";
		}
		if(G('include_bad_debt')=='include_bad_debt' && G('include_black_listed')=='include_black_listed'){
			//$sql = "SELECT * FROM payment_due_report pdr LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE (due_date_label = 'Search' OR due_date_label = 'Followups' OR due_date_label = 'OverDue' OR (payment_frequency = 'daily' AND DATEDIFF(due_date_raw, IF(STR_TO_DATE(last_paid_date, '%d-%m-%Y') = '0000-00-00', first_payment_date, STR_TO_DATE(last_paid_date, '%d-%m-%Y'))) > 1)) AND (loan_status = 'Active' OR loan_status = 'Bad Debt') AND (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where";
			$sql = "SELECT * FROM payment_due_report pdr LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE (due_date_label = 'Search' OR due_date_label = 'Followups' OR due_date_label = 'OverDue' OR (payment_frequency = 'daily' AND DATEDIFF(due_date_raw, IF(STR_TO_DATE(last_paid_date, '%d-%m-%Y') = '0000-00-00', first_payment_date, STR_TO_DATE(last_paid_date, '%d-%m-%Y'))) > 1)) AND  (loan_status = 'Active' OR loan_status = 'Bad Debt') AND (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where";  
			
		
		}else if(G('include_black_listed')=='include_black_listed'){
			//$sql = "SELECT * FROM payment_due_report pdr LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE (due_date_label = 'Search' OR due_date_label = 'Followups' OR due_date_label = 'OverDue' OR (payment_frequency = 'daily' AND DATEDIFF(due_date_raw, IF(STR_TO_DATE(last_paid_date, '%d-%m-%Y') = '0000-00-00', first_payment_date, STR_TO_DATE(last_paid_date, '%d-%m-%Y'))) > 1))  AND loan_status = 'Active' AND (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where";  
			$sql = "SELECT * FROM payment_due_report pdr LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE (due_date_label = 'Search' OR due_date_label = 'Followups' OR due_date_label = 'OverDue' OR (payment_frequency = 'daily' AND DATEDIFF(due_date_raw, IF(STR_TO_DATE(last_paid_date, '%d-%m-%Y') = '0000-00-00', first_payment_date, STR_TO_DATE(last_paid_date, '%d-%m-%Y'))) > 1)) AND loan_status = 'Active' AND (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where";  
		
		}else if(G('include_bad_debt')=='include_bad_debt'){
			//$sql = "SELECT * FROM payment_due_report pdr LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE (due_date_label = 'OverDue' OR (payment_frequency = 'daily' AND DATEDIFF(due_date_raw, IF(STR_TO_DATE(last_paid_date, '%d-%m-%Y') = '0000-00-00', first_payment_date, STR_TO_DATE(last_paid_date, '%d-%m-%Y'))) > 1)) AND blacklisted = '0' AND (loan_status = 'Active' OR loan_status = 'Bad Debt') AND (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where";  

			//$sql = "SELECT * FROM payment_due_report pdr LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE (due_date_label = 'Search' OR due_date_label = 'Followups' OR due_date_label = 'OverDue' OR (payment_frequency = 'daily' AND DATEDIFF(due_date_raw, IF(STR_TO_DATE(last_paid_date, '%d-%m-%Y') = '0000-00-00', first_payment_date, STR_TO_DATE(last_paid_date, '%d-%m-%Y'))) > 1)) AND blacklisted = '0' AND (loan_status = 'Active' OR loan_status = 'Bad Debt') AND (vu.is_enabled = '1' OR pdr.agent_id = 0) $ro_where";  
			// Not to show bad debt closed loans changes done on 05-08-2019
			$sql = "SELECT pdr.*, pdr.account_number as account_number FROM payment_due_report pdr LEFT JOIN disbursements d ON pdr.disbursement_id = d.id LEFT JOIN repayments_bdr rbdr ON d.id = rbdr.disbursement_id LEFT JOIN vt_users vu on pdr.vt_user_id = vu.id WHERE (due_date_label = 'Search' OR due_date_label = 'Followups' OR due_date_label = 'OverDue' OR (payment_frequency = 'daily' AND DATEDIFF(due_date_raw, IF(STR_TO_DATE(last_paid_date, '%d-%m-%Y') = '0000-00-00', pdr.first_payment_date, STR_TO_DATE(last_paid_date, '%d-%m-%Y'))) > 1)) AND blacklisted = '0' AND (d.status = '0' OR rbdr.status=0) AND (vu.is_enabled = '1' OR pdr.agent_id = 0) GROUP BY d.account_number $ro_where";
		}
		$data['show_filter']=0;
		$data['include_black_listed']=G('include_black_listed');
		$data['include_bad_debt']=G('include_bad_debt');
		if($type == "overdues")
		{
			$data['show_filter']=1;
			$data['title'] = "Overdues";
		}
		if($type == "overdues14")
		{
			$data['title'] = "Overdues";
			$sql .= "AND due_date_raw < DATE( DATE_SUB( NOW() , INTERVAL 14 DAY ) )";
		}
		else if($type == "overdues_without_followup" || $type == "overdues_without_followup_including_blacklisted" ) //added 2nd condition on 25 May 2017 to include backlissted
		{
			$data['title'] = "Overdues without followup";
			$curdate = date("Y-m-d");
			if(get_option("hide_overdue_withoutfollowup_if_due_is_less_than_1")){
				$sql .= "AND due_amount_raw >= 1 AND followup_date_raw < '$curdate'";
			}else{
				$sql .= "AND followup_date_raw < '$curdate'";
			}
			
			
		}
		else if($type == "overdues_without_any_payment")
		{
			$data['title'] = "Overdues without any repayments";
			$sql .= "AND last_paid_date = ''";
		}
		//print $sql;die();
		$o = $this->load->controller("repayment");
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
					$repayment_calculation = $o->calculate_repayment($r['application_id'], date('Y-m-d'));
					$repayment_calculation = json_decode($repayment_calculation);
					//$r['due_late_fee'] = $repayment_calculation->late_fee;
					//$r['due_late_interest'] = $repayment_calculation->late_interest;
					$r['due_compound_interest'] = $repayment_calculation->compound_interest;
				
				$dues[$r['due_date_label']][] = array(
					'account_number' => $r['account_number'], 
					'account_number_raw' => $r['account_number_raw'], 
					'borrower' => $r['borrower'], 
					'due_date' => $r['due_date'], 
					'due_amount_raw' => $r['due_amount_raw'], 
					'agent' => $r['agent'], 
					'contact_number' => $r['contact_number'], 
					'followup_remarks' => $r['followup_remarks'], 
					'due_amount' => $r['due_amount'], 
					'due_compound_interest' => $r['due_compound_interest'], 
					'loan_status' => $r['loan_status'],
					'blacklist_reason' => $r['blacklist_reason'], 
					'followup_date' => $r['followup_date'], 
					'borrower_uid' => $r['borrower_uid'], 
					'mailing_address' => $r['address1'], 
					'business_address' => $r['address2'], 
					
				);
			}
		}
		if($type == "overdues_without_followup_including_blacklisted" ){
			$data['title'] = "Overdue without followup (including blacklisted loans)";
		}
		
		$data['type'] = $type;
		$data['dues'] = $dues;
		if(isset($_GET['format']) && $_GET['format']=='excel')
		{
			$this->download_excel($data, $type);
		}
		else
		{
			$this->load->view("payment_due/overdues_without_followup", $data);	
		}
		
	}
	function download_excel($data, $type)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');

		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');

		$excel = new PHPExcel();
		$sheet = $excel->getActiveSheet();

		$sheet->setCellValue("B2", "S No.");
		$sheet->setCellValue("C2", "Due Date");
		$sheet->setCellValue("D2", "Agent");
		$sheet->setCellValue("E2", "Account No");
		$sheet->setCellValue("F2", "Customer");
		$sheet->setCellValue("G2", "NRIC");
		$sheet->setCellValue("H2", "Due Amount");
		$sheet->setCellValue("I2", "Loan status");
		if($type == "overdues_without_followup_including_blacklisted" || !empty($data['include_black_listed']) ) {
			$sheet->setCellValue("J2", "Blacklist Reason");
			$sheet->setCellValue("K2", "Followup Date");
			$sheet->setCellValue("L2", "Followup Remarks");
			$sheet->setCellValue("M2", "Mail Address");
			$sheet->getColumnDimension("M")->setAutoSize(true);
			$sheet->getStyle("M")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
			$sheet->setCellValue("N2", "Business Address");
			$sheet->getColumnDimension("N")->setAutoSize(true);
			$sheet->getStyle("N")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		}
		else {
			$sheet->setCellValue("J2", "Followup Date");
			$sheet->setCellValue("K2", "Followup Remarks");
			$sheet->setCellValue("L2", "Mail Address");
			$sheet->getColumnDimension("L")->setAutoSize(true);
			$sheet->getStyle("L")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
			$sheet->setCellValue("M2", "Business Address");
			$sheet->getColumnDimension("M")->setAutoSize(true);
			$sheet->getStyle("M")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		}

		$sheet->setCellValue("A1", $data['title']);

		$counter = 3;
		//print_r($data['dues']);
		//die();
		foreach($data['dues'] as $date_label=>$entries)
		{
			//echo $date_label."<br />";
			//$sheet->setCellValue("A$counter", $date_label);
			//$sheet->getStyle("A$counter")->getFont()->setBold(true);
			foreach($entries as $r)
			{
				$sheet->setCellValue("B$counter", $counter-2);
				$sheet->setCellValue("C$counter", date('Y-m-d',strtotime($r['due_date'])));
				$sheet->setCellValue("D$counter", $r['agent']);
				$sheet->setCellValue("E$counter", $r['account_number_raw']);
				$sheet->setCellValue("F$counter", $r['borrower']);
				$sheet->setCellValue("G$counter", $r['borrower_uid']);
				$sheet->setCellValue("H$counter", $r['due_amount_raw']);
				$sheet->setCellValue("I$counter", $r['loan_status']);
				if($type == "overdues_without_followup_including_blacklisted" || !empty($data['include_black_listed']) ) {
					$sheet->setCellValue("J$counter", $r['blacklist_reason']);
					$sheet->setCellValue("K$counter", $r['followup_date']);
					$sheet->setCellValue("L$counter", $r['followup_remarks']);
					$sheet->setCellValue("M$counter", $r['mailing_address']);
					$sheet->setCellValue("N$counter", $r['business_address']);
				}
				else {
					$sheet->setCellValue("J$counter", $r['followup_date']);
					$sheet->setCellValue("K$counter", $r['followup_remarks']);
					$sheet->setCellValue("L$counter", $r['mailing_address']);
					$sheet->setCellValue("M$counter", $r['business_address']);
				}
				$counter++;
			}
		}
		$sheet->mergeCells("A1:E1");

		$sheet->getStyle("A1:AZ$counter")->getFont()->setSize(10);
		$sheet->getStyle("A1:AZ1")->getFont()->getColor()->setARGB('FF466B9E');
		$sheet->getStyle("A1:AZ2")->getFont()->setBold(true);
		$sheet->getStyle("A$counter:AZ$counter")->getFont()->setBold(true);

		$sheet->getStyle("J3:J$counter")->getNumberFormat()->setFormatCode('dd-mmm-yyyy');
		$sheet->getStyle("C3:C$counter")->getNumberFormat()->setFormatCode('dd-mmm-yyyy');

		//auto resize all cols
		foreach(array('A','B','C','D','E','F','G','H','I','J','K') as $col) {
			$sheet->getColumnDimension($col)->setAutoSize(true);
		}

		$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$write_path = "files/overdues.xls";
		$writer->save($write_path);

		$file = $write_path;

		if (file_exists($file)) {
			header('Content-Description: File Transfer');
			header('Content-Type: application/octet-stream');
			header('Content-Disposition: attachment; filename='.basename($file));
			header('Content-Transfer-Encoding: binary');
			header('Expires: 0');
			header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
			header('Pragma: public');
			header('Content-Length: ' . filesize($file));
			ob_clean();
			flush();
			readfile($file);
			exit;
		}
		else
		{
			die("CMR: $file doesn't exist");
		}
	}

	function demand_letter_loan_amount_only()
	{
		if(P('submit') == "Submit")
		{
			$demand_letter_data = array(
				'date' => P("date"),
				'application_id' => P("application_id"),  
				'borrower_address' => P("borrower_address"), 
				'type' => P("type"), 
			);
			$application_id = P("application_id");
			
			if(!$demand_letter_data['date'])
				$errors[] = "Date Required.";
			if(!$demand_letter_data['application_id'])
				$errors[] = "Loan Application not defined.";
			if(!$demand_letter_data['borrower_address'])
				$errors[] = "Customer Address type Required.";
			if(!$demand_letter_data['type'])
				$errors[] = "Type Required.";
			
			$success = 0;
			if(!count($errors))
			{
				$id = 0;
				$demand_letter_data['date'] = iso_date($demand_letter_data['date'] , get_option('date_input_format' , '%d-%m-%Y'));
				if(!$this->db->insert("demand_letters", $demand_letter_data))
					$errors[] = "Could not save demand letter entry - ".$this->db->last_query()." - ".$this->db->error_message();
				else 
				{
					$id = $this->db->get_last_insert_id();
					if(get_option('enable_audit_log') == 1) 
						Audit_info::add('last_insert_id' , $id);
				}
			}
			$loan_status = $this->db->get_first("SELECT status FROM disbursements WHERE application_id = '$application_id'");
			$bad_debt_loan_status = $this->db->get_first("SELECT status FROM repayments_bdr WHERE application_id = '$application_id' ORDER BY id DESC LIMIT 1");
			if($loan_status == 1 || $bad_debt_loan_status==1 )
			{
				$errors[] = "Demand Letter can't be added for Closed Loan.";
			}

			if(count($errors)) 
				$return = "<p class=\"red\">".implode("<br />", $errors)."</p>";
			else 
			{
				$success = 1;
				$url = site_url("demand_letter/print_pdf/$id/loan_amount_only");
				$link = "<a href='$url' target='_blank'>Demand Letter PDF (Loan Amount Only)</a>";
				$return = "<p class=\"green\">Demand Letter saved.<br />$link</p>";
			}
			die(json_encode( array('success'=>$success, 'message'=>$return) ));
		}
	}

	function get_due_for_discharge_letter($id)
	{
		$sql = "SELECT CASE d.status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END as loan_status FROM disbursements d WHERE id = '$id'";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$loan_status = $r['loan_status'];
			}
		}
		echo $loan_status;
	}
	function calculator_schedule($disbursement_id,$paid_principal=false,$paid_interest=false){
		$data['disbursement_id'] = $disbursement_id;
		$data['past_payment_schedule'] = get_all_ps($disbursement_id);
		if(count($data['past_payment_schedule']))
		{
			if(!$paid_principal)
			$data['paid_principal'] = $this->db->get_first("SELECT SUM(principal) FROM repayments WHERE disbursement_id = '$disbursement_id' AND cheque_dishonour != '1' AND deleted = 0");
			else{
				$data['paid_principal'] = $paid_principal;
			}
			if(!$paid_interest)
			$data['paid_interest'] = $this->db->get_first("SELECT SUM(r.interest-IF(r.compound_interest > 0 AND r.compound_interest <= r.interest AND d.date >= '2015-10-01', r.compound_interest, 0)) FROM repayments r LEFT JOIN disbursements d ON r.disbursement_id = d.id WHERE r.disbursement_id = '$disbursement_id' AND cheque_dishonour != '1' AND r.deleted = 0");
			else{
				$data['paid_interest'] = $paid_interest;
			}
			$this->load->view("payment_due/payment_due_calander_schedule", $data);
		}
			
	}

	function insert_cmr_row_hide($ac)
	{
		$cdate = date('Y-m-d');
		
			$arr = explode(',',$ac);
			for ($i=0; $i <count($arr); $i++) {
				$nac = str_replace("~","/",$arr[$i]);
				$this->db->query("insert into cmr_hide_rows(account_number,cdate) values('$nac','$cdate');");
			}
			
		//flash_message('info', 'Rows hidden successfully');
		goback();
		//redirect("index.php/payment_due/cache_payment_due");
	}
	function cmr_row_show($ac)
	{
			$arr = explode(',',$ac);
			for ($i=0; $i <count($arr); $i++) {
				$nac = str_replace("~","/",$arr[$i]);
				$this->db->query("delete from cmr_hide_rows where account_number='$nac'");
			}
			goback();
	}

	function get_hidden_loans(){
		$cdate = date('Y-m-d');
		$sql = "SELECT account_number FROM cmr_hide_rows where cdate='$cdate'";
		$res = $this->db->get_rows($sql);
		$str = '<b>S.No.	Account No.</b><br>';
		$i=1;
		foreach ($res as $key => $value) {
			//$site_url/disbursement/detailed_view/603
			$str .= "$i&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$value['account_number']."<br>";
			$i++;
		}
		die($str);
		//echo $str;die();
		//return $str;		
	}

	function getSmsText($name) {

		$sql = "SELECT text FROM sms_templates where name='".$name."'";
		//print_r($sql);
		$res = $this->db->get_rows($sql);

		$str = '';
		foreach ($res as $key => $value) {
			$str = $value['text'];
		}
		die($str);
	}

	function getSmsTemplates() {
		
		
		$sql = "SELECT Name FROM sms_templates";
		$res = $this->db->get_rows($sql);

		$str = '';
		foreach ($res as $key => $value) {
			$str .= "<option value='".$value['Name']. "' >" .$value['Name'] . "</option>";
		}
		die($str);
	}

}