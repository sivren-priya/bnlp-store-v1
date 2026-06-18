
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >

    <title> </title>
    <head>
        <meta name="googlebot" content="noindex">

        <style>
            .line{
                line-height: 26pt;
            }
            .bold{
                font-weight: bold;
            }
            .heading-txt {
                font-family: 'Arial';
                font-size: 13px; /* 9.5 pt */
                font-weight: bold;
            }

            .letter-head {
                font-family: 'Arial';
                font-size: 22px; /* 17 pt */
                font-weight: bold;
            }

            .head-normal{
                font-family: 'Arial' !important;
                font-size: 14px !important; /* 10.5 pt */
                font-weight: normal !important;
            }

            .head-bold{
                font-family: 'Arial' !important;
                font-size: 14px !important; /* 10.5 pt */
                font-weight: bold !important;
            }

            .normal-txt {
                font-family: 'Arial' !important;
                font-size: 12px !important; /* 8.5 pt */
                font-weight: normal !important;
            }

             .normal-txt-bold {
                font-family: 'Arial' !important;
                font-size: 12px !important; /* 8.5 pt */
                font-weight: bold !important;
            }

            .company-header {
                font-family: 'Arial';
                font-size: 12px; /* 9 pt */
                font-weight: bold;
            }

            .company-address {
                font-family: 'Arial';
                font-size: 12px; /* 9 pt */
                font-weight: normal;
            }

            .application-header {
                font-family: 'Arial';
                font-size: 15px; /* 11.5 pt */
                font-weight: bold;
            }

            p {
                font-family: 'Arial' !important;
                font-size: 11.7px !important; /* 8.5 pt */
                font-weight: normal !important;
                text-align: justify;
            }

            hr {
                padding: 0px !important;
                margin: 0px !important;
            }

            #top {
                border-collapse: collapse;
            }

            #top td, #top th {
                border: 0px solid #000;
            }

            #tophead {
                border-collapse: collapse;
            }

            #tophead td, #tophead th {
                border: 0px solid #000;
            }

            #top1 {
                border-collapse: collapse;
            }

            #top1 td, #top1 th {
                border: 0px solid #000;
            }

            #top2 {
                border-collapse: collapse;
            }

            #top2 td, #top2 th {
                border: 1px solid #000;
                padding: 5px;
            }
            
            .center {
                height: 25px;
                vertical-align: middle;
            }

            .text-center {
                text-align: center;
            }

            .underline{
                border-bottom: 1px dotted #000;
                width: 100%;
                display: block;
            }
            
            
        </style>
    </head>

    <body>
        <?php 
            if (session_get('logged') != true)
            die();
        ?>
        <table width="100%">
            <tr>
                <td style="width: 100px">
                    <?php
                        $logo = "<img  width='150' height='75' src='".BASEURL."files/images/365_logo.jpg"."'/>" ;
                        ?>
                    <?php echo $logo; ?>	
                </td>

                <td valign="middle" style="text-align: left">
                    <span class="company-header"> 365 CREDIT SOLUTIONS PTE LTD </span> <br />
                    <span class="company-address">LICENSED MONEYLENDER </span> <br />
                    <span class="company-address">14 SCOTTS ROAD #03-64 </span> <br />
                    <span class="company-address">FAR EAST PLAZA SINGAPORE 228213</span> <br />
                </td>

                <td style="text-align: right" valign="middle">
                    <span class="application-header">Loan Application Form</span>
                </td>
            </tr>
        </table>

        <table  cellpadding="0" cellspacing="0"  
            style="width: 100%;height: 100% !important">
            <tr >
                <td  class="heading-txt" style="color:white;background:black;border-left:0px solid; border-right:0px solid;vertical-align: middle;text-align: left;"> Applicant's Particulars	 </td>
            </tr>
        </table>
        
        <table>
            <tr>
                <td class="center" style="width:130px;">
                    <p class="normal-txt"><span class="bold">Name&nbsp;(as&nbsp;in&nbsp;NRIC): </span></p>
                </td>
                <td  colspan="4" class="center underline text-center">
                    <p class="normal-txt"> <?php echo strtoupper($name); ?> </p>
                </td>
               
                <td class="center">
                    <p class="normal-txt"><span class="bold">NRIC&nbsp;/&nbsp;FIN&nbsp;No.:</span></p>
                </td>
                <td colspan="2" class="center underline text-center">
                    <p class="normal-txt"><?php echo  strtoupper($uid); ?></p>
                </td>
            </tr>

            <tr>
                <td class="center">
                    <p class="normal-txt"><span class="bold">Nationality:</span></p>
                </td>
                <td colspan="3" class="underline text-center center">
                    <p class="normal-txt"><?php echo strtoupper($country_id); ?></p>
                </td>

                <td class="center">
                    <p class="normal-txt"><span class="bold">D.O.B&nbsp;(DD/MM/YYYY): </span></p>
                </td>
                <td colspan="3" class="underline text-center center">
                    <p class="normal-txt"><?php echo $dob; ?></p>
                </td>
                
            </tr>

            <tr>
                <td class="center">
                    <p class="normal-txt"><span class="bold">Residential&nbsp;Address:</span></p>
                </td>
                <td  colspan="7" class="underline text-center center" >
                    <p class="normal-txt"><?php   
                    $pos = strrpos($block_address, "SINGAPORE");
                    $unit_address = $unit_address . " ";
                    $addr = substr_replace($block_address, $unit_address, $pos, 0);
                    echo strtoupper($addr);  ?> </p>
                </td>
            </tr>
            <tr>
                <td class="center">
                    <p class="normal-txt"><span class="bold">Residential&nbsp;Status:</span></p>
                </td>
                <td colspan="3" class="underline text-center center">
                    <p class="normal-txt"><?php echo strtoupper($residential_status); ?></p>
                </td>
               
                <td class="center">
                    <p class="normal-txt"><span class="bold">Type&nbsp;of&nbsp;Property:</span></p>
                </td>
                <td colspan="3" class="underline text-center center">
                    <p class="normal-txt"><?php echo strtoupper($residential_type); ?></p>
                </td>
                
            </tr>
            <tr>
                <td class="center">
                    <p class="normal-txt"><span class="bold">Marital&nbsp;Status:</span></p>
                </td>
                <td class="underline text-center center">
                    <p class="normal-txt"> <?php echo strtoupper($marital_status); ?> </p>
                </td>
                <td colspan="2" class="center">
                    <p class="normal-txt"><span class="bold">Highest&nbsp;Education&nbsp;Level:</span></p>
                </td>
                <td class="underline text-center center">
                    <p class="normal-txt"><?php echo strtoupper($education_level); ?></p>
                </td>
                <td colspan="2" class="center">
                    <p class="normal-txt"><span class="bold">No.&nbsp;of&nbsp;Dependents: </span></p>
                </td>
                <td class="underline text-center center">
                    <p class="normal-txt"><?php echo $dependants; ?></p>
                </td>
            </tr>
        </table>

        <table>
            <tr>
                <!--<td class="center" style="width:130px;">
                    <p class="normal-txt"><span class="bold">Mobile&nbsp;No.:</span></p>
                </td>
                <td class="underline text-center center"  bgcolor="#F1F1F1" style="width:132px;">
                    <p class="normal-txt"><?php echo $sms_phone; ?></p>
                </td>
                <td class="center" style="width:100px;">
                    <p class="normal-txt"><span class="bold">Home&nbsp;No.:</span></p>
                </td>
                <td class="underline text-center center" bgcolor="#F1F1F1" style="width:132px;">
                    <p class="normal-txt"><?php echo $home_phone; ?></p>
                </td>
                <td class="center" style="width:100px;">
                    <p class="normal-txt"><span class="bold">Office&nbsp;No.: </span></p>
                </td>
                <td class="underline text-center center" bgcolor="#F1F1F1" style="width:132px;">
                    <p class="normal-txt"><?php echo $work_phone; ?></p>
                </td> -->


                <td class="center" style="width:130px;">
                    <p class="normal-txt"><span class="bold">Mobile&nbsp;No.:</span></p>
                </td>
                <td class="underline text-center center"  bgcolor="#F1F1F1" style="width:132px;">
                    <p class="normal-txt"><?php echo $sms_phone; ?></p>
                </td>
                <td class="center" style="width:100px;">
                    <p class="normal-txt"><span class="bold">Home&nbsp;No.:</span></p>
                </td>
                <td class="underline text-center center" bgcolor="#F1F1F1" style="width:132px;">
                    <p class="normal-txt"><?php echo $home_phone; ?></p>
                </td>
                <td class="center" style="width:100px;">
                    <p class="normal-txt"><span class="bold">Office&nbsp;No.: </span></p>
                </td>
                <td class="underline text-center center" bgcolor="#F1F1F1" style="width:132px;">
                    <p class="normal-txt"><?php echo $work_phone; ?></p>
                </td>
            </tr>
        </table>

        <br />
        
        <table id="tophead" cellpadding="0" cellspacing="0" style="width: 100%;height: 100% !important">
            <tr >
                <td  class="heading-txt" style="color:white;background:black;border-left:0px solid; border-right:0px solid;vertical-align: middle;text-align: left;"> <strong>Applicant's&nbsp;Employment</strong><strong>&nbsp;</strong><strong>Status</strong></td>
            </tr>
        </table>
        
        <table>
            <tr>
                <td class="center" width="100">
                    <p class="normal-txt"><span class="bold"> Job&nbsp;Status: </span> </p>
                </td>
                <td class="underline text-center center">
                    <p class="normal-txt"><?php echo strtoupper($job_status); ?></p>
                </td>
                <td class="center" >
                    <p class="normal-txt"><span class="bold"> Occupation: </span></p>
                </td>
                <td class="underline text-center center" width="300">
                    <p class="normal-txt"><?php echo strtoupper($occupation); ?></p>
                </td>
               
            </tr>
        </table>

        <table>
            <tr>
                <td class="center" width="100">
                    <p class="normal-txt"><span class="bold"> Company&nbsp;Name: </span> </p>
                </td>
                <td class="center underline text-center center">
                    <p class="normal-txt"><?php echo strtoupper($company); ?></p>
                </td>
                <td class="center" >
                    <p class="normal-txt"><span class="bold"> Date&nbsp;Joined: </span></p>
                </td>
                <td class="center underline text-center center" width="100">
                    <p class="normal-txt"><?php echo strtoupper($doj); ?></p>
                </td>
            </tr>
        </table>
        
        <table>
            <tr>
                <td class="center" width="100">
                    <p class="normal-txt"><span class="bold"> Company&nbsp;Address: </span> </p>
                </td>
                <td class="center underline text-center" width="651">
                    <p class="normal-txt"><?php  
                    $pos = strrpos($company_block_address, "SINGAPORE");
                    $company_unit_address = $company_unit_address . " ";
                    $addr = substr_replace($company_block_address, $company_unit_address, $pos, 0);
                    echo $addr;



                    //echo $company_block_address; echo " "; echo $company_unit_address;echo " "; echo $company_postal; ?></p>
                </td>
                
            </tr>
        </table>
        <table>
            <tr>
                <td class="center" width="100">
                    <p class="normal-txt"><span class="bold">  Payday&nbsp;Date: </span> </p>
                </td>
                <td class="center underline text-center center" bgcolor="#F1F1F1">
                    <p class="normal-txt"><?php $pay_day = unserialize($pay_day);
                        $numItems = count($pay_day);
                        $i = 0;
                            foreach ($pay_day as $key => $value) {
                                if(++$i === $numItems) {
                                    echo strtoupper($value);
                                }else{
                                    echo strtoupper($value) . ", ";
                                }
                            }   

                         ?></p>
                </td>
                <td class="center" >
                    <p class="normal-txt"><span class="bold"> Other&nbsp;Incoming&nbsp;Funds: </span></p>
                </td>
                <td class="underline text-center center" width="200" bgcolor="#F1F1F1">
                    <p class="normal-txt"><?php echo strtoupper($other_incoming_funds); ?></p>
                </td>
               
            </tr>
        </table>

         <table>
            <tr>
                <td class="center" width="100">
                    <p class="normal-txt"><span class="bold"> Immediate&nbsp;Superior&nbsp;Name: </span> </p>
                </td>
                <td class="center underline text-center center">
                    <p class="normal-txt"><?php echo strtoupper($direct_superior); ?></p>
                </td>
                <td class="center" >
                    <p class="normal-txt"><span class="bold"> Contact&nbsp;No.: </span></p>
                </td>
                <td class="center underline text-center center" width="100" bgcolor="#F1F1F1">
                    <p class="normal-txt"><?php echo $employee_phone; ?></p>
                </td>
               
            </tr>
        </table>

         <table>
            <tr>
                <td class="normal-txt-bold"> I am still under employment and did not tender a resignation from the above mentioned job. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
               
                <td class="center underline text-center normal-txt" width="100" bgcolor="#F1F1F1" style="font-family: 'Arial'">
                     <input type="checkbox" <?php 
                            if ($question == 'Yes')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Yes </input> 
                            <input type="checkbox" <?php 
                            if ($question == 'No')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> No </input>
                </td>
               
            </tr>
        </table>

        
        
        <br />
        <table id="tophead"
            cellpadding="0" cellspacing="0"  
            style="width: 100%;height: 100% !important">
            <tr >
                <td  class="heading-txt" style="color:white;background:black;border-left:0px solid; border-right:0px solid;vertical-align: middle;text-align: left;"> <strong>Half Yearly Statement and Repayment Receipt (Please delete accordingly)   </strong>     </td>
            </tr>
        </table>
        
        <table>
            <tr>
                <td class="normal-txt"> To be sent via: 
                    <?php if ($statement_receipt_sent_to != 'Home Address' ) { ?> <strike> Home Address </strike> <?php } else { ?>  Home Address <?php } ?> 
                    / 
                    <?php if ($statement_receipt_sent_to != 'Company Address') { ?> <strike> Company Address </strike> <?php } else { ?> Company Address <?php } ?>  / 

                    <?php if ($statement_receipt_sent_to != 'Email' ) { ?> <strike> Email </strike> 
                <?php } else {  ?> Email <?php } ?>

                    : <u><?php 

                    if (strtoupper($statement_receipt_sent_to) == 'EMAIL') {
                        echo strtoupper($email);
                    }

                    $pos = strrpos($block_address, "SINGAPORE");
                    $unit_address = $unit_address . " ";
                    $residential_addr = substr_replace($block_address, $unit_address, $pos, 0);

                    if (strtoupper($statement_receipt_sent_to) == 'HOME ADDRESS') {
                        echo strtoupper($residential_addr);
                    }

                    $pos = strrpos($company_block_address, "SINGAPORE");
                    $company_unit_address = $company_unit_address . " ";
                    $company_addr = substr_replace($company_block_address, $company_unit_address, $pos, 0);
                    
                    if (strtoupper($statement_receipt_sent_to) == 'COMPANY ADDRESS') {
                        echo strtoupper($company_addr);
                    }

                    //echo strtoupper($statement_receipt_sent_to); ?> </u> </td>
            </tr>

        </table>
        <br />
        <table id="tophead"
            cellpadding="0" cellspacing="0"  
            style="width: 100%;height: 100% !important">
            <tr >
                <td  class="heading-txt" style="color:white;background:black;border-left:0px solid; border-right:0px solid;vertical-align: middle;text-align: left;"> <strong> Loan Request   </strong>     </td>
            </tr>
        </table>
        
         <table>
            <tr>
                <td class="center" width="1">
                    <p class="normal-txt"><span class="bold"> Loan Amount Required ($): </span> </p>
                </td>
                <td class="center underline text-center" bgcolor="#F1F1F1" >
                    <p class="normal-txt"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </p>
                </td>
                <td class="center" >
                    <p class="normal-txt"><span class="bold"> Loan Duration: </span></p>
                </td>
                <td class="center underline text-center" width="1" bgcolor="#F1F1F1">
                    <p class="normal-txt"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
                </td>
               
            </tr>
        </table>
        <table>
            <tr>
                <td class="center" width="10">
                    <span class="normal-txt"><span class="bold"> Purpose of Loan: </span> 
                </td>
                <td class="center underline text-center normal-txt" bgcolor="#F1F1F1" style="font-family: 'Arial'">
                    <input type="checkbox" <?php 
                            if ($purpose == 'Medical Bills')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Medical Bills </input>  

                </td>
                <td class="center underline text-center normal-txt" bgcolor="#F1F1F1" style="font-family: 'Arial'">
                    <input type="checkbox" <?php 
                            if ($purpose == 'Educational Expenses')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Educational Expenses </input>  

                </td>
                <td class="center underline text-center normal-txt" bgcolor="#F1F1F1" style="font-family: 'Arial'">
                    <input type="checkbox" <?php 
                            if ($purpose == 'Household Bills')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Household Bills </input>  

                </td>
                <td class="center underline text-center normal-txt" bgcolor="#F1F1F1" style="font-family: 'Arial'">
                    <input type="checkbox" <?php 
                            if ($purpose == 'Credit Card Bills')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Credit Card Bills </input>  

                </td>
                <td class="center underline text-center normal-txt" bgcolor="#F1F1F1"  style="font-family: 'Arial'">
                    <input type="checkbox" <?php 
                            if ($purpose == 'Others')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Others </input>  

                </td>
            </tr>
        </table>
        <table>
            
            <tr>
                <td width="315" class="center ">
                    <p class="normal-txt bold">Please&nbsp;elaborate&nbsp;if&nbsp;you&nbsp;have&nbsp;ticked&nbsp;'Others'&nbsp;above:</p>
                </td>
                <td colspan="3" width="386" class="underline center normal-txt" bgcolor="#F1F1F1">
                    <p><?php echo strtoupper($purpose_others); ?> </p>
                </td>
            </tr>
            <tr>
                <td width="315" class="center normal-txt">
                    <p class="bold">Any&nbsp;Bankruptcy&nbsp;/&nbsp;Pending&nbsp;Writ&nbsp;of&nbsp;Summons&nbsp;/&nbsp;Lawsuits?</p>
                </td>
                <td width="57" class="center normal-txt" bgcolor="#F1F1F1">
                    <p>

                            <input type="checkbox" <?php 
                            if ($bankrupt == 'No')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> No </input>  </p>

                    </p>
                </td>
                <td width="100" class="center normal-txt" bgcolor="#F1F1F1">
                    <p><input type="checkbox" <?php 
                            if ($bankrupt == 'Yes')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Yes - Details </input> </p>
                </td>
                <td width="233" class="underline center normal-txt" bgcolor="#F1F1F1">
                    <p><?php echo strtoupper($bankrupt_details); ?></p>
                </td>
            </tr>
            <tr>
                <td width="315" class="center normal-txt" >
                    <p class="bold">Have&nbsp;you&nbsp;ever&nbsp;been&nbsp;convicted&nbsp;of&nbsp;a&nbsp;crime&nbsp;before?</p>
                </td>
                <td width="57" class="center normal-txt" bgcolor="#F1F1F1">
                    <p>

                        <input type="checkbox" <?php 
                            if ($crime == 'No')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> No </input> 

                    </p>
                </td>
                <td width="100" class="center normal-txt" bgcolor="#F1F1F1">
                    <p>
                        <input type="checkbox" <?php 
                            if ($crime == 'Yes')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Yes - Details </input> 

                    </p>
                </td>
                <td width="280" class=" normal-txt underline center" bgcolor="#F1F1F1"><?php echo strtoupper($crime_details); ?></td>
            </tr>
            
        </table>
        <br />
        <table id="top2">
             <tr >
                <td  colspan="2" width="750" class="heading-txt" style="color:white;background:black;border-left:0px solid; border-right:0px solid;vertical-align: middle;text-align: left;"> <strong>Current&nbsp;Outstanding&nbsp;Loans&nbsp;with&nbsp;Moneylenders</strong>     </td>
            </tr>            
            <tr>
                <td width="398" class="center" style="text-align: center;">
                    <p>Company&nbsp;Name</p>
                </td>
                <td width="301" class="center" style="text-align: center;">
                    <p>Principal&nbsp;Amount&nbsp;($)</p>
                </td>
            </tr>
            <?php
        
                $count = 0;  
                $c = 0; 
                $refs = unserialize(stripslashes($financial_information)); 

            ?>
            <tr>
                <td width="398" bgcolor="#F1F1F1" >
                    <p>1) <?php echo strtoupper($refs['moneylender'][0]); ?> </p>
                </td>
                <td width="301" bgcolor="#F1F1F1" style="text-align: center;">
                    <p><?php echo $refs['loanamount'][0]; ?></p>
                </td>
            </tr>
             <tr>
                <td width="398" bgcolor="#F1F1F1">
                    <p>2) <?php echo strtoupper($refs['moneylender'][1]); ?> </p>
                </td>
                <td width="301" bgcolor="#F1F1F1" style="text-align: center;">
                    <p><?php echo $refs['loanamount'][1]; ?></p>
                </td>
            </tr>
             <tr>
                <td width="398" bgcolor="#F1F1F1">
                    <p>3) <?php echo strtoupper($refs['moneylender'][2]); ?> </p>
                </td>
                <td width="301" bgcolor="#F1F1F1" style="text-align: center;">
                    <p><?php echo $refs['loanamount'][2]; ?></p>
                </td>
            </tr>
             <tr>
                <td width="398" bgcolor="#F1F1F1">
                    <p>4) <?php echo strtoupper($refs['moneylender'][3]); ?> </p>
                </td>
                <td width="301" bgcolor="#F1F1F1" style="text-align: center;">
                    <p><?php echo $refs['loanamount'][3]; ?></p>
                </td>
            </tr>
             <tr>
                <td width="398" bgcolor="#F1F1F1">
                    <p>5) <?php echo strtoupper($refs['moneylender'][4]); ?> </p>
                </td>
                <td width="301" bgcolor="#F1F1F1" style="text-align: center;">
                    <p><?php echo $refs['loanamount'][4]; ?></p>
                </td>
            </tr>
            
        </table>
        <table>
            <tr>
                <td>
                    <p>Please inform the loan officer if you have more than 5 outstanding loans.</p>
                </td>
            </tr>
        </table>
        <br />
        <br />
        <table width="100%">
            <tr >
                <td>
                    <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $date ?></p>
                    <p>______________________________</p>
                    <p>Applicant's Signature & Date </p>
                </td>
                <td style="text-align: right">
                    <p><?php echo $date ?></p>
                    <p>______________________________</p>
                    <p>Guarantor's Signature & Date </p>
                </td>

            </tr>
        </table>
        <pagebreak />

        <table>
            <tr>
                <td  colspan="5" width="760" class=" heading-txt" style="color:white;background:black;border-left:0px solid; border-right:0px solid;vertical-align: middle;text-align: left;"> <strong>
                    <input type="checkbox" <?php 
                            if ($next_of_kin == 'Next of Kin')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Next of Kin </input> 
                     /  
                     <input type="checkbox" <?php 
                            if ($next_of_kin == "Guarantor's Particulars")
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Guarantor's Particulars (Please tick accordingly)</input> 
                 </strong>     </td>
            </tr>
        </table>
        <table>
            <tr>
                <td class="center">
                    <p class="normal-txt"><span class="bold">Name&nbsp;(as&nbsp;in&nbsp;NRIC): </span></p>
                </td>
                <td  colspan="5" class="center underline text-center">
                    <p class="normal-txt"> <?php echo strtoupper($nok_name); ?> </p>
                </td>
               
                <td  class="center">
                    <p class="normal-txt"><span class="bold">NRIC&nbsp;/&nbsp;FIN&nbsp;No.:</span></p>
                </td>
                <td colspan="3"  class="center underline text-center">
                    <p class="normal-txt"><?php echo strtoupper($nok_uid); ?></p>
                </td>
            </tr>
            <tr>
                <td class="center" width="10">
                    <p class="normal-txt"><span class="bold">Nationality:</span></p>
                </td>
                <td colspan="2" class="underline text-center center"  style="width:100px;">
                    <p class="normal-txt"><?php echo strtoupper($country_id_2); ?></p>
                </td>
                
                <td class="center">
                    <p class="normal-txt"> <span class="bold"> D.O.B&nbsp;(DD/MM/YYYY): </span></p>
                </td>
                 <td colspan="2" class="underline text-center center"  style="width:100px;">
                    <p class="normal-txt"><?php echo $nok_dob; ?></p>
                </td>
               
                <td class="center">
                    <p class="normal-txt"><span class="bold">Marital&nbsp;Status:</span></p>
                </td>
                <td colspan="3" class="underline text-center center"  style="width:100px;">
                    <p class="normal-txt"><?php echo strtoupper($nok_marital_status); ?></p>
                </td>

               
            </tr>
            <tr>
                <td class="center">
                    <p class="normal-txt"><span class="bold">Residential&nbsp;Address:</span></p>
                </td>
                <td  colspan="9" class="underline text-center center" >
                    <p class="normal-txt"><?php 

                    $pos = strrpos($nok_block_address, "SINGAPORE");
                    $nok_unit_address = $nok_unit_address . " ";
                    $residential_addr = substr_replace($nok_block_address, $nok_unit_address, $pos, 0);
                    echo $residential_addr;


                    //echo $nok_block_address; echo " "; echo $nok_unit_address; echo " "; echo $nok_postal; ?> </p>
                </td>
                
            </tr>
            <tr>
                <td class="center">
                    <p class="normal-txt"><span class="bold">Residential&nbsp;Status:</span></p>
                </td>
                <td  class="center underline text-center" colspan="4">
                    <p class="normal-txt"> <?php echo strtoupper($nok_residential_status); ?> </p>
                </td>
               
                
                <td class="center" style="width:10px;">
                    <p class="normal-txt"><span class="bold text-center">Type&nbsp;of&nbsp;Property:</span></p>
                </td>
                <td class="underline text-center center" colspan="4">
                    <p class="normal-txt"><?php echo strtoupper($nok_residential_type); ?></p>
                </td>
                
            </tr>

            
           <!-- <tr>
                <td class="center" style="width:165px;">
                    <p class="normal-txt"><span class="bold">Relationship&nbsp;with&nbsp;Applicant:</span></p>
                </td>
                <td class="underline text-center center"  bgcolor="#F1F1F1" style="width:144px;">
                    <p class="normal-txt"><?php 

                    if (strtoupper($nok_relation) != 'OTHER') {
                        echo strtoupper($nok_relation);
                    } else {
                        echo strtoupper($nok_relation)." - " .strtoupper($other_reason_1);
                    }

                     ?> <p>
                </td>
                <td class="center" style="width:10px;">
                    <p class="normal-txt"><span class="bold">Email:</span></p>
                </td>
                <td class="underline text-center center" bgcolor="#F1F1F1" style="width:144px;">
                    <p class="normal-txt"><?php echo strtoupper($nok_email); ?> </p>
                </td>
               
            </tr> -->
        
            <tr>
                <td class="center">
                    <p class="normal-txt"><span class="bold">Relationship&nbsp;with&nbsp;Applicant:</span></p>
                </td>
                <td  colspan="4" class="underline text-center center" >
                    <p class="normal-txt"><?php 

                    if (strtoupper($nok_relation) != 'OTHER') {
                        echo strtoupper($nok_relation);
                    } else {
                        echo strtoupper($nok_relation)." - " .strtoupper($other_reason_1);
                    }

                     ?> </p>
                </td>

                <td class="center" style="width:1px;">
                    <p class="normal-txt text-align:right"><span class="bold"> Email: </span></p>
                </td>
                <td  class="underline text-center center" colspan="4">
                    <p class="normal-txt"><?php echo strtoupper($nok_email); ?> </p>
                </td>
                
            </tr>

            <tr>
                <td class="center">
                    <p class="normal-txt"><span class="bold">Job&nbsp;Status:</span></p>
                </td>

                <td class="underline text-center center" colspan="4" style="font-family: 'Arial'">
                    <p class="normal-txt"><?php echo strtoupper($nok_job_status); ?></p>
                </td>

                <td colspan="1" class="center" style="font-family: 'Arial'"> 
                    <p class="normal-txt"><span class="bold">Occupation:</span></p> 
                </td>

                <td class="text-center underline center"  colspan="4" style="font-family: 'Arial'">  
                    <p class="normal-txt"><?php echo strtoupper($nok_occupation); ?></p>
                </td>
                <!--<td >&nbsp;</td>-->
            </tr>

            <tr>
                <td>
                    <p class="center bold">Company&nbsp;Name:</p>
                </td>
                <td  colspan="9" class="center text-center underline" style="text-align: center;">
                    <p class="normal-txt"><?php echo strtoupper($nok_company); ?></p>
                </td>
                
            </tr>

            <tr>
                <td >
                    <p class="center bold">Company&nbsp;Address:</p>
                </td>
                <td colspan="9" class="center underline normal-txt" style="text-align: center;font-family: 'Arial'"><?php 

                 $pos = strrpos($nok_company_block_address, "SINGAPORE");
                    $nok_company_unit_address = $nok_company_unit_address . " ";
                    $company_addr = substr_replace($nok_company_block_address, $nok_company_unit_address, $pos, 0);
                    echo $company_addr;

                //echo strtoupper($nok_company_block_address); ?></td>
                
            </tr>
           
        </table>
        <table>
            <tr>
                <td class="center" style="width:165px;">
                    <p class="normal-txt"><span class="bold">Mobile&nbsp;No.:</span></p>
                </td>
                <td class="underline text-center center"  bgcolor="#F1F1F1" style="width:132px;">
                    <p class="normal-txt"><?php echo $nok_sms_phone; ?></p>
                </td>
                <td class="center" style="width:80px;">
                    <p class="normal-txt"><span class="bold">Home&nbsp;No.:</span></p>
                </td>
                <td class="underline text-center center" bgcolor="#F1F1F1" style="width:132px;">
                    <p class="normal-txt"><?php echo $nok_home_phone; ?></p>
                </td>
                <td class="center" style="width:80px;">
                    <p class="normal-txt"><span class="bold">Office&nbsp;No.: </span></p>
                </td>
                <td class="underline text-center center" bgcolor="#F1F1F1" style="width:132px;">
                    <p class="normal-txt"><?php echo $nok_work_phone; ?></p>
                </td>
            </tr>
        </table>

        <!--<table>
            <tr>
                <td class="center" width="166">
                    <p class="normal-txt"><span class="bold">Mobile&nbsp;No.:</span></p>
                </td>
                <td class="underline text-center center" bgcolor="#F1F1F1">
                    <p class="normal-txt"><?php echo $nok_sms_phone; ?> </p>
                </td>
                <td colspan="1" class="center">
                    <p class="normal-txt"><span class="bold">Home&nbsp;No.:</span></p>
                </td>
                <td class="underline text-center center" bgcolor="#F1F1F1">
                    <p class="normal-txt"><?php echo $nok_home_phone; ?></p>
                </td>
                <td colspan="2" class="center">
                    <p class="normal-txt"><span class="bold">Office&nbsp;No.: </span></p>
                </td>
                <td class="underline text-center center" bgcolor="#F1F1F1">
                    <p class="normal-txt"><?php echo $nok_work_phone; ?></p>
                </td>
            </tr>
        </table> -->
        <br />
    
    <table id="top2" width="100%">
        <tr >
            <td  class="heading-txt" style="color:white;background:black;border-left:0px solid; border-right:0px solid;vertical-align: middle;text-align: left;"> <strong>How did you get to know 365 Credit Solutions Pte Ltd ? (Required for New Customers Only)</strong>     </td>
        </tr> 

    </table>
    
    <table width="100%">
        <tr>
            <td class="normal-txt" style="font-family: 'Arial'">
                <input type="checkbox" <?php 
                            if ($customer_source == 'Walk in')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Walk in </input> 
                 
            </td>
            <td class="normal-txt" style="font-family: 'Arial'">
                <input type="checkbox" <?php 
                            if ($customer_source == 'Google Search Engine')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Google Search Engine </input> 
                
            </td>
            <td class="normal-txt" style="font-family: 'Arial'">
                <input type="checkbox" <?php 
                            if ($customer_source == 'Yahoo Search Engine')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Yahoo Search Engine </input> 
                
            </td>
            <td class="normal-txt" style="font-family: 'Arial'">
                <input type="checkbox" <?php 
                            if ($customer_source == 'Referral')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Referral </input> 
               
            </td>
        </tr>
    </table>

     <table id="top2" width="100%">
        <tr >
            <td  class="heading-txt" style="color:white;background:black;border-left:0px solid; border-right:0px solid;vertical-align: middle;text-align: left;"> <strong>Customer Due Diligence</strong>     </td>
        </tr> 

    </table>
    
    <table id="top2">
        <tbody>
            <tr>
                <td width="64">
                    <p>

                        <input type="checkbox" <?php 
                            if ($customer_due1 == 'Yes')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Yes </input> 

                    </p>
                </td>
                <td width="71">
                    <p><input type="checkbox" <?php 
                            if ($customer_due1 == 'No')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> No </input></p>
                </td>
                <td width="620">
                    <p>Is&nbsp;there&nbsp;any&nbsp;other&nbsp;individual&nbsp;or&nbsp;company&nbsp;that&nbsp;will&nbsp;benefit&nbsp;from&nbsp;the&nbsp;loan?</p>
                </td>
            </tr>
            <tr>
                <td width="64">
                    <p>

                        <input type="checkbox" <?php 
                            if ($customer_due2 == 'Yes')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Yes </input>
                        </p>
                </td>
                <td width="71">
                    <p>
                        <input type="checkbox" <?php 
                            if ($customer_due2 == 'No')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> No </input>
                    </p>
                </td>
                <td width="530">
                    <p>Are&nbsp;you&nbsp;a&nbsp;politically-exposed&nbsp;person?</p>
                </td>
            </tr>
            <tr>
                <td width="64">
                    <p>
                         <input type="checkbox" <?php 
                            if ($customer_due3 == 'Yes')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Yes </input>

                        </p>
                </td>
                <td width="71">
                    <p>
                        <input type="checkbox" <?php 
                            if ($customer_due3 == 'No')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> No </input>
                    </p>
                </td>
                <td width="530">
                    <p>Have&nbsp;you&nbsp;ever&nbsp;applied&nbsp;any&nbsp;loans&nbsp;from&nbsp;unlicensed&nbsp;moneylenders?</p>
                </td>
            </tr>
            <tr>
                <td width="64">
                    <p>
                         <input type="checkbox" <?php 
                            if ($customer_due4 == 'Yes')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> Yes </input>

                    </p>
                </td>
                <td width="71">
                    <p>
                         <input type="checkbox" <?php 
                            if ($customer_due4 == 'No')
                            echo 'checked="true"';
                            else
                            echo ''; ?>> No </input>
                    </p>
                </td>
                <td width="530">
                    <p>Do&nbsp;you&nbsp;have&nbsp;any&nbsp;bad&nbsp;debt&nbsp;/&nbsp;default&nbsp;/&nbsp;restructured&nbsp;payment&nbsp;history&nbsp;with&nbsp;other&nbsp;licensed&nbsp;moneylenders?</p>
                </td>
            </tr>
        </tbody>
    </table>
    <br />
     <table id="top2" width="100%" >
        <tr >
            <td  class="heading-txt" style="color:white;background:black;border-left:0px solid; border-right:0px solid;vertical-align: middle;text-align: left;"> <strong>Information to Applicant</strong>     </td>
        </tr> 

    </table>
    <div  class="normal-txt" style="text-align:justify;
