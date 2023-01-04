<?php
namespace App\Http\Controllers\Application\Admin\File;

use Illuminate\Http\Request as Request;
use App\Http\Controllers\Controller as Controller;
use App\Models\Application\File\SupplierModel as SupplierModel;
use App\External\HTMLObjectSuffix as HTMLObjectSuffix;
use App\External\DBName as DBName;
use Auth;
class SupplierController extends Controller
{
	private $Supplier_View 		 = 	0;
	private $Supplier_New  		 =	0 ;
	private $Supplier_Update 	 = 	0;
	private $Supplier_Remove 	 = 	0;
	private $Supplier_PrintInPDF = 	0;
	private $Supplier_ExportToExcel = 0;
	private $ObjectSuffix       =  '';
	private $Record_Type 		=	'SUP'; // SUP=> SUPPLIER
  /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
	
	public function set_user_role(){
		$this->ObjectSuffix  =   HTMLObjectSuffix::get_HTMLObjectSuffix();
		$lvEMPID	 =  Auth::user()->EMPID;
		$qry =	"Select
					portal.fn_genapp_has_access('$lvEMPID', '010301') as Supplier_View
					,portal.fn_genapp_has_access('$lvEMPID', '010302') as Supplier_New
					,portal.fn_genapp_has_access('$lvEMPID', '010303') as Supplier_Update
					,portal.fn_genapp_has_access('$lvEMPID', '010304') as Supplier_Remove
					,portal.fn_genapp_has_access('$lvEMPID', '010305') as Supplier_PrintInPDF
					,portal.fn_genapp_has_access('$lvEMPID', '010306') as Supplier_ExportToExcel
				";
		$rsEmpRole = SupplierModel::exec_qry($qry);
		foreach($rsEmpRole as $row){
			$this->Supplier_View 		=  $row->Supplier_View;
			$this->Supplier_New 		=  $row->Supplier_New;
			$this->Supplier_Update 		=  $row->Supplier_Update;
			$this->Supplier_Remove		=  $row->Supplier_Remove;
			$this->Supplier_PrintInPDF 	=  $row->Supplier_PrintInPDF;
			$this->Supplier_ExportToExcel =  $row->Supplier_ExportToExcel;
			break;
		}
	}
	
	public function index(Request $request,$Mod_App)
    {
		if($request->isMethod('post')){
			$init_page = $request->get('init_page');
			if($init_page=="true"){
				// Call the Sub routine set role
				$this->set_user_role();
				$Supplier_name =  trim(session('usr_Supplier_name'));
				
		        return view(
					'application.admin.file.supplier.index'
					,array(
						'ObjectSuffix'=>$this->ObjectSuffix
						,'Mod_App'=>$Mod_App
						,'Supplier_View'=>$this->Supplier_View
						,'Supplier_New'=>$this->Supplier_New
						,'Supplier_Update'=>$this->Supplier_Update
						,'Supplier_Remove'=>$this->Supplier_Remove
						,'Supplier_PrintInPDF'=>$this->Supplier_PrintInPDF
						,'Supplier_ExportToExcel'=>$this->Supplier_ExportToExcel
						,'Supplier_name' => $Supplier_name
					)
				);
			}else{
				$Supplier_name 	= 	$request->get('Supplier_name');
				session(['usr_Supplier_name' => $Supplier_name]);
				
				$rsList = SupplierModel::sp_supplier_list($Mod_App,$Supplier_name);
				return response()->json(['Level'=>'success','Message'=>'success','rsList'=>$rsList]);
			}
		}else{
			return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
		}
    } // (End Of) => public function index()
	
