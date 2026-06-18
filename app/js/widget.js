/*
	main.js , for some general purpose javascript functions
*/

/*
	@brief
	Error handler for ajax calls , creates an enterprise dialog box
*/
function ajax_error_handler( event , xhr , settings , error_thrown )
{
	//Unblock page if previously blocked
	unblock();
	
	/*
		If internet is disconnected then statusText , error_thrown will all be undefined
		please handler this more appropriately
	*/
	if(xhr.statusText != undefined && error_thrown != '' && error_thrown.length > 0)
	{
		/*
		var d = get_free_dialog();
		
		var html = '<b>errorThrown</b> <br /><br />' + error_thrown + 
		"<br /><br />" + 
		
		'<b>url</b> <br /><br />' + settings.url + 
		"<br /><br />" + 
		
		//'<b>data</b> <br /><br />' + settings.data + 
		//"<br /><br />" + 
		
		'<b>xhr.responseText</b> <br /><br />' + xhr.responseText + 
		"<br /><br />" + 
		
		'<b>xhr.statusText</b> <br /><br />' + xhr.statusText;
		
		d.html(html);
		d.dialog('option' , 'title' , 'Ajax Error');
		d.dialog('open');
		*/
	}
}

//On Load
$(document).ready(function() {
	
	//Initialise the widgets
	widget_init();
	
});

/*
	Function to call initialisation of all widgets
*/
function widget_init()
{
	init_autocomplete();
	init_datepicker();
	
	init_numeric();
	
	init_xmlcombo();
	init_ratiotext();
	init_tree_controls();
	
	init_dropdown();
	init_external();
	
	init_multi_entry();
//	init_nest_control();
	
	init_file_control();
	
	init_control_holders();
}

/*
	Show progress bar with certain value
*/
function progress(v)
{
	$( "#progressbar" ).progressbar({
		value: v
	});
}

/*
	@brief
	Initialiase the input control holder td tags
	
	@details
	They can redraw themselves
*/
function init_control_holders()
{
	$('.control_holder').livequery(function(i)
	{
		var elem = $(this)
		
		//Attach a redraw function to all control holders
		elem.data('redraw' , function(callback) 
		{
			
			var module = elem.attr('data-class')
			var control_name = elem.attr('data-control')
			
			var form_name = $('input[name="_form_name"]').val();
			
			
			
			//form_name must exist in the form
			/*
			if(form_name == 'undefined')
			{
				form_name = 'default';
			}
			*/
			
			var url = site_url( module + '/redraw/' + form_name + '/' + control_name )
			
			elem.css('background' , '#c00');
			
			$.ajax({
				'url' : url ,
				
				'success' : function(control)
				{
					elem.html(control);
					init_tree_controls();
					
					elem.animate( { backgroundColor: 'orange' }, 500).animate( { backgroundColor: 'white' }, 500);
					
					//Call the callback function and pass the td control holder as parameter
					if(typeof(callback) == 'function')
					{
						callback(elem);
					}
				} ,
				
				'error' : ajax_error_handler ,
			})
		})
	})
}



//Initialise auto complete on inputs
function init_autocomplete()
{
	$('input.autocomplete').each(function(i) {
		var elem = $(this)
		var view = $('#module-view').val()
		
		elem.autocomplete('autosuggest/view' , {
			extraParams : {  
				'field' : elem.attr('name') ,
				'table' : view
			} ,
			max:100 ,
			width:250 ,
			selectFirst : false ,
			delay:0
		})
	})
}
/*
	Check if controls in a multientry are dummy or not
*/
function is_dummy(elem)
{
	if($(elem).closest('.dummy_controls').length)
	{
		return true;
	}
	
	return false;
}




