<?php
namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller as Controller;
use App\External\HTMLObjectSuffix as HTMLObjectSuffix;
use App\Models\Admin\RoleModel as RoleModel;
use App\External\DBName as DBName;
use Auth;

class RoleController extends Controller
{
	private $ObjectSuffix  =  '';
	private $Mod_App = 'portal';
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
		$this->ObjectSuffix  =   HTMLObjectSuffix::get_HTMLObjectSuffix();
    }
	
	public function index(Request $request)
    {
		if($request->isMethod('post')){
			$init_page = $request->get('init_page');
			if($init_page=="true"){
				$max_date  =  date_format(new  \DateTime(),"m/d/Y");
				$cur_datetime  =  date_format( new \DateTime(),"Y/m/d H:i:s");
				$date_to   	= new \DateTime();
				$date_from 	= 	new \DateTime();
				/* Adjust the date from value, subtract 45 days */
				date_sub($date_from,date_interval_create_from_date_string("44 days"));
				
		        return view(
					'admin.role.index'
					,array(
						'ObjectSuffix'=>$this->ObjectSuffix
						,'max_date'=> $max_date
						,'cur_datetime'=>$cur_datetime
						,'date_from' => date_format($date_from,"m/d/Y")
						,'date_to'   => date_format($date_to,"m/d/Y")
					)
				);
			}else{
				$lvEMPID	=   Auth::user()->EMPID;
				$search 	= 	$request->get('search');
				
				$rsList = RoleModel::sp_generic_role_list($this->Mod_App,$search);
				return response()->json(['Level'=>'success','Message'=>'success','rsList'=>$rsList]);
			}
		}else{
			return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
		}
    } // (End Of) => public function index()
	
 	public function new_role(Request $request)
    {
		if($request->isMethod('post')){
			$db_name = DBName::get_db_name($this->Mod_App);
			$form_action = $request->get('form_action');
			
			if($form_action=="initialize"){
				$qry = "
					SELECT
					  GAPPCODE as id, ifnull(PARENTCODE,'#') as parent,  APPNAME as text, CLASS_ICON as icon,0 as selected
					FROM $db_name.generic_app   Order by GROUPNO,GAPPCODE,HLEVEL
				";
				$rsTmp = RoleModel::exec_qry($qry);
				
		        return view(
					'admin.role.role_entry'
					,array(
						'FORM_MODE'		=>	"NEW"
						,'form_title'   =>	"Role Settings [ New ]"
						,'ObjectSuffix'	=>	$this->ObjectSuffix
						,'rsRole'       =>  $rsTmp
						,'GROLECODE' 	=>  ""
						,'ROLENAME' 	=>  ""
					)
				);
			}elseif($request->get('form_mode') == 'NEW'){
				$pBRANCHCODE='G001';
				$pGENGROUPID = -1;
				$pENCODER =  Auth::user()->EMPID;
				$pGROLECODE = $request->get('role_code');
				$pROLENAME = $request->get('role_name');
				$RoleDetails = $request->get('role_details');
				$RoleDetails = json_decode($RoleDetails);
				RoleModel::exec_statement("DROP TEMPORARY TABLE IF EXISTS portal.tmp_generic_group;");
				RoleModel::exec_statement("
					CREATE TEMPORARY TABLE  IF NOT EXISTS portal.tmp_generic_group(
					  GAPPCODE Varchar(20) NOT NULL
					) ENGINE=MyISAM  
				");
				$i=0;
				$qry="Insert Into portal.tmp_generic_group(GAPPCODE) Values";
				foreach($RoleDetails as $det){
					if($i>0){
						$qry = $qry.",";
					}
					$qry = $qry."('" . $det->GAPPCODE . "')";
					$i=$i+1;
				}
				RoleModel::exec_statement($qry);
			
				$pGROLECODE = strtoupper($pGROLECODE);
				$pROLENAME  = strtoupper($pROLENAME);
				$rsRoleMGT = RoleModel::sp_generic_role_create($this->Mod_App,$pBRANCHCODE, $pGROLECODE,$pROLENAME,$pGENGROUPID,$pENCODER);
				foreach($rsRoleMGT as $row){
					$Level = $row->Level;
					$Message = $row->Message;
					break;
				}
				return response()->json(['Level'=>$Level,'Message'=>$Message]);
			} // (End Of) =.> elseif($request->get('form_mode') == 'NEW')
		}else{
			return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
		}
    } // (End Of) => public function new_role()
	
  	public function update_role(Request $request)
    {
		if($request->isMethod('post')){
			$db_name = DBName::get_db_name($this->Mod_App);
			$pBRANCHCODE='G001';
			$form_action = $request->get('form_action');
			if($form_action=="initialize"){
				$role_code = $request->get('role_code');
				
				$qry = "SELECT GROLECODE, ROLENAME FROM $db_name.generic_role where GROLECODE = '$role_code'";
				$rsTmp = RoleModel::exec_qry($qry);
				$GROLECODE  =  "";$ROLENAME	= "";
				foreach($rsTmp as $row){
					$GROLECODE  =  $row->GROLECODE;
					$ROLENAME	=  $row->ROLENAME;
					break;
				}
		
				$qry = "
					SELECT Distinct
					  gApp.GAPPCODE as id, ifnull(gApp.PARENTCODE,'#') as parent, gApp.APPNAME as text, gApp.CLASS_ICON as icon
					  ,Cast((Case when gGrpVal.GROLECODE is null then 0 else 1 End) As Signed) as selected
					FROM $db_name.generic_app gApp
					Left Join (SELECT GROLECODE, GAPPCODE FROM $db_name.generic_group Where GROLECODE='$role_code') as gGrpVal on gApp.GAPPCODE = gGrpVal.GAPPCODE
					Order by gApp.GROUPNO,gApp.GAPPCODE,gApp.HLEVEL
				";
				$rsTmp = RoleModel::exec_qry($qry);
		        return view(
					'admin.role.role_entry'
					,array(
						'FORM_MODE'		=>	"UPDATE"
						,'form_title'   =>	"Role Settings [ Update ]"
						,'ObjectSuffix'	=>	$this->ObjectSuffix
						,'rsRole' => $rsTmp
						,'GROLECODE' => $GROLECODE
						,'ROLENAME' => $ROLENAME
					)
				);
			}elseif($request->get('form_mode') == 'UPDATE'){
				$pGENGROUPID = -1;
				$pENCODER = Auth::user()->EMPID;
				$pSELGROLECODE = $request->get('selrolecode');
				$pGROLECODE = $request->get('role_code');
				$pROLENAME = $request->get('role_name');
				$RoleDetails = $request->get('role_details');
				$RoleDetails = json_decode($RoleDetails);
				RoleModel::exec_statement("DROP TEMPORARY TABLE IF EXISTS portal.tmp_generic_group;");
				RoleModel::exec_statement("
					CREATE TEMPORARY TABLE  IF NOT EXISTS portal.tmp_generic_group(
					  GAPPCODE Varchar(20) NOT NULL
					) ENGINE=MyISAM  
				");
				$i=0;
				$qry="Insert Into portal.tmp_generic_group(GAPPCODE) Values";
				foreach($RoleDetails as $det){
					if($i>0){ $qry = $qry.","; }
					$qry = $qry."('" . $det->GAPPCODE . "')";
					$i=$i+1;
				}
				RoleModel::exec_statement($qry);
				
				$pGROLECODE = strtoupper($pGROLECODE);
				$pROLENAME  = strtoupper($pROLENAME);
				$pSELGROLECODE = strtoupper($pSELGROLECODE);
				$rsRoleMGT = RoleModel::sp_generic_role_update($this->Mod_App,$pBRANCHCODE,$pSELGROLECODE,$pGROLECODE,$pROLENAME,$pGENGROUPID,$pENCODER);
				foreach($rsRoleMGT as $row){
					$Level = $row->Level;
					$Message = $row->Message;
					break;
				}
				return response()->json(['Level'=>$Level,'Message'=>$Message]);
			} // (End Of) =.> elseif($request->get('form_mode') == 'NEW')
		}else{
			return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
		}
    } // (End Of) => public function update_role()
	
	public function get_users_list(Request $request)
    {
		if($request->isMethod('post')){
			$pBRANCHCODE = 'G001';
			$GROLECODE = $request->get('GROLECODE');
			$rsTmp = RoleModel::sp_generic_role_list_user($this->Mod_App,$pBRANCHCODE,$GROLECODE);
			return response()->json(['Level'=>'Granted','Message'=>'Granted','rs'=>$rsTmp]);
		}else{
			return response()->json(['Level'=>"Error",'Message'=>'Bad Access!']);
		}
    } // (End Of) => public function get_users_list()
	
	
	
} // (End Of) => class RoleController extends Controller
