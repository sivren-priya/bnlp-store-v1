<?php

class bank_review extends Controller
{
	function __construct()
	{
		parent::Controller();
	}
	
	function index()
	{
		if( isset($_POST['submit']))
		{
			$target_path = "tmp/bankreview.pdf";
	
			if(!move_uploaded_file($_FILES['uploadedfile']['tmp_name'], $target_path)) {
				echo "There was an error uploading the file, please try again!";
			}
			
			redirect(site_url("bank_review/display_entries_page_preview"));
		}
		else
		{
			$books = array('dbs', 'uob', 'pos');
			foreach($books as $b)
			{
				if($this->db->get_first("SELECT COUNT(id) FROM books WHERE Bank = '1' AND name LIKE '%$b%'") > 1)
				{
					$key = $b."_book_dd";
					$sql = "SELECT id, name FROM books WHERE Bank = '1' AND name LIKE '%$b%'";
					$bank_array = $this->db->get_rows($sql);
					$bank_books_dd = "<select name = 'book_id'><option></option>";
					foreach($bank_array as $r)
					{
						$bank_books_dd .= "<option value='{$r['id']}'>{$r['name']}</option>";
					}
					$bank_books_dd .= "</select>";
					$data[$key] = "Book: ".$bank_books_dd;
				}
			}
			//print_r($data);
			$this->load->view('bank_review', $data);
		}
	}
	
	function display_entries()
	{
		$o = $this->load->controller("book");
		$data = $o->pdf_content(32, '2012-01-01', '2012-01-31', $type = "excel");
		unset($data['entries'][0]);
		$data['entries'] = array_values($data['entries']);
		
		$result = $this->pdf2text ('tmp/bankreview.pdf');
		#echo $result."<hr>";

		$var_begin=1;
		$i=0;
		$stack = array();

		//echo(preg_replace('/^(Tj).*(Tf)?/', '-', $result));

		/*$string =  $result;
		$pattern = '/^(Tj).*(Tf)?/';
		$replacement = '${1}1,$3';
		echo preg_replace($pattern, $replacement, $string);
		*/	

		$elements=array();	
		$pieces = explode("Tf", $result);

		foreach ($pieces as $value) {
		   $pieces2 = explode("Tj", $value);
		   $pieces3 = str_replace('(','',$pieces2[0]);
		   $pieces3 = str_replace(')','',$pieces3);
		   
		   
		   array_push($elements,$pieces3);
		}



		$i=0;
		//include_once('class.ManageIncident.php');
		//$initi= new ManageIncident();
		$SOLD=$elements[26];
		for($i=23;$i<=190;$i++){


			$pattern = '/\d{2} (jan|feb|mar|apr|may|jun|jul|aug|sep|oct|nov|dec)/i' ;
			$pattern2 = '/(Co. Reg)/i' ;
	
			preg_match($pattern, $elements[$i], $matches, PREG_OFFSET_CAPTURE); if(sizeof($matches)<1){$i=$i+1; }
			preg_match($pattern, $elements[$i], $matches, PREG_OFFSET_CAPTURE); if(sizeof($matches)<1){$i=$i+1; }
			preg_match($pattern, $elements[$i], $matches, PREG_OFFSET_CAPTURE); if(sizeof($matches)<1){$i=$i+1; }
			preg_match($pattern, $elements[$i], $matches, PREG_OFFSET_CAPTURE); if(sizeof($matches)<1){$i=$i+1; }
			preg_match($pattern2, $elements[$i], $matches, PREG_OFFSET_CAPTURE); if(!(sizeof($matches)<1)){
			$i=$i+17;
			 }

	
			$DATE		=	$elements[$i];		$i++;
			$WITHDRAWAL	=	$elements[$i];		$i++;
			$DETAILS	=	$elements[$i];		$i++;
			$BALANCE	=	$elements[$i];		//$i++;
			$DEPOSIT	= "";
	
	
			 $DETAILS = str_replace(',','',$DETAILS);
			 $BALANCE = str_replace(',','',$BALANCE);
			 $SOLD = str_replace(',','',$SOLD);
			$derection=$BALANCE-$SOLD;
			if($derection>=0){
				$DEPOSIT=$WITHDRAWAL;
				$WITHDRAWAL=0;
			}	
			//echo $DATE.' - '.$WITHDRAWAL.' - '.$DEPOSIT.' - '.$DETAILS.' - '.$BALANCE.'<br>';
			$data['pdf_entries'][] = array(
				'date' => $DATE, 
				'payment' => $WITHDRAWAL, 
				'receipt' => $DEPOSIT, 
				'details' => $DETAILS, 
				'balance' => $BALANCE, 
			);
		 	//	echo $i."- ".$elements[$i];
			//echo "<br>";
			//$ok=$initi->regesterIncident($DATE,$DETAILS,$WITHDRAWAL,$DEPOSIT,$BALANCE);
	
			$SOLD=$BALANCE;
		}
		$data['pdf_entries'] = array_reverse($data['pdf_entries']);
		$this->load->view("bank_compare", $data);
	}
	
