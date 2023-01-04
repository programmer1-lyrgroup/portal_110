<?php namespace App\External;

class DBName {
	public static function get_db_name($Mod_App){
		$retVal = '';
		if($Mod_App == 'portal'){
			$retVal = 'portal';
		}elseif($Mod_App == 'Application'){
			$retVal = 'application';
		}
		
		return $retVal;
	}
}