<?php
/**
	Viraat Form Framework
	Mixin Class Entry
	Functions should be public
	Protected or private functions wont be mixed with form
	
	Does New Entry , Edit Entry , Delete Entry
	
	This class is neither extended nor instantiated. Instead the functions of this class are used by form class
	Hence this class serves just as a wrapper for functions
*/

class entry
{
	/**
		@brief
		Check if a form has been submitted with valid buttons or not
		
		@details
		Checks Server Request Method = POST
		Then checks the presence of one of the button index keys like submit_save_back , submit_save_new , submit_save_stay etc
	*/
	function form_submitted()
	{
		if( $_SERVER['REQUEST_METHOD'] == 'POST' )
		{
			$as = array('back' , 'new' , 'stay');
			foreach($as as $a)
			{
				if(isset($_POST['submit_save_'.$a]))
				{
					$this->submitted = 'yes';
					
					$this->submit_action = $a;
					
					return true;
				}
			}
		}
		return false;
	}
	
	/**
		@brief
		Handler for add form submission
		
		@details
		This will do a page processing or ajax processing depending on reques ttype
	*/
	function _handler_add()
	{
		//If no input fields then go back
		if(!count($this->input_fields))
		{
			flash_message('info' , 'Nothing to input');
			goback();
		}
		
		/*
			Processing
		*/
		if( $this->form_submitted() ) 
		{
			//Ajax based submission
			// 04022016
			// if(is_ajax_request())
			// {
			// 	//$this->ajax_add();
			// 	$this->page_add('ajax');
			// }
			
			// //Direct submission
			// else
			// {
				$this->page_add();
			// }
		}
		else
		{
			//save the previous page
			$_SESSION['previouspage'] = $_SERVER['HTTP_REFERER'];
		}
		
		/*
			Form loading - Ajax and Page
		*/
		// commented on 04022016
		//Ajax Form loading
		// if(is_ajax_request())
		// {
		// 	$this->load_view('entry_form', array('type' => 'add'));
		// }
		// //Page Form loading
		// else
		// {
			$this->process_flash();
			$this->_entry_form('Add');
		//}
		
	}
	
	/**
		@brief
		Processor function for add action
	*/
	function page_add($mode = 'page')
	{
		//Gather the input and assign them default values
		$this->gather_input();
		
		//validate the input
		$valid = $this->validate_input();		
		
		//$this->print_errors();
		$this->flash_validation_errors();
		
		//If valid then go for db insertion
		if($valid) 
		{
			// $this->db->start_transaction();
			
			//Tasks to do before db insertion
			$this->do_before_insert();
			
			//Insert into db
			if($this->insert_data())
			{
				//some data for ajax :D
				$o = array();
				
				$o['action'] = 'add';
				$o['status'] = 'SUCCESS';
				$o['last_insert_id'] = $this->last_insert_id;
				$o['reload_form'] = $this->get_config('reload_form');
				
				$this->flash("{$this->module} Entry was Created Successfully. Time taken : " . round($this->db->last_query_time() , 2));
			}
			//problem , data could not be inserted
			else
			{
				// $this->db->rollback();
				
				//Data entry failed
				$this->flash("{$this->module} Entry failed." , 'error');
				
				//if(ENVIRONMENT == 'development' or ENVIRONMENT == 'testing')
				{
					//Log error
					//flash_message('error' , "{$this->module} Entry failed.");
					$this->flash('Database error : '.$this->db->error_number().' : '.$this->db->error_message() , 'error');
					$this->flash("Query was : ".$this->db->error_query() , 'info');
				}
				
				//Log error
				log_message('error' , "{$this->module} Entry failed.");
				$this->log_db_error();
				
				// 04022016
				// if($mode == 'page')
				// {
					/*
						If its page based entry then redirect to previous page
					*/
					$this->goback();
				// }
				// 04022016
				// else
				// {
				// 	//Flash ERROR ajax messages
				// 	$this->flash_json('ERROR');
				// }
			}
			
			//Tasks to do after insertion
			$this->do_after_insert( $this->last_insert_id );
			
			if(get_option('enable_audit_log') == 1)
			{
				//Save audit information
				Audit_info::add('last_insert_id' , $this->last_insert_id);
			}
			
			// $this->db->commit();
			// 04022016
			// if($mode == 'page')
			// {
				//flash things properly
				$this->process_flash();
				
				//Now redirect
				$this->page_add_redirect();
			// }
			// else
			// {
			// 	$this->flash_json($o);
			// }
		}
		// form errors were not refilling values so commented this code on 04022016
		// else
		// {
		// 	if($mode == 'page')
		// 	{
				//$this->goback();
		// 	}
		// 	else
		// 	{
		// 		$this->flash_json('ERROR');
		// 	}
		// }
	}
	