	function display_entries_page_preview()
	{
		require_once APPPATH.'lib/dbs_reader/PDFreader.class.php';
		
		$P = new PDFreader();
		$P->open("tmp/bankreview.pdf");
		$elementstock =array();
		$elements=array();
		$elementstock=$P->readText();

		//Cleaning the file data
		for($i=42;$i<sizeof($elementstock)-10;$i++){
			$pattern2 = '/(S\$)/i' ;
			$Date		=	$elementstock[$i];		$i++ ;
			$Code		=	$elementstock[$i];		$i++;
	
			preg_match($pattern2, $elementstock[$i], $matches, PREG_OFFSET_CAPTURE); 
			if(!(sizeof($matches)<1)){	
				$Reference	="";
				$Deposit	= 	$elementstock[$i];
			 }else{
	
				$Reference	=	$elementstock[$i];		$i++;
				$Deposit	= 	$elementstock[$i];		//$i++;
			}
	
			array_push($elements,$Date,$Code,$Reference,"",$Deposit);
		}

		$search = array("$", ",", "S");
		$replace = array("", "", "");
		for($i=0;$i<sizeof($elements);$i++){
			$Date		=	$elements[$i];		$i++ ;
			$Code		=	$elements[$i];		$i++;
			$Reference	=	$elements[$i];		$i++;
			$Withdrawal	= 	$elements[$i];		$i++;
			$Deposit	=	$elements[$i];		
			$Deposit = str_replace($search,$replace,$Deposit);
			$Withdrawal = str_replace($search,$replace,$Withdrawal);
			
			$data['pdf_entries'][] = array(
				'date' => date("d-m-Y", strtotime($Date)),
				'details' => $Code." - ".$Reference, 
				'payment' => $Withdrawal, 
				'receipt' => $Deposit, 
				'balance' => '', 
			);

		}
		$data['pdf_entries'] = array_reverse($data['pdf_entries']);
		foreach($data['pdf_entries'] as $v)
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
		
		$dbs_book_id = $this->db->get_first("SELECT id FROM books WHERE name LIKE '%dbs%' LIMIT 1");
		$o = $this->load->controller("book");
		$data = $o->pdf_content($dbs_book_id, $opening_date, $closing_date, $type = "excel");
		$title = "Bank review for DBS Book from ".showdate($opening_date, get_option('date_display_format' , '%d-%b-%Y'))." to ".showdate($closing_date, get_option('date_display_format' , '%d-%b-%Y'))."";
		unset($data['entries'][count($data['entries'])-1]);
		unset($data['entries'][count($data['entries'])-1]);
		unset($data['entries'][0]);
		$data['entries'] = array_values($data['entries']);
		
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
		ksort($system_entries);
		ksort($bank_entries);
		
		$this->load->view("bank_compare", array('bank_entries' => $bank_entries, 'system_entries' => $system_entries, 'title' => $title));
	}
	
	function formatDate($myDate)
	{
		$fomatedDate="";
		$theDate1=explode(" ",$myDate);
		$theDate2=explode("/",$theDate1[0]);
	
		#2012-10-11 15:19:39
		$fomatedDate = $theDate2[2].'-'.$theDate2[1].'-'.$theDate2[0]." ".$theDate1[1];
		$fomatedDate=str_replace('"','',$fomatedDate) ;

		return $fomatedDate;
	}

	function formatLine($line)
	{

		#replace the ," to ;" specificly for the id

		$line=str_replace(';','',$line) ;
		$line=str_replace('","','";"',$line) ;
		$newLine=str_replace('"','',$line) ;
		return $newLine;
	}
	
