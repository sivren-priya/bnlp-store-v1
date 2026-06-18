<?php
/*
The Nested Sets Class currently based on http://dev.mysql.com/tech-resources/articles/hierarchical-data.html
Author - Omikrosys
Url - http://www.omikrosys.com/
*/

class Nestedsets{

	# $dbob will be initialized by the controller/model or which ever script loads it
	public $dbob;
	public $right_col = 'rgt';
	public $left_col = 'lft';
	public $depth_col = 'depth';
	public $id_col = 'id';
	public $parent_id_col = 'parent_id';
	public $name_col = 'name';
	public $tbl_name = 'category';
	# initialized while adding a node
	public $last_insert_id;

	function getTreeById($id = 1){	//id is the id selected for which u want the tree
		$sql = "SELECT node.$this->id_col, CONCAT(REPEAT('- ', node.depth), node.$this->name_col) AS name " .
			"FROM $this->tbl_name node " .
			"JOIN $this->tbl_name parent " .
			"ON parent.$this->id_col = $id " .
			"AND node.$this->left_col >= parent.$this->left_col " .
			"AND node.$this->left_col <= parent.$this->right_col " .
			"ORDER BY node.$this->left_col";
		return $sql;
		$res = $this->dbob->query($sql) or die($this->dbob->error());
		return $res;
	}

	//Add a Node
	function addNode($parent_id, $tbl_cols, $tbl_vals){
		//lets check whether the parent category has any child or not
		$sql = "SELECT $this->depth_col, $this->left_col, $this->right_col FROM $this->tbl_name WHERE $this->id_col = $parent_id";
		//execute the query
		$res = $this->dbob->query($sql);
		//check whether any row is returned, i.e., whether any such category exists or not
		if(mysqli_num_rows($res) < 1){
			return FALSE;
		}
		//fetch the array
		$arr = mysqli_fetch_assoc($res);
		//now lets check whether the category requested for being parent has any child cat or not
		$sql = "SELECT $this->id_col FROM $this->tbl_name WHERE $this->left_col = {$arr[$this->left_col]} + 1";
		//execute the query
		$res = $this->dbob->query($sql);
		//if there is any child cat
		if(mysqli_num_rows($res) > 0){
			//lock the table for any further write/insert operations
			$this->dbob->query("LOCK TABLE $this->tbl_name WRITE");

			$sql = "SET @myRight := {$arr[$this->right_col]} - 1";
			//execute the query
			$this->dbob->query($sql);
			//execute few more queries as directed/suggested/taught by http://dev.mysql.com/tech-resources/articles/hierarchical-data.html
			$this->dbob->query("UPDATE $this->tbl_name SET $this->right_col = $this->right_col + 2 WHERE $this->right_col > @myRight");
			$this->dbob->query("UPDATE $this->tbl_name SET $this->left_col = $this->left_col + 2 WHERE $this->left_col > @myRight");

			$sql = "INSERT INTO $this->tbl_name ($tbl_cols, $this->parent_id_col, $this->depth_col, $this->left_col, $this->right_col) VALUES($tbl_vals, $parent_id, {$arr[$this->depth_col]} + 1, @myRight + 1, @myRight + 2)";
			$res = $this->dbob->query($sql);
			$affected_rows = $this->dbob->affected_rows($res);
			$this->last_insert_id = $this->dbob->get_last_insert_id();

			//unlock the table for write operations
			$this->dbob->query("UNLOCK TABLES");
			if($affected_rows > 0) return TRUE;
		}
		//if theres no child cat
		else{
			//lock the table for any further write/insert operations
			$this->dbob->query("LOCK TABLE $this->tbl_name WRITE");

			$sql = "SET @myLeft := {$arr[$this->left_col]}";
			//execute the query
			$this->dbob->query($sql);
			//execute few more queries as directed/suggested/taught by http://dev.mysql.com/tech-resources/articles/hierarchical-data.html
			$this->dbob->query("UPDATE $this->tbl_name SET $this->right_col = $this->right_col + 2 WHERE $this->right_col > @myLeft");
			$this->dbob->query("UPDATE $this->tbl_name SET $this->left_col = $this->left_col + 2 WHERE $this->left_col > @myLeft");

			$sql = "INSERT INTO $this->tbl_name ($tbl_cols, $this->parent_id_col, $this->depth_col, $this->left_col, $this->right_col) VALUES($tbl_vals, $parent_id, {$arr[$this->depth_col]} + 1, @myLeft + 1, @myLeft + 2)";
			$res = $this->dbob->query($sql);
			$affected_rows = $this->dbob->affected_rows($res);
			$this->last_insert_id = $this->dbob->get_last_insert_id();

			//unlock the table for write operations
			$this->dbob->query("UNLOCK TABLES");
			if($affected_rows > 0) return TRUE;
		}
		return FALSE;
	}

