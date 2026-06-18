<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	sms_payment_due Module
	
*/
class sms_payment_due extends form
{
	function __construct()
	{
		parent::form('disbursements');
		
		define('AJAX', false);
		
		$closing_date = iso_date($_GET['date'] , get_option('date_input_format' , '%d-%m-%Y'));
		$this->bulk_action['send_sms'] = array(
			'label' => 'Send SMS' ,
			'form' => array(
				'date' => array( 'type'=>'date' ),
				'time' => array('type' => 'easytime'),
				'due_date' => array('default' => $closing_date, 'readonly' => true), 
			), 
		);
		
		$view_fields = array( 
							//'id' => array('class' => 'auto'), 
							"due_date" => array('type' => 'date', 'class'=>'auto'), 
							"account_number" => array('class'=>'auto', 'link' => 'disbursement/detailed_view/{id}'),
							"borrower" => array('link' => 'borrower/detailed_view/{bid}'), 
							"hand_phone" => array('class'=>'auto'), 
							"installment_amount" => array('type' => 'currency', 'class'=>'auto'), 
							"due_principal" => array('type' => 'currency', 'label' => 'Due Principal', 'class'=>'auto'), 
							"due_interest" => array('type' => 'currency', 'label' => 'Due Interest', 'class'=>'auto'), 
							"due_amount" => array('type' => 'currency', 'label' => 'Due Amount', 'class'=>'auto'), 
							'sms_subscription' => array('type' => 'boolean', 'class' => 'auto'), 
							//"paid_principal", 
							//"paid_interest", 
							//"paid_amount", 
							//"paid_late_fee", 
							//"psprincipal", 
							//"psamount", 
							//"overpaid_interest", 
							//"last_paid_amount", 
							//"last_paid_date", 
							//"followup_date", 
							);
		$this->set_view_fields($view_fields);
		
		$this->prepare_view_code($closing_date);
	}
	
	function send_sms()
	{
		$time_scheduled = iso_date(P('date'), get_option('date_input_format' , '%d-%m-%Y'))." ".P('time');
		$template_id = $this->db->get_first("SELECT id FROM sms_templates WHERE name = 'payment due'");
		$message_template = $this->db->mres($this->db->get_first("SELECT text FROM sms_templates WHERE id = '$template_id'"));
		$closing_date = $this->db->mres(P('due_date'));
		$this->prepare_view_code($closing_date);
		
		$company = get_option('lender_name');
		
		$scheduled = 0;
		$failed = 0;
		foreach($_POST['id'] as $id)
		{
			$sql = "SELECT b.name as borrower, b.id, b.hand_phone FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.id = '$id' AND sms_subscription = '1'";
			$result = $this->db->query($sql);
			if(mysqli_num_rows($result) == 1)
			{
				$r = mysqli_fetch_assoc($result);
				//$real_message = preg_replace("{borrower}, "$this->rset[$r['']]""$r['message']);
				
				$p = $this->get_by_id($id);
				$search = array("{borrower}", "{installment_amount}", "{due_date}", "{company}", "{account_number}");
				$replace = array($r['borrower'], $p['installment_amount'], showdate($p['due_date'], get_option('date_display_format' , '%d-%m-%Y')), $company, $p['account_number']);
				$message = str_replace($search, $replace, $message_template);
				
				$borrower_id = $this->db->mres($r['id']);
				$number = $this->db->mres($r['hand_phone']);
				
				$sql = "INSERT INTO vt_sms_log(number, time_scheduled, message, category, reference) VALUES('$number', '$time_scheduled', '$message', 'payment_due', '$id')";
				if($this->db->query($sql)) $scheduled++;
				else $failed++;
			}
		}
		if($scheduled) flash_message("success", "SMS scheduled for $scheduled entries successfully.");
		if($failed) flash_message("error", "SMS scheduling failed for $failed entries.");
		goback();
	}
	
