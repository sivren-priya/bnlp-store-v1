<?php

/**
	Function to generate a drop down input field from DATABASE
	
	@author Prasshhant Pugalia
	@param select_tag_name The HTML name of the select tag
	@param table The table of the database to fetch data from
	@param value_field DB table field to use for the options' value
	@param text_field DB table field to use for the options' HTML text
	@param selected_value Default selected value
	@param sorted Sort by the HTML texts of the option tags. TRUE by default
	@param hasfirst 
	@param first
	@param multiple Convert Select tag into a multi-select tag. FALSE by default
	@param is_disabled Disable the select tag. FALSE by default
	@return Complete HTML of the Select Dropdown
*/

function drop_down($select_tag_name , $table , $value_field , $text_field , $selected_value , $sorted = TRUE  , $hasfirst = FALSE , $first = '' , $multiple = FALSE , $is_disabled = FALSE) {
	
	//TEMP FIX - ASSUMING DATABASE CLASS ALREADY INCLUDED
	$db = load_class('database');
	
	$multiple_ = ($multiple == FALSE) ? '' : 'multiple=\"multiple\"';
	$orderby = ($sorted == TRUE) ? "ORDER BY $text_field" : '';
	$disabled = ($is_disabled == TRUE) ? 'disabled="disabled"' : '';
	
	$output = "<select name=\"$select_tag_name\" id=\"$select_tag_name\" $multiple_ style=\"width:99%;\" $disabled>";
	
	#Query database
	if(is_array($text_field))
	{
		$fields = implode(',' , $text_field);
		$orderby = ($sorted == true) ? "ORDER BY {$text_field[0]}" : '';
		$result = $db->query("SELECT $value_field, $fields FROM $table $orderby");
	}
	else
		$result = $db->query("SELECT $value_field, $text_field FROM $table $orderby");
	
	#Start generating the select tag
	if (mysqli_num_rows($result)) {
		
		#First value
		if($hasfirst)
			$output .= "<option value=\"$first\">Select</option>";
		
		#Now database values
		while ($r = mysqli_fetch_assoc($result)) {
			
			if(is_array($text_field))
			{
				$texts = array();
				foreach($text_field as $field)
				{
					$texts[] = $r[$field];
				}
				$text = implode(' - - ' , $texts);
			}
			else
				$text = $r[$text_field];
			
			
			if($r[$value_field] == $selected_value or in_array($r[$value_field] , $selected_value))
				$output .= "<option value=\"{$r[$value_field]}\" selected=\"selected\">$text</option>";
			
			else
				$output .= "<option value=\"{$r[$value_field]}\">$text</option>";
		
		}
	}
	$output .= "</select>";
	return $output;
}

/**
	Function to generate a drop down input field from database
	
	@author Prasshhant Pugalia
	@param select_tag_name The HTML name of the select tag
	@param hash Array of data to populate the select tag. Format is array("value" => "text")
	@param selected_value Selected value from the hash
	@param hasfirst
	@param first_value
	@param first_text 
	@return Complete HTML of the Select Dropdown
*/
function drop_down_a($select_tag_name , $hash , $selected_value = '' , $hasfirst = 0, $first_value = '' , $first_text = 'Select' ) 
{
	$output = "<select name=\"$select_tag_name\" id=\"$select_tag_name\">";
	
	if($hasfirst)
	{
		$output .= "<option value=\"$first_value\">$first_text</option>";
	}
	
	foreach($hash as $val => $txt)
	{
		if(is_array($txt))
		{
			$output .= "<optgroup label=\"$val\">";
			foreach($txt as $v => $t)
			{
				if($v == $selected_value)
				{
					$output .= "<option value=\"$v\" selected=\"selected\">$t</option>";
				}
				else
				{
					$output .= "<option value=\"$v\">$t</option>";
				}
			}
			$output .= "</optgroup>";
		}
		else
		{
			if($val == $selected_value or in_array($val ,(array) $selected_value))
			{
				$output .= "<option value=\"$val\" selected=\"selected\">$txt</option>";
			}
			else
			{
				$output .= "<option value=\"$val\">$txt</option>";
			}
		}
	}
	$output .= "</select>";
	return $output;
}