	/**
		@brief
		Redirection after page based add
	*/
	function page_add_redirect()
	{
		$submit_action = $this->submit_action;
		
		//Edit page for editing
		if(	stristr($submit_action , 'stay') )
		{
			redirect( site_url("{$this->class_name}/edit?{$this->primary_key}={$this->last_insert_id}") );
		}
		
		//Previous page
		else if( stristr($submit_action , 'back') )
		{
			redirect($_SESSION['previouspage']);
		}
		
		//New page for editing
		else if( stristr($submit_action , 'new') )
		{
			redirect( site_url("{$this->class_name}/add") );
		}
	}
	
	/**
		@brief
		Handler for add form submission
	*/
	function _handler_bulk_add()
	{
		//If no input fields then go back
		if(!count($this->input_fields))
		{
			flash_message('info' , 'Nothing to input');
			goback();
		}
		
		/*
			Processing
		*/
		if( $this->form_submitted() ) 
		{
			//Ajax based submission
			if(is_ajax_request())
			{
				//$this->ajax_add_bulk();
				$this->page_add_bulk('ajax');
			}
			
			//Direct submission
			else
			{
				$this->page_add_bulk();
			}
		}
		else
		{
			$_SESSION['previouspage'] = $_SERVER['HTTP_REFERER'];
		}
		
		/*
			Form loading - Ajax and Page
		*/
		//Ajax Form loading
		if(is_ajax_request())
		{
			$this->load_view('entry_form', array('type' => 'bulk_add'));
		}
		//Page Form loading
		else
		{
			//Now generate the entry form
			$this->_entry_form('bulk_add');
		}
	}
	
	/**
		@brief
		Prepare a list of flash messages
		
		@details
		Stores the flash messages in an array , so that ajax handlers can access them easily
	*/
	function flash($message , $section = 'success')
	{
		if(is_string($message))
		{
			$this->flash_messages[$section][] = $message;
		}
		else if(is_array($message))
		{
			//How to deal with arrays man ??
			foreach($message as $s => $message_set)
			{
				foreach($message_set as $m)
				{
					$this->flash_messages[$s][] = $m;
				}
			}
		}
		//print_r($this->flash_messages);
	}
	
	/**
		@brief
		Process a page based submission of bulk_add form
	*/
	function page_add_bulk($mode = 'page')
	{	
		//Gather the input and assign them default values
		$this->gather_input();
		
		//validate the input
		$valid = $this->validate_input();		
		
		$this->flash_validation_errors();
		
		$submit_action = $this->submit_action;
		
		//If valid then go for db insertion
		if($valid) 
		{
			//Prepare the data set first
			$m = $this->get_input('data');
			$this->get_db_input();
			
			foreach($m as $c => $r)
			{
				//Unset the id and _delete_row_ things
				unset($r['id']);
				unset($r['_delete_row_']);
				$m[$c] = array_merge($r , $this->data_set);
			}
			
			$this->data_set = $m;
			
			//Process the data set now ?
			$this->process_data_set();
			
			//reassign after processing :D
			$m = $this->data_set;
			
			/*
				Insert one row at a time
			*/
			
			if($this->get_config('insert_multiple') === false)
			{
				$success = true;
				
				foreach($m as $c => $r)
				{
					$this->do_before_insert();
					
					//Enter in database
					if( $this->db->insert($this->table , $r ) )
					{
						//$time = $this->db->last_query_time();
						$this->last_insert_id = $this->db->get_last_insert_id();
						
						//Tasks to do after insertion
						$this->do_after_insert( $this->last_insert_id );
					}
					else
					{
						/*
							If data entry is failing, this is an unexpected error in production environment, hence
							show max details
						*/
						$this->flash("{$this->module} Entry failed" , 'error');
						$this->flash('Database error : '.$this->db->error_number().' : '.$this->db->error_message() , 'error');
						$this->flash("Query was : ".$this->db->error_query() , 'info');
						
						//Log error
						$this->log_db_error();
						
						$success = false;
					}
				}
				
				//If everything went well
				if($success)
				{
					//$o['action'] = 'bulk_add';
					$status = 'SUCCESS';
					
					//Set the session message
					$this->flash("$t {$this->module} entries were Created Successfully. Time taken : " . round($this->db->last_query_time() , 2) );
				}
			}
			
			/*
				Insert all rows together
			*/
			
			else
			{
				$c = count($m);
				
				//Insert into db
				if($this->db->insert_multiple($this->table , $m))
				{
					//Set the session message
					$this->flash("$c {$this->module} entries were Created Successfully. Time taken : " . round($this->db->last_query_time() , 2));
				}
				else
				{
					//Data entry failed
					$this->flash("{$this->module} Entry failed" , 'error');
					
					//Log error
					log_message('error' , "Database error : ".$this->db->error_message());
					log_message('info' , "Query was : ".$this->db->error_query());
				}
			}
			
			//TASKS DONE, now the redirection or ajax flashing
			if($mode == 'page')
			{
				//REDIRECT TO ADD PAGE AGAIN FOR MORE ENTRIES SAVE+STAY
				if(	stristr($submit_action , 'stay'))
				{
					redirect("{$this->class_name}/bulk_entry");
				}
				
				//SAVE+BACK
				else
				{
					redirect($_SESSION['previouspage']);
				}
			}
			else
			{
				$this->flash_json($status);
			}
		}
		
		//validation failed
		else
		{
			$this->flash('Validation failed' , 'error');
			
			$this->flash_validation_errors();
			
			if($mode == 'page')
			{
				$this->goback();
			}
			else
			{
				$this->flash_json('ERROR');
			}
		}
	}
	
