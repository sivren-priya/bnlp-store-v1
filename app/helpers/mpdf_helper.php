<?php
/**
	Send SMS
*/

function mpdf($destination, $html, $take_default_styles = false, $page_layout = 'portrait', $mode = 'I', $options = array())
{
	
	//$html can be an array of pages for multi page print. If its not an array convert it into a 1 page print array
	if(!is_array($html)) $html = array($html);
	
	if($take_default_styles)
	{
		$style="<style>
			body {font-size: 10pt;}
		
			table {width: 100%; margin-bottom: 15px; page-break-inside: avoid;}
			table td {vertical-align: top;}
			table th {font-weight: bold; text-align: left;}
		
			div {margin-bottom: 10px;}
	
			.listing {border-top: 1px solid #000;border-left: 1px solid #000; background-color: #fff; border-collapse:collapse;}
			.listing th, .listing td {border-bottom: 1px solid #000;border-right: 1px solid #000;}
			.listing th {width: 200px;font-weight: bold;}
			.listing td {}
		
			.table_parent { border: 1px solid #000; page-break-inside: avoid; }
			.table_parent table {border: 0 none;}
			.table_parent table th, .table_parent table td {border-right: 0 none;}
			.signatures {padding: 10px;}
			.signature td {width: 25%;}
		
			.simple {margin: 0; padding: 0;}
			.simple td {width: 50%;}
			.section_head {border-top: 1px solid #000;border-bottom: 1px solid #000;}
	
			h1 {text-align: center; font-size: 16pt; }
			h2 {border-top: 1pt solid #000; border-bottom: 1pt solid #000; padding-top: 10px; padding-bottom: 10px; font-size: 11pt;}
			.subject {border-top: 1px solid #000; border-bottom: 1px solid #000; text-decoration: none; padding: 5px;}
		
			.bold {font-weight: bold;}
			.normal {font-weight: normal;}
			.underline {text-decoration: underline;}
			.align_center {text-align: center;}
			.align_left {text-align: left;}
			.align_right {text-align: right;}
			.bg_999 {background-color: #999;}
			.bg_aaa {background-color: #aaa;}
			.bg_ccc {background-color: #ccc;}
		
			.half {float: left; width: 50%; }
	
			.space{padding: 5px;}
		</style>";
	
		$html[0] = $style.$html[0];
	}
	
	set_time_limit(0);
	ini_set('memory_limit','-1');
	
	$pl = $page_layout == "landscape" ? "A4-L" : "A4";
	
	if(!require_once(BASEPATH."/lib/MPDF53/mpdf.php")) die(implode("<br />", $html));

	$mpdf=new mPDF(
		'c' , 
		$pl, 
		0,     // font size - default 0
		'',    // default font family
		10,    // margin_left
		10,    // margin right
		7,    // margin top
		($options['mpdf_margin_bottom']) ? $options['mpdf_margin_bottom'] : 12,    // margin bottom
		7,     // margin header
		($options['mpdf_margin_footer']) ? $options['mpdf_margin_footer'] : 7      // margin footer
	); 
	
	$mpdf->SetAuthor('Loan Application');
	$mpdf->SetDisplayMode('fullpage');
	$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list
	
	if( isset($options['shrink_tables_to_fit']) ) 
	{
		$mpdf->shrink_tables_to_fit = $options['shrink_tables_to_fit'];
	}
	else 
		$mpdf->shrink_tables_to_fit=1;
	
	foreach($html as $k => $h)
	{
		$mpdf->AddPage();
		
		$mpdf->setFooter('{PAGENO}/{nb}');
		//temporary fix to remove hide page footer
		if(strpos($h, 'setpagefooter value="off"') !== false)
		{
			$mpdf->setFooter('{PAGENO}/{nb}');
		}
		$mpdf->WriteHTML($h);
	}

	$mpdf->Output($destination , $mode);
	return $destination;
}


function dump_excel($data)
{
	set_time_limit(0);
	ini_set('memory_limit','-1');

	require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
	require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Cell/AdvancedValueBinder.php');
	
	$excel = new PHPExcel();
	//$sheet = $excel->getActiveSheet();

	foreach($data as $page=>$d)
	{
		$sheet = $excel->createSheet($page);
		$excel->setActiveSheetIndex($i);
		//$sheet = $excel->getActiveSheet();
		//echo $page;

		foreach($d['header'] as $counter=>$v)
		{
			$col = "a";
			foreach($v as $head)
			{
				$index = $col.$counter;
				$sheet->setCellValue($index, $head);
				$col++;
			}
		}
		
		$counter++;
		foreach($d['entries'] as $r)
		{
			$col = "a";
			foreach($r as $rr)
			{
				$sheet->setCellValue("$col$counter", $rr);
				$col++;
			}
			
			$counter++;
		}

		$sheet->getStyle("A1:AZ1")->getFont()->setBold(true);
	}
	//die();
	
	
	
	//$excel->getActiveSheet()->getStyle("J3:K$counter")->getNumberFormat()->setFormatCode('dd/mm/yyyy');
	//$excel->getActiveSheet()->getStyle("G3:I$counter")->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_CURRENCY_USD_SIMPLE);

	
	$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
	$write_path = "files/Loan Report.xls";
	$writer->save($write_path);
	
	$file = $write_path;
	
	if (file_exists($file)) {
		header('Content-Description: File Transfer');
		header('Content-Type: application/octet-stream');
		header('Content-Disposition: attachment; filename='.basename($file));
		header('Content-Transfer-Encoding: binary');
		header('Expires: 0');
		header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
		header('Pragma: public');
		header('Content-Length: ' . filesize($file));
		ob_clean();
		flush();
		readfile($file);
		exit;
	}
	else
	{
		die("The Loan Report: $file doesn't exist");
	}
}

function array_to_excel($data)
{
	set_time_limit(0);
	ini_set('memory_limit','-1');

	require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
	require_once(BASEPATH.'lib/PHPExcel/PHPExcel/Cell/AdvancedValueBinder.php');
	
	$excel = new PHPExcel();
	//$sheet = $excel->getActiveSheet();

	foreach($data as $key=>$value)
	{
		$excel->setActiveSheetIndex($key);
		$worksheet = $excel->getActiveSheet();
		foreach($value as $k=>$v)
		{
			$worksheet->setCellValue($k, $v);
		}
	}
	
	$writer = PHPExcel_IOFactory::createWriter($excel, 'Excel5');
	$write_path = "files/Loan Report.xls";
	$writer->save($write_path);
	
	$file = $write_path;
	
	if (file_exists($file)) {
		header('Content-Description: File Transfer');
		header('Content-Type: application/octet-stream');
		header('Content-Disposition: attachment; filename='.basename($file));
		header('Content-Transfer-Encoding: binary');
		header('Expires: 0');
		header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
		header('Pragma: public');
		header('Content-Length: ' . filesize($file));
		ob_clean();
		flush();
		readfile($file);
		exit;
	}
	else
	{
		die("The Loan Report: $file doesn't exist");
	}
}