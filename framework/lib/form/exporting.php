<?php
/**
	* Viraat Form Framework
	* Mixer Class : Exporting
	* Handles : Exporting data to :
	* 1. CSV - Comma Separated Values
	* 2. TSV - Tab Separated Values
	* 3. Excel - Excel (currently same as tsv)
	* 4. HTML - HTML
	* 5. XML
	* 6. PDF - using fpdf from www.fpdf.org
*/

class exporting
{
	function process_export_data()
	{
		$rset2 = array();
		
		$export_fields = isset($this->export_fields) ? $this->export_fields : $this->get_all_view_fields();
		
		foreach($this->rset as $row) 
		{
			$new_row = array();
			
			foreach($export_fields as $name => $prop)
			{
				if(is_int($name))
				{
					$name = $prop;
				}
				$new_row[$name] = $row[$name];
			}
			
			$rset2[] = $new_row;
		}
		
		return $rset2;
	}
	/**
		Get label for printing
	*/
	function get_export_field_labels()
	{
		//If export fields separate array then prepare the labels
		if(isset($this->export_fields))
		{
			$labels = array();
			foreach($this->export_fields as $name)
			{
				$labels[] = ucwords(implode(' ',explode('_' , $name)));
			}
			return $labels;
		}
		
		return  $this->get_view_field_labels();
	}
	
