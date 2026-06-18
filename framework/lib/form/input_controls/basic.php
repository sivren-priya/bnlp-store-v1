<?php
/**
	Viraat Form Framework
	Input Control Class
	Represents an Input Control
	
	Draw and Read from an Input Control
*/

//require_once 'Validation.php';
//require_once 'DML.php';

class basic_control
{
	var $name;	//Field name of the control
	var $properties;	//Properties like input type, disabled, input label, remark, placeholder, etc
	
	//Value is not in db format
	var $value;		//Value in user input format
	
	protected $validation_error;	//Validation error of input control
	
	protected $table;
	
	/*
		Initialise an input control with given properties
		Name
		Properties
		
		Sets the label and type to proper defaults if not provided.
	*/
	function basic_control($name , $properties , $parent)
	{
		//Name and properties
		$this->name = $name;
		$this->properties = $properties;
		$this->module = $parent->module;
		$this->class_name = $parent->class_name;
		$this->parent = $parent;
		
		$this->db = $this->parent->db;
		
		//Check and set label
		$label = $properties['label'];
		$label = strlen($label) ? $label : make_title($name);
		$this->properties['label'] = translate($label);
		
		//Check and set type
		$type = $properties['type'];
		$this->properties['type'] = strlen($type) ? $type : 'text';
		
		//Check disabled directive
		$this->disabled = ( $properties['disabled'] ) ? 'disabled="disabled"' : '';
		$this->is_disabled = ( $properties['disabled'] ) ? 1 : 0;
		
		/*
			Nature Lookup or Direct
		*/
		
		$this->properties['nature'] = 'direct';
		
		//If Remark then make full width
		
		
		$this->available_events = $events = array(
			
			//textarea looses focus
			'onblur' ,
			
			//textarea value changed and blurred
			'onchange' ,
			
			//textarea clicked
			'onclick' ,
			
			//textarea double clicked
			'ondblclick' ,
			
			//When textarea gains control
			'onfocus' ,
			
			//when mouse any button down on text area
			'onmousedown' ,
			
			//when mouse arrow moves inside the textarea
			'onmousemove' ,
			
			//when mouse arrow moves out of textarea
			'onmouseout' ,
			
			//when mouse arrow over the textarea
			'onmouseover' ,
			
			//when mouse any button released on text area
			'onmouseup' ,
			
			'onkeydown' ,
			'onkeypress' ,
			'onkeyup' ,
			
			//when some text is selected in the text area
			'onselect' ,
		);
		
		$this->properties['fill_default'] = isset($properties['fill_default']) ? $properties['fill_default'] : true;
		
		if($this->properties['fill_default'] == true)
		{
			$this->set_face_value($this->properties['default']);
		}
	}
	
	//Method to draw the control on the screen
	function draw()
	{
		return $this->write();
	}
	
	function get_name()
	{
		return $this->name;
	}
	
	/**
		@brief
		Get the value of a control
		
		@details
		DONT READ , just get the value or the default value
	*/
	function get_value()
	{
		/*
			If fill default is not disabled then try filling the default value
		*/
		if($this->properties['fill_default'] !== false)
		{
			return non_empty($this->value , $this->properties['default'] , '');
		}
		
		return $this->value;
	}
	
	/**
		Get value to be stored in database
		Just return the value , dont try to ->read() 
		Since we may have just set the value using set_db_value() and reading will read from page :) , smart boy, this happens in multientry
	*/
	function get_db_value()
	{
		return $this->value;
	}
	
	/**
		Input : database format value as input and 
		store it as value
	*/
	function set_db_value($rval)
	{
		$this->value = $rval;
	}

	/**
		Return the validation error
	*/
	function get_validation_error()
	{
		return $this->validation_error;
	}
	
	/**
		Set validation error
	*/
	function set_validation_error($s)
	{
		$this->validation_error = $s;
		return true;
	}
	/**
		Get a particular property of a control
	*/	
	function get_property($name)
	{
		return $this->properties[$name];
	}
	
