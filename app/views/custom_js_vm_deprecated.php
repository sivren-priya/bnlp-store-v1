<?php

$biweekly_calculation_method = get_option("biweekly_calculation_method");


?>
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
	date = $("input[name=date]").val();
	application_id = $("select[name=application_id]").val();
	$("#principal, input[name=principal]").val("Loading...");
	$("#interest, input[name=interest]").val("Loading...");
	$("#late_fee, input[name=late_fee]").val("Loading...");
	$("#late_interest, input[name=late_interest]").val("Loading...");
	
	//Ajax request
	$.get(site_url("repayment/calculate_repayment"), {application_id: application_id, date: date}, function(data){
		$("#principal, input[name=principal]").val(data.principal).trigger("change");
		$("#os_principal").html(data.principal).trigger("change");
		$("#interest, input[name=interest]").val(data.interest).trigger("change");
		$("#os_interest").html(data.interest).trigger("change");
		$("#late_fee, input[name=late_fee]").val(data.late_fee).trigger("change");
		$("#late_interest, input[name=late_interest]").val(data.late_interest).trigger("change");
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
	
	amount = $("#disbursement1_amount").val();
	$("#disbursement1_acceptance_fee, #disbursement1_late_repayment_fee, #disbursement1_legal_fee, #disbursement1_renewal_fee, #disbursement1_contract_variation_fee, #disbursement1_cheque_dishonour_fee, #disbursement1_termination_fee, #disbursement1_late_fee").each(function(){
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
			$("#"+$prefix+"interest_calculation_method_id").val(data.interest_calculation_method_id).trigger("change");
			$("#"+$prefix+"acceptance_fee_percent").val(data.acceptance_fee_percent).trigger("change");
			$("#"+$prefix+"late_repayment_fee_percent").val(data.late_repayment_fee_percent).trigger("change");
			$("#"+$prefix+"legal_fee_percent").val(data.legal_fee_percent).trigger("change");
			$("#"+$prefix+"renewal_fee_percent").val(data.renewal_fee_percent).trigger("change");
			$("#"+$prefix+"contract_variation_fee_percent").val(data.contract_variation_fee_percent).trigger("change");
			$("#"+$prefix+"cheque_dishonour_fee_percent").val(data.cheque_dishonour_fee_percent).trigger("change");
			$("#"+$prefix+"termination_fee_percent").val(data.termination_fee_percent).trigger("change");
			$("#"+$prefix+"late_fee_percent").val(data.late_fee_percent).trigger("change");
			
			$("#"+$prefix+"late_interest_rate").val(data.late_interest_rate);
			$("#"+$prefix+"interest_rate").val(data.interest_rate).trigger("change");;
			
			//Call Calculation functions for custom form
			calculate_fee();
		}
	}, "json");
}

