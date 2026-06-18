<?php
$biweekly_calculation_method = get_option("biweekly_calculation_method");
$do_not_load_annual_income_on_disbursement_form = get_option("do_not_load_annual_income_on_disbursement_form");
if(!$do_not_load_annual_income_on_disbursement_form) $do_not_load_annual_income_on_disbursement_form = "0";

$company_uen = get_option("registration_number");

$disable_repayment_form_autocalculation = get_option("disable_repayment_form_autocalculation");
if(!$disable_repayment_form_autocalculation) $disable_repayment_form_autocalculation = "0";

$manual_mlas_interview = get_option("manual_mlas_interview");
if(!$manual_mlas_interview) $manual_mlas_interview = "0";

$erase_bank_receipt_numbers = get_option("erase_bank_receipt_numbers");
if(!$erase_bank_receipt_numbers) $erase_bank_receipt_numbers = "0";

/* (2016-02-15)Ryan: used for setting all fields auto populated by MLCB dropdown to readonly */
$enable_mlcb_integration = get_option('enable_mlcb_integration');
if(!$enable_mlcb_integration) $enable_mlcb_integration = "0";

$display_total_outstanding_principal = get_option("display_total_outstanding_principal");

if($display_total_outstanding_principal){
	$display_total_outstanding_principal = 1;
		//$total_outstanding_principal=get_total_outstanding_principal_helper();
		$db = load_class('database');
		$amount = $db->get_first("SELECT SUM(amount)  FROM disbursements");
		$principal = $db->get_first("SELECT SUM(principal)  FROM repayments WHERE deleted = 0");
		
		$total_outstanding_principal=$amount - $principal;
	
}else{
	$display_total_outstanding_principal = 0;
		

}
	


$mlcb_PtsBal = get_option("mlcb_PtsBal");
if(!$mlcb_PtsBal)
	$mlcb_PtsBal = 0;
$mlcb_FreSrc = get_option("mlcb_FreSrc");
if(!$mlcb_FreSrc)
	$mlcb_FreSrc = 0;

?>
var mlcb_form_data='<?php print json_encode($_SESSION['mlcb_form_data']);?>';
if($("#class_mlcb_application_content").length)
{
	if($(".message_error").length){
		$('.message_success').hide();
	}
}



function calculate_interest()
{
	amount = $("input[name=amount]").val();
	interest_rate = $("input[name=interest_rate]").val();
	payment_terms = $("input[name=payment_terms]").val();
	payment_frequency = 1/$("select[name=payment_frequency]").val(); //In years
	interest_frequency = 1/$("select[name=interest_frequency]").val(); //In years
	method = $("select[name=interest_calculation_method]").val();
	
	term_interest = amount*interest_rate/100; //Generally Annual Interest
	total_interest = term_interest * payment_terms*payment_frequency/interest_frequency;
	
	/*
	console.log("amount: "+amount);
	console.log("int_rate: "+interest_rate);
	
	console.log("pay_terms: "+payment_terms);
	console.log("pay_freq: "+payment_frequency);
	console.log("int_freq: "+interest_frequency);
	console.log("method: "+method);
	console.log("term_interest: "+term_interest);
	console.log("TOTAL INTEREST: "+total_interest);
	console.log("----------");
	*/

	if(method == "S")
	{
		result = (parseFloat(amount)+parseFloat(total_interest))/parseFloat(payment_terms);
	}
	else if(method == "R")
	{
		result = parseFloat(total_interest);
	}
	
	$("input[name=installment_amount]").val(result);
}


function calculate_repayment()
{
	var $disable_repayment_form_autocalculation = <?php echo $disable_repayment_form_autocalculation; ?>;
	if($disable_repayment_form_autocalculation) return false;
	
	date = $("input[name=date]").val();
	application_id = $("input[name=application_id]").val();
	$("#principal, input[name=principal]").val("Loading...");
	$("#interest, input[name=interest]").val("Loading...");
	$("#late_fee, input[name=late_fee]").val("Loading...");
	$("#late_interest, input[name=late_interest]").val("Loading...");
	
	//Ajax request
	$.get(site_url("repayment/calculate_repayment"), {application_id: application_id, date: date}, function(data){
		if(data)
		{
			//disable email checkbox if there is no email associated with borrowers start
				if(data.borrower_email==''){
					$('#send_email').removeAttr('checked');
					$('#send_email').attr("disabled", true);
				}else{
					$('#send_email').removeAttr("disabled");
				}
			//disable email checkbox if there is no email associated with borrowers end

			if(parseFloat(data.principal) > 0.00)
				$("#principal, input[name=principal]").val(data.principal).trigger("change");
			else
				$("#principal, input[name=principal]").val("0").trigger("change");

			if(parseFloat(data.full_os_principal) > 0.00)
				$(".demand_letter_entry_form #principal, .demand_letter_entry_form input[name=principal]").val(data.full_os_principal).trigger("change");
			else
				$(".demand_letter_entry_form #principal, .demand_letter_entry_form input[name=principal]").val("0").trigger("change");
			
			if(parseFloat(data.interest) > 0.00)
				$("#interest, input[name=interest]").val(data.interest).trigger("change");
			else
				$("#interest, input[name=interest]").val("0").trigger("change");

			if(parseFloat(data.compound_interest) > 0.00)
			{
				$("#compound_interest, input[name=compound_interest]").val(data.compound_interest).trigger("change");
				$(".compound_interest_label").html(data.compound_interest);
			}
			else
				$("#compound_interest, input[name=compound_interest]").val("0").trigger("change");
			
			$("#os_principal").html(data.principal).trigger("change");
			$("#os_interest").html(data.interest).trigger("change");
			$("#late_fee, input[name=late_fee]").val(data.late_fee).trigger("change");
			$("#late_interest, input[name=late_interest]").val(data.late_interest).trigger("change");
			
			//repayment calculation logs url
			var $rclu = site_url("repayment/calculate_repayment?application_id="+application_id+"&date="+date+"&show_logs=1");
			if(!$(".rclu").length)
				$("#loan_summary").after("<a href='"+$rclu+"' target='_blank' class='rclu'>View Repayment Calculation</a><br /><br />")
			else
				$(".rclu").attr("href", $rclu);
				
			//Account Statement URL
			/*
			var $asu = site_url("borrower_statement/print_account_statement/515");
			if(!$(".asu").length)
				$("#loan_summary").after("<a href='"+$asu+"' target='_blank' class='asu'>View Accounts Statement</a><br /><br />")
			else
				$(".asu").attr("href", $rclu);
			*/
		}
		else
		{
			$("#principal, input[name=principal], #interest, input[name=interest], #late_fee, input[name=late_fee], #late_interest, input[name=late_interest]").val("0");
		}
	}, "json")
}

function calculate_fee()
{
	amount = $("#amount").val();
	$("#acceptance_fee, #late_repayment_fee, #legal_fee, #renewal_fee, #contract_variation_fee, #cheque_dishonour_fee, #termination_fee, #late_fee").each(function(){
		percent_id = "#"+$(this).attr("id")+"_percent";
		value = $(percent_id).val()*amount/100;
		$(this).val(value);
	});
	
	if($("#corporate_borrower1_uid").val().length)
		var $lf_clause = "#disbursement1_late_fee";
	else
		var $lf_clause = ".giveloan2 #disbursement1_late_fee";

	amount = $("#disbursement1_amount").val();
	$("#disbursement1_late_repayment_fee, #disbursement1_legal_fee, #disbursement1_renewal_fee, #disbursement1_cheque_dishonour_fee, #disbursement1_termination_fee, "+$lf_clause).not("[disabled]").each(function(){
		id = $(this).attr("id").replace("disbursement1_", "");
		custom_percent_id = "#loan_plan1_"+id+"_percent";
		value = $(custom_percent_id).val()*amount/100;
		$("#disbursement1_"+id).val(value);
	});
}

function calculate_percent()
{
	amount = $("#amount").val();
	$("#acceptance_fee_percent, #late_repayment_fee_percent, #legal_fee_percent, #renewal_fee_percent, #contract_variation_fee_percent, #cheque_dishonour_fee_percent, #termination_fee_percent, #late_fee_percent").each(function(){
		id = $(this).attr("id");
		value_id = "#"+id.replace("_percent", "");
		percent = $(value_id).val()/amount*100;
		$(this).val(percent);
	})
	
	amount = $("#disbursement1_amount").val();
	$("#loan_plan1_acceptance_fee_percent, #loan_plan1_late_repayment_fee_percent, #loan_plan1_legal_fee_percent, #loan_plan1_renewal_fee_percent, #loan_plan1_contract_variation_fee_percent, #loan_plan1_cheque_dishonour_fee_percent, #loan_plan1_termination_fee_percent, #loan_plan1_late_fee_percent").each(function(){
		id = $(this).attr("id");
		value_id = "#disbursement1_"+id.replace("_percent", "").replace("loan_plan1_", "");
		percent = $(value_id).val()/amount*100;
		$(this).val(percent);
	})
}

function guess_idenfitication_type()
{
	citizenship = $("#country_id").val();
	if(citizenship > 2)
	{
		citizenship = 3;
	}
	$("#identification_type_id option").each(function(){
		if($(this).attr("value") == citizenship)
		{
			$(this).attr("selected", "selected");
		}
	})
}
$("#disbursement1_loan_plan_id").change(function(){
	apply_loan_plan();
})
function apply_loan_plan()
{
	$loan_plan_id = $("#loan_plan_id").val();
	if($loan_plan_id)
	{
		$prefix = "";
	}
	else
	{
		$loan_plan_id = $("#disbursement1_loan_plan_id").val();
		$prefix = "loan_plan1_";
	}
	$.get(site_url("loan_plan/get_details/")+$loan_plan_id, function(data){
		if(data)
		{
			$("#"+$prefix+"interest_frequency_id").val(data.interest_frequency_id);
			$(".giveloan2 #"+$prefix+"interest_calculation_method_id").val(data.interest_calculation_method_id);
			$("#"+$prefix+"acceptance_fee_percent").val(data.acceptance_fee_percent);
			$("#"+$prefix+"late_repayment_fee_percent").val(data.late_repayment_fee_percent);
			$("#"+$prefix+"legal_fee_percent").val(data.legal_fee_percent);
			$("#"+$prefix+"renewal_fee_percent").val(data.renewal_fee_percent);
			//$("#"+$prefix+"contract_variation_fee_percent").val(data.contract_variation_fee_percent);
			$("#"+$prefix+"cheque_dishonour_fee_percent").val(data.cheque_dishonour_fee_percent);
			$("#"+$prefix+"termination_fee_percent").val(data.termination_fee_percent);
				
			if($("#corporate_borrower1_uid").val().length)
				$("#"+$prefix+"late_fee_percent").val(data.late_fee_percent);
			else
				$(".giveloan2 #"+$prefix+"late_fee_percent").val(data.late_fee_percent);

			
			$("#"+$prefix+"late_interest_rate").val(data.late_interest_rate);
			$("#"+$prefix+"interest_rate").val(data.interest_rate);
			
			//var $enable_mlcb_integration = <?php echo $enable_mlcb_integration; ?>;
			//if($enable_mlcb_integration!=0) data.amount = parseFloat($("#disbursement1_amount").val()) || 0;
			
			//Disbursement values
			//console.log("here loanplan");
			$("#disbursement1_amount, #disbursement1_book_amount").val(data.amount);
			// amount taken from mlcb requrested amount.
			$("#disbursement1_book_id").val(data.book_id);
			$("#disbursement1_payment_type_id").val(data.payment_type_id);
			$("#disbursement1_payment_frequency_id").val(data.payment_frequency_id);
			$("#disbursement1_installment_count").val(data.installments);
			//$("#disbursement1_amount").val(data.amount);

			$("#disbursement1_late_fee").val(data.late_fee);
			$("#disbursement1_acceptance_fee").val(data.acceptance_fee);
			$("#disbursement1_legal_fee").val(data.legal_fee);
			$("#disbursement1_contract_variation_fee").val(data.contract_variation_fee);

			if(typeof data.first_payment_date != "undefined")
			{
				var $first_payment_date_span = data.first_payment_date.split("-");
				$format = $("#disbursement1_first_payment_date").attr("data-format");
				$loan_date = $("#application1_date").val();
	
				$date_array = $loan_date.split("-");
				$format_array = $format.split("-");
	
				if($loan_date)
				{
					for($i = 0; $i < $format_array.length; $i++)
					{
						if($format_array[$i] == "yyyy" || $format_array[$i] == "yy")
						{
							$year = $date_array[$i];
						}
						else if($format_array[$i] == "mm")
						{
							$month = $date_array[$i];
							if($month.charAt(0) == "0")
							{
								$month = $month.charAt(1);
							}
							$month = $month - 1;
						}
						else if($format_array[$i] == "dd")
						{
							$day = $date_array[$i];
							if($day.charAt(0) == "0")
							{
								$day = $day.charAt(1);
							}
						}
					}
				}
				$date_object = new Date ( $year, $month, $day );
				if($first_payment_date_span[1] == "m")
					$date_object.setMonth(parseInt($date_object.getMonth())+parseInt($first_payment_date_span[0]));
				else if($first_payment_date_span[1] == "d")
					$date_object.setDate(parseInt($date_object.getDate())+parseInt($first_payment_date_span[0]));
				else if($first_payment_date_span[1] == "w")
					$date_object.setDate(parseInt($date_object.getDate())+parseInt($first_payment_date_span[0])*7);	
			
				var $first_payment_day = $date_object.getDate();
				var $first_payment_month = $date_object.getMonth()+1;
				if($first_payment_month <= 9) $first_payment_month = "0" + $first_payment_month;
				var $first_payment_year = $date_object.getFullYear();
				var $first_payment_date = new Array();
				for($i1 = 0; $i1 < $format_array.length; $i1++)
				{
					if($format_array[$i1] == "yyyy" || $format_array[$i1] == "yy") $first_payment_date[$i1] = $first_payment_year;
					else if($format_array[$i1] == "mm") $first_payment_date[$i1] = $first_payment_month;
					else if($format_array[$i1] == "dd") $first_payment_date[$i1] = $first_payment_day;
		
				}
				var $final_first_payment_date = $first_payment_date.join("-");
				$("#disbursement1_first_payment_date").val($final_first_payment_date)
			}
			
			//Trigger change to continue other calculations
			$("#"+$prefix+"interest_calculation_method_id").trigger("change");
			$("#"+$prefix+"acceptance_fee_percent").trigger("change");
			$("#"+$prefix+"late_repayment_fee_percent").trigger("change");
			$("#"+$prefix+"legal_fee_percent").trigger("change");
			$("#"+$prefix+"renewal_fee_percent").trigger("change");
			$("#"+$prefix+"contract_variation_fee_percent").trigger("change");
			$("#"+$prefix+"cheque_dishonour_fee_percent").trigger("change");
			$("#"+$prefix+"termination_fee_percent").trigger("change");
			$(".giveloan2 #"+$prefix+"late_fee_percent").trigger("change");
			
			$("#"+$prefix+"interest_rate").trigger("change");;
			
			//Call Calculation functions for custom form
			//calculate_fee();
		}
	}, "json");
}

function calculate_payment_schedule()
{
	$("#application1_loan_type_id").trigger('change');
	$ps_template = get_ps_template();
	
	//Variables
	$amount = $("#disbursement1_amount").val();
	$installments = $("#disbursement1_installment_count").val();
	if($installments == 0) return false; 
	$interest_rate = $("#loan_plan1_interest_rate").val();
	$payment_frequency_html = $("#disbursement1_payment_frequency_id option:selected").html();
	$interest_frequency_html = $("#loan_plan1_interest_frequency_id option:selected").html();
	$interest_calculation_method = $("#loan_plan1_interest_calculation_method_id option:selected").html();
	if($interest_calculation_method == "Reducing Interest")
		$interest_calculation_method = "Compound Interest";
	$biweekly_calculation_method = "<?php echo $biweekly_calculation_method; ?>";
	
	/*(2016-01-20)Ryan: fix undefined $payment_frequency and $interest_frequency when calculating $total_interest.*/
	if(!parseInt($("#disbursement1_payment_frequency_id").val())) return false; /*check first if there is payment frequency selected. If none then stop.*/
	if(!parseInt($("#loan_plan1_interest_frequency_id").val())) return false; /*check first if there is interest frequency selected. If none then stop.*/
	
	if($payment_frequency_html == "annually") $payment_frequency = 1/1; //In years
	if($payment_frequency_html == "bi-weekly") $payment_frequency = 1/(365/14); //In years
	if($payment_frequency_html == "daily") $payment_frequency = 1/365; //In years
	if($payment_frequency_html == "monthly") $payment_frequency = 1/12; //In years
	if($payment_frequency_html == "weekly") $payment_frequency = 1/(365/7); //In years
	if($payment_frequency_html == "payday") $payment_frequency = 1/365; //In years
	if($payment_frequency_html == "quarterly") $payment_frequency = 1/4; //In years
	if($payment_frequency_html == "semi-annually") $payment_frequency = 1/2; //In years
	
	if($interest_frequency_html == "annually") $interest_frequency = 1/1; //In years
	if($interest_frequency_html == "bi-weekly") $interest_frequency = 1/(365/14); //In years
	if($interest_frequency_html == "daily") $interest_frequency = 1/365; //In years
	if($interest_frequency_html == "monthly") $interest_frequency = 1/12; //In years
	if($interest_frequency_html == "weekly") $interest_frequency = 1/(365/7); //In years
	if($interest_frequency_html == "quarterly") $interest_frequency = 1/4; //In years
	if($interest_frequency_html == "semi-annually") $interest_frequency = 1/2; //In years
	
	$term_interest = $amount*$interest_rate/100; //Generally Annual Interest. If Principal = 5000, R = 10% monthly then I = Rs.500 monthly


	//for 0% loans - to divide the amount equally among installments
	if($interest_rate == 0)
	{
		$interest_calculation_method = "Simple Interest";
	}
	
	//console.log("1");
	$total_interest = ($term_interest * $payment_frequency * $installments / $interest_frequency); // 500 * 1(yearly) / (1/12) = 12000
	console.log("Total Interest: "+$total_interest);
	
	if($payment_frequency_html == "payday")
	{
		var payday_days = ($("#disbursement1_first_payment_date").datepicker('getDate').getTime() - $("#application1_date").datepicker('getDate').getTime())/86400000;
		$total_interest *= payday_days;
		//console.log(payday_days+" - "+$total_interest);
	}
	
	$emi_interest = $total_interest / $installments;
	
	//Final variables to be used
	if($interest_calculation_method != "Compound Interest" || $payment_frequency_html == "payday")
	{
		if($interest_calculation_method == "Rest Schedule")
		{
			$principal = 0;
			$last_principal = $amount;
		}
		else
		{
			$principal = Math.round($amount/$installments*100)/100;
			$principal_adjust_add = Math.round(($amount - $principal*$installments)*100)/100;
			$last_principal = Math.round(($principal + $principal_adjust_add)*100)/100;
		}
		console.log("principal: "+ $principal);
		
		$interest = Math.round($emi_interest*100)/100;
		$interest_adjust_add = Math.round(($total_interest - $interest*$installments)*100)/100;
		$last_interest = Math.round(($interest + $interest_adjust_add)*100)/100;

		$term_interest2 = Math.round($principal*$interest_rate)/100;
		console.log("interest2 : "+ $term_interest2);
		$interest = $last_interest = $term_interest2;
	
		//Generate the payment schedule TRs
		//todo - this code is copied below too, make it a function
		if($("#giveloan_form").length)
			$(".ps_entry").remove();
		else
			$("#payment_schedule1_entry").html("");
		for($i = 1; $i <= $installments; $i++)
		{
			if($("#giveloan_form").length)
			{
				$("#payment_schedule1_entry tr:first-child").after($ps_template);
			}
			else
			{
				$("#payment_schedule1_entry").append($ps_template);
			}
		}
	
		//Fillup values
		$("input[name='payment_schedule1_principal[]']").val($principal);
		$("input[name='payment_schedule1_interest[]']").val($interest);
	
		//Adjustment to round off last value to get accurate totals
		$("input[name='payment_schedule1_principal[]']").last().val($last_principal);
		$("input[name='payment_schedule1_interest[]']").last().val($last_interest);

		console.log($interest+" - "+$last_interest);
	}
	else
	{
		//this is actually reducing interest and not compound interest
		var $pro_rated_interest_rate = $interest_rate*(1/$interest_frequency)*$payment_frequency;
		console.log($interest_rate+' '+$interest_frequency+' '+$payment_frequency)
		console.log("Pro Rated Interest Rate: "+$pro_rated_interest_rate);

		
		
		//needed when pay and int freqs are different. If they are same this wont do anything.
		var $interest_rate = $pro_rated_interest_rate;

		//var $annuity = Math.round((1-1/(Math.pow((1+$interest_rate/100), $installments))) / ($interest_rate/100)*10000)/10000;
		var $annuity = (1-1/(Math.pow((1+$interest_rate/100), $installments))) / ($interest_rate/100);
		console.log("Annuity: "+$annuity);
		
		//this below is the installment amount
		var $compound_installment = Math.round($amount/$annuity*100)/100;
		//console.log($compound_installment);
		
		var $os_principal = $amount;

		//Generate the payment schedule TRs
		if($("#giveloan_form").length)
			$(".ps_entry").remove();
		else
			$("#payment_schedule1_entry").html("");
		for($i = 1; $i <= $installments; $i++)
		{
			if($("#giveloan_form").length)
			{
				$("#payment_schedule1_entry tr:first-child").after($ps_template);
			}
			else
			{
				$("#payment_schedule1_entry").append($ps_template);
			}
		}

		for(var i = 0; i < $installments; i++)
		{
			var $compound_interest = Math.round($os_principal*$interest_rate/100*100)/100;
			var $compound_principal = Math.round(($compound_installment - $compound_interest)*100)/100;
			$os_principal -= $compound_principal;
			
			//last installment
			if(i == $installments-1)
			{
				$compound_principal = Math.round(($compound_principal + $os_principal)*100)/100;
				//$compound_interest = Math.round(($compound_installment - $compound_principal)*100)/100;
			}
			
			$("input[name='payment_schedule1_principal[]']").eq(i).val($compound_principal);
			$("input[name='payment_schedule1_interest[]']").eq(i).val($compound_interest);
			console.log('final ins is here: '+$compound_principal+"  "+$compound_interest)
		}
	}
	
	
	calculate_emi_total();
	calculate_payment_schedule_total();
	
	//Initialise datepicker again
	//init_datepicker();
	
	//To calculate payment schedule dates
	$format = $("#disbursement1_first_payment_date").attr("data-format");
	$date = $("#disbursement1_first_payment_date").val();
	
	$payment_interval = $("#disbursement1_payment_frequency_id option:selected").html();
	$installments = $("#disbursement1_installment_count").val();
	
	// Guard: only parse dates when we have a valid date string and format (avoids "Cannot read properties of undefined (reading 'split')")
	if (!$date || !$format) return;
	
	$date_array = $date.split("-");
	$format_array = $format.split("-");
	
	if($date)
	{
		for($i = 0; $i < $format_array.length; $i++)
		{
			if($format_array[$i] == "yyyy" || $format_array[$i] == "yy")
			{
				$year = $date_array[$i];
			}
			else if($format_array[$i] == "mm")
			{
				$month = $date_array[$i];
				if($month.charAt(0) == "0")
				{
					$month = $month.charAt(1);
				}
				$month = $month - 1;
			}
			else if($format_array[$i] == "dd")
			{
				$day = $date_array[$i];
				if($day.charAt(0) == "0")
				{
					$day = $day.charAt(1);
				}
			}
		}
		$date_object = new Date ( $year, $month, $day );
		$year2 = $year; $month2 = $month; $day2 = $day; // fallback when no second payment date field
		
		$format2 = $("#disbursement1_second_payment_date").attr("data-format"); //For bi-weekly
		var $format2_array = null;
		if ($format2) $format2_array = $format2.split("-"); //For bi-weekly
	
		//Set the second date to 15 days after the first date if its empty
		if($format2 && !$("#disbursement1_second_payment_date").val())
		{
			$date_object.setDate($date_object.getDate()+15);
			$payment_day = $date_object.getDate();
			if($payment_day < 10) $payment_day = "0"+$payment_day;
			$payment_month = $date_object.getMonth()+1;
			if($payment_month < 10) $payment_month = "0"+$payment_month;
			$payment_year = $date_object.getFullYear();
			$second_date = new Array();
			for($i1 = 0; $i1 < $format2_array.length; $i1++)
			{
				if($format2_array[$i1] == "yyyy" || $format2_array[$i1] == "yy") $second_date[$i1] = $payment_year;
				else if($format2_array[$i1] == "mm") $second_date[$i1] = $payment_month;
				else if($format2_array[$i1] == "dd") $second_date[$i1] = $payment_day;
			
			}
			$second_date = $second_date.join("-");
			$("#disbursement1_second_payment_date").val($second_date).trigger("change");
		}
		$date2 = $("#disbursement1_second_payment_date").val(); //For bi-weekly
		if ($format2 && $date2) $date2_array = $date2.split("-"); //For bi-weekly
	
		if ($format2_array)
		for($i = 0; $i < $format2_array.length; $i++)
		{
			if($format2_array[$i] == "yyyy" || $format2_array[$i] == "yy")
			{
				$year2 = $date2_array[$i];
			}
			else if($format2_array[$i] == "mm")
			{
				$month2 = $date2_array[$i];
				if($month2.charAt(0) == "0")
				{
					$month2 = $month2.charAt(1);
				}
				$month2 = $month2 - 1;
			}
			else if($format2_array[$i] == "dd")
			{
				$day2 = $date2_array[$i];
				if($day2.charAt(0) == "0")
				{
					$day2 = $day2.charAt(1);
				}
			}
		}
		$payment_dates = new Array();
	
		for($i = 0; $i < $installments; $i++)
		{
			if($i%2 != 0 && $payment_interval == "bi-weekly" && $biweekly_calculation_method == "automatic")
			{
				$date_object = new Date ( $year2, $month2, $day2 );
			}
			else
			{
				$date_object = new Date ( $year, $month, $day );
			}
			if($payment_interval == "monthly")
			{
				$date_object.setMonth($date_object.getMonth()+$i);
				
				$date_object2 = new Date ( $year, $month, 1 );
				$date_object2.setMonth($date_object2.getMonth()+$i);
				
				/* check if next month jumps one more month */
				if($date_object.getMonth() > $date_object2.getMonth())
				{
					/* Adjust the next month due date; Move 1 month back and get the last day of the month */
					$date_object = new Date($date_object.getFullYear(), $date_object.getMonth(), 0);
				}
			}
			else if($payment_interval == "daily")
			{
				$date_object.setDate($date_object.getDate()+$i);
			}
			else if($payment_interval == "quarterly")
			{
				$date_object.setMonth($date_object.getMonth()+$i*3);
			}
			else if($payment_interval == "semi-annually")
			{
				$date_object.setMonth($date_object.getMonth()+$i*6);
			}
			else if($payment_interval == "annually")
			{
				$date_object.setFullYear($date_object.getFullYear()+$i);
			}
			else if($payment_interval == "bi-weekly")
			{
				if($biweekly_calculation_method == "automatic")
				{
					$date_object.setMonth($date_object.getMonth()+parseInt($i/2));
				}
				else
				{
					$date_object.setDate($date_object.getDate()+$i*14);
				}
			}
			else if($payment_interval == "weekly")
			{
				$date_object.setDate($date_object.getDate()+$i*7);
			}
			$payment_day = $date_object.getDate();
			if($payment_day < 10) $payment_day = "0"+$payment_day;
			$payment_month = $date_object.getMonth()+1;
			if($payment_month < 10) $payment_month = "0"+$payment_month;
			$payment_year = $date_object.getFullYear();
			$payment_date = new Array();
			for($i1 = 0; $i1 < $format_array.length; $i1++)
			{
				if($format_array[$i1] == "yyyy" || $format_array[$i1] == "yy") $payment_date[$i1] = $payment_year;
				else if($format_array[$i1] == "mm") $payment_date[$i1] = $payment_month;
				else if($format_array[$i1] == "dd") $payment_date[$i1] = $payment_day;
		
			}
			$payment_dates[$i] = $payment_date.join("-");
		}
	
		//Fillup dates
		$("input[name='payment_schedule1_date[]']").each(function($i){
			$(this).val($payment_dates[$i]);
		})
	}
	
	
	//Re-initialise datepicker controls for the payment schedule section
	init_datepicker();
}

