<?php
/**
	Author : Puneet Pugalia
	Url : http://www.omikron.in/
	
	account_transfer Module
	
*/
class account_transfer extends form
{
	function __construct()
	{
		parent::form('vouchers');
		load_helper("loan");
		
		define('AJAX', false);
		
		$view_fields = array( 
							'date' => array('class' => 'auto', 'type'=>'date'), 
							'book_ledger' => array('label'=>'From', 'link'=>'account_transfer/detailed_view/{id}'), 
							'ledger' => array('label'=>'To', 'class' => 'auto'),
							'narration' => array('class' => 'auto'), 
							'amount' => array('class' => 'auto', 'type'=>'currency'), 
							);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
								'select' => array(
												'v.*',
												'ledger' => 'l.name', 
												'book_ledger' => 'l1.name', 
												) ,
									
								'from' => "vouchers v ",
								'master' => 'v', 
								'join' => array(
									'ledgers l ON v.ledger_id=l.id', 
									'ledgers l1 ON v.book_ledger_id=l1.id', 
									), 
								'where' => array("entry_mode='A' AND v.id = v.parent_voucher_id AND v.deleted = 0")
								);
		
		$input_fields = array(
							array(
								array(
									'date' => array('type' => 'date', 'rules' => 'required'),
									'book_ledger_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('book_ledger_id', 'ledgers', 'id', 'name', 'name'), 
										'label'=>'From', 
										'module'=>'ledger', 
										'class'=>'ledger', 
										'where'=>"ledger_type_id != '4' AND borrower_id = '0'", 
									),
									'ledger_id' => array(
										'type'=>'dropdown', 
										'dropdowndata'=>array('ledger_id', 'ledgers', 'id', 'name', 'name'), 
										'label'=>'To', 
										'module'=>'ledger', 
										'class'=>'ledger', 
										'where'=>"ledger_type_id != '4' AND borrower_id = '0'", 
									),
									'amount' => array(
										//'type' => 'numeric'
									),
									'narration' => array('type' => 'multitext'), 
								), 
							)
						);
		$this->set_input_fields($input_fields);
		
		//$this->secondary_modules = array('teacher' => 'account_transfer_id');
	}

	function validate_input()
	{
		if($this->called_method == "edit" || $this->called_method == "add")
		{
			if(!month_check_for_date($this->get_input('date')))
			{
				$this->validation_errors['date'] = "Cannot use the date you have specified. The date is locked for any entry.";
				return false;
			}
		}
			
		return $this->__call('validate_input');
	}
	
	function process_data_set()
	{
		//Txn type = Receipt = P
		//Pay Type = O (Other/Non-loan related)
		$this->data_set['transaction_type'] = "P";
		$this->data_set['pay_type'] = "O";
		$this->data_set['entry_mode'] = "A";
		
		$this->data_set['reference_number'] = 0; //Its 0 for non-loan txns
		$this->data_set['entry_id'] = 0; //Entry_id is deprecated
	}
	
	function do_after_insert($id)
	{
		if($this->db->query("UPDATE vouchers SET parent_voucher_id = '$id' WHERE id = '$id'"))
		{
			$voucher_data['date'] = $this->get_input('date');
			$voucher_data['transaction_type'] = "R"; // Reverse of original entry
			$voucher_data['pay_type'] = "O";
			$voucher_data['amount'] = $this->get_input('amount');
			$voucher_data['narration'] = $this->get_input('narration');
			$voucher_data['ledger_id'] = $this->get_input('book_ledger_id'); //Reverse
			$voucher_data['book_ledger_id'] = $this->get_input('ledger_id'); //Reverse
			$voucher_data['parent_voucher_id'] = $id;
			$voucher_data['entry_mode'] = "A";
			
			#Duplicate entry for account transfer in vouchers table
			//$sql = "INSERT INTO vouchers(date, transaction_type, pay_type, amount, narration, entry_mode, ledger_id, book_ledger_id, parent_voucher_id) VALUES('$date', '$transaction_type', '$pay_type', '$amount', '$narration', '$entry_mode', '$ledger_id', '$book_ledger_id', '$parent_voucher_id')";
			if(!$this->db->insert("vouchers", $voucher_data))
			//if(!$this->db->query($sql))
			{
				flash_message("error", "Could not create reverse entry for this voucher - $sql");
			}
		}
		else
		{
			flash_message("error", "Could not set parent transaction id for the account transfer entry");
		}
	}
	
	function do_after_update($id)
	{
		$date = $this->get_input('date');
		$amount = $this->get_input('amount');
		$narration = $this->db->mres($this->get_input('narration'));
		$entry_mode = ""; //Not sure what to put for now
		$ledger_id = $this->get_input('book_ledger_id'); //Reverse
		$book_ledger_id = $this->get_input('ledger_id'); //Reverse
		$parent_voucher_id = $id;
		
		#Duplicate entry for account transfer in vouchers table
		$sql = "UPDATE vouchers set date = '$date', amount = '$amount', narration = '$narration', ledger_id = '$ledger_id', book_ledger_id = '$book_ledger_id', parent_voucher_id = '$parent_voucher_id' WHERE parent_voucher_id = '$id' AND id != '$id'";
		if(!$this->db->query($sql))
		{
			flash_message("error", "Could not update reverse entry for this voucher - $sql");
		}
	}
	
	function do_after_delete($id)
	{
		// if(!$this->db->query("DELETE FROM vouchers WHERE parent_voucher_id = '$id'"))
		if(!$this->db->query("UPDATE vouchers SET deleted = 1 WHERE parent_voucher_id = '$id'"))
		{
			flash_message("error", "Failed to delete the counterpart of this book transfer");
		}
	}
	
	function delete()
	{
		$this->check_permission(__METHOD__);
		
		#No direct hitting on this page - to prevent accidental deletion via scroll click window popping
		if(!isset($_SERVER['HTTP_REFERER']))
		{
			die('Direct access to delete page not allowed.');
		}
		
		#Multiple entry deletion
		if(P('bulk_action') == 'delete') 
		{
			$ids = $_POST['id'];

			$count = 0;
			
			if( count($ids) )
			{
				
				//Delete one entry at a time
				foreach($ids as $id) 
				{
					//Start a transaction at this point
					$this->db->start_transaction();
					
					$this->do_before_delete($id);
					
					if( ! $this->db->update_record($this->table, array('deleted' => '1'), "id = '$id'") )
					{
						//Update deleted status failed. Something went wrong
						
						//Error number
						$error_number = $this->db->error_number();
						
						$this->db->rollback();
						
						flash_message( 'error' , 'Delete has failed. Error Number : ' . $error_number );
						flash_message('error' , $this->db->error_query());
						
						$this->log_db_error();
						
						goback();
					}
					
					//Now call the do after delete function
					$this->do_after_delete($id);
					
					//Commit all database movements till here
					$this->db->commit();
					
					//Increment the counter
					$count++;
				}
				
				$this->deleted_count = $count;
				
				if($count > 0)
				{				
					flash_message("$count {$this->module} Entries Deleted");
				}
				else
				{
					flash_message('info' , "Nothing was deleted");
				}
			}
			
			else
			{
				flash_message('info' , 'No entry was selected to delete');
			}
			
			//Task done , goback
			goback();
		}
	}
}
//End
