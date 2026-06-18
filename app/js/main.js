/*
	Viraat Form Framework
	
	main.js , for some general purpose javascript functions
	Developers : 
	* Prasshhant Pugalia
	* Puneet Pugalia
	
	Email : info@omikron.in
	Url : www.omikron.in
*/

//On Load
$(document).ready(function() {
	init();
	
	//Check login status every 60 seconds or 1 minute
	checklogin = setInterval("check_login()" , 60000);
	
	/*
		Global Ajax Success handler
		1. Check if response is LOGIN , in that case redirect to login page
	*/
	$(document).ajaxSuccess(function(event , xhr , settings)
	{
		//Need to relogin
		if(xhr.responseText == 'LOGIN')
		{
			//Redirect to login page pal , only if current page is not authentication/login
			window.location.replace(site_url('authentication/login'));
			return false;
		}
	});
	
	//Global Ajax error handler
	$(document).ajaxError(ajax_error_handler);
});

function init() 
{
	//Initialise the drop down menus
	// make_menu();
	init_input_controls();
	
	$(".stepfadein").children().hide('fast');
	(function stepfadein(elem){
		elem.fadeIn('3000', function(){
			elem.next().length && stepfadein(elem.next())
		})
	})($(".stepfadein").children().first());
	
	//$("#entry_form").validationEngine({'promptPosition' : "topLeft"});
	//$("#entry_form").validationEngine('attach');
	
	$('#info_box').dialog({
		autoOpen: false , 
		height: 400 , 
		zIndex: 0 , 
		width:'90%' , 
		modal:true 
	});
	
	//$('#show_search').click( function(){ $('#search_box').toggle() } );
	
	//Fixed table headers in views
	$('table.report').fixedtableheader()
	
	color_report_table()
	
	/*
		Input form pages
		The tabs li
	*/
	$('#input_page_h li').live('click' ,function() 
	{ 
		$current_li = $(this)
		$parent = $current_li.parents(".tabbed_pages");
		
		$('#input_page_h li', $parent).removeClass('active');
		$('div.input_page', $parent).hide(); 
		$('div.input_page', $parent).eq($('#input_page_h li', $parent).index(this)).show(); 
		
		$current_li.addClass('active')
	});
	
	$('#dashboard_content #input_page_h li').unbind("click");
	
	//.tabbed is the class applied to the UL(navigation)
	$('.tabbed li').click(
		function() 
		{
			parent = $(this).parent() //the UL = parent of the LI
			li = $(this) // the clicked LI
			
			parent.children(".active").removeClass('active');
			parent.next().children().hide();
			
			parent.next().children().eq(parent.children().index(li)).show(); 
			li.addClass('active')
		}
	);
	$('.tabbed li:first').trigger("click");
	
	
	$('h1.input_section_h').click(function () { $(this).next ('div').slideToggle(); });
	
	
	/* REMOVED BY PUNEET PUGALIA AS HANDLES NEED NOT BE CHANGED WHEN CLICKED TO COLLAPSE THE FORM
	$('div.input_section').click(function() 
	{
		$(this).children('h1').removeClass('input_section_h_high')
		$(this).children('h1').addClass('input_section_h')
		
		$(this).children('h1').addClass('input_section_h_high')
		$(this).children('h1').removeClass('input_section_h')
	})
	*/
	
	$('div.bulk_action_form , div.hidden_form').each(function()
	{
		var $title = $(this).attr('data-title');
		$(this).dialog({zIndex:100 , height:'auto' , width:'auto' , title: $title , modal:true ,autoOpen: false })
	})
	
	
	//Make the dashboard elements draggable
	/* Enable this code only after the sortable DB code has been written.
	$(".dashboxes ul, .countbox ul").sortable({
		revert: true ,
		sort: function(event, ui) {
			if($(ui.helper).children(".dashcontent").length != 0)
			{
				$(ui.helper).children(".dashcontent").addClass("shadow")
			}
			else
			{
				$(ui.helper).addClass("shadow")
				$(ui.helper).children(".actions").css("opacity", 0);
			}
		}, 
		stop: function(event, ui) 
		{  
			if($(ui.item).children(".dashcontent").length != 0)
			{
				$(ui.item).children(".dashcontent").removeClass("shadow")				
			}
			else
			{
				$(ui.item).removeClass("shadow")			
			}
			//Save the new sequence of dashboard widgets
		}
	});
	*/
	
	//$('input[type=text]').capitalize();
	
	$('.actions_parent').hover(function() { 
		$(this).find('.actions').toggle() 
	})
	
	init_bulk_menu()
	
	/*
		@brief
		Search fields for individual columns
	*/
	$('.column_search').keypress(function(e)
	{
		//If enter key is pressed
		if(e.keyCode == 13)
		{
			var $term = $(this).val();
			var $class = $(this).attr('data-class');
			var $field = $(this).attr('data-field');
			var $cmode = '';
			
			var url = site_url([$class , 'search?term=' + $term + '&fields[]=' + $field + '&cmode=' + $cmode + '&_search_type=quick']);
			
			window.location.href = url;
		}
	})
	
	$('a[data-hotkey]').each(function()
	{
		var hotkey = $(this).attr('data-hotkey')
		var elem = $(this)
		//elem.html(elem.html() + '[' + hotkey + ']' )
		$(document).bind('keydown', hotkey, function() { window.location = elem.attr('href'); } )
	})
	
	
	//Toggle "Edit | Delete" or other action links/buttons
	$(".countbox li, .bookmarks li").hover(function(){
		$(this).find(".actions").show();
	}, 
	function(){
		$(this).find(".actions").hide();
	})
	
	//Toggle Search fields
	//$("#quick_search_field .box input").attr("disabled", "disabled")
	
	$(".quicksearch #term").focus(function(){
		$("#quick_search_field").show();
	});
	
	$(".quicksearch #term").keyup(function(){
		$(this).val() == "" ? $("#quick_search_field").hide() : $("#quick_search_field").show();
	})
	
	/*
	$("#quick_search_field #selectall").click(function(){
		$(".selectterm").attr("checked", $(this).attr("checked"));
		if($(this).attr("checked")) $("#quick_search_field .box input").attr("disabled", "disabled")
		else $("#quick_search_field .box input").attr("disabled", "")
	})
	*/
	
	$("#quick_search_field .box span").click(function(){
		if($(this).prev().attr("disabled") == false)
		{
			if($(this).prev().attr("checked")) value = false;
			else value = "checked";
		
			$(this).prev().attr("checked", value);
		}
	})
	$("#quick_search_field .cross").click(function(){$("#quick_search_field").hide();});
	
	//Apply placeholder plugin
	//$("input:text[placeholder!=''],input:password[placeholder!=''],textarea[placeholder!='']").placeholder({className : 'placeholder'})
	/*
	$("input:text[placeholder!='']:not(:disabled),input:password[placeholder!='']:not(:disabled),textarea[placeholder!='']:not(:disabled)").each(function()
	{
		if(!is_dummy(this))
		{
			$(this).updnWatermark();
		}
	})
	*/
	/*
	Calendar page JS
	*/
	
	$("#calendar_index .colorindex").click(function(){
		color = $(this).attr("rel");
		$("#calendar ." + color).slideToggle();
		$(this).parent("li").toggleClass("translucent");
	})
	
	/*
		Change Views JS
	*/
	$(".change_view").change(function(){
		url = $(".change_view option:selected").attr("data-url");
		window.location = url;
	})
	
	/*
		Select transfer JS
	*/
	$(".insert").click(function(){
		$(this).parents(".select_view_fields").find(".from option:selected").remove().appendTo(".to");
		
		return false;
	})
	$(".remove").click(function(){
		$(this).parents(".select_view_fields").find(".to option:selected").remove().appendTo(".from");
		
		return false;
	})
	$(".up").click(function(){
		parent = $(this).parents(".select_view_fields");
		selected = parent.find(".to option:selected");
		previous = parent.find(".to option:selected").first().prev();
		if(previous.length) { selected.remove().insertBefore(previous); }
		return false;
	})
	$(".down").click(function(){
		parent = $(this).parents(".select_view_fields");
		selected = parent.find(".to option:selected");
		next = parent.find(".to option:selected").last().next();
		if(next.length) { selected.remove().insertAfter(next); }
		return false;
	})
	
	$(".custom_view").submit(function(){
		custom_view = $(this);
		hidden_inputs = "";
		custom_view.find(".to option").each(function(){
			hidden_inputs += "<input name='view_fields[]' type='hidden' value='"+$(this).val()+"'/>";
		})
		custom_view.append(hidden_inputs);
	})
	


	
	
	/**auto charting. Experimental**/
	/* submit based autocharting*/
	/*
	$(".autochart").submit(function(){
		keyword = $(this).find(".suggest").val() > $(this).find(".original").val() ? $(this).find(".suggest").val() : $(this).find(".original").val()
		url = "page/charts?string="+keyword;
		
		$.getScript(url, function(data) {
			if(data.indexOf('<table>') != -1)
			{
				$("#target").append(data);
			}
		});
		
		return false;
	})
	*/
	var autochart_keywords = new Array(
	'daily', 'monthly', 'yearly', 'quarterly', 'weekly',
	'over', 'by', 'for', 'where', 'in', 
	'pie', 'column', 'distribution', 'bar', 'spline', 'line', 'area', 'areaspline', 'stacked', 
	'top', 'highest', 'best', 'bottom', 'worst', 'lowest', 'total', 
	'sales', 'transactions');
	
	autochart_keywords = autochart_keywords.concat(controller_keywords);
	
	$(".autowrite .original").keyup(function(e){
		parent = $(this).parents(".autowrite");
		suggest = parent.find('.suggest');
		if((e.keyCode >= 48 && e.keyCode <= 90) || e.keyCode == 8 || e.keyCode == 46 || e.keyCode == 32)
		{
			string = $(this).val();

			characters = string.split('');
			lastchar = characters[(characters.length - 1)];

			words = string.split(' ');
			lastword = words[(words.length - 1)];

			if(lastchar == ' ')
			{
				guess = '';
			}
			else
			{
				if(lastword.length > 0)
				{
					guess = '';
					for(i = 0; i < autochart_keywords.length; i++)
					{
						if(autochart_keywords[i].indexOf(lastword) == 0)
						{
							guess = autochart_keywords[i];
							break;
						}
					}
					suggestion_words = words;
				}
			}
			if(guess) suggestion_words[(suggestion_words.length - 1)] = guess;
			else suggestion_words = words;
			
			suggestion = suggestion_words.join(' ');
			
			if(suggestion != suggest.val())
			{
				$(suggest).val(suggestion).trigger('change');
			}
		}
	})
	
	$(".autochart .suggest").change(function(){
		keyword = $(this).val();
		
		$(".dashcontent .heading").html(keyword.charAt(0).toUpperCase() + keyword.slice(1));
		
		url = "page/charts?string="+keyword;

		$.getJSON(url, function(data) {
			$("#target").html(data.chart);
			$("#debug").html(data.debug);
			//$("#chart_code").html(data.chart.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'));
		});
	})
	
	$(".autowrite .suggest").focus(function(){
		parent = $(this).parents('.autowrite');
		$(parent).find('.original').val($(this).val()).focus();
	})
	
	$('.html-editor').livequery(function()
	{
		if($(this).ckeditor)
		{
			$(this).ckeditor();
		}
	});
	
	//var ck_editor = $('.html-editor').length;
	//if(ck_editor > 0) $('.html-editor').ckeditor();
	
	
	
	/**Test tutorial stuff. Experimental**/
	/*
	setTimeout(autohelp, 500);
	
	function autohelp(){
		i = 0;
		elements = new Array()
		helps = new Array()
		$("#menu li").each(function(){
			tutor = $(this).attr("data-tutor");
			if(tutor)
			{
				elements[i] = $(this)
				helps[i] = tutor
				i++;
			}
		})
		$("body").append("<div class='helpbox'>This is Auto Help. Please site silently and enjoy the software tour.</div>")
		i = 0; 
		setTimeout(function cont(){ if(i < helps.length){ helpdump(i); setTimeout(cont, 2500); } }, 2500);
	}
	
	function helpdump(index)
	{
		$(".helpactive").removeClass("helpactive")
		$(elements[index]).addClass("helpactive")
		$(".helpbox").html(helps[index]);
		i++
	}
	*/
	
	
	$('.tooltip_holder').each(function()
	{
		var text = $(this).find('.tooltip_text').html();
		if(text.length)
		$(this).simpletip({
			
			// Configuration properties
			content: text ,
			fixed: true ,
			position:'right bottom' ,
		});
	});
           
	          /*
	$('table.report img').each(function()
	{
		var img = $(this);
		if(img.src)
		{
			img.src = img.src + '?unique=' + new Date().valueOf();
		}
	});	       
	*/
	
	$("form input[type=submit]").live('click' , function() {
    	
    	$("input[type=submit]", $(this).parents("form")).removeAttr("clicked");
    	
    	$(this).attr("clicked", "true");
    	
    	//Disable button after click , to avoid further clicks
    	/*$(this).attr('disabled' , 'disabled');*/
	});
	
	//Date range selector on cumulation and view pages
	$(".date_control_dropdown").trigger("change");
	$(".date_control_dropdown").change(function(){
		$(this).parents(".date_control").find("input[name='fields[]']").val($(this).val());
	});
	
	/*
		Message center tab
	*/
	$('ul.message_center span.title').click(function()
	{
		$(this).siblings('.content').toggleClass('show');
		
		if( $(this).siblings('.content').hasClass('show') )
		{
			var message_id = $(this).siblings('input').val();
			
			//mark message as read if opened once
			silent_call('message_center/mark_read/' + message_id);
		}
	});
}

