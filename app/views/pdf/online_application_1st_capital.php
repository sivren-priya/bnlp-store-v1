
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			body{font-size: 10pt; color: rgb(31,56,100);
			font-family:"Calibri (Body)";}
		   
			hr {
				padding: 0px;
				margin: 2px;    
			}

			.column2 {
			  float: left;
			  width: 49%;
			  padding: 0px;
			  height: 20%; /* Should be removed. Only for demonstration */
			}


			.pad {
				padding-top:0px;
			}
			
			.italic-data{
				font-size: 10.5pt;
				font-weight: bold;
				font-style: italic;
			}
						
			input[type="checkbox"]{
			  width: 50px; /*Desired width*/
			  height: 50px; /*Desired height*/
			}			
			.checkbox{
			  width: 50px; /*Desired width*/
			  height: 50px; /*Desired height*/
			}

				
			/* Create two equal columns that floats next to each other */
			.column {
			  float: left;
			  width: 49%;
			  padding: 0px;
			  height: 100%; /* Should be removed. Only for demonstration */
			}

			
			/* Clear floats after the columns */
			.row:after {
			  content: "";
			  clear: both;
			}
			
			#box1 {
			  padding: 0px;  
			  border: 1px solid blue;
			}

			#box2 {
			  padding: 0px;  
			  border: 1px solid blue;
			}
		
	</style>
	
	</head>
	<body>
		<?php 
			//Logo and letter head stuff
			$logo = "<img  src='".BASEURL."files/images/first_capital.jpg"."'/>" ;
			//die($logo);
			//$logo = get_option('application_logo') ? "<img style=\"height: 60px;\" src='".BASEURL."files/images/".get_option('application_logo')."'/>" : "";
			$lender_name = get_option('lender_name');
			//die($logo);
			$registration_number = get_option('registration_number');
			$reference_number = get_option('reference_number');
			$lender_address = get_option('address1');
			if(get_option('service_phone')) $lender_phone[] = get_option('service_phone');
			//if(get_option('hand_phone')) $lender_phone[] = get_option('hand_phone');
			$lender_phone = implode(", ", $lender_phone);

			$letter_head = 
			"<table class='letter_head' style=\"width: 98%; margin: 0;\">
			<tr>
				<td style=\" width: 98%;text-align:center; \">$logo</td>
				<td style=\" width: 98%;text-align:center; font-size: 14pt;color: black; font-weight:bold; \">LOAN APPLICATION FORM</td>
			</tr>
			
			</table>";
		?>

		<h1> 
			<table class='letter_head' style="margin: 0;">
			<tr>
				<td style="height:10px !important;text-align:left;"><?php echo $logo; ?></td>
				<td  valign="bottom"  style="padding-left:15px;text-align:center; font-size: 14pt;color: black; font-weight:bold;">LOAN APPLICATION FORM</td>
			</tr>
							
			
			</table>
		</h1>

		
		<div class="row">
			<div  id ="box1" class="column out" style="border-color:black;background-color:#fff;">
				
				<table width="100%" style="padding-left: 5px">
					<tr>
						<td style="text-align: center;"> 
							<span style="font-size: 14pt;color: black"> <strong> <u> MY PERSONAL DETAILS </u></strong>  </span> 
						</td>
					</tr>
					<span> </span>
					<tr > 
						 <td class="pad"> <strong> NAME as in NRIC/Passport: <span class="italic-data"> <?php echo $borrower?>  </span></strong> </td>
					</tr>
					<!--<tr> 
						 <td>  <strong style="font-size: 8pt"> FULL NAME: <?php echo $borrower?></strong>  </td>
					</tr> -->
					<tr>
						<td class="pad"> <strong> NRIC NO./FIN NO: <span class="italic-data"><?php echo $b_uid; ?> </span> </strong> </td>

					</tr>
				 	<hr />
					<tr>
						<td class="pad">   <strong> Gender </strong>
							  	<input type="checkbox" 
							  	<?php 
							if ($b_gender == 'Female')
							echo 'checked="true"';
							else
							echo ''; ?> >   Female</input>
							  	 
							  	 <input type="checkbox" 
							  	 <?php 
							if ($b_gender == 'Male')
							echo 'checked="true"';
							else
							echo ''; ?>
							  	 >  Male </input> 
					   <strong>  Date of Birth: <span class="italic-data"><?php echo $b_dob; ?> </span></font></strong> </td>
					 </tr>
					 <hr />
					 <tr>
				    	<td class="pad"> <strong> Race: <span class="italic-data"><?php echo $b_race; ?> </span></strong> </td>
				    </tr>
				    <hr />
					 <tr>
					 	
					 	<td class="pad">  <strong> Marital Status :  
					 		<?php echo $b_marital_status; ?> </strong>
							  		 
				    	</td>
				    </tr>
				    <hr />
				    <tr>
				    	<td class="pad"> <strong> No of Children: <span class="italic-data"> <?php 
				    	$result = ($no_of_children == 0) ? '' : $no_of_children;
				    	echo $result; ?> </span></strong></td>
				    </tr>
				    <hr />
				    
				    <tr>
				    	<td class="pad"> <strong> Email: <span class="italic-data"><?php echo $b_email; ?> </span></strong> </td>
				    </tr>
				    <hr />
				    <tr>
				    	<td class="pad">   <strong> HP1: <span class="italic-data"><?php echo $phone_no_1 ?> </span></strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				    		<strong>
				   			<input type="checkbox" <?php 
							if ($phone_no_1_type == 'postpaid')
							echo 'checked="true"';
							else
							echo ''; ?>> POSTPAID </input> 
				   			<input type="checkbox" <?php 
							if ($phone_no_1_type == 'prepaid')
							echo 'checked="true"';
							else
							echo ''; ?>> PREPAID </input> </span> </strong></td>
				    </tr>

			       <tr>
				    	<td class="pad">   <strong> HP2: <span class="italic-data"><?php echo $phone_no_2 ?> </span></strong>  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				    		<strong>
				   			<input type="checkbox" <?php 
							if ($phone_no_2_type == 'postpaid')
							echo 'checked="true"';
							else
							echo ''; ?>> POSTPAID </input> 
				   			<input type="checkbox" <?php 
							if ($phone_no_2_type == 'prepaid')
							echo 'checked="true"';
							else
							echo ''; ?>> PREPAID </input> </span> </strong></td>
				    </tr>
				   
					<hr />
				   	</tr>
				   	<tr>
			   		  	<td class="pad"> <strong> Address: <span class="italic-data"><?php echo $block_address; ?> </span></strong> </td>
					
				   	</tr>

				   	<tr>
		   			  	<td class="pad"> <strong> Unit No #: <span class="italic-data"><?php echo $unit_address; ?> </span></strong> </td>
				
				   	</tr>

				   	<tr>
		   			  	<td class="pad"> <strong> Postcode: <span class="italic-data"><?php echo $postal; ?> </span> </strong> </td>
				
				   	</tr>
				   	<hr />
				   	<tr>
 						<td class="pad"> <strong> Residential status: <span class="italic-data">
 							<?php echo $residential_status; ?> </span></strong>
						
						   
						</td>
				   	</tr>

				   	<tr>

				   	
				   		<td class="pad" > <strong> Residential type: <span class="italic-data">
				   			<?php echo $b_residential_type; ?> </span> </strong>
					  		
						</td>
					</tr>
					<hr />
				  		
			   		
			   		<tr>
			   			<td class="pad" style="font-size: 14pt;color: black;text-align: center;"> <strong> <u> EMPLOYMENT </u> </strong> </td>
			   		</tr>
			   		<br /> <br />
			   		<tr>
			   			<td class="pad"> <strong> Name of the Employer: <span class="italic-data"><?php echo $b_company; ?> </span></strong> </td>
			   		</tr>
			   		<br /> <br />
			   		<!--<tr>
			   			<td class="pad" class="italic-data"> 
			   				
			   				<input type="checkbox" <?php 
								//if ($employment_type == 'Self Employed')
								//echo 'checked="true"';
								//else
								//echo ''; ?>> </input> <strong> Self-Employed </strong> </td>
			   		</tr>
						
					<tr>
						<td class="pad" class="italic-data"> 
							<input type="checkbox" <?php 
								//if ($employment_type == 'Employee')
								//echo 'checked="true"';
								//else
								//echo ''; ?>> </input> <strong> Employee </strong> </td>
					</tr> -->

					<tr>
						<td class="pad" > <strong> Occupation/Position: <span class="italic-data"> <?php echo $b_designation;?>  </span></strong> </td>
					</tr>
					<br /> <br />
					<tr>
						<td class="pad"> <strong> Length of Employment: </strong> <span class="italic-data"><?php 
							$employee_year = $employee_year ==0 ? '' : $employee_year;
							echo $employee_year; ?> </span><strong> Year &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</strong> <span class="italic-data"> <?php 
							$employee_month = $employee_month ==0 ? '' : $employee_month;
							echo $employee_month; ?> </span> <strong> Months </strong> </td>
					</tr>
					<br /> <br />
					<tr>
						<td class="pad"> <strong> Monthly Income: <span class="italic-data"> <?php echo $monthly_income; ?> </span></strong> 
							  
						</td>
					</tr>
					<br /> <br />
					<tr>
						<td class="pad"> <strong> Pay Day: <span class="italic-data"> <?php 
						$pay_day = unserialize($b_payday);
						$numItems = count($pay_day);
						$i = 0;
					  		foreach ($pay_day as $key => $value) {
					  			if(++$i === $numItems) {
								    echo $value;
								}else{
					  				echo $value . ", ";
								}
					  		}	

						 ?> </span></strong> </td>
					</tr>
					<br /> <br />
					<tr>
						<td class="pad"> <strong> Bonus </strong> 
							<input type="checkbox" <?php 
							if ($b_bonus == '1')
							echo 'checked="true"';
							else
							echo ''; ?>> Yes </input> 
					  		<input type="checkbox" <?php 
							if ($b_bonus == '2')
							echo 'checked="true"';
							else
							echo ''; ?>> No </input>
					  		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  		
					  		<br /> <br />
					  		<strong>Bonus On: <span class="italic-data"><?php 
					  		$bonus_on = unserialize($b_bonus_date);
					  		$numItems = count($bonus_on);
							$i = 0;
					  		foreach ($bonus_on as $key => $value) {
				  				if(++$i === $numItems) {
								    echo $value;
								}else{
					  				echo $value . ", ";
								}
					  		}	


					  		
					  		 ?> </span> </strong> 
					  	</td>
					</tr>
					<br /> <br />
					
					<tr>
						<td class="pad"> <strong> Office Address: <span class="italic-data"> <?php echo $b_address2; ?> </span></strong> 
					  	</td>
					</tr>
					<br /> <br />
					
					<tr>
						<td class="pad"> <strong> Office No: <span class="italic-data"><?php echo $b_work_phone; ?> </span></strong>
						
							 
					  	</td>
					</tr>
					<br /> <br />
					
					<tr>
						<td class="pad"> <strong> Site Office (IF any): <span class="italic-data"><?php echo $b_site_company;?> </span></strong> 
					  	</td>
					</tr>

					<br /> 
						
					
				</table>
				
				
			</div>
			<div id ="box2" class="column out" style="border-color:black;background-color:#fff;">
				<div style="padding-top: 10px;padding-left:10px;padding-bottom: 0px">
					<table>
						<tr>
							<td style="text-align: left; font-size: 11.4pt !important"> <strong> Loan Amount Required: <span class="italic-data">$ <?php 
							$result = $amount == '0.00' ? '' : $amount;
							echo $result; ?> </span></strong> </td>
						</tr>

						<tr>
							<td style="text-align: left; font-size: 11.4pt !important"> <strong> Purpose of Loan: <span class="italic-data"><?php echo $b_purpose?> </span></strong> </td>
						</tr>

						
						<tr>
							<td> <strong> Outstanding Credit Card / Personal Loans with bank </strong> <?php //echo $os_credit_cards ? 'Yes' : 'No'; ?>
							<input type="checkbox" <?php 
							if ($outstanding_credit == 'Yes')
							echo 'checked="true"';
							else
							echo ''; ?>> Yes </input> <input type="checkbox" <?php 
							if ($outstanding_credit =='No')
							echo 'checked="true"';
							else
							echo ''; ?>> No </input> </td>
						</tr>

						<!--<tr>
							<td> <strong> If YES, please specify Banks </strong> <span class="italic-data"><?php //echo $os_banks ? $os_banks : "-"; ?> </span></td>
						</tr> -->

						<tr>
							<td> <strong> Current Total Monthly Repayment Amount $ <span class="italic-data"><?php echo $b1_total_repayment_amount ? $b1_total_repayment_amount : '-'; ?></span> </strong></td>
						</tr>
						<hr />
						<tr>
							<td> <strong> Outstanding loan from other licensed moneylender 
							<br />  
								<input type="checkbox" <?php 
							if ($outstanding_loan == 'Yes')
							echo 'checked="true"';
							else
							echo ''; ?>> Yes </input> 
					  		<input type="checkbox" <?php 
							if ($outstanding_loan == 'No')
							echo 'checked="true"';
							else
							echo ''; ?>> No </input>

							 </strong></td>
						</tr>

						

					</table>
				</div>
				<div style="padding-top: 0px;padding-left: 10px;padding-right: 10px;padding-bottom: 0px">
					<table border="1" style="border-collapse: collapse;border: 1px solid black;padding: 0px !important" >
								<tr style="padding-left: 10px !important;">
									<th style="padding-left: 10px;"> Loan Date  </th>
									<th > Name of Moneylender   </th>
									<th > Loan Amount </th>
									<th > Payment Mode  </th>
									<th > Outstanding Loan  </th>
								</tr>


								   <?php
        
					        $count = 0;  
					        $c = 0;	
							$refs = unserialize(stripslashes($financial_information));
								//print_r($refs);
								//exit;
							foreach($refs['moneylender'] as $k=>$f)
							{	
								$c++;
								
								if($refs['moneylender'][$k]){
									$count++;
									  ?>
									  
								<tr>
									<td style="text-align:center;font-weight: bold" > <?php echo $refs['loandate'][$k]; ?> </td>
									<td style="text-align:center;font-weight: bold"  > <?php echo $refs['moneylender'][$k]; ?> </td>
									<td style ="text-align:center;font-weight: bold" > <?php echo $refs['loanamount'][$k]; ?> </td>
									<td style="text-align:center;font-weight: bold"  > <?php echo $refs['paymode'][$k]; ?></td>
									<td style ="text-align:center;font-weight: bold"  > <?php echo $refs['outstanding_loan'][$k]; ?></td>
								</tr>

							<?php
													
									}
								}
								
							  if ($count == 0) {
							  	for ($i=1;$i<=8;$i++)	{
					          ?>
					          <tr>
									<td   height="30">  </td>
									<td   height="30">  </td>
									<td   height="30">  </td>
									<td   height="30"> </td>
									<td   height="30"> </td>
									<td   height="30">  </td>
									<td   height="30"> </td>
									<td   height="30"> </td>
									
								</tr>
							 <?php } } ?>


							  <?php if ($count == 1) {
							  	for ($i=1;$i<=7;$i++)	{
					          ?>
					          <tr>
									<td   height="30">  </td>
									<td   height="30">  </td>
									<td   height="30">  </td>
									<td   height="30"> </td>
									<td   height="30"> </td>
									<td   height="30">  </td>
									<td   height="30"> </td>
									<td   height="30"> </td>
									
								</tr>
							 <?php } } ?>

							  <?php if ($count == 2) {
							  	for ($i=1;$i<=6;$i++)	{
					          ?>
					          <tr>
									<td   height="30">  </td>
									<td   height="30">  </td>
									<td   height="30">  </td>
									<td   height="30"> </td>
									<td   height="30"> </td>
									<td   height="30">  </td>
									<td   height="30"> </td>
									<td   height="30"> </td>
									
								</tr>
							 <?php } } ?>

							 <?php if ($count == 3) {
							  	for ($i=1;$i<=5;$i++)	{
					          ?>
					          <tr>
									<td   height="30">  </td>
									<td   height="30">  </td>
									<td   height="30">  </td>
									<td   height="30"> </td>
									<td   height="30"> </td>
									<td   height="30">  </td>
									<td   height="30"> </td>
									<td   height="30"> </td>
									
								</tr>
							 <?php } } ?>

							 <?php if ($count == 4) {
							  	for ($i=1;$i<=4;$i++)	{
					          ?>
					          <tr>
									<td   height="30">  </td>
									<td   height="30">  </td>
									<td   height="30">  </td>
									<td   height="30"> </td>
									<td   height="30" > </td>
									<td   height="30">  </td>
									<td   height="30"> </td>
									<td   height="30"> </td>
									
								</tr>
							 <?php } } ?>


						
					</table>
				</div>

				<div style="padding-left: 10px;padding-right: 5px">
					<table>
					
					<tr >
					  <td > <strong> Are you bankrupt? </strong>  <input type="checkbox" 
					

				class="checkbox">&nbsp;Yes /<input type="checkbox" class="checkbox"  >&nbsp;No</td>
					 </tr>

					 <tr >
					  <td > <strong> Are you a politically-exposed person? </strong>  <input type="checkbox" 
					

				class="checkbox">&nbsp;Yes /<input type="checkbox" class="checkbox">&nbsp;No </td>
					 </tr>

				  	<tr >
					  <td > <strong> If Yes, please specify: </strong> ___________________ </td>
			 		</tr>

			 		 <tr >
					  <td > <strong> Any Litigation Against You:  </strong>   <input type="checkbox" 
					

				class="checkbox">&nbsp;Yes /<input type="checkbox" class="checkbox"  >&nbsp;No</td>
					 </tr>
					 <tr >
					  	<td > <strong> Is there any other individual or company that will benefit from this loan? (Beneficial Customer)  </strong> <br />
					  	 <input type="checkbox" 
					

				class="checkbox">&nbsp;Yes / <input type="checkbox" class="checkbox" >&nbsp;No</td>
					 </tr>

					 <tr >
					  <td > <strong> If Yes, please specify: </strong> ___________________  <hr /></td>
			 		</tr>
		 		 	<tr >
					  <td style="text-align: center;color:red;"> <strong> <h3> <u> DECLARATION </u></h3> </strong> </td>
			 		</tr>
			 		<tr >
					  <td style="text-align: justify; font-size: 8pt !important"> <p> Declare and warrant that the information given in this application and all documents submitted to you are complete; true and accurate. If any of the information given herein changes or become inaccurate in any way. I shall immediately notify you of any such change and/or inaccuracy. </p>
					  <p> I/We hereby irrevocably authorize 1st Capital Pte Ltd its agent/s and /or representatives to conduct credit searches to facilitate the assessment of my loan application such consent shall be valid throughout the tenure of my /our loan/s.</p>
					  <p>Authorize and give your consent to release all or some of my information to the Registry of Moneylenders, Moneylenders Credit Bureau, Debt Recovery Agent and Law firm.  </p>
					  <p>Declare that I/we am/are not bankrupt and no Statutory Demand has been served on me/us.</p>
					  <!--<p>I hereby irrevocably consent <strong> The Company </strong> to perform credit searches on my personal credit searches on my personal credit history/s and/or payment records for ALL my outstanding debts with ALL credit/financial institutions in Singapore. </p> -->
					   </td>
			 		</tr>
			 		
			 		
				</table>
				<hr style="padding: 0px!important" />
				<div style="padding-left:0px">
					<table>
						<br />
						<tr>
							<td  style="text-align: left; color:black;font-size: 11.4pt !important">  <strong>Applicant's Signature: </strong>  </td>
						</tr>
						<br />
						
						<tr>
							<td style="text-align: left; color:black;font-size: 11.4pt !important"> <strong>Date: <?php echo $date?> </strong>
						</td>
					</table>

				</div>

				</div>
				
			</div>
		</div>

		<!--<pagebreak />

		<div class="row">
			<div id="example3" class="column2 out" style="border-color: black;background-color: #fff">
				<table>
					
				</table>
			</div>
			<div id ="example4" class="column2 out" style="border-color:black;background-color:#fff;">
				
				
				
			</div>
		</div> -->

		<h1> 
			<table class='letter_head' style="margin: 0;">
			<tr>
				<td style="height:10px !important;text-align:left;"><?php echo $logo; ?></td>
				<td  valign="bottom"  style="padding-left:15px;text-align:center; font-size: 14pt;color: black; font-weight:bold;">LOAN APPLICATION FORM</td>
			</tr>
							
			
			</table>
		</h1>


		<div class="row">
			<div  id ="box1" class="column2 out" style="border-color:black;background-color:#fff;">
				
				<table width="100%" style="padding-left: 5px">
					<tr>
						<td class="pad" style="font-size: 14pt;color: black;text-align: center;"> <strong><u> NEXT OF KIN </u> </strong> </td>
					</tr>
					<tr>
								<td class="pad"> <strong> Name: <span class="italic-data"> <?php echo $nok_name; ?> </span></strong> </td>
						 </tr>
						 <tr >
						  	<td class="pad"> <strong> Relationship: <span class="italic-data"> 
						  		<?php echo $nok_relation; 
						  		if ($nok_relation == 'Other') {
						  			echo "-". $other_reason_1;
						  		}
						  		?> </span></strong> </td>
						 </tr>
						 <br />
							<tr>
						  	<td class="pad"> <strong> Contact No: <span class="italic-data"><?php echo $nok_contact; ?> </span> </strong> </td>
						 </tr>
						 <br />
							<tr>
						  	<td class="pad"> <strong> Occupation: <span class="italic-data"><?php echo $nok_occupation; ?> </span> </strong> </td>
						 </tr>
						 <br />
						 <br />
						 <tr>
								<td class="pad"> <strong> Name: <span class="italic-data"> <?php echo $nok_name_2; ?> </span></strong> </td>
						 </tr>
						 <tr >
						  	<td class="pad"> <strong> Relationship: <span class="italic-data"><?php echo $nok_relation_2; 
						  		if ($nok_relation_2 == 'Other') {
						  			echo "-". $other_reason_2;
						  		}
						  	?> </span></strong> </td>
						 </tr>
						 <br />
							<tr>
						  	<td class="pad"> <strong> Contact No: <span class="italic-data"><?php echo $nok_contact_2; ?> </span></strong> </td>
						 </tr>
						 <br />
							<tr>
						  	<td class="pad"> <strong> Occupation: <span class="italic-data"><?php echo $nok_occupation2; ?> </span> </strong> </td>
						 </tr>
					
				</table>
			</div>
			<div id ="box2" class="column2 out" style="border-color:black;background-color:#fff;">
				
					<table width="100%" style="padding-left: 5px">
						<tr><td class="pad" style="font-size: 14pt;color: black;text-align: center;"> <strong> <u> EMPLOYMENT </u> </strong> </td>
						</tr>

						<tr>
				  		<td class="pad"> <strong> Superior Name: <span class="italic-data"><?php echo $b_direct_superior; ?> </span></strong> 
				  			
					  	</td>
					</tr>
					<br /> 
					<tr>
						<td class="pad"> <strong> Superior Position: <span class="italic-data"> </span><?php echo $b_position_occupation; ?></strong> 
					  	</td>
					</tr>
					<br /> 
					<tr>
						<td class="pad"> <strong> Contact Number: <span class="italic-data"><?php echo $employee_phone; ?> </span></strong> 
					  	</td>
					</tr>
					
					</table>
				
			</div>
		</div>

		

		
	</body>
</html>
