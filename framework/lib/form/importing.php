<?php
/**
	@class importing
	
	@details
	Viraat Form Framework
	Author : Prasshhant Pugalia
	Url : http://www.omikrosys.com/
	Email : info@omikron.in
	
	This can even lookup into lookup tables and make entries if not present , hence higher level of enterpriseness
	
*/

class importing
{
	/**
		@brief
		Public method for import interface
		
		@details
		
		Import method
		1. Map fields
		2. Insert data into the database
	*/
	function import()
	{
		//Initliase the input fields
		$this->init_input_fields();
		
		//If import form submitted then start the mapping process
		if(P('submit') == 'Submit')
		{
			//Save the imported file first of all
			$this->_save_import_file();
			
			//If a map has already been provided then start import process directly
			if(P('omit_map') == 1)
			{
				if(P('map_id') > 0)
				{
					$map_id = P('map_id');
					$map = $this->db->get_first("SELECT map FROM vt_import_maps WHERE id='$map_id' ");
					$map = unserialize($map);
					$this->_import_data($map);
				}
				else
				{
					flash_message('error' , 'No Map selected');
					goback();
				}
			}
			
			//present the mapping page
			$this->_map_fields();
		}
		
		//If map form submitted then start the import process
		else if(P('submit') == 'Import')
		{
			$this->_import_data($_POST);
		}
		
		return true;
	}
	
	/**
		@brief
		Method to insert the import data into the database
		
		@details
		This will open the import file , read all data and insert in database
	*/
	function _import_data($params)
	{
		$this->_lookup_log = array();
	
		$input_format = P('input_format');
		$ignore_header = P('ignore_header');
		
		$path = 'tmp/import';
		
		load_class('Parsecsv' , false);
		$csv = new parsecsv();
		$csv->heading = false;
		
		//$csv->encoding('UTF-16', 'UTF-8');
		if($input_format == 'auto')
		{
			if(!$csv->auto($path))
			{
				flash_message('error' , 'Autodetection of import file format has failed. Please specify another format');
				goback();
			}
		}
		else
		{
			if($input_format == 'other')
			{
				$csv->delimiter = $delimiter = P('delimiter');
				$enclosure = P('enclosure');
			}
			
			else if( stristr($input_format , 'excel') )
			{
				/*
					If excel file then convert to csv
				*/
				/*
				$excel_readers = array('excel' => 'Excel5' , 'excel2003' => 'Excel2003XML' , 'excel2007' => 'Excel2007');
				
				require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
				
				$reader = PHPExcel_IOFactory::createReader($excel_readers[$input_format]);
				$reader->setReadDataOnly(true);
				
				$excel = $reader->load($path);
				
				$writer = PHPExcel_IOFactory::createWriter($excel, 'CSV');
				$writer->save($path);
				*/
				$csv->delimiter = ',';
				$enclosure = '"';
				
			}
			
			else
			{
				$delimiters = array('csv' => ',' , 'tsv' => "\t" , 'psv' => '|');
				$delimiter = $delimiters[$input_format];
				$enclosure = '"';
			}
			
			$csv->parse($path);
		}
		//CSV fields now read
		//Remove first row if ignore header is true
		if($ignore_header == 'yes')
		{
			array_shift($csv->data);
		}
		
		//Map specific data
		$field_map = $params['field_map'];
		$date_input_format = $params['date_input_format'];
		
		$input_fields = $this->get_input_fields();

		//Check for multiple selection of a field
		$counts = array();
		foreach($field_map as $f)
		{
			$counts[$f] += 1;
			if($counts[$f] > 1 and $f != '*')
			{
				die("Field $f has been selected twice. Go back and try again");
			}
		}
		
		$data_set = array();
		
		$rows= 0;
		//Read the Delimited File
		foreach($csv->data as $k => $data)
		{
			//$num = count($data);
			$r = array();
			foreach($data as $c => $field)
			{
				if( strlen($field_map[$c]) > 0)
				{
					$f = $field_map[$c];
					if($f != '*')
					{
						$type = $this->get_input_control_property($f , 'type');
						$nature = $this->get_input_control_property($f , 'nature');
						
						$r[$f] = $field;
						
						//Process the data as per types
						$r[$f] = ($type == 'date') ? iso_date($r[$f] , $date_input_format) : $r[$f];
						
						//Lookup Table , advanced thing , eh!!!
						$r[$f] = ($nature == 'lookup') ? $this->_lookup_value($f , $r[$f]) : $r[$f];
					}
				}
			}
			
			$data_set[] = $r;
			$rows++;
		}
		
		/*
			How many lookup entries were created , highlight them
		*/
		foreach($this->_lookup_log as $f => $info)
		{
			flash_message('info' , "For field $f , {$info['count']} entries created in masters");
		}
		
		//Add this data set to class variable
		$this->import_data_set =& $data_set;
		
		//Now call the pre import processor
		$this->pre_import();
		
		// Make sure there is data to insert
		if( count($data_set) )
		{
			/*
				All data is ready in array
				Finally insert data
			*/
			if( $this->db->insert_multiple($this->table , $data_set) )
			{
				//Import complete
				
				//Call the post import handler
				$this->post_import();
				
				$c = count($data_set);
				flash_message("$c rows were imported.");	
			}
			
			//Some problem!!
			else
			{
				//Import failed
				flash_message('error' , "Import failed. Database error was : ".$this->db->error_message()." - ".$this->db->last_query() );	
			}
		}
		
		//Now save the map if a name given
		$map = $params['map'];
		
		if(strlen($map) > 0)
		{
			$class = $this->class_name;
			$map_data = serialize($params);
			$query = "INSERT INTO vt_import_maps(name , class , map) VALUES('$map' , '$class' , '$map_data') ON DUPLICATE KEY UPDATE map = '$map_data'";
			$this->db->query($query);
			
			flash_message("Map was saved as $map");
		}
		
		fclose($f);
		
		$this->import_redirect();
	}
	