function get_ps_template()
{
	//TR template to replicate all the time
	var $ps_template = "";
	if($("#giveloan_form").length)
	{
		$ps_template = "<tr class=\"ps_entry\">"+$("#payment_schedule1_entry tr:nth-child(2)").html()+"</tr>";
	}
	else 
	{
		$ps_template = "<tr class=\"ps_entry\">"+$("#payment_schedule1_entry tr:first").html()+"</tr>";
	}
	return $ps_template
}

function calculate_payment_schedule_total()
{
	var $flows = [];
	$flows.push($("#disbursement1_amount").val()*-1);
	
	if(typeof($payment_frequency) == "undefined") 
	{
		$payment_frequency = 0;
	}
	$eir_payment_frequency = 1/$payment_frequency;
	//console.log($flow_payment_frequency);
	
	//Additional Row to show the total
	$total_row = "<tr id='ps_total_row'><th class='colspan1' style='border-top: 1px solid #000;'>Total</th><td class='colspan1' style='border-top: 1px solid #000;'>&nbsp;</td><th class='colspan1' style='border-top: 1px solid #000;'>Principal</th><td id='principal_total' class='colspan1' style='border-top: 1px solid #000;'>&nbsp;</td><th class='colspan1' style='border-top: 1px solid #000;'>Interest</th><td id='interest_total' class='colspan1' style='border-top: 1px solid #000; '>&nbsp;</td><th class='colspan1' style='border-top: 1px solid #000; width: 1%; min-width: 1%;'>=</th><td id='emi_total' class='colspan1' style='border-top: 1px solid #000; width: 6%; '>&nbsp;</td></tr>";
	if(!$("#ps_total_row").length) $($total_row).appendTo($("#payment_schedule1_entry"));
	
	$principal_total = 0;
	$interest_total = 0;
	$emi_total = 0;
	var $principals = []; var $interests = [];
	$("input[name='payment_schedule1_principal[]']").each(function(){
		$principal_total = $principal_total + parseFloat($(this).val() || 0);
		$emi_total = $emi_total + parseFloat($(this).val());
		$principals.push($(this).val() || 0);
	})
	$("input[name='payment_schedule1_interest[]']").each(function(){
		$interest_total = $interest_total + parseFloat($(this).val() || 0);
		$emi_total = $emi_total + parseFloat($(this).val());
		$interests.push($(this).val() || 0);
	})
	$principal_total = Math.round($principal_total*100)/100;
	$interest_total = Math.round($interest_total*100)/100;
	$emi_total = Math.round($emi_total*100)/100;
	
	for(var $i = 0; $i < Math.max($principals.length, $interests.length); $i++)
	{
		$flows.push(parseFloat($principals[$i])+parseFloat($interests[$i]))
	}
	calculate_eir($flows, $eir_payment_frequency);
	if($principal_total) $("#principal_total").html($principal_total);
	if($interest_total) $("#interest_total").html($interest_total);
	if($emi_total) $("#emi_total").html($emi_total);
}

function calculate_cash_payment()
{
	if($("#disbursement1_book_id1").children("option:selected").html() == "Cash Book")
	{
		$("#disbursement1_book_amount1").val(parseInt($("#disbursement1_amount").val()) - parseInt($("#disbursement1_book_amount").val()))
	}
	else
	{
		$("#disbursement1_book_amount").val($("#disbursement1_amount").val());
		$("#disbursement1_book_amount1").val("0");
	}
}

function calculate_emi_total()
{
	//Per installment total
	$(".emivalue").each(function(){
		$emi_value = 0;
		$emi_principal = Math.round($(this).parents("tr").find("input[name='payment_schedule1_principal[]']").val()*100)/100;
		$emi_interest = Math.round($(this).parents("tr").find("input[name='payment_schedule1_interest[]']").val()*100)/100;
		
		$emi_value = Math.round(($emi_principal+$emi_interest)*100)/100;
		$(this).html($emi_value);
	})
}

function calculate_repayment_total()
{
	
	$permit_fee = 0;
	$amount = 0;
	$permit_fee = Math.round((parseFloat($('#legal_fee').val()||0) + parseFloat($('#acceptance_fee').val()||0) + parseFloat($('#contract_variation_fee').val()||0) + parseFloat($('#cheque_dishonoured_fee').val()||0) + parseFloat($('#termination_fee').val()||0) + parseFloat($('#renewal_fee').val()||0) + parseFloat($('#late_fee').val()||0))*100)/100||0;
	
	$amount = Math.round(($permit_fee + parseFloat($('#principal').val()||0) + parseFloat($('#interest').val()||0) + parseFloat($('#late_interest').val()||0))*100)/100||0;
	
	//if($permit_fee) $("#permit_fee").val($permit_fee);
	//if($amount) $("#amount").val($amount);
	$("#permit_fee").val($permit_fee);
	$("#amount").val($amount);
}

function calculate_demand_letter_total()
{
	$amount = 0;
	$amount = Math.round((parseFloat($('#principal').val()||0) + parseFloat($('#interest').val()||0) + parseFloat($('#late_fee').val()||0) + parseFloat($('#other_permit_fee').val()||0) + parseFloat($('#late_interest').val()||0))*100)/100||0;
	
	$("#amount").val($amount);
}

