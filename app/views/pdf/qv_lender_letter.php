<?php /* sarmila start modified for QV: Additional Page in Contract */ ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
		<style>
			<style>
			* {font-size: 10pt; margin: 0; padding: 0;}

			.header {text-align: center;}
			
			h1 {font-size: 15pt;}
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 8px; padding-bottom: 8px; font-size: 13pt; text-align: center;}
		
			.box {border-collapse:collapse;}
			.b18 {width: 396px;}
			.b12 {width: 264px;}
			.box th, .box td {border: 1px solid #000; margin: 0; height: 20px; text-align: center; font-weight: bold;}
			.box td {width: 20px;}
			p {font-size: 10pt;}
			
		</style>
		</style>
	</head>
	<body>
		<br>
		<br><br><br><br><br><br><br><br><br><br><br><br>
		<p>Date: <?php echo ($date)? $date: showdate(date('Y-m-d'), get_option('date_display_format' , '%d-%m-%Y'));?></p><br><br><br><br><br><br>
		<p>To: QV CREDIT PTE LTD </p><br><br><br>
		<p>This is to confirm that I have received a copy of the loan contract (Loan Account no.<font>  <b><u> <?php echo $account_number; ?> </u></b> </font> / <?php echo $total_pages; ?> pages) and the Cautionary statement.</p><br><br><br><br><br><br>

		<p>Name: <?php echo $borrower;?></p><br>
		<p>NRIC/FIN:<?php echo $uid; ?></p><br>
		<p>Signature:</p><br> 

		<?php if(!$show_page) { ?><setpagefooter value="off"></setpagefooter><?php } ?>
	</body>
</html>
<?php /* sarmila end modified for QV: Additional Page in Contract */ ?>