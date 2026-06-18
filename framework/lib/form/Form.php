<?php
/**
	@brief
	* Viraat Form Framework
	* Description : This Library generates Add , Edit , View , Delete , Search , Export Forms for a Particular Table
	* Mixes : Entry Class , Viewer Class , Reporting Class
	
	Info :
edit function uses the view (instead of the table) to present data for editing
so that when data is part of two tables edit can populate in single query
	
	@author Prasshhant Pugalia
	
	@extends action
	@extends entry
	@extends viewer
	@extends reporting
	@extends utilities
	@extends display
	@extends configuration
	@extends importing
	@extends ajax
	
*/

/**
	Get in the mixer class and all classes to be mixed
	From extends from object. Object class gives form the mixing powers
*/
require_once('object.php');

class Form extends object
{
	//Classes to mix - Multiple inheritance
	var $mixins = array(
		'action' ,
		'entry' , 
		'viewer' , 
		'exporting' , 
		'reporting' , 
		'utilities' , 
		'display' , 
		'configuration' , 
		'importing' , 
		'ajax' , 
		'api_processor' , 
		'rbac_rule' ,
		'printer'
	);
	
	//DEFAULT FUNCTION TO BE CALLED BY ROUTER INCASE NO METHOD SPECIFIED
	function index() 
	{
		$this->view();
	}
	
	//Constructor
	function form($table , $view = 'table')
	{
		//call parent object constructor
		parent::object();
		
		//Name of the database table of this module
		$this->table = $table;
		
		//Name of database view to - view entries of this database
		$this->view = ($view == 'table') ? $table : $view;
		
		//Initialise
		$this->_init();
	}
	
	/**
		The initialisation function
		
		@author Prasshhant Pugalia
	*/
	function _init()
	{
		global $BM;
		$this->bm = $BM;
		
		//Name of the module
		$this->module = translate( ucwords(implode(' ' , explode('_' , get_class($this)))) );
		
		//Validation error messages - set by function validate_input
		$this->validation_errors = array();
		$this->extra_errors = array();
		
		$this->pre_head = array();
		$this->post_head = array();
		
		//Bulk actions e.g. delete , mark etc
		$this->bulk_action = array(
			'delete' => 'Delete'
		);
		
		//Save class name of object
		$this->class_name = strtolower( get_class($this) );
		
		$this->primary_key = 'id';

		$this->context_menu['edit'] = 'Edit';
		
		//Functions to apply over fields during cumulation
		$this->field_functions = array(
			'YEAR-MONTH' => 'YEAR-MONTH',
			'YEAR-MONTH-DAY' => 'YEAR-MONTH-DAY',
			'YEAR' => 'YEAR' ,
			'MONTH' => 'MONTH' ,
			'HOUR' => 'HOUR' ,
			'YEAR-MONTH-DAY-HOUR' => 'YEAR-MONTH-DAY-HOUR' ,
			'YEAR-WEEK' => 'YEAR-WEEK' ,
			'WEEKDAY' => 'WEEKDAY' ,
			'YEAR-QUARTER' => 'YEAR-QUARTER' ,
			'FINANCIAL-QUARTER' => 'FINANCIAL-QUARTER' ,
			'LENGTH-0-1' => 'LENGTH-0-1'
		);
		
		//line, spline, area, areaspline, column, bar, pie and scatter
		$this->graph_types = array(
			'' => 'None' ,
			'line' => 'Line' ,
			'spline' => 'Spline' ,
			'area' => 'Area' ,
			'areaspline' => 'Areaspline' ,
			'column' => 'Column' ,
			'column-stacked' => 'Stacked Column' ,
			'bar' => 'Bar' ,
			'bar-stacked' => 'Stacked Bar' ,
			'pie' => 'Pie' ,
			'scatter' => 'Scatter' 
		);
		
		$this->enctype = 'application/x-www-form-urlencoded';
		
		//Additional select fields to pump in
		$this->dmlobject['select_fields'] = array();
		
		//Additional where clause :) , DRQ , VPD etc can work from HERE
		$this->dmlobject['where'] = array();
		
		$this->print_checkbox = true;
		
		$path = APPPATH.'config/viraat.php';
		@include( $path );

		if ( !isset($viraat) OR !is_array($viraat))
		{
			flash_message('error' , "Could not load Viraat configuration file. Path : $path");
		}
		else
		{
			$this->_config =& $viraat;
		}
		
		$c = array(
			//General options
			'enable_cumulation_box' => get_option('enable_cumulation_box' , 1) ,
			'enable_filter_box' => get_option('enable_filter_box' , 1) ,
			
			//Pagination options
			'max_limit' => 100 ,
			'default_limit' => 20 ,
		);
		
		$this->set_config($c);
		
		//The toolbar buttons to show on add/edit pages or may be view pages too :))
		$this->toolbar_buttons = array();

		//Option prefix will have the class name + cmode (profile or controller's mode)
		$this->option_prefix = 'class.' . $this->class_name . '.' . $this->get_cmode() . '.';
	}
	
	/**
		@brief
		Get an option from options table
		
		@details
		Form functions should use this , instead of directly calling get_option
		This takes into account , class name , cmode etc
	*/
	function get_option($name , $default = '')
	{
		$n = $this->option_prefix . $name;
		
		$v = get_option($n , $default);
		
		return $v;
	}
	
	/**
		@brief
		Set an option in options table
		
		@details
		Form functions should use this , instead of directly calling set_option
	*/
	function set_option($name , $value)
	{
		//If its an array then process accordingly
		if(is_array($name))
		{
			$data_set = array();
			foreach($name as $n => $v)
			{
				$nn = $this->option_prefix . $n;
				$data_set [$nn] = $v;
			}
			
			set_option($data_set);
		}
		
		//Single value
		else
		{
			$n = $this->option_prefix . $name;
			set_option($n , $value);
		}
		return true;
	}
}
