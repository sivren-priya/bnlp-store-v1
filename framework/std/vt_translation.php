<?php
/**
	Translation table
	Can be edited by admin users and then update language pack.
*/
class vt_translation extends form
{
	function __construct()
	{
		parent::form('vt_translations');
		
		//Add a toolbar button , toolbar buttons are specific actions
		$this->toolbar_buttons['update_language_pack'] = array(
			'label' => 'Update Language Pack' ,
			'link' => 'vt_translation/update_language_pack' ,
		);
		
		$view_fields = array(
			'id' => array('class'=>'auto') ,
			'language' => array('class'=>'auto') ,
			'original' ,
			'translation' ,
		);
		$this->set_view_fields($view_fields);
		
		$input_fields = array(
			array(
				array(
					'language' => array(
						'type' => 'dropdown' ,
						'dropdowndata' => array('' , 'vt_languages' , 'code' , array('code' ,'name') , 'name')
					),
					'original' ,
					'translation' ,
				)
			)
		);
		$this->set_input_fields($input_fields);
	}
	
	/**
		Method to edit existing entry
	*/
	function edit()
	{
		if($this->get_config('disable_edit') == 1)
		{
			flash_message('error' , 'Edit is disabled');
			goback();
		}
		
		$this->called_method = 'edit';
		
		if(!is_root())
		{
		
			$input_fields = array(
				array(
					array(
						'language' => array('readonly' => true) ,
						'original' => array('readonly' => true) ,
						'translation' ,
					)
				)
			);
			$this->set_input_fields($input_fields);
		}
		
		$this->init_input_fields();
		
		$this->_handler_edit();
	}
	
	/**
		Update all languages' packs in the translation table
	*/
	function update_language_pack()
	{
		$result = $this->db->query("SELECT DISTINCT(language) FROM vt_translations");
		
		$codes = array();
		while($r = mysqli_fetch_array($result))
		{
			$codes[] = $r['code'];
		}
		
		foreach($codes as $code)
		{
			$rows = $this->db->get_rows("SELECT * FROM vt_translations WHERE language = '$code'");
			
			//Load the pack file
			$file_path = APPPATH."language/$code/basic_lang.php";
			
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
