/**
	@brief
	Initialise dropdown controls
*/
function init_dropdown()
{
	$('table.drop_down').livequery(function(i)
	{
		_init_dropdown(this);
	})
}

function _init_dropdown(elem)
{
	elem = $(elem)
	
	var $select = elem.find('select');
	
	elem.find('input[type=button][value=D]').click(function() 
	{
		if( typeof($select.val()) == 'undefined' || $select.val() == '')
		{
			alert(id + ' - No value selected. Click the Select button to select an entry.');
			return;
		}
		
		var module = $(this).attr('data-class');
		
		var url = site_url($select.attr('data-class') + '/input_gate/' + $select.attr('name') + '/details?key_value=' + $select.val());
		
		$('#info_box').dialog('option', 'title', module + '#' + $select.val());

		$.get(url , function (data) 
		{
			$('#info_box').html(data).dialog('open');
		});
	});
	
	/*
		Refresh button , to redraw the control
	*/
	elem.find('input[type=button][value=R]').click(function() 
	{
		//call redraw function of control holder , it can be a td or any element
		$select.closest('.control_holder').data('redraw')()
	})
}

/*
	Add button for the dropdowns , use ajax
*/
function dropdown_add( add_button , controller)
{
	block();
	
	//var tag = $('#' + elem);
	add_button = $(add_button);
	var control_holder = add_button.closest('td.control_holder');
	//alert(control_holder.html());
	url = site_url( controller + '/mini_add_form' )
	
	$.ajax({
		'url' : url , 
		
		'success' : function (output) 
		{
			//Save the control holder in the idle_dialog for later usage
			var d = get_free_dialog();
			
			d.dialog("option", "width", "90%"); 

			d.data('control_holder' , control_holder);
			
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
			
			d.find('form').data('dialog' , d);
			
			unblock();
		}
	})
}

/*
	Dropdown , add form submission
*/
$(function()
{
	//Add event handlers for add Forms
	$('form.dropdown_entry_form').livequery(function()
	{
		var $form = $(this);
		
		$form.find('input[name="submit_save_back"] , input[name="submit_save_new"]').click(function()
		{
			//first validate
			if(!$form.validationEngine('validate'))
			{
				return false;
			}
			
			//Get the form data to be submitted as array
			var data = $form.serializeArray();
			
			//disable the submit button
			var b = $(this);
			b.attr('disabled' , 'disabled');
			
			//add submit button value to data going for submission
			data.push({ 'name' : b.attr('name') , 'value' : b.attr('value') });
			
			//Url to submit to
			var url = site_url( $form.attr('action') )
			
			$.ajax({
				'url' : url , 
				'data' : data ,
				'type' : 'POST' ,
				'dataType' : 'json' ,
				
				'success' : function ( p ) 
				{
					//enable the save button again
					b.attr('disabled' , false);
						
					var d = $form.data('dialog');
					
					//Entry successful
					if(p.status == 'SUCCESS')
					{
						if(typeof d != 'undefined')
						{
							//if there is a control holder ??
							if(typeof d.data('control_holder') != 'undefined')
							{
								//if there is a redraw function
								var redraw = d.data('control_holder').data('redraw');
								
								//If redraw function exists
								if($.isFunction(redraw))
								{
									//Redraw the control , passing a callback function
									redraw(function() 
									{ 
										d.data('control_holder').find('select').val(p.last_insert_id);
										$form[0].reset();
										
										//it was a free dialog , so remove it
										remove_dialog(d);
									});
								}
								else
								{
									remove_dialog(d);
								}
								
							}
							else
							{
								remove_dialog(d);
							}
						}
					}
					
					//Error messages
					if(p.status == 'ERROR')
					{
						
						var m = "Errors : \n";
						for(e in p.message.error)
						{
							m += p.message.error[e] + "\n";
						}
						
						alert(m)
					}
				}
			});
		})
	})
});
