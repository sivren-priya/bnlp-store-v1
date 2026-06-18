<?php

/**
	List of languages
	They come from Google Translator
*/

class vt_language_list extends form
{
	function __construct()
	{
		parent::form('vt_languages');
		
		//Some context menus
		$this->context_menu['generate_language_pack'] = array(
			'label' => 'Generate Language Pack' ,
			'link' => 'vt_language_list/generate_language_pack?code={code}'
		);
		
		$this->context_menu['update_language_pack'] = array(
			'label' => 'Update Language Pack' ,
			'link' => 'vt_language_list/update_language_pack?code={code}'
		);
		
		$this->bulk_action['generate_language_pack'] = 'Generate Language Pack';
		
		$this->post_head['present'] = 'Present';
		
		$view_fields = array(
			'code' => array('class'=>'auto'),
			'name' ,
		);
		
		$this->set_view_fields($view_fields);
		
		$input_fields = array(
			array(
				array(
					'code' => array(
						'rules' => 'required' ,
					) ,
					'name' => array(
						'rules' => 'required' ,
					) ,
				)
			)
		);
		$this->set_input_fields($input_fields);
		
		$this->primary_key = 'code';
	}
	
	function process_view_data()
	{
		$langs = array_keys(get_available_languages());
		
		foreach($this->rset as &$row)
		{
			$row['present'] = in_array($row['code'] , $langs) ? 'YES' : 'NO';
		}
		
		$this->__call('process_view_data');
	}
	
	/**
		Method to generate langauge packs
		Google translator is used
	*/
	function generate_language_pack()
	{
		$gt = load_class('Gtranslate');
		
		$codes = G('code' , $_POST['code']);
		$codes = to_array($codes);
			
		$result = $this->db->query('SELECT name FROM vt_labels');
		$labels = array();
		
		while($r = mysqli_fetch_assoc($result))
		{
			$labels[] = $r['name'];
		}
		
		foreach( $codes as $code)
		{
			//Do bulk translation
			$translations = $gt->translate($labels , $code);
			
			$data_set = array();
			//Also insert into database translation table :)
			foreach($translations as $original => $translation)
			{
				$row = array();
				$row['language'] = $code;
				$row['original'] = $original;
				$row['translation'] = $translation;
				$data_set[] = $row;
			}
			
			$this->db->insert_multiple('vt_translations' , $data_set);
			
			//One code complete , now save the file
			$path = APPPATH.'language';
			$dir_path = $path.'/'.$code;
			
			if ( is_dir( $dir_path ) )
			{
				if( !is_writable( $dir_path) )
				{
					flash_error('error' , "$dir_path is not writable");
					goback();
				}
			}
			else
			{
				if( mkdir($dir_path) === false )
				{
					flash_message('error' , "mkdir $dir_path failed");
					goback();
				}
				else
				{
					chmod($dir_path , 0777);
				}
			}
			
			//Now write the final file
			$file_path = $dir_path.'/basic_lang.php';
			
			$str = '<?php $lang = '.var_export($translations , true ). ';';
			
			if( file_put_contents($file_path , $str) === false )
			{
				flash_message('error' , "$file_path file_put_contents failed");
				goback();
			}
		}
		
		$words = count($translations);
		
		flash_message("Language Packs generated. $words words in translation table.");
		
		goback();
	}
	
	/**
		Update the language packs
		Entries from the vt_translations table will override the basic_lang.php file.
	*/
	function update_language_pack()
	{
		$codes = G('code' , $_POST['code']);
		$codes = is_array($codes) ? $codes : array($codes);
		
		foreach($codes as $code)
		{
			$rows = $this->db->get_rows("SELECT * FROM vt_translations WHERE language = '$code'");
			
			//Load the pack file
			$file_path = APPPATH."language/$code/basic_lang.php";
			//require($file_path);
			
			//Now modify it
			foreach($rows as $row)
			{
				$original = $row['original'];
				$translation = $row['translation'];
				$language[$original] = $translation;
			}
			
			//Now resave the file
			$str = '<?php $lang = '.var_export($language , true ). ';';
			
			if( file_put_contents($file_path , $str) === false )
			{
				flash_message('error' , "$file_path file_put_contents failed");
				goback();
			}
		}
		
		flash_message("Language Packs updated");
		goback();
	}
}