$('form.no_resubmit').livequery(function()
{
	var $form = $(this);
	
	//Jquery Form validation
	$form.validationEngine({'promptPosition' : "topLeft"});
	$form.validationEngine('attach');
	
	$form.submit(function(e)
	{
		/*
			Check if submission has been triggered once, if so then stop submission
		*/
		if( $form.data('submitted') == true )
		{
			//Stop other event handlers
			e.stopImmediatePropagation();
			return false;
		}

		/*
			First validate
		*/
		if( !$form.validationEngine('validate') )
		{
			//Stop other event handlers
			e.stopImmediatePropagation();
			return false;
		}
		
		$form.data('submitted' , true);
		$form.find('input[type=submit]').attr('readonly' , 'readonly');
		
		return true;
	});
	
	/*
		Method to restore the submittability of the form
	*/
	$form.data('restore_submission' , function() 
	{
		$form.data('submitted' , false);
		$form.find('input[type=submit]').attr('readonly' , false);
	});
});


function init_input_controls()
{
	init_view_tables()
}

/**
	Initialise the view page tables
*/
function init_view_tables()
{
	$('span.context_menu_on').live('click' , function(e)
	{
		var elem = $(this).next()
	
		//Display the next element thats the menu
		elem.toggle();
		
		if(elem.css('display') == 'block')
		{
			var row = elem.closest('tr.rset_row');
			
			row.addClass('selected_row')

			row.find('input.row_selector').attr( 'checked' ,  row.hasClass('selected_row') );
		}
		
		//Hide all other popups
		hide_all_popups()
		
		if(elem.css('display') == 'none')
		{
			hide_context_popup(elem)
		}
		/*
			If the element has been displayed
		*/
		else
		{
			//Shift up
			/*$(this).parent().parent().css('z-index', 4)*/
			$(this).parent().css('z-index', 3)
			
			$(this).css('z-index', 4)
			elem.css('z-index', 3)
			
			elem.addClass('visible_popup')
			$(this).addClass('active')
			$(this).parent().addClass('context_menu_active')
		}
		
		elem.click(function(e)
		{
			e.stopImmediatePropagation();
		})
		
		e.stopImmediatePropagation();
	})
	
	$(document).click(function() 
	{ 
		//Hide all context popups if the document is clicked anywhere
		hide_all_popups()
	});
	
	$(document).keydown(function(e) 
	{ 
		//Hide all context popups if ESC button is pressed
		if(e.keyCode == 27)
		{
			hide_all_popups()
		}
	});
}

