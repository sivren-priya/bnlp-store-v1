<?php

class qms_counter extends form
{
	function __construct()
	{
		parent::form('qms_counters');
		define('AJAX', false);
		//$this->context_menu['mlcb_create'] = array('label' => 'Create MLCB Application', 'link' => 'mlcb_application/add/{uid}');
		$view_fields = array( 
							'created_at' => array('class' => 'auto', 'type'=>'date','label'=>'Date'), 
							'counter_name' => array('label' => 'Counter Name','link' => 'qms_counter/edit?id={id}'),
							);
		$this->set_view_fields($view_fields);

		$this->view_code = array(
								'select' => array(
												'q.*',
												'q.counter_name',
												) ,
								'from' => "qms_counters q",
								'order_by' => array('q.id' => 'DESC'),
								);
		$input_fields = array(
							array(
								array(
									'counter_name' => array('rules' => 'required'), 
									
								), 
							)
						);
		$this->set_input_fields($input_fields);

		
	}
	function super_unique($array,$key)
    {
       $temp_array = [];
       foreach ($array as &$v) {
           if (!isset($temp_array[$v[$key]]))
           $temp_array[$v[$key]] =& $v;
       }
       $array = array_values($temp_array);
       return $array;

    }
	function call(){
		//date_default_timezone_set("Asia/Kolkata"); //remove this line before final deploy to the server.

		$date = date("Y-m-d");
		if($_POST){
			//print_r($_POST); die();
			if(isset($_POST['missedn']) && $_POST['missedn']!=''){
				$missedn = $_POST['missedn'];
				$qry = $this->db->query("UPDATE qms_calls SET `is_missed` = CASE WHEN `is_missed` = '0' THEN '1' WHEN `is_missed` = '1' THEN '0' ELSE `is_missed` END where queue_id = $missedn");
				flash_message("success", "Missed queue status has been changed successfully.");
				goback();
				//die("UPDATE qms_calls SET `is_missed` = CASE WHEN `is_missed` = '0' THEN '1' WHEN `is_missed` = '1' THEN '0' ELSE `is_missed` END where queue_id = $missedn");
			}
			//$counter = $_POST['counter'];
			$counter = session_get('counter_id');
				if(empty($counter)){
					flash_message("error", "You did not select counter no. while login. Please logout and login again by selecting your counter number");
				}
			if(!empty($counter)){
				/*****************************************************/
				//GET NEXT QUEUE ID
				$queue_id = $this->db->get_first("select a.id from qms_queues as a where a.id not in (select DISTINCT queue_id from qms_calls) AND DATE(a.created_at)='$date' order by a.id asc limit 1");
				//CHECK IF RECALL IS CLICKED, THEN QUEUE NUMBER IS SUBMITTED BY STAFF
				if(!empty($_POST['irecall'])){
					$queue_id = $_POST['irecall'];
				}
				/*****************************************************/
				//$queue_id = 1;

				$counter_id = $counter;
				$user_id = session_get('uid');
				if(!empty($queue_id)){
					$qry = $this->db->query("INSERT INTO qms_calls (queue_id,counter_id,user_id,called_date) values($queue_id,$counter_id,$user_id,'$date')");
				}else{
					flash_message("error", "Queue is processed successfully. Nothing to process now.");
				}
			}
		}
		$counter_name = $this->db->query("SELECT counter_name,id from qms_counters order by counter_name");
		$rows = array();
				if(mysqli_num_rows($counter_name) >0){
					while($r = mysqli_fetch_assoc($counter_name)){
					    $rows[] = $r;
					}
					$data['counter_name'] = $rows;

					//echo '<pre>'; print_r($data); die();
		}
		
		/*****************************************************/
		$queue_id_string = '';
		$calls = $this->db->query("SELECT b.queue_number AS queue_number,a.counter_name,b.id as queue_id,c.created_at,c.is_missed,c.id from qms_counters as a, qms_queues as b, qms_calls as c where DATE(b.created_at)='$date' AND a.id=c.counter_id AND b.id=c.queue_id order by c.id desc");
		//die("SELECT b.queue_number AS queue_number,a.counter_name,b.id as queue_id,c.created_at,c.is_missed,c.id from qms_counters as a, qms_queues as b, qms_calls as c where DATE(b.created_at)='$date' AND a.id=c.counter_id AND b.id=c.queue_id order by c.id desc");
		$sort = array();
		$ro = array();
				if(mysqli_num_rows($calls) >0){
					while($r = mysqli_fetch_assoc($calls)){
					    $ro[] = $r;
					    $queue_id_string .= $r['queue_id'].",";
					}
					
					$queue_id_string = rtrim($queue_id_string,',');
					$ro = $this->super_unique($ro,'queue_number');
					$data['calls'] = $ro;
					$queue_id_string = implode(',',array_unique(explode(',', $queue_id_string)));

					//echo '<pre>'; print_r($queue_id_string); die();
				}	
		/*****************************************************/
		//$queue_id_string = '';
		if(empty($queue_id_string)){
			$queue = $this->db->query("SELECT queue_number,id as queue_id from qms_queues where DATE(created_at)='$date'");
		}else{
			$queue = $this->db->query("SELECT queue_number,id as queue_id from qms_queues where DATE(created_at)='$date' and id not in ($queue_id_string)");
		}
		$row = array();
				if(mysqli_num_rows($queue) >0){
					while($r = mysqli_fetch_assoc($queue)){
					    $row[] = $r;
					}
					$data['queue'] = $row;
					//echo '<pre>'; print_r($data); die();
				}			

		$current_queue = '';
		$current_queue_qr = $this->db->query("SELECT queue_id FROM qms_calls WHERE DATE(created_at)='$date' ORDER BY id DESC LIMIT 1");
		//die("select queue_id from qms_calls where DATE(created_at)='$date' order by id desc limit 1");
		if(mysqli_num_rows($current_queue_qr) >0){ 
			while($res = mysqli_fetch_assoc($current_queue_qr)){
				$current_queue = $res['queue_id'];
				//echo "A=".$res['queue_id']."<br>";
				//print_r($current_queue);
			}
			
			
		}	
		//die();
		//die($current_queue);
		$data['current_queue_id'] = $current_queue;	

		$this->load_view('qms_call' , $data);
	}
	function queue(){
		
		//$this->current_queue();
		$this->load_view('qms_queue' , $data);
	}
	function current_queue(){
		//date_default_timezone_set("Asia/Kolkata"); //remove this line before final deploy to the server.
		/*****************************************************/
		$date = date("Y-m-d");
		$counter_name = "";
		$queue_number = "";
		$current_queue = '';
		$current_queue_qr = $this->db->query("select queue_id from qms_calls where DATE(created_at)='$date' order by id desc limit 1");
		if(mysqli_num_rows($current_queue_qr) >0){ 
			$r = mysqli_fetch_assoc($current_queue_qr);
			$current_queue = $r['queue_id'];
			//print_r($r);
		}
		//die($current_queue);
		$latest_call = $this->db->query("SELECT a.counter_name,b.queue_number from qms_counters as a, qms_queues as b, qms_calls as c where c.queue_id=b.id and c.counter_id=a.id and DATE(c.created_at)='$date' AND b.id=$current_queue");
		//die("SELECT a.counter_name,b.queue_number from qms_counters as a, qms_queues as b, qms_calls as c where c.queue_id=b.id and c.counter_id=a.id and DATE(c.created_at)='$date' AND b.id=$current_queue");
		if(mysqli_num_rows($latest_call) >0){
					while($r = mysqli_fetch_assoc($latest_call)){
					    $counter_name = $r['counter_name'];
					    $queue_number = $r['queue_number'];
					    
					}
		}
		$data['current_counter_name'] = $counter_name;
		$data['current_queue_number'] = $queue_number;
		//echo 'queue_id='.$current_queue."<br>".$queue_number; die();
		/**********************NEW MISSED QUEUE***************/

		/**********************VIP****************************/ 
		$vip_queue_qr = $this->db->query("SELECT vip from onlineapps where id=$queue_number limit 1");
		$vip_status = '';
		if(mysqli_num_rows($vip_queue_qr) >0){ 
			$r = mysqli_fetch_assoc($vip_queue_qr);
			$vip_status = $r['vip'];
			//print_r($r);
		}
		if($vip_status==1){
			$data['vip'] = 'V';
		}else{
			$data['vip'] = '';
		}
		
		/**********************VIP****************************/  
		$sg_array = array();
		$mq = $this->db->query("select id,queue_number from qms_queues where DATE(created_at)='$date'");
		if(mysqli_num_rows($mq) >0){
			while($rmq = mysqli_fetch_assoc($mq)){
				$queue_id = $rmq['id'];
				/*******************START NEW QUERY*****************/
				$mcall = $this->db->query("SELECT queue_id,is_missed from qms_calls where queue_id=$queue_id and DATE(created_at) = '$date' order by id desc limit 1");
				if(mysqli_num_rows($mcall) >0){
					while($rcall = mysqli_fetch_assoc($mcall)){
						if($rcall['is_missed']==1){
							$sg_array[] = $rmq['queue_number'];
						}
					}
				} 
				/*******************END NEW QUERY*******************/ 
			}
		}
		$data['is_missed'] = $sg_array;
		/*****************************************************/ 
		/*****************************************************/ 

		/*****************************************************/ 
		$counter_names = "";
		$queue_numbers = "";
		$latest_calls = $this->db->query("SELECT a.counter_name,b.queue_number from qms_counters as a, qms_queues as b, qms_calls as c where c.queue_id=b.id and c.counter_id=a.id and DATE(c.created_at)='$date' AND b.id <> $current_queue limit 4");
		$recent = array();
		if(mysqli_num_rows($latest_calls) >0){
					while($r = mysqli_fetch_assoc($latest_calls)){
					    //$counter_names = $r['counter_name'];
					    //$queue_numbers = $r['queue_number'];
					    $recent[] = $r;
					}
					$data['recent'] = $recent;
		}
		/*****************************************************/ 
		die(json_encode($data));
		//print_r($data); die();
	}

}
//End
