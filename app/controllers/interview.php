<?php

class interview extends Controller
{
	function __construct()
	{
		parent::Controller();
	}
	
	function index($id, $uid, $borrower)
	{
		
		$content = "";
		$roles = session_get('role_label');
		if(stripos($roles, "Agent") !== false)
		{
			$vu_id = session_get('uid');
			$check_interview_permission = $this->db->get_first("SELECT disable_external_interview FROM agents WHERE vt_user_id = '$vu_id'");
			if($check_interview_permission == "1")
				die("Permission denied");
		}
		#Self System
		if($id === "0" && $uid)
		{
			$uid = $this->db->mres($uid);
			$result = $this->db->query("SELECT blacklisted, br.name as blacklist_reason FROM borrowers b LEFT JOIN blacklist_reasons br on b.blacklist_reason_id = br.id WHERE uid = '$uid' AND blacklisted = '1'");
			if(mysqli_num_rows($result) > 0)
			{
				$r = mysqli_fetch_assoc($result);
				$content .= "<h4>Blacklisted = {$r['blacklist_reason']}</h4>";
			}
			$result = $this->db->query("SELECT reason FROM borrowers_rejected WHERE uid = '$uid'");
			if(mysqli_num_rows($result) > 0)
			{
				$r = mysqli_fetch_assoc($result);
				$content .= "<h4>Rejected = {$r['reason']}</h4>";
			}
			$borrower_id = $this->db->get_first("SELECT id FROM borrowers WHERE uid = '$uid'");
			$result = $this->db->query("SELECT COUNT(id) as total_loans FROM applications WHERE borrower_id = '$borrower_id'");
			if(mysqli_num_rows($result) > 0)
			{
				$r = mysqli_fetch_assoc($result);
				$content .= "<h4>Total Records = {$r['total_loans']}</h4>";
			}
			$result = $this->db->query("SELECT borrower_remarks FROM borrowers b WHERE uid = '$uid'");
			if(mysqli_num_rows($result) > 0)
			{
				$r = mysqli_fetch_assoc($result);
				$content .= "<h4>Customer remarks</h4><p>{$r['borrower_remarks']}</p><br />";
			}
			$sql = "
			SELECT IF(b.uid = '$uid', 'B', IF(s.uid = '$uid', 'S', '')) as who, d.date, d.account_number, d.amount, d.Remarks as remarks, CASE d.status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END as status, (SELECT COUNT(id) FROM repayments WHERE late_fee > 0 AND disbursement_id = d.id AND deleted = 0) as late_fee_count, (SELECT IFNULL(SUM(r.amount), 0) FROM repayments r WHERE disbursement_id = d.id AND cheque_dishonour != 1 AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) $repayment_filter AND deleted = 0) - d.amount as profit, (SELECT COUNT(id) FROM demand_letters WHERE application_id = ap.id) as dl_count, CONCAT(vu.first_name, ' ', vu.last_name) as owner
			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers b ON ap.borrower_id = b.id 
			LEFT JOIN borrowers s ON ap.new_surety_id = s.id 
			LEFT JOIN vt_users vu ON ap.vt_user_id = vu.id
			WHERE (b.uid = '$uid' OR s.uid = '$uid') AND ap.deleted = 0";
			$result = $this->db->get_rows($sql);
			if(count($result))
			{
				$content .= "<h4>Disbursements:</h4><table class='report'>";
				$content .= "<tr>";
				$content .= "<th class='auto'>Who</th>";
				$content .= "<th class='auto'>Date</th>";
				$content .= "<th class='auto'>Account</th>";
				$content .= "<th class='auto'>Owner</th>";
				$content .= "<th class='auto'>Amount</th>";
				$content .= "<th class=''>Rmrks</th>";
				$content .= "<th class='auto'>Status</th>";
				if(is_admin() || !get_option("hide_profits"))
					$content .= "<th class='auto'>Profit</th>";
				$content .= "</tr>";
				$totals = array();
				foreach($result as $r)
				{
					$total['amount'] += $r['amount'];
					$total['profit'] += $r['profit'];
					$late_fee_times = "";
					if($r['late_fee_count'] > 0)
					{
						$late_fee_times = "Paid Late Fee {$r['late_fee_count']} time(s)";
					}
					if($r['dl_count'] > 0)
					{
						$r['status'] .= " [condemn - {$r['dl_count']} times]";
					}
					$content .= "<tr>";
					$content .= "<td class='auto'>{$r['who']}</td>";
					$content .= "<td class='auto'>{$r['date']}</td>";
					$content .= "<td class='auto'>{$r['account_number']}</td>";
					$content .= "<td class='auto'>{$r['owner']}</td>";
					$content .= "<td class='auto'>{$r['amount']}</td>";
					$content .= "<td class=''>{$r['remarks']}</td>";
					$content .= "<td class='auto'>{$r['status']}</td>";
					if(is_admin() || !get_option("hide_profits"))
						$content .= "<td class='auto'>{$r['profit']}</td>";
					$content .= "</tr>";
				}
				$content .= "<tr>";
					$content .= "<th class='auto'>&nbsp;</th>";
					$content .= "<th class='auto'>&nbsp;</th>";
					$content .= "<th class=''>&nbsp;</th>";
					$content .= "<th class=''>&nbsp;</th>";
					$content .= "<th class='auto'>{$total['amount']}</th>";
					$content .= "<th class=''>&nbsp;</th>";
					$content .= "<th class='auto'>&nbsp;</th>";
					if(is_admin() || !get_option("hide_profits"))
						$content .= "<th class='auto'>{$total['profit']}</th>";
					$content .= "</tr>";
				$content .= "</table>";
			}
			
			die($content);
		}
		else if($id)
		{
			$this->api = $this->load->library('form/Api_request');
		
			$result = $this->db->query("SELECT name, url, secret_key FROM api_connections WHERE id = '$id'");
			if(mysqli_num_rows($result) == 1)
			{
				$r = mysqli_fetch_assoc($result);
				$url = $r['url'];
				$secret_key = $r['secret_key'];
				$name = $r['name'];
			}

			if(stripos($name, "autocount") !== false)
			{
				// if($this->access->get_permission("interview", "block_external_interviews"))
				// 	die("Permission denied");

				$dom = new DomDocument;
				$dom->loadXML(file_get_contents("$url?nric=$uid"));
				
				$content .= "<table>
					<tr>
						<th class='auto'>Date</th>
						<th class='auto'>Name</th>
						<th>Customer Status</th>
						<th class='auto'>Amount</th>
						<th>Remarks</th>
					</tr>";
				foreach ($dom->getElementsByTagName('string') as $node) {
					$array = json_decode($node->nodeValue);
					$content .= "
					<tr>
						<td class='auto'>{$array->DATA[0]->dtLoanDate}</td>
						<td class='auto'>{$array->DATA[0]->strName}</td>
						<td>{$array->DATA[0]->strCustType}</td>
						<td class='auto'>{$array->DATA[0]->mLoanAmount}</td>
						<td>{$array->DATA[0]->strRemarks}</td>
					</tr>";
				}
				$content .= "</table>";
				die($content);
			}
			else
			{
				$this->api->set_url($url , $secret_key);
			
				if($uid)
				{
					$params = array(
						"grps" => array("0"), 
						"cons" => array("AND"), 
						"fields" => array("uid"), 
						"operators" => array("="), 
						"terms" => array($uid), 
						"limit" => "-1", 
					
						"api_key" => $secret_key, 
					);
				}
				else
				{
					die("UID cannot be empty");
				}
				
				$sql = "INSERT INTO interview_requests(uid, datetime, company) VALUES('$uid', NOW(), '$name')";
				if(!$this->db->query($sql))
				{
					flash_message("error", "Failed to log the interview search - ".$this->db->error_message()." - ".$sql);
				}
				//echo $name;
				if($name == "MLAS" || $name == "Chowkar Finder" || $name == "SG ML Finder" || $name == "CVS")
				{
					$xml = $this->api->request( array('controller' => 'loan' , 'method' => 'search' , 'params' => $params) );
					if(!$xml) echo $this->api->get_error();
				
					$xml2 = $this->api->request( array('controller' => 'ban_request' , 'method' => 'search' , 'params' => $params) );
					if(!$xml2) echo $this->api->get_error();
				
					//previous searches on creditapp
					$xml3 = $this->api->request( array('controller' => 'interview_request' , 'method' => 'search' , 'params' => $params) );
					if(!$xml3) echo $this->api->get_error();
				
					$xml4 = $this->api->request( array('controller' => 'interview_request' , 'method' => 'record_remote_request' , 'params' => $params) );
				}
				else
				{
					$xml = $this->api->request( array('controller' => 'disbursement' , 'method' => 'search' , 'params' => $params) );
					if(!$xml) echo $this->api->get_error();
				
					$xml2 = $this->api->request( array('controller' => 'rejected_borrower' , 'method' => 'search' , 'params' => $params) );
					if(!$xml2) echo $this->api->get_error();
				}

				if($name == "MLAS" || $name == "Chowkar Finder" || $name == "SG ML Finder" || $name == "CVS")
				{
					if($xml4 != "success") $content .= "<h4>Failed to log your request.</h4><br />";
					$content .= "<h4>".count($xml3)." Previous Searches</h4>";
					//die(var_dump($xml3));
					if(count($xml3))
					{
						$content .= "<table class='report previous-searches' style='display: none;'>";
						$content .= "
						<tr>
							<th class='auto'>Date</th>
							<th>Member</th>
						</tr>";
						foreach($xml3 as $value)
						{
							$compressed_details[$value['member']][] = $value;

							$value['date'] = showdate($value['date'], get_option('date_display_format' , '%d-%m-%Y'));
							$content .= "<tr>";
							$content .= "<td class='auto'>{$value['date']}</td>";
							$content .= "<td>{$value['member']}</td>";
							$content .= "</tr>";
						}
						$content .= "</table>";
						$content .= "<span class=\"show-previous-searches green_button\">Detailed List</span>";

						$content .= "<table class='report'>";
						$content .= "
						<tr>
							<th>Member</th>
							<th class='auto'>Count</th>
							<th class='auto'>Latest Search</th>
						</tr>";
						//die(var_dump($compressed_details));
						foreach($compressed_details as $k=>$v)
						{
							$max_date = "";
							foreach($v as $a=>$b)
							{
								if($b['date'] > $v[$a-1]['date'])
									$max_date = $b['date'];
							}
							$content .= "
							<tr>
								<td>$k</td>
								<td class='auto'>".count($v)."</td>
								<td class='auto'>".showdate($max_date, get_option('date_display_format' , '%d-%m-%Y'))."</td>
							</tr>";
						}
						$content .= "</table>";
					}
					if(count($xml))
					{
						$content .= "<h4>Records:</h4><table class='report'>";
						$content .= "
						<tr>
							<th class='auto'>Date</th>
							<th class='auto'>Name</th>
							<th>Customer Status</th>
							<th class='auto'>Banned By Family</th>
							<th class='auto'>Amount</th>
							<th class='auto'>Status</th>
							<th class='auto'>Owner</th>
						</tr>";
						foreach($xml as $value)
						{
							$os_principal = $value['due'];
							$value['date'] = showdate($value['date'], get_option('date_display_format' , '%d-%m-%Y'));
							$content .= "<tr>";
							$content .= "<td class='auto'>{$value['date']}</td>";
							$content .= "<td class='borrower_name auto'>{$value['borrower']}</td>";
							$content .= "<td>{$value['loan_status_description']}</td>";
							$content .= "<td class='auto'>{$value['banned']}</td>";
							$content .= "<td class='auto'>{$value['amount']}</td>";
							$content .= "<td class='auto'>{$value['status']}</td>";
							$content .= "<td class='auto'>{$value['new_owner']}</td>";
							$content .= "</tr>";
						}
						$content .= "</table>";
					}
					if(count($xml2))
					{
						$content .= "<br /><h4>Ban Requests:</h4><table class='report'>";
						$content .= "
						<tr>
							<th class='auto'>Name</th>
							<th class='auto'>Reason</th>
							<th>Other Reason</th>
						</tr>";
						foreach($xml2 as $value)
						{
							$content .= "<tr>";
							$content .= "<td class='borrower_name auto'>{$value['borrower']}</td>";
							$content .= "<td class='auto'>{$value['reason']}</td>";
							$content .= "<td>{$value['other_reason']}</td>";
							$content .= "</tr>";
						}
						$content .= "</table>";
					}
				}
				else
				{
					if(count($xml))
					{
						if(!is_array($xml))
						{
							//$content .= print_r($xml, true);
						}
						else
						{
							$content .= "<h4>Total Records(".count($xml)."):</h4><table class='report'>";
							$content .= "
							<tr>
								<th class='auto'>Date</th>
								<th>Name</th>
								<th>Customer Status</th>
								<th>Notes</th>
								<th class='auto'>Costs</th>
								<th class='auto'>OS Costs</th>
							</tr>";
							foreach($xml as $value)
							{
								$os_principal = $value['due'];
								$value['date'] = showdate($value['date'], get_option('date_display_format' , '%d-%m-%Y'));
								$content .= "<tr>";
								$content .= "<td class='auto'>{$value['date']}</td>";
								$content .= "<td class='borrower_name'>{$value['borrower']}</td>";
								$content .= "<td class='auto'>{$value['borrower_status']}</td>";
								$content .= "<td class='auto'>{$value['blacklist_reason']}</td>";
								$content .= "<td class='auto'>{$value['amount']}</td>";
								$content .= "<td class='auto'>$os_principal</td>";
								$content .= "</tr>";
							}
							$content .= "</table>";
						}
					}
					else
					{
						$content .= "No Record Found";
					}
					if(count($xml2))
					{
						if(!is_array($xml2))
						{
							$content .= print_r($xml2, true);
						}
						else
						{
							$content .= "<br /><h4>Rejections(".count($xml2)."):</h4><table class='report'>";
							$content .= "
							<tr>
								<th class='auto'>Name</th>
								<th>Reason</th>
							</tr>";
							foreach($xml2 as $value)
							{
								$content .= "<tr>";
								$content .= "<td class='borrower_name auto'>{$value['name']}</td>";
								$content .= "<td>{$value['reason']}</td>";
								$content .= "</tr>";
							}
							$content .= "</table>";
						}
					}
					else
					{
						$content .= "No Rejections. ";
					}
				}
				//echo "asd<br />$content";
				//die($content);
			}
		
			//die(print_r($xml));
			die($content);
		}
		
		
		$result = $this->db->query("SELECT id, name FROM api_connections");
		while($r = mysqli_fetch_assoc($result))
		{
			$api_sites[$r['id']] = $r['name'];
		}
		$data['api_sites'] = $api_sites;
		
