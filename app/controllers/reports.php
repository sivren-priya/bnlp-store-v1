<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	Reports Custom Controller
	
*/
class reports extends Controller
{
	function __construct()
	{
		parent::Controller();
		load_helper("loan");
		load_helper("mpdf");
	}
	
	function index()
	{
		
		//print get_active_smtp();die();//smtp.mailgun.org
		if(P('submit') == 'Generate Form 3')
		{
			$opening_date = P('opening_date_2');
			$closing_date = P('closing_date_2');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			$o = $this->load->controller('cashbank');
			$o->print_cashbank($opening_date, $closing_date);
		}
		else if(P('submit') == "Generate Business Overview Report")
        {
            $opening_date = P('opening_date_bor');
            $closing_date = P('closing_date_bor');
           
            $opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
            $closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
           
            redirect(site_url("reports/business_overview/$opening_date/$closing_date"));
        }
        else if(P('submit') == "Disbursement Summary Report")
        {
            $opening_date = P('opening_date_dsr');
            $closing_date = P('closing_date_dsr');
           
            $opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
            $closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
           
            redirect(site_url("reports/disbursement_summary/$opening_date/$closing_date"));
        }
        else if(P('submit') == "Regulatory Excel Report(2013)")
        {
            redirect(site_url("reports/reg_excel"));
        }
        else if(P('submit') == "New Regulatory Excel Report(2013)")
        {
            redirect(site_url("reports/reg_excel_new"));
        }
		else if(P('submit') == "Generate Daily Breakdown Report")
        {
                $opening_date = P('opening_date_dbr');
                $closing_date = P('closing_date_dbr');
               
                $opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
                $closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
               
                redirect(site_url("reports/daily_breakdown/?d1=$opening_date&d2=$closing_date"));
        }
		else if(P('submit') == 'Generate Form 4')
		{
			$loan_account_book_disbursement_id = P('loan_account_book_disbursement_id');
			
			$start_date = $this->db->get_first("SELECT (SELECT date FROM disbursements where id = '$loan_account_book_disbursement_id'");
			$end_date=date('Y-m-d');
			//$opening_date = P('opening_date_3');
			//$closing_date = P('closing_date_3');
			//$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			//$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			//http://localhost/sivren/sg_loanapp/sg_loanapp_fresh/sg-loanapp/loan/ins/index.php/form4/print_form4/577?grps%5B0%5D=0&grps%5B1%5D=0&cons%5B0%5D=AND&cons%5B1%5D=AND&fields%5B0%5D=date&fields%5B1%5D=date&operators%5B0%5D=%3E%3D&operators%5B1%5D=%3C%3D&terms%5B0%5D=$start_date&terms%5B1%5D=$end_date&submit=Search&limit=5000
			//redirect(site_url("form4/search?grps[]=0&cons[]=AND&fields[]=date&operators[]=>%3D&terms[]=$opening_date&grps[]=0&cons[]=AND&fields[]=date&operators[]=<%3D&terms[]=$closing_date&submit=Search&limit=5000"));
			redirect(site_url("form4/print_form4/$loan_account_book_disbursement_id"));
			
		}
		else if(P('submit') == 'Customers List(All)' || P('submit') == 'Customers List(Active)' || P('submit') == "Customers List(Active) [fast]" || P('submit') == 'Customers List(Closed)' || P('submit') == 'With Emails' || P('submit') == 'Without Emails' || P('submit') == 'Without Emails(ZIP)' || P('submit') == 'With Emails(ZIP)' || P('submit') == 'SMS Bulk' || P('submit') == 'Generate Tonight at 9PM')
		{
			$agent_id = P('soa_agent_id');
			//$opening_date = P('opening_date_bs');
			$opening_date = P('closing_date_bs');
			$closing_date = P('closing_date_bs');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			if(P('submit') == 'Customers List(Active)')
			{
				redirect(site_url("borrower_statement/search?opening_date=$opening_date&closing_date=$closing_date&submit=Search&dstatus=active"));
			}
			if(P('submit') == 'Customers List(Active) [fast]')
			{
				redirect(site_url("borrower_statement_new/search?opening_date=$opening_date&closing_date=$closing_date&agent_id=$agent_id&submit=Search&dstatus=active&limit=5000&start=0"));
			}
			else if(P('submit') == 'Customers List(All)')
			{
				redirect(site_url("borrower_statement/search?opening_date=$opening_date&closing_date=$closing_date&submit=Search&dstatus=all"));
			}
			else if(P('submit') == 'Customers List(Closed)')
			{
				redirect(site_url("borrower_statement/search?opening_date=$opening_date&closing_date=$closing_date&submit=Search&dstatus=closed"));
			}
			else if(P('submit') == 'With Emails')
			{
				redirect(site_url("borrower_statement/search?opening_date=$opening_date&closing_date=$closing_date&grps[]=0&cons[]=AND&fields[]=email&operators[]=%21%3D&terms[]=&submit=Search&dstatus=active"));
			}
			else if(P('submit') == 'Without Emails')
			{
				redirect(site_url("borrower_statement/search?opening_date=$opening_date&closing_date=$closing_date&grps[]=0&cons[]=AND&fields[]=email&operators[]=%3D&terms[]=&submit=Search&dstatus=active"));
			}
			else if(P('submit') == 'Without Emails(ZIP)')
			{
				redirect(site_url("borrower_statement/bulk_print/$opening_date/$closing_date/false/1/1"));
			}
			else if(P('submit') == 'With Emails(ZIP)')
			{
				redirect(site_url("borrower_statement/bulk_print/$opening_date/$closing_date/true/1/1"));
			}
			else if(P('submit') == 'Generate Tonight at 9PM')
			{
				set_option("generate_soa_on", date("Y-m-d"));
				set_option("generate_soa_opening_date", $opening_date);
				set_option("generate_soa_closing_date", $closing_date);

				flash_message("Auto generation for SOA from $opening_date to $closing_date set for 9PM on ".date("Y-m-d"));
				goback();
			}
		}
		else if(P('submit') == 'Customers List(All)(betweem date range)' || P('submit') == 'Customers List(Active)(betweem date range)' || P('submit') == "Customers List(Active) [fast](betweem date range)" || P('submit') == 'Customers List(Closed)' || P('submit') == 'With Emails(betweem date range)' || P('submit') == 'Without Emails(betweem date range)' || P('submit') == 'Without Emails(ZIP)(betweem date range)' || P('submit') == 'With Emails(ZIP)(betweem date range)' || P('submit') == 'SMS Bulk' || P('submit') == 'Generate Tonight at 9PM')
		{
			$agent_id = P('closed_soa_agent_id');
			$opening_date = P('clsoed_opening_date_bs');
			//$opening_date = P('closing_date_bs');
			$closing_date = P('clsoed_closing_date_bs');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			if(P('submit') == 'Customers List(Active)(betweem date range)')
			{
				redirect(site_url("borrower_statement_closed/search?opening_date=$opening_date&closing_date=$closing_date&submit=Search&dstatus=active"));
			}
			if(P('submit') == 'Customers List(Active) [fast](betweem date range)')
			{
				redirect(site_url("borrower_statement_new_closed/search?opening_date=$opening_date&closing_date=$closing_date&agent_id=$agent_id&submit=Search&dstatus=active&limit=5000&start=0"));
			}
			else if(P('submit') == 'Customers List(All)(betweem date range)')
			{
				redirect(site_url("borrower_statement_closed/search?opening_date=$opening_date&closing_date=$closing_date&submit=Search&dstatus=all"));
			}
			else if(P('submit') == 'Customers List(Closed)')
			{
				redirect(site_url("borrower_statement_closed/search?opening_date=$opening_date&closing_date=$closing_date&submit=Search&dstatus=closed"));
			}
			else if(P('submit') == 'With Emails(betweem date range)')
			{
				redirect(site_url("borrower_statement_closed/search?opening_date=$opening_date&closing_date=$closing_date&grps[]=0&cons[]=AND&fields[]=email&operators[]=%21%3D&terms[]=&submit=Search&dstatus=active"));
			}
			else if(P('submit') == 'Without Emails(betweem date range)')
			{
				redirect(site_url("borrower_statement_closed/search?opening_date=$opening_date&closing_date=$closing_date&grps[]=0&cons[]=AND&fields[]=email&operators[]=%3D&terms[]=&submit=Search&dstatus=active"));
			}
			else if(P('submit') == 'Without Emails(ZIP)(betweem date range)')
			{
				redirect(site_url("borrower_statement_closed/bulk_print/$opening_date/$closing_date/false/1/1"));
			}
			else if(P('submit') == 'With Emails(ZIP)(betweem date range)')
			{
				redirect(site_url("borrower_statement_closed/bulk_print/$opening_date/$closing_date/true/1/1"));
			}
			else if(P('submit') == 'Generate Tonight at 9PM')
			{
				set_option("generate_soa_on", date("Y-m-d"));
				set_option("generate_soa_opening_date", $opening_date);
				set_option("generate_soa_closing_date", $closing_date);

				flash_message("Auto generation for SOA from $opening_date to $closing_date set for 9PM on ".date("Y-m-d"));
				goback();
			}
		}
		else if(P('submit') == 'Queue SOA(With Emails)')
		{
			$opening_date = P('opening_date_bs_email');
			$closing_date = P('closing_date_bs_email');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			//$sql="SELECT b.id as bid , b.name as borrower , b.email as email FROM vouchers v force key(primary) LEFT JOIN borrowers b ON v.borrower_id = b.id LEFT JOIN applications ap ON ap.borrower_id = b.id LEFT JOIN disbursements d ON ap.id = d.application_id WHERE b.id IS NOT NULL AND v.date < '$closing_date' AND ((d.status = '0' AND d.date <= '$closing_date') OR (SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) > '$closing_date') AND ap.deleted = 0 AND v.deleted = 0 AND ( b.email != '' and b.email is not null ) GROUP BY bid ORDER BY b.name ASC";
			$sql="SELECT b.id as bid , b.name as borrower , b.email as email FROM borrowers b force key(primary) LEFT JOIN applications ap ON ap.borrower_id = b.id LEFT JOIN disbursements d ON ap.id = d.application_id LEFT JOIN agents a ON ap.vt_user_id = a.vt_user_id WHERE d.date <= '$closing_date' AND ap.id NOT IN(select application_id from repayments_bdr WHERE (status=1 OR goodwill=1) AND deleted = 0) AND ((d.status = '0') OR (SELECT date FROM repayments WHERE application_id = ap.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '$closing_date' OR (SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$opening_date' AND '$closing_date' ORDER BY date ASC LIMIT 1) >= '$opening_date' and (SELECT date FROM repayments_bdr WHERE application_id = ap.id AND deleted = 0 AND date BETWEEN '$opening_date' AND '$closing_date' ORDER BY date DESC LIMIT 1) <= '$closing_date' ) AND ap.deleted = 0 GROUP BY bid ORDER BY b.name ASC";
			$result = $this->db->query($sql) or die($sql);
			$coun=0;
			$bs = $this->load->controller('borrower_statement');
			while($r = mysqli_fetch_assoc($result))
			{
				if(!empty($r['email'])){
					$sql="insert into soa_bulk_mail (opening_date, closing_date, borrower_id, status) values('$opening_date','$closing_date', '".$r['bid']."', 0)";
					$this->db->query($sql) or die($sql);
					$coun++;
					//print get_active_smtp();die();//smtp.mailgun.org
					if(get_active_smtp()=='smtp.mailgun.org'){
						$last_id_string = $this->db->get_last_insert_id();
						$bs->email_borrower_statement_directly($last_id_string);
						
					
					}
					
				}
			}
				if(get_active_smtp()=='smtp.mailgun.org'){
					flash_message($coun. " SOA emails has been sent.");
				}else{
					flash_message($coun. " records sheduled for SOA from $opening_date to $closing_date");
				}
				
				goback();
		}
		else if(P('submit') == 'Get Due Report')
		{
			$closing_date = P('closing_date_interest_paid');
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			$sql="SELECT d.id as did, repayments.account_number,repayments.disbursement_id,borrowers.name, borrowers.uid, SUM(repayments.interest) as interest_paid FROM 
			repayments left join applications on repayments.application_id=applications.id left join borrowers on applications.borrower_id=borrowers.id
			WHERE (repayments.date BETWEEN  '$opening_date' AND '$closing_date') AND repayments.deleted = 0 AND applications.deleted=0 group by repayments.account_number having SUM(repayments.interest) > 0";
			
			$sql="SELECT d.id as did, ag.name as agent, d.date, d.account_number, d.borrower_annual_income, d.amount, 
(SELECT IFNULL(SUM(r.interest), 0) FROM repayments r WHERE disbursement_id = d.id AND cheque_dishonour != 1 AND book_id NOT IN (SELECT id FROM books WHERE name IN('Goodwill Book', 'Bad Debt Book')) AND r.date <= '$closing_date' AND r.deleted = 0) as interest_paid,
(SELECT IFNULL(SUM(ps.interest), 0) FROM payment_schedule ps WHERE disbursement_id = d.id AND ps.deleted = 0 ) as total_interest_ps,
(SELECT IFNULL(SUM(ps.interest), 0) FROM payment_schedule ps WHERE disbursement_id = d.id AND ps.deleted = 0 and ps.date BETWEEN  '2001-01-01' AND '$closing_date') as total_passed_ps,

d.amount - (SELECT IFNULL(SUM(r.amount), 0) FROM repayments r WHERE disbursement_id = d.id AND cheque_dishonour != 1 AND book_id NOT IN (SELECT id FROM books WHERE name IN('Goodwill Book', 'Bad Debt Book')) AND r.date <= '$closing_date' AND r.deleted = 0) as loss,
 b.name as borrower, b.hand_phone, b.home_phone, b.address1, b.address2, b.uid, b.blacklist_date, b.borrower_remarks, b.designation, b.company, b.pincode, c.name as country, 
 d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments r WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND r.date <= '$closing_date' AND r.deleted = 0) as principal_due, 
 (SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) as last_paid_date, 
 d.installment_count as installment_count, tf1.name as payment_frequency 
 
 
 FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id LEFT JOIN borrowers b ON ap.borrower_id=b.id LEFT JOIN time_frequencies tf1 ON d.payment_frequency_id = tf1.id LEFT JOIN countries c ON b.country_id = c.id WHERE 

 
( (d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND date <= '$closing_date' AND deleted = 0)) > 0 OR (SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) > '$closing_date' OR d.status = '0' ) 

AND d.date <= '$closing_date' AND ap.deleted = 0 ORDER BY date DESC, d.id DESC";
			
			$dir = HOMEPATH."/tmp/";
			$file_name='paid_interest.csv';
			$fp = fopen($dir.$file_name, 'w');
			$lender_name = get_option("lender_name");
			fputcsv($fp, array($lender_name));
			$data=array('Interest Due Report');
			fputcsv($fp, $data);
			$data=array('Date','ACCOUNT','ID No.','Customer','Total interest per PS','Total Interest Paid','Balance interest due till selected date', 'Total interest Due per PS','Total Interest Due');
			fputcsv($fp, $data);
			
			$result = $this->db->query($sql) or die($sql);
			$coun=0;
			$total_passed_ps_total=0;
			$interest_paid_total=0;
			$interest_due_till_selected_date_total=0;
			$total_due_per_ps_total=0;
			$interest_due_total=0;
			while($r = mysqli_fetch_assoc($result))
			{
				
				//$sql="SELECT IFNULL(SUM(ps.interest), 0) FROM payment_schedule ps WHERE disbursement_id = ".$r['did']." AND ps.deleted = 0 and ps.date BETWEEN  '2001-01-01' AND '$closing_date'";
				//$total_passed_ps = $this->db->get_first($sql);
				
				
				$total_passed_ps = $r['total_passed_ps'];
				$total_due_per_ps = $r['total_interest_ps'] - $total_passed_ps ;
				
				$interest_paid=$r['interest_paid'];
				$total_interest_ps=$r['total_interest_ps'];
				
				$interest_due_till_selected_date=$total_passed_ps - $interest_paid;
				
				$interest_due=$total_interest_ps - $interest_paid;
				//print "<br>".$total_passed_ps; print "<br>";print $total_interest_ps; 	print "<br>===========<br>"; continue;
				
				//$data=[date('d-m-Y',strtotime($r['date'])),$r['account_number'],$r['uid'],$r['borrower'],$total_interest_ps, $interest_paid, $interest_due];
				
				$data=array(date('d-m-Y',strtotime($r['date'])),$r['account_number'],$r['uid'],$r['borrower'],$total_passed_ps, $interest_paid, $interest_due_till_selected_date, $total_due_per_ps, $interest_due);
				
				fputcsv($fp, $data);
				/*
				$interest_paid_total=$interest_paid_total + $r['interest_paid'];
				$total_interest_ps_total=$total_interest_ps_total + $total_interest_ps;
				$interest_due_total=$interest_due_total + $interest_due;
				*/
				$total_passed_ps_total=$total_passed_ps_total + $total_passed_ps;
				$interest_paid_total=$interest_paid_total + $interest_paid;
				$interest_due_till_selected_date_total=$interest_due_till_selected_date_total + $interest_due_till_selected_date;
				$total_due_per_ps_total=$total_due_per_ps_total + $total_due_per_ps;
				$interest_due_total=$interest_due_total + $interest_due;
				
				
				
			}
			
				$data=array('','','','',$total_passed_ps_total,$interest_paid_total,$interest_due_till_selected_date_total,$total_due_per_ps_total, $interest_due_total);
				fputcsv($fp, $data);
				fclose($fp);
				
				header('Content-Type: application/csv');
				header("Content-Disposition: attachment; filename=$file_name");
				header('Pragma: no-cache');
				readfile($dir.$file_name);
				
