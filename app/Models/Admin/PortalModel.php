<?php namespace App\Models\Admin;
use DB;
class PortalModel{
	
	public static function exec_qry($qry){
		return DB::select($qry);
	}
	
	public static function sp_sidebar($pEMPID,$pApp){
		/*
			portal.sp_sidebar(
			    pEMPID  INT
			)
		*/
		return DB::select("Call portal.sp_sidebar('$pEMPID','$pApp');");
	}
	
	public static function sp_geomas_phil_list($pCATEGORY,$pCODE){
		/*
			portal.sp_geomas_phil_list(
			  pCATEGORY   Varchar(20)
			  ,pCODE      Varchar(20)
			)
		*/
		return DB::select("Call portal.sp_geomas_phil_list('$pCATEGORY','$pCODE');");
	}

	public static function sp_geomas_phil_list_v2($pRegionCode,$pCity,$pBarangay){
		return DB::select("Call portal.sp_geomas_phil_list_v2('$pRegionCode','$pCity','$pBarangay');");
	}

	public static function sp_employeesposition_list(){
		/*
			portal.sp_employeesposition_list()
			EMPPOSCODE, POSITION
		*/
		return DB::select("Call portal.sp_employeesposition_list();");
	}
	
	public static function sp_department_list(){
		/*
			portal.sp_department_list()

			DEPTCODE, DEPARTMENT, DESCRIPTION, DEPTHEAD, CONTACTNO
		*/
		return DB::select("Call portal.sp_department_list();");
	}	

	public static function sp_generic_app_list($pBRANCHCODE,$pGROLECODE){
		/*
			portal.sp_generic_app_list(
			    pBRANCHCODE         Varchar(50)
			    ,pGROLECODE         VARCHAR(14)
			)
		*/
		return DB::select("Call portal.sp_generic_app_list('$pBRANCHCODE','$pGROLECODE');");
	}

	public static function sp_generic_app_list_4edit($pBRANCHCODE,$pGROLECODE){
		/*
			portal.sp_generic_app_list_4edit(
			    pBRANCHCODE          Varchar(50)
			    ,pGROLECODE          VARCHAR(14)
			)
		*/
		return DB::select("Call portal.sp_generic_app_list_4edit('$pBRANCHCODE','$pGROLECODE');");
	}	
	
	public static function sp_generic_group_list_4edit($pBRANCHCODE,$pEMPID){
		/*
			portal.sp_generic_group_list_4edit(
				pBRANCHCODE     Varchar(50)
				,pEMPID         INT
			)
		*/
		return DB::select("Call portal.sp_generic_group_list_4edit('$pBRANCHCODE','$pEMPID');");
	}
	
	public static function sp_branch_list($pCOMPANY,$pEMPID){
		/*
			portal.sp_branch_list(pCOMPANY  Varchar(20),pEMPID  Int)
		*/
		return DB::select("Call portal.sp_branch_list('$pCOMPANY','$pEMPID');");
	}
	
	
	public static function sp_branch_list_4_access($pEmpID){
		/*
			llyrportal.sp_branch_list_4_access(pEmpID   Int)
		*/
		return DB::select("Call portal.sp_branch_list_4_access('$pEmpID');");
	}
	
	public static function sp_branch_list_per_user_access($pEmpID, $pDisplayedIn='TreeView'){
		/*
			portal.sp_branch_list_per_user_access(pEmpID   Int, pDisplayedIn Enum('TreeView','Select'))
		*/
		return DB::select("Call portal.sp_branch_list_per_user_access('$pEmpID','$pDisplayedIn');");
	}
	
	public static function sp_branch_list_4_file_mgt($pEmpID){
		/*
			portal.sp_branch_list_4_file_mgt(pEmpID   Int)
		*/
		return DB::select("Call portal.sp_branch_list_4_file_mgt('$pEmpID');");
	}
	
	public static function sp_producttype_list($pMod_App){
		/*
			portal.sp_producttype_list()
		*/
		return DB::select("Call portal.sp_producttype_list('$pMod_App');");
	}
	
	public static function sp_library_list($pGroupNo,$pParentCode,$pMULTI,$pOrderByHLevel){
		/*
			portal.sp_library_list(
			  pGroupNo INT
			  ,pParentCode VARCHAR(14)
			  ,pMULTI TINYINT
			  ,pOrderByHLevel Char(1))
		*/
		return DB::select("Call portal.sp_library_list('$pGroupNo','$pParentCode','$pMULTI','$pOrderByHLevel');");
	}
	
	public static function sp_branch_list_com_cat($pCompany,$pBCHCat,$pEMPID){
		/*
			portal.sp_branch_list_com_cat(pCompany  Varchar(100), pBCHCat  Varchar(100), pEMPID  Int)
		*/
		return DB::select("Call portal.sp_branch_list_com_cat('$pCompany','$pBCHCat','$pEMPID');");
	}
	
	public static function sp_branch_list_com_cat_per_user_access($pCompany,$pBCHCat,$pEMPID){
		/*
			portal.sp_branch_list_com_cat_per_user_access(pCompany  Varchar(100), pBCHCat  Varchar(100), pEMPID  Int)
		*/
		return DB::select("Call portal.sp_branch_list_com_cat_per_user_access('$pCompany','$pBCHCat','$pEMPID');");
	}
}