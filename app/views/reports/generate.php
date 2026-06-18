<?php
$date_format = get_option('date_input_format');
$php_date_format = str_replace("%", "", $date_format);
$current_date = date($php_date_format);
$current_year = date("Y");
$format = get_format_hint($date_format);
$jquery_format = str_replace('yy' , 'y' , $format);
$default_date_modified_active_loans_report = '30-12-2018';


//$borrower_statement_od = "2012-01-01";
//$borrower_statement_cd = "2012-06-30";

$title = 'Generate Reports';
//$bank_books_dd = drop_down("book_id", "books", "id", "name", "");

$agent_clause = get_agent_books();
if($agent_clause)
	$agent_clause = "AND b.$agent_clause";

//Bank Books
$vt_user_id = session_get('uid');
// die($vt_user_id);
// $agent_id = $this->db->get_first("SELECT id FROM agents WHERE vt_user_id = '$vt_user_id'");
// if($agent_id && session_get('role_label') != "admin") 
// {
// 	if($this->db->get_first("SELECT COUNT(id) FROM books WHERE agent_id = '$agent_id'"))
// 	{
// 		$book_agent_clause = "AND agent_id = '$agent_id'";
// 	}
// 	else
// 	{
// 		$book_agent_clause = "AND agent_id = '0'";
// 	}
// }
$sql = "SELECT id, name FROM books b WHERE Bank = '1' $agent_clause";
//die($sql);
$bank_array = $this->db->get_rows($sql);
$bank_books_dd = "<select name = 'book_id'><option></option>";
foreach($bank_array as $r)
{
	$bank_books_dd .= "<option value='{$r['id']}'>{$r['name']}</option>";
}
$bank_books_dd .= "</select>";

//Loans dropdown
$ac = $this->load->controller("application");
if(session_get('username') != "root" && !is_admin()) $ro_where = "AND ap.vt_user_id IN ('".implode("', '", $ac->get_allowed_ids())."')";
$sql = "SELECT d.id, d.account_number, d.status FROM disbursements d left join applications ap ON d.application_id = ap.id WHERE 1 $ro_where AND ap.deleted = 0 ORDER BY id";
$disbursements_array = $this->db->get_rows($sql);
$disbursements_dd1 = "<select name = 'disbursement_id'><option></option>";
$ddl=array();
foreach($disbursements_array as $r)
{
	if($r['status'] == "1") $dstatus = " - Closed";
	else if($r['status'] == "2") $dstatus = " - Bad Debt";
	else $dstatus = "";
	$disbursements_dd1 .= "<option value='{$r['id']}'>{$r['account_number']} $dstatus</option>";
	$ddl[$r['id']]=$r['account_number'];
}
$disbursements_dd1 .= "</select>";

//Customer types
$borrower_types_dd = drop_down("borrower_type_id", "borrower_types", "id", "name", "");

$roles = session_get('role_label');
if(stripos($roles, "manager") !== false)
{
	$is_manager = true;
}
else
{
	$is_manager = false;
}
$agent_dd = "Agent Filter: ".drop_down("agent_id", "agents", "id", "name", "", "", true);
$soa_agent_dd = drop_down("soa_agent_id", "agents", "id", "name", "", "", true);
$clsoed_soa_agent_dd = drop_down("closed_soa_agent_id", "agents", "id", "name", "", "", true);

$ac = $this->load->controller("application");
if(session_get('username') != "root" && !is_admin()) 
	$ro_where = "AND id IN ('".implode("', '", $ac->get_allowed_ids())."')";
$all_loans_user_hash = $this->db->get_hash("SELECT id, username FROM vt_users WHERE 1 $ro_where");
//$all_loans_user_dd = "Agent Filter: ".drop_down("all_loans_agent_id", "agents", "id", "name", "", "", true);
$all_loans_user_dd = "User Filter: ".drop_down_a("all_loans_agent_id", $all_loans_user_hash , '', true, '', 'All');

/*$sql = "SELECT id, account_number FROM disbursements ORDER BY id";
//die($sql);
$bank_array = $this->db->get_rows($sql);
$bank_books_dd = "<select name = 'book_id'><option></option>";
foreach($bank_array as $r)
{
	$bank_books_dd .= "<option value='{$r['id']}'>{$r['name']}</option>";
}
$bank_books_dd .= "</select>";
*/

//Blacklist reasons
$blacklist_reasons_dd1 = drop_down("blacklist_reason_id1", "blacklist_reasons", "id", "name", "", TRUE, TRUE);
$blacklist_reasons_dd2 = drop_down("blacklist_reason_id2", "blacklist_reasons", "id", "name", "", TRUE, TRUE);

//loan statuses
$status_hash = array('0' => 'Active', '1' => 'Closed', '2' => 'Bad Debt');
$loan_statuses = drop_down_a("status_check" , $status_hash , '', true, '', 'All');

