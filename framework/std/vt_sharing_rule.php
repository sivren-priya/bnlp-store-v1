<?php
/**
	Data sharing rules beyond the designation hierarchy :)
	
	There has to be a cache of array indicating which user can see which which user , so that we dont do too many database queries all the time.
	That cache can be build as a serialized php array everytime :
	
	Roles , Users , Datasharing rules are changed , like added , edited , deleted
	
	Thats it! my friends
*/
class vt_sharing_rule extends form
{
	function __construct()
	{
		parent::form('vt_sharing_rules');
		
		$this->context_menu['disable_rule'] = array(
			'label' => 'Disable Rule' ,
			'link' => '$class_name/$key/{id}' ,
		);
		
		$this->context_menu['enable_rule'] = array(
			'label' => 'Enable Rule' ,
			'link' => '$class_name/$key/{id}' ,
		);
		
		$view_fields = array(
			//'id' ,
			'enabled' => array('type' => 'boolean', 'class' => 'auto'), 
			'class' => array('label' => 'Class', 'class' => 'auto') ,
			
			'receiver_class' => array(
				'type' => 'list' ,
				'data_set' => array('R' => 'Role' , 'U' => 'User' , 'G' => 'Group'), 
				'class' => 'auto', 
			),
			//'receiver_id' => array('class' => 'auto') ,
			'receiver' , 
			
			//'seniors_allowed' => array('type' => 'boolean') ,

			'provider_class' => array(
				'type' => 'list' ,
				'data_set' => array('R' => 'Role' , 'U' => 'User' , 'G' => 'Group' , 'P' => 'Parent'), 
				'class' => 'auto', 
			),
			//'provider_id' => array('class' => 'auto') ,
			'provider' ,
			
			'permissions' => array('class' => 'auto') ,
			
		);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
			'select' => array(
				'sr.*' ,
				//'class_name' => 'c.name' ,
				'receiver' => "(SELECT CASE sr.receiver_class WHEN 'R' THEN r_r.name WHEN 'U' THEN r_u.first_name END)" ,
				'provider' => "(SELECT CASE sr.provider_class WHEN 'R' THEN p_r.name WHEN 'U' THEN p_u.first_name WHEN 'P' THEN 'Parent' END)" ,
				
			) ,
				
			'from' => 'vt_sharing_rules sr ' ,
			
			'master' => 'sr' ,
			
			'join' => array(
				//'vt_classes c ON sr.class_id = c.id' ,
				
				"vt_roles r_r ON (sr.receiver_class = 'R' AND sr.receiver_id = r_r.id)" ,
				"vt_users r_u ON (sr.receiver_class = 'U' AND sr.receiver_id = r_u.id)" ,
				
				"vt_roles p_r ON (sr.provider_class = 'R' AND sr.provider_id = p_r.id)" ,
				"vt_users p_u ON (sr.provider_class = 'U' AND sr.provider_id = p_u.id)" ,
			
			) ,
			
			'order_by' => 'receiver_id', 
		);
		
		$input_fields = array(
			array(
				array(
					
					//Permissions for which class
					'class' => array(
						'label' => 'Class' ,
						//'type' => 'multitext' ,
						//'dropdowndata' => array('' , 'vt_classes' , 'id' , 'name') ,
						'width' => 'full' ,
						'remarks' => 'Enter multiple classes as comma separated , or * for all classes'
					) ,
					
					//Data receivers
					'receiver_class' => array(
						'type' => 'list' ,
						'data_set' => array('R' => 'Role' , 'U' => 'User' , 'G' => 'Group')
					),
					'receiver_id' ,
					
					'seniors_allowed' => array(
						'type' => 'boolean' ,
						'width' => 'full' ,
						'remarks' => 'The shared data will become visible to all seniors of the receivers.'
					) ,
					
					//Data Providers
					'provider_class' => array(
						'type' => 'list' ,
						'data_set' => array('R' => 'Role' , 'U' => 'User' , 'G' => 'Group' , 'P' => 'Parent')
					),
					
					'provider_id' ,
					
					'juniors_visible' => array(
						'type' => 'boolean' ,
						'width' => 'full' ,
						'remarks' => 'This data that is visible to the provider (by juniors) but not owned , will become visible to the receiver'
					) ,
					
					//Permissions Granted by Provider to Receiver - View , Edit , Delete | Add comes from RBAC grid :)
					'permissions' => array(
						'type' => 'list' ,
						'data_set' => array(
							'V' => 'View Only' ,
							'VE' => 'View + Edit' ,
							'VED' => 'View + Edit + Delete' ,
							'VD' => 'View + Delete' ,
						) ,
						'width' => 'full' ,
						'remarks' => 'Example : VE , VED <br /> { V - View , E - Edit , D - Delete } '
					),
					
					'enabled' => array(
						'type' => 'boolean'
					)
				)
			)
		);
		
		$this->set_input_fields($input_fields);
	}
	
	/**
		Disable a sharing rule
	*/
	function disable_rule($id)
	{
		if($this->db->query("UPDATE vt_sharing_rules SET enabled = 0 WHERE id = '$id'"))
		{
			flash_message("Done");
		}
		
		goback();
	}
	
	/**
		Enable a disabled sharing rule
	*/
	function enable_rule($id)
	{
		if($this->db->query("UPDATE vt_sharing_rules SET enabled = 1 WHERE id = '$id'"))
		{
			flash_message("Done");
		}
		
		goback();
	}
}
