<?php

class view_processor
{
	function date( $v )
	{
		$v = showdate($v);
		//Monospace format
		$v = "<span style=\"float:right; font-family:monospace;\">$v</span>";
		
		return $v;
	}
	
	function timestamp( $v )
	{
		if($v > 0)
		{
			$v = date("d-M-Y h:i A", $v);
		}
		else
		{
			$v = '';
		}
		
		return $v;
	}
	
	function time( $v )
	{
		$v = date("g:i A", strtotime( $v ));
		return $v;
	}
	
	function datetime( $v )
	{
		if(convert_datetime( $v ))
		{
			$v = show_datetime($v);
			//Monospace format
			$v = "<span style=\"float:right; font-family:monospace;\">{$v}</span>";
		}
		else
		{
			$row[$k] = '';
		}
		return $v;
	}
	
	function boolean( $v )
	{	
		$v = ($v == 1) ? 'Yes' : 'No';
		return $v;
	}
	
	function numeric( $v)
	{
		$v = "<span style=\"float:right; font-family:monospace;\">$v</span>";
		return $v;
	}
	
	function currency( $v )
	{
		$v = money_format('%!i', $v );
		$v = "<span style=\"float:right; font-family:monospace;\">$v</span>";
		return $v;
	}
	
	function text($v)
	{
		return $v;
	}
}