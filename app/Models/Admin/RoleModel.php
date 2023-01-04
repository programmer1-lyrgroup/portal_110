<?php 
namespace App\Models\Admin;
use App\External\DBName as DBName;
use DB;

class RoleModel{
	public static function exec_qry($qry){
		return DB::select(DB::raw($qry));
	}
	
	public static function exec_statement($qry){
		return DB::statement($qry);
	}
	
	public static function sp_generic_role_create($Mod_App,$pBRANCHCODE, $pGROLECODE,$pROLENAME,$pGENGROUPID,$pENCODER){
		/*
			portal.sp_generic_role_create(
				pBRANCHCODE             Varchar(50)
				,pGROLECODE               VARCHAR(14)
				,pROLENAME                 VARCHAR(60)
				,pGENGROUPID             Int
				,pENCODER                   Int
			 )
		*/
		return DB::select("Call portal.sp_generic_role_create('$pBRANCHCODE','$pGROLECODE','$pROLENAME','$pGENGROUPID','$pENCODER');");
	}
		
	public static function sp_generic_role_update($Mod_App,$pBRANCHCODE,$pSELGROLECODE, $pGROLECODE,$pROLENAME,$pGENGROUPID,$pENCODER){
		/*
			portal.sp_generic_role_update(
				pBRANCHCODE         Varchar(50)
				,pSELGROLECODE      VARCHAR(14)
				,pGROLECODE         VARCHAR(14)
				,pROLENAME          VARCHAR(60)
				,pGENGROUPID        Int
				,pENCODER           Int
			 )
		*/
		return DB::select("Call portal.sp_generic_role_update('$pBRANCHCODE','$pSELGROLECODE','$pGROLECODE','$pROLENAME','$pGENGROUPID','$pENCODER');");
	}
	
	public static function sp_generic_role_list($Mod_App,$pSEARCH){
		/*
			portal.sp_generic_role_list( 
				,BRANCHCODE     Varchar(50)
				,pSEARCH         Varchar(100)
			)
		*/
		return DB::select("Call portal.sp_generic_role_list('$pSEARCH');");
	}
	
	public static function sp_generic_role_list_user($Mod_App,$pBRANCHCODE,$pGROLECODE){
		/*
			portal.sp_generic_role_list_user(
				pBRANCHCODE  Varchar(50)
				,pGROLECODE  Varchar(50)
			)
		*/
		return DB::select("Call portal.sp_generic_role_list_user('$pBRANCHCODE','$pGROLECODE');");
	}
	
	
	
} // (End Of) => class RoleModel