function make_xmlcombo(id)
{
	var elem = $('#_search_' + id)
	//Get current class name
	var class_name = $('#_class_name').val()
	var old_val = elem.val()
	
	elem.val('Please Wait');
	
	var url = site_url( class_name + '/input_gate/' + id + '/xml_data' )
	
	$.ajax({
		url: url ,
		
		dataType: 'xml' ,
		
		success: function(xmlResponse) 
		{
			var data = $('row' , xmlResponse).map(function() 
				{
					return {
						value: $('value', this).text() , //+ ", " + ($.trim($("countryName", this).text()) || "(unknown country)"),
						id: $('id', this).text()
					};
				}).get();
			
			//Autocomplete initialisation using jquery ui function
			
			//First remove autocomplete if it exists , so that multiple calls are OK like in xmlcombo input control
			elem.autocomplete('destroy')
			
			//Now make autocomplete
			elem.autocomplete({
				source: function(req, responseFn) 
				{
					var re = $.ui.autocomplete.escapeRegex(req.term);
						
					//Match with ignore case and starting with given expression
					var matcher = new RegExp( "^" + re, "i" );
							
					//Get the list of items that match the given request term
					var a = $.grep(data, function(item , index)
					{
						return matcher.test(item['value']);
					});
					
					responseFn( a );
				} ,
				
				//Search after atleast 1 letter is entered
				minLength: 1 ,
				
				//Dont wait to search
				delay:0 ,
				
				//	Select event handler
				select: function(event, ui) 
				{
					$('#'+ id).val(ui.item.id)
				}
			});
			
			var Tags = []
			
			for(var i = 0 ; i < data.length ; i++)
			{
				Tags[i] = data[i]['value']
			}
			
			elem.keypress(function(event) {
				//firefox workaround..
				if (!event.which && ((event.charCode || event.charCode === 0) ? event.charCode: event.keyCode)) {
					event.which = event.charCode || event.keyCode;
				}
				/*
					In firefox left right arrow are giving which = 0 hence we must return on that condition
				*/
				if(event.which == 0)
				{
					return true;
				}
				
				//var charCode = String.fromCharCode(event.which).toLowerCase();
				var charCode = String.fromCharCode(event.which)
				var search_val = this.value + charCode;
				var x = search_val.length - 1;
				var match;
				
				for (var i = 0; i < Tags.length; i++) 
				{
					//if (charCode == Tags[i][x] && Tags[i].indexOf(search_val) != -1) 
					/*
						if we want to match from starting of string then use charcode comparison too like above
					*/
					if(Tags[i].toLowerCase().indexOf(search_val.toLowerCase()) != -1) 
					{
						//alert(charCode + ' ' + Tags[i][x] + ' ' + search_val)
						match = true;
						//Break after a match is found , to avoid scanning the whole list
						break;
					}
				}
				//backspace functionality added!
				if (!match && event.which != 8) 
				{
					event.preventDefault();
					
					elem.animate({ backgroundColor: 'red' }, 40 , function() { elem.animate({ backgroundColor: 'white' }, 40 )} );
					
				}
			});
			
			elem.val(old_val)
		}
		//Success handler over
	})
	//Ajax over
}

/*
	@brief
	Initialise xmlcombo controls
*/
function init_xmlcombo()
{
	$('input.xmlcombo').each(function(i) 
	{
		var id = $(this).attr('id')
		make_xmlcombo(id)
	})
}

/*
	@brief
	Initialise ratiotext controls
*/
function init_ratiotext()
{
	$(".ratiotext").keyup(function(){
		source = $(this);
		parent = $(this).parents("table");
		$(".ratiotext", parent).not(source).each(function(){
			//Value for every ratiotext = typed_number/ratio_of_typed_input_field*ratio_of_respective_ratio_text
			$(this).val(Math.round($(source).val()/$(source).attr("data-ratio")*$(this).attr("data-ratio")*Math.pow(10,$(this).attr("data-roundoff")))/Math.pow(10,$(this).attr("data-roundoff")));
		})
	})
}