	/**
		@brief
		Flash the validation errors
	*/
	function flash_validation_errors()
	{
		foreach($this->validation_errors as $error)
		{
			$this->flash($error , 'error');
		}
		
		//additional error messages set in custom validation function in controller
		foreach($this->extra_errors as $error)
		{
			$this->flash($error , 'error');
		}
	}
	
	/**
		Method to generate the entry form on ajax request
	*/
	/*
	function ajax_add_bulk()
	{
		//$this->init_input_fields();
		
		$o = $this->get_json_object();
				
		//$this->edit_key = $edit_key = P('primary_key');
		
		//Gather the input and assign them default values
		$this->gather_input();
		
		//validate the input
		$valid = $this->validate_input();		
		
		//If valid then go for db insertion
		if($valid) 
		{
			//Tasks to do before db insertion
			$m = $this->get_input('data');
			
			$this->get_db_input();
			
			foreach($m as $c => $r)
			{
				unset($r['id']);
				$m[$c] = array_merge($r , $this->data_set);
			}
			
			
				//Insert one row at a time
			
			if($this->get_config('insert_multiple') === false)
			{
				$t = 0;
				$success = true;
				foreach($m as $c => $r)
				{
					$this->do_before_insert();
					
					//Enter in database
					if( $this->db->insert($this->table , $r ) )
					{
						//$time = $this->db->last_query_time();
						$this->last_insert_id = $this->db->get_last_insert_id();
						
						//Tasks to do after insertion
						$this->do_after_insert( $this->last_insert_id );		
						
						$t++;
					}
					else
					{
						
						$o['status'] = 'ERROR';
						$o['message']['error'][] = "{$this->module} Entry failed : ".$this->db->error_message();
						$o['message']['info'][] = "Query was : ".$this->db->error_query();
						
						if(ENVIRONMENT == 'development')
						{
							//Flash error details
							$o['message']['error'][] =  'Database error : '.$this->db->error_number().' : '.$this->db->error_message();
							$o['message']['info'][] = 'Query was : '.$this->db->error_query();
						}
						$this->log_db_error();
						$success = false;
					}
				}
				if($success)
				{
					$o['action'] = 'bulk_add';
					$o['status'] = 'SUCCESS';
					
					//Set the session message
					flash_message("$t {$this->module} entries were Created Successfully. Time taken : ".$this->db->last_query_time());
				}
			}
			
			
				//Insert all rows at once
			
			else
			{
				$c = count($m);
				
				//Insert into db
				if($this->db->insert_multiple($this->table , $m))
				{
					$o['action'] = 'edit';
					$o['status'] = 'SUCCESS';
					
					//Set the session message
					flash_message("$c {$this->module} entries were Created Successfully. Time taken : ".$this->db->last_query_time());
				}
				else
				{
					//Data entry failed
					$o['message']['error'][] = "{$this->module} Entry failed";
					
					//if(ENVIRONMENT == 'development')
					{
						//Flash error details
						$o['message']['error'][] =  'Database error : '.$this->db->error_number().' : '.$this->db->error_message();
						$o['message']['info'][] = 'Query was : '.$this->db->error_query();
					}
					
					$this->log_db_error();
				}
			}
		}
		else
		{
			$o['status'] = 'ERROR';
			
			$o['message']['error'][] = "Validation failed";
			foreach($this->validation_errors as $error)
			{
				$o['message']['error'][] = $error;
			}
		}
		
		$o = $this->flash_json($o);
		echo json_encode($o);
		exit;
	}
	*/
	
	/**
		@brief
		Goback to be called by various functions
		
		@details
		It will flash status messages
	*/
	function goback($mode = 'page')
	{
		//Normal page based
		// 04022016 - commented
		// if($mode == 'page')
		// {
			$this->process_flash();
			goback();
		//}
		//Ajax
		// else
		// {
		// 	$this->flash_json();
		// }
	}
	
	/**
		@brief
		flash the flash messages stored in class object $this
	*/
	function process_flash()
	{
		foreach($this->flash_messages as $section => $set)
		{
			foreach($set as $c => $m)
			{
				//Flash the message
				flash_message($section , $m);
			}
		}
		
		//clear the array
		$this->flash_messages = array();
	}
	
	/**
		@brief
		Get the last insert id
		
		@details
		It called LAST_INSERT_ID of mysql if primary key is not a part of input data set , since only then the primary key is available in mysql database
		not otherwise
	*/
	function get_last_insert_id()
	{
		$k = $this->primary_key;
		
		$v = $this->data_set[$k];
		
		$last_insert_key = '';
		
		if( strlen($v) )
		{
			$last_insert_key = $v;
		}
		else
		{
			$last_insert_key = $this->db->get_last_insert_id();
		}
		
		return $last_insert_key;
	}
	