	function decodeAsciiHex($input) {
		$output = "";

		$isOdd = true;
		$isComment = false;

		for($i = 0, $codeHigh = -1; $i < strlen($input) && $input[$i] != '>'; $i++) {
		    $c = $input[$i];

		    if($isComment) {
		        if ($c == '\r' || $c == '\n')
		            $isComment = false;
		        continue;
		    }

		    switch($c) {
		        case '\0': case '\t': case '\r': case '\f': case '\n': case ' ': break;
		        case '%': 
		            $isComment = true;
		        break;

		        default:
		            $code = hexdec($c);
		            if($code === 0 && $c != '0')
		                return "";

		            if($isOdd)
		                $codeHigh = $code;
		            else
		                $output .= chr($codeHigh * 16 + $code);

		            $isOdd = !$isOdd;
		        break;
		    }
		}

		if($input[$i] != '>')
		    return "";

		if($isOdd)
		    $output .= chr($codeHigh * 16);

		return $output;
	}
	function decodeAscii85($input) {
		$output = "";

		$isComment = false;
		$ords = array();
		
		for($i = 0, $state = 0; $i < strlen($input) && $input[$i] != '~'; $i++) {
		    $c = $input[$i];

		    if($isComment) {
		        if ($c == '\r' || $c == '\n')
		            $isComment = false;
		        continue;
		    }

		    if ($c == '\0' || $c == '\t' || $c == '\r' || $c == '\f' || $c == '\n' || $c == ' ')
		        continue;
		    if ($c == '%') {
		        $isComment = true;
		        continue;
		    }
		    if ($c == 'z' && $state === 0) {
		        $output .= str_repeat(chr(0), 4);
		        continue;
		    }
		    if ($c < '!' || $c > 'u')
		        return "";

		    $code = ord($input[$i]) & 0xff;
		    $ords[$state++] = $code - ord('!');

		    if ($state == 5) {
		        $state = 0;
		        for ($sum = 0, $j = 0; $j < 5; $j++)
		            $sum = $sum * 85 + $ords[$j];
		        for ($j = 3; $j >= 0; $j--)
		            $output .= chr($sum >> ($j * 8));
		    }
		}
		if ($state === 1)
		    return "";
		elseif ($state > 1) {
		    for ($i = 0, $sum = 0; $i < $state; $i++)
		        $sum += ($ords[$i] + ($i == $state - 1)) * pow(85, 4 - $i);
		    for ($i = 0; $i < $state - 1; $i++)
		        $ouput .= chr($sum >> ((3 - $i) * 8));
		}

		return $output;
	}
	function decodeFlate($input) {
		return @gzuncompress($input);
	}