	//Delete a Node
	function deleteNode($id){
		$sql = "SELECT $this->id_col, $this->left_col, $this->right_col, $this->parent_id_col FROM $this->tbl_name WHERE $this->id_col = $id";
		$res = $this->dbob->query($sql);
		if(mysqli_num_rows($res) < 1){
			return FALSE;
		}
		$arr = mysqli_fetch_assoc($res);
		$sql = "SELECT $this->id_col FROM $this->tbl_name WHERE $this->parent_id_col = $id";
		$res = $this->dbob->query($sql);

		//if there is no child
		if(mysqli_num_rows($res) == 0){
			$this->dbob->query("LOCK TABLE $this->tbl_name WRITE");

			$sql = "SELECT @myLeft := {$arr[$this->left_col]}, @myRight := {$arr[$this->right_col]}, @myWidth := $this->right_col - $this->left_col + 1 " .
				"FROM $this->tbl_name " .
				"WHERE $this->id_col = $id";
			$this->dbob->query($sql);

			$res = $this->dbob->query("DELETE FROM $this->tbl_name WHERE $this->left_col BETWEEN @myLeft AND @myRight");
			$affected_rows = $this->dbob->affected_rows($res);

			$this->dbob->query("UPDATE $this->tbl_name SET $this->right_col = $this->right_col - @myWidth WHERE $this->right_col > @myRight");
			$this->dbob->query("UPDATE $this->tbl_name SET $this->left_col = $this->left_col - @myWidth WHERE $this->left_col > @myRight");

			$this->dbob->query("UNLOCK TABLES");
			if($affected_rows > 0) return TRUE;
		}
		//else if there is a child
		else{
			$this->dbob->query("LOCK TABLE $this->tbl_name WRITE");

			$sql = "SELECT @myLeft := $this->left_col, @myRight := $this->right_col, @myWidth := $this->right_col - $this->left_col + 1 " .
				"FROM $this->tbl_name " .
				"WHERE $this->id_col = $id";
			$this->dbob->query($sql);

			$res = $this->dbob->query("DELETE FROM $this->tbl_name WHERE $this->left_col = @myLeft");
			$affected_rows = $this->dbob->affected_rows($res);

			$this->dbob->query("UPDATE $this->tbl_name SET $this->right_col = $this->right_col - 1, $this->left_col = $this->left_col - 1, $this->depth_col = $this->depth_col - 1 WHERE $this->left_col BETWEEN @myLeft AND @myRight");
			$this->dbob->query("UPDATE $this->tbl_name SET $this->parent_id_col = {$arr[$this->parent_id_col]} WHERE $this->parent_id_col = $id");
			$this->dbob->query("UPDATE $this->tbl_name SET $this->right_col = $this->right_col - 2 WHERE $this->right_col > @myRight");
			$this->dbob->query("UPDATE $this->tbl_name SET $this->left_col = $this->left_col - 2 WHERE $this->left_col > @myRight");

			$this->dbob->query("UNLOCK TABLES");
			if($affected_rows > 0) return TRUE;
		}
		return FALSE;
	}