				die();
		}
		else if(P('submit') == 'Get Ageing Report All')
		{
			$closing_date = P('closing_date_ar_all');

			redirect(site_url("reports/ageing_report/$closing_date"));
		}
		else if(P('submit') == 'Get Ageing Report All(Excel)')
		{
			$closing_date = P('closing_date_ar_all');

			redirect(site_url("reports/ageing_report/$closing_date/excel"));
		}
		else if(P('submit') == 'Invoice Statement')
		{
			$opening_date = P('opening_date_borrower_statement');
			$closing_date = P('closing_date_borrower_statement');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));

			
			$disbursement_id = P('disbursement_id');
			redirect(site_url("borrower_statement/print_account_statement/$disbursement_id?opening_date=$opening_date&closing_date=$closing_date"));
		}
		else if(P('submit') == 'Invoice Statement(Excel)')
		{
			$opening_date = P('opening_date_borrower_statement');
			$closing_date = P('closing_date_borrower_statement');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));

			$disbursement_id = P('disbursement_id');
			redirect(site_url("borrower_statement/print_account_statement/$disbursement_id/excel?opening_date=$opening_date&closing_date=$closing_date"));
		}
		else if(P('submit') == 'Generate CompanyStatement')
		{
			$year = P('year');
			$quarter = P('quarter');
			
			$o = $this->load->controller('application');
			$o->mlstatement($year, $quarter);
		}
		else if(P('submit') == 'Generate Trial Balance')
		{
			$opening_date = P('opening_date_tb');
			$closing_date = P('closing_date_tb');
			
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			redirect(site_url("trial_balance/search?grps[]=0&cons[]=AND&fields[]=date&operators[]=>%3D&terms[]=$opening_date&grps[]=0&cons[]=AND&fields[]=date&operators[]=<%3D&terms[]=$closing_date&submit=Search&limit=5000"));
		}
		else if(P('submit') == 'Generate Trial Balance(PDF)')
		{
			$opening_date = P('opening_date_tb');
			$closing_date = P('closing_date_tb');
			
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			redirect(site_url("trial_balance/pdf?grps[]=0&cons[]=AND&fields[]=date&operators[]=>%3D&terms[]=$opening_date&grps[]=0&cons[]=AND&fields[]=date&operators[]=<%3D&terms[]=$closing_date&submit=Search&limit=5000"));
		}
		else if(P('submit') == 'Generate Trial Balance(Excel)')
		{
			$opening_date = P('opening_date_tb');
			$closing_date = P('closing_date_tb');
			
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			redirect(site_url("trial_balance/excel?grps[]=0&cons[]=AND&fields[]=date&operators[]=>%3D&terms[]=$opening_date&grps[]=0&cons[]=AND&fields[]=date&operators[]=<%3D&terms[]=$closing_date&submit=Search&limit=5000"));
		}
		else if(P('submit') == 'Generate PL Statement')
		{
			$opening_date = P('opening_date_pl_new');
			$closing_date = P('closing_date_pl_new');
			
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			redirect(site_url("trial_balance/pl_pdf?grps[]=0&cons[]=AND&fields[]=date&operators[]=>%3D&terms[]=$opening_date&grps[]=0&cons[]=AND&fields[]=date&operators[]=<%3D&terms[]=$closing_date&submit=Search&limit=5000"));
		}
		else if(P('submit') == 'Generate PL Statement (Excel)')
		{
			$opening_date = P('opening_date_pl_new');
			$closing_date = P('closing_date_pl_new');
			
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			redirect(site_url("trial_balance/pl_excel?grps[]=0&cons[]=AND&fields[]=date&operators[]=>%3D&terms[]=$opening_date&grps[]=0&cons[]=AND&fields[]=date&operators[]=<%3D&terms[]=$closing_date&submit=Search&limit=5000"));
		}
		else if(P('submit') == 'Generate Agent P/L HTML')
		{
			$opening_date = P('opening_date_apl');
			$closing_date = P('closing_date_apl');

			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			redirect(site_url("agent_profit_loss/agent_pl?opening_date=$opening_date&closing_date=$closing_date&mode=html"));	
			//redirect(site_url("agent_profit_loss/search?grps[]=0&cons[]=AND&fields[]=date&operators[]=>%3D&terms[]=$opening_date&grps[]=0&cons[]=AND&fields[]=date&operators[]=<%3D&terms[]=$closing_date&submit=Search&limit=5000"));		
		}
		else if(P('submit') == 'Generate Agent P/L')
		{
			$opening_date = P('opening_date_apl');
			$closing_date = P('closing_date_apl');

			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			redirect(site_url("agent_profit_loss/search?grps[]=0&cons[]=AND&fields[]=date&operators[]=>%3D&terms[]=$opening_date&grps[]=0&cons[]=AND&fields[]=date&operators[]=<%3D&terms[]=$closing_date&submit=Search&limit=5000"));		
		}
		else if(P('submit') == 'Generate Agent P/L (Excel)')
		{
			$opening_date = P('opening_date_apl');
			$closing_date = P('closing_date_apl');

			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			redirect(site_url("agent_profit_loss/agent_pl?opening_date=$opening_date&closing_date=$closing_date&mode=excel"));
		}
		else if(P('submit') == 'Generate P/L HTML')
		{
			$opening_date = P('opening_date_pl');
			$closing_date = P('closing_date_pl');

			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			redirect(site_url("profit_loss/agent_pl?opening_date=$opening_date&closing_date=$closing_date&mode=html"));	
			//redirect(site_url("agent_profit_loss/search?grps[]=0&cons[]=AND&fields[]=date&operators[]=>%3D&terms[]=$opening_date&grps[]=0&cons[]=AND&fields[]=date&operators[]=<%3D&terms[]=$closing_date&submit=Search&limit=5000"));		
		}
		else if(P('submit') == 'Generate P/L (Excel)')
		{
			$opening_date = P('opening_date_pl');
			$closing_date = P('closing_date_pl');

			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			redirect(site_url("profit_loss/agent_pl?opening_date=$opening_date&closing_date=$closing_date&mode=excel"));
		}
		else if(P('submit') == 'Due(WC)' || P('submit') == 'Due' || P('submit') == "Due + filter < 20 cents" || P('submit') == 'Due and Outstanding(Past)' || P('submit') == 'Due and Outstanding(Current)' || P('submit') == 'Blacklisted')
		{
			$agent_id = P('agent_id');
			$opening_date = P('opening_date_pd') ? P('opening_date_pd') : "00-00-0000";
			$closing_date = P('closing_date_pd') ? P('closing_date_pd') : "00-00-0000";
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			$type = urlencode(P('submit'));
			redirect(site_url("repayment/print_payment_due/$opening_date/$closing_date/$type?agent_id=$agent_id"));
		}
		else if(P('submit') == "New Payment Due Report")
		{
			redirect(site_url("payment_due"));
		}
		else if(P('submit') == "PDR Lite")
		{
			redirect(site_url("payment_due/cache_payment_due"));
		}
		else if(P('submit') == "Overdues without Followup")
		{
			redirect(site_url("payment_due/overdues_without_followup"));
		}
		else if(P('submit') == 'Generate General Ledger')
		{
			$ledger = array('ledger' => P('ledger'),'mode'=>'html');
			$ledger = http_build_query($ledger);
		
			$opening_date = P('opening_date_ggl');
			$closing_date = P('closing_date_ggl');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			redirect(site_url("ledger/general_ledger/$opening_date/$closing_date?$ledger"));
		}
		else if(P('submit') == 'Generate General Ledger(Excel)')
		{
			$ledger = array('ledger' => P('ledger'),'mode'=>'excel');
			$ledger = http_build_query($ledger);
		
			$opening_date = P('opening_date_ggl');
			$closing_date = P('closing_date_ggl');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			redirect(site_url("ledger/general_ledger/$opening_date/$closing_date?$ledger"));
		}
		else if(P('submit') == 'Bank/Cash Book(PDF)')
		{
			$book_id = P('book_id');
		
			$opening_date = P('opening_date_bcb');
			$closing_date = P('closing_date_bcb');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			redirect(site_url("book/print_book/$book_id/$opening_date/$closing_date"));
		}
		else if(P('submit') == 'Bank/Cash Book(HTML)')
		{
			$book_id = P('book_id');
		
			$opening_date = P('opening_date_bcb');
			$closing_date = P('closing_date_bcb');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			redirect(site_url("book/print_book/$book_id/$opening_date/$closing_date/html"));
		}
		else if(P('submit') == 'Bank/Cash Book(Excel)')
		{
			$book_id = P('book_id');
		
			$opening_date = P('opening_date_bcb');
			$closing_date = P('closing_date_bcb');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			redirect(site_url("book/print_book/$book_id/$opening_date/$closing_date/excel"));
		}
		else if(P('submit') == 'Active Invoices')
		{
			
			$opening_date = P('opening_date_loan_report');
			$closing_date = P('closing_date_loan_report');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			redirect(site_url("disbursement/loans/0?opening_date=$opening_date&closing_date=$closing_date"));
		}
		else if(P('submit') == 'All Invoices(Excel)')
		{
			$opening_date = P('opening_date_al');
			$closing_date = P('closing_date_al');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));

			$all_loans_agent_id = P('all_loans_agent_id');
			redirect(site_url("disbursement/all_loans/$all_loans_agent_id?opening_date=$opening_date&closing_date=$closing_date&mode=excel"));
		}
		else if(P('submit') == 'All Invoices(HTML)')
		{
			$opening_date = P('opening_date_al');
			$closing_date = P('closing_date_al');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));

			$all_loans_agent_id = P('all_loans_agent_id');
			redirect(site_url("disbursement/all_loans/$all_loans_agent_id?opening_date=$opening_date&closing_date=$closing_date&mode=html"));
		}
		else if(P('submit') == "Generate Active Invoices on specified date")
		{
			$ason = P('al_ason');
			$ason = iso_date($ason , get_option('date_input_format' , '%d-%m-%Y'));
			redirect(site_url("disbursement/loans/0?ason=$ason"));
		}
		else if(P('submit') == "Generate Active Invoices on specified date(Excel)")
		{
			$ason = P('al_ason');
			$ason = iso_date($ason , get_option('date_input_format' , '%d-%m-%Y'));
			redirect(site_url("disbursement/loans/0/excel?ason=$ason"));
		}
		else if(P('submit') == "Generate Modified Active Invoices")
		{
			$ason = P('mal_ason');
			$ason = iso_date($ason , get_option('date_input_format' , '%d-%m-%Y'));
			redirect(site_url("disbursement/modified_active_loans/?mal_ason=$ason"));
		}
		else if(P('submit') == "Generate Modified Active Invoices(Excel)")
		{
			$ason = P('mal_ason');
			$ason = iso_date($ason , get_option('date_input_format' , '%d-%m-%Y'));
			redirect(site_url("disbursement/modified_active_loans/excel?mal_ason=$ason"));
		}
		else if(P('submit') == 'Closed Invoices')
		{
			$opening_date = P('opening_date_loan_report');
			$closing_date = P('closing_date_loan_report');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));

			
			redirect(site_url("disbursement/loans/1?opening_date=$opening_date&closing_date=$closing_date"));
		}
		else if(P('submit') == 'Bad Debt Invoices')
		{
			$opening_date = P('opening_date_loan_report');
			$closing_date = P('closing_date_loan_report');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			redirect(site_url("disbursement/loans/2?opening_date=$opening_date&closing_date=$closing_date"));
		}
		else if(P('submit') == 'Active Invoices(Excel)')
		{
			$opening_date = P('opening_date_loan_report');
			$closing_date = P('closing_date_loan_report');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			redirect(site_url("disbursement/loans/0/excel?opening_date=$opening_date&closing_date=$closing_date"));
		}
		else if(P('submit') == 'Closed Invoices(Excel)')
		{
			$opening_date = P('opening_date_loan_report');
			$closing_date = P('closing_date_loan_report');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			redirect(site_url("disbursement/loans/1/excel?opening_date=$opening_date&closing_date=$closing_date"));
		}
		else if(P('submit') == 'Bad Debt Invoices(Excel)')
		{
			$opening_date = P('opening_date_loan_report');
			$closing_date = P('closing_date_loan_report');
			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			redirect(site_url("disbursement/loans/2/excel?opening_date=$opening_date&closing_date=$closing_date"));
		}
		else if(P('submit') == 'Blacklisted Invoices')
		{
			$blacklist_reason_id = P('blacklist_reason_id1');
			$status_check = P('status_check');
			redirect(site_url("disbursement/loans/3?showloss=1&blacklist_reason_id=$blacklist_reason_id&status_check=$status_check"));
		}
		else if(P('submit') == 'Blacklisted Invoices(Excel)')
		{
			$blacklist_reason_id = P('blacklist_reason_id1');
			$status_check = P('status_check');
			redirect(site_url("disbursement/loans/3/excel?showloss=1&blacklist_reason_id=$blacklist_reason_id&status_check=$status_check"));
		}
		else if(P('submit') == 'Blacklisted Invoices without Loss')
		{
			$blacklist_reason_id = P('blacklist_reason_id2');
			redirect(site_url("disbursement/blacklisted_loans_without_loss?blacklist_reason_id=$blacklist_reason_id"));
		}
		else if(P('submit') == 'Generate Invoice List')
		{
			$borrower_type_id = P('borrower_type_id');
			redirect(site_url("borrower/borrower_list/$borrower_type_id"));
		}
		else if(P('submit') == 'Generate Monthly Disbursement Report')
		{
			$year = P('mdr_year');
			$month = P('mdr_month');
			
			redirect(site_url("reports/mdr/$year/$month"));
		}
		else if(P('submit') == 'Generate Monthly Repayment Report')
		{
			$year = P('mrr_year');
			$month = P('mrr_month');
			
			redirect(site_url("reports/mrr/$year/$month"));
		}
		else if(P('submit') == 'Repayment Breakdown By Agent')
		{
			$opening_date = iso_date(P('opening_date_rba'), get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date(P('closing_date_rba'), get_option('date_input_format' , '%d-%m-%Y'));
			
			$rba_date_type = iso_date(P('rba_date_type'));
			
			
			
			redirect(site_url("reports/repayment_breakdown_by_agent/$rba_date_type/$opening_date/$closing_date"));
		}
		else if(P('submit') == 'Repayment Breakdown By Agent(Excel)')
		{
			$opening_date = iso_date(P('opening_date_rba'), get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date(P('closing_date_rba'), get_option('date_input_format' , '%d-%m-%Y'));
			$rba_date_type = iso_date(P('rba_date_type'));
			
			redirect(site_url("reports/repayment_breakdown_by_agent/$rba_date_type/$opening_date/$closing_date/excel"));
		}
		else if(P('submit') == "SMS Payment Due")
		{
			$date = P('date_spd');
			redirect(site_url("sms_payment_due?date=$date"));
		}
		else if(P('submit') == "Generate Management Overview Report")
		{
			redirect(site_url("reports/management_overview"));
		}
		else if(P('submit') == "Get Submission Summary Report")
		{
			$opening_date = P('opening_date_gss');
			$closing_date = P('closing_date_gss');
			//echo $opening_date."<br />";
			
			$opening_date = iso_date($opening_date, get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date, get_option('date_input_format' , '%d-%m-%Y'));
			//echo $opening_date."<br />";

			$opening_date = date('d/M/Y', strtotime($opening_date));
			$closing_date = date('d/M/Y', strtotime($closing_date));
			//echo $opening_date."<br />";
			//die();

			redirect(site_url("reports/mlcb_gss?opening_date=$opening_date&closing_date=$closing_date"));
		}
		else if(P('submit') == "Get Loan Payment Details")
		{
			$LonAppNo = P('LonAppNo');
			redirect(site_url("reports/mlcb_load_app_details?LonAppNo=$LonAppNo"));
		}
		else if(P('submit') == "MLCB Payable Submission Summary")
		{
			$dpref = P('dpref');
			redirect(site_url("reports/mlcb_pss/$dpref"));
		}
		else if(P('submit') == "Get Submission Loan Due Report")
		{
			redirect(site_url("reports/mlcb_loan_dues"));
		}
		else if(P('submit') == "Submit Submission Loan Due Report")
		{
			redirect(site_url("reports/zipped_mlcb_loan_dues/1"));
		}
		else if(P('submit') == 'Generate Export')
		{
			$types = P('type');
			$opening_date = P('opening_date_myob');
			$closing_date = P('closing_date_myob');

			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
			
			redirect(site_url("myob_export/export_data/$opening_date/$closing_date/$types/excel"));
		}
		else if(P('submit') == 'Export Nav Data')
		{
			$types = P('type');
			$opening_date = P('opening_date_nav');
			$closing_date = P('closing_date_nav');

			$opening_date = iso_date($opening_date , get_option('date_input_format' , '%d-%m-%Y'));
			$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));

			$sql="SELECT v.* , l.name as ledger , l1.name as book_ledger_id , pt.name as payment_type , lt.name as account_type , CASE transaction_type WHEN 'P' THEN 'Payment' WHEN 'R' THEN 'Receipt' END as transaction_type , CASE pay_type WHEN 'D' THEN 'Disbursement' WHEN 'O' THEN 'Other' WHEN 'R' THEN 'Repayment' END as pay_type , IF(round(IF(transaction_type='P', amount, '') - IF(transaction_type='R', amount, ''), 2) > 0, round(IF(transaction_type='P', amount, '') - IF(transaction_type='R', amount, ''), 2), '') as debit , IF(round(IF(transaction_type='P', amount, '') - IF(transaction_type='R', amount, ''), 2) < 0, round(IF(transaction_type='R', amount, '') - IF(transaction_type='P', amount, ''), 2), '') as credit , IF((SELECT id FROM borrowers WHERE ledger_id = l.id) != '', 'Trade Debtors', l.name) as ledger_alias , IF(round(IF(transaction_type='P', amount, '') - IF(transaction_type='R', amount, ''), 2) > 0, round(IF(transaction_type='P', amount, '') - IF(transaction_type='R', amount, ''), 2), '') - IF(round(IF(transaction_type='P', amount, '') - IF(transaction_type='R', amount, ''), 2) < 0, round(IF(transaction_type='R', amount, '') - IF(transaction_type='P', amount, ''), 2), '') as balance FROM vouchers v LEFT JOIN ledgers l ON v.ledger_id=l.id LEFT JOIN ledgers l1 ON v.book_ledger_id=l1.id LEFT JOIN ledger_types lt ON l1.ledger_type_id=lt.id LEFT JOIN payment_types pt ON v.payment_type_id=pt.id WHERE v.cheque_dishonour != '1' and v.deleted = 0 AND ( v.date >= '$opening_date' ) AND ( v.date <= '$closing_date' ) AND ( IF((SELECT id FROM borrowers WHERE ledger_id = l.id) != '', 'Trade Debtors', l.name) = 'Trade Debtors' ) ";
			$result = $this->db->query($sql) or die($sql);
			$coun=0;
			$summary=array();
			$k="Trade Debtors";
			while($r = mysqli_fetch_assoc($result))
			{
				$summary[$r['book_ledger_id']]=$summary[$r['book_ledger_id']] + $r['balance'];
				$summary[$k]=$summary[$k] + $r['balance'];
				
			}
			$dir = HOMEPATH."/files/NAV_TEMPLATE/";
			
			$fileArray=array();
			//$fileArray = scandir($dir, 1);
			$fileArray=$this->listFolderFiles($dir);
			$fileArray=$this->array_flatten($fileArray);
			
			$zip = "files/NAV/nav.zip";
			$xlsx = "files/NAV/nav.xlsx";
			$xml=file_get_contents("files/NAV_XML/sharedStrings.xml");
			unlink($xlsx);
			
			//print "<pre>";print_r($summary);die();	
		
			$xml=str_replace('DOCUMENTNO1','GJAR1217001',$xml);
			$xml=str_replace('DOCUMENTNO2','GJAR1217001',$xml);
			$xml=str_replace('DOCUMENTNO3','GJAR1217001',$xml);
			$xml=str_replace('DOCUMENTNO4','GJAR1217001',$xml);
			$xml=str_replace('DOCUMENTNO5','GJAR1217001',$xml);
			$xml=str_replace('DOCUMENTNO6','GJAR1217001',$xml);
			$xml=str_replace('DOCUMENTNO7','GJAR1217001',$xml);
			
			$found=0;
			$lineNo=0;
			foreach($summary as $key=>$value){
				$lineNo=$lineNo + 10000;
				$pos = stripos($key, 'HQ');
				if ($pos !== false) {
					$xml=str_replace('DATE1',date('d-m-Y',strtotime($closing_date)), $xml);
					$xml=str_replace('DESCRIPTION1',"Movement for the period (Refer to Ml software)- ".date('MY',strtotime($closing_date)),$xml);
					$xml=str_replace('AMOUNT1',!empty($value)?number_format(-1 * abs($value),2):'',$xml);
					
					$counter++;
					$found=1;
				}
			}	
			
			if($found==0){
					$xml=str_replace('DATE1',date('d-m-Y',strtotime($closing_date)), $xml);
					$xml=str_replace('DESCRIPTION1',"Movement for the period (Refer to Ml software)- ".date('MY',strtotime($closing_date)),$xml);
					$xml=str_replace('AMOUNT1','',$xml);
					
					$counter++;
			}		
			

			$found=0;
			foreach($summary as $key=>$value){
				$pos = stripos($key, 'ML');
				if ($pos !== false) {
					$xml=str_replace('DATE2',date('d-m-Y',strtotime($closing_date)), $xml);
					$xml=str_replace('DESCRIPTION2',"Movement for the period (Refer to Ml software)- ".date('MY',strtotime($closing_date)),$xml);
					$xml=str_replace('AMOUNT2',!empty($value)?number_format(-1 * abs($value),2):'',$xml);
					
					$counter++;
					$found=1;
				}
			}	
			if($found==0){
					$xml=str_replace('DATE2',date('d-m-Y',strtotime($closing_date)), $xml);
					$xml=str_replace('DESCRIPTION2',"Movement for the period (Refer to Ml software)- ".date('MY',strtotime($closing_date)),$xml);
					$xml=str_replace('AMOUNT2','',$xml);
					$counter++;
			}				

			$found=0;
			foreach($summary as $key=>$value){
				$pos = stripos($key, 'Cash');
				if ($pos !== false) {
					$xml=str_replace('DATE3',date('d-m-Y',strtotime($closing_date)), $xml);
					$xml=str_replace('DESCRIPTION3',"Cash on hand for loan- ".date('MY',strtotime($closing_date)),$xml);
					$xml=str_replace('AMOUNT3',!empty($value)?number_format(-1 * abs($value),2):'',$xml);
					$counter++;
					$found=1;
				}
			}	
			if($found==0){
					$xml=str_replace('DATE3',date('d-m-Y',strtotime($closing_date)), $xml);
					$xml=str_replace('DESCRIPTION3',"Cash on hand for loan- ".date('MY',strtotime($closing_date)),$xml);
					$xml=str_replace('AMOUNT3','',$xml);
					$counter++;
			}				
			
			
			$found=0;
			foreach($summary as $key=>$value){
				$pos = stripos($key, 'Debtors');
				if ($pos !== false) {
					$xml=str_replace('DATE4',date('d-m-Y',strtotime($closing_date)), $xml);
					$xml=str_replace('DESCRIPTION4',"Trade Debtors (Refer to Ml software)- ".date('MY',strtotime($closing_date)),$xml);
					$xml=str_replace('AMOUNT4',!empty($value)?number_format(-1 * abs($value),2):'',$xml);
					
					$counter++;
					$found=1;
				}
			}	
			if($found==0){
					$xml=str_replace('DATE4',date('d-m-Y',strtotime($closing_date)), $xml);
					$xml=str_replace('DESCRIPTION4',"Trade Debtors (Refer to Ml software)- ".date('MY',strtotime($closing_date)),$xml);
					$xml=str_replace('AMOUNT4','',$xml);
					$counter++;
			}				


			$found=0;
			foreach($summary as $key=>$value){
				//$pos = stripos($key, 'Cash');
				if (trim(strtolower($key))=='interest') {
					$xml=str_replace('DATE5',date('d-m-Y',strtotime($closing_date)), $xml);
					$xml=str_replace('DESCRIPTION5',"Interest income- ".date('MY',strtotime($closing_date)),$xml);
					$xml=str_replace('AMOUNT5',!empty($value)?number_format(-1 * abs($value),2):'',$xml);
					
					$counter++;
					$found=1;
				}
			}	
			if($found==0){
					$xml=str_replace('DATE5',date('d-m-Y',strtotime($closing_date)), $xml);
					$xml=str_replace('DESCRIPTION5',"Interest income- ".date('MY',strtotime($closing_date)),$xml);
					$xml=str_replace('AMOUNT5','',$xml);
					$counter++;
			}				

			$found=0;
			foreach($summary as $key=>$value){
				$pos = stripos($key, 'Late');
				if ($pos !== false) {
					$xml=str_replace('DATE6',date('d-m-Y',strtotime($closing_date)), $xml);
					$xml=str_replace('DESCRIPTION6',"Late Interest income- ".date('MY',strtotime($closing_date)),$xml);
					$xml=str_replace('AMOUNT6',!empty($value)?number_format(-1 * abs($value),2):'',$xml);
					
					$counter++;
					$found=1;
				}
			}	
			if($found==0){
					$xml=str_replace('DATE6',date('d-m-Y',strtotime($closing_date)), $xml);
					$xml=str_replace('DESCRIPTION6',"Late Interest income- ".date('MY',strtotime($closing_date)),$xml);
					$xml=str_replace('AMOUNT6','',$xml);
					$counter++;
			}				
			$found=0;
			foreach($summary as $key=>$value){
				$pos = stripos($key, 'Permit');
				if ($pos !== false) {
					$xml=str_replace('DATE7',date('d-m-Y',strtotime($closing_date)), $xml);
					$xml=str_replace('DESCRIPTION7',"Permits Fees- ".date('MY',strtotime($closing_date)),$xml);
					$xml=str_replace('AMOUNT7',!empty($value)?number_format(-1 * abs($value),2):'',$xml);
					
					$counter++;
					$found=1;
				}
			}	
			if($found==0){
					$xml=str_replace('DATE7',date('d-m-Y',strtotime($closing_date)), $xml);
					$xml=str_replace('DESCRIPTION7',"Permits Fees- ".date('MY',strtotime($closing_date)),$xml);
					$xml=str_replace('AMOUNT7',!empty($value)?number_format(-1 * abs($value),2):'',$xml);
					$counter++;
			}				
			file_put_contents("files/NAV_TEMPLATE/xl/sharedStrings.xml", $xml);
			if(is_file($xlsx)){
				unlink($xlsx);
			}
			$this->zipFile($dir,$zip, false);
			rename($zip, $xlsx);
			//die('done');
			
		$file = $xlsx;
		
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
			die("The NAV Report: $file doesn't exist");
		}		
			//print "<pre>"; print_r($summary);die();
			//redirect(site_url("reports/export_nav?opening_date=$opening_date&closing_date=$closing_date"));
		}
		else
		{
			$this->load->view('reports/generate');
		}
	}
	
	function mdr($year, $month)
	{
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";

		$date_filter = "$year$month";
		
		$sql = "SELECT 
		SUM(r.amount) as repayments, 
		SUM(r.principal) as principal, 
		SUM(r.interest) as interest, 
		SUM(r.late_interest) as late_interest, 
		SUM(r.late_fee) as late_fee, 
		SUM(r.legal_fee) as legal_fee, 
		SUM(r.renewal_fee) as renewal_fee,
		SUM(r.acceptance_fee) as acceptance_fee, 
		SUM(r.contract_variation_fee) as contract_variation_fee, 
		SUM(r.cheque_dishonoured_fee) as cheque_dishonoured_fee, 
		SUM(r.termination_fee) as termination_fee
		FROM repayments r 
		LEFT JOIN applications ap ON r.application_id = ap.id 
		WHERE date_format(r.date, '%Y%m') = '$date_filter' $ro_where AND r.deleted = 0";
		$result = $this->db->query($sql);
		$data = mysqli_fetch_assoc($result);
		
		$sql = "
		SELECT SUM(d.amount) 
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		WHERE date_format(d.date, '%Y%m') = '$date_filter' $ro_where AND ap.deleted = 0";
		$data['disbursements'] = $this->db->get_first($sql);
		
		$sql = "
		SELECT b.id , b.name as book, SUM(book_amount) as amount 
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN books b ON d.book_id = b.id 
		WHERE date_format(d.date, '%Y%m') = '$date_filter' $ro_where AND ap.deleted = 0 
		GROUP BY book_id
		UNION
		SELECT b.id , b.name as book, SUM(book_amount1) as amount 
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN books b ON d.book_id1 = b.id 
		WHERE date_format(d.date, '%Y%m') = '$date_filter' $ro_where AND ap.deleted = 0 
		GROUP BY book_id1
		";
		$result = $this->db->query($sql) or die($sql);
		while($r = mysqli_fetch_assoc($result))
		{
			if($r['book']) $books[$r['book']] += $r['amount'];
		}
		
		$data['books'] = $books;
		
		$data['year'] = $year;
		$data['month'] = $month;
		$data['lender_name'] = get_option("lender_name");
		
		$this->load->view('pdf/mdr', $data);
	}
	
	function mrr($year, $month)
	{
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";

		$date_filter = "$year$month";
		
		$sql = "SELECT 
		SUM(r.amount) as repayments, 
		SUM(r.principal) as principal, 
		SUM(r.interest) as interest, 
		SUM(r.acceptance_fee) as acceptance_fee, 
		SUM(r.renewal_fee) as renewal_fee, 
		SUM(r.late_fee) as late_fee, 
		SUM(r.contract_variation_fee) as contract_variation_fee, 
		SUM(r.cheque_dishonoured_fee) as cheque_dishonoured_fee, 
		SUM(r.termination_fee) as termination_fee, 
		SUM(r.legal_fee) as legal_fee, 
		SUM(r.late_interest) as late_interest, 
		IF(d.date >= '2012-04-01', 'after', 'before') as date_filter, b.name as book, a.name as agent
		FROM repayments r
		LEFT JOIN disbursements d ON r.disbursement_id = d.id 
		LEFT JOIN books b ON r.book_id = b.id 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN agents a ON ap.vt_user_id = a.vt_user_id 
		WHERE date_format(r.date, '%Y%m') = '$date_filter' $ro_where AND r.deleted = 0
		GROUP BY date_filter, book, agent";
		//echo $sql."<br /><br />";
		//die($sql);
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				if($r['repayments'] > 0)
				{
					$total_repayments += $r['repayments'];
					$key = $r['book']."_".$r['agent'];
				
					if($r['date_filter'] != $previous_date_filter && $previous_date_filter)
					{
						$total_key = $previous_book."_total";
						$repayments[$previous_date_filter][$total_key] = $bank_totals;
						$bank_totals = array();
					}
					else if(($r['book'] != $previous_book && $previous_book))
					{
						$total_key = $previous_book."_total";
						$repayments[$r['date_filter']][$total_key] = $bank_totals;
						$bank_totals = array();
					}
				
					$repayments[$r['date_filter']][$key] = $r;
					$data['book_count'][$r['date_filter']][$r['book']]++;
					$data['book_amount'][$r['date_filter']][$r['book']] += $r['repayments'];
				
				
					$repayments['total'] = $total_repayments;
				
					$bank_totals['repayments'] += $r['repayments'];
					$bank_totals['principal'] += $r['principal'];
					$bank_totals['interest'] += $r['interest'];
					$bank_totals['acceptance_fee'] += $r['acceptance_fee'];
					$bank_totals['renewal_fee'] += $r['renewal_fee'];
					$bank_totals['late_fee'] += $r['late_fee'];
					$bank_totals['contract_variation_fee'] += $r['contract_variation_fee'];
					$bank_totals['cheque_dishonoured_fee'] += $r['cheque_dishonoured_fee'];
					$bank_totals['termination_fee'] += $r['termination_fee'];
					$bank_totals['legal_fee'] += $r['legal_fee'];
					$bank_totals['late_interest'] += $r['late_interest'];
					$bank_totals['date_filter'] = $r['date_filter'];
					$bank_totals['book'] = $r['book'];
					$bank_totals['agent'] = "Total";
				
					$previous_book = $r['book'];
					$previous_date_filter = $r['date_filter'];
				}
			}
			$total_key = $previous_book."_total";
			$repayments[$previous_date_filter][$total_key] = $bank_totals;
			$data['book_count'][$r['date_filter']][$r['book']]++;
			$bank_totals = array();
		}
		$data['year'] = $year;
		$data['month'] = $month;
		$data['repayments'] = $repayments;
		$data['lender_name'] = get_option("lender_name");
		$this->load->view('pdf/mrr', $data);
	}

	function repayment_breakdown_by_agent($rba_date_type,$opening_date, $closing_date, $type = 'pdf')
	{
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
		
		// SUM(r.legal_fee+r.acceptance_fee+r.contract_variation_fee+r.cheque_dishonoured_fee+r.termination_fee+r.renewal_fee+r.late_fee) as permit_fee2,
		$based_date_type='DATE(r.date)';
		if($rba_date_type=='receipt_date')$based_date_type='r.date';
		$sql = "SELECT 
		r.receipt_number, 
		ap.account_number, 
		r.date as receipt_date, 
		b.name as borrower, 
		IFNULL(a.name, 'No Agent') as agent, 
		r.principal, 
		r.interest, 
		r.acceptance_fee, 
		r.late_interest, 
		r.late_fee, 
		r.permit_fee, 
		r.amount, 
		b.uid as uid ,
		pt.name as PaymentType,
		b1.name as book,
		CONCAT(vu.first_name, ' ', vu.last_name) as receipt_creator,
		r.created_on as repayment_date
		FROM repayments r 
		LEFT JOIN applications ap ON r.application_id=ap.id 
		LEFT JOIN disbursements d ON r.disbursement_id=d.id 
		LEFT JOIN borrowers b ON ap.borrower_id = b.id 
		LEFT JOIN books b1 ON b1.id=r.book_id 
		LEFT JOIN vt_users vu ON r.vt_user_id=vu.id 
		LEFT JOIN agents a ON a.vt_user_id=ap.vt_user_id 
		LEFT JOIN payment_types pt ON d.payment_type_id = pt.id
		WHERE $based_date_type >= '$opening_date' AND $based_date_type <= '$closing_date' $ro_where AND r.deleted = 0
		ORDER BY agent,borrower,ap.account_number
		";
		//echo $sql."<br /><br />";
		//die($sql);
		$result = $this->db->query($sql);
		$r_with_agents = $r_no_agent = array();
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				if($prev_agent != $r['agent']) {
					$prev_agent = $r['agent'];
				}
				if($r['agent'] != 'No Agent') $r_with_agents[$prev_agent][] = $r;
				if($r['agent'] == 'No Agent') $r_no_agent[$prev_agent][] = $r;
			}
		}
		$data['lender_name'] = get_option("lender_name");
		$data['opening_date'] = showdate($opening_date, get_option('date_display_format' , '%d-%m-%Y'));
		$data['closing_date'] = showdate($closing_date, get_option('date_display_format' , '%d-%m-%Y'));
		
		ksort($r_with_agents, SORT_FLAG_CASE); //case insensitive
		$data['repayments'] = $repayments = $r_with_agents + $r_no_agent;
		
		//get the last agent's name in the list in order to identify the last list with Agent to trigger showing of grand total
		end($r_with_agents);
		$last_agent_name = key($r_with_agents);
		
		if($type == 'pdf')
		{
			$this->load->view('pdf/repayment_breakdown_by_agent', $data);
		}
		elseif($type == 'excel')
		{
			//generate spreadsheet
			require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
			// echo ; die;
			$excel = new PHPExcel();
			$sheet = $excel->getActiveSheet();
			
			//set header columns
			$sheet->setCellValue("A3", "#");
			$sheet->setCellValue("B3", "R No.");
			$sheet->setCellValue("C3", "ACCOUNT");
			$sheet->setCellValue("D3", "Repayment Date");
			$sheet->setCellValue("E3", "Customer");
			$sheet->setCellValue("F3", "Agent");
			$sheet->setCellValue("G3", "Receipt Creator");
			$sheet->setCellValue("H3", "Receipt Date");
			$sheet->setCellValue("I3", "Principal");
			$sheet->setCellValue("J3", "Interest");
			$sheet->setCellValue("K3", "AF");
			$sheet->setCellValue("L3", "LI");
			$sheet->setCellValue("M3", "LF");
			$sheet->setCellValue("N3", "Permit Fee");
			$sheet->setCellValue("O3", "Amount");
			$sheet->setCellValue("P3", "Payment Type");
			$sheet->setCellValue("Q3", "Book");
			$sheet->setCellValue("R3", "Uid");
			
			$sheet->freezePane('A4');
			$sheet->getStyle("A3:R3")->getFont()->setBold(true);
			
			$rcnt = 3;
			$principal = $interest = $acceptance_fee = $late_interest = $late_fee = $permit_fee = $amount = 0;
			foreach($repayments as $agent => $repayments_by_agent) 
			{
				$rcnt++;
				$sheet->setCellValue("A$rcnt", $agent);
				$sheet->getStyle("A$rcnt")->getFont()->setBold(true);
				
				$format_start = $rcnt + 1;
				$cnt = 0;
				foreach($repayments_by_agent as $key => $r) 
				{
					$rcnt++;
					$cnt++;
					$sheet->setCellValue("A$rcnt", $cnt);
					$sheet->setCellValue("B$rcnt", $r['receipt_number']);
					$sheet->setCellValue("C$rcnt", $r['account_number']);
					$sheet->setCellValue("D$rcnt", showdate($r['repayment_date'], get_option('date_display_format' , '%d-%m-%Y')));
					$sheet->setCellValue("E$rcnt", $r['borrower']);					
					$sheet->setCellValue("F$rcnt", $r['agent']);					
					$sheet->setCellValue("G$rcnt", $r['receipt_creator']);
					$sheet->setCellValue("H$rcnt", showdate($r['receipt_date'], get_option('date_display_format' , '%d-%m-%Y')));
					$sheet->setCellValue("I$rcnt", $r['principal']);
					$sheet->setCellValue("J$rcnt", $r['interest']);
					$sheet->setCellValue("K$rcnt", $r['acceptance_fee']);
					$sheet->setCellValue("L$rcnt", $r['late_interest']);
					$sheet->setCellValue("M$rcnt", $r['late_fee']);
					$sheet->setCellValue("N$rcnt", $r['permit_fee']);
					
					$sheet->setCellValue("O$rcnt", $r['amount']);
					$sheet->setCellValue("P$rcnt", $r['PaymentType']);
					$sheet->setCellValue("Q$rcnt", $r['book']);
					$sheet->setCellValue("R$rcnt", $r['uid']);
				
					//calculate totals
					$principal += $r['principal'];
					$interest += $r['interest'];
					$acceptance_fee += $r['acceptance_fee'];
					$late_interest += $r['late_interest'];
					$late_fee += $r['late_fee'];
					$permit_fee += $r['permit_fee'];
					$amount += $r['amount'];
				}
				
				if($agent != 'No Agent') 
				{
					$total_principal += $principal;
					$total_interest += $interest;
					$total_acceptance_fee += $acceptance_fee;
					$total_late_interest += $late_interest;
					$total_late_fee += $late_fee;
					$total_permit_fee += $permit_fee;
					$total_amount += $amount;
				}
				else
				{
					$no_agent_principal = $principal;
					$no_agent_interest = $interest;
					$no_agent_acceptance_fee = $acceptance_fee;
					$no_agent_late_interest = $late_interest;
					$no_agent_late_fee = $late_fee;
					$no_agent_permit_fee = $permit_fee;
					$no_agent_amount = $amount;
				}
				
				$rcnt++;
				$sheet->setCellValue("H$rcnt", "Total");
				$sheet->setCellValue("I$rcnt", $principal);
				$sheet->setCellValue("J$rcnt", $interest);
				$sheet->setCellValue("K$rcnt", $acceptance_fee);
				$sheet->setCellValue("L$rcnt", $late_interest);
				$sheet->setCellValue("M$rcnt", $late_fee);
				$sheet->setCellValue("N$rcnt", $permit_fee);
				$sheet->setCellValue("O$rcnt", $amount);
				$sheet->getStyle("H$rcnt:O$rcnt")->getFont()->setBold(true);
				$sheet->getStyle("A$rcnt:R$rcnt")->getFill()->applyFromArray(array('type' => PHPExcel_Style_Fill::FILL_SOLID,'startcolor' => array('rgb' => 'ddd9c3')));
				
				$principal = $interest = $acceptance_fee = $late_interest = $late_fee = $permit_fee = $amount = 0;
				
				$format_end = $rcnt;
				// $sheet->setCellValue("A$rcnt", "G$format_start:M$format_end");
				
				$sheet->getStyle("I$format_start:O$format_end")->getNumberFormat()->setFormatCode("#,##0.00");
				$sheet->getStyle("B$format_start:C$format_end")->getNumberFormat()->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_TEXT );
				
				//display grand total but not including 'No Agent'
				if($agent == $last_agent_name)
				{
					$rcnt++;
					$sheet->setCellValue("H$rcnt", "Grand Total");
					$sheet->setCellValue("I$rcnt", $total_principal);
					$sheet->setCellValue("J$rcnt", $total_interest);
					$sheet->setCellValue("K$rcnt", $total_acceptance_fee);
					$sheet->setCellValue("L$rcnt", $total_late_interest);
					$sheet->setCellValue("M$rcnt", $total_late_fee);
					$sheet->setCellValue("N$rcnt", $total_permit_fee);
					$sheet->setCellValue("O$rcnt", $total_amount);
					$sheet->getStyle("H$rcnt:O$rcnt")->getFont()->setBold(true);
					$sheet->getStyle("A$rcnt:R$rcnt")->getFill()->applyFromArray(array('type' => PHPExcel_Style_Fill::FILL_SOLID,'startcolor' => array('rgb' => '6666ff')));
					
					$format_end = $rcnt;
					
					$sheet->getStyle("I$format_start:O$format_end")->getNumberFormat()->setFormatCode("#,##0.00");
					$sheet->getStyle("B$format_start:C$format_end")->getNumberFormat()->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_TEXT );
				}
			}
			
			
			//display grand total including 'No Agent'
			$rcnt++;
			$sheet->setCellValue("H$rcnt", "Grand Total");
			$sheet->setCellValue("I$rcnt", $total_principal+$no_agent_principal);
			$sheet->setCellValue("J$rcnt", $total_interest+$no_agent_interest);
			$sheet->setCellValue("K$rcnt", $total_acceptance_fee+$no_agent_acceptance_fee);
			$sheet->setCellValue("L$rcnt", $total_late_interest+$no_agent_late_interest);
			$sheet->setCellValue("M$rcnt", $total_late_fee+$no_agent_late_fee);
			$sheet->setCellValue("N$rcnt", $total_permit_fee+$no_agent_permit_fee);
			$sheet->setCellValue("O$rcnt", $total_amount+$no_agent_amount);
			$sheet->getStyle("H$rcnt:O$rcnt")->getFont()->setBold(true);
			$sheet->getStyle("A$rcnt:R$rcnt")->getFill()->applyFromArray(array('type' => PHPExcel_Style_Fill::FILL_SOLID,'startcolor' => array('rgb' => '6666ff')));
			
			$format_end = $rcnt;
			
			//format the last row grand total.
			$sheet->getStyle("I$format_end:O$format_end")->getNumberFormat()->setFormatCode("#,##0.00");
			$sheet->getStyle("B$format_end:C$format_end")->getNumberFormat()->setFormatCode( PHPExcel_Style_NumberFormat::FORMAT_TEXT );
			
			
			//focus to this cell
			$sheet->setSelectedCell("A3");
			
			//auto resize all cols
			foreach(array('A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R') as $col) {
				$sheet->getColumnDimension($col)->setAutoSize(true);
			}
			
			$sheet->getStyle("A3:R$rcnt")->applyFromArray(array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN))));

			$sheet->setCellValue("A1", $data['lender_name']);
			$sheet->mergeCells("A1:J1");
			$sheet->setCellValue("A2", "Repayment Breakdown By Agent From {$data['opening_date']} to {$data['closing_date']}");
			$sheet->mergeCells("A2:J2");
			
			$excel->getActiveSheet()->getStyle("A1:AZ$rcnt")->getFont()->setSize(10);
			$excel->getActiveSheet()->getStyle("A2:AZ2")->getFont()->getColor()->setARGB('FF466B9E');
			$excel->getActiveSheet()->getStyle("A1:AZ3")->getFont()->setBold(true);

			$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
			$write_path = "files/Repayment Breakdown By Agent.xls";
			$writer->save( $write_path );
			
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
				die("Repayment Breakdown Report by Agent: $file doesn't exist");
			}
		}
	}

	function management_overview()
	{
		$current_date = date("Y-m-d");
		//die($current_date);

		//loan sql
		$loans_sql = 
		"SELECT ag.name as agent, COUNT(d.id) as loan_count, SUM(d.amount) as loan_amount, SUM(IF(d.borrower_annual_income < 30000.00, 1, 0)) as low_income_loans

		FROM applications ap
		LEFT JOIN disbursements d ON ap.id = d.application_id 
		LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id 

		WHERE d.date = '$current_date' AND ap.deleted = 0 
		GROUP BY ag.id
		";
		//die($loans_sql);
		$result = $this->db->query($loans_sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$agents[$r['agent']]['loan_count'] = $r['loan_count'];
				$agents[$r['agent']]['loan_amount'] = $r['loan_amount'];
				$agents[$r['agent']]['low_income_loans'] = $r['low_income_loans'];
			}
		}

		//repayments sql
		$repayments_sql = 
		"SELECT ag.name as agent, SUM(r.amount) as repayments
		FROM repayments r
		LEFT JOIN applications ap ON r.application_id = ap.id
		LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id 

		WHERE r.date = '$current_date' AND r.deleted = 0
		GROUP BY ag.id
		";
		//die($repayments_sql);
		$result = $this->db->query($repayments_sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$agents[$r['agent']]['repayments'] = $r['repayments'];
			}
		}

		$total_overdues = $this->db->get_first("SELECT COUNT(*) FROM");

		//print_r($agents);
		load_helper("letter_head");
		$letter_head = letter_head();
		
		//prepare content in html format
		$content = $letter_head;
		$content .= "<h2 class=\"align_center\">Management Overview report for $current_date</h2>";

		$content .= "<table class=\"listing\">";
		$content .= "
		<tr>
			<th>Agent</th>
			<th width=\"50\">Loans</th>
			<th width=\"50\">Loan Amount</th>
			<th width=\"150\">Low Income Loans</th>
			<th width=\"150\">Repayments</th>
		</tr>
		";
		foreach($agents as $a => $b)
		{
			$content .= "
			<tr>
				<th>$a</th>
				<td width=\"50\">{$b['loan_count']}</td>
				<td width=\"50\">{$b['loan_amount']}</td>
				<td width=\"150\">{$b['low_income_loans']}</td>
				<td width=\"150\">{$b['repayments']}</td>
			</tr>
			";
		}
		$content .= "</table>";
		//die($content);

		//mpdf - covert html to pdf
		load_helper("mpdf");
		$destination = "";
		mpdf($destination, $content, true);
	}
	
	function daily_breakdown(){
		$opening_date = isset($_GET['d1']) ? $_GET['d1'] : null;
		$closing_date = isset($_GET['d2']) ? $_GET['d2'] : null;

		//disbursement/out sql
		$out_sql = 
		"SELECT d.date as 'Date', SUM(d.amount)*-1 as 'Amount', ag.name as 'Agent', b.name as 'Book'
		FROM disbursements d

		LEFT JOIN applications ap ON ap.id=d.application_id
		LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id
		LEFT JOIN books b ON b.id=d.book_id

		WHERE ( d.date >= '$opening_date' ) AND ( d.date <= '$closing_date' ) AND ap.deleted = 0 
		GROUP by ag.name, d.date, b.name
		ORDER BY d.date ASC
		";
		$out_result = $this->db->get_rows($out_sql) or die("No disbursements retrieved.");

		//repayments/in sql
		$in_sql = 
		"SELECT r.date as 'Date', SUM(r.amount) as 'Amount', ag.name as 'Agent', b.name as 'Book'
		FROM repayments r

		LEFT JOIN applications ap ON ap.id=r.application_id
		LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id
		LEFT JOIN books b ON b.id=r.book_id

		WHERE ( r.date >= '$opening_date' ) AND ( r.date <= '$closing_date' ) AND b.name != 'Bad Debt Book' AND b.name != 'Goodwill Book' AND r.deleted = 0
		GROUP by ag.name, r.date, b.name
		ORDER BY r.date ASC
		";
		$in_result = $this->db->get_rows($in_sql) or die("No repayments retrieved.");

		//combine arrays
		$results = array();
		$results = array_merge($in_result, $out_result);
		//die(print_r($results));

		//agent/book totals sql results
		$agents_sql = "SELECT DISTINCT Agent FROM ((".$in_sql.") UNION ALL (".$out_sql.")) A ORDER BY Date, Agent ASC";
		$agents = $this->db->get_rows($agents_sql);

		$books_sql = "SELECT DISTINCT Book FROM ((".$in_sql.") UNION ALL (".$out_sql.")) A ORDER BY Book ASC";
		$books = $this->db->get_rows($books_sql);
		
		//organize records into an associative array
		$current_date = $opening_date;
		while($current_date <= $closing_date){
			foreach($results as $i => $r){
				if($current_date == $r['Date']){
					if($r['Amount'] > 0) {
						$in_transactions[] = array( "agent" => $r['Agent'],
												"book" => $r['Book'],
												"amount" => $r['Amount']
											  );
						$total_in += $r['Amount'];
					}
					else{
						$out_transactions[] = array( "agent" => $r['Agent'],
												"book" => $r['Book'],
												"amount" => $r['Amount']
											  );
						$total_out += $r['Amount'];
					}
					$data["$current_date"] = array(
													"in_transactions" => $in_transactions,
								   					"out_transactions" => $out_transactions,
												    "total_in"  => $total_in, 
				                  				    "total_out" => $total_out
								  			);
				}
			}
			unset($in_transactions);
			unset($out_transactions);
			$total_in = 0.00;
			$total_out = 0.00;

			$current_date = date ("Y-m-d", strtotime("+1 day", strtotime($current_date)));
		}

		//generate spreadsheet
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		
		$excel = new PHPExcel();
		$sheet = $excel->getActiveSheet();

		$row = 5;
		$ctr = 0;
		$total_breakdown = array();

		foreach ($data as $date => $trans) { //loop through $date[]
			$ctr++;
			$agent_in = $agent_out = $book_total_in = 0.00;
			$column = 'A';
			$date = new DateTime($date);
			$date = PHPExcel_Shared_Date::PHPToExcel($date);
			$sheet->setCellValue("$column$row", $date);
			$column = 'B';
			$sheet->setCellValue("$column$row", 'IN');
			$row++;
			$sheet->setCellValue("$column$row", 'OUT');
			$row--;

			foreach ($agents as $ag) { //loop through all distinct agents
				$row--;
				if($ctr <= 1){
					$row--;
					$column = PHPExcel_Cell::columnIndexFromString($column); //convert to index
					$span = $column + count($books) - 1;
					$span = PHPExcel_Cell::stringFromColumnIndex($span);
					$column = PHPExcel_Cell::stringFromColumnIndex($column); //increment col+1
					$sheet->setCellValue("$column$row", $ag['Agent']);
					$sheet->getStyle("$column$row")->getFont()->setBold(true);
					$sheet->getStyle("$column$row")->getFont()->setUnderline(PHPExcel_Style_Font::UNDERLINE_SINGLE);
					//$sheet->getStyle("$column$row")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
					$sheet->mergeCells("$column$row:$span$row");
					$column = PHPExcel_Cell::columnIndexFromString($column); //convert to index
					$column = PHPExcel_Cell::stringFromColumnIndex($column-2); //increment col+1
					$row++;
				}

				foreach ($books as $b) { //loop through all distinct books
					$column = PHPExcel_Cell::columnIndexFromString($column); //convert to index
					$column = PHPExcel_Cell::stringFromColumnIndex($column); //increment col+1

					if($ctr <= 1){
						$sheet->setCellValue("$column$row", $b['Book']);
					}

					$row++;
					$sheet->setCellValue("$column$row", "0");

					//start loop through data array
					foreach ($trans as $tr => $rec) { //loop through level 1
						foreach ($rec as $item => $value) { //loop through level 2
							if($value['agent'] == $ag['Agent'] AND $value['book'] == $b['Book'] AND $value['amount'] >= 0){ //match agent and book for in_transactions
								$sheet->setCellValue("$column$row", $value['amount']);
								$agent_in += $value['amount'];
								$book_total_in += $value['amount'];
								$total_breakdown[$ag['Agent']][$b['Book']] = $total_breakdown[$ag['Agent']][$b['Book']] + $value['amount'];

							}
							elseif($value['agent'] == $ag['Agent'] AND $value['book'] == $b['Book'] AND $value['amount'] < 0){
								$row++;
								$sheet->setCellValue("$column$row", $value['amount']);
								$agent_out += $value['amount'];
								$total_breakdown[$ag['Agent']][$b['Book']] = $total_breakdown[$ag['Agent']][$b['Book']] + $value['amount'];
								$row--;
							}
						}
					}
					$row--;
				}
				$row++;
			}

			$column = PHPExcel_Cell::columnIndexFromString($column);   //convert to index
			$column = PHPExcel_Cell::stringFromColumnIndex($column);  //increment col+1
			if($ctr <= 1){
				$row -= 2;
				$sheet->setCellValue("$column$row", "TABLE");
				$row += 2;
				$totals = $column;
			}

			//generate TABLE column
			$sheet->setCellValue("$column$row", $agent_in);
			$row++;
			$sheet->setCellValue("$column$row", $agent_out);
			$row++;
			$total_agents = $agent_in + $agent_out;
			$sheet->setCellValue("$column$row", $total_agents);
			$column = PHPExcel_Cell::columnIndexFromString($column);   //convert to index
			$column = PHPExcel_Cell::stringFromColumnIndex($column);	//increment col+1
			$sheet->setCellValue("$column$row", $total_agents);

			//generate TOTAL column
			$column = PHPExcel_Cell::columnIndexFromString($column);   //convert to index
			$column = PHPExcel_Cell::stringFromColumnIndex($column);  //increment col+1
			if($ctr <= 1){
				$row -= 3;
				$sheet->setCellValue("$column$row", "TOTAL BOOKS");
				$row += 3;
			}
			$row -= 2;
			$sheet->setCellValue("$column$row", $book_total_in);
			$row += 3;

			$last_row = $row;
			$last_column = $column;
		}

		//set formatting
		$sheet->getDefaultStyle()->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		$sheet->getStyle("C4:".$last_column."4")->getFont()->setBold(true);
		$sheet->getStyle("C4:".$last_column."4")->getFont()->setUnderline(PHPExcel_Style_Font::UNDERLINE_SINGLE);
		$sheet->getStyle("A3:A".$last_row)->getNumberFormat()->setFormatCode('dddd, d mmmm yyyy');
		$sheet->getDefaultStyle()->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);
		
		$totals = PHPExcel_Cell::columnIndexFromString($totals);   //convert to index
		$totals = PHPExcel_Cell::stringFromColumnIndex($totals);	//increment col+1
		$sheet->getStyle($totals."3:$totals$last_row")->getFont()->setColor( new PHPExcel_Style_Color( PHPExcel_Style_Color::COLOR_RED ) );
		$sheet->getStyle($totals."3:$totals$last_row")->getFont()->setBold(true);
		$totals = PHPExcel_Cell::columnIndexFromString($totals);   //convert to index
		$totals = PHPExcel_Cell::stringFromColumnIndex($totals);	//increment col+1
		$sheet->getStyle($totals."1:$totals$last_row")->getFill()->applyFromArray(array('type' => PHPExcel_Style_Fill::FILL_SOLID,'startcolor' => array('rgb' => 'ffff00')));
		$sheet->getStyle($totals."1:$totals$last_row")->getFont()->setBold(true);
		$totals = PHPExcel_Cell::columnIndexFromString($totals);   //convert to index
		$totals = PHPExcel_Cell::stringFromColumnIndex($totals);	//increment col+1
		$sheet->getStyle($totals."1:$totals$last_row")->getFill()->applyFromArray(array('type' => PHPExcel_Style_Fill::FILL_SOLID,'startcolor' => array('rgb' => '0070c0')));
		
		//TOTALS
		$start_row = 3;
		$total_row = $last_row + 1;
		$start_col = "D";
		$end_col = PHPExcel_Cell::columnIndexFromString($last_column);   //convert to index
		$end_col = PHPExcel_Cell::stringFromColumnIndex($end_col-3);	//increment col+1
		
		while($start_col != $end_col){
			$start_col = PHPExcel_Cell::columnIndexFromString($start_col);   //convert to index

			if(($start_col+1)%count($books) != 0){
				$start_col = PHPExcel_Cell::stringFromColumnIndex($start_col-1);	//increment col+1
				$range = $start_col.$start_row.":".$start_col.$last_row;
				$sheet->setCellValue("$start_col$total_row", "=SUM(".$range.")");

				$start_col = PHPExcel_Cell::columnIndexFromString($start_col);   //convert to index
				$start_col = PHPExcel_Cell::stringFromColumnIndex($start_col);	//increment col+1
			}
			else{
				$start_col = PHPExcel_Cell::stringFromColumnIndex($start_col);	//increment col+1
				continue;
			}
		}

		$row = $start_row = $row + 5;
		$column = 'A';
		$total_cash_in = $total_cash_out = 0.00;
		foreach ($agents as $ag) {
			$row = $start_row;
			foreach ($books as $b) {
					$sheet->setCellValue("$column$row", $ag['Agent']." ".$b['Book']);
					$column = PHPExcel_Cell::columnIndexFromString($column); //convert to index
					$column = PHPExcel_Cell::stringFromColumnIndex($column); //increment col+1
					$totals_in += $total_breakdown[$ag['Agent']][$b['Book']];
					if(array_key_exists($b['Book'], $total_breakdown[$ag['Agent']]))
						$sheet->setCellValue("$column$row", $total_breakdown[$ag['Agent']][$b['Book']]);
					else
						$sheet->setCellValue("$column$row", "0");
					$row++;
					$column = PHPExcel_Cell::columnIndexFromString($column); //convert to index
					$column = PHPExcel_Cell::stringFromColumnIndex($column-2); //decrement col-1
			}
			$row += 2;
			$sheet->setCellValue("$column$row", "TTL IN");
			$column = PHPExcel_Cell::columnIndexFromString($column); //convert to index
			$column = PHPExcel_Cell::stringFromColumnIndex($column); //increment col+1
			$sheet->setCellValue("$column$row", $totals_in);

			$column = PHPExcel_Cell::columnIndexFromString($column); //convert to index
			$column = PHPExcel_Cell::stringFromColumnIndex($column+1); //increment col+1

			$totals_in = 0.00;
		}
		#Disable for now. This is for the total cash in/out from all agents
		/*$row = $start_row;
		$sheet->setCellValue("$column$row", "TTL");
		$column = PHPExcel_Cell::columnIndexFromString($column); //convert to index
		$column = PHPExcel_Cell::stringFromColumnIndex($column); //increment col+1
		$sheet->setCellValue("$column$row", $total_cash_in);
		$row++;
		$sheet->setCellValue("$column$row", $total_cash_out);
		*/
		
		//auto size all columns
		$highest_column = $sheet->getHighestColumn();
		$x = PHPExcel_Cell::columnIndexFromString($highest_column);
		for($i = 0; $i !== $x; $i++) {
			$n = PHPExcel_Cell::stringFromColumnIndex($i);
		    $calculatedWidth = $sheet->getColumnDimension($n)->getWidth();
		    $sheet->getColumnDimension($n)->setAutoSize(true);
		}

		$lender_name = get_option("lender_name");
		$sheet->setCellValue("A1", $lender_name);
		$sheet->setCellValue("A2", "Daily Breakdown from {$opening_date} and {$closing_date}");
		$sheet->mergeCells("A1:L1");
		$sheet->mergeCells("A2:L2");
		$sheet->getStyle("A1")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
		$sheet->getStyle("A2")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

		//generate file
		$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$write_path = "files/Daily Breakdown.xls";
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
			die("The Daily Breakdown excel file does not exist.");
		}
	}

	function critical_checks()
	{
		$message = "";

		//suspicious eir
		$sql = "select id, date, account_number, eir from disbursements where ((eir%0.0000009 = 0 AND round(eir)%100=0) OR (eir%100 = 0)) AND eir >= 1000 AND (eir-floor(eir) = .99 OR eir-floor(eir) = 0);";
		$result = $this->db->query($sql);
		$count = mysqli_num_rows($result);
		//if($count) $message .= "Suspicious EIR loans: $count<br /><br />";

		//calc method missing
		$sql = "SELECT d.date, d.account_number, d.amount FROM disbursements d WHERE d.interest_calculation_method_id = ''";
		$result = $this->db->query($sql);
		$count = mysqli_num_rows($result);
		if($count) $message .= "Loans Missing Interest Calculation Method: $count<br /><br />";

		//eir resets since 12/1/2012
		/*
		$sql = "select *, date_format(created_on, '%d-%m-%Y') as patched_on from vt_audit_log where url like '%patch/generate_eir%' and created_on >= '2014-01-12'";
		$result = $this->db->query($sql);
		if(mysqli_num_rows($result) > 0)
		{
			$message .= mysqli_num_rows($result) . " loans were patched for an EIR reset<br /><br />";
			while($r = mysqli_fetch_assoc($result))
			{
				$params = $r['params'];
				$params = str_replace('"', '', $params);
				$params = str_replace('[', '', $params);
				$disbursement_id = str_replace(']', '', $params);
				$icm = $this->db->get_first("SELECT (SELECT name FROM interest_calculation_methods WHERE id = d.interest_calculation_method_id) FROM disbursements d WHERE id = '$disbursement_id'");
				$patched_on = $r['patched_on'];
				
				$inactive_ps_count = $this->db->get_first("SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = '$disbursement_id' AND skip = '2'");
				if($inactive_ps_count > 0)
					$consolled = "consolled";
				else
					$consolled = "";

				$message .= "Disb ID: $disbursement_id - $consolled - $icm - patched on: $patched_on <br />";
			}			
		}
		*/

		//eir check for top 200 eir loans
		$sql = 
		"SELECT id, date, account_number, eir, irr, interest_calculation_method_id 
		FROM disbursements d 
		WHERE 
		(SELECT name FROM interest_calculation_methods WHERE id = d.interest_calculation_method_id) = 'Rest Schedule' AND 
		(SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '2' AND deleted = 0) <= 0 AND 
		date >= '2012-06-01' 
		ORDER BY RAND() 
		LIMIT 500";

		$result = $this->db->query($sql);
		$flag = true;
		
		if(!mysqli_num_rows($result)) die("No entries to check - $sql");
		else echo "checking ".mysqli_num_rows($result)." entries.<br />";

		while($r = mysqli_fetch_assoc($result))
		{
			if($r['interest_calculation_method_id'] == "")
			{
				$message .= "{$r['account_number']} is missing interest calculation method. So critical checks ended abruptly.<br /><br />";
				break;
			}
			$p = $this->load->controller("patch");
			$eir_check = $p->generate_eir_from_ps($r['id'], "", true);
			//if(abs($eir_check['eir_rounded'] - $r['eir']) > 5 && $eir_check['irr_rounded'] != $r['irr'])
			if(abs($eir_check['irr_rounded'] - $r['irr']) > 0.1 && $r['irr'] > 0 && $eir_check['eir_rounded'] != $r['eir'])
			{
				if($flag)
				{
					$message .= "Wrong EIRs: <br /><br />";
					$flag = false;
				}
				$account_number_link = "<a href='".get_disbursement_view_link($r['account_number'])."'>{$r['account_number']}</a>";
				$message .= "{$r['date']} - Account: $account_number_link ID: {$r['id']} >> Eir: {$r['eir']} Correct Eir: {$eir_check['eir_rounded']}, Irr: {$r['irr']} Correct Irr: {$eir_check['irr_rounded']}<br />";
			}
		}
		
		//Email the report
		if($message && false)
		{
			// $lender_name = get_option("lender_name");
			// $lender_email = get_option("email");
			
			$email_subject = "$lender_name: Critical Checks";
			$email_message = $message;

			$email_profile_id = get_option('default_email_profile', "1");
			$result = $this->db->query("SELECT ep.* , ss.host , ss.port , ss.encryption , ss.require_auth , ss.name as smtp_name FROM vt_email_profiles ep LEFT JOIN vt_smtp_servers ss ON ep.smtp_server_id = ss.id WHERE ep.id = '$email_profile_id'");
			if( !$result )
			{
				flash_message('error', 'Database query error: ' . $this->db->error_message());
				flash_message('info', 'Query was: ' . $this->db->error_query());
			}
			$r = mysqli_fetch_assoc($result);
		
			$this->load->helper("email2");

			$params = array(
				'subject' => $email_subject ,
				'message' => $email_message ,
				'recipient' => array("puneet.pugalia@gmail.com") ,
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
			
			//send the emails now
			$return = Email2::send($params);

			if(count($return))
				die("Report mailed to {$return[0]} successfully.");
			else
				die("Receipt mail to $email_to failed.");
		}
		else
		{
			die("Critical checks have been paused temporarily.");
			//die("No critical issues");
		}
	}

	function business_overview($opening_date, $closing_date)
	{
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";

		//$opening_date = "2013-07-01";
		//$closing_date = "2014-01-31";

		$opening_date_display = showdate($opening_date, get_option('date_display_format' , '%d-%m-%Y'));
		$closing_date_display = showdate($closing_date, get_option('date_display_format' , '%d-%m-%Y'));

		//loan amount and count
		$tables = "FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id LEFT JOIN borrowers b ON ap.borrower_id = b.id ";
		$date_clause = "d.date BETWEEN '$opening_date' AND '$closing_date' ";
		
		$sql = "SELECT SUM(d.amount) as amount, COUNT(d.id) as count, ag.name as agent, ag.id as agent_id $tables WHERE $date_clause $ro_where AND ap.deleted = 0 GROUP BY ag.id";
		
		$result = $this->db->query($sql) or die($this->db->error_message());
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data['agents'][$r['agent']]['expenses'] = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id = lt.id WHERE pay_type = 'O' AND transaction_type = 'P' AND entry_mode = 'P' AND v.book_id IN(SELECT id FROM books WHERE agent_id = {$r['agent_id']}) AND v.date BETWEEN '$opening_date' AND '$closing_date' AND lt.name NOT IN('Liabilities', 'Asset', 'Equity') AND v.deleted = 0");

				if($r['agent'] == "") $r['agent'] = "Company(default)";
				if($r['agent'] == "Company(default)") $vt_user = "admin";
				else $vt_user = $r['agent'];

				$data['agents'][$r['agent']]['count'] = $r['count'];
				$data['agents'][$r['agent']]['amount'] = $r['amount'];
				$data['agents'][$r['agent']]['url'] = site_url("application/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=date&operators%5B%5D=>%3D&terms%5B%5D=$opening_date_display&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=date&operators%5B%5D=<%3D&terms%5B%5D=$closing_date_display&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=owner&operators%5B%5D=%3D&terms%5B%5D={$vt_user}&submit=Search");


			}
		}

		//repayments
		$sql = "SELECT 
		SUM(r.principal) as principal_repayments, 
		SUM(r.amount-r.principal) as other_repayments, 
		ag.name as agent, ag.id as agent_id 

		FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id LEFT JOIN disbursements d ON d.application_id = ap.id LEFT JOIN agents ag ON ap.vt_user_id = ag.vt_user_id WHERE r.date BETWEEN '$opening_date' AND '$closing_date' $ro_where AND r.book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND r.deleted = 0 GROUP BY ag.id";
		$result = $this->db->query($sql) or die($this->db->error_message());
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data['agents'][$r['agent']]['expenses'] = $this->db->get_first("SELECT SUM(amount) FROM vouchers v LEFT JOIN ledgers l ON v.ledger_id = l.id LEFT JOIN ledger_types lt ON l.ledger_type_id = lt.id WHERE pay_type = 'O' AND transaction_type = 'P' AND entry_mode = 'P' AND v.book_id IN(SELECT id FROM books WHERE agent_id = {$r['agent_id']}) AND v.date BETWEEN '$opening_date' AND '$closing_date' AND lt.name NOT IN('Liabilities', 'Asset', 'Equity') AND v.deleted = 0");
				$data['agents'][$r['agent']]['bad_debt_repayments'] = $this->db->get_first("SELECT SUM(r.amount) FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id WHERE r.date BETWEEN '$opening_date' AND '$closing_date' $ro_where AND ap.vt_user_id = (SELECT vt_user_id FROM agents WHERE id = '{$r['agent_id']}') AND r.book_id = (SELECT id FROM books WHERE name = 'Bad Debt Book') AND r.deleted = 0");
				
				if($r['agent'] == "") $r['agent'] = "Company(default)";
				if($r['agent'] == "Company(default)") $vt_user = "admin";
				else $vt_user = $r['agent'];

				$data['agents'][$r['agent']]['principal_repayments'] = $r['principal_repayments'];
				$data['agents'][$r['agent']]['other_repayments'] = $r['other_repayments'];

				// $data['agents'][$r['agent']]['i_repayments'] = $r['i_repayments'];
				// $data['agents'][$r['agent']]['li_repayments'] = $r['li_repayments'];
				// $data['agents'][$r['agent']]['cv_repayments'] = $r['cv_repayments'];
			}
		}
		//print_r($data['agents']);
		//die();

		//payment_frequency based segregation
		$sql = "SELECT SUM(d.amount) as amount, COUNT(d.id) as count, ag.name as agent , tf.name as payment_frequency
		$tables LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id WHERE $date_clause $ro_where AND ap.deleted = 0 
		GROUP BY ag.id, tf.id";
		//die($sql);
		$result = $this->db->query($sql) or die($this->db->error_message());
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				if($r['agent'] == "") $r['agent'] = "Company(default)";
				if($r['agent'] == "Company(default)") $vt_user = "admin";
				else $vt_user = $r['agent'];

				$data['agents'][$r['agent']]['pf_segregation'][$r['payment_frequency']]['count'] = $r['count'];
				$data['agents'][$r['agent']]['pf_segregation'][$r['payment_frequency']]['amount'] = $r['amount'];
				$data['agents'][$r['agent']]['pf_segregation'][$r['payment_frequency']]['url'] = site_url("application/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=date&operators%5B%5D=>%3D&terms%5B%5D=$opening_date_display&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=date&operators%5B%5D=<%3D&terms%5B%5D=$closing_date_display&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=owner&operators%5B%5D=%3D&terms%5B%5D={$vt_user}&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=payment_frequency&operators%5B%5D=LIKE&terms%5B%5D={$r['payment_frequency']}&submit=Search");
			}
		}

		//income segregation
		$sql = "SELECT SUM(d.amount) as amount, COUNT(d.id) as count, ag.name as agent, (IF(borrower_annual_income < 30000, 'low', 'high')) as income_status, (SELECT IFNULL(SUM(r.amount), 0) FROM repayments r WHERE disbursement_id = d.id AND cheque_dishonour != 1 AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND r.deleted = 0) - d.amount as profit, SUM(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name = 'Bad Debt Book')) AND deleted = 0) as os_principal
		$tables WHERE $date_clause $ro_where AND ap.deleted = 0 
		GROUP BY ag.id, income_status";
		
		$result = $this->db->query($sql) or die($this->db->error_message());
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				if($r['agent'] == "") $r['agent'] = "Company(default)";
				if($r['agent'] == "Company(default)") $vt_user = "admin";
				else $vt_user = $r['agent'];

				$data['agents'][$r['agent']][$r['income_status']]['count'] = $r['count'];
				$data['agents'][$r['agent']][$r['income_status']]['amount'] = $r['amount'];
				$data['agents'][$r['agent']][$r['income_status']]['profit'] = $r['profit'];
				$data['agents'][$r['agent']][$r['income_status']]['os_principal'] = $r['os_principal'];
				$data['agents'][$r['agent']][$r['income_status']]['url'] = site_url("application/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=date&operators%5B%5D=>%3D&terms%5B%5D=$opening_date_display&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=date&operators%5B%5D=<%3D&terms%5B%5D=$closing_date_display&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=owner&operators%5B%5D=%3D&terms%5B%5D={$vt_user}&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=income_status&operators%5B%5D=LIKE&terms%5B%5D={$r['income_status']}&submit=Search");
			}
		}

		//new/reloan
		$sql = "SELECT SUM(d.amount) as amount, COUNT(d.id) as count, ag.name as agent, (SELECT IF(COUNT(d1.id) > 0, 're', 'new') FROM disbursements d1 LEFT JOIN applications ap ON d1.application_id = ap.id WHERE d1.id != d.id AND (d1.date < d.date OR (d1.date = d.date AND d1.id < d.id)) AND ap.borrower_id = b.id) as returning_loan, (SELECT IFNULL(SUM(r.amount), 0) FROM repayments r WHERE disbursement_id = d.id AND cheque_dishonour != 1 AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND r.deleted = 0) - d.amount as profit, SUM(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name = 'Bad Debt Book')) AND deleted = 0) as os_principal
		$tables WHERE $date_clause $ro_where AND ap.deleted = 0 
		GROUP BY ag.id, returning_loan";
		
		$result = $this->db->query($sql) or die($this->db->error_message());
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				if($r['agent'] == "") $r['agent'] = "Company(default)";
				if($r['agent'] == "Company(default)") $vt_user = "admin";
				else $vt_user = $r['agent'];

				$data['agents'][$r['agent']][$r['returning_loan']]['count'] = $r['count'];
				$data['agents'][$r['agent']][$r['returning_loan']]['amount'] = $r['amount'];
				$data['agents'][$r['agent']][$r['returning_loan']]['profit'] = $r['profit'];
				$data['agents'][$r['agent']][$r['returning_loan']]['os_principal'] = $r['os_principal'];
				$data['agents'][$r['agent']][$r['returning_loan']]['url'] = site_url("application/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=date&operators%5B%5D=>%3D&terms%5B%5D=$opening_date_display&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=date&operators%5B%5D=<%3D&terms%5B%5D=$closing_date_display&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=owner&operators%5B%5D=%3D&terms%5B%5D={$vt_user}&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=returning_loan&operators%5B%5D=LIKE&terms%5B%5D={$r['returning_loan']}&submit=Search");
			}
		}

		//local vs foreigner
		/*
		$sql = "SELECT SUM(d.amount) as amount, COUNT(d.id) as count, ag.name as agent, IF(b.country_id = '1' OR b.country_id = '2', 'local', 'foreigner') as nationality, (SELECT IFNULL(SUM(r.amount), 0) FROM repayments r WHERE disbursement_id = d.id AND cheque_dishonour != 1 AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND r.deleted = 0) - d.amount as profit, SUM(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name = 'Bad Debt Book')) AND deleted = 0) as os_principal
		$tables WHERE $date_clause $ro_where AND ap.deleted = 0 
		GROUP BY ag.id, nationality";
		*/
		//chagnes due to 15 Aug 2019 validation 
		$sql = "SELECT SUM(d.amount) as amount, COUNT(d.id) as count, ag.name as agent, IF(b.identification_type_id = '1' OR b.identification_type_id = '2', 'local', 'foreigner') as nationality, (SELECT IFNULL(SUM(r.amount), 0) FROM repayments r WHERE disbursement_id = d.id AND cheque_dishonour != 1 AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND r.deleted = 0) - d.amount as profit, SUM(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name = 'Bad Debt Book')) AND deleted = 0) as os_principal
		$tables WHERE $date_clause $ro_where AND ap.deleted = 0 
		GROUP BY ag.id, nationality";
		
		$result = $this->db->query($sql) or die($this->db->error_message());
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				if($r['agent'] == "") $r['agent'] = "Company(default)";
				if($r['agent'] == "Company(default)") $vt_user = "admin";
				else $vt_user = $r['agent'];

				$data['agents'][$r['agent']][$r['nationality']]['count'] = $r['count'];
				$data['agents'][$r['agent']][$r['nationality']]['amount'] = $r['amount'];
				$data['agents'][$r['agent']][$r['nationality']]['profit'] = $r['profit'];
				$data['agents'][$r['agent']][$r['nationality']]['os_principal'] = $r['os_principal'];
				$data['agents'][$r['agent']][$r['nationality']]['url'] = site_url("application/search?grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=date&operators%5B%5D=>%3D&terms%5B%5D=$opening_date_display&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=date&operators%5B%5D=<%3D&terms%5B%5D=$closing_date_display&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=owner&operators%5B%5D=%3D&terms%5B%5D={$vt_user}&grps%5B%5D=0&cons%5B%5D=AND&fields%5B%5D=general_nationality&operators%5B%5D=%3D&terms%5B%5D={$r['nationality']}&submit=Search");
			}
		}

		//active loans
		$sql = "SELECT COUNT(d.id) as count, ag.name as agent $tables WHERE d.status = '0' $ro_where AND ap.deleted = 0 GROUP BY ag.id";
		$result = $this->db->query($sql) or die($this->db->error_message());
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data['status_breakdown'][$r['agent']]['active'] = $r['count'];
			}
		}
		//blacklisted loans
		$sql = "SELECT COUNT(d.id) as count, ag.name as agent $tables WHERE b.blacklisted = '1' $ro_where AND ap.deleted = 0 GROUP BY ag.id";
		$result = $this->db->query($sql) or die($this->db->error_message());
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data['status_breakdown'][$r['agent']]['blacklisted'] = $r['count'];
			}
		}
		//condemned loans
		$sql = "SELECT COUNT(d.id) as count, ag.name as agent $tables WHERE (SELECT COUNT(dl.id) FROM demand_letters dl WHERE application_id = ap.id) > 1 $ro_where AND ap.deleted = 0 GROUP BY ag.id";
		$result = $this->db->query($sql) or die($this->db->error_message());
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data['status_breakdown'][$r['agent']]['condemned'] = $r['count'];
			}
		}

		$starting_date = get_option("opening_date");
		$agent_books_clause = get_agent_books(true);

		//books
		$sql = "SELECT id, name, 
		b.opening_balance + (SELECT IFNULL(SUM(amount), 0) FROM vouchers v WHERE book_id = b.id AND transaction_type='R' AND entry_mode != 'M' AND date < '$opening_date' AND date >= '$starting_date' AND cheque_dishonour != '1' and v.deleted = 0) - (SELECT IFNULL(SUM(amount), 0) FROM vouchers v WHERE book_id = b.id AND transaction_type='P' AND entry_mode != 'M' AND date < '$opening_date' AND date >= '$starting_date' AND cheque_dishonour != '1' and v.deleted = 0) as opening_balance, 
		b.opening_balance + (SELECT IFNULL(SUM(amount), 0) FROM vouchers v WHERE book_id = b.id AND transaction_type='R' AND entry_mode != 'M' AND date <= '$closing_date' AND date >= '$starting_date' AND cheque_dishonour != '1' and v.deleted = 0) - (SELECT IFNULL(SUM(amount), 0) FROM vouchers v WHERE book_id = b.id AND transaction_type='P' AND entry_mode != 'M' AND date <= '$closing_date' AND date >= '$starting_date' AND cheque_dishonour != '1' and v.deleted = 0) as closing_balance 
		FROM books b WHERE Bank = '1' AND name NOT IN ('Bad Debt Book', 'Goodwill Book') $agent_books_clause";
		//echo $sql;
		$result = $this->db->query($sql) or die($this->db->error_message());
		if(mysqli_num_rows($result) > 0)
		{
			//echo "<h2>Books</h2>";
			while($r = mysqli_fetch_assoc($result))
			{
				$r['principal_repayments'] = $this->db->get_first("SELECT SUM(principal) FROM repayments WHERE date BETWEEN '$opening_date' AND '$closing_date' AND book_id = '{$r['id']}' AND deleted = 0");
				//echo "SELECT SUM(principal) FROM repayments WHERE date BETWEEN '$opening_date' AND '$closing_date' AND book_id = '{$r['id']}'";
				$r['other_repayments'] = $this->db->get_first("SELECT SUM(amount) - SUM(principal) FROM repayments WHERE date BETWEEN '$opening_date' AND '$closing_date' AND book_id = '{$r['id']}' AND deleted = 0");
				
				$r['i_repayments'] = $this->db->get_first("SELECT SUM(interest) FROM repayments WHERE date BETWEEN '$opening_date' AND '$closing_date' AND book_id = '{$r['id']}' AND deleted = 0");
				$r['li_repayments'] = $this->db->get_first("SELECT SUM(late_interest) FROM repayments WHERE date BETWEEN '$opening_date' AND '$closing_date' AND book_id = '{$r['id']}' AND deleted = 0");
				$r['lf_repayments'] = $this->db->get_first("SELECT SUM(late_fee) FROM repayments WHERE date BETWEEN '$opening_date' AND '$closing_date' AND book_id = '{$r['id']}' AND deleted = 0");
				$r['cv_repayments'] = $this->db->get_first("SELECT SUM(contract_variation_fee) FROM repayments WHERE date BETWEEN '$opening_date' AND '$closing_date' AND book_id = '{$r['id']}' AND deleted = 0");
				$r['tf_repayments'] = $this->db->get_first("SELECT SUM(termination_fee) FROM repayments WHERE date BETWEEN '$opening_date' AND '$closing_date' AND book_id = '{$r['id']}' AND deleted = 0");
				$r['legal_repayments'] = $this->db->get_first("SELECT SUM(legal_fee) FROM repayments WHERE date BETWEEN '$opening_date' AND '$closing_date' AND book_id = '{$r['id']}' AND deleted = 0");
				$r['cdf_repayments'] = $this->db->get_first("SELECT SUM(cheque_dishonoured_fee) FROM repayments WHERE date BETWEEN '$opening_date' AND '$closing_date' AND book_id = '{$r['id']}' AND deleted = 0");
				$r['rf_repayments'] = $this->db->get_first("SELECT SUM(renewal_fee) FROM repayments WHERE date BETWEEN '$opening_date' AND '$closing_date' AND book_id = '{$r['id']}' AND deleted = 0");
				$r['af_repayments'] = $this->db->get_first("SELECT SUM(acceptance_fee) FROM repayments WHERE date BETWEEN '$opening_date' AND '$closing_date' AND book_id = '{$r['id']}' AND deleted = 0");

				$r['disbursements'] = $this->db->get_first("SELECT SUM(d.amount) FROM disbursements d LEFT JOIN applications ap ON d.application_id = ap.id WHERE d.date BETWEEN '$opening_date' AND '$closing_date' AND book_id = '{$r['id']}' AND ap.deleted = 0");
				$r['receipts'] = $this->db->get_first("SELECT SUM(amount) FROM vouchers WHERE transaction_type='R' AND date BETWEEN '$opening_date' AND '$closing_date' AND pay_type = 'O' AND entry_mode != 'T' AND entry_mode != 'A' AND book_id = '{$r['id']}' AND deleted = 0");
				$r['payments'] = $this->db->get_first("SELECT SUM(amount) FROM vouchers WHERE transaction_type='P' AND date BETWEEN '$opening_date' AND '$closing_date' AND pay_type = 'O' AND entry_mode != 'T' AND entry_mode != 'A' AND book_id = '{$r['id']}' AND deleted = 0");
				$r['transfer_in'] = $this->db->get_first("SELECT SUM(amount) FROM vouchers WHERE transaction_type='R' AND date BETWEEN '$opening_date' AND '$closing_date' AND pay_type = 'O' AND entry_mode = 'T' AND book_id = '{$r['id']}' AND deleted = 0");
				$r['transfer_out'] = $this->db->get_first("SELECT SUM(amount) FROM vouchers WHERE transaction_type='P' AND date BETWEEN '$opening_date' AND '$closing_date' AND pay_type = 'O' AND entry_mode = 'T' AND book_id = '{$r['id']}' AND deleted = 0");

				$r['total_receipts'] = $r['principal_repayments'] + $r['i_repayments'] + $r['li_repayments'] + $r['lf_repayments'] + $r['cv_repayments'] + $r['tf_repayments'] + $r['legal_repayments'] + $r['cdf_repayments'] + $r['rf_repayments'] + $r['af_repayments'] + $r['receipts'] + $r['transfer_in'];
				$r['total_payments'] = $r['disbursements'] + $r['payments'] + $r['transfer_out'];

				//echo "ID: {$r['id']} = {$r['name']} = Opening: {$r['opening_balance']} Principal: $principal_repayments, Other repayments: $other_repayments, Disbursements: $disbursements, Receipts: $receipts, Payments: $payments, Closing Balance: {$r['closing_balance']}<br />";
				//if($r['principal_repayments'] || $r['other_repayments'] || $r['disbursements'] || $r['receipts'] || $r['payments'] || $r['transfer_in'] || $r['transfer_out'])
				$data['books'][] = $r;
			}
		}
		//print_r($data['books']);
		//print_r($data['status_breakdown']);
		//die();
		$data['opening_date'] = showdate($opening_date, get_option('date_display_format' , '%d-%m-%Y'));
		$data['closing_date'] = showdate($closing_date, get_option('date_display_format' , '%d-%m-%Y'));
		$this->load->view("reports/business_overview", $data);
	}

	function reg_excel()
	{
		set_time_limit(0);
		ini_set('memory_limit','256M');

		
		$folder = "files/";
		//$template = "Moneylender_Statement_Template2_new.xls";
		$template = "reg_excel2.xls";
		//$template = "mlstatement.xls";
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		
		// $cacheMethod = PHPExcel_CachedObjectStorageFactory::cache_to_phpTemp;
		// $cacheSettings = array( 'memoryCacheSize' => '8GB');
		// PHPExcel_Settings::setCacheStorageMethod($cacheMethod, $cacheSettings);
		
		$excel_readers = array('excel' => 'Excel5' , 'excel2003' => 'Excel2003XML' , 'excel2007' => 'Excel2007');
		$reader = PHPExcel_IOFactory::createReader($excel_readers['excel']);
		$reader->setReadDataOnly(true); //Removes all cell fomatting.
		$excel = $reader->load($folder.$template);
		$sheet = $excel->getActiveSheet();


		$disbursement_joins = "
		LEFT JOIN applications ap ON ap.id = d.application_id 
		LEFT JOIN loan_purposes lp ON ap.loan_purpose_id = lp.id 
		LEFT JOIN loan_types lt ON ap.loan_type_id = lt.id ";

		$repayment_joins = "
		LEFT JOIN disbursements d ON d.id = r.disbursement_id 
		LEFT JOIN applications ap ON ap.id = r.application_id 
		LEFT JOIN loan_purposes lp ON ap.loan_purpose_id = lp.id 
		LEFT JOIN loan_types lt ON ap.loan_type_id = lt.id ";

		$loan_filter = "
		d.date BETWEEN '2013-01-01' AND '2013-12-31' AND 
		lp.name = 'Personal' AND lt.name = 'Unsecured' AND ap.deleted = 0 
		GROUP BY date_format(d.date, '%Y%m') 
		ORDER BY d.date ASC ";

		//2013 data only
		//interest, pf revenue
		$sql = 
		"SELECT date_format(r.date, '%c') as month, SUM(r.interest) as interest, SUM(r.permit_fee) as permit_fee 
		FROM repayments r $repayment_joins
		WHERE 
		r.date BETWEEN '2013-01-01' AND '2013-12-31' AND 
		d.date BETWEEN '2013-01-01' AND '2013-12-31' AND 
		lp.name = 'Personal' AND lt.name = 'Unsecured' AND r.deleted = 0
		GROUP BY date_format(r.date, '%Y%m') ORDER BY r.date ASC";
		$result = $this->db->get_rows($sql);
		foreach($result as $r)
		{
			$key = 3+$r['month'];
			$sheet->setCellValue("B$key", $r['interest']);
			$sheet->setCellValue("C$key", $r['permit_fee']);
		}

		//loans
		$sql = "SELECT date_format(d.date, '%c') as month, SUM(d.amount) as amount, AVG(datediff((SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY date DESC LIMIT 1), d.date)/30) as avg_tenure FROM disbursements d $disbursement_joins WHERE $loan_filter";
		//die($sql);
		$result = $this->db->get_rows($sql);
		foreach($result as $r)
		{
			$key = 3+$r['month'];
			$sheet->setCellValue("Q$key", $r['amount']);
			$sheet->setCellValue("AJ$key", round($r['avg_tenure'], 2));
		}

		//loan position
		for($i = 1; $i <= 12; $i++)
		{
			if($i <= 9)
				$ii = "0".$i;
			else
				$ii = $i;

			$key = '2013'.$ii;
			
			$sql = 
			"SELECT SUM(d.amount) 
			FROM disbursements d $disbursement_joins 
			WHERE 
			date_format(d.date, '%Y%m') <= '$key' AND
			lp.name = 'Personal' AND lt.name = 'Unsecured' AND ap.deleted = 0";
			$disbursements = $this->db->get_first($sql);// or die($sql);


			$sql = 
			"SELECT SUM(r.principal) 
			FROM repayments r $repayment_joins 
			WHERE 
			date_format(r.date, '%Y%m') <= '$key' AND
			lp.name = 'Personal' AND lt.name = 'Unsecured' AND r.deleted = 0";
			$repayments = $this->db->get_first($sql);// or die($sql);

			$lp = $disbursements - $repayments;
			$key = 3+$i;
			//echo "P$key : $lp = $disbursements - $repayments<br />";
			$sheet->setCellValue("P$key", $lp);
		}
//die();


		// our own bad debts
		$sql = "SELECT date_format(d.date, '%c') as month, SUM(d.amount) as amount, SUM((SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND book_id IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND deleted = 0)) as due FROM disbursements d $disbursement_joins WHERE $loan_filter";
		$result = $this->db->get_rows($sql);// or die($sql);
		//die($sql);
		foreach($result as $k=>$r)
		{
			$key = 3+$r['month'];
			$bad_debts[$key] = $r['due'];
		}

		//inactive loans A
		// $sql = 
		// "SELECT 
		// 	date_format(d.date, '%c') as month, 
		// 	COUNT(d.id) as count, 
		// 	SUM(d.amount) as amount, 
		// 	SUM(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')))) as due, 
		// 	IFNULL((SELECT date FROM repayments WHERE disbursement_id = d.id AND book_id NOT IN (SELECT id FROM books WHERE name = 'Bad Debt Book') AND principal > 0 ORDER BY date DESC LIMIT 1), '0000-00-00') as last_pi_repayment_date
		// FROM 
		// 	disbursements d LEFT JOIN 
		// 	payment_due_report pdr ON pdr.disbursement_id = d.id 
		// 	$disbursement_joins
		// WHERE 
		// 	d.date BETWEEN '2013-01-01' AND '2013-12-31' AND 
		// 	lp.name = 'Personal' AND lt.name = 'Unsecured' AND 
		// 	pdr.due_date_raw IS NOT NULL AND 
		// 	pdr.due_date_raw < CURDATE() - interval 90 day 
		// GROUP BY date_format(d.date, '%Y%m') 
		// ORDER BY d.date ASC";
		// //die($sql);
		
		// $result = $this->db->get_rows($sql);// or die($sql);
		// foreach($result as $r)
		// {
		// 	$key = 3+$r['month'];
		// 	$inactive_loans_a[$key] = $r['due'];
		// }


		//second way
		$sql = 
		"SELECT 
			date_format(d.date, '%c') as month, d.id as did, d.amount, d.account_number, d.amount, 
			d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0) as due, 
			IFNULL((SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0), 0) as paid_principal
		FROM 
			disbursements d 
			$disbursement_joins
		WHERE 
			d.status = '0' AND 
			d.date BETWEEN '2013-01-01' AND '2013-12-31' AND 
			lp.name = 'Personal' AND lt.name = 'Unsecured' AND ap.deleted = 0 
		ORDER BY d.date ASC";
		//die($sql);
		
		$result = $this->db->get_rows($sql);// or die($sql);
		//print_r($result);
		foreach($result as $r)
		{
			$paid_principal = $r['paid_principal'];
			$ps_sql = "SELECT * FROM payment_schedule WHERE disbursement_id = '{$r['did']}' AND skip = '0' AND deleted = 0 ORDER BY date ASC";
			$ps_result = $this->db->get_rows($ps_sql);

			//print_r($ps_result);
			//die();

			foreach($ps_result as $ps_r)
			{
				$paid_principal -= $ps_r['principal'];
				
				if($paid_principal < 0)
				{
					$first_ps_due_date = $ps_r['date'];
					if(strtotime($first_ps_due_date) < strtotime("-90 day"))
					{
						$key = 3+$r['month'];
						$inactive_loans_a[$key] += $r['due'];

						if(G('logs'))
							echo $r['month'].", ".$r['account_number'].", ".$r['amount'].", ".$r['due']."<br />";

					}
					break;
				}
				//$previous_ps_date = $ps_r['date'];
			}
			//die();
		}
		//print_r($inactive_loans_a);
		if(G('logs'))
			die();

		//inactive loans B - not being used probably.
		$sql = 
		"SELECT 
			date_format(d.date, '%c') as month, 
			COUNT(d.id) as count, 
			SUM(d.amount) as amount, 
			(SELECT IFNULL(date, '0000-00-00') FROM repayments WHERE disbursement_id = d.id AND book_id NOT IN (SELECT id FROM books WHERE name = 'Bad Debt Book') AND deleted = 0 ORDER BY date DESC LIMIT 1) as last_repayment_date
		FROM 
			disbursements d LEFT JOIN 
			payment_due_report pdr ON pdr.disbursement_id = d.id 
			$disbursement_joins
		WHERE 
			d.date BETWEEN '2013-01-01' AND '2013-12-31' AND 
			lp.name = 'Personal' AND lt.name = 'Unsecured' AND ap.deleted = 0 AND 
			pdr.due_date_raw IS NOT NULL AND 
			pdr.due_date_raw < CURDATE() - interval 90 day AND 
			(SELECT IFNULL(date, '0000-00-00') FROM repayments WHERE disbursement_id = d.id AND book_id NOT IN (SELECT id FROM books WHERE name = 'Bad Debt Book') AND deleted = 0 ORDER BY date DESC LIMIT 1) < CURDATE() - interval 90 day
		GROUP BY date_format(d.date, '%Y%m') 
		ORDER BY d.date ASC";
		//die($sql);
		
		$result = $this->db->get_rows($sql);// or die($sql);
		foreach($result as $r)
		{
			$key = 3+$r['month'];
			$inactive_loans_b[$key] = $r['amount'];
		}

		for($i = 1; $i <= 12; $i++)
		{
			$key = 3+$i;
			//$sheet->setCellValue("F$key", $inactive_loans_a[$key] + $bad_debts[$key]);
			$sheet->setCellValue("F$key", $inactive_loans_a[$key]);
			//$sheet->setCellValue("G$key", $inactive_loans_b[$key] + $bad_debts[$key]);
			$sheet->setCellValue("G$key", $bad_debts[$key]);
		}









		//tenure based loans
		//less than/equal to 2k, less than/equal 3 months
		$sql = "
		SELECT date_format(d.date, '%c') as month, COUNT(d.id) as count, SUM(d.amount) as amount FROM disbursements d $disbursement_joins 
		WHERE 
		(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY date DESC LIMIT 1) <= d.date + interval 3 month AND
		d.amount <= 2000 AND 
		$loan_filter
		";
		//die($sql);
		$result = $this->db->get_rows($sql);// or die($sql);
		foreach($result as $r)
		{
			$key = 3+$r['month'];
			$sheet->setCellValue("R$key", $r['amount']);
			$sheet->setCellValue("V$key", $r['count']);
		}
		//more than 2k, less than/equal 3 months
		$sql = "
		SELECT date_format(d.date, '%c') as month, COUNT(d.id) as count, SUM(d.amount) as amount FROM disbursements d $disbursement_joins 
		WHERE 
		(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY date DESC LIMIT 1) <= d.date + interval 3 month AND
		d.amount > 2000 AND 
		$loan_filter
		";
		//die($sql);
		$result = $this->db->get_rows($sql);// or die($sql);
		foreach($result as $r)
		{
			$key = 3+$r['month'];
			$sheet->setCellValue("S$key", $r['amount']);
			$sheet->setCellValue("W$key", $r['count']);
		}
		//less than/equal to 2k, more than 3 months
		$sql = "
		SELECT date_format(d.date, '%c') as month, COUNT(d.id) as count, SUM(d.amount) as amount FROM disbursements d $disbursement_joins 
		WHERE 
		(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY date DESC LIMIT 1) > d.date + interval 3 month AND
		d.amount <= 2000 AND 
		$loan_filter
		";
		//die($sql);
		$result = $this->db->get_rows($sql);// or die($sql);
		foreach($result as $r)
		{
			$key = 3+$r['month'];
			$sheet->setCellValue("T$key", $r['amount']);
			$sheet->setCellValue("X$key", $r['count']);
		}
		//more than 2k, more than 3 months
		$sql = "
		SELECT date_format(d.date, '%c') as month, COUNT(d.id) as count, SUM(d.amount) as amount FROM disbursements d $disbursement_joins 
		WHERE 
		(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY date DESC LIMIT 1) > d.date + interval 3 month AND
		d.amount > 2000 AND 
		$loan_filter
		";
		//die($sql);
		$result = $this->db->get_rows($sql);// or die($sql);
		foreach($result as $r)
		{
			$key = 3+$r['month'];
			$sheet->setCellValue("U$key", $r['amount']);
			$sheet->setCellValue("Y$key", $r['count']);
		}

		//more than/equal 10k, less than/equal 3 months
		$sql = "
		SELECT date_format(d.date, '%c') as month, COUNT(d.id) as count, SUM(d.amount) as amount FROM disbursements d $disbursement_joins 
		WHERE 
		(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY date DESC LIMIT 1) <= d.date + interval 3 month AND
		d.amount >= 10000 AND 
		$loan_filter
		";
		//die($sql);
		$result = $this->db->get_rows($sql);// or die($sql);
		foreach($result as $r)
		{
			$key = 3+$r['month'];
			$sheet->setCellValue("Z$key", $r['count']);
			$sheet->setCellValue("AB$key", $r['amount']);
		}
		//more than/equal 10k, more than 3 months
		$sql = "
		SELECT date_format(d.date, '%c') as month, COUNT(d.id) as count, SUM(d.amount) as amount FROM disbursements d $disbursement_joins 
		WHERE 
		(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY date DESC LIMIT 1) > d.date + interval 3 month AND
		d.amount >= 10000 AND 
		$loan_filter
		";
		//die($sql);
		$result = $this->db->get_rows($sql);// or die($sql);
		foreach($result as $r)
		{
			$key = 3+$r['month'];
			$sheet->setCellValue("AA$key", $r['count']);
			$sheet->setCellValue("AC$key", $r['amount']);
		}

		//less than 30k income, less than/equal 3 months
		$sql = "
		SELECT date_format(d.date, '%c') as month, COUNT(d.id) as count, SUM(d.amount) as amount FROM disbursements d $disbursement_joins 
		WHERE 
		(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY date DESC LIMIT 1) <= d.date + interval 3 month AND
		d.borrower_annual_income < 30000 AND 
		$loan_filter
		";
		//die($sql);
		$result = $this->db->get_rows($sql);// or die($sql);
		foreach($result as $r)
		{
			$key = 3+$r['month'];
			$sheet->setCellValue("AD$key", $r['count']);
			$sheet->setCellValue("AF$key", $r['amount']);
		}

		//less than 30k income, more than 3 months
		$sql = "
		SELECT date_format(d.date, '%c') as month, COUNT(d.id) as count, SUM(d.amount) as amount FROM disbursements d $disbursement_joins 
		WHERE 
		(SELECT date FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0 ORDER BY date DESC LIMIT 1) > d.date + interval 3 month AND
		d.borrower_annual_income < 30000 AND 
		$loan_filter
		";
		
		$result = $this->db->get_rows($sql);// or die($sql);
		foreach($result as $r)
		{
			$key = 3+$r['month'];
			$sheet->setCellValue("AE$key", $r['count']);
			$sheet->setCellValue("AG$key", $r['amount']);
		}

		
		//non loan expenses - exclude bad debt and goodwill expense entries
		$sql = "SELECT date_format(date, '%c') as month, SUM(amount) as amount FROM vouchers WHERE entry_mode='P' AND pay_type='O' AND ledger_id NOT IN (SELECT id FROM ledgers WHERE name IN('Bad Debt Expense', 'Goodwill Expense')) AND date BETWEEN '2013-01-01' AND '2013-12-31' AND deleted = 0 GROUP BY date_format(date, '%Y%m') ORDER BY date ASC";
		$result = $this->db->get_rows($sql);// or die($sql);
		foreach($result as $r)
		{
			$key = 3+$r['month'];
			$sheet->setCellValue("N$key", $r['amount']);
		}


		$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$write_path = "files/Regulatory Excel.xls";
		$writer->save($write_path);
		
		$file = $write_path;
		
		if (file_exists($file)) {
			header('Content-Description: File Transfer');
			header('Content-Type: application/vnd.ms-excel');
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
			die("$file doesn't exist");
		}
	}


	function reg_excel_new()
	{
		set_time_limit(0);
		ini_set('memory_limit','256M');
		
		$folder = "files/";
		//$template = "Moneylender_Statement_Template2_new.xls";
		$template = "reg_excel_new4.xls";
		//$template = "mlstatement.xls";
		require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
		
		$excel_readers = array('excel' => 'Excel5' , 'excel2003' => 'Excel2003XML' , 'excel2007' => 'Excel2007');
		$reader = PHPExcel_IOFactory::createReader($excel_readers['excel']);
		$reader->setReadDataOnly(true); //Removes all cell fomatting.
		$excel = $reader->load($folder.$template);
		$sheet = $excel->getActiveSheet();

		//$sheet->setCellValue("B5", "hello");
		
		$sql = 
		"SELECT 
			d.account_number, 
			SUM(d.amount) as amount, 
			COUNT(d.id) as count, 
			SUM((SELECT SUM(interest) FROM repayments WHERE disbursement_id = d.id AND date BETWEEN '2013-01-01' AND '2013-12-31' AND deleted = 0)) as interest_revenue, 
			SUM((SELECT SUM(late_fee+contract_variation_fee+termination_fee) FROM repayments WHERE disbursement_id = d.id AND date BETWEEN '2013-01-01' AND '2013-12-31' AND deleted = 0)) as other_revenue, 
			SUM(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour != '1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0)) as due,
			SUM(IFNULL((SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND date BETWEEN '2013-01-01' AND '2013-12-31' AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND deleted = 0), 0)) as paid_principal, 
			d.installment_count, 
			tf.name, 
			
			IF(
				IF(d.borrower_annual_income > 0, d.borrower_annual_income, (SELECT annual_income FROM borrowers WHERE id = ap.borrower_id)) >= 30000, 'high', 'low'
			) as income,

			CEIL(installment_count/ROUND(tf.ratio/12)) as monthly_tenure, installment_count/ROUND(tf.ratio/12) as monthly_tenure_raw, IF(installment_count/ROUND(tf.ratio/12) < 1, '0', IF(installment_count/ROUND(tf.ratio/12) >= 3, '3', CEIL(installment_count/ROUND(tf.ratio/12)) )) as tenure_group, 
			
			IF((SELECT COUNT(*) FROM repayments WHERE disbursement_id = d.id AND late_fee+late_interest > 0 AND deleted = 0) > 0, 'late', 'ontime') as loan_status 

		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id 
		LEFT JOIN loan_purposes lp ON ap.loan_purpose_id = lp.id 
		LEFT JOIN loan_types lt ON ap.loan_type_id = lt.id

		WHERE 
		d.date BETWEEN '2013-01-01' AND '2013-12-31' AND 
		lp.name = 'Personal' AND lt.name = 'Unsecured' AND ap.deleted = 0 
		GROUP BY tenure_group, loan_status, income";

		/*
		IF(
			(SELECT COUNT(*) FROM repayments WHERE disbursement_id = d.id AND book_id IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book'))) > 0 OR (SELECT date FROM repayments WHERE disbursement_id = d.id AND d.status = '0' AND principal > 0 ORDER BY date DESC LIMIT 1) < CURDATE() - interval 90 day, 
			'default', 
			IF( 
				(SELECT COUNT(*) FROM repayments WHERE disbursement_id = d.id AND late_fee+late_interest > 0) > 0, 
				'late', 
				'ontime'
			) 
		) as loan_status 
		*/


		$result = $this->db->get_rows($sql);
		foreach($result as $r)
		{
			$data[$r['tenure_group']][$r['loan_status']][$r['income']]['count'] = $r['count'];
			$data[$r['tenure_group']][$r['loan_status']][$r['income']]['amount'] = $r['amount'];
			$data[$r['tenure_group']][$r['loan_status']][$r['income']]['interest_revenue'] = $r['interest_revenue'];
			$data[$r['tenure_group']][$r['loan_status']][$r['income']]['other_revenue'] = $r['other_revenue'];
			$data[$r['tenure_group']][$r['loan_status']][$r['income']]['paid_principal'] = $r['paid_principal'];
		}

		//default figures - taken from old reg_excel
		$sql = 
		"SELECT 
			date_format(d.date, '%c') as month, d.id as did, d.amount, d.account_number, 
			d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0) as due, 
			IFNULL((SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND date BETWEEN '2013-01-01' AND '2013-12-31' AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND deleted = 0), 0) as paid_principal, 

			(SELECT SUM(interest) FROM repayments WHERE disbursement_id = d.id AND deleted = 0) as interest_revenue, 
			(SELECT SUM(late_fee+contract_variation_fee+termination_fee) FROM repayments WHERE disbursement_id = d.id AND deleted = 0) as other_revenue, 

			IF(
				IF(d.borrower_annual_income > 0, d.borrower_annual_income, (SELECT annual_income FROM borrowers WHERE id = ap.borrower_id)) >= 30000, 'high', 'low'
			) as income,

			CEIL(installment_count/ROUND(tf.ratio/12)) as monthly_tenure, installment_count/ROUND(tf.ratio/12) as monthly_tenure_raw, IF(installment_count/ROUND(tf.ratio/12) < 1, '0', IF(installment_count/ROUND(tf.ratio/12) >= 3, '3', CEIL(installment_count/ROUND(tf.ratio/12)) )) as tenure_group, 

			IF((SELECT COUNT(*) FROM repayments WHERE disbursement_id = d.id AND late_fee+late_interest > 0 AND deleted = 0) > 0, 'late', 'ontime') as loan_status 

		FROM 
			disbursements d 
			LEFT JOIN applications ap ON ap.id = d.application_id 
			LEFT JOIN loan_purposes lp ON ap.loan_purpose_id = lp.id 
			LEFT JOIN loan_types lt ON ap.loan_type_id = lt.id 
			LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id 
		WHERE 
			d.status = '0' AND 
			d.date BETWEEN '2013-01-01' AND '2013-12-31' AND 
			lp.name = 'Personal' AND lt.name = 'Unsecured' AND ap.deleted = 0 
		ORDER BY d.date ASC";
		//die($sql);
		
		$result = $this->db->get_rows($sql);// or die($sql);
		//print_r($result);
		foreach($result as $r)
		{
			$paid_principal = $r['paid_principal'];
			$ps_sql = "SELECT * FROM payment_schedule WHERE disbursement_id = '{$r['did']}' AND skip = '0' AND deleted = 0 ORDER BY date ASC";
			$ps_result = $this->db->get_rows($ps_sql);

			//print_r($ps_result);
			//die();

			foreach($ps_result as $ps_r)
			{
				$paid_principal -= $ps_r['principal'];
				
				if($paid_principal < 0)
				{
					$first_ps_due_date = $ps_r['date'];
					if(strtotime($first_ps_due_date) < strtotime("-90 day"))
					{
						$key = $r['month'];
						$inactive_loans_a[$r['tenure_group']]['default'][$r['income']]['amount'] += $r['amount'];
						$inactive_loans_a[$r['tenure_group']]['default'][$r['income']]['count'] ++;
						$inactive_loans_a[$r['tenure_group']]['default'][$r['income']]['interest_revenue'] += $r['interest_revenue'];
						$inactive_loans_a[$r['tenure_group']]['default'][$r['income']]['other_revenue'] += $r['other_revenue'];
						$inactive_loans_a[$r['tenure_group']]['default'][$r['income']]['paid_principal'] += $r['paid_principal'];

						$data[$r['tenure_group']][$r['loan_status']][$r['income']]['amount'] -= $r['amount'];
						$data[$r['tenure_group']][$r['loan_status']][$r['income']]['count']--;
						$data[$r['tenure_group']][$r['loan_status']][$r['income']]['interest_revenue'] -= $r['interest_revenue'];
						$data[$r['tenure_group']][$r['loan_status']][$r['income']]['other_revenue'] -= $r['other_revenue'];
						$data[$r['tenure_group']][$r['loan_status']][$r['income']]['paid_principal'] -= $r['paid_principal'];

						// if(G('logs'))
						// echo $r['month'].", ".$r['account_number'].", ".$r['amount'].", ".$r['due']."<br />";
					}
					break;
				}
				//$previous_ps_date = $ps_r['date'];
			}
			//die();
		}

		// our own bad debts
		$sql = 
		"SELECT date_format(d.date, '%c') as month, d.amount, (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' AND book_id IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND deleted = 0) as due, 
		IFNULL((SELECT SUM(principal) FROM repayments WHERE disbursement_id = d.id AND date BETWEEN '2013-01-01' AND '2013-12-31' AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) AND deleted = 0), 0) as paid_principal, 

		(SELECT SUM(interest) FROM repayments WHERE disbursement_id = d.id AND deleted = 0) as interest_revenue, 
		(SELECT SUM(late_fee+contract_variation_fee+termination_fee) FROM repayments WHERE disbursement_id = d.id AND deleted = 0) as other_revenue, 

		IF(
			IF(d.borrower_annual_income > 0, d.borrower_annual_income, (SELECT annual_income FROM borrowers WHERE id = ap.borrower_id)) >= 30000, 'high', 'low'
		) as income,

		CEIL(installment_count/ROUND(tf.ratio/12)) as monthly_tenure, installment_count/ROUND(tf.ratio/12) as monthly_tenure_raw, IF(installment_count/ROUND(tf.ratio/12) < 1, '0', IF(installment_count/ROUND(tf.ratio/12) >= 3, '3', CEIL(installment_count/ROUND(tf.ratio/12)) )) as tenure_group, 

		IF((SELECT COUNT(*) FROM repayments WHERE disbursement_id = d.id AND late_fee+late_interest > 0 AND deleted = 0) > 0, 'late', 'ontime') as loan_status

		FROM disbursements d LEFT JOIN applications ap ON ap.id = d.application_id 
		LEFT JOIN loan_purposes lp ON ap.loan_purpose_id = lp.id 
		LEFT JOIN loan_types lt ON ap.loan_type_id = lt.id 
		LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id 
		WHERE 
		d.date BETWEEN '2013-01-01' AND '2013-12-31' AND 
		lp.name = 'Personal' AND lt.name = 'Unsecured' AND ap.deleted = 0 
		HAVING due > 0 
		ORDER BY d.date ASC
		";
		$result = $this->db->get_rows($sql);// or die($sql);
		//die($sql);
		foreach($result as $k=>$r)
		{
			$key = $r['month'];
			//$inactive_loans_a[$r['tenure_group']][$r['income']]['amount'] += $r['due'];
			$inactive_loans_a[$r['tenure_group']]['default'][$r['income']]['amount'] += $r['amount'];
			$inactive_loans_a[$r['tenure_group']]['default'][$r['income']]['count']++;
			$inactive_loans_a[$r['tenure_group']]['default'][$r['income']]['interest_revenue'] += $r['interest_revenue'];
			$inactive_loans_a[$r['tenure_group']]['default'][$r['income']]['other_revenue'] += $r['other_revenue'];
			$inactive_loans_a[$r['tenure_group']]['default'][$r['income']]['paid_principal'] += $r['paid_principal'];

			$data[$r['tenure_group']][$r['loan_status']][$r['income']]['amount'] -= $r['amount'];
			$data[$r['tenure_group']][$r['loan_status']][$r['income']]['count']--;
			$data[$r['tenure_group']][$r['loan_status']][$r['income']]['interest_revenue'] -= $r['interest_revenue'];
			$data[$r['tenure_group']][$r['loan_status']][$r['income']]['other_revenue'] -= $r['other_revenue'];
			$data[$r['tenure_group']][$r['loan_status']][$r['income']]['paid_principal'] -= $r['paid_principal'];
		}

		if(G('logs'))
		{
			print_r($inactive_loans_a);
			die();
		}



		$sheet->setCellValue("B5", $data['0']['ontime']['high']['count']);
		$sheet->setCellValue("B6", $data['0']['ontime']['high']['amount']);
		$sheet->setCellValue("B7", $data['0']['ontime']['high']['interest_revenue']);
		$sheet->setCellValue("B8", $data['0']['ontime']['high']['other_revenue']);
		$sheet->setCellValue("B9", $data['0']['ontime']['high']['paid_principal']);
		$sheet->setCellValue("C5", $data['0']['late']['high']['count']);
		$sheet->setCellValue("C6", $data['0']['late']['high']['amount']);
		$sheet->setCellValue("C7", $data['0']['late']['high']['interest_revenue']);
		$sheet->setCellValue("C8", $data['0']['late']['high']['other_revenue']);
		$sheet->setCellValue("C9", $data['0']['late']['high']['paid_principal']);

		$sheet->setCellValue("E5", $data['1']['ontime']['high']['count']);
		$sheet->setCellValue("E6", $data['1']['ontime']['high']['amount']);
		$sheet->setCellValue("E7", $data['1']['ontime']['high']['interest_revenue']);
		$sheet->setCellValue("E8", $data['1']['ontime']['high']['other_revenue']);
		$sheet->setCellValue("E9", $data['1']['ontime']['high']['paid_principal']);
		$sheet->setCellValue("F5", $data['1']['late']['high']['count']);
		$sheet->setCellValue("F6", $data['1']['late']['high']['amount']);
		$sheet->setCellValue("F7", $data['1']['late']['high']['interest_revenue']);
		$sheet->setCellValue("F8", $data['1']['late']['high']['other_revenue']);
		$sheet->setCellValue("F9", $data['1']['late']['high']['paid_principal']);

		$sheet->setCellValue("H5", $data['2']['ontime']['high']['count']);
		$sheet->setCellValue("H6", $data['2']['ontime']['high']['amount']);
		$sheet->setCellValue("H7", $data['2']['ontime']['high']['interest_revenue']);
		$sheet->setCellValue("H8", $data['2']['ontime']['high']['other_revenue']);
		$sheet->setCellValue("H9", $data['2']['ontime']['high']['paid_principal']);
		$sheet->setCellValue("I5", $data['2']['late']['high']['count']);
		$sheet->setCellValue("I6", $data['2']['late']['high']['amount']);
		$sheet->setCellValue("I7", $data['2']['late']['high']['interest_revenue']);
		$sheet->setCellValue("I8", $data['2']['late']['high']['other_revenue']);
		$sheet->setCellValue("I9", $data['2']['late']['high']['paid_principal']);

		$sheet->setCellValue("K5", $data['3']['ontime']['high']['count']);
		$sheet->setCellValue("K6", $data['3']['ontime']['high']['amount']);
		$sheet->setCellValue("K7", $data['3']['ontime']['high']['interest_revenue']);
		$sheet->setCellValue("K8", $data['3']['ontime']['high']['other_revenue']);
		$sheet->setCellValue("K9", $data['3']['ontime']['high']['paid_principal']);
		$sheet->setCellValue("L5", $data['3']['late']['high']['count']);
		$sheet->setCellValue("L6", $data['3']['late']['high']['amount']);
		$sheet->setCellValue("L7", $data['3']['late']['high']['interest_revenue']);
		$sheet->setCellValue("L8", $data['3']['late']['high']['other_revenue']);
		$sheet->setCellValue("L9", $data['3']['late']['high']['paid_principal']);



		$sheet->setCellValue("B12", $data['0']['ontime']['low']['count']);
		$sheet->setCellValue("B13", $data['0']['ontime']['low']['amount']);
		$sheet->setCellValue("B14", $data['0']['ontime']['low']['interest_revenue']);
		$sheet->setCellValue("B15", $data['0']['ontime']['low']['other_revenue']);
		$sheet->setCellValue("B16", $data['0']['ontime']['low']['paid_principal']);
		$sheet->setCellValue("C12", $data['0']['late']['low']['count']);
		$sheet->setCellValue("C13", $data['0']['late']['low']['amount']);
		$sheet->setCellValue("C14", $data['0']['late']['low']['interest_revenue']);
		$sheet->setCellValue("C15", $data['0']['late']['low']['other_revenue']);
		$sheet->setCellValue("C16", $data['0']['late']['low']['paid_principal']);

		$sheet->setCellValue("E12", $data['1']['ontime']['low']['count']);
		$sheet->setCellValue("E13", $data['1']['ontime']['low']['amount']);
		$sheet->setCellValue("E14", $data['1']['ontime']['low']['interest_revenue']);
		$sheet->setCellValue("E15", $data['1']['ontime']['low']['other_revenue']);
		$sheet->setCellValue("E16", $data['1']['ontime']['low']['paid_principal']);
		$sheet->setCellValue("F12", $data['1']['late']['low']['count']);
		$sheet->setCellValue("F13", $data['1']['late']['low']['amount']);
		$sheet->setCellValue("F14", $data['1']['late']['low']['interest_revenue']);
		$sheet->setCellValue("F15", $data['1']['late']['low']['other_revenue']);
		$sheet->setCellValue("F16", $data['1']['late']['low']['paid_principal']);

		$sheet->setCellValue("H12", $data['2']['ontime']['low']['count']);
		$sheet->setCellValue("H13", $data['2']['ontime']['low']['amount']);
		$sheet->setCellValue("H14", $data['2']['ontime']['low']['interest_revenue']);
		$sheet->setCellValue("H15", $data['2']['ontime']['low']['other_revenue']);
		$sheet->setCellValue("H16", $data['2']['ontime']['low']['paid_principal']);
		$sheet->setCellValue("I12", $data['2']['late']['low']['count']);
		$sheet->setCellValue("I13", $data['2']['late']['low']['amount']);
		$sheet->setCellValue("I14", $data['2']['late']['low']['interest_revenue']);
		$sheet->setCellValue("I15", $data['2']['late']['low']['other_revenue']);
		$sheet->setCellValue("I16", $data['2']['late']['low']['paid_principal']);

		$sheet->setCellValue("K12", $data['3']['ontime']['low']['count']);
		$sheet->setCellValue("K13", $data['3']['ontime']['low']['amount']);
		$sheet->setCellValue("K14", $data['3']['ontime']['low']['interest_revenue']);
		$sheet->setCellValue("K15", $data['3']['ontime']['low']['other_revenue']);
		$sheet->setCellValue("K16", $data['3']['ontime']['low']['paid_principal']);
		$sheet->setCellValue("L12", $data['3']['late']['low']['count']);
		$sheet->setCellValue("L13", $data['3']['late']['low']['amount']);
		$sheet->setCellValue("L14", $data['3']['late']['low']['interest_revenue']);
		$sheet->setCellValue("L15", $data['3']['late']['low']['other_revenue']);
		$sheet->setCellValue("L16", $data['3']['late']['low']['paid_principal']);



		$sheet->setCellValue("D5", $inactive_loans_a['0']['default']['high']['count']);
		$sheet->setCellValue("D6", $inactive_loans_a['0']['default']['high']['amount']);
		$sheet->setCellValue("D7", $inactive_loans_a['0']['default']['high']['interest_revenue']);
		$sheet->setCellValue("D8", $inactive_loans_a['0']['default']['high']['other_revenue']);
		$sheet->setCellValue("D9", $inactive_loans_a['0']['default']['high']['paid_principal']);

		$sheet->setCellValue("G5", $inactive_loans_a['1']['default']['high']['count']);
		$sheet->setCellValue("G6", $inactive_loans_a['1']['default']['high']['amount']);
		$sheet->setCellValue("G7", $inactive_loans_a['1']['default']['high']['interest_revenue']);
		$sheet->setCellValue("G8", $inactive_loans_a['1']['default']['high']['other_revenue']);
		$sheet->setCellValue("G9", $inactive_loans_a['1']['default']['high']['paid_principal']);

		$sheet->setCellValue("J5", $inactive_loans_a['2']['default']['high']['count']);
		$sheet->setCellValue("J6", $inactive_loans_a['2']['default']['high']['amount']);
		$sheet->setCellValue("J7", $inactive_loans_a['2']['default']['high']['interest_revenue']);
		$sheet->setCellValue("J8", $inactive_loans_a['2']['default']['high']['other_revenue']);
		$sheet->setCellValue("J9", $inactive_loans_a['2']['default']['high']['paid_principal']);

		$sheet->setCellValue("M5", $inactive_loans_a['3']['default']['high']['count']);
		$sheet->setCellValue("M6", $inactive_loans_a['3']['default']['high']['amount']);
		$sheet->setCellValue("M7", $inactive_loans_a['3']['default']['high']['interest_revenue']);
		$sheet->setCellValue("M8", $inactive_loans_a['3']['default']['high']['other_revenue']);
		$sheet->setCellValue("M9", $inactive_loans_a['3']['default']['high']['paid_principal']);

		$sheet->setCellValue("D12", $inactive_loans_a['0']['default']['low']['count']);
		$sheet->setCellValue("D13", $inactive_loans_a['0']['default']['low']['amount']);
		$sheet->setCellValue("D14", $inactive_loans_a['0']['default']['low']['interest_revenue']);
		$sheet->setCellValue("D15", $inactive_loans_a['0']['default']['low']['other_revenue']);
		$sheet->setCellValue("D16", $inactive_loans_a['0']['default']['low']['paid_principal']);

		$sheet->setCellValue("G12", $inactive_loans_a['1']['default']['low']['count']);
		$sheet->setCellValue("G13", $inactive_loans_a['1']['default']['low']['amount']);
		$sheet->setCellValue("G14", $inactive_loans_a['1']['default']['low']['interest_revenue']);
		$sheet->setCellValue("G15", $inactive_loans_a['1']['default']['low']['other_revenue']);
		$sheet->setCellValue("G16", $inactive_loans_a['1']['default']['low']['paid_principal']);

		$sheet->setCellValue("J12", $inactive_loans_a['2']['default']['low']['count']);
		$sheet->setCellValue("J13", $inactive_loans_a['2']['default']['low']['amount']);
		$sheet->setCellValue("J14", $inactive_loans_a['2']['default']['low']['interest_revenue']);
		$sheet->setCellValue("J15", $inactive_loans_a['2']['default']['low']['other_revenue']);
		$sheet->setCellValue("J16", $inactive_loans_a['2']['default']['low']['paid_principal']);

		$sheet->setCellValue("M12", $inactive_loans_a['3']['default']['low']['count']);
		$sheet->setCellValue("M13", $inactive_loans_a['3']['default']['low']['amount']);
		$sheet->setCellValue("M14", $inactive_loans_a['3']['default']['low']['interest_revenue']);
		$sheet->setCellValue("M15", $inactive_loans_a['3']['default']['low']['other_revenue']);
		$sheet->setCellValue("M16", $inactive_loans_a['3']['default']['low']['paid_principal']);








		$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
		$write_path = "files/Regulatory Excel.xls";
		$writer->save($write_path);
		
		$file = $write_path;

		if (file_exists($file)) {
			header('Content-Description: File Transfer');
			header('Content-Type: application/vnd.ms-excel');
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
			die("$file doesn't exist");
		}
		die();
	}

	function ageing_report_old($closing_date, $type='pdf')
	{
		set_time_limit(0);
		ini_set('memory_limit','256M');

		$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));

		$str=explode('-', $closing_date);
		$start_date = $str[0].'-'.$str[1].'-01';

		$sql="SELECT b.uid, b.name as borrower, ap.id as application_id, ap.account_number, d.id as did, d.amount as loan_amount,
				d.installment_count, DATE_FORMAT(d.date, '%d/%m/%Y') as loan_date, d.installment_count,
				((SELECT IFNULL(SUM(principal), 0) FROM payment_schedule WHERE disbursement_id = d.id AND skip=0 AND deleted=0) - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND deleted=0)) as total_principal_due,
				((SELECT IFNULL(SUM(principal), 0) FROM payment_schedule WHERE disbursement_id = d.id AND date >= '$start_date' AND skip=0 AND deleted=0) - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND date >= '$start_date' AND deleted=0)) as principal_due_30days,
				((SELECT IFNULL(SUM(principal), 0) FROM payment_schedule WHERE disbursement_id = d.id AND date > '$closing_date' - INTERVAL 60 DAY AND date <= '$closing_date' - INTERVAL 30 DAY AND skip=0 AND deleted=0) - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND date > '$closing_date' - INTERVAL 60 DAY AND date <= '$closing_date' - INTERVAL 30 DAY AND deleted=0)) as principal_due_60days,
				((SELECT IFNULL(SUM(principal), 0) FROM payment_schedule WHERE disbursement_id = d.id AND date > '$closing_date' - INTERVAL 90 DAY AND date <= '$closing_date' - INTERVAL 60 DAY AND skip=0 AND deleted=0) - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND date > '$closing_date' - INTERVAL 90 DAY AND date <= '$closing_date' - INTERVAL 60 DAY AND deleted=0)) as principal_due_90days,
				((SELECT IFNULL(SUM(principal), 0) FROM payment_schedule WHERE disbursement_id = d.id AND date > '$closing_date' - INTERVAL 120 DAY AND date <= '$closing_date' - INTERVAL 90 DAY AND skip=0 AND deleted=0) - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND date > '$closing_date' - INTERVAL 120 DAY AND date <= '$closing_date' - INTERVAL 90 DAY AND deleted=0)) as principal_due_120days,
				((SELECT IFNULL(SUM(principal), 0) FROM payment_schedule WHERE disbursement_id = d.id AND date < '$closing_date' - INTERVAL 120 DAY AND skip=0 AND deleted=0) - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND date < '$closing_date' - INTERVAL 120 DAY AND deleted=0)) as principal_due_above_120days,
				((SELECT IFNULL(SUM(interest), 0) FROM payment_schedule WHERE disbursement_id = d.id AND date <= '$closing_date' AND skip=0 AND deleted=0) - (SELECT IFNULL(SUM(interest), 0) FROM repayments WHERE disbursement_id = d.id AND date <= '$closing_date' AND deleted=0)) as total_interest_due,
				((SELECT IFNULL(SUM(interest), 0) FROM payment_schedule WHERE disbursement_id = d.id AND date BETWEEN '$closing_date' - INTERVAL 30 DAY AND '$closing_date' AND skip=0 AND deleted=0) - (SELECT IFNULL(SUM(interest), 0) FROM repayments WHERE disbursement_id = d.id AND date BETWEEN '$closing_date' - INTERVAL 30 DAY AND '$closing_date' AND deleted=0)) as interest_due_30days,
				((SELECT IFNULL(SUM(interest), 0) FROM payment_schedule WHERE disbursement_id = d.id AND date > '$closing_date' - INTERVAL 60 DAY AND date <= '$closing_date' - INTERVAL 30 DAY AND skip=0 AND deleted=0) - (SELECT IFNULL(SUM(interest), 0) FROM repayments WHERE disbursement_id = d.id AND date > '$closing_date' - INTERVAL 60 DAY AND date <= '$closing_date' - INTERVAL 30 DAY AND deleted=0)) as interest_due_60days,
				((SELECT IFNULL(SUM(interest), 0) FROM payment_schedule WHERE disbursement_id = d.id AND date > '$closing_date' - INTERVAL 90 DAY AND date <= '$closing_date' - INTERVAL 60 DAY AND skip=0 AND deleted=0) - (SELECT IFNULL(SUM(interest), 0) FROM repayments WHERE disbursement_id = d.id AND date > '$closing_date' - INTERVAL 90 DAY AND date <= '$closing_date' - INTERVAL 60 DAY AND deleted=0)) as interest_due_90days,
				((SELECT IFNULL(SUM(interest), 0) FROM payment_schedule WHERE disbursement_id = d.id AND date > '$closing_date' - INTERVAL 120 DAY AND date <= '$closing_date' - INTERVAL 90 DAY AND skip=0 AND deleted=0) - (SELECT IFNULL(SUM(interest), 0) FROM repayments WHERE disbursement_id = d.id AND date > '$closing_date' - INTERVAL 120 DAY AND date <= '$closing_date' - INTERVAL 90 DAY AND deleted=0)) as interest_due_120days,
				((SELECT IFNULL(SUM(interest), 0) FROM payment_schedule WHERE disbursement_id = d.id AND date < '$closing_date' - INTERVAL 120 DAY AND skip=0 AND deleted=0) - (SELECT IFNULL(SUM(interest), 0) FROM repayments WHERE disbursement_id = d.id AND date < '$closing_date' - INTERVAL 120 DAY AND deleted=0)) as interest_due_above_120days
				FROM applications ap
				LEFT JOIN borrowers b ON b.id = ap.borrower_id
				LEFT JOIN disbursements d ON d.application_id = ap.id
				WHERE ap.deleted=0  AND d.status=0 AND d.date <= '$closing_date'
				ORDER BY d.id ASC";
		$result = $this->db->query($sql);

		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$data['borrowers'][] = $r;
			}
		}
		//print '<pre>'; print_r($data['borrowers']); exit;

		$data['lender_name'] = get_option("lender_name");
		$data['closing_date'] = showdate($closing_date, get_option('date_display_format' , '%d-%m-%Y'));

		if($type == 'pdf')
		{
			$this->load->view('pdf/ageing_report_all', $data);
		}
		elseif($type == 'excel')
		{
			//generate spreadsheet
			require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
			$excel = new PHPExcel();
			$sheet = $excel->getActiveSheet();

			//set header columns
			$sheet->setCellValue("C4", "Outstanding");

			$sheet->setCellValue("A5", "Customer Name");
			$sheet->setCellValue("B5", "Loan Number");
			$sheet->setCellValue("C5",  "amount as " . date('d-m-Y', strtotime($closing_date)));
			$sheet->setCellValue("D5", "0-30 Days");
			$sheet->setCellValue("E5", "31-60 Days");
			$sheet->setCellValue("F5", "61-90 Days");
			$sheet->setCellValue("G5", "91-120 Days");
			$sheet->setCellValue("H5", "Above 120 Days");

			$sheet->getStyle("A5:H5")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
			$sheet->getStyle("A4:H5")->getFont()->setBold(true);

			$rcnt = 6;
			foreach($data['borrowers'] as $key => $r)
			{
				$sheet->setCellValue("A$rcnt", $r['borrower']);

				$sheet->setCellValue("A".($rcnt+1), "(Principal Due)");
				$sheet->getStyle("A".($rcnt+1))->getFont()->getColor()->setARGB('FFFF0000');

				$sheet->setCellValue("B$rcnt", $r['account_number']);
				$sheet->setCellValue("C$rcnt", $r['total_principal_due']);
				$sheet->setCellValue("D$rcnt", $r['principal_due_30days']);
				$sheet->setCellValue("E$rcnt", $r['principal_due_60days']);
				$sheet->setCellValue("F$rcnt", $r['principal_due_90days']);
				$sheet->setCellValue("G$rcnt", $r['principal_due_120days']);
				$sheet->setCellValue("H$rcnt", $r['principal_due_above_120days']);

				$rcnt++;

				$rcnt = $rcnt+2;
				$sheet->setCellValue("A$rcnt", $r['borrower']);
				$sheet->setCellValue("A".($rcnt+1), "(Interest Due)");
				$sheet->getStyle("A".($rcnt+1))->getFont()->getColor()->setARGB('FFFF0000');
				$sheet->setCellValue("B$rcnt", $r['account_number']);

				$sheet->setCellValue("C$rcnt", $r['total_interest_due']);
				$sheet->setCellValue("D$rcnt", $r['interest_due_30days']);
				$sheet->setCellValue("E$rcnt", $r['interest_due_60days']);
				$sheet->setCellValue("F$rcnt", $r['interest_due_90days']);
				$sheet->setCellValue("G$rcnt", $r['interest_due_120days']);
				$sheet->setCellValue("H$rcnt", $r['interest_due_above_120days']);

				$rcnt++;

				$rcnt++;
				$rcnt++;
				$sheet->getStyle("C5:H$rcnt")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$sheet->getStyle("C5:H$rcnt")->getNumberFormat()->setFormatCode("#,##0.00");

			}
			$rcnt++;

			$sheet->setSelectedCell("A3");

			//auto resize all cols
			foreach(array('A','B','C','D','E','F','G','H') as $col) {
				$sheet->getColumnDimension($col)->setAutoSize(true);
			}

			$sheet->setCellValue("A1", $data['lender_name']);
			$sheet->mergeCells("A1:H1");
			$sheet->setCellValue("A2", "Ageing Report as of {$data['closing_date']}");
			$sheet->mergeCells("A2:H2");

			$excel->getActiveSheet()->getStyle("A1:AZ$rcnt")->getFont()->setSize(10);
			$excel->getActiveSheet()->getStyle("A2:AZ2")->getFont()->getColor()->setARGB('FF466B9E');
			$excel->getActiveSheet()->getStyle("A1:AZ3")->getFont()->setBold(true);

			$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
			$write_path = "files/Ageing Report.xls";
			$writer->save( $write_path );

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
				die("Ageing Report: $file doesn't exist");
			}
		}
	}
	function ageing_report($closing_date, $type='pdf', $TB=false)
	{
		set_time_limit(0);
		ini_set('memory_limit','-1');
		$ignore=1;
		//total_principal_due

		$closing_date = iso_date($closing_date , get_option('date_input_format' , '%d-%m-%Y'));
		$closing_date_org=$closing_date;
		$str=explode('-', $closing_date);
		$start_date = $str[0].'-'.$str[1].'-01';

		
$status_check = "
					(
						(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND date <= '$closing_date' AND deleted = 0)) > 0 OR 
						(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) > '$closing_date' OR 
						d.status = '0' 
					) ";

		$sql="SELECT b.uid, b.name as borrower, ap.id as application_id, ap.account_number, d.id as did, d.amount as loan_amount,
				d.installment_count, DATE_FORMAT(d.date, '%d/%m/%Y') as loan_date, d.installment_count,
				((SELECT IFNULL(SUM(principal), 0) FROM payment_schedule WHERE disbursement_id = d.id AND skip=0 AND deleted=0) - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND deleted=0)) as total_principal_due,
				((SELECT IFNULL(SUM(interest), 0) FROM payment_schedule WHERE disbursement_id = d.id AND date <= '$closing_date' AND skip=0 AND deleted=0) - ((SELECT IFNULL(SUM(interest), 0) FROM repayments WHERE disbursement_id = d.id AND date <= '$closing_date' AND deleted=0) - (SELECT IFNULL(SUM(compound_interest), 0) FROM repayments WHERE disbursement_id = d.id AND date <= '$closing_date' AND deleted=0))) as total_interest_due

				FROM applications ap
				LEFT JOIN borrowers b ON b.id = ap.borrower_id 
				LEFT JOIN disbursements d ON d.application_id = ap.id 
				WHERE $status_check and ap.deleted=0   AND d.date <= '$closing_date' 
				ORDER BY d.id ASC";
			
		$result = $this->db->query($sql);

		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				
				$sql="SELECT principal, interest, compound_interest FROM `repayments`  where application_id='".$r['application_id']."' and deleted=0 and date <='$closing_date'";
				$repayments_rows = $this->db->query($sql);
				
				$repayments=array();
				$interests=array();
				$only_interests=array();

				while($r1 = mysqli_fetch_assoc($repayments_rows))
				{
					$repayments[]=$r1['principal'];
					$interests[]=$r1['interest'];
					$only_interests[]=$r1['interest'];
					/*
					$i_49=($r1['interest'] * 49)/100;
					if($r1['compound_interest'] > $i_49){

						$only_interests[]=$r1['interest'] - $r1['compound_interest'];
					}else{
						//$only_interests[]=$r1['interest'] - $r1['compound_interest'];
						$only_interests[]=$r1['interest'];
					}
					*/
					//$interests[]=$r1['interest'] -$r1['compound_interest'];
				}

				
				

				//////////////////////////////////////////
				$repayments_temp=array();
				$interests_temp=array();
				$only_interests_temp=array();
				
				$PS_PRINCIPAL=array();
				$PS_INTEREST=array();
				$sql="SELECT principal, interest FROM `payment_schedule`  where application_id='".$r['application_id']."' AND skip=0 AND deleted=0";
				$ps_rows = $this->db->query($sql);
				$payment_schedules=array();
				while($r2 = mysqli_fetch_assoc($ps_rows))
				{
					$PS_PRINCIPAL[]=$r2['principal'];
					$PS_INTEREST[]=$r2['interest'];

				}
				
				$counter=0;
				/*
				print_r($PS_PRINCIPAL);
				$ps = array_shift($PS_PRINCIPAL);
				print_r($PS_PRINCIPAL);
				die();
				*/
				
				while(1){
					$counter ++;
					if(count($repayments)==0) break;
					if(count($PS_PRINCIPAL) == 0) break;
					
					if(count($PS_PRINCIPAL) == 0) break;
					while(1){
						$counter ++;
						
						if(count($repayments)==0) break;
						if(count($PS_PRINCIPAL) == 0) break;
						


						if($repayments[0] < $PS_PRINCIPAL[0]){

							if($repayments[0] >= $PS_PRINCIPAL[0] - $ignore){
								$ps = array_shift($PS_PRINCIPAL);
								$repayments_temp[]=$repayments[0];
								$ps = array_shift($repayments);
								break;

							}else{
								
								$PS_PRINCIPAL[0]=$PS_PRINCIPAL[0] - $repayments[0];
								$repayments_temp[]=$repayments[0];
								$ps = array_shift($repayments);
								//break;

							}

						}else if($repayments[0] > $PS_PRINCIPAL[0]){

							$current_and_next=	$PS_PRINCIPAL[0] + $PS_PRINCIPAL[1];
							if($repayments[0] >= ($PS_PRINCIPAL[0] + $PS_PRINCIPAL[1]) - $ignore) {
								
								$repayments_temp[]=$PS_PRINCIPAL[0];
								$repayments[0]=$repayments[0]-$PS_PRINCIPAL[0];
								$ps = array_shift($PS_PRINCIPAL);
								break;

							}else{
								$repayments_temp[]=$repayments[0];
								$ps = array_shift($PS_PRINCIPAL);
								$ps = array_shift($repayments);
								break;

							}

						}else{
							$ps = array_shift($PS_PRINCIPAL);
							$repayments_temp[]=$repayments[0];
							$ps = array_shift($repayments);
							break;
						}

					}

				}

				//print "<pre>";print_r($only_interests);

				while(1){
					$counter ++;
					if(count($only_interests)==0) break;
					if(count($PS_INTEREST) == 0) break;
					
					if(count($PS_INTEREST) == 0) break;
					while(1){
						$counter ++;
						
						if(count($only_interests)==0) break;
						if(count($PS_INTEREST) == 0) break;
						
						$ignore=($PS_INTEREST[0] * 49)/100;

						if($only_interests[0] < $PS_INTEREST[0]){

							if($only_interests[0] >= $PS_INTEREST[0] - $ignore){
								$ps = array_shift($PS_INTEREST);
								//print "1 =".$only_interests[0]."<br>";
								$only_interests_temp[]=$only_interests[0];
								$ps = array_shift($only_interests);
								break;

							}else{
								
								$PS_INTEREST[0]=$PS_INTEREST[0] - $only_interests[0];
								$only_interests_temp[]=$only_interests[0];
								//print "2 =".$only_interests[0]."<br>";
								$ps = array_shift($only_interests);
								//break;

							}

						}else if($only_interests[0] > $PS_INTEREST[0]){

							$current_and_next=	$PS_INTEREST[0] + $PS_INTEREST[1];
							if($only_interests[0] >= ($PS_INTEREST[0] + $PS_INTEREST[1]) - $ignore) {
							
								
								//if remaing amount is less than ignore amount then allocate whole ammount to this repayment
								$remaining_after_deduction=$only_interests[0]-$PS_INTEREST[0];
								if($remaining_after_deduction <=$ignore){
									$only_interests_temp[]=$only_interests[0];
									//print "3 =".$only_interests[0]."<br>";
									$ps = array_shift($PS_INTEREST);
									$ps = array_shift($only_interests);
									break;
								}else{
									$only_interests_temp[]=$PS_INTEREST[0];
									//print "4 =".$PS_INTEREST[0]."remaining_after_deduction=$remaining_after_deduction ,  ignore=$ignore, PS_INTEREST={$PS_INTEREST[0]}<br>";
									$only_interests[0]=$only_interests[0]-$PS_INTEREST[0];
									$ps = array_shift($PS_INTEREST);
									break;
									
								}

								
								/*
								$only_interests_temp[]=$PS_INTEREST[0];
								$only_interests[0]=$only_interests[0]-$PS_INTEREST[0];
								$ps = array_shift($PS_INTEREST);
								break;
								*/

							}else{
								$only_interests_temp[]=$only_interests[0];
								//print "5 =".$only_interests[0]."<br>";
								$ps = array_shift($PS_INTEREST);
								$ps = array_shift($only_interests);
								break;

							}

						}else{
							$ps = array_shift($PS_INTEREST);
							$only_interests_temp[]=$only_interests[0];
							//print "6 =".$only_interests[0]."<br>";
							$ps = array_shift($only_interests);
							break;
						}

					}

				}

				//print "<pre>";print_r($interests);
				$repayments=$repayments_temp;
				$interests=$only_interests_temp;
				//print "<pre>";print_r($interests);die();
				///////////////////////////////////
				$ignore=1;
				$sql="SELECT * FROM `payment_schedule`  where application_id='".$r['application_id']."' AND skip=0 AND deleted=0";
				$ps_rows = $this->db->query($sql);
				$payment_schedules=array();
				while($r2 = mysqli_fetch_assoc($ps_rows))
				{
					
					$ignore=1;
					$contract_principal=$r2['principal'];
					$contract_interest=$r2['interest'];
					$paid_principal=0;
					$paid_interest=0;
					while(1){
						if($paid_principal >= $contract_principal){
							break;
						} 
						if($paid_principal - $contract_principal < $ignore){
							//break;
						} 
						if($contract_principal - $paid_principal < $ignore ){
							break;
						} 

						if(count($repayments)){
							$paid_principal=$paid_principal + $repayments[0];
							$repayment = array_shift($repayments);

							//$paid_interest=$paid_interest + $interests[0];
							//$interest = array_shift($interests);

							
						}else{
							
							break;
						}
					}
					$r2['contract_principal']=$contract_principal;
					$r2['paid_principal']=$paid_principal;
					$r2['Outstanding_amount']=$contract_principal - $paid_principal;
					
					
					//for interest start
					
					$contract_interest=$r2['interest'];
					
					$paid_interest=0;
					while(1){
						
						$ignore=2;
						
						//print "$paid_interest >= $contract_interest <br>";
						if($paid_interest >= $contract_interest){
							break;
						} 
						if($paid_interest - $contract_interest < $ignore){
							//break;
						} 
						if($contract_interest - $paid_interest < $ignore ){
							break;
						} 

						//$ignore=($contract_interest * 49)/100;
						if(count($interests)){
							$paid_interest=$paid_interest + $interests[0];
							$interest = array_shift($interests);
							
						}else{
							
							break;
						}
					}
					
					$r2['contract_interest']=$contract_interest;
					$r2['paid_interest']=$paid_interest;
					$r2['Outstanding_interest']=$contract_interest - $paid_interest;
					if($r2['Outstanding_interest'] < 0){
						$r2['Outstanding_interest']=0;
					}
					//for interest end

					//print "<pre>";print_r($r2);die();
					$payment_schedules[]=$r2;
					//$payment_schedules=$r2['principal']



				}

				//print "<pre>";print_r($payment_schedules);die();
				$zero=strtotime($closing_date_org);
				$day30=strtotime('-30 days',strtotime($closing_date_org));
				$day60=strtotime('-60 days',strtotime($closing_date_org));
				$day90=strtotime('-90 days',strtotime($closing_date_org));
				$day120=strtotime('-120 days',strtotime($closing_date_org));

				$r['principal_due_30days']=0;
				$r['principal_due_60days']=0;
				$r['principal_due_90days']=0;
				$r['principal_due_120days']=0;
				$r['principal_due_above_120days']=0;

				foreach($payment_schedules  as $key=>$value){
					
					if(strtotime($value['date']) > $day30){

						$r['principal_due_30days']=$r['principal_due_30days']+floatval($value['Outstanding_amount']);
						

					}
					if(strtotime($value['date']) < $zero &&  strtotime($value['date']) >= $day30 ){

						//$r['principal_due_30days']=$r['principal_due_30days']+$value['Outstanding_amount'];
					}
					if(strtotime($value['date']) < $day30 && strtotime($value['date']) >=$day60){
						
						$r['principal_due_60days']=$r['principal_due_60days']+$value['Outstanding_amount'];
					}
					if(strtotime($value['date']) < $day60 && strtotime($value['date']) >=$day90){
						$r['principal_due_90days']=$r['principal_due_90days']+$value['Outstanding_amount'];
					}
					if(strtotime($value['date']) < $day90 && strtotime($value['date']) >=$day120){
						$r['principal_due_120days']=$r['principal_due_120days']+$value['Outstanding_amount'];
					}
					if(strtotime($value['date']) < $day120){
						$r['principal_due_above_120days']=$r['principal_due_above_120days']+$value['Outstanding_amount'];
					}
				}
				
				//for interest start
				$r['interest_due_30days']=0;
				$r['interest_due_60days']=0;
				$r['interest_due_90days']=0;
				$r['interest_due_120days']=0;
				$r['interest_due_above_120days']=0;
				//print "<pre>";print_r($payment_schedules);die();
				foreach($payment_schedules  as $key=>$value){
					
					if(strtotime($value['date']) > strtotime($closing_date_org)){
						continue;
					}
					if(strtotime($value['date']) > $day30){

						$r['interest_due_30days']=$r['interest_due_30days']+floatval($value['Outstanding_interest']);
						

					}
					
					if(strtotime($value['date']) < $day30 && strtotime($value['date']) >=$day60){
						
						$r['interest_due_60days']=$r['interest_due_60days']+$value['Outstanding_interest'];
					}
					if(strtotime($value['date']) < $day60 && strtotime($value['date']) >=$day90){
						$r['interest_due_90days']=$r['interest_due_90days']+$value['Outstanding_interest'];
					}
					if(strtotime($value['date']) < $day90 && strtotime($value['date']) >=$day120){
						$r['interest_due_120days']=$r['interest_due_120days']+$value['Outstanding_interest'];
					}
					if(strtotime($value['date']) < $day120){
						$r['interest_due_above_120days']=$r['interest_due_above_120days']+$value['Outstanding_interest'];
					}
				}

				//for interest end				

				$r['payment_schedules']=$payment_schedules;
				$data['borrowers'][] = $r;
				//print "<pre>";print_r($r);die();

			}
		}
		//0-30 days
		//print "<pre>";print_r($data);die();
		foreach($data['borrowers'] as $key=>$value){
			//print "<pre>";print_r($value);
			$total_principal_due=0;
			//if($value['principal_due_30days'] > 0){
				$total_principal_due=$total_principal_due + $value['principal_due_30days'];
			//}
			//if($value['principal_due_60days'] > 0){
				$total_principal_due=$total_principal_due + $value['principal_due_60days'];
			//}
			//if($value['principal_due_90days'] > 0){
				$total_principal_due=$total_principal_due + $value['principal_due_90days'];
			//}
			//if($value['principal_due_120days'] > 0){
				$total_principal_due=$total_principal_due + $value['principal_due_120days'];
				$total_principal_due=$total_principal_due + $value['principal_due_above_120days'];
			//}
			$data['borrowers'][$key]['total_principal_due']=$total_principal_due;

		}
		