function hide_context_popup(popup)
{
	var p = $(popup)
	p.hide()
	p.removeClass('visible_popup')
	p.prev().removeClass('active')
	p.parent().removeClass('context_menu_active')

	//Shift down
	p.prev().css('z-index', 0)
	p.css('z-index', 0)

	/*p.parent().parent().css('z-index', 0)*/

	p.parent().css('z-index', 0)
}

/*
	Method to hide all popups
*/
function hide_all_popups()
{
	$('.visible_popup').each(function()
	{
		if($(this).prev().hasClass('context_menu_on'))
		{
			hide_context_popup(this)
		}
		else
		{
			$(this).hide()
		}
	})
}

/**
	Make rows blue when clicked and similar stuffs are setup here
*/
function color_report_table()
{
	/*
	$('table.report').each(function(index) 
	{
		//to avoid fixedtableheader
		if($(this).find('tr').length > 1)
		{
			makeResizable($(this));

		}
	});
*/
	
	$('table.report tbody > tr:odd, .dashboxes ul li table tbody > tr:odd, .alternate li:odd, .alternate tr:odd').addClass('grey')
	$('table.report tbody > tr:even, .dashboxes ul li table tbody > tr:even, .alternate li:even, .alternate tr:even').addClass('white')
	
	$('table.report > tbody > tr , table.report > tr , .dashboxes ul li table tr, .alternate li, .alternate tr').hover(
		function()
		{
			if(!$(this).hasClass("selected_row"))
			{
				$(this).addClass("hovered_row"); 
			}
		}, 
		function()
		{
			$(this).removeClass("hovered_row")
		}
	)
	//Onlyt the tbody, tr directly under table.report
	$('table.report > tbody > tr:not(.summation)').live('click' , function() 
	{
		
		var row = $(this);
		row.css("background", "").toggleClass('selected_row');

		var a = row.hasClass('selected_row');

		row.find('input.row_selector').attr('checked', a);
		
		//Update master selector based on currently selected checkboxes
		var all = true;
		
		row.closest('table').find('input.row_selector').each(function()
		{
			all = all && $(this).is(':checked');
		})
		
		row.closest('table').find('.all_selector').attr('checked' , all);
	});
}

