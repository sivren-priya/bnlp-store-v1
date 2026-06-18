<style>
	body {font-size: 9pt;}
	
	p {padding: 0; margin: 0;}
	
	table {width: 100%; margin-bottom: 15px; page-break-inside: avoid;}
	table td {vertical-align: top;}
	table th {font-weight: bold; text-align: left;}

	.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse; margin-bottom: 0px;}
	.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000; _padding: 0; margin: 0;}
	.listing th {width: 200px;font-weight: bold;}
	.listing td {}
	
	.table_parent { border: 1px solid #000; page-break-inside: avoid;}
	.table_parent table {border: 0 none;}
	.table_parent table th, .table_parent table td {border-right: 0 none;}
	.signatures {padding: 10px; padding-top: 0;}

	h1 {text-align: center; font-size: 10pt; }
	h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 10px; padding-bottom: 10px; font-size: 10pt;}
	
	.bold {font-weight: bold;}
	.normal {font-weight: normal;}
	.underline {text-decoration: underline;}
	.align_center {text-align: center;}
	.align_left {text-align: left;}
	.align_right {text-align: right;}
	.bg_999 {background-color: #999;}
	.bg_aaa {background-color: #aaa;}
	.bg_ccc {background-color: #ccc;}
	
	.half {float: left; width: 50%; display:inline-block;}

	.space{padding: 5px;}
	hr {height: 1px; padding: 0; margin: 0;}

	textarea {width:70%; height:50px; float:right;}

	.risk-assessment td { border:1px solid #000; padding: 4px; }
	.risk-assessment { border-collapse:collapse;}
	
	.table_ratio3-1 {width: 100%; margin-bottom:0; padding-bottom:0;}
	.table_ratio3-1 .td2{width: 25%;}
	.td-box {padding-top:0px;}
</style>
<?php
function age($date1, $date2){
$date1 = strtotime($date1);  
$date2 = strtotime($date2);
$diff = abs($date2 - $date1);
return $years = floor($diff / (365*60*60*24));  
}
?>
<?php echo $contract_letter_head; ?>
<h1 class="subject">LOAN APPLICATION</h1>
<!-- <table cellpadding="0">
	<tr>
		<th>Application Date: <?php echo $ap_date; ?></th>
		<th>Account Number: <?php echo $account_number; ?></th>
	</tr>
</table> -->
<table class="listing" cellpadding="3">
	<tr>
		<th colspan="4" class="bg_ccc">1. Particulars of Customer(s) - Individual & Firm</th>
	</tr>
	<tr>
		<th>Name of Individual/Firm</th>
		<td><?php echo $name; ?></td>
		<th>Identification/Incorporation No.</th>
		<td><?php echo $uid; ?> <?php echo $id_type_hash = $this->db->get_first("SELECT name FROM identification_types WHERE id='$identification_type_id'"); ?></td>
	</tr>
	<tr>
		<th>Director’s Name (if a Firm)</th>
		<td><?php echo $cr_name; ?></td>
		<th>Director’s Identification No. (if a Firm)</th>
		<td><?php echo $cr_uid; ?></td>
	</tr>
	<tr>
		<th>Nationality (Individual/Director)</th>
		<td>
<?php if($LonPro=='I'){
		
		if($country_id){
			echo $id_type_hash = $this->db->get_first("SELECT name FROM countries WHERE  id='$country_id'"); 
		} 
		

 }else{
		
		if($cr_country_id){
			echo $id_type_hash = $this->db->get_first("SELECT name FROM countries WHERE  id='$cr_country_id'"); 
		} 
		

} ?>
			

		</td>
		<th>Postal Code</th>
		<?php if($LonPro=='I'){?>
			<td><?php echo $AddPos; ?></td>
		<?php }else{ ?>
			<td><?php echo $cr_AddPos; ?></td>
		<?php }	?>
		

	</tr>
	<tr>
		<th>Contact No.</th>
		<td>Contact: <?php echo $ConNo; ?><br>Home: <?php echo $home_phone; ?><br>Business: <?php echo $business_phone; ?></td>
		<th>Address</th>
		<td><?php 
		if(!empty($AddFul)  && $AddCty_id!=1){
			echo $AddFul;
		}else{
			if(!empty($AddBlk)) echo "BLK ".$AddBlk;
			if(!empty($AddStr)) echo " ".$AddStr;
			if(!empty($AddUnt)) echo " #".$AddUnt;
			if(!empty($AddBld)) echo " ".$AddBld;
			if(!empty($AddCty_id)){ 
				echo " ".strtoupper($this->db->get_first("SELECT country FROM countries WHERE id='$AddCty_id'"));
		}
			if(!empty($AddPos)) echo " ".$AddPos;
		}
		
		?></td>
	</tr>
	<tr>
		<th style="border-right: 0px;"> &nbsp; </th>
		<td> &nbsp; </td>
		<th>Email</th>
		<?php if($LonPro=='I'){?>
			<td><?php echo $email; ?></td>
		<?php }else{?>
			<td><?php echo $cr_email; ?></td>
		<?php } ?>
		
	</tr>
	<tr>
		<th>Date of Birth/Date of Incorporation</th>
		<td>
			<?php echo date('d-m-Y',strtotime($BthDat)); ?>
			

		</td>
		<th>Age</th>
		<td><?php echo $age; ?></td>
	</tr>
	<tr>
		<th>Loan Required</th>
		<td colspan="3"><?php echo number_format($amount,2); ?></td>
	</tr>
	<?php if(get_option("enable_mlcb_integration")){?>
	<?php if($LonPro=='I' && strtotime($created_on) >= strtotime('2018-11-30')){?>
	<tr>
		<th>Month 1 Income</th>
		<td><?php echo number_format($monthly_income,2); ?></td>
		<th>Month 2 Income</th>
		<td><?php echo number_format($IncMon2,2); ?></td>
	</tr>
	<tr>
		<th>Month 3 Income</th>
		<td><?php echo number_format($IncMon3,2); ?></td>
		<th>&nbsp;</th>
		<td>&nbsp;</td>
	</tr>
	<?php } ?>
	<?php } ?>
</table>
<?php if(!$show_page) { ?><setpagefooter value="off"></setpagefooter><?php } ?>
<?php if($a2_uid!='' && $a2_Obl=='J') { ?>
<table class="listing" cellpadding="3">
	<tr>
		<th colspan="4" class="bg_ccc">1a. Particulars of Additional Customer - Individual</th>
	</tr>
	<tr>
		<th>Name of Individual/Firm</th>
		<td><?php echo $a2_name; ?></td>
		<th>Identification/Incorporation No.</th>
		<td><?php echo $a2_uid; ?> <?php echo $id_type_hash = $this->db->get_first("SELECT name FROM identification_types WHERE id='$a2_identification_type_id'"); ?></td>
	</tr>
	<tr>
		<th>Director’s Name (if a Firm)</th>
		<td>&nbsp;</td>
		<th>Director’s Identification No. (if a Firm)</th>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<th>Nationality (Individual/Director)</th>
		<td><?php echo $id_type_hash = $this->db->get_first("SELECT name FROM countries WHERE  id='$a2_country_id'");  ?></td>
		<th>Postal Code</th>
		<td><?php echo $a2_AddPos; ?></td>
	</tr>
	<tr>
		<th>Contact No.</th>
		<td>HP: <?php echo $a2_ConNo; ?><br>Home: <?php echo $a2_home_phone; ?><br>Business: <?php echo $a2_business_phone; ?></td>
		<th>Address</th>
		<td>
		<?php	
		if(!empty($a2_AddFul) && $a2_AddCty_id!=1){
			echo $a2_AddFul;
		}else{
			if(!empty($a2_AddBlk)) echo "BLK ".$a2_AddBlk;
			if(!empty($a2_AddStr)) echo " ".$a2_AddStr;
			if(!empty($a2_AddUnt)) echo " #".$a2_AddUnt;
			if(!empty($a2_AddBld)) echo " ".$a2_AddBld;
			if(!empty($a2_AddCty_id)) echo " ".strtoupper($this->db->get_first("SELECT country FROM countries WHERE id='$a2_AddCty_id'"));
			if(!empty($a2_AddPos)) echo " ".$a2_AddPos;
		}
		?>	
		</td>
	</tr>
	<tr>
		<th style="border-right: 0px;"> &nbsp; </th>
		<td> &nbsp; </td>
		<th>Email</th>
		<td><?php echo $a2_email; ?></td>
	</tr>
	<tr>
		<th>Date of Birth</th>
		<td><?php echo date('d-m-Y',strtotime($a2_BthDat)); ?></td>
		<th>Age</th>
		
		<td><?php echo $a2_age; ?></td>
	</tr>
	<tr>
		<th>Loan Required</th>
		<td colspan="3"><?php echo number_format($amount,2); ?></td>
	</tr>
</table>
<?php if(!$show_page) { ?><setpagefooter value="off"></setpagefooter><?php } ?>
<?php } ?>
<?php if($a3_uid && $a3_Obl=='J') { ?>
<table class="listing" cellpadding="3">
	<tr>
		<th colspan="4" class="bg_ccc">1b. Particulars of Additional Customer - Individual</th>
	</tr>
	<tr>
		<th>Name of Individual/Firm</th>
		<td><?php echo $a3_name; ?></td>
		<th>Identification/Incorporation No.</th>
		<td><?php echo $a3_uid; ?> <?php echo $id_type_hash = $this->db->get_first("SELECT name FROM identification_types WHERE id='$a3_identification_type_id'"); ?></td>
	</tr>
	<tr>
		<th>Director’s Name (if a Firm)</th>
		<td>&nbsp;</td>
		<th>Director’s Identification No. (if a Firm)</th>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<th>Nationality (Individual/Director)</th>
		<td><?php echo $id_type_hash = $this->db->get_first("SELECT name FROM countries WHERE  id='$a3_country_id'");  ?></td>
		<th>Postal Code</th>
		<td><?php echo $a3_AddPos; ?></td>
	</tr>
	<tr>
		<th>Contact No.</th>
		<td>HP: <?php echo $a3_ConNo; ?><br>Home: <?php echo $a3_home_phone; ?><br>Business: <?php echo $a3_business_phone; ?></td>
		<th>Address</th>
		<td>
		<?php	
		if(!empty($a3_AddFul)  && $a3_AddCty_id!=1){
			echo $a3_AddFul;
		}else{
			if(!empty($a3_AddBlk)) echo "BLK ".$a3_AddBlk;
			if(!empty($a3_AddStr)) echo " ".$a3_AddStr;
			if(!empty($a3_AddUnt)) echo " #".$a3_AddUnt;
			if(!empty($a3_AddBld)) echo " ".$a3_AddBld;
			if(!empty($a3_AddCty_id)) echo " ".strtoupper($this->db->get_first("SELECT country FROM countries WHERE id='$a3_AddCty_id'"));
			if(!empty($a3_AddPos)) echo " ".$a3_AddPos;
		}
		?>	
		</td>
	</tr>
	<tr>
		<th style="border-right: 0px;"> &nbsp; </th>
		<td> &nbsp; </td>
		<th>Email</th>
		<td><?php echo $a3_email; ?></td>
	</tr>
	<tr>
		<th>Date of Birth</th>
		<td><?php echo date('d-m-Y',strtotime($a3_BthDat)); ?></td>
		<th>Age</th>
		
		<td><?php echo $a3_age; ?></td>
	</tr>
	<tr>
		<th>Loan Required</th>
		<td colspan="3"><?php echo number_format($amount,2); ?></td>
	</tr>
</table>
<?php if(!$show_page) { ?><setpagefooter value="off"></setpagefooter><?php } ?>
<?php } ?>

<?php if($LonPro!='I'){?>
<p>* For a corporate loan, please attach the ACRA profile as a part of the loan application form</p>
<?php } ?>

<?php $surety_index=array('','a','b','c','d','e','f');?>
<?php $surety_found=0;?>
<?php $surety_counter=0;?>
<?php if($a2_uid && $a2_Obl=='G') { ?>
<table class="listing" cellpadding="3" nobr="true">
	<tr>
		<th colspan="4" class="bg_ccc">2. Particulars of Surety(ies) - Individual & Firm</th>
	</tr>
	<?php $surety_found=1;?>
	<?php $surety_counter++;?>
	<tr>
		<th>Name of Individual/Firm</th>
		<td><?php echo $a2_name; ?></td>
		<th>Identification/Incorporation No.</th>
		<td><?php echo $a2_uid; ?> <?php echo $id_type_hash = $this->db->get_first("SELECT name FROM identification_types WHERE id='$a2_identification_type_id'"); ?></td>
	</tr>
	<tr>
		<th>Director’s Name (if a Firm)</th>
		<td>&nbsp;</td>
		<th>Director’s Identification No. (if a Firm)</th>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<th>Nationality (Individual/Director)</th>
		<td><?php echo $id_type_hash = $this->db->get_first("SELECT name FROM countries WHERE  id='$a2_country_id'");  ?></td>
		<th>Postal Code</th>
		<td><?php echo $a2_AddPos; ?></td>
	</tr>
	<tr>
		<th>Contact No.</th>
		<td>HP: <?php echo $a2_ConNo; ?><br>Home: <?php echo $a2_home_phone; ?><br>Business: <?php echo $a2_business_phone; ?></td>
		<th>Address</th>
		<td>
		<?php	
		if(!empty($a2_AddFul)  && $a2_AddCty_id!=1){
			echo $a2_AddFul;
		}else{
			if(!empty($a2_AddBlk)) echo "BLK ".$a2_AddBlk;
			if(!empty($a2_AddStr)) echo " ".$a2_AddStr;
			if(!empty($a2_AddUnt)) echo " #".$a2_AddUnt;
			if(!empty($a2_AddBld)) echo " ".$a2_AddBld;
			if(!empty($a2_AddCty_id)) echo " ".strtoupper($this->db->get_first("SELECT country FROM countries WHERE id='$a2_AddCty_id'"));
			if(!empty($a2_AddPos)) echo " ".$a2_AddPos;
		}
?>
		</td>
	</tr>
	<tr>
		<th style="border-right: 0px;"> &nbsp; </th>
		<td> &nbsp; </td>
		<th>Email</th>
		<td><?php echo $a2_email; ?></td>
	</tr>
	<tr>
		<th>Date of Birth</th>
		<td><?php echo date('d-m-Y',strtotime($a2_BthDat)); ?></td>
		<th>Age</th>
		
		<td><?php echo $a2_age; ?></td>
	</tr>
	<tr>
		<th>Loan Required</th>
		<td colspan="3"><?php echo number_format($amount,2); ?></td>
	</tr>
</table>
<?php if(!$show_page) { ?><setpagefooter value="off"></setpagefooter><?php } ?>
<?php } ?>

<?php if($a3_uid && $a3_Obl=='G') { ?>
<table class="listing" cellpadding="3" nobr="true">
	<tr>
		<?php if($a2_uid && a2_Obl=='G') { ?>
			<th colspan="4" class="bg_ccc">2a. Particulars of Additional Surety - Individual</th>
		<?php }else{?>
			<th colspan="4" class="bg_ccc">2. Particulars of Surety(ies) - Individual & Firm</th>
		<?php } ?>
		
	</tr>
	<?php $surety_found=1;?>
	<?php $surety_counter++;?>
	<tr>
		<th>Name of Individual/Firm</th>
		<td><?php echo $a3_name; ?></td>
		<th>Identification/Incorporation No.</th>
		<td><?php echo $a3_uid; ?> <?php echo $id_type_hash = $this->db->get_first("SELECT name FROM identification_types WHERE id='$a3_identification_type_id'"); ?></td>
	</tr>
	<tr>
		<th>Director’s Name (if a Firm)</th>
		<td>&nbsp;</td>
		<th>Director’s Identification No. (if a Firm)</th>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<th>Nationality (Individual/Director)</th>
		<td><?php echo $id_type_hash = $this->db->get_first("SELECT name FROM countries WHERE  id='$a3_country_id'");  ?></td>
		<th>Postal Code</th>
		<td><?php echo $a3_AddPos; ?></td>
	</tr>
	<tr>
		<th>Contact No.</th>
		<td>HP: <?php echo $a3_ConNo; ?><br>Home: <?php echo $a3_home_phone; ?><br>Business: <?php echo $a3_business_phone; ?></td>
		<th>Address</th>
		<td>
		<?php 	
		if(!empty($a3_AddFul)  && $a3_AddCty_id!=1){
			echo $a3_AddFul;
		}else{
			if(!empty($a3_AddBlk)) echo "BLK ".$a3_AddBlk;
			if(!empty($a3_AddStr)) echo " ".$a3_AddStr;
			if(!empty($a3_AddUnt)) echo " #".$a3_AddUnt;
			if(!empty($a3_AddBld)) echo " ".$a3_AddBld;
			if(!empty($a3_AddCty_id)) echo " ".strtoupper($this->db->get_first("SELECT country FROM countries WHERE id='$a3_AddCty_id'"));
			if(!empty($a3_AddPos)) echo " ".$a3_AddPos;
		}
		?>
		</td>
	</tr>
	<tr>
		<th style="border-right: 0px;"> &nbsp; </th>
		<td> &nbsp; </td>
		<th>Email</th>
		<td><?php echo $a3_email; ?></td>
	</tr>
	<tr>
		<th>Date of Birth</th>
		<td><?php echo date('d-m-Y',strtotime($a3_BthDat)); ?></td>
		<th>Age</th>
		
		<td><?php echo $a3_age; ?></td>
	</tr>
	<tr>
		<th>Loan Required</th>
		<td colspan="3"><?php echo number_format($amount,2); ?></td>
	</tr>
</table>
<?php if(!$show_page) { ?><setpagefooter value="off"></setpagefooter><?php } ?>
<?php } ?>

<?php if($a4_uid) { ?>
<table class="listing" cellpadding="3" nobr="true">
	<tr>
		<?php if($surety_found) { ?>
			<th colspan="4" class="bg_ccc">2<?php print $surety_index[$surety_counter];?>. Particulars of Additional Surety - Individual</th>
		<?php }else{?>
			<th colspan="4" class="bg_ccc">2. Particulars of Surety(ies) - Individual & Firm</th>
		<?php } ?>
		
	</tr>
	<?php $surety_found=1;?>
	<?php $surety_counter++;?>
	<tr>
		<th>Name of Individual/Firm</th>
		<td><?php echo $a4_name; ?></td>
		<th>Identification/Incorporation No.</th>
		<td><?php echo $a4_uid; ?> <?php echo $id_type_hash = $this->db->get_first("SELECT name FROM identification_types WHERE id='$a4_identification_type_id'"); ?></td>
	</tr>
	<tr>
		<th>Director’s Name (if a Firm)</th>
		<td>&nbsp;</td>
		<th>Director’s Identification No. (if a Firm)</th>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<th>Nationality (Individual/Director)</th>
		<td><?php echo $id_type_hash = $this->db->get_first("SELECT name FROM countries WHERE  id='$a4_country_id'");  ?></td>
		<th>Postal Code</th>
		<td><?php echo $a4_AddPos; ?></td>
	</tr>
	<tr>
		<th>Contact No.</th>
		<td>HP: <?php echo $a4_ConNo; ?><br>Home: <?php echo $a4_home_phone; ?><br>Business: <?php echo $a4_business_phone; ?></td>
		<th>Address</th>
		<td>
		<?php	
		if(!empty($a4_AddFul)  && $a4_AddCty_id!=1){
			echo $a4_AddFul;
		}else{
			if(!empty($a4_AddBlk)) echo "BLK ".$a4_AddBlk;
			if(!empty($a4_AddStr)) echo " ".$a4_AddStr;
			if(!empty($a4_AddUnt)) echo " #".$a4_AddUnt;
			if(!empty($a4_AddBld)) echo " ".$a4_AddBld;
			if(!empty($a4_AddCty_id)) echo " ".strtoupper($this->db->get_first("SELECT country FROM countries WHERE id='$a4_AddCty_id'"));
			if(!empty($a4_AddPos)) echo " ".$a4_AddPos;
		}
		?>
		</td>
	</tr>
	<tr>
		<th style="border-right: 0px;"> &nbsp; </th>
		<td> &nbsp; </td>
		<th>Email</th>
		<td><?php echo $a4_email; ?></td>
	</tr>
	<tr>
		<th>Date of Birth</th>
		<td><?php echo date('d-m-Y',strtotime($a4_BthDat)); ?></td>
		<th>Age</th>
		
		<td><?php echo $a4_age; ?></td>
	</tr>
	<tr>
		<th>Loan Required</th>
		<td colspan="3"><?php echo number_format($amount,2); ?></td>
	</tr>
</table>
<?php if(!$show_page) { ?><setpagefooter value="off"></setpagefooter><?php } ?>
<?php } ?>

<?php if($a5_uid) { ?>
<table class="listing" cellpadding="3" nobr="true">
	<tr>
		<?php if($surety_found) { ?>
			<th colspan="4" class="bg_ccc">2<?php print $surety_index[$surety_counter];?>. Particulars of Additional Surety - Individual</th>
		<?php }else{?>
			<th colspan="4" class="bg_ccc">2. Particulars of Surety(ies) - Individual & Firm</th>
		<?php } ?>
		
	</tr>
	<?php $surety_found=1;?>
	<?php $surety_counter++;?>
	<tr>
		<th>Name of Individual/Firm</th>
		<td><?php echo $a5_name; ?></td>
		<th>Identification/Incorporation No.</th>
		<td><?php echo $a5_uid; ?> <?php echo $id_type_hash = $this->db->get_first("SELECT name FROM identification_types WHERE id='$a5_identification_type_id'"); ?></td>
	</tr>
	<tr>
		<th>Director’s Name (if a Firm)</th>
		<td>&nbsp;</td>
		<th>Director’s Identification No. (if a Firm)</th>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<th>Nationality (Individual/Director)</th>
		<td><?php echo $id_type_hash = $this->db->get_first("SELECT name FROM countries WHERE  id='$a5_country_id'");  ?></td>
		<th>Postal Code</th>
		<td><?php echo $a5_AddPos; ?></td>
	</tr>
	<tr>
		<th>Contact No.</th>
		<td>HP: <?php echo $a5_ConNo; ?><br>Home: <?php echo $a5_home_phone; ?><br>Business: <?php echo $a5_business_phone; ?></td>
		<th>Address</th>
		<td>
		<?php	
		if(!empty($a5_AddFul)  && $a5_AddCty_id!=1){
			echo $a5_AddFul;
		}else{
			if(!empty($a5_AddBlk)) echo "BLK ".$a5_AddBlk;
			if(!empty($a5_AddStr)) echo " ".$a5_AddStr;
			if(!empty($a5_AddUnt)) echo " #".$a5_AddUnt;
			if(!empty($a5_AddBld)) echo " ".$a5_AddBld;
			if(!empty($a5_AddCty_id)) echo " ".strtoupper($this->db->get_first("SELECT country FROM countries WHERE id='$a5_AddCty_id'"));
			if(!empty($a5_AddPos)) echo " ".$a5_AddPos;
		}
		?>
		</td>
	</tr>
	<tr>
		<th style="border-right: 0px;"> &nbsp; </th>
		<td> &nbsp; </td>
		<th>Email</th>
		<td><?php echo $a5_email; ?></td>
	</tr>
	<tr>
		<th>Date of Birth</th>
		<td><?php echo date('d-m-Y',strtotime($a5_BthDat)); ?></td>
		<th>Age</th>
		
		<td><?php echo $a5_age; ?></td>
	</tr>
	<tr>
		<th>Loan Required</th>
		<td colspan="3"><?php echo number_format($amount,2); ?></td>
	</tr>
</table>
<?php if(!$show_page) { ?><setpagefooter value="off"></setpagefooter><?php } ?>
<?php } ?>


<br>
<?php if(strtotime($created_on) >= strtotime('2018-11-30')){?>
<p><span style="font-weight:bold;">Loan Purpose:</span> <?php echo $id_type_hash = $this->db->get_first("SELECT name FROM loan_purposes WHERE id='$loan_purpose_id'"); ?></p><br>
<?php } ?>
<p style="font-weight:bold;">Customer(s) & Surety(ies)</p>
 
<p>1. Is there any other individual or company (Beneficial Owner) that will benefit from the loan?</p> 
<table>
        <tr>
        	<td><input type="checkbox"/> YES (Please Explain)<br/><br/><input type="checkbox"/> NO</td>
        	<td class="td-box"><textarea></textarea></td>
        	<!-- <td><input type="text" class="mgt"/><br/>*If answer is yes - senior <br/>management approval /<br/> signature required above</td> -->
        </tr>
</table>

<p>2. Are you a politically-exposed person?</p>
<table>
        <tr>
        	<td><input type="checkbox"/> YES (Please Explain)<br/><br/><input type="checkbox"/> NO</td>
        	<td class="td-box"><textarea></textarea></td>
        </tr>
</table>

<table class="table_ratio3-1">
	<tr>
		<td class="td1">*If any of the above is answered YES, senior management approval is required</td>
		<td class="td2"><textarea width="300px" cols="5" rows="10"></textarea></td>
	</tr>
</table>
<?php if(!$show_page) { ?><setpagefooter value="off"></setpagefooter><?php } ?>
<table style="width:100%" style="border:none;">
<tbody>
<tr><td width="50%">

	<div class="half" style="border:1px solid red;display:block">
		<h4>Customer(s)</h4>
		<div class="half">
			<?php echo $name; ?><br /><?php echo $uid; ?>
		</div>
		<div class="half">
			<?php echo "<br /><br /><hr /><br />"; ?>
			<?php echo date('d-m-Y',strtotime($created_on)); ?>
		</div>
		
		<?php if($a2_uid!='' && $a2_Obl=='J') { ?>
			<div class="half">
				<?php echo $a2_name; ?><br /><?php echo $a2_uid; ?>
			</div>
			<div class="half">
				<?php echo date('d-m-Y',strtotime($created_on)); ?>
			</div>
		<?php } ?>
		<?php if($a3_uid!='' && $a3_Obl=='J') { ?>
			<div class="half">
				<?php echo $a3_name; ?><br /><?php echo $a3_uid; ?>
			</div>
			<div class="half">
				<?php echo date('d-m-Y',strtotime($created_on)); ?>
			</div>
		<?php } ?>

		</div>
		</td>
		<td width="50%">
		<div class="half" style="display:block;">
		<?php if($a2_Obl=='G' || $a3_Obl=='G' || $a3_Obl=='G' || $a4_Obl=='G' || $a5_Obl=='G') { ?>
			<h4>Surety(ies)</h4>
		<?php if($a2_uid!='' && $a2_Obl=='G') { ?>
			<div class="half">
				<?php echo $a2_name; ?><br /><?php echo $a2_uid; ?>
			</div>
			<div class="half">
				<?php echo "<br /><br /><hr /><br />"; ?>
				<?php echo date('d-m-Y',strtotime($created_on)); ?>
			</div>
		<?php } ?>
		<?php if($a3_uid!='' && $a3_Obl=='G') { ?>
			<div class="half">
				<?php echo $a3_name; ?><br /><?php echo $a3_uid; ?>
			</div>
			<div class="half">
				<?php echo "<br /><br /><hr /><br />"; ?>
				<?php echo date('d-m-Y',strtotime($created_on)); ?>
			</div>
			
		<?php } ?>
		<?php if($a4_uid!='' && $a4_Obl=='G') { ?>
			<div class="half">
				<?php echo $a4_name; ?><br /><?php echo $a4_uid; ?>
			</div>
			<div class="half">
				<?php echo "<br /><br /><hr /><br />"; ?>
				<?php echo date('d-m-Y',strtotime($created_on)); ?>
			</div>
			
		<?php } ?>
		<?php if($a5_uid!='' && $a5_Obl=='G') { ?>
			<div class="half">
				<?php echo $a5_name; ?><br /><?php echo $a5_uid; ?>
			</div>
			<div class="half">
				<?php echo "<br /><br /><hr /><br />"; ?>
				<?php echo date('d-m-Y',strtotime($created_on)); ?>
			</div>
			
		<?php } ?>
		<?php } ?>
		</div>
</td></tr>
<tr><td colspan="2" >
<?php if(!get_option("disable_cdd_risk_assessment")) { ?>
	        <!-- <h2>OFFICIAL USE</h2> -->
	        <h1 class="subject" style="margin-top:0px">OFFICIAL USE</h1>
				<table class="risk-assessment" width="800">
				<tr>
					<td width="20%" style="text-align: center; vertical-align: middle;"><b>PMFT Risk Assessment</b></td>
					<td width="30%"><b>Low / Medium / High</b></td>
					<td width="50%" rowspan="2" style="height:290px;"><b>Remarks:</b></td>
				</tr>
				<tr>
					<td style="text-align: center; vertical-align: middle;">How does the borrower/surety support<br>his loan repayment/source of fund?</td>
					<td>Salary / Bonus / Additional Jobs / Overtime / Family support / Business Income / Other Sources of Income </td>
				</tr>
                </table>
	       <?php } ?>
		   </td></tr>
		   <?php if(!$show_page) { ?><setpagefooter value="off"></setpagefooter><?php } ?>
		   </tbody>
</table>		   