	/**
		Handler for edit form submission
	*/
	function _handler_edit()
	{
		//If no input fields then go back
		if(!count($this->input_fields))
		{
			$this->message->set_message('info' , 'Nothing to input');
			goback();
		}
		
		$this->form_type = 'edit';
		$this->edit_key = $key = G( $this->primary_key );
		
		/*
			Processing
		*/
		if( $this->form_submitted() ) 
		{
			//Ajax based submission
			if(is_ajax_request())
			{
				//$this->ajax_edit();
				$this->page_edit('ajax');
			}
			
			//Direct submission
			else
			{
				$this->page_edit();
			}
		}
		else
		{
			//Save the previous page - i.e. the page from where the user came here
			$_SESSION['previouspage'] = $_SERVER['HTTP_REFERER'];
			
			//if(! strlen($_SESSION['previouspage']))
				//die("Direct Access to Edit Page is not allowed");

			if(! $this->load_db_to_controls($key))
			{
				flash_message('error' , 'Error Loading Values From Database');
				goback();
			}
			
			$this->process_edit_form();
		}
		
		/*
			Form loading
		*/
		//Ajax Form loading
		if(is_ajax_request())
		{
			$this->load_view('entry_form', array('type' => 'edit'));
		}
		//Page Form loading
		else
		{
			$this->_entry_form('Edit');
		}
	}
	
	function page_edit($mode = 'page')
	{
		$this->edit_key = $edit_key = P('primary_key');
		
		

		//Gather the input and assign them default values
		$this->gather_input();
		
		//validate the input
		$valid = $this->validate_input();		
		
		$this->flash_validation_errors();
		
		$submit_action = $this->submit_action;
		
		$module = $this->module;		
		

		
		//If valid then go for db insertion
		if($valid) 
		{
			
			//Tasks to do before update
			$this->do_before_update($edit_key);
			
			//Update the data - successful
			if($this->update_data($edit_key))
			{
				$o = array();
				
				$o['action'] = 'edit';
				$o['status'] = 'SUCCESS';
				$o['last_update_id'] = $this->last_update_id;
				$o['reload_form'] = $this->get_config('reload_edit_form');
				
				$this->flash("$module Entry has been updated.  Time taken : " . round($this->db->last_query_time() , 2) );
				
			}
			
			//update failed
			else
			{
				$this->flash("$module update failed. " . $this->db->error_message() , 'error');
				$this->flash("Database query - " . $this->db->error_query(), 'info' );
			}
		
			
			//Do after update
			$this->do_after_update($edit_key);
			
			//redirect for page based addition
			
			if($mode == 'page')
			{

				$this->process_flash();
				
				//Redirect to edit page itself :)
				if(	stristr($submit_action , 'stay'))
				{
					redirect( site_url("{$this->class_name}/edit?id=$edit_key") );
				}
				
				//Redirect to previous page
				else if(stristr($submit_action , 'back'))
				{
					
					redirect($_SESSION['previouspage']);
				}
				
				//New Entry page
				else if(stristr($submit_action , 'new'))
				{
					redirect( site_url("{$this->class_name}/add") );
				}
			}
			else
			{
				$this->flash_json($o);
			}
		}
		//validation failed
		else
		{
			if($mode == 'page')
			{
				$this->goback();
			}
			else
			{
				$this->flash_json('ERROR');
			}
		}
		
		return true;
	}
	
	/**
		Method to generate the entry form on ajax request
	*/
	/*
	function ajax_edit()
	{
		$this->init_input_fields();
		
		$o = $this->get_json_object();
		
		$this->edit_key = $edit_key = P('primary_key');
		
		//Gather the input and assign them default values
		$this->gather_input();
		
		//validate the input
		$valid = $this->validate_input();		
		
		//If valid then go for db insertion
		if($valid) 
		{
			//Tasks to do before db insertion
			$this->do_before_update($edit_key);
			
			//Insert into db
			if( $this->update_data($edit_key) )
			{
				$o['action'] = 'edit';
				$o['status'] = 'SUCCESS';
				$o['last_update_id'] = $this->last_update_id;
				$o['reload_form'] = $this->get_config('reload_edit_form');
				
				//Set the session message
				$o['message']['success'][] = "{$this->module} Entry was updated successfully. Time taken : ".$this->db->last_query_time();
				
				//Tasks to do after insertion
				$this->do_after_update($edit_key);
			}
			else
			{
				$o['status'] = 'ERROR';
				//Data entry failed
				$o['message']['error'][] = "{$this->module} Entry failed : ".$this->db->error_message();
				$o['message']['info'] = "Query was : ".$this->db->error_query();
			}
		}
		else
		{
			$o['status'] = 'ERROR';
			
			//Data entry failed
			$o['message']['error'][] = "Validation failed";
			foreach($this->validation_errors as $error)
			{
				$o['message']['error'][] = $error;
			}
		}
		
		$o = $this->flash_json($o);
		//Send the final output
		echo json_encode($o);
		exit;
	}
	*/
	
