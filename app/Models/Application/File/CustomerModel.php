<?php
namespace App\Models\Application\File;
use App\External\DBName as DBName;
use DB;

class CustomerModel{
	public static function exec_qry($qry){
		return DB::select(DB::raw($qry));
	}
	
	public static function exec_statement($qry){
		return DB::statement($qry);
	}
	
	public static function sp_customer_list($Mod_App,$pCustomer){
		/*
			sp_customer_list(
				pCustomer    Varchar(60)
			)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select("Call $db_name.sp_customer_list('$pCustomer');");
	}
	
	public static function sp_customer_create($Mod_App,$pCustomerName,$pAddress,$pMobileNo,$pEmail,$pTelNo,$pAproved_terms,$pENCODER){
		/*
			sp_customer_create(
				pCustomerName  Varchar(500)
				,pAddress      Varchar(5000)
				,pMobileNo     Varchar(40)
				,pEmail        Varchar(200)
				,pTelNo        Varchar(20)
				,pENCODER      Int
			)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		$pCustomerName = strtoupper($pCustomerName);
		$pAddress = strtoupper($pAddress);
		$pMobileNo = strtoupper($pMobileNo);
		$pTelNo = strtoupper($pTelNo);
		return DB::select("Call $db_name.sp_customer_create('$pCustomerName','$pAddress','$pMobileNo','$pEmail','$pTelNo','$pAproved_terms','$pENCODER');");
	}
	
	public static function sp_customer_update($Mod_App,$pCustomerID,$pCustomerName,$pAddress,$pMobileNo,$pEmail,$pTelNo,$pAproved_terms,$pENCODER){
		/*
			sp_customer_update(
				pCustomerID     Int
				,pCustomerName  Varchar(500)
				,pAddress       Varchar(5000)
				,pMobileNo      Varchar(40)
				,pEmail         Varchar(200)
				,pTelNo         Varchar(20)
				,pAproved_terms Varchar(20)
				,pENCODER       Int
			)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		$pCustomerName = strtoupper($pCustomerName);
		$pAddress = strtoupper($pAddress);
		$pMobileNo = strtoupper($pMobileNo);
		$pTelNo = strtoupper($pTelNo);
		return DB::select("Call $db_name.sp_customer_update($pCustomerID,'$pCustomerName','$pAddress','$pMobileNo','$pEmail','$pTelNo','$pAproved_terms','$pENCODER');");
	}
	
	public static function sp_customer_get($Mod_App,$pCustomer_ID){
		/*
			sp_customer_get(
				pCustomer_ID Int
			)
		*/
		$db_name = DBName::get_db_name($Mod_App);
		return DB::select("Call $db_name.sp_customer_get('$pCustomer_ID');");
	}
	
	
} // (End Of) => class CustomerModel
