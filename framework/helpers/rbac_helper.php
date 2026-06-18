<?php
/**
	Get the whole family of a particular designation
*/
function get_designation_family($designation_id)
{
	$result = $this->db->query("SELECT * FROM vt_designations");
	
	$ids = array();
	
	return $ids;
}

/**
	Get the whole family of a particular user
	Used for Row Level ownership checking and filtering :|
*/
function get_user_family($user_id)
{
	$db = load_class('Database');
	
	$result = $db->query("SELECT * FROM vt_users");
	$ids = array();
	
	//Prepare an array of all rows
	$rows = array();
	while($r = mysqli_fetch_assoc($result))
	{
		$rows[] = $r;
	}
	$parents = array($user_id);
	while(true)
	{
		$count = 0;
		$next_level_parents = array();
		foreach($rows as $r)
		{
			if( in_array($r['parent_id'] , $parents) and $r['parent_id'] != $r['id'] )
			{
				$ids[] = $r['id'];
				$next_level_parents[] = $r['id'];
				
				$count++;
			}
		}
		$parents = $next_level_parents;
		if($count == 0)
		{
			break;
		}
	}

	return $ids;
}

function get_parent_id($user_id)
{
	$db = load_class('Database');
	
	$parent_id = $db->get_first("SELECT parent_id FROM vt_users WHERE id = '$user_id'");
	
	return $parent_id;
}