	/**
		@brief
		Page to redirect to after import is complete
	*/
	function import_redirect()
	{
		//Import complete now go to view page
		$s = site_url($this->class_name."/view");
		redirect($s);
	}
	
	/**
		Method to get the lookup value
	*/
	function _lookup_value( $f , $v )
	{
		$lookup_key_value = '';
		$v = trim($v);
		
		if(strlen($v))
		{
			$lookup_table = $this->get_input_control_property($f , 'lookup_table');
			$lookup_field = $this->get_input_control_property($f , 'lookup_field');
			$lookup_key = $this->get_input_control_property($f , 'lookup_key');
			
			$import_lookup = $this->get_input_control_property($f , 'import_lookup');
			
			if($import_lookup === false)
			{
				return false;
			}
			
			$a = $this->db->get_first("SELECT $lookup_key FROM $lookup_table WHERE $lookup_field = '$v'");
			
			if($a !== false)
			{
				$lookup_key_value = $a;
			}
			else
			{
				/*
					Even an empty value has been accepted , means if $a is not false then take whatever retrieved :)
				*/
				
				$toi = array($lookup_field => $v);
				
				if(! $this->db->insert($lookup_table , $toi) )
				{
					flash_message('error' , "Lookup process failed : ".$this->db->error_message());
					
					flash_message('info' , "Query was : " . $this->db->error_query());
					flash_message('info' , "Selection Query was : SELECT $lookup_key FROM $lookup_table WHERE $lookup_field = '$v' and a is : $a");
					
					return false;
				}
				
				$this->_lookup_log[$f]['count'] += 1;
				
				$a = $this->db->get_first("SELECT $lookup_key FROM $lookup_table WHERE $lookup_field = '$v'");
				$lookup_key_value = $a;
			}
		}
		
		return $lookup_key_value;
	}
	
	
	/**
		This method saves the uploaded file somewhere , like /tmp/import
	*/
	function _save_import_file()
	{
		/*
			First upload the file to /tmp/import/ directory
		*/
		$this->load->library('upload' , array() , 'up');
			
		$this->up->set_config(array('index' => 'import_file' , 'types' => array('csv' , 'xls' , 'xlsx') ));
		
		if(!$this->up->is_fine())
		{
			flash_message('error' , $this->up->get_error());
			goback();
		}
		
		if( !$this->up->save_file('tmp/import'))
		{
			flash_message('error' , $this->up->get_error());
			goback();
		}
	}
	