/*
	Function to redraw a control.
	Mostly used for redrawing drop down controls after they have been updated via some dynamic entry on form entry in a different module
*/
/*
function redraw(elem)
{
	var module = $(elem).attr('data-class')
	var control_name = $(elem).attr('data-control')
	
	//var url = module + '/redraw/' + id
	var url = site_url( module + '/redraw/' + control_name )
	
	var p = $(elem).closest('.control_holder')
	
	p.css('background' , '#c00');
	
	$.ajax({
		'url' : url ,
		
		'success' : function(control)
		{
			p.html(control);
			init_tree_controls();
			
			p.animate( { backgroundColor: 'orange' }, 500).animate( { backgroundColor: 'white' }, 500);
		} ,
		
		'error' : function(xhr , status , error)
		{
			alert(xhr.responseText)
			alert(xhr.statusText)
			//alert(error);
		}
	})			
}
*/
/*
function add_multi(to_copy) 
{
	to_copy = '#' + to_copy

	//function add_multi(to_copy) {
	//to_copy = $(this).parents('table').find($('#' + to_copy));

	
	elem = $(to_copy).find('tr:last')
	var newli = $("<tr>").html(elem.html())
	elem.parent().append(newli)
}
*/

/**
	If class add_multi buttons are clicked then create a new row in their parent table
	Trying to generalise the logic
*/
$(function() {

	$(".add_multi").click(function()
	{
		var b = $(this);
		var table = b.attr('rel');
		
		var to_copy = b.closest('table').find('table.' + table);
		
		//get the last row to clone
		var elem = $(to_copy).find('tr:last')
		
		var nrn = parseInt(elem.attr('data-row_number')) + 1;
		
		//create a new row
		var new_row = elem.clone();
		
		new_row.attr('data-row_number' , nrn)
		
		//Replace all occurences of row_number
		new_row.html(new_row.html().replace(/{row_number}/g , nrn));
		
		//add to table finally
		new_row.appendTo(to_copy)
	});
});

function remove_multi(to_remove) 
{
	
	//if($('#' + elem).find('tr').length == 1)
	if( $(to_remove).closest('tr.multientry_row').closest('table').find('tr').length == 1)
	{
		return
	}
	
	//Closest div parent
	$(to_remove).closest('tr').remove()
}


function add_multi_to_table(table_id) 
{
	var table = $('#' + table_id);
	
	//Store few things as static variable :)
	if(table.data('elem') == undefined)
	{
		table.data('elem' , $('#_controls_' + table_id).find('> table > tr , > table > tbody > tr') )
		table.data( 'elemhtml' , table.data('elem').html() )
		
		table.data('sumrow' , $('#' + table_id + ' tr.multientry_sum_row') )
	}
	
	var elem = table.data('elem');
	var elemhtml = table.data('elemhtml');
	
	
	
	var new_row = $('<tr class="multientry_row">').html(elemhtml)
	//var new_row = $('#_controls_' + table_id).find('> table > tr , > table > tbody > tr').clone()
	
	var rn = $('input[name=_row_number_' + table_id + ']')
	var nrn = parseInt( rn.val() ) + 1;
	rn.val(nrn)
	
	/*
	// Enable all child input tags
	new_row.find('input , select , textarea').each(function(i)
	{
		elem = $(this)

		//elem.attr('disabled' , false)

		var old_name = elem.attr('name');
		
		if(old_name != undefined)
		{
			var new_name = old_name.replace('{row_number}' , nrn)
			elem.attr('name' , new_name)
		}
		else
		{
			//alert( this.outerHTML );
		}
		
		if(elem.attr('id') != undefined)
		{
			elem.attr('id' , elem.attr('id').replace('{row_number}' , nrn));
		}
	})
	*/
	
	//Replace all occurences
	new_row.html(new_row.html().replace(/{row_number}/g , nrn));
	
	//$('#' + table_id).append( new_row )
	
	table.data('sumrow').before( new_row );
	
	update_counter(table_id);
	
	//return the new row , its important!!
	
	return new_row;
}

function update_counter(table_id)
{
	var count = $('#' + table_id).find('tr.multientry_row').length
	$('#_counter_'+table_id).html(count)
}

function multientryform_add(table_id) 
{
	var elem = $('#_controls_' + table_id)

	var new_row = $('<tr class="multientry_row">').html('<td>' + elem.html() + '</td>')
	
	var rn = $('input[name=_row_number_' + table_id + ']')
	var nrn = parseInt( rn.val() ) + 1;
	rn.val(nrn)
	
	//Enable all child input tags
	new_row.find('input , select , textarea').each(function(i)
	{
		//$(this).attr('disabled' , false)
		
		var old_name = $(this).attr('name');
		
		if(old_name != undefined)
		{
		
			var new_name = old_name.replace('{row_number}' , nrn)
			$(this).attr('name' , new_name)
		}
	})
	
	$('#' + table_id).append( new_row )
	
	var count = $('#' + table_id).find('> tr , > tbody > tr').length
	$('#_counter_'+table_id).html(count)
}

