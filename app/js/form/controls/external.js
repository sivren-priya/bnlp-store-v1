/*
	@brief
	Initialise the search select control - external
*/
function init_external()
{
	$('div.external').livequery(function()
	{
		var c = $(this);
		
		c.data('control_name' , c.attr('data-control'));
		
		c.form_name = c.closest('form').find('input[name="_form_name"]').val();
		
		//alert(c.form_name);
		
		c.data('paging_start' , 0);
		c.data('paging_limit' , 20);
		
		c.find('span.tooltip_tick').live('click' , function()
		{
			c.find('.search_box').toggle('fast' , function() { c.find('input[name=search_text]').focus(); });
		});
		
		
		//very important to create using 'var' otherwise later closures wont have access to this value
		var $search_text = c.find('input[name=search_text]');
		
		$search_text.keypress(function(e)
		{
			if(e.keyCode == 13)
			{
				c.data('search')();
				return false;
			}
		});
		
		var $external_content = c.find('.external_content');
		var $selected_name = c.find('.selected_name');
		var $selected_value = c.find('input.selected_value');
		
		c.data('reset' , function()
		{
			$external_content.html('');
			$selected_name.html('');
			
			$selected_value.val('');
			//c.find('input.selected_value').change();
			
			c.find('.search_box').show();
			$search_text.focus();
		});
		
		
		/*
			Select a particular ID
			this is called when the select button of the list is clicked
		*/
		c.data('select' , function(selected_val) 
		{
			var $class = c.attr('data-class');
			var control_name = c.data('control_name');
			
			var url = site_url($class + '/input_gate/' + c.form_name + '/' + control_name + '/discrete');
			
			$.ajax({
				'url' : url , 
				'data' : { 'term' : selected_val } ,
				'dataType' : 'json' ,
				
				'success' : function ( p ) 
				{
					c.find('.external_content').html( p['content'] )
					c.find('.selected_name').html( p['name'] )
					
					$selected_value.val(selected_val);
					$selected_value.change();
					
					c.find('.search_box').hide();
					
					//Close the dialog box that had popped up for selection
					$('#info_box').dialog('close');
				}
			})	
		});
		
		/*
			Select the first id using the search term
		*/
		c.data('select_first' , function() {

			var $class = c.attr('data-class');
			var control_name = c.data('control_name');
			var url = site_url($class + '/input_gate/' + c.form_name + '/' + control_name + '/select_first');
			var term = c.data('get_term')();
			
			$.ajax({
				'url' : url , 
				'data' : { 'term' : term } ,
				'dataType' : 'json' ,
				
				'success' : function ( p ) 
				{
					c.find('.external_content').html( p['content'] )
					c.find('.selected_name').html( p['name'] )
					
					$selected_value.val( p['selected_val'] );
					$selected_value.change();
					
					c.find('.search_box').hide();
				}
			})	
		});
		
		/*
			Display search list , to select one item from
		*/
		c.data('select_list' , function()
		{
			var $class = c.attr('data-class');
			var control_name = c.data('control_name');
			var term = c.data('get_term')();
			
			var start = c.data('paging_start');
			var limit = c.data('paging_limit');
			
			var url = site_url ($class + '/input_gate/' + c.form_name + '/' + control_name + '/select_box' );
			//alert(url);
			block();
			
			$.ajax({
				'url' : url , 
				'data' : { 'term' : term , 'start' : start , 'limit' : limit },
				'dataType' : 'json' ,
				
				'success' : function (data) 
				{
					var box = $('#info_box');
					
					box.html(data['html']).dialog('option' , 'title' , 'Select an entry').dialog('open');
					box.data('external_control' , c);
					
					var start = data['start'];
					var limit = data['limit'];
					var result_count = data['result_count'];
					
					//Assign click handlers for paging buttons
					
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
					
					box.find('input[name=search_text]').keypress(function(e)
					{
						var term = $(this).val();
						
						if(e.keyCode == 13)
						{
							c.data('set_term')(term);
							c.data('search')();
							return false;
						}
					});
					
					
					//UNblock the page
					unblock();
				}
			})
		});
		
		c.data('search' , function()
		{
			c.data('paging_start' , 0);
			c.data('paging_limit' , 20);
			
			var mode = c.find('input[name=mode]').val();
			if(mode == 'select_first')
			{
				c.data('select_first')();
			}
			else
			{
				c.data('select_list')();
			}
		});
		
		/*
			Get the search term
		*/
		c.data('get_term' , function()
		{
			return $search_text.val();
		});
		
		/*
			Set the search term to some value
		*/
		c.data('set_term' , function(term)
		{
			$search_text.val(term);
		});
		
		/*
			Get the currently selected value , that is filled in the value field :)
		*/
		c.data('get_value' , function()
		{
			return $selected_value.val();
		});
		
		//table.data('select')(table.data('get_value')());
	});
}