<?php
namespace App\Http\Controllers\Application\Admin\File;

use Illuminate\Http\Request as Request;
use App\Http\Controllers\Controller as Controller;
use App\Models\Application\File\CustomerModel as CustomerModel;
use App\External\HTMLObjectSuffix as HTMLObjectSuffix;
use App\External\DBName as DBName;
use Auth;
 
class CustomerController extends Controller
{
	private $Customer_View 		 = 	0;
	private $Customer_New  		 =	0 ;
	private $Customer_Update 	 = 	0;
	private $Customer_Remove 	 = 	0;
	private $Customer_PrintInPDF = 	0;
	private $Customer_ExportToExcel = 0;
	private $ObjectSuffix       =  '';
	private $Record_Type 		=	'CUS'; // CUS=> CUSTOMER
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
					portal.fn_genapp_has_access('$lvEMPID', '010301') as Customer_View
					,portal.fn_genapp_has_access('$lvEMPID', '010302') as Customer_New
					,portal.fn_genapp_has_access('$lvEMPID', '010303') as Customer_Update
					,portal.fn_genapp_has_access('$lvEMPID', '010304') as Customer_Remove
					,portal.fn_genapp_has_access('$lvEMPID', '010305') as Customer_PrintInPDF
					,portal.fn_genapp_has_access('$lvEMPID', '010306') as Customer_ExportToExcel
				";
		$rsEmpRole = CustomerModel::exec_qry($qry);
		foreach($rsEmpRole as $row){
			$this->Customer_View 		=  $row->Customer_View;
			$this->Customer_New 		=  $row->Customer_New;
			$this->Customer_Update 		=  $row->Customer_Update;
			$this->Customer_Remove		=  $row->Customer_Remove;
			$this->Customer_PrintInPDF 	=  $row->Customer_PrintInPDF;
			$this->Customer_ExportToExcel =  $row->Customer_ExportToExcel;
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
				$customer_name =  trim(session('usr_customer_name'));
				
		        return view(
					'application.admin.file.customer.index'
					,array(
						'ObjectSuffix'=>$this->ObjectSuffix
						,'Mod_App'=>$Mod_App
						,'Customer_View'=>$this->Customer_View
						,'Customer_New'=>$this->Customer_New
						,'Customer_Update'=>$this->Customer_Update
						,'Customer_Remove'=>$this->Customer_Remove
						,'Customer_PrintInPDF'=>$this->Customer_PrintInPDF
						,'Customer_ExportToExcel'=>$this->Customer_ExportToExcel
						,'customer_name' => $customer_name
					)
				);
			}else{
				$customer_name 	= 	$request->get('customer_name');
				session(['usr_customer_name' => $customer_name]);
				
				$rsList = CustomerModel::sp_customer_list($Mod_App,$customer_name);
				return response()->json(['Level'=>'success','Message'=>'success','rsList'=>$rsList]);
			}
		}else{
			return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
		}
    } // (End Of) => public function index()
	
	public function new_customer(Request $request,$Mod_App)
    {
		if($request->isMethod('post')){
			try{
				$init_page = $request->get('init_page');
				$FORM_MODE = $request->get('FORM_MODE');
				if($init_page=="true"){
					// Call the Sub routine set role
					$this->set_user_role();
					$form_title = ($this->Customer_New=="1"?"Customer Entry [ New ]" : "Customer Entry");
					$write_access = ($this->Customer_New == "1"?"1":"0");
					
			        return view(
						'application.admin.file.customer.customer_entry'
						,array(
							'ObjectSuffix' => $this->ObjectSuffix
							,'Mod_App'=>$Mod_App
							,'FORM_MODE'   => "NEW"
							,'form_title'  => $form_title
							,'write_access'	 =>  $write_access
							,'Customer_View'=>$this->Customer_View
							,'Customer_New'=>$this->Customer_New
							,'Customer_Update'=>$this->Customer_Update
							,'Customer_Remove'=>$this->Customer_Remove
							,'Customer_PrintInPDF'=>$this->Customer_PrintInPDF
							,'Customer_ExportToExcel'=>$this->Customer_ExportToExcel
							,'rsData' => null
							,'rsStatHis'=>null
						)
					);
				}elseif($FORM_MODE == "NEW"){
					$Level = "";
					$Message = "";
					$customer_id = $request->get('customer_id');
					$customer_name = $request->get('customer_name');
					$address = $request->get('address');
					$mobile = $request->get('mobile');
					$telno = $request->get('telno');
					$email = $request->get('email');
					$pAproved_terms = "";
					
					$rsTmp = CustomerModel::sp_customer_create($Mod_App,$customer_name,$address,$mobile,$email,$telno,$pAproved_terms,Auth::user()->EMPID);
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
    } // (End Of) => public function new_customer()
	
	public function update_customer(Request $request,$Mod_App)
    {
		if($request->isMethod('post')){
			try{
				$init_page = $request->get('init_page');
				$FORM_MODE = $request->get('FORM_MODE');
				if($init_page=="true"){
					$db_name 	= 	DBName::get_db_name($Mod_App);
					
					// Call the Sub routine set role
					$this->set_user_role();
					$form_title   = ($this->Customer_Update=="1"?"Customer Entry [ Update ]" : "Customer Entry");
					$write_access = ($this->Customer_Update == "1"?"1":"0");
					$customer_id  = $request->get('token2');
					$rsData = CustomerModel::sp_customer_get($Mod_App,$customer_id);
					$rsStatHis  =  CustomerModel::exec_qry("Call  $db_name.sp_status_history_get('$this->Record_Type',$customer_id);");
					
			        return view(
						'application.admin.file.customer.customer_entry'
						,array(
							'ObjectSuffix' => $this->ObjectSuffix
							,'Mod_App'=>$Mod_App
							,'FORM_MODE'   => "UPDATE"
							,'form_title'  => $form_title
							,'write_access'	 =>  $write_access
							,'Customer_View'=>$this->Customer_View
							,'Customer_New'=>$this->Customer_New
							,'Customer_Update'=>$this->Customer_Update
							,'Customer_Remove'=>$this->Customer_Remove
							,'Customer_PrintInPDF'=>$this->Customer_PrintInPDF
							,'Customer_ExportToExcel'=>$this->Customer_ExportToExcel
							,'rsData' 	=> $rsData
							,'rsStatHis'=>$rsStatHis
						)
					);
				}elseif($FORM_MODE == "UPDATE"){
					$Level = "";
					$Message = "";
					$customer_id = $request->get('customer_id');
					$customer_name = $request->get('customer_name');
					$address = $request->get('address');
					$mobile = $request->get('mobile');
					$telno = $request->get('telno');
					$email = $request->get('email');
					$pAproved_terms = "";
					
					$rsTmp = CustomerModel::sp_customer_update($Mod_App,$customer_id,$customer_name,$address,$mobile,$email,$telno,$pAproved_terms,Auth::user()->EMPID);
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
    } // (End Of) => public function update_customer()
	
	
} // (End Of) => class CustomerController extends Controller