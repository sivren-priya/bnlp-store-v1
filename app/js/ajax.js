/**
	Ajax functions
	This function will enable forms with ajax power.
	If this file is not included , then forms will simply be page submission based
*/

$(function()
{
	//url_router.init_execute();
	/*
		Record the button that was clicked in a form
	*/
	/*
	$("form input[type=submit]").live('click' , function() {
    	
    	$("input[type=submit]", $(this).parents("form")).removeAttr("clicked");
    	
    	$(this).attr("clicked", "true");
	});
	*/
	$('form.entry_form').livequery(function()
	{
		var target = null;
		/*
			Add/Edit form ajax submission
		*/
		$form = $(this);
		
		$form.bind('reset' , function(e)
		{
			//Call reset method on external controls
			$(this).find('div.external').each(function()
			{
				$(this).data('reset')();
			});
		});
		
		$form.submit(function(e)
		{
			//Get the form
			var $form = $(this);
			
			/*if(!$form.validationEngine('validate'))
			{
				return false;
			}
			*/
			
			//Get the submit button and its value
			var b = $form.find("input[type=submit][clicked=true]");
			var bname = b.attr('name');
			
			
			var to_stay = bname.search('stay') == -1 ? false : true;
			var to_new = bname.search('new') == -1 ? false : true;
			
			//If save and go back , then do a non-ajax form submission :)
			if(bname.search('back') > -1)
			{
				return true;
			}
			
			//If add page save+stay then do a non-ajax form submission :)
			if(to_stay == true && $form.attr('data-type') == 'add')
			{
				return true;
			}
			
			//If add page save+stay then do a non-ajax form submission :)
			if(to_new == true && $form.attr('data-type') == 'edit')
			{
				return true;
			}
			
			//Block the page
			block();
			
			var data = { };
			data[ bname ] = b.attr('value');
			data['http_x_requested_with'] = 'xmlhttprequest';
						
			//Url to submit to
			if(typeof($form.attr('action')) != 'undefined')
			{
				if($form.attr('action') != '')
				{
					var url = site_url( $form.attr('action') );
				}
			}
			/*
				If form has no action then submit to current page itself :) 
			*/
			else
			{
				var url = $(location).attr('href');
				$form.attr('action' , url)
			}
			
			/*
				Use plugin for file uploads
			*/
			$form.ajaxSubmit({
				'url' : url ,
				
				'data' : data ,
				
				'dataType' : 'json' ,
				
				'success' : function (p , textStatus, jqXHR ) 
				{
					$form.data('restore_submission')();
					
					if('message' in p)
					{
						show_session_messages(p['message']);
					}
					
					$.unblockUI();
					
					//$('html, body').animate({ scrollTop: 0 } , 'slow');
					//Scroll the page up
					$('html, body').scrollTop(0);
					
					//Success messages
					if(p['status'] == 'SUCCESS')
					{
						//Reset the form if it was add form
						if( p['action'] == 'add' )
						{
							$form[0].reset();
							//smoothly scroll the page to top to bring status messages in display
							$("html, body").animate({ scrollTop: 0 }, "slow");
						}
						
						/*
							Reload the form if required
							
							Edit forms with multientry need to be reloaded to change remove button to checkbox
							Add forms with custom pre processing or any aliases need to be reloaded.
						*/
						if(p['reload_form'] == '1')
						{
							if(p['action'] == 'add')
							{
								replace_content($form , site_url([p.controller , p.called_method]));
							}
							
							if(p['action'] == 'edit')
							{
								replace_content($form , site_url(p.controller + '/' + p.called_method + '?' + p['primary_key'] + '=' + p['last_update_id']));
							}
						}
					}
					
					//Error messages
					if(p.status == 'ERROR')
					{
						//alert('Entry Failed');
					}
				} ,
				
				'error' : function(xhr , status , error)
				{
					$form.data('restore_submission')();
					
					$.unblockUI();
					
					//alert(xhr.responseText)
					//alert(xhr.statusText)
					//alert(error);
				}
			});
			
			return false; 
		});			
	})
});

/**
	@brief
	Take an array of session messages and show them on page
*/
function show_session_messages(messages)
{
	var o = '';
	
	var types = ['success' , 'info' , 'error'];
						
	for(var i in types)
	{
		var section = types[i];
		if( section in messages )
		{
			//success message first
			o += '<ul class="message_' + section + '">';
			for(e in messages[section])
			{
				o += '<li>' + messages[section][e] + '</li>';
			}
			o += '</ul>';
		}
	}
	
	$('#session_message').html(o);
}

/*
	Load a particular page via agax
*/
function load_page(url)
{
	$.ajax({
		'url' : url ,
		
		'success' : function(content)
		{
			$('#content').html(content);
		} ,
		'error' : function()
		{
		}
	});
}