	/**
		If something went wrong during import then open mapping page again.
		Try to preserve previous mapping and extra details
	*/
	function re_map()
	{
		$this->_map_fields();
		exit;
	}
	
	/**
		Open the map fields page
		* Load from previous saved map if specified
	*/
	function _map_fields()
	{
		//Upload process complete
		
		$input_format = P('input_format');
		
		$path = 'tmp/import';
		
		load_class('Parsecsv' , false);
		$csv = new parsecsv();
		
		$csv->heading = false;
		
		$excel_readers = array('excel' => 'Excel5' , 'excel2003' => 'Excel2003XML' , 'excel2007' => 'Excel2007');
		
		//$csv->encoding('UTF-16', 'UTF-8');
		if($input_format == 'auto')
		{
			if(! $csv->auto($path))
			{
				flash_message('error' , 'Autodetection of import file format has failed. Please specify another format');
				goback();
			}
		}
		else
		{
			//Custom delimiters and enclosures specified
			if($input_format == 'other')
			{
				$csv->delimiter = $delimiter = P('delimiter');
				$enclosure = P('enclosure');
			}
			
			//If uploaded file is excel format , then first convert it to CSV
			else if( stristr($input_format , 'excel') )
			{
				/*
					If excel file then convert to csv and store
				*/
				require_once(BASEPATH.'lib/PHPExcel/PHPExcel.php');
				
				$reader = PHPExcel_IOFactory::createReader($excel_readers[$input_format]);
				$reader->setReadDataOnly(true);
				
				$excel = $reader->load($path);
				
				$writer = PHPExcel_IOFactory::createWriter($excel, 'CSV');
				$writer->save($path);
			}
			
			//Standard delimited format specified - csv , tsv , psv
			else
			{
				$delimiters = array('csv' => ',' , 'tsv' => "\t" , 'psv' => '|');
				$csv->delimiter = $delimiter = $delimiters[$input_format];
				$enclosure = '"';
			}
			
			$csv->parse($path);
		}
		
		$map_id = P('map_id');
		
		if($map_id > 0)
		{
			$map = $this->db->get_first("SELECT map FROM vt_import_maps WHERE id='$map_id' ");
			
			$map = unserialize($map);
		}
		
		$o = '';
		
		$o .= "<form method=\"post\">";
			
		$o .= <<<EOT
			<div id="input_box">
			<div class="input_page">
			<div class="input_section">
				<h1 class="input_section_h">Map Import File fields to Database fields</h1>
				<div class="input_section_fields" style="overflow:auto;">
EOT;
			
		$o .= "<table class=\"normal\">";
		$rows = 0;
		
		
		$field_maps = $map['field_map'];
		
		//Read the Delimited File
		//while (($data = fgetcsv($f, 1000, $delimiter , $enclosure)) !== FALSE) 
		foreach($csv->data as $k => $data)
		{
			
			$num = count($data);
			if($rows == 0)
			{
				$o .= "<tr>";
				for($c = 0; $c < $num ; $c++)
				{
					$o .= "<td>".$this->_get_input_selects($field_maps[$c]) . "</td>\n";
				}
				$o .= "</tr>";
				
			}
			$o .= "<tr>";
			
			//for ($c = 0; $c < $num; $c++) 
			foreach($data as $c => $field)
			{
				$o .= "<td>$field</td>\n";
			}
			
			$o .= "</tr>";
			$rows++;
			
			//Display only 5 rows
			if($rows > 5)
			{
				break;
			}
			
		}
		
		$o .= "</table>";
		
		$o .= <<<EOT
					</div>
				</div>
EOT;
			
		$o .= $this->_get_option_box($map);
			
		$o .= "<input type=\"submit\" name=\"submit\" value=\"Import\" class=\"save\" />";
		
		
		$o .= "</div></div>";
		
		$o .= "<form>";
		fclose($f);
		
		$data['content'] = $o;
		$data['title'] = $this->module . ' &raquo; Import &raquo; Map Table fields';
		
		$this->load->view('basict' , $data);
	}
	
