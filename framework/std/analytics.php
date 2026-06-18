<?php
/**
	@brief
	System related tasks
*/
class analytics extends Controller
{
	function __construct()
	{
		parent::Controller();
	}
	
	/**
		@brief
		Show the phpinfo
	*/
	function index()
	{
		$this->phpinfo();
	}
	
	/**
		@brief
		Load the phpinfo page inside the application.
	*/
	function phpinfo()
	{
		$data = array(
			'title' => 'PHPINFO' ,
			'content' => "<iframe src=\"".site_url('analytics/phpinfo_page')."\" style=\"width:100%; height:500px;\" ></iframe>" ,
		);
		
		$this->load->view('basict' , $data);
	}
	
	/**
		@brief
		Load the phpinfo page. This is called inside an iframe from phpinfo page
	*/
	function phpinfo_page()
	{
		phpinfo();
	}
	
	/**
		@brief
		Function to clear apc , no direct interaction with this function
	*/
	function _clear_apc()
	{
		$apc = load_class('Apc');
		$s = $apc->clear_cache();
		
		if($s)
		{
			flash_message('success' , 'APC Cache Cleared');
		}
		else
		{
			flash_message('info' , 'APC not present');
		}
	}
	
	/**
		@brief
		Action to clear the apc , call from browser
	*/
	function clear_apc()
	{
		$this->_clear_apc();
		goback();
	}
	
	/**
		@brief
		Clear file and browser cache
	*/
	function clear_cache()
	{
		$this->_clear_apc();
		$this->_clear_file_cache();
		goback();
	}
	
	/**
		@brief
		Function to clear the file cache
		
		@details
		No browser interaction , to be called by other actions
	*/
	function _clear_file_cache()
	{
		if(!is_writable('tmp/cache'))
		{
			flash_message('info' , 'tmp/cache is not writable and hence it cannot be cleared');
		}
		else
		{
			cleardir('tmp/cache');
			flash_message('success' , 'tmp/cache cleared');
		}
	}
	
	/**
		@brief
		Check various system parameters
	*/
	function system_check()
	{
		$this->load->helper('os');
		
		$data = array('PHP' => array() , 'Database' => array());
		//Get username running the script
		
		$info = posix_getpwuid(posix_getuid());
		$user = $info['name'];
		$data['PHP']['username'] = $user;
		
		$data['PHP']['allocated_memory'] = memory_get_peak_usage(1) / 1024 . "KB";
		
		$data['PHP']['get_current_user'] = get_current_user();
		$data['PHP']['phpversion'] = phpversion();
		$data['PHP']['php_uname'] = php_uname();
		$data['PHP']['php_sapi_name'] = php_sapi_name();
		$data['PHP']['php_os'] = PHP_OS;
		
		$data['PHP']['apc_exists'] = function_exists('apc_store');
		
		//Get database query cache size
		
		$results = $this->db->query("SHOW VARIABLES LIKE  '%query_cache%'");
		
		while($r = mysqli_fetch_array($results))
		{
			$k = $r[0];
			$v = $r[1];
			
			$data['Database'][$k] = $v;
		}
		
		$results = $this->db->query("SHOW STATUS LIKE '%qcache%'");
		
		while($r = mysqli_fetch_array($results))
		{
			$k = $r[0];
			$v = $r[1];
			
			$data['Database'][$k] = $v;
		}
		
		foreach($_SERVER as $k => $v)
		{
			$data['SERVER VAR'][$k] = $v;
		}
		
		$o = terminal('crontab -l');
		$data['Crontab']['Current Cron'] = nl2br($o['output']);
		
		$data['Directories'][BASEPATH.' writable'] = is_writable(BASEPATH) == true ? 'yes' : 'no';
		$data['Directories'][APPPATH.' writable'] = is_writable(APPPATH) == true ? 'yes' : 'no';
		$data['Directories'][HOMEPATH.' writable'] = is_writable(HOMEPATH) == true ? 'yes' : 'no';
		
		//Now generate the page
		$ding = '';
		foreach($data as $section => $sets)
		{
			$p = "<h2>$section</h2>";
			$p .= "<table class='report'>";
			$p .= "<tr><th class=\"auto\">Parameter</th><th>Value</th></tr>";
			foreach($sets as $k => $v)
			{
				$p .= "<tr><td class=\"auto\">$k</td><td>$v</td></tr>";
			}
			$p .= "</table>";
			
			$ding .= $p;
		}
		
		$content = <<<EOD
			<div class="page_heading">
				<h1 class="pagetitle">System Check<h1>
			</div>
			$ding
EOD;
		
				
		$data['content'] = $content;
		$data['title'] = 'System Check';
		
		$this->load->view('basic' , $data);
	}
	
	/**
		@brief
		Get the list of languages from google ??
		Its paid now , i think
	*/
	function generate_language_list()
	{
		$gt = load_class('Gtranslate');
		
		$languages = $gt->get_languages();

		foreach($languages as $code => $name)
		{
			$this->db->query("INSERT INTO vt_languages(code , name) VALUES('$code' , '$name')");
		}
		
		flash_message("Language list generated");
		goback();
	}
}
