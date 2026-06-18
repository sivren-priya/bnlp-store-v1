<?php
	include_once('class.database.php');
	
	class ManageIncident{
		public $link;
		public $table;
		
		
		
		function __construct(){
			
			$db_connection = new dbConnection();
			$this->link=$db_connection->connect();
			$this->table='details';
			return $this->link;
			
			}//end __construct()
			
			function regesterIncident($DATE,$DETAILS,$WITHDRAWAL,$DEPOSIT,$BALANCE){
				
				$query =$this->link->prepare("INSERT INTO ". $this->table. " (DATE,DETAILS,WITHDRAWAL,DEPOSIT,BALANCE) VALUES (?,?,?,?,?)");
				$values= array($DATE,$DETAILS,$WITHDRAWAL,$DEPOSIT,$BALANCE);
				
				$query->execute($values);
				$counts=$query->rowCount();
				return $counts;
				
				}
				
		function trancateTable(){
			$query =$this->link->prepare("TRUNCATE TABLE ". $this->table. "");
			$query->execute();
				$counts=$query->rowCount();
				return $counts;
			}	
		
		
		
}//end Manage
		
?>