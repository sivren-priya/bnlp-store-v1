<?php
	/* 
	Author: Ryan 
	*/

	function mlcb_id_type( $id_type_name = '' ) {
		$mlcb_id_types = array(
			'Foreign Identification Number' => 'FINO',
			'Singapore NRIC No'             => 'NRIC',
			'Singapore PR No'               => 'NRIC',
			'Others'                        => 'OPASS',
			'VISIT PASS'                    => 'OPASS',
			'Passport No.'                  => 'PASS',
			'Unique Entity No'              => 'UEN',
			'Work Permit'                   => 'WORK',
			'Employment Pass'               => 'EMPL',
		);
		
		if(!$id_type_name || !$mlcb_id_types[$id_type_name]) {
			return '';
		}
		
		return $mlcb_id_types[$id_type_name];
	}
?>