$(function(){
	
	$("#payment_schedule1_entry input[name='payment_schedule1_date[]'], #payment_schedule1_entry input[name='payment_schedule1_principal[]'], #payment_schedule1_entry input[name='payment_schedule1_interest[]']").removeAttr("id").datepicker("destroy").datepicker({dateFormat: $("input[name='payment_schedule1_date[]']").first().attr('data-format'), changeMonth: true, changeYear: true});
	
	/*Trial Balance JS*/
	var css_class;
	$("#trial_balance_report tbody tr").not(".summation").each(function(){
		$this = $(this)
		css_class = $this.find(".ledger_type a").html()
		if(css_class)
		{
			$this.addClass(css_class);
			if($this.find(".ledger").html() != '')
			{
				$this.find(".ledger_type").html('');
				$this.toggle();
			}
		}
	})
	if(css_class)
	{
		$(css_class).not(':first').hide();
	}
	
	$("#trial_balance_report .ledger_type a").click(function(){
		value = $(this).html();
		$(this).parents("td").next().append(" <span class='loader' style='opacity: 0.5;'>Loading...</span>");
		$("."+value).not(":first").toggle(function(){
			$(".loader").remove();
		});
		
		return false;
	})

	$("#trial_balance_report tr:last").addClass("summation");
	/*Trial Balance JS*/
	
	/*Custom Loan Application Form JS*/
	$("#borrower1_entry .uid_search, #borrower2_entry .uid_search, #surety1_entry .uid_search, #surety2_entry .uid_search").click(function(){
		$uid_input = $(this).siblings(".control_grid").find("input[type=text]");
		$id = $uid_input.attr('id')
		$uid = $uid_input.val();
		$group = $id.split("_", '1');
		
		inject_borrower_details($uid, $group);
	})
	$("#giveloan_form .inline_uid_search").click(function(){
		var $group = $(this).attr("data-link");
		var $uid = $("#"+$group+"_uid").val();
		
		inject_borrower_details($uid, $group);
	})
	$("#giveloan_form .inline_po_search").click(function(){
		var $group = $(this).attr("data-link");
		var $po = $("#"+$group+"_pincode").val();
		var $uid = $("#"+$group.replace(/_business+$/,'')+"_uid").val(); /*modified by Ryan to remove business suffix when clicking business PO Search. Date: 2015-12-16*/
		inject_borrower_address($po, $group, $uid);
	})
	$("#giveloan_form .inline_phone_search").click(function(){
		var $group = $(this).attr("data-link");
		var $po = $("#"+$group).val();
		if($po==''){
			return false;
		}
		
		search_borrowers_with_mobile($po);
	})
	$("#giveloan_form #uid_search").change(function(){
		$("#api_uid").val($("#uid_search").val());
	});
	$("#giveloan_form #uid_search, #giveloan_form #borrower1_uid").keyup(function(){
		var $uid = $(this).val();
		var $this = $(this);
		$("#giveloan_form #uid_search, #giveloan_form #borrower1_uid, #api_uid").not($this).val($uid);
	});
	$("#giveloan_form #uid_search, #giveloan_form #borrower1_uid").focusout(function(){
		var $uid = $(this).val();
		var $this = $(this);
		$("#giveloan_form #uid_search, #giveloan_form #borrower1_uid, #api_uid").not($this).val($uid);
	});
	
	//borrower search from giveloan form
	var cb_search_field = '';
	$("#giveloan_form #uid_search_button").click(function(){
		$("#giveloan_form #uid_search_button").addClass("pulsating");
		// console.log($(this).attr('class'), $(this), 'test'); return;
		
		/* search for CB if MLCB dropdown selected is a CB */
		var $enable_mlcb_integration = <?php echo $enable_mlcb_integration; ?>;
		if($enable_mlcb_integration && $(".giveloan3 #disbursement1_mlcb_application_id").data('borrower_type') == 'CB') {
			cb_search_field = 'incorporation_number';
			inject_corporate_borrower_details($("#corporate_borrower1_incorporation_number").val(), "corporate_borrower1");
			if($('#borrower_switch > a.active').text() != 'Corp Borr')
				$('#borrower_switch a:last').trigger('click'); //activate Corp Borr Tab
		}
		else {
			inject_borrower_details($("#uid_search").val(), "borrower1");
			if($('#borrower_switch > a.active').text() != 'B1')
				$('#borrower_switch a:first').trigger('click'); //activate B1 Tab
		}
		
	});
	//borrwer search from Oapp form
	$(".oapp_form .uid_search_button").click(function(){
		console.log($(this).attr('class'), $(this)); return;
		inject_borrower_details($("#borrower1_uid").val(), "borrower1");
		return false;
	});
	function inject_borrower_details($uid, $group)
	{
		console.log("Inject borrower details");
		$(".blacklisted_message").remove();
		$(".message_error:empty").remove();

		if($group == "corporate_borrower1")
		{
			inject_corporate_borrower_details($uid, "corporate_borrower1");
			return;
		}

		var $ignore_annual_income = <?php echo $do_not_load_annual_income_on_disbursement_form; ?>;
		var $enable_mlcb_integration = <?php echo $enable_mlcb_integration; ?>;
		$.get(site_url("borrower/get_details/")+$uid+"/"+$group, function(data){
			$("#giveloan_form #uid_search_button").removeClass("pulsating");
			if(data)
			{
				console.log(data);
				for(var property in data)
				{
					if($ignore_annual_income && property == "annual_income")
						continue;
					
					//(2016-03-02)Ryan: only apply this code to disabled dropdowns in B1
					if($enable_mlcb_integration && $group == "borrower1" && ['identification_type_id','country_id','property_ownership'].indexOf(property)>=0)
					{
						//change dropdown value if data[property] has a value
						if(data[property])
						{
							$("#"+$group+"_"+property).val(data[property]);
							$("#"+$group+"_"+property+"_hidden").val(data[property]);
							continue;
						}
					}
					
					$("#"+$group+"_"+property).val(data[property]);
					if(property == "image")
					{
						$("#"+$group+"_thumbs").attr("src", base_url() + "files/borrower_images/" + data[property]).show();


					}
					if(property == "image" && $group == "borrower1")
					{
						$("#borrower1_image_tag").attr("src", base_url() + "files/borrower_images/" + data[property]).show();
						//$("#borrower1_thumbs").attr("src", base_url() + "files/borrower_images/" + data[property]).show();
					}
				}
				$("#borrower1_hand_phone").val("");
				$("#borrower1_home_phone").val("");
				$("#borrower1_work_phone").val("");
				$("#borrower1_sms_phone").val("");
				
				if(data.blacklisted == "1")
				{
					if(!$(".message_error").length)
						$("#session_message").prepend("<ul class=\"message_error\"><li class=\"blacklisted_message\">Customer "+$uid+" is blacklisted</li></ul>");
					else
						$(".message_error").append("<li class=\"blacklisted_message\">Customer "+$uid+" is blacklisted</li>");
						
				}
				if(data.rejected == "1")
				{
					if(!$(".message_error").length)
						$("#session_message").prepend("<ul class=\"message_error\"><li class=\"blacklisted_message\">Customer "+$uid+" is rejected - "+data.rejected_reason+"</li></ul>");
					else
						$(".message_error").append("<li class=\"blacklisted_message\">Customer "+$uid+" is rejected - "+data.rejected_reason+"</li>");
				}
			}
			else
			{
				$("#"+$group+"_name").val("");
				$("#"+$group+"_identification_type_id").val("");
				$("#"+$group+"_dob").val("");
				$("#"+$group+"_country_id").val("");
				//$("#"+$group+"_blacklisted").val("");
				$("#"+$group+"_address1").val("");
				$("#"+$group+"_address2").val("");
				$("#"+$group+"_blk").val("");
				$("#"+$group+"_level").val("");
				$("#"+$group+"_unit").val("");
				$("#"+$group+"_street").val("");
				$("#"+$group+"_building").val("");
				$("#"+$group+"_pincode").val("");
				$("#"+$group+"_hand_phone").val("");
				$("#"+$group+"_home_phone").val("");
				$("#"+$group+"_work_phone").val("");
				$("#"+$group+"_sms_phone").val("");
				$("#"+$group+"_email").val("");
				$("#"+$group+"_alternate_email").val("");
				if(!$ignore_annual_income) $("#"+$group+"_annual_income").val("");
				$("#"+$group+"_address1").val("");
				$("#"+$group+"_company").val("");
				$("#"+$group+"_designation").val("");
				$("#"+$group+"_image").val("");
				$("#"+$group+"_thumbs").attr("src", "").hide();
				
				//borrower1 webcam image shot
				$("#"+$group+"_image_tag").attr("src", "").hide();
				$("#"+$group+"_thumb").attr("src", "");
			}
			//$("#interest, input[name=interest]").val(data.interest);
			//$("#late_fee, input[name=late_fee]").val(data.late_fee);
			//$("#late_interest, input[name=late_interest]").val(data.late_interest);
		}, "json");
	}

	function inject_borrower_address($po, $group, $uid)
	{
		console.log("Inject borrower details");
		$.get(site_url("borrower/get_address/")+$po+"/"+$uid, function(data){
			if(data)
			{
				//console.log("#"+$group+"_address1");
				/* modified by Ryan 
				   date: 2015-12-16
				*/
				if($group.indexOf('_business') > -1) //fill in for business address
				{
					$group = $group.replace(/_business+$/,'');
					$("#"+$group+"_address2").val(data.address);
				}
				else
				{
					$("#"+$group+"_address1").val(data.address);
					
					//(2016-03-08)Ryan: autopopulate for "country of address" field
					if(data.country_id)
					{
						$('#borrower1_country_address_id').val(data.country_id);
					}
				}
				
				if(data.alert)
				{
					alert(data.alert);
				}
			}
		}, "json");
	}
	
	function search_borrowers_with_mobile($po, $group, $uid)
	{
		console.log("Inject borrower details");
		$.get(site_url("borrower/search_borrowers_with_mobile/")+$po, function(data){
			if(data)
			{
				
				if(data.alert)
				{
					alert(data.alert);
				}
			}
		}, "json");
	}
	
	$("#corporate_borrower1_entry .uid_search").click(function(){
		$uid_input = $(this).siblings(".control_grid").find("input[type=text]");
		//$id = $uid_input.attr('id')
		$uid = $uid_input.val();
		inject_corporate_borrower_details($uid, "corporate_borrower1");
	})

	/* sarmila start modified for fix QV: Photos of Business Loans */
	function checkImageExists(imageUrl, callBack) 
	{
		var imageData = new Image();
		imageData.onload = function() 
		{
			callBack(true);
		};
		imageData.onerror = function() 
		{
			callBack(false);
		};
		imageData.src = imageUrl;
	}
	/* sarmila end modified for fix QV: Photos of Business Loans */

	function inject_corporate_borrower_details($uid, $group)
	{
		$(".blacklisted_message").remove();
		$(".message_error:empty").remove();
		
		var request = {};
		if(cb_search_field.length > 0) {
			request = {search_field : cb_search_field};
			cb_search_field = '';
		}
		
		//Ajax request
		$.get(site_url("corporate_borrower/get_details/")+$uid+"/corporate_borrower1", request, function(data){
			$("#giveloan_form #uid_search_button").removeClass("pulsating");
			if(data)
			{
				// console.log( data );
				// $("#corporate_borrower1_company_name").val(data.company_name);
				$("#corporate_borrower1_contact_person").val(data.contact_person);
				// $("#corporate_borrower1_incorporation_number").val(data.incorporation_number);
				$("#corporate_borrower1_incorporation_date").val(data.incorporation_date);
				$("#corporate_borrower1_incorporation_address").val(data.incorporation_address);
				// $("#corporate_borrower1_country_address_id").val(data.country_id);
				$("#corporate_borrower1_designation").val(data.designation);

				// $("#corporate_borrower1_annual_income").val(data.annual_income);
				$("#corporate_borrower1_pincode").val(data.pincode);
				$("#corporate_borrower1_identification_type_id").val(data.identification_type_id);
				$("#corporate_borrower1_hand_phone").val(data.hand_phone);
				$("#corporate_borrower1_work_phone").val(data.work_phone);
				$("#corporate_borrower1_country_id").val(data.country_id);
				
				$("#corporate_borrower1_uid").val(data.uid);

				/* sarmila start modified for fix QV: Photos of Business Loans */
				var imageFile = base_url() + "files/borrower_images/" + data.image;
	toDataURL(
  base_url() + "files/borrower_images/" + data.cr_image,
  function(dataUrl) {
    console.log('RESULT:', dataUrl);

    checkImageExists(imageFile, function(existsImage) 
							{
								if(existsImage == true) 
								{
									$("#corporate_borrower1_thumbs").attr("src", dataUrl).show();
									$("#corporate_borrower1_image").val(dataUrl.substr(23));
								}
								else
								{
									$("#corporate_borrower1_thumbs").attr("src", '').hide();
								}
							});
  }
)
				
				/* sarmila end modified for fix QV: Photos of Business Loans */
			}
			else
			{
				// $("#corporate_borrower1_company_name").val("");
				$("#corporate_borrower1_contact_person").val("");
				// $("#corporate_borrower1_incorporation_number").val("");
				$("#corporate_borrower1_incorporation_date").val("");
				$("#corporate_borrower1_incorporation_address").val("");
				// $("#corporate_borrower1_country_address_id").val("");
				$("#corporate_borrower1_designation").val("");

				// $("#corporate_borrower1_annual_income").val("");
				$("#corporate_borrower1_pincode").val("");
				$("#corporate_borrower1_identification_type_id").val("");
				$("#corporate_borrower1_hand_phone").val("");
				$("#corporate_borrower1_work_phone").val("");
				$("#corporate_borrower1_country_id").val("");
			}
		}, "json")
	}

	$(".giveloan3 #disbursement1_mlcb_application_id").change(function(){
		var mlcb_application_id = $(this).val();
		$("select[name=disbursement1_mlcb_application_id]").val(mlcb_application_id);

		$.get(site_url("mlcb_application/get_uids_from_ma/")+mlcb_application_id, function(data){
			//inject_borrower_details(data.uid, "borrower1");
			//$('#disbursement_form').find("input[type=text], textarea, select").val("");
			var surety_label = "surety1";

			if(data.a2_Olb == "J")
				inject_borrower_details(data.a2_uid, "borrower2");
			else if(data.a2_Olb == "G")
			{
				inject_borrower_details(data.a2_uid, surety_label);
				surety_label = "surety2";
			}

			if(data.a3_Olb == "J")
			{
				inject_borrower_details(data.a3_uid, "borrower2");
			}
			else if(data.a2_Olb == "G")
			{
				inject_borrower_details(data.a2_uid, surety_label);
			}

			inject_mlcb_applications_details(mlcb_application_id);
			//inject_borrower_giro_details(mlcb_application_id);



			

<?php if(!get_option('disable_lock_annual_income')) { ?>
			$('#borrower1_annual_income').prop('readonly', true);
			$('#borrower2_annual_income').prop('readonly', true);

			$('#surety1_annual_income').prop('readonly', true);
			$('#surety2_annual_income').prop('readonly', true);
			$('#surety3_annual_income').prop('readonly', true);
			$('#surety4_annual_income').prop('readonly', true);
			$('#corporate_borrower1_annual_income').prop('readonly', true);
<?php } ?>

		}, "json");
	});

	function inject_mlcb_applications_details(mlcb_application_id)
	{
		console.log("Inject mlcb application details");
		var $ignore_annual_income = <?php echo $do_not_load_annual_income_on_disbursement_form; ?>;
		$.get(site_url("mlcb_application/get_details/")+mlcb_application_id, function(data){
			if(data)
			{
				console.log(data);
				$("#disbursement1_amount, #disbursement1_book_amount").val(data.amount).change();
				$("#application1_loan_purpose_id").val(data.loan_purpose_id); $("#application1_loan_purpose_id_hidden").val(data.loan_purpose_id);
				$("#application1_loan_type_id").val(data.loan_type_id); $("#application1_loan_type_id_hidden").val(data.loan_type_id);
				$("#LonPro").val(data.LonPro);
				$("#borrower1_bank_account_number").val(data.bank_account_number);
                                 if(data.LonPro=='C'){
					$('.acra_div').show();
				}else{
					$('.acra_div').hide();
				}					
				var $surety_counter = 1;

				if(data.a2_uid && data.a2_Obl == 'J')
				{
					$applicant_tab = "borrower2";
					$("#"+$applicant_tab+"_country_id").val(data.a2_country_id); 
					$("#"+$applicant_tab+"_country_id_hidden").val(data.a2_country_id);
					$("#"+$applicant_tab+"_identification_type_id").val(data.a2_identification_type_id); 
					$("#"+$applicant_tab+"_identification_type_id_hidden").val(data.a2_identification_type_id);
					//if(!$ignore_annual_income)
						$("#"+$applicant_tab+"_annual_income").val(data.a2_annual_income);
					$("#"+$applicant_tab+"_name").val(data.a2_name);
					$("#"+$applicant_tab+"_property_ownership").val(data.a2_property_ownership); 
					$("#"+$applicant_tab+"_property_ownership_hidden").val(data.a2_property_ownership);
					$("#"+$applicant_tab+"_uid, #uid_search, #api_uid").val(data.a2_uid);
					$("#"+$applicant_tab+"_monthly_income").val(data.a2_monthly_income);
					$("#"+$applicant_tab+"_past_6m_income").val(data.a2_past_6m_income);
					//$("#"+$applicant_tab+"_gender").val(data.gender);
					//$("#"+$applicant_tab+"_country_address_id").val(data.a2_AddCty_id);
					//$("#"+$applicant_tab+"_ethnic_group_id").val(data.a2_ethnic_group_id);
					//$("#"+$applicant_tab+"_specialisation_code").val(data.a2_specialisation_code);
					//$("#"+$applicant_tab+"_position_code").val(data.a2_position_code);
					//$("#"+$applicant_tab+"_company").val(data.a2_company);
					//4.8 start
						$("#"+$applicant_tab+"_company").val(data.a2_company);
						$("#"+$applicant_tab+"_ethnic_group_id").val(data.a2_ethnic_group_id);
						$("#"+$applicant_tab+"_specialisation_code").val(data.a2_specialisations_code);
						if(data.a2_specialisations_code=='OTHERS'){
							$("#"+$applicant_tab+"_other_specialisation").parent().show();
						}else{
							$("#"+$applicant_tab+"_other_specialisation").parent().hide();
						}
						$("#"+$applicant_tab+"_position_code").val(data.a2_position_code);
						if(data.a2_position_code=='OTHERS'){
							$("#"+$applicant_tab+"_designation").parent().show();
						}else{
							$("#"+$applicant_tab+"_designation").parent().hide();
						}
						
						$("#"+$applicant_tab+"_company").val(data.a2_CurEmp);
						$("#"+$applicant_tab+"_ProTyp").val(data.a2_ProTyp);
						$("#"+$applicant_tab+"_acra_pos_id").val(data.a2_ACRAPos_id);// may be need to remove this
						//$("#"+$applicant_tab+"_blk").val(data.a2_ACRAPos);
						$("#"+$applicant_tab+"_blk").val(data.a2_AddBlk);
						$("#"+$applicant_tab+"_unit").val(data.a2_AddUnt);
						$("#"+$applicant_tab+"_street").val(data.a2_AddStr);
						$("#"+$applicant_tab+"_building").val(data.a2_AddBld);

						/* sarmila start modified for QV: Unit Number Auto Pop */
						$("#"+$applicant_tab+"_address1").val(data.a2_AddFul);
						var mail_section = '';
						if(data.a2_AddBlk)
						{
							mail_section += 'BLK ';
							mail_section += data.a2_AddBlk;
						}
						if(data.a2_AddStr)
						{
							mail_section += ' ';
							mail_section += data.a2_AddStr;
						}
						if(data.a2_AddUnt)
						{
							mail_section += ' ';
							mail_section +="#";
							mail_section += data.a2_AddUnt;
						}
						if(data.a2_AddBld)
						{
							mail_section += ' ';
							mail_section += data.a2_AddBld;
						}
						if(data.a2_country)
						{
							mail_section += ' ';
							if(data.a2_country='Singapore') 
							{
								mail_section += 'SINGAPORE';
							}
							else
							{
								mail_section += data.a2_country;
							}
						}
						if(data.a2_AddPos)
						{
							mail_section += ' ';
							mail_section += data.a2_AddPos;
						}
						$("#"+$applicant_tab+"_address1").val(mail_section);
						/* sarmila end modified for QV: Unit Number Auto Pop */

						/* sarmila modified start for QV: Customer Photo  */
						if(data.a2_image)
						{
							var imageFile = base_url() + "files/borrower_images/" + data.a2_image;
							
							checkImageExists(imageFile, function(existsImage) 
							{
								if(existsImage == true) 
								{
									
									$("#"+$applicant_tab+"_thumbs").attr("src", base_url() + "files/borrower_images/" + data.a2_image).show();

								}
								else
								{
									$("#"+$applicant_tab+"_thumbs").attr("src", '').hide();

								}
							});
						}
						/* sarmila modified  end for QV: Customer Photo  */

						$("#"+$applicant_tab+"_ConCtyCode").val(data.a2_ConCtyCode);
						$("#"+$applicant_tab+"_hand_phone").val(data.a2_ConNo);
						$("#"+$applicant_tab+"_business_type_id").val(data.a2_business_type_id);
						$("#"+$applicant_tab+"_LonCon").val(data.a2_LonCon);//need to convert to id
						$("#"+$applicant_tab+"_pincode").val(data.a2_AddPos);
						$("#"+$applicant_tab+"_country_address_id").val(data.a2_AddCty_id);
						$("#"+$applicant_tab+"_gender").val(data.a2_Gen);
						$("#"+$applicant_tab+"_dob").val(data.a2_BthDat);
					//4.8 end
						//addition on 2-dec-2018
						var b_number=$applicant_tab+'_';
						$('#'+b_number+"nok_name").val(data.a2_nok_name);
						$('#'+b_number+"other_specialisation").val(data.other_specialisation);
						$('#'+b_number+"designation").val(data.designation);
						$('#'+b_number+"nok_contact").val(data.a2_nok_contact);
						$('#'+b_number+"nok_relation").val(data.a2_nok_relation);
						$('#'+b_number+"borrower_remarks").val(data.a2_borrower_remarks);
						$('#'+b_number+"remarks").val(data.a2_remarks);
						
						$('#'+b_number+"giro_bank").val(data.a2_giro_bank);
						$('#'+b_number+"giro_bank_id").val(data.a2_giro_bank_id);
						$('#'+b_number+"giro_branch").val(data.a2_giro_branch);
						$('#'+b_number+"giro_account_number").val(data.a2_giro_account_number);
						$('#'+b_number+"giro_approval_date").val(data.a2_giro_approval_date);
						$('#'+b_number+"dda_number").val(data.a2_dda_number);
						
						$('#'+b_number+"work_phone").val(data.a2_work_phone);
						$('#'+b_number+"home_phone").val(data.a2_home_phone);
						$('#'+b_number+"hand_phone").val(data.a2_hand_phone);
						$('#'+b_number+"sms_phone").val(data.a2_sms_phone);
						$('#'+b_number+"email").val(data.a2_email);
						$('#'+b_number+"address2").val(data.a2_address2);


					
				}
				else if(data.a2_uid && data.a2_Obl == 'G')
				{
					$applicant_tab = "surety"+$surety_counter;
					$("#"+$applicant_tab+"_country_id").val(data.a2_country_id); 
					$("#"+$applicant_tab+"_country_id_hidden").val(data.a2_country_id);
					$("#"+$applicant_tab+"_identification_type_id").val(data.a2_identification_type_id); 
					$("#"+$applicant_tab+"_identification_type_id_hidden").val(data.a2_identification_type_id);
					//if(!$ignore_annual_income)
						$("#"+$applicant_tab+"_annual_income").val(data.a2_annual_income);
					$("#"+$applicant_tab+"_name").val(data.a2_name);
					$("#"+$applicant_tab+"_property_ownership").val(data.a2_property_ownership); 
					$("#"+$applicant_tab+"_property_ownership_hidden").val(data.a2_property_ownership);
					$("#"+$applicant_tab+"_uid").val(data.a2_uid);
					$("#"+$applicant_tab+"_monthly_income").val(data.a2_monthly_income);
					$("#"+$applicant_tab+"_past_6m_income").val(data.a2_past_6m_income);
					//$("#"+$applicant_tab+"_gender").val(data.gender);
					//$("#"+$applicant_tab+"_country_address_id").val(data.a2_AddCty_id);
					//$("#"+$applicant_tab+"_ethnic_group_id").val(data.a2_ethnic_group_id);
					//$("#"+$applicant_tab+"_specialisation_code").val(data.a2_specialisation_code);
					//$("#"+$applicant_tab+"_position_code").val(data.a2_position_code);
					//$("#"+$applicant_tab+"_company").val(data.a2_company);

					//4.8 start
						$("#"+$applicant_tab+"_company").val(data.a2_company);
						$("#"+$applicant_tab+"_ethnic_group_id").val(data.a2_ethnic_group_id);
						$("#"+$applicant_tab+"_specialisation_code").val(data.a2_specialisations_code);
						if(data.a2_specialisations_code=='OTHERS'){
							$("#"+$applicant_tab+"_other_specialisation").parent().show();
						}else{
							$("#"+$applicant_tab+"_other_specialisation").parent().hide();
						}
						
						$("#"+$applicant_tab+"_position_code").val(data.a2_position_code);
						if(data.a2_position_code=='OTHERS'){
							$("#"+$applicant_tab+"_designation").parent().show();
						}else{
							$("#"+$applicant_tab+"_designation").parent().hide();
						}
						
						$("#"+$applicant_tab+"_company").val(data.a2_CurEmp);
						$("#"+$applicant_tab+"_ProTyp").val(data.a2_ProTyp);
						$("#"+$applicant_tab+"_acra_pos_id").val(data.a2_ACRAPos_id);// may be need to remove this
						$("#"+$applicant_tab+"_blk").val(data.a2_ACRAPos);
						$("#"+$applicant_tab+"_blk").val(data.a2_AddBlk);
						$("#"+$applicant_tab+"_unit").val(data.a2_AddUnt);
						$("#"+$applicant_tab+"_street").val(data.a2_AddStr);
						$("#"+$applicant_tab+"_building").val(data.a2_AddBld);
						

						/* sarmila start modified for QV: Unit Number Auto Pop */
						$("#"+$applicant_tab+"_address1").val(data.a2_AddFul);
						var mail_section = '';
						if(data.a2_AddBlk)
						{
							mail_section += 'BLK ';
							mail_section += data.a2_AddBlk;
						}
						if(data.a2_AddStr)
						{
							mail_section += ' ';
							mail_section += data.a2_AddStr;
						}
						if(data.a2_AddUnt)
						{
							mail_section += ' ';
							mail_section +="#";
							mail_section += data.a2_AddUnt;
						}
						if(data.a2_AddBld  )
						{
							mail_section += ' ';
							mail_section += data.a2_AddBld;
						}
						if(data.a2_country)
						{
							mail_section += ' ';
							if(data.a2_country='Singapore') 
							{
								mail_section += 'SINGAPORE';
							}
							else
							{
								mail_section += data.a2_country;
							}

						}
						if(data.a2_AddPos)
						{
							mail_section += ' ';
							mail_section += data.a2_AddPos;
						}
						$("#"+$applicant_tab+"_address1").val(mail_section);
						/* sarmila end modified for QV: Unit Number Auto Pop */
						/* sarmila modified start for QV: Customer Photo  */
						if(data.a2_image)
						{
							var imageFile = base_url() + "files/borrower_images/" + data.a2_image;
							checkImageExists(imageFile, function(existsImage) 
							{
								if(existsImage == true) 
								{
									$("#"+$applicant_tab+"_thumbs").attr("src", base_url() + "files/borrower_images/" + data.a2_image).show();
								}
								else
								{
									$("#"+$applicant_tab+"_thumbs").attr("src", '').hide();

								}
							});
						}
						/* sarmila modified  end for QV: Customer Photo  */

						$("#"+$applicant_tab+"_ConCtyCode").val(data.a2_ConCtyCode);
						
						$("#"+$applicant_tab+"_business_type_id").val(data.a2_business_type_id);
						$("#"+$applicant_tab+"_LonCon").val(data.a2_LonCon);//need to convert to id
						$("#"+$applicant_tab+"_pincode").val(data.a2_AddPos);
						$("#"+$applicant_tab+"_country_address_id").val(data.a2_AddCty_id);
						$("#"+$applicant_tab+"_gender").val(data.a2_Gen);
						$("#"+$applicant_tab+"_dob").val(data.a2_BthDat);
					//4.8 end
						//addition on 2-dec-2018
						var b_number=$applicant_tab+'_';
						$('#'+b_number+"other_specialisation").val(data.other_specialisation);
						$('#'+b_number+"designation").val(data.designation);
						$('#'+b_number+"nok_name").val(data.a2_nok_name);
						$('#'+b_number+"nok_contact").val(data.a2_nok_contact);
						$('#'+b_number+"nok_relation").val(data.a2_nok_relation);
						$('#'+b_number+"borrower_remarks").val(data.a2_borrower_remarks);
						$('#'+b_number+"remarks").val(data.a2_remarks);
						
						$('#'+b_number+"giro_bank").val(data.a2_giro_bank);
						$('#'+b_number+"giro_bank_id").val(data.a2_giro_bank_id);
						$('#'+b_number+"giro_branch").val(data.a2_giro_branch);
						$('#'+b_number+"giro_account_number").val(data.a2_giro_account_number);
						$('#'+b_number+"giro_approval_date").val(data.a2_giro_approval_date);
						$('#'+b_number+"dda_number").val(data.a2_dda_number);
					
						$('#'+b_number+"work_phone").val(data.a2_work_phone);
						$('#'+b_number+"home_phone").val(data.a2_home_phone);
						$('#'+b_number+"hand_phone").val(data.a2_hand_phone);
						$('#'+b_number+"sms_phone").val(data.a2_sms_phone);
						$('#'+b_number+"email").val(data.a2_email);
						$('#'+b_number+"address2").val(data.a2_address2);
						

						$("#"+$applicant_tab+"_hand_phone").val(data.a2_ConNo);
						console.log($applicant_tab);
						console.log(data.a2_ConNo);
						$surety_counter++;
				}

				if(data.a3_uid && data.a3_Obl == 'G')
				{
					$applicant_tab = "surety"+$surety_counter;
					$("#"+$applicant_tab+"_country_id").val(data.a3_country_id); 
					$("#"+$applicant_tab+"_country_id_hidden").val(data.a3_country_id);
					$("#"+$applicant_tab+"_identification_type_id").val(data.a3_identification_type_id); 
					$("#"+$applicant_tab+"_identification_type_id_hidden").val(data.a3_identification_type_id);
					//if(!$ignore_annual_income)
						$("#"+$applicant_tab+"_annual_income").val(data.a3_annual_income);
					$("#"+$applicant_tab+"_name").val(data.a3_name);
					$("#"+$applicant_tab+"_property_ownership").val(data.a3_property_ownership); 
					$("#"+$applicant_tab+"_property_ownership_hidden").val(data.a3_property_ownership);
					$("#"+$applicant_tab+"_uid").val(data.a3_uid);
					$("#"+$applicant_tab+"_monthly_income").val(data.a3_monthly_income);
					$("#"+$applicant_tab+"_past_6m_income").val(data.a3_past_6m_income);
					//$("#"+$applicant_tab+"_gender").val(data.gender);
					//$("#"+$applicant_tab+"_country_address_id").val(data.a3_AddCty_id);
					//$("#"+$applicant_tab+"_ethnic_group_id").val(data.a3_ethnic_group_id);
					//$("#"+$applicant_tab+"_specialisation_code").val(data.a3_specialisation_code);
					//$("#"+$applicant_tab+"_position_code").val(data.a3_position_code);
					//$("#"+$applicant_tab+"_company").val(data.a3_company);
					//4.8 start
						$("#"+$applicant_tab+"_company").val(data.a3_company);
						$("#"+$applicant_tab+"_ethnic_group_id").val(data.a3_ethnic_group_id);
						$("#"+$applicant_tab+"_specialisation_code").val(data.a3_specialisations_code);
						if(data.a3_specialisations_code=='OTHERS'){
							$("#"+$applicant_tab+"_other_specialisation").parent().show();
						}else{
							$("#"+$applicant_tab+"_other_specialisation").parent().hide();
						}
						
						$("#"+$applicant_tab+"_position_code").val(data.a3_position_code);
						if(data.a3_position_code=='OTHERS'){
							$("#"+$applicant_tab+"_designation").parent().show();
						}else{
							$("#"+$applicant_tab+"_designation").parent().hide();
						}
						
						$("#"+$applicant_tab+"_company").val(data.a3_CurEmp);
						$("#"+$applicant_tab+"_ProTyp").val(data.a3_ProTyp);
						$("#"+$applicant_tab+"_acra_pos_id").val(data.a3_ACRAPos_id);// may be need to remove this
						$("#"+$applicant_tab+"_blk").val(data.a3_ACRAPos);
						$("#"+$applicant_tab+"_blk").val(data.a3_AddBlk);
						$("#"+$applicant_tab+"_unit").val(data.a3_AddUnt);
						$("#"+$applicant_tab+"_street").val(data.a3_AddStr);
						$("#"+$applicant_tab+"_building").val(data.a3_AddBld);
						

						/* sarmila start modified for QV: Unit Number Auto Pop */
						$("#"+$applicant_tab+"_address1").val(data.a3_AddFul);
						var mail_section = '';
						if(data.a3_AddBlk)
						{
							mail_section += 'BLK ';
							mail_section += data.a3_AddBlk;
						}
						if(data.a3_AddStr)
						{
							mail_section += ' ';
							mail_section += data.a3_AddStr;
						}
						if(data.a3_AddUnt)
						{
							mail_section += ' ';
							mail_section +="#";
							mail_section += data.a3_AddUnt;
						}
						if(data.a3_AddBld  )
						{
							mail_section += ' ';
							mail_section += data.a3_AddBld;
						}
						if(data.a3_country)
						{
							mail_section += ' ';
							if(data.a3_country='Singapore') 
							{
								mail_section += 'SINGAPORE';
							}
							else
							{
								mail_section += data.a3_country;
							}
						}
						if(data.a3_AddPos)
						{
							mail_section += ' ';
							mail_section += data.a3_AddPos;
						}
						$("#"+$applicant_tab+"_address1").val(mail_section);
						/* sarmila end modified for QV: Unit Number Auto Pop */

						/* sarmila modified start for QV: Customer Photo  */
						if(data.a3_image)
						{
							var imageFile = base_url() + "files/borrower_images/" + data.a3_image;
							checkImageExists(imageFile, function(existsImage) 
							{
								if(existsImage == true) 
								{
									$("#"+$applicant_tab+"_thumbs").attr("src", base_url() + "files/borrower_images/" + data.a3_image).show();
								}
								else
								{
									$("#"+$applicant_tab+"_thumbs").attr("src", '').hide();

								}
							});
						}
						/* sarmila modified  end for QV: Customer Photo  */

						$("#"+$applicant_tab+"_ConCtyCode").val(data.a3_ConCtyCode);
						$("#"+$applicant_tab+"_hand_phone").val(data.a3_ConNo);
						$("#"+$applicant_tab+"_business_type_id").val(data.a3_business_type_id);
						$("#"+$applicant_tab+"_LonCon").val(data.a3_LonCon);//need to convert to id
						$("#"+$applicant_tab+"_pincode").val(data.a3_AddPos);
						$("#"+$applicant_tab+"_country_address_id").val(data.a3_AddCty_id);
						$("#"+$applicant_tab+"_gender").val(data.a3_Gen);
						$("#"+$applicant_tab+"_dob").val(data.a3_BthDat);
					//4.8 end
						//addition on 2-dec-2018
						var b_number=$applicant_tab+'_';
						$('#'+b_number+"other_specialisation").val(data.other_specialisation);
						$('#'+b_number+"designation").val(data.designation);
						$('#'+b_number+"nok_name").val(data.a2_nok_name);
						$('#'+b_number+"nok_contact").val(data.a2_nok_contact);
						$('#'+b_number+"nok_relation").val(data.a2_nok_relation);
						$('#'+b_number+"borrower_remarks").val(data.a2_borrower_remarks);
						$('#'+b_number+"remarks").val(data.a2_remarks);
						
						$('#'+b_number+"giro_bank").val(data.a2_giro_bank);
						$('#'+b_number+"giro_bank_id").val(data.a2_giro_bank_id);
						$('#'+b_number+"giro_branch").val(data.a2_giro_branch);
						$('#'+b_number+"giro_account_number").val(data.a2_giro_account_number);
						$('#'+b_number+"giro_approval_date").val(data.a2_giro_approval_date);
						$('#'+b_number+"dda_number").val(data.a2_dda_number);

						$('#'+b_number+"work_phone").val(data.a3_work_phone);
						$('#'+b_number+"home_phone").val(data.a3_home_phone);
						$('#'+b_number+"hand_phone").val(data.a3_hand_phone);
						$('#'+b_number+"sms_phone").val(data.a3_sms_phone);
						$('#'+b_number+"email").val(data.a3_email);
						$('#'+b_number+"address2").val(data.a3_address2);
						
				}
				// else{
				// 	$("#borrower2_country_id").val(data.a3_country_id); 
				// 	$("#borrower2_country_id_hidden").val(data.a3_country_id);
				// 	$("#borrower2_identification_type_id").val(data.a3_identification_type_id); $("#borrower2_identification_type_id_hidden").val(data.a3_identification_type_id);
				// 	if(!$ignore_annual_income)
				// 		$("#borrower2_annual_income").val(data.a3_annual_income);
				// 	$("#borrower2_name").val(data.a3_name);
				// 	$("#borrower2_property_ownership").val(data.a3_property_ownership); $("#borrower2_property_ownership_hidden").val(data.a3_property_ownership);
				// 	$("#borrower2_uid, #uid_search, #api_uid").val(data.a3_uid);
				// 	$("#borrower2_monthly_income").val(data.a3_monthly_income);
				// 	$("#borrower2_past_6m_income").val(data.a3_past_6m_income);
				// 	$("#borrower2_gender").val(data.gender);
				// 	$("#borrower2_country_address_id").val(data.a3_country_address_id);
				// 	$("#borrower2_ethnic_group_id").val(data.a3_ethnic_group_id);
				// 	$("#borrower2_specialisation_code").val(data.a3_specialisation_code);
				// 	$("#borrower2_position_code").val(data.a3_position_code);
				// 	$("#borrower2_company").val(data.a3_company);
				// }
				
				if(data.a4_uid )
				{
					$applicant_tab = "surety3";
					$("#"+$applicant_tab+"_country_id").val(data.a4_country_id); 
					$("#"+$applicant_tab+"_country_id_hidden").val(data.a4_country_id);
					$("#"+$applicant_tab+"_identification_type_id").val(data.a4_identification_type_id); 
					$("#"+$applicant_tab+"_identification_type_id_hidden").val(data.a4_identification_type_id);
					//if(!$ignore_annual_income)
						$("#"+$applicant_tab+"_annual_income").val(data.a4_annual_income);
					$("#"+$applicant_tab+"_name").val(data.a4_name);
					$("#"+$applicant_tab+"_property_ownership").val(data.a4_property_ownership); 
					$("#"+$applicant_tab+"_property_ownership_hidden").val(data.a4_property_ownership);
					$("#"+$applicant_tab+"_uid").val(data.a4_uid);
					$("#"+$applicant_tab+"_monthly_income").val(data.a4_monthly_income);
					$("#"+$applicant_tab+"_past_6m_income").val(data.a4_past_6m_income);
					//4.8 start
						$("#"+$applicant_tab+"_company").val(data.a4_company);
						$("#"+$applicant_tab+"_ethnic_group_id").val(data.a4_ethnic_group_id);
						$("#"+$applicant_tab+"_specialisation_code").val(data.a4_specialisations_code);
						if(data.a4_specialisations_code=='OTHERS'){
							$("#"+$applicant_tab+"_other_specialisation").parent().show();
						}else{
							$("#"+$applicant_tab+"_other_specialisation").parent().hide();
						}
						
						$("#"+$applicant_tab+"_position_code").val(data.a4_position_code);
						if(data.a4_position_code=='OTHERS'){
							$("#"+$applicant_tab+"_designation").parent().show();
						}else{
							$("#"+$applicant_tab+"_designation").parent().hide();
						}
						
						$("#"+$applicant_tab+"_company").val(data.a4_CurEmp);
						$("#"+$applicant_tab+"_ProTyp").val(data.a4_ProTyp);
						$("#"+$applicant_tab+"_acra_pos_id").val(data.a4_ACRAPos_id);// may be need to remove this
						$("#"+$applicant_tab+"_blk").val(data.a4_ACRAPos);
						$("#"+$applicant_tab+"_blk").val(data.a4_AddBlk);
						$("#"+$applicant_tab+"_unit").val(data.a4_AddUnt);
						$("#"+$applicant_tab+"_street").val(data.a4_AddStr);
						$("#"+$applicant_tab+"_building").val(data.a4_AddBld);
						

						/* sarmila start modified for QV: Unit Number Auto Pop */
						$("#"+$applicant_tab+"_address1").val(data.a4_AddFul);
						var mail_section = '';
						if(data.a4_AddBlk)
						{
							mail_section += 'BLK ';
							mail_section += data.a4_AddBlk;
						}
						if(data.a4_AddStr)
						{
							mail_section += ' ';
							mail_section += data.a4_AddStr;
						}
						if(data.a4_AddUnt)
						{
							mail_section += ' ';
							mail_section +="#";
							mail_section += data.a4_AddUnt;
						}
						if(data.a4_AddBld  )
						{
							mail_section += ' ';
							mail_section += data.a4_AddBld;
						}
						if(data.a4_country)
						{
							mail_section += ' ';
							if(data.a4_country='Singapore') 
							{
								mail_section += 'SINGAPORE';
							}
							else
							{
								mail_section += data.a4_country;
							}
						}
						if(data.a4_AddPos)
						{
							mail_section += ' ';
							mail_section += data.a4_AddPos;
						}
						$("#"+$applicant_tab+"_address1").val(mail_section);
						/* sarmila end modified for QV: Unit Number Auto Pop */

						/* sarmila modified start for QV: Customer Photo  */
						if(data.a4_image)
						{
							var imageFile = base_url() + "files/borrower_images/" + data.a4_image;
							checkImageExists(imageFile, function(existsImage) 
							{
								if(existsImage == true) 
								{
									$("#"+$applicant_tab+"_thumbs").attr("src", base_url() + "files/borrower_images/" + data.a4_image).show();
								}
								else
								{
									$("#"+$applicant_tab+"_thumbs").attr("src", '').hide();

								}
							});
						}
						/* sarmila modified  end for QV: Customer Photo  */

						$("#"+$applicant_tab+"_ConCtyCode").val(data.a4_ConCtyCode);
						$("#"+$applicant_tab+"_hand_phone").val(data.a4_ConNo);
						$("#"+$applicant_tab+"_business_type_id").val(data.a4_business_type_id);
						$("#"+$applicant_tab+"_LonCon").val(data.a4_LonCon);//need to convert to id
						$("#"+$applicant_tab+"_pincode").val(data.a4_AddPos);
						$("#"+$applicant_tab+"_country_address_id").val(data.a4_AddCty_id);
						$("#"+$applicant_tab+"_gender").val(data.a4_Gen);
						$("#"+$applicant_tab+"_dob").val(data.a4_BthDat);
					//4.8 end
						//addition on 2-dec-2018
						var b_number=$applicant_tab+'_';
						$('#'+b_number+"other_specialisation").val(data.other_specialisation);
						$('#'+b_number+"designation").val(data.designation);
						$('#'+b_number+"nok_name").val(data.a4_nok_name);
						$('#'+b_number+"nok_contact").val(data.a4_nok_contact);
						$('#'+b_number+"nok_relation").val(data.a4_nok_relation);
						$('#'+b_number+"borrower_remarks").val(data.a4_borrower_remarks);
						$('#'+b_number+"remarks").val(data.a4_remarks);
						
						$('#'+b_number+"giro_bank").val(data.a4_giro_bank);
						$('#'+b_number+"giro_bank_id").val(data.a4_giro_bank_id);
						$('#'+b_number+"giro_branch").val(data.a4_giro_branch);
						$('#'+b_number+"giro_account_number").val(data.a4_giro_account_number);
						$('#'+b_number+"giro_approval_date").val(data.a4_giro_approval_date);
						$('#'+b_number+"dda_number").val(data.a4_dda_number);

						$('#'+b_number+"work_phone").val(data.a4_work_phone);
						$('#'+b_number+"home_phone").val(data.a4_home_phone);
						$('#'+b_number+"hand_phone").val(data.a4_hand_phone);
						$('#'+b_number+"sms_phone").val(data.a4_sms_phone);
						$('#'+b_number+"email").val(data.a4_email);
						$('#'+b_number+"address2").val(data.a4_address2);
						
				}
				if(data.a5_uid )
				{
					$applicant_tab = "surety4";
					$("#"+$applicant_tab+"_country_id").val(data.a5_country_id); 
					$("#"+$applicant_tab+"_country_id_hidden").val(data.a5_country_id);
					$("#"+$applicant_tab+"_identification_type_id").val(data.a5_identification_type_id); 
					$("#"+$applicant_tab+"_identification_type_id_hidden").val(data.a5_identification_type_id);
					//if(!$ignore_annual_income)
						$("#"+$applicant_tab+"_annual_income").val(data.a5_annual_income);
					$("#"+$applicant_tab+"_name").val(data.a5_name);
					$("#"+$applicant_tab+"_property_ownership").val(data.a5_property_ownership); 
					$("#"+$applicant_tab+"_property_ownership_hidden").val(data.a5_property_ownership);
					$("#"+$applicant_tab+"_uid").val(data.a5_uid);
					$("#"+$applicant_tab+"_monthly_income").val(data.a5_monthly_income);
					$("#"+$applicant_tab+"_past_6m_income").val(data.a5_past_6m_income);
					//4.8 start
						$("#"+$applicant_tab+"_company").val(data.a5_company);
						$("#"+$applicant_tab+"_ethnic_group_id").val(data.a5_ethnic_group_id);
						$("#"+$applicant_tab+"_specialisation_code").val(data.a5_specialisations_code);
						if(data.a5_specialisations_code=='OTHERS'){
							$("#"+$applicant_tab+"_other_specialisation").parent().show();
						}else{
							$("#"+$applicant_tab+"_other_specialisation").parent().hide();
						}
						
						$("#"+$applicant_tab+"_position_code").val(data.a5_position_code);
						if(data.a5_position_code=='OTHERS'){
							$("#"+$applicant_tab+"_designation").parent().show();
						}else{
							$("#"+$applicant_tab+"_designation").parent().hide();
						}
						
						$("#"+$applicant_tab+"_company").val(data.a5_CurEmp);
						$("#"+$applicant_tab+"_ProTyp").val(data.a5_ProTyp);
						$("#"+$applicant_tab+"_acra_pos_id").val(data.a5_ACRAPos_id);// may be need to remove this
						$("#"+$applicant_tab+"_blk").val(data.a5_ACRAPos);
						$("#"+$applicant_tab+"_blk").val(data.a5_AddBlk);
						$("#"+$applicant_tab+"_unit").val(data.a5_AddUnt);
						$("#"+$applicant_tab+"_street").val(data.a5_AddStr);
						$("#"+$applicant_tab+"_building").val(data.a5_AddBld);
						

						/* sarmila start modified for QV: Unit Number Auto Pop */
						$("#"+$applicant_tab+"_address1").val(data.a5_AddFul);
						var mail_section = '';
						if(data.a5_AddBlk)
						{
							mail_section += 'BLK ';
							mail_section += data.a5_AddBlk;
						}
						if(data.a5_AddStr)
						{
							mail_section += ' ';
							mail_section += data.a5_AddStr;
						}
						if(data.a5_AddUnt)
						{
							mail_section += ' ';
							mail_section +="#";
							mail_section += data.a5_AddUnt;
						}
						if(data.a5_AddBld  )
						{
							mail_section += ' ';
							mail_section += data.a5_AddBld;
						}
						if(data.a5_country)
						{
							mail_section += ' ';
							if(data.a5_country='Singapore') 
							{
								mail_section += 'SINGAPORE';
							}
							else
							{
								mail_section += data.a5_country;
							}
						}
						if(data.a5_AddPos)
						{
							mail_section += ' ';
							mail_section += data.a5_AddPos;
						}
						$("#"+$applicant_tab+"_address1").val(mail_section);
						/* sarmila end modified for QV: Unit Number Auto Pop */

						/* sarmila modified start for QV: Customer Photo  */
						if(data.a5_image)
						{
							var imageFile = base_url() + "files/borrower_images/" + data.a5_image;
							checkImageExists(imageFile, function(existsImage) 
							{
								if(existsImage == true) 
								{
									$("#"+$applicant_tab+"_thumbs").attr("src", base_url() + "files/borrower_images/" + data.a5_image).show();
								}
								else
								{
									$("#"+$applicant_tab+"_thumbs").attr("src", '').hide();

								}
							});
						}
						/* sarmila modified  end for QV: Customer Photo  */

						$("#"+$applicant_tab+"_ConCtyCode").val(data.a5_ConCtyCode);
						$("#"+$applicant_tab+"_hand_phone").val(data.a5_ConNo);
						$("#"+$applicant_tab+"_business_type_id").val(data.a5_business_type_id);
						$("#"+$applicant_tab+"_LonCon").val(data.a5_LonCon);//need to convert to id
						$("#"+$applicant_tab+"_pincode").val(data.a5_AddPos);
						$("#"+$applicant_tab+"_country_address_id").val(data.a5_AddCty_id);
						$("#"+$applicant_tab+"_gender").val(data.a5_Gen);
						$("#"+$applicant_tab+"_dob").val(data.a5_BthDat);
					//4.8 end
						//addition on 2-dec-2018
						var b_number=$applicant_tab+'_';
						$('#'+b_number+"other_specialisation").val(data.other_specialisation);
						$('#'+b_number+"designation").val(data.designation);
						$('#'+b_number+"nok_name").val(data.a5_nok_name);
						$('#'+b_number+"nok_contact").val(data.a5_nok_contact);
						$('#'+b_number+"nok_relation").val(data.a5_nok_relation);
						$('#'+b_number+"borrower_remarks").val(data.a5_borrower_remarks);
						$('#'+b_number+"remarks").val(data.a5_remarks);
						
						$('#'+b_number+"giro_bank").val(data.a5_giro_bank);
						$('#'+b_number+"giro_bank_id").val(data.a5_giro_bank_id);
						$('#'+b_number+"giro_branch").val(data.a5_giro_branch);
						$('#'+b_number+"giro_account_number").val(data.a5_giro_account_number);
						$('#'+b_number+"giro_approval_date").val(data.a5_giro_approval_date);
						$('#'+b_number+"dda_number").val(data.a5_dda_number);

						$('#'+b_number+"work_phone").val(data.a5_work_phone);
						$('#'+b_number+"home_phone").val(data.a5_home_phone);
						$('#'+b_number+"hand_phone").val(data.a5_hand_phone);
						$('#'+b_number+"sms_phone").val(data.a5_sms_phone);
						$('#'+b_number+"email").val(data.a5_email);
						$('#'+b_number+"address2").val(data.a5_address2);
						
				}
				
				/* check if UEN<?php //(2016-01-25)Ryan: ?> */
				if($('#borrower1_identification_type_id option[value="'+data.identification_type_id+'"]').text()=='Unique Entity No') { 

				
					$(".optional_fee").removeAttr("disabled");
					$("#disbursement1_acceptance_fee, #loan_plan1_acceptance_fee_percent").attr("disabled", "disabled").val("");
					
					//$("#corporate_borrower1_country_address_id").val(data.country_id);
					$("#corporate_borrower1_country_address_id").val(data.AddCty_id);
					//$("#corporate_borrower1_annual_income").val(data.monthly_income*12);
					$("#corporate_borrower1_company_name").val(data.name);
					$("#corporate_borrower1_incorporation_number").val(data.uid);
					
					$('#borrower_switch a:last').trigger('click'); //activate Corp Borr Tab
					$(".giveloan3 #disbursement1_mlcb_application_id").data('borrower_type', 'CB');
					
					/* erase data for B1<?php //(2016-01-25)Ryan ?> */
					$("#borrower1_country_id").val(""); $("#borrower1_country_id_hidden").val("");
					$("#borrower1_identification_type_id").val(""); $("#borrower1_identification_type_id_hidden").val("");
					$("#borrower1_annual_income").val("");
					$("#borrower1_name").val("");
					$("#borrower1_property_ownership").val(""); $("#borrower1_property_ownership_hidden").val(""); 
					$("#borrower1_uid, #uid_search").val("");
					$("#borrower1_monthly_income").val("");
					$("#borrower1_past_6m_income").val("");
					$("#borrower1_gender").val("");
					$("#borrower1_country_address_id").val("");
					$("#borrower1_ethnic_group_id").val("");
					$("#borrower1_specialisation_code").val("");
					$("#borrower1_position_code").val("");
					$("#borrower1_company").val("");
					//4.8 start
					$("#corporate_borrower1_uid").val(data.cr_uid);
					$("#corporate_borrower1_contact_person").val(data.cr_name);
					$("#corporate_borrower1_business_type_id").val(data.business_type_id);
					$("#corporate_borrower1_LonCon").val(data.LonCon);
					$("#corporate_borrower1_ProTyp").val(data.ProTyp);
					$("#corporate_borrower1_blk").val(data.AddBlk);
					$("#corporate_borrower1_unit").val(data.AddUnt);
					$("#corporate_borrower1_street").val(data.AddStr);
					$("#corporate_borrower1_building").val(data.AddBld);
					$("#corporate_borrower1_pincode").val(data.AddPos);
					$("#corporate_borrower1_incorporation_address").val(data.AddFul);
					$("#corporate_borrower1_address1").val(data.AddFul);
					
						var mail_section = '';
						if(data.AddBlk)
						{
							mail_section += 'BLK ';
							mail_section += data.AddBlk;
						}
						if(data.AddStr)
						{
							mail_section += ' ';
							mail_section += data.AddStr;
						}
						if(data.AddUnt)
						{
							mail_section += ' ';
							mail_section +="#";
							mail_section += data.AddUnt;
						}
						if(data.AddBld)
						{
							mail_section += ' ';
							mail_section += data.AddBld;
						}
						if(data.country)
						{
							mail_section += ' ';
							if(data.country == 'Singapore') 
							{
								mail_section += 'SINGAPORE';
							}
							else
							{
								mail_section += data.country;
							}
						}
						if(data.AddPos)
						{
							mail_section += ' ';
							mail_section += data.AddPos;
						}
						$("#corporate_borrower1_address1").val(mail_section);
						$("#corporate_borrower1_incorporation_address").val(mail_section);

					
					
					$("#corporate_borrower1_ConCtyCode").val(data.ConCtyCode);
					$("#corporate_borrower1_ConNo").val(data.ConNo);
					$("#corporate_borrower1_incorporation_date").val(data.borrower1_dob);
					

					$("#cr_acra_pos_id").val(data.cr_ACRAPos_id);
					$("#cr_business_type_id").val(data.cr_business_type_id);
					$("#cr_LonCon").val(data.cr_LonCon);
					$("#cr_ProTyp").val(data.cr_ProTyp);
					$("#cr_blk").val(data.cr_AddBlk);
					$("#cr_unit").val(data.cr_AddUnt);
					$("#cr_street").val(data.cr_AddStr);
					$("#cr_building").val(data.cr_AddBld);
					$("#cr_pincode").val(data.cr_AddPos);
					$("#cr_address1").val(data.cr_AddFul);
					$("#cr_ConCtyCode").val(data.cr_ConCtyCode);
					$("#corporate_borrower1_email").val(data.cr_email);
					
					//$("#cr_acra_pos_id").val(data.cr_ACRAPos);
					$("#corporate_borrower1_identification_type_id").val(data.cr_identification_type_id);
					$("#corporate_borrower1_hand_phone").val(data.cr_ConNo);
					$("#corporate_borrower1_work_phone").val(data.cr_business_phone);

					$("#corporate_borrower1_country_id").val(data.country_id);
					
					$("#cr_country_id").val(data.cr_country_id);
					
					
					
					//$("#cr_country_address_id").val(data.cr_country_id);
					$("#cr_country_address_id").val(data.cr_AddCty_id);
					$("#cr_property_ownership").val(data.cr_property_ownership);
					$("#cr_gender").val(data.cr_Gen);
					$("#cr_dob").val(data.cr_BthDat);
					$("#cr_annual_income").val(data.cr_annual_income);
					$("#cr_ethnic_group_id").val(data.cr_ethnic_group_id);
					$("#cr_specialisation_code").val(data.cr_specialisations_code);
						if(data.cr_specialisations_code=='OTHERS'){
							$("#cr_other_specialisation").parent().show();
						}else{
							$("#cr_other_specialisation").parent().hide();
						}
					
					$("#cr_company").val(data.cr_CurEmp);
					$("#cr_position_code").val(data.cr_position_code);
						if(data.cr_position_code=='OTHERS'){
							$("#cr_designation").parent().show();
						}else{
							$("#cr_designation").parent().hide();
						}

					//4.8 end
				}
				else {
					
					$("#borrower1_country_id").val(data.country_id); $("#borrower1_country_id_hidden").val(data.country_id);
					$("#borrower1_identification_type_id").val(data.identification_type_id); $("#borrower1_identification_type_id_hidden").val(data.identification_type_id);
					//if(!$ignore_annual_income)
						$("#borrower1_annual_income").val(data.annual_income);
					$("#borrower1_name").val(data.name);
					$("#borrower1_property_ownership").val(data.property_ownership); $("#borrower1_property_ownership_hidden").val(data.property_ownership);
					$("#borrower1_uid, #uid_search, #api_uid").val(data.uid);
					$("#borrower1_monthly_income").val(data.monthly_income);
					$("#borrower1_past_6m_income").val(data.past_6m_income);
					
					//4.8 start
						$("#borrower1_company").val(data.company);
						$("#borrower1_ethnic_group_id").val(data.ethnic_group_id);
						$("#borrower1_specialisation_code").val(data.specialisations_code);
						
						if(data.specialisations_code=='OTHERS'){
							$("#borrower1_other_specialisation").parent().show();
						}else{
							$("#borrower1_other_specialisation").parent().hide();
						}
						
						$("#borrower1_position_code").val(data.position_code);
						if(data.position_code=='OTHERS'){
							$("#borrower1_designation").parent().show();
						}else{
							$("#borrower1_designation").parent().hide();
						}
						
						$("#borrower1_company").val(data.CurEmp);
						$("#borrower1_ProTyp").val(data.ProTyp);
						$("#borrower1_acra_pos_id").val(data.ACRAPos);// may be need to remove this
						$("#borrower1_blk").val(data.ACRAPos);
						
						$("#borrower1_blk").val(data.AddBlk);
						$("#borrower1_unit").val(data.AddUnt);
						$("#borrower1_street").val(data.AddStr);
						$("#borrower1_building").val(data.AddBld);

						/* sarmila start modified for QV: Unit Number Auto Pop */

						$("#borrower1_address1").val(data.AddFul);
						var mail_section = '';
						if(data.AddBlk)
						{
							mail_section += 'BLK ';
							mail_section += data.AddBlk;
						}
						if(data.AddStr)
						{
							mail_section += ' ';
							mail_section += data.AddStr;
						}
						if(data.AddUnt)
						{
							mail_section += ' ';
							mail_section +="#";
							mail_section += data.AddUnt;
						}
						if(data.AddBld)
						{
							mail_section += ' ';
							mail_section += data.AddBld;
						}
						if(data.country)
						{
							mail_section += ' ';
							if(data.country == 'Singapore') 
							{
								mail_section += 'SINGAPORE';
							}
							else
							{
								mail_section += data.country;
							}
						}
						if(data.AddPos)
						{
							mail_section += ' ';
							mail_section += data.AddPos;
						}
						$("#borrower1_address1").val(mail_section);

						/* sarmila end modified for QV: Unit Number Auto Pop */
						/* sarmila modified start for QV: Customer Photo  */
						if(data.image)
						{
							var imageFile = base_url() + "files/borrower_images/" + data.image;
							checkImageExists(imageFile, function(existsImage) 
							{
								if(existsImage == true) 
								{
									$("#borrower1_thumbs").attr("src", base_url() + "files/borrower_images/" + data.image).show();
								}
								else
								{
									$("#borrower1_thumbs").attr("src", '').hide();

								}
							});
						}
						/* sarmila modified  end for QV: Customer Photo  */
						$("#borrower1_ConCtyCode").val(data.ConCtyCode);
						$("#borrower1_hand_phone").val(data.ConNo);
						$("#borrower1_business_type_id").val(data.business_type_id);
						$("#borrower1_LonCon").val(data.LonCon);
						$("#borrower1_pincode").val(data.AddPos);
						$("#borrower1_country_address_id").val(data.AddCty_id);
						$("#borrower1_gender").val(data.Gen);
						$("#borrower1_dob").val(data.BthDat);

						
						//
					//4.8 end
					
					//$("#borrower1_gender").val(data.gender);
					//$("#borrower1_country_address_id").val(data.country_address_id);
					
					
					$('#borrower_switch a:first').trigger('click'); //activate B1 Tab
					$(".giveloan3 #disbursement1_mlcb_application_id").data('borrower_type', 'B');

					/* erase data for CB<?php //(2016-01-25)Ryan ?> */
					$("#corporate_borrower1_country_address_id").val("");
					$("#corporate_borrower1_annual_income").val("");
					$("#corporate_borrower1_company_name").val("");
					$("#corporate_borrower1_incorporation_number").val("");
					
					
					//addition on 2-dec-2018
					var b_number='borrower1_';
					$('#'+b_number+"other_specialisation").val(data.other_specialisation);
					$('#'+b_number+"designation").val(data.designation);
					$('#'+b_number+"nok_name").val(data.nok_name);
					$('#'+b_number+"nok_contact").val(data.nok_contact);
					$('#'+b_number+"nok_relation").val(data.nok_relation);
					$('#'+b_number+"borrower_remarks").val(data.borrower_remarks);
					$('#'+b_number+"remarks").val(data.remarks);
					
					$('#'+b_number+"giro_bank").val(data.giro_bank);
					$('#'+b_number+"giro_bank_id").val(data.giro_bank_id);
					$('#'+b_number+"giro_branch").val(data.giro_branch);
					$('#'+b_number+"giro_account_number").val(data.giro_account_number);
					$('#'+b_number+"giro_approval_date").val(data.giro_approval_date);
					$('#'+b_number+"dda_number").val(data.dda_number);
					
					$('#'+b_number+"work_phone").val(data.work_phone);
					$('#'+b_number+"home_phone").val(data.home_phone);
					$('#'+b_number+"hand_phone").val(data.hand_phone);
					$('#'+b_number+"sms_phone").val(data.sms_phone);
					$('#'+b_number+"email").val(data.email);
					$('#'+b_number+"address2").val(data.address2);

				}
				
				if(data['borrower1']!='NOT_FOUND'){
					$group='borrower1';
					var data1=data['borrower1']
					for(var property in data1)
					{
						if($ignore_annual_income && property == "annual_income")
							continue;
						
						//(2016-03-02)Ryan: only apply this code to disabled dropdowns in B1
						if($enable_mlcb_integration && $group == "borrower1" && ['identification_type_id','country_id','property_ownership'].indexOf(property)>=0)
						{
							//change dropdown value if data1[property] has a value
							if(data1[property])
							{
								$("#"+$group+"_"+property).val(data1[property]);
								$("#"+$group+"_"+property+"_hidden").val(data1[property]);
								continue;
							}
						}
						
						$("#"+$group+"_"+property).val(data1[property]);
						if(property == "image")
						{
							$("#"+$group+"_thumbs").attr("src", base_url() + "files/borrower_images/" + data1[property]).show();
							

						}
						if(property == "image" && $group == "borrower1")
						{
							$("#borrower1_image_tag").attr("src", base_url() + "files/borrower_images/" + data1[property]).show();
							//$("#borrower1_thumb").attr("src", base_url() + "files/borrower_images/" + data1[property]).show();
						}
					}
				
				}else{
					$("#"+$group+"_thumbs").attr("src", '').hide();
					$("#"+$group+"_image").val('');
				}
				
			}
			else
			{
				$("#disbursement1_amount, #disbursement1_book_amount").val("");
				$("#borrower1_country_id").val(""); $("#borrower1_country_id_hidden").val("");
				$("#borrower1_identification_type_id").val(""); $("#borrower1_identification_type_id_hidden").val("");
				$("#application1_loan_purpose_id").val(""); $("#application1_loan_purpose_id_hidden").val("");
				$("#application1_loan_type_id").val(""); $("#application1_loan_type_id_hidden").val("");
				$("#borrower1_annual_income").val("");
				$("#borrower1_name").val("");
				$("#borrower1_property_ownership").val(""); $("#borrower1_property_ownership_hidden").val(""); 
				$("#borrower1_uid, #uid_search").val("");
				
				$(".giveloan3 #disbursement1_mlcb_application_id").data('borrower_type', '');
				
				/* erase data for CB<?php //(2016-01-25)Ryan ?> */
				$("#corporate_borrower1_country_address_id").val("");
				$("#corporate_borrower1_annual_income").val(""); 
				$("#corporate_borrower1_company_name").val("");
				$("#corporate_borrower1_incorporation_number").val("");
			}

			if (data)
			{
			   
			   		$("#borrower1_annual_income").val(data.annual_income);
					$("#borrower1_blk").val(data.AddBlk);
					$("#borrower1_unit").val(data.AddUnt);
					$("#borrower1_pincode").val(data.AddPos);

					/* sarmila start modified for QV: Unit Number Auto Pop */

					$("#borrower1_address1").val(data.AddFul);
					var mail_section = '';
					if(data.AddBlk)
					{
						mail_section += 'BLK ';
						mail_section += data.AddBlk;
					}
					if(data.AddStr)
					{
						mail_section += ' ';
						mail_section += data.AddStr;
					}
					if(data.AddUnt )
					{
						mail_section += ' ';
						mail_section +="#";
						mail_section += data.AddUnt;
					}
					if(data.AddBld)
					{
						mail_section += ' ';
						mail_section += data.AddBld;
					}
					if(data.country)
					{
						mail_section += ' ';
						if(data.country == 'Singapore') 
						{
							mail_section += 'SINGAPORE';
						}
						else
						{
							mail_section += data.country;
						}
					}
					if(data.AddPos)
					{
						mail_section += ' ';
						mail_section += data.AddPos;
					}
					$("#borrower1_address1").val(mail_section);

					/* sarmila end modified for QV: Unit Number Auto Pop */
					/* sarmila modified start for QV: Customer Photo  */
						if(data.image)
						{
							var imageFile = base_url() + "files/borrower_images/" + data.image;
							checkImageExists(imageFile, function(existsImage) 
							{
								if(existsImage == true) 
								{
									$("#borrower1_thumbs").attr("src", base_url() + "files/borrower_images/" + data.image).show();
								}
								else
								{
									$("#borrower1_thumbs").attr("src", '').hide();

								}
							});
						}
					/* sarmila modified  end for QV: Customer Photo  */

					$("#borrower1_building").val(data.AddBld);
					$("#borrower1_property_ownership").val(data.property_ownership);
					console.log("Property ownership");

					$("#cr_annual_income").val(data.cr_annual_income);
					$("#cr_blk").val(data.cr_AddBlk);
					$("#cr_unit").val(data.cr_AddUnt);
					$("#cr_pincode").val(data.cr_AddPos);
					
					/* sarmila start modified for QV: Unit Number Auto Pop */
					$("#cr_address1").val(data.cr_AddFul);
					var mail_section = '';
					if(data.cr_AddBlk)
					{
						mail_section += ' BLK ';
						mail_section += data.cr_AddBlk;
					}
					if(data.cr_AddStr)
					{
						mail_section += ' ';
						mail_section += data.cr_AddStr;
					}
					if(data.cr_AddUnt)
					{
						mail_section += ' ';
						mail_section +="#";
						mail_section += data.cr_AddUnt;
					}
					if(data.cr_AddBld)
					{
						mail_section += ' ';
						mail_section += data.cr_AddBld;
					}
					if(data.cr_country)
					{
						mail_section += ' ';
						mail_section += data.cr_country;
						if(data.cr_country='Singapore') 
						{
							mail_section += 'SINGAPORE';
						}
						else
						{
							mail_section += data.cr_country;
						}
					}
					if(data.cr_AddPos)
					{
						mail_section += ' ';
						mail_section += data.cr_AddPos;
					}
					$("#cr_address1").val(mail_section);

					/* sarmila end modified for QV: Unit Number Auto Pop */
					/* sarmila modified start for QV: Customer Photo  */
						if(data.cr_image)
						{
							
							var imageFile = base_url() + "files/borrower_images/" + data.cr_image;

							toDataURL(
  base_url() + "files/borrower_images/" + data.cr_image,
  function(dataUrl) {
    console.log('RESULT:', dataUrl);

    checkImageExists(imageFile, function(existsImage) 
							{
								if(existsImage == true) 
								{
									$("#corporate_borrower1_thumbs").attr("src", dataUrl).show();
									$("#corporate_borrower1_image").val(dataUrl.substr(23));
								}
								else
								{
									$("#corporate_borrower1_thumbs").attr("src", '').hide();
								}
							});
  }
)
							
						}
					/* sarmila modified  end for QV: Customer Photo  */
					$("#cr_building").val(data.cr_AddBld);
			} 
			//inject_borrower_giro_details(mlcb_application_id);
			$("#application1_loan_type_id").trigger('change');
		}, "json");
	}

	function toDataURL(src, callback, outputFormat) {
	       
		  var img = new Image();
		  img.crossOrigin = 'Anonymous';
		  img.onload = function() {
		    var canvas = document.createElement('CANVAS');
		    var ctx = canvas.getContext('2d');
		    var dataURL;
		    canvas.height = this.naturalHeight;
		    canvas.width = this.naturalWidth;
		    ctx.drawImage(this, 0, 0);
		    dataURL = canvas.toDataURL('image/jpeg');
		    callback(dataURL);
		  };
		  img.src = src;
		  if (img.complete || img.complete === undefined) {
		    img.src = "data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==";
		    img.src = src;
		  }
	}

	
	<?php if(!get_option('disable_lock_annual_income')) { ?>
		if ($('#disbursement1_mlcb_application_id').val() != ''){
			$('#borrower1_annual_income').prop('readonly', true);
			$('#borrower2_annual_income').prop('readonly', true);

			$('#surety1_annual_income').prop('readonly', true);
			$('#surety2_annual_income').prop('readonly', true);
			$('#surety3_annual_income').prop('readonly', true);
			$('#surety4_annual_income').prop('readonly', true);
			$('#corporate_borrower1_annual_income').prop('readonly', true);
		}
<?php } ?>


	function inject_borrower_giro_details(mlcb_application_id)
	{
		console.log("Inject Existing Customer Giro details");
		$.get(site_url("mlcb_application/get_borrower_details_details/")+mlcb_application_id, function(data){
			if(data)
			{
				console.log(data);
				console.log("data.annual_income",data.annual_income);
				/*<?php //for GIRO details?>*/
				$("#borrower1_giro_bank_id").val(data.giro_bank_id);
				$("#borrower1_bank_account_number").val(data.bank_account_number);
				$("#borrower1_giro_branch").val(data.giro_branch);
				$("#borrower1_giro_account_number").val(data.giro_account_number);
				$("#borrower1_giro_approval_date").val(data.giro_approval_date);
				$("#borrower1_dda_number").val(data.dda_number);

				
				
				
							

				
			}
			else
			{
				/*<?php //for GIRO details?>*/
				$("#borrower1_giro_bank_id").val('');
				$("#borrower1_bank_account_number").val('');
				$("#borrower1_giro_branch").val('');
				$("#borrower1_giro_account_number").val('');
				$("#borrower1_giro_approval_date").val('');
				$("#borrower1_dda_number").val('');
			}
			//$("#application1_loan_type_id").trigger('change');
		}, "json");
	}
	
	//03112015
	//$("#borrower1_nok_name, #borrower1_nok_contact, #borrower1_nok_relation, #borrower1_nok_remarks, #borrower2_nok_name, #borrower2_nok_contact, #borrower2_nok_relation, #borrower2_nok_remarks").parents(".control_grid").parents("tr").hide();
	//$("#borrower1_nok_name, #borrower1_nok_contact, #borrower1_nok_relation, #borrower1_remarks, #borrower2_nok_name, #borrower2_nok_contact, #borrower2_nok_relation, #borrower2_remarks").parents(".input-container").hide();
	
	$("#borrower1_entry .nok, #borrower2_entry .nok").click(function(){
		var $form = $(this).parents(".entry").attr("id").replace("_entry", "");
		if($("#giveloan_form").length)
		{
			$("#"+$form+"_nok_name, #"+$form+"_nok_contact, #"+$form+"_nok_relation, #"+$form+"_remarks").parents(".input-container").toggle();
		}
		else
		{
			$("#"+$form+"_nok_name, #"+$form+"_nok_contact, #"+$form+"_nok_relation, #"+$form+"_nok_remarks").parents(".control_grid").parents("tr").toggle();
		}
	});

	$("#giveloan_form").submit(function(){
		if($("#submit_form").hasClass("disabled"))
		{
<?php if(get_option('enable_single_click_submit_in_glf')) { ?>
			$("#submit_form").data('btn_disabled', 0);
<?php } ?>
			alert("UN Search not done");
			return false;
		}
		if($('#interest_total').text()!=''){
			if(parseFloat($('#interest_total').text()) > parseFloat($('#principal_total').text()) && $('#application1_loan_purpose_id').val()!=1){
			<?php if(get_option('enable_single_click_submit_in_glf')) { ?>
						$("#submit_form").data('btn_disabled', 0);
			<?php } ?>
				alert("Please modify as the interest cannot be more than the loan amount.");
				return false;
			}
		}
		
	})

	if($("#application1_loan_type_id").val() != "1")
	{
		$("#disbursement1_security_details").parents("td").hide();
		$("#disbursement1_security_details").parents("td").prev().hide();
	}
	$("#application1_loan_type_id").change(function(){
		if($(this).val() == "1")
		{
			$(".security-details").show();
			$("#disbursement1_security_details").parents("td").show();
			$("#disbursement1_security_details").parents("td").prev().show();
		}
		else
		{
			$(".security-details").hide();
			$("#disbursement1_security_details").parents("td").hide();
			$("#disbursement1_security_details").parents("td").prev().hide();
		}
	})
	
	//To load history information on repayment and disbursement pages on change of application id/account number
	$(".disbursement_entry_form #application_id").change(function(){
		$value = $(this).val();
		$url = "application/detailed_view/"+encodeURIComponent($value);
		$(".history_information").html("Loading...");
		$.get(site_url($url), function(data){
			$(".history_information").append("<div class='tabbed_pages'>"+$(data).find(".tabbed_pages").html()+"</div>");
		});
	})
	
	//Load Loan summary on Repayment add/edit pages
	$(".repayment_entry_form #application_id, .bad_debt_recovery_entry_form #application_id, ").change(function(){
		var $application_id = $(this).val();
		var $date = $("#date").val();
		var $payment_schedule_link = "<a href='"+site_url("payment_schedule/print_pdf/"+$application_id)+"' target='_blank'>Print Consolidated/Skipped Payment Schedule</a><br /><br />";
		$(".history_information").html("Loading Loan Summary");
		
		//Ajax request to drilldown skip_payment_schedule dropdown
		$url = "repayment/payment_schedules_ajax/"+encodeURIComponent($application_id);
		$.post(site_url($url), function(data){
			$("#skip_payment_schedule_id").html(data);
		});
		
		//Ajax request to get new_ps_date if the user wants to skip a PS
		$url = "payment_schedule/new_ps_date_ajax/"+encodeURIComponent($application_id);
		$.post(site_url($url), function(data){
			$("#new_ps_date").val(data);
		});
		
		//Ajax request to get loan details
		$.get(site_url("application/loan_summary"), {application_id: $application_id, date: $date}, function(data){
			$(".history_information").html(data+$payment_schedule_link);
			calculate_repayment();
			
			//Ajax request to get subtabs
			$url = "application/detailed_view/"+encodeURIComponent($application_id);
			$.get(site_url($url), function(data){
				$(".history_information .tabbed_pages").remove();
				$(".history_information").append("<div class='tabbed_pages'>"+$(data).find(".tabbed_pages").html()+"</div>");
				$(".history_information .tabbed_pages #input_page_h li").eq(2).trigger("click");
				$(".history_information #data_grid").css("overflow", "auto");
			});
		})
	});
	
	$(".repayment_entry_form input[type='reset'], .bad_debt_recovery_entry_form input[type='reset']").click(function(event){
		$(".history_information").html("");
	});
	
	$("#repayment_add_form #date, #bad_debt_recovery_add_form #date").change(function(){
		calculate_repayment();
	});
	
	if($("#bad_debt_recovery_add_form #application_id").val()) { $(".bad_debt_recovery_entry_form #application_id").trigger("change"); }
	if($("#repayment_add_form #application_id").val()) { $(".repayment_entry_form #application_id").trigger("change"); }

	var $dfrno = $("#repayment_add_form #receipt_number").val();
	$("#repayment_add_form #payment_type_id").change(function(){
		var $erase_bank_receipt_numbers = <?php echo $erase_bank_receipt_numbers; ?>;
		if($erase_bank_receipt_numbers)
		{
			var $selected = $(this).find("option:selected").html();
			if($selected == "Cheque" || $selected == "Transfer")
			{
				$("#repayment_add_form #receipt_number").val("");
			}
			else
			{
				$("#repayment_add_form #receipt_number").val($dfrno);
			}
		}
	});
	var $dfrno2 = $("#bad_debt_recovery_add_form #receipt_number").val();
	$("#bad_debt_recovery_add_form #payment_type_id").change(function(){
		var $erase_bank_receipt_numbers = <?php echo $erase_bank_receipt_numbers; ?>;
		if($erase_bank_receipt_numbers)
		{
			var $selected = $(this).find("option:selected").html();
			if($selected == "Cheque" || $selected == "Transfer")
			{
				$("#bad_debt_recovery_add_form #receipt_number").val("");
			}
			else
			{
				$("#bad_debt_recovery_add_form #receipt_number").val($dfrno2);
			}
		}
	});
	
	//Load Loan summary on Followup add/edit pages
	$(".follow_up_entry_form #application_id").change(function(){
		$application_id = $(this).val();
		
		$(".history_information").html("Loading");
		
		//Ajax request to get subtabs
		$url = "application/detailed_view/"+encodeURIComponent($application_id);
		$.get(site_url($url), function(data){
			$(".history_information").html("<div class='tabbed_pages'>"+$(data).find(".tabbed_pages").html()+"</div>");
			$(".history_information .tabbed_pages #input_page_h li").eq(4).trigger("click");
			$(".history_information #data_grid").css("overflow", "auto");
		});
	});
	
	if($("#follow_up_add_form #application_id").val()) { $(".follow_up_entry_form #application_id").trigger("change"); }
	
	//Load Loan summary on Consolidate form
	$("#consolidate_add_form #application_id").change(function(){
		$application_id = $(this).val();
		
		$(".history_information").html("Loading Loan Summary");
		initialize_calculate_consolidation();	
		//Ajax request to get loan details
		$.get(site_url("application/consolidation_summary"), {application_id: $application_id}, function(data){
			$(".history_information").html(data);
			$("#os_principal").val($(data).find("#total_os_principal").html() - $(data).find("#partial_principal_payment").html());
			$("#os_interest").val($(data).find("#total_os_interest").html() - $(data).find("#partial_interest_payment").html());
			$("#first_payment_date").val($(data).find("#next_ps_date").html());
			//console.log($(data).find("#next_ps_date").html());
			$("#os_principal").after("<input type='hidden' name='partial_principal_payment' value='"+$(data).find("#partial_principal_payment").html()+"'/><input type='hidden' name='partial_interest_payment' value='"+$(data).find("#partial_interest_payment").html()+"'/>");
			
			//Ajax request to get subtabs
			$url = "application/detailed_view/"+encodeURIComponent($application_id);
			$.get(site_url($url), function(data){
				$(".history_information").append("<div class='tabbed_pages'>"+$(data).find(".tabbed_pages").html()+"</div>");
				$(".history_information .tabbed_pages #input_page_h li").eq(2).trigger("click");
				$(".history_information #data_grid").css("overflow", "auto");
			});
		})
		
	});
	
	//Load Loan summary on demand letter add/edit pages
	$(".demand_letter_entry_form #application_id").change(function(){
		$application_id = $(this).val();
		
		$(".history_information").html("Loading");
		
		//Ajax request to get subtabs
		$url = "application/detailed_view/"+encodeURIComponent($application_id);
		$.get(site_url($url), function(data){
			$(".history_information").html("<div class='tabbed_pages'>"+$(data).find(".tabbed_pages").html()+"</div>");
			$(".history_information #data_grid").css("overflow", "auto");
		});
	});
	
	if($("#consolidate_add_form #application_id").val()) { $(".consolidate_entry_form #application_id").trigger("change"); }
	$("#consolidate_add_form #payment_frequency_id, #consolidate_add_form #calculation_method, #consolidate_add_form #interest_frequency").change(function(){
		calculate_consolidation();
	});
	
	$("#consolidate_add_form #os_principal").change(function(){
		if(parseFloat($(this).val()) > parseFloat($("#total_os_principal").html()))
		{
			alert("The principal you have entered exceeds the OS Installment Principal.");
		}
	});
	/*$("#consolidate_add_form #os_interest").change(function(){
		if(parseFloat($(this).val()) > parseFloat($("#total_os_interest").html()))
		{
			alert("The interest you have entered exceeds the OS Installment Interest.");
		}
	});*/
	/*
	//calculation_method
	$("#calculation_method").keyup(function(){
		calculate_consolidation();
	});
	*/
	$("#consolidate_add_form #installments, #consolidate_add_form #os_principal, #consolidate_add_form #os_interest, #consolidate_add_form #os_late_fee, #consolidate_add_form #os_late_interest, #consolidate_add_form #os_contract_variation_fee, #consolidate_add_form #interest_rate, #calculation_method").keyup(function(){
		calculate_consolidation2();
	});

	$("#first_payment_date").change(function(){
		calculate_consolidation();
	})
	
	function calculate_consolidation()
	{
		$date = $("#first_payment_date").val();
		$disbursement_id = $("#disbursement_id").val();
		$.get(site_url("repayment/calculate_repayment_from_disbursement"), {disbursement_id: $disbursement_id, date: $date}, function(data){
				
				if(data)
				{
					//console.log(data);
				   
					$("#os_late_fee").val(data.late_fee);
					$("#os_late_interest").val(data.late_interest);
					$("#os_contract_variation_fee").val(data.contract_variation_fee);

					calculate_consolidation2();

				}
				else
				{

				}
			}, "json");		
		
	}


	function initialize_calculate_consolidation()
	{
		$date = $("#first_payment_date").val();
		$disbursement_id = $("#disbursement_id").val();
		$.get(site_url("repayment/calculate_repayment_from_disbursement"), {disbursement_id: $disbursement_id, date: $date}, function(data){
				
				if(data)
				{
					//console.log(data);
					$("#os_late_fee").val(data.late_fee);
					$("#os_late_interest").val(data.late_interest);
					$("#os_contract_variation_fee").val(data.contract_variation_fee);
					calculate_consolidation2();
				}
				else
				{

				}
			}, "json");		
		
	}

	
$("#consolidate_add_form .save").click(function(){
	var max_allowed=parseFloat($("#consolidate_add_form #max_allowed").val());
	var borrower_type_id=parseInt($("#consolidate_add_form #borrower_type_id").val());
	var principal_due=parseInt($("#consolidate_add_form #principal_due").val());
	var os_principal=parseInt($("#consolidate_add_form #principal_due").val());
	
	var total_total=parseFloat($('.total_total').text());
	
	if(borrower_type_id==1){
		if(total_total > max_allowed){
			var diff=total_total - max_allowed;
			diff=diff.toFixed(2);
			alert("Proceeding will exceed the maximum cap of 100% principal total collection by $"+diff+". Please revise the Payment Schedule");
			return false;
		}
		if(os_principal > principal_due){
			var diff=total_total - max_allowed;
			diff=diff.toFixed(2);
			alert("Principal Specified is more than the due principal($"+principal_due+").");
			return false;
		}
	}
	
	
})
function calculate_consolidation4()
{
	
	//Variables
	$amount =  $("#os_principal").val();
	$installments = $("#consolidate_add_form #installments").val();
	if($installments == 0) return false; 
	
	$interest_rate = $("#interest_rate").val();
	
	
	$payment_frequency_html = $("#payment_frequency_id option:selected").html();
	
	
	$interest_frequency_html = $("#interest_frequency option:selected").html();
	//alert($interest_frequency_html);
	//$interest_frequency_html = 'annually';
	
	
	//$interest_calculation_method = $("#loan_plan1_interest_calculation_method_id option:selected").html();
	$interest_calculation_method = "Reducing Interest";
	
	
	if($interest_calculation_method == "Reducing Interest")
		$interest_calculation_method = "Compound Interest";
	$biweekly_calculation_method = "<?php echo $biweekly_calculation_method; ?>";
	
	/*(2016-01-20)Ryan: fix undefined $payment_frequency and $interest_frequency when calculating $total_interest.*/
	//if(!parseInt($("#disbursement1_payment_frequency_id").val())) return false; /*check first if there is payment frequency selected. If none then stop.*/
	//if(!parseInt($("#loan_plan1_interest_frequency_id").val())) return false; /*check first if there is interest frequency selected. If none then stop.*/
	
	if($payment_frequency_html == "annually") $payment_frequency = 1/1; //In years
	if($payment_frequency_html == "bi-weekly") $payment_frequency = 1/(365/14); //In years
	if($payment_frequency_html == "daily") $payment_frequency = 1/365; //In years
	if($payment_frequency_html == "monthly") $payment_frequency = 1/12; //In years
	if($payment_frequency_html == "weekly") $payment_frequency = 1/(365/7); //In years
	if($payment_frequency_html == "payday") $payment_frequency = 1/365; //In years
	if($payment_frequency_html == "quarterly") $payment_frequency = 1/4; //In years
	if($payment_frequency_html == "semi-annually") $payment_frequency = 1/2; //In years
	
	if($interest_frequency_html == "annually") $interest_frequency = 1/1; //In years
	if($interest_frequency_html == "bi-weekly") $interest_frequency = 1/(365/14); //In years
	if($interest_frequency_html == "daily") $interest_frequency = 1/365; //In years
	if($interest_frequency_html == "monthly") $interest_frequency = 1/12; //In years
	if($interest_frequency_html == "weekly") $interest_frequency = 1/(365/7); //In years
	if($interest_frequency_html == "quarterly") $interest_frequency = 1/4; //In years
	if($interest_frequency_html == "semi-annually") $interest_frequency = 1/2; //In years
	
	$term_interest = $amount*$interest_rate/100; //Generally Annual Interest. If Principal = 5000, R = 10% monthly then I = Rs.500 monthly


	//for 0% loans - to divide the amount equally among installments
	if($interest_rate == 0)
	{
		$interest_calculation_method = "Simple Interest";
	}
	
	//console.log("1");
	$total_interest = ($term_interest * $payment_frequency * $installments / $interest_frequency); // 500 * 1(yearly) / (1/12) = 12000
	console.log("Total Interest: "+$total_interest);
	
	if($payment_frequency_html == "payday")
	{
		var payday_days = ($("#disbursement1_first_payment_date").datepicker('getDate').getTime() - $("#application1_date").datepicker('getDate').getTime())/86400000;
		$total_interest *= payday_days;
		//console.log(payday_days+" - "+$total_interest);
	}
	
	$emi_interest = $total_interest / $installments;
	
	//Final variables to be used
	if($interest_calculation_method != "Compound Interest" || $payment_frequency_html == "payday")
	{}
	else
	{
		//this is actually reducing interest and not compound interest
		var $pro_rated_interest_rate = $interest_rate*(1/$interest_frequency)*$payment_frequency;
		
		
		
		//needed when pay and int freqs are different. If they are same this wont do anything.
		var $interest_rate = $pro_rated_interest_rate;

		//var $annuity = Math.round((1-1/(Math.pow((1+$interest_rate/100), $installments))) / ($interest_rate/100)*10000)/10000;
		var $annuity = (1-1/(Math.pow((1+$interest_rate/100), $installments))) / ($interest_rate/100);
		console.log("Annuity: "+$annuity);
		
		//this below is the installment amount
		var $compound_installment = Math.round($amount/$annuity*100)/100;
		//console.log($compound_installment);
		
		var $os_principal = $amount;

		//Generate the payment schedule TRs
		if($("#giveloan_form").length)
			$(".ps_entry").remove();
		else
			$("#payment_schedule1_entry").html("");
		
		

		/*	
		for($i = 1; $i <= $installments; $i++)
		{
			if($("#giveloan_form").length)
			{
				//$("#payment_schedule1_entry tr:first-child").after($ps_template);
			}
			else
			{
				//$("#payment_schedule1_entry").append($ps_template);
			}
		}
		*/



		//$(".new_installments:first, .new_installments_fee:first").hide();
		//$(".new_installments:first, .new_installments_fee:first").show();
		$(".new_installments, .new_installments_fee").not(":visible").remove();
		for(var i = 0; i <= $installments-1; i++)
		{
			var $compound_interest = Math.round($os_principal*$interest_rate/100*100)/100;
			var $compound_principal = Math.round(($compound_installment - $compound_interest)*100)/100;
			$os_principal -= $compound_principal;
			
			//last installment
			if(i == $installments-1)
			{
				$compound_principal = Math.round(($compound_principal + $os_principal)*100)/100;
				//$compound_interest = Math.round(($compound_installment - $compound_principal)*100)/100;
			}
			
			$("input[name='principal[]']").eq(i).val($compound_principal);
			
			var total_i=parseFloat($("input[name='interest[]']").eq(i).val()) + $compound_interest;
			//var total_i=$compound_interest;
			total_i=total_i.toFixed(2);

			$("input[name='interest[]']").eq(i).val(total_i);
			//$("input[name='interest[]']").eq(i).val($compound_interest);
			
			//$("input[name='late_fee[]']").eq(i).val(parseFloat($("input[name='late_fee[]']").eq(i).val()) + 60 );
			console.log($compound_principal+"  "+$compound_interest)
		}
	}
	
	
	show_total();
	
	
	//Re-initialise datepicker controls for the payment schedule section
	//init_datepicker();
}
	
	
	function calculate_consolidation2()
	{
		$(".new_installments").remove();
		$(".footer_row").remove();

		
		$installments = $("#consolidate_add_form #installments").val();
		$principal = $("#os_principal").val();
		//$interest = parseFloat($("#os_interest").val())||0 + parseFloat($("#os_late_interest").val())||0;
		if($("#calculation_method").val() == "ci"){
			$interest = parseFloat($("#os_interest").val())||0;
		}else{
			$interest = parseFloat($("#os_interest").val())||0 + parseFloat($("#os_late_interest").val())||0;
		}			
		
		$late_fee = $("#os_late_fee").val();
		$late_interest = $("#os_late_interest").val();
		$contract_variation_fee = $("#os_contract_variation_fee").val();
		$partial_principal_payment = $("#partial_principal_payment").html() == null ? 0 : parseFloat($("#partial_principal_payment").html());
		$partial_interest_payment = $("#partial_interest_payment").html() == null ? 0 : parseFloat($("#partial_interest_payment").html());
		
		$ps_principal = Math.round(($principal)/$installments*100)/100;
		$ps_interest = Math.round(($interest)/$installments*100)/100;
		$ps_late_fee = Math.round($late_fee/$installments*100)/100;
		$ps_late_interest = Math.round($late_interest/$installments*100)/100;
		$ps_contract_variation_fee = Math.round($contract_variation_fee/$installments*100)/100;
		
		if($("#calculation_method").val() == "rs")
		{
			$last_ps_principal = $principal;
			$ps_principal = 0;
		}
		else
			$last_ps_principal = $ps_principal;
		
		$last_ps_interest = $ps_interest;
		$last_ps_late_fee = $ps_late_fee;
		$last_ps_late_interest = $ps_late_interest;
		$last_ps_contract_variation_fee = $ps_contract_variation_fee;
		
		if($ps_principal*$installments != $principal && $("#calculation_method").val() != "rs") 
		$last_ps_principal = Math.round(($ps_principal + ($principal - $ps_principal*$installments))*100)/100;
		
		if($ps_interest*$installments != $interest) 
		$last_ps_interest = Math.round(($ps_interest + ($interest - $ps_interest*$installments))*100)/100;
		
		if($ps_late_fee*$installments != $late_fee) 
		$last_ps_late_fee = Math.round(($ps_late_fee + ($late_fee - $ps_late_fee*$installments))*100)/100;
		
		if($ps_late_interest*$installments != $late_interest) 
		$last_ps_late_interest = Math.round(($ps_late_interest + ($late_interest - $ps_late_interest*$installments))*100)/100;
		
		if($ps_contract_variation_fee*$installments != $contract_variation_fee) 
		$last_ps_contract_variation_fee = Math.round(($ps_contract_variation_fee + ($contract_variation_fee - $ps_contract_variation_fee*$installments))*100)/100;
		
		//console.log($ps_principal);
		//console.log($last_ps_principal);
		/*
		Template

		<tr class=\"new_installments\">
			<th class=\"entrylabel\"><label>Date</label></th>
			<td class=\"control_holder colspan1\" colspan=\"1\">
				<table class=\"control_grid\">
					<tr>
						<td><input type=\"text\" name=\"date[]\" value=\"\" class=\"datepicker\" autocomplete=\"off\" data-format=\"dd-mm-yy\" style=\"width:65px;\"></td>
					</tr>
				</table>
			</td>
			<th class=\"entrylabel\"><label>Principal</label></th>
			<td class=\"control_holder colspan1\" colspan=\"1\">
				<table class=\"control_grid\">
					<tr>
						<td><input type=\"text\" name=\"principal[]\" value=\"\" class=\"validate[]\" style=\"width:65px;\"></td>
					</tr>
				</table>
			</td>
			<th class=\"entrylabel\"><label>Interest</label></th>
			<td class=\"control_holder colspan1\" colspan=\"1\">
				<table class=\"control_grid\">
					<tr>
						<td><input type=\"text\" name=\"interest[]\" value=\"\" class=\"validate[]\" style=\"width:65px;\"></td>
					</tr>
				</table>
			</td>
			<th></th><td></td>
		</tr> 
		<tr class=\"new_installments new_installments_fee\">
			<!--<th class=\"entrylabel\"><label>Late Fee</label></th>
			<td class=\"control_holder colspan1\" colspan=\"1\">
				<table class=\"control_grid\">
					<tr>
						<td><input type=\"text\" name=\"late_fee[]\" value=\"\" class=\"validate[]\" style=\"width:65px;\"></td>
					</tr>
				</table>
			</td>-->
			<th class=\"entrylabel\"><label>Late Interest</label></th>
			<td class=\"control_holder colspan1\" colspan=\"1\">
				<table class=\"control_grid\">
					<tr>
						<td><input type=\"text\" name=\"late_interest[]\" value=\"\" class=\"validate[]\" style=\"width:65px;\"></td>
					</tr>
				</table>
			</td>
			<th class=\"entrylabel\"><label>Variation</label></th>
			<td class=\"control_holder colspan1\" colspan=\"1\">
				<table class=\"control_grid\">
					<tr>
						<td><input type=\"text\" name=\"contract_variation_fee[]\" value=\"\" class=\"validate[]\" style=\"width:65px;\"></td>
					</tr>
				</table>
			</td>
			<th></th><td></td>
		</tr>
		*/
		
		//$template = "<tr class=\"new_installments\"><th class=\"entrylabel\"><label>Date</label></th><td class=\"control_holder colspan1\" colspan=\"1\"><table class=\"control_grid\"><tr><td><input type=\"text\" name=\"date[]\" value=\"\" class=\"datepicker\" autocomplete=\"off\" data-format=\"dd-mm-yy\" style=\"width:65px;\"></td></tr></table></td><th class=\"entrylabel\"><label>Principal</label></th><td class=\"control_holder colspan1\" colspan=\"1\"><table class=\"control_grid\"><tr><td><input type=\"text\" name=\"principal[]\" value=\"\" class=\"validate[]\" style=\"width:65px;\"></td></tr></table></td><th class=\"entrylabel\"><label>Interest</label></th><td class=\"control_holder colspan1\" colspan=\"1\"><table class=\"control_grid\"><tr><td><input type=\"text\" name=\"interest[]\" value=\"\" class=\"validate[]\" style=\"width:65px;\"></td></tr></table></td><th></th><td></td></tr> <tr class=\"new_installments new_installments_fee\"><th class=\"entrylabel\"><label>Variation</label></th><td class=\"control_holder colspan1\" colspan=\"1\"><table class=\"control_grid\"><tr><td><input type=\"text\" name=\"contract_variation_fee[]\" value=\"\" class=\"validate[]\" style=\"width:65px;\"></td></tr></table></td><th></th><td></td><th></th><td></td><th></th><td></td></tr>";
		$template = "<tr class=\"new_installments\"><th class=\"entrylabel\"><label>Date</label></th><td class=\"control_holder colspan1\" colspan=\"1\"><table class=\"control_grid\"><tr><td><input type=\"text\" name=\"date[]\" value=\"\" class=\"datepicker\" autocomplete=\"off\" data-format=\"dd-mm-yy\" style=\"width:65px;\"></td></tr></table></td><th class=\"entrylabel\"><label>Principal</label></th><td class=\"control_holder colspan1\" colspan=\"1\"><table class=\"control_grid\"><tr><td><input type=\"text\" name=\"principal[]\" value=\"\" class=\"validate[]\" style=\"width:65px;\"></td></tr></table></td><th class=\"entrylabel\"><label>Interest</label></th><td class=\"control_holder colspan1\" colspan=\"1\"><table class=\"control_grid\"><tr><td><input type=\"text\" name=\"interest[]\" value=\"\" class=\"validate[]\" style=\"width:65px;\"></td></tr></table></td><th></th><td></td></tr> <tr class=\"new_installments new_installments_fee\"><th class=\"entrylabel\"><label>Late Fee</label></th><td class=\"control_holder colspan1\" colspan=\"1\"><table class=\"control_grid\"><tr><td><input type=\"text\" name=\"late_fee[]\" value=\"\" class=\"validate[]\" style=\"width:65px;\"></td></tr></table></td><th class=\"entrylabel\"><label>Late Interest</label></th><td class=\"control_holder colspan1\" colspan=\"1\"><table class=\"control_grid\"><tr><td><input type=\"text\" name=\"late_interest[]\" value=\"\" class=\"validate[]\" style=\"width:65px;\"></td></tr></table></td><th class=\"entrylabel\"><label>Variation</label></th><td class=\"control_holder colspan1\" colspan=\"1\"><table class=\"control_grid\"><tr><td><input type=\"text\" name=\"contract_variation_fee[]\" value=\"\" class=\"validate[]\" style=\"width:65px;\"></td></tr></table></td><th></th><td></td><th></th><td></td></tr>";

		$footer = "<table class='footer_row' width='100%'><tr><th><b>Principal</b></th><th><b>Interest</b></th><th><b>LF</b></th><th><b>LI</b></th><th><b>Total</b></th></tr>";
		$footer+= "<tr><th class='total_principal'></th><th class='total_interest'></th><th class='total_lf'></th><th class='total_li'></th><th class='total_total'></th></tr></table>";


		for(var $i = 1; $i <= $installments; $i++)
		{
			$("#installments").parents(".entry").append($template);
		}
		//append template once more if there is partial prepayment
		if($partial_principal_payment > 0 || $partial_interest_payment > 0)
		{
			$("#installments").parents(".entry").append($template);
			$(".new_installments:first, .new_installments_fee:first").hide();
		}
		//$(".input_section_fields").append($footer);
		$date = $("#first_payment_date").val();
		$format = $("#next_ps_date").attr("data-format");
	
		$payment_interval = $("#payment_frequency_id option:selected").html();
	
		$date_array = $date.split("-");
		$format_array = $format.split("-");
		
		if($date)
		{
			for($i = 0; $i < $format_array.length; $i++)
			{
				if($format_array[$i] == "yyyy" || $format_array[$i] == "yy")
				{
					$year = $date_array[$i];
				}
				else if($format_array[$i] == "mm")
				{
					$month = $date_array[$i];
					if($month.charAt(0) == "0")
					{
						$month = $month.charAt(1);
					}
					$month = $month - 1;
				}
				else if($format_array[$i] == "dd")
				{
					$day = $date_array[$i];
					if($day.charAt(0) == "0")
					{
						$day = $day.charAt(1);
					}
				}
			}
		}
		$date_object = new Date ( $year, $month, $day );
		
		/*--------------------------------------
		Calculating year2 and stuff for biweekly
		--------------------------------------*/
		//$format2 = $("#disbursement1_second_payment_date").attr("data-format"); //For bi-weekly
		$format2_array = $format_array;
		
		if(!$("#disbursement1_second_payment_date").val())
		{
			$date_object.setDate($date_object.getDate()+15);
			$payment_day = $date_object.getDate();
			if($payment_day < 10) $payment_day = "0"+$payment_day;
			$payment_month = $date_object.getMonth()+1;
			if($payment_month < 10) $payment_month = "0"+$payment_month;
			$payment_year = $date_object.getFullYear();
			$second_date = new Array();
			for($i1 = 0; $i1 < $format2_array.length; $i1++)
			{
				if($format2_array[$i1] == "yyyy" || $format2_array[$i1] == "yy") $second_date[$i1] = $payment_year;
				else if($format2_array[$i1] == "mm") $second_date[$i1] = $payment_month;
				else if($format2_array[$i1] == "dd") $second_date[$i1] = $payment_day;
			
			}
			$second_date = $second_date.join("-");
			$("#disbursement1_second_payment_date").val($second_date).trigger("change");
		}
		$date2 = $second_date; //For bi-weekly
		$date2_array = $date2.split("-"); //For bi-weekly
		for($i = 0; $i < $format2_array.length; $i++)
		{
			if($format2_array[$i] == "yyyy" || $format2_array[$i] == "yy")
			{
				$year2 = $date2_array[$i];
			}
			else if($format2_array[$i] == "mm")
			{
				$month2 = $date2_array[$i];
				if($month2.charAt(0) == "0")
				{
					$month2 = $month2.charAt(1);
				}
				$month2 = $month2 - 1;
			}
			else if($format2_array[$i] == "dd")
			{
				$day2 = $date2_array[$i];
				if($day2.charAt(0) == "0")
				{
					$day2 = $day2.charAt(1);
				}
			}
		}
		/*--------------------------------------
		Calculating year2 and stuff for biweekly
		--------------------------------------*/
	
	
	
		$(".new_installments").not(".new_installments_fee").each(function($index){
			$this = $(this);
			$fee_row = $(".new_installments_fee").eq($index)
			//console.log($index+" - "+$installments)
			if($index == 0 && ($partial_principal_payment > 0 || $partial_interest_payment > 0)) //first installment
			{
				var yd = new Date();
				yd.setDate(yd.getDate() - 1);
				
				var curr_date = yd.getDate();
				if(curr_date < 10) curr_date = "0"+curr_date;
				
				var curr_month = yd.getMonth() + 1; //Months are zero based
				if(curr_month < 10) curr_month = "0"+curr_month;
				
				var curr_year = yd.getFullYear();
				var curr_full_date = curr_date+"-"+curr_month+"-"+curr_year;
				$this.find("input[name='date[]']").val(curr_full_date);
				
				$this.find("input[name='principal[]']").val($partial_principal_payment);
				$this.find("input[name='interest[]']").val($partial_interest_payment);
				return;
				//$this.find("input[name='interest[]']").val($partial_interest_payment);
			}
			else if($index != $installments-1) //all isntallments except the last
			{
				$this.find("input[name='principal[]']").val($ps_principal);
				$this.find("input[name='interest[]']").val($ps_interest);
				
				$fee_row.find("input[name='late_fee[]']").val($ps_late_fee);
				$fee_row.find("input[name='late_interest[]']").val($ps_late_interest);
				$fee_row.find("input[name='contract_variation_fee[]']").val($ps_contract_variation_fee);
			}
			else //last installment
			{
				//alert("last installment");
				$this.find("input[name='principal[]']").val($last_ps_principal);
				$this.find("input[name='interest[]']").val($last_ps_interest);
				
				$fee_row.find("input[name='late_fee[]']").val($last_ps_late_fee);
				$fee_row.find("input[name='late_interest[]']").val($last_ps_late_interest);
				$fee_row.find("input[name='contract_variation_fee[]']").val($last_ps_contract_variation_fee);
			}
			
			if($partial_principal_payment > 0) $index = $index - 1;
			if($index%2 != 0 && $payment_interval == "bi-weekly" && $biweekly_calculation_method == "automatic")
			{
				$date_object = new Date ( $year2, $month2, $day2 );
			}
			else
			{
				$date_object = new Date ( $year, $month, $day );
			}
			
			
			if($payment_interval == "monthly")
			{
				$date_object.setMonth($date_object.getMonth()+$index);
			}
			else if($payment_interval == "daily")
			{
				$date_object.setDate($date_object.getDate()+$index);
			}
			else if($payment_interval == "annually")
			{
				$date_object.setFullYear($date_object.getFullYear()+$index);
			}
			else if($payment_interval == "bi-weekly")
			{
				if($biweekly_calculation_method == "automatic")
				{
					$date_object.setMonth($date_object.getMonth()+parseInt($index/2));
				}
				else
				{
					$date_object.setDate($date_object.getDate()+$index*14);
				}
			}
			else if($payment_interval == "weekly")
			{
				$date_object.setDate($date_object.getDate()+$index*7);
			}
			$payment_day = $date_object.getDate();
			if($payment_day < 10) $payment_day = "0"+$payment_day;
			$payment_month = $date_object.getMonth()+1;
			if($payment_month < 10) $payment_month = "0"+$payment_month;
			$payment_year = $date_object.getFullYear();
			$payment_date = new Array();
			for($i1 = 0; $i1 < $format_array.length; $i1++)
			{
				if($format_array[$i1] == "yyyy" || $format_array[$i1] == "yy") $payment_date[$i1] = $payment_year;
				else if($format_array[$i1] == "mm") $payment_date[$i1] = $payment_month;
				else if($format_array[$i1] == "dd") $payment_date[$i1] = $payment_day;
			
			}
			$this.find("input[name='date[]']").val($payment_date.join("-"));
		})
		
		//Re-initialise datepicker controls for the payment schedule section
		init_datepicker();
		if($("#calculation_method").val() == "ci")
		{
			calculate_consolidation4();
		}else{
			show_total();
		}
		
		
	}
	
	function show_total(){
		var total_principal=0;
		var total_interest=0;
		var total_lf=0;
		var total_li=0;
		var total_total=0;
		
		$(".new_installments:visible").not(".new_installments_fee").each(function($index){
			$this = $(this);
			total_principal=total_principal + parseFloat($this.find("input[name='principal[]']").val());
			total_interest=total_interest + parseFloat($this.find("input[name='interest[]']").val());
			//total_lf=total_lf + parseFloat($this.find("input[name='late_fee[]']").val());
			//total_li=total_li + parseFloat($this.find("input[name='late_interest[]']").val());
			
		})	
		$(".input_section_fields").find("input[name='late_fee[]']").each(function($index){
			$this = $(this);
			if($.trim($this.val())!='')
			total_lf=total_lf + parseFloat($this.val());
		})	
		$(".input_section_fields").find("input[name='late_interest[]']").each(function($index){
			$this = $(this);
			if($.trim($this.val())!='')
			total_li=total_li + parseFloat($this.val());
		})	

		total_total=total_principal + total_interest + total_lf + total_li;
		$('.total_principal').text(total_principal.toFixed(2));
		$('.total_interest').text(total_interest.toFixed(2));
		$('.total_lf').text(total_lf.toFixed(2));
		$('.total_li').text(total_li.toFixed(2));
		$('.total_total').text(total_total.toFixed(2));
	}
	
	$(".repayment_entry_form #principal, .repayment_entry_form #interest, .repayment_entry_form #legal_fee, .repayment_entry_form #acceptance_fee, .repayment_entry_form #contract_variation_fee, .repayment_entry_form #cheque_dishonoured_fee, .repayment_entry_form #termination_fee, .repayment_entry_form #renewal_fee, .repayment_entry_form #late_interest, .repayment_entry_form #late_fee").change(function(){
		calculate_repayment_total();
	})
	$(".bad_debt_recovery_entry_form #principal, .bad_debt_recovery_entry_form #interest, .bad_debt_recovery_entry_form #legal_fee, .bad_debt_recovery_entry_form #acceptance_fee, .bad_debt_recovery_entry_form #contract_variation_fee, .bad_debt_recovery_entry_form #cheque_dishonoured_fee, .bad_debt_recovery_entry_form #termination_fee, .bad_debt_recovery_entry_form #renewal_fee, .bad_debt_recovery_entry_form #late_interest, .bad_debt_recovery_entry_form #late_fee, .bad_debt_recovery_entry_form #permit_fee").change(function(){
		calculate_repayment_total();
	})
	
	// #disbursement1_loan_plan_id, 
	$biweekly_calculation_method = "<?php echo $biweekly_calculation_method; ?>";
	$("#disbursement1_second_payment_date").attr("disabled", true).hide();
	$("#disbursement1_installment_count, #disbursement1_payment_frequency_id, #disbursement1_first_payment_date, #disbursement1_second_payment_date, #loan_plan1_interest_rate, #loan_plan1_interest_frequency_id, #loan_plan1_interest_calculation_method_id, #application1_date").change(function(){
		if($("#disbursement1_payment_frequency_id option:selected").html() == "bi-weekly" && $biweekly_calculation_method == "automatic")
		{
			$("#disbursement1_second_payment_date").attr("disabled", false).show();
		}
		else
		{
			$("#disbursement1_second_payment_date").attr("disabled", true).hide();
		}

		if($("#disbursement1_payment_frequency_id option:selected").html() == "payday")
		{
			$("#disbursement1_installment_count").val("1");
			$('#loan_plan1_interest_frequency_id option:contains("annually")').attr('selected','selected');
		}

		calculate_payment_schedule();
	})
	
	$("#disbursement1_cash_payment").attr("disabled", true).hide();
	$("#disbursement1_book_id1").change(function(){
		if($(this).children("option:selected").html() == "Cash Book")
		{
			calculate_cash_payment();
		}
		else
		{
			//$("#disbursement1_book2_amount").val(0);
		}
	})
	
	
	$("input[name='payment_schedule1_principal[]'], input[name='payment_schedule1_interest[]']").live("change", function(){
		calculate_emi_total();
		calculate_payment_schedule_total();
	});
	
	$("#disbursement1_amount").change(function(){
		calculate_fee();
		calculate_cash_payment();
		calculate_payment_schedule();
		calculate_emi_total();
	});
	
	if($("#payer_type_id").val() != 3)
	{
		$("#OtherPayerDetails_input_section").hide();
	}
	
	$("#payer_type_id").live("change", function(){
		if($(this).val() == 3)
		{
			$("#OtherPayerDetails_input_section").show('slow');
		}
		else
		{
			$("#OtherPayerDetails_input_section").hide('slow');
		}
	})
	
	if($("#repayment_add_form input[name=date]").val() || $("#bad_debt_recovery_add_form input[name=date]").val())
	{
		calculate_repayment();
	}
	
	$("#repayment_add_form #principal, #bad_debt_recovery_add_form #principal").change(function(){
		$("#close_notice").remove();
		if(parseFloat($(this).val()) == parseFloat($("#total_os_principal").html()))
		{
			$notice = "<strong id='close_notice' style='padding-left: 10px;'>No Outstanding Principal after this repayment. Would you like to close this loan ?</strong>";
			$("input[name='close_loan']").first().parent().append($notice);
			$(".repayment_entry_form input[name='close_loan']").filter('[value=1]').attr('checked', true);
			$(".bad_debt_recovery_entry_form input[name='close_loan']").filter('[value=1]').attr('checked', true);
		}
		else
		{
			$(".repayment_entry_form input[name='close_loan']").filter('[value=0]').attr('checked', true);
			$(".bad_debt_recovery_entry_form input[name='close_loan']").filter('[value=0]').attr('checked', true);
		}
		
		calculate_repayment_total();
	})
	
	$("#disbursement1_entry").children().children("tr").slice(0,4).css("background", "#6A9FE8");
	
	$("#loan_plan1_interest_calculation_method_id").change(function(){
		if($(this).val() == "2") $("#payment_schedule1_entry, #disbursement1_installment_count").hide();
		else $("#payment_schedule1_entry, #disbursement1_installment_count").show();
	})
	
	if($("#loan_plan1_interest_calculation_method_id").val() == "2")
	{
		$("#payment_schedule1_entry, #disbursement1_installment_count").hide();
	}
	
	//$("#application1_loan_status_id, #application1_loan_status_date").hide();
	
	//calculate_payment_schedule();
	calculate_emi_total();
	if($("input[name='payment_schedule1_principal[]']").length && $("#disbursement1_payment_frequency_id option:selected").html() != "Select")
	{
		calculate_payment_schedule();
		calculate_payment_schedule_total();
	}
	
	//Api request for interview module
	$(".api_fetch").click(function(){
		$(".credit_report_url").hide();
		$uid = $("#api_uid").val();

		if($uid == "")
		{
			alert("No Identification Number entered.");
		}
		else
		{
			var $this = $(this);
			$this.parents(".site_data").children(".api_data").html("Loading...");
			$id = $this.attr("rel");
			$.ajax({
				url: site_url("interview/index/")+$id+"/"+$uid, 
				type: "GET", 
				timeout: 900000, 
				success: function(data){
					if(data)
					{
						$this.parents(".site_data").children(".api_data").html(data);
					}
					else
					{
						$this.parents(".site_data").children(".api_data").html("No Results Found");
					}
					$(".credit_report_url").each(function(){
						var $url = $(this).attr("data-url") + "&ID="+$uid;
						$(this).attr("href", $url).show();
					})
				}, 
				error: function(a,b,c){
					$this.parents(".site_data").children(".api_data").html(b);
				}
			});
		}
		
		return false;
	});

	$(".qmle_input").keypress(function(){
		$qmle_url = $(".credit_report_url.qmle").attr("data-url");
		$qmld_url = $(".credit_report_url.qmld").attr("data-url");

		var postal_code = $("#qmle_postal_code").val();
		var loan_amount = $("#qmle_loan_amount").val();
		var unit_no = $("#qmle_unit_no").val();
		var $uid = $("#api_uid").val();
		
		var $final_qmle_url = $qmle_url+"&PostalCode="+postal_code+"&UnitNo="+unit_no+"&LoanAmt="+loan_amount+"&ID="+$uid;
		var $final_qmld_url = $qmld_url+"&PostalCode="+postal_code+"&UnitNo="+unit_no+"&LoanAmt="+loan_amount+"&ID="+$uid;

		$(".credit_report_url.qmle").attr("href", $final_qmle_url);
		$(".credit_report_url.qmld").attr("href", $final_qmld_url);
	})

	$(".un_search").click(function(){
		var module = $(this).attr("data-module");
		$("#un_results .api_data").html("Loading...");

		if($("#giveloan_form").length && $("#un_results").width() == 0)
		{
			$("#interview_results").animate({width: "0%"}, 250);
			$("#un_results").animate({width: "35%"}, 250);
			if($("#interview_results").not(":visible"))
				$("#disbursement_form").animate({width: "65%", marginLeft: 0}, 200);
		}
		
		if(module == "corporate_borrower1") var bname = $("#"+module+"_contact_person").val();
		else var bname = $("#"+module+"_name").val();
		
		/* bail out early if we dont have a value to search */
		if(typeof bname === 'undefined' || bname.length <= 0){
			
			/* remove match content and google search button */
			$("#un_results .api_data").html("");
			$(".search_on_google").remove();
			
			return false;
		}

		$(".search_on_google").remove();
		var google_url = "https://www.google.com/search?q="+bname;
		$(".un_search_results .api_data").before("<div class='search_on_google' style='padding: 5px;'><a style='background: #a00; padding: 5px; font-weight: bold; color: white;' href='"+google_url+"' target='_blank'>Click here to search "+bname+" on Google</a></div>");
		window.open(google_url);

		// $.post(site_url("interview/un_search/")+bname, function(data){
		$.post(site_url("interview/un_search?s="+bname), function(data){
			$(".un_search_results .api_data").html(data);

			var $un_search_remarks = $("#disbursement1_un_search_remarks").val()+$(data).find(".un_search_datetime").html()+" >> "+"Searched: "+bname+". ["+module+"] Exact count: "+$(data).find(".exact_un_search_count").html()+", Similar count: "+$(data).find(".similar_un_search_count").html()+"\n";
			$("#disbursement1_un_search_remarks").val($un_search_remarks);
			
			/* store exact match count so we can check and prompt the user to continue to submit loan if count is greater than 0 */
			$("#disbursement1_un_search_remarks").data('exact_match', $(data).find(".exact_un_search_count").html());
			
			//$("#disbursement1_un_search_datetime").val($(data).find(".un_search_datetime").html());

			if(module == "borrower1" || module == "corporate_borrower1")
				$("#giveloan_form #submit_form").removeClass("disabled");
		});
	})
	
	$("#borrower1_name").keyup(function(){
		<!-- $("#giveloan_form #submit_form").addClass("disabled"); -->
	})

	$("#corporate_borrower1_company_name, #corporate_borrower1_uid").keyup(function(){
		$("#giveloan_form #submit_form").removeClass("disabled");
		if($(this).val().length == 0)
		{
			<?php if (get_option('12Lend_default_late_fee')) { 
				$default_late = get_option('12Lend_default_late_fee');
				?> 
				$(".giveloan3 #disbursement1_late_fee").val(<?php echo $default_late;?>);
			<?php } else { ?>

			$(".giveloan3 #disbursement1_late_fee").val("60");

			<?php } ?>
			
			//$(".giveloan3 #disbursement1_late_fee").val("60");
			$(".giveloan3 #loan_plan1_late_fee_percent").val("");
		}

	})
	
	$("#api_fetch_all").click(function(){
		var $uid = $("#api_uid").val();

		//alphanumeric check
		//if(!$uid.match(/[a-zA-Z].*/) || !$uid.match(/\d.*/) && false)
		//{
		//	alert("Identification number - "+$uid+" - must contain at least 1 digit and 1 alphabet.");
		//	return false;
		//}
		
		// if($uid.length < 6 || $uid.length > 20)
		// {
		// 	alert("Identification number must have 6 - 20 characters.");
		// 	return false;
		// }

		if($uid == "")
		{
			alert("No Identification Number entered.");
		}
		else
		{
			if($("#giveloan_form").length && $("#interview_results").width() == 0)
			{
				$("#interview_results").animate({width: "35%"}, 250);
				$("#un_results").animate({width: "0%"}, 250);
				if($("#un_results").not(":visible"))
					$("#disbursement_form").animate({width: "65%", marginLeft: 0}, 200);
			}

			$("#interview_results .api_data").html("");

			var $manual_mlas_interview = <?php echo $manual_mlas_interview; ?>;
		
			if($manual_mlas_interview)
			{
				$(".api_fetch").not(".mlas").trigger("click");
			}
			else
				$(".api_fetch").trigger("click"); 
		}
		
		return false;
	});
	
	//Demand Letter
	$(".demand_letter_entry_form #application_id, .demand_letter_entry_form #date").change(function()
	{
		calculate_repayment();
		window.setTimeout("calculate_demand_letter_total()",4000);
	});
	$(".demand_letter_entry_form #principal, .demand_letter_entry_form #interest, .demand_letter_entry_form #late_fee, .demand_letter_entry_form #late_interest, .demand_letter_entry_form #other_permit_fee").change(function()
	{
		calculate_demand_letter_total();
	});
	if($(".repayment_entry_form #amount").length || $(".repayment_entry_form #amount").length)
	{
		calculate_repayment_total();
	}
	
	
	$("#payment_schedule_edit_form #disbursement_id").change(function(){
		display_remarks();
	});
	if($("#payment_schedule_edit_form #disbursement_id").length) display_remarks();
	
	//Hide Rest Schedule on old regulations form
	if($("#loan_plan1_interest_calculation_method_id option:contains('Rest Schedule')").length && window.location.href.indexOf("application_june") == -1)
	{
		//$("#loan_plan1_interest_calculation_method_id option:contains('Rest Schedule')").remove();
	}
	//Hide normal REST on new regulations form
	if($("#loan_plan1_interest_calculation_method_id option:contains('Rest Schedule')").length && window.location.href.indexOf("application_june") != -1)
	{
		$("#loan_plan1_interest_calculation_method_id option").each(function(){
		//	if($(this).html() == "Rest") $(this).remove();
		})
	}
	
	//Caveat letter
	$(".caveat_letter_entry_form #application_id").change(function(){
		var $application_id = $(this).val();
		$url = "caveat_letter/get_borrower_address/"+encodeURIComponent($application_id);
		$.post(site_url($url), function(data){
			$(".caveat_letter_entry_form #property_address").html(data);
		});
	})
	
	//Remarks tooltip
	$(".show_remarks").live("mouseenter", function(){
		var text = $(this).attr("data-title");
		$(this).append("<span class='remarks_tooltip' style='position: absolute; background: #fff; padding: 5px; border: 1px solid #ccc; top: 100%; left: 0; z-index: 1;'>"+text+"</span>");
	});
	$(".show_remarks").live("mouseleave", function(){
		$(".remarks_tooltip").remove();
	});
	
	/*
	//Context menu chrome hack - add padding in footer to provice space to context manu and info menu
	$("span.context_menu_on").click(function(){
		var $this = $(this);
		function menu_hack(){
			var menu = $this.parents(".context_menu").children("div");
			if(menu.length)
			{
				var overflowing_height = 0;
				var top = menu.offset().top;
				var height = menu.height();
				var document_height = $(document).height();
				//console.log(top+height);
				//console.log(document_height);
				var adjust = top+height-document_height;
				if(adjust > 0)
				{
					$("#footer").css("paddingBottom", adjust+"px");
				}
			}
		}
		setTimeout(menu_hack, 250);
	})
	*/
	
	function display_remarks()
	{
		var $disbursement_id = $("#payment_schedule_edit_form #disbursement_id").val();
	
		$.get(site_url("payment_schedule/get_remarks/"+encodeURIComponent($disbursement_id)), function(data){
			$(".history_information").html(data);
		})
	}
	
	
})
//IRR and EIR calculation methods
//Referred from http://finance.thinkanddone.com/finding_irr_with_nfv_equation_using_newton_raphson_method.html
function irr($flows, $seed)
{
	//console.log($flows);
	$steps = $flows.length;
	var $fx = 0;
	var $fx1 = 0;
	//var $seed = 0.1; //10% to start testing
	for(var $i = 0; $i < $steps; $i++)
	{
		$fx += $flows[$i]*Math.pow((1+$seed), ($steps-$i));
		//console.log($flows[$i]+"*"+(1+$seed)+"^"+($steps-$i)+" = "+($flows[$i]*Math.pow((1+$seed), ($steps-$i))));
		$fx1 += ($steps-$i)*$flows[$i]*Math.pow((1+$seed), ($steps-$i-1));
		//console.log(($steps-$i)*$flows[$i]+"*"+"("+(1+$seed)+")^("+($steps-$i-1)+")");
	}
	//console.log("FX: " + $fx + " FX1: " + $fx1);
	var $distraction = $fx/$fx1;
	//console.log("distraction: " + $distraction);
	var $seed1 = $seed - $distraction;
	if($distraction > 0.000001 || $distraction < 0)
	{
		if($seed1 < 0)
		{
			$seed1 = Math.round(Math.random()*100)/100;
			//console.log("random again: " + $seed1);
			return irr($flows, $seed1);
		}
		else
		{
			//console.log("again: " + $seed1);
			return irr($flows, $seed1);
		}
	}
	else
	{
		//console.log("done " + $seed);
		return $seed;
	}
}