	//Move a Node. based on -> http://stackoverflow.com/questions/889527/mysql-move-node-in-nested-set
	function moveNode($id, $parent_id){	//$parent_id is the new parent id
		$sql = "SELECT $this->left_col, $this->right_col, $this->depth_col, $this->parent_id_col FROM $this->tbl_name WHERE $this->id_col = $id";
		$res = $this->dbob->query($sql);
		if( mysqli_num_rows($res) < 1){
			return FALSE;
		}
		$node = mysqli_fetch_assoc($res);
		$node[$this->id_col] = $id;
		
		if( $id == $parent_id || intval($node[$this->parent_id_col]) == $parent_id ) { $this->movement = FALSE; return TRUE; }
		$this->movement = TRUE;

		$sql = "SELECT $this->left_col, $this->right_col, $this->depth_col FROM $this->tbl_name WHERE $this->id_col = $parent_id";
		$res = $this->dbob->query($sql);
		if( mysqli_num_rows($res) < 1){
			return FALSE;
		}
		$parent = mysqli_fetch_assoc($res);
		$parent[$this->id_col] = $parent_id;

		$iSize = $node[$this->right_col] - $node[$this->left_col] + 1;
		$depth_dif = $node[$this->depth_col] - ($parent[$this->depth_col] + 1);

		//lock the table for any further write/insert operations
		$this->dbob->query("LOCK TABLE $this->tbl_name WRITE");

	  	// step 1: temporary "remove" moving node
		$sql = "UPDATE $this->tbl_name SET $this->left_col = 0-($this->left_col), $this->right_col = 0-($this->right_col) " .
			"WHERE $this->left_col >= {$node[$this->left_col]} AND $this->right_col <= {$node[$this->right_col]}";

		$this->dbob->query($sql);

		// step 2: decrease left and/or right position values of currently 'lower' items (and parents)

		$sql = "UPDATE $this->tbl_name SET $this->left_col = $this->left_col - $iSize " .
			"WHERE $this->left_col > {$node[$this->right_col]}";

		$this->dbob->query($sql);

		$sql = "UPDATE $this->tbl_name SET $this->right_col = $this->right_col - $iSize " .
			"WHERE $this->right_col > {$node[$this->right_col]}";

		$this->dbob->query($sql);

		// step 3: increase left and/or right position values of future 'lower' items (and parents)

		$sql = "UPDATE $this->tbl_name SET $this->left_col = $this->left_col + $iSize " .
			"WHERE $this->left_col >= ".($parent[$this->right_col] > $node[$this->right_col] ? $parent[$this->right_col] - $iSize : $parent[$this->right_col]);

		$this->dbob->query($sql);

		$sql = "UPDATE $this->tbl_name SET $this->right_col = $this->right_col + $iSize " .
			"WHERE $this->right_col >= ".($parent[$this->right_col] > $node[$this->right_col] ? $parent[$this->right_col] - $iSize : $parent[$this->right_col]);

		$this->dbob->query($sql);

		// step 4: move node (ant it's subnodes) and update it's parent item id

		$sql = "UPDATE $this->tbl_name SET " .
			"$this->left_col = 0-($this->left_col) + " . ($parent[$this->right_col] > $node[$this->right_col] ? $parent[$this->right_col] - $node[$this->right_col] - 1 : $parent[$this->right_col] - $node[$this->right_col] - 1 + $iSize) . ", " .
			"$this->right_col = 0-($this->right_col) + " . ($parent[$this->right_col] > $node[$this->right_col] ? $parent[$this->right_col] - $node[$this->right_col] - 1 : $parent[$this->right_col] - $node[$this->right_col] - 1 + $iSize) . ", " .
			"$this->depth_col = $this->depth_col - ($depth_dif) " .
			"WHERE $this->left_col <= 0-{$node[$this->left_col]} AND $this->right_col >= 0-{$node[$this->right_col]}";
//echo $sql;
		$this->dbob->query($sql);

		$sql = "UPDATE $this->tbl_name SET $this->parent_id_col = {$parent[$this->id_col]} " .
			"WHERE $this->id_col = {$node[$this->id_col]}";

		$this->dbob->query($sql);

		$this->dbob->query("UNLOCK TABLES");
		return TRUE;
	}

	//Rebuilds the entire nested set tree of the associated table.
	function rebuildTree(){

	}

}
