/*
	Viraat Form Framework
	
	ui.js , for some general purpose javascript functions
		
	Developers : 
	* Prasshhant Pugalia
	* Puneet Pugalia
	
	Email : info@omikron.in
	Url : www.omikron.in
*/

/*
	Method to remove a dashlet from dashboard
*/

$(function()
{
	init_mini_view();
	
	/*$f("a.flowplayer", "../app/js/flowplayer/flowplayer-3.2.7.swf"); -- there is some bug in this fails other custom JS */
})

$(".dashlet_remove").live("click", function(){

	//First take confirmation
	if(!confirm('Are you sure you want to remove this dashlet ?'))
	{
		return false
	}
	
	//The a tag which was clicked
	var a_tag = $(this)
	var id = a_tag.attr('data-id')
	
	var url = 'dashlet/remove/' + id
	
	//Ajax request to remove the dashlet
	$.ajax({
		url: url ,
		success: function(data)
		{
			//Fade out , then remove :)
			a_tag.parents("li").animate({opacity: 0}, 500, function(){$(this).remove();}) //Put this in the success function if delete is successful	
		}
	})
	
	return false;
})

$(".dashlet_maximise").live("click", function(){
	//The a tag which was clicked
	var a_tag = $(this)
	var id = a_tag.attr('data-id')
	var heading = a_tag.siblings('.headinglink').html()

	var url = 'page/singlechart/' + id
	
	$.ajax({
		url: url ,
		success: function(data)
		{
			//Append and then make modal
			dashlet_html = "<div class=\"maxchart\" id=\"maxchart"+ id +"\">"+data+"</div>"
			$(dashlet_html).appendTo($("body"))
			$("#maxchart"+id).dialog({
				width: 600, 
				title: heading, 
				modal: true,
				close: function(){$("#maxchart"+id).dialog("destroy").remove()}
			});
		}
	})
	
	return false
})


/*
	Function to block the screen with a message
*/
function block()
{
	$.blockUI({ 
		overlayCSS: { backgroundColor: '#ccc'  } , 
		'fadeOut' :  0 , 
		'fadeIn' :  0 , 
		'message' : 'Please wait while your request is being processed' ,
		'css' : { 
			'padding' :'10px' ,
			'border-radius' : '5px' ,
			'border' : '5px solid #aaa'
		} , 
	});
}

function unblock()
{
	$.unblockUI({
		'fadeOut' :  0 , 
		'fadeIn' :  0 , 
	});
}

/*
	Mini views are used in :
	1. secondary modules
	2. search select popup
	...
*/
function init_mini_view()
{
	$('div.mini_view').livequery(function()
	{
		var div = $(this);
		
		/*
			Configuration params
		*/
		div.data('class' , div.attr('data-class'));
		div.data('section' , div.attr('data-section'));
		div.data('key' , div.attr('data-key'));
		
		var parent = div.parent();
		
		/*
			Refresh function
		*/
		div.data('refresh' , function()
		{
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
				'url' : site_url(div.data('class') + '/get_secondary_module/' + div.data('section') + '/' + div.data('key')) ,
				
				'success' : function(o)
				{
					div.replaceWith(o);
					
					parent.unblock();
				} ,
				
				'error' : function(xhr , status , error)
				{
					parent.unblock();
					alert(xhr.responseText)
					alert(xhr.statusText)
					alert(error);
				}
			
			});
		});
		
		/*
			Refresh link
		*/
		div.find('a.mini_view_refresh').click(function()
		{
			div.data('refresh')();
		});
		
		/*
			Add button
		*/
		div.find('a.add_button').click(function()
		{
			/*
				Get form from cache
			*/
			if(typeof parent.data('add_form') !== 'undefined')
			{
				//Save the control holder in the idle_dialog for later usage
				var d = get_free_dialog();
				d.dialog("option" , "width" , "90%"); 
	
				//d.data('control_holder' , control_holder);
				
				d.html(parent.data('add_form'));
				d.dialog('option' , 'title' , 'Add New');
				d.dialog('open');
				
				d.find('form input').bind('keypress', function(event) 
				{ 
					if(event.which == 13)
					{
						return false;
					}
				});
				
				//add dialog handle to form, for later access
				d.find('form').data('dialog' , d);
			}
			
			/*
				Fetch form via ajax
			*/
			else
			{
				block();
		
				url = site_url( div.data('section') + '/mini_add_form/' +  div.attr('data-join_field') + '/' + div.attr('data-key'))
				
				$.ajax({
					'url' : url , 
					
					'success' : function (output) 
					{
						parent.data('add_form' , output);
						
						//Save the control holder in the idle_dialog for later usage
						var d = get_free_dialog();
						d.dialog("option" , "width" , "90%"); 
			
						//d.data('control_holder' , control_holder);
						
						d.html(output);
						d.dialog('option' , 'title' , 'Add New');
						d.dialog('open');
						
						d.find('form input').bind('keypress', function(event) 
						{ 
							if(event.which == 13)
							{
								return false;
							}
						});
						
						//add dialog handle to form, for later access
						d.find('form').data('dialog' , d);
						
						unblock();
					} ,
					
					'error' : function(xhr , status , error)
					{
						unblock();
						
						alert(xhr.responseText)
						alert(xhr.statusText)
						//alert(error);
					}
				})
			}
		});
		
		/**
			Init the paging buttons too
		*/
	});
}

//End of ui.js