/*			//MAKE THE TOTAL ZERO IF OVERPAID IS UNDER 1$
			foreach($data['borrowers'] as $key=>$value){
				
				if($value['interest_due_30days'] > 0 && $value['interest_due_30days'] < $ignore){
					$data['borrowers'][$key]['interest_due_30days']=0;
				}
				if($value['interest_due_60days'] > 0 && $value['interest_due_60days'] < $ignore){
					$data['borrowers'][$key]['interest_due_60days']=0;
				}
				if($value['interest_due_90days'] > 0 && $value['interest_due_90days'] < $ignore){
					$data['borrowers'][$key]['interest_due_90days']=0;
				}
				if($value['interest_due_120days'] > 0 && $value['interest_due_120days'] < $ignore){
					$data['borrowers'][$key]['interest_due_120days']=0;
				}
				if($value['interest_due_above_120days'] > 0 && $value['interest_due_above_120days'] < $ignore){
					$data['borrowers'][$key]['interest_due_above_120days']=0;
				}
				

			}
*/
		
		if($TB){
			$total_interest_due_tb=0;
			foreach($data['borrowers'] as $key=>$value){
				
				if($value['interest_due_30days'] > 0){
					$total_interest_due_tb=$total_interest_due_tb + $value['interest_due_30days'];
				}
				if($value['interest_due_60days'] > 0){
					$total_interest_due_tb=$total_interest_due_tb + $value['interest_due_60days'];
				}
				if($value['interest_due_90days'] > 0){
					$total_interest_due_tb=$total_interest_due_tb + $value['interest_due_90days'];
				}
				if($value['interest_due_120days'] > 0){
					$total_interest_due_tb=$total_interest_due_tb + $value['interest_due_120days'];
				}
				if($value['interest_due_above_120days'] > 0){
					$total_interest_due_tb=$total_interest_due_tb + $value['interest_due_above_120days'];
				}
				

			}

			return $total_interest_due_tb;
		}
		$data['lender_name'] = get_option("lender_name");
		$data['closing_date_org'] = $closing_date_org;
		$data['closing_date'] = showdate($closing_date, get_option('date_display_format' , '%d-%m-%Y'));

		if($type == 'pdf')
		{
			$this->load->view('pdf/ageing_report_all', $data);
		}
		elseif($type == 'excel')
		{
			$filename='Ageing Report.csv';
			$f = fopen('php://memory', 'w'); 
			$delimiter=",";

			

			$header=array($data['lender_name'],'',"",
			"","","","","");
			 fputcsv($f, $header, $delimiter);
			$header=array("Ageing Report as of {$data['closing_date']}",
			"","","","","",'','');
			 fputcsv($f, $header, $delimiter);
			$header=array('','',"","","","","","");
			 fputcsv($f, $header, $delimiter);
			$header=array('','',"","","","","","");
			 fputcsv($f, $header, $delimiter);

			$header=array('','',"Outstanding","","","","","");
			 fputcsv($f, $header, $delimiter);

			$header=array('Customer Name','Loan Number',"amount as " . date('d-m-Y', strtotime($closing_date)),
			"0-30 Days","31-60 Days","61-90 Days","91-120 Days","Above 120 Days");
			 fputcsv($f, $header, $delimiter);
			

			
			$rcnt = 6;
			foreach($data['borrowers'] as $key => $r)
			{
				/*
				if($r['total_principal_due'] < 0.0001){
					$r['total_principal_due']=0;
				}
				if($r['principal_due_30days'] < 0.0001){
					$r['principal_due_30days']=0;
				}
				if($r['principal_due_60days'] < 0.0001){
					$r['principal_due_60days']=0;
				}
				if($r['principal_due_90days'] < 0.0001){
					$r['principal_due_90days']=0;
				}
				if($r['principal_due_120days'] < 0.0001){
					$r['principal_due_120days']=0;
				}
				if($r['principal_due_above_120days'] < 0.0001){
					$r['principal_due_above_120days']=0;
				}
				*/
				$total_interest_due = (($r['interest_due_30days']>0)?$r['interest_due_30days']:0) + (($r['interest_due_60days']>0)?$r['interest_due_60days']:0) + (($r['interest_due_90days']>0)?$r['interest_due_90days']:0) + (($r['interest_due_120days']>0)?$r['interest_due_120days']:0) + (($r['interest_due_above_120days']>0)?$r['interest_due_above_120days']:0);

				

				
				if(number_format($r['total_principal_due'],2)!=0){
				$data=array($r['borrower'], $r['account_number'], number_format($r['total_principal_due'],2),number_format($r['principal_due_30days'],2), number_format($r['principal_due_60days'],2), number_format($r['principal_due_90days'],2),  number_format($r['principal_due_120days'],2), number_format($r['principal_due_above_120days'],2));
				fputcsv($f, $data, $delimiter);
				$data=array("(Principal Due)", '', '','', '', '',  '', '');
				fputcsv($f, $data, $delimiter);

				$header=array('','',"","","","","","");
				 fputcsv($f, $header, $delimiter);
				}

				
				if(number_format($total_interest_due,2)!=0){ 
				$data=array($r['borrower'], $r['account_number'],$total_interest_due,  ($r['interest_due_30days']>0)?$r['interest_due_30days']:0, ($r['interest_due_60days']>0)?$r['interest_due_60days']:0,($r['interest_due_90days']>0)?$r['interest_due_90days']:0,($r['interest_due_120days']>0)?$r['interest_due_120days']:0, ($r['interest_due_above_120days']>0)?$r['interest_due_above_120days']:0);
				fputcsv($f, $data, $delimiter);
				$data=array("(Interest Due)", '', '','', '', '',  '', '');
				fputcsv($f, $data, $delimiter);
				$header=array('','',"","","","","","");
			 	fputcsv($f, $header, $delimiter);
			   }

			}
			
		    fseek($f, 0);
		    // tell the browser it's going to be a csv file
		    header('Content-Type: application/csv');
		    // tell the browser we want to save it instead of displaying it
		    header('Content-Disposition: attachment; filename="'.$filename.'";');
		    // make php send the generated csv lines to the browser
		    fpassthru($f);

		    die();
/////////////////////////////////////////////
			//generate spreadsheet
			require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
			$excel = new PHPExcel();
			$sheet = $excel->getActiveSheet();

			//set header columns
			$sheet->setCellValue("C4", "Outstanding");

			$sheet->setCellValue("A5", "Customer Name");
			$sheet->setCellValue("B5", "Loan Number");
			$sheet->setCellValue("C5",  "amount as " . date('d-m-Y', strtotime($closing_date)));
			$sheet->setCellValue("D5", "0-30 Days");
			$sheet->setCellValue("E5", "31-60 Days");
			$sheet->setCellValue("F5", "61-90 Days");
			$sheet->setCellValue("G5", "91-120 Days");
			$sheet->setCellValue("H5", "Above 120 Days");

			$sheet->getStyle("A5:H5")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
			$sheet->getStyle("A4:H5")->getFont()->setBold(true);

			$rcnt = 6;
			foreach($data['borrowers'] as $key => $r)
			{
				$total_interest_due = (($r['interest_due_30days']>0)?$r['interest_due_30days']:0) + (($r['interest_due_60days']>0)?$r['interest_due_60days']:0) + (($r['interest_due_90days']>0)?$r['interest_due_90days']:0) + (($r['interest_due_120days']>0)?$r['interest_due_120days']:0) + (($r['interest_due_above_120days']>0)?$r['interest_due_above_120days']:0);

				$sheet->setCellValue("A$rcnt", $r['borrower']);

				$sheet->setCellValue("A".($rcnt+1), "(Principal Due)");
				$sheet->getStyle("A".($rcnt+1))->getFont()->getColor()->setARGB('FFFF0000');

				$sheet->setCellValue("B$rcnt", $r['account_number']);
				$sheet->setCellValue("C$rcnt", $r['total_principal_due']);
				$sheet->setCellValue("D$rcnt", $r['principal_due_30days']);
				$sheet->setCellValue("E$rcnt", $r['principal_due_60days']);
				$sheet->setCellValue("F$rcnt", $r['principal_due_90days']);
				$sheet->setCellValue("G$rcnt", $r['principal_due_120days']);
				$sheet->setCellValue("H$rcnt", $r['principal_due_above_120days']);

				$rcnt++;

				$rcnt = $rcnt+2;
				$sheet->setCellValue("A$rcnt", $r['borrower']);
				$sheet->setCellValue("A".($rcnt+1), "(Interest Due)");
				$sheet->getStyle("A".($rcnt+1))->getFont()->getColor()->setARGB('FFFF0000');
				$sheet->setCellValue("B$rcnt", $r['account_number']);

				$sheet->setCellValue("C$rcnt", $total_interest_due);
				//$sheet->setCellValue("C$rcnt", 0);

				$sheet->setCellValue("D$rcnt", ($r['interest_due_30days']>0)?$r['interest_due_30days']:0);
				$sheet->setCellValue("E$rcnt", ($r['interest_due_60days']>0)?$r['interest_due_60days']:0);
				$sheet->setCellValue("F$rcnt", ($r['interest_due_90days']>0)?$r['interest_due_90days']:0);
				$sheet->setCellValue("G$rcnt", ($r['interest_due_120days']>0)?$r['interest_due_120days']:0);
				$sheet->setCellValue("H$rcnt", ($r['interest_due_above_120days']>0)?$r['interest_due_above_120days']:0);

				$rcnt++;

				$rcnt++;
				$rcnt++;
				$sheet->getStyle("C5:H$rcnt")->getAlignment()->setWrapText(true)->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
				$sheet->getStyle("C5:H$rcnt")->getNumberFormat()->setFormatCode("#,##0.00");

			}
			$rcnt++;

			$sheet->setSelectedCell("A3");

			//auto resize all cols
			foreach(array('A','B','C','D','E','F','G','H') as $col) {
				$sheet->getColumnDimension($col)->setAutoSize(true);
			}

			$sheet->setCellValue("A1", $data['lender_name']);
			$sheet->mergeCells("A1:H1");
			$sheet->setCellValue("A2", "Ageing Report as of {$data['closing_date']}");
			$sheet->mergeCells("A2:H2");

			$excel->getActiveSheet()->getStyle("A1:AZ$rcnt")->getFont()->setSize(10);
			$excel->getActiveSheet()->getStyle("A2:AZ2")->getFont()->getColor()->setARGB('FF466B9E');
			$excel->getActiveSheet()->getStyle("A1:AZ3")->getFont()->setBold(true);

			//$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
			//$write_path = "files/Ageing Report.xls";
			
			$writer = PHPExcel_IOFactory::createWriter($excel, 'CSV');
			$write_path = "files/Ageing Report.csv";
			
			$writer->save( $write_path );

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
				die("Ageing Report: $file doesn't exist");
			}
		}
	}

	function disbursement_summary($o, $c)
	{
		$ac = $this->load->controller("application");
		if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";

		//disbursments for sheet1
		$disbursements = get_loans("d.date BETWEEN '$o' AND '$c'");
		$excel[0]['header'][1] = array("Loan Number (Primary Key)",	"Date of Loan", "Customer ID", "Principle", "Duration", "Interest", "Payment Type", "Late Fee");
		foreach($disbursements as $d)
		{
			$excel[0]['entries'][] = array($d['account_number'], $d['date'], $d['b_uid'], $d['amount'], $d['installment_count'], "", "", "");
		}


		//repayments for sheet2
		$sql = "SELECT r.id, r.account_number, r.date, r.interest, r.principal, r.permit_fee, pt.name as payment_type FROM repayments r LEFT JOIN applications ap ON r.application_id = ap.id LEFT JOIN payment_types pt ON r.payment_type_id = pt.id WHERE r.date BETWEEN '$o' AND '$c' $ro_where AND r.deleted = 0";
		$repayments = $this->db->get_rows($sql);
		$excel[1]['header'][1] = array("PaymentID (Primary Key)", "Loan Number", "Date of Payment", "Interest Payment", "Principle Payment", "Fees Payment", "Payment Type");
		foreach($repayments as $r)
		{
			$excel[1]['entries'][] = array($r['id'], $r['account_number'], $r['date'], $r['interest'], $r['principal'], $r['permit_fee'], $r['payment_type']);
		}


		//payment schedule for sheet3
		//ScheduleID (Primary Key)	Loan Number	Date of Payment Due	Amount of Payment Due	Payment Due type
		$sql = "SELECT ps.id, d.account_number, ps.date, ps.amount, ps.principal, ps.interest FROM payment_schedule ps LEFT JOIN disbursements d ON ps.disbursement_id = d.id LEFT JOIN applications ap ON ps.application_id = ap.id WHERE ps.date BETWEEN '$o' AND '$c' $ro_where AND ps.deleted = 0";
		$payment_schedules = $this->db->get_rows($sql);
		$excel[2]['header'][1] = array("ScheduleID (Primary Key)", "Loan Number", "Date of Payment Due", "Amount of Principle", "Amount of Interest Due");
		foreach($payment_schedules as $r)
		{
			$excel[2]['entries'][] = array($r['id'], $r['account_number'], $r['date'], $r['principal'], $r['interest']);
		}

		//followups for sheet 4
		//Loan Number	Date	Details of Log
		$sql = "SELECT d.account_number, c.date, c.remarks FROM calls c LEFT JOIN disbursements d ON c.disbursement_id = d.id LEFT JOIN applications ap ON d.application_id = ap.id WHERE d.id IS NOT NULL AND c.date BETWEEN '$o' AND '$c' AND c.deleted = 0 $ro_where";
		//die($sql);
		$followups = $this->db->get_rows($sql);
		$excel[3]['header'][1] = array("Loan Number", "Date", "Details of Log");
		foreach($followups as $r)
		{
			$excel[3]['entries'][] = array($r['account_number'], $r['date'], $r['remarks']);
		}

		dump_excel($excel);
	}

	function mlcb($type, $status = '')
	{
		//only loans active on 1st oct 2015
		$ason = "2015-10-01";
		$registration_number = get_option("registration_number");
		$license_number = get_option("license_number");
		$lender_name = get_option("lender_name");
		$uen = get_option("registration_number");

		//logic:
		//OSP > 0 OR
		//a repayment exists after ASON date OR
		//loan is still active OR
		//loan is bad with a repayment after 12/02/2015

		#including bad debts
		if($status == "BD")
		{
			$status_check = "
			(
				(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND date <= '$ason' AND deleted = 0)) > 0 OR 
				(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) > '$ason' OR 
				d.status = '0' OR 
				(d.status = '2' AND (SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) >= '2015-02-12')
			)";
		}
		#all loans without bad debt
		else if($status == "AWBD")
		{
			$status_check = "
			(
				(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND date <= '$ason' AND deleted = 0)) > 0 OR 
				(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) > '$ason' OR 
				d.status = '0'
			) AND d.status != '2'";
		}
		else if($status == "2005")
		{
			$status_check = "(
				d.status != '0' AND 
				d.date BETWEEN '2005-01-01' AND '2015-09-30' AND 
				(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) <= '2015-09-30'
			)";
		}
		else
		{
			$status_check = "
			(
				(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND date <= '$ason' AND deleted = 0)) > 0 OR 
				(SELECT date FROM repayments WHERE disbursement_id = d.id AND deleted = 0 ORDER BY date DESC LIMIT 1) > '$ason' OR 
				d.status = '0'
			)";
		}
		
		// AND 
		//d.date <= '$ason'";

		$content = "";
		if($type == "loans")
		{
			$filename=$uen."_Loan.psv";
			$sql = 
			"SELECT d.date as loan_date, '$registration_number' as MLUEN, d.id as LonId, d.account_number as LonAppNo, 'Approved' as LonAppStt, date_format(d.date, '%d/%b/%Y') as LonAppDat, lt.name as LonTyp, lp.mlcb_code as LonPur, '' as LonRsnRej, d.amount as LonReqAmt, d.amount as LonPriAmt, date_format(d.date, '%d/%b/%Y') as LonStrDat, (SELECT date_format(date, '%d/%b/%Y') FROM payment_schedule ps WHERE d.id = ps.disbursement_id AND ps.deleted = 0 ORDER BY date DESC LIMIT 1) as LonEndDat, tf.name as LonPayPer, ROUND(d.interest_rate*tf1.ratio/12, 2) as RatNomInt, ROUND(d.late_interest_rate*tf1.ratio/12, 2) as RatLatInt, '0' as FeeUpf, d.late_fee as FeeLat, d.acceptance_fee as FeeAdm, d.contract_variation_fee+d.cheque_dishonour_fee+d.termination_fee as FeeOth, (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id AND skip = '0' AND deleted = 0) as InsNum, 'MLBranch' as MLBrn, '' as MLAdd, d.account_number as LonAgrNo

			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN loan_types lt ON ap.loan_type_id = lt.id 
			LEFT JOIN loan_purposes lp ON ap.loan_purpose_id = lp.id 
			LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id 
			LEFT JOIN time_frequencies tf1 ON d.interest_frequency_id = tf1.id 

			WHERE $status_check AND ap.deleted = 0";

			$result = $this->db->query($sql) or die($sql);
			if(mysqli_num_rows($result) > 0)
			{
				$content .= "$filename\r\n";
				$content .= mysqli_num_rows($result)."\r\n";
				$content .= "MLUEN|LonId|LonAppNo|LonAppStt|LonAppDat|LonTyp|LonPur|LonRsnRej|LonReqAmt|LonPriAmt|LonStrDat|LonEndDat|LonPayPer|RatNomInt|RatLatInt|FeeUpf|FeeLat|FeeAdm|FeeOth|InsNum|MLBrn|MLAdd|LonAgrNo\r\n";
			}
			while($r = mysqli_fetch_assoc($result))
			{
				//(2016-01-29)Updated by Ryan.
				/* if($r['LonPur'] == "Business")
					$r['LonPur'] = "BUSINESS";
				else if($r['LonPur'] == "Education")
					$r['LonPur'] = "PEREDU";
				else if($r['LonPur'] == "Medical")
					$r['LonPur'] = "PERMED";
				else if($r['LonPur'] == "Others" || $r['LonPur'] == "Renovation" || $r['LonPur'] == "Domestic" || $r['LonPur'] == "Personal" || $r['LonPur'] == "Vehicle")
					$r['LonPur'] = "PEROTH"; */

				$loan_date = array_shift($r);
				
				#LonAppNo code
				$r['LonAppNo'] = $r['LonAppNo'] ? $r['LonAppNo'] : $r['LonAgrNo'];
				
				$prefix_start_date = get_option("prefix_start_date")? get_option("prefix_start_date"): '';
				$prefix_start_date = iso_date($prefix_start_date, get_option('date_input_format' , '%d-%m-%Y'));

				$mlcb_application_number_prefix = '';
				/* old
				if($loan_date >= $prefix_start_date) 
					$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
				*/
				if(date('Y-m-d') >= $prefix_start_date) {
					//changed by Prashant on 21-12-2017 to handle migrated branch data
					if(get_option("branch_data_migrated")){
						$apps = $this->db->get_first("SELECT apps FROM disbursements WHERE id = ".$r['LonId']);
						switch($apps){
							case 'main':
								$mlcb_application_number_prefix = get_option("main_mlcb_application_number_prefix") ? get_option("main_mlcb_application_number_prefix"): '';
							break;
							case 'branch':
								$mlcb_application_number_prefix = get_option("branch_mlcb_application_number_prefix") ? get_option("branch_mlcb_application_number_prefix"): '';
							break;
							default:
								$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
						}
					}else{
						$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
					}
				
				}
					//$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
				if(get_option("branch_data_migrated")){
					$r['LonAppNo']=rtrim($r['LonAppNo'],'BR');
				}
				
				$r['LonAppNo'] = $mlcb_application_number_prefix.$r['LonAppNo'];
				#LonAppNo code

				if($r['LonPayPer'] == "annually")
					$r['LonPayPer'] = "Yearly";
				if($r['LonPayPer'] == "payday")
					$r['LonPayPer'] = "Others";
				
				//(2016-01-28) Ryan
				if(get_option('lender_branch'))
					$r['MLBrn'] = get_option('lender_branch');

				// (2016-01-12) Ryan: remove '-' when converting multiple lines to a single line
				$r['MLAdd'] = get_option("address1");
				$r['MLAdd'] = str_replace("\r\n", " ", $r['MLAdd']);
				$r['MLAdd'] = str_replace("\n\r", " ", $r['MLAdd']);
				$r['MLAdd'] = str_replace("\r", " ", $r['MLAdd']);
				$r['MLAdd'] = str_replace("\n", " ", $r['MLAdd']);
				$r['MLAdd'] = preg_replace("/ {2,}/", " ", $r['MLAdd']); // (2016-01-12) Ryan: replace multiple spaces to a single space
				
				//(2016-01-12) Ryan: set default value for LonEndDat = 1 month after loan start date
				if(empty($r['LonEndDat']))
				{
					$mysql_date = date_create_from_format('d/M/Y', $r['LonStrDat'])->format('Y-m-d');
					$r['LonEndDat'] = date('d/M/Y', strtotime($mysql_date . ' +1 month'));
				}
				
				$content .= implode("|", $r)."\r\n";
			}
		}

		else if($type == "ps")
		{
			$filename=$uen."_Installment.psv";
			$sql = 
			"SELECT '$registration_number' as MLUEN, d.id as LonID, '' as InsNo, ps.principal as InsPriAmt, ps.interest as InsIntAmt, date_format(ps.date, '%d/%b/%Y') as InsDueDat

			FROM payment_schedule ps 
			LEFT JOIN disbursements d on ps.disbursement_id = d.id

			WHERE $status_check AND ps.deleted = 0";

			$result = $this->db->query($sql) or die($sql);
			if(mysqli_num_rows($result) > 0)
			{
				$content .= "$filename\r\n";
				$content .= mysqli_num_rows($result)."\r\n";
				$content .= "MLUEN|LonID|InsNo|InsPriAmt|InsIntAmt|InsDueDat\r\n";
			}
			while($r = mysqli_fetch_assoc($result))
			{
				if(!$counter[$r['LonID']])
					$counter[$r['LonID']] = 1;
				else
					$counter[$r['LonID']]++;

				$r['InsNo'] = $counter[$r['LonID']];
				$content .= implode("|", $r)."\r\n";
			}
		}

		else if($type == "repayments")
		{
			$filename=$uen."_Payment.psv";
			$sql = 
			"SELECT '$registration_number' as MLUEN, d.id as LonID, r.id as PayRefNo, date_format(r.date, '%d/%b/%Y') as PayDat, r.principal as PayAmt, r.interest as PayIntAmt, '0' as PayUpfFee, r.late_fee as PayLatFee, r.acceptance_fee as PayAdmFee, r.contract_variation_fee+r.cheque_dishonoured_fee+r.termination_fee+r.legal_fee as PayOthFee, r.late_interest as PayOth, 
			IF(r.book_id = (SELECT id FROM books WHERE name = 'Bad Debt Book'), 
				'BD', 
				IF(r.book_id = (SELECT id FROM books WHERE name = 'Goodwill Book'), 
					'CO', 
					IF(d.status = '1' AND r.book_id NOT IN (SELECT id FROM books WHERE name IN ('Bad Debt Book','Goodwill Book')) AND r.id = (SELECT id FROM repayments WHERE disbursement_id=d.id AND deleted = 0 order by date DESC, id DESC limit 1),
						'CL'
						,''
					)
				)
			) as PayStt 

			FROM repayments r  
			LEFT JOIN disbursements d on r.disbursement_id = d.id

			WHERE $status_check AND r.deleted = 0";
			//die($sql);
			$result = $this->db->query($sql) or die($sql);
			if(mysqli_num_rows($result) > 0)
			{
				$content .= "$filename\r\n";
				$content .= mysqli_num_rows($result)."\r\n";
				$content .= "MLUEN|LonID|PayRefNo|PayDat|PayAmt|PayIntAmt|PayUpfFee|PayLatFee|PayAdmFee|PayOthFee|PayOth|PayStt\r\n";
			}
			while($r = mysqli_fetch_assoc($result))
			{
				$content .= implode("|", $r)."\r\n";
			}
		}

		else if($type == "borrowers")
		{
			$filename=$uen."_Applicant.psv";
			$sql = 
			"SELECT '$registration_number' as MLUEN, d.id as LonID, IF(b.borrower_type_id = '2', bc.incorporation_number, b.uid) as IDNo, b.name as IDNam, IF(b.borrower_type_id = '2', 'UEN', idt.name) as IDTyp, c.dp_code as Nat, 'M' as Obl, IF(b.gender IN ('', 'M'), 'Male', IF(b.gender = 'F', 'Female', b.gender)) as Gen, eg.name as EthGrp, date_format(b.dob, '%d/%b/%Y') as BthDat, b.company as CurEmp, b.specialisation_code as Spc, b.position_code as Pos, ROUND(d.borrower_annual_income/12, 2) as IncMon, ROUND(d.borrower_annual_income/2, 2) as IncPas6Mon, b.property_ownership as ProOwn, '' as AddBlk, '' as AddStr, '' as AddUnt, '' as AddBld, b.pincode as AddPos, b.address1 as AddFul, ca.dp_code as AddCty, IF(idt.name = 'Singapore PR No', 'YES', 'NO') as SPR

			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers b ON ap.borrower_id = b.id 
			LEFT JOIN borrowers_corporate bc ON b.id = bc.borrower_id 
			LEFT JOIN identification_types idt ON b.identification_type_id = idt.id
			LEFT JOIN countries c ON b.country_id = c.id 
			LEFT JOIN countries ca ON ca.id = b.country_address_id 
			LEFT JOIN ethnic_group eg ON eg.id = b.ethnic_group_id 


			WHERE $status_check AND ap.deleted = 0";
			//die($sql);


			$result = $this->db->query($sql) or die("error - $sql");
			if(mysqli_num_rows($result) > 0)
			{
				$content .= "$filename\r\n";
				$content .= mysqli_num_rows($result)."\r\n";
				$content .= "MLUEN|LonID|IDNo|IDNam|IDTyp|Nat|Obl|Gen|EthGrp|BthDat|CurEmp|Spc|Pos|IncMon|IncPas6Mon|ProOwn|AddBlk|AddStr|AddUnt|AddBld|AddPos|AddFul|AddCty|SPR\r\n";
			}
			while($r = mysqli_fetch_assoc($result))
			{
				if($r['IDTyp'] == "Singapore NRIC No" || $r['IDTyp'] == "Singapore PR No")
					$r['IDTyp'] = "NRIC";
				else if($r['IDTyp'] == "Foreign Identification Number")
					$r['IDTyp'] = "FINO";
				else if($r['IDTyp'] == "Passport No.")
					$r['IDTyp'] = "PASS";
				else if($r['IDTyp'] == "Others" || $r['IDTyp'] == "VISIT PASS")
					$r['IDTyp'] = "OPASS";
				else if($r['IDTyp'] == "Employment Pass")
					$r['IDTyp'] = "EMPL";
				else if($r['IDTyp'] == "Work Permit")
					$r['IDTyp'] = "WORK";
				else if($r['IDTyp'] == "Unique Entity No")
					$r['IDTyp'] = "UEN";
				
				if($r['IDTyp'] == "UEN")
				{
					$r['SPR'] = "";
					$r['Gen'] = "";
					$r['EthGrp'] = "";
					$r['BthDat'] = "";
					$r['CurEmp'] = "";
					$r['Spc'] = "";
					$r['Pos'] = "";
					$r['IncMon'] = "0";
					$r['IncPas6Mon'] = "0";
					$r['ProOwn'] = "";
				}

				// (2016-01-12) Ryan: remove '-' when converting multiple lines to a single line
				$r['AddFul'] = str_replace("\r\n", " ", $r['AddFul']);
				$r['AddFul'] = str_replace("\n\r", " ", $r['AddFul']);
				$r['AddFul'] = str_replace("\r", " ", $r['AddFul']);
				$r['AddFul'] = str_replace("\n", " ", $r['AddFul']);
				$r['AddFul'] = preg_replace("/ {2,}/", " ", $r['AddFul']); //(2016-01-12) Ryan: replace multiple spaces to a single space

				// (2016-01-12) Ryan: remove '-' when converting multiple lines to a single line
				$r['CurEmp'] = str_replace("\r\n", " ", $r['CurEmp']);
				$r['CurEmp'] = str_replace("\n\r", " ", $r['CurEmp']);
				$r['CurEmp'] = str_replace("\r", " ", $r['CurEmp']);
				$r['CurEmp'] = str_replace("\n", " ", $r['CurEmp']);
				$r['CurEmp'] = preg_replace("/ {2,}/", " ", $r['CurEmp']); //(2016-01-12) Ryan: replace multiple spaces to a single space

				$content .= implode("|", $r)."\r\n";
			}
		}

		else if($type == "ml")
		{
			$filename=$uen."_MoneyLender.psv";

			$content .= "$filename\r\n";
			$content .= "1\r\n";
			$content .= "MLUEN|MLNam|MLLic\r\n";
			$content .= "$registration_number|$lender_name|$license_number\r\n";
		}

		load_helper("download");
		force_download($filename, $content);
	}
	
	/* (2016-10-13)Ryan: Called in order to refresh Dashboard's MLCB Balance and MLCB free searches */
	function mlcb_gss_today()
	{
		$_GET['opening_date'] = $_GET['closing_date'] = date('d/M/Y');
		
		/* set to trigger returned data in json format */
		$_GET['return_json'] = true;
		
		$this->mlcb_gss();
	}

	function mlcb_gss()
	{
		$opening_date = G('opening_date');
		//die($opening_date);
		$closing_date = G('closing_date');

		$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
		$url = "http://$mlcb_ip/dpapi/submit.php";

		if(get_option("enable_mlcb_direct_connection"))
			$url = site_url("dpapi/submit");

		$ApiKey = get_option('mlcb_api_key');
		$ApiSec = get_option('mlcb_api_secret');
		$registration_number = get_option("registration_number");
		$vt_user_id = session_get('uid'); 

		$ids = count($_POST['id']) ? $_POST['id'] : array($id);
		foreach($ids as $id)
		{
			$request_data = array(
				'MLInf' => array(
					'MLId' => $registration_number,
				    'UsrId' => $vt_user_id,
				    'ApiKey' => $ApiKey,
				    'ApiSec' => $ApiSec,
				), 
				'ReqInf' => array(
					'StrDat' => $opening_date,
					'EndDat' => $closing_date,
				), 
			);

			$params['function'] = "GetSubmissionSummary";
			$params['request_data'] = $request_data;

			$params = http_build_query($params);
			
			$c = curl_init();

			$options = array( 
				CURLOPT_RETURNTRANSFER => true,
				//CURLOPT_HEADER         => true,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_SSL_VERIFYHOST => false,
				CURLOPT_SSL_VERIFYPEER => false,
		
				CURLOPT_USERAGENT      => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
				//CURLOPT_VERBOSE        => true,
				CURLOPT_URL            => $url ,
				CURLOPT_SSLCERT => "mlas.pem" ,
				CURLOPT_SSLCERTPASSWD => "abcd" ,
		
				CURLOPT_POSTFIELDS => $params,
			);
	
			curl_setopt_array($c , $options);
	
			$output = curl_exec($c);

			// var_dump($output);
			// die();
			ob_start(); var_dump($output); $dump = ob_get_clean();
			//flash_message("info", "output: $dump");
			//die($output);
			
			$oa = json_decode($output);
			
			if($oa->GetSubSumRes->Ord->OrdStt == "Success")
			{
				/* (2016-10-13)Ryan: do not show as flash message in browser */
				if($_GET['return_json'])
				{
					/* save in options table */
					set_option("mlcb_PtsBal", $oa->GetSubSumRes->Ord->PtsBal);
					set_option("mlcb_FreSrc", $oa->GetMLCBRes->Ord->FreSrc);

					die(json_encode(array('PtsBal' => number_format($oa->GetSubSumRes->Ord->PtsBal, 2, '.', ''), 'FreSrc' => $oa->GetSubSumRes->Ord->FreSrc)));
				}
				
				$message = "";
				$message .= "Approved Loan Submissions: ".$oa->GetSubSumRes->MLSum->TolNumLon."<br />";
				$message .= "Approved Secured Loan Submission Amount: ".$oa->GetSubSumRes->MLSum->TolSecAmt."<br />";
				$message .= "Approved Unsecured Loan Submission Amount: ".$oa->GetSubSumRes->MLSum->TolUnSecAmt."<br />";
				$message .= "Approved Repayment Submissions: ".$oa->GetSubSumRes->MLSum->TolNumPay."<br />";
				$message .= "Approved Repayment Submissions Amount(includes all kinds of amounts): ".$oa->GetSubSumRes->MLSum->TolPayAmt;

				flash_message("success", $message);
				//flash_message("info", "$dump");
			}
			else
			{
				/* (2016-10-13)Ryan: do not show as flash message in browser */
				if($_GET['return_json']) die();
					
				flash_message("error", "Failed - $dump");
			}
			goback();
		}
	}

	function mlcb_load_app_details()
	{
		$LonAppNo = G('LonAppNo');
		
		$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
		$url = "http://$mlcb_ip/dpapi/submit.php";

		if(get_option("enable_mlcb_direct_connection"))
			$url = site_url("dpapi/submit");

		$ApiKey = get_option('mlcb_api_key');
		$ApiSec = get_option('mlcb_api_secret');
		$registration_number = get_option("registration_number");
		$vt_user_id = session_get('uid'); 

		$ids = count($_POST['id']) ? $_POST['id'] : array($id);
		foreach($ids as $id)
		{
			$request_data = array(
				'MLInf' => array(
					'MLId' => $registration_number,
				    'UsrId' => $vt_user_id,
				    'ApiKey' => $ApiKey,
				    'ApiSec' => $ApiSec,
				), 
				'ReqInf' => array(
					'LonAppNo' => $LonAppNo
				), 
			);

			$params['function'] = "GetLoanPaymentDetails";
			$params['request_data'] = $request_data;

			$params = http_build_query($params);
			
			$c = curl_init();

			$options = array( 
				CURLOPT_RETURNTRANSFER => true,
				//CURLOPT_HEADER         => true,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_SSL_VERIFYHOST => false,
				CURLOPT_SSL_VERIFYPEER => false,
		
				CURLOPT_USERAGENT      => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
				//CURLOPT_VERBOSE        => true,
				CURLOPT_URL            => $url ,
				CURLOPT_SSLCERT => "mlas.pem" ,
				CURLOPT_SSLCERTPASSWD => "abcd" ,
		
				CURLOPT_POSTFIELDS => $params,
			);
	
			curl_setopt_array($c , $options);
			$output = curl_exec($c);
			$oa = json_decode($output);
			//print "<pre>";print_r($oa);die();
			if(isset($oa->GetLonPayDetRes->Err)){
				$message .= "Err: ".$oa->GetLonPayDetRes->Err."<br>";
			}else{
				$message = '';
				$message .= "LonDet: <br />";	
			}
			foreach($oa->GetLonPayDetRes->LonDet as $k=>$v)
			{
				$message .= "$k: $v<br />";
			}

			$message .= "<br />";
			$aa='';
			if(isset($oa->GetLonPayDetRes->PayDets)){
				$aa = $oa->GetLonPayDetRes->PayDets;
			}
			if(isset($oa->GetLonPayDetRes->PayDets->PayDet)){
				$aa = $oa->GetLonPayDetRes->PayDets->PayDet;
			}
			
			foreach($aa as $k=>$v)
			{
				$message .= "PayDet: <br />";
				foreach($v as $k1=>$v1)
				{
					$message .= "$k1: $v1<br />";
				}
			}
			$message .= "<br />";
			foreach($oa->GetLonPayDetRes->AppDets as $k=>$v)
			{
				$message .= "AppDet: <br />";
				foreach($v as $k1=>$v1)
				{
					$message .= "$k1: ".print_r($v1,1)."<br />";
				}
			}

			flash_message("success", $message);
			goback();
		}
	}

	function mlcb_pss($dpref='')
	{
		$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
		$url = "http://$mlcb_ip/dpapi/submit.php";

		if(get_option("enable_mlcb_direct_connection"))
			$url = site_url("dpapi/submit");

		$ApiKey = get_option('mlcb_api_key');
		$ApiSec = get_option('mlcb_api_secret');
		$registration_number = get_option("registration_number");
		$vt_user_id = session_get('uid'); 

	
		$request_data = array(
			// 'GetLonTtlPaySum' => array(
				'MLInf' => array(
					'MLId' => $registration_number,
				    'UsrId' => $vt_user_id,
				    'ApiKey' => $ApiKey,
				    'ApiSec' => $ApiSec,
				), 
				'ReqInf' => array(
					'DPREF' => !empty($dpref)?$dpref:get_option("last_fortnightly_ref"), 
				), 
			// ), 
		);
		
		$params['function'] = "GetLoanTotalPayableSummary";
		$params['request_data'] = $request_data;

		print_r($params);
		$params = http_build_query($params);
		
		$c = curl_init();

		$options = array( 
			CURLOPT_RETURNTRANSFER => true,
			//CURLOPT_HEADER         => true,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_SSL_VERIFYHOST => false,
			CURLOPT_SSL_VERIFYPEER => false,
	
			CURLOPT_USERAGENT      => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
			//CURLOPT_VERBOSE        => true,
			CURLOPT_URL            => $url ,
			CURLOPT_SSLCERT => "mlas.pem" ,
			CURLOPT_SSLCERTPASSWD => "abcd" ,
	
			CURLOPT_POSTFIELDS => $params,
		);

		curl_setopt_array($c , $options);

		$output = curl_exec($c);

		// var_dump($output);
		// die();
		ob_start(); var_dump($output); $dump = ob_get_clean();
		//flash_message("info", "output: $dump");
		//die($output);
		
		$oa = json_decode($output);
		// var_dump($oa);
		// die("asd");
	
		$message = "";
		$message .= "Error: ".$oa->SubLonTtlPayRes->Err."<br />";
		$message .= "Status: ".$oa->SubLonTtlPayRes->Stt."<br />";
		$message .= "Total Loan Payable Received Stated in the file from moneylender: ".$oa->SubLonTtlPayRes->TtlLonStd."<br />";
		$message .= "Total Loan Payable Received: ".$oa->SubLonTtlPayRes->TtlLonRcd."<br />";
		$message .= "Total Loan Payable Loaded: ".$oa->SubLonTtlPayRes->TtlLonLod."<br />";
		$message .= "Total Number of records with error: ".$oa->SubLonTtlPayRes->TtlErrRcd."<br />";

		flash_message("info", $message);
		
		/* (2016-08-31)Ryan: Show all returned list of MLCB Error responses */
		if($oa->SubLonTtlPayRes->ErrLsts && $oa->SubLonTtlPayRes->ErrLsts->ErrLst && count($oa->SubLonTtlPayRes->ErrLsts->ErrLst))
		{
			foreach($oa->SubLonTtlPayRes->ErrLsts->ErrLst as $ErrLst)
			{
				$message = "MLCB Error Response:<br>
					Original record: {$ErrLst->OrgRcd}<br>
					Record Error: {$ErrLst->RcdErr}
				";
				flash_message("error", $message);
			}
		}
		//flash_message("info", "$dump");
		
		goback();
	}

	//Account Reconciliation Reports
	function arr()
	{
		$data[0]['A1'] = "Name of Moneylender";
		$data[0]['A2'] = "Account Reconciliation Reports";
		$data[0]['A3'] = "For Data submission to MLCB as of 23 Feb 2016";
		$data[0]['B1'] = get_option("lender_name");

		$data[0]['A5'] = "Table 1";
		$data[0]['A6'] = "LoanDate";
		$data[0]['B6'] = "Original Principal Loan Amount";
		$data[0]['C6'] = "Balance Principal Loan Amount";
		$data[0]['D6'] = "Total Amount Payable ( a + b + c + d + e + f + g)";
		$data[0]['E6'] = "Total Principal Payable (a)";
		$data[0]['F6'] = "Total Interests Payable (b)";
		$data[0]['G6'] = "Total Late Interests Payable (c) ";
		$data[0]['H6'] = "Total Compound Interests Payable (d)";
		$data[0]['I6'] = "Total Late Fee Payable (e)";
		$data[0]['J6'] = "Total Admin Fee Payable (f)";
		$data[0]['K6'] = "Total Other Fee Payable (g)";

		$data[0]['A7'] = "On or before 31 oct 2015";

		$pre_oct_stats = stats('0000-00-00', '2015-10-31');
		$data[0]['B7'] = max($pre_oct_stats['disbursements']['amount'], 0);
		$data[0]['C7'] = max($pre_oct_stats['osp'], 0);
		//$data[0]['D7'] = "";
		$data[0]['E7'] = max($pre_oct_stats['arf']['principal'], 0);
		$data[0]['F7'] = max($pre_oct_stats['arf']['interest'] - $pre_oct_stats['arf']['compound_interest'], 0);
		$data[0]['G7'] = max($pre_oct_stats['arf']['late_interest'], 0);
		$data[0]['H7'] = max($pre_oct_stats['arf']['compound_interest'], 0);
		$data[0]['I7'] = max($pre_oct_stats['arf']['late_fee'], 0);
		$data[0]['J7'] = "0";
		$data[0]['K7'] = max($pre_oct_stats['arf']['contract_variation_fee'], 0);
		$data[0]['D7'] = max($data[0]['E7']+$data[0]['F7']+$data[0]['G7']+$data[0]['H7']+$data[0]['I7']+$data[0]['J7']+$data[0]['K7'], 0);

		$month = 11;
		$month_label = $month;
		$year = 2015;
		$c = 8;
		
		while(intval("$year$month_label") <= intval(date("Ym")))
		{
			$ts = strtotime("$year-$month_label-01");
			$ldate = date('t', $ts);
			$cdate = "$year-$month_label-$ldate";
			
			if(intval("$year$month_label") == intval(date("Ym")))
				$cdate = date("Y-m-d");
			
			$stats = stats("$year-$month_label-01", $cdate);

			$data[0]["A$c"] = "$year-$month_label-01 to $cdate";
			$data[0]["B$c"] = max($stats['disbursements']['amount'], 0);
			$data[0]["C$c"] = max($stats['osp'], 0);
			//$data[0]["D$c"] = "";
			$data[0]["E$c"] = max($stats['arf']['principal'], 0);
			$data[0]["F$c"] = max($stats['arf']['interest'] - $stats['arf']['compound_interest'], 0);
			$data[0]["G$c"] = max($stats['arf']['late_interest'], 0);
			$data[0]["H$c"] = max($stats['arf']['compound_interest'], 0);
			$data[0]["I$c"] = max($stats['arf']['late_fee'], 0);
			$data[0]["J$c"] = "0";
			$data[0]["K$c"] = max($stats['arf']['contract_variation_fee'], 0);
			$data[0]["D$c"] = max($data[0]["E$c"]+$data[0]["F$c"]+$data[0]["G$c"]+$data[0]["H$c"]+$data[0]["I$c"]+$data[0]["J$c"]+$data[0]["K$c"], 0);

			$stats['unique_label'] = $data[0]["A$c"];
			$future_stats[] = $stats;
			
			$month++; $c++;
			if($month == 13)
			{
				$month = 1;
				$year++;
			}
			if($month < 10)
				$month_label = "0".$month;
			else
				$month_label = $month;
		}

		$c += 2;
		$data[0]["A$c"] = "Table 2";
		$c++;
		$data[0]["A$c"] = "LoanDate";
		$data[0]["B$c"] = "# of Secured Loans";
		$data[0]["C$c"] = "# of UnSecured Loans";
		$data[0]["D$c"] = "# Total Loans (a + b + c)";
		$data[0]["E$c"] = "# Active Cases (a)";
		$data[0]["F$c"] = "# Close Cases (b)";
		$data[0]["G$c"] = "# Bad Debts (c)";
		$c++;
		foreach($future_stats as $s)
		{
			$data[0]["A$c"] = $s['unique_label'];
			$data[0]["B$c"] = $s['disbursements']['secured']['count'] ? $s['disbursements']['secured']['count'] : 0;
			$data[0]["C$c"] = $s['disbursements']['unsecured']['count'] ? $s['disbursements']['unsecured']['count'] : 0;

			$data[0]["E$c"] = $s['disbursements']['active']['count'] ? $s['disbursements']['active']['count'] : 0;
			$data[0]["F$c"] = $s['disbursements']['closed']['count'] ? $s['disbursements']['closed']['count'] : 0;
			$data[0]["G$c"] = $s['disbursements']['bad debt']['count'] ? $s['disbursements']['bad debt']['count'] : 0;

			$data[0]["D$c"] = $data[0]["E$c"] + $data[0]["F$c"] + $data[0]["G$c"];

			$c++;
		}
//die();
		array_to_excel($data);
	}
	
	//fortnightly
	function mlcb_loan_dues($return_content=false)
	{
		//24062016 - logic moved from OSP driven loans to closed loans as closed loans with a few cents due were appearing in this file.
		// d.amount - (
		// 		SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE disbursement_id = d.id AND cheque_dishonour !='1' 
		// 		-- AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) 
		// 		AND deleted = 0
		// 	) > 0 

		$declared_bd_filter = "";
		if(!get_option('include_declared_bad_debts_before_12_Feb_2015_in_payable_psv'))
		{			
			$declared_bd_filter = "(d.status = '2' AND (SELECT date FROM repayments WHERE disbursement_id = d.id ORDER BY date DESC LIMIT 1) >= '2015-02-12')";			
		}
		else
		{
			$declared_bd_filter = "(d.status = '2')";
		}

		$sql = "SELECT 
			d.date as loan_date, 
			d.id as disbursement_id, 
			d.account_number as account_number, 
			ma.id as LonAppNo,
			d.imported_LonAppNo as imported_LonAppNo,
			'' as TtlPayAmt,
			(d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = ap.id AND deleted = 0 AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')))) as TtlPayPri,
			'' as TtlPayInt,
			'' as TtlPayLatInt,
			'' as TtlPayCpdInt,
			'' as TtlPayLatFee,
			'' as TtlPayAdmFee,
			'' as TtlPayOthFee,
			'' as PayStt

			FROM disbursements d 
			LEFT JOIN applications ap ON ap.id = d.application_id 
			LEFT JOIN mlcb_applications ma ON d.mlcb_application_id = ma.id 

			WHERE 
				ap.deleted = '0' AND 
				(d.status = '0'
				OR 
				$declared_bd_filter)
			ORDER BY d.date ASC";

		// die($sql);

		$result = $this->db->query($sql) or die($sql);
		$registration_number = get_option("registration_number");
		
		if(date("d") >= 15)
			$period_day = "15";
		else
			$period_day = "01";
		
		$period = date("Ym").$period_day;
		
		$last_period = get_option("mlcb_zip_period");
		if($period == $last_period)
			$mlcb_zip_period_suffix = get_option("mlcb_zip_period_suffix")+1;
		else
			$mlcb_zip_period_suffix = 1;
		//print get_option("mlcb_zip_period_suffix");
		//print $mlcb_zip_period_suffix;die();
		$filename = $registration_number . "_" . $period . "_$mlcb_zip_period_suffix.psv";

		$content = "$registration_number\r\n";
		$content .= date("d/M/Y H:i:s") . "\r\n";
		$content .= mysqli_num_rows($result)."\r\n";
		$content .= "LonAppNo|TtlPayAmt|TtlPayPri|TtlPayInt|TtlPayLatInt|TtlPayCpdInt|TtlPayLatFee|TtlPayAdmFee|TtlPayOthFee|PayStt\r\n";
		while($r = mysqli_fetch_assoc($result))
		{
			$loan_date = array_shift($r);
			$disbursement_id = array_shift($r);
			$application_id = $this->db->get_first("SELECT application_id FROM disbursements WHERE id = '$disbursement_id'");
			$account_number = array_shift($r);
			$status = $this->db->get_first("SELECT status FROM disbursements WHERE id = '$disbursement_id'");
			$disbursement_date = $this->db->get_first("SELECT date FROM disbursements WHERE id = '$disbursement_id'");
			$disbursement_amount = $this->db->get_first("SELECT amount FROM disbursements WHERE id = '$disbursement_id'");

			#LonAppNo code
			$r['LonAppNo'] = $r['LonAppNo'] ? $r['LonAppNo'] : $account_number;

			$mlcb_application_number_prefix = '';
			$prefix_start_date = get_option("prefix_start_date") ? get_option("prefix_start_date"): '';
			$prefix_start_account_number = get_option("prefix_start_account_number");

			if($prefix_start_account_number)
			{
				$prefix_start_application_id = $this->db->get_first("SELECT id FROM applications WHERE account_number = '$prefix_start_account_number'");
				if($application_id > $prefix_start_application_id) {
					//changed by Prashant on 21-12-2017 to handle migrated branch data
					if(get_option("branch_data_migrated")){
						
						//ma.id
						$apps = $this->db->get_first("SELECT apps FROM mlcb_applications WHERE id = ".$r['LonAppNo']);
						switch($apps){
							case 'main':
								$mlcb_application_number_prefix = get_option("main_mlcb_application_number_prefix") ? get_option("main_mlcb_application_number_prefix"): '';
							break;
							case 'branch':
								$mlcb_application_number_prefix = get_option("branch_mlcb_application_number_prefix") ? get_option("branch_mlcb_application_number_prefix"): '';
								$r['LonAppNo'] = $this->db->get_first("SELECT id_old FROM mlcb_applications WHERE id = ".$r['LonAppNo']);
							break;
							default:
								$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
						}
						
					}else{
						$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
					}
				
				}
				//	$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
			}
			else if($prefix_start_date)
			{
				$prefix_start_date = iso_date($prefix_start_date, get_option('date_input_format' , '%d-%m-%Y'));
				if($loan_date >= $prefix_start_date){ //old
				// if(date('Y-m-d') >= $prefix_start_date) 
					//$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
					//changed by Prashant on 21-12-2017 to handle migrated branch data
					if(get_option("branch_data_migrated")){
						//ma.id
						$apps = $this->db->get_first("SELECT apps FROM mlcb_applications WHERE id = ".$r['LonAppNo']);
						switch($apps){
							case 'main':
								$mlcb_application_number_prefix = get_option("main_mlcb_application_number_prefix") ? get_option("main_mlcb_application_number_prefix"): '';
							break;
							case 'branch':
								$mlcb_application_number_prefix = get_option("branch_mlcb_application_number_prefix") ? get_option("branch_mlcb_application_number_prefix"): '';
								$r['LonAppNo'] = $this->db->get_first("SELECT id_old FROM mlcb_applications WHERE id = ".$r['LonAppNo']);
							break;
							default:
								$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
						}
					}else{
						$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
					}
				
				}
			}
			else
			{
				//$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix");
				//changed by Prashant on 21-12-2017 to handle migrated branch data
				if(get_option("branch_data_migrated")){
					//ma.id
					$apps = $this->db->get_first("SELECT apps FROM mlcb_applications WHERE id = ".$r['LonAppNo']);
					switch($apps){
						case 'main':
							$mlcb_application_number_prefix = get_option("main_mlcb_application_number_prefix") ? get_option("main_mlcb_application_number_prefix"): '';
						break;
						case 'branch':
							$mlcb_application_number_prefix = get_option("branch_mlcb_application_number_prefix") ? get_option("branch_mlcb_application_number_prefix"): '';
							$r['LonAppNo'] = $this->db->get_first("SELECT id_old FROM mlcb_applications WHERE id = ".$r['LonAppNo']);
						break;
						default:
							$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
					}
				}else{
					$mlcb_application_number_prefix = get_option("mlcb_application_number_prefix") ? get_option("mlcb_application_number_prefix"): '';
				}
				
			}
			
			$r['LonAppNo'] = $mlcb_application_number_prefix.$r['LonAppNo'];
			$r['LonAppNo'] = $r['imported_LonAppNo'] ? $r['imported_LonAppNo'] : $r['LonAppNo'];
			
			$due = calculate_due($disbursement_id, date("Y-m-d"));
			
			//YJ: TtlPayPri to always use the OSP of the loan despite any date.
			//$r['TtlPayPri'] = $due['principal'] > 0 ? $due['principal'] : 0;


			// if($status == "2")
			// 	$r['TtlPayPri'] = $due['principal'] = $this->db->get_first("SELECT amount FROM repayments WHERE disbursement_id = '$disbursement_id' AND book_id = (SELECT id FROM books WHERE name = 'Bad Debt Book') AND deleted = 0");
			if($status == "2")
			{
				$sql = "SELECT d.amount - (SELECT IFNULL(SUM(principal), 0) FROM repayments WHERE application_id = a.id AND cheque_dishonour !='1' AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book')) AND deleted = 0 ) - ( SELECT IFNULL(SUM(principal), 0) FROM bad_debt_recoveries WHERE application_id = a.id AND deleted = 0) FROM applications a LEFT JOIN disbursements d ON d.application_id = a.id WHERE d.id = '$disbursement_id'"; 

				$r['TtlPayPri'] = floatval( $this->db->get_first($sql) );
			}
			$r['TtlPayPri'] = floatval($r['TtlPayPri']) > 0 ? $r['TtlPayPri'] : 0;

			$r['TtlPayInt'] = ($due['interest']-$due['compound_interest']) > 0 ? $due['interest']-$due['compound_interest'] : 0;
			$r['TtlPayLatInt'] = $due['late_interest'] > 0 ? $due['late_interest'] : 0;
			$r['TtlPayCpdInt'] = $due['compound_interest'] > 0 ? $due['compound_interest'] : 0;
			$r['TtlPayLatFee'] = $due['late_fee'] > 0 ? $due['late_fee'] : 0;
			$r['TtlPayAdmFee'] = "0";
			$r['TtlPayOthFee'] = $due['contract_variation_fee'] > 0 ? $due['contract_variation_fee'] : 0;
			
			// $r['TtlPayAmt'] = $r['TtlPayPri'] + $r['TtlPayInt'] + $r['TtlPayLatInt'] + $r['TtlPayLatFee'] + $due['contract_variation_fee'];
			$r['TtlPayAmt'] = $r['TtlPayPri'] + $r['TtlPayInt'] + $r['TtlPayLatInt'] + $r['TtlPayCpdInt'] + $r['TtlPayLatFee'] + $r['TtlPayAdmFee'] + $r['TtlPayOthFee'];
			$r['TtlPayAmt'] = $r['TtlPayAmt'] > 0 ? $r['TtlPayAmt'] : 0;
			
			if($r['TtlPayAmt'] > 2 * $disbursement_amount && strtotime($disbursement_date) >= strtotime("2015-10-01"))
			{
				$rr = $this->db->get_first_row("SELECT SUM(interest) as interest, SUM(late_interest) as late_interest, 
				SUM(legal_fee+acceptance_fee+contract_variation_fee+cheque_dishonoured_fee+termination_fee+renewal_fee+late_fee) as permit_fees 
				FROM repayments WHERE disbursement_id = '$disbursement_id' AND cheque_dishonour != 1 AND deleted = 0");
				
				$r['TtlPayAmt'] = 2 * $disbursement_amount - ($rr['interest'] + $rr['late_interest'] + $rr['permit_fees']);
			}
			
			if($status == "2")
				$r['PayStt'] = "BD";
			else
			{
				$paystt_data = get_mlcb_paystt($disbursement_id);
				$r['PayStt'] = $paystt_data['paystt'];
			}

			unset($r['imported_LonAppNo']);
			$content .= implode("|", $r)."\r\n";
		}
		
		if($return_content)
		{
			return array('content' => $content, 'filename' => $filename, 'mlcb_zip_period_suffix' => $mlcb_zip_period_suffix, 'mlcb_zip_period' => $period);
		}
		//die($filename);
		load_helper("download");
		force_download($filename, $content);
	}
	
	function zipped_mlcb_loan_dues($force_resend = false)
	{
		//(2016-04-19)Ryan: run the script twice in a day (run twice is set in cronjobs.php). 
		// Everytime this script is called, we need to check first if date saved is the same as the current date to know that 
		// this script is running at this day and that it sends to mlcb successfully.
		// If sent successfully then we will no longer resend to mlcb.
		$prev_date = get_option('last_run_date_fortnightly');
		$curr_date = date("Y-m-d");
		
		if(!$prev_date || $prev_date < $curr_date || $force_resend)
		{
			$dues = $this->mlcb_loan_dues(true);
			$dirname = HOMEPATH . "/files/mlcb_loan_dues";
			
			if(!file_exists($dirname))
			{
				mkdir($dirname, 0777);
			}
			
			$src = "$dirname/{$dues['filename']}";
			file_put_contents($src, $dues['content']);
			
			$filename = substr($dues['filename'], 0, strrpos($dues['filename'], '.psv'));
			$path = "files/mlcb_loan_dues/$filename.zip";
			$zip_filename = HOMEPATH . "/$path";
			
			// echo "$src<br>";
			// echo "$zip_filename<br>";
			
			$this->load->helper('archive');
			zip_compress($src, $zip_filename);

			//send to MLCB
			$s = file_get_contents($zip_filename);
			$s = base64_encode($s);
			//$s = urlencode($s);

			$mlcb_ip = get_option("override_mlcb_ip") ? get_option("override_mlcb_ip") : "54.251.45.99";
			$url = "http://$mlcb_ip/dpapi/submit.php";

			if(get_option("enable_mlcb_direct_connection"))
				$url = site_url("dpapi/submit");

			$ApiKey = get_option('mlcb_api_key');
			$ApiSec = get_option('mlcb_api_secret');
			$registration_number = get_option("registration_number");
			//flash_message("info", "new proxy server");

			$period = $dues['mlcb_zip_period'];
			$UsrId = session_get('uid');

			$request_data = array(
				'MLInf' => array(
					'MLId' => $registration_number,
					'UsrId' => $UsrId,
					'ApiKey' => $ApiKey,
					'ApiSec' => $ApiSec,
				), 
				'ReqInf' => array(
					'FilNam' => $dues['filename'],
					'Per' => $period,
					'ZipCon' => $s,
				), 
			);
			// echo '<pre>', print_r($dues, true), '</pre>';
			// print_r($request_data);
			// die();

			$params['function'] = "SubmitLoanTotalPayable";
			$params['request_data'] = $request_data;

			$params_array = $params;
			$params = http_build_query($params);
			$c = curl_init();

			$options = array( 
				CURLOPT_RETURNTRANSFER => true,
				//CURLOPT_HEADER         => true,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_SSL_VERIFYHOST => false,
				CURLOPT_SSL_VERIFYPEER => false,
		
				CURLOPT_USERAGENT      => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
				//CURLOPT_VERBOSE        => true,
				CURLOPT_URL            => $url ,
				CURLOPT_SSLCERT => "mlas.pem" ,
				CURLOPT_SSLCERTPASSWD => "abcd" ,
		
				CURLOPT_POSTFIELDS => $params,
			);

			curl_setopt_array($c , $options);

			$output = curl_exec($c);
			// var_dump($output);
			// die();
			ob_start(); var_dump($output); $dump = ob_get_clean();
			flash_message("info", "output: $dump");
			
			$oa = json_decode($output);
			// var_dump($oa);
			// die("123");
			if($oa->SubLonTtlPayRes->Stt == "Failed")
			{
				set_option("last_run_date_fortnightly", $curr_date);
				set_option("mlcb_zip_period_suffix", $dues['mlcb_zip_period_suffix']);
				set_option("mlcb_zip_period", $period);
				
				$message = $oa->SubLonTtlPayRes->Err;
				
				$message .= "<br /><br />Params sent: <br />
				'MLId' => $registration_number, <br />
				'UsrId' => $UsrId, <br />
				'ApiKey' => $ApiKey, <br />
				'ApiSec' => $ApiSec, <br />
				'FilNam' => $filename.zip, <br />
				'Per' => $period <br />";

				flash_message("error", $message);
				
				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => "Failed", 'reference_id' => $id, 'action' => 'SubmitLoanTotalPayable', 'module' => 'reports', 'created_at' => date('Y-m-d H:i:s'), 'notes' => json_encode($oa), 'params' => json_encode($params_array)));
			}
			else if($oa->SubLonTtlPayRes->Stt == "Success")
			{
				set_option("last_run_date_fortnightly", $curr_date);
				set_option("last_fortnightly_ref", $oa->SubLonTtlPayRes->DPRef);
				set_option("mlcb_zip_period_suffix", $dues['mlcb_zip_period_suffix']);
				set_option("mlcb_zip_period", $period);

				flash_message("success", "Success. DP Ref: ".$oa->SubLonTtlPayRes->DPRef);
				
				$this->db->insert('dp_ref_log', array( 'date' => date('Y-m-d'), 'dp_ref' => $oa->SubLonTtlPayRes->DPRef, 'reference_id' => $id, 'action' => 'SubmitLoanTotalPayable', 'module' => 'reports', 'created_at' => date('Y-m-d H:i:s'), 'notes' => json_encode($oa), 'params' => json_encode($params_array)));
			}
			goback();
			// $link = BASEURL . $path;
			// flash_message("<a href=\"$link\">Download Bulk Statements</a>");
		}
	}

	function submit_failed_mlcb_entries()
	{
		//get all the loans for today
		$todays_applications = get_todays_applications();
		foreach($todays_applications as $application_id)
		{
			//check status
			$mlcb_submission_status = get_application_mlcb_submission_status($application_id);
			
			$ac = $this->load->controller("application");

			//submit if failed
			if($mlcb_submission_status == "Failed" || $mlcb_submission_status == "")
			{
				$return = $ac->submit_to_mlcb($application_id, array(), false, false);
				$account_number = get_account_number_from_application($application_id);
				echo "$account_number submitted<br />";
				print_r($return);
				echo "<br />----------------<br />";
			}
		}

		//get all the repayments for today
		$todays_repayments = get_todays_repayments();
		foreach($todays_repayments as $repayment_id)
		{
			//check status
			$mlcb_submission_status = get_repayment_mlcb_submission_status($repayment_id);
			
			$rc = $this->load->controller("repayment");

			//submit if failed
			if($mlcb_submission_status == "Failed" || $mlcb_submission_status == "")
			{
				$return = $rc->submit_to_mlcb($repayment_id, false, false, false);
				$receipt_number = get_receipt_number_from_repayment($repayment_id);
				echo "$receipt_number submitted<br />";
				print_r($return);
				echo "<br />----------------<br />";
			}
		}
		function export_nav()
		{
			//$_GET['opening_date'] = $_GET['closing_date'] = date('d/M/Y');
			print_r($_GET);
			print $_GET['opening_date'];
			print $_GET['closing_date'];
			
			die('11');
			/* set to trigger returned data in json format */
			//$_GET['return_json'] = true;
			
			//$this->mlcb_gss();
		}
	}

	function phpinfo()
	{
		phpinfo();
	}
	function listFolderFiles($dir){
		
		$result = array(); 

		   $cdir = scandir($dir); 
		   foreach ($cdir as $key => $value) 
		   { 
			  if (!in_array($value,array(".",".."))) 
			  { 
				 if (is_dir($dir . DIRECTORY_SEPARATOR . $value)) 
				 { 
					$result[$value] = $this->listFolderFiles($dir . DIRECTORY_SEPARATOR . $value); 
				 } 
				 else 
				 { 
					$result[] = $dir . DIRECTORY_SEPARATOR .$value; 
				 } 
			  } 
		   } 
		   
		   return $result; 
   }	
	function array_flatten($array) { 
	  if (!is_array($array)) { 
		return FALSE; 
	  } 
	  $result = array(); 
	  foreach ($array as $key => $value) { 
		if (is_array($value)) { 
		  $result = array_merge($result, $this->array_flatten($value)); 
		} 
		else { 
		  $result[$key] = $value; 
		} 
	  } 
	  return $result; 
	} 

	function zipFile($source, $destination, $flag = '')
	{
		if (!extension_loaded('zip') || !file_exists($source)) {
			return false;
		}

		$zip = new ZipArchive();
		if (!$zip->open($destination, ZIPARCHIVE::CREATE)) {
			return false;
		}

		$source = str_replace('\\', '/', realpath($source));
		if($flag)
		{
			$flag = basename($source) . '/';
			//$zip->addEmptyDir(basename($source) . '/');
		}

		if (is_dir($source) === true)
		{
			$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source), RecursiveIteratorIterator::SELF_FIRST);
			foreach ($files as $file)
			{
				$file = str_replace('\\', '/', realpath($file));

				if (is_dir($file) === true)
				{
					$zip->addEmptyDir(str_replace($source . '/', '', $flag.$file . '/'));
				}
				else if (is_file($file) === true)
				{
					$zip->addFromString(str_replace($source . '/', '', $flag.$file), file_get_contents($file));
				}
			}
		}
		else if (is_file($source) === true)
		{
			$zip->addFromString($flag.basename($source), file_get_contents($source));
		}

		return $zip->close();
	}
}
