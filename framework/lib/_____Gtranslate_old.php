<?php
/**
	Library to use Google Translator :)
*/
class Gtranslate
{
	//Key of omikrosys@gmail.com
	private $api_key = 'AIzaSyCRFHF2gi3J_vEbdise0TQosKKD5Rs28ws';
	
	/**
		Get the list of langauges available at google for translation
	*/
	function get_languages($target = 'en')
	{
		$url = "https://www.googleapis.com/language/translate/v2/languages?key={$this->api_key}&target=$target";
		
		$result = file_get_contents($url);
		
		$r = json_decode($result , true);
		
		$languages = array();
		
		foreach($r['data']['languages'] as $lang)
		{
			$languages[$lang['language']] = $lang['name'];
		}
		
		return $languages;
	}
	
	/**
		Translate a piece of text from one language to another
	*/
	function translate($text , $target , $source = 'en')
	{
		$text = urlencode($text);
		//https://www.googleapis.com/language/translate/v2?key={$this->api_key}&q=$text&source=$source&target=$target
		$url = "https://www.googleapis.com/language/translate/v2?key=AIzaSyCRFHF2gi3J_vEbdise0TQosKKD5Rs28ws&q=$text&source=en&target=$target";
		
		$result = file_get_contents($url);
		
		$r = json_decode($result , true);
		
		//Array ( [data] => Array ( [translations] => Array ( [0] => Array ( [translatedText] => Hallo Welt ) ) ) )
		
		$translation = $r['data']['translations'][0]['translatedText'];
		
		return $translation;
	}
}