	/**
		This method generates the entry form for current input controls
	*/
	function _entry_form($type = 'Add')
	{
		$data['type'] = $type;
		$this->load_view('entry', $data);
	}
	/*
	function get_json_object()
	{
		$o = array(
			'primary_key' => $this->primary_key ,
			'controller' => $this->class_name ,
			'called_method' => $this->called_method
		);
		
		return $o;
	}
	*/
	/**
		Method to generate the entry form on ajax request
	*/
	/*
	function ajax_add()
	{
		$this->init_input_fields();
		
		$o = $this->get_json_object();
		
		//Gather the input and assign them default values
		$this->gather_input();
		
		//validate the input
		$valid = $this->validate_input();		
		
		//If valid then go for db insertion
		if($valid) 
		{
			//Tasks to do before db insertion
			$this->do_before_insert();
			
			//Insert into db
			if($this->insert_data())
			{
				$o['action'] = 'add';
				$o['status'] = 'SUCCESS';
				$o['last_insert_id'] = $this->last_insert_id;
				$o['reload_form'] = $this->get_config('reload_form');
				
				//Set the session message
				flash_message("{$this->module} Entry was Created Successfully. Time taken : ".$this->db->last_query_time());
				
				//Tasks to do after insertion
				$this->do_after_insert($this->last_insert_id);
			}
			
			//Entry failed
			else
			{
				$o['status'] = 'ERROR';
				$o['message']['error'][] = "{$this->module} Entry failed : ".$this->db->error_message();
				$o['message']['info'] = "Query was : ".$this->db->error_query();
				
				//Log error
				log_message('error' , "{$this->module} Entry failed.");
				$this->log_db_error();
			}	
		}
		
		else
		{
			$o['status'] = 'ERROR';
			
			//Data entry failed
			$o['message']['error'][] = "Validation failed";
			foreach($this->validation_errors as $error)
			{
				$o['message']['error'][] = $error;
			}
		}
		
		$o = $this->flash_json($o);
		echo json_encode($o);
		exit;
	}
	*/
	
	/**
		@brief
		Add all flash messages to the json object :)
	*/
	function flash_json($status = 'SUCCESS')
	{
		//Some basic information
		$o = array(
			'primary_key' => $this->primary_key ,
			'controller' => $this->class_name ,
			'called_method' => $this->called_method
		);
		
		if(is_array($status))
		{
			$o = array_merge($o , $status);
		}
		
		else
		{
			$o['status'] = $status;
		}
		
		$o['message'] = $this->flash_messages;
		//Add the flash messages for each section
		//foreach($this->flash_messages as $section => $set)
		{
			/*
			if(!is_array($o['message'][$section]))
			{
				$o['message'][$section] = array();
			}
			*/
			//Add the flash messages directly
			//$o['message'][$section] = array_merge($o['message'][$section] , $this->message->fetch_clean($section));
		}
		
		echo json_encode($o);
		exit;
		
		//return $o;
	}
	
	/**
		Log the last database query details
		This will log to app logs
	*/
	function log_db_error()
	{
		log_message('error' , 'Database error : '.$this->db->error_number().' : '.$this->db->error_message());
		log_message('info' , "Query was : ".$this->db->error_query());
	}
	
	/**
		@brief
		Flash database errors using flash_message
	*/
	function flash_db_error()
	{
		flash_message('error' , 'Database error : '.$this->db->error_number().' : '.$this->db->error_message() );
		flash_message('info' , "Query was : ".$this->db->error_query() );
	}
	
	/**
		@brief
		Echo add form for dropdowns
		
		@details
		Forms shud have id , otherwise validation plugin wont work.
		
		@todo
		This function should take in form name as a parameter , this is not yet implemented
	*/
	function mini_add_form($field , $value)
	{	
		$this->init_input_fields();
		
		if(strlen($field))
		{
			$this->set_input($field , $value);
		}
		
		?>
		<form action="<?php echo $this->class_name; ?>/add" class="dropdown_entry_form entry_form no_resubmit" method="post" id="<?php echo $this->class_name.'_mini_add_form'; ?>">
			<table style="width:100%;">
				<tr>
					<td style="vertical-align:top;">
						<?php $this->load_view('entry_table'); ?>
					</td>
				</tr>
			</table>

			<div class="go">
				Fields marked as * are mandatory<br />
				<input type="button" name="submit_save_back" value="<?php echo translate('Save'); ?>" class="save">
				
				<input type="reset" value="<?php echo translate('Clear'); ?>" class="clear"/>
			</div>
		</form>
		<?php
		//<input type="button" name="submit_save_new" value="<?php echo translate('Save+New'); >" class="save">
	}
	
	function add_form()
	{
		$this->init_input_fields();
		$this->load_view('entry_table');
	}
	