	function getObjectOptions($object) {
		$options = array();
		if (preg_match("#<<(.*)>>#ismU", $object, $options)) {
		    $options = explode("/", $options[1]);
		    @array_shift($options);

		    $o = array();
		    for ($j = 0; $j < @count($options); $j++) {
		        $options[$j] = preg_replace("#\s+#", " ", trim($options[$j]));
		        if (strpos($options[$j], " ") !== false) {
		            $parts = explode(" ", $options[$j]);
		            $o[$parts[0]] = $parts[1];
		        } else
		            $o[$options[$j]] = true;
		    }
		    $options = $o;
		    unset($o);
		}

		return $options;
	}
	function getDecodedStream($stream, $options) {
		$data = "";
		if (empty($options["Filter"]))
		    $data = $stream;
		else {
		    $length = !empty($options["Length"]) ? $options["Length"] : strlen($stream);
		    $_stream = substr($stream, 0, $length);

		    foreach ($options as $key => $value) {
		        if ($key == "ASCIIHexDecode")
		            $_stream = $this->decodeAsciiHex($_stream);
		        if ($key == "ASCII85Decode")
		            $_stream = $this->decodeAscii85($_stream);
		        if ($key == "FlateDecode")
		            $_stream = $this->decodeFlate($_stream);
		    }
		    $data = $_stream;
		}
		return $data;
	}
	function getDirtyTexts(&$texts, $textContainers) {
		for ($j = 0; $j < count($textContainers); $j++) {
		    if (preg_match_all("#\[(.*)\]\s*TJ#ismU", $textContainers[$j], $parts))
		        $texts = array_merge($texts, @$parts[1]);
		    elseif(preg_match_all("#Td\s*(\(.*\))\s*Tj#ismU", $textContainers[$j], $parts))
		        $texts = array_merge($texts, @$parts[1]);
		}
	}
	function getCharTransformations(&$transformations, $stream) {
		preg_match_all("#([0-9]+)\s+beginbfchar(.*)endbfchar#ismU", $stream, $chars, PREG_SET_ORDER);
		preg_match_all("#([0-9]+)\s+beginbfrange(.*)endbfrange#ismU", $stream, $ranges, PREG_SET_ORDER);

		for ($j = 0; $j < count($chars); $j++) {
		    $count = $chars[$j][1];
		    $current = explode("\n", trim($chars[$j][2]));
		    for ($k = 0; $k < $count && $k < count($current); $k++) {
		        if (preg_match("#<([0-9a-f]{2,4})>\s+<([0-9a-f]{4,512})>#is", trim($current[$k]), $map))
		            $transformations[str_pad($map[1], 4, "0")] = $map[2];
		    }
		}
		for ($j = 0; $j < count($ranges); $j++) {
		    $count = $ranges[$j][1];
		    $current = explode("\n", trim($ranges[$j][2]));
		    for ($k = 0; $k < $count && $k < count($current); $k++) {
		        if (preg_match("#<([0-9a-f]{4})>\s+<([0-9a-f]{4})>\s+<([0-9a-f]{4})>#is", trim($current[$k]), $map)) {
		            $from = hexdec($map[1]);
		            $to = hexdec($map[2]);
		            $_from = hexdec($map[3]);

		            for ($m = $from, $n = 0; $m <= $to; $m++, $n++)
		                $transformations[sprintf("%04X", $m)] = sprintf("%04X", $_from + $n);
		        } elseif (preg_match("#<([0-9a-f]{4})>\s+<([0-9a-f]{4})>\s+\[(.*)\]#ismU", trim($current[$k]), $map)) {
		            $from = hexdec($map[1]);
		            $to = hexdec($map[2]);
		            $parts = preg_split("#\s+#", trim($map[3]));
		            
		            for ($m = $from, $n = 0; $m <= $to && $n < count($parts); $m++, $n++)
		                $transformations[sprintf("%04X", $m)] = sprintf("%04X", hexdec($parts[$n]));
		        }
		    }
		}
	}
	function getTextUsingTransformations($texts, $transformations) {
		$document = "";
		for ($i = 0; $i < count($texts); $i++) {
		    $isHex = false;
		    $isPlain = false;

		    $hex = "";
		    $plain = "";
		    for ($j = 0; $j < strlen($texts[$i]); $j++) {
		        $c = $texts[$i][$j];
		        switch($c) {
		            case "<":
		                $hex = "";
		                $isHex = true;
		            break;
		            case ">":
		                $hexs = str_split($hex, 4);
		                for ($k = 0; $k < count($hexs); $k++) {
		                    $chex = str_pad($hexs[$k], 4, "0");
		                    if (isset($transformations[$chex]))
		                        $chex = $transformations[$chex];
		                    $document .= html_entity_decode("&#x".$chex.";");
		                }
		                $isHex = false;
		            break;
		            case "(":
		                $plain = "";
		                $isPlain = true;
		            break;
		            case ")":
		                $document .= $plain;
		                $isPlain = false;
		            break;
		            case "\\":
		                $c2 = $texts[$i][$j + 1];
		                if (in_array($c2, array("\\", "(", ")"))) $plain .= $c2;
		                elseif ($c2 == "n") $plain .= '\n';
		                elseif ($c2 == "r") $plain .= '\r';
		                elseif ($c2 == "t") $plain .= '\t';
		                elseif ($c2 == "b") $plain .= '\b';
		                elseif ($c2 == "f") $plain .= '\f';
		                elseif ($c2 >= '0' && $c2 <= '9') {
		                    $oct = preg_replace("#[^0-9]#", "", substr($texts[$i], $j + 1, 3));
		                    $j += strlen($oct) - 1;
		                    $plain .= html_entity_decode("&#".octdec($oct).";");
		                }
		                $j++;
		            break;

		            default:
		                if ($isHex)
		                    $hex .= $c;
		                if ($isPlain)
		                    $plain .= $c;
		            break;
		        }
		    }
		    $document .= "\n";
		}

		return $document;
	}

	function pdf2text($filename) {
		$infile = @file_get_contents($filename, FILE_BINARY);

		if (empty($infile))
		    die("file empty - $filename");
	
		$transformations = array();
		$texts = array();
	

		preg_match_all("#obj(.*)endobj#ismU", $infile, $objects);
		$objects = @$objects[1];
		$ret = '';
		for ($i = 0; $i < count($objects); $i++) {
		
		    $currentObject = $objects[$i];

		    if (preg_match("#stream(.*)endstream#ismU", $currentObject, $stream)) {
		        $stream = ltrim($stream[1]);
		        $options = $this->getObjectOptions($currentObject);
			
		        if (!(empty($options["Length1"]) && empty($options["Type"]) && empty($options["Subtype"])))
		            continue;

		        $data = $this->getDecodedStream($stream, $options); 
				$ret .=  $data;	//show all data
		        if (strlen($data)) {
		            if (preg_match_all("#BT(.*)ET#ismU", $data, $textContainers)) {
		                $textContainers = @$textContainers[1];
					
		                $this->getDirtyTexts($texts, $textContainers);
		            } else
		                $this->getCharTransformations($transformations, $data);
		        }
		    }
		}
	return $ret;
	   // return getTextUsingTransformations($texts, $transformations);
	}

	function cleanContent($content){
		foreach ($content as $line_num => $line) {
		
			}
		}
}
