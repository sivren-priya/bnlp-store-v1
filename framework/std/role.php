<?php
/**
	@class role
	
	@brief
	Form controller for managing roles from Admin Menu
	
	@details
	Root user gets an option to generate permission
*/
class role extends form
{
	function __construct()
	{
		parent::form('vt_roles');
		
		$this->post_head['set_permission'] = array(
			'label' => 'Set Permission' ,
			'link' => 'role/set_permission/{id}', 
		);
		
		//Some options for root login
		if(is_root())
		{
			$this->post_head['generate_permission'] = array(
				'label' => 'Generate Permission' ,
				'link' => 'role/generate_permission/{id}'
			);
		}
		
		$view_fields = array(
			'id' => array('class' => 'auto'),
			'name' ,
			'code'
		);
		$this->set_view_fields($view_fields);
		
		$input_fields = array(
			array(
				array(
					
					'name' => array(
						'rules' => 'required' ,
					) ,
					
					/*
					'code' => array(
						'remarks' => 'The code of this role'
					) 
					*/
				)
			)
		);
		
		$this->set_input_fields($input_fields);
	}
	
	/**
		Generate permissions for a role when its created.
	*/
	function do_after_insert()
	{
		$role_id = $this->last_insert_id;
		$this->_generate_permission($role_id);
	}
	
	/**
		Direct function Generate permission entries for a particular ROLE
	*/
	function generate_permission($role_id)
	{
		$this->_generate_permission($role_id);
		goback();
	}
	
	/**
		Generate permission entries for a particular ROLE
		
		@details
		We should not do a goback() inside this function since it is being called from do_after_insert as well and it should return
	*/
	function _generate_permission($role_id)
	{
		$result = $this->db->query("SELECT * FROM vt_methods");
		
		if(mysqli_num_rows($result))
		{
			$vals = array();
			while($r = mysqli_fetch_array($result))
			{
				$method_id = $r['id'];
				$vals[] = "($role_id , $method_id , 1)";
			}
			$vals = implode(' , ' , $vals);
			$query = "INSERT IGNORE INTO vt_permissions(role_id , method_id , permission) VALUES $vals";
			
			if($this->db->query($query))
			{
				flash_message('Permissions generated successfully');
				return true;
			}
			else
			{
				flash_message('error' , 'Permission Generation Failed');
				
				//Flash query if not in production mode
				//if(ENVIRONMENT == 'testing' or ENVIRONMENT == 'development')
				//{
					flash_message('info' , 'Query : '.$this->db->error_query());
				//}
				
				$this->log_db_error();
				return false;
			}
		}
		//else
		//{
		
		flash_message('info' , 'No methods to generate permission');
		//}
		
		return true;
	}
	
