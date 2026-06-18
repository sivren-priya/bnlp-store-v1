<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	Form 3 Report
	
*/
class form4 extends form
{
	function __construct()
	{
		parent::form('repayments');
		load_helper("loan");
		$this->set_config('disable_edit' , 1);
		$this->set_config('disable_delete' , 1);
		$this->set_config('print_checkbox' , false);
		
		$params = http_build_query($_GET);
		$this->context_menu['print_form4'] = array('label' => 'Print Form 4', 'link' => "form4/print_form4/{disbursementid}?$params");
		
		$view_fields = array( 
							//'date' => array('class' => 'auto', 'type'=>'date'),
							'account' => array('class'=>'auto'), 
							'borrower' => array('link' => 'borrower/detailed_view/{borrower_id}'), 
							'repayments' => array('class'=>'auto', 'type'=>'numeric'), 
							'principal' => array('class' => 'auto', 'type' => 'currency') , 
							'interest' => array('class' => 'auto', 'type' => 'currency') , 
							'acceptance_fee' => array('class' => 'auto', 'type' => 'currency', 'label'=>'(A)fee') ,
							'late_fee' => array('class' => 'auto', 'type' => 'currency', 'label'=>'(L)fee') ,  
							'total' => array('class' => 'auto', 'type' => 'currency'), 
							);
		$this->set_view_fields($view_fields);

		$this->view_code = array(
								'select' => array(
												'r.*',
												'borrower' => 'b.name', 
												'borrower_id' => 'b.id', 
												'principal' => 'SUM(r.principal)', 
												'interest' => 'SUM(r.interest)', 
												'permit_fee' => 'SUM(r.permit_fee)', 
												'late_fee' => 'SUM(r.late_fee)', 
												'acceptance_fee' => 'SUM(r.acceptance_fee)', 
												'late_interest' => 'SUM(r.late_interest)', 
												'total' => 'r.principal+r.interest+r.permit_fee',  
												'disbursementid' => 'd.id', 
												'repayments_bdr_view' => 'COUNT(r.id)', 
												'account' => 'd.account_number', 
												) ,
									
								'from' => "repayments_bdr_view r ",
								'master' => 'r', 
								'join' => array(
									'applications ap ON r.application_id=ap.id',
									'disbursements d ON r.disbursement_id=d.id',  
									'borrowers b ON ap.borrower_id = b.id', 
								), 
								'where' => array(
									//"d.status = '0' "
									"r.deleted = 0 "
									), 
								'group_by' => 'd.id'
								);
	}
	