	/**
		@brief
		Load the database values inside the controls for editing / detailed_view page
	*/
	function load_db_to_controls($key)
	{
		$r = $this->get_by_id($key);
		
		if( $r )
		{
			//Set values of the controls using the database values
			foreach ( $this->get_input_controls() as $f => $i)
			{
				//Special processing for multientry controls
				if($i->get_property('type') == 'multientry' || $i->get_property('type') == 'nested')
				{
					//Set the parent key and load values
					$i->set_parent_id($key);
					$i->load_from_db();
				}
				else
				{
					//If value is present from database
					if(isset($r[$f]))
					{
						$i->set_db_value($r[$f]);
					}
					
					//Else what to do ?
					else
					{
						
					}
				}
			}
			
			$this->rset = $r;
			
			return true;
		}
		else
		{
			flash_message('error' , "Error in load_db_to_controls for key $key");
			
			flash_message('error' , 'Database error : ' . $this->db->error_message() );
			flash_message('info' , 'Query was : ' . $this->db->last_query() );
			
			$this->log_db_error();
			
			return false;
		}
		
		return false;
	}
	
	/**
		Function to set the validation errors in session messages
	*/
	/*
	function print_errors()
	{
		foreach($this->validation_errors as $error)
		{
			flash_message('error' , $error);
		}
		
		foreach($this->extra_errors as $error)
		{
			flash_message('error' , $error);
		}
	}
	*/
	/**
		Function to perform INSERT on database - called from the add function
		
		returns true on success
		returns false on failure
	*/
	function insert_data()
	{
		$data_set = $this->get_data_set();
		
		//Enter in database
		if( $this->db->insert($this->table , $data_set) )
		{
			//$time = $this->db->last_query_time();
			$this->last_insert_id = $this->get_last_insert_id();
			
			return true;
		}
		
		return false;
	}
	
	/**
		Function to update data in database - called via the edit form of a module
	*/
	function update_data ( $edit_key )
	{

		$data_set = $this->get_data_set();


		foreach($data_set as $field => $value)
		{
			$sets[] = "$field = '".$this->db->mres($value)."'";
		}
		$sets = implode(',' , $sets);
		
		
		$query = "UPDATE {$this->table} SET $sets WHERE {$this->primary_key} = '$edit_key'";
		
		if($this->db->query($query))
		{
			$time = $this->db->last_query_time();
			
			#Save the id that was updated
			$this->last_update_id = $edit_key;
			
			return true;
		}
		
		return false;
	}
	
	/**
		@brief
		Get the data set of input
		
		@details
		First get everything from get_db_input function
		Then process using process_data_set
	*/
	function get_data_set()
	{
		if($this->get_db_input())
		{
			//Process the data set , this method should be over ridden for data processing prior to inserting inside database
			$this->process_data_set();
			
			return $this->data_set;
		}
		
		return false;
	}
	
	/**
		Get the data set which is to go inside the table
		Values which will go inside the table
		
		* - Processes the disabled and intable properties
		
		This is used inside insert_data and update_data to get the input to go inside the database
	*/
	function get_db_input()
	{
		$data_set = array();
		
		$input_controls = $this->get_input_controls();
		
		foreach($input_controls as $name => $i)
		{
			$intable = $i->get_property('intable');
						
			//if intable no or disabled then dont take this input
			if( $intable == 'no' or $i->is_disabled() or $i->is_frozen() ) 
			{
				continue;
			}
			
			//First read the value from form
			$i->read();
			
			//Store after doing mysqli_real_escape_string
			$data_set [ $i->get_name() ] = $i->get_db_value();
		}
		
		$this->data_set = $data_set;
		
		return true;
	}
	
	/**
		All Controls gather your input from $_POST
		by calling read()
		
		This is used loosely for say doing data validation
		It gathers all inputs irrespective of intable and disabled properties
	*/
	function gather_input() 
	{
		foreach($this->_input_controls as $i)
		{	
			$i->read();
		}
		
		return true;
	}
	
	/**
		Validate input data for insertion and updation purpose
	*/
	function validate_input() 
	{
		$valid = true;
		
		foreach($this->_input_controls as $i)
		{
			//Do not validate disabled input controls
			if( $i->is_disabled() or $i->is_frozen() )
			{
				//echo 'omitting : ' .$i->get_name() . "\n";
				continue;
			}
			
			//Check if control has valid value
			if(! $i->is_valid())
			{
				$this->validation_errors [ $i->get_name() ] = $i->get_validation_error();
				$valid = false;
			}
		}
		
		/*
			Bulk Entry mode validation
			1. There must be atleast one row entered
		*/
		if($this->called_method == 'bulk_entry')
		{
			if(!count($this->get_input('data')))
			{
				$this->validation_errors [ 'data' ] = 'No rows specified' . print_r(array_keys($this->_input_controls) , true);
				return false;
			}
		}
		
		return $valid;
	}
	
	
	
