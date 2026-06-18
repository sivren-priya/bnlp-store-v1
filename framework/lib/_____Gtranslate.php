<?php
/**
	Library to use Google Translator :)
*/
class Gtranslate
{
	//Key of omikrosys@gmail.com
	private $api_key = 'AIzaSyCRFHF2gi3J_vEbdise0TQosKKD5Rs28ws';
	
	//private $api_version = '1.0';
	
	private $url_10 = 'http://ajax.googleapis.com/ajax/services/language/translate';
	
	private $word_limit = 128;
	
	private $use_version = '1.0';
	
	function set_api_key($key)
	{
		$this->api_key = $key;
	}
	
	function use_version($version = '1.0')
	{
		$this->use_version = $use_version;
	}
	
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
		if(is_string($text))
		{
			$text = urlencode($text);
			//https://www.googleapis.com/language/translate/v2?key={$this->api_key}&q=$text&source=$source&target=$target
			$url = "https://www.googleapis.com/language/translate/v2?key={$this->api_key}&q=$text&source=en&target=$target";
		
			$result = file_get_contents($url);
		
			$r = json_decode($result , true);
		
			//Array ( [data] => Array ( [translations] => Array ( [0] => Array ( [translatedText] => Hallo Welt ) ) ) )
		
			$translation = $r['data']['translations'][0]['translatedText'];
		}
		else if(is_array($text))
		{
			$chunks = array();
			$translation = array();
			
			$q = array();
			$wc = 0;
			
			foreach($text as $t)
			{
				$wc += count(explode(' ' , $t));
				$q[] = $t;
				
				if($wc > $this->word_limit)
				{
					$chunks[] = $q;
					$q = array();
					$wc = 0;
				}
			}
			$chunks[] = $q;
			
			foreach($chunks as $chunk)
			{
				$translation = array_merge($translation , $this->_get_block($chunk , $target , $source));
			}
		}

		
		return $translation;
	}
	
	function _get_block($words , $target , $source = 'en')
	{
		$params = $this->_get_params();
			
		$params["langpair"] = "$source|$target";
		
		$q = array();
		foreach($words as $word)
		{
			$word = urlencode($word);
			$q[] = "q=$word";
		}
		
		$q = '&'.implode('&' , $q);
		
		$params = http_build_query( $params ).$q;
		
		$result = $this->_request_curl($params);
		$tr = $this->_parse_json($result);
		
		$translation = array();
		
		foreach($words as $c => $word)
		{
			$translation[$word] = $tr[$c]; 
		}
		
		return $translation;
	}
	
	function _get_params($version = '1.0')
	{
		if($version == '1.0')
		{
			$params = array('key' => $this->api_key , 'v' => $version);
		}
		else if($version == '2.0')
		{
			//$params = array('key' => $this->api_key , 'v' => $this->api_version);
		}
		
		return $params;
	}
	
	private function _request_curl( $params )
	{
		$ch = curl_init();
		
		curl_setopt($ch, CURLOPT_URL, $this->url_10);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_REFERER, $this->http_referer);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $params );
		
		$body = curl_exec($ch);
		
		curl_close($ch);
		
		return $body;
	}
	
	/**
		Parse output data based on version
	*/
	function _parse_json($data , $version = '1.0')
	{
		if($version == '1.0')
		{
			return $this->_parse_json_10($data);
		}
		if($version == '2.0')
		{
			return;
		}
	}
	
	/**
		Version 1.0 data format
		
		 [responseData] => Array
        (
            [0] => Array
                (
                    [responseData] => Array
                        (
                            [translatedText] => 2010-11 राजस्व
                        )

                    [responseDetails] => 
                    [responseStatus] => 200
                )

            [1] => Array
                (
                    [responseData] => Array
                        (
                            [translatedText] => 2011-2012 राजस्व
                        )

                    [responseDetails] => 
                    [responseStatus] => 200
                )

	*/
	function _parse_json_10($data)
	{	
		$r = json_decode($data , true);
		
		$translations = array();
		foreach($r['responseData'] as $word)
		{
			$translations[] = $word['responseData']['translatedText'];
		}
		return $translations;
	}
}
