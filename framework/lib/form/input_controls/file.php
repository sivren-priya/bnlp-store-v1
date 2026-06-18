<?php
/**
	File Control Class
	Represents an File Upload Input Control
*/
//include_once('basic_control.php');

class file_control extends basic_control
{
	function __construct($name , $properties , $parent)
	{
		parent::basic_control($name , $properties , $parent);
		
		$this->properties['width'] = isset( $this->properties['width'] ) ? $this->properties['width'] : 'full';
		
		//Maximum file size property - 1MB - dont override if already set
		$this->set_property('max_size' , 1048576 , false);
		
		$parent->load->helper('image');
		
		$this->init();
	}
	
	/**
		@brief
		Initialise
		
		@details
		Use the Upload library
	*/
	function init()
	{
		//Check the mime type of file
		$types = explode( '|' , $this->properties['file_type']);
		
		$config = array(
			'index' => $this->name , 
			'types' => $types , 
			'max_size' => $this->properties['max_size']
		);
		
		//Dont use load->library since it will return same instance , whereas we need separate for each :)
		require_once(BASEPATH.'/lib/Upload.php');
		$this->upload = $this->upload_object = new Upload($config);
	}
	
	/**
		@brief
		Write or Draw the control on a form
		
		@details
		In smart mode the uploaded files original name is also saved along with filesystem name , its a serialized array or an object
		Otherwise only the filesystem name is saved
	*/
	function write()
	{
		$value_he = he( $this->value );
		
		$value = $this->value;
		$name = $this->name;
		
		//In smart mode we save many things apart from file name
		if($this->properties['mode'] == 'smart')
		{
			$value = unserialize($this->value);
			$old_path = $this->properties['save_location'].'/'.$value['file_name'];
			$upload_name = $value['upload_name'];
		}
		else
		{
			$old_path = $this->properties['save_location'].'/'.$value;

			//extract the file name
			$upload_name = pathinfo($old_path, PATHINFO_FILENAME) .'.'. pathinfo($old_path, PATHINFO_EXTENSION);
		}
		
		$old_url = site_url("helper/file_download?path=".urlencode($old_path)."&upload_name=".urlencode($upload_name));
		
		if(strlen($value) or is_array($value))
		{
			if( is_image($old_path) )
			{
				$image_preview_url = site_url('helper/image_preview?path=' . urlencode($old_path) . '&width=100' );
				$image_url = site_url('helper/image_preview?path=' . urlencode($old_path) );
			}
		}
		
		//DISABLED OR FROZEN then just echo the value as plain text
		if($this->is_disabled() or $this->get_property('frozen'))
		{
			$ftypes = explode('|' , $this->properties['file_type']);
			
			if(strlen($value) or is_array($value))
			{
				$output .= " | Current file <a href='$old_url' style=\"font-weight:bold;\">$upload_name</a>";
				
				//Show if its an image file
				if( is_image(HOMEPATH.'/'.$old_path) )
				{
					$output .= "<a href=\"$image_url\" target=\"_blank\"><img src='$image_preview_url' style=\"float:right;\" id=\"_file_{$name}\" height=\"100\" /></a>";
					
					//$output .="<script type=\"text/javascript\">document.getElementById('_file_{$name}').src = document.getElementById('_file_{$name}').src + '?unique=' + new Date().valueOf();</script>";
				}
			}
		}
		
		//ENABLED PROPER CONTROL
		else
		{
			$max_size = $this->properties['max_size'] * 1024;
			$file_type = $this->properties['file_type'];
			
			$control_name = $this->name;
			
			$output =  "
			<input type=\"hidden\" name=\"{$control_name}[old]\" value=\"$value_he\" />
				<input type=\"file\" name=\"$control_name\" data-max_size=\"$max_size\" data-file_type=\"$file_type\" />
				<span class=\"file_info\" style=\"display:block;\">No file selected</span>
				</td><td>
			";
			
			$f = $this->properties['file_type'];
			$f = ' | Only '.str_replace('|' , ' , ' , $f).' files allowed';
			 
			$ftypes = explode('|' , $this->properties['file_type']);
			 
			$output .= $f;
			
			
			//If there is a valid value or existing file
			if(strlen($value) or is_array($value))
			{
				//If the file exists and then may be show it
				if(file_exists($old_path))
				{
					$output .= " |  Current File : <a href='$old_url' style=\"font-weight:bold;\">$upload_name</a>";
					
					//Preview for image files
					if( is_image($old_path) )
					{
						$output .= "<a href=\"$image_url\" target=\"_blank\"><img src='$image_preview_url' style=\"float:right;\" id=\"_file_{$name}\" height=\"100\"  /></a>";
						$output .= "<br />";
					}
					
					$output .= "<input type=\"checkbox\" name=\"{$control_name}[delete]\" value=\"yes\" /> Delete this file";
					
				}
				//If file of the given value not found , then show error
				else
				{
					$output .= "<br /><br> Error : File $old_path not found";
				}
			}
			else
			{
				$output .= " |  Currently no file on record";
			}
			
			$output = $this->print_standard_format($output);
		}
		
		return $output;
	}
	