	/**
		To call the specified bulk action function. e.g. delete
	*/
	function bulk_action()
	{
		$func = P('bulk_action');
		
		if($func == '')
		{
			$this->message->set_message('info' , 'Please select a bulk action.');
			goback();
		}
		
		$prop = $this->bulk_action[$func];
		
		//Check form values if any
		if(is_array($prop) and isset($prop['form']))
		{
			$input = array();
			foreach($prop['form'] as $field => $p)
			{
				$i = input_control::create($field , $p , $this);
				$i->read();
				$input[$field] = $i->get_db_value();
			}
		}
		
		//$ids = G('id' , $_POST['id']);
		//$pk = $this->primary_key;
		$ids = array();
		if(isset($_POST['id']))
		{
			$ids = $_POST['id'];
			if(!is_array($ids))
			{
				$ids = array($ids);
			}
		}
		
		//Call the bulk method and provide the input if necessary
		return $this->$func($ids, $input);
	}
	
	/**
		@brief
		Function to bulk edit multiple rows together
	*/
	function bulk_edit($data) 
	{
		$this->called_method = 'bulk_edit';
		
		if(P('submit') == "Save")
		{
			//Process to save
			$rows = $_POST['row'];
			$ids = array();
			$data_set = array();
			
			$count = 0;
			foreach($rows as $id => $vals)
			{
				$ids[] = $id;
				$r = array('id' => $id);
				foreach($vals as $f => $v)
				{
					$r[$f] = $v;
				}
				$data_set[] = $r;
				
				$count++;
			}
			
			//Insert data in the database
			if( $this->db->insert_multiple($this->table , $data_set) )
			{
				flash_message('success' , "Data was saved successfully for $count {$this->module} Entries");
				
				//$p = $_SESSION['previous_page'];
				//unset($_SESSION['previous_page']);
				//redirect($p);
				//$this->set_bulk_edit_ids($ids);
				//$this->load_bulk_edit_form();
			}
			else
			{
				flash_message('error' , 'Data could not be saved. '.$this->db->error_message());
				flash_message('info' , 'Query was : '.$this->db->error_query());
				
				$this->log_db_error();
				
				//$p = $_SESSION['previous_page'];
				//unset($_SESSION['previous_page']);
				//redirect($p);
			}
			
			$this->set_bulk_edit_ids($ids);
			$this->load_bulk_edit_form();
		}
		
		//Load table for data entry - bulk edit
		else
		{
			//save the previous page for redirection later
			$_SESSION['previous_page'] = $_SERVER['HTTP_REFERER'];
			$ids = $_POST['id'];
			$this->set_bulk_edit_ids($ids);
			$this->load_bulk_edit_form();
			
			/*
			if(count($ids))
			{
				$this->prepare_dml();
				
				$pf = $this->get_field_from_alias( $this->primary_key );
				
				$ids = implode(' , ' , $ids);
				$this->dml->where("$pf IN ($ids)");
				$this->dml->no_limit();
				
				$this->fetch_result_set( $this->dml->generate_query() );
				
				$this->print_bulk_edit_table();
			}
			
			//No rows selected for bulk edit
			else
			{
				flash_message('info' , 'No rows selected');
				goback();
			}
			*/
		}
	}
	
	function set_bulk_edit_ids($ids)
	{
		$this->bulk_edit_ids = $ids;
	}
	function get_bulk_edit_ids()
	{
		return $this->bulk_edit_ids;
	}
	
	function load_bulk_edit_form()
	{
		//save the previous page for redirection later
		//$_SESSION['previous_page'] = $_SERVER['HTTP_REFERER'];
		
		//$ids = $_POST['id'];
		
		$ids = $this->get_bulk_edit_ids();
		
		if(count($ids))
		{
			$this->prepare_dml();
			
			$pf = $this->get_field_from_alias( $this->primary_key );
			
			$ids = implode(' , ' , $ids);
			$this->dml->where("$pf IN ($ids)");
			$this->dml->no_limit();
			
			$this->fetch_result_set( $this->dml->generate_query() );
			
			$this->print_bulk_edit_table();
		}
		
		//No rows selected for bulk edit
		else
		{
			flash_message('info' , 'No rows selected');
			goback();
		}
	}
	
	
	/**
		Print data table as generate depending on view , search or quick_search
	*/
	function print_bulk_edit_table()
	{
		
		$title = $this->module." &raquo; ".translate('Bulk Edit');
		
		//$this->print_checkbox = false;
		//$this->context_menu = false;
		
		ob_start();
		?>
		
		<?php 
			//$this->print_tool_divs(); 
		?>
		
		<div class="page_heading">
			<h1 class="pagetitle"><?php echo $title; ?></h1>
			<div class="table_top">
				<?php 
					//$this->print_quick_search_box();
					//$this->print_toolbox(); 
				?>
			</div>
		</div>
		
		<?php
		echo "<table class='data_grid_master'>";
		echo "<tr>";
		
		if(strlen(G('pull_field')) and strlen(G('pull_value')))
		{
			echo "<td class=\"pulley_td\">$pulley</td>";
		}
		
		echo "<td style=\"vertical-align:top;\">";
		
		echo "<form action=\"". site_url("{$this->class_name}/bulk_edit") . "\" method=\"post\">";
		echo "<div id=\"data_grid_\">";
		echo '<table class="report">';
		echo $this->print_heading( array('mode' => 'edit') );
		echo $this->print_rset('edit');
		
		//echo ($this->config['table_footer'] !== 0) ? $this->print_footer() : '';
		echo '</table>';
		echo "</div>";
		echo "<div class=\"go\">";
		
		echo "<input type=\"submit\" name=\"submit\" value=\"Save\" class=\"save\"/> ";
		echo "<input type=\"reset\" value=\"Clear\" class=\"clear\"/>";
		echo "</div>";
		echo "</form>";
		
		echo "</td>";
		echo "</tr></table>";
				
		$content = ob_get_contents();
		ob_end_clean();
		
		$this->bm->stop('print_data_table_ob');
		
		$data = array('title' => $title , 'content' => $content);
		$this->load->view('basic' , $data);
	}
	
