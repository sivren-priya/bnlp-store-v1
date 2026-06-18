/*
	Initialise the datepicker controls
*/
function init_datepicker()
{
	
	//And for all future datepicker controls too :)
	$('input.datepicker:not(:disabled)').livequery(function()
	{
		if(!is_dummy(this))
		{
			_setup_datepicker($(this))
			//$(this).updnWatermark();
		}
	});
	
	//$('input.datepicker').livequery('click', function() { $(this).datepicker({ showOn: 'focus' }).focus(); });
	
	//Date range controls
	$('input.date_range').livequery(function()
	{
		//Setup the range pickers
		var preset_ranges = [ 
			{text: 'Today', dateStart: 'today', dateEnd: 'today' },
			{text: 'Yesterday', dateStart: 'today-1days', dateEnd: 'today-1days' },
			{text: 'Last 7 days', dateStart: 'today-7days', dateEnd: 'today' },
			{text: 'Month to date', dateStart: function(){ return Date.parse('today').moveToFirstDayOfMonth();  }, dateEnd: 'today' },
			{text: 'Year to date', dateStart: function(){ var x= Date.parse('today'); x.setMonth(0); x.setDate(1); return x; }, dateEnd: 'today' },
			//extras:
			{text: 'The previous Month', dateStart: function(){ return Date.parse('1 month ago').moveToFirstDayOfMonth();  }, dateEnd: function(){ return Date.parse('1 month ago').moveToLastDayOfMonth();  } } ,
			
			//{text: 'Tomorrow', dateStart: 'Tomorrow', dateEnd: 'Tomorrow' },
			//{text: 'Ad Campaign', dateStart: '03/07/08', dateEnd: 'Today' },
			{text: 'Last 30 Days', dateStart: 'Today-30', dateEnd: 'Today' },
			//{text: 'Next 30 Days', dateStart: 'Today', dateEnd: 'Today+30' },
			//{text: 'Our Ad Campaign', dateStart: '03/07/08', dateEnd: '07/08/08' }
		];
		
		
		
		$(this).daterangepicker({dateFormat : config_item('date_input_format') , rangeSplitter : ',' , presetRanges: preset_ranges}); 
		
	});
}

/*
	@brief
	Initialiase datepicker controls
*/
function _setup_datepicker(elem)
{
	//alert('asd');
	//Get the date format from data attribute
	var format = elem.attr('data-format');
	
	var range = elem.attr('data-range');
	
	if(range == 'yes')
	{
		elem.daterangepicker({dateFormat : format , rangeSplitter : ','}); 
	}
	else
	{
		//elem.removeClass('hasDatepicker');
		elem.datepicker({ 
			dateFormat: format , 
			changeMonth: true,
			changeYear: true, 
			yearRange: "-80:+10", 
		});
		
		elem.change(function() { elem.blur(); })
	}
	//Set the locale
	//elem.datepicker( $.datepicker.regional[ "fr" ] );
}

