<?php
/**
    * Viraat Form Framework
    * Generic base class for all objects that want to make use of
    * mixin functionality.
    
    * This is basically a Controller type class
*/

class Object extends Controller
{
    //Array to hold method : class mappings
    private $_mixinlookup = array();
 
    // The constructor takes a look at the mixins, and creates a lookup
    // array, so upon a method call, we can quickly determine whether the
    // method was mixed in.
    function Object()
    {
    	//CALL THE PARENT CONSTRUCTOR
		parent::Controller();
      	global $BM;
      	$this->bm = $BM;
      	 
		if (is_array($this->mixins))
		{
			/*
			//Can we cache this process , rather serialize the array of method => class map
			foreach($this->mixins as $mixin)
			{
				//require_once the file first
				require_once("$mixin.php");
				
				$methods = get_class_methods($mixin);
				if (is_array($methods))
				{
					foreach($methods as $method) 
					{
						$this->_mixinlookup[$method] = $mixin;
					}
				}
			}*/
			$this->bm->start('mixing_classes');
			$this->_mix_classes($this->mixins);
			$this->bm->stop('mixing_classes');
		}
    }
    
    function _mix_classes($classes)
    {
    	$this->bm->start("mixing_loop");
    	
    	//if single then make array
    	$classes = to_array($classes);
    	
    	//Can we cache this process , rather serialize the array of method => class map
		foreach($classes as $mixin)
		{
			$this->bm->start("mixing_$mixin");
			
			//require_once the file first
			//$this->bm->start("require_once_$mixin");
			require_once("$mixin.php");
			//$this->bm->stop("require_once_$mixin");
			
			//$this->bm->start("get_class_methods_$mixin");
			$methods = get_class_methods($mixin);
			//$this->bm->stop("get_class_methods_$mixin");
			
			if (is_array($methods))
			{
				foreach($methods as $method) 
				{
					$this->_mixinlookup[$method] = $mixin;
				}
			}
			
			$this->bm->stop("mixing_$mixin");
		}
		
		$this->bm->stop("mixing_loop");
    }
 
    /** 
   		The __call magic method intercepts any method that does not exist
		and falls back to one of the mixins if they define the method that is
		being called.
    */
    function __call($method, $args)
    {
		if (isset($this->_mixinlookup[$method]))
		{
			//prepare the arguments to pass to the function
			$elems = array();
			
			for ($i=0, $_i=count($args); $i<$_i; $i++)
			{
				$elems[] = "\$args[$i]";
			}
			
			eval("\$result = ".$this->_mixinlookup[$method]."::".$method."(".implode(',',$elems).");");
			//Why not call_user_func_array ?
			
			
			return $result;
		}
		trigger_error('Call to undefined function '.$method, E_USER_WARNING);
    }
}