text-justify: inter-word;
text-align-last:center;
/* for IE9 */
-ms-text-align-last:center;
font-family: 'Arial';

">
1) It is our duty to disclose upfront to the applicant all the terms & conditions of the loan, including interest rates, late interest and late fees, in a language that the applicant understands.
<br />
2) Applicants should make full use of this information to decide whether to accept the loan.
<br />
3) We always seek co-operation from applicants to prevent any inconvenience caused to them.
<br />
4) Please note that any overdue payment/s will be listed in Credit Bureau's records and these maybe assessed by financial institutions and other approving credit companies.
<br />   
    </div>
        <table width="100%" style="padding-top: 25px">
            <tr >
                <td>
                    <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $date; ?></p>
                    <p>______________________________</p>
                    <p>Applicant's Signature & Date </p>
                </td>
                <td style="text-align: right">
                    <p><?php echo $date; ?></p>
                    <p>______________________________</p>
                    <p>Guarantor's Signature & Date </p>
                </td>

            </tr>
        </table>
     <div  class="normal-txt" style="text-align:justify;
text-justify: inter-word;
text-align-last:center;
/* for IE9 */
-ms-text-align-last:center;
font-family: 'Arial';
font-style: italic;

">
    * This application does not construe or imply an approval for your loan. The company reserves the right to reject the application or vary   the terms of the loan granted, at our sole discretion and without giving you any reason for doing so. In the event that this application is not approved, you consent to us retaining all your documents submitted by you. We will process your application and get back to you as soon as possible.</div>
    <hr/>
    <table style="width:100%;text-align:center;">
    <tr> <td class="normal-txt"> FOR OFFICIAL USE ONLY </td> </tr>
    </table>
    <hr />
    <table id="top2">
        <tbody>
            <tr>
                <td colspan="3" width="760" class="heading-txt" style="color:white;background:black;border-left:0px solid; border-right:0px solid;vertical-align: middle;text-align: left;">
                    <p><strong>Applicant's&nbsp;Recent&nbsp;3&nbsp;Months&nbsp;Income</strong></p>
                </td>
            </tr>
            <tr>
                <td width="234" bgcolor="#F1F1F1">
                    <p>Month&nbsp;1:</p>
                </td>
                <td width="233" bgcolor="#F1F1F1">
                    <p>Month&nbsp;2:</p>
                </td>
                <td width="232" bgcolor="#F1F1F1">
                    <p>Month&nbsp;3:</p>
                </td>
            </tr>
            <tr>
                <td width="234" bgcolor="#F1F1F1">
                    <p>1.)&nbsp;Monthly&nbsp;Income&nbsp;($):</p>
                </td>
                <td width="233" bgcolor="#F1F1F1">
                    <p>2.)&nbsp;Monthly&nbsp;Income&nbsp;($):</p>
                </td>
                <td width="232" bgcolor="#F1F1F1">
                    <p>3.)&nbsp;Monthly&nbsp;Income&nbsp;($):</p>
                </td>
            </tr>
            <tr>
                <td width="234" bgcolor="#F1F1F1">
                    <p>Proof&nbsp;1:</p>
                </td>
                <td width="233" bgcolor="#F1F1F1">
                    <p>Proof&nbsp;2:</p>
                </td>
                <td width="232" bgcolor="#F1F1F1">
                    <p>Proof&nbsp;3:</p>
                </td>
            </tr>
            <tr>
                <td width="234" bgcolor="#F1F1F1">
                    <p>Annual&nbsp;Income&nbsp;($):</p>
                </td>
                <td width="233" bgcolor="#F1F1F1">
                    <p>Prepared&nbsp;by:</p>
                </td>
                <td width="232" bgcolor="#F1F1F1">
                    <p>Checked&nbsp;by:</p>
                </td>
            </tr>
        </tbody>
    </table>
    <table id="top2">
        <tbody>
            <tr>
                <td colspan="3" width="760" class="heading-txt" style="color:white;background:black;border-left:0px solid; border-right:0px solid;vertical-align: middle;text-align: left;">
                    <p><strong>Guarantor's&nbsp;Recent&nbsp;3&nbsp;Months&nbsp;Income</strong></p>
                </td>
            </tr>
            <tr>
                <td width="234" bgcolor="#F1F1F1">
                    <p>Month&nbsp;1:</p>
                </td>
                <td width="233" bgcolor="#F1F1F1">
                    <p>Month&nbsp;2:</p>
                </td>
                <td width="232" bgcolor="#F1F1F1">
                    <p>Month&nbsp;3:</p>
                </td>
            </tr>
            <tr>
                <td width="234" bgcolor="#F1F1F1">
                    <p>1.)&nbsp;Monthly&nbsp;Income&nbsp;($):</p>
                </td>
                <td width="233" bgcolor="#F1F1F1">
                    <p>2.)&nbsp;Monthly&nbsp;Income&nbsp;($):</p>
                </td>
                <td width="232" bgcolor="#F1F1F1">
                    <p>3.)&nbsp;Monthly&nbsp;Income&nbsp;($):</p>
                </td>
            </tr>
            <tr>
                <td width="234" bgcolor="#F1F1F1">
                    <p>Proof&nbsp;1:</p>
                </td>
                <td width="233" bgcolor="#F1F1F1">
                    <p>Proof&nbsp;2:</p>
                </td>
                <td width="232" bgcolor="#F1F1F1">
                    <p>Proof&nbsp;3:</p>
                </td>
            </tr>
            <tr>
                <td width="234" bgcolor="#F1F1F1">
                    <p>Annual&nbsp;Income&nbsp;($):</p>
                </td>
                <td width="233" bgcolor="#F1F1F1">
                    <p>Prepared&nbsp;by:</p>
                </td>
                <td width="232" bgcolor="#F1F1F1">
                    <p>Checked&nbsp;by:</p>
                </td>
            </tr>
        </tbody>
    </table>
    <pagebreak />
    <span class="letter-head"><strong>LETTER&nbsp;OF&nbsp;AUTHORIZATION</strong></span>
    <br />
    <span class="company-address"><u>FOR THE DEDUCTION OF MY SALARY IN SETTLEMENT OF MY LOAN WITH 365 CREDIT SOLUTIONS PTE LTD</u></span>
    <br />
    <br />
    <br />
    <table>
        <tr>
            <td class="normal-txt" height="10">Date:</td>
            <td width="160" height="10" style="background: #D8D8D8; color: black; text-align: center;" class="normal-txt"> <?php echo $date; ?>           </td>
        </tr>
    </table>
    <br /><br />
    <span class="normal-txt">To: Human Resource</span> <br />
    <span class="normal-txt">(Herein after called &ldquo;the employer&rdquo;)</span> <br /> <br /><br /><br />
    <span class="normal-txt">Dear Sir/Madam,</span> <br /> <br /><br />
    <span class="normal-txt">I/We, the undersigned, as the applicant or guarantor of 365 Credit Solutions Pte Ltd (Reg No. 201331426N) hereby confirm that I am indebted to 365 Credit Solutions Pte Ltd. The loan details are as follows:-</span> <br /><br /><br />
    <table>
    <tr>
    <td>
    <span class="normal-txt">Loan Amount: $  </span> </td> <td width="200" height="10" style="background: #D8D8D8; color: black; text-align: center;" class="normal-txt"> <?php //echo $amount; ?> </td> 
    </tr>
    <tr>
    <td class="normal-txt">
    Loan Date: </td> <td width="200" height="10" style="background: #D8D8D8; color: black; text-align: center;" class="normal-txt"> <?php echo $date; ?></td>