	/**
		Set the permissions of a particular ROLE using a GRID
	*/
	function set_permission($role_id)
	{
		//Save the permission if form submitted
		if(P('submit') == 'Save')
		{
			//Save
			$methods = $_POST['method'];
			
			//First switch off , since unchecked checkboxes are not available :?
			$this->db->query("UPDATE vt_permissions SET permission = 0 WHERE role_id = '$role_id'");
			
			$data_set = array();
			foreach($methods as $method_id => $val)
			{
				$a = array();
				$a['role_id'] = $role_id;
				$a['method_id'] = $method_id;
				$a['permission'] = $val == 'on' ? 1 : 0;
				
				$data_set[] = $a;
			}
			
			$headings = array_keys($data_set[0]);
			
			if($this->db->insert_multiple('vt_permissions' , $data_set , $headings))
			{
				flash_message('Permission Table updated');
				
				/*
					Now clear file cache
					Since changing role permissions can change the menu structure , which is cached
				*/
				
				//Clear file cache , e.g. when language changed then menus need to be regenerated :)
				cleardir('tmp/cache');
				
				if(ENVIRONMENT == 'testing' or ENVIRONMENT == 'development')
				{
					flash_message('info' , 'tmp/cache cleared');
				}
			}
			else
			{
				flash_message('error' , 'Permission Table update failed');
				flash_message('info' , 'Query : '.$this->db->error_query());
			}
		}
		
		//Draw the grid
		
		//Get method list
		$preset_functions = array('edit', 'export', 'frozen_add', 'import', 'index', 'search', 'quick_search', 'view', 'bookmark', 'detailed_view', 'dashboard', 'cumulation', 'add', 'delete');
		
		$result = $this->db->query("SELECT m.name as method , COUNT(m.id) as method_count FROM vt_methods as m GROUP BY m.name ORDER BY method_count DESC , m.name");
		
		$headings = array();
		while($r = mysqli_fetch_assoc($result))
		{
			//$headings[] = $r['method'];
			
			//list of custom functions
			if(!in_array($r['method'], $preset_functions))
			{
				$custom_functions[] = $r['method'];
			}
			else
			{
				$headings[] = $r['method'];
			}
		}
		
		$result = $this->db->query("SELECT p.* , m.name as method , c.name as class FROM vt_permissions as p LEFT JOIN vt_methods as m ON p.method_id = m.id LEFT JOIN vt_classes as c ON m.class_id = c.id WHERE role_id = '$role_id' ORDER BY class , m.id");
		//print "<pre>"; print_r($result);
		$role_name = $this->db->get_first("SELECT name FROM vt_roles WHERE id = '$role_id'");
		
		/*
		//basic functions and what group functions they enable
		$basic_headings = array(
			//'all' => array('add' , 'edit' , 'view' , 'search' , 'quick_search' , 'delete'),
			'add' => array('add' , 'frozen_add'), 
			'edit' => array('edit'),
			'view' => array('view' , 'search' , 'quick_search' , 'detailed_view' ),
			'delete' => array('delete') ,
			'import' => array('import') ,
			'export' => array('export') ,
		);
		*/
		/*
			Basic page
		*/
		
		$content = '';
		
		$content .= '<form method="post">
		
		<table class="entry_form_table">
		<tr>
		<td>
			<div class="tabbed_pages">
			<ul id="input_page_h">
				
				<li>Standard Functions</li>
			</ul>
			
			<div id="input_box">';
/*
			<div class="input_page">
				<div class="input_section">
					<!-- Print the Input Sections -->
					<h1 class="input_section_h">Basic Functions</h1>
					<div class="input_section_fields">

					<table class="entry" style="table-layout:fixed;">
					
					<colgroup style="width:150px; background:#FEFFE6;"></colgroup>
					<colgroup span="6" style="background:#f0f0f0; width:50px;"></colgroup>
					
					<tr>
						<td>Component</td>
						
						<td colspan="6"><center><b>Functions</b></center></td>
						<td></td>
					</tr>
					<tr>

					<td style="width:150px;"></td>';
	*/
	/*	
		foreach($basic_headings as $h => $m)
		{
			$content .= "<td style=\"width:50px;\"><b>".make_title($h)."</b></td>";
		}
		
		$content .= '<td></td></tr>';
		**/
		/*
		$arr = array();
		if(mysqli_num_rows($result))
		{
			while($r = mysqli_fetch_array($result))
			{
				$class = $r['class'];
				$method = $r['method'];
				$method_id = $r['method_id'];
				
				$permissions[$method_id] = $r['permission'];
				
				
				$arr[$class][$method] = $method_id;
			}
			
			$method_ids = $arr;
		}
		else
		{
			flash_message('error' , 'No permission entries found');
		}
		
		//Echo the checkboxes now , classwise
		foreach($arr as $class => $method_set)
		{
			//first column , class name
			$content .= "<tr><td>".make_title($class)."</td>";
			
			//next column onwards functions
			foreach($basic_headings as $name => $methods)
			{
				$enabled = false;
				
				$ids = array();
				foreach($methods as $method)
				{
					if(isset($arr[$class][$method]))
					{
						$method_id = $arr[$class][$method];
						//bitwise or
						$enabled = $enabled | $permissions[$method_id];
						
						$ids[] = $method_id;
						
						//$c = $permissions[$method_id] == 1 ? 'checked="checked"' : '';
						//$content .= "<td> <input type=\"checkbox\" name=\"method[$method_id]\" $c /></td>";
					}
					//else
					{
						//$content .= "<td></td>";
					}
				}
				
				$c = '';
				if($enabled)
				{
					$c = 'checked=\"checked\"';
				}
				//else
				//{
					//$content .= "<td><input type=\"checkbox\" /></td>";
				//}
				
				//They dont have a name , since they are virtual , not real , they contain the ids they need to switch on or off
				$content .= "<td><input type=\"checkbox\" $c data-ids=\"" . implode(',' , $ids) ."\" onchange=\"select_rbac_method(this);\" /></td>";
			}
			
			$content .= "<td></td></tr>";
		}
		
		$content .= '
				</table>
				</div>
				<!-- End of input_section_fields-->
			</div>
			<!-- End of input_section-->
			
			
		</div>
		<!-- End of input_page-->
		
		
		';
		*/
		//Clear both is necessary since child boxes are float left
		/*
			Next section - Advanced Page
		*/

		$content .= '
			<div class="input_page">
				<div class="input_section">
					<!-- Print the Input Sections -->
					<h1 class="input_section_h">Standard Functions</h1>
					<div class="input_section_fields">

					<table class="entry">
					<colgroup style="width:150px; background:#FEFFE6;"></colgroup>
					<colgroup style="width:150px; background:#FEFFE6;"></colgroup>
					
					<colgroup span="16" style="background:#f0f0f0; width:50px;"></colgroup>
					
					<tr>
						<td>Component</td>
						<td></td>
						<td colspan="16"><center><b>Functions</b></center></td>
						<td></td>
					</tr>
					<tr>
					<td></td>
					<td>Select All</td>
		';
		
		foreach($headings as $h)
		{
			$content .= "<td style=\"width:50px;\"><b>".make_title($h)."</b></td>";
		}
		
		$content .= '<td></td></tr>';
		
		$arr = array();
		$carr = array();
		if(mysqli_num_rows($result))
		{
			//Go to starting :)
			mysqli_data_seek($result , 0);
			while($r = mysqli_fetch_array($result))
			{
				$class = $r['class'];
				$method = $r['method'];
				$method_id = $r['method_id'];
				
				$permissions[$method_id] = $r['permission'];
				
				$arr[$class][$method] = $method_id;
				
				if(!in_array($method, $preset_functions))
				{
					$carr[$class.':'.$method] = $method_id;
				}
			}
		}
		else
		{
			flash_message('error' , 'No permission entries found');
		}
		
		foreach($arr as $class => $method_set)
		{
			$content .= "<tr><td> $class</td><td><input type=\"checkbox\" onclick=\"$(this).closest('tr').find('input[type=checkbox]').attr('checked' , $(this).is(':checked')); \" /></td>";
			
			foreach($headings as $method)
			{
				if(isset($arr[$class][$method]))
				{
					$method_id = $arr[$class][$method];
					$c = $permissions[$method_id] == 1 ? 'checked="checked"' : '';
					$content .= "<td> <input type=\"checkbox\" name=\"method[$method_id]\" $c id=\"method_{$method_id}\" /></td>";
				}
				else
				{
					$content .= "<td></td>";
				}
				
			}
			
			$content .= "<td></td></tr>";
		}
		
		$content .= '
		</table>
				</div>
		<!-- End of input_section_fields-->
	</div>
	<!-- End of input_section-->
	
	
</div>
<!-- End of input_page-->
</div>
		<!-- the full tab container ends here ?? -->
	</div>
	
	<br /><br />
	
	<ul id="input_page_h">
		<li class="active">Custom Functions</li>
	</ul>
	
	<div id="input_box">

			<div class="input_page">
				<div class="input_section" id="" style="width: 49%;">
					<!-- Print the Input Sections -->
					<h1 class="input_section_h">Custom Functions</h1>
					<div class="input_section_fields">
						<table class="entry" style="table-layout:fixed;">';
		
		foreach($carr as $func => $method_id)
		//foreach($custom_functions as $m)
		{
			
			$temp = make_title($func);
			if ($temp == "Online Applications Gm:gm Assign Officer") {
				$temp = "Online Applications Gm: Assign Officer";
			}

			if ($temp == "Online Applications Fortune Credit:fortune Assign Officer") {
				$temp = "Online Applications Fortune Credit: Assign Officer";
			}

			if ($temp == "Online Application Advance Planners Credit:assign Officer") {
				$temp = "Online Application Advance Planners Credit: Assign Officer";
			}

			if ($temp == "Online Applications Bugis:bugis Assign Officer") {
				$temp = "Online Applications Bugis: Assign Officer";
			}

			if ($temp == "Online Applications A1 Credit:a1 Assign Officer") {
				$temp = "Online Applications A1 Credit:Assign Officer";
			}

			if ($temp == "Online Applications 365 Credit:assign Officer 365") {
				$temp = "Online Applications 365 Credit: Assign Officer";
			}


				

				

				
			$content .= "<tr><td>".$temp."</td>";
			$c = $permissions[$method_id] == 1 ? 'checked="checked"' : '';
			$content .= "<td> <input type=\"checkbox\" name=\"method[$method_id]\" $c id=\"method_{$method_id}\" /></td>";
					
			
			//$content .= "<td><input type=\"checkbox\" onchange=\"select_rbac_method(this);\" /></td></tr>";
		}
		
		$content .= '
					</table>
				</div>
				<!-- End of input_section_fields-->
			</div>
			<!-- End of input_section-->
			<div style="clear:both"></div>
		</div>
		<!-- End of input_page-->
	
	</td></tr></table>	
		
		<div class="go">
			<input type="submit" name="submit" value="Save" class="save"/>
			<input type="reset" value="Cancel Changes" class="clear" title="Undo all permission changes" />
		</div>
		
		
		
		</form>';
		
		$data  = array('title' => "Set permissions for role - $role_name" , 'content' => $content);
		
		$this->load->view('basict' , $data);
		
	}
}