$ledger_hash = $this->db->get_hash("SELECT name as value, name as label FROM ledgers WHERE borrower_id = '0' ORDER BY name ASC");
$ledger_hash['Trade Debtors'] = "Trade Debtors";
$ledger_dd = drop_down_a("ledger" , $ledger_hash , '', true, '', 'All Ledgers');

	function account_numbers()
	{
		/*
		global $this;
		if(session_get('username') != "root" && !is_admin()) $ro_where = "WHERE a.vt_user_id IN ('".implode("', '", $this->get_allowed_ids())."')";
		//echo $ro_where;
		$sql = "
		SELECT a.id as aid, CONCAT(d.account_number, ' - ', b.name) as account_value 
		
		FROM disbursements d 
		LEFT JOIN applications a ON a.id = d.application_id 
		LEFT JOIN borrowers b ON a.borrower_id = b.id 
		
		$ro_where AND d.status != 1 AND a.deleted = 0 ORDER BY a.id DESC
		";
		$query = $this->db->query($sql);
		if(mysqli_num_rows($query) > 0)
		{
			while($r = mysqli_fetch_assoc($query))
			{
				$data[$r['aid']] = $r['account_value'];
			}
		}
		return $data;
		*/
	}

	function account_numbers_json($type = 'edit')
	{
		$data = account_numbers($type);
		return json_encode($data);
	}

if(is_admin())
{
	/* date: 2016-01-08; author: Ryan; use: check if file exists */
	$borrower_statements_dir = HOMEPATH."/files/borrower_statements/";
	
	$ar = '';
	if(get_option("last_soa_without_email_datetime") && file_exists($borrower_statements_dir.'bulk_statements_without_email.zip'))
	{
		$ar .= "<a href='".BASEURL.get_option("last_soa_without_email_url")."'>Without email SOA</a> (".get_option("last_soa_without_email_datetime").") ";
		$has_soa_wo_email = true;
	}
	if(get_option("last_soa_with_email_datetime") && file_exists($borrower_statements_dir.'bulk_statements_with_email.zip'))
	{
		$ar .= "<a href='".BASEURL.get_option("last_soa_with_email_url")."'>With email SOA</a> (".get_option("last_soa_with_email_datetime").") ";
		$has_soa_w_email = true;
	}

	if($ar && ($has_soa_wo_email || $has_soa_w_email))
		$ar = "Auto generated reports: ".$ar;
}
$acc_num=htmlspecialchars(json_encode($ddl), ENT_QUOTES, 'UTF-8');
$content = <<<EOT
	
	<div class="page_heading">
		<h1 class="pagetitle">Generate Reports:<h1>
	</div>
	$ar
	<form action="" method="post" enctype="multipart/form-data">
		<table class="normal" style="line-height: 200%;">