function calculate_eir($flows, $payment_frequency)
{
	if($("#disbursement1_amount").val() <= 0 || $("#disbursement1_installment_count").val() <= 0 || !$("#disbursement1_eir").length)
		return;

	var $irr = irr($flows, 0.1)
	var $irr_rounded = Math.round($irr*10000)/100;
	//console.log($payment_frequency);
	var $eir = Math.pow((1+$irr), $payment_frequency)-1;
	var $eir_rounded = Math.round($eir*10000)/100;
	//console.log("IRR: " + $irr + " EIR: " + $eir);
	
	//Prashant: commented this on 8-5-3018 as suggested by Marcus. and set to fixed 47%
	
	$("#disbursement1_eir").val($eir_rounded);
	//$("#disbursement1_eir").val(47);
	
	$("#disbursement1_irr").val($irr_rounded);
}

//var $payment_frequency = 12;
//var $flows = new Array(-1000, 200, 200, 200, 200, 200, 200);

//get_eir($flows, $payment_frequency);

$(".show_slow_queries").click(function(){
	$(".slow_query_table").toggle();
})

if($("#dashboard_content").length)
{

	$url = "diagnose/dashboard_diagnostics/";
	$.post(site_url($url), function(data){
		if(data != "You are not authorised to perform this action(diagnose/dashboard_diagnostics)")
			$(".sidebar").append(data);
	});
}


