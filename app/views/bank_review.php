<?php
$content = <<<EOT
	<div class="page_heading">
		<h1 class="pagetitle">Bank Review:<h1>
	</div>
	<h2>DBS Personal (Autosave) CSV</h2>
	<form enctype="multipart/form-data" action="index.php/bank_review_dbs_csv_autosave/" method="POST">
		<input name="uploadedfile" type="file" /> 
		$dbs_book_dd
		<input type="submit" name="submit" value="Upload File" />
	</form>
	<h2>DBS Personal (CSV)</h2>
	<form enctype="multipart/form-data" action="index.php/bank_review_dbs_csv/" method="POST">
		<input name="uploadedfile" type="file" /> 
		$dbs_book_dd
		<input type="submit" name="submit" value="Upload File" />
	</form>
	<h2>DBS IDEAL (EXCEL)</h2>
	<form enctype="multipart/form-data" action="index.php/bank_review_dbs_ideal/" method="POST">
		<input name="uploadedfile" type="file" /> 
		$dbs_book_dd
		<input type="submit" name="submit" value="Upload File" />
	</form>
	<h2>UOB Corporate (EXCEL)</h2>
	<form enctype="multipart/form-data" action="index.php/bank_review_uob/" method="POST">
		<input name="uploadedfile" type="file" /> 
		$uob_book_dd 
		<input type="submit" name="submit" value="Upload File" />
	</form>
	<h2>UOB Corporate 2 (EXCEL)</h2>
	<form enctype="multipart/form-data" action="index.php/bank_review_uob2/" method="POST">
		<input name="uploadedfile" type="file" /> 
		$uob_book_dd 
		<input type="submit" name="submit" value="Upload File" />
	</form>
	<h2>UOB Personal (CSV)</h2>
	<form enctype="multipart/form-data" action="index.php/bank_review_uob_csv/" method="POST">
		<input name="uploadedfile" type="file" /> 
		$uob_book_dd
		<input type="submit" name="submit" value="Upload File" />
	</form>
	<h2>POSB Personal (CSV)</h2>
	<form enctype="multipart/form-data" action="index.php/bank_review_posb_csv/" method="POST">
		<input name="uploadedfile" type="file" /> 
		$posb_book_dd
		<input type="submit" name="submit" value="Upload File" />
	</form>
	<h2>Cash Float (Excel)</h2>
	<form enctype="multipart/form-data" action="index.php/bank_review_cash_float/" method="POST">
		<input name="uploadedfile" type="file" /> 
		$posb_book_dd
		<input type="submit" name="submit" value="Upload File" />
	</form>
EOT;

$data = array('title' => $title , 'content' => $content);

$this->load->view('basic' , $data);
