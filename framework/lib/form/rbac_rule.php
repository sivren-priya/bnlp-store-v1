<?php
/**
	Permissions string can have the characters E V D
	V - View
	E - Edit
	D - Delete

*/
class rbac_rule
{
	function nothing()
	{
		//haha
	}
	
	/**
	
	*/
	function get_allowed_ids()
	{
		$allowed_ids = array();
		
		//1. First add the user himself
		$allowed_ids[] = session_get('uid');
		
		//2. Now add his family
		$allowed_ids = array_merge($allowed_ids , (array) get_user_family( session_get('uid')) );
		
		//3. Now comes the data sharing rules
		$allowed_ids = array_merge($allowed_ids , $this->get_data_shares( session_get('uid') , session_get('role_id') ));
		
		return $allowed_ids;
	}
	
	/**
		Get the user ids whose data is shared with this user via the data sharing rules :) #:-S
		Data is shared with a person via ROLE , USER , GROUP
	*/
	function get_data_shares($uid , $u_roles)
	{
		//Final list of allowed ids from sharing rules
		$allowed_ids = array();
		
		//Get the class id
		$class_name = $this->class_name;
		
		if(!strlen($class_name))
		{
			flash_message('error' , 'Trying to get sharing rule of empty class');
			goback();
		}
		
		$class_id = $this->db->get_first(" SELECT id FROM vt_classes WHERE name = '$class_name'");
		
		//Where the receiver is this user's ROLE or this user himself
		$role_ids = implode(' , ' , $u_roles);
		
		$query = "SELECT * FROM vt_sharing_rules WHERE ((receiver_class = 'R' AND receiver_id IN( $role_ids )) OR (receiver_class = 'U' AND receiver_id = '$uid') ) AND (class LIKE '%<$class_name>%' OR class lIKE'%*%')  AND permissions LIKE '%V%' AND enabled = 1";
		
		$result = $this->db->query($query);
		
		$user_ids = array();
		
		while($r = mysqli_fetch_array($result))
		{
			//Get the provider
			$provider_class = $r['provider_class'];
			$provider_id = $r['provider_id'];
					
			switch($provider_class)
			{
				//Provided by a ROLE
				case 'R' :
					//Get all users of this role
					$users = $this->db->query("SELECT user_id FROM vt_user_roles WHERE role_id = '$provider_id'");
					while($u = mysqli_fetch_array($users))
					{
						$user_ids[] = $u['user_id'];
					}
					break;
				
				//Provided by a certain USER
				case 'U' :
					$user_ids[] = $provider_id;
					break;
				
				//Provided by a GROUP of users + roles
				case 'G' :
					//Coming soon
					break;
					
				//Provided by PARENT
				case 'P' :
					$user_ids[] = get_parent_id($uid);
					break;
			}
		}
		
		$allowed_ids = array_merge($allowed_ids , $user_ids);
		
		//Where the receiver is this users group
		//.....
		
		
		return $allowed_ids;
	}
}

//Done