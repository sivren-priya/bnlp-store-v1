<?php
class code_table extends form
{
	function __construct($table)
	{
		parent::form($table);
		
		$view_fields = array(
							'code' ,
							'name' , 
							);
		$this->set_view_fields($view_fields);
		
		$input_fields = array(
							array(
								array(
									'code' => array(
													'rules' => 'required',
													) ,
									'name' => array(
													'rules' => 'required',
													) ,
								)
							)
							
						);
		$this->set_input_fields($input_fields);
		
		$this->primary_key = 'code';
	}
}