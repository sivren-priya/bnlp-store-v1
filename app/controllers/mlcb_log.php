<?php
/**
	Author : Ryan
	Url : http://www.omikron.in/
	
	mlcb_ref Module
	
*/
class mlcb_log extends form
{
	function __construct()
	{
		parent::form('dp_ref_log');		
		define('AJAX', false);
		$this->set_config('disable_add' , 1);
		$this->set_config('disable_edit' , 1);
		
		$view_fields = array( 
			'id' => array('class' => 'auto'), 
			'dp_ref' => array('class' => 'auto', 'label' => 'MLCB ref no.'), 
			'module' => array('class' => 'auto'), 
			'action' => array('class' => 'auto'), 
			'reference_id' => array('class' => 'auto', 'label' => 'Ref. ID'), 
			'reference' => array('label' => 'Reference', 'class' => 'auto'), 
			'notes', 
			'params', 
			'date' => array('class' => 'auto', 'type'=>'date'), 
			'time' => array('class' => 'auto', 'type'=>'time'), 
			'resubmit',
		);
		$this->set_view_fields($view_fields);
		
		$this->view_code = array(
			'select' => array(
				'dpr.*',
				'time' => "DATE_FORMAT(dpr.created_at,'%H:%i:%s')",
				'reference' => "CASE dpr.module 
					WHEN 'mlcb_application' THEN IFNULL((SELECT id FROM mlcb_applications WHERE id=dpr.reference_id), '') 
					WHEN 'repayment' THEN IFNULL((SELECT receipt_number FROM repayments WHERE id=dpr.reference_id AND deleted = 0), '')
					WHEN 'application' THEN IFNULL((SELECT account_number FROM applications WHERE id=dpr.reference_id), '') 
				END",
			),
			'from' => "dp_ref_log dpr",
			'master' => 'dpr', 
			// 'join' => array(
				// 'borrowers b ON c.borrower_id = b.id',
			// ),
		);
		
		$c_html = '<style>td.params {width:30%;word-break:break-all;}td.notes{width:30%;word-break:break-all;}</style>';
		$this->custom_bottom_view( $c_html );
		
		/* $input_fields = array(
			'MLCB Ref Information' => array(
				'MLCB Ref Information' => array(
					'dp_ref' => array('label' => 'MLCB ref no.'), 
					'module' => array('class' => 'auto'), 
					'action' => array('class' => 'auto'), 
					'reference_id' => array('class' => 'auto', 'label' => 'Ref. ID'), 
					'reference' => array('label' => 'Reference', 'class' => 'auto'), 
					// 'notes', 
					'params' => array('width' => 4, 'class' => 'test'), 
					'date' => array('class' => 'auto', 'type'=>'date'), 
					'time' => array('class' => 'auto', 'type'=>'time'), 
				),
			),
		);
		$this->set_input_fields($input_fields); */
	}
	