function remove_multi_from_table(to_remove , table_id)
{
	//Closest div parent
	$(to_remove).closest('tr').remove()
	
	update_counter(table_id);
}

/*
function remove_multi_from_table(to_remove , table_id)
{
	//Closest div parent
	$(to_remove).closest('tr').remove()
}
*/



/*
function enable_multi(checkbox , el)
{
	if($(checkbox).attr('checked') == false)
	{
		$('#'+el + ' input , #'+el + ' select').removeAttr("disabled");
	}
	else
	{
		$('#'+el + ' input , #'+el + ' select').attr("disabled","disabled");
	}
}
*/

/*
	This method is applied to forms
	Things to do before form submission
*/
function formSubmit( formId )
{
	var theForm = document.getElementById(formId); // get the form
	
	/*
	var cb = theForm.getElementsByTagName('input'); // get the inputs
	
	for(var i=0;i<cb.length;i++)
	{ 
		if(cb[i].type=='checkbox' && !cb[i].checked)  // if this is an unchecked checkbox
		{
			cb[i].value = 0; // set the value to "off"
			cb[i].checked = true; // make sure it submits
		}
	}
	*/
	
	return true;
}



/*
	Call back onchange of a select tag
	when the selection of a select tag changes , trigger a serverside function.
	It can return some "ui-change" code which is basically javascript and nothing else , or it may just process and return nothing
	
*/

function control_callback(tag , callback_function)
{
	//Store in global scope
	callback_control = tag
	
	//Get the callback function either class/method
	//var callback_function = $(tag).attr('data-callback')
	var url = site_url ( [ callback_function , $(tag).val() ] )
	
	//Get the script and execute it. This is a Jquery function to read the script and execute it.
	$.getScript(url);
}

/*
	Load the content of child dropdown of a dicombo , by using value from parent
*/
function dicombo_load(elem)
{
	var class_name = $(elem).attr('data-class');
	var field = $(elem).attr('data-control');
	
	var url = site_url( [class_name , 'input_gate' , field , 'dicombo_load'] )
	
	$('#' + field).html('')
	$.ajax({
		'url' : url , 
		
		'data' : { 'filter' : $(elem).val() } ,
		
		'success' : function (output , textStatus , jqXHR) 
		{
			$('#' + field).html(output);
		} ,
		
		'error' : ajax_error_handler
	})
}

function drilldown_load(elem)
{
	var table = $(elem).attr('data-table');
	var value = $(elem).val();
	var parent = $(elem).parent();
	var class_name = $(parent).attr('data-class');
	var field = $(parent).attr('data-control');
	
	var url = site_url( class_name + '/input_gate/' + field + '/drilldown_load' )
	
	$.ajax({
		'url' : url , 
		'data' : { 'table' : table, 'value': value} ,
		'success' : function (output) 
		{
			$(parent).html(output)
		}
	})
}

/*
function set_tree_value(event , $name , $value)
{
	var e = (typeof event !== 'undefined')? event : window.event;
	
	$('#' + $name + '_tree li label').css({'border' :'none' , 'background' : '#fff'})
	
	$li = $('#'+$name+'_tree_' + $value)
	
	$li.css({'border' :'1px solid #000' , 'background' : '#ccc'})
	
	$('input[name='+$name+']').val( $value )
	
	//Stop even propagation
	e.cancelBubble = true;
	if (e.stopPropagation) e.stopPropagation();
}
*/