</tr>
</table>
     
    <br /><br />
    <span class="normal-txt">In consideration of the said loan, I/We agree to the following: -</span> <br />

    <ol style="text-align:justify;
text-justify: inter-word;
text-align-last:center;
/* for IE9 */
-ms-text-align-last:center;
font-family: 'Arial';
font-style: italic;

">
        <li class="normal-txt">Hereby wholly, unconditionally and irrevocable direct, authorize and consent to the deduction of my monthly salary in payment to 365 Credit Solutions Pte Ltd in settlement of my loan;</li>
        <li class="normal-txt">Hereby wholly, unconditionally and irrevocable direct, authorize and consent to allow the Debtor to claim my salary due to my default payment to 365 Credit Solutions Pte Ltd;</li>
        <li class="normal-txt">Hereby agree to indemnify you and your successors and assigns and hold you and/or your successors and assigns harmless against all actions, claims demands, cost and expenses which may be brought against or suffered by you and/or your successors and assigns as a results of my said authorization, direction and consent.</li>
    </ol>
<p>Yours&nbsp;faithfully,</p>

<table width="60%" style="padding-top: 70px">
    <tr> <td colspan="2">___________________________________________________________ </td> </tr>
        <tr>
            <td width="25" class="normal-txt">Name:</td>
            <td width="200" height="10" style="background: #D8D8D8; color: black; text-align: left;" class="normal-txt">            <?php echo strtoupper($name); ?> </td>
        </tr>
        <tr>
            <td width="25" class="normal-txt">NRIC&nbsp;/&nbsp;FIN&nbsp;No.:</td>
            <td width="200" height="10" style="background: #D8D8D8; color: black; text-align: left;" class="normal-txt">     <?php echo strtoupper($uid); ?>        </td>
        </tr>
    </table>
    <pagebreak />
    <table width="100%" style="padding: 0px !important;margin-left: 0px !important">
        <tr>
            <td class="application-header">365 CREDIT SOLUTIONS PTE LTD</td>
            <td class="head-normal" style="text-align: right">Loan Account No.:</td>
            <td width="200" style="background-color: #D8D8D8"> </td>
        </tr>
        <tr>
            <td class="application-header"><strong>PMFT RISK ASSESSMENT FORM</strong></td>
            
            <td class="head-normal" style="text-align: right;" colspan="2"> <input type="checkbox"/> Personal Loan <input type="checkbox"/> Business Loan  </td>
        </tr>
    </table>
    <table>
         <tr>
            <td class="head-normal" width="130">Customer Name:</td>
            
            <td width="300" height="40" style="background: #D8D8D8; color: black; text-align: left;" class="normal-txt"> <?php echo strtoupper($name); ?> </td>
            <td width="78"> </td>
            <td class="head-normal" valign="middle" style="text-align: right"> NRIC / FIN No. : </td>
            <td width="100" colspan="2" height="40" style="background: #D8D8D8; color: black; text-align: left;" class="normal-txt"> <?php echo strtoupper($uid); ?>  </td>
        </tr>
    </table>
    <p class="head-bold">PART A – Risk Assessment of Customer</p>
    <table width="100%">
        <tr>
            <td class="normal-txt" valign="top" style="text-align: center;"> 
                1.
            </td>
            <td  width="80%" valign="top" style="text-align: justify;">
                <p> Is the customer engaging the moneylender to perform complex or unusually large transactions, or unusual patterns of transactions that have no apparent or visible economic or lawful purpose? </p>
            </td>
            <td valign="top" style="text-align: right;"><p><input type="checkbox"/>&nbsp;Yes&nbsp;&nbsp;<input type="checkbox" checked="true" /> No  </p>
            </td>
        </tr>
        <tr>
            <td class="normal-txt" valign="top" style="text-align: center;"> 
                2.
            </td>
            <td valign="top" style="text-align: justify;">
                <!--<p> Is the customer engaging the moneylender to perform complex or unusually large transactions, or unusual patterns of transactions that have no apparent or visible economic or lawful purpose? </p>-->
                <p> Are any of the persons identified above a politically exposed person (at present or has stepped down) or immediate family member or a close associate of a politically exposed person (at present or has stepped down)?</p>
            </td>
            <td valign="top" style="text-align: right;">
                <p><input type="checkbox"/>&nbsp;Yes&nbsp;&nbsp;<input type="checkbox" checked="true"/> No  </p>
            </td>
        </tr>
        <tr>
            <td class="normal-txt" valign="top" style="text-align: center;"> 
                3.
            </td>
            <td valign="top" style="text-align: justify;">
                <p> Are any of the persons identified above from or in countries and territories outside Singapore known to have inadequate measures for the prevention of money laundering or the financing of terrorism?</p>
            </td>
            <td valign="top" style="text-align: right;">
                <p><input type="checkbox"/>&nbsp;Yes&nbsp;&nbsp;<input type="checkbox" checked="true"/> No  </p>
            </td>
        </tr>
        <tr>
            <td class="normal-txt" valign="top" style="text-align: center;"> 
                4.
            </td>
            <td valign="top" style="text-align: justify;">
                <p>Are any of the persons identified above from countries or jurisdictions which the Financial Action Task Force has called for countermeasures including the application of enhanced customer due diligence measures? </p>
            </td>
            <td valign="top" style="text-align: right;">
                <p><input type="checkbox"/>&nbsp;Yes&nbsp;&nbsp;<input type="checkbox" checked="true"/> No  </p>
            </td>
        </tr>
        <tr>
            <td class="normal-txt" valign="top" style="text-align: center;"> 
                5.
            </td>
            <td valign="top" style="text-align: justify;">
                <p> Are any of the persons listed above a politically exposed person that is, a person who has been entrusted with any prominent public function in Singapore, a country or territory outside Singapore, or by an international organisation who has stepped down from his prominent public function? </p>
            </td>
            <td valign="top" style="text-align: right;">
                <p><input type="checkbox"/>&nbsp;Yes&nbsp;&nbsp;<input type="checkbox" checked="true"/> No  </p>
            </td>
        </tr>
        <tr>
            <td class="normal-txt" valign="top" style="text-align: center;"> 
                6.
            </td>
            <td valign="top" style="text-align: justify;">
                <p> Are any of the persons listed above a politically exposed person, that is, a person who is or has been entrusted with any prominent public function in Singapore, a country or territory outside Singapore, or by an international organisation at present?</p>
            </td>
            <td valign="top" style="text-align: right;">
                <p><input type="checkbox"/>&nbsp;Yes&nbsp;&nbsp;<input type="checkbox" checked="true"/> No  </p>
            </td>
        </tr>
        <tr>
            <td class="normal-txt" valign="top" style="text-align: center;"> 
                7.
            </td>
            <td valign="top" style="text-align: justify;">
                <p> Do any of the persons identified above fall into any other categories of customers which the moneylender considers may present a high risk of money laundering or the financing of terrorism, or which the moneylender suspects is committing or facilitating money laundering or the financing of terrorism? </p>
            </td>
            <td valign="top" style="text-align: right;">
                <p><input type="checkbox"/>&nbsp;Yes&nbsp;&nbsp;<input type="checkbox" checked="true"/> No  </p>
            </td>
        </tr>


    </table>
    <p class="head-bold">PART B – Risk Assessment Evaluation</p>

    <table width="100%">
        <tr>
            <td class="normal-txt">Customer Risk Rating :</td>
            <td class="normal-txt"><input type="checkbox" checked="true">Low</td>
            <td class="normal-txt"><input type="checkbox">Med </td>
            <td class="normal-txt"><input type="checkbox">High </td>
        </tr>
        <tr>
            <td class="normal-txt">High Recommendation for acceptance of customer :</td>
            <td class="normal-txt"><input type="checkbox" checked="true">Recommended</td>
            <td class="normal-txt"><input type="checkbox">Not Recommended </td>           
        </tr>
    </table>

    <table width="100%">
        <tr>
            <td width="50" rowspan="2" valign="top" class="normal-txt"> Remarks: </td>
            <!--<td style="background-color: #D8D8D8;color: black;" height="30" class="normal-txt"> Existing customer. </td>-->
            <td style="background-color: #D8D8D8;color: black;" height="30" class="normal-txt">
                <?php echo $customer_type; ?>
            </td>
        </tr>
        <tr>
           
            <td style="background-color: #D8D8D8;color: black;" height="30" class="normal-txt">
                <?php echo $remarks; ?>
            </td>
    </table>
    
    <table width="100%">
        <tr>
            <td width="200" valign="top" class="normal-txt"> Name of recommending officer :</td>
            <!--<td style="background-color: #D8D8D8;color: black;" class="normal-txt" height="30"> John Lim </td>-->
            <td style="background-color: #D8D8D8;color: black;" class="normal-txt" height="30">
                <?php echo $recommend_officer_name; ?>
            </td>
        </tr>
        
    </table>
    <table width="100%">
        <tr>
            <td width="200" valign="top" class="normal-txt"> Signature : </td>
            <td style="background-color: #D8D8D8;color: black;" height="30"> </td>
            <td valign="middle" style="text-align: center;" width="100" class="normal-txt"> Date: </td>
            <td style="background-color: #D8D8D8;color: black;" height="30" width="100" class="normal-txt"> <?php echo $date; ?> </td>

        </tr>
        
    </table>

    <p class="head-bold">PART C – Approval</p>

    <table width="100%">
       
        <tr>
            <td class="normal-txt">Approval for acceptance of customer :</td>
            <td class="normal-txt"><input type="checkbox" checked="true">Recommended</td>
            <td class="normal-txt"><input type="checkbox">Not Recommended </td>           
        </tr>
    </table>

    <table width="100%">
        <tr>
            <td width="200" valign="top" class="normal-txt"> Name of approving officer :</td>
           
            <td style="background-color: #D8D8D8;color: black;" height="30" class="normal-txt">
                <?php echo $approve_officer_name; ?>
            </td>

        </tr>
        
    </table>
    <table width="100%">
        <tr>
            <td width="200" valign="top" class="normal-txt"> Signature : </td>
            <td style="background-color: #D8D8D8;color: black;" > </td>
            <td width="100" valign="middle" style="text-align: center;" class="normal-txt"> Date: </td>
            <td style="background-color: #D8D8D8;color: black;" height="30" width="100" class="normal-txt"> <?php echo $date; ?> </td>

        </tr>
        
    </table>
    <pagebreak />
    <table width="100%" style="text-align: center;">
        <tr>
            <td class="heading-txt"> 365 Credit Solutions Pte Ltd </td>
        </tr>
        <tr>
            <td class="heading-txt">DECLARATION AND CONSENT FOR RELEASE OF INFORMATION</td>
        </tr>

    </table>
    <p>I/We hereby declare that the all information given by me/us is true and correct. I/We affirm that at the time of this application, I am/we are not involved in any un-discharged bankruptcy case and no statutory demand has been served on me/us nor any legal proceedings commenced against me/us.</p>
    <p>I/We hereby consent and authorise <strong>365 Credit Solutions Pte Ltd (the &ldquo;Company&rdquo;) </strong>to release all or some of my/our <strong>personal/ loan/contract </strong>details to the following company/organization or parties:</p>

    <table>
        <tr>
            <td class="normal-txt"><span style="font-size:8px"> ● </span> Registry of Moneylenders</td>
            <td class="normal-txt"><span style="font-size:8px"> ● </span>  Moneylenders Credit Bureau (MLCB)</td>
            <td class="normal-txt"><span style="font-size:8px"> ● </span>  Credit Association of Singapore (CAS)</td>
        </tr>
        <tr>
            <td class="normal-txt"><span style="font-size:8px"> ● </span> Experian Credit Services Singapore</td>
            <td class="normal-txt"><span style="font-size:8px"> ● </span> Other Licensed Moneylenders </td>
            <td class="normal-txt"><span style="font-size:8px"> ● </span>  My Employer, My Company and office colleagues</td>
        </tr>
        <tr>
            <td class="normal-txt"><span style="font-size:8px"> ● </span> Third party Debt Collection agencies or approved debt collectors</td>
            <td class="normal-txt"><span style="font-size:8px"> ● </span> Next of kin or any parties that may be able to assist in the recovery of the loan</td>
            <td class="normal-txt"><span style="font-size:8px"> ● </span> Any law firm engaged for the recovery of the loan</td>
        </tr>
        <tr>
            <td class="normal-txt"><span style="font-size:8px"> ● </span> Sivren Pte Ltd for the purpose of acting as a Data Intermediary / application software and database provider</td>
            <td class="normal-txt"><span style="font-size:8px"> ● </span> Third Party Accountants / Auditors for the purpose of accounting, auditing and filing of