$(".cm_declare_bad_debt, .cm_external_declare_bad_debt").click(function(){
	if(!confirm("Are you sure you want to do declare this loan bad?"))
		return false;
})
$(".cm_create_goodwill_entry, .cm_external_create_goodwill_entry").click(function(){
	if(!confirm("Are you sure you want to create a goodwill entry for this loan?"))
		return false;
})

$(".show-previous-searches").live("click", function(){
	$(".previous-searches").toggle();
})


$(".blocked").focus(function(){
	alert("not allowed");
	return false;
})


$(".main .dashboard_section").not(":first").find("li").appendTo($(".main .dashboard_section:first").find("ul"));

/*
date: 2015-12-03
author: Ryan
note: trigger this script everytime a dashboard page loads.
use: run delta to apply db updates. Also check if unique key is applied in borrowers
*/
if($('body.module_dashboard, body.page_glf').length) {
	$.get(site_url("delta"), function(data) {
	});
	//$.get(site_url("borrower/check_unique_key"), function(data) {
	$.get(site_url("diagnose/super_diagnostic"), function(data) {

		try{ data = $.parseJSON(data); }
		catch(err){}

		// do not continue on "for loop" if data is not an object
		if(typeof data != 'object') return;
		
		for(var k in data){
			var id = k.replace("_", "-");
			var html = '<div id="'+id+'" class="super-diagnostic">'+data[k]+'</div>';
			$('body.module_dashboard').prepend(html);
			$('#'+id).dialog({

			 modal: true,
			 width: 400, 
             resizable: false,
        	 draggable: false,
			 open: function() { 
			 	$('.ui-widget-overlay').addClass('custom-overlay');
			 	//$(".ui-dialog-titlebar-close").hide();
			 }            

         	});
		}

	});

	
	/*
	date: 2016-01-08
	author: Ryan
	note: temparily run URL fix to download SOA. Only run once after autogeneration of SOA.
	*/
	$.get(site_url("patch/fix_last_soa_download_link/1"), function(data) {
		// console.log(data);
	});
}