function init_bulk_menu()
{
	$('.bulk_action div').click(
		function(e) {
			$(this).parent().find('.drop').toggle()
			e.stopPropagation(); 
		}
	)
	$('.bulk_action .drop').click(
		function(e)
		{
			e.stopPropagation();
		}
	)
	$(document).click(function() 
	{ 
		$('.bulk_action .drop').hide();

		/*$('#session_information').hide();  */
	});
}

/*
//Make the menus
function make_menu()
{
	$('#menu li').hover(function() 
	{
		var ul = $(this).children('ul, div').css('display' , 'block')
	} ,
	function() 
	{
		var ul = $(this).children('ul, div').css('display' , 'none')
	}
	)
}
*/

/*
	Change the wrap properties of a table
*/
function wrap()
{
	var table = $('table.report');
	//Toggle the class
	table.toggleClass('nowrap')
	
	//Change the checkbox state also , according to class
	$(".checkbutton").children('input').attr("checked", table.hasClass('nowrap'));
	
	//Recreate fixed table headers
	table.fixedtableheader();
	
	makeResizable(table);
}

/*
function show_percent()
{
	$('span.percentage').toggle()
	$('table.report').fixedtableheader()
}
*/

/*
	Toggle the selection of all checkboxes in a display table
*/
function select_all_ids(selector)
{
	//Mark/Unmark all rows of the table within which the selector is
	$(selector).closest('table').find('input[type="checkbox"][name="id[]"]').attr('checked', $(selector).is(':checked'))
	
	//Now mark all rows as selected_row or non-selected_row after selection
	$(selector).is(':checked') ? $(selector).closest('table').find('tbody tr:not(.summation)').addClass('selected_row') : $(selector).closest('table').find('tbody tr').removeClass('selected_row')
	
}