EOT;
if($this->access->get_permission("cashbank", "print_cashbank"))
{
	$content .= <<<EOT
			<tr>
				<td><strong>Cash Account Book</strong></td>
				<td>
					Opening Date: <input type="text" name="opening_date_2" value="" class="datepicker" data-format="$jquery_format"/>
					Closing Date: <input type="text" name="closing_date_2" value="" class="datepicker" data-format="$jquery_format"/>
				</td>
				<td><input type="submit" name="submit" value="Generate Form 3"/></td>
			</tr>
EOT;
}
if($this->access->get_permission("form3", "search"))
{
	$content .= <<<EOT
			<tr>
				<td><strong>Invoice Account Book</strong></td>
				<td>
					<input type="hidden" name="loan_account_book_disbursement_id" id="loan_account_book_disbursement_id" value="">
					Invoice number: <input type="text" name="loan_account_book_account_number_report" id="loan_account_book_account_number_report" value="" data-dataset="$acc_num" style="width: 200px;">
					
				</td>
				<td><input type="submit" name="submit" value="Generate Form 4"/></td>
			</tr>
EOT;
}
if($this->access->get_permission("borrower_statement", "search"))
{
	if(is_root() || true)  
	{
		$more_buttons = '<!--<input type="submit" name="submit" value="Customers List(Closed)"/>-->
							 <input type="submit" name="submit" value="Without Emails(ZIP)" onclick="return show_progress()" style="display:none;"/>
							 <input type="submit" name="submit" value="With Emails(ZIP)" onclick="return show_progress()" style="display:none;"/>';
		$more_buttons2 = '<br><!--<input type="submit" name="submit" value="Customers List(Closed)"/>-->
							 <input type="submit" name="submit" value="Without Emails(ZIP)(betweem date range)" onclick="return show_progress2()"/>
							 <input type="submit" name="submit" value="With Emails(ZIP)(betweem date range)" onclick="return show_progress2()"/>';
	}
	
	$content .= <<<EOT
			<tr>
				<td><strong>Invoice Statement</strong></td>
				<td>
					<!-- Opening Date: <input type="text" name="opening_date_bs" value="$borrower_statement_od" class="datepicker" data-format="$jquery_format"/> --> 
					Closing Date: <input type="text" name="closing_date_bs" value="$borrower_statement_cd" class="datepicker" data-format="$jquery_format"/><br />
					$soa_agent_dd Agent filter works only with Invoice List (Active) Fast
				</td>
				<td>
					<div id="progressbar-1" style="display:none;">
						<iframe name="progressFrame" allowtransparency="true" frameBorder="0" width="100%" height="52" scrolling="no"></iframe>
					</div>
					<!--<input type="submit" name="submit" value="Customers List(All)"/>-->
					<input type="submit" name="submit" value="Invoice List(Active) [fast]"/>
					<input type="submit" name="submit" style="display:none;" value="Customers List(Active)"/>
					<br />
					
					<input type="submit" name="submit" value="With Emails" style="display:none;"/>
					<input type="submit" name="submit" value="Without Emails" style="display:none;"/>

					$more_buttons
				</td>
			</tr>
EOT;
if(get_option("enable_borrower_statement_with_date_range")==2){
	$content .= <<<EOT
			<tr>
				<td><strong>Invoice Statement</strong><br><i style="color:#dc463c">Active between opening and closing date</i></td>
				<td>
					Opening Date: <input type="text" name="clsoed_opening_date_bs" value="$borrower_statement_od" class="datepicker" data-format="$jquery_format"/> 
					Closing Date: <input type="text" name="clsoed_closing_date_bs" value="$borrower_statement_cd" class="datepicker" data-format="$jquery_format"/><br />
					$clsoed_soa_agent_dd Agent filter works only with Customer List (Active) Fast
				</td>
				<td>
					<div id="progressbar-2" style="display:none;">
						<iframe name="progressFrame2" allowtransparency="true" frameBorder="0" width="100%" height="52" scrolling="no"></iframe>
					</div>
					<!--<input type="submit" name="submit" value="Customers List(All)(betweem date range)"/>-->
					<input type="submit" name="submit" value="Invoice List(Active) [fast](betweem date range)"/>
					<input type="submit" name="submit" style="display:none;" value="Customers List(Active)(betweem date range)"/>
					<br />
					
					<input type="submit" name="submit" value="With Emails(betweem date range)"/>
					<input type="submit" name="submit" value="Without Emails(betweem date range)"/>
						
					$more_buttons2
				</td>
			</tr>
EOT;
}
	$content .= <<<EOT
			<tr style="display:none;">
				<td><strong>Customer Statement(Email)</strong></td>
				<td>
					Opening Date: <input type="text" name="opening_date_bs_email" value="$borrower_statement_od" class="datepicker" data-format="$jquery_format"/>
					Closing Date: <input type="text" name="closing_date_bs_email" value="$borrower_statement_cd" class="datepicker" data-format="$jquery_format"/><br />
				</td>
				<td>
					
					<input type="submit" id="queuesoa" name="submit" value="Queue SOA(With Emails)" onclick="return confirm"/>
				</td>
			</tr>
EOT;
// 	$content .= <<<EOT
// 			<tr>
// 				<td><strong>Customer Statement Tonight</strong></td>
// 				<td>
// 					Opening Date: <input type="text" name="opening_date_bs" value="$borrower_statement_od" class="datepicker" data-format="$jquery_format"/>
// 					Closing Date: <input type="text" name="closing_date_bs" value="$borrower_statement_cd" class="datepicker" data-format="$jquery_format"/>
// 				</td>
// 				<td>
// 					<input type="submit" name="submit" value="Generate Tonight at 9PM"/>
// 				</td>
// 			</tr>
// EOT;
}
if($this->access->get_permission("borrower_statement", "print_account_statement"))
{
	$content .= <<<EOT
			<tr>
				<td><strong>Invoice Statement</strong></td>
				<td>
 					<!--
 					Opening Date: <input type="text" name="opening_date_borrower_statement" value="" class="datepicker" data-format="$jquery_format"/>
 					Closing Date: <input type="text" name="closing_date_borrower_statement" value="" class="datepicker" data-format="$jquery_format"/>
					<br>
					-->
					<input type="hidden" name="disbursement_id" id="disbursement_id" value="">
					Invoice number: <input type="text" name="account_number_report" id="account_number_report" value="" data-dataset="$acc_num" style="width: 200px;">
				</td>
				<td>
					<input type="submit" name="submit" value="Invoice Statement"/>
					<input type="submit" name="submit" value="Invoice Statement(Excel)"/>
				</td>
			</tr>
EOT;
}
if($this->access->get_permission("application", "mlstatement"))
{
	$content .= <<<EOT
			<tr>
				<td><strong>CompanyStatement</strong></td>
				<td>
					<!--Opening Date: <input type="text" name="opening_date_ml" value="" class="datepicker" data-format="$jquery_format"/>
					Closing Date: <input type="text" name="closing_date_ml" value="" class="datepicker" data-format="$jquery_format"/>-->
					Year: <input type="text" name="year" value="$current_year" />
					Quarter: 
					<select name="quarter">
						<option value="1">January-March</option>
						<option value="2">April-June</option>
						<option value="3">July-September</option>
						<option value="4">October-December</option>
					</select>
				</td>
				<td><input type="submit" name="submit" value="Generate CompanyStatement"/></td>
			</tr>
EOT;
}
if($this->access->get_permission("trial_balance", "search"))
{
	$content .= <<<EOT
			<tr>
				<td><strong>Trial Balance</strong></td>
				<td>
					Opening Date: <input type="text" name="opening_date_tb" value="" class="datepicker" data-format="$jquery_format"/>
					Closing Date: <input type="text" name="closing_date_tb" value="" class="datepicker" data-format="$jquery_format"/>
				</td>
				<td>
					<!-- <input type="submit" name="submit" value="Generate Trial Balance"/> -->
					<input type="submit" name="submit" value="Generate Trial Balance(PDF)"/>
					<input type="submit" name="submit" value="Generate Trial Balance(Excel)"/>
				</td>
			</tr>
			<tr>
				<td><strong>Profit and Loss Statement</strong></td>
				<td>
					Opening Date: <input type="text" name="opening_date_pl_new" value="" class="datepicker" data-format="$jquery_format"/>
					Closing Date: <input type="text" name="closing_date_pl_new" value="" class="datepicker" data-format="$jquery_format"/>
				</td>
				<td>
					<input type="submit" name="submit" value="Generate PL Statement"/>
					<input type="submit" name="submit" value="Generate PL Statement (Excel)"/>
				</td>
			</tr>
EOT;
}
if($this->access->get_permission("agent_profit_loss", "search"))
{
	$content .= <<<EOT
			<tr>
				<td><strong>Agent P/L</strong></td>
				<td>
					Opening Date: <input type="text" name="opening_date_apl" value="" class="datepicker" data-format="$jquery_format"/>
					Closing Date: <input type="text" name="closing_date_apl" value="$current_date" class="datepicker" data-format="$jquery_format"/>
				</td>
				<td>
					<input type="submit" name="submit" value="Generate Agent P/L"/>
					<input type="submit" name="submit" value="Generate Agent P/L (Excel)"/>
					<input type="submit" name="submit" value="Generate Agent P/L HTML"/>
				</td>
			</tr>
EOT;
}
if($this->access->get_permission("agent_profit_loss", "search"))
{
	$content .= <<<EOT
			<tr>
				<td><strong>P/L Report</strong></td>
				<td>
					Opening Date: <input type="text" name="opening_date_pl" value="" class="datepicker" data-format="$jquery_format"/>
					Closing Date: <input type="text" name="closing_date_pl" value="$current_date" class="datepicker" data-format="$jquery_format"/>
				</td>
				<td>
					<input type="submit" name="submit" value="Generate P/L (Excel)"/>
					<input type="submit" name="submit" value="Generate P/L HTML"/>
				</td>
			</tr>
EOT;
}
if($this->access->get_permission("repayment", "print_payment_due") && get_option("enable_payment_due_report"))
{
	$content .= <<<EOT
			<tr>
				<td><strong>Payment Due Report</strong></td>
				<td>
					Opening Date: <input type="text" name="opening_date_pd" value="$current_date" class="datepicker" data-format="$jquery_format"/>
					Closing Date: <input type="text" name="closing_date_pd" value="$current_date" class="datepicker" data-format="$jquery_format"/><br />
					$agent_dd
				</td>
				<td>
					<input type="submit" name="submit" value="Due"/> <input type="submit" name="submit" value="Due + filter < 20 cents"/> - Dues arising in the specified time span<br />
					<input type="submit" name="submit" value="Due(WC)"/> - Dues arising in the specified time span<br />
					<input type="submit" name="submit" value="Due and Outstanding(Past)"/> - Dues arising in the specified time span + Outstandings before opening date<br />
					<input type="submit" name="submit" value="Due and Outstanding(Current)"/> - Dues arising in the specified time span + Outstandings from specified time span<br />
					<input type="submit" name="submit" value="Blacklisted"/> - Dues of Blacklisted Customers<br />
				</td>
			</tr>
			<tr>
				<td><strong></strong></td>
				<td colspan="2">
					<input type="submit" name="submit" value="New Payment Due Report"/>
					<input type="submit" name="submit" value="PDR Lite"/> 
					<!-- <input type="submit" name="submit" value="Overdues without Followup"/>-->
				</td>
			</tr>
EOT;
}
if($this->access->get_permission("ledger", "general_ledger"))
{
	$content .= <<<EOT
			<tr>
				<td><strong>General Ledger</strong></td>
				<td>
					Opening Date: <input type="text" name="opening_date_ggl" value="$current_date" class="datepicker" data-format="$jquery_format"/>
					Closing Date: <input type="text" name="closing_date_ggl" value="$current_date" class="datepicker" data-format="$jquery_format"/><br />
					$ledger_dd
				</td>
				<td>
					<input type="submit" name="submit" value="Generate General Ledger"/>
					<input type="submit" name="submit" value="Generate General Ledger(Excel)"/>
				</td>
			</tr>
EOT;
}
if($this->access->get_permission("book", "print_book"))
{
	$content .= <<<EOT
			<tr>
				<td><strong>Bank/Cash Book</strong></td>
				<td>
					$bank_books_dd
					Opening Date: <input type="text" name="opening_date_bcb" value="" class="datepicker" data-format="$jquery_format"/>
					Closing Date: <input type="text" name="closing_date_bcb" value="" class="datepicker" data-format="$jquery_format"/>
				</td>
				<td>
					<input type="submit" name="submit" value="Bank/Cash Book(PDF)"/>
					<input type="submit" name="submit" value="Bank/Cash Book(HTML)"/>
					<input type="submit" name="submit" value="Bank/Cash Book(Excel)"/>
				</td>
			</tr>
EOT;
}
if($this->access->get_permission("disbursement", "loans"))
{
	$content .= <<<EOT
			<tr>
				<td><strong>Invoice Reports</strong></td>
				<td>
					Opening Date(Closed Invoice): <input type="text" name="opening_date_loan_report" value="" class="datepicker" data-format="$jquery_format"/>
					Closing Date(Closed Invoice): <input type="text" name="closing_date_loan_report" value="" class="datepicker" data-format="$jquery_format"/>
				</td>
				<td>
					<input type="submit" name="submit" value="Active Invoices"/>
					<input type="submit" name="submit" value="Active Invoices(Excel)"/>
					<input type="submit" name="submit" value="Closed Invoices"/><br>
					<input type="submit" name="submit" value="Closed Invoices(Excel)"/>
					<input type="submit" name="submit" value="Bad Debt Invoices"/>
					<input type="submit" name="submit" value="Bad Debt Invoices(Excel)"/>
				</td>
			</tr>
			<tr>
				<td><strong>All Invoices</strong></td>
				<td>
					Opening Date: <input type="text" name="opening_date_al" value="" class="datepicker" data-format="$jquery_format"/>
					Closing Date: <input type="text" name="closing_date_al" value="" class="datepicker" data-format="$jquery_format"/>
					<br />
					$all_loans_user_dd
				</td>
				<td colspan="2">
					<input type="submit" name="submit" value="All Invoices(Excel)"/>
					<input type="submit" name="submit" value="All Invoices(HTML)"/>
				</td>
			</tr>
			<tr>
				<td><strong>Active Invoice as on date</strong></td>
				<td><input type="text" name="al_ason" value="" class="datepicker" data-format="$jquery_format"/></td>
				<td>
					<input type="submit" name="submit" value="Generate Active Invoices on specified date"/>
					<input type="submit" name="submit" value="Generate Active Invoices on specified date(Excel)"/>
				</td>
			</tr>
			<tr>
				<td><strong>Modified Active Invoices Report</strong></td>
				<td>Closing Date <input type="text" name="mal_ason" value="$default_date_modified_active_loans_report" class="datepicker" data-format="$jquery_format"/></td>
				<td>
					<input type="submit" name="submit" value="Generate Modified Active Invoices"/>
					<input type="submit" name="submit" value="Generate Modified Active Invoices(Excel)"/>
				</td>
			</tr>
			<tr>
				<td><strong>Blacklisted Invoice Reports</strong></td>
				<td>$blacklist_reasons_dd1 $loan_statuses</td>
				<td><input type="submit" name="submit" value="Blacklisted Invoices"/><input type="submit" name="submit" value="Blacklisted Invoices(Excel)"/></td>
			</tr>
			
EOT;
}
/*
if($this->access->get_permission("disbursement", "blacklisted_loans_without_loss"))
{
	$content .= <<<EOT
			<tr>
				<td><strong>Blacklisted Loan Reports(Active Only)</strong></td>
				<td>$blacklist_reasons_dd2</td>
				<td><input type="submit" name="submit" value="Blacklisted Loans without Loss"/></td>
			</tr>
EOT;
}
*/
if($this->access->get_permission("borrower", "borrower_list"))
{
	$content .= <<<EOT
			<tr>
				<td><strong>Invoice List</strong></td>
				<td>
					$borrower_types_dd
				</td>
				<td><input type="submit" name="submit" value="Generate Invoice List"/></td>
			</tr>
EOT;
}

