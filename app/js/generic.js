/*
	Viraat Form Framework
	
	generic.js , for some general purpose javascript functions
	Developers : 
	* Prasshhant Pugalia
	* Puneet Pugalia
	
	Email : info@omikron.in
	Url : www.omikron.in
*/

/*
	Method to change an option in options table
*/
function set_session_option(name , value)
{
	var url = 'setting_ajax/set_session_option/' + name +'/'+ value
	
	$.ajax({
		url: url ,
		success: function(data)
		{
	
		}
	})		
}