		$this->load->view("interview", $data);
	}

	function un_search($borrower)
	{
		if(G('s')) $borrower = G('s');
		
		if($borrower == "")
			die("Empty search not allowed");
		
		$original_borrower = $borrower;

		if($this->db->get_first("SELECT COUNT(*) FROM un_data_2015") > 0 && false)
		{
			$content = "";
			$borrower = $this->db->mres($borrower);
			//exact search
			$sql = "SELECT * FROM un_data_2015 WHERE name COLLATE UTF8_GENERAL_CI LIKE '%$borrower%'";
			//die($sql);
			$result = $this->db->query($sql);
			$count = mysqli_num_rows($result);

			if(!get_option("hide_datetime_on_un_search"))
				$datetime = "- <span class='un_search_datetime'>".date("Y-m-d H:i:s")."</span>";
			else
				$datetime = "";
		  	$content .= "<h1 style='color: green;'>\"$original_borrower\" - Exact Search(<span class='exact_un_search_count'>$count</span> entries) $datetime</h1>";

			if($count > 0)
			{
				$content .= "<table class='report'>";
				$content .= "
							<tr>
								<th class='auto'>ID</th>
								<th>Name</th>
							</tr>";
				while($r = mysqli_fetch_assoc($result))
				{
					$content .= "<tr>";
					$content .= "<th class='borrower_name auto'>{$r['id']}</th>";
					$content .= "<th>{$r['name']}</th>";
					$content .= "</tr>";
					$content .= "<tr><td colspan='2' style='border-bottom: 1px solid #ccc;'>
						<strong>Reference No. -</strong> {$r['reference_number']}<br />
						<strong>List -</strong> {$r['list']}<br />
						<strong>Listed On -</strong> {$r['listed_on']}<br />
						<strong>Name -</strong> {$r['name']}<br />
						<strong>Alias -</strong> {$r['alias']}<br />
						<strong>Address -</strong> {$r['address']}<br />
						<strong>POB -</strong> {$r['pob']}<br />
						<strong>Comments -</strong> {$r['comments1']}<br />
						<strong>Nationality -</strong> {$r['nationality']}<br />
					</td></tr>";
				}
				$content .= "</table>";
			}

			//similarity search
			$borrower_array = explode(" ", $borrower);
			$name_clause = "name COLLATE UTF8_GENERAL_CI LIKE '%".implode("%' OR name COLLATE UTF8_GENERAL_CI LIKE '%", $borrower_array)."%'";
			
			$sql = "SELECT * FROM un_data_2015 WHERE $name_clause";

			$result = $this->db->query($sql);
			$count = mysqli_num_rows($result);

			if(!get_option("hide_datetime_on_un_search"))
				$datetime = "- <span class='un_search_datetime'>".date("Y-m-d H:i:s")."</span>";
			else
				$datetime = "";

			$content .= "<h1 style='color: red;'>\"$original_borrower\" - Similarity Search(<span class='similar_un_search_count'>$count</span> entries) $datetime</h1>";


			if($count > 0)
			{
				$content .= "<table class='report'>";
				$content .= "
							<tr>
								<th class='auto'>ID</th>
								<th>Name</th>
							</tr>";
				while($r = mysqli_fetch_assoc($result))
				{
					$content .= "<tr>";
					$content .= "<th class='borrower_name auto'>{$r['id']}</th>";
					$content .= "<th>{$r['name']}</th>";
					$content .= "</tr>";
					$content .= "<tr><td colspan='2' style='border-bottom: 1px solid #ccc;'>
						<strong>Reference No. -</strong> {$r['reference_number']}<br />
						<strong>List -</strong> {$r['list']}<br />
						<strong>Listed On -</strong> {$r['listed_on']}<br />
						<strong>Name -</strong> {$r['name']}<br />
						<strong>Alias -</strong> {$r['alias']}<br />
						<strong>Address -</strong> {$r['address']}<br />
						<strong>POB -</strong> {$r['pob']}<br />
						<strong>Comments -</strong> {$r['comments1']}<br />
						<strong>Nationality -</strong> {$r['nationality']}<br />
					</td></tr>";
				}
				$content .= "</table>";
			}
			die($content);
		}
		else
		{
			$this->api = $this->load->library('form/Api_request');
			$result = $this->db->query("SELECT name, url, secret_key FROM pmft_connections WHERE name = 'PMFT'");
			if(mysqli_num_rows($result) == 1)
			{
				$r = mysqli_fetch_assoc($result);
				$url = $r['url'];
				$secret_key = $r['secret_key'];
				$name = $r['name'];
			}
			else
			{
				die("PMFT not connected");
			}
			/*
			$this->api->set_url($url , $secret_key);

			//exact search
			$grps[] = "0"; $cons[] = "OR"; $fields[] = "name"; $operators[] = "LIKE"; $terms[] = $this->db->mres($borrower);
			$params = array(
				"grps" => $grps, "cons" => $cons, "fields" => $fields, "operators" => $operators, "terms" => $terms, "limit" => "-1", 
			
				"api_key" => $secret_key, 
			);

			//$xml2 = $this->api->request( array('controller' => 'un_record' , 'method' => 'search' , 'params' => $params) );
			//if(!$xml2) echo $this->api->get_error();

			//$count = count($xml2);
			
			
			$ch = curl_init("$url?param=".urlencode($borrower)."&match=exact");

			curl_setopt($ch, CURLOPT_FILE, $fp);
			curl_setopt($ch, CURLOPT_HEADER, 0);

			$xml2=curl_exec($ch);
			curl_close($ch);
			*/

			
			$xml2=file_get_contents("$url?param=".urlencode($borrower)."&match=exact");
			
			$xml2 = json_decode(trim($xml2), TRUE);
					
			$count = count($xml2);
			
			if(!get_option("hide_datetime_on_un_search"))
				$datetime = "- <span class='un_search_datetime'>".date("Y-m-d H:i:s")."</span>";
			else
				$datetime = "";
		  	$content .= "<h1 style='color: green;'>\"$original_borrower\" - Exact Search(<span class='exact_un_search_count'>$count</span> entries) $datetime</h1>";

			$content .= "<table class='report'>";
			$content .= "
							<tr>
								<th class='auto'>ID</th>
								<th>Name</th>
							</tr>";
							foreach($xml2 as $value)
							{
								$content .= "<tr>";
								$content .= "<th class='borrower_name auto'>{$value['id']}</th>";
								$content .= "<th>{$value['name']}</th>";
								$content .= "</tr>";
								$content .= "<tr><td colspan='2' style='border-bottom: 1px solid #ccc;'>
									<strong>Reference No. -</strong> {$value['reference_number']}<br />
									<strong>List -</strong> {$value['list']}<br />
									<strong>Listed On -</strong> {$value['listed_on']}<br />
									<strong>Name -</strong> {$value['name']}<br />
									<strong>Alias -</strong> {$value['alias']}<br />
									<strong>Address -</strong> {$value['address']}<br />
									<strong>POB -</strong> {$value['pob']}<br />
									<strong>Comments -</strong> {$value['comments1']}<br />
									<strong>Nationality -</strong> {$value['nationality']}<br />
								</td></tr>";
							}
			$content .= "</table>";




			//similarity search
			/*
			$borrower_array = explode(" ", $borrower);
			$grps = array(); $cons = array(); $fields = array(); $operators = array(); $terms = array();
			foreach($borrower_array as $v)
			{
				$grps[] = "0"; $cons[] = "OR"; $fields[] = "name"; $operators[] = "LIKE"; $terms[] = $this->db->mres($v);
			}
			$grps[] = "0"; $cons[] = "OR"; $fields[] = "name"; $operators[] = "="; $terms[] = $this->db->mres($borrower);

			$params = array(
				"grps" => $grps, "cons" => $cons, "fields" => $fields, "operators" => $operators, "terms" => $terms, "limit" => "-1", 
			
				"api_key" => $secret_key, 
			);

			$xml = $this->api->request( array('controller' => 'un_record' , 'method' => 'search' , 'params' => $params) );
			if(!$xml) echo $this->api->get_error();

			$count = count($xml);
			
			$ch = curl_init("$url?param=$borrower&match=similar");

			curl_setopt($ch, CURLOPT_FILE, $fp);
			curl_setopt($ch, CURLOPT_HEADER, 0);

			$xml2=curl_exec($ch);
			curl_close($ch);
			*/
			
			$xml2=file_get_contents("$url?param=".urlencode($borrower)."&match=similar");
			$xml = json_decode(trim($xml2), TRUE);
					
			$count = count($xml);
			
			if(!get_option("hide_datetime_on_un_search"))
				$datetime = "- <span class='un_search_datetime'>".date("Y-m-d H:i:s")."</span>";
			else
				$datetime = "";
		  	$content .= "<h1 style='color: red;'>\"$original_borrower\" - Similarity Search(<span class='similar_un_search_count'>$count</span> entries) $datetime</h1>";

			$content .= "<table class='report'>";
			$content .= "
							<tr>
								<th class='auto'>ID</th>
								<th>Name</th>
							</tr>";
							foreach($xml as $value)
							{
								$content .= "<tr>";
								$content .= "<th class='borrower_name auto'>{$value['id']}</th>";
								$content .= "<th>{$value['name']}</th>";
								$content .= "</tr>";
								$content .= "<tr><td colspan='2' style='border-bottom: 1px solid #ccc;'>
									<strong>Reference No. -</strong> {$value['reference_number']}<br />
									<strong>List -</strong> {$value['list']}<br />
									<strong>Listed On -</strong> {$value['listed_on']}<br />
									<strong>Name -</strong> {$value['name']}<br />
									<strong>Alias -</strong> {$value['alias']}<br />
									<strong>Address -</strong> {$value['address']}<br />
									<strong>POB -</strong> {$value['pob']}<br />
									<strong>Comments -</strong> {$value['comments1']}<br />
									<strong>Nationality -</strong> {$value['nationality']}<br />
								</td></tr>";
							}
			$content .= "</table>";
			die($content);
		}
	}

	function service()
	{
		$uid = $this->db->mres(G('uid'));
		$sql = "
			SELECT b.name as borrower, d.date, d.account_number, d.amount, d.Remarks as remarks, CASE d.status WHEN '1' THEN 'Closed' WHEN '2' THEN 'Bad Debt' WHEN '0' THEN 'Active' END as status, (SELECT COUNT(id) FROM repayments WHERE late_fee > 0 AND disbursement_id = d.id) as late_fee_count, (SELECT IFNULL(SUM(r.amount), 0) FROM repayments r WHERE disbursement_id = d.id AND cheque_dishonour != 1 AND book_id NOT IN (SELECT id FROM books WHERE name IN('Bad Debt Book', 'Goodwill Book')) $repayment_filter) - d.amount as profit, (SELECT COUNT(id) FROM demand_letters WHERE application_id = ap.id) as dl_count, CONCAT(vu.first_name, ' ', vu.last_name) as owner
			FROM disbursements d 
			LEFT JOIN applications ap ON d.application_id = ap.id 
			LEFT JOIN borrowers b ON ap.borrower_id = b.id 
			LEFT JOIN vt_users vu ON ap.vt_user_id = vu.id
			WHERE b.uid = '$uid' AND ap.deleted = 0";
		$result = $this->db->get_rows($sql);

		foreach($result as $r)
		{
			$loan['dtLoanDate'] = $r['date'];
			$loan['mLoanAmount'] = $r['amount'];
			$loan['strName'] = $r['borrower'];
			$loan['strRemarks'] = $r['remarks'];
			$loan['strLateFee'] = "";
			$loan['strCustType'] = "";
			$loan['strCustType'] = "";
			$loan['loanStatus'] = $r['status'];

			if($r['dl_count'] > 0)
				$loan['strCustType'] = "Condemn - {$r['dl_count']} time(s)";

			$late_fee_times = "";
			if($r['late_fee_count'] > 0)
				$loan['strLateFee'] = "Paid Late Fee {$r['late_fee_count']} time(s)";
		}

		//checking blacklist
		$result = $this->db->query("SELECT blacklisted, br.name as blacklist_reason FROM borrowers b LEFT JOIN blacklist_reasons br on b.blacklist_reason_id = br.id WHERE uid = '$uid' AND blacklisted = '1'");
		if(mysqli_num_rows($result) > 0)
		{
			$r = mysqli_fetch_assoc($result);
			$loan['strCustType'] .= " Blacklisted = {$r['blacklist_reason']}";
		}

		$data['DATA'][] = $loan;
		$data = json_encode($data);
		die($data);
	}

	function checks()
	{
		if(!function_exists('curl_init'))
			die("curl_init not available");
		else
			die("things look fine");
	}
}