	function set_property($name , $value , $override = true)
	{
		if($override == true)
		{
			$this->properties[$name] = $value;
		}
		else
		{
			if(!isset($this->properties[$name]))
			{
				$this->properties[$name] = $value;
			}
		}
	}
	
	/**
		This function sets the value of this control using face type value
		e.g. 02-05-2010 for date
		
	*/
	function set_face_value($value)
	{
		$this->value = $value;
	}
	
	/**
		@brief
		Disable or enable a control
	*/
	function set_disabled($state = true)
	{
		if($state)
		{
			$this->properties['disabled'] = true;
			
			//Check disabled directive
			$this->disable_text = 'disabled="disabled"';
			$this->is_disabled = 1 ;
		}
		else
		{
			$this->properties['disabled'] = false;
			
			//Check disabled directive
			$this->disable_text = '';
			$this->is_disabled = 0 ;
		}
	}
	/*
		A frozen control is displayed as text
	*/
	function set_frozen($state = true)
	{
		$state = ($state === true) ? true : false;
		$this->properties['frozen'] = $state;
	}
	
	function freeze()
	{
		$this->set_frozen(true);
	}
	
	function is_disabled()
	{
		if($this->properties['disabled'] == 'yes' or $this->properties['disabled'] == true or $this->properties['disabled'] == 1)
		{
			return true;
		}
		return false;
		
		//return $this->properties['disabled'];
	}
	
	function is_frozen()
	{
		return $this->properties['frozen'];
	}
	
	function is_valid()
	{
		return $this->validate();
	}
	
	/**
		Master validate function for rules
	*/
	function validate()
	{
		//Else continue with normal text based validation
		$v = new validation();

		//Get the value
		$value = $this->get_db_value();
		$label = $this->properties['label'];
		
		//Now check the value against the rules
		$rules = $this->properties['rules'];
		$rules = explode('|' , $rules);
			
		//Work for each rule
		foreach($rules as $rule)
		{
			if(strlen($rule))
			{	
				//CHECK FOR PARAMETERS WITH THE RULE
				if (preg_match("/(.*?)\[(.*?)\]/", $rule, $match))
				{
					$rule	= $match[1];
					$param	= $match[2];
				}
				
				//Optional validation if o- : means validate only if strlen > 0
				if(substr($rule , 0 , 2) == 'o-')
				{
					$rule = str_replace('o-' , '' , $rule);
					
					if(!$v->$rule($value , $param) and strlen($value) > 0)
					{
						$error = $label.' - '.$v->get_last_error();
						$this->set_validation_error($error);
						
						return false;
					}
				}
				else if(!$v->$rule($value , $param))
				{
					$error = $label.' - '.$v->get_last_error();
					$this->set_validation_error($error);
					
					return false;
				}	
			}
		}
		
		if($this->properties['unique'])
		{
			$table = $this->parent->table;
			$name = $this->name;
			$value = $this->parent->db->mres($this->value);
			
			if(! strlen($value))
			{
				$error = "$label must have a unique value and cannot be blank.";
				$this->set_validation_error($error);
					
				return false;
			}
			
			$primary_key = $this->parent->primary_key;
			$edit_key = $this->parent->edit_key;
			
			$result = $this->parent->db->query("SELECT * FROM $table WHERE $name = '$value' AND $primary_key != '$edit_key'");
			if(mysqli_num_rows($result))
			{
				$error = "$label $value already exists in database. Please enter a unique value";
				$this->set_validation_error($error);
					
				return false;
			}
			
		}
		
		return true;
	}
	
	/**
		The facevalue , if it has multiple components , will be an array , or say object :)
	*/
	function read()
	{
		$name = $this->name;
		$default = $this->properties['default'];
		$value = P($name , $default);
		
		//Set the face value
		$this->set_face_value($value);
	}
	
