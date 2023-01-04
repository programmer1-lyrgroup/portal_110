<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request as Request;
use App\Http\Controllers\Controller as Controller;
use App\Models\Admin\UserManagementModel as UserManagementModel;
use App\Models\Admin\PortalModel as PortalModel;
use App\External\HTMLObjectSuffix as HTMLObjectSuffix;
use App\External\DBName as DBName;
use Auth;
use Hash;
Use Storage;
class UserController extends Controller
{
	private $User_View 		 = 	0;
	private $User_New  		 =	0 ;
	private $User_Update 	 = 	0;
	private $User_Remove 	 = 	0;
	private $User_PrintInPDF = 	0;
	private $User_ExportToExcel = 0;
	private $ObjectSuffix       =  '';
	private $Mod_App = 'portal';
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
					portal.fn_genapp_has_access('$lvEMPID', '010301') as User_View
					,portal.fn_genapp_has_access('$lvEMPID', '010302') as User_New
					,portal.fn_genapp_has_access('$lvEMPID', '010303') as User_Update
					,portal.fn_genapp_has_access('$lvEMPID', '010304') as User_Remove
					,portal.fn_genapp_has_access('$lvEMPID', '010305') as User_PrintInPDF
					,portal.fn_genapp_has_access('$lvEMPID', '010306') as User_ExportToExcel
				";
		$rsEmpRole = UserManagementModel::exec_qry($qry);
		foreach($rsEmpRole as $row){
			$this->User_View 		=  $row->User_View;
			$this->User_New 		=  $row->User_New;
			$this->User_Update 		=  $row->User_Update;
			$this->User_Remove		=  $row->User_Remove;
			$this->User_PrintInPDF 	=  $row->User_PrintInPDF;
			$this->User_ExportToExcel =  $row->User_ExportToExcel;
			break;
		}
	}
	
	public function index(Request $request)
    {
		if($request->isMethod('post')){
			$init_page = $request->get('init_page');
			if($init_page=="true"){
				// Call the Sub routine set role
				$this->set_user_role();
				$emp_name =  trim(session('usr_emp_name'));
				$username =  trim(session('usr_username'));
				
		        return view(
					'admin.user.index'
					,array(
						'ObjectSuffix'=>$this->ObjectSuffix
						,'User_View'=>$this->User_View
						,'User_New'=>$this->User_New
						,'User_Update'=>$this->User_Update
						,'User_Remove'=>$this->User_Remove
						,'User_PrintInPDF'=>$this->User_PrintInPDF
						,'User_ExportToExcel'=>$this->User_ExportToExcel
						,'cur_user_id'=>Auth::user()->id
						,'emp_name' => $emp_name
						,'username' => $username
					)
				);
			}else{
				$emp_name 	= 	$request->get('emp_name');
				$username 	= 	$request->get('username');
				session(['usr_emp_name' => $emp_name]);
				session(['usr_username' => $username]);
				
				$rsList = UserManagementModel::sp_user_list($this->Mod_App,$username,$emp_name);
				return response()->json(['Level'=>'success','Message'=>'success','rsList'=>$rsList]);
			}
		}else{
			return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
		}
    } // (End Of) => public function index()
	
	public function new_user(Request $request)
    {
		if($request->isMethod('post')){
			$db_name = DBName::get_db_name($this->Mod_App);
			$form_action = $request->get('form_action');
			if($form_action=="initialize"){
				// Call the Sub routine set role
				$this->set_user_role();
				
				$rsBranch 	=   PortalModel::sp_branch_list('ALL WITH COMPANY',Auth::user()->EMPID);
				$rsBranchList   =   PortalModel::sp_branch_list_4_access('-1');
				$rsGenGrp   =   PortalModel::sp_generic_group_list_4edit('','-1');
		        return view(
					'admin.user.user_entry'
					,array(
						'FORM_MODE'		=>	"NEW"
						,'form_title'   =>	"User [ New ]"
						,'user_id' => "-1"
						,'PHOTO_PATH_base64' => ""
						,'username' => ""
						,'employee_name' => ""
						,'emp_id' => ""			 
						,'email' => ""
						,'designated_branch' => ""	
						,'designated_branch_code' => ""
						,'ObjectSuffix'	=>	$this->ObjectSuffix
						,'rsBranch' => $rsBranch
						,'rsBranchList' => $rsBranchList
						,'rsGenGrp' => $rsGenGrp
					)
				);
				
			}elseif($request->get('FORM_MODE') == 'NEW'){
				$emp_id = $request->get('emp_id');
				$username = $request->get('username');
				$password = $request->get('password');
				$password =   Hash::make($password);
				$designated_branch = $request->get('designated_branch');
				$role_access = $request->get('role_access');
				$role_access = json_decode($role_access);
				UserManagementModel::exec_statement("DROP TEMPORARY TABLE IF EXISTS portal.tmp_generic_role;");
				UserManagementModel::exec_statement("
					CREATE TEMPORARY TABLE  IF NOT EXISTS portal.tmp_generic_role(
					  GROLECODE Varchar(20) NOT NULL
					) ENGINE=MyISAM  
				");
				$i=0;
				$qry="Insert Into portal.tmp_generic_role(GROLECODE) Values";
				foreach($role_access as $det){
					if($i>0){ $qry = $qry.","; }
					$qry = $qry."('" . $det->GROLECODE . "')";
					$i=$i+1;
				}
				UserManagementModel::exec_statement($qry);
				
				$branch_access = $request->get('branch_access');
				$branch_access = json_decode($branch_access);
				UserManagementModel::exec_statement("DROP TEMPORARY TABLE IF EXISTS portal.tmp_branch_access;");
				UserManagementModel::exec_statement("
					CREATE TEMPORARY TABLE  IF NOT EXISTS portal.tmp_branch_access(
					  BRANCHCODE Varchar(20) NOT NULL
					) ENGINE=MyISAM  
				");
				$i=0;
				$qry="Insert Into portal.tmp_branch_access(BRANCHCODE) Values";
				foreach($branch_access as $det){
					if($i>0){ $qry = $qry.","; }
					$qry = $qry."('" . $det->BCH_CODE . "')";
					$i=$i+1;
				}
				UserManagementModel::exec_statement($qry);
				
				$rsTmp = UserManagementModel::sp_user_create($this->Mod_App,$emp_id,$username,$password,$designated_branch,Auth::user()->EMPID);
				$Level = "Error";
				$Message = "INVALID DATABASE RESULT!";
				foreach($rsTmp as $row){
					$Level = $row->Level;
					$Message = $row->Message;
					break;
				}
				return response()->json(['Level'=>$Level,'Message'=>$Message]);
			} // (End Of) =.> elseif($request->get('FORM_MODE') == 'NEW')
		}else{
			return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
		}
    } // (End Of) => public function new_user(Request $request)
	
	public function update_user(Request $request)
    {
		if($request->isMethod('post')){
			$db_name = DBName::get_db_name($this->Mod_App);
			$form_action = $request->get('form_action');
			
			if($form_action=="initialize"){
				// Call the Sub routine set role
				$this->set_user_role();
				$designated_branch_code = "";
				$pBRANCHCODE = "";
				$user_id  	 =   trim($request->get('user_id','-1'));
				$user_id  	 =   ($user_id=='')?-1:$user_id;
				
				$rsRoleMGT = UserManagementModel::sp_user_get($this->Mod_App, $pBRANCHCODE, $user_id);
				$username  =''; $employee_name=''; $photo_path=''; $emp_id =''; $email =''; $designated_branch='';
				$PHOTO_PATH_base64 = "";
				foreach($rsRoleMGT as $row){
					$username = $row->username;
					$employee_name = $row->employee_name;
					$emp_id = $row->emp_id;
					$email = $row->email;
					$designated_branch = $row->designated_branch;
					$designated_branch_code = $row->designated_branch_code;
					if(trim($row->user_avatar)!=""){
						$PHOTO_PATH_base64 =Storage::disk('portal_public')->getDriver()->getAdapter()->getPathPrefix() . "/storage/public/images/user/$row->user_id/$row->user_avatar";
					}else{
						$PHOTO_PATH_base64 = Storage::disk('portal_public')->getDriver()->getAdapter()->getPathPrefix() . "/storage/public/avatar.png";
					}
					break;
				}
				
				if($PHOTO_PATH_base64 !=""){
					$type = pathinfo($PHOTO_PATH_base64, PATHINFO_EXTENSION);
					$data = file_get_contents($PHOTO_PATH_base64);
					$PHOTO_PATH_base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
				}
				
				$rsBranch 	= 	PortalModel::sp_branch_list('ALL WITH COMPANY',Auth::user()->EMPID);
				$rsBranchList   =   PortalModel::sp_branch_list_4_access($emp_id);
		        $rsGenGrp   =   PortalModel::sp_generic_group_list_4edit($pBRANCHCODE,$emp_id);
				return view(
					'admin.user.user_entry'
					,array(
						'FORM_MODE'		=>	"UPDATE"
						,'form_title'   =>	"User [ Update ]"
						,'user_id'=>$user_id
						,'PHOTO_PATH_base64' => $PHOTO_PATH_base64
						,'username' => $username
						,'employee_name' => $employee_name
						,'emp_id' => $emp_id					 
						,'email' => $email		
						,'designated_branch' => $designated_branch		
						,'designated_branch_code' => $designated_branch_code
						,'ObjectSuffix'	=>	$this->ObjectSuffix
						,'rsBranch' => $rsBranch
						,'rsBranchList' => $rsBranchList
						,'rsGenGrp' => $rsGenGrp
					)
				);
			}elseif($request->get('FORM_MODE') == 'UPDATE'){
				$user_id = $request->get('user_id');
				$emp_id = $request->get('emp_id');
				$username = $request->get('username');
				$designated_branch = $request->get('designated_branch');
				$role_access = $request->get('role_access');
				$role_access = json_decode($role_access);
				UserManagementModel::exec_statement("DROP TEMPORARY TABLE IF EXISTS portal.tmp_generic_role;");
				UserManagementModel::exec_statement("
					CREATE TEMPORARY TABLE  IF NOT EXISTS portal.tmp_generic_role(
					  GROLECODE Varchar(20) NOT NULL
					) ENGINE=MyISAM  
				");
				$i=0;
				$qry="Insert Into portal.tmp_generic_role(GROLECODE) Values";
				foreach($role_access as $det){
					if($i>0){ $qry = $qry.","; }
					$qry = $qry."('" . $det->GROLECODE . "')";
					$i=$i+1;
				}
				UserManagementModel::exec_statement($qry);
				
				$branch_access = $request->get('branch_access');
				$branch_access = json_decode($branch_access);
				UserManagementModel::exec_statement("DROP TEMPORARY TABLE IF EXISTS portal.tmp_branch_access;");
				UserManagementModel::exec_statement("
					CREATE TEMPORARY TABLE  IF NOT EXISTS portal.tmp_branch_access(
					  BRANCHCODE Varchar(20) NOT NULL
					) ENGINE=MyISAM  
				");
				$i=0;
				$qry="Insert Into portal.tmp_branch_access(BRANCHCODE) Values";
				foreach($branch_access as $det){
					if($i>0){ $qry = $qry.","; }
					$qry = $qry."('" . $det->BCH_CODE . "')";
					$i=$i+1;
				}
				UserManagementModel::exec_statement($qry);
				
				$rsTmp = UserManagementModel::sp_user_update($this->Mod_App,$user_id,$emp_id,$designated_branch,Auth::user()->EMPID);
				$Level = "Error";
				$Message = "INVALID DATABASE RESULT!";
				foreach($rsTmp as $row){
					$Level = $row->Level;
					$Message = $row->Message;
					break;
				}
				return response()->json(['Level'=>$Level,'Message'=>$Message]);
			} // (End Of) =.> elseif($request->get('form_mode') == 'NEW')
		}else{
			return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
		}
    } // (End Of) => public function update_user(Request $request)
	
	public function reset_password(Request $request)
    {
		if($request->isMethod('post')){
			try{
				$user_name 		= 	$request->get('user_name');
				$new_password 	= 	$request->get('new_password');
				$new_password 	=   Hash::make($new_password);
				$EMPID 			= 	Auth::user()->EMPID;
				$rsTmp =  UserManagementModel::sp_user_reset($this->Mod_App,-1,$user_name,$new_password,$EMPID);
				return response()->json(['Level'=>"Granted",'Message'=>"The user password was successfully reset!"]);
			} // close for try
			catch(\Exception $e){
				return response()->json(['Level'=>"Error",'Message'=>$e->getMessage()]);
			}
		}else{
			 return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
		}
    } // (End OF) => public function reset_password(Request $request)
	
	public function myprofile(Request $request)
	{
		try{
			if($request->isMethod('post')){
				$ObjectSuffix  =   HTMLObjectSuffix::get_HTMLObjectSuffix();
				$PHOTO_PATH_base64 = "";
				$branch_code = "-1";
				$rsUser = UserManagementModel::sp_user_get($this->Mod_App, $branch_code, Auth::user()->id);
				try{
					foreach($rsUser as $row){
						if(trim($row->user_avatar)!=""){
							$PHOTO_PATH_base64 = Storage::disk('portal_public')->getDriver()->getAdapter()->getPathPrefix() . "/storage/public/images/user/$row->user_id/$row->user_avatar";
						}
						break;
					}
				}catch(\Exception $e){
					$PHOTO_PATH_base64 = Storage::disk('portal_public')->getDriver()->getAdapter()->getPathPrefix() . "/storage/public/avatar.png";
				}

				if($PHOTO_PATH_base64 !="" ){
					$type = pathinfo($PHOTO_PATH_base64, PATHINFO_EXTENSION);
					$data = file_get_contents($PHOTO_PATH_base64);
					$PHOTO_PATH_base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
				}
				
				return view(
					'admin.user.my_profile'
					,array(
						'ObjectSuffix' => $ObjectSuffix
						,'PHOTO_PATH_base64' => $PHOTO_PATH_base64
						,'EMPID' => Auth::user()->EMPID
						,'rsUser' => $rsUser
					)
				);
			}else{
				 return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
			}
		} // close for try
		catch(\Exception $e){
			return response()->json(['Level'=>"Error",'Message'=>$e->getMessage()]);
		}
	} // (End Of) => public function myprofile(Request $request)
	
	public function update_password(Request $request)
    {
		if($request->isMethod('post')){
			try{
				$cur_password 	= 	trim($request->get('cur_password'));
				$new_password 	= 	trim($request->get('new_password'));
				$new_password_hold 	= 	$new_password;
				$new_password 	=   Hash::make($new_password);
				
				$UserID         =   Auth::user()->id;
				$EMPID 			= 	Auth::user()->EMPID;
				$username       =   Auth::user()->username;
				if(!Hash::check($cur_password, Auth::user()->password)){
					return response()->json(['Level'=>'Error','Message'=>'The password you have entered does not match your current one.']);
				}else{
					if(Hash::check($new_password_hold, Auth::user()->password)){
						return response()->json(['Level'=>'Error','Message'=>'The new password must be different from the old password.']);
					}else{
						$rsTmp =  UserManagementModel::sp_user_reset($this->Mod_App,$UserID,$username,$new_password,$EMPID);
						$Level = "Error";
						$Message = "INVALID DATABASE RESULT!";
						foreach($rsTmp as $row){
							$Level = $row->Level;
							$Message = $row->Message;
							break;
						}
						return response()->json(['Level'=>$Level ,'Message'=>$Message]);
					}
				}
			} // close for try
			catch(\Exception $e){
				return response()->json(['Level'=>"Error",'Message'=>$e->getMessage()]);
			}
		}else{
			 return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
		}
    } // (End OF) => public function update_password(Request $request)
	
	public function user_get_profile_image_base64(Request $request)
	{
		try{
			if($request->isMethod('post')){
				$PHOTO_PATH_base64 = "";
				$branch_code = "-1";
				$photo_path = 'thumbnail/default/user.jpg';
				UserManagementModel::exec_statement("Set @svSleep = Sleep(2);");
				
				$rsUser = UserManagementModel::sp_user_get($this->Mod_App, $branch_code, Auth::user()->id);
				foreach($rsUser as $row){
					if(trim($row->photo_path)!=""){
						$photo_path = "chatify/users-avatar/thumbnail/employee/$row->photo_path";
						$PHOTO_PATH_base64 = Storage::disk('portal_storage')->getDriver()->getAdapter()->getPathPrefix() . '/chatify/' .  config('chatify.user_avatar.folder') . "/$row->photo_path";
					}
					break;
				}
				if($PHOTO_PATH_base64 !=""){
					$type = pathinfo($PHOTO_PATH_base64, PATHINFO_EXTENSION);
					$data = file_get_contents($PHOTO_PATH_base64);
					$PHOTO_PATH_base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
				}

				return response()->json(['Level'=>'Granted' ,'Message'=>'Granted','photo_path'=>$photo_path,'PHOTO_PATH_base64' => $PHOTO_PATH_base64]);
			}else{
				 return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
			}
		} // close for try
		catch(\Exception $e){
			return response()->json(['Level'=>"Error",'Message'=>$e->getMessage()]);
		}
	} // (End Of) => public function user_get_profile_image_base64(Request $request)
	
	
} // (End Of) => class UserController extends Controller