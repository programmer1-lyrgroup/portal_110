<?php
namespace App\Models\Application\File;
use App\External\DBName as DBName;
use DB;

class SupplierModel{
	public static function exec_qry($qry){
		return DB::select(DB::raw($qry));
	}
	
	public static function exec_statement($qry){
		return DB::statement($qry);
	}
	
	public static function sp_supplier_list($Mod_App,$psupplier){
		/*
			sp_supplier_list(
				psupplier    Varchar(60)
			)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select("Call $db_name.sp_supplier_list('$psupplier');");
	}
	
	public static function sp_supplier_create($Mod_App,$psupplierName,$pAddress,$pMobileNo,$pEmail,$pTelNo,$pAproved_terms,$pENCODER){
		/*
			sp_supplier_create(
				psupplierName  Varchar(500)
				,pAddress      Varchar(5000)
				,pMobileNo     Varchar(40)
				,pEmail        Varchar(200)
				,pTelNo        Varchar(20)
				,pENCODER      Int
			)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		$psupplierName = strtoupper($psupplierName);
		$pAddress = strtoupper($pAddress);
		$pMobileNo = strtoupper($pMobileNo);
		$pTelNo = strtoupper($pTelNo);
		return DB::select("Call $db_name.sp_supplier_create('$psupplierName','$pAddress','$pMobileNo','$pEmail','$pTelNo','$pAproved_terms','$pENCODER');");
	}
	
	public static function sp_supplier_update($Mod_App,$psupplierID,$psupplierName,$pAddress,$pMobileNo,$pEmail,$pTelNo,$pAproved_terms,$pENCODER){
		/*
			sp_supplier_update(
				psupplierID     Int
				,psupplierName  Varchar(500)
				,pAddress       Varchar(5000)
				,pMobileNo      Varchar(40)
				,pEmail         Varchar(200)
				,pTelNo         Varchar(20)
				,pAproved_terms Varchar(20)
				,pENCODER       Int
			)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		$psupplierName = strtoupper($psupplierName);
		$pAddress = strtoupper($pAddress);
		$pMobileNo = strtoupper($pMobileNo);
		$pTelNo = strtoupper($pTelNo);
		return DB::select("Call $db_name.sp_supplier_update($psupplierID,'$psupplierName','$pAddress','$pMobileNo','$pEmail','$pTelNo','$pAproved_terms','$pENCODER');");
	}
	
	public static function sp_supplier_get($Mod_App,$psupplier_ID){
		/*
			sp_supplier_get(
				psupplier_ID Int
			)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select("Call $db_name.sp_supplier_get('$psupplier_ID');");
	}
	
	
} // (End Of) => class SupplierModel