/*
date: 2016-04-05
author: Ryan
note: submit today's loans and repayments to mlcb
*/
if($('body.module_dashboard').length) {
	//$.get(site_url("patch/mlcb_submit_failed_loans_and_repayments_today"), function(data) { 
	//});
	
	//(2016-04-26)Ryan: //checks yesterday's cronlogs if there were crontasks executed 5mins or more. If there are, then send an email
	$.get(site_url("patch/check_cron_runtime"), function(data) { 
	});
}

$(".mlcb_application_entry_form #monthly_income").keyup(function(){
	//var m6 = $(this).val()*6;
	//$(".mlcb_application_entry_form #past_6m_income").val(m6);
})

var $enable_mlcb_integration = <?php echo $enable_mlcb_integration; ?>;
var $mode = $('#application_mode').val() || '';
if($enable_mlcb_integration && $mode == 'add') { 
	// var fields = ['borrower1_country_id', 'borrower1_identification_type_id', 'application1_loan_purpose_id', 'application1_loan_type_id', 'borrower1_name', 'uid_search', 'corporate_borrower1_company_name', 'corporate_borrower1_incorporation_number'];
	var fields = ['uid_search', 'corporate_borrower1_company_name', 'corporate_borrower1_incorporation_number'];
	for(var k in fields){
		$('#'+fields[k]).prop('readonly', true);
		if($('#'+fields[k]).prop('type')=="select-one") {
			$('#'+fields[k]).prop('disabled', true).addClass('select-disabled').after('<input type="hidden" name="'+fields[k]+'" id="'+fields[k]+'_hidden" value="'+$('#'+fields[k]).val()+'">');
		}
	}
}

