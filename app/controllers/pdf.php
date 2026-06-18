<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	Patches Custom Controller
	
*/
class pdf extends Controller
{
	function __construct()
	{
		parent::Controller();
	}

	function index(){
		//files/sample.pdf
		$file=$_GET['file'];
		//$destination = FCPATH.$file;
		$destination = base_url().'index.php/'.$file;
		//$destination = "http://localhost/sivren/2019/sg-loanapp/loan/ins/index.php/repayment/print_pdf/3388";
		$str='<!DOCTYPE html>
			<html>
			<style>
				body
				{
				    overflow: hidden;
				}			
			</style>
			<body>
			<div>
			<embed src="'.$destination.'" height="100%" width="100%" style="position: absolute; height: 100%"></embed>
			</div>
			</body>
			</html>
			';
		print $str;
		die();

	}
	
}