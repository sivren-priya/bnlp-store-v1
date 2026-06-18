<?php

class mlcb_report {
	
	public $parsed_data = '';
	
	function __construct( $base64_pdf = '' )
	{
		if($base64_pdf)
			$this->parse_pdf( $base64_pdf );
	}
	
	function parse_pdf( $base64_pdf )
	{
		load_helper('class.pdf2text');
		$a = new PDF2Text();
		
		// $a->setFilename('report_2.pdf');
		
		$a->setBase64PdfContent( $base64_pdf );
		$a->showprogress = false;
		$a->decodePDF();
		$this->parsed_data = $a->output();
		
		return $this->parsed_data;
	}
	
	function collect_details( $parsed_data = '' )
	{
		$data = array();
		
		if(!$parsed_data) 
			$parsed_data = $this->parsed_data;
		
		if(!$parsed_data) 
		{
			$this->data = $data;
			return $data;
		}
		
		$text = $parsed_data;
		
		//Total outstanding principal amount 
		if (preg_match_all("#for .*ecured Loans\s*[\n|\r](.*)\s*Guarantor / Surety#ismU", $text, $parts)) {
			$data['total_os_principal'] = @implode("", $parts[1]);
		}
		//ID No.
		
		if (preg_match_all("#Total Balance\s*[\n|\r](.*)\s*Reserve Sum#ismU", $text, $parts)) {
			$total_os_principal=0;
			$match = @implode("", $parts[1]);
			$matches = @explode("\n", $match);
			if(array_key_exists(5,$matches)){
				$match=preg_replace('/[^0-9]/', '', $matches[5]);
				if($match!=''){
					$total_os_principal=@substr($match,0,@strlen($match)-2).'.'.@substr($match,-2);
				}
			}
			$data['total_os_principal'] =  $total_os_principal;
		}
		if (preg_match_all("#Loan Application Type\s*[\n|\r](.*)\s*Reserve Sum#ismU", $text, $parts)) {

			$match = @implode("", $parts[1]);
			$matches = @explode("\n", $match);
			$data['id_no'] =  end($matches);
		}
		if (preg_match_all("#Individual Identity Number\s*[\n|\r](.*)\s*Total Outstanding Principal Amount#ismU", $text, $parts)) {
			$match = @implode("", $parts[1]);
			$matches = @explode("\n", $match);
			$data['id_no'] =  end($matches);
		}
		//date time of request
		if (preg_match_all("#Date / Time of Request\s*[\n|\r](.*)\s*Loan Application No.#ismU", $text, $parts)) {
			$data['datetime_request'] = @implode("", $parts[1]);
			$data['datetime_request'] = date('Y-m-d H:i:s', strtotime( $data['datetime_request'] ));
		}
		//No. of loans
		if (preg_match_all("#(LOAN \# .*)[\n|\r]#m", $text, $parts)) {
			$data['no_of_loans'] = @count($parts[1]);
		}

		$this->data = $data;
		//print "<pre>"; print_r($data);die();
		return $data;
	}
	
	function filter_details( $data = array() )
	{
		if(count($data)) $this->data = $data;
		
		$total_os_principal = str_replace( array('$', ','), array('', ''), $this->data['total_os_principal'] );
		
		$b_details = array();
		$b_details['mlcb_last_os_principal'] = $total_os_principal? $total_os_principal: 0;
		$b_details['mlcb_last_datetime_request'] = $this->data['datetime_request']? $this->data['datetime_request']: '';
		$b_details['mlcb_last_no_of_loans'] = $this->data['no_of_loans']? $this->data['no_of_loans']: 0;

		// die("PDF data: last_os_principal: {$b_details['mlcb_last_os_principal']}, mlcb_last_datetime_request: {$b_details['mlcb_last_datetime_request']}, mlcb_last_no_of_loans: {$b_details['mlcb_last_no_of_loans']}");
		
		$this->data = $b_details;
		return $b_details;
	}
	
	function save_to_borrower( $id, $data = array() )
	{
		if(!(is_array($data) && count($data)))
			$data = $this->data;
		
		// $db = load_class('database');
		// $db->update_record('mlcb_applications', $data, "id = '$id'");
		$db = load_class('database');
		$db->update_record('borrowers', $data, "id = '$id'");
	}
	
	function save_to_mlcb( $id, $data = array() )
	{
		//if(!(is_array($data) && count($data)))
		//	$data = $this->data;

		//print "<pre>";print_r($data);die();
		 $db = load_class('database');
		 $db->update_record('mlcb_applications', $data, "id = '$id'");
		
	}
	
}