	function prepare_view_code($date)
	{
		$opening_date = $closing_date = $date;
		$date_clause = "AND due_date >= '$opening_date'";
		$followup_clause = "AND followup_date >= '$opening_date'";
		$blacklisted_clause = "AND b.blacklisted = '0'";
		
		$this->view_code = array(
			'select' => array(
				'd.*',
				
				"bid" => "b.id", "borrower" => "b.name", "home_phone"=>"b.home_phone", "hand_phone" => "b.hand_phone", 'sms_subscription' => 'b.sms_subscription', 
				
				"installment_amount" => "(SELECT principal+interest FROM payment_schedule WHERE disbursement_id = d.id AND deleted = 0 AND date <= '$closing_date' LIMIT 1)", 
				"paid_principal" => "IFNULL(SUM(r.principal), 0)", 
				"paid_interest" => "IFNULL(SUM(r.interest), 0)", 
				"paid_amount" => "IF(d.interest_calculation_method_id = 2, IFNULL(SUM(r.principal), 0), IFNULL(SUM(r.principal+r.interest), 0))", 
				"paid_late_fee" => "IFNULL(SUM(r.late_fee+r.late_interest), 0)", 

				"psprincipal" => "IF(d.interest_calculation_method_id = 2, d.amount, IFNULL((SELECT SUM(principal) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 AND date <= '$closing_date'), 0))", 

				"psamount" => "IF(d.interest_calculation_method_id = 2, d.amount, IFNULL((SELECT SUM(principal+interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 AND date <= '$closing_date'), 0))", 
				/*"due_amount" => "IF(d.interest_calculation_method_id = 2, 
					ROUND(
						interest_rate/100*(d.amount-IFNULL(SUM(r.principal), 0))*(
						PERIOD_DIFF(
							DATE_FORMAT(
								'$closing_date' 
								+ interval (DATE_FORMAT(d.first_payment_date, '%e') - DATE_FORMAT('$closing_date', '%e')) day 
								- interval IF(DATE_FORMAT(d.first_payment_date, '%e') > DATE_FORMAT('$closing_date', '%e'), 1, 0) month
							, '%Y%m'), 
							DATE_FORMAT(IFNULL((SELECT date FROM repayments WHERE date < r.date  AND disbursement_id = d.id ORDER BY date DESC LIMIT 1), d.first_payment_date - interval 1 month), '%Y%m'))
						), 
					2), 
					IFNULL((SELECT SUM(amount) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND date <= '$closing_date'), 0) - IFNULL(SUM(r.principal+r.interest), 0)
				)", */
				
				"due_interest" => "IF(d.interest_calculation_method_id = 2, 
					ROUND(
						interest_rate/100*(d.amount-IFNULL(SUM(r.principal), 0))*(
						PERIOD_DIFF(
							DATE_FORMAT(
								'$closing_date' 
								+ interval (DATE_FORMAT(d.first_payment_date, '%e') - DATE_FORMAT('$closing_date', '%e')) day 
								- interval IF(DATE_FORMAT(d.first_payment_date, '%e') > DATE_FORMAT('$closing_date', '%e'), 1, 0) month
							, '%Y%m'), 
							DATE_FORMAT(IFNULL((SELECT date FROM repayments WHERE date < '$closing_date'  AND disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1), d.first_payment_date - interval 1 month), '%Y%m'))
						), 
					2), 
					IFNULL((SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 AND date <= '$closing_date'), 0) - IFNULL(SUM(r.interest), 0)
				)", 
		
				"due_principal" => "IF(d.interest_calculation_method_id IN(2), 0, IFNULL((SELECT SUM(principal) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 AND date <= '$closing_date'), 0) - IFNULL(SUM(r.principal), 0)
				)", 

				"overpaid_interest" => "IF((SUM(r.interest)) - (SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 AND date <= '$closing_date') > 0, (SUM(r.interest)) - (SELECT SUM(interest) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 AND date <= '$closing_date'), 0)", 

				"last_paid_amount" => "IFNULL((SELECT amount FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1), 0)", 

				"last_paid_date" => "(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1)", 

				"due_date" => "IF(d.interest_calculation_method_id = 2, 
					'$closing_date' 
						+ interval (DATE_FORMAT(d.first_payment_date, '%e') - DATE_FORMAT('$closing_date', '%e')) day 
						- interval IF(DATE_FORMAT(d.first_payment_date, '%e') > DATE_FORMAT('$closing_date', '%e'), 1, 0) month, 
					(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 AND date <= '$closing_date' ORDER by date DESC LIMIT 1)
				)",  

				"followup_date" => "(SELECT next_call_date FROM calls WHERE application_id = ap.id AND next_call_date > due_date AND deleted = 0 ORDER BY next_call_date DESC LIMIT 1)", 
			
				) ,
				
			'from' => "disbursements d ",
			'master' => 'd', 
			'join' => array(
					"repayments r ON r.disbursement_id=d.id", 
					"applications ap ON d.application_id = ap.id", 
					"borrowers b ON ap.borrower_id = b.id", 
					"time_frequencies tf ON d.payment_frequency_id = tf.id", 
				), 
			'where' => "WHERE d.status = '0' AND ap.deleted = 0", 
			
			"group_by" => "d.id", 
			"having" => array("((due_date <= '$closing_date' AND due_date >= d.first_payment_date $date_clause) OR (followup_date <= '$closing_date' $followup_clause)) AND psamount > paid_amount - overpaid_interest AND due_principal+due_interest > 0"), 

			"order_by" => "due_date, REPLACE(REPLACE(d.account_number, (SELECT value FROM `options` WHERE name = 'account_number_suffix'), ''), (SELECT value FROM `options` WHERE name = 'account_number_prefix'), '')+0", 
		);
	}
	
	function process_view_data()
	{
		foreach($this->rset as &$row)
		{
			$row['due_amount'] = $row['due_principal']+$row['due_interest'];
		}
	
		$this->__call('process_view_data');
	}
}
//End
