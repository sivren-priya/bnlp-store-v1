<?php
/**
	Standard Controller for Autosuggest Drop downs on text boxes
*/
class autosuggest extends controller
{
	function autosuggest() 
	{
		parent::controller();
	}
	
	function view()
	{	
		#Get the Search fields
		$table = $_GET['table'];
		$field = $_GET['field'];
		$like = $_GET['q'];
		$textbox_id = $_GET['textbox_id'];
		
		#Query Database
		$results = $this->db->query("SELECT DISTINCT $field FROM $table WHERE $field LIKE '%$like%' ORDER BY $field");
		
		#Echo the results as ul li
		if(mysqli_num_rows($results)) {
			
			while($r = mysqli_fetch_array($results)) {
				//$value = str_replace($like , "<b>$like</b>" ,$r[$field]);
				$value = $r[$field];
				echo "$value\n";
			}
			
		}
	}
}