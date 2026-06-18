<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	pbx Module
	
*/
class pbx extends form
{
	function __construct()
	{
		parent::form('pbx');
		
		$view_fields = array( 
							'id' => array('class' => 'auto'), 
							'record_added' => array('type' => 'date', 'class'=>'auto', 'label' => 'Recorded'),
							'callerid' => array('class'=>'auto'),
							'identity_number' => array('class'=>'auto'),
							'dob' => array('class'=>'auto', 'type' => 'date'),
							'account_number', 
							'amount' => array('class'=>'auto', 'type' => 'currency'),
							'valid' => array('type' => 'boolean', 'class' => 'auto'), 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'p.*',
												'valid' => "(SELECT id FROM borrowers WHERE uid = p.identity_number LIMIT 1)", 
												) ,
									
								'from' => "pbx p ",
								'master' => 'p', 
								'order_by' => 'record_added', 
								'sort_order' => 'desc', 
								);
		
		$input_fields = array(
							array(
								array(
									'name' => array('rules' => 'required'),
								)
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('teacher' => 'pbx_id');
	}
	
	function import()
	{
		#Load DB for connecting to 3rd server
		$this->load_class('database');
		$db = new Database($host = '106.187.41.13' , $username = 'DeveloperS' , $password = 'Q3YCUZ38YHQN3ZS' , $db = 'asteriskcdrdb');
		
		#Query 3rd server for new calls on PBX
		$result = $db->query("SELECT * FROM nathapps WHERE pulled = '0'");
		$copied = 0;
		$time = date("Y-m-d H:i:s");
		if(mysqli_num_rows($result) > 0)
		{
			while($r = mysqli_fetch_assoc($result))
			{
				$id = $r['id'];
				$language = $r['language'];
				$identity_number = $r['identity_number'];
				$dob = $r['dob'];
				$account_number = $r['account_number'];
				$transfer_type = $r['transfer_type'];
				$amount = $r['amount'];
				$callerid = $r['callerid'];
				$record_added = $r['record_added'];
				
				#Insert PBX data into own server
				if($this->db->query("INSERT INTO pbx(language, identity_number, dob, account_number, transfer_type, amount, callerid, record_added) VALUES('$language', '$identity_number', '$dob', '$account_number', '$transfer_type', '$amount', '$callerid', '$record_added')"))
				{
					#Mark entry as pulled = '1' in 3rd server
					if($db->query("UPDATE nathapps SET pulled = '1', pulled_date = '$time' WHERE id = '$id'"))
					{
						$copied++;
					}
				}
			}
		}
		#Save PBX cronlog
		$this->db->query("INSERT INTO pbx_logs(time, copied) VALUES('$time', '$copied')");
	}
}
//End