/*
	Replace a dom object by contents from a url
*/
function replace_content(elem , url)
{
	var parent = elem.parent();
	parent.block({ 
		message: '<h1>Processing</h1>', 
		'message' : 'Please wait while your request is being processed' ,
		'overlayCSS' : { backgroundColor: '#ccc'  } , 
		'css' : { 
			'padding' :'10px' ,
			'border-radius' : '5px' ,
			'border' : '5px solid #aaa'
		} , 
	}); 
 
	$.ajax({
		'url' : url ,
		
		'success' : function(content)
		{
			$(elem).replaceWith(content);
			parent.unblock();
		} ,
		'error' : function()
		{
			parent.unblock();
		}
	});
}
/*
	Call a remote function ,
	and get output in terms of success , failure and some status messages
*/
function remote_call(url , options)
{
	//default setting
	options = $.extend(true, {
		'method' : 'get',
		'data' : {},
		'callback' : function() { }
	}, options);
	
	block();
	
	$.ajax({
		'url' : url ,
		'dataType' : 'json' ,
		'method' : options.method ,
		'data' : options.data ,
		
		'success' : function (p , textStatus, jqXHR ) 
		{
			var o = '';
			
			if('message' in p)
			{
				var types = ['success' , 'info' , 'error'];
				
				for(var i in types)
				{
					var section = types[i];
					if( section in p['message'])
					{
						//success message first
						o += '<ul class="message_' + section + '">';
						for(e in p['message'][section])
						{
							o += '<li>' + p['message'][section][e] + '</li>';
						}
						o += '</ul>';
					}
				}
			}
			
			$('#session_message').html(o);
			
			options.callback();
			
			unblock();
		}
	});
}

/**
	@brief
	Silent call to a remote function.
	
	@details
	Does not block screen
	Does not show any status message
*/
function silent_call(url , options)
{
	//default setting
	options = $.extend(true, {
		'method' : 'get',
		'data' : {},
		'callback' : function() { }
	}, options);
	
	$.ajax({
		'url' : site_url(url) ,
		'dataType' : 'json' ,
		'method' : options.method ,
		'data' : options.data ,
		
		'success' : function (p , textStatus, jqXHR ) 
		{
			//call the callback if any
			options.callback();
		}
	});
}

var url_router = {
	
	/*
	//Options Hash
	options:{
		UrlMap:new Hash(),
		MustExecute:true,
		_location:''
	},
	
	//Constructor
	initialize:function(options){
		//Set the Tabs i.e. the sections of the site like auto , jobs etc
		if(options.Tabs)
		{
			//Iterate over each tab provided during initialisation
			for(var i=0 ; i < options.Tabs.length ; i++)
			{
				//If a valid tab ?
				if(options.Tabs[i] != '')
				{
					/*
						Its a hash such that :
						tabname => function to scroll to that section
					*/
		/*			this.options.UrlMap.set( options.Tabs[i] , scrollHelper.pass([$('c'+i),$('l'+i)]) );
				}
			}
		}
		if(options.Vertical){
			if(options.Vertical != ''){
				document.location.hash = '#'+options.Vertical;
			}
		}
	},
	*/
	
	init_execute : function()
	{
		/*
			CLick a # based link and the # in the url changes and this method keeps checking for the URL and once changed
			it actives the necessary things :D 
			
			Make your browser work!!!!!!
		*/
		setInterval( this.execute , 100 );
	},
	/*
		If location is changed then it shall execute the code that should be exeuted on change of URLS or section
		e.g. if section changes from home > jobs then this code shall execute the function pointed by jobs in the hash
	*/
	execute:function()
	{
		//Check whether the URL changed or not
		if( url_router.location_changed() )
		{
			/*if(this.options.MustExecute)
			{
				var _hash = this.getLocation();
				if(this.options.UrlMap.has(_hash))
				{
					this.options.UrlMap.get(_hash)();
				}
			}*/
			
			url_router.update_location();
			
			var new_url = uri.get_url();
			if(new_url)
			{
				load_page( new_url );
			}
		}
	},
	
	/*
		Update the location in js code
	*/
	update_location : function()
	{
		this._location = this.get_location();
	},
	
	/*
		Method Checks whether the URL has changed or not
	*/
	location_changed : function()
	{
		return (this.get_location() != this._location) ? true : false;
	},
	
	/*
		This is the method which checks for the thing following #
	*/
	get_location : function()
	{
		return document.location.hash.replace(/^#/,'');
	}
};

var uri = {
	
	get_url : function()
	{
		var route = url_router.get_location();
		
		if(route.length)
		{
			var parts = route.split('/');
			
			if( parts.length )
			{
				if(parts[0] == '!')
				{
					parts.shift();
					
					return site_url(parts);
				}
			}
		}
		
		return false;
	}
};