function calculate_payment_schedule()
{
	//TR template to replicate all the time
	$ps_template = "";
	if($ps_template.length == 0) 
	{
		$ps_template = "<tr>"+$("#payment_schedule1_entry tr:first").html()+"</tr>";
	}
	
	//Variables
	$amount = $("#disbursement1_amount").val();
	$installments = $("#disbursement1_installment_count").val();
	if($installments == 0) return false; 
	$interest_rate = $("#loan_plan1_interest_rate").val();
	$payment_frequency_html = $("#disbursement1_payment_frequency_id option:selected").html();
	$interest_frequency_html = $("#loan_plan1_interest_frequency_id option:selected").html();
	$interest_calculation_method = $("#loan_plan1_interest_calculation_method_id option:selected").html();
	$biweekly_calculation_method = "<?php echo $biweekly_calculation_method; ?>";
	
	if($payment_frequency_html == "annually") $payment_frequency = 1/1; //In years
	if($payment_frequency_html == "bi-weekly") $payment_frequency = 1/26; //In years
	if($payment_frequency_html == "daily") $payment_frequency = 1/365; //In years
	if($payment_frequency_html == "monthly") $payment_frequency = 1/12; //In years
	if($payment_frequency_html == "weekly") $payment_frequency = 1/52; //In years
	
	if($interest_frequency_html == "annually") $interest_frequency = 1/1; //In years
	if($interest_frequency_html == "bi-weekly") $interest_frequency = 1/26; //In years
	if($interest_frequency_html == "daily") $interest_frequency = 1/365; //In years
	if($interest_frequency_html == "monthly") $interest_frequency = 1/12; //In years
	if($interest_frequency_html == "weekly") $interest_frequency = 1/52; //In years
	
	$term_interest = $amount*$interest_rate/100; //Generally Annual Interest. If Principal = 5000, R = 10% monthly then I = Rs.500 monthly
	$total_interest = ($term_interest * $payment_frequency * $installments / $interest_frequency); // 500 * 1(yearly) / (1/12) = 12000
	$emi_interest = $total_interest / $installments;
	
	//Final variables to be used
	if($interest_calculation_method != "Compound Interest")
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
		
		$interest = Math.round($emi_interest*100)/100;
		$interest_adjust_add = Math.round(($total_interest - $interest*$installments)*100)/100;
		$last_interest = Math.round(($interest + $interest_adjust_add)*100)/100;
	
		//Generate the payment schedule TRs
		$("#payment_schedule1_entry").html("");
		for($i = 1; $i <= $installments; $i++)
		{
			$("#payment_schedule1_entry").append($ps_template);
		}
	
		//Fillup values
		$("input[name='payment_schedule1_principal[]']").val($principal);
		$("input[name='payment_schedule1_interest[]']").val($interest);
	
		//Adjustment to round off last value to get accurate totals
		$("input[name='payment_schedule1_principal[]']").last().val($last_principal);
		$("input[name='payment_schedule1_interest[]']").last().val($last_interest);
	}
	else
	{
		var $annuity = Math.round((1-1/(Math.pow((1+$interest_rate/100), $installments))) / ($interest_rate/100)*10000)/10000;
		//console.log($annuity);
		var $compound_installment = Math.round($amount/$annuity*100)/100;
		//console.log($compound_installment);
		var $os_principal = $amount;
		for(var i = 0; i < $installments; i++)
		{
			var $compound_interest = Math.round($os_principal*$interest_rate/100*100)/100;
			var $compound_principal = Math.round(($compound_installment - $compound_interest)*100)/100;
			$os_principal -= $compound_principal;
			if(i == $installments-1) $compound_principal = Math.round(($compound_principal + $os_principal)*100)/100;
			//$("#payment_schedule1_entry")
			$("input[name='payment_schedule1_principal[]']").eq(i).val($compound_principal);
			$("input[name='payment_schedule1_interest[]']").eq(i).val($compound_interest);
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
		
		$format2 = $("#disbursement1_second_payment_date").attr("data-format"); //For bi-weekly
		$format2_array = $format2.split("-"); //For bi-weekly
	
		//Set the second date to 15 days later the first date if its empty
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
		$date2 = $("#disbursement1_second_payment_date").val(); //For bi-weekly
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
			}
			else if($payment_interval == "daily")
			{
				$date_object.setDate($date_object.getDate()+$i);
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
		$principal_total = $principal_total + parseFloat($(this).val());
		$emi_total = $emi_total + parseFloat($(this).val());
		$principals.push($(this).val());
	})
	$("input[name='payment_schedule1_interest[]']").each(function(){
		$interest_total = $interest_total + parseFloat($(this).val());
		$emi_total = $emi_total + parseFloat($(this).val());
		$interests.push($(this).val());
	})
	$principal_total = Math.round($principal_total*100)/100;
	$interest_total = Math.round($interest_total*100)/100;
	$emi_total = Math.round($emi_total*100)/100;
	
	for(var $i = 0; $i < $principals.length; $i++)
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
		if(value != "Asset")
		{
			$(this).parents("td").next().append(" <span class='loader' style='opacity: 0.5;'>Loading...</span>");
			$("."+value).not(":first").toggle(function(){
				$(".loader").remove();
			});
		}
		
		return false;
	})

	$("#trial_balance_report tr:last").addClass("summation");
	/*Trial Balance JS*/
	
	/*Custom Loan Application Form JS*/
	//$("#borrower1_uid, #borrower2_uid, #surety1_uid, #surety2_uid").keyup(function(){
	$("#borrower1_entry .uid_search, #borrower2_entry .uid_search, #surety1_entry .uid_search, #surety2_entry .uid_search").click(function(){
		$uid_input = $(this).siblings(".control_grid").find("input[type=text]");
		$id = $uid_input.attr('id')
		$uid = $uid_input.val();
		$group = $id.split("_", '1');
		//Ajax request
		$.get(site_url("borrower/get_details/")+$uid, function(data){
			if(data)
			{
				$("#"+$group+"_name").val(data.name);
				$("#"+$group+"_identification_type_id").val(data.identification_type_id);
				$("#"+$group+"_dob").val(data.dob);
				$("#"+$group+"_country_id").val(data.country_id);
				//$("#"+$group+"_blacklisted").val(data.name);
				$("#"+$group+"_address1").val(data.address1);
				$("#"+$group+"_address2").val(data.address2);
				$("#"+$group+"_blk").val(data.blk);
				$("#"+$group+"_level").val(data.level);
				$("#"+$group+"_unit").val(data.unit);
				$("#"+$group+"_street").val(data.street);
				$("#"+$group+"_building").val(data.building);
				$("#"+$group+"_pincode").val(data.pincode);
				$("#"+$group+"_hand_phone").val(data.hand_phone);
				$("#"+$group+"_home_phone").val(data.home_phone);
				$("#"+$group+"_work_phone").val(data.work_phone);
				$("#"+$group+"_email").val(data.email);
				$("#"+$group+"_alternate_email").val(data.alternate_email);
				$("#"+$group+"_annual_income").val(data.annual_income);
				$("#"+$group+"_address1").val(data.address1);
				$("#"+$group+"_company").val(data.company);
				$("#"+$group+"_designation").val(data.designation);
				
				$("#"+$group+"_nok_name").val(data.nok_name);
				$("#"+$group+"_nok_contact").val(data.nok_contact);
				$("#"+$group+"_nok_relation").val(data.nok_relation);
				$("#"+$group+"_remarks").val(data.remarks);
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
				$("#"+$group+"_email").val("");
				$("#"+$group+"_alternate_email").val("");
				$("#"+$group+"_annual_income").val("");
				$("#"+$group+"_address1").val("");
				$("#"+$group+"_company").val("");
				$("#"+$group+"_designation").val("");
			}
			//$("#interest, input[name=interest]").val(data.interest);
			//$("#late_fee, input[name=late_fee]").val(data.late_fee);
			//$("#late_interest, input[name=late_interest]").val(data.late_interest);
		}, "json")
	})
	
	$("#corporate_borrower1_entry .uid_search").click(function(){
		$uid_input = $(this).siblings(".control_grid").find("input[type=text]");
		//$id = $uid_input.attr('id')
		$uid = $uid_input.val();
		//Ajax request
		$.get(site_url("corporate_borrower/get_details/")+$uid, function(data){
			if(data)
			{
				$("#corporate_borrower1_company_name").val(data.company_name);
				$("#corporate_borrower1_contact_person").val(data.contact_person);
				$("#corporate_borrower1_incorporation_number").val(data.incorporation_number);
				$("#corporate_borrower1_incorporation_date").val(data.incorporation_date);
				$("#corporate_borrower1_incorporation_address").val(data.incorporation_address);
				$("#corporate_borrower1_country_id").val(data.country_id);
				$("#corporate_borrower1_designation").val(data.designation);
			}
			else
			{
				$("#corporate_borrower1_company_name").val("");
				$("#corporate_borrower1_contact_person").val("");
				$("#corporate_borrower1_incorporation_number").val("");
				$("#corporate_borrower1_incorporation_date").val("");
				$("#corporate_borrower1_incorporation_address").val("");
				$("#corporate_borrower1_country_id").val("");
				$("#corporate_borrower1_designation").val("");
			}
		}, "json")
	})
	
	$("#borrower1_nok_name, #borrower1_nok_contact, #borrower1_nok_relation, #borrower1_nok_remarks, #borrower2_nok_name, #borrower2_nok_contact, #borrower2_nok_relation, #borrower2_nok_remarks").parents(".control_grid").parents("tr").hide();
	$("#borrower1_entry .nok, #borrower2_entry .nok").click(function(){
		var $form = $(this).parents(".entry").attr("id").replace("_entry", "");
		$("#"+$form+"_nok_name, #"+$form+"_nok_contact, #"+$form+"_nok_relation, #"+$form+"_nok_remarks").parents(".control_grid").parents("tr").toggle();
	});
	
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
	$(".repayment_entry_form #application_id").change(function(){
		$application_id = $(this).val();
		$date = $("#date").val();
		
		$(".history_information").html("Loading Loan Summary");
		
		//Ajax request to get loan details
		$.get(site_url("application/loan_summary"), {application_id: $application_id, date: $date}, function(data){
			$(".history_information").html(data);
			calculate_repayment();
			
			//Ajax request to get subtabs
			$url = "application/detailed_view/"+encodeURIComponent($application_id);
			$.get(site_url($url), function(data){
				$(".history_information .tabbed_pages").remove();
				$(".history_information").append("<div class='tabbed_pages'>"+$(data).find(".tabbed_pages").html()+"</div>");
				$(".history_information .tabbed_pages #input_page_h li").eq(2).trigger("click");
			});
		})
	});
	
	$("#repayment_add_form #date").change(function(){
		calculate_repayment();
	});
	
	if($("#repayment_add_form #application_id").val()) { $(".repayment_entry_form #application_id").trigger("change"); }
	
	//Load Loan summary on Followup add/edit pages
	$(".follow_up_entry_form #application_id").change(function(){
		$application_id = $(this).val();
		$date = $("#date").val();
		
		$(".history_information").html("Loading");
		
		//Ajax request to get subtabs
		$url = "application/detailed_view/"+encodeURIComponent($application_id);
		$.get(site_url($url), function(data){
			$(".history_information").html("<div class='tabbed_pages'>"+$(data).find(".tabbed_pages").html()+"</div>");
			$(".history_information .tabbed_pages #input_page_h li").eq(4).trigger("click");
		});
	});
	
	if($("#follow_up_add_form #application_id").val()) { $(".follow_up_entry_form #application_id").trigger("change"); }
	
	//Load Loan summary on Consolidate form
	$("#consolidate_add_form #application_id").change(function(){
		$application_id = $(this).val();
		
		$(".history_information").html("Loading Loan Summary");
		
		//Ajax request to get loan details
		$.get(site_url("application/consolidation_summary"), {application_id: $application_id}, function(data){
			$(".history_information").html(data);
			$("#os_principal").val($(data).find("#total_os_principal").html());
			$("#os_interest").val($(data).find("#total_os_interest").html());
			$("#first_payment_date").val($(data).find("#next_ps_date").html());
			//console.log($(data).find("#next_ps_date").html());
			$("#os_principal").after("<input type='hidden' name='partial_principal_payment' value='"+$(data).find("#partial_principal_payment").html()+"'/><input type='hidden' name='partial_interest_payment' value='"+$(data).find("#partial_interest_payment").html()+"'/>");
			
			//Ajax request to get subtabs
			$url = "application/detailed_view/"+encodeURIComponent($application_id);
			$.get(site_url($url), function(data){
				$(".history_information").append("<div class='tabbed_pages'>"+$(data).find(".tabbed_pages").html()+"</div>");
				$(".history_information .tabbed_pages #input_page_h li").eq(2).trigger("click");
			});
		})
	});
	
	if($("#consolidate_add_form #application_id").val()) { $(".consolidate_entry_form #application_id").trigger("change"); }
	$("#consolidate_add_form #payment_frequency_id").change(function(){
		calculate_consolidation();
	});
	
	$("#consolidate_add_form #installments, #consolidate_add_form #os_principal, #consolidate_add_form #os_interest, #consolidate_add_form #os_late_fee, #consolidate_add_form #os_late_interest, #consolidate_add_form #os_contract_variation_fee").keyup(function(){
		calculate_consolidation();
	});
	$("#first_payment_date").change(function(){
		calculate_consolidation();
	})
	
	function calculate_consolidation()
	{
		$(".new_installments").remove();
		
		$installments = $("#consolidate_add_form #installments").val();
		$principal = $("#os_principal").val();
		$interest = parseFloat($("#os_interest").val()) + parseFloat($("#os_late_interest").val());
		$late_fee = $("#os_late_fee").val();
		//$late_interest = $("#os_late_interest").val();
		$contract_variation_fee = $("#os_contract_variation_fee").val();
		$partial_principal_payment = $("#partial_principal_payment").html() == null ? 0 : parseFloat($("#partial_principal_payment").html());
		$partial_interest_payment = $("#partial_interest_payment").html() == null ? 0 : parseFloat($("#partial_interest_payment").html());
		
		$ps_principal = Math.round(($principal-$partial_principal_payment)/$installments*100)/100;
		$ps_interest = Math.round(($interest-$partial_interest_payment)/$installments*100)/100;
		$ps_late_fee = Math.round($late_fee/$installments*100)/100;
		//$ps_late_interest = Math.round($late_interest/$installments*100)/100;
		$ps_contract_variation_fee = Math.round($contract_variation_fee/$installments*100)/100;
		
		$last_ps_principal = $ps_principal;
		$last_ps_interest = $ps_interest;
		$last_ps_late_fee = $ps_late_fee;
		//$last_ps_late_interest = $ps_late_interest;
		$last_ps_contract_variation_fee = $ps_contract_variation_fee;
		
		if($ps_principal*$installments != $principal - $partial_principal_payment) 
		$last_ps_principal = Math.round(($ps_principal + ($principal - $ps_principal*$installments - $partial_principal_payment))*100)/100;
		
		if($ps_interest*$installments != $interest - $partial_interest_payment) 
		$last_ps_interest = Math.round(($ps_interest + ($interest - $ps_interest*$installments - $partial_interest_payment))*100)/100;
		
		if($ps_late_fee*$installments != $late_fee) 
		$last_ps_late_fee = Math.round(($ps_late_fee + ($late_fee - $ps_late_fee*$installments))*100)/100;
		
		//if($ps_late_interest*$installments != $late_interest) 
		//$last_ps_late_interest = Math.round(($ps_late_interest + ($late_interest - $ps_late_interest*$installments))*100)/100;
		
		if($ps_contract_variation_fee*$installments != $contract_variation_fee) 
		$last_ps_contract_variation_fee = Math.round(($ps_contract_variation_fee + ($contract_variation_fee - $ps_contract_variation_fee*$installments))*100)/100;
		
		//console.log($ps_principal);
		//console.log($last_ps_principal);
		
		$template = "<tr class=\"new_installments\"><th class=\"entrylabel\"><label>Date</label></th><td class=\"control_holder colspan1\" colspan=\"1\"><table class=\"control_grid\"><tr><td><input type=\"text\" name=\"date[]\" value=\"\" class=\"datepicker\" autocomplete=\"off\" data-format=\"dd-mm-yy\" style=\"width:65px;\"></td></tr></table></td><th class=\"entrylabel\"><label>Principal</label></th><td class=\"control_holder colspan1\" colspan=\"1\"><table class=\"control_grid\"><tr><td><input type=\"text\" name=\"principal[]\" value=\"\" class=\"validate[]\" style=\"width:65px;\"></td></tr></table></td><th class=\"entrylabel\"><label>Interest</label></th><td class=\"control_holder colspan1\" colspan=\"1\"><table class=\"control_grid\"><tr><td><input type=\"text\" name=\"interest[]\" value=\"\" class=\"validate[]\" style=\"width:65px;\"></td></tr></table></td><th></th><td></td></tr> <tr class=\"new_installments new_installments_fee\"><th class=\"entrylabel\"><label>Late Fee</label></th><td class=\"control_holder colspan1\" colspan=\"1\"><table class=\"control_grid\"><tr><td><input type=\"text\" name=\"late_fee[]\" value=\"\" class=\"validate[]\" style=\"width:65px;\"></td></tr></table></td><th class=\"entrylabel\"><label>Variation</label></th><td class=\"control_holder colspan1\" colspan=\"1\"><table class=\"control_grid\"><tr><td><input type=\"text\" name=\"contract_variation_fee[]\" value=\"\" class=\"validate[]\" style=\"width:65px;\"></td></tr></table></td><th></th><td></td><th></th><td></td></tr>";
		for(var $i = 1; $i <= $installments; $i++)
		{
			$("#installments").parents(".entry").append($template);
		}
		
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
		//$date_object = new Date ( $year, $month, $day );
	
		$payment_dates = new Array();
	
		$(".new_installments").not(".new_installments_fee").each(function($index){
			$this = $(this);
			$fee_row = $(".new_installments_fee").eq($index)
			if($index == 0) //first installment
			{
				$this.find("input[name='principal[]']").val($ps_principal+$partial_principal_payment);
				$this.find("input[name='interest[]']").val($ps_interest+$partial_interest_payment);
				
				$fee_row.find("input[name='late_fee[]']").val($ps_late_fee);
				//$fee_row.find("input[name='late_interest[]']").val($ps_late_interest);
				$fee_row.find("input[name='contract_variation_fee[]']").val($ps_contract_variation_fee);
			}
			else if($index+1 != $installments) //all isntallments except the last
			{
				$this.find("input[name='principal[]']").val($ps_principal);
				$this.find("input[name='interest[]']").val($ps_interest);
				
				$fee_row.find("input[name='late_fee[]']").val($ps_late_fee);
				//$fee_row.find("input[name='late_interest[]']").val($ps_late_interest);
				$fee_row.find("input[name='contract_variation_fee[]']").val($ps_contract_variation_fee);
			}
			else //last installment
			{
				$this.find("input[name='principal[]']").val($last_ps_principal);
				$this.find("input[name='interest[]']").val($last_ps_interest);
				
				$fee_row.find("input[name='late_fee[]']").val($last_ps_late_fee);
				//$fee_row.find("input[name='late_interest[]']").val($last_ps_late_interest);
				$fee_row.find("input[name='contract_variation_fee[]']").val($last_ps_contract_variation_fee);
			}
		
			if($index%2 != 0 && $payment_interval == "bi-weekly" && $biweekly_calculation_method == "automatic")
			{
				$date_object = new Date ( $year2, $month2, $day2 );
			}
			else
			{
				//console.log($year + " " + $month + " " + $day);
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
	}
	
	$(".repayment_entry_form #principal, .repayment_entry_form #interest, .repayment_entry_form #legal_fee, .repayment_entry_form #acceptance_fee, .repayment_entry_form #contract_variation_fee, .repayment_entry_form #cheque_dishonoured_fee, .repayment_entry_form #termination_fee, .repayment_entry_form #renewal_fee, .repayment_entry_form #late_interest, .repayment_entry_form #late_fee").change(function(){
		calculate_repayment_total();
	})
	
	// #disbursement1_loan_plan_id, 
	$biweekly_calculation_method = "<?php echo $biweekly_calculation_method; ?>";
	$("#disbursement1_second_payment_date").attr("disabled", true).hide();
	$("#disbursement1_installment_count, #disbursement1_payment_frequency_id, #disbursement1_first_payment_date, #disbursement1_second_payment_date, #loan_plan1_interest_rate, #loan_plan1_interest_frequency_id, #loan_plan1_interest_calculation_method_id").change(function(){
		if($("#disbursement1_payment_frequency_id option:selected").html() == "bi-weekly" && $biweekly_calculation_method == "automatic")
		{
			$("#disbursement1_second_payment_date").attr("disabled", false).show();
		}
		else
		{
			$("#disbursement1_second_payment_date").attr("disabled", true).hide();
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
		calculate_cash_payment();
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
	
	if($("#repayment_add_form input[name=date]").val())
	{
		calculate_repayment();
	}
	
	$("#repayment_add_form #principal").change(function(){
		$("#close_notice").remove();
		if(parseFloat($(this).val()) == parseFloat($("#total_os_principal").html()))
		{
			$notice = "<strong id='close_notice' style='padding-left: 10px;'>No Outstanding Principal after this repayment. Would you like to close this loan ?</strong>";
			$("input[name='close_loan']").first().parent().append($notice);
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
	if($("input[name='payment_schedule1_principal[]']").length)
	{
		calculate_payment_schedule();
		calculate_payment_schedule_total();
	}
	
	//Api request for interview module
	$(".api_fetch").click(function(){
		$("#credit_report_url").hide();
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
			$.get(site_url("interview/index/")+$id+"/"+$uid, function(data){
				if(data)
				{
					$this.parents(".site_data").children(".api_data").html(data);
				}
				else
				{
					$this.parents(".site_data").children(".api_data").html("No Results Found");
					//$("#credit_report_url").attr("href", "").hide();
				}
				/*
				$borrower_name = encodeURIComponent($("#api_name").val());
				if($borrower_name)
				{
					$credit_report_url = $("#credit_report_url").attr("href") + "&ID="+$uid+"&Name="+$borrower_name;
					//console.log($("#credit_report_url").attr("href"));
					$("#credit_report_url").attr("href", $credit_report_url).show();
				}
				*/
				$credit_report_url = $("#credit_report_url").attr("data-url") + "&ID="+$uid;
				$("#credit_report_url").attr("href", $credit_report_url).show();
			});
		}
		
		return false;
	});
	
	$("#api_fetch_all").click(function(){
		$uid = $("#api_uid").val();
		if($uid == "")
		{
			alert("No Identification Number entered.");
		}
		else
		{
			$(".api_fetch").trigger("click");
		}
		
		return false;
	});
	
	//Demand Letter
	$(".demand_letter_entry_form #application_id, .demand_letter_entry_form #date").change(function()
	{
		calculate_repayment();
		window.setTimeout("calculate_repayment_total()",4000);
	});
	$(".demand_letter_entry_form #principal, .demand_letter_entry_form #interest, .demand_letter_entry_form #late_fee, .demand_letter_entry_form #late_interest, ").change(function()
	{
		calculate_repayment_total();
	});
	calculate_repayment_total();
	
	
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
			if($(this).html() == "Rest") $(this).remove();
		})
	}
	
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
	$steps = $flows.length;
	var $fx = 0;
	var $fx1 = 0;
	//var $seed = 0.1; //10% to start testing
	for(var $i = 0; $i < $steps; $i++)
	{
		$fx += $flows[$i]*Math.pow((1+$seed), ($steps-$i));
		//console.log($flows[$i]+"*"+(1+$seed)+"^"+($steps-$i));
		$fx1 += ($steps-$i)*$flows[$i]*Math.pow((1+$seed), ($steps-$i-1));
		//console.log(($steps-$i)*$flows[$i]+"*"+"("+(1+$seed)+")^("+($steps-$i-1)+")");
	}
	//console.log("FX: " + $fx + " FX1: " + $fx1);
	var $distraction = $fx/$fx1;
	var $seed1 = $seed - $distraction;
	if($fx/$fx1 > 0.000001 || $fx/$fx1 < 0)
	{
		//console.log("again " + $seed1);
		if($seed1 < 0)
		{
			return irr($flows, Math.random());
		}
		else
		{
			return irr($flows, $seed1);
		}
	}
	else
	{
		//console.log("done " + $distraction);
		return $seed;
	}
}

function calculate_eir($flows, $payment_frequency)
{
	var $irr = irr($flows, 0.1)
	var $irr_rounded = Math.round($irr*10000)/100;
	//console.log($payment_frequency);
	var $eir = Math.pow((1+$irr), $payment_frequency)-1;
	var $eir_rounded = Math.round($eir*10000)/100;
	//console.log("IRR: " + $irr_rounded + " EIR: " + $eir_rounded);
	
	$("#disbursement1_eir").val($eir_rounded);
	$("#disbursement1_irr").val($irr_rounded);
}

//var $payment_frequency = 12;
//var $flows = new Array(-1000, 200, 200, 200, 200, 200, 200);

//get_eir($flows, $payment_frequency);
