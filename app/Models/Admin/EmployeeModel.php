<?php
namespace App\Models\Admin;
use App\External\DBName as DBName;
use DB;

class EmployeeModel{
	public static function exec_qry($qry){
		return DB::select(DB::raw($qry));
	}
	
	public static function exec_statement($qry){
		return DB::statement($qry);
	}
	
	public static function sp_employee_list($Mod_App,$pDateFrom,$pDateTo,$pEmpName,$pEncoder){
		/*
			sp_employee_list(
				pDateFrom  Date
				,pDateTo   Date
				,pEmpName  Varchar(100)
				,pEncoder  Int
			)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select("Call $db_name.sp_employee_list('$pDateFrom','$pDateTo','$pEmpName',$pEncoder);");
	}
	
	public static function sp_emp_get_religion_list($Mod_App){
		/*
			Call sp_emp_get_religion_list()
		*/
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select("Call $db_name.sp_emp_get_religion_list();");
	}
	
	public static function sp_employeesposition_list($Mod_App){
		/*
			Call sp_employeesposition_list()
		*/
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select("Call $db_name.sp_employeesposition_list();");
	}
	
	public static function sp_employee_list_4_modal_search($Mod_App,$pLASTNAME,$pFIRSTNAME){
		/*
			portal.sp_employee_list_4_modal_search(
				pLASTNAME      Varchar(80)
				,pFIRSTNAME    Varchar(80)
			)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select("Call $db_name.sp_employee_list_4_modal_search('$pLASTNAME','$pFIRSTNAME');");
	}
	
	public static function sp_employee_get($Mod_App,$pEMPID){
		/*
			Call  sp_employee_get(pEMPID Int)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select("Call $db_name.sp_employee_get($pEMPID);");
	}
	
	public static function sp_employee_update_photo_path($Mod_App,$pEmpID,$pPHOTO_PATH,$pEncoder){
		/*
			Call  portal.sp_employee_update_photo_path(pEmpID  Int,pPHOTO_PATH  Varchar(500), pEncoder Int)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select("Call $db_name.sp_employee_update_photo_path($pEmpID,'$pPHOTO_PATH','$pEncoder');");
	}
	
	public static function sp_department_list($Mod_App){
		/*
			Call portal.sp_department_list()
		*/
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select("Call $db_name.sp_department_list();");
	}
	