	/**
		Method to export data
		Takes $mode as input which is either search or view or ?
		Takes format as GET data
		1. CSV
		2. TSV or Excel
		3. XML
	*/
	function export($mode = 'view') 
	{
		$this->check_permission(__METHOD__);
		
		/*
			Exports are method specific , whether called from search page or view page or etc.
			$mode = 'view' or 'search' or 'quick_search'
		*/
		$entries = P('entries');
		
		//Parems like paging come from get
		$params = $_GET;
		
		//First prepare the query
		switch($entries)
		{
			case 'visible' : 
				//for visible , or default do not set anything
				break;
			
			case 'all' :
				//All in current criteria
				$params['limit'] = -1;
				//lift the limit checking
				$this->set_config('no_row_limit' , true);
				break;
		}
		
		$query = $this->prepare_query($mode , $params);
		
		//No prepare the export pre context 
		$valid_formats = array(
			'csv' , 
			'tsv', 
			'excel' , 
			'html' , 
			'xml' , 
			'pdf'
		);
		
		//Process them for export
		$format = P('format');
		
		if(!in_array($format , $valid_formats))
		{
			flash_message('error' , 'Not a valid export format');
			goback();
		}
		
		$export_file = $tmp = HOMEPATH.'/tmp/export-'.time().'-'.rand(0,100);
		
		if(!($result = $this->db->query($query)))
		{
			$this->load_db_error();
			goback();
		}
		
		$export_fields = isset($this->export_fields) ? $this->export_fields : $this->get_all_view_fields();
		
		/*
			CSV - Comma Separated Values - opens in excel
		*/
		if($format == 'csv') 
		{
			$filename = 'export.csv';
			$glue = ',' ;
			$fp = fopen($tmp , 'w+');
			
			//unable to open file for writing, check directory permissions
			if($fp == false)
			{	
				flash_message('error' , "Failed to create $tmp.  Please check folder permissions.");
				goback();
			}
			
			#Print the heading
			$data = implode($glue , $this->get_export_field_labels())."\n";
			fwrite($fp , $data);
			
			while ($r = mysqli_fetch_assoc($result)) 
			{
				$row = array();
				foreach($export_fields as $name => $prop)
				{
					//Replace in field tabs
					$val = str_replace('"' , '""' , $r[$name]);
					$row[] = '"' . $val . '"';
				}
				
				$data = implode(',' , $row) . "\n";
				fwrite($fp , $data);
			}
			
			fclose($fp);
		}
		
		/*
			TSV - Tab separated values , opens in excel
		*/
		else if($format == 'tsv') 
		{
			$glue = "\t";
			$filename = 'export.tsv';
			
			$fp = fopen($tmp , 'w+');
			
			if($fp == false)
			{	
				flash_message('error' , "Failed to create $tmp .  You may want to check folder permissions.");
				goback();
			}
			
			#Print the heading
			$data = implode($glue , $this->get_export_field_labels())."\n";
			fwrite($fp , $data);
			
			while ($r = mysqli_fetch_assoc($result)) 
			{
				$row = array();
				foreach($export_fields as $name => $prop)
				{
					//Replace in field tabs
					$val = str_replace("\t" , "\\t" , $r[$name] );
					$row[] = '"' . $val . '"';
				}
				
				$data = implode("\t" , $row) . "\n";
				fwrite($fp , $data);
			}
			
			fclose($fp , $data);
		}
		
		/*
			HTML Export - create table
		*/
		else if($format == 'html')
		{
			$filename = 'export.html';
			
			if(!($fp = fopen($tmp , 'w+')))
			{
				die("Failed to write data to $tmp . You may want to check folder permissions.");
			}
			
			//Styling for html
			$html = "<html>
					<style>
					* {
						font-family:Verdana;
						font-size:11px;
					}
					table {
						background:#ccc;
					}
					td {
						background:#fff;
					}
					</style>
					<body>";
        	
        	$html .= '<table>';
			
			#Print the heading
			$html .= '<tr><td>' . implode('</td><td>' , $this->get_export_field_labels()) . '</td></tr>';
			
			fwrite($fp , $html);
			
			while ($r = mysqli_fetch_assoc($result)) 
			{
				
				$html = '<tr>';
				foreach($export_fields as $name => $prop)
				{
					$html .= "<td>" . htmlspecialchars( $r[$name] ) . "</td>\n";
				}
				$html .= '</tr>';
				fwrite($fp , $html);
			}
			
			$html = "</table>\n";
			fwrite($fp , $html);
			
			fclose($fp);
		}
		
		else if($format == 'xml')
		{
			$filename = 'export.xml';
			
			if(!($fp = fopen($tmp , 'w+')))
			{
				die("Failed to write data to $tmp . You may want to check folder permissions.");
			}
			
			$data = "<?xml version=\"1.0\" encoding='UTF-8'?>\n";
			$data .= "<!--Root Element DataSet Starting Here-->\n";
        	$data .= "<dataset>\n";
			
			fwrite($fp , $data);
			
			while ($r = mysqli_fetch_assoc($result)) 
			{
				$data = "\t<{$this->table}>\n";
					
				foreach($export_fields as $name => $prop)
				{
					$value = $r[$name];
					
					if( htmlspecialchars($value) != $value)
					{
						$data .= "\t\t<$name><![CDATA[$value]]></$name>\n";
					}
					else
					{
						$data .= "\t\t<$name>$value</$name>\n";
					}
					
				}
				$data .= "\t</{$this->table}>\n";
				
				fwrite($fp , $data);
			}
			
			$data .= "</dataset>\n";
			fwrite($fp , $data);
			
			fclose($fp);
		}
		
		/*
			Excel format
			Use PHPExcel
		*/
		else if( $format == 'excel' )
		{
			$filename = 'export.xls';
			
			require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
			
			$als = array('');
			
			for($i = 0 ; $i < 26 ; $i++)
			{
				$als[] = chr(ord('A') + $i);
			}
			
			$excel = new PHPExcel();
			
			/*
			$objPHPExcel->getProperties()->setCreator("Omikron Technologies");
			$objPHPExcel->getProperties()->setLastModifiedBy("Omikron Technologies");
			$objPHPExcel->getProperties()->setTitle("Export File");
			$objPHPExcel->getProperties()->setSubject("Export File");
			$objPHPExcel->getProperties()->setDescription("Export File");
			*/
			
			$sheet = $excel->getActiveSheet();
			
			//Write the headings
			$labels = $this->get_export_field_labels();
			foreach($labels as $c => $label)
			{
				$cell = $als[$c/26].chr(ord('A') + $c%26) . '1';
				$sheet->setCellValue( $cell , $label);
			}
			
			//Color the header
			//Font color
			$excel->getActiveSheet()->getStyle('A1:AZ1')->getFont()->setBold(true);
			$excel->getActiveSheet()->getStyle('A1:AZ1')->getFont()->getColor()->setARGB('FF466B9E');
			
			//Background color
			$excel->getActiveSheet()->getStyle('A1:AZ1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setARGB('FFD5E9FF');
			
			//Freeze the toprow
			$excel->getActiveSheet()->freezePane('A2');
			
			//Print the Data
			//foreach($rset as $c => $row) 
			
			$c = 0;
			while($r = mysqli_fetch_assoc($result))
			{
				/*
					Note -  reform the row with the head_sort sequence - since the process_view_data if overridden may have added
					extra fields
				*/
				$d = 0;
				foreach($export_fields as $name => $prop)
				{
					$val = $r[$name];
					
					$cell = $als[$d/26] . chr(ord('A') + $d%26) . ($c+2);
					
					$sheet->setCellValue( $cell , $val);
					
					$d++;
				}
				$c++;
			}
			
			$objWriter = PHPExcel_IOFactory::createWriter($excel , 'Excel5');
			$objWriter->save($tmp);
		}
		
		/*
			PDF Export - uses fpdf + scripts from www.fpdf.org
		*/
		else if($format == 'pdf')
		{
			$filename = 'export.pdf';
			
			require_once(BASEPATH.'lib/tcpdf/tcpdf.php');
			
			// create new PDF document
			$pdf = new TCPDF(PDF_PAGE_ORIENTATION , PDF_UNIT , PDF_PAGE_FORMAT , true , 'UTF-8' , false);
			
			// set document information
			$pdf->SetCreator(get_option('application_title'));
			
			$pdf->SetTitle('Data Export');
			$pdf->SetAuthor( get_option('application_title') );
	
			$pdf->SetSubject('Export to PDF');
			$pdf->SetKeywords('Data Export, PDF , Omikron Technologies');
			
			// set default header data
			//$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 048', PDF_HEADER_STRING);
			
			// set header and footer fonts
			//$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
			//$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
			
			// remove default header/footer
			$pdf->setPrintHeader(false);
			$pdf->setPrintFooter(false);
			
			// set default monospaced font
			$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
			
			//set margins
			$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
			
			//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
			//$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
			
			//set auto page breaks
			$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
			
			//set image scale factor
			$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
			
			//set some language-dependent strings
			$pdf->setLanguageArray($l);
			
			// ---------------------------------------------------------
			
			// set font
			$pdf->SetFont('helvetica', 'B', 10);
			
			// add a page
			$pdf->AddPage();
			
			$pdf->Write(0 , 'Data Export' , '' , 0 , 'L' , true , 0 , false , false , 0);
			
			$pdf->SetFont('helvetica', '', 8);
			
			
			//Prepare the html 
			$html = '<table border="1" cellpadding="2">';
			
			#Print the heading
			$html .= '<tr><td><b>' . implode('</b></td><td><b>' , $this->get_export_field_labels()) . '</b></td></tr>';
			
			while($r = mysqli_fetch_assoc($result))
			{
				$html .= '<tr>';
				
				foreach($r as $field => $value)
				{
					$html .= "<td>$value</td>\n";
				}
				
				$html .= '</tr>';
			}
			$html .= "</table>\n";
			
			$pdf->writeHTML($html , true, false, false, false, '');
			
			//Save pdf to file
			$pdf->Output($tmp , 'F');
		}
		
		//Now check for compression
		$compression = P('compression');
		$compress_formats = array('zip' => 'zip' , 'gz' => 'gz' , 'rar' => 'rar' , 'bzip' => 'bzip');
		if($compression != 'none')
		{
			/*
				Compress the export file
			*/
			
			$this->load->helper('archive');
			$func = $compression.'_compress';
			$new_file = $export_file.'.'.$compress_formats[$compression];
			
			$func($export_file , $new_file , $filename);
			
			$tmp = $new_file;
			$filename = pathinfo($new_file , PATHINFO_BASENAME);
		}
		
		$this->load->helper('download');
		
		#Send for download
		download_file($tmp , $filename);
	}
	
	function _print($mode)
	{
		//$this->check_permission(__METHOD__);
		
		//Get the values
		$this->get_value_set($mode);
		//Process them for export
		$rset = $this->process_export_data();
		//die(var_dump($rset));
		//Styling for html
		$html = "<html>
				<style media=\"all\">
				* {
					font-family:Verdana;
					font-size:11px;
				}
				table {
					background:#ccc;
					
					border-left: 1px solid #ccc;
					border-top: 1px solid #ccc;
					
					border-spacing:0;
					border-collapse: collapse; 
				}
				td {
					background:#fff;
					
					border-right: 1px solid #ccc;
					border-bottom: 1px solid #ccc;
					padding: 2px 5px;
				}
				</style>
				<body>";
	
		
		$html .= '<table>';
		
		#Print the heading
		$html .= '<tr><td>' . implode('</td><td>' , $this->get_view_field_labels()) . '</td></tr>';
		
		foreach($rset as $row)
		{
			$html .= '<tr>';
			foreach($row as $field => $value)
			{
				$html .= "<td>".htmlspecialchars($value)."</td>\n";
			}
			$html .= '</tr>';
		}
		$html .= "</table>\n";
			
		echo $html;
		echo "<script>window.print()</script>";
	}
}
//End of exporting.php
