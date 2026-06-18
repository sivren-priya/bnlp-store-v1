<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			* {font-size: 10pt; margin: 0; padding: 0;}

			.header {text-align: center;}
			#footer {font-size: 8pt;text-align: center;}
			h1 {text-align: center; font-size: 10pt;}
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 4px; padding-bottom: 4px; font-size: 13pt; text-align: center;}
		</style>
		<style>
			body {font-size: 9pt;}
			
			p {padding: 0; margin: 0;font-size:14px; text-align:justify;}
			.title{font-size:14px;font-weight:bold;}
			.subtitle{font-size:13px;font-weight:bold;}
			.content{font-size:13px;}
			.content p{font-size:14px;line-height:1.5em; text-align:justify;}
			.bor_content p{font-size:14px;line-height:1.5em;padding-bottom:5px;}
			table td,th{font-size:14px;text-align:justify;}
			.signature{width:100%;}
			.signature p{font-size:14px;}
			.sign_list_left{font-size:14px;width:40%;float:left;border:1px solid red;}
			.sign_list_right{width:40%;border:1px solid green;}
			.signature_title{font-size:13px;text-decoration:underline}
			.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
			.listing_td1 {
				padding-top:5px; 
				padding-bottom:6px; 
				width:50%;
				display: inline-block;
    			width: 6px;
			}
			.listing_td2 {
				padding-top:5px; 
				padding-bottom:6px; 
				width:50%;
			}
			.page_margin {
				padding-top:20px;
				margin-left:30px; 
				margin-right:30px;
			}

			.signoff_fixed {
				position: absolute;
				overflow: visible;
				left: 0;
				right: 0;
				top:1040;
				width:50%;
				padding-left:800px;
				text-align:right;
				margin-top: auto;
				margin-bottom: auto;
				margin-left: auto;
				margin-right: auto;
			}
		</style>
	</head>
	<body>
		<?php
			// print '<pre>'; print_r($eal); exit;
		?>
		<div>
			&nbsp; <?php echo $letter_head; ?>
		</div> <br/>

		<h3 align="center">SALE AND PURCHASE AGREEMENT (TAX INVOICE NUMBER <?php echo $account_number; ?>) </h3>
		<div class="page_margin">
			<p style="font-size:14px">
					<b>THIS AGREEMENT</b> is entered into on <?php echo $eal['loan_date']; ?> BETWEEN
			</p>
			<br/><br/>

			<div class="content">
				<p>
					<b><?php echo strtoupper($lender_name); ?></b> , a company incorporated in Singapore and having its registered office at <?php echo strtoupper($lender_address1.' '.$lender_country.' '.$lender_postalcode); ?> ("the seller")
				</p>
				<p>
					(NAME OF BUYER) <?php echo $eal['b_name']; ?><br />
					(NRIC/ID) <?php echo $eal['borrower_uid']; ?><br />
					(ADDRESS) <?php echo $eal['b1_address1']; ?>
				</p>
				<br />
				<p>WHEREAS</p>
				<br />
				<p>
					The seller has agreed to sell the goods as defined in this Agreement, and the Buyer has agreed to purchase the said goods on an installment payment basis by signing, sealing and delivering his assent to this Agreement as a Deed.
				</p>
				<br />
				<p><b>NOW IT IS HEREBY AGREED</b> as follows:</p>

				<table style="width: 100%;">
					<tr>
						<td style="width:5%;">1</td>
						<td style="width:95%;"><div class="subtitle">AGREEMENT TO SELL THE GOODS</div></td>
					</tr>
					<tr>
						<td style="width:5%;"></td>
						<td style="width:95%;">
							<p>Subject to the terms and conditions of this Agreement, the Vendor shall sell a</p>
						</td>
					</tr>
					<?php 
						$model2 = ($eal['model_name2']) ? ' / '.$eal['model_name2'] : '';
						$model3 = ($eal['model_name3']) ? ' / '.$eal['model_name3'] : '';
						$model4 = ($eal['model_name4']) ? ' / '.$eal['model_name4'] : '';
						$model5 = ($eal['model_name5']) ? ' / '.$eal['model_name5'] : '';

						$model_desc2 = ($eal['model_desc2']) ? ', '.$eal['model_desc2'] : '';
						$model_desc3 = ($eal['model_desc3']) ? ', '.$eal['model_desc3'] : '';
						$model_desc4 = ($eal['model_desc4']) ? ', '.$eal['model_desc4'] : '';
						$model_desc5 = ($eal['model_desc5']) ? ', '.$eal['model_desc5'] : '';
					?>
					<tr>
						<td style="width:5%;"></td>
						<td style="width:95%;" style="padding-left:60px;">
							<?php echo $eal['model_desc'].$model_desc2.$model_desc3.$model_desc4.$model_desc5; ?>  (Description of the Goods)
						</td>
					</tr>
					<tr>
						<td style="width:5%;">2</td>
						<td style="width:95%;"><div class="subtitle">PURCHASE PRICE & GST</div></td>
					</tr>
					<tr>
						<td style="width:5%;"></td>
						<td style="width:95%;">
							<?php
								foreach($result as $k1=>$r1)
								{
									$total_amount1 += $r1['amount'];
								}
							?>
							<p>In consideration for the sale and transfer of the Goods, the Buyer agrees to pay to the Seller the sum of S$<?php echo $total_amount1; ?> ("the Purchase Price'') which is to be paid in <?php echo $eal['installment_count']; ?> Monthly installments of S$<?php echo $eal['first_installment_amount']; ?> (the ''Monthly Installments"). Prices stated are inclusive of 9% GST</p>
						</td>
					</tr>
					<tr>
						<td style="width:5%;">3</td>
						<td style="width:95%;"><div class="subtitle">Processing Fee And Delivery Fees</div></td>
					</tr>
					<tr>
						<td style="width:5%;"></td>
						<td style="width:95%;">A Processing Fee of <?php echo $eal['acceptance_fee']; ?> Shall be levied for the sale and purchase agreement for item on installment payment.</td>
					</tr>
					<tr>
						<td style="width:5%;"></td>
						<td style="width:95%;">A Delivery Fee of <?php echo $eal['legal_fee']; ?> Shall be payable for any delivery within Singapore.</td>
					</tr>
					<tr>
						<td style="width:5%;">4</td>
						<td style="width:95%;"><div class="subtitle">REPAYMENT SCHEDULE</div></td>
					</tr>
					<tr>
						<td style="width:5%;"></td>
						<td style="width:95%;">
						<table class="listing payment_schedule">
							<tr>
								<th class="bg_999" width="15%">Date</th>
								<th class="bg_999" width="10%">Amount</th>
							</tr>
							<?php
							foreach($result as $k=>$r)
							{
								$total_amount += $r['amount'];
							?>
								<tr>
									<td class="align_center"><?php echo $r['date']; ?></td>
									<td>$<?php echo $r['amount']; ?></td>
								</tr>
							<?php 
							}
							?>
							<tr>
								<td class="bg_ccc">Total</td>
								<td class="bg_ccc">$<?php echo $total_amount; ?>(W/GST)</td>
							</tr>
					
					</tr>
							
						</table>
						</td>
					</tr>
					<tr>
						<td style="width:5%;">5</td>
						<td style="width:95%;"><div class="subtitle">TERMS AND CONDITIONS</div></td>
					</tr>
					<tr>
						<td style="width:5%;">a</td>
						<td style="width:95%;">Goods sold are not returnable or exchangeable</td>
					</tr>
					<tr>
						<td style="width:5%;">b</td>
						<td style="width:95%;">All items remain the property of "BNLP STORE" until full payment is made.</td>
					</tr>
				</table>
				<table style="width: 100%;">
					<tr>
						<td style="width:5%;">6</td>
						<td style="width:95%;"><div class="subtitle">AMENDMENT</div></td>
					</tr>
					<tr>
						<td style="width:5%;"></td>
						<td style="width:95%;">No Variation, modification or amendment to this Agreement shall be valid unless in writing and executed by both parties to this Agreement.</td>
					</tr>
				</table>
				<table style="width: 100%;">
					<tr>
						<td style="width:5%;">7</td>
						<td style="width:95%;"><div class="subtitle">SUCCESSORS AND ASSIGNS</div></td>
					</tr>
					<tr>
						<td style="width:5%;">a</td>
						<td style="width:95%;">This Agreement shall be binding on and shall continue in force for the benefit of each Party’s successors and assigns. Any reference in this Agreement to any of the Parties shall be construed accordingly.</td>
					</tr>
					<tr>
						<td style="width:5%;">b</td>
						<td style="width:95%;"> No Party may assign or transfer all or part of its rights or obligations under this Agreement without the prior written consent of the other Party.</td>
					</tr>
				</table>
				<table style="width: 100%;">
					<tr>
						<td style="width:5%;">8</td>
						<td style="width:95%;"><div class="subtitle">LATE FEE & OTHER PENALTIES</div></td>
					</tr>
					<tr>
						<td style="width:5%;">a</td>
						<td style="width:95%;">Where any of the monthly installments is not paid timely, a late payment fee of $<?php echo $eal['late_fee']; ?> per month will be imposed. If payment is late any amount paid will be first used to offset the late payment fee.</td>
					</tr>
					<tr>
						<td style="width:5%;">b</td>
						<td style="width:95%;">Where the buyer wishes to change the date on which the monthly installments are due to be paid, this shall be subject to the seller's agreement and the seller shall impose an administrative fee of $<?php echo $eal['contract_variation_fee']; ?>(W/GST)</td>
					</tr>
					<tr>
						<td style="width:5%;">c</td>
						<td style="width:95%;">The buyer agrees that the seller ( and any of the Seller's representatives or agents) may attend to the Buyer's place of residence, workplace, or any known place of abode to demand for the timely payment of any payment due under this Agreement or to repossess the goods sold under this Agreement.</td>
					</tr>
				</table>
				<table style="width: 100%;">
					<tr>
						<td style="width:5%;">9</td>
						<td style="width:95%;"><div class="subtitle">GOVERNING LAW AND JURISDICTION</div></td>
					</tr>
					<tr>
						<td style="width:5%;"></td>
						<td style="width:95%;">This Agreement, and any non-contractual obligations arising out of or in connection with this Agreement, shall be governed by, and construed in accordance with, the laws of Singapore.</td>
					</tr>
				</table>
				<table style="width: 100%;">
					<tr>
						<td style="width:5%;">10</td>
						<td style="width:95%;"><div class="subtitle"><?php print strtoupper('Withdrawal or Forfeiting of Installment Payment');?></div></td>
					</tr>
					<tr>
						<td style="width:5%;"></td>
						<td style="width:95%;">Where the Buyer wishes to withdraw or forfeit the installment agreement, there will be no cash refund given. An administrative fee of $180(W/GST) will be imposed for forfeiture of agreement. The item(s) purchased under this agreement shall be returned in person and in stores, with all original price tag still attached and must be in their original packing with no signs of wear, alterations and damages to the item(s). BNLP Store will then determine the best course of action.

<BR><BR>BNLP Store reserves the right, at its sole discretion, to change, modify, add or remove portions of these Terms of Agreement, at any time.</td>
					</tr>
				</table>
			</div>	

			<p>
				<b>IN WITNESS WHEREOF</b> the Parties have hereunto set their hands the day and year first above written.
			</p>
			<br /><br /><br /><br />

			<table style="width:60%;">
				<tr><td>Signed By</td><td></td><td style='text-align:right;'> )</td></tr>
				<tr><td><b>(The Buyer)</b></td><td></td><td style='text-align:right;'> )</td></tr>
				<tr><td><b><?php echo $eal['borrower']; ?> </b></td><td></td><td style='text-align:right;'> </td></tr>
				<tr><td><b>NRIC/FIN NO: <?php echo $eal['uid']; ?> </b></td><td></td><td style='text-align:right;'> </td></tr>
				<tr><td><td></td><td style='text-align:right;'> )</td></tr>
				<tr><td>________________________________<td></td><td style='text-align:right;'> )</td></tr>
				<tr><td>in the presence of:- </td><td></td><td style='text-align:right;'> )</td></tr>
			</table>
			<br /><br />

			<table style="width:80%;">
				<tr><td><b>The Seller (<?php echo strtoupper($lender_name); ?>) </b></td><td></td><td style='text-align:left;padding-right:135px;'> )</td></tr>
				<tr><td><td></td><td style='text-align:left;'> ) <?php echo $loan_contract_officer; ?></td></tr>
				<tr><td>________________________________<td></td><td style='text-align:left;'> ) <?php echo $loan_contract_officer; ?></td></tr>
				<tr><td>in the presence of:- </td><td></td><td style='text-align:left;'> ) <?php echo $loan_contract_officer_nric; ?></td></tr>
			</table>
		</div>


	</body>
</html>