	public function new_supplier(Request $request,$Mod_App)
    {
		if($request->isMethod('post')){
			try{
				$init_page = $request->get('init_page');
				$FORM_MODE = $request->get('FORM_MODE');
				if($init_page=="true"){
					// Call the Sub routine set role
					$this->set_user_role();
					$form_title = ($this->Supplier_New=="1"?"Supplier Entry [ New ]" : "Supplier Entry");
					$write_access = ($this->Supplier_New == "1"?"1":"0");
					
			        return view(
						'application.admin.file.supplier.supplier_entry'
						,array(
							'ObjectSuffix' => $this->ObjectSuffix
							,'Mod_App'=>$Mod_App
							,'FORM_MODE'   => "NEW"
							,'form_title'  => $form_title
							,'write_access'	 =>  $write_access
							,'Supplier_View'=>$this->Supplier_View
							,'Supplier_New'=>$this->Supplier_New
							,'Supplier_Update'=>$this->Supplier_Update
							,'Supplier_Remove'=>$this->Supplier_Remove
							,'Supplier_PrintInPDF'=>$this->Supplier_PrintInPDF
							,'Supplier_ExportToExcel'=>$this->Supplier_ExportToExcel
							,'rsData' => null
							,'rsStatHis'=>null
						)
					);
				}elseif($FORM_MODE == "NEW"){
					$Level = "";
					$Message = "";
					$Supplier_id = $request->get('Supplier_id');
					$Supplier_name = $request->get('Supplier_name');
					$address = $request->get('address');
					$mobile = $request->get('mobile');
					$telno = $request->get('telno');
					$email = $request->get('email');
					$pAproved_terms = "";
					
					$rsTmp = SupplierModel::sp_supplier_create($Mod_App,$Supplier_name,$address,$mobile,$email,$telno,$pAproved_terms,Auth::user()->EMPID);
					foreach($rsTmp as $row){
						$Level =$row->Level;
						$Message = $row->Message;
						break;
					}
					return response()->json(['Level'=>$Level,'Message'=>$Message]);
				} // (End Of) => elseif($FORM_MODE == "NEW")
			}// (End Of) => try body
			catch(\Exception $e){
				return response()->json(['Level'=>"Error",'Message'=>$e->getMessage(),'rs'=>null]);
			}
		}else{
			return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
		}
    } // (End Of) => public function new_supplier()
	
	public function update_supplier(Request $request,$Mod_App)
    {
		if($request->isMethod('post')){
			try{
				$init_page = $request->get('init_page');
				$FORM_MODE = $request->get('FORM_MODE');
				if($init_page=="true"){
					$db_name 	= 	DBName::get_db_name($Mod_App);
					
					// Call the Sub routine set role
					$this->set_user_role();
					$form_title   = ($this->Supplier_Update=="1"?"Supplier Entry [ Update ]" : "Supplier Entry");
					$write_access = ($this->Supplier_Update == "1"?"1":"0");
					$Supplier_id  = $request->get('token2');
					$rsData = SupplierModel::sp_Supplier_get($Mod_App,$Supplier_id);
					$rsStatHis  =  SupplierModel::exec_qry("Call  $db_name.sp_status_history_get('$this->Record_Type',$Supplier_id);");
					
			        return view(
						'application.admin.file.Supplier.Supplier_entry'
						,array(
							'ObjectSuffix' => $this->ObjectSuffix
							,'Mod_App'=>$Mod_App
							,'FORM_MODE'   => "UPDATE"
							,'form_title'  => $form_title
							,'write_access'	 =>  $write_access
							,'Supplier_View'=>$this->Supplier_View
							,'Supplier_New'=>$this->Supplier_New
							,'Supplier_Update'=>$this->Supplier_Update
							,'Supplier_Remove'=>$this->Supplier_Remove
							,'Supplier_PrintInPDF'=>$this->Supplier_PrintInPDF
							,'Supplier_ExportToExcel'=>$this->Supplier_ExportToExcel
							,'rsData' 	=> $rsData
							,'rsStatHis'=>$rsStatHis
						)
					);
				}elseif($FORM_MODE == "UPDATE"){
					$Level = "";
					$Message = "";
					$Supplier_id = $request->get('Supplier_id');
					$Supplier_name = $request->get('Supplier_name');
					$address = $request->get('address');
					$mobile = $request->get('mobile');
					$telno = $request->get('telno');
					$email = $request->get('email');
					$pAproved_terms = "";
					
					$rsTmp = SupplierModel::sp_Supplier_update($Mod_App,$Supplier_id,$Supplier_name,$address,$mobile,$email,$telno,$pAproved_terms,Auth::user()->EMPID);
					foreach($rsTmp as $row){
						$Level =$row->Level;
						$Message = $row->Message;
						break;
					}
					return response()->json(['Level'=>$Level,'Message'=>$Message]);
				} // (End Of) => elseif($FORM_MODE == "NEW")
			}// (End Of) => try body
			catch(\Exception $e){
				return response()->json(['Level'=>"Error",'Message'=>$e->getMessage(),'rs'=>null]);
			}
		}else{
			return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
		}
    } // (End Of) => public function update_supplier()
	
	
} // (End Of) => class SupplierController extends Controller