	function process_view_data()
	{
		$key = array_search(">=", $_GET['operators']);
		if($_GET['fields'][$key] == "date")
		{
			$opening_date = $_GET['terms'][$key];		
		}
		$key = array_search("<=", $_GET['operators']);
		if($_GET['fields'][$key] == "date")
		{
			$closing_date = $_GET['terms'][$key];		
		}
		
		$sql = "SELECT d.id as id, d.account_number as account_number, b.name as borrower  
		FROM repayments_bdr_view r
		RIGHT JOIN disbursements d ON r.disbursement_id = d.id 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id
		
		WHERE d.date BETWEEN '$opening_date' AND '$closing_date' AND r.id IS NULL";
		
		//die($sql);
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$row['id'] = $row['disbursementid'] = $r['id'];
				$row['account'] = $r['account_number'];
				$row['borrower'] = $r['borrower'];
				$row['principal'] = $row['interest'] = $row['acceptance_fee'] = $row['late_fee'] = $row['total'] = $row['repayments'] = 0;
				$this->rset[] = $this->orig_rset[]= $row;
			}
		}
		
		$this->__call('process_view_data');
	}
	
	function print_form4($id)
	{
		$html = $this->pdf_content($id);
		$destination = "files/form4/{$id}.pdf";
		$this->mpdf($destination, $html);
	}
	
	function pdf_content($id)
	{

		//Catch the date range
		$key = array_search(">=", $_GET['operators']);
		if($_GET['fields'][$key] == "date")
		{
			$opening_date = $_GET['terms'][$key];
		}
		$key = array_search("<=", $_GET['operators']);
		if($_GET['fields'][$key] == "date")
		{
			$closing_date = $_GET['terms'][$key];		
		}
		
		$sql = "SELECT 
		b.name as borrower, b.uid as b_uid, b.address1 as b_address, b.work_phone as b_business_phone, b.hand_phone as b_hand_phone, b.home_phone as b_home_phone, b.email as borrower_email,
		bc.incorporation_number as b_incorporation_number, sc.incorporation_number as s_incorporation_number, 
		d.account_number as account_number, d.installment_count, tf.name as payment_frequency, s.address1 as s_address, s.work_phone as s_business_phone, s.hand_phone as s_hand_phone, s.home_phone as s_home_phone, s.email as surety_email,
		d.date as loan_date, d.amount as loan_amount, 
		interest_rate*tf1.ratio as annual_interest_rate, d.eir, d.interest_rate, d.late_interest_rate, d.late_fee, d.interest_frequency_id, 
		s.name as surety, s.uid as s_uid, 
		r.principal as paid_principal, r.interest+r.late_interest as paid_interest, r.permit_fee as permit_fee, 
		(SELECT d1.account_number FROM applications ap1 LEFT JOIN disbursements d1 ON ap1.id = d1.application_id WHERE ap1.borrower_id = ap.borrower_id AND ap1.id != ap.id ORDER BY ap1.id DESC LIMIT 1) as previous_account_number
		
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id
		LEFT JOIN repayments_bdr_view r ON d.id = r.disbursement_id
		LEFT JOIN borrowers b ON ap.borrower_id = b.id
		LEFT JOIN borrowers s ON ap.new_surety_id=s.id 
		LEFT JOIN borrowers_corporate bc ON b.id = bc.borrower_id 
		LEFT JOIN borrowers_corporate sc ON s.id = sc.borrower_id 
		LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id
		LEFT JOIN time_frequencies tf1 ON d.interest_frequency_id = tf1.id  
		
		WHERE d.id = '$id';
		";
		//die($sql);
		
		
		$result = $this->db->query($sql);
		
		$r = mysqli_fetch_assoc($result);
		$interest_type = $this->db->get_first("SELECT name FROM time_frequencies WHERE id = '".$r['interest_frequency_id']."'");
		//print_r($r['interest_rate']);
		//exit;
		#Customer Details
		$borrower = $r['borrower'];
		$b_uid = $r['b_incorporation_number'] ? $r['b_incorporation_number']:$r['b_uid'];
		$b_address = $r['b_address'];
		$b_business_phone = $r['b_business_phone'];
		$b_home_phone = $r['b_home_phone'];
		$b_hand_phone = $r['b_hand_phone'];
		$b_email = $r['b_email'];

		$lender_name = get_option("lender_name");
		
		#Surety Details
		$surety = $r['surety'];
		$s_uid = $r['s_incorporation_number'] ? $r['s_incorporation_number']:$r['s_uid'];
		$s_address = $r['s_address'];
		$s_business_phone = $r['s_business_phone'];
		$s_home_phone = $r['s_home_phone'];
		$s_hand_phone = $r['s_hand_phone'];
		$s_email = $r['s_email'];
		
		#Other one time details
		$account_number = $r['account_number'];
		$loan_date = showdate($r['loan_date'], get_option('date_display_format' , '%d-%b-%Y'));
		$loan_amount = $r['loan_amount'];

		
		if(strtotime($r['loan_date']) >= strtotime('2012-06-01'))
		{
			$annual_interest_rate = $r['eir']."%";
		}
		else
		{
			$annual_interest_rate = $r['annual_interest_rate']."%";
		}
		
		if(strtolower($interest_type)=='monthly'){
			$annual_interest_rate = number_format($r['interest_rate']*12,2)."%";
		}else{
			$annual_interest_rate = number_format($r['interest_rate'],2)."%";
		}
		$monthly_interest_rate = number_format($r['interest_rate']/12,2)."%";
		
		$repayment_due_dates = $this->db->get_first("SELECT GROUP_CONCAT(date_format(date, '%d-%m-%Y') SEPARATOR ', ') FROM payment_schedule WHERE disbursement_id = '$id' AND skip = '0' AND deleted = 0");
		
		$previous_account_number = $r['previous_account_number'];
		if($r['payment_frequency'] == "monthly") $tenure = $r['installment_count'] . " Month(s)";
		if($r['payment_frequency'] == "weekly") $tenure = $r['installment_count'] . " Week(s)";
		if($r['payment_frequency'] == "bi-weekly") $tenure = $r['installment_count'] . " Bi-Week(s)";
		if($r['payment_frequency'] == "daily") $tenure = $r['installment_count'] . " Day(s)";
		if($r['payment_frequency'] == "annually") $tenure = $r['installment_count'] . " Year(s)";
		
		
		//Query
		// AND r.date >= '$opening_date' AND r.date <= '$closing_date' -- date params removed from query to show entries in form 3 since the beginning of time.
		$sql = "SELECT 
		r.*,r.id as entry_number, d.id as did, ap.id as application_id, d.interest_rate as interest_rate_val, d.late_interest_rate as late_interest_rate_val,
		d.late_fee as late_fee_val, d.acceptance_fee as other_permit, r.date as date, r.receipt_number, r.voucher_number, 
		pt. name as payment_type 
		
		
		FROM 
		repayments r 
		LEFT JOIN payment_types pt ON r.payment_type_id = pt.id 
		LEFT JOIN applications ap ON ap.id = r.application_id
		LEFT JOIN disbursements d ON ap.id = d.application_id
		LEFT JOIN borrowers b ON ap.borrower_id=b.id 
		LEFT JOIN borrowers s ON ap.new_surety_id=s.id 
		LEFT JOIN time_frequencies tf ON d.interest_frequency_id = tf.id 
		
		WHERE d.id = '$id' AND r.deleted = 0 
		ORDER BY r.date, r.id 
		";
		//die($sql);
		$query = $this->db->query($sql);

		$count = 0;
		$out_standing = 0;
		$out_balance = 0;
		$c =0;	
		$i_paid=0;
		$i_charged=0;
		if(mysqli_num_rows($query) > 0 || true)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$count++;
				
				//$loan_amount
				//$dues=calculate_due_after_today_repayment($r['application_id'], $r['date']);
				$dues=calculate_due_after_today_repayment($r['did'], $r['date']);
				//$dues=calculate_due_till_date($r['did'], date('Y-m-d',strtotime($r['date'])),'',1);
				$o = $this->load->controller("repayment");	
				$outstanding=$o->calculate_outstanding_form4($r['application_id'], $r['date']);
				//print "<pre>"; print_r($dues);
				if ($count == 1) {

					//print_r($r['other_permit']);exit;

					if(!empty($r['acceptance_fee'])){
						$dues['contract_variation_fee']=$dues['contract_variation_fee'] + $r['acceptance_fee'];
						//$r['acceptance_fee']=0;
					}


					
					$oustanding_balannce = $loan_amount + $r['interest_rate_val'] + $r['late_interest_rate_val'] + $r['late_fee_val'] + $r['other_permit']  - $total['total'];


					if (!empty($r['acceptance_fee']) && !empty($r['other_permit'])) {
						

						if ($r['other_permit'] >0 && $r['acceptance_fee'] > 0){
							//$r['other_permit'] = 0;
							$r['acceptance_fee'] = 0;
						}
						
					}
				} else {
					$oustanding_balannce = $loan_amount + $r['interest_rate_val'] + $r['late_interest_rate_val'] + $r['late_fee_val']  - $total['total'];
				}
				$fee_permit_paid = $count==1 ? $r['other_permit'] : 0;
				$total['total'] +=  $r['principal'] + $r['interest'] + $r['late_interest'] + $r['late_fee'] + $r['acceptance_fee'] + $fee_permit_paid ;


				/*if ($c > 0) {
					$diff = $out_standing;
					$out_standing = $diff - $r['principal'];

					$amt = $out_balance;
					$out_balance = ($r['outstanding_principal'] +  $dues['interest'] + $dues['late_interest'] +$dues['late_fee'] +$dues['contract_variation_fee']) - ($r['principal'] + $r['interest'] + $r['late_interest'] + $r['late_fee'] + $fee_permit_paid);

				} else {
					$out_standing = $loan_amount - $r['principal'];

					$out_balance =  (round($r['outstanding_principal'], 2) + $dues['interest'] + $dues['late_interest'] +$dues['late_fee'] +$dues['contract_variation_fee'] ) - ($r['principal'] + $r['interest'] + $r['late_interest'] + $r['late_fee'] + $fee_permit_paid);
					echo($r['outstanding_principal']);
					
				} */
				

				$c++;
				
				if ($c ==1 ){
					//print_r(round($r['outstanding_principal'], 2) . '- ' .$out_balance);
					//exit;

					$out_balance =  (round($r['outstanding_principal'], 2) + $dues['interest'] + $dues['compound_interest'] + $dues['late_interest'] +$dues['late_fee'] +$dues['contract_variation_fee'] ) - ($r['principal'] + $r['interest'] +$r['compound_interest'] + $r['late_interest'] + $r['late_fee'] + $r['acceptance_fee']+$fee_permit_paid);
					
				} else {
					
					$out_balance =  ($prev_balance + $dues['interest'] +$dues['compound_interest'] + $dues['late_interest'] +$dues['late_fee'] +$dues['contract_variation_fee'] ) - ($r['principal'] + $r['interest'] +$r['compound_interest'] + $r['late_interest'] +$r['acceptance_fee']+ $r['late_fee'] + $fee_permit_paid);
					//print "out_balance=$out_balance<br>";
					//print "prev_balance=$prev_balance<br>";
					//print "<pre>";print_r($dues);print_r($r);
					
					//$return = calculate_due_borrowers_statement($disbursement_id, $closing_date, $mode, 1);
					/*
					$dues_before_repayment=calculate_due_till_date($r['did'], date('Y-m-d',strtotime($r['date'])),'',1);
					print $r['did'];
					print "<br>";
					print $r['date'];
					print "<pre>";print_r($dues_before_repayment);
					*/					
				}

				//$loan_amount
				//closing_total
				$a_b_c_d=$dues['interest'] + $dues['late_interest'] + $dues['late_fee'] +$dues['contract_variation_fee'];
				$k=$r['principal'] + $r['interest'] + $r['late_interest'] + $r['late_fee']  + $r['acceptance_fee'] +$fee_permit_paid;
				$m=$dues['full_os_principal'] + $a_b_c_d - $k;
				if($outstanding['loan_closed']==1){
					$m=0;
				}
				$prev_balance = round($outstanding['full_os_principal'], 2);
				//$r['outstanding_total']=$outstanding['total_os'];
				//$r['total_os']=$outstanding['total_os'];
				$r['outstanding_total']=$m;
				$r['total_os']=$m;
				
				//$i_paid=0;
				//$i_charged=0;
				
				//print $r['application_id'].' '.$r['date'].'<br>';
				//hack not sure
				if($i_paid > $i_charged){
					
					$dues['interest']=$dues['interest'] + ($i_paid - $i_charged);
				}
				//Repayment Details(array)
				//print "<pre>";print_r($r);
				$repayments[] = array(
					//'interest_rate' => $dues['interest'] + $dues['compound_interest'],
					'interest_rate' => $dues['interest'],
					'compound_interest' => $r['compound_interest'] ,
					'late_interest_rate' => $dues['late_interest'],
					'late_fee' => $dues['late_fee'],
					//'other_permit' => $dues['contract_variation_fee'] + $r['acceptance_fee'],
					'other_permit' => $r['acceptance_fee'],
					'total_amount' =>  $r['principal'] + $r['interest'] + $r['late_interest'] + $r['late_fee']  + $r['acceptance_fee'] +$fee_permit_paid,
					
					'date' => showdate($r['date'], get_option('date_display_format' , '%d-%b-%Y')), 
					'payment_type' => $r['payment_type'], 
					'total' => $r['amount'], 
					'paid_principal' => $r['principal'], 
					//'paid_interest' => $r['interest'] + $r['compound_interest'], 
					'paid_interest' => $r['interest'], 
					'paid_late_interest' => $r['late_interest'],
					'paid_late_fees' => $r['late_fee'],
					'paid_admin_fee' => $r['acceptance_fee'],
					'paid_permit_fees' => $count==1 ? $r['other_permit'] : 0, 
					'outstanding_principal' => round($r['outstanding_principal'], 2), 
					'outstanding_total' => round($r['outstanding_total'], 2),
					'voucher_number' => $r['voucher_number'], 
					'receipt_number' => $r['receipt_number'], 
					
					
					//'late_interest_rate' => $r['late_interest_rate_val'],
					//'late_fee' => $r['late_fee_val'],
					//'other_permit' => $r['other_permit'],
					//'total_amount' => $r['principal'] + $r['interest'] + $r['late_interest'] + $r['late_fee'] + $r['acceptance_fee'],
					'outstanding_balance' => round($r['total_os'], 2),
					'prev_balance' => round($prev_balance, 2),
					'entry_number' => $r['entry_number']
				);
				$i_paid=$i_paid + $r['interest'];
				$i_charged=$i_charged + $dues['interest'];
				
				
				$total['paid_principal'] += $r['principal'];
				$total['paid_interest'] += $r['interest'];
				$total['paid_late_interest'] += $r['paid_late_interest'];
				$total['paid_late_fees'] += $r['paid_late_fees'];
				$total['paid_admin_fee'] += $r['paid_admin_fee'];
				$total['paid_permit_fees'] += $r['paid_permit_fees'];
			}
		}
		//paid_interest
		//print "<pre>";print_r($repayments);
		//die();
		//die(var_dump($total));
		
		if(!empty($surety)){
			$surety_th="<th colspan=\"3\"><span class=\"bold\">Particulars of surety(ies)</span></th>";
		$surety_html="					<td colspan=\"3\"><table>
						<tr>
							<td>Name of surety(ies):</td>
							<th>$surety</th>
						</tr>
						<tr>
							<td>ID Number:</td>
							<th>$s_uid</th>
						</tr>
						<tr>
							<td>Address:</td>
							<th>$s_address</th>
						</tr>						
						<tr>
							<td>Contact no.:</td>
							<th>$s_hand_phone</th>
						</tr>
						<tr>
							<td>Email:</td>
							<th>$s_email</th>
						</tr>
					</table></td>
		";}else{
			$surety_html="";
			$surety_th="";
		}
		
		$statementDate = date('d-m-Y');

		$html = "
		<style>
			body{padding: 10px;font-size: 9pt;}
		
			table {width: 100%;}
			table td, table th {vertical-align: top;text-align: left;}
		
			.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
			.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
			.listing th {width: 200px; text-align: left;font-weight: bold;}
			.listing td {}
		
			h1 {text-align: center; font-size: 10pt; text-decoration: none;}
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 10px; padding-bottom: 10px; font-size: 11pt;}
			
		
			.bold {font-weight: bold;}
			.underline {text-decoration: underline;}
			.align_center {text-align: center;}
			.align_left {text-align: left;}
			.align_right {text-align: right;}
			.bg_ccc {background: #ccc;}
		
			.space{padding: 5px;}
		</style>
		<h1 class=\"align_center\">$lender_name</h1>
		<h1 class=\"align_center\">FORM 4<br />INVOICE ACCOUNT BOOK (as at $statementDate)</h1>
		<table class=\"blank\" cellpadding=\"5\">
			<tr>
				<th colspan=\"3\"><span class=\"bold\">Particulars of loan</span></th>
				<th colspan=\"3\"><span class=\"bold\">Particulars of borrower(s)</span></th>
				$surety_th
			</tr>
			<tr>
				<td colspan=\"3\">
					<table>
						<tr>
							<td>Invoice number:</td>
							<th>$account_number</th>
						</tr>
						
						<tr>
							<td>Date of Invoice:</td>
							<th>$loan_date</th>
						</tr>
						<tr>
							<td>Amount:</td>
							<th>$loan_amount</th>
						</tr>
						<tr>
							<td>Tenure:</td>
							<th>$tenure</th>
						</tr>
					</table>
				</td>
				<td colspan=\"3\">
					<table>
						<tr>
							<td>Name of borrower(s):</td>
							<th>$borrower</th>
						</tr>
						<tr>
							<td>ID Number:</td>
							<th>$b_uid</th>
						</tr>
						<tr>
							<td>Address:</td>
							<th>$b_address</th>
						</tr>						
						<tr>
							<td>Contact no.:</td>
							<th>$b_hand_phone</th>
						</tr>
						<tr>
							<td>Email:</td>
							<th>$b_email</th>
						</tr>
					</table>
				</td>
				$surety_html
			</tr>
		</table>
		<p>Dates when repayments fall due: $repayment_due_dates</p>
		<p><strong>Repayment History</strong></p>
		<table class=\"listing\" cellpadding=\"5\">
			<thead>
				<tr>
					<th style=\"width: 0;\">Date</th>
					<th style=\"width: 0;\">Interest charged ($)</th>
					<th style=\"width: 0;\">Late interest charged ($)</th>
					<th style=\"width: 0;\">Late fee charged ($)</th>
					<th style=\"width: 0;\">Other permitted fees charged ($)</th>
					<th style=\"width: 55px;\">Total amount paid ($)</th>
					<th style=\"width: 115px;\">Amount paid towards principal ($)</th>
					<th style=\"width: 115px;\">Amount paid towards interest ($)</th>
					<th style=\"width: 0;\">Amount paid towards late interest ($)</th>
					<th style=\"width: 0;\">Amount paid towards late fees ($)</th>
					<th style=\"width: 0;\">Amount paid towards admin fees ($)</th>
					<th style=\"width: 75px;\">Amount paid towards other permitted fees ($)</th>
					<th style=\"width: 75px;\">Outstanding Principal ($)</th>
					<th style=\"width: 75px;\">Outstanding Balance ($)</th>
					<th style=\"width: 115px;\">Mode of payment, e.g. cash, cheque, interbank GIRO</th>
					<th style=\"width: 115px;\">Cash Account Book Entry No.</th>
					<th width=\"width: 115px;\">Receipt No.</th>
				</tr>
			</thead>";
			foreach($repayments as $r) {
			$html .= "
			<tr>
				<td>{$r['date']}</td>
				<td>\$".number_format($r['interest_rate'],2)."</td>
				<td>\$".number_format($r['late_interest_rate'],2)."</td>
				<td>\$".number_format($r['late_fee'],2)."</td>
				<td>\$".number_format($r['other_permit'],2)."</td>
				<td>\$".number_format($r['total_amount'],2)."</td>
				
				<td>\$".number_format($r['paid_principal'],2)."</td>
			<td>\$".number_format($r['paid_interest'],2)." </td>
				<td>\$".number_format($r['paid_late_interest'],2)."</td>
				<td>\$".number_format($r['paid_late_fees'],2)."</td>
				<td>\$".number_format($r['paid_admin_fee'],2)."</td>
				<td>\$".number_format($r['paid_permit_fees'],2)."</td>
				<td>\$".number_format($r['outstanding_principal'],2)."</td>
				<td>\$".number_format($r['outstanding_balance'],2)."  </td>
				
				<td>{$r['payment_type']}</td>
				<td>{$r['entry_number']}</td>
				<td>{$r['receipt_number']}</td>
			</tr>";
			}
			$html .= "
			<!-- <tr>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td><strong>Total: </strong><strong>\${$total['total']}</strong></td>
				<td><strong>\${$total['paid_principal']}</strong></td>
				<td><strong>\${$total['paid_interest']}</strong></td>
				<td><strong>\${$total['paid_late_interest']}</strong></td>
				<td><strong>\${$total['paid_late_fees']}</strong></td>
				<td><strong>\${$total['paid_admin_fee']}</strong></td>
				<td><strong>\${$total['paid_permit_fees']}</td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
			</tr> -->
		</table>
";
		//die($html);
		return $html;
	}
	
	function mpdf($destination, $html)
	{
		//die($html);
		//die($destination);
		set_time_limit(0);
		ini_set('memory_limit','-1');
		
		include(BASEPATH."/lib/MPDF53/mpdf.php");
	
		$mpdf=new mPDF(
			'c' , 
			'A4-L', 
			0,     // font size - default 0
			'',    // default font family
			15,    // margin_left
			15,    // margin right
			10,    // margin top
			10,    // margin bottom
			9,     // margin header
			9      // margin footer
		); 
		
		$mpdf->SetAuthor('Loan Application');
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
		$mpdf->setFooter('{PAGENO} of {nb}');
	
		$mpdf->WriteHTML($html);
	
		$mpdf->Output($destination , 'I');
	}
}
//End