	/*
		@brief
		Get the name by which the file was uploaded
	*/
	/*
	function get_upload_name()
	{
		return $this->_upload->get_name();
	}
	*/
	/**
		@brief
		This method will return the name for saving in the database
		
		@details
		In smart mode a serialized array/object is returned , which has lots of information with it
		
		In database mode , the file and all details are saved in another table and the id is returned , this is enterprise
		
	*/
	function read()
	{
		/*
			In smart mode the return value is a serialised array of file name , upload name
		*/
		if($this->properties['mode'] == 'smart')
		{
			if($this->upload_object->is_upload())
			{
				$v = array(
					'file_name' => $this->get_file_save_name() ,
					'upload_name' => $this->upload_object->get_name() ,
					'type' => $this->upload_object->get_type() ,
				);
				
				$this->value = serialize($v);
			}
			else
			{
				$this->value = P($this->name.'[old]' , $this->properties['default']);
			}
		}
		
		
		//In default mode , the saved name is returned , nothing else!
		else
		{
			$this->value = $this->get_file_save_name();
		}
	}
	
	/**
		@brief
		Get file save path, this will use the next function get_file_save_name
	*/
	function get_file_save_path()
	{
		$save_location = $this->properties['save_location'];
		$full_path = $save_location.'/'.$this->get_file_save_name();
		
		return $full_path;
	}
	
	/**
		@brief
		Get file save name
	*/
	function get_file_save_name()
	{
		//File save name must be static to avoid regeneration during same instance :)
		if( isset($this->file_save_name) )
		{
			return $this->file_save_name;
		}
		
		$f = $this->upload_object;
		
		$old_file = P($this->name.'[old]');
		
		//IF NO FILE UPLOADED THEN RETURN THE OLD FILE NAME
		if(! $f->is_upload() )
		{
			$to_delete = P($this->name.'[delete]');
			
			if($to_delete == 'yes')
			{
				return '';
			}
			
			return P($this->name.'[old]' , $this->properties['default']);
		}
		
		//get the user provided callback function, that will give the name to save this file with
		$get_name_callback = $this->properties['get_name'];
		
		if(is_callable($get_name_callback))
		{
			//Call the callback and pass the file object properties
			$full_name = call_user_func( $get_name_callback, $this->upload->get_properties() );
		}
		else
		{
			throw new Exception("Name callback not callable : $get_name_callback");
		}
		
		$this->file_save_name = $full_name;
		
		//DELETE OLD FILE - WHY HERE ??
		if( strlen($old_file) )
		{
			unlink($old_file);
		}
		
		return $full_name;
	}
	
	/**
		VALIDATE FILE UPLOAD AND SAVE FILE
	*/
	function validate()
	{
		$f = $this->upload_object;
		$save_path = $this->get_file_save_path();
		$value = $this->get_file_save_name();
		
		$to_delete = P($this->name.'[delete]');
		
		//If a file has been uploaded then start with validation and saving
		if( $f->is_upload() )
		{
			
			//UPLOAD IS INVALID
			if( !$f->is_fine() )
			{
				$this->set_validation_error($f->get_error());
				return false;
			}
			
			//SAVE DIRECTORY NOT WRITABLE
			else if ( !is_writable(dirname( $save_path )) )
			{
				$this->set_validation_error("File path is not writable : $save_path");
				return false;
			}
			
			//COULD NOT SAVE FILE
			else if ( !$f->save_file( $this->get_file_save_path() ) )
			{
				$this->set_validation_error("File could not be saved at (".$save_path."): ".$f->get_error());
				return false;
			}
			
			//CALLBACK FUNCTION for file Processing
			else
			{
				//file processing callback
				$process_callback = $this->properties['process_file'];
				
				
				if(is_callable($process_callback))
				{
					$ret = call_user_func($process_callback, $this->get_file_save_path());
					
					if(!$ret)
					{
						$this->set_validation_error("Process function failed");
					}
					
					return $ret;
				}
				else
				{
					//throw new Exception('File processing callback function not callable');
				}
			}
		}
		
		//SHOULD FILE BE DELETED ?
		else if($to_delete == 'yes')
		{
			$save_location = $this->properties['save_location'];
			$old_file_path = HOMEPATH . '/' . $save_location . '/' . P($this->name.'[old]');
			
			if(file_exists($old_file_path))
			{
				if( unlink($old_file_path) )
				{
					flash_message('info' , 'File was deleted ' . $old_file_path);
					//$this->value = '';
				}
				else
				{
					flash_message('error' , 'Failed to delete file - ' . $old_file_path);
				}
			}
		}
		else
		{
			//NOTHING TO DO
		}
		
		//Nothing uploaded , its fine
		return true;
	}
}


//End