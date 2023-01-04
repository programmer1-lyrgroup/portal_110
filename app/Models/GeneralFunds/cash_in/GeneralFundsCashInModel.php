<?php
namespace App\Models\GeneralFunds\cash_in;
use App\External\DBName as DBName;
use DB;

class GeneralFundsCashInModel{
	public static function exec_qry($qry){
		return DB::select(DB::raw($qry));
	}
	
	public static function exec_statement($qry){
		return DB::statement($qry);
	}
	
} // (End Of) => class EmployeeModel