the required company documents to government agencies</td>
            <td></td>
        </tr>
    </table>
    
    <p>For the purpose of collating such information for credit management, assessment purpose and debt recovery, which information are accessible by subscribers to the above-mentioned parties. I am/we are informed and understand that <strong>365 Credit Solutions Pte Ltd </strong>is a contributor and subscriber of information with the above-mentioned parties.</p>
    <p>In this connection, my/our personal/loan/contract details shall include inter alia, my/our personal particulars including name, identity card/passport/FIN number, home address, income, assets, liabilities, loan amount, interest rate, loan disbursement date, tenure of loan and loan-servicing history.</p>
    <p>I/We agree that some/all information is to be submitted to MLCB for the purpose of producing a credit report and the information may be disclosed by MLCB to the Registry of Moneylenders and any public agency (when deemed necessary by Registry of Moneylenders).</p>
    <p>I/We agree to disclose true copies of my/our income or financial substantiation documents and/or other documents as may be required by the company, which documents shall thereby become and remain the company&rsquo;s properties;</p>
    <p>I/We authorise the company to conduct credit checks and verify information given in this application with the above companies/ organizations or parties without prior reference to me/us; I/we expressly permit and authorise the company and the company&rsquo;s officers to disclose, reveal, visit my/our house/workplace for the purpose of collecting money due from the loan and divulge any and all information and particulars relating to and in connection with me/us, any and all of my/our accounts with the company, any transactions or dealings between me/us and the company, this application and/or any facilities granted to me/us to the above companies/organizations or parties at any time and from time to time, including any governmental agencies and authorities in Singapore.</p>
    <p>I/We accept that it is my/our full responsibility to keep <strong>365 Credit Solutions Pte Ltd </strong>updated on any changes to my/our personal particulars on an immediate basis and <strong>365 Credit Solutions Pte Ltd </strong>reserve the right to demand me/us to repay the full loan amount as well as late interest and late fees incurred if any in the event of failure to adhere to any of the other terms and conditions as per my/our loan application and agreement.</p>
    <h4><strong style="font-family: 'Arial'">For any further clarifications or changes for the data provided by you and the purposes that it will be used for, you may contact Low K W (Data Protection Officer) at 6222 5500.</strong></h4>
   <table width="40%" >
      <tr>
            <td colspan="2" class="normal-txt"> <strong> Applicant </strong> </td>
        </tr>

        <tr>
            <td colspan="2" style="text-align: right" class="normal-txt"><?php echo $date; ?></td>
        </tr>
        <br/>
    <tr> <td colspan="2"> ___________________________________________________ </td> </tr>
        <tr>
            <td width="25" class="normal-txt">Name:</td>
            <td width="200" height="10" style="background: #D8D8D8; color: black; text-align: left;" class="normal-txt">            <?php echo strtoupper($name); ?> </td>
        </tr>
        <tr>
            <td width="25" class="normal-txt">IC NO:</td>
            <td width="200" height="10" style="background: #D8D8D8; color: black; text-align: left;" class="normal-txt">     <?php echo strtoupper($uid); ?>        </td>
        </tr>
    </table>

    <table width="40%" >
      <tr>
            <td colspan="2" class="normal-txt"> <strong> Guarantor </strong> </td>
        </tr>

        <tr>
            <td colspan="2" style="text-align: right" class="normal-txt"><?php echo $date; ?></td>
        </tr>
        <br/>
    <tr> <td colspan="2"> ___________________________________________________ </td> </tr>
        
        <tr>
            <td width="25" class="normal-txt">Name:</td>
            <?php if ($next_of_kin == "Guarantor's Particulars") { ?>

            <td width="200" style="background-color: #D8D8D8" class="normal-txt"><?php echo strtoupper($nok_name); } else {?>

            <td width="200" style="background-color: #D8D8D8" class="normal-txt"> &nbsp; </td>

        <?php } ?>

        </tr>
        <tr>
            <td width="25" class="normal-txt">IC NO:</td>
             <?php if ($next_of_kin == "Guarantor's Particulars") { ?>

            <td width="200" style="background-color: #D8D8D8" class="normal-txt"><?php echo strtoupper($nok_uid); } else {?>

            <td width="200" style="background-color: #D8D8D8" class="normal-txt"> &nbsp; </td>

        <?php } ?>


        </tr>


    </table>
    </body>
</html>