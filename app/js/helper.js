/*
	Helper functions
*/

/**
	@brief
	Get the base url
*/
function base_url()
{
	return config_item('base_url');
}

/**
	@brief
	Get the site url for a given input parameter
*/
function site_url(uri)
{
	var base_url = config_item('base_url');
	var index_page = config_item('index_page');
	
	//Remove trailing forward slash of base_url and then add it again
	
	if(base_url == null)
	{
		alert('base_url configuration parameter is not set');
		return;
	}
	
	if ( uri == '' )
	{
		return base_url + index_page;
	}
	
	if(typeof uri == 'string')
	{
		if(uri.search('http://') != -1)
		{
			return uri;
		}
	}

	if (config_item('enable_query_strings') == true)
	{
		/*
		if (is_array($uri))
		{
			$i = 0;
			$str = '';
			foreach ($uri as $key => $val)
			{
				$prefix = ($i == 0) ? '' : '&';
				$str .= $prefix.$key.'='.$val;
				$i++;
			}

			$uri = $str;
		}

		return $this->slash_item('base_url').$this->item('index_page').'?'.$uri;
		*/
	}
	/*
		Normal Urls
	*/
	else
	{
		if ($.isArray(uri))
		{
			uri = uri.join('/')
		}
		
		//Index Page
		index_page = index_page == '' ? '' : add_slash( index_page );
		
		//Url Suffix
		//$suffix = ($this->item('url_suffix') == FALSE) ? '' : $this->item('url_suffix');
		
		//Final Url
		url = add_slash(base_url) + index_page + uri //  + trim($uri, '/') // . $suffix;
		
		return encodeURI( url );
	}
}


/*
	Get a configuration item from the config array
*/
function config_item(key)
{
	if(key in config)
	{
		return config[key]
	}
	else
	{
		return ''
	}
}

/*
	@details
	Remove the trailing slash and then add a slash
	This is simple
	
	@return The new string with a slash
*/
function add_slash(str)
{
	return rtrim(str , '/') + '/';
}

/*
	@details
	Get a dialog box for free. This can be used to create popups on demand
*/
function get_free_dialog(options)
{
	var d = $('<div></div>');
	$('#idle_dialog').append(d);
	
	d.dialog({ 
		zIndex:5 , 
		height:'auto' , 
		width:'auto' , 
		modal:true , 
		autoOpen: false ,
		'close' : function(event , ui)
		{
			d.find('form').validationEngine('hide');
		}
	});
	
	return d;
}

/*
	@brief
	Remove a free dialog , either dialog created by get_free_dialog
*/
function remove_dialog(d)
{
	d.dialog('close');
	d.dialog('destroy');
	
	d.remove();
}

/*
	@details
	Get the mimes of a given list of extensions
*/
function get_mimes(extensions)
{
	var mimes = [];
	for(var i in extensions)
	{
		var ext = extensions[i];
		
		if(ext in mime_types)
		{
			var mime = mime_types[ext];
			
			if($.isArray(mime))
			{
				mimes = array_merge(mimes , mime);
			}
			mimes.push(mime);
		}
	}
	
	return mimes;
}

/**
	@brief
	Parse a given url into parts : class , method , params etc
*/
function parse_url(url)
{
	var parts = url.split('?');
		
	var url = parts[0];
	
	//remove the base url first
	var segments = url.replace( base_url() , '' );
	
	//Now remove the trigger script if any
	segments = segments.replace( config_item('index_page') , '' );
	
	//Remove any extra slashes
	segments = trim( segments , '/');
	
	//Get the class , method , params etc
	segments = segments.split('/');
	
	var $class = segments[0];
	var $method = segments[1];
	
	var params = parts[1];
	
	return {'class' : $class , 'method' : $method , 'params' : params };
}


/*
	@brief
	Redirect to login page if login expired , run at intervals :) like gmail
	
	@details
	Makes an ajax request to authentication/check_login which returns the status as either 1 or 0 depending on whether login session is valid or not
*/
function check_login()
{
	var url = site_url('authentication/check_login');
	
	$.ajax({
		'url' : url , 
		'dataType' : 'json' ,
		
		'success' : function (output) 
		{
			if(output['status'] == 1)
			{
				//OK
			}
			else
			{
				var parts = parse_url( $(location).attr('href') );
				
				//If already login page then dont redirect
				if(parts['class'] == 'authentication' && parts['method'] == 'login')
				{
					
				}
				else
				{
					//Redirect to login page pal , only if current page is not authentication/login
					window.location.replace(site_url('authentication/login'));
				}
			}
		} ,
		
		'error' : ajax_error_handler
	})
}