	function process_view_data()
	{
		foreach($this->rset as &$row)
		{
			if($row['module']) 
			{
				$reference = $row['reference']? $row['reference']: '';
				$mlcb_ref = $row['dp_ref'];
				if($row['module']=='repayment')
				{
					$url = site_url("repayment/detailed_view/{$row['reference_id']}");
					$row['reference'] = "<a href='$url' class='simple'><span style='margin-right:5px'>Receipt No.</span> $reference</a>";
				}
				elseif($row['module']=='mlcb_application')
				{
					$params = "term=$reference&submit=Search&fields[]=id&quick_search_type=exact&_search_type=quick";
					$url = site_url("mlcb_application/search?$params");
					$row['reference'] = "<a href='$url' class='simple'><span style='margin-right:5px'>MLCB Application No.</span> $reference</a>";
				}
				elseif($row['module']=='application')
				{
					$disbursement_id = $this->db->get_first("SELECT id FROM disbursements WHERE application_id='{$row['reference_id']}'");
					$url = site_url("disbursement/detailed_view/$disbursement_id");
					$row['reference'] = "<a href='$url' class='simple'><span style='margin-right:5px'>Account No.</span> $reference</a>";
				}
			}
			
			if($row['params'])
			{
				$params = json_decode($row['params']);
				$row['params'] = str_replace('<br>', '', $row['params']);
				$row['params'] = str_replace("\r\n", '', $row['params']);
				$row['params'] = str_replace("\n", '', $row['params']);
				$row['params'] = json_decode($row['params']);
				$row['params'] =  print_r($row['params'], true) ;
			}
			if($row['notes'])
			{
				//remove last occurence of html comment that had been cut-off
				if(strpos($row['notes'], "Fatal error: Class 'SoapClient' not found") !== false)
				{
					$row['notes'] = "Fatal error: Class 'SoapClient' not found";
				}
				else
				{
					$left = strrpos($row['notes'], "<!--");
					$right = strrpos($row['notes'], "-->");
					if($left && $right && $right < $left)
					{
						$row['notes'] = substr_replace($row['notes'], '', $left);
					}
				}
			}

			if ($row['module'] == "mlcb_application" &&  $row['action'] == "reject" )
			{
				$submit_url = site_url("mlcb_application/resubmit_to_mlcb");
				$form_data = "<form method='POST' action='$submit_url'>
						<input type='hidden' name='repayment_id' value='{$row['reference_id']}' />
						UsrId<br /><input type='text' name='UsrId' value='{$params->request_data->MLInf->UsrId}' /><br /><br />
						LonAppNo<br /><input type='text' name='LonAppNo' value='{$params->request_data->RejLonInf->LonAppNo}' /><br />
						RejRsn<br /><input type='text' name='RejRsn' value='{$params->request_data->RejLonInf->LonRejRsns[0]->RejRsn}' /><br />
						IDNo<br /><input type='text' name='IDNo' value='{$params->request_data->RejAppInfs->RejAppInf[0]->IDNo}' /><br />
						IDTyp<br /><input type='text' name='IDTyp' value='{$params->request_data->RejAppInfs->RejAppInf[0]->IDTyp}' /><br />
						Nat<br /><input type='text' name='Nat' value='{$params->request_data->RejAppInfs->RejAppInf[0]->Nat}' /><br />
						
						<input type='submit' name='submit' value='Resubmit' />
					</form>";

				//add resubmission button to the row
				$row['resubmit'] = "<a href='' class='normal mlcb_resubmit' data-id='{$row['id']}'>Resubmit</a>";
				$row['resubmit'] .= "<div class='mlcb_resubmit_form mlcb_resubmit_form{$row['id']}' style='padding: 20px;'>$form_data</div>";

			}

			if(($row['notes'] || $row['params']) && $row['module'] == "repayment")
			{
				$submit_url = site_url("repayment/resubmit_to_mlcb");
				$form_data = "<form method='POST' action='$submit_url'>
						<input type='hidden' name='repayment_id' value='{$row['reference_id']}' />
						UsrId<br /><input type='text' name='UsrId' value='{$params->request_data->MLInf->UsrId}' /><br /><br />
						LonAppNo<br /><input type='text' name='LonAppNo' value='{$params->request_data->LonPayInf->LonAppNo}' /><br />
						PayRefNo<br /><input type='text' name='PayRefNo' value='{$params->request_data->LonPayInf->PayRefNo}' /><br />
						PayDat<br /><input type='text' name='PayDat' value='{$params->request_data->LonPayInf->PayDat}' /><br />
						PayAmt<br /><input type='text' name='PayAmt' value='{$params->request_data->LonPayInf->PayAmt}' /><br />
						PayIntAmt<br /><input type='text' name='PayIntAmt' value='{$params->request_data->LonPayInf->PayIntAmt}' /><br />
						PayUpfFee<br /><input type='text' name='PayUpfFee' value='{$params->request_data->LonPayInf->PayUpfFee}' /><br />
						PayLatFee<br /><input type='text' name='PayLatFee' value='{$params->request_data->LonPayInf->PayLatFee}' /><br />
						PayAdmFee<br /><input type='text' name='PayAdmFee' value='{$params->request_data->LonPayInf->PayAdmFee}' /><br />
						PayOthFee<br /><input type='text' name='PayOthFee' value='{$params->request_data->LonPayInf->PayOthFee}' /><br />
						PayStt<br /><input type='text' name='PayStt' value='{$params->request_data->LonPayInf->PayStt}' /><br />
						<input type='submit' name='submit' value='Resubmit' />
					</form>";

				//add resubmission button to the row
				$row['resubmit'] = "<a href='' class='normal mlcb_resubmit' data-id='{$row['id']}'>Resubmit</a>";
				$row['resubmit'] .= "<div class='mlcb_resubmit_form mlcb_resubmit_form{$row['id']}' style='padding: 20px;'>$form_data</div>";
			}
			
			if(($row['notes'] || $row['params']) && $row['module'] == "bad_debt_recovery")
			{
				$submit_url = site_url("bad_debt_recovery/resubmit_to_mlcb");
				$form_data = "<form method='POST' action='$submit_url'>
						<input type='hidden' name='repayment_id' value='{$row['reference_id']}' />
						UsrId<br /><input type='text' name='UsrId' value='{$params->request_data->MLInf->UsrId}' /><br /><br />
						LonAppNo<br /><input type='text' name='LonAppNo' value='{$params->request_data->LonPayInf->LonAppNo}' /><br />
						PayRefNo<br /><input type='text' name='PayRefNo' value='{$params->request_data->LonPayInf->PayRefNo}' /><br />
						PayDat<br /><input type='text' name='PayDat' value='{$params->request_data->LonPayInf->PayDat}' /><br />
						PayAmt<br /><input type='text' name='PayAmt' value='{$params->request_data->LonPayInf->PayAmt}' /><br />
						PayIntAmt<br /><input type='text' name='PayIntAmt' value='{$params->request_data->LonPayInf->PayIntAmt}' /><br />
						PayUpfFee<br /><input type='text' name='PayUpfFee' value='{$params->request_data->LonPayInf->PayUpfFee}' /><br />
						PayLatFee<br /><input type='text' name='PayLatFee' value='{$params->request_data->LonPayInf->PayLatFee}' /><br />
						PayAdmFee<br /><input type='text' name='PayAdmFee' value='{$params->request_data->LonPayInf->PayAdmFee}' /><br />
						PayOthFee<br /><input type='text' name='PayOthFee' value='{$params->request_data->LonPayInf->PayOthFee}' /><br />
						PayStt<br /><input type='text' name='PayStt' value='{$params->request_data->LonPayInf->PayStt}' /><br />
						<input type='submit' name='submit' value='Resubmit' />
					</form>";

				//add resubmission button to the row
				$row['resubmit'] = "<a href='' class='normal mlcb_resubmit' data-id='{$row['id']}'>Resubmit</a>";
				$row['resubmit'] .= "<div class='mlcb_resubmit_form mlcb_resubmit_form{$row['id']}' style='padding: 20px;'>$form_data</div>";
			}
		}
		
		$this->__call('process_view_data');
	}
	
	function view() 
	{
		$this->called_method = 'view';
		
		#Conditional filter to work only on view pages to display current date's entries only
		$current_date = date("Y-m-d");
		$this->view_code['where'] = array("dpr.date = '$current_date'");
		
		// Display#print_data_table
		$this->print_data_table('view');
		
	}
}
//End
