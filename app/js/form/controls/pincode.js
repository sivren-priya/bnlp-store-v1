/*
	@brief
	Initialiase Numeric and currency input fields
*/
function init_numeric()
{
	$('input.numeric').livequery(function(i)
	{
		if(!is_dummy(this))
		{
			_setup_numeric(this , $(this).hasClass('monetary'));
		}
	});
}

 function IsNumeric(event) {
		
	 var key = window.event ? event.keyCode : event.which;
    if (event.keyCode === 8 || event.keyCode === 46) {
        return true;
    } else if ( key < 48 || key > 57 ) {
        return false;
    } else {
        return true;
    }
					 
	 
 }

function _setup_numeric( hint , monetary )
{
	//var options = get_autonumeric_options(monetary)
	
	var hint = $(hint)
	
	var value_holder = hint.next('input[type=hidden]')
	
	//Init autonumeric on hinter
	//hint.autoNumeric(options)
	
	//Format existing value if any
	/*if(hint.val() != '')
	{
		hint.val( $.fn.autoNumeric.Format(hint , hint.val() , options) )
		value_holder.val( $.fn.autoNumeric.Strip(hint) )
	}*/
	
	
	
	
	//If something typed in hinter then update hidden value , manual typing
	hint.keyup(function() 
	{ 
		
	
					
		value_holder.val( $.fn.autoNumeric.Strip(hint ) )
		
		//Store a value in value holder to indicate that value came from hinter
		value_holder.data('hint_keyup' , true);
		
		//Trigger change event on value_holder if event handlers are associated by custom code
		value_holder.change()
	})
	
	//If something typed in hinter then update hidden value , calling change via some processing
	/*hint.change(function() 
	{ 
		value_holder.val( $.fn.autoNumeric.Strip(hint , options) )
		value_holder.change()
	})*/
	
	if(value_holder.length > 0)
	{
		//Update the hinter according to value of value holder
		if(value_holder.val() != '')
		{
			//hint.val( $.fn.autoNumeric.Format(hint , value_holder.val() , options) )
			hint.val(value_holder.val() )
		}
		
		//If value holder change handler called :)
		value_holder.change(function() 
		{ 
			if(value_holder.data('hint_keyup') === true)
			{
				//If pressed by hint , then dont reformat the hinter
				value_holder.data('hint_keyup' , false)
			}
			
			//Format the hinter to update
			else
			{
				hint.val(  $(this).val())
			}
		})
	}
}

/*
	@brief
	Get numeric field options which can be passed to autonumeric library
	
	@details
	For some locales like es_CL the monetary thousands separator is different from normal thousands separator
*/
function get_autonumeric_options(monetary)
{
	var mg = parseInt(locale_data['mon_grouping']);
	
	//Default monetory grouping
	if(mg == 0)
	{
		mg = 3;
	}
	
	/*
		Monetary thousand and decimal separator
	*/
	if(monetary == true)
	{
		var ts = config['locale_data']['mon_thousands_sep'];
		var ds = config['locale_data']['mon_decimal_point'];
	}
	
	/*
		Normal thousand and decimal separator
	*/
	else
	{
		var ts = locale_data['thousands_sep'];
		var ds = locale_data['decimal_point'];
		
		/*
			If something is missing in the normal things , like es_CL has thousands sep missing then use the monetary ones
		*/
		if(ts == '' || ds == '')
		{
			var ts = config['locale_data']['mon_thousands_sep'];
			var ds = config['locale_data']['mon_decimal_point'];
		}
	}
	
	//Set the monetary groups
	var options = {
		'dGroup' : mg , 
		'aSep' : ts , 
		'aDec' : ds , 
		'mNum' : 20 , 
		'mDec' : 10 , 
		'aPad' : false ,
		'aNeg' : '-',
	};
	
	return options;
}