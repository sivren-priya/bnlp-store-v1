<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			* {font-size: 11pt; margin: 0; padding: 0;}

			.header {text-align: center;}
			#footer {font-size: 8pt;text-align: center;}
			h2 {font-size: 16pt; text-align: center; text-decoration:underline; border:none; color: red; font-family: "Times New Roman"}
			p, li {margin-bottom: 0;font-size: 11pt;}
			.listd{ list-style-type: lower-alpha; }
			.liste{ list-style-type: disc; }
		</style>
	</head>
	<body>
		<br>
		<h2>CAUTIONARY STATEMENT TO BORROWER</h2>
		<p>The Registrar of Moneylenders has become aware of some undesirable conduct by licensed moneylenders and has on 30 December 2016, issued directions to all licensed moneylenders to cease such conduct immediately. Such conduct includes:</p>
		
		<ol class="listd">
			<li> <span style="text-decoration:underline">Offering a short-term loan of less than one month in duration with the intent of collecting more administrative fees:</span>
				<ol class="liste">
					<li>Such a loan is repeatedly "renewed"; and</li>
					<li>The borrower keeps paying an "administrative fee" of up to 10% of the principal amount of the loan.</li>
				</ol>
			</li>
			<li> <span style="text-decoration:underline"> Granting a loan or "re-loan" to "renew" or "re-finance" an existing debt with the intent of collecting more administrative fees:</span>
				<ol class="liste">
					<li>The "renewed" or "re-financed" loan is used to extinguish or reduce an existing debt with the same moneylender; and</li>
					<li>The borrower <span style="text-decoration:underline">keeps paying</span> an administrative fee of up to 10% of the principal amount of the "renewed" or "re-financed" loan.</li>
				</ol>
			</li>
			<li> <span style="text-decoration:underline"> Splitting one loan into two or more smaller loans with the intent of collecting more late fees:</span>
				<ol class="liste">
					<li>The loan is structured such that when a borrower cannot repay any of the smaller loans on time, a late fee (eg, $60) for each and every late smaller loan is charged.</li>
				</ol>
			</li>
		</ol><br>
		
		<h3 style="font-size:12pt">BEWARE OF ACCEPTING SUCH LOANS FROM LICENSED MONEYLENDERS.</h3>
		
		<p>If your licensed moneylender has given you such a loan, please lodge a formal complaint with the Registrar of Moneylenders at 45 Maxwell Road, Level 7, The URA Centre (East Wing), Singapore 069118.</p><br>
		
		<p style="text-align:center;text-decoration:underline">Acknowledgement</p>
		<p>I, <?php echo $borrower;?> (Name of Customer), acknowledge that I have read and understood this cautionary statement, or if I cannot read it, that it has been explained to me and I have understood it.</p>
		
		<p>Signature of Customer:</p><br><br><br>
		___________________________<br>
		<p>Date: <?php echo ($date)? $date: showdate(date('Y-m-d'), get_option('date_display_format' , '%d-%m-%Y'));?></p>
		
		<?php if($borrower2) { ?>
		<br>
		<p style="text-align:center;text-decoration:underline">Acknowledgement</p>
		<p>I, <?php echo $borrower2;?> (Name of Customer), acknowledge that I have read and understood this cautionary statement, or if I cannot read it, that it has been explained to me and I have understood it.</p>
		
		<p>Signature of Customer:</p><br><br><br>
		___________________________<br>
		<p>Date: <?php echo ($date)? $date: showdate(date('Y-m-d'), get_option('date_display_format' , '%d-%m-%Y'));?></p>
		<?php } ?>
		<?php if($eal['s1_name']) { ?>
		<br>
		<p style="text-align:center;text-decoration:underline">Acknowledgement</p>
		<p>I, <?php echo $eal['s1_name'];?> (Name of Customer), acknowledge that I have read and understood this cautionary statement, or if I cannot read it, that it has been explained to me and I have understood it.</p>
		
		<p>Signature of Customer:</p><br><br><br>
		___________________________<br>
		<p>Date: <?php echo ($date)? $date: showdate(date('Y-m-d'), get_option('date_display_format' , '%d-%m-%Y'));?></p>
		<?php } ?>
		<?php if($eal['s2_name']) { ?>
		<br>
		<p style="text-align:center;text-decoration:underline">Acknowledgement</p>
		<p>I, <?php echo $eal['s2_name'];?> (Name of Customer), acknowledge that I have read and understood this cautionary statement, or if I cannot read it, that it has been explained to me and I have understood it.</p>
		
		<p>Signature of Customer:</p><br><br><br>
		___________________________<br>
		<p>Date: <?php echo ($date)? $date: showdate(date('Y-m-d'), get_option('date_display_format' , '%d-%m-%Y'));?></p>
		<?php } ?>
		<?php if($eal['s3_name']) { ?>
		<br>
		<p style="text-align:center;text-decoration:underline">Acknowledgement</p>
		<p>I, <?php echo $eal['s3_name'];?> (Name of Customer), acknowledge that I have read and understood this cautionary statement, or if I cannot read it, that it has been explained to me and I have understood it.</p>
		
		<p>Signature of Customer:</p><br><br><br>
		___________________________<br>
		<p>Date: <?php echo ($date)? $date: showdate(date('Y-m-d'), get_option('date_display_format' , '%d-%m-%Y'));?></p>
		<?php } ?>
		<?php if($eal['s4_name']) { ?>
		<br>
		<p style="text-align:center;text-decoration:underline">Acknowledgement</p>
		<p>I, <?php echo $eal['s4_name'];?> (Name of Customer), acknowledge that I have read and understood this cautionary statement, or if I cannot read it, that it has been explained to me and I have understood it.</p>
		
		<p>Signature of Customer:</p><br><br><br>
		___________________________<br>
		<p>Date: <?php echo ($date)? $date: showdate(date('Y-m-d'), get_option('date_display_format' , '%d-%m-%Y'));?></p>
		<?php } ?>
		
		
		
		<?php if(!$show_page) { ?><setpagefooter value="off"></setpagefooter><?php } ?>
	</body>
</html>
