<?php

class applypatch extends Controller
{
	function __construct()
	{
		parent::Controller();
		load_helper("loan");
		load_helper("mpdf");
		load_helper("voucher");
	}
	
	function index()
	{
		if(P('submit') == 'Reset Payment Schedule')
		{
			$this->reset_ps(P("reset_account_number_ps"));
		}
		else if(P('submit') == "Reset Repayment Vouchers")
		{
			$this->reset_repayment_vouchers(P("reset_repayment_vouchers"));
		}
		else if(P('submit') == "Reset Disbursement Vouchers")
		{
			$this->reset_disbursement_vouchers(P("reset_disbursement_vouchers"));
		}
		else
		{
			$this->load->view('applypatch');
		}
	}

	function reset_ps($account_number)
	{
		$db_account_number = $this->db->mres($account_number);
		$sql = "
		SELECT ap.id as application_id, d.id as disbursement_id, d.date, d.amount, d.first_payment_date, d.account_number, tf.name as payment_frequency, tf.ratio as eir_payment_frequency, icm.name as interest_calculation_method, d.installment_count, tf1.name as interest_frequency, d.interest_rate
		FROM disbursements d 
		LEFT JOIN applications ap ON d.application_id = ap.id 
		LEFT JOIN time_frequencies tf ON d.payment_frequency_id = tf.id 
		LEFT JOIN time_frequencies tf1 ON d.interest_frequency_id = tf1.id 
		LEFT JOIN interest_calculation_methods icm ON d.interest_calculation_method_id = icm.id
		
		WHERE d.account_number = '$db_account_number'
		";
		//WHERE (SELECT COUNT(id) FROM payment_schedule WHERE disbursement_id = d.id) = 0
		$result = $this->db->query($sql) or die($sql);
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				flash_message("success", "Account number: $account_number ICM: {$r['interest_calculation_method']} Installments: {$r['installment_count']}<br />");
				
				if($r['payment_frequency'] == "annually")
				{
					$payment_frequency = 1/1; //In years
					$ps_interval = "1 year";
				}
				else if($r['payment_frequency'] == "bi-weekly")
				{
					$payment_frequency = 1/26; //In years
					$ps_interval = "2 week";
				}
				else if($r['payment_frequency'] == "daily")
				{
					$payment_frequency = 1/365; //In years
					$ps_interval = "1 day";
				}
				else if($r['payment_frequency'] == "monthly")
				{
					$payment_frequency = 1/12; //In years
					$ps_interval = "1 month";
				}
				else if($r['payment_frequency'] == "weekly")
				{
					$payment_frequency = 1/52; //In years
					$ps_interval = "1 week";
				}
				else
				{
					echo $ps_interval."<br />";
					continue;
				}
				
				if($r['interest_frequency'] == "annually") $interest_frequency = 1/1; //In years
				if($r['interest_frequency'] == "bi-weekly") $interest_frequency = 1/26; //In years
				if($r['interest_frequency'] == "daily") $interest_frequency = 1/365; //In years
				if($r['interest_frequency'] == "monthly") $interest_frequency = 1/12; //In years
				if($r['interest_frequency'] == "weekly") $interest_frequency = 1/52; //In years

				//delete existing PS for the loan
				$sql = "DELETE ps.* FROM payment_schedule ps LEFT JOIN disbursements d ON d.id = ps.disbursement_id WHERE d.account_number = '$db_account_number'";
				$this->db->query($sql);
				$rows_affected = $this->db->affected_rows();
				if($rows_affected > 0)
				{
					flash_message("info", "$rows_affected old PS entries deleted.");
				}

				if($r['interest_calculation_method'] == "Compound Interest")
				{
					//this is actually reducing interest and not compound interest
					$pro_rated_interest_rate = $r['interest_rate']*(1/$interest_frequency)*$payment_frequency;
					// echo "Pro: ".$pro_rated_interest_rate."<br />";
					//needed when pay and int freqs are different. If they are same this wont do anything.
					$interest_rate = $pro_rated_interest_rate;
					$annuity = round((1-1/(pow((1+$interest_rate/100), $r['installment_count']))) / ($interest_rate/100), 4);
					// echo "Annuity: ".$annuity."<br />";
					
					//this below is the installment amount
					$compound_installment = round($r['amount']/$annuity, 2);
					$os_principal = $r['amount'];

					for($i = 0; $i < $r['installment_count']; $i++)
					{
						$compound_interest = round($os_principal*$interest_rate/100, 2);
						$compound_principal = round(($compound_installment - $compound_interest), 2);
						$os_principal -= $compound_principal;
						
						//last installment
						if($i == $r['installment_count']-1)
							$compound_principal = round(($compound_principal + $os_principal), 2);

						$emi = round($compound_principal + $compound_interest, 2);
						
						// $("input[name='payment_schedule1_principal[]']").eq($i).val($compound_principal);
						// $("input[name='payment_schedule1_interest[]']").eq($i).val($compound_interest);

						$sql = "INSERT INTO payment_schedule(date, application_id, disbursement_id, principal, interest, amount) 
						VALUES('{$r['first_payment_date']}' + interval $i * $ps_interval, '{$r['application_id']}', '{$r['disbursement_id']}', '$compound_principal', '$compound_interest', '$emi')";
						
						$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());
					}
				}
				else
				{
					if($r['interest_calculation_method'] == "Rest" || $r['interest_calculation_method'] == "Rest Schedule") $principal = 0;
					else if($r['interest_calculation_method'] == "Simple Interest") $principal = round($r['amount']/$r['installment_count'], 2);
					
					$term_interest = $r['amount']*$r['interest_rate']/100; //Generally Annual Interest. If Principal = 5000, R = 10% monthly then I = Rs.500 monthly
					$total_interest = ($term_interest * $payment_frequency * $r['installment_count'] / $interest_frequency); // 500 * 1(yearly) / (1/12) = 12000
					$emi_interest = round($total_interest / $r['installment_count'], 2);
					
					for($i = 0; $i < $r['installment_count']; $i++)
					{
						if($i == $r['installment_count'] - 1)
						{
							if($r['interest_calculation_method'] == "Rest" || $r['interest_calculation_method'] == "Rest Schedule") $principal = $r['amount'];
							else if($r['interest_calculation_method'] == "Simple Interest") $principal = $r['amount'] - ($r['installment_count']-1)*$principal;
							
							$emi_interest = $total_interest - ($r['installment_count']-1)*$emi_interest;
						}
						
						$emi = round($principal + $emi_interest, 2);
						
						$sql = "INSERT INTO payment_schedule(date, application_id, disbursement_id, principal, interest, amount) 
						VALUES('{$r['first_payment_date']}' + interval $i * $ps_interval, '{$r['application_id']}', '{$r['disbursement_id']}', '$principal', '$emi_interest', '$emi')";
						
						$this->db->query($sql) or die($sql." ----- ".$this->db->error_message());
					}
				}
			}
		}
		else
		{
			flash_message("error", "No entries found - $sql");
		}

		goback();
	}

	function reset_repayment_vouchers($repayment_id)
	{
		if($this->db->query("UPDATE vouchers SET deleted = 1 WHERE reference_number = '$repayment_id' AND pay_type = 'R'"))
		{
			$rows_affected = $this->db->affected_rows();
			if($rows_affected > 0)
			{
				flash_message("info", "$rows_affected voucher entries marked deleted.");
			}
		}
		if(create_repayment_vouchers($repayment_id))
		{
			flash_message("success", "Voucher reset successful");
		}
		else
		{
			flash_message("error", "Failed to create repayment vouchers for repayment ID $id - ".$this->db->last_query()." - ".$this->db->error_message());
		}

		goback();
	}
	
	function reset_disbursement_vouchers($disbursement_id)
	{
		$sql = "UPDATE vouchers SET deleted = 1 WHERE pay_type = 'D' AND reference_number = '$disbursement_id'";
		$this->db->query($sql);
		$affected_rows = $this->db->affected_rows();
		
		//create new vouchers
		create_disbursement_vouchers($disbursement_id);
		flash_message("success", "$affected_rows voucher entries deleted for this disbursement. And then new voucher entries have been created successfully.");

		goback();
	}
}