	/**
		Function to delete entry/entries
		Takes list of ids to delete as post data
	*/
	function delete()
	{
		$this->check_permission(__METHOD__);
		
		#No direct hitting on this page - to prevent accidental deletion via scroll click window popping
		if(!isset($_SERVER['HTTP_REFERER']))
		{
			die('Direct access to delete page not allowed.');
		}
		
		#Multiple entry deletion
		if(P('bulk_action') == 'delete') 
		{
			$ids = $_POST['id'];

			$count = 0;
			
			if( count($ids) )
			{
			
				$this->do_before_delete_bulk($ids);
				
				//Delete one entry at a time
				foreach($ids as $id) 
				{
					//Start a transaction at this point
					$this->db->start_transaction();
					
					$this->do_before_delete($id);
					
					if( ! $this->_delete_query($id) )
					{
						//Delete failed. Something went wrong
						
						//Error number
						$error_number = $this->db->error_number();
						
						/*
							If anything goes wrong , transaction will rollback ?? err ??
							But wait , if a rollback occurs , then in case of database based sessions
							the flash messages will be lost
							
							HENCE first do a ROLLBACK
							
							This is an ENTERPRISE CONCEPT , so please remember it
						*/
						
						$this->db->rollback();
						
						//Foreign key restriction
						if($error_number == 1451)
						{
							flash_message( 'error' , 'Deleting this entry is not allowed because this entry has been used somewhere. Foreign Key restriction.');
						}
						
						//General delete failure
						else
						{
							flash_message( 'error' , 'Delete has failed. Error Number : ' . $error_number );
							
							//if(ENVIRONMENT == 'testing')
							//{
							flash_message('error' , $this->db->error_query());
							//}
						}
						
						$this->log_db_error();
						
						goback();
					}
					
					//Save the last deleted id
					$this->last_delete_id = $id;
					
					//Now call the do after delete function
					$this->do_after_delete($id);
					
					//Commit all database movements till here
					$this->db->commit();
					
					//Increment the counter
					$count++;
				}
				
				$this->deleted_count = $count;
				
				if($count > 0)
				{				
					flash_message("$count {$this->module} Entries Deleted");
				}
				else
				{
					flash_message('info' , "Nothing was deleted");
				}
			}
			
			else
			{
				flash_message('info' , 'No entry was selected to delete');
			}
			
			//Task done , goback
			goback();
		}
	}
	
	/**
		@brief
		Perform the delete query
		
		@details
		Can be overriden to perform other things as well
	*/
	function _delete_query( $id )
	{
		$this->_last_del_query = $q = "DELETE FROM {$this->table} WHERE {$this->primary_key}='$id'";
		
		return $this->db->query( $q );
	}
	
	/**
		Function to enable row leve ownership
	*/
	function enable_ro($field)
	{
		$this->_ro_field = $field;
		$this->set_config('enable_ro' , 1);
	}
	
	/**
		Things to do before every single DELETE
		Method to be over riden in classes extending form class
	*/
	function do_before_delete($delete_key) 
	{
	
	}
	
	/**
		Things to do after every single DELETE
		Method to be over riden in classes extending form class
	*/
	function do_after_delete($delete_key) 
	{
	
	}
	
	/**
		Things to do after every single DELETE
		Method to be over riden in classes extending form class
	*/
	function do_before_delete_bulk( $keys ) 
	{
	
	}
	
	function do_after_delete_batch($keys)
	{
		
	}
		
	/**
		Things to do before INSERT
		Method to be over riden in classes extending form class
	*/
	function do_before_insert() {
	}
	
	/**
		Things to do after INSERT
		Method to be over riden in classes extending form class
	*/
	function do_after_insert() {
	}
	
	/**
		Things to do before UPDATE
		Method to be over riden in classes extending form class
	*/
	function do_before_update($update_key) 
	{
	
	}
	
	/**
		Things to do after UPDATE
		Method to be over riden in classes extending form class
	*/
	function do_after_update() 
	{
	
	}
	
	function process_data_set()
	{
		
	}
	
	function process_edit_form()
	{
	}
}
//End of Entry Mixin Class
