<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
        <head>
                <style>
                        textarea {width:50%; height:80px; float:right;}
                        .signature td {width:50%; text-align:right;}
                        .footnote td {border:1px solid #000;}
                        .mgt {width:150px;font-size:40px;}

                        .half {float: left; width: 50%; border: 1px solid black;}

                        body {font-size: 10pt;}
                        
                        p, tr, td, table, h4 {padding: 0; margin: 0;}
						.risk-assessment td { border:1px solid #000; padding: 4px; }
						.risk-assessment { border-collapse:collapse;}
                </style>
        </head>
        <body>
                <table>
                        <tr>
                                <td><?php echo $letter_head; ?></td>
                                <td style="border:1px solid #000;text-align:center;width:30%;"><h1><br />PMFT Rules</h1></td>
                        </tr>
                </table>
                <h2>CUSTOMER DUE DILIGENCE</h2>
 
                <p style="font-weight:bold;">BORROWER & SURETY</p>
 
                <p>1. Is there any other individual or company that will benefit from the loan? (Beneficial Customer)</p> 
                <table>
                        <tr><td style="padding-left:20px;"><br/><input type="checkbox"/> YES (Please Explain)<br/><br/><input type="checkbox"/> NO</td><td><textarea></textarea></td><td><input type="text" class="mgt"/><br/>*If answer is yes - senior <br/>management approval /<br/> signature required above</td></tr>
                </table>
 
                <p>2. Are you a politically-exposed person ?</p>
                <table>
                        <tr><td style="padding-left:20px;"><br/><input type="checkbox"/> YES (Please Explain)<br/><br/><input type="checkbox"/> NO</td><td><textarea></textarea></td><td><input type="text" class="mgt"/><br/>*If answer is yes - senior <br/>management approval /<br/> signature required above</td></tr>
                </table>
 
 
                <p style="font-weight:bold;">DECLARATION BY BORROWER & SURETY</p>
                <p>1. We declare that all information provided above is true and accurate.</p>
                <p>Acknowledged by:</p>
 
                <table>
                        <tr>
                                <td style="width: 50%;">
                                        <h4>Customer(s)</h4>
                                        <br />___________________________________________________
                                        <br /><?php echo $b_name; ?>/<?php echo $b_uid; ?> <?php echo $d_date; ?>
                                </td>
                                <td style="width: 50%;">
                                        <?php if($s_name) { ?>
                                        <h4>Surety(ies)</h4>
                                        <br />___________________________________________________<br />
                                        <?php echo $s_name; ?>/<?php echo $s_uid; ?> <?php echo $d_date; ?>
                                        <?php } ?>
                                </td>
                        </tr>
                        <?php if($b2_name || $s2_name) { ?>
                        <tr>
                                <td style="width: 50%;">
                                <?php if($b2_name) { ?>
                                        <br /><br />___________________________________________________<br />
                                        <?php echo $b2_name; ?>/<?php echo $b2_uid; ?> <?php echo $d_date; ?>
                                <?php } ?>
                                </td>
                                <td style="width: 50%;">
                                <?php if($s2_name) { ?>
                                        <br /><br />___________________________________________________<br />
                                        <?php echo $s2_name; ?>/<?php echo $s2_uid; ?> <?php echo $d_date; ?>
                                <?php } ?>
                                </td>
                        </tr>
                        <?php } ?>
                        <?php if($s3_name) { ?>
                        <tr>
                                <td style="width: 50%;"></td>
                                <td style="width: 50%;">
                                        <br /><br />___________________________________________________<br />
                                        <?php echo $s3_name; ?>/<?php echo $s3_uid; ?> <?php echo $d_date; ?>
                                </td>
                        </tr>
                        <?php } ?>
                        <?php if($s4_name) { ?>
                        <tr>
                                <td style="width: 50%;"></td>
                                <td style="width: 50%;">
                                        <br /><br />___________________________________________________<br />
                                        <?php echo $s4_name; ?>/<?php echo $s4_uid; ?> <?php echo $d_date; ?>
                                </td>
                        </tr>
                        <?php } ?>
                </table><br>
               
                <table class="footnote">
                        <tr>
                                <td style="width: 30%;">
                                        <p>"politically-exposed person" means —</p><br/>
                                        <p>(a) a domestic politically-exposed person;</p>
                                        <p>(b) a foreign politically-exposed person; or</p>
                                        <p>(c) a politically-exposed person of an international organisation;</p>

                                        <!-- <p>(a) an individual who is or has been entrusted with any prominent public function in a country or territory OUTSIDE Singapore;</p>
                                        <p>(b) an immediate family member of such a person; or </p>
                                        <p>(c) an individual who is a close associate of such a person</p> -->
                                </td>
                                <td>
                                        <p>"beneficial borrower", in relation to a borrower, means —</p><br/>
                                        <p>(a) an individual who ultimately owns or controls the borrower, or any one of 2 or more individuals who, acting together, ultimately own or control the borrower; </p>
                                        <p>(b) an individual who exercises ultimate effective control over the borrower, or any one of 2 or more individuals who, acting together, exercise ultimate effective control over the borrower; or </p>
                                        <p>(c) a person on whose behalf a relevant loan is obtained by the borrower;”</p>

                                        <!-- <p>(a) an individual who ultimately owns all of the assets or undertakings of the borrower (being a body corporate or unincorporate);</p>
                                        <p>(b) an individual who exercises effective control over the borrower; or</p>
                                        <p>(c) a person on whose behalf a relevant loan is obtained by the borrower;</p> -->
                                </td>
                        </tr>
                </table>
                <!-- <p>2. PMFT risk assessment and your assessment of borrower's ability to replay the loan. For Example, u may wish to include something similar in your loan application form:</p> -->
                <?php if(!get_option("disable_cdd_risk_assessment")) { ?>
	        <h2>OFFICIAL USE</h2>
                <table class="risk-assessment">
				<tr>
					<td width="30%">PMFT Risk Assessment</td>
					<td width="30%">Low/Medium/High</td>
					<td>Remarks:</td>
				</tr>
				<tr>
					<td>How does borrower support<br>his loan repayment/source of<br>fund?</td>
					<td colspan="2">Remarks:</td>
				</tr>
                </table>
	       <?php } ?>
        </body>
</html>