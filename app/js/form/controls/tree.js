/**
	Widget Code for Tree controls
*/

function init_tree_controls()
{
	return;
	
	$('div.tree ul').treeview({collapsed: true});
	
	$('div.tree label').click(function()
	{
		$label = $(this);
		
		//clear the selection of all labels
		$('div.tree label').removeClass('selected');//css({'border' :'none' , 'background' : '#fff'})
		
		//select $this label
		$label.addClass('selected'); //css({'border' :'1px solid #000' , 'background' : '#ccc'})
		
		//get its value
		$value = $label.attr('data-value');
		
		//put the value inside the value holder
		$label.closest('td.control_holder').find('input.value_holder').val($value);
		
		$label.closest('td.control_holder').find('.label_holder').val($label.html());
		
	});
	
	/*
	$('div.tree input[type=radio]').click(function()
	{
		var control_name = $(this).attr('name')
		var $label_id = $(this).attr('id') + '_label'
		$('div.tree label').css({'border' :'none' , 'background' : '#fff'})
		$('#' + $label_id).css({'border' :'1px solid #000' , 'background' : '#ccc'})
		
		$('#'+control_name + '_selected_name').html($('#' + $label_id).html())
		
	});
	*/
}

//Done