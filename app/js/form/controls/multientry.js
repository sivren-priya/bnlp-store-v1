/*
	@brief
	Initialise multientry controls
*/
function init_multi_entry()
{
	$('table.multi_entry').livequery(function()
	{
		var table = $(this);
		
		table.data( 'control_name' , table.closest('td.control_holder').attr('data-control') );
		
		
		table.data('get_row_element' , function(row , name)
		{
			var control_name = table.data('control_name');
			
			//One that ends with that name
			var s = '[name^="' + control_name + '"][name$="[' + name + ']"]';
			
			//Return the first element
			return row.find(s).get(0);
		});
		
		/*
			Things to do if a row is removed
			1. event : row_removed should be called
			2. Update the sums of sum row
		*/
		table.find('input[type=button][value=X]').live('click' , function()
		{
			//Call row_removed event
			table.trigger( 'row_removed' , { custom: false } );
			
			//Update the sums of sum columns
			table.data('update_sum')();
		});
		
		/*
			@brief
			Function to update the sum of columns
		*/
		table.data('update_sum' , function()
		{
			//Multientry summation columns
			table.find('input.mi_column_sum').each(function(i)
			{
				//The input field which contains the sum
				var summer = $(this)
				
				//Example data-sum_field="loans.amount" - please dont forget all this
				var fs = summer.attr('data-sum_field')
				
				fs = fs.split('.');
				
				fs = '[name^="' + fs[0] + '["]' + '[name$="][' + fs[1] + ']"]'
				
				var sum = 0
				
				$(fs).each(function(i)
				{
					sum += parseFloat($(this).val()) || 0
				})
				
				summer.val( $.fn.autoNumeric.Format(summer , sum , get_autonumeric_options() ) )
			});
		});
		
		//Multientry summation columns
		table.find('input.mi_column_sum').each(function(i)
		{
			var summer = $(this)
			var fs = summer.attr('data-sum_field')
			
			fs = fs.split('.');
			
			//Special jquery selector
			fs = '[name^="' + fs[0] + '["]' + '[name$="][' + fs[1] + ']"]'
			
			$(fs).live('change' ,function(i)
			{
				//$(this).change(function(i)
				//{ 
					var sum = 0
					$(fs).each(function(i)
					{
						sum += parseFloat($(this).val()) || 0
					})
					summer.val( $.fn.autoNumeric.Format(summer , sum , get_autonumeric_options() ) )
				//})
				
			});
		})
	});
}