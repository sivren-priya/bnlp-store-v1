<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" >
	<head>
		<title></title>
			<meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
		<style>
			* {font-size: 10pt; margin: 0; padding: 0;}

			.header {text-align: center;}
			#footer {font-size: 8pt;text-align: center;}
			h1 {font-size: 20pt;}
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 8px; padding-bottom: 8px; font-size: 13pt; text-align: center;}
		
		</style>
	</head>
	<body>
		<div class="header">
			<h1><?php echo $lender_name; ?></h1>
			<div>
				Lic No. <?php echo $license_number; ?><br />
				<?php echo $address1; ?>
			</div>
		</div>
		<p>
			贷款户口 : <?php echo $account_number; ?><br />
			Date: <?php echo $nice_date; ?><br />
		</p>
		<h2>LETTER OF DEMAND</h2>
		<p>
			<?php echo $borrower_name; ?><br />
			<?php if($designation) echo "$designation, $company<br />"; ?>
			<?php echo $borrower_address; ?>
		</p>
		<p>
			我們參考以上的帳戶，你已經失敗，拒絕和/或忽視支付<strong>(<?php echo $total_due; ?>元)</strong>的总额。
		</p>
		<p>
			我们现要求你在七天内（7）天支付（<?php echo $total_due; ?>元）的总额。除非未来七（7）天（<?php print date('M d Y',strtotime($nice_date."+7 day"));?>）内支付上述款项。否则我们将展开法律诉讼，以收回从你上述的总额（<?php echo $total_due; ?>元）。在此情况下，您将承担由此产生的费用。
			<!-- 我们现要求你在七天内（7）天支付（<?php echo $total_due; ?>元）的总额。除非未来七（7）天（即2012年2月17日）内支付上述款项。否则我们将展开法律诉讼，以收回从你上述的总额（1365.26元）。在此情况下，您将承担由此产生的费用。-->
		</p>
		<p>
			请到我公司已下地址支付上述款项。
		</p>
		<div class ="header">
			<h3><?php echo $lender_name; ?></h3>
			<div>
				<?php echo $address1; ?>
			</div>
		</div>
		<p>
			如果您有任何疑问，请联系 <strong><?php echo isset($agent_name) && $agent_name ? $agent_name : $lender_name; ?></strong><?php if(!empty($agent_phone)){ ?> 电话： <strong><?php echo htmlspecialchars($agent_phone); ?></strong><?php } else { ?> 电话： <strong><?php echo $service_phone; ?></strong><?php } ?>.
		</p>
		<p>
			谢谢。
			<br /><br /><br />
			此致,<br />
			<?php echo $lender_name; ?><br />
			(Tel: <?php echo !empty($agent_phone) ? htmlspecialchars($agent_phone) : $service_phone; ?>)
		</p>
		<div id="footer">
			(Company Reference No. : <?php echo $registration_number; ?>)<br />
			<?php echo $address1; ?><br />
			Tel: <?php echo !empty($agent_phone) ? htmlspecialchars($agent_phone) : $service_phone; ?> Fax: <?php echo $fax; ?>
		</div>
	</body>
</html>