/*
	Bulk form submission , without a custom form :)
	Direct link click
	There can be a confirmation if configured from controller
*/
function bulk_submit(elem , mode)
{
	var a = $(elem)
	
	//Take a row or the whole div , this is to find the checkboxes selected thats all
	if(mode == 'row')
	{
		var input_holder = a.closest('tr.rset_row');
	}
	//on detailed view page
	else if(mode == 'detailed_view')
	{
		var input_holder = a.closest('div');
	}
	//over whole table
	else
	{
		var input_holder = $('#data_grid');
	}
	
	var $class = a.attr('data-class');
	var label = a.attr('data-label');
	var func = a.attr('data-method');
	
	if(func == "mass_mail")
	{
		open_mass_email_form();
		return false;
	}
	
	var $confirm = a.attr('data-confirm');
	
	//Get the form which is used for bulk submission
	var $form = $('#bulk_' + $class);
	
	if( $confirm == 'no' || confirm( 'Are you sure you want to ' + label) )
	{
		//Also shift the bulk action name and bulk value
		$form.find('input[name=bulk_action]').val(func);
				
		//Now shift all the input elements from the data grid inside this form :)
		input_holder.find('input, select, textarea').clone().appendTo($form)
				
		$form.submit();
	}
}

/*
	Bulk submit with custom form , With Selected Menu options
*/
function bulk_submit_with_form(elem , $class , func)
{
	var a = $(elem);
	
	var bulk_form_div = a.closest('div.bulk_action_form');
	var mode = bulk_form_div.data('mode');
	var original_link = bulk_form_div.data('elem');
	var b = $(original_link);
	
	//alert(a.clone().wrapAll("<div/>").parent().html());
	
	//Confirm before submitting
	if(!confirm('Are you sure you want to continue'))
	{
		return false
	}
	
	//id of form to be submitted , php class name is also suffixed to identify
	var $form = $('#bulk_' + $class);
	
	//First shift the input fields of the bulk form into the view table form
	bulk_form_div.find('input, select, textarea').appendTo($form)
		
	//Take a row or the whole div
	var input_holder = (mode == 'row') ? b.closest('tr.rset_row') : $('#data_grid');
	
	//Add a copy , not the original controls :) , otherwise they shall vanish and give a bad ui effect
	input_holder.find('input, select, textarea').clone().appendTo($form);
	
	//Also shift the bulk action name and bulk value
	$form.find('input[name=bulk_action]').val(func);
		
	$form.submit();
}
/*
	Open a bulk action form
*/
function bulk_open_form(elem , func , label , mode)
{
	var bulk_form_div = $( '#bulk_' + func );
	
	bulk_form_div.dialog({title : label});
	bulk_form_div.dialog('open');
	
	bulk_form_div.data('mode' , mode);
	bulk_form_div.data('elem' , elem);
}