function update_section(elem , params)
{
	var get_data = {}
	var controller = ''
	
	var pa = params.split('&')
	var ka = {}
	var t , n , v;
	
	for(i = 0; i < pa.length ; i++)
	{
		t = pa[i].split('=')
		n = t[0]
		v = t[1]
		
		ka[n] = v
	}
	
	$(elem).closest('div.mini_box').find('input.mini_data').each(function(elem)
	{
		n = $(this).attr('name')
		v = $(this).attr('value')
		get_data[n] = v
		
		if(n == 'controller')
		{
			controller = v
		}
	})
	
	for(a in ka)
	{
		get_data[a] = ka[a]
	}
	
	url = site_url( controller + '/update_section' )
	$.ajax({
		'url' : url , 
		'data' : get_data ,
		'success' : function (output) 
		{
			//ADd new content
			$(elem).closest('div.mini_box').html(output)
			
			//Color the rows
			color_report_table()
			
			//Re-initialise the bulk menus
			init_bulk_menu()
		}
	})
}

function stop_event(event)
{
	var e = (typeof event !== 'undefined')? event : window.event;
	e.stopPropagation();
}

function update_mirror($select_tag)
{
	var $mirror_div = '#' + $select_tag + '_mirror';
	var $val = $('#' + $select_tag + ' option:selected').attr('data-mirror');
	$($mirror_div).html($val)
}

function add_pos_row(table_id , selector)
{
	var selector_val = $('select[name='+selector+']').val();
	
	var selector_text = $('select[name='+selector+']').find('option[value='+selector_val+']').html()
	
	
	var elem = $('#_controls_' + table_id).find('> table > tr , > table > tbody > tr')
	var new_row = $('<tr class="multientry_row">').html(elem.html())
	
	var t = new_row.find('input[name=' + selector + '[]]').parent()
	t.html(t.html() + selector_text)
	new_row.find('input[name=' + selector + '[]]').val(selector_val)
	
	
	//Enable all child input tags
	new_row.find('input').attr('disabled' , '')
	new_row.find('select').attr('disabled' , '')
		
	$('#' + table_id).append( new_row )
	
	var count = $('#' + table_id).find('> tr , > tbody > tr').length - 1
	$('#_counter_'+table_id).html(count + ' Entries')
}

// Function to Fetch Some DB values via Ajax and ajax_fill them
function ajaxFill(elem) 
{
	control_name = $(elem).attr('data-control');
	
	cols_data = $('input[name=' + control_name + ']').attr('data-cols');
	table_data = $('input[name=' + control_name + ']').attr('data-table');
	where_val_data = $('input[name=' + control_name + ']').attr('value');
	
	data = {cols: cols_data, table: table_data, where: control_name, where_val: where_val_data}
	
	// Make an Ajax Request to Fetch the Values
	$.post(site_url( 'ajax/get_db_data' ), data, function(data){

		// For loop over the JSON array and fill the respective INPUT FIELDS
		$.each(data, function(k, v) 
		{
			if(v.length == 0) 
			{
				$('input[name=' + k + ']').val(v).attr('readonly', false);
			}
			else{
				$('input[name=' + k + ']').val(v).attr('readonly', true);
			}
		});

	}, "json");
}



/* Nest control */
/*
function init_nest_control()
{
	$(".nestcontrol").checkTree({
		/*
		// You can add callbacks to the expand, collapse, check, uncheck, and  halfcheck
		// events of the tree. The element you use as the argument is the LI element of
		// the object that fired the event.
		onExpand: function(el) {
			console.log("expanded ", el.find("label:first").text());
		},
		onCollapse: function(el) {
			console.log("collapsed ", el.find("label:first").text());
		},
		onCheck: function(el) {
			console.log("checked ", el.find("label:first").text());
		},
		onUnCheck: function(el) {
			console.log("un checked ", el.find("label:first").text());
		},
		onHalfCheck: function(el) {
			console.log("half checked ", el.find("label:first").text());
		}*/
		/*
		// You can set the labelAction variable to either "check" or "expand" 
		// to change what happens when you click on the label item.
		// The default is expand, which expands the tree. Check will toggle
		// the checked state of the items.
		labelAction: "expand"
		*/
		/*
		// You can also change what happens when you hover over a label (over and out)
		onLabelHoverOver: function(el) { alert("You hovered over " + el.text()); },
		onLabelHoverOut: function(el) { alert("You hovered out of " + el.text()); }
		*/
	/*});
}*/