/*
date: 2016-04-12
author: Ryan
note: show or hide other specialisation field in B1, B2, S1 and S2
*/
$('#borrower1_specialisation_code, #borrower2_specialisation_code, #surety1_specialisation_code, #surety2_specialisation_code, #surety3_specialisation_code, #surety4_specialisation_code, #borrower1_position_code, #borrower2_position_code, #surety1_position_code, #surety2_position_code, #surety3_position_code, #surety4_position_code').change(function(){
	var input_container = $(this).closest('.input-container');
	if($(this).val() == "OTHERS") {
		input_container.next('.input-container').removeClass('hidden');
	}
	else {
		input_container.next('.input-container').addClass('hidden');
	}
});

$(".mlcb_resubmit_form").dialog();
$(".mlcb_resubmit_form").dialog( "close" );
$(".mlcb_resubmit").click(function(){
	var id = $(this).attr("data-id");
	var dialog_class = ".mlcb_resubmit_form"+id;
	$(dialog_class).dialog("open");
	return false;
})

$("#sac_principal_preference, #sac_interest_preference, #sac_late_fee_preference, #sac_late_interest_preference").change(function(){
	var principal_preference = $("#sac_principal_preference").val();
	var interest_preference = $("#sac_interest_preference").val();
	var late_fee_preference = $("#sac_late_fee_preference").val();
	var late_interest_preference = $("#sac_late_interest_preference").val();

	$("#sac_principal_preference, #sac_interest_preference, #sac_late_fee_preference, #sac_late_interest_preference").each(function(){
		$(this).find("option").removeAttr("disabled");

		if(principal_preference && $(this).val() != principal_preference)
			$(this).find("option[value='"+principal_preference+"']").attr("disabled", "disabled");
		if(interest_preference && $(this).val() != interest_preference)
			$(this).find("option[value='"+interest_preference+"']").attr("disabled", "disabled");
		if(late_fee_preference && $(this).val() != late_fee_preference)
			$(this).find("option[value='"+late_fee_preference+"']").attr("disabled", "disabled");
		if(late_interest_preference && $(this).val() != late_interest_preference)
			$(this).find("option[value='"+late_interest_preference+"']").attr("disabled", "disabled");
	})
})

$("input[name=enable_single_amount_collection]").change(function(){
	if($(this).val() == "1")
		$("#sac_principal_preference, #sac_interest_preference, #sac_late_fee_preference, #sac_late_interest_preference").attr("class", "validate[required]");
	else
		$("#sac_principal_preference, #sac_interest_preference, #sac_late_fee_preference, #sac_late_interest_preference").attr("class", "validate[]");
})
$("#sac_principal_preference, #sac_interest_preference, #sac_late_fee_preference, #sac_late_interest_preference, input[name=enable_single_amount_collection]").trigger("change");

$(".mlcb_report_download").click(function(){
	var $link = $(this);
	setTimeout(function(){
		$link.attr("data-oldhref", $link.attr("href"));
	    $link.removeAttr("href");
	    console.log("123");
	}, 100);
});

/* Dashboard Green > left area 
$(".countbox ul").append(' \
	<li class="contain mlcb_PtsBal"> \
	  <span class="fr"<?php echo (floatval($mlcb_PtsBal)<50)? ' style="color:#AA4643;font-weight:bold;text-shadow: 0px 0px 4px rgba(255, 255, 255, 1);"': '' ?>>$<?php echo number_format(floatval($mlcb_PtsBal), 2, '.', ''); ?></span> \
	  <span class="fl"><a href="">MLCB Balance</a></span> \
	</li> \
').append(' \
	<li class="contain mlcb_FreSrc"> \
	  <span class="fr"><?php echo $mlcb_FreSrc; ?></span> \
	  <span class="fl"><a href="">MLCB free searches</a></span> \
	</li> \
'); */
if('<?php print $display_total_outstanding_principal;?>' !='0'){
$(".countbox ul").prepend(' \
	<li class="contain"> \
	  <span class="fr">$<?php echo number_format(floatval($total_outstanding_principal), 2, '.', ''); ?></span> \
	  <span class="fl"><a href="">Total Outstanding(Principal)</a></span> \
	</li> \
');

}

$(document).ready(function(){ 
	/* application >> view */
	if($('body.application').length) {
		// console.log('entering application scripts');
		$("a.cm_get_mandatory_report, a.cm_get_basic_report, a.cm_get_enhanced_report").click( function(){ 
			var message = '';
			if( $(this).is('.cm_get_mandatory_report') ) message = "Do you want to purchase the Mandatory Report from MLCB?";
			else if( $(this).is('.cm_get_basic_report') ) message = "Do you want to purchase the Basic Report from MLCB?";
			else if( $(this).is('.cm_get_enhanced_report') ) message = "Do you want to purchase the Enhanced Report from MLCB?";
			
			if(confirm( message )){ 
			
				/* check first if the file exists. if exists then download it from server else download a new copy from mlcb server. */
				var download_link = this.href,
					base_link = download_link.substring( download_link.indexOf('get_mlcb_report') ),
					link_parts = base_link.split('/');
					
				/* ajax. check if there is a report stored from the server */
				var request = {
					application_id: link_parts[1],
					type: link_parts[2],
				};
				$.post(site_url('application/has_mlcb_report'), request, function(data){
					if(data && data.exists)
						$('#session_message').html( '<ul class="message_info"><li>You are downloading a previously downloaded report</li></ul>' );
					
					// console.log('DONE', request, data);
					// return false;
					
					/* proceed to download */
					window.location.href = download_link;
				}, 'json');
				
				return false;
				
			} else return false; 
		});
	}

	$("#data_grid").append('<div id="qrcode" style="display:none;"></div>');

	/* application >> view and MLCB application >> view */
	 if($('body.application').length || $('body.mlcb_application').length) {
		
		$("a.cm_download_existing_report").click( function(){ 
			var download_link = (this.href).replace(/~+$/, ''); // remove trailing slash
			$.post(download_link + '/1', function(data){
				if(data && data.exists){
					$('#session_message').html( '<ul class="message_info"><li>You are downloading a previously downloaded report</li></ul>' );
					
					/* proceed to download */
					window.location.href = download_link;
				}
				else{
					alert('There is no file to download.');
				}
			}, 'json');
			
			return false;
		});
	}
	
	/* script for mlcb_application >> view */
	if($('body.mlcb_application').length) {
		$("a.cm_get_mandatory_report, a.cm_get_basic_report, a.cm_get_enhanced_report").click( function(){ 
			/* restrict multiple click */
			if($(this).is(".disabled")) return false;
			$(this).addClass("disabled");
		});
	}
	
	/* ----------------------------------------
		script for mlcb_application >> Add/Edit 
	----------------------------------------*/
	if($('#class_mlcb_application_content.content')) {
		
		/* check and filter the characters to key-in */
		$('#amount, #annual_income').live('keypress', function(e){
			var _key = 'which' in e ? e.which : e.keyCode;
			if([0, 8, 32].indexOf(_key) >= 0) return;
			var _char = String.fromCharCode( _key );
			if( !(/[0-9]|\./).test(_char) ) {
				/* Don't allow other char not in 0-9 and . */
				e.returnValue = false;
				e.preventDefault();
			}
		});
		/* convert value to number with 2 decimal places */
		$('#amount, #annual_income').live('change', function(e){
			$(this).val( (parseFloat($(this).val())||0).toFixed(2) );
		});
		
		$('#identification_type_id').change(function(){
			/* Set UID search condition to search for CB (corporate borrower) details */
			if($('option:selected', this).text() == 'Unique Entity No') {
				$(this).data('is_uen', 1);
			}
			else {
				$(this).data('is_uen', 0);
			}
		});
		$("#copy_rep_as_a2").click(function(){
			//alert('hi');
			
			$('#a2_identification_type_id').val($('#cr_identification_type_id').val());
			$('#a2_uid').val($('#cr_uid').val());
			$('#a2_name').val($('#cr_name').val());
			$('#a2_country_id').val($('#cr_country_id').val());
			$('#a2_property_ownership').val($('#cr_property_ownership').val());
			$('#a2_monthly_income').val($('#cr_monthly_income').val());
			$('#a2_IncMon2').val($('#cr_IncMon2').val());
			$('#a2_EmpSta').val($('#cr_EmpSta').val());
			$('#a2_IncMon3').val($('#cr_IncMon3').val());
			$('#a2_DocTyp1').val($('#cr_DocTyp1').val());
			$('#a2_IncMonAvg').val($('#cr_IncMonAvg').val());
			$('#a2_DocTyp2').val($('#cr_DocTyp2').val());
			$('#a2_annual_income').val($('#cr_annual_income').val());
			$('#a2_LonCon').val($('#cr_LonCon').val());
			$('#a2_BthDat').val($('#cr_BthDat').val());
			$('#a2_Gen').val($('#cr_Gen').val());
			$('#a2_ethnic_group_id').val($('#cr_ethnic_group_id').val());
			$('#a2_CurEmp').val($('#cr_CurEmp').val());
			$('#a2_specialisations_id').val($('#cr_specialisations_id').val());
			$('#a2_positions_id').val($('#cr_positions_id').val());
			$('#a2_ACRAPos').val($('#cr_ACRAPos').val());
			$('#a2_ProTyp').val($('#cr_ProTyp').val());
			$('#a2_AddBlk').val($('#cr_AddBlk').val());
			$('#a2_AddStr').val($('#cr_AddStr').val());
			$('#a2_AddUnt').val($('#cr_AddUnt').val());
			$('#a2_AddBld').val($('#cr_AddBld').val());
			$('#a2_AddPos').val($('#cr_AddPos').val());
			$('#a2_AddFul').val($('#cr_AddFul').val());
			$('#a2_AddCty_id').val($('#cr_AddCty_id').val());
			$('#a2_ConCtyCode').val($('#cr_ConCtyCode').val());
			$('#a2_ConNo').val($('#cr_ConNo').val());
			return false;
		});
		$(".search_uid").click(function(){
			if($(this).attr("data-applicant-prefix"))
				var prefix = $(this).attr("data-applicant-prefix")+"_";
			else
				var prefix = "";
			var is_uen = $(prefix+'#identification_type_id').data('is_uen') || 0;
			
			var url = site_url( ((is_uen) ? "corporate_borrower" : "borrower") + "/get_details_new/")+$("#"+prefix+"uid").val();
			console.log(url);
			
			$.get(url, {mlcb_application: 1}, function(data){
				if(data){
					console.log('search', data);
					for(var property in data){
						if(property == "monthly_income" || property == "IncMon2" || property == "IncMon3" || property == "amount" || property == "annual_income") 
							continue;
						else if(property == "company_name" && is_uen) { 
							$("#"+prefix+"name").val(data[property]); 
							console.log("#"+prefix+"name")
						}
						else if(is_uen && (property == "uid" || property == "identification_type_id")) { 
							continue;
						}
						// else if(property == "monthly_income_raw" || property == "IncMon2_raw" || property == "IncMon3_raw") { 
						// 	var new_property = property.slice(0, -4);
						// 	$("#"+prefix+new_property).val(data[property]); 
						// }
						else if(property == "include_bonus"){
							$("input[name="+prefix+"include_bonus][value=" + data[property] + "]").attr('checked', 'checked');
						}
						else if(property == "id" && !is_uen) { 
							$("#"+prefix+"borrower_id").val(data[property]); 
						}
						else {
							$("#"+prefix+property).val(data[property]);
							console.log("#"+prefix+property);
						}
					}

					calculate_IncMonAvg_AnnualIncome();
					
					/* update is_uen data value */
					$('#identification_type_id').trigger('change');
				}
			}, "json");
		});
		$(".search_uid_corporate").click(function(){
			if($(this).attr("data-applicant-prefix"))
				var prefix = $(this).attr("data-applicant-prefix")+"_";
			else
				var prefix = "";
			var is_uen = 1;
			
			var url = site_url( ((is_uen) ? "corporate_borrower" : "borrower") + "/get_details_new/")+$("#"+prefix+"uid").val();
			
			
			$.get(url, {mlcb_application: 1}, function(data){
				if(data){
					
					for(var property in data){
						if(property == "monthly_income" || property == "IncMon2" || property == "IncMon3" || property == "amount" || property == "annual_income") 
							continue;
						else if(property == "company_name" && is_uen) { 
							$("#"+prefix+"name").val(data[property]); 
							console.log("#"+prefix+"name")
						}
						else if(is_uen && (property == "uid" || property == "identification_type_id")) { 
							continue;
						}
						else if(property == "include_bonus"){
							$("input[name="+prefix+"include_bonus][value=" + data[property] + "]").attr('checked', 'checked');
						}
						else if(property == "id" && !is_uen) { 
							$("#"+prefix+"borrower_id").val(data[property]); 
						}
						else {
							$("#"+prefix+property).val(data[property]);
							console.log("#"+prefix+property);
						}
					}

					calculate_IncMonAvg_AnnualIncome();
					
					/* update is_uen data value */
					$('#identification_type_id').trigger('change');
				}
			}, "json");
		});
		
	}
	
	/* script for GLF */
	if($('body.page_glf').length) {
		/* check and filter the characters to key-in */
		$('#disbursement1_amount, #disbursement1_book_amount, #disbursement1_book_amount1, #borrower1_annual_income, #borrower2_annual_income, #surety1_annual_income, #surety2_annual_income, #surety3_annual_income, #surety4_annual_income, #corporate_borrower1_annual_income').live('keypress', function(e){
			var _key = 'which' in e ? e.which : e.keyCode;
			if([0, 8, 32].indexOf(_key) >= 0) return;
			var _char = String.fromCharCode( _key );
			if( !(/[0-9]|\./).test(_char) ) {
				/* Don't allow other char not in 0-9 and . */
				e.returnValue = false;
				e.preventDefault();
			}
		})
		/* convert value to number with 2 decimal places */
		.live('change', function(e){
			$(this).val( (parseFloat($(this).val())||0).toFixed(2) );
		});
		
	}
	
	/* script for dashboard >> homepage */
	if($('body.module_dashboard').length) {
		$.post(site_url('user_setting/check_password_changed'), function(data){
			
			/* if password is not yet changed with new password policy */
			if(data && data.changed === false) {
				/* create the html and css */
				var html = ' \
				<style> \
				  #user-pass-check .reset-password { background: #2a942a; color: #fff; padding: 8px; } \
				  #user-pass-check .reset-password:hover { background: #34b834; } \
				</style> \
				<div id="user-pass-check" class="super-diagnostic"> \
					Please reset your password with our new password policy.<br><br> \
					<a href="' + site_url('user_setting') + '" class="reset-password">Reset password</a><br><br> \
				<form action="' + site_url('user_setting') + '/snoooze" > \
				<div > \
					Snooze for  \
					<select name="days"> \
					<option value="1">1 Day</option> \
					<option value="7">7 Days</option> \
					<option value="30">30 Days</option> \
					</select> \
					<input type="submit" value="Snooze" class="reset-password"> \
				</div> \
				</form> \
				</div>';
				
				/* include this html in the body */
				$('body.module_dashboard').prepend(html);
				
				/* show dialog */
				$('#user-pass-check').dialog();
			}
			
		}, 'json');
		
		/* (2016-10-13)Ryan: refresh data for MLCB Balance and MLCB free searches */
		$('.countbox ul .contain.mlcb_PtsBal, .countbox ul .contain.mlcb_FreSrc').live('click', function(e){
			e.preventDefault();
			
			var old_PtsBal = $('li.contain.mlcb_PtsBal .fr').text();
			var old_FreSrc = $('li.contain.mlcb_FreSrc .fr').text();
			
			$('li.contain.mlcb_PtsBal .fr, li.contain.mlcb_FreSrc .fr').text('Loading...');
			
			if($enable_mlcb_integration) {
				$.post(site_url('reports/mlcb_gss_today'), function(data){
					if(data) {
						$('li.contain.mlcb_PtsBal .fr').text('$'+data.PtsBal);
						$('li.contain.mlcb_FreSrc .fr').text(data.FreSrc);
					}
					else {
						$('li.contain.mlcb_PtsBal .fr').text(old_PtsBal);
						$('li.contain.mlcb_FreSrc .fr').text(old_FreSrc);
					}
				}, 'json');
			}
		});
	
	}
	
	/* script for pages: 
	      /user/add, 
	      /user/edit, 
	      /agent/add, 
	      /agent/edit, 
	      /user_setting
	 */
	if($('#class_user_content.content, #class_agent_content.content, #class_user_setting_content.content').length) {
		$.post(site_url('user_setting/check_password_changed'), function(data){
			/* Disable this prompt only in the page user/edit */
			if($('#class_user_content.content').find('#user_edit_form').length) {
				return false;
			}
			
			/* if password is not yet changed with new password policy */
			if(data && data.changed === false) {
				/* Add a message info to notify the user about the new password policy */
				var html = ' \
				<ul class="message_info"> \
					<li>New password policy: &nbsp; All Password should contain a minimum of 8 characters with a capital letter, a number and a symbol. \
					</li> \
				</ul> \
				';
				$('#session_message').prepend( html );
			}
			
		}, 'json');
	}
	
	/* (2016-09-30)Ryan: disable loan amount and book amount 1 in GLF edit, old disbursement edit form */
	if($('body').is('.page_glf') && $('input[name=application_mode]').val() == 'edit') { //GLF edit form
		// $("#disbursement1_amount, #disbursement1_book_amount").attr("readonly", true);
	}
	if($('body').is('.module_add_a_loan_application') && /\?id=[0-9]/i.test(window.location.search)) { //old disbursement edit form
		// $("#disbursement1_amount, #disbursement1_book_amount").attr("readonly", true);
	}

	// Make fields IncMonAvg unwritable
	$("#mlcb_application_add_form #IncMonAvg, #mlcb_application_edit_form #IncMonAvg, ").prop('readonly', true);
	$("#mlcb_application_add_form #a2_IncMonAvg, #mlcb_application_edit_form #a2_IncMonAvg").prop('readonly', true); 
	$("#mlcb_application_add_form #a2_annual_income, #mlcb_application_edit_form #a2_annual_income").prop('readonly', true);

	$("#mlcb_application_add_form #a3_IncMonAvg, #mlcb_application_edit_form #a3_IncMonAvg").prop('readonly', true);
	$("#mlcb_application_add_form #a3_annual_income, #mlcb_application_edit_form #a3_annual_income").prop('readonly', true);
	$("#mlcb_application_add_form #a4_IncMonAvg, #mlcb_application_edit_form #a4_IncMonAvg").prop('readonly', true);
	$("#mlcb_application_add_form #a4_annual_income, #mlcb_application_edit_form #a4_annual_income").prop('readonly', true);
	$("#mlcb_application_add_form #a5_IncMonAvg, #mlcb_application_edit_form #a5_IncMonAvg").prop('readonly', true);
	$("#mlcb_application_add_form #a5_annual_income, #mlcb_application_edit_form #a5_annual_income").prop('readonly', true);

	// Add CSS to make readonly a grey-colored field
	$("#mlcb_application_add_form #IncMonAvg, #mlcb_application_edit_form #IncMonAvg").css('background-color', 'rgb(211,211,211)');
	$("#mlcb_application_add_form #a2_IncMonAvg, #mlcb_application_edit_form #a2_IncMonAvg").css('background-color', 'rgb(211,211,211)');
	$("#mlcb_application_add_form #a2_annual_income, #mlcb_application_edit_form #a2_annual_income").css('background-color', 'rgb(211,211,211)'); 

	$("#mlcb_application_add_form #a3_IncMonAvg, #mlcb_application_edit_form #a3_IncMonAvg").css('background-color', 'rgb(211,211,211)');
	$("#mlcb_application_add_form #a3_annual_income, #mlcb_application_edit_form #a3_annual_income").css('background-color', 'rgb(211,211,211)'); 

	$("#mlcb_application_add_form #a4_IncMonAvg, #mlcb_application_edit_form #a4_IncMonAvg").css('background-color', 'rgb(211,211,211)');
	$("#mlcb_application_add_form #a4_annual_income, #mlcb_application_edit_form #a4_annual_income").css('background-color', 'rgb(211,211,211)'); 

	$("#mlcb_application_add_form #a5_IncMonAvg, #mlcb_application_edit_form #a5_IncMonAvg").css('background-color', 'rgb(211,211,211)');
	$("#mlcb_application_add_form #a5_annual_income, #mlcb_application_edit_form #a5_annual_income").css('background-color', 'rgb(211,211,211)'); 

	var include_bunos_IncMonAvg=0; // Global variable for include bunos
	$("#MLCBApplicantInformation_input_section input:radio").click(function() {
		calculate_IncMonAvg_AnnualIncome();
	});

	if($("#mlcb_application_add_form #annual_income, #mlcb_application_edit_form #annual_income").data("mlcb") != 0){
		$("#mlcb_application_add_form #annual_income, #mlcb_application_edit_form #annual_income").prop('readonly', true);
		$("#mlcb_application_add_form #annual_income, #mlcb_application_edit_form #annual_income").css('background-color', 'rgb(211,211,211)');
	}

	//this line of code is to minimize the Applicant 2 & 3 of MLCB Application by default
	//$('#mlcb_application_add_form div.input_section_fields, #mlcb_application_edit_form div.input_section_fields').not(':first').not(':last').css("display", "none");

});
/* end of document ready */