/**
	Open a email form when a email is clicked in view table
	This is for single
	
	Input : send_to email and send_to_id
*/
function open_email_form( send_to , send_to_id )
{
	/*
	var $hidden_input = "<input type='hidden' class='email_to_id' name='id[]' value='"+send_to_id+"' />";
	
	$('#email_form').dialog('open');
	
	$(".email_to_id").remove();
	$('#email_form textarea[name=email_to]').val(send_to).after($hidden_input);
	
	//Ckeditor hack. CKs don't work in modal. Clicking the New Page button in the editor makes it work. Hence the trigger.
	$(".cke_button_newpage").trigger("click");*/
	

	open_email_form2([send_to_id]);
}

/**
	When Send email is clicked from bulk action > Send Email
*/
function open_mass_email_form(ids)
{
	/*
	var email_address = [];
	var email_ids = $('#data_grid input[name=_email_ids]');
	
	$email_count = $(".selected_row").length;
	
	$hidden_inputs = "";
	*/
	var ids = [];
	$(".selected_row .row_selector").each(function()
	{
		$value = $(this).val();
		//$hidden_inputs += "<input type='hidden' name='id[]' value='"+$value+"' />";
		ids.push($value);
	});
	open_email_form2(ids);
	/*
	$('#mass_email_recipients').html('<p>' + $email_count + ' People' + $hidden_inputs + '</p>');
	
	$('#mass_email_form').dialog('open');
	
	//Ckeditor hack. CKs don't work in modal. Clicking the New Page button in the editor makes it work. Hence the trigger.
	$(".cke_button_newpage").trigger('click');
	*/
}

