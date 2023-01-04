<?php 
namespace App\Models\Admin;
use App\External\DBName as DBName;
use App\Models\Session\Online as Online;
use DB;

class UserManagementModel{
	public static function exec_qry($qry){
		return DB::select(DB::raw($qry));
	}
	
	public static function exec_statement($qry){
		return DB::statement($qry);
	}
	
	public static function sp_notifiable_counter($Mod_App,$pUserID){
		/*
			portal.sp_notifiable_counter(pUserID Int)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select("Call $db_name.sp_notifiable_counter('$pUserID');");
	}
	
	public static function sp_user_list($Mod_App,$pUserName,$pEmpName){
		/*
			sp_user_list(
				pUserName    Varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
				,pEmpName    Varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
			)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select("Call $db_name.sp_user_list('$pUserName','$pEmpName');");
	}
	
	public static function sp_user_create($Mod_App,$pEMPID,$pUSERNAME,$pPASSWORD,$pDESIGNATED_BRANCH,$pENCODER){
		/*
			sp_user_create(
				pEMPID       Int  
				,pUSERNAME    VARCHAR(60)
				,pPASSWORD    nVARCHAR(255)
				,pDESIGNATED_BRANCH VARCHAR(40)
				,pENCODER     Int
			)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select("Call $db_name.sp_user_create('$pEMPID','$pUSERNAME','$pPASSWORD','$pDESIGNATED_BRANCH','$pENCODER');");
	}
	
	public static function sp_user_get($Mod_App,$pBRANCHCODE,$pEMPID){
		/*
			 portal.sp_user_get(pBRANCHCODE  Varchar(50),pEMPID  Integer)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select("Call $db_name.sp_user_get('$pBRANCHCODE','$pEMPID');");
	}
	
	public static function sp_user_update($Mod_App,$pUserID,$pEMPID,$pDESIGNATED_BRANCH,$pENCODER){
		/*
			portal.sp_user_update(
				pUserID       Int
				,pEMPID       Int  
				,pDESIGNATED_BRANCH VARCHAR(40)
				,pENCODER     Int
			)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select("Call $db_name.sp_user_update('$pUserID','$pEMPID','$pDESIGNATED_BRANCH','$pENCODER');");
	}
	
	public static function sp_user_reset($Mod_App,$pUserID,$pUserName,$pNewPassword,$pEncoder){
		/*
			portal.sp_user_reset(
				pUserID       Int
				,pUserName    Varchar(60)
				,pNewPassword nVarchar(500)
				,pEncoder     Int
			)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select("Call $db_name.sp_user_reset('$pUserID','$pUserName','$pNewPassword','$pEncoder');");
	}
	
	public static function sp_login_create($pUSERNAME, $pHOSTNAME,$pUSER_AGENT,$pLOGTYPE){
		//Online::ExpireUserSession();
		/*
			portal.sp_login_create(
				   pUSERNAME     Varchar(255)  
				  ,pHOSTNAME     Varchar(255) 
				  ,pLOGTYPE      ENUM('IN','OUT')
				  ,pUSER_AGENT   Varchar(5000)  
			)
		*/
		
		$pUSERNAME 		= 	trim($pUSERNAME);
		$pHOSTNAME 		= 	trim($pHOSTNAME);
		$pUSER_AGENT 	= 	trim($pUSER_AGENT);
		return DB::select("Call portal.sp_login_create('$pUSERNAME','$pHOSTNAME','$pLOGTYPE','$pUSER_AGENT');");
	}
	
	public static function sp_login_attemp_create($pUSERNAME, $pHOSTNAME,$pUSER_AGENT ){
		/*
			portal.sp_login_attemp_create(
				  pUSERNAME         Varchar(255)  
				  ,pHOSTNAME      Varchar(255)  
				  ,pUSER_AGENT    Varchar(5000)
			)
		*/
		
		$pUSERNAME = trim($pUSERNAME);
		$pHOSTNAME = trim($pHOSTNAME);
		$pUSER_AGENT = trim($pUSER_AGENT);
		return DB::select("Call portal.sp_login_attemp_create('$pUSERNAME','$pHOSTNAME','$pUSER_AGENT');");
	}
	
	public static function sp_log_in_history($pUSERNAME){
		/*
			portal.sp_log_in_history(pUserName Varchar(60))
		*/
		
		$pUSERNAME = trim($pUSERNAME);
		return DB::select("Call portal.sp_log_in_history('$pUSERNAME');");
	}

	
} // (End Of) => class UserManagementModel