if($this->access->get_permission("reports", "mdr"))
{
$content .= <<<EOT
		<tr>
			<td><strong>Monthly Disbursement Report</strong></td>
			<td>
				<select name="mdr_month">
					<option></option>
					<option value="01">January</option>
					<option value="02">February</option>
					<option value="03">March</option>
					<option value="04">April</option>
					<option value="05">May</option>
					<option value="06">June</option>
					<option value="07">July</option>
					<option value="08">August</option>
					<option value="09">September</option>
					<option value="10">October</option>
					<option value="11">November</option>
					<option value="12">December</option>
				</select>
				Year: <input type="text" name="mdr_year" value="$current_year" />
			</td>
			<td><input type="submit" name="submit" value="Generate Monthly Disbursement Report"/></td>
		</tr>
EOT;
}


if($this->access->get_permission("reports", "mrr"))
{
$content .= <<<EOT
		<tr>
			<td><strong>Monthly Repayment Report</strong></td>
			<td>
				<select name="mrr_month">
					<option></option>
					<option value="01">January</option>
					<option value="02">February</option>
					<option value="03">March</option>
					<option value="04">April</option>
					<option value="05">May</option>
					<option value="06">June</option>
					<option value="07">July</option>
					<option value="08">August</option>
					<option value="09">September</option>
					<option value="10">October</option>
					<option value="11">November</option>
					<option value="12">December</option>
				</select>
				Year: <input type="text" name="mrr_year" value="$current_year" />
			</td>
			<td><input type="submit" name="submit" value="Generate Monthly Repayment Report"/></td>
		</tr>
EOT;
}