	public static function sp_employee_create(
		$Mod_App,$pLASTNAME, $pFIRSTNAME,$pMIDDLENAME,$pGENDER,$pBIRTHDATE,$pCIVILSTATUS,$pRELIGION,$pMOBILE_NUMBER,$pTELEPHONE_NUMBER,$pEMAIL
		,$pREGION,$pPROVICE,$pCITYTOWN,$pBARANGAY,$pADDRESS,$pDATEHIRED,$pEMP_POSITION,$pEMP_STATUS,$pDEPARTMENT,$pENCODER
	){
		/*
			portal.sp_employee_create(
			  pLASTNAME             VARCHAR(80)    
			  ,pFIRSTNAME           VARCHAR(80)
			  ,pMIDDLENAME          VARCHAR(80)
			  ,pGENDER              VARCHAR(10)
			  ,pBIRTHDATE           VARCHAR(60)
			  ,pCIVILSTATUS         VARCHAR(10)
			  ,pRELIGION            VARCHAR(100)
			  ,pMOBILE_NUMBER       VARCHAR(11)
			  ,pTELEPHONE_NUMBER    VARCHAR(20)
			  ,pEMAIL               VARCHAR(100)
			  ,pREGION              VARCHAR(200)
			  ,pPROVICE             VARCHAR(200) 
			  ,pCITYTOWN            VARCHAR(200)
			  ,pBARANGAY            VARCHAR(200)
			  ,pADDRESS             VARCHAR(200)
			  ,pDATEHIRED           VARCHAR(60)
			  ,pEMP_POSITION        VARCHAR(200)
			  ,pEMP_STATUS          VARCHAR(200)
			  ,pDEPARTMENT          VARCHAR(200)
			  ,pENCODER             Int
			)
		*/
		$dateInput = explode('/',$pBIRTHDATE); // Date Format from JS = mm/dd/YYYY
		$pBIRTHDATE = $dateInput[2].'-'.$dateInput[0].'-'.$dateInput[1]; // Convert to YYYY/mm/dd

		$dateInput = explode('/',$pDATEHIRED); // Date Format from JS = mm/dd/YYYY
		$pDATEHIRED = $dateInput[2].'-'.$dateInput[0].'-'.$dateInput[1]; // Convert to YYYY/mm/dd

		$pLASTNAME = strtoupper($pLASTNAME);
		$pFIRSTNAME = strtoupper($pFIRSTNAME);
		$pMIDDLENAME = strtoupper($pMIDDLENAME);
		$pRELIGION = strtoupper($pRELIGION);
		$pREGION = strtoupper($pREGION);
 		$pPROVICE = strtoupper($pPROVICE);
 		$pCITYTOWN = strtoupper($pCITYTOWN);
 		$pBARANGAY = strtoupper($pBARANGAY);
 		$pADDRESS = strtoupper($pADDRESS);
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select(
				"Call $db_name.sp_employee_create('$pLASTNAME', '$pFIRSTNAME','$pMIDDLENAME','$pGENDER','$pBIRTHDATE','$pCIVILSTATUS','$pRELIGION','$pMOBILE_NUMBER','$pTELEPHONE_NUMBER','$pEMAIL'
					,'$pREGION','$pPROVICE','$pCITYTOWN','$pBARANGAY','$pADDRESS','$pDATEHIRED','$pEMP_POSITION','$pEMP_STATUS','$pDEPARTMENT','$pENCODER');"
		);
	}
	
	public static function sp_employee_update(
		$Mod_App,$pEMPID,$pLASTNAME, $pFIRSTNAME,$pMIDDLENAME,$pGENDER,$pBIRTHDATE,$pCIVILSTATUS,$pRELIGION,$pMOBILE_NUMBER,$pTELEPHONE_NUMBER,$pEMAIL
		,$pREGION,$pPROVICE,$pCITYTOWN,$pBARANGAY,$pADDRESS,$pDATEHIRED,$pEMP_POSITION,$pEMP_STATUS,$pDEPARTMENT,$pENCODER
	){
		/*
			portal.sp_employee_update(
				pEMPID               INT
				,pLASTNAME            VARCHAR(80)    
				,pFIRSTNAME           VARCHAR(80)
				,pMIDDLENAME          VARCHAR(80)
				,pGENDER              VARCHAR(10)
				,pBIRTHDATE           VARCHAR(60)
				,pCIVILSTATUS         VARCHAR(10)
				,pRELIGION            VARCHAR(100)
				,pMOBILE_NUMBER       VARCHAR(100)
				,pTELEPHONE_NUMBER    VARCHAR(100)
				,pEMAIL               VARCHAR(100)
				,pREGION              VARCHAR(200)
				,pPROVINCE            VARCHAR(200) 
				,pCITYTOWN            VARCHAR(200)
				,pBARANGAY            VARCHAR(200)
				,pADDRESS             VARCHAR(200)
				,pDATEHIRED           VARCHAR(60)
				,pEMP_POSITION        VARCHAR(200)
				,pEMP_STATUS          VARCHAR(200)
				,pDEPARTMENT          VARCHAR(200)
				,pENCODER             Int
			)
		*/
		$dateInput = explode('/',$pBIRTHDATE); // Date Format from JS = mm/dd/YYYY
		$pBIRTHDATE = $dateInput[2].'-'.$dateInput[0].'-'.$dateInput[1]; // Convert to YYYY/mm/dd

		$dateInput = explode('/',$pDATEHIRED); // Date Format from JS = mm/dd/YYYY
		$pDATEHIRED = $dateInput[2].'-'.$dateInput[0].'-'.$dateInput[1]; // Convert to YYYY/mm/dd

		$pLASTNAME = strtoupper($pLASTNAME);
		$pFIRSTNAME = strtoupper($pFIRSTNAME);
		$pMIDDLENAME = strtoupper($pMIDDLENAME);
		$pRELIGION = strtoupper($pRELIGION);
		$pREGION = strtoupper($pREGION);
 		$pPROVICE = strtoupper($pPROVICE);
 		$pCITYTOWN = strtoupper($pCITYTOWN);
 		$pBARANGAY = strtoupper($pBARANGAY);
 		$pADDRESS = strtoupper($pADDRESS);
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select(
				"Call $db_name.sp_employee_update($pEMPID,'$pLASTNAME', '$pFIRSTNAME','$pMIDDLENAME','$pGENDER','$pBIRTHDATE','$pCIVILSTATUS','$pRELIGION','$pMOBILE_NUMBER','$pTELEPHONE_NUMBER','$pEMAIL'
					,'$pREGION','$pPROVICE','$pCITYTOWN','$pBARANGAY','$pADDRESS','$pDATEHIRED','$pEMP_POSITION','$pEMP_STATUS','$pDEPARTMENT','$pENCODER');"
		);
	}
	
} // (End Of) => class EmployeeModel