	/**
		Draw the input select tags for mapping
	*/
	function _get_input_selects( $selected )
	{
		static $input_fields = false; 
		
		if($input_fields == false)
		{
			$input_fields = $this->get_intable_fields();
		}
		
		$hash = array();
		
		foreach($input_fields as $field => $prop)
		{
			$hash[$field] = $prop['label'];
		}
		
		$str = drop_down_a('field_map[]' , $hash , $selected , 1 , '*' , '-- Do not map --' );
		return $str;
	}
	
	/**
		Additional options while importing
		1. Date Input Format
		2. Mave Save Name
		3. Whether 1st row should be ignored
	*/
	function _get_option_box($params)
	{
		$input_format = P('input_format');
		$delimiter = P('delimiter');
		$enclosure = P('enclosure');
		
		$date_input_format = $params['date_input_format'];
		
		$date_formats = array(
			'%d-%m-%Y' => '23-12-2010' ,
			'%d-%b-%Y' => '23-Dec-2010' ,
			'%d-%m-%y' => '23-12-10' ,
			'%m-%d-%Y' => '12-23-2010' ,
			'%m-%d-%y' => '12-23-10' ,
			'%Y-%m-%d' => '2010-12-23' ,
		);
		
		$date_select = drop_down_a('date_input_format' , $date_formats  , $date_input_format);
		
		$map_id = P('map_id');
		
		$map = $this->db->get_first("SELECT name FROM vt_import_maps WHERE id = '$map_id'");
		
		//generate extra options table
		if(is_array($this->import_options))
		{
			$o = '<table class="entry">';
			
			foreach($this->import_options as $field => $prop)
			{
				if(is_int($field))
				{
					$field = $prop;
					$prop = array('type' => 'text');
				}
				
				$i = input_control::create($field , $prop , $this);
				$o .= "<tr><td>" . $i->get_property('label') . " : </td>";
				$o .= "<td class=\"control_holder\">".$i->draw()."</td></tr>";
			}
			
			$o .= '</table>';
		}
		$extra_options = $o;
		
		$content = <<<EOT
			<div class="input_section">
				<h1 class="input_section_h">Options</h1>
				<div class="input_section_fields">
					<table class="entry">
					<tr><td>Ignore First Row</td><td><input type="checkbox" name="ignore_header" value="yes" /> Tick this if you dont want to import the first row of data. For example it may contain headings</td></tr>
					<tr>
					<td>Date Input Format :</td>
					
					<td>
					
					$date_select If the import data contains dates , then specify their format
					
					<input type="hidden" name="input_format" value="$input_format" />
					<input type="hidden" name="delimiter" value="$delimiter" />
					<input type="hidden" name="enclosure" value="$enclosure" />
					
					</td>
					
					</tr>
					
					<tr><td>Save Map : </td><td><input type="text" name="map" value="$map" /> Leave empty to ignore</td></tr>
					
					</table>
				</div>
			</div>
			
			<div class="input_section">
				<h1 class="input_section_h">Extra Options</h1>
				<div class="input_section_fields">
					$extra_options
				</div>
			</div>
			
EOT;
		
		return $content;
	}
	
	/**
		@brief
		Things to do before import. This function has to be overridden
		
		@details
		Can modify the $this->import_data_set , import dataset here
	*/
	function pre_import()
	{
		//Do the things
	}
	
	/**
		@brief
		Things to do after import. This function has to be overridden
	*/
	function post_import()
	{
		//Do the things
	}
}