if($this->access->get_permission("reports", "repayment_breakdown_by_agent"))
{
$content .= <<<EOT
		<tr>
			<td><strong>Repayment Breakdown By Agent</strong></td>
			<td>
				<select name="rba_date_type">
					<option value="repayment_date">Repayment Date</option>
					<option value="receipt_date">Receipt Date</option>
				</select>
			
				Opening Date: <input type="text" name="opening_date_rba" value="" class="datepicker" data-format="$jquery_format"/>
				Closing Date: <input type="text" name="closing_date_rba" value="" class="datepicker" data-format="$jquery_format"/>
			</td>
			<td><input type="submit" name="submit" value="Repayment Breakdown By Agent"/><input type="submit" name="submit" value="Repayment Breakdown By Agent(Excel)"/></td>
		</tr>
EOT;
}
/*
if($this->access->get_permission("reports", "management_overview"))
{
$content .= <<<EOT
		<tr>
			<td><strong>Management Overview</strong></td>
			<td></td>
			<td><input type="submit" name="submit" value="Generate Management Overview Report"/></td>
		</tr>
EOT;
}
*/
if($this->access->get_permission("reports", "daily_breakdown"))
{
$content .= <<<EOT
                <tr>
                        <td><strong>Daily Breakdown</strong></td>
                        <td>
                            Opening Date: <input type="text" name="opening_date_dbr" value="" class="datepicker" data-format="$jquery_format"/>
                            Closing Date: <input type="text" name="closing_date_dbr" value="" class="datepicker" data-format="$jquery_format"/>
                        </td>
                        <td><input type="submit" name="submit" value="Generate Daily Breakdown Report"/></td>
                </tr>
EOT;
}
if($this->access->get_permission("reports", "business_overview"))
{
$content .= <<<EOT
                <tr>
                        <td><strong>Business Overview</strong></td>
                        <td>
                            Opening Date: <input type="text" name="opening_date_bor" value="" class="datepicker" data-format="$jquery_format"/>
                            Closing Date: <input type="text" name="closing_date_bor" value="" class="datepicker" data-format="$jquery_format"/>
                        </td>
                        <td><input type="submit" name="submit" value="Generate Business Overview Report"/></td>
                </tr>
EOT;
}
if($this->access->get_permission("reports", "reg_excel"))
{
$content .= <<<EOT
                <!--<tr>
                        <td><strong>Regulatory Excel Report(2013)</strong></td>
                        <td></td>
                        <td><input type="submit" name="submit" value="Regulatory Excel Report(2013)"/></td>
                </tr>
                <tr>
                        <td><strong>New Regulatory Excel Report(2013)</strong></td>
                        <td></td>
                        <td><input type="submit" name="submit" value="New Regulatory Excel Report(2013)"/></td>
                </tr>-->
EOT;
}
/*
if($this->access->get_permission("reports", "disbursement_summary"))
{
$content .= <<<EOT
                <tr>
                        <td><strong>Disbursement Summary Report</strong></td>
                        <td>
                        	Opening Date: <input type="text" name="opening_date_dsr" value="" class="datepicker" data-format="$jquery_format"/>
                            Closing Date: <input type="text" name="closing_date_dsr" value="" class="datepicker" data-format="$jquery_format"/>
                        </td>
                        <td><input type="submit" name="submit" value="Disbursement Summary Report"/></td>
                </tr>
EOT;
}
*/
$last_fortnightly_ref=get_option("last_fortnightly_ref");
if($this->access->get_permission("reports", "mlcb"))
{
$content .= <<<EOT
                <!--<tr>
                        <td colspan="2"><strong>MLCB files for loans active as of 1st October 2015</strong></td>
                        <td>
                        	<a href="index.php/reports/mlcb/ml" target="_blank">MoneyLender.psv</a>
                        	<a href="index.php/reports/mlcb/loans" target="_blank">Loan.psv</a>
                        	<a href="index.php/reports/mlcb/borrowers" target="_blank">Applicant.psv</a>
                        	<a href="index.php/reports/mlcb/ps" target="_blank">Installment.psv</a>
                        	<a href="index.php/reports/mlcb/repayments" target="_blank">Payment.psv</a>
                        </td>
                </tr>
                <tr>
                        <td colspan="2"><strong>MLCB files for loans active as of 1st October 2015 including Bad Debts</strong></td>
                        <td>
                        	<a href="index.php/reports/mlcb/ml/BD" target="_blank">MoneyLender.psv</a>
                        	<a href="index.php/reports/mlcb/loans/BD" target="_blank">Loan.psv</a>
                        	<a href="index.php/reports/mlcb/borrowers/BD" target="_blank">Applicant.psv</a>
                        	<a href="index.php/reports/mlcb/ps/BD" target="_blank">Installment.psv</a>
                        	<a href="index.php/reports/mlcb/repayments/BD" target="_blank">Payment.psv</a>
                        </td>
                </tr>
                <tr>
                        <td colspan="2"><strong>MLCB files excluding ALL Bad debts</strong></td>
                        <td>
                        	<a href="index.php/reports/mlcb/ml/AWBD" target="_blank">MoneyLender.psv</a>
                        	<a href="index.php/reports/mlcb/loans/AWBD" target="_blank">Loan.psv</a>
                        	<a href="index.php/reports/mlcb/borrowers/AWBD" target="_blank">Applicant.psv</a>
                        	<a href="index.php/reports/mlcb/ps/AWBD" target="_blank">Installment.psv</a>
                        	<a href="index.php/reports/mlcb/repayments/AWBD" target="_blank">Payment.psv</a>
                        </td>
                </tr>
                <tr>
                        <td colspan="2"><strong>MLCB Account Reconciliation Reports</strong></td>
                        <td>
                        	<a href="index.php/reports/arr" target="_blank">Account Reconciliation Reports</a>
                        </td>
                </tr>
                <tr>
                        <td colspan="2"><strong>MLCB files for pre October 2015 loans including Bad Debts</strong></td>
                        <td>
                        	<a href="index.php/reports/mlcb/ml/2005" target="_blank">MoneyLender.psv</a>
                        	<a href="index.php/reports/mlcb/loans/2005" target="_blank">Loan.psv</a>
                        	<a href="index.php/reports/mlcb/borrowers/2005" target="_blank">Applicant.psv</a>
                        	<a href="index.php/reports/mlcb/ps/2005" target="_blank">Installment.psv</a>
                        	<a href="index.php/reports/mlcb/repayments/2005" target="_blank">Payment.psv</a>
                        </td>
                </tr>
                <tr>
                        <td><strong>MLCB Submission Summary</strong></td>
                        <td>
                        	Opening Date: <input type="text" name="opening_date_gss" value="" class="datepicker" data-format="$jquery_format"/>
                            Closing Date: <input type="text" name="closing_date_gss" value="" class="datepicker" data-format="$jquery_format"/>
                        </td>
                        <td><input type="submit" name="submit" value="Get Submission Summary Report"/></td>
                </tr>
                <tr>
                        <td><strong>MLCB Get Loan Payment Details</strong></td>
                        <td>
                        	Lon App No: <input type="text" name="LonAppNo" value="" />
                        </td>
                        <td><input type="submit" name="submit" value="Get Loan Payment Details"/></td>
                </tr>-->
                <!-- <tr>
                        <td><strong>MLCB Payable Submission Summary</strong></td>
                        <td>
							DP REF: <input type="text" name="dpref" value="$last_fortnightly_ref" />
                        	<!-- Opening Date: <input type="text" name="opening_date_pss" value="" class="datepicker" data-format="$jquery_format"/>
                            Closing Date: <input type="text" name="closing_date_pss" value="" class="datepicker" data-format="$jquery_format"/> -->
                <!--    </td>
                        <td><input type="submit" name="submit" value="MLCB Payable Submission Summary"/></td>
                </tr>
                <tr>
                        <td colspan="2"><strong>MLCB Submission of Loan Due Amounts Every Fortnight</strong></td>
                        <td>
                        	<input type="submit" name="submit" value="Get Submission Loan Due Report"/>
                        	<input type="submit" name="submit" value="Submit Submission Loan Due Report"/>
                        </td>
                </tr>-->
EOT;

if(get_option('enable_export_myob_data')) {

$content .= <<<EOT
			<tr>
				<td><strong>Export MYOB Data : </strong></td>
				<td>
                    Opening Date: 
                    <input type="text" name="opening_date_myob" value="" class="datepicker" data-format="$jquery_format"/>
                    Closing Date:
                    <input type="text" name="closing_date_myob" value="" class="datepicker" data-format="$jquery_format"/>
               
					<select name="type">
						<option value="01">MYOB Export 01 Card - Customer Card</option>
						<option value="02">MYOB Export 02 Sales - Service Sales</option>
						<option value="03">MYOB Export 03 Disbursement - Spend Money - Loan Disbursement</option>
						<option value="04">MYOB Export 04 Receipts - Receive Payments - Principal</option>
						<option value="05">MYOB Export 05 Receipts - Receive Money - Interest</option>
						<option value="06">MYOB Export 06 Receipts - Receive Money - Permitted Fees</option>
						<option value="07">MYOB Export 07 Receipts - Receive Money - Unknown Receipt</option>
						<option value="08">MYOB Export 08 Receipts - Receive Money - Acceptance Fee</option>
					</select>
				</td>
				<td><input type="submit" name="submit" value="Generate Export"/></td>
			</tr>
EOT;
}
if(get_option('enable_export_nav_data')) {

$content .= <<<EOT
			<tr>
				<td><strong>Export Nav Data : </strong></td>
				<td>
                    Opening Date: 
                    <input type="text" name="opening_date_nav" value="" class="datepicker" data-format="$jquery_format"/>
                    Closing Date:
                    <input type="text" name="closing_date_nav" value="" class="datepicker" data-format="$jquery_format"/>
               
				</td>
				<td><input type="submit" name="submit" value="Export Nav Data"/></td>
			</tr>
EOT;
}

}
	$content .= <<<EOT
			<tr>
				<td><strong>Interest Due Report</strong></td>
				<td>
					Closing Date: <input type="text" name="closing_date_interest_paid" value="$borrower_statement_cd" class="datepicker" data-format="$jquery_format"/><br />
				</td>
				<td>

					<input type="submit"  name="submit" value="Get Due Report"/>
				</td>
			</tr>
