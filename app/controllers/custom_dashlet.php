<?php

class custom_dashlet extends Controller
{
	function __construct()
	{
		parent::Controller();
		//error_reporting(E_ALL);
	}
	
	function repayment_breakdown()
	{
		//Row level ownership breakdown
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		
		$this->load->library('Highcharts' , array() , 'chart');
		$data = array();
		
		$sql = "SELECT SUM(principal) as principal, SUM(interest) as interest, SUM(late_fee) as late_fee, SUM(late_interest) as late_interest, SUM(contract_variation_fee) as contract_variation_fee,  date_format(r.date, '%Y-%m') as date_label, acceptance_fee as acceptance_fee FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN NOW() - interval 150 day AND NOW() $ro_where AND r.deleted = 0 GROUP BY date_label ORDER BY r.date ASC";
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$total_amount = $r['principal'] + $r['interest'] + $r['late_fee'] + $r['late_interest'] + $r['contract_variation_fee'] + $r['acceptance_fee'];

				$data[$r['date_label']]['Principal']['value'] = $r['principal'];
				$data[$r['date_label']]['Principal']['url'] = "";
				$data[$r['date_label']]['Principal']['percent'] = round($r['principal']/$total_amount*100, 2);

				$data[$r['date_label']]['Interest']['value'] = $r['interest'];
				$data[$r['date_label']]['Interest']['url'] = "";
				$data[$r['date_label']]['Interest']['percent'] = round($r['interest']/$total_amount*100, 2);

				$data[$r['date_label']]['Late Fee']['value'] = $r['late_fee'];
				$data[$r['date_label']]['Late Fee']['url'] = "";
				$data[$r['date_label']]['Late Fee']['percent'] = round($r['late_fee']/$total_amount*100, 2);

				$data[$r['date_label']]['Late Interest']['value'] = $r['late_interest'];
				$data[$r['date_label']]['Late Interest']['url'] = "";
				$data[$r['date_label']]['Late Interest']['percent'] = round($r['late_interest']/$total_amount*100, 2);

				$data[$r['date_label']]['Contract Variation Fee']['value'] = $r['contract_variation_fee'];
				$data[$r['date_label']]['Contract Variation Fee']['url'] = "";
				$data[$r['date_label']]['Contract Variation Fee']['percent'] = round($r['contract_variation_fee']/$total_amount*100, 2);

				$data[$r['date_label']]['Admin Fee']['value'] = $r['acceptance_fee'];
				$data[$r['date_label']]['Admin Fee']['url'] = "";
				$data[$r['date_label']]['Admin Fee']['percent'] = round($r['acceptance_fee']/$total_amount*100, 2);
				
				//$data[$r['date_label']]['total'] = $r['principal'] + $r['interest'] + $r['late_fee'] + $r['late_interest'];
				
				/*
				$data['column_data']['principal']['total'] += $r['principal'];
				$data['column_data']['interest']['total'] += $r['interest'];
				$data['column_data']['late_fee']['total'] += $r['late_fee'];
				$data['column_data']['late_interest']['total'] += $r['late_interest'];
				*/
			}
		}
		//print_r($data);
		$gdata = $data;
		
		$gparams = array();
		$gparams['graph_type'] = "cgp";
		$gparams['graph_size'] = 'small';
		$gparams['multiseries'] = true;
		$gparams['graph_type'] = "column";
		
		$div_id = 'chart_'.rand(0 , 100).'_'.rand(0 , 100);
		$gparams['render_to'] = $div_id;
		
		ob_start();
		
		echo "<div id=\"$div_id\" class=\"chart\">";
		echo $this->chart->generate_chart($gdata , $gparams);	
		echo "</div>";
		
		$content = ob_get_contents();
		ob_end_clean();
		
		$this->load->view('basict' , array('content' => $content, 'title' => 'Repayment breakdown(Last 150 days)'));
		return $content;
		
		//$this->chart->generate_chart($data , $gparams);
	}

	function non_performing_loan()
	{
		$date_now = date('Y-m-d');
		
		$sql = "
		select SUM(due) FROM (
			SELECT 
			d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = a.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0 ) as due 

			FROM applications a force key(primary) 
			LEFT JOIN disbursements d ON d.application_id = a.id 

			WHERE a.deleted = '0' 
			AND d.status = '0' 
			AND DATEDIFF( 
				'$date_now', 
				(SELECT date FROM repayments WHERE disbursement_id = d.id AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND cheque_dishonour != '1' AND deleted = 0 ORDER BY date DESC LIMIT 1) 
			) > 90 
		) as t1;";
		$non_performing_loan_amount = $this->db->get_first($sql);
		
		$sql = "
		select SUM(due) FROM (
			SELECT 
			d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = a.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0 ) as due 

			FROM applications a force key(primary) 
			LEFT JOIN disbursements d ON d.application_id = a.id 

			WHERE a.deleted = '0' 
			AND d.status = '0' 
		) as t1;";
		$active_loan_amount = $this->db->get_first($sql);
		
		$data['Non Performing Loan']['value'] = $non_performing_loan_amount;
		$data['Non Performing Loan']['percent'] = round($non_performing_loan_amount/$active_loan_amount*100, 2);
		
		$performing_loan = $active_loan_amount - $non_performing_loan_amount;
		$data['Performing Loan']['value'] = $performing_loan;
		$data['Performing Loan']['percent'] = round($performing_loan/$total_amount*100, 2);

		return $this->create_chart("Non Performing Loan", $data, "small", false, "pie");
	}
	
	function non_performing_loans_old()
	{
		die;
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		
		$this->load->library('Highcharts' , array() , 'chart');
		$data = array();
		
		/* $sql = "
		SELECT 
			(SELECT SUM(outstanding_principal) FROM (
				SELECT * FROM ( 
					SELECT disbursement_id, r.id, r.date as last_paid_date, r.outstanding_principal, r.account_number, DATEDIFF(CURRENT_DATE(), r.date) as days_from_last_paid 
					FROM repayments r LEFT JOIN disbursements d ON d.id = r.disbursement_id LEFT JOIN applications ap ON ap.id = d.application_id 
					WHERE r.book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) 
					AND r.cheque_dishonour != '1' 
					AND r.deleted = 0 AND ap.deleted = 0 
					ORDER BY disbursement_id, r.id DESC, r.date DESC 
				) as t1 
				WHERE days_from_last_paid > 90 
				GROUP BY disbursement_id ORDER BY days_from_last_paid
			) as t2) as non_performing_loan_outstanding_principal,
			
			(SELECT SUM(d.amount) 
				FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id 
				WHERE d.status = 0 AND ap.deleted = 0
			) as loan_total_amount"; */
			
		$date_now = date('Y-m-d');
		$sql = "SELECT SUM(outstanding_principal) as outstanding_principal FROM (
			SELECT 
			(SELECT SUM(outstanding_principal) FROM repayments WHERE disbursement_id = d.id AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND cheque_dishonour != '1' AND deleted = 0 ORDER BY date DESC LIMIT 1) as outstanding_principal, 
			(SELECT date FROM repayments WHERE disbursement_id = d.id AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND cheque_dishonour != '1' AND deleted = 0 ORDER BY date DESC LIMIT 1) as last_paid_date 

			FROM applications a force key(primary) 
			LEFT JOIN disbursements d ON d.application_id = a.id 
			WHERE a.deleted = '0' 
			AND DATEDIFF(
				'$date_now', 
				(SELECT date FROM repayments WHERE disbursement_id = d.id AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND cheque_dishonour != '1' AND deleted = 0 ORDER BY date DESC LIMIT 1)
			) > 90 
			AND d.status = '0'
		) as t1";
		// echo "$sql<br>"; die;
		
		$result = $this->db->query($sql) or die($sql);
		
		if(mysqli_num_rows($result) > 0)
		{
			$r = mysqli_fetch_assoc($result);
			
			$total_amount = $this->db->get_first("SELECT SUM(outstanding_principal) FROM (
				SELECT 
				(SELECT IFNULL(SUM(outstanding_principal), 0) FROM repayments WHERE disbursement_id = d.id AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND cheque_dishonour != '1' AND deleted = 0 ORDER BY date DESC LIMIT 1) as outstanding_principal 
				FROM applications a force key(primary) 
				LEFT JOIN disbursements d ON d.application_id = a.id 
				WHERE a.deleted = '0' AND d.status = '0'
			) as t2;");
			// $total_amount = $r['loan_total_amount'];
			
			$data['Non Performing Loan']['value'] = $r['outstanding_principal'];
			$data['Non Performing Loan']['percent'] = round($r['outstanding_principal']/$total_amount*100, 2);
			
			$performing_loan = $total_amount - $r['outstanding_principal'];
			$data['Performing Loan']['value'] = $performing_loan;
			$data['Performing Loan']['percent'] = round($performing_loan/$total_amount*100, 2);
		}

		return $this->create_chart("Non Performing Loan", $data, "small", false, "pie");
	}
	
	function payment_schedule_vs_repayments()
	{
		//Row level ownership breakdown
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		
		$this->load->library('Highcharts' , array() , 'chart');
		$data = array();
		
		$sql = "SELECT SUM(ps.amount) as amount, date_format(ps.date, '%Y-%m') as date_label FROM payment_schedule ps LEFT JOIN applications ap ON ps.application_id = ap.id WHERE ps.date BETWEEN NOW() - interval 150 day AND NOW() AND skip = '0' $ro_where AND ps.deleted = 0 GROUP BY date_label ORDER BY ps.date ASC";
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data[$r['date_label']]['Payment Schedule']['value'] = $r['amount'];
			}
		}


		$sql = "SELECT SUM(r.amount - r.acceptance_fee) as amount, date_format(r.date, '%Y-%m') as date_label 
		FROM repayments r 
		LEFT JOIN applications ap ON r.application_id = ap.id 
		WHERE 
			r.date BETWEEN NOW() - interval 150 day AND NOW() AND 
			r.cheque_dishonour != 1 
			$ro_where AND 
			r.deleted = 0 AND 
			book_id NOT IN(SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) 
		GROUP BY 
			date_label 
		ORDER BY r.date ASC";
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data[$r['date_label']]['Repayment']['value'] = $r['amount'];
			}
		}
		foreach($data as $d=>$v)
		{
			if(!$v['Payment Schedule']['value']) $data[$d]['Payment Schedule']['value'] = 0;
			if(!$v['Repayment']['value']) $data[$d]['Repayment']['value'] = 0;
		}
		//print_r($data);
		$gdata = $data;
		
		$gparams = array();
		$gparams['graph_type'] = "cgp";
		$gparams['graph_size'] = 'small';
		$gparams['multiseries'] = true;
		$gparams['graph_type'] = "column";
		
		$div_id = 'chart_'.rand(0 , 100).'_'.rand(0 , 100);
		$gparams['render_to'] = $div_id;
		
		ob_start();
		
		echo "<div id=\"$div_id\" class=\"chart\">";
		echo $this->chart->generate_chart($gdata , $gparams);	
		echo "</div>";
		
		$content = ob_get_contents();
		ob_end_clean();
		
		$this->load->view('basict' , array('content' => $content, 'title' => 'Payment Schedule vs Repayments(Last 150 days)'));
		return $content;
		
		//$this->chart->generate_chart($data , $gparams);
	}
	
	function singapore_vs_total()
	{
		//Row level ownership breakdown
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		
		$this->load->library('Highcharts' , array() , 'chart');
		$data = array();
		
		//$sc_spr_filter = " AND identification_type_id IN (1, 2)";
		//Selected borrowers
		$sql = "SELECT date_format(d.date, '%Y-%m') as date_label, SUM(d.amount) as amount FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE b.annual_income < 30000 AND d.date >= NOW() - interval 180 day $sc_spr_filter $ro_where AND ap.deleted = 0 GROUP BY date_label ORDER BY d.date ASC";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data[$r['date_label']]['Singapore']['value'] = $r['amount'];
			}
		}
		
		//Total
		$sql = "SELECT date_format(d.date, '%Y-%m') as date_label, SUM(d.amount) as amount FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN borrowers b ON ap.borrower_id = b.id WHERE d.date >= NOW() - interval 180 day $ro_where AND ap.deleted = 0 GROUP BY date_label ORDER BY d.date ASC";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data[$r['date_label']]['Total']['value'] = $r['amount'];
				if(!$data[$r['date_label']]['Singapore']['value']) $data[$r['date_label']]['Singapore']['value'] = 0;
			}
		}
		//print_r($data);
		//print_r($data);
		$gdata = $data;
		
		$gparams = array();
		$gparams['graph_type'] = "cgp";
		$gparams['graph_size'] = 'small';
		$gparams['multiseries'] = true;
		$gparams['graph_type'] = "column";
		
		$div_id = 'chart_'.rand(0 , 100).'_'.rand(0 , 100);
		$gparams['render_to'] = $div_id;
		
		ob_start();
		
		echo "<div id=\"$div_id\" class=\"chart\">";
		echo $this->chart->generate_chart($gdata , $gparams);	
		echo "</div>";
		
		$content = ob_get_contents();
		ob_end_clean();
		
		$this->load->view('basict' , array('content' => $content, 'title' => 'Disbursements < $30,000 vs Total Disbursements'));
		return $content;
	}
	
	function current_month_agent_collection()
	{
		$this->load->library('Highcharts' , array() , 'chart');
		$data = array();
		
		$sql = "SELECT ag.name as agent, SUM(r.amount) as amount, date_format(NOW(), '%m-%Y') as date_filter FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id WHERE date_format(r.date, '%Y%m') = date_format(NOW(), '%Y%m') AND r.deleted = 0 GROUP BY ap.vt_user_id";
		
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data[$r['agent']]['value'] = $r['amount'];
				$date_filter = "01-".$r['date_filter'];
				$data[$r['agent']]['url'] = "repayment/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=date&operators%5B%5D=>%3D&terms%5B%5D={$date_filter}&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=agent&operators%5B%5D=%3D&terms%5B%5D={$r['agent']}&submit=Search";
			}
		}
		//print_r($data);
		$gdata = $data;
		
		$gparams = array();
		$gparams['graph_type'] = "cgp";
		$gparams['graph_size'] = 'small';
		$gparams['multiseries'] = false;
		$gparams['graph_type'] = "column";
		
		$div_id = 'chart_'.rand(0 , 100).'_'.rand(0 , 100);
		$gparams['render_to'] = $div_id;
		
		ob_start();
		
		echo "<div id=\"$div_id\" class=\"chart\">";
		echo $this->chart->generate_chart($gdata , $gparams);	
		echo "</div>";
		
		$content = ob_get_contents();
		ob_end_clean();
		
		$this->load->view('basict' , array('content' => $content, 'title' => 'Agent collections this month'));
		return $content;
	}
	
	function disbursement_vs_repayment_low_income()
	{
		//Row level ownership breakdown
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		
		$this->load->library('Highcharts' , array() , 'chart');
		$data = array();
		
		//disbursements of borrowers with <30k annual income and SC, SPR
		$sql = "
		SELECT date_format(d.date, '%Y-%m') as date_label, SUM(d.amount) as amount 
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		WHERE 
			d.date >= NOW() - interval 180 day AND 
			$ro_where AND 
			b.annual_income < 30000 AND 
			b.identification_type_id IN (1, 2) AND 
			ap.deleted = 0
			
		GROUP BY date_label ORDER BY d.date ASC";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data[$r['date_label']]['Disbursements']['value'] = $r['amount'];
			}
		}
		
		//repayments of borrowers with <30k annual income and SC, SPR
		$sql = "SELECT date_format(r.date, '%Y-%m') as date_label, SUM(r.amount) as amount 
		FROM repayments r 
		LEFT JOIN applications ap ON r.application_id = ap.id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		WHERE 
			r.date >= NOW() - interval 180 day AND 
			$ro_where AND 
			b.annual_income < 30000 AND 
			b.identification_type_id IN (1, 2) AND deleted = 0 
			
		GROUP BY date_label ORDER BY r.date ASC";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data[$r['date_label']]['Repayments']['value'] = $r['amount'];
			}
		}
		
		//print_r($data);
		//print_r($data);
		$gdata = $data;
		
		$gparams = array();
		$gparams['graph_type'] = "cgp";
		$gparams['graph_size'] = 'small';
		$gparams['multiseries'] = true;
		$gparams['graph_type'] = "column";
		
		$div_id = 'chart_'.rand(0 , 100).'_'.rand(0 , 100);
		$gparams['render_to'] = $div_id;
		
		ob_start();
		
		echo "<div id=\"$div_id\" class=\"chart\">";
		echo $this->chart->generate_chart($gdata , $gparams);	
		echo "</div>";
		
		$content = ob_get_contents();
		ob_end_clean();
		
		$this->load->view('basict' , array('content' => $content, 'title' => 'Disbursements vs Repayments - SC & SPR < 30K'));
		return $content;
	}
	
	function disbursement_vs_repayment_high_income()
	{
		//Row level ownership breakdown
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		
		$this->load->library('Highcharts' , array() , 'chart');
		$data = array();
		
		//disbursements of borrowers with <30k annual income and SC, SPR
		$sql = "
		SELECT date_format(d.date, '%Y-%m') as date_label, SUM(d.amount) as amount 
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		WHERE 
			d.date >= NOW() - interval 180 day AND 
			$ro_where AND 
			b.annual_income >= 30000 AND 
			b.identification_type_id IN (1, 2) AND 
			ap.deleted = 0
			
		GROUP BY date_label ORDER BY d.date ASC";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data[$r['date_label']]['Disbursements']['value'] = $r['amount'];
			}
		}
		
		//repayments of borrowers with <30k annual income and SC, SPR
		$sql = "SELECT date_format(r.date, '%Y-%m') as date_label, SUM(r.amount) as amount 
		FROM repayments r 
		LEFT JOIN applications ap ON r.application_id = ap.id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		WHERE 
			r.date >= NOW() - interval 180 day AND 
			$ro_where AND 
			b.annual_income >= 30000 AND 
			b.identification_type_id IN (1, 2) AND deleted = 0 
			
		GROUP BY date_label ORDER BY r.date ASC";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data[$r['date_label']]['Repayments']['value'] = $r['amount'];
			}
		}
		
		//print_r($data);
		//print_r($data);
		$gdata = $data;
		
		$gparams = array();
		$gparams['graph_type'] = "cgp";
		$gparams['graph_size'] = 'small';
		$gparams['multiseries'] = true;
		$gparams['graph_type'] = "column";
		
		$div_id = 'chart_'.rand(0 , 100).'_'.rand(0 , 100);
		$gparams['render_to'] = $div_id;
		
		ob_start();
		
		echo "<div id=\"$div_id\" class=\"chart\">";
		echo $this->chart->generate_chart($gdata , $gparams);	
		echo "</div>";
		
		$content = ob_get_contents();
		ob_end_clean();
		
		$this->load->view('basict' , array('content' => $content, 'title' => 'Disbursements vs Repayments - SC & SPR > 30K'));
		return $content;
	}
	
	function agentwise_active_blacklisted_loans()
	{
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		
		$total_amount = $this->db->get_first("SELECT IFNULL(SUM(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = ap.id AND cheque_dishonour !='1' AND deleted = 0)), 0) as blacklisted_loan_amount FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id LEFT JOIN borrowers b ON ap.borrower_id = b.id LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id WHERE b.blacklisted = '1' AND d.status = '0' $ro_where AND ap.deleted = 0");
		
		$sql = "SELECT ag.name as agent, ag.name as name, IFNULL(SUM(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = ap.id AND cheque_dishonour !='1' AND deleted = 0)), 0) as blacklisted_loan_amount FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id LEFT JOIN borrowers b ON ap.borrower_id = b.id LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id LEFT JOIN vt_users vu ON ag.vt_user_id = vu.id WHERE b.blacklisted = '1' AND d.status = '0' $ro_where AND ap.deleted = 0 GROUP by ag.id";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data[$r['agent']]['value'] = $r['blacklisted_loan_amount'];
				$data[$r['agent']]['url'] = site_url("application/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=borrower_status&operators%5B%5D=LIKE&terms%5B%5D=Blacklisted&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=status&operators%5B%5D=%3D&terms%5B%5D=Active&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=agent&operators%5B%5D=%3D&terms%5B%5D={$r['name']}&submit=Search");
				$data[$r['agent']]['percent'] = round($r['blacklisted_loan_amount']/$total_amount*100, 2);
			}
		}
		
		return $this->create_chart("Agentwise Active Blacklisted Loans", $data, "small", false, "pie");
	}
	function agentwise_active_condemned_loans()
	{
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		
		$total_amount = $this->db->get_first("SELECT IFNULL(SUM(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND deleted = 0)), 0) as condemned_loan_amount FROM applications ap LEFT JOIN borrowers b ON ap.borrower_id = b.id LEFT JOIN disbursements d ON ap.id = d.application_id LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id WHERE (SELECT COUNT(id) FROM demand_letters dl WHERE application_id = ap.id) > 0 AND d.status = '0' AND b.blacklisted = '0' $ro_where AND ap.deleted = 0");
		
		$sql = "SELECT ag.name as agent, COUNT(ap.id) as condemn_loan_count, IFNULL(SUM(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND deleted = 0)), 0) as condemned_loan_amount FROM applications ap LEFT JOIN borrowers b ON ap.borrower_id = b.id LEFT JOIN disbursements d ON ap.id = d.application_id LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id WHERE (SELECT COUNT(id) FROM demand_letters dl WHERE application_id = ap.id) > 0 AND d.status = '0' AND b.blacklisted = '0' $ro_where group by ag.id AND ap.deleted = 0";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$key = $r['agent']."(".$r['condemn_loan_count']." loans)";
				$data[$key]['value'] = $r['condemned_loan_amount'];
				$data[$key]['percent'] = round($r['condemned_loan_amount']/$total_amount*100, 2);
				$data[$key]['url'] = site_url("application/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=demand_letter_count&operators%5B%5D=%3E&terms%5B%5D=0&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=agent&operators%5B%5D=%3D&terms%5B%5D={$r['agent']}&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=status&operators%5B%5D=%3D&terms%5B%5D=active&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=borrower_status&operators%5B%5D=NOT+LIKE&terms%5B%5D=Blacklisted&submit=Search");
			}
		}
		
		return $this->create_chart("Agentwise Active Condemned Loans", $data, "small", false, "pie");
	}
	
	function agent_os_principal()
	{
		$loan_statuses = array(0); // Active loans
		if(get_option('include_bad_debt_loans_in_agent_os_principal'))
			$loan_statuses[] = 2; // Bad debt loans
		if(get_option('include_closed_loans_in_agent_os_principal'))
			$loan_statuses[] = 1; // Closed loans

		/* note: The complete sql is generated in \framework\lib\form\reporting.php/_cumulation_1d_data at $dml->generate_query() */
		$sql = "SELECT SUM(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = a.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0 ) - (SELECT IFNULL(SUM(principal), 0) FROM bad_debt_recoveries WHERE application_id = a.id AND deleted = 0)) as value, 
		ag.name as c1_val 
		FROM applications a force key(primary) 
		LEFT JOIN disbursements d ON d.application_id = a.id 
		LEFT JOIN vt_users vu ON a.vt_user_id = vu.id 
		LEFT JOIN agents ag ON vu.id = ag.vt_user_id 
		WHERE a.deleted = '0' AND status IN (". implode(',', $loan_statuses) .") 
		GROUP BY c1_val ORDER BY ag.name ASC";
		// die( $sql );
		
		$rows = $this->db->rows_assoc( $sql );
		
		$total_amount = 0;
		foreach($rows as $r)
			$total_amount += $r['value'];
		
		$statuses = array('Active');
		if(get_option('include_bad_debt_loans_in_agent_os_principal'))
			$statuses[] = 'Bad Debt';
		if(get_option('include_closed_loans_in_agent_os_principal'))
			$statuses[] = 'Closed';
		
		$data = array();
		
		foreach($rows as $r)
		{
			$agent = $r['c1_val'];
			
			$params_arr = array(
				'grps'      => array(0, 0),
				'cons'      => array('AND', 'AND'),
				'fields'    => array('status', 'agent'),
				'operators' => array('IN', '='),
				'terms'     => array(implode(',', $statuses), $agent),
				'submit'    => 'Search',
			);
			// echo '<pre>'; print_r($params_arr); echo '</pre>';
			
			$data[ $agent ]['value']   = $r['value'];
			$data[ $agent ]['percent'] = round($r['value']/$total_amount*100, 2);
			$data[ $agent ]['url']     = site_url( "application/search?" . http_build_query($params_arr) );
		}
		
		return $this->create_chart("Agents OS Principal", $data, "small", false, "pie");
	}
	
	function create_chart($title, $data, $graph_size, $multiseries, $graph_type)
	{
		$this->load->library('Highcharts' , array() , 'chart');
		
		$gdata = $data;
		
		$gparams = array();
		$gparams['graph_size'] = $graph_size;
		$gparams['multiseries'] = $multiseries;
		$gparams['graph_type'] = $graph_type;

		$div_id = 'chart_'.rand(0 , 100).'_'.rand(0 , 100);
		$gparams['render_to'] = $div_id;

		ob_start();

		echo "<div id=\"$div_id\" class=\"chart\">";
		echo $this->chart->generate_chart($gdata , $gparams);	
		echo "</div>";

		$content = ob_get_contents();
		ob_end_clean();

		$this->load->view('basict' , array('content' => $content, 'title' => $title));
		return $content;
	}
	function total_outstanding_principal(){
		//custom dashlet to display total outstanding principal
		$db = load_class('database');
		$amount = $db->get_first("SELECT SUM(amount)  FROM disbursements");
		$principal = $db->get_first("SELECT SUM(principal)  FROM repayments WHERE deleted = 0");
		
		$total_outstanding_principal=$amount - $principal;
		return $total_outstanding_principal;
	}
}
