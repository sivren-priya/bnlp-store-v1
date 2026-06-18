<?php
/**
	@class api_processor
	
	@brief
	SERVER SIDE :
	
	@details
	
	Mixin Class
	Api Processor
	To Process API requests
	
	API concepts
	INSERT , UPDATE , SEARCH , DELETE - in a particular module :)
*/

class api_processor
{
	/**
		@brief
		Main function to call to process an api request
		
		@param[in] array $ob The api request object , should contain the controller , method and params
	*/
	function process_api_request($ob)
	{
		$this->api_request_object = $ob;
		//Pre Process Api Request
		$this->pre_par();
		
		//Method name
		$method = $ob['method'];
		
		//Call the correct method
		switch($method)
		{
			//method search
			case 'search' :
			{
				return $this->_o_search();
				break;
			}
				
			case 'raw_sql' :
			{
				return $this->_o_raw_sql();
				break;
			}
			
			//Custom api methods ??
			default :
			{
				if(method_exists($this , $method))
				{
					$params = $this->get_api_params();
					return $this->$method( $params );
				}
				
				else
				{
					$this->api_error = "Function not found";
					return false;
				}
				
				break;
			}
		}
	}
	
	/**
		@brief
		Process a search type api request
		
		@details
		Process search api requests - basically for viewing data
		Now prepare the output - like in XML format
	*/
	function _o_search()
	{
		$ob = $this->api_request_object;
		
		
		//release limits so that -1 , full limit can work
		$this->set_config('no_row_limit', true);
		
		//We may want to process the parameters for additional things or conditions as per our wish
		$params = $this->get_api_params();
		
		$this->set_config('enable_flash' , false);
		
		if($this->get_value_set( 'search' , $params ))
		{
			$rset = $this->rset;
			$vf = $this->get_all_view_fields();
			
			//Prepare XML for rset
			$xml = new DOMDocument('1.0', 'UTF-8');
			
			//response object
			$response = $xml->createElement('response');
			$response = $xml->appendChild($response);
			
			//Wrapper of all rows is the resultset
			$status = $xml->createElement('status' , 'success');
			$response->appendChild($status);
			
			//Wrapper of all rows is the resultset
			$rs = $xml->createElement('resultset');
			$response->appendChild($rs);
			
			foreach($rset as $row)
			{
				$rs_row = $xml->createElement('row');
				$rs_row = $rs->appendChild($rs_row);
				
				foreach($vf as $field => $prop)
				{
					$row_field = $xml->createElement($field , $row[$field]);
					
					if($row_field)
					{
						/* you should enclose the following two lines in a cicle */
						$rs_row->appendChild( $row_field );
					}
					else
					{
						die('createElement failed');
					}
				}
			}
			
			//get the xml output
			$xml_output = $xml->saveXML();
		}
		else
		{
			$this->api_error = "Database error : " . $this->db->error_message() . ' Query was : ' . $this->db->error_query();
			return false;
		}
		
		log_message('info' , $xml_output);
		//Send to browser :)
		die($xml_output);
	}
	
	/**
		@brief
		Process a raw sql in remote api
		
		@details
		This allows a remote system to execute direct SQL commands on this system's database.
		Raw result of the output is send back
	*/
	function _o_raw_sql()
	{
		$ob = $this->api_request_object;
		
		//We may want to process the parameters for additional things or conditions as per our wish
		$params = $this->get_api_params();
		
		//Get the query
		$query = $params['query'];
		$type = $params['type'];
		
		//execute the query
		$result = $this->db->query($query);
		
		
		//Prepare XML for rset
		$xml = new DOMDocument('1.0', 'UTF-8');
		
		$xml->preserveWhiteSpace = false; 
		$xml->formatOutput = true; 
		
		//Wrapper of all rows is the resultset
		$response = $xml->createElement('response');
		$response = $xml->appendChild($response);
		
		
		//$o = array();
		
		//store the query in the response as well
		//$o['query'] = $query;
		$m = $xml->createElement('query' , $query);
		$response->appendChild($m);
				
		if( !is_object($result) )
		{
			if($result)
			{
				//$o['status'] = 'success';
				
				$m = $xml->createElement('status' , 'success');
				$response->appendChild($m);
		
			}
			
			else
			{
				$m = $xml->createElement('status' , 'fail');
				$response->appendChild($m);
		
				$m = $xml->createElement('error_message' , $this->db->error_message() );
				$response->appendChild($m);
				
				//$o['status'] = 'fail';
				//$o['error_message'] = $this->db->error_message();
				//$o['error_number'] = $this->db->error_number();
			}
			//get the xml output
			$xml_output = $xml->saveXML();
		
			die($xml_output);
		}
		
		//Its a resultset , we need extra processing
		else
		{
			//Wrapper of all rows is the resultset
			$rs = $xml->createElement('resultset');
			$rs = $response->appendChild($rs);
			
			foreach($rset as $row)
			{
				$rs_row = $xml->createElement('row');
				$rs_row = $rs->appendChild($rs_row);
				
				foreach($vf as $field => $prop)
				{
					$row_field = $xml->createElement($field , $row[$field]);
					
					if($row_field)
					{
						/* you should enclose the following two lines in a cicle */
						$rs_row->appendChild( $row_field );
					}
					else
					{
						die('createElement failed');
					}
				}
			}
		}
	}
	
	/**
		@brief
		Get the api parameters
		
		@details
		This is called from within the _o_search function
		
		This function may be over-ridden in controller.
	*/
	function get_api_params()
	{
		$ob = $this->api_request_object;
		
		//Parameters
		$params = $ob['params'];
		
		return $params;
	}
	
	/**
		@brief
		Pre Process Api Request, 
		to be overriden
	*/
	function pre_par()
	{
		
	}
}

//End