EOT;

if(!get_option('enable_ifs_system')) {
$content .= <<<EOT
	<tr>
		<td><strong>Ageing Report</strong></td>
		<td>
			Closing Date: <input type="text" name="closing_date_ar_all" value="$borrower_statement_cd" class="datepicker" data-format="$jquery_format"/><br />
		</td>
		<td>
			<input type="submit" name="submit" value="Get Ageing Report All"/>
			<input type="submit" name="submit" value="Get Ageing Report All(Excel)"/>
		</td>
	</tr>
EOT;
}

$content .= <<<EOT
		</table>
	</form>
EOT;
$additional_alert='Are you sure you want to queue SOA on email?';
if(get_active_smtp()=='smtp.mailgun.org'){
		$additional_alert.='\nPlease start the queue after office hours so as not to slow down the system.';
}
$content .= <<<EOT
	<script>
	(function($){
		$('input[value="Get Due Report"]').live('click', function(){
			if($('input[name="closing_date_interest_paid"]').val().length <= 0) {
				alert('Please fill in the closing date.');
				return false;
			}
			if(!confirm('Report might take longer time and it will depends on active date. Are you sure to continue?')) {
				return false;
			}
		});
		$('input[value="Queue SOA(With Emails)"]').live('click', function(){
			if($('input[name="opening_date_bs_email"]').val().length <= 0) {
				alert('Please fill in the opening date.');
				return false;
			}
			if($('input[name="closing_date_bs_email"]').val().length <= 0) {
				alert('Please fill in the closing date.');
				return false;
			}
			if(!confirm('$additional_alert')) {
				return false;
			}
		});
		$('input[value="SMS Bulk"]').live('click', function(){
			if($('input[name="closing_date_bs"]').val().length <= 0) {
				alert('Please fill in the closing date.');
				return false;
			}
			if(!confirm('Would you like to send SMS to all borrowers with active loans?')) {
				return false;
			}
		});
	})($);
	
	function show_progress() {
		if($('input[name="opening_date_bs"]').val().length <= 0 || $('input[name="closing_date_bs"]').val().length <= 0) {
			alert('Please fill in the borrower statement opening date and closing date .');
			return false;
		}
		
		if(confirm('This button will trigger a batch process that can freeze the server for hours. This option should be used only after office hours. Continue ?')) {
			$('#progressbar-1').show();
			$('form').attr('target', 'progressFrame');
			setTimeout(function(){
				$('form input[type="submit"]').attr('disabled', 'disabled');
			}, 200);
			return true; 
		} else 
			return false;
	}
	
	/* catch the event where iframe progressbar is done. */
	$('iframe[name="progressFrame"]').load(function(){
		
		/* we will only allow reload to be triggered if iframe has the content already */
		if( ($(this).contents().find('html').text()).length > 0 ) {
			location.reload();
		}
		
	});
	
	function show_progress2() {
		if($('input[name="clsoed_opening_date_bs"]').val().length <= 0 || $('input[name="clsoed_closing_date_bs"]').val().length <= 0) {
			alert('Please fill in the borrower statement opening date and closing date .');
			return false;
		}
		
		if(confirm('This button will trigger a batch process that can freeze the server for hours. This option should be used only after office hours. Continue ?')) {
			$('#progressbar-2').show();
			$('form').attr('target', 'progressFrame2');
			setTimeout(function(){
				$('form input[type="submit"]').attr('disabled', 'disabled');
			}, 200);
			return true; 
		} else 
			return false;
	}
	
	/* catch the event where iframe progressbar is done. */
	$('iframe[name="progressFrame2"]').load(function(){
		
		/* we will only allow reload to be triggered if iframe has the content already */
		if( ($(this).contents().find('html').text()).length > 0 ) {
			location.reload();
		}
		
	});
	
	</script>
EOT;


$data = array('title' => $title , 'content' => $content);

$this->load->view('basic' , $data);