// When Accidentally Selecting Debt Consolidated Loan checkbox in mlcb form showing confirmation pop up box
function formSubmit() {
	if($('form').attr('id') == 'mlcb_application_add_form' || $('form').attr('id') == 'mlcb_application_edit_form') {
		if($('input[name=IsDCL]:checked').val() == '1' ) {
			if (confirm('You are submitting this loan as Debt Consolidation Loan')) {
				return true;
			} else {
				return false;
			}
		}
	}
}

function calculate_IncMonAvg_AnnualIncome(){
	
	var avg_incomes = Math.round((parseFloat($("#monthly_income").val()) + parseFloat($("#IncMon2").val()) + parseFloat($("#IncMon3").val()))/3*100)/100 || 0;
	var include_bonus = $("input[name=include_bonus]:checked").val();
	var bonus_income = Math.round((parseFloat($("#bunos").val()))/12*100)/100 || 0;

	if(include_bonus == 1) avg_incomes += bonus_income;

	// Make fields IncMonAvg writable
	$("#IncMonAvg").prop('readonly', false);
	$("#IncMonAvg").val(avg_incomes);
	// Make fields IncMonAvg unwritable
	$("#IncMonAvg").prop('readonly', true);

	var nan = isNaN($("#IncMonAvg").val());

	if(!nan){
		var incAvg = parseFloat($("#IncMonAvg").val());
		var annualIncome = incAvg * 12;

		// Make fields IncMonAvg writable
		$("#mlcb_application_add_form #annual_income, #mlcb_application_edit_form #annual_income").prop('readonly', false);
		//$("#mlcb_application_add_form #annual_income").val(Math.round(annualIncome));
		$("#mlcb_application_add_form #annual_income, #mlcb_application_edit_form #annual_income").val(annualIncome.toFixed(2));
		// Make fields IncMonAvg unwritable
		$("#mlcb_application_add_form #annual_income, #mlcb_application_edit_form #annual_income").prop('readonly', true);

	}
}

$("#monthly_income, #IncMon2, #IncMon3, #bunos").keyup(function(){
	calculate_IncMonAvg_AnnualIncome();
});

$("#cr_monthly_income, #cr_IncMon2, #cr_IncMon3").keyup(function(){
	var incomes = parseFloat($("#cr_monthly_income").val()) + parseFloat($("#cr_IncMon2").val()) + parseFloat($("#cr_IncMon3").val());

	//var include_bonus = $("#include_IncMonAvg").data("include");
	//var bonus_income = Math.round((parseFloat($("#bunos").val()))/12*100)/100;

	//if(include_bonus) incomes += bonus_income;

	var avg = Math.round((incomes)/3*100)/100;

	// Make fields IncMonAvg writable
	$("#cr_IncMonAvg").prop('readonly', false);
	$("#cr_IncMonAvg").val(avg);
	// Make fields IncMonAvg unwritable
	$("#cr_IncMonAvg").prop('readonly', true);

	var nan = isNaN($("#cr_IncMonAvg").val());

	if(!nan){
		var incAvg = parseFloat($("#cr_IncMonAvg").val());
		var annualIncome = incAvg * 12;

		// Make fields IncMonAvg writable
		$("#cr_annual_income").prop('readonly', false);
		$("#cr_annual_income").val(annualIncome);
		// Make fields IncMonAvg unwritable
		$("#cr_annual_income").prop('readonly', true);

	}
});

$("#a2_monthly_income, #a2_IncMon2, #a2_IncMon3").keyup(function(){
	var incomes = parseFloat($("#a2_monthly_income").val()) + parseFloat($("#a2_IncMon2").val()) + parseFloat($("#a2_IncMon3").val());

	//var include_bonus = $("#include_IncMonAvg").data("include");
	//var bonus_income = Math.round((parseFloat($("#bunos").val()))/12*100)/100;

	//if(include_bonus) incomes += bonus_income;

	var avg = Math.round((incomes)/3*100)/100;

	// Make fields IncMonAvg writable
	$("#a2_IncMonAvg").prop('readonly', false);
	$("#a2_IncMonAvg").val(avg);
	// Make fields IncMonAvg unwritable
	$("#a2_IncMonAvg").prop('readonly', true);

	var nan = isNaN($("#a2_IncMonAvg").val());

	if(!nan){
		var incAvg = parseFloat($("#a2_IncMonAvg").val());
		var annualIncome = incAvg * 12;

		// Make fields IncMonAvg writable
		$("#a2_annual_income").prop('readonly', false);
		$("#a2_annual_income").val(annualIncome.toFixed(2));
		// Make fields IncMonAvg unwritable
		$("#a2_annual_income").prop('readonly', true);

	}
});

$("#a3_monthly_income, #a3_IncMon2, #a3_IncMon3").keyup(function(){
	var incomes = parseFloat($("#a3_monthly_income").val()) + parseFloat($("#a3_IncMon2").val()) + parseFloat($("#a3_IncMon3").val());

	//var include_bonus = $("#include_IncMonAvg").data("include");
	//var bonus_income = Math.round((parseFloat($("#bunos").val()))/12*100)/100;

	//if(include_bonus) incomes += bonus_income;

	var avg = Math.round((incomes)/3*100)/100;

	// Make fields IncMonAvg writable
	$("#a3_IncMonAvg").prop('readonly', false);
	$("#a3_IncMonAvg").val(avg);
	// Make fields IncMonAvg unwritable
	$("#a3_IncMonAvg").prop('readonly', true);

	var nan = isNaN($("#a3_IncMonAvg").val());

	if(!nan){
		var incAvg = parseFloat($("#a3_IncMonAvg").val());
		var annualIncome = incAvg * 12;

		// Make fields IncMonAvg writable
		$("#a3_annual_income").prop('readonly', false);
		$("#a3_annual_income").val(annualIncome.toFixed(2));
		// Make fields IncMonAvg unwritable
		$("#a3_annual_income").prop('readonly', true);

	}
});

$("#a4_monthly_income, #a4_IncMon2, #a4_IncMon3").keyup(function(){
	var incomes = parseFloat($("#a4_monthly_income").val()) + parseFloat($("#a4_IncMon2").val()) + parseFloat($("#a4_IncMon3").val());

	//var include_bonus = $("#include_IncMonAvg").data("include");
	//var bonus_income = Math.round((parseFloat($("#bunos").val()))/12*100)/100;

	//if(include_bonus) incomes += bonus_income;

	var avg = Math.round((incomes)/3*100)/100;

	// Make fields IncMonAvg writable
	$("#a4_IncMonAvg").prop('readonly', false);
	$("#a4_IncMonAvg").val(avg);
	// Make fields IncMonAvg unwritable
	$("#a4_IncMonAvg").prop('readonly', true);

	var nan = isNaN($("#a4_IncMonAvg").val());

	if(!nan){
		var incAvg = parseFloat($("#a4_IncMonAvg").val());
		var annualIncome = incAvg * 12;

		// Make fields IncMonAvg writable
		$("#a4_annual_income").prop('readonly', false);
		$("#a4_annual_income").val(annualIncome.toFixed(2));
		// Make fields IncMonAvg unwritable
		$("#a4_annual_income").prop('readonly', true);

	}
});

$("#a5_monthly_income, #a5_IncMon2, #a5_IncMon3").keyup(function(){
	var incomes = parseFloat($("#a5_monthly_income").val()) + parseFloat($("#a5_IncMon2").val()) + parseFloat($("#a5_IncMon3").val());

	//var include_bonus = $("#include_IncMonAvg").data("include");
	//var bonus_income = Math.round((parseFloat($("#bunos").val()))/12*100)/100;

	//if(include_bonus) incomes += bonus_income;

	var avg = Math.round((incomes)/3*100)/100;

	// Make fields IncMonAvg writable
	$("#a5_IncMonAvg").prop('readonly', false);
	$("#a5_IncMonAvg").val(avg);
	// Make fields IncMonAvg unwritable
	$("#a5_IncMonAvg").prop('readonly', true);

	var nan = isNaN($("#a5_IncMonAvg").val());

	if(!nan){
		var incAvg = parseFloat($("#a5_IncMonAvg").val());
		var annualIncome = incAvg * 12;

		// Make fields IncMonAvg writable
		$("#a5_annual_income").prop('readonly', false);
		$("#a5_annual_income").val(annualIncome.toFixed(2));
		// Make fields IncMonAvg unwritable
		$("#a5_annual_income").prop('readonly', true);

	}
});

if($(".bad_debt_recovery_entry_form #account_number").length)
{
	var bdr_json = JSON.parse($(".bad_debt_recovery_entry_form #account_number").attr("data-dataset"));
	var search_data = [];
	for (var key in bdr_json) {
	  if (bdr_json.hasOwnProperty(key)) {
	    search_data.push({value: bdr_json[key], label: bdr_json[key], desc: key});
	  }
	}

	$( ".bad_debt_recovery_entry_form #account_number" ).autocomplete({
	  source: search_data, 
	  select: function( event, ui ) {
		$( ".bad_debt_recovery_entry_form #application_id" ).val( ui.item.desc ).trigger("change");
	  }
	});
}

if($(".hr_letter_entry_form #account_number").length)
{
	var bdr_json = JSON.parse($(".hr_letter_entry_form #account_number").attr("data-dataset"));
	var search_data = [];
	for (var key in bdr_json) {
	  if (bdr_json.hasOwnProperty(key)) {
	    search_data.push({value: bdr_json[key], label: bdr_json[key], desc: key});
	  }
	}
	
	$( ".hr_letter_entry_form #account_number" ).autocomplete({
	  source: search_data, 
	  select: function( event, ui ) {
		$( ".hr_letter_entry_form #application_id" ).val( ui.item.desc ).trigger("change");
	  }
	});
}

if($(".demand_letter_entry_form #account_number").length)
{
	var bdr_json = JSON.parse($(".demand_letter_entry_form #account_number").attr("data-dataset"));
	var search_data = [];
	for (var key in bdr_json) {
	  if (bdr_json.hasOwnProperty(key)) {
	    search_data.push({value: bdr_json[key], label: bdr_json[key], desc: key});
	  }
	}

	$( ".demand_letter_entry_form #account_number" ).autocomplete({
	  source: search_data, 
	  select: function( event, ui ) {
		$( ".demand_letter_entry_form #application_id" ).val( ui.item.desc ).trigger("change");
	  }
	});
}
if($(".demand_letter_loan_amount_only_entry_form #account_number").length)
{
	var bdr_json = JSON.parse($(".demand_letter_loan_amount_only_entry_form #account_number").attr("data-dataset"));
	var search_data = [];
	for (var key in bdr_json) {
	  if (bdr_json.hasOwnProperty(key)) {
	    search_data.push({value: bdr_json[key], label: bdr_json[key], desc: key});
	  }
	}

	$( ".demand_letter_loan_amount_only_entry_form #account_number" ).autocomplete({
	  source: search_data, 
	  select: function( event, ui ) {
		$( ".demand_letter_loan_amount_only_entry_form #application_id" ).val( ui.item.desc ).trigger("change");
	  }
	});
}
$('.close_or_goodwill').change(function() {
        if($(this).is(":checked")) {
            var data=$(this).val();
			if(data=='1'){
				$('#goodwill1').prop('checked', false);
			}
			if(data=='5'){
				$('#close1').prop('checked', false);
			}
        }
                
});
$(".cm_consent_withdrawal").click(function(){
var
	w       = 600,
	h       = 300,
	l       = (screen.availWidth - w) / 2,
	t       = (screen.availHeight - h) / 2,
	popPage = '.popup';
	
		window.open(this.href,"window","width= "+ w + ",height=" + h + ",left=" + l + ",top=" + t + ", scrollbars = yes, location = no, toolbar = no, menubar = no, status = no");
		 return false;
});

$('#application1_loan_purpose_id').change(function() {
       if($('#application1_loan_purpose_id :selected').text()=='Business'){
			$('.acra_div').show();
	   }else{
			$('.acra_div').hide();
	   }
                
});

	$("#mlcb_application_add_form .search_AddPos").click(function(){

		
		var rel=$(this).attr('rel');
		var post_code='';
		switch(rel){
			case 'a1':
				post_code=$('#AddPos').val();
			break;
			case 'a2':
				post_code=$('#a2_AddPos').val();
			break;
			case 'a3':
				post_code=$('#a3_AddPos').val();
			break;
			case 'a4':
				post_code=$('#a4_AddPos').val();
			break;
			case 'a5':
				post_code=$('#a5_AddPos').val();
			break;
			case 'cr':
				post_code=$('#cr_AddPos').val();
			break;
		}
		if(post_code==''){
			alert('Please enter postal code');
			return false;
		}
		$.get(site_url("borrower/addresss_search/")+post_code, function(data){
			if(data)
			{
				
				switch(rel){
					case 'a1':
						$('#AddStr').val(data.street_name)
						$('#AddBlk').val(data.building_number)
						$('#AddFul').val(data.address)
					break;
					case 'a2':
						$('#a2_AddStr').val(data.street_name)
						$('#a2_AddBlk').val(data.building_number)
						$('#a2_AddFul').val(data.address)
					break;
					case 'a3':
						$('#a3_AddStr').val(data.street_name)
						$('#a3_AddBlk').val(data.building_number)
						$('#a3_AddFul').val(data.address)
					break;
					case 'a4':
						$('#a4_AddStr').val(data.street_name)
						$('#a4_AddBlk').val(data.building_number)
						$('#a4_AddFul').val(data.address)
					break;
					case 'a5':
						$('#a5_AddStr').val(data.street_name)
						$('#a5_AddBlk').val(data.building_number)
						$('#a5_AddFul').val(data.address)
					break;
					
					case 'cr':
						$('#cr_AddStr').val(data.street_name)
						$('#cr_AddBlk').val(data.building_number)
						$('#cr_AddFul').val(data.address)
					break;
				}
				if(data.alert)
				{
					alert(data.alert);
				}
			}
		}, "json");		
	})

		$(".search_uid_48").click(function(){
			if($(this).attr("data-applicant-prefix"))
				var prefix = $(this).attr("data-applicant-prefix")+"_";
			else
				var prefix = "";
			var is_uen = $(prefix+'#identification_type_id').data('is_uen') || 0;
			
			var url = site_url( ("mlcb_application/get_applicant_details/"))+$("#"+prefix+"uid").val();
			
			
			//console.log(url);
			
			$.get(url, {mlcb_application: 1}, function(data){
				console.log("data --->", data);
				if(data){
					//console.log('search', data);
					for(var property in data){
				
					<?php if (get_option('first_myinfo')) {  ?>

						if (property == "monthly_income" || property == "IncMon2" || property == "IncMon3") {
						   console.log("here monthly income");
							$("#monthly_income").val(data.monthly_income);
							$("#IncMon2").val(data.IncMon2);
							$("#IncMon3").val(data.IncMon3);
							calculate_IncMonAvg_AnnualIncome();
						}
					<?php } ?>	

						if(property == "monthly_income" || property == "IncMon2" || property == "IncMon3" || property == "amount" || property == "annual_income") 
							continue;
						else if(property == "company_name" && is_uen) { 
							$("#"+prefix+"name").val(data[property]); 
							console.log("#"+prefix+"name")
						}
						else if(is_uen && (property == "uid" || property == "identification_type_id")) { 
							continue;
						}
						else if(property == "include_bonus"){
							$("input[name="+prefix+"include_bonus][value=" + data[property] + "]").attr('checked', 'checked');
						}
						else if(property == "id" && !is_uen) { 
							$("#"+prefix+"borrower_id").val(data[property]); 
						}
						else {
							$("#"+prefix+property).val(data[property]);
							console.log("#"+prefix+property);
						}
						console.log("workphone -",data.work_phone);
						$('#loan_purpose_id').val(6); // Purpose Personnal Others
						$('#LonCon').val('No'); // Opt-Out.
						console.log("Default val");
                                               if (data.hasOwnProperty('business_phone') ) {
                                               
						       if (data.business_phone != ''){
                                                             console.log("here 1");
							   $('#business_phone').val(data.business_phone);
				     	               } 

                                              }else {
                                              console.log("here 2");
				     		$('#business_phone').val(data.work_phone);
				     	            }
						
						
						$("#amount").val(data.amount);
						//$("#positions_id").val(data.position_code);
						//$("#specialisations_id").val(data.specialisation_code);
						//$("#annual_income").val(data.AnnualIncome);
						//var date = $('#BthDat').datepicker({ dateFormat: 'dd-mm-yyyy' }).val();
						
						
						if (data.hasOwnProperty('race')||data.hasOwnProperty('a2_ethnic_group_id') ) {
                                       
							if (data.race != '' || data.a2_ethnic_group_id != ''){
								var result = -1;
								if (data.race == 'CHINESE') {
									result = 1;
								} else if (data.race == 'MALAY') {
									result = 2;
								} else if (data.race == 'INDIAN') {
									result = 3;
								} else if (data.race != 'Others') {
									result = 4;
								}
                                                                console.log("race and ethnic group",result);
                                                                console.log("#"+prefix+'ethnic_group_id');
                                                               
								$("#"+prefix+ 'ethnic_group_id').val(result);
                                                               if (data.a2_ethnic_group_id != '') {
                                                                    if (data.a2_ethnic_group_id == 'CHINESE') {
                                                                      result = 1;
                                                                    } else if (data.a2_ethnic_group_id == 'MALAY') {
                                                                      result = 2;
                                                                    } else if (data.a2_ethnic_group_id == 'INDIAN') {
                                                                     result = 3;
                                                                   } else if (data.a2_ethnic_group_id == 'Others') {
                                                                      result = 4;
                                                                   }
                                                                 $("#a2_ethnic_group_id").val(result);
                                                                console.log("here",result);
                                                              }
							} 

						}
						

						

						
					}

					//calculate_IncMonAvg_AnnualIncome();
					
					/* update is_uen data value */
					//$('#identification_type_id').trigger('change');
					showHideAddress();	
				}
			}, "json");
		});
if($("#account_number_report").length)
{
	var bdr_json = JSON.parse($("#account_number_report").attr("data-dataset"));
	var search_data = [];
	for (var key in bdr_json) {
	  if (bdr_json.hasOwnProperty(key)) {
	    search_data.push({value: bdr_json[key], label: bdr_json[key], desc: key});
	  }
	}

	$( "#account_number_report" ).autocomplete({
	  source: search_data, 
	  select: function( event, ui ) {
		$( "#disbursement_id" ).val( ui.item.desc ).trigger("change");
	  }
	});
}

if($("#account_number_report_new").length)
{
	var bdr_json = JSON.parse($("#account_number_report_new").attr("data-dataset"));
	var search_data = [];
	for (var key in bdr_json) {
	  if (bdr_json.hasOwnProperty(key)) {
	    search_data.push({value: bdr_json[key], label: bdr_json[key], desc: key});
	  }
	}

	$( "#account_number_report_new" ).autocomplete({
	  source: search_data, 
	  select: function( event, ui ) {
		$( "#disbursement_id_new" ).val( ui.item.desc ).trigger("change");
	  }
	});
}

if($("#loan_account_book_account_number_report").length)
{
	var bdr_json = JSON.parse($("#loan_account_book_account_number_report").attr("data-dataset"));
	var search_data = [];
	for (var key in bdr_json) {
	  if (bdr_json.hasOwnProperty(key)) {
	    search_data.push({value: bdr_json[key], label: bdr_json[key], desc: key});
	  }
	}

	$( "#loan_account_book_account_number_report" ).autocomplete({
	  source: search_data, 
	  select: function( event, ui ) {
		$( "#loan_account_book_disbursement_id" ).val( ui.item.desc ).trigger("change");
	  }
	});
}
if($("#mlcb_borrower_information_account_number_report").length)
{
	var bdr_json = JSON.parse($("#mlcb_borrower_information_account_number_report").attr("data-dataset"));
	var search_data = [];
	for (var key in bdr_json) {
	  if (bdr_json.hasOwnProperty(key)) {
	    search_data.push({value: bdr_json[key], label: bdr_json[key], desc: key});
	  }
	}

	$( "#mlcb_borrower_information_account_number_report" ).autocomplete({
	  source: search_data, 
	  select: function( event, ui ) {
		$( "#mlcb_borrower_information_disbursement_id" ).val( ui.item.desc ).trigger("change");
	  }
	});
}

if($("#missing_loan_account_number").length)
{
	var bdr_json = JSON.parse($("#missing_loan_account_number").attr("data-dataset"));
	var search_data = [];
	for (var key in bdr_json) {
	  if (bdr_json.hasOwnProperty(key)) {
	    search_data.push({value: bdr_json[key], label: bdr_json[key], desc: key});
	  }
	}

	$( "#missing_loan_account_number" ).autocomplete({
	  source: search_data, 
	  select: function( event, ui ) {
		$( "#missing_loan_disbursement_id" ).val( ui.item.desc ).trigger("change");
	  }
	});
}

if($(".contain.mlcb_PtsBal").length)
{
			var old_PtsBal = $('li.contain.mlcb_PtsBal .fr').text();
			var old_FreSrc = $('li.contain.mlcb_FreSrc .fr').text();
			
			$('li.contain.mlcb_PtsBal .fr, li.contain.mlcb_FreSrc .fr').text('Loading...');
			
			if($enable_mlcb_integration) {
				$.post(site_url('reports/mlcb_gss_today'), function(data){
					if(data) {
						$('li.contain.mlcb_PtsBal .fr').text('$'+data.PtsBal);
						$('li.contain.mlcb_FreSrc .fr').text(data.FreSrc);
					}
					else {
						$('li.contain.mlcb_PtsBal .fr').text(old_PtsBal);
						$('li.contain.mlcb_FreSrc .fr').text(old_FreSrc);
					}
				}, 'json');
			}
}

if(mlcb_form_data!='' && mlcb_form_data!='null'){
	
	mlcb_form_data=$.parseJSON(mlcb_form_data);
	$.each(mlcb_form_data, function(name, val){
		var $el = $('[name="'+name+'"]'),
			type = $el.attr('type');
		console.log(val);
		switch(type){
			case 'checkbox':
				$el.attr('checked', 'checked');
				break;
			case 'radio':
				$el.filter('[value="'+val+'"]').attr('checked', 'checked');
				break;
			default:
				$el.val(val);
		}
	});
}
if($("#mlcb_application_add_form").length)
{
	showHideAddress();
	$('[name="submit_save_new"]').hide();
}
if($("#mlcb_application_edit_form").length)
{
	showHideAddress();
	$('[name="submit_save_new"]').hide();
	$(":input").not("[name=amount], [name=submit_save_back], [name=submit_save_new]")
					.css("pointer-events",'none');
	$(":input").not("[name=amount], [name=submit_save_back], [name=submit_save_new]")
					.css("background-color",'rgb(211, 211, 211)');
}
function showHideAddress(){
	if($("#AddCty_id option:selected").val()=='1'){
		$('#AddFul').parent().parent().parent().parent().parent().parent().hide();
	}else{
		$('#AddFul').parent().parent().parent().parent().parent().parent().show();
	}
	if($("#a2_AddCty_id option:selected").val()=='1'){
		$('#a2_AddFul').parent().parent().parent().parent().parent().parent().hide();
	}else{
		$('#a2_AddFul').parent().parent().parent().parent().parent().parent().show();
	}
	
	if($("#a3_AddCty_id option:selected").val()=='1'){
		$('#a3_AddFul').parent().parent().parent().parent().parent().parent().hide();
	}else{
		$('#a3_AddFul').parent().parent().parent().parent().parent().parent().show();
	}
	if($("#a4_AddCty_id option:selected").val()=='1'){
		$('#a4_AddFul').parent().parent().parent().parent().parent().parent().hide();
	}else{
		$('#a4_AddFul').parent().parent().parent().parent().parent().parent().show();
	}
	if($("#a5_AddCty_id option:selected").val()=='1'){
		$('#a5_AddFul').parent().parent().parent().parent().parent().parent().hide();
	}else{
		$('#a5_AddFul').parent().parent().parent().parent().parent().parent().show();
	}
	
	if($("#cr_AddCty_id option:selected").val()=='1'){
		$('#cr_AddFul').parent().parent().parent().parent().parent().parent().hide();
	}else{
		$('#cr_AddFul').parent().parent().parent().parent().parent().parent().show();
	}

}
$("#mlcb_application_add_form #AddCty_id, #mlcb_application_add_form #a2_AddCty_id, #mlcb_application_add_form #a3_AddCty_id, #mlcb_application_add_form #cr_AddCty_id, ").change(function(){
	showHideAddress();
});

$("#borrower1_nok_contact").blur(function(){
  	$nok_contact = $("#borrower1_nok_contact").val();
  	$uid = $("#borrower1_uid").val();

  	console.log("nok_contact check");
	$.get(site_url("borrower/get_nok_contact/")+$nok_contact+"/"+$uid, function(data){
		if(data)
		{
			
			if(data.alert)
			{
				alert(data.alert);
			}
		}
	}, "json");
});

$("#borrower2_nok_contact").blur(function(){
  	$nok_contact = $("#borrower2_nok_contact").val();
  	$uid = $("#borrower2_uid").val();

  	console.log("nok_contact check");
	$.get(site_url("borrower/get_nok_contact/")+$nok_contact+"/"+$uid, function(data){
		if(data)
		{
			
			if(data.alert)
			{
				alert(data.alert);
			}
		}
	}, "json");
});

$("#mlcb_application_edit_form #AddCty_id, #mlcb_application_edit_form #a2_AddCty_id, #mlcb_application_edit_form #a3_AddCty_id, #mlcb_application_edit_form #cr_AddCty_id, ").change(function(){
	showHideAddress();
});
