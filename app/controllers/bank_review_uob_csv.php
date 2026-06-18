<?php

class bank_review_uob_csv extends Controller
{
	function __construct()
	{
		parent::Controller();
	}
	
	function index()
	{
		if( isset($_POST['submit']))
		{
			$target_path = "tmp/bankreviewuob.csv";
	
			if(!move_uploaded_file($_FILES['uploadedfile']['tmp_name'], $target_path)) {
				echo "There was an error uploading the file, please try again!";
			}
			$book_id = P('book_id');
			redirect(site_url("bank_review_uob_csv/display_entries/$book_id"));
		}
		else
		{
			redirect(site_url("bank_review"));
		}
	}
	
	function display_entries($book_id = '')
	{
		set_time_limit(0);
		ini_set('memory_limit','256M');
		
		load_class('parsecsv' , false);
		$csv = new parsecsv();
		$csv->heading = false;
		$csv->parse("tmp/bankreviewuob.csv");
		
		//for ($row = count($csv->data)-1; $row >= 10 ; $row--) 
		//for ($row = 10; $row <= count($csv->data)-1; $row++) 
		for ($row = 4; $row <= count($csv->data)-8; $row++) 
		{
			$pdf_entries[] = array(
				'date' => date('d-m-Y', strtotime(iso_date($csv->data[$row][2], '%d-%B-%y'))), 
				'details' => $csv->data[$row][1], 
				'payment' => str_replace(",", "", $csv->data[$row][18]), 
				'receipt' => str_replace(",", "", $csv->data[$row][17]), 
				//'balance' => $csv->data[$row][4], 
			);

		}
			
		//define date cathers in index and get opening/closing dates
		foreach($pdf_entries as $v)
		{
			$date_array = explode("-", $v['date']);

			$date_catcher = $date_array[2].$date_array[1].$date_array[0].".".(($v['receipt']+$v['payment'])*100);
			if(!$opening_date)
			{
				$opening_date = $date_array[2]."-".$date_array[1]."-".$date_array[0];
			}
			$bank_entries[$date_catcher][] = $v;
			
			$bank_date_counts[$date_catcher]++;
			$date_counts[$date_catcher] = 0;
		}

		$closing_date = $date_array[2]."-".$date_array[1]."-".$date_array[0];
		
		if(!$book_id)
		{
			$book_id = $this->db->get_first("SELECT id FROM books WHERE name LIKE '%uob%' LIMIT 1");
		}
		$book_name = $this->db->get_first("SELECT name FROM books WHERE id = '$book_id'");
		$o = $this->load->controller("book");
		$data = $o->pdf_content($book_id, $opening_date, $closing_date, $type = "excel");
			
		
		$title = "Bank review for $book_name from ".showdate($opening_date, get_option('date_display_format' , '%d-%b-%Y'))." to ".showdate($closing_date, get_option('date_display_format' , '%d-%b-%Y'))."";
		//unset the first and the last 2 rows
		unset($data['entries'][count($data['entries'])-1]);
		unset($data['entries'][count($data['entries'])-1]);
		unset($data['entries'][0]);
		$data['entries'] = array_values($data['entries']);
		
		//define date catchers for system entries
		foreach($data['entries'] as $v)
		{
			$date_array = explode("-", $v['date']);
			$date_catcher = $date_array[2].$date_array[1].$date_array[0].".".(($v['receipt']+$v['payment'])*100);
			$system_entries[$date_catcher][] = $v;
			
			$system_date_counts[$date_catcher]++;
			$date_counts[$date_catcher] = 0;
		}
		foreach($date_counts as $k=>$v)
		{
			$date_counts[$k] = max($system_date_counts[$k], $bank_date_counts[$k]);
			
			for($i = 0; $i < $date_counts[$k] - $bank_date_counts[$k]; $i++)
				$bank_entries[$k][] = null;
			for($i = 0; $i < $date_counts[$k] - $system_date_counts[$k]; $i++)
				$system_entries[$k][] = null;
		}
		ksort($system_entries, SORT_STRING);
		ksort($bank_entries, SORT_STRING);
		

		$this->load->view("bank_compare", array('bank_entries' => $bank_entries, 'system_entries' => $system_entries, 'title' => $title));
	}
}