/*
open the mail form for both single and bulk emails
*/
function open_email_form2(ids)
{
	var email_address = [];
	
	//number of rows selected
	var $count = ids.length;
	
	var $hidden_inputs = "";
	
	//$(".selected_row .row_selector").each(function()
	for(i in ids)
	{
		var id = ids[i];
		//$value = $(this).val();
		$hidden_inputs += "<input type='hidden' name='ids[]' value='" + id + "' />";
	}
	
	$('#mass_email_recipients').html('<p>' + $count + ' People' + $hidden_inputs + '</p>');
	
	$('#mass_email_form').dialog('open');
	
	//Ckeditor hack. CKs don't work in modal. Clicking the New Page button in the editor makes it work. Hence the trigger.
	$(".cke_button_newpage").trigger('click');
}


//Mousedown used because click will remove foxus from active input
$(".tag").mousedown(function(e){
	tag = $(this).html();
	
	//Find the input/textarea which has focus
	if($(":focus").length)
	{
		textbox_id = $(":focus").attr("id");
		insertAtCaret(textbox_id,tag);
	}
	else
	{
		for(var instanceName in CKEDITOR.instances) 
		{
			if( CKEDITOR.instances[instanceName].focusManager.hasFocus )
			{
				textbox_id = instanceName;
				CKEDITOR.instances[instanceName].insertText(tag);
			}
		}
	}
	
	return false;
})

$(".tag").click(function(e){
    return false;
})

/*
	 function to insert text at curstom postion

	 in email form
*/
function insertAtCaret(areaId,text) 
{
	var txtarea = document.getElementById(areaId);
	var scrollPos = txtarea.scrollTop;
	var strPos = 0;
	var br = ((txtarea.selectionStart || txtarea.selectionStart == '0') ? 
		"ff" : (document.selection ? "ie" : false ) );
	if (br == "ie") { 
		txtarea.focus();
		var range = document.selection.createRange();
		range.moveStart ('character', -txtarea.value.length);
		strPos = range.text.length;
	}
	else if (br == "ff") strPos = txtarea.selectionStart;
	
	var front = (txtarea.value).substring(0,strPos);  
	var back = (txtarea.value).substring(strPos,txtarea.value.length); 
	txtarea.value=front+text+back;
	strPos = strPos + text.length;
	if (br == "ie") { 
		txtarea.focus();
		var range = document.selection.createRange();
		range.moveStart ('character', -txtarea.value.length);
		range.moveStart ('character', strPos);
		range.moveEnd ('character', 0);
		range.select();
	}
	else if (br == "ff") {
		txtarea.selectionStart = strPos;
		txtarea.selectionEnd = strPos;
		txtarea.focus();
	}
	txtarea.scrollTop = scrollPos;
}

function open_mail_client()
{
	var url = 'mailto:' + $('#email_form input[name=email_to]').val() + '?subject=' + $('#email_form input[name=email_subject]').val() + '&body=' + $('#email_form textarea[name=email_message]').val()
	
	document.location.href = url
}

