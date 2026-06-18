/*
	File upload control
	This will work on all input type file
	It will apply some validations like file format checking on clientside
*/
function init_file_control()
{
	$('input[type=file]').livequery(function()
	{
		if(typeof $(this).attr('data-file_type') == 'string')
		{
			var file_types = $(this).attr('data-file_type').split('|');
		}
		
		var mimes = get_mimes(file_types);
		var max_size = parseInt($(this).attr('data-max_size'));
		
		$(this).change(function(evt)
		{
			var finput = $(this);
			
			var files = evt.target.files; // FileList object

			// files is a FileList of File objects. List some properties.
			var output = [];
			
			for (var i = 0, f; f = files[i]; i++) 
			{
				//Check mime type
				if(!array_search(f.type , mimes) && mimes.length > 0)
				{
					alert('File type '+ f.type + ' not allowed');
					$(this).val('');
					continue;
				}
				
				//Check size
				else if(f.size > max_size)
				{
					alert('Maximum file size is ' + max_size + ' bytes.');
					$(this).val('');
				}
				
				//Validation ok
				else
				{
					output.push('<li><strong>', f.name, '</strong> (', f.type || 'n/a', ') - ',
							f.size, ' bytes, last modified: ',
							f.lastModifiedDate.toLocaleDateString(), '</li>');
				}
				/*
				 // Only process image files.
				if ( f.type.match('image.*') ) 
				{
					var reader = new FileReader();
	
					// Closure to capture the file information.
					reader.onload = (function(theFile) 
					{
						return function(e) 
						{
							// Render thumbnail.
							var span = document.createElement('span');
							span.innerHTML = ['<img style="width:200px;" src="', e.target.result,
												'" title="', theFile.name, '"/>'].join('');
							
							finput.after(span);
						};
					})(f);
				
					// Read in the image file as a data URL.
					reader.readAsDataURL(f);
				}*/
			}
			
			finput.parent().find('span.file_info').html('<ul>' + output.join('') + '</ul>');
			
			
		});
	});
}