	/**
		Get the event handler string for html tag
	*/
	function get_event_string()
	{
		$events = $this->available_events;
		
		$c_handlers = $this->properties['events']['client'];
		$s_handlers = $this->properties['events']['server'];
		
		$str = '';
		foreach($events as $e)
		{
			//either client side or server side handler mentioned ?
			if(isset($c_handlers[$e]) or isset($s_handlers[$e]))
			{
				$str .= " $e=\" ";
				
				//client side handlers
				if(isset($c_handlers[$e]))
				{
					$handler = $c_handlers[$e];
					if(is_array($handler))
					{
						foreach($handler as $h)
						{
							$str .= " $h(this); ";
						}
					}
					else
					{
						//javascript call to the handler method , pass this as parameter for the element
						$str .= " $handler(this); ";
					}
				}
				
				//server side handlers
				if(isset($s_handlers[$e]))
				{
					$handler = $s_handlers[$e];
					$str .= " control_callback(this , '{$this->class_name}/$handler'); ";
				}
				$str .= " \" ";
			}
		}
		
		return $str;
	}
	
	/**
		Get the unique id - HTML id for this element
		how well does this work in multientry cases ?
	*/
	function get_id()
	{
		if(isset($this->properties['id']))
		{
			$id = $this->properties['id'];
			
			//generate a random id with the help of php
			if($id == -1)
			{
				return uniqid('id');
			}
			else
			{
				return $id;
			}
			
		}
		else
		{
			$id = $this->name;
			
			//process a little ??
			
			return $id;
		}
	}
	
	/**
		Get the validation string , to be used by the jquery validation plugin
	*/
	function get_validation_string()
	{
		//Now check the value against the rules
		$rule_s = $this->properties['rules'];
		$rules = explode('|' , $rule_s);
		
		//foreach($rules as $c => $rule)
		{
			//$rules[$c] = preg_replace('@\[.*?\]@' , '' , $rule);
		}
		
		$validations = array();
		if(in_array('required' , $rules))
		{
			$validations[] = 'required';
		}
		
		if(in_array('valid_date' , $rules))
		{
			$validations[] = 'required';
		}
		
		if(in_array('valid_email' , $rules))
		{
			$validations[] = 'custom[email]';
		}
		
		if(preg_match('@min\[.*?\]@' , $rule_s , $data))
		{
			$validations[] = $data[0];
		}
		
		if(preg_match('@max\[.*?\]@' , $rule_s , $data))
		{
			$validations[] = $data[0];
		}
		
		$validations = 'validate['.implode(',' , $validations).']';
		
		return $validations;
	}
	
	/**
		Is tooltip enabled ?
	*/
	function tooltip_enabled()
	{
		return true;
	}
	
	/**
		Get tooltip markup
	*/
	function get_tooltip()
	{
		$s = $this->properties['tooltip'];
		
		if(strlen($s))
		{
			return $s;
		}
			
		return false;
	}
	
	/**
		Get the remarks html
	*/
	function get_remarks()
	{
		$r = $this->properties['remarks'];
		
		$r = "<span class=\"remarks\">$r</span>";
		
		return $r;
	}
	
	/**
		Print the control in standard format
	*/
	function print_standard_format($input_html)
	{
		if($this->tooltip_enabled())
		{
			$tooltip = $this->get_tooltip();
		}
		
		$remarks = $this->get_remarks();
		
		$output .=  "<table class=\"control_grid\"><tr>";
			
		//Print the prefix text
		if( ($prefix = $this->get_property('prefix')) )
		{
			$output .= "<td style=\"width:18px; padding-left:5px;\" valign=\"center\">$prefix</td>";
		}
		
		$output .= "<td>$input_html</td>";
		
		//Print the suffix text
		if( ($suffix = $this->get_property('suffix')) )
		{
			$output .= "<td style=\"width:18px; padding-left:5px;\" valign=\"center\">$suffix</td>";
		}
		
		//Any Help tooltip
		if($tooltip)
		{
			$output .= "<td style=\"width:18px; padding-left:5px;\" valign=\"center\"><div class=\"tooltip_holder\"><span class=\"tooltip_tick\">?</span><span class=\"tooltip_text\">$tooltip</span></div></td>";
		}
		
		$output .= "</tr></table> $remarks";
		
		return $output;
	}
}

//End of input control class , oh , its a big one