/*
	Method to format a number
	Input 5412656 
	Output 54,12,656 
	Output 5,412,656
*/
function format_number(amount)
{
	amount = amount + '';
	var delimiter = ','; // replace comma if desired
	
	var mg = parseInt(locale_data['mon_grouping']);
	//Default monetory grouping
	if(mg == 0)
	{
		mg = 3;
	}
	
	var a = amount.split('.' , 2)
	
	var d = a.length == 2 ? a[1] : '';
	
	var i = parseInt(a[0]);
	
	if(isNaN(i)) 
	{ 
		return ''; 
	}
	
	var minus = '';
	if(i < 0) 
	{ 
		minus = '-'; 
	}
	i = Math.abs(i);
	var n = new String(i);
	var a = [];
	
	var pos = 3;
	
	while(n.length > pos)
	{
		var nn = n.substr(n.length - pos);
		a.unshift(nn);
		n = n.substr(0 , n.length - pos);
		

		pos = mg
	}
	
	if(n.length > 0) 
	{ 
		a.unshift(n); 
	}
	
	//Join all parts
	n = a.join(delimiter);
	
	amount = d.length < 1 ? n : (n + '.' + d)
	
	//Attach minux sign if any
	amount = minus + amount;
	
	return amount;
}

// Form Validation Error Msg Callouts overlays the CSS Menu. Need to fix this!
$('#menu').live('mouseenter', function() 
{
	$('.formError').css('z-index', '5');
});

// Sort Nested Sets Dropdown Alphabetically
// $('select.nestedsets.alpha-sort option').sortElements(function(a, b)
// {
// 	return parseInt($(a).attr('data-lft')) > parseInt($(b).attr('data-lft')) ? 1 : -1;
// });

/**
	@brief
	Function used on RBAC permission setting page
*/
/*
function select_rbac_method(elem)
{
	var ids = $(elem).attr('data-ids');
	var $check = $(elem).is(':checked');
	
	ids = ids.split(',');
	
	for(i in ids)
	{
		var id = ids[i];
		
		var $name = 'method[' + id + ']';
		var a = '#method_' + id ;
		
		$(a).attr('checked' , $check);
	}
}
*/
/**
	In the Actions > Import box , when format is changed then options can change
*/
function import_format_changed(elem)
{
	var select_tag = $(elem);
	var value = select_tag.val();
	
	if(value == 'other')
	{
		select_tag.siblings('#import_specs').css('display' , 'block');
	}
	else
	{
		select_tag.siblings('#import_specs').css('display' , 'none');
	}
}

/**
	@brief
	Show secondary boxes on view tables
	This is a new addition
*/
function show_secondary_box(controller , secondary_module , primary_id)
{
	var url = site_url (controller + '/show_secondary_box/' + secondary_module + '/' + primary_id );
	
	block();
	
	$.ajax({
		'url' : url , 
		'data' : { 'start' : 0 , 'limit' : 10 },
		'dataType' : 'json' ,
		
		'success' : function (data) 
		{
			var box = get_free_dialog();
			
			box.html(data['html']).dialog('option' , 'title' , 'View Entries').dialog('open');
			
			var start = data['start'];
			var limit = data['limit'];
			var result_count = data['result_count'];
			
			
			/*
			//Paging First link
			box.find('a.paging_first').click(function()
			{
				c.data('paging_start' , 0);
				c.data('select_list')();
			});
			
			//Paging Previous link
			box.find('a.paging_previous').click(function()
			{
				c.data('paging_start' , Math.max(start-limit , 0) );
				c.data('select_list')();
			});
			
			//Paging Next Link
			box.find('a.paging_next').click(function()
			{
				c.data('paging_start' , Math.min(start + limit , result_count) );
				c.data('select_list')();
			});
			
			//Paging Last Link
			box.find('a.paging_last').click(function()
			{
				c.data('paging_start' , parseInt((result_count / limit)) * limit );
				c.data('select_list')();
			});
			*/
			
			//Unblock the page
			unblock();
		}
	})
}
